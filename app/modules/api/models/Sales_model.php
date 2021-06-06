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

    function company_list() {
        $type = $this->input->post('type');
        $staff_id = $this->input->post('staff_id');
        $aWhere = array(
            "t1.staff_id" => $staff_id
        );
        if ($type == "today") {
            $aWhere['t1.date'] = date('Y-m-d');
        }
        $str_select = "t1.*,t2.staff_name,DATE_FORMAT(t1.date,'%d/%b/%Y') as date";
        $this->db->select($str_select);
        $this->db->from(tbl_prefix() . 'visit_company as t1');
        $this->db->join(tbl_prefix() . 'staff as t2', 't1.staff_id=t2.staff_id');
        $this->db->where($aWhere);
        $res = $this->db->get()->result();
        if (isset($res) && !empty($res) && is_array($res)) {
            foreach ($res as $key => $value) {
                $count = get_count('visit_lead', array('company_id' => $value->company_id));
                $res[$key]->lead_count = $count;
            }
            $this->response['status'] = 1;
            $this->response['data'] = $res;
        } else {
            $this->response["message"] = "No Record Found";
        }
        return $this->response;
    }

    function company_save() {
        $company_id = $this->input->post('company_id');
        $this->form_validation->set_rules('contact_person', 'Contact Person Name', "required");
        $this->form_validation->set_rules('company_name', 'Company Name', "required");
        $this->form_validation->set_rules('contact_no', 'Contact No', "required|valid_unique_mobile[visit_company,contact_no,company_id,$company_id]");
        if ($this->form_validation->run() == TRUE) {
            $company_name = $this->input->post('company_name');
            $staff_id = $this->input->post('staff_id');
            $contact_person = $this->input->post('contact_person');
            $contact_no = $this->input->post('contact_no');
            $email = $this->input->post('email');
            $address = $this->input->post('address');
            $whatsapp = $this->input->post('whatsapp');
            $aInput = array(
                "staff_id" => $staff_id,
                "whatsapp" => $whatsapp,
                "company_name" => $company_name,
                "contact_person" => $contact_person,
                "contact_no" => $contact_no,
                "email" => $email,
                "address" => $address,
                "date" => date('Y-m-d')
            );
            $aStaff = get_row('staff', array("staff_id" => $staff_id));
            if (isset($aStaff->staff_id)) {
                $_POST['rowId'] = $company_id;
                parent::save_simple('visit_company', $aInput, 'company_id');
                $this->response['status'] = 1;
                $this->response["message"] = "Company details saved successfully";
            } else {
                $this->response["message"] = "This staff not exist";
            }
        } else {
            $this->response["message"] = strip_tags(validation_errors());
        }
        return $this->response;
    }

    function visit_list() {
        $company_id = $this->input->post('company_id');
        $staff_id = $this->input->post('staff_id');
        $aWhere = array(
            "t1.staff_id" => $staff_id
        );
        if (isset($company_id) && $company_id > 0) {
            $aWhere['t1.company_id'] = $company_id;
        }
        if (isset($staff_id) && $staff_id > 0) {
            $aWhere['t1.staff_id'] = $staff_id;
        }
        $str_select = "t1.*";
        $this->db->select($str_select);
        $this->db->from(tbl_prefix() . 'visit_lead as t1');
        $this->db->where($aWhere);
        $res = $this->db->get()->result();
        if (isset($res) && !empty($res) && is_array($res)) {
            $status_value = visit_status();
            $response_value = response_type();
            foreach ($res as $key => $value) {
                $res[$key]->status_value = $status_value[$value->status];
                $res[$key]->response_value = $response_value[$value->response];
            }
            $this->response['status'] = 1;
            $this->response['data'] = $res;
        } else {
            $this->response["message"] = "No Record Found";
        }
        return $this->response;
    }

    function visit_save() {
        $rowId = $this->input->post('visit_id');
        $this->form_validation->set_rules('company_id', 'Company Id', "required");
        $this->form_validation->set_rules('staff_id', 'Staff Id', "required");
        $this->form_validation->set_rules('discussion_summary', 'Discussion Summary is required', "required");
        if ($this->form_validation->run() == TRUE) {
            $company_id = $this->input->post('company_id');
            $staff_id = $this->input->post('staff_id');
            $discussion_summary = $this->input->post('discussion_summary');
            $next_date = $this->input->post('next_date');
            $status = $this->input->post('status');
            $cost_estimate = $this->input->post('cost_estimate');
            $next_date = $this->input->post('next_date');
            $response = $this->input->post('response');
            $service_id = $this->input->post('service_id');
            $aInput = array(
                "staff_id" => $staff_id,
                "status" => $status,
                "service_id" => $service_id,
                "cost_estimate" => $cost_estimate,
                "response" => $response,
                "discussion_summary" => $discussion_summary,
                "company_id" => $company_id,
                "datetime" => date('Y-m-d h:i:s'),
                "next_date" => date('Y-m-d', strtotime($next_date))
            );
            $aStaff = get_row('staff', array("staff_id" => $staff_id));
            if (isset($aStaff->staff_id)) {
                $_POST['rowId'] = $rowId;
                parent::save_simple('visit_lead', $aInput, 'visit_id');
                $this->response['status'] = 1;
                $this->response["message"] = "Company lead saved successfully";
            } else {
                $this->response["message"] = "This staff not exist";
            }
        } else {
            $this->response["message"] = strip_tags(validation_errors());
        }
        return $this->response;
    }

    function service_list() {
        $str_select = "t1.*";
        $this->db->select($str_select);
        $this->db->from(tbl_prefix() . 'services as t1');
        $res = $this->db->get()->result();
        if (isset($res) && !empty($res) && is_array($res)) {
            $this->response['status'] = 1;
            $this->response['data'] = $res;
        } else {
            $this->response["message"] = "No Record Found";
        }
        return $this->response;
    }

    function home_counters() {
        $staff_id = $this->input->post('staff_id');

        $temp = new stdClass();
         $temp->target_achieved_count = 0;

        $aWhere = array(
            "staff_id" => $staff_id
        );
        $temp->company_count = get_count('visit_company', $aWhere);
        
        $aWhere = array(
            "staff_id" => $staff_id,
            'status' => "1"
        );
        $temp->converted_count = get_count('visit_follow_up', $aWhere);
       
        $aWhere = array(
            "staff_id" => $staff_id,
            'next_date' => date('Y-m-d')
        );
        $temp->today_visit_count = get_count('visit_follow_up', $aWhere);

        $this->response['status'] = 1;
        $this->response['message'] = "success";
        $this->response['data'] = $temp;
        return $this->response;
    }

}
