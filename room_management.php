<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>XYZ Rooms - Room Management</title>
    <link rel="stylesheet" href="style_room_management.css">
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
                <a href="invitations.php" class="menu-item">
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
                    <h1>Room Management</h1>
                    <div class="header-date" id="currentHeaderDate">Loading date...</div>
                </div>
                <div class="header-actions">
                    <button class="btn-sync" onclick="loadData()"><i class="fa-solid fa-rotate"></i> Refresh Data</button>
                    <button class="demo-toggle"><i class="fa-solid fa-bolt" style="color: #f59e0b;"></i> Demo Accounts <i class="fa-solid fa-chevron-down"></i></button>
                </div>
            </header>

            <div class="section-header">
                <h2>Meeting Rooms</h2>
                <button class="btn-add-room" id="addRoomBtn"><i class="fa-solid fa-plus"></i> Add Room</button>
            </div>

            <div class="rooms-grid">
                <div class="rooms-row" id="roomsRowContainer">
                    </div>
            </div>

            <div class="timeline-section">
                <div class="timeline-title">
                    <i class="fa-regular fa-clock"></i> Room Availability &bull; <span id="timelineDateLabel">Today</span>
                </div>
                <div class="timeline-container">
                    <table class="timeline-table">
                        <thead>
                            <tr class="timeline-hours-row">
                                <th style="width: 140px;"></th>
                                <th>08:00</th>
                                <th>09:00</th>
                                <th>10:00</th>
                                <th>11:00</th>
                                <th>12:00</th>
                                <th>13:00</th>
                                <th>14:00</th>
                                <th>15:00</th>
                                <th>16:00</th>
                                <th>17:00</th>
                            </tr>
                        </thead>
                        <tbody id="timelineTableBody">
                            </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <div class="modal-overlay" id="roomModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modalTitle">Add Room</h3>
                <span class="modal-close" id="closeModalBtn">&times;</span>
            </div>
            <form id="roomForm">
                <input type="hidden" id="roomId" name="id">
                
                <div class="form-group">
                    <label for="room_name">ROOM NAME <span style="color:red;">*</span></label>
                    <input type="text" id="room_name" name="room_name" placeholder="e.g. Room A" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="capacity">CAPACITY <span style="color:red;">*</span></label>
                        <input type="number" id="capacity" name="capacity" min="1" value="10" required>
                    </div>
                    <div class="form-group">
                        <label for="floor">FLOOR</label>
                        <input type="text" id="floor" name="floor" placeholder="e.g. 1F, 2F" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="status">STATUS</label>
                    <select id="status" name="status" style="width:100%; background-color:#161d2a; border:1px solid #222f43; color:#fff; padding:10px 14px; border-radius:6px; outline:none; font-size:13.5px;">
                        <option value="available">Available</option>
                        <option value="occupied">Occupied</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>EQUIPMENT</label>
                    <div class="checkbox-grid">
                        <label class="checkbox-container">
                            <input type="checkbox" id="projector" name="projector" value="1">
                            <span class="checkmark"></span> Projector
                        </label>
                        <label class="checkbox-container">
                            <input type="checkbox" id="camera" name="camera" value="1">
                            <span class="checkmark"></span> Camera
                        </label>
                        <label class="checkbox-container">
                            <input type="checkbox" id="microphone" name="microphone" value="1">
                            <span class="checkmark"></span> Microphone
                        </label>
                        <label class="checkbox-container">
                            <input type="checkbox" id="tv_screen" name="tv_screen" value="1">
                            <span class="checkmark"></span> TV Screen
                        </label>
                        <label class="checkbox-container">
                            <input type="checkbox" id="whiteboard" name="whiteboard" value="1">
                            <span class="checkmark"></span> Whiteboard
                        </label>
                        <label class="checkbox-container">
                            <input type="checkbox" id="wifi" name="wifi" value="1">
                            <span class="checkmark"></span> Wi-Fi
                        </label>
                        <label class="checkbox-container">
                            <input type="checkbox" id="coffee" name="coffee" value="1">
                            <span class="checkmark"></span> Coffee
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label for="description">DESCRIPTION</label>
                    <textarea id="description" name="description" rows="2" placeholder="Ghi chú phòng họp..."></textarea>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-modal-cancel" id="cancelModalBtn">Cancel</button>
                    <button type="submit" class="btn-modal-save">Save Room</button>
                </div>
            </form>
        </div>
    </div>

    <script src="room_management.js"></script>
</body>
</html>