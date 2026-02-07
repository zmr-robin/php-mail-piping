<?php

class Upload {
    
    private $host;
    private $table;
    private $user;
    private $password;
    private $dbh;
    public $ticket;
    public $log;
    public $autoResponse;
    public $mail;

    function __construct ($host, $table, $user, $password, $log){
        $this->host = $host;
        $this->table = $table;
        $this->user = $user;
        $this->password = $password;
        $this->log = $log;
        try {
            $this->dbh = new PDO("mysql:host=$this->host;dbname=$this->table", $this->user, $this->password);
            $this->writeToLogs("Successfully connected to mysql databse.");
        } catch (PDOException $e) {
            $this->writeToLogs("Failed connection to database. Please make sure the mysql database service is running.");
            $this->writeToLogs($e);
            exit;
        }
    }

    function writeToLogs($content){
        if (isset($this->log)){
            $this->log->debuggingMessage($content);
        }
    }

    function uploadTicket($newTicket){

        $this->ticket = $newTicket;
        $subject = $this->ticket->ticketSubject;

        $ticketID = "";

        // Extracts ticket id from subject string
        for ($i = 0; $i < strlen($subject); $i++){
            if($subject[$i] == "[" && $subject[$i + 1] == "#"){
                $i += 2;
                while($subject[$i] != "]" ){
                    $ticketID = $ticketID . $subject[$i];
                    $i ++;
                } 
            }
        }
        // If ticket id found append to existing ticket, else create new ticket
        if ($ticketID != ""){
            $this->appendToTicket($ticketID);
        } else {
            $this->createTicket();
        }
    }

    private function createTicket() {
        
        $ticketUserEmail = $this->ticket->ticketUserEmail;
        $ticketSubject = $this->ticket->ticketSubject;
        $query = "INSERT INTO ticket (UserEmail, Subject) VALUES ('$ticketUserEmail', '$ticketSubject')";
        $this->dbh->query($query);
        $ticketID = $this->dbh->lastInsertId();
        $this->writeToLogs("New ticket with ID " . $ticketID . " created.");
        $this->appendToTicket($ticketID);

        if ($this->autoResponse) {
            $sendAutoResponse = new Mail($this->mail, $this->ticket, $ticketID);
            $sendAutoResponse->sendAutoResponse();
        }

    }

    private function appendToTicket($ticketID) {

        $queryCheckIfTicketExist = $this->dbh->query("SELECT * FROM ticket WHERE TicketID = $ticketID ;");
        $resultCheckForTicket = $queryCheckIfTicketExist->fetchAll();
        $ticketUserEmail = $this->ticket->ticketUserEmail;
        $ticketBody = $this->ticket->ticketBody;

        if (!empty($resultCheckForTicket)){
            $this->writeToLogs("Found the ticket ID in database.");
            $queryUploadToMessageTable = 'INSERT INTO messages (TicketID, UserID, Content) VALUES ('
            . $ticketID . ', "' . addslashes($ticketUserEmail) . '", "' . addslashes($ticketBody) . '")';
            $this->dbh->query($queryUploadToMessageTable);
        } else {
            $this->writeToLogs("Couldn't find ticket ID in database.");
            $this->createTicket();
        }

    }
}

