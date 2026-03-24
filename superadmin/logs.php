<?php

include 'auth_check.php';
include '../db.php';

// --- HANDLE EDIT SUBMISSION ---
$edit_message = '';
$edit_error = false;
if (isset($_POST['update_trip'])) {
    $id = (int)$_POST['trip_id'];
    $trip_date = mysqli_real_escape_string($conn, $_POST['trip_date']);
    $trip_type = mysqli_real_escape_string($conn, $_POST['trip_type']);
    $driver_id = (int)$_POST['driver_id'];
    $vehicle_id = (int)$_POST['vehicle_id'];
    $gw_pax = (int)$_POST['gw_pax'];
    $fw_pax = (int)$_POST['fw_pax'];
    $arrival_time = mysqli_real_escape_string($conn, $_POST['arrival_time']);
    $guard_id = (int)$_POST['guard_id'];

    $sql = "UPDATE trips SET trip_date='$trip_date', trip_type='$trip_type', driver_id=$driver_id, vehicle_id=$vehicle_id, gw_pax=$gw_pax, fw_pax=$fw_pax, arrival_time='$arrival_time', guard_id=$guard_id WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        $edit_message = 'Trip updated successfully!';
    } else {
        $edit_message = 'Error updating trip: ' . $conn->error;
        $edit_error = true;
    }
}

// --- HANDLE DELETE TRIP ---
if (isset($_GET['delete_trip'])) {
    $id = (int)$_GET['delete_trip'];
    if ($conn->query("DELETE FROM trips WHERE id=$id")) {
        $edit_message = 'Trip deleted successfully!';
    } else {
        $edit_message = 'Error deleting trip: ' . $conn->error;
        $edit_error = true;
    }
}

// --- FETCH DROPDOWNS ---
$drivers = $conn->query("SELECT * FROM drivers ORDER BY name ASC");
$vehicles = $conn->query("SELECT * FROM vehicles ORDER BY plate_number ASC");
$guards = $conn->query("SELECT * FROM guards ORDER BY name ASC");

// --- SEARCH LOGIC ---
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$where_clause = "";
$searched_guard_name = "";
$searched_guard_sig = "";

if ($search) {
    $where_clause = " WHERE (d.name LIKE '%$search%' OR v.plate_number LIKE '%$search%' OR t.trip_date LIKE '%$search%' OR t.trip_type LIKE '%$search%') ";

    // Check if searching for a specific guard to show their signature on print
    $guard_check = $conn->query("SELECT name, signature_file FROM guards WHERE name LIKE '%$search%' LIMIT 1");
    if ($guard_check && $guard_check->num_rows > 0) {
        $g_data = $guard_check->fetch_assoc();
        $searched_guard_name = $g_data['name'];
        $searched_guard_sig = $g_data['signature_file'];
    }
}

// --- PAGINATION LOGIC ---
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1)
    $page = 1;
$offset = ($page - 1) * $limit;

$total_sql = "SELECT COUNT(*) as count FROM trips t 
              LEFT JOIN drivers d ON t.driver_id = d.id 
              LEFT JOIN vehicles v ON t.vehicle_id = v.id " . $where_clause;
$total_result = $conn->query($total_sql);
$total_row = $total_result->fetch_assoc();
$total_records = $total_row['count'];
$total_pages = ceil($total_records / $limit);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Trip Logs - John Hay Hotels</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Lato:wght@400;700&display=swap" rel="stylesheet">

    <style>
        /* --- PROFESSIONAL LOGS THEME --- */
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
        }

        .page-header-left h1 {
            font-weight: 800;
            color: #2F4F2F;
            font-size: 3rem;
            margin: 0;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.05);
        }

        .page-header-left p {
            margin: 6px 0 0;
            color: #888;
            font-size: 0.95rem;
        }

        .header-actions {
            display: flex;
            gap: 12px;
        }

        .print-btn {
            background-color: #2F4F2F;
            color: #C8AA6E;
            border: none;
            padding: 14px 28px;
            border-radius: 50px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1.5px;
            box-shadow: 0 4px 15px rgba(47, 79, 47, 0.2);
        }

        .print-btn:hover {
            background-color: #1A2D28;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(47, 79, 47, 0.3);
            color: #fff;
        }

        /* --- SEARCH BAR --- */
        .search-container {
            position: relative;
            display: flex;
            align-items: center;
        }

        .search-input {
            padding: 14px 20px 14px 45px;
            border-radius: 50px;
            border: 1.5px solid #e8e0cc;
            background: #fff;
            color: #2F4F2F;
            font-size: 0.9rem;
            width: 280px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
        }

        .search-input:focus {
            outline: none;
            border-color: #C8AA6E;
            box-shadow: 0 8px 25px rgba(200, 170, 110, 0.15);
            width: 320px;
        }

        .search-icon {
            position: absolute;
            left: 18px;
            color: #C8AA6E;
            font-size: 1rem;
        }

        .search-btn {
            background: #C8AA6E;
            color: #1A2D28;
            border: none;
            padding: 14px 25px;
            border-radius: 50px;
            font-weight: 700;
            margin-left: -40px;
            cursor: pointer;
            transition: 0.3s;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 1px;
            z-index: 5;
        }

        .search-btn:hover {
            background: #1A2D28;
            color: #C8AA6E;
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
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #2F4F2F, #C8AA6E);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            table-layout: fixed;
            /* This forces columns to stay narrow */
        }

        thead {
            background: linear-gradient(135deg, #2F4F2F 0%, #1A2D28 100%);
            color: #FFFFFF;
        }

        th {
            padding: 14px 10px;
            /* Reduced padding */
            text-transform: uppercase;
            font-size: 0.72rem;
            /* Slightly smaller font */
            letter-spacing: 1px;
            font-weight: 700;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .col-actions {
            width: 90px;
            /* Reduced width */
            white-space: nowrap;
            text-align: center;
        }

        .action-btns {
            display: flex;
            gap: 6px;
            /* Reduced gap */
            align-items: center;
            justify-content: center;
        }

        td {
            padding: 12px 10px;
            border-bottom: 1px solid #f5f0e0;
            color: #555;
            font-size: 0.85rem;
            /* Remove or comment out these lines: */
            /* overflow: hidden; */
            /* text-overflow: ellipsis; */
        }

        /* Zebra Striping */
        tbody tr:nth-child(even) {
            background-color: #fdfbf4;
        }

        /* Row Hover */
        tbody tr {
            transition: all 0.2s ease;
        }

        tbody tr:hover {
            background-color: #f5f0e0;
        }

        /* Bold date column */
        td:first-child {
            font-weight: 700;
            color: #2F4F2F;
        }

        /* --- BADGES --- */
        .badge {
            padding: 3px 6px;
            border-radius: 50px;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            white-space: nowrap;
            /* Add this to prevent the badge from breaking weirdly */
        }

        .badge-in {
            background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
            color: #2e7d32;
        }

        .badge-out {
            background: linear-gradient(135deg, #fff3e0, #ffe0b2);
            color: #e65100;
        }

        .badge-special {
            background: linear-gradient(135deg, #f3e5f5, #e1bee7);
            color: #7b1fa2;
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

        /* --- NO RECORDS STATE --- */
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

        /* --- EDIT BUTTON --- */
        .edit-btn {
            background: linear-gradient(135deg, #2F4F2F, #1A2D28);
            color: #C8AA6E;
            border: none;
            padding: 8px 16px;
            border-radius: 50px;
            font-size: 0.78rem;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.3s ease;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .edit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(47, 79, 47, 0.3);
            color: #fff;
        }

        .delete-btn-log {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 50px;
            font-size: 0.78rem;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.3s ease;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            white-space: nowrap;
            margin-left: 5px;
            text-decoration: none;
        }

        .delete-btn-log:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(231, 76, 60, 0.3);
            color: #fff;
        }

        /* --- EDIT MODAL --- */
        .edit-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(26, 45, 40, 0.6);
            backdrop-filter: blur(8px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 2000;
        }

        .edit-overlay.active {
            display: flex;
            animation: modalFadeIn 0.3s ease;
        }

        @keyframes modalFadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .edit-modal {
            background: #fff;
            width: 90%;
            max-width: 600px;
            border-radius: 20px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.3);
            position: relative;
            animation: modalSlideUp 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            overflow: hidden;
        }

        @keyframes modalSlideUp {
            from {
                transform: translateY(40px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .edit-modal::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #2F4F2F, #C8AA6E);
        }

        .edit-modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 28px 32px 0;
        }

        .edit-modal-header h2 {
            margin: 0;
            color: #2F4F2F;
            font-size: 1.5rem;
            font-weight: 800;
        }

        .close-edit-btn {
            background: #f8f2da;
            border: none;
            font-size: 1.2rem;
            color: #C8AA6E;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .close-edit-btn:hover {
            background: #C8AA6E;
            color: #fff;
            transform: rotate(90deg);
        }

        .edit-form {
            padding: 24px 32px 32px;
        }

        .edit-form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .edit-form-grid .full {
            grid-column: span 2;
        }

        .edit-form label {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: #888;
            font-weight: 700;
            display: block;
            margin-bottom: 6px;
        }

        .edit-form input,
        .edit-form select {
            width: 100%;
            padding: 12px 14px;
            border: 2px solid #eee;
            border-radius: 10px;
            font-size: 0.95rem;
            font-family: inherit;
            background: #fafafa;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }

        .edit-form input:focus,
        .edit-form select:focus {
            outline: none;
            border-color: #C8AA6E;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(200, 170, 110, 0.1);
        }

        .edit-save-btn {
            width: 100%;
            margin-top: 22px;
            padding: 15px;
            background: linear-gradient(135deg, #2F4F2F, #1A2D28);
            color: #C8AA6E;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(47, 79, 47, 0.2);
        }

        .edit-save-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(47, 79, 47, 0.3);
            color: #fff;
        }

        /* --- TOAST --- */
        .toast {
            position: fixed;
            top: 40px;
            left: 50%;
            transform: translateX(-50%);
            padding: 16px 36px;
            border-radius: 14px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.2);
            font-size: 1rem;
            font-weight: 700;
            z-index: 9999;
            border-left: 6px solid;
            animation: toastSlide 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        @keyframes toastSlide {
            from {
                top: -80px;
                opacity: 0;
            }

            to {
                top: 40px;
                opacity: 1;
            }
        }

        .toast.success {
            background: #fff;
            color: #2F4F2F;
            border-left-color: #2ecc71;
        }

        .toast.error {
            background: #fff;
            color: #c0392b;
            border-left-color: #e74c3c;
        }

        /* --- PRINT STYLES --- */
        .print-only-header {
            display: none;
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #2F4F2F;
            padding-bottom: 20px;
        }

        @media print {
            @page {
                size: landscape;
            }

            .sidebar-container,
            .print-btn,
            .pagination-container,
            nav,
            .sidebar-footer,
            .header-actions,
            .col-actions,
            .edit-overlay,
            .toast {
                display: none !important;
            }

            .main-content {
                margin-left: 0 !important;
                padding: 20px !important;
                width: 100% !important;
            }

            body {
                background-color: #fff !important;
            }

            .table-card {
                box-shadow: none !important;
                border: 1px solid #ccc;
                border-radius: 0;
            }

            .table-card::before {
                display: none;
            }

            .print-only-header {
                display: block !important;
            }

            thead {
                background: #2F4F2F !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            th {
                color: white !important;
            }

            h1 {
                font-size: 1.8rem !important;
            }
        }

        /* --- PRINT SIGNATURE SECTION --- */
        .print-signature-section {
            display: none;
            margin-top: 50px;
            justify-content: flex-end;
            padding-right: 50px;
        }

        @media print {
            .print-signature-section {
                display: flex !important;
            }
        }

        .signature-box {
            text-align: center;
            width: 250px;
        }

        .signature-img {
            max-height: 80px;
            display: block;
            margin: 0 auto 10px;
            border-bottom: 2px solid #2F4F2F;
            padding-bottom: 5px;
        }

        .signature-label {
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.9rem;
            color: #2F4F2F;
        }

        .signature-sub {
            font-size: 0.75rem;
            color: #666;
        }

        /* --- RESPONSIVE --- */
        @media (max-width: 1024px) {
            .main-content {
                padding: 30px;
            }
        }

        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
                padding: 80px 20px 20px 20px;
            }

            .page-header {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
                width: 100%;
            }

            .header-actions {
                flex-direction: column;
                width: 100%;
                align-items: stretch;
            }

            .search-container {
                width: 100%;
            }

            .search-input {
                width: 100%;
                box-sizing: border-box;
            }

            .search-input:focus {
                width: 100%;
            }

            .print-btn {
                justify-content: center;
                width: 100%;
            }

            h1 {
                font-size: 2rem !important;
            }

            table {
                min-width: 800px;
                font-size: 0.85rem;
            }

            th,
            td {
                padding: 12px 14px;
            }

            .pagination-container {
                flex-direction: column;
                gap: 12px;
            }

            .edit-form-grid {
                grid-template-columns: 1fr;
            }

            .edit-form-grid .full {
                grid-column: span 1;
            }

            .edit-modal {
                width: 95%;
            }
        }
    </style>
</head>

<body>

    <?php include '../includes/sidebar.php'; ?>

    <?php if ($edit_message): ?>
        <div class="toast <?php echo $edit_error ? 'error' : 'success'; ?>" id="editToast"><?php echo $edit_message; ?></div>
    <?php
    endif; ?>

    <div class="main-content">

        <div class="print-only-header">
            <img src="../assets/css/logo.png" alt="John Hay Hotels Logo" style="max-width: 200px; height: auto; margin-bottom: 15px;">
            <!-- <h2 style="margin:0; color:#2F4F2F;">JOHN HAY HOTELS</h2> -->
            <h3 style="margin:5px 0; font-weight:normal;">SHUTTLE SERVICE MONITORING OF TRIPS</h3>
            <!--  <p style="font-size:0.9rem; color:#666;">Report Generated on: <?php echo date("F d, Y - h:i A"); ?></p> -->
        </div>

        <div class="page-header">
            <div class="page-header-left">
                <h1>Trip Logs</h1>
                <p><i class="fa-regular fa-calendar"></i>&nbsp; <?php echo date("l, F d, Y"); ?></p>
            </div>
            <div class="header-actions">
                <!-- Search Form -->
                <form action="" method="GET" class="search-container">
                    <i class="fa-solid fa-magnifying-glass search-icon"></i>
                    <input type="text" name="search" class="search-input" placeholder="Search driver, plate, or date..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="search-btn">Search</button>
                </form>

                <button onclick="window.print()" class="print-btn">
                    <i class="fa fa-print"></i> Print Report
                </button>
            </div>
        </div>


        <div class="table-card">
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Driver</th>
                            <th>Plate No.</th>
                            <th>GW Pax</th>
                            <th>FW Pax</th>
                            <th>Arrival</th>
                            <th>Guard</th>
                            <th>Signature</th>
                            <th class="col-actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT t.*, d.name as dname, v.plate_number, g.name as gname, g.signature_file 
                        FROM trips t 
                        LEFT JOIN drivers d ON t.driver_id = d.id 
                        LEFT JOIN vehicles v ON t.vehicle_id = v.id 
                        LEFT JOIN guards g ON t.guard_id = g.id
                        $where_clause
                        ORDER BY t.created_at DESC 
                        LIMIT $limit OFFSET $offset";

                        $res = $conn->query($sql);

                        if ($res->num_rows > 0) {
                            while ($row = $res->fetch_assoc()) {
                                $badgeClass = '';
                                $badgeIcon = '';
                                if ($row['trip_type'] == 'Incoming') {
                                    $badgeClass = 'badge-in';
                                    $badgeIcon = '<i class="fa-solid fa-arrow-down"></i>';
                                } elseif ($row['trip_type'] == 'Outgoing') {
                                    $badgeClass = 'badge-out';
                                    $badgeIcon = '<i class="fa-solid fa-arrow-up"></i>';
                                } else {
                                    $badgeClass = 'badge-special';
                                    $badgeIcon = '<i class="fa-solid fa-star"></i>';
                                }

                                $sigDisplay = '';
                                if (!empty($row['signature_file']) && file_exists('../assets/signatures/' . $row['signature_file'])) {
                                    $sigDisplay = "<img src='../assets/signatures/{$row['signature_file']}' style='max-height: 40px; border-radius: 4px;' alt='Sig'>";
                                } else {
                                    $sigDisplay = "<span style='color: #aaa; font-size: 0.8rem; font-style: italic;'>No Signature</span>";
                                }

                                echo "<tr>
                <td>{$row['trip_date']}</td>
                <td><span class='badge $badgeClass'>$badgeIcon {$row['trip_type']}</span></td>
                <td>{$row['dname']}</td>
                <td>{$row['plate_number']}</td>
                <td>{$row['gw_pax']}</td>
                <td>{$row['fw_pax']}</td>
                <td>{$row['arrival_time']}</td>
                <td>{$row['gname']}</td>
                <td style='text-align: center;'>$sigDisplay</td>
                <td class='col-actions'>
                    <div class='action-btns'>
                        <button class='edit-btn' title='Edit Trip' onclick='openEditModal({$row['id']}, \"{$row['trip_date']}\", \"{$row['trip_type']}\", {$row['driver_id']}, {$row['vehicle_id']}, {$row['gw_pax']}, {$row['fw_pax']}, \"{$row['arrival_time']}\", {$row['guard_id']})'>
                            <i class='fa-solid fa-pen-to-square'></i>
                        </button>
                        <a href='#' class='delete-btn-log' title='Delete Trip' onclick='confirmTripDelete(event, {$row['id']})'>
                            <i class='fa-solid fa-trash'></i>
                        </a>
                    </div>
                </td>
            </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='9'>
                        <div class='empty-state'>
                            <i class='fa-solid fa-inbox'></i>
                            <p>No trip records found</p>
                        </div>
                    </td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
            <div class="pagination-container">
                <div class="records-info">
                    Showing <strong><?php echo min($offset + 1, $total_records); ?>–<?php echo min($offset + $limit, $total_records); ?></strong> of <strong><?php echo $total_records; ?></strong> records
                </div>
                <div class="pagination-nav">
                    <a href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>" class="page-link <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
                        <i class="fa-solid fa-chevron-left"></i> Previous
                    </a>
                    <div class="page-info">
                        <?php echo $page; ?> / <?php echo $total_pages; ?>
                    </div>
                    <a href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>" class="page-link <?php echo ($page >= $total_pages) ? 'disabled' : ''; ?>">
                        Next <i class="fa-solid fa-chevron-right"></i>
                    </a>
                </div>
            </div>
        <?php
        endif; ?>

    </div>

    <!-- Print Only Signature Area -->
    <div class="print-signature-section">
        <div class="signature-box">
            <p class="signature-sub" style="margin-bottom: 40px; text-align: left;">Prepared by:</p>
            <div id="print-sig-container">
                <?php if ($searched_guard_sig): ?>
                    <img src="../assets/signatures/<?php echo $searched_guard_sig; ?>" class="signature-img" id="print-signature-img">
                <?php
                else: ?>
                    <div style="height: 60px; border-bottom: 2px solid #2F4F2F; margin-bottom: 10px;"></div>
                <?php
                endif; ?>
            </div>
            <p class="signature-label" id="print-guard-name"><?php echo $searched_guard_name ? htmlspecialchars($searched_guard_name) : "Authorized Personnel"; ?></p>
            <p class="signature-sub">Guard on Duty</p>
        </div>
    </div>
    </div>

    <!-- DELETE CONFIRMATION MODAL -->
    <div class="edit-overlay" id="delete-confirm-modal">
        <div class="edit-modal" style="max-width: 420px;">
            <div style="text-align: center; padding: 35px 30px;">
                <div style="font-size: 3.5rem; color: #e74c3c; margin-bottom: 15px;">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <h2 style="color: #1a2d28; margin: 0 0 10px; font-size: 1.5rem; font-weight: 800;">Are you sure?</h2>
                <p style="color: #777; margin: 0 0 28px; font-size: 0.95rem;">This action is permanent and cannot be undone.</p>
                <div style="display: flex; gap: 14px;">
                    <button type="button" class="page-link" style="flex: 1; justify-content: center; cursor: pointer;" onclick="document.getElementById('delete-confirm-modal').classList.remove('active')">Cancel</button>
                    <a id="confirm-delete-link" href="#" class="delete-btn-log" style="flex: 1; justify-content: center; margin: 0; padding: 14px;">Delete</a>
                </div>
            </div>
        </div>
    </div>

    <!-- EDIT MODAL -->
    <div class="edit-overlay" id="editModal">
        <div class="edit-modal">
            <div class="edit-modal-header">
                <h2><i class="fa-solid fa-pen-to-square" style="color:#C8AA6E; margin-right:8px;"></i> Edit Trip</h2>
                <button class="close-edit-btn" onclick="closeEditModal()">&times;</button>
            </div>
            <form method="POST" action="" class="edit-form">
                <input type="hidden" name="trip_id" id="edit_trip_id">
                <div class="edit-form-grid">
                    <div class="full">
                        <label>Date of Trip</label>
                        <input type="date" name="trip_date" id="edit_trip_date" required>
                    </div>
                    <div>
                        <label>Trip Type</label>
                        <select name="trip_type" id="edit_trip_type" required>
                            <option value="Incoming">Incoming</option>
                            <option value="Outgoing">Outgoing</option>
                            <option value="Special Trip">Special Trip</option>
                        </select>
                    </div>
                    <div>
                        <label>Assigned Driver</label>
                        <select name="driver_id" id="edit_driver_id" required>
                            <?php $drivers->data_seek(0);
                            while ($d = $drivers->fetch_assoc()): ?>
                                <option value="<?php echo $d['id']; ?>"><?php echo htmlspecialchars($d['name']); ?></option>
                            <?php
                            endwhile; ?>
                        </select>
                    </div>
                    <div>
                        <label>Plate Number</label>
                        <select name="vehicle_id" id="edit_vehicle_id" required>
                            <?php $vehicles->data_seek(0);
                            while ($v = $vehicles->fetch_assoc()): ?>
                                <option value="<?php echo $v['id']; ?>"><?php echo htmlspecialchars($v['plate_number']); ?></option>
                            <?php
                            endwhile; ?>
                        </select>
                    </div>
                    <div>
                        <label>Guard on Duty</label>
                        <select name="guard_id" id="edit_guard_id" required>
                            <?php $guards->data_seek(0);
                            while ($g = $guards->fetch_assoc()): ?>
                                <option value="<?php echo $g['id']; ?>"><?php echo htmlspecialchars($g['name']); ?></option>
                            <?php
                            endwhile; ?>
                        </select>
                    </div>
                    <div>
                        <label>GW Pax</label>
                        <input type="number" name="gw_pax" id="edit_gw_pax" min="0" required>
                    </div>
                    <div>
                        <label>FW Pax</label>
                        <input type="number" name="fw_pax" id="edit_fw_pax" min="0" required>
                    </div>
                    <div class="full">
                        <label>Arrival Time</label>
                        <input type="text" name="arrival_time" id="edit_arrival_time" required>
                    </div>
                    <div class="full">
                        <button type="submit" name="update_trip" class="edit-save-btn">
                            <i class="fa-solid fa-check"></i>&nbsp; Save Changes
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Open Edit Modal and populate fields
        function openEditModal(id, date, type, driverId, vehicleId, gw, fw, arrival, guardId) {
            document.getElementById('edit_trip_id').value = id;
            document.getElementById('edit_trip_date').value = date;
            document.getElementById('edit_trip_type').value = type;
            document.getElementById('edit_driver_id').value = driverId;
            document.getElementById('edit_vehicle_id').value = vehicleId;
            document.getElementById('edit_gw_pax').value = gw;
            document.getElementById('edit_fw_pax').value = fw;
            document.getElementById('edit_arrival_time').value = arrival;
            document.getElementById('edit_guard_id').value = guardId;
            document.getElementById('editModal').classList.add('active');
        }

        // Close Edit Modal
        function closeEditModal() {
            document.getElementById('editModal').classList.remove('active');
        }

        // Close on backdrop click
        document.getElementById('editModal').addEventListener('click', function(e) {
            if (e.target === this) closeEditModal();
        });

        // Trip Deletion Prompt
        function confirmTripDelete(event, id) {
            event.preventDefault();
            const deleteModal = document.getElementById('delete-confirm-modal');
            const confirmLink = document.getElementById('confirm-delete-link');
            confirmLink.href = 'logs.php?delete_trip=' + id;
            deleteModal.classList.add('active');
        }

        // Auto-dismiss toast
        const toast = document.getElementById('editToast');
        if (toast) {
            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transition = 'opacity 0.5s';
            }, 3000);
            setTimeout(() => {
                toast.remove();
            }, 3500);
        }
    </script>

</body>

</html>