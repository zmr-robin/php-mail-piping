<?php

/* Configuration Ticket-System */

$autoResponse = true;

/* Configuration for database connection */

// $databaseHost = "192.168.1.100"; // On client / dev
// $databaseTable = "ticket";
// $databaseUser = "ticket";
// $databasePass = "ticketpass";

$databaseHost = "127.0.0.1";
$databaseTable = "ticket";
$databaseUser = "ticket";
$databasePass = "ticketpass";


// CREATE USER 'ticket'@'localhost' IDENTIFIED WITH caching_sha2_password BY 'password';
// Server IP: 192.168.1.100


/* Configuration PHPMailer */

require_once __DIR__ . '/vendor/autoload.php'; // load composer autoloader first

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

$mail = new PHPMailer(true);
//$mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
$mail->isSMTP();                                            //Send using SMTP
$mail->Host       = 'smtp.strato.de';                     //Set the SMTP server to send through
$mail->SMTPAuth   = true;                                   //Enable SMTP authentication
$mail->Username   = 'ticket@example.com';                     //SMTP username
$mail->Password   = 'password';                               //SMTP password
$mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
$mail->Port       = 465;         
$mail->CharSet = 'UTF-8';                            //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`


