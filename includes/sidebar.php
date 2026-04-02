<!-- includes/sidebar.php -->
<style>
    .sidebar-container {
        width: 280px; 
        background-color: #E2D7C6; 
        height: 100vh;
        position: fixed;
        left: 0;
        top: 0;
        display: flex;
        flex-direction: column;
        padding: 20px; 
        box-sizing: border-box;
        z-index: 2000;
        box-shadow: 2px 0 15px rgba(0, 0, 0, 0.1);
        transition: left 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    /* MOBILE TOGGLE BUTTON */
    .mobile-nav-toggle {
        display: none;
        position: fixed;
        top: 20px;
        left: 20px;
        width: 50px;
        height: 50px;
        background: #2F4F2F;
        color: #C8AA6E;
        border: none;
        border-radius: 12px;
        z-index: 2500;
        cursor: pointer;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        transition: all 0.3s ease;
    }

    .mobile-nav-toggle:hover {
        background: #1A2D28;
        transform: scale(1.05);
    }

    /* OVERLAY */
    .sidebar-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(26, 45, 40, 0.6);
        backdrop-filter: blur(4px);
        z-index: 1500;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    @media (max-width: 1024px) {
        .sidebar-container {
            left: -280px;
        }

        .sidebar-container.active {
            left: 0;
        }

        .mobile-nav-toggle {
            display: flex;
        }

        .sidebar-overlay.active {
            display: block;
            opacity: 1;
        }
    }

    .sidebar-logo {
        text-align: center; 
        margin-bottom: 30px;
    }

    .sidebar-logo img {
        width: 140px; 
        max-width: 100%;
        height: auto;
        display: block;
        margin: 0 auto; 
        mix-blend-mode: multiply;
        transition: transform 0.3s ease;
    }

    .sidebar-logo img:hover {
        transform: scale(1.05);
    }

    .sidebar-nav {
        display: flex;
        flex-direction: column;
        gap: 8px; 
        flex-grow: 1;
    }

    .nav-item {
        display: flex;
        align-items: center;
        text-decoration: none;
        padding: 12px 18px; 
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        font-size: 14px; 
        font-weight: 700 !important;
        text-transform: uppercase; 
        letter-spacing: 0.5px;
        color: #7D6B2D; 
        border-radius: 8px; 
        transition: all 0.3s ease;
        border: 1.5px solid transparent;
        box-sizing: border-box; /* Ensures padding stays inside the width */
    }

    .nav-item i {
        margin-right: 15px;
        font-size: 16px;
        width: 20px;
        text-align: center;
    }

    /* ACTIVE STATE */
    .nav-item.active {
        border: 1.5px solid #A68B8B !important;
        background-color: rgba(255, 255, 255, 0.2);
        color: #5d4f1f;
    }

    /* HOVER STATE */
    .nav-item:hover {
        background-color: rgba(255, 255, 255, 0.3);
    }

    .sidebar-footer {
        margin-top: auto;
        padding-bottom: 10px;
        width: 100%; /* Ensures footer matches container */
    }

    /* FIXED LOGOUT BUTTON */
    .btn-logout {
        display: flex;
        justify-content: flex-start;
        align-items: center;
        width: 100%;
        box-sizing: border-box; /* THIS FIXES THE OVERFLOW ERROR */
        background-color: transparent; 
        color: #7D6B2D; 
        padding: 12px 18px;
        border-radius: 8px;
        text-decoration: none;
        font-family: 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 700 !important;
        text-transform: uppercase; /* Match other menu items */
        letter-spacing: 0.5px;
        transition: 0.3s;
        border: 1.5px solid transparent;
    }

    .btn-logout i {
        margin-right: 15px;
        font-size: 16px;
        width: 20px;
        text-align: center;
    }

    .btn-logout:hover {
        background-color: rgba(255, 255, 255, 0.3); 
        color: #5d4f1f;
    }
</style>

<button class="mobile-nav-toggle" id="mobileNavToggle">
    <i class="fa-solid fa-bars"></i>
</button>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<div class="sidebar-container" id="sidebarNav">
    <div class="sidebar-logo">
        <?php
        $folder = basename(dirname($_SERVER['PHP_SELF']));
        $path = ($folder == 'admin' || $folder == 'superadmin') ? '../' : '';
        ?>
        <img src="<?php echo $path; ?>assets/css/service-logo.png" alt="Shuttle Monitoring Logo">
    </div>

    <div class="sidebar-nav">
        <?php $current_page = basename($_SERVER['PHP_SELF']); ?>
        <a href="dashboard.php" class="nav-item <?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
            <i class="fa-solid fa-house-chimney"></i> DASHBOARD
        </a>

      
        <a href="trip_setup.php" class="nav-item <?php echo ($current_page == 'trip_setup.php') ? 'active' : ''; ?>">
            <i class="fa-solid fa-clock-rotate-left"></i> TRIP SETUP
        </a>
        <a href="logs.php" class="nav-item <?php echo ($current_page == 'logs.php') ? 'active' : ''; ?>">
            <i class="fa-solid fa-list-ul"></i> TRIP LOGS
        </a>
        <a href="manage.php" class="nav-item <?php echo ($current_page == 'manage.php') ? 'active' : ''; ?>">
            <i class="fa-solid fa-sliders"></i> MANAGE
        </a>

        <?php if ($folder == 'superadmin'): ?>
            <a href="audit_logs.php" class="nav-item <?php echo ($current_page == 'audit_logs.php') ? 'active' : ''; ?>">
                <i class="fa-solid fa-clipboard-list"></i> AUDIT LOG
            </a>
        <?php endif; ?>
    </div>

    <div class="sidebar-footer">
        <a href="logout.php" class="btn-logout"><i class="fa-solid fa-arrow-right-from-bracket"></i> LOG OUT</a>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const mobileNavToggle = document.getElementById('mobileNavToggle');
        const sidebarNav = document.getElementById('sidebarNav');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        if (mobileNavToggle && sidebarNav && sidebarOverlay) {
            mobileNavToggle.addEventListener('click', function() {
                sidebarNav.classList.toggle('active');
                sidebarOverlay.classList.toggle('active');
            });

            sidebarOverlay.addEventListener('click', function() {
                sidebarNav.classList.remove('active');
                sidebarOverlay.classList.remove('active');
            });
        }
    });
</script>