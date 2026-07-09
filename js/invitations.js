document.addEventListener("DOMContentLoaded", function () {
    // Tự động hiển thị thời gian góc trái Header
    const dateElement = document.getElementById("currentHeaderDate");
    if (dateElement) {
        const now = new Date();
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        dateElement.textContent = now.toLocaleDateString('en-US', options);
    }
});

// Gửi tín hiệu xử lý Chấp nhận / Từ chối lời mời về api.php
function respondInvitation(bookingId, statusAction) {
    const card = document.querySelector(`.invitation-card[data-id="${bookingId}"]`);
    
    // Đổi trạng thái xử lý cho API: accept -> 'confirmed', decline -> 'cancelled'
    const targetStatus = (statusAction === 'accept') ? 'confirmed' : 'cancelled';

    fetch("api.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
            action: "respond_invitation",
            booking_id: bookingId,
            status: targetStatus
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showToast(statusAction === 'accept' ? "Đã chấp nhận cuộc họp thành công!" : "Đã từ chối lời mời họp.", "success");
            
            // Tạo hiệu ứng biến mất mượt mà cho card biến mất khỏi view hiển thị
            if (card) {
                card.style.transition = "all 0.4s ease";
                card.style.opacity = "0";
                card.style.transform = "translateX(-30px)";
                setTimeout(() => {
                    card.remove();
                    // Nếu không còn lời mời nào, tải lại trang hiện thông báo trống
                    const remainingCards = document.querySelectorAll(".invitation-card");
                    if (remainingCards.length === 0) {
                        window.location.reload();
                    }
                }, 400);
            }
        } else {
            showToast(data.message, "error");
        }
    })
    .catch(err => {
        console.error("Error:", err);
        showToast("Không thể kết nối API máy chủ.", "error");
    });
}

function showToast(message, type = "success") {
    let container = document.getElementById("toastContainer");
    if (!container) {
        container = document.createElement("div");
        container.id = "toastContainer";
        container.className = "toast-container";
        document.body.appendChild(container);
    }
    const toast = document.createElement("div");
    toast.className = `toast toast-${type}`;
    toast.innerHTML = `<i class="fa-solid ${type === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation'}"></i> <span>${message}</span>`;
    container.appendChild(toast);
    setTimeout(() => {
        toast.style.animation = "fadeOut 0.3s ease forwards";
        setTimeout(() => { toast.remove(); }, 300);
    }, 2500);
}