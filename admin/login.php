<?php
session_start();
include '../db.php';

// --- AUTO-CREATE ADMIN ACCOUNT (FOR FIRST TIME USE) ---
// This ensures you have an account. You can remove this block later.
$check = $conn->query("SELECT * FROM admins WHERE username='admin'");
if ($check->num_rows == 0) {
    $pass = password_hash('admin123', PASSWORD_DEFAULT);
    $conn->query("INSERT INTO admins (username, password) VALUES ('admin', '$pass')");
}
// ------------------------------------------------------

if (isset($_POST['login_btn'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM admins WHERE username = '$username'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        // Verify hashed password
        if (password_verify($password, $row['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_name'] = $row['username'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid Password";
        }
    } else {
        $error = "User not found";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login - JHH Shuttle</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body { background: #2c3e50; display: flex; align-items: center; justify-content: center; height: 100vh;font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .login-card { background: white; padding: 40px; border-radius: 8px; width: 350px; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.3); }
        .login-card h2 { color: #2F4F2F;; margin-bottom: 20px; }
        .login-card input { margin-bottom: 15px; }
        .error { color: red; margin-bottom: 10px; display: block; }
        
    </style>
</head>
<body>

<div class="login-card">
    <h2>Admin Login</h2>
    <?php if(isset($error)) { echo "<span class='error'>$error</span>"; } ?>
    
    <form method="POST" action="">
        <div class="form-group">
            <label style="text-align:left;">Username</label>
            <input type="text" name="username" required>
        </div>
        <div class="form-group">
            <label style="text-align:left;">Password</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" name="login_btn" style="width:100%;">Login</button>
    </form>
    <p style="margin-top:10px; font-size:12px; color:#777;">Default: admin / admin123</p>
</div>

</body>
</html>