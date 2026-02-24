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

// ... rest of file (same as mail_config.php)
?>
