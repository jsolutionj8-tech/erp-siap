<?php

session_start(); //we need to start session in order to access it through CI

Class Procurement extends CI_Controller {
	public function index(){
		$data = array(
			'view'=> 'procurement/indexProc.php',
			'sideMenu'=>'menu/menuProc.php'
		);
		
		$this->load->view('mainmenu',$data);
	}
}