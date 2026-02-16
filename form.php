<?php 
include 'db.php';
include 'includes/header.php'; 

// Get trip type from URL
$type = isset($_GET['type']) ? $_GET['type'] : 'Incoming';

$submission_success = false; // Flag for showing the modal

// Handle Form Submission
if(isset($_POST['submit_trip'])) {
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
    
    if($conn->query($sql) === TRUE) {
        $submission_success = true; // Set flag to true to trigger the modal below
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>

<!-- Load FontAwesome & Google Fonts -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Segoe+UI:wght@400;600&display=swap" rel="stylesheet">

<style>
    /* --- PREVIOUS STYLES PRESERVED --- */
    body {
        background: linear-gradient(rgba(26, 57, 50, 0.85), rgba(20, 40, 35, 0.85)), 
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

    .form-wrapper { flex: 1; display: flex; justify-content: center; align-items: center; padding: 40px 20px; }

    .form-card {
        background: rgba(255, 255, 255, 0.98);
        width: 100%;
        max-width: 850px;
        border-radius: 20px;
        padding: 45px;
        box-shadow: 0 25px 50px rgba(0,0,0,0.4);
        border-top: 8px solid #C5A059;
        position: relative;
    }

    .form-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 35px; border-bottom: 2px solid #f0f0f0; padding-bottom: 20px; }
    .form-header h2 { font-family: 'Playfair Display', serif; color: #1e3932; margin: 0; font-size: 2.2rem; }

    .back-btn { text-decoration: none; color: #1e3932; font-weight: 600; font-size: 0.9rem; display: flex; align-items: center; gap: 8px; transition: 0.3s; padding: 8px 15px; border-radius: 50px; background: #f4f1e9; }
    .back-btn:hover { background: #C5A059; color: white; }

    .section-label { grid-column: span 2; font-family: 'Playfair Display', serif; font-size: 1.2rem; color: #C5A059; margin-top: 10px; border-left: 4px solid #1e3932; padding-left: 10px; margin-bottom: 5px; }

    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 25px; }
    .full-width { grid-column: span 2; }

    label { font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px; color: #555; margin-bottom: 8px; display: block; font-weight: 700; }

    input, select { width: 100%; padding: 14px; border: 2px solid #eee; border-radius: 10px; font-size: 1rem; background: #fafafa; transition: all 0.3s ease; box-sizing: border-box; }
    input:focus, select:focus { border-color: #C5A059; background: #fff; outline: none; box-shadow: 0 0 10px rgba(197, 160, 89, 0.2); }

    #realTimeClock { background: #1e3932; color: #C5A059; font-family: 'Courier New', Courier, monospace; letter-spacing: 3px; text-align: center; font-size: 1.4rem; border: none; }

    .submit-btn {
        background: #1e3932; color: #C5A059; font-weight: bold; padding: 18px 60px; border: none; border-radius: 50px; cursor: pointer;
        width: auto; min-width: 250px; font-size: 1.1rem; text-transform: uppercase; letter-spacing: 2px;
        display: block; margin: 30px auto 0; transition: 0.3s;
    }
    .submit-btn:hover { background: #142823; transform: scale(1.05); color: white; }

    .signature-container { text-align: center; padding: 15px; background: #f9f9f9; border-radius: 12px; border: 2px dashed #ddd; min-height: 100px; display: flex; flex-direction: column; align-items: center; justify-content: center; }
    #sig-preview { max-height: 80px; display: none; }

    /* --- SUCCESS MODAL STYLES --- */
    .success-overlay {
        position: fixed; top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(0,0,0,0.85); backdrop-filter: blur(10px);
        display: none; justify-content: center; align-items: center;
        z-index: 9999;
    }

    .success-card {
        background: white; padding: 50px; border-radius: 20px; text-align: center;
        max-width: 450px; width: 90%; border-top: 8px solid #2ecc71;
        animation: popIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    @keyframes popIn { from { transform: scale(0.8); opacity: 0; } to { transform: scale(1); opacity: 1; } }

    .success-icon { font-size: 5rem; color: #2ecc71; margin-bottom: 20px; }
    .success-card h2 { font-family: 'Playfair Display', serif; color: #1e3932; font-size: 2rem; margin-bottom: 10px; }
    .success-card p { color: #666; font-size: 1.1rem; line-height: 1.5; }

    @media (max-width: 600px) { .form-grid { grid-template-columns: 1fr; } .full-width, .section-label { grid-column: span 1; } }
</style>

<!-- SUCCESS MODAL STRUCTURE -->
<div class="success-overlay" id="successModal" <?php if($submission_success) echo 'style="display: flex;"'; ?>>
    <div class="success-card">
        <div class="success-icon"><i class="fa-solid fa-circle-check"></i></div>
        <h2>Trip Confirmed!</h2>
        <p>The shuttle trip has been successfully logged. Passengers are now notified.</p>
        <div style="margin-top: 25px; color: #999; font-size: 0.8rem;">
            Redirecting to Home in <span id="timer">3</span> seconds...
        </div>
    </div>
</div>

<div class="form-wrapper">
    <div class="form-card">
        <div class="form-header">
            <h2><?php echo $type; ?> Trip Log</h2>
            <a href="index.php" class="back-btn"><i class="fa-solid fa-arrow-left"></i> RETURN</a>
        </div>

        <form method="POST" action="">
            <div class="form-grid">
                <div class="section-label">General Information</div>
                <div class="full-width">
                    <label>Date of Trip</label>
                    <input type="date" name="trip_date" required value="<?php echo date('Y-m-d'); ?>">
                </div>

                <div>
                    <label>Assigned Driver</label>
                    <select name="driver_id" required>
                        <option value="">-- Select Driver --</option>
                        <?php 
                        $res = $conn->query("SELECT * FROM drivers");
                        while($row = $res->fetch_assoc()) { echo "<option value='".$row['id']."'>".$row['name']."</option>"; }
                        ?>
                    </select>
                </div>
                <div>
                    <label>Plate Number</label>
                    <select name="vehicle_id" required>
                        <option value="">-- Select Plate --</option>
                        <?php 
                        $res = $conn->query("SELECT * FROM vehicles");
                        while($row = $res->fetch_assoc()) { echo "<option value='".$row['id']."'>".$row['plate_number']."</option>"; }
                        ?>
                    </select>
                </div>

                <div class="section-label">Trip Details & Passengers</div>
                <div><label>Departure (From)</label><input type="time" name="time_from" required></div>
                <div><label>Expected Arrival (To)</label><input type="time" name="time_to" required></div>
                <div><label>Garden Wing (Pax)</label><input type="number" name="gw_pax" min="0" value="0"></div>
                <div><label>Forest Wing (Pax)</label><input type="number" name="fw_pax" min="0" value="0"></div>

                <div class="section-label">Official Record</div>
                <div class="full-width"><label>Current Time of Arrival</label><input type="text" id="realTimeClock" name="arrival_time" readonly></div>

                <div class="full-width">
                    <label>Guard on Duty</label>
                    <select name="guard_id" id="guardSelect" required onchange="showSignature(this)">
                        <option value="" data-sig="">-- Select Guard Name --</option>
                        <?php 
                        $res = $conn->query("SELECT * FROM guards");
                        while($row = $res->fetch_assoc()) { 
                            echo "<option value='".$row['id']."' data-sig='".$row['signature_file']."'>".$row['name']."</option>"; 
                        }
                        ?>
                    </select>
                    <div class="signature-container" style="margin-top: 15px;">
                        <label>Guard's Signature</label>
                        <img id="sig-preview" src="" alt="Signature Preview">
                        <small id="sig-placeholder" style="color: #999;">Select a guard to view signature</small>
                    </div>
                </div>

                <div class="full-width">
                    <button type="submit" name="submit_trip" class="submit-btn">Submit</button>
                </div>
            </div>
        </form>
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

    // Auto-Redirect Logic if success flag is true
    <?php if($submission_success): ?>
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
    <?php endif; ?>
</script>

<?php include 'includes/footer.php'; ?>