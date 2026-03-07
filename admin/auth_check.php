<?php
session_start();

// Strict Check if user is legally logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: ../login.php");
    exit();
}

// Implement a 30-minute session timeout
$timeout_duration = 1800; // 30 minutes

if (isset($_SESSION['LAST_ACTIVITY'])) {
    if ((time() - $_SESSION['LAST_ACTIVITY']) > $timeout_duration) {
        // Last request was more than 30 minutes ago
        session_unset();
        session_destroy();
        header("Location: ../login.php?error=Session Expired. Please log in again.");
        exit();
    }
}
// Update the last activity time
$_SESSION['LAST_ACTIVITY'] = time();
?>