<?php

require 'mailgun/autoload.php';

use Mailgun\Mailgun;

class MailgunMail {

    public function sendMail($to, $subject, $message) {
        $mg = Mailgun::create('5e0b926dc5885d4c0b269c7c26dcec12-4b1aa784-bb0748c4'); // For US servers
        $domain = 'instalink.org.in';
        $from = 'noreply@instalink.org.in'; // from mail must be related to verified domain only
        $params = array(
            'from' => $from,
            'to' => $to,
            'subject' => $subject,
            'html' => $message
        );
        $response = $mg->messages()->send($domain, $params);
        return $response;
    }

}

/*  iplementation */
/*
$mail=new MailgunMail();
$response=$mail->sendMail("spitechsoft@gmail.com","Demo","<h1>Demo Message</h1>");
echo '<pre>';
print_r($response);
*/