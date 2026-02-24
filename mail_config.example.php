<?php
/**
 * Email Configuration Template (SMTP via Gmail)
 * 
 * DO NOT commit the actual mail_config.php file to git!
 * Copy this file to mail_config.php and fill in your credentials.
 */

// Gmail SMTP Settings
// Get credentials: https://support.google.com/accounts/answer/185833 (App Passwords)
define('MAIL_HOST', 'smtp.gmail.com');
define('MAIL_PORT', 587);
define('MAIL_USERNAME', 'your-gmail@gmail.com');           // ← Fill your Gmail
define('MAIL_PASSWORD', 'your-16-char-app-password');     // ← Fill your App Password
define('MAIL_FROM_ADDRESS', 'your-gmail@gmail.com');      // ← Same as USERNAME
define('MAIL_FROM_NAME', 'Login System');

/**
 * Function to send email via PHPMailer (must be in project root or adjust path)
 */
function sendEmailViaGmail($toEmail, $subject, $body, $isHtml = true) {
    // Check if PHPMailer files exist
    $phpmailerDir = __DIR__ . '/vendor/phpmailer/phpmailer/src';
    if (!is_dir($phpmailerDir)) {
        return [
            'success' => false,
            'error' => 'PHPMailer not installed. Run: composer require phpmailer/phpmailer'
        ];
    }

    try {
        require_once($phpmailerDir . '/PHPMailer.php');
        require_once($phpmailerDir . '/SMTP.php');
        require_once($phpmailerDir . '/Exception.php');

        $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
        
        // SMTP settings
        $mail->isSMTP();
        $mail->Host = MAIL_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = MAIL_USERNAME;
        $mail->Password = MAIL_PASSWORD;
        $mail->SMTPSecure = 'tls';
        $mail->Port = MAIL_PORT;
        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            ]
        ];

        // Sender & Recipient
        $mail->setFrom(MAIL_FROM_ADDRESS, MAIL_FROM_NAME);
        $mail->addAddress($toEmail);

        // Email content
        $mail->isHTML($isHtml);
        $mail->Subject = $subject;
        $mail->Body = $body;

        if (!$mail->send()) {
            return [
                'success' => false,
                'error' => $mail->ErrorInfo
            ];
        }

        return ['success' => true];
    } catch (Exception $e) {
        return [
            'success' => false,
            'error' => $e->getMessage()
        ];
    }
}


?>
