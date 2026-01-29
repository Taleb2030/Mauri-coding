<?php
/**
 * Very Simple Email Function
 * Uses basic PHP mail() with minimal configuration
 */
function sendEmailBasic($to, $subject, $message, $fromEmail, $fromName) {
    // Simple headers
    $headers = "From: $fromName <$fromEmail>\r\n";
    $headers .= "Reply-To: $fromEmail\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    
    // Try to send
    $result = mail($to, $subject, $message, $headers);
    
    return $result;
}
?>
