<?php
session_start();
include '../db.php';
include '../includes/mailer.php';

$success = false;
$error = "";
$step = isset($_SESSION['reset_step']) ? $_SESSION['reset_step'] : 1;

// Step 1: Send OTP
if (isset($_POST['send_otp_btn'])) {
    $email_input = mysqli_real_escape_string($conn, $_POST['email']);
    
    // Look up the account by the email provided
    $sql = "SELECT username, email FROM admins WHERE email = '$email_input'";
    $res = $conn->query($sql);
    
    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $found_username = $row['username'];
        $saved_email = $row['email'];
        
        // Generate OTP
        $otp = sprintf("%06d", mt_rand(100000, 999999));
        $expiry = date('Y-m-d H:i:s', strtotime('+10 minutes'));
        
        // Save OTP to database using the correct username
        $conn->query("UPDATE admins SET otp_code = '$otp', otp_expiry = '$expiry' WHERE username = '$found_username'");
        
        // Send OTP Email
        if (sendOTP($saved_email, $otp)) {
            $_SESSION['reset_step'] = 2;
            $_SESSION['reset_email'] = $saved_email;
            $_SESSION['reset_username'] = $found_username;
            header("Location: forgot_password.php");
            exit();
        } else {
            $error = "Failed to send OTP email. Please check SMTP configuration.";
        }
    } else {
        $error = "No account found with that email address.";
    }
}

// Step 2: Verify OTP
if (isset($_POST['verify_otp_btn'])) {
    $otp_input = mysqli_real_escape_string($conn, $_POST['otp_code']);
    $reset_username = mysqli_real_escape_string($conn, $_SESSION['reset_username'] ?? '');
    
    $sql = "SELECT otp_code, otp_expiry FROM admins WHERE username = '$reset_username'";
    $res = $conn->query($sql);
    
    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $saved_otp = $row['otp_code'];
        $expiry = $row['otp_expiry'];
        
        if (empty($saved_otp) || $otp_input !== $saved_otp) {
            $error = "Invalid OTP code.";
        } else if (strtotime($expiry) < time()) {
            $error = "OTP has expired. Please start over.";
            $_SESSION['reset_step'] = 1;
        } else {
            $_SESSION['reset_step'] = 3;
            header("Location: forgot_password.php");
            exit();
        }
    } else {
        $error = "Session expired or invalid. Please start again.";
        $_SESSION['reset_step'] = 1;
    }
}

// Step 3: Reset Password
if (isset($_POST['reset_pass_btn'])) {
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    $reset_username = mysqli_real_escape_string($conn, $_SESSION['reset_username'] ?? '');

    if ($new_password !== $confirm_password) {
        $error = "Passwords do not match!";
    } else if (strlen($new_password) < 8) {
        $error = "Password must be at least 8 characters long.";
    } else {
        $hashed_pass = password_hash($new_password, PASSWORD_DEFAULT);
        
        // Update password and clear OTP using the correct username
        $update_sql = "UPDATE admins SET password = '$hashed_pass', otp_code = NULL, otp_expiry = NULL WHERE username = '$reset_username'";
        
        if ($conn->query($update_sql)) {
            $success = true;
            unset($_SESSION['reset_step']);
            unset($_SESSION['reset_email']);
            unset($_SESSION['reset_username']);
        } else {
            $error = "Update failed. Please try again.";
        }
    }
}

// Cancel reset
if (isset($_GET['cancel'])) {
    unset($_SESSION['reset_step']);
    unset($_SESSION['reset_email']);
    unset($_SESSION['reset_username']);
    header("Location: ../login.php");
    exit();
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
            position: relative;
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

        .password-container {
            position: relative;
            display: flex;
            align-items: center;
        }
        .password-container input {
            padding-right: 40px;
        }
        .toggle-password {
            position: absolute;
            right: 12px;
            cursor: pointer;
            color: #888;
            transition: color 0.3s;
        }
        .toggle-password:hover {
            color: #1A2D28;
        }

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
        
        .step-indicator {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .step-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #ddd;
            transition: all 0.3s ease;
        }

        .step-dot.active {
            background: #C5A059;
            transform: scale(1.2);
            box-shadow: 0 0 5px rgba(197, 160, 89, 0.5);
        }
        .email-sent-note {
            font-weight: bold;
            color: #1A2D28;
            background: #fdfbf4;
            border: 1px solid #f0ebd6;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>

<div class="reset-card">
    <h2>Secure Reset</h2>
    
    <?php if ($success): ?>
        <p>Password Update Complete</p>
        <div class="success-msg">
            <i class="fa-solid fa-circle-check"></i><br>
            Password has been reset successfully!<br>
            <a href="../login.php" style="color: #155724; font-weight:bold; margin-top:10px; display:inline-block;">Go to Login</a>
        </div>
    <?php else: ?>
        
        <div class="step-indicator">
            <div class="step-dot <?php echo $step >= 1 ? 'active' : ''; ?>"></div>
            <div class="step-dot <?php echo $step >= 2 ? 'active' : ''; ?>"></div>
            <div class="step-dot <?php echo $step >= 3 ? 'active' : ''; ?>"></div>
        </div>

        <?php if ($error): ?>
            <div class="error-msg"><i class="fa-solid fa-circle-xmark"></i> <?php echo $error; ?></div>
        <?php endif; ?>

        <?php if ($step == 1): ?>
            <p>Verify your identity by entering your recovery email address.</p>
            <form method="POST">
                <div class="form-group">
                    <label>Recovery Email</label>
                    <input type="email" name="email" placeholder="e.g. admin@jhhshuttle.com" required>
                </div>
                <button type="submit" name="send_otp_btn" class="btn-reset"><i class="fa-solid fa-paper-plane"></i> Send OTP Code</button>
            </form>
        
        <?php elseif ($step == 2): ?>
            <p>Enter the 6-digit verification code sent to your email.</p>
            <div class="email-sent-note">
                <i class="fa-solid fa-envelope-circle-check" style="color:#C5A059;"></i> Code sent to: <?php echo htmlspecialchars($_SESSION['reset_email']); ?>
            </div>
            <form method="POST">
                <div class="form-group">
                    <label>OTP Code</label>
                    <input type="text" name="otp_code" placeholder="Enter 6-digit code" maxlength="6" required style="text-align: center; font-size: 24px; letter-spacing: 5px;">
                </div>
                <button type="submit" name="verify_otp_btn" class="btn-reset"><i class="fa-solid fa-shield-check"></i> Verify Code</button>
            </form>

        <?php elseif ($step == 3): ?>
            <p>Create a new strong password.</p>
            <form method="POST">
                <div class="form-group">
                    <label>New Password</label>
                    <div class="password-container">
                        <input type="password" name="new_password" placeholder="Min. 8 characters" required>
                        <i class="fa-solid fa-eye toggle-password"></i>
                    </div>
                </div>
                <div class="form-group">
                    <label>Confirm Password</label>
                    <div class="password-container">
                        <input type="password" name="confirm_password" placeholder="Repeat new password" required>
                        <i class="fa-solid fa-eye toggle-password"></i>
                    </div>
                </div>
                <button type="submit" name="reset_pass_btn" class="btn-reset"><i class="fa-solid fa-key"></i> Update Password</button>
            </form>
        <?php endif; ?>
        
        <a href="?cancel=1" class="back-link">Cancel Reset</a>
    <?php endif; ?>
</div>

<script>
    document.querySelectorAll('.toggle-password').forEach(function(icon) {
        icon.addEventListener('click', function() {
            const input = this.previousElementSibling;
            if (input.getAttribute('type') === 'password') {
                input.setAttribute('type', 'text');
                this.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.setAttribute('type', 'password');
                this.classList.replace('fa-eye-slash', 'fa-eye');
            }
        });
    });
</script>

</body>
</html>
