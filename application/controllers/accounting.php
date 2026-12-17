<?php
ini_set('memory_limit', '-1');
ini_set('max_execution_time', 0);
session_start(); //we need to start session in order to access it through CI

Class Accounting extends CI_Controller {
	public function __construct() {
		parent::__construct();
		// Load database
		$this->load->library('pagination');
		$this->load->model('user');
		$this->load->model('laporan_accounting_model');
		$this->load->model('accounting_model');
		$this->load->model('tool_model');
		$this->load->model('landclear_model');
		$this->load->helper('url');
		// if( ! ini_get('date.timezone') )
		// {
			date_default_timezone_set('Asia/Jakarta');
		//}
	}

	public function index(){
		$data = array(
				'view'=> 'accounting/indexAccounting.php',
				'sideMenu'=>'menu/menuAccounting.php'
		);
		
		$this->load->view('mainmenu',$data);
	}

	public function list_site(){
		$param['site'] = $this->input->post('site');
		$param['ispabrik'] = $this->input->post('ispabrik');

		$result = $this->accounting_model->fetch_site_popup($param);	
		$output=array('data'=>$result);
		echo json_encode($output);
	}
	
	public function get_by_pt(){
		if($this->session->userdata('logged_in','npk')){
			$param['site_id'] = $this->uri->segment(3);
			$data = $this->accounting_model->model_get_by_pt($param);
			$output=array('data'=>$data);
			echo json_encode($output);
		}else{
			$this->load->view('index');
		}
	}

	public function saldo_awal_perkiraan(){
		$data['view'] = "accounting/saldo_awal_perkiraan.php";	
		$data['sideMenu'] = "menu/menuAccounting.php";	
		$this->load->view('mainmenu',$data);
	}

	public function list_perkiraan(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		if(empty($data['kode_pt'])){
			$data['kode_pt'] = $this->input->post('kode_pt_penerima');
		}
		$data['level'] = $this->input->post('level');
		$data['tipe'] = $this->input->post('tipe');
		$data = $this->accounting_model->get_kode_perkiraan($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_saldo_awal(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['tahun'] = $this->input->post('tahun');
		$data['bulan'] = $this->input->post('bulan');
		$data['perkiraan'] = $this->input->post('perkiraan');
		$sql = $this->accounting_model->saldo_awal_proses($data,$status);
		if ($status == 'isi'){
				$output=array('output'=>'isi');
		}else{
			if ($sql){					
				$output=array('output'=>'true');	
			}else{
				$output=array('output'=>'fail');
			}
		}
		echo json_encode($output);
	}

	public function load_saldo_awal(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['tahun'] = $this->input->post('tahun');
		$data['bulan'] = $this->input->post('bulan');
		$data['perkiraan'] = $this->input->post('perkiraan');
		$data = $this->accounting_model->list_saldo_awal($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function saldo_awal_insert(){
		$data['kode_pt'] = $this->input->post('site-id');
		$data['tahun'] = $this->input->post('tahun');
		$data['bulan'] = $this->input->post('bulan');
		$data['perkiraan'] = $this->input->post('perkiraan');
		$data['sync'] = $this->input->post('sync');
		$type = $this->input->post('type');
		$dataDetail = array(
			'kode_account' => $this->input->post('account'),
			'last_kode_account' => $this->input->post('hid_account'),
			'saldo_awal' => $this->input->post('saldo_awal'),
			'saldo_akhir' => $this->input->post('saldo_akhir'),
		);	

		$status="";
		if ($type == "posting"){
			$status="";
			$sql = $this->accounting_model->posting_saldo_awal($data,$dataDetail,$status);	
		}else{
	 		$sql = $this->accounting_model->insert_saldo_awal($data,$dataDetail);	
		}	

		if ($sql == true){
			$output=array('output'=>'true');	
		}else{
			if ($status == "not_balance"){
				$output=array('output'=>'not_balance');
			}else{
				$output=array('output'=>'false');
			}			
		}		
	
		echo json_encode($output);
	}

	public function reverse_saldo_awal(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['tahun'] = $this->input->post('tahun');
		$data['bulan'] = $this->input->post('bulan');
		$status="";
		$sql = $this->accounting_model->reverse_saldo_awal($data,$status);	

		if ($sql == true){
			$output=array('output'=>'true');	
		}else{
			if ($status == "is_trans"){
				$output=array('output'=>'is_trans');
			}else{
				$output=array('output'=>'false');
			}			
		}		
		echo json_encode($output);
	}

	public function cetak_saldo_awal(){
		$this->load->library('fpdf');
		$data['kode_pt'] = $this->uri->segment(3);
		$data['tahun'] = $this->uri->segment(4);
		$data['bulan'] = $this->uri->segment(5);
		$data['perkiraan'] = $this->uri->segment(6);
		$data['judul'] = 'Daftar Saldo Awal Perkiraan';
		$data['firstlevel'] = $this->laporan_accounting_model->firstlevelSA($data);
		$data['secondlevel'] = $this->laporan_accounting_model->secondLevelSA($data);
		$this->load->view('accounting/laporan/act_master1',$data);
	}

	public function setting_otomatis_jurnal(){
		$data['view'] = "accounting/setting_otomatis_jurnal.php";		
		$data['sideMenu'] = "menu/menuAccounting.php";	
		$this->load->view('mainmenu',$data);
	}

	public function list_jenis_jurnal(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->accounting_model->get_jenis_jurnal($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function load_jurnal_otomatis(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['kode_transaksi'] = $this->input->post('jenis');
		$data['kel'] = $this->input->post('kel');

		$data = $this->accounting_model->list_jurnal_otomatis($data);


		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function list_aktivitas(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['level'] = $this->input->post('level');
		$data['kode_perkiraan'] = str_replace('-','',$this->input->post('kode_perkiraan'));
		$data['dept'] = $this->input->post('dept');
		$data['kode_departemen'] = $this->input->post('kode_departemen');
		$data = $this->accounting_model->get_kode_aktivitas($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function otomatis_jurnal_insert(){
		$data['kode_pt'] = $this->input->post('site-id');
		$data['jenis'] = $this->input->post('jenis-id');
		$data['sync'] = $this->input->post('sync');
		$type = $this->input->post('type');

		$dataDetail = array(
			'kode_account' => $this->input->post('kode_perkiraan'),
			'last_kode_account' => $this->input->post('hid_kode_perkiraan'),
			'saldo_awal' => $this->input->post('saldo_awal'),
			'desc' => $this->input->post('description'),
			'kode_aktivitas' => $this->input->post('kode_aktivitas'),
			'status' => $this->input->post('status'),
			'kel' => $this->input->post('kel'),
			'jurnal' => $this->input->post('jurnal')
		);	


		if ($type == "tkspt"){
			$status="";
			$sql = $this->accounting_model->tambah_ke_semua_pt_jo($data,$dataDetail);	
		}else{
	 		$sql = $this->accounting_model->insert_jurnal_otomatis($data,$dataDetail);	
		}	

		if ($sql == true){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
			
		}		
	
		echo json_encode($output);
	}

	public function update_flag_jurnal_otomatis(){
		$data['kode_pt'] = $this->input->post('id1');
		$data['jenis'] = $this->input->post('id2');
		$data['kode_perkiraan'] = str_replace('-', '', $this->input->post('id3'));
		$result = $this->accounting_model->update_jurnal_otomatis_flag($data);
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	public function jurnal_otomatis_delete_detail(){
		$data['kode_perkiraan'] = $this->input->post('id1');
		$data['kode_pt'] = $this->input->post('id_heading1');
		$data['kode_transaksi'] = $this->input->post('id_heading2');

		$result = $this->accounting_model->jurnal_otomatis_detail_delete($data);
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	public function cetak_jurnal_otomatis(){
		$this->load->library('fpdf');
		$data['kode_pt'] = $this->uri->segment(3);
		$data['firstlevel'] = $this->laporan_accounting_model->firstlevelSJO($data);
		$data['secondlevel'] = $this->laporan_accounting_model->secondLevelSJO($data);
		$this->load->view('accounting/laporan/act_master3',$data);
	}

	public function load_setup_jurnal(){
		$data['kode_pt'] = $this->input->post('kode_pt');

		$data = $this->accounting_model->list_setup_jurnal($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function setup_jurnal_insert(){
		$data['kode_pt'] = $this->input->post('site-id');
		$data['sync'] = $this->input->post('sync');


		$dataDetail = array(
			'kode' => $this->input->post('br_kode'),
			'last_kode' => $this->input->post('hid_br_kode'),
			'nama' => $this->input->post('br_nama'),

		);	


 		$sql = $this->accounting_model->insert_setup_jurnal($data,$dataDetail);	
	

		if ($sql == true){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
			
		}		
	
		echo json_encode($output);
	}


	public function update_flag_setup_jurnal(){
		$data['kode_pt'] = $this->input->post('id1');
		$data['kode_transaksi'] = $this->input->post('id2');
		$result = $this->accounting_model->update_jurnal_setup_jurnal($data);
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	public function setup_jurnal_detail(){
		$data['kode_transaksi'] = $this->input->post('id1');
		$data['kode_pt'] = $this->input->post('id_heading1');


		$result = $this->accounting_model->setup_jurnal_delete($data);
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	public function penerimaan_pengeluaran(){
		if($this->session->userdata('logged_in','npk')){
			$batas=10;//items per page	
			$ispage = $this->uri->segment(3);	
			
			if (empty($_POST['filter'])){
				$data['search'] = strtoupper($this->uri->segment(4));
			}else{
				$data['search'] = strtoupper($this->input->post('filter'));
			}	

			$filter = 'or';
			if($ispage != ""){
		        $data['page'] = $ispage;
				$start = ($ispage-1)*$batas;
			}
			else {
				$data['page'] = 1;
				$start = 0;
			}

			$data['results'] = $this->accounting_model->list_permohonan_pengeluaran($data,$batas,$start,$filter);
			$data['count'] = $this->accounting_model->list_permohonan_pengeluaran($data,null,null,$filter);
			$jmldata = count($data['count']);

			$data['view'] = "accounting/permohonan_pengeluaran.php";
			$data['sideMenu'] = "menu/menuAccounting.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function form_penerimaan_pengeluaran(){
		if($this->session->userdata('logged_in','npk')){
			$data['view'] = "accounting/form_penerimaan_pengeluaran.php";
			$data['sideMenu'] = "menu/menuAccounting.php";
			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function list_dept(){
		$data = $this->accounting_model->get_dept();
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function list_modul($param=''){
		$data['is_jm'] = $param;
		$data = $this->accounting_model->get_modul($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_last_pp(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);
			$bulan = $this->uri->segment(4);
			$tahun = $this->uri->segment(5);
			$this->accounting_model->model_last_pp($site_id,$bulan,$tahun);
		}else{
			$this->load->view('index');
		}
	}

	public function get_last_jurnal(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);
			$bulan = $this->uri->segment(4);
			$tahun = $this->uri->segment(5);
			$jenis_jm = $this->uri->segment(6);
			$this->accounting_model->model_last_jurnal($site_id,$bulan,$tahun,$jenis_jm);
		}else{
			$this->load->view('index');
		}
	}

	public function list_jenis_template(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->accounting_model->get_jenis_template($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function list_jurnal_memorial(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->accounting_model->list_jurnal_memorial($data,'','','and');
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	public function list_jurnal_memorial_posted(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['flag'] = 't';
		$data = $this->accounting_model->list_jurnal_memorial($data,'','','and');
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function list_jurnal_template(){
		$data['kode_template'] = $this->input->post('kode_template');
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->accounting_model->get_jurnal_template($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function list_detail_jurnal_memorial(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['no_jurnal'] = $this->input->post('no_jurnal');
		
		$data = $this->accounting_model->get_detail_jurnal_memorial($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	//pragma mark setup kode perkiraan
	public function setup_kode_perkiraan(){
		$data['view'] = "accounting/setup_kode_perkiraan.php";
		$data['sideMenu'] = "menu/menuAccounting.php";
		
		$this->load->view('mainmenu',$data);
	}

	public function get_accounting_pt(){
		if($this->session->userdata('logged_in','npk')){
			$data = $this->accounting_model->model_list_accounting_pt();
			$output=array('data'=>$data);
			echo json_encode($output);
		}else{
			$this->load->view('index');
		}
	}

	public function get_accounting_pt_name(){
		if($this->session->userdata('logged_in','npk')){
			$param['site_id'] = $this->uri->segment(3);
			$data = $this->accounting_model->model_list_accounting_pt_name($param);
			$output=array('data'=>$data);
			echo json_encode($output);
		}else{
			$this->load->view('index');
		}
	}

	public function get_kode_perkiraan(){
		$param['k_pt'] = $this->input->post('k_pt');
		$param['grup'] = $this->input->post('grup');
		$param['k_perk'] = $this->input->post('k_perk');
		$data = $this->accounting_model->model_list_kode_perkiraan($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_status_perkiraan(){
		$param['k_pt'] = $this->input->post('k_pt');
		$param['grup'] = $this->input->post('grup');
		$param['k_perk'] = $this->input->post('k_perk');
		$data = $this->accounting_model->model_status_perkiraan($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_kdperk_detail(){
		$param['k_pt'] = $this->input->post('k_pt');
		$param['k_perk'] = $this->input->post('k_perk');
		$param['level'] = $this->input->post('level');
		$param['grup'] = $this->input->post('grup');
		
		$data = $this->accounting_model->model_kdperk_detail($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_copy_detail_perk(){
		$param['pt_utama'] = $this->input->post('pt_utama');
		$param['pt_tujuan'] = $this->input->post('pt_tujuan');

		$result = $this->accounting_model->model_copy_detail_perk($param);
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'fail');
		}
		echo json_encode($output);
	}

	public function proses_detail_kode_perkiraan(){
		$method = $this->input->post('method');
		$index = $this->input->post('selectedRow');
		$data['index'] = $index;
		$data['site'] = $this->input->post('input-site-id');
		$data['grup'] = $this->input->post('optionAccount');

		$data['lokasi'] = '';
		$data['lokasi'] = '101';
		

		$data['kode'] = $this->input->post('kode');
		$data['last_data'] = $this->input->post('last-data');
		$data['name'] = $this->input->post('nama');
		$data['level'] = $this->input->post('level');
		$data['akumulasi'] = $this->input->post('akumulasi');
		$data['status'] = $this->input->post('status');
		$data['sts_akt'] = $this->input->post('sts_akt');
		$data['check-all'] =  $this->input->post('check-all');
		$data['pool'] = "";
		$status='';

		if($method == 'insert:all'){
			$result = $this->accounting_model->model_proses_detail_perkiraan($data,$status);
		}else if ($method == 'insert:row') {
			$result = $this->accounting_model->model_insert_detail_perkiraan($data,$status);
		}else if($method == 'update'){
			$result = $this->accounting_model->model_update_detail_perkiraan($data);		
		}else if($method == 'delete'){
			$result = $this->accounting_model->model_delete_detail_perkiraan($data,$status);	
		}else{
			$result = "";
		}

		if ($result){
			$output=array('output'=>'true');	
		}else{
			if ($status == "not-allowed"){
				$output=array('output'=>'not-allowed');
			}else if($status == "kode-used"){
				$output=array('output'=>'kode-used');
			}else if($status == "sub-exist"){
				$output=array('output'=>'sub-exist');
			}else if(strpos($status,'trans-used') !== false){
				$output=array('output'=>$status);
			}else{
				$output=array('output'=>'fail');
			}
		}
		echo json_encode($output);
	}

	public function cetak_kode_perkiraan(){
    	$this->load->library('fpdf');
    	$data['site_id'] = $this->input->get('input-site-id');
		$data['kode'] = $this->input->get('input-kodeperk-id');
    	$data['level'] = $this->input->get('level');
    	$data['lokasi'] = "";
    	$data['grup'] = $this->input->get('optionAccount');

    	$data['site_name'] = $this->accounting_model->model_list_accounting_pt_name($data);
    	$data['site_fullname'] = $this->accounting_model->getSiteFullName($data['site_id']);
    	$data['result'] = $this->laporan_accounting_model->model_laporan_perkiraan($data);
    	if ($data['site_name'] == false || $data['result'] == false ) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
			$this->load->view('accounting/laporan/laporan_kode_perkiraanPDF',$data);	
    	}
    }

	//pragma mark setup kode aktivitas
	public function setup_kode_aktivitas(){
		$data['view'] = "accounting/setup_kode_aktivitas.php";
		$data['sideMenu'] = "menu/menuAccounting.php";
		
		$this->load->view('mainmenu',$data);
	}

	public function get_kode_aktivitas(){
		$param['k_pt'] = $this->input->post('k_pt');
		$param['k_akt'] = $this->input->post('k_akt');
		$data = $this->accounting_model->model_list_kode_aktivitas($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_aktivitas_list(){
		$param['kode_pt'] = $this->input->post('site-id');
		$param['dept'] = $this->input->post('dept');
		$param['kd_kontraktor'] = $this->input->post('kd_kontraktor');
		$data = $this->accounting_model->model_aktivitas_list($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_kdakt_detail(){
		$param['k_pt'] = $this->input->post('k_pt');
		$param['k_akt'] = $this->input->post('k_akt');
		$param['k_dept'] = $this->input->post('k_dept');
		$param['level'] = $this->input->post('level');
		$param['h_status'] = $this->input->post('h_status');
		$data = $this->accounting_model->model_kdakt_detail($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_copy_detail_akt(){
		$param['pt_utama'] = $this->input->post('pt_utama');
		$param['pt_tujuan'] = $this->input->post('pt_tujuan');

		$result = $this->accounting_model->model_copy_detail_akt($param);
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'fail');
		}
		echo json_encode($output);
	}

	public function proses_detail_kode_aktivitas(){
		$method = $this->input->post('method');
		$data['site'] = $this->input->post('input-site-id');
		$data['dept'] = $this->input->post('input-bagian-id');
		$data['h_level'] = $this->input->post('h_level');
		$data['kode'] = $this->input->post('kode');
		$data['last_data'] = $this->input->post('last-data');
		$data['name'] = $this->input->post('nama');
		$data['level'] = $this->input->post('level');
		$data['perkiraan'] = $this->input->post('perkiraan');
		$data['akumulasi'] = $this->input->post('akumulasi');
		$data['status'] = $this->input->post('status');
		$data['norma'] = $this->input->post('norma');
		$data['satuan'] = $this->input->post('satuan');
		$data['check-all'] =  $this->input->post('check-all');

		$status='';

		if($method == 'insert:all'){
			$result = $this->accounting_model->model_proses_detail_aktivitas($data,$status);
		}else if ($method == 'insert:row') {
			$result = $this->accounting_model->model_insert_detail_aktivitas($data,$status);
		}else if($method == 'update'){
			$result = $this->accounting_model->model_update_detail_aktivitas($data);		
		}else if($method == 'delete'){
			$result = $this->accounting_model->model_delete_detail_aktivitas($data,$status);	
		}else{
			$result = "";
		}

		if ($result){
			$output=array('output'=>'true');	
		}else{
		 	if($status == "sub-exist"){
				$output=array('output'=>'sub-exist');
			}else if($status == "kode-used"){
				$output=array('output'=>'kode-used');
			}else{
				$output=array('output'=>'fail');
			}
		}
		echo json_encode($output);
	}

	public function cetak_kode_aktivitas(){
    	$this->load->library('fpdf');
    	$data['site_id'] = $this->input->get('input-site-id');
		$data['kode'] = $this->input->get('input-kodeakt-id');
    	$data['level'] = $this->input->get('h_level');
    	$data['status'] = $this->input->get('h_status');
    	$data['dept'] = $this->input->get('input-bagian-id');

    	$data['site_name'] = $this->accounting_model->model_list_accounting_pt_name($data);
    	$data['site_fullname'] = $this->accounting_model->getSiteFullName($data['site_id']);
    	$data['result'] = $this->laporan_accounting_model->model_laporan_aktivitas($data);
    	if ($data['site_name'] == false || $data['result'] == false ) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
			$this->load->view('accounting/laporan/laporan_kode_aktivitasPDF',$data);	
    	}
    }


	//pragma mark setup jenis template
	public function setup_jenis_template(){
		$data['view'] = "accounting/setup_jenis_template.php";
		$data['sideMenu'] = "menu/menuAccounting.php";
		
		$this->load->view('mainmenu',$data);
	}

	public function get_jtemplate_detail(){
		$param['site_id'] = $this->uri->segment(3);
		$data = $this->accounting_model->model_jtemplate_detail($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_detail_jtemplate(){
		$method = $this->input->post('method');
		$param['site'] = $this->input->post('input-site-id');
		$param['kode'] = $this->input->post('kode');
		$param['last_data'] = $this->input->post('last-data');
		$param['name'] = $this->input->post('nama');
		$param['level'] = $this->input->post('level');
		$param['akumulasi'] = $this->input->post('akumulasi');
		$param['status'] = $this->input->post('status');
		$param['aktivitas'] = $this->input->post('aktivitas');

		if ($method == 'insert:all') {
			$result = $this->accounting_model->model_proses_jtemplate($param,$status);
		}else if($method == 'insert:row'){
			$result = $this->accounting_model->model_insert_jtemplate($param,$status);
		}else if($method == 'update'){
			$result = $this->accounting_model->model_update_jtemplate($param,$status);
		}else if($method == 'delete'){
			$result = $this->accounting_model->model_delete_jtemplate($param,$status);
		}else{
			$result = "";
		}

		if ($result){
			$output=array('output'=>'true');	
		}else{
			if($status == "kode-used"){
				$output=array('output'=>'kode-used');
			}else if($status == "data-double"){
				$output=array('output'=>'data-double');
			}else if($status == "used"){
				$output=array('output'=>'used');
			}else{
				$output=array('output'=>'fail');
			}
		}
		echo json_encode($output);
	}

	//pragma mark setup template jurnal
	public function setup_template(){
		$data['view'] = "accounting/setup_template_jurnal.php";
		$data['sideMenu'] = "menu/menuAccounting.php";
		
		$this->load->view('mainmenu',$data);
	}

	public function get_template_detail(){
		$param['site_id'] = $this->uri->segment(3);
		$param['template'] = $this->uri->segment(4);
		$data = $this->accounting_model->model_template_detail($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_detail_template(){
		$method = $this->input->post('method');
		$param['site'] = $this->input->post('input-site-id');
		$param['kode'] = $this->input->post('kode');
		$param['bagian'] = $this->input->post('input-bagian-id');
		$param['last_data'] = $this->input->post('last-data');
		
		$param['lokasi'] = '101';
		$param['name'] = $this->input->post('nama');
		$param['tipe'] = $this->input->post('tipe');
		$param['kel'] = $this->input->post('kel');


		if ($method == 'insert:all') {
			$result = $this->accounting_model->model_proses_template($param,$status);
		}else if($method == 'insert:row'){
			$result = $this->accounting_model->model_insert_template($param,$status);
		}else if($method == 'update'){
			$result = $this->accounting_model->model_update_template($param,$status);
		}else if($method == 'delete'){
			$result = $this->accounting_model->model_delete_template($param,$status);
		}else{
			$result = "";
		}
		
		if ($result){
			$output=array('output'=>'true');	
		}else{
			if ($status == "not-allowed"){
				$output=array('output'=>'not-allowed');
			}else if($status == "batal"){
				$output=array('output'=>'batal');
			}else{
				$output=array('output'=>'fail');
			}
		}
		echo json_encode($output);
	}

	public function cetak_template_jurnal(){
    	$this->load->library('fpdf');
    	$data['k_pt'] = $this->input->get('input-site-id');
    	$data['k_template'] = $this->input->get('input-bagian-id');
    	$data['site_name'] = $this->accounting_model->getSiteFullName($data['k_pt']);
    	$data['result'] = $this->laporan_accounting_model->model_laporan_template_jurnal($data);

    	if ($data['result'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->view('accounting/laporan/laporan_jenis_templatePDF',$data);
    	}
    }

	//pragma mark trans bukti pengeluaran
	public function trans_bukti_pengeluaran(){
		$data['view'] = "accounting/trans_bukti_pengeluaran.php";
		$data['sideMenu'] = "menu/menuAccounting.php";

		$this->load->view('mainmenu',$data);
	}

	public function detail_bukti_pengeluaran(){
		$batas=10;//items per page

		$ispage = $this->uri->segment(3);	
		$date = $this->uri->segment(4);
		$status = $this->uri->segment(5);		

		$filter['date'] = $this->input->post('input-date');
		/*baru */
		if (empty($_POST['filter'])){
			$filter['search'] = strtoupper($this->uri->segment(4));
		}else{
			$filter['search'] = strtoupper($this->input->post('filter'));	
		}
	
		$data['search'] = $filter['search']; 
		/*end */
		if($ispage != ""){
	        $data['page'] = $ispage;
			$start = ($ispage-1)*$batas;
		}
		else {
			$data['page'] = 1;
			$start = 0;
		}


		$jmldata=$this->accounting_model->record_count_bukti_pengeluaran($filter);
		$data['results'] = $this->accounting_model->fetch_data_bukti_pengeluaran($batas,$start,$filter);

		$data['view'] = "accounting/detail_bukti_pengeluaran.php";
		$data['sideMenu'] = "menu/menuAccounting.php";
		$data['jmlhalaman']=ceil($jmldata/$batas);

		$this->load->view('mainmenu',$data); 	
	}

	public function pp_post(){
		$data['site'] = $this->input->post('site-id');
		$data['no_transaksi'] = $this->input->post('trans_id');
		$data['noref'] = $this->input->post('noref');
		$data['tanggal'] = $this->input->post('tanggal');
		$data['dept'] = $this->input->post('bagian');
		$data['status'] = $this->input->post('optionStatus');
		$data['lokasi'] = $this->session->userdata['logged_in']['ho_site'];
		$data['modul'] = $this->input->post('modul');
			if($data['status'] =='1'){
				$data['kepada'] = $this->input->post('kepada1');
			}else{
				$data['kepada'] =  $this->input->post('kepada2');
			}
		
		$data['persen_retensi'] = $this->input->post('persen_retensi');
		$data['lama_retensi'] = $this->input->post('lama_retensi');
		$data['kode_suplier'] = $this->input->post('kode_suplier');
		$data['keterangan'] = $this->tool_model->save($this->input->post('keterangan'));
		$data['total'] = $this->tool_model->getAmount($this->input->post('jumlah_trans'));
		$data['tunai'] = $this->tool_model->getAmount($this->input->post('tunai'));
		$data['cek'] = $this->tool_model->getAmount($this->input->post('cek'));
		$data['sync'] = $this->input->post('sync');
		$data['no_npk1'] = $this->input->post('no_npk1');
		$data['no_npk2'] = $this->input->post('no_npk2');
		$data['no_npk3'] = $this->input->post('no_npk3');
		$data['no_npk4'] = $this->input->post('no_npk4');
		$type = $this->input->post('type');
		
		$dataDetail = array(
			'kode_account' => $this->input->post('account'),
			'last_kode_account' => $this->input->post('hid_account'),
			'lokasi' => $this->input->post('lokasi'),
			'last_lokasi' => $this->input->post('hid_lokasi'),
			'tm' => $this->input->post('tm'),
			'last_tm' => $this->input->post('hid_tm'),
			'desc' => $this->input->post('desc'),
			'kode_aktivitas' => $this->input->post('aktivitas'),
			'status' => $this->input->post('sts'),
			'jumlah' => $this->input->post('jumlah'),
			'last_jumlah' => $this->input->post('jumlah_hidden'),
			'bulan_tanam' => $this->input->post('bulan_tanam'),
			'tahun_tanam' => $this->input->post('tahun_tanam'),
			'periode_panen' => $this->input->post('periode_panen')
		);	
		$cek_approval = $this->tool_model->cek_approval($data['no_transaksi']);
		if($cek_approval){
			$msg='';
			$data['kode_pt'] = $data['site'];
			$cek_budget = $this->accounting_model->cek_budget($data,$dataDetail,$msg);
			if($msg==''){
				if(in_array('',$dataDetail['kode_account']) or in_array('null',$dataDetail['kode_account'])){
					$output=array('output'=>'empty_account');	
				}else{
					if($data['modul'] =='2'){
						$msg='';
						$cek_persil = $this->landclear_model->cek_status_persil($data,$msg);
						if($msg != '') {
							$output=array('output'=>'paid','msg'=>$msg,);
						}else{
							$sql = $this->accounting_model->insert_jurnal_pp($data,$dataDetail);	
							if ($sql == true){
								$output=array('output'=>'true');	
							}else{
								$output=array('output'=>'false');
								
							}	
						}
					}else{
						$sql = $this->accounting_model->insert_jurnal_pp($data,$dataDetail);	
						if ($sql == true){
							$output=array('output'=>'true');	
						}else{
							$output=array('output'=>'false');
							
						}
					}
				}
			}else{
				$output=array('output'=>'over_budget','msg_budget'=>$msg);
			}
		}else{
			$output=array('output'=>'approved');
		}
 			
	
		echo json_encode($output);
	}

	public function editFormPp(){
		$datax['kode_pt'] = $this->uri->segment(3);
		$datax['site'] = $this->uri->segment(3);
		$datax['no_transaksi'] = str_replace('_','/',$this->uri->segment(4));
		if($this->session->userdata('logged_in','npk')){			
			$data['site'] = $this->accounting_model->getSiteFullName($datax['kode_pt']);
			$ppHd = $this->accounting_model->list_permohonan_pengeluaran($datax);
			foreach ($ppHd as $ppH){
				$data['kode_pt'] = $ppH->kode_pt;
				$data['no_transaksi'] =  $ppH->no_transaksi;
				$data['noref']   =  $ppH->no_referensi;
				$data['tanggal'] =  $ppH->tgl_transaksi;
				$data['dept']   =  $ppH->dept;
				$data['status_transaksi'] =  $ppH->status_transaksi;
				$data['status'] =  $ppH->status;
				$data['modul']  =  $ppH->kode_modul;
				$data['kepada'] =  $ppH->kepada;
				$data['keterangan'] =  $ppH->keterangan;
				$data['total'] =  $ppH->total;
				$data['tunai'] =  $ppH->tunai;
				$data['cek']   =  $ppH->cheq;	
				$data['nama_pt']    =  $ppH->nama_pt;	
				$data['nama_dept']  =  $ppH->nama_dept;	
				$data['nama_modul'] =  $ppH->nama_modul;
				$data['persen_retensi'] =  $ppH->persen_retensi;
				$data['lama_retensi'] =  $ppH->lama_retensi;	
				$data['flag'] =  $ppH->flagheading;	
				$data['terbilang'] =  $this->tool_model->to_text($ppH->total);	
				$data['uang'] =  'Rupiah';	
				$data['kode_npk1'] =  $ppH->kode_npk1;	
				$data['kode_npk2'] =  $ppH->kode_npk2;	
				$data['kode_npk3'] =  $ppH->kode_npk3;	
				$data['kode_npk4'] =  $ppH->kode_npk4;	
				$data['nama_npk1'] =  $ppH->nama_1;	
				$data['nama_npk2'] =  $ppH->nama_2;	
				$data['nama_npk3'] =  $ppH->nama_3;	
				$data['nama_npk4'] =  $ppH->nama_4;	
				$data['kode_suplier'] =  $ppH->kode_suplier;	
			}

			$data['detail'] = $this->accounting_model->get_pp_detail($datax);
			if ($data['detail']){
				$data['countDetail'] =count($data['detail'] );	
			}
			$data['view'] = "accounting/form_penerimaan_pengeluaran.php";
			$data['sideMenu'] = "menu/menuAccounting.php";

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function update_flag_pp(){
		$no_transaksi = $this->input->post('id1');
		$cek_approval = $this->tool_model->cek_approval($no_transaksi);
		if($cek_approval){
			$result = $this->accounting_model->update_pp_flag($no_transaksi);
			if ($result){
				$output=array('output'=>'true');	
			}else{
				$output=array('output'=>'false');
			}
		}else{
			$output=array('output'=>'approved');
		}
		echo json_encode($output);
	}

	
  public function pp_delete_detail(){
    $data['lokasi'] = $this->input->post('id1');
    $data['tm'] = $this->input->post('id2');
    $data['kode_account'] = str_replace('-','',$this->input->post('id3'));
    $data['no_transaksi'] = $this->input->post('id_heading1');
    $data['tunai'] = $this->tool_model->getAmount($this->input->post('id_heading2'));
    $data['cek'] = $this->tool_model->getAmount($this->input->post('id_heading3'));
    $data['total'] = $this->tool_model->getAmount($this->input->post('id_heading4'));
    
    $result = $this->accounting_model->delete_detail_pp($data);


    if ($result){
      $output=array('output'=>'true');  
    }else{
      $output=array('output'=>'false');

    }
    echo json_encode($output);
  }

  public function pp_delete_detail_all(){
    $data['no_transaksi'] = $this->input->post('id1');

    
    $result = $this->accounting_model->delete_detail_pp($data);


    if ($result){
      $output=array('output'=>'true');  
    }else{
      $output=array('output'=>'false');

    }
    echo json_encode($output);
  }

  public function delete_pp(){
		$data['no_transaksi']  = $this->input->post('id1');	
		$data['modul']  = $this->input->post('id2');	
		$data['noref']  = $this->input->post('id3');	
		$data['kode_pt']  = $this->input->post('id4');	
		$data['kode_suplier']  = $this->input->post('id5');	
		
		$cek = $this->accounting_model->get_pp_detail($data);

		if ($cek){
			$output=array('output'=>'isdetail');
 		}else{
			$sql = $this->accounting_model->ppDelete($data);
			if ($sql){
				
				$output=array('output'=>'true');
			}else{
				$output=array('output'=>'false');
			}
		}
		echo json_encode($output);


	}

	public function cetak_pp(){
		$this->load->library('fpdf');
		$data['no_transaksi'] = str_replace('_','/',$this->uri->segment(3));
		$data['firstlevel'] = $this->laporan_accounting_model->firstlevelPP($data);
		$data['secondlevel'] = $this->laporan_accounting_model->secondLevelPP($data);
		$data['is_w'] = $this->input->get('pencarian');
		$this->load->view('accounting/laporan/act_trans1',$data);
	}

	public function cetak_pp2(){
		$this->load->library('fpdf');
		$data['no_transaksi'] = str_replace('_','/',$this->uri->segment(3));
		$data['firstlevel'] = $this->laporan_accounting_model->firstlevelPP($data);
		$data['secondlevel'] = $this->laporan_accounting_model->secondLevelPP_rekap($data);

		$this->load->view('accounting/laporan/act_trans1_rekap',$data);
	}


	public function jurnal_memorial(){
		if($this->session->userdata('logged_in','npk')){
			$batas=10;//items per page	
			$ispage = $this->uri->segment(3);	
			
			if (empty($_POST['filter'])){
				$data['search'] = strtoupper($this->uri->segment(4));
			}else{
				$data['search'] = strtoupper($this->input->post('filter'));
			}	
			
			$filter = 'or';
			if($ispage != ""){
		        $data['page'] = $ispage;
				$start = ($ispage-1)*$batas;
			}
			else {
				$data['page'] = 1;
				$start = 0;
			}

			$data['jenis'] = 'JM';
			$data['results'] = $this->accounting_model->list_jurnal_memorial($data,$batas,$start,$filter);
			$data['count'] = $this->accounting_model->list_jurnal_memorial($data,null,null,$filter);
			$jmldata = count($data['count']);

			$data['view'] = "accounting/jurnal_memorial.php";
			$data['sideMenu'] = "menu/menuAccounting.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function form_jurnal_memorial(){
		if($this->session->userdata('logged_in','npk')){
			$data['view'] = "accounting/form_jurnal_memorial.php";
			$data['sideMenu'] = "menu/menuAccounting.php";
			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function jm_post(){
		$data['site'] = $this->input->post('site-id');
		$data['no_jurnal'] = $this->input->post('jurnal_id');
		$data['noref'] = $this->input->post('noref');
		$data['tanggal'] = $this->input->post('tanggal');
		$data['sampaiTanggal'] = $this->input->post('sampaiTanggal');
		$data['dept'] = $this->input->post('bagian');
		$data['kode_modul'] = $this->input->post('modul');
		
		$data['lokasi'] = $this->session->userdata['logged_in']['ho_site'];
		$data['keterangan'] = $this->input->post('keterangan');
		$data['totalDebit'] = $this->tool_model->getAmount($this->input->post('totalDebit'));
		$data['totalKredit'] = $this->tool_model->getAmount($this->input->post('totalKredit'));
		$data['id_posting'] = $this->input->post('id_posting');
		$data['no_npk1'] = $this->input->post('no_npk1');
		$data['no_npk2'] = $this->input->post('no_npk2');
		$data['no_npk3'] = $this->input->post('no_npk3');
		$data['no_npk4'] = $this->input->post('no_npk4');
		//cek apakah jurnal biasa atau adjustment audit
		if($this->input->post('tahun_adj') != '' ){
			$data['tahun_adj'] = $this->input->post('tahun_adj');
			$data['bulan'] = '12';
			$data['tahun'] = $this->input->post('tahun_adj');
		}else{
			$data['tahun_adj'] = null;
			$data['bulan'] = $this->input->post('bulan');
			$data['tahun'] = $this->input->post('tahun');
		}
		
		$data['sync'] = $this->input->post('sync');
		$type = $this->input->post('type');

		$dataDetail = array(
			'kode_account' => $this->input->post('account'),
			'last_kode_account' => $this->input->post('hid_account'),
			'last_kode_lokasi' => $this->input->post('hid_lokasi'),
			'lokasi' => $this->input->post('lokasi'),
			'tm' => $this->input->post('tm'),
			'desc' => $this->input->post('desc'),
			'kode_aktivitas' => $this->input->post('aktivitas'),
			'status' => $this->input->post('sts'),
			'debit' => $this->input->post('debit'),
			'kredit' => $this->input->post('kredit'),
			'bulan_tanam' => $this->input->post('bulan_tanam'),
			'tahun_tanam' => $this->input->post('tahun_tanam'),
			'periode_panen' => $this->input->post('periode_panen')

		);	


		if ($type == 'posting'){
			$dataDetail = '';
			$cek = $this->accounting_model->get_detail_jurnal_memorial($data,$dataDetail);
			if ($cek == false){				
				$output=array('output'=>'zero');
	 		}else{
	 			$status='';
	 			$no_trans='';
				$sql = $this->accounting_model->posting_jm($data,$dataDetail,$status,$no_trans);
				if ($sql == true){
					$output=array('output'=>'true');	
				}else if ($status=='waiting_approval'){
					$output=array('output'=>'waiting_approval','no_trans'=>$no_trans);				
				}else{
					$output=array('output'=>'false');
					
				}
			}	

		}else if ($type == 'posting_seluruh'){
			$data['no_jurnal'] = '';
			$cek = $this->accounting_model->get_detail_jurnal_memorial($data,$dataDetail);
			if ($cek == false){				
				$output=array('output'=>'zero');
	 		}else{
				$sql = $this->accounting_model->posting_jm($data,$dataDetail);
				if ($sql == true){
					$output=array('output'=>'true');	
				}else if ($status=='waiting_approval'){
					$output=array('output'=>'waiting_approval','no_trans'=>$no_trans);				
				}else{
					$output=array('output'=>'false');
					
				}	
			}	

		}else if ($type == 'batal_posting_seluruh'){
			$sql = $this->accounting_model->batal_posting_jm_all($data,$dataDetail);
			if ($sql == true){
				$output=array('output'=>'true');	
			}else{
				$output=array('output'=>'false');
			}					
		}else{
			$cek_approval = $this->tool_model->cek_approval($data['no_jurnal']);
			if($cek_approval){
				//cek over budget
				$datax['kode_account']=array();
				$datax['jumlah']=array();
				$datax['status']=array();
				for($i = 0; $i<count($dataDetail['kode_account']) ; $i++){
					array_push($datax['kode_account'], $dataDetail['kode_account'][$i]);
					$debit  = $dataDetail['debit'][$i];
					$kredit = $dataDetail['kredit'][$i];
					if($debit == 0){
						$jumlah = $kredit;
						$status = 'K';
					}else{
						$jumlah=$debit;
						$status='D';
					}
					array_push($datax['jumlah'], $jumlah);
					array_push($datax['status'], $status);				
				}

				$data['kode_pt'] = $data['site'];
				$cek_budget = $this->accounting_model->cek_budget($data,$datax,$msg);
		
				//cek over budget
				if($msg==''){
				
		 			$sql = $this->accounting_model->insert_jurnal_memorial($data,$dataDetail);	
		 			if ($sql == true){
						$output=array('output'=>'true');	
					}else{
						$output=array('output'=>'false');
						
					}	
				}else{
					$output=array('output'=>'over_budget','msg_budget'=>$msg);
				}
			}else{
				$output=array('output'=>'approved');
			}
 		}	

	
		echo json_encode($output);
	}

	public function update_flag_jm(){
		$no_jurnal = $this->input->post('id1');
		$result = $this->accounting_model->update_jm_flag($no_jurnal);
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	public function jm_delete_detail(){
    $data['kode_account'] = str_replace('-','',$this->input->post('id2'));
    $data['lokasi'] = str_replace('-','',$this->input->post('id1'));
    $data['no_jurnal'] = $this->input->post('id_heading');

    $result = $this->accounting_model->delete_detail_jm($data);


    if ($result){
      $output=array('output'=>'true');  
    }else{
      $output=array('output'=>'false');

    }
    echo json_encode($output);
  }
  public function editFormJurnalMemorial(){
		$datax['kode_pt'] = $this->uri->segment(3);
		$datax['site'] = $this->uri->segment(3);
		$datax['no_jurnal'] = str_replace('_','/',$this->uri->segment(4));
		if($this->session->userdata('logged_in','npk')){			
			$data['site'] = $this->accounting_model->getSiteFullName($datax['kode_pt']);
			$ppHd = $this->accounting_model->list_jurnal_memorial($datax);
			foreach ($ppHd as $ppH){
				$data['kode_pt'] = $ppH->kode_pt;
				$data['bulan'] = $ppH->bulan;
				$data['tahun'] = $ppH->tahun;
				$data['nama_pt'] = $ppH->nama_pt;
				$data['no_jurnal'] =  $ppH->no_jurnal;
				$data['noref']   =  $ppH->no_referensi;
				$data['tanggal'] =  $ppH->tgl_jurnal;
				$data['dept']   =  $ppH->dept;
				$data['flag']   =  $ppH->flag;
				$data['nama_dept']   =  $ppH->nama_dept;
				$data['keterangan'] =  $ppH->keterangan;
				$data['totalDebit'] =  $ppH->total_debet;
				$data['totalKredit'] =  $ppH->total_kredit;
				$data['selisih'] =  $ppH->total_debet - $ppH->total_kredit;
				$data['id_posting']    =  $ppH->id_posting;	
				$data['status']    =  $ppH->status;
				$data['modul'] = $ppH->modul;
				$data['nama_modul'] = $ppH->nama_modul;	
				$data['tgl_posting']  =  $ppH->tgl_posting;	
				$data['kode_npk1'] =  $ppH->kode_npk1;	
				$data['kode_npk2'] =  $ppH->kode_npk2;	
				$data['kode_npk3'] =  $ppH->kode_npk3;	
				$data['kode_npk4'] =  $ppH->kode_npk4;	
				$data['nama_npk1'] =  $ppH->nama_1;	
				$data['nama_npk2'] =  $ppH->nama_2;	
				$data['nama_npk3'] =  $ppH->nama_3;	
				$data['nama_npk4'] =  $ppH->nama_4;	
			}

			$data['detail'] = $this->accounting_model->get_detail_jurnal_memorial($datax);
			if ($data['detail']){
				$data['countDetail'] =count($data['detail'] );	
			}
			$data['view'] = "accounting/form_jurnal_memorial.php";
			$data['sideMenu'] = "menu/menuAccounting.php";

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function delete_jm(){
		$data['no_jurnal']  = $this->input->post('id1');	
		$data['noref']  = $this->input->post('id2');
		$data['modul']  = $this->input->post('id3');		
		$cek = $this->accounting_model->get_detail_jurnal_memorial($data);

		if ($cek){
			$output=array('output'=>'isdetail');
 		}else{
			$sql = $this->accounting_model->jmDelete($data);
			if ($sql){
				
				$output=array('output'=>'true');
			}else{
				$output=array('output'=>'false');
			}
		}
		echo json_encode($output);


	}

		public function cetak_jm(){
		$this->load->library('fpdf');
		$data['no_jurnal'] = str_replace('_','/',$this->uri->segment(3));
		$data['firstlevel'] = $this->laporan_accounting_model->firstlevelJM($data);
		$data['secondlevel'] = $this->laporan_accounting_model->secondLevelJM($data);
		$data['is_w'] = $this->input->get('pencarian');
		$this->load->view('accounting/laporan/act_trans3',$data);
	}

	public function budget(){
		$data['view'] = "accounting/budget.php";		
		$data['sideMenu'] = "menu/menuAccounting.php";	
		$this->load->view('mainmenu',$data);
	}

	public function load_saldo_kode_perkiraan(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['tahun'] = $this->input->post('tahun');
		$data['bulan'] = $this->input->post('bulan');
		$data['perkiraan'] = $this->input->post('perkiraan');
		$data['dept'] = $this->input->post('dept');
		$data = $this->accounting_model->list_saldo_kode_perkiraan($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function load_saldo_kode_aktivitas(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['tahun'] = $this->input->post('tahun');
		$data['bulan'] = $this->input->post('bulan');
		$data['perkiraan'] = $this->input->post('perkiraan');
		$data['kode_blok'] = $this->input->post('kode_blok');
		$data = $this->accounting_model->list_saldo_kode_aktivitas($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function saldo_aktivitas_insert(){
		$data['kode_pt'] = $this->input->post('site-id2');
		$data['tahun'] = $this->input->post('tahun2');
		$data['bulan'] = $this->input->post('bulan2');
		$data['perkiraan'] = $this->input->post('kode_perkiraan');
		$data['kode_blok'] = $this->input->post('blok');
		$data['sync'] = $this->input->post('sync');
		$type = $this->input->post('type');
		$dataDetail = array(
			'kode_account' => $this->input->post('aktivitas'),
			'qty' => $this->input->post('qty'),
			'harga' => $this->input->post('harga'),
			'total' => $this->input->post('total'),
			'status' => $this->input->post('status'),
			'hidden_qty' => $this->input->post('hidden_qty'),
			'hidden_total' => $this->input->post('hidden_total')
		);	
		$status="";
		$total='';
		$sql = $this->accounting_model->posting_saldo_aktivitas($data,$dataDetail,$total);	
		
		if ($sql == true){
			$output=array('output'=>'true','total'=>$total);	
		}else{
			$output=array('output'=>'false');
		}		
	
		echo json_encode($output);
	}

	public function budget_insert(){
		$data['kode_pt'] = $this->input->post('site-id');
		$data['tahun'] = $this->input->post('tahun');
		$data['bulan'] = $this->input->post('bulan');
		$data['sync'] = $this->input->post('sync');
		$dataDetail = array(
			'account' => $this->input->post('account'),
			'jumlah' => $this->input->post('jumlah')
		);	
		$type = $this->input->post('type');
		
		$ck=false;	
		if ($type == "proses"){
			$sql = $this->accounting_model->create_saldo($data);	
		}else if ($type == "posting"){
	 		$sql = $this->accounting_model->budget_posting($data);	
		}else if ($type == "reverse"){
			//cek transaksi
			$ck_trans = $this->db->query("select sum(jumlah) as jumlah from accounting.saldo_kode_perkiraan where kode_pt='".$data['kode_pt']."' and bulan='".$data['bulan']."' and tahun='".$data['tahun']."'");
			$cek_trans = $ck_trans->result();
			$jumlah = $cek_trans[0]->jumlah;
			//cek revisi
			$ck_rev = $this->db->query("select no_transaksi from accounting.revisi_budget_heading where kode_pt='".$data['kode_pt']."' and bulan='".$data['bulan']."' and tahun='".$data['tahun']."'");
			if($ck_rev->num_rows() > 0  ){
				$is_rev = true;
			}else{
				$is_rev = false;
			}

			if(($jumlah > 0 ) || ($is_rev) ){
				$sql  =false;
				$ck=true;
			}else{
				$sql = $this->accounting_model->budget_reverse($data);		
			}
	 		
		}else if ($type == "update_budget"){
	 		$sql = $this->accounting_model->update_budget($data,$dataDetail);	
		}
		

		if ($sql == true){
			$output=array('output'=>'true');	
		}else if ($ck){
			$output=array('output'=>'is_trans');
		}else{
			$output=array('output'=>'false');
		}			
	
		
	
		echo json_encode($output);
	}

	

	public function get_last_voucher(){
		$param['site'] = $this->input->post('site-id');
		$param['month'] = $this->input->post('month');
		$param['year'] = $this->input->post('year');
		$data = $this->accounting_model->model_last_voucher($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_list_perkiraan(){
		$param['kode_pt'] = $this->input->post('site-id');
		$param['level'] = $this->input->post('level');
		$data = $this->accounting_model->get_kode_perkiraan($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_list_aktivitas(){
		$param['kode_pt'] = $this->input->post('site-id');
		$param['kode_perkiraan'] = str_replace('-','',$this->input->post('kode_perkiraan'));
		$data = $this->accounting_model->get_kode_aktivitas($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_setup_pp(){
		$param['status'] = $this->input->post('status');
		$data = $this->accounting_model->model_setup_pp($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_kdvc_detail(){
		$param['site'] = $this->input->post('site');
		$param['status'] = $this->input->post('status');

		$data = $this->accounting_model->model_kdvc_detail($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_bukti_pengeluaran(){
		$method = $this->input->post('method');
		$index = $this->input->post('selectedRow');
		$data['index'] = $index;
		$data['site'] = $this->input->post('input-site-id');
		$data['no_transaksi'] = $this->input->post('nomer-id');
		$data['bagian'] = $this->input->post('input-bagian-id');
		$data['date1'] = $this->input->post('date1');
		$data['date2'] = $this->input->post('date2');
		$data['no_npk1'] = $this->input->post('kode_npk1');
		$data['no_npk2'] = $this->input->post('kode_npk2');
		$data['no_npk3'] = $this->input->post('kode_npk3');
		$data['no_npk4'] = $this->input->post('kode_npk4');
		$data['no_npk5'] = $this->input->post('kode_npk5');
		$data['month'] = $this->input->post('month');
		$data['year'] = $this->input->post('year');


		$periode_akun = $data['month']."/01/".$data['year'];

		$periode_akun = strtotime($periode_akun); 
		$mydate = explode("/", $data['date1']);
		$my_date = strtotime($mydate[1]."/".$mydate[0]."/".$mydate[2]);


		$cekDate = $my_date >= $periode_akun;
			

			$data['lokasi'] = '101';
			

			$data['kdPrk'] = $this->input->post('kdperk');
			$data['kdAkt'] = $this->input->post('kdakt');
			$data['dept'] = $this->input->post('bagian-id');
			$data['status_trans'] = $this->input->post('optionStatus');
			$data['jenis_trans'] = $this->input->post('trans-id');
			$data['keterangan'] = $this->tool_model->save($this->input->post('keterangan'));
			$data['total'] = $this->input->post('total');

			$data['kode'] = $this->input->post('kode');
			$data['last_data'] = $this->input->post('last-data');
			$data['ket'] = $this->input->post('ket');
			$data['jumlah'] = $this->input->post('jumlah');
			$status='';
			$cek_approval = $this->tool_model->cek_approval($data['no_transaksi']);


			//cek over budget
			$dataDetail=array();
			$dataDetail['kode_account'][0] = str_replace('-','',$data['kdPrk']);
			$dataDetail['jumlah'][0]       = $data['total'];
			$cc = $this->db->query("select status from accounting.setup_kode_perkiraan where kode_pt='".$data['site']."' and kode_perkiraan='".$dataDetail['kode_account'][0]."'");
			$ccr = $cc->result();
			$dataDetail['status'][0]       = $ccr[0]->status;
			for($i = 0; $i<count($data['kode']) ; $i++){
				$x['no_transaksi'] = $data['kode'][$i];
				$pp = $this->accounting_model->get_pp_detail($x);
				foreach ($pp as $row) {
					array_push($dataDetail['kode_account'], $row->kode_perkiraan);
					array_push($dataDetail['jumlah'], $row->jumlah);
					array_push($dataDetail['status'], $row->status);
				}

			}

			$data['kode_pt'] = $data['site'];
			$cek_budget = $this->accounting_model->cek_budget($data,$dataDetail,$msg);
			//cek over budget
			if($msg==''){
				//cek approval
				if($cek_approval){
					if($method == 'insert:all'){
						if ($cekDate){	
							$result = $this->accounting_model->model_proses_detail_bukti_pengeluaran($data,$status);
						}else{
							$result = false;
							$status = "backdate";
						}
					}else if ($method == 'insert:row') {
						if ($cekDate){
							$result = $this->accounting_model->model_insert_detail_bukti_pengeluaran($data,$status);
						}else{
							$result = false;
							$status = "backdate";
						}
					}else if($method == 'update'){
						$result = $this->accounting_model->model_update_detail_bukti_pengeluaran($data);		
					}else if($method == 'hapus'){
						$result = $this->accounting_model->model_hapus_detail_bukti_pengeluaran($data,$status);
					}else if($method == 'delete'){
						$result = $this->accounting_model->model_delete_detail_bukti_pengeluaran($data,$status);
					}else{
						$result = "";
					}
					
					if ($result){
						$output=array('output'=>'true');	
					}else{
						if ($status == "not-allowed"){
							$output=array('output'=>'not-allowed');
						}else if($status == "batal"){
							$output=array('output'=>'batal');
						}else if($status == "head-key"){
							$output=array('output'=>'head-key');
						}else if($status == "det-key"){
							$output=array('output'=>'det-key');
						}else if($status == "backdate"){
							$output=array('output'=>'backdate');;
						}else{
							$output=array('output'=>'fail');
						}
					}
				}else{
					$output=array('output'=>'approved');
				}
			}else{
				$output=array('output'=>'over_budget','msg_budget'=>$msg);
			}
	
		echo json_encode($output);
	}

	public function edit_detail_bukti_pengeluaran(){
		$data['is_report'] = 'no';
		$data['site_id'] = $this->uri->segment(3);
		$data['no_transaksi'] = str_replace('_','/',$this->uri->segment(4));
		$data['site'] = $this->accounting_model->getSiteFullName($data['site_id']);
		$site_fullname = $this->accounting_model->model_list_accounting_pt_name($data);
		foreach ($site_fullname as $fullname_site){
			$data['site_fullname'] = $fullname_site->nama_pt;
		}

		$data['report'] = '0';
		$pp_heading = $this->accounting_model->model_trans_bukti_pengeluaran_heading($data);
		$data['periode'] = $this->accounting_model->model_periode_akuntansi($data);
		foreach ($pp_heading as $heading_pp){
			$dt = new DateTime($heading_pp->tgl_transaksi);
			$data['tgl_transaksi'] = $dt->format('d/m/Y');

			if($heading_pp->tgl_realisasi != ''){
				$dt = new DateTime($heading_pp->tgl_realisasi);
				$data['tgl_realisasi'] = $dt->format('d/m/Y');
			}else{
				
				$data['tgl_realisasi'] = '-';
			}	
			

			$data['status_transaksi'] = $heading_pp->status_transaksi;
			$data['jenis_transaksi'] = $heading_pp->jenis_transaksi;
			$data['status'] = $heading_pp->status;

			if($data['jenis_transaksi'] == '1'){
				$data['nama_transaksi'] = "Permohonan Pengeluaran";
			}else{
				$data['nama_transaksi'] = "Permohonan Penerimaan";
			}
				
			$data['kode_activity'] = $heading_pp->kode_activity;
			$data['nama_activity'] = $heading_pp->nama_activity;
			$data['kode_perkiraan'] = $heading_pp->kode_perkiraan;
			$data['nama_perkiraan'] = $heading_pp->nama_perkiraan;
			$data['keterangan'] = $heading_pp->keterangan;
			$data['total'] = $heading_pp->total;
			$data['status'] = $heading_pp->flag_heading;
			$data['flag'] = $heading_pp->flag;
			$data['dept'] = $heading_pp->dept;
			$data['tgl_posting'] = $heading_pp->tgl_posting;
			$data['kode_npk1'] = $heading_pp->kode_npk1;
			$data['kode_npk2'] = $heading_pp->kode_npk2;
			$data['kode_npk3'] = $heading_pp->kode_npk3;
			$data['kode_npk4'] = $heading_pp->kode_npk4;
			$data['kode_npk5'] = $heading_pp->kode_npk5;
			$data['nama_npk1'] = $heading_pp->nama_npk1;
			$data['nama_npk2'] = $heading_pp->nama_npk2;
			$data['nama_npk3'] = $heading_pp->nama_npk3;
			$data['nama_npk4'] = $heading_pp->nama_npk4;
			$data['nama_npk5'] = $heading_pp->nama_npk5;

		}
		$data['countDetail']=0;
		$data['detail'] = $this->accounting_model->model_trans_bukti_pengeluaran_detail($data);
		
		if ($data['detail']){
			$data['countDetail'] =count($data['detail'] );	
		}
		
		$data['view'] = "accounting/trans_bukti_pengeluaran.php";
		$data['sideMenu'] = "menu/menuAccounting.php";

		$this->load->view('mainmenu',$data);
	}

	/*
	public function cetak_bukti_pengeluaran(){
    	$this->load->library('fpdf');
		$data['site_id'] = $this->uri->segment(3);
		$data['site'] = $data['site_id'];
		$data['no_transaksi'] = $this->uri->segment(4);
		$data['no_transaksi'] = str_replace('_','/',$data['no_transaksi']);

    	$data['site_name'] = $this->accounting_model->model_list_accounting_pt_name($data);
    	$data['site_fullname'] = $this->accounting_model->getSiteFullName($data['site']);
    	$data['first_level'] = $this->accounting_model->model_trans_bukti_pengeluaran_heading($data);
    	$data['second_level'] = $this->accounting_model->model_trans_bukti_pengeluaran_detail($data);
    	
    	if ($data['first_level'] == false || $data['second_level'] == false ) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
			$this->load->view('accounting/laporan/laporan_bukti_pengeluaranPDF',$data);	
    	}
    }
    */
    public function cetak_bukti_pengeluaran(){
    	$this->load->library('fpdf');

    	if(empty($_GET)){
    	$data['report'] = $this->input->post('tipe');
    	$data['export'] = $this->input->post('export');
    	$data['is_report'] = $this->input->post('is_report');
    	$data['site'] = $this->input->post('input-site-id');
    	$data['site_id'] = $data['site'];
    	$data['no_transaksi'] = $this->input->post('nomer-id');
    	$data['transaksi1'] = $this->input->post('transaksi1-id');
    	if($data['transaksi1'] =='' ){
    		$data['transaksi1'] = $this->input->post('nomer-id');
    	}
    	$data['transaksi2'] = $this->input->post('transaksi2-id');
    	if($data['transaksi2'] =='' ){
    		$data['transaksi2'] = $this->input->post('nomer-id');
    	}
    	$data['date1'] = $this->input->post('date1');
    	$data['date2'] = $this->input->post('date2');
    	$data['date_realisasi1'] = $this->input->post('tgl1');
    	$data['date_realisasi2'] = $this->input->post('tgl2');
    	$data['optionStatus'] = $this->input->post('optionStatus');
    	$data['dept'] = $this->input->post('bagian-id');
    	if ($data['dept'] == ''){
    		$data['dept'] = $this->input->post('dept-id');
    	}
    	$data['lokasi'] = $this->input->post('lokasi-id');
    	$data['kdperk'] = $this->input->post('kdperk-id');
    	$data['kdakt'] = $this->input->post('kdakt-id');
		$data['posting'] = $this->input->post('posting-id');
    	$data['trans'] = $this->input->post('trans-id');
    	$data['date_posting1'] = $this->input->post('date-posting1');
    	$data['date_posting2'] = $this->input->post('date-posting2');
    	$data['ket'] = $this->input->post('keterangan-id');
    	$data['kepada'] = $this->input->post('kepada-id');

    	}else{
    	$data['report'] = $this->input->get('tipe');
    	$data['is_report'] = $this->input->get('is_report');
    	$data['site'] = $this->input->get('input-site-id');
    	$data['site_id'] = $data['site'];
    	$data['no_transaksi'] = $this->input->get('nomer-id');
    	$data['transaksi1'] = $this->input->get('transaksi1-id');
    	if($data['transaksi1'] =='' ){
    		$data['transaksi1'] = $this->input->get('nomer-id');
    	}
    	$data['transaksi2'] = $this->input->get('transaksi2-id');
    	if($data['transaksi2'] =='' ){
    		$data['transaksi2'] = $this->input->get('nomer-id');
    	}
    	$data['date1'] = $this->input->get('date1');
    	$data['date2'] = $this->input->get('date2');
    	$data['date_realisasi1'] = $this->input->get('tgl1');
    	$data['date_realisasi2'] = $this->input->get('tgl2');
    	$data['optionStatus'] = $this->input->get('optionStatus');
    	$data['dept'] = $this->input->get('bagian-id');
    	if ($data['dept'] == ''){
    		$data['dept'] = $this->input->get('dept-id');
    	}
    	$data['lokasi'] = $this->input->get('lokasi-id');
    	$data['kdperk'] = $this->input->get('kdperk-id');
    	$data['kdakt'] = $this->input->get('kdakt-id');
		$data['posting'] = $this->input->get('posting-id');
    	$data['trans'] = $this->input->get('trans-id');
    	$data['date_posting1'] = $this->input->get('date-posting1');
    	$data['date_posting2'] = $this->input->get('date-posting2');
    	$data['ket'] = $this->input->get('keterangan-id');
    	$data['kepada'] = $this->input->get('kepada-id');
    	$data['is_w'] = $this->input->get('pencarian');
    	}

    	$data['site_name'] = $this->accounting_model->model_list_accounting_pt_name($data);
    	$data['site_fullname'] = $this->accounting_model->getSiteFullName($data['site']);
    	$data['first_level'] = $this->laporan_accounting_model->model_laporan_bpu_heading2($data);
    	$data['second_level'] = $this->laporan_accounting_model->model_laporan_bpu_detail($data);

    	if ($data['first_level'] == false || $data['second_level'] == false ) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		if ($data['is_report'] == 'yes') {
    			if ($data['report'] == '1') {
    				$this->load->view('accounting/laporan/laporan_bpu_detailPDF',$data);
    			}else if ($data['report'] == '2'){
    				$this->load->view('accounting/laporan/laporan_bpu_rekapPDF',$data);
    			}else if ($data['report'] == '3'){
    				$excel['excel'] = $this->laporan_accounting_model->model_laporan_bpu_heading($data);
    				$this->load->library('excel');
					$this->load->view('accounting/laporan/laporan_bpu_rekapEXCEL',$excel);
    			}else if ($data['report'] == '4'){
    				$excel['excel'] = $this->laporan_accounting_model->model_laporan_bpu_heading($data);
    				$this->load->library('excel');
					$this->load->view('accounting/laporan/laporan_bpu_rekapEXCEL2',$excel);
    			}
    		}else{
    			if ($data['report'] == '1') {
    				$this->load->view('accounting/laporan/laporan_bukti_pengeluaranPDF',$data);	
    			}else{
    				$this->load->view('accounting/laporan/laporan_bukti_pengeluaranblmPDF',$data);	
    			}
    		}
    	}
    }

	// pragma mark saldo kode perkiraan
	public function trans_saldo_kode_perkiraan(){
		$data['view'] = "accounting/trans_saldo_kode_perkiraan.php";
		$data['sideMenu'] = "menu/menuAccounting.php";
		$this->load->view('mainmenu',$data);
	}

	public function get_saldo_perkiraan_detail(){
		$param['site'] = $this->input->post('k_pt');
		$param['kode'] = $this->input->post('k_perk');
		$param['level1'] = $this->input->post('level1');
		$param['level2'] = $this->input->post('level2');
		$param['tahun'] = $this->input->post('tahun');
		$param['bulan'] = $this->input->post('bulan');

		$data = $this->accounting_model->model_saldo_perkiraan_detail($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function cetak_saldo_kode_perkiraan(){
    	$this->load->library('fpdf');
    	$data['site'] = $this->input->get('input-site-id');
    	$data['site_id'] = $data['site'];
    	$data['kode'] = $this->input->get('input-kodeperk-id');
    	$data['tahun'] = $this->input->get('tahun');
    	$data['bulan'] = $this->input->get('bulan');
    	$data['level1'] = $this->input->get('input-level1');
    	$data['level2'] = $this->input->get('input-level2-id');

    	$data['site_name'] = $this->accounting_model->model_list_accounting_pt_name($data);
    	$data['site_fullname'] = $this->accounting_model->getSiteFullName($data['site_id']);
    	$data['result'] = $this->accounting_model->model_saldo_perkiraan_detail($data);

    	if ($data['site_name'] == false || $data['result'] == false ) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
			$this->load->view('accounting/laporan/laporan_saldo_kode_perkiraanPDF',$data);	
    	}
    }

    //pragma mark posting
    public function get_periode_akuntansi(){
		$param['site_id'] = $this->input->post('site-id');
		$param['tahun'] = $this->input->post('tahun');
		$data = $this->accounting_model->model_periode_akuntansi($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

    public function get_last_pp_jt(){
		$param['site'] = $this->input->post('site-id');
		$param['month'] = $this->input->post('month');
		$param['year'] = $this->input->post('year');
		$data = $this->accounting_model->model_last_pp_jt($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_saldo_perkiraan_jm_pp(){
		$param['site'] = $this->input->post('site-id');
		$data = $this->accounting_model->model_saldo_perkiraan_jm_pp($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_saldo_perkiraan_jm_pp_util(){
		$param['site'] = $this->input->post('site-id');
		$param['date'] = $this->input->post('date');
		$data = $this->accounting_model->model_saldo_perkiraan_jm_pp_util($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}


	public function proses_posting_pp(){
		$param['site_id'] = $this->input->post('site-id');
		$param['no_transaksi'] = $this->input->post('no_transaksi');
		$param['no_jurnal'] = $this->input->post('no_jurnal');
		$param['status_transaksi'] = $this->input->post('status_transaksi');
		$param['jenis_transaksi'] = $this->input->post('jenis_transaksi');
		$param['kode_perkiraan'] = str_replace('-','',$this->input->post('kode_perkiraan'));
		$param['jumlah'] = $this->input->post('jumlah');
		$status='';
		$no_trans='';
		$result = $this->accounting_model->model_posting_pp($param,$status,$no_trans);



		if ($result){
			$output=array('output'=>'true');	
		}else{
			if ($status == "not-balanced"){
				$output=array('output'=>'not-balanced','no_trans'=>$no_trans);
			}else if ($status=='waiting_approval'){
				$output=array('output'=>'waiting_approval','no_trans'=>$no_trans);				
			}else{
				$output=array('output'=>'fail');
			}
		}
		echo json_encode($output);		
	}

	public function get_bp_belum_tersimpan(){
		$param['site-id'] = $this->input->post('site-id');
		$param['npk_posting'] = $this->input->post('npk-posting');
		$data = $this->accounting_model->model_bp_belum_tersimpan($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_counter_jurnal_memorial_pp(){
		$param['site-id'] = $this->input->post('site-id');
		$param['date'] = $this->input->post('date');
		$data = $this->accounting_model->model_counter_jurnal_memorial_pp($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_posting_pp_sampai(){
		$param['kode_pt'] = $this->input->post('site-id');
		$param['npk'] = $this->input->post('id_posting');
		$param['date'] = $this->input->post('sampaiTanggal');
		$param['action'] = $this->input->post('action');
		$dataDetail = array(
			'no_bpu' => $this->input->post('no_bpu'),
			'keterangan' => $this->input->post('keterangan'),
			'jumlah' => $this->input->post('jumlah'),
			'tgl_transaksi' => $this->input->post('tgl_transaksi'),
			'tgl_realisasi' => $this->input->post('tgl_realisasi'),

			'no_bpu_update' => $this->input->post('no_bpu_update'),
			'keterangan_update' => $this->input->post('keterangan_update'),
			'jumlah_update' => $this->input->post('jumlah_update'),
			'tgl_transaksi_update' => $this->input->post('tgl_transaksi_update'),
			'tgl_realisasi_update' => $this->input->post('tgl_realisasi_update')
		);	
		
		if($param['action']=='1'){
			$sql = $this->accounting_model->insert_tglrealisasi_bpu($param,$dataDetail);
		}else{
			//$awal=0;
	     	//$akhir=count($data['kode_pt']) - 1;
	     	// print_r($_POST);
	     	// die();
	     	//$condition=true;
			//for ($i = $awal ; $i <= $akhir ; $i++){
			$param['site_id'] = $param['kode_pt'];
			$dataDetail="";
			$status="";
			$no_trans="";
			//di comment, takut salah posting
			$sql = $this->accounting_model->model_posting_pp_sampai($param,$status,$no_trans);

				if ($status=='not_balance' || $status=='empty_auto_jurnal' || $status=='empty_activity' || $status=='waiting_approval'){
					$condition=false;
			
				}else if($sql == false){
					$condition=false;
					$status=false;
				}
			//}
		}
		

		 if ($sql){
		 	$output=array('output'=>'true');	
		 }else{

			if ($status=='not_balance'){
				$output=array('output'=>'not_balance','no_trans'=>$no_trans);				
			}else if ($status=='empty_auto_jurnal'){
				$output=array('output'=>'empty_auto_jurnal','no_trans'=>$no_trans);				
			}else if ($status=='empty_activity'){
				$output=array('output'=>'empty_activity','no_trans'=>$no_trans);				
			}else if ($status=='waiting_approval'){
				$output=array('output'=>'waiting_approval','no_trans'=>$no_trans);				
			}else if ($status == false){
				$output=array('output'=>'false');
			}

		}
		echo json_encode($output);

		
	}

	//pragma mark laporan bukti pengeluaran
	public function laporan_bukti_pengeluaran(){
		$data['view'] = "accounting/report_bukti_pengeluaran.php";
		$data['sideMenu'] = "menu/menuAccounting.php";
		$this->load->view('mainmenu',$data);
	}

	public function get_no_transaksi(){
		$param['site'] = $this->input->post('site');
		$data = $this->accounting_model->model_bpu_no_transaksi($param);
		$output=array('data'=>$data);
		echo json_encode($output);	
	}

	public function get_lokasi(){
		$param['site'] = $this->input->post('site');
		$param['dept'] = $this->input->post('dept');	
		$data = $this->landclear_model->model_lokasi($param);
		$output=array('data'=>$data);
		echo json_encode($output);	
	}

	public function get_bpu_keterangan(){
		$param['site'] = $this->input->post('site');
		$data = $this->accounting_model->model_bpu_keterangan($param);
		$output=array('data'=>$data);
		echo json_encode($output);	
	}

	//pragma mark laporan rincian keuangan
	public function laporan_rincian_keuangan(){
		$data['view'] = "accounting/report_rincian_keuangan.php";
		$data['sideMenu'] = "menu/menuAccounting.php";
		$this->load->view('mainmenu',$data);
	}

	public function cetak_rincian_keuangan(){
    	$this->load->library('fpdf');
    	if(empty($_GET))
    	{
    	$data['export'] = $this->input->post('export');
    	$data['site'] = $this->input->post('input-site-id');
    	$data['site_id'] = $data['site'];
    	$data['kdperk'] = $this->input->post('kdperk-id');
    	$data['nm_perk'] = $this->input->post('kdperk-name');
    	$data['bulan1'] = $this->input->post('bulan1-id');
    	$data['tahun'] = $this->input->post('tahun-id');
    	}
    	else
    	{
    	$data['site'] = $this->input->get('input-site-id');
    	$data['site_id'] = $data['site'];
    	$data['kdperk'] = $this->input->get('kdperk-id');
    	$data['nm_perk'] = $this->input->get('kdperk-name');
    	$data['bulan1'] = $this->input->get('bulan1-id');
    	$data['tahun'] = $this->input->get('tahun-id');
    	}

    	$data['site_name'] = $this->accounting_model->model_list_accounting_pt_name($data);
    	$data['site_fullname'] = $this->accounting_model->getSiteFullName($data['site']);
    	$data['zero_level'] = $this->laporan_accounting_model->model_rincian_keuangan_pre_heading($data);
    	$data['first_level'] = $this->laporan_accounting_model->model_rincian_keuangan_heading($data);
    	$data['second_level'] = $this->laporan_accounting_model->model_rincian_keuangan_detail($data);
    	
    	if ($data['zero_level'] == false || $data['first_level'] == false || $data['second_level'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->view('accounting/laporan/laporan_rincian_keuanganPDF',$data);
    	}
    }

    //pragma mark laporan Laba Rugi keuangan
	public function laporan_laba_rugi(){
		$data['view'] = "accounting/report_laba_rugi.php";
		$data['sideMenu'] = "menu/menuAccounting.php";
		$this->load->view('mainmenu',$data);
	}

	public function cetak_laba_rugi(){
    	$this->load->library('fpdf');

    	if(empty($_GET))
    	{
    	$data['site'] = $this->input->post('input-site-id');
    	$data['export'] = $this->input->post('export');
    	$data['site_id'] = $data['site'];
    	$data['bulan1'] = $this->input->post('bulan1-id');
    	$data['bulan2'] = $this->input->post('bulan2-id');
    	$data['bulan3'] = $this->input->post('bulan3-id');
    	$data['bulan4'] = $this->input->post('bulan4-id');
    	$data['tahun1'] = $this->input->post('tahun1-id');
		$data['tahun2'] = $this->input->post('tahun2-id');
		$data['level'] = $this->input->post('level-id');
    	}
    	else
    	{
    	$data['site'] = $this->input->get('input-site-id');
    	$data['site_id'] = $data['site'];
    	$data['bulan1'] = $this->input->get('bulan1-id');
    	$data['bulan2'] = $this->input->get('bulan2-id');
    	$data['bulan3'] = $this->input->get('bulan3-id');
    	$data['bulan4'] = $this->input->get('bulan4-id');
    	$data['tahun1'] = $this->input->get('tahun1-id');
		$data['tahun2'] = $this->input->get('tahun2-id');
		$data['level'] = $this->input->get('level-id');
    	}
    	$data['site_name'] = $this->accounting_model->model_list_accounting_pt_name($data);
    	$data['site_fullname'] = $this->accounting_model->getSiteFullName($data['site']);
    	
    	$data['first_level'] = $this->laporan_accounting_model->model_laba_rugi_heading($data);
    	$data['second_level'] = $this->laporan_accounting_model->model_laba_rugi_detail($data);
    	//$data['right_level'] = $this->laporan_accounting_model->model_laba_rugi_detail_bw($data);
    	
    	if ($data['first_level'] == false || $data['second_level'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->view('accounting/laporan/laporan_laba_rugiPDF',$data);
    	}
    }

    //pragma mark utility periode akuntansi
	public function utility_periode_akuntansi(){
		$data['detail'] = $this->accounting_model->list_periode_akuntansi();
		$data['view'] = "accounting/utility_periode_akuntansi.php";
		$data['sideMenu'] = "menu/menuAccounting.php";
		$this->load->view('mainmenu',$data);
	}

	public function proses_periode_akuntansi(){
		$param['site'] = $this->input->post('site-id');
		$param['tahun'] = $this->input->post('tahun');
		$index = $this->input->post('index');
		$bulan = array('01','02','03','04','05','06','07','08','09','10','11','12');
		$param['bulan'] = $bulan[$index];
		$param['checked'] = $this->input->post('checked');

		$result = $this->accounting_model->model_proses_periode_akuntansi($param);
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	public function proses_tutup_buku_bulanan(){
		$param['site'] = $this->input->post('kode_pt');
		$param['tahun'] = $this->input->post('tahun');
		$param['bulan'] = $this->input->post('bulan');
	    $awal=0;
     	$akhir=count($param['site']) - 1;

		for ($i = $awal ; $i <= $akhir ; $i++  ){
			$data['site'] = $param['site'][$i];
			$data['tahun'] = $param['tahun'][$i];
			$data['bulan'] = $param['bulan'][$i];
			$data['lokasi'] = '101';	
			$result = $this->accounting_model->model_proses_tutup_buku_bulanan($data);
		}

		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	public function cetak_budget(){
		$this->load->library('fpdf');
		$data['kode_pt'] = $this->uri->segment(3);
		$data['tahun'] = $this->uri->segment(4);
		$data['bulan'] = $this->uri->segment(5);
		$type = $this->uri->segment(6);
		$data['site_id'] = $data['kode_pt'];
		$data['site_name'] = $this->accounting_model->model_list_accounting_pt_name($data);
		$data['site_fullname'] = $this->accounting_model->getSiteFullName($data['site_id']);
		$data['judul'] = 'Budget COA';
		$data['firstlevel'] = $this->laporan_accounting_model->firstlevelBudget($data);
		if ($type == '1'){
			$data['secondlevel'] = $this->laporan_accounting_model->secondLevelBudget($data);
			$this->load->view('accounting/laporan/act_trans5.1.php',$data);
		}else{
			$data['secondlevel'] = $this->laporan_accounting_model->secondLevelBudget2($data);
			$data['thirdlevel'] = $this->laporan_accounting_model->thirdLevelBudget($data);
			$this->load->view('accounting/laporan/act_trans5.2.php',$data);	
		}
		
	}

	 public function report_pp(){
		$data['view'] = "accounting/laporan/report_pp.php";
		$data['sideMenu'] = "menu/menuAccounting.php";

		$this->load->view('mainmenu',$data);
	}
	
	public function list_pp(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->accounting_model->list_permohonan_pengeluaran($data,'','','');
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	public function list_lokasi(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->accounting_model->list_lokasi($data,'','','');
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function list_activity(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['kode_perkiraan'] = $this->input->post('perkiraan');
		$data = $this->accounting_model->get_kode_aktivitas($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}	

	public function cetak_rpt_pp(){

		$this->load->library('fpdf');
		$data['kode_pt'] = $this->input->post('site-id');
		$data['export'] = $this->input->post('export');
		$data['no_transaksi'] = $this->input->post('pp-id');
		$data['no_transaksi2'] = $this->input->post('pp-id2');
		$data['tanggal_awal'] = $this->input->post('tanggal');
		$data['tanggal_akhir'] = $this->input->post('tanggal2');
		$data['dept'] = $this->input->post('bagian');
		$data['kode_modul'] = $this->input->post('modul');
		$data['kode_perkiraan'] = $this->input->post('perkiraan');
		$data['kode_activity'] = $this->input->post('activity');
		$data['dibayarkan'] = $this->input->post('dibayarkan');
		$data['id_posting'] = $this->input->post('id_posting');
		$data['status'] = $this->input->post('optionStatus');
		$data['is_bpu'] = $this->input->post('optionStatus2');
		$data['keterangan'] = $this->input->post('keterangan');
		$data['no_referensi'] = $this->input->post('no_referensi');
		$data['site_id'] = $data['kode_pt'];
		$data['site_name'] = $this->accounting_model->model_list_accounting_pt_name($data);
		$data['site_fullname'] = $this->accounting_model->getSiteFullName($data['kode_pt']);
		$data['firstlevel'] = $this->laporan_accounting_model->firstlevelPP($data);
		$data['secondlevel'] = $this->laporan_accounting_model->secondLevelPP($data);
		$aksi = $this->input->post('aksi');

		if($aksi=='1'){
			$this->load->view('accounting/laporan/act_rpt1',$data);
		}else{
			$excel['excel'] = $this->laporan_accounting_model->model_laporan_pp_heading($data);
			$this->load->library('excel');
			$this->load->view('accounting/laporan/laporan_pp_rekapEXCEL',$excel);
		}
		
	}

	public function report_jm(){
		$data['view'] = "accounting/laporan/report_jm.php";
		$data['sideMenu'] = "menu/menuAccounting.php";

		$this->load->view('mainmenu',$data);
	}

	public function list_groupIdposting(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->accounting_model->get_groupIdposting($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	function format_tanggal($test){
		$rp ='';
		if($test !== ''){
			$cp = explode('/',$test);
			$rp = $cp[2]."-".$cp[1]."-".$cp[0];
		}		
		return $rp;
	}

	public function cetak_rpt_jm(){	
		$this->load->library('fpdf');
		$data['export'] = $this->input->post('export');
		$data['kode_pt'] = $this->input->post('site-id');

		$data['no_jurnal'] = $this->input->post('refjurnal-id');
		$data['no_jurnal2'] = $this->input->post('refjurnal-id2');
		$data['tanggal_jurnal1'] = $this->format_tanggal($this->input->post('tanggal'));
		$data['tanggal_jurnal2'] = $this->format_tanggal($this->input->post('tanggal2'));
		$data['no_referensi'] = $this->input->post('noref');
		$data['keterangan'] = $this->input->post('keterangan');
		$data['bulan'] = $this->input->post('bulan');
		$data['tahun'] = $this->input->post('tahun');
		$data['tanggalEntry1'] = $this->format_tanggal($this->input->post('tanggalEntry'));
		$data['tanggalEntry2'] = $this->format_tanggal($this->input->post('tanggalEntry2'));
		$data['id_posting'] = $this->input->post('id_posting');		
		$data['tanggalPosting'] = $this->format_tanggal($this->input->post('tanggalPosting'));		
		$data['tanggalPosting2'] = $this->format_tanggal($this->input->post('tanggalPosting2'));	
		$data['tm'] = $this->input->post('tm');
		$aksi = $this->input->post('aksi');
		$data['site_id'] = $data['kode_pt'];
		$data['site_name'] = $this->accounting_model->model_list_accounting_pt_name($data);
		$data['site_fullname'] = $this->accounting_model->getSiteFullName($data['kode_pt']);
		$data['firstlevel'] = $this->laporan_accounting_model->firstlevelJM($data);
		$data['secondlevel'] = $this->laporan_accounting_model->secondLevelJM($data);
		if ($data['firstlevel'] == false || $data['secondlevel'] == false ) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
		}else{
			if ($aksi == '1'){
				$this->load->view('accounting/laporan/act_rpt3.1.php',$data);
			}else if ($aksi=='2'){
				$this->load->view('accounting/laporan/act_rpt3.2.php',$data);
			}else if ($aksi=='3'){
				$this->load->library('excel');
	    		$this->load->view('accounting/laporan/excel_jm',$data);
			}
		}
	}

	public function report_mutasi(){
		$data['view'] = "accounting/laporan/report_mutasi.php";
		$data['sideMenu'] = "menu/menuAccounting.php";

		$this->load->view('mainmenu',$data);
	}

	public function cetak_rpt_mutasi(){
		$this->load->library('fpdf');
		$data['export'] = $this->input->post('export');
		$data['kode_pt'] = $this->input->post('site-id');
		$data['bulan'] = $this->input->post('bulan');
		$data['bulan2'] = $this->input->post('bulan2');
		$data['bulan_name'] = $this->input->post('bulan-name');
		$data['bulan2'] = $this->input->post('bulan2');
		$data['tanggal_jurnal1'] = $this->format_tanggal($this->input->post('tanggal'));
		$data['tanggal_jurnal2'] = $this->format_tanggal($this->input->post('tanggal2'));
		$data['tahun'] = $this->input->post('tahun');
		$data['perkiraan'] = $this->input->post('perkiraan');
		$aksi = $this->input->post('aksi');
		$data['site_id'] = $data['kode_pt'];
		$data['isposting'] = 'true';

		$data['site_name'] = $this->accounting_model->model_list_accounting_pt_name($data);
		$data['site_fullname'] = $this->accounting_model->getSiteFullName($data['kode_pt']);
		$data['firstlevel'] = $this->laporan_accounting_model->grupJmPosting($data);
		$data['secondlevel'] = $this->laporan_accounting_model->secondLevelJM($data);
		if ($data['firstlevel'] == false || $data['secondlevel'] == false ) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
		}else{
			if ($aksi == '1'){
				$this->load->view('accounting/laporan/act_rpt4.1.php',$data);
			}else if ($aksi=='2'){
				$this->load->view('accounting/laporan/act_rpt4.2.php',$data);
			}
		}
		
	}

	public function report_neraca(){
		$data['view'] = "accounting/laporan/report_neraca.php";
		$data['sideMenu'] = "menu/menuAccounting.php";

		$this->load->view('mainmenu',$data);
	}

	//test
	public function cetak_rpt_neraca(){
		$this->load->library('fpdf');
		$data['export'] = $this->input->post('export');
		$data['kode_pt'] = $this->input->post('site-id');
		$data['bulan'] = $this->input->post('bulan');
		$data['bulan2'] = $this->input->post('bulan2');
		$data['bulan_name'] = $this->input->post('bulan-name');
		$data['bulan2'] = $this->input->post('bulan2');
		$data['tahun'] = $this->input->post('tahun');
		$data['level'] = $this->input->post('level');
		$data['perkiraan'] = $this->input->post('perkiraan');
		$data['perkiraan2'] = $this->input->post('perkiraan2');
		$aksi = $this->input->post('aksi');
	
		$data['site_id'] = $data['kode_pt'];
		$data['isposting'] = 'true';

		$data['site_name'] = $this->accounting_model->model_list_accounting_pt_name($data);
		$data['site_fullname'] = $this->accounting_model->getSiteFullName($data['kode_pt']);
		$data['kategori'] = $this->laporan_accounting_model->kategori_perkiraan($data);
		$data['sub_kategori'] = $this->laporan_accounting_model->subkategori_perkiraan($data);
		
		if ($aksi == '1'){
			$data['firstlevel'] = $this->laporan_accounting_model->firstlevelNeraca($data);
			$this->load->view('accounting/laporan/act_rpt7.1.php',$data);
		}else if ($aksi=='2'){
			$data['firstlevel'] = $this->laporan_accounting_model->firstlevelNeracaPT($data);
			$data['secondlevel'] = $this->laporan_accounting_model->secondLevelNeracaPT($data);
			$this->load->view('accounting/laporan/act_rpt7.2.php',$data);
		}else if ($aksi=='3'){
			$data['firstlevel'] = $this->laporan_accounting_model->firstlevelNeraca($data);
			$this->load->view('accounting/laporan/act_rpt7.3.php',$data);
		}else if ($aksi=='4'){
			$data['firstlevel'] = $this->laporan_accounting_model->firstlevelNeracaLajur($data);
			$data['secondlevel'] = $this->laporan_accounting_model->secondlevelNeracaLajur($data);
			$this->load->view('accounting/laporan/act_rpt7.4.php',$data);
		}else if ($aksi=='5'){
			$data['firstlevel'] = $this->laporan_accounting_model->firstlevelNeracaLajur($data);
			$data['secondlevel'] = $this->laporan_accounting_model->secondlevelNeracaLajur($data);
			if($data['export'] =='pdf'){
				$this->load->view('accounting/laporan/act_rpt7.5.php',$data);
			}else{
				$this->load->view('accounting/laporan/act_rpt7.5.1.php',$data);	
			}
			
		}
	}

	public function backup(){
		$data['site'] = $this->accounting_model->fetch_site_data();
		$data['view'] = "accounting/form_backup.php";
		$data['sideMenu'] = "menu/menuAccounting.php";	
		$this->load->view('mainmenu',$data);
	}

	public function restore(){
		$data['view'] = "accounting/form_restore.php";
		$data['sideMenu'] = "menu/menuAccounting.php";	
		$this->load->view('mainmenu',$data);
	}

	public function backup_proses(){
		$data['site'] = $this->input->post('site');
		$data['modul'] = $this->input->post('modul');
		$data['periode1'] = $this->input->post('periodeAwal');
		$data['periode2'] = $this->input->post('periodeAkhir');	
		$sql = $this->tool_model->backup_accounting($data);
		if ($sql){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
			$this->master->log('Backup Accounting');
		}
		echo json_encode($output);	
	}

	public function tutup_buku_tahun(){
		$data['detail'] = $this->accounting_model->list_periode_akuntansi();
		$data['site'] = $this->accounting_model->fetch_site_data();
		$data['view'] = "accounting/tutup_buku_tahun.php";
		$data['sideMenu'] = "menu/menuAccounting.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function proses_tutup_tahunan(){
		$param['site_id'] = $this->input->post('kode_pt');
		$param['bulan'] = $this->input->post('bulan');
		$param['tahun'] = $this->input->post('tahun');
		
	    $awal=0;
     	$akhir=count($param['site_id']) - 1;

		for ($i = $awal ; $i <= $akhir ; $i++  ){
			$data['kode_pt'] = $param['site_id'][$i];
			$data['tahun'] = $param['tahun'][$i];
			$data['bulan'] = $param['bulan'][$i];
			$data['bulan_berikutnya'] = '01';
			$data['tahun_berikutnya'] = (int)$data['tahun'] + 1;
			$sql = $this->accounting_model->proses_tutup_buku_tahunan($data);
		}

		if ($sql){
			$output=array('output'=>'tutup_buku_tahunan');	
		}else{
			$output=array('output'=>'false');			
		}
		echo json_encode($output);	
	}

	public function list_periode_akuntansi(){
		$data = $this->accounting_model->list_periode_akuntansi();
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function sap_delete_detail(){
	    $data['kode_account'] = str_replace('-','',$this->input->post('id1'));
	    $data['kode_pt'] = $this->input->post('id_heading1');
	    $data['tahun'] = $this->input->post('id_heading2');
	    $data['bulan'] = $this->input->post('id_heading3');

	    $result = $this->accounting_model->delete_detail_sap($data);


	    if ($result){
	      $output=array('output'=>'true');  
	    }else{
	      $output=array('output'=>'false');

	    }
	    echo json_encode($output);
    }
   
   public function batal_posting(){
		$data['view'] = "accounting/batal_posting.php";
		$data['sideMenu'] = "menu/menuAccounting.php";
	
		$this->load->view('mainmenu',$data);
    }

    public function batal_posting_proses(){
		$data['kode_pt'] = $this->input->post('site-id');
		$data['bulan'] = $this->input->post('bulan');
		$data['tahun'] = $this->input->post('tahun');
		$data['nojurnal'] = $this->input->post('refjurnal-id');	
		$type = $this->input->post('type');

		if ($type == 'batal_posting_seluruh'){
			$sql = $this->accounting_model->batal_posting_jm_all($data);
						
		}else{
			$sql = $this->accounting_model->proses_batal_posting($data);
		}
		
		if ($sql){
			$output=array('output'=>'unposting');	
		}else{
			$output=array('output'=>'false');
			$this->master->log('Batal Posting');
		}
		echo json_encode($output);	
	}

	public function posting_jm_seluruh(){
		$data['detail'] = $this->accounting_model->list_periode_akuntansi();
		$data['view'] = "accounting/posting_jm_seluruh.php";
		$data['sideMenu'] = "menu/menuAccounting.php";
	
		$this->load->view('mainmenu',$data);
    }




	//pragma mark utility posting keseluruhan BPU
	public function utility_posting_bpu(){
		$data['detail'] = $this->accounting_model->list_periode_akuntansi();
		$data['view'] = "accounting/utility_posting_bpu.php";
		$data['sideMenu'] = "menu/menuAccounting.php";
		$this->load->view('mainmenu',$data);
	}


	public function get_npk_by_bpu(){
		$param['kode_pt'] = $this->input->post('site-id');
		$param['date'] = $this->input->post('date');
		$data = $this->accounting_model->list_npk_by_bpu($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function budget_vs_realisasi(){
		$data['view'] = "accounting/report_budgetvsreal.php";
		$data['sideMenu'] = "menu/menuAccounting.php";
		$this->load->view('mainmenu',$data);
	}
	public function cetak_budgetvsreal(){
    	$this->load->library('fpdf');
		if(empty($_GET))
		{
		    $data['export'] = $this->input->post('export');
		    $data['report'] = $this->input->post('report');
	    	$data['is_report'] = $this->input->post('is_report');
	    	$data['site'] = $this->input->post('input-site-id');
	    	$data['site_id'] = $data['site'];
	    	$data['kdperk'] = $this->input->post('kdperk-id');
	    	$data['nm_perk'] = $this->input->post('kdperk-name');
	    	$data['bulan_budget1'] = $this->input->post('bulan1-id');
	    	$data['bulan_budget2'] = $this->input->post('bulan2-id');
	    	$data['tahun_budget'] = $this->input->post('tahun1-id');
	    	$data['bulan_real1'] = $this->input->post('bulan3-id');
	    	$data['bulan_real2'] = $this->input->post('bulan4-id');
	    	$data['tahun_real'] = $this->input->post('tahun2-id');
	    	$data['kdperk'] = $this->input->post('kdperk-id');
	    }else
	    {
	    	$data['report'] = $this->input->get('report');
	    	$data['is_report'] = $this->input->get('is_report');
	    	$data['site'] = $this->input->get('input-site-id');
	    	$data['site_id'] = $data['site'];
	    	$data['kdperk'] = $this->input->get('kdperk-id');
	    	$data['nm_perk'] = $this->input->get('kdperk-name');
	    	$data['bulan_budget1'] = $this->input->get('bulan1-id');
	    	$data['bulan_budget2'] = $this->input->get('bulan2-id');
	    	$data['tahun_budget'] = $this->input->get('tahun1-id');
	    	$data['bulan_real1'] = $this->input->get('bulan3-id');
	    	$data['bulan_real2'] = $this->input->get('bulan4-id');
	    	$data['tahun_real'] = $this->input->get('tahun2-id');
	    	$data['kdperk'] = $this->input->get('kdperk-id');
	    }

    	$data['site_name'] = $this->accounting_model->model_list_accounting_pt_name($data);
    	$data['site_fullname'] = $this->accounting_model->getSiteFullName($data['site']);

    	$data['first_level'] = $this->laporan_accounting_model->model_budgetvsreal_heading($data);
    	$data['second_level'] = $this->laporan_accounting_model->model_budgetvsreal_detail($data);
    	
    	if ($data['first_level'] == false || $data['second_level'] == false ) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->view('accounting/laporan/act_rpt8.php',$data);
    	}
    }


    //test
    public function batal_posting_test(){
	    $this->db->trans_start();    
	    $this->db->query("update accounting.jurnal_memorial_heading set flag='f' 
	                      where  tahun='2016' or (bulan='12' and tahun='2015') ");
	    $this->db->query("delete from accounting.saldo_kode_perkiraan 
	                      where tahun='2016' or (bulan='12' and tahun='2015')");
	    $this->db->query("update accounting.setup_periode_akuntansi set status=false");
	    $this->db->query("update accounting.setup_periode_akuntansi set status=true where bulan='12' and tahun='2015'");
	   
	    $qry = $this->db->query("select * from accounting.tperusahaan where option_level='3'");  
	    $param['tahun']='2015';
	    $param['bulan']='11';
	    $next='12';	
	  	foreach ($qry->result() as $row) {
	  		//"QDELETE SALDO AWAL BULAN BERIKUTNYA"
		    $query8 = $this->db->query("DELETE FROM accounting.saldo_kode_perkiraan
		                                WHERE kode_pt = '".$row->kode_pt."'
		                                AND tahun = '".$param['tahun']."'
		                                AND bulan = '".$next."'");

		    //"QAPPEND SALDO AWAL BULAN BERIKUTNYA"
		    $query9 = $this->db->query("INSERT INTO accounting.saldo_kode_perkiraan
		                              (BULAN,TAHUN,KODE_PERKIRAAN,LOKASI,SALDO_AWAL,JUMLAH,SALDO_AKHIR,LEVEL,KODE_PT)
		                              SELECT '".$next."',
		                              TAHUN,
		                              KODE_PERKIRAAN,
		                              LOKASI,
		                              SALDO_AKHIR,
		                              0 AS JML,
		                              SALDO_AKHIR,
		                              LEVEL,
		                              KODE_PT
		                              FROM accounting.saldo_kode_perkiraan
		                              WHERE bulan = '".$param['bulan']."'
		                              AND tahun = '".$param['tahun']."'
		                              AND kode_pt = '".$row->kode_pt."'");

		    //"QKOSONGKAN LABA RUGI"
		    $query10 = $this->db->query("UPDATE accounting.saldo_kode_perkiraan
		                                SET  saldo_awal = 0,
		                                jumlah = 0,
		                                saldo_akhir = 0
		                                WHERE kode_pt = '".$row->kode_pt."'
		                                AND tahun = '".$param['tahun']."'
		                                AND bulan = '".$next."'
		                                AND 
		                                (kode_perkiraan like '4%' 
		                                  OR kode_perkiraan like '5%'
		                                  OR kode_perkiraan like '6%'
		                                  OR kode_perkiraan like '7%'
		                                )");
	  	}

	    $this->db->trans_complete();

	    if ($this->db->trans_status() === FALSE) {
	      return false;
	    }else{
	       $this->master->log('batal Posting seluruh Jurnal memorial test');
	      return true;
	    }
  }

  public function posting_jm_test(){
  	$dataDetail='';
  	$data['sampaiTanggal'] = '31/12/2015';

  	$qry = $this->db->query("select * from accounting.tperusahaan where option_level='3'");  	
  	foreach ($qry->result() as $row) {
  		$data['kode_pt'] = $row->kode_pt;
  		$sql = $this->accounting_model->posting_jm($data,$dataDetail);
  	}
  	
  }

  public function tutup_tahun_test(){
	  	$qry = $this->db->query("select * from accounting.tperusahaan where option_level='3'");  	
	  	foreach ($qry->result() as $row) {
	  		$data['site_id'] = $row->kode_pt;
			$data['kode_pt'] = $data['site_id'];
			$periode = $this->accounting_model->model_periode_akuntansi($data);
			if($periode){
				$data['bulan'] = $periode[0]->bulan;
				$data['tahun'] = $periode[0]->tahun;
				$data['bulan_berikutnya'] = '01';
				$data['tahun_berikutnya'] = (int)$periode[0]->tahun + 1;

				$sql = $this->accounting_model->proses_tutup_buku_tahunan($data);
			}
			$data['tahun'] = "";
	  	}
	}

	public function tutup_bulanan_test(){
		$qry = $this->db->query("select * from accounting.tperusahaan where option_level='3'");  	
	  	foreach ($qry->result() as $row) {
	  		$param['site'] = $row->kode_pt;
	  		$param['site_id'] = $row->kode_pt;
	  		$periode = $this->accounting_model->model_periode_akuntansi($param);
	  		if($periode){
				$param['bulan'] = $periode[0]->bulan;
				$param['tahun'] = $periode[0]->tahun;
				
				$param['lokasi'] = '101';
				$result = $this->accounting_model->model_proses_tutup_buku_bulanan($param);
			}
			$param['tahun'] = "";
	  	}
		
		
	}

	public function revisi_budget(){
		if($this->session->userdata('logged_in','npk')){
			$batas=10;//items per page	
			$ispage = $this->uri->segment(3);	
			
			if (empty($_POST['filter'])){
				$data['search'] = strtoupper($this->uri->segment(4));
			}else{
				$data['search'] = strtoupper($this->input->post('filter'));
			}	

			$filter = 'or';
			if($ispage != ""){
		        $data['page'] = $ispage;
				$start = ($ispage-1)*$batas;
			}
			else {
				$data['page'] = 1;
				$start = 0;
			}

			$data['results'] = $this->accounting_model->list_revisi_budget($data,$batas,$start,$filter);
			$data['count'] = $this->accounting_model->list_revisi_budget($data,null,null,$filter);
			$jmldata = count($data['count']);

			$data['view'] = "accounting/revisi_budget.php";
			$data['sideMenu'] = "menu/menuAccounting.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}


	public function form_revisi_budget(){
		if($this->session->userdata('logged_in','npk')){
			$data['view'] = "accounting/form_revisi_budget.php";
			$data['sideMenu'] = "menu/menuAccounting.php";
			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}


	public function get_budget_for_revisi(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['tahun'] = $this->input->post('tahun');
		$data['bulan'] = $this->input->post('bulan');
		$data['lokasi'] = $this->input->post('lokasi');
		$data['kode_blok'] = $data['lokasi'][0];
		$data = $this->accounting_model->list_budget_for_revisi($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_last_revisi_budget(){
      $param['kode_pt'] = $this->input->post('kode_pt');
      $data = $this->accounting_model->model_last_revisi($param);
      $output=array('data'=>$data);
      echo json_encode($output);
    } 

    public function proses_revisi_budget(){
		$method = $this->input->post('method');
		$data['kode_pt'] = $this->input->post('kode_pt');

		$data['no_transaksi'] = $this->input->post('no_transaksi');
		$data['bulan'] = $this->input->post('bulan');
		$data['tahun'] = $this->input->post('tahun');
		$data['tgl_transaksi'] = $this->input->post('tgl_transaksi');
		$data['kode_ppb'] = $this->input->post('kode_ppb');
		$data['keterangan'] = $this->input->post('keterangan');
		$data['kode_npk1'] = $this->input->post('kode_npk1');
		$data['kode_npk2'] = $this->input->post('kode_npk2');
		$data['kode_npk3'] = $this->input->post('kode_npk3');
		$data['kode_npk4'] = $this->input->post('kode_npk4');
		$data['kode_npk5'] = $this->input->post('kode_npk5');

		$data['kode_activity'] = $this->input->post('kode_activity');
		$data['kode_hidden'] = $this->input->post('kode_hidden');

		$data['qty_budget'] = $this->input->post('qty_budget');
		$data['revisi_budget'] = $this->input->post('revisi_budget');
		$data['total_budget'] = $this->input->post('total_budget');
		$data['qty_revisi'] = $this->input->post('qty_revisi');
		$data['harga_revisi'] = $this->input->post('harga_revisi');
		$data['total_revisi'] = $this->input->post('total_revisi');
		$data['total_after'] = $this->input->post('total_after');
		$data['kode_blok'] = $this->input->post('lokasi');
		$data['blok_hidden'] = $this->input->post('lokasi_hidden');


		$status='';

		$cek_approval = $this->tool_model->cek_approval($data['no_transaksi']);
		if($cek_approval){
			if($method == 'insert:all'){
				$result = $this->accounting_model->model_proses_revisi_budget($data,$status);
			}else if ($method == 'insert:row') {
				$result = $this->accounting_model->model_proses_revisi_budget($data,$status);
			}else if($method == 'update'){
				$result = $this->accounting_model->model_update_revisi_budget($data);		
			}else if($method == 'hapus'){
				$result = $this->accounting_model->model_hapus_revisi_budget($data,$status);
			}else if($method == 'delete'){
				$result = $this->accounting_model->model_delete_revisi_budget($data,$status);
			}else{
				$result = "";
			}

			if($method == 'posting'){
				$output=array('output'=>'not_approved');	
			}else if ($result){
				$output=array('output'=>'true');	
			}else{
				$output=array('output'=>'fail');
			}		
		}else if($method == 'posting'){
			$result = $this->accounting_model->posting_revisi_budget($data);
			if ($result){
				$output=array('output'=>'posted');	
			}else{
				$output=array('output'=>'fail');
			}
		}else{
			$output=array('output'=>'approved');
		}
		echo json_encode($output);
	}
	
	public function editFormRevisiBudget(){
		$datax['kode_pt'] = $this->uri->segment(3);
		$datax['site'] = $this->uri->segment(3);
		$datax['no_transaksi'] = str_replace('_','/',$this->uri->segment(4));
		if($this->session->userdata('logged_in','npk')){			
			$data['site'] = $this->accounting_model->getSiteFullName($datax['kode_pt']);
			$ppHd = $this->accounting_model->list_revisi_budget($datax);
			foreach ($ppHd as $ppH){
				$data['kode_pt'] = $ppH->kode_pt;
				$data['no_transaksi'] =  $ppH->no_transaksi;
				$data['tgl_transaksi']   =  $ppH->tgl_transaksi;
				$data['bulan'] =  $ppH->bulan;
				$data['tahun']   =  $ppH->tahun;
				$data['keterangan'] =  $ppH->keterangan;
				$data['h_flag'] =  $ppH->flag;				
				$data['kode_npk1'] =  $ppH->kode_npk1;	
				$data['kode_npk2'] =  $ppH->kode_npk2;	
				$data['kode_npk3'] =  $ppH->kode_npk3;	
				$data['kode_npk4'] =  $ppH->kode_npk4;
				$data['kode_npk5'] =  $ppH->kode_npk5;	
				$data['nama_npk1'] =  $ppH->nama_1;	
				$data['nama_npk2'] =  $ppH->nama_2;	
				$data['nama_npk3'] =  $ppH->nama_3;	
				$data['nama_npk4'] =  $ppH->nama_4;	
				$data['nama_npk5'] =  $ppH->nama_5;	
			}

			$data['detail'] = $this->accounting_model->get_revisi_budget_detail($datax);
			if ($data['detail']){
				$data['countDetail'] =count($data['detail'] );	
			}
			$data['view'] = "accounting/form_revisi_budget.php";
			$data['sideMenu'] = "menu/menuAccounting.php";

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function cetak_revisi_budget(){
    	$this->load->library('fpdf');
    	if(empty($_POST)){
    		$data['site'] = $this->uri->segment(3);
			$data['no_transaksi'] = str_replace('_','/',$this->uri->segment(4));
    	}else{
    		$data['site'] = $this->input->post('kode_pt');
    		$data['no_transaksi'] = $this->input->post('no_transaksi');
    	}
    	

    	$data['tipe'] = '1';
    	$data['first_level'] = $this->laporan_accounting_model->model_laporan_revisi_budget_heading($data);
    	$data['second_level'] = $this->laporan_accounting_model->model_laporan_revisi_budget_detail($data);

    	if ($data['first_level'] == false || $data['second_level'] == false ) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->view('accounting/laporan/act_trans6.php',$data);	
    	}
    }

    public function post_jm_seluruh(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$param['id_posting'] = $this->input->post('id_posting');
		$param['sampaiTanggal'] = $this->input->post('sampaiTanggal');
		$awal=0;
     	$akhir=count($data['kode_pt']) - 1;

     	$condition=true;
		for ($i = $awal ; $i <= $akhir ; $i++){
			$param['kode_pt'] = $data['kode_pt'][$i];
			$param['site'] = $data['kode_pt'][$i]; 
			$dataDetail="";
			$status="";
			$no_trans="";
			$sql = $this->accounting_model->posting_jm($param,$dataDetail,$status,$no_trans);

			if ($status=='not_save' || $status=='not_balance' || $status=='waiting_approval'){
				$condition=false;
				break;				
			}else if($sql == false){
				$condition=false;
				$status=false;
			}
		}

		if ($condition){
			$output=array('output'=>'true');	
		}else{
			if ($status=='not_balance'){
				$output=array('output'=>'not_balance','no_trans'=>$no_trans);				
			}else if ($status=='not_save'){
				$output=array('output'=>'not_save','no_trans'=>$no_trans);				
			}else if ($status == false){
				$output=array('output'=>'false');
			}else if ($status=='waiting_approval'){
				$output=array('output'=>'waiting_approval','no_trans'=>$no_trans);				
			}

		}
		echo json_encode($output);
	}

	public function get_bpu_open(){
		$param['kode_pt'] = $this->input->post('site-id');
		$param['tanggal'] = $this->input->post('tanggal');
		$data = $this->accounting_model->get_bpu_open($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	//pragma mark laporan Laba Rugi keuangan
	public function rekap_cost(){
		$data['view'] = "accounting/laporan/rekap_cost.php";
		$data['sideMenu'] = "menu/menuAccounting.php";
		$this->load->view('mainmenu',$data);
	}

	public function cetak_rpt_rekap_cost(){
		$this->load->library('fpdf');
		$data['export'] = $this->input->post('export');
		$data['kode_pt'] = $this->input->post('site-id');
		$data['site_id'] = $this->input->post('site-id');
		$aksi = $this->input->post('aksi');

		$data['site_name'] = $this->accounting_model->model_list_accounting_pt_name($data);
		$data['site_fullname'] = $this->accounting_model->getSiteFullName($data['kode_pt']);

		if ($aksi == '1'){
			$data['firstlevel'] = $this->laporan_accounting_model->rekap_cost($data);
			$this->load->view('accounting/laporan/act_rpt9.1.php',$data);
		}
	}

	public function batal_clossing(){
		$data['detail'] = $this->accounting_model->list_periode_akuntansi();
		$data['site'] = $this->accounting_model->fetch_site_data();
		$data['view'] = "accounting/batal_clossing.php";
		$data['sideMenu'] = "menu/menuAccounting.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function proses_batal_closing(){
		$param['site_id'] = $this->input->post('kode_pt');
		$param['bulan'] = $this->input->post('bulan');
		$param['tahun'] = $this->input->post('tahun');
		
	    $awal=0;
     	$akhir=count($param['site_id']) - 1;

		for ($i = $awal ; $i <= $akhir ; $i++  ){
			$data['kode_pt'] = $param['site_id'][$i];
			$data['tahun'] = $param['tahun'][$i];
			$data['bulan'] = $param['bulan'][$i];
			if($data['bulan'] =='01'){
				$data['bulan_sebelumnya'] = '12';
				$data['tahun_sebelumnya'] = (int)$data['tahun'] - 1;
			}else{
				$data['bulan_sebelumnya'] = (int)$data['bulan'] - 1;
				if((int)$data['bulan_sebelumnya'] < 10){
					$data['bulan_sebelumnya'] = '0'.$data['bulan_sebelumnya'];
				}
				$data['tahun_sebelumnya'] = $data['tahun'];
			}

			
			
			$sql = $this->accounting_model->proses_batal_closing($data);
		}

		if ($sql){
			$output=array('output'=>'tutup_buku_tahunan');	
		}else{
			$output=array('output'=>'false');			
		}
		echo json_encode($output);	
	}

	public function list_site_full(){
		$data['full'] = 'true';
		$result = $this->accounting_model->fetch_site_data_full();	
		$output=array('data'=>$result);
		echo json_encode($output);
	}

	public function download_bpu(){
    	$data['kode_pt'] = $this->input->post('site-id');
		$excel['excel'] = $this->laporan_accounting_model->get_bpu_open_all($data);
		$this->load->library('excel');
		$this->load->view('accounting/laporan/bpu_open',$excel);
    }

    public function import_bpu(){
	
		$allowedExts = array("xls");
		$temp = explode(".", $_FILES["file"]["name"]);

		$extension = end($temp);
		if (in_array($extension, $allowedExts)) {
	        $filename = $_FILES["file"]["name"];
           	$targetzip = "./sql/" . $filename;

        	$targetdir = "./sql/";
            if(move_uploaded_file($_FILES["file"]["tmp_name"],$targetzip)){            	
				 $this->load->library('Excel');
				 
				 try {
				/// it will be your file name that you are posting with a form or can pass static name $_FILES["file"]["name"];
					$objPHPExcel = PHPExcel_IOFactory::load($targetzip);
				 
				     }
				 catch(Exception $e)
				    {
							 $this->resp->success = FALSE;
							 $this->resp->msg = 'Error Uploading file';
							 echo json_encode($this->resp);
							 exit;
				    }
				 
 					$allDataInSheet = $objPHPExcel->getActiveSheet()->toArray(null,true,true,true);

 					$i=0;
 					$val = array();
 					foreach($allDataInSheet as $import)
					{
						if($i > 0){
							$kode_pt = $import['A'];
							$no_bpu = $import['B'];							

							// if(strlen($import['G']) == 0){
					
							// 	$tgl_realisasi = "null";
							// }else{
							// 	$pos = strpos($import['G'], '-');
							// 	if($pos === false){
							// 		$tgl = explode('/', $import['G']);
							// 	}else{
							// 		$tgl = explode('-', $import['G']);
							// 	}
								
							// 	$date = $tgl[1];
							// 	$month = $tgl[0];
							// 	$year = $tgl[2];
							// 	if(strlen($year > 2)){
							// 		$tgl_realisasi = " '".$date."-".$month."-".$year."' ";
							// 	}else{
							// 		$tgl_realisasi = " '".$date."-".$month."-20".$year."' ";
							// 	}
								
							// }

							// echo "supdate accounting.transaksi_pp_heading set tgl_realisasi =".$import['G']." where 
							// 				  kode_pt='".$kode_pt."' and no_transaksi='".$no_bpu."' <br>";
							$st = strtotime($import['G']);
							$tgl_realisasi = date('d-m-Y',$st); 
							// /echo $tgl_realisasi."<br>";
							if (trim($import['G']) == ''){
								$this->db->query("update accounting.transaksi_pp_heading set tgl_realisasi = null where 
											  kode_pt='".$kode_pt."' and no_transaksi='".$no_bpu."' ");
							}else{
								$this->db->query("update accounting.transaksi_pp_heading set tgl_realisasi ='".$tgl_realisasi."' where 
											  kode_pt='".$kode_pt."' and no_transaksi='".$no_bpu."' ");	
							}
							
						}
					 	$i++;
					}
            }
		    $status = "true";
		} else {
		    $status = "invalid_type";
		}
		$output =array('output'=>$status);
		echo json_encode($output);

	}

	public function list_site2(){
		$data['full'] = 'true';
		$result = $this->accounting_model->fetch_site_data($data);	
		$output=array('data'=>$result);
		echo json_encode($output);
	}

	public function jurnal_adj_audit(){
		if($this->session->userdata('logged_in','npk')){
			$batas=10;//items per page	
			$ispage = $this->uri->segment(3);	
			
			if (empty($_POST['filter'])){
				$data['search'] = strtoupper($this->uri->segment(4));
			}else{
				$data['search'] = strtoupper($this->input->post('filter'));
			}	
			
			$filter = 'or';
			if($ispage != ""){
		        $data['page'] = $ispage;
				$start = ($ispage-1)*$batas;
			}
			else {
				$data['page'] = 1;
				$start = 0;
			}

			$data['jenis'] = 'JA';
			$data['results'] = $this->accounting_model->list_jurnal_memorial($data,$batas,$start,$filter);
			$data['count'] = $this->accounting_model->list_jurnal_memorial($data,null,null,$filter);
			$jmldata = count($data['count']);

			$data['view'] = "accounting/jurnal_adj_audit.php";
			$data['sideMenu'] = "menu/menuAccounting.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function form_jurnal_adj_audit(){
		if($this->session->userdata('logged_in','npk')){
			$data['view'] = "accounting/form_jurnal_adj_audit.php";
			$data['sideMenu'] = "menu/menuAccounting.php";
			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function editFormJurnalAdj(){
		$datax['kode_pt'] = $this->uri->segment(3);
		$datax['site'] = $this->uri->segment(3);
		$datax['no_jurnal'] = str_replace('_','/',$this->uri->segment(4));
		if($this->session->userdata('logged_in','npk')){			
			$datax['jenis'] = 'JA';
			$data['site'] = $this->accounting_model->getSiteFullName($datax['kode_pt']);
			$ppHd = $this->accounting_model->list_jurnal_memorial($datax);
			foreach ($ppHd as $ppH){
				$data['kode_pt'] = $ppH->kode_pt;
				$data['bulan'] = $ppH->bulan;
				$data['tahun'] = $ppH->tahun;
				$data['nama_pt'] = $ppH->nama_pt;
				$data['no_jurnal'] =  $ppH->no_jurnal;
				$data['noref']   =  $ppH->no_referensi;
				$data['tanggal'] =  $ppH->tgl_jurnal;
				$data['dept']   =  $ppH->dept;
				$data['flag']   =  $ppH->flag;
				$data['nama_dept']   =  $ppH->nama_dept;
				$data['keterangan'] =  $ppH->keterangan;
				$data['totalDebit'] =  $ppH->total_debet;
				$data['totalKredit'] =  $ppH->total_kredit;
				$data['selisih'] =  $ppH->total_debet - $ppH->total_kredit;
				$data['id_posting']    =  $ppH->id_posting;	
				$data['status']    =  $ppH->status;	
				$data['tgl_posting']  =  $ppH->tgl_posting;	
				$data['kode_npk1'] =  $ppH->kode_npk1;	
				$data['kode_npk2'] =  $ppH->kode_npk2;	
				$data['kode_npk3'] =  $ppH->kode_npk3;	
				$data['kode_npk4'] =  $ppH->kode_npk4;	
				$data['nama_npk1'] =  $ppH->nama_1;	
				$data['nama_npk2'] =  $ppH->nama_2;	
				$data['nama_npk3'] =  $ppH->nama_3;	
				$data['nama_npk4'] =  $ppH->nama_4;	
				$data['tahun_adj'] =  $ppH->tahun_adj;	
			}



			$data['detail'] = $this->accounting_model->get_detail_jurnal_memorial($datax);
			if ($data['detail']){
				$data['countDetail'] =count($data['detail'] );	
			}
			$data['view'] = "accounting/form_jurnal_adj_audit.php";
			$data['sideMenu'] = "menu/menuAccounting.php";

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function posting_adj_audit(){

		// write by: Aditya Nugraha
		$data['kode_pt'] = $this->uri->segment(3);
		$data['no_jurnal'] = str_replace('_','/',$this->uri->segment(4));
		$data['jenis'] ='JA';
		
		$ppHd = $this->accounting_model->list_jurnal_memorial($data);
		foreach ($ppHd as $ppH){
			$datax['kode_pt'] = $ppH->kode_pt;
			$datax['bulan'] = $ppH->bulan;
			$datax['tahun'] = $ppH->tahun;			
			$datax['no_jurnal'] =  $ppH->no_jurnal;
			$datax['jenis_jm'] = 'JA';
		}
		
		// posting jurnal audit & clossing 
		$this->accounting_model->posting_jm($datax,'');
		$clossing_tahunan['kode_pt'] = $data['kode_pt'];
		$clossing_tahunan['tahun'] = $datax['tahun'];
		$clossing_tahunan['bulan'] = $datax['bulan'];
		$clossing_tahunan['bulan_berikutnya'] = '01';
		$clossing_tahunan['tahun_berikutnya'] = (int)$datax['tahun'] + 1;
		$clossing_tahunan['type'] = 'audit';
		$sql = $this->accounting_model->proses_tutup_buku_tahunan($clossing_tahunan);
		// // end posting jurnal audit & clossing 
		// //echo "posting ".$ppH->bulan.$ppH->tahun."<br>clossing tahunan<br>";

		//inisialisasi
		$data['site']= $data['kode_pt'];
        $periode = $this->accounting_model->get_periode_akuntansi($data);
        $tahun_periode= $periode[0]->tahun;
        $bulan_periode = $periode[0]->bulan;
        $tahun_awal = intval($datax['tahun']) + 1;
        $tahun_akhir = intval($tahun_periode); 
  		// end inisialisasi

        // looping insert perkiraan & clossing sampai periode akuntansi 
        for ($i=$tahun_awal; $i <= $tahun_akhir ; $i++) {
        	if($i == $tahun_akhir){
        		$n_bulan = floatval($bulan_periode);
        	}else{
        		$n_bulan='12';
        	} 
        	for ($j=1; $j <= $n_bulan  ; $j++) { 
        		if($j < 10){
        			$bulan_insert = '0'.$j;
        		}else{
        			$bulan_insert = $j;
        		}
        		$tahun_insert = $i;

        		        		
        		// echo "insert perkiraan ".$j.$i."<br>";
        		if($i !=$tahun_akhir || $j!=$n_bulan){
        			//cek apakah akhir tahun atau bukan
        			if($j == '12'){
        				$clossing_tahunan['kode_pt'] = $data['kode_pt'];
						$clossing_tahunan['tahun'] = $tahun_insert;
						$clossing_tahunan['bulan'] = $bulan_insert;
						$clossing_tahunan['bulan_berikutnya'] = '01';
						$clossing_tahunan['tahun_berikutnya'] = (int)$tahun_insert + 1;
						$clossing_tahunan['type'] = 'audit';
						$sql = $this->accounting_model->proses_tutup_buku_tahunan($clossing_tahunan);
	        			//echo "clossing tahunan<br>";
	        		}else{
	        			// clossing bulanan
	        			$clossing_bulanan['site']   = $data['kode_pt'];
						$clossing_bulanan['tahun']  = $tahun_insert;
						$clossing_bulanan['bulan']  = $bulan_insert;
						$clossing_bulanan['lokasi'] = '101';	
						$clossing_bulanan['type'] = 'audit';
						$result = $this->accounting_model->model_proses_tutup_buku_bulanan($clossing_bulanan);
	        			// end clossing bulanan
	        			//echo "clossing bulanan<br>";
	        		}
        		
        		}
        	}
        }
        // end looping insert perkiraan & clossing sampai periode akuntansi 	

			redirect('accounting/jurnal_adj_audit');


	}

	public function transfer_dana(){
		if($this->session->userdata('logged_in','npk')){
			$batas=10;//items per page	
			$ispage = $this->uri->segment(3);	
			
			if (empty($_POST['filter'])){
				$data['search'] = strtoupper($this->uri->segment(4));
			}else{
				$data['search'] = strtoupper($this->input->post('filter'));
			}	
			
			$filter = 'or';
			if($ispage != ""){
		        $data['page'] = $ispage;
				$start = ($ispage-1)*$batas;
			}
			else {
				$data['page'] = 1;
				$start = 0;
			}

			$data['jenis'] = 'JM';
			$data['results'] = $this->accounting_model->list_transfer_dana($data,$batas,$start,$filter);
			$data['count'] = $this->accounting_model->list_transfer_dana($data,null,null,$filter);
			$jmldata = count($data['count']);

			$data['view'] = "accounting/transfer_dana.php";
			$data['sideMenu'] = "menu/menuAccounting.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}	
	}

	public function form_transfer_dana(){
		if($this->session->userdata('logged_in','npk')){
			$data['view'] = "accounting/form_transfer_dana.php";
			$data['sideMenu'] = "menu/menuAccounting.php";
			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}


	public function get_last_transfer_dana(){
		if($this->session->userdata('logged_in','npk')){
			$data['kode_pt'] = $this->input->post('kode_pt');

			$data = $this->accounting_model->get_last_transfer_dana($data);
			$output=array('data'=>$data);
			echo json_encode($output);
		}else{
			$this->load->view('index');
		}
	}

	public function proses_transfer_dana(){

		$method = $this->input->post('method');
		$data['kode_pt'] = trim($this->input->post('kode_pt'));
		$data['lokasi'] = $this->input->post('lokasi');
		$data['no_transaksi'] = trim($this->input->post('no_transaksi'));
		$data['tgl_transaksi'] = $this->input->post('tgl_transaksi');
		$data['kode_perkiraan_pengeluaran'] = $this->input->post('kode_perkiraan_pengeluaran');
		$data['kode_perkiraan_penerima'] = $this->input->post('kode_perkiraan_penerima');
		$data['keterangan_pengeluaran'] = $this->input->post('keterangan_pengeluaran');
		$data['kode_pt_penerima'] = $this->input->post('kode_pt_penerima');
		$data['keterangan_penerimaan'] = $this->input->post('keterangan_penerimaan');
		$data['total'] = $this->tool_model->getAmount($this->input->post('total'));

		$data['kode_perkiraan'] = $this->input->post('kode_perkiraan');
		$data['kode_aktivitas'] = $this->input->post('kode_aktivitas');
		$data['status'] = $this->input->post('status');
		$data['debit'] = $this->input->post('debit');
		$data['kredit'] = $this->input->post('kredit');
		$data['kode_npk1'] = $this->input->post('kode_npk1');
		$data['kode_npk2'] = $this->input->post('kode_npk2');
		$data['kode_npk3'] = $this->input->post('kode_npk3');
		$data['kode_npk4'] = $this->input->post('kode_npk4');

		$cek_approval = $this->tool_model->cek_approval($data['no_transaksi']);
		if($cek_approval){
			if($method == 'insert:all'){
				$result = $this->accounting_model->model_proses_transfer_dana($data);
			}else if($method == 'update'){
				$result = $this->accounting_model->model_update_transfer_dana($data);		
			}else if($method == 'delete'){
				$result = $this->accounting_model->model_delete_transfer_dana($data);
			}else{
				$result = "";
			}

			if ($result){
				$output=array('output'=>'true');	
			}else{
				$output=array('output'=>'fail');
			}	
		}else{
			$output=array('output'=>'approved');
		}
 			
	
		echo json_encode($output);
	}

	public function editFormTransferDana(){
		$datax['kode_pt'] = $this->uri->segment(3);
		$datax['site'] = $this->uri->segment(3);
		$datax['no_transaksi'] = str_replace('_','/',$this->uri->segment(4));
		if($this->session->userdata('logged_in','npk')){			
			$data['site'] = $this->accounting_model->getSiteFullName($datax['kode_pt']);

			$ppHd = $this->accounting_model->list_transfer_dana($datax);
			foreach ($ppHd as $row){
				 $data['site2'] = $this->accounting_model->getSiteFullName($row->kode_pt_penerima);
				 $data['lokasi'] 						= $row->lokasi;
				 $data['kode_pt']				 		= $row->kode_pt;
				 $data['kode_pt_penerima']				= $row->kode_pt_penerima;
				 $data['no_transaksi'] 					= $row->no_transaksi;
				 $data['tgl_transaksi'] 				= $row->tgl_transaksi;
				 $data['keterangan_pengeluaran']		= $row->keterangan_pengeluaran;
				 $data['keterangan_penerimaan']			= $row->keterangan_penerimaan;
				 $data['total']							= $row->total;
				 $data['kode_perkiraan_pengeluaran_a']	= $row->kode_perkiraan_pengeluaran_a;
				 $data['kode_aktivitas_pengeluaran_a']	= $row->kode_aktivitas_pengeluaran_a;
				 $data['status_pengeluaran_a']			= $row->status_pengeluaran_a;
				 $data['debit_pengeluaran_a']			= $row->debit_pengeluaran_a;
				 $data['kredit_pengeluaran_a']			= $row->kredit_pengeluaran_a;
				 $data['kode_perkiraan_pengeluaran_b']	= $row->kode_perkiraan_pengeluaran_b;
				 $data['kode_aktivitas_pengeluaran_b']	= $row->kode_aktivitas_pengeluaran_b;
				 $data['status_pengeluaran_b']			= $row->status_pengeluaran_b;
				 $data['debit_pengeluaran_b']			= $row->debit_pengeluaran_b;
				 $data['kredit_pengeluaran_b']			= $row->kredit_pengeluaran_b;
				 $data['kode_perkiraan_penerimaan_a']	= $row->kode_perkiraan_penerimaan_a;
				 $data['kode_aktivitas_penerimaan_a']	= $row->kode_aktivitas_penerimaan_a;
				 $data['status_penerimaan_a']			= $row->status_penerimaan_a;
				 $data['debit_penerimaan_a']			= $row->debit_penerimaan_a;
				 $data['kredit_penerimaan_a']			= $row->kredit_penerimaan_a;
				 $data['kode_perkiraan_penerimaan_b']	= $row->kode_perkiraan_penerimaan_b;
				 $data['kode_aktivitas_penerimaan_b']	= $row->kode_aktivitas_penerimaan_b;
				 $data['status_penerimaan_b']			= $row->status_penerimaan_b;
				 $data['debit_penerimaan_b']			= $row->debit_penerimaan_b;
				 $data['kredit_penerimaan_b']			= $row->kredit_penerimaan_b;
				 $data['nama_perkiraan_pengeluaran_a']	= $row->nama_perkiraan_pengeluaran_a;
				 $data['nama_perkiraan_pengeluaran_b']	= $row->nama_perkiraan_pengeluaran_b;
				 $data['nama_perkiraan_penerimaan_a']	= $row->nama_perkiraan_penerimaan_a;
				 $data['nama_perkiraan_penerimaan_b']	= $row->nama_perkiraan_penerimaan_b;
				 $data['bank_penerima']					= $row->bank_penerima;
				 $data['bank_pengeluaran']				= $row->bank_pengeluaran;
				 $data['nama_bank_pengeluaran']			= $row->nama_bank_pengeluaran;
				 $data['nama_bank_penerima']			= $row->nama_bank_penerima;
				 $data['h_flag']						= trim($row->flag);
				 $data['kode_npk1']						= $row->kode_npk1;
				 $data['kode_npk2']						= $row->kode_npk2;
				 $data['kode_npk3']						= $row->kode_npk3;
				 $data['kode_npk4']						= $row->kode_npk4;	
				 $data['nama_npk1']						= $row->nama_1;
				 $data['nama_npk2']						= $row->nama_2;
				 $data['nama_npk3']						= $row->nama_3;
				 $data['nama_npk4']						= $row->nama_4;	
				 //$data['terbilang']						= $this->tool_model->terbilang($row->total);			 
			}

			$data['view'] = "accounting/form_transfer_dana.php";
			$data['sideMenu'] = "menu/menuAccounting.php";

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function cetak_transfer_dana(){
		$this->load->library('fpdf');
		if(empty($_GET)){
			$data['no_transaksi'] = $this->input->post('no_transaksi');
			$data['no_referensi'] = $this->input->post('no_transaksi');
		}else{
			$data['no_transaksi'] = $this->input->get('no_transaksi');
			$data['no_referensi'] = $this->input->get('no_transaksi');
		}
		$data['firstlevel'] = $this->laporan_accounting_model->transfer_dana($data);

		$data['firstlevelJM'] = $this->laporan_accounting_model->firstlevelJM($data);
		$data['secondlevelJM'] = $this->laporan_accounting_model->secondLevelJM($data);
		$this->load->view('accounting/laporan/act_trans8',$data);
	}

	public function advance(){
		if($this->session->userdata('logged_in','npk')){
			$batas=10;//items per page	
			$ispage = $this->uri->segment(3);	
			
			if (empty($_POST['filter'])){
				$data['search'] = strtoupper($this->uri->segment(4));
			}else{
				$data['search'] = strtoupper($this->input->post('filter'));
			}	

			$filter = 'or';
			if($ispage != ""){
		        $data['page'] = $ispage;
				$start = ($ispage-1)*$batas;
			}
			else {
				$data['page'] = 1;
				$start = 0;
			}

			$data['results'] = $this->accounting_model->list_advance($data,$batas,$start,$filter);
			$data['count'] = $this->accounting_model->list_advance($data,null,null,$filter);
			$jmldata = count($data['count']);

			$data['view'] = "accounting/advance.php";
			$data['sideMenu'] = "menu/menuAccounting.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}


	public function form_advance(){
		if($this->session->userdata('logged_in','npk')){
			$data['view'] = "accounting/form_advance.php";
			$data['sideMenu'] = "menu/menuAccounting.php";
			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function get_last_advance(){
      $param['kode_pt'] = $this->input->post('kode_pt');
      $data = $this->accounting_model->model_last_advance($param);
      $output=array('data'=>$data);
      echo json_encode($output);
    }

    public function proses_advance(){
		$method = $this->input->post('method');	
		$data['site'] 		   = $this->input->post('kode_pt');
		$data['tgl_transaksi'] = $this->input->post('tgl_transaksi');
		$data['no_transaksi']  = $this->input->post('no_transaksi');
		$data['keterangan']    = $this->input->post('keterangan');
		$data['npk_pemohon']   = $this->input->post('npk_pemohon');
		$data['total']         = $this->tool_model->getAmount($this->input->post('total'));
		$data['no_npk1']       = $this->input->post('npk_setuju1');
		$data['npk_pembuat']   = $this->input->post('npk_pembuat');
		$data['lokasi']        = $this->input->post('optionLokasi');

		$status='';
		$cek_approval = $this->tool_model->cek_approval($data['no_transaksi']);
	
		//cek approval
		if($cek_approval){
			if($method == 'insert:all'){
				$result = $this->accounting_model->model_proses_advance($data,$status);
			}else if($method == 'update'){
				$result = $this->accounting_model->model_update_advance($data,$status);		
			}else if($method == 'delete'){
				$result = $this->accounting_model->model_delete_advance($data,$status);
			}else{
				$result = "";
			}
			
			if ($result){
				$output=array('output'=>'true');	
			}else{
				$output=array('output'=>'fail');
			}

		}else{
			$output=array('output'=>'approved');
		}
		echo json_encode($output);
	}

	public function edit_advance(){
			$data['kode_pt'] = $this->uri->segment(3);
			$data['no_transaksi'] = str_replace('_','/',$this->uri->segment(4));
			$data['site_id'] = $data['kode_pt'];
			$data['site'] = $this->accounting_model->getSiteFullName($data['site_id']);
			$site_fullname = $this->accounting_model->model_list_accounting_pt_name($data);
			$data['site_fullname'] = "";
			foreach ($site_fullname as $fullname_site){
				$data['site_fullname'] = $fullname_site->nama_pt;
			}
			$trans_advance = $this->accounting_model->model_trans_advance($data);
			foreach ($trans_advance as $row){
				$dt = new DateTime($row->tgl_transaksi);
				$data['tgl_transaksi'] = $dt->format('d/m/Y');
				$data['keterangan']    = $row->keterangan;
				$data['npk_pemohon']   = $row->npk_pemohon;
				$data['nama_pemohon']  = $row->nama_pemohon;
				$data['total']         = $row->total;
				$data['terbilang']     = '( '.ucwords(trim($this->tool_model->to_text($row->total))).' Rupiah )';
				$data['npk_setuju1']   = $row->npk_setuju1;
				$data['nama_setuju1']  = $row->nama_setuju1;
				$data['npk_pembuat']   = $row->id_posting;
				$data['nama_pembuat']  = $row->nama_pembuat;
				$data['h_flag']        = $row->flag;
				$data['lokasi']		   = $row->lokasi;

			}

			$data['view'] = "accounting/form_advance.php";
			$data['sideMenu'] = "menu/menuAccounting.php";
			$this->load->view('mainmenu',$data);
	}

	public function cetak_advance() {
    	if(empty($_POST)){
    		$data['site']   = $this->uri->segment(3);
    		$data['no_transaksi'] =  str_replace('_','/',$this->uri->segment(4));
    		$data['is_w'] = $this->input->get('pencarian');
    	}else{
    		$data['site']         = $this->input->post('kode_pt');
    		$data['no_transaksi'] = $this->input->post('no_transaksi');	
    	}

    	$data['site_fullname'] = $this->accounting_model->getSiteFullName($data['site']);
    	$data['judul']         = 'Pengajuan Advance';	
    	$data['result']        = $this->laporan_accounting_model->model_laporan_advance($data);

    	if ($data['result'] == false ) {
    		$this->load->library('fpdf');
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	} else {
			$this->load->library('fpdf');
    		$this->load->view('accounting/laporan/cetak_advance',$data);
    	}
	}

	public function deklarasi_advance(){
		if($this->session->userdata('logged_in','npk')){
			$batas=10;//items per page	
			$ispage = $this->uri->segment(3);	
			
			if (empty($_POST['filter'])){
				$data['search'] = strtoupper($this->uri->segment(4));
			}else{
				$data['search'] = strtoupper($this->input->post('filter'));
			}	

			$filter = 'or';
			if($ispage != ""){
		        $data['page'] = $ispage;
				$start = ($ispage-1)*$batas;
			}
			else {
				$data['page'] = 1;
				$start = 0;
			}

			$data['results'] = $this->accounting_model->list_deklarasi_advance($data,$batas,$start,$filter);
			$data['count'] = $this->accounting_model->list_deklarasi_advance($data,null,null,$filter);
			$jmldata = count($data['count']);

			$data['view'] = "accounting/deklarasi_advance.php";
			$data['sideMenu'] = "menu/menuAccounting.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}


	public function form_deklarasi_advance(){
		if($this->session->userdata('logged_in','npk')){
			$data['view'] = "accounting/form_deklarasi_advance.php";
			$data['sideMenu'] = "menu/menuAccounting.php";
			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function list_no_advance(){
		$param['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->accounting_model->no_advance_list($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_last_dk_advance(){
      $param['kode_pt'] = $this->input->post('kode_pt');
      $data = $this->accounting_model->model_last_dk_advance($param);
      $output=array('data'=>$data);
      echo json_encode($output);
    }

    public function proses_deklarasi_advance(){
		$method = $this->input->post('method');	
		$data['site'] 		   = $this->input->post('kode_pt');
		$data['no_advance']    = $this->input->post('no_advance');
		$data['tgl_transaksi'] = $this->input->post('tgl_transaksi');
		$data['no_transaksi']  = $this->input->post('no_transaksi');
		$data['keterangan']    = $this->input->post('keterangan');
		$data['total_deklarasi'] = $this->tool_model->getAmount($this->input->post('total_deklarasi'));
		$data['selisih']       = $this->tool_model->getAmount($this->input->post('selisih'));
		$data['no_npk1']       = $this->input->post('npk_setuju1');
		$data['npk_pembuat']   = $this->input->post('npk_pembuat');
		$data['lokasi']        = $this->input->post('optionLokasi');
		$data['total_advance'] = $this->tool_model->getAmount($this->input->post('total_advance'));

		$selisih = $data['total_advance']-$data['total_deklarasi'];


        if($selisih == 0) {
          $data['status_dk'] = 'PAS';
        } else if($selisih < 0) {
          $data['status_dk'] = 'MIN';
        } else if($selisih > 0) {
          $data['status_dk'] = 'PLUS';
        }

		$status='';
		$cek_approval = $this->tool_model->cek_approval($data['no_transaksi']);
	
		//cek approval
		if($cek_approval){
			if($method == 'insert:all'){
				$result = $this->accounting_model->model_proses_dk_advance($data,$status);
			}else if($method == 'update'){
				$result = $this->accounting_model->model_update_dk_advance($data,$status);		
			}else if($method == 'delete'){
				$result = $this->accounting_model->model_delete_dk_advance($data,$status);
			}else{
				$result = "";
			}
			
			if ($result){
				$output=array('output'=>'true');	
			}else{
				$output=array('output'=>'fail');
			}

		}else{
			$output=array('output'=>'approved');
		}
		echo json_encode($output);
	}

	public function edit_deklarasi_advance(){
			$data['kode_pt'] = $this->uri->segment(3);
			$data['no_transaksi'] = str_replace('_','/',$this->uri->segment(4));
			$data['site_id'] = $data['kode_pt'];
			$data['site'] = $this->accounting_model->getSiteFullName($data['site_id']);
			$site_fullname = $this->accounting_model->model_list_accounting_pt_name($data);
			$data['site_fullname'] = "";
			foreach ($site_fullname as $fullname_site){
				$data['site_fullname'] = $fullname_site->nama_pt;
			}
			$trans_dk_advance = $this->accounting_model->model_trans_dk_advance($data['kode_pt'],$data['no_transaksi']);
			foreach ($trans_dk_advance as $row){
				$data['no_advance']    = $row->no_advance;
				$data['ket_advance']   = $row->ket_advance;
				$data['npk_pemohon']   = $row->npk_pemohon;
				$data['nama_pemohon']  = $row->nama_pemohon;
				$data['total_advance'] = $row->total_advance;
				$dt = new DateTime($row->tgl_transaksi);
				$data['tgl_transaksi']   = $dt->format('d/m/Y');
				$data['keterangan']      = $row->keterangan;
				$data['total_deklarasi'] = $row->total_deklarasi;
				$data['selisih']         = $row->selisih;
				$data['terbilang']       = '( '.ucwords(trim($this->tool_model->to_text($row->selisih))).' Rupiah )';
				$data['npk_setuju1']     = $row->npk_setuju1;
				$data['nama_setuju1']    = $row->nama_setuju1;
				$data['npk_pembuat']     = $row->id_posting;
				$data['nama_pembuat']    = $row->nama_pembuat;
				$data['h_flag']          = $row->flag;
				$data['lokasi']		     = $row->lokasi;
			}

			$data['view'] = "accounting/form_deklarasi_advance.php";
			$data['sideMenu'] = "menu/menuAccounting.php";
			$this->load->view('mainmenu',$data);
	}

	public function cetak_deklarasi_advance() {
    	if(empty($_POST)){
    		$data['site']   = $this->uri->segment(3);
    		$data['no_transaksi'] =  str_replace('_','/',$this->uri->segment(4));
    		$data['is_w'] = $this->input->get('pencarian');
    	}else{
    		$data['site']         = $this->input->post('kode_pt');
    		$data['no_transaksi'] = $this->input->post('no_transaksi');	
    	}

    	$data['site_fullname'] = $this->accounting_model->getSiteFullName($data['site']);
    	$data['judul']         = 'Deklarasi Advance';	
    	$data['result']        = $this->laporan_accounting_model->model_laporan_dk_advance($data);

    	if ($data['result'] == false ) {
    		$this->load->library('fpdf');
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	} else {
			$this->load->library('fpdf');
    		$this->load->view('accounting/laporan/cetak_deklarasi_advance',$data);
    	}
	}
	public function get_list_adv_open(){
		$data['kode_pt']=$this->uri->segment(3);
		$data = $this->accounting_model->list_adv_for_pp($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	public function setup_kode_pp(){
		$data['view'] = "accounting/setup_kode_pp.php";
		$data['sideMenu'] = "menu/menuAccounting.php";
		$this->load->view('mainmenu',$data);
	}


	public function proses_setup_kode_pp(){
		$param['kode_pt']             = $this->input->post('kode_pt');
		$param['modul']               = $this->input->post('modul');
		$param['kodeperkiraan']       = $this->input->post('kodeperkiraan');
		$param['kodeperkiraan_hiden'] = $this->input->post('kodeperkiraan_hiden');
		$method                       = $this->input->post('method');
		
		if ($method == 'insert:all') {
			$result = $this->accounting_model->model_proses_setup_pp($param);
		}else if($method == 'insert:row'){
			$result = $this->accounting_model->model_proses_setup_pp($param);
		}else if($method == 'update'){
			$result = $this->accounting_model->model_update_setup_pp($param);
		}else if($method == 'hapus'){
			$result = $this->accounting_model->model_hapus_setup_pp($param);
		}else{
			$result = "";
		}

		if ($result){
			$output=array('output'=>'true');	
		} else {
			
			$output=array('output'=>'false');
			
		}	
		echo json_encode($output);
	}

	public function get_setup_kode_pp(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['modul'] = $this->input->post('modul');
		$data = $this->accounting_model->model_get_setup_pp($data);
		$output = array('data'=>$data);
		echo json_encode($output);
	}

	public function get_list_dekadv_open(){
		$data['kode_pt']=$this->uri->segment(3);
		$status = $this->uri->segment(5);

		if($status == 'undefined') {
			$data['status'] = 'PAS';
		} else {
			if($status == '1') {
				$data['status'] = 'PLUS';
			} else {
				$data['status'] = 'MIN';
			}
		}

		$data = $this->accounting_model->list_dekadv_for_pp($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_deklarasi_adv_detail(){
		$data['no_transaksi']  = $this->input->post('no_transaksi');
		$data['sts'] = $this->input->post('sts');
		$data = $this->accounting_model->get_deklarasi_adv_detail_pp($data);

		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function copy_kode_perkiraan(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['modul'] = $this->input->post('modul');
		$data = $this->accounting_model->model_copy_kode_perkiraan($data);

		$output=array('data'=>$data);
		echo json_encode($output);
	}


	public function report_advance(){
		$data['view'] = "accounting/report_advance.php";
		$data['sideMenu'] = "menu/menuAccounting.php";

		$this->load->view('mainmenu',$data);
	}

	public function list_advance(){
		$param['kode_pt'] = $this->input->post('kode_pt');
		$param['kode_npk1'] = $this->input->post('kode_npk1');
		$param['periode1'] = $this->input->post('periode1');
		$param['periode2'] = $this->input->post('periode2');
		$data = $this->accounting_model->list_no_pengajuan($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function list_dk_advance(){
		$param['kode_pt'] = $this->input->post('kode_pt');
		$param['kode_npk1'] = $this->input->post('kode_npk1');
		$param['periode1'] = $this->input->post('periode_dk1');
		$param['periode2'] = $this->input->post('periode_dk2');
		$param['kode_transaksi'] = $this->input->post('kode_transaksi');
		$data = $this->accounting_model->list_no_deklarasi($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function cetak_laporan_advance(){
    	$this->load->library('fpdf');
    	$param['kode_pt'] = $this->input->post('kode_pt');
		$param['kode_npk1'] = $this->input->post('kode_npk1');
		$param['periode1'] = $this->input->post('periode_dk1');
		$param['periode2'] = $this->input->post('periode_dk2');
		$param['kode_transaksi'] = $this->input->post('kode_transaksi');

		$data['result'] = $this->accounting_model->report_advance($param);
		$data['title'] = 'Laporan Transaksi Advance';
    	
    	if ($data['result'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	} else {
    		$this->load->view('accounting/laporan/laporan_advancePDF',$data);
    	}
    }

	public function pinjaman_solar(){
		$data['view'] = "accounting/trans_pinjaman_solar.php";
		$data['sideMenu'] = "menu/menuAccounting.php";
		$this->load->view('mainmenu',$data);
	}
	public function detail_pinjaman_solar(){
		$batas=10;//items per page

		$ispage = $this->uri->segment(3);	
		$date = $this->uri->segment(4);
		$status = $this->uri->segment(5);		

		$filter['date'] = $this->input->post('input-date');
		/*baru */
		if (empty($_POST['filter'])){
			$filter['search'] = strtoupper($this->uri->segment(4));
		}else{
			$filter['search'] = strtoupper($this->input->post('filter'));	
		}
	
		$data['search'] = $filter['search']; 
		/*end */

		if($ispage != ""){
	        $data['page'] = $ispage;
			$start = ($ispage-1)*$batas;
		}
		else {
			$data['page'] = 1;
			$start = 0;
		}

		
		$jmldata=$this->accounting_model->record_count_list_solar($filter);
		$data['result'] = $this->accounting_model->fetch_data_list_solar($batas,$start,$filter);

		$data['view'] = "accounting/detail_pinjaman_solar.php";
		$data['sideMenu'] = "menu/menuAccounting.php";
		$data['jmlhalaman']=ceil($jmldata/$batas);
		$this->load->view('mainmenu',$data);
	}
	public function detail_realisasi_solar(){
		$batas=10;//items per page

		$ispage = $this->uri->segment(3);	
		$date = $this->uri->segment(4);
		$status = $this->uri->segment(5);		

		$filter['date'] = $this->input->post('input-date');
		/*baru */
		if (empty($_POST['filter'])){
			$filter['search'] = strtoupper($this->uri->segment(4));
		}else{
			$filter['search'] = strtoupper($this->input->post('filter'));	
		}
	
		$data['search'] = $filter['search']; 
		/*end */

		if($ispage != ""){
	        $data['page'] = $ispage;
			$start = ($ispage-1)*$batas;
		}
		else {
			$data['page'] = 1;
			$start = 0;
		}

		
		$jmldata=$this->accounting_model->record_count_list_realisasi_solar($filter);
		$data['result'] = $this->accounting_model->fetch_data_list_realisasi_solar($batas,$start,$filter);

		$data['view'] = "accounting/detail_realisasi_solar.php";
		$data['sideMenu'] = "menu/menuAccounting.php";
		$data['jmlhalaman']=ceil($jmldata/$batas);
		$this->load->view('mainmenu',$data);
	}
	public function get_last_noreg(){

		$param['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->accounting_model->model_last_noreg($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	public function get_last_rs(){

		$param['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->accounting_model->model_last_rs($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	public function get_list_kontraktor(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->accounting_model->model_get_list_kontraktor($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_list_barcode(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->accounting_model->model_get_list_barcode($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	public function proses_pinjaman_solar(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['noreg'] = $this->input->post('nomer-id');
		$data['tgl'] = $this->input->post('input-date');
		$data['kontraktor'] = $this->input->post('id_kontraktor');
		$data['barcode'] = $this->input->post('id_barcode');
		$data['ket'] = $this->input->post('ket');
		$data['jenis'] = $this->input->post('optpengembalian');
		$data['qty'] = $this->tool_model->getAmount($this->input->post('qty'));
		$data['harga'] = $this->tool_model->getAmount($this->input->post('harga'));
		$data['total'] = $this->tool_model->getAmount($this->input->post('total'));
		$method  = $this->input->post('method');

		$data['kode_npk5']    = $this->input->post('kode_npk5');
		$data['kode_npk4']    = $this->input->post('kode_npk4');
		$data['kode_npk3']    = $this->input->post('kode_npk3');
		$data['kode_npk2']    = $this->input->post('kode_npk2');
		$data['kode_npk1']    = $this->input->post('kode_npk1');

		$cek_approval = $this->tool_model->cek_approval($data['noreg']);
		if($cek_approval){
			if($method == 'insert:all'){
				$result = $this->accounting_model->model_proses_solar($data);
			}else if($method == 'update'){
				$result = $this->accounting_model->model_update_solar($data);		
			}else if($method == 'hapus'){
				$result = $this->accounting_model->model_hapus_solar($data);
			}else if($method == 'delete'){
				$result = $this->accounting_model->model_delete_solar($data);
			}else{
				$result = "";
			}
			
			if ($result){
				$output=array('output'=>'true');	
			}else{
				$output=array('output'=>'fail');
			}
		}else{
			$output=array('output'=>'approved');
		}
		echo json_encode($output);
	}
public function edit_pinjaman_solar(){

		$data['site_id'] = $this->uri->segment(3);
		$data['noreg']   = str_replace('_','/',$this->uri->segment(4));
		$data['kode_pt'] = $data['site_id'];
		$data['site']    = $this->accounting_model->getSiteFullName($data['site_id']);
		$slr             = $this->accounting_model->get_edit_solar($data);

    foreach ($slr as $solar) {

		$data['flag']            = $solar->flag;
		$data['keterangan']      = $solar->keterangan;
		$data['tgl_trx']         = $solar->tgl_trx;
		$data['id_kontraktor']   = $solar->kd_kontraktor;
		$data['id_barcode']      = $solar->barcode;
		$data['nama_kontraktor'] = $solar->nama_kontraktor;
		$data['nama_barang']     = $solar->nama_barang;
		$data['lokasi']          = $solar->pengembalian;
		$data['qty']             = $solar->qty;
		$data['harga']           = $solar->harga;
		$data['total']           = $solar->total;

		
		$data['kode_npk1']     = $solar->kode_npk1;
		$data['nama_npk1']     = $solar->npk1;
		$data['kode_npk2']     = $solar->kode_npk2;
		$data['nama_npk2']     = $solar->npk2;
		$data['kode_npk3']     = $solar->kode_npk3;
		$data['nama_npk3']     = $solar->npk3;
		$data['kode_npk4']     = $solar->kode_npk4;
		$data['nama_npk4']     = $solar->npk4;
		$data['kode_npk5']     = $solar->kode_npk5;
		$data['nama_npk5']     = $solar->npk5;

    }

    $data['view'] = "accounting/trans_pinjaman_solar.php";
    $data['sideMenu'] = "menu/menuAccounting.php";
    $this->load->view('mainmenu',$data);
  }
  public function edit_realisasi_solar(){

		$data['site_id'] = $this->uri->segment(3);
		$data['noreg']   = str_replace('_','/',$this->uri->segment(4));
		$data['kode_pt'] = $data['site_id'];
		$data['site']    = $this->accounting_model->getSiteFullName($data['site_id']);
		$slr             = $this->accounting_model->get_edit_realisasi_solar($data);

    foreach ($slr as $real_solar) {

		$data['flag']            = $real_solar->flag;
		$data['keterangan']      = $real_solar->keterangan;
		$data['tgl_trx']         = $real_solar->tgl_trx;
		$data['id_kontraktor']   = $real_solar->kontraktor;
		$data['no_bahp']         = $real_solar->bapp;
		$data['nama_kontraktor'] = $real_solar->nama_kontraktor;
		$data['detail_bahp']     = $real_solar->lokasi_pekerjaan;
		
		$data['tot_bahp']         = $real_solar->tot_bahp;
		$data['pot_solar']        = $real_solar->pot_solar;
		$data['total']            = $real_solar->total;

		
		$data['kode_npk1']     = $real_solar->kode_npk1;
		$data['nama_npk1']     = $real_solar->npk1;
		$data['kode_npk2']     = $real_solar->kode_npk2;
		$data['nama_npk2']     = $real_solar->npk2;
		$data['kode_npk3']     = $real_solar->kode_npk3;
		$data['nama_npk3']     = $real_solar->npk3;
    }

    $data['view'] = "accounting/trans_realisasi_solar.php";
    $data['sideMenu'] = "menu/menuAccounting.php";
    $this->load->view('mainmenu',$data);
  }
  public function cetak_pinjaman_solar(){
    	$modul = '';
    	$this->load->library('fpdf');
    	if(empty($_POST)){
    		$data['site'] = $this->uri->segment(3);
    		$data['noreg'] =  str_replace('_','/',$this->uri->segment(4));
    	}else{
    		$data['site'] = $this->input->post('kode_pt');
    		$data['noreg'] =  $this->input->post('nomer-id');	
    		//$modul =  $this->input->post('modul');	
    	}

    	$data['lokasi'] = $this->input->post('optionLokasi');
    	
    	$data['first_level'] = $this->laporan_accounting_model->model_laporan_pinjaman_solar($data);
    	
    	
    	$this->load->view('accounting/laporan/cetak_solar',$data);
    }
    public function cetak_realisasi_solar(){
    	$modul = '';
    	$this->load->library('fpdf');
    	if(empty($_POST)){
    		$data['site'] = $this->uri->segment(3);
    		$data['noreg'] =  str_replace('_','/',$this->uri->segment(4));
    	}else{
    		$data['site'] = $this->input->post('kode_pt');
    		$data['noreg'] =  $this->input->post('nomer-id');	
    		//$modul =  $this->input->post('modul');	
    	}

    	$data['lokasi'] = $this->input->post('optionLokasi');
    	
    	$data['first_level'] = $this->laporan_accounting_model->model_laporan_realisasi_solar($data);
    	
    	
    	$this->load->view('accounting/laporan/cetak_realisasi_solar',$data);
    }
   public function cek_solar(){
   		$data['kode_pt'] = $this->input->post('kode_pt');
   		$data['kd_kontraktor'] = $this->input->post('kd_kontraktor');

		$data = $this->accounting_model->model_cek_solar($data);
		$output = array('data'=>$data); 
		echo json_encode($output);		
   }
   public function report_solar(){
	$data['view'] = "accounting/laporan/report_solar.php";
	$data['sideMenu'] = "menu/menuAccounting.php";
    $this->load->view('mainmenu',$data);
	}

	public function reporting_pinjaman_solar(){
		$this->load->library('fpdf');
		$data['kode_pt']     = $this->input->post('site-id');
		$data['kontraktor']  = $this->input->post('kd_kontraktor');
		
		$data['firstlevel']  = $this->laporan_accounting_model->model_report_solar_heading($data);
		$data['secondlevel'] = $this->laporan_accounting_model->model_report_solar_detail($data);

		if($data['firstlevel'] == false){
			$this->load->view('global/laporan/laporan_kosongPDF',$data);
		}else
		{
			$this->load->view('accounting/laporan/laporan_pinjaman_solar',$data);
		}
	}
	public function realisasi_pinjaman_solar(){
		$data['view'] = "accounting/trans_realisasi_solar.php";
		$data['sideMenu'] = "menu/menuAccounting.php";
		$this->load->view('mainmenu',$data);
	}


	public function get_bahp(){
		$data['kontraktor'] = $this->input->post('id_kontraktor');
		$data['kode_pt'] = $this->input->post('kode_pt');

		$data = $this->accounting_model->model_get_list_bahp($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	public function proses_realisasi_solar(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['noreg'] = $this->input->post('nomer-id');
		$data['tgl'] = $this->input->post('input-date');
		$data['kontraktor'] = $this->input->post('id_kontraktor');
		$data['no_bahp'] = $this->input->post('no_bahp');
		$data['ket'] = $this->input->post('ket');
		$data['tot_bahp'] = $this->tool_model->getAmount($this->input->post('tot_bahp'));
		$data['pot_solar'] = $this->tool_model->getAmount($this->input->post('pot_solar'));
		$data['total'] = $this->tool_model->getAmount($this->input->post('total'));
		$method  = $this->input->post('method');

		$data['kode_npk3']    = $this->input->post('kode_npk3');
		$data['kode_npk2']    = $this->input->post('kode_npk2');
		$data['kode_npk1']    = $this->input->post('kode_npk1');

		$cek_approval = $this->tool_model->cek_approval($data['noreg']);
		if($cek_approval){
			if($method == 'insert:all'){
				$result = $this->accounting_model->model_realisasi_solar($data);
			}else if($method == 'update'){
				$result = $this->accounting_model->model_update_realisasi_solar($data);		
			}else if($method == 'delete'){
				$result = $this->accounting_model->model_delete_realisasi_solar($data);
			}else{
				$result = "";
			}
			
			if ($result){
				$output=array('output'=>'true');	
			}else{
				$output=array('output'=>'fail');
			}
		}else{
			$output=array('output'=>'approved');
		}
		echo json_encode($output);
	}

	
}