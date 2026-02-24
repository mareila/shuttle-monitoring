<?php
session_start();
include '../db.php';

$success = false;
$error = "";

if (isset($_POST['reset_btn'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $security_key = $_POST['security_key'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if ($new_password !== $confirm_password) {
        $error = "Passwords do not match!";
    }
    else {
        $sql = "SELECT id FROM admins WHERE username = '$username' AND security_key = '$security_key'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $hashed_pass = password_hash($new_password, PASSWORD_DEFAULT);
            $update_sql = "UPDATE admins SET password = '$hashed_pass' WHERE username = '$username'";
            if ($conn->query($update_sql)) {
                $success = true;
            }
            else {
                $error = "Update failed. Please try again.";
            }
        }
        else {
            $error = "Invalid Username or Security Key!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - JHH Shuttle</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { 
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), 
                        url('../assets/css/bg.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex; 
            align-items: center; 
            justify-content: center; 
            height: 100vh;
            margin: 0;
            font-family: 'Segoe UI', sans-serif; 
        }

        .reset-card { 
            background: rgba(255, 255, 255, 0.98); 
            padding: 40px; 
            border-radius: 20px; 
            width: 400px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.5); 
            border-top: 6px solid #C5A059;
            animation: fadeIn 0.5s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .reset-card h2 { 
            color: #1A2D28;
            margin: 0 0 10px;
            font-size: 22px;
            text-transform: uppercase;
            text-align: center;
        }

        .reset-card p {
            color: #666;
            font-size: 0.9rem;
            text-align: center;
            margin-bottom: 25px;
        }

        .form-group { margin-bottom: 18px; }
        label { display: block; margin-bottom: 6px; font-weight: 700; color: #444; font-size: 13px; text-transform: uppercase; }
        input { 
            width: 100%; padding: 12px; border: 1.5px solid #ddd; 
            border-radius: 8px; box-sizing: border-box; font-size: 15px;
            transition: 0.3s;
        }
        input:focus { outline: none; border-color: #1A2D28; background: #fdfdfd; }

        .btn-reset { 
            background: #1A2D28; color: #C5A059; padding: 14px; width: 100%; border: none;
            border-radius: 8px; font-weight: bold; font-size: 15px; cursor: pointer;
            text-transform: uppercase; margin-top: 10px; transition: 0.3s;
        }
        .btn-reset:hover { background: #14221E; transform: translateY(-1px); }

        .back-link { display: block; text-align: center; margin-top: 20px; color: #666; text-decoration: none; font-size: 0.85rem; }
        .back-link:hover { color: #1A2D28; text-decoration: underline; }

        .error-msg { background: #f8d7da; color: #721c24; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; border: 1px solid #f5c6cb; }
        .success-msg { background: #d4edda; color: #155724; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; border: 1px solid #c3e6cb; text-align: center; }
        
        .security-note {
            background: #fff8e1;
            padding: 10px;
            border-radius: 8px;
            font-size: 0.8rem;
            color: #856404;
            margin-bottom: 20px;
            border: 1px solid #ffeeba;
        }
    </style>
</head>
<body>

<div class="reset-card">
    <h2>Secure Reset</h2>
    <p>Please provide your credentials below.</p>

    <?php if ($success): ?>
        <div class="success-msg">
            <i class="fa-solid fa-circle-check"></i><br>
            Password has been reset successfully!<br>
            <a href="login.php" style="color: #155724; font-weight:bold; margin-top:10px; display:inline-block;">Go to Login</a>
        </div>
    <?php
else: ?>
        <?php if ($error): ?>
            <div class="error-msg"><i class="fa-solid fa-circle-xmark"></i> <?php echo $error; ?></div>
        <?php
    endif; ?>

        <div class="security-note">
            <i class="fa-solid fa-circle-info"></i> <strong>Note:</strong> If you don't know your Security Key, please contact the MIS Manager.
        </div>

        <form method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Enter admin username" required>
            </div>
            <div class="form-group">
                <label>Security Key</label>
                <input type="password" name="security_key" placeholder="Enter secret security key" required>
            </div>
            <div class="form-group">
                <label>New Password</label>
                <input type="password" name="new_password" placeholder="Min. 8 characters" required>
            </div>
            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" placeholder="Repeat new password" required>
            </div>
            <button type="submit" name="reset_btn" class="btn-reset">Reset Password</button>
        </form>
    <?php
endif; ?>

    <a href="login.php" class="back-link"><i class="fa-solid fa-arrow-left"></i> Back to Login</a>
</div>

</body>
</html>
