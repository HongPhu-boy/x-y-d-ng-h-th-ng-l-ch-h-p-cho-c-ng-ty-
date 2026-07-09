<?php
// 1. Bật hiển thị tất cả các lỗi cấu hình PHP lên màn hình để dễ debug
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Thu thập dữ liệu an toàn (tránh lỗi Undefined Index nếu file HTML đặt sai tên)
    $employee_id  = isset($_POST['employee_id']) ? trim($_POST['employee_id']) : '';
    $username     = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password     = isset($_POST['password']) ? $_POST['password'] : '';
    $email        = isset($_POST['email']) ? trim($_POST['email']) : '';
    $full_name    = isset($_POST['full_name']) ? trim($_POST['full_name']) : '';
    $phone_number = isset($_POST['phone_number']) ? trim($_POST['phone_number']) : '';
    $role         = isset($_POST['role']) ? $_POST['role'] : 'Employee';

    // 2. Kiểm tra dữ liệu trống
    if (empty($employee_id) || empty($username) || empty($password) || empty($email)) {
        die("<b style='color:red;'>LỖI:</b> Bạn đang để trống các trường bắt buộc (Mã nhân viên, Tên đăng nhập, Mật khẩu hoặc Email). Hãy kiểm tra thuộc tính <b>name='...'</b> trong file HTML xem đã khớp chính xác chưa!");
    }

    // 3. Kiểm tra trùng lặp tài khoản
    $check_stmt = $conn->prepare("SELECT id FROM users WHERE email = ? OR employee_id = ? OR username = ?");
    if (!$check_stmt) {
        die("<b style='color:red;'>Lỗi SQL (Kiểm tra trùng lặp):</b> " . $conn->error);
    }
    $check_stmt->bind_param("sss", $email, $employee_id, $username);
    $check_stmt->execute();
    $check_stmt->store_result();

    if ($check_stmt->num_rows > 0) {
        die("<b style='color:orange;'>THÔNG BÁO:</b> Mã nhân viên, Tên đăng nhập hoặc Email này <b>đã tồn tại</b> trong database! Hãy thử nhập thông tin khác.");
    }
    $check_stmt->close();

    // 4. Tiến hành lưu dữ liệu vào bảng users của database meeting_room_management
    $stmt = $conn->prepare("INSERT INTO users (employee_id, username, password, email, full_name, phone_number, role, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'active')");
    if (!$stmt) {
        die("<b style='color:red;'>Lỗi SQL (Chuẩn bị INSERT):</b> " . $conn->error . " <br><i>(Nếu gặp lỗi 'Doesn't exist in engine', bạn cần xóa bảng users cũ đi và tạo lại bảng mới sạch sẽ nhé)</i>");
    }

    $stmt->bind_param("sssssss", $employee_id, $username, $password, $email, $full_name, $phone_number, $role);

    if ($stmt->execute()) {
        // Nếu thành công hoàn toàn mới chuyển hướng về trang đăng nhập
        echo "<script>
                alert('Chúc mừng! Tạo tài khoản thành công.');
                window.location.href = 'index.php?success=1';
              </script>";
    } else {
        // In trực tiếp lỗi lưu trữ của MySQL ra màn hình nếu có trục trặc
        die("<b style='color:red;'>LỖI THỰC THI MYSQL (Không thể lưu):</b> " . $stmt->error);
    }
    
    // Đóng câu lệnh thực thi an toàn
    $stmt->close();
}

// Đóng kết nối database
$conn->close();
?>