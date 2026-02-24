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
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">

<style>
    body {
        background: linear-gradient(rgba(26, 57, 50, 0.88), rgba(20, 40, 35, 0.88)), 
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

    nav { background: rgba(255, 255, 255, 0.05) !important; backdrop-filter: blur(10px); border-bottom: 1px solid rgba(255,255,255,0.1); }

    .form-wrapper {
        flex: 1;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 50px 20px;
    }

    /* --- FORM CARD --- */
    .form-card {
        background: linear-gradient(145deg, rgba(26, 45, 40, 0.98), rgba(47, 79, 47, 0.98));
        backdrop-filter: blur(15px);
        width: 100%;
        max-width: 880px;
        border-radius: 24px;
        padding: 0;
        box-shadow: 0 40px 100px rgba(0,0,0,0.45);
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(200, 170, 110, 0.15);
        color: #E2D7C6; /* Beige/Stone Light text */
    }

    .form-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 6px;
        background: linear-gradient(90deg, #1A2D28, #C8AA6E, #1A2D28);
        z-index: 10;
    }

    /* --- FORM HEADER --- */
    .form-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 35px 45px 25px;
        border-bottom: 1px solid rgba(200, 170, 110, 0.1);
    }

    .form-header-left {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .form-header-left .type-badge {
        width: 55px;
        height: 55px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        background: rgba(200, 170, 110, 0.1);
        color: #C8AA6E;
        box-shadow: inset 0 0 15px rgba(200, 170, 110, 0.05);
    }

    .type-badge.incoming { border: 1px solid rgba(46, 204, 113, 0.3); color: #2ecc71; }
    .type-badge.outgoing { border: 1px solid rgba(230, 81, 0, 0.3); color: #ff9800; }
    .type-badge.special { border: 1px solid rgba(155, 89, 182, 0.3); color: #bb86fc; }

    .form-header-left h2 {
        font-weight: 800;
        color: #C8AA6E; /* Gold */
        margin: 0;
        font-size: 1.9rem;
        letter-spacing: -0.5px;
    }

    .form-header-left h2 span {
        display: block;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 3px;
        color: rgba(226, 215, 198, 0.6);
        font-weight: 600;
        margin-top: 5px;
    }

    .back-btn {
        text-decoration: none;
        color: #1A2D28;
        font-weight: 700;
        font-size: 0.85rem;
        display: flex;
        align-items: center;
        gap: 10px;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        padding: 12px 25px;
        border-radius: 50px;
        background: #C8AA6E;
        letter-spacing: 1px;
        text-transform: uppercase;
        box-shadow: 0 4px 15px rgba(200, 170, 110, 0.2);
    }

    .back-btn:hover { 
        background: #D4B47F; 
        transform: translateX(-5px);
        box-shadow: 0 6px 20px rgba(200, 170, 110, 0.3);
    }

    /* --- FORM BODY --- */
    .form-body {
        padding: 40px 45px 50px;
    }

    /* --- SECTION LABELS --- */
    .section-label {
        grid-column: span 2;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 2.5px;
        color: #D4B47F;
        margin-top: 15px;
        padding-bottom: 12px;
        padding-left: 18px;
        border-left: 4px solid #C8AA6E;
        font-weight: 800;
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 10px;
    }

    .section-label i { font-size: 0.85rem; }

    /* --- FORM GRID --- */
    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
    }

    .full-width { grid-column: span 2; }

    /* --- LABELS & INPUTS --- */
    .form-group label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: rgba(226, 215, 198, 0.8);
        margin-bottom: 10px;
        display: block;
        font-weight: 700;
    }

    .form-group input,
    .form-group select {
        width: 100%;
        padding: 16px 20px;
        border: 2px solid rgba(226, 215, 198, 0.1);
        border-radius: 14px;
        font-size: 1rem;
        background: rgba(255, 255, 255, 0.04);
        color: #fff;
        transition: all 0.3s ease;
        box-sizing: border-box;
        font-family: inherit;
    }

    .form-group input:focus,
    .form-group select:focus {
        border-color: #C8AA6E;
        background: rgba(255, 255, 255, 0.08);
        outline: none;
        box-shadow: 0 0 0 4px rgba(200, 170, 110, 0.15);
    }

    .form-group select option {
        background: #1A2D28;
        color: white;
    }

    /* --- CLOCK INPUT --- */
    #realTimeClock {
        background: linear-gradient(135deg, rgba(200, 170, 110, 0.1), rgba(200, 170, 110, 0.05));
        color: #D4B47F;
        font-family: 'Courier New', Courier, monospace;
        letter-spacing: 5px;
        text-align: center;
        font-size: 1.8rem;
        border: 2px solid rgba(200, 170, 110, 0.2);
        border-radius: 16px;
        font-weight: 700;
        padding: 22px;
        text-shadow: 0 0 10px rgba(212, 180, 127, 0.3);
    }

    #realTimeClock:focus { box-shadow: none; }

    /* --- PAX INPUT GROUP --- */
    .pax-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
        grid-column: span 2;
    }

    .pax-card {
        background: rgba(47, 79, 47, 0.3);
        border: 2px solid rgba(200, 170, 110, 0.1);
        border-radius: 18px;
        padding: 22px 25px;
        text-align: center;
        transition: all 0.3s ease;
    }

    .pax-card:hover { border-color: rgba(200, 170, 110, 0.4); background: rgba(47, 79, 47, 0.4); transform: translateY(-3px); }

    .pax-card label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        color: rgba(226, 215, 198, 0.7);
        font-weight: 700;
        display: block;
        margin-bottom: 12px;
    }

    .pax-card .pax-icon {
        font-size: 1.4rem;
        color: #C8AA6E;
        margin-bottom: 10px;
    }

    .pax-card input {
        width: 100%;
        padding: 14px;
        border: 2px solid rgba(226, 215, 198, 0.1);
        border-radius: 12px;
        font-size: 1.5rem;
        text-align: center;
        background: rgba(0, 0, 0, 0.2);
        box-sizing: border-box;
        font-weight: 700;
        color: #fff;
        transition: all 0.3s ease;
        font-family: inherit;
    }

    .pax-card input:focus {
        border-color: #C8AA6E;
        outline: none;
        box-shadow: 0 0 0 4px rgba(200, 170, 110, 0.15);
    }

    /* --- SIGNATURE --- */
    .signature-container {
        text-align: center;
        padding: 25px;
        background: rgba(0, 0, 0, 0.15);
        border-radius: 18px;
        border: 2px dashed rgba(200, 170, 110, 0.3);
        min-height: 120px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }

    .signature-container:hover { border-color: #C8AA6E; }

    .signature-container label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: rgba(226, 215, 198, 0.5);
        font-weight: 700;
        margin-bottom: 12px;
    }

    #sig-preview { max-height: 80px; display: none; filter: brightness(0) invert(1) sepia(1) saturate(5) hue-rotate(10deg); }

    /* --- SUBMIT BUTTON --- */
    .submit-btn {
        background: linear-gradient(135deg, #C8AA6E, #D4B47F);
        color: #1A2D28;
        font-weight: 800;
        padding: 20px 70px;
        border: none;
        border-radius: 60px;
        cursor: pointer;
        width: auto;
        min-width: 280px;
        font-size: 1.1rem;
        text-transform: uppercase;
        letter-spacing: 3px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 15px;
        margin: 40px auto 0;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    }

    .submit-btn:hover {
        transform: translateY(-5px) scale(1.02);
        box-shadow: 0 15px 40px rgba(200, 170, 110, 0.4);
        background: #fff;
        color: #1A2D28;
    }

    /* --- SUCCESS MODAL --- */
    .success-overlay {
        position: fixed; top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(26, 45, 40, 0.85);
        backdrop-filter: blur(12px);
        display: none; justify-content: center; align-items: center;
        z-index: 9999;
    }

    .success-card {
        background: white;
        padding: 50px 45px;
        border-radius: 24px;
        text-align: center;
        max-width: 460px;
        width: 90%;
        position: relative;
        overflow: hidden;
        animation: popIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        box-shadow: 0 30px 60px rgba(0,0,0,0.3);
    }

    .success-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 5px;
        background: linear-gradient(90deg, #2ecc71, #27ae60);
    }

    @keyframes popIn { from { transform: scale(0.8); opacity: 0; } to { transform: scale(1); opacity: 1; } }

    .success-icon {
        width: 80px; height: 80px;
        border-radius: 50%;
        background: rgba(46, 204, 113, 0.1);
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 20px;
    }

    .success-icon i { font-size: 2.5rem; color: #2ecc71; }

    .success-card h2 { color: #1e3932; font-size: 1.8rem; margin: 0 0 10px; font-weight: 800; }
    .success-card p { color: #777; font-size: 1rem; line-height: 1.6; margin: 0; }

    .success-timer {
        margin-top: 28px;
        color: #bbb;
        font-size: 0.8rem;
        letter-spacing: 1px;
    }

    .success-timer span { color: #2ecc71; font-weight: 700; }

    /* --- RESPONSIVE --- */
    @media (max-width: 768px) {
        .form-header { padding: 24px 25px 20px; flex-direction: column; gap: 15px; align-items: flex-start; }
        .form-body { padding: 24px 25px 30px; }
        .form-grid { grid-template-columns: 1fr; }
        .full-width, .section-label { grid-column: span 1; }
        .pax-row { grid-template-columns: 1fr; grid-column: span 1; }
        .submit-btn { width: 100%; min-width: unset; }
        .form-header-left h2 { font-size: 1.5rem; }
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
                        <input type="time" name="time_from" required>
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
                        <select name="guard_id" id="guardSelect" required onchange="showSignature(this)">
                            <option value="" data-sig="">— Select Guard Name —</option>
                            <?php
$res = $conn->query("SELECT * FROM guards ORDER BY name ASC");
while ($row = $res->fetch_assoc()) {
    echo "<option value='" . $row['id'] . "' data-sig='" . $row['signature_file'] . "'>" . $row['name'] . "</option>";
}
?>
                        </select>
                        <div class="signature-container" style="margin-top: 15px;">
                            <label><i class="fa-solid fa-signature"></i>&nbsp; Guard's Signature</label>
                            <img id="sig-preview" src="" alt="Signature Preview">
                            <small id="sig-placeholder" style="color: #bbb;">Select a guard to view signature</small>
                        </div>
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

    // Signature Preview
    function showSignature(select) {
        var option = select.options[select.selectedIndex];
        var sigFile = option.getAttribute('data-sig');
        var img = document.getElementById('sig-preview');
        var placeholder = document.getElementById('sig-placeholder');
        if (sigFile && sigFile !== "") {
            img.src = "assets/signatures/" + sigFile; 
            img.style.display = "block";
            placeholder.style.display = "none";
        } else {
            img.style.display = "none";
            placeholder.style.display = "block";
        }
    }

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