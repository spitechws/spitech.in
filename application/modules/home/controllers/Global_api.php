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
        $this->form_validation->set_rules('to_email', 'to_email', 'required');
        $this->form_validation->set_rules('from_email', 'from_email', 'required');
        $this->form_validation->set_rules('subject', 'subject', 'required');
        $this->form_validation->set_rules('from_name', 'from_name', 'required');
        $this->form_validation->set_rules('message', 'message', 'required');
        if ($this->form_validation->run() == TRUE) {
            $to = $this->input->post('to_email');
            $from = $this->input->post('from_email');
            $subject = $this->input->post('subject');
            $from_name = $this->input->post('from_name');
            $message = $this->input->post('message');
            $file_path = $this->input->post('file_path');
            $file_name = $this->input->post('file_name');
            $arrParam = array(
                'to' => $to,
                'subject' => $subject,
                'html' => $message,
                'from' => $from,
                'fromname' => $from_name
            );
            if (isset($file_path) && isset($file_name)) {
                $arrParam['files[' . $file_name . ']'] = '@' . $file_path . '/' . $file_name;
            }
            $res = sendSendgridEmail($arrParam);
            $response['msg'] = $res;
        } else {
            $response['is_error'] = 1;
            $response['msg'] = validation_errors();
        }
        echo json_encode($response);
    }

}

?>