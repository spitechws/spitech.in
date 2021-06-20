<?php

require 'mailgun/autoload.php';

use Mailgun\Mailgun;

class MailgunMail {

    public function sendMail($to, $subject, $message, $from_name = "SpiTech") {
        $mg = Mailgun::create('5e0b926dc5885d4c0b269c7c26dcec12-4b1aa784-bb0748c4'); // For US servers
        $domain = 'spitech.net.in'; //'instalink.org.in';
        $from_email ='noreply@spitech.net.in'; // from mail must be related to verified domain only
        if($from_name!=""){
            $from_email = $from_name . '<noreply@spitech.net.in>'; 
        }        
        $params = array(
            'from' => $from_email,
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