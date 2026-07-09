document.addEventListener('DOMContentLoaded', () => {
    // 1. Hiển thị ngày tháng hiện tại lên thanh tiêu đề Header
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    const currentHeaderDate = document.getElementById('currentHeaderDate');
    if (currentHeaderDate) {
        currentHeaderDate.textContent = new Date().toLocaleDateString('en-US', options);
    }

    // 2. Tự động điền ngày hôm nay vào trường chọn lịch Date
    const today = new Date().toISOString().split('T')[0];
    const meetingDateInput = document.getElementById('meetingDate');
    if (meetingDateInput) {
        meetingDateInput.value = today;
    }

    // 3. Logic ẩn/hiện Widget tài khoản Demo khi click chuột
    const demoToggle = document.getElementById('demoToggle');
    const demoContent = document.getElementById('demoContent');
    if (demoToggle && demoContent) {
        demoToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            demoContent.classList.toggle('hidden');
        });
        document.addEventListener('click', () => {
            demoContent.classList.add('hidden');
        });
    }

    // 4. XỬ LÝ SUBMIT FORM ĐẶT PHÒNG — ĐẨY DỮ LIỆU ĐỘNG QUA API.PHP
    const bookingForm = document.getElementById('bookingForm');
    if (bookingForm) {
        bookingForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const roomId = document.getElementById('meetingRoom').value;
            const meetingTitle = document.getElementById('meetingTitle').value;
            const selectedDate = document.getElementById('meetingDate').value;
            const selectedStart = document.getElementById('startTime').value;
            const selectedEnd = document.getElementById('endTime').value;

            // Kiểm tra ràng buộc logic thời gian đầu vào cơ bản
            if (selectedStart >= selectedEnd) {
                showToast("Lỗi: Thời gian bắt đầu phải nhỏ hơn thời gian kết thúc!", "error");
                return;
            }

            // Đồng bộ ghép nối chuỗi thành định dạng DATETIME chuẩn MySQL
            const startDateTime = `${selectedDate} ${selectedStart}:00`;
            const endDateTime = `${selectedDate} ${selectedEnd}:00`;

            const payload = {
                action: 'add_booking',
                room_id: roomId,
                title: meetingTitle,
                start_time: startDateTime,
                end_time: endDateTime
            };

            // Tiến hành gửi API Request bất đồng bộ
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
                    if (meetingDateInput) meetingDateInput.value = today; // đặt lại ngày mặc định sau khi xóa form
                    
                    // Chuyển hướng màn hình sau 1.5 giây để cập nhật trạng thái phòng mới
                    setTimeout(() => {
                        window.location.href = 'room_management.php';
                    }, 1500);
                } else {
                    showToast(resData.message, 'error');
                }
            })
            .catch(err => {
                console.error("Error booking room:", err);
                showToast("Lỗi kết nối đến hệ thống máy chủ API!", "error");
            });
        });
    }

    // 5. Hàm hiển thị Toast thông báo trạng thái đồng bộ giao diện tối
    function showToast(message, type) {
        const container = document.getElementById('toastContainer');
        if (!container) return;
        
        const toast = document.createElement('div');
        toast.className = `flex items-center space-x-2 px-5 py-3 rounded-lg text-white text-sm shadow-xl transition-all duration-300 ${
            type === 'success' ? 'bg-[#065f46] border-l-4 border-emerald-500' : 'bg-[#7f1d1d] border-l-4 border-red-500'
        }`;
        
        const icon = type === 'success' 
            ? '<i class="fa-solid fa-circle-check text-emerald-400"></i>' 
            : '<i class="fa-solid fa-circle-exclamation text-red-400"></i>';
            
        toast.innerHTML = `${icon} <span>${message}</span>`;
        container.appendChild(toast);

        // Tự động xóa thông báo sau 3.5 giây
        setTimeout(() => {
            toast.style.opacity = '0';
            setTimeout(() => toast.remove(), 300);
        }, 3500);
    }
});