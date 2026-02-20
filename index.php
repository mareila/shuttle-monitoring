<?php include 'includes/header.php'; ?>

<!-- Load FontAwesome for Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* --- CRISP DESIGN: LOGO RESTORED & NO BLUR --- */
    
    body {
        background-color: #5C6E6A; /* Solid Muted Forest Green */
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        margin: 0;
        overflow-x: hidden;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* FIXED HEADER: Solid background, No blur, Restored Logo Layout */
    nav {
        background: #1A2D28 !important; /* Solid dark green */
        border-bottom: 3px solid #C5A059 !important; /* Gold accent */
        box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        height: 90px !important;
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        padding: 0 50px !important;
        position: sticky;
        top: 0;
        z-index: 1000;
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
    }

    .brand-name {
        color: #FFFFFF;
        font-family: 'Playfair Display', serif;
        font-size: 1.4rem;
        font-weight: bold;
    }

    .nav-links a {
        color: #FFFFFF !important;
        text-decoration: none;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 0.9rem;
        margin-left: 20px;
    }

    .nav-links a:hover { color: #C5A059 !important; }

    /* Main Container */
    .landing-wrapper {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
    }

    .main-card {
        background: transparent; 
        width: 100%;
        max-width: 1000px;
        text-align: center;
    }

    .main-card h1 {
        font-family: 'Playfair Display', serif;
        color: #ffffff;
        font-size: 3.5rem;
        margin-bottom: 20px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2px;
    }

    .main-card p {
        color: rgba(255, 255, 255, 0.9);
        margin: 0 auto 60px auto;
        font-size: 1.2rem;
        line-height: 1.6;
        max-width: 850px;
    }

    .options-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 40px;
    }

    /* ACTION CARDS: Solid, Dark, No Blur */
    .action-card {
        display: block;
        text-decoration: none;
        background: #263431ff; /* Solid dark slate */
        padding: 60px 30px;
        border-radius: 30px;
        border: none;
        border-bottom: 6px solid #C5A059;
        transition: all 0.3s ease;
        position: relative;
    }

    .action-card:hover {
        transform: translateY(-10px);
        background: #45534f;
        box-shadow: 0 15px 30px rgba(0,0,0,0.4);
    }

    .icon-box {
        font-size: 4rem;
        margin-bottom: 30px;
        color: #C5A059;
        transition: 0.3s;
    }

    .card-title {
        display: block;
        font-family: 'Playfair Display', serif;
        font-size: 2rem;
        font-weight: 700;
        color: #ffffff;
    }

    /* Footer */
    footer {
        background: rgba(0,0,0,0.3) !important;
        color: rgba(255,255,255,0.5);
        padding: 25px !important;
        border: none !important;
        text-align: center;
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