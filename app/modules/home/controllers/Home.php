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
        $pages = array('index', 'videos', 'curriculum', 'about', 'contact', 'vision-mission', 'founders-message', 'solution', 'quality-policy', 'facilities', 'directors-message', 'gallery', 'sitemap', 'facilities', 'fee-structure', 'terms-conditions', 'privacy-policy', 'faculty', 'toppers', 'disclaimer', 'download', 'course', 'enquiry', 'downloads', 'news-media', 'academic-calendar', 'faculty', 'examination', 'admission-procedure', 'code-of-conduct', 'scholarship', 'management', 'admission', 'admission-process', 'become-reseller', 'departments', 'events', 'refund-policy', 'feedback', 'imp-links', 'quote', 'videos', 'events', 'service', 'support', 'industry', 'product', 'product-details');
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

    function load_common_data($page_name) {
        $data['cms'] = get_row('cms', array('page_name' => $page_name));
        $data['aProductLink'] = $this->oMainModel->product_list();
        return $data;
    }

    function cms_page($page_name) {
        $data = $this->load_common_data($page_name);
        $cms_pages = array(
            'about', 'vision-mission', 'founders-message',
            'solution', 'facilities', 'directors-message',
            'fee-structure', 'terms-of-service',
            'privacy-policy', 'disclaimer', 'academic-calendar',
            'examination', 'admission-procedure', 'code-of-conduct',
            'scholarship', 'management', 'quality-policy', 'refund-policy',
            'placement', 'departments', 'syllabus', 'imp-links', 'edu-links', 'videos'
        );
        if (in_array($page_name, $cms_pages)) {
            $view_name = 'cms';
        } else {
            $view_name = $page_name;
        }
        switch ($page_name) {
            case "index":
                break;
            case "privacy-policy":
                break;
            case "terms-of-service":
                break;
            case "product":
                break;
            case "product-details":
                $product_id = 0;
                if (isset($_GET['product_id'])) {
                    $product_id = $_GET['product_id'];
                }
                $aProductDetails = get_row('product', array("product_id" => $product_id));
                if (isset($aProductDetails->caption)) {
                    $data["cms"]->page_title = $aProductDetails->caption;
                    $data['aProductDetails'] = $aProductDetails;
                    $data["breadcrumb"] = array("home" => "Home", "product-details?product_id=$product_id" => "Product Details", "" => $aProductDetails->caption);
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
        $data['menu'] = $data['cms']->menu;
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