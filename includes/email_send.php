<?php
/**
 * Simplified Email Sending
 * Uses PHP mail() function which works on most servers
 */
function sendEmailDirect($to, $subject, $message, $fromEmail, $fromName) {
    // Prepare email headers
    $headers = array();
    $headers[] = "MIME-Version: 1.0";
    $headers[] = "Content-Type: text/html; charset=UTF-8";
    $headers[] = "From: " . $fromName . " <" . $fromEmail . ">";
    $headers[] = "Reply-To: " . $fromEmail;
    $headers[] = "X-Mailer: PHP/" . phpversion();
    $headers[] = "X-Priority: 1";
    $headers[] = "Importance: High";
    
    $headersString = implode("\r\n", $headers);
    
    // Additional parameters for sendmail
    $additionalParams = "-f" . $fromEmail;
    
    // Try to send email
    $result = @mail($to, $subject, $message, $headersString, $additionalParams);
    
    return $result;
}

/**
 * Check if we can send emails
 */
function canSendEmail() {
    return function_exists('mail');
}
?>
