<?php
/**
 * Audit Log Utility
 * -----------------
 * Provides a reusable logActivity() function that inserts activity records
 * into the audit_logs table. Auto-creates the table if it doesn't exist.
 *
 * Usage:
 *   include 'includes/audit_log.php';
 *   logActivity($conn, 'login', 'User admin logged in');
 */

/**
 * Ensure the audit_logs table exists in the database.
 * Called automatically on first use.
 */
function ensureAuditTable($conn) {
    $sql = "CREATE TABLE IF NOT EXISTS audit_logs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT DEFAULT NULL,
        username VARCHAR(100) DEFAULT NULL,
        action VARCHAR(50) NOT NULL,
        description TEXT,
        ip_address VARCHAR(45),
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    $conn->query($sql);
}

/**
 * Log an activity to the audit_logs table.
 *
 * @param mysqli $conn        Active database connection
 * @param string $action      Action type: login, logout, create, update, delete
 * @param string $description Detailed explanation of the action
 * @param string|null $username  Override username (useful for logout before session destroy)
 */
function logActivity($conn, $action, $description, $username = null) {
    // Ensure table exists (lightweight — uses IF NOT EXISTS)
    ensureAuditTable($conn);

    // Get user info from session if not overridden
    if ($username === null) {
        $username = $_SESSION['admin_name'] ?? 'Unknown';
    }

    // Try to get user_id from admins table
    $user_id = null;
    $uname_escaped = mysqli_real_escape_string($conn, $username);
    $res = $conn->query("SELECT id FROM admins WHERE username='$uname_escaped' LIMIT 1");
    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $user_id = (int)$row['id'];
    }

    // Detect IP address
    $ip = $_SERVER['HTTP_X_FORWARDED_FOR'] 
        ?? $_SERVER['REMOTE_ADDR'] 
        ?? '127.0.0.1';

    // Insert log entry
    $action_escaped = mysqli_real_escape_string($conn, $action);
    $desc_escaped = mysqli_real_escape_string($conn, $description);
    $ip_escaped = mysqli_real_escape_string($conn, $ip);

    $sql = "INSERT INTO audit_logs (user_id, username, action, description, ip_address) 
            VALUES (" . ($user_id !== null ? $user_id : "NULL") . ", '$uname_escaped', '$action_escaped', '$desc_escaped', '$ip_escaped')";
    $conn->query($sql);
}
?>
