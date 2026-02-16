<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JHH Shuttle Monitoring</title>
    
    <?php
        // AUTO-DETECTION PATH: Ensures logo/CSS works from root OR admin folders
        $folder = basename(dirname($_SERVER['PHP_SELF']));
        $path = ($folder == 'admin') ? '../' : '';
    ?>

    <!-- Load Google Fonts for a professional look -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Lato:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Link to your CSS with dynamic path -->
    <link rel="stylesheet" href="<?php echo $path; ?>assets/css/style.css?v=<?php echo time(); ?>">
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        /* HEADER SPECIFIC OVERRIDES */
        .top-nav {
            background: rgba(26, 45, 40, 0.95); /* Deep Forest Green with slight transparency */
            backdrop-filter: blur(10px); /* Frosted glass effect */
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 60px;
            height: 90px;
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 3px solid #C8AA6E; /* Gold bottom border */
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 15px;
            text-decoration: none;
        }

        .header-logo {
            height: 60px;
            width: auto;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
            transition: transform 0.3s ease;
        }

        .nav-brand:hover .header-logo {
            transform: scale(1.05);
        }

        .brand-text-container {
            display: flex;
            flex-direction: column;
        }

        .brand-name {
            color: #FFFFFF;
            font-family: 'Playfair Display', serif;
            font-size: 1.4rem;
            letter-spacing: 1px;
            line-height: 1;
        }

        .brand-sub {
            color: #C8AA6E; /* Gold */
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 3px;
            font-weight: 700;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 40px;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            font-family: 'Lato', sans-serif;
            font-weight: 700;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            position: relative;
            transition: 0.3s;
        }

        .nav-link:hover {
            color: #C8AA6E;
        }

        /* Underline animation on hover */
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            left: 0;
            background-color: #C8AA6E;
            transition: width 0.3s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        /* Special Admin Button Style */
        .admin-cta {
            background: #C8AA6E;
            color: #1A2D28 !important;
            padding: 10px 20px;
            border-radius: 4px;
            font-weight: 800 !important;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(200, 170, 110, 0.2);
        }

        .admin-cta:hover {
            background: #FFFFFF;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(255, 255, 255, 0.2);
        }

        .admin-cta::after { display: none; } /* Remove underline for button */

        @media (max-width: 768px) {
            .top-nav { padding: 0 20px; }
            .brand-text-container { display: none; }
        }
    </style>
</head>
<body>

<nav class="top-nav">
    <!-- LOGO AND BRANDING -->
    <a href="<?php echo $path; ?>index.php" class="nav-brand">
        <!-- Make sure logo.png is in your assets/css folder -->
        <img src="<?php echo $path; ?>assets/css/icon.png" alt="Logo" class="header-logo">
        <div class="brand-text-container">
            <span class="brand-name">John Hay Hotels</span>
            <span class="brand-sub">Shuttle Service</span>
        </div>
    </a>

    <!-- LINKS -->
    <div class="nav-links">
        <a href="home.php" class="nav-link">Home</a>
        <!-- Using login.php to ensure they go through authentication -->
      <!--  <a href="<?php echo $path; ?>admin/login.php" class="nav-link admin-cta">
            <i class="fa-solid fa-lock" style="margin-right: 8px;"></i>Admin Panel
        </a> -->
    </div>
</nav>

<div class="main-content">