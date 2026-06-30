<?php
require 'config.php';

// Chỉ cho phép gửi bằng POST
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit();
}

// Lấy dữ liệu từ form
$username = trim($_POST['username']);
$email = trim($_POST['email']);
$password = trim($_POST['password']);

// Kiểm tra dữ liệu
if (empty($username) || empty($email) || empty($password)) {
    header("Location: index.php?error=Vui lòng nhập đầy đủ thông tin!");
    exit();
}

// Kiểm tra độ dài mật khẩu
if (strlen($password) < 6) {
    header("Location: index.php?error=Mật khẩu phải có ít nhất 6 ký tự!");
    exit();
}

// Kiểm tra email đã tồn tại chưa
$check = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    header("Location: index.php?error=Email đã được sử dụng!");
    exit();
}

// Mã hóa mật khẩu
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Thêm tài khoản
$sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $username, $email, $hashedPassword);

if ($stmt->execute()) {
    header("Location: index.php?success=1");
    exit();
} else {
    header("Location: index.php?error=Đăng ký thất bại!");
    exit();
}

$stmt->close();
$check->close();
$conn->close();
?>