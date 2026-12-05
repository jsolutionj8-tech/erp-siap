<?php

session_start(); //we need to start session in order to access it through CI

Class LoadRole extends CI_Controller {

	public function __construct() {
		parent::__construct();

		// Load database
		$this->load->model('role');
	}

	// Show registration page
	public function load_role_show() {
		$parent_id = $this->uri->segment(3);
		$role = array();
		$rs_role = $this->role->read_role_child_information($parent_id);
		echo json_encode($rs_role);
	}
}

?>