<?php
$host = "127.0.0.1";
$username = "root";
$password = "";
$database = "meeting_room_management";
$port = 3366;

// Bật báo lỗi mysqli dạng exception để dễ debug khi query sai
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($host, $username, $password, $database, $port);
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    die("Kết nối database thất bại: " . $e->getMessage());
}
?>