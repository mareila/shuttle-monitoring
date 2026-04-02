<?php
include 'db.php';

$username = 'superadmin';
$password = 'SuperAdmin@2026';

// Check if superadmin already exists
$check = $conn->query("SELECT * FROM admins WHERE username='$username'");

if ($check->num_rows > 0) {
    // Update existing password
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $conn->query("UPDATE admins SET password='$hash' WHERE username='$username'");
    echo "Superadmin password has been RESET.\n";
} else {
    // Create new superadmin
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO admins (first_name, last_name, username, password, email) 
            VALUES ('Super', 'Admin', '$username', '$hash', 'superadmin@jhh.edu.ph')";
    
    if ($conn->query($sql) === TRUE) {
        echo "=== SUPERADMIN ACCOUNT CREATED SUCCESSFULLY ===\n";
    } else {
        echo "Error: " . $conn->error . "\n";
    }
}

echo "\nCredentials:\n";
echo "  Username: $username\n";
echo "  Password: $password\n";
echo "\nLogin at: http://localhost/shuttle-monitoring/login.php\n";
?>
