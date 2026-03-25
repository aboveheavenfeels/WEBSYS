<?php
include "config.php";

$error = "";

// Start session if you want to send a success message to login.php
session_start();

if (isset($_POST['register'])) {

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
    $last_name = mysqli_real_escape_string($conn, $_POST['last_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (strlen($password) < 8) {
        $error = "Password must be at least 8 characters.";
    } 
    elseif (!preg_match("/[A-Z]/", $password)) {
        $error = "Password must contain at least one uppercase letter.";
    } 
    elseif (!preg_match("/[a-z]/", $password)) {
        $error = "Password must contain at least one lowercase letter.";
    } 
    elseif (!preg_match("/[0-9]/", $password)) {
        $error = "Password must contain at least one number.";
    } 
    elseif (!preg_match("/[\W]/", $password)) {
        $error = "Password must contain at least one special character.";
    } 
    elseif ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } 
    else {

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' OR email='$email'");
        
        if (mysqli_num_rows($check) > 0) {
            $error = "Username or Email already exists!";
        } else {

            $insert = mysqli_query($conn, "INSERT INTO users 
            (username, first_name, last_name, email, password)
            VALUES 
            ('$username', '$first_name', '$last_name', '$email', '$hashed_password')");

            if ($insert) {
                // Optional: send success message to login.php
                $_SESSION['success'] = "Registration successful! You can now login.";

                // Redirect to login.php
                header("Location: login.php");
                exit();
            } else {
                $error = "Something went wrong!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account — NexusAdmin</title>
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
            <h2 class="brand-tagline">Join your <span>team</span> on<br>NexusAdmin</h2>
            <p class="brand-desc">Create an administrator account and gain instant access to the full suite of enterprise management and analytics tools.</p>
            <ul class="brand-features">
                <li class="brand-feature">
                    <div class="brand-feature-icon"><i class="fa-solid fa-lock"></i></div>
                    Secure account creation with strong encryption
                </li>
                <li class="brand-feature">
                    <div class="brand-feature-icon"><i class="fa-solid fa-user-shield"></i></div>
                    Role-based access control from day one
                </li>
                <li class="brand-feature">
                    <div class="brand-feature-icon"><i class="fa-solid fa-bolt"></i></div>
                    Instant access to all dashboard features
                </li>
            </ul>
        </div>
        <div class="brand-footer">&copy; 2026 NexusAdmin. All rights reserved.</div>
    </div>

    <!-- RIGHT FORM PANEL -->
    <div class="auth-form-area">
        <div class="auth-form-wrap" style="max-width:460px">

            <div class="auth-header">
                <h1>Create account</h1>
                <p>Fill in the details below to register your administrator account.</p>
            </div>

            <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fa-solid fa-circle-exclamation"></i>
                <?php echo htmlspecialchars($error); ?>
            </div>
            <?php endif; ?>

            <form method="POST" id="registerForm">

                <div class="input-row">
                    <div class="form-group">
                        <label class="form-label">First Name</label>
                        <input type="text" name="first_name" placeholder="John" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Last Name</label>
                        <input type="text" name="last_name" placeholder="Doe" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" placeholder="Choose a username" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" placeholder="you@company.com" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Password</label>
                    <div class="password-box">
                        <input type="password" name="password" id="password"
                               placeholder="Create a strong password" required onkeyup="checkPassword()">
                        <i class="fa fa-eye" onclick="togglePassword('password', this)"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Confirm Password</label>
                    <div class="password-box">
                        <input type="password" name="confirm_password" id="confirm_password"
                               placeholder="Repeat your password" required onkeyup="checkMatch()">
                        <i class="fa fa-eye" onclick="togglePassword('confirm_password', this)"></i>
                    </div>
                    <div id="password-rules" class="rules">
                        <p id="length"    class="invalid">&#10008; At least 8 characters</p>
                        <p id="uppercase" class="invalid">&#10008; One uppercase letter</p>
                        <p id="lowercase" class="invalid">&#10008; One lowercase letter</p>
                        <p id="number"    class="invalid">&#10008; One number</p>
                        <p id="special"   class="invalid">&#10008; One special character</p>
                        <p id="match"     class="invalid">&#10008; Passwords match</p>
                    </div>
                </div>

                <button type="submit" name="register" id="registerBtn" class="btn-submit" disabled>Create Account</button>
            </form>

            <div class="auth-switch">
                Already have an account? <a href="login.php">Sign in</a>
            </div>

        </div>
    </div>

</div>

<script>
function togglePassword(id, icon) {
    let input = document.getElementById(id);
    if (input.type === "password") {
        input.type = "text";
        icon.classList.replace("fa-eye", "fa-eye-slash");
    } else {
        input.type = "password";
        icon.classList.replace("fa-eye-slash", "fa-eye");
    }
}

function checkPassword() {
    let password = document.getElementById("password").value;

    validateRule("length",    password.length >= 8);
    validateRule("uppercase", /[A-Z]/.test(password));
    validateRule("lowercase", /[a-z]/.test(password));
    validateRule("number",    /[0-9]/.test(password));
    validateRule("special",   /[\W]/.test(password));

    checkMatch();
}

function checkMatch() {
    let password = document.getElementById("password").value;
    let confirm  = document.getElementById("confirm_password").value;

    validateRule("match", password !== "" && password === confirm);
    checkFormValid();
}

function validateRule(id, condition) {
    let el = document.getElementById(id);
    let text = el.innerText.replace(/^[✔✘✗❌] /, "");
    if (condition) {
        el.classList.remove("invalid");
        el.classList.add("valid");
        el.innerHTML = "&#10004; " + text;
    } else {
        el.classList.remove("valid");
        el.classList.add("invalid");
        el.innerHTML = "&#10008; " + text;
    }
}

function checkFormValid() {
    let allValid = document.querySelectorAll(".rules .valid").length === 6;
    document.getElementById("registerBtn").disabled = !allValid;
}
</script>
</body>
</html>