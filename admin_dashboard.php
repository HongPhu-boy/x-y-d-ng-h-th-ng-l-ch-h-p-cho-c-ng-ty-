<?php
// 1. Khởi động session để nhận diện người dùng đăng nhập
session_start(); 

// 2. Nhúng file kết nối chuẩn (Đã có cấu hình Port 3366 của cậu)
require_once 'config.php';

// 3. BẢO MẬT: Nếu chưa đăng nhập hoặc không phải Admin/Manager thì quay xe về trang chủ
if (!isset($_SESSION['user_role']) || (strcasecmp($_SESSION['user_role'], 'Admin') !== 0 && strcasecmp($_SESSION['user_role'], 'Manager') !== 0)) {
    header("Location: index.php?error=Vui lòng đăng nhập tài khoản quản trị để truy cập!");
    exit();
}

// 4. Lấy thông tin tài khoản đang đăng nhập để hiển thị lên giao diện avatar
$display_name = !empty($_SESSION['full_name']) ? $_SESSION['full_name'] : ($_SESSION['username'] ?? 'Quản trị viên');
// Tách lấy chữ cái cuối của tên để làm hình tròn đại diện (Ví dụ: Nguyễn Văn Hùng -> H)
$name_parts = explode(" ", $display_name);
$avatar_letter = strtoupper(substr(end($name_parts), 0, 1));

// Lấy số liệu cho các thẻ Card (Giữ nguyên logic truy vấn của cậu)
$total_meetings_query = $conn->query("SELECT COUNT(*) as total FROM booking_room WHERE status = 'confirmed'");
$total_meetings = $total_meetings_query ? $total_meetings_query->fetch_assoc()['total'] : 0;

$total_hours_query = $conn->query("SELECT SUM(TIMESTAMPDIFF(HOUR, start_time, end_time)) as total FROM booking_room WHERE status = 'confirmed'");
$total_hours = 0;
if ($total_hours_query) {
    $hours_data = $total_hours_query->fetch_assoc();
    $total_hours = $hours_data['total'] ?? 0;
}

$active_rooms_query = $conn->query("SELECT COUNT(*) as total FROM rooms");
$active_rooms = $active_rooms_query ? $active_rooms_query->fetch_assoc()['total'] : 0;

// Lấy danh sách Top Organizers
$organizers_result = $conn->query("SELECT u.full_name, COUNT(b.booking_id) as count FROM users u INNER JOIN booking_room b ON u.id = b.creator_id GROUP BY u.id ORDER BY count DESC LIMIT 3");
$top_organizers = [];
if ($organizers_result) {
    while($row = $organizers_result->fetch_assoc()) { 
        $top_organizers[] = $row; 
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>XYZ Rooms - Dashboard Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-[#0b1329] text-gray-200 font-sans flex h-screen overflow-hidden">

    <div class="w-64 bg-[#0f172a] flex flex-col justify-between border-r border-gray-800">
        <div class="p-5">
            <div class="flex items-center space-x-3 text-xl font-bold text-blue-400 mb-8">
                <i class="fa-solid fa-building-user"></i><span>XYZ Rooms</span>
            </div>
            <nav class="space-y-2">
                
                <a href="#" class="nav-item"><i class="fa-solid fa-plus w-5"></i><span>Book a Room</span></a>
                <a href="#" class="nav-item"><i class="fa-solid fa-calendar-days w-5"></i><span>My Meetings</span></a>
                <a href="#" class="nav-item"><i class="fa-solid fa-bell w-5"></i><span>Invitations</span></a>
                <a href="#" class="nav-item"><i class="fa-solid fa-sliders w-5"></i><span>Room Management</span></a>
                <a href="#" class="nav-item"><i class="fa-solid fa-users w-5"></i><span>User Accounts</span></a>
                <a href="admin_dashboard.php" class="nav-item active"><i class="fa-solid fa-chart-pie w-5"></i><span>Dashboard</span></a>
                <a href="admin_analytics.php" class="nav-item"><i class="fa-solid fa-chart-line w-5"></i><span>Analytics</span></a>
            </nav>
        </div>
        
        <div class="p-4 border-t border-gray-800 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-purple-600 rounded-full flex items-center justify-center text-white font-bold">
                    <?= htmlspecialchars($avatar_letter) ?>
                </div>
                <div>
                    <p class="text-sm font-semibold text-white"><?= htmlspecialchars($display_name) ?></p>
                    <p class="text-xs text-emerald-400 capitalize"><?= htmlspecialchars($_SESSION['user_role'] ?? 'Staff') ?></p>
                </div>
            </div>
            <a href="index.php" title="Đăng xuất">
                <i class="fa-solid fa-right-from-bracket text-gray-500 hover:text-red-400 cursor-pointer"></i>
            </a>
        </div>
    </div>

    <div class="flex-1 flex flex-col overflow-y-auto custom-scrollbar">
        <header class="p-6 flex justify-between items-center border-b border-gray-800">
            <div>
                <h1 class="text-2xl font-bold text-white">Dashboard</h1>
                <p class="text-sm text-gray-400">Overview Panel — Hệ thống XYZ Rooms</p>
            </div>
        </header>

        <main class="p-6 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="stat-card">
                    <p class="stat-title">Total Meetings</p>
                    <p class="stat-value text-blue-400"><?= $total_meetings ?></p>
                    <p class="text-xs text-green-400 mt-1"><i class="fa-solid fa-arrow-trend-up"></i> +18% vs last month</p>
                </div>
                <div class="stat-card">
                    <p class="stat-title">Hours Booked</p>
                    <p class="stat-value text-emerald-400"><?= $total_hours ?>h</p>
                    <p class="text-xs text-green-400 mt-1"><i class="fa-solid fa-arrow-trend-up"></i> +9% vs last month</p>
                </div>
                <div class="stat-card">
                    <p class="stat-title">Active Rooms</p>
                    <p class="stat-value text-amber-400"><?= $active_rooms ?></p>
                    <p class="text-xs text-gray-400 mt-1">steady vs last month</p>
                </div>
                <div class="stat-card">
                    <p class="stat-title">Utilization</p>
                    <p class="stat-value text-purple-400">71%</p>
                    <p class="text-xs text-green-400 mt-1"><i class="fa-solid fa-arrow-trend-up"></i> +4% vs last month</p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6">
                <div class="chart-container">
                    <h3 class="stat-title mb-4">Top Meeting Organizers</h3>
                    <div class="space-y-4 mb-6">
                        <?php 
                        // ĐÃ SỬA LỖI DẤU NHÁY Ở ĐÂY
                        if (empty($top_organizers)) {
                            echo '<p class="text-sm text-gray-500 italic">Chưa có dữ liệu cuộc họp nào được xác nhận.</p>';
                        } else {
                            $idx = 1; 
                            $colors = ['bg-purple-500', 'bg-blue-500', 'bg-teal-500'];
                            foreach($top_organizers as $org): 
                        ?>
                            <div class="flex justify-between items-center text-sm">
                                <span><?= $idx . ". " . htmlspecialchars($org['full_name']) ?></span>
                                <span class="font-semibold text-purple-400"><?= $org['count'] ?> meetings</span>
                            </div>
                            <div class="w-full bg-gray-700 h-2 rounded-full">
                                <div class="h-2 rounded-full <?= $colors[($idx-1) % 3] ?>" style="width: <?= min(($org['count'] * 10), 100) ?>%"></div>
                            </div>
                        <?php 
                            $idx++; 
                            endforeach; 
                        }
                        ?>
                    </div>
                    <div class="pt-4 border-t border-gray-800">
                        <h4 class="stat-title mb-2">Hours Trend</h4>
                        <div class="h-24"><canvas id="trendChart"></canvas></div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script src="js/dashboard.js"></script>
</body>
</html>
<?php $conn->close(); ?>