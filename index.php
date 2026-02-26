<?php include 'includes/header.php'; ?>

<!-- Load FontAwesome for Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* --- PREMIUM HOTEL AESTHETIC --- */
    
    body {
        background: linear-gradient(rgba(26, 57, 50, 0.88), rgba(20, 40, 35, 0.88)), 
                    url('assets/css/bg.jpg'); 
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        margin: 0;
        overflow-x: hidden;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* HEADER: Seamless integration with header.php */
    nav {
        background: rgba(26, 45, 40, 0.95) !important; 
        backdrop-filter: blur(10px);
        border-bottom: 3px solid #C8AA6E !important; 
        box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        height: 90px !important;
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        padding: 0 50px !important;
        position: sticky;
        top: 0;
        z-index: 1000;
        transition: all 0.3s ease;
    }

    /* Styles to ensure the logo from header.php displays correctly */
    .nav-brand, .logo-container {
        display: flex;
        align-items: center;
        gap: 15px;
        text-decoration: none;
    }

    .header-logo, .nav-logo {
        height: 60px !important;
        width: auto !important;
        display: block !important;
        transition: transform 0.3s ease;
    }
    
    .nav-brand:hover .header-logo {
        transform: scale(1.05);
    }

    .nav-links a {
        color: rgba(255, 255, 255, 0.8) !important;
        text-decoration: none;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        font-size: 0.9rem;
        margin-left: 20px;
        transition: color 0.3s;
    }

    .nav-links a:hover { color: #C8AA6E !important; }

    /* Main Container */
    .landing-wrapper {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 60px 20px;
    }

    .main-card {
        background: transparent; 
        width: 100%;
        max-width: 1100px;
        text-align: center;
        animation: fadeInDown 0.8s ease-out;
    }

    @keyframes fadeInDown {
        from { opacity: 0; transform: translateY(-30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .main-card h1 {
        font-family: 'Playfair Display', serif;
        color: #C8AA6E;
        font-size: 3.8rem;
        margin-bottom: 20px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 2px;
        text-shadow: 0 4px 15px rgba(0,0,0,0.4);
    }

    .main-card p {
        color: #E2D7C6;
        margin: 0 auto 60px auto;
        font-size: 1.25rem;
        line-height: 1.8;
        max-width: 850px;
        font-weight: 300;
        text-shadow: 0 2px 10px rgba(0,0,0,0.5);
    }

    .options-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 35px;
        padding: 0 20px;
    }

    /* ACTION CARDS: Glassmorphism & Hover Effects */
    .action-card {
        display: block;
        text-decoration: none;
        background: linear-gradient(145deg, rgba(26, 45, 40, 0.9), rgba(47, 79, 47, 0.9));
        backdrop-filter: blur(15px);
        padding: 50px 30px;
        border-radius: 24px;
        border: 1px solid rgba(200, 170, 110, 0.15);
        border-bottom: 5px solid #C8AA6E;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        overflow: hidden;
    }

    /* Shimmer effect inside card */
    .action-card::after {
        content: '';
        position: absolute;
        top: 0; left: -100%;
        width: 50%; height: 100%;
        background: linear-gradient(to right, transparent, rgba(200, 170, 110, 0.05), transparent);
        transform: skewX(-20deg);
        transition: 0.6s;
    }

    .action-card:hover {
        transform: translateY(-12px);
        border-color: rgba(200, 170, 110, 0.4);
        box-shadow: 0 30px 60px rgba(0,0,0,0.4);
        background: linear-gradient(145deg, rgba(36, 55, 50, 0.95), rgba(57, 89, 57, 0.95));
    }

    .action-card:hover::after {
        left: 150%;
    }

    .icon-box {
        font-size: 3.5rem;
        margin-bottom: 25px;
        color: #C8AA6E;
        transition: 0.4s;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .action-card:hover .icon-box {
        transform: scale(1.15);
        color: #E2D7C6;
        text-shadow: 0 0 20px rgba(200, 170, 110, 0.3);
    }

    .card-title {
        display: block;
        font-family: 'Playfair Display', serif;
        font-size: 1.8rem;
        font-weight: 700;
        color: #ffffff;
        letter-spacing: 1px;
    }

    /* Footer */
    footer {
        background: rgba(26, 45, 40, 0.95) !important;
        backdrop-filter: blur(10px) !important;
        border-top: 1px solid rgba(200, 170, 110, 0.1) !important;
        color: rgba(226, 215, 198, 0.6) !important;
        padding: 25px !important;
        text-align: center;
        margin-top: auto;
    }
</style>

<div class="landing-wrapper">
    <div class="main-card">
        <h1>Shuttle Service Monitoring</h1>
        <p>Select a transaction type to proceed. Our shuttle service ensures every guest experiences seamless movement across our beautiful estate.</p>

        <div class="options-grid">
            
            <!-- 1. Incoming -->
            <a href="form.php?type=Incoming" class="action-card">
                <div class="icon-box">
                    <i class="fa-solid fa-bus-simple"></i>
                    <i class="fa-solid fa-arrow-right" style="font-size: 1.2rem; position: relative; top: -8px; margin-left: 10px;"></i>
                </div>
                <span class="card-title">Incoming Trip</span>
            </a>

            <!-- 2. Outgoing -->
            <a href="form.php?type=Outgoing" class="action-card">
                <div class="icon-box">
                    <i class="fa-solid fa-arrow-left" style="font-size: 1.2rem; position: relative; top: -8px; margin-right: 10px;"></i>
                    <i class="fa-solid fa-bus-simple"></i>
                </div>
                <span class="card-title">Outgoing Trip</span>
            </a>

            <!-- 3. Special Trip -->
            <a href="form.php?type=Special Trip" class="action-card">
                <div class="icon-box">
                    <i class="fa-solid fa-star"></i>
                </div>
                <span class="card-title">Specials Trip</span>
            </a>

        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>