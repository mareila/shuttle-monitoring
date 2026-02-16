<?php include 'includes/header.php'; ?>

<!-- Load FontAwesome for Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* OVERRIDE: Specific Styles for the Landing Page to match John Hay Vibe */
    
    /* Background: Deep Forest Green with a subtle gradient */
    body {
        background: linear-gradient(135deg, #1e3932 0%, #142823 100%);
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    /* Navbar Override for this page to blend in */
    nav {
        background: rgba(255, 255, 255, 0.05) !important;
        backdrop-filter: blur(10px);
        border-bottom: 1px solid rgba(255,255,255,0.1);
        box-shadow: none !important;
    }
    nav .logo { color: #fff; letter-spacing: 1px; text-transform: uppercase; }
    nav a { color: #f4f4f4 !important; opacity: 0.8; transition: 0.3s; }
    nav a:hover { opacity: 1; color: #C5A059 !important; }

    /* Main Container Centering */
    .landing-wrapper {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
    }

    /* The White Card */
    .main-card {
        background: #ffffff;
        width: 100%;
        max-width: 900px;
        border-radius: 12px;
        padding: 50px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.3);
        text-align: center;
        border-top: 6px solid #C5A059; /* Gold Accent */
    }

    .main-card h1 {
        font-family: 'Playfair Display', serif; /* Elegant Serif Font */
        color: #1e3932;
        font-size: 2.5rem;
        margin-bottom: 10px;
    }

    .main-card p {
        color: #666;
        margin-bottom: 40px;
        font-size: 1.1rem;
    }

    /* The Options Grid */
    .options-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 30px;
    }

    /* The Action Buttons (Cards) */
    .action-card {
        display: block;
        text-decoration: none;
        background: #f8f9fa;
        padding: 30px 20px;
        border-radius: 10px;
        border: 1px solid #e0e0e0;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .action-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        border-color: #C5A059;
    }

    /* Icon Styling */
    .icon-box {
        font-size: 3rem;
        margin-bottom: 20px;
        color: #1e3932;
        transition: 0.3s;
    }

    .action-card:hover .icon-box {
        color: #C5A059;
    }

    .card-title {
        display: block;
        font-size: 1.25rem;
        font-weight: bold;
        color: #333;
        margin-bottom: 5px;
    }

    .card-desc {
        display: block;
        font-size: 0.9rem;
        color: #777;
    }

    /* Footer Override */
    footer {
        background: transparent !important;
        color: rgba(255,255,255,0.4) !important;
        margin-top: 0 !important;
        font-size: 0.85rem;
    }
</style>

<div class="landing-wrapper">
    <div class="main-card">
        <h1>Shuttle Service Monitoring</h1>
        <p>Select a transaction type to proceed</p>

        <div class="options-grid">
            
            <!-- 1. Incoming -->
            <a href="form.php?type=Incoming" class="action-card">
                <div class="icon-box">
                    <i class="fa-solid fa-bus-simple"></i>
                    <i class="fa-solid fa-arrow-right" style="font-size: 1rem; position: relative; top: -5px;"></i>
                </div>
                <span class="card-title">Incoming Trip</span>
               
            </a>

            <!-- 2. Outgoing -->
            <a href="form.php?type=Outgoing" class="action-card">
                <div class="icon-box">
                    <i class="fa-solid fa-arrow-left" style="font-size: 1rem; position: relative; top: -5px;"></i>
                    <i class="fa-solid fa-bus-simple"></i>
                </div>
                <span class="card-title">Outgoing Trip</span>
                
            </a>

            <!-- 3. Special Trip -->
            <a href="form.php?type=Special Trip" class="action-card">
                <div class="icon-box">
                    <i class="fa-solid fa-star"></i>
                </div>
                <span class="card-title">Special Trip</span>
                
            </a>

        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>