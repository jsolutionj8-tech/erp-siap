<?php
ini_set('memory_limit', '-1');
ini_set('max_execution_time', 0);
session_start(); //we need to start session in order to access it through CI

Class Payroll extends CI_Controller {
	function __construct() {
		parent::__construct();
		$this->load->model("payroll_model");
		$this->load->model("accounting_model");
		$this->load->model("landclear_model");
		$this->load->model("laporan_payroll_model");
		$this->load->model("inventory_model");
		$this->load->model("global_model");
		$this->load->model("tool_model");
		$this->load->model("user");
		$this->load->library('pagination');
		$this->load->helper('url');


		$this->load->library('upload');
		//if( ! ini_get('date.timezone') )
		//{
			date_default_timezone_set('Asia/Jakarta');
		//}
			
	}
	public function index(){
		if($this->session->userdata('logged_in','npk')){
		$data = array(
				'view'=> 'payroll/indexPayroll.php',
				'sideMenu'=>'menu/menuPayroll.php'

		);

		// if ($this->session->userdata['session_hak']['is_admin'] == 't') {
		// 	$site_data = $this->accounting_model->fetch_site_data();
		// 	$this->payroll_model->model_update_flag($site_data);
		// }
		
		$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function utility_limiter(){
		$data['site'] = $this->accounting_model->fetch_site_data();
		$data['view'] = "payroll/utility_limiter.php";
		$data['sideMenu'] = "menu/menuPayroll.php";
	
		$this->load->view('mainmenu',$data);
	}
	
	public function biodata(){
		if(!$this->session->userdata('logged_in','npk')){
			$this->load->view('index');
			return;
		}
		$g = function($k) { return trim((string) $this->input->get($k)); };
		$pilih = function($v, $boleh) { return in_array($v, $boleh, true) ? $v : ''; };
		// tautan lama: biodata/{halaman}/{cari} dan form pencarian POST
		$cari = $g('cari') !== '' ? $g('cari') : (string) $this->input->post('filter');
		if ($cari === '' && $this->uri->segment(4)) $cari = urldecode($this->uri->segment(4));
		$f = array(
			'pt'     => preg_match('/^[\w.-]{1,10}$/', $g('pt')) ? $g('pt') : '',
			'jenis'  => $pilih($g('jenis'), array('KARYAWAN', 'PETANI')),
			'gaji'   => $pilih($g('gaji'), array('1', '2')),
			'status' => $pilih($g('status'), array('1', '2', '3', '4', '5')),
			'aktif'  => $g('aktif') === '' ? 'aktif' : $pilih($g('aktif'), array('aktif', 'keluar', 'semua')),
			'cari'   => mb_substr(trim($cari), 0, 60),
			'urut'   => $pilih($g('urut'), array('nama', 'npk', 'masuk')),
		);
		$per = in_array((int) $g('per'), array(10, 20, 50, 100)) ? (int) $g('per') : 20;
		$hal = max(1, (int) ($g('hal') !== '' ? $g('hal') : $this->uri->segment(3)));

		$data['filter']  = $f;
		$data['ringkas'] = $this->payroll_model->ringkas_daftar_bio($f);
		$data['per']     = $per;
		$data['halaman'] = min($hal, max(1, (int) ceil($data['ringkas']->jumlah / $per)));
		$data['results'] = $this->payroll_model->daftar_bio($f, $per, ($data['halaman'] - 1) * $per);
		$data['daftar_pt'] = $this->payroll_model->pt_daftar_bio();
		$data['search'] = $f['cari'];

		$data['site'] = $this->accounting_model->fetch_site_data();
		$data['judul'] = 'Master Biodata';
		$data['view'] = "payroll/biodata.php";
		$data['sideMenu'] = "menu/menuPayroll.php";

		//setting form biodata
		$data['_lokasi'] = $this->master->tperusahaan();
		$data['_bagian'] = $this->master->master_bagian();
		$data['_pendidikan'] = $this->master->master_pendidikan();
		$data['kode']='5';
		$data['_gol'] = $this->master->master_kelompok_organisasi($data);
		$data['_direktorat'] = $this->master->master_kelompok_organisasi('1');
		$data['_divisi'] = $this->master->master_kelompok_organisasi('2');
		$data['_kodebagian'] = $this->master->master_kelompok_organisasi('4');
		$data['_dept'] = $this->master->master_kelompok_organisasi('3');

		$this->load->view('mainmenu',$data);
	}

	public function formBio(){
		$data['view'] = "payroll/formBio.php";
		$data['sideMenu'] = "menu/menuPayroll.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function setup_aktivitas(){
		$data['site'] = $this->accounting_model->fetch_site_data();
		$data['judul'] = 'Setup Nilai Aktivitas per HK';
		$data['daftar_bagian'] = $this->db->query("SELECT trim(kode_lokasi) AS kode_lokasi, trim(nama_lokasi) AS nama_lokasi FROM setup_lokasi ORDER BY kode_lokasi")->result();
		$data['view'] = "payroll/setup_aktivitas.php";
		$data['sideMenu'] = "menu/menuPayroll.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function trans_aktivitas_harian(){
		$data['site'] = $this->accounting_model->fetch_site_data();
		$data['judul'] = 'Aktivitas Karyawan';
		$data['view'] = "payroll/trans_aktivitas_harian.php";
		$data['sideMenu'] = "menu/menuPayroll.php";

		$this->load->view('mainmenu',$data);
	}

	public function formTransaksiHarianWithEdit(){
		$data['site'] = $this->accounting_model->fetch_site_data();

		$data['site_id'] = $this->uri->segment(3);
		$data['mandor_id'] = $this->uri->segment(4);
		$data['date'] = $this->uri->segment(5);

		$data['header'] = $this->payroll_model->getTransaksiHeading($data['site_id'],$data['mandor_id'],$data['date']);
		if ($data['header'] == false) {
			return false;
		}else{
			$data['site_name'] = $this->payroll_model->getSiteFullName($data['site_id']);
			if ($data['site_name'] == false) {
				return false;
			}else{
				$data['mandor_name'] = $this->payroll_model->getMandorFullName($data['mandor_id']);
				if ($data['mandor_name'] == false) {
					return false;
				}
			}
		}
		

		$data['view'] = "payroll/trans_aktivitas_harian.php";
		$data['sideMenu'] = "menu/menuPayroll.php";
		$data['judul'] = 'Transaksi Aktivitas Harian';
		$this->load->view('mainmenu',$data);
	}

	public function detail_aktivitas_harian(){
		if($this->session->userdata('logged_in','npk')){
			$batas=10;//items per page

			$ispage = $this->uri->segment(3);	
			$date = $this->uri->segment(4);
			$status = $this->uri->segment(5);		

			$filter['kode_pt'] = $this->input->post('input_site');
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

			// print_r($filter);
			// die();

			$jmldata=$this->payroll_model->record_countTransHarian($filter);
			$data['results'] = $this->payroll_model->fetch_dataTransaksiHarian($batas,$start,$filter);

			$data['view'] = "payroll/detail_aktivitas_harian.php";
			$data['sideMenu'] = "menu/menuPayroll.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function getSiteDetail(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);
			$dept_id = $this->uri->segment(4);		
			$this->payroll_model->modelSiteDetail($site_id,$dept_id);
		}else{
			$this->load->view('index');
		}
	}
	

	public function getAktivitasDetail(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);	
			$dept_id = $this->uri->segment(4);	
			$this->payroll_model->modelAktivitasDetail($site_id,$dept_id);
		}else{
			$this->load->view('index');
		}
	}

	public function getAktivitasDetailFull(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);	
			$dept_id = $this->uri->segment(4);	
			$this->payroll_model->modelAktivitasDetailFull($site_id,$dept_id);
		}else{
			$this->load->view('index');
		}
	}

	public function getHKPerNPK(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);	
			$npk_id = $this->uri->segment(4);	
			$date = $this->uri->segment(5);	
			$this->payroll_model->modelHKPerNPK($site_id,$npk_id,$date);
		}else{
			$this->load->view('index');
		}
	}

	public function getNilaiPerAct(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);	
			$act_id = $this->uri->segment(4);	
			$this->payroll_model->modelNilaiPerAct($site_id,$act_id);
		}else{
			$this->load->view('index');
		}
	}



	public function entry_kelompok_pekerjaan(){
		$rs_data = array(
			'site_id' => $this->input->post('site_id'),
			'kode_activity' => $this->input->post('kode_activity'),
			'nama_pekerjaan' => $this->input->post('nama_pekerjaan'),
			'nilai_hk' => $this->input->post('nilai_hk'),
			'kode_dept' => $this->input->post('optionsRadiosInline')

		);
	
		//print_r($rs_data);
		//die();

		$return = $this->payroll_model->insert_kelompok_pekerjaan($rs_data);
		if ($return == false) {
			redirect('payroll/setup_aktivitas');
		}else{
			redirect('payroll/setup_aktivitas');
		}
	}

	public  function cetak_aktivitas(){
		$this->load->library('fpdf');
		$data['kode_pt'] = $this->input->get('input-site-id');
		$data['site'] = $data['kode_pt'];
		$data['dept'] = $this->input->get('input-bagian-id');
		$data['result'] = $this->payroll_model->modelSiteDetailReport($data);
		$data['site_name'] = $this->accounting_model->getSiteFullName($data['site']);
		
		if ($data['result'] == false) {
			$this->load->view('global/laporan/laporan_kosongPDF',$data);
		}else{
			$this->load->view('payroll/laporan/laporan_aktivitasPDF',$data);	  
		}
	}


	public function getKemandoranHeader(){
		if($this->session->userdata('logged_in','npk')){
			$param['kode_pt'] = $this->uri->segment(3);	
			$param['lokasi'] = $this->uri->segment(4);
			$this->payroll_model->modelKemandoranHeader($param);
		}else{
			$this->load->view('index');
		}
	}

	public function check_heading_mandor(){
		if($this->session->userdata('logged_in','npk')){
			$data['site_id'] = $this->uri->segment(3);
			$data['mandor_id'] = $this->uri->segment(4);
			$data['date'] = $this->uri->segment(5);		
			$this->payroll_model->model_heading_mandor($data);
		}else{
			$this->load->view('index');
		}
	}

	public function getKemandoranDetail(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);
			$mandor_id = $this->uri->segment(4);		
			$data = $this->payroll_model->modelKemandoranDetail($site_id,$mandor_id);
			$output = array('data'=>$data);
			echo json_encode($output);
		}else{
			$this->load->view('index');
		}
	}

	public function getKemandoranDetailwithDate(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);
			$mandor_id = $this->uri->segment(4);
			$date = $this->uri->segment(5);		
			$this->payroll_model->modelKemandoranDetailwithDate($site_id,$mandor_id,$date);
		}else{
			$this->load->view('index');
		}
	}

	public function getKemandoranDetailBulananwithDate(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);
			$mandor_id = $this->uri->segment(4);
			$date = $this->uri->segment(5);		
			$this->payroll_model->modelKemandoranDetailBulananwithDate($site_id,$mandor_id,$date);
		}else{
			$this->load->view('index');
		}
	}

	public function getBlockDetail(){
		if($this->session->userdata('logged_in','npk')){	
			$this->master->master_blokJSON();
		}else{
			$this->load->view('index');
		}
	}

	public function getAbsensiDetail(){
		if($this->session->userdata('logged_in','npk')){
			$this->master->master_kodeAbsenJSON();
		}else{
			$this->load->view('index');
		}
	}

	public function getSKBHeader(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);	
			$this->inventory_model->transaksi_SKBHeaderJSON($site_id);
		}else{
			$this->load->view('index');
		}
	}

	public function getSKBDetail(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);
			$raw_skb = $this->uri->segment(4);
			$no_skb = str_replace("_","/",$raw_skb);		
			$this->inventory_model->transaksi_SKBDetailJSON($site_id,$no_skb);
		}else{
			$this->load->view('index');
		}
	}

	public function getBiodataDetail(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);	
			$this->payroll_model->modelBiodataDetail($site_id);
		}else{
			$this->load->view('index');
		}
	}

	public function get_biodata(){
		$param['kode_pt'] = $this->input->post('kode_pt');
		if($param['kode_pt'] ==''){
			$param['kode_pt'] = $this->input->post('k_pt');
		}
		$param['is_kemandoran'] = $this->input->post('is_kemandoran');
		$param['optionLokasi'] = $this->input->post('optionLokasi');
		$param['tgl_register'] = $this->input->post('tgl_register');
		$param['util_auth'] = $this->input->post('util_auth');
		$param['tgl_keluar'] = $this->input->post('tgl_keluar');
		$data = $this->payroll_model->list_biodata($param);
		$data = $output=array('data'=>$data);
		echo json_encode($output);
	}


	public function postBiodata(){

		$dataBio = array();
		$dataBio[1] = $this->input->post('lokasi');
		$dataBio[2] = $this->input->post('npk');
		$dataBio[3] = $this->input->post('dept');
		$dataBio[4] = $this->input->post('ktp');
		$dataBio[5] = $this->tool_model->save(strtoupper($this->input->post('nama')));
		$dataBio[6] = "";
		$dataBio[7] = $this->input->post('alamat');
		$dataBio[8] = "";
		$dataBio[9] = $this->input->post('kota');
		$dataBio[10] = $this->input->post('propinsi');
		$dataBio[11] = $this->input->post('kodepos');
		$dataBio[12] = $this->input->post('telepon');
		$dataBio[13] = $this->input->post('hp');
		$dataBio[14] = $this->input->post('email');
		$dataBio[15] = $this->input->post('bagian');
		$dataBio[16] = "";
		$dataBio[17] = $this->input->post('tempatlahir');
		$dataBio[18] = $this->tool_model->convertNull( $this->input->post('tgllahir')) ;
		$dataBio[19] = $this->tool_model->convertNull( $this->input->post('tglmasuk'));
		$dataBio[20] = $this->tool_model->convertNull($this->input->post('tglangkat')) ;
		$dataBio[21] = $this->tool_model->convertNull( $this->input->post('tglkeluar'));
		$dataBio[22] = $this->input->post('jeniskelamin');
		$dataBio[23] = $this->input->post('status');
		$dataBio[24] = $this->tool_model->convertNull( $this->input->post('mulaikontrak'));
		$dataBio[25] = $this->tool_model->convertNull( $this->input->post('akhirkontrak'));
		$dataBio[26] = $this->input->post('lokasi2');
		$dataBio[27] = $this->input->post('npkatasan');
		$dataBio[28] = $this->input->post('pendidikan');
		$dataBio[29] = $this->input->post('gol');
		$dataBio[30] = $this->input->post('npwp');
		$dataBio[31] = $this->tool_model->convertNull($this->input->post('pkp'));
		$dataBio[32] = $this->input->post('kodeposnpwp');
		$dataBio[33] = $this->input->post('norek');
		$dataBio[34] = $this->input->post('bank');
		$dataBio[35] = $this->input->post('atasnama');
		$dataBio[36] = $this->input->post('alamatnpwp');
		$dataBio[37] = "";
		$dataBio[38] = $this->input->post('kotanpwp');
		$dataBio[39] = $this->input->post('propinsinpwp');
		$dataBio[40] = "0";
		$dataBio[41] = "0";
		$dataBio[42] = "0";
		$dataBio[43] = "0";
		$dataBio[44] = "0";
		$dataBio[45] = "0"; 	
		$dataBio[46] = $this->input->post('statusaktifitas');
		$dataBio[47] = "2";
		$dataBio[48] = $this->tool_model->getAmount($this->input->post('gapok'));
		$dataBio[49] = $this->tool_model->getAmount($this->input->post('tjabatan'));		
		$dataBio[50] = $this->tool_model->getAmount($this->input->post('tmakan'));
		$dataBio[51] = "0";
		$dataBio[52] = "0";
		$dataBio[53] = "0";
		$dataBio[54] = $this->tool_model->getAmount($this->input->post('ppinjaman'));
		$dataBio[55] = $this->tool_model->convertNull($this->input->post('tglpinjaman'));
		$dataBio[56] = $this->tool_model->getAmount($this->input->post('piuransp'));
		$dataBio[57] = $this->tool_model->getAmount($this->input->post('pkoperasi'));
		$dataBio[58] = $this->tool_model->getAmount($this->input->post('pmakan'));
		$dataBio[59] = "0";
		$dataBio[60] = "0";
		$dataBio[61] = "0";
		$dataBio[62] = $this->input->post('status_makan');
		$dataBio[63] = $this->input->post('status_jabatan');	
		$dataBio[64] = "now()";
		$dataBio[65] = $this->session->userdata['logged_in']['npk'];
		$dataBio[66] = "null";
		$dataBio[67] = "";


		if ($this->input->post('imageBio') !== ''){
			$dataBio[68] = $this->master->resizeImage($this->input->post('imageBio'));
		}else{
			$dataBio[68] ='';
		}
		$dataBio[69] = str_replace(',', '.', $this->input->post('tjkk'));
		$dataBio[70] = str_replace(',', '.', $this->input->post('tjkm'));
		$dataBio[71] = str_replace(',', '.', $this->input->post('tjht'));
		$dataBio[72] = str_replace(',', '.', $this->input->post('tjks'));
		$dataBio[73] = str_replace(',', '.', $this->input->post('pjkk'));
		$dataBio[74] = str_replace(',', '.', $this->input->post('pjkm'));
		$dataBio[75] = str_replace(',', '.', $this->input->post('pjht'));
		$dataBio[76] = str_replace(',', '.', $this->input->post('pjks'));
		$dataBio[77] = str_replace(',', '.', $this->input->post('pjkskry'));
		$dataBio[78] = str_replace(',', '.', $this->input->post('pjhtkry'));
		$dataBio[79] = $this->input->post('status_kawin');
		$dataBio[80] = $this->tool_model->getAmount($this->input->post('transport'));
		$dataBio[81] = $this->input->post('direktorat');
		$dataBio[82] = $this->input->post('divisi');
		$dataBio[83] = $this->input->post('status_transport');
		$dataBio[84] = $this->input->post('kodebagian');
		$dataBio[85] = $this->tool_model->convertNull($this->input->post('tgl_direktorat'));
		$dataBio[86] = $this->tool_model->convertNull($this->input->post('tgl_divisi'));
		$dataBio[87] = $this->tool_model->convertNull($this->input->post('tgl_dept'));
		$dataBio[88] = $this->tool_model->convertNull($this->input->post('tgl_bagian'));
		$dataBio[89] = $this->input->post('dept2');
		$dataBio[95] = $this->input->post('fakultas');
		$dataBio[96] = $this->input->post('darah');
		$dataBio[97] = $this->input->post('agama');
		$dataBio[98] = str_replace(',', '.', $this->input->post('tjp'));
		$dataBio[99] = str_replace(',', '.', $this->input->post('pjp_prs'));
		$dataBio[100] = str_replace(',', '.', $this->input->post('pjp_kry'));
		// Status biodata: KARYAWAN / PETANI (disimpan terpisah dengan query binding)
		$dataBio[101] = strtoupper(trim((string) $this->input->post('status_biodata')));
		if (!array_key_exists($dataBio[101], Payroll_model::status_biodata_list())) {
			$dataBio[101] = 'KARYAWAN';
		}

		$data['kode_npk']=$dataBio[2];
		$q = $this->payroll_model->get_bio($data);

		
			if ($this->input->post('aksi') == "insert"){
				if(count($q) > 0 ){
					$output=array('output'=>'duplicate');
				}else{
					$sql = $this->payroll_model->biodataPost($dataBio);
				}
				if ($sql){
					$output=array('output'=>'true');	
				}else{
					$output=array('output'=>'false');
				}
			}else{
				$dataBio[65] = $this->session->userdata['logged_in']['npk'];
				$sql = $this->payroll_model->biodataEdit($dataBio);	
				if ($sql){
					$output=array('output'=>'true');	
				}else{
					$output=array('output'=>'false');
				}
			}	

				
	
		
		
		
		echo json_encode($output);

	}

	public function postProsesSimpanTraksaksi(){
		$dataAktivitas = array();
		$dataAktivitas = $this->input->post('post-form');
		$result = $this->payroll_model->modelPostSimpanTransaksi($dataAktivitas,$status);	
			
		if (count($result) > 0 ){
			$output=array('output'=>'true');	
		}else if($status == "posting"){
			$output=array('output'=>'posting');
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	public function postProsesAnggotaHarian(){
		$dataAktivitas = array();
		$dataAktivitas = $this->input->post('post-form');
		$result = $this->payroll_model->modelPostBulkAnggotaHarian($dataAktivitas);		
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	public function postProsesAnggotaBulanan(){
		$dataAktivitas = array();
		$dataAktivitas = $this->input->post('post-form');
		$result = $this->payroll_model->modelPostBulkAnggotaBulanan($dataAktivitas);		
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	public function postDeleteAnggotaHarian(){
		$dataAktivitas = array();
		$dataAktivitas = $this->input->post('post-form');
		$result = $this->payroll_model->modelDeleteBulkAnggotaHarian($dataAktivitas);		
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	public function postDeleteAnggotaBulanan(){
		$dataAktivitas = array();
		$dataAktivitas = $this->input->post('post-form');
		$result = $this->payroll_model->modelDeleteBulkAnggotaBulanan($dataAktivitas);		
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	public function insert_limiter(){
		$data = array();

		$data['site'] = $this->input->post('input-site-id');
		$data['multiplier'] = $this->input->post('multiplier');
		$sql = $this->payroll_model->model_insert_multiplier($data);
		
		if ($sql){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	public function cetak_limiter(){
		$this->load->library('fpdf');
		$data['site'] = $this->uri->segment(3);
	
		$data['result'] = $this->accounting_model->fetch_site_data($data);
		if ($data['result'] == false) {
			return false;
		}else{
			$this->load->view('payroll/laporan/laporan_limiterPDF',$data);	  
		}
	}

	public function insert_trans_harian(){

		$data = array();

		$index = $this->input->post('selectedRow');
		$idx = $this->input->post('idx');
		$data['tipe'] = $this->input->post('tipe');

		$data['site'] = $this->input->post('input-site-id');
		$data['dept'] = $this->input->post('dept');
		$data['status'] = $this->input->post('status');
		
		$data['date'] = $this->input->post('input-date');
		$data['mandor'] = $this->input->post('input-mandor');
		$data['lokasi_h'] = $this->input->post('optionLokasi');
		

		$data['total'] = str_replace('.','',$this->input->post('input-total'));
		$data['total'] = str_replace(',','.',$data['total']);

		$data['is_bulk'] = $this->input->post('is_bulk');

		if ($data['tipe'] != 'all') {
			if ($data['status'] == '1') {
				$last_data = $this->input->post('last_b');
				$data['last_data'] = $last_data[$index];

				$mandor_asli = $this->input->post('mandor_asli_b');
				$data['mandor_asli'] = $mandor_asli[$index];

				$npk = $this->input->post('fld_npk_row_b');
				$data['npk'] = $npk[$index];

				$name = $this->input->post('fld_name_row_b');
				$data['name'] = $name[$index];

				$absen = $this->input->post('fld_absen_row_b');
				$data['absen'] = $absen[$index];

				$datang = $this->input->post('fld_datang_row_b');
				$data['datang'] = $datang[$index];

				$pulang = $this->input->post('fld_pulang_row_b');
				$data['pulang'] = $pulang[$index];

				$data['premi'] = str_replace('.','',$this->input->post('fld_lembur_row_b'));
				$data['premi'] = $data['premi'][$index];
				$data['premi'] = str_replace(',','.',$data['premi']);

				$data['t_transport'] = str_replace('.','',$this->input->post('t_transportb'));
				$data['t_transport'] = $data['t_transport'][$index];
				$data['t_transport'] = str_replace(',','.',$data['t_transport']);
			}else{
				$last_data = $this->input->post('last_a');
				$data['last_data'] = $last_data[$index];

				$npk = $this->input->post('fld_npk_row_a');
				$data['npk'] = $npk[$index];

				$mandor_asli = $this->input->post('mandor_asli_a');
				$data['mandor_asli'] = $mandor_asli[$index];

				$name = $this->input->post('fld_name_row_a'); 
				$data['name'] = $name[$index];

				$block = $this->input->post('fld_block_row_a');
				$data['block'] = $block[$index];

				$act = $this->input->post('fld_act_row_a'); 
				$data['act'] = $act[$index];

				$actName = $this->input->post('fld_actName_row_a');
				$data['act_name'] = $actName[$index];

				$absen = $this->input->post('fld_absen_row_a');
				$data['absen'] = $absen[$index];

				$data['hk'] = str_replace('.','',$this->input->post('fld_hk_row_a'));
				$data['hk'] = $data['hk'][$index];
				$data['hk'] = str_replace(',','.',$data['hk']);

				$data['nilai_hk'] = str_replace('.','',$this->input->post('fld_nilai_row_a'));
				$data['nilai_hk'] = $data['nilai_hk'][$index];
				$data['nilai_hk'] = str_replace(',','.',$data['nilai_hk']);

				$data['fisik1'] = str_replace('.','',$this->input->post('fld_fisik1_row_a'));
				$data['fisik1'] = $data['fisik1'][$index];
				$data['fisik1'] = str_replace(',','.',$data['fisik1']);

				$satuan = $this->input->post('fld_satuan_row_a');
				$data['satuan'] = $satuan[$index];

				$datang = $this->input->post('fld_datang_row_a');
				$data['datang'] = $datang[$index];

				$pulang = $this->input->post('fld_pulang_row_a');
				$data['pulang'] = $pulang[$index];

				$data['premi'] = str_replace('.','',$this->input->post('fld_premi_row_a'));
				$data['premi'] = $data['premi'][$index];
				$data['premi'] = str_replace(',','.',$data['premi']);

				$data['pudding'] = str_replace('.','',$this->input->post('fld_pudding_row_a'));
				$data['pudding'] = $data['pudding'][$index];
				$data['pudding'] = str_replace(',','.',$data['pudding']);

				$data['lembur'] = str_replace('.','',$this->input->post('fld_lembur_row_a'));
				$data['lembur'] = $data['lembur'][$index];
				$data['lembur'] = str_replace(',','.',$data['lembur']);

				$skb = $this->input->post('fld_skb_row_a');
				$data['skb'] = $skb[$index];

				$barang = $this->input->post('fld_barang_row_a');
				$data['barang'] = $barang[$index];

				$data['fisik2'] = str_replace('.','',$this->input->post('fld_fisik2_row_a'));
				$data['fisik2'] = $data['fisik2'][$index];
				$data['fisik2'] = str_replace(',','.',$data['fisik2']);

				$data['tmakan'] = $this->input->post('t_makan_a');
				$data['tmakan'] = $data['tmakan'][$index];

				$data['tjabatan'] = $this->input->post('t_jabatan_a');
				$data['tjabatan'] = $data['tjabatan'][$index];

				$data['t_transport'] = $this->input->post('t_transporta');
				$data['t_transport'] = $data['t_transport'][$index];


				$bulan_tanam = $this->input->post('bulan_tanam');
				$data['bulan_tanam'] = $bulan_tanam[$index];

				$tahun_tanam = $this->input->post('tahun_tanam');
				$data['tahun_tanam'] = $tahun_tanam[$index];

				$tm = $this->input->post('tm');
				$data['tm'] = $tm[$index];
			}
		}else{
			if ($data['status'] == '1') {
				$data['last_data'] = $this->input->post('last_b');
				$data['mandor_asli'] = $this->input->post('mandor_asli_b');
				$data['npk']  = $this->input->post('fld_npk_row_b');
				$data['name'] = $this->input->post('fld_name_row_b');
				$data['absen'] = $this->input->post('fld_absen_row_b');
				$data['datang'] = $this->input->post('fld_datang_row_b');
				$data['pulang'] = $this->input->post('fld_pulang_row_b');
				$data['premi'] = $this->input->post('fld_lembur_row_b');
				$data['t_transport'] = $this->input->post('t_transportb');
			}else{
				$data['last_data'] = $this->input->post('last_a');
				$data['npk'] = $this->input->post('fld_npk_row_a');
				$data['mandor_asli'] = $this->input->post('mandor_asli_a');
				$data['name'] = $this->input->post('fld_name_row_a'); 
				$data['block'] = $this->input->post('fld_block_row_a');
				$data['act'] = $this->input->post('fld_act_row_a'); 
				$data['act_name'] = $this->input->post('fld_actName_row_a');
				$data['absen'] = $this->input->post('fld_absen_row_a');
				$data['hk'] = $this->input->post('fld_hk_row_a'); 
				$data['nilai_hk'] = $this->input->post('fld_nilai_row_a');
				$data['fisik1'] = $this->input->post('fld_fisik1_row_a');
				$data['satuan'] = $this->input->post('fld_satuan_row_a');
				$data['datang'] = $this->input->post('fld_datang_row_a');
				$data['pulang'] = $this->input->post('fld_pulang_row_a');
				$data['premi'] = $this->input->post('fld_premi_row_a');
				$data['pudding'] = $this->input->post('fld_pudding_row_a');
				$data['lembur'] = $this->input->post('fld_lembur_row_a');
				$data['skb'] = $this->input->post('fld_skb_row_a');
				$data['barang'] = $this->input->post('fld_barang_row_a');
				$data['fisik2']  = $this->input->post('fld_fisik2_row_a');
				$data['tmakan'] = $this->input->post('t_makan_a');
				$data['tjabatan'] = $this->input->post('t_jabatan_a');
				$data['t_transport'] = $this->input->post('t_transporta');
				$data['bulan_tanam'] = $this->input->post('bulan_tanam');
				$data['tahun_tanam'] = $this->input->post('tahun_tanam');
				$data['tm'] = $this->input->post('tm');
			}
		}

		// print_r($data);
		// die();
		
		$sql = $this->payroll_model->model_insert_detail_trans($data);
		
		if ($sql){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	public function cetakTransAktivitas(){
		$this->load->library('fpdf');
		$data['site'] = $this->uri->segment(3);
		$data['mandor'] = $this->uri->segment(4);
		$tipe = $this->uri->segment(5);
		$data['date'] = $this->uri->segment(6);
		$data['dept'] = $this->uri->segment(7);
	
		$data['site_name'] = $this->payroll_model->getSiteFullName($data['site']);
		if ($data['site_name'] == false) {
			return false;
		}else{
			$data['mandor_name'] = $this->payroll_model->getMandorFullName($data['mandor']);
			if ($data['mandor_name'] == false) {
				return false;
			}else{
				 if ($tipe == '1'){
					$data['result'] = $this->laporan_payroll_model->getTransAktivitasBulanan($data['site'],$data['mandor'],$data['date']);
					$this->load->view('payroll/laporan/laporan_trans_aktivitasBulananPDF',$data);
				}else{
					$data['result'] = $this->laporan_payroll_model->getTransAktivitasHarian($data['site'],$data['mandor'],$data['date']);
					$this->load->view('payroll/laporan/laporan_trans_aktivitasHarianPDF',$data);	    
				}
			}
		}
	}

	public function delete_transHarianAll(){
		$tipe = $this->uri->segment(3);
		$site = $this->uri->segment(4);
		$mandor = $this->uri->segment(5);
		$date = $this->uri->segment(6);
		$sql = $this->payroll_model->deleteTransHarianAll($tipe,$site,$mandor,$date);
		if ($sql){
			redirect('payroll/detail_aktivitas_harian');
		}else{
			return false;
		}
	}

	public function delete_bio(){
		$id = $this->uri->segment(3);
		$kode_pt = $this->uri->segment(4);
		$sql = $this->payroll_model->bioDelete($id,$kode_pt);
		if ($sql){
			redirect('payroll/biodata');
		}else{
			return false;
		}
	}

	public function genNPK(){
		$firstSTR = $this->input->post('firstSTR');
		$npk = $this->payroll_model->latestNpk($firstSTR);
		$output=array('npk'=>$npk);
		echo json_encode($output);
	}

	public function detail_info_bio(){
		if(empty($_POST)){
			$id = $this->uri->segment(3);
			$data['no_npk'] = $id;
			$data['kode_pt'] = $this->uri->segment(4);;
		}else{
			$data['no_npk'] = $this->input->post('npk');
			$data['kode_pt'] = $this->input->post('kode_pt');
		}
		
		$sql = $this->payroll_model->selectBio($data);
		echo json_encode($sql);
	}

	public  function cetak(){

		$this->load->library('fpdf');
		$id = $this->uri->segment(3);
		$kode_pt = $this->uri->segment(4);
		$data['no_npk'] = $id;
		$data['kode_pt'] = $kode_pt;
		$data['result'] = $this->payroll_model->selectBio($data);
		$data['judul'] = "Data Karyawan";

		$this->load->view('payroll/biodatapdf',$data);
		// // Get output html
		// $html = $this->output->get_output();
		
		// // Load library
		// $this->load->library('dompdf_gen');
		
		// // Convert to PDF
		// $this->dompdf->load_html($html);
		// $this->dompdf->set_paper("A4", "portrait");
		// $this->dompdf->render();
		// $this->dompdf->stream("biodata.pdf",array('Attachment'=>0));
	}

	public function kemandoran(){
		if(!$this->session->userdata('logged_in','npk')){
			$this->load->view('index');
			return;
		}
		$g = function($k) { return trim((string) $this->input->get($k)); };
		// tautan lama: kemandoran/{halaman}/{cari} dan form pencarian POST
		$cari = $g('cari') !== '' ? $g('cari') : (string) $this->input->post('filter');
		if ($cari === '' && $this->uri->segment(4)) $cari = urldecode($this->uri->segment(4));
		$f = array(
			'gaji' => $g('gaji') === '' ? '2' : (in_array($g('gaji'), array('1', 'semua'), true) ? $g('gaji') : '2'),
			'pt'   => preg_match('/^[\w.-]{1,10}$/', $g('pt')) ? $g('pt') : '',
			'dept' => preg_match('/^\w{1,2}$/', $g('dept')) ? $g('dept') : '',
			'cari' => mb_substr(trim($cari), 0, 60),
			'urut' => in_array($g('urut'), array('nama', 'anggota', 'pt'), true) ? $g('urut') : '',
		);
		$saring = $f;
		if ($saring['gaji'] == 'semua') $saring['gaji'] = '';
		$per = in_array((int) $g('per'), array(10, 20, 50, 100)) ? (int) $g('per') : 20;
		$hal = max(1, (int) ($g('hal') !== '' ? $g('hal') : $this->uri->segment(3)));

		$data['filter']  = $f;
		$data['ringkas'] = $this->payroll_model->ringkas_daftar_mandor($saring);
		$data['per']     = $per;
		$data['halaman'] = min($hal, max(1, (int) ceil($data['ringkas']->jumlah / $per)));
		$data['results'] = $this->payroll_model->daftar_mandor($saring, $per, ($data['halaman'] - 1) * $per);
		$data['pilihan'] = $this->payroll_model->pilihan_daftar_mandor();

		$data['judul'] = 'Master Kemandoran';
		$data['view'] = "payroll/kemandoran.php";
		$data['sideMenu'] = "menu/menuPayroll.php";
		$this->load->view('mainmenu',$data);
	}

	public function formKemandoran(){
		$data['status_gaji']=$this->uri->segment('3');
		if($this->session->userdata('logged_in','npk')){
				//list biodata
			$data['site'] = $this->accounting_model->fetch_site_data();
			
			$data['blok'] = $this->master->master_blok();
			$data['aksi'] = 'insert';
			$data['judul'] = $data['status_gaji'] == '1' ? 'Setup Level Karyawan' : 'Form Kemandoran';
			$data['view'] = "payroll/formKemandoran.php";
			$data['sideMenu'] = "menu/menuPayroll.php";

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function editFormKemandoran(){
		$site = $this->uri->segment(3);
		$mandor = $this->uri->segment(4);
		$data['status_gaji'] = $this->uri->segment(5);
		if($this->session->userdata('logged_in','npk')){
				//list biodata
			$datax['site'] = $site;
			$data['site'] = $this->accounting_model->fetch_site_data();
			$data['mandor'] = $this->master->freeMandor($datax);
			$data['anggota'] = $this->master->freeAnggota($datax);
			$data['blok'] = $this->master->master_blok();
			$data['aksi'] = 'edit';
			$mandorHd = $this->payroll_model->mandorHeadingBykode($site,$mandor);
			foreach ($mandorHd as $mandorH){
				$data['kode_pt'] = $mandorH->site;
				$data['nama_pt'] = $mandorH->nama_pt;
				$data['npk_mandor'] = $mandorH->mandor;
				$data['nama_mandor'] = $mandorH->nama;
				$data['kode_dept'] = $mandorH->dept;
				$data['ket_mandor'] = $mandorH->ket_mandor;
				$data['nama_mandor'] = $mandorH->nama;
				$data['kode_activity'] = $mandorH->kode_activity;
				$data['nama_pekerjaan'] = $mandorH->nama_pekerjaan;
				$data['kode_blok'] = $mandorH->kode_blok;
				
				$data['flag'] = $mandorH->flagheading;	
				$data['lokasi'] = $mandorH->dept_mandor;	
				$data['nama_lokasi'] = $mandorH->nama_lokasi;		
				$data['domisili'] = $mandorH->lokasi_setup;		
				$data['tm'] = $mandorH->tm;	
				$data['bulan_tanam'] = $mandorH->bulan_tanam;	
				$data['tahun_tanam'] = $mandorH->tahun_tanam;	
				$data['periode_panen'] = $mandorH->periode_panen;
				$data['jenis_pekerjaan'] = $mandorH->jenis_pekerjaan;		
				$data['npk_kerani'] = $mandorH->npk_kerani;
				$data['nama_kerani'] = $mandorH->nama_kerani;
				if(trim($data['tm']) == '-2'){
		      		$data['tm'] = 'TBM 1';
			    }else if(trim($data['tm']) == '-1'){
			        $data['tm'] = 'TBM 2';
			    }else if(trim($data['tm']) == '0'){
			        $data['tm'] = 'TBM 3';
			    }else{
			        $data['tm'] = "TM ".$data['tm'];
			    }


			    if($data['nama_lokasi'] =='BIBITAN'){
                    $data['tm']="";
                }
	
			}
			$data['mandorDt'] = $this->payroll_model->mandorDetailBykode($site,$mandor);

			$data['judul'] = $data['status_gaji'] == '1' ? 'Setup Level Karyawan' : 'Form Kemandoran';
			$data['view'] = "payroll/formKemandoran.php";
			$data['sideMenu'] = "menu/menuPayroll.php";

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function postKemandoran(){
		$data[1] = $this->input->post('site-id');
		$data[2] = $this->input->post('mandor_id'); 
		$data[3] = $this->input->post('optionsRadiosInline');
		$data[4] = $this->input->post('keterangan');
		$data[5] = $this->input->post('input-akt-id');
		$data[6] = $this->input->post('input-akt-name');		
		$data[7] = $this->input->post('statusaktifitas');
		$data[8] = $this->input->post('blok_id');
		$data[9] = $this->input->post('action');
		$data[10] = $this->input->post('sync');
		$data[11] = $this->input->post('lokasi');
		$data[12] = $this->input->post('tm');
		$data[13] = $this->input->post('bulan_tanam');
		$data[14] = $this->input->post('tahun_tanam');
		$data[15] = $this->tool_model->convertNull($this->input->post('periode_panen'));
		$data[16] = $this->input->post('jenis_pekerjaan');
		$data[17] = $this->input->post('kerani_id');
		if(trim($data[12]) == 'TBM 1'){
      		$data[12] = '-2';
	    }else if(trim($data[12]) == 'TBM 2'){
	        $data[12] = '-1';
	    }else if(trim($data[12]) == 'TBM 3'){
	        $data[12] = '0';
	    }else{
	        $data[12] = $data[12];
	    }
		$dataDetail = array(
			'kode_npk' => $this->input->post('kode_npk'),
			'lastNpk' => $this->input->post('hid_kode_npk')
		);		

		$sql = $this->payroll_model->kemandoranPost($data,$dataDetail);	

		if ($sql){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}		
	
		echo json_encode($output);
	}

	public function delete_kemandoran(){
		$site = $this->input->post('id1');
		$mandor = $this->input->post('id2');
		$cek = $this->payroll_model->mandorDetailBykode($site,$mandor);

		if ($cek){
			$output=array('output'=>'isdetail');
		}else{
			$sql = $this->payroll_model->kemandoranDelete($site,$mandor);
			if ($sql){
				
				$output=array('output'=>'true');
			}else{
				$output=array('output'=>'false');
			}
		}
		echo json_encode($output);
	}

	public  function cetakKemandoran(){
		$this->load->library('fpdf');
		$data['site_id'] = $this->uri->segment(3);
		$data['mandor'] = $this->uri->segment(4);
		$data['statusaktifitas'] = $this->uri->segment(5);
		
		$data['heading'] = $this->laporan_payroll_model->firstLevelKemandoran($data);
		$data['detail'] = $this->laporan_payroll_model->secondLevelKemandoran($data);

		$data['judul'] = 'Master Kemandoran';
		$this->load->view('payroll/kemandoranPdf',$data);
	}

	public function prosesGaji(){
		if($this->session->userdata('logged_in','npk')){
			$batas=10;//items per page	
			$ispage = $this->uri->segment(3);	
			if (empty($_POST['filter'])){
				$filter = strtoupper($this->input->post('filter'));
			}else{
				$filter = strtoupper($this->input->post('filter'));	
			}
			
			$data['search'] = $filter; 
			if($ispage != ""){
				$data['page'] = $ispage;
				$start = ($ispage-1)*$batas;
			}
			else {
				$data['page'] = 1;
				$start = 0;
			}
		
		
			$data['results'] = $this->payroll_model->selectProsesGaji($batas,$start,$filter);
			$data['count'] = $this->payroll_model->selectProsesGaji(null,null,$filter);
			$jmldata = count($data['count']);

			$data['view'] = "payroll/prosesGaji.php";
			$data['sideMenu'] = "menu/menuPayroll.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function formProsesGaji(){
		$data['site'] = $this->accounting_model->fetch_site_data();
		$data['view'] = "payroll/formProsesGaji.php";
		$data['sideMenu'] = "menu/menuPayroll.php";
	
		$this->load->view('mainmenu',$data);
	}


	public function genBAHK(){
		$site = $this->input->post('site'); 
		$date_ba = $this->input->post('date_ba'); 
		$noBAHK = $this->payroll_model->generatorBAHK($site,$date_ba);
		$output=array('noba'=>$noBAHK);

		echo json_encode($output);
	}

	public function getProsesGaji(){
		$lokasi = $this->input->post("lokasi");
		$site_id = $this->input->post("site_id");
		$noBAHK = $this->input->post("noBAHK");
		$tglBA = $this->input->post("tglBA");
		$periodeAwal = $this->input->post("periodeAwal");
		$periodeAkhir = $this->input->post("periodeAkhir");
		$status = $this->input->post("status");
		$cekFlag = $this->payroll_model->cekFlagTransaksi($site_id,$periodeAwal,$periodeAkhir,$lokasi,$status);
		$cekPosting= $this->payroll_model->cekPostingTransaksi($site_id,$periodeAwal,$periodeAkhir,$lokasi,$status);
		$cekApproved= $this->payroll_model->cekApprovedTransaksi($site_id,$periodeAwal,$periodeAkhir,$lokasi,$status);

		if (count($cekFlag) > 0){
			$i=0;
			$msg="";
			foreach ($cekFlag as $row){
				$i++;
				$msg .= "<b>".$i.".</b> kode pt =".$row->kode_pt.", mandor = ".$row->mandor.", tanggal =".$row->tgl_register." , dibuat = ".$row->pembuat.", No trans = ".$row->no_transaksi."<br>";
			}
			$output=array('output'=>'notsave','msg'=>$msg);		
		}else{
			if ($status == '1'){
				$json = $this->payroll_model->getProsesGajiBulanan($site_id,$periodeAwal,$periodeAkhir,$lokasi);
				$output=array('data'=>$json);
			}else if ($status == '2'){
				$i=0;
				$msg="";
				if (count($cekApproved) > 0){
					$i=0;
					$msg="";
					foreach ($cekApproved as $row){
						$i++;
						$msg .= "<b>".$i.".</b> kode pt =".$row->kode_pt.", mandor = ".$row->mandor.", tanggal =".$row->tgl_register." , No trans = ".$row->no_transaksi."<br>";
					}
					$output=array('output'=>'not_approved','msg'=>$msg);	
				// }else if (count($cekPosting) > 0){	
				// 	foreach ($cekPosting as $row){
				// 		$i++;
				// 		$msg .= "<b>".$i.".</b> kode pt =".$row->kode_pt.", mandor = ".$row->mandor.", tanggal =".$row->tgl_register." , dibuat = ".$row->pembuat."<br>";
				// 	}
				// 	$output=array('output'=>'not_posting','msg'=>$msg);	
				// }else{
				}else{
					$json = $this->payroll_model->getProsesGaji($site_id,$periodeAwal,$periodeAkhir,$lokasi);	
					$output=array('data'=>$json);
				}
			}
			
		}
		
		
		echo json_encode($output);
	}


	

	public function postProsesGaji(){
		$lokasi = $this->input->post('lokasi2');
		$site = $this->input->post('site_id');
		$no_ba = $this->input->post('no_ba');
		$tgl_ba = $this->input->post('tgl_ba');
		$periodeAwal = $this->input->post('periodeAwal');
		$periodeAkhir = $this->input->post('periodeAkhir');
		$statusaktifitas = $this->input->post('statusAktifitas');
		$total = $this->input->post('txtTotalGaji');
		$aksi = $this->input->post('aksi');
		$kode_npk1 = $this->input->post('no_npk1');
		$kode_npk2 = $this->input->post('no_npk2');
		$kode_npk3 = $this->input->post('no_npk3');
		$kode_npk4 = $this->input->post('no_npk4');
		$kode_npk5 = $this->input->post('no_npk5');

		$detail['no_npk']     = $this->input->post('no_npk');
		$detail['uang_cuti']  = $this->input->post('uang_cuti');
		$detail['uang_pisah'] = $this->input->post('uang_pisah');
	
		$cekPeriode = $this->payroll_model->cek_periodegaji($lokasi,$site,$periodeAkhir,$statusaktifitas);
		//$cek = $this->payroll_model->gajiheading_bynobastatus($no_ba);
		// cek periode proses
		//if ((count($cek) <= 0)){
			
			if ($cekPeriode){
				$status_ump = true;
				$sql = $this->payroll_model->prosesGajiPost($site,$no_ba,$tgl_ba,$periodeAwal,$periodeAkhir,$statusaktifitas,$total,$lokasi,$status_ump,$kode_npk1,$kode_npk2,$kode_npk3,$kode_npk4,$kode_npk5,$detail);
				if($status_ump){
					if ($sql){
						$output=array('output'=>'true');	
					}else{
						$output=array('output'=>'false');
					}
				}else{
					$output=array('output'=>'set_ump');
				}
				    	
			}else{
				$output=array('output'=>'jump');
			}		
		//}else{
			//$output=array('output'=>'closed');
		//}
		echo json_encode($output);
	}

	public function delete_prosesGaji(){
		$no_ba=$this->input->post('id1');
		$cek = $this->payroll_model->gajiheading_bynobastatus($no_ba);

		if (count($cek) > 0){
			$output=array('output'=>'closed');
		}else{
			$isdetail = $this->payroll_model->get_gaji_detail($no_ba);
			if ($isdetail){
				$output=array('output'=>'isdetail');
	 		}else{
				$sql = $this->payroll_model->deleteHeadingGaji($no_ba);
				if ($sql){
					$output=array('output'=>'true');
				}else{
					$output=array('output'=>'false');
				}
			}
		}
		echo json_encode($output);
	}

	public function cetakProsesGaji(){
		$this->load->library('fpdf');
		$data['export']='pdf';
		$data['no_ba'] = $this->uri->segment(3);
		$data['periodeawal'] = str_replace('-','/',$this->uri->segment(4));
		$data['periodeakhir'] = str_replace('-','/',$this->uri->segment(5));
		$status = $this->uri->segment(6);
		$type = $this->uri->segment(7);
		$data['is_report'] = $this->uri->segment(8);
		$data['is_w'] = $this->input->get('pencarian');
		
		if (!empty($data['is_report'])) {
			$data['is_report'] = '1';
		}else{
			$data['is_report'] = '0';
		}
		
		if ($status == '1'){
			$data['result'] = $this->laporan_payroll_model->prosesGajiCetakBulanan($data['no_ba']);
			if ($data['result'] == false ) {
				$this->load->view('global/laporan/laporan_kosongPDF');
			}else{
				$this->load->view('payroll/gajiBulananPdf',$data);	
			}
			
		}else{
			$data['afdelling'] = $this->laporan_payroll_model->gaji_afdelling($data['no_ba']);
	
			if($type == '1'){
				$data['firstLevel'] = $this->laporan_payroll_model->firstlevelGaji($data['no_ba']);
				if ($data['firstLevel'] == false ) {
					$this->load->view('global/laporan/laporan_kosongPDF');
				}else{
					$this->load->view('payroll/gajipdf_ringkas',$data);
				}
				
			}else if($type == '2'){
				$data['firstLevel'] = $this->laporan_payroll_model->firstlevelGaji($data['no_ba']);
				$data['secondLevel'] = $this->laporan_payroll_model->secondlevelGaji($data['no_ba']);
				if ($data['firstLevel'] == false || $data['secondLevel'] == false) {
					$this->load->view('global/laporan/laporan_kosongPDF');
				}else{
					$this->load->view('payroll/gajiPdf',$data);
				}
				
			}else if($type == '3'){
				$data['firstLevel'] = $this->laporan_payroll_model->firstlevelGaji2($data['no_ba']);
				
				if ($data['firstLevel'] == false ) {
					$this->load->view('global/laporan/laporan_kosongPDF');
				}else{
					$this->load->view('payroll/gajiPdf2_ringkas',$data);
				}
			}else if($type == '4'){
				$data['firstLevel'] = $this->laporan_payroll_model->firstlevelGaji2($data['no_ba']);
				$data['secondLevel'] = $this->laporan_payroll_model->secondlevelGaji2($data['no_ba']);
				if ($data['firstLevel'] == false || $data['secondLevel'] == false ) {
					$this->load->view('global/laporan/laporan_kosongPDF');
				}else{
					$this->load->view('payroll/gajiPdf2',$data);
				}
				
			}   
		}
		
	}

	public function reportBiodata(){
		if($this->session->userdata('logged_in','npk')){
			$data['site'] = $this->accounting_model->fetch_site_data();
			$data['anggota'] = $this->master->master_biodata($data);
			$data['ktp'] = $this->master->biodata_groupby('no_ktp');
			$data['bagian'] = $this->master->master_bagian();
			$data['view'] = "payroll/reportBiodata.php";
			$data['sideMenu'] = "menu/menuPayroll.php";
		
			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function laporanBiodata(){
		$this->load->library('fpdf');
		$type = $this->input->post('aksi');
		$data['site'] = $this->input->post('site_id');
		$data['status_biodata'] = $this->input->post('status_biodata');
		$data['export'] = $this->input->post('export');
		$data['lokasi'] = $this->input->post('lokasi');
		$data['departemen'] = $this->input->post('departemen');
		$data['npk'] = $this->input->post('npk');
		$data['npk_mandor'] = $this->input->post('npk_mandor');
		$data['status_aktif'] = $this->input->post('status_aktif');
		$data['nama'] = $this->tool_model->save($this->input->post('nama'));
		$data['no_ktp'] = $this->input->post('no_ktp');
		$data['status'] = $this->input->post('status');
	
		$data['jk'] = $this->input->post('jk');
		$data['bag'] = $this->input->post('bag');
		$data['tpt_lahir'] = $this->input->post('tpt_lahir');
		$data['status_karyawan'] = $this->input->post('status_karyawan');
		$data['telpon'] = $this->input->post('telpon');
		$data['status_foto'] = $this->input->post('status_foto');

		$data['direktorat'] = $this->input->post('direktorat');
		$data['divisi'] = $this->input->post('divisi');
		$data['dept'] = $this->input->post('dept');
		$data['kode_bagian'] = $this->input->post('kode_bagian');
		$data['bagian'] = $this->input->post('bagian');
		$data['umur_awal'] = $this->input->post('umur_awal');
		$data['umur_akhir'] = $this->input->post('umur_akhir');
		$data['kerja_awal'] = $this->input->post('kerja_awal');
		$data['kerja_akhir'] = $this->input->post('kerja_akhir');

		if (!$type){ // alamat dibuka langsung tanpa filter
			redirect('payroll/reportBiodata');
		}
		if ($type=='1' || $type=='7'){
			$this->_laporan_master_biodata($data,$type);
			return;
		}

		$data['firstLevel'] = $this->laporan_payroll_model->firstLevelBio($data);
		$data['secondLevel'] = $this->laporan_payroll_model->secondLevelBio($data);
		$data['thirdLevel'] = $this->laporan_payroll_model->thirdLevelBio($data);
		$data['detailLevel'] = $this->laporan_payroll_model->detailBio($data);
		$data['allBio'] = $this->laporan_payroll_model->allBio($data);

		$data['field'] = $this->input->post('field');

		if($data['detailLevel'] == false || $data['allBio'] == false) {
			$this->load->view('global/laporan/laporan_kosongPDF');
		} else {
			if ($type=='2'){
				$this->load->view('payroll/laporanbio2',$data);
			}else if ($type=='3'){
				$this->load->view('payroll/laporanbio3',$data);
			}else if ($type=='4'){		
				$this->load->view('payroll/excelbio',$data);
			}else if ($type=='5'){
				$data['pk'] = $this->payroll_model->report_penilaian_karya_karyawan_profile($data);
				$data['peringatan'] = $this->payroll_model->report_peringatan_profile($data);
				$data['mutasi'] = $this->payroll_model->report_mutasi_karyawan($data);
				$data['mutasi2'] = $this->payroll_model->report_mutasi_karyawan_awal($data);

				// print_r($this->payroll_model->report_mutasi_karyawan_awal($data));
				// die();
				$data['training'] = $this->payroll_model->report_training_karyawan($data);
				$this->load->view('payroll/laporanbio4',$data);
			}else if($type=='6'){
				$data['no_npk'] = $data['npk'];
				$data['kode_pt'] =$data['site'];
				$data['result'] = $this->payroll_model->selectBioByMandor($data);
				$data['judul'] = "Data Karyawan";
				$this->load->view('payroll/biodatapdf',$data);
			}
		}
		
	}

	/** Laporan Master Biodata: 1 = PDF, 7 = layar (Review). */
	private function _laporan_master_biodata($data,$type){
		ini_set('memory_limit','512M');
		$login = $this->session->userdata('logged_in');
		$order = $type=='1' ? "a.kode_pt,nullif(trim(b.nama_departemen),'') nulls last,a.nama,a.no_npk" : "a.nama,a.no_npk";

		$view['kolom'] = $this->laporan_payroll_model->kolom_laporan_biodata();
		$view['filter'] = $this->_filter_biodata($data);
		foreach ($data as $k=>$v){
			if ($k != 'nama') $data[$k] = str_replace("'","''",$v); // nama sudah lewat tool_model->save
		}
		$hak = $this->accounting_model->pt_hak();
		$view['result'] = $hak === array() ? array() : $this->laporan_payroll_model->laporan_biodata($data,$hak,$order);
		$view['dicetak_oleh'] = trim($login['nama']);
		$view['pilih_field'] = array_values(array_intersect(array_keys($view['kolom']),(array)$this->input->post('field')));

		if ($type=='1'){
			$this->load->view('payroll/laporanbio',$view);
		}else{
			$this->load->view('payroll/view_master_biodata',$view);
		}
	}

	/** Filter yang dipakai, dalam bentuk label => isi, untuk ditampilkan di kepala laporan. */
	private function _filter_biodata($data){
		$f = array();
		if ($data['site'] != ''){
			$pt = $this->accounting_model->getSiteFullName(str_replace("'","''",$data['site']));
			$f['PT / Site'] = trim($data['site'].' '.($pt ? $pt['nama_pt'] : ''));
		}
		$pilihan = array(
			'status_biodata'=>array('Status biodata',array('KARYAWAN'=>'Karyawan','PETANI'=>'Petani')),
			'lokasi'=>array('Domisili',array('1'=>'HO','2'=>'Site','3'=>'RO')),
			'status_aktif'=>array('Status aktif',array('1'=>'Aktif','2'=>'Keluar')),
			'status'=>array('Status aktifitas',array('1'=>'Tidak','2'=>'Ya')),
			'jk'=>array('Jenis kelamin',array('1'=>'Laki-laki','2'=>'Perempuan')),
			'status_karyawan'=>array('Status karyawan',array('1'=>'Kontrak','2'=>'Tetap','3'=>'KHT','4'=>'KHL','5'=>'Acting')),
			'status_foto'=>array('Foto',array('1'=>'Ada','2'=>'Tidak ada')),
		);
		foreach ($pilihan as $k=>$v){
			if ($data[$k] != '' && isset($v[1][$data[$k]])) $f[$v[0]] = $v[1][$data[$k]];
		}
		$teks = array('departemen'=>'Kode lokasi','direktorat'=>'Kode direktorat','divisi'=>'Kode divisi','dept'=>'Kode departemen',
			'kode_bagian'=>'Kode bagian','bagian'=>'Kode jabatan','bag'=>'Kode jabatan','npk'=>'NPK','npk_mandor'=>'NPK mandor',
			'nama'=>'Nama','no_ktp'=>'No. KTP','tpt_lahir'=>'Tempat lahir','telpon'=>'Telepon');
		foreach ($teks as $k=>$label){
			if (trim($data[$k]) != '') $f[$label] = str_replace("''","'",trim($data[$k]));
		}
		foreach (array('umur'=>'Umur','kerja'=>'Masa kerja') as $k=>$label){
			$awal = (int)$data[$k.'_awal'];
			$akhir = trim($data[$k.'_akhir']) === '' ? 999 : (int)$data[$k.'_akhir'];
			if ($awal > 0 || $akhir < 999) $f[$label] = $awal.' s.d '.$akhir.' tahun';
		}
		return $f;
	}


	//report upah function
	public function report_daftar_upah(){
		if($this->session->userdata('logged_in','npk')){
			$data['view'] = "payroll/report_daftar_upah.php";
			$data['sideMenu'] = "menu/menuPayroll.php";
			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function getSiteList(){
		if($this->session->userdata('logged_in','npk')){
			$data = array();
			$result = $this->accounting_model->fetch_site_popup();	
			$output=array('dataSiteList'=>$result);
			echo json_encode($output);
		}else{
			$this->load->view('index');
		}
	}

	public function get_site_list_aktif(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);	
			$this->accounting_model->model_site_list_aktif();
		}else{
			$this->load->view('index');
		}
	}

	public function getBioMandor(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);	
			$mandor = $this->uri->segment(4);	
			$this->payroll_model->modelBioMandor($site_id,$mandor);
		}else{
			$this->load->view('index');
		}
	}

	public function getActSite(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);	
			$this->payroll_model->modelActSite($site_id);
		}else{
			$this->load->view('index');
		}
	}

	public function getBlockAct(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);
			$act_id = $this->uri->segment(4);
			$act_name = $this->input->post('nama') ? $this->input->post('nama') : '-'; // lewat POST: nama bisa berisi & atau /
			$this->payroll_model->modelBlockAct($site_id,$act_id,$act_name);
		}else{
			$this->load->view('index');
		}
	}

	public function getPekerjaanAct(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);
			$act_id = $this->uri->segment(4);	
			$this->payroll_model->modelPekerjaanAct($site_id,$act_id);
		}else{
			$this->load->view('index');
		}
	}

	public function cetak_report_upah(){
		if (!$this->input->post('aksi')){ // alamat dibuka langsung tanpa filter
			redirect('payroll/report_daftar_upah');
		}
		$this->load->library('fpdf');
		
		$data['export']=$this->input->post('export');
		$data['lokasi'] = $this->input->post('optionDomisili');
		$data['kode_pt'] = $this->input->post('input-site');
		$data['site_id'] = $this->input->post('input-site');
		$data['mandor'] = $this->input->post('input-mandor');
		$data['status'] = $this->input->post('optionsRadioStatus');
		$data['dept'] = $this->input->post('optionsRadioDept');
		$data['npk'] = $this->input->post('input-npk');
		$data['nama'] = $this->tool_model->save($this->input->post('input-nama'));
		$data['gender'] = $this->input->post('optionsRadioKelamin');
		$data['date1'] = $this->input->post('input-date1');
		$data['date2'] = $this->input->post('input-date2');
		$data['kd_act'] = $this->input->post('input-kdAct');
		$data['block'] = $this->input->post('input-block');
		$data['nama_act'] = $this->input->post('input-nameAct');
		$data['user'] = $this->input->post('input-user');
		
		$data['tipe'] = $this->input->post('aksi');

		$data['no_ba'] = $this->input->post('input-bahk-id');
		$data['periodeawal'] = $data['date1'];
		$data['periodeakhir'] = $data['date2'];
		foreach ($data as $k=>$v){
			if ($k != 'nama') $data[$k] = str_replace("'","''",$v); // nama sudah lewat tool_model->save
		}
		
		// rekap (1, 30), rincian harian (2, 3, 4) dan rekap per BAHK (13, 31); 30 & 31 tampil di layar
		if (in_array($data['tipe'],array('1','2','3','4','13','30','31'))){
			$this->_laporan_upah($data);
			return;
		}
		
		if (in_array($data['tipe'],array('5','8','9','10','11','12','14','20','21'))){
			$this->_cetakan_upah($data);
			return;
		}

		// tersisa data mentah ke Excel (6)
		$pesan = $data['tipe'] == '6' ? $this->_cek_filter_upah($data,false) : 'Jenis laporan tidak dikenal.';
		$bulanan = $data['status'] == '1';
		$hasil = false;
		if ($pesan == '') $hasil = $bulanan ? $this->laporan_payroll_model->report_upah_rekap($data) : $this->laporan_payroll_model->report_upah_detail($data);
		if ($hasil == false){
			$login = $this->session->userdata('logged_in');
			$this->load->view('payroll/laporan/upah_layar',array('pesan'=>$pesan,'status'=>$data['status'],'baris'=>array(),'dari_bahk'=>false,'judul'=>'Daftar Upah','nama_pt'=>'',
				'tanggal'=>'','filter'=>$this->_filter_upah($data,false,false),'kolom'=>$this->laporan_payroll_model->kolom_upah($data['status']),'dicetak_oleh'=>trim($login['nama'])));
			return;
		}
		ini_set('memory_limit','1024M');
		set_time_limit(300);
		$this->load->library('excel');
		while (ob_get_level() > 0) ob_end_clean(); // keluaran sebelum berkas (BOM) membuat Excel menolak membukanya
		$data['excel'] = $hasil;
		$this->load->view($bulanan ? 'payroll/laporan/laporan_excelBulanan' : 'payroll/laporan/laporan_detail_aktivitasEXCEL',$data);
	}

	/** Alasan laporan tidak bisa dibuat, atau '' bila filternya lengkap dan PT-nya boleh dibuka. */
	private function _cek_filter_upah($data,$perlu_bahk){
		$tgl_ok = true;
		foreach (array($data['date1'],$data['date2']) as $t){
			$tgl_ok = $tgl_ok && preg_match('#^\d{2}/\d{2}/\d{4}$#',$t) && checkdate(substr($t,3,2),substr($t,0,2),substr($t,6));
		}
		$hak = $this->accounting_model->pt_hak();
		if ($data['kode_pt'] == '') return 'Pilih PT / SITE terlebih dahulu.';
		if ($hak !== null && !in_array(trim($data['kode_pt']),$hak)) return 'Anda tidak memiliki hak akses ke PT / SITE ini.';
		if (!$tgl_ok) return 'Isi periode awal dan akhir dengan benar (hh/bb/tttt).';
		if ($perlu_bahk && trim($data['no_ba']) == '') return 'Pilih Nomor BAHK terlebih dahulu.';
		if ($perlu_bahk && !$this->laporan_payroll_model->ada_bahk($data['no_ba'],$data['kode_pt'])) return 'Nomor BAHK tidak ditemukan di PT / SITE ini.';
		return '';
	}

	/** Slip (5, 20, 21), pecahan uang (12), rekap per mandor (14) dan aktivitas per BAHK (8-11). */
	private function _cetakan_upah($data){
		ini_set('memory_limit','1024M');
		set_time_limit(300);
		$tipe = $data['tipe'];
		$judul = array('5'=>'Slip Gaji','20'=>'Slip Tunjangan & Potongan Lain','21'=>'Slip Bonus / THR','12'=>'Pecahan Uang','14'=>'Rekap Daftar Upah per Mandor',
			'8'=>'Rekap Berita Acara Hasil Kerja','9'=>'Rincian Berita Acara Hasil Kerja','10'=>'Rekap Hasil Kerja s.d Bulan Ini','11'=>'Rincian Hasil Kerja s.d Bulan Ini');
		$slip = in_array($tipe,array('5','20','21'));
		$per_bahk = in_array($tipe,array('8','9','10','11','14'));
		$login = $this->session->userdata('logged_in');

		$v = array('judul'=>$judul[$tipe],'status'=>$data['status'],'dicetak_oleh'=>trim($login['nama']),'dari_bahk'=>$per_bahk,'baris'=>array(),'kolom'=>array());
		$v['tanggal'] = $data['date1'].' s.d '.$data['date2'];
		$v['filter'] = $this->_filter_upah($data,false,$per_bahk);
		$v['nama_pt'] = isset($v['filter']['PT / Site']) ? $v['filter']['PT / Site'] : '';
		$v['pesan'] = $this->_cek_filter_upah($data,$per_bahk);
		if ($v['pesan'] == ''){
			if ($tipe == '5') $v['baris'] = $this->laporan_payroll_model->getSlipGaji($data);
			if ($tipe == '20') $v['baris'] = $this->laporan_payroll_model->getSlipPotongan($data);
			if ($tipe == '21') $v['baris'] = $this->laporan_payroll_model->get_slip_bonus($data);
			if ($tipe == '12' || $tipe == '14'){
				$v['kolom'] = $this->laporan_payroll_model->kolom_upah($data['status']);
				$v['baris'] = $this->laporan_payroll_model->baris_upah($data,$per_bahk);
			}
			if ($per_bahk && $tipe != '14'){
				list($v['kolom'],$v['baris']) = $this->laporan_payroll_model->aktivitas_bahk($data['no_ba'],$tipe);
				$v['rinci'] = $tipe == '9' || $tipe == '11';
			}
			if (count($v['baris']) == 0 && $tipe == '20') $v['pesan'] = 'Tidak ada karyawan dengan tunjangan / potongan lain pada periode ini.';
			if (count($v['baris']) == 0 && $tipe == '21') $v['pesan'] = 'Tidak ada bonus / THR pada tanggal ini.';
			if (count($v['baris']) == 0 && $tipe == '5'){
				$periode = $this->laporan_payroll_model->periode_gaji($data['kode_pt']);
				$v['pesan'] = 'Slip tidak ditemukan. '.(count($periode)
					? 'Periode harus sama dengan periode gaji. Periode terakhir PT ini: '.implode('; ',$periode).'.' : 'PT / SITE ini belum punya data gaji.');
			}
		}
		if (count($v['baris']) == 0){
			$v['kolom'] = $this->laporan_payroll_model->kolom_upah($data['status']);
			$this->load->view('payroll/laporan/upah_layar',$v);
			return;
		}
		if ($tipe == '14'){ // satu baris per mandor
			$mandor = array();
			foreach ($v['baris'] as $b){
				$k = $b['mandor'];
				if (!isset($mandor[$k])) $mandor[$k] = array('kode_pt'=>$b['kode_pt'],'mandor'=>$b['mandor'],'nama_mandor'=>$b['nama_mandor'],'orang'=>0) + array_fill_keys(array_keys($v['kolom']),0.0);
				$mandor[$k]['orang']++;
				foreach ($v['kolom'] as $n=>$d) $mandor[$k][$n] += $b[$n];
			}
			$v['baris'] = array_values($mandor);
		}
		if ($data['export'] == 'excel' && $per_bahk){
			$this->load->library('xlsx_sederhana');
			$this->load->view($tipe == '14' ? 'payroll/laporan/upah_excel' : 'payroll/laporan/bahk_aktivitas_excel',$v + array('rincian'=>false,'per_mandor'=>true));
			return;
		}
		require_once APPPATH.'libraries/pdf_laporan.php';
		$this->load->view('payroll/laporan/'.($slip ? 'upah_slip_pdf' : ($tipe == '12' ? 'upah_pecahan_pdf' : ($tipe == '14' ? 'upah_mandor_pdf' : 'bahk_aktivitas_pdf'))),$v);
	}

	/** Daftar Upah: rekap dan rincian, ke layar, PDF atau Excel. */
	private function _laporan_upah($data){
		ini_set('memory_limit','1024M');
		set_time_limit(300);
		$tipe = $data['tipe'];
		$rincian = in_array($tipe,array('2','3','4'));
		$dari_bahk = in_array($tipe,array('13','31'));
		$login = $this->session->userdata('logged_in');

		$v = array('status'=>$data['status'],'dicetak_oleh'=>trim($login['nama']),'dari_bahk'=>$dari_bahk,'baris'=>array(),'pesan'=>'');
		$v['tanggal'] = $data['date1'].' s.d '.$data['date2'];
		$v['filter'] = $this->_filter_upah($data,$rincian,$dari_bahk);

		$v['pesan'] = $this->_cek_filter_upah($data,$dari_bahk);
		if ($v['pesan'] != ''){
			// filter belum lengkap
		}else if ($rincian && $data['status'] == '1' && $tipe != '4'){
			$v['pesan'] = 'Rincian harian hanya tersedia untuk jenis upah Aktivitas.';
		}else if ($rincian){
			$judul = array('2'=>'Rincian Aktivitas Karyawan (KHL)','3'=>'Rincian Aktivitas Karyawan (KHT)','4'=>'Rincian Aktivitas Karyawan');
			$v['judul'] = $judul[$tipe];
			$data['status'] = $v['status'] = '2';
			$status_karyawan = array('2'=>'4','3'=>'3','4'=>'');
			$data['status_karyawan'] = $status_karyawan[$tipe];
			$v['baris'] = $this->laporan_payroll_model->baris_upah_detail($data);
		}else{
			$v['judul'] = 'Rekap Daftar Upah Kemandoran';
			$v['baris'] = $this->laporan_payroll_model->baris_upah($data,$dari_bahk);
		}

		$v['kolom'] = $this->laporan_payroll_model->kolom_upah($v['status']);
		$v['nama_pt'] = isset($v['filter']['PT / Site']) ? $v['filter']['PT / Site'] : '';
		if (count($v['baris']) == 0 || $tipe == '30' || $tipe == '31'){
			$this->load->view('payroll/laporan/upah_layar',$v);
		}else if ($data['export'] == 'excel'){
			$this->load->library('xlsx_sederhana');
			$this->load->view('payroll/laporan/upah_excel',$v + array('rincian'=>$rincian));
		}else{
			require_once APPPATH.'libraries/pdf_laporan.php';
			$this->load->view($rincian ? 'payroll/laporan/upah_rincian_pdf' : 'payroll/laporan/upah_rekap_pdf',$v);
		}
	}

	/** Filter Daftar Upah yang dipakai, label => isi, untuk kepala laporan. */
	private function _filter_upah($data,$rincian,$dari_bahk){
		$f = array();
		$teks = function($s){ return str_replace("''","'",trim($s)); };
		if ($data['kode_pt'] != ''){
			$pt = $this->accounting_model->getSiteFullName($data['kode_pt']);
			$f['PT / Site'] = trim($teks($data['kode_pt']).' '.($pt ? $pt['nama_pt'] : ''));
		}
		$f['Periode'] = $teks($data['date1']).' s.d '.$teks($data['date2']);
		if ($dari_bahk){ // laporan per BAHK hanya memakai PT, periode dan nomor BAHK
			$f['No. BAHK'] = $teks($data['no_ba']);
			return $f;
		}
		$f['Domisili'] = $data['lokasi'] == '1' ? 'HO' : 'Site';
		if (!$rincian) $f['Jenis upah'] = $data['status'] == '1' ? 'Bulanan' : 'Aktivitas';
		$dept = array('1'=>'Tanaman','2'=>'Teknik','3'=>'Umum','4'=>'Pabrik','5'=>'CSR','6'=>'GIS','7'=>'SPI');
		if (isset($dept[$data['dept']])) $f['Departemen'] = $dept[$data['dept']];
		if ($data['gender'] == '1') $f['Jenis kelamin'] = 'Laki-laki';
		if ($data['gender'] == '2') $f['Jenis kelamin'] = 'Perempuan';
		$isian = array('mandor'=>'NPK mandor','npk'=>'NPK','nama'=>'Nama','user'=>'User posting');
		if ($data['status'] != '1') $isian += array('kd_act'=>'Kode aktivitas','block'=>'Blok','nama_act'=>'Aktivitas');
		foreach ($isian as $k=>$label){
			if ($teks($data[$k]) != '') $f[$label] = $teks($data[$k]);
		}
		return $f;
	}

	//on change function
	public function getChangeMandor(){
		if($this->session->userdata('logged_in','npk')){
			$mandor = $this->uri->segment(3);	
			$this->payroll_model->modelChangeMandor($mandor);
		}else{
			$this->load->view('index');
		}
	}

	public function getChangeBioMandor(){
		if($this->session->userdata('logged_in','npk')){
			$tipe = $this->uri->segment(3);
			$param = $this->uri->segment(4);		
			$this->payroll_model->modelChangeBioMandor($tipe,$param);
		}else{
			$this->load->view('index');
		}
	}

	

	public function checkTglAkhirTransAktivitas(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);
			$this->payroll_model->qCheckTglAkhirTransAktivitas($site_id);
		}else{
			$this->load->view('index');
		}
	}

	public function checkAktivitasDetail(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);
			$mandor_id = $this->uri->segment(4);
			$d = $this->uri->segment(5);	
			$this->payroll_model->qCheckAktivitasDetail($site_id,$mandor_id,$d);
		}else{
			$this->load->view('index');
		}
	}

	public function checkAktivitasDetailBulanan(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);
			$mandor_id = $this->uri->segment(4);
			$d = $this->uri->segment(5);	
			$this->payroll_model->qCheckAktivitasDetailBulanan($site_id,$mandor_id,$d);
		}else{
			$this->load->view('index');
		}
	}

	public function checkFlagAndClosing(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);
			$mandor_id = $this->uri->segment(4);
			$d = $this->uri->segment(5);	
			$this->payroll_model->getFlagAndClosing($site_id,$mandor_id,$d);
		}else{
			$this->load->view('index');
		}
	}

	public function postProsesDeleteTransaksi(){
		$dataAktivitas = array();
		$dataAktivitas = $this->input->post('post-form');
		$result = $this->payroll_model->modelPostDeleteTransaksi($dataAktivitas);		
		if (count($result) > 0 ){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	// public function insert_detail_aktivitas_bulk(){
	// 	$data = array();
	// 	$data = $this->input->post('post-form');
	// 	$result = $this->payroll_model->model_insert_detail_aktivitas_bulk($data);		
	// 	if (count($result) > 0 ){
	// 		$output=array('output'=>'true');	
	// 	}else{
	// 		$output=array('output'=>'false');
	// 	}
	// 	echo json_encode($output);
	// }

	public function proses_aktivitas(){
		$method = $this->input->post('method');
		$param['kode_pt'] = $this->input->post('input-site-id');
		$param['dept'] = $this->input->post('input-bagian-id');
		$param['dept_name'] = $this->input->post('input-bagian-name');
		$param['kode'] = $this->input->post('kode_activity');
		$param['last_data'] = $this->input->post('last-data');
		$param['ket'] = $this->input->post('nama_pekerjaan');
		$param['nilai'] = $this->input->post('nilai_hk');


		$status="";

		if ($method == 'insert:all') {
			$result = $this->payroll_model->model_proses_aktivitas($param);
		}else if($method == 'insert:row'){
			$result = $this->payroll_model->model_insert_aktivitas($param,$status);
		}else if($method == 'update'){
			$result = $this->payroll_model->model_update_aktivitas($param,$status);
		}else if($method == 'delete'){
			$result = $this->payroll_model->model_delete_aktivitas($param,$status);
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

	public function editFormGaji(){
		$noba = $this->uri->segment(3);
		$no_ba = str_replace('_','/',$noba);
		$data['site'] = $this->accounting_model->fetch_site_data();
		$heading = $this->payroll_model->gajiheading_bynoba($no_ba);
		foreach ($heading as $row){
				$data['kode_pt'] = $row->kode_pt;
				$data['nama_pt'] = $row->nama_pt;
				$data['no_ba'] = $row->no_ba;
				$data['tgl_ba'] = $row->tgl_ba;
				$data['periode_awal'] = $row->periode_awal;
				$data['periode_akhir'] = $row->periode_akhir;
				$data['total'] = round($row->total,2);
				$data['status_gaji'] = $row->status_gaji;
				$data['flag'] = $row->flag;
				$data['lokasi'] = $row->lokasi;
				$data['no_npk1'] = $row->kode_npk1;
				$data['no_npk2'] = $row->kode_npk2;
				$data['no_npk3'] = $row->kode_npk3;
				$data['no_npk4'] = $row->kode_npk4;
				$data['no_npk5'] = $row->kode_npk5;
				$data['nama_npk1'] = $row->nama_npk1;
				$data['nama_npk2'] = $row->nama_npk2;
				$data['nama_npk3'] = $row->nama_npk3;
				$data['nama_npk4'] = $row->nama_npk4;
				$data['nama_npk5'] = $row->nama_npk5;
	
			}
		$data['detail'] = $this->payroll_model->gajidetail_bynoba($no_ba);
		$data['detail_bulanan'] = $this->payroll_model->gajidetailbulanan_bynoba($no_ba);
		$data['view'] = "payroll/formProsesGaji.php";
		$data['sideMenu'] = "menu/menuPayroll.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function tutup_buku(){
		$kode_pt = $this->input->post('site');
		$lokasi = $this->input->post('lokasi');
		$status_gaji = $this->input->post('status_gaji');
		$tgl_ba = $this->input->post('tgl_ba');
		$periode_awal = $this->input->post('periodeAwal');
		$periode_akhir = $this->input->post('periodeAkhir');
		$no_ba = $this->input->post('no_ba');

		$cekFlag = $this->payroll_model->cekFlagTransaksi($kode_pt,$periode_awal,$periode_akhir,$lokasi,$status_gaji);
		if (count($cekFlag) > 0){
			$output=array('output'=>'notsave');
		}else{
			$cek = $this->payroll_model->cekGajiHead($kode_pt,$periode_awal,$periode_akhir,$lokasi,$status_gaji);
			if (count($cek) > 0){
				// $qry = $this->payroll_model->cekMasterClosing($kode_pt,$periode_awal,$periode_akhir);
				// if ($qry <= 0){
					$status= '';
					$sql = $this->payroll_model->tutupBukuPost($kode_pt,$periode_awal,$periode_akhir,$no_ba,$lokasi,$status_gaji,$status);
	
					if($status =='not_approved'){
						$output=array('output'=>'not_approved');
					}else{
						if ($sql){
							$output=array('output'=>'true');
						}else{
							$output=array('output'=>'false');
						}			
						}
								
				// }else{
				// 	$output=array('output'=>'duplicate');
				// }
			}else{	
				$output=array('output'=>'empty');
			}
		}	
		echo json_encode($output);
	}

	public function deleteMandorBaris(){
		$npk = $this->input->post('id1');
		$sql = $this->payroll_model->mandorbarisDelete($npk);
		if ($sql){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		
	
		echo json_encode($output);
	}

	public function deleteMandorBarisSeluruh(){
		$data['npk_mandor'] = $this->input->post('id1');
		$dataNpk = $this->payroll_model->get_list_kemandoran_detail($data);
		$sql=true;
		foreach ($dataNpk as $row){
			$npk = $row->no_npk;
			$sql = $this->payroll_model->mandorbarisDelete($npk);
		}	
		
		if ($sql){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		
	
		echo json_encode($output);
	}



	public function tutupTransaksi(){
		if($this->session->userdata('logged_in','npk')){
			$data['site'] = $this->accounting_model->fetch_site_data();
			$data['view'] = "payroll/tutupTransaksi.php";
			$data['sideMenu'] = "menu/menuPayroll.php";
			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function getgajiHead(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);	
			
			$data = $this->payroll_model->gajiheading_bykodept($site_id);
			$output=array('dataJson'=>$data);
			echo json_encode($output);
		}else{
			$this->load->view('index');
		}
	}

	public function update_flag_kemandoran(){
		$npk_mandor = $this->input->post('id1');
		$result = $this->payroll_model->update_kemandoran_flag($npk_mandor);
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	public function backup(){
		$data['site'] = $this->accounting_model->fetch_site_data();
		$data['view'] = "payroll/formBackup.php";
		$data['sideMenu'] = "menu/menuPayroll.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function backup_proses(){
		$data['site'] = $this->input->post('site');
		$data['modul'] = $this->input->post('modul');
		$data['periode1'] = $this->input->post('periodeAwal');
		$data['periode2'] = $this->input->post('periodeAkhir');	
		$sql = $this->tool_model->backup_payroll($data);
		if ($sql){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
			$this->master->log('Backup Payroll');
		}	
		echo json_encode($output);	
	}

	public function restore(){
		$data['view'] = "payroll/formrestore.php";
		$data['sideMenu'] = "menu/menuPayroll.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function get_list_ba(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);
			$this->payroll_model->model_list_ba($site_id,$approved='',$posting='');
		}else{
			$this->load->view('index');
		}
	}

	public function get_list_ba_open(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);
			$approved  ='true';
			$this->payroll_model->model_list_ba($site_id,$approved,$posting='true');
		}else{
			$this->load->view('index');
		}
	}

	public function update_flag_prosesgaji(){
		$no_bahk = $this->input->post('id1');
		$periodeAwal= $this->input->post('id2');
		$periodeAkhir= $this->input->post('id3');
		$statusaktifitas= $this->input->post('id4');
		$lokasi= $this->input->post('id5');
		$cek = $this->payroll_model->gajiheading_bynobastatus($no_bahk);

		$cek_approval = $this->tool_model->cek_approval($no_bahk);
		if($cek_approval){
			if (count($cek) <= 0){
				$result = $this->payroll_model->update_prosesgaji_flag($no_bahk,$periodeAwal,$periodeAkhir,$statusaktifitas,$lokasi);
				if ($result){
					$output=array('output'=>'true');	
				}else{
					$output=array('output'=>'false');
				}
			}else{
				$output=array('output'=>'closed');
			}

		}else{
			$output=array('output'=>'approved');
		}

		

		echo json_encode($output);
	}

	public function deleteGajiBarisSeluruh(){
		$no_ba = $this->input->post('id1');
		$periodeAwal = $this->input->post('id2');
		$periodeAkhir = $this->input->post('id3');
		$statusaktifitas = $this->input->post('id4');
		$sql = $this->payroll_model->deleteDetailGaji($no_ba,$periodeAwal,$periodeAkhir,$statusaktifitas);
		
		if ($sql){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}		
	
		echo json_encode($output);
	}

	public function free_mandor(){
		$data['site'] = $this->input->post('kode_pt');
		$data['lokasi'] = $this->input->post('lokasi');
		$sql = $this->master->freeMandor($data);
		$output=array('data'=>$sql );
		echo json_encode($output);
			
	}

	public function list_kerani(){
		$kode_pt = trim($this->input->post('kode_pt'));
		$data = array();
		$hak_pt = array_map(function($pt){ return trim($pt," '"); }, (array)$this->session->userdata['session_hak_pt']);
		if ($kode_pt != '' && ($this->session->userdata['session_hak']['is_admin'] == 't' || in_array($kode_pt,$hak_pt))){
			$data = $this->payroll_model->kerani_search($kode_pt,(string)$this->input->post('q'));
		}
		echo json_encode(array('data'=>$data));
	}

	public function free_anggota(){
		$data['site'] = $this->input->post('kode_pt');
		$data['status_gaji'] = $this->input->post('status_gaji');
		$data['lokasi'] = $this->input->post('lokasi');
		$sql = $this->master->freeAnggota($data);
		$output=array('data'=>$sql );
		echo json_encode($output);
	}

	public function list_bio(){
		$data['kode_pt']=$this->uri->segment(3);
		$data = $this->payroll_model->get_list_bio($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function master_biodata(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->master->master_biodata($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function list_biodata(){
		$data['kode_pt'] = $this->input->post('k_pt');
		$data = $this->payroll_model->get_list_bio($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	//pragma mark buka transaksi
	public function utility_buka_trans(){
		$data['view'] = "payroll/utility_buka_trans.php";
		$data['sideMenu'] = "menu/menuPayroll.php";
		$this->load->view('mainmenu',$data);
	}

	public function get_user_list(){
		$data = $this->user->read_all_user_information();
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_trans_open(){
		if($this->session->userdata('logged_in','npk')){
			$data['site_id'] = $this->uri->segment(3);
			$data['mandor_id'] = $this->uri->segment(4);
			$data['tgl_register'] = $this->uri->segment(5);
			$data['id_posting'] = $this->uri->segment(6);
			$data = $this->payroll_model->model_trans_open($data);
			$output=array('data'=>$data);
			echo json_encode($output);
		}else{
			$this->load->view('index');
		}
	}

	public function edit_trans_open(){
		$data = array();
		$data = $this->input->post('post-form');
		$result = $this->payroll_model->model_edit_trans_open($data);		
		if (count($result) > 0 ){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}
	public function load_gaji_detail(){
		$no_ba = $this->input->post('no_ba');
		$data = $this->payroll_model->gajidetail_bynoba_pp($no_ba);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function pengajuan_perjadin(){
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
			$data['tgl_posting_pengajuan']='true';
			$data['open']='true';
			$data['results'] = $this->payroll_model->list_perjadin($data,$batas,$start,$filter);
			$data['count'] = $this->payroll_model->list_perjadin($data,null,null,$filter);
			$jmldata = count($data['count']);

			$data['view'] = "payroll/perjadin.php";
			$data['sideMenu'] = "menu/menuPayroll.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function form_perjadin(){
		if($this->session->userdata('logged_in','npk')){
			$data['view'] = "payroll/form_perjadin.php";
			$data['sideMenu'] = "menu/menuPayroll.php";
			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}
	public function get_last_perjadin(){
		$data['kode_pt'] = $this->uri->segment(3);
		$data = $this->payroll_model->model_last_perjadin($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	public function list_kodedl(){
		$data['npknya'] = $this->input->post('npknya');
		$data = $this->payroll_model->kode_perjadin($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	public function list_keterangan_perjadin(){
		$data['kode'] = $this->input->post('kode_item');	
		$data = $this->payroll_model->keterangan_perjadin($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	public function list_satuan_perjadin(){
		$data = $this->payroll_model->satuan_perjadin();
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function perjadin_post(){

		$data['kode_pt']=$this->input->post('site-id');
		$data['optionStatus']=$this->input->post('optionStatus');
		$data['no_dl']=$this->input->post('dl_id');
		$data['tanggal']=$this->input->post('tanggal');
		$data['tgl_mulai']=$this->input->post('tgl_mulai');
		$data['tgl_akhir']=$this->input->post('tgl_akhir');
		$data['hari_kalender']=$this->input->post('hari_kalender');
		$data['npk_karyawan']=$this->input->post('no_npk');
		$data['npk_atasan']=$this->input->post('npk_atasan');
		$data['total_plan']=$this->tool_model->getAmount($this->input->post('tplan'));
		$data['total_real']=$this->tool_model->getAmount($this->input->post('treal'));
		$data['total_sisa']=$this->tool_model->getAmount($this->input->post('total_sisa'));
		$data['tujuan']=$this->input->post('tujuan');


		$data['kode_npk1']=$this->input->post('no_npk1');

		
		$data['hasil']=$this->input->post('hasil');
		$data['input-terbilang-id']=$this->input->post('input-terbilang-id');

		$data['sync'] = $this->input->post('sync');

		$dataDetail = array(
			'kodedl' => $this->input->post('kodedl'),
			'hid_kodedl'=> $this->input->post('hid_kodedl'),
			'item_perjadin'=> $this->input->post('item_perjadin'),
			'hid_item_perjadin'=> $this->input->post('hid_item_perjadin'),
			'qty_plan'=> $this->input->post('qty_plan'),
			'qty_real'=> $this->input->post('qty_real'),
			'satuan'=> $this->input->post('satuan'),
			'harga_plan'=> $this->input->post('harga_plan'),
			'harga_real'=> $this->input->post('harga_real'),
			'total_plan'=> $this->input->post('total_plan'),
			'total_real'=> $this->input->post('total_real'),
			'kode_pt'=> $this->input->post('kode_pt_dt'),
			'hc'=> $this->input->post('hc'),
		);	
		$cek_approval = $this->tool_model->cek_approval($data['no_dl']);
		if($cek_approval){
		 	$sql = $this->payroll_model->insert_perjadin($data,$dataDetail);	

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

	public function update_flag_perjadin(){
		$no_dl = $this->input->post('id1');
		$cek_approval = $this->tool_model->cek_approval($no_dl);
		if($cek_approval){
			$result = $this->payroll_model->update_perjadin_flag($no_dl);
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
	public function detail_perjadin(){
		$datax['no_dl'] = str_replace('_','/',$this->uri->segment(4));
		$data['type'] = $this->uri->segment(3);
		if($this->session->userdata('logged_in','npk')){			
			$ppHd = $this->payroll_model->list_perjadin($datax);
			foreach ($ppHd as $ppH){
				$data['kode_pt'] = $ppH->kode_pt;
				$data['flag'] = $ppH->flag;
				$data['no_dl'] =  $ppH->no_dl;
				$data['tanggal']   =  $ppH->tgl_transaksi;
				$data['tgl_mulai'] =  $ppH->tgl_awal;
				$data['tgl_akhir']   =  $ppH->tgl_akhir;
				$data['no_npk'] =  $ppH->no_npk;
				$data['npk_atasan'] =  $ppH->npk_atasan;
				$data['nama_karyawan'] =  $ppH->nama_karyawan;
				$data['nama_atasan'] =  $ppH->nama_atasan;
				$data['tujuan']  =  $ppH->ket_tujuan;
				$data['hasil'] =  $ppH->ket_hasil;
				$data['total_plan'] =  $ppH->total_plan;
				$data['total_real'] =  $ppH->total_real;
				$data['total_sisa'] =  $ppH->total_sisa;
				$data['npk_periksa'] =  $ppH->kode_npk1;
				$data['nama_periksa'] =  $ppH->nama_1;
				
				

				$data['terbilang'] = ucwords($this->tool_model->to_text($ppH->total_sisa));
			}

			$data['detail'] = $this->payroll_model->get_perjadin_detail($datax);
			if ($data['detail']){
				$data['countDetail'] =count($data['detail'] );	
			}
			if ($data['type'] == '1'){
				$data['view'] = "payroll/form_perjadin.php";
			}else{
				$data['view'] = "payroll/form_deklarasi_perjadin.php";
			}
	
			$data['sideMenu'] = "menu/menuPayroll.php";

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}
	public function perjadin_delete_detail(){
	    $data['kode_kelompok'] = $this->input->post('id1');
	    $data['item'] = $this->input->post('id2');
	    $data['total_plan'] = $this->tool_model->getAmount($this->input->post('id3'));
	    $data['total_real'] = $this->tool_model->getAmount($this->input->post('id4'));
	    $data['no_dl'] = $this->input->post('id_heading');
	    
	    $result = $this->payroll_model->delete_detail_perjadin($data);


	    if ($result){
	      $output=array('output'=>'true');  
	    }else{
	      $output=array('output'=>'false');

	    }
	    echo json_encode($output);
	  }
	  public function delete_perjadin(){
		$data['no_dl'] = $this->input->post('id1');
		$cek = $this->payroll_model->get_perjadin_detail($data);

		if ($cek){
			$output=array('output'=>'isdetail');
		}else{
			$sql = $this->payroll_model->perjadinDelete($data);
			if ($sql){
				
				$output=array('output'=>'true');
			}else{
				$output=array('output'=>'false');
			}
		}
		echo json_encode($output);
	}
	public function cetak_perjadin(){
		$this->load->library('fpdf');
		
		$data['type'] = $this->uri->segment(4);
		if($data['type']=='1'){
			$data['no_dl'] = str_replace('_','/',$this->uri->segment(3));
		}else{
			$data['no_deklarasi'] = str_replace('_','/',$this->uri->segment(3));
		}
		$data['is_w'] = $this->input->get('pencarian');
		$data['firstlevel'] = $this->laporan_payroll_model->firstLevelPerjadin($data);
		$data['secondlevel'] = $this->laporan_payroll_model->secondLevelPerjadin($data);
		$data['thirdlevel'] = $this->laporan_payroll_model->thirdLevelPerjadin($data);
		if ($data['type'] == '1'){
			$this->load->view('payroll/laporan/pay_trans3',$data);
		}else{
			$this->load->view('payroll/laporan/pay_trans3.2.php',$data);
		}
		
	}


	/*pragma mark no sk*/
	public function last_sk(){
		$param['kode_pt'] = $this->input->post('kode_pt');
		$param['bulan'] = $this->input->post('bulan');
		$param['tahun'] = $this->input->post('tahun');
		$data = $this->payroll_model->last_sk($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	/*pragma mark mutasi karyawan*/
	public function trans_mutasi_karyawan(){
		$data['view'] = "payroll/trans_mutasi_karyawan.php";
		$data['sideMenu'] = "menu/menuPayroll.php";

		$this->load->view('mainmenu',$data);
	}

	public function report_mutasi_karyawan(){
		$data['view'] = "payroll/report_mutasi_karyawan.php";
		$data['sideMenu'] = "menu/menuPayroll.php";

		$this->load->view('mainmenu',$data);
	}

	public function detail_mutasi_karyawan(){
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


		$jmldata=$this->payroll_model->record_count_mutasi_karyawan($filter);
		$data['results'] = $this->payroll_model->fetch_data_mutasi_karyawan($batas,$start,$filter);

		$data['view'] = "payroll/detail_mutasi_karyawan.php";
		$data['sideMenu'] = "menu/menuPayroll.php";
		$data['jmlhalaman']=ceil($jmldata/$batas);

		$this->load->view('mainmenu',$data); 	
	}

	public function list_mutasi(){
		$param['kode_pt'] = $this->input->post('kode_pt');
		$param['kode_jenis'] = $this->input->post('kode_jenis');
		$data = $this->payroll_model->list_mutasi($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function list_bagian(){
		$data = $this->payroll_model->list_bagian();
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function detail_biodata(){
		$param['kode_npk'] = $this->input->post('kode_npk');
		$data = $this->payroll_model->detail_biodata($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_mutasi_karyawan(){
		$method = $this->input->post('method');
		$data['kode_jenis'] = $this->input->post('kode_jenis');
		$data['pt_asal'] = $this->input->post('kode_pt');
		$data['kode_npk'] = $this->input->post('kode_npk');
		$data['kode_fnpk'] = $this->input->post('kode_fnpk');
		$data['kode_sk'] = $this->input->post('kode_sk');
		$data['kode_jabatan'] = '1';
		$data['tgl_pengangkatan'] = $this->input->post('tgl_pengangkatan');
		$data['tgl_promosi'] = $this->input->post('tgl_promosi');
		$data['kode_bulan'] = $this->input->post('kode_bulan');
		$data['kode_perpanjangan'] = $this->input->post('kode_perpanjangan');
		$data['kode_status'] = $this->input->post('kode_status');
		$data['kode_golongan'] = $this->input->post('kode_kelompok5');
		$data['nama_golongan'] = $this->input->post('kode_kelompok5');
		$data['optionPromosi'] = $this->input->post('optionPromosi');
		$data['optionLokasi'] = $this->input->post('optionLokasi');
		$data['tgl_transaksi'] = $this->input->post('tgl_transaksi');
		$data['tgl_sk'] = $this->input->post('tgl_sk');
		$data['kode_pt'] = $this->input->post('kode_pt2');
		$data['kode_direktorat'] = $this->input->post('kode_kelompok1');
		$data['kode_divisi'] = $this->input->post('kode_kelompok2');
		$data['kode_dept'] = $this->input->post('kode_kelompok3');
		$data['kode_bag'] = $this->input->post('kode_kelompok4');
		$data['nama_jabatan'] = $this->input->post('kode_kelompok6');
		$data['npk_approval'] = $this->input->post('npk_approval');
		$data['tgl_berlaku'] = $this->input->post('tgl_berlaku');
		$data['jumlah_bulan'] = $this->input->post('jumlah_bulan');
		$data['approval_basah'] = $this->input->post('approval_basah');
		$data['npk_hrd'] = $this->input->post('npk_hrd');

		$status='';
		$cek_approval = $this->tool_model->cek_approval($data['kode_sk']);
		if($cek_approval){
			if ($method == 'insert:all') {
				$result = $this->payroll_model->proses_mutasi_karyawan($data,$status);
			}else if($method == 'update'){
				$result = $this->payroll_model->update_mutasi_karyawan($data,$status);
			}else{
				$result = $this->payroll_model->delete_mutasi_karyawan($data,$status);
			}
			
			if ($result){
				$output=array('output'=>'true');	
			}else{
				if ($status == "1"){
					$output=array('output'=>'1');
				}else{
					$output=array('output'=>'fail');	
				}
			}
		}
		echo json_encode($output);
	}

	public function edit_mutasi_karyawan(){
		$data['kode_pt'] = $this->uri->segment(3);
		$data['site_id'] = $data['kode_pt'];
		$data['kode_sk'] = str_replace('_','/',$this->uri->segment(4));
		$data['site'] = $this->accounting_model->getSiteFullName($data['site_id']);
		$site_fullname = $this->accounting_model->model_list_accounting_pt_name($data);
		foreach ($site_fullname as $fullname_site){
			$data['site_fullname'] = $fullname_site->nama_pt;
		}

		$mutasi_detail = $this->payroll_model->detail_mutasi_karyawan($data);
		foreach ($mutasi_detail as $detail_mutasi){
			$data['tgl_transaksi'] = $detail_mutasi->tgl_sk;
			$data['kode_npk'] = $detail_mutasi->npk;
			$data['nama_npk'] = $detail_mutasi->nama;
			$data['kode_fnpk'] = $detail_mutasi->kode_atasan;
			$data['nama_fnpk'] = $detail_mutasi->nama_atasan;

			$data['kode_pt_lama'] = $detail_mutasi->kode_pt_lama;
			$data['site_id'] = $data['kode_pt_lama'];
			$data['site_lama'] = $this->accounting_model->getSiteFullName($data['kode_pt_lama']);
			$site_fullname = $this->accounting_model->model_list_accounting_pt_name($data);
			foreach ($site_fullname as $fullname_site){
				$data['site_fullname_lama'] = $fullname_site->nama_pt;
			}

			$data['kode_jenis'] = $detail_mutasi->jenis_transaksi;
			$data['nama_jenis'] = $detail_mutasi->nama_jenis;
			$data['kode_kelompok1'] = $detail_mutasi->kode_direktorat;
			$data['kode_kelompok2'] = $detail_mutasi->kode_divisi;
			$data['kode_kelompok3'] = $detail_mutasi->kode_departemen;
			$data['kode_kelompok4'] = $detail_mutasi->kode_bagian;
			$data['kode_kelompok5'] = $detail_mutasi->kode_golongan;

			$data['nama_kelompok1'] = $detail_mutasi->nama_direktorat;
			$data['nama_kelompok2'] = $detail_mutasi->nama_divisi;
			$data['nama_kelompok3'] = $detail_mutasi->nama_departemen;
			$data['nama_kelompok4'] = $detail_mutasi->nama_bagian;
			$data['kode_kelompok5'] = $detail_mutasi->kode_golongan;
			$data['nama_kelompok5'] = $detail_mutasi->nama_golongan;
			
			$data['kode_status'] = $detail_mutasi->kode_status;
			$data['nama_status'] = $detail_mutasi->nama_status;
			$data['nama_kelompok6'] = $detail_mutasi->nama_kelompok6;
			$data['kode_kelompok6'] = $detail_mutasi->kode_kelompok6;
			$data['lokasi'] = $detail_mutasi->lokasi;
			$data['active'] = $detail_mutasi->active;
			$data['h_flag'] = $detail_mutasi->flag;
			$data['npk_approval'] = $detail_mutasi->npk_approval;
			$data['nama_approval'] = $detail_mutasi->nama_approval;
			$data['nama_approval'] = $detail_mutasi->nama_approval;

			$data['tgl_berlaku'] = $detail_mutasi->tgl_berlaku;
			$data['jumlah_bulan'] = $detail_mutasi->jumlah_bulan;
			$data['approval_basah'] = $detail_mutasi->approval_basah;
			$data['nama_approval_basah'] = $detail_mutasi->nama_approval_basah;
			$data['npk_hrd'] = $detail_mutasi->mengetahui_hrd;
			$data['nama_hrd'] = $detail_mutasi->nama_hrd;
		}
		$data['view'] = "payroll/trans_mutasi_karyawan.php";
		$data['sideMenu'] = "menu/menuPayroll.php";

		$this->load->view('mainmenu',$data);
	}

	public function cetak_mutasi_karyawan(){
    	$this->load->library('fpdf');

    	if (empty($_POST)) {
    		$data['kode_sk'] = str_replace('_','/',$this->uri->segment(3));
    		$data['tgl_transaksi'] =str_replace('_','/',$this->uri->segment(4));
    		$modul = $this->uri->segment(5);    			
    	}else{    		
    		$data['kode_sk'] = $this->input->post('kode_sk');
    		$data['tgl_transaksi'] = $this->input->post('tgl_transaksi');
    		$modul = $this->input->post('modul');
    	}
	
		$data['export'] = $this->input->post('export');	

		if ($modul == 'report#1' || $modul == 'report') {
			$data['result'] = $this->payroll_model->detail_mutasi_karyawan($data);
			if ($data['result'] == false) {
				$this->load->view('global/laporan/laporan_kosongPDF',$data);
			}else{
				$this->load->view('payroll/laporan/surat_mutasiPDF',$data);
			}
		}else{
			$data['kode_pt1'] = $this->input->post('kode_pt');
			$data['kode_pt2'] = $this->input->post('kode_pt2');
			$data['kode_jenis'] = $this->input->post('kode_jenis');
			$data['kode_npk1'] = $this->input->post('kode_npk1');
			$data['kode_status'] = $this->input->post('kode_status');
			$data['periode1'] = $this->input->post('periode1');
			$data['periode2'] = $this->input->post('periode2');
			$data['periode3'] = $this->input->post('periode3');
			$data['periode4'] = $this->input->post('periode4');
			$data['kode_kelompok1'] = $this->input->post('kode_kelompok1');
			$data['kode_kelompok2'] = $this->input->post('kode_kelompok2');
			$data['kode_kelompok3'] = $this->input->post('kode_kelompok3');
			$data['kode_kelompok4'] = $this->input->post('kode_kelompok4');
			$data['kode_kelompok5'] = $this->input->post('kode_kelompok5');
			$data['nama_jabatan'] = $this->input->post('nama_jabatan');
			$data['status_gaji'] = $this->input->post('optionStatusGaji');
		
			$data['result'] = $this->payroll_model->report_mutasi_karyawan($data);
			$data['awal'] = $this->payroll_model->report_mutasi_karyawan_awal($data);
			
			if ($data['result'] == false) {
				$this->load->view('global/laporan/laporan_kosongPDF',$data);
			}else{
				$this->load->view('payroll/laporan/laporan_mutasi_karyawanPDF',$data);
			}
		}
		
	}


	/*pragma mark proses mutasi karyawan*/
	public function list_active_sk(){
		$param['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->payroll_model->list_active_sk($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function trans_proses_mutasi(){
		$data['view'] = "payroll/trans_proses_mutasi.php";
		$data['sideMenu'] = "menu/menuPayroll.php";

		$this->load->view('mainmenu',$data);
	}

	public function proses_mutasi(){
		$method = $this->input->post('method');
		$data['kode_sk'] = $this->input->post('kode_sk');
		$data['kode_npk'] = $this->input->post('kode_npk');
		$data['tgl_transaksi'] = $this->input->post('tgl_transaksi');

		$status='';
		$result = $this->payroll_model->proses_mutasi($data,$status);
		
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'fail');
		}
		echo json_encode($output);
	}

	public function deklarasi_perjadin(){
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
			$data['tgl_posting_deklarasi']='true';
			$data['results'] = $this->payroll_model->list_deklarasi($data,$batas,$start,$filter);
			$data['count'] = $this->payroll_model->list_deklarasi($data,null,null,$filter);
			$jmldata = count($data['count']);

			$data['view'] = "payroll/deklarasi_perjadin.php";
			$data['sideMenu'] = "menu/menuPayroll.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function get_perjadinPost(){
		$data['type'] = $this->uri->segment(3);
		$data['kode_pt'] = $this->uri->segment(4);
		$data['approved']='true';
		if ($data['type'] == '1'){
			$data['tgl_posting_pengajuan']='true';
			$data = $this->payroll_model->list_perjadin_for_pp($data);
		}else{
			$data['tgl_posting_deklarasi']='true';
			$data['pass'] = 'false';
			if($data['type'] == '3') {
				$data['pass'] = 'true';
			}
			$data = $this->payroll_model->list_deklarasi($data);
		}
		
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function item_dl(){
		$data['view'] = "payroll/form_item_dl.php";
		$data['sideMenu'] = "menu/menuPayroll.php";
		$this->load->view('mainmenu',$data);
	}

	public function list_itemdl(){
		$datax['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->payroll_model->master_itemdl($datax);		
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function update_flag_itemdl(){
		$result = $this->payroll_model->update_itemdl_flag();
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	public function itemdl_post(){

		$data['sync'] = $this->input->post('sync');

		$dataDetail = array(
			'kode' => $this->input->post('kode'),
			'hid_kode'=> $this->input->post('hid_kode'),
			'nama'=> $this->input->post('nama'),
			'account'=> $this->input->post('account'),
			'desc'=> $this->input->post('desc')

		);	


	 	$sql = $this->payroll_model->insert_itemdl($data,$dataDetail);	

		if ($sql == true){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
			
		}		
	
		echo json_encode($output);
	}

	public function itemdl_delete_detail(){
	    $data['kode_kelompok'] = $this->input->post('id1');
	    
	    $result = $this->payroll_model->delete_detail_itemdl($data);


	    if ($result){
	      $output=array('output'=>'true');  
	    }else{
	      $output=array('output'=>'false');

	    }
	    echo json_encode($output);
	  }

	public function grup_panen(){
		$data['view'] = "payroll/grup_panen.php";		
		$data['sideMenu'] = "menu/menuPayroll.php";	
		$this->load->view('mainmenu',$data);
	}

	public function list_grup_panen(){
		$datax['kode_pt'] = $this->input->post('kode_pt');
		$datax['grup'] = $this->input->post('grup');
		$data = $this->payroll_model->master_grup_panen($datax);		
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function grup_panen_insert(){

		$data['sync'] = $this->input->post('sync');
		$data['kode_pt'] = $this->input->post('site-id');
		$data['grup'] = $this->input->post('grup-panen');

		$dataDetail = array(
			'kode_aktivitas' => $this->input->post('kode_aktivitas'),
			'hid_kode_aktivitas'=> $this->input->post('hid_kode_aktivitas'),
		);	


	 	$sql = $this->payroll_model->insert_grup_panen($data,$dataDetail);	

		if ($sql == true){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
			
		}		
	
		echo json_encode($output);
	}

	public function update_flag_grup_panen(){
		$data['kode_pt']=$this->input->post('id1');
		$data['grup']=$this->input->post('id2');
		$result = $this->payroll_model->update_grup_panen_flag($data);
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	public function grup_panen_delete_detail(){
	    $data['kode_pt'] = $this->input->post('id_heading1');
	    $data['grup'] = $this->input->post('id_heading2');
	    $data['kode_activity'] = str_replace('-','',$this->input->post('id1'));
	    
	    $result = $this->payroll_model->delete_detail_grup_panen($data);


	    if ($result){
	      $output=array('output'=>'true');  
	    }else{
	      $output=array('output'=>'false');

	    }
	    echo json_encode($output);
	  }

	/*pragma mark kelompok organisasi*/
	public function setup_kelompok_organisasi(){
		$data['site'] = $this->accounting_model->fetch_site_data();
		$data['view'] = "payroll/setup_kelompok_organisasi.php";
		$data['sideMenu'] = "menu/menuPayroll.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function list_kelompok_organisasi(){
		$param['kelompok_organisasi'] = $this->input->post('kelompok_organisasi');
		$param['kode_parent'] = $this->input->post('kode_parent');	
		$param['golongan_benefit'] = $this->input->post('golongan_benefit');	
		$data = $this->payroll_model->list_kelompok_organisasi($param);
		$data = $output=array('data'=>$data);
		echo json_encode($output);
	}

	public function list_jabatan(){
		$data = $this->payroll_model->list_jabatan();
		$data = $output=array('data'=>$data);
		echo json_encode($output);
	}

	public function list_golongan(){
		$data = $this->payroll_model->list_golongan();
		$data = $output=array('data'=>$data);
		echo json_encode($output);
	}



	public function proses_kelompok_organisasi(){
		$method = $this->input->post('method');
		$param['kelompok_organisasi'] = $this->input->post('kelompok_organisasi');
		$param['kode_organisasi'] = $this->input->post('kode_organisasi');
		$param['kode_hidden'] = $this->input->post('kode_hidden');
		$param['nama_organisasi'] = $this->input->post('nama_organisasi');
		$param['kode_parent'] = $this->input->post('kode_parent');

		$n = count($param['kode_organisasi']);
		for($i = 0; $i<$n ; $i++){
			$param['lokasi'.$i] = $this->input->post('optionLokasi'.$i);
		}

		$status="";

		if ($method == 'insert:all') {
			$result = $this->payroll_model->proses_kelompok_organisasi($param,$status);
		}else if($method == 'insert:row'){
			$result = $this->payroll_model->insert_kelompok_organisasi($param,$status);
		}else if($method == 'update'){
			$result = $this->payroll_model->update_kelompok_organisasi($param,$status);
		}else if($method == 'hapus'){
			$result = $this->payroll_model->hapus_kelompok_organisasi($param,$status);
		}else{
			$result = "";
		}

		if (strpos($status,'used') !== false){
				$output=array('output'=>$status);

		}else{
			if ($result){
				$output=array('output'=>'true');	
			}else{
				$output=array('output'=>'fail');
			}	
		}
		echo json_encode($output);
	}

	public function cetak_kelompok_organisasi(){
    	$this->load->library('fpdf');
		$modul = $this->input->post('modul');

		if ($modul == 'report#1') {
			$data['result'] = $this->payroll_model->report_kelompok_organisasi();
			if ($data['result'] == false) {
				$this->load->view('global/laporan/laporan_kosongPDF',$data);
			}else{
				$this->load->view('payroll/laporan/laporan_kelompok_organisasiPDF',$data);
			}

		}
	}

	/*pragma mark kelompok pelanggaran*/
	public function setup_kelompok_pelanggaran(){
		$data['site'] = $this->accounting_model->fetch_site_data();
		$data['detail'] = $this->payroll_model->list_kelompok_pelanggaran();
		$data['view'] = "payroll/setup_kelompok_pelanggaran.php";
		$data['sideMenu'] = "menu/menuPayroll.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function list_kelompok_pelanggaran(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->payroll_model->list_kelompok_pelanggaran($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_kelompok_pelanggaran(){
		$method = $this->input->post('method');
		$param['kode_pelanggaran'] = $this->input->post('kode_pelanggaran');
		$param['kode_hidden'] = $this->input->post('kode_hidden');
		$param['nama_pelanggaran'] = $this->input->post('nama_pelanggaran');

		$status="";

		if ($method == 'insert:all') {
			$result = $this->payroll_model->proses_kelompok_pelanggaran($param,$status);
		}else if($method == 'insert:row'){
			$result = $this->payroll_model->insert_kelompok_pelanggaran($param,$status);
		}else if($method == 'update'){
			$result = $this->payroll_model->update_kelompok_pelanggaran($param,$status);
		}else if($method == 'hapus'){
			$result = $this->payroll_model->hapus_kelompok_pelanggaran($param,$status);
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

	public function cetak_jenis_pelanggaran(){
    	$this->load->library('fpdf');
    	$data['result'] = $this->payroll_model->report_jenis_pelanggaran();

    	if ($data['result'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->view('payroll/laporan/laporan_jenis_pelanggaranPDF',$data);
    	}
    }

	/*pragma mark jenis sanksi*/
	public function setup_jenis_sanksi(){
		$data['site'] = $this->accounting_model->fetch_site_data();
		$data['detail'] = $this->payroll_model->list_jenis_sanksi();
		$data['view'] = "payroll/setup_jenis_sanksi.php";
		$data['sideMenu'] = "menu/menuPayroll.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function list_jenis_sanksi(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->payroll_model->list_jenis_sanksi($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_jenis_sanksi(){
		$method = $this->input->post('method');
		$param['kode_sanksi'] = $this->input->post('kode_sanksi');
		$param['kode_hidden'] = $this->input->post('kode_hidden');
		$param['nama_sanksi'] = $this->input->post('nama_sanksi');
		$param['bulan'] = $this->input->post('bulan');

		$status="";

		if ($method == 'insert:all') {
			$result = $this->payroll_model->proses_jenis_sanksi($param,$status);
		}else if($method == 'insert:row'){
			$result = $this->payroll_model->insert_jenis_sanksi($param,$status);
		}else if($method == 'update'){
			$result = $this->payroll_model->update_jenis_sanksi($param,$status);
		}else if($method == 'hapus'){
			$result = $this->payroll_model->hapus_jenis_sanksi($param,$status);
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

	public function cetak_jenis_sanksi(){
    	$this->load->library('fpdf');
    	$data['result'] = $this->payroll_model->report_jenis_sanksi();

    	if ($data['result'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->view('payroll/laporan/laporan_jenis_sanksiPDF',$data);
    	}
    }


	/*pragma mark trans surat peringatan*/
	public function detail_surat_peringatan(){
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


		$jmldata=$this->payroll_model->record_count_sp($filter);
		$data['results'] = $this->payroll_model->fetch_data_sp($batas,$start,$filter);

		$data['view'] = "payroll/detail_surat_peringatan.php";
		$data['sideMenu'] = "menu/menuPayroll.php";
		$data['jmlhalaman']=ceil($jmldata/$batas);

		$this->load->view('mainmenu',$data);
	}

	public function list_sp(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->payroll_model->list_sp($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function trans_surat_peringatan(){
		$data['view'] = "payroll/trans_surat_peringatan.php";
		$data['sideMenu'] = "menu/menuPayroll.php";

		$this->load->view('mainmenu',$data);
	}

	public function report_surat_peringatan(){
		$data['view'] = "payroll/report_surat_peringatan.php";
		$data['sideMenu'] = "menu/menuPayroll.php";

		$this->load->view('mainmenu',$data);
	}

	public function get_last_sp(){
		$param['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->payroll_model->model_last_sp($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_npk_detail(){
		$param['kode_pt'] = $this->input->post('kode_pt');	
		$param['kode_npk'] = $this->input->post('kode_npk');
		$approval=false;
		$data = $this->payroll_model->list_biodata($param,$approval);
		$data = $output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_sp(){
		$method = $this->input->post('method');
		$param['kode_pt'] = $this->input->post('kode_pt');
		$param['kode_surat'] = $this->input->post('kode_surat');
		$param['kode_npk1'] = $this->input->post('kode_npk1');
		$param['kode_npk2'] = $this->input->post('kode_npk2');
		$param['tgl_surat'] = $this->input->post('tgl_surat');
		$param['tgl_bapp'] = $this->input->post('tgl_bapp');
		$param['kode_sanksi'] = $this->input->post('kode_sanksi');
		$param['kode_pelanggaran'] = $this->input->post('kode_pelanggaran');
		$param['keterangan'] = $this->tool_model->save($this->input->post('keterangan'));
		$param['kode_status'] = $this->input->post('optionStatus');

		$status="";
		$cek_approval = $this->tool_model->cek_approval($param['kode_surat']);
		if($cek_approval){
			if ($method == 'insert:all') {
				$result = $this->payroll_model->proses_sp($param,$status);
			}else if($method == 'update'){
				$result = $this->payroll_model->update_sp($param,$status);
			}else if($method == 'delete'){
				$result = $this->payroll_model->delete_sp($param,$status);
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


	public function edit_sp(){
		$data['kode_pt'] = $this->uri->segment(3);
		$data['site_id'] = $data['kode_pt'];
		$data['no_transaksi'] = str_replace('_','/',$this->uri->segment(4));
		$data['site'] = $this->accounting_model->getSiteFullName($data['site_id']);
		$site_fullname = $this->accounting_model->model_list_accounting_pt_name($data);
		foreach ($site_fullname as $fullname_site){
			$data['site_fullname'] = $fullname_site->nama_pt;
		}

		$sp_detail = $this->payroll_model->detail_sp($data);
		foreach ($sp_detail as $detail_sp){
			$data['tgl_surat'] = $detail_sp->tgl_surat;
			$data['tgl_bapp'] = $detail_sp->tgl_bapp;
			$data['kode_npk1'] = $detail_sp->kode_npk1;
			$data['kode_npk2'] = $detail_sp->kode_npk2;
			$data['nama1'] = $detail_sp->nama1;
			$data['nama2'] = $detail_sp->nama2;
			$data['kode_sanksi'] = $detail_sp->jenis_sanksi;
			$data['kode_pelanggaran'] = $detail_sp->jenis_pelanggaran;
			$data['nama_sanksi'] = $detail_sp->nama_sanksi;
			$data['nama_pelanggaran'] = $detail_sp->nama_pelanggaran;
			$data['kode_departemen'] = $detail_sp->kode_dept;
			$data['bagian'] = $detail_sp->bagian;
			$data['perhatian'] = $detail_sp->perhatian;
			$data['status'] = $detail_sp->status;
			$data['nama_direktorat'] = $detail_sp->nama_direktorat;
			$data['nama_divisi'] = $detail_sp->nama_divisi;
			$data['nama_departemen'] = $detail_sp->nama_departemen;
			$data['nama_bagian'] = $detail_sp->nama_bagian;
			$data['nama_jabatan'] = $detail_sp->bagian;
			$data['h_flag'] = $detail_sp->flag;
		}
		$data['view'] = "payroll/trans_surat_peringatan.php";
		$data['sideMenu'] = "menu/menuPayroll.php";


		$this->load->view('mainmenu',$data);
	}

	/*
	public function cetak_sp(){
		$this->load->library('word');
		$data['no_transaksi'] = $this->input->post('kode_surat');
		$detail = $this->payroll_model->detail_sp($data);
		
		$templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor('form/payroll/surat_sp.docx');
		foreach ($detail[0] as $key => $value){
			$templateProcessor->setValue(strtoupper($key), $value);
		}
		$temp_file = tempnam(sys_get_temp_dir(), 'PHPWord');
		$templateProcessor->saveAs($temp_file);

		$file = "SURAT ".$data['no_transaksi'].".docx";
		header("Content-Disposition: attachment; filename='".$file."'");
		readfile($temp_file); // or echo file_get_contents($temp_file);
		unlink($temp_file); 
	}
	*/

	public function cetak_sp(){
    	$this->load->library('fpdf');

    	if (empty($_POST)) {
    		$data['no_transaksi'] = str_replace('_','/',$this->uri->segment(3));
    		$modul = $this->uri->segment(4);    			
    	}else{    		
    		$data['no_transaksi'] = $this->input->post('kode_surat');
    		$modul = $this->input->post('modul');
		}
		$data['export'] = $this->input->post('export');
		

		if ($modul == 'report#1' || $modul == 'report') {
			$data['result'] = $this->payroll_model->detail_sp($data);
			if ($data['result'] == false) {
				$this->load->view('global/laporan/laporan_kosongPDF',$data);
			}else{
				$this->load->view('payroll/laporan/surat_peringatanPDF',$data);
			}
		}else{
			$data['tipe'] = $this->input->post('tipe');
			$data['kode_pt'] = $this->input->post('kode_pt');
			$data['kode_npk1'] = $this->input->post('kode_npk1');
			$data['kode_sk'] = $this->input->post('kode_sk');
			$data['kode_sanksi'] = $this->input->post('kode_sanksi');
			$data['kode_pelanggaran'] = $this->input->post('kode_pelanggaran');
			$data['periode1'] = $this->input->post('periode1');
			$data['periode2'] = $this->input->post('periode2');
			$data['kode_kelompok1'] = $this->input->post('kode_kelompok1');
			$data['kode_kelompok2'] = $this->input->post('kode_kelompok2');
			$data['kode_kelompok3'] = $this->input->post('kode_kelompok3');
			$data['kode_kelompok4'] = $this->input->post('kode_kelompok4');
			$data['nama_jabatan'] = $this->input->post('nama_jabatan');
			
			$data['result'] = $this->payroll_model->report_sp($data);
			if ($data['result'] == false) {
				$this->load->view('global/laporan/laporan_kosongPDF',$data);
			}else{
				if ($data['tipe'] == 'report#2') {
					$this->load->view('payroll/laporan/laporan_sp_karyawanPDF',$data);
				}else{
					$this->load->view('payroll/laporan/laporan_sp_karyawan_aktifPDF',$data);
				}
				
			}
		}
		
	}


	/*pragma mark get data from excel*/
	public function proses_absen_auto(){

		$file_name = siap_safe_filename($_FILES['file']['name'], siap_upload_types('excel'));
		if ($file_name === false) {
			echo json_encode(array('status' => false, 'message' => 'File harus berformat Excel (.xls, .xlsx) atau .csv'));
			return;
		}
		$file_type = $_FILES['file']['type'];
		$file_error = $_FILES['file']['error'];
		$file_content = file_get_contents($_FILES['file']['tmp_name']);
		move_uploaded_file($_FILES["file"]["tmp_name"],"uploads/" . $file_name);
		
        $file_path =  './uploads/'.$file_name;
       	$this->load->library('excel');
        $inputFileName = $file_path; 
        $objPHPExcel = PHPExcel_IOFactory::load($inputFileName);

        $data = array();
        foreach ($objPHPExcel->getWorksheetIterator() as $worksheet) {
		    $worksheetTitle     = $worksheet->getTitle();
		    $highestRow         = $worksheet->getHighestRow(); // e.g. 10
		    $highestColumn      = $worksheet->getHighestColumn(); // e.g 'F'
		    $highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);
		    $nrColumns = ord($highestColumn) - 64;
		    $total_rows = $highestRow-1;
		    $allDataInSheet = $objPHPExcel->getActiveSheet()->toArray(null,true,true,true);

		    for ($row = 2; $row <= $highestRow; ++ $row) {
		        $data[] = array("kode_npk"=>$allDataInSheet[$row]["A"],
                  "nama"=>$allDataInSheet[$row]["B"],
                  "date"=>$allDataInSheet[$row]["C"],
                  "clock_in"=>$allDataInSheet[$row]["D"],
                  "clock_out"=>$allDataInSheet[$row]["E"],
                  "absent"=>$allDataInSheet[$row]["F"]);
		        
		    }
		}

       	$output = array('data'=>$data);
		echo json_encode($output);
	}

	public function struktural(){
		$data['status_gaji'] ='1';
		if($this->session->userdata('logged_in','npk')){
			$batas=10;//items per page	
			$ispage = $this->uri->segment(3);	
			if (empty($_POST['filter'])){
				$filter = strtoupper($this->uri->segment(4));
			}else{
				$filter = strtoupper($this->input->post('filter'));	
			}
			
			$data['search'] = $filter; 
			if($ispage != ""){
				$data['page'] = $ispage;
				$start = ($ispage-1)*$batas;
			}
			else {
				$data['page'] = 1;
				$start = 0;
			}
			$jmldata=$this->payroll_model->record_countKemandoran($filter,$data);

			//list biodata
			$data['site'] = $this->accounting_model->fetch_site_data();
			$data['results'] = $this->payroll_model->fetch_dataKemandoran($batas,$start,$filter,$data);

			$data['view'] = "payroll/struktural.php";
			$data['sideMenu'] = "menu/menuPayroll.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}
	public  function cetakStruktural(){
		$this->load->library('fpdf');
		$data['site_id'] = $this->uri->segment(3);
		$data['mandor'] = $this->uri->segment(4);
		$data['statusaktifitas'] = '1';
		
		
		$data['heading'] = $this->laporan_payroll_model->firstLevelKemandoran($data);
		$data['detail'] = $this->laporan_payroll_model->secondLevelKemandoran($data);

		$data['judul'] = 'Master Kemandoran';
		$this->load->view('payroll/kemandoranPdf',$data);
	}



	/*report absensi karyawan*/
	public function report_absensi(){
		$data['view'] = "payroll/report_absensi.php";
		$data['sideMenu'] = "menu/menuPayroll.php";

		$this->load->view('mainmenu',$data);
	}

	public function cetak_absensi(){
    	$this->load->library('fpdf');

    	$data['tipe'] = $this->input->post('tipe');
    	$data['export'] = $this->input->post('export');
    	$data['status'] = $this->input->post('optionStatus');
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['kode_npk1'] = $this->input->post('kode_npk1');
		$data['kode_npk2'] = $this->input->post('kode_npk2');
		$data['bulan'] = $this->input->post('bulan');
		$data['tahun'] = $this->input->post('tahun');
		$data['kode_kelompok1'] = $this->input->post('kode_kelompok1');
		$data['kode_kelompok2'] = $this->input->post('kode_kelompok2');
		$data['kode_kelompok3'] = $this->input->post('kode_kelompok3');
		$data['kode_kelompok4'] = $this->input->post('kode_kelompok4');
		$data['nama_jabatan'] = $this->input->post('nama_jabatan');
		
		$data['result'] = $this->payroll_model->report_absensi($data);
		if ($data['result'] == false) {
			$this->load->view('global/laporan/laporan_kosongPDF',$data);
		}else{
			if ($data['tipe'] == 'report#2') {
				$this->load->view('payroll/laporan/laporan_absensiPDF',$data);
			}else{
				$this->load->view('payroll/laporan/laporan_absensi_detailPDF',$data);
			}
		}		
		
	}


	/*report perjalanan dinas*/
	public function report_perjalanan_dinas(){
		$data['view'] = "payroll/report_perjalanan_dinas.php";
		$data['sideMenu'] = "menu/menuPayroll.php";

		$this->load->view('mainmenu',$data);
	}

	public function cetak_perjalanan_dinas(){
    	$this->load->library('fpdf');
		$modul = $this->input->post('aksi');
		$data['export'] = $this->input->post('export');
		$data['tipe'] = $this->input->post('tipe');
		$data['status'] = $this->input->post('optionStatus');
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['kode_npk1'] = $this->input->post('kode_npk1');
		$data['kode_npk2'] = $this->input->post('kode_fpdfpk2');
		$data['kode_item'] = $this->input->post('kode_item');
		$data['bulan'] = $this->input->post('bulan');
		$data['tahun'] = $this->input->post('tahun');
		$data['kode_transaksi'] = $this->input->post('kode_transaksi');
		$data['kode_kelompok1'] = $this->input->post('kode_kelompok1');
		$data['kode_kelompok2'] = $this->input->post('kode_kelompok2');
		$data['kode_kelompok3'] = $this->input->post('kode_kelompok3');
		$data['kode_kelompok4'] = $this->input->post('kode_kelompok4');
		$data['nama_jabatan'] = $this->input->post('nama_jabatan');
		$data['site_fullname'] = $this->accounting_model->getSiteFullName($data['kode_pt']);
		$data['result'] = $this->payroll_model->report_perjalanan_dinas($data);
		if ($data['result'] == false) {
			$this->load->view('global/laporan/laporan_kosongPDF',$data);
		}else{
			if ($modul == 'report#1') {
				$this->load->view('payroll/laporan/laporan_perjalanan_dinas_rekapPDF',$data);
			}elseif ($modul == 'report#2') {
				$this->load->view('payroll/laporan/laporan_perjalananDinas_detai',$data);
			}elseif ($modul == 'report#3') {
				$this->load->view('payroll/laporan/report_perjadin_perbulan.php',$data);
			}else{
				$this->load->view('payroll/laporan/laporan_perjalanan_dinas_rekapPDF',$data);
			}			
		}
	}

	public function list_perjalanan_dinas(){
		$data = $this->payroll_model->list_perjalanan_dinas();		
		$output=array('data'=>$data);
		echo json_encode($output);
	}


	public function pajak(){
		$data['view'] = "payroll/formpajak.php";
		$data['sideMenu'] = "menu/menuAccounting.php";
		$this->load->view('mainmenu',$data);
	}

	public function report_pajak(){
		$data['view'] = "payroll/report_pajak.php";
		$data['sideMenu'] = "menu/menuPayroll.php";

		$this->load->view('mainmenu',$data);
	}

	public function list_master_kelompok(){
		$data['kode'] = $this->input->post('kode');
		$data['kode_parent'] = $this->input->post('kode_parent');
		$data['lokasi'] = $this->input->post('lokasi');
		$data = $this->master->master_kelompok_organisasi($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function cetak_pajak(){
	  	$this->load->library('fpdf');

		$modul = $this->input->post('tipe');
		$data['lokasi'] = $this->input->post('optionStatus');
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['npk'] = $this->input->post('kode_npk1');
		$data['bulan'] = $this->input->post('bulan');
		$data['tahun'] = $this->input->post('tahun');
		$data['nama_pt'] = $this->input->post('nama_pt');
		$data['detail'] = $this->laporan_payroll_model->report_pajak_detail($data);
		$data['perhitungan'] = $this->laporan_payroll_model->report_perhitungan($data);
		
		if ($data['detail'] == false) {
			$this->load->view('global/laporan/laporan_kosongPDF',$data);
		}else{
			if ($modul == 'report#1') {
				$this->load->view('payroll/laporan/rpt_pay7.1.php',$data);
			}elseif ($modul == 'report#2') {
				$this->load->view('payroll/laporan/rpt_pay7.2.php',$data);
			}elseif ($modul == 'report#3') {
				$data['field']='tunj_pph';
				$data['title']='TUNJANGAN PPH';
				$data['detail_setahun'] = $this->laporan_payroll_model->report_pajak_detail_setahun($data);
				$this->load->view('payroll/laporan/rpt_pay7.3.php',$data);
			}elseif ($modul == 'report#4') {
				$data['field']='gaji_pokok';
				$data['title']='GAJI POKOK';
				$data['detail_setahun'] = $this->laporan_payroll_model->report_pajak_detail_setahun($data);
				$this->load->view('payroll/laporan/rpt_pay7.3.php',$data);
			}elseif ($modul == 'report#5') {
				$data['field']='tunjangan';
				$data['title']='TUNJANGAN';
				$data['detail_setahun'] = $this->laporan_payroll_model->report_pajak_detail_setahun($data);
				$this->load->view('payroll/laporan/rpt_pay7.3.php',$data);
			}elseif ($modul == 'report#6') {
				$data['field']='potongan';
				$data['title']='POTONGAN';
				$data['detail_setahun'] = $this->laporan_payroll_model->report_pajak_detail_setahun($data);
				$this->load->view('payroll/laporan/rpt_pay7.3.php',$data);
			}elseif ($modul == 'report#7') {
				$data['field']='bonus';
				$data['title']='BONUS';
				$data['detail_setahun'] = $this->laporan_payroll_model->report_pajak_detail_setahun($data);
				$this->load->view('payroll/laporan/rpt_pay7.3.php',$data);
			}elseif ($modul == 'report#8') {	
				$this->load->library('excel');
				$this->load->view('payroll/excelpajakbulanan',$data);
			}elseif ($modul == 'report#9') {	
				$data['bulan'] = '12';
				$this->load->library('excel');
				$this->load->view('payroll/excelpajaktahunan',$data);
			}		
		}	
	}

	public function proses_tunjanganpotongan(){
		$method = $this->input->post('method');
		$param['kode_pt'] = $this->input->post('kode_pt');
		$param['kode_npk'] = $this->input->post('kode_npk');
		$param['tipe'] = $this->input->post('t_tipe');
		$param['status'] = $this->input->post('t_status');
		$param['hitung'] = $this->input->post('t_hitung');
		$param['nama'] = $this->input->post('t_nama');
		$param['nilai'] = $this->input->post('t_nilai');
		$param['h_tipe'] = $this->input->post('h_tipe');
		$param['h_status'] = $this->input->post('h_status');
		$param['h_hitung'] = $this->input->post('h_hitung');
		$param['h_nama'] = $this->input->post('h_nama');
		$param['h_nilai'] = $this->input->post('h_nilai');


		$status="";
		if ($method == 'insert:all') {
			$result = $this->payroll_model->model_proses_tunjanganpotongan($param);
		}else if($method == 'delete'){
			//$result = $this->payroll_model->model_delete_tunjanganpotongan($param,$status);
		}else if($method == 'delete_baris'){
			$result = $this->payroll_model->model_proses_tunjanganpotongan_baris($param,$status);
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

	public function list_tunjanganpotongan(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['kode_npk'] = $this->input->post('kode_npk');
		$data = $this->payroll_model->list_tunjanganpotongan($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function bonus_thr(){
		$data['status_gaji'] ='1';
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
			$data['results'] = $this->payroll_model->list_bonus_thr($data,$batas,$start,$filter);
			$data['count'] = $this->payroll_model->list_bonus_thr($data,null,null,$filter);
			$jmldata = count($data['count']);

			$data['view'] = "payroll/bonus_thr.php";
			$data['sideMenu'] = "menu/menuPayroll.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function test_pajak(){
		$this->db->query("update payroll.transaksi_aktifitas_heading set status_closing='1'");
		// $this->db->query("truncate table payroll.gaji_detail_bulanan");
		// $this->db->query("truncate table payroll.gaji_heading");
		// $this->db->query("truncate table payroll.pajak_detail");
		// $this->db->query("truncate table payroll.perhitungan_pajak");
		// $this->db->query("update payroll.setup_periode_prosesgaji set bulan='1' , tahun='2016'");
		// $this->db->query("update payroll.master_biodata set tgl_keluar = null where no_npk='150302801' or no_npk='141100701'");
		// $this->db->query("update payroll.master_biodata set gaji_pokok = 60000000 where no_npk='150302901' ");
		// $this->db->query("truncate table payroll.penerima_pajak");
		for ($m=10; $m <=12 ; $m++) { 
			$site= '10211';
			$no_ba = $m ;
			if($m < 10){
	           $bulanx = '0'.$m;
	        }else{
	           $bulanx = $m;  
        	}
			$tgl_ba = '01/'.$bulanx.'/2016';
			$periodeAwal = '01/'.$bulanx.'/2016';
			$periodeAkhir = '28/'.$bulanx.'/2016';
			$statusaktifitas = '1';
			$total='0';
			$lokasi='1';
			$bonus='0';
			if( $m == '3'){
				$this->db->query("update payroll.master_biodata set tgl_keluar = '".$periodeAwal."' where no_npk='150302801' and kode_pt='10111'"  );
			}else if ($m =='4'){
				$this->db->query("update payroll.master_biodata set gaji_pokok = 80000000 where no_npk='150302901' and kode_pt='10111'" );
			}else if( $m == '7'){
				$this->db->query("update payroll.master_biodata set tgl_keluar = '".$periodeAwal."' where no_npk='141100701' and kode_pt='10111' " );
			}else if($m=='9'){
				$bonus = 5000000;
			}
			$this->payroll_model->prosesGajiPost($site,$no_ba,$tgl_ba,$periodeAwal,$periodeAkhir,$statusaktifitas,$total,$lokasi);
			$this->payroll_model->tutupBukuPost($site,$periodeAwal,$periodeAkhir,$no_ba,$lokasi,$statusaktifitas,$lokasi);
		}
		
	}

	public function form_bonus_thr(){
    	$data['status_gaji']=$this->uri->segment('3');
		if($this->session->userdata('logged_in','npk')){
			$data['aksi'] = 'insert';
			$data['site'] = $this->accounting_model->fetch_site_data();
			$data['view'] = "payroll/formBonus.php";
			$data['sideMenu'] = "menu/menuPayroll.php";
			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function get_last_bonus(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);
			$this->payroll_model->model_last_bonus($site_id);
		}else{
			$this->load->view('index');
		}
	}

	public function list_mandor(){
		$data['site'] = $this->input->post('kode_pt');
		$data['lokasi'] = $this->input->post('lokasi');
		$data['statusaktifitas'] = $this->input->post('statusaktifitas');
		$sql = $this->master->list_mandor($data);
		$output=array('data'=>$sql );
		echo json_encode($output);
			
	}

	public function anggota_kemandoran(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->input->post('kode_pt');
			$mandor_id = $this->input->post('mandor');		
			$data = $this->payroll_model->modelKemandoranDetail($site_id,$mandor_id);
			$output = array('data'=>$data);
			echo json_encode($output);
		}else{
			$this->load->view('index');
		}
	}//list_thr_bonus

	public function postBonus(){

		$data['lokasi'] = $this->input->post('lokasi');
		$data['kode_pt'] = $this->input->post('site-id');
		$data['no_bonus'] = $this->input->post('trans_id');
		$data['tanggal'] = $this->input->post('tanggal');
		$data['tanggal_thr_bonus'] = $this->input->post('tanggal_thr_bonus');
		$data['keterangan'] = $this->tool_model->save($this->input->post('keterangan'));
		$data['status'] = $this->input->post('status');
		$data['statusaktifitas'] = $this->input->post('statusaktifitas');
		$data['sync'] = $this->input->post('sync');
		$data['kode_npk1'] = $this->input->post('no_npk1');
		$data['kode_npk2'] = $this->input->post('no_npk2');
		$data['kode_npk3'] = $this->input->post('no_npk3');
		$data['kode_npk4'] = $this->input->post('no_npk4');
		$data['kode_npk5'] = $this->input->post('no_npk5');

		$site_name = $this->accounting_model->getSiteFullName($data['kode_pt']);

		$dataDetail = array(
			'kode_npk_atsn' => $this->input->post('kode_npk_atsn'),
			'nama_atasan' => $this->input->post('nama_atasan'),
			'hid_kode_npk' => $this->input->post('hid_kode_npk'),
			'kode_npk' => $this->input->post('kode_npk'),
			'hid_kode_npk' => $this->input->post('hid_kode_npk'),
			'nama_karyawan' => $this->input->post('nama_karyawan'),
			'tgl_masuk' => $this->input->post('tgl_masuk'),
			'gapok' => $this->input->post('gapok'),
			't_makan' => $this->input->post('t_makan'),
			't_jabatan' => $this->input->post('t_jabatan'),
			'pengali' => $this->input->post('pengali'),
			'nilai' => $this->input->post('nilai'),
			'p_lain2' => $this->input->post('p_lain_lain'),
			'gtotal' => $this->input->post('gtotal')
		);
		//$isAllready = false;
		$cek_tahun_thr = $this->db->get_where('payroll.bonus_heading',array('no_bonus !=' =>$data['no_bonus'], 'status' => $data['status'],"to_char(tgl_bonus,'YYYY')" => date('Y',strtotime($data['tanggal_thr_bonus'])),'kode_pt' => $data['kode_pt'], 'status_gaji' => $data['statusaktifitas']));
		if($cek_tahun_thr->num_rows() > 0) {
			$output=array('output'=> 'THR '.$site_name['nama_pt'].' ditahun '.date('Y',strtotime($data['tanggal_thr_bonus'])).' sudah dibuat');
		} else {
			$cek_approval = $this->tool_model->cek_approval($data['no_bonus']);	
	 		if($cek_approval){
	 			$sql = $this->payroll_model->insert_bonus($data,$dataDetail);
	 			if ($sql == true){
					$output=array('output'=>'true');	
				}else{
					$output=array('output'=>'false');			
				}
	 		} else {
				$output=array('output'=>'approved');
	 		}
		}

		echo json_encode($output);
	}

	public function update_flag_bonus(){
		$no_bonus = $this->input->post('id1');
		$cek_approval = $this->tool_model->cek_approval($no_bonus);
		if($cek_approval){
			$result = $this->payroll_model->update_bonus_flag($no_bonus);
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

	public function deleteBonusBaris(){
    $data['no_npk'] = str_replace('-','',$this->input->post('id1'));
    $data['no_bonus'] = $this->input->post('id_heading');
    
    $result = $this->payroll_model->delete_detail_bonus($data);

    if ($result){
      $output=array('output'=>'true');  
    }else{
      $output=array('output'=>'false');

    }
    echo json_encode($output);
  }

   public function editFormBT(){
		$data['site'] = $this->accounting_model->fetch_site_data();
		$datax['no_bonus'] = str_replace('_','/',$this->uri->segment(3));
		if($this->session->userdata('logged_in','npk')){			
			$data['aksi']='edit';
			$ppHd = $this->payroll_model->list_bonus_thr($datax);
			foreach ($ppHd as $ppH){
				$data['kode_pt'] = $ppH->kode_pt;
				$data['lokasi'] = trim($ppH->lokasi);
				$data['nama_pt'] = $ppH->nama_pt;
				$data['no_bonus'] = $ppH->no_bonus;
				$data['tanggal_thr_bns'] = $ppH->tgl_bonus;
				$data['npk_mandor'] = $ppH->npk_mandor;
				$data['nama_mandor'] =  $ppH->nama;
				$data['keterangan']   =  $ppH->keterangan;
				$data['status']   =  $ppH->status;
				$data['status_gaji']   =  $ppH->status_gaji;
				$data['flag']   =  $ppH->flag;
				$data['tanggal'] = $ppH->tgl_trans;	
				$data['no_npk1'] = $ppH->kode_npk1;
				$data['no_npk2'] = $ppH->kode_npk2;
				$data['no_npk3'] = $ppH->kode_npk3;
				$data['no_npk4'] = $ppH->kode_npk4;
				$data['no_npk5'] = $ppH->kode_npk5;	
				$data['nama_npk1'] = $ppH->nama_npk1;
				$data['nama_npk2'] = $ppH->nama_npk2;
				$data['nama_npk3'] = $ppH->nama_npk3;
				$data['nama_npk4'] = $ppH->nama_npk4;
				$data['nama_npk5'] = $ppH->nama_npk5;		
			}

			$data['detail'] = $this->payroll_model->get_detail_bonus($datax);
			if ($data['detail']){
				$data['countDetail'] =count($data['detail'] );	
			}
			$data['view'] = "payroll/formBonus.php";
			$data['sideMenu'] = "menu/menuPayroll.php";

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function delete_bonus(){
		$data['no_bonus']  = $this->input->post('id1');	

		$cek = $this->payroll_model->get_detail_bonus($data);

		if ($cek){
			$output=array('output'=>'isdetail');
 		}else{
			$sql = $this->payroll_model->bonusDelete($data);
			if ($sql){			
				$output=array('output'=>'true');
				$file_name1 = str_replace('/', '_', $data['no_bonus']);//$_FILES["file"]["name"]'.'.$ext[count($ext) - 1]
		        $file_name2 = str_replace('-', '_', $file_name1);
		        $filename = str_replace('.', '_', $file_name2).'.xls';
		        $file = './sql/' . $filename;
		        
		        if (file_exists($file)) {
				    @unlink($file);
				} 
			}else{
				$output=array('output'=>'false');
			}
		}
		echo json_encode($output);


	}

	public function bonus_thr_harian(){
		$data['status_gaji'] ='2';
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
			$data['results'] = $this->payroll_model->list_bonus_thr($data,$batas,$start,$filter);
			$data['count'] = $this->payroll_model->list_bonus_thr($data,null,null,$filter);
			$jmldata = count($data['count']);

			$data['view'] = "payroll/bonus_thr_harian.php";
			$data['sideMenu'] = "menu/menuPayroll.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function delete_pajak(){
		$this->db->query("update payroll.transaksi_aktifitas_heading set status_closing='1'");
		$this->db->query("truncate table payroll.gaji_detail_bulanan");
		$this->db->query("truncate table payroll.gaji_heading");
		$this->db->query("truncate table payroll.pajak_detail");
		$this->db->query("truncate table payroll.perhitungan_pajak");
		$this->db->query("update payroll.setup_periode_prosesgaji set bulan='1' , tahun='2016'");
		$this->db->query("update payroll.master_biodata set tgl_keluar = null where no_npk='150302801' or no_npk='141100701'");
		$this->db->query("update payroll.master_biodata set gaji_pokok = 60000000 where no_npk='150302901' ");
		$this->db->query("update payroll.bonus_heading set tgl_posting = null");
	}

	public function jenis_pengobatan(){
		$data['view'] = "payroll/jenis_pengobatan.php";
		$data['sideMenu'] = "menu/menuPayroll.php";
		$this->load->view('mainmenu',$data);
	}

	public function pengajuan_obat(){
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
			$data['tgl_posting']='true';
			$data['results'] = $this->payroll_model->list_pengajuan_obat($data,$batas,$start,$filter);
			$data['count'] = $this->payroll_model->list_pengajuan_obat($data,null,null,$filter);
			$jmldata = count($data['count']);

			$data['view'] = "payroll/pengajuan_obat.php";
			$data['sideMenu'] = "menu/menuPayroll.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function form_pengajuan_obat(){
		if($this->session->userdata('logged_in','npk')){
			$data['view'] = "payroll/form_pengajuan_obat.php";
			$data['sideMenu'] = "menu/menuPayroll.php";
			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function getdetailplafond(){
		$param['kode_pengobatan'] = $this->input->post('kode_pengobatan');
		$param['kode_npk'] = $this->input->post('kode_npk');

		$data = $this->payroll_model->getdetailplafond($param);
		$data = $output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_last_pengajuanobat(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->input->post('kode_pt');
			$this->payroll_model->model_last_pengajuanobat($site_id);
		}else{
			$this->load->view('index');
		}
	}

	public function proses_pengajuan_obat(){
		$method = $this->input->post('method');
		$data['sync'] = $this->input->post('sync');
		$data['lokasi'] = $this->input->post('optionStatus');
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['kode_pengobatan'] = $this->input->post('kode_pengobatan');
		$data['no_npk'] = $this->input->post('kode_npk1');
		$data['kode_golongan'] = trim($this->input->post('kode_golongan'));
		$data['plafond'] = $this->input->post('plafond');
		$data['nilai'] = $this->input->post('nilai');
		$data['tgl_transaksi'] = $this->input->post('tgl_surat');
		$data['npk_atasan'] = $this->input->post('kode_npk2');
		$data['no_transaksi'] = $this->input->post('no_transaksi');
		$data['keterangan'] = $this->tool_model->save($this->input->post('keterangan'));
		$data['npk_setuju'] = $this->input->post('npk_setuju');
		
		$r_output = "";
		$sql = false;
		$periode_ke='';

		$cek_approval = $this->tool_model->cek_approval($data['no_transaksi']);
		if($cek_approval){
			if ($method == 'insert:all') {
				$cekGolongan = $this->payroll_model->cekGolongan($data);
				$cekMasaKerja = $this->payroll_model->cekMasaKerja($data);
				$cekLastTrans = $this->payroll_model->cekLastTrans($data);
				if ($cekGolongan){
					$r_output = 'golongan';		 		
			 	}else if ($cekMasaKerja){
			 		$r_output = 'masakerja';		 		
			 	}else if ($cekLastTrans){
			 		$r_output = 'lasttrans';		 		
			 	}else{
			 		$sql = $this->payroll_model->insert_pengajuan_obat($data);						
			 	}
			}else if($method == 'update'){
				$sql = $this->payroll_model->update_flag_pengajuan_obat($data);
			}else if($method == 'delete'){
				$sql = $this->payroll_model->delete_pengajuan_obat($data);
			}else{
				$sql = "";
			}


		 	if ($sql == true){
				$output=array('output'=>'true');	
			}else{
				if ($r_output == 'golongan') {
					$output=array('output'=>'golongan');
				}else if ($r_output == 'masakerja') {
					$output=array('output'=>'masakerja');
				}else if ($r_output == 'lasttrans') {
					$output=array('output'=>'lasttrans');
				}else{
					$output=array('output'=>'false');	
				}
									
			}
		 		
		}else{
			$output=array('output'=>'approved');
		}
		echo json_encode($output);
	}

	public function detail_pengajuanobat(){
		$datax['no_transaksi'] = str_replace('_','/',$this->uri->segment(3));
		if($this->session->userdata('logged_in','npk')){			
			$ppHd = $this->payroll_model->list_pengajuan_obat($datax);
			foreach ($ppHd as $ppH){
				$data['kode_pt'] = $ppH->kode_pt;
				$data['no_transaksi'] =  $ppH->no_transaksi;
				$data['nama_pt'] =  $ppH->nama_pt;
				$data['kode_pengobatan'] =  $ppH->kode_pengobatan;
				$data['nama_pengobatan'] =  $ppH->nama_pengobatan;
				$data['kode_npk1'] =  $ppH->no_npk;
				$data['nama1'] =  $ppH->nama_karyawan;
				$data['kode_golongan'] =  $ppH->golongan;
				$data['nama_golongan'] =  $ppH->nama_golongan;
				$data['plafond'] =  $ppH->plafond;
				$data['nilai'] =  $ppH->nilai;
				$data['tgl_surat'] =  $ppH->tgl_transaksi;
				$data['kode_npk2'] =  $ppH->npk_atasan;
				$data['nama2'] =  $ppH->nama_atasan;
				$data['keterangan'] =  $ppH->keterangan;
				$data['h_flag'] =  $ppH->flag;
				$nilai=0;
				$qry = $this->payroll_model->getrealisasiPengobatan($data,$nilai);
				$data['realisasi'] = $nilai;
			}

			$data['view'] = "payroll/form_pengajuan_obat.php";
			$data['sideMenu'] = "menu/menupayroll.php";

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function cetak_pengajuan_obat(){
    	$this->load->library('fpdf');
    	if(empty($_POST)){
    		$data['no_transaksi'] = str_replace('_','/',$this->uri->segment(3));
    	}else{
    		$data['no_transaksi'] = $this->input->post('no_transaksi');	
    	}
    	
    	$data['result'] = $this->payroll_model->list_pengajuan_obat($data);

    	if ($data['result'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->view('payroll/laporan/cetak_pengajuan_obat',$data);
    	}
    }

    public function get_bonus(){
    	if(empty($_POST)) {
    		$data['kode_pt']=$this->uri->segment(3);
    		$data['is_pp']='1';
    	} else {
    		$data['kode_pt'] = $this->input->post('kode_pt');
    	}
		$sql = $this->payroll_model->list_bonus_thr($data);
		$output=array('data'=>$sql );
		echo json_encode($output);
			
	}

    public function get_pengobatan(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$sql = $this->payroll_model->list_pengajuan_obat($data);
		$output=array('data'=>$sql );
		echo json_encode($output);
			
	}

	public function cetak_bonus(){
    	$this->load->library('fpdf');
    	if (empty($_POST)){ 
    		$data['no_transaksi'] = str_replace('_', '/', $this->uri->segment(3)) ;
    	} else {
	    	$data['export'] = $this->input->post('export');
	    	$data['kode_pt'] = $this->input->post('kode_pt');
	    	$data['nama_pt'] = $this->input->post('nama_pt');
	    	$data['no_npk'] = $this->input->post('kode_npk1');
	    	$data['npk_atasan'] = $this->input->post('npk_atasan');
	    	$data['bulan']= $this->input->post('bulan');
	    	$data['tahun']= $this->input->post('tahun');
	    	$data['no_transaksi']= $this->input->post('no_transaksi');
	    	$data['status']= $this->input->post('status');
	    	$data['status_gaji']= $this->input->post('status_gaji');
	    	$data['tipe'] = $this->input->post('tipe');
	    }	
    	$data['heading'] = $this->laporan_payroll_model->firstLevelBonus($data);
		$data['detail'] = $this->laporan_payroll_model->secondLevelBonus($data);

		$data['judul'] = 'Rekap Bonus/THR';
		

    	if ($data['heading'] == false || $data['detail'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		if($data['tipe'] == 1) {
    			$this->load->view('payroll/laporan/bonusReport',$data);
    		} else {
    			$this->load->view('payroll/bonusPdf',$data);
    		}
    	}
    }

    public function cetak_klaim_pengobatan(){
    	$this->load->library('fpdf');
    	$data['kode_pt'] = $this->input->post('kode_pt');
    	$data['nama_pt'] = $this->input->post('nama_pt');
    	$data['no_npk'] = $this->input->post('kode_npk1');
    	$data['periode1']= $this->input->post('periode1');
    	$data['periode2']= $this->input->post('periode2');
    	$data['no_transaksi']= $this->input->post('no_transaksi');
    	$data['kode_pengobatan']= $this->input->post('kode_pengobatan');

    	$data['result'] = $this->laporan_payroll_model->firstlevelObat($data);

    	if ($data['result'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->view('payroll/laporan/obatPdf',$data);
    	}
    }

    public function setup_ptkp(){
		if($this->session->userdata('logged_in','npk')){
			$data['view'] = "payroll/setup_ptkp.php";
			$data['sideMenu'] = "menu/menuPayroll.php";
			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function get_ptkp(){
		$sql = $this->payroll_model->list_ptkp();
		$output=array('data'=>$sql );
		echo json_encode($output);
			
	}

	public function setup_ptkpPost(){
		$method = $this->input->post('method');
		$data['n_wp'] = $this->input->post('n_wp');
		$data['n_anak'] = $this->input->post('n_anak');
		$data['n_kawin'] = $this->input->post('n_kawin');

		$sql = $this->payroll_model->ptkpPost($data);

	 	if ($sql == true){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');	
								
		}
		echo json_encode($output);
	}

	public function setup_ump(){
		if($this->session->userdata('logged_in','npk')){
			$data['view'] = "payroll/setup_ump.php";
			$data['sideMenu'] = "menu/menuPayroll.php";
			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function get_ump(){
		$data['kode_pt']=$this->input->post('kode_pt');
		$sql = $this->payroll_model->list_ump($data);
		$output=array('data'=>$sql );
		echo json_encode($output);
			
	}

	public function setup_umpPost(){
		$method = $this->input->post('method');
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['nilai'] = $this->input->post('nilai');

		$sql = $this->payroll_model->umpPost($data);

	 	if ($sql == true){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');	
								
		}
		echo json_encode($output);
	}

	public function cuti_besar(){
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
			$data['tgl_posting']='true';
			$data['results'] = $this->payroll_model->list_cuti_besar($data,$batas,$start,$filter);
			$data['count'] = $this->payroll_model->list_cuti_besar($data,null,null,$filter);
			$jmldata = count($data['count']);

			$data['view'] = "payroll/cuti_besar.php";
			$data['sideMenu'] = "menu/menuPayroll.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function form_cuti_besar(){
		if($this->session->userdata('logged_in','npk')){
			$data['view'] = "payroll/form_cuti_besar.php";
			$data['sideMenu'] = "menu/menuPayroll.php";
			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function get_penerimaCutiBesar(){
		$param['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->payroll_model->list_penerimaCutiBesar($param);
		$data = $output=array('data'=>$data);
		echo json_encode($output);
	}

	public function rpt_cuti_besar(){
    	$this->load->library('fpdf');
    	$data['kode_pt'] = $this->input->post('kode_pt');
    	$data['no_npk'] = $this->input->post('kode_npk1');
    	$data['periode_awal']= $this->input->post('periode1');
    	$data['periode_akhir']= $this->input->post('periode2');
    	$data['no_transaksi']= $this->input->post('no_transaksi');
    	

    	$data['heading'] = $this->laporan_payroll_model->firstLevelCB($data);
		

    	if ($data['heading'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->view('payroll/cutibesarPdf',$data);
    	}
    }
	/*tambahan biodata*/
	public function list_pengalaman(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['kode_npk'] = $this->input->post('kode_npk');
		$data = $this->payroll_model->list_pengalaman($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_pengalaman(){
		$method = $this->input->post('method');
		$param['kode_pt'] = $this->input->post('kode_pt');
		$param['kode_npk'] = $this->input->post('kode_npk');
		$param['awal'] = $this->input->post('awal');
		$param['akhir'] = $this->input->post('akhir');
		$param['nama_perusahan'] = $this->input->post('nama_perusahan');
		$param['nama_jabatan'] = $this->input->post('nama_jabatan');

		$status="";
		if ($method == 'insert:all') {
			$result = $this->payroll_model->model_proses_pengalaman($param);
		}else if($method == 'delete'){
			$result = $this->payroll_model->model_delete_pengalaman($param,$status);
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

	public function list_keluarga(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['kode_npk'] = $this->input->post('kode_npk');
		$data = $this->payroll_model->list_keluarga($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_keluarga(){
		$method = $this->input->post('method');
		$param['kode_pt'] = $this->input->post('kode_pt');
		$param['kode_npk'] = $this->input->post('kode_npk');
		$param['nama'] = $this->input->post('nama');
		$param['tempat_lahir'] = $this->input->post('tempat_lahir');
		$param['tgl_lahir'] = $this->input->post('tgl_lahir');
		$param['status'] = $this->input->post('status');
		$param['umur'] = $this->input->post('umur');
		// echo "Apa ini : ";
		// print_r($param['umur']);
		// die();
		$status="";
		if ($method == 'insert:all') {
			$result = $this->payroll_model->model_proses_keluarga($param);
		}else if($method == 'delete'){
			$result = $this->payroll_model->model_delete_keluarga($param,$status);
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

	/*pragma mark jenis training*/
	public function setup_jenis_training(){
		$data['site'] = $this->accounting_model->fetch_site_data();
		$data['detail'] = $this->payroll_model->list_jenis_training();
		$data['view'] = "payroll/setup_jenis_training.php";
		$data['sideMenu'] = "menu/menuPayroll.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function list_jenis_training(){
		$data = $this->payroll_model->list_jenis_training();
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_jenis_training(){
		$method = $this->input->post('method');
		$param['kode_training'] = $this->input->post('kode_training');
		$param['kode_hidden'] = $this->input->post('kode_hidden');
		$param['nama_training'] = $this->input->post('nama_training');

		$status="";

		if ($method == 'insert:all') {
			$result = $this->payroll_model->proses_jenis_training($param,$status);
		}else if($method == 'insert:row'){
			$result = $this->payroll_model->insert_jenis_training($param,$status);
		}else if($method == 'update'){
			$result = $this->payroll_model->update_jenis_training($param,$status);
		}else if($method == 'hapus'){
			$result = $this->payroll_model->hapus_jenis_training($param,$status);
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

	public function cetak_jenis_training(){
    	$this->load->library('fpdf');
    	$data['result'] = $this->payroll_model->report_jenis_training();

    	if ($data['result'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->view('payroll/laporan/laporan_jenis_trainingPDF',$data);
    	}
    }


    /*pragma mark trans training*/
    public function trans_training_karyawan(){
		$data['view'] = "payroll/trans_training_karyawan.php";
		$data['sideMenu'] = "menu/menuPayroll.php";

		$this->load->view('mainmenu',$data);
	}

	public function detail_training_karyawan(){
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


		$jmldata=$this->payroll_model->record_count_training_karyawan($filter);
		$data['results'] = $this->payroll_model->fetch_data_training_karyawan($batas,$start,$filter);

		$data['view'] = "payroll/detail_training_karyawan.php";
		$data['sideMenu'] = "menu/menuPayroll.php";
		$data['jmlhalaman']=ceil($jmldata/$batas);

		$this->load->view('mainmenu',$data); 	
	}

	public function proses_training_karyawan(){
		$method = $this->input->post('method');
		$param['kode_pt'] = $this->input->post('kode_pt');
		$param['kode_npk1'] = $this->input->post('kode_npk1');
		$param['kode_npk2'] = $this->input->post('kode_npk2');
		$param['kode_training'] = $this->input->post('kode_training');
		$param['tgl_periode1'] = $this->input->post('tgl_periode1');
		$param['tgl_periode2'] = $this->input->post('tgl_periode2');
		$param['kode_sertifikasi'] = $this->input->post('kode_sertifikasi');
		$param['penyelenggara'] = $this->input->post('penyelenggara');
		$param['tgl_sertifikasi'] = $this->input->post('tgl_sertifikasi');
		$param['tempat_sertifikasi'] = $this->input->post('tempat_sertifikasi');
		$param['kode_nilai'] = $this->input->post('kode_nilai');
		$param['sharing'] = $this->input->post('sharing');

		$status="";

		if ($method == 'insert:all') {
			$result = $this->payroll_model->proses_training_karyawan($param,$status);
		}else if($method == 'update'){
			$result = $this->payroll_model->update_training_karyawan($param,$status);
		}else if($method == 'delete'){
			$result = $this->payroll_model->hapus_training_karyawan($param,$status);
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

	public function edit_training_karyawan(){
		$data['kode_pt'] = $this->uri->segment(3);
		$data['site_id'] = $data['kode_pt'];
		$data['kode_npk1'] = $this->uri->segment(4);
		$data['kode_sertifikasi'] = $this->uri->segment(5);
		$data['site'] = $this->accounting_model->getSiteFullName($data['site_id']);
		$site_fullname = $this->accounting_model->model_list_accounting_pt_name($data);
		foreach ($site_fullname as $fullname_site){
			$data['site_fullname'] = $fullname_site->nama_pt;
		}

		$training_detail = $this->payroll_model->detail_training_karyawan($data);
		foreach ($training_detail as $detail_training){
			$data['kode_npk2'] = $detail_training->no_pic;
			$data['nama_npk1'] = $detail_training->nama1;
			$data['nama_npk2'] = $detail_training->nama2;
			$data['kode_training'] = $detail_training->kode_training;
			$data['nama_training'] = $detail_training->nama_training;

			$data['tgl_periode1'] = $detail_training->tgl_awal;
			$data['tgl_periode2'] = $detail_training->tgl_akhir;
			$data['kode_sertifikasi'] = $detail_training->no_sertifikasi;
			$data['tgl_sertifikasi'] = $detail_training->tgl_sertifikasi;
			$data['tempat_sertifikasi'] = $detail_training->tempat_sertifikasi;
			$data['penyelenggara'] = $detail_training->penyelenggara;
			$data['kode_nilai'] = $detail_training->nilai;
			$data['nama_nilai'] = $detail_training->nama_nilai;
			$data['sharing'] = $detail_training->sharing;
			$data['h_flag'] = $detail_training->flag;
		}
		$data['view'] = "payroll/trans_training_karyawan.php";
		$data['sideMenu'] = "menu/menuPayroll.php";

		$this->load->view('mainmenu',$data);
	}


	public function cetak_training_karyawan(){
    	$this->load->library('fpdf');

    	$tipe = $this->input->post('tipe');
    	$param['kode_pt'] = $this->input->post('kode_pt');
    	$data['export'] = $this->input->post('export');
    	$param['kode_npk1'] = $this->input->post('kode_npk1');
    	$param['kode_status'] = $this->input->post('kode_status');
    	$param['kode_training'] = $this->input->post('kode_training');
    	$param['kode_kelompok1'] = $this->input->post('kode_kelompok1');
    	$param['kode_kelompok2'] = $this->input->post('kode_kelompok2');
    	$param['kode_kelompok3'] = $this->input->post('kode_kelompok3');
    	$param['periode1'] = $this->input->post('periode1');
    	$param['periode2'] = $this->input->post('periode2');


    	if ($tipe == '2') {
    		$data['result'] = $this->payroll_model->report_training_jabatan($param);
	    	if ($data['result'] == false) {
	    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
	    	}else{
	    		$this->load->view('payroll/laporan/laporan_training_jabatanPDF',$data);
	    	}
    	}else{
    		$data['result'] = $this->payroll_model->report_training_karyawan($param);
	    	if ($data['result'] == false) {
	    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
	    	}else{
	    		$this->load->view('payroll/laporan/laporan_training_karyawanPDF',$data);	
	    	}
    	}
    }

    public  function cetakBonus(){
		$this->load->library('fpdf');
		$data['no_transaksi'] = $this->input->post('no_bonus');
		
		$data['heading'] = $this->laporan_payroll_model->firstLevelBonus($data);
		$data['detail'] = $this->laporan_payroll_model->secondLevelBonus($data);

		$data['judul'] = 'Bonus / THR';
		$this->load->view('payroll/bonusPdf',$data);
	}

    public function report_training(){
		$data['view'] = "payroll/report_training.php";
		$data['sideMenu'] = "menu/menuPayroll.php";

		$this->load->view('mainmenu',$data);
	}

	public function report_bonus(){
		$data['view'] = "payroll/report_bonus.php";
		$data['sideMenu'] = "menu/menuPayroll.php";

		$this->load->view('mainmenu',$data);
	}

	public function report_klaim_pengobatan(){
		$data['view'] = "payroll/report_klaim_pengobatan.php";
		$data['sideMenu'] = "menu/menuPayroll.php";

		$this->load->view('mainmenu',$data);
	}


























	
































































































































































































































































































































































	//pragma mark ojt mentoring
	public function setup_ojt_mentoring(){
		$data['site'] = $this->accounting_model->fetch_site_data();
		$data['view'] = "payroll/setup_ojt_mentoring.php";
		$data['sideMenu'] = "menu/menuPayroll.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function list_ojt_mentoring(){
		$data['kode_departemen'] = $this->input->post('kode_departemen');
		$data = $this->payroll_model->list_ojt_mentoring($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_ojt_mentoring(){
		$method = $this->input->post('method');
		$param['kode_departemen'] = $this->input->post('kode_departemen');
		$param['kode_ojt'] = $this->input->post('kode_ojt');
		$param['kode_hidden'] = $this->input->post('kode_hidden');
		$param['nama_ojt'] = $this->input->post('nama_ojt');

		$status="";

		if ($method == 'insert:all') {
			$result = $this->payroll_model->proses_ojt_mentoring($param,$status);
		}else if($method == 'insert:row'){
			$result = $this->payroll_model->insert_ojt_mentoring($param,$status);
		}else if($method == 'update'){
			$result = $this->payroll_model->update_ojt_mentoring($param,$status);
		}else if($method == 'hapus'){
			$result = $this->payroll_model->hapus_ojt_mentoring($param,$status);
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

	public function report_ojt(){
		$data['view'] = "payroll/report_ojt.php";
		$data['sideMenu'] = "menu/menuPayroll.php";

		$this->load->view('mainmenu',$data);
	}

	public function cetak_ojt_mentoring(){
    	$this->load->library('fpdf');
    	$data['result'] = $this->payroll_model->report_ojt_mentoring();

    	if ($data['result'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->view('payroll/laporan/laporan_ojt_mentoringPDF',$data);
    	}
    }


    //pragma mark ojt karyawan
    public function trans_ojt_karyawan(){
		$data['view'] = "payroll/trans_ojt_karyawan.php";
		$data['sideMenu'] = "menu/menuPayroll.php";

		$this->load->view('mainmenu',$data);
	}

	public function detail_ojt_karyawan(){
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


		$jmldata=$this->payroll_model->record_count_ojt_karyawan($filter);
		$data['results'] = $this->payroll_model->fetch_data_ojt_karyawan($batas,$start,$filter);

		$data['view'] = "payroll/detail_ojt_karyawan.php";
		$data['sideMenu'] = "menu/menuPayroll.php";
		$data['jmlhalaman']=ceil($jmldata/$batas);

		$this->load->view('mainmenu',$data); 	
	}

	public function proses_ojt_karyawan(){
		$method = $this->input->post('method');
		$param['kode_pt'] = $this->input->post('kode_pt');
		$param['kode_npk1'] = $this->input->post('kode_npk1');
		$param['kode_npk2'] = $this->input->post('kode_npk2');
		$param['kode_departemen'] = $this->input->post('kode_departemen');
		$param['tgl_awal'] = $this->input->post('tgl_awal');
		$param['tgl_akhir'] = $this->input->post('tgl_akhir');
		

		$param['tgl_ojt'] = $this->input->post('tgl_ojt');
		$param['kode_hiddena'] = $this->input->post('kode_hiddena');

		$param['kode_ojt'] = $this->input->post('kode_ojt');
		$param['kode_hiddenb'] = $this->input->post('kode_hiddenb');

		$param['nilai_ojt'] = $this->input->post('nilai_ojt');
		$param['status_nilai'] = $this->input->post('status_nilai');

		$status="";


		if ($method == 'insert:all') {
			$result = $this->payroll_model->proses_ojt_karyawan($param,$status);
		}else if($method == 'insert:row'){
			$result = $this->payroll_model->insert_ojt_karyawan($param,$status);
		}else if($method == 'update'){
			$result = $this->payroll_model->update_ojt_karyawan($param,$status);
		}else if($method == 'hapus'){
			$result = $this->payroll_model->hapus_ojt_karyawan($param,$status);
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

	public function edit_ojt_karyawan(){
		$data['kode_pt'] = $this->uri->segment(3);
		$data['site_id'] = $data['kode_pt'];
		$data['kode_npk1'] = $this->uri->segment(4);
		$data['kode_departemen'] = $this->uri->segment(5);
		$data['tgl_awal'] = str_replace('_','/',$this->uri->segment(6));
		$data['tgl_akhir'] = str_replace('_','/',$this->uri->segment(7));
		$data['site'] = $this->accounting_model->getSiteFullName($data['site_id']);
		$site_fullname = $this->accounting_model->model_list_accounting_pt_name($data);
		foreach ($site_fullname as $fullname_site){
			$data['site_fullname'] = $fullname_site->nama_pt;
		}

		$ojt_heading = $this->payroll_model->heading_ojt_karyawan($data);
		foreach ($ojt_heading as $heading_ojt){
			$data['kode_departemen'] = $heading_ojt->kode_departemen;
			$data['nama_departemen'] = $heading_ojt->nama_departemen;
			$data['kode_npk2'] = $heading_ojt->no_penilai;
			$data['nama_npk1'] = $heading_ojt->nama1;
			$data['nama_npk2'] = $heading_ojt->nama2;
			$data['h_flag'] = $heading_ojt->flag;
		}

		$data['countDetail']=0;
		$data['detail'] = $this->payroll_model->detail_ojt_karyawan($data);
		if ($data['detail']){
			$data['countDetail'] =count($data['detail'] );	
		}

		$data['view'] = "payroll/trans_ojt_karyawan.php";
		$data['sideMenu'] = "menu/menuPayroll.php";

		$this->load->view('mainmenu',$data);
	}

	public function list_ojt_karyawan(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['kode_npk'] = $this->input->post('kode_npk');
		$data['kode_departemen'] = $this->input->post('kode_departemen');
		$data['tgl_awal'] = $this->input->post('tgl_awal');
		$data['tgl_akhir'] = $this->input->post('tgl_akhir');
		$data = $this->payroll_model->list_ojt_karyawan($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function cetak_ojt_karyawan(){
    	$this->load->library('fpdf');
    	$tipe = $this->input->post('tipe');
    	$param['kode_pt'] = $this->input->post('kode_pt');
    	$param['kode_npk1'] = $this->input->post('kode_npk1');
    	$param['kode_departemen'] = $this->input->post('kode_departemen');
    	$param['kode_jabatan'] = $this->input->post('kode_kelompok2');
    	$param['tgl_awal'] = $this->input->post('tgl_awal');
    	$param['tgl_akhir'] = $this->input->post('tgl_akhir');
    	


    	if ($tipe == '2') {
    		$data['result'] = $this->payroll_model->report_training_jabatan($param);
	    	if ($data['result'] == false) {
	    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
	    	}else{
	    		$this->load->view('payroll/laporan/laporan_training_jabatanPDF',$data);
	    	}
    	}else{
    		$data['result'] = $this->payroll_model->report_ojt_karyawan($param);
	    	if ($data['result'] == false) {
	    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
	    	}else{
	    		$this->load->view('payroll/laporan/laporan_ojt_karyawanPDF',$data);
	    	}
    	}   	
    }


	//pragma mark KPI
	public function setup_kpi(){
		$data['site'] = $this->accounting_model->fetch_site_data();
		$data['view'] = "payroll/setup_kpi.php";
		$data['sideMenu'] = "menu/menuPayroll.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function list_kpi(){
		$data['kode_jabatan'] = $this->input->post('kode_jabatan');
		$data = $this->payroll_model->list_kpi($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_kpi(){
		$method = $this->input->post('method');
		$param['kode_jabatan'] = $this->input->post('kode_jabatan');
		$param['kode_kpi'] = $this->input->post('kode_kpi');
		$param['kode_hidden'] = $this->input->post('kode_hidden');
		$param['nama_kpi'] = $this->input->post('nama_kpi');

		$status="";

		if ($method == 'insert:all') {
			$result = $this->payroll_model->proses_kpi($param,$status);
		}else if($method == 'insert:row'){
			$result = $this->payroll_model->insert_kpi($param,$status);
		}else if($method == 'update'){
			$result = $this->payroll_model->update_kpi($param,$status);
		}else if($method == 'hapus'){
			$result = $this->payroll_model->hapus_kpi($param,$status);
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


	//pragma penilaian karya
	public function setup_penilaian_karya(){
		$data['site'] = $this->accounting_model->fetch_site_data();
		$data['view'] = "payroll/setup_penilaian_karya.php";
		$data['sideMenu'] = "menu/menuPayroll.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function list_penilaian_karya(){
		$data['kode_departemen'] = $this->input->post('kode_departemen');
		$data['tahun'] = $this->input->post('tahun');
		$data = $this->payroll_model->list_penilaian_karya($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_penilaian_karya(){
		$method = $this->input->post('method');
		$param['kode_departemen'] = $this->input->post('kode_departemen');
		$param['tahun'] = $this->input->post('tahun');
		$param['kode_penilaian'] = $this->input->post('kode_penilaian');
		$param['kode_hidden'] = $this->input->post('kode_hidden');
		$param['nama_penilaian'] = $this->input->post('nama_penilaian');

		$status="";

		if ($method == 'insert:all') {
			$result = $this->payroll_model->proses_penilaian_karya($param,$status);
		}else if($method == 'insert:row'){
			$result = $this->payroll_model->insert_penilaian_karya($param,$status);
		}else if($method == 'update'){
			$result = $this->payroll_model->update_penilaian_karya($param,$status);
		}else if($method == 'hapus'){
			$result = $this->payroll_model->hapus_penilaian_karya($param,$status);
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

	

	public function cetak_penilaian_karya(){
    	$this->load->library('fpdf');
    	$data['result'] = $this->payroll_model->report_penilaian_karya();

    	if ($data['result'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->view('payroll/laporan/laporan_penilaian_karyaPDF',$data);
    	}
    }

	//pragma kategori penialian
	public function setup_kategori_karya(){
		$data['site'] = $this->accounting_model->fetch_site_data();
		$data['view'] = "payroll/setup_kategori_penilaian.php";
		$data['sideMenu'] = "menu/menuPayroll.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function list_kategori_karya(){
		$data['tahun'] = $this->input->post('tahun');
		$data['lokasi'] = $this->input->post('kode_lokasi');
		
		$data = $this->payroll_model->list_kategori_karya($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_kopi_dari(){
		$data['tahun'] = $this->input->post('tahun');
		$data['lokasi'] = $this->input->post('kode_lokasi');
		$data['kode_kat'] = $this->input->post('kode_kat');

		$result = $this->payroll_model->proses_kopi_dari($data);
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'fail');
		}
		echo json_encode($output);
	}

	public function proses_kategori_karya(){
		$method = $this->input->post('method');
		$param['lokasi'] = $this->input->post('kode_lokasi');
		$param['tahun'] = $this->input->post('tahun');
		$param['id'] = $this->input->post('id');
		$param['kode_kategori'] = $this->input->post('kode_kategori');
		$param['kode_hidden'] = $this->input->post('kode_hidden');
		$param['nama_kategori'] = $this->input->post('nama_kategori');
		$param['awal'] = $this->input->post('awal');
		$param['akhir'] = $this->input->post('akhir');
		$param['kategori'] = $this->input->post('kategori');


		$status="";

		if ($method == 'insert:all') {
			$result = $this->payroll_model->proses_kategori_karya($param,$status);
		}else if($method == 'insert:row'){
			$result = $this->payroll_model->insert_kategori_karya($param,$status);
		}else if($method == 'update'){
			$result = $this->payroll_model->update_kategori_karya($param,$status);
		}else if($method == 'hapus'){
			$result = $this->payroll_model->hapus_kategori_karya($param,$status);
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

	public function cetak_kategori_karya(){
    	$this->load->library('fpdf');
    	$param['lokasi'] = $this->input->post('kode_lokasi');
    	$param['tahun'] = $this->input->post('tahun');
    	$data['result'] = $this->payroll_model->report_kategori_karya($param);

    	if ($data['result'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->view('payroll/laporan/laporan_kategori_penilaianPDF',$data);
    	}
    }

	//pragma mark penilaian karya
    public function trans_penilaian_karya_karyawan(){
		$data['view'] = "payroll/trans_penilaian_karya_karyawan.php";
		$data['sideMenu'] = "menu/menuPayroll.php";

		$this->load->view('mainmenu',$data);
	}

	// public function detail_penilaian_karya_karyawan(){
	// 	$batas=10;//items per page


	// 	$ispage = $this->uri->segment(3);	
	// 	$date = $this->uri->segment(4);
	// 	$status = $this->uri->segment(5);		

	// 	$filter['date'] = $this->input->post('input-date');
	// 	/*baru */
	// 	if (empty($_POST['filter'])){
	// 		$filter['search'] = strtoupper($this->uri->segment(4));
	// 	}else{
	// 		$filter['search'] = strtoupper($this->input->post('filter'));	
	// 	}
	
	// 	$data['search'] = $filter['search']; 
	// 	/*end */
	// 	if($ispage != ""){
	//         $data['page'] = $ispage;
	// 		$start = ($ispage-1)*$batas;
	// 	}
	// 	else {
	// 		$data['page'] = 1;
	// 		$start = 0;
	// 	}


	// 	$jmldata=$this->payroll_model->record_count_penilaian_karya_karyawan($filter);
	// 	$data['results'] = $this->payroll_model->fetch_data_penilaian_karya_karyawan($batas,$start,$filter);

	// 	$data['view'] = "payroll/detail_penilaian_karya_karyawan.php";
	// 	$data['sideMenu'] = "menu/menuPayroll.php";
	// 	$data['jmlhalaman']=ceil($jmldata/$batas);

	// 	$this->load->view('mainmenu',$data); 	
	// }

	public function list_penilaian_karya_karyawan(){
		$param['kode_pt'] = $this->input->post('kode_pt');
    	$param['kode_npk1'] = $this->input->post('kode_npk1');
    	$param['kode_departemen'] = $this->input->post('kode_departemen');
    	$param['tgl_pk'] = $this->input->post('tgl_pk');
    	$param['bulan'] = $this->input->post('bulan');
    	$param['tahun'] = $this->input->post('tahun');
		$data = $this->payroll_model->list_penilaian_karya_karyawan($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_penilaian_karya_karyawan(){
		$method = $this->input->post('method');
		$param['kode_pt'] = $this->input->post('kode_pt');
		$param['kode_npk1'] = $this->input->post('kode_npk1');
		$param['kode_npk2'] = $this->input->post('kode_npk2');
		$param['tgl_pk'] = $this->input->post('tgl_pk');
		$param['bulan'] = $this->input->post('bulan');
		$param['tahun'] = $this->input->post('tahun');


		$param['kode_pk'] = $this->input->post('kode_pk');
		$param['kode_hidden'] = $this->input->post('kode_hidden');
		$param['nilai_pk'] = $this->input->post('nilai_pk');

		$status="";

		if ($method == 'insert:all') {
			$result = $this->payroll_model->proses_penilaian_karya_karyawan($param,$status);
		}else if($method == 'insert:row'){
			$result = $this->payroll_model->insert_penilaian_karya_karyawan($param,$status);
		}else if($method == 'update'){
			$result = $this->payroll_model->update_penilaian_karya_karyawan($param,$status);
		}else if($method == 'hapus'){
			$result = $this->payroll_model->hapus_penilaian_karya_karyawan($param,$status);
		}else if($method == 'delete'){
			$result = $this->payroll_model->delete_penilaian_karya_karyawan($param,$status);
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

	public function proses_nilai(){
    	$this->load->library('fpdf');
    	$param['kode_kategori'] = $this->input->post('kode_jabatan');
    	$param['tahun'] = $this->input->post('tahun');
    	$param['nilai1'] = $this->input->post('hasil1');

    	$data = $this->payroll_model->proses_nilai($param);
		$output=array('data'=>$data);
		echo json_encode($output);
    }

	public function report_penilaian_karya_karyawan(){
		$data['view'] = "payroll/report_penilaian_karya_karyawan.php";
		$data['sideMenu'] = "menu/menuPayroll.php";

		$this->load->view('mainmenu',$data);
	}

	public function cetak_penilaian_karya_karyawan(){
    	$this->load->library('fpdf');
    	$tipe = $this->input->post('tipe');
    	$param['kode_pt'] = $this->input->post('kode_pt');
    	$param['export'] = $this->input->post('export');
    	$data['export'] = $this->input->post('export');
    	$param['kode_npk1'] = $this->input->post('kode_npk1');
    	$param['kode_departemen'] = $this->input->post('kode_departemen');
    	$param['tgl_pk'] = $this->input->post('tgl_pk');
    	$param['bulan'] = $this->input->post('bulan');
    	$param['tahun'] = $this->input->post('tahun');
    	$param['kode_direktorat'] = $this->input->post('kode_kelompok1');
    	$param['kode_divisi'] = $this->input->post('kode_kelompok2');
    	$param['kode_departemen'] = $this->input->post('kode_kelompok3');
    	$param['kode_bagian'] = $this->input->post('kode_kelompok4');
    	$param['kode_jabatan'] = $this->input->post('kode_kelompok5');


    	if ($tipe == 'report#3') {
    		$data['result'] = $this->payroll_model->report_penilaian_karya_karyawan($param);
	    	if ($data['result'] == false) {
	    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
	    	}else{
	    		$this->load->view('payroll/laporan/laporan_rekap_penilaian_karyaPDF',$data);
	    	}
    	}else{
    		$param['result'] = $this->payroll_model->report_penilaian_karya_karyawan($param);    		
    		if ($param['result'] == false) {
	    		$this->load->view('global/laporan/laporan_kosongPDF',$param);
	    	}else{
	    		$this->load->view('payroll/laporan/laporan_penilaian_karya_karyawanPDF',$param);
	    	}
    	}   	
    }

    public function list_jnsobat(){
		$datax['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->payroll_model->master_jnsobat($datax);		
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function update_flag_jnsobat(){
		$result = $this->payroll_model->update_jnsobat_flag();
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	public function jnsobat_post(){

		$data['sync'] = $this->input->post('sync');

		$dataDetail = array(
			'kode' => $this->input->post('kode'),
			'hid_kode'=> $this->input->post('hid_kode'),
			'nama'=> $this->input->post('nama'),
			'periode'=> $this->input->post('periode'),
			'start'=> $this->input->post('start')
		);	

	 	$sql = $this->payroll_model->insert_jnsobat($data,$dataDetail);	

		if ($sql == true){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
			
		}		
	
		echo json_encode($output);
	}

	public function jnsobat_delete_detail(){
	    $data['kode_pengobatan'] = $this->input->post('id1');
	    
	    $result = $this->payroll_model->delete_detail_jnsobat($data);


	    if ($result){
	      $output=array('output'=>'true');  
	    }else{
	      $output=array('output'=>'false');

	    }
	    echo json_encode($output);
	  }

	  public function plafond_pengobatan(){
		$data['site'] = $this->accounting_model->fetch_site_data();
		$data['view'] = "payroll/plafond_pengobatan.php";
		$data['sideMenu'] = "menu/menuPayroll.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function list_plfobat(){
		$datax['kode_pengobatan'] = $this->input->post('kode_pengobatan');
		$data = $this->payroll_model->master_plfobat($datax);		
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function update_flag_plfobat(){
		$data['kode_pengobatan'] =$this->input->post('id1');
		$result = $this->payroll_model->update_plfobat_flag($data);
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	public function plfobat_insert(){

		$data['sync'] = $this->input->post('sync');
		$data['kode_pengobatan'] = $this->input->post('jns_obat');
		$dataDetail = array(
			'golongan' => $this->input->post('kode_golongan'),
			'hid_golongan'=> $this->input->post('kode_hidden'),
			'nilai'=> $this->input->post('nilai')
		);	

	 	$sql = $this->payroll_model->insert_plfobat($data,$dataDetail);	

		if ($sql == true){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
			
		}		
	
		echo json_encode($output);
	}

	public function plfobat_delete_detail(){
	    $data['kode_golongan'] = $this->input->post('id1');
	    $data['kode_pengobatan'] = $this->input->post('id_heading');

	    
	    $result = $this->payroll_model->delete_detail_plfobat($data);


	    if ($result){
	      $output=array('output'=>'true');  
	    }else{
	      $output=array('output'=>'false');

	    }
	    echo json_encode($output);
	  }

	public function get_lastcutibesar(){
		if($this->session->userdata('logged_in','npk')){
			$data['kode_pt'] = $this->input->post('kode_pt');
			$this->payroll_model->model_last_cutiBesar($data);
		}else{
			$this->load->view('index');
		}
	}

	public function proses_cuti_besar(){
		$method = $this->input->post('method');
		$param['kode_pt'] = $this->input->post('kode_pt');
		$param['lokasi'] = $this->input->post('optionStatus');
		$param['no_transaksi'] = $this->input->post('no_transaksi');
		$param['no_npk'] = $this->input->post('kode_npk1');
		$param['npk_atasan'] = $this->input->post('kode_npk2');
		$param['tgl_transaksi'] = $this->input->post('tanggal');
		$param['periode_awal'] = $this->input->post('periode_awal');
		$param['periode_akhir'] = $this->input->post('periode_akhir');
		$param['total'] = $this->tool_model->getAmount($this->input->post('total'));
		$param['gapok'] = $this->tool_model->getAmount($this->input->post('gapok'));
		$param['pengali'] = $this->tool_model->getAmount($this->input->post('pengali'));
		$param['keterangan'] = $this->tool_model->save($this->input->post('keterangan'));
		$param['npk_setuju'] = $this->input->post('npk_setuju');

		$status="";
		$cek_approval = $this->tool_model->cek_approval($param['no_transaksi']);
		if($cek_approval){
			if ($method == 'insert:all') {
				$result = $this->payroll_model->proses_cuti_besar($param,$status);
			}else if($method == 'update'){
				$result = $this->payroll_model->update_cuti_besar($param,$status);
			}else if($method == 'delete'){
				$result = $this->payroll_model->delete_cuti_besar($param,$status);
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

	public function detail_cutiBesar(){
		$datax['no_transaksi'] = str_replace('_','/',$this->uri->segment(3));
		if($this->session->userdata('logged_in','npk')){			
			$ppHd = $this->payroll_model->list_cuti_besar($datax);
			foreach ($ppHd as $ppH){
				$data['kode_pt'] = $ppH->kode_pt;
				$data['no_transaksi'] =  $ppH->no_transaksi;
				$data['nama_pt'] =  $ppH->nama_pt;
				$data['kode_npk1'] =  $ppH->no_npk;
				$data['nama1'] =  $ppH->nama_karyawan;
				$data['gaji_pokok'] =  $ppH->gaji_pokok;
				$data['pengali'] =  $ppH->pengali;
				$data['total'] =  $ppH->total;
				$data['tgl_transaksi'] =  $ppH->tgl_transaksi;
				$data['kode_npk2'] =  $ppH->npk_atasan;
				$data['nama2'] =  $ppH->nama_atasan;
				$data['keterangan'] =  $ppH->keterangan;
				$data['periode_awal'] =  $ppH->periode_awal;
				$data['periode_akhir'] =  $ppH->periode_akhir;
				$data['terbilang'] =  $this->tool_model->to_text($ppH->total);
				$data['h_flag'] =  $ppH->flag;
			}

			$data['view'] = "payroll/form_cuti_besar.php";
			$data['sideMenu'] = "menu/menupayroll.php";

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function cetak_cuti_besar(){
    	$this->load->library('fpdf');

    	if (empty($_POST)) {
    		$data['no_transaksi'] = str_replace('_','/',$this->uri->segment(3));
			
    	}else{    		
    		$data['no_transaksi'] = $this->input->post('no_transaksi');

		}
    	
    	$data['result'] = $this->payroll_model->list_cuti_besar($data);

    	if ($data['result'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->view('payroll/laporan/cetak_cuti_besar',$data);
    	}
    }

    public function report_cuti_besar(){
		$data['view'] = "payroll/report_cuti_besar.php";
		$data['sideMenu'] = "menu/menuPayroll.php";

		$this->load->view('mainmenu',$data);
	}

	public function get_cuti_besar(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$sql = $this->payroll_model->list_cuti_besar($data);
		$output=array('data'=>$sql );
		echo json_encode($output);
			
	}






























































































































































































































































































































































































    //pragma mark saldo cuti
    public function setup_saldo_cuti(){
		$data['site'] = $this->accounting_model->fetch_site_data();
		$data['view'] = "payroll/setup_cuti.php";
		$data['sideMenu'] = "menu/menuPayroll.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function list_saldo_cuti(){
		$data['kode_pt'] = $this->input->post('kode_pt');			
		$data = $this->payroll_model->list_saldo_cuti($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_saldo_cuti(){
		$method = $this->input->post('method');
		$param['kode_pt'] = $this->input->post('kode_pt');
		$status="";

		if ($method == 'single') {
			$result = $this->payroll_model->proses_saldo_cuti($param,$status);
		}else if($method == 'all'){
			$result = $this->payroll_model->proses_saldo_cuti_semua($param,$status);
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

	public function cetak_saldo_cuti(){
    	$this->load->library('fpdf');
    	$tipe = $this->input->post('tipe');
    	$param['kode_pt'] = $this->input->post('kode_pt');

    	$data['result'] = $this->payroll_model->report_saldo_cuti($param);
    	if ($data['result'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->view('payroll/laporan/laporan_saldo_cutiPDF',$data);
    	}  	
    }


    //pragma mark transaksi cuti
    public function trans_cuti_karyawan(){
		$data['site'] = $this->accounting_model->fetch_site_data();
		$data['view'] = "payroll/trans_cuti_karyawan.php";
		$data['sideMenu'] = "menu/menuPayroll.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function list_periode_cuti(){
		$param['kode_npk'] = $this->input->post('kode_npk1');
		$data = $this->payroll_model->list_periode_cuti($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_last_cuti(){
		$param['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->payroll_model->model_last_cuti($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function calculate_cuti(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['kode_npk1'] = $this->input->post('kode_npk1');	
		$data['tgl_awal'] = $this->input->post('tgl_awal');	
		$data['tgl_akhir'] = $this->input->post('tgl_akhir');				
		$data = $this->payroll_model->calculate_cuti($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function detail_cuti_karyawan(){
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


		$jmldata=$this->payroll_model->record_count_cuti_karyawan($filter);
		$data['results'] = $this->payroll_model->fetch_data_cuti_karyawan($batas,$start,$filter);

		$data['view'] = "payroll/detail_cuti_karyawan.php";
		$data['sideMenu'] = "menu/menuPayroll.php";
		$data['jmlhalaman']=ceil($jmldata/$batas);

		$this->load->view('mainmenu',$data); 	
	}

	public function proses_cuti_karyawan(){
		$method = $this->input->post('method');
		$param['kode_pt'] = $this->input->post('kode_pt');
		$param['lokasi'] = $this->input->post('optionStatus');
		$param['kode_surat'] = $this->input->post('kode_surat');
		$param['kode_npk1'] = $this->input->post('kode_npk1');
		$param['kode_npk2'] = $this->input->post('kode_npk2');
		$param['tgl_surat'] = $this->input->post('tgl_surat');
		$param['keterangan'] = $this->tool_model->save($this->input->post('keterangan'));

		$param['tgl_awal'] = $this->input->post('tgl_awal');
		$param['tgl_akhir'] = $this->input->post('tgl_akhir');
		$param['jumlah_cuti'] = $this->input->post('jumlah_hari');
		$param['sts_cuti'] = $this->input->post('sts_cuti');
		
		$param['npk_setuju'] = $this->input->post('npk_setuju');

		$status="";
		$kurang_stok_cb = false;
		$belum_cb = false;
		$cek_approval = $this->tool_model->cek_approval($param['kode_surat']);

		if(trim($param['sts_cuti']) == 'CUTI BESAR') {
			$saldo_cuti_besar = $this->db->get_where('payroll.saldo_cuti', array('kode_pt' => $param['kode_pt'],
																				 'no_npk' => $param['kode_npk1'], 
																				 'status_aktif' => 't', 
																				 'status_cuti' => 'CUTI BESAR'));		
			$saldo_akhir = 	$saldo_cuti_besar->row()->saldo_akhir;
			if($saldo_cuti_besar->num_rows() <= 0) {
				$belum_cb = true;
			}

			if($param['jumlah_cuti'] > $saldo_akhir) {
				$kurang_stok_cb = true;
			}
		}

		if($belum_cb == true) {
			$output=array('output'=>'Saldo Cuti Besar Belum Ada/Sudah Habis');
		} else {
			 if($kurang_stok_cb == true) {
			 	$output=array('output'=>'Saldo Cuti Besar Tidak Mencukupi');	
			 } else {
			 	if($cek_approval){
					if ($method == 'insert:all') {
						$result = $this->payroll_model->proses_cuti_karyawan($param,$status);
					}else if($method == 'update'){
						$result = $this->payroll_model->update_cuti_karyawan($param,$status);
					}else if($method == 'hapus'){
						$result = $this->payroll_model->hapus_cuti_karyawan($param,$status);
					}else if($method == 'delete'){
						$result = $this->payroll_model->delete_cuti_karyawan($param,$status);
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
			 }	 
		} 
		echo json_encode($output);
	}

	public function edit_cuti_karyawan(){
		$data['kode_pt'] = $this->uri->segment(3);
		$data['site_id'] = $data['kode_pt'];
		$data['no_transaksi'] = str_replace('_','/',$this->uri->segment(4));
		$data['site'] = $this->accounting_model->getSiteFullName($data['site_id']);
		$site_fullname = $this->accounting_model->model_list_accounting_pt_name($data);
		foreach ($site_fullname as $fullname_site){
			$data['site_fullname'] = $fullname_site->nama_pt;
		}

		$cuti_detail = $this->payroll_model->heading_cuti_karyawan($data);
		foreach ($cuti_detail as $detail_cuti){
			$data['tgl_surat'] = $detail_cuti->tgl_surat;
			$data['kode_npk1'] = $detail_cuti->kode_npk1;
			$data['kode_npk2'] = $detail_cuti->kode_npk2;
			$data['nama1'] = $detail_cuti->nama1;
			$data['nama2'] = $detail_cuti->nama2;
			$data['keterangan'] = $detail_cuti->keterangan;
			$data['kode_dept'] = $detail_cuti->kode_dept;
			$data['kode_jabatan'] = $detail_cuti->kode_jabatan;
			$data['nama_departemen'] = $detail_cuti->nama_departemen;
			$data['nama_jabatan'] = $detail_cuti->nama_jabatan;
			$data['h_flag'] = $detail_cuti->flag;
			$data['npk_setuju'] = $detail_cuti->kode_npk3;
			$data['nama_setuju'] = $detail_cuti->nama3;
			$data['tgl_awal'] = $detail_cuti->tgl_awal;
			$data['tgl_akhir'] = $detail_cuti->tgl_akhir;
			$data['jumlah_hari'] = $detail_cuti->jumlah_hari;
			$data['sts_cuti'] = $detail_cuti->sts_cuti;
		}

		$data['view'] = "payroll/trans_cuti_karyawan.php";
		$data['sideMenu'] = "menu/menuPayroll.php";


		$this->load->view('mainmenu',$data);
	}

	public function cetak_cuti_karyawan(){
    	$this->load->library('fpdf');
    	if(empty($_POST)){
    		$param['kode_pt'] = $this->uri->segment(3);
    		$param['kode_surat'] = str_replace('_','/',$this->uri->segment(4));
    	}else{
    		$param['kode_pt'] = $this->input->post('kode_pt');
    		$param['kode_surat'] = $this->input->post('kode_surat');
    	}
    	
    	$data['result'] = $this->payroll_model->report_cuti_karyawan($param);

    	if ($data['result'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->view('payroll/laporan/laporan_cuti_karyawanPDF',$data);
    	}
    }

    public function list_surat(){
		$param['kode_pt'] = $this->input->post('kode_pt');
		$param['kode_npk1'] = $this->input->post('kode_npk1');
		$param['jenis_surat'] = $this->input->post('optionStatus');
		$data = $this->payroll_model->list_surat($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

    public function report_cuti_ijin(){
		$data['view'] = "payroll/report_cuti_ijin.php";
		$data['sideMenu'] = "menu/menuPayroll.php";

		$bio = $this->db->get_where('payroll.master_biodata',array('kode_dept' => 'HCD','lokasi' => '1','no_npk' => $this->session->userdata['logged_in']['npk']));

		if($bio->num_rows() > 0) {
			$data['is_hcd'] = '1';
		} else {
			$data['is_hcd'] = '0';
			if($this->session->userdata['session_hak']['is_admin'] == 't') {
				$data['is_hcd'] = '1';
			}
		}

		$this->load->view('mainmenu',$data);
	}

	public function cetak_cuti_ijin(){
    	$this->load->library('fpdf');
    	$param['kode_pt'] = $this->input->post('kode_pt');
    	$param['kode_surat'] = $this->input->post('kode_surat');
    	$param['kode_npk1'] = $this->input->post('kode_npk1');
    	$param['periode1'] = $this->input->post('periode1');
    	$param['periode2'] = $this->input->post('periode2');
    	$param['periode3'] = $this->input->post('periode3');
    	$param['periode4'] = $this->input->post('periode4');
    	$param['lokasi'] = $this->input->post('optionLokasi');
    	$param['tahun'] = $this->input->post('periode_tahun');
    	$param['jenis_surat'] = $this->input->post('optionStatus');
    	$param['sts_cuti'] = trim($this->input->post('sts_cuti'));

    	$data['export'] = $this->input->post('export'); 
    	
    	if ($param['jenis_surat'] == '1') {
    		$data['judul'] = " Report Ijin ";
    		$data['result'] = $this->payroll_model->report_ijin($param);
    		if ($data['result'] == false) {
    			$this->load->view('global/laporan/laporan_kosongPDF',$data);
	    	}else{
	    		$this->load->view('payroll/laporan/laporan_ijinPDF',$data);
	    	}
    		
    	} else if ($param['jenis_surat'] == '2') {
    		if($param['sts_cuti'] == 'CUTI BESAR') {
    			$data['judul'] = " Report Cuti Besar";
    		} else {
    			$data['judul'] = " Report Cuti Tahunan";
    		}
    		$data['result'] = $this->payroll_model->report_cuti($param);
    		if ($data['result'] == false) {
    			$this->load->view('global/laporan/laporan_kosongPDF',$data);
	    	}else{
	    		$this->load->view('payroll/laporan/laporan_cutiPDF',$data);
	    	}	
    	} else if ($param['jenis_surat'] == '3') {
    		$data['judul'] = " Report Cuti Bersama ";
    		$data['result'] = $this->payroll_model->report_cuti_bersama($param);
    		if ($data['result'] == false) {
    			$this->load->view('global/laporan/laporan_kosongPDF',$data);
	    	}else{
	    		$this->load->view('payroll/laporan/laporan_cuti_bersama',$data);
	    	}	
    	} else if ($param['jenis_surat'] == '4') {
    		$data['judul'] = " Report Penyesuaian Cuti ";
    		$data['result'] = $this->payroll_model->report_adj_cuti($param);
    		if ($data['result'] == false) {
    			$this->load->view('global/laporan/laporan_kosongPDF',$data);
	    	}else{
	    		$this->load->view('payroll/laporan/laporan_penyesuaian_cuti',$data);
	    	}	
    	} else if ($param['jenis_surat'] == '5') {
    		if($param['sts_cuti'] == 'CUTI BESAR') {
    			$data['judul'] = " Report History Cuti Besar";
    		} else {
    			$data['judul'] = " Report History Cuti Tahunan";
    		}
    		
    		$data['heading'] = $this->payroll_model->report_cuti_heading($param);
    		$data['cuti'] = $this->payroll_model->report_cuti_history($param);
    		$data['cuti_bersama'] = $this->payroll_model->report_cuti_bersama($param);
    		$data['adj_cuti'] = $this->payroll_model->report_adj_cuti($param);
    		if ($data['heading'] == false) {
    			$this->load->view('global/laporan/laporan_kosongPDF',$data);
	    	}else{
	    		$this->load->view('payroll/laporan/laporan_history_cuti',$data);
	    	}	
    	} else {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}
    }

    //pragma mark transaksi ijin
    public function trans_ijin_karyawan(){
		$data['site'] = $this->accounting_model->fetch_site_data();
		$data['view'] = "payroll/trans_ijin_karyawan.php";
		$data['sideMenu'] = "menu/menuPayroll.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function get_last_ijin(){
		$param['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->payroll_model->model_last_ijin($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function detail_ijin_karyawan(){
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

		$jmldata=$this->payroll_model->record_count_ijin_karyawan($filter);
		$data['results'] = $this->payroll_model->fetch_data_ijin_karyawan($batas,$start,$filter);

		$data['view'] = "payroll/detail_ijin_karyawan.php";
		$data['sideMenu'] = "menu/menuPayroll.php";
		$data['jmlhalaman']=ceil($jmldata/$batas);

		$this->load->view('mainmenu',$data); 	
	}

	public function proses_ijin_karyawan(){
		$method = $this->input->post('method');
		$param['kode_pt'] = $this->input->post('kode_pt');
		$param['lokasi'] = $this->input->post('optionStatus');
		$param['kode_surat'] = $this->input->post('kode_surat');
		$param['kode_npk1'] = $this->input->post('kode_npk1');
		$param['kode_npk2'] = $this->input->post('kode_npk2');
		$param['tgl_surat'] = $this->input->post('tgl_surat');
		$param['tgl_awal'] = $this->input->post('tgl_awal');
		$param['tgl_akhir'] = $this->input->post('tgl_akhir');
		$param['keterangan'] = $this->input->post('keterangan');
		$param['jumlah_hari'] = $this->input->post('jumlah_hari');
		$param['npk_setuju'] = $this->input->post('npk_setuju');
		$status="";

		$cek_approval = $this->tool_model->cek_approval($param['kode_surat']);
		if($cek_approval){
			if ($method == 'insert:all') {
				$result = $this->payroll_model->proses_ijin_karyawan($param,$status);
			}else if($method == 'update'){
				$result = $this->payroll_model->update_ijin_karyawan($param,$status);
			}else if($method == 'delete'){
				$result = $this->payroll_model->delete_ijin_karyawan($param,$status);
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

	public function edit_ijin_karyawan(){
		$data['kode_pt'] = $this->uri->segment(3);
		$data['site_id'] = $data['kode_pt'];
		$data['no_transaksi'] = str_replace('_','/',$this->uri->segment(4));
		$data['site'] = $this->accounting_model->getSiteFullName($data['site_id']);
		$site_fullname = $this->accounting_model->model_list_accounting_pt_name($data);
		foreach ($site_fullname as $fullname_site){
			$data['site_fullname'] = $fullname_site->nama_pt;
		}

		$ijin_detail = $this->payroll_model->detail_ijin_karyawan($data);
		foreach ($ijin_detail as $detail_ijin){
			$data['tgl_surat'] = $detail_ijin->tgl_surat;
			$data['tgl_awal'] = $detail_ijin->tgl_awal;
			$data['tgl_akhir'] = $detail_ijin->tgl_akhir;
			$data['kode_npk1'] = $detail_ijin->kode_npk1;
			$data['kode_npk2'] = $detail_ijin->kode_npk2;
			$data['npk_setuju'] = $detail_ijin->kode_npk3;
			$data['nama1'] = $detail_ijin->nama1;
			$data['nama2'] = $detail_ijin->nama2;
			$data['nama_setuju'] = $detail_ijin->nama3;
			$data['jumlah_hari'] = $detail_ijin->jumlah_hari;
			$data['keterangan'] = $detail_ijin->keterangan;
			$data['kode_dept'] = $detail_ijin->kode_dept;
			$data['kode_jabatan'] = $detail_ijin->kode_jabatan;
			$data['nama_departemen'] = $detail_ijin->nama_departemen;
			$data['nama_jabatan'] = $detail_ijin->nama_jabatan;
			$data['h_flag'] = $detail_ijin->flag;
		}


		$data['view'] = "payroll/trans_ijin_karyawan.php";
		$data['sideMenu'] = "menu/menuPayroll.php";


		$this->load->view('mainmenu',$data);
	}

	public function cetak_ijin_karyawan(){
    	$this->load->library('fpdf');

    	if(empty($_POST)){
    		$param['kode_pt'] = $this->uri->segment(3);
    		$param['kode_surat'] = str_replace('_','/',$this->uri->segment(4));
    	}else{
    		$param['kode_pt'] = $this->input->post('kode_pt');
    		$param['kode_surat'] = $this->input->post('kode_surat');	
    	}
    	
    	$data['result'] = $this->payroll_model->report_ijin_karyawan($param);

    	if ($data['result'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->view('payroll/laporan/laporan_ijin_karyawanPDF',$data);
    	}
    }

    //pragma mark setup jenis benefit
	public function setup_jenis_benefit(){
		$data['site'] = $this->accounting_model->fetch_site_data();
		$data['detail'] = $this->payroll_model->list_jenis_benefit();
		$data['view'] = "payroll/setup_jenis_benefit.php";
		$data['sideMenu'] = "menu/menuPayroll.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function list_jenis_benefit(){
		$data = $this->payroll_model->list_jenis_benefit();
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function list_jenis_benefit_golongan(){
		$param['kode_golongan'] = $this->input->post('kode_golongan');
		$data = $this->payroll_model->list_jenis_benefit_golongan($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_jenis_benefit(){
		$method = $this->input->post('method');
		$param['kode_benefit'] = $this->input->post('kode_benefit');
		$param['kode_hidden'] = $this->input->post('kode_hidden');
		$param['nama_benefit'] = $this->input->post('nama_benefit');
		$param['keterangan'] = $this->input->post('keterangan');
		$status="";

		if ($method == 'insert:all') {
			$result = $this->payroll_model->proses_jenis_benefit($param,$status);
		}else if($method == 'insert:row'){
			$result = $this->payroll_model->insert_jenis_benefit($param,$status);
		}else if($method == 'update'){
			$result = $this->payroll_model->update_jenis_benefit($param,$status);
		}else if($method == 'hapus'){
			$result = $this->payroll_model->hapus_jenis_benefit($param,$status);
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

	public function cetak_jenis_benefit(){
    	$this->load->library('fpdf');
    	$data['result'] = $this->payroll_model->report_jenis_benefit();

    	if ($data['result'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->view('payroll/laporan/laporan_jenis_benefitPDF',$data);
    	}
    }

    //pragma mark benefit golongan
	public function setup_golongan_benefit(){
		$data['site'] = $this->accounting_model->fetch_site_data();
		$data['view'] = "payroll/setup_golongan_benefit.php";
		$data['sideMenu'] = "menu/menuPayroll.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function list_golongan_benefit(){
		$data['kode_benefit'] = $this->input->post('kode_benefit');
		$data = $this->payroll_model->list_golongan_benefit($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_golongan_benefit(){
		$method = $this->input->post('method');
		$param['kode_benefit'] = $this->input->post('kode_benefit');
		$param['kode_golongan'] = $this->input->post('kode_golongan');
		$param['kode_hidden'] = $this->input->post('kode_hidden');
		$param['tahun'] = $this->input->post('tahun');

		$status="";

		if ($method == 'insert:all') {
			$result = $this->payroll_model->proses_golongan_benefit($param,$status);
		}else if($method == 'insert:row'){
			$result = $this->payroll_model->insert_golongan_benefit($param,$status);
		}else if($method == 'update'){
			$result = $this->payroll_model->update_golongan_benefit($param,$status);
		}else if($method == 'hapus'){
			$result = $this->payroll_model->hapus_golongan_benefit($param,$status);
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

	public function cetak_golongan_benefit(){
    	$this->load->library('fpdf');
    	$data['result'] = $this->payroll_model->report_golongan_benefit();


    	if ($data['result'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->view('payroll/laporan/laporan_benefit_golonganPDF',$data);
    	}
    }

    //pragma mark transaksi benefit
    public function trans_benefit_karyawan(){
		$data['site'] = $this->accounting_model->fetch_site_data();
		$data['view'] = "payroll/trans_benefit_karyawan.php";
		$data['sideMenu'] = "menu/menuPayroll.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function get_last_benefit(){
		$param['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->payroll_model->model_last_benefit($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function detail_benefit_karyawan(){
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


		$jmldata=$this->payroll_model->record_count_benefit_karyawan($filter);
		$data['results'] = $this->payroll_model->fetch_data_benefit_karyawan($batas,$start,$filter);

		$data['view'] = "payroll/detail_benefit_karyawan.php";
		$data['sideMenu'] = "menu/menuPayroll.php";
		$data['jmlhalaman']=ceil($jmldata/$batas);

		$this->load->view('mainmenu',$data); 	
	}

	public function proses_benefit_karyawan(){
		$method = $this->input->post('method');
		$param['kode_pt'] = $this->input->post('kode_pt');
		$param['lokasi'] = $this->input->post('optionStatus');
		$param['kode_surat'] = $this->input->post('kode_surat');
		$param['kode_npk1'] = $this->input->post('kode_npk1');
		$param['kode_npk2'] = $this->input->post('kode_npk2');
		$param['kode_golongan'] = $this->input->post('kode_golongan');
		$param['tgl_surat'] = $this->input->post('tgl_surat');
		$param['kode_benefit'] = $this->input->post('kode_benefit');
		$param['keterangan'] = $this->input->post('keterangan');
		$status="";

		$cek_approval = $this->tool_model->cek_approval($param['kode_surat']);
		if($cek_approval){
			if ($method == 'insert:all') {
				$result = $this->payroll_model->proses_benefit_karyawan($param,$status);
			}else if($method == 'update'){
				$result = $this->payroll_model->update_benefit_karyawan($param,$status);
			}else if($method == 'delete'){
				$result = $this->payroll_model->delete_benefit_karyawan($param,$status);
			}else{
				$result = "";
			}


			if ($result){
				$output=array('output'=>'true');	
			}else{
				if($status == "not-elegible"){
					$output=array('output'=>'not-elegible');
				}else if($status == "date-elegible"){
					$output=array('output'=>'date-elegible');
				}else{
					$output=array('output'=>'fail');
				}
			}
		}else{
			$output=array('output'=>'approved');
		}
		echo json_encode($output);
	}


	public function edit_benefit_karyawan(){
		$data['kode_pt'] = $this->uri->segment(3);
		$data['site_id'] = $data['kode_pt'];
		$data['no_transaksi'] = str_replace('_','/',$this->uri->segment(4));
		$data['site'] = $this->accounting_model->getSiteFullName($data['site_id']);
		$site_fullname = $this->accounting_model->model_list_accounting_pt_name($data);
		foreach ($site_fullname as $fullname_site){
			$data['site_fullname'] = $fullname_site->nama_pt;
		}

		$benefit_detail = $this->payroll_model->detail_benefit_karyawan($data);
		foreach ($benefit_detail as $detail_benefit){
			$data['tgl_surat'] = $detail_benefit->tgl_surat;
			$data['kode_benefit'] = $detail_benefit->kode_benefit;
			$data['nama_benefit'] = $detail_benefit->nama_benefit;
			$data['kode_npk1'] = $detail_benefit->kode_npk1;
			$data['kode_npk2'] = $detail_benefit->kode_npk2;
			$data['nama1'] = $detail_benefit->nama1;
			$data['nama2'] = $detail_benefit->nama2;
			$data['keterangan'] = $detail_benefit->keterangan;
			$data['kode_departemen'] = $detail_benefit->kode_dept;
			$data['kode_golongan'] = $detail_benefit->kode_golongan;
			$data['nama_departemen'] = $detail_benefit->nama_departemen;
			$data['nama_golongan'] = $detail_benefit->nama_golongan;
			$data['h_flag'] = $detail_benefit->flag;
		}
		$data['view'] = "payroll/trans_benefit_karyawan.php";
		$data['sideMenu'] = "menu/menuPayroll.php";


		$this->load->view('mainmenu',$data);
	}

	public function report_benefit_karyawan(){
		$data['view'] = "payroll/report_benefit_karyawan.php";
		$data['sideMenu'] = "menu/menuPayroll.php";

		$this->load->view('mainmenu',$data);
	}

	public function list_benefit_karyawan(){
		$param['kode_pt'] = $this->input->post('kode_pt');
		$param['kode_npk1'] = $this->input->post('kode_npk1');
		$data = $this->payroll_model->list_benefit_karyawan($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function cetak_benefit_karyawan(){
    	$this->load->library('fpdf');

    	$param['data'] = $this->input->post('export');

    	if(empty($_POST)){
    		$param['kode_pt'] = $this->uri->segment(3);
    		$param['kode_surat'] = str_replace('_','/',$this->uri->segment(4));
    		$modul = $this->uri->segment(5);
    	}else{
    		$param['kode_pt'] = $this->input->post('kode_pt');
    		$param['kode_surat'] = $this->input->post('kode_surat');
    		$modul = $this->input->post('modul');
    	}
    	
    	
    	$param['kode_sk'] = $this->input->post('kode_sk');
    	$param['kode_npk1'] = $this->input->post('kode_npk1');
    	$param['periode1'] = $this->input->post('periode1');
    	$param['periode2'] = $this->input->post('periode2');
    	$param['lokasi'] = $this->input->post('optionLokasi');
    	$param['kode_benefit'] = $this->input->post('kode_benefit');
    	$tipe = $this->input->post('tipe');
    	


    	if ($modul == 'report#1') {
    		if ($tipe == 'report#1') {
	    		$data['result'] = $this->payroll_model->report_benefit_karyawan($param);
	    		if ($data['result'] == false) {
	    			$this->load->view('global/laporan/laporan_kosongPDF',$data);
		    	}else{
		    		$this->load->view('payroll/laporan/laporan_benefit_karyawanPDF',$data);
		    	}
			}else{
	    		$data['result'] = $this->payroll_model->rekap_benefit_karyawan($param);
				if ($data['result'] == false) {
	    			$this->load->view('global/laporan/laporan_kosongPDF',$data);
		    	}else{
		    		$this->load->view('payroll/laporan/laporan_rekap_benefitPDF',$data);
		    	}
			}
    	}else{
    		$data['result'] = $this->payroll_model->report_benefit_karyawan($param);
			if ($data['result'] == false) {
				$this->load->view('global/laporan/laporan_kosongPDF',$data);
			}else{
				$this->load->view('payroll/laporan/surat_benefitPDF',$data);
			}
    	}
    	
    		
    	
    }

    //pragma mark trans aktivitas harian
    public function detail_transaksi_harian(){
		if(!$this->session->userdata('logged_in','npk')){
			$this->load->view('index');
			return;
		}
		$tgl = function($v) {
			$d = DateTime::createFromFormat('!Y-m-d', (string) $v);
			return ($d && $d->format('Y-m-d') === $v) ? $v : '';
		};
		$g = function($k) { return trim((string) $this->input->get($k)); };
		// tautan lama: detail_transaksi_harian/{halaman}/{cari}
		$cari = $g('cari') !== '' ? $g('cari') : (string) $this->input->post('filter');
		if ($cari === '' && $this->uri->segment(4)) $cari = urldecode($this->uri->segment(4));
		$f = array(
			'pt'     => preg_match('/^[\w.-]{1,10}$/', $g('pt')) ? $g('pt') : '',
			'dari'   => $tgl($g('dari')),
			'sampai' => $tgl($g('sampai')),
			'status' => in_array($g('status'), array('1','2','3'), true) ? $g('status') : '',
			'cari'   => mb_substr(trim($cari), 0, 60),
			'urut'   => $g('urut') == 'tanggal' ? 'tanggal' : 'input',
		);
		$per = in_array((int) $g('per'), array(10, 20, 50, 100)) ? (int) $g('per') : 20;
		$hal = max(1, (int) ($g('hal') !== '' ? $g('hal') : $this->uri->segment(3)));

		$data['filter']  = $f;
		$data['ringkas'] = $this->payroll_model->ringkas_daftar_harian($f);
		$data['per']     = $per;
		$data['halaman'] = min($hal, max(1, (int) ceil($data['ringkas']->jumlah / $per)));
		$data['results'] = $this->payroll_model->daftar_harian($f, $per, ($data['halaman'] - 1) * $per);
		$data['daftar_pt'] = $this->payroll_model->pt_daftar_harian();

		$data['judul'] = 'Daftar Transaksi Aktivitas Harian';
		$data['view'] = "payroll/detail_transaksi_harian.php";
		$data['sideMenu'] = "menu/menuPayroll.php";
		$this->load->view('mainmenu',$data);
	}

	public function trans_harian_karyawan(){
		$data['site'] = $this->accounting_model->fetch_site_data();
		$data['judul'] = 'Transaksi Aktivitas Harian';
		$data['view'] = "payroll/trans_harian_karyawan.php";
		$data['sideMenu'] = "menu/menuPayroll.php";

		$this->load->view('mainmenu',$data);
	}

	public function list_kemandoran(){
		$param['kode_pt'] = $this->input->post('kode_pt');
		$param['lokasi'] = $this->input->post('optionLokasi');
		$param['status_gaji'] = $this->input->post('status_gaji');
		$param['tgl_register'] = $this->input->post('tgl_register');

		$data = $this->payroll_model->list_kemandoran($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function list_absensi(){
		$data = $this->payroll_model->list_absensi();
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function check_transaksi_karyawan(){
		$param['kode_pt'] = $this->input->post('kode_pt');
		$param['kode_mandor'] = $this->input->post('kode_mandor');	
		$param['tgl_transaksi'] = $this->input->post('tgl_transaksi');

		$data = $this->payroll_model->check_transaksi_karyawan($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function check_hk_harian(){
		$param['kode_npk'] = $this->input->post('kode_npk');
		$param['tgl_transaksi'] = $this->input->post('tgl_transaksi');
		$param['mandor'] = $this->input->post('mandor');
		$param['kode_pt'] = $this->input->post('kode_pt');

		$data = $this->payroll_model->check_hk_harian($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function list_mandor_detail(){
		$param['kode_pt'] = $this->input->post('kode_pt');
		$param['kode_mandor'] = $this->input->post('kode_mandor');	
		$param['tgl_transaksi'] = $this->input->post('tgl_transaksi');
		// print_r($param);
		// die();

		$data = $this->payroll_model->list_mandor_detail($param);
		$output = array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_harian_karyawan(){
		$method                   = $this->input->post('method');
		$param['kode_pt']         = $this->input->post('kode_pt');
		$param['kode_mandor']     = $this->input->post('kode_mandor');
		$param['tgl_register']    = $this->input->post('tgl_register');
		$param['status_gaji']     = '2';
		$param['optionLokasi']    = $this->input->post('optionLokasi');
		$param['lokasi']          = $this->input->post('lokasi');
		
		$param['kode_npk']        = $this->input->post('kode_npk');
		$param['kode_hiddena']    = $this->input->post('kode_hiddena');
		$param['mandor_asal']     = $this->input->post('mandor_asal');
		
		$param['kode_lokasi']     = $this->input->post('kode_lokasi');
		$param['kode_hiddenb']    = $this->input->post('kode_hiddenb');
		
		$param['kode_tm']         = $this->input->post('kode_tm');
		$param['kode_hiddend']    = $this->input->post('kode_hiddend');
		$param['bulan_tanam']     = $this->input->post('bulan_tanam');
		$param['tahun_tanam']     = $this->input->post('tahun_tanam');
		$param['periode_panen']   = $this->input->post('periode_panen');
		
		$param['kode_akt']        = $this->input->post('kode_akt');
		$param['kode_hiddenc']    = $this->input->post('kode_hiddenc');
		$param['keterangan']      = $this->input->post('keterangan');
		
		$param['kode_absen']      = $this->input->post('kode_absen');
		$param['jumlah_hk']       = $this->input->post('jumlah_hk');
		$param['nilai_total']     = $this->input->post('nilai_total');
		$param['fisik_hk']        = $this->input->post('fisik_hk');
		$param['satuan']          = $this->input->post('satuan');
		$param['masuk']           = $this->input->post('masuk');
		$param['pulang']          = $this->input->post('pulang');
		$param['nilai_lembur']    = $this->input->post('nilai_lembur');
		$param['nilai_premi']     = $this->input->post('nilai_premi');
		$param['nilai_puding']    = $this->input->post('nilai_puding');
		$param['nilai_jabatan']   = $this->input->post('nilai_jabatan');
		$param['nilai_makan']     = $this->input->post('nilai_makan');
		$param['nilai_transport'] = $this->input->post('nilai_transport');
		$param['nilai_lain']      = $this->input->post('nilai_lain');
		$param['kode_skb']        = $this->input->post('kode_skb');
		$param['kode_barcode']    = $this->input->post('kode_barcode');
		$param['harga']           = $this->input->post('harga');
		$param['fisik_barang']    = $this->input->post('fisik_barang');
		$param['nilai_pinalti']   = $this->input->post('nilai_pinalti');
		//DATA TEKNIK
		$param['kode_asset']      = $this->input->post('kode_asset');
		$param['hm_awal']         = $this->input->post('hm_awal');
		$param['hm_akhir']        = $this->input->post('hm_akhir');
		$param['hasil_hm']        = $this->input->post('hasil_hm');
		$param['jam_awal']        = $this->input->post('jam_awal');
		$param['jam_akhir']       = $this->input->post('jam_akhir');
		$param['total_jam']       = $this->input->post('total_jam');
		
		$param['kode_npk1']       = $this->input->post('no_npk1');
		$param['kode_npk2']       = $this->input->post('no_npk2');
		$param['kode_npk3']       = $this->input->post('no_npk3');
		$param['kode_npk4']       = $this->input->post('no_npk4');
		$param['total']           = $this->input->post('total');
		$param['luas']            = $this->input->post('luas');
		$param['jenis_akt']       = $this->input->post('jenis_akt');

		$status="";

		// $status='';

		$table="payroll.transaksi_aktifitas_heading";
		$field_trans="tgl_register";
		$field_posting="tgl_posting_jurnal";
		$tgl_trans = $param['tgl_register'];
		$kode_pt = $param['kode_pt'];
		$cek_post = $this->tool_model->cek_posting($table,$field_posting,$field_trans,$tgl_trans,$kode_pt);
		if($cek_post){

			$no_transaksi = $param['kode_pt'].$param['kode_mandor'].$param['tgl_register'].'-2';
			$cek_approval = $this->tool_model->cek_approval($no_transaksi);
			if($cek_approval){

				if ($method == 'insert:all') {

					$result = $this->payroll_model->proses_harian_karyawan($param,$status);
				}else if($method == 'insert:row'){
					$result = $this->payroll_model->insert_harian_karyawan($param,$status);
				}else if($method == 'update'){
					$result = $this->payroll_model->update_harian_karyawan($param,$status);
				}else if($method == 'hapus'){
					$result = $this->payroll_model->hapus_harian_karyawan($param,$status);
				}else if($method == 'delete'){
					$result = $this->payroll_model->delete_harian_karyawan($param,$status);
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
		}else{
			$output=array('output'=>'not_post');
		}
		echo json_encode($output);
	}

	public function edit_harian_karyawan(){
		$data['kode_pt'] = $this->uri->segment(3);
		$data['kode_mandor'] = $this->uri->segment(4);
		$data['tgl_transaksi'] = str_replace('_','/',$this->uri->segment(5));
		$data['site_id'] = $data['kode_pt'];
        $data['site'] = $this->accounting_model->getSiteFullName($data['site_id']);
		$site_fullname = $this->accounting_model->model_list_accounting_pt_name($data);
		foreach ($site_fullname as $fullname_site){
			$data['site_fullname'] = $fullname_site->nama_pt;
		}

		$harian_heading = $this->payroll_model->harian_heading($data);
		foreach ($harian_heading as $heading_harian){
			$dt = new DateTime($heading_harian->tgl_register);
			$data['tgl_register'] = $dt->format('d/m/Y');

			$data['npk_mandor'] = $heading_harian->npk_mandor;
			$data['nama_mandor'] = $heading_harian->nama_mandor;
			$data['lokasi'] = $heading_harian->lokasi;
			$data['kode_dept'] = $heading_harian->kode_dept;
			$data['nama_dept'] = $heading_harian->nama_dept;

			$data['status_gaji'] = $heading_harian->status_gaji;
			$data['nama_gaji'] = $heading_harian->nama_gaji;
			$data['total'] = $heading_harian->total;
			$data['h_flag'] = $heading_harian->flag;

			$data['kode_npk1'] =  $heading_harian->kode_npk1;	
			$data['kode_npk2'] =  $heading_harian->kode_npk2;	
			$data['kode_npk3'] =  $heading_harian->kode_npk3;	
			$data['kode_npk4'] =  $heading_harian->kode_npk4;	

			$data['namanpk1']   =  $heading_harian->nama_npk1;
			$data['namanpk2']   =  $heading_harian->nama_npk2;
			$data['namanpk3']   =  $heading_harian->nama_npk3;
			$data['namanpk4']   =  $heading_harian->nama_npk4;

		}

		$data['countDetail']=0;
		$data['detail'] = $this->payroll_model->harian_detail($data);
		if ($data['detail']){
			$data['countDetail'] =count($data['detail'] );	
		}
		
		$data['judul'] = 'Transaksi Aktivitas Harian';
		$data['view'] = "payroll/trans_harian_karyawan.php";
		$data['sideMenu'] = "menu/menuPayroll.php";

		$this->load->view('mainmenu',$data);
	}

	public function cetak_harian_karyawan(){
		$this->load->library('fpdf');

		if(empty($_GET)){
			$data['site'] = $this->input->post('kode_pt');
			$data['mandor'] = $this->input->post('kode_mandor');
			$tipe = $this->uri->segment(5);
			$data['date'] = $this->input->post('tgl_register');
			$data['dept'] = $this->input->post('lokasi');	
		}else{
			$data['site'] = $this->input->get('kode_pt');
			$data['mandor'] = $this->input->get('kode_mandor');
			$tipe = $this->uri->segment(5);
			$data['date'] = $this->input->get('tgl_register');
			$data['dept'] = $this->input->get('lokasi');
			$data['is_w'] = $this->input->get('pencarian');
		}

		$data['site_name'] = $this->payroll_model->getSiteFullName($data['site']);
		//print_r($data);
		//die();
		if ($data['site_name'] == false) {
			return false;
		}else{
			$data['mandor_name'] = $this->payroll_model->getMandorFullName($data['mandor']);
			if ($data['mandor_name'] == false) {
				return false;
			}else{
				$data['result'] = $this->laporan_payroll_model->getTransAktivitasHarian($data['site'],$data['mandor'],$data['date']);
				$this->load->view('payroll/laporan/laporan_trans_aktivitasHarianPDF',$data);	
			}
		}
	}

	//pragma mark trans aktivitas bulanan
    public function detail_transaksi_bulanan(){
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

			$data['results'] = $this->payroll_model->list_transaksi_bulanan($data,$batas,$start,$filter);
			$data['count'] = $this->payroll_model->list_transaksi_bulanan($data,null,null,$filter);
			$jmldata = count($data['count']);

			$data['view'] = "payroll/detail_transaksi_bulanan.php";
			$data['sideMenu'] = "menu/menuPayroll.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function trans_bulanan_karyawan(){
		$data['site'] = $this->accounting_model->fetch_site_data();
		$data['judul'] = 'Bulanan Karyawan';
		$data['view'] = "payroll/trans_bulanan_karyawan.php";
		$data['sideMenu'] = "menu/menuPayroll.php";

		$this->load->view('mainmenu',$data);
	}

	public function check_hk_bulanan(){
		$param['kode_npk'] = $this->input->post('kode_npk');
		$param['tgl_transaksi'] = $this->input->post('tgl_transaksi');

		$data = $this->payroll_model->check_hk_bulanan($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_bulanan_karyawan(){
		$method = $this->input->post('method');
		$param['kode_pt'] = $this->input->post('kode_pt');
		$param['kode_mandor'] = $this->input->post('kode_mandor');
		$param['tgl_register'] = $this->input->post('tgl_register');
		$param['status_gaji'] = '1';
		$param['optionLokasi'] = $this->input->post('optionLokasi');
		$param['lokasi'] = $this->input->post('lokasi');
		$param['kode_npk1'] = $this->input->post('no_npk1');
		$param['kode_npk2'] = $this->input->post('no_npk2');
		$param['kode_npk3'] = $this->input->post('no_npk3');
		$param['jenis_hari'] = $this->input->post('jenis_hari');
		$param['jam_masuk']  = $this->input->post('jam_masuk');
		$param['jam_keluar'] = $this->input->post('jam_keluar');


		$param['kode_npk'] = $this->input->post('kode_npk');
		$param['kode_hiddena'] = $this->input->post('kode_hiddena');
		$param['mandor_asal'] = $this->input->post('mandor_asal');

		
		$param['kode_absen'] = $this->input->post('kode_absen');
		$param['masuk'] = $this->input->post('masuk');
		$param['pulang'] = $this->input->post('pulang');
		$param['nilai_lembur'] = $this->input->post('nilai_lembur');
		$param['nilai_transport'] = $this->input->post('nilai_transport');
		$status="";

		// print_r($param);
		// die();
		$no_transaksi = $param['kode_pt'].$param['kode_mandor'].$param['tgl_register'].'-1';
		$cek_approval = $this->tool_model->cek_approval($no_transaksi);
			if($cek_approval){
			if ($method == 'insert:all') {
				$result = $this->payroll_model->proses_bulanan_karyawan($param,$status);
			}else if($method == 'insert:row'){
				$result = $this->payroll_model->insert_bulanan_karyawan($param,$status);
			}else if($method == 'update'){
				$result = $this->payroll_model->update_bulanan_karyawan($param,$status);
			}else if($method == 'hapus'){
				$result = $this->payroll_model->hapus_bulanan_karyawan($param,$status);
			}else if($method == 'delete'){
				$result = $this->payroll_model->delete_bulanan_karyawan($param,$status);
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

	public function edit_bulanan_karyawan(){
		$data['kode_pt'] = $this->uri->segment(3);
		$data['kode_mandor'] = $this->uri->segment(4);
		$data['tgl_transaksi'] = str_replace('_','/',$this->uri->segment(5));
		$data['site_id'] = $data['kode_pt'];
        $data['site'] = $this->accounting_model->getSiteFullName($data['site_id']);
		$site_fullname = $this->accounting_model->model_list_accounting_pt_name($data);
		foreach ($site_fullname as $fullname_site){
			$data['site_fullname'] = $fullname_site->nama_pt;
		}

		$bulanan_heading = $this->payroll_model->bulanan_heading($data);
		foreach ($bulanan_heading as $heading_bulanan){
			$dt = new DateTime($heading_bulanan->tgl_register);
			$data['tgl_register'] = $dt->format('d/m/Y');

			$data['npk_mandor'] = $heading_bulanan->npk_mandor;
			$data['nama_mandor'] = $heading_bulanan->nama_mandor;
			$data['lokasi'] = $heading_bulanan->lokasi_trans;
			$data['kode_dept'] = $heading_bulanan->kode_dept;
			$data['nama_dept'] = $heading_bulanan->nama_dept;

			$data['status_gaji'] = $heading_bulanan->status_gaji;
			$data['nama_gaji'] = $heading_bulanan->nama_gaji;
			$data['total'] = $heading_bulanan->total;
			$data['h_flag'] = $heading_bulanan->flag;
			$data['kode_npk1'] =  $heading_bulanan->kode_npk1;	
			$data['kode_npk2'] =  $heading_bulanan->kode_npk2;	
			$data['kode_npk3'] =  $heading_bulanan->kode_npk3;	

			$data['namanpk1']   =  $heading_bulanan->nama_npk1;
			$data['namanpk2']   =  $heading_bulanan->nama_npk2;
			$data['namanpk3']   =  $heading_bulanan->nama_npk3;
			$data['jenis_hari']     =  $heading_bulanan->jenis_hari;
			$data['jam_masuk_kantor']    =  $heading_bulanan->jam_masuk_kantor;
			$data['jam_keluar_kantor']   =  $heading_bulanan->jam_keluar_kantor;

		}

		$data['countDetail']=0;
		$data['detail'] = $this->payroll_model->bulanan_detail($data);
		if ($data['detail']){
			$data['countDetail'] =count($data['detail'] );	
		}
		
		$data['view'] = "payroll/trans_bulanan_karyawan.php";
		$data['sideMenu'] = "menu/menuPayroll.php";

		$this->load->view('mainmenu',$data);
	}

	public function cetak_bulanan_karyawan(){
		$this->load->library('fpdf');

		if(empty($_GET)){
			$data['site'] = $this->input->post('kode_pt');
			$data['mandor'] = $this->input->post('kode_mandor');
			$tipe = $this->uri->segment(5);
			$data['date'] = $this->input->post('tgl_register');
			$data['dept'] = $this->input->post('lokasi');	
		}else{
			$data['site'] = $this->input->get('kode_pt');
			$data['mandor'] = $this->input->get('kode_mandor');
			$tipe = $this->uri->segment(5);
			$data['date'] = $this->input->get('tgl_register');
			$data['dept'] = $this->input->get('lokasi');
			$data['is_w'] = $this->input->get('pencarian');
		}

	
		$data['site_name'] = $this->payroll_model->getSiteFullName($data['site']);
		//print_r($data);
		//die();
		if ($data['site_name'] == false) {
			return false;
		}else{
			$data['mandor_name'] = $this->payroll_model->getMandorFullName($data['mandor']);
			if ($data['mandor_name'] == false) {
				return false;
			}else{
				$data['result'] = $this->laporan_payroll_model->getTransAktivitasBulanan($data['site'],$data['mandor'],$data['date']);
				$this->load->view('payroll/laporan/laporan_trans_aktivitasBulananPDF',$data);	
			}
		}
	}


	//pragma mark setup cuti tambahan
	public function setup_cuti_tambahan(){
		$data['site'] = $this->accounting_model->fetch_site_data();
		$data['detail'] = $this->payroll_model->list_cuti_tambahan();
		$data['view'] = "payroll/setup_cuti_tambahan.php";
		$data['sideMenu'] = "menu/menuPayroll.php";
	
		$this->load->view('mainmenu',$data);
	}


	public function proses_cuti_tambahan(){
		$method = $this->input->post('method');
		$param['tahun_cuti'] = $this->input->post('tahun_cuti');
		$param['kode_hidden'] = $this->input->post('kode_hidden');
		$param['bonus_cuti'] = $this->input->post('bonus_cuti');

		$status="";

		if ($method == 'insert:all') {
			$result = $this->payroll_model->proses_cuti_tambahan($param,$status);
		}else if($method == 'insert:row'){
			$result = $this->payroll_model->insert_cuti_tambahan($param,$status);
		}else if($method == 'update'){
			$result = $this->payroll_model->update_cuti_tambahan($param,$status);
		}else if($method == 'hapus'){
			$result = $this->payroll_model->hapus_cuti_tambahan($param,$status);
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

	public function cetak_cuti_tambahan(){
    	$this->load->library('fpdf');
    	$data['result'] = $this->payroll_model->report_cuti_tambahan();

    	if ($data['result'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->view('payroll/laporan/laporan_cuti_tambahanPDF',$data);
    	}
    }
	

	//pragma mark setup surat keterangan
	public function setup_surat_keterangan(){
		$data['site'] = $this->accounting_model->fetch_site_data();
		$data['detail'] = $this->payroll_model->list_surat_keterangan();
		$data['view'] = "payroll/setup_surat_keterangan.php";
		$data['sideMenu'] = "menu/menuPayroll.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function list_surat_keterangan(){
		$data = $this->payroll_model->list_surat_keterangan();
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_surat_keterangan(){
		$method = $this->input->post('method');
		$param['kode_surat'] = $this->input->post('kode_surat');
		$param['kode_hidden'] = $this->input->post('kode_hidden');
		$param['menimbang'] = $this->input->post('menimbang');
		$param['mengingat'] = $this->input->post('mengingat');
		$param['menetapkan'] = $this->input->post('menetapkan');

		// print_r($param);
		// die();																	
		$status="";

		if ($method == 'insert:all') {
			$result = $this->payroll_model->proses_surat_keterangan($param,$status);
		}else if($method == 'insert:row'){
			$result = $this->payroll_model->insert_surat_keterangan($param,$status);
		}else if($method == 'update'){
			$result = $this->payroll_model->update_surat_keterangan($param,$status);
		}else if($method == 'hapus'){
			$result = $this->payroll_model->hapus_surat_keterangan($param,$status);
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

	public function posting_all_harian_karyawan(){
    	$data['detail'] = $this->accounting_model->list_periode_akuntansi();
		$data['view'] = "payroll/posting_all_harian_karyawan.php";
		$data['sideMenu'] = "menu/menuPayroll.php";
	
		$this->load->view('mainmenu',$data);

	}

	public function post_harian_karyawan_seluruh(){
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
			$sql = $this->payroll_model->posting_harian_karyawan($param,$dataDetail,$status,$no_trans);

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


	public function form_deklarasi_perjadin(){
		if($this->session->userdata('logged_in','npk')){
			$data['view'] = "payroll/form_deklarasi_perjadin.php";
			$data['sideMenu'] = "menu/menuPayroll.php";
			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function get_perjadin(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['open'] = 'true';
		$data['approved'] = 'true';
		$data = $this->payroll_model->list_perjadin($data,null,null,null);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	public function get_last_deklarasi(){
		$data['kode_pt'] = $this->uri->segment(3);
		$data = $this->payroll_model->model_last_deklarasi($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	public function get_detail_perjadin(){
		$data['no_dl'] = $this->input->post('no_dl');
		$results = $this->payroll_model->get_perjadin_detail($data);
		$output=array('data'=>$results);
		echo json_encode($output);
	}
	
	public function deklarasi_post(){

		$data['kode_pt']=$this->input->post('site-id');
		$data['optionStatus']=$this->input->post('optionStatus');
		$data['no_dl']=$this->input->post('no_dl');
		$data['no_deklarasi']=$this->input->post('no_deklarasi');
		$data['tanggal']=$this->input->post('tanggal');
		$data['tgl_mulai']=$this->input->post('tgl_mulai');
		$data['tgl_akhir']=$this->input->post('tgl_akhir');
		$data['hari_kalender']=$this->input->post('hari_kalender');
		$data['npk_karyawan']=$this->input->post('no_npk');
		$data['npk_atasan']=$this->input->post('npk_atasan');
		$data['total_plan']=$this->tool_model->getAmount($this->input->post('tplan'));
		$data['total_real']=$this->tool_model->getAmount($this->input->post('treal'));
		$data['total_sisa']=$this->tool_model->getAmount($this->input->post('total_sisa'));
		$data['tujuan']=$this->input->post('tujuan');
		$data['kode_npk1']=$this->input->post('no_npk1');
		
		$data['hasil']=$this->input->post('hasil');
		$data['input-terbilang-id']=$this->input->post('input-terbilang-id');

		$data['sync'] = $this->input->post('sync');

		$dataDetail = array(
			'kodedl' => $this->input->post('kodedl'),
			'hid_kodedl'=> $this->input->post('hid_kodedl'),
			'item_perjadin'=> $this->input->post('item_perjadin'),
			'hid_item_perjadin'=> $this->input->post('hid_item_perjadin'),
			'qty_plan'=> $this->input->post('qty_plan'),
			'qty_real'=> $this->input->post('qty_real'),
			'satuan'=> $this->input->post('satuan'),
			'harga_plan'=> $this->input->post('harga_plan'),
			'harga_real'=> $this->input->post('harga_real'),
			'total_plan'=> $this->input->post('total_plan'),
			'total_real'=> $this->input->post('total_real'),
			'hc'=> $this->input->post('hc'),
			'kode_pt'=> $this->input->post('kode_pt_dt'),
		);	
		$cek_approval = $this->tool_model->cek_approval($data['no_deklarasi']);
		if($cek_approval){
		 	$sql = $this->payroll_model->insert_deklarasi($data,$dataDetail);	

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

		public function detail_deklarasi(){
		$datax['no_deklarasi'] = str_replace('_','/',$this->uri->segment(4));
		$data['type'] = $this->uri->segment(3);
		if($this->session->userdata('logged_in','npk')){			
			$ppHd = $this->payroll_model->list_deklarasi($datax);
			foreach ($ppHd as $ppH){
				$data['kode_pt'] = $ppH->kode_pt;
				$data['flag'] = $ppH->flag;
				$data['no_dl'] =  $ppH->no_dl;
				$data['no_deklarasi'] =  $ppH->no_deklarasi;
				$data['tanggal']   =  $ppH->tgl_transaksi;
				$data['tgl_mulai'] =  $ppH->tgl_awal;
				$data['tgl_akhir']   =  $ppH->tgl_akhir;
				$data['no_npk'] =  $ppH->no_npk;
				$data['npk_atasan'] =  $ppH->npk_atasan;
				$data['nama_karyawan'] =  $ppH->nama_karyawan;
				$data['nama_atasan'] =  $ppH->nama_atasan;
				$data['tujuan']  =  $ppH->ket_tujuan;
				$data['hasil'] =  $ppH->ket_hasil;
				$data['total_plan'] =  $ppH->total_plan;
				$data['total_real'] =  $ppH->total_real;
				$data['total_sisa'] =  $ppH->total_sisa;
				$data['npk_periksa'] =  $ppH->kode_npk1;
				$data['nama_periksa'] =  $ppH->nama_1;
				

				$data['terbilang'] = ucwords($this->tool_model->to_text($ppH->total_sisa));
			}

			$data['detail'] = $this->payroll_model->get_deklarasi_detail($datax);
			if ($data['detail']){
				$data['countDetail'] =count($data['detail'] );	
			}

			$data['view'] = "payroll/form_deklarasi_perjadin.php";
	
			$data['sideMenu'] = "menu/menuPayroll.php";

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function update_flag_deklarasi(){
		$no_deklarasi = $this->input->post('id1');
		$cek_approval = $this->tool_model->cek_approval($no_deklarasi);
		if($cek_approval){
			$result = $this->payroll_model->update_deklarasi_flag($no_deklarasi);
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

	public function delete_deklarasi(){
		$data['no_deklarasi'] = $this->input->post('id1');
		$data['no_dl'] = $this->input->post('id2');
		$cek = $this->payroll_model->get_deklarasi_detail($data);

		if ($cek){
			$output=array('output'=>'isdetail');
		}else{
			$sql = $this->payroll_model->deklarasiDelete($data);
			if ($sql){
				
				$output=array('output'=>'true');
			}else{
				$output=array('output'=>'false');
			}
		}
		echo json_encode($output);
	}
	public function deklarasi_delete_detail(){
	    $data['kode_kelompok'] = $this->input->post('id1');
	    $data['item'] = str_replace("`","&",$this->input->post('id2'));
	    $data['total_plan'] = $this->tool_model->getAmount($this->input->post('id3'));
	    $data['total_real'] = $this->tool_model->getAmount($this->input->post('id4'));
	    $data['no_deklarasi'] = $this->input->post('id_heading');
	    
	    $result = $this->payroll_model->delete_detail_deklarasi($data);


	    if ($result){
	      $output=array('output'=>'true');  
	    }else{
	      $output=array('output'=>'false');

	    }
	    echo json_encode($output);
	  }

	  public function get_biodata_short(){
	  	if(isset($_POST)){
			$param['kode_pt'] = $this->input->post('kode_pt');
			if($param['kode_pt'] ==''){
				$param['kode_pt'] = $this->input->post('k_pt');
			}
		}else{
			$param['kode_pt'] = $this->uri->segment(3);
		}

		$param['kode_npk'] = $this->input->post('npk');
		$param['is_kemandoran'] = $this->input->post('is_kemandoran');

		// //ambil dari memory cache
		// $memcache = new Memcache;
		// $memcache->connect("localhost",11211);

		// if($param['kode_pt'] == ''){
		// 	$data = $memcache->get('master_biodata_ttd');
		// 	if(!$data){
		// 		$this->tool_model->store_cache(null,'reload','master_biodata');    
		// 		$data = $memcache->get('master_biodata_ttd');
		// 	}
		// }else{
		// 	$data = $memcache->get('master_biodata_ttd_'.$param['kode_pt']);	
		// 	if(!$data){
		// 		$this->tool_model->store_cache(null,'reload','master_biodata');    
		// 		$data = $memcache->get('master_biodata_ttd_'.$param['kode_pt']);
		// 	}
		// }	
		$param['tgl_keluar'] = 'true';

		$data = $this->payroll_model->list_biodata_short($param);
		$data = $output=array('data'=>$data);
		echo json_encode($output);
	}

	public function list_mandor_detail_for_transaksi(){
		$param['kode_pt'] = $this->input->post('kode_pt');
		$param['kode_mandor'] = $this->input->post('kode_mandor');	
		$param['tgl_transaksi'] = $this->input->post('tgl_transaksi');
		// print_r($param);
		// die();

		$data = $this->payroll_model->list_mandor_detail_for_transaksi($param);
		$output = array('data'=>$data);
		echo json_encode($output);
	}

	public function get_perjadin_for_pp(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['no_dl'] = $this->input->post('no_dl');
		$data = $this->payroll_model->list_perjadin_detail_for_pp($data);
		$output = array('data'=>$data);
		echo json_encode($output);
	}
	public function perencanaan_perawatan(){
		$data['view'] = "payroll/perencanaan_perawatan.php";		
		$data['sideMenu'] = "menu/menuPayroll.php";	
		$this->load->view('mainmenu',$data);
	}

	public function list_jenis_aktivitas(){
		$data = $this->payroll_model->list_jenis_aktivitas();
		$output = array('data'=>$data);
		echo json_encode($output);
	}

	public function list_aktivitas(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['grup'] = $this->input->post('jenis_akt');
		$data['jenis_akt'] = $this->input->post('jenis_akt_mandor');
		
		$data = $this->payroll_model->list_aktivitas($data);
		$output = array('data'=>$data);
		echo json_encode($output);
	}

	public function copy_all_grup_akt(){
		$this->payroll_model->copy_all_grup_akt();
	}

	public function cek_transaksi_harian(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['npk_mandor'] = $this->input->post('npk_mandor');
		$data['tgl_transaksi'] = $this->input->post('tgl_transaksi');
		$sql = $this->payroll_model->cek_transaksi_harian($data);
		if ($sql){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		
	
		echo json_encode($output);
	}
	public function cetak_output_pemanen(){    	
    	
		// $data['kode_pt'] = $this->input->post('kode_pt');
		// $data['pemanen'] = $this->input->post('kode_npk1');
		// $data['afdelling'] = $this->input->post('input-afdelling');
		// $data['bulan'] = $this->input->post('periode_bulan');
		// $data['tahun'] = $this->input->post('periode_tahun');

		
		// $data['site_name'] = $this->accounting_model->getSiteFullName($data['kode_pt']);		

		// $data['firstLevel'] = $this->dashboard_model->get_output_pemanen($data);

		// if ($data['firstLevel'] == false ) {
		// 	$this->load->library('fpdf');
  //   		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	//}else{
    		$this->load->library('excel');
    		$this->load->view('payroll/laporan/laporan_detail_aktivitasEXCEL');	
    	//}
    
	}

	public function cuti_bersama(){
		if($this->session->userdata('logged_in','npk')){
			$data['view'] = "payroll/form_cuti_bersama.php";
			$data['sideMenu'] = "menu/menuPayroll.php";
			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function get_cb_detail(){
		$data['tahun'] = $this->input->post('tahun');
		$data = $this->payroll_model->model_cb_detail($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function generate_cuti(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['status'] = 'trans';
		
		$result = $this->payroll_model->model_generate_cuti($data);


		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'fail');
		}
		echo json_encode($output);

	}

	public function get_bio_jabatan(){
		$param['kode_pt'] = $this->input->post('kode_pt');
		if($param['kode_pt'] ==''){
			$param['kode_pt'] = $this->input->post('k_pt');
		}	
		$param['kode_organisasi'] = $this->input->post('kode_organisasi');;

		$data = $this->payroll_model->list_bio_jabatan($param);
		$data = $output=array('data'=>$data);
		echo json_encode($output);
	}

	public function adj_cuti(){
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
			$data['tgl_posting']='true';
			$data['results'] = $this->payroll_model->list_adj_cuti($data,$batas,$start,$filter);
			$data['count'] = $this->payroll_model->list_adj_cuti($data,null,null,$filter);
			$jmldata = count($data['count']);

			$data['view'] = "payroll/adj_cuti.php";
			$data['sideMenu'] = "menu/menuPayroll.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function form_adj_cuti(){
		if($this->session->userdata('logged_in','npk')){
			$data['view'] = "payroll/form_adj_cuti.php";
			$data['sideMenu'] = "menu/menuPayroll.php";
			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function get_biodataWithSaldoCuti(){
		$param['kode_pt'] = $this->input->post('kode_pt');
		$param['tahun'] = $this->input->post('tahun');
		if (!empty($param['tahun']) && is_array($param['tahun'])) {
			$param['tahun'] = $param['tahun'][0];
		}
		$data = $this->payroll_model->list_biodata_with_saldo_cuti($param);
		$data = $output=array('data'=>$data);
		echo json_encode($output);
	}

	public function setup_gol_perjadin(){
		$data['view'] = "payroll/setup_gol_perjadin.php";
		$data['sideMenu'] = "menu/menuPayroll.php";
	
		$this->load->view('mainmenu',$data);
	}
	public function list_gol_dl(){
		$data = $this->payroll_model->list_gol_model();
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	public function proses_gol_dl(){
		$param['kode_kelompok'] = $this->input->post('kode_kelompok');
		$param['kode_golongan'] = $this->input->post('kode_golongan');
		$param['kode_hidden']   = $this->input->post('kode_hidden');
		$param['harga']         = $this->input->post('nilai');
		$method                 = $this->input->post('method');

		$status="";

		if ($method == 'insert:all') {
			$result = $this->payroll_model->model_gol_dl($param);
		}else if($method == 'insert:row'){
			$result = $this->payroll_model->model_gol_dl($param);
		}else if($method == 'update'){
			$result = $this->payroll_model->model_update_gol_dl($param);
		}else if($method == 'hapus'){
			$result = $this->payroll_model->model_delete_gol_dl($param);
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
	public function get_gol_dl(){
		$data['kode_kelompok'] = $this->input->post('kode_kelompok');
		$data = $this->payroll_model->model_get_gol_dl($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	public function list_harga(){
		$data['npknya'] = $this->input->post('npknya');
		$data['kode_kel'] = $this->input->post('kode_kel');
		$data = $this->payroll_model->model_harga($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}


	public function setup_lembur(){
		if($this->session->userdata('logged_in','npk')){
			$data['view'] = "payroll/setup_lembur.php";
			$data['sideMenu'] = "menu/menuPayroll.php";
			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function setup_lembur_post(){
		$method = $this->input->post('method');
		$data['jenis_hari'] = $this->input->post('jenis_hari');
		$data['pembulatan_setengah'] = $this->input->post('pembulatan_setengah');
		$data['pembulatan_satu'] = $this->input->post('pembulatan_satu');	
		$data['jam_ke'] = $this->input->post('jam_ke');
		$data['nilai'] = $this->input->post('nilai');


		$sql = $this->payroll_model->lembur_post($data);

	 	if ($sql == true){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');	
								
		}
		echo json_encode($output);
	}

	public function get_lembur(){
		$data['jenis_hari']=$this->input->post('jenis_hari');
		$sql = $this->payroll_model->list_lembur($data);
		$output=array('data'=>$sql );
		echo json_encode($output);
			
	}


	public function proses_cuti_bersama(){
		$method = $this->input->post('method');
		$param['tahun'] = $this->input->post('tahun');
		$param['tanggal'] = $this->input->post('tanggal');
		$param['ket'] = $this->input->post('ket');
		$param['last_data'] = $this->input->post('last-data');
		$is_empty=false;

		if ($method == 'insert:all') {
			if (in_array('', $param['tanggal'])) {
				$is_empty = true;
			} else {
				$result = $this->payroll_model->proses_cuti_bersama($param);
			}
			
		}else if($method == 'insert:row'){
			if (in_array('', $param['tanggal'])) {
				$is_empty = true;
			} else {
				$result = $this->payroll_model->proses_cuti_bersama($param);
			}
		}else if($method == 'update'){
			$result = $this->payroll_model->update_cuti_bersama($param);
		}else if($method == 'hapus'){
			$result = $this->payroll_model->hapus_cuti_bersama($param);
		}else{
			$result = "";
		}

		if($is_empty){
			$output=array('output'=>'Tanggal tidak boleh kosong');
		}else{
			if ($result){
				$output=array('output'=>'true');	
			}else{
				echo $result;
				$output=array('output'=>'fail');
			}
		}
		echo json_encode($output);
	}

	public function get_mass_leave_date() {
		$param['tanggal'] = $this->input->post('tanggal');
		$data = $this->payroll_model->mass_leave_date($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_last_adj_cuti(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);
			$this->payroll_model->model_last_adj_cuti($site_id);
		}else{
			$this->load->view('index');
		}
	}

	public function getTahunCuti(){
		$data = $this->payroll_model->listTahunCuti();
		$data = $output=array('data'=>$data);
		echo json_encode($output);
	}



	public function calculate_lembur(){
		
		// hitung selisih menit 	
		$time_a = $this->input->post('time_a');
		$time_b = $this->input->post('time_b');
		$jumlah_menit = $this->tool_model->diff_hour($time_a,$time_b);
		
		$jumlah_jam = ceil($jumlah_menit/60);
		$sisa_menit = $jumlah_menit % 60;
		// end hitung selisih menit 	

		// ambil gaji pokok
		$data['jenis_hari'] = $this->input->post('jenis_hari');
		$data['kode_npk']   = $this->input->post('no_npk');
		$data['kode_pt']    = $this->input->post('kode_pt');

		$bio        = $this->payroll_model->get_gapok($data);
		$gaji_pokok = $bio[0]->gaji_pokok;
		// end ambil gaji pokok

		//hitung lembur
		$total_lembur=0;

		for ($i=1; $i <=$jumlah_jam ; $i++) { 
			$data['jam_ke']= $i;

			$lembur = $this->payroll_model->list_lembur($data);

			//jika lembur belum disetting set 0
			if(count($lembur) <= 0){
				$koefisian = 0;
				$nilai = 0;
			// jika jam lembur bukan jam terakhir
			}else if($i != $jumlah_jam){
				$koefisian = 1;
				$nilai = $lembur[0]->nilai;

			// jika jam lembur, sudah masuk ke jam terakhir
			}else{
				$pembulatan_setengah = $lembur[0]->pembulatan_setengah;
				$pembulatan_satu = $lembur[0]->pembulatan_satu;

				// kurang dari pembulatan setengah di kal 0
				if(($sisa_menit <= $pembulatan_setengah && $sisa_menit > 0)){
					$koefisian = 0;
				//lebih dari pembulatan setengah dan kuran fari pembualtan satu dikali 0,5
				}else if(($sisa_menit >= $pembulatan_setengah) && ($sisa_menit < $pembulatan_satu) ){
					$koefisian=0.5;
				//lebih dari pembulatan satu dikali 1
				}else if(($sisa_menit >= $pembulatan_satu) || ($sisa_menit == 0)){
					$koefisian = 1;
				}

				//ambil nilai
				$nilai = $lembur[0]->nilai;
				
			}

			$nilai_lembur = $koefisian * ( $nilai * (1/173) * $gaji_pokok);
			$total_lembur += $nilai_lembur;
			
		}
		
		//end hitung lembur


		$output=array('nilai_lembur'=>round($total_lembur));
		

		echo json_encode($output);

	}

	public function reminder(){
		$data['habis_kontrak'] = $this->payroll_model->get_habis_kontrak();
		$data['five_years'] = $this->payroll_model->get_five_years();
		$data['karyawan_masuk'] = $this->payroll_model->get_karyawan_masuk();
		$data['ultah']	= $this->payroll_model->get_ultah();
		$data['resign']	= $this->payroll_model->get_resign();
		
		$data['view'] = "payroll/remainder.php";
		
		$data['sideMenu'] = "menu/menuPayroll.php";
		$this->load->view('mainmenu',$data);
	}


	public function proses_adj_cuti(){
		$method = $this->input->post('method');
		$param['kode_pt'] = $this->input->post('kode_pt');
		$param['no_adj_cuti'] = $this->input->post('no_adj_cuti');
		$param['ket'] = $this->input->post('keterangan');
		$param['tahun'] = $this->input->post('tahun');
		$param['kode_hiddena'] = $this->input->post('kode_hiddena');
		$param['no_npk'] = $this->input->post('kode_npk');
		$param['kode_hiddenb'] = $this->input->post('kode_hiddenb');
		$param['nama'] = $this->input->post('nama_npk');
		$param['jml_cuti'] = $this->input->post('jml_cuti');
		$param['jml_adj'] = $this->input->post('jml_adj');

		$param['kode_npk1'] = $this->input->post('kode_npk1');
		$param['kode_npk2'] = $this->input->post('kode_npk2');

		$count_row = count($param['no_npk']);

		for($i=0;$i<$count_row;$i++) {
			$param['status'.$i] = $this->input->post('optStatus'.$i);
		}

		$is_empty=false;
		$cek_approval = $this->tool_model->cek_approval($param['no_adj_cuti']);

		if($cek_approval) {
			if ($method == 'insert:all') {
				$result = $this->payroll_model->proses_adj_cuti($param);		
			}else if($method == 'insert:row'){
				$result = $this->payroll_model->proses_adj_cuti($param);

			}else if($method == 'update'){
				$result = $this->payroll_model->update_adj_cuti($param);
			}else if($method == 'hapus'){
				$result = $this->payroll_model->hapus_adj_cuti($param);
			}else if($method == 'delete'){
				$result = $this->payroll_model->delete_adj_cuti($param);
			}else{
				$result = "";
			}

			if($is_empty){
				$output=array('output'=>'Tanggal tidak boleh kosong');
			}else{
				if ($result){
					$output=array('output'=>'true');	
				}else{
					echo $result;
					$output=array('output'=>'fail');
				}
			}
		} else {
			$output=array('output'=>'approved');
		}	
		echo json_encode($output);
	}

	public function detail_adjCuti(){
		$data['kode_pt'] = $this->uri->segment(3);
		$data['no_adj_cuti'] = str_replace('_','/',$this->uri->segment(4));
		$data['site_id'] = $data['kode_pt'];
		$data['site'] = $this->accounting_model->getSiteFullName($data['site_id']);
		$site_fullname = $this->accounting_model->model_list_accounting_pt_name($data);
		$data['site_fullname'] = "";
		foreach ($site_fullname as $fullname_site){
			$data['site_fullname'] = $fullname_site->nama_pt;
		}
		$adj_cuti_heading = $this->payroll_model->model_adj_cuti_heading($data['kode_pt'],$data['no_adj_cuti']);

		foreach ($adj_cuti_heading as $row_heading){
			$data['keterangan'] = $row_heading->keterangan;
			$data['h_flag'] = $row_heading->flag;
			$data['kode_npk1'] = $row_heading->id_posting;
			$data['nama_npk1'] = $row_heading->nama_pembuat;
			$data['kode_npk2'] = $row_heading->id_setuju;
			$data['nama_npk2'] = $row_heading->nama_setuju;
		}

		$data['countDetail']=0;
		$data['detail'] = $this->payroll_model->model_adj_cuti_detail($data['kode_pt'],$data['no_adj_cuti']);
		if ($data['detail']){
			$data['countDetail'] =count($data['detail'] );	
		}
		
		$data['view'] = "payroll/form_adj_cuti.php";
		$data['sideMenu'] = "menu/menuPayroll.php";

		$this->load->view('mainmenu',$data);
	}

	public function cetak_adj_cuti(){
    	$modul = '';
    	if(empty($_POST)){
    		$data['kode_pt'] = $this->uri->segment(3);
    		$data['no_adj_cuti'] =  str_replace('_','/',$this->uri->segment(4));
    	}else{
    		$data['kode_pt'] = $this->input->post('kode_pt');
    		$data['no_adj_cuti'] =  $this->input->post('no_adj_cuti');	
    		$modul =  $this->input->post('modul');	
    	}
    	
    	$data['site_name'] = $this->payroll_model->getSiteFullName($data['kode_pt']); 	
    	$data['result'] = $this->laporan_payroll_model->model_laporan_adj_cuti($data);

    	if ($data['result'] == false) {
    		$this->load->library('fpdf');
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->library('fpdf');
    		$this->load->view('payroll/laporan/cetak_adj_cuti',$data);
    	}
    }

    public function get_biodata_where(){
		$param['kode_pt'] = $this->input->post('kode_pt');
		if($param['kode_pt'] ==''){
			$param['kode_pt'] = $this->input->post('k_pt');
		}
		$param['kode_npk'] = $this->input->post('npk');

		$data = $this->payroll_model->list_biodata_short2($param);
		$data = $output=array('data'=>$data);
		echo json_encode($output);
	}

	public function check_skb_for_lhm(){
		$param['kode_pt'] 		= $this->input->post('kode_pt');
		$param['tgl_transaksi'] = $this->input->post('tgl_transaksi');
		$param['mandor'] 		= $this->input->post('mandor');
		$param['no_skb'] 		= $this->input->post('no_skb');
		$param['kode_barcode']  = $this->input->post('kode_barcode');

		$data = $this->payroll_model->check_skb_for_lhm($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_perjadin_for_jm(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['no_transaksi'] = $this->input->post('no_transaksi');
		$perjadin = $this->db->get_where('payroll.deklarasi_dinas_heading',array('no_deklarasi' => $data['no_transaksi']));
		if($perjadin->num_rows() > 0) {
			$data['no_dl'] = $perjadin->row()->no_dl;
		} else {
			$data['no_dl'] = '';
		}
		$data = $this->payroll_model->list_perjadin_detail_for_jm($data);
		$output = array('data'=>$data);
		echo json_encode($output);
	}

	public function get_status_cuti(){
		$data = $this->payroll_model->list_status_cuti();
		$output = array('data'=>$data);
		echo json_encode($output);
	}

	public function get_saldo_cuti(){
		$param['kode_pt'] = $this->input->post('kode_pt');
		$param['kode_npk'] = $this->input->post('kode_npk');
		$param['sts'] = $this->input->post('sts');
		$data = $this->payroll_model->model_saldo_cuti($param);
		$output = array('data'=>$data);
		echo json_encode($output);
	}

	public function list_thr_bonus(){
		if($this->session->userdata('logged_in','npk')){
			$data['kode_pt'] = $this->input->post('kode_pt');
			$data['status_gaji'] = $this->input->post('status_gaji');
			$data['tgl_thr_bonus'] = $this->input->post('tgl_thr_bonus');		
			$data = $this->payroll_model->model_list_thr_bonus($data);
			$output = array('data'=>$data);
			echo json_encode($output);
		}else{
			$this->load->view('index');
		}
	}

	public function get_bonus_detail(){
		$data['no_transaksi']  = $this->input->post('no_transaksi');
		$data_bonus_thr = $this->db->get_where('payroll.bonus_heading',array('no_bonus' => $data['no_transaksi']));
		if($data_bonus_thr->num_rows() > 0) {
			$data['kelompok'] = $data_bonus_thr->row()->status_gaji;
		} else {
			$data['kelompok'] = '1';
		}
		$data = $this->payroll_model->model_bonus_detail($data);

		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function import_list_thr_bns(){
	
		$allowedExts = array("xls");
		$temp = explode(".", $_FILES["file"]["name"]);

		$extension = end($temp);
		if (in_array($extension, $allowedExts)) {
	        $file_name1 = str_replace('/', '_', $this->input->post('trans_id'));//$_FILES["file"]["name"]'.'.$ext[count($ext) - 1]
	        $file_name2 = str_replace('-', '_', $file_name1);
	        $filename = str_replace('.', '_', $file_name2).'.'.$temp[count($temp) - 1];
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
							array_push($val,array('npk_atasan' => $import['A'],/// will return values of Col A	
							                      'nama_atasan' => $import['B'],
							                      'no_npk' => $import['C'],
							                      'nama_kary' => $import['D'],
							                      'tgl_masuk' => date('d/m/Y',strtotime($import['E'])),
							                      'bns_thr' => $import['F'])); 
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

	public function download_data_kary_harian($site_id){
    	$data['kode_pt']  = $site_id;
		$excel['excel']   = $this->laporan_payroll_model->get_data_kary_harian($data);
		$excel['kode_pt'] = $site_id;
		$this->load->library('excel');
		$this->load->view('payroll/laporan/excel_import_thr_bns',$excel);
    }


    public function cek_periode_gaji(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['status_gaji'] = $this->input->post('status_gaji');
		$data['tgl_transaksi'] = $this->input->post('tgl_transaksi');
		$sql = $this->payroll_model->cek_periode_gaji($data);
		if ($sql){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		
	
		echo json_encode($output);
	}

	// =====================================================================
	// BKM Traksi & Aktivitas Kendaraan (HC & Payroll -> Transaksi)
	// Tabel: payroll.bkmhdr (1) -> payroll.bkmupahdtl (n), payroll.bkmvehicledtl (n)
	// =====================================================================

	public function trans_bkm_traksi(){
		$this->_bkm_guard();
		$this->load->model('bkm_model');
		$data['judul']       = 'BKM Traksi & Aktivitas Kendaraan';
		$data['view']        = 'payroll/trans_bkm_traksi.php';
		$data['sideMenu']    = 'menu/menuPayroll.php';
		$data['pts']         = $this->bkm_model->list_pt();
		$data['sections']    = $this->bkm_model->sections();
		$data['attendances'] = $this->bkm_model->attendances();
		$data['is_admin_bkm'] = $this->_bkm_is_admin();
		$this->load->view('mainmenu', $data);
	}

	public function bkm_lookup(){
		$this->_bkm_guard(true);
		$this->load->model('bkm_model');
		$pt = trim((string) $this->input->get_post('kode_pt'));
		if (!$this->bkm_model->can_pt($pt)) return $this->_bkm_json(array('data' => array()));
		$type = (string) $this->input->get_post('type');
		$this->_bkm_json(array('data' => $this->bkm_model->lookup($type, $pt, $this->input->get_post('q'))));
	}

	public function bkm_gang_members(){
		$this->_bkm_guard(true);
		$this->load->model('bkm_model');
		$pt = trim((string) $this->input->post('kode_pt'));
		if (!$this->bkm_model->can_pt($pt)) return $this->_bkm_json(array('data' => array()));
		$this->_bkm_json(array('data' => $this->bkm_model->gang_members($pt, trim((string) $this->input->post('gangcode')))));
	}

	public function bkm_list(){
		$this->_bkm_guard(true);
		$this->load->model('bkm_model');
		$pt = trim((string) $this->input->post('kode_pt'));
		$t1 = $this->bkm_model->to_iso_date($this->input->post('tgl1'));
		$t2 = $this->bkm_model->to_iso_date($this->input->post('tgl2'));
		if (!$this->bkm_model->can_pt($pt) || !$t1 || !$t2) {
			return $this->_bkm_json(array('data' => array(), 'message' => 'Pilih PT dan periode yang valid.'));
		}
		$this->_bkm_json(array('data' => $this->bkm_model->search($pt, $t1, $t2, $this->input->post('q'))));
	}

	public function bkm_get(){
		$this->_bkm_guard(true);
		$this->load->model('bkm_model');
		$bkmno = trim((string) $this->input->post('bkmno'));
		if (!$this->bkm_model->can_pt($this->bkm_model->header_pt($bkmno))) {
			return $this->_bkm_json(array('ok' => false, 'errors' => array('BKM tidak ditemukan.')));
		}
		$data = $this->bkm_model->get($bkmno);
		$this->_bkm_json($data ? array('ok' => true) + $data : array('ok' => false, 'errors' => array('BKM tidak ditemukan.')));
	}

	public function bkm_save(){
		$this->_bkm_guard(true);
		$this->load->model('bkm_model');
		$payload = json_decode((string) $this->input->post('payload'), true);
		if (!is_array($payload)) return $this->_bkm_json(array('ok' => false, 'errors' => array('Data tidak valid.')));
		$bkmno = isset($payload['header']['bkmno']) ? trim((string) $payload['header']['bkmno']) : '';
		if ($bkmno !== '' && !$this->bkm_model->can_pt($this->bkm_model->header_pt($bkmno))) {
			return $this->_bkm_json(array('ok' => false, 'errors' => array('BKM tidak ditemukan.')));
		}
		$this->_bkm_json($this->bkm_model->save($payload, $this->_bkm_npk(), $this->input->ip_address()));
	}

	public function bkm_delete(){
		$this->_bkm_guard(true);
		$this->load->model('bkm_model');
		$bkmno = trim((string) $this->input->post('bkmno'));
		if (!$this->bkm_model->can_pt($this->bkm_model->header_pt($bkmno))) {
			return $this->_bkm_json(array('ok' => false, 'errors' => array('BKM tidak ditemukan.')));
		}
		$this->_bkm_json($this->bkm_model->delete($bkmno, $this->_bkm_npk(), $this->input->ip_address()));
	}

	public function bkm_posting(){
		$this->_bkm_guard(true);
		$this->load->model('bkm_model');
		$bkmno = trim((string) $this->input->post('bkmno'));
		$flag  = $this->input->post('flag') === '1';
		if (!$this->bkm_model->can_pt($this->bkm_model->header_pt($bkmno))) {
			return $this->_bkm_json(array('ok' => false, 'errors' => array('BKM tidak ditemukan.')));
		}
		if (!$flag && !$this->_bkm_is_admin()) {
			return $this->_bkm_json(array('ok' => false, 'errors' => array('Batal posting hanya boleh dilakukan administrator.')));
		}
		$this->_bkm_json($this->bkm_model->set_posting($bkmno, $flag, $this->_bkm_npk(), $this->input->ip_address()));
	}

	/** Hanya admin atau user dengan hak menu BKM (is_pay_trans19). */
	private function _bkm_guard($ajax = false){
		$login = $this->session->userdata('logged_in');
		$ok = false;
		if (!empty($login['iduser'])) {
			$row = $this->db->query("SELECT is_admin, is_pay_trans19 FROM hak_akses WHERE user_id = ? LIMIT 1", array((int) $login['iduser']))->row();
			$ok = $row && ($row->is_admin === 't' || $row->is_pay_trans19 === 't');
		}
		if (!$ok) {
			set_status_header(403);
			if ($ajax) {
				header('Content-Type: application/json');
				echo json_encode(array('ok' => false, 'errors' => array('Anda tidak memiliki hak akses BKM Traksi.')));
			} else {
				echo $this->load->view('errors_access', array('message' => 'Anda tidak memiliki hak akses BKM Traksi.', 'status' => 403), true);
			}
			exit;
		}
	}

	private function _bkm_is_admin(){
		$login = $this->session->userdata('logged_in');
		$row = $this->db->query("SELECT is_admin FROM hak_akses WHERE user_id = ? LIMIT 1", array((int) $login['iduser']))->row();
		return $row && $row->is_admin === 't';
	}

	private function _bkm_npk(){
		$login = $this->session->userdata('logged_in');
		return trim((string) $login['npk']);
	}

	private function _bkm_json($data){
		header('Content-Type: application/json');
		echo json_encode($data);
	}
}
