<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// 1. Kết nối cơ sở dữ liệu
$host = "127.0.0.1";
$port = "3366"; // Cổng 3366 khớp hình chụp phpMyAdmin của cậu
$user = "root";
$pass = "";
$dbname = "meeting_room";

$conn = new mysqli($host, $user, $pass, $dbname, $port);

if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Kết nối Database thất bại: " . $conn->connect_error]);
    exit();
}

$method = $_SERVER['REQUEST_METHOD'];

// ==========================================================================
// XỬ LÝ PHƯƠNG THỨC GET: LẤY DỮ LIỆU ĐỔ LÊN GIAO DIỆN & TIMELINE
// ==========================================================================
if ($method === 'GET') {
    $action = isset($_GET['action']) ? $_GET['action'] : '';

    // Action 1: Lấy danh sách tất cả các phòng họp
    if ($action === 'get_rooms') {
        $sql = "SELECT * FROM rooms ORDER BY created_at DESC";
        $result = $conn->query($sql);
        $rooms = [];
        
        while ($row = $result->fetch_assoc()) {
            $row['current_status'] = ($row['status'] == 1 || $row['status'] == 'Available' || $row['status'] == 'available') ? 'available' : 'occupied';
            $rooms[] = $row;
        }
        echo json_encode($rooms);
        exit();
    }

    // Action 2: Lấy danh sách lịch đặt phòng để vẽ lên Timeline
    if ($action === 'get_timeline') {
        $today = date('Y-m-d');
        // Sử dụng INNER JOIN để đồng bộ thông tin vẽ timeline
        $sql = "SELECT b.*, r.room_name FROM bookings b 
                JOIN rooms r ON b.room_id = r.id 
                WHERE DATE(b.start_time) = '$today' 
                ORDER BY b.start_time ASC";
        
        $result = $conn->query($sql);
        $bookings = [];
        
        while ($row = $result->fetch_assoc()) {
            $bookings[] = $row;
        }
        echo json_encode($bookings);
        exit();
    }
}

// ==========================================================================
// XỬ LÝ PHƯƠNG THỨC POST: THÊM MỚI, SỬA PHÒNG HOẶC ĐẶT LỊCH PHÒNG HỌP
// ==========================================================================
if ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        echo json_encode(["success" => false, "message" => "Dữ liệu form gửi lên không hợp lệ!"]);
        exit();
    }

    // CHỨC NĂNG BỔ SUNG: Xử lý Đặt lịch họp từ trang book_room.php
    if (isset($input['action']) && $input['action'] === 'add_booking') {
        $room_id = intval($input['room_id']);
        $title = $conn->real_escape_string($input['title']);
        $start_time = $conn->real_escape_string($input['start_time']);
        $end_time = $conn->real_escape_string($input['end_time']);
        
        // Kiểm tra logic trùng lịch phòng họp
        $check_sql = "SELECT * FROM bookings 
                      WHERE room_id = $room_id 
                      AND (
                          ('$start_time' >= start_time AND '$start_time' < end_time) OR 
                          ('$end_time' > start_time AND '$end_time' <= end_time) OR
                          (start_time >= '$start_time' AND start_time < '$end_time')
                      )";
        $check_res = $conn->query($check_sql);

        if ($check_res->num_rows > 0) {
            echo json_encode(["success" => false, "message" => "Trùng lịch rồi! Khoảng thời gian này phòng họp đã có người đặt trước."]);
            exit();
        }

        // Thực hiện lưu - Khớp 100% cột `user_name` theo cấu trúc bảng của cậu
        $sql = "INSERT INTO bookings (room_id, user_name, title, start_time, end_time) 
                VALUES ($room_id, 'Morgan Lee', '$title', '$start_time', '$end_time')";
        
        if ($conn->query($sql)) {
            echo json_encode(["success" => true, "message" => "Đặt lịch phòng họp thành công!"]);
        } else {
            echo json_encode(["success" => false, "message" => "Lỗi hệ thống khi lưu lịch đặt: " . $conn->error]);
        }
        exit();
    }

    // CHỨC NĂNG CŨ: Thêm mới hoặc Cập nhật thông tin phòng họp
    $id = isset($input['id']) ? $input['id'] : '';
    $room_name = $conn->real_escape_string($input['room_name']);
    $capacity = intval($input['capacity']);
    $floor = $conn->real_escape_string($input['floor']);
    $status = $conn->real_escape_string($input['status']); 
    $description = isset($input['description']) ? $conn->real_escape_string($input['description']) : '';

    $projector = intval($input['projector']);
    $camera = intval($input['camera']);
    $microphone = intval($input['microphone']);
    $tv_screen = intval($input['tv_screen']);
    $whiteboard = intval($input['whiteboard']);
    $wifi = intval($input['wifi']);
    $coffee = intval($input['coffee']);

    if (!empty($id)) {
        // Thực hiện CẬP NHẬT (EDIT)
        $sql = "UPDATE rooms SET 
                room_name='$room_name', capacity=$capacity, floor='$floor', status='$status',
                projector=$projector, camera=$camera, microphone=$microphone, tv_screen=$tv_screen, 
                whiteboard=$whiteboard, wifi=$wifi, coffee=$coffee, description='$description' 
                WHERE id=$id";
        
        if ($conn->query($sql)) {
            echo json_encode(["success" => true, "message" => "Cập nhật thông tin phòng thành công!"]);
        } else {
            echo json_encode(["success" => false, "message" => "Lỗi cập nhật: " . $conn->error]);
        }
    } else {
        // ĐÃ SỬA: Thực hiện THÊM MỚI (ADD) bằng dấu comment hợp lệ trong PHP
        $sql = "INSERT INTO rooms (room_name, capacity, floor, status, is_using, projector, camera, microphone, tv_screen, whiteboard, wifi, coffee, description) 
                VALUES ('$room_name', $capacity, '$floor', '$status', 0, $projector, $camera, $microphone, $tv_screen, $whiteboard, $wifi, $coffee, '$description')";
        
        if ($conn->query($sql)) {
            echo json_encode(["success" => true, "message" => "Thêm phòng họp mới thành công!"]);
        } else {
            echo json_encode(["success" => false, "message" => "Lỗi thêm phòng: " . $conn->error]);
        }
    }
    exit();
}

// ==========================================================================
// XỬ LÝ PHƯƠNG THỨC DELETE: XÓA PHÒNG HỌP
// ==========================================================================
if ($method === 'DELETE') {
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if ($id > 0) {
        $check_sql = "SELECT COUNT(*) as total FROM bookings WHERE room_id = $id";
        $check_res = $conn->query($check_sql)->fetch_assoc();
        
        if ($check_res['total'] > 0) {
            echo json_encode(["success" => false, "message" => "Không thể xóa! Phòng họp này đang có lịch đặt của người dùng."]);
            exit();
        }

        $sql = "DELETE FROM rooms WHERE id = $id";
        if ($conn->query($sql)) {
            echo json_encode(["success" => true, "message" => "Đã xóa phòng họp khỏi hệ thống thành công!"]);
        } else {
            echo json_encode(["success" => false, "message" => "Lỗi khi xóa: " . $conn->error]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "ID phòng không hợp lệ!"]);
    }
    exit();
}

$conn->close();
?>