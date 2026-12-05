<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Siap extends CI_Controller {

	 function __construct() {
        parent::__construct();
        $this->load->model("menu");
        $this->load->model('user');
		$this->load->model('employee');
		$this->load->model('role');
		$this->load->model('payroll_model');
		$this->load->model('landclear_model');
		$this->load->model('tool_model');
    }
	public function index()
	{
		if($this->session->userdata('logged_in','npk')){
			$data['sideMenu']="menu/menuHome.php";
			$this->load->view('mainmenu',$data);		
		}else{
		
			$this->load->view('index');	
		}
		//$this->tool_model->store_cache();
	}

	public function home(){
		if($this->session->userdata('logged_in','npk')){
			$data['sideMenu']="menu/menuHome.php";
			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}		
	}

	
}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */