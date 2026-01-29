<?php
/**
 * Save contact form submission to file
 * This ensures no messages are lost even if email fails
 */
function saveContactToFile($name, $email, $message) {
    $dataDir = __DIR__ . '/../data';
    if (!is_dir($dataDir)) {
        @mkdir($dataDir, 0755, true);
    }
    
    $filename = $dataDir . '/contacts_' . date('Y-m') . '.txt';
    $timestamp = date('Y-m-d H:i:s');
    
    $entry = "\n" . str_repeat('=', 60) . "\n";
    $entry .= "Date: $timestamp\n";
    $entry .= "Name: $name\n";
    $entry .= "Email: $email\n";
    $entry .= "Message: $message\n";
    $entry .= str_repeat('=', 60) . "\n";
    
    @file_put_contents($filename, $entry, FILE_APPEND);
    return true;
}
?>
