<?php
// 1. Kết nối cơ sở dữ liệu để lấy danh sách phòng động đổ vào ô Select
$host = "127.0.0.1";
$port = "3366"; 
$user = "root";
$pass = "";
$dbname = "meeting_room";

$conn = new mysqli($host, $user, $pass, $dbname, $port);
$rooms_result = [];
if (!$conn->connect_error) {
    $rooms_result = $conn->query("SELECT id, room_name, capacity FROM rooms ORDER BY room_name ASC");
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>XYZ Rooms - Book a Room</title>
    <link rel="stylesheet" href="book_room.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <div class="app-container">
        <aside class="sidebar">
            <div class="sidebar-brand">
                <div class="brand-logo"><i class="fa-solid fa-building-user"></i></div>
                <span class="brand-text">XYZ Rooms</span>
            </div>

            <nav class="sidebar-menu">
                <a href="dashboard.php" class="menu-item">
                    <i class="fa-solid fa-house"></i><span>Dashboard</span>
                </a>
                <a href="book_room.php" class="menu-item active">
                    <i class="fa-solid fa-plus"></i><span>Book a Room</span>
                </a>
                <a href="my_meetings.php" class="menu-item">
                    <i class="fa-solid fa-calendar-days"></i><span>My Meetings</span>
                </a>
                <a href="invitations.php" class="menu-item">
                    <i class="fa-solid fa-bell"></i><span>Invitations</span>
                </a>
                <a href="room_management.php" class="menu-item">
                    <i class="fa-solid fa-sliders"></i><span>Room Management</span>
                </a>
            </nav>

            <div class="sidebar-user">
                <div class="user-avatar">ML</div>
                <div class="user-info">
                    <div class="user-name">Morgan Lee</div>
                    <div class="user-role">Meeting Manager</div>
                </div>
                <a href="index.php" class="logout-btn"><i class="fa-solid fa-arrow-right-from-bracket"></i></a>
            </div>
        </aside>

        <main class="main-content">
            <header class="top-header">
                <div class="header-title-area">
                    <h1>Book a Room</h1>
                    <div class="header-date" id="currentHeaderDate">Loading date...</div>
                </div>
                <div class="header-actions">
                    <button class="btn-sync"><i class="fa-solid fa-globe"></i> Sync Calendar</button>
                    
                    <div class="demo-widget">
                        <button class="demo-toggle" id="demoToggle">
                            <i class="fa-solid fa-bolt" style="color: #f59e0b;"></i> Demo Accounts <i class="fa-solid fa-chevron-down"></i>
                        </button>
                        <div class="demo-content" id="demoContent">
                            <div class="demo-header">TEST ACCOUNTS</div>
                            <div class="demo-row"><span class="role text-employee">Employee</span><span>employee@xyz.com</span></div>
                            <div class="demo-row"><span class="role text-manager">Manager</span><span>manager@xyz.com</span></div>
                        </div>
                    </div>
                </div>
            </header>

            <div id="toastContainer" class="toast-container"></div>

            <div class="booking-full-card">
                <div class="booking-card-header">
                    <i class="fa-solid fa-plus icon-add"></i> Book a Room
                </div>
                
                <form id="bookingForm" class="booking-form">
                    <div class="form-group-full">
                        <label>MEETING TITLE <span style="color:#ef4444">*</span></label>
                        <input type="text" id="meetingTitle" placeholder="e.g. Sprint Planning" required>
                    </div>

                    <div class="form-row-2col">
                        <div class="form-group-full">
                            <label>ROOM <span style="color:#ef4444">*</span></label>
                            <select id="meetingRoom" required>
                                <option value="">-- Select Room From Database --</option>
                                <?php 
                                if ($rooms_result && $rooms_result->num_rows > 0) {
                                    while($room = $rooms_result->fetch_assoc()) {
                                        echo "<option value='".$room['id']."'>".htmlspecialchars($room['room_name'])." (".$room['capacity']." seats)</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="form-group-full">
                            <label>DATE <span style="color:#ef4444">*</span></label>
                            <input type="date" id="meetingDate" required>
                        </div>
                    </div>

                    <div class="form-row-2col">
                        <div class="form-group-full">
                            <label>START TIME <span style="color:#ef4444">*</span></label>
                            <input type="time" id="startTime" value="09:00" required>
                        </div>
                        <div class="form-group-full">
                            <label>END TIME <span style="color:#ef4444">*</span></label>
                            <input type="time" id="endTime" value="10:00" required>
                        </div>
                    </div>

                    <div class="form-group-full">
                        <label>INVITE ATTENDEES (COMMA-SEPARATED EMAILS)</label>
                        <input type="text" id="attendees" placeholder="alice@xyz.com, bob@xyz.com">
                    </div>

                    <div class="form-actions-row">
                        <button type="submit" class="btn-book-now">Book Room</button>
                        <span class="btn-sync-toggle"><i class="fa-solid fa-globe"></i> Sync to Google/Outlook Calendar</span>
                    </div>
                </form>
            </div>
        </main>
    </div>
    <script src="book_room.js"></script>
</body>
</html>