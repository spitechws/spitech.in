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
        $this->db->join(tbl_prefix() . 'staff as t2', 't1.staff_id=t2.staff_id', 'LEFT');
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
        $this->db->join(tbl_prefix() . 'staff as t2', 't1.staff_id=t2.staff_id', 'LEFT');
        $this->db->where($aWhere);
        $res = $this->db->get()->result();
        return $res;
    }

    function visit_list($aWhere = array()) {
        $str_select = 't1.*,t3.company_name,t4.name as service_name,t5.staff_name';
        $this->db->select($str_select);
        $this->db->from(tbl_prefix() . 'visit_follow_up as t1');
        $this->db->join(tbl_prefix() . 'visit_lead as t2', 't1.lead_id=t2.lead_id');
        $this->db->join(tbl_prefix() . 'visit_company as t3', 't1.company_id=t3.company_id');
        $this->db->join(tbl_prefix() . 'services as t4', 't2.service_id=t4.service_id');
        $this->db->join(tbl_prefix() . 'staff as t5', 't1.staff_id=t5.staff_id');
        if (isset($_GET['search_key']) && $_GET['search_key'] != '') {
            $this->db->like('company_name', $_GET['search_key']);
            $this->db->like('service_name', $_GET['search_key']);
            $this->db->like('staff_name', $_GET['search_key']);
        }
        if (isset($_GET['from_date']) && $_GET['from_date'] != "") {
            $this->db->where('date(next_date) >=', date('Y-m-d', strtotime($_GET['from_date'])));
        }
        if (isset($_GET['to_date']) && $_GET['to_date'] != "") {
            $this->db->where('date(next_date) <=', date('Y-m-d', strtotime($_GET['to_date'])));
        }
        $offset = 0;
        $limit = config_item('recrod_limit');
        if ($this->uri->segment(3)) {
            $offset = $this->uri->segment(3);
        }
        $this->db->where($aWhere);
        $this->db->order_by("t1.follow_up_id", 'desc');
        $this->db->limit($limit, $offset);
        $res = $this->db->get()->result();
        $res = parent::customPagination($res);
        return $res;
    }

}

?>