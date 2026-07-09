document.addEventListener('DOMContentLoaded', () => {
    const demoToggle = document.getElementById('demoToggle');
    const demoContent = document.getElementById('demoContent');
    const togglePassword = document.getElementById('togglePassword');
    const inputPassword = document.getElementById('inputPassword');
    const inputEmail = document.getElementById('inputEmail');

    // 1. Đóng/Mở widget tài khoản demo
    demoToggle.addEventListener('click', (e) => {
        e.stopPropagation();
        demoContent.classList.toggle('show');
    });

    // Bấm ra ngoài thì đóng widget lại
    document.addEventListener('click', () => {
        demoContent.classList.remove('show');
    });

    // 2. Ẩn/Hiện mật khẩu khi bấm vào icon con mắt
    togglePassword.addEventListener('click', () => {
        const type = inputPassword.getAttribute('type') === 'password' ? 'text' : 'password';
        inputPassword.setAttribute('type', type);
        
        // Đổi class icon từ mắt đóng sang mắt mở và ngược lại
        togglePassword.classList.toggle('fa-eye');
        togglePassword.classList.toggle('fa-eye-slash');
    });
});

// 3. Hàm tự động điền thông tin từ Widget Demo
function fillCredentials(email) {
    document.getElementById('inputEmail').value = email;
    document.getElementById('inputPassword').value = '123456';
    
    // Đóng widget sau khi chọn xong
    document.getElementById('demoContent').classList.remove('show');
}