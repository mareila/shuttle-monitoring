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
            padding: 30px 20px;
            box-shadow: 0 10px 20px rgba(47, 79, 47, 0.05);
            text-align: center;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 140px;
            border-radius: 16px;
            position: relative;
            overflow: hidden;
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
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 3rem;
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

        /* 4-column grid for Trip Breakdown */
        .breakdown-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
            margin-bottom: 40px;
        }

        /* Responsive Fixes */
        @media (max-width: 1024px) {
            .dashboard-grid { grid-template-columns: repeat(2, 1fr); }
            .breakdown-grid { grid-template-columns: repeat(2, 1fr); }
            .charts-grid { grid-template-columns: 1fr; }
            .chart-card-wide { grid-column: span 1; }
            .main-content { padding: 30px; }
        }

        @media (max-width: 768px) {
            .main-content { margin-left: 0; padding: 20px; }
            .dashboard-grid { grid-template-columns: 1fr; }
            .breakdown-grid { grid-template-columns: repeat(2, 1fr); }
            .charts-grid { grid-template-columns: 1fr; }
            h1.page-title { font-size: 2.2rem; }
        }

        @media print {
            .charts-grid { display: none; }
        }

        /* --- CHART CARDS --- */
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

        .chart-card-wide {
            grid-column: span 2;
        }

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

        .chart-card-header h3 i {
            color: #C8AA6E;
            font-size: 1.1rem;
        }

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

        .chart-container-square {
            height: 300px;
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
function getSum($conn, $col, $condition = "1")
{
    $sql = "SELECT SUM($col) as total FROM trips WHERE $condition";
    $res = $conn->query($sql);
    $row = $res->fetch_assoc();
    return $row['total'] ? $row['total'] : 0;
}
function getCount($conn, $condition = "1")
{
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

// --- CHART DATA QUERIES ---

// 1. Daily passenger trend (last 7 days)
$daily_labels = [];
$daily_gw = [];
$daily_fw = [];
$daily_sql = "SELECT trip_date, SUM(gw_pax) as gw, SUM(fw_pax) as fw 
                  FROM trips 
                  WHERE trip_date >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) 
                  GROUP BY trip_date 
                  ORDER BY trip_date ASC";
$daily_res = $conn->query($daily_sql);
if ($daily_res) {
    while ($row = $daily_res->fetch_assoc()) {
        $daily_labels[] = date('M d', strtotime($row['trip_date']));
        $daily_gw[] = (int)$row['gw'];
        $daily_fw[] = (int)$row['fw'];
    }
}

// 2. Trip type distribution (count)
$type_labels = [];
$type_counts = [];
$type_sql = "SELECT trip_type, COUNT(*) as cnt FROM trips GROUP BY trip_type ORDER BY cnt DESC";
$type_res = $conn->query($type_sql);
if ($type_res) {
    while ($row = $type_res->fetch_assoc()) {
        $type_labels[] = $row['trip_type'];
        $type_counts[] = (int)$row['cnt'];
    }
}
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

    <div class="breakdown-grid">
        <div class="card">
            <h3>Incoming (GW)</h3>
            <div class="number"><?php echo $inc_gw; ?></div>
        </div>
        <div class="card">
            <h3>Incoming (FW)</h3>
            <div class="number"><?php echo $inc_fw; ?></div>
        </div>
        <div class="card">
            <h3>Outgoing (GW)</h3>
            <div class="number"><?php echo $out_gw; ?></div>
        </div>
        <div class="card">
            <h3>Outgoing (FW)</h3>
            <div class="number"><?php echo $out_fw; ?></div>
        </div>
    </div>

    <!-- ============================================ -->
    <!--          STATISTICS CHARTS SECTION           -->
    <!-- ============================================ -->
    <div class="section-header"><i class="fa-solid fa-chart-line" style="margin-right: 10px; color: #C8AA6E;"></i> Statistics Overview</div>

    <div class="charts-grid">
        <!-- Chart 1: Daily Passenger Trend -->
        <div class="chart-card chart-card-wide">
            <div class="chart-card-header">
                <h3><i class="fa-solid fa-chart-area"></i> Daily Passenger Trend <span class="chart-subtitle">Last 7 Days</span></h3>
            </div>
            <div class="chart-container">
                <canvas id="dailyTrendChart"></canvas>
            </div>
        </div>

        <!-- Chart 2: Trip Type Distribution -->
        <div class="chart-card">
            <div class="chart-card-header">
                <h3><i class="fa-solid fa-chart-pie"></i> Trip Distribution</h3>
            </div>
            <div class="chart-container chart-container-square">
                <canvas id="tripTypeChart"></canvas>
            </div>
        </div>

        <!-- Chart 3: GW vs FW by Trip Type -->
        <div class="chart-card">
            <div class="chart-card-header">
                <h3><i class="fa-solid fa-chart-bar"></i> Passengers by Type</h3>
            </div>
            <div class="chart-container chart-container-square">
                <canvas id="gwFwChart"></canvas>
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

    // --- CHART 1: Daily Passenger Trend (Line / Area) ---
    const dailyLabels = <?php echo json_encode($daily_labels); ?>;
    const dailyGW = <?php echo json_encode($daily_gw); ?>;
    const dailyFW = <?php echo json_encode($daily_fw); ?>;

    new Chart(document.getElementById('dailyTrendChart'), {
        type: 'line',
        data: {
            labels: dailyLabels.length ? dailyLabels : ['No data'],
            datasets: [
                {
                    label: 'Garden Wing (GW)',
                    data: dailyGW,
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
                },
                {
                    label: 'Forest Wing (FW)',
                    data: dailyFW,
                    borderColor: '#C8AA6E',
                    backgroundColor: 'rgba(200, 170, 110, 0.08)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#C8AA6E',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 8,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: {
                    position: 'top',
                    labels: { usePointStyle: true, pointStyle: 'circle', padding: 20, font: { weight: '600' } }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(0,0,0,0.04)' },
                    ticks: { font: { weight: '600' } }
                },
                x: {
                    grid: { display: false },
                    ticks: { font: { weight: '600' } }
                }
            }
        }
    });

    // --- CHART 2: Trip Type Distribution (Doughnut) ---
    const typeLabels = <?php echo json_encode($type_labels); ?>;
    const typeCounts = <?php echo json_encode($type_counts); ?>;
    const typeColors = ['#2F4F2F', '#C8AA6E', '#8B7355'];
    const typeHoverColors = ['#1A2D28', '#B8963E', '#6B5B45'];

    new Chart(document.getElementById('tripTypeChart'), {
        type: 'doughnut',
        data: {
            labels: typeLabels.length ? typeLabels : ['No data'],
            datasets: [{
                data: typeCounts.length ? typeCounts : [1],
                backgroundColor: typeCounts.length ? typeColors.slice(0, typeCounts.length) : ['#ddd'],
                hoverBackgroundColor: typeCounts.length ? typeHoverColors.slice(0, typeCounts.length) : ['#ccc'],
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

    // --- CHART 3: GW vs FW by Trip Type (Bar) ---
    new Chart(document.getElementById('gwFwChart'), {
        type: 'bar',
        data: {
            labels: ['Incoming', 'Outgoing'],
            datasets: [
                {
                    label: 'Garden Wing (GW)',
                    data: [<?php echo $inc_gw; ?>, <?php echo $out_gw; ?>],
                    backgroundColor: 'rgba(47, 79, 47, 0.85)',
                    hoverBackgroundColor: '#2F4F2F',
                    borderRadius: 8,
                    borderSkipped: false,
                    barPercentage: 0.6,
                },
                {
                    label: 'Forest Wing (FW)',
                    data: [<?php echo $inc_fw; ?>, <?php echo $out_fw; ?>],
                    backgroundColor: 'rgba(200, 170, 110, 0.85)',
                    hoverBackgroundColor: '#C8AA6E',
                    borderRadius: 8,
                    borderSkipped: false,
                    barPercentage: 0.6,
                }
            ]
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
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(0,0,0,0.04)' },
                    ticks: { font: { weight: '600' } }
                },
                x: {
                    grid: { display: false },
                    ticks: { font: { weight: '600', size: 13 } }
                }
            }
        }
    });
</script>

</body>
</html>