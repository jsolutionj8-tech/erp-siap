<?php

session_start(); //we need to start session in order to access it through CI

Class Inventory extends CI_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->model('payroll_model');
		// Load database
		$this->load->model('user');
		$this->load->library('pagination');
		$this->load->model('accounting_model');
		$this->load->model('inventory_model');
		$this->load->model('laporan_inventory_model');
		$this->load->model('sales_model');
		$this->load->model('laporan_so_model');
		$this->load->model('laporan_inventory_model');
		$this->load->model('tool_model');
		// if( ! ini_get('date.timezone') )
		// {
			date_default_timezone_set('Asia/Jakarta');
		//}
	}

	function to_text($number){ 
	    if (!is_numeric($number)) return $number; 
	    else $string=''; 
	    $angka=array('',' satu',' dua',' tiga',' empat',' lima',' enam',' tujuh',' delapan',' sembilan');
	    $level=array('',' ribu',' juta',' milyar',' trilyun',' bilyun',' quartilyun',' quintilyun'); 
	    $number=strrev($number); 
	    for($i=0;$i<intval(ceil(strlen($number)/3));$i++){ 
	        $char=substr($number,$i*3,3); 
	        if ($char==0) continue; 
	        elseif ((strrev($char)==1)&&($i==1)) $string=' seribu'.$string; 
	        else { 
	            $string=$level[$i].$string; 
	            $satu=intval(substr($char,0,1)); 
	            $dua=intval(substr($char,1,1)); 
	            $tiga=intval(substr($char,2,1)); 
	            if (($dua==1)&&($satu==0)) $string=' sepuluh'.$string; 
	            elseif (($dua==1)&&($satu==1)) $string=' sebelas'.$string; 
	            elseif ($dua==1) $string=$angka[$satu].' belas'.$string; 
	            else { 
	                $string=$angka[$satu].$string; 
	                if ($dua>1) $string=$angka[$dua].' puluh'.$string; 
	            } 
	            if ($tiga==1) $string=' seratus'.$string; 
	            elseif ($tiga>1) $string=$angka[$tiga].' ratus'.$string; 
	        } 
	    } 
	    return $string; 
  	}  

	public function index(){
		if($this->session->userdata('logged_in','npk')){
		$data = array(
			'view'=> 'inventory/index_inventory.php',
			'sideMenu'=>'menu/menuProc.php'
		);
		
		$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function setup_suplier(){
		$data['site'] = $this->accounting_model->fetch_site_data();
		$data['view'] = "inventory/setup_suplier.php";
		$data['sideMenu'] = "menu/menuProc.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function setup_jenis_barang(){
		$data['site'] = $this->accounting_model->fetch_site_data();
		$data['view'] = "inventory/setup_jenis_barang.php";
		$data['sideMenu'] = "menu/menuProc.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function master_barang(){
		$type = $this->uri->segment(3);
		$data['site'] = $this->accounting_model->fetch_site_data();
		if ($type == 'inventory'){
			$data['view'] = "inventory/master_barang_inventory.php";
		}else{
			$data['view'] = "inventory/master_barang_asset.php";	
		}
		
		$data['sideMenu'] = "menu/menuProc.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function list_jenis_barang(){
		$data['kode_pt']=$this->uri->segment(3);
		$data['jenis']=$this->uri->segment(4);
		$data = $this->inventory_model->get_jenis_barang($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	
	public function list_master_barang(){
		$data['kode_pt']=$this->uri->segment(3);
		$data['dept']=$this->uri->segment(4);
		$data['jenis']=$this->uri->segment(5);
		$data['barcode']=$this->uri->segment(6);
		$data = $this->inventory_model->get_master_barang($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function list_master_asset(){
		$data['kode_pt']=$this->uri->segment(3);
		if($data['kode_pt'] ==""){
			$data['kode_pt']=$this->input->post('kode_pt');
		}
		$data['dept']=$this->uri->segment(4);
		if($data['dept'] ==""){
			$data['dept']=$this->input->post('dept');
		}
		
		$data['jenis']=$this->uri->segment(5);
		$data = $this->inventory_model->get_master_asset($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function update_flag_inventory(){
		$site = $this->input->post('id1');
		$dept = $this->input->post('id2');
		$jenis = $this->input->post('id3');
		$barcode = $this->input->post('id4');
		$result = $this->inventory_model->update_inventory_flag($site,$dept,$jenis,$barcode);
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	public function update_flag_asset(){
		$site = $this->input->post('id1');
		$dept = $this->input->post('id2');
		$jenis = $this->input->post('id3');
		$barcode = $this->input->post('id4');
		$result = $this->inventory_model->update_asset_flag($site,$dept,$jenis,$barcode);
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}


	public function master_barang_insert(){
		$data[1] = $this->input->post('site-id');
		$data[2] = $this->input->post('dept-id'); 
		$data[3] = $this->input->post('jenis-id');
		$data[4] = $this->input->post('sync');


		$dataDetail = array(
			'barcode' => $this->input->post('barcode'),
			'lastBarcode' => $this->input->post('hid_barcode'),
			'account' => $this->input->post('account'),
			'kode' => $this->input->post('kode'),
			'nama' => $this->input->post('nama'),
			'satuan' => $this->input->post('pcs'),
			'stok_akhir' => $this->input->post('stok'),
			'harga_pokok' => $this->input->post('harga_pokok'),
			'asset' => $this->input->post('asset')
		);		
			$status='';
			$sql = $this->inventory_model->inventoryPost($data,$dataDetail,$status);	

			if ($sql == true){
				$output=array('output'=>'true');	
			}else{
				if ($status == "duplicate"){
					$output=array('output'=>'duplicate');
				}else{
					$output=array('output'=>'false');
				}
				
			}		
		
		echo json_encode($output);
	}

	public function deleteInventoryBaris(){
		$data['kode_pt'] = $this->input->post('id_heading1');
		$data['dept'] = $this->input->post('id_heading2');
		$data['jenis'] = $this->input->post('id_heading3');
		$data['barcode'] = $this->input->post('id1');

		//cek transaksi
		$data['field']="kode_barcode";
		$data['table']=array("'master_barang'");
		$data['isi'] = $data['barcode'];
		$cek_trans = $this->tool_model->cek_transaction($data);
		//end cek trans
		if ($cek_trans){
			$output=array('output'=>'is_trans','val'=>$data['barcode']);
		}else{
			$sql = $this->inventory_model->inventorybarisDelete($data);
			if ($sql){
				$output=array('output'=>'true');	
			}else{
				$output=array('output'=>'false');
			}	
		}	
		echo json_encode($output);
	}

	public function deleteInventoryBarisSeluruh(){
		$data['kode_pt'] = $this->input->post('id1');
		$data['dept'] = $this->input->post('id2');
		$data['jenis'] = $this->input->post('id3');
		
		$sql = $this->inventory_model->inventorybarisDelete($data);
		
		if ($sql){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		
	
		echo json_encode($output);
	}

	public  function cetak_inventory(){
		$this->load->library('fpdf');
		$data['kode_pt'] = $this->uri->segment(3);
		$data['dept'] = $this->uri->segment(4);
		$data['jenis'] = $this->uri->segment(5);
		
		$data['detail'] = $this->laporan_inventory_model->firstLevelInventory($data);
		//$data['detail'] = $this->laporan_inventory_model->secondLevelKemandoran($data);

		$data['judul'] = 'Master Barang Inventory';
	    $this->load->view('inventory/laporan/inv_master3',$data);
	}

	public  function cetak_asset(){
		$this->load->library('fpdf');
		$data['kode_pt'] = $this->uri->segment(3);
		$data['dept'] = $this->uri->segment(4);
		$data['jenis'] = $this->uri->segment(5);
		
		$data['detail'] = $this->laporan_inventory_model->firstLevelAsset($data);
		//$data['detail'] = $this->laporan_inventory_model->secondLevelKemandoran($data);

		$data['judul'] = 'Master Barang Inventory';
	    $this->load->view('inventory/laporan/inv_master4',$data);
	}

	public function barcode_temp_insert(){
		$this->load->library('fpdf');
		$dataDetail = array(
			'barcode' => $this->input->post('br_barcode'),
			'kode_jenis' => $this->input->post('br_jenis'),
			'kode_barang' => $this->input->post('br_kode'),
			'nama_barang' => $this->input->post('br_nama')			
		);
		$sql = $this->inventory_model->insert_barcode_temp($dataDetail);
		
		$data['barcode'] = $this->inventory_model->cetak_barcode();	
	
	    $this->load->view('inventory/laporan/cetak_barcode',$data);
	}

	public function list_supplier(){
		$data['kode_pt']=$this->uri->segment(3);
		$data = $this->inventory_model->get_list_supplier($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function master_asset_insert(){
		$data[1] = $this->input->post('site-id');
		$data[2] = $this->input->post('dept-id'); 
		$data[3] = $this->input->post('jenis-id');
		$data[4] = $this->input->post('sync');


		$dataDetail = array(
			'barcode' => $this->input->post('barcode'),
			'lastBarcode' => $this->input->post('hid_barcode'),
			'account' => $this->input->post('account'),
			'kode' => $this->input->post('kode'),
			'spesifikasi' => $this->input->post('spesifikasi'),
			'merek' => $this->input->post('merek'),
			'rangka' => $this->input->post('rangka'),
			'mesin' => $this->input->post('mesin'),
			'warna' => $this->input->post('warna'),
			'polisi' => $this->input->post('polisi'),
			'referensi' => $this->input->post('referensi'),
			'supplier' => $this->input->post('supplier'),
			'tgl_beli' => $this->input->post('tgl_beli'),
			'tgl_tempo' => $this->input->post('tgl_tempo'),
			'pcs' => $this->input->post('pcs'),
			'nilai_asset' => preg_replace('/([^0-9])/i', '', $this->input->post('nilai_asset')),
			'pic_asset' => $this->input->post('pic_asset'),
			'status' => $this->input->post('status'),
			'lokasi' => $this->input->post('lokasi')
		);		
		$status='';
		$sql = $this->inventory_model->assetPost($data,$dataDetail,$status);	

		if ($sql == true){
			$output=array('output'=>'true');	
		}else{
			if ($status == "duplicate"){
				$output=array('output'=>'duplicate');
			}else{
				$output=array('output'=>'false');
			}
			
		}		
		
		echo json_encode($output);
	}

	public function deleteAssetBaris(){
		$data['kode_pt'] = $this->input->post('id_heading1');
		$data['dept'] = $this->input->post('id_heading2');
		$data['jenis'] = $this->input->post('id_heading3');
		$data['barcode'] = $this->input->post('id1');

		//cek transaksi
		$data['field']="kode_barcode";
		$data['table']=array("'master_barang'");
		$data['isi'] = $data['barcode'];
		$cek_trans = $this->tool_model->cek_transaction($data);
		//end cek trans
		if ($cek_trans){
			$output=array('output'=>'is_trans','val'=>$data['barcode']);
		}else{
			$sql = $this->inventory_model->assetbarisDelete($data);
			if ($sql){
				$output=array('output'=>'true');	
			}else{
				$output=array('output'=>'false');
			}
		}
	
		echo json_encode($output);
	}

	public function deleteAssetBarisSeluruh(){
		$data['kode_pt'] = $this->input->post('id1');
		$data['dept'] = $this->input->post('id2');
		$data['jenis'] = $this->input->post('id3');
		
		$sql = $this->inventory_model->assetbarisDelete($data);
		
		if ($sql){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		
	
		echo json_encode($output);
	}
	
	//pragma mark trans suplier
	public function get_suplier_detail(){
		$data['site_id'] = $this->input->post('kode_pt');
		$this->inventory_model->model_master_suplier($data);
	}

	public function proses_detail_supplier(){
		$method = $this->input->post('method');
		$param['kode_pt'] = $this->input->post('kode_pt');
		$param['kode'] = $this->input->post('kode_id');
		$param['last_data'] = $this->input->post('last-data');
		$param['name'] = $this->input->post('nama');
		$param['up']= $this->input->post('up');
		$param['alamat1'] = $this->input->post('alamat1');
		$param['alamat2'] = $this->input->post('alamat2');
		$param['telpon'] = $this->input->post('telpon');
		$param['npwp'] = $this->input->post('npwp');
		$param['norek'] = $this->input->post('no_rek');
		$param['namarek'] = $this->input->post('nama_rek');

		
		$status="";

		if ($method == 'insert:all') {
			$result = $this->inventory_model->model_proses_suplier($param);
		}else if($method == 'insert:row'){
			$result = $this->inventory_model->model_insert_suplier($param,$status);
		}else if($method == 'update'){
			$result = $this->inventory_model->model_update_suplier($param,$status);
		}else if($method == 'hapus'){
			$result = $this->inventory_model->model_delete_suplier($param,$status);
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

	public function cetak_suplier(){
    	$this->load->library('fpdf');
    	$data['site'] = $this->input->post('kode_pt');
    	$data['site_name'] = $this->accounting_model->getSiteFullName($data['site']);
    	$data['result'] = $this->laporan_inventory_model->model_laporan_suplier($data['site']);
    	if ($data['site_name'] == false || $data['result'] == false ) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
			$this->load->view('inventory/laporan/laporan_suplierPDF',$data);	
    	}
    }

    //pragma mark setup jenis barang
    public function count_jenis(){
    	$data['kode_pt'] = $this->uri->segment(3);
    	$data['jenis'] = $this->uri->segment(4);
		$data = $this->inventory_model->model_count_jenis($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

    public function get_jenis_barang(){
		$data['site'] = $this->uri->segment(3);
		$data['jenis'] = $this->uri->segment(4);
		//$data['kode_pt'] = $this->input->post('kode_pt');
		// $data['kode_dept'] = $this->input->post('kd_dept');
		// $data['optionJenis'] = $this->input->post('optionJenis');
		// print_r($data);
		// die();
		$data =  $this->inventory_model->model_jenis_barang($data);
		$output = array('data'=>$data);
		echo json_encode($output);
	}
	public function get_jenis_barang_tahk(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['optionjenis'] = $this->input->post('optionJenis');
		$data = $this->inventory_model->model_jenis_barang_tahk($data);
		$output = array('data'=>$data);
		echo json_encode($output);
	}
	public function proses_jenis_barang(){
		$method = $this->input->post('method');
		$param['kode_pt'] = $this->input->post('kode_pt');
		$param['kode_tipe'] = $this->input->post('kode_tipe');
		$param['last_data'] = $this->input->post('last-data');
		$param['kode'] = $this->input->post('kode_id');
		$param['name'] = $this->input->post('nama');

		$status="";
		$cek = false;
		$val = '';
		if ($method == 'insert:all') {
			$result = $this->inventory_model->model_proses_jBarang($param,$status);
		}else if($method == 'insert:row'){
			$result = $this->inventory_model->model_insert_jBarang($param,$status);
		}else if($method == 'update'){
			$result = $this->inventory_model->model_update_jBarang($param,$status);
		}else if($method == 'hapus'){
			$cek_trans=0;
			
			for($i = 0; $i<count($param['last_data']) ; $i++){
				//cek transaksi
				$data['field']="kode_jenis";
				$data['table']=array("'master_jenis_barang'");
				$data['isi'] = $param['last_data'][$i];
				$cek_trans = $this->tool_model->cek_transaction($data);
				//end cek trans
				if ($cek_trans){
					$cek_trans += 1;
					$val = $data['isi'] ;
				}
			}
			if($cek_trans == 0){
				$result = $this->inventory_model->model_delete_jBarang($param,$status);
			}else{
				$cek = true;
			}	
			
		}else{
			$result = "";
		}


		if($cek){
			$output=array('output'=>'is_trans','val'=>$val);
		}else{
			if ($result){
				$output=array('output'=>'true');	
			}else{
				if($status == "kode-used"){
					$output=array('output'=>'kode-used');
				}else if($status == "data-double"){
					$output=array('output'=>'data-double');
				}else{
					$output=array('output'=>'fail');
				}
			}
		}
		echo json_encode($output);
	}

	public function cetak_jenis_barang(){
    	$this->load->library('fpdf');
    	$data['site'] = $this->input->post('kode_pt');
    	$data['kode_tipe'] = $this->input->post('kode_tipe');
    	$data['modul'] = $this->input->post('modul');
    	$data['site_name'] = $this->accounting_model->getSiteFullName($data['site']);
    	$data['result'] = $this->laporan_inventory_model->model_laporan_jenis_barang($data);
    	
    	if ($data['site_name'] == false || $data['result'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		if ($data['modul'] == 'report#1') {
    			$this->load->view('inventory/laporan/laporan_jenis_barangPDF',$data);
    		}else{
    			$this->load->view('inventory/laporan/laporan_jenis_barangAssetPDF',$data);
    			
    		}
    	}
    }


    //pragma mark trans pr
    public function detail_permintaan_barang(){
		if($this->session->userdata('logged_in','npk')){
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

			$data['results'] = $this->inventory_model->fetch_data_pengiriman_barang($batas,$start,$filter);
			$data['count'] = $this->inventory_model->fetch_data_pengiriman_barang(null,null,$filter);
			$jmldata = count($data['count']);

			// $jmldata=$this->inventory_model->record_count_pengiriman_barang($filter);
			// $data['results'] = $this->inventory_model->fetch_data_pengiriman_barang($batas,$start,$filter);

			$data['view'] = "inventory/detail_permintaan_barang.php";
			$data['sideMenu'] = "menu/menuProc.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function trans_permintaan_barang(){
		$data['view'] = "inventory/trans_permintaan_barang.php";
		$data['sideMenu'] = "menu/menuProc.php";

		$this->load->view('mainmenu',$data);
	}

	public function get_last_pr(){
		$param['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->inventory_model->model_last_pr($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_barcode_detail(){
		if(empty($this->input->post('kode_pt'))){
			$param['kode_pt'] = $this->input->post('kode_pt_mutasi');
		}else{
			$param['kode_pt'] = $this->input->post('kode_pt');
		}
		
		if ($param['kode_pt'] == ''){
			$param['kode_pt'] = $this->uri->segment(3);
		}
		$param['optionJenis'] = $this->input->post('optionJenis');
		if ($param['optionJenis'] == ''){
			$param['optionJenis'] = $this->uri->segment(4);
		}
		$param['kode_jenis'] = $this->input->post('kode_jenis');
		if (!empty($param['kode_jenis']) && is_array($param['kode_jenis'])) {
			$param['kode_jenis'] = $param['kode_jenis'][0];
		}


		$param['jenis_lok'] = $this->input->post('jenis_lok');
		if (!empty($param['jenis_lok']) && is_array($param['jenis_lok'])) {
			$param['kode_jenis'] = $param['jenis_lok'][0];
		}

		$param['kode_jenis2'] = $this->input->post('kode_jenis2');


		$param['kode_bagian'] = $this->input->post('kode_bagian');
		$data = $this->inventory_model->model_barcode_detail($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_jenis_detail(){
		$param['kode_pt'] = $this->input->post('kode_pt');
		if ($param['kode_pt'] == ''){
			$param['kode_pt'] = $this->uri->segment(3);
		}
		$param['optionJenis'] = $this->input->post('optionJenis');
		if ($param['optionJenis'] == ''){
			$param['optionJenis'] = $this->uri->segment(4);
		}

		$param['kode_bagian'] = $this->input->post('kode_bagian');
		$data = $this->inventory_model->model_jenis_detail($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_kode_detail(){
		$param['site_id'] = $this->uri->segment(3);
		$param['jenis'] = $this->uri->segment(4);
		$param['jenis_id'] = $this->uri->segment(5);
		$data = $this->inventory_model->model_kode_detail($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_detail_pr(){
		$param['site_id'] = $this->uri->segment(3);
		$param['no_pr'] = $this->uri->segment(4);
		$data = $this->inventory_model->model_trans_pr_detail($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_heading_pr(){
		$param['site_id'] = $this->uri->segment(3);
		$param['no_pr'] = $this->uri->segment(4);
		$data = $this->inventory_model->model_trans_pr_heading($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_detail_pr(){
		$method = $this->input->post('method');
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['site'] = $data['kode_pt'];
		$data['kode_lokasi'] = $this->input->post('optionLokasi');
		$data['kode_tipe'] = $this->input->post('optionJenis');
		$data['kode_bbm'] = $this->input->post('optionBbm');
		$data['kode_user'] = $this->input->post('optionSuplier');
		$data['tgl_transaksi'] = $this->input->post('tgl_transaksi');
		$data['tgl_penunjukan'] = $this->input->post('tgl_penunjukan');
		$data['kode_uang'] = $this->input->post('kode_uang');
		$data['kode_ppb'] = $this->input->post('kode_ppb');
		$data['kode_pr'] = $this->input->post('kode_pr');

		$data['kode_suplier1'] = $this->input->post('kode_suplier1');
		$data['kode_suplier2'] = $this->input->post('kode_suplier2');
		$data['kode_suplier3'] = $this->input->post('kode_suplier3');
		$data['total1'] = $this->input->post('total1');
		$data['total2'] = $this->input->post('total2');
		$data['total3'] = $this->input->post('total3');
		$data['ongkos1'] = $this->input->post('ongkos1');
		$data['ongkos2'] = $this->input->post('ongkos2');
		$data['ongkos3'] = $this->input->post('ongkos3');

		$data['keterangan'] = $this->tool_model->save($this->input->post('keterangan'));
		$data['kode_barcode'] = $this->input->post('kode_barcode');
		$data['kode_hidden'] = $this->input->post('kode_hidden');
		$data['kode_jenis'] = $this->input->post('kode_jenis');
		$data['kode_barang'] = $this->input->post('kode_barang');
		$data['nama_barang'] = $this->tool_model->save($this->input->post('nama_barang'));
		$data['nama_satuan'] = $this->input->post('nama_satuan');
		$data['qty'] = $this->input->post('qty');
		$data['harga_a'] = $this->input->post('harga_a');
		$data['harga_b'] = $this->input->post('harga_b');
		$data['harga_c'] = $this->input->post('harga_c');
		$data['disc_a'] = $this->input->post('disc_a');
		$data['disc_b'] = $this->input->post('disc_b');
		$data['disc_c'] = $this->input->post('disc_c');

		$data['kode_npk1'] = $this->input->post('kode_npk1');
		$data['kode_npk2'] = $this->input->post('kode_npk2');
		$data['kode_npk3'] = $this->input->post('kode_npk3');
		$data['kode_npk4'] = $this->input->post('kode_npk4');
		$data['kode_npk5'] = $this->input->post('kode_npk5');

		// print_r($data);
		// die();

		$status='';
		$cek_approval = $this->tool_model->cek_approval($data['kode_pr']);
		if($cek_approval){
			$maxOpname = $this->inventory_model->max_tgl_opname($data);
			$tanggalOpname = $maxOpname[0]->max_opname;
			$tgl_opname = strtotime($tanggalOpname); 

			$mydate = explode("/", $data['tgl_transaksi']);
			$my_date = strtotime($mydate[1]."/".$mydate[0]."/".$mydate[2]);


			//$a = $my_date > $tgl_opname;
			$a=true;
			if ($a){
				if($method == 'insert:all'){
					$result = $this->inventory_model->model_proses_pr($data,$status);
				}else if ($method == 'insert:row') {
					$result = $this->inventory_model->model_insert_pr($data,$status);
				}else if($method == 'update'){
					$result = $this->inventory_model->model_update_pr($data);		
				}else if($method == 'hapus'){
					$result = $this->inventory_model->model_hapus_pr($data,$status);
				}else if($method == 'delete'){
					$result = $this->inventory_model->model_delete_pr($data,$status);
				}else{
					$result = "";
				}

				if ($result){
					$output=array('output'=>'true');	
				}else{
					$output=array('output'=>'fail');
				}
			}else{
				$output=array('output'=>'limited_opname');
			}
		}else{
			$output=array('output'=>'approved');
		}
		echo json_encode($output);
	}

	public function edit_pr(){
		$data['kode_pt'] = $this->uri->segment(3);
		$data['kode_pr'] = str_replace('_','/',$this->uri->segment(4));
		$data['site_id'] = $data['kode_pt'];
        $data['site'] = $this->accounting_model->getSiteFullName($data['site_id']);
		$pr_heading = $this->inventory_model->model_trans_pr_heading($data);
		foreach ($pr_heading as $heading_pr){
			$dt = new DateTime($heading_pr->tgl_pr);
			$data['tgl_transaksi'] = $dt->format('d/m/Y');

			$dt = new DateTime($heading_pr->tgl_required);
			$data['tgl_required'] = $dt->format('d/m/Y');

			$data['kode_tipe'] = $heading_pr->jenis_pr;
			$data['kode_bbm'] = $heading_pr->status_bbm;
			$data['kode_lokasi'] = $heading_pr->lokasi;

			$data['kode_ppb'] = $heading_pr->no_ppb;
			$data['kode_pr'] = $heading_pr->no_pr;
			$data['kode_uang'] = $heading_pr->mata_uang;

			$data['keterangan'] = $heading_pr->keterangan;
			$data['h_flag'] = $heading_pr->flag;
			

			$data['kode_suplier1'] = $heading_pr->suplier_1;
			$data['nama_suplier1'] = $heading_pr->nama_suplier1;
			$data['harga_s1'] = $heading_pr->harga_s1;
			$data['ongkos_s1'] = $heading_pr->ongkos_s1;

			$data['kode_suplier2'] = $heading_pr->suplier_2;
			$data['nama_suplier2'] = $heading_pr->nama_suplier2;
			$data['harga_s2'] = $heading_pr->harga_s2;
			$data['ongkos_s2'] = $heading_pr->ongkos_s2;

			$data['kode_suplier3'] = $heading_pr->suplier_3;
			$data['nama_suplier3'] = $heading_pr->nama_suplier3;
			$data['harga_s3'] = $heading_pr->harga_s3;
			$data['ongkos_s3'] = $heading_pr->ongkos_s3;

			$data['kode_npk1'] = $heading_pr->npk_dir;
			$data['nama_npk1'] = $heading_pr->nama_dir;

			$data['kode_npk2'] = $heading_pr->npk_gm;
			$data['nama_npk2'] = $heading_pr->nama_gm;

			$data['kode_npk3'] = $heading_pr->npk_fc;
			$data['nama_npk3'] = $heading_pr->nama_fc;

			$data['kode_npk4'] = $heading_pr->npk_mng;
			$data['nama_npk4'] = $heading_pr->nama_mng;

			$data['kode_npk5'] = $heading_pr->npk_request;
			$data['nama_npk5'] = $heading_pr->nama_request;
			
			$data['checked'] = $heading_pr->USER;

		}
		$data['countDetail']=0;
		$data['detail'] = $this->inventory_model->model_trans_pr_detail($data);
		if ($data['detail']){
			$data['countDetail'] =count($data['detail'] );	
		}
		
		$data['view'] = "inventory/trans_permintaan_barang.php";
		$data['sideMenu'] = "menu/menuProc.php";

		$this->load->view('mainmenu',$data);
	}

	public function cetak_pr(){
    	$this->load->library('fpdf');    	

    	if(empty($_POST)){
    		$data['site'] = $this->uri->segment(3);
			$data['no_pr'] = str_replace('_','/',$this->uri->segment(4));
			$data['is_w'] = $this->input->get('pencarian');
    	}else{
    		$data['site'] = $this->input->post('kode_pt');
    		$data['no_pr'] = $this->input->post('kode_pr');		
    	}
    	$data['first_level'] = $this->laporan_inventory_model->model_laporan_pr_heading($data);
    	$data['second_level'] = $this->laporan_inventory_model->model_laporan_pr_detail($data);

    	if ($data['first_level'] == false || $data['second_level'] == false ) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->view('inventory/laporan/laporan_prPDF',$data);	
    	}
    }

    public function purchase_order(){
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
			$data['results'] = $this->inventory_model->listPO($data,$batas,$start,$filter);
			$data['count'] = $this->inventory_model->listPO($data,null,null,$filter);
			$jmldata = count($data['count']);

			$data['view'] = "inventory/purchase_order.php";
			$data['sideMenu'] = "menu/menuProc.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function formPO(){
		if($this->session->userdata('logged_in','npk')){
			$data['site'] = $this->accounting_model->fetch_site_data();
			$data['view'] = "inventory/form_po.php";
			$data['sideMenu'] = "menu/menuProc.php";

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function list_pr(){
		$data['kode_pt']=$this->uri->segment(3);
		$data['isTransaksi']=$this->uri->segment(4);
		$data = $this->inventory_model->get_pr($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_last_po(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);
			$this->inventory_model->model_last_po($site_id);
		}else{
			$this->load->view('index');
		}
	}

	public function get_pr_head(){
		$data['no_pr']=$this->uri->segment(3);
		$data = $this->inventory_model->get_pr_heading($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	public function get_pr_detail(){
		$data['no_pr']=$this->uri->segment(3);
		$data = $this->inventory_model->get_pr_detail($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function po_delete_detail(){
		$data['barcode'] = $this->input->post('id1');
		$data['no_po'] = $this->input->post('id_heading1');
		$data['kode_pt'] = $this->input->post('id_heading2');
		$result = $this->inventory_model->delete_detail_po($data);
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	public function deletePoBarisSeluruh(){
		$data['no_po'] = $this->input->post('id1');
		$result = $this->inventory_model->delete_detail_po($data);		
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	public function po_post(){

		$dataAktivitas = array();
		$data['tipe'] = $this->input->post('tipe');

		$data['site'] = $this->input->post('input-site-id');
		$data['tgl_po'] = $this->input->post('input-date');
		$data['tgl_kirim'] = $this->input->post('input-kirim');
		$data['lokasi'] = $this->input->post('optionLokasi');
		$data['status_po'] = $this->input->post('optionPO');
		$data['status_ppn'] = $this->input->post('status_ppn');
		$data['uang'] = $this->input->post('input-uang-id');
		$data['no_pr'] = $this->input->post('input-pr-id');
		$data['no_po'] = $this->input->post('input-po-id');
		$data['term'] = $this->input->post('input-term');
		$data['suplier'] = $this->input->post('input-suplier-id');
		$data['up'] = $this->input->post('input-up-id');
		$data['alamat1'] = $this->input->post('input-alamat-id1');
		$data['alamat2'] = $this->input->post('input-alamat-id2');
		$data['alamat3'] = $this->input->post('input-alamat-id3');
		$data['keterangan'] = $this->input->post('keterangan');
		$data['sync'] = $this->input->post('sync');
		$data['no_npk1'] = $this->input->post('no_npk1');
		$data['no_npk2'] = $this->input->post('no_npk2');
		$data['no_npk3'] = $this->input->post('no_npk3');
		$data['no_npk4'] = $this->input->post('no_npk4');
		$data['total'] = $this->tool_model->getAmount($this->input->post('input-total-suplier-id'));
		$data['biaya_kirim'] = $this->tool_model->getAmount($this->input->post('biaya-kirim'));
		$data['total_discount'] = $this->tool_model->getAmount($this->input->post('total_discount'));
		$data['uang_muka'] = $this->tool_model->getAmount($this->input->post('uang_muka'));
				
		$dataDetail = array(
			'barcode' => $this->input->post('barcode'),
			'lastBarcode' => $this->input->post('hid_barcode'),
			'jenis' => $this->input->post('jenis'),
			'kode' => $this->input->post('kode'),
			'nama' => $this->input->post('nama'),
			'satuan' => $this->input->post('satuan'),
			'qty' => $this->input->post('qty'),
			'harga' => $this->input->post('harga'),
			'total' => $this->input->post('total'),
			'discount' => $this->input->post('discount'),
		);
		$cek_approval = $this->tool_model->cek_approval($data['no_po']);
		if($cek_approval){	
			$maxOpname = $this->inventory_model->max_tgl_opname($data);
			$tanggalOpname = $maxOpname[0]->max_opname;
			$tgl_opname = strtotime($tanggalOpname); 
			$mydate = explode("/", $data['tgl_po']);
			$my_date = strtotime($mydate[1]."/".$mydate[0]."/".$mydate[2]);


			// $a = $my_date > $tgl_opname;
			$a = true;
			if ($a){
				$sql = $this->inventory_model->post_po($data,$dataDetail);

				if ($sql){
					$output=array('output'=>'true');	
				}else{
					$output=array('output'=>'fail');
				}
			}else{
				$output=array('output'=>'limited_opname');	
			}
		}else{
			$output=array('output'=>'approved');
		}
		echo json_encode($output);
	}

	public function editFormPO(){
		$datax['kode_pt'] = $this->uri->segment(3);
		$datax['site'] = $this->uri->segment(3);
		$datax['no_po'] = str_replace('_','/',$this->uri->segment(4));
		if($this->session->userdata('logged_in','npk')){
			
			$data['site'] = $this->accounting_model->getSiteFullName($datax['kode_pt']);

			$poHd = $this->inventory_model->listPO($datax);
			foreach ($poHd as $poH){
				$data['kode_pt'] = $poH->site;
				$data['tgl_po'] = $poH->tgl_po;
				$data['tgl_kirim'] = $poH->delivery_date;
				$data['lokasi'] = $poH->lokasi;
				$data['status_po'] = $poH->status_po;
				$data['status_ppn'] = $poH->status_ppn;
				$data['uang'] = $poH->mata_uang;
				$data['no_pr'] = $poH->no_pr;
				$data['no_po'] = $poH->no_po;
				$data['term'] = $poH->top;
				$data['suplier'] = $poH->kode_suplier;
				$data['nama_suplier'] = $poH->nama_suplier;
				$data['up'] = $poH->up;
				$data['alamat_1'] = $poH->alamat_1;
				$data['alamat_2'] = $poH->alamat_2;
				$data['alamat_3'] = $poH->alamat_3;
				$data['total'] = $poH->total_harga;
				$data['biaya_kirim'] = $poH->total_ongkos;
				$data['flag'] = $poH->flagheading;
				$data['status_bbm'] = $poH->status_bbm;
				$data['terbilang'] = $this->to_text($poH->total_harga);	
				$data['kode_npk1'] = $poH->kode_npk1;
				$data['kode_npk2'] = $poH->kode_npk2;
				$data['kode_npk3'] = $poH->kode_npk3;
				$data['kode_npk4'] = $poH->kode_npk4;
				$data['nama_npk1'] = $poH->nama_npk1;
				$data['nama_npk2'] = $poH->nama_npk2;
				$data['nama_npk3'] = $poH->nama_npk3;
				$data['nama_npk4'] = $poH->nama_npk4;
				$data['uang_muka'] = $poH->uang_muka;
				$data['discount'] = $poH->discount;
			}
			$data['countDetail']=0;
			$data['detail'] = $this->inventory_model->get_po_detail($datax);
			if ($data['detail']){
				$data['countDetail'] =count($data['detail'] );	
			}
			
			$data['view'] = "inventory/form_po.php";
			$data['sideMenu'] = "menu/menuProc.php";

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}
	  
	public function update_flag_po(){
		$no_po = $this->input->post('id1');
		$cek_approval = $this->tool_model->cek_approval($no_po);
		if($cek_approval){
			$result = $this->inventory_model->update_po_flag($no_po);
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

	public function delete_po(){
		$data['no_po']  = $this->input->post('id1');
		$data['no_pr']  = $this->input->post('id2');		
		$cek = $this->inventory_model->get_po_detail($data);

		if ($cek){
			$output=array('output'=>'isdetail');
 		}else{
			$sql = $this->inventory_model->poDelete($data);
			if ($sql){
				
				$output=array('output'=>'true');
			}else{
				$output=array('output'=>'false');
			}
		}
		echo json_encode($output);


	}

	public function cetak_po(){
		$this->load->library('fpdf');
		$no_po   = $this->uri->segment(3);
		$data['no_po'] = str_replace('_','/',$no_po );
		$data['judul'] = 'Purchase Order';
		$data['firstlevel'] = $this->laporan_inventory_model->firstlevelPO($data);
		$data['secondlevel'] = $this->laporan_inventory_model->secondLevelPo($data);
		$data['autorisasi'] = $this->laporan_inventory_model->autorisasiPR($data);
		$data['is_w'] = $this->input->get('pencarian');
		$this->load->view('inventory/laporan/inv_trans2',$data);
	}

	public function ttg(){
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
			$data['results'] = $this->inventory_model->listTtg($data,$batas,$start,$filter);
			$data['count'] = $this->inventory_model->listTtg($data,null,null,$filter);
			$jmldata = count($data['count']);

			$data['view'] = "inventory/ttg.php";
			$data['sideMenu'] = "menu/menuProc.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}


	public function formTtg(){
		if($this->session->userdata('logged_in','npk')){
			$data['view'] = "inventory/formttg.php";
			$data['sideMenu'] = "menu/menuProc.php";

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function get_list_po(){
		$data['kode_pt']=$this->uri->segment(4);
		$data['status_po']=$this->uri->segment(3);
		$data['no_pr'] =$this->uri->segment(5);
		$data['approved'] =$this->input->post('approved');
		$data['no_pr'] = str_replace('_','/',$data['no_pr']);
		if ($data['status_po'] =='3'){
			$data['status_po'] ="";
		}

		$data = $this->inventory_model->listPO($data,'','','and');
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_last_ttg(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);
			$this->inventory_model->model_last_ttg($site_id);
		}else{
			$this->load->view('index');
		}
	}

	public function get_po_detail(){
		$data['no_po']=$this->uri->segment(3);
		$data = $this->inventory_model->get_po_detail($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function ttg_post(){

		$dataAktivitas = array();
		$data['aksi'] = $this->input->post('aksi');
		$data['site'] = $this->input->post('site');
		
		$data['tgl_ttg'] = $this->input->post('tanggal');
		$data['domisili'] = $this->input->post('domisili');
		$data['lokasi'] = $this->input->post('optionLokasi');
		
		if ($data['lokasi'] == '1'){
			$data['no_po'] = $this->input->post('input-po-id');
		}else{
			$data['no_po'] = $this->input->post('input-skb-id');
		}
		
		$data['no_ttg'] = $this->input->post('ttg_id');
		$data['no_skb'] = $this->input->post('input-skb-id');
		$data['ket'] = $this->input->post('ket');
		$data['dept'] = $this->input->post('dept-id');	
		$data['npk_ktu'] = $this->input->post('no_npk1');	
		$data['npk_gudang'] = $this->input->post('no_npk2');
		$data['total'] = $this->input->post('grand_total');		

		$data['last_total'] = $this->input->post('last_total');	
		$data['id_posting'] = $this->input->post('id_posting');
		$data['supplier_id'] = $this->input->post('supplier_id');
		$data['sampaiTanggal'] = $this->input->post('sampaiTanggal');
		$data['sync'] = $this->input->post('sync');
		$data['uang_muka'] = $this->input->post('uang_muka');
		$data['batch'] = $this->input->post('batch');
		$data['status_ppn'] = $this->input->post('status_ppn');
		$type = $this->input->post('type');

		$dataDetail = array(
			'barcode' => $this->input->post('barcode'),
			'lastBarcode' => $this->input->post('hid_barcode'),
			'jenis' => $this->input->post('jenis'),
			'kode' => $this->input->post('kode'),
			'nama' => $this->input->post('nama'),
			'satuan' => $this->input->post('satuan'),
			'qty' => $this->input->post('qty'),
			'lastQty' => $this->input->post('hid_qty'),
			'harga' => $this->input->post('harga'),
			'total' => $this->input->post('total'),
			'keterangan' => $this->input->post('keterangan'),
			'discount' => $this->input->post('discount'),
			'lokasi' => $this->input->post('lokasi'),
			'tm' => $this->input->post('tm'),
			'ttg' => $this->input->post('ttg'),
			'po' => $this->input->post('po'),
			'sisa' => $this->input->post('sisa'),
			'rekon' => $this->input->post('rekon'),
			'totpnye' => $this->input->post('totpnye')
		);
		
		$table="inventory.transaksi_ttg_heading";
		$field_trans="tgl_ttg";
		$field_posting="tgl_posting_hutang";
		$tgl_trans = $data['tgl_ttg'];
		$kode_pt = $data['site'];
		$cek_post = $this->tool_model->cek_posting($table,$field_posting,$field_trans,$tgl_trans,$kode_pt);
		$cek_approval = $this->tool_model->cek_approval($data['no_ttg']);
		if($cek_approval){
			if($cek_post){
				$status='';
				if ($type == 'posting'){
					$cek = $this->inventory_model->get_ttg_detail($data);
					if ($cek == false){				
						$output=array('output'=>'zero');
			 		}else{

			 			if($data['lokasi'] == '1'){
			 				$sql = $this->inventory_model->posting_ttg($data,$dataDetail,$status,$no_trans);
			 			}else{
			 				$sql = $this->inventory_model->posting_retur_ttg($data,$dataDetail,$status,$no_trans);	
			 			}
						


						if ($sql == true){

							$output=array('output'=>'posted');	
						}else{

							if ($status=='not_balance'){
								$output=array('output'=>'not_balance');					
							}else if ($status=='waiting_approval'){
								$output=array('output'=>'waiting_approval','no_trans'=>$no_trans);				
							}else{
								$output=array('output'=>'false');
							}
							
						}
					}	

				}else if ($type == 'posting_seluruh'){
					$data['no_ttg'] = '';
					$cek = $this->inventory_model->get_ttg_detail($data,$dataDetail);
					if ($cek == false){				
						$output=array('output'=>'zero');
			 		}else{
						if($data['lokasi'] == '1'){
			 				$sql = $this->inventory_model->posting_ttg($data,$dataDetail,$status,$no_trans);
			 			}else{
			 				$sql = $this->inventory_model->posting_retur_ttg($data,$dataDetail,$status,$no_trans);	
			 			}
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
						$maxOpname = $this->inventory_model->max_tgl_opname($data);
						$tanggalOpname = $maxOpname[0]->max_opname;
						$tgl_opname = strtotime($tanggalOpname); 
						$mydate = explode("/", $data['tgl_ttg']);
						$my_date = strtotime($mydate[1]."/".$mydate[0]."/".$mydate[2]);


						$a = $my_date > $tgl_opname;
						if ($a){
							$status='';
							$sql = $this->inventory_model->post_ttg($data,$dataDetail,$status);

							if($status=='change'){
								$output=array('output'=>'Kode jenis barang sudah berubah, harap pindahkan kode barcode ke jenis yang baru');
							}else{
								if ($sql){
									$output=array('output'=>'true');	
								}else{
									$output=array('output'=>'fail');
								}
							}
							
						}else{
							$output=array('output'=>'limited_opname');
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
	public function get_po_head(){
		$data['no_po']=$this->uri->segment(3);
		$data = $this->inventory_model->get_po_heading($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function editFormTtg(){
		$datax['kode_pt'] = $this->uri->segment(3);
		$datax['site'] = $this->uri->segment(3);
		$datax['no_ttg'] = str_replace('_','/',$this->uri->segment(4));
		$datax['domisili'] = $this->uri->segment(5);
		if($datax['domisili'] == ''){
			$datax['domisili'] = '2';
		}

		$result = $this->accounting_model->get_auth_site($datax);
		foreach ($result as $row){
			$data['npk_ktu'] = $row->npk_ktu;
			$data['npk_gudang'] = $row->npk_gudang;
			$data['nama_ktu'] = $row->nama_ktu;
			$data['nama_gudang'] = $row->nama_gudang;
		}


		if($this->session->userdata('logged_in','npk')){
			
			$data['site'] = $this->accounting_model->getSiteFullName($datax['kode_pt']);
			

			$ttgHd = $this->inventory_model->listTtg($datax);
			foreach ($ttgHd as $tgH){
				$data['kode_pt'] = $tgH->site;
				$data['tanggal'] = $tgH->tgl_ttg;
				$data['lokasi'] = $tgH->lokasi;
				$data['jenis_ttg'] = $tgH->jenis_ttg;
				$data['no_skb'] = $tgH->no_po;
				$data['no_po'] = $tgH->no_po;
				if ($data['jenis_ttg'] == '1'){
					$po = $this->inventory_model->get_po_heading($data);
					if (count($po) > 0){
						$data['kode_suplier']=$po[0]->kode_suplier;
						$data['nama_suplier']=$po[0]->nama_suplier;
					}else{
						$data['kode_suplier']="";
						$data['nama_suplier']="";
					}
				}else{
					$skb = $this->inventory_model->get_skb_heading($data);
					if (count($skb) > 0){
						$data['nama_pemohon']=$skb[0]->nama_penerima;
					}else{
						$data['nama_pemohon']="";
					}

					
				}
				
				$data['no_ttg'] = $tgH->no_ttg;
				$data['keterangan'] = $tgH->keterangan;
				$data['dept'] = $tgH->dept;
				if ($tgH->dept == '1'){
					$data['nama_dept'] ="TANAMAN";
				}elseif ($tgH->dept == '2'){
					$data['nama_dept'] ="TEKNIK";
				}elseif ($tgH->dept == '3'){
					$data['nama_dept'] ="UMUM";
				}elseif ($tgH->dept == '4'){
					$data['nama_dept'] ="PABRIK";
				}if ($tgH->dept == '5'){
					$data['nama_dept'] ="CSR";
				}
				$data['flag'] =  $tgH->flagheading;
				$data['total'] = $tgH->total_harga;
				$data['nama_npk1'] = $tgH->nama_npk1;
				$data['nama_npk2'] = $tgH->nama_npk2;
				$data['kode_npk1'] = $tgH->no_npk1;
				$data['kode_npk2'] = $tgH->no_npk2;
				$data['uang_muka'] = $tgH->uang_muka;
				$data['status_ppn'] = $tgH->status_ppn;
				
				
			}

			if ($data['jenis_ttg'] == '1'){
				$datay['no_ttg']=$data['no_ttg'];
				$datay['no_po']=$data['no_po'];
				
				$data['countDetail']=0;
				$data['detail'] = $this->inventory_model->get_sisavscurrent_ttg($datay);


				
			}else{
				$datay['no_ttg']=$data['no_ttg'];		
				
				$data['countDetail']=0;
				$data['detail'] = $this->inventory_model->get_ttg_detail($datay);



			}
			if ($data['detail']){
					$data['countDetail'] =count($data['detail'] );	
				}
			$data['view'] = "inventory/formttg.php";
			$data['sideMenu'] = "menu/menuProc.php";

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function update_flag_ttg(){
		$no_ttg = $this->input->post('id1');

		// $cek_jurnal_posting = $this->accounting_model->cek_jurnal_posting_ttg($no_ttg);
		// if($cek_jurnal_posting){
			$cek_approval = $this->tool_model->cek_approval($no_ttg);
			if($cek_approval){
				$status=true;
				$result = $this->inventory_model->update_ttg_flag($no_ttg,$status);
				if($status){
					if ($result){
						$output=array('output'=>'true');	
					}else{
						$output=array('output'=>'false');
					}
				}else{
					$output=array('output'=>'limited_opname');
				}
				
			}else{
				$output=array('output'=>'approved');
			}
		// }else{
		// 	$output=array('output'=>'posted');
		// }
		
		echo json_encode($output);
	}

	public function ttg_delete_detail(){
		$data['barcode'] = $this->input->post('id1');
		$data['no_ttg'] = $this->input->post('id_heading1');
		$data['no_po'] = $this->input->post('id_heading2');

		$result = $this->inventory_model->delete_detail_ttg($data);
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	public function ttg_delete_detail_all(){
		$data['no_ttg'] = $this->input->post('id1');
		$result = $this->inventory_model->delete_detail_ttg($data);		
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	public function delete_ttg(){
		$data['no_ttg']  = $this->input->post('id1');
		$data['no_po']  = $this->input->post('id2');		
		$cek = $this->inventory_model->get_ttg_detail($data);

		if ($cek){
			$output=array('output'=>'isdetail');
 		}else{
			$sql = $this->inventory_model->ttgDelete($data);
			if ($sql){
				
				$output=array('output'=>'true');
			}else{
				$output=array('output'=>'false');
			}
		}
		echo json_encode($output);


	}
	public function cetak_ttg(){
		$this->load->library('fpdf');
		$no_ttg   = $this->uri->segment(3);
		$kode_pt   = $this->uri->segment(4);
		$kode_suplier   = $this->uri->segment(5);
		$data['no_ttg'] = str_replace('_','/',$no_ttg );
		$data['judul'] = 'Tanda Terima Gudang';
		$data['firstlevel'] = $this->laporan_inventory_model->firstlevelTtg($data);
		$data['secondlevel'] = $this->laporan_inventory_model->secondLevelTtg($data);
		$data['suplier'] = $this->laporan_inventory_model->get_suplier_name($kode_pt,$kode_suplier);
		$data['is_w'] = $this->input->get('pencarian');
		$this->load->view('inventory/laporan/inv_trans3',$data);
	}

	public function get_list_skb(){
		$data['kode_pt']=$this->uri->segment(3);
		$data['no_spb']=$this->uri->segment(4);		
		$data['no_spb'] = str_replace('_','/',$data['no_spb'] );
		$data = $this->inventory_model->listSKB($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_po_sisa(){
		$data['no_po']=$this->uri->segment(3);
		$data = $this->inventory_model->get_sisa_po($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function skb(){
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
			$data['results'] = $this->inventory_model->listSKB($data,$batas,$start,$filter);
			$data['count'] = $this->inventory_model->listSKB($data,null,null,$filter);
			$jmldata = count($data['count']);


			$data['view'] = "inventory/skb.php";
			$data['sideMenu'] = "menu/menuProc.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}


	public function formSkb(){
		if($this->session->userdata('logged_in','npk')){

			$data['view'] = "inventory/formskb.php";
			$data['sideMenu'] = "menu/menuProc.php";

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function get_list_spb(){
		$data['kode_pt']=$this->uri->segment(4);
		$data['status_spb']=$this->uri->segment(3);
		if ($data['status_spb'] == '3'){
			$data['status_spb']="";
		}
		$data['approved'] =$this->input->post('approved');
		$data = $this->inventory_model->listFPB($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	public function get_list_solar(){
		$param['kode_pt'] = $this->input->post('site-id');
		$data = $this->inventory_model->model_list_solar($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	public function get_detail_solar(){
		$param['kode_pt'] = $this->input->post('kode_pt');
		$param['notrx'] = $this->input->post('no_transaksi');
		$data = $this->inventory_model->model_detail_solar($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	public function get_last_skb(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);
			$this->inventory_model->model_last_skb($site_id);
		}else{
			$this->load->view('index');
		}
	}

	public function get_spb_head(){
		$data['no_spb']=$this->uri->segment(3);
		$data = $this->inventory_model->get_spb_heading($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_spb_sisa(){

		if(empty($_POST)){
			$data['no_spb']=$this->uri->segment(3);	
		}else{
			$data['no_spb'] = $this->input->post('no_transaksi');
		}
		$data = $this->inventory_model->get_sisa_spb($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function skb_post(){

		$dataAktivitas = array();
		$data['aksi'] = $this->input->post('aksi');
		$data['site'] = $this->input->post('site');
		$data['tgl_skb'] = $this->input->post('tanggal');
		$data['lokasi'] = $this->input->post('optionLokasi');
		$data['sumber'] = $this->input->post('sumber');

		$data['domisili'] = $this->input->post('domisili');
		if($data['sumber'] == '1'){
			$data['no_spb'] = $this->input->post('id_solar');
		}else{
			$data['no_spb'] = $this->input->post('input-spb-id');
		}
				
		$data['no_skb'] = $this->input->post('skb_id');
		$data['ket'] = $this->input->post('ket');
		$data['dept'] = $this->input->post('dept-id');	
		$data['npk_ktu'] = $this->input->post('no_npk1');	
		$data['npk_gudang'] = $this->input->post('no_npk2');
		$data['npk_penerima'] = $this->input->post('no_npk3');
		$data['total'] = $this->tool_model->getAmount($this->input->post('grand_total'));		
		$data['last_total'] = $this->input->post('last_total');	
		$data['id_posting'] = $this->input->post('id_posting');
		$data['sampaiTanggal'] = $this->input->post('sampaiTanggal');
		$data['status_mutasi'] = $this->input->post('status_mutasi');
		$data['kode_pt_mutasi'] = $this->input->post('kode_pt_mutasi');
		$data['sync'] = $this->input->post('sync');
		$type = $this->input->post('type');

		$dataDetail = array(
			'lokasi' => $this->input->post('lokasi'),
			'tm' => $this->input->post('tm'),
			'barcode' => $this->input->post('barcode'),
			'barcode_mutasi' => $this->input->post('barcode_mutasi'),
			'lastBarcode' => $this->input->post('hid_barcode'),
			'stok_akhir' => $this->input->post('stok_akhir'),
			'jenis' => $this->input->post('jenis'),
			'kode' => $this->input->post('kode'),
			'nama' => $this->input->post('nama'),
			'satuan' => $this->input->post('satuan'),
			'qty' => $this->input->post('qty'),
			'lastQty' => $this->input->post('hid_qty'),
			'harga' => $this->input->post('harga'),
			'total' => $this->input->post('total'),
			'keterangan' => $this->input->post('keterangan'),
			'bulan_tanam' => $this->input->post('bulan_tanam'),
			'tahun_tanam' => $this->input->post('tahun_tanam'),
			'periode_panen' => $this->input->post('periode_panen'),
			'kode_akt' => $this->input->post('kode_akt'),
			'nama_akt' => $this->input->post('nama_akt'),
			'jenis_lokasi' => $this->input->post('jenis_lokasi')

		);

		$table="inventory.transaksi_fkb_heading";
		$field_trans="tgl_fkb";
		$field_posting="tgl_posting";
		$tgl_trans = $data['tgl_skb'];
		$kode_pt = $data['site'];

		$cek_post = $this->tool_model->cek_posting($table,$field_posting,$field_trans,$tgl_trans,$kode_pt);
		$cek_approval = $this->tool_model->cek_approval($data['no_skb']);
		//$cek_qty = $this->inventory_model->model_cek_qty($data,$dataDetail);
		
			if($cek_approval){
				if($cek_post){
					$status='';
					if ($type == 'posting'){
						$cek = $this->inventory_model->get_skb_detail($data);
						if ($cek == false){				
							$output=array('output'=>'zero');
				 		}else{
							$sql = $this->inventory_model->posting_skb($data,$dataDetail,$status,$no_trans);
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

					}else if ($type == 'posting_seluruh'){
						$data['no_skb'] = '';
						$cek = $this->inventory_model->get_skb_detail($data,$dataDetail);
						if ($cek == false){				
							$output=array('output'=>'zero');
				 		}else{
							$sql = $this->inventory_model->posting_skb($data,$dataDetail,$status,$no_trans);
							if ($sql == true){
								$output=array('output'=>'true');	
							}else{
						
								if ($status=='not_balance'){
									$output=array('output'=>'not_balance','no_trans'=>$no_trans);				
								}else if ($status=='empty_auto_jurnal'){
									$output=array('output'=>'empty_auto_jurnal','no_trans'=>$no_trans);				
								}else if ($status=='empty_activity'){
									$output=array('output'=>'empty_activity','no_trans'=>$no_trans);				
								}else{
									$output=array('output'=>'false');
								}
								
							}	
						}	
					}else{
						$maxOpname = $this->inventory_model->max_tgl_opname($data);
						$tanggalOpname = $maxOpname[0]->max_opname;
						$tgl_opname = strtotime($tanggalOpname); 
						$mydate = explode("/", $data['tgl_skb']);
						$my_date = strtotime($mydate[1]."/".$mydate[0]."/".$mydate[2]);


						$a = $my_date > $tgl_opname;
						if ($a){
							$status="";
							$sql = $this->inventory_model->post_skb($data,$dataDetail,$status);
							if ($status == 'limited_stok'){
								$output=array('output'=>'limited_stok');
							}else{
								if ($sql){					
									$output=array('output'=>'true');	
								}else{
									$output=array('output'=>'fail');
								}
							}
						}else{
							$output=array('output'=>'limited_opname');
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


	public function editFormSkb(){
		$datax['kode_pt'] = $this->uri->segment(3);
		$datax['site'] = $this->uri->segment(3);
		$datax['no_fkb'] = str_replace('_','/',$this->uri->segment(4));
		$datax['domisili'] = $this->uri->segment(5);
		if($datax['domisili'] == ''){
			$datax['domisili'] = '2';
		}

		// $result = $this->accounting_model->get_auth_site($datax);
		// foreach ($result as $row){
		// 	$data['npk_ktu'] = $row->npk_ktu;
		// 	$data['npk_gudang'] = $row->npk_gudang;
		// 	$data['nama_ktu'] = $row->nama_ktu;
		// 	$data['nama_gudang'] = $row->nama_gudang;
		// }


		if($this->session->userdata('logged_in','npk')){
			
			$data['site'] = $this->accounting_model->getSiteFullName($datax['kode_pt']);
			


			$ttgHd = $this->inventory_model->listSKB($datax);
			foreach ($ttgHd as $tgH){
				$data['domisili'] = $tgH->domisili;
				$data['kode_pt'] = $tgH->site;
				$data['tanggal'] = $tgH->tgl_skb;
				$data['no_spb'] = $tgH->no_fpb;
				$data['sumber'] = $tgH->sumber;
				$spb = $this->inventory_model->get_spb_heading($data);
				foreach ($spb as $row){
					$data['lokasi'] = $row->beban;
					
					$data['dept'] = $row->dept;
					if ($data['dept'] == '1'){
						$data['nama_dept'] ="TANAMAN";
					}elseif ($data['dept'] == '2'){
						$data['nama_dept'] ="TEKNIK";
					}elseif ($data['dept'] == '3'){
						$data['nama_dept'] ="UMUM";
					}elseif ($data['dept'] == '4'){
						$data['nama_dept'] ="PABRIK";
					}if ($data['dept']  == '5'){
						$data['nama_dept'] ="CSR";
					}	
				}				
				$data['no_skb'] = $tgH->no_fkb;
				$data['keterangan'] = $tgH->keterangan;
				$data['flag'] =  $tgH->flagheading;
				$data['total'] = $tgH->total_harga;
				$data['npk_ktu'] = $tgH->npk_ktu;
				$data['npk_gudang'] = $tgH->npk_gudang;
				$data['nama_ktu'] = $tgH->nama_ktu;
				$data['nama_gudang'] = $tgH->nama_gudang;
				$data['npk_penerima'] = $tgH->npk_penerima;
				$data['nama_penerima'] = $tgH->nama_penerima;
				$data['is_mutasi'] = $tgH->is_mutasi;
				$data['pt_mutasi'] = $tgH->pt_mutasi;
				$data['nama_pt_mutasi'] = $tgH->nama_pt_mutasi;
				
			}
			$datay['no_skb']=$data['no_skb'];
			$datay['no_spb']=$data['no_spb'];
			
			$data['countDetail']=0;
			$data['detail'] = $this->inventory_model->get_sisavscurrent_skb($datay);
			if ($data['detail']){
				$data['countDetail'] =count($data['detail'] );	
			}
			
			$data['view'] = "inventory/formskb.php";
			$data['sideMenu'] = "menu/menuProc.php";

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function update_flag_skb(){
		$no_skb = $this->input->post('id1');
		// $cek_jurnal_posting = $this->accounting_model->cek_jurnal_posting_skb($no_skb);
		// if($cek_jurnal_posting){
			$cek_approval = $this->tool_model->cek_approval($no_skb);
			if($cek_approval){
				$result = $this->inventory_model->update_skb_flag($no_skb);
				if ($result){
					$output=array('output'=>'true');	
				}else{
					$output=array('output'=>'false');
				}
			}else{
				$output=array('output'=>'approved');
			}
		// }else{
		// 	$output=array('output'=>'posted');
		// }
		echo json_encode($output);
	}

	public function skb_delete_detail(){
		$data['barcode'] = $this->input->post('id1');
		$data['no_skb'] = $this->input->post('id_heading1');
		$data['no_spb'] = $this->input->post('id_heading2');

		$result = $this->inventory_model->delete_detail_skb($data);
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
		
	}

	public function skb_delete_detail_all(){
		$data['no_skb'] = $this->input->post('id1');
		$result = $this->inventory_model->delete_detail_skb($data);		
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	public function delete_skb(){
		$data['no_skb']  = $this->input->post('id1');		
		$data['no_spb']  = $this->input->post('id2');		
		$cek = $this->inventory_model->get_skb_detail($data);

		if ($cek){
			$output=array('output'=>'isdetail');
 		}else{
			$sql = $this->inventory_model->skbDelete($data);
			if ($sql){
				
				$output=array('output'=>'true');
			}else{
				$output=array('output'=>'false');
			}
		}
		echo json_encode($output);
	}

	public function cetak_skb(){
		$this->load->library('fpdf');
		$no_skb   = $this->uri->segment(3);
		$kode_pt   = $this->uri->segment(4);
		$kode_suplier   = $this->uri->segment(5);
		$data['no_skb'] = str_replace('_','/',$no_skb );
		$data['judul'] = 'Slip Keluar Barang';
		$data['firstlevel'] = $this->laporan_inventory_model->firstlevelSkb($data);
		$data['secondlevel'] = $this->laporan_inventory_model->secondLevelSkb($data);
		$data['is_w'] = $this->input->get('pencarian');
		$this->load->view('inventory/laporan/inv_trans5',$data);
				
	}

	//pragma mark trans pemutihan barang
	public function tulis_terbilang(){
		$angka = $this->uri->segment(3);
		$data['terbilang'] = $this->to_text($angka);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function trans_pemutihan(){
		$data['view'] = "inventory/trans_pemutihan_barang.php";
		$data['sideMenu'] = "menu/menuProc.php";

		$this->load->view('mainmenu',$data);
	}

	public function detail_pemutihan(){
		if($this->session->userdata('logged_in','npk')){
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


			$jmldata=$this->inventory_model->record_count_spb($filter);
			$data['results'] = $this->inventory_model->fetch_data_pemutihan($batas,$start,$filter);

			$data['view'] = "inventory/detail_pemutihan_barang.php";
			$data['sideMenu'] = "menu/menuProc.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function get_last_pemutihan(){
		$param['site'] = $this->input->post('kode_pt');
		$data = $this->inventory_model->model_last_pemutihan($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_detail_pemutihan(){
		if($this->session->userdata('logged_in','npk')){
			$param['site_id'] = $this->uri->segment(3);
			$param['no_ba'] = $this->uri->segment(4);
			$data = $this->inventory_model->model_trans_pemutihan_detail($param);
			$output=array('data'=>$data);
			echo json_encode($output);
		}else{
			$this->load->view('index');
		}
	}

	public function get_heading_pemutihan(){
		if($this->session->userdata('logged_in','npk')){
			$param['site_id'] = $this->uri->segment(3);
			$param['no_ba'] = $this->uri->segment(4);
			$data = $this->inventory_model->model_trans_pemutihan_heading($param);
			$output=array('data'=>$data);
			echo json_encode($output);
		}else{
			$this->load->view('index');
		}
	}


	/*pemutihan baru*/
	public function proses_detail_pemutihan(){
		$method = $this->input->post('method');
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['site'] = $data['kode_pt'];
		$data['kode_lokasi'] = $this->input->post('optionLokasi');
		$data['kode_tipe'] = $this->input->post('optionJenis');
		$data['kode_ba'] = $this->input->post('kode_ba');
		$data['keterangan'] = $this->input->post('keterangan');
		$data['tgl_ba'] = $this->input->post('tgl_ba');
		$data['total_heading'] = $this->input->post('total_heading');
		$data['kode_barcode'] = $this->input->post('kode_barcode');
		$data['kode_hidden'] = $this->input->post('kode_hidden');
		$data['kode_jenis'] = $this->input->post('kode_jenis');
		$data['kode_barang'] = $this->input->post('kode_barang');
		$data['nama_barang'] = $this->input->post('nama_barang');
		$data['qty'] = $this->input->post('qty');
		$data['harga'] = $this->input->post('harga');
		$data['satuan'] = $this->input->post('satuan');
		$data['total'] = $this->input->post('total');

		$data['kode_fc'] = $this->input->post('kode_npk1');
		$data['kode_ktu'] = $this->input->post('kode_npk2');
		$data['kode_gudang'] = $this->input->post('kode_npk3');

		$status='';

		$cek_approval = $this->tool_model->cek_approval($data['kode_ba']);
		if($cek_approval){
			if($method == 'insert:all'){
				$result = $this->inventory_model->model_proses_pemutihan($data,$status);
			}else if ($method == 'insert:row') {
				$result = $this->inventory_model->model_insert_pemutihan($data,$status);
			}else if($method == 'update'){
				$result = $this->inventory_model->model_update_pemutihan($data);		
			}else if($method == 'hapus'){
				$result = $this->inventory_model->model_hapus_pemutihan($data,$status);
			}else if($method == 'delete'){
				$result = $this->inventory_model->model_delete_pemutihan($data,$status);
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

	public function edit_pemutihan(){
		$data['site_id'] = $this->uri->segment(3);
		$data['no_ba'] = str_replace('_','/',$this->uri->segment(4));
		if($this->session->userdata('logged_in','npk')){
				//list biodata
			$data['site'] = $this->accounting_model->getSiteFullName($data['site_id']);
			$pemutihan_heading = $this->inventory_model->model_trans_pemutihan_heading($data);
			foreach ($pemutihan_heading as $heading_pemutihan){
				$dt = new DateTime($heading_pemutihan->tgl_ba);
				$data['tgl_ba'] = $dt->format('d/m/Y');

				$data['lokasi'] = $heading_pemutihan->lokasi;
				$data['keterangan'] = $heading_pemutihan->keterangan;
				$data['jenis'] = $heading_pemutihan->status_barang;
				$data['h_flag'] = $heading_pemutihan->flag;

				$data['npk_fc'] = $heading_pemutihan->npk_fc;
				$data['nama_fc'] = $heading_pemutihan->nama_fc;

				$data['npk_ktu'] = $heading_pemutihan->npk_ktu;
				$data['nama_ktu'] = $heading_pemutihan->nama_ktu;

				$data['npk_gudang'] = $heading_pemutihan->npk_gudang;
				$data['nama_gudang'] = $heading_pemutihan->nama_gudang;
			}
			$data['countDetail']=0;
			$data['detail'] = $this->inventory_model->model_trans_pemutihan_detail($data);
			if ($data['detail']){
				$data['countDetail'] =count($data['detail'] );	
			}
			
			$data['view'] = "inventory/trans_pemutihan_barang.php";
			$data['sideMenu'] = "menu/menuProc.php";

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function cetak_pemutihan(){

    	$this->load->library('fpdf');
    	if(empty($_POST)){
    		$data['site'] = $this->uri->segment(3);
	    	$data['no_ba'] = str_replace('_','/',$this->uri->segment(4));
	    	$data['modul'] = $this->uri->segment(5);
	    	$data['is_w'] = $this->input->get('pencarian');
    	}else{
	    	$data['site'] = $this->input->post('kode_pt');
	    	$data['no_ba'] = $this->input->post('kode_ba');
	    	$data['modul'] = $this->input->post('modul');
	    	$data['report'] = $this->input->post('report');    		
    	}
    		




    	if ($data['modul'] == 'report#1' || $data['modul'] == 'report') {
    		$data['first_level'] = $this->laporan_inventory_model->model_laporan_pemutihan_heading($data);
	    	$data['second_level'] = $this->laporan_inventory_model->model_laporan_pemutihan_detail($data);
	    	if ($data['first_level'] == false || $data['second_level'] == false ) {
	    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
	    	}else{
	    		$this->load->view('inventory/laporan/laporan_pemutihanTPM1PDF',$data);	
	    	}
    	}else{
    		$data['first_level'] = $this->laporan_inventory_model->model_laporan_pemutihan_heading($data);
	    	if ($data['first_level'] == false) {
	    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
	    	}else{
	    		$this->load->view('inventory/laporan/laporan_pemutihanTPM2PDF',$data);	
	    	}
    	}
    }

	

	// public function cetak_pemutihan(){
 //    	$this->load->library('fpdf');
 //    	$data['site'] = $this->uri->segment(3);
 //    	$data['no_ba'] = $this->uri->segment(4);
 //    	$data['tipe'] = $this->uri->segment(5);

 //    	if ($data['tipe'] == 1) {
 //    		$data['first_level'] = $this->laporan_inventory_model->model_laporan_pemutihan_heading($data);
	//     	$data['second_level'] = $this->laporan_inventory_model->model_laporan_pemutihan_detail($data);
	//     	if ($data['first_level'] == false || $data['second_level'] == false ) {
	//     		$this->load->view('global/laporan/laporan_kosongPDF',$data);
	//     	}else{
	//     		$this->load->view('inventory/laporan/laporan_pemutihanTPM1PDF',$data);	
	//     	}
 //    	}else{
 //    		$data['first_level'] = $this->laporan_inventory_model->model_laporan_pemutihan_heading($data);
	//     	if ($data['first_level'] == false) {
	//     		$this->load->view('global/laporan/laporan_kosongPDF',$data);
	//     	}else{
	//     		$this->load->view('inventory/laporan/laporan_pemutihanTPM2PDF',$data);	
	//     	}
 //    	}	
 //    }
	
	//pragma mark trans spb
	public function trans_spb(){
		$data['view'] = "inventory/trans_spb.php";
		$data['sideMenu'] = "menu/menuProc.php";

		$this->load->view('mainmenu',$data);
	}

	public function detail_spb(){
		if($this->session->userdata('logged_in','npk')){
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
			$jmldata=$this->inventory_model->record_count_spb($filter);
			$data['results'] = $this->inventory_model->fetch_data_spb($batas,$start,$filter);

			$data['view'] = "inventory/detail_spb.php";
			$data['sideMenu'] = "menu/menuProc.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function get_last_spb(){
		$param['site'] = $this->input->post('kode_pt');
		$data = $this->inventory_model->model_last_spb($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_list_ket(){
		$data = $this->inventory_model->model_list_ket();
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_detail_spb(){
		if($this->session->userdata('logged_in','npk')){
			$param['site_id'] = $this->uri->segment(3);
			$param['no_fpb'] = $this->uri->segment(4);
			$data = $this->inventory_model->model_trans_spb_detail($param);
			$output=array('data'=>$data);
			echo json_encode($output);
		}else{
			$this->load->view('index');
		}
	}

	public function get_heading_spb(){
		if($this->session->userdata('logged_in','npk')){
			$param['site_id'] = $this->uri->segment(3);
			$param['no_fpb'] = $this->uri->segment(4);
			$data = $this->inventory_model->model_trans_spb_heading($param);
			$output=array('data'=>$data);
			echo json_encode($output);
		}else{
			$this->load->view('index');
		}
	}

	public function proses_detail_spb(){
		$method = $this->input->post('method');
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['kode_status'] = $this->input->post('optionStatus');
		$data['domisili'] = $this->input->post('optionLokasi');
		$data['kode_pembebanan'] = $this->input->post('optionPembebanan');
		$data['kode_spb'] = $this->input->post('kode_spb');
		$data['tgl_transaksi'] = $this->input->post('tgl_transaksi');
		$data['kode_bagian'] = $this->input->post('kode_bagian');
		$data['keterangan_heading'] = $this->input->post('keterangan_heading');
		
		$data['lokasi'] = $this->input->post('lokasi');
		$data['tm'] = $this->input->post('tm');
		$data['kode_hiddena'] = $this->input->post('kode_hiddena');
		$data['kode_barcode'] = $this->input->post('kode_barcode');
		$data['kode_barcode_mutasi'] = $this->input->post('kode_barcode_mutasi');
		$data['kode_hiddenb'] = $this->input->post('kode_hiddenb');
		$data['kode_jenis'] = $this->input->post('kode_jenis');
		$data['kode_barang'] = $this->input->post('kode_barang');
		$data['nama_barang'] = $this->tool_model->save($this->input->post('nama_barang'));
		$data['satuan'] = $this->input->post('satuan');
		$data['qty'] = $this->input->post('qty');
		$data['keterangan'] = $this->input->post('keterangan');
		$data['harga'] = $this->input->post('harga');
		$data['total'] = $this->input->post('total');

		$data['kode_npk1'] = $this->input->post('kode_npk1');
		$data['kode_npk2'] = $this->input->post('kode_npk2');
		$data['kode_npk3'] = $this->input->post('kode_npk3');
		$data['bulan_tanam'] = $this->input->post('bulan_tanam');
		$data['tahun_tanam'] = $this->input->post('tahun_tanam');
		$data['periode_panen'] = $this->input->post('periode_panen');
		$data['kode_akt'] = $this->input->post('kode_akt');
		$data['nama_akt'] = $this->input->post('nama_akt');
		$data['status_mutasi'] = $this->input->post('status_mutasi');
		$data['kode_pt_mutasi'] = $this->input->post('kode_pt_mutasi');
		$data['jenis_lok'] = $this->input->post('jenis_lok');

		
		if((count(array_filter($data['kode_barcode_mutasi'])) != count($data['kode_barcode_mutasi'])) && $data['status_mutasi'] == 't') {
		    $output=array('output'=>'empty_barcode_mutasi');
		} else {
			// print_r($data);
			// die();
			$status='';

			$cek_approval = $this->tool_model->cek_approval($data['kode_spb']);
				if($cek_approval){
				$maxOpname = $this->inventory_model->max_tgl_opname($data);
				$tanggalOpname = $maxOpname[0]->max_opname;
				$tgl_opname = strtotime($tanggalOpname); 



				$mydate = explode("/", $data['tgl_transaksi']);

				$my_date = strtotime($mydate[1]."/".$mydate[0]."/".$mydate[2]);


				//$a = $my_date > $tgl_opname;
				$a=true;
				if ($a){
					if($method == 'insert:all'){
						$result = $this->inventory_model->model_proses_spb($data,$status);
					}else if ($method == 'insert:row') {
						$result = $this->inventory_model->model_insert_spb($data,$status);
					}else if($method == 'update'){
						$result = $this->inventory_model->model_update_spb($data);		
					}else if($method == 'hapus'){
						$result = $this->inventory_model->model_hapus_spb($data,$status);
					}else if($method == 'delete'){
						$result = $this->inventory_model->model_delete_spb($data,$status);
					}else{
						$result = "";
					}

					if ($result){
						$output=array('output'=>'true');	
					}else{
						if ($status=='empty_activity'){
							$output=array('output'=>'empty_activity');				
						}else{
							$output=array('output'=>'fail');
						}					
					}
				}else{
					$output=array('output'=>'limited_opname');
				}
			}else{
				$output=array('output'=>'approved');
			}
		}
		echo json_encode($output);
	}


	public function edit_spb(){
		$data['site_id'] = $this->uri->segment(3);
		$data['no_fpb'] = str_replace('_','/',$this->uri->segment(4));
		if($this->session->userdata('logged_in','npk')){
				//list biodata
			$data['site'] = $this->accounting_model->getSiteFullName($data['site_id']);

			$spb_heading = $this->inventory_model->model_trans_spb_heading($data);
			foreach ($spb_heading as $heading_spb){
				$dt = new DateTime($heading_spb->tgl_fpb);
				$data['tgl_spb'] = $dt->format('d/m/Y');
				$data['domisili'] = $heading_spb->domisili;
				$data['status_spb'] = $heading_spb->status_fpb;
				$data['keterangan'] = $heading_spb->keterangan;
				$data['dept'] = $heading_spb->dept;
				$data['pembebanan'] = $heading_spb->beban;
				$data['is_mutasi'] = $heading_spb->is_mutasi;
				$data['pt_mutasi'] = $heading_spb->pt_mutasi;
				$data['site_mutasi'] = $this->accounting_model->getSiteFullName(trim($data['pt_mutasi']));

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

				$data['h_flag'] = $heading_spb->flag;

				$data['npk_pemohon'] = $heading_spb->npk_pemohon;
				$data['nama_pemohon'] = $heading_spb->nama_pemohon;

				$data['npk_atasan'] = $heading_spb->npk_atasan;
				$data['nama_atasan'] = $heading_spb->nama_atasan;

				$data['npk_ktu'] = $heading_spb->npk_ktu;
				$data['nama_ktu'] = $heading_spb->nama_ktu;
			}
			$data['countDetail']=0;
			$data['detail'] = $this->inventory_model->model_trans_spb_detail($data);
			if ($data['detail']){
				$data['countDetail'] =count($data['detail'] );	
			}
			
			$data['view'] = "inventory/trans_spb.php";
			$data['sideMenu'] = "menu/menuProc.php";

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function report_po(){
		$data['view'] = "inventory/laporan/report_po.php";
		$data['sideMenu'] = "menu/menuProc.php";

		$this->load->view('mainmenu',$data);
	}

	public function list_jenis_barang2(){
		$data['kode_pt']=$this->uri->segment(3);
		$data = $this->inventory_model->get_jenis_barang($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function barang_po(){
		$data['kode_pt']=$this->input->post('kode_pt');
		$data['no_po']=$this->input->post('no_po');
		$data['no_pr']=$this->input->post('no_pr');
		$data = $this->inventory_model->get_barang_po($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function cetak_rpt_po(){
		$this->load->library('fpdf');
		$data['kode_pt']=$this->input->post('site-id');
		$data['export']=$this->input->post('export');
		$data['lokasi']=$this->input->post('optionlokasi');
		$data['bbm']=$this->input->post('optionbbm');
		$data['status_po']=$this->input->post('optionpo');
		$data['status_ppn']=$this->input->post('optionppn');
		$data['jenis_pr']=$this->input->post('optionjenis');
		$data['no_pr']=$this->input->post('no_pr');
		$data['no_po']=$this->input->post('no_po');
		$data['periode_awal']=$this->format_tanggal($this->input->post('tgl_po1'));
		$data['periode_akhir']=$this->format_tanggal($this->input->post('tgl_po2'));
		$data['mata_uang']=$this->input->post('uang');
		$data['kode_barcode']=$this->input->post('barcode-id');
		$data['kode_jenis']=$this->input->post('jenis-id');
		$aksi=$this->input->post('aksi');

		if ($aksi == '1'){
			$data['judul'] = 'Rekap Purchase Order';
			$data['firstlevel'] = $this->laporan_inventory_model->firstlevelPO($data);
			$this->load->view('inventory/laporan/inv_rpt_2.1.php',$data);
		}else if ($aksi == '2'){
			$data['judul'] = 'Purchase Order';
			$data['firstlevel'] = $this->laporan_inventory_model->firstlevelPO($data);
			$data['secondlevel'] = $this->laporan_inventory_model->secondLevelPo($data);
			$data['autorisasi'] = $this->laporan_inventory_model->autorisasiPR($data);
			$this->load->view('inventory/laporan/inv_rpt2.2.php',$data);
		}else if ($aksi == '3'){
			$data['judul'] = 'Purchase Order';
			$data['firstlevel'] = $this->laporan_inventory_model->firstlevelPO($data);
			$data['secondlevel'] = $this->laporan_inventory_model->secondLevelPo($data);
			$this->load->view('inventory/laporan/inv_rpt2.3.php',$data);
		}if ($aksi == '4'){
			$data['judul'] = 'Rekap Purchase Order';
			$data['firstlevel'] = $this->laporan_inventory_model->firstlevelPO($data);
			$this->load->view('inventory/laporan/inv_rpt2.4.php',$data);
		}
	}

	public function report_ttg(){
		$data['view'] = "inventory/laporan/report_ttg.php";
		$data['sideMenu'] = "menu/menuProc.php";

		$this->load->view('mainmenu',$data);
	}



	public function cetak_fpb(){
    	$this->load->library('fpdf');
    	if(empty($_POST)){
    		$data['site'] = $this->uri->segment(3);
	    	$data['no_fpb'] = $this->uri->segment(4);
	    	$modul  = $this->uri->segment(5);
	    	$data['is_w'] = $this->input->get('pencarian');
    	}else{
    		$data['site'] = $this->input->post('kode_pt');
	    	$data['no_fpb'] = $this->input->post('kode_spb');
			$modul  = $this->input->post('modul');
    	}

    	$data['first_level'] = $this->laporan_inventory_model->model_laporan_fpb_heading($data);
    	$data['second_level'] = $this->laporan_inventory_model->model_laporan_fpb_detail($data);

    	//echo $modul;
    	// print_r($data);
    	//die();
    	if ($data['first_level'] == false || $data['second_level'] == false ) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$modul = str_replace('_','#', $modul);
    		if ($modul == 'report#1' || $modul == 'report') {
    			$this->load->view('inventory/laporan/laporan_spbPDF',$data);
    		}else{
    			$this->load->view('inventory/laporan/laporan_spbAssetPDF',$data);	
    		}
    	}
    }

    //pragma mark report PPB
    public function report_ppb(){
		$data['view'] = "inventory/report_ppb.php";
		$data['sideMenu'] = "menu/menuProc.php";

		$this->load->view('mainmenu',$data);
	}

	public function get_list_ppb(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['is_report'] = $this->input->post('attr-report');
		$data['open'] = $this->input->post('open');
		$data = $this->inventory_model->get_list_ppb_data($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_list_ppb_barcode(){
		$data['kode_pt'] = $this->uri->segment(3);
		$data['no_ppb'] = $this->uri->segment(4);
		$data['tipe'] = $this->uri->segment(5);
		if ($data['tipe'] == '2') {
			$data['barcode'] = $this->uri->segment(6);
		}
		
		$data = $this->inventory_model->get_list_ppb_barcode($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_list_ppb_barang(){
		$data['kode_pt'] = $this->uri->segment(3);
		$data['no_ppb'] = $this->uri->segment(4);
		$data['tipe'] = $this->uri->segment(5);
		if ($data['tipe'] == '2') {
			$data['barang'] = $this->uri->segment(6);
		}
		$data = $this->inventory_model->get_list_ppb_barang($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function format_tanggal($test){
		$cp = explode('/',$test);
		$rp = $cp[2]."-".$cp[1]."-".$cp[0];
		return $rp;
	}

	public function cetak_report_ppb(){
	
    	$this->load->library('fpdf');
		$data['tipe'] = $this->input->post('tipe');
		$data['export'] = $this->input->post('export');
		$data['site'] = $this->input->post('input-site-id');
		$data['no_ppb'] = $this->input->post('input-nomer-id');		
		$data['periode1'] = $this->format_tanggal($this->input->post('input-periode1'));
		$data['periode2'] = $this->format_tanggal($this->input->post('input-periode2'));
		$data['barcode'] = $this->input->post('input-barcode-id');
		$data['barang'] = $this->input->post('input-barang-id');
		$data['lokasi'] = $this->input->post('optionLokasi');
		$data['jenis'] = $this->input->post('optionJenis');
		$data['status'] = $this->input->post('status');
		$data['is_rep'] = '1';
		$data['status_bayar'] = $this->input->post('status_bayar');
		$data['kode_suplier'] = $this->input->post('input_kode_suplier');


		$data['site_name'] = $this->accounting_model->getSiteFullName($data['site']);
    	if ($data['site_name'] == false && $data['tipe'] != '3') {
    		$this->load->view('global/laporan/laporan_kosongPDF');
    	}else{
    		if ($data['tipe'] == 1) {
    			$data['result'] = $this->laporan_inventory_model->model_laporan_ppb_rekap($data);

    			if ($data['result'] == FALSE) {
	    			$this->load->view('global/laporan/laporan_kosongPDF',$data);
	    		}else{
	    			$this->load->view('inventory/laporan/laporan_ppb_rekapPDF',$data);
	    		}
    		}else if($data['tipe'] == 2) {
    			$data['first_level'] = $this->laporan_inventory_model->model_laporan_ppb_heading($data);
    			$data['second_level'] = $this->laporan_inventory_model->model_laporan_ppb_detail($data);
    			if ($data['first_level'] == FALSE || $data['second_level'] == FALSE) {
	    			$this->load->view('global/laporan/laporan_kosongPDF',$data);
	    		}else{
	    			$this->load->view('inventory/laporan/laporan_ppb_detailPDF',$data);
	    		}
    		}elseif ($data['tipe'] == '3'){

				$data['judul'] = 'Rekap Tanda terima Gudang';
				$data['firstlevel'] = $this->laporan_inventory_model->history_ppb($data);
				if($data['export'] == 'PDF'){
					$this->load->view('inventory/laporan/inv_rpt_3.3.php',$data);
				}else{
					$this->load->view('inventory/laporan/inv_rpt_3.5.php',$data);
				}
				
			}
    	}
	}


    //pragma mark report PR
    public function report_permintaan_barang(){
		$data['view'] = "inventory/report_permintaan_barang.php";
		$data['sideMenu'] = "menu/menuProc.php";

		$this->load->view('mainmenu',$data);
	}

	public function get_list_pr(){
		$data['kode_pt'] = $this->uri->segment(3);
		$data = $this->inventory_model->get_list_pr_data($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_list_currency(){
		$data['kode_pt'] = '';
		$data['is_currency'] = $this->uri->segment(4);
		$data = $this->inventory_model->get_list_pr_data($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_list_pr_barcode(){
		$data['kode_pt'] = $this->uri->segment(3);
		$data['no_pr'] = $this->uri->segment(4);
		$data['tipe'] = $this->uri->segment(5);
		if ($data['tipe'] == '2') {
			$data['barcode'] = $this->uri->segment(6);
		}
		
		$data = $this->inventory_model->get_list_pr_barcode($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_list_pr_barang(){
		$data['kode_pt'] = $this->uri->segment(3);
		$data['no_pr'] = $this->uri->segment(4);
		$data['tipe'] = $this->uri->segment(5);
		if ($data['tipe'] == '2') {
			$data['barang'] = $this->uri->segment(6);
		}
		$data = $this->inventory_model->get_list_pr_barang($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function cetak_report_permintaan_barang(){
    	$this->load->library('fpdf');
		$data['tipe'] = $this->input->post('tipe');
		$data['export'] = $this->input->post('export');
		$data['site'] = $this->input->post('input-site-id');
		$data['no_pr'] = $this->input->post('input-nomer-id');
		$data['periode1'] = $this->format_tanggal($this->input->post('input-periode1'));
		$data['periode2'] = $this->format_tanggal($this->input->post('input-periode2'));
		$data['mata_uang'] = $this->input->post('input-uang-id');
		$data['barcode'] = $this->input->post('input-barcode-id');
		$data['barang'] = $this->input->post('input-barang-id');
		$data['lokasi'] = $this->input->post('optionLokasi');
		$data['jenis'] = $this->input->post('optionJenis');

		$data['site_name'] = $this->accounting_model->getSiteFullName($data['site']);
    	if ($data['site_name'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF');
    	}else{
    		if ($data['tipe'] == 1) {
    			$data['result'] = $this->laporan_inventory_model->model_laporan_pr_rekap($data);

    			if ($data['result'] == FALSE) {
	    			$this->load->view('global/laporan/laporan_kosongPDF',$data);
	    		}else{
	    			$this->load->view('inventory/laporan/laporan_pr_rekapPDF',$data);
	    		}
    		}else{
    			$data['first_level'] = $this->laporan_inventory_model->model_laporan_pr_heading($data);
    			$data['second_level'] = $this->laporan_inventory_model->model_laporan_pr_detail($data);
    			if ($data['first_level'] == FALSE || $data['second_level'] == FALSE) {
	    			$this->load->view('global/laporan/laporan_kosongPDF',$data);
	    		}else{
	    			$this->load->view('inventory/laporan/laporan_pr_detailPDF',$data);
	    		}
    		}	
    	}
	}

	//pragma mark report SPB
    public function report_spb(){
		$data['view'] = "inventory/report_spb.php";
		$data['sideMenu'] = "menu/menuProc.php";

		$this->load->view('mainmenu',$data);
	}

	public function get_list_spb_rep(){
		$data['kode_pt'] = $this->uri->segment(3);
		$data = $this->inventory_model->get_list_spb_data($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_list_lokasi(){
		$data['kode_pt'] = '';
		$data = $this->inventory_model->get_list_spb_data($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_list_asset(){
		$data['kode_pt'] = $this->uri->segment(3);
		$data = $this->inventory_model->get_list_asset($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_list_fpb_barcode(){
		$data['kode_pt'] = $this->uri->segment(3);
		$data['no_fpb'] = $this->uri->segment(4);
		$data['tipe'] = $this->uri->segment(5);
		if ($data['tipe'] == '2') {
			$data['barcode'] = $this->uri->segment(6);
		}
		
		$data = $this->inventory_model->get_list_fpb_barcode($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_list_fpb_barang(){
		$data['kode_pt'] = $this->uri->segment(3);
		$data['no_fpb'] = $this->uri->segment(4);
		$data['tipe'] = $this->uri->segment(5);
		if ($data['tipe'] == '2') {
			$data['barang'] = $this->uri->segment(6);
		}
		$data = $this->inventory_model->get_list_fpb_barang($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function cetak_report_spb(){
    	$this->load->library('fpdf');
		$data['tipe']     = $this->input->post('tipe');
		$data['export']   = $this->input->post('export');
		$data['site']     = $this->input->post('input-site-id');
		$data['no_fpb']   = $this->input->post('input-nomer-id');
		$data['periode1'] = $this->format_tanggal($this->input->post('input-periode1'));
		$data['periode2'] = $this->format_tanggal($this->input->post('input-periode2'));
		$data['lokasi']   = $this->input->post('input-lokasi-id');
		$data['asset']    = $this->input->post('input-asset-id');
		$data['barcode']  = $this->input->post('input-barcode-id');
		$data['barang']   = $this->input->post('input-barang-id');
		$data['dept']     = $this->input->post('input-bagian-id');
		$data['closed']   = $this->input->post('optionStatus');
		$data['is_rep']   = '1';

		$data['site_name'] = $this->accounting_model->getSiteFullName($data['site']);
    	if ($data['site_name'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF');
    	}else{
    		if ($data['tipe'] == 1) {
    			$data['result'] = $this->laporan_inventory_model->model_laporan_fpb_rekap($data);
    			if ($data['result'] == FALSE) {
	    			$this->load->view('global/laporan/laporan_kosongPDF',$data);
	    		}else{
	    			$this->load->view('inventory/laporan/laporan_spb_rekapPDF',$data);
	    		}
    		}else if($data['tipe'] == 2){
    			$data['first_level'] = $this->laporan_inventory_model->model_laporan_fpb_heading($data);
    			$data['second_level'] = $this->laporan_inventory_model->model_laporan_fpb_detail($data);
    			if ($data['first_level'] == FALSE || $data['second_level'] == FALSE) {
	    			$this->load->view('global/laporan/laporan_kosongPDF',$data);
	    		}else{
	    			if ($data['dept'] == '1') {
	    				$this->load->view('inventory/laporan/laporan_spb_detailPDF',$data);
	    			}else{
	    				$this->load->view('inventory/laporan/laporan_spbAsset_detailPDF',$data);
	    			}
	    			
	    		}
    		}else{    			
    			$data['first_level'] = $this->laporan_inventory_model->model_laporan_fpb_heading($data);
    			$data['second_level'] = $this->laporan_inventory_model->model_laporan_fpb_detail($data);
    			if ($data['first_level'] == FALSE || $data['second_level'] == FALSE) {
	    			$this->load->view('global/laporan/laporan_kosongPDF',$data);
	    		}else{
	    			if ($data['dept'] == '1') {
	    				$this->load->view('inventory/laporan/laporan_spb_headingPDF',$data);
	    			}else{
	    				$this->load->view('inventory/laporan/laporan_spbAsset_headingPDF',$data);
	    			}
	    			
	    		}
    		}		
    	}
	}

	//pragma mark report pemutihan
    public function report_pemutihan(){
		$data['view'] = "inventory/report_pemutihan_barang.php";
		$data['sideMenu'] = "menu/menuProc.php";

		$this->load->view('mainmenu',$data);
	}

	public function get_list_pemutihan(){
		$data['kode_pt'] = $this->uri->segment(3);
		$data = $this->inventory_model->get_list_pemutihan_data($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_list_pemutihan_barcode(){
		$data['kode_pt'] = $this->uri->segment(3);
		$data['no_ba'] = $this->uri->segment(4);
		$data['tipe'] = $this->uri->segment(5);
		if ($data['tipe'] == '2') {
			$data['barcode'] = $this->uri->segment(6);
		}
		
		$data = $this->inventory_model->get_list_pemutihan_barcode($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_list_pemutihan_barang(){
		$data['kode_pt'] = $this->uri->segment(3);
		$data['no_ba'] = $this->uri->segment(4);
		$data['tipe'] = $this->uri->segment(5);
		if ($data['tipe'] == '2') {
			$data['barang'] = $this->uri->segment(6);
		}
		$data = $this->inventory_model->get_list_pemutihan_barang($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function cetak_report_pemutihan_barang(){
    	$this->load->library('fpdf');
		$data['tipe'] = $this->input->post('tipe');
		$data['export'] = $this->input->post('export');
		$data['site'] = $this->input->post('input-site-id');
		$data['no_ba'] = $this->input->post('input-nomer-id');
		$data['periode1'] = $this->format_tanggal($this->input->post('input-periode1'));
		$data['periode2'] = $this->format_tanggal($this->input->post('input-periode2'));
		$data['barcode'] = $this->input->post('input-barcode-id');
		$data['barang'] = $this->input->post('input-barang-id');
		$data['lokasi'] = $this->input->post('optionLokasi');
		$data['jenis'] = $this->input->post('optionJenis');
		$data['report'] = '1';	


		$data['site_name'] = $this->accounting_model->getSiteFullName($data['site']);
    	if ($data['site_name'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF');
    	}else{
    		if ($data['tipe'] == 1) {
    			$data['result'] = $this->laporan_inventory_model->model_laporan_pemutihan_rekap($data);

    			if ($data['result'] == FALSE) {
	    			$this->load->view('global/laporan/laporan_kosongPDF',$data);
	    		}else{
	    			$this->load->view('inventory/laporan/laporan_pemutihan_rekapPDF',$data);
	    		}
    		}else if($data['tipe'] == 2) {
    			$data['first_level'] = $this->laporan_inventory_model->model_laporan_pemutihan_heading($data);
    			$data['second_level'] = $this->laporan_inventory_model->model_laporan_pemutihan_detail($data);
    			if ($data['first_level'] == FALSE || $data['second_level'] == FALSE) {
	    			$this->load->view('global/laporan/laporan_kosongPDF',$data);
	    		}else{
	    			$this->load->view('inventory/laporan/laporan_pemutihan_detailPDF',$data);
	    		}
    		}else{
    			$data['first_level'] = $this->laporan_inventory_model->model_laporan_pemutihan_heading($data);
    			$data['second_level'] = $this->laporan_inventory_model->model_laporan_pemutihan_detail($data);
    			if ($data['first_level'] == FALSE || $data['second_level'] == FALSE) {
	    			$this->load->view('global/laporan/laporan_kosongPDF',$data);
	    		}else{
	    			$this->load->view('inventory/laporan/laporan_pemutihan_headingPDF',$data);
	    		}
    		}		
    	}
	}

	public function jenis_po(){
		$data['kode_pt']=$this->input->post('kode_pt');
		$data['no_po']=$this->input->post('no_po');
		$data['no_pr']=$this->input->post('no_pr');
		$data = $this->inventory_model->get_jenis_po($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_list_ttg(){
		$data['kode_pt']=$this->uri->segment(4);
		$data['status_ttg']=$this->uri->segment(3);
		$data['no_po'] =$this->uri->segment(5);
		$data['no_po'] = str_replace('_','/',$data['no_po']);
		if ($data['status_ttg'] =='3'){
			$data['status_ttg'] ="";
		}
		$data = $this->inventory_model->listTtg($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function barang_ttg(){
		$data['kode_pt']=$this->input->post('kode_pt');
		$data['no_po']=$this->input->post('no_po');
		$data['no_ttg']=$this->input->post('no_ttg');
		$data = $this->inventory_model->get_barang_ttg($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function jenis_ttg(){
		$data['kode_pt']=$this->input->post('kode_pt');
		$data['no_po']=$this->input->post('no_po');
		$data['no_ttg']=$this->input->post('no_ttg');
		$data = $this->inventory_model->get_jenis_ttg($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function cetak_rpt_ttg(){
		$this->load->library('fpdf');
		$data['export'] = $this->input->post('export');
		$data['kode_pt']=$this->input->post('site-id');
		$data['jenis_pr']=$this->input->post('optionjenis');
		$data['no_po']=$this->input->post('no_po');
		$data['no_ttg']=$this->input->post('no_ttg');
		$data['periode_awal']=$this->format_tanggal($this->input->post('tgl_ttg1'));
		$data['periode_akhir']=$this->format_tanggal($this->input->post('tgl_ttg2'));
		$data['mata_uang']=$this->input->post('uang');
		$data['kode_barcode']=$this->input->post('barcode-id');
		$data['kode_jenis']=$this->input->post('jenis-id');
		$data['dept']=$this->input->post('dept-id');
		$aksi=$this->input->post('aksi');

		if ($aksi == '1'){
			$data['judul'] = 'Rekap Tanda terima Gudang';
			$data['firstlevel'] = $this->laporan_inventory_model->firstlevelTtg($data);
			$this->load->view('inventory/laporan/inv_rpt_3.1.php',$data);
		}else if ($aksi == '2'){
			$data['judul'] = 'Tanda Terima Gudang';
			$data['firstlevel'] = $this->laporan_inventory_model->firstlevelTtg($data);
			$data['secondlevel'] = $this->laporan_inventory_model->secondLevelTtg($data);
			$this->load->view('inventory/laporan/inv_rpt3.2.php',$data);
		}elseif ($aksi == '3'){
			$data['judul'] = 'Rekap Tanda terima Gudang';
			$data['firstlevel'] = $this->laporan_inventory_model->firstlevelTtg($data);
			$this->load->view('inventory/laporan/inv_rpt_3.3.php',$data);
		}elseif ($aksi == '4'){
			$data['judul'] = 'Tanda Terima Gudang';
			$data['firstlevel'] = $this->laporan_inventory_model->secondLevelTtg($data);
			$this->load->view('inventory/laporan/inv_rpt_3.4.php',$data);
		}if ($aksi == '5'){
			$this->load->library('excel');
			$data['firstlevel'] = $this->laporan_inventory_model->secondLevelTtg($data);
			$this->load->view('inventory/laporan/inv_rpt4.5.php',$data);
		}
	}

	public function get_skb_head(){
		$data['no_skb']=$this->uri->segment(3);
		$data = $this->inventory_model->get_skb_heading($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function skb_detail(){
		$data['no_skb'] = str_replace('_','/',$this->uri->segment(3));
		$data = $this->inventory_model->get_skb_detail($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function report_skb(){
		$data['view'] = "inventory/laporan/report_skb.php";
		$data['sideMenu'] = "menu/menuProc.php";

		$this->load->view('mainmenu',$data);
	}

	public function cetak_rpt_skb(){
		$this->load->library('fpdf');
		$data['kode_pt']=$this->input->post('site-id');
		$data['export']=$this->input->post('export');
		$data['kebun']=$this->input->post('optionkebun');
		$data['no_skb']=$this->input->post('no_skb');
		$data['no_spb']=$this->input->post('no_spb');
		$data['periode_awal']=$this->format_tanggal($this->input->post('tgl_skb1'));
		$data['periode_akhir']=$this->format_tanggal($this->input->post('tgl_skb2'));
		$data['asset']=$this->input->post('asset');
		$data['kode_barcode']=$this->input->post('barcode-id');
		$data['kode_jenis']=$this->input->post('jenis-id');
		$data['dept']=$this->input->post('dept-id');
		$aksi=$this->input->post('aksi');

		if ($aksi == '1'){
			$data['judul'] = 'Rekap Slip Keluar barang';
			$data['firstlevel'] = $this->laporan_inventory_model->firstlevelSkb($data);
			$this->load->view('inventory/laporan/inv_rpt5.1.php',$data);
		}else if ($aksi == '2'){
			$data['judul'] = 'Slip Keluar Barang';
			$data['firstlevel'] = $this->laporan_inventory_model->firstlevelSkb($data);
			$data['secondlevel'] = $this->laporan_inventory_model->secondLevelSkb($data);
			$this->load->view('inventory/laporan/inv_rpt5.2.php',$data);
		}else if ($aksi =='3'){
			$data['judul'] = 'Slip Keluar Barang';
			$data['group_dept'] = $this->laporan_inventory_model->group_dept_skb($data);
			$data['group_lokasi'] = $this->laporan_inventory_model->group_lokasi_skb($data);
			$data['firstlevel'] = $this->laporan_inventory_model->firstlevelSkb($data);
			$data['secondlevel'] = $this->laporan_inventory_model->secondLevelSkb($data);
			$this->load->view('inventory/laporan/inv_rpt5.3.php',$data);
		}if ($aksi == '4'){
			$data['judul'] = 'Rekap Slip Keluar barang';
			$this->load->library('excel');
			$data['firstlevel'] = $this->laporan_inventory_model->secondLevelSkb($data);
			$this->load->view('inventory/laporan/inv_rpt5.4.php',$data);
		}
	}

	public function barang_skb(){
		$data['kode_pt']=$this->input->post('kode_pt');
		$data['no_spb']=$this->input->post('no_spb');
		$data['no_skb']=$this->input->post('no_skb');
		$data = $this->inventory_model->get_barang_skb($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function jenis_skb(){
		$data['kode_pt']=$this->input->post('kode_pt');
		$data['no_spb']=$this->input->post('no_spb');
		$data['no_skb']=$this->input->post('no_skb');
		$data = $this->inventory_model->get_jenis_skb($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function report_inventory(){
		$data['view'] = "inventory/laporan/report_inventory.php";
		$data['sideMenu'] = "menu/menuProc.php";

		$this->load->view('mainmenu',$data);
	}

	public  function cetak_rpt_inventory(){
		$this->load->library('fpdf');
		$data['kode_pt'] = $this->input->post('site-id');
		$data['dept'] = $this->input->post('dept-id');
		$data['barcode'] = $this->input->post('barcode-id');
		$data['jenis'] = $this->input->post('jenis-id');
		$data['harga1'] = $this->tool_model->getAmount($this->input->post('harga1'));
		$data['harga2'] = $this->tool_model->getAmount($this->input->post('harga2'));
		$data['stock1'] = $this->tool_model->getAmount($this->input->post('stock1'));
		$data['stock2'] = $this->tool_model->getAmount($this->input->post('stock2'));
		$aksi = $this->input->post('aksi');
		if ($aksi == '1'){
			$data['group_pt'] = $this->laporan_inventory_model->pt_master_barang($data);
			$data['group_jenis'] = $this->laporan_inventory_model->kode_jenis_master_barang($data);
			$data['detail'] = $this->laporan_inventory_model->firstLevelInventory($data);
			$data['judul'] = 'Master Barang Inventory';
	    	$this->load->view('inventory/laporan/inv_rpt6.1.php',$data);		
		}else if ($aksi=='2'){
			$this->load->library('excel');
			$data['detail'] = $this->laporan_inventory_model->firstLevelInventory($data);
    		$this->load->view('inventory/laporan/excel_inventory',$data);
		}
		
	}

	public function report_asset(){
		$data['view'] = "inventory/laporan/report_asset.php";
		$data['sideMenu'] = "menu/menuProc.php";

		$this->load->view('mainmenu',$data);
	}
	
	//pragma mark auth
	public function utility_authorisasi(){
		//$data['auth'] = $this->accounting_model->get_auth_site();
		$data['view'] = "inventory/utility_authorisasi.php";
		$data['sideMenu'] = "menu/menuProc.php";
		$this->load->view('mainmenu',$data);
	}

	public function get_authorisasi(){
		$param['site'] = $this->input->post('kode_pt');
		$param['domisili'] = $this->input->post('domisili');
		$data = $this->accounting_model->get_auth_site($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}


	public function insert_detail_authorisasi(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['domisili'] = $this->input->post('optionLokasi');
		$data['kode_npk1'] = $this->input->post('kode_npk1');
		$data['kode_npk2'] = $this->input->post('kode_npk2');
		$data['kode_npk3'] = $this->input->post('kode_npk3');
		$data['kode_npk4'] = $this->input->post('kode_npk4');
		$data['kode_npk5'] = $this->input->post('kode_npk5');
		$data['kode_npk6'] = $this->input->post('kode_npk6');
		$data['kode_npk7'] = $this->input->post('kode_npk7');

		$sql = $this->accounting_model->model_insert_detail_auth($data);

		if ($sql){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'fail');
		}
		echo json_encode($output);
	}

	public function utility_plafond(){
		//$data['plafond'] = $this->accounting_model->get_plafond_site();
		$data['view'] = "inventory/utility_plafond.php";
		$data['sideMenu'] = "menu/menuProc.php";
		$this->load->view('mainmenu',$data);
	}

	public function get_plafond(){
		if($this->session->userdata('logged_in','npk')){
			$param['site'] = $this->uri->segment(3);
			$data = $this->accounting_model->get_plafond_site($param);
			$output=array('data'=>$data);
			echo json_encode($output);
		}else{
			$this->load->view('index');
		}
	}

	public function insert_detail_plafond(){
		$data['site'] = $this->input->post('input-site-id');
		$data['nilai'] = str_replace('.','', $this->input->post('input-nilai-id'));
        $data['nilai'] = str_replace(',','.',$data['nilai']);

		$sql = $this->accounting_model->model_insert_detail_plafond($data);

		if ($sql){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'fail');
		}
		echo json_encode($output);
	}

	public  function cetak_rpt_asset(){
		$this->load->library('fpdf');
		$data['kode_pt'] = $this->input->post('site-id');
		$data['dept'] = $this->input->post('dept-id');
		$data['barcode'] = $this->input->post('barcode-id');
		$data['jenis'] = $this->input->post('jenis-id');
		$data['pic'] = $this->input->post('pic');
		$data['status'] = $this->input->post('status');
		$data['harga1'] = $this->tool_model->getAmount($this->input->post('harga1'));
		$data['harga2'] = $this->tool_model->getAmount($this->input->post('harga2'));
		$data['stock1'] = $this->tool_model->getAmount($this->input->post('stock1'));
		$data['stock2'] = $this->tool_model->getAmount($this->input->post('stock2'));
		$aksi = $this->input->post('aksi');
		if ($aksi == '1'){
			$data['group_pt'] = $this->laporan_inventory_model->pt_master_asset($data);
			$data['group_jenis'] = $this->laporan_inventory_model->kode_jenis_master_asset($data);
			$data['detail'] = $this->laporan_inventory_model->firstLevelAsset($data);

			$data['judul'] = 'Master Barang Inventory';
	    	$this->load->view('inventory/laporan/inv_rpt7.1.php',$data);
		}else if ($aksi=='2'){
			$this->load->library('excel');
			$data['detail'] = $this->laporan_inventory_model->firstLevelAsset($data);
    		$this->load->view('inventory/laporan/excel_asset',$data);
		}
		
	
	}
	
	public function backup(){
		$data['site'] = $this->accounting_model->fetch_site_data();
		$data['view'] = "inventory/formBackup.php";
		$data['sideMenu'] = "menu/menuProc.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function backup_proses(){
		$data['site'] = $this->input->post('site-id');		
		$data['periode1'] = $this->input->post('periodeAwal');
		$data['periode2'] = $this->input->post('periodeAkhir');	
		$data['pr']  = $this->input->post('input-pr-id');	
		$data['po']  = $this->input->post('input-po-id');	
		$data['ttg'] = $this->input->post('input-ttg-id');	
		$data['spb'] = $this->input->post('input-spb-id');	
		$data['skb'] = $this->input->post('input-skb-id');	
		$data['master_suplier'] = $this->input->post('master_suplier');
		$data['master_jenis'] = $this->input->post('master_jenis');
		$data['master_inventory'] = $this->input->post('master_inventory');
		$data['master_asset'] = $this->input->post('master_asset');
		$data['master_so'] = $this->input->post('master_so');
		


		$sql = $this->tool_model->backup_inventory($data);
		if ($sql){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
			$this->master->log('Backup Sales');
		}
		
		
		echo json_encode($output);	
	}

	public function restore(){
		$data['view'] = "inventory/formrestore.php";
		$data['sideMenu'] = "menu/menuProc.php";
	
		$this->load->view('mainmenu',$data);
	}

	
	//pragma mark utility stock opname
	public function stock_opname_pembibitan(){
		$data['view'] = "inventory/stock_opname_bibit.php";
		$data['sideMenu'] = "menu/menuProc.php";
		$this->load->view('mainmenu',$data);
	}
	public function get_id_batch(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->inventory_model->model_batch_list($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	public function get_last_noreg_batch(){
		$param['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->inventory_model->model_last_noreg_batch($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	public function list_sop_detail(){
		$param['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->inventory_model->model_sop_detail($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	public function utility_stock_opname(){
		//$data['auth'] = $this->accounting_model->get_auth_site();
		$data['view'] = "inventory/utility_stock_opname.php";
		$data['sideMenu'] = "menu/menuProc.php";
		$this->load->view('mainmenu',$data);
	}

	public function get_periode_opname(){
		if($this->session->userdata('logged_in','npk')){
			$param['site_id'] = $this->uri->segment(3);
			$data = $this->inventory_model->model_periode_opname($param);
			$output=array('data'=>$data);
			echo json_encode($output);
		}else{
			$this->load->view('index');
		}
	}

	public function proses_stock_opname(){
		$data['kode_pt']	   	= $this->input->post('site_id');
        $data['barcode']	   	= $this->input->post('barcode');
        $data['tgl_opname']    	= $this->input->post('tgl_opname');
        $data['periode_awal']  	= $this->input->post('periode_awal');
        $data['periode_akhir'] 	= $this->input->post('periode_akhir');
        $data['dept'] 		   	= $this->input->post('dept');
       	
       	if($data['tgl_opname'] !=''){
       		$cek = $this->inventory_model->cek_opname($data);	
       	}else{
       		$cek = false;
       	}
        
        $last_cek_opname		= $this->inventory_model->cek_opname_last($data);
        $tgl_last_opname		= $last_cek_opname[0]->tgl_opname;
 		$cek_tgl_opname 		= $data['tgl_opname'] != $tgl_last_opname;

 		if( $tgl_last_opname != '' && !$cek_tgl_opname ){
 			$cek_closed_last_opname = $this->inventory_model->cek_closed_opname($data);
 		}else{
 			$cek_closed_last_opname = false;
 		}
 		

		if ($cek){
			$output=array('output'=>'true');
 		}else if ($cek_tgl_opname){
			$output=array('output'=>'not_last_opname');
 		}else if ($cek_closed_last_opname > 0){
			$output=array('output'=>'last_opname_not_closed');
 		}else{
			$sql = $this->inventory_model->proses_so($data);
			if ($sql){
				
				$output=array('output'=>'true');
			}else{
				$output=array('output'=>'false');
			}
		}
		echo json_encode($output);

	}

	public function list_so(){
		$data['kode_pt'] = $this->input->post('site_id');
        $data['barcode'] = $this->input->post('barcode');
        $data['tgl_opname']  = $this->input->post('tgl_opname');
        $data['kode_jenis']  = $this->input->post('kode_jenis');
        $data['dept'] = $this->input->post('dept');
		$data   = $this->inventory_model->get_list_so($data);
		$output = array('data'=>$data);
		echo json_encode($output);
	}

	public function update_stock_opname(){
		$data['kode_pt'] = $this->input->post('input-site');
        $data['dept'] = $this->input->post('optionDept');
        $data['tgl_opname'] = $this->input->post('input-periode2');
        $data['kode_jenis']  = $this->input->post('kode_jenis');
        $data['no_npk1']  = $this->input->post('no_npk1');
        $data['no_npk2']  = $this->input->post('no_npk2');
		$data['sync'] = $this->input->post('sync');


		// $dataDetail = array(
		// 	'kode_barcode' => $this->input->post('barcode'),
		// 	'lastCode' => $this->input->post('last_code'),
		// 	'satuan' => $this->input->post('satuan'),
		// 	'fisik' => $this->input->post('fisik'),
		// 	'harga' => $this->input->post('harga'),
		// 	'stock' => $this->input->post('stock')
		// );		

		if($data['no_npk1'] != '' && $data['no_npk2'] != ''){
			$status='';
			$sql = $this->inventory_model->updateSO($data,$status);	
		
			if($status == 'not_match'){
				$output=array('output'=>'not_match');	
			}else{
				if ($sql){
					$output=array('output'=>'true');	
				}else{
					$output=array('output'=>'false');
				}	
			}
			
		}else{
			$output=array('output'=>'NPK approval harus diisi!!!');	
		}
				
	
		echo json_encode($output);
	}

	public function so_delete_detail(){
		$data['kode_barcode'] = $this->input->post('id1');
		$data['kode_pt'] = $this->input->post('id_heading1');
		$data['dept'] = $this->input->post('id_heading2');
		$data['tgl_opname'] = $this->input->post('id_heading3');		
		$data['kode_jenis'] = $this->input->post('id_heading4');

		$result = $this->inventory_model->delete_detail_so($data);
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);

	}

	public function so_delete_detail_all(){
		
		$data['kode_pt'] = $this->input->post('id1');
		$data['dept'] = $this->input->post('id2');
		$data['tgl_opname'] = $this->input->post('id3');
		$data['kode_jenis'] = $this->input->post('id4');
		$result = $this->inventory_model->delete_detail_so($data);
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);

	}

	public function update_flag_so(){	
		$data['kode_pt'] = $this->input->post('id1');
		$data['dept'] = $this->input->post('id2');
		$data['tgl_opname'] = $this->input->post('id3');
		$data['kode_jenis'] = $this->input->post('id4');

		$sql = $this->db->query("select no_transaksi from inventory.master_barang_stock_opname where kode_pt='".$data['kode_pt']."' and dept='".$data['dept']."'
                               and tgl_opname='".$data['tgl_opname']."' group by no_transaksi");
		if($sql->num_rows() > 0){
			$row = $sql->result();
			$no_transaksi = $row[0]->no_transaksi;
		}else{
			$no_transaksi='';
		}

		$sqlx = $this->db->query("select * from inventory.master_barang_stock_opname where kode_pt='".$data['kode_pt']."' and dept='".$data['dept']."'
                               and tgl_opname > '".$data['tgl_opname']."'");
		if($sqlx->num_rows() <= 0){
			$cek_approval = $this->tool_model->cek_approval($data['no_transaksi']);
			if($cek_approval){
				$result = $this->inventory_model->update_so_flag($data);
				if ($result){
					$output=array('output'=>'true');	
				}else{
					$output=array('output'=>'false');
				}
			}else{
				$output=array('output'=>'approved');
			}
		}else{
			$output=array('output'=>'Data sudah closed, tidak bisa di batal simpan');
		}
		echo json_encode($output);
	}

	public function cetak_so(){
		$this->load->library('fpdf');

		if($_POST){
			$data['kode_pt'] = $this->input->post('site_id');
	        $data['barcode'] = $this->input->post('barcode');
	        $data['tgl_opname']    = $this->input->post('tgl_opname');
	        $data['periode_awal']  = $this->input->post('periode_awal');
	        $data['periode_akhir'] = $this->input->post('periode_akhir');
	        $data['periode_opname'] = $this->input->post('periode_opname');
	        $data['kode_jenis'] = $this->input->post('kode_jenis');
	        $data['dept'] = $this->input->post('dept');
	        $data['file'] = '';
	        $aksi=$this->input->post('tipe');
    	}else{
    		$data['kode_pt'] = $this->input->get('site_id');
    		$data['dept'] = $this->input->get('dept');
    		 $data['periode_opname'] = $this->input->get('periode_opname');
    		 $aksi=$this->input->get('tipe');
    	}
		

		if ($aksi == '1'){
			if ($data['tgl_opname']  == ''){
				$data['firstlevel'] = $this->laporan_so_model->GroupKode2($data);
			}else{
				$data['firstlevel'] = $this->laporan_so_model->GroupKode($data);	
			}
			
			$data['secondlevel'] = $this->laporan_so_model->secondlevel_history_keluar($data);
			$data['thirdlevel'] = $this->laporan_so_model->secondlevel_history_masuk($data);
			$this->load->view('inventory/laporan/rpt_utl1.1.php',$data);
		}else if ($aksi == '2'){
			if ($data['tgl_opname']  == ''){
				$data['firstlevel'] = $this->laporan_so_model->GroupJenis2($data);
			}else{
				$data['firstlevel'] = $this->laporan_so_model->groupJenisHrg($data);
			}
			
			$data['secondlevel'] = $this->laporan_so_model->saldo_so($data);
			$data['export'] = 'pdf';
			$this->load->view('inventory/laporan/rpt_utl1.2.php',$data);
		}else if ($aksi == '3'){
			$data['stock_so'] = 'true';
			if ($data['tgl_opname']  == ''){
				$data['firstlevel'] = $this->laporan_so_model->GroupJenis2($data);
			}else{
				$data['firstlevel'] = $this->laporan_so_model->groupJenis($data);
			}
			$data['secondlevel'] = $this->laporan_so_model->stock_so($data);
			$this->load->view('inventory/laporan/inv_utl1.3.php',$data);
		}else if ($aksi == '4'){
			$this->load->library('excel');
			$data['file'] = 'excel';
			$data['detail'] = $this->laporan_so_model->stock_so($data);
    		$this->load->view('inventory/laporan/excel_so',$data);
		}else if ($aksi == '5'){
			$data['stock_so'] = 'true';
			
			if ($data['tgl_opname']  == ''){
				$data['firstlevel'] = $this->laporan_so_model->GroupJenis2($data);
			}else{
				$data['firstlevel'] = $this->laporan_so_model->groupJenis($data);
			}
			$data['secondlevel'] = $this->laporan_so_model->stock_so($data);
			$this->load->view('inventory/laporan/inv_utl1.4.php',$data);
		}else if ($aksi == '6'){

			if ($data['tgl_opname']  == ''){
				$data['firstlevel'] = $this->laporan_so_model->GroupJenis2($data);
			}else{
				$data['firstlevel'] = $this->laporan_so_model->groupJenisHrg($data);
			}
			$data['export'] = 'excel';
			$data['secondlevel'] = $this->laporan_so_model->saldo_so($data);
			$this->load->view('inventory/laporan/rpt_utl1.2.php',$data);
		}else if ($aksi == '7'){
			$data['mutasi'] = $this->laporan_so_model->mutasi_barang($data);		
			$this->load->library('excel');
			$this->load->view('inventory/excel_so',$data);
		}

	}


	//pragma mark trans ppb
	public function detail_ppb(){
		if($this->session->userdata('logged_in','npk')){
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


			$jmldata=$this->inventory_model->record_count_ppb($filter);
			$data['results'] = $this->inventory_model->fetch_data_ppb($batas,$start,$filter);

			$data['view'] = "inventory/detail_ppb.php";
			$data['sideMenu'] = "menu/menuProc.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function trans_ppb(){
		$data['view'] = "inventory/trans_ppb.php";
		$data['sideMenu'] = "menu/menuProc.php";

		$this->load->view('mainmenu',$data);
	}

	public function get_last_ppb(){
		$param['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->inventory_model->model_last_ppb($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_detail_ppb(){
		$param['site_id'] = $this->input->post('kode_pt');
		$param['no_ppb'] = $this->input->post('kode_ppb');
		$data = $this->inventory_model->model_trans_ppb_detail($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_heading_ppb(){
		$param['site_id'] = $this->uri->segment(3);
		$param['no_ppb'] = $this->uri->segment(4);
		$data = $this->inventory_model->model_trans_ppb_heading($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_detail_ppb(){
		$method = $this->input->post('method');
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['site'] = $data['kode_pt'];
		$data['kode_lokasi'] = $this->input->post('optionLokasi');
		$data['kode_tipe'] = $this->input->post('optionJenis');
		$data['tgl_transaksi'] = $this->input->post('tgl_transaksi');
		$data['kode_dept'] = $this->input->post('kode_bagian');
		$data['kode_ppb'] = $this->input->post('kode_ppb');
		$data['keterangan'] = $this->input->post('keterangan');
		
		$data['kode_barcode'] = $this->input->post('kode_barcode');
		$data['kode_hidden'] = $this->input->post('kode_hidden');
		$data['kode_jenis'] = $this->input->post('kode_jenis');
		$data['kode_barang'] = $this->input->post('kode_barang');
		$data['nama_barang'] = $this->tool_model->save($this->input->post('nama_barang'));
		$data['nama_satuan'] = $this->input->post('nama_satuan');
		$data['qty'] = $this->input->post('qty');

		$data['kode_npk1'] = $this->input->post('kode_npk1');
		$data['kode_npk2'] = $this->input->post('kode_npk2');
		$data['kode_npk3'] = $this->input->post('kode_npk3');
		$data['kode_npk4'] = $this->input->post('kode_npk4');
		$data['kode_npk5'] = $this->input->post('kode_npk5');

		$status='';

		$cek_approval = $this->tool_model->cek_approval($data['kode_ppb']);
		if($cek_approval){
			$maxOpname = $this->inventory_model->max_tgl_opname($data);
			$tanggalOpname = $maxOpname[0]->max_opname;
			$tgl_opname = strtotime($tanggalOpname); 

			$mydate = explode("/", $data['tgl_transaksi']);
			$my_date = strtotime($mydate[1]."/".$mydate[0]."/".$mydate[2]);

			// pengecekan opname berlaku untuk ttg dan skb karena berpengaruh pada stok
			//$a = $my_date > $tgl_opname;
			$a = true;
			if ($a){
				if($method == 'insert:all'){
					$result = $this->inventory_model->model_proses_ppb($data,$status);
				}else if ($method == 'insert:row') {
					$result = $this->inventory_model->model_insert_ppb($data,$status);
				}else if($method == 'update'){
					$result = $this->inventory_model->model_update_ppb($data);		
				}else if($method == 'hapus'){
					$result = $this->inventory_model->model_hapus_ppb($data,$status);
				}else if($method == 'delete'){
					$result = $this->inventory_model->model_delete_ppb($data,$status);
				}else{
					$result = "";
				}

				if ($result){
					$output=array('output'=>'true');	
				}else{
					$output=array('output'=>'fail');
				}
			}else{
				$output=array('output'=>'limited_opname');
			}
		}else{
			$output=array('output'=>'approved');
		}
		echo json_encode($output);
	}

	public function edit_ppb(){
		$data['kode_pt'] = $this->uri->segment(3);
		$data['no_ppb'] = str_replace('_','/',$this->uri->segment(4));
		$data['site_id'] = $data['kode_pt'];
		$data['site'] = $this->accounting_model->getSiteFullName($data['site_id']);
		$ppb_heading = $this->inventory_model->model_trans_ppb_heading($data);
		foreach ($ppb_heading as $heading_ppb){
			$dt = new DateTime($heading_ppb->tgl_ppb);
			$data['tgl_ppb'] = $dt->format('d/m/Y');
			$data['kode_lokasi'] = $heading_ppb->lokasi;
			$data['keterangan'] = $heading_ppb->keterangan;
			$data['h_flag'] = $heading_ppb->flag;
			$data['kode_jenis'] = $heading_ppb->jenis_ppb;
			$data['kode_bagian'] = $heading_ppb->dept;
			$data['nama_bagian'] = '';
			if ($data['kode_bagian'] == '1') {
				$data['nama_bagian'] = 'TANAMAN';
			}else if($data['kode_bagian'] == '2'){
				$data['nama_bagian'] = 'TEKNIK';
			}else if($data['kode_bagian'] == '3'){
				$data['nama_bagian'] = 'UMUM';
			}else if($data['kode_bagian'] == '4'){
				$data['nama_bagian'] = 'PABRIK';
			}else if($data['kode_bagian'] == '5'){
				$data['nama_bagian'] = 'CSR';
			}

			$data['kode_npk1'] = $heading_ppb->npk_dir;
			$data['nama_npk1'] = $heading_ppb->nama_dir;

			$data['kode_npk2'] = $heading_ppb->npk_gm;
			$data['nama_npk2'] = $heading_ppb->nama_gm;

			$data['kode_npk3'] = $heading_ppb->npk_fc;
			$data['nama_npk3'] = $heading_ppb->nama_fc;

			$data['kode_npk4'] = $heading_ppb->npk_mng;
			$data['nama_npk4'] = $heading_ppb->nama_mng;

			$data['kode_npk5'] = $heading_ppb->npk_request;
			$data['nama_npk5'] = $heading_ppb->nama_request;
		}
		$data['countDetail']=0;
		$data['detail'] = $this->inventory_model->model_trans_ppb_detail($data);
		if ($data['detail']){
			$data['countDetail'] =count($data['detail'] );	
		}
		
		$data['view'] = "inventory/trans_ppb.php";
		$data['sideMenu'] = "menu/menuProc.php";

		$this->load->view('mainmenu',$data);
	}

	public function cetak_ppb(){
    	$this->load->library('fpdf');
    	if(empty($_POST)){
    		$data['site'] = $this->uri->segment(3);
			$data['no_ppb'] = str_replace('_','/',$this->uri->segment(4));
			$data['is_w'] = $this->input->get('pencarian');
    	}else{
    		$data['site'] = $this->input->post('kode_pt');
    		$data['no_ppb'] = $this->input->post('kode_ppb');
    	}
    	

    	$data['tipe'] = '1';
    	$data['first_level'] = $this->laporan_inventory_model->model_laporan_ppb_heading($data);
    	$data['second_level'] = $this->laporan_inventory_model->model_laporan_ppb_detail($data);

    	if ($data['first_level'] == false || $data['second_level'] == false ) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->view('inventory/laporan/laporan_ppbPDF',$data);	
    	}
    }

    public function gambar_asset(){

		$data['view'] = "inventory/gambar_asset.php";
	
		$data['sideMenu'] = "menu/menuProc.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function get_asset(){
		$data['kode_pt']=$this->input->post('kode_pt');
		$data['barcode']=$this->input->post('barcode');
		$data['is_foto']='true';
		

		$data = $this->inventory_model->get_master_asset($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	
	public function gambar_asset_post(){
		$data['kode_pt']=$this->input->post('site');
		$data['barcode']=$this->input->post('kode_barcode');
		if ($this->input->post('imageAsset') !== ''){
			$data['foto'] = $this->master->resizeImage($this->input->post('imageAsset'));
		}else{
			$data['foto'] ='';
		}

		$sql = $this->inventory_model->gambar_post_asset($data);	


		if ($sql){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}	
		echo json_encode($output);
	}

	public function get_list_ttg_open(){
		$data['kode_pt']=$this->uri->segment(3);
		$data['open']='true';

		$data['for_pp']='true';
		
		$data = $this->inventory_model->listTtg($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
    //end

    /*pragma mark get skb*/
	public function get_skb_list(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->inventory_model->model_skb_list($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_skb_detail_list(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['kode_skb'] = $this->input->post('kode_skb');
		$data = $this->inventory_model->model_skb_detail_list($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_jenis_barang2(){
		$data['kode_pt']=$this->uri->segment(4);
		$data['jenis']=$this->uri->segment(3);
		$data = $this->inventory_model->get_jenis_barang($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}	

    public function posting_skb_seluruh(){
    	$data['detail'] = $this->accounting_model->list_periode_akuntansi();
		$data['view'] = "inventory/posting_skb_seluruh.php";
		$data['sideMenu'] = "menu/menuProc.php";
	
		$this->load->view('mainmenu',$data);
    }
    public function posting_ttg_seluruh(){
    	$data['detail'] = $this->accounting_model->list_periode_akuntansi();
		$data['view'] = "inventory/posting_ttg_seluruh.php";
		$data['sideMenu'] = "menu/menuProc.php";
	
		$this->load->view('mainmenu',$data);
    }

    public function list_skb(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->inventory_model->list_skb($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function list_skb_teknik(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->inventory_model->list_skb_teknik($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	 public function get_konversi_satuan(){
		$data['satuan'] = $this->input->post('nama_satuan');
		if($data['satuan'] == ''){
			$data['satuan'] = $this->input->post('satuan');
		}
		if (!empty($data['satuan']) && is_array($data['satuan'])) {
			$data['satuan'] = strtoupper($data['satuan'][0]);
		}

		$data =  $this->inventory_model->model_konversi_satuan($data);
		$output = array('data'=>$data);
		echo json_encode($output);
	}


	public function list_barang_asset(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['dept'] = $this->input->post('dept');
		$data['is_pabrik'] = $this->input->post('is_pabrik');
		//$data['kode_lokasi'] = $this->input->post('kode_lokasi');
		// print_r($data);
		// die();
		$data = $this->inventory_model->get_list_asset($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	public function list_barang_asset2(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		
		$data['kode_lokasi'] = $this->input->post('kode_lokasi');
		// print_r($data);
		// die();
		$data = $this->inventory_model->get_list_asset2($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	public function setup_konversi_satuan(){
		$data['detail'] = $this->master->list_konversi();
		$data['view'] = "inventory/konversi_tabel.php";
		$data['sideMenu'] = "menu/menuProc.php";
	
		$this->load->view('mainmenu',$data);
	}


	public function grup_satuan(){
		$data = $this->master->grup_satuan();
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_konversi_satuan(){
		$method = $this->input->post('method');
		$param['kode'] = $this->input->post('kode');
		$param['kode_hidden'] = $this->input->post('kode_hidden');
		$param['satuan'] = $this->input->post('satuan');
		$param['parent'] = $this->input->post('parent');
		$param['nilai'] = $this->input->post('nilai');
		$param['sync'] = $this->input->post('sync');

		$cek = false;
		$val = '';
		if ($method == 'insert:all') {
			$result = $this->inventory_model->proses_konv_satuan($param);
		}else if($method == 'insert:row'){
			$result = $this->inventory_model->proses_konv_satuan($param);
		}else if($method == 'update'){
			$result = $this->inventory_model->update_konv_satuan($param);
		}else if($method == 'hapus'){
			$cek_trans=0;			
			for($i = 0; $i<count($param['satuan']) ; $i++){
				//cek transaksi
				$data['field']="satuan";
				$data['table']=array("'tabel_satuan'","'konversi_tabel'");
				$data['isi'] = $param['satuan'][$i];
				$cek_trans = $this->tool_model->cek_transaction($data);
				//end cek trans
				if ($cek_trans){
					$cek_trans += 1;
					$val = $data['isi'] ;
				}
			}
			if($cek_trans == 0){
				$result = $this->inventory_model->hapus_konv_satuan($param);
			}else{
				$cek = true;
			}				
		}else{
			$result = "";
		}

		if($cek){
			$output=array('output'=>'is_trans','val'=>$val);
		}else{
			if ($result){
				$output=array('output'=>'true');	
			}else{
				$output=array('output'=>'fail');
			}
		}
		echo json_encode($output);
	}

	public function parent_konversi(){
		$data = $this->master->parent_konversi();
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	
	public function setup_satuan(){
		$data['detail'] = $this->master->list_satuan();
		$data['view'] = "inventory/tabel_satuan.php";
		$data['sideMenu'] = "menu/menuProc.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function proses_satuan(){
		$method = $this->input->post('method');
		$param['kode'] = $this->input->post('kode');
		$param['kode_hidden'] = $this->input->post('kode_hidden');
		$param['satuan'] = $this->input->post('satuan');
		$param['sync'] = $this->input->post('sync');

		$cek = false;
		$val = '';
		if ($method == 'insert:all') {
			$result = $this->inventory_model->proses_satuan($param);
		}else if($method == 'insert:row'){
			$result = $this->inventory_model->proses_satuan($param);
		}else if($method == 'update'){
			$result = $this->inventory_model->update_satuan($param);
		}else if($method == 'hapus'){
			$cek_trans=0;			
			for($i = 0; $i<count($param['satuan']) ; $i++){
				//cek transaksi
				$data['field']="satuan";
				$data['table']=array("'tabel_satuan'","'konversi_tabel'");
				$data['isi'] = $param['satuan'][$i];
				$cek_trans = $this->tool_model->cek_transaction($data);
				//end cek trans
				if ($cek_trans){
					$cek_trans += 1;
					$val = $data['isi'] ;
				}
			}
			if($cek_trans == 0){
				$result = $this->inventory_model->hapus_satuan($param);
			}else{
				$cek = true;
			}				
		}else{
			$result = "";
		}

		if($cek){
			$output=array('output'=>'is_trans','val'=>$val);
		}else{
			if ($result){
				$output=array('output'=>'true');	
			}else{
				$output=array('output'=>'fail');
			}
		}
		echo json_encode($output);
	}

	public function post_skb_seluruh(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$param['id_posting'] = $this->input->post('id_posting');
		$param['sampaiTanggal'] = $this->input->post('sampaiTanggal');
		$awal=0;
     	$akhir=count($data['kode_pt']) - 1;

     	$condition=true;
		for ($i = $awal ; $i <= $akhir ; $i++){
			$param['site'] = $data['kode_pt'][$i];
			$dataDetail="";
			$status="";
			$no_trans="";
			$sql = $this->inventory_model->posting_skb($param,$dataDetail,$status,$no_trans);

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

	public function post_ttg_seluruh(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$param['id_posting'] = $this->input->post('id_posting');
		$param['sampaiTanggal'] = $this->input->post('sampaiTanggal');
		$awal=0;
     	$akhir=count($data['kode_pt']) - 1;

     	$condition=true;
		for ($i = $awal ; $i <= $akhir ; $i++){
			$param['site'] = $data['kode_pt'][$i];
			$dataDetail="";
			$status="";
			$no_trans="";
			$sql = $this->inventory_model->posting_ttg($param,$dataDetail,$status,$no_trans);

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

	public function load_ttg_for_pp(){
		$no_ttg = $this->input->post('no_ttg');
		$data = $this->inventory_model->ttg_for_pp($no_ttg);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_list_po_open(){
		$data['kode_pt']=$this->uri->segment(3);
		$data = $this->inventory_model->list_po_for_pp($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_list_ppb_report(){
		$data['kode_pt'] = $this->uri->segment(3);
		$data = $this->inventory_model->get_list_ppb_data($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_list_skb_for_ttg(){
		$data['kode_pt']=$this->uri->segment(3);
		$data['type']=$this->uri->segment(4);
		$data['approved']='true';		
		$data = $this->inventory_model->listSKB($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function so_proses_ulang(){
		$data['kode_barcode'] = $this->input->post('id1');
		$data['kode_pt'] = $this->input->post('id_heading1');
		$data['dept'] = $this->input->post('id_heading2');
		$data['tgl_opname'] = $this->input->post('id_heading3');		
		$data['kode_jenis'] = $this->input->post('id_heading4');

		// /$result = $this->inventory_model->proses_ulang_so($data);
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);

	}

	public function get_skb_list_for_pbr(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->inventory_model->model_skb_list_for_pbr($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function cancel_ppb()
	{
		$data['view']     = "inventory/cancel_ppb.php";
		$data['sideMenu'] = "menu/menuProc.php";
		$this->load->view('mainmenu',$data);
	}

	public function get_last_status_noreg(){

		$param['kode_pt'] = $this->input->post('kode_pt');
		$data = $this->inventory_model->model_last_status_noreg($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_jenis_status_ppb(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['status'] = $this->input->post('optionStatus');
		$data = $this->inventory_model->model_jenis_status_ppb($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_perubahan_status(){
		$method                    = $this->input->post('method');
		$data['kode_pt']           = $this->input->post('kode_pt');
		$data['noreg']             = $this->input->post('nomer-id');
		$data['tgl']               = $this->input->post('input-date');
		$data['optionStatus']      = $this->input->post('optionStatus');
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

							$result = $this->inventory_model->model_perubahan_status($data);
						}else if($method == 'insert:row'){
							$result = $this->inventory_model->model_perubahan_status($data);
						}else if($method == 'update'){
							$result = $this->inventory_model->model_update_perubahan_status($data);
						}else if($method == 'hapus'){
							$result = $this->inventory_model->model_hapus_perubahan_status($data);
						}else if($method =='delete'){
			        		$result = $this->inventory_model->model_delete_perubahan_status($data);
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

		
		$jmldata=$this->inventory_model->record_count_perubahan_status($filter);
		$data['results'] = $this->inventory_model->fetch_data_perubahan_status($batas,$start,$filter);

		$data['view'] = "inventory/detail_perubahan_status.php";
		$data['sideMenu'] = "menu/menuProc.php";
		$data['jmlhalaman']=ceil($jmldata/$batas);

		$this->load->view('mainmenu',$data);
    }

    public function edit_perubahan_status(){
		$data['site_id'] = $this->uri->segment(3);
		$data['noreg']	= str_replace('_','/',$this->uri->segment(4));
		$data['kode_jenis'] = $this->uri->segment(5);
		$data['kode_pt'] = $data['site_id'];
		$data['site'] = $this->accounting_model->getSiteFullName($data['site_id']);
		$status_ppb_heading = $this->inventory_model->get_perubahan_status_heading($data);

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
			
		}
		$data['countDetail']=0;
		$data['detail'] = $this->inventory_model->get_perubahan_status_detail($data);
		if ($data['detail']){
			$data['countDetail'] =count($data['detail'] );	
		}

		$data['view'] = "inventory/cancel_ppb.php";
		$data['sideMenu'] = "menu/menuProc.php";

		$this->load->view('mainmenu',$data);
    }

    public function cetak_status(){

    	$this->load->library('fpdf');
    	    	if(empty($_POST)){

		    		$data['kode_pt'] 	= $this->uri->segment(3);
					$data['noreg'] 		= str_replace('_','/',$this->uri->segment(4));
					$data['modul'] 		= $this->input->post('modul');	
					$data['status']		= $this->input->post('optionStatus');
					
		    }else{
			    	$data['export'] 	= $this->input->post('export');
				    $data['kode_pt'] 	= $this->input->post('kode_pt');
					$data['noreg']		= $this->input->post('nomer-id');
					$data['status']		= $this->input->post('Statusnya');
					$data['modul'] 		= $this->input->post('modul');	
				}

					$data['first_level'] = $this->laporan_inventory_model->model_heading_cetak_status($data);
					$data['second_level'] = $this->laporan_inventory_model->model_detail_cetak_status($data);
					
			if ($data['first_level'] == false ) {
		    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
		    	}else{
			    		if($data['modul'] =='report#1'){
			    			$this->load->view('inventory/laporan/laporan_status',$data);

				    	}else{
				    		$this->load->view('pabrik/laporan/cetak_harga',$data);
				    	}
			    		
	    			}
    }

    public function get_detail_ppb_for_pr(){
		$param['site_id'] = $this->input->post('kode_pt');
		$param['no_ppb'] = $this->input->post('kode_ppb');
		$data = $this->inventory_model->model_trans_ppb_detail_for_pr($param);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function list_opname(){
		$data['kode_pt']=$this->input->post('kode_pt');
		$data['tgl_opname']=$this->input->post('tgl_opname');
		$data['kode_barcode']=$this->input->post('kode_barcode');


		$data = $this->inventory_model->get_master_barang_opname($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function update_fisik_opname(){
		$data['kode_pt']=$this->input->post('kode_pt');
		$data['tgl_opname']=$this->input->post('tgl_opname');
		$data['kode_barcode']=$this->input->post('kode_barcode');
		$data['stok_fisik']=$this->input->post('stok_fisik');
		$data['dept']=$this->input->post('dept');


		$sql = $this->inventory_model->update_fisik_opname($data);	

		if ($sql){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}		
	
		echo json_encode($output);
	}

	public function list_skb_for_lhm(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['type'] = 'LHM';
		$data = $this->inventory_model->list_skb($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_list_suplier(){
		$data['kode_pt'] = $this->uri->segment(3);
		$data = $this->inventory_model->list_suplier($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	 public function list_jenis_asset(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['is_pabrik'] = $this->input->post('is_pabrik');
		$data =  $this->inventory_model->getJenisBarangAsset($data);
		$output = array('data'=>$data);
		echo json_encode($output);
	}
}

