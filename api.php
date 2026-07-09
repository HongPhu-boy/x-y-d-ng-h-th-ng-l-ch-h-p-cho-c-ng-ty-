<?php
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

    /* ====================== ROOM MANAGEMENT ====================== */
    case 'get_rooms':
        $result = $conn->query("SELECT * FROM rooms ORDER BY floor, room_name");
        $rooms = [];
        while ($row = $result->fetch_assoc()) {
            $rooms[] = $row;
        }
        echo json_encode(['success' => true, 'rooms' => $rooms]);
        exit;

    case 'add_room':
    case 'edit_room':
        $room_id     = (int)($data['id'] ?? 0);
        $room_name   = trim($data['room_name'] ?? '');
        $capacity    = (int)($data['capacity'] ?? 10);
        $floor       = trim($data['floor'] ?? '');
        $status      = $data['status'] ?? 'available';
        $description = trim($data['description'] ?? '');

        $projector   = (int)($data['projector'] ?? 0);
        $camera      = (int)($data['camera'] ?? 0);
        $microphone  = (int)($data['microphone'] ?? 0);
        $tv_screen   = (int)($data['tv_screen'] ?? 0);
        $whiteboard  = (int)($data['whiteboard'] ?? 0);
        $wifi        = (int)($data['wifi'] ?? 0);
        $coffee      = (int)($data['coffee'] ?? 0);

        if ($room_name === '' || $floor === '') {
            $response['message'] = 'Tên phòng và tầng không được để trống.';
            echo json_encode($response);
            exit;
        }

        // LƯU Ý: status (varchar) và description (text) phải bind kiểu "s", không phải "i".
        // Bind nhầm "i" sẽ khiến mysqli ép 2 giá trị này về số nguyên -> mất dữ liệu.
        if ($data['action'] === 'add_room') {
            $stmt = $conn->prepare("INSERT INTO rooms 
                (room_name, capacity, floor, status, projector, camera, microphone, tv_screen, whiteboard, wifi, coffee, description)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sissiiiiiiis", $room_name, $capacity, $floor, $status,
                             $projector, $camera, $microphone, $tv_screen, $whiteboard, $wifi, $coffee, $description);
        } else {
            $stmt = $conn->prepare("UPDATE rooms SET 
                room_name=?, capacity=?, floor=?, status=?, projector=?, camera=?, microphone=?, 
                tv_screen=?, whiteboard=?, wifi=?, coffee=?, description=? 
                WHERE id=?");
            $stmt->bind_param("sissiiiiiiisi", $room_name, $capacity, $floor, $status,
                             $projector, $camera, $microphone, $tv_screen, $whiteboard, $wifi, $coffee, $description, $room_id);
        }

        if ($stmt->execute()) {
            $response['success'] = true;
            $response['message'] = ($data['action'] === 'add_room') ? 'Thêm phòng thành công!' : 'Cập nhật phòng thành công!';
            if ($data['action'] === 'add_room') $response['room_id'] = $conn->insert_id;
        } else {
            $response['message'] = 'Lỗi database: ' . $conn->error;
        }
        break;

    case 'delete_room':
        $room_id = (int)($data['id'] ?? 0);
        if ($room_id <= 0) {
            $response['message'] = 'ID phòng không hợp lệ.';
            echo json_encode($response);
            exit;
        }
        $stmt = $conn->prepare("DELETE FROM rooms WHERE id = ?");
        $stmt->bind_param("i", $room_id);
        $response['success'] = $stmt->execute();
        $response['message'] = $response['success'] ? 'Xóa phòng thành công!' : 'Không thể xóa phòng (có thể đang có lịch đặt).';
        break;

    /* ====================== TIMELINE ====================== */
    case 'get_bookings_for_timeline':
        $date = $data['date'] ?? date('Y-m-d');

        // Lấy cả rooms và bookings cùng lúc
        $roomsResult = $conn->query("SELECT * FROM rooms ORDER BY floor, room_name");
        $rooms = [];
        while ($row = $roomsResult->fetch_assoc()) $rooms[] = $row;

        $stmt = $conn->prepare("
            SELECT b.booking_id, b.title, b.start_time, b.end_time, b.status,
                   r.room_name, r.id as room_id
            FROM booking_room b
            JOIN rooms r ON b.room_id = r.id
            WHERE DATE(b.start_time) = ? AND b.status != 'cancelled'
            ORDER BY r.room_name, b.start_time
        ");
        $stmt->bind_param("s", $date);
        $stmt->execute();
        $result = $stmt->get_result();

        $bookings = [];
        while ($row = $result->fetch_assoc()) {
            $bookings[] = $row;
        }

        echo json_encode([
            'success' => true,
            'rooms' => $rooms,
            'bookings' => $bookings,
            'date' => $date
        ]);
        exit;

    /* ====================== BOOKING ====================== */
    case 'add_booking':
        $room_id    = (int)($data['room_id'] ?? 0);
        $title      = trim($data['title'] ?? '');
        $start_time = $data['start_time'] ?? '';
        $end_time   = $data['end_time'] ?? '';

        if ($room_id <= 0 || $title === '' || $start_time === '' || $end_time === '') {
            $response['message'] = 'Vui lòng điền đầy đủ thông tin bắt buộc.';
            echo json_encode($response);
            exit;
        }

        $start_ts = strtotime($start_time);
        $end_ts   = strtotime($end_time);
        if (!$start_ts || !$end_ts || $start_ts >= $end_ts) {
            $response['message'] = 'Thời gian bắt đầu phải nhỏ hơn thời gian kết thúc.';
            echo json_encode($response);
            exit;
        }

        $room_check = $conn->prepare("SELECT id FROM rooms WHERE id = ?");
        $room_check->bind_param("i", $room_id);
        $room_check->execute();
        if ($room_check->get_result()->num_rows === 0) {
            $response['message'] = 'Phòng không tồn tại.';
            echo json_encode($response);
            exit;
        }

        $conflict_stmt = $conn->prepare("
            SELECT booking_id FROM booking_room 
            WHERE room_id = ? AND status != 'cancelled'
            AND ((start_time <= ? AND end_time > ?) OR (start_time < ? AND end_time >= ?))
        ");
        $conflict_stmt->bind_param("issss", $room_id, $end_time, $start_time, $end_time, $start_time);
        $conflict_stmt->execute();

        if ($conflict_stmt->get_result()->num_rows > 0) {
            $response['message'] = 'Phòng đã được đặt trong khung giờ này.';
            echo json_encode($response);
            exit;
        }

        $insert_stmt = $conn->prepare("
            INSERT INTO booking_room (room_id, title, start_time, end_time, creator_id, status) 
            VALUES (?, ?, ?, ?, ?, 'confirmed')
        ");
        $insert_stmt->bind_param("isssi", $room_id, $title, $start_time, $end_time, $current_user_id);

        if ($insert_stmt->execute()) {
            $response['success'] = true;
            $response['message'] = 'Đặt phòng thành công!';
            $response['booking_id'] = $conn->insert_id;
        } else {
            $response['message'] = 'Lỗi khi lưu: ' . $conn->error;
        }
        break;

    // ================== CÁC CASE KHÁC ==================
    case 'cancel_booking':
    case 'restore_booking':
    case 'respond_invitation':
    case 'edit_booking_title':
        // Paste code cũ của bạn vào đây
        break;

    default:
        $response['message'] = 'Hành động không được hỗ trợ.';
}
} catch (mysqli_sql_exception $e) {
    // Lỗi truy vấn MySQL (sai tên cột, sai tên bảng, ràng buộc khóa ngoại...) sẽ hiện rõ ở đây
    // thay vì làm PHP crash im lặng và trả về HTML/lỗi không phải JSON.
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