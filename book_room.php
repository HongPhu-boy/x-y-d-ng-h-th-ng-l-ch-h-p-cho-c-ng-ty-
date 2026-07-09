<?php
session_start();
require_once 'config.php';

// Đồng bộ cách lấy user với dashboard.php — dùng session, mặc định id=1 nếu chưa đăng nhập
$current_user_id = $_SESSION['user_id'] ?? 1;

// Lấy thông tin user THẬT từ DB thay vì hardcode — đây là điểm đồng nhất dữ liệu
$user_stmt = $conn->prepare("SELECT full_name, role, phone_number FROM users WHERE id = ?");
$user_stmt->bind_param("i", $current_user_id);
$user_stmt->execute();
$user_row = $user_stmt->get_result()->fetch_assoc();

$display_name = $user_row['full_name'] ?? 'Người dùng';
$user_role    = $user_row['role'] ?? 'Employee';
$user_phone   = $user_row['phone_number'] ?? '';
$name_parts   = explode(" ", $display_name);
$avatar_letter = strtoupper(substr(end($name_parts), 0, 1));

// Lấy danh sách phòng động từ DB
$rooms_result = $conn->query("SELECT id, room_name, capacity FROM rooms ORDER BY room_name ASC");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book a Room - XYZ Rooms</title>
    <link rel="stylesheet" href="css/style.css">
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
            <a href="book_room.php" class="nav-item active"><i class="fa-solid fa-plus"></i> Book a Room</a>
            <a href="my_meetings.php" class="nav-item"><i class="fa-solid fa-calendar-days"></i> My Meetings</a>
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
                <h1>Book a Room</h1>
                <div class="header-date" id="currentHeaderDate">Loading date...</div>
            </div>
            <div class="header-actions">
                <button class="btn-sync"><i class="fa-solid fa-globe"></i> Sync Calendar</button>
            </div>
        </header>

        <div id="toastContainer" class="toast-container"></div>

        <div class="content-container custom-scrollbar">
            <div class="page-card">
                <div class="page-card-title">
                    <i class="fa-solid fa-plus" style="color:var(--primary-blue);"></i> Book a Room
                </div>

                <form id="bookingForm">
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label class="form-label">Meeting Title <span class="form-required">*</span></label>
                        <input type="text" id="meetingTitle" class="form-control" placeholder="e.g. Sprint Planning" required>
                    </div>

                    <div class="form-grid" style="margin-bottom: 20px;">
                        <div class="form-group">
                            <label class="form-label">Room <span class="form-required">*</span></label>
                            <select id="meetingRoom" class="form-control" required>
                                <option value="">-- Select Room --</option>
                                <?php if ($rooms_result && $rooms_result->num_rows > 0): ?>
                                    <?php while($room = $rooms_result->fetch_assoc()): ?>
                                        <option value="<?php echo $room['id']; ?>">
                                            <?php echo htmlspecialchars($room['room_name']); ?> (<?php echo (int)$room['capacity']; ?> seats)
                                        </option>
                                    <?php endwhile; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Date <span class="form-required">*</span></label>
                            <input type="date" id="meetingDate" class="form-control" required>
                        </div>
                    </div>

                    <div class="form-grid" style="margin-bottom: 20px;">
                        <div class="form-group">
                            <label class="form-label">Start Time <span class="form-required">*</span></label>
                            <input type="time" id="startTime" value="09:00" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">End Time <span class="form-required">*</span></label>
                            <input type="time" id="endTime" value="10:00" class="form-control" required>
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 20px;">
                        <label class="form-label">Invite Attendees (Comma-separated emails)</label>
                        <input type="text" id="attendees" class="form-control" placeholder="alice@xyz.com, bob@xyz.com">
                    </div>

                    <div style="display:flex; align-items:center; gap: 20px;">
                        <button type="submit" class="btn-submit">Book Room</button>
                        <button type="button" class="form-hint-link">
                            <i class="fa-solid fa-globe"></i> Sync to Google/Outlook Calendar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="js/book_room.js"></script>
</body>
</html>