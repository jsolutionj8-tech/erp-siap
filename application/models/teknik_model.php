 <?php

 Class Teknik_model extends CI_Model {
 	/*pragma mark setup preventif teknik*/
 	public function model_setup_preventif_detail($data){
 	    $kode_pt = $data['kode_pt'];
 	    $kode_group = $data['kode_group'];
 	    $where = "";
 	    if ($kode_group != '') {
 	    	$where  = " AND a.kode_maintenance like '".$kode_group."%'";
 	    }

 	    $query = $this->db->query("SELECT a.kode_maintenance as kode_prev,
 	    						a.nama_maintenance as nama_prev,
 	    						b.nama_pt
 	    						FROM pabrik.setup_maintenance a
 	    						LEFT JOIN accounting.tperusahaan b ON a.kode_pt = b.kode_pt
 	    						WHERE a.kode_pt = '".$kode_pt."'
 	    						AND a.bagian = '2'"
 	    						.$where.
 	    						" ORDER BY a.kode_maintenance");

 	    return $query->result();
 	}

 	public function model_proses_setup_preventif_detail($param){
 		$this->db->trans_start();
 		$kode_pt = $param['kode_pt'];

 		$query1 = $this->db->query("DELETE FROM pabrik.setup_maintenance 
 	                              WHERE kode_pt = ?",
 	                              array($param['kode_pt']));

 		for($i = 0; $i<count($param['kode']) ; $i++){
 		    $query2 = $this->db->query("INSERT INTO pabrik.setup_maintenance 
 	                                  VALUES (?,?,?,?,?)",
 	                                  array($param['kode_pt'],
 	                                  $param['kode'][$i],
 	                                  '2',
 	                                  $param['nama'][$i],
 	                                  '-'));

 			$container = $param['kode'][$i];
 			$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
 			'insert : setup preventif pabrik | '.
 			'data : '.$container;
 			$this->master->log($string);
 		}

 		$this->db->trans_complete();
 		if ($this->db->trans_status() === FALSE) {
 		  return false;
 		}else{
 		  return true;
 		} 
 	}

 	public function model_hapus_setup_preventif_detail($param,$status){
 		$this->db->trans_start();

 		$kode_pt = $param['kode_pt'];
 		for($i = 0; $i<count($param['kode']) ; $i++){
 			$query1 = $this->db->query("DELETE FROM pabrik.setup_maintenance 
 		                            WHERE kode_pt = ?
 		                            AND kode_maintenance = ?
 		                            AND bagian = ?",
 		                            array($param['kode_pt'],
 		                            $param['kode'][$i],
 		                            '2'));

 			$container = date($param['kode'][$i]);
 			$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
 			'hapus : setup preventif pabrik | '.
 			'data : '.$container;
 			$this->master->log($string);
 		}
		
 		$this->db->trans_complete();
 		if ($this->db->trans_status() === FALSE) {
 		  return false;
 		}else{
 		  return true;
 		} 
 	}

 	public function model_delete_setup_preventif_detail($param,$status){
 		$this->db->trans_start();
 		$kode_pt = $param['kode_pt'];

 		$query1 = $this->db->query("DELETE FROM pabrik.setup_maintenance 
 	                              WHERE kode_pt = ?
 	                              AND bagian = '2'",
 	                              array($param['kode_pt']));

 		$container = $param['kode_pt'];
 		$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
 		'delete : setup preventif pabrik | '.
 		'data : '.$container;
 		$this->master->log($string);

 		$this->db->trans_complete();
 		if ($this->db->trans_status() === FALSE) {
 		  return false;
 		}else{
 		  return true;
 		} 
 	}


 	/*pragma mark setup kategori teknik*/
 	public function record_count_kategori_teknik($filter) {
 		$where = "";
 		if ($filter['search'] != ""){
 			$where .= " AND upper(kode_pt) like '%".$filter['search'] ."%'";
 			$where .= " OR upper(kode_kategori) like'%".$filter['search'] ."%'";                
 		}

 		$query =  $this->db->query("SELECT * 
 							      FROM pabrik.setup_kategory_heading
 							      WHERE bagian = '2' ".$where);
 		return $query->num_rows();
 	}

 	public function fetch_data_kategori_teknik($limit, $offset, $filter) {
 		$where = "";
 		if ($filter['search'] != ""){
 			$where .= " AND upper(kode_pt) like '%".$filter['search'] ."%'";
 			$where .= " OR upper(kode_kategori) like'%".$filter['search'] ."%'";                
 		}

 		$query =  $this->db->query("SELECT *
 						          FROM pabrik.setup_kategory_heading
 						          WHERE bagian = '2' ".$where.
 						          "ORDER BY kode_kategori  limit ".$limit." offset ".$offset);

 		return $query->result() ;
 	}

 	public function model_setup_kategori_teknik_heading($data){
 	    $kode_pt = $data['kode_pt'];
 	    $kode_kategori = $data['kode_kategori'];
 	    $where = "";
 	    if ($kode_kategori != '*') {
 	    	$where = " AND upper(a.kode_kategori) = '".strtoupper($kode_kategori)."'";
 	    }
 	    $query = $this->db->query("SELECT a.kode_kategori, a.keterangan, b.nama_pt as nama_pt
 	    						FROM pabrik.setup_kategory_heading a
  	    						LEFT JOIN accounting.tperusahaan b ON a.kode_pt = b.kode_pt
 	    						WHERE a.kode_pt = '".$kode_pt."' 
 	    						AND a.bagian ='2' ".$where);

 	    return $query->result();
 	}

 	public function model_setup_kategori_teknik_detail($data){
 	    $kode_pt = $data['kode_pt'];
 	    $kode_kategori = $data['kode_kategori'];
 	    $where = "";
 	    if ($kode_kategori != '*') {
 	    	$where = " AND upper(a.kode_kategori) = '".strtoupper($kode_kategori)."'";
 	    }
 	    $query = $this->db->query("SELECT a.*,b.nama_maintenance
 	    						FROM pabrik.setup_kategory_detail a
 	    						LEFT JOIN pabrik.setup_maintenance b ON a.kode_pt = b.kode_pt AND a.kode_maintenance = b.kode_maintenance
 	    						WHERE a.kode_pt = '".$kode_pt."' 
 	    						AND a.bagian = '2' ".$where);

 	    return $query->result();
 	}

 	public function model_setup_pekerjaan(){
 	    $query = $this->db->query("SELECT kode_kerja as kode_prev, keterangan as nama_prev
 	    						FROM pabrik.setup_pekerja
 	    						WHERE bagian = '2'
 	    						ORDER BY kode_kerja");

 	    return $query->result();
 	}

 	public function model_proses_setup_kategori_teknik($param){
 		$this->db->trans_start();
 		$kode_pt = $param['kode_pt'];
 		$kode_kategori = $param['kode_kategori'];

 		$query1 = $this->db->query("DELETE FROM pabrik.setup_kategory_heading 
 	                              WHERE kode_pt = ?
 	                              AND kode_kategori = ?
 	                              AND bagian = '2'",
 	                              array($param['kode_pt'],
 	                              $param['kode_kategori']));

 		$query2 = $this->db->query("INSERT INTO pabrik.setup_kategory_heading 
 	                                  VALUES (?,?,?,?,?)",
 	                                  array($param['kode_pt'],
 	                                  $param['kode_kategori'],
 	                                  '2',
 	                                  $param['nama_kategori'],
 	                                  '-'));

 		$query3 = $this->db->query("DELETE FROM pabrik.setup_kategory_detail 
 	                              WHERE kode_pt = ?
 	                              AND kode_kategori = ?
 	                              AND bagian = '2'",
 	                              array($param['kode_pt'],
 	                              $param['kode_kategori']));

 		for($i = 0; $i<count($param['kode']) ; $i++){
 		    $query4 = $this->db->query("INSERT INTO pabrik.setup_kategory_detail 
 	                                  VALUES (?,?,?,?,?,?,?,?,?)",
 	                                  array($param['kode_pt'],
 	                                  $param['kode_kategori'],
 	                                  $param['kode'][$i],
 	                                  '2',
 	                                  '-',
 	                                  $param['kode_id'][$i],
 	                                  $param['hari'][$i],
 	                                  $param['hour'][$i],
 	                                  $param['man'][$i]));

 			$container = $param['kode'][$i];
 			$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
 			'insert : setup kategori pabrik | '.
 			'data : '.$container;
 			$this->master->log($string);
 		}

 		$this->db->trans_complete();
 		if ($this->db->trans_status() === FALSE) {
 		  return false;
 		}else{
 		  return true;
 		} 
 	}

 	public function model_hapus_setup_kategori_teknik($param,$status){
 		$this->db->trans_start();

 		$kode_pt = $param['kode_pt'];
 		for($i = 0; $i<count($param['kode']) ; $i++){
 			$query1 = $this->db->query("DELETE FROM pabrik.setup_kategory_detail 
 		                            WHERE kode_pt = ?
 		                            AND kode_kategori = ?
 		                            AND kode_maintenance = ?
 		                            AND bagian = ?",
 		                            array($param['kode_pt'],
 		                            $param['kode_kategori'],
 		                            $param['kode'][$i],
 		                            '2'));

 			$container = $param['kode'][$i];
 			$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
 			'hapus : setup kategori pabrik | '.
 			'data : '.$container;
 			$this->master->log($string);
 		}
		
 		$this->db->trans_complete();
 		if ($this->db->trans_status() === FALSE) {
 		  return false;
 		}else{
 		  return true;
 		} 
 	}

 	public function model_delete_setup_kategori_teknik($param,$status){
 		$this->db->trans_start();
 		$kode_pt = $param['kode_pt'];

 		$query1 = $this->db->query("DELETE FROM pabrik.setup_kategory_heading 
 	                              WHERE kode_pt = ?
 	                              AND kode_kategori = ?
 	                              AND bagian = '2'",
 	                              array($param['kode_pt'],
 	                              $param['kode_kategori']));

 		$query2 = $this->db->query("DELETE FROM pabrik.setup_kategory_detail 
 	                              WHERE kode_pt = ?
 	                              AND kode_kategori = ?
 	                              AND bagian = '2'",
 	                              array($param['kode_pt'],
 	                              $param['kode_kategori']));

 		$container = $param['kode_pt'];
 		$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
 		'delete : setup preventif pabrik | '.
 		'data : '.$container;
 		$this->master->log($string);

 		$this->db->trans_complete();
 		if ($this->db->trans_status() === FALSE) {
 		  return false;
 		}else{
 		  return true;
 		} 
 	}

 	/*pragma mark adit was here*/
 	public function list_setup_mesin_teknik($data,$limit ='', $offset ='',$filter = 'and') {
 		$where = "";
         $limitOffset = "";
        
         if(isset($data['search']) && $data['search'] != ''){
 	        $where .= " and (upper(a.no_asset) like'%".$data['search'] ."%')";  
 	    }
         if (isset($data['kode_pt']) && $data['kode_pt'] != ""){
             $where .= " and upper(a.kode_pt) = '".$data['kode_pt'] ."' "; 
         }

         if (isset($data['no_asset']) && $data['no_asset'] != ""){
             $where .= " and upper(a.no_asset) = '".$data['no_asset'] ."' "; 
         }

         if (($limit !='') || ($offset != '')){
            $limitOffset .="limit ".$limit." offset ".$offset;
         }

 		$query =  $this->db->query("SELECT a.*,to_char(a.tgl_status,'DD/MM/YYYY') as tanggal ,b.keterangan as nama_kategori,d.nama_barang
 									,c.nama_pt from pabrik.setup_mesin_heading a
 									left join pabrik.setup_kategory_heading b on a.kode_kategori=b.kode_kategori  and a.kode_pt=b.kode_pt and a.bagian=b.bagian
 									left join accounting.tperusahaan c on a.kode_pt=c.kode_pt 
 									left join inventory.master_barang_asset d on a.no_asset=d.kode_barcode and a.kode_pt=d.kode_pt and a.bagian =d.dept where a.bagian='2' ".$where." 
 									".$limitOffset);

 		return $query->result() ;
 	}



 	/*pragma mark setup lokasi_jenis*/
 	public function model_setup_lokasi_jenis($data){
 	    $kode_pt = $data['kode_pt'];
 	    $komoditi = strtoupper($data['kode_komoditi']);
 	    $bagian = $data['status'];

 	    $where = "";
 	    if ($komoditi != '*') {
 	    	$where .= " AND komoditi = '".$komoditi."'";
 	    }

 	    if ($bagian == '1') {
 	    	$where .= " AND bagian = '4'";
 	    }else{
 	    	$where .= " AND bagian = 'TEK'";
 	    }

 	    $query = $this->db->query("SELECT a.kode_lokasi as kode_prev,
 	    							a.nama_lokasi as nama_prev,
 	    							b.nama_pt,
 	    							a.komoditi,
 	    							(CASE 
                                       	WHEN a.komoditi = 'C' THEN 'COKLAT' 
                                       	WHEN a.komoditi = 'K' THEN 'KAKAO'
                                       	WHEN a.komoditi = 'S' THEN 'SAWIT'
                                       	ELSE 'TEH'
                                     END) AS nama_komoditi
 	    							FROM pabrik.setup_lokasi a
 	    							LEFT JOIN accounting.tperusahaan b ON a.kode_pt = b.kode_pt
 	    							WHERE a.kode_pt = '".$kode_pt."'
 	    							AND a.bagian = '2'"
 	    							.$where.
 	    							" ORDER BY a.kode_lokasi");
	    
 	    return $query->result();
 	}

 	public function model_proses_setup_lokasi_jenis($param){
 		$this->db->trans_start();

 		$kode_pt = $param['kode_pt'];
 	    $komoditi = strtoupper($param['kode_komoditi']);
 	    $bagian = $param['status'];

 		$query1 = $this->db->query("DELETE FROM pabrik.setup_lokasi 
 		                              WHERE kode_pt = ? 
 		                              AND komoditi = ?
 		                              AND bagian = ?",
 		                              array($param['kode_pt'],
 		                              $param['kode_komoditi'],
 		                              '2'));

 		for($i = 0; $i<count($param['kode']) ; $i++){
 		    $query2 = $this->db->query("INSERT INTO pabrik.setup_lokasi 
 		                                  VALUES (?,?,?,?,?,?)",
 		                                  array($param['kode_pt'],
 		                                  $param['kode'][$i],
 		                                  $param['kode_komoditi'],
 		                                  '2',
 		                                  $param['nama'][$i],
 		                                  '-'));

 			$container = $param['kode'][$i];
 			$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
 			'insert : setup lokasi pabrik | '.
 			'data : '.$container;
 			$this->master->log($string);
 		}

 		$this->db->trans_complete();
 		if ($this->db->trans_status() === FALSE) {
 		  return false;
 		}else{
 		  return true;
 		} 
 	}

 	public function model_hapus_setup_lokasi_jenis($param,$status){
 		$this->db->trans_start();

 		$kode_pt = $param['kode_pt'];
 		$komoditi = strtoupper($param['kode_komoditi']);
 	    $bagian = $param['status'];

 		for($i = 0; $i<count($param['kode']) ; $i++){
 			$query1 = $this->db->query("DELETE FROM pabrik.setup_lokasi 
 		                            WHERE kode_pt = ?
 		                            AND kode_lokasi = ?
 		                            AND komoditi = ?
 		                            AND bagian = ?",
 		                            array($param['kode_pt'],
 		                            $param['kode'][$i],
 		                            $param['kode_komoditi'],
 		                            '2'));

 			$container = date($param['kode'][$i]);
 			$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
 			'hapus : setup lokasi pabrik | '.
 			'data : '.$container;
 			$this->master->log($string);
 		}
		
 		$this->db->trans_complete();
 		if ($this->db->trans_status() === FALSE) {
 		  return false;
 		}else{
 		  return true;
 		} 
 	}

 	public function model_delete_setup_lokasi_jenis($param,$status){
 		$this->db->trans_start();

 		$kode_pt = $param['kode_pt'];
 	    $komoditi = strtoupper($param['kode_komoditi']);
 	    $bagian = $param['status'];

 		$query1 = $this->db->query("DELETE FROM pabrik.setup_lokasi 
 	                              WHERE kode_pt = ? 
 	                              AND komoditi = ?
 	                              AND bagian = ?",
 	                              array($param['kode_pt'],
 	                              $param['kode_komoditi'],
 	                             '2'));

 		$container = $param['kode_pt'].'-'.$param['kode_komoditi'];
 		$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
 		'delete : setup lokasi pabrik | '.
 		'data : '.$container;
 		$this->master->log($string);

 		$this->db->trans_complete();
 		if ($this->db->trans_status() === FALSE) {
 		  return false;
 		}else{
 		  return true;
 		} 
 	}


 	/*pragma mark setup mekanik*/
 	public function model_mekanik_detail($data){
 	    $kode_pt = $data['kode_pt'];
 	    $query = $this->db->query("SELECT a.npk as kode_prev, 
 	    						a.nama as nama_prev,
 	    						b.nama_pt
 	    						FROM pabrik.master_mekanik a
 	    						LEFT JOIN accounting.tperusahaan b ON a.kode_pt = b.kode_pt
 	    						WHERE a.kode_pt = '".$kode_pt."'
 	    						AND a.bagian = '2'");

 	    return $query->result();
 	}

 	public function model_proses_setup_mekanik($param){
 		$this->db->trans_start();

 		$kode_pt = $param['kode_pt'];

 		$query1 = $this->db->query("DELETE FROM pabrik.master_mekanik 
 		                            WHERE kode_pt = ?
 		                            AND bagian = '2'",
 		                            array($param['kode_pt']));

 		for($i = 0; $i<count($param['kode']) ; $i++){
 		    $query2 = $this->db->query("INSERT INTO pabrik.master_mekanik 
 		                                  VALUES (?,?,?,?,?)",
 		                                  array($param['kode'][$i],
 		                                  $param['nama'][$i],
 		                                  '-',
 		                                  $param['kode_pt'],
 		                                  '2'));

 			$container = $param['kode'][$i];
 			$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
 			'insert : setup mekanik | '.
 			'data : '.$container;
 			$this->master->log($string);
 		}

 		$this->db->trans_complete();
 		if ($this->db->trans_status() === FALSE) {
 		  return false;
 		}else{
 		  return true;
 		} 
 	}

 	public function model_hapus_setup_mekanik($param,$status){
 		$this->db->trans_start();

 		$kode_pt = $param['kode_pt'];
 		for($i = 0; $i<count($param['kode']) ; $i++){
 			$query1 = $this->db->query("DELETE FROM pabrik.master_mekanik 
 		                            WHERE kode_pt = ?
 		                            AND npk = ?
 		                            AND bagian = '2'",
 		                            array($param['kode_pt'],
 		                            date($param['kode'][$i])));

 			$container = date($param['kode'][$i]);
 			$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
 			'hapus : setup mekanik | '.
 			'data : '.$container;
 			$this->master->log($string);
 		}
		
 		$this->db->trans_complete();
 		if ($this->db->trans_status() === FALSE) {
 		  return false;
 		}else{
 		  return true;
 		} 
 	}

 	public function model_delete_setup_mekanik($param,$status){
 		$this->db->trans_start();

 		$kode_pt = $param['kode_pt'];
 		$query1 = $this->db->query("DELETE FROM pabrik.master_mekanik 
 		                            WHERE kode_pt = ?
 		                            AND bagian = '2'",
 		                            array($param['kode_pt']));

 		$container = $param['kode_pt'];
 		$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
 		'delete : setup mekanik | '.
 		'data : '.$container;
 		$this->master->log($string);

 		$this->db->trans_complete();
 		if ($this->db->trans_status() === FALSE) {
 		  return false;
 		}else{
 		  return true;
 		} 
 	}


 	/*pragma mark setup libur*/
 	public function model_libur_detail($data){
 	    $kode_pt = $data['kode_pt'];
 	    $bulan = $data['bulan'];
 	    $tahun = $data['tahun'];
 	    $first_date = $tahun.'-'.str_pad($data['bulan'],'2','0',STR_PAD_LEFT).'-01';
 	    $end_date = $tahun.'-'.str_pad($data['bulan'],'2','0').'-'.cal_days_in_month(CAL_GREGORIAN, str_pad($data['bulan'],'2','0'), $tahun);

 	    $query = $this->db->query("SELECT to_char(a.tgl_libur,'DD/MM/YYYY') as kode_prev,
 	    						a.keterangan as nama_prev,
 	    						b.nama_pt
 	    						FROM pabrik.setup_hari_libur a
 	    						LEFT JOIN accounting.tperusahaan b ON a.kode_pt = b.kode_pt
 	    						WHERE a.kode_pt = '".$kode_pt."'
 	    						AND a.bagian = '2'
 	    						AND date(a.tgl_libur) between '".$first_date."' AND '".$end_date."'");

 	    return $query->result();
 	}

 	public function model_proses_setup_libur($param){
 		$this->db->trans_start();

 		$kode_pt = $param['kode_pt'];
 		$bulan = $param['bulan'];
 	    $tahun = $param['tahun'];
 	    $first_date = $tahun.'-'.str_pad($bulan,'2','0',STR_PAD_LEFT).'-01';
 	    $end_date = $tahun.'-'.str_pad($bulan,'2','0').'-'.cal_days_in_month(CAL_GREGORIAN, str_pad($bulan,'2','0'), $tahun);


 	    $query1 = $this->db->query("DELETE FROM pabrik.setup_hari_libur 
 		                            WHERE kode_pt = ?
 		                            AND bagian = '2'
 		                            AND date(tgl_libur) between ?  and ?",
 		                            array($param['kode_pt'],
 		                            $first_date,
 		                            $end_date));

 		for($i = 0; $i<count($param['kode']) ; $i++){
 		    $query2 = $this->db->query("INSERT INTO pabrik.setup_hari_libur 
 		                                  VALUES (?,?,?,?)",
 		                                  array($param['kode_pt'],
 		                                  date($param['kode'][$i]),
 		                                  $param['nama'][$i],
 		                                  '2'));

 			$container = $param['kode'][$i];
 			$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
 			'insert : setup hari libur | '.
 			'data : '.$container;
 			$this->master->log($string);
 		}

 		$this->db->trans_complete();
 		if ($this->db->trans_status() === FALSE) {
 		  return false;
 		}else{
 		  return true;
 		} 
 	}

 	public function model_hapus_setup_libur($param,$status){
 		$this->db->trans_start();

 		$kode_pt = $param['kode_pt'];
 		for($i = 0; $i<count($param['kode']) ; $i++){
 			$query1 = $this->db->query("DELETE FROM pabrik.setup_hari_libur 
 		                            WHERE kode_pt = ?
 		                            AND bagian = '2'
 		                            AND date(tgl_libur) = ?",
 		                            array($param['kode_pt'],
 		                            date($param['kode'][$i])));

 			$container = date($param['kode'][$i]);
 			$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
 			'hapus : setup hari libur | '.
 			'data : '.$container;
 			$this->master->log($string);
 		}
		
 		$this->db->trans_complete();
 		if ($this->db->trans_status() === FALSE) {
 		  return false;
 		}else{
 		  return true;
 		} 
 	}

 	public function model_delete_setup_libur($param,$status){
 		$this->db->trans_start();

 		$kode_pt = $param['kode_pt'];
 		$query1 = $this->db->query("DELETE FROM pabrik.setup_hari_libur 
 		                            WHERE kode_pt = ?
 		                            AND bagian = '2'",
 		                            array($param['kode_pt']));

 		$container = $param['kode_pt'];
 		$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
 		'delete : setup hari libur | '.
 		'data : '.$container;
 		$this->master->log($string);

 		$this->db->trans_complete();
 		if ($this->db->trans_status() === FALSE) {
 		  return false;
 		}else{
 		  return true;
 		} 
 	}


 	/*pragma mark setup timbangan*/
 	public function model_pic_timbang_detail($data){
 	    $kode_pt = $data['kode_pt'];
 	    $query = $this->db->query("SELECT a.id as kode_prev, 
 	    						a.nama as nama_prev,
 	    						b.nama_pt 
 	    						FROM pabrik.master_id_timbangan a
 	    						LEFT JOIN accounting.tperusahaan b ON a.kode_pt = b.kode_pt
 	    						WHERE a.kode_pt = '".$kode_pt."'
 	    						AND a.bagian = '2'");

 	    return $query->result();
 	}

 	public function model_proses_setup_pic_timbang($param){
 		$this->db->trans_start();

 		$kode_pt = $param['kode_pt'];
 		$query1 = $this->db->query("DELETE FROM pabrik.master_id_timbangan 
 			                            WHERE kode_pt = ?
 			                            AND bagian = '2'",
 			                            array($param['kode_pt']));

 		for($i = 0; $i<count($param['kode']) ; $i++){
 		    $query2 = $this->db->query("INSERT INTO pabrik.master_id_timbangan 
 		                                  VALUES (?,?,?,?)",
 		                                  array($param['kode_pt'],
 		                                  $param['kode'][$i],
 		                                  $param['nama'][$i],
 		                                  '2'));

 			$container = $param['kode'][$i];
 			$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
 			'insert : setup timbangan | '.
 			'data : '.$container;
 			$this->master->log($string);
 		}

 		$this->db->trans_complete();
 		if ($this->db->trans_status() === FALSE) {
 		  return false;
 		}else{
 		  return true;
 		} 
 	}

 	public function model_hapus_setup_pic_timbang($param,$status){
 		$this->db->trans_start();

 		$kode_pt = $param['kode_pt'];
 		for($i = 0; $i<count($param['kode']) ; $i++){
 			$query1 = $this->db->query("DELETE FROM pabrik.master_id_timbangan 
 		                            WHERE kode_pt = ?
 		                            AND id = ?
 		                            AND bagian = '2'",
 		                            array($param['kode_pt'],
 		                            date($param['kode'][$i])));

 			$container = date($param['kode'][$i]);
 			$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
 			'hapus : setup timbangan | '.
 			'data : '.$container;
 			$this->master->log($string);
 		}
		
 		$this->db->trans_complete();
 		if ($this->db->trans_status() === FALSE) {
 		  return false;
 		}else{
 		  return true;
 		} 
 	}

 	public function model_delete_setup_pic_timbang($param,$status){
 		$this->db->trans_start();

 		$kode_pt = $param['kode_pt'];
 		$query1 = $this->db->query("DELETE FROM pabrik.master_id_timbangan 
 		                            WHERE kode_pt = ?
 		                            AND bagian = '2'",
 		                            array($param['kode_pt']));

 		$container = $param['kode_pt'];
 		$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
 		'delete : setup timbangan | '.
 		'data : '.$container;
 		$this->master->log($string);

 		$this->db->trans_complete();
 		if ($this->db->trans_status() === FALSE) {
 		  return false;
 		}else{
 		  return true;
 		} 
 	}

 	/*pragma mark trans prev pabrik */
 	public function model_trans_prev_schedule_mesin($data){
 	    $kode_pt = $data['kode_pt'];
 	    $first_date = $data['first_date'];
 	    $end_date = $data['end_date'];

 	    $query = $this->db->query("SELECT a.*,
 	    							to_char(a.tanggal_plan,'DD/MM/YYYY') as tanggal_plan,
 	    							to_char(a.tanggal_real,'DD/MM/YYYY') as tanggal_real,
 	    							a.time as time,
 	    							b.nama_maintenance,
 	    							c.nama_barang as nama_asset,
 	    							d.keterangan as nama_prioritas
 	    							FROM pabrik.setup_plan_maintenance a
 	    							LEFT JOIN pabrik.setup_maintenance b ON a.kode_pt = b.kode_pt AND a.kode_maintenance = b.kode_maintenance
 	    							LEFT JOIN inventory.master_barang_asset c ON a.kode_pt = c.kode_pt AND a.no_asset = c.kode_barcode
 	    							LEFT JOIN pabrik.setup_prioritas d ON a.kode_prioritas = d.kode_prioritas 
 	    							WHERE a.kode_pt = '".$kode_pt."'
 	    							AND a.bagian = '2'
 	    							AND date(a.tanggal_plan) between '".$first_date."' AND '".$end_date."'
 	    							ORDER BY a.tanggal_plan,a.no_asset");

 	    return $query->result();
 	}

 	public function model_rept_trans_prev_schedule_mesin($data){
 	    $kode_pt = $data['kode_pt'];
 	    $first_date = $data['first_date'];
 	    $end_date = $data['end_date'];

 	    $query = $this->db->query("SELECT a.*,
 	    							to_char(a.tanggal_plan,'DD/MM/YYYY') as tanggal_plan,
 	    							to_char(a.tanggal_real,'DD/MM/YYYY') as tanggal_real,
 	    							a.time as time,
 	    							b.nama_maintenance,
 	    							c.nama_barang as nama_asset,
 	    							d.PERIODE, 
 									d.TIME AS PTIME, 
 									d.MAN AS PMAN, 
 									d.kode_kerja,
 									e.nama_pt,
 									a.kode_prioritas,
 									f.keterangan as nama_prioritas,
 									d.kode_kerja
 	    							FROM pabrik.setup_plan_maintenance a
 	    							LEFT JOIN pabrik.setup_maintenance b ON a.kode_pt = b.kode_pt AND a.kode_maintenance = b.kode_maintenance
 	    							LEFT JOIN inventory.master_barang_asset c ON a.kode_pt = c.kode_pt AND a.no_asset = c.kode_barcode
 	    							LEFT JOIN pabrik.setup_mesin_detail d ON a.kode_pt = d.kode_pt AND a.kode_maintenance = d.kode_maintenance AND a.no_asset = d.no_asset
 	    							LEFT JOIN accounting.tperusahaan e ON a.kode_pt = e.kode_pt
 	    							LEFT JOIN pabrik.setup_prioritas f ON a.kode_prioritas = f.kode_prioritas 
 	    							WHERE a.kode_pt = '".$kode_pt."'
 	    							AND a.bagian = '2'
 	    							AND date(a.tanggal_plan) between '".$first_date."' AND '".$end_date."'
 	    							ORDER BY a.tanggal_plan,a.no_asset");

 	    return $query->result();
 	}




 	public function model_list_mh($data){
 	    $kode_pt = $data['kode_pt'];

 	    $query = $this->db->query("SELECT *
 	    							FROM pabrik.setup_repair_field 
 	    							WHERE kode_pt = '".$kode_pt."'
 	    							AND bagian = '2'
 	    							ORDER BY kode_field");

 	    return $query->result();
 	}

 	public function model_transaksi_perbaik_alat($data){
 	    $kode_pt = $data['kode_pt'];
 	    $kode_skb = $data['kode_skb'];
 	    $kode_asset = $data['kode_asset'];
 	    $tgl_repair = $data['tgl_repair'];
 	    $kode_hm = $data['kode_hm'];

 	    $where = "";
 	    $limit = "";
 	    if ($kode_skb != "" && $kode_skb != '*') {
 	    	$where .= " AND no_fpb = '".$kode_skb."' AND hm = '".$kode_hm."'";
 	    }

 	    if ($tgl_repair != '*') {
 	    	$where .= " AND date(a.tgl_transaksi) = '".$tgl_repair."'";
 	    }

 	    if ($kode_skb == "" && $kode_skb != '*') {
 	    	$limit = " LIMIT 1";
 	    }

 	    $query = $this->db->query("SELECT 
 	    							a.no_asset,
 	    							a.no_fpb, 
 	    							a.no_serie, 
 	    							a.nama_part, 
 	    							a.jumlah,
 	    							a.npk, 
 	    							a.hm as hm_akhir, 
 	    							a.kode_field, 
 	    							to_char(a.tgl_transaksi,'DD/MM/YYYY') as tgl_transaksi,
 	    							b.nama,
 	    							c.nama_barang as nama_asset,
 	    							d.nama_field
 	    							FROM pabrik.transaksi_perbaikan_alat  a
 	    							LEFT JOIN payroll.master_biodata b ON a.kode_pt = b.kode_pt AND a.npk = b.no_npk
 	    							LEFT JOIN inventory.master_barang_asset c ON a.kode_pt = c.kode_pt AND a.no_asset = c.kode_barcode
 	    							LEFT JOIN pabrik.setup_repair_field d ON a.kode_pt = d.kode_pt AND a.kode_field = d.kode_field
 	    							WHERE a.kode_pt = '".$kode_pt."'
 	    							AND a.bagian = '2'
 	    							AND a.no_asset = '".$kode_asset."'"
 	    							.$where.
 	    							" ORDER BY a.hm"
 	    							.$limit);

 	    return $query->result();
 	}

 	public function model_proses_perbaikan_alat($param){
 		$this->db->trans_start();
 		$kode_pt = $param['kode_pt'];
 		$kode_skb = $param['kode_skb'];
 	    $kode_asset = $param['kode_asset'];
 	    $tgl_repair = $param['tgl_repair'];
 	    $kode_hm = $param['kode_hm'];

 		$query1 = $this->db->query("DELETE FROM pabrik.transaksi_perbaikan_alat 
 	                              WHERE kode_pt = ?
 	                              AND no_fpb = ?
 	                              AND no_asset = ?
 	                              AND hm = ?
 	                              AND date(tgl_transaksi) = ?
 	                              AND bagian = '2'",
 	                              array($param['kode_pt'],
 	                              $param['kode_skb'],
 	                              $param['kode_asset'],
 	                              $param['kode_hm'],
 	                              $param['tgl_repair']));

 		for($i = 0; $i<count($param['kode']) ; $i++){
 		    $query2 = $this->db->query("INSERT INTO pabrik.transaksi_perbaikan_alat 
 	                                  VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)",
 	                                  array($param['kode_pt'],
 	                                  	$param['kode_skb'],
 	                                  	$param['kode_asset'],
 	                                  	$param['tgl_repair'],
 	                                  	$param['kode'][$i],
 	                                  	$param['kode_hm'],
 	                                  	$param['nama'][$i],
 	                                  	$param['qty_serie'][$i],
 	                                  	$param['kode_npk'][$i],
 	                                  	$param['kode_mh'][$i],
 	                                  	'1',
 	                                  	NULL,
 	                                  	'2'));

 			$container = $param['kode'][$i];
 			$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
 			'insert : trans perbaikan alat | '.
 			'data : '.$container;
 			$this->master->log($string);
 		}

 		$this->db->trans_complete();
 		if ($this->db->trans_status() === FALSE) {
 		  return false;
 		}else{
 		  return true;
 		} 
 	}

 	public function model_hapus_perbaikan_alat($param,$status){
 		$this->db->trans_start();

 		$kode_pt = $param['kode_pt'];
 		for($i = 0; $i<count($param['kode']) ; $i++){
 			$query1 = $this->db->query("DELETE FROM pabrik.transaksi_perbaikan_alat 
 	                              WHERE kode_pt = ?
 	                              AND no_fpb = ?
 	                              AND no_asset = ?
 	                              AND hm = ?
 	                              AND date(tgl_transaksi) = ?
 	                              AND no_serie = ?
 	                              AND bagian = '2'",
 	                              array($param['kode_pt'],
 	                              $param['kode_skb'],
 	                              $param['kode_asset'],
 	                              $param['kode_hm'],
 	                              $param['tgl_repair'],
 	                              $param['kode'][$i]));

 			$container = date($param['kode'][$i]);
 			$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
 			'hapus : setup perbaikan alat | '.
 			'data : '.$container;
 			$this->master->log($string);
 		}
		
 		$this->db->trans_complete();
 		if ($this->db->trans_status() === FALSE) {
 		  return false;
 		}else{
 		  return true;
 		} 
 	}

 	public function model_delete_perbaikan_alat($param,$status){
 		$this->db->trans_start();
 		$kode_pt = $param['kode_pt'];

 		$query1 = $this->db->query("DELETE FROM pabrik.transaksi_perbaikan_alat 
 	                              WHERE kode_pt = ?
 	                              AND no_fpb = ?
 	                              AND no_asset = ?
 	                              AND hm = ?
 	                              AND date(tgl_transaksi) = ?
 	                              AND bagian = '2'",
 	                              array($param['kode_pt'],
 	                              $param['kode_skb'],
 	                              $param['kode_asset'],
 	                              $param['kode_hm'],
 	                              $param['tgl_repair']));

 		$container = $param['kode_pt'];
 		$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
 		'delete : setup delete alat | '.
 		'data : '.$container;
 		$this->master->log($string);

 		$this->db->trans_complete();
 		if ($this->db->trans_status() === FALSE) {
 		  return false;
 		}else{
 		  return true;
 		} 
 	}

 	public function model_proses_repair_field($param){
 		$this->db->trans_start();
 		$kode_pt = $param['kode_pt'];

 		$query1 = $this->db->query("DELETE FROM pabrik.setup_repair_field 
 	                              WHERE kode_pt = ?
 	                              AND bagian = '2'",
 	                              array($param['kode_pt']));

 		for($i = 0; $i<count($param['kode']) ; $i++){
 		    $query2 = $this->db->query("INSERT INTO pabrik.setup_repair_field 
 	                                  VALUES (?,?,?,?)",
 	                                  array($param['kode_pt'],
 	                                  $param['kode'][$i],
 	                                  $param['nama'][$i],
 	                                  '2'));

 			$container = $param['kode'][$i];
 			$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
 			'insert : setup repair field | '.
 			'data : '.$container;
 			$this->master->log($string);
 		}

 		$this->db->trans_complete();
 		if ($this->db->trans_status() === FALSE) {
 		  return false;
 		}else{
 		  return true;
 		} 
 	}

 	public function model_hapus_repair_field($param,$status){
 		$this->db->trans_start();

 		$kode_pt = $param['kode_pt'];
 		for($i = 0; $i<count($param['kode']) ; $i++){
 			$query1 = $this->db->query("DELETE FROM pabrik.setup_repair_field 
 		                            WHERE kode_pt = ?
 		                            AND kode_field = ?
 		                            AND bagian = '2'",
 		                            array($param['kode_pt'],
 		                            $param['kode'][$i]));

 			$container = date($param['kode'][$i]);
 			$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
 			'hapus : setup repair field | '.
 			'data : '.$container;
 			$this->master->log($string);
 		}
		
 		$this->db->trans_complete();
 		if ($this->db->trans_status() === FALSE) {
 		  return false;
 		}else{
 		  return true;
 		} 
 	}

 	public function model_delete_repair_field($param,$status){
 		$this->db->trans_start();
 		$kode_pt = $param['kode_pt'];

 		$query1 = $this->db->query("DELETE FROM pabrik.setup_repair_field 
 	                              WHERE kode_pt = ?
 	                              AND bagian = '2'",
 	                              array($param['kode_pt']));

 		$container = $param['kode_pt'];
 		$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
 		'delete : setup repair field | '.
 		'data : '.$container;
 		$this->master->log($string);

 		$this->db->trans_complete();
 		if ($this->db->trans_status() === FALSE) {
 		  return false;
 		}else{
 		  return true;
 		} 
 	}

 	/*now*/
 	public function model_proses_preventif_teknik($param){
 		$this->db->trans_start();
 		$kode_pt = $param['kode_pt'];
 		$first_date = $param['first_date'];
 	    $end_date = $param['end_date'];

 		$query1 = $this->db->query("DELETE FROM pabrik.setup_plan_maintenance 
 	                              WHERE kode_pt = ?
 	                              AND bagian = '2'
 	                              AND tanggal_plan between ? AND ?",
 	                              array($param['kode_pt'],
 	                              $first_date,
 	                              $end_date));

 		for($i = 0; $i<count($param['kode_asset']) ; $i++){
 			if ($param['tgl_realisasi'][$i] == "") {
 				$param['tgl_realisasi'][$i] = NULL;
 			}

 			if ($param['hour'][$i] == "") {
 				$param['hour'][$i] = '00:00';
 			}

 		    $query2 = $this->db->query("INSERT INTO pabrik.setup_plan_maintenance 
 	                                  VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)",
 	                                  array($param['kode_asset'][$i],
 	                                  	$param['kode_maintenance'][$i],
 	                                  	$param['tgl_plan'][$i],
 	                                  	$param['status_maintenance'][$i],
 	                                  	'2',
 	                                  	$param['nama_asset'][$i],
 	                                  	$param['hour'][$i],
 	                                  	$param['man'][$i],
 	                                  	$param['tgl_realisasi'][$i],
 	                                  	'-1',
 	                                  	NULL,
 	                                  	$param['kode_pt'],
                                      'now()',
 	                                  	$param['kode_prioritas'][$i]));

 			$container = $param['kode_asset'][$i];
 			$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
 			'insert : trans preventif pabrik | '.
 			'data : '.$container;
 			$this->master->log($string);
 		}

 		$this->db->trans_complete();
 		if ($this->db->trans_status() === FALSE) {
 		  return false;
 		}else{
 		  return true;
 		} 
 	}

 	public function model_hapus_preventif_teknik($param,$status){
 		$this->db->trans_start();

 		$kode_pt = $param['kode_pt'];
 		for($i = 0; $i<count($param['kode']) ; $i++){
 			$query1 = $this->db->query("DELETE FROM pabrik.transaksi_perbaikan_alat 
 	                              WHERE kode_pt = ?
 	                              AND no_fpb = ?
 	                              AND no_asset = ?
 	                              AND hm = ?
 	                              AND date(tgl_transaksi) = ?
 	                              AND no_serie = ?
 	                              AND bagian = '2'",
 	                              array($param['kode_pt'],
 	                              $param['kode_skb'],
 	                              $param['kode_asset'],
 	                              $param['kode_hm'],
 	                              $param['tgl_repair'],
 	                              $param['kode'][$i]));

 			$container = date($param['kode'][$i]);
 			$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
 			'hapus : setup perbaikan alat | '.
 			'data : '.$container;
 			$this->master->log($string);
 		}
		
 		$this->db->trans_complete();
 		if ($this->db->trans_status() === FALSE) {
 		  return false;
 		}else{
 		  return true;
 		} 
 	}

 	public function model_delete_preventif_teknik($param,$status){
 		$this->db->trans_start();
 		$kode_pt = $param['kode_pt'];

 		$query1 = $this->db->query("DELETE FROM pabrik.transaksi_perbaikan_alat 
 	                              WHERE kode_pt = ?
 	                              AND no_fpb = ?
 	                              AND no_asset = ?
 	                              AND hm = ?
 	                              AND date(tgl_transaksi) = ?
 	                              AND bagian = '2'",
 	                              array($param['kode_pt'],
 	                              $param['kode_skb'],
 	                              $param['kode_asset'],
 	                              $param['kode_hm'],
 	                              $param['tgl_repair']));

 		$container = $param['kode_pt'];
 		$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
 		'delete : setup delete alat | '.
 		'data : '.$container;
 		$this->master->log($string);

 		$this->db->trans_complete();
 		if ($this->db->trans_status() === FALSE) {
 		  return false;
 		}else{
 		  return true;
 		} 
 	}

 	/*pragma mark setup mekanik*/
 	public function model_proses_penggantian_parts($param){
 		$this->db->trans_start();
 		$kode_pt = $param['kode_pt'];
 		$kode_skb = $param['kode_skb'];
 	    $kode_asset = $param['kode_asset'];
 	    $tgl_repair = $param['tgl_repair'];
 	    $kode_hm = $param['kode_hm'];

 		$query1 = $this->db->query("DELETE FROM pabrik.transaksi_perbaikan_alat 
 	                              WHERE kode_pt = ?
 	                              AND no_fpb = ?
 	                              AND no_asset = ?
 	                              AND hm = ?
 	                              AND date(tgl_transaksi) = ?
 	                              AND bagian = '2'",
 	                              array($param['kode_pt'],
 	                              $param['kode_skb'],
 	                              $param['kode_asset'],
 	                              $param['kode_hm'],
 	                              $param['tgl_repair']));

 		for($i = 0; $i<count($param['kode']) ; $i++){
 		    $query2 = $this->db->query("INSERT INTO pabrik.transaksi_perbaikan_alat 
 	                                  VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)",
 	                                  array($param['kode_pt'],
 	                                  	$param['kode_skb'],
 	                                  	$param['kode_asset'],
 	                                  	$param['tgl_repair'],
 	                                  	$param['kode'][$i],
 	                                  	$param['kode_hm'],
 	                                  	$param['nama'][$i],
 	                                  	$param['qty_serie'][$i],
 	                                  	$param['kode_npk'][$i],
 	                                  	$param['kode_mh'][$i],
 	                                  	'1',
 	                                  	NULL,
 	                                  	'2'));

 			$container = $param['kode'][$i];
 			$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
 			'insert : trans perbaikan alat | '.
 			'data : '.$container;
 			$this->master->log($string);
 		}

 		$this->db->trans_complete();
 		if ($this->db->trans_status() === FALSE) {
 		  return false;
 		}else{
 		  return true;
 		} 
 	}

 	public function model_hapus_penggantian_parts($param,$status){
 		$this->db->trans_start();

 		$kode_pt = $param['kode_pt'];
 		for($i = 0; $i<count($param['kode']) ; $i++){
 			$query1 = $this->db->query("DELETE FROM pabrik.transaksi_perbaikan_alat 
 	                              WHERE kode_pt = ?
 	                              AND no_fpb = ?
 	                              AND no_asset = ?
 	                              AND hm = ?
 	                              AND date(tgl_transaksi) = ?
 	                              AND no_serie = ?
 	                              AND bagian = '2'",
 	                              array($param['kode_pt'],
 	                              $param['kode_skb'],
 	                              $param['kode_asset'],
 	                              $param['kode_hm'],
 	                              $param['tgl_repair'],
 	                              $param['kode'][$i]));

 			$container = date($param['kode'][$i]);
 			$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
 			'hapus : setup perbaikan alat | '.
 			'data : '.$container;
 			$this->master->log($string);
 		}
		
 		$this->db->trans_complete();
 		if ($this->db->trans_status() === FALSE) {
 		  return false;
 		}else{
 		  return true;
 		} 
 	}

 	public function model_delete_penggantian_parts($param,$status){
 		$this->db->trans_start();
 		$kode_pt = $param['kode_pt'];

 		$query1 = $this->db->query("DELETE FROM pabrik.transaksi_perbaikan_alat 
 	                              WHERE kode_pt = ?
 	                              AND no_fpb = ?
 	                              AND no_asset = ?
 	                              AND hm = ?
 	                              AND date(tgl_transaksi) = ?
 	                              AND bagian = '2'",
 	                              array($param['kode_pt'],
 	                              $param['kode_skb'],
 	                              $param['kode_asset'],
 	                              $param['kode_hm'],
 	                              $param['tgl_repair']));

 		$container = $param['kode_pt'];
 		$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
 		'delete : setup delete alat | '.
 		'data : '.$container;
 		$this->master->log($string);

 		$this->db->trans_complete();
 		if ($this->db->trans_status() === FALSE) {
 		  return false;
 		}else{
 		  return true;
 		} 
 	}

 	/*adit was here*/
 	public function list_kategori_maintenance($data) {
 		$where = "";
        
         if (isset($data['kode_pt']) && $data['kode_pt'] != ""){
           $where .=" and kode_pt='".$data['kode_pt']."'";
         }

         if (isset($data['kode']) && $data['kode'] != ""){
           $where .=" and kode_kategori='".$data['kode']."'";
         }

 		$query =  $this->db->query("SELECT * from pabrik.setup_kategory_heading where bagian='2' ".$where);

 		return $query->result() ;
 	}

 	public function list_kategori_maintenance_detail($data) {
 		$where = "";
        
         if (isset($data['kode_pt']) && $data['kode_pt'] != ""){
           $where .=" and a.kode_pt='".$data['kode_pt']."'";
         }

         if (isset($data['kode']) && $data['kode'] != ""){
           $where .=" and a.kode_kategori='".$data['kode']."'";
         }

 		$query =  $this->db->query("SELECT a.*,b.nama_maintenance from pabrik.setup_kategory_detail a
 									left join pabrik.setup_maintenance b on a.kode_maintenance = b.kode_maintenance where a.bagian='2' ".$where);

 		return $query->result() ;
 	}

 	public function list_kode_maintenance($data) {
 		$where = "";
        
         if (isset($data['kode_pt']) && $data['kode_pt'] != ""){
           $where .=" and kode_pt='".$data['kode_pt']."'";
         }


 		$query =  $this->db->query("SELECT * from pabrik.setup_maintenance where bagian='2' ".$where);

 		return $query->result() ;
 	}

 	public function list_kode_kerja($data) {
		
 		$query =  $this->db->query("SELECT * from pabrik.setup_pekerja");

 		return $query->result() ;
 	}

 	 public function setup_mesin_insert($data,$dataDetail){

       $this->db->trans_start();

       $sync= $data['sync'];
       if ($sync >= 0){
         $awal=$sync;
         $akhir=$sync;
       }else{
         $awal=0;
         $akhir=count($dataDetail['kode']) - 1;
       }

       	$qry = $this->db->query("select * from inventory.master_barang_asset where kode_pt='".$data['kode_pt']."' and kode_barcode = '".$data['no_asset']."'");
       	$rowTb = $qry->result();
       	if ($qry->num_rows() > 0){
       		$data['merek'] = $rowTb[0]->merek;
 	        $data['no_mesin'] = $rowTb[0]->no_mesin;
 	        $data['no_polisi'] = $rowTb[0]->no_polisi;
 	        $data['no_seri'] = $rowTb[0]->no_rangka;
       	}else{
       		$data['merek'] = '';
 	        $data['no_mesin'] = '';
 	        $data['no_polisi'] = '';
 	        $data['no_seri'] = '';
       	}
       
       	$this->db->query("delete from pabrik.setup_mesin_heading where 
                       kode_pt='".$data['kode_pt']."' and no_asset='".$data['no_asset']."'
                       and  tgl_status='".$data['tanggal']."'");
     	$this->db->query("insert into pabrik.setup_mesin_heading 
                       VALUES
                       ('".$data['no_asset']."',
                         '2',
                         '".$data['nama_asset']."',
                         '".$data['kategori']."',
                         '".$data['status']."',
                         '".$data['tanggal']."',
                         '".$data['merek']."',
                         '".$data['no_seri']."',
                         '".$data['no_mesin']."',
                         '".$data['no_polisi']."',
                         '',
                         '".$data['kode_pt']."',
                         now())");
       for ($i = $awal ; $i <= $akhir ; $i++  ){

         $kode = $dataDetail['kode'][$i];
         if ($kode != ''){              
         
           $this->db->query("delete from pabrik.setup_mesin_detail where kode_pt='".$data['kode_pt']."'
                           and no_asset='".$data['no_asset']."' 
                           and kode_maintenance='".$dataDetail['hide_kode'][$i]."'" );
           $this->db->query("insert into pabrik.setup_mesin_detail
                           ( no_asset,kode_maintenance,mulai,kode_kerja ,periode ,time,man,tanggal_plan,status ,flag ,
 						  status_transfer, bagian , insert_date,kode_pt,kode_prioritas )
                           values
                           ('".$data['no_asset']."','".$dataDetail['kode'][$i]."',
                            '".$dataDetail['start'][$i]."','".$dataDetail['kode_kerja'][$i]."',
                            ". $dataDetail['hari'][$i]."
                             ,'".$dataDetail['hour'][$i]."',".$dataDetail['man'][$i].",
                             '".$dataDetail['end'][$i]."','1','1','','2',now(),'".$data['kode_pt']."','".$dataDetail['status_prior'][$i]."')");
         }

       }
     
       $this->db->trans_complete();

       if ($this->db->trans_status() === FALSE) {
         return false;
       }else{
          $this->master->log('Tambah setup mesin pabrik');
         return true;
       }
    }

     public function setup_teknik_detail_delete($data){
 	    $this->db->trans_start();
 	    $where="";
 	    if(isset($data['kode_pt']) && $data['kode_pt'] !=''){
 	      $where .=" and kode_pt='".$data['kode_pt']."'";
 	    }
 	    if(isset($data['no_asset']) && $data['no_asset'] !=''){
 	      $where .=" and no_asset='".$data['no_asset']."'";
 	    }
 	    if(isset($data['kode_maintenance']) && $data['kode_maintenance'] !=''){
 	      $where .=" and kode_maintenance='".$data['kode_maintenance']."'";
 	    }

 	    $this->db->query("delete from pabrik.setup_mesin_detail where bagian='2' and kode_maintenance='".$data['kode_maintenance']."' and no_asset='".$data['no_asset']."' and kode_pt='".$data['kode_pt']."'");
	    
 	    $this->db->trans_complete();
 	    if ($this->db->trans_status() === FALSE) {

 	      return false;
 	    }else{
 	      return true;
 	       $this->master->log('delete setup mesin detail');
	      
 	    }
     }

     public function get_setup_mesin_detail($data){
     $no_asset = str_replace('_','/',$data['no_asset']);
     $query = $this->db->query("SELECT a.*,to_char(a.mulai,'DD/MM/YYYY') as tgl_start,to_char(a.tanggal_plan,'DD/MM/YYYY') as tgl_end,b.nama_maintenance,a.kode_prioritas
                                 FROM pabrik.setup_mesin_detail a
                                 left join pabrik.setup_maintenance b on a.kode_pt=b.kode_pt and a.kode_maintenance=b.kode_maintenance and a.bagian=b.bagian
                                 WHERE a.bagian='2' and a.kode_pt = '".$data['kode_pt']."' and a.no_asset='".$data['no_asset']."'");

     return $query->result();
   }

   public function setupMesinDelete($data){
       $kode_pt = $data['kode_pt'];
       $no_asset = $data['no_asset'];
      
       $this->db->trans_start();
       $this->db->query("delete from pabrik.setup_mesin_heading where no_asset='".$no_asset."' and kode_pt='".$kode_pt."' and bagian='2' ");
       $this->db->query("delete from pabrik.setup_mesin_detail where no_asset='".$no_asset."' and kode_pt='".$kode_pt."' and bagian='2' ");
       $this->db->trans_complete();

       if ($this->db->trans_status() === FALSE) {
         return false;
       }else{
          $this->master->log('delete setup_mesin heading');
         return true;
       }
   }
   public function proses_plan_maintenance($data,$dataDetail){
   	  $this->db->trans_start();
   	  $sync= $data['sync'];
       if ($sync >= 0){
         $awal=$sync;
         $akhir=$sync;
       }else{
         $awal=0;
         $akhir=count($dataDetail['kode']) - 1;
       }

      
//        ambil hari libur
 	    $hari_libur=array();	
 	    $qry = $this->db->query("select * from pabrik.setup_hari_libur where kode_pt='".$data['kode_pt']."'");
 	  	$rowTb = $qry->result();
 	  	if ($qry->num_rows() > 0){
 	  		foreach ($rowTb as $row) {
 	  			array_push($hari_libur, $row->tgl_libur);
 	  		}
	        
 	  	}


       for ($i = $awal ; $i <= $akhir ; $i++  ){
       	   $selisih = $this->tool_model->selisih_hari($data['tanggal'],$data['plan_akhir']);
       	   $periode = $dataDetail['hari'][$i];

       	   $count_plan = $selisih / $periode;
       	   $count = floor($count_plan);

       	   // cheeeeeeeeeeeeeeeeeeeeeeeeeerssssssssss
 	        //proses tanggal plan sesuai periode	
       	   $tanggal_awal = $this->tool_model->convertDateYYMMDD($data['tanggal']);
       	   $libur=0;
       	   $tanggal_akhir_plan = $tanggal_awal;
       	   for ($j=0; $j < $count  ; $j++) {     
    	   	  
 				 $tgl_plan = date('Y-m-d', strtotime($tanggal_awal. ' + '.$periode.' days'));
//cek hari libur
 				 for ($x=0 ; $x < $periode  ; $x++ ) { 
 				 	$tgl_pembanding = date('Y-m-d', strtotime($tanggal_awal. ' + '.$x.' days'));
 					if (in_array($tgl_pembanding." 00:00:00", $hari_libur)){
 						$libur++;
 					}
 				 }
 				// tambahkan hari libur
 				$tgl_plan = date('Y-m-d', strtotime($tgl_plan. ' + '.$libur.' days'));
 			    $tanggal_awal = $tgl_plan;
 			    $libur=0;


 			    $t1 = explode("-", $tgl_plan);
 			    $tgl_insert_plan = $t1[2]."/".$t1[1]."/".$t1[0];
 			    $sql = $this->db->query("select * from pabrik.setup_plan_maintenance where kode_pt='".$data['kode_pt']."' 
       	   					 			and no_asset='".$data['no_asset']."' and kode_maintenance='".$dataDetail['kode'][$i]."' and tanggal_plan='".$tgl_insert_plan."'");
 			    if  ($sql->num_rows() == 0){
 				    $this->db->query("insert into pabrik.setup_plan_maintenance ( NO_ASSET, 
 									  KODE_MAINTENANCE , TANGGAL_PLAN ,  BAGIAN, 
 									  NAMA_ALAT, KODE_PT , insert_date,kode_prioritas) values ('".$data['no_asset']."',
 									  '".$dataDetail['kode'][$i]."',
 									  '".$tgl_insert_plan."','2','".$data['nama_asset']."',
 									  '".$data['kode_pt']."',now(),'".$dataDetail['status_prior'][$i]."') ");
 			    }
 			    $tanggal_akhir_plan = $tgl_plan;

       	   }
      
       	   $tg = explode("-", $tanggal_akhir_plan);
       	   $tgl_insert_plan_akhir = $tg[2]."/".$tg[1]."/".$tg[0];
       	   $tgl_plan_akhir = $tgl_insert_plan_akhir;
       	    //query update tgl_plan akhir setup mesin detail
       	   $this->db->query("update pabrik.setup_mesin_detail set tanggal_plan = '".$tgl_plan_akhir."' where kode_pt='".$data['kode_pt']."' 
       	   					 and no_asset='".$data['no_asset']."' and kode_maintenance='".$dataDetail['kode'][$i]."'");
      	   
     

       }
      
   	  $this->db->trans_complete();
       if ($this->db->trans_status() === FALSE) {
         return false;
       }else{
          $this->master->log('Proses Plan Setup Mesin');
         return true;
       }
   }

   public function proses_reschedule($data,$dataDetail){
   	  $this->db->trans_start();
   	  $this->db->query("delete from pabrik.setup_plan_maintenance where kode_pt='".$data['kode_pt']."' and no_asset='".$data['no_asset']."' 
   	  					AND tanggal_plan > '".$data['tgl_reschedule']."' and bagian='2' ");
   	   $this->db->query("update pabrik.setup_mesin_detail set tanggal_plan = '".$data['tgl_reschedule']."' where kode_pt='".$data['kode_pt']."' 
       	   					 and no_asset='".$data['no_asset']."' and bagian='2' ");
      
   	  $this->db->trans_complete();
       if ($this->db->trans_status() === FALSE) {
         return false;
       }else{
          $this->master->log('Proses Plan Setup Mesin');
         return true;
       }
   }

   public function ubah_status_mesin($data){
   	  $this->db->trans_start();
   	  $this->db->query("update pabrik.setup_mesin_heading set status='".$data['optionStatusUbah']."'
   	  					where kode_pt='".$data['kode_pt']."' and no_asset='".$data['no_asset']."' and bagian='2' ");
  	  
      
   	  $this->db->trans_complete();
       if ($this->db->trans_status() === FALSE) {
         return false;
       }else{
          $this->master->log('Proses ubah status mesin');
         return true;
       }
   }

    public function get_item_pekerjaan($data){

     $query = $this->db->query("SELECT * from pabrik.setup_oil_bbm where kode_pt = '".$data['kode_pt']."'");

     return $query->result();
   }

    public function setup_oli_insert($data,$dataDetail){

       $this->db->trans_start();

       $sync= $data['sync'];
       if ($sync >= 0){
         $awal=$sync;
         $akhir=$sync;
       }else{
         $awal=0;
         $akhir=count($dataDetail['kode_serie']) - 1;
       }

        $this->db->query("delete from pabrik.transaksi_oil_bbm where 
                       kode_pt='".$data['kode_pt']."' and no_asset='".$data['kode_asset']."'
                       and no_fpb='".$data['kode_skb']."' and tgl_transaksi='".$data['tanggal']."' and hm='".$data['nilai_hm']."'");
    	
         for ($i = $awal ; $i <= $akhir ; $i++  ){

         $kode = $dataDetail['kode_serie'][$i];
         if ($kode != ''){              
         
         
           $this->db->query("insert into pabrik.transaksi_oil_bbm
                           ( kode_pt, no_fpb, no_asset, tgl_transaksi, jenis , kode_oil, jumlah, hm ,  insert_date,bagian)
                           values
                           ('".$data['kode_pt']."','".$data['kode_skb']."',
                            '".$data['kode_asset']."','".$data['tanggal']."',
                            '". $dataDetail['kode_serie'][$i]."'
                             ,'".$dataDetail['item_pekerjaan'][$i]."',".$dataDetail['qty'][$i].",".$data['nilai_hm'].",now(),'2')");
         }

       }
     
       $this->db->trans_complete();

       if ($this->db->trans_status() === FALSE) {
         return false;
       }else{
          $this->master->log('Tambah transaksi oli');
         return true;
       }
    }

    public function setup_oil_detail_delete($data){
 	    $this->db->trans_start();
 	    $where="";
 	    // if(isset($data['kode_pt']) && $data['kode_pt'] !=''){
 	    //   if (strlen($where) == 0){
 	    //     $where .=' where ';
 	    //   }else{
 	    //     $where .=' and ';
 	    //   }
 	    //   $where .="kode_pt='".$data['kode_pt']."'";
 	    // }
 	    // if(isset($data['kode_asset']) && $data['kode_asset'] !=''){
 	    //   if (strlen($where) == 0){
 	    //     $where .=' where ';
 	    //   }else{
 	    //     $where .=' and ';
 	    //   }
 	    //   $where .="no_asset='".$data['kode_asset']."'";
 	    // }
 	    // if(isset($data['kode_skb']) && $data['kode_skb'] !=''){
 	    //   if (strlen($where) == 0){
 	    //     $where .=' where ';
 	    //   }else{
 	    //     $where .=' and ';
 	    //   }
 	    //   $where .="no_fpb='".$data['kode_skb']."'";
 	    // }

 	    // if(isset($data['tanggal']) && $data['tanggal'] !=''){
 	    //   if (strlen($where) == 0){
 	    //     $where .=' where ';
 	    //   }else{
 	    //     $where .=' and ';
 	    //   }
 	    //   $where .="tgl_transaksi='".$data['tanggal']."'";
 	    // }
 	    // if(isset($data['nilai_hm']) && $data['nilai_hm'] !=''){
 	    //   if (strlen($where) == 0){
 	    //     $where .=' where ';
 	    //   }else{
 	    //     $where .=' and ';
 	    //   }
 	    //   $where .="hm='".$data['nilai_hm']."'";
 	    // }

 	    $this->db->query("delete from pabrik.transaksi_oil_bbm where hm='".$data['nilai_hm']."' and kode_pt='".$data['kode_pt']."' and tgl_transaksi='".$data['tanggal']."' and no_fpb='".$data['kode_skb']."' and no_asset='".$data['kode_asset']."'".$where);
	    
 	    $this->db->trans_complete();
 	    if ($this->db->trans_status() === FALSE) {

 	      return false;
 	    }else{
 	      return true;
 	       $this->master->log('delete setup oli');
	      
 	    }
     }

     public function get_setup_oil($data){
     	$where="";
 	    if(isset($data['kode_pt']) && $data['kode_pt'] !=''){
 	      if (strlen($where) == 0){
 	        $where .=' where ';
 	      }else{
 	        $where .=' and ';
 	      }
 	      $where .="a.kode_pt='".$data['kode_pt']."'";
 	    }

 	    if(isset($data['kode_asset']) && $data['kode_asset'] !=''){
 	      if (strlen($where) == 0){
 	        $where .=' where ';
 	      }else{
 	        $where .=' and ';
 	      }
 	      $where .="a.no_asset='".$data['kode_asset']."'";
 	    }

 	    if(isset($data['kode_skb']) && $data['kode_skb'] !=''){
 	      if (strlen($where) == 0){
 	        $where .=' where ';
 	      }else{
 	        $where .=' and ';
 	      }
 	      $where .="a.no_fpb='".$data['kode_skb']."'";
 	    }

 	    if(isset($data['tanggal']) && $data['tanggal'] !=''){
 	      if (strlen($where) == 0){
 	        $where .=' where ';
 	      }else{
 	        $where .=' and ';
 	      }
 	      $where .="a.tgl_transaksi='".$data['tanggal']."'";
 	    }

 	    if(isset($data['nilai_hm']) && $data['nilai_hm'] !=''){
 	      if (strlen($where) == 0){
 	        $where .=' where ';
 	      }else{
 	        $where .=' and ';
 	      }
 	      $where .="a.hm='".$data['nilai_hm']."'";
 	    }
     	$query = $this->db->query("SELECT a.jenis,b.nama_barang,a.kode_oil,c.keterangan,a.jumlah from pabrik.transaksi_oil_bbm a 
     								left join ( select kode_pt,kode_barcode,nama_barang  from inventory.master_barang group by kode_pt,kode_barcode,nama_barang) 
     								b on a.kode_pt=b.kode_pt and a.jenis=b.kode_barcode 
     								left join pabrik.setup_oil_bbm c on a.kode_pt=c.kode_pt and a.kode_oil=c.kode_oil 
    								 
 			                       ".$where);

     	return $query->result();
     }

     public function get_setup_oil_bbm($data){
     	$where="";
 	    if(isset($data['kode_pt']) && $data['kode_pt'] !=''){
 	      if (strlen($where) == 0){
 	        $where .=' where ';
 	      }else{
 	        $where .=' and ';
 	      }
 	      $where .="a.kode_pt='".$data['kode_pt']."'";
 	    }

     	$query = $this->db->query("SELECT a.* from pabrik.setup_oil_bbm a     								 
 			                       ".$where);

     	return $query->result();
     }

      public function setup_kode_oli_insert($data,$dataDetail,&$status){

       $this->db->trans_start();

       $sync= $data['sync'];
       if ($sync >= 0){
         $awal=$sync;
         $akhir=$sync;
       }else{
         $awal=0;
         $akhir=count($dataDetail['item_bbm']) - 1;
       }

        $this->db->query("delete from pabrik.setup_oil_bbm where  kode_pt='".$data['kode_pt']."' ");
    	
         for ($i = $awal ; $i <= $akhir ; $i++  ){

         $kode = $dataDetail['item_bbm'][$i];
         if ($kode != ''){              
         
      
           $this->db->query("insert into pabrik.setup_oil_bbm
                           ( kode_pt, kode_oil, keterangan, insert_date)
                           values
                           ('".$data['kode_pt']."',
                            '". $dataDetail['item_bbm'][$i]."'
                             ,'".$dataDetail['nama_item'][$i]."',now())");
         }

       }
     
       $this->db->trans_complete();

       if ($this->db->trans_status() === FALSE) {
         return false;
       }else{
          $this->master->log('Tambah setup oli');
         return true;
       }
    }

    public function kode_oil_detail_delete($data){
 	    $this->db->trans_start();
 	    $where="";
 	    // if(isset($data['kode_pt']) && $data['kode_pt'] !=''){
 	    //   if (strlen($where) == 0){
 	    //     $where .=' where ';
 	    //   }else{
 	    //     $where .=' and ';
 	    //   }
 	    //   $where .="kode_pt='".$data['kode_pt']."'";
 	    // }
 	    // if(isset($data['kode_oil']) && $data['kode_oil'] !=''){
 	    //   if (strlen($where) == 0){
 	    //     $where .=' where ';
 	    //   }else{
 	    //     $where .=' and ';
 	    //   }
 	    //   $where .="kode_oil='".$data['kode_oil']."'";
 	    // }
	    
 	    $this->db->query("delete from pabrik.setup_oil_bbm where kode_oil='".$data['kode_oil']."' and kode_pt='".$data['kode_pt']."'");
	    
 	    $this->db->trans_complete();
 	    if ($this->db->trans_status() === FALSE) {

 	      return false;
 	    }else{
 	      return true;
 	       $this->master->log('delete setup oli');
	      
 	    }
     }

     public function list_prioritas($data = null) {
 		$query =  $this->db->query("SELECT * from pabrik.setup_prioritas");

 		return $query->result() ;
 	}


 	//pragma mark setup mekanik
 	public function list_item_teknik() {
 		$query =  $this->db->query("SELECT * from pabrik.master_item_teknik");
 		return $query->result() ;
 	}

 	public function proses_item_teknik($param){
 		$this->db->trans_start();
 		$query1 = $this->db->query("DELETE FROM pabrik.master_item_teknik");

 		for($i = 0; $i<count($param['kode']) ; $i++){
 		    $query2 = $this->db->query("INSERT INTO pabrik.master_item_teknik 
 		                                  VALUES (?,?,?,?)",
 		                                  array($param['kode'][$i],
 		                                  $param['nama'][$i],
 		                                  $param['satuan'][$i],
 		                                  '2'));

 			$container = $param['kode'][$i];
 			$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
 			'insert : setup item teknik | '.
 			'data : '.$container;
 			$this->master->log($string);
 		}

 		$this->db->trans_complete();
 		if ($this->db->trans_status() === FALSE) {
 		  return false;
 		}else{
 		  return true;
 		} 
 	}

 	public function hapus_item_teknik($param,$status){
 		$this->db->trans_start();
 		for($i = 0; $i<count($param['kode']) ; $i++){
 			$query1 = $this->db->query("DELETE FROM pabrik.master_item_teknik 
 		                            WHERE kode_item = ?",
 		                            array($param['kode'][$i]));

 			$container = date($param['kode'][$i]);
 			$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
 			'hapus : setup item teknik | '.
 			'data : '.$container;
 			$this->master->log($string);
 		}
		
 		$this->db->trans_complete();
 		if ($this->db->trans_status() === FALSE) {
 		  return false;
 		}else{
 		  return true;
 		} 
 	}

 	public function delete_item_teknik($param,$status){
 		$this->db->trans_start();
 		for($i = 0; $i<count($param['kode']) ; $i++){
 			$query1 = $this->db->query("DELETE FROM pabrik.master_item_teknik 
 		                            WHERE kode_item = ?",
 		                            array($param['kode'][$i]));

 			$container = date($param['kode'][$i]);
 			$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
 			'hapus : setup item teknik | '.
 			'data : '.$container;
 			$this->master->log($string);
 		}
		
 		$this->db->trans_complete();
 		if ($this->db->trans_status() === FALSE) {
 		  return false;
 		}else{
 		  return true;
 		} 
 	}

 	//pragma mark hm bulanan
 	public function list_hm_bulanan($param) {
 		$query =  $this->db->query("SELECT * from pabrik.master_hm_bulanan
 									WHERE tahun = '".$param['tahun']."'");
 		return $query->result() ;
 	}

 	public function proses_hm_bulanan($param){
 		$this->db->trans_start();
 		$query1 = $this->db->query("DELETE 
 									FROM pabrik.master_hm_bulanan
 									WHERE tahun = ?",
 									array($param['tahun']));

 		for($i = 0; $i<count($param['kode']) ; $i++){
 		    $query2 = $this->db->query("INSERT INTO pabrik.master_hm_bulanan 
 		                                  VALUES (?,?,?,?)",
 		                                  array(
 		                                  $param['tahun'],
 		                                  $param['kode'][$i],
 		                                  $param['hm'][$i],
 		                                  $param['keterangan'][$i],
 		                                  '2'));

 			$container = $param['kode'][$i];
 			$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
 			'insert : setup hm bulanan | '.
 			'data : '.$container;
 			$this->master->log($string);
 		}

 		$this->db->trans_complete();
 		if ($this->db->trans_status() === FALSE) {
 		  return false;
 		}else{
 		  return true;
 		} 
 	}

 	public function hapus_hm_bulanan($param,$status){
 		$this->db->trans_start();
 		for($i = 0; $i<count($param['kode']) ; $i++){
 			$query1 = $this->db->query("DELETE FROM pabrik.master_hm_bulanan 
 		                            WHERE tahun = ?
 		                            AND bulan = ?",
 		                            array(
 		                            $param['tahun'],
 		                            $param['kode'][$i]));

 			$container = date($param['kode'][$i]);
 			$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
 			'hapus : setup hm bulanan | '.
 			'data : '.$container;
 			$this->master->log($string);
 		}
		
 		$this->db->trans_complete();
 		if ($this->db->trans_status() === FALSE) {
 		  return false;
 		}else{
 		  return true;
 		} 
 	}

 	public function delete_hm_bulanan($param,$status){
 		$this->db->trans_start();
 		for($i = 0; $i<count($param['kode']) ; $i++){
 			$query1 = $this->db->query("DELETE FROM pabrik.master_hm_bulanan 
 		                            WHERE tahun = ?
 		                            AND bulan = ?",
 		                            array(
 		                            $param['tahun'],
 		                            $param['kode'][$i]));

 			$container = date($param['kode'][$i]);
 			$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
 			'hapus : setup hm bulanan | '.
 			'data : '.$container;
 			$this->master->log($string);
 		}
		
 		$this->db->trans_complete();
 		if ($this->db->trans_status() === FALSE) {
 		  return false;
 		}else{
 		  return true;
 		} 
 	}


 	//pragma mark operasional teknik
 	public function list_operasional_teknik($param) {
 		$query =  $this->db->query("SELECT a.*,b.nama_status,trim(f.nama_activity) ||'-'|| trim(e.nama_activity) as nama_item,
 									to_char(a.jam_awal,'HH24:MI') as jam_awal,
 									to_char(a.jam_akhir,'HH24:MI') as jam_akhir,
 									to_char(a.jam_hasil,'HH24:MI') as jam_hasil,
 									d.nama_barang,g.nama_pt,h.nama_barang as nama_asset,to_char(a.tgl_transaksi,'DD/MM/YYYY') as tgl_transaksi,
                  i.nama as nama_npk1,j.nama as nama_npk2,k.nama as nama_npk3,l.nama as nama_npk4,a.kode_npk1,a.kode_npk2,a.kode_npk3,a.kode_npk4,d.satuan
 									FROM pabrik.transaksi_operasional_teknik a
 									LEFT JOIN pabrik.master_status_teknik b ON a.status = b.kode_status
 									LEFT JOIN pabrik.master_item_teknik c ON a.item_kerja = c.kode_item
 									LEFT JOIN inventory.master_barang d on a.kode_pt=d.kode_pt and a.kode_barcode=d.kode_barcode
 									left join accounting.setup_kode_activity e on a.item_kerja=e.kode_activity and a.kode_pt=e.kode_pt
 									left join accounting.setup_kode_activity f on e.kode_akumulasi=f.kode_activity and e.kode_pt=f.kode_pt
                  left join accounting.tperusahaan g on a.kode_pt=g.kode_pt
                  LEFT JOIN inventory.master_barang_asset h on a.kode_pt=h.kode_pt and a.no_asset=h.kode_barcode

                  left join payroll.master_biodata i on  a.kode_npk1=i.no_npk
                  left join payroll.master_biodata j on  a.kode_npk2=j.no_npk
                  left join payroll.master_biodata k on  a.kode_npk3=k.no_npk
                  left join payroll.master_biodata l on  a.kode_npk4=l.no_npk

                  left join approval m on m.no_transaksi=a.no_transaksi and m.no_npk=a.kode_npk1
                  left join approval n on n.no_transaksi=a.no_transaksi and n.no_npk=a.kode_npk2
                  left join approval o on o.no_transaksi=a.no_transaksi and o.no_npk=a.kode_npk3
                  left join approval p on p.no_transaksi=a.no_transaksi and p.no_npk=a.kode_npk4


 									WHERE a.kode_pt = '".$param['kode_pt']."'
 									AND a.no_asset = '".$param['kode_asset']."'
 									AND a.tgl_transaksi = '".$param['tgl_transaksi']."'");
 		return $query->result() ;
 	}

 	public function list_status_teknik() {
 		$query =  $this->db->query("SELECT a.*
 									FROM pabrik.master_status_teknik a");
 		return $query->result() ;
 	}

 	public function proses_operasional_teknik($param){
 		$this->db->trans_start();
    $no_transaksi = $param['kode_pt'].$param['kode_asset'].$param['tgl_transaksi'].'-2';
 		$now=date('d/m/Y');
 		$query1 = $this->db->query("DELETE 
 									FROM pabrik.transaksi_operasional_teknik
 									WHERE kode_pt = ?
 									AND no_asset = ?
 									AND tgl_transaksi = ?",
 									array($param['kode_pt'],
 									$param['kode_asset'],
 									$param['tgl_transaksi']));

		
 		for($i = 0; $i<count($param['kode_pekerjaan']) ; $i++){
 			$qty = $this->tool_model->getAmount($param['qty'][$i]);
 			$hm_awal = $this->tool_model->getAmount($param['hm_awal'][$i]);
 			$hm_akhir = $this->tool_model->getAmount($param['hm_akhir'][$i]);
 			$hasil= $this->tool_model->getAmount($param['hasil'][$i]);

 		    $query2 = $this->db->query("INSERT INTO pabrik.transaksi_operasional_teknik 
 		                                  VALUES (?, ?, ?, ?, ?, ?, ?, 
 										            ?, ?, ?, ?, ?, ?, ?, 
 										            ?, ?, ?, ?, ?, ?,?,?,?,?,?,?,?,?,?)",
 		                                  array(
 		                                  $param['kode_pt'],
 		                                  $param['kode_asset'],
 		                                  $param['tgl_transaksi'],
 		                                  $param['kode_pekerjaan'][$i],
 		                                  $param['lokasi'][$i],
 		                                  $param['tm'][$i],
 		                                  $qty,
 		                                  '-',
 		                                  $hm_awal,
 		                                  $hm_akhir,
 		                                  $param['jam_awal'][$i],
 		                                  $param['jam_akhir'][$i],
 		                                  $hasil,
 		                                  $param['total_jam'][$i],
 		                                  '2',
 		                                   $now,
 		                                   $param['bulan_tanam'][$i],
 		                                   $param['tahun_tanam'][$i],
 		                                   $param['periode_panen'][$i],
 		                                    $param['satuan'][$i],$param['kode_skb'][$i],$param['kode_barcode'][$i],null,$this->session->userdata['logged_in']['npk'],
                                        $no_transaksi,$param['kode_npk1'],$param['kode_npk2'],$param['kode_npk3'],$param['kode_npk4']));

 			$container = $param['kode_pekerjaan'][$i];
 			$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
 			'insert : setup operasional teknik | '.
 			'data : '.$container;
 			$this->master->log($string);
 		}


     //insert authorisasi
    $data['site'] = $param['kode_pt'];
    $data['modul'] = 'Transaksi Operasional Teknik';
    $data['no_transaksi']  =$no_transaksi;
    $data['url_doc'] = 'teknik/cetak_operasional_teknik/?kode_pt='.$param['kode_pt']."&kode_asset=".$param['kode_asset']."&tgl_transaksi=".$param['tgl_transaksi'];
    $data['table'] = 'pabrik.transaksi_operasional_teknik';
    $data['field'] = 'no_transaksi';

    $tingkat=1;
    $this->db->query("delete from approval where no_transaksi='".$no_transaksi."'");
    if(trim($param['kode_npk1']) !=''){
      $data['no_npk']=$param['kode_npk1'];
      $data['tingkat']=$tingkat++;
      $this->tool_model->add_approval($data);
    }
    if(trim($param['kode_npk2']) !=''){

      $data['no_npk']=$param['kode_npk2'];
      $data['tingkat']=$tingkat++;
      $this->tool_model->add_approval($data);
    }
    if(trim($param['kode_npk3']) !=''){
      $data['no_npk']=$param['kode_npk3'];
      $data['tingkat']=$tingkat++;
      $this->tool_model->add_approval($data);
    }
    if(trim($param['kode_npk4']) !=''){
      $data['no_npk']=$param['kode_npk4'];
      $data['tingkat']=$tingkat++;
      $this->tool_model->add_approval($data);
    }
    //end insert authorisasi


 		$this->db->trans_complete();
 		if ($this->db->trans_status() === FALSE) {
 		  return false;
 		}else{
 		  return true;
 		} 
 	}

 	public function hapus_operasional_teknik($param,$status){
 		$this->db->trans_start();
 		for($i = 0; $i<count($param['kode_pekerjaan']) ; $i++){
 			$query1 = $this->db->query("DELETE 
 									FROM pabrik.transaksi_operasional_teknik
 									WHERE kode_pt = ?
 									AND no_asset = ?
 									AND tgl_transaksi = ?
 									AND lokasi = ?
 									AND item_kerja = ?
 									AND jam_awal = ?
 									AND jam_akhir = ?",
 									array($param['kode_pt'],
 									$param['kode_asset'],
 									$param['tgl_transaksi'],
 									$param['kode_hiddena'][$i],
 									$param['kode_hiddenb'][$i],
 									$param['kode_hiddenc'][$i],
 									$param['kode_hiddend'][$i]));

 			$container = date($param['kode_pekerjaan'][$i]);
 			$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
 			'hapus : setup operasional teknik | '.
 			'data : '.$container;
 			$this->master->log($string);
 		}
		
 		$this->db->trans_complete();
 		if ($this->db->trans_status() === FALSE) {
 		  return false;
 		}else{
 		  return true;
 		} 
 	}

 	public function delete_operasional_teknik($param,$status){
 		$this->db->trans_start();
 		$query1 = $this->db->query("DELETE 
 									FROM pabrik.transaksi_operasional_teknik
 									WHERE kode_pt = ?
 									AND no_asset = ?
 									AND tgl_transaksi = ?",
 									array($param['kode_pt'],
 									$param['kode_asset'],
 									$param['tgl_transaksi']));

 		$container = date($param['kode_asset']);
 		$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
 		'hapus : setup operasional teknik | '.
 		'data : '.$container;
 		$this->master->log($string);
		
 		$this->db->trans_complete();
 		if ($this->db->trans_status() === FALSE) {
 		  return false;
 		}else{
 		  return true;
 		} 
 	}

 	 public function posting_teknikOpr($data,$dataDetail,&$status,&$no_trans){
        $this->db->trans_start();
        $where="";
        if(isset($data['kode_pt']) && $data['kode_pt'] !=''){
          $where .="and  a.kode_pt='".$data['kode_pt']."'";
        }
        if(isset($data['kode_asset']) && $data['kode_asset'] !=''){
          $where .="and  a.no_asset='".$data['kode_asset']."'";
        }

        if(isset($data['tgl_transaksi']) && $data['tgl_transaksi'] !=''){
          $where .="and  a.tgl_transaksi='".$data['tgl_transaksi']."'";
        }
        if(isset($data['sampaiTanggal']) && $data['sampaiTanggal'] !=''){

          $where .="and a.tgl_transaksi <= '".$data['sampaiTanggal']."'";
        }

        if(isset($data['id_posting']) && $data['id_posting'] !=''){

          $where .="and  a.id_posting = '".$data['id_posting']."'";
        }
      
        //ambil  periode akuntansi
        $query2 = $this->db->query("SELECT BULAN, TAHUN FROM accounting.setup_periode_akuntansi WHERE kode_pt = '".$data['kode_pt']."' AND status = 'YES'");
        $tahun = $query2->row('tahun');
        $bulan = $query2->row('bulan');

        //ambil nomor jurnal terakhir
        $query_nj = $this->db->query("SELECT (CASE WHEN (trim(substring(no_jurnal from 18 for 4)) IS NULL OR trim(substring(no_jurnal from 18 for 4)) = ' ') 
                                      THEN '0' ELSE trim(substring(no_jurnal from 18 for 4)) END) AS no_akhir
                                      FROM accounting.jurnal_memorial_heading
                                      WHERE trim(substring(no_jurnal from 12 for 5)) = '".$data['kode_pt']."'
                                      AND trim(substring(no_jurnal from 9 for 2)) = 'JT'
                                      AND CAST(coalesce(
                                        (CASE WHEN (trim(substring(no_jurnal from 0 for 5)) IS NULL OR trim(substring(no_jurnal from 0 for 5)) = '') 
                                        THEN '0' ELSE trim(substring(no_jurnal from 0 for 5)) 
                                        END) ,'0') as integer) = '".$query2->row('tahun')."'
                                      AND CAST(coalesce(
                                        (CASE WHEN (trim(substring(no_jurnal from 6 for 2)) IS NULL OR trim(substring(no_jurnal from 6 for 2)) = '') 
                                        THEN '0' ELSE trim(substring(no_jurnal from 6 for 2)) 
                                        END) ,'0') as integer) = '".$query2->row('bulan')."'
                                      AND status = '2'
                                      GROUP by no_akhir ORDER by no_akhir desc LIMIT 1");
      
        $no_nj = intval($query_nj->row('no_akhir'));  
        $i=1;
        $not_approved=0;
        // foreach trans teknik  yang akan d posting , transaksi pada web saja bukan desktop
        $sql = $this->db->query("select a.no_transaksi,a.tgl_posting,to_char(a.tgl_transaksi,'DD/MM/YYYY') as tgl_transaksi,a.kode_pt,a.no_asset,a.is_approved,b.nama_barang as nama_Asset
                                from pabrik.transaksi_operasional_teknik a   
                                left join inventory.master_barang b on a.kode_pt=b.kode_pt and a.no_asset=b.kode_barcode                           
                                where a.flag='2' and trim(a.id_posting) ~ '^\d+$' 
                                ".$where." group by a.kode_pt,a.no_asset,a.tgl_transaksi,a.tgl_posting,a.no_transaksi,a.is_approved,b.nama_barang");
        foreach($sql->result() as $row){
            if ($row->tgl_posting == '' || $row->tgl_posting == null){       
              //generate nomor jurnal
              $is_approved = $row->is_approved;

            if($is_approved != 't'){
              $not_approved +=1;
              $no_trans .="kode pt: ".$data['kode_pt'].", asset:".$row->nama_asset.", Tanggal:".$row->tgl_transaksi." <br>"; 
            }else if($not_approved == 0){
              $no_nj += $i;
              $no_jurnal = intval($query2->row('tahun')).'/'.str_pad(intval($query2->row('bulan')),'2','0',STR_PAD_LEFT).'/JT/'.$data['kode_pt'].'-'.str_pad($no_nj,'4','0',STR_PAD_LEFT).'.'.$this->session->userdata['logged_in']['ho_site'].'-'.$this->session->userdata['logged_in']['iduser'];

              $i++;            

              //select detail barang ttg, dengan pengecekan apakah ada kode perkiraan di master barang
              $sql2 = $this->db->query("select b.kode_perkiraan AS kode_perkiraan,
                                                  a.kode_pt, 
                                             		a.item_kerja AS kode_activity, 
                                                      'D' AS status ,
                                                      (sum(a.qty) * d.harga_satuan) as  total_harga,a.tm,a.lokasi ,
                                                       a.tm ,a.bulan_tanam,a.tahun_tanam,a.periode_panen
                                                      from pabrik.transaksi_operasional_teknik a 
                                                      left join accounting.setup_kode_activity b on a.kode_pt=b.kode_pt and a.item_kerja=b.kode_activity 
                                                      left join inventory.transaksi_fkb_heading c on a.kode_pt=c.kode_pt and a.no_skb=c.no_fkb
                                                      left join inventory.transaksi_fkb_detail d on c.kode_pt=d.kode_pt and c.no_fkb=d.no_fkb and a.kode_barcode =d.kode_barcode
                                                      where a.kode_pt='".$row->kode_pt."' and a.tgl_transaksi='".$row->tgl_transaksi."' and a.no_asset='".$row->no_asset."'
                                                      group by b.kode_perkiraan,a.item_kerja,a.kode_pt,a.lokasi,a.tm,d.harga_satuan ,
                                                       a.tm ,a.bulan_tanam,a.tahun_tanam,a.periode_panen");

              $grand_total=0;
              foreach($sql2->result() as $row2){

                if ($row2->total_harga==''){
                  $row2->total_harga=0;
                }
                $grand_total+= $row2->total_harga;
                if ($row2->kode_perkiraan ==''){
                  $status='empty_acitvity';
                  $no_trans='Trans operational teknik '.$row->kode_pt." ".$row->no_asset." ".$row->tgl_transaksi ;
                  return false;
                  
                }

                $tm_debit = $row2->tm;
                $bulan_tanam_debit = $row2->bulan_tanam;
                $tahun_tanam_debit = $row2->tahun_tanam;
                $periode_panen_debit = $this->tool_model->convertNull($row2->periode_panen);

                //insert jurnal memorial pada sisi debet
                $this->db->query("insert into accounting.jurnal_memorial_detail 
                            values 
                            ('".$data['kode_pt']."',
                              '".$no_jurnal."',
                              '101',
                              '".$row2->lokasi."',
                              '".$row2->kode_perkiraan."',
                              '".$row2->kode_activity."',
                              '".strtoupper($row2->status)."',
                              '".$row2->total_harga."',
                              '0',
                              '-'
                              ,false,
                              now(),'2','".$tm_debit."','".$bulan_tanam_debit."','".$tahun_tanam_debit."',now(),".$periode_panen_debit.")");
 
                // end insert jurnal memorial pada sisi debet

                // insert jurnal memorial pada sisi Kredit
            
              }

            // ambil kode perkiraan Kredit dari setting otomatis jurnal
              $sql3 = $this->db->query("select kode_perkiraan,kode_activity,sts from accounting.setup_otomatis_jurnal 
                                        where kode_transaksi='010' and kode_pt='".$data['kode_pt']."' and sts='K'");
              $row3 = $sql3->result();



               if ($sql3->num_rows() > 0){
                $row3 = $sql3->result();
                $row3[0]->kode_perkiraan = $row3[0]->kode_perkiraan;
                $row3[0]->kode_activity= $row3[0]->kode_activity; 
              }else{
                $status='empty_auto_jurnal';
                $no_trans="010"; 
                return false;
              }

              $tm_kredit = $row2->tm;;
 	         $bulan_tanam_kredit = $row2->bulan_tanam;
 	         $tahun_tanam_kredit = $row2->tahun_tanam;
 	         $periode_panen_kredit = $this->tool_model->convertNull($row2->periode_panen);
              $this->db->query("insert into accounting.jurnal_memorial_detail 
                            values 
                            ('".$data['kode_pt']."',
                              '".$no_jurnal."',
                              '101',
                              '".$row2->lokasi."',
                              '".$row3[0]->kode_perkiraan."',
                              '".$row3[0]->kode_activity."',
                              '".strtoupper($row3[0]->sts)."',
                              '0',
                              '".$grand_total."',
                              '-'
                              ,false,
                              now(),'2','".$tm_kredit."','".$bulan_tanam_kredit."','".$tahun_tanam_kredit."',now(),".$periode_panen_kredit.")");
          	// endinsert jurnal memorial pada sisi Kredit
              // insert jurnal heading 
               $this->db->query("insert into accounting.jurnal_memorial_heading 
                          VALUES
                          ( '".$no_jurnal."',
                            '".$data['kode_pt']."',
                            '".$bulan."',
                            '".$tahun."',
                            '101',
                            now(),
                            'OPR Teknik ".$row->kode_pt." ".$row->no_asset." ".$row->tgl_transaksi."' ,
                            'Transaksi Operasional Teknik' ,
                            false,
                            ".$grand_total." ,
                            ".$grand_total.",
                            null,
                            '".$this->session->userdata['logged_in']['npk']."',
                            now(),
                            '2',
                            'JT',
                            '1',
                            '-',
                            '-',
                            '-',
                            '-',
                            now(),
                            now(),
                            '-',
                            now(),'2')");	
 	 		 // end insert jurnal heading 

                // cek debit dan kredit
               // if ($jumlah <> $total_debet){
               //    $status='not_balance';
               //    $no_trans='Trans operational teknik '.$row->kode_pt." ".$row->no_asset." ".$row->tgl_transaksi ;
               //    return false;
               // }
              $dataPosting['kode_pt'] = $data['kode_pt'];
              $dataPosting['no_jurnal'] = $no_jurnal;
              $dataPosting['bulan'] = $bulan;
              $dataPosting['tahun'] = $tahun;
              $this->accounting_model->posting_jm($dataPosting,'');
              $this->db->query("update pabrik.transaksi_operasional_teknik set tgl_posting=now() where kode_pt='".$row->kode_pt."' and tgl_transaksi='".$row->tgl_transaksi."' and no_asset='".$row->no_asset."'");
          }
        }
        }  
        

        //apabila ada dokumen yang belum di approved

      if ($not_approved > 0 ){
        $status='waiting_approval';
        return false;
      }
        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
          return false;
        }else{
           $this->master->log('Posting TTG');
          return true;
        }
    }


      //pragma mark operasional teknik
  public function list_operasional_teknik_gr($param,$limit ='', $offset ='',$filter = 'and') {

    $where = "";
    $limitOffset = "";

    if(isset($param['search']) && $param['search'] != ''){
      $where .= " and  (upper(a.kode_pt) like '%".$param['search'] ."%'";
      $where .= " or upper(a.no_asset) like '%".$param['search'] ."%')"; 
    }

    if (isset($param['kode_pt']) && $param['kode_pt'] != ""){
      $where .= " and upper(a.kode_pt) = '".$param['kode_pt'] ."' "; 
    }

    if (isset($param['kode_asset']) &&  $param['kode_asset'] != ""){
      $where .= " and upper(a.no_asset) = '".$param['kode_asset'] ."' ";
    }

    if (isset($param['tgl_transaksi']) &&  $param['tgl_transaksi'] != ""){
      $where .= " and upper(a.tgl_transaksi) = '".$param['tgl_transaksi'] ."' ";
    }

    if ($filter == 'or'){
      if($this->session->userdata('is_admin') =='t'){
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and a.kode_pt in (".$arrayTxt.")";
      }else{
        $where .=" and a.id_posting = '".$this->session->userdata['logged_in']['npk']."'";
      }
    }

    if (isset($param['open_posting']) &&  $param['open_posting'] != ""){
            $where .= " and a.tgl_posting is  null";
        }
        
    if (($limit !='') || ($offset != '')){
      $limitOffset .="limit ".$limit." offset ".$offset;
    }
    
    $query =  $this->db->query("SELECT a.kode_pt,to_char(a.tgl_transaksi,'DD/MM/YYYY')  as tgl_transaksi, 
                  d.nama_barang,a.no_asset
                  FROM pabrik.transaksi_operasional_teknik a
                  LEFT JOIN inventory.master_barang_asset d on a.kode_pt=d.kode_pt and a.no_asset=d.kode_barcode
                  WHERE 1=1 ".$where." group by a.kode_pt,a.tgl_transaksi, 
                  d.nama_barang,a.insert_date,a.no_asset ORDER BY a.insert_date desc ".$limitOffset);
    return $query->result() ;
  }


  public function update_operasional_teknik($data){
    //insert detail & header
    $this->db->trans_start();
    $query1 = $this->db->query("UPDATE pabrik.transaksi_operasional_teknik
                                SET flag = '1'
                                WHERE kode_pt = ?
                                AND no_asset = ?
                                AND tgl_transaksi = ?",
                                array($data['kode_pt'],
                                $data['kode_asset'],
                                $data['tgl_transaksi']));



    $no_transaksi = $data['kode_pt'].$data['kode_asset'].$data['tgl_transaksi'].'-2';
    //delete approval
    $this->tool_model->delete_approval($no_transaksi);
    //end delete approval

    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'open key : trans operasional teknik | '.
    'data : '.$data['kode_asset'];
    
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

 }
