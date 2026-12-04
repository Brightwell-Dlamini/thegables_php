<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/PHPMailer/Exception.php';
require_once __DIR__ . '/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/PHPMailer.php';

function sendStallEmail(string $toEmail, string $toName, string $subject, string $htmlBody): bool {
    $mail = new PHPMailer(true);

    try {
        // CWP SMTP Settings
        $mail->isSMTP();
        $mail->Host       = '://https://thegables.co.sz/'; // Replace with your actual domain
        $mail->SMTPAuth   = true;
        $mail->Username   = 'stalls@thegables.co.sz'; // Replace with your CWP email
        $mail->Password   = 'A6wfQ3gWq82q';   // Replace with your CWP email password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // Use ENCRYPTION_STARTTLS if using port 587
        $mail->Port       = 465;

        // Sender & Recipient
        $mail->setFrom('stalls@thegables.co.sz', 'The Gables Shopping Centre');
        $mail->addAddress($toEmail, $toName);
        $mail->addReplyTo('marketing@thegables.co.sz', 'The Gables Management'); // Optional reply-to

        // Email Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $htmlBody;
        $mail->AltBody = strip_tags($htmlBody); // Plain-text fallback

        $mail->send();
        return true;
    } catch (Exception $e) {
        // Log error silently so users don't see raw server details
        error_log("Mailer Error ({$toEmail}): {$mail->ErrorInfo}");
        return false;
    }
}
