<?php 
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Admin_quote extends MY_Controller {

  function __construct() {        
    parent::__construct();
    checkAdminLogin();
    parent::setModuleUrl('admin_quote');
    $this->load->model('Quote_model','oMainModel');
  }

  function index() {
    $str_select='t1.*';
    $data['aGrid']=$this->oMainModel->get_list($str_select);   
    $data['moduleUrl']=$this->moduleUrl;
    $data['title']=lang("Quote");
    $data['menu']='modules';
    $data['breadcrumb']=array(''=>'Quote');
    $this->load->view('quote-index',$data);
    hide_message();
  }

  function add($editId=0) {  
  if(isset($_POST['submitform'])){           
      $response=$this->oMainModel->add();
      if($response['is_error']==0){
        set_message('Quote saved successfully');
        redirect($this->moduleUrl);
      }else{
        set_message($response['msg'],'e');        
      }     
    }              
    $data['aContentInfo']=$this->oMainModel->getRecord('*',array("quote_id"=>$editId)); 
    $data['moduleUrl']=$this->moduleUrl;
    $data['title']=lang("Quote");
    $data['menu']='modules';
    $data['breadcrumb']=array('admin_quote'=>'Quote',''=>'Manage Quote');
    $this->load->view('quote-form',$data);
  } 

  function delete($delete_id){
    if($delete_id>0){
      $this->oMainModel->delete('quote',array("quote_id"=>$delete_id)); 
      set_message('Quote deleted successfully');
    }
    redirect($this->moduleUrl);         
  }

}
?>