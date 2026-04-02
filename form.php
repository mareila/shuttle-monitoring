<?php
include 'db.php';
include 'includes/audit_log.php';

// Get trip type from URL
$type = isset($_GET['type']) ? $_GET['type'] : 'Incoming';

// Fetch Active Session for this type
$session_query = $conn->query("SELECT * FROM trip_sessions WHERE trip_type='$type' AND status='active' ORDER BY created_at DESC LIMIT 1");
$active_session = ($session_query && $session_query->num_rows > 0) ? $session_query->fetch_assoc() : null;

$submission_success = false;

// Fetch Departments for dropdown
$departments_query = $conn->query("SELECT * FROM departments ORDER BY name ASC");
$depts = [];
if ($departments_query) {
    while ($row = $departments_query->fetch_assoc()) {
        $depts[] = $row['name'];
    }
}

// Handle Form Submission
if (isset($_POST['submit_trip']) && $active_session) {
    $emp_name = mysqli_real_escape_string($conn, $_POST['employee_name']);
    $dept = mysqli_real_escape_string($conn, $_POST['department']);
    $session_id = $active_session['id'];

    $sql = "INSERT INTO trip_entries (trip_session_id, employee_name, department) 
            VALUES ($session_id, '$emp_name', '$dept')";

    if ($conn->query($sql) === TRUE) {
        $submission_success = true;
        logActivity($conn, 'create', "Employee entry: $emp_name ($dept) for $type trip session #$session_id");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Playfair+Display:wght@700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">

<style>
    /* --- PREMIUM HOTEL AESTHETIC --- */
    body {
        background: linear-gradient(rgba(26, 57, 50, 0.6), rgba(20, 40, 35, 0.6)),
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

    nav {
        background: rgba(26, 45, 40, 0.95) !important;
        backdrop-filter: blur(10px);
        border-bottom: 3px solid #C8AA6E !important;
    }

    .form-wrapper {
        flex: 1;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 60px 20px;
    }

    .form-card {
        /* Glassmorphism Effect */
        background: rgba(255, 255, 255, 0.05) !important;
        /* Very light tint */
        backdrop-filter: blur(20px) saturate(180%) !important;
        /* The 'Frost' effect */
        -webkit-backdrop-filter: blur(20px) saturate(180%) !important;
        /* Safari support */

        width: 100%;
        max-width: 900px;
        border-radius: 24px;
        padding: 0;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
        /* Deeper shadow for depth */
        position: relative;
        overflow: hidden;
        /* Subtle border to define the glass edge */
        border: 1px solid rgba(255, 255, 255, 0.1);

        color: #E2D7C6;
        animation: slideUpFade 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        opacity: 0;
        transform: translateY(30px);
    }

    @keyframes slideUpFade {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .form-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 40px 50px 30px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        background: rgba(255, 255, 255, 0.03) !important;
    }

    /* FIX: Header Text Visibility */
    .form-header h2 {
        font-weight: 800;
        color: #C8AA6E !important;
        margin: 0;
        font-size: 2rem;
    }

    .form-header h2 span {
        color: #ffffff !important;
        opacity: 0.8;
        font-size: 1rem;
        display: block;
        font-weight: 400;
        letter-spacing: 1px;
    }

    .type-badge {
        width: 60px;
        height: 60px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.6rem;
        border: 1px solid rgba(255, 255, 255, 0.12);
    }

    .type-badge.incoming {
        color: #2ecc71;
        background: rgba(46, 204, 113, 0.08);
    }

    .type-badge.outgoing {
        color: #ff9800;
        background: rgba(230, 81, 0, 0.08);
    }

    .type-badge.special {
        color: #bb86fc;
        background: rgba(155, 89, 182, 0.08);
    }

    .session-summary {
        background: rgba(200, 170, 110, 0.1);
        border: 1px solid rgba(200, 170, 110, 0.2);
        border-radius: 20px;
        padding: 25px;
        margin: 30px 50px 0;
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }

    .summary-item {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .summary-item label {
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        opacity: 0.9;
    }

    .summary-item span {
        font-weight: 900;
        font-size: 1.25rem;
        color: #fff;
    }

    .form-body {
        padding: 40px 50px 55px;
    }

    .section-label {
        font-size: 0.95rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: #C8AA6E;
        margin: 20px 0 15px;
        font-weight: 800;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-group label {
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        color: rgba(226, 215, 198, 0.85);
        margin-bottom: 12px;
        display: block;
        font-weight: 700;
    }

    .form-group input {
        width: 100%;
        padding: 18px 22px;
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 16px;
        background: rgba(255, 255, 255, 0.06);
        color: #fff;
        font-size: 1.1rem;
        box-sizing: border-box;
        transition: 0.3s;
    }

    .form-group input:focus {
        border-color: rgba(200, 170, 110, 0.5);
        background: rgba(255, 255, 255, 0.1);
        outline: none;
    }

    .submit-btn {
        background: rgba(200, 170, 110, 0.2);
        color: #C8AA6E;
        font-weight: 800;
        padding: 22px 50px;
        border: 1px solid rgba(200, 170, 110, 0.4);
        border-radius: 60px;
        cursor: pointer;
        width: 100%;
        font-size: 1.2rem;
        text-transform: uppercase;
        letter-spacing: 3px;
        margin-top: 30px;
        transition: 0.4s;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
    }

    .submit-btn:hover:not(:disabled) {
        background: rgba(200, 170, 110, 0.4);
        color: #fff;
        transform: translateY(-3px);
    }

    .submit-btn:disabled {
        opacity: 0.3;
        cursor: not-allowed;
    }

    /* FIX: Error Card Colors */
    .error-card {
        text-align: center;
        padding: 60px 40px;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .error-card i {
        font-size: 4rem;
        margin-bottom: 20px;
        color: #ff6b6b;
        opacity: 0.8;
    }

    .error-card h2 {
        color: #C8AA6E !important;
        font-size: 2.2rem;
        margin-bottom: 15px;
        font-weight: 800;
    }

    .error-card p {
        color: #E2D7C6 !important;
        font-size: 1.1rem;
        line-height: 1.6;
        margin: 5px 0;
    }

    .guard-info {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-top: 20px;
        padding: 15px;
        background: rgba(0, 0, 0, 0.2);
        border-radius: 15px;
    }

    .guard-info img {
        max-height: 50px;
        filter: brightness(0) invert(1);
    }

    .success-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(10, 20, 16, 0.6);
        backdrop-filter: blur(20px);
        display: none;
        justify-content: center;
        align-items: center;
        z-index: 9999;
    }

    .success-card {
        background: rgba(255, 255, 255, 0.1);
        padding: 55px 50px;
        border-radius: 28px;
        text-align: center;
        max-width: 480px;
        width: 90%;
        border: 1px solid rgba(255, 255, 255, 0.15);
        animation: popIn 0.5s ease;
    }

    @keyframes popIn {
        0% {
            transform: scale(0.8);
            opacity: 0;
        }

        100% {
            transform: scale(1);
            opacity: 1;
        }
    }

    .success-icon {
        font-size: 4rem;
        color: #2ecc71;
        margin-bottom: 15px;
    }

    @media (max-width: 768px) {
        .session-summary {
            grid-template-columns: 1fr 1fr;
            margin: 30px 20px 0;
        }

        .form-header,
        .form-body {
            padding: 30px 20px;
        }
    }
</style>

<!-- Success Overlay -->
<div class="success-overlay" id="successModal" <?php echo $submission_success ? 'style="display: flex;"' : ''; ?>>
    <div class="success-card">
        <div class="success-icon"><i class="fa-solid fa-circle-check"></i></div>
        <h2 style="font-family:'Great Vibes'; font-size: 3rem; color: #E2D7C6; margin-bottom: 10px;">Thank You!</h2>
        <p style="color: #eaeaea; font-size: 1.1rem;">Your trip session entry has been successfully recorded.</p>
        <p style="margin-top: 20px; font-size: 0.8rem; opacity: 0.5;">Redirecting in <span id="timer">3</span>s...</p>
        <a href="index.php" class="submit-btn" style="margin-top: 25px; padding: 15px; font-size: 0.9rem;">Return Home Now</a>
    </div>
</div>

<div class="form-wrapper">
    <div class="form-card">
        <div class="form-header">
            <div style="display: flex; align-items: center; gap: 20px;">
                <div class="type-badge <?php echo strtolower($type); ?>">
                    <i class="fa-solid <?php echo $type == 'Incoming' ? 'fa-arrow-right-to-bracket' : ($type == 'Outgoing' ? 'fa-arrow-right-from-bracket' : 'fa-star'); ?>"></i>
                </div>
                <h2><?php echo $type; ?> Trip <span>Shuttle Record Entry</span></h2>
            </div>
            <a href="index.php" style="color: #fff; text-decoration: none; font-weight: 700; font-size: 0.8rem; text-transform: uppercase;"><i class="fa-solid fa-arrow-left"></i> Back</a>
        </div>

        <?php if ($active_session): ?>
            <!-- Session Summary Card -->
            <div class="session-summary">
                <div class="summary-item"><label>Driver</label><span><?php echo htmlspecialchars($active_session['driver_name']); ?></span></div>
                <div class="summary-item"><label>Plate Number</label><span><?php echo htmlspecialchars($active_session['plate_number']); ?></span></div>
                <div class="summary-item"><label>Schedule</label><span><?php echo htmlspecialchars($active_session['trip_time']); ?></span></div>
                <div class="summary-item"><label>Active Since</label><span><?php echo date('h:i A', strtotime($active_session['created_at'])); ?></span></div>
            </div>

            <div class="form-body">
                <form method="POST">
                    <div class="section-label"><i class="fa-solid fa-user-tag"></i> Personal Information</div>

                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="employee_name" placeholder="Enter your full name" required autofocus>
                    </div>

                    <div class="form-group">
                        <label>Department</label>
                        <select name="department" required style="width: 100%; padding: 18px 22px; border: 1px solid rgba(255, 255, 255, 0.12); border-radius: 16px; background: rgba(255, 255, 255, 0.06); color: #fff; font-size: 1.1rem; box-sizing: border-box; cursor: pointer; appearance: none; -webkit-appearance: none;">
                            <option value="" disabled selected>— Select your department —</option>
                            <?php foreach ($depts as $deptName): ?>
                                <option value="<?php echo htmlspecialchars($deptName); ?>" style="background: #1A2D28; color: #fff;"><?php echo htmlspecialchars($deptName); ?></option>
                            <?php endforeach; ?>
                            <?php if (empty($depts)): ?>
                                <option disabled>No departments added yet</option>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="section-label"><i class="fa-solid fa-shield-check"></i> Authorization</div>
                    <div class="guard-info">
                        <div style="flex: 1;">
                            <label style="font-size: 0.85rem; text-transform: uppercase; color: #888; font-weight: 800;">Guard on Duty</label>
                            <div style="font-weight: 700; color: #C8AA6E;"><?php echo htmlspecialchars($active_session['guard_name']); ?></div>
                        </div>
                        <?php if ($active_session['guard_sig']): ?>
                            <img src="assets/signatures/<?php echo $active_session['guard_sig']; ?>" alt="Signature">
                        <?php endif; ?>
                    </div>

                    <button type="submit" name="submit_trip" class="submit-btn">
                        Submit Entry <i class="fa-solid fa-arrow-right" style="margin-left: 10px;"></i>
                    </button>
                </form>
            </div>
        <?php else: ?>
            <div class="error-card">
                <i class="fa-solid fa-calendar-xmark"></i>
                <h2>No Active Trip Found</h2>
                <p>There is currently no active **<?php echo $type; ?>** trip session set up.</p>
                <p>Please coordinate with the **Guard on Duty** or **Admin** to start a session before attempts to log in.</p>
                <a href="index.php" class="submit-btn" style="text-decoration: none; margin-top: 40px; width: auto; min-width: 250px;">Return Home</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    <?php if ($submission_success): ?>
        let count = 3;
        const redirectTimer = setInterval(() => {
            count--;
            const timerElement = document.getElementById('timer');
            if (timerElement) timerElement.textContent = count;

            if (count <= 0) {
                clearInterval(redirectTimer);
                window.location.href = 'index.php';
            }
        }, 1000);
    <?php endif; ?>
</script>

