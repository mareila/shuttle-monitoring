<?php
session_start();
include 'db.php';
include 'includes/audit_log.php';

// Redirect to dashboard if already logged in
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    if (isset($_SESSION['admin_name']) && $_SESSION['admin_name'] === 'superadmin') {
        header("Location: superadmin/dashboard.php");
    } else {
        header("Location: admin/dashboard.php");
    }
    exit();
}

// Display error messages from redirect (like session timeout)
if (isset($_GET['error'])) {
    $error = htmlspecialchars($_GET['error']);
}

$check = $conn->query("SELECT * FROM admins WHERE username='manager'");
if ($check->num_rows == 0) {
    $pass = password_hash('password123', PASSWORD_DEFAULT);
    $conn->query("INSERT INTO admins (username, password, security_key) VALUES ('manager', '$pass', 'JHH2024')");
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
            session_regenerate_id(true); // Prevent session fixation
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_name'] = $row['username'];
            $_SESSION['LAST_ACTIVITY'] = time(); // Set initial activity time
            logActivity($conn, 'login', "User '" . $row['username'] . "' logged in");
            if ($row['username'] === 'superadmin') {
                header("Location: superadmin/dashboard.php");
            } else {
                header("Location: admin/dashboard.php");
            }
            exit();
        }
        else {
            $error = "Invalid Password";
        }
    }
    else {
        $error = "User not found";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login - JHH Shuttle</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { 
            /* THE BACKGROUND IMAGE SETTINGS */
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), 
                        url('assets/css/bg.jpg'); /* Fixed path to bg.jpg */
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;

            display: flex; 
            align-items: center; 
            justify-content: center; 
            height: 100vh;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
        }

        .login-card { 
            background: rgba(255, 255, 255, 0.95); /* Reverted to white */
            padding: 40px; 
            border-radius: 15px; 
            width: 380px; 
            text-align: center; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.5); 
            border-top: 6px solid #C5A059; /* John Hay Gold Accent */
        }

        .login-card h2 { 
            color: #1A2D28; /* Reverted to Forest Green */
            margin-bottom: 25px; 
            font-size: 24px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .form-group {
            text-align: left;
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #333; /* Reverted to dark */
            font-size: 14px;
        }

        input { 
            width: 100%; 
            padding: 12px; 
            border: 1px solid #ccc; 
            border-radius: 6px; 
            box-sizing: border-box; /* Critical for layout */
            font-size: 16px;
        }

        input:focus {
            outline: none;
            border-color: #1A2D28;
            box-shadow: 0 0 5px rgba(26, 45, 40, 0.2);
        }

        .password-container {
            position: relative;
            display: flex;
            align-items: center;
        }

        .password-container input {
            padding-right: 40px; /* Space for the icon */
        }

        #toggle-password {
            position: absolute;
            right: 12px;
            cursor: pointer;
            color: #888;
            transition: color 0.3s;
        }

        #toggle-password:hover {
            color: #1A2D28;
        }

        button { 
            background: #1A2D28; /* Forest Green */
            color: #C5A059; /* Gold Text */
            padding: 14px;
            width: 100%;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            font-size: 16px;
            cursor: pointer;
            text-transform: uppercase;
            margin-top: 10px;
            transition: 0.3s;
        }

        button:hover { 
            background: #14221E;
            transform: translateY(-1px);
        }

        .error { 
            background: #f8d7da;
            color: #721c24; 
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px; 
            display: block; 
            font-size: 14px;
            border: 1px solid #f5c6cb;
        }

        .brand-logo {
            max-width: 120px;
            margin-bottom: 10px;
        }
        
        .forgot-link {
            display: block;
            margin-top: 15px;
            color: #666; /* Reverted to gray */
            font-size: 0.85rem;
            text-decoration: none;
            transition: 0.3s;
        }

        .forgot-link:hover {
            color: #1A2D28; /* Forest green on hover */
            text-decoration: underline;
        }
        
    </style>
</head>
<body>

<div class="login-card">

   
    <!-- Branding Logo -->
    <img src="assets/css/logo.png" alt="Logo" class="brand-logo" onerror="this.style.display='none'">
    <h2>Admin Login</h2>
    <?php if (isset($error)) {
    echo "<span class='error'>$error</span>";
}?>
    
    <form method="POST" action="">
        <div class="form-group">
            <label style="text-align:left;">Username</label>
            <input type="text" name="username" required>
        </div>
        <div class="form-group">
            <label style="text-align:left;">Password</label>
            <div class="password-container">
                <input type="password" name="password" id="login-password" required>
                <i class="fa-solid fa-eye" id="toggle-password"></i>
            </div>
        </div>
        <button type="submit" name="login_btn" style="width:100%;">Login</button>
    </form>
    
    <a href="admin/forgot_password.php" class="forgot-link">Forgot Password?</a>
    <a href="index.php" class="forgot-link">Home</a>
   
</div>

<script>
    const togglePassword = document.querySelector('#toggle-password');
    const password = document.querySelector('#login-password');

    togglePassword.addEventListener('click', function (e) {
        // toggle the type attribute
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        // toggle the eye / eye slash icon
        this.classList.toggle('fa-eye-slash');
        this.classList.toggle('fa-eye');
    });
</script>

</body>
</html>
