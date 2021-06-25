<?php

//$arrParam = array(
//    "to" => "",   // Email address of the recipient(s). Example: "Bob <bob@host.com>". You can use commas to separate multiple recipients.
//    "subject" => "",
//    "message" => "",    
//    "cc" => "",
//    "bcc" => "",
//    "attachment" => ""  // physical path of file
//);
// param help : https://documentation.mailgun.com/en/latest/api-sending.html#sending
function send_mailgun_mail($arrParam = array()) {
    $mail = new MailgunMail();
    $response = $mail->sendMail($arrParam);
    return $response;
}

/*
  $arrParam = array(
  'api_user' => $user,
  'api_key' => $pass,
  'to' => 'example@sendgrid.com',
  'subject' => 'test of file sends',
  'html' => '<p> the HTML </p>',
  'text' => 'the plain text',
  'from' => 'example@sendgrid.com',
  'fromname' => 'spitech',
  'files[' . $fileName . ']' => '@' . $filePath . '/' . $fileName
  );
 */

function sendSendgridEmail($arrParam = array()) {
    $url = 'https://api.sendgrid.com/';
    $user = 'spitechws';
    $pass = 'idontknow#123';
    $request = $url . 'api/mail.send.json';
    $arrParam['api_user'] = $user;
    $arrParam['api_key'] = $pass;

    $session = curl_init($request);
    curl_setopt($session, CURLOPT_POST, true);
    curl_setopt($session, CURLOPT_POSTFIELDS, $arrParam);
    curl_setopt($session, CURLOPT_HEADER, false);
    curl_setopt($session, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($session);
    curl_close($session);
    $strRetMessage = json_decode($response);
    if (isset($strRetMessage->message) and $strRetMessage->message == 'success') {
        return 'success';
    } else {
        return 'fail';
    }
}
