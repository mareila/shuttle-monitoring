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

        /* Layout Adjustment for Sidebar */
        .main-content {
            margin-left: 280px; /* Width of sidebar */
            padding: 50px 60px;
            min-height: 100vh;
            box-sizing: border-box;
        }

        /* Header Style */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        h1 {
            font-weight: 800;
            color: #2F4F2F; /* Forest Green */
            font-size: 3rem;
            margin: 0;
            margin-bottom: 10px;
        }

        /* Table Card Container */
        .table-card {
            background: #FFFFFF;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            overflow: hidden; /* Clips the table corners */
            padding: 0;
        }

        /* Table Design */
        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        thead {
            background-color: #2F4F2F; /* Forest Green Header */
            color: #FFFFFF;
        }

        th {
            padding: 18px 20px;
            font-family: 'Lato', sans-serif;
            font-weight: 700;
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

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover {
            background-color: #f9f9f9;
        }

        /* Badge Styles for Trip Type */
        .badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: bold;
            text-transform: uppercase;
        }

        .badge-in { background: #e3f2fd; color: #1565c0; }
        .badge-out { background: #ffebee; color: #c62828; }
        .badge-special { background: #fff8e1; color: #f57f17; }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .main-content { margin-left: 0; padding: 20px; }
            table { display: block; overflow-x: auto; }
        }
    </style>
</head>
<body>

<?php include '../includes/sidebar.php'; ?>

<div class="main-content">
    
    <div class="page-header">
        <h1>Trip Logs</h1>
        <!-- Optional: Add an Export Button here later -->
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
                // Fetch data joining tables
                $sql = "SELECT t.*, d.name as dname, v.plate_number, g.name as gname 
                        FROM trips t 
                        LEFT JOIN drivers d ON t.driver_id = d.id 
                        LEFT JOIN vehicles v ON t.vehicle_id = v.id 
                        LEFT JOIN guards g ON t.guard_id = g.id
                        ORDER BY t.created_at DESC";
                
                $res = $conn->query($sql);

                if ($res->num_rows > 0) {
                    while($row = $res->fetch_assoc()) {
                        // Determine badge class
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