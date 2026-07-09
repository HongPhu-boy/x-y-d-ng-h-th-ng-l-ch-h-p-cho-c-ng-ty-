<?php
session_start();
require_once 'config.php'; // Cấu hình kết nối cơ sở dữ liệu của cậu

// Mặc định ID người dùng hiện tại (Nguyễn Văn Minh)
$current_user_id = $_SESSION['user_id'] ?? 1; 

// Lấy thông tin tài khoản hiển thị góc dưới Sidebar
$user_stmt = $conn->prepare("SELECT full_name, phone_number FROM users WHERE id = ?");
$user_stmt->bind_param("i", $current_user_id);
$user_stmt->execute();
$user_row = $user_stmt->get_result()->fetch_assoc();

$display_name = $user_row['full_name'] ?? 'Nguyễn Văn Minh';
$user_phone   = $user_row['phone_number'] ?? '0938379430';

// Tách chữ cái đầu làm Avatar
$name_parts = explode(" ", $display_name);
$avatar_letter = strtoupper(substr(end($name_parts), 0, 1));

/* Lấy danh sách lời mời (Các cuộc họp trạng thái 'pending' và do người khác mời) */
$query = "
    SELECT 
        b.booking_id, 
        b.title, 
        b.start_time, 
        b.end_time, 
        r.room_name, 
        u.full_name AS creator_name
    FROM booking_room b
    LEFT JOIN rooms r ON b.room_id = r.id
    LEFT JOIN users u ON b.creator_id = u.id
    WHERE b.status = 'pending' AND b.creator_id != ?
    ORDER BY b.start_time ASC
";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $current_user_id);
$stmt->execute();
$invitations_result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>XYZ Rooms - Invitations</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --bg-main: #0b1329;          /* Ép chuẩn màu nền chính sâu thẳm của Hình 1 */
            --bg-sidebar: #0f172a;       /* Nền tối thanh lịch dành riêng cho thanh Sidebar */
            --bg-card: #121824;          
            --bg-input: #0f141c;         
            --bg-hover: #162235;         /* Màu nền khi di chuột qua menu điều hướng */
            --border-color: #1f2937;     /* Màu đường viền mảnh */
            
            /* Hệ màu chức năng */
            --primary-blue: #3b82f6;     
            --accent-cyan: #06b6d4;      
            --accent-emerald: #10b981;   
            --accent-amber: #f59e0b;     
            --accent-purple: #8b5cf6;    
            --accent-red: #ef4444;       

            /* Định dạng văn bản */
            --text-white: #ffffff;
            --text-gray-light: #e5e7eb;
            --text-gray-muted: #94a3b8;  
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        body {
            background-color: var(--bg-main);
            color: var(--text-gray-light);
            display: flex;
            height: 100vh;
            width: 100vw;
            overflow: hidden;
        }

        /* THANH CUỘN CUSTOM TỐI */
        .custom-scrollbar {
            overflow-y: auto;
        }
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: var(--bg-main);
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: var(--border-color);
            border-radius: 10px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #374151;
        }

        /* CẤU TRÚC PHÂN KHU BỐ CỤC */
        .app-container {
            display: flex;
            width: 100%;
            height: 100%;
        }

        .main-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            height: 100%;
            overflow: hidden;
            background-color: var(--bg-main);
        }

        .content-container {
            flex: 1;
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        /* KHỐI SIDEBAR TRÁI */
        .sidebar {
            width: 260px;
            min-width: 260px;
            background-color: var(--bg-sidebar);
            border-right: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
            z-index: 10;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            padding: 24px;
            border-bottom: 1px solid var(--border-color);
            gap: 12px;
        }

        /* Khối vuông chứa logo Cube chuẩn Hình 1 */
        .brand-logo {
            background-color: var(--primary-blue);
            color: #fff;
            width: 32px;
            height: 32px;
            border-radius: 6px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .brand-logo i {
            font-size: 1.1rem;
        }

        .brand-text {
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--text-white);
            letter-spacing: -0.02em;
        }

        .sidebar-menu {
            padding: 24px 12px;
            display: flex;
            flex-direction: column;
            gap: 4px;
            flex-grow: 1;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 8px;
            color: var(--text-gray-muted);
            font-size: 0.9rem;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }

        .nav-item i {
            font-size: 1.05rem;
            width: 20px;
            text-align: center;
        }

        .nav-item:hover {
            background-color: var(--bg-hover);
            color: var(--text-white);
        }

        .nav-item.active {
            background-color: var(--bg-hover);
            color: var(--primary-blue);
            font-weight: 600;
        }

        .nav-item.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 12px;
            bottom: 12px;
            width: 3px;
            background-color: var(--primary-blue);
            border-radius: 0 4px 4px 0;
        }

        /* NGƯỜI DÙNG Ở ĐÁY SIDEBAR */
        .sidebar-user {
            border-top: 1px solid var(--border-color);
            padding: 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            background-color: rgba(15, 23, 42, 0.6);
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: var(--text-white);
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 0.85rem;
            font-weight: 700;
            flex-shrink: 0;
        }

        .user-info {
            flex-grow: 1;
            overflow: hidden;
        }

        .user-name {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--text-white);
            white-space: nowrap;
            text-overflow: ellipsis;
            overflow: hidden;
        }

        .user-role {
            font-size: 0.75rem;
            color: var(--text-gray-muted);
            margin-top: 2px;
        }

        .logout-btn {
            color: var(--text-gray-muted);
            font-size: 1.1rem;
            transition: color 0.2s;
            cursor: pointer;
        }
        .logout-btn:hover {
            color: var(--accent-red);
        }

        /* KHU VỰC HEADER VÀ ACTIONS */
        header {
            padding: 20px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border-color);
            background-color: var(--bg-main);
        }

        .header-title-area h1 {
            font-size: 1.35rem;
            font-weight: 700;
            color: var(--text-white);
            letter-spacing: -0.01em;
        }

        .header-date {
            font-size: 0.8rem;
            color: var(--text-gray-muted);
            margin-top: 4px;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn-sync {
            background-color: #161d2a;
            border: 1px solid #2d3748;
            color: var(--text-gray-light);
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 0.825rem;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }

        .btn-sync:hover {
            border-color: #4b5563;
            background-color: #1e293b;
        }
    </style>

    <style>
        .invitations-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
            width: 100%;
        }

        .invitation-card {
            background-color: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 20px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: border-color 0.2s;
        }

        .invitation-card:hover {
            border-color: #374151;
        }

        .card-left {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .card-badge-header {
            display: flex;
            align-items: center;
            gap: 6px;
            color: var(--primary-blue);
            font-size: 0.8rem;
            font-weight: 600;
        }

        .meeting-title {
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-white);
        }

        .meeting-time-location {
            font-size: 0.85rem;
            color: var(--text-gray-light);
        }

        .meeting-organizer {
            font-size: 0.8rem;
            color: var(--text-gray-muted);
        }

        .meeting-organizer span {
            color: var(--text-gray-light);
        }

        .card-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-accept, .btn-decline {
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 0.825rem;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s ease;
        }

        .btn-accept {
            background-color: rgba(16, 185, 129, 0.15);
            color: var(--accent-emerald);
        }

        .btn-decline {
            background-color: rgba(239, 68, 68, 0.15);
            color: var(--accent-red);
        }

        .btn-accept:hover { background-color: rgba(16, 185, 129, 0.25); transform: translateY(-1px); }
        .btn-decline:hover { background-color: rgba(239, 68, 68, 0.25); transform: translateY(-1px); }

        .empty-state {
            text-align: center;
            padding: 80px 20px;
            color: var(--text-gray-muted);
        }

        .empty-state i {
            display: block;
            font-size: 40px;
            margin-bottom: 12px;
            color: var(--border-color);
        }

        .toast-container { position: fixed; top: 24px; right: 24px; z-index: 999; display: flex; flex-direction: column; gap: 8px; }
    </style>
</head>
<body>

    <div class="app-container">
        <aside class="sidebar">
            <div class="sidebar-brand">
                <div class="brand-logo"><i class="fa-solid fa-cube"></i></div>
                <span class="brand-text">XYZ Rooms</span>
            </div>

            <nav class="sidebar-menu">
                <a href="dashboard.php" class="nav-item">
                    <i class="fa-solid fa-house"></i><span>Dashboard</span>
                </a>
                <a href="book_room.php" class="nav-item">
                    <i class="fa-solid fa-plus"></i><span>Book a Room</span>
                </a>
                <a href="my_meetings.php" class="nav-item">
                    <i class="fa-solid fa-calendar-days"></i><span>My Meetings</span>
                </a>
                <a href="invitations.php" class="nav-item active">
                    <i class="fa-solid fa-bell"></i><span>Invitations</span>
                </a>
                <a href="room_management.php" class="nav-item">
                    <i class="fa-solid fa-sliders"></i><span>Room Management</span>
                </a>
                <a href="user_accounts.php" class="nav-item">
                    <i class="fa-solid fa-users"></i><span>User Accounts</span>
                </a>
                <a href="admin_analytics.php" class="nav-item">
                    <i class="fa-solid fa-chart-simple"></i><span>Analytics</span>
                </a>
            </nav>

            <div class="sidebar-user">
                <div class="user-avatar"><?php echo htmlspecialchars($avatar_letter); ?></div>
                <div class="user-info">
                    <div class="user-name"><?php echo htmlspecialchars($display_name); ?></div>
                    <div class="user-role"><?php echo htmlspecialchars($user_phone); ?></div>
                </div>
                <a href="logout.php" class="logout-btn"><i class="fa-solid fa-arrow-right-from-bracket"></i></a>
            </div>
        </aside>

        <div class="main-wrapper">
            <header>
                <div class="header-title-area">
                    <h1>Invitations</h1>
                    <div class="header-date">Wednesday, July 8, 2026</div>
                </div>
                <div class="header-actions">
                    <button class="btn-sync"><i class="fa-solid fa-globe"></i> Sync Calendar</button>
                </div>
            </header>

            <div class="content-container custom-scrollbar">
                <div id="toastContainer" class="toast-container"></div>

                <div class="invitations-list">
                    <?php if ($invitations_result && $invitations_result->num_rows > 0): ?>
                        <?php while ($row = $invitations_result->fetch_assoc()): 
                            $start_dt = new DateTime($row['start_time']);
                            $end_dt   = new DateTime($row['end_time']);
                            $m_date   = $start_dt->format('l, H:i') . '–' . $end_dt->format('H:i');
                        ?>
                            <div class="invitation-card" data-id="<?php echo $row['booking_id']; ?>">
                                <div class="card-left">
                                    <div class="card-badge-header">
                                        <i class="fa-regular fa-bell"></i>
                                        <span>Meeting Invitation</span>
                                    </div>
                                    <div class="meeting-title"><?php echo htmlspecialchars($row['title']); ?></div>
                                    <div class="meeting-time-location"><?php echo $m_date; ?> &bull; <?php echo htmlspecialchars($row['room_name'] ?? 'N/A'); ?></div>
                                    <div class="meeting-organizer">Organized by <span><?php echo htmlspecialchars($row['creator_name'] ?? 'Unknown'); ?></span></div>
                                </div>
                                
                                <div class="card-actions">
                                    <button class="btn-accept" onclick="respondInvitation(<?php echo $row['booking_id']; ?>, 'accept')">
                                        <i class="fa-solid fa-check"></i> Accept
                                    </button>
                                    <button class="btn-decline" onclick="respondInvitation(<?php echo $row['booking_id']; ?>, 'decline')">
                                        <i class="fa-solid fa-xmark"></i> Decline
                                    </button>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fa-regular fa-envelope-open"></i>
                            <p>Bạn không có lời mời họp mới nào lúc này.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="js/invitations.js"></script>
</body>
</html>