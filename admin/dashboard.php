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

        /* --- PREMIUM MAIN CARDS --- */
        .card {
            background: #FFFFFF;
            padding: 30px 24px;
            border-radius: 20px;
            text-align: left;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            display: flex;
            align-items: center;
            gap: 25px;
            height: auto;
            min-height: 150px;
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
            background: #C8AA6E;
            transition: width 0.3s ease;
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 45px rgba(47, 79, 47, 0.1);
            border-color: rgba(200, 170, 110, 0.3);
        }

        .card:hover::before {
            width: 10px;
        }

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

        /* Card Color Themes */
        .card.gw-theme .card-icon-large { background: linear-gradient(135deg, #2F4F2F, #4A6E4A); color: #fff; }
        .card.gw-theme::before { background: #2F4F2F; }
        
        .card.fw-theme .card-icon-large { background: linear-gradient(135deg, #C8AA6E, #E2C284); color: #fff; }
        .card.fw-theme::before { background: #C8AA6E; }

        .card.spec-theme .card-icon-large { background: linear-gradient(135deg, #7B1FA2, #9C27B0); color: #fff; }
        .card.spec-theme::before { background: #7B1FA2; }

        .card-info {
            display: flex;
            flex-direction: column;
        }

        .card h3 {
            font-family: 'Lato', sans-serif;
            font-size: 0.85rem;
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

        /* 6-column grid for Trip Breakdown */
        .breakdown-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 15px;
            margin-bottom: 40px;
        }

        /* --- PROFESSIONAL BREAKDOWN CARDS --- */
        .breakdown-card {
            background: #FFFFFF;
            padding: 22px 15px;
            border-radius: 14px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid rgba(0,0,0,0.04);
            box-shadow: 0 4px 12px rgba(47, 79, 47, 0.03);
            position: relative;
        }

        .breakdown-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(47, 79, 47, 0.08);
            border-color: #C8AA6E;
        }

        .breakdown-card .card-icon {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            margin-bottom: 12px;
            transition: 0.3s;
        }

        .breakdown-card.incoming .card-icon { background: #E8F5E9; color: #2E7D32; }
        .breakdown-card.outgoing .card-icon { background: #FFF3E0; color: #E65100; }
        .breakdown-card.special .card-icon { background: #F3E5F5; color: #7B1FA2; }

        .breakdown-card h4 {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #888;
            margin: 0 0 8px 0;
            font-weight: 700;
        }

        .breakdown-card .pax-label {
            font-size: 0.65rem;
            font-weight: 800;
            color: #C8AA6E;
            margin-bottom: 4px;
        }

        .breakdown-card .number {
            font-size: 1.8rem;
            color: #2F4F2F;
            font-weight: 800;
            margin: 0;
        }

        /* Responsive Fixes */
        @media (max-width: 1024px) {
            .dashboard-grid { grid-template-columns: repeat(2, 1fr); gap: 20px; }
            .breakdown-grid { grid-template-columns: repeat(3, 1fr); gap: 20px; }
            .charts-grid { grid-template-columns: 1fr; }
            .chart-card-wide { grid-column: span 1; }
        }

        @media (max-width: 768px) {
            .dashboard-grid { grid-template-columns: 1fr; }
            .breakdown-grid { grid-template-columns: 1fr; }
            .section-header { font-size: 1.3rem; justify-content: center; padding-left: 0; }
            .section-header::before { display: none; }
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

$spec_gw = getSum($conn, 'gw_pax', "trip_type='Special Trip'");
$spec_fw = getSum($conn, 'fw_pax', "trip_type='Special Trip'");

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

    <!-- ROW 1: Summary Cards -->
    <div class="dashboard-grid">
        <div class="card gw-theme">
            <div class="card-icon-large"><i class="fa-solid fa-users"></i></div>
            <div class="card-info">
                <h3>Total Pax (GW)</h3>
                <div class="number"><?php echo $total_gw; ?></div>
            </div>
        </div>
        <div class="card fw-theme">
            <div class="card-icon-large"><i class="fa-solid fa-users-viewfinder"></i></div>
            <div class="card-info">
                <h3>Total Pax (FW)</h3>
                <div class="number"><?php echo $total_fw; ?></div>
            </div>
        </div>
        <div class="card spec-theme">
            <div class="card-icon-large"><i class="fa-solid fa-star-half-stroke"></i></div>
            <div class="card-info">
                <h3>Special Trips</h3>
                <div class="number"><?php echo $special_trips; ?></div>
            </div>
        </div>
    </div>

    <!-- Extra Data (Detailed Breakdown) -->
    <div class="section-header">Trip Breakdown</div>

    <div class="breakdown-grid">
        <!-- Incoming -->
        <div class="breakdown-card incoming">
            <div class="card-icon"><i class="fa-solid fa-plane-arrival"></i></div>
            <h4>Incoming</h4>
            <div class="pax-label">Garden Wing</div>
            <div class="number"><?php echo $inc_gw; ?></div>
        </div>
        <div class="breakdown-card incoming">
            <div class="card-icon"><i class="fa-solid fa-plane-arrival"></i></div>
            <h4>Incoming</h4>
            <div class="pax-label">Forest Wing</div>
            <div class="number"><?php echo $inc_fw; ?></div>
        </div>

        <!-- Outgoing -->
        <div class="breakdown-card outgoing">
            <div class="card-icon"><i class="fa-solid fa-plane-departure"></i></div>
            <h4>Outgoing</h4>
            <div class="pax-label">Garden Wing</div>
            <div class="number"><?php echo $out_gw; ?></div>
        </div>
        <div class="breakdown-card outgoing">
            <div class="card-icon"><i class="fa-solid fa-plane-departure"></i></div>
            <h4>Outgoing</h4>
            <div class="pax-label">Forest Wing</div>
            <div class="number"><?php echo $out_fw; ?></div>
        </div>

        <!-- Special -->
        <div class="breakdown-card special">
            <div class="card-icon"><i class="fa-solid fa-star"></i></div>
            <h4>Special</h4>
            <div class="pax-label">Garden Wing</div>
            <div class="number"><?php echo $spec_gw; ?></div>
        </div>
        <div class="breakdown-card special">
            <div class="card-icon"><i class="fa-solid fa-star"></i></div>
            <h4>Special</h4>
            <div class="pax-label">Forest Wing</div>
            <div class="number"><?php echo $spec_fw; ?></div>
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