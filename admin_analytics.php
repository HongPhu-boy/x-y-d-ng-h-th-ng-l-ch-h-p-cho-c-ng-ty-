<?php
// 1. Khởi động session để bảo mật và nhận diện thành viên quản trị
session_start();

// 2. Nhúng file cấu hình kết nối cơ sở dữ liệu chuẩn (Port 3366)
require_once 'config.php';

// 3. BẢO MẬT: Chặn người lạ truy cập nếu chưa đăng nhập tài khoản thuộc nhóm Admin/Manager
if (!isset($_SESSION['user_role']) || (strcasecmp($_SESSION['user_role'], 'Admin') !== 0 && strcasecmp($_SESSION['user_role'], 'Manager') !== 0)) {
    header("Location: index.php?error=Vui lòng đăng nhập tài khoản quản trị để truy cập trung tâm điều khiển!");
    exit();
}

// 4. Lấy thông tin tài khoản hiển thị ở góc dưới thanh Sidebar
$display_name = !empty($_SESSION['full_name']) ? $_SESSION['full_name'] : ($_SESSION['username'] ?? 'Quản trị viên');
$name_parts = explode(" ", $display_name);
$avatar_letter = strtoupper(substr(end($name_parts), 0, 1));

// ==========================================================================
// 5. KHỐI TRUY VẤN DỮ LIỆU SỐ LIỆU THỐNG KÊ (DASHBOARD TRÊN ĐẦU)
// ==========================================================================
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

// Tính toán Tỷ lệ Utilization (%) Động dựa trên dữ liệu thực tế
$utilization = 0;
if ($active_rooms > 0 && $total_hours > 0) {
    // Giả định tiêu chuẩn vận hành tối đa của 1 phòng trong tháng là 160 giờ làm việc
    $max_possible_hours = $active_rooms * 160; 
    $utilization = round(($total_hours / $max_possible_hours) * 100);
    if ($utilization > 100) $utilization = 100; // Giới hạn trần 100%
}

// Lấy danh sách Top 3 Người tổ chức cuộc họp thực tế (Đã lọc theo cuộc họp confirmed)
$organizers_result = $conn->query("SELECT u.full_name, COUNT(b.booking_id) as count FROM users u INNER JOIN booking_room b ON u.id = b.creator_id WHERE b.status = 'confirmed' GROUP BY u.id ORDER BY count DESC LIMIT 3");
$top_organizers = [];
if ($organizers_result) {
    while($row = $organizers_result->fetch_assoc()) { 
        $top_organizers[] = $row; 
    }
}

// ==========================================================================
// 6. KHỐI TRUY VẤN DỮ LIỆU BIỂU ĐỒ (DỮ LIỆU THẬT THEO THÁNG)
// ==========================================================================

// Khởi tạo các mảng rỗng chứa dữ liệu biểu đồ Monthly Volume và Hours Trend
$monthly_labels = [];
$monthly_volume = [];
$trend_hours = [];

$monthly_chart_query = $conn->query("
    SELECT 
        DATE_FORMAT(start_time, '%b') as month_name, 
        COUNT(*) as volume,
        SUM(TIMESTAMPDIFF(HOUR, start_time, end_time)) as hours
    FROM booking_room 
    WHERE status = 'confirmed'
    GROUP BY YEAR(start_time), MONTH(start_time)
    ORDER BY YEAR(start_time) ASC, MONTH(start_time) ASC
    LIMIT 6
");

if ($monthly_chart_query) {
    while ($row = $monthly_chart_query->fetch_assoc()) {
        $monthly_labels[] = $row['month_name'];
        $monthly_volume[] = (int)$row['volume'];
        $trend_hours[]  = (int)($row['hours'] ?? 0);
    }
}

// Lấy dữ liệu hiệu suất riêng của từng phòng học (Room Utilization Chart)
$room_labels = []; 
$room_hours = [];
$room_result = $conn->query("SELECT r.room_name, SUM(TIMESTAMPDIFF(HOUR, b.start_time, b.end_time)) as total_hours FROM rooms r LEFT JOIN booking_room b ON r.id = b.room_id AND b.status = 'confirmed' GROUP BY r.id");

if ($room_result) {
    while($row = $room_result->fetch_assoc()) {
        $room_labels[] = $row['room_name'];
        $room_hours[] = (int)($row['total_hours'] ?? 0);
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>XYZ Rooms - Central Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-[#0b1329] text-gray-200 font-sans flex h-screen overflow-hidden">

    <div class="w-64 bg-[#0f172a] flex flex-col justify-between border-r border-gray-800 flex-shrink-0">
        <div class="p-5">
            <div class="flex items-center space-x-3 text-xl font-bold text-blue-400 mb-8">
                <i class="fa-solid fa-building-user"></i><span>XYZ Rooms</span>
            </div>
            
            <nav class="space-y-1">
                <?php $current_page = basename($_SERVER['PHP_SELF']); ?>
                
                <a href="dashboard.php" class="nav-item <?= ($current_page == 'dashboard.php' || $current_page == 'dashboard.php') ? 'active' : '' ?>">
                    <i class="fa-solid fa-house w-5"></i><span>Dashboard</span>
                </a>

                <a href="book_room.php" class="nav-item <?= ($current_page == 'book_room.php') ? 'active' : '' ?>">
                    <i class="fa-solid fa-plus w-5"></i><span>Book a Room</span>
                </a>

                <a href="my_meetings.php" class="nav-item <?= ($current_page == 'my_meetings.php') ? 'active' : '' ?>">
                    <i class="fa-solid fa-calendar-days w-5"></i><span>My Meetings</span>
                </a>

                <a href="invitations.php" class="nav-item <?= ($current_page == 'invitations.php') ? 'active' : '' ?>">
                    <i class="fa-solid fa-bell w-5"></i><span>Invitations</span>
                </a>

                <a href="room_management.php" class="nav-item <?= ($current_page == 'room_management.php' ? 'active' : '') ?>">
                    <i class="fa-solid fa-sliders w-5"></i><span>Room Management</span>
                </a>

                <a href="user_accounts.php" class="nav-item <?= ($current_page == 'user_accounts.php' ? 'active' : '') ?>">
                    <i class="fa-solid fa-users w-5"></i><span>User Accounts</span>
                </a>
                <a href="admin_analytics.php" class="nav-item <?= ($current_page == 'admin_analytics.php' ? 'active' : '') ?>">
                    <i class="fa-solid fa-chart-line w-5"></i><span>Analytics</span>
                </a>
            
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
            <a href="index.php" title="Đăng xuất hệ thống">
                <i class="fa-solid fa-right-from-bracket text-gray-500 hover:text-red-400 cursor-pointer"></i>
            </a>
        </div>
    </div>

    <div class="flex-1 flex flex-col overflow-y-auto custom-scrollbar">
        <header class="p-6 flex justify-between items-center border-b border-gray-800">
            <div>
                <h1 class="text-2xl font-bold text-white">Trạm Quản Trị Hệ Thống</h1>
                <p class="text-sm text-gray-400">Overview & Deep-dive Analytics Panel — Hệ thống XYZ Rooms</p>
            </div>
        </header>

        <main class="p-6 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="stat-card">
                    <p class="stat-title">Total Meetings</p>
                    <p class="stat-value text-blue-400"><?= $total_meetings ?></p>
                    <p class="text-xs text-green-400 mt-1"><i class="fa-solid fa-arrow-trend-up"></i> Tự động cập nhật</p>
                </div>
                <div class="stat-card">
                    <p class="stat-title">Hours Booked</p>
                    <p class="stat-value text-emerald-400"><?= $total_hours ?>h</p>
                    <p class="text-xs text-green-400 mt-1"><i class="fa-solid fa-arrow-trend-up"></i> Dựa trên thời gian thực</p>
                </div>
                <div class="stat-card">
                    <p class="stat-title">Active Rooms</p>
                    <p class="stat-value text-amber-400"><?= $active_rooms ?></p>
                    <p class="text-xs text-gray-400 mt-1">Tổng số phòng hiện có</p>
                </div>
                <div class="stat-card">
                    <p class="stat-title">Utilization</p>
                    <p class="stat-value text-purple-400"><?= $utilization ?>%</p>
                    <p class="text-xs text-green-400 mt-1"><i class="fa-solid fa-chart-pie"></i> Hiệu suất sử dụng</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                
                <div class="chart-container flex flex-col justify-between">
                    <div>
                        <h3 class="stat-title mb-4">Top Meeting Organizers</h3>
                        <div class="space-y-4 mb-6">
                            <?php 
                            if (empty($top_organizers)) {
                                echo '<p class="text-sm text-gray-500 italic">Chưa có dữ liệu cuộc họp nào được xác nhận.</p>';
                            } else {
                                $idx = 1; 
                                $colors = ['bg-purple-500', 'bg-blue-500', 'bg-teal-500'];
                                // Tính giá trị lớn nhất làm mốc tính % chiều dài thanh tiến trình
                                $max_count = max(array_column($top_organizers, 'count'));
                                foreach($top_organizers as $org): 
                                    $percent = ($max_count > 0) ? round(($org['count'] / $max_count) * 100) : 0;
                            ?>
                                <div class="flex justify-between items-center text-sm">
                                    <span><?= $idx . ". " . htmlspecialchars($org['full_name']) ?></span>
                                    <span class="font-semibold text-purple-400"><?= $org['count'] ?> meetings</span>
                                </div>
                                <div class="w-full bg-gray-700 h-2 rounded-full">
                                    <div class="h-2 rounded-full <?= $colors[($idx-1) % 3] ?>" style="width: <?= $percent ?>%"></div>
                                </div>
                            <?php 
                                $idx++; 
                                endforeach; 
                            }
                            ?>
                        </div>
                    </div>
                    
                    <div class="pt-4 border-t border-gray-800">
                        <h4 class="stat-title mb-2">Hours Booked Trend</h4>
                        <div class="h-28"><canvas id="trendChart"></canvas></div>
                    </div>
                </div>

                <div class="chart-container">
                    <h3 class="stat-title mb-4">Monthly Meeting Volume</h3>
                    <div class="h-64"><canvas id="monthlyChart"></canvas></div>
                </div>

            </div>

            <div class="chart-container">
                <h3 class="stat-title mb-4">Room Utilization (Hours)</h3>
                <div class="h-64"><canvas id="roomChart"></canvas></div>
            </div>
        </main>
    </div>

    <script>
        const dbRoomLabels    = <?= json_encode($room_labels); ?>;
        const dbRoomHours     = <?= json_encode($room_hours); ?>;
        const dbMonthlyLabels = <?= json_encode($monthly_labels); ?>;
        const dbMonthlyVolume = <?= json_encode($monthly_volume); ?>;
        const dbTrendHours    = <?= json_encode($trend_hours); ?>;
    </script>

    <script>
    document.addEventListener("DOMContentLoaded", function () {
        const gridColor = '#1f2937';
        const labelColor = '#94a3b8';

        // 1. Biểu đồ Xu hướng đường (Trend Chart) - ĐÃ ĐỒ DỮ LIỆU THẬT
        const ctxTrend = document.getElementById('trendChart').getContext('2d');
        new Chart(ctxTrend, {
            type: 'line',
            data: {
                labels: dbMonthlyLabels, // Đồng bộ nhãn tháng thật
                datasets: [{
                    data: dbTrendHours,  // Số giờ thực tế theo từng tháng từ Database
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.05)',
                    fill: true,
                    tension: 0.4,
                    pointRadius: dbTrendHours.length > 0 ? 2 : 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { display: false }, x: { display: false } }
            }
        });

        // 2. Biểu đồ cột đứng (Monthly Volume Chart) - ĐÃ ĐỒ DỮ LIỆU THẬT
        const ctxMonthly = document.getElementById('monthlyChart').getContext('2d');
        new Chart(ctxMonthly, {
            type: 'bar',
            data: {
                labels: dbMonthlyLabels, // Nhãn tháng thực tế
                datasets: [{
                    data: dbMonthlyVolume, // Số lượng cuộc họp thực tế
                    backgroundColor: '#3b82f6',
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { grid: { color: gridColor }, ticks: { color: labelColor, stepSize: 1 } },
                    x: { grid: { display: false }, ticks: { color: labelColor } }
                }
            }
        });

        // 3. Biểu đồ cột ngang (Room Utilization Chart) - ĐÃ ĐỒ DỮ LIỆU THẬT
        const ctxRoom = document.getElementById('roomChart').getContext('2d');
        new Chart(ctxRoom, {
            type: 'bar',
            data: {
                labels: dbRoomLabels,
                datasets: [{
                    data: dbRoomHours,
                    backgroundColor: ['#3b82f6', '#10b981', '#f59e0b', '#8b5cf6', '#ef4444'],
                    borderRadius: 4
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { grid: { display: false }, ticks: { color: labelColor } },
                    x: { grid: { color: gridColor }, ticks: { color: labelColor, stepSize: 1 } }
                }
            }
        });
    });
    </script>
</body>
</html>
<?php $conn->close(); ?>