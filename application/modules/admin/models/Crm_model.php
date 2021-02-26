<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Crm_model extends MY_Model {

    function __construct() {
        parent::__construct();
        parent::setTable('visit_company');
    }   

    function company_list($aWhere = array()) {
        $str_select = 't1.*,t2.staff_name';
        $this->db->select($str_select);
        $this->db->from($this->tbl_name . ' as t1');
        $this->db->join(tbl_prefix() . 'staff as t2', 't1.staff_id=t2.staff_id','LEFT');
        if (isset($_GET['search_key']) && $_GET['search_key'] != '') {
            $this->db->like('t1.company_name', $_GET['search_key']);
        }
        $offset = 0;
        $limit = config_item('recrod_limit');
        if ($this->uri->segment(3)) {
            $offset = $this->uri->segment(3);
        }
        $this->db->where($aWhere);
        $this->db->order_by("t1.company_id", 'desc');
        $this->db->limit($limit, $offset);
        $res = $this->db->get()->result();
        $res = parent::customPagination($res);
        return $res;
    }
    
    function company_details($aWhere = array()) {
        $str_select = 't1.*,t2.staff_name';
        $this->db->select($str_select);
        $this->db->from($this->tbl_name . ' as t1');
        $this->db->join(tbl_prefix() . 'staff as t2', 't1.staff_id=t2.staff_id','LEFT');           
        $this->db->where($aWhere);     
        $res = $this->db->get()->result();
        return $res;
    }
    

}

?>