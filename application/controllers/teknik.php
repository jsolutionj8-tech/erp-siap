<?php

session_start(); //we need to start session in order to access it through CI

Class Teknik extends CI_Controller {
	public function __construct() {
		parent::__construct();
		/* Load database */
		$this->load->model('tool_model');
		$this->load->model('user');
		$this->load->model('teknik_model');
		$this->load->model('laporan_teknik_model');
		$this->load->model('accounting_model');
		$this->load->helper('url');
		if( ! ini_get('date.timezone') )
		{
			date_default_timezone_set('Asia/Jakarta');
		}
	}
	public function index(){
		$data = array(
				'view'=> 'teknik/indexTeknik.php',
				'sideMenu'=>'menu/menuTeknik.php'
		);
		
		$this->load->view('mainmenu',$data);
	}

	/*pragma mark setup preventif teknik*/
	public function setup_preventif_teknik(){
		$data['view'] = "teknik/setup_preventif_teknik.php";
		$data['sideMenu'] = "menu/menuTeknik.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function get_setup_preventif_detail(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['kode_group'] = $this->input->post('kode_group');
		$data = $this->teknik_model->model_setup_preventif_detail($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_setup_preventif_detail(){
		$method = $this->input->post('method');
		$data['kode_pt'] = $this->input->post('kode_pt');

		$data['kode'] = $this->input->post('kode');
		$data['nama'] = $this->input->post('nama');
		$status='';

		if($method == 'insert:all'){
			$result = $this->teknik_model->model_proses_setup_preventif_detail($data,$status);
		}else if($method == 'hapus'){
			$result = $this->teknik_model->model_hapus_setup_preventif_detail($data,$status);
		}else if($method == 'delete'){
			$result = $this->teknik_model->model_delete_setup_preventif_detail($data,$status);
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

	public function cetak_setup_preventif_detail(){
    	$this->load->library('fpdf');
    	$data['report'] = $this->input->get('tipe');
    	$data['kode_pt'] = $this->input->get('kode_pt');
    	$data['kode_group'] = $this->input->get('kode_group');;
    	$data['result'] = $this->teknik_model->model_setup_preventif_detail($data);
    	if ($data['result'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->view('teknik/laporan/laporan_setup_preventif_detailPDF',$data);
    	}
    }

	/*pragm mark kategori teknik*/
	public function setup_kategori_teknik(){
		$data['view'] = "teknik/setup_kategori_teknik.php";
		$data['sideMenu'] = "menu/menuTeknik.php";

		$this->load->view('mainmenu',$data);
	}

	public function detail_kategori_teknik(){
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


		$jmldata=$this->teknik_model->record_count_kategori_teknik($filter);
		$data['results'] = $this->teknik_model->fetch_data_kategori_teknik($batas,$start,$filter);

		$data['view'] = "teknik/detail_kategori_teknik.php";
		$data['sideMenu'] = "menu/menuTeknik.php";
		$data['jmlhalaman']=ceil($jmldata/$batas);

		$this->load->view('mainmenu',$data); 
		
	}

	public function get_setup_kategori_teknik(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['kode_kategori'] = $this->input->post('kode_kategori');

		$data = $this->teknik_model->model_setup_kategori_teknik_heading($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}


	public function get_setup_pekerjaan(){
		$data = $this->teknik_model->model_setup_pekerjaan();
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_setup_kategori_teknik(){
		$method = $this->input->post('method');
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['kode_kategori'] = $this->input->post('kode_kategori');
		$data['nama_kategori'] = $this->input->post('nama_kategori');

		$data['kode'] = $this->input->post('kode');
		$data['nama'] = $this->input->post('nama');
		$data['kode_id'] = $this->input->post('kode_id');
		$data['hari'] = $this->input->post('hari');
		$data['hour'] = $this->input->post('hour');
		$data['man'] = $this->input->post('man');
		$status='';

		if($method == 'insert:all'){
			$result = $this->teknik_model->model_proses_setup_kategori_teknik($data,$status);
		}else if($method == 'hapus'){
			$result = $this->teknik_model->model_hapus_setup_kategori_teknik($data,$status);
		}else if($method == 'delete'){
			$result = $this->teknik_model->model_delete_setup_kategori_teknik($data,$status);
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

	public function edit_kategori_teknik(){
		$data['kode_pt'] = $this->uri->segment(3);
		$data['kode_kategori'] = $this->uri->segment(4);

		$teknik_h = $this->teknik_model->model_setup_kategori_teknik_heading($data);
		foreach ($teknik_h as $h_teknik){
			$data['nama_pt'] = trim($h_teknik->nama_pt);
			$data['nama_kategori'] = $h_teknik->keterangan;
		}
		$data['countDetail']=0;
		$data['detail'] = $this->teknik_model->model_setup_kategori_teknik_detail($data);
		
		if ($data['detail']){
			$data['countDetail'] =count($data['detail'] );	
		}
		
		$data['view'] = "teknik/setup_kategori_teknik.php";
		$data['sideMenu'] = "menu/menuTeknik.php";

		$this->load->view('mainmenu',$data);
	}

	public function cetak_kategori_teknik(){
    	$this->load->library('fpdf');
    	$tipe = $this->input->get('tipe');
    	$data['kode_pt'] = $this->input->get('kode_pt');
    	if ($tipe == '1') {
    		$data['kode_kategori'] = $this->input->get('kode_kategori');
    	}else{
    		$data['kode_kategori'] = '*';	
    	}
    	

    	$data['h_result'] = $this->teknik_model->model_setup_kategori_teknik_heading($data);
    	$data['d_result'] = $this->teknik_model->model_setup_kategori_teknik_detail($data);
    	if ($data['h_result'] == false || $data['d_result'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->view('teknik/laporan/laporan_setup_kategori_teknikPDF',$data);
    	}
    }

	/*pragma mark adit was here*/
	public function setup_mesin_teknik(){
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
			$data['results'] = $this->teknik_model->list_setup_mesin_teknik($data,$batas,$start,$filter);
			$data['count'] = $this->teknik_model->list_setup_mesin_teknik($data,null,null,$filter);
			$jmldata = count($data['count']);

			$data['view'] = "teknik/setup_mesin_teknik.php";
			$data['sideMenu'] = "menu/menuTeknik.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}
	
	/*pragma mark setup lokasi jenis*/
	public function setup_lokasi_jenis(){
		$data['view'] = "teknik/setup_lokasi_jenis.php";
		$data['sideMenu'] = "menu/menuTeknik.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function get_setup_lokasi_jenis(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['kode_komoditi'] = $this->input->post('kode_komoditi');
		$data['status'] = $this->input->post('status');
		$data = $this->teknik_model->model_setup_lokasi_jenis($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_setup_lokasi_jenis(){
		$method = $this->input->post('method');
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['kode_komoditi'] = $this->input->post('kode_komoditi');
		$data['status'] = $this->input->post('optionStatus');

		$data['kode'] = $this->input->post('kode');
		$data['nama'] = $this->input->post('nama');
		$status='';

		if($method == 'insert:all'){
			$result = $this->teknik_model->model_proses_setup_lokasi_jenis($data,$status);
		}else if($method == 'hapus'){
			$result = $this->teknik_model->model_hapus_setup_lokasi_jenis($data,$status);
		}else if($method == 'delete'){
			$result = $this->teknik_model->model_delete_setup_lokasi_jenis($data,$status);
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

	public function cetak_setup_lokasi_jenis(){
    	$this->load->library('fpdf');
    	$data['report'] = $this->input->get('tipe');
    	$data['kode_pt'] = $this->input->get('kode_pt');
    	$data['kode_komoditi'] = '*';
    	$data['status'] = $this->input->get('optionStatus');

    	$data['result'] = $this->teknik_model->model_setup_lokasi_jenis($data);
    	if ($data['result'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->view('teknik/laporan/laporan_setup_lokasi_jenisPDF',$data);
    	}
    }


	/*pragma mark kategori master mekanik*/
	public function setup_mekanik(){
		$data['view'] = "teknik/setup_mekanik.php";
		$data['sideMenu'] = "menu/menuTeknik.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function get_mekanik_detail(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->teknik_model->model_mekanik_detail($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_setup_mekanik(){
		$method = $this->input->post('method');
		$data['kode_pt'] = $this->input->post('kode_pt');

		$data['kode'] = $this->input->post('kode');
		$data['nama'] = $this->input->post('nama');
		$status='';

		if($method == 'insert:all'){
			$result = $this->teknik_model->model_proses_setup_mekanik($data,$status);
		}else if($method == 'hapus'){
			$result = $this->teknik_model->model_hapus_setup_mekanik($data,$status);
		}else if($method == 'delete'){
			$result = $this->teknik_model->model_delete_setup_mekanik($data,$status);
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

	public function cetak_setup_mekanik(){
    	$this->load->library('fpdf');
    	$data['report'] = $this->input->get('tipe');
    	$data['kode_pt'] = $this->input->get('kode_pt');

    	$data['result'] = $this->teknik_model->model_mekanik_detail($data);
    	if ($data['result'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->view('teknik/laporan/laporan_setup_mekanikPDF',$data);
    	}
    }

	/*pragma mark setup hari libur*/
	public function setup_libur(){
		$data['view'] = "teknik/setup_libur.php";
		$data['sideMenu'] = "menu/menuTeknik.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function get_libur_detail(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['bulan'] = $this->input->post('bulan');
		$data['tahun'] = $this->input->post('tahun');
		$data = $this->teknik_model->model_libur_detail($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_setup_libur(){
		$method = $this->input->post('method');
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['bulan'] = $this->input->post('bulan');
		$data['tahun'] = $this->input->post('tahun');

		$data['kode'] = $this->input->post('kode');
		$data['nama'] = $this->input->post('nama');
		$status='';

		if($method == 'insert:all'){
			$result = $this->teknik_model->model_proses_setup_libur($data,$status);
		}else if($method == 'hapus'){
			$result = $this->teknik_model->model_hapus_setup_libur($data,$status);
		}else if($method == 'delete'){
			$result = $this->teknik_model->model_delete_setup_libur($data,$status);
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

	public function cetak_setup_libur(){
    	$this->load->library('fpdf');
    	$data['report'] = $this->input->get('tipe');
    	$data['kode_pt'] = $this->input->get('kode_pt');
    	$data['bulan'] = $this->input->get('bulan');
		$data['tahun'] = $this->input->get('tahun');

    	$data['result'] = $this->teknik_model->model_libur_detail($data);
    	if ($data['result'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->view('teknik/laporan/laporan_setup_liburPDF',$data);
    	}
    }

	/*adit was here*/

	public function setup_kendaraan_teknik(){
		if($this->session->userdata('logged_in','npk')){
			$batas=10;//items per page	
			$ispage = $this->uri->segment(3);	
			$data['nama_pt'] = strtoupper($this->input->post('filter'));
			$data['no_asset'] = strtoupper($this->input->post('filter'));
			$filter = 'or';
			if($ispage != ""){
		        $data['page'] = $ispage;
				$start = ($ispage-1)*$batas;
			}
			else {
				$data['page'] = 1;
				$start = 0;
			}
			$data['results'] = $this->teknik_model->list_setup_kendaraan_teknik($data,$batas,$start,$filter);
			$data['count'] = $this->teknik_model->list_setup_kendaraan_teknik($data,null,null,$filter);
			$jmldata = count($data['count']);

			$data['view'] = "teknik/setup_kendaraan_teknik.php";
			$data['sideMenu'] = "menu/menuTeknik.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function form_setup_mesin_teknik(){
		if($this->session->userdata('logged_in','npk')){
			$data['view'] = "teknik/form_setup_mesin_pabrik.php";
			$data['sideMenu'] = "menu/menuTeknik.php";
			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function form_setup_kendaraan_teknik(){
		if($this->session->userdata('logged_in','npk')){
			$data['view'] = "teknik/form_setup_kendaraan_teknik.php";
			$data['sideMenu'] = "menu/menuTeknik.php";
			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}


	/* pragma mark setup timbangan */
	public function setup_pic_timbangan(){
		$data['view'] = "teknik/setup_pic_timbangan.php";
		$data['sideMenu'] = "menu/menuTeknik.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function get_pic_timbang_detail(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->teknik_model->model_pic_timbang_detail($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_setup_pic_timbang(){
		$method = $this->input->post('method');
		$data['kode_pt'] = $this->input->post('kode_pt');

		$data['kode'] = $this->input->post('kode');
		$data['nama'] = $this->input->post('nama');
		$status='';

		if($method == 'insert:all'){
			$result = $this->teknik_model->model_proses_setup_pic_timbang($data,$status);
		}else if($method == 'hapus'){
			$result = $this->teknik_model->model_hapus_setup_pic_timbang($data,$status);
		}else if($method == 'delete'){
			$result = $this->teknik_model->model_delete_setup_pic_timbang($data,$status);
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

	public function cetak_setup_pic_timbang(){
    	$this->load->library('fpdf');
    	$data['report'] = $this->input->get('tipe');
    	$data['kode_pt'] = $this->input->get('kode_pt');

    	$data['result'] = $this->teknik_model->model_pic_timbang_detail($data);
    	if ($data['result'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->view('teknik/laporan/laporan_setup_pic_timbangPDF',$data);
    	}
    }

	/*pragma mark preventif maintenis teknik*/
	public function trans_prev_schedule_teknik(){
		$data['view'] = "teknik/trans_prev_schedule_mesin_teknik.php";
		$data['sideMenu'] = "menu/menuTeknik.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function get_trans_prev_schedule_teknik(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['first_date'] = $this->input->post('first_date');
		$data['end_date'] = $this->input->post('end_date');
		$data = $this->teknik_model->model_rept_trans_prev_schedule_mesin($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_mh_list(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->teknik_model->model_list_mh($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_preventif_teknik(){
		$method = $this->input->post('method');
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['first_date'] = $this->input->post('first_date');
		$data['end_date'] = $this->input->post('end_date');

		$data['tgl_plan'] = $this->input->post('tgl_plan');
		$data['kode_asset'] = $this->input->post('kode_asset');
		$data['nama_asset'] = $this->input->post('nama_asset');
		$data['kode_maintenance'] = $this->input->post('kode_maintenance');
		$data['status_maintenance'] = $this->input->post('status_maintenance');
		$data['tgl_realisasi'] = $this->input->post('tgl_realisasi');
		$data['hour'] = $this->input->post('hour');
		$data['man'] = $this->input->post('man');
		$data['kode_prioritas'] = $this->input->post('kode_prioritas');

		$status='';

		if($method == 'insert:all'){
			$result = $this->teknik_model->model_proses_preventif_teknik($data,$status);
		}else if($method == 'hapus'){
			$result = $this->teknik_model->model_hapus_preventif_teknik($data,$status);
		}else if($method == 'delete'){
			$result = $this->teknik_model->model_delete_preventif_teknik($data,$status);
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

	public function cetak_preventif_teknik(){
    	$this->load->library('fpdf');
    	$tipe = $this->input->get('tipe');
    	$data['kode_pt'] = $this->input->get('kode_pt');
		$data['first_date'] = $this->input->get('first_date');
		$data['end_date'] = $this->input->get('end_date');

    	$data['result'] = $this->teknik_model->model_rept_trans_prev_schedule_mesin($data);

    	if ($data['result'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		if ($tipe == '1') {
    			$this->load->view('teknik/laporan/laporan_trans_preventif_teknikPDF',$data);
    		}else{
    			$this->load->view('teknik/laporan/laporan_trans_work_orderPDF',$data);
    		}
    	}
    }

    public function cetak_trans_teknik(){
    	$this->load->library('fpdf');
    	$data['report'] = $this->input->get('tipe');
    	$data['kode_pt'] = $this->input->get('kode_pt');
		$data['first_date'] = $this->input->get('first_date');
		$data['end_date'] = $this->input->get('end_date');

    	$data['result'] = $this->teknik_model->model_rept_trans_prev_schedule_mesin($data);

    	if ($data['result'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->view('teknik/laporan/laporan_trans_teknik_alatPDF',$data);
    	}
    }

    /*pragma mark perbaikan alat*/
	public function get_transaksi_perbaikan_alat(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['kode_skb'] = $this->input->post('kode_skb');
		$data['kode_asset'] = $this->input->post('kode_asset');
		$data['tgl_repair'] = $this->input->post('tgl_repair');
		$data['kode_hm'] = $this->input->post('kode_hm');

		$data = $this->teknik_model->model_transaksi_perbaik_alat($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_perbaikan_alat(){
		$method = $this->input->post('fmethod');
		$data['kode_pt'] = $this->input->post('fkode_pt');
		$data['kode_skb'] = $this->input->post('kode_skb');
		$data['kode_asset'] = $this->input->post('fkode_asset');
		$data['tgl_repair'] = $this->input->post('tgl_repair');
		$data['kode_hm'] = $this->input->post('nilai_hm');

		$data['kode'] = $this->input->post('kode_serie');
		$data['nama'] = $this->input->post('nama_serie');
		$data['qty_serie'] = $this->input->post('qty_serie');
		$data['kode_npk'] = $this->input->post('dkode_npk');
		$data['kode_mh'] = $this->input->post('dkode_mh');
		$status='';

		if($method == 'insert:all'){
			$result = $this->teknik_model->model_proses_perbaikan_alat($data,$status);
		}else if($method == 'hapus'){
			$result = $this->teknik_model->model_hapus_perbaikan_alat($data,$status);
		}else if($method == 'delete'){
			$result = $this->teknik_model->model_delete_perbaikan_alat($data,$status);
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

	public function cetak_perbaikan_alat(){
    	$this->load->library('fpdf');
    	$data['report'] = $this->input->get('tipe');
    	$data['kode_pt'] = $this->input->get('kode_pt');
		$data['kode_skb'] = '*';
		$data['kode_asset'] = $this->input->get('kode_asset');
		$data['tgl_repair'] = '*';
		$data['kode_hm'] = '*';
    	$data['result'] = $this->teknik_model->model_transaksi_perbaik_alat($data);

    	if ($data['result'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->view('teknik/laporan/laporan_trans_perbaikan_alatPDF',$data);
    	}
    }

    public function proses_repair_field(){
		$method = $this->input->post('fmethod');
		$data['kode_pt'] = $this->input->post('fkode_pt');
		$data['kode'] = $this->input->post('kode_repair');
		$data['nama'] = $this->input->post('nama_repair');
		$status='';

		if($method == 'insert:all'){
			$result = $this->teknik_model->model_proses_repair_field($data,$status);
		}else if($method == 'hapus'){
			$result = $this->teknik_model->model_hapus_repair_field($data,$status);
		}else if($method == 'delete'){
			$result = $this->teknik_model->model_delete_repair_field($data,$status);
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



	/*adit was here*/
	public function trans_prev_schedule_kendaraan(){
		$data['view'] = "teknik/trans_prev_schedule_mesin_kendaraan.php";
		$data['sideMenu'] = "menu/menuTeknik.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function get_trans_prev_schedule_kedaraan(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['tgl_awal'] = $this->input->post('tgl_awal');
		$data['tgl_akhir'] = $this->input->post('tgl_akhir');
		$data = $this->teknik_model->model_trans_prev_schedule_kendaraan($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function perubahan_status(){
		$data['view'] = "teknik/trans_perubahan_status.php";
		$data['sideMenu'] = "menu/menuTeknik.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function get_list_asset(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->teknik_model->model_list_asset($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}




























	/*pragma mark perbaikan alat*/
	public function trans_penggantian_parts(){
		$data['view'] = "teknik/trans_penggantian_parts.php";
		$data['sideMenu'] = "menu/menuTeknik.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function get_asset_list(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->teknik_model->model_asset_list($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_penggantian_parts_detail(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['kode_asset'] = $this->input->post('kode_asset');
		$data['tanggal'] = $this->input->post('tanggal');
		$data = $this->teknik_model->model_penggantian_parts_detail($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_penggantian_parts(){
		$method = $this->input->post('method');
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['kode_skb'] = $this->input->post('kode_skb');
		$data['kode_asset'] = $this->input->post('kode_asset');
		$data['tgl_repair'] = $this->input->post('tanggal');
		$data['kode_hm'] = $this->input->post('nilai_hm');

		$data['kode'] = $this->input->post('kode_serie');
		$data['nama'] = $this->input->post('nama_serie');
		$data['qty_serie'] = $this->input->post('qty_serie');
		$data['kode_npk'] = $this->input->post('dkode_npk');
		$data['kode_mh'] = $this->input->post('dkode_mh');
		$status='';

		if($method == 'insert:all'){
			$result = $this->teknik_model->model_proses_penggantian_parts($data,$status);
		}else if($method == 'hapus'){
			$result = $this->teknik_model->model_hapus_penggantian_parts($data,$status);
		}else if($method == 'delete'){
			$result = $this->teknik_model->model_delete_penggantian_parts($data,$status);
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


	/*adit was here*/
	public function get_kategori_maintenance(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['kode'] = $this->input->post('kode');
		$data = $this->teknik_model->list_kategori_maintenance($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_kategori_maintenance_detail(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['kode'] = $this->input->post('kode');
		$data = $this->teknik_model->list_kategori_maintenance_detail($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_kode_maintenance(){
		$data['kode_pt'] = $this->input->post('kode_pt');

		$data = $this->teknik_model->list_kode_maintenance($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	public function get_kode_kerja(){
		$data['kode_pt'] = $this->input->post('kode_pt');

		$data = $this->teknik_model->list_kode_kerja($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function setup_teknik_post(){


		$data['sync'] = $this->input->post('sync');
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['no_asset'] = $this->input->post('barcode-id');
		$data['status'] = $this->input->post('optionStatus');
		$data['kategori'] = $this->input->post('kategori');
		$data['tanggal'] = $this->input->post('tanggal');
		$data['nama_asset'] = $this->input->post('nama_asset');
		$data['plan_akhir'] = $this->input->post('plan_akhir');
		$data['tgl_reschedule'] = $this->input->post('tgl_reschedule');
		$type = $this->input->post('type');

		$dataDetail = array(
			'cek' => $this->input->post('cek'),
			'kode' => $this->input->post('kode'),
			'hide_kode' => $this->input->post('hid_kode'),
			'nama' => $this->input->post('nama'),
			'start' => $this->input->post('start'),
			'kode_kerja' => $this->input->post('kode_kerja'),
			'hari' => $this->input->post('hari'),
			'hour' => $this->input->post('hour'),
			'man' => $this->input->post('man'),
			'end' => $this->input->post('end'),
			'status_prior' => $this->input->post('status_prior')

		);	
			if ($type == "proses"){
			$sql = $this->teknik_model->proses_plan_maintenance($data,$dataDetail);
		 }else if($type == "reschedule"){
		 	$sql = $this->teknik_model->proses_reschedule($data,$dataDetail);
		 }else{
		 	$sql = $this->teknik_model->setup_mesin_insert($data,$dataDetail);
		 }
			

		if ($sql == true){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
			
		}		
	
		echo json_encode($output);
	}

	public function setup_teknik_delete_detail(){
		$data['kode_maintenance'] = $this->input->post('id1');
		$data['kode_pt'] = $this->input->post('id_heading1');
		$data['no_asset'] = $this->input->post('id_heading2');

		$result = $this->teknik_model->setup_teknik_detail_delete($data);
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	public function edit_setup_mesin_pabrik(){
		$datax['kode_pt'] = $this->uri->segment(3);
		$datax['kode_pt'] = str_replace('%20',' ',$datax['kode_pt']);
		$datax['no_asset'] = str_replace('_','/',$this->uri->segment(4));
		$datax['no_asset'] = str_replace('%20',' ',$datax['no_asset']);
		if($this->session->userdata('logged_in','npk')){			
			$ppHd = $this->teknik_model->list_setup_mesin_teknik($datax);
			foreach ($ppHd as $ppH){
				$data['kode_pt']  = $ppH->kode_pt;
				$data['no_asset'] =  $ppH->no_asset;
				$data['kategori']       =  $ppH->kode_kategori;
				$data['nama_kategori']  =  $ppH->nama_kategori;
				$data['nama_asset']     =  $ppH->nama_barang;
				$data['tanggal']        =  $ppH->tanggal;
				$data['status']         =  $ppH->status;
				$data['nama_pt']        =  $ppH->nama_pt;
			}

			$data['detail'] = $this->teknik_model->get_setup_mesin_detail($datax);
			if ($data['detail']){
				$data['countDetail'] =count($data['detail'] );	
			}
			$data['view'] = "teknik/form_setup_mesin_pabrik.php";
			$data['sideMenu'] = "menu/menuTeknik.php";

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function delete_setup_teknik(){
		$data['kode_pt']  = $this->input->post('id1');		
		$data['no_asset']  = $this->input->post('id2');		
		$cek = $this->teknik_model->get_setup_mesin_detail($data);

		if ($cek){
			$output=array('output'=>'isdetail');
 		}else{
			$sql = $this->teknik_model->setupMesinDelete($data);
			if ($sql){
				
				$output=array('output'=>'true');
			}else{
				$output=array('output'=>'false');
			}
		}
		echo json_encode($output);


	}

	public function get_setup_mesin_detail(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['no_asset'] = $this->input->post('no_asset');
		$data = $this->teknik_model->get_setup_mesin_detail($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_setup_mesin(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->teknik_model->list_setup_mesin_teknik($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	
	public function ubah_status_mesin(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['no_asset'] =$this->input->post('no_asset');
		$data['optionStatus'] =$this->input->post('optionStatus');
		$data['optionStatusUbah'] =$this->input->post('optionStatusUbah');
		$sql = $this->teknik_model->ubah_status_mesin($data);
		if ($sql){				
			$output=array('output'=>'true');
		}else{
			$output=array('output'=>'false');
		}

		echo json_encode($output);
	}

	/*pragma mark perbaikan alat*/
	public function trans_pemakaian_oli(){
		$data['view'] = "teknik/trans_oil_bbm.php";
		$data['sideMenu'] = "menu/menuTeknik.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function get_item_pekerjaan(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->teknik_model->get_item_pekerjaan($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function setup_oli_insert(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['kode_asset'] = $this->input->post('kode_asset');
		$data['kode_skb'] = $this->input->post('kode_skb');
		$data['tanggal'] = $this->input->post('tanggal');
		$data['nilai_hm'] = $this->input->post('nilai_hm');
		$data['sync'] = $this->input->post('sync');

		$dataDetail = array(
			'kode_serie' =>$this->input->post('kode_serie'),
			'last_serie'=>$this->input->post('hid_kode_serie'),
			'nama_serie'=>$this->input->post('nama_serie'),
			'item_pekerjaan'=>$this->input->post('item_pekerjaan'),
			'nama_pekerjaan'=>$this->input->post('nama_pekerjaan'),
			'qty'=>$this->input->post('qty')
		);

		$sql = $this->teknik_model->setup_oli_insert($data,$dataDetail);
		if ($sql){				
			$output=array('output'=>'true');
		}else{
			$output=array('output'=>'false');
		}

		echo json_encode($output);
	}

	public function setup_oli_delete_detail(){
		$data['kode_serie'] = $this->input->post('id1');
		$data['kode_pt'] = $this->input->post('id_heading1');
		$data['kode_asset'] = $this->input->post('id_heading2');		
		$data['kode_skb'] = $this->input->post('id_heading3');
		$data['tanggal'] = $this->input->post('id_heading4');
		$data['nilai_hm'] = $this->input->post('id_heading5');

		$result = $this->teknik_model->setup_oil_detail_delete($data);
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	public function list_setup_oil(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['kode_asset'] = $this->input->post('kode_asset');
		$data['kode_skb'] = $this->input->post('kode_skb');
		$data['tanggal'] = $this->input->post('tanggal');
		$data['nilai_hm'] = $this->input->post('nilai_hm');
		$data = $this->teknik_model->get_setup_oil($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function list_setup_oil_bbm(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->teknik_model->get_setup_oil_bbm($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function setup_kode_oil_insert(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['sync'] = $this->input->post('sync');
		
		$dataDetail = array(
			'item_bbm' =>$this->input->post('item_bbm'),
			'hid_item_bbm'=>$this->input->post('hid_item_bbm'),
			'nama_item'=>$this->input->post('nama_item'),
		);
		$status='';
		$sql = $this->teknik_model->setup_kode_oli_insert($data,$dataDetail,$status);
		if ($sql){				
			$output=array('output'=>'true');
		}else{
			$output=array('output'=>'false');
		}

		echo json_encode($output);
	}

	public function kode_oli_delete_detail(){
		$data['kode_oil'] = $this->input->post('id1');
		$data['kode_pt'] = $this->input->post('id_heading1');


		$result = $this->teknik_model->kode_oil_detail_delete($data);
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	public function cetak_setup_teknik(){
		$this->load->library('fpdf');
		$data['kode_pt'] = str_replace('_','/',$this->uri->segment(3));
		$data['no_asset'] = str_replace('_','/',$this->uri->segment(4));
    	$data['site_fullname'] = $this->accounting_model->getSiteFullName($data['kode_pt']);
		$data['firstlevel'] = $this->laporan_teknik_model->firstlevelSM($data);
		$data['secondlevel'] = $this->laporan_teknik_model->secondLevelSM($data);
		$this->load->view('teknik/laporan/pabrik_master7',$data);
	}

	public function cetak_setup_oil(){
		$this->load->library('fpdf');
		$data['kode_pt'] = str_replace('_','/',$this->uri->segment(3));
		$data['kode_asset'] = str_replace('_','/',$this->uri->segment(4));
		$data['kode_skb'] = str_replace('_','/',$this->uri->segment(5));
		$data['tanggal'] = str_replace('_','/',$this->uri->segment(6));
		//$data['site_fullname'] = $this->accounting_model->getSiteFullName($data['kode_pt']);
		$data['firstlevel'] = $this->laporan_teknik_model->firstlevelTOB($data);
		$data['secondlevel'] = $this->laporan_teknik_model->secondLevelTOB($data);
		$this->load->view('teknik/laporan/pabrik_trans4',$data);
	}

	public function rpt_maintenance(){
		$data['view'] = "teknik/laporan/report_maintenance.php";
		$data['sideMenu'] = "menu/menuTeknik.php";

		$this->load->view('mainmenu',$data);
	}

	public function cetak_maintenance(){
		$this->load->library('fpdf');
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['kode_asset'] = $this->input->post('kode_asset');
		$data['nama_asset'] = $this->input->post('nama_asset');
		$data['bulan'] = $this->input->post('bulan');
		$data['tahun'] = $this->input->post('tahun');
		$data['kode_maintain1'] = $this->input->post('kode_maintain1');
		$data['kode_maintain2'] = $this->input->post('kode_maintain2');
		$data['site_fullname'] = $this->accounting_model->getSiteFullName($data['kode_pt']);
		$data['firstlevel'] = $this->laporan_teknik_model->firstlevelMaintenance($data);
		$data['secondlevel'] = $this->laporan_teknik_model->secondLevelMaintenance($data);
		$data['thirdlevel'] = $this->laporan_teknik_model->thirdLevelMaintenance($data);
		$this->load->view('teknik/laporan/pabrik_rpt1',$data);
	}

	public function rpt_time_maintenance(){
		$data['view'] = "teknik/laporan/report_time_maintenance.php";
		$data['sideMenu'] = "menu/menuTeknik.php";

		$this->load->view('mainmenu',$data);
	}

	public function cetak_time_maintenance(){
		$this->load->library('fpdf');
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['kode_asset'] = $this->input->post('kode_asset');
		$data['nama_asset'] = $this->input->post('nama_asset');
		$data['bulan'] = $this->input->post('bulan');
		$data['tahun'] = $this->input->post('tahun');
		$data['kode_maintain1'] = $this->input->post('kode_maintain1');
		$data['kode_maintain2'] = $this->input->post('kode_maintain2');
		$data['site_fullname'] = $this->accounting_model->getSiteFullName($data['kode_pt']);
		$data['firstlevel'] = $this->laporan_teknik_model->firstlevelMaintenance($data);
		$data['secondlevel'] = $this->laporan_teknik_model->secondLevelMaintenance($data);
		$data['thirdlevel'] = $this->laporan_teknik_model->thirdLevelMaintenance($data);
		$aksi = $this->input->post('aksi');

		if ($aksi == '1') {
			$this->load->view('teknik/laporan/pabrik_rpt2_1',$data);
		}else{
			$this->load->view('teknik/laporan/pabrik_rpt2_2',$data);
		}
		
	}
	public function get_setup_prioritas(){
		$data = $this->teknik_model->list_prioritas();
		$output=array('data'=>$data);
		echo json_encode($output);
	}


	// pragma mark item teknik
	public function setup_item_teknik(){
		$data['view'] = "teknik/setup_item_teknik.php";
		$data['sideMenu'] = "menu/menuTeknik.php";
		$data['detail'] = $this->teknik_model->list_item_teknik($data);
		$this->load->view('mainmenu',$data);
	}

	public function proses_item_teknik(){
		$method = $this->input->post('method');
		$data['kode'] = $this->input->post('kode_item');
		$data['nama'] = $this->input->post('nama_item');
		$data['satuan'] = $this->input->post('satuan');
		$status='';

		if($method == 'insert:all'){
			$result = $this->teknik_model->proses_item_teknik($data,$status);
		}else if($method == 'hapus'){
			$result = $this->teknik_model->hapus_item_teknik($data,$status);
		}else if($method == 'delete'){
			$result = $this->teknik_model->delete_item_teknik($data,$status);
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

	public function cetak_item_teknik(){
    	$this->load->library('fpdf');
    	$data['report'] = $this->input->get('tipe');
    	$data['result'] = $this->teknik_model->list_item_teknik($data);
    	if ($data['result'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->view('teknik/laporan/laporan_item_teknikPDF',$data);
    	}
    }

    // pragma mark hm bulanan
	public function setup_hm_bulanan(){
		$data['view'] = "teknik/setup_hm_bulanan.php";
		$data['sideMenu'] = "menu/menuTeknik.php";
		$this->load->view('mainmenu',$data);
	}

	public function list_hm_bulanan(){
		$data['tahun'] = $this->input->post('tahun');
		$data = $this->teknik_model->list_hm_bulanan($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_hm_bulanan(){
		$method = $this->input->post('method');
		$data['tahun'] = $this->input->post('tahun');
		$data['kode'] = $this->input->post('kode_bulan');
		$data['hm'] = $this->input->post('hm');
		$data['keterangan'] = $this->input->post('keterangan');
		$status='';

		if($method == 'insert:all'){
			$result = $this->teknik_model->proses_hm_bulanan($data,$status);
		}else if($method == 'hapus'){
			$result = $this->teknik_model->hapus_hm_bulanan($data,$status);
		}else if($method == 'delete'){
			$result = $this->teknik_model->delete_hm_bulanan($data,$status);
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

	public function cetak_hm_bulanan(){
    	$this->load->library('fpdf');
    	$data['report'] = $this->input->get('tipe');
    	$data['tahun'] = $this->input->get('tahun');
    	$data['result'] = $this->teknik_model->list_hm_bulanan($data);
    	if ($data['result'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->view('teknik/laporan/laporan_hm_bulananPDF',$data);
    	}
    }


    //trans operasional teknik
	public function trans_operasional_teknik(){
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
			$data['results'] = $this->teknik_model->list_operasional_teknik_gr($data,$batas,$start,$filter);
			$data['count'] = $this->teknik_model->list_operasional_teknik_gr($data,null,null,$filter);
			$jmldata = count($data['count']);

			$data['view'] = "teknik/trans_operasional_teknik.php";
			$data['sideMenu'] = "menu/menuTeknik.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function list_operasional_teknik(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['kode_asset'] = $this->input->post('kode_asset');
		$data['tgl_transaksi'] = $this->input->post('tgl_transaksi');
		$data = $this->teknik_model->list_operasional_teknik($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function list_status_teknik(){
		$data = $this->teknik_model->list_status_teknik();
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function list_item_teknik(){
		$data = $this->teknik_model->list_item_teknik();
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_operasional_teknik(){
		$method = $this->input->post('method');
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['kode_asset'] = $this->input->post('kode_asset');
		$data['tgl_transaksi'] = $this->input->post('tgl_transaksi');
		$data['kode_status'] = $this->input->post('kode_status');
		$data['kode_hiddena'] = $this->input->post('kode_hiddena');
		$data['kode_pekerjaan'] = $this->input->post('kode_pekerjaan');
		$data['kode_hiddenb'] = $this->input->post('kode_hiddenb');
		$data['qty'] = $this->input->post('qty');
		$data['lokasi'] = $this->input->post('lokasi');
		$data['hm_awal'] = $this->input->post('hm_awal');
		$data['hm_akhir'] = $this->input->post('hm_akhir');
		$data['hasil'] = $this->input->post('hasil');
		$data['jam_awal'] = $this->input->post('jam_awal');
		$data['kode_hiddenc'] = $this->input->post('kode_hiddenc');
		$data['jam_akhir'] = $this->input->post('jam_akhir');
		$data['kode_hiddend'] = $this->input->post('kode_hiddend');
		$data['total_jam'] = $this->input->post('total_jam');
		$data['satuan'] = $this->input->post('satuan');
		$data['bulan_tanam'] = $this->input->post('bulan_tanam');
		$data['tahun_tanam'] = $this->input->post('tahun_tanam');
		$data['periode_panen'] = $this->input->post('periode_panen');
		$data['tm'] = $this->input->post('tm');
		$data['kode_skb'] = $this->input->post('kode_skb');
		$data['kode_barcode'] = $this->input->post('kode_barcode');
		$data['kode_npk1'] = $this->input->post('no_npk1');
		$data['kode_npk2'] = $this->input->post('no_npk2');
		$data['kode_npk3'] = $this->input->post('no_npk3');
		$data['kode_npk4'] = $this->input->post('no_npk4');
		$type = $this->input->post('type');
		$status='';


		// print_r($data);
		// die();
		$table="pabrik.transaksi_operasional_teknik";
		$field_trans="tgl_transaksi";
		$field_posting="tgl_posting";
		$tgl_trans = $data['tgl_transaksi'];
		$kode_pt = $data['kode_pt'];
		$cek_post = $this->tool_model->cek_posting($table,$field_posting,$field_trans,$tgl_trans,$kode_pt);
		if($cek_post){
			$no_transaksi = $data['kode_pt'].$data['kode_asset'].$data['tgl_transaksi'].'-2';
			$cek_approval = $this->tool_model->cek_approval($no_transaksi);
			if($cek_approval){
				if($type  =='posting'){
					$cek = $this->teknik_model->list_operasional_teknik($data);
					if ($cek == false){				
						$output=array('output'=>'zero');
			 		}else{
			 			$dataDetail='';
			 			$status='';
			 			$no_trans='';
						$sql = $this->teknik_model->posting_teknikOpr($data,$dataDetail,$status,$no_trans);


						if ($sql == true){

							$output=array('output'=>'posted');	
						}else{
							if ($status=='not_balance'){
								$output=array('output'=>'not_balance','no_trans'=>$no_trans);				
							}else if ($status=='empty_auto_jurnal'){
								$output=array('output'=>'empty_auto_jurnal','no_trans'=>$no_trans);				
							}else if ($status=='empty_activity'){
								$output=array('output'=>'empty_activity','no_trans'=>$no_trans);				
							}else if ($status == false){
								$output=array('output'=>'false');
							}					
						}
					}
				}else{
					if($method == 'insert:all'){
						$result = $this->teknik_model->proses_operasional_teknik($data,$status);
					}else if($method == 'hapus'){
						$result = $this->teknik_model->hapus_operasional_teknik($data,$status);
					}else if($method == 'update'){
						$result = $this->teknik_model->update_operasional_teknik($data,$status);
					}else if($method == 'delete'){
						$result = $this->teknik_model->delete_operasional_teknik($data,$status);
					}else{
						$result = "";
					}	

					if ($result){
						$output=array('output'=>'true');	
					}else{
						$output=array('output'=>'fail');
					}
				}	
			}else{
				$output=array('output'=>'approved');
			}
		}else{
			$output=array('output'=>'not_post');
		}
	
		echo json_encode($output);
	}

	public function cetak_operasional_teknik(){
    	$this->load->library('fpdf');
    	if(empty($_POST)){
    		$data['kode_pt'] = $this->input->get('kode_pt');
	    	$data['kode_asset'] = $this->input->get('kode_asset');
	    	$data['tgl_transaksi'] = $this->input->get('tgl_transaksi');
    	}else{
    		$data['kode_pt'] = $this->input->post('kode_pt');
	    	$data['kode_asset'] = $this->input->post('kode_asset');
	    	$data['tgl_transaksi'] = $this->input->post('tgl_transaksi');
    	}
    	

    	$data['firstlevel'] = $this->laporan_teknik_model->firstLevelTeknikOpr($data);
    	if ($data['firstlevel'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->view('teknik/laporan/rpt_tek5',$data);
    	}
    }

    public function posting_all_opr_teknik(){
    	$data['detail'] = $this->accounting_model->list_periode_akuntansi();
		$data['view'] = "teknik/posting_opr_tek_all.php";
		$data['sideMenu'] = "menu/menuTeknik.php";
	
		$this->load->view('mainmenu',$data);

	}

	public function post_tek_opr_seluruh(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$param['id_posting'] = $this->input->post('id_posting');
		$param['sampaiTanggal'] = $this->input->post('sampaiTanggal');
		$awal=0;
     	$akhir=count($data['kode_pt']) - 1;

     	$condition=true;
		for ($i = $awal ; $i <= $akhir ; $i++){
			$param['kode_pt'] = $data['kode_pt'][$i];
			$dataDetail="";
			$status="";
			$no_trans="";
			$sql = $this->teknik_model->posting_teknikOpr($param,$dataDetail,$status,$no_trans);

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

	public function cek_trans_operasional_teknik(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['kode_asset'] = $this->input->post('kode_asset');
		$data['tgl_transaksi'] = $this->input->post('tgl_transaksi');
		$data = $this->teknik_model->list_operasional_teknik($data);
		$jum = count($data);
		if($jum > 0 ){
			$output=array('output'=>'true');
		}else{
			$output=array('output'=>'false');
		}

		echo json_encode($output);
	}

	public function form_operasional_teknik(){
		$data['view'] = "teknik/form_operasional_teknik.php";
		$data['sideMenu'] = "menu/menuTeknik.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function edit_operasional_teknik(){
		$data['kode_pt'] = $this->uri->segment(3);
		$data['kode_asset'] = $this->uri->segment(4);
		$data['tgl_transaksi'] = str_replace('_','/',$this->uri->segment(5));

		$data['countDetail']=0;
		$data['detail'] = $this->teknik_model->list_operasional_teknik($data);
		$data['h_flag'] = $data['detail'][0]->flag;
		$data['kode_pt'] = $data['detail'][0]->kode_pt;
		$data['nama_pt'] = $data['detail'][0]->nama_pt;
		$data['kode_asset'] = $data['detail'][0]->no_asset;
		$data['nama_asset'] = $data['detail'][0]->nama_asset;
		$data['tgl_transaksi'] = $data['detail'][0]->tgl_transaksi;
		$data['lokasi'] = $data['detail'][0]->lokasi;
		$data['kode_npk1'] =  $data['detail'][0]->kode_npk1;	
		$data['kode_npk2'] =  $data['detail'][0]->kode_npk2;	
		$data['kode_npk3'] =  $data['detail'][0]->kode_npk3;	
		$data['kode_npk4'] =  $data['detail'][0]->kode_npk4;	

		$data['namanpk1']   =  $data['detail'][0]->nama_npk1;
		$data['namanpk2']   =  $data['detail'][0]->nama_npk2;
		$data['namanpk3']   =  $data['detail'][0]->nama_npk3;
		$data['namanpk4']   =  $data['detail'][0]->nama_npk4;
		if ($data['detail']){
			$data['countDetail'] =count($data['detail'] );	
		}
		
		$data['view'] = "teknik/form_operasional_teknik.php";
		$data['sideMenu'] = "menu/menuTeknik.php";

		$this->load->view('mainmenu',$data);
	}
}


