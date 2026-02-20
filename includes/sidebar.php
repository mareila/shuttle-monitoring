<!-- includes/sidebar.php -->
<!-- includes/sidebar.php -->
<style>
    .sidebar-container {
        width: 280px;
        background-color: #E2D7C6; 
        height: 100vh;
        position: fixed;
        left: 0; top: 0;
        display: flex;
        flex-direction: column;
        padding: 20px;
        box-sizing: border-box;
        z-index: 1000;
        box-shadow: 2px 0 5px rgba(0,0,0,0.05);
    }

    .sidebar-logo { text-align: center; margin-bottom: 40px; padding: 20px 10px; }
    .sidebar-logo img { width: 100%; max-width: 140px; height: auto; display: block; margin: 0 auto; }

    .sidebar-nav { display: flex; flex-direction: column; gap: 10px; flex-grow: 1; }

    .nav-item {
        display: flex;
        align-items: center;
        text-decoration: none;
        padding: 15px 25px;
        /* UPDATED: Changed to Segoe UI to match your main system */
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        font-size: 16px;
        /* FORCED WEIGHT: This ensures it is always bold on every page */
        font-weight: 700 !important; 
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: #7D6B2D; 
        border-radius: 25px; 
        transition: all 0.3s ease;
        border: 1px solid transparent;
    }

    .nav-item i { margin-right: 15px; font-size: 18px; }

    /* ACTIVE STATE */
    .nav-item.active {
        border: 1.5px solid #A68B8B !important; /* Slightly thicker border for visibility */
        background-color: rgba(255, 255, 255, 0.2);
        color: #5d4f1f; /* Darker gold when active */
    }

    .nav-item:hover { background-color: rgba(255, 255, 255, 0.3); }

    .sidebar-footer { margin-top: auto; padding-bottom: 20px; }
    .btn-logout {
        display: block; width: 100%;
        background-color: #2F4F2F; color: #fb6c6cff;
        text-align: center; padding: 15px 0;
        border-radius: 10px; text-decoration: none;
        font-family: 'Segoe UI', sans-serif;
        font-size: 16px; font-weight: 500;
        transition: 0.3s;
    }
    .btn-logout:hover { background-color: #1a331a; }
</style>

<div class="sidebar-container">
    <div class="sidebar-logo">
        <?php
            $folder = basename(dirname($_SERVER['PHP_SELF']));
            $path = ($folder == 'admin') ? '../' : '';
        ?>
        <img src="<?php echo $path; ?>assets/css/logo.png" alt="John Hay Hotels Logo">
    </div>

    <div class="sidebar-nav">
        <?php $current_page = basename($_SERVER['PHP_SELF']); ?>
        <a href="dashboard.php" class="nav-item <?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
            <i class="fa-solid fa-house-chimney"></i> DASHBOARD
        </a>
        <a href="logs.php" class="nav-item <?php echo ($current_page == 'logs.php') ? 'active' : ''; ?>">
            <i class="fa-solid fa-right-to-bracket"></i> LOG
        </a>
        <a href="manage.php" class="nav-item <?php echo ($current_page == 'manage.php') ? 'active' : ''; ?>">
            <i class="fa-solid fa-sliders"></i> MANAGE
        </a>
    </div>

    <div class="sidebar-footer">
        <a href="logout.php" class="btn-logout">LOGOUT</a>
    </div>
</div>

<div class="sidebar-container">
    <!-- 1. Logo at the Top -->
    <div class="sidebar-logo">
        <img src="../assets/css/logo.png" alt="John Hay Hotels Logo">
    </div>

    <!-- 2. Menu Items -->
    <div class="sidebar-nav">
        <?php $current_page = basename($_SERVER['PHP_SELF']); ?>

        <a href="dashboard.php" class="nav-item <?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
            <i class="fa-solid fa-house-chimney"></i> DASHBOARD
        </a>

        <a href="logs.php" class="nav-item <?php echo ($current_page == 'logs.php') ? 'active' : ''; ?>">
            <i class="fa-solid fa-right-to-bracket"></i> LOG
        </a>

        <a href="manage.php" class="nav-item <?php echo ($current_page == 'manage.php') ? 'active' : ''; ?>">
            <i class="fa-solid fa-sliders"></i> MANAGE
        </a>
    </div>

    <!-- 3. Footer -->
    <div class="sidebar-footer">
        <a href="logout.php" class="btn-logout">LOG OUT</a>
    </div>
</div>