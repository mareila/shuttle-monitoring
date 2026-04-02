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
$where_clause = " WHERE 1=1 ";
if ($search) {
    $where_clause .= " AND (e.employee_name LIKE '%$search%' OR e.department LIKE '%$search%' OR s.trip_type LIKE '%$search%' OR s.driver_name LIKE '%$search%' OR s.guard_name LIKE '%$search%') ";
}

// --- PAGINATION ---
$limit = 20;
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

            .main-content {
                margin-left: 0;
                padding: 0;
            }

            nav,
            .header-actions,
            .search-bar,
            .pagination,
            .delete-btn,
            .sidebar,
            .no-print {
                display: none !important;
            }

            .log-table {
                border-spacing: 0;
                border: 1px solid #eee;
                margin-top: 30px;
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
    </style>
</head>

<body>
    <?php include '../includes/sidebar.php'; ?>

    <div class="main-content">
        <!-- Print Top Header -->
        <div class="print-header">
            <h2 style="margin-bottom: 5px;">Shuttle Monitoring System</h2>
            <p style="margin-top: 0; color: #555;">Detailed Trip Logs Report</p>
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
                <button onclick="window.print()" class="btn-action btn-print"><i class="fa-solid fa-print"></i> Print Report</button>
            </div>
        </div>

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

    <!-- ADDED: The Javascript logic to make the custom modal work -->
    <script>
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