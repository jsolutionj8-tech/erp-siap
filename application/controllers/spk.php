<?php

session_start(); //we need to start session in order to access it through CI

Class Spk extends CI_Controller {
	public function __construct() {
		parent::__construct();
		// Load database
		$this->load->model('accounting_model');
		$this->load->model('spk_model');
		$this->load->model('tool_model');
		$this->load->model('user');
		$this->load->model('landclear_model');
		$this->load->model('laporan_spk_model');
		$this->load->model('inventory_model');
		$this->load->helper('url');
		// if( ! ini_get('date.timezone') )
		// {
			date_default_timezone_set('Asia/Jakarta');
		//}
	}
	public function index(){
		$data = array(
				'view'=> 'spk/indexSPK.php',
				'sideMenu'=>'menu/menuSPK.php'
		);
		
		$this->load->view('mainmenu',$data);
	}

	public function jenis_pekerjaan(){
		$data['site'] = $this->accounting_model->fetch_site_data();
		$data['view'] = "spk/jenis_pekerjaan.php";
		$data['sideMenu'] = "menu/menuSPK.php";
	
		$this->load->view('mainmenu',$data);
	}
	public function load_jenis_pekerjaan(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->spk_model->list_jenis_pekerjaan($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}


	public function jenis_pekerjaan_insert(){
		$data['kode_pt'] = $this->input->post('site-id');
		$data['sync'] = $this->input->post('sync');

		$dataDetail = array(
			'kode_pekerjaan' => $this->input->post('kode_pekerjaan'),
			'last_kode_pekerjaan' => $this->input->post('hid_kode_pekerjaan'),
			'nama_pekerjaan' => $this->input->post('nama_pekerjaan')
		);	

	 	$sql = $this->spk_model->insert_jenis_pekerjaan($data,$dataDetail);	

		if ($sql == true){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
			
		}		
	
		echo json_encode($output);
	}

	public function update_flag_jenis_pekerjaan(){
		$data['kode_pt'] = $this->input->post('id1');
		$data['kode_pekerjaan'] = $this->input->post('id2');
		$result = $this->spk_model->update_jenis_pekerjaan_flag($data);
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	public function jenis_pekerjaan_delete_detail(){
		$data['kode_pekerjaan'] = $this->input->post('id1');
		$data['kode_pt'] = $this->input->post('id_heading');
	
		$result = $this->spk_model->jenis_pekerjaan_detail_delete($data);
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	public function cetak_jenis_pekerjaan(){
		$this->load->library('fpdf');
		$data['kode_pt'] = $this->uri->segment(3);
		$data['firstlevel'] = $this->laporan_spk_model->firstlevelJP($data);
		$this->load->view('spk/laporan/spk_master1',$data);
	}

	public function detail_pekerjaan(){
		$data['site'] = $this->accounting_model->fetch_site_data();
		$data['view'] = "spk/detail_pekerjaan.php";
		$data['sideMenu'] = "menu/menuSPK.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function load_detail_pekerjaan(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['jenis'] = $this->input->post('jenis');
		$data = $this->spk_model->list_detail_pekerjaan($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	public function detail_pekerjaan_insert(){
		$data['kode_pt'] = $this->input->post('site-id');
		$data['jenis_pekerjaan'] = $this->input->post('jenis-pekerjaan');
		$data['sync'] = $this->input->post('sync');

		$dataDetail = array(
			'kode_pekerjaan' => $this->input->post('kode_pekerjaan'),
			'last_kode_pekerjaan' => $this->input->post('hid_kode_pekerjaan'),
			'nama_pekerjaan' => $this->input->post('nama_pekerjaan'),
			'kode_perkiraan' => $this->input->post('kode_perkiraan'),
			'nama_perkiraan' => $this->input->post('nama_perkiraan'),
			'satuan' => $this->input->post('satuan')
		);	

	 	$sql = $this->spk_model->insert_detail_pekerjaan($data,$dataDetail);	

		if ($sql == true){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
			
		}		
	
		echo json_encode($output);
	}
	public function update_flag_detail_pekerjaan(){
		$data['kode_pt'] = $this->input->post('id1');
		$data['kelompok'] = $this->input->post('id2');
		$data['kode_pekerjaan'] = $this->input->post('id3');
		$result = $this->spk_model->update_detail_pekerjaan_flag($data);
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}
	public function detail_pekerjaan_delete_detail(){
		$data['kode_pekerjaan'] = $this->input->post('id1');
		$data['kode_pt'] = $this->input->post('id_heading1');
		$data['kelompok'] = $this->input->post('id_heading2');
	
		$result = $this->spk_model->detail_pekerjaan_detail_delete($data);
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}
	public function cetak_detail_pekerjaan(){
		$this->load->library('fpdf');
		$data['kode_pt'] = $this->uri->segment(3);
		$data['kelompok'] = $this->uri->segment(4);
		$data['firstlevel'] = $this->laporan_spk_model->firstlevelMP($data);
		$this->load->view('spk/laporan/spk_master2',$data);
	}

	public function copy_detail_pekerjaan(){
		$data['copyFromSite'] = $this->input->post('copyFromSite');
		$data['copyToSite'] = $this->input->post('copyToSite');
		$data['kelompok'] = $this->input->post('kelompok');

	 	$sql = $this->spk_model->detail_pekerjaan_copy($data);	

		if ($sql == true){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
			
		}		
		echo json_encode($output);
	}

	public function master_kontraktor(){
		$data['view'] = "spk/master_kontrak.php";
		$data['sideMenu'] = "menu/menuSPK.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function load_master_kontraktor(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->spk_model->list_master_kontraktor($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function master_kontraktor_insert(){
		$data['kode_pt'] = $this->input->post('site-id');
		$data['sync'] = $this->input->post('sync');

		$dataDetail = array(
			'kode_kontraktor' => $this->input->post('kode_kontraktor'),
			'last_kode_kontraktor' => $this->input->post('hid_kode_kontraktor'),
			'nama_kontraktor' => $this->input->post('nama_kontraktor'),
			'pic' => $this->input->post('pic'),
			'alamat1' => $this->input->post('alamat1'),
			'alamat2' => $this->input->post('alamat2'),
			'telpon' => $this->input->post('telpon'),
			'no_rekening' => $this->input->post('norek'),
			'nama_rekening' => $this->input->post('input_an')
		);	

	 	$sql = $this->spk_model->insert_master_kontraktor($data,$dataDetail);	

		if ($sql == true){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
			
		}		
	
		echo json_encode($output);
	}

	public function update_flag_master_kontraktor(){
		$data['kode_pt'] = $this->input->post('id1');
		$data['kode_kontraktor'] = $this->input->post('id2');
		$result = $this->spk_model->update_master_kontraktor_flag($data);
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	public function master_kontraktor_delete_detail(){
		$data['kode_kontraktor'] = $this->input->post('id1');
		$data['kode_pt'] = $this->input->post('id_heading');
	
		$result = $this->spk_model->master_kontraktor_detail_delete($data);
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	public function cetak_master_kontraktor(){
		$this->load->library('fpdf');
		$data['kode_pt'] = $this->uri->segment(3);
		$data['firstlevel'] = $this->laporan_spk_model->firstLevelMK($data);
		$data['secondlevel'] = $this->laporan_spk_model->secondLevelMK($data);
		$this->load->view('spk/laporan/spk_master3.1.php',$data);
	}

	public function master_jenis_kontraktor(){
		$data['site'] = $this->accounting_model->fetch_site_data();
		$data['view'] = "spk/master_jenis_kontraktor.php";
		$data['sideMenu'] = "menu/menuSPK.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function load_jenis_kontrak(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->spk_model->list_jenis_kontrak($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function jenis_kontrak_insert(){
		$data['kode_pt'] = $this->input->post('site-id');
		$data['sync'] = $this->input->post('sync');

		$dataDetail = array(
			'kode_kontrak' => $this->input->post('kode_kontrak'),
			'last_kode_kontrak' => $this->input->post('hid_kode_kontrak'),
			'nama_kontrak' => $this->input->post('nama_kontrak')
		);	

	 	$sql = $this->spk_model->insert_jenis_kontrak($data,$dataDetail);	

		if ($sql == true){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
			
		}		
	
		echo json_encode($output);
	}

	public function update_flag_jenis_kontrak(){
		$data['kode_pt'] = $this->input->post('id1');
		$data['kode_kontrak'] = $this->input->post('id2');
		$result = $this->spk_model->update_jenis_kontrak_flag($data);
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	public function jenis_kontrak_delete_detail(){
		$data['kode_kontrak'] = $this->input->post('id1');
		$data['kode_pt'] = $this->input->post('id_heading');
	
		$result = $this->spk_model->jenis_kontrak_detail_delete($data);
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	public function cetak_jenis_kontrak(){
		$this->load->library('fpdf');
		$data['kode_pt'] = $this->uri->segment(3);
		$data['firstlevel'] = $this->laporan_spk_model->firstLevelJK($data);
		$data['secondlevel'] = $this->laporan_spk_model->secondLevelJK($data);
		$this->load->view('spk/laporan/spk_master3.2.php',$data);
	}

	public function harga_kontraktor(){
		$data['site'] = $this->accounting_model->fetch_site_data();
		$data['view'] = "spk/harga_kontraktor.php";
		$data['sideMenu'] = "menu/menuSPK.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function load_harga_kontraktor(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['kode_kontraktor'] = $this->input->post('kode_kontraktor');
		$data['dept'] = $this->input->post('dept');
		$data = $this->spk_model->list_harga_kontraktor($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function harga_kontraktor_insert(){
		$data['kode_pt'] = $this->input->post('site-id');
		$data['kode_kontraktor'] = $this->input->post('kode_kontraktor');
		$data['dept'] = $this->input->post('dept');
		$data['sync'] = $this->input->post('sync');

		$dataDetail = array(
			'kode_activity' => $this->input->post('kode_activity'),
			'last_kode_activity' => $this->input->post('hid_kode_activity'),
			'harga' => $this->input->post('harga'),
			'nama_activity' => $this->input->post('nama_activity')

		);	

	 	$sql = $this->spk_model->insert_harga_kontraktor($data,$dataDetail);	

		if ($sql == true){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
			
		}		
	
		echo json_encode($output);
	}

	public function update_flag_harga_kontraktor(){
		$data['kode_pt'] = $this->input->post('id1');
		$data['kode_kontraktor'] = $this->input->post('id2');
		$data['dept'] = $this->input->post('id3');
		$data['kode_activity'] = str_replace('-','',$this->input->post('id4'));
		$result = $this->spk_model->update_harga_kontraktor_flag($data);
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	public function harga_kontraktor_delete_detail(){
		$data['kode_activity'] = $this->input->post('id1');
		$data['kode_pt'] = $this->input->post('id_heading1');
		$data['kode_kontraktor'] = $this->input->post('id_heading2');
		$data['dept'] = $this->input->post('id_heading3');
	
		$result = $this->spk_model->harga_kontraktor_delete_detail($data);
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	public function cetak_harga_kontraktor(){
		$this->load->library('fpdf');
		$data['kode_pt'] = $this->uri->segment(3);
		$data['kode_kontraktor'] = $this->uri->segment(4);
		$data['dept'] = $this->uri->segment(5);
		$data['firstlevel'] = $this->laporan_spk_model->firstLevelHK($data);
		$data['secondlevel'] = $this->laporan_spk_model->secondLevelHK($data);
		$data['thirdlevel'] = $this->laporan_spk_model->thirdLevelHK($data);
		$this->load->view('spk/laporan/spk_master4.php',$data);
	}

	public function surat_perintah_kerja(){

		$today=date('d/m/Y');
		//$this->db->query("update spk.kontrak_heading set status_kontrak='2' where tgl_akhir < '".$today."'" );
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
			$data['open']='true';
			$data['results'] = $this->spk_model->list_spk($data,$batas,$start,$filter);
			$data['count'] = $this->spk_model->list_spk($data,null,null,$filter);
			$jmldata = count($data['count']);

			$data['view'] = "spk/spk.php";
			$data['sideMenu'] = "menu/menuSPK.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}


	public function form_spk(){
		if($this->session->userdata('logged_in','npk')){
			$data['view'] = "spk/form_spk.php";
			$data['sideMenu'] = "menu/menuSPK.php";
			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}
 	
	public function load_ppk(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['open'] = $this->input->post('open');
		$data = $this->spk_model->list_ppk($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_last_spk(){
		$data['kode_pt'] = $this->uri->segment(3);
		$data['bulan'] = $this->uri->segment(4);
		$data['tahun'] = $this->uri->segment(5);
		$data = $this->spk_model->model_last_spk($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	public function list_ppk_detail_group(){
		$data['no_ppk'] = $this->input->post('no_ppk');
		$data = $this->spk_model->list_ppk_detail_group($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	public function spk_insert(){
		$data['kode_pt'] =  $this->input->post('site-id');
		$data['optionLokasi'] =  $this->input->post('optionLokasi');
		$data['volume'] =  $this->input->post('volume');
		$data['dept'] =  $this->input->post('dept');
		$data['jenis_kontrak'] =  $this->input->post('jenis_kontrak');
		$data['tanggal_kontrak'] =  $this->input->post('tanggal_kontrak');
		$data['tanggal_penunjukan'] =  $this->input->post('tanggal_penunjukan');
		$data['no_spk'] =  $this->input->post('no_spk');
		$data['no_ppk'] =  $this->input->post('no_ppk');
		$data['kode_kontraktor'] =  $this->input->post('kode_kontraktor');
		$data['tgl_mulai'] =  $this->input->post('tgl_mulai');
		$data['tgl_akhir'] =  $this->input->post('tgl_akhir');
		$data['hari_kalender'] =  $this->input->post('hari_kalender');
		$data['lokasi_pekerjaan'] =  $this->input->post('lokasi_pekerjaan');
		$data['nama_proyek'] =  $this->input->post('nama_proyek');
		$data['no_npk1'] =  $this->input->post('no_npk1');
		$data['no_npk2'] =  $this->input->post('no_npk2');
		$data['persen_retensi'] =  $this->input->post('persen_retensi');
		$data['lama_retensi'] =  $this->input->post('lama_retensi');
		$data['uang_muka'] =  $this->tool_model->getAmount($this->input->post('uang_muka'));
		$data['total'] =  $this->tool_model->getAmount($this->input->post('grandTotal'));
		
		$data['sync'] = $this->input->post('sync');

		$dataDetail = array(
			'kode_activity' => $this->input->post('activity'),
			'last_kode_activity' => $this->input->post('hid_activity'),
			'nama_pekerjaan' => $this->input->post('nama_pekerjaan'),
			'quantity' => $this->input->post('qty'),
			'satuan' => $this->input->post('satuan'),
			'harga' => $this->input->post('harga'),
			'harga_total' => $this->input->post('total')
		);	

		$cek_approval = $this->tool_model->cek_approval($data['no_spk']);
		if($cek_approval){
	 		$sql = $this->spk_model->insert_spk($data,$dataDetail);	
	 		if ($sql == true){
			$output=array('output'=>'true');	
			}else{
				$output=array('output'=>'false');
				
			}	
		}else{
			$output=array('output'=>'approved');
		}
			
	
		echo json_encode($output);
	}
	
	//pragma mark ppk
	public function trans_ppk(){
		$data['view'] = "spk/trans_ppk.php";
		$data['sideMenu'] = "menu/menuSPK.php";

		$this->load->view('mainmenu',$data);
	}

	public function report_ppk(){
		$data['view'] = "spk/report_ppk.php";
		$data['sideMenu'] = "menu/menuSPK.php";

		$this->load->view('mainmenu',$data);
	}

	public function detail_ppk(){
		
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

		$jmldata=$this->spk_model->record_count_ppk($filter);
		$data['results'] = $this->spk_model->fetch_data_ppk($batas,$start,$filter);

		$data['view'] = "spk/detail_ppk.php";
		$data['sideMenu'] = "menu/menuSPK.php";
		$data['jmlhalaman']=ceil($jmldata/$batas);

		$this->load->view('mainmenu',$data);
	}

	public function get_list_kontraktor(){
		$param['kode_pt'] = $this->input->post('site-id');
		$data = $this->spk_model->model_list_kontraktor($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_last_ppk(){
		$param['kode_pt'] = $this->input->post('site-id');
		$data = $this->spk_model->model_last_ppk($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_list_ppk(){
		$param['kode_pt'] = $this->input->post('site-id');
		$data = $this->spk_model->model_list_ppk($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_list_pekerjaan(){
		$param['kode_pt'] = $this->input->post('site-id');
		$param['dept'] = $this->input->post('dept');
		$data = $this->spk_model->model_list_pekerjaan($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_list_lokasi(){
		$param['kode_pt'] = $this->input->post('site-id');
		$data = $this->spk_model->model_list_lokasi($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_detail_ppk(){
		
		$method = $this->input->post('method');
		$index = $this->input->post('selectedRow');
		$data['index'] = $index;
		$data['site'] = $this->input->post('input-site-id');
		$data['k_lokasi_h'] = $this->input->post('optionLokasi');
		$data['no_transaksi'] = $this->input->post('nomer-id');
		$data['dept'] = $this->input->post('bagian-id');
		$data['masa1'] = $this->input->post('masa1');
		$data['masa2'] = $this->input->post('masa2');
		$data['hari'] = $this->input->post('hari');
		$data['n_proyek'] = $this->input->post('proyek');
		$data['j_kontrak'] = $this->input->post('kontrak-id');
		$data['date'] = $this->input->post('input-date');
		$data['k_kontraktor'] = $this->input->post('kontraktor');
		$data['l_pekerjaan'] = $this->input->post('lokasi-pekerjaan');
		$data['t_head'] = $this->input->post('total-id');
		$data['volume'] = $this->input->post('value-id');
		
		$data['lokasi'] = $this->input->post('lokasi');
		$data['tm'] = $this->input->post('tm');
		$data['kode'] = $this->input->post('akt');
		$data['last_data'] = $this->input->post('last-code');
		$data['n_pekerjaan'] = $this->input->post('pekerjaan');
		$data['qty'] = $this->input->post('qty');
		$data['satuan'] = $this->input->post('satuan');
		$data['harga'] = $this->input->post('harga');
		$data['t_detail'] = $this->input->post('total');
		$data['bulan_tanam'] = $this->input->post('bulan_tanam');
		$data['tahun_tanam'] = $this->input->post('tahun_tanam');
		$data['periode_panen'] = $this->input->post('periode_panen');
		$data['kode_npk1'] = $this->input->post('kode_npk1');
		$data['kode_npk2'] = $this->input->post('kode_npk2');
		$data['kode_npk3'] = $this->input->post('kode_npk3');
		$data['kode_npk4'] = $this->input->post('kode_npk4');
		$data['kode_npk5'] = $this->input->post('kode_npk5');
		$hor = "'".$data['kode_npk1']."','".$data['kode_npk2']."','".$data['kode_npk3']."','".$data['kode_npk4']."','".$data['kode_npk5']."'";

		$count_hor = $this->tool_model->cek_hor($hor);
		if(($this->tool_model->getAmount($data['t_head']) > '10000000') && ($data['k_lokasi_h'] == '2') && $count_hor) {	
			$output=array('output'=>'over');
		}else{
			$status='';
			$cek_approval = $this->tool_model->cek_approval($data['no_transaksi']);
			if($cek_approval){
				if($method == 'insert:all'){
					$result = $this->spk_model->model_proses_ppk($data,$status);
				}else if ($method == 'insert:row') {
					$result = $this->spk_model->model_insert_ppk($data,$status);
				}else if($method == 'update'){
					$result = $this->spk_model->model_update_ppk($data);		
				}else if($method == 'hapus'){
					$result = $this->spk_model->model_hapus_ppk($data,$status);
				}else if($method == 'delete'){
					$result = $this->spk_model->model_delete_ppk($data,$status);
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
					}else if($status == "double"){
						$output=array('output'=>'double');
					}else{
						$output=array('output'=>'fail');
					}
				}
			}else{
				$output=array('output'=>'approved');
			}
		}
		
		echo json_encode($output);
	}

	public function edit_detail_ppk(){
		$data['site_id'] = $this->uri->segment(3);
		$data['no_transaksi'] = str_replace('_','/',$this->uri->segment(4));
		$data['is_report'] = 'no';
		$data['site'] = $this->accounting_model->getSiteFullName($data['site_id']);
		$site_fullname = $this->accounting_model->model_list_accounting_pt_name($data);
		$data['site_fullname'] = "";
		foreach ($site_fullname as $fullname_site){
			$data['site_fullname'] = $fullname_site->nama_pt;
		}

		$ppk_heading = $this->spk_model->model_trans_ppk_heading($data);
		foreach ($ppk_heading as $heading_ppk){

			$data['tgl_ppk'] = $heading_ppk->tgl_ppk;

			$data['tgl_mulai'] = $heading_ppk->tgl_mulai;

			$data['tgl_akhir'] = $heading_ppk->tgl_akhir;

			$data['n_transaksi'] = $heading_ppk->no_ppk;
			$data['k_kontraktor'] = $heading_ppk->kode_kontraktor;
			$data['n_kontraktor'] = $heading_ppk->nama_kontraktor;
			$data['l_pekerjaan'] = $heading_ppk->lokasi_pekerjaan;
			$data['n_proyek'] = $heading_ppk->nama_proyek;
			$data['t_head'] = $heading_ppk->nilai_kontrak;
			$data['volume'] = $heading_ppk->volume;
			$data['j_kontrak'] = $heading_ppk->jenis_ppk;
			$data['k_lokasi_h'] = $heading_ppk->kode_lokasi;	
			$data['dept'] = $heading_ppk->kode_department;
			$data['hari'] = $heading_ppk->hari_kalender;
			$data['kode_npk1'] = $heading_ppk->kode_npk1;
			$data['kode_npk2'] = $heading_ppk->kode_npk2;
			$data['kode_npk3'] = $heading_ppk->kode_npk3;
			$data['kode_npk4'] = $heading_ppk->kode_npk4;
			$data['kode_npk5'] = $heading_ppk->kode_npk5;
			$data['nama_npk1'] = $heading_ppk->nama_npk1;
			$data['nama_npk2'] = $heading_ppk->nama_npk2;
			$data['nama_npk3'] = $heading_ppk->nama_npk3;
			$data['nama_npk4'] = $heading_ppk->nama_npk4;
			$data['nama_npk5'] = $heading_ppk->nama_npk5;
			$data['dept_name'] = '';
			if ($data['dept'] == '1') {
				$data['dept_name'] = 'TANAMAN';
			}else if($data['dept'] == '2'){
				$data['dept_name'] = 'TEKNIK';
			}else if($data['dept'] == '3'){
				$data['dept_name'] = 'UMUM';
			}else if($data['dept'] == '4'){
				$data['dept_name'] = 'PABRIK';
			}else if($data['dept'] == '5'){
				$data['dept_name'] = 'CSR';
			}
			$data['h_flag'] = $heading_ppk->flag;
			$data['tgl_posting'] = $heading_ppk->tgl_posting;
			$data['terbilang'] = $this->tool_model->to_text($data['t_head']);	
		}

		$data['countDetail']=0;
		$data['detail'] = $this->spk_model->model_trans_ppk_detail($data);
		
		if ($data['detail']){
			$data['countDetail'] =count($data['detail'] );	
		}
		
		$data['view'] = "spk/trans_ppk.php";
		$data['sideMenu'] = "menu/menuSPK.php";

		$this->load->view('mainmenu',$data);
	}

	public function cetak_ppk(){
		//$message = $this->input->post('tipe');
		//print_r('test : '.$message);
		//die();	
    	$this->load->library('fpdf');
    	
    	if(empty($_GET))//
    	{     	
    		$data['tipe'] = $this->input->post('tipe');
    		if($data['tipe'] == '1' or $data['tipe'] == '2' or $data['tipe'] == '3'){
					$date2                = $this->input->post('date2');
					$cdate2               = explode("/",$date2);
					$rdate2               = $cdate2[2]."-".$cdate2[1]."-".$cdate2[0];
					$date1                = $this->input->post('date1');    		
					$cdate1               = explode("/",$date1);
					$rdate1               = $cdate1[2]."-".$cdate1[1]."-".$cdate1[0];
					$data['export']       = $this ->input->post('export'); 		
					$data['report']       = $this->input->post('tipe');
					$data['is_report']    = $this->input->post('is_report');
					$data['site']         = $this->input->post('input-site-id');
					$data['site_id']      = $data['site'];
					$data['no_transaksi'] = $this->input->post('nomer-id');
					$data['k_kontraktor'] = $this->input->post('kontraktor-id');
					$data['k_pekerjaan']  = $this->input->post('pekerjaan-id');    
					$data['date1']        = $rdate1;	    	
					$data['date2']        = $rdate2;
					$data['dept']         = $this->input->post('dept-id');
					$data['k_lokasi']     = $this->input->post('lokasi-id');
    		}else{
    				$data['is_report']    = $this->input->post('is_report');
					$data['site_id']      = $this->uri->segment(3);
					$data['no_transaksi'] = str_replace('_','/',$this->uri->segment(4));
					$data['site']      = $this->uri->segment(3);
    		}
    		
    	}else{
    		$data['report'] = $this->input->get('report');
    		$data['is_report'] = $this->input->get('is_report');
	    	$data['site'] = $this->input->get('input-site-id');
	    	$data['site_id'] = $data['site'];
	    	$data['no_transaksi'] = $this->input->get('nomer-id');
	    	$data['k_kontraktor'] = $this->input->get('kontraktor-id');
	    	$data['k_pekerjaan'] = $this->input->get('pekerjaan-id');
	    	$data['date1'] = $this->input->get('date1');
	    	$data['date2'] = $this->input->get('date2');
	    	$data['dept'] = $this->input->get('dept-id');
	    	$data['k_lokasi'] = $this->input->get('lokasi-id');	
	    	$data['is_w'] = $this->input->get('pencarian');    	
    	}

    	$data['site_name'] = $this->accounting_model->model_list_accounting_pt_name($data);
    	$data['site_fullname'] = $this->accounting_model->getSiteFullName($data['site']);
    	$data['first_level'] = $this->spk_model->model_trans_ppk_heading($data);
    	$data['second_level'] = $this->spk_model->model_trans_ppk_detail($data);
    
    	if ($data['first_level'] == false || $data['second_level'] == false ) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		if ($data['is_report'] == 'yes') {
    			if ($data['report'] == '1') {
    				$this->load->view('spk/laporan/laporan_ppk_rekapPDF',$data);	
    			}if ($data['report'] == '2') {
    				$this->load->view('spk/laporan/laporan_ppk_detailPDF',$data);	
    			}if ($data['report'] == '3') {
    				$data['history'] = $this->laporan_spk_model->history_ppk($data);
    				$this->load->view('spk/laporan/spk_rpt1.3.php',$data);
    			}
    		}else{
    			$this->load->view('spk/laporan/laporan_ppkPDF',$data);	
    		}
    	}
    }

    //pragma mark tutup kontrak
	public function trans_tutup_kontrak(){
		$data['view'] = "spk/trans_tutup_kontrak.php";
		$data['sideMenu'] = "menu/menuSPK.php";

		$this->load->view('mainmenu',$data);
	}

	public function get_list_kontrak_heading(){
		$param['kode_pt'] = $this->input->post('site-id');
		$data = $this->spk_model->model_list_kontrak_heading($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_list_kontrak_detail(){
		$param['kode_pt'] = $this->input->post('site-id');
		$param['no_kontrak'] = $this->input->post('nomer-id');
		$data = $this->spk_model->model_list_kontrak_detail($param);
		$data[0]->terbilang = $this->tool_model->to_text($data[0]->nilai_kontrak);
		$data[0]->terbilang2 = $this->tool_model->to_text($data[0]->total_bahp);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_tutup_kontrak(){
		$method = $this->input->post('method');
		$index = $this->input->post('selectedRow');
		$data['index'] = $index;
		$data['site'] = $this->input->post('input-site-id');
		$data['no_kontrak'] = $this->input->post('nomer-id');
		$data['no_tk'] = $this->input->post('no_tk');
		$data['tgl_transaksi'] = $this->input->post('tgl_tutup_kontrak');
		$data['lama_retensi'] = $this->input->post('lama_retensi');
		$data['lama_retensi_kontrak'] = $this->input->post('lama_retensi_kontrak');
		$data['keterangan'] = $this->tool_model->save($this->input->post('keterangan'));
		$data['tgl_akhir'] = $this->input->post('masa2');
		$data['kode_npk1'] = $this->input->post('kode_npk1');
		$data['kode_npk2'] = $this->input->post('kode_npk2');
		$data['kode_npk3'] = $this->input->post('kode_npk3');
		$data['kode_npk4'] = $this->input->post('kode_npk4');
		$data['kode_npk5'] = $this->input->post('kode_npk5');
		$status='';

		$cek_approval = $this->tool_model->cek_approval($data['no_transaksi']);

		if($cek_approval){
			if($method == 'insert:all'){
				$result = $this->spk_model->model_proses_tk($data,$status);
			}else if($method == 'update'){
				$result = $this->spk_model->model_update_tk($data);		
			}else if($method == 'delete'){
				$result = $this->spk_model->model_delete_tk($data,$status);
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
				}else if($status == "double"){
					$output=array('output'=>'double');
				}else{
					$output=array('output'=>'fail');
				}
			}
		}else{
			$output=array('output'=>'approved');
		}
		/*$result = $this->spk_model->model_tutup_kontrak($data,$status);
		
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
			}else{
				$output=array('output'=>'fail');
			}
		}*/
		echo json_encode($output);
	}

	//pragma mark spk
	public function report_spk(){
		$data['view'] = "spk/report_spk.php";
		$data['sideMenu'] = "menu/menuSPK.php";
		$this->load->view('mainmenu',$data);
	}

	public function get_list_spk(){
		$param['kode_pt'] = $this->input->post('site-id');
		$param['n_ppk'] = $this->input->post('n_ppk');
		$data = $this->spk_model->model_list_spk($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}


	public function editFormSpk(){
		$datax['kode_pt'] = $this->uri->segment(3);
		$datax['site'] = $this->uri->segment(3);
		$datax['no_kontrak'] = str_replace('_','/',$this->uri->segment(4));
		if($this->session->userdata('logged_in','npk')){			
			$data['site'] = $this->accounting_model->getSiteFullName($datax['kode_pt']);
			$qry = $this->spk_model->list_spk($datax);
			foreach ($qry as $row){
				$data['kode_pt'] =  $row->kode_pt;
				$data['lokasi'] =  $row->kode_lokasi;
				$data['volume'] =  $row->volume;
				$data['dept'] =  $row->kode_department;
				$data['jenis_kontrak'] =  $row->jenis_kontrak;
				$data['tgl_kontrak'] =  $row->tgl_kontrak;
				$data['tgl_penunjukkan'] =  $row->tgl_penunjukkan;
				$data['no_kontrak'] =  $row->no_kontrak;
				$data['no_ppk'] =  $row->no_ppk;
				$data['kode_kontraktor'] =  $row->kode_kontraktor;
				$data['tgl_mulai'] =  $row->tgl_mulai;
				$data['tgl_akhir'] =  $row->tgl_akhir;
				$data['lokasi_pekerjaan'] =  $row->lokasi_pekerjaan;
				$data['nama_proyek'] =  $row->nama_proyek;	
				$data['total'] =  $row->nilai_kontrak;
				$data['status'] =  $row->status_kontrak;
				$data['flag'] =  $row->flag;
				$data['nama_pt'] =  $row->nama_pt;	
				$data['nama_dept'] =  $row->nama_dept;	
				$data['nama_kontraktor'] =  $row->nama_kontraktor;
				$data['no_npk1'] =  $row->no_npk1;	
				$data['no_npk2'] =  $row->no_npk2;	
				$data['nama_npk1']   =  $row->nama_npk1;	
				$data['bagian_npk1'] =  $row->bagian_npk1;	
				$data['nama_npk2']   =  $row->nama_npk2;	
				$data['bagian_npk2'] =  $row->bagian_npk2;	
				$data['status_kontrak'] =  $row->status_kontrak;
				$data['persen_retensi'] =  $row->persen_retensi;
				$data['lama_retensi'] =  $row->lama_retensi;	
				$data['uang_muka'] =  $row->uang_muka;	
				$data['terbilang']   = $this->tool_model->to_text($row->nilai_kontrak);	
			}

			$data['detail'] = $this->spk_model->get_spk_detail($datax);
			if ($data['detail']){
				$data['countDetail'] =count($data['detail'] );	
			}
			$data['view'] = "spk/form_spk.php";
			$data['sideMenu'] = "menu/menuSPK.php";

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function update_flag_spk(){
		$no_kontrak = $this->input->post('id1');
		$cek_approval = $this->tool_model->cek_approval($no_kontrak);
			if($cek_approval){
			$result = $this->spk_model->update_spk_flag($no_kontrak);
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

	
	public function cetak_spk(){
		$this->load->library('fpdf');
		$data['no_kontrak'] = str_replace('_','/',$this->uri->segment(3));
		$data['firstlevel'] = $this->laporan_spk_model->firstlevelSPK($data);
		$data['secondlevel'] = $this->laporan_spk_model->secondLevelSPK($data);
		$data['is_w'] = $this->input->get('pencarian');
		$this->load->view('spk/laporan/spk_trans2',$data);
	}


	public function cetak_rep_spk(){  
		$this->load->library('fpdf');  
    
    	if(empty($_GET)){   
			// $cpdate2= $this->input->post('date2');
	  //   	$cpdate2 = explode("/",$cpdate2);    	
	  //   	$sdate2 = $cpdate2[2]."-".$cpdate2[1]."-".$cpdate2[0];   	
	    	
	  //   	$cpdate1 = $this->input->post('date1');    		
	  //   	$cpdate1 = explode("/",$cpdate1);
	  //   	$sdate1 = $cpdate1[2]."-".$cpdate1[1]."-".$cpdate1[0];
 		
    		$data['export'] = $this->input->post('export');
    		$data['report'] = $this->input->post('tipe');
	    	$data['is_report'] = $this->input->post('is_report');
	    	$data['site'] = $this->input->post('input-site-id');
	    	$data['site_id'] = $data['site'];
	    	$data['n_ppk'] = $this->input->post('ppk-id');
	    	$data['n_spk'] = $this->input->post('spk-id');
	    	$data['k_kontraktor'] = $this->input->post('kontraktor-id');
	    	$data['k_pekerjaan'] = $this->input->post('pekerjaan-id');
	    	$data['date1'] = $this->input->post('date1');
	    	$data['date2'] = $this->input->post('date2');
	    	// $data['date1'] = $sdate1;
	    	// $data['date2'] = $sdate2;
	    	$data['dept'] = $this->input->post('dept-id');
	    	$data['k_lokasi'] = $this->input->post('optionLokasi');
	    	$data['lokasiKontrak'] = $this->input->post('lokasiKontrak');
	    	$data['r_retensi'] = $this->input->post('r_retensi');
    	}else
    	{
	    	$data['report'] = $this->input->get('report');
	    	$data['is_report'] = $this->input->get('is_report');
	    	$data['site'] = $this->input->get('input-site-id');
	    	$data['site_id'] = $data['site'];
	    	$data['n_ppk'] = $this->input->get('ppk-id');
	    	$data['n_spk'] = $this->input->get('spk-id');
	    	$data['k_kontraktor'] = $this->input->get('kontraktor-id');
	    	$data['k_pekerjaan'] = $this->input->get('pekerjaan-id');
	    	$data['date1'] = $this->input->get('date1');
	    	$data['date2'] = $this->input->get('date2');
	    	$data['dept'] = $this->input->get('dept-id');
	    	$data['k_lokasi'] = $this->input->get('optionLokasi');
	    	$data['r_retensi'] = $this->input->get('r_retensi');
	    	$data['lokasiKontrak'] = '';
    	}

    	$data['site_name'] = $this->accounting_model->model_list_accounting_pt_name($data);
    	$data['site_fullname'] = $this->accounting_model->getSiteFullName($data['site']);
    	$data['first_level'] = $this->spk_model->model_trans_spk_heading($data);
    	$data['second_level'] = $this->spk_model->model_trans_spk_detail($data);
    	
		if (($data['first_level'] == false || $data['second_level'] == false) && ($data['report'] != '3')) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		if ($data['report'] == '1') {
				$this->load->view('spk/laporan/laporan_spk_rekapPDF',$data);	
			}else if ($data['report'] == '2') {
				$this->load->view('spk/laporan/laporan_spk_detailPDF',$data);	
			}else if ($data['report'] == '3') {
	
				$this->load->library('word');
				$data['no_kontrak'] = $data['n_spk'];
				$datax['no_kontrak'] = $data['n_spk'];
				$datax['dept'] = $data['dept'];
				$datax['detail'] = $this->tool_model->loadDetailkontrak($data);
				if ($datax['detail'] == false) {
    				$this->load->view('global/laporan/laporan_kosongPDF',$data);
				}else{
					$this->load->view('spk/laporan/spk_trans2.2.php',$datax);
				}//$this->load->view('spk/laporan/laporan_spk_detailPDF',$data);	
			}else if ($data['report'] == '4') {
				$this->load->view('spk/laporan/laporan_spk_retensiPDF',$data);
			}
    	}
    }

	
	public function cetak_kontrak(){
		//read the entire string
		$id = $this->uri->segment(3);
		$strFind = array();
		$path = base_url().'/form/spk/TEKNIK3.docx';
		$str=file_get_contents($path);
		$i=0;
		$str = eregi_replace("%no_kontrak%","1235245",$str);
		
		//write the entire string
		file_put_contents('./form/spk/kontrak_replace.docx', $str);
		//echo "done";
	}
	
	public function transaksi_aktifitas_harian_kerja(){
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
			$data['open_posting']='true';
			$data['open']='true';
			$data['results'] = $this->spk_model->list_tahk($data,$batas,$start,$filter);
			$data['count'] = $this->spk_model->list_tahk($data,null,null,$filter);
			$jmldata = count($data['count']);

			$data['view'] = "spk/tahk.php";
			$data['sideMenu'] = "menu/menuSPK.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}
	public function form_tahk(){
		if($this->session->userdata('logged_in','npk')){
			$data['view'] = "spk/form_tahk.php";
			$data['sideMenu'] = "menu/menuSPK.php";
			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}
	public function load_spk(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['status_kontrak'] = $this->input->post('status_kontrak');

		$data['approved'] = $this->input->post('approved');
		$data = $this->spk_model->list_spk($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function load_spk_for_bahp(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['load_bahp'] = 'true';

		$data['approved'] = $this->input->post('approved');
		$data = $this->spk_model->list_spk($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	public function get_last_tahk(){
		$param['kode_pt'] = $this->uri->segment(3);
		$data = $this->spk_model->model_last_tahk($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	public function load_ppk_detail_for_tahk(){
		$data['no_ppk'] = $this->input->post('no_ppk');
		$data = $this->spk_model->list_ppk_detail_for_tahk($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	public function tahk_insert(){
		$data['kode_pt'] = $this->input->post('site-id');
		$data['site'] = $this->input->post('site-id');
		$data['jenis_kontrak']= $this->input->post('jenis_kontrak');
		$data['kode_lokasi']= $this->input->post('optionLokasi');
		$data['no_ppk']= $this->input->post('no_ppk');
		$data['tanggal_kontrak']= $this->input->post('tanggal_kontrak');
		$data['dept']= $this->input->post('dept');
		$data['tgl_mulai']= $this->input->post('tgl_mulai');
		$data['tgl_akhir']= $this->input->post('tgl_akhir');
		$data['kode_kontraktor']= $this->input->post('kode_kontraktor');
		$data['nama_proyek']= $this->input->post('nama_proyek');
		$data['no_tahk']= $this->input->post('no_tahk');
		$data['tanggal_tahk']= $this->input->post('tanggal_tahk');
		$data['lokasi_pekerjaan']= $this->input->post('lokasi_pekerjaan');
		$data['no_ppk']= $this->input->post('no_ppk');
		$data['no_kontrak']= $this->input->post('no_kontrak');
		$data['no_npk1']= $this->input->post('no_npk1');
		$data['no_npk2']= $this->input->post('no_npk2');
		$data['no_npk3']= $this->input->post('no_npk3');
		// $data['no_npk4']= $this->input->post('no_npk4');
		$data['grandTotal']= $this->tool_model->getAmount($this->input->post('grandTotal'));
		$data['sync'] = $this->input->post('sync');
		$type = $this->input->post('type');
		$dataDetail = array(
			'activity' => $this->input->post('activity'),
			'hid_activity' => $this->input->post('hid_activity'),
			'nama_pekerjaan' => $this->input->post('nama_pekerjaan'),
			'lokasi' => $this->input->post('lokasi'),
			'hid_lokasi' => $this->input->post('hid_lokasi'),
			'tm' => $this->input->post('tm'),
			'hid_tm' => $this->input->post('hid_tm'),
			
			'satuan' => $this->input->post('satuan'),
			'jumlah' => $this->input->post('jumlah'),
			'jumlah_tahk' => $this->input->post('jumlah_tahk'),
			'jumlah_sisa' => $this->input->post('jumlah_sisa'),
			'harga' => $this->input->post('harga'),
			'subtotal' => $this->input->post('subtotal'),
			'harga_tahk' => $this->input->post('harga_tahk'),
			'harga_sisa' => $this->input->post('harga_sisa'),
			'bulan_tanam' => $this->input->post('bulan_tanam'),
			'tahun_tanam' => $this->input->post('tahun_tanam'),
			'periode_panen' => $this->input->post('periode_panen')
		);	


		$table="spk.tahk_heading";
		$field_trans="tgl_tahk";
		$field_posting="tgl_posting_jurnal";
		$tgl_trans = $data['tanggal_tahk'];
		$kode_pt = $data['site'];
		$cek_post = $this->tool_model->cek_posting($table,$field_posting,$field_trans,$tgl_trans,$kode_pt);
		$cek_approval = $this->tool_model->cek_approval($data['no_tahk']);
		if($cek_approval){
			if($cek_post){
				if ($type == 'posting'){
					$cek = $this->spk_model->get_tahk_detail($data);
					if ($cek == false){				
						$output=array('output'=>'zero');
			 		}else{
						$sql = $this->spk_model->posting_tahk($data,$dataDetail,$status,$no_trans);
						if ($sql == true){
							$output=array('output'=>'posted');	
						}else{
							if ($status=='not_balance'){
								$output=array('output'=>'not_balance','no_trans'=>$no_trans);				
							}else if ($status=='empty_auto_jurnal'){
								$output=array('output'=>'empty_auto_jurnal','no_trans'=>$no_trans);				
							}else if ($status=='empty_activity'){
								$output=array('output'=>'empty_activity','no_trans'=>$no_trans);				
							}else if ($status=='waiting_approval'){
								$output=array('output'=>'waiting_approval','no_trans'=>$no_trans);				
							}else{
								$output=array('output'=>'false');
							}
							
						}
					}	

				}else{
					$tanggal_tahk = explode("/", $data['tanggal_tahk']);
					$tanggal_tahk_str = strtotime($tanggal_tahk[1]."/".$tanggal_tahk[0]."/".$tanggal_tahk[2]);
					$tgl_mulai = explode("/", $data['tgl_mulai']);
					$tgl_mulai_str = strtotime($tgl_mulai[1]."/".$tgl_mulai[0]."/".$tgl_mulai[2]);
					$tgl_akhir = explode("/", $data['tgl_akhir']);
					$tgl_akhir_str = strtotime($tgl_akhir[1]."/".$tgl_akhir[0]."/".$tgl_akhir[2]);

					if (($tanggal_tahk_str <= $tgl_akhir_str) && ($tanggal_tahk_str >= $tgl_mulai_str)){
					 	$sql = $this->spk_model->insert_tahk($data,$dataDetail);	

						if ($sql == true){
							$output=array('output'=>'true');	
						}else{
							$output=array('output'=>'false');
							
						}		
					}else{
						$output=array('output'=>'outdate');	
					}
				}
			}else{
				$output=array('output'=>'not_post');
			}
		}else{
			$output=array('output'=>'approved');
		}
		echo json_encode($output);
	}

	public function editFormTahk(){
		$datax['kode_pt'] = $this->uri->segment(3);
		$datax['site'] = $this->uri->segment(3);
		$datax['no_tahk'] = str_replace('_','/',$this->uri->segment(4));
		if($this->session->userdata('logged_in','npk')){			
			$data['site'] = $this->accounting_model->getSiteFullName($datax['kode_pt']);
			$qry = $this->spk_model->list_tahk($datax);
			foreach ($qry as $row){
				$data['kode_pt'] =  $row->kode_pt;
				$data['lokasi'] =  $row->kode_lokasi;
				$data['dept'] =  $row->kode_department;
				$data['jenis_kontrak'] =  $row->jenis_kontrak;
				$data['tgl_kontrak'] =  $row->tgl_kontrak;
				$data['no_spk'] =  $row->no_kontrak;
				$data['no_ppk'] =  $row->no_ppk;
				$data['kode_kontraktor'] =  $row->kode_kontraktor;
				$data['tgl_mulai'] =  $row->tgl_mulai;
				$data['tgl_akhir'] =  $row->tgl_akhir;
				$data['lokasi_pekerjaan'] =  $row->lokasi_pekerjaan;
				$data['nama_proyek'] =  $row->nama_proyek;	
				$data['total'] =  $row->nilai_total;
				$data['flag'] =  $row->flag;
				$data['nama_pt'] =  $row->nama_pt;	
				$data['nama_dept'] =  $row->nama_dept;	
				$data['nama_kontraktor'] =  $row->nama_kontraktor;
				$data['no_tahk'] =  $row->no_tahk;
				$data['tgl_tahk'] =  $row->tgl_tahk;
				$data['kode_npk1'] =  $row->kode_npk1;	
				$data['kode_npk2'] =  $row->kode_npk2;	
				$data['kode_npk3'] =  $row->kode_npk3;	

				$data['nama_npk1']   =  $row->nama_npk1;
				$data['nama_npk2']   =  $row->nama_npk2;
				$data['nama_npk3']   =  $row->nama_npk3;

				
			}

			$data['detail'] = $this->spk_model->get_tahk_detail($datax);
			if ($data['detail']){
				$data['countDetail'] =count($data['detail'] );	
			}
			$data['view'] = "spk/form_tahk.php";
			$data['sideMenu'] = "menu/menuSPK.php";

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function update_flag_tahk(){
		$no_tahk = $this->input->post('id1');
		$cek_approval = $this->tool_model->cek_approval($no_tahk);
			if($cek_approval){
			$result = $this->spk_model->update_tahk_flag($no_tahk);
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

	public function tahk_delete_detail(){
		$data['kode_activity'] =  str_replace('-','',$this->input->post('id1'));
		$data['kode_lokasi'] = $this->input->post('id2');
		$data['no_tahk'] = $this->input->post('id_heading');

		$result = $this->spk_model->tahk_detail_delete($data);
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	 public function delete_tahk(){
		$data['no_tahk']  = $this->input->post('id1');	
		$data['no_kontrak']  = $this->input->post('id2');		
		$cek = $this->spk_model->get_tahk_detail($data);

		if ($cek){
			$output=array('output'=>'isdetail');
 		}else{
			$sql = $this->spk_model->tahkDelete($data);
			if ($sql){
				
				$output=array('output'=>'true');
			}else{
				$output=array('output'=>'false');
			}
		}
		echo json_encode($output);


	}
	public function cetak_tahk(){
		$this->load->library('fpdf');
		$data['no_tahk'] = str_replace('_','/',$this->uri->segment(3));
		$data['firstlevel'] = $this->laporan_spk_model->firstlevelTAHK($data);
		$data['secondlevel'] = $this->laporan_spk_model->secondLevelTAHK($data);
		$data['is_w'] = $this->input->get('pencarian');
		$this->load->view('spk/laporan/spk_trans3',$data);
	}
	public function bahp(){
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
			$data['open']='true';
			$data['results'] = $this->spk_model->list_bahp($data,$batas,$start,$filter);
			$data['count'] = $this->spk_model->list_bahp($data,null,null,$filter);
			$jmldata = count($data['count']);

			$data['view'] = "spk/bahp.php";
			$data['sideMenu'] = "menu/menuSPK.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}
	public function form_bahp(){		
		$data['view'] = "spk/form_bahp.php";
		$data['sideMenu'] = "menu/menuSPK.php";
		$this->load->view('mainmenu',$data);
	}

	public function get_last_bahp(){
		$data['kode_pt'] = $this->uri->segment(3);
		$data = $this->spk_model->model_last_bahp($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function load_tahk_for_bapp(){
		$data['no_kontrak'] = $this->input->post('no_kontrak');
		$data['periode_a'] = $this->input->post('periode_a');
		$data['periode_b'] = $this->input->post('periode_b');
		//comment soalnya belum posting harian
		//$data['open_posting']='true';

		$data['approved']='true';
		$data = $this->spk_model->load_tahk_for_bapp($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function bahp_insert(){
		$data['kode_pt'] = $this->input->post('site-id');
		$data['jenis_kontrak']= $this->input->post('jenis_kontrak');
		$data['kode_lokasi']= $this->input->post('optionLokasi');
		$data['tanggal_bahp']= $this->input->post('tanggal_bahp');
		$data['dept']= $this->input->post('dept');
		$data['tanggal_mulai']= $this->input->post('tgl_mulai');
		$data['tanggal_akhir']= $this->input->post('tgl_akhir');
		$data['tanggal_awaltrans']= $this->input->post('tgl_awaltrans');
		$data['tanggal_akhirtrans']= $this->input->post('tgl_akhirtrans');
		$data['kode_kontraktor']= $this->input->post('kode_kontraktor');
		$data['nama_proyek']= $this->input->post('nama_proyek');
		$data['no_tahk']= $this->input->post('no_tahk');
		$data['tanggal_tahk']= $this->input->post('tanggal_tahk');
		$data['lokasi_pekerjaan']= $this->input->post('lokasi_pekerjaan');
		$data['no_ppk']= $this->input->post('no_ppk');
		$data['no_kontrak']= $this->input->post('no_kontrak');
		$data['no_bahp']= $this->input->post('no_bahp');
		$data['periode_a']= $this->input->post('tgl_awaltrans');
		$data['periode_b']= $this->input->post('tgl_akhirtrans');
		$data['no_npk1']= $this->input->post('no_npk1');
		$data['no_npk2']= $this->input->post('no_npk2');
		$data['no_npk3']= $this->input->post('no_npk3');
		$data['no_npk4']= $this->input->post('no_npk4');
		$data['no_npk5']= $this->input->post('no_npk5');
		$data['no_npk6']= $this->input->post('no_npk6');
		$data['grandTotal']= $this->tool_model->getAmount($this->input->post('grandTotal'));
		$data['total_final']= $this->tool_model->getAmount($this->input->post('total_final'));
		$data['uang_muka']= $this->tool_model->getAmount($this->input->post('uang_muka'));
		$data['total_retensi']= $this->tool_model->getAmount($this->input->post('total_retensi'));
		$data['pot_solar']= $this->tool_model->getAmount($this->input->post('pot_solar'));
		$data['sync'] = $this->input->post('sync');

		$dataDetail = array(
			'activity' => $this->input->post('activity'),
			'hid_activity' => $this->input->post('hid_activity'),
			'nama_pekerjaan' => $this->input->post('nama_pekerjaan'),
			'lokasi' => $this->input->post('lokasi'),
			'hid_lokasi' => $this->input->post('hid_lokasi'),
			'tm' => $this->input->post('tm'),
			'hid_tm' => $this->input->post('hid_tm'),
			'satuan' => $this->input->post('satuan'),
			'jumlah' => $this->input->post('jumlah'),
			'jumlah_bahp' => $this->input->post('jumlah_bapp'),
			'jumlah_sisa' => $this->input->post('jumlah_sisa'),
			'harga' => $this->input->post('harga'),
			'subtotal' => $this->input->post('subtotal'),
			'harga_bahp' => $this->input->post('harga_bapp'),
			'harga_sisa' => $this->input->post('harga_sisa'),
			'bulan_tanam' => $this->input->post('bulan_tanam'),
			'tahun_tanam' => $this->input->post('tahun_tanam'),
			'periode_panen' => $this->input->post('periode_panen'),
		);	

	 	$cek_approval = $this->tool_model->cek_approval($data['no_bahp']);
		if($cek_approval){
		 	$tanggal_bahp = explode("/", $data['tanggal_bahp']);
			$tanggal_bahp_str = strtotime($tanggal_bahp[1]."/".$tanggal_bahp[0]."/".$tanggal_bahp[2]);
			$tgl_mulai = explode("/", $data['tanggal_mulai']);
			$tgl_mulai_str = strtotime($tgl_mulai[1]."/".$tgl_mulai[0]."/".$tgl_mulai[2]);
			$tgl_akhir = explode("/", $data['tanggal_akhir']);
			$tgl_akhir_str = strtotime($tgl_akhir[1]."/".$tgl_akhir[0]."/".$tgl_akhir[2]);

		//bahp bisa diluar periode kontrak
		//if (($tanggal_bahp_str <= $tgl_akhir_str) && ($tanggal_bahp_str >= $tgl_mulai_str)){
			$sql = $this->spk_model->insert_bahp($data,$dataDetail);
			if ($sql == true){
				$output=array('output'=>'true');	
			}else{
				$output=array('output'=>'false');
				
			}	
		}else{
			$output=array('output'=>'approved');
		}
		// }else{
		// 	$output=array('output'=>'outdate');	
		// }	
	
		echo json_encode($output);
	}

	public function editFormBahp(){
		$datax['kode_pt'] = $this->uri->segment(3);
		$datax['site'] = $this->uri->segment(3);
		$datax['no_bahp'] = str_replace('_','/',$this->uri->segment(4));
		if($this->session->userdata('logged_in','npk')){			
			$data['site'] = $this->accounting_model->getSiteFullName($datax['kode_pt']);
			$qry = $this->spk_model->list_bahp($datax);
			foreach ($qry as $row){
				$data['kode_pt'] =  $row->kode_pt;
				$data['lokasi'] =  $row->kode_lokasi;
				$data['dept'] =  $row->kode_department;
				$data['jenis_kontrak'] =  $row->jenis_kontrak;
				$data['tgl_kontrak'] =  $row->tgl_kontrak;
				$data['no_spk'] =  $row->no_kontrak;
				$data['no_ppk'] =  $row->no_ppk;
				$data['kode_kontraktor'] =  $row->kode_kontraktor;
				$data['tgl_mulai'] =  $row->tgl_mulai;
				$data['tgl_akhir'] =  $row->tgl_akhir;
				$data['tgl_awaltrans'] =  $row->tgl_mulaibahp;
				$data['tgl_akhirtrans'] =  $row->tgl_akhirbahp;
				$data['nama_proyek'] =  $row->nama_proyek;	
				$data['total'] =  $row->nilai_total;
				$data['flag'] =  $row->flag;
				$data['nama_pt'] =  $row->nama_pt;	
				$data['nama_dept'] =  $row->nama_dept;	
				$data['nama_kontraktor'] =  $row->nama_kontraktor;
				$data['no_bahp'] =  $row->no_bapp;
				$data['tgl_bahp'] =  $row->tgl_bapp;
				$data['lokasi_pekerjaan'] =  $row->lokasi_pekerjaan;
				$data['total_retensi'] =  $row->nilai_total_retensi;
				$datax['no_kontrak'] = $row->no_kontrak;
				$data['kode_npk1'] =  $row->kode_npk1;	
				$data['kode_npk2'] =  $row->kode_npk2;	
				$data['kode_npk3'] =  $row->kode_npk3;	
				$data['kode_npk4'] =  $row->kode_npk4;	
				$data['kode_npk5'] =  $row->kode_npk5;	
				$data['kode_npk6'] =  $row->kode_npk6;	
				$data['nama_npk1']   =  $row->nama_npk1;
				$data['nama_npk2']   =  $row->nama_npk2;
				$data['nama_npk3']   =  $row->nama_npk3;
				$data['nama_npk4']   =  $row->nama_npk4;
				$data['nama_npk5']   =  $row->nama_npk5;
				$data['nama_npk6']   =  $row->nama_npk6;
				$data['total_final']   =  $row->grand_total;
				$data['uang_muka']   =  $row->uang_muka;
				$data['persen_retensi']   =  $row->persen_retensi;
				$data['solarnya'] = $row->solarnya;
			}

			$data['detail'] = $this->spk_model->get_bahp_detail($datax);
			if ($data['detail']){
				$data['countDetail'] =count($data['detail'] );	
			}
			$data['view'] = "spk/form_bahp.php";
			$data['sideMenu'] = "menu/menuSPK.php";

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function update_flag_bahp(){

		$no_bahp = $this->input->post('id1');
		$no_kontrak = $this->input->post('id2');
		$cek_approval = $this->tool_model->cek_approval($no_bahp);
			if($cek_approval){
			$result = $this->spk_model->update_bahp_flag($no_bahp,$no_kontrak);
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

	public function deleteBahpBarisSeluruh(){
		$no_bahp = $this->input->post('id1');
		$sql = $this->spk_model->deleteDetailBahp($no_bahp);
		
		if ($sql){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}		
	
		echo json_encode($output);
	}

	public function delete_bahp(){
		$data['no_bahp']  = $this->input->post('id1');	
		$data['uang_muka']  = $this->input->post('id2');		
		$cek = $this->spk_model->get_bahp_detail($data);

		if ($cek){
			$output=array('output'=>'isdetail');
 		}else{
			$sql = $this->spk_model->bahpDelete($data);
			if ($sql){
				
				$output=array('output'=>'true');
			}else{
				$output=array('output'=>'false');
			}
		}
		echo json_encode($output);
	}
	public function cetak_bahp(){
		$this->load->library('fpdf');
		$data['no_bahp'] = str_replace('_','/',$this->uri->segment(3));
		$data['firstlevel'] = $this->laporan_spk_model->firstlevelBAHP($data);
		$data['secondlevel'] = $this->laporan_spk_model->secondLevelBAHP($data);
		$data['is_w'] = $this->input->get('pencarian');
		$this->load->view('spk/laporan/spk_trans4',$data);
	}
	public function report_tahk(){
		$data['view'] = "spk/laporan/report_tahk.php";
		$data['sideMenu'] = "menu/menuSPK.php";

		$this->load->view('mainmenu',$data);
	}
	public function load_tahk(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->spk_model->list_tahk($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	public function cetak_rpt_tahk(){
		//print_r($this->input->post('aksi'));
		//die();
		$this->load->library('fpdf');
		$data['export'] = $this->input->post('export'); 
		$aksi = $this->input->post('aksi');
		$data['kode_pt'] = $this->input->post('input-site-id');
		$data['no_tahk'] = $this->input->post('tahk-id');
		$data['no_kontrak'] = $this->input->post('spk-id');
		$data['kode_kontraktor'] = $this->input->post('kontraktor-id');
		$data['jenis_pekerjaan'] = $this->input->post('pekerjaan-id');
		$data['dept'] = $this->input->post('dept-id');
		$data['tgl_tahk_a'] = $this->input->post('date1');
		$data['tgl_tahk_b'] = $this->input->post('date2');
		// $data['tgl_kontrak_a'] = $this->input->post('date3');
		// $data['tgl_kontrak_b'] = $this->input->post('date4');
		$data['status_kontrak'] = $this->input->post('statuontrak');
		$data['stsbayar'] = $this->input->post('stsbayar');
		$data['lokasi_pekerjaan'] = $this->input->post('lokasi_pekerjaan');
		$aksi = $this->input->post('aksi');
		$data['site_id']=$data['kode_pt'];
		$data['site_name'] = $this->accounting_model->model_list_accounting_pt_name($data);
		
		
		if ($aksi == '1'){
			$data['firstlevel'] = $this->laporan_spk_model->firstlevelRptTAHK($data);
			$data['secondlevel'] = $this->laporan_spk_model->secondLevelRptTAHK($data);
			$this->load->view('spk/laporan/spk_rpt3.1.php',$data);
		}else if ($aksi=='2'){
			$data['firstlevel'] = $this->laporan_spk_model->firstlevelRptTAHK($data);
			$data['secondlevel'] = $this->laporan_spk_model->secondLevelRptTAHK($data);
			$data['thirdlevel'] = $this->laporan_spk_model->thirdLevelRptTAHK($data);
			$this->load->view('spk/laporan/spk_rpt3.2.php',$data);
		}else if ($aksi=='3'){
			$data['firstlevel'] = $this->laporan_spk_model->firstlevelDeptTAHK($data);
			$data['secondlevel'] = $this->laporan_spk_model->thirdLevelRptTAHK($data);
			$this->load->view('spk/laporan/spk_rpt3.3.php',$data);
		}
		
	}

	public function report_bahp(){
		$data['view'] = "spk/laporan/report_bahp.php";
		$data['sideMenu'] = "menu/menuSPK.php";

		$this->load->view('mainmenu',$data);
	}
	public function cetak_rpt_bahp(){

		$this->load->library('fpdf');
		$data['export'] = $this->input->post('export');
		$data['kode_pt'] = $this->input->post('input-site-id');
		$data['no_bahp'] = $this->input->post('bahp-id');
		$data['no_kontrak'] = $this->input->post('spk-id');
		$data['kode_kontraktor'] = $this->input->post('kontraktor-id');
		$data['jenis_pekerjaan'] = $this->input->post('pekerjaan-id');
		$data['dept'] = $this->input->post('dept-id');
		$data['tgl_bahp_a'] = $this->input->post('date1');
		$data['tgl_bahp_b'] = $this->input->post('date2');
		// $data['tgl_kontrak_a'] = $this->input->post('date3');
		// $data['tgl_kontrak_b'] = $this->input->post('date4');
		$data['status_kontrak'] = $this->input->post('statuontrak');
		$data['stsbayar'] = $this->input->post('stsbayar');
		$data['lokasi_pekerjaan'] = $this->input->post('lokasi_pekerjaan');
		$aksi = $this->input->post('aksi');
		$data['site_id']=$data['kode_pt'];
		$data['site_name'] = $this->accounting_model->model_list_accounting_pt_name($data);
		
		if ($aksi == '1'){
			$data['firstlevel'] = $this->laporan_spk_model->firstlevelRptBAHP($data);
			$data['secondlevel'] = $this->laporan_spk_model->secondLevelRptBAHP($data);
			$this->load->view('spk/laporan/spk_rpt4.1.php',$data);
		}else if ($aksi=='2'){
			$data['firstlevel'] = $this->laporan_spk_model->firstlevelRptBAHP($data);
			$data['secondlevel'] = $this->laporan_spk_model->secondLevelRptBAHP($data);
			$data['thirdlevel'] = $this->laporan_spk_model->thirdLevelRptBAHP($data);
			$this->load->view('spk/laporan/spk_rpt4.2.php',$data);
		}else if ($aksi=='3'){
			$data['firstlevel'] = $this->laporan_spk_model->firstlevelDeptBAHP($data);
			$data['secondlevel'] = $this->laporan_spk_model->thirdLevelRptBAHP($data);
			$this->load->view('spk/laporan/spk_rpt4.3.php',$data);
		}
		
	}
	public function spk_delete_detail(){
		$data['no_spk'] = $this->input->post('id_heading1');
		$data['no_ppk'] = $this->input->post('id_heading2');
		$data['kode_activity'] = $this->input->post('id1');
		$sql = $this->spk_model->deleteDetailSpk($data);
		
		if ($sql){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}		
	
		echo json_encode($output);
	}
	public function cetak_spk_kontrak(){
		$this->load->library('word');
		$data['no_kontrak'] = str_replace('_','/',$this->uri->segment(3));
		$datax['no_kontrak'] = str_replace('_','/',$this->uri->segment(3));
		$datax['dept'] = $this->uri->segment(4);
		$datax['jenis'] = $this->uri->segment(5);
		$datax['detail'] = $this->spk_model->loadDetailkontrak($data);
	
		$this->load->view('spk/laporan/spk_trans2.2.php',$datax);
	}
	public function backup(){
		$data['site'] = $this->accounting_model->fetch_site_data();
		$data['view'] = "spk/form_backup.php";
		$data['sideMenu'] = "menu/menuSPK.php";	
		$this->load->view('mainmenu',$data);
	}

	public function restore(){
		$data['view'] = "spk/form_restore.php";
		$data['sideMenu'] = "menu/menuSPK.php";	
		$this->load->view('mainmenu',$data);
	}
	public function load_bahp(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->spk_model->list_bahp($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	public function backup_proses(){
		$data['site'] = $this->input->post('site');
		$data['modul'] = $this->input->post('modul');
		$data['periode1'] = $this->input->post('periodeAwal');
		$data['periode2'] = $this->input->post('periodeAkhir');	
		$data['kode_kontraktor'] = $this->input->post('kode_kontraktor');	
		$data['no_ppk'] = $this->input->post('no_ppk');	
		$data['no_kontrak'] = $this->input->post('no_kontrak');	
		$data['no_bahp'] = $this->input->post('no_bahp');	
		$sql = $this->tool_model->backup_spk($data);
		if ($sql){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
			$this->master->log('Backup spk');
		}
		echo json_encode($output);	
	}
	public function get_list_bahp_open(){
		$data['kode_pt']=$this->uri->segment(3);
		$data['open']='true';
		$data['approved']='true';

		$data = $this->spk_model->list_bahp($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_bahp_detail($param){
		$data['no_bahp']  = $this->input->post('no_bahp');	
		$data['no_kontrak']  = $this->input->post('no_kontrak');
		if($param == 1) {
			$data = $this->spk_model->get_bahp_detail_pp($data);
		} else {
			$data = $this->spk_model->get_bahp_detail_jm($data);
		}		

		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_retensi(){
			
		$data['no_kontrak']  = $this->input->post('no_kontrak');		
		$data = $this->spk_model->get_retensi_pp($data);

		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_list_bahp_open_retensi(){
		if(empty($_POST)){
			$data['kode_pt']=$this->uri->segment(3);
			$data['open_retensi']='true';
		} else {
			$data['no_spk']  = $this->input->post('no_spk');
			$data['kode_pt'] = $this->input->post('kode_pt');
			$data['open_retensi']='true';
		}

		$data = $this->spk_model->list_retensi($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	//pragma mark setup authorisasi
	public function setup_authorisasi(){
		$data['view'] = "spk/setup_authorisasi.php";
		$data['sideMenu'] = "menu/menuSPK.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function get_authorisasi_detail(){
		$data['k_pt'] = $this->input->post('k_pt');
		$data['lok'] = $this->input->post('lok');
		$data = $this->spk_model->model_authorisasi_detail($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_detail_authorisasi(){
		$method = $this->input->post('method');
		$param['k_pt'] = $this->input->post('input-site-id');
		$param['k_lokasi'] = $this->input->post('optionLokasi');
		$param['kode'] = $this->input->post('kode');
		$param['npk1'] = $this->input->post('f_npk');
		$param['npk2']= $this->input->post('s_npk');
		$status="";

		if ($method == 'insert:all') {
			$result = $this->spk_model->model_proses_authorisasi($param);
		}else if($method == 'insert:row'){
			$result = $this->spk_model->model_insert_authorisasi($param,$status);
		}else if($method == 'update'){
			$result = $this->spk_model->model_update_authorisasi($param,$status);
		}else if($method == 'delete'){
			$result = $this->spk_model->model_delete_authorisasi($param,$status);
		}else{
			$result = "";
		}

		if ($result){
			$output=array('output'=>'true');	
		}else{
			if($status == "kode-used"){
				$output=array('output'=>'kode-used');
			}else{
				$output=array('output'=>'fail');
			}
		}
		echo json_encode($output);
	}

	public function cetak_authorisasi(){
    	$this->load->library('fpdf');
    	$data['site'] = $this->input->get('input-site-id');
    	$data['k_lokasi'] = $this->input->get('optionLokasi');
    	$data['site_name'] = $this->accounting_model->getSiteFullName($data['site']);
    	$data['result'] = $this->laporan_spk_model->model_laporan_authorisasi($data);
    	if ($data['site_name'] == false || $data['result'] == false ) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
			$this->load->view('spk/laporan/laporan_authorisasiPDF',$data);	
    	}
    }

    public function load_ppk_detail_for_bahp(){
		$data['no_spk'] = $this->input->post('no_spk');
		$data = $this->spk_model->list_ppk_detail_for_bahp($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	 public function delete_spk(){
		$data['no_kontrak']  = $this->input->post('id1');
		$data['no_ppk']  = $this->input->post('id2');		
		$cek = $this->spk_model->get_spk_detail($data);

		if ($cek){
			$output=array('output'=>'isdetail');
 		}else{
			$sql = $this->spk_model->spkDelete($data);
			if ($sql){
				
				$output=array('output'=>'true');
			}else{
				$output=array('output'=>'false');
			}
		}
		echo json_encode($output);


	}

	public function bahp_delete_detail(){
		$data['kode_activity'] =  str_replace('-','',$this->input->post('id1'));
		$data['kode_lokasi'] = $this->input->post('id2');
		$data['no_bahp'] = $this->input->post('id_heading');

		$result = $this->spk_model->bahp_detail_delete($data);
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	 public function posting_all_tahk(){
    	$data['detail'] = $this->accounting_model->list_periode_akuntansi();
		$data['view'] = "spk/posting_all_tahk.php";
		$data['sideMenu'] = "menu/menuSPK.php";
	
		$this->load->view('mainmenu',$data);

	}

	public function post_tahk_seluruh(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$param['id_posting'] = $this->input->post('id_posting');
		$param['sampaiTanggal'] = $this->input->post('sampaiTanggal');
		$awal=0;
     	$akhir=count($data['kode_pt']) - 1;

     	$condition=true;
		for ($i = $awal ; $i <= $akhir ; $i++){
			$param['site'] = $data['kode_pt'][$i];
			$param['kode_pt'] = $data['kode_pt'][$i];
			$dataDetail="";
			$status="";
			$no_trans="";
			$sql = $this->spk_model->posting_tahk($param,$dataDetail,$status,$no_trans);

			if ($status=='not_balance' || $status=='empty_auto_jurnal' || $status=='empty_activity' || $status=='waiting_approval'){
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

	public function get_list_spk_dp_open(){
		$data['kode_pt']=$this->uri->segment(3);
		$data = $this->spk_model->list_spk_dp_for_pp($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function report_harga_kontraktor(){
		$data['site'] = $this->accounting_model->fetch_site_data();
		$data['view'] = "spk/report_harga_kontraktor.php";
		$data['sideMenu'] = "menu/menuSPK.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function retensi(){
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
			$data['open']='true';
			$data['results'] = $this->spk_model->fetch_data_retensi($data,$batas,$start,$filter);
			$data['count'] = $this->spk_model->fetch_data_retensi($data,null,null,$filter);
			$jmldata = count($data['count']);

			$data['view'] = "spk/retensi.php";
			$data['sideMenu'] = "menu/menuSPK.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function form_retensi(){
		if($this->session->userdata('logged_in','npk')){
			$data['view'] = "spk/form_retensi.php";
			$data['sideMenu'] = "menu/menuSPK.php";
			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function get_no_spk(){
		$param['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->spk_model->model_list_no_spk($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_last_retensi(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);
			$this->spk_model->model_last_retensi($site_id);
		}else{
			$this->load->view('index');
		}
	}

	public function get_heading_bahp_by_spk(){
		$no_spk = $this->uri->segment(3);
		$this->spk_model->model_bahp_by_spk($no_spk);
	}

	public function trans_retensi(){
    	$method = $this->input->post('method');
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['tgl_retensi'] = $this->input->post('tgl_retensi');
		$data['no_spk'] = $this->input->post('no_spk');
		$data['lokasi'] = $this->input->post('optionLokasi');
		$data['no_retensi'] = $this->input->post('no_retensi');
		
		$data['total_bahp'] = $this->tool_model->getAmount($this->input->post('total_bahp'));
		$data['total_retensi'] = $this->tool_model->getAmount($this->input->post('total_retensi'));

		$data['kode_npk1'] = $this->input->post('kode_npk1');
		$data['kode_npk2'] = $this->input->post('kode_npk2');
		$data['kode_npk3'] = $this->input->post('kode_npk3');
		$data['kode_npk4'] = $this->input->post('kode_npk4');
		$data['kode_npk5'] = $this->input->post('kode_npk5');

		$data['no_bahp'] = $this->input->post('nobahp');
		$data['kode_hidden'] = $this->input->post('hid_nobahp');
		$data['jml_bahp'] = $this->input->post('jml_bahp');
		
		$status='';
		$cek_approval = $this->tool_model->cek_approval($data['no_do']);
		if($cek_approval){
			if($method == 'insert:all'){
				$result = $this->spk_model->model_proses_retensi($data);
			}else if($method == 'update'){
				$result = $this->spk_model->model_update_retensi($data);		
			}else if($method == 'hapus'){
				$result = $this->spk_model->model_hapus_retensi($data);
			}else if($method == 'delete'){
				$result = $this->spk_model->model_delete_retensi($data);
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

	public function editRetensi(){
		$data['kode_pt'] = $this->uri->segment(3);
		$data['site_id'] = $data['kode_pt'];
		$data['no_retensi'] = str_replace('_','/',$this->uri->segment(4));
		//list do
		$data['site'] = $this->accounting_model->getSiteFullName($data['site_id']);
		$site_fullname = $this->accounting_model->model_list_accounting_pt_name($data);
		$data['site_fullname'] = "";
		foreach ($site_fullname as $fullname_site){
			$data['site_fullname'] = $fullname_site->nama_pt;
		}
		
		$retensi_heading = $this->spk_model->model_retensi_heading($data['kode_pt'],$data['no_retensi']);
		foreach ($retensi_heading as $heading){
			$dt = new DateTime($heading->tgl_retensi);
			$data['tgl_retensi']   = $dt->format('d/m/Y');
			$data['no_spk']        = $heading->no_kontrak;
			$data['total_bahp']    = $heading->total_bahp;
			$data['total_retensi'] = $heading->total_retensi;
			$data['kode_npk1'] 	   = $heading->kode_npk1;
			$data['kode_npk2'] 	   = $heading->kode_npk2;
			$data['kode_npk3'] 	   = $heading->kode_npk3;
			$data['kode_npk4'] 	   = $heading->kode_npk4;
			$data['kode_npk5'] 	   = $heading->kode_npk5;
			$data['nama_npk1'] 	   = $heading->nama_npk1;
			$data['nama_npk2'] 	   = $heading->nama_npk2;
			$data['nama_npk3'] 	   = $heading->nama_npk3;
			$data['nama_npk4'] 	   = $heading->nama_npk4;
			$data['nama_npk5'] 	   = $heading->nama_npk5;
			$data['h_flag']   	   = $heading->flag;
			$data['terbilang']     = $this->tool_model->to_text($data['total_retensi']);
		}

		$data['countDetail']=0;
		$data['detail'] = $this->spk_model->model_retensi_detail($data['kode_pt'],$data['no_retensi']);
		if ($data['detail']){
			$data['countDetail'] =count($data['detail'] );	
		}
		
		$data['view'] = "spk/form_retensi.php";
		$data['sideMenu'] = "menu/menuSpk.php";

		$this->load->view('mainmenu',$data);
	}

	public function cetak_retensi(){
    	if(empty($_POST)){
    		$data['kode_pt'] = $this->uri->segment(3);
    		$data['no_retensi'] =  str_replace('_','/',$this->uri->segment(4));
    		$data['is_w'] = $this->input->get('pencarian');
    	}else{
	    	$data['kode_pt'] = $this->input->post('kode_pt');
	    	$data['no_retensi'] =  $this->input->post('no_retensi');	
	    }
	    $data['judul'] = 'Transaksi Retensi';
	    	
    	$data['result'] = $this->laporan_spk_model->model_laporan_retensi($data);

    	if ($data['result'] == false ) {
    		$this->load->library('fpdf');
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->library('fpdf');
    		$this->load->view('spk/laporan/laporan_retensiPDF',$data);	
    	}
    }

    public function detail_tk(){
		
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

		$jmldata=$this->spk_model->record_count_tk($filter);
		$data['results'] = $this->spk_model->fetch_data_tk($batas,$start,$filter);

		$data['view'] = "spk/detail_tk.php";
		$data['sideMenu'] = "menu/menuSPK.php";
		$data['jmlhalaman']=ceil($jmldata/$batas);

		$this->load->view('mainmenu',$data);
	}

	public function get_last_tk(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);
			$this->spk_model->model_last_tk($site_id);
		}else{
			$this->load->view('index');
		}
	}

	public function edit_detail_tk(){
		$data['site_id'] = $this->uri->segment(3);
		$data['no_transaksi'] = str_replace('_','/',$this->uri->segment(4));
		$data['is_report'] = 'no';
		$data['site'] = $this->accounting_model->getSiteFullName($data['site_id']);
		$site_fullname = $this->accounting_model->model_list_accounting_pt_name($data);
		$data['site_fullname'] = "";
		foreach ($site_fullname as $fullname_site){
			$data['site_fullname'] = $fullname_site->nama_pt;
		}

		$tk_heading = $this->spk_model->model_trans_tk($data);
		foreach ($tk_heading as $heading){
			$data['tgl_tutup_kontrak'] = $heading->tgl_tutup_kontrak;
			$data['no_kontrak'] = $heading->no_kontrak;
			$data['tgl_kontrak'] = $heading->tgl_kontrak;
			$data['tgl_mulai'] = $heading->tgl_mulai;
			$data['tgl_akhir'] = $heading->tgl_akhir;
			$data['lama_retensi'] = $heading->lama_retensi;
			$data['lama_retensi_kontrak'] = $heading->lama_retensi_kontrak;	
			$data['k_kontraktor'] = $heading->kode_kontraktor;	
			$data['n_kontraktor'] = $heading->nama_kontraktor;	
			$data['k_pekerjaan'] = $heading->kelompok;	
			$data['n_pekerjaan'] = $heading->nama_kelompok;	
			$data['n_proyek'] = $heading->nama_proyek;
			$data['t_head'] = $heading->total_kontrak;
			$data['t_head_bahp'] = $heading->total_bahp;
			$data['kode_npk1'] = $heading->kode_npk1;
			$data['kode_npk2'] = $heading->kode_npk2;
			$data['kode_npk3'] = $heading->kode_npk3;
			$data['kode_npk4'] = $heading->kode_npk4;
			$data['kode_npk5'] = $heading->kode_npk5;
			$data['nama_npk1'] = $heading->nama_npk1;
			$data['nama_npk2'] = $heading->nama_npk2;
			$data['nama_npk3'] = $heading->nama_npk3;
			$data['nama_npk4'] = $heading->nama_npk4;
			$data['nama_npk5'] = $heading->nama_npk5;
			$data['h_flag'] = $heading->flag;
			$data['tgl_posting'] = $heading->tgl_posting;
			$data['terbilang'] = $this->tool_model->to_text($data['t_head']);//terbilang2
			$data['terbilang2'] = $this->tool_model->to_text($data['t_head_bahp']);
		}
		
		$data['view'] = "spk/trans_tutup_kontrak.php";
		$data['sideMenu'] = "menu/menuSPK.php";

		$this->load->view('mainmenu',$data);
	}

	public function cetak_tk(){
		$this->load->library('fpdf');
		$data['no_transaksi'] = str_replace('_','/',$this->uri->segment(3));
		$data['result'] = $this->spk_model->model_trans_tk($data);
		$data['is_w'] = $this->input->get('pencarian');
		$this->load->view('spk/laporan/tutup_kontrak',$data);
	}

	public function get_no_spk_for_retensi(){
		$param['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->spk_model->model_list_no_spk_retensi($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

}