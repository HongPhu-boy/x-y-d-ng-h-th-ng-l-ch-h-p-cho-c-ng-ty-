document.addEventListener('DOMContentLoaded', () => {
    // 1. Xử lý hiển thị ngày tháng hiện tại lên Header giống hệ thống chung
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    if (document.getElementById('currentHeaderDate')) {
        document.getElementById('currentHeaderDate').textContent = new Date().toLocaleDateString('en-US', options);
    }

    // Tự động điền ngày hôm nay vào ô input Date
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('meetingDate').value = today;

    // 2. Logic đóng mở Widget Demo Accounts
    const demoToggle = document.getElementById('demoToggle');
    const demoContent = document.getElementById('demoContent');

    if (demoToggle && demoContent) {
        demoToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            demoContent.classList.toggle('show');
        });
        document.addEventListener('click', () => {
            demoContent.classList.remove('show');
        });
    }

    // 3. XỬ LÝ SỰ KIỆN SUBMIT FORM ĐẨY DỮ LIỆU ĐỘNG SANG API.PHP
    const bookingForm = document.getElementById('bookingForm');

    if (bookingForm) {
        bookingForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const roomId = document.getElementById('meetingRoom').value;
            const meetingTitle = document.getElementById('meetingTitle').value;
            const selectedDate = document.getElementById('meetingDate').value;
            const selectedStart = document.getElementById('startTime').value;
            const selectedEnd = document.getElementById('endTime').value;

            // Kiểm tra logic thời gian cơ bản trước khi gửi
            if (selectedStart >= selectedEnd) {
                showToast("Lỗi: Thời gian bắt đầu phải diễn ra trước thời gian kết thúc!", "error");
                return;
            }

            // Gộp Ngày + Giờ thành định dạng chuẩn DATETIME (YYYY-MM-DD HH:MM:SS) để lưu vào database
            const startDateTime = `${selectedDate} ${selectedStart}:00`;
            const endDateTime = `${selectedDate} ${selectedEnd}:00`;

            // Đóng gói dữ liệu dạng JSON
            const payload = {
                action: 'add_booking',
                room_id: roomId,
                title: meetingTitle,
                start_time: startDateTime,
                end_time: endDateTime
            };

            // Tiến hành gửi dữ liệu bất đồng bộ sang api.php
            fetch('api.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            })
            .then(res => res.json())
            .then(resData => {
                if (resData.success) {
                    showToast(resData.message, 'success');
                    bookingForm.reset();
                    // Đặt lại ngày mặc định sau khi reset form
                    document.getElementById('meetingDate').value = today;
                    
                    // Tự động chuyển hướng về trang Room Management sau 1.5 giây để xem thanh Timeline bận/rảnh
                    setTimeout(() => {
                        window.location.href = 'room_management.php';
                    }, 1500);
                } else {
                    // Hiển thị thông báo nếu bị trùng lịch hoặc lỗi hệ thống từ database trả về
                    showToast(resData.message, 'error');
                }
            })
            .catch(err => {
                console.error("Error booking room:", err);
                showToast("Lỗi kết nối đến máy chủ API!", "error");
            });
        });
    }

    // Hàm hiển thị thông báo Toast nhanh trên màn hình
    function showToast(message, type) {
        const container = document.getElementById('toastContainer');
        if (!container) return;
        
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        
        const icon = type === 'success' 
            ? '<i class="fa-solid fa-circle-check"></i>' 
            : '<i class="fa-solid fa-circle-exclamation"></i>';
            
        toast.innerHTML = `${icon} <span>${message}</span>`;
        container.appendChild(toast);

        setTimeout(() => {
            toast.style.opacity = '0';
            setTimeout(() => toast.remove(), 300);
        }, 4000);
    }
});