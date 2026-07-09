<?php
session_start();
require_once 'config.php';

// TODO: Khi có hệ thống đăng nhập thật, lấy user_id/role từ session sau khi login
// thay vì giả lập cứng như dưới đây.
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id']   = 3;      // id của Jordan Chen trong bảng users (Admin)
    $_SESSION['role']      = 'Admin';
    $_SESSION['full_name'] = 'Jordan Chen';
    $_SESSION['phone']     = '+84 903 456 789';
}

// Chỉ Admin được vào trang quản lý tài khoản
if ($_SESSION['role'] !== 'Admin') {
    die('Bạn không có quyền truy cập trang này.');
}

$current_user_id = (int)$_SESSION['user_id'];

// Lấy danh sách người dùng trực tiếp bằng mysqli
$result = $conn->query("SELECT id, full_name, email, role, status FROM users ORDER BY id ASC");
$users = [];
while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}

function roleOptionsHtml(string $currentRole): string
{
    $roles = ['Employee', 'Manager', 'Admin'];
    $html = '';
    foreach ($roles as $role) {
        $selected = ($role === $currentRole) ? 'selected' : '';
        $html .= "<option value=\"{$role}\" {$selected}>{$role}</option>";
    }
    return $html;
}

function initialsOf(string $name): string
{
    $parts = array_filter(preg_split('/\s+/', trim($name)));
    $last2 = array_slice($parts, -2);
    $initials = '';
    foreach ($last2 as $p) {
        $initials .= mb_strtoupper(mb_substr($p, 0, 1));
    }
    return $initials !== '' ? $initials : '?';
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Accounts - XYZ Rooms</title>

<!-- Font Awesome cho icon -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<!-- CSS DÙNG CHUNG TOÀN HỆ THỐNG (màu sắc + khung sườn) -->
<link rel="stylesheet" href="css/style.css">
<!-- CSS RIÊNG BỐ CỤC TRANG NÀY (bảng, dropdown, badge, modal...) -->
<link rel="stylesheet" href="css/user_accounts.css">
</head>
<body>

<div class="app-container">

    <!-- ================= SIDEBAR ================= -->
    <aside class="sidebar">
        <div>
            <div class="sidebar-brand">
                <span class="brand-text">XYZ Rooms</span>
            </div>

            <nav class="sidebar-menu">
                <a href="dashboard.php" class="nav-item"><i class="fa-solid fa-house"></i> Dashboard</a>
                <a href="book_room.php" class="nav-item"><i class="fa-solid fa-plus"></i> Book a Room</a>
                <a href="my_meetings.php" class="nav-item"><i class="fa-solid fa-calendar-days"></i> My Meetings</a>
                <a href="invitations.php" class="nav-item"><i class="fa-solid fa-bell"></i> Invitations</a>
                <a href="room_management.php" class="nav-item"><i class="fa-solid fa-building-user"></i> Room Management</a>
                <a href="user_accounts.php" class="nav-item active"><i class="fa-solid fa-users"></i> User Accounts</a>
                <a href="admin_analytics.php" class="nav-item"><i class="fa-solid fa-chart-simple"></i> Analytics</a>
            </nav>
        </div>

        <div class="sidebar-user">
            <div class="user-avatar"><?= htmlspecialchars(initialsOf($_SESSION['full_name'])) ?></div>
            <div class="user-info">
                <div class="user-name"><?= htmlspecialchars($_SESSION['full_name']) ?></div>
                <div class="user-role"><?= htmlspecialchars($_SESSION['phone']) ?></div>
            </div>
            <button class="logout-btn" title="Đăng xuất"><i class="fa-solid fa-right-from-bracket"></i></button>
        </div>
    </aside>

    <!-- ================= NỘI DUNG CHÍNH ================= -->
    <div class="main-wrapper">

        <header>
            <div class="header-title-area">
                <h1>User Accounts</h1>
                <div class="header-date"><?= date('l, F j, Y') ?></div>
            </div>
            <div class="header-actions">
                <button class="btn-sync"><i class="fa-solid fa-arrows-rotate"></i> Sync Calendar</button>
                <button class="btn-sync"><i class="fa-solid fa-bolt"></i> Demo Accounts <i class="fa-solid fa-chevron-down"></i></button>
            </div>
        </header>

        <div class="content-container custom-scrollbar">

            <div class="page-card">
                <div class="ua-card-header">
                    <div class="page-card-title"><i class="fa-solid fa-users"></i> User Accounts</div>
                    <button type="button" class="btn-add-user" id="btnAddUser">
                        <i class="fa-solid fa-user-plus"></i> Add User
                    </button>
                </div>

                <div class="ua-table-wrapper">
                    <table class="ua-table">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($users)): ?>
                            <tr id="uaEmptyState">
                                <td colspan="4">
                                    <div class="ua-empty-state">
                                        <i class="fa-solid fa-user-slash"></i>
                                        Chưa có người dùng nào trong hệ thống.
                                    </div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($users as $u): ?>
                                <?php
                                    $isYou = ((int)$u['id'] === $current_user_id);
                                    $isLocked = ($u['status'] !== 'active');
                                ?>
                                <tr>
                                    <td>
                                        <div class="ua-user-cell">
                                            <span class="ua-user-name">
                                                <?= htmlspecialchars($u['full_name']) ?>
                                                <?php if ($isYou): ?><span class="ua-you-tag">Bạn</span><?php endif; ?>
                                            </span>
                                            <span class="ua-user-email"><?= htmlspecialchars($u['email']) ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="ua-role-select-wrap">
                                            <select
                                                class="ua-role-select form-control"
                                                data-user-id="<?= (int)$u['id'] ?>"
                                                data-current-role="<?= htmlspecialchars($u['role']) ?>"
                                                <?= $isYou ? 'disabled title="Không thể tự đổi vai trò của chính mình"' : '' ?>
                                            >
                                                <?= roleOptionsHtml($u['role']) ?>
                                            </select>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="ua-status-badge <?= $isLocked ? 'locked' : 'active' ?>">
                                            <?= $isLocked ? 'locked' : 'active' ?>
                                        </span>
                                    </td>
                                    <td>
                                        <button
                                            type="button"
                                            class="btn-lock-toggle <?= $isLocked ? 'is-locked' : '' ?>"
                                            data-user-id="<?= (int)$u['id'] ?>"
                                            <?= $isYou ? 'disabled title="Không thể tự khoá tài khoản của chính mình"' : '' ?>
                                        >
                                            <?php if ($isLocked): ?>
                                                <i class="fa-solid fa-lock-open"></i> Unlock
                                            <?php else: ?>
                                                <i class="fa-solid fa-lock"></i> Lock
                                            <?php endif; ?>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- ================= MODAL THÊM NGƯỜI DÙNG ================= -->
<div class="ua-modal-overlay" id="addUserModal">
    <div class="ua-modal">
        <div class="ua-modal-header">
            <div class="ua-modal-title">Thêm người dùng mới</div>
            <button type="button" class="ua-modal-close" data-close-modal>
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="addUserForm">
            <div class="ua-modal-body">
                <div class="form-group">
                    <label class="form-label">Họ và tên <span class="form-required">*</span></label>
                    <input type="text" id="newFullName" class="form-control" placeholder="Nguyễn Văn A" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Email <span class="form-required">*</span></label>
                    <input type="email" id="newEmail" class="form-control" placeholder="ten@xyz.com" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Số điện thoại</label>
                    <input type="text" id="newPhone" class="form-control" placeholder="+84 900 000 000">
                </div>
                <div class="form-group">
                    <label class="form-label">Vai trò</label>
                    <select id="newRole" class="form-control">
                        <option value="Employee" selected>Employee</option>
                        <option value="Manager">Manager</option>
                        <option value="Admin">Admin</option>
                    </select>
                </div>
                <div class="ua-form-error" id="addUserError"></div>
            </div>

            <div class="ua-modal-footer">
                <button type="button" class="btn-secondary" data-close-modal>Huỷ</button>
                <button type="submit" class="btn-submit"><i class="fa-solid fa-check"></i> Thêm người dùng</button>
            </div>
        </form>
    </div>
</div>

<div class="toast-container"></div>

<script src="js/user-accounts.js"></script>
</body>
</html>