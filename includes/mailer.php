<?php
// includes/mailer.php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/PHPMailer/src/Exception.php';
require_once __DIR__ . '/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/src/SMTP.php';

function sendOTP($email, $otp_code) {
    $mail = new PHPMailer(true);

    try {
        // --- SMTP CONFIGURATION ---
        // TODO: USER NEEDS TO UPDATE THESE CREDENTIALS
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';           // Set the SMTP server to send through (e.g., smtp.gmail.com or smtp.office365.com)
        $mail->SMTPAuth   = true;                       // Enable SMTP authentication
        $mail->Username   = 'your_email@gmail.com';     // SMTP username (your email)
        $mail->Password   = 'your_app_password';        // SMTP password (app password if using Gmail/MFA)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged
        $mail->Port       = 587;                        // TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above

        // --- EMAIL CONTENT ---
        $mail->setFrom('no-reply@jhhshuttle.com', 'JHH Shuttle Admin');
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = 'JHH Shuttle - Password Reset Verification Code';
        $mail->Body    = "
            <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px;'>
                <h2 style='color: #2F4F2F; text-align: center;'>Password Reset Request</h2>
                <p>You requested a password reset for your JHH Shuttle Admin account.</p>
                <p>Your verification code is: <strong style='font-size: 24px; color: #C5A059; letter-spacing: 2px;'>" . $otp_code . "</strong></p>
                <p>This code will expire in 10 minutes. If you did not request this, please ignore this email.</p>
                <br>
                <p style='font-size: 12px; color: #888; text-align: center;'>&copy; " . date('Y') . " John Hay Hotels Shuttle Monitoring</p>
             </div>
        ";
        $mail->AltBody = "Your JHH Shuttle Account password reset code is: " . $otp_code . ". This code will expire in 10 minutes.";

        $mail->send();
        return true;
    } catch (Exception $e) {
        // For debugging later if mail fails: error_log("Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
        return false;
    }
}
?>
