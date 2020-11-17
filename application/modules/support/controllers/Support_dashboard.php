<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Support_dashboard extends MY_Controller {

    function __construct() {
        parent::__construct();
        checkSupportLogin();
        $this->load->model('Dashboard_model', 'oMainModel');
    }

    function index() {
        $data['title'] = "Dashboard";
        $data['menu'] = 'dashboard';
        $this->load->view('dashboard/dashboard', $data);
    }

    function logout() {
        session_destroy();
        header('location:' . support_url());
    }

}
