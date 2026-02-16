<?php 
include 'db.php';
include 'includes/header.php'; 

// Get trip type from URL
$type = isset($_GET['type']) ? $_GET['type'] : 'Incoming';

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
        echo "<script>alert('Trip logged successfully!'); window.location.href='index.php';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>

<!-- Load FontAwesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<!-- Load Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Segoe+UI:wght@400;600&display=swap" rel="stylesheet">

<style>
    /* --- John Hay Theme Overrides --- */
    body {
        background: linear-gradient(135deg, #1e3932 0%, #142823 100%);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    /* Navbar blending */
    nav {
        background: rgba(255, 255, 255, 0.05) !important;
        backdrop-filter: blur(10px);
        border-bottom: 1px solid rgba(255,255,255,0.1);
        box-shadow: none !important;
    }
    nav .logo { color: #fff; text-transform: uppercase; letter-spacing: 1px; }
    nav a { color: #ddd !important; transition: 0.3s; }
    nav a:hover { color: #C5A059 !important; }

    /* Centering Wrapper */
    .form-wrapper {
        flex: 1;
        display: flex;
        justify-content: center;
        align-items: center; /* Center vertically */
        padding: 40px 20px;
    }

    /* Main Card Design */
    .form-card {
        background: white;
        width: 100%;
        max-width: 800px; /* Slightly wider for the form grid */
        border-radius: 12px;
        padding: 40px;
        box-shadow: 0 20px 50px rgba(0,0,0,0.5);
        border-top: 6px solid #C5A059; /* Gold Accent */
        position: relative;
    }

    /* Header Styling */
    .form-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        border-bottom: 1px solid #eee;
        padding-bottom: 15px;
    }

    .form-header h2 {
        font-family: 'Playfair Display', serif;
        color: #1e3932;
        margin: 0;
        font-size: 2rem;
    }

    .back-btn {
        text-decoration: none;
        color: #666;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 5px;
        transition: 0.3s;
    }
    .back-btn:hover { color: #C5A059; }

    /* Form Grid Layout */
    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr; /* Two columns */
        gap: 20px;
    }

    .full-width {
        grid-column: span 2;
    }

    label {
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #555;
        margin-bottom: 8px;
        display: block;
        font-weight: 600;
    }

    /* Input Styling */
    input, select {
        width: 100%;
        padding: 12px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 1rem;
        background: #f9f9f9;
        transition: 0.3s;
        box-sizing: border-box; /* Fix padding width issues */
    }

    input:focus, select:focus {
        border-color: #1e3932;
        background: #fff;
        outline: none;
        box-shadow: 0 0 0 3px rgba(30, 57, 50, 0.1);
    }

    /* Real Time Clock Style */
    #realTimeClock {
        background: #2c3e50;
        color: #00ff9d; /* Digital Green */
        font-family: 'Courier New', monospace;
        letter-spacing: 2px;
        text-align: center;
        border: none;
        font-weight: bold;
    }

    /* Submit Button */
    .submit-btn {
    background: #1e3932;
    color: #C5A059; /* Gold Text */
    font-weight: bold;
    padding: 15px 40px; /* Added 40px padding to the sides */
    border: none;
    border-radius: 6px;
    cursor: pointer;
    
    /* --- KEY CHANGES FOR CENTERING --- */
    width: 200px;          /* Set a specific width */
    display: block;        /* Necessary for auto-margins to work */
    margin: 30px auto 0;   /* 30px space on top, 'auto' centers it horizontally */
    /* -------------------------------- */

    font-size: 1.1rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    transition: 0.3s;
}

    .submit-btn:hover {
        background: #142823;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    /* Signature Preview */
    #sig-preview {
        display: none;
        margin-top: 10px;
        height: 60px;
        border: 1px dashed #ccc;
        padding: 5px;
        border-radius: 4px;
        background: #fff;
    }

    /* Mobile Responsive */
    @media (max-width: 600px) {
        .form-grid { grid-template-columns: 1fr; }
        .full-width { grid-column: span 1; }
        .form-card { padding: 20px; }
    }

    /* Footer Override */
    footer {
        background: transparent !important;
        color: rgba(255,255,255,0.4) !important;
        border-top: none !important;
    }
</style>

<div class="form-wrapper">
    <div class="form-card">
        
        <!-- Header with Back Button -->
        <div class="form-header">
            <h2><?php echo $type; ?> Log</h2>
            <a href="index.php" class="back-btn">
                <i class="fa-solid fa-arrow-left"></i> Back to Menu
            </a>
        </div>

        <form method="POST" action="">
            <div class="form-grid">
                
                <!-- Date -->
                <div class="full-width">
                    <label><i class="fa-regular fa-calendar"></i> Date</label>
                    <input type="date" name="trip_date" required>
                </div>

                <!-- Driver & Plate (Side by Side) -->
                <div>
                    <label><i class="fa-solid fa-user-tie"></i> Driver's Name</label>
                    <select name="driver_id" required>
                        <option value="">-- Select Driver --</option>
                        <?php 
                        $res = $conn->query("SELECT * FROM drivers");
                        while($row = $res->fetch_assoc()) { echo "<option value='".$row['id']."'>".$row['name']."</option>"; }
                        ?>
                    </select>
                </div>
                <div>
                    <label><i class="fa-solid fa-van-shuttle"></i> Plate Number</label>
                    <select name="vehicle_id" required>
                        <option value="">-- Select Plate --</option>
                        <?php 
                        $res = $conn->query("SELECT * FROM vehicles");
                        while($row = $res->fetch_assoc()) { echo "<option value='".$row['id']."'>".$row['plate_number']."</option>"; }
                        ?>
                    </select>
                </div>

                <!-- Time Range -->
                <div>
                    <label>Time From</label>
                    <input type="time" name="time_from" required>
                </div>
                <div>
                    <label>Time To</label>
                    <input type="time" name="time_to" required>
                </div>

                <!-- Passengers (Side by Side) -->
                <div>
                    <label>Garden Wing (Pax)</label>
                    <input type="number" name="gw_pax" min="0" value="0">
                </div>
                <div>
                    <label>Forest Wing (Pax)</label>
                    <input type="number" name="fw_pax" min="0" value="0">
                </div>

                <!-- Arrival Time (Full Width) -->
                <div class="full-width">
                    <label><i class="fa-regular fa-clock"></i> Time of Arrival (Real Time)</label>
                    <input type="text" id="realTimeClock" name="arrival_time" readonly>
                </div>

                <!-- Guard & Signature -->
                <div class="full-width">
                    <label><i class="fa-solid fa-user-shield"></i> Guard on Duty</label>
                    <select name="guard_id" id="guardSelect" required onchange="showSignature(this)">
                        <option value="" data-sig="">-- Select Guard --</option>
                        <?php 
                        $res = $conn->query("SELECT * FROM guards");
                        while($row = $res->fetch_assoc()) { 
                            echo "<option value='".$row['id']."' data-sig='".$row['signature_file']."'>".$row['name']."</option>"; 
                        }
                        ?>
                    </select>
                    <!-- Signature Preview -->
                    <img id="sig-preview" src="" alt="Signature">
                </div>

                <!-- Submit Button -->
                <div class="full-width">
                    <button type="submit" name="submit_trip" class="submit-btn">
                        Submit 
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>

<script>
    // Real Time Clock
    function updateClock() {
        var now = new Date();
        var timeString = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        document.getElementById('realTimeClock').value = timeString;
    }
    setInterval(updateClock, 1000);
    updateClock();

    // Show Signature Logic
    function showSignature(select) {
        var option = select.options[select.selectedIndex];
        var sigFile = option.getAttribute('data-sig');
        var img = document.getElementById('sig-preview');
        
        if (sigFile && sigFile !== "") {
            img.src = "assets/signatures/" + sigFile; 
            img.style.display = "block";
        } else {
            img.style.display = "none";
        }
    }
</script>

<?php include 'includes/footer.php'; ?>