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
        /* --- DASHBOARD THEME (ENHANCED INTERACTIVE VERSION) --- */
        body {
            background-color: #f8f2daff; /* Light Beige Background */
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
        }

        h1.page-title {
            font-weight: 800;
            color: #2F4F2F;
            font-size: 3rem;
            margin: 0;
            margin-bottom: 40px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.05);
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            margin-bottom: 40px;
        }

        /* --- IMPROVED INTERACTIVE CARDS --- */
        .card {
            background: #FFFFFF;
            border-radius: 15px;
            padding: 40px 30px;
            box-shadow: 0 10px 20px rgba(47, 79, 47, 0.05);
            text-align: center;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100px;
            position: relative;
            overflow: hidden; /* Clips the hover effects */
            border: 1px solid rgba(200, 170, 110, 0.1);
        }

        /* Subtle Gold Bar at the top of every card */
        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: #C8AA6E;
            transition: height 0.3s ease;
        }

        /* Interactive Hover State */
        .card:hover {
            transform: translateY(-12px);
            box-shadow: 0 20px 40px rgba(47, 79, 47, 0.15);
            border-color: #C8AA6E;
        }

        /* Top bar expands on hover */
        .card:hover::before {
            height: 8px;
        }

        /* Animated light sweep effect on hover */
        .card::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 50%;
            height: 100%;
            background: linear-gradient(to right, transparent, rgba(255,255,255,0.6), transparent);
            transform: skewX(-25deg);
            transition: 0.5s;
        }

        .card:hover::after {
            left: 150%;
        }

        .card h3 {
            font-family: 'Lato', sans-serif;
            font-size: 0.9rem;
            color: #666;
            margin: 0 0 15px 0;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 700;
            transition: color 0.3s ease;
            z-index: 1;
        }

        .card:hover h3 {
            color: #C8AA6E;
        }

        .card .number {
            font-family: 'Playfair Display', serif;
            font-size: 4rem;
            color: #2F4F2F;
            font-weight: 700;
            margin: 0;
            transition: transform 0.3s ease, color 0.3s ease;
            z-index: 1;
        }

        .card:hover .number {
            transform: scale(1.1);
            color: #1e331e;
        }

        /* --- SECTION DIVIDER --- */
        .section-header {
            font-family: 'Segoe UI', sans-serif;
            font-weight: 700;
            color: #2F4F2F;
            font-size: 1.6rem;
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

        /* Responsive Fixes */
        @media (max-width: 1024px) {
            .dashboard-grid { grid-template-columns: repeat(2, 1fr); }
            .main-content { padding: 30px; }
        }

        @media (max-width: 768px) {
            .main-content { margin-left: 0; padding: 20px; }
            .dashboard-grid { grid-template-columns: 1fr; }
            h1.page-title { font-size: 2.2rem; }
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