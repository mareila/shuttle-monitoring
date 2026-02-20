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
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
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
        }

        h1.page-title {
            font-weight: 800;
            color: #1A2D28; /* Deep Spruce */
            font-size: 3rem;
            margin: 0;
            margin-bottom: 40px;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            margin-bottom: 40px;
        }

        /* NEW: Grid for 4 smaller items in one row */
        .breakdown-grid {
            grid-template-columns: repeat(4, 1fr) !important;
            gap: 20px;
        }

        .card {
            background: #FFFFFF;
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
            overflow: hidden;
            border: 1px solid rgba(200, 170, 110, 0.1);
        }

        /* NEW: Smaller Card Variant */
        .mini-card {
            height: 70px !important;
            padding: 20px 15px !important;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: #C5A059; /* Muted Gold */
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(47, 79, 47, 0.15);
        }

        .card h3 {
            font-family: 'Lato', sans-serif;
            font-size: 0.9rem;
            color: #7D6B2D; /* Old Olive */
            margin: 0 0 15px 0;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 700;
        }

        /* Small Text for Mini Cards */
        .mini-card h3 {
            font-size: 0.7rem;
            margin-bottom: 5px;
        }

        .card .number {
            font-family: 'Playfair Display', serif;
            font-size: 4rem;
            color: #1A2D28;
            font-weight: 700;
            margin: 0;
        }

        /* Small Numbers for Mini Cards */
        .mini-card .number {
            font-size: 2.2rem !important;
        }

        .section-header {
            font-family: 'Segoe UI', sans-serif;
            font-weight: 700;
            color: #1A2D28;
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
            background: #C5A059;
            border-radius: 10px;
        }

        @media (max-width: 1200px) {
            .breakdown-grid { grid-template-columns: repeat(2, 1fr) !important; }
        }

        @media (max-width: 768px) {
            .main-content { margin-left: 0; padding: 20px; }
            .dashboard-grid, .breakdown-grid { grid-template-columns: 1fr !important; }
        }
    </style>
</head>
<body>

<?php include '../includes/sidebar.php'; ?>

<div class="main-content">
    
    <h1 class="page-title">Dashboard</h1>

    <?php
    // --- DATA FETCHING ---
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

    <!-- ROW 1: Main Stats -->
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

    <!-- ROW 2: Trip Breakdown (Mini Cards in One Row) -->
    <div class="section-header">Trip Breakdown</div>

    <div class="dashboard-grid breakdown-grid">
        <div class="card mini-card">
            <h3>Incoming (GW)</h3>
            <div class="number"><?php echo $inc_gw; ?></div>
        </div>
        <div class="card mini-card">
            <h3>Incoming (FW)</h3>
            <div class="number"><?php echo $inc_fw; ?></div>
        </div>
        <div class="card mini-card">
            <h3>Outgoing (GW)</h3>
            <div class="number"><?php echo $out_gw; ?></div>
        </div>
        <div class="card mini-card">
            <h3>Outgoing (FW)</h3>
            <div class="number"><?php echo $out_fw; ?></div>
        </div>
    </div>
    
    <!-- GRAPH SECTION -->
    <div class="section-header">Trip Statistics Trend</div>
    
    <div style="background: #FFFFFF; padding: 40px; border-radius: 15px; box-shadow: 0 10px 20px rgba(47, 79, 47, 0.05); border: 1px solid rgba(200, 170, 110, 0.1); margin-bottom: 50px;">
        <canvas id="tripsLineChart" style="max-height: 400px; width: 100%;"></canvas>
    </div>

    <script>
        const ctxLine = document.getElementById('tripsLineChart').getContext('2d');
        const spruceGradient = ctxLine.createLinearGradient(0, 0, 0, 400);
        spruceGradient.addColorStop(0, 'rgba(26, 45, 40, 0.2)');
        spruceGradient.addColorStop(1, 'rgba(26, 45, 40, 0.0)');

        const goldGradient = ctxLine.createLinearGradient(0, 0, 0, 400);
        goldGradient.addColorStop(0, 'rgba(197, 160, 89, 0.2)');
        goldGradient.addColorStop(1, 'rgba(197, 160, 89, 0.0)');

        new Chart(ctxLine, {
            type: 'line',
            data: {
                labels: ['Incoming', 'Outgoing', 'Special Trips'],
                datasets: [
                    {
                        label: 'GW Pax',
                        data: [<?php echo $inc_gw; ?>, <?php echo $out_gw; ?>, <?php echo $total_gw - ($inc_gw + $out_gw); ?>],
                        borderColor: '#1A2D28',
                        backgroundColor: spruceGradient,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#1A2D28',
                        pointRadius: 6,
                        borderWidth: 3
                    },
                    {
                        label: 'FW Pax',
                        data: [<?php echo $inc_fw; ?>, <?php echo $out_fw; ?>, <?php echo $total_fw - ($inc_fw + $out_fw); ?>],
                        borderColor: '#C5A059',
                        backgroundColor: goldGradient,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#C5A059',
                        pointRadius: 6,
                        borderWidth: 3
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { labels: { font: { family: 'Lato', size: 14 }, color: '#7D6B2D' } }
                },
                scales: {
                    y: { beginAtZero: true, ticks: { color: '#7D6B2D' } },
                    x: { ticks: { color: '#7D6B2D', font: { weight: 'bold' } } }
                }
            }
        });
    </script>
</div>
</body>
</html>