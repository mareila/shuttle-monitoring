<?php
session_start();
include '../db.php';
include '../includes/audit_log.php';

// Log the logout activity BEFORE destroying the session
$username = $_SESSION['admin_name'] ?? 'Unknown';
logActivity($conn, 'logout', "User '$username' logged out", $username);

session_destroy();
header("Location: ../login.php");
exit();
?>