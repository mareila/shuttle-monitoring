<?php
// admin/add_user.php
include __DIR__ . '/../db.php';

// CHANGE THESE VALUES to whatever you want the new accounts to be
$new_users = [
    [
        'username' => 'LLVTM-ITSUPPORT',
        'password' => 'password1234',
    ],
    [
        'username' => 'LLVTM-OPERATIONS',
        'password' => 'securepass5678',
    ],
];

foreach ($new_users as $new_user) {
    $new_username = $new_user['username'];
    $new_password = $new_user['password'];

    // 1. Check if user already exists
    $check = $conn->query("SELECT * FROM admins WHERE username='$new_username'");

    if ($check->num_rows > 0) {
        echo "Error: Username '$new_username' already exists.\n";
        continue;
    }

    // 2. Hash the password
    $hash = password_hash($new_password, PASSWORD_DEFAULT);

    // 3. Insert new user
    $sql = "INSERT INTO admins (username, password) VALUES ('$new_username', '$hash')";

    if ($conn->query($sql) === TRUE) {
        echo "Successfully created user: $new_username\n";
        echo "Password: $new_password\n";
    } else {
        echo "Error creating $new_username: " . $conn->error . "\n";
    }
}
?>