<?php

session_start(); //we need to start session in order to access it through CI

Class Map extends CI_Controller {
	public function __construct() {
		parent::__construct();
		/* Load database */
		$this->load->model('tool_model');
		$this->load->model('user');
		$this->load->model('accounting_model');
		$this->load->model('inventory_model');
		$this->load->helper('url');
		if( ! ini_get('date.timezone') )
		{
			date_default_timezone_set('Asia/Jakarta');
		}
	}

	public function index(){
		$data['kode_pt']='10211';
		$data['site_id']='10211';
		$data['lang']='-4.83261,103.55146';
		$data['blok'] = array('02.F50','05.K57');
		$data['site_name'] = $this->accounting_model->model_list_accounting_pt_name($data);
		$this->load->view('map/block',$data);
	}

	public function shpBlock(){
		$namaShp = $this->input->post('nama_shp');
		$url=file_get_contents("http://localhost:4321/geoserver/ciputraplantation/ows?service=WFS&version=1.0.0&request=GetFeature&typeName=ciputraplantation:".$namaShp."&outputFormat=application%2Fjson");
 		echo $url;
	
	}
}