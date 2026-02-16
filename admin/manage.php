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
        /* Apply font to EVERYTHING */

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #EBE5CE;
            margin: 0;
            padding: 0;
            color: #2F4F2F;

        }

        .main-content {
            margin-left: 280px;
            /* Width of sidebar */
            padding: 50px 60px;
            min-height: 100vh;
            box-sizing: border-box;
        }

        h1 {
            font-weight: 800;
            color: #2F4F2F;
            /* Forest Green */
            font-size: 3rem;
            margin: 0;
            margin-bottom: 40px;
        }

        .manage-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
        }

        .card {
            background: #FFFFFF;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        /* Card headers use the same font stack */
        .card h3 {
            font-size: 1.5rem;
            margin: 0 0 20px 0;
            border-bottom: 1px solid #eee;
            padding-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
        }

        input,
        select {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 15px;
            border-radius: 6px;
            border: 1px solid #ccc;
            box-sizing: border-box;
            font-size: 1rem;
        }

        input:focus {
            outline: none;
            border-color: #2F4F2F;
            box-shadow: 0 0 0 2px rgba(47, 79, 47, 0.2);
        }

        button {
            width: 100%;
            padding: 14px;
            background-color: #2F4F2F;
            color: #FFFFFF;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #1a2d28;
        }

        .view-btn {
            background-color: #f0f0f0;
            color: #333;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .view-btn:hover {
            background-color: #e0e0e0;
        }

        /* --- MODAL STYLES --- */
        .modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background-color: #fff;
            padding: 30px;
            border-radius: 12px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.2);
            position: relative;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 1px solid #eee;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .modal-header h2 {
            margin: 0;
            color: #2F4F2F;
            font-size: 1.8rem;
            font-weight: bold;
        }

        .close-modal-btn {
            background: none;
            border: none;
            font-size: 2rem;
            color: #888;
            cursor: pointer;
            line-height: 0.8;
            padding: 5px;
            margin-top: -5px;
            transition: color 0.3s;
        }

        .resource-list {
            list-style: none;
            padding: 0;
            margin: 0;
            max-height: 40vh;
            overflow-y: auto;
        }

        .resource-list li {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 5px;
            border-bottom: 1px solid #f0f0f0;
        }

        .toast-modal {
            position: fixed;
            top: 30px;
            left: 50%;
            transform: translateX(-50%);
            padding: 16px 30px;
            border-radius: 50px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
            font-size: 1rem;
            font-weight: 600;
            z-index: 9999;
            opacity: 1;
            transition: all 0.5s ease-in-out;
        }

        .toast-modal.success {
            background-color: #d9eae5;
            color: #2F4F2F;
            border: 1px solid #b2c9c4;
        }

        .toast-modal.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .toast-modal.fade-out {
            opacity: 0;
            visibility: hidden;
            transform: translateX(-50%) translateY(-20px);
        }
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

    <!-- MODALS -->
    <div class="modal" id="drivers-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Existing Drivers</h2>
                <button class="close-modal-btn">&times;</button>
            </div>
            <ul class="resource-list">
                <?php $drivers->data_seek(0);
                while ($row = $drivers->fetch_assoc()): ?>
                    <li><span><?php echo htmlspecialchars($row['name']); ?></span><a href="manage.php?delete_driver=<?php echo $row['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure?')"><i class="fa-solid fa-trash"></i></a></li>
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
                    <li><span><?php echo htmlspecialchars($row['plate_number']); ?></span><a href="manage.php?delete_vehicle=<?php echo $row['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure?')"><i class="fa-solid fa-trash"></i></a></li>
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
                    <li><span><?php echo htmlspecialchars($row['name']); ?></span><a href="manage.php?delete_guard=<?php echo $row['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure?')"><i class="fa-solid fa-trash"></i></a></li>
                <?php endwhile; ?>
            </ul>
        </div>
    </div>

    <script>
        document.getElementById('add_type').addEventListener('change', function() {
            document.getElementById('sig_input').style.display = (this.value === 'guard') ? 'block' : 'none';
        });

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