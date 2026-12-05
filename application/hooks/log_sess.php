<?php

function login_session(){
	$CI = &get_instance();
	$CI->load->library('session');
	if(!$CI->session->userdata('logged_in','npk')){
		$CI->load->view('index');
	}
}