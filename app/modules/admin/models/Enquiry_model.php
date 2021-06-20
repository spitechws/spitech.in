<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Enquiry_model extends MY_Model {

    function __construct() {
        parent::__construct();
        parent::setTable('enquiry');
    }

    function get_list($str_select = '*', $aWhere = array()) {

        $this->db->select($str_select);
        $this->db->from(tbl_prefix() . 'enquiry as t1');
        if (isset($_GET['search_key']) && $_GET['search_key'] != '') {
            $this->db->like('first_name', $_GET['search_key']);
            $this->db->like('last_name', $_GET['search_key']);
            $this->db->or_like('mobile', $_GET['search_key']);
            $this->db->or_like('email', $_GET['search_key']);
        }
        if (isset($_GET['from_date']) && $_GET['from_date'] != '') {
            $this->db->where('DATE(created_date) >=', $_GET['from_date']);
        }
        if (isset($_GET['to_date']) && $_GET['to_date'] != '') {
            $this->db->where('DATE(created_date) <=', $_GET['to_date']);
        }
        $offset = 0;
        $limit = config_item('recrod_limit');
        if ($this->uri->segment(3)) {
            $offset = $this->uri->segment(3);
        }
        $this->db->order_by("enquiry_id", 'desc');
        $this->db->limit($limit, $offset);
        $res = $this->db->get()->result();
        $res = parent::customPagination($res);
        return $res;
    }

}

?>