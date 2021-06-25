<?php

require 'mailgun/autoload.php';

use Mailgun\Mailgun;

class MailgunMail {
    /*
     * $arrParam = array(
      "to" => "",
      "subject" => "",
      "message" => "",
      "from_name" => "",
      "attachment" => ""
      );
     */

    public function sendMail($arrParam) {
        $mg = Mailgun::create('5e0b926dc5885d4c0b269c7c26dcec12-4b1aa784-bb0748c4'); // For US servers
        $domain = 'spitech.net.in'; //'instalink.org.in';
        $from_email = 'SpiTech <noreply@spitech.net.in>'; // from mail must be related to verified domain only
        $params = array(
            'from' => $from_email,
            'to' => $arrParam['to'],
            'subject' => $arrParam['subject'],
            'html' => $arrParam['message']
        );
        if (isset($arrParam['attachment']) && $arrParam['attachment'] != "") {            
            $params['attachment'] = [
                ['filePath' => $arrParam['attachment'], 'filename' => basename($arrParam['attachment'])]
            ];
        }
        $response = $mg->messages()->send($domain, $params);
        $this->removeAttachment($arrParam);
        return $response;
    }

    function removeAttachment($arrParam) {
        if (isset($arrParam['attachment']) && $arrParam['attachment'] != "") {
            if (file_exists($arrParam['attachment'])) {
                unlink($arrParam['attachment']);
            }
        }
    }

}

/*  iplementation */
/*
$mail=new MailgunMail();
$response=$mail->sendMail("spitechsoft@gmail.com","Demo","<h1>Demo Message</h1>");
echo '<pre>';
print_r($response);
*/