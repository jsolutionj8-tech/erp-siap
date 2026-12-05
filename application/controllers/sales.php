<?php
/*Test*/

session_start(); //we need to start session in order to access it through CI

Class Sales extends CI_Controller {
	public function __construct() {
		parent::__construct();
		$this->load->model('tool_model');
		// Load database
		$this->load->model('user');
		$this->load->library('pagination');
		$this->load->model('accounting_model');
		$this->load->model('sales_model');
		$this->load->model('laporan_sales_model');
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
				'view'=> 'sales/index_sales.php',
				'sideMenu'=>'menu/menuSales.php'
		);
		
		$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function setup_buyer(){
		$data['site'] = $this->accounting_model->fetch_site_data();
		$data['view'] = "sales/setup_buyer.php";
		$data['sideMenu'] = "menu/menuSales.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function setup_transportir(){
		$data['site'] = $this->accounting_model->fetch_site_data();
		$data['view'] = "sales/setup_transportir.php";
		$data['sideMenu'] = "menu/menuSales.php";
	
		$this->load->view('mainmenu',$data);
	}

	/*pragma mark trans buyer*/
	public function get_transportir_detail(){
		$data['site_id'] = $this->input->post('kode_pt');
		$data = $this->sales_model->model_master_transportir($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_transportir_by_so(){
		$param['kode_do'] = $this->input->post('kode_do');

		$data = $this->sales_model->list_transportir_by_so($param);
		$data = $output=array('data'=>$data);
		echo json_encode($output);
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
			$data['results'] = $this->sales_model->listInvoice($data,$batas,$start,$filter);
			$data['count'] = $this->sales_model->listInvoice($data,null,null,$filter);
			$jmldata = count($data['count']);

			$data['view'] = "sales/invoice.php";
			$data['sideMenu'] = "menu/menuSales.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function formInvoice(){
		if($this->session->userdata('logged_in','npk')){
			$data['site'] = $this->accounting_model->fetch_site_data();
			$data['view'] = "sales/formInvoice.php";
			$data['sideMenu'] = "menu/menuSales.php";

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function trans_sales_order(){
		$data['view'] = "sales/trans_sales_order.php";
		$data['sideMenu'] = "menu/menuSales.php";
		$tb_produk = $this->db->get('sales.master_produk');

		if($tb_produk->num_rows > 0) {
			$data['produk'] = $tb_produk->result();
		}

		$this->load->view('mainmenu',$data);
	}

	public function detail_sales_order(){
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


			$jmldata=$this->sales_model->record_count_sales_order($filter);
			$data['results'] = $this->sales_model->fetch_data_sales_order($batas,$start,$filter);

			$data['view'] = "sales/detail_sales_order.php";
			$data['sideMenu'] = "menu/menuSales.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}


	public function trans_delivery_order(){
		$data['view'] = "sales/trans_delivery_order.php";
		$data['sideMenu'] = "menu/menuSales.php";

		$this->load->view('mainmenu',$data);
	}

	public function detail_delivery_order(){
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

			$jmldata=$this->sales_model->record_count_delivery_order($filter);
			$data['results'] = $this->sales_model->fetch_data_delivery_order($batas,$start,$filter);

			$data['view'] = "sales/detail_delivery_order.php";
			$data['sideMenu'] = "menu/menuSales.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function trans_slip_jalan(){
		$data['view'] = "sales/trans_slip_jalan.php";
		$data['sideMenu'] = "menu/menuSales.php";

		$this->load->view('mainmenu',$data);
	}

	public function detail_slip_jalan(){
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

			$jmldata=$this->sales_model->record_count_slip_jalan($filter);
			$data['results'] = $this->sales_model->fetch_data_slip_jalan($batas,$start,$filter);

			$data['view'] = "sales/detail_slip_jalan.php";
			$data['sideMenu'] = "menu/menuSales.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function report_sales_order(){
		$data['view'] = "sales/report_sales_order.php";
		$data['sideMenu'] = "menu/menuSales.php";

		$this->load->view('mainmenu',$data);
	}

	public function report_delivery_order(){
		$data['view'] = "sales/report_delivery_order.php";
		$data['sideMenu'] = "menu/menuSales.php";

		$this->load->view('mainmenu',$data);
	}

	public function get_last_buyer(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);
			$this->sales_model->model_last_buyer($site_id);
		}else{
			$this->load->view('index');
		}
	}
	public function get_buyer(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['status'] ='1';
		$data = $this->sales_model->model_master_buyer($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	/*public function get_list_currency(){
		$this->sales_model->model_list_currency();
	}*/

	public function get_list_so(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);
			$this->sales_model->model_list_so($site_id);
		}else{
			$this->load->view('index');
		}
	}

	public function get_list_do(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);
			$param = $this->uri->segment(4);
			$this->sales_model->model_list_do($site_id,$param);
		}else{
			$this->load->view('index');
		}
	}

	public function get_last_so(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);
			$this->sales_model->model_last_so($site_id);
		}else{
			$this->load->view('index');
		}
	}

	public function get_last_do(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);
			$this->sales_model->model_last_do($site_id);
		}else{
			$this->load->view('index');
		}
	}

	public function get_last_sj(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);
			$this->sales_model->model_last_sj($site_id);
		}else{
			$this->load->view('index');
		}
	}

	public function get_count_so_by_do(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);
			$no_so = $this->uri->segment(4);
			$this->sales_model->model_count_so_by_do($site_id,$no_so);
		}else{
			$this->load->view('index');
		}
	}

	public function get_lokasi_by_so(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);
			$this->sales_model->model_last_so($site_id);
		}else{
			$this->load->view('index');
		}
	}

	public function get_id_posting(){
		if($this->session->userdata('logged_in','npk')){
			$this->sales_model->model_id_posting();
		}else{
			$this->load->view('index');
		}
	}

	public function get_id_select(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);
			$lokasi = $this->uri->segment(4);
			$this->sales_model->model_id_select($site_id,$lokasi);
		}else{
			$this->load->view('index');
		}
	}

	
	/*pragma mark trans buyer*/
	public function get_buyer_detail(){
		$data['site_id'] = $this->input->post('kode_pt');
		$data['tipe'] = $this->uri->segment(4);

		$data = $this->sales_model->model_master_buyer($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function proses_detail_buyer(){
		$method = $this->input->post('method');
		$param['kode_pt'] = $this->input->post('kode_pt');
		$param['kode'] = $this->input->post('kode_id');
		$param['name'] = $this->input->post('nama');
		$param['up']= $this->input->post('nama_up');
		$param['alamat1'] = $this->input->post('alamat1');
		$param['alamat2'] = $this->input->post('alamat2');
		$param['telpon'] = $this->input->post('telpon');
		$param['npwp'] = $this->input->post('npwp');
		$param['bayar1'] = $this->input->post('bayar1');
		$param['bayar2'] = $this->input->post('bayar2');
		$param['norek'] = $this->input->post('no_rek');
		$param['namarek'] = $this->input->post('nama_rek');
		$param['last_data'] = $this->input->post('last-data');
		
		$status="";

		if ($method == 'insert:all') {
			$result = $this->sales_model->model_proses_buyer($param);
		}else if($method == 'insert:row'){
			$result = $this->sales_model->model_insert_buyer($param,$status);
		}else if($method == 'update'){
			$result = $this->sales_model->model_update_buyer($param,$status);
		}else if($method == 'delete'){
			$result = $this->sales_model->model_delete_buyer($param,$status);
		}else if($method == 'hapus'){
			$result = $this->sales_model->model_hapus_buyer($param,$status);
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

	public function cetak_buyer(){
    	$this->load->library('fpdf');
    	$data['site'] = $this->input->post('kode_pt');
    	$data['site_name'] = $this->accounting_model->getSiteFullName($data['site']);
    	if ($data['site_name'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$data['result'] = $this->laporan_sales_model->model_laporan_buyer($data['site']);
			$this->load->view('sales/laporan/laporan_buyerPDF',$data);	
    	}
    }

    public function cetak_transportir(){
    	$this->load->library('fpdf');
    	$data['site'] = $this->input->post('kode_pt');
    	$data['site_name'] = $this->accounting_model->getSiteFullName($data['site']);
    	$data['result'] = $this->laporan_sales_model->model_laporan_transportir($data['site']);
    	if ($data['site_name'] == false || $data['result'] == false ) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
			$this->load->view('sales/laporan/laporan_transportirPDF',$data);
    	}
    }

    /*pragma mark trans so*/
    public function proses_detail_so(){
    	$method = $this->input->post('method');
		$data['site'] = $this->input->post('kode_pt');
		$data['index'] = $this->input->post('index');
		$data['tgl_so'] = $this->input->post('tgl_transaksi');
		$data['lokasi'] = $this->input->post('optionLokasi');
		$data['uang'] = $this->input->post('kode_uang');
		$data['no_so'] = $this->input->post('kode_so');
		$data['periode1'] = $this->input->post('periode1');
		$data['periode2'] = $this->input->post('periode2');
		$data['ket'] = $this->tool_model->save($this->input->post('keterangan_heading'));

		$data['chk_buyer'] = $this->input->post('optionBuyer');

		$data['buyer1'] = $this->input->post('kode_buyer1');
		$data['buyer2'] = $this->input->post('kode_buyer2');
		$data['buyer3'] = $this->input->post('kode_buyer3');

		$data['total1'] = $this->tool_model->getAmount($this->input->post('total_heading1'));
		$data['total2'] = $this->tool_model->getAmount($this->input->post('total_heading2'));
		$data['total3'] = $this->tool_model->getAmount($this->input->post('total_heading3'));

		$data['uang_muka1'] = $this->tool_model->getAmount($this->input->post('uang_muka1'));
		$data['uang_muka2'] = $this->tool_model->getAmount($this->input->post('uang_muka2'));
		$data['uang_muka3'] = $this->tool_model->getAmount($this->input->post('uang_muka3'));

		$data['sisa_bayar1'] = $this->tool_model->getAmount($this->input->post('sisa_bayar1'));
		$data['sisa_bayar2'] = $this->tool_model->getAmount($this->input->post('sisa_bayar2'));
		$data['sisa_bayar3'] = $this->tool_model->getAmount($this->input->post('sisa_bayar3'));

		$data['disc1'] = $this->tool_model->getAmount($this->input->post('disc1'));
		$data['disc2'] = $this->tool_model->getAmount($this->input->post('disc2'));
		$data['disc3'] = $this->tool_model->getAmount($this->input->post('disc3'));

		$data['transport1'] = $this->tool_model->getAmount($this->input->post('total_transport1'));
		$data['transport2'] = $this->tool_model->getAmount($this->input->post('total_transport2'));
		$data['transport3'] = $this->tool_model->getAmount($this->input->post('total_transport3'));

		$data['ppn'] = $this->tool_model->getAmount($this->input->post('ppn'));
		$data['setuju'] = $this->input->post('kode_npk1');
		$data['setuju2'] = $this->input->post('kode_npk2');
		$data['pembuat'] = $this->input->post('kode_npk3');

		$data['barang'] = $this->input->post('optionBarang');

		$data['toleransi_qty'] = $this->input->post('toleransi_qty');

		$data['last_data_transp1'] = $this->input->post('br1_kode');
		$data['last_data_transp2'] = $this->input->post('br2_kode');
		$data['last_data_transp3'] = $this->input->post('br3_kode');

		$data['transport_qty1'] = $this->input->post('br1_qty');
		$data['transport_qty2'] = $this->input->post('br2_qty');
		$data['transport_qty3'] = $this->input->post('br3_qty');
				
		$data['transport_subtotal1'] = $this->input->post('br1_subtotal');
		$data['transport_subtotal2'] = $this->input->post('br2_subtotal');
		$data['transport_subtotal3'] = $this->input->post('br3_subtotal');

		$data['gt_harga1'] = $this->tool_model->getAmount($this->input->post('gt_harga1'));
		$data['gt_harga2'] = $this->tool_model->getAmount($this->input->post('gt_harga2'));
		$data['gt_harga3'] = $this->tool_model->getAmount($this->input->post('gt_harga3'));

		$data['jenis_pengiriman'] = $this->input->post('jenis_pengiriman');
		$data['syarat_penyerahan'] = $this->tool_model->save($this->input->post('syarat_penyerahan'));
		$data['syarat_pembayaran'] = $this->tool_model->save($this->input->post('syarat_pembayaran'));
		$data['mutu'] = $this->tool_model->save($this->input->post('mutu'));

		$data['status_ppn'] = $this->input->post('status_ppn');
		$data['cara_bayar'] = $this->input->post('cara_bayar');
 
		$data['satuan'] = $this->input->post('satuan');
		$data['qty'] = $this->input->post('qty');

		$data['harga1'] = $this->input->post('harga1');
		$data['harga2'] = $this->input->post('harga2');
		$data['harga3'] = $this->input->post('harga3');

		$status='';
		$cek_approval = $this->tool_model->cek_approval($data['no_so']);
		if($data['jenis_pengiriman'] == 'Franco' && $data['chk_buyer'] == '1' && $data['transport1'] <= 0) {
			$output=array('output'=>'Data Transportir1 Harus Diisi');
		} else if ($data['jenis_pengiriman'] == 'Franco' && $data['chk_buyer'] == '2' && $data['transport2'] <= 0) {	
			$output=array('output'=>'Data Transportir2 Harus Diisi');
		} else if ($data['jenis_pengiriman'] == 'Franco' && $data['chk_buyer'] == '3' && $data['transport3'] <= 0) {
			$output=array('output'=>'Data Transportir3 Harus Diisi');
		} else {
			if($cek_approval){
				if($method == 'insert:all'){
					$result = $this->sales_model->model_proses_so($data,$status);
				}else if ($method == 'insert:row') {
					$result = $this->sales_model->model_insert_so($data,$status);
				}else if($method == 'update'){
					$result = $this->sales_model->model_update_so($data);		
				}else if($method == 'hapus'){
					$result = $this->sales_model->model_hapus_so($data,$status);
				}else if($method == 'delete'){
					$result = $this->sales_model->model_delete_so($data,$status);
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
		
		echo json_encode($output);
	}

	public function edit_so(){
		$data['kode_pt'] = $this->uri->segment(3);
		$data['no_so'] = str_replace('_','/',$this->uri->segment(4));
		$data['site_id'] = $data['kode_pt'];
		$data['site'] = $this->accounting_model->getSiteFullName($data['site_id']);
		$site_fullname = $this->accounting_model->model_list_accounting_pt_name($data);
		$data['site_fullname'] = "";
		foreach ($site_fullname as $fullname_site){
			$data['site_fullname'] = $fullname_site->nama_pt;
		}
		$so_heading = $this->sales_model->model_trans_so_heading($data['kode_pt'],$data['no_so']);
		$tb_produk = $this->db->get('sales.master_produk');

		if($tb_produk->num_rows > 0) {
			$data['produk'] = $tb_produk->result();
		}

		foreach ($so_heading as $heading_so){
			$dt = new DateTime($heading_so->tgl_so);
			$data['tgl_so'] = $dt->format('d/m/Y');

			$data['buyer_1'] = $heading_so->buyer_1;
			$data['nama_suplier1'] = $heading_so->nama_suplier1;
			$data['harga_b1'] = $heading_so->harga_b1;
			$data['uang_muka1'] = $heading_so->uang_muka1; 
			$data['sisa_bayar1'] = $heading_so->sisa_bayar1;

			$data['buyer_2'] = $heading_so->buyer_2;
			$data['nama_suplier2'] = $heading_so->nama_suplier2;
			$data['harga_b2'] = $heading_so->harga_b2;
			$data['uang_muka2'] = $heading_so->uang_muka2; 
			$data['sisa_bayar2'] = $heading_so->sisa_bayar2;

			$data['buyer_3'] = $heading_so->buyer_3;
			$data['nama_suplier3'] = $heading_so->nama_suplier3;
			$data['harga_b3'] = $heading_so->harga_b3;
			$data['uang_muka3'] = $heading_so->uang_muka3; 
			$data['sisa_bayar3'] = $heading_so->sisa_bayar3;

			$data['lokasi'] = $heading_so->lokasi;
			$data['keterangan'] = $heading_so->keterangan;
			$data['mata_uang'] = $heading_so->mata_uang;
			$data['h_flag'] = $heading_so->flag;

			$data['npk_setuju'] = $heading_so->id_setuju;
			$data['nama_setuju'] = $heading_so->nama;

			$data['toleransi_qty'] = $heading_so->toleransi_qty;

			$data['npk_setuju2'] = $heading_so->id_setuju2;
			$data['nama_setuju2'] = $heading_so->nama_setuju2;
			
			$data['npk_pembuat'] = $heading_so->id_posting;
			$data['nama_pembuat'] = $heading_so->nama_pembuat;
			$data['status_ppn'] = $heading_so->status_ppn;
			$data['cara_bayar'] = $heading_so->cara_bayar;
			
			$dt = new DateTime($heading_so->awal_kontrak);
			$data['awal_kontrak'] = $dt->format('d/m/Y');

			$dt = new DateTime($heading_so->akhir_kontrak);
			$data['akhir_kontrak'] = $dt->format('d/m/Y');

			$data['tgl_posting'] = $heading_so->tgl_posting;

			$data['disc_1'] = $heading_so->disc_1;
			$data['disc_2'] = $heading_so->disc_2;
			$data['disc_3'] = $heading_so->disc_3;

			$data['total_biaya_transport1'] = $heading_so->total_biaya_transport1;
			$data['total_biaya_transport2'] = $heading_so->total_biaya_transport2;
			$data['total_biaya_transport3'] = $heading_so->total_biaya_transport3;

			$data['gt_harga1'] = $heading_so->gt_harga_b1;
			$data['gt_harga2'] = $heading_so->gt_harga_b2;
			$data['gt_harga3'] = $heading_so->gt_harga_b3;

			$data['jenis_pengiriman'] = $heading_so->jns_pengiriman;
			$data['syarat_penyerahan'] = $heading_so->syarat_penyerahan;
			$data['syarat_pembayaran'] = $heading_so->syarat_pembayaran;
			$data['mutu'] = $heading_so->mutu;

			$data['ppn'] = $heading_so->ppn;
			$data['alamat_kirim'] = $heading_so->alamat_kirim;	
			$data['user'] = $heading_so->user;	
		}
		$data['countDetail']=0;
		$data['detail'] = $this->sales_model->model_trans_so_detail($data['kode_pt'],$data['no_so']);
		if ($data['detail']){
			$data['countDetail'] =count($data['detail'] );	
		}

		$data['countDetTransportir1']=0;
		$data['detail_transportir1'] = $this->sales_model->model_transportir_detail($data['kode_pt'],$data['no_so'],$data['buyer_1']);
		if ($data['detail_transportir1']){
			$data['countDetTransportir1'] =count($data['detail_transportir1'] );
		}
		$data['countDetTransportir2']=0;
		$data['detail_transportir2'] = $this->sales_model->model_transportir_detail($data['kode_pt'],$data['no_so'],$data['buyer_2']);
		if ($data['detail_transportir2']){
			$data['countDetTransportir2'] =count($data['detail_transportir2'] );
			
		}
		$data['countDetTransportir3']=0;
		$data['detail_transportir3'] = $this->sales_model->model_transportir_detail($data['kode_pt'],$data['no_so'],$data['buyer_3']);
		if ($data['detail_transportir3']){
			$data['countDetTransportir3'] =count($data['detail_transportir3'] );	
		}
		
		$data['view'] = "sales/trans_sales_order.php";
		$data['sideMenu'] = "menu/menuSales.php";

		$this->load->view('mainmenu',$data);
	}

	/*public function detail_transportir1_insert(){
		$data['kode_pt'] = $this->input->post('site-id');
		$data['kode_buyer1'] = $this->input->post('kode_buyer1');
		$data['sync'] = $this->input->post('sync');


		$dataDetail = array(
			'kode' => $this->input->post('br1_kode'),
			'last_kode' => $this->input->post('hid_br1_kode'),
			'nama' => $this->input->post('br1_nama'),
				
		);	


 		$sql = $this->accounting_model->insert_setup_jurnal($data,$dataDetail);	
	

		if ($sql == true){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
			
		}		
	
		echo json_encode($output);
	}*/

	public function cetak_so(){
    	$modul = '';
    	if(empty($_POST)){
    		$data['site'] = $this->uri->segment(3);
    		$data['no_so'] =  str_replace('_','/',$this->uri->segment(4));
    		$data['is_w'] = $this->input->get('pencarian');
    	}else{
    		$data['site'] = $this->input->post('kode_pt');
    		$data['no_so'] =  $this->input->post('kode_so');	
    		$modul =  $this->input->post('modul');	
    	}
    	
    	$data['first_level'] = $this->laporan_sales_model->model_laporan_so_heading($data);
    	$data['second_level'] = $this->laporan_sales_model->model_laporan_so_detail($data);
    	
    	//$data['transportir'] = $this->db->get_where('sales.view_list_transportir', array('no_so' => $data['no_so'], 'kode_pt' => $data['site']));

    	if ($data['first_level'] == false || $data['second_level'] == false ) {
    		$this->load->library('fpdf');
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else if ($modul=='report#2'){
    		/*$this->load->view('sales/laporan/cetak_kontrak_so',$data);
    		$this->load->library('dompdf_gen');
    		$html = $this->output->get_output();
    		$filename = $data['no_so'].'.pdf';

    		$this->dompdf->load_html($html);
			$this->dompdf->set_paper("A4", "portrait");
			$this->dompdf->render();
			$this->dompdf->stream($filename,array('Attachment'=>0));*/
			$this->load->library('word');
    		$this->load->view('sales/laporan/cetak_so',$data);
    	}else{
    		$this->load->library('fpdf');
    		$this->load->view('sales/laporan/laporan_soPDF',$data);	
    	}
    }

    public function cetak_detail_transportir(){
    	$this->load->library('fpdf');

    	if(empty($_POST)){
    		$data['site'] = $this->uri->segment(3);
    		$data['no_so'] =  str_replace('_','/',$this->uri->segment(4));
    	}else{
    		$data['site'] = $this->input->post('kode_pt');
    		$data['no_so'] =  $this->input->post('kode_so');	
    	}

    	$data['first_level'] = $this->laporan_sales_model->firstLevelTransportir($data);
    	$data['second_level'] = $this->laporan_sales_model->secondLevelTransportir($data);
    	$data['third_level'] = $this->laporan_sales_model->thirdLevelTransportir($data);

    	if ($data['first_level'] == false || $data['second_level'] == false || $data['third_level'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->view('sales/laporan/laporan_so_transportirPDF',$data);	
    	}
    }

    /*pragma mark do*/
    public function get_heading_so_by_do(){
		$no_so = $this->uri->segment(3);
		$this->sales_model->model_trans_so_heading_by_do($no_so);
	}

    public function get_detail_so_by_do(){
		$no_so = $this->uri->segment(3);
			$this->sales_model->model_trans_so_detail_by_do($no_so);
	}

	public function get_heading_do(){
		$site_id = $this->uri->segment(3);
		$no_do = $this->uri->segment(4);
		$urut = $this->uri->segment(5);
		$data = $this->sales_model->model_trans_do_heading($site_id,$no_do,$urut);
		$output=array('doHeading'=>$data);
		echo json_encode($output);
	}

	public function get_detail_do(){
		$site_id = $this->uri->segment(3);
		$no_do = $this->uri->segment(4);
		$data = $this->sales_model->model_trans_do_detail($site_id,$no_do);
		$output=array('doDetail'=>$data);
		echo json_encode($output);
	}

	public function proses_detail_do(){
    	$method = $this->input->post('method');
    	$data['index'] = $this->input->post('index');
		$data['site'] = $this->input->post('kode_pt');
		$data['tgl_do'] = $this->input->post('tgl_transaksi');
		$data['tgl_kirim'] = $this->input->post('tgl_pengiriman');
		$data['lokasi'] = $this->input->post('optionLokasi');
		$data['status_po'] = $this->input->post('optionPO');
		$data['uang'] = $this->input->post('uang');
		$data['no_so'] = $this->input->post('kode_so');
		$data['no_do'] = $this->input->post('kode_do');
		$data['term'] = $this->input->post('payment');
		$data['suplier'] = $this->input->post('kode_suplier');
		$data['up'] = $this->input->post('nama_up');
		$data['alamat1'] = $this->input->post('alamat1');
		$data['alamat2'] = $this->input->post('alamat2');
		$data['alamat3'] = $this->input->post('alamat3');
		$data['total_suplier'] = $this->tool_model->getAmount($this->input->post('total_heading'));
		$data['uang_muka'] = $this->tool_model->getAmount($this->input->post('uang_muka'));
		$data['sisa_pembayaran'] = $this->tool_model->getAmount($this->input->post('sisa_pembayaran'));

		$data['periksa'] = $this->input->post('kode_npk2');
		$data['setuju'] = $this->input->post('kode_npk1');
		$data['pembuat'] = $this->input->post('kode_npk3');
		$data['barang'] = $this->input->post('optionBarang');

		$data['satuan'] = $this->input->post('satuan');
		$data['qty'] = $this->input->post('qty');
		$data['harga'] = $this->input->post('harga');
		$data['total'] = $this->input->post('total');
		
		$status='';
		$cek_approval = $this->tool_model->cek_approval($data['no_do']);
		if($cek_approval){
			if($method == 'insert:all'){
				$result = $this->sales_model->model_proses_do($data);
			}else if ($method == 'insert:row') {
				$result = $this->sales_model->model_insert_do($data);
			}else if($method == 'update'){
				$result = $this->sales_model->model_update_do($data);		
			}else if($method == 'hapus'){
				$result = $this->sales_model->model_hapus_do($data);
			}else if($method == 'delete'){
				$result = $this->sales_model->model_delete_do($data);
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

	public function edit_do(){
		$data['kode_pt'] = $this->uri->segment(3);
		$data['site_id'] = $data['kode_pt'];
		$data['no_do'] = str_replace('_','/',$this->uri->segment(4));
		//list do
		$data['site'] = $this->accounting_model->getSiteFullName($data['site_id']);
		$site_fullname = $this->accounting_model->model_list_accounting_pt_name($data);
		$data['site_fullname'] = "";
		foreach ($site_fullname as $fullname_site){
			$data['site_fullname'] = $fullname_site->nama_pt;
		}
		
		$do_heading = $this->sales_model->model_trans_do_heading($data['kode_pt'],$data['no_do']);
		foreach ($do_heading as $heading_do){
			$dt = new DateTime($heading_do->tgl_do);
			$data['tgl_do'] = $dt->format('d/m/Y');

			$data['no_so'] = $heading_do->no_so;
			$data['status_do'] = $heading_do->status_do;
			$data['top'] = $heading_do->top;
			$data['kode_buyer'] = $heading_do->kode_buyer;
			$data['nama_suplier'] = $heading_do->nama_suplier;

			$dt = new DateTime($heading_do->delivery_date);
			$data['delivery_date'] = $dt->format('d/m/Y');

			$data['mata_uang'] = $heading_do->mata_uang;
			$data['up'] = $heading_do->up;
			$data['alamat_1'] = $heading_do->alamat_1;
			$data['alamat_2'] = $heading_do->alamat_2;
			$data['alamat_3'] = $heading_do->alamat_3;
			$data['uang_muka'] = $heading_do->uang_muka;
			$data['sisa_pembayaran'] = $heading_do->sisa_pembayaran;
			$data['total_harga'] = $heading_do->total_harga;
			$data['terbilang'] = ucwords($this->to_text($heading_do->total_harga));

			$data['id_periksa'] = $heading_do->id_periksa;
			$data['nama1'] = $heading_do->nama1;
			$data['id_setuju'] = $heading_do->id_setuju;
			$data['nama2'] = $heading_do->nama2;
			$data['npk_pembuat'] = $heading_do->id_posting;
			$data['nama_pembuat'] = $heading_do->nama3;
			$data['tgl_posting'] = $heading_do->tgl_posting;
			$data['h_flag'] = $heading_do->flag;

		}
		$data['countDetail']=0;
		$data['detail'] = $this->sales_model->model_trans_do_detail($data['kode_pt'],$data['no_do']);
		if ($data['detail']){
			$data['countDetail'] =count($data['detail'] );	
		}
		
		$data['view'] = "sales/trans_delivery_order.php";
		$data['sideMenu'] = "menu/menuSales.php";

		$this->load->view('mainmenu',$data);
	}

	public function update_detail_do(){
		$data = array();
		$data = $this->input->post('post-form');
		$result = $this->sales_model->model_update_detail_do($data);		
		if (count($result) > 0 ){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	public function delete_detail_do(){
		$data = array();
		$data = $this->input->post('post-form');
		$result = $this->sales_model->model_delete_detail_do($data);		
		if (count($result) > 0 ){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	public function delete_trans_do(){
		$data = array();
		$data = $this->input->post('post-form');
		$result = $this->sales_model->model_delete_trans_do($data);		
		if (count($result) > 0 ){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	public function get_last_invoice(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);
			$this->sales_model->model_last_invoice($site_id);
		}else{
			$this->load->view('index');
		}
	}

	public function get_list_spb(){
		$site_id = $this->uri->segment(3);
		$no_do = $this->uri->segment(4);
		$no_do = str_replace('_','/',$this->uri->segment(4));
		$open = $this->uri->segment(5);
		$data = $this->sales_model->list_spb($site_id,$no_do,$open);
		$output=array('spbdata'=>$data);
		echo json_encode($output);
	}

	public function postInvoice(){
		
		$data['site'] = $this->input->post('site_id');
		$data['lokasi'] = $this->input->post('optionLokasi');
		$data['invoice_id'] = $this->input->post('invoice_id');
		$data['tanggal'] = $this->input->post('tanggal');
		$data['keterangan'] = $this->tool_model->save($this->input->post('keterangan'));
		$data['status_bayar'] = $this->input->post('status_bayar');
		$data['status_ppn'] = $this->input->post('status_ppn');
		$data['uang_muka'] = $this->input->post('uang_muka');
		$data['sisa_pembayaran'] = $this->input->post('sisa_pembayaran');
		$data['total'] = $this->input->post('total');
		$data['pot'] = $this->input->post('pot');
		$data['peny'] = $this->input->post('peny');
		$data['kode_npk1'] = $this->input->post('kode_npk1');
		$data['sync'] = $this->input->post('sync');
		
		$dataDetail = array(
			'spb' => $this->input->post('spb'),
			'brutto' => $this->input->post('brutto'),
			'tarra' => $this->input->post('tarra'),
			'potongan' => $this->input->post('potongan'),
			'bersih' => $this->input->post('bersih'),
			'harga' => $this->input->post('harga'),
			'jumlah' => $this->input->post('jumlah'),
			'lastSpb' => $this->input->post('hid_spb'),
		);
		$cek_approval = $this->tool_model->cek_approval($data['invoice_id']);
		if($cek_approval){
			$result = $this->sales_model->invoicePost($data,$dataDetail);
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

	public function update_flag_inv(){
		$no_inv = $this->input->post('id1');
		$cek_approval = $this->tool_model->cek_approval($no_inv);
		if($cek_approval){
			$result = $this->sales_model->update_inv_flag($no_inv);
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

	public function inv_delete_detail(){
		$no_sj = $this->input->post('id1');
		$no_inv = $this->input->post('id_heading');
		$result = $this->sales_model->delete_detail_inv($no_sj,$no_inv);
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	public function inv_delete_detail_all(){
		$data['no_inv'] = $this->input->post('id1');
		$invDetail = $this->sales_model->get_list_inv_detail($data);
		$result=true;
		foreach ($invDetail as $row){
			$no_sj = $row->no_sj;
			$result = $this->sales_model->delete_detail_inv($no_sj,$data['no_inv']);
		}		
		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
		}
		echo json_encode($output);
	}

	public function editFormInvoice(){
		$data['kode_pt'] = $this->uri->segment(3);
		$data['no_inv'] = str_replace('_','/',$this->uri->segment(4));
		if($this->session->userdata('logged_in','npk')){
				//list biodata
			$data['site'] = $this->accounting_model->fetch_site_data();
			$query = $this->db->query("select b.no_do from sales.transaksi_invoice_detail a 
										left join sales.transaksi_sj_heading b on a.no_sj=b.no_sj 
										left join sales.transaksi_do_heading c on c.no_do=b.no_do
										where a.no_inv='".$data['no_inv']."'
										group by b.no_do ");
			$xs = $query->result();
			if ($query->num_rows() > 0 ){
				$data['no_do'] = $xs[0]->no_do;
			}else{
				$data['no_do'] = '';
			}
			
			$invoiceHd = $this->sales_model->listInvoice($data);
			foreach ($invoiceHd as $invoiceH){
				$data['kode_pt'] = $invoiceH->site;
				$data['lokasi'] = $invoiceH->lokasi;
				$data['tanggal'] = $invoiceH->tgl_inv;
				$data['keterangan'] = $invoiceH->keterangan;
				$data['status_bayar'] = $invoiceH->status_bayar;
				$data['total'] = $invoiceH->total;
				$data['uang_muka'] = $invoiceH->uang_muka;
				$data['pot'] = $invoiceH->potongan_harga;
				$data['peny'] = $invoiceH->penyesuaian_harga;
				$data['sisa_pembayaran'] = $invoiceH->sisa_pembayaran;
				$data['status_ppn'] = $invoiceH->status_ppn;
				$data['nama_npk1'] = $invoiceH->nama_npk1;
				$data['kode_npk1'] = $invoiceH->kode_npk1;
				$data['flag'] = $invoiceH->flagheading;		
	
			}
			$data['countDetail']=0;
			$data['detail'] = $this->sales_model->get_list_inv_detail($data);
			if ($data['detail']){
				$data['countDetail'] =count($data['detail'] );	
			}
			
			$data['view'] = "sales/formInvoice.php";
			$data['sideMenu'] = "menu/menuSales.php";

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}
	

	public function cetak_do(){
    	$modul='';
    	if(empty($_POST)){
    		$data['site'] = $this->uri->segment(3);
    		$data['no_do'] =  str_replace('_','/',$this->uri->segment(4));
    		$data['is_w'] = $this->input->get('pencarian');
    	}else{
	    	$data['site'] = $this->input->post('kode_pt');
	    	$data['no_do'] =  $this->input->post('kode_do');
	    	$modul =  $this->input->post('modul');	
	    }
	    	
    	$data['first_level'] = $this->laporan_sales_model->model_laporan_do_heading($data);
    	$data['second_level'] = $this->laporan_sales_model->model_laporan_do_detail($data);

    	// if ($data['first_level'] == false || $data['second_level'] == false) {
    	// 	$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	// }else{
    	// 	$this->load->view('sales/laporan/laporan_doPDF',$data);	
    	// }

    	if ($data['first_level'] == false || $data['second_level'] == false ) {
    		$this->load->library('fpdf');
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else if ($modul=='report#2'){
    		$this->load->library('word');
    		$this->load->view('sales/laporan/cetak_do',$data);	
    	}else{
    		$this->load->library('fpdf');
    		$this->load->view('sales/laporan/laporan_doPDF',$data);	
    	}
    }


    /*pragma mark cetak report SO*/
    public function cetak_report_sales_order(){    	
    	$this->load->library('fpdf');
		$data['tipe'] = $this->input->post('tipe');
		$data['export'] = $this->input->post('export');

		$data['site'] = $this->input->post('input-site-id');
		$data['no_so'] = $this->input->post('input-so-id');
		$data['periode1'] = $this->input->post('input-periode1');
		$data['periode2'] = $this->input->post('input-periode2');
		$data['site_name'] = $this->accounting_model->getSiteFullName($data['site']);
			

    	if ($data['site_name'] == false) {
    		// redirect('payroll/reportDaftarUpah');
    		$this->load->view('global/laporan/laporan_kosongPDF');
    	}else{

    		if ($data['tipe'] == 1) {
    			$data['result'] = $this->laporan_sales_model->model_laporan_so_rekap($data);
    			if ($data['result'] == FALSE) {
	    			$this->load->view('global/laporan/laporan_kosongPDF',$data);
	    		}else{
	    			$this->load->view('sales/laporan/laporan_so_rekapPDF',$data);
	    		}
    		}else{
    			$data['first_level'] = $this->laporan_sales_model->model_laporan_so_heading($data);
    			$data['second_level'] = $this->laporan_sales_model->model_laporan_so_detail($data);
    			if ($data['first_level'] == FALSE || $data['second_level'] == FALSE) {
	    			$this->load->view('global/laporan/laporan_kosongPDF',$data);
	    		}else{
	    			$this->load->view('sales/laporan/laporan_so_detailPDF',$data);
	    		}
    		}	
    	}
	}

	/*pragma mark cetak report DO*/
    public function cetak_report_delivery_order(){
    	$this->load->library('fpdf');
		$data['tipe'] = $this->input->post('tipe');
		$data['export'] = $this->input->post('export');
		$data['site'] = $this->input->post('input-site-id');
		$data['no_so'] = $this->input->post('input-so-id');
		$data['no_do'] = $this->input->post('input-do-id');
		$data['periode1'] = $this->input->post('input-periode1');
		$data['periode2'] = $this->input->post('input-periode2');
		$data['site_name'] = $this->accounting_model->getSiteFullName($data['site']);
    	if ($data['site_name'] == false) {
    		// redirect('payroll/reportDaftarUpah');
    		$this->load->view('global/laporan/laporan_kosongPDF');
    	}else{
    		if ($data['tipe'] == 1) {
    			$data['result'] = $this->laporan_sales_model->model_laporan_do_rekap($data);
    			if ($data['result'] == FALSE) {
	    			$this->load->view('global/laporan/laporan_kosongPDF',$data);
	    		}else{
	    			$this->load->view('sales/laporan/laporan_do_rekapPDF',$data);	
	    		}
    		}else{
    			$data['first_level'] = $this->laporan_sales_model->model_laporan_do_heading($data);
    			$data['second_level'] = $this->laporan_sales_model->model_laporan_do_detail($data);
    			if ($data['first_level'] == FALSE || $data['second_level'] == FALSE) {
	    			$this->load->view('global/laporan/laporan_kosongPDF',$data);
	    		}else{
	    			$this->load->view('sales/laporan/laporan_do_detailPDF',$data);
	    		}
    		}	
    	}
	}

	/*pragma mark sj*/
	public function get_heading_sj(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);
			$no_sj = $this->uri->segment(4);
			$data = $this->sales_model->model_trans_sj_heading($site_id,$no_sj);
			$output=array('data'=>$data);
			echo json_encode($output);
		}else{
			$this->load->view('index');
		}
	}

    public function get_heading_do_by_sj(){
		$no_do = $this->uri->segment(3);
		$this->sales_model->model_trans_do_heading_by_sj($no_do);
	}

    public function get_detail_do_by_sj(){
		$no_do = $this->uri->segment(3);
		$jenis_barang = $this->uri->segment(4);
		$this->sales_model->model_trans_do_detail_by_sj($no_do,$jenis_barang);
	}

	public function proses_detail_sj(){

		$method = $this->input->post('method');
        $data['index'] = $this->input->post('index');
        $data['site'] = $this->input->post('kode_pt');

		$data['tgl_sj'] = $this->input->post('tgl_transaksi');
		$data['lokasi'] = $this->input->post('optionLokasi');

		$data['no_do'] = $this->input->post('kode_do');
		$data['no_sj'] = $this->input->post('kode_sj');

		$data['suplier'] = $this->input->post('kode_suplier');
		$data['total_suplier'] = $this->tool_model->getAmount($this->input->post('total_heading'));

		$data['supir'] =   $this->input->post('kode_npk4');
		$data['ttd'] = $this->input->post('kode_ttd');

		$data['bruto'] = $this->tool_model->getAmount($this->input->post('bruto'));
		$data['tarra'] = $this->tool_model->getAmount($this->input->post('tarra'));
		$data['potongan'] = $this->tool_model->getAmount($this->input->post('potongan'));
		$data['bersih'] = $this->tool_model->getAmount($this->input->post('bersih'));
		$data['harga'] = $this->tool_model->getAmount($this->input->post('harga'));

		$data['tgl_ttd'] = $this->input->post('tgl_ttd');

		$data['jam_kirim'] = $this->input->post('waktu_kirim');

		$data['setuju'] = $this->input->post('kode_npk1');
		$data['periksa'] = $this->input->post('kode_npk2');
		$data['pembuat'] = $this->input->post('kode_npk3');
		
		$data['last_data'] = $this->input->post('last_data');

		$data['lokasi_dt'] = $this->input->post('lokasi');
		$data['tm'] = $this->input->post('tm');
		$data['bjr'] = $this->input->post('bjr');
		$data['bulan'] = $this->input->post('bulan');
		$data['tahun'] = $this->input->post('tahun');
	
		$data['total'] = $this->input->post('total');
		$data['berat'] = $this->input->post('berat');
		$data['ket'] = $this->input->post('ket');
		$data['brondolan'] = $this->input->post('brondolan');
		$data['jenis_barang'] = $this->input->post('optionBarang');

		$data['jns_transport'] = $this->input->post('optionTransportir');

		$data['_bruto'] = $this->tool_model->getAmount($this->input->post('_bruto'));
		$data['_tarra'] = $this->tool_model->getAmount($this->input->post('_tarra'));
		$data['jam_datang'] = $this->input->post('waktu_datang');
		$data['supir_franco'] = $this->input->post('supir_franco');
		$data['no_sim'] = $this->input->post('no_sim');
		$data['no_segel'] = $this->input->post('no_segel');

		$ffa_clear_dot 	 = str_replace('.', '', $this->input->post('ffa'));
		$moist_clear_dot = str_replace('.', '', $this->input->post('moist'));
		$dirt_clear_dot = str_replace('.', '', $this->input->post('dirt'));

		$data['ffa'] = str_replace(',', '.', $ffa_clear_dot);
		$data['moist'] = str_replace(',', '.', $moist_clear_dot);
		$data['dirt'] = str_replace(',', '.', $dirt_clear_dot);

		if($data['jns_transport'] == '1') {
			$data['mobil'] = $this->input->post('mobil');
			$data['supir'] =   $this->input->post('kode_npk4');	
		} else if ($data['jns_transport'] == '2') {
			$data['mobil'] = $this->input->post('mobil2');
			$data['supir'] =   $this->input->post('kode_transportir');
		} else {
			$data['mobil'] = $this->input->post('mobil3');
			$data['supir'] =   $this->input->post('nama_npk6');
		}

		$status='';

		$total_berat = 0;
		$akhir=count($data['berat']);

    	for($i = 0; $i<$akhir;$i++){
    		$total_berat += $this->tool_model->getAmount($data['berat'][$i]);
    	}

    	$data_so = $this->db->query("SELECT
											b.*,c.toleransi_qty
										FROM
											sales.transaksi_do_heading a
										INNER JOIN
											sales.transaksi_so_detail b ON a.no_so = b.no_so
										INNER JOIN
											sales.transaksi_so_heading c ON b.no_so = c.no_so	
										WHERE
											no_do = '".$data['no_do']."'");
    	if($data_so->num_rows() > 0) {
    		$qty_so = $data_so->row()->jumlah + ($data_so->row()->jumlah * ($data_so->row()->toleransi_qty/100));
    	} else {
    		$qty_so = 0;
    	}

    	$cek_qty_from_spb = $this->db->query("SELECT
													header_spb.no_sj, sum(detail_spb.berat) as qty
											  	FROM
													sales.transaksi_sj_heading header_spb
												INNER JOIN sales.transaksi_sj_detail detail_spb ON header_spb.no_sj = detail_spb.no_sj
													where header_spb.no_do = '".$data['no_do']."' 
													AND header_spb.no_sj <> '".$data['no_sj']."' GROUP BY header_spb.no_sj");

	    	if($cek_qty_from_spb->num_rows() > 0) {
				$qty_spb = $cek_qty_from_spb->row()->qty;
			} else {
				$qty_spb = 0;
			}

			$cek_qty = $this->db->query("SELECT
	                                  A .kode_pt,
	                                  A .no_so,
	                                  A .kode_transportir,
	                                  b.nama_transportir,
	                                  b.tujuan,
	                                  A .qty,
	                                  b.harga,
	                                  A .subtotal,a.kode_suplier,d.no_do
	                                FROM
	                                  sales.transportir_suplier A
	                                left JOIN sales.master_transportir b ON A .kode_transportir = b.kode_transportir AND A .kode_pt = b.kode_pt
	                                left JOIN sales.transaksi_so_heading c ON A.no_so = c.no_so AND A .kode_pt = c.kode_pt
	                                left join sales.transaksi_do_heading d ON A.no_so = d.no_so AND A .kode_pt = d.kode_pt and d.kode_buyer = case when (c.user='1') then c.buyer_1 when (c.user='2') then c.buyer_2 else c.buyer_3 end
	                                where a.kode_suplier= case when (c.user='1') then c.buyer_1 when (c.user='2') then c.buyer_2 else c.buyer_3 end
	                                and d.no_do = '".$data['no_do']."' and A .kode_transportir = '".$this->input->post('kode_transportir')."' ORDER By a.kode_transportir asc");

			if($cek_qty->num_rows() > 0) {
				$qty_transportir = $cek_qty->row()->qty;
			} else {
				$qty_transportir = 0;
			}

		
			$cek_approval = $this->tool_model->cek_approval($data['no_sj']);
			if($cek_approval){

				if($data['jns_transport'] == '2') {
					if(($total_berat+$qty_spb) <= $qty_transportir) {
						if($method == 'insert:all'){
				            $result = $this->sales_model->model_proses_sj($data,$status);
				        }else if ($method == 'insert:row') {
				        	$result = $this->sales_model->model_proses_sj($data,$status);
				        }else if($method == 'update'){
				            $result = $this->sales_model->model_update_sj($data);       
				        }else if($method == 'hapus'){
				            $result = $this->sales_model->model_hapus_sj($data,$status);
				        }else if($method == 'delete'){
				            $result = $this->sales_model->model_delete_sj($data,$status);
				        }else{
				            $result = "";
				        }

				        if ($result){
		            		$output=array('output'=>'true');    
				        }else{
				            $output=array('output'=>'fail');
				        }

				    } else if($total_berat > ($qty_so - $qty_spb)) {
				    	$output=array('output'=>'Berat tidak boleh melebihi '.($qty_so-$qty_spb));
				    } else {
			    		$output=array('output'=>(($qty_transportir-$qty_spb) <= 0 ? 'Silahkan pilih transportir lain (Beban telah penuh)' : 'Berat tidak boleh melebihi '.($qty_transportir-$qty_spb)));
			    	}
				} else {
					if($total_berat <= ($qty_so - $qty_spb)) {
						if($method == 'insert:all'){
			            	$result = $this->sales_model->model_proses_sj($data,$status);
				        }else if ($method == 'insert:row') {
				        	$result = $this->sales_model->model_proses_sj($data,$status);
				        }else if($method == 'update'){
				            $result = $this->sales_model->model_update_sj($data);       
				        }else if($method == 'hapus'){
				            $result = $this->sales_model->model_hapus_sj($data,$status);
				        }else if($method == 'delete'){
				            $result = $this->sales_model->model_delete_sj($data,$status);
				        }else{
				            $result = "";
				        }

				        if ($result){
			            	$output=array('output'=>'true');    
				        }else{
				            $output=array('output'=>'fail');
				        }
					} else {
						$output=array('output'=>'Berat tidak boleh melebihi '.($qty_so-$qty_spb));
					}
				}

		    }else{
				$output=array('output'=>'approved');
			} 
		
		echo json_encode($output);
	}

	public function edit_sj(){
		$data['kode_pt'] = $this->uri->segment(3);
		$data['no_sj'] = str_replace('_','/',$this->uri->segment(4));
		//list do
		$data['site_id'] = $data['kode_pt'];
		$data['site'] = $this->accounting_model->getSiteFullName($data['site_id']);
		$site_fullname = $this->accounting_model->model_list_accounting_pt_name($data);
		$data['site_fullname'] = "";
		foreach ($site_fullname as $fullname_site){
			$data['site_fullname'] = $fullname_site->nama_pt;
		}
		
		$sj_heading = $this->sales_model->model_trans_sj_heading($data['kode_pt'],$data['no_sj']);
		foreach ($sj_heading as $heading_sj){
			$dt = new DateTime($heading_sj->tgl_sj);
			$data['tgl_sj'] = $dt->format('d/m/Y');

			$dt = new DateTime($heading_sj->tgl_ttd);
			$data['tgl_ttd'] = $dt->format('d/m/Y');

			$data['no_do'] = $heading_sj->no_do;
			$data['lokasi'] = $heading_sj->lokasi;
			$data['kode_buyer'] = $heading_sj->kode_buyer;
			$data['nama_suplier'] = $heading_sj->nama_suplier;
			$data['npk_supir'] = $heading_sj->npk_supir;
			$data['nama_supir'] = $heading_sj->nama_supir;
			$data['no_mobil'] = $heading_sj->no_mobil;
			$data['npk_setuju'] = $heading_sj->npk_ktu;
			$data['nama_setuju'] = $heading_sj->nama_ktu;
			$data['npk_periksa'] = $heading_sj->npk_periksa;
			$data['nama_periksa'] = $heading_sj->nama_periksa;
			$data['keterangan'] = $heading_sj->keterangan;
			$data['bruto'] = $heading_sj->bruto;
			$data['tarra'] = $heading_sj->tarra;
			$data['potongan'] = $heading_sj->potongan;
			$data['bersih'] = $heading_sj->bersih;
			$data['total_harga'] = $heading_sj->total_harga;
			$data['h_flag'] = $heading_sj->flag;
			$data['harga'] = $heading_sj->harga;
			$data['jns_transport'] = $heading_sj->jenis_transport;
			$data['nama_pembuat'] = $heading_sj->nama_pembuat;
			$data['npk_pembuat'] = $heading_sj->id_posting;

			$date_berangkat = explode(' ',$heading_sj->jam_berangkat);
			$jam_berangkat = explode(':', $date_berangkat[1]);
			$data['jam_berangkat'] = $jam_berangkat[0].':'.$jam_berangkat[1];
			$data['no_ttd'] = $heading_sj->no_ttd; 
			$data['tgl_posting'] = $heading_sj->tgl_posting;

			$data['_tarra'] = $heading_sj->_tarra;
			$data['_bruto'] = $heading_sj->_bruto;
			$data['ffa'] = $heading_sj->ffa;
			$data['moist'] = $heading_sj->moist;
			$data['dirt'] = $heading_sj->dirt;
			$date_datang = explode(' ',$heading_sj->jam_datang);
			$jam_datang = explode(':', $date_datang[1]);
			$data['jam_datang'] = $jam_datang[0].':'.$jam_datang[1];
			$data['supir_franco'] = $heading_sj->supir_franco;
			$data['no_sim'] = $heading_sj->no_sim;
			$data['no_segel'] = $heading_sj->no_segel;

		}

		$data['countDetail']=0;
		$data['detail'] = $this->sales_model->model_trans_sj_detail($data['kode_pt'],$data['no_sj']);
		if ($data['detail']){
			$data['countDetail'] =count($data['detail'] );	
		}
		
		$data['view'] = "sales/trans_slip_jalan.php";
		$data['sideMenu'] = "menu/menuSales.php";

		$this->load->view('mainmenu',$data);
	}

	public function cetak_sj(){
    	$this->load->library('fpdf');
    	if(empty($_POST)){
    		$data['site'] = $this->uri->segment(3);
    		$data['no_sj'] =  str_replace('_','/',$this->uri->segment(4));
    		$data['is_w'] = $this->input->get('pencarian');
    	}else{
	    	$data['site'] = $this->input->post('kode_pt');
	    	$data['no_sj'] = $this->input->post('kode_sj');
	    }
    	$data['first_level'] = $this->laporan_sales_model->model_laporan_sj_heading($data);
    	$data['second_level'] = $this->laporan_sales_model->model_laporan_sj_detail($data);
    	if ($data['first_level'] == false || $data['second_level'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$cek_jenis = $this->laporan_sales_model->cek_jenis_sj($data);
    		//if buah
    		if($cek_jenis){
    			$this->load->view('sales/laporan/laporan_sjPDF',$data);	
    		//else CPO
    		}else{
    			$date_compare = date('Y-m-d',strtotime($data['first_level'][0]->tgl_sj_hari));
    		  	if($date_compare < '2018-07-16'){
    				$this->load->view('sales/laporan/laporan_sj_cpo_PDF',$data);
    			} else {
    				$this->load->view('sales/laporan/laporan_sj_cpo_PDF_new',$data);
    			}	
    		}
    		
    	}
    }
    
    public function report_spb(){
		$data['view'] = "sales/report_spb.php";
		$data['sideMenu'] = "menu/menuSales.php";

		$this->load->view('mainmenu',$data);
	}

	public function report_invoice(){
		$data['view'] = "sales/report_invoice.php";
		$data['sideMenu'] = "menu/menuSales.php";

		$this->load->view('mainmenu',$data);
	}

	public function get_list_inv(){
		$data['kode_pt'] = $this->uri->segment(3);
		$data = $this->sales_model->listinvoice($data);
		$output=array('invdata'=>$data);
		echo json_encode($output);
	}

	public function cetak_spb(){
		$this->load->library('fpdf');
		$data['site']=$this->input->post('site-id');
		$data['export']=$this->input->post('export');
		
		$data['no_do']=$this->input->post('no_do');
		$data['no_sj']=$this->input->post('no_sj');
		$data['tgl_sj1']=$this->input->post('tgl_sj1');
		$data['tgl_sj2']=$this->input->post('tgl_sj2');
		$data['kode_barang']=$this->input->post('kode_barang'); 
		$data['status_terima']=$this->input->post('status_terima');
		$data['judul'] = 'Slip Pengantar Barang';
		$aksi=$this->input->post('aksi');

		if ($aksi == '1'){
			$data['firstlevel'] = $this->laporan_sales_model->first_level_spb($data);
			$this->load->view('sales/laporan/report_spb_ringkas',$data);
		}else if ($aksi == '2'){
			$data['firstlevel'] = $this->laporan_sales_model->first_level_spb($data);
			$data['secondlevel'] = $this->laporan_sales_model->second_level_spb($data);
			$this->load->view('sales/laporan/report_spb_detail',$data);
		}
	}

	public function delete_invoice(){
		$data['no_inv']  = $this->input->post('id1');		
		$cek = $this->sales_model->get_list_inv_detail($data);

		if ($cek){
			$output=array('output'=>'isdetail');
 		}else{
			$sql = $this->sales_model->invoiceDelete($data);
			if ($sql){
				
				$output=array('output'=>'true');
			}else{
				$output=array('output'=>'false');
			}
		}
		echo json_encode($output);


	}

	public function cetak_inv(){
		$this->load->library('fpdf');
		$data['site']=$this->input->post('site-id');
		$data['export']=$this->input->post('export');
		$data['no_sj']=$this->input->post('no_sj');
		$data['no_inv']=$this->input->post('no_inv');
		$data['tgl_inv1']=$this->input->post('tgl_inv1');
		$data['tgl_inv2']=$this->input->post('tgl_inv2');
		
		$aksi=$this->input->post('aksi');

		if ($aksi == '1'){
			$data['judul'] = 'Rekap Invoice';
			$data['firstlevel'] = $this->laporan_sales_model->first_level_inv($data);
			$this->load->view('sales/laporan/report_inv_ringkas',$data);
		}else if ($aksi == '2'){
			$data['judul'] = 'Detail Invoice';
			$data['firstlevel'] = $this->laporan_sales_model->first_level_inv($data);
			$data['secondlevel'] = $this->laporan_sales_model->second_level_inv($data);
			$this->load->view('sales/laporan/report_inv_detail',$data);
		}
	}

	public function cetak_invoice(){
		$this->load->library('fpdf');
		$no_inv   = $this->uri->segment(3);
		$data['no_inv'] = str_replace('_','/',$no_inv );
		$data['judul'] = 'INVOICE';
		$data['kode_pt' ]= $this->uri->segment(4);
		$data['site_fullname'] = $this->accounting_model->getSiteFullName($data['kode_pt']);
		$data['firstlevel'] = $this->laporan_sales_model->firstlevelInv($data);
		$data['secondlevel'] = $this->laporan_sales_model->second_level_inv($data);
		$data['is_w'] = $this->input->get('pencarian');
		$this->load->view('sales/laporan/cetak_invoice',$data);
	}

	public function cetak_kwitansi(){
		$this->load->library('fpdf');
		$no_inv   = $this->uri->segment(3);
		$data['no_inv'] = str_replace('_','/',$no_inv );
		$data['judul'] = 'KWITANSI';
		$data['kode_pt' ]= $this->uri->segment(4);
		$data['site_fullname'] = $this->accounting_model->getSiteFullName($data['kode_pt']);
		$data['firstlevel'] = $this->laporan_sales_model->firstlevelInv($data);
		$data['secondlevel'] = $this->laporan_sales_model->second_level_inv($data);
		$this->load->view('sales/laporan/cetak_kwitansi',$data);
	}
	public function cetak_kwitansippn(){
		$this->load->library('fpdf');
		$no_inv   = $this->uri->segment(3);
		$data['no_inv'] = str_replace('_','/',$no_inv );
		$data['judul'] = 'KWITANSI PPN';
		$data['kode_pt' ]= $this->uri->segment(4);
		$data['site_fullname'] = $this->accounting_model->getSiteFullName($data['kode_pt']);
		$data['firstlevel'] = $this->laporan_sales_model->firstlevelInv($data);
		$data['secondlevel'] = $this->laporan_sales_model->second_level_inv($data);
		$this->load->view('sales/laporan/cetak_kwitansippn',$data);
	}

	public function backup(){
		$data['site'] = $this->accounting_model->fetch_site_data();
		$data['view'] = "sales/formBackup.php";
		$data['sideMenu'] = "menu/menuSales.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function backup_proses(){
		$data['site'] = $this->input->post('site-id');		
		$data['periode1'] = $this->input->post('periodeAwal');
		$data['periode2'] = $this->input->post('periodeAkhir');	
		$data['so']  = $this->input->post('input-so-id');	
		$data['do']  = $this->input->post('input-do-id');	
		$data['spb'] = $this->input->post('input-spb-id');	
		$data['inv'] = $this->input->post('input-inv-id');	
		$data['master_buyer'] = $this->input->post('master_buyer');
		


		$sql = $this->tool_model->backup_sales($data);
		if ($sql){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'false');
			$this->master->log('Backup Sales');
		}
		
		
		echo json_encode($output);	
	}

	public function restore(){
		$data['view'] = "sales/formrestore.php";
		$data['sideMenu'] = "menu/menuSales.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function get_list_ba(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);
			$this->payroll_model->model_list_ba($site_id);
		}else{
			$this->load->view('index');
		}
	}

	public function get_list_inv_open(){
		$data['kode_pt']=$this->uri->segment(3);
		$data['open']='true';
		$data['is_approved']=$this->uri->segment(4);
		$data['type']='PP';

		$data = $this->sales_model->listInvoice($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function sortasi_buah(){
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
			$data['results'] = $this->sales_model->ListSortasi($data,$batas,$start,$filter);
			$data['count'] = $this->sales_model->ListSortasi($data,null,null,$filter);
			$jmldata = count($data['count']);

			$data['view'] = "sales/sortasi.php";
			$data['sideMenu'] = "menu/menuSales.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function formSortasi(){
		$data['view'] = "sales/formSortasi.php";
		$data['sideMenu'] = "menu/menuSales.php";
		$tb_produk = $this->db->get('sales.master_produk');

		if($tb_produk->num_rows > 0) {
			$data['produk'] = $tb_produk->result();
		}

		$this->load->view('mainmenu',$data);
	}

	public function listSpb(){
		$data['site_id'] = $this->input->post('kode_pt');
		$data['open']='open';
		$data['is_sortasi']='true';
		$data['is_approved']=$this->input->post('is_approved');
		$data = $this->sales_model->listSpb($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}


	public function get_last_sortasi(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);
			$this->sales_model->model_last_sortasi($site_id);
		}else{
			$this->load->view('index');
		}
	}

	public function proses_detail_sortasi(){
		$method = $this->input->post('method');
        $data['index'] = $this->input->post('index');
        $data['site'] = $this->input->post('kode_pt');
        $data['no_transaksi'] = $this->input->post('kode_transaksi');
		$data['tgl_transaksi'] = $this->input->post('tgl_transaksi');
		$data['lokasi'] = $this->input->post('optionLokasi');
		$data['total_harga'] = $this->tool_model->getAmount($this->input->post('total_heading'));
		$data['no_sj'] = $this->input->post('kode_sj');
		$data['no_ttd'] = $this->input->post('kode_ttd');
		$data['tgl_ttd'] = $this->input->post('tgl_ttd');
		$data['bruto'] = $this->tool_model->getAmount($this->input->post('bruto'));
		$data['tarra'] = $this->tool_model->getAmount($this->input->post('tarra'));
		$data['potongan'] = $this->tool_model->getAmount($this->input->post('potongan'));
		$data['bersih'] = $this->tool_model->getAmount($this->input->post('bersih'));
		$data['bersih_buyer'] = $this->tool_model->getAmount($this->input->post('bersih_buyer'));
		$data['harga'] = $this->tool_model->getAmount($this->input->post('harga'));
		$data['jenis'] = $this->input->post('optionJenis');
		$data['choose'] = $this->input->post('optionBerat');			
		$data['keterangan'] = $this->input->post('penerima');
		$status='';

        if($method == 'insert:all'){
        	//apabila cpo dan kernel
			if($data['jenis']  <> '1'){
				$sql = $this->db->query("select b.harga_satuan from sales.transaksi_sj_heading a 
										 left join sales.transaksi_do_detail b on a.kode_pt=b.kode_pt and a.no_do=b.no_do
										 where a.no_sj='".$data['no_sj']."'");
				$row = $sql->result();
				$data['harga'] = $row[0]->harga_satuan;
				if($data['choose'] == '1'){
					$data['total_harga'] = floatval($data['harga']) * $data['bersih'];
				}else{
					$data['total_harga'] = floatval($data['harga']) * $data['bersih_buyer'];
				}
				
			}
            $result = $this->sales_model->model_proses_sortasi($data,$status);
        }else if($method == 'update'){
            $result = $this->sales_model->model_update_sortasi($data);       
        }else if($method == 'delete'){
            $result = $this->sales_model->model_delete_sortasi($data,$status);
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

	public function editFormSortasi(){
		$data['kode_pt'] = $this->uri->segment(3);
		$data['no_transaksi'] = str_replace('_','/',$this->uri->segment(4));
		$tb_produk = $this->db->get('sales.master_produk');

		if($tb_produk->num_rows > 0) {
			$data['produk'] = $tb_produk->result();
		}
		//list do
		$data['site_id'] = $data['kode_pt'];
		$data['site'] = $this->accounting_model->getSiteFullName($data['site_id']);
		$site_fullname = $this->accounting_model->model_list_accounting_pt_name($data);
		$data['site_fullname'] = "";
		foreach ($site_fullname as $fullname_site){
			$data['site_fullname'] = $fullname_site->nama_pt;
		}
		
		$sj_heading = $this->sales_model->model_trans_sortasi_heading($data['kode_pt'],$data['no_transaksi']);
		foreach ($sj_heading as $heading_sj){
			$dt = new DateTime($heading_sj->tgl_transaksi);
			$data['tgl_transaksi'] = $dt->format('d/m/Y');

			$dt = new DateTime($heading_sj->tgl_ttd);
			$data['tgl_ttd'] = $dt->format('d/m/Y');

			$data['no_sj'] = $heading_sj->no_sj;
			$data['no_transaksi'] = $heading_sj->no_transaksi;
			$data['lokasi'] = $heading_sj->lokasi;

			$data['bruto'] = $heading_sj->bruto;
			$data['tarra'] = $heading_sj->tarra;
			$data['potongan'] = $heading_sj->potongan;
			$data['bersih'] = $heading_sj->bersih;
			$data['bersih_buyer'] = $heading_sj->berat_buyer;
			$data['choose'] = $heading_sj->berat_dipilih;
			$data['total_harga'] = $heading_sj->total_harga;
			$data['h_flag'] = $heading_sj->flag;
			$data['harga'] = $heading_sj->harga;
			$data['jenis'] = $heading_sj->jenis_barang;
			$data['penerima'] = $heading_sj->ket_penerima;
			$data['no_ttd'] = $heading_sj->no_ttd; 
		}
		$data['view'] = "sales/formSortasi.php";
		$data['sideMenu'] = "menu/menuSales.php";

		$this->load->view('mainmenu',$data);
	}

	public function get_list_spb_for_inv(){
		$site_id = $this->uri->segment(3);
		$no_do = $this->uri->segment(4);
		$no_do = str_replace('_','/',$this->uri->segment(4));
		$open = $this->uri->segment(5);
		$data = $this->sales_model->list_spb_for_inv($site_id,$no_do,$open);
		$output=array('spbdata'=>$data);
		echo json_encode($output);
	}

	public function get_suplier_detail(){
		$data['site_id'] = $this->input->post('kode_pt');
		$this->sales_model->model_master_suplier($data);
	}

	#region Transportir
	public function proses_detail_transportir(){
		$method = $this->input->post('method');
		$param['kode_pt'] = $this->input->post('kode_pt');
		$param['kode'] = $this->input->post('kode_id');
		$param['name'] = $this->input->post('nama');
		$param['alamat'] = $this->input->post('alamat');
		$param['tujuan'] = $this->input->post('tujuan');
		$param['telpon'] = $this->input->post('telpon');
		$param['harga'] = $this->input->post('harga');
		$param['last_data'] = $this->input->post('last-data');

		if ($method == 'insert:all') {
			$result = $this->sales_model->model_proses_transportir($param);
		}else if($method == 'insert:row'){
			$result = $this->sales_model->model_proses_transportir($param);
		}else if($method == 'update'){
			$result = $this->sales_model->model_update_transportir($param);
		}else if($method == 'hapus'){
			$result = $this->sales_model->model_hapus_transportir($param);
		}else{
			$result = "";
		}

		if ($result){
			$output=array('output'=>'true');	
		}else{
			echo $result;
			$output=array('output'=>'fail');
		}
		echo json_encode($output);
	}

	#end region

	public function setup_produk(){
		$data['detail'] = $this->sales_model->model_master_produk();
		$data['view'] = "sales/setup_produk.php";
		$data['sideMenu'] = "menu/menuSales.php";
	
		$this->load->view('mainmenu',$data);
	}

	public function proses_detail_produk(){

		$method = $this->input->post('method');
		$param['kode'] = $this->input->post('kode_id');
		$param['nama'] = $this->input->post('nama');
		$param['inisial'] = $this->input->post('inisial');
		$param['last_data'] = $this->input->post('last-data');
		$is_empty=false;
		
			if ($method == 'insert:all') {
				if (in_array('', $param['kode']) || in_array('', $param['nama']) || in_array('', $param['inisial'])) {				    
				    $is_empty = true;
				} else {
					$result = $this->sales_model->model_proses_produk($param);
				}
			}else if($method == 'insert:row'){
				if (in_array('', $param['kode']) || in_array('', $param['nama']) || in_array('', $param['inisial'])) {				    
				    $is_empty = true;
				} else {
					$result = $this->sales_model->model_proses_produk($param);
				}
			}else if($method == 'update'){
				$result = $this->sales_model->model_update_produk($param);
			}else if($method == 'hapus'){
				$result = $this->sales_model->model_hapus_produk($param);
			}else{
				$result = "";
			}

			if($is_empty){
				$output=array('output'=>'Data tidak boleh kosong');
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

	public function invoice_dp(){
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
			$data['results'] = $this->sales_model->listInvoice_dp($data,$batas,$start,$filter);
			$data['count'] = $this->sales_model->listInvoice_dp($data,null,null,$filter);
			$jmldata = count($data['count']);

			$data['view'] = "sales/invoice_dp.php";
			$data['sideMenu'] = "menu/menuSales.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function get_list_so_dp(){
		$param['site'] = $this->input->post('kode_pt');
		$result = $this->sales_model->list_so_dp($param);	
		$output=array('data'=>$result);
		echo json_encode($output);
	}

	public function formInvoice_dp(){
		if($this->session->userdata('logged_in','npk')){
			$data['site'] = $this->accounting_model->fetch_site_data();
			$data['view'] = "sales/formInvoice_dp.php";
			$data['sideMenu'] = "menu/menuSales.php";

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function get_last_invoice_dp(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->input->post('kode_pt');
			$tgl = $this->input->post('tgl');
			$this->sales_model->model_last_invoice_dp($site_id,$tgl);
		}else{
			$this->load->view('index');
		}
	}

	public function postInvoice_dp(){
		$method = $this->input->post('method');
		$data['site'] = $this->input->post('kode_pt');
		$data['lokasi'] = $this->input->post('optionLokasi');
		$data['no_so'] = $this->input->post('input-so-id');
		$data['no_inv'] = $this->input->post('no_inv');
		$data['tanggal'] = $this->input->post('tanggal');
		$data['keterangan'] = $this->tool_model->save($this->input->post('keterangan'));
		$data['status_bayar'] = $this->input->post('status_bayar');
		$data['status_ppn'] = $this->input->post('status_ppn');
		$data['uang_muka'] = $this->input->post('total');
		$data['ppn'] = $this->input->post('ppn');
		$data['total_bayar'] = $this->input->post('total_bayar');
		$data['kode_npk1'] = $this->input->post('kode_npk1');
		
		$cek_approval = $this->tool_model->cek_approval($data['no_inv']);

		if($cek_approval){
			if($method == 'insert:all'){
				$result = $this->sales_model->model_proses_inv_dp($data);
			}else if($method == 'update'){
				$result = $this->sales_model->model_update_inv_dp($data);		
			}else if($method == 'delete'){
				$result = $this->sales_model->model_delete_inv_dp($data);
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
	public function edit_inv_dp(){
		$data['kode_pt'] = $this->uri->segment(3);
		$data['no_inv'] = str_replace('_','/',$this->uri->segment(4));

		$inv_dp_heading = $this->sales_model->model_inv_dp_heading($data['kode_pt'],$data['no_inv']);
		foreach ($inv_dp_heading as $row){
			$dt = new DateTime($row->tgl_inv);
			$data['tanggal']      = $dt->format('d/m/Y');
			$data['no_so']        = $row->no_so;
			$data['keterangan']   = $row->keterangan;
			$data['status_bayar'] = $row->status_bayar;
			$data['status_ppn']   = $row->status_ppn;
			$data['total']   	  = $row->uang_muka;
			$data['ppn'] 		  = $row->ppn;
			$data['total_bayar']  = $row->total_bayar;
			$data['h_flag']		  = $row->flag;
			$data['kode_npk1']    = $row->kode_npk1;
			$data['nama_npk1']    = $row->nama_npk1;	
		}
				
		$data['view'] = "sales/formInvoice_dp.php";
		$data['sideMenu'] = "menu/menuSales.php";

		$this->load->view('mainmenu',$data);
	}

	public function cetak_invoice_dp(){
    	$modul = '';
    	if(empty($_POST)){
    		$data['site'] = $this->uri->segment(3);
    		$data['no_inv'] =  str_replace('_','/',$this->uri->segment(4));
    		$modul = 'report#1';
    		$data['is_w'] = $this->input->get('pencarian');
    	}else{
    		$data['site'] = $this->input->post('kode_pt');
    		$data['no_inv'] =  $this->input->post('no_inv');	
    		$modul =  $this->input->post('modul');	
    	}
    	$data['site_fullname'] = $this->accounting_model->getSiteFullName($data['site']);
    	$data['judul'] = '';
    	
    	$data['result'] = $this->laporan_sales_model->model_laporan_inv_dp($data);
    	if ($data['result'] == false ) {
    		$data['judul'] = 'INVOICE';
    		$this->load->library('fpdf');
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else if ($modul=='report#1'){
    		$data['judul'] = 'INVOICE';
			$this->load->library('fpdf');
    		$this->load->view('sales/laporan/cetak_invoice_dp',$data);
    	}else if ($modul=='report#2'){
    		$data['judul'] = 'KWITANSI';
    		$this->load->library('fpdf');
    		$this->load->view('sales/laporan/cetak_kwitansi_dp',$data);	
    	}else{
    		$data['judul'] = 'KWITANSI PPN';
    		$this->load->library('fpdf');
    		$this->load->view('sales/laporan/cetak_kwitansippn_dp',$data);
    	}
    }

    public function get_list_inv_dp_open(){
		$data['kode_pt']=$this->uri->segment(3);
		$data = $this->sales_model->list_inv_dp_for_pp($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_inv_dp_detail(){
		$data['no_inv']  = $this->input->post('no_inv');	
		
		$data = $this->sales_model->get_inv_dp_detail_pp($data);

		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_inv_detail(){
		$data['no_inv']  = $this->input->post('no_inv');	
		
		$data = $this->sales_model->get_inv_detail_pp($data);

		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function pembayaran_transportir(){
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
			$data['results'] = $this->sales_model->listPembayaran_transportir($data,$batas,$start,$filter);
			$data['count'] = $this->sales_model->listPembayaran_transportir($data,null,null,$filter);
			$jmldata = count($data['count']);

			$data['view'] = "sales/pembayaran_transportir.php";
			$data['sideMenu'] = "menu/menuSales.php";
			$data['jmlhalaman']=ceil($jmldata/$batas);

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function form_pembayaran_transportir(){
		if($this->session->userdata('logged_in','npk')){
			$data['site'] = $this->accounting_model->fetch_site_data();
			$data['view'] = "sales/form_pembayaran_transportir.php";
			$data['sideMenu'] = "menu/menuSales.php";

			$this->load->view('mainmenu',$data);
		}else{
			$this->load->view('index');
		}
	}

	public function get_last_pemb_transp(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->input->post('kode_pt');
			$tgl = $this->input->post('tgl');
			$this->sales_model->model_last_pemb_transp($site_id,$tgl);
		}else{
			$this->load->view('index');
		}
	}

	public function get_do_pemb_transp(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);
			$this->sales_model->model_do_pemb_transp($site_id);
		}else{
			$this->load->view('index');
		}
	}

	public function get_k_transp_by_do_kode_pt(){
			$data['kode_pt'] = $this->input->post('kode_pt');
			$data['no_do'] = $this->input->post('no_do');
			$data = $this->sales_model->model_k_transp_by_do_kode_pt($data);
			$output=array('data'=>$data);
			echo json_encode($output);
	}

	public function list_bayar_transp(){
		$data['kode_pt']  = $this->input->post('kode_pt');
		$data['no_do']  = $this->input->post('no_do');
		$data['k_transp']  = $this->input->post('k_transp');	
		$data = $this->sales_model->model_list_bayar_transp($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}

    public function proses_detail_byr_transportir(){
    	$method = $this->input->post('method');
		$data['site'] = $this->input->post('kode_pt');
		$data['tgl_trans'] = $this->input->post('tgl_trans');
		$data['status_ppn'] = $this->input->post('optionPpn');
		$data['status_npwp'] = $this->input->post('optionNpwp');
		$data['no_trans'] = $this->input->post('no_trans');
		$data['ket'] = $this->tool_model->save($this->input->post('keterangan_heading'));
		$data['no_do'] = $this->input->post('no_do');
		$data['k_transp'] = $this->input->post('k_transp');
		$data['n_transp'] = $this->input->post('nama_transp');

		$data['total'] = $this->tool_model->getAmount($this->input->post('total'));
		$data['tot_ppn'] = $this->tool_model->getAmount($this->input->post('tot_ppn'));
		$data['tot_plus_ppn'] = $this->tool_model->getAmount($this->input->post('tot_plus_ppn'));
		$data['tot_pph'] = $this->tool_model->getAmount($this->input->post('tot_pph'));
		$data['tokes'] = $this->tool_model->getAmount($this->input->post('tokes'));

		$data['last_data'] = $this->input->post('kode_hiddena');
		$data['d_no_sj'] = $this->input->post('d_no_sj');
		$data['plat_no'] = $this->input->post('plat_no');
		$data['berat'] = $this->input->post('berat');
		$data['harga'] = $this->input->post('harga');

		$data['kode_npk1'] = $this->input->post('kode_npk1');
		$data['kode_npk2'] = $this->input->post('kode_npk2');
		$data['kode_npk3'] = $this->input->post('kode_npk3');
		$data['kode_npk4'] = $this->input->post('kode_npk4');

		$status='';
		$cek_approval = $this->tool_model->cek_approval($data['no_so']);
		// if($data['jenis_pengiriman'] == 'Franco' && $data['chk_buyer'] == '1' && $data['transport1'] <= 0) {
		// 	$output=array('output'=>'Data Transportir1 Harus Diisi');
		// } else if ($data['jenis_pengiriman'] == 'Franco' && $data['chk_buyer'] == '2' && $data['transport2'] <= 0) {	
		// 	$output=array('output'=>'Data Transportir2 Harus Diisi');
		// } else if ($data['jenis_pengiriman'] == 'Franco' && $data['chk_buyer'] == '3' && $data['transport3'] <= 0) {
		// 	$output=array('output'=>'Data Transportir3 Harus Diisi');
		// } else {
		if($cek_approval){
			if($method == 'insert:all'){
				$result = $this->sales_model->model_proses_pemb_transp($data,$status);
			}else if($method == 'update'){
				$result = $this->sales_model->model_update_pemb_transp($data);		
			}else if($method == 'hapus'){
				$result = $this->sales_model->model_hapus_pemb_transp($data,$status);
			}else if($method == 'delete'){
				$result = $this->sales_model->model_delete_pemb_transp($data,$status);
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
		//}
		echo json_encode($output);
	}

	public function edit_byr_transportir(){
		$data['kode_pt'] = $this->uri->segment(3);
		$data['no_trans'] = str_replace('_','/',$this->uri->segment(4));
		$data['site_id'] = $data['kode_pt'];
		$data['site'] = $this->accounting_model->getSiteFullName($data['site_id']);
		$site_fullname = $this->accounting_model->model_list_accounting_pt_name($data);
		$data['site_fullname'] = "";
		foreach ($site_fullname as $fullname_site){
			$data['site_fullname'] = $fullname_site->nama_pt;
		}
		$data_heading = $this->sales_model->model_byr_transp_heading($data['kode_pt'],$data['no_trans']);
		foreach ($data_heading as $heading){
			$dt = new DateTime($heading->tgl_trans);
			$data['tgl_trans'] = $dt->format('d/m/Y');
			$data['keterangan'] = $heading->keterangan;
			$data['no_do'] = $heading->no_do;
			$data['k_transp'] = $heading->k_transp;
			$data['nama_transp'] = $heading->n_transp;
			$data['h_flag'] = $heading->flag;
			$data['kode_npk1'] = $heading->kode_npk1;
			$data['kode_npk2'] = $heading->kode_npk2;
			$data['kode_npk3'] = $heading->kode_npk3;
			$data['kode_npk4'] = $heading->kode_npk4;

			$data['status_ppn'] = $heading->status_ppn;
			$data['status_npwp'] = $heading->status_npwp;

			$data['total']        = $heading->total;
			$data['tot_ppn']      = $heading->ppn;
			$data['tot_plus_ppn'] = $heading->tot_plus_ppn;
			$data['tot_pph']      = $heading->tot_pph;
			$data['tokes']        = $heading->tokes;


			$data['nama_npk1'] = $heading->nama_npk1;
			$data['nama_npk2'] = $heading->nama_npk2;
			$data['nama_npk3'] = $heading->nama_npk3;
			$data['nama_npk4'] = $heading->nama_npk4;
		}
		$data['countDetail']=0;
		$data['detail'] = $this->sales_model->model_byr_transp_detail($data['kode_pt'],$data['no_trans']);
		if ($data['detail']){
			$data['countDetail'] =count($data['detail'] );	
		}
		
		$data['view'] = "sales/form_pembayaran_transportir.php";
		$data['sideMenu'] = "menu/menuSales.php";

		$this->load->view('mainmenu',$data);
	}

	public function cetak_byr_transportir(){
    	$modul = '';
    	if(empty($_POST)){
    		$data['site'] = $this->uri->segment(3);
    		$data['no_trans'] =  str_replace('_','/',$this->uri->segment(4));
    		$data['is_w'] = $this->input->get('pencarian');
    	}else{
    		$data['site'] = $this->input->post('kode_pt');
    		$data['no_trans'] =  $this->input->post('no_trans');	
    		$data['tipe'] = $this->input->post('tipe');
    		$data['export'] = $this->input->post('export');
    	}

    	    	
    	$data['site_fullname'] = $this->accounting_model->getSiteFullName($data['site']);
    	$data['judul'] = '';
    	$data['result'] = $this->laporan_sales_model->model_laporan_pemb_transp($data);

    	if ($data['result'] == false ) {
    		$this->load->library('fpdf');
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->library('fpdf');
    		if($data['tipe'] == '1') {
    			$data['judul'] = 'Rekap Pembayaran Transportir';
    			$this->load->view('sales/laporan/report_pemb_transportir1',$data);
    		} else if($data['tipe'] == '2') {
    			$data['judul'] = 'Detail Pembayaran Transportir';
    			$this->load->view('sales/laporan/report_pemb_transportir2',$data);
    		} else {
    			$data['judul'] = 'Transaksi Pembayaran Transportir';
    			$this->load->view('sales/laporan/report_pemb_transportir',$data);
    		}
    	}
    }

    public function report_pemb_transp(){
		$data['view'] = "sales/report_pemb_transp.php";
		$data['sideMenu'] = "menu/menuSales.php";

		$this->load->view('mainmenu',$data);
	}

	public function get_list_p_transp(){
		if($this->session->userdata('logged_in','npk')){
			$site_id = $this->uri->segment(3);
			$this->sales_model->model_list_p_transp($site_id);
		}else{
			$this->load->view('index');
		}
	}

	public function get_pemb_transp_open(){
		$data['kode_pt']=$this->uri->segment(3);
		$data = $this->sales_model->model_pemb_tranp_pp($data);

		$output=array('data'=>$data);
		echo json_encode($output);
	}

	public function get_pemb_transp_detail(){
		$data['no_transaksi']  = $this->input->post('no_transaksi');

		$data = $this->sales_model->model_pemb_tranp_detail_pp($data);

		$output=array('data'=>$data);
		echo json_encode($output);
	}

}
