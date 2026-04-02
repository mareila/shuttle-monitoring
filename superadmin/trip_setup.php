<?php
include 'auth_check.php';
include '../db.php';
include '../includes/audit_log.php';

// --- HANDLE SESSION CREATION ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_session'])) {
    $trip_type = mysqli_real_escape_string($conn, $_POST['trip_type']);
    $trip_time = isset($_POST['trip_time_manual']) && !empty($_POST['trip_time_manual']) 
                 ? mysqli_real_escape_string($conn, $_POST['trip_time_manual']) 
                 : mysqli_real_escape_string($conn, $_POST['trip_time']);
    $driver_id = (int)$_POST['driver_id'];
    $vehicle_id = (int)$_POST['vehicle_id'];
    $guard_id = (int)$_POST['guard_id'];

    // Fetch names and signatures for recording
    $driver_res = $conn->query("SELECT name FROM drivers WHERE id=$driver_id");
    $vehicle_res = $conn->query("SELECT plate_number FROM vehicles WHERE id=$vehicle_id");
    $guard_res = $conn->query("SELECT name, signature_file FROM guards WHERE id=$guard_id");

    if ($driver_res && $vehicle_res && $guard_res) {
        $driver = $driver_res->fetch_assoc()['name'];
        $plate = $vehicle_res->fetch_assoc()['plate_number'];
        $guard_data = $guard_res->fetch_assoc();
        $guard_name = $guard_data['name'];
        $guard_sig = $guard_data['signature_file'];

        // Deactivate existing sessions of the same type
        $conn->query("UPDATE trip_sessions SET status='inactive' WHERE trip_type='$trip_type' AND status='active'");

        // Insert new active session
        $sql = "INSERT INTO trip_sessions (trip_type, trip_time, driver_name, plate_number, guard_name, guard_sig, status) 
                VALUES ('$trip_type', '$trip_time', '$driver', '$plate', '$guard_name', '$guard_sig', 'active')";

        if ($conn->query($sql) === TRUE) {
            $session_id = $conn->insert_id;
            $_SESSION['message'] = "Active trip session for $trip_type created successfully!";
            $_SESSION['is_error'] = false;
            logActivity($conn, 'create', "Created active trip session (ID: $session_id) for $trip_type");
        } else {
            $_SESSION['message'] = "Error creating session: " . $conn->error;
            $_SESSION['is_error'] = true;
        }
    } else {
        $_SESSION['message'] = "Error fetching resource details.";
        $_SESSION['is_error'] = true;
    }

    header("Location: trip_setup.php");
    exit();
}

// --- HANDLE DEACTIVATION ---
if (isset($_GET['deactivate'])) {
    $id = (int)$_GET['deactivate'];
    if ($conn->query("UPDATE trip_sessions SET status='inactive' WHERE id=$id")) {
        $_SESSION['message'] = "Trip session deactivated.";
        $_SESSION['is_error'] = false;
        logActivity($conn, 'update', "Deactivated trip session (ID: $id)");
    }
    header("Location: trip_setup.php");
    exit();
}

// --- FETCH DATA ---
$active_sessions = $conn->query("SELECT * FROM trip_sessions WHERE status='active' ORDER BY trip_type ASC");
$drivers = $conn->query("SELECT * FROM drivers ORDER BY name ASC");
$vehicles = $conn->query("SELECT * FROM vehicles ORDER BY plate_number ASC");
$guards = $conn->query("SELECT * FROM guards ORDER BY name ASC");
$departures = $conn->query("SELECT * FROM departure_times ORDER BY time_value ASC");

// Message Handling
$session_message = '';
$session_is_error = false;
if (isset($_SESSION['message'])) {
    $session_message = $_SESSION['message'];
    $session_is_error = $_SESSION['is_error'];
    unset($_SESSION['message']);
    unset($_SESSION['is_error']);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Trip Setup - Shuttle Monitoring</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Lato:wght@400;700&display=swap" rel="stylesheet">

    <!-- ADDED: SweetAlert2 Library for beautiful popups -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f8f2da;
            color: #2F4F2F;
            margin: 0;
        }

        .main-content {
            margin-left: 280px;
            padding: 50px 60px;
            min-height: 100vh;
            box-sizing: border-box;
        }

        .page-header h1 {
            font-weight: 800;
            font-size: 3rem;
            margin: 0;
        }

        .page-header p {
            color: #888;
            font-size: 0.95rem;
            margin-top: 5px;
        }

        .setup-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-top: 40px;
        }

        .card {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
            padding: 30px;
            border: 1px solid rgba(0, 0, 0, 0.05);
            position: relative;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #2F4F2F, #C8AA6E);
            border-radius: 18px 18px 0 0;
        }

        .card-title {
            font-size: 1.3rem;
            font-weight: 800;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-title i {
            color: #C8AA6E;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 0.75rem;
            text-transform: uppercase;
            font-weight: 700;
            color: #888;
            margin-bottom: 8px;
        }

        .form-group select,
        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border-radius: 10px;
            border: 2px solid #eee;
            background: #fafafa;
            font-family: inherit;
        }

        .form-group select:focus,
        .form-group input:focus {
            border-color: #C8AA6E;
            outline: none;
            background: #fff;
        }

        .btn-submit {
            background: #2F4F2F;
            color: #C8AA6E;
            border: none;
            padding: 15px;
            border-radius: 12px;
            width: 100%;
            font-weight: 700;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            transition: 0.3s;
        }

        .btn-submit:hover {
            background: #1A2D28;
            color: #fff;
        }

        .active-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .active-item {
            background: #fdfbf4;
            border: 1px solid #f0ebd6;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            position: relative;
            transition: 0.3s;
        }

        .active-item:hover {
            border-color: #C8AA6E;
            transform: translateX(5px);
        }

        .type-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 50px;
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .badge-incoming {
            background: #e8f5e9;
            color: #2e7d32;
        }

        .badge-outgoing {
            background: #fff3e0;
            color: #e65100;
        }

        .badge-special {
            background: #f3e5f5;
            color: #7b1fa2;
        }

        .item-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            font-size: 0.85rem;
        }

        .item-details div span {
            color: #888;
            font-weight: 600;
            display: block;
            font-size: 0.7rem;
            text-transform: uppercase;
        }

        .deactivate-btn {
            position: absolute;
            top: 20px;
            right: 20px;
            color: #e74c3c;
            cursor: pointer;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .deactivate-btn:hover {
            color: #c0392b;
        }

        .toast-modal {
            position: fixed;
            top: 40px;
            left: 50%;
            transform: translateX(-50%);
            padding: 16px 36px;
            border-radius: 14px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.2);
            font-size: 1rem;
            font-weight: 700;
            z-index: 9999;
            border-left: 6px solid;
        }

        .toast-modal.success {
            background: #fff;
            color: #2F4F2F;
            border-left-color: #2ecc71;
        }

        .toast-modal.error {
            background: #fff;
            color: #c0392b;
            border-left-color: #e74c3c;
        }

        @media (max-width: 1024px) {
            .main-content {
                margin-left: 0;
                padding: 20px;
            }

            .setup-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <?php include '../includes/sidebar.php'; ?>

    <?php if ($session_message): ?>
        <div class="toast-modal <?php echo $session_is_error ? 'error' : 'success'; ?>"><?php echo $session_message; ?></div>
    <?php endif; ?>

    <div class="main-content">
        <div class="page-header">
            <h1>Trip Setup</h1>
            <p><i class="fa-solid fa-clock-rotate-left"></i>&nbsp; Prepare Active Sessions for Employee Entry</p>
        </div>

        <div class="setup-grid">
            <!-- CREATE NEW SESSION -->
            <div class="card">
                <div class="card-title"><i class="fa-solid fa-plus-circle"></i> Create Active Session</div>
                <form method="POST">
                    <div class="form-group">
                        <label>Trip Type</label>
                        <select name="trip_type" id="trip_type_select" required>
                            <option value="Incoming">Incoming Trip</option>
                            <option value="Outgoing">Outgoing Trip</option>
                            <option value="Special">Special Trip</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Scheduled Time</label>
                        <!-- Traditional Dropdown for Regular Trips -->
                        <select name="trip_time" id="trip_time_select" required>
                            <option value="">— Select Time —</option>
                            <?php while ($row = $departures->fetch_assoc()): ?>
                                <option value="<?php echo htmlspecialchars($row['time_value']); ?>" data-trip-type="<?php echo $row['trip_type']; ?>">
                                    <?php echo htmlspecialchars($row['display_label']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                        <!-- Manual Input for Special Trips (Hidden by default) -->
                        <input type="text" name="trip_time_manual" id="trip_time_manual" placeholder="e.g. 10:30 AM or ASAP" style="display:none;" disabled>
                    </div>
                    <div class="form-group">
                        <label>Assigned Driver</label>
                        <select name="driver_id" required>
                            <option value="">— Select Driver —</option>
                            <?php while ($row = $drivers->fetch_assoc()): ?>
                                <option value="<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['name']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Vehicle Plate</label>
                        <select name="vehicle_id" required>
                            <option value="">— Select Plate —</option>
                            <?php while ($row = $vehicles->fetch_assoc()): ?>
                                <option value="<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['plate_number']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Guard on Duty</label>
                        <select name="guard_id" required>
                            <option value="">— Select Guard —</option>
                            <?php while ($row = $guards->fetch_assoc()): ?>
                                <option value="<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['name']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <button type="submit" name="create_session" class="btn-submit">Activate Trip Session</button>
                </form>
            </div>

            <!-- ACTIVE SESSIONS -->
            <div class="card">
                <div class="card-title"><i class="fa-solid fa-signal"></i> Active Sessions</div>
                <div class="active-list">
                    <?php if ($active_sessions && $active_sessions->num_rows > 0): ?>
                        <?php while ($session = $active_sessions->fetch_assoc()): ?>
                            <div class="active-item">
                                <!-- FIXED: Changed onclick to trigger the beautiful SweetAlert function -->
                                <a href="?deactivate=<?php echo $session['id']; ?>" class="deactivate-btn" onclick="confirmDeactivate(event, this.href)"><i class="fa-solid fa-power-off"></i></a>

                                <span class="type-badge badge-<?php echo strtolower($session['trip_type']); ?>"><?php echo $session['trip_type']; ?></span>
                                <div class="item-details">
                                    <div><span>Time:</span> <strong><?php echo htmlspecialchars($session['trip_time']); ?></strong></div>
                                    <div><span>Driver:</span> <strong><?php echo htmlspecialchars($session['driver_name']); ?></strong></div>
                                    <div><span>Vehicle:</span> <strong><?php echo htmlspecialchars($session['plate_number']); ?></strong></div>
                                    <div><span>Guard:</span> <strong><?php echo htmlspecialchars($session['guard_name']); ?></strong></div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div style="text-align: center; color: #ccc; padding: 40px;">
                            <i class="fa-solid fa-hourglass-empty" style="font-size: 2rem; display: block; margin-bottom: 10px;"></i>
                            No active trip sessions
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- ADDED: The Javascript logic to make the custom modal work -->
    <script>
        function confirmDeactivate(event, url) {
            // Prevent the link from firing right away
            event.preventDefault();

            // Trigger the beautiful SweetAlert modal
            Swal.fire({
                title: 'Deactivate this session?',
                text: "It will no longer be available for employee entry.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e74c3c', // Matches your red deactivate button color
                cancelButtonColor: '#2F4F2F', // Matches your dark green theme color
                confirmButtonText: 'Yes, deactivate it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    // If the user clicks "Yes", redirect to the deactivation URL
                    window.location.href = url;
                }
            });
        }

        // --- DEPARTURE TIME FILTERING & MANUAL TOGGLE ---
        const tripTypeSelect = document.getElementById('trip_type_select');
        const tripTimeSelect = document.getElementById('trip_time_select');
        const tripTimeManual = document.getElementById('trip_time_manual');
        const allTimeOptions = Array.from(tripTimeSelect.options).slice(1); // Exclude first placeholder option

        function filterTripTimes() {
            const selectedType = tripTypeSelect.value;
            
            // Handle Special Trip: Show Input, Hide Dropdown
            if (selectedType === 'Special') {
                tripTimeSelect.style.display = 'none';
                tripTimeSelect.disabled = true;
                tripTimeSelect.removeAttribute('required');

                tripTimeManual.style.display = 'block';
                tripTimeManual.disabled = false;
                tripTimeManual.setAttribute('required', 'required');
                tripTimeManual.focus(); // Auto focus for easier typing
            } else {
                // Regular Trip: Show Dropdown, Hide Input
                tripTimeSelect.style.display = 'block';
                tripTimeSelect.disabled = false;
                tripTimeSelect.setAttribute('required', 'required');
                tripTimeSelect.value = ""; 

                tripTimeManual.style.display = 'none';
                tripTimeManual.disabled = true;
                tripTimeManual.removeAttribute('required');

                // Filter dropdown options
                allTimeOptions.forEach(opt => {
                    const optType = opt.getAttribute('data-trip-type');
                    let isMatch = false;

                    if (selectedType === 'Incoming') {
                        isMatch = (optType === 'Incoming' || optType === 'Both');
                    } else if (selectedType === 'Outgoing') {
                        isMatch = (optType === 'Outgoing' || optType === 'Both');
                    }

                    if (isMatch) {
                        opt.style.display = "";
                        tripTimeSelect.appendChild(opt);
                    } else {
                        opt.style.display = "none";
                        // Note: In some browsers, hidden options might still be selectable via keyboard or if not removed from DOM.
                        // Removing/re-appending is safer for consistent UX.
                        if (opt.parentNode === tripTimeSelect) {
                            tripTimeSelect.removeChild(opt);
                        }
                    }
                });
            }
        }

        tripTypeSelect.addEventListener('change', filterTripTimes);
        
        // Run once on load to establish initial state
        window.addEventListener('DOMContentLoaded', filterTripTimes);
    </script>
</body>

</html>