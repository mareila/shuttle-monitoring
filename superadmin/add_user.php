<?php
// admin/add_user.php
include '../db.php';

// CHANGE THESE VALUES to whatever you want the new account to be
$new_username = "superadmin"; 
$new_password = "password123";

// 1. Check if user already exists
$check = $conn->query("SELECT * FROM admins WHERE username='$new_username'");

if ($check->num_rows > 0) {
    echo "Error: Username '$new_username' already exists.";
} else {
    // 2. Hash the password
    $hash = password_hash($new_password, PASSWORD_DEFAULT);

    // 3. Insert new user (Note: We use INSERT, not DELETE)
    $sql = "INSERT INTO admins (username, password) VALUES ('$new_username', '$hash')";

    if ($conn->query($sql) === TRUE) {
        echo "<h1>Success!</h1>";
        echo "Created user: <b>$new_username</b><br>";
        echo "Password: <b>$new_password</b>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>