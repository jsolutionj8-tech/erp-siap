<?php

session_start(); //we need to start session in order to access it through CI

Class Login extends CI_Controller {

	public function __construct() {
		parent::__construct();

		// Load database
		$this->load->model('user');
		$this->load->model('employee');
		$this->load->model('role');
		$this->load->model('tool_model');
	}

	// Show registration page
	public function user_registration_show() {
		$employee = array();
		$role = array();
		$akses = array();
		$result = $this->employee->read_employee_information();
		$rs_role = $this->role->read_role_information();
		$rs_akses = $this->role->read_akses_information();
		if($result != false){
			$employee = $result;
		}

		if($rs_role != false){
			$role = $rs_role;
		}

		if($rs_akses != false){
			$akses = $rs_akses;
		}


		$data = array(
				'view' =>'registration_form.php',
				'employee' =>$employee,
				'role' =>$role,
				'akses' => $akses
		);
		$this->load->view('mainmenu',$data);
	}

	// Check for user login process
	public function user_login_process() {
		// Nilai mentah: query di user->login() sudah memakai parameter binding.
		$data = array(
			'npk' => trim((string) $this->input->post('npk')),
			'password' => (string) $this->input->post('password')
		);

		if ($data['npk'] === '' || $data['password'] === '') {
			$data = array(
				'error_message' => 'NPK dan password wajib diisi.'
			);
			$this->load->view('index', $data);
		}else{
			//$cekSession = $this->user->cekSession($data['npk']);
			//if ($cekSession == FALSE || $data['npk'] == '1234'){
				$result = $this->user->login($data);

				if($result != FALSE){
					$sess_array = array(
						'npk' => trim($this->input->post('npk')),
						'iduser' => $result['id_user'],
						'nama' => $result['nama'],
						'lokasi' => $result['lokasi'],
						'ho_site' => $result['ho_site'],
						'token' => $result['token']
					);
			

					$_SESSION['foto'] =  $result['foto'];
					$this->user->sessHak_pt($result['id_user']);
					//$this->user->sessHak($result['id_user']);
					
					// Add user data in session
					$this->session->set_userdata('logged_in', $sess_array);
					
					$this->master->log('Login');
					redirect("siap/home");
				}else{
					$data = array(
						'warning_message' => 'NPK atau password salah, atau akun tidak aktif.'
					);
				}
			//}else{
				//$data = array(
					//	'warning_message' => 'Anda tidak bisa login, dikarenakan user sedang dipakai di tempat lain!!!'
					//);
			//}			
			$this->load->view('index', $data);
		}	
	}

	// Logout from admin page
	public function logout() {
		$login = $this->session->userdata('logged_in');
		$sess_array = array(
			'npk'=>''
		);
		if (!empty($login['npk'])) {
			$this->master->log('Logout');
			$this->db->query("DELETE FROM user_session WHERE trim(npk) = ?", array(trim($login['npk'])));
		}
		$this->session->unset_userdata('logged_in', $sess_array);
		$this->session->unset_userdata('session_hak');
		
		$data['logout_message'] = 'Successfully Logout';
		redirect('siap');
		//$this->load->view('index', $data);
	}
}

?>