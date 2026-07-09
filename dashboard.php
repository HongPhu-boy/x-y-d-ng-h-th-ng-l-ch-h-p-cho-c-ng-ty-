<?php
session_start();
require_once 'config.php';

$current_user_id = $_SESSION['user_id'] ?? 1;

// ==========================================================================
// MỐC THỜI GIAN "HIỆN TẠI" GIẢ LẬP CHO DEMO (vì dữ liệu demo nằm ở 06/2026)
// Cậu chỉnh giờ này để test các ngày khác nhau: trước/trong/sau cuộc họp
// ==========================================================================
$demo_now_datetime = '2026-06-16 11:00:00';

$target_year  = isset($_GET['year'])  ? (int)$_GET['year']  : 2026;
$target_month = isset($_GET['month']) ? (int)$_GET['month'] : 6;

if ($target_month < 1)  { $target_month = 12; $target_year--; }
if ($target_month > 12) { $target_month = 1;  $target_year++; }

$first_day_ts   = mktime(0, 0, 0, $target_month, 1, $target_year);
$days_in_month  = (int)date('t', $first_day_ts);
$start_weekday  = (int)date('w', $first_day_ts);
$month_year_lbl = date('F Y', $first_day_ts);

$prev_month = $target_month - 1; $prev_year = $target_year;
if ($prev_month < 1) { $prev_month = 12; $prev_year--; }

$next_month = $target_month + 1; $next_year = $target_year;
if ($next_month > 12) { $next_month = 1; $next_year++; }

$demo_today_year  = 2026;
$demo_today_month = 6;
$demo_today_day   = 16;
$is_viewing_demo_month = ($target_year == $demo_today_year && $target_month == $demo_today_month);

// 1. MINI KPI CARDS
$my_meetings_query = "SELECT COUNT(*) as total FROM booking_room 
                      WHERE creator_id = $current_user_id 
                      AND YEAR(start_time) = $target_year 
                      AND MONTH(start_time) = $target_month 
                      AND status != 'cancelled'";
$my_meetings_res = mysqli_query($conn, $my_meetings_query);
$my_meetings_count = mysqli_fetch_assoc($my_meetings_res)['total'] ?? 0;

$avail_rooms_query = "SELECT COUNT(*) as total FROM rooms WHERE status = 'available' AND is_using = 0";
$avail_rooms_res = mysqli_query($conn, $avail_rooms_query);
$avail_rooms_count = mysqli_fetch_assoc($avail_rooms_res)['total'] ?? 0;

// ==========================================================================
// 2. TRẠNG THÁI ĐÁNH DẤU MÀU CHO TỪNG NGÀY TRONG THÁNG (RED / GREEN)
// Với mỗi ngày trong tháng đang xem:
//   - red_count: số cuộc họp ĐÃ BẮT ĐẦU HOẶC ĐÃ KẾT THÚC so với $demo_now_datetime
//   - green_count: số cuộc họp CHƯA TỚI GIỜ BẮT ĐẦU so với $demo_now_datetime
// Nếu ngày có ít nhất 1 cuộc đã/đang họp -> ĐỎ (ưu tiên đỏ)
// Nếu toàn bộ cuộc họp trong ngày đều ở tương lai -> XANH
// ==========================================================================
$dots_query = "SELECT 
                    DAY(start_time) as meeting_day,
                    SUM(CASE 
                        WHEN end_time <= '$demo_now_datetime' 
                          OR (start_time <= '$demo_now_datetime' AND end_time > '$demo_now_datetime') 
                        THEN 1 ELSE 0 END) as red_count,
                    SUM(CASE 
                        WHEN start_time > '$demo_now_datetime' 
                        THEN 1 ELSE 0 END) as green_count
               FROM booking_room 
               WHERE YEAR(start_time) = $target_year 
               AND MONTH(start_time) = $target_month 
               AND status != 'cancelled'
               GROUP BY DAY(start_time)";
$dots_res = mysqli_query($conn, $dots_query);

$day_status = []; // [ngày] => 'red' hoặc 'green'
while($row = mysqli_fetch_assoc($dots_res)) {
    $d = (int)$row['meeting_day'];
    if ((int)$row['red_count'] > 0) {
        $day_status[$d] = 'red';
    } elseif ((int)$row['green_count'] > 0) {
        $day_status[$d] = 'green';
    }
}

// 3. AGENDA HÔM NAY (cố định 16/06/2026 theo demo)
$agenda_query = "SELECT b.title, TIME_FORMAT(b.start_time, '%H:%i') as start_hm, 
                        TIME_FORMAT(b.end_time, '%H:%i') as end_hm, r.room_name 
                 FROM booking_room b 
                 JOIN rooms r ON b.room_id = r.id 
                 WHERE DATE(b.start_time) = '2026-06-16' AND b.status != 'cancelled'
                 ORDER BY b.start_time ASC";
$agenda_res = mysqli_query($conn, $agenda_query);

// 4. UPCOMING MEETINGS
$upcoming_query = "SELECT b.title, b.start_time, r.room_name 
                  FROM booking_room b 
                  JOIN rooms r ON b.room_id = r.id 
                  WHERE b.start_time >= '2026-06-16 00:00:00' AND b.status != 'cancelled' 
                  ORDER BY b.start_time ASC LIMIT 4";
$upcoming_res = mysqli_query($conn, $upcoming_query);

// 5. ROOM STATUS
$rooms_status_query = "SELECT room_name, is_using FROM rooms ORDER BY id ASC";
$rooms_status_res = mysqli_query($conn, $rooms_status_query);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - XYZ Rooms</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="app-container">
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="brand-logo"><i class="fa-solid fa-cube"></i></div>
            <span class="brand-text">XYZ Rooms</span>
        </div>
        <nav class="sidebar-menu">
            <a href="dashboard.php" class="nav-item active"><i class="fa-solid fa-house"></i> Dashboard</a>
            <a href="book_room.php" class="nav-item"><i class="fa-solid fa-plus"></i> Book a Room</a>
            <a href="my_meetings.php" class="nav-item"><i class="fa-solid fa-calendar-days"></i> My Meetings</a>
            <a href="invitations.php" class="nav-item"><i class="fa-solid fa-bell"></i> Invitations</a>
            <a href="room_management.php" class="nav-item"><i class="fa-solid fa-bars-progress"></i> Room Management</a>
            <a href="user_accounts.php" class="nav-item"><i class="fa-solid fa-users"></i> User Accounts</a>
            <a href="admin_analytics.php" class="nav-item"><i class="fa-solid fa-chart-simple"></i> Analytics</a>
        </nav>
        <div class="sidebar-user">
            <div class="user-avatar">JC</div>
            <div class="user-info">
                <div class="user-name">Jordan Chen</div>
                <div class="user-role">+84 903 456 789</div>
            </div>
            <a href="logout.php" class="logout-btn"><i class="fa-solid fa-right-from-bracket"></i></a>
        </div>
    </aside>

    <div class="main-wrapper">
        <header>
            <div class="header-title-area">
                <h1>Dashboard</h1>
                <div class="header-date">Monday, June 16, 2026</div>
            </div>
            <div class="header-actions">
                <button class="btn-sync"><i class="fa-solid fa-globe"></i> Sync Calendar</button>
                <button class="btn-action-dropdown"><i class="fa-solid fa-bolt"></i> Demo Accounts <i class="fa-solid fa-chevron-down"></i></button>
            </div>
        </header>

        <div class="content-container custom-scrollbar">

            <div class="dashboard-grid">
                <div class="calendar-section">
                    <div class="calendar-controls">
                        <div class="calendar-month-nav">
                            <a class="nav-arrow" href="dashboard.php?year=<?php echo $prev_year; ?>&month=<?php echo $prev_month; ?>">
                                <i class="fa-solid fa-chevron-left"></i>
                            </a>
                            <span class="current-month-year"><?php echo $month_year_lbl; ?></span>
                            <a class="nav-arrow" href="dashboard.php?year=<?php echo $next_year; ?>&month=<?php echo $next_month; ?>">
                                <i class="fa-solid fa-chevron-right"></i>
                            </a>
                        </div>
                    </div>

                    <div class="calendar-container">
                        <div class="calendar-weekdays">
                            <div>Su</div><div>Mo</div><div>Tu</div><div>We</div><div>Th</div><div>Fr</div><div>Sa</div>
                        </div>
                        <div class="calendar-days-grid">
                            <?php
                            for ($i = 0; $i < $start_weekday; $i++) {
                                echo '<div class="day-cell empty"></div>';
                            }

                            for ($day = 1; $day <= $days_in_month; $day++) {
                                $isToday = ($is_viewing_demo_month && $day == $demo_today_day);
                                $activeClass = $isToday ? 'active-day' : '';

                                echo '<div class="day-cell ' . $activeClass . '" data-day="' . $day . '">';
                                echo $day;

                                // ĐÁNH DẤU MÀU: xanh (sắp họp) hoặc đỏ (đã/đang họp)
                                if (isset($day_status[$day])) {
                                    $dotClass = ($day_status[$day] === 'red') ? 'dot-red' : 'dot-green';
                                    echo '<div class="dots-container">';
                                    echo '<span class="dot ' . $dotClass . '"></span>';
                                    echo '</div>';
                                }

                                echo '</div>';
                            }
                            ?>
                        </div>
                    </div>

                    <div class="agenda-container">
                        <div class="agenda-title">TODAY — JUNE 16</div>
                        <div class="agenda-list">
                            <?php if(mysqli_num_rows($agenda_res) > 0): ?>
                                <?php while($ag = mysqli_fetch_assoc($agenda_res)): ?>
                                    <div class="agenda-item">
                                        <div class="agenda-border"></div>
                                        <div class="agenda-details">
                                            <h3><?php echo htmlspecialchars($ag['title']); ?></h3>
                                            <p><?php echo $ag['start_hm'] . ' - ' . $ag['end_hm']; ?> &bull; <?php echo htmlspecialchars($ag['room_name']); ?></p>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <div class="agenda-item">
                                    <div class="agenda-border" style="background-color: #4b5563;"></div>
                                    <div class="agenda-details">
                                        <h3>No meetings scheduled</h3>
                                        <p>Enjoy your day!</p>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="widgets-section">
                    <div class="mini-kpi-row">
                        <div class="mini-card card-meetings">
                            <span class="card-num"><?php echo $my_meetings_count; ?></span>
                            <span class="card-label">My Meetings</span>
                        </div>
                        <div class="mini-card card-rooms">
                            <span class="card-num"><?php echo $avail_rooms_count; ?></span>
                            <span class="card-label">Rooms Available</span>
                        </div>
                    </div>

                    <div class="widget-box">
                        <div class="widget-header">UPCOMING MEETINGS</div>
                        <div class="upcoming-list">
                            <?php if(mysqli_num_rows($upcoming_res) > 0): ?>
                                <?php while($up = mysqli_fetch_assoc($upcoming_res)): ?>
                                    <div class="upcoming-item">
                                        <div class="indicator-line"></div>
                                        <div class="upcoming-info">
                                            <h4><?php echo htmlspecialchars($up['title']); ?></h4>
                                            <p><?php echo date('Y-m-d  •  H:i', strtotime($up['start_time'])); ?>  •  <?php echo htmlspecialchars($up['room_name']); ?></p>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <p style="font-size:13px; color:var(--text-gray-muted);">Không có cuộc họp sắp tới.</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="widget-box">
                        <div class="widget-header">ROOM STATUS</div>
                        <div class="status-list">
                            <?php if(mysqli_num_rows($rooms_status_res) > 0): ?>
                                <?php while($rm = mysqli_fetch_assoc($rooms_status_res)): ?>
                                    <div class="status-item">
                                        <span class="room-lbl"><?php echo htmlspecialchars($rm['room_name']); ?></span>
                                        <span class="status-dot-text <?php echo $rm['is_using'] == 1 ? 'occupied' : 'available'; ?>">
                                            <i class="fa-solid fa-circle"></i>
                                            <?php echo $rm['is_using'] == 1 ? 'occupied' : 'available'; ?>
                                        </span>
                                    </div>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="js/dashboard.js"></script>
</body>
</html>