<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>XYZ Rooms - My Meetings</title>
    <link rel="stylesheet" href="style_my_meetings.css">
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
                <a href="my_meetings.php" class="menu-item active">
                    <i class="fa-solid fa-calendar-days"></i><span>My Meetings</span>
                </a>
                <a href="invitations.php" class="menu-item">
                    <i class="fa-solid fa-calendar-days"></i><span>My Meetings</span>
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
                    <h1>My Meetings</h1>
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

            <div class="filter-bar">
                <div class="search-wrapper">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" class="search-input" placeholder="Search meetings...">
                </div>
                <button class="filter-btn"><i class="fa-solid fa-user"></i> Organizer</button>
                <button class="filter-btn"><i class="fa-solid fa-door-open"></i> Room</button>
            </div>

            <div class="meetings-list">
                
                <div class="meeting-card">
                    <div class="meeting-left">
                        <div class="meeting-icon-box">
                            <i class="fa-regular fa-calendar"></i>
                        </div>
                        <div class="meeting-details">
                            <div class="meeting-title-row">
                                <h3>Sprint Planning</h3>
                                <span class="badge badge-confirmed">confirmed</span>
                                <span class="badge badge-organizer">organizer</span>
                            </div>
                            <div class="meeting-meta-row">
                                <span>2026-06-16</span>
                                <span class="meta-dot">&bull;</span>
                                <span>09:00–10:30</span>
                                <span class="meta-dot">&bull;</span>
                                <span>Room A</span>
                                <span class="meta-dot">&bull;</span>
                                <span>by Morgan Lee</span>
                            </div>
                            <div class="meeting-attendees">2 attendees</div>
                        </div>
                    </div>
                    <div class="meeting-actions">
                        <button class="btn-edit"><i class="fa-regular fa-pen-to-square"></i> Edit</button>
                        <button class="btn-cancel"><i class="fa-regular fa-circle-xmark"></i> Cancel</button>
                    </div>
                </div>

                <div class="meeting-card">
                    <div class="meeting-left">
                        <div class="meeting-icon-box">
                            <i class="fa-regular fa-calendar"></i>
                        </div>
                        <div class="meeting-details">
                            <div class="meeting-title-row">
                                <h3>Q2 Retrospective</h3>
                                <span class="badge badge-confirmed">confirmed</span>
                            </div>
                            <div class="meeting-meta-row">
                                <span>2026-06-17</span>
                                <span class="meta-dot">&bull;</span>
                                <span>10:00–12:00</span>
                                <span class="meta-dot">&bull;</span>
                                <span>Boardroom</span>
                                <span class="meta-dot">&bull;</span>
                                <span>by Jordan Chen</span>
                            </div>
                            <div class="meeting-attendees">3 attendees</div>
                        </div>
                    </div>
                    <div class="meeting-actions">
                        </div>
                </div>

                <div class="meeting-card">
                    <div class="meeting-left">
                        <div class="meeting-icon-box">
                            <i class="fa-regular fa-calendar"></i>
                        </div>
                        <div class="meeting-details">
                            <div class="meeting-title-row">
                                <h3>Stakeholder Sync</h3>
                                <span class="badge badge-pending">pending</span>
                                <span class="badge badge-organizer">organizer</span>
                            </div>
                            <div class="meeting-meta-row">
                                <span>2026-06-18</span>
                                <span class="meta-dot">&bull;</span>
                                <span>13:00–14:00</span>
                                <span class="meta-dot">&bull;</span>
                                <span>Room C</span>
                                <span class="meta-dot">&bull;</span>
                                <span>by Morgan Lee</span>
                            </div>
                            <div class="meeting-attendees">2 attendees</div>
                        </div>
                    </div>
                    <div class="meeting-actions">
                        <button class="btn-edit"><i class="fa-regular fa-pen-to-square"></i> Edit</button>
                        <button class="btn-cancel"><i class="fa-regular fa-circle-xmark"></i> Cancel</button>
                    </div>
                </div>

            </div>
        </main>
    </div>

</body>
</html>