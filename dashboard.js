document.addEventListener('DOMContentLoaded', () => {
    // 1. Quản lý Đóng/Mở Widget Demo Tài Khoản giống bên trang Login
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

    // 2. Chuyển đổi trạng thái Active trên các ngày của Lịch (Chức năng mô phỏng chọn ngày)
    const days = document.querySelectorAll('.days-grid .day:not(.empty)');
    days.forEach(day => {
        day.addEventListener('click', function() {
            // Xóa active ngày cũ
            document.querySelectorAll('.days-grid .day').forEach(d => d.classList.remove('active-day'));
            // Kích hoạt ngày mới
            this.classList.add('active-day');
            
            // Cập nhật lại chuỗi ngày tiêu đề bên dưới (Simulate thay đổi ngày)
            const selectedDayNum = this.getAttribute('data-day');
            const targetHeader = document.querySelector('.day-meetings-section .section-title');
            if (targetHeader) {
                targetHeader.textContent = `SELECTED DAY — JUNE ${selectedDayNum.padStart(2, '0')}`;
            }
        });
    });

    // 3. Hiệu ứng active bộ lọc ngày/tuần/tháng trong lịch
    const viewButtons = document.querySelectorAll('.view-switcher .view-btn');
    viewButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            viewButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
        });
    });
});