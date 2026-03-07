<?php

include 'db.php';
include 'includes/header.php';


// Get trip type from URL
$type = isset($_GET['type']) ? $_GET['type'] : 'Incoming';

$submission_success = false;

// Handle Form Submission
if (isset($_POST['submit_trip'])) {
    $date = $_POST['trip_date'];
    $driver = $_POST['driver_id'];
    $plate = $_POST['vehicle_id'];
    $t_from = $_POST['time_from'];
    $t_to = $_POST['time_to'];
    $gw_pax = $_POST['gw_pax'];
    $fw_pax = $_POST['fw_pax'];
    $arr_time = $_POST['arrival_time'];
    $guard = $_POST['guard_id'];

    $sql = "INSERT INTO trips (trip_type, trip_date, driver_id, vehicle_id, time_from, time_to, gw_pax, fw_pax, arrival_time, guard_id) 
            VALUES ('$type', '$date', '$driver', '$plate', '$t_from', '$t_to', '$gw_pax', '$fw_pax', '$arr_time', '$guard')";

    if ($conn->query($sql) === TRUE) {
        $submission_success = true;
    }
    else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Playfair+Display:wght@700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">

<style>
    /* --- PREMIUM HOTEL AESTHETIC --- */
    body {
        background: linear-gradient(rgba(26, 45, 40, 0.92), rgba(20, 35, 30, 0.92)), 
                    url('assets/css/bg.jpg'); 
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        margin: 0;
    }

    nav { background: rgba(26, 45, 40, 0.95) !important; backdrop-filter: blur(10px); border-bottom: 3px solid #C8AA6E !important; }

    .form-wrapper {
        flex: 1;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 60px 20px;
    }

    /* --- FORM CARD (FROSTED GLASS) --- */
    .form-card {
        background: rgba(255, 255, 255, 0.08) !important;
        backdrop-filter: blur(40px) saturate(180%) !important;
        -webkit-backdrop-filter: blur(40px) saturate(180%) !important;
        width: 100%;
        max-width: 900px;
        border-radius: 24px;
        padding: 0;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.35),
                    inset 0 1px 0 rgba(255, 255, 255, 0.12),
                    inset 0 0 0 1px rgba(255, 255, 255, 0.06);
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.15);
        color: #E2D7C6;
        animation: slideUpFade 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        opacity: 0;
        transform: translateY(30px);
    }

    @keyframes slideUpFade {
        to { opacity: 1; transform: translateY(0); }
    }

    .form-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 4px;
        background: linear-gradient(90deg, transparent, rgba(200, 170, 110, 0.6), transparent);
        z-index: 10;
    }

    /* --- FORM HEADER --- */
    .form-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 40px 50px 30px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        background: rgba(255, 255, 255, 0.03) !important;
    }

    .form-header-left {
        display: flex;
        align-items: center;
        gap: 24px;
    }

    .form-header-left .type-badge {
        width: 60px;
        height: 60px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.6rem;
        background: rgba(255, 255, 255, 0.08);
        color: #C8AA6E;
        box-shadow: 0 4px 15px rgba(0,0,0,0.15), inset 0 1px 0 rgba(255,255,255,0.1);
        border: 1px solid rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(10px);
    }

    .type-badge.incoming { border-color: rgba(46, 204, 113, 0.25); color: #2ecc71; background: rgba(46, 204, 113, 0.08); }
    .type-badge.outgoing { border-color: rgba(230, 81, 0, 0.25); color: #ff9800; background: rgba(230, 81, 0, 0.08); }
    .type-badge.special { border-color: rgba(155, 89, 182, 0.25); color: #bb86fc; background: rgba(155, 89, 182, 0.08); }

    .form-header-left h2 {
        font-weight: 800;
        color: #C8AA6E;
        margin: 0;
        font-size: 2rem;
        letter-spacing: -0.5px;
        text-shadow: 0 2px 10px rgba(0,0,0,0.3);
    }

    .form-header-left h2 span {
        display: block;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 3px;
        color: rgba(226, 215, 198, 0.8);
        font-weight: 600;
        margin-top: 6px;
    }

    .back-btn {
        text-decoration: none;
        color: #E2D7C6;
        font-weight: 700;
        font-size: 0.85rem;
        display: flex;
        align-items: center;
        gap: 10px;
        transition: all 0.3s ease;
        padding: 12px 24px;
        border-radius: 50px;
        background: rgba(255, 255, 255, 0.06);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.12);
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .back-btn:hover { 
        background: rgba(255, 255, 255, 0.12);
        border-color: rgba(200, 170, 110, 0.5);
        color: #C8AA6E;
        transform: translateX(-3px);
    }

    /* --- FORM BODY --- */
    .form-body {
        padding: 40px 50px 55px;
    }

    /* --- SECTION LABELS --- */
    .section-label {
        grid-column: span 2;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: #C8AA6E;
        margin-top: 20px;
        padding-bottom: 12px;
        padding-left: 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        font-weight: 800;
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 15px;
    }

    .section-label i { font-size: 1rem; color: #D4B47F; }

    /* --- FORM GRID --- */
    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 28px;
    }

    .full-width { grid-column: span 2; }

    /* --- LABELS & INPUTS --- */
    .form-group label {
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        color: rgba(226, 215, 198, 0.85);
        margin-bottom: 12px;
        display: block;
        font-weight: 700;
    }

    .form-group input,
    .form-group select {
        width: 100%;
        padding: 16px 20px;
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 14px;
        font-size: 1rem;
        background: rgba(255, 255, 255, 0.06);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        color: #fff;
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        box-sizing: border-box;
        font-family: inherit;
        box-shadow: inset 0 1px 0 rgba(255,255,255,0.05);
    }

    .form-group input:hover,
    .form-group select:hover {
        border-color: rgba(255, 255, 255, 0.22);
        background: rgba(255, 255, 255, 0.09);
    }

    .form-group input:focus,
    .form-group select:focus {
        border-color: rgba(200, 170, 110, 0.5);
        background: rgba(255, 255, 255, 0.1);
        outline: none;
        box-shadow: 0 0 0 4px rgba(200, 170, 110, 0.1), inset 0 1px 0 rgba(255,255,255,0.08);
        transform: translateY(-2px);
    }

    .form-group select option {
        background: #1A2D28;
        color: white;
        padding: 15px;
    }

    /* --- CLOCK INPUT --- */
    #realTimeClock {
        background: rgba(255, 255, 255, 0.06);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        color: #C8AA6E;
        font-family: 'Courier New', Courier, monospace;
        letter-spacing: 5px;
        text-align: center;
        font-size: 2rem;
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 16px;
        font-weight: 800;
        padding: 24px;
        text-shadow: 0 0 15px rgba(200, 170, 110, 0.3);
        box-shadow: inset 0 1px 0 rgba(255,255,255,0.05);
    }

    #realTimeClock:focus { box-shadow: inset 0 1px 0 rgba(255,255,255,0.05); transform: none; }

    /* --- PAX INPUT GROUP --- */
    .pax-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 28px;
        grid-column: span 2;
    }

    .pax-card {
        background: rgba(255, 255, 255, 0.06);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 20px;
        padding: 25px;
        text-align: center;
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        position: relative;
        overflow: hidden;
        box-shadow: inset 0 1px 0 rgba(255,255,255,0.08);
    }

    .pax-card::after {
        content: ''; position: absolute; top: 0; left: -100%; width: 50%; height: 100%;
        background: linear-gradient(to right, transparent, rgba(255, 255, 255, 0.04), transparent);
        transform: skewX(-25deg); transition: 0.5s;
    }

    .pax-card:hover { 
        border-color: rgba(200, 170, 110, 0.35); 
        background: rgba(255, 255, 255, 0.1); 
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.2), inset 0 1px 0 rgba(255,255,255,0.12);
    }
    .pax-card:hover::after { left: 150%; }

    .pax-card label {
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: #E2D7C6;
        font-weight: 700;
        margin-bottom: 15px;
    }

    .pax-card .pax-icon {
        font-size: 1.8rem;
        color: #C8AA6E;
        margin-bottom: 15px;
        transition: 0.3s;
    }
    .pax-card:hover .pax-icon { transform: scale(1.1); color: #fff; }

    .pax-card input {
        width: 100%;
        padding: 16px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 14px;
        font-size: 1.8rem;
        text-align: center;
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(8px);
        box-sizing: border-box;
        font-weight: 800;
        color: #fff;
        transition: all 0.3s ease;
        font-family: inherit;
        box-shadow: inset 0 1px 0 rgba(255,255,255,0.05);
    }

    .pax-card input:focus {
        border-color: rgba(200, 170, 110, 0.45);
        background: rgba(255, 255, 255, 0.08);
        outline: none;
        box-shadow: 0 0 0 4px rgba(200, 170, 110, 0.1), inset 0 1px 0 rgba(255,255,255,0.08);
    }

    /* --- SIGNATURE --- */
    .signature-container {
        text-align: center;
        padding: 30px;
        background: rgba(255, 255, 255, 0.04);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border-radius: 20px;
        border: 1px dashed rgba(255, 255, 255, 0.15);
        min-height: 140px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        transition: all 0.4s ease;
        position: relative;
        box-shadow: inset 0 1px 0 rgba(255,255,255,0.05);
    }

    .signature-container:hover { 
        border-color: rgba(200, 170, 110, 0.4);
        background: rgba(255, 255, 255, 0.07);
        border-style: solid;
    }

    .signature-container label {
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: rgba(226, 215, 198, 0.6);
        font-weight: 700;
        margin-bottom: 15px;
    }

    #sig-preview { 
        max-height: 90px; 
        display: none; 
        filter: brightness(0) invert(1) sepia(1) saturate(5) hue-rotate(10deg);
        animation: fadeIn 0.4s ease;
    }
    
    @keyframes fadeIn { from { opacity: 0; transform: scale(0.9); } to { opacity: 1; transform: scale(1); } }

    /* --- SUBMIT BUTTON --- */
    .submit-btn {
        background: rgba(200, 170, 110, 0.18);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        color: #C8AA6E;
        font-weight: 800;
        padding: 22px 70px;
        border: 1px solid rgba(200, 170, 110, 0.35);
        border-radius: 60px;
        cursor: pointer;
        width: auto;
        min-width: 300px;
        font-size: 1.15rem;
        text-transform: uppercase;
        letter-spacing: 3px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 15px;
        margin: 50px auto 10px;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        box-shadow: 0 8px 25px rgba(0,0,0,0.2), inset 0 1px 0 rgba(255,255,255,0.1);
        position: relative;
        overflow: hidden;
    }

    .submit-btn::after {
        content: ''; position: absolute; top: 0; left: -100%; width: 50%; height: 100%;
        background: linear-gradient(to right, transparent, rgba(255, 255, 255, 0.15), transparent);
        transform: skewX(-25deg); transition: 0.5s;
    }

    .submit-btn:hover {
        transform: translateY(-5px) scale(1.03);
        background: rgba(200, 170, 110, 0.3);
        border-color: rgba(200, 170, 110, 0.6);
        color: #fff;
        box-shadow: 0 20px 40px rgba(200, 170, 110, 0.2), inset 0 1px 0 rgba(255,255,255,0.15);
    }

    .submit-btn:hover::after { left: 150%; transition: 0.7s; }

    /* --- SUCCESS MODAL (FROSTED GLASS) --- */
    .success-overlay {
        position: fixed; top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(10, 20, 16, 0.6);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        display: none; justify-content: center; align-items: center;
        z-index: 9999;
    }

    .success-card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(40px) saturate(180%);
        -webkit-backdrop-filter: blur(40px) saturate(180%);
        padding: 55px 50px;
        border-radius: 28px;
        text-align: center;
        max-width: 480px;
        width: 90%;
        position: relative;
        overflow: hidden;
        animation: popIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        box-shadow: 0 40px 80px rgba(0,0,0,0.35), inset 0 1px 0 rgba(255,255,255,0.15);
        border: 1px solid rgba(255, 255, 255, 0.15);
    }

    .success-card::before {
        content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 4px;
        background: linear-gradient(90deg, transparent, rgba(46, 204, 113, 0.6), transparent);
    }

    @keyframes popIn { 
        0% { transform: scale(0.8) translateY(30px); opacity: 0; } 
        100% { transform: scale(1) translateY(0); opacity: 1; } 
    }

    .success-icon {
        width: 90px; height: 90px;
        border-radius: 50%;
        background: rgba(46, 204, 113, 0.1);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(46, 204, 113, 0.2);
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 25px;
        animation: pulseHeart 2s infinite;
    }
    
    @keyframes pulseHeart { 0% { transform: scale(1); } 50% { transform: scale(1.05); } 100% { transform: scale(1); } }

    .success-icon i { font-size: 3rem; color: #2ecc71; }
    .success-card h2 { color: #E2D7C6; font-size: 2.8rem; margin: 0 0 12px; font-family: 'Great Vibes', cursive; font-weight: 400; }
    .success-card p { color: rgba(226, 215, 198, 0.7); font-size: 1.05rem; line-height: 1.6; margin: 0; }
    .success-timer { margin-top: 30px; color: rgba(226, 215, 198, 0.5); font-size: 0.85rem; letter-spacing: 1px; }
    .success-timer span { color: #2ecc71; font-weight: 800; font-size: 1rem; }

    /* --- RESPONSIVE --- */
    @media (max-width: 768px) {
        .form-header { padding: 30px 25px 25px; flex-direction: column; gap: 20px; align-items: flex-start; }
        .form-body { padding: 30px 25px 40px; }
        .form-grid { grid-template-columns: 1fr; }
        .full-width, .section-label { grid-column: span 1; }
        .pax-row { grid-template-columns: 1fr; grid-column: span 1; }
        .submit-btn { width: 100%; min-width: unset; }
        .form-header-left h2 { font-size: 1.6rem; }
    }
</style>

<!-- SUCCESS MODAL -->
<div class="success-overlay" id="successModal" <?php if ($submission_success)
    echo 'style="display: flex;"'; ?>>
    <div class="success-card">
        <div class="success-icon"><i class="fa-solid fa-circle-check"></i></div>
        <h2>Trip Confirmed!</h2>
        <p>The shuttle trip has been successfully logged into the system.</p>
        <div class="success-timer">
            Redirecting to Home in <span id="timer">3</span>s
        </div>
    </div>
</div>

<div class="form-wrapper">
    <div class="form-card">
        <div class="form-header">
            <div class="form-header-left">
                <div class="type-badge <?php echo strtolower(explode(' ', $type)[0]); ?>">
                    <?php
if ($type == 'Incoming')
    echo '<i class="fa-solid fa-arrow-right-to-bracket"></i>';
elseif ($type == 'Outgoing')
    echo '<i class="fa-solid fa-arrow-right-from-bracket"></i>';
else
    echo '<i class="fa-solid fa-star"></i>';
?>
                </div>
                <h2><?php echo $type; ?> Log <span>Shuttle Trip Record</span></h2>
            </div>
            <a href="index.php" class="back-btn"><i class="fa-solid fa-arrow-left"></i> Return</a>
        </div>

        <div class="form-body">
            <form method="POST" action="">
                <div class="form-grid">
                    <!-- General Information -->
                    <div class="section-label"><i class="fa-solid fa-circle-info"></i> General Information</div>
                    
                    <div class="full-width form-group">
                        <label>Date of Trip</label>
                        <input type="date" name="trip_date" required value="<?php echo date('Y-m-d'); ?>">
                    </div>

                    <div class="form-group">
                        <label>Assigned Driver</label>
                        <select name="driver_id" required>
                            <option value="">— Select Driver —</option>
                            <?php
$res = $conn->query("SELECT * FROM drivers ORDER BY name ASC");
while ($row = $res->fetch_assoc()) {
    echo "<option value='" . $row['id'] . "'>" . $row['name'] . "</option>";
}
?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Plate Number</label>
                        <select name="vehicle_id" required>
                            <option value="">— Select Plate —</option>
                            <?php
$res = $conn->query("SELECT * FROM vehicles ORDER BY plate_number ASC");
while ($row = $res->fetch_assoc()) {
    echo "<option value='" . $row['id'] . "'>" . $row['plate_number'] . "</option>";
}
?>
                        </select>
                    </div>

                    <!-- Trip Details -->
                    <div class="section-label"><i class="fa-solid fa-route"></i> Trip Details</div>
                    
                    <div class="form-group">
                        <label>Departure (From)</label>
                        <select name="time_from" required>
                            <option value="">— Select Departure Time —</option>
                            <option value="06:20">6:20 AM</option>
                            <option value="06:30">6:30 AM</option>
                            <option value="07:20">7:20 AM</option>
                            <option value="07:30">7:30 AM</option>
                            <option value="09:30">9:30 AM - Guest Shuttle</option>
                            <option value="10:30">10:30 AM</option>
                            <option value="12:30">12:30 PM</option>
                            <option value="14:20">2:20 PM</option>
                            <option value="22:30">10:30 PM - Guest Shuttle</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Expected Arrival (To)</label>
                        <input type="time" name="time_to" required>
                    </div>

                    <!-- Passengers -->
                    <div class="section-label"><i class="fa-solid fa-users"></i> Passengers</div>
                    
                    <div class="pax-row">
                        <div class="pax-card">
                            <div class="pax-icon"><i class="fa-solid fa-tree-city"></i></div>
                            <label>Garden Wing (Pax)</label>
                            <input type="number" name="gw_pax" min="0" value="0">
                        </div>
                        <div class="pax-card">
                            <div class="pax-icon"><i class="fa-solid fa-tree"></i></div>
                            <label>Forest Wing (Pax)</label>
                            <input type="number" name="fw_pax" min="0" value="0">
                        </div>
                    </div>

                    <!-- Official Record -->
                    <div class="section-label"><i class="fa-solid fa-stamp"></i> Official Record</div>
                    
                    <div class="full-width form-group">
                        <label>Current Time of Arrival</label>
                        <input type="text" id="realTimeClock" name="arrival_time" readonly>
                    </div>

                    <div class="full-width form-group">
                        <label>Guard on Duty</label>
                        <select name="guard_id" id="guardSelect" required>
                            <option value="" data-sig="">— Select Guard Name —</option>
                            <?php
$res = $conn->query("SELECT * FROM guards ORDER BY name ASC");
while ($row = $res->fetch_assoc()) {
    $sig_file = $row['signature_file'];
    if (!empty($sig_file) && !file_exists('assets/signatures/' . $sig_file)) {
        $sig_file = ''; // Clear if it doesn't physically exist
    }
    echo "<option value='" . $row['id'] . "' data-sig='" . $sig_file . "'>" . $row['name'] . "</option>";
}
?>
                        </select>
                    </div>

                    <!-- Signature Display -->
                    <div class="full-width signature-container" id="signatureContainer">
                        <label>Guard Signature</label>
                        <img id="sig-preview" src="" alt="Guard Signature">
                        <span id="no-sig-text" style="color: rgba(226, 215, 198, 0.5); font-style: italic;">No signature available</span>
                    </div>

                    <div class="full-width">
                        <button type="submit" name="submit_trip" class="submit-btn">
                            <i class="fa-solid fa-paper-plane"></i> Submit Trip
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Real Time Clock
    function updateClock() {
        var now = new Date();
        document.getElementById('realTimeClock').value = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
    }
    setInterval(updateClock, 1000);
    updateClock();

    // Guard Signature Display Logic
    document.getElementById('guardSelect').addEventListener('change', function() {
        const option = this.options[this.selectedIndex];
        const sigFile = option.getAttribute('data-sig');
        const preview = document.getElementById('sig-preview');
        const noSigText = document.getElementById('no-sig-text');

        if (sigFile && sigFile.trim() !== '') {
            preview.src = 'assets/signatures/' + sigFile;
            preview.style.display = 'block';
            noSigText.style.display = 'none';
        } else {
            preview.style.display = 'none';
            noSigText.style.display = 'block';
        }
    });

    // Auto-Redirect after successful submission
    <?php if ($submission_success): ?>
        let count = 3;
        const timerSpan = document.getElementById('timer');
        const interval = setInterval(() => {
            count--;
            timerSpan.textContent = count;
            if(count <= 0) {
                clearInterval(interval);
                window.location.href = 'index.php';
            }
        }, 1000);
    <?php
endif; ?>
</script>

<?php include 'includes/footer.php'; ?>