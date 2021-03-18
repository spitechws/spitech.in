<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Admin_crm extends MY_Controller {

    function __construct() {
        parent::__construct();
        checkAdminLogin();
        parent::setModuleUrl('admin_crm');
        $this->load->model('CRM_model', 'oMainModel');
    }

    function index() {
        $data['aGrid'] = $this->oMainModel->company_list();
        $data['moduleUrl'] = $this->moduleUrl;
        $data['title'] = "CRM";
        $data['menu'] = 'crm';
        $data['breadcrumb'] = array('' => 'CRM');
        $this->load->view('crm/index', $data);
        hide_message();
    }

    function view($company_id = 0) {
        $data['aContentView'] = $this->oMainModel->company_details(array('t1.company_id' => $company_id));
        $data['moduleUrl'] = $this->moduleUrl;
        $data['title'] = "CRM";
        $data['menu'] = 'crm';
        $data['breadcrumb'] = array('admin_crm' => 'CRM', "" => "View");
        $this->load->view('crm/view', $data);
        hide_message();
    }

    function visit_list() {
        $data['aGrid'] = $this->oMainModel->visit_list();
        $data['moduleUrl'] = $this->moduleUrl;
        $data['title'] = "CRM";
        $data['menu'] = 'crm';
        $data['breadcrumb'] = array('' => 'CRM');
        $this->load->view('crm/visit-list', $data);
        hide_message();
    }

}

?>