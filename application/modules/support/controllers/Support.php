<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Support extends MY_Controller {

    function __construct() {
        parent::__construct();       
        $this->load->model('Support_model', 'oMainModel');
    }

    function index() {
        if (isset($_SESSION['aCustomer']) && $_SESSION['aCustomer']->user_id > 0) {
            redirect(base_url() . 'support_dashboard/');
        }
        if (isset($_POST['submitform'])) {
            $lastId = $this->oMainModel->login();
            if (is_object($lastId) && !empty($lastId)) {
                $_SESSION['aCustomer'] = $lastId;
                $language = $this->input->post('language');
                update_config(array('language' => $language));
                redirect(base_url() . 'support_dashboard/');
            } else if ($lastId == "Invalid") {
                set_message(lang('Invalid login details'), 'e');
                redirect(support_url());
            } else if ($lastId == "Inactive") {
                set_message(lang('Your account is not active. Please contact administrator'), 'e');
                redirect(support_url());
            } else {
                set_message($lastId, 'e');
                redirect(support_url());
            }
        }
        $data['aLanguage'] = $this->common_model->get_languages();
        $data['title'] = lang("Log in");
        $this->load->view('login/login', $data);
        hide_message();
    }

    function logout() {
        session_destroy();
        header('location:' . support_url());
    }

    function forgot_password() {
        if (isset($_SESSION['aCustomer']) && $_SESSION['aCustomer']->user_id > 0) {
            redirect(base_url() . 'support_dashboard/');
        }
        if (isset($_POST['submitform'])) {
            $lastId = $this->oMainModel->forgotPassword();
            if ($lastId > 0) {
                set_message("Your new password is sent to your email id & mobile number.");
                redirect(support_url() . 'forgot_password/');
            }
        }
        $data['title'] ='Password Reset';
        $this->load->view('forgot-password', $data);
        hide_message();
    }

}
