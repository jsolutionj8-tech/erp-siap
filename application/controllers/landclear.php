<?php
session_start(); //we need to start session in order to access it through CI
Class Landclear extends CI_Controller {
	function __construct() {
        parent::__construct();
        $this->load->model("accounting_model");
        $this->load->model("payroll_model");
        $this->load->model('user');
        $this->load->model("landclear_model");
        $this->load->model("laporan_landclearing");
        $this->load->model("tool_model");
        $this->load->model("master");
		// if( ! ini_get('date.timezone') )
		// {
			date_default_timezone_set('Asia/Jakarta');
		//}
}
	public function index(){
		$data = array(
				'view'=> 'landclear/indexLC.php',
				'sideMenu'=>'menu/menuLC.php'
		);
		
		$this->load->view('mainmenu',$data);
	}

	public function master_blok(){
		$data['site'] = $this->accounting_model->fetch_site_data();
		$data['afdelling'] = $this->landclear_model->getAfdelling($data);

		//$data['marihat'] = $this->landclear_model->getStandarMarihat('');

		$data['view'] = "landclear/master_blok.php";
		$data['sideMenu'] = "menu/menuLC.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function getUmurTahunTanam(){
		$data['site'] = $this->uri->segment(3);
		$data = $this->landclear_model->getStandarMarihat($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_master_blok(){		
		$site = $this->uri->segment(3);

		if ($site != '') {
			$data['site'] = $this->uri->segment(3);
			$data['site2'] = '';
			$data['afdelling'] = '';
			$data['bulan'] = '';
			$data['tahun'] = '';
			$data['kode_identitas'] = '';
		}else{
			
			$data['site'] = $this->input->post('site');
			$data['site2'] = $this->input->post('input-site-id');
			$data['afdelling'] = $this->input->post('afdelling');
			$data['bulan'] = $this->input->post('bulan');
			$data['tahun'] = $this->input->post('tahun');
			$data['kode_identitas'] = $this->input->post('optionLokasi');	
			$data['tm'] = $this->input->post('tm');
		}

		$data = $this->landclear_model->getMasterBlok($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	
	public function prosesPotensiperTahun(){
		$data['site'] = $this->input->post('site');
		$data['bulan_panen'] = $this->input->post('bulan_panen');
		$data['tahun_panen'] = $this->input->post('tahun_panen');
		$data['afdelling'] = $this->input->post('afdelling');
		$data['perhitungan'] = $this->input->post('perhitungan');
		$data['kode_blok'] = '';
		$data['bulan_tanam'] = '';
		$data['tahun_tanam'] = '';
		$result = $this->landclear_model->transaksiPotensi($data);
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	public function prosesPotensiSeluruh(){
		$data['site'] = $this->input->post('site');
		$data['afdelling'] = $this->input->post('afdelling');
		$data['perhitungan'] = $this->input->post('perhitungan');
		$data['bulan_tanam'] = $this->input->post('bulan_tanam');
		$data['tahun_tanam'] = $this->input->post('tahun_tanam');
		$data['kode_blok'] = $this->input->post('kode_blok');
		$hari = 1;
		$umurTanam = $this->landclear_model->getStandarMarihat($data);
		$data['tahun_panen'] = -2;
		
		foreach ($umurTanam as $row){				
			$data['bulan_panen'] = $row->umur_bulan_awal;
			$data['hari'] = $hari;
			$result = $this->landclear_model->transaksiPotensi($data);
			$data['tahun_panen']++;

			
			$hari = $hari + 365 ; 

		}
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	public function cetakMasterBlok(){
		$this->load->library('fpdf');
		$data['site'] = $this->input->post('site_id');
		$data['afdelling'] = $this->input->post('input-afdeling');
		$data['bulan_panen'] = $this->input->post('bulan-panen');
		$data['tahun_panen'] = $this->input->post('tahun-panen');
		$data['site_name'] = $this->input->post('site_name');
		$data['tahunRepPotensi'] = $this->input->post('tahunRepPotensi');
		$data['perhitungan'] = $this->input->post('perhitungan');

		$data['tipe'] = $this->input->post('aksi');

		// echo "TIPE ".$data['tipe'];
		// dd();
		if ($data['tipe'] == '1'){
			$data['grupAfdelling'] = $this->laporan_landclearing->groupAfdelling($data);
			$data['grupPeriode'] = $this->laporan_landclearing->groupPeriode($data);
			$data['firstLevel'] = $this->laporan_landclearing->firstlevel_perAfdelling($data);
			$data['judul'] = 'Master Blok';
		    $this->load->view('landclear/cetakBlokPerAfdelling.php',$data);
		}else if($data['tipe'] == '2'){
			$data['firstLevel'] = $this->laporan_landclearing->firstLevel_perTahun($data);
			$data['secondLevel'] = $this->laporan_landclearing->secondLevel_perTahun($data);

			$data['judul'] = 'Master Blok';
		    $this->load->view('landclear/cetakBlokPerTahun.php',$data);
		}else if($data['tipe'] == '3'){
			$data['grupAfdelling'] = $this->laporan_landclearing->groupAfdelling($data);
			$data['firstLevel'] = $this->laporan_landclearing->potensiVsRrealisasi($data);
			$data['judul'] = 'Master Blok';
		    $this->load->view('landclear/cetakPVR.php',$data);
		}else if($data['tipe'] == '4'){
			$data['grupAfdelling'] = $this->laporan_landclearing->groupAfdelling($data);
			$data['firstLevel'] = $this->laporan_landclearing->potensiVsRrealisasi($data);
			$data['judul'] = 'Master Blok';
		    $this->load->view('landclear/cetakPotensi.php',$data);	
		}else if($data['tipe'] == '5'){
			$data['grupAfdelling'] = $this->laporan_landclearing->groupAfdelling($data);
			$data['firstLevel'] = $this->laporan_landclearing->jumlah_pokok($data);
			$data['judul'] = 'Master Blok';
		    $this->load->view('landclear/lc_master5.3.php',$data);	
		}else if($data['tipe'] == '6'){
			$data['grupAfdelling'] = $this->laporan_landclearing->groupAfdelling($data);
			$data['firstLevel'] = $this->laporan_landclearing->jumlah_luas($data);
			$data['judul'] = 'Master Blok';
		    $this->load->view('landclear/lc_master5.4.php',$data);	
		}else if($data['tipe'] == '7'){
			$data['grupAfdelling'] = $this->laporan_landclearing->groupAfdelling($data);
		$data['firstLevel'] = $this->laporan_landclearing->tahun_tanam($data);
			$data['judul'] = 'Master Blok';
		    $this->load->view('landclear/lc_master5.5.php',$data);	
		}else if($data['tipe'] == '8'){
			$data['grupTM'] = $this->laporan_landclearing->groupTM($data);
			$data['firstLevel'] = $this->laporan_landclearing->potensiVsRrealisasiTM($data);
			$data['judul'] = 'Master Blok';
		    $this->load->view('landclear/laporan/cetakPVR_TM.php',$data);
		}
	}

	public function postMasterblok(){
		$data['site'] = $this->input->post('site');
		$data['identitas'] = $this->input->post('identitas');
     	$data['blok'] = $this->input->post('blok');
		$data['luas'] = $this->tool_model->convertZero($this->input->post('luas'));
		$data['pokok'] = $this->tool_model->convertZero($this->input->post('pokok'));
		$data['sph'] = $this->tool_model->convertZero($this->input->post('sph'));
		$data['bulan'] = $this->input->post('bulan');
		$data['tahun'] = $this->input->post('tahun');
		$data['lahan'] = $this->input->post('lahan');
	

		$data['hid_identitas'] = $this->input->post('hid_identitas');
     	$data['hid_blok'] = $this->input->post('hid_blok');
		$data['hid_bulan'] = $this->input->post('hid_bulan');
		$data['hid_tahun'] = $this->input->post('hid_tahun');

		if ($data['bulan'] == '' && $data['tahun']==''){
			$data['periode'] = 'null';
		}else{
			$data['periode'] = $this->tool_model->convertNull($this->input->post('periode'));
		}	
		$data['proses'] = $this->input->post('proses');

		$cek = $this->landclear_model->existMasteBlok($data);
		// $a = $data['hid_identitas'] == $data['identitas'];
		// $b = $data['blok'] == $data['hid_blok'];
		// $c = $data['bulan'] == $data['hid_bulan'];
		// $d = $data['tahun'] == $data['hid_tahun'];

		// if (($cek < 1) || ($a && $b && $c && $d)){
		if ($cek < 1){
			$result =  $this->landclear_model->masterBlokPost($data);
			if ($result){
				// blok diganti nama -> pindahkan daftar petani/pemilik ke blok baru
				$this->landclear_model->blok_petani_sync($data['site'], $data['hid_blok'], $data['blok']);
				$output=array('output'=>'true');
			}else{
				$output=array('output'=>'false');
			}
		}else{
			$output=array('output'=>'duplicate');
		}
	
		echo json_encode($output);
	}

	public function delmasterblok(){
		$data['site'] = $this->input->post('site');
		$data['identitas'] = $this->input->post('identitas');
     	$data['blok'] = $this->input->post('blok');
		$data['bulan'] = $this->input->post('bulan');
		$data['tahun'] = $this->input->post('tahun');
		$result =  $this->landclear_model->MasterBlokDel($data);
		if ($result){
			// semua baris blok terhapus -> hapus juga daftar petani/pemilik blok tsb
			$this->landclear_model->blok_petani_sync($data['site'], $data['blok'], '');
			$output=array('output'=>'true');
		}else{
			$output=array('output'=>'false');
		}

		echo json_encode($output);
	}

	public function list_master_blok(){
		$data['kode_pt']=$this->uri->segment(3);
		if ($data['kode_pt'] == '') {
			$data['kode_pt'] = $this->input->post('kode_pt');
		}
		if ($data['kode_pt'] == '') {
			$data['kode_pt'] = $this->input->post('k_pt');
		}
		$data['is_marihat'] = $this->input->post('is_marihat');
		$data['lokasi'] = $this->input->post('lokasi');
		if ($data['lokasi'] == '') {
			$data['lokasi'] = $this->input->post('nama_lokasi');
		}
		$data['afdelling'] = $this->input->post('jenis_lok');
		$data['afdelling'] = $data['afdelling'][0];

		// if(trim($data['lokasi']) =='BIBITAN'){
		// 	$data = $this->master->list_batch($data); 
		// }else{
		// 	$memcache = new Memcache;
		// 	$memcache->connect("localhost",11211);
		// 	$cache = $memcache->get('master_blok');

			
		// 	if ($data['kode_pt'] == '') {		
		// 	 	$data = $memcache->get('master_blok');
		// 	  	if(!$data){
		// 			$this->tool_model->store_cache(null,'reload','master_blok');    
		// 			$data = $memcache->get('master_blok');
		// 		}
		// 	}else{
		// 	   $data = $memcache->get('master_blok_'.$data['kode_pt']);
		// 	   if(!$data){
		// 			$this->tool_model->store_cache(null,'reload','master_blok');    
		// 			$data = $memcache->get('master_blok_'.$data['kode_pt']);
		// 		}
		// 	}
		// }
		if(trim($data['lokasi']) =='BIBITAN'){
			$data = $this->master->list_batch($data); 
		 }else{

			$data = $this->landclear_model->getMasterBlok($data);
		}
		$data = $output=array('data'=>$data);
		echo json_encode($output);
	}

	public function list_perhitungan(){
		$data['kode_pt'] = $this->input->post('kode_pt');

		$data['tm'] = $this->input->post('tm');
		$data['coloumn'] = $this->input->post('coloumn');
		$data = $this->landclear_model->list_perhitungan($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}


	public function biodata(){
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
			$data['results'] = $this->landclear_model->list_biodata_pemilik($data,$batas,$start,$filter);
			$data['count'] = $this->landclear_model->list_biodata_pemilik($data,null,null,$filter);
			$jmldata = count($data['count']);

			$data['view'] = "landclear/biodata.php";
			$data['sideMenu'] = "menu/menuLC.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}



	//pragma mark check list
	public function setup_list(){
		$data['view'] = "landclear/setup_list.php";
		$data['sideMenu'] = "menu/menuLC.php";
	
		$this->load->view('mainmenu',$data);
	}


	public function form_biodata_pemilik(){
		if($this->session->userdata('logged_in','npk')){
			$data['aksi'] = 'insert';
			$data['view'] = "landclear/biodata_pemilik.php";
			$data['sideMenu'] = "menu/menuLC.php";
			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function biodata_insert(){
		$data['kode_pt'] = $this->input->post('site-id');
		$data['no_ktp'] = $this->input->post('no_ktp');
		$data['nama'] = $this->input->post('nama');
		$data['umur'] = $this->input->post('umur');
		$data['ayah'] = $this->input->post('ayah');
        $data['ibu'] = $this->input->post('ibu');
		$data['tempat_lahir'] = $this->input->post('tempat_lahir');
		$data['tgl_lahir'] = $this->tool_model->convertNull($this->input->post('tgl_lahir'));
		$data['pekerjaan'] = $this->input->post('pekerjaan');
		$data['jeniskelamin'] = $this->input->post('jeniskelamin');
		$data['memo1'] = $this->input->post('memo1');
		$data['memo2'] = $this->input->post('memo2');
		$data['memo3'] = $this->input->post('memo3');
		$data['status_kawin'] = $this->input->post('status_kawin');
		$data['alamat1'] = $this->input->post('alamat1');
		$data['alamat2'] = $this->input->post('alamat2'); 
		$data['telepon'] = $this->input->post('telepon');
		$data['nama_bank'] = $this->input->post('nama_bank');
		$data['norek'] = $this->input->post('norek');
		$data['an_bank'] = $this->input->post('an_bank');

		$aksi = $this->input->post('action');
		if ($this->input->post('imageBio1') !== ''){
			$data['imageBio1'] = $this->master->resizeImage($this->input->post('imageBio1'));
		}else{
			$data['imageBio1'] ='';
		}

		if ($this->input->post('imageBio2') !== ''){
			$data['imageBio2'] = $this->master->resizeImage($this->input->post('imageBio2'));
		}else{
			$data['imageBio2'] ='';
		}

		if ($this->input->post('imageBio3') !== ''){
			$data['imageBio3'] = $this->master->resizeImage($this->input->post('imageBio3'));
		}else{
			$data['imageBio3'] ='';
		}

		if ($this->input->post('imageBio4') !== ''){
			$data['imageBio4'] = $this->master->resizeImage($this->input->post('imageBio4'));
		}else{
			$data['imageBio4'] ='';
		}

		if ($this->input->post('imageBio5') !== ''){
			$data['imageBio5'] = $this->master->resizeImage($this->input->post('imageBio5'));
		}else{
			$data['imageBio5'] ='';
		}

		if ($this->input->post('imageBio6') !== ''){
			$data['imageBio6'] = $this->master->resizeImage($this->input->post('imageBio6'));
		}else{
			$data['imageBio6'] ='';
		}

		if ($this->input->post('imageBio7') !== ''){
			$data['imageBio7'] = $this->master->resizeImage($this->input->post('imageBio7'));
		}else{
			$data['imageBio7'] ='';
		}

		if ($this->input->post('imageBio8') !== ''){
			$data['imageBio8'] = $this->master->resizeImage($this->input->post('imageBio8'));
		}else{
			$data['imageBio8'] ='';
		}

		$param['no_ktp'] = $data['no_ktp'];
		$param['kode_pt'] = $data['kode_pt'];
		
		$cek = $this->landclear_model->list_biodata_pemilik_count($param);

		if($cek > 0 && $aksi=='insert'){
			$output=array('output'=>'duplicate');
		}else{
			$result = $this->landclear_model->insert_biodata($data);
			if ($result){
				$output=array('output'=>'true');	
			}else{
				$output=array('output'=>'false');
			}	
		}
		
		echo json_encode($output);
	}

	public function update_flag_bio(){
		$no_ktp = $this->input->post('id1');
		$result = $this->landclear_model->update_bio_flag($no_ktp);
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	public function editFormbio(){
		$datax['kode_pt'] = $this->uri->segment(3);
		$datax['site'] = $this->uri->segment(3);
		$datax['no_ktp'] = $this->uri->segment(4);
		if($this->session->userdata('logged_in','npk')){
			
			$data['site'] = $this->accounting_model->getSiteFullName($datax['kode_pt']);

			$poHd = $this->landclear_model->list_biodata_pemilik($datax);
			foreach ($poHd as $poH){
				$data['kode_pt'] = $poH->kode_pt;
				$data['no_ktp'] = $poH->no_ktp;
				$data['nama_pt'] = $poH->nama_pt;
				$data['nama'] = $poH->nama;
				$data['umur'] = $poH->umur;
				$data['ayah'] = $poH->nama_ayah;
				$data['tempat_lahir'] = $poH->tempat_lahir;
				$data['tgl_lahir'] = $poH->tgl_lahirx;
				$data['pekerjaan'] = $poH->pekerjaan;
				$data['jk'] = $poH->jenis_kelamin;
				$data['memo1'] = $poH->memo_1;
				$data['memo2'] = $poH->memo_2;
				$data['memo3'] = $poH->memo_3;
				$data['status_kawin'] = $poH->status;
				$data['alamat1'] = $poH->alamat_1;
				$data['alamat2'] = $poH->alamat_2;
				$data['telepon'] = $poH->telpon;
				$data['foto1'] = $poH->foto_1;
				$data['foto2'] = $poH->foto_2;
				$data['foto3'] = $poH->foto_3;
				$data['foto4'] = $poH->foto_4;
				$data['foto5'] = $poH->ktp;
				$data['foto6'] = $poH->kartu_keluarga;
				$data['foto7'] = $poH->akte_nikah;
				$data['foto8'] = $poH->peta;
				$data['flag'] = $poH->flag;
				$data['norek'] = $poH->no_rekening;
				$data['nama_bank'] = $poH->nama_bank;
				$data['an_bank'] = $poH->an_bank;
			}
			$data['aksi'] = 'edit';			
			$data['view'] = "landclear/biodata_pemilik.php";
			$data['sideMenu'] = "menu/menuLC.php";

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function delete_bio(){
		$data['no_ktp']  = $this->input->post('id1');		
		$sql = $this->landclear_model->bioDelete($data);
		if ($sql){
			
			$output=array('output'=>'true');
		}else{
			$output=array('output'=>'false');
		}
  
		echo json_encode($output);


	}

	public function cetak_bio(){
		$this->load->library('fpdf');
		$no_ktp   = $this->uri->segment(3);
		$data['no_ktp'] = $no_ktp;
		$data['judul'] = 'Biodata Pemilik Lahan';
		$data['firstlevel'] = $this->laporan_landclearing->firstleveBio($data);	
		$this->load->view('landclear/laporan/lc_master1.php',$data);
	}

	public function standar_marihat(){
		$data['site'] = $this->accounting_model->fetch_site_data();
		$data['view'] = "landclear/standar_marihat.php";
		$data['sideMenu'] = "menu/menuLC.php";	
		$this->load->view('mainmenu',$data);
	}


	public function get_master_checklist(){
		$param['kode_pt'] = $this->input->post('kode_pt');
		$param['status'] = $this->input->post('status');
		$data = $this->landclear_model->model_master_checklist($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_checklist(){
		$method = $this->input->post('method');
		$param['kode_pt'] = $this->input->post('input-site-id');
		$param['status'] = $this->input->post('optionStatus');
		$param['k_check'] = $this->input->post('k_check');
		$param['k_hidden'] = $this->input->post('k_hidden');
		$param['n_check'] = $this->input->post('n_check');
		
		$status="";

		if ($method == 'insert:all') {
			$result = $this->landclear_model->model_proses_checklist($param);
		}else if($method == 'insert:row'){
			$result = $this->landclear_model->model_insert_checklist($param,$status);
		}else if($method == 'update'){
			$result = $this->landclear_model->model_update_checklist($param,$status);
		}else if($method == 'delete'){
			$result = $this->landclear_model->model_delete_checklist($param,$status);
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

	public function cetak_checklist(){
    	$this->load->library('fpdf');

    	$param['kode_pt'] = $this->input->get('input-site-id');
		$param['status'] = $this->input->get('optionStatus');
		$param['site_id'] = $param['kode_pt'];

		$param['site_name'] = $this->accounting_model->model_list_accounting_pt_name($param);
    	$param['site_fullname'] = $this->accounting_model->getSiteFullName($param['site_id']);
		$param['result'] = $this->landclear_model->model_master_checklist($param);
    	
    	if ($param['result'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$param);
    	}else{
    		$this->load->view('landclear/laporan/laporan_checklistPDF',$param);
    	}
    }

    //pragma mark pejabat
	public function trans_pejabat(){
		$data['view'] = "landclear/trans_pejabat.php";
		$data['sideMenu'] = "menu/menuLC.php";

		$this->load->view('mainmenu',$data);
	}

	public function get_lokasi_pejabat(){
		$data = $this->landclear_model->model_lokasi_pejabat();
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_pejabat_detail(){
		$param['kode_pt'] = $this->input->post('kode_pt');
		$param['lokasi'] = $this->input->post('lokasi');
		$param['k_komposisi'] = "";

		$data = $this->landclear_model->model_pejabat_detail($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_last_komposisi(){
		$data = $this->landclear_model->model_last_komposisi();
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_biodata_pejabat(){
		$param['tipe'] = $this->input->post('tipe');
		$data = $this->landclear_model->model_biodata_pejabat($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function report_pejabat(){
		$data['view'] = "landclear/report_pejabat.php";
		$data['sideMenu'] = "menu/menuLC.php";

		$this->load->view('mainmenu',$data);
	}

	public function detail_pejabat(){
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

		$jmldata=$this->landclear_model->record_count_pejabat($filter);
		$data['results'] = $this->landclear_model->fetch_data_pejabat($batas,$start,$filter);

		$data['view'] = "landclear/detail_pejabat.php";
		$data['sideMenu'] = "menu/menuLC.php";
		$data['jmlhalaman']=ceil($jmldata/$batas);

		$this->load->view('mainmenu',$data);

	}	

	public function get_standar_marihat(){		
		$data['site'] = $this->input->post('site');
		$data = $this->landclear_model->getStandarMarihat($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function marihat_proses(){		
		$data['kode_pt'] = $this->input->post('site-id');
		$data['kode_pt2'] = $this->input->post('site-id2');
		$data['sph'] = $this->input->post('sph_head');
		$type = $this->input->post('type');

		if ($type =='tambah_dari'){
			$sql = $this->landclear_model->tambah_marihatDari($data);
		}else{
			$sql = $this->landclear_model->hitung_marihat($data);	
		}
		
		if($sql){
			$output=array('output'=>'true');
		}else{
			$output=array('output'=>'false');
		}
		
		echo json_encode($output);
	}

	public function cetak_standar_marihat(){
		$this->load->library('fpdf');
		$kode_pt   = $this->uri->segment(3);
		$data['kode_pt'] = $kode_pt;
		$data['judul'] = 'Biodata Pemilik Lahan';
		$data['firstlevel'] = $this->laporan_landclearing->firstlevelStandarMarihat($data);	
		$this->load->view('landclear/laporan/lc_master4.php',$data);
	}

	public function proses_pejabat(){
		$method = $this->input->post('method');
		$param['kode_pt'] = $this->input->post('input-site-id');
		$param['lokasi'] = $this->input->post('input-lokasi-id');
		$param['k_komposisi'] = $this->input->post('k_komposisi');
		$param['ktp'] = $this->input->post('ktp');
		$param['nama'] = $this->input->post('nama');
		$param['memoa'] = $this->input->post('memoa');
		$param['memob'] = $this->input->post('memob');
		$param['memoc'] = $this->input->post('memoc');
		$param['alamat'] = $this->input->post('alamat');

		$status="";

		if ($method == 'insert:all') {
			$result = $this->landclear_model->proses_pejabat($param);
		}else if ($method == 'update') {
			$result = $this->landclear_model->update_pejabat($param);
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

	public function edit_detail_pejabat(){
		$data['kode_pt'] = $this->uri->segment(3);
		$data['site_id'] = $data['kode_pt'];
		$data['lokasi'] = '';
		$data['k_komposisi'] = $this->uri->segment(4);
		$data['site'] = $this->accounting_model->getSiteFullName($data['site_id']);
		$site_fullname = $this->accounting_model->model_list_accounting_pt_name($data);
		foreach ($site_fullname as $fullname_site){
			$data['site_fullname'] = $fullname_site->nama_pt;
		}

		$pejabat_detail = $this->landclear_model->model_pejabat_detail($data);
		foreach ($pejabat_detail as $detail_pejabat){
			$data['lokasi'] = $detail_pejabat->lokasi;

			$data['no_camat'] = $detail_pejabat->no_camat;
			$data['no_kepdes'] = $detail_pejabat->no_kepdes;
			$data['no_bpd'] = $detail_pejabat->no_bpd;
			$data['no_sekdes'] = $detail_pejabat->no_sekdes;
			
			$data['nama_camat'] = $detail_pejabat->nama_camat;
			$data['nama_kepdes'] = $detail_pejabat->nama_kepdes;
			$data['nama_bpd'] = $detail_pejabat->nama_bpd;
			$data['nama_sekdes'] = $detail_pejabat->nama_sekdes;

			$data['memo_camat1'] = $detail_pejabat->memo_camat1;
			$data['memo_camat2'] = $detail_pejabat->memo_camat2;
			$data['memo_camat3'] = $detail_pejabat->memo_camat3;
			
			$data['memo_kepdes1'] = $detail_pejabat->memo_kepdes1;
			$data['memo_kepdes2'] = $detail_pejabat->memo_kepdes2;
			$data['memo_kepdes3'] = $detail_pejabat->memo_kepdes3;

			$data['memo_bpd1'] = $detail_pejabat->memo_bpd1;
			$data['memo_bpd2'] = $detail_pejabat->memo_bpd2;
			$data['memo_bpd3'] = $detail_pejabat->memo_bpd3;

			$data['memo_sekdes1'] = $detail_pejabat->memo_sekdes1;
			$data['memo_sekdes2'] = $detail_pejabat->memo_sekdes2;
			$data['memo_sekdes3'] = $detail_pejabat->memo_sekdes3;

			$data['almt1_kepdes'] = $detail_pejabat->almt1_kepdes;
			$data['almt2_kepdes'] = $detail_pejabat->almt2_kepdes;
			$data['h_flag'] = $detail_pejabat->flag;
		}
		$data['view'] = "landclear/trans_pejabat.php";
		$data['sideMenu'] = "menu/menuLC.php";

		$this->load->view('mainmenu',$data);
	}		

	public function cetak_pejabat(){
    	$this->load->library('fpdf');

    	$param['kode_pt'] = $this->input->get('input-site-id');
		$param['lokasi'] = $this->input->get('input-lokasi-id');
		$param['k_komposisi'] = $this->input->get('input-komposisi-id');
		$param['tipe'] = $this->input->get('tipe');
		$param['site_id'] = $param['kode_pt'];

    	$param['site_name'] = $this->accounting_model->model_list_accounting_pt_name($param);
    	$param['site_fullname'] = $this->accounting_model->getSiteFullName($param['site_id']);
		$param['result'] = $this->landclear_model->model_pejabat_detail($param);

    	if ($param['result'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$param);
    	}else{
    		$this->load->view('landclear/laporan/laporan_pejabatPDF',$param);
    	}
    }

    public function perubahan_ktp(){
		$data['view'] = "landclear/perubahan_ktp.php";
		$data['sideMenu'] = "menu/menuLC.php";	
		$this->load->view('mainmenu',$data);
	}


	public function get_biodata_pemilik(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->landclear_model->list_biodata_pemilik($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function ktpbaru_post(){
		$data['ktp'] = $this->input->post('ktp');
		$data['ktp_baru'] = $this->input->post('ktp_baru');
		$sql = $this->landclear_model->rubah_noktp($data);
		if($sql){
			$output=array('output'=>'Data KTP berhasil dirubah');
		}else{
			$output=array('output'=>'Data KTP gagal dirubah');
		}
		
		echo json_encode($output);
	}

	public function laporan_pembebasan_lahan(){
		$data['view'] = "landclear/laporan/report_pembebasan_lahan.php";
		$data['sideMenu'] = "menu/menuLC.php";

		$this->load->view('mainmenu',$data);
	}

	public function laporan_dpl(){
		$data['view'] = "landclear/laporan/report_dpl.php";
		$data['sideMenu'] = "menu/menuLC.php";

		$this->load->view('mainmenu',$data);
	}

	public function laporan_ppl(){
		$data['view'] = "landclear/laporan/report_ppl.php";
		$data['sideMenu'] = "menu/menuLC.php";

		$this->load->view('mainmenu',$data);
	}

	public function get_checklist(){
		$data['grup'] = $this->uri->segment(3);
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->landclear_model->list_grup_checklist($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function cetak_rpt_pembebasan(){
		$this->load->library('fpdf');

		$data['kode_pt'] 		  = $this->input->post("site-id");
		$data['tgl_awal'] 		  = $this->input->post("tgl_awal");
		$data['tgl_akhir'] 	  = $this->input->post("tgl_akhir");
		$data['ktp'] 			  = $this->input->post("ktp");
		$data['nama'] 			  = $this->input->post("nama");
		$data['persil']		  = $this->input->post("persil");
		$data['lokasi']		  = $this->input->post("lokasi");
		$data['desa']			  = $this->input->post("desa");
		$data['status']		  = $this->input->post("status");
		$data['kabupaten']		  = $this->input->post("kabupaten");
		$data['provinsi']		  = $this->input->post("provinsi");
		$data['blok'] 			  = $this->input->post("blok");
		$data['jukur']			  = $this->input->post("jukur");
		$data['tgl_mohonawal']   = $this->input->post("tgl_mohonawal");
		$data['tgl_mohonakhir']  = $this->input->post("tgl_mohonakhir");
		$data['bavl'] 			  = $this->input->post("bavl");
		$data['tgl_bavlawal']    = $this->input->post("tgl_bavlawal");
		$data['tgl_bavlakhir']   = $this->input->post("tgl_bavlakhir");
		$data['bapl'] 			  = $this->input->post("bapl");
		$data['tgl_baplawal']    = $this->input->post("tgl_baplawal");
		$data['tgl_baplakhir']   = $this->input->post("tgl_baplakhir");
		$data['mou'] 			  = $this->input->post("mou");
		$data['tgl_mouawal']	  = $this->input->post("tgl_mouawal");
		$data['tgl_mouakhir'] 	  = $this->input->post("tgl_mouakhir");
		$data['tgl_spphptawal']  = $this->input->post("tgl_spphptawal");
		$data['tgl_spphptakhir'] = $this->input->post("tgl_spphptakhir");
		$data['luas_inti1'] 	  = $this->input->post("luas_inti1");
		$data['luas_inti2']	  = $this->input->post("luas_inti2");
		$data['tgl_sppawawal']   = $this->input->post("tgl_sppawawal");
		$data['tgl_sppawakhir']  = $this->input->post("tgl_sppawakhir");
		$data['luas_plasma1'] 	  = $this->input->post("luas_plasma1");
		$data['luas_plasma2']    = $this->input->post("luas_plasma2");
		$data['tgl_bapawal']     = $this->input->post("tgl_bapawal");
		$data['tgl_bapakhir']    = $this->input->post("tgl_bapakhir");
		$data['persen1'] 		  = $this->input->post("persen1");
		$data['persen2'] 		  = $this->input->post("persen2");
		$data['optionStatus']    = $this->input->post("optionStatus");
		$data['aksi'] 			  = $this->input->post("aksi");
		$data['status_bayar'] 			  = $this->input->post("status_bayar");
		$dataDetail='';
		$data['firstlevel'] = $this->laporan_landclearing->firstlevelPL($data,$dataDetail);
		$data['secondlevel'] = $this->laporan_landclearing->secondlevelPL($data,$dataDetail);
		$data['thirdlevel'] = $this->laporan_landclearing->thirdlevelPL($data,$dataDetail);
		$data['fourthlevel'] = $this->laporan_landclearing->fourthlevelPL($data,$dataDetail);

		if ($data['aksi'] == '1'){
			if ($data['firstlevel'] == false || $data['secondlevel'] == false || $data['thirdlevel'] == false || $data['fourthlevel'] == false ) {
	    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
	    	}else{
	    		$this->load->view('accounting/laporan/lc_rpt1.1.php',$data);
	    	}
		}else if($data['aksi'] == '2'){
			$this->load->library('excel');
			$data['detail'] = $this->laporan_landclearing->fourthlevelPL($data,$dataDetail);
    		$this->load->view('landclear/laporan/excel_pembebasan',$data);
		}
		
		
	}
	//pragma mark trans bukti pengeluaran
	public function trans_pembebasan_lahan(){
		$data['view'] = "landclear/trans_pembebasan_lahan.php";
		$data['sideMenu'] = "menu/menuLC.php";

		$this->load->view('mainmenu',$data);
	}
    public function trans_penjualan_plasma(){
        $data['view'] = "landclear/trans_penjualan_plasma.php";
        $data['sideMenu'] = "menu/menuLC.php";
        
        $this->load->view('mainmenu',$data);
    }
    public function list_permohonan_dana(){
    	$data['view'] = "landclear/detail_permohonan_dana.php";
    	$data['sideMenu'] = "menu/menuLC.php";

    	$this->load->view('mainmenu',$data);
    }
    public function permohonan_dana(){
    	$data['view'] = "landclear/permohonan_dana_pembebasan.php";
    	$data['sideMenu'] = "menu/menuLC.php";

    	$this->load->view('mainmenu',$data);
    }
    public function droping_persil(){
    	$data['view'] = "landclear/trans_droping.php";
    	$data['sideMenu'] = "menu/menuLC.php";

    	$this->load->view('mainmenu',$data);
    }
    public function get_last_droppersil(){

		$param['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->landclear_model->model_last_droppersil($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	public function get_list_ppl_droping(){
		$param['kode_pt'] = $this->input->post('kode_pt');
		$param['tgl_posting'] = $this->input->post('tgl_posting');	
		$param['is_approved'] = 'true';	
			
		$data = $this->landclear_model->fetch_list_ppl_droping($param);		
		$output=array('data'=> $data);		
		echo json_encode($output);
	}
    public function get_last_dpl(){

		$param['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->landclear_model->model_last_dpl($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_last_ppl(){
		$param['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->landclear_model->model_last_ppl($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_list_dpl(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->landclear_model->model_list_dpl($data);
		$output =array('data'=>$data);
		echo json_encode($output);
	}

	public function detail_pembebasan_lahan(){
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

		$jmldata=$this->landclear_model->record_count_pembebasan_lahan($filter);
		$data['results'] = $this->landclear_model->fetch_data_pembebasan_lahan($batas,$start,$filter);

		$data['view'] = "landclear/detail_pembebasan_lahan.php";
		$data['sideMenu'] = "menu/menuLC.php";
		$data['jmlhalaman']=ceil($jmldata/$batas);

		$this->load->view('mainmenu',$data);
	}

	public function detail_permohonan_dana(){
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

		
		$jmldata=$this->landclear_model->record_count_permohonan_dana($filter);
		$data['results'] = $this->landclear_model->fetch_data_permohonan_dana($batas,$start,$filter);

		$data['view'] = "landclear/detail_permohonan_dana.php";
		$data['sideMenu'] = "menu/menuLC.php";
		$data['jmlhalaman']=ceil($jmldata/$batas);

		$this->load->view('mainmenu',$data);
	}
	public function detail_dropping(){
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

		
		$jmldata=$this->landclear_model->record_count_dropping_persil($filter);
		$data['results'] = $this->landclear_model->fetch_data_dropping_persil($batas,$start,$filter);

		$data['view'] = "landclear/detail_dropping.php";
		$data['sideMenu'] = "menu/menuLC.php";
		$data['jmlhalaman']=ceil($jmldata/$batas);

		$this->load->view('mainmenu',$data);
	}
	public function detail_persetujuan_dana(){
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

		$data['open']='true';
		$jmldata=$this->landclear_model->record_count_persetujuan($filter);
		$data['results'] = $this->landclear_model->fetch_data_persetujuan($batas,$start,$filter);
		

		$data['view'] = "landclear/persetujuan_dana_list.php";
		$data['sideMenu'] = "menu/menuLC.php";
		$data['jmlhalaman']=ceil($jmldata/$batas);


		$this->load->view('mainmenu',$data);
	}

	public function trans_persetujuan_dana(){
		$data['view'] = "landclear/persetujuan_dana.php";
		$data['sideMenu'] = "menu/menuLC.php";
		//$data['jmlhalaman']=ceil($jmldata/$batas);
		$this->load->view('mainmenu',$data);
	}

	public function get_ktp_list(){
		$param['k_pt'] = $this->input->post('k_pt');
		$data = $this->landclear_model->model_biodata_list($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_dari_list(){
		$param['k_pt'] = $this->input->post('k_pt');
		$data = $this->landclear_model->model_biodata_list($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_juru_list(){
		$param['k_pt'] = $this->input->post('k_pt');
		$data = $this->landclear_model->model_biodata_list($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_saksi_list(){
		$param['k_pt'] = $this->input->post('k_pt');
		$data = $this->landclear_model->model_biodata_list($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_waris_list(){
		$param['k_pt'] = $this->input->post('k_pt');
		$data = $this->landclear_model->model_biodata_list($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_dana_permohonan_list(){
		$param['kode_pt'] = $this->input->post('kode_pt');
		$param['tgl_posting'] = $this->input->post('tgl_posting');	
		$param['is_approved'] = 'true';	
			
		$data = $this->landclear_model->fetch_dana_permohonan_data($param);		
		$output=array('data'=> $data);		
		echo json_encode($output);
	}

	public function get_id_list(){
		$param['k_pt'] = $this->input->post('k_pt');
		$data = $this->landclear_model->model_biodata_list($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_persil_list(){
		$param['k_pt'] = $this->input->post('k_pt');
        $param['ktp'] = $this->input->post('ktp_id');
		$data = $this->landclear_model->model_persil_list($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_persil_detail(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['status_droping'] = $this->input->post('status_droping');
		$data = $this->landclear_model->model_dpl_persil($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_persil_droping(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['no_ppl'] = $this->input->post('reg_id');
		$data = $this->landclear_model->model_list_persil($data);
		$output = array('data'=>$data);
		echo json_encode($output);
	}
	public function get_lokasi_list(){
		$param['site'] = $this->input->post('k_pt');
		$param['dept'] = "";
		$data = $this->landclear_model->model_lokasi($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_lokasif_list(){
		$data = $this->landclear_model->model_tanah_list();
		$output=array('data'=>$data);
		echo json_encode($output);
	}
    public function get_noreg_list(){
        $param['persil_id'] = $this->input->post('persil_id');
        $param['k_pt'] = $this->input->post('k_pt');
        $data = $this->landclear_model->model_noreg_list($param);
        $output=array('data'=>$data);
        echo json_encode($output);
    }

	public function get_veg_list(){
		$param['index'] = $this->input->post('index');
		$data = $this->landclear_model->model_veg_list($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_batas_list(){
		$param['k_pt'] = $this->input->post('k_pt');
		$param['ktp'] = $this->input->post('ktp');
		$bts = $this->input->post('batas');
		$param['batas'] = "";

		if ($bts == '1') {
			$param['batas'] = "SBL_UTARA";
		}

		if ($bts == '2') {
			$param['batas'] = "SBL_SELATAN";
		}

		if ($bts == '3') {
			$param['batas'] = "SBL_TIMUR";
		}

		if ($bts == '4') {
			$param['batas'] = "SBL_BARAT";
		}

		$data = $this->landclear_model->model_batas_list($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_pembebasan_detail(){
		$param['k_pt'] = $this->input->post('k_pt');
		$param['ktp'] = $this->input->post('ktp');
		$param['k_persil'] = $this->input->post('k_persil');
		$param['status'] =  $this->input->post('status');
		$data = $this->landclear_model->model_pembebasan_detail($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_vegetasi_list(){
		$data = $this->landclear_model->model_vegetasi_list();
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_tanah_list(){
		$data = $this->landclear_model->model_tanah_list();
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_desa_list(){
		$data = $this->landclear_model->model_desa_list();
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_kabupaten_list(){
		$data = $this->landclear_model->model_kabupaten_list();
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_kecamatan_list(){
		$data = $this->landclear_model->model_kecamatan_list();
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_provinsi_list(){
		$data = $this->landclear_model->model_provinsi_list();
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_status_list(){
		$data = $this->landclear_model->model_status_list();
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_pejabat_list(){
		$param['kode_pt'] = $this->input->post('k_pt');
		$param['desa'] = $this->input->post('desa');
		$data = $this->landclear_model->model_pejabat_list($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_bavl_list(){
		$data = $this->landclear_model->model_bavl_list();
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_bapl_list(){
		$data = $this->landclear_model->model_bapl_list();
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_mou_list(){
		$data = $this->landclear_model->model_mou_list();
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_kuasa_list(){
		$param['k_pt'] = $this->input->post('k_pt');
		$data = $this->landclear_model->model_biodata_list($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_detail_persil(){
		$param['k_pt'] = $this->input->post('k_pt');
		$param['k_persil'] = $this->input->post('k_persil');
		$data = $this->landclear_model->model_detail_persil($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
    public function cek_luas_tanah(){
  		$param['k_pt'] = $this->input->post('k_pt');
		$param['k_persil'] = $this->input->post('k_persil');
        $param['k_tanah'] = $this->input->post('luas_tanah_id');
        $data = $this->landclear_model->model_cek_luas_tanah($param);

        $output=array('data'=>$data);
		echo json_encode($output);
        
    }
	public function cetak_detail_lahan(){
    	$this->load->library('fpdf');

    	$tipe = $this->input->get('tipe');
    	$param['k_pt'] = $this->input->get('input-site-id');
		$param['ktp'] = $this->input->get('ktp_id');
		$param['k_persil'] = $this->input->get('persil_id');

    	if ($tipe == '1') {
    		$param['result'] = $this->laporan_landclearing->model_laporan_pembebasan($param);
    		if ($param['result'] == false) {
	    		$this->load->view('global/laporan/laporan_kosongPDF',$param);
	    	}else{
	    		$param['d_result'] = $this->laporan_landclearing->model_laporan_pembebasan_detail($param);
	    		$this->load->view('landclear/laporan/laporan_pembebasanPDF',$param);
	    	}
    	}else if ($tipe == '2') {
    		$param['result'] = $this->laporan_landclearing->model_laporan_pembebasan_ndetail($param);
    		if ($param['result'] == false) {
	    		$this->load->view('global/laporan/laporan_kosongPDF',$param);
	    	}else{
	    		$this->load->view('landclear/laporan/laporan_pembebasanNDetPDF',$param);
	    	}
    	}else {
    		$param['result'] = $this->laporan_landclearing->model_laporan_pembebasan_belum($param);
    		if ($param['result'] == false) {
	    		$this->load->view('global/laporan/laporan_kosongPDF',$param);
	    	}else{
	    		$this->load->view('landclear/laporan/laporan_pembebasanBlmPDF',$param);
	    	}
    	}
    }
    
    public function proses_penjualan_plasma(){
        $data['k_pt']            = $this->input->post('k_pt');
        $data['ktp_id']          = $this->input->post('ktp_id');
        $data['persil_id']       = $this->input->post('persil_id');
        $data['lokasi_idx']      = $this->input->post('lokasi_idx');
        $data['kecamatan_id']    = $this->input->post('kecamatan_id');
        $data['desa_id']         = $this->input->post('desa_id');
        $data['provinsi_id']     = $this->input->post('provinsi_id');
        $data['kabupaten_id']    = $this->input->post('kabupaten_id');
        $data['luas_tanah_id']   = $this->tool_model->getAmount($this->input->post('luas_tanah_id'));
        $persilBaru='';
        $sql = $this->landclear_model->model_penjualan_plasma($data,$persilBaru);
        #echo $sql;
        //$this->load->view('view_plasma',$data);
      
        //echo $kode[0]->no_persil;
        
        if ($sql){
			$output=array('output'=>'redirect_plasma','nomor'=>$persilBaru,'kode_pt'=>$data['k_pt'],'ktp'=>$data['ktp_id']);	
		}else{
			$output=array('output'=>'false');
		}	
        echo json_encode($output);
        
    }
	public function proses_dpl(){
		$method = $this->input->post('method');
		$data['k_pt'] 			= $this->input->post('kode_pt');
		$data['noreg']			= $this->input->post('nomer-id');
		$data['tgl']			= $this->input->post('input-date');
		$data['no_persil'] 		= $this->input->post('no_persil');
		$data['namax'] 			= $this->input->post('namax');
		$data['inti'] 			= $this->input->post('inti');
		$data['tdk_layak'] 		= $this->input->post('tdk_layak');
		$data['plasma'] 		= $this->input->post('plasma');
		$data['totalA'] 		= $this->input->post('totalA');
		$data['intiX'] 			= $this->input->post('intiX');
		$data['tdk_layakX'] 	= $this->input->post('tdk_layakX');
		$data['adm'] 			= $this->input->post('adm');
		$data['totalB'] 		= $this->input->post('totalB');
		$data['cost'] 			= $this->input->post('cost');
		$data['plafon'] 		= $this->input->post('plafon');
		$data['ket'] 			= $this->input->post('ket');
		$data['persil_hiden']	= $this->input->post('persil_hidden');
		$data['ktp_hiden']		= $this->input->post('ktp_hiden');

		$data['kode_npk1'] = $this->input->post('kode_npk1');
		$data['kode_npk2'] = $this->input->post('kode_npk2');
		$data['kode_npk3'] = $this->input->post('kode_npk3');
		$data['kode_npk4'] = $this->input->post('kode_npk4');
		$data['kode_npk5'] = $this->input->post('kode_npk5');

		$cek_approval = $this->tool_model->cek_approval($data['noreg']);
		if($cek_approval){
			if($method == 'insert:all'){
				$result = $this->landclear_model->model_dpl_proses($data);
			}else if ($method == 'insert:row') {
				$result = $this->landclear_model->model_dpl_proses($data);
			}else if($method == 'update'){
				$result = $this->landclear_model->model_update_dpl($data);		
			}else if($method == 'hapus'){
				$result = $this->landclear_model->model_hapus_dpl($data);
			}else if($method == 'delete'){
				$result = $this->landclear_model->model_delete_dpl($data);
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

	public function tglFormat($value){
		$result = "";
		if($value <> ""){
			$process = explode('/',$value);
			$result = $process[2]."-".$process[1]."-".$process[0];
		}			
		return $result;
		
	}	

	public function proses_ppl(){
		$method = $this->input->post('method');
		$data['k_pt'] 			= $this->input->post('kode_pt');
		$data['ktp_hidden'] 	= $this->input->post('ktp_hidden');
		$data['reg_permohonan'] = $this->input->post('reg_id');		 
		$data['noreg']			= $this->input->post('nomer-id');
		$data['tgl']			= $this->tglFormat($this->input->post('input-date'));
		$data['no_persil'] 		= $this->input->post('no_persil');
		$data['nama'] 			= $this->input->post('nama');
		$data['approve']		= $this->input->post('approve');
		$data['keterangan']		= $this->tool_model->save($this->input->post('keterangan'));
		$data['pl_inti'] 		= $this->input->post('pl_inti');
		$data['pl_tdk_layak'] 	= $this->input->post('pl_tdk_layak');
		$data['pl_plasma'] 		= $this->input->post('pl_plasma');
		$data['pl_total'] 		= $this->input->post('pl_total');
		$data['bg_inti'] 		= $this->input->post('bg_inti');
		$data['bg_tdk_layak'] 	= $this->input->post('bg_tdk_layak');
		$data['bg_admin'] 		= $this->input->post('bg_admin');
		$data['bg_total'] 		= $this->input->post('bg_total');
		$data['cost'] 			= $this->input->post('cost');		
		$data['plafon'] 		= $this->input->post('plafon');
		$data['ket'] 			= $this->input->post('ket');
		$data['persil_hiden']	= $this->input->post('last-data');		

		$data['kode_npk1'] 		= $this->input->post('kode_npk1');
		$data['kode_npk2'] 		= $this->input->post('kode_npk2');
		$data['kode_npk3'] 		= $this->input->post('kode_npk3');
		$data['kode_npk4'] 		= $this->input->post('kode_npk4');
		$data['kode_npk5'] 		= $this->input->post('kode_npk5');		
		
		$cek_approval = $this->tool_model->cek_approval($data['noreg']);
		if($cek_approval){
			if($method == 'insert:all'){
				$result = $this->landclear_model->model_ppl_proses($data);
			}else if ($method == 'insert:row') {
				$result = $this->landclear_model->model_ppl_proses($data);
			}else if($method == 'update'){
				$result = $this->landclear_model->model_update_ppl($data);		
			}else if($method == 'delete'){
				$result = $this->landclear_model->model_delete_ppl($data);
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
	public function proses_trans_droping(){
		$method = $this->input->post('method');
		$data['k_pt'] 			= $this->input->post('kode_pt');
		$data['ktp_hidden'] 	= $this->input->post('ktp_hidden');
		$data['no_ppl'] 		= $this->input->post('reg_id');		 
		$data['noreg']			= $this->input->post('nomer-id');
		$data['ket'] 			= $this->input->post('ket');
		$data['tgl']			= $this->tglFormat($this->input->post('input-date'));
		$data['no_persil'] 		= $this->input->post('no_persil');
		$data['persil_hidden'] 	= $this->input->post('persil_hidden');
		$data['nama'] 			= $this->input->post('nama');
		$data['approve']		= $this->input->post('approve');
		$data['keterangan']		= $this->tool_model->save($this->input->post('keterangan'));
		$data['lp_inti'] 		= $this->input->post('lp_inti');
		$data['lp_tdk_layak'] 	= $this->input->post('lp_tdk_layak');
		$data['lp_plasma'] 		= $this->input->post('lp_plasma');
		$data['lp_total'] 		= $this->input->post('lp_total');
		$data['bg_inti'] 		= $this->input->post('bg_inti');
		$data['bg_tdk_layak'] 	= $this->input->post('bg_tdk_layak');
		$data['bg_admin'] 		= $this->input->post('bg_admin');
		$data['bg_total'] 		= $this->input->post('bg_total');
		$data['cost'] 			= $this->input->post('cost');		
		$data['plafon'] 		= $this->input->post('plafon');
		$data['ket_detail'] 	= $this->input->post('ket_detail');
		$data['persil_hiden']	= $this->input->post('last-data');		

		$data['kode_npk1'] 		= $this->input->post('kode_npk1');
		$data['kode_npk2'] 		= $this->input->post('kode_npk2');
		$data['kode_npk3'] 		= $this->input->post('kode_npk3');
		$data['kode_npk4'] 		= $this->input->post('kode_npk4');
		$data['kode_npk5'] 		= $this->input->post('kode_npk5');		
		
		$cek_approval = $this->tool_model->cek_approval($data['noreg']);
		if($cek_approval){
			if($method == 'insert:all'){
				$result = $this->landclear_model->model_droping_proses($data);
			}else if ($method == 'insert:row') {
				$result = $this->landclear_model->model_droping_proses($data);
			}else if($method == 'update'){
				$result = $this->landclear_model->model_update_dropping_persil($data);		
			}else if($method == 'hapus'){
				$result = $this->landclear_model->model_hapus_dropping_persil($data);
			}
			else if($method == 'delete'){
				$result = $this->landclear_model->model_delete_dropping_persil($data);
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
	public function proses_pembebasan(){



		$method = $this->input->post('method');
		$param['k_pt'] = $this->input->post('input-site-id');
		$param['o_status'] = $this->input->post('o_status');
		$param['o_jual'] = $this->input->post('o_jual');
		$param['ktp'] = $this->input->post('ktp_id');
		$param['nomer_brankas'] = $this->input->post('nomer_brankas');
		$param['k_persil'] = $this->input->post('persil_id');
		$param['k_lokasi'] = $this->input->post('lokasi_id');
		$param['t_pernyataan'] = $this->input->post('tgl_pernyataan');
		$param['o_bayar'] = $this->input->post('o_bayar');
		$param['n_tempat'] = $this->input->post('tempat_id');
		$param['n_lahir'] = $this->input->post('lahir_id');
		$param['n_umur'] = $this->input->post('umur_id');
		$param['n_jobs'] = $this->input->post('jobs_id');
		$param['n_nikah'] = $this->input->post('nikah_id');
		$param['telp'] = $this->input->post('telp_id');
		$param['n_alamat1'] = $this->input->post('alamat_id1');
		$param['n_alamat2'] = $this->input->post('alamat_id2');
		$param['kode'] = $this->input->post('kode');
		$param['last_data'] = $this->input->post('last-data');
		$param['nama'] = $this->input->post('nama');

		//table waris
		for ($x = 1; $x <= 5; $x++) {
			$param['imageBio'.$x] = $this->input->post('imageBio'.$x);
		}

		$param['index'] = $this->input->post('index');

		for ($x = 0; $x <= count($param['kode'])-1; $x++) {
			$param['form_sdh'.$x] = $this->input->post('form_sdh'.$x);
		}
		//detail modal form
		$param['o_asal'] = $this->input->post('o_asal');
		$param['n_dari'] = $this->input->post('dari_id');
		$param['n_vegetasi'] = $this->input->post('vegetasi_id');
		$param['p_inti'] = $this->tool_model->getAmount($this->input->post('p_inti'));
		$param['p_plasma'] = $this->tool_model->getAmount($this->input->post('p_plasma'));
		$param['ha_inti'] = $this->tool_model->getAmount($this->input->post('ha_inti'));
		$param['ha_plasma'] = $this->tool_model->getAmount($this->input->post('ha_plasma'));
		$param['n_terbilang'] = $this->input->post('terbilang_id');
		$param['n_lokasif'] = $this->input->post('lokasif_id');
		$param['n_desa'] = $this->input->post('desa_id');
		$param['n_kab'] = $this->input->post('kab_id');
		$param['n_kac'] = $this->input->post('kac_id');
		$param['n_prov'] = $this->input->post('prov_id');
		$param['k_pejabat'] = $this->input->post('pejabat_id');
		if ($param['k_pejabat'] == '') {
			$param['k_pejabat'] = '0';
		}
		$param['n_stat'] = $this->input->post('stat_id');
		$param['k_ukur'] = $this->input->post('ukur_id');
		$param['t_ukur'] = $this->input->post('tgl_ukur');

		$param['k_bavl'] = $this->input->post('bavl_id');
		$param['t_bavl'] = $this->input->post('tgl_bavl');

		$param['k_bapl'] = $this->input->post('bapl_id');
		$param['t_bapl'] = $this->input->post('tgl_bapl');

		$param['k_mou'] = $this->input->post('mou_id');
		$param['t_mou'] = $this->input->post('tgl_mou');

		$param['t_spphpt'] = $this->input->post('tgl_spphpt');
		$param['t_sppaw'] = $this->input->post('tgl_sppaw');
		$param['t_bap'] = $this->input->post('tgl_bap');
		
		$param['t_tahun'] = $this->input->post('tgl_tahun');
		$param['t_nilai_tanah'] = $this->tool_model->getAmount($this->input->post('t_nilai_tanah'));
		$param['t_inti'] = $this->tool_model->getAmount($this->input->post('t_inti'));
		
		//	table data 
		for ($x = 1; $x <= 5; $x++) {
			$param['k_lok'.$x] = $this->input->post('lok_id'.$x);
		}


		for ($x = 1; $x <= 5; $x++) {
			$param['k_veg'.$x] = $this->input->post('veg_id'.$x);
		}

		for ($x = 1; $x <= 5; $x++) {
			$param['n_harga'.$x] = $this->tool_model->getAmount($this->input->post('harga_id'.$x));
		}

		for ($x = 1; $x <= 5; $x++) {
			$param['n_luas'.$x] = $this->tool_model->getAmount($this->input->post('luas_id'.$x));
		}

		for ($x = 1; $x <= 5; $x++) {
			$param['t_total'.$x] = $this->tool_model->getAmount($this->input->post('total_id'.$x));
		}

		//table batas
		for ($x = 1; $x <= 4; $x++) {
			$param['n_batas'.$x] = $this->input->post('bts_id'.$x);
		}

		//table saksi
		for ($x = 1; $x <= 3; $x++) {
			$param['k_saksi'.$x] = $this->input->post('saksi_id'.$x);
		}

		//table waris
		for ($x = 1; $x <= 5; $x++) {
			$param['k_waris'.$x] = $this->input->post('waris_id'.$x);
		}

		//table waris
		for ($x = 1; $x <= 3; $x++) {
			$param['k_id'.$x] = $this->input->post('id_id'.$x);
		}


		$param['k_kuasa1'] = $this->input->post('kuasa_id1');
		$param['t_kuasa'] = $this->input->post('tgl_kuasa');
		$status="";


		if ($method == 'insert:all') {
			
			$result = $this->landclear_model->model_proses_pembebasan($param);
		}else if($method == 'insert:form'){
			$result = $this->landclear_model->model_proses_modal_pembebasan($param,$status);
		}else if($method == 'update:form'){
			$result = $this->landclear_model->model_update_modal_pembebasan($param,$status);
		}else if($method == 'delete:form'){
			$result = $this->landclear_model->model_delete_modal_pembebasan($param,$status);
		}else if($method == 'insert:row'){
			$result = $this->landclear_model->model_insert_pembebasan($param,$status);
		}else if($method == 'update'){
			$result = $this->landclear_model->model_update_pembebasan($param,$status);
		}else if($method == 'hapus'){
			$result = $this->landclear_model->model_hapus_pembebasan($param,$status);
		}else if($method == 'delete'){
			$result = $this->landclear_model->model_delete_pembebasan($param,$status);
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
	//permohonan detail
	public function getPermohonanDetail(){
		if($this->session->userdata('logged_in','npk')){
			$noreg = $this->input->post('reg_id');
			//$dept_id = $this->uri->segment(4);		
			$result=$this->landclear_model->modelPermohonanDetail($noreg);
			$output=array('data'=>$result);
			echo json_encode($output);
		}else{
			$this->load->view('index');
		}
	}

	public function edit_dpl(){
		$data['site_id'] = $this->uri->segment(3);
		$data['noreg']	= str_replace('_','/',$this->uri->segment(4));
		$data['no_persil'] = $this->uri->segment(5);
		$data['kode_pt'] = $data['site_id'];
		$data['site'] = $this->accounting_model->getSiteFullName($data['site_id']);
		$dpl_heading = $this->landclear_model->get_dpl_heading($data);

		foreach ($dpl_heading as $heading_dpl) {
			$tgl = new DateTime($heading_dpl->tgl);
			$data['input-date'] 	= $tgl->format('d/m/y');
			$data['h_flag'] = $heading_dpl->flag;

			$data['kode_npk1'] = $heading_dpl->kode_npk1;
			$data['nama_npk1'] = $heading_dpl->npk1;

			$data['kode_npk2'] = $heading_dpl->kode_npk2;
			$data['nama_npk2'] = $heading_dpl->npk2;

			$data['kode_npk3'] = $heading_dpl->kode_npk3;
			$data['nama_npk3'] = $heading_dpl->npk3;

			$data['kode_npk4'] = $heading_dpl->kode_npk4;
			$data['nama_npk4'] = $heading_dpl->npk4;

			$data['kode_npk5'] = $heading_dpl->kode_npk5;
			$data['nama_npk5'] = $heading_dpl->npk5;

		}
		$data['countDetail']=0;
		$data['detail'] = $this->landclear_model->get_dpl_detail($data);
		if ($data['detail']){
			$data['countDetail'] =count($data['detail'] );	
		}

		$data['view'] = "landclear/permohonan_dana_pembebasan.php";
		$data['sideMenu'] = "menu/menuLC.php";

		$this->load->view('mainmenu',$data);
	}



	public function edit_ppl(){
		$data['site_id'] = $this->uri->segment(3);
		$data['noreg']	= str_replace('_','/',$this->uri->segment(4));
		$data['reg_permohonan'] = str_replace('_','/',$this->uri->segment(5));
		$data['kode_pt'] = $data['site_id'];
		$data['site'] = $this->accounting_model->getSiteFullName($data['site_id']);
		$ppl_heading = $this->landclear_model->get_ppl_heading($data);
		
		foreach ($ppl_heading as $heading_ppl) {
			
			$data['tgl_permohonan'] 	= $heading_ppl->tgl_permohonan;			
			$data['h_flag'] = $heading_ppl->flag;
		
			$data['kode_npk1'] = $heading_ppl->kode_npk1;
			$data['nama_npk1'] = $heading_ppl->npk1;

			$data['kode_npk2'] = $heading_ppl->kode_npk2;
			$data['nama_npk2'] = $heading_ppl->npk2;

			$data['kode_npk3'] = $heading_ppl->kode_npk3;
			$data['nama_npk3'] = $heading_ppl->npk3;

			$data['kode_npk4'] = $heading_ppl->kode_npk4;
			$data['nama_npk4'] = $heading_ppl->npk4;

			$data['kode_npk5'] = $heading_ppl->kode_npk5;
			$data['nama_npk5'] = $heading_ppl->npk5;

		}
		
		$data['countDetail']=0;
		$data['detail'] = $this->landclear_model->get_ppl_detail($data);
		if ($data['detail']){
			$data['countDetail'] =count($data['detail'] );	
		}

		$data['view'] = "landclear/persetujuan_dana.php";
		$data['sideMenu'] = "menu/menuLC.php";

		$this->load->view('mainmenu',$data);

}
	public function edit_dropping(){
		$data['site_id'] = $this->uri->segment(3);
		$data['noreg']	= str_replace('_','/',$this->uri->segment(4));
		$data['kode_pt'] = $data['site_id'];
		$data['site'] = $this->accounting_model->getSiteFullName($data['site_id']);
		$droping_heading = $this->landclear_model->get_dropping_heading($data);
		
		foreach ($droping_heading as $heading_droping) {
			
			$data['tgl'] 	= $heading_droping->tgl;
			$data['ket']	= $heading_droping->keterangan;
			$data['no_ppl']	= $heading_droping->no_ppl;			
			$data['h_flag'] = $heading_droping->flag;
		
			$data['kode_npk1'] = $heading_droping->kode_npk1;
			$data['nama_npk1'] = $heading_droping->npk1;

			$data['kode_npk2'] = $heading_droping->kode_npk2;
			$data['nama_npk2'] = $heading_droping->npk2;

			$data['kode_npk3'] = $heading_droping->kode_npk3;
			$data['nama_npk3'] = $heading_droping->npk3;

			$data['kode_npk4'] = $heading_droping->kode_npk4;
			$data['nama_npk4'] = $heading_droping->npk4;

			$data['kode_npk5'] = $heading_droping->kode_npk5;
			$data['nama_npk5'] = $heading_droping->npk5;

		}
		
		$data['countDetail']=0;
		$data['detail'] = $this->landclear_model->get_dropping_detail($data);
		if ($data['detail']){
			$data['countDetail'] =count($data['detail'] );	
		}

		$data['view'] = "landclear/trans_droping.php";
		$data['sideMenu'] = "menu/menuLC.php";

		$this->load->view('mainmenu',$data);

}
public function cetak_dropping(){
	$this->load->library('fpdf');
	if(empty($_POST)){

	$data['site'] = $this->uri->segment(3);
	$data['noreg'] = str_replace('_','/',$this->uri->segment(4));	
	$data['is_report'] = $this->uri->segment(5);
	$data['is_w'] = $this->input->get('pencarian');
	    	}else{
	$data['site']      = $this->input->post('kode_pt');
	$data['noreg']     = $this->input->post('nomer-id');
	$data['tipe']      = $this->input->post('tipe');
	$data['is_report'] = $this->input->post('is_report');
			}
	 $data['first_level'] = $this->laporan_landclearing->model_laporan_dropping_heading($data);

 	 $data['second_level'] = $this->laporan_landclearing->model_laporan_dropping_detail($data);

 	 		 	if ($data['first_level'] == false || $data['second_level'] == false ) {
	    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
	    	}else{
	    		$this->load->view('landclear/laporan/laporan_droppingPDF',$data);
	    	}
}
public function cetak_dpl(){
		$this->load->library('fpdf');
	    	if(empty($_POST)){

	    		$data['site'] = $this->uri->segment(3);
				$data['noreg'] = str_replace('_','/',$this->uri->segment(4));	
				$data['is_report'] = $this->uri->segment(5);
				$data['is_w'] = $this->input->get('pencarian');
	    	}else{
	    		$data['site'] = $this->input->post('kode_pt');
	    		$data['noreg'] = $this->input->post('nomer-id');
	    		$data['tipe'] = $this->input->post('tipe');
	    		$data['is_report'] = $this->input->post('is_report');
	    		$data['date2']= $this->input->post('date2');
		    	$data['date1'] = $this->input->post('date1');    		
	    	}

	    	$data['first_level'] = $this->laporan_landclearing->model_laporan_dpl_heading($data);
	    	//$data['param'] = $this->accounting_model->getSiteFullName($data['site']);

	       		       	// print_r($data['first_level']);
	       		       	// die();
	    	$data['second_level'] = $this->laporan_landclearing->model_laporan_dpl_detail($data);
			
		 	if ($data['first_level'] == false || $data['second_level'] == false ) {
	    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
	    	}else{
	    			if($data['is_report'] =='yes')
			    		{
			    			if($data['tipe'] =='1'){
			    				$this->load->view('landclear/laporan/laporan_rekapDPL',$data);
			    			}elseif($data['tipe'] =='2'){
			    				$this->load->view('landclear/laporan/laporan_detailDPL',$data);
			    			}
			    			else{
			    				$this->load->view('landclear/laporan/laporan_kosongPDF',$data);
			    			}
	    				}
	    		else{
	    			
	    		 	$this->load->view('landclear/laporan/laporan_dplPdf',$data);
	    		 }
	    		
	    	}
	}
	public function cetak_ppl(){
		$this->load->library('fpdf');
			
	    	if(empty($_POST)){
	    		$data['site'] = $this->uri->segment(3);
				$data['no_persetujuan'] = str_replace('_','/',$this->uri->segment(4));

				$data['dariFormInput']='yes';	

				$data['is_report'] = $this->uri->segment(5);
				$data['is_w'] = $this->input->get('pencarian');

	    	}else{
	    		$data['site'] = $this->input->post('kode_pt');
	    		$data['no_permohonan'] = $this->input->post('no_permohonan');

	    		$data['no_persetujuan'] = $this->input->post('no_persetujuan');
	    		if($data['no_persetujuan']=='' ){
	    			$data['no_persetujuan'] = $this->input->post('nomer-id');
	    		}
	    		$data['tipe'] = $this->input->post('tipe');
	    	//	$data['tipe'] = '1';
	    		$data['is_report'] = $this->input->post('is_report');
	    		$data['dariFormInput']='yes';
				//$data['is_report'] = 'yes';
				$data['date1'] = $this->input->post('date1');
				$data['date2'] = $this->input->post('date2');
	    		//echo "kode PT = ".$data['site'].",noreg = ".$data['noreg'].", tipe = ".$data['tipe'];
	    		//echo "masuk else";
	    	}
	    	
	    	//die();
	    	$data['first_level'] = $this->laporan_landclearing->model_laporan_ppl_heading($data);
	    	$data['param'] = $this->accounting_model->getSiteFullName($data['site']);
	    
	    	$data['second_level'] = $this->laporan_landclearing->model_laporan_ppl_detail($data);
	    	
	    	if ($data['first_level'] == false || $data['second_level'] == false ) {
	    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
	    	}else{

	    		if($data['is_report'] =='yes') {
	    			$data['export']=$this->input->post('export');
	    			if($data['tipe'] == '1') {			    
			    		$this->load->view('landclear/laporan/laporan_rekapPPL',$data);
			    	} else if ($data['tipe'] == '2') {
			    		$this->load->view('landclear/laporan/laporan_detailPPL',$data);
			    	} else {
			    		$this->load->view('landclear/laporan/laporan_detailPPL_voucher',$data);
			    	}
	    		 }else{
	    		 	$this->load->view('landclear/laporan/laporan_pplPdf',$data);
	    		 }
	    		
	    	}
	}

	public function edit_pembebasan_lahan(){
		
		$data['k_pt'] = $this->uri->segment(3);
		$data['site_id'] = $data['k_pt'];
		$data['k_persil'] = $this->uri->segment(4);
		$data['ktp'] = $this->uri->segment(5);
		$data['k_persil'] = str_replace("%20", " ", $data['k_persil']);
		$data['ktp'] = str_replace("%20", " ", $data['ktp']);

		$data['site'] = $this->accounting_model->getSiteFullName($data['site_id']);
		$site_fullname = $this->accounting_model->model_list_accounting_pt_name($data);
		$data['site_fullname'] = "";
		foreach ($site_fullname as $fullname_site){
			$data['site_fullname'] = $fullname_site->nama_pt;
		}
		
		$d_ktp = $this->landclear_model->model_ktp_detail($data['k_pt'],$data['ktp']);
		foreach ($d_ktp as $ktp_d){
			$data['n_ktp'] = $ktp_d->nama;
			$data['tp_lahir'] = $ktp_d->tempat_lahir;

			$dt = new DateTime($ktp_d->tgl_lahir);
			$data['t_lahir'] = $dt->format('d/m/Y');

			$data['umur'] = $ktp_d->umur;
			$data['pekerjaan'] = $ktp_d->pekerjaan;
			$data['status'] = $ktp_d->status;
			$data['telpon'] = $ktp_d->telpon;
			$data['alamat_1'] = $ktp_d->alamat_1;
			$data['alamat_2'] = $ktp_d->alamat_2;
		}
		
		$pembebasan_heading = $this->landclear_model->model_check_list_heading($data);
		foreach ($pembebasan_heading as $heading_pembebasan){
			$dt = new DateTime($heading_pembebasan->tgl_pernyataan);
			$data['t_pernyataan'] = $dt->format('d/m/Y');

			$data['status_jual'] = $heading_pembebasan->status_jual;
			$data['k_lokasi'] = $heading_pembebasan->kode_lokasi;
			$data['s_bayar'] = $heading_pembebasan->status_bayar;
			$data['nomer_brankas'] = $heading_pembebasan->nomer_berkas;
			$data['h_flag'] = $heading_pembebasan->flag;
		}

		$pembebasan_foto = $this->landclear_model->model_check_list_foto($data);
		foreach ($pembebasan_foto as $foto_pembebasan){

			$data['foto1'] = $foto_pembebasan->foto_1;
			$data['foto2'] = $foto_pembebasan->foto_2;
			$data['foto3'] = $foto_pembebasan->foto_3;
			$data['foto4'] = $foto_pembebasan->foto_4;
			$data['foto5'] = $foto_pembebasan->peta;
		}

		$modal_heading = $this->landclear_model->model_trans_check_list_heading($data);
		foreach ($modal_heading as $heading_modal){
			$dt = new DateTime($heading_modal->tahun);
			$data['t_tahun'] = $dt->format('d/m/Y');

			$dt = new DateTime($heading_modal->tgl_mhn_ukur);
			$data['tgl_mhn_ukur'] = $dt->format('d/m/Y');

			$dt = new DateTime($heading_modal->tgl_ba);
			$data['tgl_ba'] = $dt->format('d/m/Y');

			$dt = new DateTime($heading_modal->tgl_ba_pl);
			$data['tgl_ba_pl'] = $dt->format('d/m/Y');

			$dt = new DateTime($heading_modal->tgl_mou);
			$data['tgl_mou'] = $dt->format('d/m/Y');

			$dt = new DateTime($heading_modal->tgl_spphpt);
			$data['tgl_spphpt'] = $dt->format('d/m/Y');

			$dt = new DateTime($heading_modal->tgl_sppaw);
			$data['tgl_sppaw'] = $dt->format('d/m/Y');

			$dt = new DateTime($heading_modal->tgl_bap);
			$data['tgl_bap'] = $dt->format('d/m/Y');

			$dt = new DateTime($heading_modal->tgl_kuasa);
			$data['tgl_kuasa'] = $dt->format('d/m/Y');

			$data['asal_tanah'] = $heading_modal->asal_tanah;
			$data['dari'] = $heading_modal->dari;
			$data['n_dari'] = "";
			$d_ktp = $this->landclear_model->model_ktp_detail($data['k_pt'],$data['dari']);
			foreach ($d_ktp as $ktp_d){
				$data['n_dari'] = $ktp_d->nama;
			}

			$data['sbl_utara'] = $heading_modal->sbl_utara;
			$data['sbl_selatan'] = $heading_modal->sbl_selatan;
			$data['sbl_timur'] = $heading_modal->sbl_timur;
			$data['sbl_barat'] = $heading_modal->sbl_barat;

			$data['luas_tanah'] = $heading_modal->luas_tanah;
			$data['tanah_prsh'] = $heading_modal->tanah_prsh;
			$data['tanah_pmilik'] = $heading_modal->tanah_pmilik;
			$data['persen_prsh'] = $heading_modal->persen_prsh;
			$data['persen_pmilik'] = $heading_modal->persen_pmilik;

			$data['total_harga_tanah'] = $heading_modal->total_harga_tanah;
			$data['total_dibayar'] = $heading_modal->total_dibayar;
			$data['kata_dibayar'] = $heading_modal->kata_dibayar;

			$data['luas_tanah_h'] = $heading_modal->luas_tanah_h;
			$data['luas_tanah_m'] = $heading_modal->luas_tanah_m;

			$data['lokasi_tanah'] = $heading_modal->lokasi_tanah;
			$data['no_ba'] = $heading_modal->no_ba;
			$data['no_ba_pl'] = $heading_modal->no_ba_pl;
			$data['juru_ukur'] = $heading_modal->juru_ukur;

			$data['n_ukur'] = "";
			$d_ktp = $this->landclear_model->model_ktp_detail($data['k_pt'],$data['juru_ukur']);
			foreach ($d_ktp as $ktp_d){
				$data['n_ukur'] = $ktp_d->nama;
			}
			

			$data['desa'] = $heading_modal->desa;
			$data['kecamatan'] = $heading_modal->kecamatan;
			$data['kabupaten'] = $heading_modal->kabupaten;
			$data['provinsi'] = $heading_modal->provinsi;
			$data['status'] = $heading_modal->status;
			$data['vegetasi'] = $heading_modal->vegetasi;

			$data['saksi_1'] = $heading_modal->saksi_1;
			$data['n_saksi1'] = "";
			$d_ktp = $this->landclear_model->model_ktp_detail($data['k_pt'],$data['saksi_1']);
			foreach ($d_ktp as $ktp_d){
				$data['n_saksi1'] = $ktp_d->nama;
			}

			$data['saksi_2'] = $heading_modal->saksi_2;
			$data['n_saksi2'] = "";
			$d_ktp = $this->landclear_model->model_ktp_detail($data['k_pt'],$data['saksi_2']);
			foreach ($d_ktp as $ktp_d){
				$data['n_saksi2'] = $ktp_d->nama;
			}

			$data['saksi_3'] = $heading_modal->saksi_3;
			$data['n_saksi3'] = "";
			$d_ktp = $this->landclear_model->model_ktp_detail($data['k_pt'],$data['saksi_3']);
			foreach ($d_ktp as $ktp_d){
				$data['n_saksi3'] = $ktp_d->nama;
			}

			$data['waris_1'] = $heading_modal->waris_1;
			$data['n_waris1'] = "";
			$d_ktp = $this->landclear_model->model_ktp_detail($data['k_pt'],$data['waris_1']);
			foreach ($d_ktp as $ktp_d){
				$data['n_waris1'] = $ktp_d->nama;
			}

			$data['waris_2'] = $heading_modal->saksi_2;
			$data['n_waris2'] = "";
			$d_ktp = $this->landclear_model->model_ktp_detail($data['k_pt'],$data['waris_2']);
			foreach ($d_ktp as $ktp_d){
				$data['n_waris2'] = $ktp_d->nama;
			}
			
			$data['waris_3'] = $heading_modal->waris_3;
			$data['n_waris3'] = "";
			$d_ktp = $this->landclear_model->model_ktp_detail($data['k_pt'],$data['waris_3']);
			foreach ($d_ktp as $ktp_d){
				$data['n_waris3'] = $ktp_d->nama;
			}
			
			$data['waris_4'] = $heading_modal->waris_4;
			$data['n_waris4'] = "";
			$d_ktp = $this->landclear_model->model_ktp_detail($data['k_pt'],$data['waris_4']);
			foreach ($d_ktp as $ktp_d){
				$data['n_waris4'] = $ktp_d->nama;
			}
			
			$data['waris_5'] = $heading_modal->waris_5;
			$data['n_waris5'] = "";
			$d_ktp = $this->landclear_model->model_ktp_detail($data['k_pt'],$data['waris_5']);
			foreach ($d_ktp as $ktp_d){
				$data['n_waris5'] = $ktp_d->nama;
			}
			
			$data['desa_1'] = $heading_modal->desa_1;
			$data['n_desa1'] = "";
			$d_ktp = $this->landclear_model->model_ktp_detail($data['k_pt'],$data['desa_1']);
			foreach ($d_ktp as $ktp_d){
				$data['n_desa1'] = $ktp_d->nama;
			}

			$data['desa_2'] = $heading_modal->desa_2;
			$data['n_desa2'] = "";
			$d_ktp = $this->landclear_model->model_ktp_detail($data['k_pt'],$data['desa_2']);
			foreach ($d_ktp as $ktp_d){
				$data['n_desa2'] = $ktp_d->nama;
			}

			$data['desa_3'] = $heading_modal->desa_3;
			$data['n_desa3'] = "";
			$d_ktp = $this->landclear_model->model_ktp_detail($data['k_pt'],$data['desa_3']);
			foreach ($d_ktp as $ktp_d){
				$data['n_desa3'] = $ktp_d->nama;
			}

			$data['no_mou'] = $heading_modal->no_mou;

			$data['lokasi_1'] = $heading_modal->lokasi_1;
			$data['lokasi_2'] = $heading_modal->lokasi_2;
			$data['lokasi_3'] = $heading_modal->lokasi_3;
			$data['lokasi_4'] = $heading_modal->lokasi_4;
			$data['lokasi_5'] = $heading_modal->lokasi_5;

			$data['vgts_1'] = $heading_modal->vgts_1;
			$data['vgts_2'] = $heading_modal->vgts_2;
			$data['vgts_3'] = $heading_modal->vgts_3;
			$data['vgts_4'] = $heading_modal->vgts_4;
			$data['vgts_5'] = $heading_modal->vgts_5;

			$data['h_vgts_1'] = $heading_modal->h_vgts_1;
			$data['h_vgts_2'] = $heading_modal->h_vgts_2;
			$data['h_vgts_3'] = $heading_modal->h_vgts_3;
			$data['h_vgts_4'] = $heading_modal->h_vgts_4;
			$data['h_vgts_5'] = $heading_modal->h_vgts_5;

			$data['l_vgts_1'] = $heading_modal->l_vgts_1;
			$data['l_vgts_2'] = $heading_modal->l_vgts_2;
			$data['l_vgts_3'] = $heading_modal->l_vgts_3;
			$data['l_vgts_4'] = $heading_modal->l_vgts_4;
			$data['l_vgts_5'] = $heading_modal->l_vgts_5;

			$data['t_vgts_1'] = $heading_modal->t_vgts_1;
			$data['t_vgts_2'] = $heading_modal->t_vgts_2;
			$data['t_vgts_3'] = $heading_modal->t_vgts_3;
			$data['t_vgts_4'] = $heading_modal->t_vgts_4;
			$data['t_vgts_5'] = $heading_modal->t_vgts_5;

			$data['id_kuasa'] = $heading_modal->id_kuasa;
			$data['n_kuasa'] = "";
			$d_ktp = $this->landclear_model->model_ktp_detail($data['k_pt'],$data['id_kuasa']);
			foreach ($d_ktp as $ktp_d){
				$data['n_kuasa'] = $ktp_d->nama;
			}

			$data['komposisi'] = $heading_modal->komposisi;
			$data['m_flag'] = $heading_modal->flag;
		}

		$data['c_detail']=0;
		$data['detail'] = $this->landclear_model->model_trans_check_list($data);
		
		if ($data['detail']){
			$data['c_detail'] =count($data['detail'] );	
		}
		
		$data['view'] = "landclear/trans_pembebasan_lahan.php";
		$data['sideMenu'] = "menu/menuLC.php";

		$this->load->view('mainmenu',$data);
	}

	public function list_persil(){
		$data['kode_pt']=$this->uri->segment(3);
		$data['open']='true';

		$data = $this->landclear_model->get_persil_list($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	
	public function cetak_lahan(){
		$this->load->library('word');
		$datax['kode_pt']=$this->uri->segment(3);
		$datax['no_persil']=$this->uri->segment(4);
		$datax['doc']=$this->uri->segment(5);
		$datax['status_jual']=$this->uri->segment(6);
		$datax['status_doc']=$this->uri->segment(7);

		$hasil=array();
		$data = $this->landclear_model->get_cetak_lahan($datax);
		foreach ($data as $key => $row){
			$row->hari_ini=$this->tool_model->Hariindo($row->hari_ini);
			$row->bulan_ini=$this->tool_model->Bulanindo($row->bulan_ini);
			$row->bil_tahun=$this->tool_model->to_text($row->bil_tahun);
			$row->hari_ini_pl=$this->tool_model->Hariindo($row->hari_ini_pl);
			$row->bulan_ini_pl=$this->tool_model->Bulanindo($row->bulan_ini_pl);
			$row->bil_tahun_pl=$this->tool_model->to_text($row->bil_tahun_pl);
			$row->tgl_ini_pl=$this->tool_model->to_text($row->tgl_ini_pl);
			$row->tgl_ini_spphpt=$this->tool_model->to_text($row->tgl_ini_spphpt);
			$row->hari_ini_spphpt=$this->tool_model->Hariindo($row->hari_ini_spphpt);
			$row->bulan_ini_spphpt=$this->tool_model->Bulanindo($row->bulan_ini_spphpt);
			$row->bil_tahun_spphpt=$this->tool_model->to_text($row->bil_tahun_spphpt);
			$row->tgl_ini_bap=$this->tool_model->to_text($row->tgl_ini_bap);
			$row->hari_ini_bap=$this->tool_model->Hariindo($row->hari_ini_bap);
			$row->bulan_ini_bap=$this->tool_model->Bulanindo($row->bulan_ini_bap);
			$row->bil_tahun_bap=$this->tool_model->to_text($row->bil_tahun_bap);
			$row->tgl_ini_pernyataan=$this->tool_model->to_text($row->tgl_ini_pernyataan);
			$row->hari_ini_pernyataan=$this->tool_model->Hariindo($row->hari_ini_pernyataan);
			$row->bulan_ini_pernyataan=$this->tool_model->Bulanindo($row->bulan_ini_pernyataan);
			$row->bil_tahun_pernyataan=$this->tool_model->to_text($row->bil_tahun_pernyataan);
			$row->tgl_ini_mhn_ukur=$this->tool_model->to_text($row->tgl_ini_mhn_ukur);
			$row->hari_ini_mhn_ukur=$this->tool_model->Hariindo($row->hari_ini_mhn_ukur);
			$row->bulan_ini_mhn_ukur=$this->tool_model->Bulanindo($row->bulan_ini_mhn_ukur);
			$row->bil_tahun_mhn_ukur=$this->tool_model->to_text($row->bil_tahun_mhn_ukur);
			$row->tgl_ini_ba_pl=$this->tool_model->to_text($row->tgl_ini_ba_pl);
			$row->hari_ini_ba_pl=$this->tool_model->Hariindo($row->hari_ini_ba_pl);
			$row->bulan_ini_ba_pl=$this->tool_model->Bulanindo($row->bulan_ini_ba_pl);
			$row->bil_tahun_ba_pl=$this->tool_model->to_text($row->bil_tahun_ba_pl);
			$row->tgl_ini_mou=$this->tool_model->to_text($row->tgl_ini_mou);
			$row->hari_ini_mou=$this->tool_model->Hariindo($row->hari_ini_mou);
			$row->bulan_ini_mou=$this->tool_model->Bulanindo($row->bulan_ini_mou);
			$row->bil_tahun_mou=$this->tool_model->to_text($row->bil_tahun_mou);
			$dibayar = (int)$row->nt_vgts_1 + (int)$row->nt_vgts_2 + (int)$row->nt_vgts_3 ; 
			$row->kata_dibayar=$this->tool_model->to_text($dibayar);
			$row->total = number_format($row->total,2,',','.'); 

			$row->dibayar = number_format($dibayar,2,',','.');
			$total_dibayar = $dibayar + (int)$row->nt_vgts_4 + (int)$row->nt_vgts_5;
			$row->total_dibayar = number_format($total_dibayar,2,',','.'); 
			$row->kata_dibayar_adm=$this->tool_model->to_text($row->nt_vgts_4);			

			$row->dibayar_adm = number_format($row->nt_vgts_4,2,',','.');
			$row->nh_vgts_1 = number_format($row->nh_vgts_1,2,',','.');
			$row->nt_vgts_1 = number_format($row->nt_vgts_1,2,',','.');
			$row->nh_vgts_2 = number_format($row->nh_vgts_2,2,',','.');
			$row->nt_vgts_2 = number_format($row->nt_vgts_2,2,',','.'); 
			$row->nh_vgts_3 = number_format($row->nh_vgts_3,2,',','.'); 
			$row->nt_vgts_3 = number_format($row->nt_vgts_3,2,',','.'); 
			$row->nh_vgts_4 = number_format($row->nh_vgts_4,2,',','.'); 
			$row->nt_vgts_4 = number_format($row->nt_vgts_4,2,',','.');
			$row->nt_vgts_5 = number_format($row->nt_vgts_5,2,',','.');
			$row->persen_prsh = $row->persen_prsh;
			$row->persen_pmilik = $row->persen_pmilik;
			$row->terbilang_adm=$this->tool_model->to_text($row->nt_vgts_4);
			$row->kata_dibayar_tdk_layak=$this->tool_model->to_text($row->nt_vgts_5);
			
			$hasil[$key] = $row;
		}
		$datax['detail'] = $hasil;
		$this->load->view('landclear/laporan/lc_kontrak.php',$datax);
	}	
	public function list_afdelling(){
		$data['site'] = $this->uri->segment(3);
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->landclear_model->getAfdelling($data);
		$output=array('data'=>$data);
		echo "APA INI";
		print_r($output);
		echo json_encode($output);
	}

	public function persil_temp_insert(){
		$this->load->library('fpdf');

		$data['kode_pt']=$this->input->post('site-id2');
		$data['afdelling']=$this->input->post('afdelling-id');
		$data['status_bayar']=$this->input->post('status');
		$dataDetail = array(
			'no_persil' => $this->input->post('br_persil')		
		);
		$data['firstlevel'] = $this->laporan_landclearing->firstlevelPL($data,$dataDetail);
		$data['secondlevel'] = $this->laporan_landclearing->secondlevelPL($data,$dataDetail);
		$data['thirdlevel'] = $this->laporan_landclearing->thirdlevelPL($data,$dataDetail);
		$data['fourthlevel'] = $this->laporan_landclearing->fourthlevelPL($data,$dataDetail);
		
		if ($data['firstlevel'] == false || $data['secondlevel'] == false || $data['thirdlevel'] == false || $data['fourthlevel'] == false ) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->view('accounting/laporan/lc_rpt1.1.php',$data);
    	}
	
	}
	public function get_master_blokOnly(){		
		$site = $this->uri->segment(3);

		if ($site != '') {
			$data['site'] = $this->uri->segment(3);
			$data['site2'] = '';
			$data['afdelling'] = '';
			$data['bulan'] = '';
			$data['tahun'] = '';
			$data['kode_identitas'] = '';
		}else{
			
			$data['site'] = $this->input->post('site');
			$data['site2'] = $this->input->post('input-site-id');
			$data['afdelling'] = $this->input->post('afdelling');
			$data['bulan'] = $this->input->post('bulan');
			$data['tahun'] = $this->input->post('tahun');
			$data['kode_identitas'] = $this->input->post('optionLokasi');	
			$data['tm'] = $this->input->post('tm');
		}

		$data = $this->landclear_model->getMasterBlokOnly($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function potensiVsRrealisasiGraph(){
		$data['afdelling']=$this->input->post('afdelling');
		$data['site']=$this->input->post('site');
		$data['tahun']=$this->input->post('tahun');

		$data = $this->landclear_model->potensiVsRrealisasiGraph($data);
		$output=$data;
		echo json_encode($output);
	}

	public function list_persil_for_pp(){
		$data['kode_pt']=$this->uri->segment(3);
		$data['open']='true';

		$data = $this->landclear_model->get_persil_list_for_pp($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function list_batch(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['proses_batch'] = $this->input->post('proses_batch');
		$data = $this->master->list_batch($data); 	
		$data = $output=array('data'=>$data);
		echo json_encode($output);
	}

	public function copy_all_checklist(){
		$this->landclear_model->copy_all_checklist();
	}


	public function get_list_ppl(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['no_permohonan'] = $this->input->post('no_permohonan');
		$data = $this->landclear_model->model_list_ppl($data);
		$output =array('data'=>$data);
		echo json_encode($output);
	}

	public function import_list_persil(){
	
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
							array_push($val,$import['A']); /// will return values of Col A	
						}
					 	$i++;
					}
            }
		    $status = "true";
		} else {
		    $status = "invalid_type";
		}
		$output =array('status'=>$status,'dataDetail'=>$val);
		echo json_encode($output);

	}

	public function get_dropping_dana_open(){
		$data['kode_pt']=$this->uri->segment(3);
		$data = $this->landclear_model->model_drop_dana_pp($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_dropping_dana_detail(){
		$data['no_transaksi']  = $this->input->post('no_transaksi');
		$data = $this->landclear_model->model_drop_dana_detail_pp($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	// =====================================================================
	// PETANI / PEMILIK PER BLOK (dipanggil AJAX dari Master Blok)
	// =====================================================================

	public function blok_petani_counts(){
		if (!$this->_bp_guard()) return;
		$kode_pt = trim((string) $this->input->post('kode_pt'));
		if (!$this->landclear_model->bp_can_pt($kode_pt)) {
			return $this->_bp_json(array('ok' => false, 'message' => 'Anda tidak memiliki akses ke PT ini.'), 403);
		}
		$this->_bp_json(array('ok' => true, 'data' => $this->landclear_model->blok_petani_counts($kode_pt)));
	}

	public function blok_petani_list(){
		if (!$this->_bp_guard()) return;
		$kode_pt = trim((string) $this->input->post('kode_pt'));
		$kode_blok = trim((string) $this->input->post('kode_blok'));
		if (!$this->landclear_model->bp_can_pt($kode_pt)) {
			return $this->_bp_json(array('ok' => false, 'message' => 'Anda tidak memiliki akses ke PT ini.'), 403);
		}
		$this->_bp_json(array(
			'ok' => true,
			'blok_ada' => $this->landclear_model->blok_exists($kode_pt, $kode_blok),
			'data' => $this->landclear_model->blok_petani_list($kode_pt, $kode_blok),
		));
	}

	public function blok_petani_search(){
		if (!$this->_bp_guard()) return;
		$this->_bp_json(array('ok' => true, 'data' => $this->landclear_model->blok_petani_search($this->input->post('q'))));
	}

	public function blok_petani_add(){
		if (!$this->_bp_guard()) return;
		$login = $this->session->userdata('logged_in');
		$err = $this->landclear_model->blok_petani_add(
			$this->input->post('kode_pt'),
			$this->input->post('kode_blok'),
			$this->input->post('no_npk'),
			$this->input->post('keterangan'),
			isset($login['npk']) ? trim($login['npk']) : ''
		);
		if ($err !== '') return $this->_bp_json(array('ok' => false, 'message' => $err), 400);
		$this->_bp_json(array('ok' => true));
	}

	public function blok_petani_delete(){
		if (!$this->_bp_guard()) return;
		$ok = $this->landclear_model->blok_petani_delete(
			$this->input->post('kode_pt'), $this->input->post('kode_blok'), $this->input->post('no_npk')
		);
		$this->_bp_json($ok ? array('ok' => true) : array('ok' => false, 'message' => 'Data tidak ditemukan atau tidak boleh dihapus.'), $ok ? 200 : 400);
	}

	/** Hanya admin atau user dengan hak menu Master Blok (is_grl_set5), dan hanya lewat POST. */
	private function _bp_guard(){
		if ($this->input->server('REQUEST_METHOD') !== 'POST') {
			$this->_bp_json(array('ok' => false, 'message' => 'Metode tidak diizinkan.'), 405);
			return false;
		}
		$login = $this->session->userdata('logged_in');
		$ok = false;
		if (!empty($login['iduser'])) {
			$row = $this->db->query("SELECT is_admin, is_grl_set5 FROM hak_akses WHERE user_id = ? LIMIT 1", array((int) $login['iduser']))->row();
			$ok = $row && ($row->is_admin === 't' || $row->is_grl_set5 === 't');
		}
		if (!$ok) {
			$this->_bp_json(array('ok' => false, 'message' => 'Anda tidak memiliki hak akses Master Blok.'), 403);
			return false;
		}
		return true;
	}

	private function _bp_json($data, $status = 200){
		set_status_header($status);
		header('Content-Type: application/json');
		echo json_encode($data);
	}

} 