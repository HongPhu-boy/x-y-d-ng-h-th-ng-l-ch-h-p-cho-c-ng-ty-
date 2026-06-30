/**
 * XYZ Rooms - Authentication Tabs & Interface Script
 */
document.addEventListener('DOMContentLoaded', function() {
    
    const tabButtons = document.querySelectorAll('.tab-btn');
    const formPanels = document.querySelectorAll('.form-panel');

    // 1. Chuyển đổi tab Đăng nhập / Đăng ký tài khoản
    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            const targetTab = this.getAttribute('data-tab');

            // Gỡ active của các nút tab cũ
            tabButtons.forEach(btn => btn.classList.remove('active'));
            // Gỡ active của các form panel cũ
            formPanels.forEach(panel => panel.classList.remove('active'));

            // Kích hoạt tab hiện tại
            this.classList.add('active');
            document.getElementById(targetTab + 'Panel').classList.add('active');
        });
    });

    // 2. Chức năng ẩn / hiện mật khẩu khi bấm vào icon con mắt
    const togglePasswordIcons = document.querySelectorAll('.password-toggle-icon');
    togglePasswordIcons.forEach(icon => {
        icon.addEventListener('click', function() {
            // Tìm ô input nằm ngay trước hoặc cùng cấp wrapper với icon
            const passwordInput = this.closest('.input-wrapper').querySelector('.auth-input');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                this.classList.remove('fa-eye');
                this.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                this.classList.remove('fa-eye-slash');
                this.classList.add('fa-eye');
            }
        });
    });
});