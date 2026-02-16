<?php 
include 'auth_check.php';
include '../db.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - John Hay Hotels</title>
    <!-- Fonts & Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Lato:wght@400;700&display=swap" rel="stylesheet">
    
    <style>
        /* --- DASHBOARD THEME (FIGMA MATCH) --- */
        body {
            background-color: #EBE5CE; /* Light Beige Background */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }

        .main-content {
            margin-left: 280px; /* Width of sidebar */
            padding: 50px 60px;
            min-height: 100vh;
            box-sizing: border-box;
        }

        /* Heading */
        h1.page-title {
            
            font-weight: 800;
            color: #2F4F2F; /* Forest Green */
            font-size: 3rem;
            margin: 0;
            margin-bottom: 40px;
        }

        /* Grid Layout */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr); /* Exactly 3 columns like the image */
            gap: 30px;
            margin-bottom: 40px;
        }

        /* Clean White Cards */
        .card {
            background: #FFFFFF;
            border-radius: 12px;
            padding: 40px 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05); /* Very subtle shadow */
            text-align: center;
            transition: transform 0.3s;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 180px; /* Fixed height for uniformity */
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        .card h3 {
            font-family: 'Lato', sans-serif;
            font-size: 1rem;
            color: #888;
            margin: 0 0 10px 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .card .number {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            color: #2F4F2F;
            font-weight: 700;
        }

        /* Section Dividers */
        .section-header {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-weight: 700;
            color: #2F4F2F;
            font-size: 1.5rem;
            margin-top: 20px;
            margin-bottom: 20px;
            border-left: 5px solid #C8AA6E;
            padding-left: 15px;
        }
        
        /* Mobile */
        @media (max-width: 1024px) {
            .dashboard-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 768px) {
            .main-content { margin-left: 0; padding: 20px; }
            .dashboard-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<?php include '../includes/sidebar.php'; ?>

<div class="main-content">
    
    <!-- Title matching the design -->
    <h1 class="page-title">Dashboard</h1>

    <?php
    // --- PHP DATA FETCHING ---
    function getSum($conn, $col, $condition = "1") {
        $sql = "SELECT SUM($col) as total FROM trips WHERE $condition";
        $res = $conn->query($sql);
        $row = $res->fetch_assoc();
        return $row['total'] ? $row['total'] : 0;
    }
    function getCount($conn, $condition = "1") {
        $sql = "SELECT COUNT(*) as total FROM trips WHERE $condition";
        $res = $conn->query($sql);
        $row = $res->fetch_assoc();
        return $row['total'];
    }

    $total_gw = getSum($conn, 'gw_pax');
    $total_fw = getSum($conn, 'fw_pax');
    $special_trips = getCount($conn, "trip_type='Special Trip'");
    
    $inc_gw = getSum($conn, 'gw_pax', "trip_type='Incoming'");
    $inc_fw = getSum($conn, 'fw_pax', "trip_type='Incoming'");
    
    $out_gw = getSum($conn, 'gw_pax', "trip_type='Outgoing'");
    $out_fw = getSum($conn, 'fw_pax', "trip_type='Outgoing'");
    ?>

    <!-- ROW 1: Corresponds to the 3 boxes in your Figma -->
    <div class="dashboard-grid">
        <div class="card">
            <h3>Total Pax (GW)</h3>
            <div class="number"><?php echo $total_gw; ?></div>
        </div>
        <div class="card">
            <h3>Total Pax (FW)</h3>
            <div class="number"><?php echo $total_fw; ?></div>
        </div>
        <div class="card">
            <h3>Special Trips</h3>
            <div class="number"><?php echo $special_trips; ?></div>
        </div>
    </div>

    <!-- Extra Data (Detailed Breakdown) -->
    <div class="section-header">Trip Breakdown</div>

    <div class="dashboard-grid">
        <!-- Incoming -->
        <div class="card">
            <h3>Incoming (GW)</h3>
            <div class="number"><?php echo $inc_gw; ?></div>
        </div>
        <div class="card">
            <h3>Incoming (FW)</h3>
            <div class="number"><?php echo $inc_fw; ?></div>
        </div>
        <div></div> <!-- Empty slot for grid balance -->

        <!-- Outgoing -->
        <div class="card">
            <h3>Outgoing (GW)</h3>
            <div class="number"><?php echo $out_gw; ?></div>
        </div>
        <div class="card">
            <h3>Outgoing (FW)</h3>
            <div class="number"><?php echo $out_fw; ?></div>
        </div>
    </div>

</div>

</body>
</html>