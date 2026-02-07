#!/usr/bin/php
<?php

// Debugging: cat .\mdaemon\sample\data.txt | php .\mdaemon\piping\piping.php

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/upload.php';
require_once __DIR__ . '/mailing.php';

class Log
{
    public $startTime;
    public $logLocation;
    
    function __construct(){
        date_default_timezone_set('Europe/Berlin');
    }

    public function debuggingMessage($content){
        $logContent = date('[Y-m-d | H:i:s]') . " " . $content . "\n";
        $this->writeToLogFile($logContent);
        echo $logContent;
    }
    private function writeToLogFile($logContent){
if (isset($this->logLocation)) {

if (!is_dir($this->logLocation)) {
        mkdir($this->logLocation, 0777, true);
    }

    $logFileName = $this->logLocation . date('Y-m-d-') . 'log-piping.log';

    file_put_contents($logFileName, $logContent, FILE_APPEND);
}
    }
    public function writeLog($keepEmail){
    }
}

class Ticket
{
    public $ticketRaw;
    public $ticketID;
    public $ticketUserEmail;
    public $ticketSubject;
    public $ticketBody;
    public $log;
    
    function __construct($rawDataFromMdaemon, $log){
        $this->ticketRaw = explode("\n", $rawDataFromMdaemon);
        $this->log = $log;
    }
    public function searchForUserEmail(){
        $userEmailTemp = "";
        for($i = 0; $i < count($this->ticketRaw); $i++){
            if(strpos($this->ticketRaw[$i], "From: ") !== false && strpos($this->ticketRaw[$i], "@") !== false){
                $this->ticketUserEmail = $this->ticketUserEmail . $this->ticketRaw[$i];
                for($x = 0; $x < strlen($this->ticketUserEmail); $x++){
                    if($this->ticketUserEmail[$x] == "<"){
                        for($x++; $x < strlen($this->ticketUserEmail); $x++){
                            if($this->ticketUserEmail[$x] == ">"){
                                $this->ticketUserEmail = $userEmailTemp;
                                return true;
                            } else {
                                $userEmailTemp = $userEmailTemp . $this->ticketUserEmail[$x];
                            }
                        }
                    }
                }
                $this->log->debuggingMessage("couldnt format the email correct");
                exit();
                //! Todo Log schreiben und Email zwischenspeichern
            } 
        }
        $this->log->debuggingMessage("no email found");
        exit();
        //! Todo Log schreiben und Email zwischenspeichern
    }

    public function searchForSubject(){
        for($i = 0; $i < count($this->ticketRaw); $i++){
            if(strpos($this->ticketRaw[$i], "Subject: ") !== false){
                $this->ticketSubject = str_replace("Subject: ", "" ,$this->ticketRaw[$i]);
                return true;
            }
        }
        $this->log->debuggingMessage("no subject found");
        exit();
    }

    public function getBody(){
        $raw = implode("\n", $this->ticketRaw);

        [$headers, $body] = $this->splitHeadersAndBody($raw);

        $this->ticketBody = $this->parseMimePart($headers, $body);
    }

    private function splitHeadersAndBody(string $raw): array{
        $parts = preg_split("/\R\R/", $raw, 2);
        return [
            $parts[0] ?? '',
            $parts[1] ?? ''
        ];
    }

    private function parseMimePart(string $headers, string $body): string{
        $contentType = $this->getHeaderValue($headers, 'Content-Type', 'text/plain');
        $encoding    = $this->getHeaderValue($headers, 'Content-Transfer-Encoding', '7bit');

        if (stripos($contentType, 'multipart/') === 0) {
            $boundary = $this->getBoundary($contentType);
            if (!$boundary) return '';

            $parts = preg_split('/--' . preg_quote($boundary, '/') . '/', $body);

            foreach ($parts as $part) {
                $part = trim($part);
                if ($part === '' || $part === '--') continue;

                [$pHeaders, $pBody] = $this->splitHeadersAndBody($part);
                $result = $this->parseMimePart($pHeaders, $pBody);

                if ($result !== '') return $result;
            }

            return '';
        }

        $decoded = $this->decodeBody($body, $encoding);

        if (stripos($contentType, 'text/html') !== false) {
            return $this->htmlToReadableText($decoded);
        }

        if (stripos($contentType, 'text/plain') !== false) {
            return trim($decoded);
        }

        return '';
    }

    private function getHeaderValue(string $headers, string $name, string $default = ''): string{
        if (preg_match('/^' . preg_quote($name, '/') . ':\s*(.+)$/im', $headers, $m)) {
            return trim($m[1]);
        }
        return $default;
    }

    private function getBoundary(string $contentType): ?string{
        if (preg_match('/boundary="?([^";]+)"?/i', $contentType, $m)) {
            return $m[1];
        }
        return null;
    }

    private function decodeBody(string $body, string $encoding): string{
        $body = trim($body);

        return match (strtolower($encoding)) {
            'base64' => base64_decode(preg_replace('/\s+/', '', $body)),
            'quoted-printable' => quoted_printable_decode($body),
            default => $body,
        };
    }

    private function htmlToReadableText(string $html): string{
        $html = html_entity_decode($html, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    
        $html = preg_replace('~<(br|/p|/div)>~i', "\n", $html);
        $text = strip_tags($html);
    
        $text = preg_replace('/Gesendet von.*/is', '', $text);
    
        $text = preg_replace("/\n{3,}/", "\n\n", $text);
    
        return trim($text);
    }
}

$log = new Log();
$log->logLocation = "./logs/";
$log->debuggingMessage("---");

$newTicket = new Ticket(file_get_contents("php://stdin"), $log);
$log->debuggingMessage("Received data from mailserver");
// Read data from mailserver
$newTicket->searchForUserEmail();
$log->debuggingMessage("User email adress found: " . $newTicket->ticketUserEmail);
$newTicket->searchForSubject();
$log->debuggingMessage("Found subject: " . $newTicket->ticketSubject);
$newTicket->getBody();
$log->debuggingMessage("Found body, length: " . strlen($newTicket->ticketBody));
// Uploading to database
$uploadToDatabase = new Upload($databaseHost, $databaseTable, $databaseUser, $databasePass, $log);
$uploadToDatabase->autoResponse = true;
$uploadToDatabase->mail = $mail;
$uploadToDatabase->uploadTicket($newTicket);

$log->debuggingMessage("---");