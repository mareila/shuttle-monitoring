<?php
include 'auth_check.php';
include '../db.php';

// --- FORM & ACTION HANDLING ---

// A) Deletion Logic
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $message = "";
    $is_error = false;
    if (isset($_GET['delete_driver'])) {
        $id = (int)$_GET['delete_driver'];
        if ($conn->query("DELETE FROM drivers WHERE id=$id")) {
            $message = "Driver deleted.";
        } else {
            $message = "Error.";
            $is_error = true;
        }
    } elseif (isset($_GET['delete_vehicle'])) {
        $id = (int)$_GET['delete_vehicle'];
        if ($conn->query("DELETE FROM vehicles WHERE id=$id")) {
            $message = "Vehicle deleted.";
        } else {
            $message = "Error.";
            $is_error = true;
        }
    } elseif (isset($_GET['delete_guard'])) {
        $id = (int)$_GET['delete_guard'];
        if ($conn->query("DELETE FROM guards WHERE id=$id")) {
            $message = "Guard deleted.";
        } else {
            $message = "Error.";
            $is_error = true;
        }
    }
    if (!empty($message)) {
        $_SESSION['message'] = $message;
        $_SESSION['is_error'] = $is_error;
        header("Location: manage.php");
        exit();
    }
}

// B) Addition Logic 
if (isset($_POST['add_resource'])) {
    $message = "";
    $is_error = false;
    $type = $_POST['add_type'];
    $val1 = mysqli_real_escape_string($conn, $_POST['value1']);
    $val2 = mysqli_real_escape_string($conn, $_POST['value2']);

    if ($type == 'driver') {
        $sql = "INSERT INTO drivers (name) VALUES ('$val1')";
    } elseif ($type == 'vehicle') {
        $sql = "INSERT INTO vehicles (plate_number) VALUES ('$val1')";
    } elseif ($type == 'guard') {
        $sql = "INSERT INTO guards (name, signature_file) VALUES ('$val1', '$val2')";
    }

    if ($conn->query($sql) === TRUE) {
        $message = "New " . ucfirst($type) . " added successfully!";
    } else {
        $message = "Error: " . $conn->error;
        $is_error = true;
    }

    $_SESSION['message'] = $message;
    $_SESSION['is_error'] = $is_error;
    header("Location: manage.php");
    exit();
}

// C) Data Fetching
$drivers = $conn->query("SELECT * FROM drivers ORDER BY name ASC");
$vehicles = $conn->query("SELECT * FROM vehicles ORDER BY plate_number ASC");
$guards = $conn->query("SELECT * FROM guards ORDER BY name ASC");

// D) Message Handling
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
    <title>Manage Resources - John Hay Hotels</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* --- ENHANCED INTERACTIVE THEME --- */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #EBE5CE;
            margin: 0;
            padding: 0;
            color: #2F4F2F;
        }

        .main-content {
            margin-left: 280px;
            padding: 50px 60px;
            min-height: 100vh;
            box-sizing: border-box;
        }

        h1 {
            
            color: #2F4F2F;
            font-size: 3rem;
            margin: 0;
            margin-bottom: 40px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.05);
        }

        .manage-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 40px;
        }

        .card {
            background: #FFFFFF;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(47, 79, 47, 0.08);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 1px solid rgba(200, 170, 110, 0.2);
            position: relative;
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-12px);
            box-shadow: 0 20px 40px rgba(47, 79, 47, 0.15);
            border-color: #C8AA6E;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: #C8AA6E;
            transition: height 0.3s ease;
        }

        .card:hover::before { height: 8px; }

        .card h3 {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 1.6rem;
            margin: 0 0 25px 0;
            border-bottom: 2px solid #f8f2da;
            padding-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: #1a2d28;
        }

        input, select {
            width: 100%;
            padding: 14px 18px;
            margin-bottom: 20px;
            border-radius: 10px;
            border: 2px solid #eee;
            box-sizing: border-box;
            font-size: 1rem;
            transition: all 0.3s ease;
            background-color: #fafafa;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #C8AA6E;
            background-color: #fff;
            box-shadow: 0 0 0 4px rgba(200, 170, 110, 0.1);
            transform: scale(1.01);
        }

        button {
            width: 100%;
            padding: 16px;
            background-color: #2F4F2F;
            color: #FFFFFF;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(47, 79, 47, 0.2);
        }

        button:hover {
            background-color: #1a2d28;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(47, 79, 47, 0.3);
        }

        .view-btn {
            background-color: #fcfcfc;
            color: #2F4F2F;
            border: 2px solid #eee;
            margin-bottom: 15px;
            box-shadow: none;
        }

        .view-btn:hover {
            background-color: #f8f2da;
            border-color: #C8AA6E;
            color: #1a2d28;
        }

        .modal {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background-color: rgba(26, 45, 40, 0.6);
            backdrop-filter: blur(8px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        .modal.active { display: flex; animation: fadeIn 0.3s ease; }

        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

        .modal-content {
            background-color: #fff;
            padding: 40px;
            border-radius: 20px;
            width: 90%;
            max-width: 550px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.3);
            position: relative;
            animation: slideUp 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        @keyframes slideUp { from { transform: translateY(50px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #f8f2da;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .modal-header h2 { margin: 0; color: #2F4F2F; font-family: 'Playfair Display', serif; font-size: 1.8rem; }

        .close-modal-btn {
            background: #f8f2da;
            border: none;
            font-size: 1.2rem;
            color: #C8AA6E;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .close-modal-btn:hover { background: #C8AA6E; color: #fff; transform: rotate(90deg); }

        .resource-list li {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 10px;
            border-bottom: 1px solid #f0f0f0;
        }

        .delete-btn { color: #e74c3c; padding: 8px; transition: all 0.2s; cursor: pointer; }
        .delete-btn:hover { transform: scale(1.2); }

        /* Confirmation Button specific */
        #confirm-delete-link {
            background-color: #e74c3c;
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            font-weight: bold;
            flex: 1;
            height: 50px;
            transition: 0.3s;
        }
        #confirm-delete-link:hover { background-color: #c0392b; transform: translateY(-2px); }

        .toast-modal {
            position: fixed; top: 40px; left: 50%; transform: translateX(-50%);
            padding: 18px 40px; border-radius: 15px; box-shadow: 0 15px 30px rgba(0,0,0,0.2);
            font-size: 1.1rem; font-weight: 700; z-index: 9999; border-left: 8px solid;
            animation: toastIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        @keyframes toastIn { from { top: -100px; opacity: 0; } to { top: 40px; opacity: 1; } }
        .toast-modal.success { background-color: #fff; color: #2F4F2F; border-left-color: #2ecc71; }
        .toast-modal.error { background-color: #fff; color: #c0392b; border-left-color: #e74c3c; }
    </style>
</head>

<body>

    <?php include '../includes/sidebar.php'; ?>

    <?php if ($session_message): ?>
        <div id="flash-modal" class="toast-modal <?php echo $session_is_error ? 'error' : 'success'; ?>"><?php echo $session_message; ?></div>
    <?php endif; ?>

    <div class="main-content">
        <h1>Manage Resources</h1>

        <div class="manage-grid">
            <div class="card">
                <h3><i class="fa-solid fa-list"></i> View Existing Data</h3>
                <button class="view-btn" data-modal-target="#drivers-modal">View All Drivers</button>
                <button class="view-btn" data-modal-target="#vehicles-modal">View All Vehicles</button>
                <button class="view-btn" data-modal-target="#guards-modal">View All Guards</button>
            </div>

            <div class="card">
                <h3><i class="fa-solid fa-plus"></i> Add New Resource</h3>
                <form method="post">
                    <select name="add_type" id="add_type">
                        <option value="driver">Add Driver</option>
                        <option value="vehicle">Add Vehicle</option>
                        <option value="guard">Add Guard</option>
                    </select>
                    <input type="text" name="value1" placeholder="Enter Name or Plate Number" required>
                    <input type="text" name="value2" id="sig_input" placeholder="Signature file (e.g. sig.png)" style="display:none;">
                    <button type="submit" name="add_resource">Add Resource</button>
                </form>
            </div>
        </div>
    </div>

    <!-- VIEW MODALS -->
    <div class="modal" id="drivers-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Existing Drivers</h2>
                <button class="close-modal-btn">&times;</button>
            </div>
            <ul class="resource-list">
                <?php $drivers->data_seek(0);
                while ($row = $drivers->fetch_assoc()): ?>
                    <li><span><?php echo htmlspecialchars($row['name']); ?></span><a href="#" class="delete-btn" onclick="showDeletePrompt(event, 'manage.php?delete_driver=<?php echo $row['id']; ?>')"><i class="fa-solid fa-trash"></i></a></li>
                <?php endwhile; ?>
            </ul>
        </div>
    </div>

    <div class="modal" id="vehicles-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Existing Vehicles</h2>
                <button class="close-modal-btn">&times;</button>
            </div>
            <ul class="resource-list">
                <?php $vehicles->data_seek(0);
                while ($row = $vehicles->fetch_assoc()): ?>
                    <li><span><?php echo htmlspecialchars($row['plate_number']); ?></span><a href="#" class="delete-btn" onclick="showDeletePrompt(event, 'manage.php?delete_vehicle=<?php echo $row['id']; ?>')"><i class="fa-solid fa-trash"></i></a></li>
                <?php endwhile; ?>
            </ul>
        </div>
    </div>

    <div class="modal" id="guards-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Existing Guards</h2>
                <button class="close-modal-btn">&times;</button>
            </div>
            <ul class="resource-list">
                <?php $guards->data_seek(0);
                while ($row = $guards->fetch_assoc()): ?>
                    <li><span><?php echo htmlspecialchars($row['name']); ?></span><a href="#" class="delete-btn" onclick="showDeletePrompt(event, 'manage.php?delete_guard=<?php echo $row['id']; ?>')"><i class="fa-solid fa-trash"></i></a></li>
                <?php endwhile; ?>
            </ul>
        </div>
    </div>

    <!-- CUSTOM SYSTEM DELETE CONFIRMATION MODAL -->
    <div class="modal" id="delete-confirm-modal">
        <div class="modal-content" style="max-width: 450px; text-align: center; border-top: 6px solid #e74c3c;">
            <div style="font-size: 3.5rem; color: #e74c3c; margin-bottom: 15px;">
                <i class="fa-solid fa-circle-exclamation"></i>
            </div>
            <h2 style="font-family: 'Playfair Display', serif; color: #1a2d28; margin-bottom: 10px;">Are you sure?</h2>
            <p style="color: #666; margin-bottom: 25px;">This action is permanent and cannot be undone.</p>
            
            <div style="display: flex; gap: 15px;">
                <button type="button" id="cancel-delete-btn" style="flex: 1; background: #f0f0f0; color: #333; height: 50px;">
                    CANCEL
                </button>
                <a id="confirm-delete-link" href="#">
                    DELETE
                </a>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('add_type').addEventListener('change', function() {
            document.getElementById('sig_input').style.display = (this.value === 'guard') ? 'block' : 'none';
        });

        // Modal Logic
        const openModalButtons = document.querySelectorAll('[data-modal-target]');
        const closeModalButtons = document.querySelectorAll('.close-modal-btn');

        openModalButtons.forEach(button => {
            button.addEventListener('click', () => {
                document.querySelector(button.dataset.modalTarget).classList.add('active');
            });
        });

        closeModalButtons.forEach(button => {
            button.addEventListener('click', () => {
                button.closest('.modal').classList.remove('active');
            });
        });

        // --- CUSTOM DELETE LOGIC ---
        function showDeletePrompt(event, url) {
            event.preventDefault();
            const deleteModal = document.getElementById('delete-confirm-modal');
            const confirmLink = document.getElementById('confirm-delete-link');
            confirmLink.href = url;
            deleteModal.classList.add('active');
        }

        document.getElementById('cancel-delete-btn').addEventListener('click', () => {
            document.getElementById('delete-confirm-modal').classList.remove('active');
        });

        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.classList.remove('active');
            }
        }

        const flashModal = document.getElementById('flash-modal');
        if (flashModal) {
            setTimeout(() => {
                flashModal.classList.add('fade-out');
            }, 3000);
        }
    </script>
</body>

</html>