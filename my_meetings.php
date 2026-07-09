<?php
session_start();
require_once 'config.php';

$current_user_id = $_SESSION['user_id'] ?? 1;

// Lấy thông tin User thực tế từ DB
$user_stmt = $conn->prepare("SELECT full_name, role, phone_number FROM users WHERE id = ?");
$user_stmt->bind_param("i", $current_user_id);
$user_stmt->execute();
$user_row = $user_stmt->get_result()->fetch_assoc();

$display_name = $user_row['full_name'] ?? 'Người dùng';
$user_phone   = $user_row['phone_number'] ?? ($user_row['role'] ?? '');
$name_parts   = explode(" ", $display_name);
$avatar_letter = strtoupper(substr(end($name_parts), 0, 1));

// Lấy danh sách cuộc họp an toàn từ DB (Đã bỏ bảng trung gian tránh lỗi hệ thống)
$query = "
    SELECT 
        b.booking_id, 
        b.title, 
        b.start_time, 
        b.end_time, 
        b.status, 
        b.creator_id,
        r.room_name, 
        u.full_name AS creator_name
    FROM booking_room b
    LEFT JOIN rooms r ON b.room_id = r.id
    LEFT JOIN users u ON b.creator_id = u.id
    WHERE b.creator_id = ? 
    ORDER BY b.start_time DESC
";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $current_user_id);
$stmt->execute();
$meetings_result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>XYZ Rooms - My Meetings</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/style_my_meetings.css">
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
                <a href="dashboard.php" class="nav-item"><i class="fa-solid fa-house"></i> Dashboard</a>
                <a href="book_room.php" class="nav-item"><i class="fa-solid fa-plus"></i> Book a Room</a>
                <a href="my_meetings.php" class="nav-item active"><i class="fa-solid fa-calendar-days"></i> My Meetings</a>
                <a href="invitations.php" class="nav-item"><i class="fa-solid fa-bell"></i> Invitations</a>
                <a href="room_management.php" class="nav-item"><i class="fa-solid fa-bars-progress"></i> Room Management</a>
                <a href="user_accounts.php" class="nav-item"><i class="fa-solid fa-users"></i> User Accounts</a>
                <a href="admin_analytics.php" class="nav-item"><i class="fa-solid fa-chart-simple"></i> Analytics</a>
            </nav>

            <div class="sidebar-user">
                <div class="user-avatar"><?php echo htmlspecialchars($avatar_letter); ?></div>
                <div class="user-info">
                    <div class="user-name"><?php echo htmlspecialchars($display_name); ?></div>
                    <div class="user-role"><?php echo htmlspecialchars($user_phone); ?></div>
                </div>
                <a href="logout.php" class="logout-btn"><i class="fa-solid fa-right-from-bracket"></i></a>
            </div>
        </aside>

        <div class="main-wrapper">
            <header>
                <div class="header-title-area">
                    <h1>My Meetings</h1>
                    <div class="header-date" id="currentHeaderDate">Loading date...</div>
                </div>
                <div class="header-actions">
                    <button class="btn-sync"><i class="fa-solid fa-globe"></i> Sync Calendar</button>
                </div>
            </header>

            <div id="toastContainer" class="toast-container"></div>

            <div class="content-container custom-scrollbar">
                <div class="filter-bar">
                    <div class="search-wrapper">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="meetingSearch" class="search-input" placeholder="Search meetings...">
                    </div>
                    <button class="filter-btn"><i class="fa-solid fa-user"></i> Organizer</button>
                    <button class="filter-btn"><i class="fa-solid fa-door-open"></i> Room</button>
                </div>

                <div class="meetings-list">
                    <?php if ($meetings_result && $meetings_result->num_rows > 0): ?>
                        <?php while ($row = $meetings_result->fetch_assoc()): 
                            $start_dt = new DateTime($row['start_time']);
                            $end_dt   = new DateTime($row['end_time']);
                            $m_date   = $start_dt->format('Y-m-d');
                            $m_time   = $start_dt->format('H:i') . '–' . $end_dt->format('H:i');
                            $is_organizer = ((int)$row['creator_id'] === (int)$current_user_id);
                        ?>
                            <div class="meeting-card" data-id="<?php echo $row['booking_id']; ?>">
                                <div class="meeting-left">
                                    <div class="meeting-icon-box">
                                        <i class="fa-regular fa-calendar"></i>
                                    </div>
                                    <div class="meeting-details">
                                        <div class="meeting-title-row">
                                            <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                                            <span class="badge badge-<?php echo htmlspecialchars($row['status']); ?>">
                                                <?php echo htmlspecialchars($row['status']); ?>
                                            </span>
                                            <?php if ($is_organizer): ?>
                                                <span class="badge badge-organizer">organizer</span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="meeting-meta-row">
                                            <span><?php echo $m_date; ?></span>
                                            <span class="meta-dot">&bull;</span>
                                            <span><?php echo $m_time; ?></span>
                                            <span class="meta-dot">&bull;</span>
                                            <span><?php echo htmlspecialchars($row['room_name'] ?? 'N/A'); ?></span>
                                            <span class="meta-dot">&bull;</span>
                                            <span>by <?php echo htmlspecialchars($row['creator_name'] ?? 'Unknown'); ?></span>
                                        </div>
                                        <div class="meeting-attendees">1 attendee</div>
                                    </div>
                                </div>
                                
                                <div class="meeting-actions">
                                    <?php if ($is_organizer): ?>
                                        <?php if ($row['status'] !== 'cancelled'): ?>
                                            <button class="btn-edit" onclick="editMeeting(<?php echo $row['booking_id']; ?>)">
                                                <i class="fa-regular fa-pen-to-square"></i> Edit
                                            </button>
                                            <button class="btn-cancel" onclick="cancelMeeting(<?php echo $row['booking_id']; ?>)">
                                                <i class="fa-regular fa-circle-xmark"></i> Cancel
                                            </button>
                                        <?php else: ?>
                                            <button class="btn-restore" onclick="restoreMeeting(<?php echo $row['booking_id']; ?>)">
                                                <i class="fa-solid fa-rotate-left"></i> Restore
                                            </button>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div style="text-align: center; padding: 40px; color: var(--text-gray-muted);">
                            <i class="fa-regular fa-calendar-minus" style="font-size: 2.5rem; margin-bottom: 12px; display:block; color: #4b5563;"></i>
                            Không có cuộc họp nào được tìm thấy.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="js/my_meetings.js"></script>
</body>
</html>