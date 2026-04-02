<?php
include 'auth_check.php';
include '../db.php';
include '../includes/audit_log.php';

// --- FORM & ACTION HANDLING ---

// A) Deletion Logic
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $message = "";
    $is_error = false;
    if (isset($_GET['delete_driver'])) {
        $id = (int)$_GET['delete_driver'];
        if ($conn->query("DELETE FROM drivers WHERE id=$id")) {
            $message = "Driver deleted.";
            logActivity($conn, 'delete', "Deleted driver (ID: $id)");
        }
        else {
            $message = "Error.";
            $is_error = true;
        }
    }
    elseif (isset($_GET['delete_vehicle'])) {
        $id = (int)$_GET['delete_vehicle'];
        if ($conn->query("DELETE FROM vehicles WHERE id=$id")) {
            $message = "Vehicle deleted.";
            logActivity($conn, 'delete', "Deleted vehicle (ID: $id)");
        }
        else {
            $message = "Error.";
            $is_error = true;
        }
    }
    elseif (isset($_GET['delete_guard'])) {
        $id = (int)$_GET['delete_guard'];
        if ($conn->query("DELETE FROM guards WHERE id=$id")) {
            $message = "Guard deleted.";
            logActivity($conn, 'delete', "Deleted guard (ID: $id)");
        }
        else {
            $message = "Error.";
            $is_error = true;
        }
    }
    elseif (isset($_GET['delete_departure'])) {
        $id = (int)$_GET['delete_departure'];
        if ($conn->query("DELETE FROM departure_times WHERE id=$id")) {
            $message = "Departure time deleted.";
            logActivity($conn, 'delete', "Deleted departure time (ID: $id)");
        }
        else {
            $message = "Error.";
            $is_error = true;
        }
    }
    elseif (isset($_GET['delete_user'])) {
        $id = (int)$_GET['delete_user'];
        // Prevent deleting the main superadmin account
        $check = $conn->query("SELECT username FROM admins WHERE id=$id");
        if ($check && $check->num_rows > 0) {
            $u_row = $check->fetch_assoc();
            if ($u_row['username'] === 'superadmin') {
                $message = "Cannot delete the main superadmin account.";
                $is_error = true;
            } else {
                if ($conn->query("DELETE FROM admins WHERE id=$id")) {
                    $message = "User deleted.";
                    logActivity($conn, 'delete', "Deleted user (ID: $id)");
                }
                else {
                    $message = "Error.";
                    $is_error = true;
                }
            }
        }
    }
    elseif (isset($_GET['delete_department'])) {
        $id = (int)$_GET['delete_department'];
        if ($conn->query("DELETE FROM departments WHERE id=$id")) {
            $message = "Department deleted.";
            logActivity($conn, 'delete', "Deleted department (ID: $id)");
        }
        else {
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
    }
    elseif ($type == 'vehicle') {
        $sql = "INSERT INTO vehicles (plate_number) VALUES ('$val1')";
    }
    elseif ($type == 'guard') {
        $sig_filename = '';
        if (isset($_FILES['sig_file']) && $_FILES['sig_file']['error'] == 0) {
            $ext = pathinfo($_FILES['sig_file']['name'], PATHINFO_EXTENSION);
            $sig_filename = 'sig_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
            
            $target_dir = "../assets/signatures/";
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            
            move_uploaded_file($_FILES['sig_file']['tmp_name'], $target_dir . $sig_filename);
        }
        $sql = "INSERT INTO guards (name, signature_file) VALUES ('$val1', '$sig_filename')";
    }
    elseif ($type == 'departure') {
        $display = mysqli_real_escape_string($conn, $_POST['value2']);
        $trip_type = mysqli_real_escape_string($conn, $_POST['departure_trip_type'] ?? 'Both');
        $sql = "INSERT INTO departure_times (time_value, display_label, trip_type) VALUES ('$val1', '$display', '$trip_type')";
    }
    elseif ($type == 'user') {
        $hash = password_hash($val2, PASSWORD_DEFAULT);
        $email = mysqli_real_escape_string($conn, $_POST['user_email'] ?? '');
        $sql = "INSERT INTO admins (username, password, email) VALUES ('$val1', '$hash', '$email')";
    }
    elseif ($type == 'department') {
        $sql = "INSERT INTO departments (name) VALUES ('$val1')";
    }

    if ($conn->query($sql) === TRUE) {
        $message = "New " . ucfirst($type) . " added successfully!";
        logActivity($conn, 'create', "Added new $type: '$val1'");
    }
    else {
        $message = "Error: " . $conn->error;
        $is_error = true;
    }

    $_SESSION['message'] = $message;
    $_SESSION['is_error'] = $is_error;
    header("Location: manage.php");
    exit();
}

// B2) Update Logic
if (isset($_POST['update_resource'])) {
    $message = "";
    $is_error = false;
    $edit_type = $_POST['edit_type'];
    $edit_id = (int)$_POST['edit_id'];

    if ($edit_type == 'driver') {
        $name = mysqli_real_escape_string($conn, $_POST['edit_value1']);
        $sql = "UPDATE drivers SET name='$name' WHERE id=$edit_id";
    } elseif ($edit_type == 'vehicle') {
        $plate = mysqli_real_escape_string($conn, $_POST['edit_value1']);
        $sql = "UPDATE vehicles SET plate_number='$plate' WHERE id=$edit_id";
    } elseif ($edit_type == 'guard') {
        $name = mysqli_real_escape_string($conn, $_POST['edit_value1']);
        $sig_update_sql = "";
        
        if (isset($_FILES['edit_sig_file']) && $_FILES['edit_sig_file']['error'] == 0) {
            $ext = pathinfo($_FILES['edit_sig_file']['name'], PATHINFO_EXTENSION);
            $sig_filename = 'sig_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
            
            $target_dir = "../assets/signatures/";
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            
            if (move_uploaded_file($_FILES['edit_sig_file']['tmp_name'], $target_dir . $sig_filename)) {
                // Optional: Delete old signature file
                $old_sig_res = $conn->query("SELECT signature_file FROM guards WHERE id=$edit_id");
                if ($old_sig_res && $old_row = $old_sig_res->fetch_assoc()) {
                    if (!empty($old_row['signature_file']) && file_exists($target_dir . $old_row['signature_file'])) {
                        unlink($target_dir . $old_row['signature_file']);
                    }
                }
                $sig_update_sql = ", signature_file='$sig_filename'";
            }
        }
        $sql = "UPDATE guards SET name='$name' $sig_update_sql WHERE id=$edit_id";
    } elseif ($edit_type == 'departure') {
        $time_val = mysqli_real_escape_string($conn, $_POST['edit_value1']);
        $display = mysqli_real_escape_string($conn, $_POST['edit_value2']);
        $trip = mysqli_real_escape_string($conn, $_POST['edit_trip_type']);
        $sql = "UPDATE departure_times SET time_value='$time_val', display_label='$display', trip_type='$trip' WHERE id=$edit_id";
    } elseif ($edit_type == 'user') {
        $username = mysqli_real_escape_string($conn, $_POST['edit_value1']);
        $email = mysqli_real_escape_string($conn, $_POST['edit_value2']);
        // Prevent renaming main superadmin from here, or rename it safely
        $check = $conn->query("SELECT username FROM admins WHERE id=$edit_id");
        $u_row = $check->fetch_assoc();
        
        // If the user being edited is the current logged-in user, update session
        if ($u_row['username'] === $_SESSION['admin_name']) {
            $_SESSION['admin_name'] = $username;
        }

        if ($u_row['username'] === 'superadmin' && $username !== 'superadmin') {
            $message = "Cannot rename the main superadmin account.";
            $is_error = true;
        } else {
            $sql = "UPDATE admins SET username='$username', email='$email' WHERE id=$edit_id";
        }
    }
    elseif ($edit_type == 'department') {
        $name = mysqli_real_escape_string($conn, $_POST['edit_value1']);
        $sql = "UPDATE departments SET name='$name' WHERE id=$edit_id";
    }

    if (isset($sql) && $conn->query($sql) === TRUE) {
        $message = ucfirst($edit_type) . " updated successfully!";
        logActivity($conn, 'update', "Updated $edit_type (ID: $edit_id)");
    } else {
        $message = "Error: " . $conn->error;
        $is_error = true;
    }

    $_SESSION['message'] = $message;
    $_SESSION['is_error'] = $is_error;
    header("Location: manage.php");
    exit();
}

// C) Bulk CSV Import Logic
if (isset($_POST['import_csv'])) {
    $message = "";
    $is_error = false;
    $type = $_POST['import_type'];
    $imported_count = 0;

    if (isset($_FILES['csv_file']) && $_FILES['csv_file']['error'] == 0) {
        $filename = $_FILES['csv_file']['tmp_name'];
        if ($_FILES['csv_file']['size'] > 0) {
            $file = fopen($filename, "r");
            
            // Loop through each row
            while (($data = fgetcsv($file, 10000, ",")) !== FALSE) {
                // Assuming Name/Plate is always in the 1st column (index 0)
                $val = trim($data[0]);
                
                if (!empty($val)) {
                    $valEscaped = mysqli_real_escape_string($conn, $val);
                    if ($type == 'driver') {
                        $sql = "INSERT INTO drivers (name) VALUES ('$valEscaped')";
                    } elseif ($type == 'guard') {
                        $sql = "INSERT INTO guards (name, signature_file) VALUES ('$valEscaped', '')";
                    }
                    
                    if (isset($sql)) {
                        if ($conn->query($sql) === TRUE) {
                            $imported_count++;
                        }
                    }
                }
            }
            fclose($file);
            
            if ($imported_count > 0) {
                $message = "Successfully imported $imported_count " . ucfirst($type)."(s)!";
                logActivity($conn, 'create', "Bulk imported $imported_count $type(s) via CSV");
            } else {
                $message = "No valid records found in CSV.";
                $is_error = true;
            }
        }
    } else {
        $message = "Error uploading CSV file.";
        $is_error = true;
    }

    $_SESSION['message'] = $message;
    $_SESSION['is_error'] = $is_error;
    header("Location: manage.php");
    exit();
}

// D) Admin Credentials Update Logic (Username + Email)
if (isset($_POST['update_credentials'])) {
    $message = "";
    $is_error = false;
    $current_username = $_SESSION['admin_name'];
    $new_username = trim(mysqli_real_escape_string($conn, $_POST['new_username']));
    $new_email = trim(mysqli_real_escape_string($conn, $_POST['new_email']));

    // Validation: username is required
    if (empty($new_username)) {
        $message = "Username is required.";
        $is_error = true;
    }
    // Validation: email format (if provided)
    elseif (!empty($new_email) && !filter_var($_POST['new_email'], FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format.";
        $is_error = true;
    }
    // Validation: check uniqueness if username changed
    elseif ($new_username !== $current_username) {
        $check = $conn->query("SELECT id FROM admins WHERE username='$new_username' LIMIT 1");
        if ($check && $check->num_rows > 0) {
            $message = "Username '$new_username' already exists. Please choose another.";
            $is_error = true;
        }
    }

    if (!$is_error) {
        $sql = "UPDATE admins SET username='$new_username', email='$new_email' WHERE username='$current_username'";
        if ($conn->query($sql) === TRUE) {
            // Update session with new username
            $_SESSION['admin_name'] = $new_username;
            $old = $current_username;
            $message = "Credentials updated successfully!";
            logActivity($conn, 'update', "Updated credentials for '$old' → username: '$new_username', email: '$new_email'");
        } else {
            $message = "Error updating credentials: " . $conn->error;
            $is_error = true;
        }
    }

    $_SESSION['message'] = $message;
    $_SESSION['is_error'] = $is_error;
    header("Location: manage.php");
    exit();
}

// E) Data Fetching
$drivers = $conn->query("SELECT * FROM drivers ORDER BY name ASC");
$vehicles = $conn->query("SELECT * FROM vehicles ORDER BY plate_number ASC");
$guards = $conn->query("SELECT * FROM guards ORDER BY name ASC");
$departures = $conn->query("SELECT * FROM departure_times ORDER BY time_value ASC");
$users_res = $conn->query("SELECT * FROM admins ORDER BY username ASC");
$departments_res = $conn->query("SELECT * FROM departments ORDER BY name ASC");

$driver_count = $drivers->num_rows;
$vehicle_count = $vehicles->num_rows;
$guard_count = $guards->num_rows;
$departure_count = $departures->num_rows;
$user_count = $users_res->num_rows;
$dept_count = $departments_res->num_rows;

// Fetch current admin info for the profile dropdown
$admin_email = "";
if (isset($_SESSION['admin_name'])) {
    $uname = $_SESSION['admin_name'];
    $admin_res = $conn->query("SELECT email FROM admins WHERE username='$uname' LIMIT 1");
    if ($admin_res && $admin_res->num_rows > 0) {
        $arow = $admin_res->fetch_assoc();
        $admin_email = $arow['email'];
    }
}

// F) Message Handling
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
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Lato:wght@400;700&display=swap" rel="stylesheet">

    <style>
        /* --- BASE --- */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f2da;
            margin: 0;
            padding: 0;
            color: #2F4F2F;
        }

        .main-content {
            margin-left: 280px;
            padding: 50px 60px;
            min-height: 100vh;
            box-sizing: border-box;
            transition: all 0.3s ease;
        }

        @media (max-width: 1024px) {
            .main-content { margin-left: 0; padding: 40px 20px; }
            h1.page-title { font-size: 2.2rem; margin-top: 50px; text-align: center; }
            .manage-grid { grid-template-columns: 1fr; }
            .resource-card { padding: 30px 25px; }
        }

        /* --- PAGE HEADER --- */
        .page-header {
            margin-bottom: 40px;
        }

        .page-header h1 {
            font-weight: 800;
            color: #2F4F2F;
            font-size: 3rem;
            margin: 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.05);
        }

        .page-header p {
            margin: 6px 0 0;
            color: #888;
            font-size: 0.95rem;
        }

        /* --- GRID --- */
        .manage-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
            gap: 30px;
        }

        /* --- CARD --- */
        .card {
            background: #FFFFFF;
            padding: 0;
            border-radius: 18px;
            box-shadow: 0 8px 25px rgba(47, 79, 47, 0.06);
            border: 1px solid rgba(200, 170, 110, 0.08);
            position: relative;
            overflow: hidden;
            transition: all 0.35s ease;
        }

        .card:hover {
            box-shadow: 0 16px 40px rgba(47, 79, 47, 0.1);
            border-color: rgba(200, 170, 110, 0.25);
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 4px;
            background: linear-gradient(90deg, #2F4F2F, #C8AA6E);
        }

        .card-body {
            padding: 30px 32px 35px;
        }

        .card-title {
            font-size: 1.3rem;
            margin: 0 0 24px 0;
            display: flex;
            align-items: center;
            gap: 12px;
            color: #2F4F2F;
            font-weight: 800;
        }

        .card-title i {
            color: #C8AA6E;
            font-size: 1.1rem;
        }

        /* --- VIEW BUTTONS --- */
        .view-btn-group {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .view-btn {
            width: 100%;
            padding: 16px 20px;
            background: #fdfbf4;
            color: #2F4F2F;
            border: 2px solid #f0ebd6;
            border-radius: 12px;
            cursor: pointer;
            font-size: 0.92rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 14px;
            transition: all 0.3s ease;
            text-transform: none;
            letter-spacing: 0;
            box-shadow: none;
        }

        .view-btn:hover {
            background: #f8f2da;
            border-color: #C8AA6E;
            transform: translateX(6px);
            box-shadow: 0 4px 12px rgba(200, 170, 110, 0.12);
        }

        .view-btn .btn-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
        }

        .view-btn .btn-icon.green { background: rgba(47, 79, 47, 0.08); color: #2F4F2F; }
        .view-btn .btn-icon.gold { background: rgba(200, 170, 110, 0.12); color: #C8AA6E; }
        .view-btn .btn-icon.brown { background: rgba(139, 115, 85, 0.1); color: #8B7355; }

        .view-btn .btn-text {
            flex: 1;
            text-align: left;
        }

        .view-btn .btn-text .label { font-weight: 700; color: #2F4F2F; }
        .view-btn .btn-text .count { font-size: 0.78rem; color: #aaa; margin-top: 2px; }

        .view-btn .btn-arrow {
            color: #ccc;
            font-size: 0.85rem;
            transition: all 0.3s ease;
        }

        .view-btn:hover .btn-arrow { color: #C8AA6E; transform: translateX(4px); }

        /* --- FORM STYLES --- */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: #888;
            font-weight: 700;
            display: block;
            margin-bottom: 8px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 14px 16px;
            border-radius: 12px;
            border: 2px solid #eee;
            box-sizing: border-box;
            font-size: 0.95rem;
            font-family: inherit;
            transition: all 0.3s ease;
            background-color: #fafafa;
            margin: 0;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #C8AA6E;
            background-color: #fff;
            box-shadow: 0 0 0 4px rgba(200, 170, 110, 0.1);
        }

        .submit-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #2F4F2F, #1A2D28);
            color: #C8AA6E;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(47, 79, 47, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(47, 79, 47, 0.3);
            color: #fff;
        }

        /* --- MODAL --- */
        .modal {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background-color: rgba(26, 45, 40, 0.6);
            backdrop-filter: blur(8px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 2000;
        }

        .modal.active { display: flex; animation: modalFadeIn 0.3s ease; }
        @keyframes modalFadeIn { from { opacity: 0; } to { opacity: 1; } }

        .modal-content {
            background-color: #fff;
            border-radius: 20px;
            width: 90%;
            max-width: 520px;
            box-shadow: 0 25px 60px rgba(0,0,0,0.3);
            position: relative;
            animation: modalSlideUp 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            overflow: hidden;
            max-height: 80vh;
            display: flex;
            flex-direction: column;
        }

        @keyframes modalSlideUp { from { transform: translateY(40px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }

        .modal-content::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 4px;
            background: linear-gradient(90deg, #2F4F2F, #C8AA6E);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 28px 30px 18px;
            border-bottom: 1px solid #f5f0e0;
            flex-shrink: 0;
        }

        .modal-header h2 {
            margin: 0;
            color: #2F4F2F;
            font-size: 1.4rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .modal-header h2 i { color: #C8AA6E; }

        .close-modal-btn {
            background: #f8f2da;
            border: none;
            font-size: 1.2rem;
            color: #C8AA6E;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            padding: 0;
            box-shadow: none;
        }

        .close-modal-btn:hover { background: #C8AA6E; color: #fff; transform: rotate(90deg); }

        .modal-body {
            overflow-y: auto;
            padding: 0;
        }

        /* --- RESOURCE LIST --- */
        .resource-list {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .resource-list li {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 30px;
            border-bottom: 1px solid #f8f4e8;
            transition: all 0.2s ease;
        }

        .resource-list li:last-child { border-bottom: none; }

        .resource-list li:hover {
            background: #fdfbf4;
        }

        .resource-list li .item-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .resource-list li .item-number {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            background: #f8f2da;
            color: #C8AA6E;
            font-size: 0.75rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .resource-list li .item-name {
            font-weight: 600;
            color: #2F4F2F;
            font-size: 0.95rem;
        }

        .delete-btn {
            color: #ccc;
            padding: 10px;
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            border-radius: 8px;
            font-size: 0.9rem;
        }

        .delete-btn:hover { color: #e74c3c; background: rgba(231, 76, 60, 0.06); transform: scale(1.1); }

        .item-actions {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .edit-btn-resource {
            color: #C8AA6E;
            padding: 10px;
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            border-radius: 8px;
            font-size: 0.9rem;
        }

        .edit-btn-resource:hover { color: #2F4F2F; background: rgba(200, 170, 110, 0.12); transform: scale(1.1); }

        .empty-list {
            text-align: center;
            padding: 40px 20px;
            color: #ccc;
        }

        .empty-list i { font-size: 2rem; margin-bottom: 10px; display: block; }
        .empty-list p { font-size: 0.9rem; }

        /* --- DELETE CONFIRM --- */
        .delete-modal-body {
            text-align: center;
            padding: 35px 30px;
        }

        .delete-modal-body .warn-icon {
            font-size: 3.5rem;
            color: #e74c3c;
            margin-bottom: 15px;
        }

        .delete-modal-body h2 {
            color: #1a2d28;
            margin: 0 0 10px;
            font-size: 1.5rem;
            font-weight: 800;
        }

        .delete-modal-body p {
            color: #777;
            margin: 0 0 28px;
            font-size: 0.95rem;
        }

        .delete-actions {
            display: flex;
            gap: 14px;
        }

        .delete-actions .cancel-btn {
            flex: 1;
            padding: 14px;
            background: #f5f5f5;
            color: #555;
            border: none;
            border-radius: 12px;
            font-size: 0.95rem;
            font-weight: 700;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            box-shadow: none;
        }

        .delete-actions .cancel-btn:hover { background: #eee; }

        #confirm-delete-link {
            flex: 1;
            padding: 14px;
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(231, 76, 60, 0.2);
        }

        #confirm-delete-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(231, 76, 60, 0.3);
        }

        /* --- TOAST --- */
        .toast-modal {
            position: fixed; top: 40px; left: 50%; transform: translateX(-50%);
            padding: 16px 36px; border-radius: 14px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.2);
            font-size: 1rem; font-weight: 700; z-index: 9999;
            border-left: 6px solid;
            animation: toastSlide 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        @keyframes toastSlide { from { top: -80px; opacity: 0; } to { top: 40px; opacity: 1; } }
        .toast-modal.success { background: #fff; color: #2F4F2F; border-left-color: #2ecc71; }
        .toast-modal.error { background: #fff; color: #c0392b; border-left-color: #e74c3c; }

        /* --- TOP BAR & USER PROFILE --- */
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .user-profile-container {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #FFFFFF;
            padding: 10px 20px;
            border-radius: 50px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            cursor: pointer;
            position: relative;
            border: 1px solid rgba(200, 170, 110, 0.2);
            transition: all 0.3s ease;
            user-select: none;
        }

        .user-profile-container:hover {
            box-shadow: 0 6px 20px rgba(47, 79, 47, 0.1);
            border-color: #C8AA6E;
        }

        .user-avatar i {
            font-size: 2rem;
            color: #2F4F2F;
        }

        .user-info {
            display: flex;
            flex-direction: column;
        }

        .user-role {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #888;
            font-weight: 700;
        }

        .user-name {
            font-size: 1rem;
            font-weight: 800;
            color: #2F4F2F;
            font-family: 'Segoe UI', sans-serif;
        }

        .dropdown-icon {
            font-size: 0.8rem;
            color: #C8AA6E;
            margin-left: 5px;
            transition: transform 0.3s ease;
        }

        .user-profile-container.active .dropdown-icon {
            transform: rotate(180deg);
        }

        /* Profile Dropdown */
        .profile-dropdown {
            position: absolute;
            top: 110%;
            right: 0;
            background: #FFFFFF;
            border-radius: 12px;
            width: 260px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            border: 1px solid rgba(0,0,0,0.05);
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            z-index: 1000;
            overflow: hidden;
        }

        .user-profile-container.active .profile-dropdown {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-header {
            background: linear-gradient(135deg, #2F4F2F, #1A2D28);
            color: #FFF;
            padding: 15px 20px;
            text-align: center;
        }

        .dropdown-header h4 {
            margin: 0;
            font-family: 'Lato', sans-serif;
            font-size: 0.95rem;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .dropdown-body {
            padding: 20px;
        }

        .credential-item {
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px dashed rgba(0,0,0,0.05);
        }

        .credential-item:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }

        .cred-label {
            display: block;
            font-size: 0.75rem;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .cred-value {
            display: block;
            font-size: 1rem;
            color: #333;
            font-weight: 600;
            font-family: 'Segoe UI', sans-serif;
            word-break: break-all;
        }

        /* --- RESPONSIVE --- */
        @media (max-width: 1024px) {
            .main-content { padding: 30px; }
            .manage-grid { grid-template-columns: 1fr; }
        }

        @media (max-width: 768px) {
            .main-content { margin-left: 0; padding: 20px; }
            .page-header h1 { font-size: 2rem; }
            .manage-grid { grid-template-columns: 1fr; gap: 20px; }
            .card-body { padding: 24px; }
            .modal-content { width: 95%; }
            .top-bar {
                flex-direction: column;
                gap: 20px;
                align-items: center;
                margin-top: 20px;
            }
            .user-profile-container {
                width: 100%;
                justify-content: center;
            }
            .profile-dropdown {
                right: auto;
                left: 50%;
                transform: translateX(-50%) translateY(-10px);
            }
            .user-profile-container.active .profile-dropdown {
                transform: translateX(-50%) translateY(0);
            }
        }
    </style>
</head>

<body>

    <?php include '../includes/sidebar.php'; ?>

    <?php if ($session_message): ?>
        <div id="flash-modal" class="toast-modal <?php echo $session_is_error ? 'error' : 'success'; ?>"><?php echo $session_message; ?></div>
    <?php
endif; ?>

    <div class="main-content">
        <!-- TOP BAR WITH USER PROFILE -->
        <div class="top-bar">
            <div class="page-header" style="margin-bottom: 0;">
                <h1 class="page-title">Manage Resources</h1>
                <p><i class="fa-solid fa-sliders"></i>&nbsp; Drivers, Vehicles & Guards</p>
            </div>
            
            <div class="user-profile-container" onclick="toggleProfileDropdown()">
                <div class="user-avatar">
                    <i class="fa-solid fa-circle-user"></i>
                </div>
              
                <i class="fa-solid fa-chevron-down dropdown-icon"></i>

                <div class="profile-dropdown" id="profileDropdown">
                    <div class="dropdown-header">
                        <h4>My Credentials</h4>
                    </div>
                    <div class="dropdown-body">
                        <div class="credential-item">
                            <span class="cred-label">Username:</span>
                            <span class="cred-value"><?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Admin'); ?></span>
                        </div>
                        <div class="credential-item">
                            <span class="cred-label">Email:</span>
                            <span class="cred-value">
                                <?php echo !empty($admin_email) ? htmlspecialchars($admin_email) : '<em style="color:#999; font-size:0.85em;">Not set</em>'; ?>
                            </span>
                        </div>
                        <div class="credential-item">
                            <span class="cred-label">Password:</span>
                            <span class="cred-value">********</span>
                        </div>
                    </div>
                    <div class="dropdown-footer">
                        <button type="button" class="view-btn" data-modal-target="#update-credentials-modal" style="width: 100%; justify-content: center; padding: 10px; background: transparent; border: 1px solid #eee;">
                            <i class="fa-solid fa-user-pen" style="color: #2F4F2F; margin-right: 5px;"></i> Update Credentials
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="manage-grid">
            <!-- VIEW EXISTING DATA -->
            <div class="card">
                <div class="card-body">
                    <div class="card-title">
                        <i class="fa-solid fa-database"></i> Existing Resources
                    </div>
                    <div class="view-btn-group">
                        <button class="view-btn" data-modal-target="#drivers-modal">
                            <div class="btn-icon green"><i class="fa-solid fa-id-card-clip"></i></div>
                            <div class="btn-text">
                                <div class="label">Drivers</div>
                                <div class="count"><?php echo $driver_count; ?> registered</div>
                            </div>
                            <i class="fa-solid fa-chevron-right btn-arrow"></i>
                        </button>
                        <button class="view-btn" data-modal-target="#vehicles-modal">
                            <div class="btn-icon gold"><i class="fa-solid fa-shuttle-van"></i></div>
                            <div class="btn-text">
                                <div class="label">Vehicles</div>
                                <div class="count"><?php echo $vehicle_count; ?> registered</div>
                            </div>
                            <i class="fa-solid fa-chevron-right btn-arrow"></i>
                        </button>
                        <button class="view-btn" data-modal-target="#guards-modal">
                            <div class="btn-icon brown"><i class="fa-solid fa-shield-halved"></i></div>
                            <div class="btn-text">
                                <div class="label">Guards</div>
                                <div class="count"><?php echo $guard_count; ?> registered</div>
                            </div>
                            <i class="fa-solid fa-chevron-right btn-arrow"></i>
                        </button>
                        <button class="view-btn" data-modal-target="#departures-modal">
                            <div class="btn-icon gold"><i class="fa-solid fa-clock"></i></div>
                            <div class="btn-text">
                                <div class="label">Departure Times</div>
                                <div class="count"><?php echo $departure_count; ?> scheduled</div>
                            </div>
                            <i class="fa-solid fa-chevron-right btn-arrow"></i>
                        </button>
                        <button class="view-btn" data-modal-target="#users-modal">
                            <div class="btn-icon green"><i class="fa-solid fa-users"></i></div>
                            <div class="btn-text">
                                <div class="label">Users / Admins</div>
                                <div class="count"><?php echo $user_count; ?> registered</div>
                            </div>
                            <i class="fa-solid fa-chevron-right btn-arrow"></i>
                        </button>
                        <button class="view-btn" data-modal-target="#departments-modal">
                            <div class="btn-icon brown"><i class="fa-solid fa-building"></i></div>
                            <div class="btn-text">
                                <div class="label">Departments</div>
                                <div class="count"><?php echo $dept_count; ?> registered</div>
                            </div>
                            <i class="fa-solid fa-chevron-right btn-arrow"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- ADD NEW RESOURCE -->
            <div class="card">
                <div class="card-body">
                    <div class="card-title" style="display: flex; justify-content: space-between; align-items: center;">
                        <div><i class="fa-solid fa-circle-plus"></i> Add New Resource</div>
                        <button type="button" class="view-btn" data-modal-target="#bulk-import-modal" style="width: auto; padding: 10px 14px; margin: 0; font-size: 0.85rem; border: 1px solid #f0ebd6;">
                            <i class="fa-solid fa-file-csv" style="color: #8B7355; margin-right: 6px;"></i> Bulk Import
                        </button>
                    </div>
                    <form method="post" enctype="multipart/form-data">
                        <div class="form-group">
                            <label>Resource Type</label>
                            <select name="add_type" id="add_type">
                                <option value="driver">Driver</option>
                                <option value="vehicle">Vehicle</option>
                                <option value="guard">Guard</option>
                                <option value="departure">Departure Time</option>
                                <option value="department">Department</option>
                                <option value="user">User / Admin</option>
                            </select>
                        </div>
                        <div class="form-group" id="default_fields">
                            <label>Name / Plate Number</label>
                            <input type="text" name="value1" placeholder="Enter name or plate number" required>
                        </div>
                        <div class="form-group" id="sig_group" style="display:none;">
                            <label>Signature (Image)</label>
                            <input type="file" name="sig_file" id="sig_input" accept="image/*">
                        </div>
                        <div id="departure_fields" style="display:none;">
                            <div class="form-group">
                                <label>Time Value (24h format)</label>
                                <input type="time" name="value1" placeholder="e.g. 06:20">
                            </div>
                            <div class="form-group">
                                <label>Display Label</label>
                                <input type="text" name="value2" placeholder="e.g. 6:20 AM">
                            </div>
                            <div class="form-group">
                                <label>Trip Type</label>
                                <select name="departure_trip_type">
                                    <option value="Both">Both (Incoming & Outgoing)</option>
                                    <option value="Incoming">Incoming Only</option>
                                    <option value="Outgoing">Outgoing Only</option>
                                    <option value="Special">Special Only</option>
                                </select>
                            </div>
                        </div>
                        <div id="user_fields" style="display:none;">
                            <div class="form-group">
                                <label>Username</label>
                                <input type="text" name="value1" placeholder="Enter username">
                            </div>
                            <div class="form-group">
                                <label>Password</label>
                                <input type="password" name="value2" placeholder="Enter password">
                            </div>
                            <div class="form-group">
                                <label>Email (for password recovery)</label>
                                <input type="email" name="user_email" placeholder="Enter email address">
                            </div>
                        </div>
                        <button type="submit" name="add_resource" class="submit-btn" style="margin-top: 15px;">
                            <i class="fa-solid fa-plus"></i> Add Resource
                        </button>
                    </form>
                </div>
        </div>
    </div>

    <!-- VIEW AND IMPORT MODALS -->
    <div class="modal" id="bulk-import-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fa-solid fa-file-csv"></i> Import</h2>
                <button class="close-modal-btn">&times;</button>
            </div>
            <div class="modal-body" style="padding: 30px;">
                <form method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Import Type</label>
                        <select name="import_type" required>
                            <option value="driver">Drivers</option>
                            <option value="guard">Guards</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>CSV File (Names in Column A)</label>
                        <input type="file" name="csv_file" accept=".csv" required style="padding: 11px 16px;">
                    </div>
                    <div style="font-size: 0.75rem; color: #888; margin-bottom: 25px;">
                        <i class="fa-solid fa-circle-info"></i> Upload a .csv file where the <strong>1st column</strong> contains the names you wish to import.
                    </div>
                    <button type="submit" name="import_csv" class="submit-btn" style="background: linear-gradient(135deg, #8B7355, #6B5B45);">
                        <i class="fa-solid fa-cloud-arrow-up"></i> Upload & Import
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="modal" id="update-credentials-modal">
        <div class="modal-content" style="max-width: 440px;">
            <div class="modal-header">
                <h2><i class="fa-solid fa-user-pen"></i> Update Credentials</h2>
                <button class="close-modal-btn">&times;</button>
            </div>
            <div class="modal-body" style="padding: 30px;">
                <form method="post">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="new_username" required value="<?php echo htmlspecialchars($_SESSION['admin_name'] ?? ''); ?>" placeholder="Enter username">
                    </div>
                    <div class="form-group">
                        <label>Recovery Email Address</label>
                        <input type="email" name="new_email" value="<?php echo htmlspecialchars($admin_email); ?>" placeholder="admin@jhhshuttle.com">
                    </div>
                    <div style="font-size: 0.75rem; color: #888; margin-bottom: 25px;">
                        <i class="fa-solid fa-shield-halved" style="color:#C8AA6E;"></i> Username must be unique. Email is used for password recovery.
                    </div>
                    <button type="submit" name="update_credentials" class="submit-btn">
                        <i class="fa-solid fa-save"></i> Save Credentials
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="modal" id="drivers-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fa-solid fa-id-card-clip"></i> Drivers</h2>
                <button class="close-modal-btn">&times;</button>
            </div>
            <div class="modal-body">
                <ul class="resource-list">
                    <?php $drivers->data_seek(0);
$i = 1;
if ($drivers->num_rows > 0):
    while ($row = $drivers->fetch_assoc()): ?>
                            <li>
                                <div class="item-info">
                                    <span class="item-number"><?php echo $i++; ?></span>
                                    <span class="item-name"><?php echo htmlspecialchars($row['name']); ?></span>
                                </div>
                                <div class="item-actions">
                                    <a href="#" class="edit-btn-resource" onclick="openEditResource(event, 'driver', <?php echo $row['id']; ?>, '<?php echo addslashes($row['name']); ?>')"><i class="fa-solid fa-pen"></i></a>
                                    <a href="#" class="delete-btn" onclick="showDeletePrompt(event, 'manage.php?delete_driver=<?php echo $row['id']; ?>')"><i class="fa-solid fa-trash"></i></a>
                                </div>
                            </li>
                        <?php
    endwhile;
else: ?>
                        <li class="empty-list"><i class="fa-solid fa-user-slash"></i><p>No drivers registered</p></li>
                    <?php
endif; ?>
                </ul>
            </div>
        </div>
    </div>

    <div class="modal" id="vehicles-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fa-solid fa-shuttle-van"></i> Vehicles</h2>
                <button class="close-modal-btn">&times;</button>
            </div>
            <div class="modal-body">
                <ul class="resource-list">
                    <?php $vehicles->data_seek(0);
$i = 1;
if ($vehicles->num_rows > 0):
    while ($row = $vehicles->fetch_assoc()): ?>
                            <li>
                                <div class="item-info">
                                    <span class="item-number"><?php echo $i++; ?></span>
                                    <span class="item-name"><?php echo htmlspecialchars($row['plate_number']); ?></span>
                                </div>
                                <div class="item-actions">
                                    <a href="#" class="edit-btn-resource" onclick="openEditResource(event, 'vehicle', <?php echo $row['id']; ?>, '<?php echo addslashes($row['plate_number']); ?>')"><i class="fa-solid fa-pen"></i></a>
                                    <a href="#" class="delete-btn" onclick="showDeletePrompt(event, 'manage.php?delete_vehicle=<?php echo $row['id']; ?>')"><i class="fa-solid fa-trash"></i></a>
                                </div>
                            </li>
                        <?php
    endwhile;
else: ?>
                        <li class="empty-list"><i class="fa-solid fa-car-burst"></i><p>No vehicles registered</p></li>
                    <?php
endif; ?>
                </ul>
            </div>
        </div>
    </div>

    <div class="modal" id="guards-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fa-solid fa-shield-halved"></i> Guards</h2>
                <button class="close-modal-btn">&times;</button>
            </div>
            <div class="modal-body">
                <ul class="resource-list">
                    <?php $guards->data_seek(0);
$i = 1;
if ($guards->num_rows > 0):
    while ($row = $guards->fetch_assoc()): ?>
                            <li>
                                <div class="item-info">
                                    <span class="item-number"><?php echo $i++; ?></span>
                                    <span class="item-name"><?php echo htmlspecialchars($row['name']); ?></span>
                                    <?php if (!empty($row['signature_file'])): ?>
                                        <span class="badge badge-in" style="font-size: 0.6rem; vertical-align: middle; height: 18px; padding: 0 8px;" title="Signature Uploaded"><i class="fa-solid fa-check"></i> SIG</span>
                                    <?php
        endif; ?>
                                </div>
                                <div class="item-actions">
                                    <a href="#" class="edit-btn-resource" onclick="openEditResource(event, 'guard', <?php echo $row['id']; ?>, '<?php echo addslashes($row['name']); ?>', '<?php echo addslashes($row['signature_file']); ?>')"><i class="fa-solid fa-pen"></i></a>
                                    <a href="#" class="delete-btn" onclick="showDeletePrompt(event, 'manage.php?delete_guard=<?php echo $row['id']; ?>')"><i class="fa-solid fa-trash"></i></a>
                                </div>
                            </li>
                        <?php
    endwhile;
else: ?>
                        <li class="empty-list"><i class="fa-solid fa-shield-halved"></i><p>No guards registered</p></li>
                    <?php
endif; ?>
                </ul>
            </div>
        </div>
    </div>

    <div class="modal" id="departures-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fa-solid fa-clock"></i> Departure Times</h2>
                <button class="close-modal-btn">&times;</button>
            </div>
            <div class="modal-body">
                <ul class="resource-list">
                    <?php $departures->data_seek(0);
$i = 1;
if ($departures->num_rows > 0):
    while ($row = $departures->fetch_assoc()): ?>
                            <li>
                                <div class="item-info">
                                    <span class="item-number"><?php echo $i++; ?></span>
                                    <span class="item-name"><?php echo htmlspecialchars($row['display_label']); ?></span>
                                    <span class="badge badge-in" style="font-size: 0.6rem; vertical-align: middle; height: 18px; padding: 0 8px;"><?php echo $row['trip_type']; ?></span>
                                </div>
                                <div class="item-actions">
                                    <a href="#" class="edit-btn-resource" onclick="openEditDeparture(event, <?php echo $row['id']; ?>, '<?php echo addslashes($row['time_value']); ?>', '<?php echo addslashes($row['display_label']); ?>', '<?php echo $row['trip_type']; ?>')"><i class="fa-solid fa-pen"></i></a>
                                    <a href="#" class="delete-btn" onclick="showDeletePrompt(event, 'manage.php?delete_departure=<?php echo $row['id']; ?>')"><i class="fa-solid fa-trash"></i></a>
                                </div>
                            </li>
                        <?php
    endwhile;
else: ?>
                        <li class="empty-list"><i class="fa-solid fa-clock"></i><p>No departure times registered</p></li>
                    <?php
endif; ?>
                </ul>
            </div>
        </div>
    </div>


    <div class="modal" id="departments-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fa-solid fa-building"></i> Departments</h2>
                <button class="close-modal-btn">&times;</button>
            </div>
            <div class="modal-body">
                <ul class="resource-list">
                    <?php $departments_res->data_seek(0);
$i = 1;
if ($departments_res->num_rows > 0):
    while ($row = $departments_res->fetch_assoc()): ?>
                            <li>
                                <div class="item-info">
                                    <span class="item-number"><?php echo $i++; ?></span>
                                    <span class="item-name"><?php echo htmlspecialchars($row['name']); ?></span>
                                </div>
                                <div class="item-actions">
                                    <a href="#" class="edit-btn-resource" onclick="openEditResource(event, 'department', <?php echo $row['id']; ?>, '<?php echo addslashes($row['name']); ?>')"><i class="fa-solid fa-pen"></i></a>
                                    <a href="#" class="delete-btn" onclick="showDeletePrompt(event, 'manage.php?delete_department=<?php echo $row['id']; ?>')"><i class="fa-solid fa-trash"></i></a>
                                </div>
                            </li>
                        <?php
    endwhile;
else: ?>
                        <li class="empty-list"><i class="fa-solid fa-building-circle-exclamation"></i><p>No departments registered</p></li>
                    <?php
endif; ?>
                </ul>
            </div>
        </div>
    </div>

    <div class="modal" id="users-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fa-solid fa-users"></i> Users / Admins</h2>
                <button class="close-modal-btn">&times;</button>
            </div>
            <div class="modal-body">
                <ul class="resource-list">
                    <?php $users_res->data_seek(0);
$i = 1;
if ($users_res->num_rows > 0):
    while ($row = $users_res->fetch_assoc()): ?>
                        <li style="border-bottom: 1px solid #f8f4e8; padding: 16px 30px; display: flex; justify-content: space-between; align-items: center;">
                            <div class="item-info">
                                <span class="item-number"><?php echo $i++; ?></span>
                                <span class="item-name"><?php echo htmlspecialchars($row['username']); ?></span>
                                <?php if ($row['username'] === 'superadmin'): ?>
                                    <span class="badge" style="background: #2F4F2F; color: #C8AA6E; font-size: 0.6rem; vertical-align: middle; padding: 3px 8px; margin-left: 8px;">Super Admin</span>
                                <?php endif; ?>
                            </div>
                            <div class="item-actions">
                                <a href="#" class="edit-btn-resource" onclick="openEditResource(event, 'user', <?php echo $row['id']; ?>, '<?php echo addslashes($row['username']); ?>', '<?php echo addslashes($row['email']); ?>')"><i class="fa-solid fa-pen"></i></a>
                                <?php if ($row['username'] !== 'superadmin'): ?>
                                <a href="#" class="delete-btn" onclick="showDeletePrompt(event, 'manage.php?delete_user=<?php echo $row['id']; ?>')"><i class="fa-solid fa-trash"></i></a>
                                <?php endif; ?>
                            </div>
                        </li>
                        <?php
    endwhile;
else: ?>
                        <li class="empty-list"><i class="fa-solid fa-users-slash"></i><p>No users registered</p></li>
                    <?php
endif; ?>
                </ul>
            </div>
        </div>
    </div>

    <!-- DELETE CONFIRMATION MODAL -->
    <div class="modal" id="delete-confirm-modal">
        <div class="modal-content" style="max-width: 420px;">
            <div class="delete-modal-body">
                <div class="warn-icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
                <h2>Are you sure?</h2>
                <p>This action is permanent and cannot be undone.</p>
                <div class="delete-actions">
                    <button type="button" class="cancel-btn" id="cancel-delete-btn">Cancel</button>
                    <a id="confirm-delete-link" href="#">Delete</a>
                </div>
            </div>
        </div>
    </div>

    <!-- EDIT RESOURCE MODAL -->
    <div class="modal" id="edit-resource-modal">
        <div class="modal-content" style="max-width: 420px;">
            <div class="modal-header">
                <h2><i class="fa-solid fa-pen-to-square" style="color:#C8AA6E;"></i> <span id="edit-modal-title">Edit</span></h2>
                <button class="close-modal-btn">&times;</button>
            </div>
            <div class="modal-body" style="padding: 30px;">
                <form method="post" id="edit-resource-form" enctype="multipart/form-data">
                    <input type="hidden" name="edit_type" id="edit_res_type">
                    <input type="hidden" name="edit_id" id="edit_res_id">
                    <div class="form-group" id="edit_field1_group">
                        <label id="edit_field1_label">Name</label>
                        <input type="text" name="edit_value1" id="edit_res_value1" required>
                    </div>
                    <div class="form-group" id="edit_sig_group" style="display:none;">
                        <label>Current Signature</label>
                        <div id="current_sig_preview" style="margin-bottom: 10px; border: 1px solid #eee; padding: 10px; border-radius: 8px; text-align: center; background: #fafafa;">
                            <img src="" id="edit_sig_img" style="max-width: 100%; max-height: 100px; display: none;">
                            <span id="no_sig_text" style="color: #ccc; font-style: italic;">No signature uploaded</span>
                        </div>
                        <label>Upload New Signature (Image)</label>
                        <input type="file" name="edit_sig_file" id="edit_sig_input" accept="image/*">
                    </div>
                    <div class="form-group" id="edit_field2_group" style="display:none;">
                        <label id="edit_field2_label">Display Label</label>
                        <input type="text" name="edit_value2" id="edit_res_value2">
                    </div>
                    <div class="form-group" id="edit_trip_type_group" style="display:none;">
                        <label>Trip Type</label>
                        <select name="edit_trip_type" id="edit_res_trip_type">
                            <option value="Both">Both (Incoming & Outgoing)</option>
                            <option value="Incoming">Incoming Only</option>
                            <option value="Outgoing">Outgoing Only</option>
                            <option value="Special">Special Only</option>
                        </select>
                    </div>
                    <button type="submit" name="update_resource" class="submit-btn" style="margin-top: 15px;">
                        <i class="fa-solid fa-save"></i> Save Changes
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
    // --- DROPDOWN TOGGLE ---
    function toggleProfileDropdown() {
        document.querySelector('.user-profile-container').classList.toggle('active');
    }

    document.addEventListener('click', function(event) {
        const profileContainer = document.querySelector('.user-profile-container');
        if (profileContainer && !profileContainer.contains(event.target)) {
            profileContainer.classList.remove('active');
        }
    });

    // --- THE FIX: ADDING RESOURCE LOGIC ---
    function updateAddFormFields() {
        var val = document.getElementById('add_type').value;
        var defDiv = document.getElementById('default_fields');
        var depDiv = document.getElementById('departure_fields');
        var sigDiv = document.getElementById('sig_group');

        // Toggle visibility
        var userDiv = document.getElementById('user_fields');
        sigDiv.style.display = (val === 'guard') ? 'block' : 'none';
        defDiv.style.display = (val === 'departure' || val === 'user') ? 'none' : 'block';
        depDiv.style.display = (val === 'departure') ? 'block' : 'none';
        if (userDiv) userDiv.style.display = (val === 'user') ? 'block' : 'none';

        // THE CRITICAL FIX: Disable hidden inputs so they aren't submitted to PHP
        // Disable/Enable Default Name/Plate field
        defDiv.querySelectorAll('input').forEach(input => {
            input.disabled = (val === 'departure' || val === 'user');
            if (val !== 'departure' && val !== 'user') input.setAttribute('required', 'required');
            else input.removeAttribute('required');
        });

        // Disable/Enable Departure specific fields
        depDiv.querySelectorAll('input, select').forEach(input => {
            input.disabled = (val !== 'departure');
            if (val === 'departure') input.setAttribute('required', 'required');
            else input.removeAttribute('required');
        });

        // Disable/Enable User specific fields
        if (userDiv) {
            userDiv.querySelectorAll('input').forEach(input => {
                input.disabled = (val !== 'user');
                if (val === 'user') input.setAttribute('required', 'required');
                else input.removeAttribute('required');
            });
        }

        // Disable/Enable Signature file input
        sigDiv.querySelector('input').disabled = (val !== 'guard');
    }

    // Trigger on change
    document.getElementById('add_type').addEventListener('change', updateAddFormFields);
    
    // Trigger on page load to ensure hidden fields are disabled initially
    window.addEventListener('DOMContentLoaded', updateAddFormFields);

    // --- MODAL & DELETE LOGIC (Rest of your original script) ---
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
        setTimeout(() => { flashModal.style.opacity = '0'; flashModal.style.transition = 'opacity 0.5s'; }, 3000);
        setTimeout(() => { flashModal.remove(); }, 3500);
    }

    function openEditResource(event, type, id, value1, value2) {
        event.preventDefault();
        document.getElementById('edit_res_type').value = type;
        document.getElementById('edit_res_id').value = id;
        document.getElementById('edit_res_value1').value = value1;
        document.getElementById('edit_res_value1').type = 'text';
        
        // Reset signature group
        document.getElementById('edit_sig_group').style.display = 'none';
        document.getElementById('edit_sig_input').value = '';
        document.getElementById('edit_sig_input').disabled = true;
        
        var titles = { driver: 'Edit Driver', vehicle: 'Edit Vehicle', guard: 'Edit Guard', user: 'Edit User', department: 'Edit Department' };
        var labels = { driver: 'Driver Name', vehicle: 'Plate Number', guard: 'Guard Name', user: 'Username', department: 'Department Name' };
        
        document.getElementById('edit-modal-title').textContent = titles[type] || 'Edit';
        document.getElementById('edit_field1_label').textContent = labels[type] || 'Value';
        
        if (type === 'guard') {
            document.getElementById('edit_sig_group').style.display = 'block';
            document.getElementById('edit_sig_input').disabled = false;
            var sigImg = document.getElementById('edit_sig_img');
            var noSigText = document.getElementById('no_sig_text');
            
            if (value2 && value2.trim() !== '') {
                sigImg.src = '../assets/signatures/' + value2;
                sigImg.style.display = 'inline-block';
                noSigText.style.display = 'none';
            } else {
                sigImg.style.display = 'none';
                noSigText.style.display = 'inline-block';
            }
        }

        if (type === 'user') {
            document.getElementById('edit_field2_group').style.display = 'block';
            document.getElementById('edit_field2_label').textContent = 'Email';
            document.getElementById('edit_res_value2').value = value2 || '';
            document.getElementById('edit_res_value2').type = 'email';
            document.getElementById('edit_res_value2').placeholder = 'Recovery Email';
        } else {
            document.getElementById('edit_field2_group').style.display = 'none';
        }
        
        document.getElementById('edit_trip_type_group').style.display = 'none';
        document.getElementById('edit-resource-modal').classList.add('active');
    }

    function openEditDeparture(event, id, timeVal, displayLabel, tripType) {
        event.preventDefault();
        document.getElementById('edit_res_type').value = 'departure';
        document.getElementById('edit_res_id').value = id;
        document.getElementById('edit_res_value1').value = timeVal;
        document.getElementById('edit_res_value1').type = 'time';
        document.getElementById('edit_res_value2').value = displayLabel;
        document.getElementById('edit_res_trip_type').value = tripType;
        document.getElementById('edit-modal-title').textContent = 'Edit Departure Time';
        document.getElementById('edit_field1_label').textContent = 'Time Value (24h)';
        document.getElementById('edit_field2_group').style.display = 'block';
        document.getElementById('edit_trip_type_group').style.display = 'block';
        document.getElementById('edit-resource-modal').classList.add('active');
    }
</script>
</body>

</html>