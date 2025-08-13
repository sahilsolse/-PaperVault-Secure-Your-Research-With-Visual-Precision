<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

// Load config
$config = require 'emailconfig.php';

function sendEmail($recipientEmail,$subject, $body) {
    global $config;
    $mail = new PHPMailer(true);

    try {
        // SMTP settings
        $mail->isSMTP();
        $mail->Host = $config['smtp_host'];
        $mail->SMTPAuth = true;
        $mail->Username = $config['smtp_username'];
        $mail->Password = $config['smtp_password'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = $config['smtp_port'];

        // Email headers
        $mail->setFrom($config['smtp_from_email'], $config['smtp_from_name']);
        $mail->addAddress($recipientEmail);
        $mail->Subject = $subject;
        $mail->isHTML(true);
        $mail->Body = $body;

        // Send the email
        $is_sent = $mail->send();
        $_SESSION['msg'] = "A message is sent to $recipientEmail";
        return true;
    } catch (Exception $e) {
        error_log("Email sending failed: " . $mail->ErrorInfo); // Log errors instead of exposing them
        return false;
    }
}
