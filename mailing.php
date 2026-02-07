<?php

class Mail {

    public $ticket;
    public $ticketID;
    public $mail;

    function __construct($mail, $ticket, $ticketID){
        $this->ticket = $ticket;
        $this->mail = $mail;
        $this->ticketID = $ticketID;
    }

    function sendAutoResponse(){

        require_once "template_auto_gen.php";

        $ticketUserEmail = $this->ticket->ticketUserEmail;

        //Recipients
        
        $this->mail->setFrom('ticket@zmro.de', 'Ticket-System');
        $this->mail->addAddress($ticketUserEmail, $ticketUserEmail);   
        
        //$mail->addCC('cc@example.com');
        
        $this->mail->isHTML(true);                                  
        $this->mail->Subject = $this->ticket->ticketSubject . " [#" . $this->ticketID . "]";
        $this->mail->Body    = $templateAutoResponse;
        $this->mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

        try {
            $this->mail->send();
            $this->ticket->log->debuggingMessage("Auto response sent.");
        } catch (Exception $e) {
            $this->ticket->log->debuggingMessage("Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
        }

    }

}