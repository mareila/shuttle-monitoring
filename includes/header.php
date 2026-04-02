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
   
    .header-container {
        display: flex;
        justify-content: space-between; /* This pushes logo to left, links to right */
        align-items: center;
        padding: 20px 50px;
        position: absolute; /* Keeps it on top of your background */
        top: 0;
        width: 100%;
        box-sizing: border-box;
        z-index: 1000;
    }

    .header-logo {
        height: 80px  !important;
        width: auto;
        /* Keeps logo visible on your background image */
        filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3));
        transition: transform 0.3s ease;
    }

    .nav-brand:hover .header-logo {
        transform: scale(1.05);
    }

    /* Adjusting your existing nav-link to look nice on the right */
    .nav-link {
        color: #FFFFFF;
        text-decoration: none;
        font-family: 'Lato', sans-serif;
        font-weight: 700;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        padding: 10px 20px;
        border: 1px solid rgba(255,255,255,0.2);
        border-radius: 5px;
        transition: 0.3s;
    }

    .nav-link:hover {
        background: rgba(255,255,255,0.1);
        color: #C8AA6E;
        border-color: #C8AA6E;
    }
</style>
</head>
<body>

<header class="header-container">
    <!-- LOGO (Left) -->
    <a href="<?php echo $path; ?>index.php" class="nav-brand">
        <img src="<?php echo $path; ?>assets/css/logo.png" alt="Logo" class="header-logo">
    </a>

    <!-- LOGIN BUTTON (Right) -->
    <div class="nav-links">
        <a href="login.php" class="nav-link">Login</a>
    </div>
</header>

<div class="main-content">