<?php
// api/apply.php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Require Composer's autoloader
require __DIR__ . '/../vendor/autoload.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = strip_tags(trim($_POST['name'] ?? ''));
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $phone = strip_tags(trim($_POST['phone'] ?? ''));
    $job_title = strip_tags(trim($_POST['job_title'] ?? 'General Application'));
    
    // File upload
    $resume = $_FILES['resume'] ?? null;

    if (empty($name) || empty($email) || empty($phone) || !$resume || $resume['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['status' => 'error', 'message' => 'Please fill all required fields and upload a valid resume.']);
        exit;
    }

    $allowedExts = ['pdf', 'doc', 'docx'];
    $fileExt = strtolower(pathinfo($resume['name'], PATHINFO_EXTENSION));

    if (!in_array($fileExt, $allowedExts)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid file format. Only PDF, DOC, and DOCX are allowed.']);
        exit;
    }

    $to = 'dnyaneshwar.buzzlinkstudios@gmail.com'; // Change this to your actual HR email
    $subject = 'New Job Application for ' . $job_title . ' from ' . $name;
    
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com'; // Set the SMTP server to send through
        $mail->SMTPAuth   = true;
        $config = require __DIR__ . '/../config.php';
        // IMPORTANT: Replace these with your actual SMTP credentials.
        // For Gmail, use an App Password, NOT your regular password.
        $mail->Username   = $config['smtp_username']; // SMTP username
        $mail->Password   = $config['smtp_password']; // SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Uncomment this block if you encounter SSL certificate verification errors on localhost
        /*
        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );
        */

        // Recipients
        // Many SMTP servers require the "From" address to match the authenticated Username
        $mail->setFrom($mail->Username, 'Careers Form'); 
        $mail->addAddress($to);
        $mail->addReplyTo($email, $name);

        // Attachments
        $mail->addAttachment($resume['tmp_name'], $resume['name']);

        // Content
        $mail->isHTML(false);
        $mail->Subject = $subject;
        $mail->Body    = "You have received a new job application.\n\n" .
                         "Applied for: {$job_title}\n" .
                         "Name: {$name}\n" .
                         "Email: {$email}\n" .
                         "Phone: {$phone}\n\n" .
                         "Please find the resume attached.\n";

        $mail->send();
        echo json_encode(['status' => 'success', 'message' => 'Application submitted successfully!']);
    } catch (Exception $e) {
        // Echo the exact PHPMailer error so you know what is failing
        echo json_encode(['status' => 'error', 'message' => 'Failed to send application. Error: ' . $mail->ErrorInfo]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
}
?>
