<?php
session_start();
include "config.php";

$error = "";

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' OR email='$username'");
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid username/email or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — NexusAdmin</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="auth-page">

    <!-- LEFT BRAND PANEL -->
    <div class="auth-brand">
        <a href="#" class="brand-logo">
            <div class="brand-logo-icon"><i class="fa-solid fa-bolt"></i></div>
            <span class="brand-logo-name">NexusAdmin</span>
        </a>
        <div class="brand-main">
            <h2 class="brand-tagline">Manage your <span>enterprise</span><br>from one place</h2>
            <p class="brand-desc">A powerful administrative portal built for modern teams. Monitor users, analyze trends, and maintain complete control of your platform.</p>
            <ul class="brand-features">
                <li class="brand-feature">
                    <div class="brand-feature-icon"><i class="fa-solid fa-shield-halved"></i></div>
                    Enterprise-grade security &amp; access control
                </li>
                <li class="brand-feature">
                    <div class="brand-feature-icon"><i class="fa-solid fa-chart-line"></i></div>
                    Real-time analytics and reporting
                </li>
                <li class="brand-feature">
                    <div class="brand-feature-icon"><i class="fa-solid fa-users"></i></div>
                    Complete user lifecycle management
                </li>
            </ul>
        </div>
        <div class="brand-footer">&copy; 2026 NexusAdmin. All rights reserved.</div>
    </div>

    <!-- RIGHT FORM PANEL -->
    <div class="auth-form-area">
        <div class="auth-form-wrap">

            <div class="auth-header">
                <h1>Welcome back</h1>
                <p>Sign in to your administrator account to continue.</p>
            </div>

            <?php if ($error != ""): ?>
            <div class="alert alert-error">
                <i class="fa-solid fa-circle-exclamation"></i>
                <?php echo htmlspecialchars($error); ?>
            </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i>
                <?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
            </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label class="form-label">Username or Email</label>
                    <input type="text" name="username" placeholder="Enter your username or email" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <div class="password-box">
                        <input type="password" name="password" id="loginPwd" placeholder="Enter your password" required>
                        <i class="fa fa-eye" onclick="togglePwd('loginPwd', this)"></i>
                    </div>
                </div>
                <button type="submit" name="login" class="btn-submit">Sign In</button>
            </form>

            <div class="auth-switch">
                Don't have an account? <a href="register.php">Create one</a>
            </div>

        </div>
    </div>

</div>

<script>
function togglePwd(id, icon) {
    const input = document.getElementById(id);
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
</script>
</body>
</html>