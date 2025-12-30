<?php
session_start();
include 'includes/db_connect.php';

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Register
    if (isset($_POST['action']) && $_POST['action'] == 'register') {
        $name = $conn->real_escape_string($_POST['name']);
        $email = $conn->real_escape_string($_POST['email']);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        
        $check = $conn->query("SELECT id FROM users WHERE email='$email'");
        if ($check->num_rows > 0) {
            $error = "Email already registered!";
        } else {
            $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";
            if ($conn->query($sql) === TRUE) {
                $success = "Registration successful! Please login.";
            } else {
                $error = "Error: " . $conn->error;
            }
        }
    }
    
    // Login
    if (isset($_POST['action']) && $_POST['action'] == 'login') {
        $email = $conn->real_escape_string($_POST['email']);
        $password = $_POST['password'];
        
        $result = $conn->query("SELECT * FROM users WHERE email='$email'");
        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                header("Location: index.php");
                exit();
            } else {
                $error = "Invalid password!";
            }
        } else {
            $error = "User not found!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login / Sign Up - Nykaa Clone</title>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body { background: #f3f3f3; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .auth-container { background: white; width: 100%; max-width: 400px; padding: 40px 30px; border-radius: 8px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); text-align: center; }
        .auth-logo { font-size: 32px; font-weight: 800; color: #fc2779; margin-bottom: 30px; letter-spacing: -1px; display: block; }
        .toggle-link { color: #fc2779; cursor: pointer; font-weight: 600; }
    </style>
</head>
<body>

<div class="auth-container">
    <a href="index.php" class="auth-logo">COSMETIES</a>
    
    <?php if($error): ?>
        <div style="background: #ffebee; color: #c62828; padding: 10px; border-radius: 4px; margin-bottom: 20px; font-size: 14px;"><?= $error ?></div>
    <?php endif; ?>
    
    <?php if($success): ?>
        <div style="background: #e8f5e9; color: #2e7d32; padding: 10px; border-radius: 4px; margin-bottom: 20px; font-size: 14px;"><?= $success ?></div>
    <?php endif; ?>

    <!-- Login Form -->
    <div id="login-form">
        <h2 style="font-size: 20px; font-weight: 600; margin-bottom: 10px;">Login</h2>
        <p style="font-size: 14px; color: #666; margin-bottom: 30px;">Get started to track orders</p>
        
        <form method="POST">
            <input type="hidden" name="action" value="login">
            <div class="input-group" style="margin-bottom: 15px; text-align: left;">
                 <input type="email" name="email" placeholder="Email Address" required style="width: 100%; padding: 12px 15px; border: 1px solid #ccc; border-radius: 4px; font-size: 14px; outline: none;">
            </div>
             <div class="input-group" style="margin-bottom: 20px; text-align: left;">
                 <input type="password" name="password" placeholder="Password" required style="width: 100%; padding: 12px 15px; border: 1px solid #ccc; border-radius: 4px; font-size: 14px; outline: none;">
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; font-size: 16px; margin-bottom: 20px;">PROCEED</button>
        </form>
        <p style="font-size: 14px;">New here? <span class="toggle-link" onclick="toggleAuth()">Register</span></p>
    </div>

    <!-- Register Form -->
    <div id="register-form" style="display: none;">
        <h2 style="font-size: 20px; font-weight: 600; margin-bottom: 10px;">Register</h2>
        <p style="font-size: 14px; color: #666; margin-bottom: 30px;">Create your account</p>
        
        <form method="POST">
            <input type="hidden" name="action" value="register">
            <div class="input-group" style="margin-bottom: 15px; text-align: left;">
                 <input type="text" name="name" placeholder="Full Name" required style="width: 100%; padding: 12px 15px; border: 1px solid #ccc; border-radius: 4px; font-size: 14px; outline: none;">
            </div>
            <div class="input-group" style="margin-bottom: 15px; text-align: left;">
                 <input type="email" name="email" placeholder="Email Address" required style="width: 100%; padding: 12px 15px; border: 1px solid #ccc; border-radius: 4px; font-size: 14px; outline: none;">
            </div>
             <div class="input-group" style="margin-bottom: 20px; text-align: left;">
                 <input type="password" name="password" placeholder="Password" required style="width: 100%; padding: 12px 15px; border: 1px solid #ccc; border-radius: 4px; font-size: 14px; outline: none;">
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; font-size: 16px; margin-bottom: 20px;">REGISTER</button>
        </form>
        <p style="font-size: 14px;">Already have an account? <span class="toggle-link" onclick="toggleAuth()">Login</span></p>
    </div>
    
</div>

<script>
    function toggleAuth() {
        var login = document.getElementById('login-form');
        var reg = document.getElementById('register-form');
        if(login.style.display === 'none') {
            login.style.display = 'block';
            reg.style.display = 'none';
        } else {
            login.style.display = 'none';
            reg.style.display = 'block';
        }
    }
</script>

</body>
</html>
