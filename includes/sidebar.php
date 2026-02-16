<!-- includes/sidebar.php -->
<style>
    /* SIDEBAR CONTAINER */
    .sidebar-container {
        width: 280px;
        background-color: #E2D7C6; /* Warm Beige from your image */
        height: 100vh;
        position: fixed;
        left: 0;
        top: 0;
        display: flex;
        flex-direction: column;
        padding: 20px;
        box-sizing: border-box;
        z-index: 1000;
        box-shadow: 2px 0 5px rgba(0,0,0,0.05);
    }

    /* LOGO SECTION AT THE TOP */
    .sidebar-logo {
        text-align: center;
        margin-bottom: 40px;
        padding: 20px 10px;
    }
    .sidebar-logo img {
        width: 100%;
        max-width: 220px; /* Adjust based on your image size */
        height: auto;
        display: block;
        margin: 0 auto;
    }

    /* NAVIGATION LINKS */
    .sidebar-nav {
        display: flex;
        flex-direction: column;
        gap: 10px;
        flex-grow: 1;
    }

    .nav-item {
        display: flex;
        align-items: center;
        text-decoration: none;
        padding: 15px 25px;
        font-family: 'Lato', sans-serif;
        font-size: 18px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: #7D6B2D; /* Gold-Olive color from your image */
        border-radius: 25px; /* Pill Shape */
        transition: all 0.3s ease;
        border: 1px solid transparent; /* Keeps layout stable */
    }

    .nav-item i {
        margin-right: 15px;
        font-size: 20px;
    }

    /* ACTIVE STATE (The Dashboard item in your image) */
    .nav-item.active {
        border: 1px solid #A68B8B; /* Reddish-brown thin border from image */
        background-color: rgba(255, 255, 255, 0.1); /* Very subtle highlight */
    }

    .nav-item:hover {
        background-color: rgba(255, 255, 255, 0.2);
    }

    /* LOGOUT BUTTON AT THE BOTTOM */
    .sidebar-footer {
        margin-top: auto;
        padding-bottom: 20px;
    }

    .btn-logout {
        display: block;
        width: 100%;
        background-color: #2F4F2F; /* Solid Green */
        color: #ffffff;
        text-align: center;
        padding: 15px 0;
        border-radius: 10px;
        text-decoration: none;
        font-family: 'Lato', sans-serif;
        font-size: 16px;
        font-weight: 700;
        transition: 0.3s;
    }

    .btn-logout:hover {
        background-color: #1a331a;
    }
</style>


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
        <a href="logout.php" class="btn-logout">LOGOUT</a>
    </div>
</div>