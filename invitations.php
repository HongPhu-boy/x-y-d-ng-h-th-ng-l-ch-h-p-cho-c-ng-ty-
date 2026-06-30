<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>XYZ Rooms - Invitations</title>
    <link rel="stylesheet" href="style_invitations.css">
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
                <a href="book_room.php" class="menu-item">
                    <i class="fa-solid fa-plus"></i><span>Book a Room</span>
                </a>
                <a href="my_meetings.php" class="menu-item">
                    <i class="fa-solid fa-calendar-days"></i><span>My Meetings</span>
                </a>
                <a href="invitations.php" class="menu-item active">
                    <i class="fa-solid fa-bell"></i><span>Invitations</span>
                </a>
                <a href="room_management.php" class="menu-item active">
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
                    <h1>Invitations</h1>
                    <div class="header-date">Monday, June 16, 2026</div>
                </div>
                <div class="header-actions">
                    <button class="btn-sync"><i class="fa-solid fa-globe"></i> Sync Calendar</button>
                    
                    <div class="demo-widget">
                        <button class="demo-toggle">
                            <i class="fa-solid fa-bolt" style="color: #f59e0b;"></i> Demo Accounts <i class="fa-solid fa-chevron-down"></i>
                        </button>
                    </div>
                </div>
            </header>

            <div class="invitations-list">
                
                <div class="invitation-card">
                    <div class="card-left">
                        <div class="card-badge-header">
                            <i class="fa-regular fa-bell"></i>
                            <span>Meeting Invitation</span>
                        </div>
                        <div class="meeting-title">Q2 Retrospective</div>
                        <div class="meeting-time-location">Wednesday, 10:00–12:00 &bull; Boardroom</div>
                        <div class="meeting-organizer">Organized by <span>Jordan Chen</span></div>
                    </div>
                    
                    <div class="card-actions">
                        <button class="btn-accept"><i class="fa-solid fa-check"></i> Accept</button>
                        <button class="btn-decline"><i class="fa-solid fa-xmark"></i> Decline</button>
                    </div>
                </div>

            </div>
        </main>
    </div>

</body>
</html>