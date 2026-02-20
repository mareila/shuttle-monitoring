<?php include 'includes/header.php'; ?>

<!-- Load Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">

<style>
    body {
        /* Professional background: A high-quality image of Baguio pine trees */
        background: linear-gradient(rgba(26, 45, 40, 0.75), rgba(26, 45, 40, 0.75)), 
                    url('assets/css/background.jpg'); 
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        color: #fff;
        font-family: 'Lato', sans-serif;
    }

    .home-hero {
        min-height: 80vh;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        padding: 0 20px;
    }

    .hero-content {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        padding: 60px;
        border-radius: 30px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        max-width: 900px;
        box-shadow: 0 25px 50px rgba(0,0,0,0.3);
        animation: fadeInDown 1s ease-out;
    }

    @keyframes fadeInDown {
        from { opacity: 0; transform: translateY(-30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .hotel-title {
        font-family: 'Playfair Display', serif;
        font-size: 4rem;
        margin-bottom: 10px;
        color: #C8AA6E; /* John Hay Gold */
        text-shadow: 2px 2px 10px rgba(0,0,0,0.5);
    }

    .hotel-sub {
        font-size: 1.2rem;
        text-transform: uppercase;
        letter-spacing: 5px;
        margin-bottom: 30px;
        font-weight: 300;
        color: #f4f4f4;
    }

    .description {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #e0e0e0;
        margin-bottom: 40px;
    }

    /* Interactive Action Button */
    .cta-button {
        display: inline-flex;
        align-items: center;
        gap: 15px;
        background: #C8AA6E;
        color: #1A2D28;
        padding: 18px 40px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2px;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        box-shadow: 0 10px 20px rgba(200, 170, 110, 0.3);
    }

    .cta-button:hover {
        background: #FFFFFF;
        transform: scale(1.05) translateY(-5px);
        box-shadow: 0 15px 30px rgba(255, 255, 255, 0.2);
    }

    /* Info Cards Section */
    .info-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
        margin-top: 50px;
        width: 100%;
    }

    .info-box {
        background: rgba(0, 0, 0, 0.2);
        padding: 30px;
        border-radius: 20px;
        border-bottom: 4px solid #C8AA6E;
        transition: 0.3s;
    }

    .info-box:hover {
        background: rgba(0, 0, 0, 0.4);
        transform: translateY(-10px);
    }

    .info-box i {
        font-size: 2.5rem;
        color: #C8AA6E;
        margin-bottom: 15px;
    }

    .info-box h4 {
        font-family: 'Playfair Display', serif;
        font-size: 1.5rem;
        margin-bottom: 10px;
    }

    .info-box p {
        font-size: 0.9rem;
        color: #ccc;
    }

    @media (max-width: 768px) {
        .info-grid { grid-template-columns: 1fr; }
        .hotel-title { font-size: 2.5rem; }
    }
</style>

<div class="home-hero">
    <div class="hero-content">
        <h1 class="hotel-title">The Heart of Baguio</h1>
        <p class="hotel-sub">John Hay Hotels</p>
        
        <p class="description">
            Experience the legendary charm of <b>John Hay Hotels</b>  Formly the Manor and The Forest Lodge 
            Nestled within the pine forests of Camp John Hay, our hotels provide a unique blend 
            of luxury, tranquility, and warm Filipino hospitality. Our shuttle service 
            ensures every guest experiences seamless movement across our beautiful estate.
        </p>

        <a href="index.php" class="cta-button">
            Access Shuttle Monitoring <i class="fa-solid fa-arrow-right"></i>
        </a>

        <!-- Small Info Boxes -->
        <div class="info-grid">
            <div class="info-box">
                <i class="fa-solid fa-mountain-sun"></i>
                <h4>Mountain View</h4>
                <p>Enjoy the breathtaking scenery of the Cordillera mountains.</p>
            </div>
            <div class="info-box">
                <i class="fa-solid fa-leaf"></i>
                <h4>Garden Wing</h4>
                <p>Elegant log-cabin style living at The Manor.</p>
            </div>
            <div class="info-box">
                <i class="fa-solid fa-tree"></i>
                <h4>Forest Wing</h4>
                <p>Cozy, nature-filled comfort at The Forest Lodge.</p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>