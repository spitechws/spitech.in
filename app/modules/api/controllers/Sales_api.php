<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Sales_api extends MY_Controller {

     private $response = array("status" => "-1", "message" => "Invalid API Key");

    function __construct() {
        parent::__construct();
        parent::setModuleUrl('sales_api');
        $this->load->model('Sales_model', 'oMainModel');
    }

    function home_counters() {
        if (is_authorized()) {
           $this->response = $this->oMainModel->home_counters();           
        }       
       send_response($this->response);
    }
    
    function device_check() {
        if (is_authorized()) {
            $this->response = $this->oMainModel->device_check();            
        }        
        send_response($this->response);
    }
    
    function company_list() {
        if (is_authorized()) {
           $this->response = $this->oMainModel->company_list();           
        }       
       send_response($this->response);
    }
    
    function company_save() {
        if (is_authorized()) {
           $this->response = $this->oMainModel->company_save();           
        }       
       send_response($this->response);
    }
    
    function visit_list() {
        if (is_authorized()) {
           $this->response = $this->oMainModel->visit_list();           
        }       
       send_response($this->response);
    }
    function visit_save() {
        if (is_authorized()) {
           $this->response = $this->oMainModel->visit_save();           
        }       
       send_response($this->response);
    }
    function service_list() {
        if (is_authorized()) {
           $this->response = $this->oMainModel->service_list();           
        }       
       send_response($this->response);
    }

}
