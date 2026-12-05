<?php
Class Pabrik_model extends CI_Model {
	/*paragma mark setup preventif pabrik*/
	public function model_setup_preventif_detail($data){
	    $kode_pt = $data['kode_pt'];
	    $kode_group = $data['kode_group'];
	    $where = "";
	    if ($kode_group != '') {
	    	$where  = " AND a.kode_maintenance like '%".$kode_group."%'";
	    }

	    $query = $this->db->query("SELECT a.kode_maintenance as kode_prev,
	    						a.nama_maintenance as nama_prev,
	    						b.nama_pt
	    						FROM pabrik.setup_maintenance a
	    						LEFT JOIN accounting.tperusahaan b ON a.kode_pt = b.kode_pt
	    						WHERE a.kode_pt = '".$kode_pt."'
	    						AND a.bagian = '4'"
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
	                                  '4',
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
		                            '4'));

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
	                              AND bagian = '4'",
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


	/*pragma mark setup kategori pabrik*/
	public function record_count_kategori_pabrik($filter) {
		$where = "";
		if ($filter['search'] != ""){
			$where .= " AND upper(kode_pt) like '%".$filter['search'] ."%'";
			$where .= " OR upper(kode_kategori) like'%".$filter['search'] ."%'";                
		}

		$query =  $this->db->query("SELECT * 
							      FROM pabrik.setup_kategory_heading
							      WHERE bagian = '4' ".$where);
		return $query->num_rows();
	}

	public function fetch_data_kategori_pabrik($limit, $offset, $filter) {
		$where = "";
		if ($filter['search'] != ""){
			$where .= " AND upper(kode_pt) like '%".$filter['search'] ."%'";
			$where .= " OR upper(kode_kategori) like'%".$filter['search'] ."%'";                
		}

		$query =  $this->db->query("SELECT *
						          FROM pabrik.setup_kategory_heading
						          WHERE bagian = '4' ".$where.
						          "ORDER BY kode_kategori  limit ".$limit." offset ".$offset);

		return $query->result() ;
	}

	public function model_setup_kategori_pabrik_heading($data){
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
	    						AND a.bagian ='4' ".$where);

	    return $query->result();
	}

	public function model_setup_kategori_pabrik_detail($data){
	    $kode_pt = $data['kode_pt'];
	    $kode_kategori = $data['kode_kategori'];
	    $where = "";
	    if ($kode_kategori != '*') {
	    	$where = " AND upper(a.kode_kategori) = '".strtoupper($kode_kategori)."'";
	    }
	    $query = $this->db->query("SELECT a.*,b.nama_maintenance
	    						FROM pabrik.setup_kategory_detail a
	    						LEFT JOIN pabrik.setup_maintenance b ON a.kode_pt = b.kode_pt AND a.kode_maintenance = b.kode_maintenance and b.bagian='4'
	    						WHERE a.kode_pt = '".$kode_pt."' 
	    						AND a.bagian ='4' ".$where);

	    return $query->result();
	}

	public function model_setup_pekerjaan(){
	    $query = $this->db->query("SELECT kode_kerja as kode_prev, keterangan as nama_prev
	    						FROM pabrik.setup_pekerja
	    						WHERE bagian = '4'
	    						ORDER BY kode_kerja");

	    return $query->result();
	}

	public function model_proses_setup_kategori_pabrik($param){
		$this->db->trans_start();
		$kode_pt = $param['kode_pt'];
		$kode_kategori = $param['kode_kategori'];

		$query1 = $this->db->query("DELETE FROM pabrik.setup_kategory_heading 
	                              WHERE kode_pt = ?
	                              AND kode_kategori = ?
	                              AND bagian = '4'",
	                              array($param['kode_pt'],
	                              $param['kode_kategori']));

		$query2 = $this->db->query("INSERT INTO pabrik.setup_kategory_heading 
	                                  VALUES (?,?,?,?,?)",
	                                  array($param['kode_pt'],
	                                  $param['kode_kategori'],
	                                  '4',
	                                  $param['nama_kategori'],
	                                  '-'));

		$query3 = $this->db->query("DELETE FROM pabrik.setup_kategory_detail 
	                              WHERE kode_pt = ?
	                              AND kode_kategori = ?
	                              AND bagian = '4'",
	                              array($param['kode_pt'],
	                              $param['kode_kategori']));

		for($i = 0; $i<count($param['kode']) ; $i++){
		    $query4 = $this->db->query("INSERT INTO pabrik.setup_kategory_detail 
	                                  VALUES (?,?,?,?,?,?,?,?,?)",
	                                  array($param['kode_pt'],
	                                  $param['kode_kategori'],
	                                  $param['kode'][$i],
	                                  '4',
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

	public function model_hapus_setup_kategori_pabrik($param,$status){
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
		                            '4'));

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

	public function model_delete_setup_kategori_pabrik($param,$status){
		$this->db->trans_start();
		$kode_pt = $param['kode_pt'];

		$query1 = $this->db->query("DELETE FROM pabrik.setup_kategory_heading 
	                              WHERE kode_pt = ?
	                              AND kode_kategori = ?
	                              AND bagian = '4'",
	                              array($param['kode_pt'],
	                              $param['kode_kategori']));

		$query2 = $this->db->query("DELETE FROM pabrik.setup_kategory_detail 
	                              WHERE kode_pt = ?
	                              AND kode_kategori = ?
	                              AND bagian = '4'",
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
	public function list_setup_mesin_pabrik($data,$limit ='', $offset ='',$filter = 'and') {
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
									left join inventory.master_barang_asset d on a.no_asset=d.kode_barcode and a.kode_pt=d.kode_pt 
									 where a.bagian='4' ".$where." 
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
	    							AND a.bagian = '4'"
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
		                              '4'));

		for($i = 0; $i<count($param['kode']) ; $i++){
		    $query2 = $this->db->query("INSERT INTO pabrik.setup_lokasi 
		                                  VALUES (?,?,?,?,?,?)",
		                                  array($param['kode_pt'],
		                                  $param['kode'][$i],
		                                  $param['kode_komoditi'],
		                                  '4',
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
		                            '4'));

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
	                              '4'));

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
	    						AND a.bagian = '4'");

	    return $query->result();
	}

	public function model_proses_setup_mekanik($param){
		$this->db->trans_start();

		$kode_pt = $param['kode_pt'];

		$query1 = $this->db->query("DELETE FROM pabrik.master_mekanik 
			                        WHERE kode_pt = ?
		                            AND bagian = '4'",
			                        array($param['kode_pt']));

		for($i = 0; $i<count($param['kode']) ; $i++){
		    $query2 = $this->db->query("INSERT INTO pabrik.master_mekanik 
		                                  VALUES (?,?,?,?,?)",
		                                  array($param['kode'][$i],
		                                  $param['nama'][$i],
		                                  '-',
		                                  $param['kode_pt'],
		                                  '4'));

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
		                            AND bagian = '4'",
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
		                            AND bagian = '4'",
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
	    						AND a.bagian = '4'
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
		                            AND bagian = '4'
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
		                                  '4'));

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
		                            AND bagian = '4'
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
		                            AND bagian = '4'",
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
	    						AND a.bagian = '4'");

	    return $query->result();
	}

	public function model_proses_setup_pic_timbang($param){
		$this->db->trans_start();

		$kode_pt = $param['kode_pt'];
		$query1 = $this->db->query("DELETE FROM pabrik.master_id_timbangan 
			                            WHERE kode_pt = ?
			                            AND bagian = '4'",
			                            array($param['kode_pt']));

		for($i = 0; $i<count($param['kode']) ; $i++){
		    $query2 = $this->db->query("INSERT INTO pabrik.master_id_timbangan 
		                                  VALUES (?,?,?,?)",
		                                  array($param['kode_pt'],
		                                  $param['kode'][$i],
		                                  $param['nama'][$i],
		                                  '4'));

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
		                            AND bagian = '4'",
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
		                            AND bagian = '4'",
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
	    							AND a.bagian = '4'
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
	    							to_char(a.tanggal_plan,'DD/MM/YYYY') as tgl_transaksi,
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
	    							AND a.bagian = '4'
	    							AND date(a.tanggal_plan) between '".$first_date."' AND '".$end_date."'
	    							ORDER BY a.tanggal_plan,a.no_asset");

	    return $query->result();
	}




	public function model_list_mh($data){
	    $kode_pt = $data['kode_pt'];

	    $query = $this->db->query("SELECT *
	    							FROM pabrik.setup_repair_field 
	    							WHERE kode_pt = '".$kode_pt."'
	    						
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
	    							AND a.bagian = '4'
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
	                              AND bagian = '4'",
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
	                                  	'4'));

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
	                              AND bagian = '4'",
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
	                              AND bagian = '4'",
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
	                              AND bagian = '4'",
	                              array($param['kode_pt']));

		for($i = 0; $i<count($param['kode']) ; $i++){
		    $query2 = $this->db->query("INSERT INTO pabrik.setup_repair_field 
	                                  VALUES (?,?,?,?)",
	                                  array($param['kode_pt'],
	                                  $param['kode'][$i],
	                                  $param['nama'][$i],
	                                  '4'));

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
		                            AND bagian = '4'",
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
	                              AND bagian = '4'",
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
	public function model_proses_preventif_pabrik($param){
		$this->db->trans_start();
		$kode_pt = $param['kode_pt'];
		$first_date = $param['first_date'];
	    $end_date = $param['end_date'];

		$query1 = $this->db->query("DELETE FROM pabrik.setup_plan_maintenance 
	                              WHERE kode_pt = ?
	                              AND bagian = '4'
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
	                                  VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
	                                  array($param['kode_asset'][$i],
	                                  	$param['kode_maintenance'][$i],
	                                  	$param['tgl_plan'][$i],
	                                  	$param['status_maintenance'][$i],
	                                  	'4',
	                                  	$param['nama_asset'][$i],
	                                  	$param['hour'][$i],
	                                  	$param['man'][$i],
	                                  	$param['tgl_realisasi'][$i],
	                                  	'-1',
	                                  	NULL,
	                                  	$param['kode_pt'],'now()',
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

	public function model_hapus_preventif_pabrik($param,$status){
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
	                              AND bagian = '4'",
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

	public function model_delete_preventif_pabrik($param,$status){
		$this->db->trans_start();
		$kode_pt = $param['kode_pt'];

		$query1 = $this->db->query("DELETE FROM pabrik.transaksi_perbaikan_alat 
	                              WHERE kode_pt = ?
	                              AND no_fpb = ?
	                              AND no_asset = ?
	                              AND hm = ?
	                              AND date(tgl_transaksi) = ?
	                              AND bagian = '4'",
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
	                              AND bagian = '4'",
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
	                                  	'2',
	                                  	NULL,
	                                  	'4'));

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
	                              AND bagian = '4'",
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
	                              AND bagian = '4'",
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

		$query =  $this->db->query("SELECT * from pabrik.setup_kategory_heading where bagian='4' ".$where);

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
									left join pabrik.setup_maintenance b on a.kode_maintenance = b.kode_maintenance and a.kode_pt=b.kode_pt where a.bagian='4' ".$where);

		return $query->result() ;
	}

	public function list_kode_maintenance($data) {
		$where = "";
        
        if (isset($data['kode_pt']) && $data['kode_pt'] != ""){
          $where .=" and kode_pt='".$data['kode_pt']."'";
        }


		$query =  $this->db->query("SELECT * from pabrik.setup_maintenance where bagian='4' ".$where);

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
                      and tgl_status='".$data['tanggal']."'");
    	$this->db->query("insert into pabrik.setup_mesin_heading 
                      VALUES
                      ('".$data['no_asset']."',
                        '4',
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
                            '".$dataDetail['end'][$i]."','1','1','','4',now(),'".$data['kode_pt']."','".$dataDetail['status_prior'][$i]."')");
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

    public function setup_mesin_detail_delete($data){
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

	    $this->db->query("delete from pabrik.setup_mesin_detail where bagian='4' and kode_maintenance='".$data['kode_maintenance']."' and no_asset='".$data['no_asset']."' and kode_pt='".$data['kode_pt']."'");
	    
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
                                WHERE a.bagian='4' and a.kode_pt = '".$data['kode_pt']."' and a.no_asset='".$data['no_asset']."'");

    return $query->result();
  }

  public function setupMesinDelete($data){
      $kode_pt = $data['kode_pt'];
      $no_asset = $data['no_asset'];
      
      $this->db->trans_start();
      $this->db->query("delete from pabrik.setup_mesin_heading where no_asset='".$no_asset."' and kode_pt='".$kode_pt."' and bagian='4'");
      $this->db->query("delete from pabrik.setup_mesin_detail where no_asset='".$no_asset."' and kode_pt='".$kode_pt."' and bagian='4'");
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

      
       //ambil hari libur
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
      	   if($periode !='0' ){
	      	   $count_plan = $selisih / $periode;
	      	   $count = floor($count_plan);

	      	   // cheeeeeeeeeeeeeeeeeeeeeeeeeerssssssssss
		       // proses tanggal plan sesuai periode	
	      	   $tanggal_awal = $this->tool_model->convertDateYYMMDD($data['tanggal']);
	      	   $libur=0;
	      	   $tanggal_akhir_plan = $tanggal_awal;
	      	   for ($j=0; $j < $count  ; $j++) {     
	    	   	  
					 $tgl_plan = date('Y-m-d', strtotime($tanggal_awal. ' + '.$periode.' days'));

					// // cek hari libur
					 for ($x=0 ; $x < $periode  ; $x++ ) { 
					 	$tgl_pembanding = date('Y-m-d', strtotime($tanggal_awal. ' + '.$x.' days'));
						if (in_array($tgl_pembanding." 00:00:00", $hari_libur)){
							$libur++;
						}
					 }
					// //tambahkan hari libur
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
										  '".$tgl_insert_plan."','4','".$data['nama_asset']."',
										  '".$data['kode_pt']."',now(),'".$dataDetail['status_prior'][$i]."') ");
				    }
				    $tanggal_akhir_plan = $tgl_plan;

	      	   }
	      
	      	   $tg = explode("-", $tanggal_akhir_plan);
	      	   $tgl_insert_plan_akhir = $tg[2]."/".$tg[1]."/".$tg[0];
	      	   $tgl_plan_akhir = $tgl_insert_plan_akhir;
	      	   // /query update tgl_plan akhir setup mesin detail
	      	   $this->db->query("update pabrik.setup_mesin_detail set tanggal_plan = '".$tgl_plan_akhir."' where kode_pt='".$data['kode_pt']."' 
	      	   					 and no_asset='".$data['no_asset']."' and kode_maintenance='".$dataDetail['kode'][$i]."'");
	      	   
	     	}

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
  	  					AND tanggal_plan > '".$data['tgl_reschedule']."' and bagian='4'");
  	   $this->db->query("update pabrik.setup_mesin_detail set tanggal_plan = '".$data['tgl_reschedule']."' where kode_pt='".$data['kode_pt']."' 
      	   					 and no_asset='".$data['no_asset']."' and bagian='4'  ");
      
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
  	  					where kode_pt='".$data['kode_pt']."' and no_asset='".$data['no_asset']."' and bagian='4'");
  	  
      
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
                            ,'".$dataDetail['item_pekerjaan'][$i]."',".$dataDetail['qty'][$i].",".$data['nilai_hm'].",now(),'4')");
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
	    if(isset($data['kode_pt']) && $data['kode_pt'] !=''){
	      if (strlen($where) == 0){
	        $where .=' where ';
	      }else{
	        $where .=' and ';
	      }
	      $where .="kode_pt='".$data['kode_pt']."'";
	    }
	    if(isset($data['kode_asset']) && $data['kode_asset'] !=''){
	      if (strlen($where) == 0){
	        $where .=' where ';
	      }else{
	        $where .=' and ';
	      }
	      $where .="no_asset='".$data['kode_asset']."'";
	    }
	    if(isset($data['kode_skb']) && $data['kode_skb'] !=''){
	      if (strlen($where) == 0){
	        $where .=' where ';
	      }else{
	        $where .=' and ';
	      }
	      $where .="no_fpb='".$data['kode_skb']."'";
	    }

	    if(isset($data['tanggal']) && $data['tanggal'] !=''){
	      if (strlen($where) == 0){
	        $where .=' where ';
	      }else{
	        $where .=' and ';
	      }
	      $where .="tgl_transaksi='".$data['tanggal']."'";
	    }
	    if(isset($data['nilai_hm']) && $data['nilai_hm'] !=''){
	      if (strlen($where) == 0){
	        $where .=' where ';
	      }else{
	        $where .=' and ';
	      }
	      $where .="hm='".$data['nilai_hm']."'";
	    }

	    $this->db->query("delete from pabrik.transaksi_oil_bbm ".$where);
	    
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
	    if(isset($data['kode_pt']) && $data['kode_pt'] !=''){
	      if (strlen($where) == 0){
	        $where .=' where ';
	      }else{
	        $where .=' and ';
	      }
	      $where .="kode_pt='".$data['kode_pt']."'";
	    }
	    if(isset($data['kode_oil']) && $data['kode_oil'] !=''){
	      if (strlen($where) == 0){
	        $where .=' where ';
	      }else{
	        $where .=' and ';
	      }
	      $where .="kode_oil='".$data['kode_oil']."'";
	    }
	    
	    $this->db->query("delete from pabrik.setup_oil_bbm where kode_oil='".$data['kode_oil']."' and kode_pt='".$data['kode_pt']."'");
	    
	    $this->db->trans_complete();
	    if ($this->db->trans_status() === FALSE) {

	      return false;
	    }else{
	      return true;
	       $this->master->log('delete setup oli');
	      
	    }
    }

    	public function list_prioritas() {
		$query =  $this->db->query("SELECT * from pabrik.setup_prioritas");

		return $query->result() ;
	}


  // pragma mark trans suplier
  public function model_master_suplier($data){
      $query = $this->db->query("SELECT	A .*, b.kelas as kelasnya, b.max_dura,a1.nama as nama_npk1,
								a2.nama as nama_npk2
								 FROM pabrik.master_suplier A
								 LEFT JOIN pabrik.kelas_suplier b ON A .kelas = b.id_kelas
								 LEFT JOIN payroll.master_biodata a1 on a.kode_npk1 = a1.no_npk
								 LEFT JOIN payroll.master_biodata a2 on a.kode_npk2 = a2.no_npk
                                 WHERE a.kode_pt = '".$data['kode_pt']."'
                                 ORDER BY kode_suplier");

      return $query->result() ;
  }
    public function model_get_suplier($data){
      $query = $this->db->query("SELECT	* from sales.master_transportir
                                 WHERE kode_pt = '".$data['kode_pt']."'
                                 ORDER BY kode_transportir");

      return $query->result() ;
  }
  public function model_master_harga($data){
      $query = $this->db->query("SELECT a.*,
      							a1.nama as nama_npk1,
								a2.nama as nama_npk2,
								to_char(a.tgl,'DD/MM/YYYY') as tgl
								From pabrik.setup_harga a
								LEFT JOIN payroll.master_biodata a1 on a.kode_npk1 = a1.no_npk
								LEFT JOIN payroll.master_biodata a2 on a.kode_npk2 = a2.no_npk
                                WHERE a.kode_pt = '".$data['kode_pt']."' AND a.lokasi='".$data['lokasi']."'
                                order by a.tgl desc
                                ");

      return $query->result() ;
  }

 public function model_cek_harga($data){
      $query = $this->db->query("SELECT a.*,  to_char(a.tgl,'DD/MM/YYYY') as tgl, b.pot_wajib, b2.lokasi FROM pabrik.setup_harga a
      							LEFT JOIN pabrik.master_potongan b ON a.kode_pt = b.kode_pt
      							LEFT JOIN pabrik.master_potongan b2 on a.lokasi = b2.lokasi
                                WHERE a.kode_pt = '".$data['kode_pt']."' AND a.lokasi='".$data['lokasi']."' and a.is_approved='t' ORDER by a.tgl desc
                                ");

      return $query->result() ;
  }

   public function model_proses_suplier($param){
    $this->db->trans_start();

    

    for($i = 0; $i<count($param['kode']) ; $i++){
    	$query1 = $this->db->query("DELETE FROM pabrik.master_suplier 
                                  WHERE kode_pt = ? 
                                  and kode_suplier = ?
                                  ",
                                  array($param['kode_pt'],$param['last_data'][$i]
                                  ));
        $query2 = $this->db->query("INSERT INTO pabrik.master_suplier 
                                  VALUES (?,?,?,?,?,?,?,?)",
                                  array($param['kode_pt'],
                                  $param['kode'][$i],
                                  $param['name'][$i],
                                  $param['telpon'][$i],
                                  $param['alamat1'][$i],
                                  $param['rendeman'][$i],
                                  '2',
                                  'now()'));

      $container = $param['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : setup master suplier pabrik | '.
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

   public function model_update_suplier($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode']) ; $i++){
      $query1 = $this->db->query("UPDATE pabrik.master_suplier 
                                SET flag = '1'
                                WHERE kode_pt = ?
                                AND kode_suplier = ? ",
                                array($param['kode_pt'],
                                $param['kode'][$i]));

      $container = $param['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'batal-simpan : setup master suplier pabrik| '.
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

  public function model_delete_suplier($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode']) ; $i++){
      $query1 = $this->db->query("DELETE FROM pabrik.master_suplier 
                                    WHERE kode_pt = ?
                                    AND kode_suplier = ?",
                                    array(
                                    $param['kode_pt'],
                                    $param['kode'][$i]));

      $container = $param['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'delete : setup master suplier pabrik | '.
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


  // pragma mark trans suplier
  public function model_master_mobil($data){
      $query = $this->db->query("SELECT * FROM pabrik.master_mobil 
                                WHERE kode_pt = '".$data['kode_pt']."' AND kode_suplier = '".$data['kode_suplier']."' 
                                ORDER BY kode_suplier asc");

      return $query->result() ;
  }

  public function model_proses_mobil($param){
    $this->db->trans_start();

    for($i = 0; $i<count($param['no_pol']) ; $i++){

    	$query1 = $this->db->query("DELETE FROM pabrik.master_mobil 
                                  WHERE kode_pt = ? 
                                  and kode_suplier = ?
                                  and no_pol = ?",
                                  array($param['kode_pt'],$param['kode_suplier'],$param['last_data'][$i]
                                  ));

    	$cek_Mobil = $this->db->get_where('pabrik.master_mobil', array('kode_pt' => $param['kode_pt'], 'kode_suplier' => $param['kode_suplier'], 'no_pol' => $param['no_pol'][$i]));

    	if($cek_Mobil->num_rows() > 0) {
    		$status="duplicate";
    		return false;
    	} else {

    		$query2 = $this->db->query("INSERT INTO pabrik.master_mobil 
                                  VALUES (?,?,?,?,?,?,?)",
                                  array($param['kode_pt'],
                                  $param['kode_suplier'],	
                                  $param['no_pol'][$i],
                                  $param['keterangan'][$i],
                                  $this->session->userdata['logged_in']['npk'],
                                  'now()',
                                  '2'));

		      $container = $param['no_pol'][$i];
		      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
		      'insert : setup master mobil pabrik | '.
		      'data : '.$container;
		      $this->master->log($string);
    	}
    }

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

   public function model_update_mobil($param){
    $this->db->trans_start();

    for($i = 0; $i<count($param['no_pol']) ; $i++){
      $query1 = $this->db->query("UPDATE pabrik.master_mobil 
                                SET flag = '1'
                                WHERE kode_pt = ?
                                AND kode_suplier = ? 
                                AND no_pol = ? ",
                                array($param['kode_pt'],
                                $param['kode_suplier'],
                                $param['no_pol'][$i]));

      $container = $param['no_pol'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'batal-simpan : setup master mobil pabrik| '.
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

  public function model_delete_mobil($param){
    $this->db->trans_start();

    for($i = 0; $i<count($param['no_pol']) ; $i++){
      $query1 = $this->db->query("DELETE FROM pabrik.master_mobil 
                                    WHERE kode_pt = ?
                                    AND kode_suplier = ? 
                                    AND no_pol = ?",
                                    array(
                                    $param['kode_pt'],
                                    $param['kode_suplier'],
                                    $param['no_pol'][$i]));

      $container = $param['no_pol'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'delete : setup master mobil pabrik | '.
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

  public function model_last_tiket($param){
  	$this->db->trans_start();
      $query = $this->db->query("SELECT (CASE WHEN (trim(substring(notiket from 7 for 4)) IS NULL OR trim(substring(notiket from 7 for 4)) = ' ') 
                                THEN '0' ELSE trim(substring(notiket from 7 for 4)) END) AS no_akhir
                                FROM pabrik.transaksi_timbangan
                                WHERE trim(substring(notiket from 12 for 5)) = '".$param['kode_pt']."'
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(notiket from 21 for 4)) IS NULL OR trim(substring(notiket from 21 for 4)) = '') 
                                  THEN '0' ELSE trim(substring(notiket from 21 for 4)) 
                                  END) ,'0') as integer) = date_part('year', now())
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(notiket from 18 for 2)) IS NULL OR trim(substring(notiket from 18 for 2)) = '') 
                                  THEN '0' ELSE trim(substring(notiket from 18 for 2)) 
                                  END) ,'0') as integer) = date_part('month', now())
                                AND id_posting = '".$this->session->userdata['logged_in']['npk']."'
                                group by notiket 
                                order by notiket desc LIMIT 1");
      $this->db->trans_complete();
      return $query->result();
  }
  public function get_timbangan($data){
  	$data['notiket'] = str_replace('_','/',$data['notiket']);
	$query = $this->db->query("SELECT a.*,
								a1.nama as npk1,
								a2.nama as npk2,
								a3.nama as npk3,
								b.nama_suplier as nama_suplier,
								fr.nama_pt
								From pabrik.transaksi_timbangan a
								LEFT JOIN payroll.master_biodata a1 on a.kode_npk1 = a1.no_npk
								LEFT JOIN payroll.master_biodata a2 on a.kode_npk2 = a2.no_npk
								LEFT JOIN payroll.master_biodata a3 on a.kode_npk3 = a3.no_npk
								LEFT JOIN pabrik.master_suplier b on a.spb_supplier = b.kode_suplier
								and b.kode_pt=a.kode_pt
								LEFT JOIN accounting.tperusahaan fr on a.lokasi_buah = fr.kode_pt
								where a.kode_pt = '".$data['kode_pt']."' and a.notiket ='".$data['notiket']."'  LIMIT 1
							");
						
	return $query->result();
  }

  public function model_get_cctv(){
  	$query = $this->db->query("SELECT * FROM pabrik.setup_cctv");
  	return $query->result();
  }
  public function model_supplier_list($param){
		$query = $this->db->query("SELECT a.kode_pt,a.kode_suplier,a.nama_suplier,a.subsidi,b.max_dura
								FROM pabrik.master_suplier a
								LEFT JOIN pabrik.kelas_suplier b ON a.kelas = b.id_kelas
								WHERE a.kode_pt = '".$param['kode_pt']."' and a.is_approved='t'");
		return $query->result();
	}
  public function model_spb_list($param){
		$query = $this->db->query("SELECT a.kode_pt,a.no_sj,a.npk_supir,a.no_mobil, b.nama as nama_supir
								FROM sales.transaksi_sj_heading a
								LEFT JOIN payroll.master_biodata b on a.npk_supir = b.no_npk
								WHERE a.status='t'");
		return $query->result() ;
	}
	public function model_tiket_list($data){
		$query = $this->db->query("SELECT notiket FROM pabrik.transaksi_timbangan group by notiket ORDER BY notiket
								");
		return $query->result();
	}
	public function model_noadj_list($data){
		$query = $this->db->query("SELECT noadjust FROM pabrik.adjustment_heading group by noadjust ORDER BY noadjust
								");
		return $query->result();
	}
	public function model_persen_dura($param){
		$pembulatan = floor($param['tandan_dura']);
		$query = $this->db->query("SELECT * from pabrik.setup_rendeman WHERE bjr='".$pembulatan."'");
		return $query->result();
	}
	public function model_persen_bjr($param){
		$pembulatan = floor($param['tandan_bjr']);
		$query = $this->db->query("SELECT * from pabrik.setup_rendeman WHERE bjr='".$pembulatan."'");
		return $query->result();
	}
	public function record_count_list_timbangan($filter){
		$where = "";

		if ($filter['search'] != ""){
			$where .= " AND upper(b.kode_pt) like '%".$filter['search'] ."%'";
			$where .= " OR upper(a.notiket) like'%".$filter['search'] ."%'";                 
		}

		if ($this->session->userdata['session_hak']['is_admin'] != 't'){
			$where .= " AND a.id_posting='".$this->session->userdata['logged_in']['npk']."'" ;
		}

		$query =  $this->db->query("SELECT * 
			      FROM pabrik.transaksi_timbangan a
			      INNER JOIN accounting.tperusahaan b on a.kode_pt=b.kode_pt
			      WHERE 1=1 
			      AND a.tgl_posting is null ".$where);
		return $query->num_rows();

	}
	public function fetch_data_list_timbangan($limit="", $offset="", $filter){
		$where = "";
		 $limitOffset = "";
		if ($filter['search'] != ""){
		  	$where .= " AND upper(b.kode_pt) like '%".$filter['search'] ."%'";
			 $where .= " OR upper(a.notiket) like'%".$filter['search'] ."%'";
			              
		}

		if ($filter['date'] == "") {
		  	$filter['date'] = date('Y-m-d');
		}

		if ($this->session->userdata['session_hak']['is_admin'] != 't'){
		  	$where .= " AND a.id_posting='".$this->session->userdata['logged_in']['npk']."'" ;
		}

		if (($limit !='') || ($offset != '')){
          $limitOffset .="limit ".$limit." offset ".$offset;
        }
		$query =  $this->db->query("SELECT 
		          a.kode_pt,
		          a.notiket,
		          to_char(a.tgl,'DD-MM-YYYY') as tanggal,
		          b.nama_pt
		          FROM pabrik.transaksi_timbangan a
		          INNER JOIN accounting.tperusahaan b on a.kode_pt=b.kode_pt
		          WHERE 1=1
		          AND a.flag <> 'true' ".$where.
		          "ORDER BY tgl desc   ".$limitOffset);

		return $query->result();
	}

	public function model_update_timbangan($param){
		$this->db->trans_start();

		$kueri = $this->db->query("update pabrik.transaksi_timbangan set flag='1' WHERE kode_pt='".$param['kode_pt']."' AND notiket='".$param['no_tiket']."'");
		//return $kueri->result();

		$container = $param['no_tiket'];
      	$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      	'Edit : timbang '.$param['no_tiket'];
      	$this->master->log($string);

		$this->db->trans_complete();
		if($this->db->trans_status() === false)
			{ return false; }
		else
			{ return true; }
	}

	public function model_delete_timbangan($param){
		$this->db->trans_start();

		$kueri = $this->db->query("DELETE FROM pabrik.transaksi_timbangan WHERE kode_pt='".$param['kode_pt']."' AND notiket='".$param['no_tiket']."'");

		$container = $param['no_tiket'];
      	$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      	'hapus : timbang '.$param['no_tiket'];
      	$this->master->log($string);

		$this->db->trans_complete();
		if($this->db->trans_status() === false)
			{ return false; }
		else
			{ return true; }
	}
 	public function model_proses_timbangan($param){
  		$this->db->trans_start();
  		
  		$query1 = $this->db->query("DELETE from pabrik.transaksi_timbangan WHERE kode_pt='".$param['kode_pt']."' AND notiket='".$param['no_tiket']."' ");
  		$query2 = $this->db->query("INSERT into pabrik.transaksi_timbangan
  									VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
  									array($param['kode_pt'],
  										$param['no_tiket'],
  										$param['lokasi'],
  										$param['spb_supplier'],
  										$param['tanggal'],
  										$param['no_kendaraan'],
  										$param['nm_supir'],
  										$param['jam_masuk'],
  										$param['jam_keluar'],
  										$param['bruto'],
  										$param['tarra'],
  										$param['potongan'],
  										$param['netto'],
  										$param['jml_tandan'],
  										$param['pot_wajib'],
  										$param['pot_pasir'],
  										$param['pot_air'],
  										'0', //pot bjr
  										$param['pot_dura'],
  										$param['tkai_pjng'],
  										$param['tot_pot'],
  										$param['id_posting'],
  										null,
  										'0',
  										'0',
  										'0',
  										null,
  										'2',
  										'now()',
  										$param['tot_weight'],
  										$param['keterangan'],
  										$param['foto_masuk1'],
  										'f',
  										$param['mentah'],
  										$param['foto_keluar1'],
  										$param['foto_masuk2'],
  										$param['foto_keluar2'],
  										$param['jml_tandan_mentah'],
  										$param['jml_tandan_dura'],
  										$param['lokasi_buah'],
  										$param['harga'],
  										'f',
  										$param['subsidi_harga'],
  										$param['rendeman_suplier'],
  										$param['optionTipe']
  										));
  		$query0 = $this->db->query("UPDATE sales.transaksi_sj_heading set status='f' WHERE no_sj='".$param['spb_supplier']."'");
  		$this->db->trans_complete();
	 if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
	}
	public function model_update_supplier($param){
		$this->db->trans_start();

		$kueri = $this->db->query("update pabrik.master_suplier set flag='1' WHERE kode_pt='".$param['kode_pt']."'");
		//return $kueri->result();
		$this->db->trans_complete();
		if($this->db->trans_status() === false)
			{ return false; }
		else
			{ return true; }
	}
	public function model_delete_supplier($param){
		$this->db->trans_start();

		for ($i=0; $i<count($param['kode']); $i++) { 
			$kueri = $this->db->query("DELETE from pabrik.master_suplier WHERE
										kode_pt=? AND kode_suplier=?",
										array($param['kode_pt'],
											 $param['kode'][$i]	
											));
		}
		
		$this->db->trans_complete();
		if($this->db->trans_status()=== FALSE){
			return FALSE;
		}else
			{ return true; }
	}
	public function model_proses_supplier($param){
		$this->db->trans_start();

    for($i = 0; $i<count($param['kode_hidden']); $i++){

    		$unik = '089';
			$no_trx = $param['kode_pt'].'-'.$param['kode'][$i].'-'.$unik;

    		
		 		// $query = $this->db->query("SELECT is_approved from pabrik.master_suplier where kode_pt ='".$param['kode_pt']."'  and kode_suplier='".$param['kode'][$i]."'");
				//if($query->num_rows() > 0 )
				//{
    	$query1 = $this->db->query("DELETE FROM pabrik.master_suplier 
                                  WHERE kode_pt ='".$param['kode_pt']."' and kode_suplier='".$param['kode_hidden'][$i]."' 
                                  ");
        $query2 = $this->db->query("INSERT INTO pabrik.master_suplier 
                                      VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                                      array($param['kode_pt'],
                                      $param['kode'][$i],
                                      $param['name'][$i],
                                      $param['telpon'][$i],
                                      $param['alamat1'][$i],
                                      $param['alamat2'][$i],
                                      $param['npwp'][$i],
                                      '2',
                                      $param['up'][$i],
                                      $param['bayar1'][$i],
                                      $param['bayar2'][$i],
                                      $this->session->userdata['logged_in']['npk'],
                                      $param['norek'][$i],
                                      $param['namarek'][$i],
                                      'now()',
                                      $param['sumber'][$i],'f',
                                      '0',
                                      $param['subsidi'][$i],
                                      $param['kelas'][$i],
                                      $param['ptkp'][$i],
                                      $param['kode_npk1'][$i],
                                      $param['kode_npk2'][$i],
                                      $this->session->userdata['logged_in']['npk'],
                                      $param['status'][$i],
                                      $no_trx
                                      ));

				      $container = $param['kode'][$i];
				      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
				      'insert : setup master supplier | '.
				      'data : '.$container;
				      $this->master->log($string);
      	//insert authorisasi
				    $param['site'] = $param['kode_pt'];
				    $param['modul'] = 'Setup supplier';
				    $param['no_transaksi']  = $no_trx;
				    $param['url_doc'] = 'pabrik/cetak_supplier/'.$param['site'].'/'.str_replace('/','_',$no_trx);
				    $param['table'] = 'pabrik.master_suplier';
				    $param['field'] = 'no_trx';

				    $tingkat=1;
				    $this->db->query("delete from approval where no_transaksi='".$no_trx."'");
				 
				    if(trim($param['kode_npk1'][$i]) !=''){
				        $param['no_npk']=$param['kode_npk1'][$i];
				        $param['tingkat']=$tingkat++;
				        $this->tool_model->add_approval($param);
				      }
				      if(trim($param['kode_npk2'][$i]) !=''){

				        $param['no_npk']=$param['kode_npk2'][$i];
				        $param['tingkat']=$tingkat++;
				        $this->tool_model->add_approval($param);
				      }
				       if(trim($this->session->userdata['logged_in']['npk']) !=''){

				        $param['no_npk']=$this->session->userdata['logged_in']['npk'];
				        $param['tingkat']=$tingkat++;
				        $this->tool_model->add_approval($param);
				      }
   				 //}
		}

	    $this->db->trans_complete();
	    if ($this->db->trans_status() === FALSE) {
	      return false;
	    }else{
	      return true;
	    } 


	}

	public function record_count_stok_opname($filter) {
    	$where = "";
	      if ($filter['search'] != ""){
	        $where .= " AND upper(b.kode_pt) like '%".$filter['search'] ."%'";
	        $where .= " OR upper(a.kode_stok_opname) like'%".$filter['search'] ."%'";                
	      }

	      if($this->session->userdata('is_admin') =='t'){
	        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
	        $where .= " and a.kode_pt in (".$arrayTxt.")";
	      }else{
	        $where .=" and a.id_posting = '".$this->session->userdata['logged_in']['npk']."'";
	      }

	      if ($filter['date'] == "") {
	        $filter['date'] = date('Y-m-d');
	      }

	      $query =  $this->db->query("SELECT * 
	              FROM pabrik.transaksi_stok_opname a
	              INNER JOIN accounting.tperusahaan b on a.kode_pt=b.kode_pt
	              WHERE  kode_stok_opname IS NOT NULL ".$where);
	      return $query->num_rows();
  	}

  	public function fetch_data_stok_opname($limit, $offset, $filter) {
	    $where = "";
	    if ($filter['search'] != ""){
	      $where .= " AND upper(b.kode_pt) like '%".$filter['search'] ."%'";
	      $where .= " OR upper(a.kode_stok_opname) like'%".$filter['search'] ."%'";                
	    }

	    if ($filter['date'] == "") {
	      $filter['date'] = date('Y-m-d');
	    }

	    if($this->session->userdata('is_admin') =='t'){
	      $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
	      $where .= " and a.kode_pt in (".$arrayTxt.")";
	    }else{
	      $where .=" and a.id_posting = '".$this->session->userdata['logged_in']['npk']."'";
	    }

	    $query =  $this->db->query("SELECT 
	              a.kode_pt,
	              a.kode_stok_opname,
	              a.tgl_stok_opname,
	              a.jenis_produk,
	              a.stok_1,
	              a.stok_2,
	              a.stok_3,
	              b.nama_pt 
	              FROM pabrik.transaksi_stok_opname a
	              INNER JOIN accounting.tperusahaan b on a.kode_pt=b.kode_pt
	              WHERE  kode_stok_opname IS NOT NULL ".$where.
	              "ORDER BY tgl_stok_opname desc limit ".$limit." offset ".$offset);

	    return $query->result() ;
  	}

  	public function model_last_stock_opname($site_id){
      $this->db->trans_start();
      $query = $this->db->query("SELECT (CASE WHEN (trim(substring(kode_stok_opname from 5 for 3)) IS NULL 
      							OR trim(substring(kode_stok_opname from 5 for 3)) = '')THEN '0' 
      							ELSE trim(substring(kode_stok_opname from 5 for 3)) END) AS no_akhir
                                FROM pabrik.transaksi_stok_opname
                                WHERE trim(substring(kode_stok_opname from 9 for 5)) = '".$site_id."'
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(kode_stok_opname from 15 for 2)) IS NULL 
                                  	OR trim(substring(kode_stok_opname from 15 for 2)) = '') 
                                  THEN '0' ELSE trim(substring(kode_stok_opname from 15 for 2)) 
                                  END) ,'0') as integer) = date_part('month', now())
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(kode_stok_opname from 18 for 4)) IS NULL 
                                  	OR trim(substring(kode_stok_opname from 18 for 4)) = '') 
                                  THEN '0' ELSE trim(substring(kode_stok_opname from 18 for 4)) 
                                  END) ,'0') as integer) = date_part('year', now())
								AND id_posting = '".$this->session->userdata['logged_in']['npk']."' group by kode_stok_opname order by kode_stok_opname DESC limit 1");
      $this->db->trans_complete();

      $json = array();
      foreach ($query->result() as $row) {
          $json[] = array("no_akhir"=>$row->no_akhir);
      }

      $sopData = array('sopData'=>$json);
      print json_encode($sopData);
  }

	public function model_proses_setup_stok_awal_detail($param){

		$this->db->trans_start();
		$kode_pt = $param['kode_pt'];
		$tanggal = $param['tanggal'];
		$stok_awal_cpo = $this->tool_model->getAmount($param['stok_awal_cpo']);
		$stok_awal_kernel = $this->tool_model->getAmount($param['stok_awal_kernel']);
		$stok_awal_tbs_jjg = $this->tool_model->getAmount($param['stok_awal_tbs_jjg']);
		$stok_awal_tbs_kg = $this->tool_model->getAmount($param['stok_awal_tbs_kg']);
		$is_edit = $param['is_edit'];
		if($is_edit == '0') {
			$query = $this->db->query("INSERT INTO pabrik.master_stok_produksi 
	                                  VALUES (?,?,?,?,?,?,?,?,?,?,?,?)",
	                                  array($kode_pt,
	                                  		$stok_awal_cpo,
	                                  		$stok_awal_kernel,
	                                  		'0',
	                                  		'0',
	                                  		'0',
	                                  		'0',
	                                  		'0',
	                                  		'0',
	                                  		$tanggal,
	                                  		'0',
	                                  		'0'));
			$aksi = 'insert : setup stok awal produksi | ';
		} else {
			$query = $this->db->query("UPDATE pabrik.master_stok_produksi 
											SET stok_awal_cpo='".$stok_awal_cpo."', 
												stok_awal_kernel='".$stok_awal_kernel."',
												stok_awal_tbs_jjg='".$stok_awal_tbs_jjg."',
												stok_awal_tbs_kg='".$stok_awal_tbs_kg."'
										WHERE kode_pt = '".$kode_pt."'");
			$aksi = 'update : setup stok awal produksi | ';
		}

		$container = $tanggal;
		$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
		$aksi.
		'data : '.$container;
		$this->master->log($string);
		

		$this->db->trans_complete();
		if ($this->db->trans_status() === FALSE) {
		  return false;
		}else{
		  return true;
		} 
	}

	public function model_delete_stok_awal($param){
	    $this->db->trans_start();

	      $query1 = $this->db->query("DELETE FROM pabrik.master_stok_produksi 
	                                    WHERE kode_pt = ?
	                                    AND tgl_stok_awal = ?",
	                                    array(
	                                    $param['kode_pt'],
	                                    $param['tanggal']));

	      $container = $param['tanggal'];
	      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
	      'delete : stok awal produksi | '.
	      'data : '.$container;
	      $this->master->log($string);
	    

	    $this->db->trans_complete();
	    if ($this->db->trans_status() === FALSE) {
	      return false;
	    }else{
	      return true;
	    } 
	  }

	public function model_proses_stok_opname($param){
	    $this->db->trans_start();
	    $kode_stok_opname = $param['kode_stok_opname'];
	    $kode_pt = $param['kode_pt'];
	    $tanggal = $param['tanggal'];
	    $tgl_akhir_opname = $param['tgl_akhir_opname'];
	    $jenis_produk = $param['jenis_produk'];
	    $stok1 = $param['stok1'];
	    $stok1_jjg = $param['stok1_jjg'];
	    $stok1_bjr = $param['stok1_bjr'];
	    $stok2 = $param['stok2'];
	    $stok2_jjg = $param['stok2_jjg'];
	    $stok2_bjr = $param['stok2_bjr'];
	    $stok3 = $param['stok3'];
	    $stok3_jjg = $param['stok3_jjg'];
	    $stok3_bjr = $param['stok3_bjr'];
	    $spb = $param['spb_hari_ini'];
	    $sisa_kmrn = $param['sisa_tbs_kmrn'];
	    $sisa_kmrn_jjg = $param['sisa_tbs_kmrn_jjg'];
	    $sisa_kmrn_bjr = $param['sisa_tbs_kmrn_bjr'];
	    $user_npk = $this->session->userdata['logged_in']['npk'];
	    $ket1 = $param['keterangan1'];
	    $ket2 = $param['keterangan2'];
	    $ket3 = $param['keterangan3'];
	    $reset_stok = $param['reset_stok'];
	    $filename = $param['filename'];
	    $oker = $param['oker'];
		$hour = $param['hour'];
		$kap_olah = $param['kap_olah'];
		$tbs_now = $param['tbs_now']; 
	    $is_edit = $param['is_edit'];

	    if($is_edit == '1') {
	    	$load_data = $this->db->get_where('pabrik.transaksi_stok_opname', array('kode_pt' => $kode_pt, 'kode_stok_opname' => $kode_stok_opname));
	    	$filename1 = $load_data->row()->filename;

	    	if($filename == '') {
	    		$filename = $filename1;
	    	} else {
	    		$filename = $filename;
	    	}

	    	$query = $this->db->query("UPDATE pabrik.transaksi_stok_opname 
	                              		SET stok_1 = ?,
	                              		stok_1_jjg = ?,
	                              		stok_1_bjr = ?,
	                              		stok_2 = ?,
	                              		stok_2_jjg = ?,
	                              		stok_2_bjr = ?,
	                              		stok_3 = ?,
	                              		stok_3_jjg = ?,
	                              		stok_3_bjr = ?,
	                              		spb_hari_ini = ?,
	                              		sisa_tbs_kmrn = ?,
	                              		sisa_tbs_kmrn_jjg = ?,
	                              		sisa_tbs_kmrn_bjr = ?,
	                              		keterangan1 = ?,
	                              		keterangan2 = ?,
	                              		keterangan3 = ?,
	                              		reset_stok = ?,
	                              		filename = ?,
	                              		jam_olah = ?,
	                              		kap_olah = ?,
	                              		oker = ?,
	                              		prod_tbs_hr_ini= ?
		                                WHERE kode_pt = ?
		                                AND kode_stok_opname = ? ",
		                                array($stok1,
		                                	  $stok1_jjg,
		                                	  $stok1_bjr,
		                                	  $stok2,
		                                	  $stok2_jjg,
		                                	  $stok2_bjr,
		                                	  $stok3,
		                                	  $stok3_jjg,
		                                	  $stok3_bjr,
		                                	  $spb,
		                                	  $sisa_kmrn,
		                                	  $sisa_kmrn_jjg,
		                                	  $sisa_kmrn_bjr,
		                                	  $ket1,
		                                	  $ket2,
		                                	  $ket3,
		                                	  $reset_stok,
		                                	  $filename,
		                                	  $hour,
											  $kap_olah,
											  $oker,
											  $tbs_now, 
		                                	  $kode_pt,
		                                	  $kode_stok_opname));

	    	$aksi = 'update : transaksi stok opname | ';
	    } else {
	    	$query = $this->db->query("INSERT INTO pabrik.transaksi_stok_opname
	                              VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
	                              array($kode_stok_opname,
	                              		$kode_pt,
	                              		$tanggal,
	                              		$tgl_akhir_opname,
	                              		$jenis_produk,
	                              		$stok1,
	                              		$stok2,
	                              		$stok3,
	                              		'now()',
	                              		$user_npk,
	                              		'2',$spb,$sisa_kmrn,
	                              		$stok1_jjg,
	                              		$stok1_bjr,
	                              		$stok2_jjg,
	                              		$stok2_bjr,
	                              		$stok3_jjg,
	                              		$stok3_bjr,
	                              		$sisa_kmrn_jjg,
	                              		$sisa_kmrn_bjr,
	                              		$ket1,
	                              		$ket2,
	                              		$ket3,
	                              		$reset_stok,
	                              		$filename,
	                              		$hour,
									    $kap_olah,
									    $oker,
									    $tbs_now,));
	    	
	    	$aksi = 'insert : transaksi stok opname | ';
	    }

	      	$container = $param['kode_stok_opname'];
	      	$string = 'user : '.$user_npk.' | '. 
	      	$aksi.
	      	'data : '.$container;
	      	$this->master->log($string);

		    $this->db->trans_complete();
		    if ($this->db->trans_status() === FALSE) {
		      return false;
		    }else{
		      return true;
		    } 
  		}
  

	  public function model_delete_stok_opname($param){
	    $this->db->trans_start();

	      $load_data = $this->db->get_where('pabrik.transaksi_stok_opname',array('kode_pt' => $param['kode_pt'], 'kode_stok_opname' => $param['kode_stok_opname']));
	      $filename = $load_data->row()->filename;
	      if($filename != '') {
	      	$file_path = 'form/stok_opname/'.$filename;	
	      } else {
	      	$file_path = '';
	      }
	      
	      $query1 = $this->db->query("DELETE FROM pabrik.transaksi_stok_opname 
	                                    WHERE kode_pt = ?
	                                    AND kode_stok_opname = ?",
	                                    array(
	                                    $param['kode_pt'],
	                                    $param['kode_stok_opname']));
	      if($file_path != '') {
	      	unlink($file_path);
	      }

	      $container = $param['kode_stok_opname'];
	      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
	      'delete : stok opname produksi | '.
	      'data : '.$container;
	      $this->master->log($string);

	    $this->db->trans_complete();
	    if ($this->db->trans_status() === FALSE) {
	      return false;
	    }else{
	      return true;
	    } 
	  }


  public function model_data_stok_opname($site_id,$kode_stok_opname){
    $kode_stok_opname = str_replace('_','/',$kode_stok_opname);
    $query = $this->db->query("SELECT * FROM pabrik.transaksi_stok_opname
                              WHERE kode_pt = '".$site_id."'
                              AND kode_stok_opname = '".$kode_stok_opname."'");

    return $query->result() ;
  }

  public function detail_rendeman(){
  	$query = $this->db->query("SELECT * FROM pabrik.setup_rendeman ORDER by kode");
  	return $query->result() ;
  }
  public function model_proses_rendeman($param){
  	$this->db->trans_start();

    for($i = 0; $i<count($param['kode']); $i++){
    	// print_r($param['kode']);
    	// die();
    	$query1 = $this->db->query("DELETE FROM pabrik.setup_rendeman 
                                  WHERE kode ='".$param['kode_hidden'][$i]."' 
                                  ");
        $query2 = $this->db->query("INSERT INTO pabrik.setup_rendeman 
                                      VALUES (?,?,?,?,?,?,?,?,?,?,?)",
                                      array($param['kode'][$i],
                                      $param['bjr'][$i],
                                      $param['koef_rdm_cpo'][$i],
                                      $param['koef_rdm_kernel'][$i],
                                      $param['pot_rdm_tenera'][$i],
                                      $param['pot_rdm_dura'][$i],
                                      $param['rdm_kernel_tenera'][$i],
                                      $param['rdm_kernel_dura'][$i],
                                      $this->session->userdata['logged_in']['npk'],
                                      '2',
                                      'now()'
                                      ));

      $container = $param['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : setup rendeman | '.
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

  public function model_hapus_rendeman($param){
  	$this->db->trans_start();

  	for($i=0; $i<count($param['kode_hidden']); $i++){
  		$kueri = $this->db->query("DELETE FROM pabrik.setup_rendeman WHERE kode ='".trim($param['kode_hidden'][$i])."'");


  		$container = $param['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'HAPUS : setup rendeman | '.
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
  public function model_update_rendeman($param){
  	$this->db->trans_start();

  	for($i=0; $i<count($param['kode_hidden']); $i++){
  		$kueri = $this->db->query("update pabrik.setup_rendeman set flag='1' WHERE kode='".trim($param['kode_hidden'][$i])."'");
  	}
  	

  	$this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function model_update_harga($data){
  	$this->db->trans_start();

  	for($i=0; $i<count($data['tgl']); $i++){
  		$kueri = $this->db->query("update pabrik.setup_harga set flag='1' WHERE tgl='".trim($data['tgl'][$i])."' AND kode_pt='".$data['kode_pt']."' AND lokasi='".$data['optionLokasi']."'");
  	}

  	$this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function model_delete_harga($data){
  		$this->db->trans_start();

  		for($i=0; $i<count($data['tgl']); $i++){
		$this->load->helper('file');
  			$path = FCPATH."file\ ".$data['upload_sk_hiden'][$i];
  			
  			unlink($path);
  		$kueri = $this->db->query("DELETE FROM pabrik.setup_harga WHERE tgl='".trim($data['tgl'][$i])."' AND kode_pt='".$data['kode_pt']."' AND lokasi='".$data['optionLokasi']."'");

  		  $container = $data['tgl'][$i];
	      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
	      'delete : setup harga | harga :'.$data['harga'][$i].
	      'tgl : '.$container;
	      $this->master->log($string);
  	}

  		$this->db->trans_complete();
	    if ($this->db->trans_status() === FALSE) {
	      return false;
	    }else{
	      return true;
	    } 
  }

  public function model_setup_harga($data){
  	$this->db->trans_start();
  	// print_r($data['upload_sk']);
  	// die();
  		
  		for($i=0; $i<count($data['upload_sk']); $i++){
  			$data['harga'][$i] = $this->tool_model->getAmount($data['harga'][$i]);
  			//$unik = rand(0,100);
  			
		  		$unik = '07';
		  		$loka = $data['optionLokasi'];
		  		$no_trx = $data['kode_pt'].'-'.$data['tgl'][$i].'-'.$loka.'.'.$unik;
		  		
  			if($data['tgl-hiden'][$i] ==''){
				$where_tgl=" and tgl is null";
			}else{
				$where_tgl=" and tgl ='".$data['tgl-hiden'][$i]."'";
			}
			$query = $this->db->query("SELECT is_approved from pabrik.setup_harga where kode_pt ='".$data['kode_pt']."'  and lokasi='".$data['optionLokasi']."' and tgl='".$data['tgl'][$i]."' and is_approved='t'");
		
				if($query->num_rows() == 0 )
				{
					$query = $this->db->query("DELETE FROM pabrik.setup_harga WHERE kode_pt ='".$data['kode_pt']."'  and lokasi='".$data['optionLokasi']."' ".$where_tgl);
		
  					$query = $this->db->query("INSERT INTO pabrik.setup_harga 
                                      VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)",
                                      array($data['kode_pt'],
                                      $data['tgl'][$i],
                                      $data['harga'][$i],
                                      $this->session->userdata['logged_in']['npk'],
                                      'now()',
                                      $data['optionLokasi'],
                                      $data['upload_sk_hiden'][$i],
                                      '2',
                                      $data['kode_npk1'][$i],
                                      $data['kode_npk2'][$i],
                                      $this->session->userdata['logged_in']['npk'],
                                      'f',
                                      $no_trx
                                      ));	

  		  $container = $data['harga'][$i];
	      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
	      'insert : setup harga | '.
	      'harga : '.$container;
	      $this->master->log($string);

	       //insert authorisasi
				    $data['site'] = $data['kode_pt'];
				    $data['modul'] = 'Setup Harga';
				    $data['no_transaksi']  = $no_trx;
				    $data['url_doc'] = 'pabrik/cetak_harga/'.$data['site'].'/'.str_replace('/','_',$no_trx);
				    $data['table'] = 'pabrik.setup_harga';
				    $data['field'] = 'no_trx';

				    $tingkat=1;
				    $this->db->query("delete from approval where no_transaksi='".$no_trx."'");
				 
				    if(trim($data['kode_npk1'][$i]) !=''){
				        $data['no_npk']=$data['kode_npk1'][$i];
				        $data['tingkat']=$tingkat++;
				        $this->tool_model->add_approval($data);
				      }
				      if(trim($data['kode_npk2'][$i]) !=''){

				        $data['no_npk']=$data['kode_npk2'][$i];
				        $data['tingkat']=$tingkat++;
				        $this->tool_model->add_approval($data);
				      }
				      //  if(trim($this->session->userdata['logged_in']['npk']) !=''){

				      //   //$data['no_npk']=$this->session->userdata['logged_in']['npk'];
				      //   $data['tingkat']=$tingkat++;
				      //   $this->tool_model->add_approval($data);
				      // }
				     }
  		}
  
  	$this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function listInvoice($data,$limit ='', $offset ='',$filter = 'and') {

        $where = "";
        $limitOffset = "";

        if(isset($data['search']) && $data['search'] != ''){
            $where .= " and (upper(b.nama_pt) like '%".strtoupper($data['search']) ."%'";
            $where .= " or upper(a.keterangan) like '%".strtoupper($data['search']) ."%'";	
            $where .= " or upper(a.no_inv) like'%".strtoupper($data['search']) ."%')";  
        }

        if (isset($data['nama_pt']) &&  $data['nama_pt'] != ""){
            $where .= " and upper(b.nama_pt) = '".$data['nama_pt'] ."' ";
        }

        if (isset($data['no_inv']) && $data['no_inv'] != ""){
            $where .= " and upper(a.no_inv) = '".$data['no_inv'] ."' ";        
        }

        if (isset($data['kode_pt']) && $data['kode_pt'] != ""){
              $where .= " and upper(a.kode_pt) = '".$data['kode_pt'] ."' ";
        }

        if (($limit !='') || ($offset != '')){
          $limitOffset .="limit ".$limit." offset ".$offset;
        }

        if (isset($data['open']) && $data['open'] != ""){
            $where .= " and date(a.tgl_posting) IS NULL ";                           
        }

        if (isset($data['is_approved']) && $data['is_approved'] != ""){
            $where .= " and a.is_approved='t' ";                           
        }

         if($this->session->userdata('is_admin') =='t'){
          $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
          $where .= " and a.kode_pt in (".$arrayTxt.")";
        }else{
          $where .=" and a.id_posting = '".$this->session->userdata['logged_in']['npk']."'";
        }
        $query = $this->db->query("select b.nama_pt,a.no_inv,a.kode_pt as site,
                a.pph,to_char(a.tgl_inv,'DD/MM/YYYY') as tgl_inv,a.keterangan,
                a.grand_total ,a.total,a.flag as flagheading,c.nama_suplier,
                mb.nama as nama_npk1,a.kode_npk1,
                mb2.nama as nama_npk2,a.kode_npk2,
                mb3.nama as nama_npk3,a.kode_npk3,
                a.kode_suplier
                from pabrik.invoice_header a
                join accounting.tperusahaan b on a.kode_pt=b.kode_pt
                left join pabrik.master_suplier c on a.kode_suplier=c.kode_suplier
                left join payroll.master_biodata mb on a.kode_npk1=mb.no_npk
                left join payroll.master_biodata mb2 on a.kode_npk2=mb2.no_npk
                left join payroll.master_biodata mb3 on a.kode_npk3=mb3.no_npk
                where 1=1 
                ".$where."  ORDER BY a.insert_date desc ".$limitOffset);

        if ($query->num_rows() > 0) {
          return $query->result() ;
        }
        else{ 
          return false;
        }
    }

    public function list_timbangan_detail($param){
    	$kode_pt = $param['kode_pt'];
    	$kode_suplier = $param['kode_suplier'];
    	$tgl_awal = $param['tgl_awal'];
		$tgl_akhir = $param['tgl_akhir'];

		if($param['lokasi'] == 1){
			$lokasi = "AND lokasi='2' AND lokasi_buah='plasma'";
		} else {
			$lokasi = "AND lokasi='1'";
		}

		$filter_suplier = "";
		if($kode_suplier != '') {
			$filter_suplier = "AND spb_supplier= '".$kode_suplier."'";
		}

	    $query = $this->db->query("SELECT timb.spb_supplier,to_char(timb.tgl,'DD/MM/YYYY') as _tgl,
	    							timb.notiket,timb.jml_tandan,timb.bruto,timb.tarra,timb.netto,timb.potongan,
	    							timb.tot_weight,timb.harga,timb.subsidi_harga,
	    							COALESCE(timb.tot_weight*timb.harga,0) as total_harga, 
	    							COALESCE(timb.tot_weight*timb.subsidi_harga,0) as harga_subsidi, 
	    							COALESCE((timb.tot_weight*timb.harga)+(timb.tot_weight*timb.subsidi_harga),0) as subtotal,
	    							COALESCE(timb.tot_weight*5,0) as b_bongkar_muat,
	    							CASE WHEN sup.nomor_npwp = '' THEN
											(0.5 / 100) * (
												(
													(timb.tot_weight * timb.harga) + (
														timb.tot_weight * timb.subsidi_harga
													)
												) - (timb.tot_weight * 5)
											)
										ELSE
											(0.25 / 100) * (
												(
													(timb.tot_weight * timb.harga) + (
														timb.tot_weight * timb.subsidi_harga
													)
												) - (timb.tot_weight * 5)
											)
									END AS pph,
									COALESCE((timb.tot_weight*timb.harga)+(timb.tot_weight*timb.subsidi_harga),0)-COALESCE(timb.tot_weight*5,0)-CASE WHEN sup.nomor_npwp = '' THEN
											(0.5 / 100) * (
												(
													(timb.tot_weight * timb.harga) + (
														timb.tot_weight * timb.subsidi_harga
													)
												) - (timb.tot_weight * 5)
											)
										ELSE
											(0.25 / 100) * (
												(
													(timb.tot_weight * timb.harga) + (
														timb.tot_weight * timb.subsidi_harga
													)
												) - (timb.tot_weight * 5)
											)
									END AS gt_harga
	    						FROM pabrik.transaksi_timbangan timb 
	    						LEFT JOIN pabrik.master_suplier sup ON timb.spb_supplier = sup.kode_suplier AND timb.kode_pt = sup.kode_pt
	    						WHERE timb.kode_pt = '".$kode_pt."' 
	    	AND tgl BETWEEN '".$tgl_awal."' 
	    	AND '".$tgl_akhir."' ".$filter_suplier." 
	    	AND tgl_posting is NULL ".$lokasi." ORDER BY spb_supplier asc");
//echo $this->db->last_query();	
	    return $query->result();
  	}

  	public function model_last_invoice($site_id){
      $this->db->trans_start();

      $query = $this->db->query("SELECT (CASE WHEN (trim(substring(no_inv from 5 for 3)) IS NULL OR trim(substring(no_inv from 5 for 3)) = ' ') 
                                THEN '0' ELSE trim(substring(no_inv from 5 for 3)) END) AS no_akhir
                                FROM pabrik.invoice_header
                                WHERE trim(substring(no_inv from 9 for 5)) = '".$site_id."'
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_inv from 18 for 4)) IS NULL OR trim(substring(no_inv from 18 for 4)) = '') 
                                  THEN '0' ELSE trim(substring(no_inv from 18 for 4)) 
                                  END) ,'0') as integer) = date_part('year', now())
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_inv from 15 for 2)) IS NULL OR trim(substring(no_inv from 15 for 2)) = '') 
                                  THEN '0' ELSE trim(substring(no_inv from 15 for 2)) 
                                  END) ,'0') as integer) = date_part('month', now())
                                AND trim(substring(no_inv from 23 for 2)) = ( SELECT no_lokasi FROM accounting.tperusahaan where kode_pt = '".$site_id."')
                                AND id_posting = '".$this->session->userdata['logged_in']['npk']."' group by no_inv order by no_akhir");
      $this->db->trans_complete();

      $json = array();
      foreach ($query->result() as $row) {
          $json[] = array("no_akhir"=>$row->no_akhir);
      }

      $invData = array('invData'=>$json);
      print json_encode($invData);
  	}

  	public function model_proses_invoice($param){
			    $this->db->trans_start();
			    $query1 = $this->db->query("DELETE FROM pabrik.invoice_header 
			                                WHERE kode_pt = '".$param['site']."' 
			                                and no_inv = '".$param['no_inv']."'");

			    $query3 = $this->db->query("INSERT INTO pabrik.invoice_header 
			                                VALUES (?,?,?,?,?,?,?,?,?,?,
			                                        ?,?,?,?,?,?,?,?,?,?,?,
			                                        ?,?,?,?,?,?,?)",
			                                array(
			                                $param['site'],
			                                $param['kode_suplier'],
			                                $param['no_inv'],
			                                $param['tgl_inv'],
			                                $param['ket'],
			                                $param['total'],
			                                $param['tot_pph'],
			                                $param['tot_min_pph'],
			                                $param['ongkos_angkut'],
			                                $param['gtotal'],
			                                $param['tgl_awal'],
			                                $param['tgl_akhir'],
			                                NULL,
			                                $this->session->userdata['logged_in']['npk'],
			                                'now()',
			                                $param['setuju'],
			                                $param['setuju2'],
			                                $param['setuju3'],
			                                '2',
			                                'f',
			                                $param['lokasi'],
			                                $param['total_adj'],
											$param['ongkos_angkut_adj'],
			                                $param['tot_pph_adj'],											
			                                $param['tot_min_pph_adj'],			                                
											$param['gtotal_adj'],
			                                $param['gt_all'],			                                
			                                $param['no_adj']));
			 
			    for($i = 0; $i<count($param['last_data']); $i++){
			        $notiket 		= $param['no_tiket'][$i];
			        $jml_tandan  	= $this->tool_model->getAmount($param['jml_tandan'][$i]);
			        $bruto 		 	= $this->tool_model->getAmount($param['brutto'][$i]);
                    $tarra		 	= $this->tool_model->getAmount($param['tarra'][$i]);
                    $netto		 	= $this->tool_model->getAmount($param['netto'][$i]);
                    $potongan	 	= $this->tool_model->getAmount($param['potongan'][$i]);
                    $total_berat 	= $this->tool_model->getAmount($param['total_berat'][$i]);
                    $harga_satuan 	= $this->tool_model->getAmount($param['harga_satuan'][$i]);
                    $subsidi_satuan = $this->tool_model->getAmount($param['subsidi_satuan'][$i]);
                    $total_harga 	= str_replace(',', '.', $param['total_harga'][$i]);
                    $harga_subsidi 	= str_replace(',', '.', $param['harga_subsidi'][$i]);
                    $subtotal		= str_replace(',', '.', $param['subtotal'][$i]);
                    $d_kode_suplier	= $param['d_kode_suplier'][$i];
                    $b_bongkar_muat	= str_replace(',', '.', $param['b_bongkar_muat'][$i]);
                    $pph			= str_replace(',', '.', $param['pph'][$i]);
                    $gt_harga		= str_replace(',', '.', $param['gt_harga'][$i]);
              

                    $query2 = $this->db->query("DELETE FROM pabrik.invoice_detail 
			                                WHERE kode_pt = '".$param['site']."' 
			                                and no_inv = '".$param['no_inv']."'
			                                and notiket = '".$param['last_data'][$i]."'");

			        $query4 = $this->db->query("INSERT INTO pabrik.invoice_detail 
			                                    VALUES (?,?,?,?,?,?,?,?,?,?,
			                                    	    ?,?,?,?,?,?,?,?,?,?,?)",
			                                    array(
			                                    $param['site'],
			                                    $param['no_inv'],
			                                    $param['tgl_detail'][$i],
			                                    $notiket,
			                                    $jml_tandan,
			                                    $bruto,
			                                    $tarra,
			                                    $netto,
			                                    $potongan,
			                                    $total_berat,
			                                    $harga_satuan,
			                                    $subsidi_satuan,
			                                    $total_harga,
			                                    $harga_subsidi,
			                                    $subtotal,
			                                    '2',
			                                    'now()',
			                                    $d_kode_suplier,
			                                    $b_bongkar_muat,
			                                    $pph,
			                                    $gt_harga));

					$query5 = $this->db->query("UPDATE pabrik.transaksi_timbangan 
                        						SET tgl_posting = '".$param['tgl_inv']."'
                        						WHERE notiket='".$notiket."'");

					$query5 = $this->db->query("UPDATE pabrik.adjustment_heading 
                        						SET tgl_posting = '".$param['tgl_inv']."'
                        						WHERE noadjust='".$param['no_adj']."'");
				     //insert authorisasi
				    $data['site'] = $param['site'];
				    $data['modul'] = 'Pabrik';
				    $data['no_transaksi']  =$param['no_inv'];
				    $data['url_doc'] = 'pabrik/cetak_inv/'.$param['site'].'/'.str_replace('/','_',$param['no_inv']);
				    $data['table'] = 'pabrik.invoice_header';
				    $data['field'] = 'no_inv';

				    $tingkat=1;
				    $this->db->query("delete from approval where no_transaksi='".$param['no_inv']."'");
				    if(trim($param['setuju3']) !=''){
				      $data['no_npk'] = $param['setuju3'];
				      $data['tingkat'] = $tingkat++;
				      $data['send'] = 'true';
				      $this->tool_model->add_approval($data);
				    }
				    if(trim($param['setuju2']) !=''){
				      $data['no_npk'] = $param['setuju2'];
				      $data['tingkat'] = $tingkat++;
				      $data['send'] = 'true';
				      $this->tool_model->add_approval($data);
				    }
				    if(trim($param['setuju']) !=''){
				      $data['no_npk']=$param['setuju'];
				      $data['tingkat']=$tingkat++;
				      $this->tool_model->add_approval($data);
				    }
				    if(trim($param['pembuat']) !=''){
				      $data['no_npk'] = $param['pembuat'];
				      $data['tingkat'] = $tingkat++;
				      $this->tool_model->add_approval($data);
				    }
			   
			        $container = $notiket;
			        $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
			        'insert : invoice | '.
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

  	public function model_update_invoice($param){
    //insert detail & header
    $this->db->trans_start();
    $query1 = $this->db->query("UPDATE pabrik.invoice_header 
                                SET flag = '1'
                                WHERE kode_pt = ?
                                AND no_inv = ?",
                                array($param['site'],
                                $param['no_inv']));

    $query2 = $this->db->query("UPDATE pabrik.invoice_detail 
                              SET flag = '1'
                              WHERE kode_pt = '".$param['site']."'
                              AND no_inv = '".$param['no_inv']."'");

    $query3 = $this->db->get_where('pabrik.invoice_detail', array('kode_pt' => $param['site'], 'no_inv' => $param['no_inv']));

    if($query3->num_rows() > 0) {
    	foreach ($query3->result() as $row) {
    		$this->db->query("UPDATE pabrik.transaksi_timbangan SET tgl_posting = null WHERE notiket= '".$row->notiket."' ");
    	}
    }

    //delete approval
    $this->tool_model->delete_approval($param['no_inv']);
    //end delete approval

    $container = $param['no_inv'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'buka kunci : trans invoice (Pabrik) | '.
    'data : '.$container;
    $this->master->log($string);
    
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function model_hapus_invoice($param){
    $this->db->trans_start();

    for($i = 0; $i<count($param['no_tiket']) ; $i++){
      $query1 = $this->db->query("DELETE FROM pabrik.invoice_detail
                                  WHERE kode_pt = ?
                                  AND no_inv = ?
                                  AND notiket = ?",
                                  array($param['site'],
                                  $param['no_inv'],
                                  $param['no_tiket'][$i]));
      
      $query2 = $this->db->query("UPDATE pabrik.transaksi_timbangan SET tgl_posting = NULL
      							  WHERE notiket = '".$param['no_tiket'][$i]."'");

      $container = $param['no_tiket'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'hapus : detail trans inv '.$param['no_inv'].' | '.
      'data : '.$container;
      $this->master->log($string);
    }

    $data_inv = $this->db->get_where("pabrik.invoice_detail",array('kode_pt' => $param['site'], 'no_inv' => $param['no_inv']));

    if($data_inv->num_rows() > 0) {
    	$query4 = $this->db->query("UPDATE pabrik.adjustment_heading SET tgl_posting = null WHERE noadjust='".$data_inv->row()->noadjust."'");
    }



    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function model_delete_invoice($param){
    $this->db->trans_start();
    $data_inv = $this->db->get_where("pabrik.invoice_detail",array('kode_pt' => $param['site'], 'no_inv' => $param['no_inv']));

    if($data_inv->num_rows() > 0) {
    	$query4 = $this->db->query("UPDATE pabrik.adjustment_heading SET tgl_posting = null WHERE noadjust='".$data_inv->row()->noadjust."'");
    }

    $query1 = $this->db->query("DELETE FROM pabrik.invoice_header
                                WHERE kode_pt = ?
                                AND no_inv = ?",
                                array($param['site'],
                                $param['no_inv']));

    $query2 = $this->db->query("DELETE FROM pabrik.invoice_detail
                                WHERE kode_pt = ?
                                AND no_inv = ?",
                                array($param['site'],
                                $param['no_inv']));
    
    $container = $param['no_inv'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'delete : trans invoice pabrik | '.
    'data : '.$container;
    $this->master->log($string);
    

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  	public function model_trans_inv_heading($site_id,$no_inv){
	    $no_inv = str_replace('_','/',$no_inv);
	    $query = $this->db->query("SELECT a.*,
	    							sup.nama_suplier,
	                              	mb.nama,
	                              	mb2.nama as nama_setuju2,
	                              	mb3.nama as nama_setuju3,
	                              	mbi.nama as nama_pembuat
	                              FROM pabrik.invoice_header a
	                              LEFT JOIN payroll.master_biodata mb on a.kode_npk1 = mb.no_npk
	                              LEFT JOIN payroll.master_biodata mb2 on a.kode_npk2 = mb2.no_npk
	                              LEFT JOIN payroll.master_biodata mb3 on a.kode_npk3 = mb3.no_npk
	                              LEFT JOIN payroll.master_biodata mbi on a.id_posting = mbi.no_npk
	                              LEFT JOIN pabrik.master_suplier sup on a.kode_pt = sup.kode_pt AND a.kode_suplier = sup.kode_suplier
	                              WHERE a.kode_pt = '".$site_id."'
	                              AND a.no_inv = '".$no_inv."'");

	    return $query->result() ;
	}

  	public function model_trans_inv_detail($site_id,$no_inv){
	    $no_inv = str_replace('_','/',$no_inv);
	    $query = $this->db->query("SELECT *,to_char(tgl_trans,'DD/MM/YYYY') as _tgl FROM pabrik.invoice_detail 
	                              WHERE kode_pt = '".$site_id."'
	                              AND no_inv = '".$no_inv."'
	                              ORDER BY tgl_trans");

	    return $query->result() ;
  	}

  	public function model_kelas_suplier(){

  		$kueri = $this->db->query("SELECT * FROM pabrik.kelas_suplier order by id_kelas asc");

  		 return $kueri->result();
  	}

  	public function model_get_kelas($data){
  	
		$query = $this->db->query("SELECT * from pabrik.kelas_suplier WHERE id_kelas='".$data['kelas']."'");
		return $query->result();
  	}

  	public function get_timbangan_for_pp($data){
  		$where='';

  		if (isset($data['kode_suplier']) && $data['kode_suplier'] != ""){
           $where .="and a.kode_suplier='".$data['kode_suplier']."'";
        }
  			

  		$query = $this->db->query("select 
									 '-' as bulan_tanam,'-' as tahun_tanam, 'null' as periode_panen,'-' as kode_blok,'-' as tm,'1' as status_gaji,'-' as  kode_activity,
									                                    c.nama_perkiraan as nama_perkiraan ,b.sts as status_perkiraan,b.kode_perkiraan,
									case when (a.noadjust is not null and trim(a.noadjust) <> '') THEN
									((round(sum(a.harga)::numeric+sum(a.subsidi)::numeric)-round(sum(a.bongkar_muat)::numeric) ) + 
																														(sum(a.total_adj_bayar)  - round(sum(a.harga)::numeric+sum(a.subsidi)::numeric) - sum(a.total_adj_bmuat) ) )  
									ELSE
										(round(sum(a.harga)::numeric+sum(a.subsidi)::numeric)-round(sum(a.bongkar_muat)::numeric)  )
									end as total
									from pabrik.vw_get_total_pembayaran_tbs a 
									left join accounting.setup_otomatis_jurnal b on a.kode_pt = b.kode_pt and b.kode_transaksi='016' and b.kel='1'
									left join accounting.setup_kode_perkiraan c on a.kode_pt=c.kode_pt and b.kode_perkiraan=c.kode_perkiraan
									where no_inv='".$data['no_inv']."' ".$where." group by a.kode_suplier,a.noadjust,c.nama_perkiraan,b.sts,b.kode_perkiraan
									UNION
									select 
									 '-' as bulan_tanam,'-' as tahun_tanam, 'null' as periode_panen,'-' as kode_blok,'-' as tm,'1' as status_gaji,'-' as  kode_activity,
									                                    c.nama_perkiraan as nama_perkiraan ,b.sts as status_perkiraan,b.kode_perkiraan,
									case when (a.noadjust is not null and trim(a.noadjust) <> '') THEN
									round(sum(a.pph)::numeric ) +	sum(a.total_adj_pph)  
									ELSE
										round(sum(a.pph)::numeric) 
									end as total
									from pabrik.vw_get_total_pembayaran_tbs a 
									left join accounting.setup_otomatis_jurnal b on a.kode_pt = b.kode_pt and b.kode_transaksi='016' and b.kel='2'
									left join accounting.setup_kode_perkiraan c on a.kode_pt=c.kode_pt and b.kode_perkiraan=c.kode_perkiraan
									where no_inv='".$data['no_inv']."' ".$where." group by a.kode_suplier,a.noadjust,c.nama_perkiraan,b.sts,b.kode_perkiraan");	
											return $query->result();
  	}

  	public function listInvoice_pp($data) {

        $where = "";

        if (isset($data['kode_pt']) && $data['kode_pt'] != ""){
              $where .= " and upper(kode_pt) = '".$data['kode_pt'] ."' ";
        }

        if (isset($data['open']) && $data['open'] != ""){
            $where .= " and date(tgl_posting) IS NULL ";                           
        }

        if (isset($data['is_approved']) && $data['is_approved'] != ""){
            $where .= " and is_approved='t' ";                           
        }


        $query = $this->db->query(" ( 
										 SELECT kode_suplier, 
										        nama_suplier, 
										        no_inv, 
										        CASE 
										               WHEN ( 
										                             noadjust IS NOT NULL 
										                      AND    Trim(noadjust) <> '') THEN ((Round(harga::numeric+subsidi::numeric)-Round(bongkar_muat::numeric) - Round(pph::numeric) ) + (total_adj_bayar - Round(harga::numeric+subsidi::numeric) - total_adj_bmuat - total_adj_pph) )
										               ELSE (Round(harga::numeric+subsidi::numeric)-Round(bongkar_muat::numeric) - Round(pph::numeric) ) 
										        END                             AS grand_total , 
										        To_char(tgl_awal,'DD/MM/YYYY')  AS tgl_awal, 
										        To_char(tgl_akhir,'DD/MM/YYYY') AS tgl_akhir,
										        keterangan 
										 FROM   pabrik.vw_get_total_pembayaran_tbs 
										 WHERE  lokasi='2' ".$where.") 
										UNION 
										      ( 
										             SELECT kode_suplier, 
										                    'PLASMA' AS nama_suplier, 
										                    no_inv, 
										                    CASE 
										                           WHEN ( 
										                                         noadjust IS NOT NULL 
										                                  AND    trim(noadjust) <> '') THEN ((round(harga::numeric+subsidi::numeric)-round(bongkar_muat::numeric) - round(pph::numeric) ) + (total_adj_bayar - round(harga::numeric+subsidi::numeric) - total_adj_bmuat - total_adj_pph) )
										                           ELSE (round(harga::numeric+subsidi::numeric)-round(bongkar_muat::numeric) - round(pph::numeric) ) 
										                    END                             AS grand_total , 
										                    to_char(tgl_awal,'DD/MM/YYYY')  AS tgl_awal, 
										                    to_char(tgl_akhir,'DD/MM/YYYY') AS tgl_akhir,
										                    keterangan
										             FROM   pabrik.vw_get_total_pembayaran_tbs 
										             WHERE  lokasi='1' ".$where.")");


        if ($query->num_rows() > 0) {
          return $query->result() ;
        }
        else{ 
          return false;
        }
    }
    public function model_inv_list($data){
		$query = $this->db->query("SELECT no_inv FROM pabrik.invoice_header group by no_inv ORDER BY no_inv
								");
		return $query->result();
	}
	public function model_get_potongan($data){
      $query = $this->db->query("SELECT *, to_char(tgl,'DD-MM-YYYY') AS tglx FROM pabrik.master_potongan 
                                WHERE kode_pt = '".$data['kode_pt']."' AND lokasi ='".$data['optionLokasi']."' 
                                ");

      return $query->result() ;
  	}
    public function model_proses_setup_potongan($data){
	      $this->db->trans_start();

	        $sql = $this->db->query("DELETE from pabrik.master_potongan where kode_pt='".$data['kode_pt']."' AND lokasi='".$data['optionLokasi']."'");
	      
	          $sql = $this->db->query("INSERT into pabrik.master_potongan(kode_pt,tgl,pot_wajib,flag,id_posting,insert_date,lokasi) VALUES
	           ('".$data['kode_pt']."',
	           '".$data['tgl']."',
	           '".$data['pot_wajib']."',
	           '2',
	           '".$this->session->userdata['logged_in']['npk']."',
	           'now()',
	           '".$data['optionLokasi']."'
	           )");

	        	$container = $data['kode_pt'];
				$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
				'insert : setup potongan | '.
				'data : potongan '. $data['pot_wajib'] .$container;
				$this->master->log($string);

	    $this->db->trans_complete();
	     if ($this->db->trans_status() === FALSE) {
	      return false;
	    }else{
	      return true;
	    } 
    }
    public function model_update_setup_potongan($data){
		$this->db->trans_start();
	    $query1 = $this->db->query("UPDATE pabrik.master_potongan
	                                SET flag = '1'
	                                WHERE kode_pt = '".$data['kode_pt']."'
	                                AND lokasi = '".$data['optionLokasi']."'
	                                ");

	    $this->db->trans_complete();
	    if ($this->db->trans_status() === FALSE) {
	      return false;
	    }else{
	      return true;
	    } 
	}

	 public function model_last_adj($param){
      $this->db->trans_start();
      $query = $this->db->query("SELECT (CASE WHEN (trim(substring(noadjust from 5 for 3)) IS NULL OR trim(substring(noadjust from 5 for 3)) = ' ') 
                                THEN '0' ELSE trim(substring(noadjust from 5 for 3)) END) AS no_akhir
                                FROM pabrik.adjustment_heading
                                WHERE trim(substring(noadjust from 9 for 5)) = '".$param['kode_pt']."'
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(noadjust from 18 for 4)) IS NULL OR trim(substring(noadjust from 18 for 4)) = '') 
                                  THEN '0' ELSE trim(substring(noadjust from 18 for 4)) 
                                  END) ,'0') as integer) = date_part('year', now())
                              
                                AND id_posting = '".$this->session->userdata['logged_in']['npk']."'
                                group by noadjust 
                                order by noadjust desc LIMIT 1");

	      $this->db->trans_complete();
	      return $query->result();
	  }
  	public function model_adj_proses($data){
  		$this->db->trans_start();

  		$query1 = $this->db->query("DELETE from pabrik.adjustment_heading WHERE kode_pt='".$data['kode_pt']."' and noadjust='".$data['noreg']."'");

  		$query2 = $this->db->query("INSERT into pabrik.adjustment_heading 
  		 							VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
  		 							array($data['kode_pt'],
  		 								  $data['noreg'],
  		 								  $data['tgl_awal'],
  		 								  $data['tgl_akhir'],
  		 								  $data['tgl'],
  		 								  $data['lokasi'],
  		 								  $data['ket'],
  		 								  $data['kode_npk1'],
  		 								  $data['kode_npk2'],
  		 								  $data['kode_npk3'],
  		 								  '',
  		 								  '2',
  		 								  'now()',
  		 								  'f',
  		 								  'f',
  		 								  null,
  		 								  $this->session->userdata['logged_in']['npk'],
  		 								  $data['totalHD'],
  		 								  $data['totBmHD'],
  		 								  $data['totPphHD'],
  		 								  $data['totAllHD'],
  		 								  $data['totalAdjHD'],
  		 								  $data['totBmAdjHD'],
  		 								  $data['totPphAdjHD'],
  		 								  $data['totAllAdjHD'],
  		 								  $data['grAdj'],
  		 								  $data['grBM'],
  		 								  $data['grPPH'],
  		 								  $data['grtotal']
  		 							));
  		 						
  		 for($i=0; $i<count($data['kd_hidden']); $i++){ 

					$harga        = $this->tool_model->getAmount($data['harga'][$i]);
					$subsidi      = $this->tool_model->getAmount($data['subsidi'][$i]);
					$total        = $this->tool_model->getAmount($data['total'][$i]);
					$bmuat        = str_replace(",", ".",$data['bmuat'][$i]);
					$pph          = str_replace(",", ".",$data['pph'][$i]);

					$subtotalA    = str_replace(",", ".",$data['subtotalA'][$i]);
					$harga_adj    = $this->tool_model->getAmount($data['harga_adj'][$i]);
					//$subsidi_adj  = $this->tool_model->getAmount($data['subsidi_adj'][$i]);
					$subsidi_adj  = str_replace(",", ".",$data['subsidi_adj'][$i]);
					$total_adj    = $this->tool_model->getAmount($data['total_adj'][$i]);
					//$total_adj    = str_replace(",", ".",$data['total_adj'][$i]);
					//$bmuat_adj    = $this->tool_model->getAmount($data['bmuat_adj'][$i]);
					$bmuat_adj    = str_replace(",", ".", $data['bmuat_adj'][$i]);
					//$pph_adj      = $this->tool_model->getAmount($data['pph_adj'][$i]);
					$pph_adj 	  = str_replace(",", ".", $data['pph_adj'][$i]);
					//$subtotal_adj = $this->tool_model->getAmount($data['subtotal_adj'][$i]);
					$subtotal_adj = str_replace(",", ".",$data['subtotal_adj'][$i]);
					//$grandtotal   = $this->tool_model->getAmount($data['grandtotal'][$i]);
					$grandtotal   = str_replace(",", ".",$data['grandtotal'][$i]);
					$grtot_pph    = $this->tool_model->getAmount($data['grtot_pph'][$i]);
					//$grtot_pph    = str_replace(",", ".",$data['grtot_pph'][$i]);
					$grtot_bm     = $this->tool_model->getAmount($data['grtot_bm'][$i]);
					//$grtot_bm     = str_replace(",", ".",$data['grtot_bm'][$i]);
					$qty 		  = $this->tool_model->getAmount($data['qty'][$i]);
					//$qty 		  = str_replace(",", ".",$data['qty'][$i]);


			$query3 = $this->db->query("DELETE from pabrik.adjustment_detail WHERE kode_pt='".trim($data['kode_pt'])."' and noadjust='".trim($data['noreg'])."' and notiket='".trim($data['notiket'][$i])."' and harga='".$harga."'");
  		 	
  		 	$query4 = $this->db->query("INSERT into pabrik.adjustment_detail
  		 								VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
  		 								array($data['kode_pt'],
  		 									  $data['noreg'],
  		 									  $data['kd_hidden'][$i],
  		 									  $qty,
  		 									  $harga,
  		 									  $subsidi,
  		 									  $total,
  		 									  $bmuat,
  		 									  $pph,
  		 									  $subtotalA,
  		 									  $harga_adj,
  		 									  $subsidi_adj,
  		 									  $total_adj,
  		 									  $bmuat_adj,
  		 									  $pph_adj,
  		 									  $subtotal_adj,
  		 									  $grandtotal,
  		 									  'now()',
  		 									  $grtot_bm,
  		 									  $grtot_pph,
  		 									  '2',
  		 									  null,
  		 									  $data['notiket'][$i]
  		 								));

        $this->db->query("update pabrik.transaksi_timbangan set harga_adj='".$harga_adj."', subsidi_adj='".$subsidi_adj."', total_adj='".$total_adj."',stat_adj='t' where kode_pt='".trim($data['kode_pt'])."' and spb_supplier='".trim($data['kd_hidden'][$i])."' and harga='".$harga."' and notiket='".$data['notiket'][$i]."'");
        $container = $data['noreg'];
        $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
        'insert : Adjustment Harga '.$harga_adj.' dan subsidi '.$subsidi_adj.' | '.
        'data : '.$container;
        $this->master->log($string);
  		 }

  		 //insert authorisasi
    $data['site'] = $data['kode_pt'];
    $data['modul'] = 'Permohonan Adjustment';
    $data['no_transaksi']  =$data['noreg'];
    $data['url_doc'] = 'pabrik/cetak_adj/'.$data['site'].'/'.str_replace('/','_',$data['noreg']);
    $data['table'] = 'pabrik.adjustment_heading';
    $data['field'] = 'noadjust';

    $tingkat=1;
    $this->db->query("delete from approval where no_transaksi='".$data['noreg']."'");
 
    if(trim($data['kode_npk1']) !=''){
        $data['no_npk']=$data['kode_npk1'];
        $data['tingkat']=$tingkat++;
        $this->tool_model->add_approval($data);
      }
      if(trim($data['kode_npk2']) !=''){

        $data['no_npk']=$data['kode_npk2'];
        $data['tingkat']=$tingkat++;
        $this->tool_model->add_approval($data);
      }
      if(trim($data['kode_npk3']) !=''){

        $data['no_npk']=$data['kode_npk3'];
        $data['tingkat']=$tingkat++;
        $this->tool_model->add_approval($data);
      }
      

  		$this->db->trans_complete();
  		if ($this->db->trans_status() === FALSE) {
	      return false;
	    }else{
	      return true;
	    } 


	  }
public function model_hapus_adj($data){
	 $this->db->trans_start();

    for($i = 0; $i<count($data['notiket']) ; $i++){
      $query1 = $this->db->query("DELETE FROM pabrik.adjustment_detail
                                  WHERE kode_pt = ?
                                  AND  noadjust = ?
                                  AND notiket = ?",
                                  array($data['kode_pt'],
                                  $data['noreg'],
                                  $data['notiket'][$i]));

      $container = $data['notiket'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'hapus : detail adjustment'.$data['noreg'].' | '.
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
public function model_delete_adj($data){
	$this->db->trans_start();
   $sql = $this->db->query("SELECT noadjust
                                FROM pabrik.adjustment_detail
                                WHERE kode_pt = ?
                                AND noadjust = ?",
                                array($data['kode_pt'],
                                $data['noreg']));

      $query1 = $this->db->query("DELETE FROM pabrik.adjustment_detail
                                  WHERE kode_pt = '".$data['kode_pt']."'
                                  AND  noadjust = '".$data['noreg']."'
                                  ");

      $query2 = $this->db->query("DELETE FROM pabrik.adjustment_heading
                                  WHERE kode_pt = ?
                                  AND  noadjust = ?",
                                  array($data['kode_pt'],
                                  $data['noreg']));

      $container = $data['noreg'];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'hapus : trx adjustment '.$data['noreg'].' | '.
      'data : '.$container;
      $this->master->log($string);
      $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
}
  	public function model_suplier_adjustment($data){
  		$this->db->trans_start();
  		$query = $this->db->query("SELECT
	to_char(A .tgl, 'DD-MM-YYYY') AS tgl,
	a.notiket,
A .tot_weight AS jumlah,
	A .harga,
	A .subsidi_harga,
	sup.nama_suplier,
	sup.kode_suplier,
	sup.nomor_npwp,
	COALESCE (
		A .tot_weight * A .harga,
		0
	) AS total_harga,
	COALESCE (
		A .tot_weight * A .subsidi_harga,
		0
	) AS harga_subsidi,
	COALESCE (
		(A .tot_weight * A .harga) + (
			A .tot_weight * A .subsidi_harga
		),
		0
	) AS subtotal,
	COALESCE (A .tot_weight * 5, 0) AS b_bongkar_muat,
	CASE
WHEN sup.nomor_npwp = '' THEN
	(0.5 / 100) * (
		(
			(A .tot_weight * A .harga) + (
				A .tot_weight * A .subsidi_harga
			)
		) - A .tot_weight * 5
	)
ELSE
	(0.25 / 100) * (
		(
			(A .tot_weight * A .harga) + (
				A .tot_weight * A .subsidi_harga
			)
		) - (A .tot_weight * 5)
	)
END AS pph,
 COALESCE (
	(A .tot_weight * A .harga) + (
		A .tot_weight * A .subsidi_harga
	),
	0
) - COALESCE (A .tot_weight * 5, 0) - CASE
WHEN sup.nomor_npwp = '' THEN
	(0.5 / 100) * (
		(
			(A .tot_weight * A .harga) + (
				A .tot_weight * A .subsidi_harga
			)
		) - (A .tot_weight * 5)
	)
ELSE
	(0.25 / 100) * (
		(
			(A .tot_weight * A .harga) + (
				A .tot_weight * A .subsidi_harga
			)
		) - (A .tot_weight * 5)
	)
END AS gt_harga,
 COALESCE (
	(A .tot_weight * A .harga) + (
		A .tot_weight * A .subsidi_harga
	),
	0
) - COALESCE (A .tot_weight * 5, 0) - CASE
WHEN sup.nomor_npwp = '' THEN
	(0.5 / 100) * (
		(
			(A .tot_weight * A .harga) + (
				A .tot_weight * A .subsidi_harga
			)
		) - (A .tot_weight * 5)
	)
ELSE
	(0.25 / 100) * (
		(
			(A .tot_weight * A .harga) + (
				A .tot_weight * A .subsidi_harga
			)
		) - (A .tot_weight * 5)
	)
END AS subtotalnya
FROM
	pabrik.transaksi_timbangan A
LEFT JOIN pabrik.master_suplier sup ON A .spb_supplier = sup.kode_suplier
									WHERE
										A .lokasi = '".$data['lokasi']."'
									AND tgl between '".$data['tgl_awal']."' and '".$data['tgl_akhir']."'
									and a.kode_pt ='".$data['kode_pt']."'
									and a.stat_adj = 'f'
									ORDER BY a.spb_supplier
									");
  		$this->db->trans_complete();
      return $query->result();
  	}

  	public function getListAdj($data = "") {
	    $where = "";
	    if (isset($data['kode_pt']) && $data['kode_pt'] != ""){
              $where .= " and a.kode_pt = '".$data['kode_pt'] ."' ";
        }      
	    $query = $this->db->query("SELECT a.kode_pt,a.noadjust,a.tgl_awal, 
	    							a.tgl_akhir, 
	    							sum(a.total_adj) as total_adj,
	    							sum(a.tot_pph_adj) as tot_pph_adj,
	    							sum(a.tot_min_pph) as tot_min_pph_adj, 
	    							sum(a.angkos_angkut_adj) as ongkos_angkut_adj, 
	    							sum(a.gtotal_adj) as gtotal_adj
	    						   FROM pabrik.vw_group_sup_adj a
	                              	WHERE a.tgl_posting is NULL ".$where."
	                              	GROUP BY a.kode_pt,a.noadjust,a.tgl_awal, 
	    							a.tgl_akhir ORDER BY a.kode_pt");

	    if ($query->num_rows() > 0) {
	      return $query->result() ;
	    }else{
	      return false;
	    }
	  }
public function record_count_list_adjustment($filter){
		$where = "";
		if ($filter['search'] != ""){
			$where .= " AND upper(b.kode_pt) like '%".$filter['search'] ."%'";
			$where .= " OR upper(a.noadjust) like'%".$filter['search'] ."%'";                 
		}

		if ($this->session->userdata['session_hak']['is_admin'] != 't'){
			$where .= " AND a.id_posting='".$this->session->userdata['logged_in']['npk']."'" ;
		}

		$query =  $this->db->query("SELECT * 
			      FROM pabrik.adjustment_heading a
			      INNER JOIN accounting.tperusahaan b on a.kode_pt=b.kode_pt
			      WHERE 1=1 
			      AND a.tgl_posting is null ".$where);
		return $query->num_rows();

	}
	public function fetch_data_list_adjustment($limit, $offset, $filter){
		$where = "";
		if ($filter['search'] != ""){
		  	$where .= " AND upper(b.kode_pt) like '%".$filter['search'] ."%'";
			 $where .= " OR upper(a.noadjust) like'%".$filter['search'] ."%'";
			              
		}

		if ($filter['date'] == "") {
		  	$filter['date'] = date('Y-m-d');
		}

		if ($this->session->userdata['session_hak']['is_admin'] != 't'){
		  	$where .= " AND a.id_posting='".$this->session->userdata['logged_in']['npk']."'" ;
		}

		$query =  $this->db->query("SELECT 
		          a.kode_pt,
		          a.noadjust,
		          to_char(a.tgl_trx,'DD-MM-YYYY') as tanggal,
		          b.nama_pt
		          FROM pabrik.adjustment_heading a
		          INNER JOIN accounting.tperusahaan b on a.kode_pt=b.kode_pt
		          WHERE 1=1
		          AND a.flag <> 'true' ".$where.
		          "ORDER BY tgl_trx desc  limit ".$limit." offset ".$offset);

		return $query->result();
	}
  public function get_adj_heading($data){
	$data['noreg'] = str_replace('_','/',$data['noreg']);
	$query = $this->db->query("SELECT a.*,
								to_char(a.tgl_awal,'DD-MM-YYYY') as tgl_awal,
								to_char(a.tgl_akhir,'DD-MM-YYYY') as tgl_akhir,
								a1.nama as npk1,
								a2.nama as npk2,
								a3.nama as npk3
								From pabrik.adjustment_heading a
								LEFT JOIN payroll.master_biodata a1 on a.kode_npk1 = a1.no_npk
								LEFT JOIN payroll.master_biodata a2 on a.kode_npk2 = a2.no_npk
								LEFT JOIN payroll.master_biodata a3 on a.kode_npk3 = a3.no_npk
								where a.kode_pt = '".$data['kode_pt']."' and a.noadjust ='".$data['noreg']."'
							");
	return $query->result();
  }
  public function get_adj_detail($data){
	$data['noreg'] = str_replace('_','/',$data['noreg']);
	$query = $this->db->query("SELECT a.*, b.nama_suplier, to_char(a.tgl,'DD-MM-YYYY') as tgl_detail FROM pabrik.adjustment_detail a
								LEFT join pabrik.master_suplier b on a.kode_suplier = b.kode_suplier
								where a.kode_pt ='".$data['kode_pt']."' and a.noadjust ='".$data['noreg']."'
							");
	return $query->result();
}
	public function model_update_adj($data){
	    $this->db->trans_start();
    $query1 = $this->db->query("UPDATE pabrik.adjustment_heading
                                SET flag = '1'
                                WHERE kode_pt = '".$data['kode_pt']."'
                                AND noadjust = '".$data['noreg']."'
                                ");

    $query2 = $this->db->query("UPDATE pabrik.adjustment_detail
                                SET flag = '1'
                                WHERE kode_pt = '".$data['kode_pt']."'
                                AND noadjust = '".$data['noreg']."' 
                                ");
    //delete approval
    $this->tool_model->delete_approval($data['noreg']);
    //end delete approval
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'open key : trans Adjustment | '.
    'data : '.$data['noreg'];
    
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function model_get_adj_pp($data){
  	 $where = "";

        if (isset($data['kode_pt']) && $data['kode_pt'] != ""){
              $where .= " upper(kode_pt) = '".$data['kode_pt'] ."' ";
        }

        if (isset($data['open']) && $data['open'] != ""){
            $where .= " and date(tgl_posting_pp) IS NULL ";                           
        }

        if (isset($data['is_approved']) && $data['is_approved'] != ""){
            $where .= " and is_approved='t' ";                           
        }
        $query = $this->db->query("SELECT
									nama_suplier,
									noadjust,
									kode_suplier,
									keterangan,
									SUM (gt_adj) AS grand_total,
									To_char(tgl_awal, 'DD/MM/YYYY') AS tgl_awal,
									To_char(tgl_akhir, 'DD/MM/YYYY') AS tgl_akhir
								FROM
									pabrik.vw_gets_adjustment
								WHERE
									".$where."
								GROUP BY nama_suplier, noadjust,kode_suplier,tgl_awal,tgl_akhir,keterangan");

        if ($query->num_rows() > 0) {
          return $query->result() ;
        }
        else{ 
          return false;
        }
  }
  public function model_adj_pp_detail($data){
  		$where='';

  		if (isset($data['kode_suplier']) && $data['kode_suplier'] != ""){
           $where .="and a.kode_suplier='".$data['kode_suplier']."'";
        }			
  		$query = $this->db->query("SELECT
									'-' AS bulan_tanam,
									'-' AS tahun_tanam,
									'null' AS periode_panen,
									'-' AS kode_blok,
									'-' AS tm,
									'1' AS status_gaji,
									'-' AS kode_activity,
									C .nama_perkiraan AS nama_perkiraan,
									b.sts AS status_perkiraan,
									b.kode_perkiraan,
										round(
											SUM (total_adj_bayar) :: NUMERIC - SUM (total_bayar) :: NUMERIC - SUM (total_adj_bmuat) :: NUMERIC
										)
								AS total
								FROM
									pabrik.vw_gets_adjustment A 
									LEFT JOIN accounting.setup_otomatis_jurnal b ON A .kode_pt = b.kode_pt
									AND b.kode_transaksi = '016'
									AND b.kel = '1'
									LEFT JOIN accounting.setup_kode_perkiraan C ON A .kode_pt = C .kode_pt
									AND b.kode_perkiraan = C .kode_perkiraan
									where noadjust ='".$data['noadjust']."' ".$where." GROUP BY
									A .kode_suplier,
									A .noadjust,
									C .nama_perkiraan,
									b.sts,
									b.kode_perkiraan
								UNION
									SELECT
										'-' AS bulan_tanam,
										'-' AS tahun_tanam,
										'null' AS periode_panen,
										'-' AS kode_blok,
										'-' AS tm,
										'1' AS status_gaji,
										'-' AS kode_activity,
										C .nama_perkiraan AS nama_perkiraan,
										b.sts AS status_perkiraan,
										b.kode_perkiraan,
										round(SUM(total_adj_pph))
										AS total
									FROM
										pabrik.vw_gets_adjustment A
									LEFT JOIN accounting.setup_otomatis_jurnal b ON A .kode_pt = b.kode_pt
									AND b.kode_transaksi = '016'
									AND b.kel = '2'
									LEFT JOIN accounting.setup_kode_perkiraan C ON A .kode_pt = C .kode_pt
									AND b.kode_perkiraan = C .kode_perkiraan
									where noadjust='".$data['noadjust']."' ".$where." GROUP BY
									A .kode_suplier,
									A .noadjust,
									C .nama_perkiraan,
									b.sts,
									b.kode_perkiraan");	
				return $query->result();
  	}

  public function model_calculate_total($param){

  		$where = '';
    	$kode_pt = $param['kode_pt'];
    	$tgl_awal = $param['tgl_awal'];
		$tgl_akhir = $param['tgl_akhir'];
		$lokasi = $param['lokasi'];

		if(isset($lokasi) AND $lokasi != '') {
			if($lokasi == 1) {
				$where .= "AND lokasi='2' AND lokasi_buah='plasma'";	
			} else {
				$where .= "AND lokasi='1'";	
			}
			
		}

		if(isset($tgl_awal) AND $tgl_awal != '' AND isset($tgl_akhir) AND $tgl_akhir != '') {
			$where .= "AND tgl BETWEEN '".$tgl_awal."' AND '".$tgl_akhir."'";
		}

		if(isset($kode_pt) AND $kode_pt != '') {
			$where .= "AND kode_pt = '".$kode_pt."'";
		}


	    $query = $this->db->query("SELECT SUM (subtotal) AS total_pembelian_tbs,SUM (pph) AS pot_pph,
	    								  SUM (subtotal) - SUM (pph) as pot_min_pph,SUM (b_bongkar_muat) as bmuat,
	    								  SUM (subtotal) - SUM (pph) - SUM (b_bongkar_muat) as tokes
									FROM
										pabrik.vw_group_by_sup_harga_timbangan
									WHERE	
										tgl_posting is NULL ".$where."");
	    return $query->result();
  	}

}
