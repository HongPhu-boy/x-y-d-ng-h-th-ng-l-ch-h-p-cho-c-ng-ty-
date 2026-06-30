<?php
$host = "127.0.0.1";
$username = "root";
$password = "";
$database = "dangnhap";
$port = 3366;

$conn = new mysqli($host, $username, $password, $database, $port);

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

$conn->set_charset("utf8");
?>