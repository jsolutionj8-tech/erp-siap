<?php

session_start(); //we need to start session in order to access it through CI

Class Pabrik extends CI_Controller {
	public function __construct() {
		parent::__construct();
		/* Load database */
		$this->load->model('tool_model');
		$this->load->model('user');
		$this->load->model('pabrik_model');
		$this->load->model('laporan_pabrik_model');
		$this->load->model('accounting_model');
		$this->load->helper('url');
		if( ! ini_get('date.timezone') )
		{
			date_default_timezone_set('Asia/Jakarta');
		}
	}
	public function index(){
		$data = array(
				'view'=> 'pabrik/indexPabrik.php',
				'sideMenu'=>'menu/menuPabrik.php'
		);
		
		$this->load->view('mainmenu',$data);
	}

	/*pragma mark setup preventif pabrik*/
	public function setup_preventif_pabrik(){
		$data['view'] = "pabrik/setup_preventif_pabrik.php";
		$data['sideMenu'] = "menu/menuPabrik.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function get_setup_perusahaan(){
		$data = $this->pabrik_model->model_setup_perusahaan();
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_setup_preventif_detail(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['kode_group'] = $this->input->post('kode_group');
		$data = $this->pabrik_model->model_setup_preventif_detail($data);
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
			$result = $this->pabrik_model->model_proses_setup_preventif_detail($data,$status);
		}else if($method == 'hapus'){
			$result = $this->pabrik_model->model_hapus_setup_preventif_detail($data,$status);
		}else if($method == 'delete'){
			$result = $this->pabrik_model->model_delete_setup_preventif_detail($data,$status);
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
    	$data['result'] = $this->pabrik_model->model_setup_preventif_detail($data);
    	if ($data['result'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->view('pabrik/laporan/laporan_setup_preventif_detailPDF',$data);
    	}
    }

	/*pragm mark kategori pabrik*/
	public function setup_kategori_pabrik(){
		$data['view'] = "pabrik/setup_kategori_pabrik.php";
		$data['sideMenu'] = "menu/menuPabrik.php";

		$this->load->view('mainmenu',$data);
	}

	public function detail_kategori_pabrik(){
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


		$jmldata=$this->pabrik_model->record_count_kategori_pabrik($filter);
		$data['results'] = $this->pabrik_model->fetch_data_kategori_pabrik($batas,$start,$filter);

		$data['view'] = "pabrik/detail_kategori_pabrik.php";
		$data['sideMenu'] = "menu/menuPabrik.php";
		$data['jmlhalaman']=ceil($jmldata/$batas);

		$this->load->view('mainmenu',$data); 
		
	}

	public function get_setup_kategori_pabrik(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['kode_kategori'] = $this->input->post('kode_kategori');

		$data = $this->pabrik_model->model_setup_kategori_pabrik_heading($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}


	public function get_setup_pekerjaan(){
		$data = $this->pabrik_model->model_setup_pekerjaan();
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_setup_kategori_pabrik(){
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
			$result = $this->pabrik_model->model_proses_setup_kategori_pabrik($data,$status);
		}else if($method == 'hapus'){
			$result = $this->pabrik_model->model_hapus_setup_kategori_pabrik($data,$status);
		}else if($method == 'delete'){
			$result = $this->pabrik_model->model_delete_setup_kategori_pabrik($data,$status);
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

	public function edit_kategori_pabrik(){
		$data['kode_pt'] = $this->uri->segment(3);
		$data['kode_kategori'] = $this->uri->segment(4);

		$pabrik_h = $this->pabrik_model->model_setup_kategori_pabrik_heading($data);
		foreach ($pabrik_h as $h_pabrik){
			$data['nama_pt'] = trim($h_pabrik->nama_pt);
			$data['nama_kategori'] = $h_pabrik->keterangan;
		}
		$data['countDetail']=0;
		$data['detail'] = $this->pabrik_model->model_setup_kategori_pabrik_detail($data);
		
		if ($data['detail']){
			$data['countDetail'] =count($data['detail'] );	
		}
		
		$data['view'] = "pabrik/setup_kategori_pabrik.php";
		$data['sideMenu'] = "menu/menuPabrik.php";

		$this->load->view('mainmenu',$data);
	}

	public function cetak_kategori_pabrik(){
    	$this->load->library('fpdf');
    	$tipe = $this->input->get('tipe');
    	$data['kode_pt'] = $this->input->get('kode_pt');
    	if ($tipe == '1') {
    		$data['kode_kategori'] = $this->input->get('kode_kategori');
    	}else{
    		$data['kode_kategori'] = '*';	
    	}
    	

    	$data['h_result'] = $this->pabrik_model->model_setup_kategori_pabrik_heading($data);
    	$data['d_result'] = $this->pabrik_model->model_setup_kategori_pabrik_detail($data);
    	if ($data['h_result'] == false || $data['d_result'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->view('pabrik/laporan/laporan_setup_kategori_pabrikPDF',$data);
    	}
    }

	/*pragma mark adit was here*/
	public function setup_mesin_pabrik(){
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
			$data['results'] = $this->pabrik_model->list_setup_mesin_pabrik($data,$batas,$start,$filter);
			$data['count'] = $this->pabrik_model->list_setup_mesin_pabrik($data,null,null,$filter);
			$jmldata = count($data['count']);

			$data['view'] = "pabrik/setup_mesin_pabrik.php";
			$data['sideMenu'] = "menu/menuPabrik.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}
	
	/*pragma mark setup lokasi jenis*/
	public function setup_lokasi_jenis(){
		$data['view'] = "pabrik/setup_lokasi_jenis.php";
		$data['sideMenu'] = "menu/menuPabrik.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function get_setup_lokasi_jenis(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['kode_komoditi'] = $this->input->post('kode_komoditi');
		$data['status'] = $this->input->post('status');
		$data = $this->pabrik_model->model_setup_lokasi_jenis($data);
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
			$result = $this->pabrik_model->model_proses_setup_lokasi_jenis($data,$status);
		}else if($method == 'hapus'){
			$result = $this->pabrik_model->model_hapus_setup_lokasi_jenis($data,$status);
		}else if($method == 'delete'){
			$result = $this->pabrik_model->model_delete_setup_lokasi_jenis($data,$status);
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

    	$data['result'] = $this->pabrik_model->model_setup_lokasi_jenis($data);
    	if ($data['result'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->view('pabrik/laporan/laporan_setup_lokasi_jenisPDF',$data);
    	}
    }


	/*pragma mark kategori master mekanik*/
	public function setup_mekanik(){
		$data['view'] = "pabrik/setup_mekanik.php";
		$data['sideMenu'] = "menu/menuPabrik.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function get_mekanik_detail(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->pabrik_model->model_mekanik_detail($data);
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
			$result = $this->pabrik_model->model_proses_setup_mekanik($data,$status);
		}else if($method == 'hapus'){
			$result = $this->pabrik_model->model_hapus_setup_mekanik($data,$status);
		}else if($method == 'delete'){
			$result = $this->pabrik_model->model_delete_setup_mekanik($data,$status);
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

    	$data['result'] = $this->pabrik_model->model_mekanik_detail($data);
    	if ($data['result'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->view('pabrik/laporan/laporan_setup_mekanikPDF',$data);
    	}
    }
 
    public function setup_supplier(){
		//$data['site'] = $this->accounting_model->fetch_site_data();
		$data['kelas'] = $this->pabrik_model->model_kelas_suplier();
		$data['view'] = "pabrik/setup_suplier.php";
		$data['sideMenu'] = "menu/menuPabrik.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function get_kelas_suplier(){
		$data['kelas'] = $this->input->post('kelas');

		$data = $this->pabrik_model->model_get_kelas($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
    /* view form timbangan */
    public function trans_timbangan(){
    	$sql = $this->pabrik_model->model_get_cctv();
       		$i=1;
       		foreach ($sql as $cctv) {
			$data['user'][$i] 	= $cctv->userx;
			$data['pass'][$i]	= $cctv->pass;
			$data['ch'][$i] 	= $cctv->chanel;
			$data['ip'][$i] 	= $cctv->ip;
			$data['posisi'][$i]	= $cctv->posisi;
			$i++;
		}
	

    	$data['view'] = "pabrik/trans_timbangan.php";
    	$data['sideMenu'] = "menu/menuPabrik.php";
    	$this->load->view('mainmenu',$data);
    }
    public function detail_sortasi(){
    	$data['results'] = "";
    	$data['view'] = "pabrik/detail_sortasi.php";
    	$data['sideMenu'] = "menu/menuPabrik.php";
    	$this->load->view('mainmenu',$data);
    }
    public function detail_timbangan(){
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

		
		// $jmldata=$this->pabrik_model->record_count_list_timbangan($filter);
		$data['result'] = $this->pabrik_model->fetch_data_list_timbangan($batas,$start,$filter);
		$data['count'] = $this->pabrik_model->fetch_data_list_timbangan(null,null,$filter);
		$jmldata = count($data['count']);

		$data['view'] = "pabrik/detail_timbangan.php";
		$data['sideMenu'] = "menu/menuPabrik.php";
		$data['jmlhalaman']=ceil($jmldata/$batas);

		$this->load->view('mainmenu',$data);
	}
    public function edit_timbangan(){
    	$sql = $this->pabrik_model->model_get_cctv();
       		$i=1;
       		foreach ($sql as $cctv) {
			$data['user'][$i] 	= $cctv->userx;
			$data['pass'][$i]	= $cctv->pass;
			$data['ch'][$i] 	= $cctv->chanel;
			$data['ip'][$i] 	= $cctv->ip;
			$data['posisi'][$i]	= $cctv->posisi;
			$i++;
		}
	
    	$data['site_id'] = $this->uri->segment(3);
		$data['notiket']	= str_replace('_','/',$this->uri->segment(4));
		
		$data['kode_pt'] = $data['site_id'];
		$data['countDetail']=0;
		$data['site'] = $this->accounting_model->getSiteFullName($data['site_id']);
		$get_tm = $this->pabrik_model->get_timbangan($data);

		foreach ($get_tm as $timbangan) {
			$tgl = new DateTime($timbangan->tgl);
			$data['tanggal'] 	= $tgl->format('d/m/Y');
			$data['flag'] = $timbangan->flag;
			$data['lokasi'] = $timbangan->lokasi;
			$data['kode_pt2'] = $timbangan->lokasi_buah;
			$data['nama_pt2'] = $timbangan->nama_pt;
			$data['optionTipe'] = $timbangan->tipebuah_ext;

			$data['id_suplier'] = $timbangan->spb_supplier;
			$data['harga'] = $timbangan->harga;
			$data['subsidi_harga'] = $timbangan->subsidi_harga;
			$data['kelas'] = $timbangan->rendeman;
			$data['no_kendaraan'] = $timbangan->no_kendaraan;
			$data['nm_supir'] = $timbangan->nama_supir;
			$data['jam1'] = $timbangan->jam_masuk;
			$data['jam_keluar'] = $timbangan->jam_keluar;
			$data['keterangan'] = $timbangan->keterangan;
			$data['foto_masuk1'] = $timbangan->foto_masuk1;
			$data['foto_keluar1'] = $timbangan->foto_keluar1;
			$data['foto_masuk2'] = $timbangan->foto_masuk2;
			$data['foto_keluar2'] = $timbangan->foto_keluar2;
			$data['nama_suplier'] = $timbangan->nama_suplier;

			$data['bruto'] 		=	$timbangan->bruto;
			$data['tarra']		= 	$timbangan->tarra;
			$data['netto']		=	$timbangan->netto;
			$data['potongan'] 	=	$timbangan->potongan;
			$data['tot_weight'] =	$timbangan->tot_weight;

			$data['jml_tandan'] 	= $timbangan->jml_tandan;
			$data['jml_tandan_mentah'] = $timbangan->jml_tandan_mentah;
			$data['jml_tandan_dura'] = $timbangan->jml_tandan_dura;
			$data['pot_wajib'] 		= $timbangan->pot_wajib;
			$data['pot_pasir']		= $timbangan->pot_pasir;
			$data['pot_air'] 		= $timbangan->pot_air;
			$data['pot_bjr'] 		= $timbangan->pot_bjr;	
			$data['pot_dura'] 		= $timbangan->pot_dura;		
			$data['tkai_pjng'] 		= $timbangan->tkai_pjng;
			$data['tot_pot'] 		= $timbangan->tot_pot;	
			$data['mentah'] 		= $timbangan->mentah;	

			$data['kode_npk1'] = $timbangan->kode_npk1;
			$data['nama_npk1'] = $timbangan->npk1;

			$data['kode_npk2'] = $timbangan->kode_npk2;
			$data['nama_npk2'] = $timbangan->npk2;

			$data['kode_npk3'] = $timbangan->kode_npk3;
			$data['nama_npk3'] = $timbangan->npk3;

		}

		$data['view'] = "pabrik/trans_timbangan.php";
		$data['sideMenu'] = "menu/menuPabrik.php";

		$this->load->view('mainmenu',$data);
    }
    public function cetak_tiket(){
    		$this->load->library('fpdf');
	  		$data['export'] = $this->input->post('export');
	    	$data['kode_pt'] 	= $this->input->post('kode_pt');
			$data['notiket']	= $this->input->post('nomer-id');
			$data['modul']		= $this->input->post('modul');
			$data['tipe']		= $this->input->post('tipe');
			$data['optionLokasi']		= $this->input->post('optionLokasi');
			
	    	$data['first_level'] = $this->laporan_pabrik_model->model_laporan_cetak_tiket($data);
	    	$data['kode_suplier'] = $data['first_level'][0]->spb_supplier;
	   
	    	$data['cek_nopol'] = $this->laporan_pabrik_model->model_cek_nopol($data);
	    	

		 	if ($data['first_level'] == false ) {
	    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
	    	}else{
		    		if($data['modul'] =='report#1'){
		    		$this->load->view('pabrik/laporan/cetak_tiket',$data);

			    	}else if($data['modul'] =='report#3'){
			    		$this->load->view('pabrik/laporan/cetak_tiket_bukti',$data);

			    	}
			    	else if($data['modul'] =='report#2'){
			    		$this->load->view('pabrik/laporan/cetak_terima_buah',$data);
			    	}
		    		
	    		}
    }
    public function cetak_tiket2(){
    	    $this->load->library('fpdf');
				$data['export']       = $this->input->post('export');
				$data['kode_pt']      = $this->input->post('kode_pt');
				$data['notiket']      = $this->input->post('nomer-id');
				$data['kd_suplier']   = $this->input->post('id_supplier');
				$data['modul']        = $this->input->post('modul');
				$data['tipe']         = $this->input->post('tipe');
				$data['date1']        = $this->input->post('date1');
				$data['date2']        = $this->input->post('date2');
				$data['optionLokasi'] = $this->input->post('optionLokasi');
				$data['optionBuah']   = $this->input->post('optionBuah');
				$data['optionTipe']   = $this->input->post('optionTipe');
				$aksi                 = $this->input->post('aksi');
				$data['kode_pt2']     = $this->input->post('kode_pt2');
				$data['adjust']       = $this->input->post('adj-id');
			// echo "apa ini ";
			// echo $data['optionLokasi'];
			// print_r($data);
			// die();
			$data['keduax'] = $this->laporan_pabrik_model->model_laporan_timbangan($data);
		
			if($data['keduax'] == false)
			{
			 	$this->load->view('global/laporan/laporan_kosongPDF',$data);
			}else{

				if($aksi=='1'){	
			    
			    	if($data['optionLokasi'] =='1' and $data['keduax'] == true){

			    		$this->load->view('pabrik/laporan/laporan_tbs_luar',$data);
		    		}
		    		else if($data['optionLokasi'] =='2' and $data['keduax'] == true)
		    		{
		   //  		
		    			$this->load->view('pabrik/laporan/laporan_tbs_dlm',$data);
		    		}
		    		else if($data['optionLokasi'] =='3' and $data['keduax'] == true)
		    		{		
		    			$this->load->view('pabrik/laporan/laporan_tbs_luar_dlm',$data);
		    		} 
	    		}else if ($aksi=='2'){
	    			if($data['optionLokasi'] =='1' and $data['keduax'] == true){
	    				if($data['export'] =='excel'){
	    					$this->load->view('pabrik/laporan/laporan_tagihan_tbs_excel',$data);
	    				}else{
	    					$this->load->view('pabrik/laporan/laporan_tagihan_tbs',$data);

	    				}
	    			
	    			}else{
	    				$this->load->view('pabrik/laporan/laporan_tagihan_tbs_dlm',$data);
	    			}
	    		}else if ($aksi=='3'){
	    			$data['results'] = $this->laporan_pabrik_model->rekap_tonase_pemasok($data);
	    			$this->load->view('pabrik/laporan/laporan_rekap_pemasok',$data);
	    		}
	    		else if($data['tipe'] =='adj')	{
	    			$data['first_level'] = $this->laporan_pabrik_model->model_laporan_adj_heading($data);
    				$data['second_level'] = $this->laporan_pabrik_model->model_laporan_adj_detail($data);


	    			$this->load->view('pabrik/laporan/laporan_rekap_adjustment',$data);
	    		}
	    	}
    }
    public function cetak_harga(){
    	$this->load->library('fpdf');
    	    	if(empty($_POST)){

		    		$data['kode_pt'] = $this->uri->segment(3);
					$data['no_trx'] = str_replace('_','/',$this->uri->segment(4));	
					$data['modul'] 		= '';
					//$data['lokasi']		= $this->input->post('optionLokasi');
					
		    }else{
			    	$data['export'] 	= $this->input->post('export');
				    $data['kode_pt'] 	= $this->input->post('kode_pt');
					$data['no_trx']		= $this->input->post('no_trx');
					$data['lokasi']		= $this->input->post('Lokasi');
					$data['modul'] 		= $this->input->post('modul');	
				}

					$data['first_level'] = $this->laporan_pabrik_model->model_laporan_cetak_harga($data);
					
			if ($data['first_level'] == false ) {
		    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
		    	}else{
			    		if($data['modul'] =='report#1'){
			    			//$this->load->view('pabrik/laporan/cetak_harga',$data);
			    			$this->load->view('pabrik/laporan/laporan_setup_harga',$data);

				    	}else{
				    		//$this->load->view('pabrik/laporan/laporan_setup_harga',$data);
				    		$this->load->view('pabrik/laporan/cetak_harga',$data);
				    	}
			    		
	    			}
    }
    public function cetak_supplier(){
    	$this->load->library('fpdf');
    	    	if(empty($_POST)){

		    		$data['kode_pt'] = $this->uri->segment(3);
					$data['no_trx'] = str_replace('_','/',$this->uri->segment(4));	
					$data['modul'] 		= '';
					
		    }else{
			    	$data['export'] 			= $this->input->post('export');
				    $data['kode_pt'] 			= $this->input->post('kode_pt');
					$data['no_trx']				= $this->input->post('no_trx');
					$data['kode_suplier']		= $this->input->post('kode_id');
					$data['modul'] 				= $this->input->post('modul');
					
				}
					$data['first_level'] = $this->laporan_pabrik_model->model_laporan_cetak_suplier($data);
					
			if ($data['first_level'] == false ) {
		    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
		    	}else{
			    		if($data['modul'] =='report#1'){
			    			$this->load->view('pabrik/laporan/laporan_setup_harga',$data);

				    	}else{
				    		$this->load->view('pabrik/laporan/cetak_supplier',$data);
				    	}
			    		
	    			}

    }
    public function trans_sortasi(){
    	$data['view'] ="pabrik/trans_sortasi.php";
    	$data['sideMenu'] = "menu/menuPabrik.php";
    	$this->load->view('mainmenu',$data);
    }
	/*pragma mark setup hari libur*/
	public function setup_libur(){
		$data['view'] = "pabrik/setup_libur.php";
		$data['sideMenu'] = "menu/menuPabrik.php";
		$this->load->view('mainmenu',$data);
	}

	public function get_libur_detail(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['bulan'] = $this->input->post('bulan');
		$data['tahun'] = $this->input->post('tahun');
		$data = $this->pabrik_model->model_libur_detail($data);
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
			$result = $this->pabrik_model->model_proses_setup_libur($data,$status);
		}else if($method == 'hapus'){
			$result = $this->pabrik_model->model_hapus_setup_libur($data,$status);
		}else if($method == 'delete'){
			$result = $this->pabrik_model->model_delete_setup_libur($data,$status);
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

    	$data['result'] = $this->pabrik_model->model_libur_detail($data);
    	if ($data['result'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->view('pabrik/laporan/laporan_setup_liburPDF',$data);
    	}
    }

	/*adit was here*/

	public function setup_kendaraan_pabrik(){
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
			$data['results'] = $this->pabrik_model->list_setup_kendaraan_pabrik($data,$batas,$start,$filter);
			$data['count'] = $this->pabrik_model->list_setup_kendaraan_pabrik($data,null,null,$filter);
			$jmldata = count($data['count']);

			$data['view'] = "pabrik/setup_kendaraan_pabrik.php";
			$data['sideMenu'] = "menu/menuPabrik.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function form_setup_mesin_pabrik(){
		if($this->session->userdata('logged_in','npk')){
			$data['view'] = "pabrik/form_setup_mesin_pabrik.php";
			$data['sideMenu'] = "menu/menuPabrik.php";
			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function form_setup_kendaraan_pabrik(){
		if($this->session->userdata('logged_in','npk')){
			$data['view'] = "pabrik/form_setup_kendaraan_pabrik.php";
			$data['sideMenu'] = "menu/menuPabrik.php";
			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}


	/* pragma mark setup timbangan */
	public function setup_pic_timbangan(){
		$data['view'] = "pabrik/setup_pic_timbangan.php";
		$data['sideMenu'] = "menu/menuPabrik.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function get_pic_timbang_detail(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->pabrik_model->model_pic_timbang_detail($data);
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
			$result = $this->pabrik_model->model_proses_setup_pic_timbang($data,$status);
		}else if($method == 'hapus'){
			$result = $this->pabrik_model->model_hapus_setup_pic_timbang($data,$status);
		}else if($method == 'delete'){
			$result = $this->pabrik_model->model_delete_setup_pic_timbang($data,$status);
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

    	$data['result'] = $this->pabrik_model->model_pic_timbang_detail($data);
    	if ($data['result'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->view('pabrik/laporan/laporan_setup_pic_timbangPDF',$data);
    	}
    }

	/*pragma mark preventif maintenis pabrik*/
	public function trans_prev_schedule_mesin(){
		$data['view'] = "pabrik/trans_prev_schedule_mesin_pabrik.php";
		$data['sideMenu'] = "menu/menuPabrik.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function get_trans_prev_schedule_mesin(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['first_date'] = $this->input->post('first_date');
		$data['end_date'] = $this->input->post('end_date');
		$data = $this->pabrik_model->model_rept_trans_prev_schedule_mesin($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_mh_list(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->pabrik_model->model_list_mh($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_preventif_pabrik(){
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
			$result = $this->pabrik_model->model_proses_preventif_pabrik($data,$status);
		}else if($method == 'hapus'){
			$result = $this->pabrik_model->model_hapus_preventif_pabrik($data,$status);
		}else if($method == 'delete'){
			$result = $this->pabrik_model->model_delete_preventif_pabrik($data,$status);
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

	public function cetak_preventif_pabrik(){
    	$this->load->library('fpdf');
    	$tipe = $this->input->get('tipe');
    	$data['kode_pt'] = $this->input->get('kode_pt');
		$data['first_date'] = $this->input->get('first_date');
		$data['end_date'] = $this->input->get('end_date');

    	$data['result'] = $this->pabrik_model->model_rept_trans_prev_schedule_mesin($data);

    	if ($data['result'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		if ($tipe == '1') {
    			$this->load->view('pabrik/laporan/laporan_trans_preventif_pabrikPDF',$data);
    		}else{
    			$this->load->view('pabrik/laporan/laporan_trans_work_orderPDF',$data);
    		}
    	}
    }

    public function cetak_trans_pabrik(){
    	$this->load->library('fpdf');
    	$data['report'] = $this->input->get('tipe');
    	$data['kode_pt'] = $this->input->get('kode_pt');
		$data['first_date'] = $this->input->get('first_date');
		$data['end_date'] = $this->input->get('end_date');

    	$data['result'] = $this->pabrik_model->model_rept_trans_prev_schedule_mesin($data);

    	if ($data['result'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->view('pabrik/laporan/laporan_trans_perbaikan_alatPDF',$data);
    	}
    }

    /*pragma mark perbaikan alat*/
	public function get_transaksi_perbaikan_alat(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['kode_skb'] = $this->input->post('kode_skb');
		$data['kode_asset'] = $this->input->post('kode_asset');
		$data['tgl_repair'] = $this->input->post('tgl_repair');
		$data['kode_hm'] = $this->input->post('kode_hm');

		$data = $this->pabrik_model->model_transaksi_perbaik_alat($data);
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
			$result = $this->pabrik_model->model_proses_perbaikan_alat($data,$status);
		}else if($method == 'hapus'){
			$result = $this->pabrik_model->model_hapus_perbaikan_alat($data,$status);
		}else if($method == 'delete'){
			$result = $this->pabrik_model->model_delete_perbaikan_alat($data,$status);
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
    	$data['result'] = $this->pabrik_model->model_transaksi_perbaik_alat($data);

    	if ($data['result'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->view('pabrik/laporan/laporan_trans_perbaikan_alatPDF',$data);
    	}
    }

    public function proses_repair_field(){
		$method = $this->input->post('fmethod');
		$data['kode_pt'] = $this->input->post('fkode_pt');
		$data['kode'] = $this->input->post('kode_repair');
		$data['nama'] = $this->input->post('nama_repair');
		$status='';

		if($method == 'insert:all'){
			$result = $this->pabrik_model->model_proses_repair_field($data,$status);
		}else if($method == 'hapus'){
			$result = $this->pabrik_model->model_hapus_repair_field($data,$status);
		}else if($method == 'delete'){
			$result = $this->pabrik_model->model_delete_repair_field($data,$status);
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
		$data['view'] = "pabrik/trans_prev_schedule_mesin_kendaraan.php";
		$data['sideMenu'] = "menu/menuPabrik.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function get_trans_prev_schedule_kedaraan(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['tgl_awal'] = $this->input->post('tgl_awal');
		$data['tgl_akhir'] = $this->input->post('tgl_akhir');
		$data = $this->pabrik_model->model_trans_prev_schedule_kendaraan($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function perubahan_status(){
		$data['view'] = "pabrik/trans_perubahan_status.php";
		$data['sideMenu'] = "menu/menuPabrik.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function get_list_asset(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->pabrik_model->model_list_asset($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	/*pragma mark perbaikan alat*/
	public function trans_penggantian_parts(){
		$data['view'] = "pabrik/trans_penggantian_parts.php";
		$data['sideMenu'] = "menu/menuPabrik.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function get_asset_list(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->pabrik_model->model_asset_list($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_penggantian_parts_detail(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['kode_asset'] = $this->input->post('kode_asset');
		$data['tanggal'] = $this->input->post('tanggal');
		$data = $this->pabrik_model->model_penggantian_parts_detail($data);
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
			$result = $this->pabrik_model->model_proses_penggantian_parts($data,$status);
		}else if($method == 'hapus'){
			$result = $this->pabrik_model->model_hapus_penggantian_parts($data,$status);
		}else if($method == 'delete'){
			$result = $this->pabrik_model->model_delete_penggantian_parts($data,$status);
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
		$data = $this->pabrik_model->list_kategori_maintenance($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_kategori_maintenance_detail(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['kode'] = $this->input->post('kode');
		$data = $this->pabrik_model->list_kategori_maintenance_detail($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_kode_maintenance(){
		$data['kode_pt'] = $this->input->post('kode_pt');

		$data = $this->pabrik_model->list_kode_maintenance($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	public function get_kode_kerja(){
		$data['kode_pt'] = $this->input->post('kode_pt');

		$data = $this->pabrik_model->list_kode_kerja($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function setup_mesin_post(){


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
			$sql = $this->pabrik_model->proses_plan_maintenance($data,$dataDetail);
		 }else if($type == "reschedule"){
		 	$sql = $this->pabrik_model->proses_reschedule($data,$dataDetail);
		 }else{
		 	$sql = $this->pabrik_model->setup_mesin_insert($data,$dataDetail);
		 }
			

		if ($sql == true){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
			
		}		
	
		echo json_encode($output);
	}

	public function setup_mesin_delete_detail(){
		$data['kode_maintenance'] = $this->input->post('id1');
		$data['kode_pt'] = $this->input->post('id_heading1');
		$data['no_asset'] = $this->input->post('id_heading2');

		$result = $this->pabrik_model->setup_mesin_detail_delete($data);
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
			$ppHd = $this->pabrik_model->list_setup_mesin_pabrik($datax);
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

			$data['detail'] = $this->pabrik_model->get_setup_mesin_detail($datax);
			if ($data['detail']){
				$data['countDetail'] =count($data['detail'] );	
			}
			$data['view'] = "pabrik/form_setup_mesin_pabrik.php";
			$data['sideMenu'] = "menu/menuPabrik.php";

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function delete_setup_mesin(){
		$data['kode_pt']  = $this->input->post('id1');		
		$data['no_asset']  = $this->input->post('id2');		
		$cek = $this->pabrik_model->get_setup_mesin_detail($data);

		if ($cek){
			$output=array('output'=>'isdetail');
 		}else{
			$sql = $this->pabrik_model->setupMesinDelete($data);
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
		$data = $this->pabrik_model->get_setup_mesin_detail($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_setup_mesin(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->pabrik_model->list_setup_mesin_pabrik($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	
	public function ubah_status_mesin(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['no_asset'] =$this->input->post('no_asset');
		$data['optionStatus'] =$this->input->post('optionStatus');
		$data['optionStatusUbah'] =$this->input->post('optionStatusUbah');
		$sql = $this->pabrik_model->ubah_status_mesin($data);
		if ($sql){				
			$output=array('output'=>'true');
		}else{
			$output=array('output'=>'false');
		}

		echo json_encode($output);
	}

	/*pragma mark perbaikan alat*/
	public function trans_pemakaian_oli(){
		$data['view'] = "pabrik/trans_oil_bbm.php";
		$data['sideMenu'] = "menu/menuPabrik.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function get_item_pekerjaan(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->pabrik_model->get_item_pekerjaan($data);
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

		$sql = $this->pabrik_model->setup_oli_insert($data,$dataDetail);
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

		$result = $this->pabrik_model->setup_oil_detail_delete($data);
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
		$data = $this->pabrik_model->get_setup_oil($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function list_setup_oil_bbm(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->pabrik_model->get_setup_oil_bbm($data);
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
		$sql = $this->pabrik_model->setup_kode_oli_insert($data,$dataDetail,$status);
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


		$result = $this->pabrik_model->kode_oil_detail_delete($data);
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	public function cetak_setup_mesin(){
		$this->load->library('fpdf');
		$data['kode_pt'] = str_replace('_','/',$this->uri->segment(3));
		$data['no_asset'] = str_replace('_','/',$this->uri->segment(4));
    	$data['site_fullname'] = $this->accounting_model->getSiteFullName($data['kode_pt']);
		$data['firstlevel'] = $this->laporan_pabrik_model->firstlevelSM($data);
		$data['secondlevel'] = $this->laporan_pabrik_model->secondLevelSM($data);
		$this->load->view('pabrik/laporan/pabrik_master7',$data);
	}

	public function cetak_setup_oil(){
		$this->load->library('fpdf');
		$data['kode_pt'] = str_replace('_','/',$this->uri->segment(3));
		$data['kode_asset'] = str_replace('_','/',$this->uri->segment(4));
		$data['kode_skb'] = str_replace('_','/',$this->uri->segment(5));
		$data['tanggal'] = str_replace('_','/',$this->uri->segment(6));
		//$data['site_fullname'] = $this->accounting_model->getSiteFullName($data['kode_pt']);
		$data['firstlevel'] = $this->laporan_pabrik_model->firstlevelTOB($data);
		$data['secondlevel'] = $this->laporan_pabrik_model->secondLevelTOB($data);
		$this->load->view('pabrik/laporan/pabrik_trans4',$data);
	}

	public function rpt_maintenance(){
		$data['view'] = "pabrik/laporan/report_maintenance.php";
		$data['sideMenu'] = "menu/menuPabrik.php";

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
		$data['bagian'] = '4';
		$data['site_fullname'] = $this->accounting_model->getSiteFullName($data['kode_pt']);
		$data['firstlevel'] = $this->laporan_pabrik_model->firstlevelMaintenance($data);
		$data['secondlevel'] = $this->laporan_pabrik_model->secondLevelMaintenance($data);
		$data['thirdlevel'] = $this->laporan_pabrik_model->thirdLevelMaintenance($data);
		$data['libur'] = $this->laporan_pabrik_model->hariLibur($data);
		$this->load->view('pabrik/laporan/pabrik_rpt1',$data);
	}

	public function rpt_time_maintenance(){
		$data['view'] = "pabrik/laporan/report_time_maintenance.php";
		$data['sideMenu'] = "menu/menuPabrik.php";

		$this->load->view('mainmenu',$data);
	}

	public function cetak_time_maintenance(){
		$this->load->library('fpdf');
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['kode_asset'] = $this->input->post('kode_asset');
		$data['nama_asset'] = $this->input->post('nama_asset');
		$data['bulan'] = $this->input->post('bulan');
		$data['tahun'] = $this->input->post('tahun');
		$data['bagian'] = '4';
		$data['kode_maintain1'] = $this->input->post('kode_maintain1');
		$data['kode_maintain2'] = $this->input->post('kode_maintain2');
		$data['site_fullname'] = $this->accounting_model->getSiteFullName($data['kode_pt']);
		$data['firstlevel'] = $this->laporan_pabrik_model->firstlevelMaintenance($data);
		$data['secondlevel'] = $this->laporan_pabrik_model->secondLevelMaintenance($data);
		$data['thirdlevel'] = $this->laporan_pabrik_model->thirdLevelMaintenance($data);
		$data['libur'] = $this->laporan_pabrik_model->hariLibur($data);
		$aksi = $this->input->post('aksi');

		if ($aksi == '1') {
			$this->load->view('pabrik/laporan/pabrik_rpt2_1',$data);
		}else{
			$this->load->view('pabrik/laporan/pabrik_rpt2_2',$data);
		}
		
	}
	public function get_setup_prioritas(){
		$data = $this->pabrik_model->list_prioritas();
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function edit_setup_mesin_teknik(){
		$datax['kode_pt'] = $this->uri->segment(3);
		$datax['kode_pt'] = str_replace('%20',' ',$datax['kode_pt']);
		$datax['no_asset'] = str_replace('_','/',$this->uri->segment(4));
		$datax['no_asset'] = str_replace('%20',' ',$datax['no_asset']);
		if($this->session->userdata('logged_in','npk')){			
			$ppHd = $this->pabrik_model->list_setup_mesin_pabrik($datax);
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

			$data['detail'] = $this->pabrik_model->get_setup_mesin_detail($datax);
			if ($data['detail']){
				$data['countDetail'] =count($data['detail'] );	
			}
			$data['view'] = "pabrik/form_setup_mesin_pabrik.php";
			$data['sideMenu'] = "menu/menuPabrik.php";

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function get_suplier_detail(){
		$data['site_id'] = $this->input->post('kode_pt');
		$data['tipe'] = $this->input->post('tipe');
		$this->pabrik_model->model_master_suplier($data);
	}

	// public function proses_detail_supplier(){
	// 	$method = $this->input->post('method');
	// 	$param['kode_pt'] = $this->input->post('kode_pt');
	// 	$param['kode'] = $this->input->post('kode_id');
	// 	$param['last_data'] = $this->input->post('last-data');
	// 	$param['name'] = $this->input->post('nama');
	// 	$param['alamat1'] = $this->input->post('alamat1');
	// 	$param['rendeman'] = $this->input->post('rendeman');
	// 	$param['telpon'] = $this->input->post('telpon');


		
	// 	$status="";

	// 	if ($method == 'insert:all' || $method == 'insert:row') {
	// 		$result = $this->pabrik_model->model_proses_suplier($param);
	// 	}else if($method == 'update'){
	// 		$result = $this->pabrik_model->model_update_suplier($param,$status);
	// 	}else if($method == 'hapus'){
	// 		$result = $this->pabrik_model->model_delete_suplier($param,$status);
	// 	}else{
	// 		$result = "";
	// 	}

	// 	if ($result){
	// 		$output=array('output'=>'true');	
	// 	}else{
	// 		if($status == "kode-used"){
	// 			$output=array('output'=>'kode-used');
	// 		}else{
	// 			$output=array('output'=>'fail');
	// 		}
	// 	}
	// 	echo json_encode($output);
	// }

	public function cetak_suplier(){
    	$this->load->library('fpdf');
    	$data['site'] = $this->input->post('kode_pt');
    	$data['site_name'] = $this->accounting_model->getSiteFullName($data['site']);
    	$data['result'] = $this->laporan_pabrik_model->model_laporan_suplier($data['site']);
    	if ($data['site_name'] == false || $data['result'] == false ) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
			$this->load->view('pabrik/laporan/pbr_master6.1.php',$data);	
    	}
    }

    public function get_last_tiket(){
    	$param['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->pabrik_model->model_last_tiket($param);
		$output=array('data'=>$data);
		echo json_encode($output);
    }
    public function get_id_supplier(){
		$param['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->pabrik_model->model_supplier_list($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	public function get_supplier(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->pabrik_model->model_master_suplier($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
		public function get_transportir(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->pabrik_model->model_get_suplier($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	public function get_harga(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['lokasi'] = $this->input->post('Lokasi');
		$data = $this->pabrik_model->model_master_harga($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	public function cek_harga(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['lokasi'] = $this->input->post('optionLokasi');
		$data = $this->pabrik_model->model_cek_harga($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	public function get_list_spb(){
		$param['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->pabrik_model->model_spb_list($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	public function get_list_notiket(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data =$this->pabrik_model->model_tiket_list($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	public function get_list_adj(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data =$this->pabrik_model->model_noadj_list($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	public function report_timbangan(){
		$data['npknya'] = $this->session->userdata['logged_in']['npk'];
		$data['view'] = "pabrik/laporan/report_timbangan.php";
    	$data['sideMenu'] = "menu/menuPabrik.php";
    	$this->load->view('mainmenu',$data);

	}
	public function setup_harga(){
		$data['view'] = "pabrik/setup_harga.php";
    	$data['sideMenu'] = "menu/menuPabrik.php";
    	$this->load->view('mainmenu',$data);

	}
	public function proses_harga(){
		$data['kode_pt']			= $this->input->post('kode_pt');
		$data['tgl'] 		 		= $this->input->post('input-date');
		$data['optionLokasi']		= $this->input->post('optionLokasi');
		$data['harga']	 			= $this->input->post('harga');
		
		$data['method']				= $this->input->post('method');
		$data['upload_sk_hiden']	= $this->input->post('upload_sk_hiden');
		$data['tgl-hiden'] 		 	= $this->input->post('input-date-hiden');
		$data['harga_hiden']		= $this->input->post('harga_hiden');
		$data['kode_npk1']			= $this->input->post('kode_npk1');
		$data['kode_npk2']			= $this->input->post('kode_npk2');
		
		
		// SIAP: cek approval untuk SETIAP tanggal (sebelumnya hanya tanggal terakhir yang dicek).
		// Akhiran ".07" adalah format nomor transaksi harga yang sudah dipakai di data.
		$cek_approval = true;
		$no_trx = '';
		for($i=0; $i<count((array) $data['upload_sk_hiden']); $i++){
			$no_trx = $data['kode_pt'].'-'.$data['tgl'][$i].'-'.$data['optionLokasi'].'.07';
			if (!$this->tool_model->cek_approval($no_trx)) {
				$cek_approval = false;
				break;
			}
		}
			if($cek_approval){
				 if($data['method'] =='insert:all' || $data['method'] =='insert:row'){
				 	$data['upload_sk']			= $_FILES['upload_sk']['name'];
				 	for($i=0; $i<count($_FILES['upload_sk']['name']); $i++){
					    // SIAP: buang path & batasi ekstensi (pola nama "nama.ext.ext" dipertahankan)
					    $up_name = basename(str_replace(chr(92), '/', $_FILES['upload_sk']['name'][$i]));
					    $up_ext  = strtolower(pathinfo($up_name, PATHINFO_EXTENSION));
					    if (!in_array($up_ext, siap_upload_types('dokumen'), true)) continue;
					    move_uploaded_file($_FILES['upload_sk']['tmp_name'][$i], "./file/" . $up_name . "." . $up_ext);
					}
					$sql = $this->pabrik_model->model_setup_harga($data);
		        }else if($data['method'] =='update'){
		        	$sql = $this->pabrik_model->model_update_harga($data);
		        }else if($data['method'] =='hapus'){
		        	$sql = $this->pabrik_model->model_delete_harga($data);
		        }
		        else{ $sql ='';}
		       
		        if ($sql){
					$output=array('output'=>'true');	
				}else{
					$output=array('output'=>'false');
				}
			}else{
			$output=array('output'=>'approved');
			}	
			echo json_encode($output);
	}
	public function get_persen_dura(){
		$param['tandan_dura'] = $this->input->post('tandan_dura');
		$param=$this->pabrik_model->model_persen_dura($param);
		$output=array('data'=>$param);
		echo json_encode($output);
	}
	public function get_persen_bjr(){
		$param['tandan_bjr'] = $this->input->post('tandan_bjr');
		$param=$this->pabrik_model->model_persen_bjr($param);
		$output=array('data'=>$param);
		echo json_encode($output);
	}
	 public function proses_timbangan(){
			$param['method']           = $this->input->post('method');
			$param['kode_pt']          = $this->input->post('kode_pt');
			$param['lokasi']           = $this->input->post('optionLokasi');
			$param['buah']             = $this->input->post('optionBuah');
			$param['lokasi_buah']	   = $this->input->post('kode_pt2');
			$param['optionTipe']       = $this->input->post('optionTipe');
			
			$param['no_tiket']         = $this->input->post('nomer-id');
			$param['tanggal']          = $this->input->post('tanggal');
			$param['id_supplier']      = $this->input->post('id_supplier');
			$param['id_spb']           = $this->input->post('id_spb');
			$param['harga']            = $this->tool_model->getAmount($this->input->post('harga'));
			$param['subsidi_harga']    = $this->tool_model->getAmount($this->input->post('subsidi_harga'));
			$param['rendeman_suplier'] = $this->tool_model->getAmount($this->input->post('kelas'));
			$param['no_kendaraan']     = $this->input->post('no_kendaraan');
			$param['nm_supir']         = $this->input->post('nm_supir');
			$param['jam_masuk']        = $this->input->post('jam_masuk');
			$param['jam_keluar']       = $this->input->post('jam_keluar');
			$param['keterangan']       =  $this->input->post('ket');
			$param['foto_masuk1']      = $this->input->post('foto_masuk1');
			$param['foto_keluar1']     = $this->input->post('foto_keluar1');
			$param['foto_masuk2']      = $this->input->post('foto_masuk2');
			$param['foto_keluar2']     = $this->input->post('foto_keluar2');
			
			$param['bruto']            = $this->tool_model->getAmount($this->input->post('bruto'));
			$param['tarra']            = $this->tool_model->getAmount($this->input->post('tarra'));
			$param['netto']            = $this->tool_model->getAmount($this->input->post('netto'));
			$param['potongan']         =$this->tool_model->getAmount($this->input->post('potongan'));
			$param['tot_weight']       = $this->tool_model->getAmount($this->input->post('tot_weight'));
			
			$param['jml_tandan']        = $this->input->post('jml_tandan');
			$param['jml_tandan_dura']   = $this->tool_model->getAmount($this->input->post('jml_tandan_dura'));
			$param['jml_tandan_mentah'] = $this->input->post('jml_tandan_mentah');
			$param['pot_wajib']         = $this->tool_model->getAmount($this->input->post('pot_wajib'));
			$param['pot_pasir']         = $this->tool_model->getAmount($this->input->post('pot_pasir'));
			$param['pot_air']           = $this->tool_model->getAmount($this->input->post('pot_air'));
			$param['pot_bjr']           = $this->tool_model->getAmount($this->input->post('pot_bjr'));
			$param['pot_dura']          = $this->tool_model->getAmount($this->input->post('pot_dura'));
			$param['tkai_pjng']         = $this->tool_model->getAmount($this->input->post('tkai_pjng'));
			$param['tot_pot']           = $this->tool_model->getAmount($this->input->post('tot_pot'));
			$param['mentah']            = $this->tool_model->getAmount($this->input->post('mentah'));
			$param['action']            = $this->input->post('action');
			
		if($param['action'] =='sync'){
			$param['id_posting'] = $this->input->post('id_posting');;
			$param['spb_supplier'] = $this->input->post('spb_supplier');
		}else{
			$param['id_posting'] = $this->session->userdata['logged_in']['npk'];	
			if($param['lokasi'] == '1'){
				$param['spb_supplier'] = $this->input->post('id_supplier');
			}else{
				$param['spb_supplier'] = $this->input->post('id_spb');
			}
		}
		
		$param['kode_npk1'] = $this->input->post('kode_npk1');
		$param['kode_npk2'] = $this->input->post('kode_npk2');
		$param['kode_npk3'] = $this->input->post('kode_npk3');

        if($param['method'] =='insert:all'){
			$sql = $this->pabrik_model->model_proses_timbangan($param);
        }else if($param['method'] =='update'){
        	$sql = $this->pabrik_model->model_update_timbangan($param);
        }else if($param['method'] =='delete'){
        	$sql = $this->pabrik_model->model_delete_timbangan($param);
        }
        
        if ($sql){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}	
        echo json_encode($output);
	}
	public function proses_setup_supplier(){
		$method               = $this->input->post('method');
		$param['kode_pt']     = $this->input->post('kode_pt');
		$param['kode']        = $this->input->post('kode_id');
		$param['kode_hidden'] = $this->input->post('kode_hidden');
		$param['name']        = $this->input->post('nama');
		$param['up']          = $this->input->post('nama_up');
		$param['alamat1']     = $this->input->post('alamat1');
		$param['alamat2']     = $this->input->post('alamat2');
		$param['telpon']      = $this->input->post('telpon');
		$param['npwp']        = $this->input->post('npwp');
		$param['bayar1']      = $this->input->post('bayar1');
		$param['bayar2']      = $this->input->post('bayar2');
		$param['norek']       = $this->input->post('no_rek');
		$param['namarek']     = $this->input->post('nama_rek');
		$param['sumber']      = $this->input->post('sumber');
		$param['kelas']       = $this->input->post('kelas');
		$param['subsidi']     = $this->input->post('subsidi');
		$param['ptkp']        = $this->input->post('ptkp');
		$param['kode_npk1']   = $this->input->post('kode_npk1');
		$param['kode_npk2']   = $this->input->post('kode_npk2');
		$param['status']      = $this->input->post('status');
		
		$status="";
		// SIAP: cek approval untuk SETIAP baris (sebelumnya hanya baris terakhir).
		$cek_approval = true;
		$no_trx = '';
		for($i=0; $i<count((array) $param['kode_hidden']); $i++){
			$no_trx = $param['kode_pt'].'-'.$param['kode'][$i].'-089';
			if (!$this->tool_model->cek_approval($no_trx)) {
				$cek_approval = false;
				break;
			}
		}
			if($cek_approval){
				 

						if ($method == 'insert:all') {
							$result = $this->pabrik_model->model_proses_supplier($param);
						}else if($method == 'insert:row'){
							$result = $this->pabrik_model->model_proses_supplier($param);
						}else if($method == 'update'){
							$result = $this->pabrik_model->model_update_supplier($param);
						}else if($method == 'hapus'){
							$result = $this->pabrik_model->model_delete_supplier($param);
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

	public function stok_opname_produksi(){
		if($this->session->userdata('logged_in','npk')){
			$batas=10;//items per page

			$ispage = $this->uri->segment(3);	
			$date = $this->uri->segment(4);
			$status = $this->uri->segment(5);		

			$filter['date'] = $this->input->post('input-date');
			$filter['status'] = $this->input->post('optionsRadioStatus');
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


			$jmldata=$this->pabrik_model->record_count_stok_opname($filter);
			$data['result'] = $this->pabrik_model->fetch_data_stok_opname($batas,$start,$filter);

			$data['view'] = "pabrik/stok_opname_produksi.php";
			$data['sideMenu'] = "menu/menuPabrik.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	/*pragma Form Stock Opname*/
	public function form_stok_opname(){

		//upload timbangan
		//$this->tool_model->model_upload_timbangan();

		$data['view'] = "pabrik/form_stok_opname.php";
		$data['sideMenu'] = "menu/menuPabrik.php";

		$data['arr_jenis_barang'] = array('1' => 'TBS', '2' => 'CPO', '3' => 'Kernel');
	
		$this->load->view('mainmenu',$data);
	}

	/*pragma mark setup preventif pabrik*/
	public function setup_stok_awal_produksi(){
		$data['view'] = "pabrik/setup_stok_awal_produksi.php";
		$data['sideMenu'] = "menu/menuPabrik.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function get_setup_stok_awal_detail($kode_pt){
		$query = $this->db->query("SELECT
										A .kode_pt,
										b.nama_pt,
										A .stok_awal_cpo,
										A .stok_awal_kernel,
										A .stok_awal_tbs_kg,
										A .stok_awal_tbs_jjg,
										A .tgl_stok_awal
									FROM
										pabrik.master_stok_produksi A
									INNER JOIN 
										accounting.tperusahaan b ON b.kode_pt=a.kode_pt
	    							WHERE a.kode_pt = '".$kode_pt."'");

		$data['header'] = $query->row();
		$data['tanggal'] = date('d/m/Y', strtotime($query->row()->tgl_stok_awal)); 

		echo json_encode($data);
	}

	public function get_last_stok_opname(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);
			$this->pabrik_model->model_last_stock_opname($site_id);
		}else{
			$this->load->view('index');
		}
	}

	public function get_jenis_produk($tgl='',$kode_pt='',$jns='',$tgl_akhir_opname=''){
		$data=array();
		$data['valid'] = '1';
		$data['msg'] = '';
		
		$tanggal       = str_replace('_', '/', $tgl);
		$akhir_opname  = str_replace('_', '/', $tgl_akhir_opname);
		//$tgl_stok_opname = str_replace('_', '-', $tgl);

		//$tgl_sebelumnya = date('d/m/Y', strtotime('-1 day', strtotime($tgl_stok_opname)));

		$cek_data_stok = $this->db->get_where('pabrik.master_stok_produksi', array('kode_pt' => $kode_pt));
		$row_stok = $cek_data_stok->row();

		$data['jns'] = $jns;
		$data_tbs_now = $this->db->get_where('pabrik.transaksi_stok_opname', array('kode_pt' => $kode_pt, 'tgl_stok_opname' => $tanggal, 'jenis_produk' => '1'));
		// echo $this->db->last_query();
		// die();
		if($jns == '1') {
			$data_timbangan = $this->db->query("SELECT * FROM pabrik.transaksi_timbangan WHERE kode_pt = '".$kode_pt."' AND (tgl > '".$akhir_opname."' AND tgl <= '".$tanggal."')");
			$data_stok_tbs = $this->db->query("SELECT 
													* 
												FROM 
													pabrik.transaksi_stok_opname
												WHERE
													kode_pt = '".$kode_pt."'
												AND jenis_produk = '".$jns."'
												AND tgl_stok_opname = '".$akhir_opname."'
												ORDER BY tgl_stok_opname desc limit 1");
			
			$data['spb_hari_ini'] = '0';
			
			if($data_timbangan->num_rows() > 0) {
				$sum_netto = 0;
				$sum_jjg = 0;
				foreach ($data_timbangan->result() as $row_timbangan) {
					$sum_netto += $row_timbangan->netto;
					$sum_jjg += $row_timbangan->jml_tandan;
				}
				$data['stok_skrg_kg'] = $sum_netto;
				$data['stok_skrg_jjg'] = $sum_jjg;

			} else {
				$data['stok_skrg_kg'] = '0';
				$data['stok_skrg_jjg'] = '0';
			}

			if($data_stok_tbs->num_rows() > 0) {
				$data['sisa_kmrn_kg'] = $data_stok_tbs->row()->stok_2;
				$data['sisa_kmrn_jjg'] = $data_stok_tbs->row()->stok_2_jjg;
				$data['sisa_kmrn_bjr'] = $data_stok_tbs->row()->stok_2_bjr;
			} else {
				if($cek_data_stok->num_rows() > 0) {
					$data['sisa_kmrn_kg'] = $cek_data_stok->row()->stok_awal_tbs_kg;
					$data['sisa_kmrn_jjg'] = $cek_data_stok->row()->stok_awal_tbs_jjg;
					$data['sisa_kmrn_bjr'] = $cek_data_stok->row()->stok_awal_tbs_kg/$cek_data_stok->row()->stok_awal_tbs_jjg;
				}else{
					$data['sisa_kmrn_kg'] = '0';
					$data['sisa_kmrn_jjg'] = '0';
					$data['sisa_kmrn_bjr'] = '0';
				}
			}

			if($data_tbs_now->num_rows() > 0) {
				$data['tbs_now'] = $data_tbs_now->row()->stok_3;
			} else {
				$data['tbs_now'] = 0;
			}

			
		} else if($jns == '2') {
			$data_stok_cpo = $this->db->query("SELECT 
													* 
												FROM 
													pabrik.transaksi_stok_opname
												WHERE
													kode_pt = '".$kode_pt."'
												AND jenis_produk = '".$jns."'
												ORDER BY tgl_stok_opname desc limit 1");

			$data_spb_cpo = $this->db->query("SELECT sum(spb_bersih) as spb_bersih FROM sales.view_sj WHERE kode_pt = '".$kode_pt."' AND (tgl_sj > '".$akhir_opname."' AND tgl_sj <= '".$tanggal."') AND jenis_barang= '".$jns."'");

			$data['stok_skrg_jjg']='0';
			$data['sisa_kmrn_kg']='0';
			$data['sisa_kmrn_jjg'] = '0';
			$data['sisa_kmrn_bjr'] = '0';

			if($data_stok_cpo->num_rows() > 0) {
				$data['stok_skrg_kg'] = $data_stok_cpo->row()->stok_2;
			} else {
				$data['stok_skrg_kg'] = $row_stok->stok_awal_cpo;
			}

			if($data_spb_cpo->num_rows() > 0) {
				$data['spb_hari_ini'] = $data_spb_cpo->row()->spb_bersih;
			} else {
				$data['spb_hari_ini'] = 0;
			}

			if($data_tbs_now->num_rows() > 0) {
				$data['tbs_now'] = $data_tbs_now->row()->stok_3;
			} else {
				$data['tbs_now'] = 0;
			}

		} else if($jns == '3') {
			$data_stok_kernel = $this->db->query("SELECT 
													* 
												FROM 
													pabrik.transaksi_stok_opname
												WHERE
													kode_pt = '".$kode_pt."'
												AND jenis_produk = '".$jns."'
												ORDER BY tgl_stok_opname desc limit 1");

			$data_spb_kernel = $this->db->query("SELECT sum(spb_bersih) as spb_bersih FROM sales.view_sj WHERE kode_pt = '".$kode_pt."' AND (tgl_sj > '".$akhir_opname."' AND tgl_sj <= '".$tanggal."') AND jenis_barang= '".$jns."'");
			
			$data['stok_skrg_jjg']='0';
			$data['sisa_kmrn_kg']='0';
			$data['sisa_kmrn_jjg'] = '0';
			$data['sisa_kmrn_bjr'] = '0';

			if($data_stok_kernel->num_rows() > 0) {
				$data['stok_skrg_kg'] = $data_stok_kernel->row()->stok_2;
			} else {
				$data['stok_skrg_kg'] = $row_stok->stok_awal_kernel;
			}

			if($data_spb_kernel->num_rows() > 0) {
				$data['spb_hari_ini'] = $data_spb_kernel->row()->spb_bersih;
			} else {
				$data['spb_hari_ini'] = 0;
			}

			if($data_tbs_now->num_rows() > 0) {
				$data['tbs_now'] = $data_tbs_now->row()->stok_3;
			} else {
				$data['tbs_now'] = 0;
			}
		}

		echo json_encode($data);
	}

	public function check_eligible_record($tgl='',$kode_pt='',$jns_produk){
		$tanggal = str_replace('_', '/', $tgl);
		$dt_stok_opname = $this->db->get_where('pabrik.transaksi_stok_opname',array('kode_pt' => $kode_pt, 'jenis_produk' => $jns_produk, 'tgl_stok_opname >' => $tanggal));
		if($dt_stok_opname->num_rows() > 0) {
			$data['valid'] = 0;
			$data['msg'] = 'Data sudah tidak dapat diubah | karena ada transaksi setelahnya';
		} else {

			$data['valid'] = 1;
			$data['msg'] = '';
		}
		echo json_encode($data);
	}

	public function proses_stok_awal_detail(){
		$method = $this->input->post('method');
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['tanggal'] = $this->input->post('tanggal');
		$data['stok_awal_cpo'] = $this->input->post('stok_awal_cpo');
		$data['stok_awal_kernel'] = $this->input->post('stok_awal_kernel');
		$data['stok_awal_tbs_kg'] = $this->input->post('stok_awal_tbs_kg');
		$data['stok_awal_tbs_jjg'] = $this->input->post('stok_awal_tbs_jjg');

		$cek_data_stok = $this->db->get_where('pabrik.master_stok_produksi', array('kode_pt' => $data['kode_pt'], 'tgl_stok_awal' => $data['tanggal']));

		if($cek_data_stok->num_rows() > 0) {
			$data['is_edit'] = '1'; //update
		} else {
			$data['is_edit'] = '0'; //insert
		}

		if($data['kode_pt'] != '') {
			if($method == 'insert:all'){
				$result = $this->pabrik_model->model_proses_setup_stok_awal_detail($data);
			} else if($method == 'delete'){
				$result = $this->pabrik_model->model_delete_stok_awal($data);
			} else{
				$result = "";
			}
			
			if ($result){
				$output=array('output'=>'true');	
			}else{
				$output=array('output'=>'fail');
			}
		} else {
			$output=array('output'=>'Kode PT tidak boleh kosong');
		}
		
		echo json_encode($output);
	}

	public function proses_stok_opname() {

		$method = $this->input->post('method');
		$param['kode_pt'] = $this->input->post('kode_pt');
		$param['tanggal'] = $this->input->post('tanggal');
		$param['tgl_akhir_opname'] = $this->input->post('tgl_akhir_opname');
		$param['kode_stok_opname'] = $this->input->post('kode_stok_opname');
		$param['jenis_produk'] = $this->input->post('jenis_barang');
		$param['stok1'] = $this->tool_model->getAmount($this->input->post('stok_1'));
		$param['stok1_jjg'] = $this->tool_model->getAmount($this->input->post('stok_1_jjg'));
		$param['stok1_bjr'] = $this->tool_model->getAmount($this->input->post('stok_1_bjr'));
		$param['stok2'] = $this->tool_model->getAmount($this->input->post('stok_2'));
		$param['stok2_jjg'] = $this->tool_model->getAmount($this->input->post('stok_2_jjg'));
		$param['stok2_bjr'] = $this->tool_model->getAmount($this->input->post('stok_2_bjr'));
		$param['stok3'] = $this->tool_model->getAmount($this->input->post('stok_3'));
		$param['stok3_jjg'] = $this->tool_model->getAmount($this->input->post('stok_3_jjg'));
		$param['stok3_bjr'] = $this->tool_model->getAmount($this->input->post('stok_3_bjr'));
		$param['spb_hari_ini'] = $this->tool_model->getAmount($this->input->post('spb_hari_ini'));
		$param['sisa_tbs_kmrn'] = $this->tool_model->getAmount($this->input->post('sisa_tbs_kmrn'));
		$param['sisa_tbs_kmrn_jjg'] = $this->tool_model->getAmount($this->input->post('sisa_tbs_kmrn_jjg'));
		$param['sisa_tbs_kmrn_bjr'] = $this->tool_model->getAmount($this->input->post('sisa_tbs_kmrn_bjr'));
		$param['keterangan1'] = $this->input->post('keterangan1');
		$param['keterangan2'] = $this->input->post('keterangan2');
		$param['keterangan3'] = $this->input->post('keterangan3');
		$param['oker'] = $this->tool_model->getAmount($this->input->post('oker'));
		$param['hour'] = $this->input->post('hour');
		$param['kap_olah'] = $this->tool_model->getAmount($this->input->post('kap_olah'));
		$param['tbs_now'] =  $this->tool_model->getAmount($this->input->post('tbs_hari_ini'));

		if($this->input->post('rs_tbs') == '1' || $this->input->post('rs_non_tbs') == '1') {
			$param['reset_stok'] = '1';
		} else {
			$param['reset_stok'] = '0';
		}


		$cek_edit = $this->db->get_where('pabrik.transaksi_stok_opname',array('kode_stok_opname' => $param['kode_stok_opname']));

		$param['is_edit'] = '0';

		if($cek_edit->num_rows() > 0) {
			$param['is_edit'] = '1';
		} 

		$is_empty=false;
		$over_size=false;
		$not_valid=false;
		$wrong=false;

		$tgl_stok_opname  = ($param['tanggal'] == '' ? '20/08/1970' : $param['tanggal']); 
		$tgl_akhir_opname = ($param['tgl_akhir_opname'] == '' ? '20/08/1970' : $param['tgl_akhir_opname']);

		$cek_stok_opname = $this->db->get_where('pabrik.transaksi_stok_opname',array('kode_pt' => $param['kode_pt'], 'tgl_stok_opname' => $tgl_stok_opname, 'tgl_akhir_opname' => $tgl_akhir_opname, 'jenis_produk' => $param['jenis_produk'], 'kode_stok_opname !=' => $param['kode_stok_opname']));
		
		if($param['kode_pt'] == '') {
			$output=array('output'=>'Kode PT Tidak Boleh Kosong');
		} else if($cek_stok_opname->num_rows() > 0 ) {
			$output=array('output'=>'Stok Opname '. ($param['jenis_produk'] == '1' ? 'TBS ' : ($param['jenis_produk'] == '2' ? 'CPO ' : 'Kernel ')).'Periode '.$param['tgl_akhir_opname'].' s/d '.$param['tanggal'].' Sudah Diinput');
		} else if($param['kode_stok_opname'] == '') {
			$output=array('output'=>'No. Stok Opname Tidak Boleh Kosong');
		} else if($param['jenis_produk'] == '') {
			$output=array('output'=>'Jenis Produk Harus Terpilih');
		} else if($param['stok3'] < 0) {
			$output=array('output'=>'Hasil Tidak boleh minus'); 	
		} else {
			if($method == 'insert:all') {
				if($param['reset_stok'] == '1') {
					$file_path = "form/stok_opname/";
					$kode = str_replace('/','_',$param['kode_stok_opname']);
					if (empty($_FILES['file_reset_tbs']['name']) && empty($_FILES['file_reset_cpo']['name']) && $param['is_edit']=='0') {
						$is_empty=true;
						$param['filename'] = '';
					} else {

						if(empty($_FILES['file_reset_tbs']['name']) && empty($_FILES['file_reset_cpo']['name'])) {
							$param['filename'] = '';
							$result = $this->pabrik_model->model_proses_stok_opname($param);
						} else {
							$validextensions = array("jpeg", "JPEG", "JPG", "jpg", "pdf", "PDF");
							if($this->input->post('rs_tbs') == '1') {
								$ext = explode('.', basename($_FILES['file_reset_tbs']['name']));
								$file_extension = end($ext); // Store extensions in the variable.
		                        $filename = 'BA_' . $kode ."." . $ext[count($ext) - 1];
		                        $target_path = $file_path . $filename;
		                        if ( $_FILES['file_reset_tbs']['size']> 2000000) {
				                   $over_size=true; 
				                } else if(!in_array($file_extension, $validextensions)) {
				                   $not_valid=true;  
				                } else {
				                	if($param['is_edit']=='1') {
				                		unlink($target_path);	
				                	}
				                	
				                	if (move_uploaded_file($_FILES['file_reset_tbs']['tmp_name'], $target_path)) {
		                               $param['filename'] = $filename; 
		                               $result = $this->pabrik_model->model_proses_stok_opname($param);
		                            } else {
		                            	$wrong=true;
		                            }
				                }
							} else {
								$ext = explode('.', basename($_FILES['file_reset_cpo']['name']));
								$file_extension = end($ext); // Store extensions in the variable.
		                        $filename = 'BA_' . $kode ."." . $ext[count($ext) - 1];
		                        $target_path = $file_path . $filename;
		                        if ($_FILES['file_reset_cpo']['size'] > 2000000) {
				                   $over_size=true; 
				                } else if(!in_array($file_extension, $validextensions)) {
				                   $not_valid=true;  
				                } else {
				                	if($param['is_edit']=='1') {
				                		unlink($target_path);	
				                	}
				                	if (move_uploaded_file($_FILES['file_reset_cpo']['tmp_name'], $target_path)) {
		                               $param['filename'] = $filename; 
		                               $result = $this->pabrik_model->model_proses_stok_opname($param);
		                            } else {
		                            	$wrong=true;
		                            }
				                }
							}
						}   	
					}
				} else {
					$param['filename'] = '';
					$result = $this->pabrik_model->model_proses_stok_opname($param);
				}					
			} else if($method == 'delete'){
				$result = $this->pabrik_model->model_delete_stok_opname($param);
			} else{
				$result = "";
			}

			if($is_empty){
				$output=array('output'=>'Berita Acara Harus Diupload');
			} else if($over_size) {
				$output=array('output'=>'Ukuran File tidak lebih 2Mb');
			} else if($not_valid) {
				$output=array('output'=>'Format hanya bisa JPG atau PDF');
			} else if($wrong) {
				$output=array('output'=>'Permasalahan File, silahkan ganti file');
			} else {
				if($result) {
					$output=array('output'=>'true');	
				} else {
					$output=array('output'=>'false');
				}
			}

		}
		echo json_encode($output);
	}

	public function edit_stok_opname(){
		$data['kode_pt'] = $this->uri->segment(3);
		$data['kode_stok_opname'] = str_replace('_','/',$this->uri->segment(4));
		$data['site_id'] = $data['kode_pt'];
		$data['site'] = $this->accounting_model->getSiteFullName($data['site_id']);
		$site_fullname = $this->accounting_model->model_list_accounting_pt_name($data);
		$data['site_fullname'] = "";
		foreach ($site_fullname as $fullname_site){
			$data['site_fullname'] = $fullname_site->nama_pt;
		}
		$stok_opname = $this->pabrik_model->model_data_stok_opname($data['kode_pt'],$data['kode_stok_opname']);
		foreach ($stok_opname as $row){
			$dt = new DateTime($row->tgl_stok_opname);
			$dt2 = new DateTime($row->tgl_akhir_opname);
			$data['tgl_stok_opname'] = $dt->format('d/m/Y');
			$data['tgl_akhir_opname'] = $dt2->format('d/m/Y');
			$data['kode_stok_opname'] = $row->kode_stok_opname;
			$data['jenis_produk'] = $row->jenis_produk;
			$data['stok1']=$row->stok_1;
			$data['stok1_jjg']=$row->stok_1_jjg;
			$data['stok1_bjr']=$row->stok_1_bjr;
			$data['stok2']=$row->stok_2;
			$data['stok2_jjg']=$row->stok_2_jjg;
			$data['stok2_bjr']=$row->stok_2_bjr;
			$data['stok3']=$row->stok_3;
			$data['stok3_jjg']=$row->stok_3_jjg;
			$data['stok3_bjr']=$row->stok_3_bjr;
			$data['sisa_kmrn']=$row->sisa_tbs_kmrn;
			$data['sisa_kmrn_jjg']=$row->sisa_tbs_kmrn_jjg;
			$data['sisa_kmrn_bjr']=$row->sisa_tbs_kmrn_bjr;
			$data['spb_hari_ini']=$row->spb_hari_ini;
			$data['keterangan1']=$row->keterangan1;
			$data['keterangan2']=$row->keterangan2;
			$data['keterangan3']=$row->keterangan3;
			$data['reset_stok']=$row->reset_stok;
			$data['filename']=$row->filename;
			$data['oker']=$row->oker;
			$data['hour']=$row->jam_olah;
			$data['kap_olah']=$row->kap_olah;
			$data['tbs_hari_ini']=$row->prod_tbs_ht_ini;
			$data['h_flag']=$row->flag;
			$data['method']='update';
		}
		$data['arr_jenis_barang'] = array('1' => 'TBS', '2' => 'CPO', '3' => 'Kernel');
		$data['view'] = "pabrik/form_stok_opname.php";
		$data['sideMenu'] = "menu/menuPabrik.php";

		$this->load->view('mainmenu',$data);
	}

	public function setup_rendeman(){
		$data['detail'] = $this->pabrik_model->detail_rendeman();
		$data['view'] = "pabrik/setup_rendeman.php";
		$data['sideMenu'] = "menu/menuPabrik.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function proses_rendeman(){
		$method = $this->input->post('method');

		$param['kode'] 					= $this->input->post('kode');
		$param['kode_hidden'] 			= $this->input->post('kode_hidden');
		$param['bjr'] 					= $this->input->post('bjr');
		$param['koef_rdm_cpo']			= $this->input->post('koef_rdm_cpo');
		$param['koef_rdm_kernel'] 		= $this->input->post('koef_rdm_kernel');
		$param['pot_rdm_tenera'] 		= $this->input->post('pot_rdm_tenera');
		$param['pot_rdm_dura'] 			= $this->input->post('pot_rdm_dura');
		$param['rdm_kernel_tenera'] 	= $this->input->post('rdm_kernel_tenera');
		$param['rdm_kernel_dura'] 		= $this->input->post('rdm_kernel_dura');
		// echo "apa ini ";
		// print_r($param['kode_hidden']);
		// die();
		if ($method == 'insert:all') {
			$result = $this->pabrik_model->model_proses_rendeman($param);
		}else if($method == 'insert:row'){
			$result = $this->pabrik_model->model_proses_rendeman($param);
		}else if($method == 'update'){
			$result = $this->pabrik_model->model_update_rendeman($param);
		}else if($method == 'hapus'){
			$result = $this->pabrik_model->model_hapus_rendeman($param);
		}else{
			$result = "";
		}
		
		 if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}	
		echo json_encode($output);
	}

	public function setup_mobil(){
		$data['view'] = "pabrik/setup_mobil.php";
		$data['sideMenu'] = "menu/menuPabrik.php";
		$this->load->view('mainmenu',$data);
	}

	public function get_mobil(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['kode_suplier'] = $this->input->post('kode_suplier');
		$data = $this->pabrik_model->model_master_mobil($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_setup_mobil(){
		$method = $this->input->post('method');
		$param['kode_pt'] = $this->input->post('kode_pt');
		$param['kode_suplier'] = $this->input->post('kode_suplier');
		$param['no_pol'] = $this->input->post('no_pol');
		$param['keterangan'] = $this->input->post('keterangan');
		$param['last_data'] = $this->input->post('last-data');
		
		$status="";

		if ($method == 'insert:all') {
			$result = $this->pabrik_model->model_proses_mobil($param);
		}else if($method == 'insert:row'){
			$result = $this->pabrik_model->model_update_mobil($param);
		}else if($method == 'update'){
			$result = $this->pabrik_model->model_update_mobil($param);
		}else if($method == 'hapus'){
			$result = $this->pabrik_model->model_delete_mobil($param);
		}else{
			$result = "";
		}

		if ($result){
			$output=array('output'=>'true');	
		} else {
			if ($status == "duplicate") {
				$output=array('output'=>'duplicate');
			} else {
				$output=array('output'=>'false');
			}	
		}	
		echo json_encode($output);
	}

	public function rpt_stok_opname_tbs(){
		$data['view'] = "pabrik/laporan/report_stok_opname_tbs.php";
		$data['sideMenu'] = "menu/menuPabrik.php";

		$this->load->view('mainmenu',$data);
	}

	public function rpt_stok_opname_cpo_kernel(){
		$data['view'] = "pabrik/laporan/report_stok_opname_cpo_kernel.php";
		$data['sideMenu'] = "menu/menuPabrik.php";

		$this->load->view('mainmenu',$data);
	}

	public function cetak_laporan_stok_tbs(){    	
    	$this->load->library('fpdf');
		$data['tipe'] = $this->input->post('tipe');
		$data['export'] = $this->input->post('export');

		$data['site'] = $this->input->post('input-site-id');
		$data['periode1'] = $this->input->post('input-periode1');
		$data['periode2'] = $this->input->post('input-periode2');
		$data['site_name'] = $this->accounting_model->getSiteFullName($data['site']);
			

    	if ($data['site_name'] == false) {
    		// redirect('payroll/reportDaftarUpah');
    		$this->load->view('global/laporan/laporan_kosongPDF');
    	}else{

    		if ($data['tipe'] == 1) {
    			$data['result'] = $this->laporan_pabrik_model->model_laporan_stok_opname_tbs($data);
    			if ($data['result'] == FALSE) {
	    			$this->load->view('global/laporan/laporan_kosongPDF',$data);
	    		}else{
	    			$this->load->view('pabrik/laporan/laporan_stok_opname_tbsPDF',$data);
	    		}
    		}
    	}
	}

	public function cetak_laporan_stok_cpo_kernel(){    	
    	$this->load->library('fpdf');
		$data['tipe'] = $this->input->post('tipe');
		$data['export'] = $this->input->post('export');
		$data['jns_brg'] =$this->input->post('optionBarang');

		$data['site'] = $this->input->post('input-site-id');
		$data['periode1'] = $this->input->post('input-periode1');
		$data['periode2'] = $this->input->post('input-periode2');
		$data['site_name'] = $this->accounting_model->getSiteFullName($data['site']);
			

    	if ($data['site_name'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF');
    	}else{
    		if ($data['tipe'] == 1) {
    			$data['result'] = $this->laporan_pabrik_model->model_laporan_stok_opname_cpo_kernel($data);
    			if ($data['result'] == FALSE) {
	    			$this->load->view('global/laporan/laporan_kosongPDF',$data);
	    		}else{
	    			$this->load->view('pabrik/laporan/laporan_stok_opname_cpo_kernelPDF',$data);
	    		}
    		}
    	}
	}

	public function invoice(){
		if($this->session->userdata('logged_in','npk')){
			$batas=10;//items per page	
			$ispage = $this->uri->segment(3);	
			
			if (empty($_POST['filter'])){
				$data['search'] = strtoupper($this->uri->segment(4));
			}else{
				$data['search'] = strtoupper($this->input->post('filter'));
			}	

			$data['search'] = $this->input->post('filter'); 
			$filter = 'or';
			if($ispage != ""){
		        $data['page'] = $ispage;
				$start = ($ispage-1)*$batas;
			}
			else {
				$data['page'] = 1;
				$start = 0;
			}
			$data['open']='open';
			$data['results'] = $this->pabrik_model->listInvoice($data,$batas,$start,$filter);
			$data['count'] = $this->pabrik_model->listInvoice($data,null,null,$filter);
			$jmldata = count($data['count']);

			$data['view'] = "pabrik/invoice.php";
			$data['sideMenu'] = "menu/menuPabrik.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function formInvoice(){
		if($this->session->userdata('logged_in','npk')){
			$data['site'] = $this->accounting_model->fetch_site_data();
			$data['view'] = "pabrik/formInvoice.php";
			$data['sideMenu'] = "menu/menuPabrik.php";
			$data['no_adj'] = '';

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function list_timbangan_detail(){
		$param['kode_pt'] = $this->input->post('kode_pt');
		$param['kode_suplier'] = $this->input->post('kode_suplier');	
		$param['tgl_awal'] = $this->input->post('tgl_awal');
		$param['tgl_akhir'] = $this->input->post('tgl_akhir');
		$param['lokasi'] = $this->input->post('lokasi');

		$data = $this->pabrik_model->list_timbangan_detail($param);
		$output = array('data'=>$data);
		echo json_encode($output);
	}

	public function get_last_invoice(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);
			$this->pabrik_model->model_last_invoice($site_id);
		}else{
			$this->load->view('index');
		}
	}

	public function proses_detail_invoice(){
    	$method = $this->input->post('method');
		$data['site'] = $this->input->post('kode_pt');
		$data['index'] = $this->input->post('index');
		$data['tgl_inv'] = $this->input->post('tgl_inv'); //optionLokasi
		$data['no_inv'] = $this->input->post('no_inv');
		$data['kode_suplier'] = $this->input->post('kode_suplier');
		$data['tgl_awal'] = $this->input->post('tgl_awal');
		$data['tgl_akhir'] = $this->input->post('tgl_akhir');
		$data['ket'] = $this->tool_model->save($this->input->post('keterangan_heading'));
		$data['lokasi'] = $this->input->post('optionLokasi');

		$data['total'] = $this->tool_model->getAmount($this->input->post('total'));
		$data['tot_pph'] = $this->tool_model->getAmount($this->input->post('tot_pph'));
		$data['tot_min_pph'] = $this->tool_model->getAmount($this->input->post('tot_min_pph'));
		$data['ongkos_angkut'] = $this->tool_model->getAmount($this->input->post('ongkos_angkut'));
		$data['gtotal'] = $this->tool_model->getAmount($this->input->post('gtotal'));

		$data['setuju3'] = $this->input->post('kode_npk4');
		$data['setuju2'] = $this->input->post('kode_npk2');
		$data['setuju'] = $this->input->post('kode_npk1');
		$data['pembuat'] = $this->input->post('kode_npk3');
		
		$data['d_kode_suplier'] = $this->input->post('d_kode_suplier');
		$data['tgl_detail'] = $this->input->post('tgl_detail');
		$data['no_tiket'] = $this->input->post('no_tiket');
		$data['last_data'] = $this->input->post('kode_hiddena');

		$data['jml_tandan'] = $this->input->post('jml_tandan');
		$data['brutto'] = $this->input->post('brutto');
		$data['tarra'] = $this->input->post('tarra');
		$data['netto'] = $this->input->post('netto');
		$data['potongan'] = $this->input->post('potongan');
		$data['total_berat'] = $this->input->post('total_berat');
		$data['harga_satuan'] = $this->input->post('harga_satuan');
		$data['subsidi_satuan'] = $this->input->post('subsidi_satuan');
		$data['total_harga'] = $this->input->post('total_harga');
		$data['harga_subsidi'] = $this->input->post('harga_subsidi');
		$data['subtotal'] = $this->input->post('subtotal');
		$data['b_bongkar_muat'] = $this->input->post('b_bongkar_muat');
		$data['pph'] = $this->input->post('pph');
		$data['gt_harga'] = $this->input->post('gt_harga');

		$data['no_adj'] = $this->input->post('no_adj');
		$data['total_adj'] = $this->tool_model->getAmount($this->input->post('total_adj'));
		$data['tot_pph_adj'] = $this->tool_model->getAmount($this->input->post('tot_pph_adj'));
		$data['tot_min_pph_adj'] = $this->tool_model->getAmount($this->input->post('tot_min_pph_adj'));
		$data['ongkos_angkut_adj'] = $this->tool_model->getAmount($this->input->post('ongkos_angkut_adj'));
		$data['gtotal_adj'] = $this->tool_model->getAmount($this->input->post('gtotal_adj'));
		$data['gt_all'] = $this->tool_model->getAmount($this->input->post('gt_all'));

		$status='';
		$cek_approval = $this->tool_model->cek_approval($data['no_inv']);
		if($cek_approval){
			if($method == 'insert:all'){
				$result = $this->pabrik_model->model_proses_invoice($data);
			}else if ($method == 'insert:row') {
				$result = $this->pabrik_model->model_insert_invoice($data);
			}else if($method == 'update'){
				$result = $this->pabrik_model->model_update_invoice($data);		
			}else if($method == 'hapus'){
				$result = $this->pabrik_model->model_hapus_invoice($data);
			}else if($method == 'delete'){
				$result = $this->pabrik_model->model_delete_invoice($data);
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

	public function edit_invoice(){
		$data['kode_pt'] = $this->uri->segment(3);
		$data['no_inv'] = str_replace('_','/',$this->uri->segment(4));
		$data['site_id'] = $data['kode_pt'];
		$data['site'] = $this->accounting_model->getSiteFullName($data['site_id']);
		$site_fullname = $this->accounting_model->model_list_accounting_pt_name($data);
		$data['site_fullname'] = "";
		foreach ($site_fullname as $fullname_site){
			$data['site_fullname'] = $fullname_site->nama_pt;
		}
		$inv_heading = $this->pabrik_model->model_trans_inv_heading($data['kode_pt'],$data['no_inv']);
		foreach ($inv_heading as $heading_inv){
			$dt = new DateTime($heading_inv->tgl_inv);
			$data['tgl_inv'] = $dt->format('d/m/Y');
			$data['keterangan'] = $heading_inv->keterangan;
			$data['lokasi'] = $heading_inv->lokasi;
			$data['h_flag'] = $heading_inv->flag;
			$data['npk_pembuat'] = $heading_inv->id_posting;
			$data['nama_pembuat'] = $heading_inv->nama_pembuat;
			$data['kode_suplier'] = $heading_inv->kode_suplier;
			$data['nama_suplier'] = $heading_inv->nama_suplier;
			
			$dt = new DateTime($heading_inv->tgl_awal);
			$data['tgl_awal'] = $dt->format('d/m/Y');
			$dt = new DateTime($heading_inv->tgl_akhir);
			$data['tgl_akhir'] = $dt->format('d/m/Y');

			$data['tgl_posting'] = $heading_inv->tgl_posting;

			$data['total'] = $heading_inv->total;
			$data['tot_pph'] = $heading_inv->pph;
			$data['tot_min_pph'] = $heading_inv->tot_min_pph;
			$data['biaya_bongkar_muat'] = $heading_inv->biaya_bongkar_muat;
			$data['gtotal'] = $heading_inv->grand_total;

			$data['no_adj'] = $heading_inv->noadjust;

			$data['total_adj'] = $heading_inv->total_adj;
			$data['tot_pph_adj'] = $heading_inv->pph_adj;
			$data['tot_min_pph_adj'] = $heading_inv->tot_min_pph_adj;
			$data['biaya_bongkar_muat_adj'] = $heading_inv->biaya_bongkar_muat_adj;
			$data['gtotal_adj'] = $heading_inv->grand_total_adj;
			$data['gt_all'] = $heading_inv->grand_total_all;

			$data['npk_setuju'] = $heading_inv->kode_npk1;
			$data['nama_setuju'] = $heading_inv->nama;
			$data['npk_setuju2'] = $heading_inv->kode_npk2;
			$data['nama_setuju2'] = $heading_inv->nama_setuju2;
			$data['npk_setuju3'] = $heading_inv->kode_npk3;
			$data['nama_setuju3'] = $heading_inv->nama_setuju3;
		}
		$data['countDetail']=0;
		$data['detail'] = $this->pabrik_model->model_trans_inv_detail($data['kode_pt'],$data['no_inv']);
		if ($data['detail']){
			$data['countDetail'] =count($data['detail'] );	
		}
		
		$data['view'] = "pabrik/formInvoice.php";
		$data['sideMenu'] = "menu/menuPabrik.php";

		$this->load->view('mainmenu',$data);
	}

	public function cetak_inv(){
    	$modul = '';
    	if(empty($_POST)){
    		$data['site'] = $this->uri->segment(3);
    		$data['no_inv'] =  str_replace('_','/',$this->uri->segment(4));
    		$data_inv = $this->db->get_where("pabrik.invoice_header",array('kode_pt' =>$data['site'], 'no_inv' => $data['no_inv']));
    		$data['no_adj'] = $data_inv->row()->noadjust;
    	}else{
    		$data['site'] = $this->input->post('kode_pt');
    		$data['no_inv'] =  $this->input->post('no_inv');	
    		$modul =  $this->input->post('modul');
    		$data['no_adj'] = $this->input->post('no_adj');	
    	}

    	$data_inv2 = $this->db->get_where("pabrik.invoice_header",array('kode_pt' =>$data['site'], 'no_inv' => $data['no_inv']));

    	$data['lokasi'] = $this->input->post('optionLokasi');

    	$lokasi = $data['lokasi'];
    	
    	$data['judul'] = 'Permohonan Pembayaran TBS';
    	$data['firstlevel'] = $this->laporan_pabrik_model->model_laporan_inv_heading($data);
    	if($lokasi == 1){
    		$data['firstlevel'] = $this->laporan_pabrik_model->model_laporan_inv_heading2($data);
    	}
    	$data['secondlevel'] = $this->laporan_pabrik_model->model_laporan_inv_detail($data);

    	$data['rekap'] = $this->laporan_pabrik_model->rekap_pembayaran($data);

    	$data['tanggal_invoice'] = $data_inv2->row()->tgl_inv;
    	$data['keterangan_invoice'] = $data_inv2->row()->keterangan;

    	$this->load->library('fpdf');
    	$this->load->view('pabrik/laporan/laporan_invPDF',$data);
    }

 //    public function get_list_inv_open(){
	// 	$data['kode_pt']=$this->uri->segment(3);
	// 	$data['open']='true';
	// 	//$data['is_approved']=$this->uri->segment(4);

	// 	$data = $this->pabrik_model->listInvoice($data,'','','and');
	// 	$output=array('data'=>$data);
	// 	echo json_encode($output);
	// }

	public function get_timbangan_for_pp(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['no_inv'] = $this->input->post('no_inv');
		$data['kode_suplier'] = $this->input->post('kode_suplier');
		$data = $this->pabrik_model->get_timbangan_for_pp($data);
		$output = array('data'=>$data);
		echo json_encode($output);
	}

	public function get_last_date_stok_opname($kode_pt='',$jns=''){
		$data=array();
		$data['valid'] = '1';
		$data['msg'] = '';

		$data_stok_awal = $this->db->get_where('pabrik.master_stok_produksi', array('kode_pt' => $kode_pt));

		$stok_awal_row = $data_stok_awal->row(); 
		if($jns == '1') {
			$data_tbs = $this->db->query("SELECT 
											* 
										FROM 
											pabrik.transaksi_stok_opname
										WHERE
											kode_pt = '".$kode_pt."'
										AND jenis_produk = '".$jns."'
										ORDER BY tgl_stok_opname desc limit 1");
			if($data_tbs->num_rows() > 0) {
				$data['last_date'] = date('d/m/Y', strtotime($data_tbs->row()->tgl_stok_opname));	
			} else {
				$data['last_date'] = date('d/m/Y', strtotime($stok_awal_row->tgl_stok_awal)); 
			}
			
		} else if($jns == '2') {
			$data_cpo = $this->db->query("SELECT 
											* 
										FROM 
											pabrik.transaksi_stok_opname
										WHERE
											kode_pt = '".$kode_pt."'
										AND jenis_produk = '".$jns."'
										ORDER BY tgl_stok_opname desc limit 1"); 
			if($data_cpo->num_rows() > 0) {
				$data['last_date'] = date('d/m/Y', strtotime($data_cpo->row()->tgl_stok_opname));	
			} else {
				$data['last_date'] = date('d/m/Y', strtotime($stok_awal_row->tgl_stok_awal));
			}

		} else {
			$data_kernel = $this->db->query("SELECT 
											* 
										FROM 
											pabrik.transaksi_stok_opname
										WHERE
											kode_pt = '".$kode_pt."'
										AND jenis_produk = '".$jns."'
										ORDER BY tgl_stok_opname desc limit 1"); 
			if($data_kernel->num_rows() > 0) {
				$data['last_date'] = date('d/m/Y', strtotime($data_kernel->row()->tgl_stok_opname));	
			} else {
				$data['last_date'] = date('d/m/Y', strtotime($stok_awal_row->tgl_stok_awal));
			}
		}

		echo json_encode($data);
	}

	public function get_list_inv_open(){
		$data['kode_pt']=$this->uri->segment(3);
		$data['open']='true';
		$data['is_approved']=$this->uri->segment(4);

		$data = $this->pabrik_model->listInvoice_pp($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function report_ppt(){
		$data['npknya'] = $this->session->userdata['logged_in']['npk'];
		$data['view'] = "pabrik/laporan/report_ppt.php";
    	$data['sideMenu'] = "menu/menuPabrik.php";
    	$this->load->view('mainmenu',$data);

	}

	public function get_list_noinv(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data =$this->pabrik_model->model_inv_list($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	  public function cetak_ppt(){
    	    $this->load->library('fpdf');
	  		$data['export'] = $this->input->post('export');
	    	$data['kode_pt'] 	= $this->input->post('kode_pt');
			$data['notiket']	= $this->input->post('nomer-id');
			$data['no_inv']	= $this->input->post('inv-id');
			$data['modul']		= $this->input->post('modul');
			$data['tipe']		= $this->input->post('tipe');
			$data['date1']		= $this->input->post('date1');
			$data['date2']		= $this->input->post('date2');

			$aksi= $this->input->post('aksi');
			// echo "apa ini ";
			// echo $data['optionLokasi'];
			// die();

			$data['result'] = $this->laporan_pabrik_model->model_invoice_tbs($data);
		
			if($data['result'] == false)
			{
			 	$this->load->view('global/laporan/laporan_kosongPDF',$data);
			}else{
				if($aksi=='1'){	
		    		$this->load->view('pabrik/laporan/pbr_rpt4.1.php',$data);
	    		}else if ($aksi=='2'){
	    			$this->load->view('pabrik/laporan/laporan_tagihan_tbs',$data);
	    		}
	    	}
    }
    public function setup_potongan(){
    	$data['view'] ="pabrik/setup_potongan.php";
    	$data['sideMenu'] = "menu/menuPabrik.php";
    	$this->load->view('mainmenu',$data);
    }
	public function get_potongan(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['optionLokasi'] = $this->input->post('optionLokasi');
		$data = $this->pabrik_model->model_get_potongan($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	public function proses_setup_potongan(){
		$data['kode_pt']			= $this->input->post('kode_pt');
		$data['tgl'] 		 		= $this->input->post('input-date');
		$data['optionLokasi']		= $this->input->post('optionLokasi');
		$data['harga']	 			= $this->input->post('harga');
		$data['pot_wajib']	 		= $this->input->post('pot_wajib');
		
		$data['method']				= $this->input->post('method');
	
		 if($data['method'] =='insert:all'){
				
					$sql = $this->pabrik_model->model_proses_setup_potongan($data);
		        }else if($data['method'] =='update'){
		        	$sql = $this->pabrik_model->model_update_setup_potongan($data);
		        }else if($data['method'] =='hapus'){
		        	$sql = $this->pabrik_model->model_delete_setup_potongan($data);
		        }
		       
		        if ($sql){
					$output=array('output'=>'true');	
				}else{
					$output=array('output'=>'false');
				}

			echo json_encode($output);
	}
	public function tesaja(){
		echo "masuk ke model...";
	}

	public function adjustment(){
		$data['view'] = "pabrik/adjustment.php";
		$data['sideMenu'] = "menu/menuPabrik.php";
		$this->load->view('mainmenu',$data);
	}

	 public function get_last_adj(){

		$param['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->pabrik_model->model_last_adj($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_suplier_adjustment(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['tgl_awal'] = $this->input->post('tgl_awal');
		$data['tgl_akhir'] = $this->input->post('tgl_akhir');
		$data['lokasi'] = $this->input->post('lokasi');

		$data = $this->pabrik_model->model_suplier_adjustment($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function list_adjustment(){
		$data['site'] = $this->input->post('kode_pt');
		$result = $this->pabrik_model->getListAdj($data);
		$output=array('data'=>$result);
		echo json_encode($output);
	}


	public function proses_adjustment(){
		$method               = $this->input->post('method');
		$data['lokasi']       = $this->input->post('optionLokasi');
		$data['kode_pt']      = $this->input->post('kode_pt');
		$data['noreg']        = $this->input->post('nomer-id');
		$data['tgl']          = $this->input->post('input-date');
		$data['ket']          = $this->input->post('ket');
		$data['tgl_awal']     = $this->input->post('tgl_awal');
		$data['tgl_akhir']    = $this->input->post('tgl_akhir');
		$data['totalHD']      = $this->tool_model->getAmount($this->input->post('totalHD'));
		$data['totBmHD']      = $this->tool_model->getAmount($this->input->post('totBmHD'));
		$data['totPphHD']     = $this->tool_model->getAmount($this->input->post('totPphHD'));
		$data['totAllHD']     = $this->tool_model->getAmount($this->input->post('totAllHD'));
		$data['totalAdjHD']   = $this->tool_model->getAmount($this->input->post('totalAdjHD'));
		$data['totBmAdjHD']   = $this->tool_model->getAmount($this->input->post('totBmAdjHD'));
		$data['totPphAdjHD']  = $this->tool_model->getAmount($this->input->post('totPphAdjHD'));
		$data['totAllAdjHD']  = $this->tool_model->getAmount($this->input->post('totAllAdjHD'));
		$data['grAdj']        = $this->tool_model->getAmount($this->input->post('grAdj'));
		$data['grBM']         = $this->tool_model->getAmount($this->input->post('grBM'));
		$data['grPPH']        = $this->tool_model->getAmount($this->input->post('grPPH'));
		$data['grtotal']      = $this->tool_model->getAmount($this->input->post('grtotal'));
		
		$data['tgl_detail']   = $this->input->post('tgl_detail');
		$data['nm_suplier']   = $this->input->post('nm_suplier');
		$data['kd_hidden']    = $this->input->post('kdsuplier_hidden');
		$data['notiket']	  = $this->input->post('notiket');
		$data['qty']          = $this->input->post('qty');
		$data['harga']        = $this->input->post('harga');
		$data['subsidi']      = $this->input->post('subsidi');
		$data['total']        = $this->input->post('total');
		$data['bmuat']        = $this->input->post('bmuat');
		$data['pph']          = $this->input->post('pph');
		$data['subtotalA']    = $this->input->post('subtotalA');
		$data['harga_adj']    = $this->input->post('harga_adj');
		$data['subsidi_adj']  = $this->input->post('subsidi_adj');
		$data['total_adj']    = $this->input->post('total_adj');
		$data['bmuat_adj']    = $this->input->post('bmuat_adj');
		$data['pph_adj']      = $this->input->post('pph_adj');
		$data['subtotal_adj'] = $this->input->post('subtotal_adj');
		$data['grandtotal']   = $this->input->post('grandtotal');
		$data['grtot_pph']    = $this->input->post('grtot_pph');
		$data['grtot_bm']     = $this->input->post('grtot_bm');
		
		$data['kode_npk3']    = $this->input->post('kode_npk3');
		$data['kode_npk2']    = $this->input->post('kode_npk2');
		$data['kode_npk1']    = $this->input->post('kode_npk1');


		$cek_approval = $this->tool_model->cek_approval($data['noreg']);
		if($cek_approval){
			if($method == 'insert:all'){
				$result = $this->pabrik_model->model_adj_proses($data);
			}else if($method == 'update'){
				$result = $this->pabrik_model->model_update_adj($data);		
			}else if($method == 'hapus'){
				$result = $this->pabrik_model->model_hapus_adj($data);
			}else if($method == 'delete'){
				$result = $this->pabrik_model->model_delete_adj($data);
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
	
	public function cetak_adj(){
    	$modul = '';
    	$this->load->library('fpdf');
    	if(empty($_POST)){
    		$data['site'] = $this->uri->segment(3);
    		$data['noreg'] =  str_replace('_','/',$this->uri->segment(4));
    	}else{
    		$data['site'] = $this->input->post('kode_pt');
    		$data['noreg'] =  $this->input->post('nomer-id');	
    		$modul =  $this->input->post('modul');	
    	}

    	$data['lokasi'] = $this->input->post('optionLokasi');
    	

    	//$data['firstlevel'] = $this->laporan_pabrik_model->model_laporan_adj_heading($data);
    	//if($data['lokasi']== 1){
    	//	$data['firstlevel'] = $this->laporan_pabrik_model->model_laporan_adj_heading($data);
    	//}
    	//$data['secondlevel'] = $this->laporan_pabrik_model->model_laporan_adj_detail($data);
    	$data['first_level'] = $this->laporan_pabrik_model->model_laporan_adj_heading($data);
    	$data['second_level'] = $this->laporan_pabrik_model->model_laporan_adj_detail($data);
    	
    	$this->load->view('pabrik/laporan/cetak_adj',$data);
    }
   public function detail_adjustment(){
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

		
		$jmldata=$this->pabrik_model->record_count_list_adjustment($filter);
		$data['result'] = $this->pabrik_model->fetch_data_list_adjustment($batas,$start,$filter);

		$data['view'] = "pabrik/detail_adjustment.php";
		$data['sideMenu'] = "menu/menuPabrik.php";
		$data['jmlhalaman']=ceil($jmldata/$batas);

		$this->load->view('mainmenu',$data);
	}
    public function edit_adjustment(){

    	$data['site_id'] = $this->uri->segment(3);
		$data['noreg']	= str_replace('_','/',$this->uri->segment(4));
		$data['kode_pt'] = $data['site_id'];
		$data['site'] = $this->accounting_model->getSiteFullName($data['site_id']);
		$adj_heading = $this->pabrik_model->get_adj_heading($data);

		foreach ($adj_heading as $heading_adj) {
			$tgl                 = new DateTime($heading_adj->tgl_trx);
			$data['tgl_trx']     = $tgl->format('d/m/Y');
			$data['flag']      = $heading_adj->flag;
			
			$data['keterangan']  = $heading_adj->keterangan;
			$data['tgl_awal']    = $heading_adj->tgl_awal;
			$data['tgl_akhir']   = $heading_adj->tgl_akhir;
			$data['lokasi']      = $heading_adj->lokasi;
			$data['totalHD']     = $heading_adj->tot_sblm_adj;
			$data['totBmHD']     = $heading_adj->tot_bm_sblm_adj;
			$data['totPphHD']    = $heading_adj->tot_pph_sblm_adj;
			$data['totAllHD']    = $heading_adj->subtot_sblm_adj;
			$data['totalAdjHD']  = $heading_adj->tot_stlh_adj;
			$data['totBmAdjHD']  = $heading_adj->tot_bm_stlh_adj;
			$data['totPphAdjHD'] = $heading_adj->tot_pph_stlh_adj;
			$data['totAllAdjHD'] = $heading_adj->subtot_stlh_adj;
			$data['grAdj']       = $heading_adj->grtot_adj;
			$data['grBM']        = $heading_adj->grtot_bm;
			$data['grPPH']       = $heading_adj->grtot_pph;
			$data['grtotal']     = $heading_adj->grtotal;
			

			$data['kode_npk1'] = $heading_adj->kode_npk1;
			$data['nama_npk1'] = $heading_adj->npk1;
			$data['kode_npk2'] = $heading_adj->kode_npk2;
			$data['nama_npk2'] = $heading_adj->npk2;
			$data['kode_npk3'] = $heading_adj->kode_npk3;
			$data['nama_npk3'] = $heading_adj->npk3;

		}
		$data['countDetail']=0;
		$data['detail'] = $this->pabrik_model->get_adj_detail($data);
		if ($data['detail']){
			$data['countDetail'] =count($data['detail'] );	
		}

		$data['view'] = "pabrik/adjustment.php";
		$data['sideMenu'] = "menu/menuPabrik.php";

		$this->load->view('mainmenu',$data);
	}
	public function get_adj_pp(){
		$data['kode_pt']=$this->uri->segment(3);
		$data['open']='true';
		$data['is_approved']=$this->uri->segment(4);

		$data = $this->pabrik_model->model_get_adj_pp($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	public function get_adj_pp_detail(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['noadjust'] = $this->input->post('no_inv');
		$data['kode_suplier'] = $this->input->post('kode_suplier');
		$data = $this->pabrik_model->model_adj_pp_detail($data);
		$output = array('data'=>$data);
		echo json_encode($output);
	}

	public function getCalculateTotal(){
		$param['kode_pt'] = $this->input->post('kode_pt');
		$param['kode_suplier'] = $this->input->post('kode_suplier');	
		$param['tgl_awal'] = $this->input->post('tgl_awal');
		$param['tgl_akhir'] = $this->input->post('tgl_akhir');
		$param['lokasi'] = $this->input->post('lokasi');

		$data = $this->pabrik_model->model_calculate_total($param);
		$output = array('data'=>$data);
		echo json_encode($output);
	}

}