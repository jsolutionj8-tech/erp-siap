<?php

session_start(); //we need to start session in order to access it through CI

Class Setup extends CI_Controller {
	public function __construct() {
		parent::__construct();

		// Load database
		$this->load->model('user');
		$this->load->model('employee');
		$this->load->model('accounting_model');
		$this->load->model('tool_model');
		$this->load->model('accounting_model');
		$this->load->model('role');
		$this->load->library('pagination');
		date_default_timezone_set('Asia/Jakarta');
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
		$var['option']="3";
		$var['admin_full'] = 'true'; // penetapan hak PT: admin perlu daftar lengkap
		$data = array(
				'view' =>'setup/viewRegistration.php',
				'employee' =>$employee,
				'sideMenu'=>'menu/menuHome.php',
				'site'=>$this->accounting_model->fetch_site_data($var),
				'modul'=>$this->user->list_modul()
		);
		$this->load->view('mainmenu',$data);
	}

	public function detail_user() {
		$jmldata=$this->user->record_count();
		$jmldata = $jmldata;
		

		$batas=10;//items per page	
		$filter = strtoupper($this->input->post('filter'));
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
		$results =  $this->user->fetch_data($batas,$start,$filter);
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
		$var['option']="3";
		$var['admin_full'] = 'true'; // penetapan hak PT: admin perlu daftar lengkap
		if($user != false){
			foreach($user as $bom){
				$emp_id = $bom->npk;
			}

			
			$empdat = $this->employee->read_employee_information_byid($emp_id);
			$hak_akses = $this->role->read_akses_information($id);
			$hak_akses_pt = $this->role->read_akses_pt($id);
			$akses_pt = array();
			foreach ($hak_akses_pt as $row){
				array_push($akses_pt,$row->kode_pt);
			}

			$data = array(
				'view' =>'setup/viewRegistration.php',
				'employee' =>$employee,
				'akses' => $hak_akses,
				'akses_pt' => $akses_pt,
				'sideMenu'=>'menu/menuHome.php',
				'user' => $user,
				'empdat' => $empdat,
				'site'=>$this->accounting_model->fetch_site_data($var),
				'modul'=>$this->user->list_modul()
			);
		}else{
			$data = array(
				'view' =>'setup/viewRegistration.php',
				'employee' =>$employee,
				'sideMenu'=>'menu/menuHome.php',
				'site'=>$this->accounting_model->fetch_site_data($var),
				'modul'=>$this->user->list_modul()

			);
		}		
		$this->load->view('mainmenu',$data);
	}

	public function detail_info_personal() {
		$employee = array();
		$user = array();

		$id = $this->uri->segment(3);

		$result = $this->employee->read_employee_information();
		$user = $this->user->read_user_information_byid($id);

		if($result != false){
			$employee = $result;
		}	
		$var['option']="3";
		$var['admin_full'] = 'true'; // penetapan hak PT: admin perlu daftar lengkap
		if($user != false){
			foreach($user as $bom){
				$emp_id = $bom->npk;
			}

			
			$empdat = $this->employee->read_employee_information_byid($emp_id);
			$hak_akses = $this->role->read_akses_information($id);
			$hak_akses_pt = $this->role->read_akses_pt($id);
			$akses_pt = array();
			foreach ($hak_akses_pt as $row){
				array_push($akses_pt,$row->kode_pt);
			}

			$data = array(
				'view' =>'setup/view_edit.php',
				'employee' =>$employee,
				'akses' => $hak_akses,
				'akses_pt' => $akses_pt,
				'sideMenu'=>'menu/menuHome.php',
				'user' => $user,
				'empdat' => $empdat,
				'site'=>$this->accounting_model->fetch_site_data($var)
			);
		}else{
			$data = array(
				'view' =>'setup/view_edit.php',
				'employee' =>$employee,
				'sideMenu'=>'menu/menuHome.php',
				'site'=>$this->accounting_model->fetch_site_data($var)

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
			//'check_list' => $this->input->post('check_list'),
			'check_list_pt' => $this->input->post('check_list_pt')

		);
        
        // ambil var modul
		$post = $this->user->list_modul();
		$checklist = array();
		foreach ($post as $row) {
			$rs_data[trim($row->inisial)] = $this->input->post(trim($row->inisial));
		}
		$rs_data['is_admin'] = $this->input->post('is_admin');
		$rs_data['is_aktivitas'] = $this->input->post('is_aktivitas');
		$rs_data['is_bulanan'] = $this->input->post('is_bulanan');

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
			//'check_list' => $this->input->post('check_list'),
			'check_list_pt' => $this->input->post('check_list_pt')
		);

		// ambil var modul
		$post = $this->user->column_hak_akses();
		$checklist = array();

		foreach ($post as $row) {
			$rs_data[trim($row->column_name)] = $this->input->post(trim($row->column_name));
		}

		$rs_data['is_admin'] = $this->input->post('is_admin');
		$rs_data['is_aktivitas'] = $this->input->post('is_aktivitas');
		$rs_data['is_bulanan'] = $this->input->post('is_bulanan');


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

	public function edit_personal_data() {
		// ID selalu dari session: user hanya boleh mengubah password miliknya sendiri.
		$myId = (int) $this->session->userdata['logged_in']['iduser'];
		$rs_data = array(
			'id' => $myId,
			'password' => $this->input->post('password'),
			'password_rc' => $this->input->post('password_rc'),
			'npk' => $this->session->userdata['logged_in']['npk']
		);

		if ($this->input->post('password') != $this->input->post('password_rc')) {
			$this->session->set_userdata('warning_message', "Password & konfirmasi password tidak sama!");
			redirect('setup/detail_info_personal/'.$myId);
		}elseif (strlen((string) $this->input->post('password')) > 0 && strlen((string) $this->input->post('password')) < 6) {
			$this->session->set_userdata('warning_message', "Password minimal 6 karakter.");
			redirect('setup/detail_info_personal/'.$myId);
		}else{
			$return = $this->user->edit_personal($rs_data);
			if ($return == false) {
				$this->session->set_userdata('warning_message', "Gagal ubah data!");
				redirect('setup/detail_info_personal'.'/'.$this->session->userdata['logged_in']['iduser']);
			}else{
				$this->master->log('Logout');
				$sess_array = array(
					'npk'=>''
				);

				$this->session->unset_userdata('logged_in', $sess_array);
				$this->session->unset_userdata('session_hak');
				
				$data = array(
					'warning_message' => 'Berhasil ubah password harap login kembali!'
				);
				$this->load->view('index', $data);
			}
		}
	}

	public function getUserId(){
		if($this->session->userdata('logged_in','npk')){
		  $this->user->modelUserId();
		}else{
		  $this->load->view('index');
		}
	}

	public function session_login() {

		$data = array(
			'view' =>'setup/session_login.php',
			'sideMenu'=>'menu/menuHome.php',
		

		);
		
		$this->load->view('mainmenu',$data);
	}

	public function session_open() {

		$data['kode_pt']= $this->input->post('kode_pt');
		$dataDetail = array(
			'npk' => $this->input->post('kode_npk'),
		);
		$sql = $this->user->buka_session($data,$dataDetail);
		if ($sql){					
			$output=array('output'=>'open_session');	
		}else{
			$output=array('output'=>'fail');
		}
		echo json_encode($output);	
	}


	//pragma mark setup lokasi
	public function setup_lokasi(){
		$data['detail'] = $this->master->list_lokasi();
		$data['view'] = "setup/setup_lokasi.php";
		$data['sideMenu'] = "menu/menuHome.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function list_lokasi(){
		$data = $this->master->list_lokasi();
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_lokasi(){
		$method = $this->input->post('method');
		$param['kode_lokasi'] = $this->input->post('kode_lokasi');
		$param['kode_hidden'] = $this->input->post('kode_hidden');
		$param['nama_lokasi'] = $this->input->post('nama_lokasi');

		$status="";

		if ($method == 'insert:all') {
			$result = $this->master->proses_lokasi($param,$status);
		}else if($method == 'insert:row'){
			$result = $this->master->insert_lokasi($param,$status);
		}else if($method == 'update'){
			$result = $this->master->update_lokasi($param,$status);
		}else if($method == 'hapus'){
			$result = $this->master->hapus_lokasi($param,$status);
		}else{
			$result = "";
		}


		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'fail');
		}
		echo json_encode($output);
	}

	public function import_db(){
		$data['view'] = "setup/import_db.php";
		$data['sideMenu'] = "menu/menuHome.php";
		$this->load->view('mainmenu',$data);
	}

	public function upload_db(){
		$schema=$this->input->post("schema");
		
		$allowedExts = array("zip");
		$temp = explode(".", $_FILES["file"]["name"]);

		$extension = end($temp);
		if (in_array($extension, $allowedExts)) {
		    //if ($_FILES["file"]["error"] > 0) {
		      //  echo "Return Code: " . $_FILES["file"]["error"] . "<br>";
		    //} else {
		        $filename = $schema.".zip";
		       
		        //if (file_exists("uploads/" . $filename)) {
		          //  echo $filename . " already exists. ";
		        //} else {
		        	$targetzip = "./sql/" . $filename;
	
		        	$targetdir = "./sql/";
		            if(move_uploaded_file($_FILES["file"]["tmp_name"],$targetzip)){
		            	$zip = new ZipArchive();
				        $x = $zip->open($targetzip);  // open the zip file to extract
					    if ($x === true) {
					        if($zip->extractTo($targetdir)) {
					        	$this->dumpSql($schema);
					        }
					        $zip->close();
					        unlink($targetzip);
					    }
		            }
		            //echo "Stored in: " . "uploads/" . $filename;
		        //}
		    //}
		            $status = "true";
		} else {
		    $status = "invalid_type";
		}
		echo $status;
	}

	public function dumpSql($schema){
		//read the entire string
		//$schema = $this->uri->segment(3);
		$table = $this->tool_model->listTable($schema);
		$strFind = array();
		$path = base_url().'/sql/'.$schema.'.sql';
		$str=file_get_contents($path);
		$i=0;

		$str = str_replace('"', "", $str);
		$str = str_replace("LABA/RUGI","LABA RUGI",$str);
		$str = str_replace("LOKASI TANAH","LOKASI_TANAH",$str);
		$str = str_replace("TGL_UPDATED","INSERT_DATE",$str);
		$str = str_replace("NULL","'0'",$str);
		//pada saat transaksi potensi panen ini ditutup
		//$str = str_replace("PERIODE_TANAM","PERIODE_PANEN",$str);
		//pada saat table master biodata ini dibuka
		// $str = str_replace("KODE_DEPT","DEPT",$str);
		// $str = str_replace("USER,",'"user",',$str);

		//table di bawah jgn di satukan dengan table lain saa migrasi
		//untuk accounting if di bawah harus di buka
		// if($row->table_name != 'transaksi_potensi_panen'){
		// 		$str = str_replace("PERIODE_TANAM","PERIODE_PANEN",$str);
		// }

		//untuk payroll if di bawah harus di buka
			// if ($row->table_name == 'master_biodata'){
			// 	$str = str_replace("KODE_DEPT","DEPT",$str);
			// 	$str = str_replace("DIVISI","KODE_DIVISI",$str);
			// 	$str = str_replace("DIREKTORAT","KODE_DIREKTORAT",$str);
			// }

		foreach ($table as $row){	
			
			$find= strtoupper(str_replace('_', " ", $row->table_name));
			$str = str_replace($find, $schema.".".$row->table_name, strtoupper($str));
			$str = str_replace("KET MANDOR","KET_MANDOR",$str);
			$str = str_replace("TGL_AWAL","TGL_MULAI",$str);
			
		}
		//write the entire string
		file_put_contents('./sql/'.$schema.'.sql', $str);
		//echo "done";
	}

	public function setup_modul(){
		$data['detail'] = $this->user->list_modul();		
		$data['view'] = "setup/setup_modul.php";
		$data['sideMenu'] = "menu/menuHome.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function proses_modul(){
		$method = $this->input->post('method');
		$param['nama']			 	     = $this->input->post('nama');
		$param['hidden_nama']	 		 = $this->input->post('hidden_nama');                             
		$param['inisial']		 		 = $this->input->post('inisial');
		$param['hidden_inisial'] 		 = $this->input->post('hidden_inisial');         
		$param['jenis_modul']	 		 = $this->input->post('jenis_modul');
		$param['hidden_jenis_modul']	 = $this->input->post('hidden_jenis_modul');
		$param['nama_modul']	 	     = $this->input->post('nama_modul');                
		$param['hidden_nama_modul']	 	 = $this->input->post('hidden_nama_modul');
		$param['no_urut']		 		 = $this->input->post('no_urut');
		$param['no_urut_modul']  		 = $this->input->post('no_urut_modul');
		$param['controller']	 		 = $this->input->post('controller');
		$param['tabel']	 		 = $this->input->post('tabel');
		$status="";

		if ($method == 'insert:all') {
			$result = $this->master->proses_modul($param,$status);
		}else if ($method == 'insert:row') {
			$result = $this->master->proses_modul($param,$status);
		}else if($method == 'update'){
			$result = $this->master->update_modul($param,$status);
		}else if($method == 'hapus'){
			$result = $this->master->hapus_modul($param,$status);
		}else{
			$result = "";
		}


		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'fail');
		}
		echo json_encode($output);
	}

	public function approval(){
		if($this->session->userdata('logged_in','npk')){
			$batas=10;//items per page	
			$ispage = $this->input->get('page');	
			
			 if (empty($_POST)){
				$data['no_transaksi'] = $this->input->get('no_transaksi');;
				$data['modul'] = $this->input->get('modul');
				$data['status_approval'] = $this->input->get('status_approval');;
				$data['tanggal'] = $this->input->get('tanggal');

			 }else{
				$data['no_transaksi'] = $this->input->post('no_transaksi');
				$data['modul'] = $this->input->post('modul');
				$data['status_approval'] = $this->input->post('status_approval');
				$data['tanggal'] = $this->input->post('tanggal');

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
			$data['mydoc'] = 'true';
			$data['results'] = $this->master->listApproval($data,$batas,$start,$filter);
			$data['count'] = $this->master->listApproval($data,null,null,$filter);
			$jmldata = count($data['count']);


			$data['view'] = "setup/approval.php";
			$data['sideMenu'] = "menu/menuHome.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function proses_approval(){
		$data['no_transaksi'] = $this->input->post('no_transaksi');
		$data['tingkat'] = $this->input->post('tingkat');
		$data['table'] = $this->input->post('table');
		$data['field'] = $this->input->post('field');
		$type = $this->input->post('type');
		$nama='';
		if ($type=='approve'){
			$cek_level = $this->master->cek_level($data,'approval',$nama);
			if($cek_level){
				$sql = $this->master->approval_proses($data);
				if($sql){
					$output=array('output'=>'true');
				}else{
					$output=array('output'=>'false');
				}
			}else{
				$output=array('output'=>'waiting_approval','nama'=>$nama);
			}
		}else{
			$cek_level = $this->master->cek_level($data,'cancel',$nama);
			if($cek_level){
				$sql = $this->master->cancel_approval($data);
				if($sql){
					$output=array('output'=>'true');
				}else{
					$output=array('output'=>'false');
				}
			}else{
				$output=array('output'=>'waiting_cancel_approval','nama'=>$nama);
			}
		}

		echo json_encode($output);
	}


	public function search_document(){
		if($this->session->userdata('logged_in','npk')){
			
			$batas=10;//items per page	
			$ispage = $this->input->get('page');	
			
			 if (empty($_POST)){
				$data['no_transaksi'] = $this->input->get('no_transaksi');;
				$data['modul'] = $this->input->get('modul');;
				$data['status_approval'] = $this->input->get('status_approval');
				$data['status_doc'] = $this->input->get('status_doc');
				$data['approve_by'] = $this->input->get('approve_by');
				$data['tanggal'] = $this->input->get('tanggal');

			 }else{
				$data['no_transaksi'] = $this->input->post('no_transaksi');
				$data['modul'] = $this->input->post('modul');
				$data['status_approval'] = $this->input->post('status_approval');
				$data['status_doc'] = $this->input->post('status_doc');
				$data['approve_by'] = $this->input->post('approve_by');
				$data['tanggal'] = $this->input->post('tanggal');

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
		
			$data['results'] = $this->master->listApprovalGrup($data,$batas,$start,$filter);
			$data['count'] = $this->master->listApprovalGrup($data,null,null,$filter);
			$jmldata = count($data['count']);


			$data['view'] = "setup/search_document.php";
			$data['sideMenu'] = "menu/menuHome.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function buka_transaksi(){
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

			$data['results'] = $this->master->list_bukatransaksi($data,$batas,$start,$filter);
			$data['count'] = $this->master->list_bukatransaksi($data,null,null,$filter);
			$jmldata = count($data['count']);

			$data['view'] = "setup/buka_transaksi.php";
			$data['sideMenu'] = "menu/menuHome.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function form_buka_transaksi(){
		if($this->session->userdata('logged_in','npk')){
			$data['view'] = "setup/form_buka_transaksi.php";
			$data['sideMenu'] = "menu/menuHome.php";
			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function get_modul(){
		$modul = $this->input->post("modul");
		$jenis= $this->input->post("jenis");
		$data = $this->user->list_modul($jenis,$modul);		
		
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_buka_trans(){
		$method = $this->input->post('method');
		$index = $this->input->post('selectedRow');
		$data['index'] = $index;
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['tipe'] = $this->input->post('tipe');
		$data['tgl_transaksi'] = $this->tool_model->convertNull($this->input->post('tgl_transaksi'));
		$data['no_transaksi'] = $this->input->post('no_transaksi');
		$data['nama_modul'] = $this->input->post('nama_modul');
		$data['filename'] = $_FILES["doc"]["name"];
		$data['tmpname'] = $_FILES["doc"]["tmp_name"];

		$status='';

		if($method == 'insert:all'){
			$result = $this->user->model_proses_buka_transaksi($data,$status);
		}else if ($method == 'insert:row') {
			$result = $this->user->model_proses_buka_transaksi($data,$status);
		}

		if ($result){
			$output='true';	
		}else{
			if ($status == "empty"){
				$output='empty';
			}else{
				$output='fail';
			}
		}
		echo $output;
	}

	public function download_ba(){
		$data['id'] = str_replace('_','/',$this->uri->segment(3));
		$sql = $this->db->query("select dokumen from buka_transaksi where id='".$data['id']."'");

		foreach($sql->result() as $row){
			$filename = $row->dokumen;
			$file = "./doc_ba/".$filename; 

			header("Content-Description: File Transfer"); 
			header("Content-Type: application/octet-stream"); 
			header("Content-Disposition: attachment; filename='" . basename($file) . "'"); 

			readfile ($file); 
		}
		
	}

	public function get_buka_trans(){
		$data['kode_pt'] = $this->input->post("kode_pt");
		$data['nama_modul']= $this->input->post("nama_modul");
		$data['tipe']= $this->input->post("tipe");
		$data =  $this->master->list_bukatransaksi($data,null,null,null);	
		$data = true;
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function setup_cctv(){
		if($this->session->userdata('logged_in','npk')){
			$data['detail'] = $this->master->model_tampil_cctv();
			$data['view'] = "setup/setup_cctv.php";
			$data['sideMenu'] = "menu/menuHome.php";
			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function proses_cctv(){
		$data['user'] = $this->input->post('user');
		$data['pass'] = $this->input->post('pass');
		$data['ch'] = $this->input->post('ch');
		$data['ip'] = $this->input->post('ip');
		$data['posisi'] = $this->input->post('posisi');

		$sql =$this->master->model_proses_cctv($data);
		if ($sql == true){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');	
								
		}
		echo json_encode($output);
	}

	public function setup_perusahaan(){
		$data['detail'] = $this->user->list_perusahaan();		
		$data['view'] = "setup/setup_perusahaan.php";
		$data['sideMenu'] = "menu/menuHome.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function get_kode_pt(){
		$param['k_pt'] = $this->input->post('k_pt');
		$data = $this->master->model_list_kode_pt($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_pt(){
		$method = $this->input->post('method');
		$param['kode_pt']			 	 = $this->input->post('kode_pt');
		$param['nama_pt']		 		 = $this->input->post('nama_pt');
		$param['option_level']	 		 = $this->input->post('option_level');
		$param['group_detail']	 	     = $this->input->post('group_detail');
		$param['no_lokasi']	 	     	 = $this->input->post('no_lokasi');
		$param['last_data'] 			 = $this->input->post('hidden_kode_pt');
		$param['alamat_p1'] 			 = $this->input->post('alamat_p1');
		$param['alamat_p2'] 			 = $this->input->post('alamat_p2');
		$status="";

		if ($method == 'insert:all') {
			$result = $this->master->proses_pt($param,$status);
		}else if ($method == 'insert:row') {
			$result = $this->master->proses_pt($param,$status);
		}else if($method == 'update'){
			$result = $this->master->update_pt($param,$status);
		}else if($method == 'hapus'){
			$result = $this->master->hapus_pt($param,$status);
		}else{
			$result = "";
		}

		if ($result){
			$output=array('output'=>'true');
		}else{
			$output=array('output'=>'fail');
		}
		echo json_encode($output);
	}

	public function get_last_no_lokasi() {
		$param['no_lokasi'] = $this->input->post('no_lokasi');
		$data = $this->master->model_list_no_lokasi($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}


	public function pengajuan_user(){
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

			$data['results'] = $this->master->list_pengajuan_user($data,$batas,$start,$filter);
			$data['count'] = $this->master->list_pengajuan_user($data,null,null,$filter);
			$jmldata = count($data['count']);

			$data['view'] = "setup/pengajuan_user.php";
			$data['sideMenu'] = "menu/menuHome.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	// Show registration page
	public function form_pengajuan_user() {
		$employee = array();
		$role = array();
		$akses = array();
		$result = $this->employee->read_employee_information();

		if($result != false){
			$employee = $result;
		}
		$var['option']="3";
		$var['full'] = 'true';
		$data = array(
				'view' =>'setup/form_pengajuan_user.php',
				'employee' =>$employee,
				'sideMenu'=>'menu/menuHome.php',
				'site'=>$this->accounting_model->fetch_site_data($var),
				'modul'=>$this->user->list_modul()
		);
		$this->load->view('mainmenu',$data);
	}

	public function get_last_pengajuan_user(){
		$param['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->master->model_last_pengajuan_user($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function insert_pengajuan_user() {
		$rs_data = array(
			'kode_pt' => $this->input->post('kode_pt'),
			'noreg' => $this->input->post('noreg'),
			'tgl_register' => $this->input->post('tgl_register'),
			'npk_pemohon' => $this->input->post('kode_npk1'),
			'npk_atasan' => $this->input->post('kode_npk2'),
			'check_list_pt' => $this->input->post('checklist')
		);
    	    
        // ambil var modul
		$post = $this->user->list_modul();
		$checklist = array();
		$rs_data_modul = array();
		foreach ($post as $row) {
			if($this->input->post(trim($row->inisial)) == 't'){
				array_push($rs_data_modul, $row->inisial) ;
			}			
		}
		$cek_approval = $this->tool_model->cek_approval($rs_data['noreg']);
		if($cek_approval){
			$return = $this->user->insert_pengajuan_user($rs_data,$rs_data_modul);
			if ($return == '1') {
				redirect('setup/pengajuan_user');
			}else{
				$this->session->set_userdata('warning_message', $return);
				redirect('setup/form_pengajuan_user');
			}
		}else{
			$this->session->set_userdata('warning_message', 'Data tidak bisa diedit karena sudah diapproved');
			redirect('setup/edit_pengajuan_user/'.trim($rs_data['kode_pt']).'/'.str_replace('/','_',trim($rs_data['noreg'])));
		}
	}

	public function edit_pengajuan_user(){		
		$datax['kode_pt'] = $this->uri->segment(3);
		$datax['no_transaksi'] = str_replace('_','/',$this->uri->segment(4));
		$data['no_transaksi'] = str_replace('_','/',$this->uri->segment(4));
		if($this->session->userdata('logged_in','npk')){			
			$data['site'] = $this->accounting_model->getSiteFullName($datax['kode_pt']);
			$ppHd = $this->master->list_pengajuan_user($datax);
			foreach ($ppHd as $ppH){
				$data['kode_pt'] = $ppH->kode_pt;
				$data['noreg'] =  $ppH->no_register;
				$data['tgl_register'] =  $ppH->tgl_register;
				$data['pemohon'] =  $ppH->pemohon;
				$data['nama_pemohon'] =  $ppH->nama_pemohon;
				$data['nama_atasan'] =  $ppH->nama_atasan;
				$data['atasan'] =  $ppH->atasan;
				$data['nama_pt']    =  $ppH->nama_pt;	

			}
			$data['modul'] = $this->user->list_modul();
			$data['hak_akses_modul'] = $this->master->get_pengajuan_akses_modul($data);
			$data['hak_akses_pt'] = $this->master->get_pengajuan_akses_pt($data);
			$var['option']="3";
			$var['admin_full'] = 'true'; // penetapan hak PT: admin perlu daftar lengkap
			$data['site'] = $this->accounting_model->fetch_site_data($var);			
			$data['detail'] = $this->accounting_model->get_pp_detail($datax);
			if ($data['detail']){
				$data['countDetail'] =count($data['detail'] );	
			}
			$data['view'] = "setup/form_pengajuan_user.php";
			$data['sideMenu'] = "menu/menuHome.php";

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	
	}

		public function cetak_fpu(){
		$this->load->library('fpdf');
		$data['no_transaksi'] = str_replace('_','/',$this->uri->segment(3));
		$ppHd = $this->master->rpt_pengajuan_heading($data);
		foreach ($ppHd as $ppH){
			$data['kode_pt'] = $ppH->kode_pt;
			$data['noreg'] =  $ppH->no_register;
			$data['tgl_register'] =  $ppH->tgl_register;
			$data['pemohon'] =  $ppH->pemohon;
			$data['nama_pemohon'] =  $ppH->nama_pemohon;
			$data['nama_atasan'] =  $ppH->nama_atasan;
			$data['atasan'] =  $ppH->atasan;
			$data['id_approval1']    =  $ppH->id_approval1;	
			$data['id_approval2']    =  $ppH->id_approval2;	
			$data['tgl_approval1']    =  $ppH->tgl_approval1;	
			$data['tgl_approval2']    =  $ppH->tgl_approval2;	
			$data['nama1']    =  $ppH->nama_atasan;
			$data['nama2']    =  $ppH->nama_pembuat;	
			$data['bagian_1']    =  $ppH->bagian_1;	
			$data['bagian_2']    =  $ppH->bagian_2;	
			

		}
		$data['hak_akses_modul'] = $this->master->get_pengajuan_akses_modul($data);
		$data['hak_akses_pt'] = $this->master->get_pengajuan_akses_pt($data);
		$this->load->view('setup/laporan/form_pengajuan_user.php',$data);
	}


	public function delete_pengajuan_user() {
		$noreg = str_replace('_','/',$this->uri->segment(4));
		if ($this->uri->segment(3) != "") {
			$cek_approval = $this->tool_model->cek_approval($noreg);
			if($cek_approval){
				$this->user->delete_pengajuan_user($noreg);
			}else{
				$this->session->set_userdata('warning_message', 'Data tidak bisa dihapus karena sudah diapproved');				
			}
		}
		redirect('setup/pengajuan_user');
	}

	public function persetujuan_user(){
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
			$data['approved']='true';
			$data['results'] = $this->master->list_pengajuan_user($data,$batas,$start,$filter);
			$data['count'] = $this->master->list_pengajuan_user($data,null,null,$filter);
			$jmldata = count($data['count']);

			$data['view'] = "setup/persetujuan_user.php";
			$data['sideMenu'] = "menu/menuHome.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function edit_persetujuan_user(){		
		$datax['kode_pt'] = $this->uri->segment(3);
		$datax['no_transaksi'] = str_replace('_','/',$this->uri->segment(4));
		$data['no_transaksi'] = str_replace('_','/',$this->uri->segment(4));
		if($this->session->userdata('logged_in','npk')){			
			$data['site'] = $this->accounting_model->getSiteFullName($datax['kode_pt']);
			$ppHd = $this->master->list_pengajuan_user($datax);
			foreach ($ppHd as $ppH){
				$data['kode_pt'] = $ppH->kode_pt;
				$data['noreg'] =  $ppH->no_register;
				$data['tgl_register'] =  $ppH->tgl_register;
				$data['pemohon'] =  $ppH->pemohon;
				$data['nama_pemohon'] =  $ppH->nama_pemohon;
				$data['nama_atasan'] =  $ppH->nama_atasan;
				$data['atasan'] =  $ppH->atasan;
				$data['nama_pt']    =  $ppH->nama_pt;	

			}

			$data['modul'] = $this->user->list_modul();
			$data['hak_akses_modul'] = $this->master->get_pengajuan_akses_modul($data);
			$data['hak_akses_pt'] = $this->master->get_pengajuan_akses_pt($data);
			$var['option']="3";
			$var['admin_full'] = 'true'; // penetapan hak PT: admin perlu daftar lengkap
			$data['site'] = $this->accounting_model->fetch_site_data($var);			
			$data['detail'] = $this->accounting_model->get_pp_detail($datax);
			if ($data['detail']){
				$data['countDetail'] =count($data['detail'] );	
			}
			$data['view'] = "setup/form_persetujuan_user.php";
			$data['sideMenu'] = "menu/menuHome.php";

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	
	}

	public function insert_persetujuan_user() {
		$rs_data = array(
			'kode_pt' => $this->input->post('kode_pt'),
			'noreg' => $this->input->post('noreg'),
			'tgl_register' => $this->input->post('tgl_register'),
			'npk_pemohon' => $this->input->post('kode_npk1'),
			'npk_atasan' => $this->input->post('kode_npk2'),
			'check_list_pt' => $this->input->post('checklist'),
			'status' => $this->input->post('status')
		);

		
    	    
        // ambil var modul
		$post = $this->user->list_modul();
		$checklist = array();
		$rs_data_modul = array();
		foreach ($post as $row) {
			$rs_data_modul[trim($row->inisial)] = $this->input->post(trim($row->inisial));						
		}
		
		$cek_user = $this->user->cek_user($rs_data['npk_pemohon']);
		if($cek_user){
			$return = $this->user->insert_persetujuan_user_edit($rs_data,$rs_data_modul);
		}else{
			$return = $this->user->insert_persetujuan_user_baru($rs_data,$rs_data_modul);
			
		}

		redirect('setup/persetujuan_user');
	}
	// setup perubahan status
	public function perubahan_status()
	{
		$data['list_modul'] = $this->master->list_modul_status();
		$data['view']       = "setup/perubahan_status.php";
		$data['sideMenu']   = "menu/menuHome.php";
		$this->load->view('mainmenu',$data);
	}

	public function list_jabatan(){
		$data = $this->master->list_jabatan();
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function list_modul(){
		$data = $this->master->list_modul();
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function list_sub_modul(){
		$param['nama_modul'] = $this->input->post('nama_modul');
		$data = $this->master->list_sub_modul($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_no_sales(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['status']  = $this->input->post('optionStatus');
		$data            = $this->master->model_no_sales($data);
		$output          =array('data'=>$data);
		echo json_encode($output);
	}
	public function get_no_ppk(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['status']  = $this->input->post('optionStatus');
		$data            = $this->master->model_no_ppk($data);
		$output          =array('data'=>$data);
		echo json_encode($output);
	}
	public function get_no_vc(){
		$data['site'] = $this->input->post('kode_pt');
		$data['status']  = $this->input->post('optionStatus');
		$data['tipe']	= $this->input->post('rpt');
		$data            = $this->master->model_no_vc($data);
		$output          =array('data'=>$data);
		echo json_encode($output);
	}
	public function get_jenis_status_ppb(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['status'] = $this->input->post('optionStatus');
		$data = $this->master->model_jenis_status_ppb($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	public function get_last_status_noreg(){

		$param['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->master->model_last_status_noreg($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
    public function detail_perubahan_status(){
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

		
		$jmldata=$this->master->record_count_perubahan_status($filter);
		$data['results'] = $this->master->fetch_data_perubahan_status($batas,$start,$filter);

		$data['view'] = "setup/detail_perubahan_status.php";
		$data['sideMenu']   = "menu/menuHome.php";
		$data['jmlhalaman']=ceil($jmldata/$batas);

		$this->load->view('mainmenu',$data);
    }

	public function proses_perubahan_status(){
		$method                    = $this->input->post('method');
		$data['kode_pt']           = $this->input->post('kode_pt');
		$data['noreg']             = $this->input->post('nomer-id');
		$data['tgl']               = $this->input->post('input-date');
		$data['optionStatus']      = $this->input->post('optionStatus');
		$data['optionModul']       = $this->input->post('optionModul');
		$data['keter']             = $this->input->post('keter');
		$data['kode_jenis']        = $this->input->post('kode_jenis');
		$data['kode_jenis_hidden'] = $this->input->post('kode_jenis_hidden');
		$data['keterangan']        = $this->input->post('keterangan');
		$data['stat']              = $this->input->post('stat');
		$data['upload_sk']         = $this->input->post('upload_sk');
		$data['dokumen']  	       = $this->input->post('dokumen');
		$data['kode_npk1']         = $this->input->post('kode_npk1');
		$data['kode_npk2']         = $this->input->post('kode_npk2');

		$cek_approval = $this->tool_model->cek_approval($data['noreg']);
			if($cek_approval){
				if ($method == 'insert:all') {
							// SIAP: buang path & batasi ekstensi (pola nama "nama.ext.ext" dipertahankan)
						    $up_name = basename(str_replace(chr(92), '/', $_FILES['upload_sk']['name']));
						    $up_ext  = strtolower(pathinfo($up_name, PATHINFO_EXTENSION));
						    if (in_array($up_ext, siap_upload_types('dokumen'), true)) {
						        move_uploaded_file($_FILES['upload_sk']['tmp_name'], "./file/sk/" . $up_name . "." . $up_ext);
						    }

							$result = $this->master->model_perubahan_status($data);
						}else if($method == 'insert:row'){
							$result = $this->master->model_perubahan_status($data);
						}else if($method == 'update'){
							$result = $this->master->model_update_perubahan_status($data);
						}else if($method == 'hapus'){
							$result = $this->master->model_hapus_perubahan_status($data);
						}else if($method =='delete'){
			        		$result = $this->master->model_delete_perubahan_status($data);
			       		}else{
							$result = "";
						}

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
    public function edit_perubahan_status(){
    	$data['list_modul'] = $this->master->list_modul_status();
		$data['site_id'] = $this->uri->segment(3);
		$data['noreg']	= str_replace('_','/',$this->uri->segment(4));
		$data['kode_jenis'] = $this->uri->segment(5);
		$data['kode_pt'] = $data['site_id'];
		$data['site'] = $this->accounting_model->getSiteFullName($data['site_id']);
		$status_ppb_heading = $this->master->get_perubahan_status_heading($data);

			foreach ($status_ppb_heading as $status_ppb) {
			$tgl                = new DateTime($status_ppb->tgl);
			$data['tglx'] = $tgl->format('d/m/Y');
			$data['h_flag']     = $status_ppb->flag;
			
			$data['kode_npk1']  = $status_ppb->kode_npk1;
			$data['nama_npk1']  = $status_ppb->npk1;
			
			$data['kode_npk2']  = $status_ppb->kode_npk2;
			$data['nama_npk2']  = $status_ppb->npk2;

			$data['keter']		= $status_ppb->keterangan;
			$data['optionStatus'] = $status_ppb->status;
			$data['upload_sk']	= $status_ppb->nama_file;
			$data['optmodul']	= $status_ppb->modul;
			
		}
		$data['countDetail']=0;
		$data['detail'] = $this->master->get_perubahan_status_detail($data);
		if ($data['detail']){
			$data['countDetail'] =count($data['detail'] );	
		}

		$data['view'] = "setup/perubahan_status.php";
		$data['sideMenu'] = "menu/menuHome.php";

		$this->load->view('mainmenu',$data);
    }
    public function cetak_status(){

    	$this->load->library('fpdf');
    	    	if(empty($_POST)){

		    		$data['kode_pt'] 	= $this->uri->segment(3);
					$data['noreg'] 		= str_replace('_','/',$this->uri->segment(4));
					$data['status']		= $this->input->post('optionStatus');
					$data['is_report'] = $this->input->post('is_report');
					
					
		    }else{
					$data['export']    = $this->input->post('export');
					$data['kode_pt']   = $this->input->post('kode_pt');
					$data['noreg']     = $this->input->post('nomer-id');
					$data['status']    = $this->input->post('optionStatus');
					$data['modol']     = $this->input->post('optionModul');
					$data['date2']     = $this->input->post('date2');
					$data['date1']     = $this->input->post('date1');
					$data['tipe']      = $this->input->post('tipe');
					$data['is_report'] = $this->input->post('is_report');
				}

					$data['first_level'] = $this->master->model_heading_cetak_status($data);
					$data['second_level'] = $this->master->model_detail_cetak_status($data);
					
			if ($data['first_level'] == false || $data['second_level'] == false) {
		    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
		    	}else{
			    		if($data['is_report'] =='yes'){
			    			$this->load->view('dashboard/cetak/report_status',$data);

				    	}else{
				    		$this->load->view('setup/laporan_status',$data);
				    	}
			    		
	    			}
    }
}
