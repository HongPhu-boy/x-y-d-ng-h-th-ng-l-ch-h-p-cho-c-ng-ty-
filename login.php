<?php
session_start();
require 'config.php';

// Chỉ cho phép gửi bằng POST
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit();
}

// Lấy dữ liệu từ form
$email = trim($_POST['email']);
$password = trim($_POST['password']);

// Kiểm tra rỗng
if (empty($email) || empty($password)) {
    header("Location: index.php?error=Vui lòng nhập đầy đủ thông tin!");
    exit();
}

// Tìm tài khoản theo email
$sql = "SELECT * FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 1) {

    $user = $result->fetch_assoc();

    // Kiểm tra mật khẩu
    if (password_verify($password, $user['password'])) {

        // Lưu Session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'];

        // Đăng nhập thành công
        header("Location: dashboard.php");
        exit();

    } else {

        header("Location: index.php?error=Sai mật khẩu!");
        exit();

    }

} else {

    header("Location: index.php?error=Email không tồn tại!");
    exit();

}

$stmt->close();
$conn->close();
?>