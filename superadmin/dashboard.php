<?php

include 'auth_check.php';
include '../db.php';
include '../includes/audit_log.php';

// --- SECURITY: Only superadmin can access ---
if (!isset($_SESSION['admin_name']) || $_SESSION['admin_name'] !== 'superadmin') {
    header("Location: ../login.php?error=Unauthorized");
    exit();
}

// Ensure audit_logs table exists
ensureAuditTable($conn);

// ============================================
//          DATA QUERIES
// ============================================

// 1. Total Users (all admins)
$total_users_res = $conn->query("SELECT COUNT(*) as count FROM admins");
$total_users = $total_users_res->fetch_assoc()['count'];

// 2. Total Resources (drivers + vehicles + guards)
$total_drivers = $conn->query("SELECT COUNT(*) as c FROM drivers")->fetch_assoc()['c'];
$total_vehicles = $conn->query("SELECT COUNT(*) as c FROM vehicles")->fetch_assoc()['c'];
$total_guards = $conn->query("SELECT COUNT(*) as c FROM guards")->fetch_assoc()['c'];
$total_resources = $total_drivers + $total_vehicles + $total_guards;

// 3. Active Users (logged in within last 24 hours based on audit_logs)
$active_users_res = $conn->query("SELECT COUNT(DISTINCT username) as count FROM audit_logs WHERE action='login' AND created_at >= NOW() - INTERVAL 24 HOUR");
$active_users = $active_users_res ? $active_users_res->fetch_assoc()['count'] : 0;

// 4. Total Audit Log Entries
$total_logs_res = $conn->query("SELECT COUNT(*) as count FROM audit_logs");
$total_logs = $total_logs_res ? $total_logs_res->fetch_assoc()['count'] : 0;

// 5. Recent Audit Logs (latest 5)
$recent_logs = $conn->query("SELECT * FROM audit_logs ORDER BY created_at DESC LIMIT 5");

// 6. All Users List (MODIFIED: Added LIMIT 5)
$all_users = $conn->query("SELECT id, username, email FROM admins ORDER BY username ASC LIMIT 5");

// 7. Chart Data: Login activity (last 7 days)
$login_chart_labels = [];
$login_chart_data = [];
$login_chart_sql = "SELECT DATE(created_at) as log_date, COUNT(*) as cnt 
                     FROM audit_logs 
                     WHERE action='login' AND created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) 
                     GROUP BY DATE(created_at) 
                     ORDER BY log_date ASC";
$login_chart_res = $conn->query($login_chart_sql);
if ($login_chart_res) {
    while ($row = $login_chart_res->fetch_assoc()) {
        $login_chart_labels[] = date('M d', strtotime($row['log_date']));
        $login_chart_data[] = (int)$row['cnt'];
    }
}

// 8. Chart Data: Actions breakdown (pie chart)
$action_labels = [];
$action_counts = [];
$action_sql = "SELECT action, COUNT(*) as cnt FROM audit_logs GROUP BY action ORDER BY cnt DESC";
$action_res = $conn->query($action_sql);
if ($action_res) {
    while ($row = $action_res->fetch_assoc()) {
        $action_labels[] = ucfirst($row['action']);
        $action_counts[] = (int)$row['cnt'];
    }
}

// 9. Chart Data: User registrations over time (by month)
$reg_labels = [];
$reg_data = [];
$reg_sql = "SELECT DATE(created_at) as reg_date, COUNT(*) as cnt 
            FROM audit_logs 
            WHERE action='create' AND description LIKE '%user%' 
            AND created_at >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH) 
            GROUP BY DATE(created_at) 
            ORDER BY reg_date ASC";
$reg_res = $conn->query($reg_sql);
if ($reg_res) {
    while ($row = $reg_res->fetch_assoc()) {
        $reg_labels[] = date('M d', strtotime($row['reg_date']));
        $reg_data[] = (int)$row['cnt'];
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Super Admin Dashboard - John Hay Hotels</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Lato:wght@400;700&display=swap" rel="stylesheet">
    
   <style>
        /* --- DASHBOARD THEME --- */
        body {
            background-color: #f8f2daff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        .main-content {
            margin-left: 280px;
            padding: 50px 60px;
            min-height: 100vh;
            box-sizing: border-box;
            transition: all 0.3s ease;
        }

        @media (max-width: 1024px) {
            .main-content { margin-left: 0; padding: 40px 20px; }
            h1.page-title { font-size: 2.2rem; margin-top: 50px; text-align: center; }
        }

        h1.page-title {
            font-weight: 800;
            color: #2F4F2F;
            font-size: 3rem;
            margin: 0 0 8px 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.05);
        }

        .page-subtitle {
            color: #888;
            font-size: 0.95rem;
            margin: 0 0 40px 0;
        }

        /* --- SUMMARY CARDS GRID --- */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
            margin-bottom: 40px;
        }

        .card {
            background: #FFFFFF;
            padding: 10px 10px;
            border-radius: 20px;
            text-align: left;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            display: flex;
            align-items: center;
            gap: 25px;
            min-height: 120px;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(0,0,0,0.05);
            box-shadow: 0 10px 30px rgba(47, 79, 47, 0.04);
        }

        .card::before {
            content: '';
            position: absolute;
            left: 0; top: 0;
            width: 6px; height: 100%;
            transition: width 0.3s ease;
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 45px rgba(47, 79, 47, 0.1);
            border-color: rgba(200, 170, 110, 0.3);
        }

        .card:hover::before { width: 10px; }

        .card .card-icon-large {
            width: 70px;
            height: 70px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            flex-shrink: 0;
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        }

        /* Card Themes */
        .card.theme-green .card-icon-large { background: linear-gradient(135deg, #2F4F2F, #4A6E4A); color: #fff; }
        .card.theme-green::before { background: #2F4F2F; }

        .card.theme-gold .card-icon-large { background: linear-gradient(135deg, #C8AA6E, #E2C284); color: #fff; }
        .card.theme-gold::before { background: #C8AA6E; }

        .card.theme-blue .card-icon-large { background: linear-gradient(135deg, #1565C0, #42A5F5); color: #fff; }
        .card.theme-blue::before { background: #1565C0; }

        .card.theme-purple .card-icon-large { background: linear-gradient(135deg, #7B1FA2, #AB47BC); color: #fff; }
        .card.theme-purple::before { background: #7B1FA2; }

        .card-info { display: flex; flex-direction: column; }

        .card h3 {
            font-family: 'Lato', sans-serif;
            font-size: 0.8rem;
            color: #888;
            margin: 0 0 5px 0;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 800;
        }

        .card .number {
            font-family: 'Segoe UI', sans-serif;
            font-size: 2.8rem;
            color: #2F4F2F;
            font-weight: 900;
            margin: 0;
            line-height: 1;
        }

        /* --- SECTION HEADERS --- */
        .section-header {
            font-family: 'Segoe UI', sans-serif;
            font-weight: 700;
            color: #2F4F2F;
            font-size: 1.5rem;
            margin-top: 40px;
            margin-bottom: 25px;
            padding-left: 15px;
            position: relative;
            display: flex;
            align-items: center;
        }

        .section-header::before {
            content: '';
            position: absolute;
            left: 0;
            height: 100%;
            width: 6px;
            background: #C8AA6E;
            border-radius: 10px;
        }

        /* --- QUICK ACTIONS --- */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 40px;
        }

        .action-btn {
            background: #FFFFFF;
            border: 2px solid #f0ebd6;
            border-radius: 16px;
            padding: 22px 20px;
            display: flex;
            align-items: center;
            gap: 14px;
            cursor: pointer;
            transition: all 0.35s ease;
            text-decoration: none;
            color: #2F4F2F;
        }

        .action-btn:hover {
            background: #f8f2da;
            border-color: #C8AA6E;
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(200, 170, 110, 0.15);
        }

        .action-btn .action-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .action-btn .action-icon.green { background: rgba(47, 79, 47, 0.08); color: #2F4F2F; }
        .action-btn .action-icon.gold { background: rgba(200, 170, 110, 0.12); color: #C8AA6E; }
        .action-btn .action-icon.blue { background: rgba(21, 101, 192, 0.08); color: #1565C0; }
        .action-btn .action-icon.brown { background: rgba(139, 115, 85, 0.1); color: #8B7355; }

        .action-btn .action-text {
            font-weight: 700;
            font-size: 0.9rem;
        }

        .action-btn .action-sub {
            font-size: 0.75rem;
            color: #999;
            margin-top: 2px;
        }

        /* --- SIDE-BY-SIDE LAYOUT --- */
        .two-col-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 40px;
        }

        /* --- RECENT ACTIVITY TABLE --- */
        .activity-card {
            background: #FFFFFF;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(47, 79, 47, 0.06);
            border: 1px solid rgba(200, 170, 110, 0.08);
            overflow: hidden;
            position: relative;
        }

        .activity-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 4px;
            background: linear-gradient(90deg, #2F4F2F, #C8AA6E);
        }

        .activity-card-header {
            padding: 22px 28px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .activity-card-header h3 {
            font-family: 'Lato', 'Segoe UI', sans-serif;
            font-size: 1rem;
            color: #2F4F2F;
            margin: 0;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .activity-card-header h3 i { color: #C8AA6E; }

        .view-all-link {
            font-size: 0.8rem;
            color: #C8AA6E;
            text-decoration: none;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: color 0.3s;
        }

        .view-all-link:hover { color: #2F4F2F; }

        .activity-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        .activity-table thead {
            background: linear-gradient(135deg, #2F4F2F, #1A2D28);
            color: #fff;
        }

        .activity-table th {
            padding: 12px 18px;
            text-transform: uppercase;
            font-size: 0.7rem;
            letter-spacing: 1px;
            font-weight: 700;
            text-align: left;
        }

        .activity-table td {
            padding: 11px 18px;
            border-bottom: 1px solid #f5f0e0;
            color: #555;
            font-size: 0.82rem;
        }

        .activity-table tbody tr:nth-child(even) { background: #fdfbf4; }
        .activity-table tbody tr:hover { background: #f5f0e0; }

        .activity-table td:first-child {
            font-weight: 700;
            color: #2F4F2F;
            white-space: nowrap;
            font-size: 0.78rem;
        }

        /* Action badges */
        .action-badge {
            padding: 3px 10px;
            border-radius: 50px;
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            white-space: nowrap;
        }

        .action-badge.login { background: linear-gradient(135deg, #e8f5e9, #c8e6c9); color: #2e7d32; }
        .action-badge.logout { background: linear-gradient(135deg, #fff3e0, #ffe0b2); color: #e65100; }
        .action-badge.create { background: linear-gradient(135deg, #e3f2fd, #bbdefb); color: #1565c0; }
        .action-badge.update { background: linear-gradient(135deg, #f3e5f5, #e1bee7); color: #7b1fa2; }
        .action-badge.delete { background: linear-gradient(135deg, #ffebee, #ffcdd2); color: #c62828; }

        .ip-tag {
            background: #f8f2da;
            padding: 3px 8px;
            border-radius: 6px;
            font-family: 'Courier New', monospace;
            font-size: 0.78rem;
            font-weight: 600;
            color: #7D6B2D;
        }

        /* --- USER LIST CARD --- */
        .user-list {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .user-list li {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 28px;
            border-bottom: 1px solid #f8f4e8;
            transition: background 0.2s;
        }

        .user-list li:hover { background: #fdfbf4; }
        .user-list li:last-child { border-bottom: none; }

        .user-list .user-meta {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar-sm {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, #2F4F2F, #4A6E4A);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.85rem;
        }

        .user-list .user-name {
            font-weight: 700;
            color: #2F4F2F;
            font-size: 0.9rem;
        }

        .user-list .user-email {
            font-size: 0.75rem;
            color: #999;
        }

        .user-role-badge {
            font-size: 0.68rem;
            padding: 3px 10px;
            border-radius: 50px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            background: #f8f2da;
            color: #7D6B2D;
        }

        .user-role-badge.superadmin {
            background: linear-gradient(135deg, #2F4F2F, #4A6E4A);
            color: #C8AA6E;
        }

        /* --- CHARTS --- */
        .charts-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 40px;
        }

        .chart-card {
            background: #FFFFFF;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(47, 79, 47, 0.06);
            overflow: hidden;
            border: 1px solid rgba(200, 170, 110, 0.1);
            transition: all 0.35s ease;
            position: relative;
        }

        .chart-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 4px;
            background: linear-gradient(90deg, #2F4F2F, #C8AA6E);
        }

        .chart-card:hover {
            box-shadow: 0 16px 35px rgba(47, 79, 47, 0.12);
            transform: translateY(-4px);
            border-color: rgba(200, 170, 110, 0.3);
        }

        .chart-card-wide { grid-column: span 2; }

        .chart-card-header {
            padding: 24px 28px 0;
        }

        .chart-card-header h3 {
            font-family: 'Lato', 'Segoe UI', sans-serif;
            font-size: 1rem;
            color: #2F4F2F;
            margin: 0;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .chart-card-header h3 i { color: #C8AA6E; font-size: 1.1rem; }

        .chart-subtitle {
            font-weight: 400;
            font-size: 0.8rem;
            color: #999;
            text-transform: none;
            letter-spacing: 0;
            margin-left: 6px;
        }

        .chart-container {
            padding: 20px 28px 28px;
            height: 280px;
            position: relative;
        }

        .chart-container-square { height: 300px; }

        /* --- RESPONSIVE --- */
        @media (max-width: 1024px) {
            .dashboard-grid { grid-template-columns: repeat(2, 1fr); gap: 20px; }
            .quick-actions { grid-template-columns: repeat(2, 1fr); }
            .two-col-grid { grid-template-columns: 1fr; }
            .charts-grid { grid-template-columns: 1fr; }
            .chart-card-wide { grid-column: span 1; }
        }

        @media (max-width: 768px) {
            .dashboard-grid { grid-template-columns: 1fr; }
            .quick-actions { grid-template-columns: 1fr; }
            .section-header { font-size: 1.3rem; justify-content: center; padding-left: 0; }
            .section-header::before { display: none; }
        }

        /* --- ADDED: VIEW ALL BUTTON STYLES --- */
        .view-all-btn-container {
            text-align: center;
            padding: 20px;
            background: #fff;
            border-top: 1px solid #f5f0e0;
        }
        
        .view-all-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background-color: #f8f2da;
            color: #2F4F2F;
            padding: 10px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.85rem;
            border: 1px solid #C8AA6E;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .view-all-btn:hover {
            background-color: #2F4F2F;
            color: #ffffff;
            border-color: #2F4F2F;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(47, 79, 47, 0.15);
        }
    </style>
</head>
<body>

<?php include '../includes/sidebar.php'; ?>

<div class="main-content">
    
    <h1 class="page-title">Dashboard</h1>
    <p class="page-subtitle"><i class="fa-solid fa-shield-halved"></i>&nbsp; System Overview & User Management</p>

    <!-- ====== SUMMARY CARDS ====== -->
    <div class="dashboard-grid">
        <div class="card theme-green">
            <div class="card-icon-large"><i class="fa-solid fa-users"></i></div>
            <div class="card-info">
                <h3>Total Users</h3>
                <div class="number"><?php echo $total_users; ?></div>
            </div>
        </div>
        <div class="card theme-gold">
            <div class="card-icon-large"><i class="fa-solid fa-cubes"></i></div>
            <div class="card-info">
                <h3>Resources</h3>
                <div class="number"><?php echo $total_resources; ?></div>
            </div>
        </div>
        <div class="card theme-blue">
            <div class="card-icon-large"><i class="fa-solid fa-user-check"></i></div>
            <div class="card-info">
                <h3>Active (24h)</h3>
                <div class="number"><?php echo $active_users; ?></div>
            </div>
        </div>
        <div class="card theme-purple">
            <div class="card-icon-large"><i class="fa-solid fa-clipboard-list"></i></div>
            <div class="card-info">
                <h3>Audit Entries</h3>
                <div class="number"><?php echo $total_logs; ?></div>
            </div>
        </div>
    </div>

    <!-- ====== QUICK ACTIONS ====== -->
    <div class="section-header"><i class="fa-solid fa-bolt" style="margin-right: 10px; color: #C8AA6E;"></i> Quick Actions</div>
    <div class="quick-actions">
        <a href="manage.php" class="action-btn" onclick="document.getElementById('add_type').scrollIntoView({behavior:'smooth'});">
            <div class="action-icon green"><i class="fa-solid fa-user-plus"></i></div>
            <div>
                <div class="action-text">Add User</div>
                <div class="action-sub">Create new admin account</div>
            </div>
        </a>
        <a href="manage.php" class="action-btn">
            <div class="action-icon gold"><i class="fa-solid fa-sliders"></i></div>
            <div>
                <div class="action-text">Manage Resources</div>
                <div class="action-sub">Drivers, Vehicles, Guards</div>
            </div>
        </a>
        <a href="audit_logs.php" class="action-btn">
            <div class="action-icon blue"><i class="fa-solid fa-clipboard-list"></i></div>
            <div>
                <div class="action-text">View Audit Logs</div>
                <div class="action-sub">Full activity history</div>
            </div>
        </a>
        <a href="logs.php" class="action-btn">
            <div class="action-icon brown"><i class="fa-solid fa-right-to-bracket"></i></div>
            <div>
                <div class="action-text">Trip Logs</div>
                <div class="action-sub">View shuttle trip records</div>
            </div>
        </a>
    </div>

    <!-- ====== CHARTS ====== -->
    <div class="section-header"><i class="fa-solid fa-chart-line" style="margin-right: 10px; color: #C8AA6E;"></i> Statistics Overview</div>
    <div class="charts-grid">
        <!-- Login Activity (Line) -->
        <div class="chart-card chart-card-wide">
            <div class="chart-card-header">
                <h3><i class="fa-solid fa-chart-area"></i> Login Activity <span class="chart-subtitle">Last 7 Days</span></h3>
            </div>
            <div class="chart-container">
                <canvas id="loginActivityChart"></canvas>
            </div>
        </div>

        <!-- Action Breakdown (Doughnut) -->
        <div class="chart-card">
            <div class="chart-card-header">
                <h3><i class="fa-solid fa-chart-pie"></i> Action Breakdown</h3>
            </div>
            <div class="chart-container chart-container-square">
                <canvas id="actionBreakdownChart"></canvas>
            </div>
        </div>

        <!-- User Registrations (Bar) -->
        <div class="chart-card">
            <div class="chart-card-header">
                <h3><i class="fa-solid fa-chart-bar"></i> User Registrations</h3>
            </div>
            <div class="chart-container chart-container-square">
                <canvas id="userRegChart"></canvas>
            </div>
        </div>
    </div>

    <!-- ====== RECENT ACTIVITY + USER LIST ====== -->
    <div class="section-header"><i class="fa-solid fa-clock-rotate-left" style="margin-right: 10px; color: #C8AA6E;"></i> Recent Activity & Users</div>
    <div class="two-col-grid">
        <!-- Recent Activity -->
        <div class="activity-card">
            <div class="activity-card-header">
                <h3><i class="fa-solid fa-timeline"></i> Recent Activity</h3>
                <a href="audit_logs.php" class="view-all-link">View All &rarr;</a>
            </div>
            <table class="activity-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($recent_logs && $recent_logs->num_rows > 0):
                        while ($log = $recent_logs->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo date('M d, h:i A', strtotime($log['created_at'])); ?></td>
                            <td><strong><?php echo htmlspecialchars($log['username']); ?></strong></td>
                            <td>
                                <?php
                                $icons = ['login'=>'fa-right-to-bracket','logout'=>'fa-right-from-bracket','create'=>'fa-plus','update'=>'fa-pen','delete'=>'fa-trash'];
                                $icon = $icons[$log['action']] ?? 'fa-circle-info';
                                ?>
                                <span class="action-badge <?php echo htmlspecialchars($log['action']); ?>">
                                    <i class="fa-solid <?php echo $icon; ?>"></i>
                                    <?php echo ucfirst(htmlspecialchars($log['action'])); ?>
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars(substr($log['description'], 0, 50)); ?><?php echo strlen($log['description']) > 50 ? '...' : ''; ?></td>
                        </tr>
                    <?php endwhile; else: ?>
                        <tr><td colspan="4" style="text-align:center; padding: 40px; color: #ccc;">No activity yet</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <!-- ADDED: VIEW ALL BUTTON -->
            <div class="view-all-btn-container">
                <a href="audit_logs.php" class="view-all-btn">
                    <i class="fa-solid fa-list-ul"></i> View All Activities
                </a>
            </div>
        </div>

        <!-- Registered Users -->
        <div class="activity-card">
            <div class="activity-card-header">
                <h3><i class="fa-solid fa-users-gear"></i> Registered Users</h3>
                <a href="manage.php" class="view-all-link">Manage &rarr;</a>
            </div>
            <ul class="user-list">
                <?php if ($all_users && $all_users->num_rows > 0):
                    $all_users->data_seek(0);
                    while ($u = $all_users->fetch_assoc()): ?>
                    <li>
                        <div class="user-meta">
                            <div class="user-avatar-sm"><?php echo strtoupper(substr($u['username'], 0, 2)); ?></div>
                            <div>
                                <div class="user-name"><?php echo htmlspecialchars($u['username']); ?></div>
                                <div class="user-email"><?php echo !empty($u['email']) ? htmlspecialchars($u['email']) : 'No email'; ?></div>
                            </div>
                        </div>
                        <span class="user-role-badge <?php echo ($u['username'] === 'superadmin') ? 'superadmin' : ''; ?>">
                            <?php echo ($u['username'] === 'superadmin') ? 'Super Admin' : 'Admin'; ?>
                        </span>
                    </li>
                <?php endwhile; else: ?>
                    <li style="text-align:center; padding: 40px; color: #ccc;">No users found</li>
                <?php endif; ?>
            </ul>
            <!-- ADDED: VIEW ALL BUTTON FOR USERS -->
            <div class="view-all-btn-container">
                <a href="manage.php" class="view-all-btn">
                    <i class="fa-solid fa-users"></i> View All Users
                </a>
            </div>
        </div>
    </div>

</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // --- SHARED CHART DEFAULTS ---
    Chart.defaults.font.family = "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif";
    Chart.defaults.color = '#666';
    Chart.defaults.plugins.tooltip.backgroundColor = '#1A2D28';
    Chart.defaults.plugins.tooltip.titleFont = { weight: 'bold', size: 13 };
    Chart.defaults.plugins.tooltip.bodyFont = { size: 12 };
    Chart.defaults.plugins.tooltip.padding = 12;
    Chart.defaults.plugins.tooltip.cornerRadius = 10;
    Chart.defaults.plugins.tooltip.displayColors = true;

    // --- CHART 1: Login Activity (Line) ---
    const loginLabels = <?php echo json_encode($login_chart_labels); ?>;
    const loginData = <?php echo json_encode($login_chart_data); ?>;

    new Chart(document.getElementById('loginActivityChart'), {
        type: 'line',
        data: {
            labels: loginLabels.length ? loginLabels : ['No data'],
            datasets: [{
                label: 'Logins',
                data: loginData,
                borderColor: '#2F4F2F',
                backgroundColor: 'rgba(47, 79, 47, 0.08)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#2F4F2F',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 5,
                pointHoverRadius: 8,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: { usePointStyle: true, pointStyle: 'circle', padding: 20, font: { weight: '600' } }
                }
            },
            scales: {
                y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.04)' }, ticks: { font: { weight: '600' }, stepSize: 1 } },
                x: { grid: { display: false }, ticks: { font: { weight: '600' } } }
            }
        }
    });

    // --- CHART 2: Action Breakdown (Doughnut) ---
    const actionLabels = <?php echo json_encode($action_labels); ?>;
    const actionCounts = <?php echo json_encode($action_counts); ?>;
    const actionColors = ['#2F4F2F', '#C8AA6E', '#1565C0', '#7B1FA2', '#c62828'];
    const actionHoverColors = ['#1A2D28', '#B8963E', '#0D47A1', '#4A148C', '#b71c1c'];

    new Chart(document.getElementById('actionBreakdownChart'), {
        type: 'doughnut',
        data: {
            labels: actionLabels.length ? actionLabels : ['No data'],
            datasets: [{
                data: actionCounts.length ? actionCounts : [1],
                backgroundColor: actionCounts.length ? actionColors.slice(0, actionCounts.length) : ['#ddd'],
                hoverBackgroundColor: actionCounts.length ? actionHoverColors.slice(0, actionCounts.length) : ['#ccc'],
                borderWidth: 3,
                borderColor: '#ffffff',
                hoverBorderColor: '#ffffff',
                hoverOffset: 8,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '62%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { usePointStyle: true, pointStyle: 'circle', padding: 18, font: { size: 13, weight: '600' } }
                }
            }
        }
    });

    // --- CHART 3: User Registrations (Bar) ---
    const regLabels = <?php echo json_encode($reg_labels); ?>;
    const regData = <?php echo json_encode($reg_data); ?>;

    new Chart(document.getElementById('userRegChart'), {
        type: 'bar',
        data: {
            labels: regLabels.length ? regLabels : ['No data'],
            datasets: [{
                label: 'New Users',
                data: regData.length ? regData : [0],
                backgroundColor: 'rgba(200, 170, 110, 0.85)',
                hoverBackgroundColor: '#C8AA6E',
                borderRadius: 8,
                borderSkipped: false,
                barPercentage: 0.6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { usePointStyle: true, pointStyle: 'circle', padding: 18, font: { size: 13, weight: '600' } }
                }
            },
            scales: {
                y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.04)' }, ticks: { font: { weight: '600' }, stepSize: 1 } },
                x: { grid: { display: false }, ticks: { font: { weight: '600', size: 13 } } }
            }
        }
    });
</script>

</body>
</html>