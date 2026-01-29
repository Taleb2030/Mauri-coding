<?php
// Email Configuration
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'taleb.chrif@mifitt.net');
// App password - Gmail app passwords are 16 characters WITHOUT spaces
// Your password "zoso qdca fgen wyuv" becomes "zosoqdcafgenwyuv" (remove spaces)
define('SMTP_PASSWORD', 'zosoqdcafgenwyuv'); // 16 characters, no spaces (standard Gmail format)
define('SMTP_FROM_EMAIL', 'taleb.chrif@mifitt.net');
define('SMTP_FROM_NAME', 'Mauri-Coding Contact Form');
define('SMTP_TO_EMAIL', 'taleb.chrif@mifitt.net');
define('SMTP_TO_NAME', 'Mauri-Coding Team');

// Include SMTP classes
require_once __DIR__ . '/simple_smtp.php';
require_once __DIR__ . '/smtp_mail.php';
require_once __DIR__ . '/send_email_simple.php';
require_once __DIR__ . '/email_send.php';
require_once __DIR__ . '/email_simple.php';

/**
 * Send email using SMTP
 * Tries multiple methods for maximum compatibility
 */
function sendEmail($to, $subject, $message, $fromEmail = null, $fromName = null) {
    $fromEmail = $fromEmail ?: SMTP_FROM_EMAIL;
    $fromName = $fromName ?: SMTP_FROM_NAME;
    
    // Method 1: Try basic mail() function (simplest, works on most servers)
    $result = sendEmailBasic($to, $subject, $message, $fromEmail, $fromName);
    if ($result) {
        error_log("Email sent using basic mail() function");
        return true;
    }
    
    // Method 2: Try direct mail() function
    $result = sendEmailDirect($to, $subject, $message, $fromEmail, $fromName);
    if ($result) {
        error_log("Email sent using direct mail() function");
        return true;
    }
    
    // Method 3: Try simple mail() function
    $result = sendEmailSimple($to, $subject, $message, $fromEmail, $fromName);
    if ($result) {
        error_log("Email sent using simple mail() function");
        return true;
    }
    
    // Method 3: Try PHPMailer if available (for SMTP authentication)
    if (class_exists('PHPMailer\PHPMailer\PHPMailer')) {
        try {
            $smtp = new SMTPMail(SMTP_HOST, SMTP_PORT, SMTP_USERNAME, SMTP_PASSWORD);
            $result = $smtp->sendWithPHPMailer($to, $subject, $message, $fromEmail, $fromName);
            if ($result) {
                error_log("Email sent successfully using PHPMailer");
                return true;
            }
        } catch (Exception $e) {
            error_log("PHPMailer failed: " . $e->getMessage());
        }
    }
    
    // Method 4: Try SimpleSMTP with password WITHOUT spaces (standard Gmail format)
    try {
        $passwordNoSpaces = str_replace(' ', '', SMTP_PASSWORD);
        $smtp = new SimpleSMTP(SMTP_HOST, SMTP_PORT, SMTP_USERNAME, $passwordNoSpaces);
        $result = $smtp->send($to, $subject, $message, $fromEmail, $fromName);
        if ($result) {
            error_log("Email sent successfully using SimpleSMTP (no spaces)");
            return true;
        }
    } catch (Exception $e) {
        error_log("SimpleSMTP (no spaces) failed: " . $e->getMessage());
    }
    
    // Method 5: Try SimpleSMTP with password WITH spaces (as provided)
    try {
        $smtp = new SimpleSMTP(SMTP_HOST, SMTP_PORT, SMTP_USERNAME, SMTP_PASSWORD);
        $result = $smtp->send($to, $subject, $message, $fromEmail, $fromName);
        if ($result) {
            error_log("Email sent successfully using SimpleSMTP (with spaces)");
            return true;
        }
    } catch (Exception $e) {
        error_log("SimpleSMTP (with spaces) failed: " . $e->getMessage());
    }
    
    // All methods failed
    $lastError = error_get_last();
    if ($lastError) {
        error_log("All email sending methods failed. Last error: " . $lastError['message']);
    } else {
        error_log("All email sending methods failed. No error details available.");
    }
    
    return false;
}
?>
