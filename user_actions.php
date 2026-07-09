<?php
/**
 * ==========================================================================
 * USER_ACTIONS.PHP
 * File riêng xử lý các hành động của trang User Accounts:
 *   - get_users     : lấy danh sách người dùng
 *   - change_role   : đổi vai trò (Employee / Manager / Admin)
 *   - toggle_status : khoá / mở khoá tài khoản (active <-> locked)
 *   - add_user      : thêm người dùng mới
 * Tách riêng khỏi api.php (api.php lo phần rooms/booking).
 * ==========================================================================
 */

session_start();
header('Content-Type: application/json; charset=utf-8');
require_once 'config.php';

$response = ['success' => false, 'message' => 'Yêu cầu không hợp lệ.'];

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!$data || !isset($data['action'])) {
    echo json_encode($response);
    exit;
}

$current_user_id = $_SESSION['user_id'] ?? 1;

try {
switch ($data['action']) {

    /* ====================== LẤY DANH SÁCH NGƯỜI DÙNG ====================== */
    case 'get_users':
        $result = $conn->query("SELECT id, full_name, email, role, status FROM users ORDER BY id ASC");
        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
        echo json_encode(['success' => true, 'users' => $users, 'current_user_id' => (int)$current_user_id]);
        exit;

    /* ====================== ĐỔI VAI TRÒ ====================== */
    case 'change_role':
        $user_id  = (int)($data['user_id'] ?? 0);
        $new_role = trim($data['role'] ?? '');
        $allowed_roles = ['Employee', 'Manager', 'Admin'];

        if ($user_id <= 0 || !in_array($new_role, $allowed_roles, true)) {
            $response['message'] = 'Dữ liệu vai trò không hợp lệ.';
            echo json_encode($response);
            exit;
        }

        // Không cho tự đổi vai trò của chính mình
        if ($user_id === (int)$current_user_id) {
            $response['message'] = 'Bạn không thể tự đổi vai trò của chính mình.';
            echo json_encode($response);
            exit;
        }

        $check = $conn->prepare("SELECT id FROM users WHERE id = ?");
        $check->bind_param("i", $user_id);
        $check->execute();
        if ($check->get_result()->num_rows === 0) {
            $response['message'] = 'Không tìm thấy người dùng.';
            echo json_encode($response);
            exit;
        }

        $stmt = $conn->prepare("UPDATE users SET role = ? WHERE id = ?");
        $stmt->bind_param("si", $new_role, $user_id);

        if ($stmt->execute()) {
            $response['success'] = true;
            $response['message'] = 'Đã cập nhật vai trò thành công.';
            $response['user_id'] = $user_id;
            $response['role'] = $new_role;
        } else {
            $response['message'] = 'Lỗi database: ' . $conn->error;
        }
        break;

    /* ====================== KHOÁ / MỞ KHOÁ TÀI KHOẢN ====================== */
    case 'toggle_status':
        $user_id = (int)($data['user_id'] ?? 0);

        if ($user_id <= 0) {
            $response['message'] = 'Thiếu mã người dùng.';
            echo json_encode($response);
            exit;
        }

        // Không cho tự khoá tài khoản của chính mình
        if ($user_id === (int)$current_user_id) {
            $response['message'] = 'Bạn không thể tự khoá tài khoản của chính mình.';
            echo json_encode($response);
            exit;
        }

        $check = $conn->prepare("SELECT status FROM users WHERE id = ?");
        $check->bind_param("i", $user_id);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows === 0) {
            $response['message'] = 'Không tìm thấy người dùng.';
            echo json_encode($response);
            exit;
        }

        $userRow   = $result->fetch_assoc();
        $newStatus = ($userRow['status'] === 'active') ? 'locked' : 'active';

        $stmt = $conn->prepare("UPDATE users SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $newStatus, $user_id);

        if ($stmt->execute()) {
            $response['success'] = true;
            $response['message'] = ($newStatus === 'locked')
                ? 'Đã khoá tài khoản người dùng.'
                : 'Đã mở khoá tài khoản người dùng.';
            $response['user_id'] = $user_id;
            $response['status'] = $newStatus;
        } else {
            $response['message'] = 'Lỗi database: ' . $conn->error;
        }
        break;

    /* ====================== THÊM NGƯỜI DÙNG MỚI ====================== */
    case 'add_user':
        $full_name = trim($data['full_name'] ?? '');
        $email     = trim($data['email'] ?? '');
        $phone     = trim($data['phone'] ?? '');
        $role      = trim($data['role'] ?? 'Employee');
        $allowed_roles = ['Employee', 'Manager', 'Admin'];

        if ($full_name === '' || $email === '') {
            $response['message'] = 'Vui lòng nhập đầy đủ Họ tên và Email.';
            echo json_encode($response);
            exit;
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $response['message'] = 'Email không đúng định dạng.';
            echo json_encode($response);
            exit;
        }
        if (!in_array($role, $allowed_roles, true)) {
            $role = 'Employee';
        }

        // Kiểm tra email đã tồn tại chưa
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            $response['message'] = 'Email này đã được sử dụng.';
            echo json_encode($response);
            exit;
        }

        // Tự sinh username, employee_id, mật khẩu tạm thời
        $emailPrefix   = strtolower(explode('@', $email)[0]);
        $username      = $emailPrefix . '_' . substr((string)time(), -4);
        $employee_id   = 'EMP' . str_pad((string)random_int(1, 99999), 5, '0', STR_PAD_LEFT);
        $temp_password = bin2hex(random_bytes(4)); // mật khẩu tạm 8 ký tự, gửi cho user qua kênh khác
        $password_hash = password_hash($temp_password, PASSWORD_DEFAULT);
        $phone_value   = $phone !== '' ? $phone : null;
        $status        = 'active';

        $stmt = $conn->prepare("INSERT INTO users
            (employee_id, username, password, email, full_name, phone_number, role, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssss", $employee_id, $username, $password_hash, $email, $full_name, $phone_value, $role, $status);

        if ($stmt->execute()) {
            $response['success'] = true;
            $response['message'] = 'Đã thêm người dùng mới thành công.';
            $response['user'] = [
                'id'            => $conn->insert_id,
                'full_name'     => $full_name,
                'email'         => $email,
                'role'          => $role,
                'status'        => $status,
                'temp_password' => $temp_password,
            ];
        } else {
            $response['message'] = 'Lỗi database: ' . $conn->error;
        }
        break;

    default:
        $response['message'] = 'Hành động không được hỗ trợ.';
}
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    $response['success'] = false;
    $response['message'] = 'Lỗi truy vấn database: ' . $e->getMessage();
} catch (Throwable $e) {
    http_response_code(500);
    $response['success'] = false;
    $response['message'] = 'Lỗi hệ thống: ' . $e->getMessage();
}

echo json_encode($response);
$conn->close();