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
        background: rgba(255, 255, 255, 0.98);
        width: 100%;
        max-width: 880px;
        border-radius: 24px;
        padding: 0;
        box-shadow: 0 30px 60px rgba(0,0,0,0.35);
        position: relative;
        overflow: hidden;
    }

    .form-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 5px;
        background: linear-gradient(90deg, #2F4F2F, #C8AA6E, #2F4F2F);
    }

    /* --- FORM HEADER --- */
    .form-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 32px 45px 24px;
        border-bottom: 1px solid #f0ebd6;
    }

    .form-header-left {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .form-header-left .type-badge {
        width: 50px;
        height: 50px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
    }

    .type-badge.incoming { background: rgba(46, 125, 50, 0.1); color: #2e7d32; }
    .type-badge.outgoing { background: rgba(230, 81, 0, 0.1); color: #e65100; }
    .type-badge.special { background: rgba(123, 31, 162, 0.1); color: #7b1fa2; }

    .form-header-left h2 {
        font-weight: 800;
        color: #1e3932;
        margin: 0;
        font-size: 1.8rem;
    }

    .form-header-left h2 span {
        display: block;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: #aaa;
        font-weight: 700;
        margin-top: 4px;
    }

    .back-btn {
        text-decoration: none;
        color: #2F4F2F;
        font-weight: 700;
        font-size: 0.82rem;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        padding: 10px 22px;
        border-radius: 50px;
        background: #f8f2da;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .back-btn:hover { background: #2F4F2F; color: #C8AA6E; }

    /* --- FORM BODY --- */
    .form-body {
        padding: 32px 45px 40px;
    }

    /* --- SECTION LABELS --- */
    .section-label {
        grid-column: span 2;
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: #C8AA6E;
        margin-top: 10px;
        padding-bottom: 10px;
        padding-left: 14px;
        border-left: 4px solid #2F4F2F;
        font-weight: 800;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .section-label i { font-size: 0.85rem; }

    /* --- FORM GRID --- */
    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 22px;
    }

    .full-width { grid-column: span 2; }

    /* --- LABELS & INPUTS --- */
    .form-group label {
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        color: #888;
        margin-bottom: 8px;
        display: block;
        font-weight: 700;
    }

    .form-group input,
    .form-group select {
        width: 100%;
        padding: 14px 16px;
        border: 2px solid #eee;
        border-radius: 12px;
        font-size: 0.95rem;
        background: #fafafa;
        transition: all 0.3s ease;
        box-sizing: border-box;
        font-family: inherit;
    }

    .form-group input:focus,
    .form-group select:focus {
        border-color: #C8AA6E;
        background: #fff;
        outline: none;
        box-shadow: 0 0 0 4px rgba(200, 170, 110, 0.1);
    }

    /* --- CLOCK INPUT --- */
    #realTimeClock {
        background: linear-gradient(135deg, #2F4F2F, #1A2D28);
        color: #C8AA6E;
        font-family: 'Courier New', Courier, monospace;
        letter-spacing: 4px;
        text-align: center;
        font-size: 1.5rem;
        border: none;
        border-radius: 14px;
        font-weight: 700;
        padding: 18px;
    }

    #realTimeClock:focus { box-shadow: none; }

    /* --- PAX INPUT GROUP --- */
    .pax-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 22px;
        grid-column: span 2;
    }

    .pax-card {
        background: #fdfbf4;
        border: 2px solid #f0ebd6;
        border-radius: 14px;
        padding: 18px 20px;
        text-align: center;
        transition: all 0.3s ease;
    }

    .pax-card:hover {
        border-color: #C8AA6E;
    }

    .pax-card label {
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        color: #888;
        font-weight: 700;
        display: block;
        margin-bottom: 10px;
    }

    .pax-card .pax-icon {
        font-size: 1.2rem;
        color: #C8AA6E;
        margin-bottom: 6px;
    }

    .pax-card input {
        width: 100%;
        padding: 12px;
        border: 2px solid #eee;
        border-radius: 10px;
        font-size: 1.3rem;
        text-align: center;
        background: #fff;
        box-sizing: border-box;
        font-weight: 700;
        color: #2F4F2F;
        transition: all 0.3s ease;
        font-family: inherit;
    }

    .pax-card input:focus {
        border-color: #C8AA6E;
        outline: none;
        box-shadow: 0 0 0 4px rgba(200, 170, 110, 0.1);
    }

    /* --- SIGNATURE --- */
    .signature-container {
        text-align: center;
        padding: 20px;
        background: #fdfbf4;
        border-radius: 14px;
        border: 2px dashed #e0d9c4;
        min-height: 100px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }

    .signature-container:hover { border-color: #C8AA6E; }

    .signature-container label {
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: #aaa;
        font-weight: 700;
        margin-bottom: 10px;
    }

    #sig-preview { max-height: 80px; display: none; }

    /* --- SUBMIT BUTTON --- */
    .submit-btn {
        background: linear-gradient(135deg, #2F4F2F, #1A2D28);
        color: #C8AA6E;
        font-weight: 700;
        padding: 18px 60px;
        border: none;
        border-radius: 50px;
        cursor: pointer;
        width: auto;
        min-width: 280px;
        font-size: 1.05rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        margin: 30px auto 0;
        transition: all 0.3s ease;
        box-shadow: 0 8px 25px rgba(47, 79, 47, 0.25);
    }

    .submit-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 35px rgba(47, 79, 47, 0.35);
        color: #fff;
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