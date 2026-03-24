<?php
/**
 * Audit Logs Page — Superadmin Only
 * -----------------------------------
 * Displays all system activity logs in a searchable, filterable table.
 * Only accessible by the superadmin user.
 */

include 'auth_check.php';
include '../db.php';
include '../includes/audit_log.php';

// --- SECURITY: Only superadmin can access this page ---
if (!isset($_SESSION['admin_name']) || $_SESSION['admin_name'] !== 'superadmin') {
    header("Location: ../login.php?error=Unauthorized");
    exit();
}

// Ensure audit_logs table exists
ensureAuditTable($conn);

// --- FILTERS ---
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$filter_action = isset($_GET['action']) ? mysqli_real_escape_string($conn, $_GET['action']) : '';
$filter_date_from = isset($_GET['date_from']) ? mysqli_real_escape_string($conn, $_GET['date_from']) : '';
$filter_date_to = isset($_GET['date_to']) ? mysqli_real_escape_string($conn, $_GET['date_to']) : '';

// Build WHERE clause
$conditions = [];
if ($search) {
    $conditions[] = "(username LIKE '%$search%' OR description LIKE '%$search%')";
}
if ($filter_action) {
    $conditions[] = "action = '$filter_action'";
}
if ($filter_date_from) {
    $conditions[] = "DATE(created_at) >= '$filter_date_from'";
}
if ($filter_date_to) {
    $conditions[] = "DATE(created_at) <= '$filter_date_to'";
}
$where_clause = count($conditions) > 0 ? "WHERE " . implode(" AND ", $conditions) : "";

// --- PAGINATION ---
$limit = 15;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

$total_result = $conn->query("SELECT COUNT(*) as count FROM audit_logs $where_clause");
$total_row = $total_result->fetch_assoc();
$total_records = $total_row['count'];
$total_pages = ceil($total_records / $limit);

// --- FETCH LOGS (newest first) ---
$logs = $conn->query("SELECT * FROM audit_logs $where_clause ORDER BY created_at DESC LIMIT $limit OFFSET $offset");

// Get distinct action types for filter dropdown
$action_types = $conn->query("SELECT DISTINCT action FROM audit_logs ORDER BY action ASC");

// Build query string for pagination links (preserve filters)
$query_params = [];
if ($search) $query_params['search'] = $search;
if ($filter_action) $query_params['action'] = $filter_action;
if ($filter_date_from) $query_params['date_from'] = $filter_date_from;
if ($filter_date_to) $query_params['date_to'] = $filter_date_to;
$base_query = http_build_query($query_params);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Audit Log - Super Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Lato:wght@400;700&display=swap" rel="stylesheet">

    <style>
        /* --- BASE --- */
        body {
            background-color: #f8f2da;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            color: #2F4F2F;
        }

        .main-content {
            margin-left: 280px;
            padding: 50px 60px;
            min-height: 100vh;
            box-sizing: border-box;
        }

        /* --- PAGE HEADER --- */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .page-header-left h1 {
            font-weight: 800;
            color: #2F4F2F;
            font-size: 3rem;
            margin: 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.05);
        }

        .page-header-left p {
            margin: 6px 0 0;
            color: #888;
            font-size: 0.95rem;
        }

        /* --- FILTER BAR --- */
        .filter-bar {
            background: #FFFFFF;
            border-radius: 16px;
            padding: 24px 28px;
            box-shadow: 0 8px 25px rgba(47, 79, 47, 0.06);
            border: 1px solid rgba(200, 170, 110, 0.08);
            margin-bottom: 25px;
            position: relative;
        }

        .filter-bar::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 4px;
            background: linear-gradient(90deg, #2F4F2F, #C8AA6E);
            border-radius: 16px 16px 0 0;
        }

        .filter-form {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            align-items: flex-end;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .filter-group label {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: #888;
            font-weight: 700;
        }

        .filter-group input,
        .filter-group select {
            padding: 12px 16px;
            border-radius: 10px;
            border: 2px solid #eee;
            font-size: 0.9rem;
            font-family: inherit;
            background: #fafafa;
            transition: all 0.3s ease;
            min-width: 160px;
        }

        .filter-group input:focus,
        .filter-group select:focus {
            outline: none;
            border-color: #C8AA6E;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(200, 170, 110, 0.1);
        }

        .filter-btn {
            padding: 12px 24px;
            background: linear-gradient(135deg, #2F4F2F, #1A2D28);
            color: #C8AA6E;
            border: none;
            border-radius: 10px;
            font-size: 0.85rem;
            font-weight: 700;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(47, 79, 47, 0.2);
        }

        .filter-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(47, 79, 47, 0.3);
            color: #fff;
        }

        .clear-btn {
            padding: 12px 20px;
            background: #f5f5f5;
            color: #666;
            border: none;
            border-radius: 10px;
            font-size: 0.85rem;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .clear-btn:hover {
            background: #eee;
            color: #333;
        }

        /* --- TABLE CARD --- */
        .table-card {
            background: #FFFFFF;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(47, 79, 47, 0.06);
            overflow: hidden;
            border: 1px solid rgba(200, 170, 110, 0.08);
            position: relative;
        }

        .table-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 4px;
            background: linear-gradient(90deg, #2F4F2F, #C8AA6E);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        thead {
            background: linear-gradient(135deg, #2F4F2F 0%, #1A2D28 100%);
            color: #FFFFFF;
        }

        th {
            padding: 14px 18px;
            text-transform: uppercase;
            font-size: 0.72rem;
            letter-spacing: 1px;
            font-weight: 700;
            white-space: nowrap;
        }

        td {
            padding: 14px 18px;
            border-bottom: 1px solid #f5f0e0;
            color: #555;
            font-size: 0.85rem;
        }

        tbody tr:nth-child(even) {
            background-color: #fdfbf4;
        }

        tbody tr {
            transition: all 0.2s ease;
        }

        tbody tr:hover {
            background-color: #f5f0e0;
        }

        td:first-child {
            font-weight: 700;
            color: #2F4F2F;
            white-space: nowrap;
        }

        /* --- ACTION BADGES --- */
        .action-badge {
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            white-space: nowrap;
        }

        .action-badge.login {
            background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
            color: #2e7d32;
        }

        .action-badge.logout {
            background: linear-gradient(135deg, #fff3e0, #ffe0b2);
            color: #e65100;
        }

        .action-badge.create {
            background: linear-gradient(135deg, #e3f2fd, #bbdefb);
            color: #1565c0;
        }

        .action-badge.update {
            background: linear-gradient(135deg, #f3e5f5, #e1bee7);
            color: #7b1fa2;
        }

        .action-badge.delete {
            background: linear-gradient(135deg, #ffebee, #ffcdd2);
            color: #c62828;
        }

        /* --- IP ADDRESS STYLE --- */
        .ip-tag {
            background: #f8f2da;
            padding: 4px 10px;
            border-radius: 6px;
            font-family: 'Courier New', monospace;
            font-size: 0.82rem;
            font-weight: 600;
            color: #7D6B2D;
        }

        /* --- PAGINATION --- */
        .pagination-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 22px;
            border-top: 1px solid #f5f0e0;
        }

        .pagination-nav {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .page-link {
            text-decoration: none;
            background-color: #ffffff;
            color: #2F4F2F;
            padding: 10px 22px;
            border-radius: 50px;
            font-weight: 700;
            border: 1.5px solid #e8e0cc;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }

        .page-link:hover:not(.disabled) {
            background: linear-gradient(135deg, #2F4F2F, #1A2D28);
            color: #C8AA6E;
            border-color: #2F4F2F;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(47, 79, 47, 0.2);
        }

        .page-link.disabled {
            opacity: 0.3;
            cursor: not-allowed;
            pointer-events: none;
        }

        .page-info {
            font-weight: 700;
            color: #7D6B2D;
            font-size: 0.9rem;
            background: #f8f2da;
            padding: 8px 20px;
            border-radius: 50px;
        }

        .records-info {
            font-size: 0.85rem;
            color: #999;
        }

        .records-info strong {
            color: #2F4F2F;
        }

        /* --- EMPTY STATE --- */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }

        .empty-state i {
            font-size: 3rem;
            color: #ddd;
            margin-bottom: 15px;
        }

        .empty-state p {
            color: #aaa;
            font-size: 1.1rem;
        }

        /* --- RESPONSIVE --- */
        @media (max-width: 1024px) {
            .main-content { padding: 30px; }
            .filter-form { flex-direction: column; }
            .filter-group input, .filter-group select { min-width: auto; width: 100%; }
        }

        @media (max-width: 768px) {
            .main-content { margin-left: 0; padding: 80px 20px 20px 20px; }
            .page-header { flex-direction: column; align-items: flex-start; }
            .page-header-left h1 { font-size: 2rem; }
            table { font-size: 0.8rem; }
            th, td { padding: 10px 12px; }
        }

        /* --- PRINT --- */
        @media print {
            .sidebar-container, .filter-bar, .pagination-container, .mobile-nav-toggle { display: none !important; }
            .main-content { margin-left: 0 !important; padding: 20px !important; }
            body { background: #fff !important; }
            .table-card { box-shadow: none !important; border: 1px solid #ccc; border-radius: 0; }
            .table-card::before { display: none; }
            thead { background: #2F4F2F !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            th { color: white !important; }
        }
    </style>
</head>

<body>

    <?php include '../includes/sidebar.php'; ?>

    <div class="main-content">
        <!-- PAGE HEADER -->
        <div class="page-header">
            <div class="page-header-left">
                <h1>Audit Log</h1>
                <p><i class="fa-solid fa-shield-halved"></i>&nbsp; System Activity Tracking — Superadmin Only</p>
            </div>
        </div>

        <!-- FILTER BAR -->
        <div class="filter-bar">
            <form method="GET" class="filter-form">
                <div class="filter-group">
                    <label>Search</label>
                    <input type="text" name="search" placeholder="Username or description..." value="<?php echo htmlspecialchars($search); ?>">
                </div>
                <div class="filter-group">
                    <label>Action</label>
                    <select name="action">
                        <option value="">All Actions</option>
                        <?php if ($action_types && $action_types->num_rows > 0): 
                            $action_types->data_seek(0);
                            while ($arow = $action_types->fetch_assoc()): ?>
                            <option value="<?php echo htmlspecialchars($arow['action']); ?>" <?php echo ($filter_action === $arow['action']) ? 'selected' : ''; ?>>
                                <?php echo ucfirst(htmlspecialchars($arow['action'])); ?>
                            </option>
                        <?php endwhile; endif; ?>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Date From</label>
                    <input type="date" name="date_from" value="<?php echo htmlspecialchars($filter_date_from); ?>">
                </div>
                <div class="filter-group">
                    <label>Date To</label>
                    <input type="date" name="date_to" value="<?php echo htmlspecialchars($filter_date_to); ?>">
                </div>
                <button type="submit" class="filter-btn">
                    <i class="fa-solid fa-filter"></i> Filter
                </button>
                <a href="audit_logs.php" class="clear-btn">
                    <i class="fa-solid fa-xmark"></i> Clear
                </a>
            </form>
        </div>

        <!-- TABLE -->
        <div class="table-card">
            <?php if ($logs && $logs->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Date & Time</th>
                            <th>User</th>
                            <th>Action</th>
                            <th>Description</th>
                            <th>IP Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($log = $logs->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo date('M d, Y h:i A', strtotime($log['created_at'])); ?></td>
                                <td><strong><?php echo htmlspecialchars($log['username']); ?></strong></td>
                                <td>
                                    <span class="action-badge <?php echo htmlspecialchars($log['action']); ?>">
                                        <?php
                                        // Icon per action type
                                        $icons = [
                                            'login' => 'fa-right-to-bracket',
                                            'logout' => 'fa-right-from-bracket',
                                            'create' => 'fa-plus',
                                            'update' => 'fa-pen',
                                            'delete' => 'fa-trash'
                                        ];
                                        $icon = $icons[$log['action']] ?? 'fa-circle-info';
                                        ?>
                                        <i class="fa-solid <?php echo $icon; ?>"></i>
                                        <?php echo ucfirst(htmlspecialchars($log['action'])); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($log['description']); ?></td>
                                <td><span class="ip-tag"><?php echo htmlspecialchars($log['ip_address']); ?></span></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>

                <!-- PAGINATION -->
                <div class="pagination-container">
                    <div class="records-info">
                        Showing <strong><?php echo $offset + 1; ?>–<?php echo min($offset + $limit, $total_records); ?></strong> of <strong><?php echo $total_records; ?></strong> entries
                    </div>
                    <div class="pagination-nav">
                        <a href="?page=<?php echo $page - 1; ?>&<?php echo $base_query; ?>" class="page-link <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
                            <i class="fa-solid fa-chevron-left"></i> Previous
                        </a>
                        <span class="page-info">Page <?php echo $page; ?> of <?php echo max($total_pages, 1); ?></span>
                        <a href="?page=<?php echo $page + 1; ?>&<?php echo $base_query; ?>" class="page-link <?php echo ($page >= $total_pages) ? 'disabled' : ''; ?>">
                            Next <i class="fa-solid fa-chevron-right"></i>
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fa-solid fa-clipboard-list"></i>
                    <p>No audit log entries found.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>
