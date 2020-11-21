<?php

class Sales_model extends MY_Model {

    private $response = array("status" => "-1", "message" => "Success");

    function __construct() {
        parent::__construct();
    }

    function device_check() {
        $device_imei = $this->input->post('device_imei');
        $aWhere = array(
            "device_imei" => $device_imei
        );
        $res = get_row('staff', $aWhere);
        if (isset($res->staff_id)) {
            $this->response['status'] = 1;
            $this->response['data'] = $res;
        } else {
            $this->response["message"] = "Your device id IMEI: $device_imei is not registered by admin, please contact to your admin";
        }
        return $this->response;
    }

    function visit_list() {
        $type = $this->input->post('type');
        $staff_id = $this->input->post('staff_id');
        $aWhere = array(
            "t1.staff_id" => $staff_id
        );
        if ($type == "today") {
            $aWhere['t1.date'] = date('Y-m-d');
        }
        $str_select = 't1.*';
        $this->db->select($str_select);
        $this->db->from(tbl_prefix() . 'visit as t1');
        $this->db->where($aWhere);
        $res = $this->db->get()->result();
        if (isset($res) && !empty($res) && is_array($res)) {
            $this->response['status'] = 1;
            $this->response['data'] = $res;
        } else {
            $this->response["message"] = "No Record Found" . $this->db->last_query();
        }
        return $this->response;
    }

    function save_company() {
        $company_id = $this->input->post('company_id');
        $this->form_validation->set_rules('company_name', 'Company Name', "required");
        $this->form_validation->set_rules('contact_no', 'Contact No', "required|valid_unique_mobile[visit,contact_no,company_id,$company_id]");
        if ($this->form_validation->run() == TRUE) {
            $company_name = $this->input->post('company_name');
            $staff_id = $this->input->post('staff_id');
            $contact_person = $this->input->post('contact_person');
            $contact_no = $this->input->post('contact_no');
            $email = $this->input->post('email');
            $address = $this->input->post('address');
            $aInput = array(
                "staff_id" => $staff_id,
                "company_name" => $company_name,
                "contact_person" => $contact_person,
                "contact_no" => $contact_no,
                "email" => $email,
                "address" => $address,
                "date" => date('Y-m-d')
            );
            $_POST['rowId'] = $company_id;
            parent::save_simple('visit', $aInput, 'company_id');
            $this->response['status'] = 1;
            $this->response["message"] = "Company details saved successfully";
        } else {
            $this->response["message"] = strip_tags(validation_errors());
        }
        return $this->response;
    }

}
