<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Home extends MY_Controller {

    function __construct() {
        parent::__construct();
        parent::setModuleUrl('home');
        $this->load->model('Home_model', 'oMainModel');

        $this->load->models(array(
            'admin/Enquiry_model',
            'admin/Feedback_model',
            'admin/Quote_model',
            'admin/Banner_model', 
            'admin/Service_model',  
            'admin/Client_model',
            'admin/Product_model'
        ));
    }

    function _remap($method) {
        $pages = array('index', 'videos', 'curriculum','about', 'contact', 'vision-mission', 'founders-message', 'solution', 'quality-policy', 'facilities', 'directors-message', 'gallery', 'sitemap', 'facilities', 'fee-structure', 'terms-conditions', 'privacy-policy', 'faculty', 'toppers', 'disclaimer', 'download', 'course', 'enquiry', 'downloads', 'news-media', 'academic-calendar', 'faculty', 'examination', 'admission-procedure', 'code-of-conduct', 'scholarship', 'management', 'admission', 'admission-process', 'become-reseller', 'departments', 'events', 'refund-policy', 'feedback', 'imp-links', 'quote', 'videos', 'events', 'service', 'support', 'industry', 'product', 'product-details');
        if (config_item('is_suspended') == "1") {
            suspended();
        } else if (config_item('is_underconstruction') == "1") {
            underconstruction();
        } else if (in_array($method, $pages)) {
            $this->cms_page($method);
        } else {
            page_not_found();
        }
    }

    function cms_page($page_name) {
        $view_name = $page_name;             
        $data['aProduct'] = $this->Product_model->get_list_home();

        $cms_pages = array('about', 'vision-mission','founders-message', 'solution', 'facilities', 'directors-message', 'fee-structure', 'terms-conditions', 'privacy-policy', 'disclaimer', 'academic-calendar', 'examination', 'admission-procedure', 'code-of-conduct', 'scholarship', 'management', 'quality-policy', 'refund-policy', 'placement', 'departments', 'syllabus', 'imp-links', 'edu-links', 'videos');
        if (in_array($page_name, $cms_pages)) {
            $view_name = 'cms';
            //$menu='about';
        }

        parent::setTable('cms');
        $cms = $this->oMainModel->getRecord('t1.*', array('page_name' => $page_name));

        switch ($page_name) {
            case "index":
                $view_name = 'index';

                $str_select = 't1.image,t1.caption,t1.short_description';
                $data['aBanner'] = $this->Banner_model->get_list_home($str_select, array("t1.status" => '1'));             
                $data['aProductlist'] = $this->oMainModel->product_list_home(array(''), '3');
                $data['aProduct'] = $this->Product_model->get_list_home();             
                $data['aClient'] = $this->Client_model->get_list_home();               
                break;
            
            case "product":
                $view_name = 'product';
                $data['aProduct'] = $this->Product_model->get_list_home();
                break;

            case "product-details":
                $view_name = 'product-details';
                if (isset($_GET['product'])) {
                    $product_id = base64_decode($_GET['product']);
                }
                $aProductDetails = get_row('product', array("product_id" => $product_id));
                if (isset($aProductDetails->caption)) {
                    $cms->page_title = $aProductDetails->caption;
                    $data['aProductDetails'] = $aProductDetails;
                }
                break;   
          
            case "contact":
                $view_name = 'contact';
                $this->save_enquiry();
                break;

            case "become-reseller":
                $view_name = 'become-reseller';
                $this->save_enquiry();
                break;

            case "index":
                $view_name = 'index';
                $this->save_quote();
                break;

            case "enquiry":
                $view_name = 'enquiry';
                $this->save_enquiry();
                break;

            case "feedback":
                $view_name = 'feedback';
                $this->save_feedback();
                break;
        }

        $data['cms'] = $cms;
        $data['menu'] = $cms->menu;
        $this->load->view($view_name, $data);
    }

    function save_enquiry() {

        if ($_POST['submit']) {
            echo "Hello";
            $res = $this->oMainModel->save_enquiry();
            if ($res['is_error'] == 0) {
                set_message('Thanks for submitting enquiry, we will contact you soon.');
            } else {
                set_message($response['msg'], 'e');
            }
            redirect(base_url() . "contact/");
        }
    }

    function save_quote() {

        if ($_POST['submit']) {
            echo "Hello";
            $res = $this->oMainModel->save_quote();
            if ($res['is_error'] == 0) {
                set_message('Thanks You! we will get back to you soon.');
            } else {
                set_message($response['msg'], 'e');
            }
            redirect(base_url());
        }
    }

    function save_feedback() {

        if ($_POST['submit']) {
            echo "Hello";
            $res = $this->oMainModel->save_feedback();
            if ($res['is_error'] == 0) {
                set_message('Thanks for submitting enquiry, we will contact you soon.');
            } else {
                set_message($response['msg'], 'e');
            }
            redirect(base_url() . "feedback/");
        }
    }

}

?>