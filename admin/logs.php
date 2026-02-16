<?php 
include 'auth_check.php';
include '../db.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Trip Logs - John Hay Hotels</title>
    <!-- Fonts & Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Lato:wght@400;700&display=swap" rel="stylesheet">
    
    <style>
        /* --- THEME MATCHING DASHBOARD --- */
        body {
            background-color: #EBE5CE; /* Light Beige Background */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            color: #2F4F2F; /* Forest Green Text */
        }

        .main-content {
            margin-left: 280px; 
            padding: 50px 60px;
            min-height: 100vh;
            box-sizing: border-box;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        h1 {
            font-weight: 800;
            color: #2F4F2F; 
            font-size: 2.5rem;
            margin: 0;
        }

        /* --- PRINT BUTTON STYLE --- */
        .print-btn {
            background-color: #2F4F2F;
            color: white; /* Gold Text */
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: 0.3s;
            text-transform: uppercase;
            font-size: 0.9rem;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .print-btn:hover {
            background-color: #1a2d28;
            transform: translateY(-2px);
        }

        .table-card {
            background: #FFFFFF;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            overflow: hidden;
            padding: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        thead {
            background-color: #2F4F2F;
            color: #FFFFFF;
        }

        th {
            padding: 18px 20px;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
        }

        td {
            padding: 15px 20px;
            border-bottom: 1px solid #eee;
            color: #555;
            font-size: 0.95rem;
        }

        .badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: bold;
            text-transform: uppercase;
        }

        .badge-in { background: #e3f2fd; color: #1565c0; }
        .badge-out { background: #ffebee; color: #c62828; }
        .badge-special { background: #fff8e1; color: #f57f17; }

        /* --- PRINT REPORT HEADER (Hidden on Screen) --- */
        .print-only-header {
            display: none;
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #2F4F2F;
            padding-bottom: 20px;
        }

        /* --- THE PRINT LOGIC --- */
        @media print {
            /* Hide UI elements */
            .sidebar-container, .print-btn, nav, .sidebar-footer {
                display: none !important;
            }

            /* Expand content to full page width */
            .main-content {
                margin-left: 0 !important;
                padding: 0 !important;
                width: 100% !important;
            }

            body {
                background-color: #fff !important;
            }

            .table-card {
                box-shadow: none !important;
                border: 1px solid #ccc;
            }

            /* Show Print Header */
            .print-only-header {
                display: block !important;
            }

            /* Ensure colors print correctly */
            thead {
                background-color: #2F4F2F !important;
                -webkit-print-color-adjust: exact;
            }

            th {
                color: white !important;
            }

            .badge {
                border: 1px solid #ccc;
                color: #000 !important;
                background: none !important;
            }
        }
    </style>
</head>
<body>

<?php include '../includes/sidebar.php'; ?>

<div class="main-content">
    
    <!-- This section only appears when printing -->
    <div class="print-only-header">
         <img src="../assets/css/logo.png" alt="John Hay Hotels Logo" style="max-width: 200px; height: auto; margin-bottom: 15px;">
        <h2 style="margin:0; color:#2F4F2F;">JOHN HAY HOTELS</h2>
        <h3 style="margin:5px 0; font-weight:normal;">SHUTTLE SERVICE MONITORING REPORT</h3>
        <p style="font-size:0.9rem; color:#666;">Report Generated on: <?php echo date("F d, Y - h:i A"); ?></p>
    </div>

    <div class="page-header">
        <h1>Trip Logs</h1>
        <!-- CLICKING THIS TRIGGERS THE PRINT DIALOG -->
        <button onclick="window.print()" class="print-btn">
            <i class="fa fa-print"></i> Print Report
        </button>
    </div>

    <div class="table-card">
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
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT t.*, d.name as dname, v.plate_number, g.name as gname 
                        FROM trips t 
                        LEFT JOIN drivers d ON t.driver_id = d.id 
                        LEFT JOIN vehicles v ON t.vehicle_id = v.id 
                        LEFT JOIN guards g ON t.guard_id = g.id
                        ORDER BY t.created_at DESC";
                
                $res = $conn->query($sql);

                if ($res->num_rows > 0) {
                    while($row = $res->fetch_assoc()) {
                        $badgeClass = '';
                        if($row['trip_type'] == 'Incoming') $badgeClass = 'badge-in';
                        elseif($row['trip_type'] == 'Outgoing') $badgeClass = 'badge-out';
                        else $badgeClass = 'badge-special';

                        echo "<tr>
                            <td style='font-weight:bold; color:#2F4F2F;'>{$row['trip_date']}</td>
                            <td><span class='badge $badgeClass'>{$row['trip_type']}</span></td>
                            <td>{$row['dname']}</td>
                            <td>{$row['plate_number']}</td>
                            <td>{$row['gw_pax']}</td>
                            <td>{$row['fw_pax']}</td>
                            <td>{$row['arrival_time']}</td>
                            <td>{$row['gname']}</td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='8' style='text-align:center; padding:30px;'>No records found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>