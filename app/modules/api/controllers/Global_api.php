<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Global_api extends MY_Controller {

    function __construct() {
        parent::__construct();
        parent::setModuleUrl('global_api');
    }

    function send_email() {
        $response = array('is_error' => '0', 'msg' => '');
        $this->form_validation->set_rules('to', 'to', 'required|valid_email');
        $this->form_validation->set_rules('subject', 'subject', 'required');
        $this->form_validation->set_rules('message', 'message', 'required');
        if ($this->form_validation->run() == TRUE) {
            $to = $this->input->post('to', TRUE);
            $subject = $this->input->post('subject', TRUE);
            $message = $this->input->post('message', TRUE);
            $arrParam = array(
                'to' => $to,
                'subject' => $subject,
                'message' => $message
            );            
            //---attachmetn------------
            if (isset($_FILES['file']['tmp_name'])) {
                $file_name = time() . '_' . $_FILES['file']['name'];
                $upload_path = config_item('mail_api_attachments') . $file_name;
                move_uploaded_file($_FILES['file']['tmp_name'], $upload_path);
                $arrParam['attachment'] = $upload_path;
            }
            send_mailgun_mail($arrParam);
            $response['msg'] = "success";
        } else {
            $response['is_error'] = 1;
            $response['msg'] = validation_errors();
        }
        echo json_encode($response);
    }

}

?>