document.addEventListener("DOMContentLoaded", function () {

    // CLICK CHỌN NGÀY TRÊN LƯỚI LỊCH
    const dayCells = document.querySelectorAll('.calendar-days-grid .day-cell');

    dayCells.forEach(cell => {
        cell.addEventListener('click', function() {
            if (this.classList.contains('empty')) return;

            dayCells.forEach(c => c.classList.remove('active-day'));
            this.classList.add('active-day');

            const clickedDay = this.dataset.day;
            console.log("Đang xem chi tiết lịch trình của ngày: " + clickedDay);

            /* Mở rộng: gọi AJAX lấy lịch trình ngày clickedDay từ DB
               rồi đổ lại vào '.agenda-list' */
        });
    });

    // Nút "< >" là thẻ <a href>, trình duyệt tự điều hướng, không cần JS.
});