<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Product_model extends MY_Model
{

    function __construct()
    {
        parent::__construct();
        parent::setTable('product');
    }

    function add()
    {
        //debug($_FILES);
        $response = array('is_error' => '0', 'class' => 'text-success', 'msg' => '');
        $editId = $this->input->post('product_id');
        $this->form_validation->set_rules('caption', lang('Image Caption'), "required");
        $this->form_validation->set_rules('price', 'Price', "required");
        $this->form_validation->set_rules('demo_url', 'Demo URL', "required");
        if ($this->form_validation->run() == TRUE) {
            $caption = $this->input->post('caption', TRUE);
            $note = $this->input->post('note', TRUE);
            $price = $this->input->post('price', TRUE);
            $caption = $this->input->post('caption', TRUE);
            $description = $this->input->post('description', TRUE);
            $status = $this->input->post('status', TRUE);
            $demo_url = $this->input->post('demo_url', TRUE);

            $image = '';
            $row = parent::getRecord('*', array("product_id" => $editId));
            if (isset($_FILES['image']['name']) && $_FILES['image']['name'] != "") {
                $image = upload_media('image', 'jpg|jpeg|png|gif|bmp');
                if (isset($image['error'])) {
                    $image = '';
                    $response['is_error'] = 1;
                    $response['msg'] = $image['error'];
                } else {
                    $image = $image['file_name'];
                }
                //======(Checking Image)========================
                if (!empty($row) && trim($row->image) != "") {
                    remove_media($row->image);
                }
            } else {
                if (!empty($row) && trim($row->image) != "") {
                    $image = $row->image;
                }
            }
            if ($image != '') {
                $aInput = array(
                    "image" => $image,
                    "caption" => filterValue($caption),
                    "note" => filterValue($note),
                    "price" => filterValue($price),
                    "description" => filterValue($description),
                    "status" => filterValue($status),
                    "demo_url" => $demo_url
                );
                $_POST['rowId'] = $editId;
                $lastId = parent::save($this->tbl_name, $aInput, 'product_id');
                $response['msg'] = $lastId;
            } else {
                $response['is_error'] = 1;
                $response['msg'] = 'Product Image is required';
            }
        } else {
            $response['is_error'] = 1;
            $response['msg'] = validation_errors();
        }
        return $response;
    }

    function get_list($str_select = '*', $aWhere = array())
    {

        $this->db->select($str_select);
        $this->db->from(tbl_prefix() . 'product as t1');
        if (isset($_GET['search_key']) && $_GET['search_key'] != '') {
            $this->db->like('caption', $_GET['search_key']);
        }
        $offset = 0;
        $limit = config_item('recrod_limit');
        if ($this->uri->segment(3)) {
            $offset = $this->uri->segment(3);
        }
        $this->db->order_by("sequence_no", 'asc');
        $this->db->limit($limit, $offset);
        $res = $this->db->get()->result();
        $res = parent::customPagination($res);
        return $res;
    }

    //---------------front controller methods------------
}
