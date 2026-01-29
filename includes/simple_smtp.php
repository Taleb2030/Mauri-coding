<?php
/**
 * Simple SMTP Class for Gmail
 * Works without PHPMailer
 */
class SimpleSMTP {
    private $host;
    private $port;
    private $username;
    private $password;
    private $socket;
    
    public function __construct($host, $port, $username, $password) {
        $this->host = $host;
        $this->port = $port;
        $this->username = $username;
        $this->password = $password;
    }
    
    public function send($to, $subject, $message, $fromEmail, $fromName) {
        $this->socket = null;
        
        try {
            // Use stream_context for better SSL/TLS support
            $context = stream_context_create();
            $this->socket = @stream_socket_client(
                "tcp://{$this->host}:{$this->port}",
                $errno,
                $errstr,
                30,
                STREAM_CLIENT_CONNECT,
                $context
            );
            
            if (!$this->socket) {
                error_log("SMTP Connection failed: $errstr ($errno)");
                return false;
            }
            
            // Set timeout
            stream_set_timeout($this->socket, 30);
            
            // Read server greeting
            $response = $this->getResponse();
            if (substr($response, 0, 3) != '220') {
                error_log("SMTP Greeting failed: $response");
                $this->close();
                return false;
            }
            
            // Send EHLO
            $this->sendCommand("EHLO " . gethostname());
            $response = $this->getResponse();
            if (substr($response, 0, 3) != '250') {
                error_log("SMTP EHLO failed: $response");
                $this->close();
                return false;
            }
            
            // Start TLS
            $this->sendCommand("STARTTLS");
            $response = $this->getResponse();
            if (substr($response, 0, 3) != '220') {
                error_log("SMTP STARTTLS failed: $response");
                $this->close();
                return false;
            }
            
            // Enable crypto
            if (!stream_socket_enable_crypto($this->socket, true, STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT)) {
                error_log("SMTP TLS encryption failed");
                $this->close();
                return false;
            }
            
            // Send EHLO again after TLS
            $this->sendCommand("EHLO " . gethostname());
            $response = $this->getResponse();
            if (substr($response, 0, 3) != '250') {
                error_log("SMTP EHLO after TLS failed: $response");
                $this->close();
                return false;
            }
            
            // Authenticate
            $this->sendCommand("AUTH LOGIN");
            $response = $this->getResponse();
            if (substr($response, 0, 3) != '334') {
                error_log("SMTP AUTH LOGIN failed: $response");
                $this->close();
                return false;
            }
            
            $this->sendCommand(base64_encode($this->username));
            $response = $this->getResponse();
            if (substr($response, 0, 3) != '334') {
                error_log("SMTP Username failed: $response");
                $this->close();
                return false;
            }
            
            $this->sendCommand(base64_encode($this->password));
            $authResponse = $this->getResponse();
            if (strpos($authResponse, '235') === false) {
                error_log("SMTP Authentication failed: $authResponse");
                $this->close();
                return false;
            }
            
            // Send mail
            $this->sendCommand("MAIL FROM: <" . $fromEmail . ">");
            $response = $this->getResponse();
            if (substr($response, 0, 3) != '250') {
                error_log("SMTP MAIL FROM failed: $response");
                $this->close();
                return false;
            }
            
            $this->sendCommand("RCPT TO: <" . $to . ">");
            $response = $this->getResponse();
            if (substr($response, 0, 3) != '250') {
                error_log("SMTP RCPT TO failed: $response");
                $this->close();
                return false;
            }
            
            $this->sendCommand("DATA");
            $response = $this->getResponse();
            if (substr($response, 0, 3) != '354') {
                error_log("SMTP DATA failed: $response");
                $this->close();
                return false;
            }
            
            // Email headers and body
            $emailData = "From: " . $fromName . " <" . $fromEmail . ">\r\n";
            $emailData .= "To: <" . $to . ">\r\n";
            $emailData .= "Subject: " . $subject . "\r\n";
            $emailData .= "MIME-Version: 1.0\r\n";
            $emailData .= "Content-Type: text/html; charset=UTF-8\r\n";
            $emailData .= "\r\n";
            $emailData .= $message . "\r\n";
            $emailData .= ".\r\n";
            
            fwrite($this->socket, $emailData);
            $response = $this->getResponse();
            if (substr($response, 0, 3) != '250') {
                error_log("SMTP Message send failed: $response");
                $this->close();
                return false;
            }
            
            // Quit
            $this->sendCommand("QUIT");
            $this->getResponse();
            
            $this->close();
            return true;
            
        } catch (Exception $e) {
            error_log("SMTP Exception: " . $e->getMessage());
            $this->close();
            return false;
        } catch (Error $e) {
            error_log("SMTP Error: " . $e->getMessage());
            $this->close();
            return false;
        }
    }
    
    private function close() {
        if ($this->socket) {
            @fclose($this->socket);
            $this->socket = null;
        }
    }
    
    private function sendCommand($command) {
        if (!$this->socket) {
            return false;
        }
        $result = fwrite($this->socket, $command . "\r\n");
        if ($result === false) {
            error_log("SMTP: Failed to send command: $command");
        }
        return $result;
    }
    
    private function getResponse() {
        if (!$this->socket) {
            return '';
        }
        $response = '';
        $timeout = 30;
        $startTime = time();
        
        while (time() - $startTime < $timeout) {
            $str = @fgets($this->socket, 515);
            if ($str === false) {
                break;
            }
            $response .= $str;
            if (strlen($str) >= 4 && substr($str, 3, 1) == ' ') {
                break;
            }
        }
        return $response;
    }
}
?>
