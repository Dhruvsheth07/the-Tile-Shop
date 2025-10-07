<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';

start_secure_session();

// Redirect if already logged in
redirect_if_authenticated('dashboard.php');

// Handle error and success messages
$errorMsg = '';
if (isset($_GET['error'])) {
    $errorMsg = htmlspecialchars($_GET['error']);
}

$successMsg = '';
if (isset($_GET['success'])) {
    $successMsg = htmlspecialchars($_GET['success']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page - Tile Shop</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <header class="header">
        <nav>
            <a href="index.php">
                <img class="logo" src="https://edge.sitecorecloud.io/thetileshop1d3a-thetileshop0508-prod580d-9d68/media/Feature/TTS/Header/TTS_logo-colorblack.svg?h=35&iar=0&w=288" alt="Website Logo">
            </a>

            <div class="search">
                <img src="https://edge.sitecorecloud.io/thetileshop1d3a-thetileshop0508-prod580d-9d68/media/Feature/TTS/Header/Search-Bar/search.svg?iar=0" alt="">
                <input type="text" placeholder="Search">
            </div>

            <div class="nav">
                <a href="about us.html">
                    <button class="about">About Us</button>
                </a>
            </div>
        </nav>
    </header>

    <hr>

    <div class="loginbox">
        <div class="login-container">
            <h1>Welcome Back to the Tile Shop</h1>

            <?php if ($errorMsg): ?>
                <p style="color:red"><?= $errorMsg ?></p>
            <?php endif; ?>

            <?php if ($successMsg): ?>
                <p style="color:green"><?= $successMsg ?></p>
            <?php endif; ?>

            <form action="logindata.php" method="post">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required>

                <label for="password">Password:</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" required>

                <label style="display:inline-flex; align-items:center; gap:6px; margin-top:8px; justify-content:flex-start; width:auto;">
                    <input type="checkbox" name="remember" value="1">
                    <span>Remember me</span>
                </label>

                <div style="margin-top:6px;">
                    <a href="#">Forgot password?</a>
                </div>

                <br>
                <button type="submit">Login</button>
            </form>

            <a href="register.html">Don't have an account? Register</a>
        </div>
    </div>
</body>
</html>
