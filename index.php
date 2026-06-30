<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>XYZ Rooms - Authentication Portal</title>

    <link rel="stylesheet" href="style_auth.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<?php
if(isset($_GET['success'])){
    echo "<script>alert('Đăng ký thành công! Hãy đăng nhập.');</script>";
}

if(isset($_GET['error'])){
    echo "<script>alert('".$_GET['error']."');</script>";
}
?>

<div class="demo-accounts-widget">
    <div class="demo-header">
        <span>Test Credentials</span>
        <span>Password: 123456</span>
    </div>

    <div class="demo-row">
        <span class="demo-role-emp">Employee</span>
        <span class="demo-email">employee@xyz.com</span>
    </div>

    <div class="demo-row">
        <span class="demo-role-mgr">Manager</span>
        <span class="demo-email">manager@xyz.com</span>
    </div>

    <div class="demo-row">
        <span class="demo-role-adm">Admin</span>
        <span class="demo-email">admin@xyz.com</span>
    </div>
</div>

<div class="brand-container">
    <div class="brand-logo-box">
        <i class="fa-solid fa-building-user"></i>
    </div>

    <h1 class="brand-title">XYZ Rooms</h1>

    <p class="brand-subtitle">
        Meeting Room Booking System
    </p>
</div>

<div class="auth-card">

    <div class="auth-tabs">
        <button class="tab-btn active" data-tab="signIn">
            Sign In
        </button>

        <button class="tab-btn" data-tab="createAccount">
            Create Account
        </button>
    </div>

    <div class="auth-form-content">

        <!-- ================= LOGIN ================= -->

        <div class="form-panel active" id="signInPanel">

            <form action="login.php" method="POST">

                <div class="form-group">

                    <label>Email <span>*</span></label>

                    <div class="input-wrapper">

                        <input
                            type="email"
                            name="email"
                            class="auth-input"
                            placeholder="you@xyz.com"
                            required>

                    </div>

                </div>

                <div class="form-group">

                    <label>Password <span>*</span></label>

                    <div class="input-wrapper">

                        <input
                            type="password"
                            name="password"
                            class="auth-input"
                            placeholder="••••••••"
                            required>

                        <i class="fa-regular fa-eye password-toggle-icon"></i>

                    </div>

                </div>

                <button class="btn-auth-submit" type="submit">
                    Sign In
                </button>

                <div class="form-footer-links">

                    <a href="#">Change Password</a>

                    <span class="form-footer-divider">&bull;</span>

                    <a href="#">Update Profile</a>

                </div>

            </form>

        </div>

        <!-- ================= REGISTER ================= -->

        <div class="form-panel" id="createAccountPanel">

            <form action="register.php" method="POST">

                <div class="form-group">

                    <label>Username <span>*</span></label>

                    <div class="input-wrapper">

                        <input
                            type="text"
                            name="username"
                            class="auth-input"
                            placeholder="Enter Username"
                            required>

                    </div>

                </div>

                <div class="form-group">

                    <label>Email Address <span>*</span></label>

                    <div class="input-wrapper">

                        <input
                            type="email"
                            name="email"
                            class="auth-input"
                            placeholder="username@gmail.com"
                            required>

                    </div>

                </div>

                <div class="form-group">

                    <label>Password <span>*</span></label>

                    <div class="input-wrapper">

                        <input
                            type="password"
                            name="password"
                            class="auth-input"
                            placeholder="Minimum 6 characters"
                            required>

                        <i class="fa-regular fa-eye password-toggle-icon"></i>

                    </div>

                </div>

                <button class="btn-auth-submit" type="submit">
                    Create Account
                </button>

            </form>

        </div>

    </div>

</div>

<footer class="site-footer">
    XYZ Company &copy; 2026 &bull; Secure Internal Portal
</footer>

<script src="script_auth.js"></script>

</body>
</html>