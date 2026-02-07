# Mail piping with PHP

## Definition

Mail piping is a method to extract data in realtime from incoming mails.

## Use case 

While realizing my project [PHP-Ticket]() I stumbled across the problem of working with emails. The user should be able to **create a ticket by sending an email** to ticket@example.com. - But how can I convert an email into a ticket in my database?

There are two common ways:

1. **Cronjob**
    - The script will be executed every 5 minutes  
    - Problem: not in realtime 
2. **Mail piping**

## Concept 

To set up the mail piping we need a *(local)* mailserver. I used [Postfix](https://www.postfix.org/) for this. The emails will be forwarded with the alias "ticket" by [Fetchmail](https://www.fetchmail.info/index.html) *(open source software to get emails via IMAP to the local mailserver)* to a local [Postfix](https://www.postfix.org/) email. If [Postfix](https://www.postfix.org/) get a email with the "ticket" alias, a PHP script will be triggert which extract the data from the mail. 

## Server setup guide

Install [Postfix](https://www.postfix.org/) and [Fetchmail](https://www.fetchmail.info/index.html).
```bash
sudo apt install postfix
sudo apt install fetchmail
```

Create a new alias.
```bash
ticket: "|/opt/ticket/mailpipe.php"
```

Reload aliases list and restart [Postfix](https://www.postfix.org/).
```bash
sudo newaliases
sudo systemctl reload postfix
```

Configure [Fetchmail](https://www.fetchmail.info/index.html).
```bash
set daemon 30 # Request to IMAP server every 30s  
poll imap.example.com proto IMAP
     user 'ticket@example.com' with password 'password'
     ssl
     mda "/usr/sbin/sendmail ticket" # append alias ticket to email
```









