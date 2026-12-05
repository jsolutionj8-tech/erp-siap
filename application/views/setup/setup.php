<?php

session_start(); //we need to start session in order to access it through CI

Class Setup extends CI_Controller {
	public function __construct() {
		parent::__construct();

		// Load database
		$this->load->model('user');
		$this->load->model('employee');
		$this->load->model('role');
		$this->load->library('pagination');
	}

	// Show registration page
	public function register_user() {
		$employee = array();
		$role = array();
		$akses = array();
		$result = $this->employee->read_employee_information();

		if($result != false){
			$employee = $result;
		}

		$data = array(
				'view' =>'setup/viewRegistration.php',
				'employee' =>$employee,
				'sideMenu'=>'menu/menuHome.php'

		);
		$this->load->view('mainmenu',$data);
	}

	public function detail_user() {
		$jmldata=$this->user->record_count();
		$jmldata = $jmldata[0];

		$batas=10;//items per page	
		$ispage = $this->uri->segment(3);	
		$page = 0;
		if($ispage != ""){
	        $page = $ispage;
			$start = ($ispage-1)*$batas;
		}
		else {
			$page = 1;
			$start = 0;
		}

		$jmlhalaman = ceil($jmldata/$batas);
		$results =  $this->user->fetch_data($batas,$start);
		if ($results != false) {

			$data = array(
				'view' =>'setup/viewDetail.php',
				'results' => $results,
				'sideMenu'=>'menu/menuHome.php',
				'jmlhalaman' => $jmlhalaman,
				'page' => $page
			);
		}else{
			$data = array(
				'view' =>'setup/viewDetail.php',
				'sideMenu'=>'menu/menuHome.php',
				'jmlhalaman' => $jmlhalaman,
				'page' => $page
			);
		}
		
		$this->load->view('mainmenu',$data);
	}

	public function detail_info_user() {
		$employee = array();
		$user = array();

		$id = $this->uri->segment(3);

		$result = $this->employee->read_employee_information();
		$user = $this->user->read_user_information_byid($id);

		if($result != false){
			$employee = $result;
		}	

		if($user != false){
			foreach($user as $bom){
				$emp_id = $bom->npk;
			}

			
			$empdat = $this->employee->read_employee_information_byid($emp_id);
			$hak_akses = $this->role->read_akses_information($id);

			$data = array(
				'view' =>'setup/viewRegistration.php',
				'employee' =>$employee,
				'akses' => $hak_akses,
				'sideMenu'=>'menu/menuHome.php',
				'user' => $user,
				'empdat' => $empdat
			);
		}else{
			$data = array(
				'view' =>'setup/viewRegistration.php',
				'employee' =>$employee,
				'sideMenu'=>'menu/menuHome.php'

			);
		}

		
		$this->load->view('mainmenu',$data);
	}

	public function delete_user() {
		$id = $this->uri->segment(3);
		if ($this->uri->segment(3) != "") {
			$this->user->delete_user_data($id);
		}
		redirect('setup/detail_user');
	}

	public function entry_user_data() {
		$rs_data = array(
			'password' => $this->input->post('password'),
			'password_rc' => $this->input->post('password_rc'),
			'npk' => $this->input->post('npk'),
			'check_list' => $this->input->post('check_list')

		);
		//print_r($rs_data);
		//die();
		if ($this->input->post('password') != $this->input->post('password_rc')) {
			$this->session->set_userdata('warning_message', "password & konfirmasi password tidak sama!");
			redirect('setup/register_user');
		}else{
			$return = $this->user->insert_user($rs_data);
			if ($return == '1') {
				redirect('setup/detail_user');
			}else{
				$this->session->set_userdata('warning_message', $return);
				redirect('setup/register_user');
			}
		}
	}

	public function edit_user_data() {
		$rs_data = array(
			'id' => $this->input->post('id_hid'),
			'password' => $this->input->post('password'),
			'password_rc' => $this->input->post('password_rc'),
			'npk' => $this->input->post('npk_hid'),
			'check_list' => $this->input->post('check_list')
		);

		if ($this->input->post('password') != $this->input->post('password_rc')) {
			$this->session->set_userdata('warning_message', "password & konfirmasi password tidak sama!");
			redirect('setup/register_user');
		}else{
			$return = $this->user->edit_user($rs_data);
			if ($return == false) {
				redirect('setup/detail_user');
			}else{
				redirect('setup/detail_user');
			}
		}
	}
}
