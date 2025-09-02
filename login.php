<!DOCTYPE html>
<html lang="en">
<head>
    <?php
        require 'config/db.php';
    ?>

    <?php
        require('config/session.php');
    ?>

    <?php
        if(isset($_POST['login']))
        {
            $mail = $_POST['txtmail'];
            $pass = md5($_POST['txtpass']);
            $sql = "SELECT * FROM users WHERE email = '$mail' AND password = '$pass'";

            $result = mysqli_query($conn, $sql);
            $fetch = mysqli_fetch_assoc($result);
        
            if($fetch)
            {
                $_SESSION['sessionuserid'] = $fetch['id'];
                $_SESSION['sessionmail'] = $fetch['email'];
                $_SESSION['sessionpass'] = $fetch['password'];
                header("location: dashboard.php");
                exit();
            }
            else
            {
                echo "<script>alert('Wrong email or password')</script>";
            }
        }
    ?>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WebApp - Login</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <h2>WebApp</h2>
            </div>
            <div class="nav-menu">
                <a href="index.php" class="nav-link">Home</a>
                <a href="#about" class="nav-link">About</a>
                <a href="#contact" class="nav-link">Contact</a>
            </div>
            <div class="nav-buttons">
                <button class="btn btn-outline active-page">Login</button>
                <a href="register.php" class="btn btn-primary">Register</a>
            </div>
            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <div class="auth-container">
        <div class="auth-box">
            <h2>Login</h2>
            <p>Enter your details to login</p>
            
            <form class="auth-form" method="POST" action="">
                <div class="form-group">
                    <input name="txtmail" type="email" placeholder="Email" required>
                </div>
                <div class="form-group password-field">
                    <input type="password" id="login-password" placeholder="Password" name="txtpass" required>
                    <span class="password-toggle" onclick="togglePassword('login-password')">👁️</span>
                </div>
                <div class="form-options">
                    <label class="checkbox-container">
                        <input type="checkbox" id="remember-me">
                        Remember me
                    </label>
                </div>
                <button name="login" type="submit" class="btn btn-primary btn-full">Login</button>
            </form>
            
            <div class="auth-footer">
                <p>No account? <a href="register.php">Register here</a></p>
            </div>
        </div>
    </div>

    <script src="assets/script.js"></script>
</body>
</html>