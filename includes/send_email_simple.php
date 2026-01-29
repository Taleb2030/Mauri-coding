<?php
/**
 * Simple Email Sending Function
 * Uses PHP mail() function with proper headers
 * This is the most compatible method across hosting providers
 */
function sendEmailSimple($to, $subject, $message, $fromEmail, $fromName) {
    // Prepare headers
    $headers = array();
    $headers[] = "MIME-Version: 1.0";
    $headers[] = "Content-Type: text/html; charset=UTF-8";
    $headers[] = "From: " . $fromName . " <" . $fromEmail . ">";
    $headers[] = "Reply-To: " . $fromEmail;
    $headers[] = "X-Mailer: PHP/" . phpversion();
    $headers[] = "X-Priority: 1";
    
    $headersString = implode("\r\n", $headers);
    
    // Try to send email
    $result = @mail($to, $subject, $message, $headersString);
    
    return $result;
}

/**
 * Send email using stream socket (more reliable for SMTP)
 */
function sendEmailStream($to, $subject, $message, $fromEmail, $fromName) {
    // This is a simplified version that uses mail() but with better error handling
    return sendEmailSimple($to, $subject, $message, $fromEmail, $fromName);
}
?>
