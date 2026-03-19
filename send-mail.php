<?php
// --- 1. Load PHPMailer ---
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// --- 2. Load Environment File (secure.env) ---
// We now look for 'secure.env' instead of '.env'
$envFile = __DIR__ . '/secure.env';

if (!file_exists($envFile)) {
    // If the file is missing, stop everything and show an error
    die("Error: Configuration file (secure.env) not found.");
}

// Parse the file and store settings in $config array
$config = parse_ini_file($envFile);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Sanitizing inputs
    $name = htmlspecialchars($_POST["name"] ?? '');
    $email = htmlspecialchars($_POST["email"] ?? '');
    $message = htmlspecialchars($_POST["message"] ?? '');
    
    // Subject Logic
    $user_subject = htmlspecialchars($_POST["subject"] ?? '');
    if (empty($user_subject)) {
        $user_subject = "New Inquiry from Website"; 
    }

    $mail = new PHPMailer(true);

    try {
        // --- 3. Server Settings (Loaded from secure.env) ---
        $mail->isSMTP();
        $mail->Host       = $config['SMTP_HOST'];
        $mail->SMTPAuth   = true;
        
        // Load credentials from the loaded file
        $mail->Username   = $config['SMTP_USER'];
        $mail->Password   = $config['SMTP_PASS']; 

        $mail->SMTPSecure = $config['SMTP_SECURE'];
        $mail->Port       = $config['SMTP_PORT'];

        // --- 4. Email Headers ---
        $mail->setFrom($config['FROM_EMAIL'], $config['FROM_NAME']);
        $mail->addReplyTo($email, $name);
        $mail->addAddress($config['SMTP_USER']); 

        // --- 5. Content ---
        $mail->isHTML(true);
        $mail->Subject = "Inquiry: " . $user_subject;
        
        $mail->Body    = "
            <h3>New Website Inquiry</h3>
            <p><strong>Name:</strong> $name</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Subject:</strong> $user_subject</p>
            <br>
            <p><strong>Message:</strong></p>
            <div style='background-color:#f4f4f4; padding:15px; border-left: 4px solid #3b82f6;'>
                " . nl2br($message) . "
            </div>
        ";

        $mail->send();
        header("Location: contact.php?status=success");
        exit();

    } catch (Exception $e) {
        header("Location: contact.php?status=error");
        exit();
    }

} else {
    header("Location: contact.php");
    exit();
}
?>