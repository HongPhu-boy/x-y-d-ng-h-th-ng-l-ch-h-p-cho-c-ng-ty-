<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>XYZ Rooms - Dashboard</title>
    <link rel="stylesheet" href="dashboard.css">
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
                <a href="dashboard.php" class="menu-item active">
                    <i class="fa-solid fa-house"></i><span>Dashboard</span>
                </a>
                <a href="book_room.php" class="menu-item">
                    <i class="fa-solid fa-plus"></i><span>Book a Room</span>
                </a>
                 <a href="my_meetings.php" class="menu-item">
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
                    <h1>Dashboard</h1>
                    <div class="header-date">Monday, June 16, 2026</div>
                </div>
                <div class="header-actions">
                    <button class="btn-sync"><i class="fa-solid fa-globe"></i> Sync Calendar</button>
                </div>
            </header>

            <div class="dashboard-grid">
                <div class="grid-col-left">
                    <div class="card calendar-card">
                        <div class="calendar-header">
                            <div class="calendar-nav">
                                <button class="cal-nav-btn"><i class="fa-solid fa-chevron-left"></i></button>
                                <span class="current-month-year">June 2026</span>
                                <button class="cal-nav-btn"><i class="fa-solid fa-chevron-right"></i></button>
                            </div>
                            <div class="view-switcher">
                                <button class="view-btn">Day</button>
                                <button class="view-btn">Week</button>
                                <button class="view-btn active">Month</button>
                            </div>
                        </div>

                        <div class="calendar-body">
                            <div class="weekday-row">
                                <div>Su</div><div>Mo</div><div>Tu</div><div>We</div><div>Th</div><div>Fr</div><div>Sa</div>
                            </div>
                            <div class="days-grid">
                                <div class="day empty"></div>
                                <div class="day" data-day="1">1</div><div class="day" data-day="2">2</div><div class="day" data-day="3">3</div><div class="day" data-day="4">4</div><div class="day" data-day="5">5</div><div class="day" data-day="6">6</div><div class="day" data-day="7">7</div><div class="day" data-day="8">8</div><div class="day" data-day="9">9</div><div class="day" data-day="10">10</div><div class="day" data-day="11">11</div><div class="day" data-day="12">12</div><div class="day" data-day="13">13</div><div class="day" data-day="14">14</div><div class="day" data-day="15">15</div>
                                <div class="day active-day" data-day="16">16<div class="event-dots"><span class="dot"></span><span class="dot"></span></div></div>
                                <div class="day" data-day="17">17<div class="event-dots"><span class="dot"></span></div></div><div class="day" data-day="18">18</div><div class="day" data-day="19">19</div><div class="day" data-day="20">20</div><div class="day" data-day="21">21</div><div class="day" data-day="22">22</div><div class="day" data-day="23">23</div><div class="day" data-day="24">24</div><div class="day" data-day="25">25</div><div class="day" data-day="26">26</div><div class="day" data-day="27">27</div><div class="day" data-day="28">28</div><div class="day" data-day="29">29</div><div class="day" data-day="30">30</div>
                            </div>
                        </div>
                    </div>

                    <div class="day-meetings-section">
                        <div class="section-title">TODAY — JUNE 16</div>
                        <div class="meeting-timeline-list">
                            <div class="timeline-card indicator-blue">
                                <div class="timeline-meta"><h3>Sprint Planning</h3><p>09:00–10:30 &bull; Room A</p></div>
                            </div>
                            <div class="timeline-card indicator-lightblue">
                                <div class="timeline-meta"><h3>Design Review</h3><p>14:00–15:00 &bull; Room B</p></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid-col-right">
                    <div class="stats-row">
                        <div class="stat-card"><div class="stat-number text-blue">2</div><div class="stat-label">My Meetings</div></div>
                        <div class="stat-card"><div class="stat-number text-green">3</div><div class="stat-label">Rooms Available</div></div>
                    </div>

                    <div class="card listing-card">
                        <div class="card-header-title">UPCOMING MEETINGS</div>
                        <div class="listing-container">
                            <div class="upcoming-item border-blue"><h4>Sprint Planning</h4><p>2026-06-16 &bull; 09:00 &bull; Room A</p></div>
                            <div class="upcoming-item border-cyan"><h4>Design Review</h4><p>2026-06-16 &bull; 14:00 &bull; Room B</p></div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script src="dashboard.js"></script>
</body>
</html>