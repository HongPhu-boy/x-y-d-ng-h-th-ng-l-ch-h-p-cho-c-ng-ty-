<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        header("Location: index.php?error=Vui lòng nhập đầy đủ Email và Mật khẩu.");
        exit();
    }

    // Lấy thông tin user dựa trên email đăng nhập
    $stmt = $conn->prepare("SELECT id, employee_id, username, password, full_name, role, status FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Kiểm tra xem tài khoản có đang bị khóa (Lock) không
        if ($user['status'] !== 'active') {
            header("Location: index.php?error=Tài khoản của bạn đã bị khóa. Vui lòng liên hệ Admin.");
            exit();
        }
        
        // Kiểm tra mật khẩu thô
        if ($password === $user['password']) {
            // Đăng nhập thành công -> Lưu dữ liệu vào Session
            $_SESSION['user_id']     = $user['id'];
            $_SESSION['employee_id'] = $user['employee_id'];
            $_SESSION['username']    = $user['username'];
            $_SESSION['full_name']   = $user['full_name'];
            $_SESSION['user_role']   = $user['role'];

            // Điều hướng dựa trên chức vụ (Role) khớp với UI "XYZ Rooms" của cậu
            if (strcasecmp($user['role'], 'Admin') == 0) {
                header("Location:dashboard.php");
            } elseif (strcasecmp($user['role'], 'Manager') == 0) {
                header("Location: dashboard.php"); // Hoặc trang riêng của manager nếu có
            } else {
                header("Location: dashboard.php"); // Nhân viên thường thì chuyển thẳng tới trang đặt phòng
            }
            exit();
        } else {
            header("Location: index.php?error=Mật khẩu không chính xác.");
            exit();
        }
    } else {
        header("Location: index.php?error=Tài khoản email không tồn tại.");
        exit();
    }
    $stmt->close();
}
$conn->close();
?>