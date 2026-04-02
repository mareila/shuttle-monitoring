<?php
include 'auth_check.php';
include '../db.php';

// --- HANDLE DELETION ---
if (isset($_GET['delete_entry'])) {
    $id = (int)$_GET['delete_entry'];
    if ($conn->query("DELETE FROM trip_entries WHERE id=$id")) {
        $_SESSION['message'] = "Entry deleted.";
        $_SESSION['is_error'] = false;
    }
    header("Location: logs.php");
    exit();
}

// --- SEARCH & FILTER LOGIC ---
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$report_type = isset($_GET['report_type']) ? $_GET['report_type'] : '';
$start_date = isset($_GET['start_date']) ? mysqli_real_escape_string($conn, $_GET['start_date']) : '';

$where_clause = " WHERE 1=1 ";
if ($search) {
    $where_clause .= " AND (e.employee_name LIKE '%$search%' OR e.department LIKE '%$search%' OR s.trip_type LIKE '%$search%' OR s.driver_name LIKE '%$search%' OR s.guard_name LIKE '%$search%') ";
}

$is_filtered = false;
$filter_msg = "";

if ($report_type === 'specific' && !empty($start_date)) {
    $where_clause .= " AND DATE(e.created_at) = '$start_date' ";
    $is_filtered = true;
    $filter_msg = "Showing logs for exactly: " . date('M d, Y', strtotime($start_date));
} elseif ($report_type === '15days' && !empty($start_date)) {
    $end_date = date('Y-m-d', strtotime($start_date . ' + 14 days'));
    $where_clause .= " AND DATE(e.created_at) BETWEEN '$start_date' AND '$end_date' ";
    $is_filtered = true;
    $filter_msg = "Showing 15-Day Report from " . date('M d, Y', strtotime($start_date)) . " to " . date('M d, Y', strtotime($end_date));
}

// --- PAGINATION ---
$limit = $is_filtered ? 500 : 20;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$total_sql = "SELECT COUNT(*) as count FROM trip_entries e JOIN trip_sessions s ON e.trip_session_id = s.id $where_clause";
$total_result = $conn->query($total_sql);
$total_records = $total_result->fetch_assoc()['count'];
$total_pages = ceil($total_records / $limit);

$sql = "SELECT e.*, s.trip_type, s.trip_time, s.driver_name, s.plate_number, s.guard_name, s.guard_sig 
        FROM trip_entries e 
        JOIN trip_sessions s ON e.trip_session_id = s.id 
        $where_clause 
        ORDER BY e.created_at DESC 
        LIMIT $offset, $limit";
$entries = $conn->query($sql);

// Message Handling
$session_message = '';
$session_is_error = false;
if (isset($_SESSION['message'])) {
    $session_message = $_SESSION['message'];
    $session_is_error = $_SESSION['is_error'];
    unset($_SESSION['message']);
    unset($_SESSION['is_error']);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Trip Logs - Shuttle Monitoring</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Lato:wght@400;700&display=swap" rel="stylesheet">

    <!-- ADDED: SweetAlert2 Library for beautiful popups -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f8f2da;
            color: #2F4F2F;
            margin: 0;
        }

        .main-content {
            margin-left: 280px;
            padding: 50px 60px;
            min-height: 100vh;
            transition: 0.3s;
        }

        /* --- HEADER --- */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .page-header h1 {
            font-weight: 800;
            font-size: 3rem;
            margin: 0;
        }

        .header-actions {
            display: flex;
            gap: 15px;
        }

        .search-bar {
            display: flex;
            gap: 10px;
            background: #fff;
            padding: 10px;
            border-radius: 50px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .search-bar input {
            border: none;
            padding: 10px 20px;
            width: 300px;
            outline: none;
            border-radius: 50px;
        }

        .btn-action {
            padding: 12px 24px;
            border-radius: 50px;
            border: none;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 1px;
        }

        .btn-search {
            background: #2F4F2F;
            color: #C8AA6E;
        }

        .btn-print {
            background: #C8AA6E;
            color: #fff;
            box-shadow: 0 4px 15px rgba(200, 170, 110, 0.3);
        }

        .btn-print:hover {
            background: #b5985d;
            transform: translateY(-2px);
        }

        /* --- TABLE --- */
        .log-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 10px;
        }

        .log-table th {
            text-align: left;
            padding: 15px 20px;
            color: #888;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 1px;
        }

        .log-table tr {
            background: #fff;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
            border-radius: 12px;
        }

        .log-table td {
            padding: 20px;
            font-size: 0.9rem;
        }

        .log-table td:first-child {
            border-radius: 12px 0 0 12px;
            border-left: 4px solid #C8AA6E;
        }

        .log-table td:last-child {
            border-radius: 0 12px 12px 0;
        }

        .badge {
            padding: 4px 10px;
            border-radius: 50px;
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
        }

        .badge-incoming {
            background: #e8f5e9;
            color: #2e7d32;
        }

        .badge-outgoing {
            background: #fff3e0;
            color: #e65100;
        }

        .badge-special {
            background: #f3e5f5;
            color: #7b1fa2;
        }

        .sig-cell img {
            max-height: 40px;
            filter: contrast(1.2);
        }

        .delete-btn {
            color: #ccc;
            transition: 0.3s;
            cursor: pointer;
        }

        .delete-btn:hover {
            color: #e74c3c;
            transform: scale(1.2);
        }

        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 40px;
        }

        .pagination a {
            padding: 10px 18px;
            background: #fff;
            border-radius: 8px;
            text-decoration: none;
            color: #2F4F2F;
            font-weight: 700;
            transition: 0.3s;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .pagination a.active {
            background: #2F4F2F;
            color: #C8AA6E;
        }

         /* --- PRINT STYLES --- */
        @media print {
            body {
                background: #fff;
                color: #000;
            }

            /* HIDE SIDEBAR, TOGGLE, AND OTHER UI ELEMENTS */
            .sidebar-container,
            .mobile-nav-toggle,
            nav,
            .header-actions,
            .search-bar,
            .pagination,
            .delete-btn,
            .no-print {
                display: none !important;
            }

            /* ENSURE MAIN CONTENT USES FULL WIDTH */
            .main-content {
                margin-left: 0 !important;
                padding: 0 !important;
            }

            .log-table {
                border-spacing: 0;
                border: 1px solid #eee;
                margin-top: 30px;
                width: 100%;
            }

            .log-table tr {
                box-shadow: none;
                border-bottom: 1px solid #eee;
            }

            .log-table td,
            .log-table th {
                border: 1px solid #eee;
                padding: 10px;
                border-radius: 0 !important;
            }

            .print-header {
                display: block !important;
                text-align: center;
                margin-bottom: 40px;
            }

            .sig-cell img {
                filter: none;
            }
        }

        .print-header {
            display: none;
        }

        /* --- REPORT MODAL --- */
        .report-modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(4px);
        }

        .report-modal-content {
            background-color: #fff;
            padding: 30px;
            border-radius: 12px;
            width: 400px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            border-top: 5px solid #2F4F2F;
            animation: slideDown 0.3s ease-out;
        }

        @keyframes slideDown {
            from { transform: translateY(-20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .report-modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .report-modal-header h3 {
            margin: 0;
            color: #2F4F2F;
            font-size: 1.2rem;
        }

        .close-modal {
            background: none;
            border: none;
            font-size: 1.5rem;
            color: #888;
            cursor: pointer;
            transition: 0.3s;
        }

        .close-modal:hover { color: #e74c3c; }

        .report-group {
            margin-bottom: 20px;
        }

        .report-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            font-size: 0.9rem;
            color: #444;
        }

        .radio-options {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }

        .radio-options label {
            font-weight: normal;
            display: flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
        }

        .report-input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-sizing: border-box;
            font-family: inherit;
        }

        .btn-generate {
            width: 100%;
            padding: 14px;
            background: #2F4F2F;
            color: #C8AA6E;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: 0.3s;
        }

        .btn-generate:hover { background: #1f351f; }

        .active-filter-badge {
            position: fixed;
            top: 40px;
            left: 50%;
            transform: translateX(-50%);
            background: #fff;
            color: #2F4F2F;
            border-left: 6px solid #2ecc71;
            padding: 16px 36px;
            border-radius: 14px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.2);
            font-size: 1rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 15px;
            z-index: 9999;
            animation: toastSlide 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            transition: opacity 0.5s ease;
        }

        @keyframes toastSlide {
            from { opacity: 0; top: -80px; }
            to { opacity: 1; top: 40px; }
        }
    </style>
</head>

<body>
    <?php include '../includes/sidebar.php'; ?>

   <div class="main-content">
        <div class="print-header">
            <img src="../assets/css/logo.png" alt="John Hay Hotels Logo" style="max-width: 200px; height: auto; margin-bottom: 15px;">
            <h2 style="margin-bottom: 5px;">Shuttle Service Monitoring of Trips</h2>
            <?php if ($is_filtered): ?>
                <p style="font-size: 1.1rem; color: #555; margin-top: 5px; font-weight: bold;"><?php echo $filter_msg; ?></p>
            <?php endif; ?>
            <hr style="border: 1px solid #eee; margin: 20px 0;">
        </div>
        <div class="page-header no-print">
            <div>
                <h1>Trip Logs</h1>
                <p style="color: #888;"><i class="fa-solid fa-list-ul"></i> Comprehensive Record of Shuttle Transactions</p>
            </div>
            <div class="header-actions">
                <form class="search-bar" method="GET">
                    <input type="text" name="search" placeholder="Search logs..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn-action btn-search"><i class="fa-solid fa-magnifying-glass"></i></button>
                </form>
                <button type="button" onclick="openReportModal()" class="btn-action" style="background:#fff; color:#2F4F2F; border:1px solid #ddd;"><i class="fa-solid fa-filter"></i> Filter</button>
                <button onclick="window.print()" class="btn-action btn-print"><i class="fa-solid fa-print"></i> Print</button>
            </div>
        </div>

        <?php if ($is_filtered): ?>
            <div id="filter-toast" class="active-filter-badge no-print">
                <i class="fa-solid fa-check-circle"></i> <?php echo $filter_msg; ?>
            </div>
        <?php endif; ?>

        <table class="log-table">
            <thead>
                <tr>
                    <th>Date & Time</th>
                    <th>Employee / Dept</th>
                    <th>Trip Details</th>
                    <th>Driver & Plate</th>
                    <th>Guard on Duty</th>
                    <th>Signature</th>
                    <th class="no-print"></th>
                </tr>
            </thead>
            <tbody>
                <?php if ($entries && $entries->num_rows > 0): ?>
                    <?php while ($row = $entries->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <strong><?php echo date('M d, Y', strtotime($row['created_at'])); ?></strong><br>
                                <small style="color: #888;"><?php echo date('h:i A', strtotime($row['created_at'])); ?></small>
                            </td>
                            <td>
                                <strong style="color: #2F4F2F;"><?php echo htmlspecialchars($row['employee_name']); ?></strong><br>
                                <span style="font-size: 0.75rem; color: #C8AA6E; font-weight: 700;"><?php echo htmlspecialchars($row['department']); ?></span>
                            </td>
                            <td>
                                <span class="badge badge-<?php echo strtolower($row['trip_type']); ?>"><?php echo $row['trip_type']; ?></span><br>
                                <small style="color: #888;">Sched: <?php echo htmlspecialchars($row['trip_time']); ?></small>
                            </td>
                            <td>
                                <strong><?php echo htmlspecialchars($row['driver_name']); ?></strong><br>
                                <small><?php echo htmlspecialchars($row['plate_number']); ?></small>
                            </td>
                            <td>
                                <strong><?php echo htmlspecialchars($row['guard_name']); ?></strong>
                            </td>
                            <td class="sig-cell">
                                <?php if ($row['guard_sig']): ?>
                                    <img src="../assets/signatures/<?php echo $row['guard_sig']; ?>" alt="Sig">
                                <?php else: ?>
                                    <small style="color:#ccc; font-style:italic;">No signature</small>
                                <?php endif; ?>
                            </td>
                            <td class="no-print" style="text-align: center;">
                                <!-- FIXED: Changed onclick to trigger the custom SweetAlert function -->
                                <a href="?delete_entry=<?php echo $row['id']; ?>" class="delete-btn" onclick="confirmDelete(event, this.href)"><i class="fa-solid fa-trash-can"></i></a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align: center; color: #ccc; padding: 50px;">No trip records found matching your search.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <?php if ($total_pages > 1): ?>
            <div class="pagination no-print">
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>" class="<?php echo ($page == $i) ? 'active' : ''; ?>"><?php echo $i; ?></a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- REPORT FILTER MODAL -->
    <div id="reportModal" class="report-modal no-print">
        <div class="report-modal-content">
            <div class="report-modal-header">
                <h3><i class="fa-solid fa-filter"></i> Filter Report</h3>
                <button class="close-modal" onclick="closeReportModal()">&times;</button>
            </div>
            <form method="GET" action="logs.php">
                <div class="radio-options">
                    <label>
                        <input type="radio" name="report_type" value="specific" checked onchange="updateDateLabel()"> Specific Date
                    </label>
                    <label>
                        <input type="radio" name="report_type" value="15days" onchange="updateDateLabel()"> 15 Days Range
                    </label>
                </div>
                <div class="report-group">
                    <label id="dateLabel">Select Date</label>
                    <input type="date" name="start_date" class="report-input" required>
                </div>
                <button type="submit" class="btn-generate"><i class="fa-solid fa-bolt"></i> Apply Filter</button>
            </form>
        </div>
    </div>

    <!-- ADDED: The Javascript logic to make the custom modal work -->
    <script>
        // --- AUTO HIDE FILTER TOAST ---
        const filterToast = document.getElementById('filter-toast');
        if (filterToast) {
            setTimeout(() => {
                filterToast.style.opacity = '0';
                setTimeout(() => filterToast.remove(), 500); 
            }, 5000);
        }

        // --- REPORT FILTER MODAL LOGIC ---
        function openReportModal() {
            document.getElementById('reportModal').style.display = 'flex';
        }

        function closeReportModal() {
            document.getElementById('reportModal').style.display = 'none';
        }

        function updateDateLabel() {
            const types = document.getElementsByName('report_type');
            let selectedType = 'specific';
            for (const radio of types) {
                if (radio.checked) selectedType = radio.value;
            }
            document.getElementById('dateLabel').textContent = selectedType === '15days' ? 'Select Start Date' : 'Select Date';
        }

        // Close modal if user clicks outside of it
        window.onclick = function(event) {
            const modal = document.getElementById('reportModal');
            if (event.target == modal) {
                closeReportModal();
            }
        }

        function confirmDelete(event, url) {
            // Prevent the link from firing right away
            event.preventDefault();

            // Trigger the beautiful SweetAlert modal
            Swal.fire({
                title: 'Delete this record permanently?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e74c3c', // Matches your existing red hover color
                cancelButtonColor: '#2F4F2F', // Matches your dark green theme color
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    // If the user clicks "Yes", redirect to the delete URL
                    window.location.href = url;
                }
            });
        }
    </script>
</body>

</html>