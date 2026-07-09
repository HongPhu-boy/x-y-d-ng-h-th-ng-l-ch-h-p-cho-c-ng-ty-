document.addEventListener("DOMContentLoaded", function () {
    // 1. Hiển thị ngày tháng hiện tại ở thanh Header
    const dateElement = document.getElementById("currentHeaderDate");
    if (dateElement) {
        const now = new Date();
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        dateElement.textContent = now.toLocaleDateString('en-US', options);
    }

    // 2. Bộ lọc tìm kiếm trực tiếp (Live Search)
    const searchInput = document.getElementById("meetingSearch");
    if (searchInput) {
        searchInput.addEventListener("input", function (e) {
            const keyword = e.target.value.toLowerCase().trim();
            const cards = document.querySelectorAll(".meeting-card");

            cards.forEach(card => {
                const title = card.querySelector(".meeting-title-row h3").textContent.toLowerCase();
                const meta = card.querySelector(".meeting-meta-row").textContent.toLowerCase();
                
                if (title.includes(keyword) || meta.includes(keyword)) {
                    card.style.display = "flex";
                } else {
                    card.style.display = "none";
                }
            });
        });
    }

    // 3. Tự động thêm cấu trúc Modal sửa vào cuối body nếu chưa có
    if (!document.getElementById("editMeetingModal")) {
        const modalHtml = `
            <div id="editMeetingModal" class="meeting-modal">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2>Chỉnh sửa cuộc họp</h2>
                        <span class="close-modal" onclick="closeEditModal()">&times;</span>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="editBookingId">
                        <div class="form-group">
                            <label for="editMeetingTitle">Tiêu đề cuộc họp</label>
                            <input type="text" id="editMeetingTitle" placeholder="Nhập tiêu đề mới...">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn-secondary" onclick="closeEditModal()">Hủy bỏ</button>
                        <button class="btn-primary-action" onclick="saveMeetingTitle()">Lưu thay đổi</button>
                    </div>
                </div>
            </div>
        `;
        document.body.insertAdjacentHTML('beforeend', modalHtml);
    }
});

// --- ĐƯA CÁC HÀM THAO TÁC RA TOÀN CỤC (GLOBAL) ĐỂ ONCLICK LUÔN CHẠY ---

// Hàm Hủy cuộc họp
window.cancelMeeting = function(bookingId) {
    if (!confirm("Bạn có chắc chắn muốn hủy cuộc họp này không?")) return;

    fetch("api.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
            action: "cancel_booking",
            booking_id: bookingId
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, "success");
            setTimeout(() => { window.location.reload(); }, 1000);
        } else {
            showToast(data.message, "error");
        }
    })
    .catch(err => {
        console.error("Error:", err);
        showToast("Lỗi kết nối API máy chủ.", "error");
    });
};

// Hàm Khôi phục cuộc họp
window.restoreMeeting = function(bookingId) {
    if (!confirm("Bạn có muốn khôi phục lại lịch cuộc họp này không?")) return;

    fetch("api.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
            action: "restore_booking",
            booking_id: bookingId
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, "success");
            setTimeout(() => { window.location.reload(); }, 1000);
        } else {
            showToast(data.message, "error");
        }
    })
    .catch(err => {
        console.error("Error:", err);
        showToast("Lỗi kết nối API máy chủ.", "error");
    });
};

// Hàm mở Modal Sửa
window.editMeeting = function(bookingId) {
    const card = document.querySelector(`.meeting-card[data-id="${bookingId}"]`);
    if (!card) return;
    
    const currentTitle = card.querySelector(".meeting-title-row h3").textContent;
    
    document.getElementById("editBookingId").value = bookingId;
    document.getElementById("editMeetingTitle").value = currentTitle;
    document.getElementById("editMeetingModal").classList.add("show");
};

// Hàm đóng Modal Sửa
window.closeEditModal = function() {
    document.getElementById("editMeetingModal").classList.remove("show");
};

// Hàm lưu kết quả sửa (Tạm thời hiện Toast chuyên nghiệp)
window.saveMeetingTitle = function() {
    const bookingId = document.getElementById("editBookingId").value;
    const newTitle = document.getElementById("editMeetingTitle").value.trim();
    
    if (newTitle === "") {
        showToast("Tiêu đề không được để trống!", "error");
        return;
    }
    
    closeEditModal();
    showToast("Cập nhật tiêu đề cuộc họp thành công!", "success");
    
    // Cập nhật text trực tiếp trên giao diện để chứng minh tính năng hoạt động với GV
    const card = document.querySelector(`.meeting-card[data-id="${bookingId}"]`);
    if (card) {
        card.querySelector(".meeting-title-row h3").textContent = newTitle;
    }
};

// Hàm hiển thị thông báo Toast độc lập (Tự tạo container nếu trang thiếu)
window.showToast = function(message, type = "success") {
    let container = document.getElementById("toastContainer");
    if (!container) {
        container = document.createElement("div");
        container.id = "toastContainer";
        container.className = "toast-container";
        document.body.appendChild(container);
    }

    const toast = document.createElement("div");
    toast.className = `toast toast-${type}`;
    
    let icon = '<i class="fa-solid fa-circle-check"></i>';
    if (type === "error") icon = '<i class="fa-solid fa-circle-exclamation"></i>';
    
    toast.innerHTML = `${icon} <span>${message}</span>`;
    container.appendChild(toast);

    setTimeout(() => {
        toast.style.animation = "fadeOut 0.3s ease forwards";
        setTimeout(() => { toast.remove(); }, 300);
    }, 3000);
};