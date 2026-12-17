<?php

Class Landclear_model extends CI_Model {

	public function getAfdelling($data = array()){
		$where='';
		if(isset($data['kode_pt']) && $data['kode_pt'] !=''){
			$where .=" and kode_pt='".$data['kode_pt']."'";
		}
		$query = $this->db->query("select substring(kode_blok from 1 for 2) as afdelling
						  from landclearing.master_blok where 1=1 ".$where."
						  group by substring(kode_blok from 1 for 2)
						  order by substring(kode_blok from 1 for 2)");
		if ($query->num_rows() > 0) {
          return $query->result() ;
        }
        else{
          return false;
        }
	}

	public function getMasterBlok($data){
		// TM diambil dari transaksi_potensi_panen. Bila potensi belum diproses, TM dihitung dari
		// bulan/tahun tanam (pembulatan) dengan aturan yang sama: bulan 1-12 = -2 (TBM 1),
		// 13-24 = -1 (TBM 2), 25-36 = 0 (TBM 3), 37-48 = 1 (TM 1), dst.
		$tanam_valid = "coalesce(trim(a.tahun_pembulatan),'') ~ '^[0-9]{4}$' and coalesce(trim(a.bulan_pembulatan),'') ~ '^(0?[1-9]|1[0-2])$'";
		$umur_bulan = "((".(int)date('Y')." - trim(a.tahun_pembulatan)::int)*12 + ".(int)date('n')." - trim(a.bulan_pembulatan)::int)";
		$tm_hitung = "(case when ".$tanam_valid." then greatest(-2, floor((".$umur_bulan." - 1)/12.0) - 2)::int end)";
		$panen_hitung = "(case when ".$tanam_valid." then (array_agg(a.periode order by a.luas desc))[1] + make_interval(months => ".$umur_bulan.") end)";
		$where ='';
		$select = "";
		$groupby = "";
		$join = "";

		if(isset($data['kode_pt']) && $data['kode_pt'] !=''){
			if (strlen($where) == 0){
				$where .=' where ';
			}else{
				$where .=' and ';
			}

			$where .="a.kode_pt='".$data['kode_pt']."'";
		}

		if(isset($data['site']) && $data['site'] !=''){
			if (strlen($where) == 0){
				$where .=' where ';
			}else{
				$where .=' and ';
			}

			$where .="a.kode_pt='".$data['site']."'";
		}

		if(isset($data['site2']) && $data['site2'] !=''){
			if (strlen($where) == 0){
				$where .=' where ';
			}else{
				$where .=' and ';
			}

			$where .="a.kode_pt='".$data['site2']."'";
		}
		
		if(isset($data['afdelling']) && $data['afdelling']  !='' && $data['afdelling'] !='all'){
			if (strlen($where) == 0){
				$where .=' where ';
			}else{
				$where .=' and ';
			}

			$where .="substring(a.kode_identitas from 1 for 2) ='".$data['afdelling']."'";
		}	

		if(isset($data['bulan']) && $data['bulan'] !=''){
			if (strlen($where) == 0){
				$where .=' where ';
			}else{
				$where .=' and ';
			}

			$where .="a.bulan_tanam ='".$data['bulan']."'";
		}

		if(isset($data['tahun']) && $data['tahun'] !=''){
			if (strlen($where) == 0){
				$where .=' where ';
			}else{
				$where .=' and ';
			}

			$where .="a.tahun_tanam ='".$data['tahun']."'";
		}

		if(isset($data['kode_identitas']) && $data['kode_identitas'] !=''){
			if (strlen($where) == 0){
				$where .=' where ';
			}else{
				$where .=' and ';
			}

			$where .="a.kode_identitas ='".$data['kode_identitas']."'";
		}

		if(isset($data['tm']) && $data['tm'] !=''){
			if (strlen($where) == 0){
				$where .=' where ';
			}else{
				$where .=' and ';
			}

			$where .="a.tm ='".$data['tm']."'";
		}

		if(isset($data['kode_blok']) && $data['kode_blok'] !=''){
			if (strlen($where) == 0){
				$where .=' where ';
			}else{
				$where .=' and ';
			}

			$where .="a.kode_blok='".$data['kode_blok']."'";
		}

		if(isset($data['is_marihat']) && $data['is_marihat'] !=''){
			// $select = ", (CASE 
   //                          WHEN x.stat_perhitungan = 'ts1' THEN y.ts1 
   //                          WHEN x.stat_perhitungan = 'ts2' THEN y.ts2 
   //                          WHEN x.stat_perhitungan = 'ts3' THEN y.ts3
   //                          WHEN x.stat_perhitungan = 'ps1' THEN y.ps1
   //                          WHEN x.stat_perhitungan = 'rbt1' THEN y.rbt1
   //                          WHEN x.stat_perhitungan = 'rjt1' THEN y.rjt1
   //                          WHEN x.stat_perhitungan = 'ps2' THEN y.ps2
   //                          WHEN x.stat_perhitungan = 'rbt2' THEN y.rbt2 
   //                          WHEN x.stat_perhitungan = 'rjt2' THEN y.rjt2 
   //                          WHEN x.stat_perhitungan = 'ps3' THEN y.ps3 
   //                          WHEN x.stat_perhitungan = 'rbt3' THEN y.rbt3 
   //                          WHEN x.stat_perhitungan = 'rjt3' THEN y.rjt3 
   //                          ELSE 0 
   //                        END) as perhitungan
			// 			  ";
			$select = ",y.ps3 as perhitungan";
			$groupby = ",y.ps3";
			//" LEFT JOIN (SELECT kode_pt,kode_blok,stat_perhitungan,periode_panen FROM landclearing.transaksi_potensi_panen GROUP BY kode_blok,kode_pt,stat_perhitungan,periode_panen) x ON x.kode_pt = a.kode_pt and x.kode_blok = a.kode_blok
			$join = "LEFT JOIN landclearing.standard_marihat y ON y.umur_tahun::integer = coalesce(b.tm,".$tm_hitung.")+2 AND a.kode_pt = y.kode_pt";
			
		}

		$query = $this->db->query("select 
									a.kode_pt ,
									a.kode_identitas ,
								  	a.kode_blok ,
							  		a.bulan_pembulatan as bulan_tanam,
								  	a.tahun_pembulatan as tahun_tanam,
								  	round(sum(a.luas)::numeric,4)::float8 as luas ,
								  	sum(a.pokok) as pokok ,
								  	max(a.sph) as sph ,
								  	max(a.inti_plasma) as inti_plasma ,
								  	max(a.dept) as dept,
								  	max(a.periode) as periode,
								  	a.status_proses,
								  	max(a.insert_date) as  insert_date,
								  	sum(a.tanam) as tanam,
								  	sum(a.sisip) as sisip ,
								  	sum(a.mati) as mati,
								  	sum(a.panen) as panen,
								  	a.bulan_pembulatan ,
								  	a.tahun_pembulatan ,
									coalesce(max(b.tm),".$tm_hitung.") as tm,to_char(coalesce(max(b.periode_panen),".$panen_hitung."),'DD/MM/YYYY') as periode_panen ".$select.",substring(a.kode_blok from 1 for 2) as afdelling
									FROM landclearing.master_blok a	
									left join landclearing.transaksi_potensi_panen b on b.kode_pt=a.kode_pt 
									and b.periode_tanam=(select z.periode from landclearing.master_blok z where z.kode_pt=a.kode_pt and z.kode_blok=b.kode_blok order by luas desc limit 1)
									and b.kode_blok=a.kode_blok 
									and to_char(b.panen_pembulatan,'MM/YYYY')='".date('m')."/".date('Y')."'
									".$join.$where." group by a.kode_pt ,
									a.kode_pt ,
									a.kode_identitas ,
								  	a.kode_blok ,
								  	a.status_proses,
									a.bulan_pembulatan ,
									a.tahun_pembulatan ".$groupby." 
									 order by a.kode_blok");
		if ($query->num_rows() > 0) {
          return $query->result() ;
        }
        else{
          return false;
        }
	}

	public function list_perhitungan($param){
	    $query = $this->db->query("select ".$param['coloumn']." as perhitungan 
	    							FROM landclearing.standard_marihat 
	    							WHERE umur_tahun='".$param['param']."' 
	    							AND kode_pt='".$param['kode_pt']."'");
	    return $query->result();
	  }

	public function getStandarMarihat($data){
		$where ='';
		if($data['site'] !=''){
			if (strlen($where) == 0){
				$where .=' where ';
			}else{
				$where .=' and ';
			}

			$where .="kode_pt ='".$data['site']."'";
		}
		$query = $this->db->query("select * from landclearing.standard_marihat ".$where ." order by umur_tahun");
		if ($query->num_rows() > 0) {
          return $query->result() ;
        }
        else{
          return false;
        }
	}

	public function transaksiPotensi($data){
		$this->db->trans_start();
		
		$where ="";
		$where_potensi ="";
		if(($data['site'] !='') &&  isset($data['site'])){
			$where_potensi .=" and a.kode_pt ='".$data['site']."'";
			$where .=" and a.kode_pt ='".$data['site']."'";
		}

		if(($data['afdelling'] !='') && isset($data['afdelling'])){
			$where_potensi .=" and substring(a.kode_identitas from 1 for 2) ='".$data['afdelling']."'";
			$where .=" and substring(a.kode_identitas from 1 for 2) ='".$data['afdelling']."'";
		}
		
		if(($data['kode_blok'] !='') && isset($data['kode_blok'])){
			$where_potensi .=" and a.kode_blok ='".$data['kode_blok']."'";
			$where .=" and a.kode_blok ='".$data['kode_blok']."'";
		}

		if(($data['bulan_tanam'] !='')&& isset ($data['bulan_tanam']) &&($data['tahun_tanam'] !='') && isset($data['tahun_tanam'])){
			if(strlen($data['bulan_tanam']) == '1'){
				$bulan_tanam = '0'.$data['bulan_tanam'];
			}else{
				$bulan_tanam = $data['bulan_tanam'];
			}
			$where_potensi .=" and to_char(a.periode_tanam,'MM/YYYY') ='".$bulan_tanam."/".$data['tahun_tanam']."'";
			$where  .= " and a.bulan_tanam='".$data['bulan_tanam']."' and a.tahun_tanam='".$data['tahun_tanam']."'";
		}

		$this->db->query("delete from landclearing.TRANSAKSI_POTENSI_PANEN a where a.tm='".$data['tahun_panen']."' ".$where_potensi);
		for($i=0;$i<=11;$i++){
			$counterBulan = (int)$data['bulan_panen'] + (int)$i;
			$this->db->query("INSERT INTO LANDCLEARING.TRANSAKSI_POTENSI_PANEN ( KODE_PT, KODE_IDENTITAS, KODE_BLOK, PERIODE_TANAM, PERIODE_PANEN, JUMLAH_POTENSI, TM ,INSERT_DATE,STAT_PERHITUNGAN,PANEN_PEMBULATAN)
										SELECT a.KODE_PT, a.KODE_IDENTITAS,a.KODE_BLOK,a.periode as periode, (a.PERIODE + INTERVAL '".$counterBulan ." month') AS PANEN,
										(c.".$data['perhitungan']."*(a.pokok + a.tanam + a.sisip - a.mati)/12) as tonase_bulan,".$data['tahun_panen'].",now(),'".$data['perhitungan']."',
										(to_date(tahun_pembulatan||'/'||(
											    case when length(bulan_pembulatan) =1 then
											    '0'||bulan_pembulatan
											    else
											    bulan_pembulatan
											    end)
											    ||'/01' ,'YYYY/MM/DD') + INTERVAL '".$counterBulan ." month' )
										FROM landclearing.master_blok a
										left join (select kode_pt,".$data['perhitungan']." from landclearing.standard_marihat  
										where umur_bulan_awal='".$data['bulan_panen']."') AS c on c.kode_pt=a.kode_pt
										where  a.status_proses='yes' and a.periode is not null and a.bulan_tanam <> '0' and tahun_tanam <> '0'  and a.pokok > 0 
										and a.bulan_tanam is not null and  a.tahun_tanam is not null".$where."
										order by a.periode");

		}


		
		
		//update panen KG
		$qry = $this->db->query("select a.panen_jjg ,b.tm,b.stat_perhitungan,a.kode_blok,a.bulan_trans,a.tahun_trans,a.periode_tanam from landclearing.transaksi_realisasi a	
									left join landclearing.transaksi_potensi_panen b on b.kode_pt=a.kode_pt 
									and b.periode_tanam=a.periode_tanam and b.kode_blok=a.kode_blok 
									and to_char(b.periode_panen,'MM')=a.bulan_trans and to_char(b.periode_panen,'YYYY')=a.tahun_trans
									where a.kode_pt='".$data['site']."'");

		foreach ($qry->result() as $row) {
			$tm = $row->tm;
			$umur_tahun = (int)$tm + 2;
			$qry2 = $this->db->query("select ".$data['perhitungan']." as pengali from landclearing.standard_marihat where umur_tahun='".$umur_tahun."' and kode_pt='".$data['site']."'");
			$rowstd = $qry2->result();
			$panen_kg = ($row->panen_jjg * $rowstd[0]->pengali) / 12;
			$panen_kg= round($panen_kg,2);
			$this->db->query("update landclearing.transaksi_realisasi 
							  set panen_kg = ".$panen_kg.
							  "  where kode_pt='".$data['site']."' 
							and kode_blok='".$row->kode_blok."' and bulan_trans='".$row->bulan_trans."'
							and tahun_trans='".$row->tahun_trans."'
						    and periode_tanam='".$row->periode_tanam."'"); 
			
		}
		$this->db->trans_complete();

	    if ($this->db->trans_status() === FALSE) {
	       return false;
	    }else{
	       //$this->master->log('Proses potensi panen');
	       return true;
	    }
	}

	public function masterBlokPost($data){
		$this->db->trans_start();
		$this->db->query("delete from landclearing.master_blok where 
									kode_pt='".$data['site']."'
									and kode_identitas='".$data['hid_identitas']."'
									and kode_blok='".$data['hid_blok']."'
									and bulan_tanam='".$data['hid_bulan']."'
									and tahun_tanam='".$data['hid_tahun']."'");
		$query = $this->db->query("insert into landclearing.master_blok 
								   (kode_pt,kode_identitas,kode_blok,luas,pokok,sph,bulan_tanam,
								   	tahun_tanam,periode,status_proses,inti_plasma,insert_date) values ('".$data['site']."',
								   	'".$data['identitas']."','".$data['blok']."',".$data['luas']."
								   ,".$data['pokok'].",".$data['sph'].",'".$data['bulan']."',
								   '".$data['tahun']."',".$data['periode'].",'TRUE'
								   ,'".$data['lahan']."',now())");

		//refresh store cache
        $param['kode_pt'] = $data['site'];
        $this->tool_model->store_cache($param,'reload','master_blok');   
        //EOF refresh

	    $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            return false;
        }else{
        	$this->master->log('Insert Master Blok');
            return true;
       }
	}

	public function existMasteBlok($data){
		$query = $this->db->query("select * from landclearing.master_blok where
									kode_pt='".$data['site']."' and kode_identitas='".$data['identitas']."'
									and kode_blok='".$data['blok']."'
									and bulan_tanam='".$data['bulan']."'
									and tahun_tanam='".$data['tahun']."'");
		return $query->num_rows();
	}

	public function MasterBlokDel($data){
		$query = $this->db->query("delete from landclearing.master_blok where 
									kode_pt='".$data['site']."'
									and kode_identitas='".$data['identitas']."'
									and kode_blok='".$data['blok']."'
									and bulan_tanam='".$data['bulan']."'
									and tahun_tanam='".$data['tahun']."'");

		//refresh store cache
        $param['kode_pt'] = $data['site'];
        $this->tool_model->store_cache($param,'reload','master_blok');   
        //EOF refresh
        
		if ($query) {
	        return true;
	        $this->master->log('Delete Master Blok');
	    }else{	        
	        return false;
	    }
	}


	public function model_lokasi($param){
		$where = "";
		 $inti = (int)$param['site']-1;
     	 $plasma = (int)$param['site']+1;
		if ($param['dept']!= "") {
			$where = " AND dept = '".$param['dept']."' ";
		}
		$query = $this->db->query("SELECT kode_identitas,kode_blok 
	                          FROM landclearing.master_blok
	                          WHERE kode_pt = '".$param['site']."' or kode_pt = '".$inti."' or kode_pt = '".$plasma."' 
	                          ".$where."
	                          GROUP BY kode_identitas,kode_blok");
		return $query->result() ;
	}


	public function list_biodata_pemilik($data,$limit ='', $offset ='',$filter = 'and') {

        $where = "";
        $limitOffset = "";
        
        if(isset($data['search']) && $data['search'] != ''){
            $where .= " and (upper(b.nama_pt) like '%".$data['search'] ."%'";
            $where .= " or upper(a.no_ktp) like'%".$data['search'] ."%' or upper(a.nama) like'%".$data['search'] ."%')";  
        }
        if (isset($data['kode_pt']) && $data['kode_pt'] != ""){
              $where .= " and upper(a.kode_pt) = '".$data['kode_pt'] ."' ";             
        }
        if (isset($data['nama_pt']) &&  $data['nama_pt'] != ""){
              $where .= " and upper(b.nama_pt) = '".$data['nama_pt'] ."' ";
            
        }

        if (isset($data['no_ktp']) &&  $data['no_ktp'] != ""){
        	$data['no_ktp'] = str_replace("%20", " ", $data['no_ktp']);
            $where .= " and upper(a.no_ktp) = '".$data['no_ktp'] ."' ";
        }

        if (isset($data['nama']) &&  $data['nama'] != ""){
            $where .= " and upper(a.nama) = '".$data['nama'] ."' ";
        }

      
        if (($limit !='') || ($offset != '')){
          $limitOffset .="limit ".$limit." offset ".$offset;
        }


        $query = $this->db->query("select to_char(a.tgl_lahir,'DD-MM-YYYY') as tgl_lahirx,b.nama_pt,a.*,c.foto_1,c.foto_2,c.foto_3,c.foto_4,c.ktp,c.kartu_keluarga,c.akte_nikah,c.peta,a.nama_bank,a.no_rekening,a.an_bank
                from landclearing.master_biodata a
                left join accounting.tperusahaan b on a.kode_pt=b.kode_pt
                left join landclearing.transaksi_foto c on a.no_ktp=c.no_ktp 
                where 1=1
                ".$where."  ORDER BY a.insert_date desc ".$limitOffset);

        if ($query->num_rows() > 0) {
          return $query->result() ;
        }
        else{ 
          return false;
        }
    } 

    public function insert_biodata($data){
        $this->db->trans_start();  
        $query = $this->db->query("delete from landclearing.master_biodata where no_ktp='".$data['no_ktp']."' and kode_pt='".$data['kode_pt']."'");
        $query = $this->db->query("delete from landclearing.transaksi_foto where no_ktp='".$data['no_ktp']."' and kode_pt='".$data['kode_pt']."'");        

       $this->db->query("insert into landclearing.master_biodata values ('".$data['kode_pt']."',
        																			'".$data['no_ktp']."',
        																			'".$data['nama']."',
        																			'".$data['ayah']."',
                                                                                    '".$data['alamat1']."',
        																			'".$data['alamat2']."',
        																			'".$data['telepon']."',
        																			'".$data['pekerjaan']."',
        																			'','".$data['tempat_lahir']."',
        																			".$data['tgl_lahir'].",
        																			'".$data['status_kawin']."',
        																			'".$data['umur']."',
        																			'".$data['memo1']."',
        																			'".$data['memo2']."',
        																			'".$data['memo3']."',
        																			'".$data['jeniskelamin']."','2',
                                                                                    now(),'09','','',
                                                                                    '".$data['ibu']."','".$data['norek']."','".$data['nama_bank']."','".$data['an_bank']."')");
		

        $this->db->query("insert into landclearing.transaksi_foto values ('".$data['kode_pt']."','".$data['no_ktp']."',
        																	'".$data['imageBio1']."',
        																	'".$data['imageBio2']."',
        																	'".$data['imageBio3']."',
        																	'".$data['imageBio4']."',
        																	'".$data['imageBio5']."',
        																	'".$data['imageBio6']."',
        																	'".$data['imageBio7']."',
        																	'".$data['imageBio8']."','2',now())");

        $this->db->trans_complete();
	    if ($this->db->trans_status() === FALSE) {
	        return false;
	    }else{
	    	$this->master->log('Insert master biodata pemilik lahan');
	        return true;
	    } 
    }

    public function update_bio_flag($no_ktp){
    $this->db->trans_start();
    $this->db->query("update landclearing.master_biodata set flag='1' where no_ktp='".$no_ktp."' ");
    $this->db->query("update landclearing.transaksi_foto set flag='1' where no_ktp='".$no_ktp."' ");
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('batal Simpan biodata pemilik lahan');
      return true;
    }
  }

  public function bioDelete($data){
      $no_ktp = $data['no_ktp'];
      $this->db->trans_start();
      $this->db->query("delete from landclearing.master_biodata where no_ktp='".$no_ktp."'");
      $this->db->query("delete from landclearing.transaksi_foto where no_ktp='".$no_ktp."'");
      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
         $this->master->log('delete biodata pemilik lahan heading');
        return true;
      }
    }


	//pragma mark ppk
	public function record_count_pejabat($filter) {
		$where = "";
		if ($filter['search'] != ""){
			$where .= " AND upper(b.kode_pt) like '%".$filter['search'] ."%'";
			$where .= " OR upper(a.lokasi) like'%".$filter['search'] ."%'";                
		}

		if ($filter['date'] == "") {
			$filter['date'] = date('Y-m-d');
		}

		$query =  $this->db->query("SELECT * 
			      FROM landclearing.master_pejabat a
			      INNER JOIN accounting.tperusahaan b on a.kode_pt=b.kode_pt");
		return $query->num_rows();
	}

	public function fetch_data_pejabat($limit, $offset, $filter) {
		$where = "";
		if ($filter['search'] != ""){
		  	$where .= " AND upper(b.kode_pt) like '%".$filter['search'] ."%'";
		  	$where .= " OR upper(a.lokasi) like'%".$filter['search'] ."%'";                
		}

		if ($filter['date'] == "") {
		  	$filter['date'] = date('Y-m-d');
		}

		$query =  $this->db->query("SELECT 
		          	a.kode_pt,
		          	a.komposisi,
		          	b.nama_pt,
		          	a.lokasi
		          	FROM landclearing.master_pejabat a
		          	INNER JOIN accounting.tperusahaan b on a.kode_pt=b.kode_pt
		          	WHERE 1=1 ".$where.
		          	"ORDER BY kode_pt limit ".$limit." offset ".$offset);

		return $query->result() ;
	}

	//pragma mark master checklist
	public function model_master_checklist($param){	    
		$query = $this->db->query("SELECT kode_pt,kode_check_list,keterangan_check_list,status,flag 
		                          FROM landclearing.master_check_list
		                          WHERE kode_pt = '".$param['kode_pt']."'
		                          AND status = '".$param['status']."'
		                          ORDER BY kode_check_list");
		return $query->result() ;
	}

	public function model_proses_checklist($param){
		$this->db->trans_start();

		$query1 = $this->db->query("DELETE FROM landclearing.master_check_list 
	                                WHERE kode_pt = ? 
	                                AND status = ?",
	                                array($param['kode_pt'],
	                                $param['status']));

		for($i = 0; $i<count($param['k_check']) ; $i++){
		  	$query2 = $this->db->query("INSERT INTO landclearing.master_check_list 
	                                  VALUES (?,?,?,?,?,?,?)",
	                                  array($param['kode_pt'],
	                                  $param['k_check'][$i],
	                                  $param['n_check'][$i],
	                                  $param['status'],
	                                  NULL,
	                                  '2',
	                                  NULL));

		  	$container = $param['k_check'][$i];
			$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
			'insert : setup master check list | '.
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

	public function model_insert_checklist($param,$status){
		$this->db->trans_start();

		for($i = 0; $i<count($param['k_check']) ; $i++){
			$todelete = "";
			if ($param['k_check'][$i] != $param['k_hidden'][$i]) {
				$todelete = $param['k_hidden'][$i];
			}else{
				$todelete = $param['k_check'][$i];
			}

			$query1 = $this->db->query("DELETE FROM landclearing.master_check_list 
		                                WHERE kode_pt = ? 
		                                AND status = ?
		                                AND kode_check_list = ?",
		                                array($param['kode_pt'],
		                                $param['status'],
		                                $todelete));

			$query2 = $this->db->query("INSERT INTO landclearing.master_check_list 
		                              VALUES (?,?,?,?,?,?,?)",
		                              array($param['kode_pt'],
		                              $param['k_check'][$i],
		                              $param['n_check'][$i],
		                              $param['status'],
		                              NULL,
		                              '2',
		                              NULL));

			$container = $param['k_check'][$i];
			$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
			'insert : setup master check list | '.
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

	public function model_update_checklist($param,$status){
		$this->db->trans_start();

		for($i = 0; $i<count($param['k_check']) ; $i++){
			$query1 = $this->db->query("UPDATE landclearing.master_check_list 
		                                SET flag = ? 
		                                WHERE kode_pt = ?
		                                AND status = ?
		                                AND kode_check_list = ?",
		                                array('1',
		                                $param['kode_pt'],
		                                $param['status'],
		                                $param['k_check'][$i]));

			$container = $param['k_check'][$i];
			$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
			'batal-simpan : setup master check list | '.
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

	public function model_delete_checklist($param,$status){
		$this->db->trans_start();

		for($i = 0; $i<count($param['k_check']) ; $i++){
			$query1 = $this->db->query("DELETE FROM landclearing.master_check_list 
		                                WHERE kode_pt = ?
		                                AND status = ?
		                                AND kode_check_list = ?",
		                                array(
		                                $param['kode_pt'],
		                                $param['status'],
		                                $param['k_check'][$i]));

			$container = $param['k_check'][$i];
			$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
			'delete : setup master check list | '.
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

	//pragma mark pejabat
	public function model_lokasi_pejabat(){
		$query = $this->db->query("SELECT lokasi
									FROM landclearing.master_pejabat
									GROUP BY lokasi");
		return $query->result() ;
	}

	public function model_pejabat_detail($param){
		$where = "";
		if ($param['kode_pt'] != '') {
			$where =  " AND kode_pt = '".$param['kode_pt']."' ";
		}
		if ($param['lokasi'] != '') {
			$where =  " AND lokasi = '".$param['lokasi']."' ";
		}
		if ($param['k_komposisi'] != '') {
			$where =  " AND komposisi = '".$param['k_komposisi']."' ";
		}
		$query = $this->db->query("SELECT *
								FROM landclearing.master_pejabat
								WHERE 1=1 
								".$where."
								LIMIT 1");
		return $query->result() ;
	}

	public function model_last_komposisi(){
		$query = $this->db->query("SELECT max(komposisi) as komposisi
									FROM landclearing.master_pejabat");
		return $query->result() ;
	}

	public function model_biodata_pejabat($param){
		$select = "";
		$group = "";
		
		//ktp
		if ($param['tipe'] == 'btn-ktp1') {
			$select =  "no_camat";
			$group = "group by no_camat";
		}

		if ($param['tipe'] == 'btn-ktp2') {
			$select =  "no_kepdes";
			$group = "group by no_kepdes";
		}

		if ($param['tipe'] == 'btn-ktp3') {
			$select =  "no_sekdes";
			$group = "group by no_sekdes";
		}

		if ($param['tipe'] == 'btn-ktp4') {
			$select =  "no_bpd";
			$group = "group by no_bpd";
		}	


		//nama
		if ($param['tipe'] == 'btn-nama1') {
			$select =  "nama_camat";
			$group = "group by nama_camat";
		}

		if ($param['tipe'] == 'btn-nama2') {
			$select =  "nama_kepdes";
			$group = "group by nama_kepdes";
		}

		if ($param['tipe'] == 'btn-nama3') {
			$select =  "nama_sekdes";
			$group = "group by nama_sekdes";
		}

		if ($param['tipe'] == 'btn-nama4') {
			$select =  "nama_bpd";
			$group = "group by nama_bpd";
		}

		//memo 1
		if ($param['tipe'] == 'btn-memoa1') {
			$select =  "memo_camat1";
			$group = "group by memo_camat1";
		}

		if ($param['tipe'] == 'btn-memoa2') {
			$select =  "memo_kepdes1";
			$group = "group by memo_kepdes1";
		}

		if ($param['tipe'] == 'btn-memoa3') {
			$select =  "memo_sekdes1";
			$group = "group by memo_sekdes1";
		}

		if ($param['tipe'] == 'btn-memoa4') {
			$select =  "memo_bpd1";
			$group = "group by memo_bpd1";
		}

		//memo 2
		if ($param['tipe'] == 'btn-memob1') {
			$select =  "memo_camat2";
			$group = "group by memo_camat2";
		}

		if ($param['tipe'] == 'btn-memob2') {
			$select =  "memo_kepdes2";
			$group = "group by memo_kepdes2";
		}

		if ($param['tipe'] == 'btn-memob3') {
			$select =  "memo_sekdes2";
			$group = "group by memo_sekdes2";
		}

		if ($param['tipe'] == 'btn-memob4') {
			$select =  "memo_bpd2";
			$group = "group by memo_bpd2";
		}

		//memo 3
		if ($param['tipe'] == 'btn-memoc1') {
			$select =  "memo_camat3";
			$group = "group by memo_camat3";
		}

		if ($param['tipe'] == 'btn-memoc2') {
			$select =  "memo_kepdes3";
			$group = "group by memo_kepdes3";
		}

		if ($param['tipe'] == 'btn-memoc3') {
			$select =  "memo_sekdes3";
			$group = "group by memo_sekdes3";
		}

		if ($param['tipe'] == 'btn-memoc4') {
			$select =  "memo_bpd3";
			$group = "group by memo_bpd3";
		}

		//alamat 3
		if ($param['tipe'] == 'btn-alamat1') {
			$select =  "almt1_kepdes";
			$group = "group by almt1_kepdes";
		}

		if ($param['tipe'] == 'btn-alamat2') {
			$select =  "almt1_kepdes";
			$group = "group by almt1_kepdes";
		}


		$query = $this->db->query("SELECT ".$select." as data_pejabat
									FROM landclearing.master_pejabat ".$group);
		return $query->result() ;
	}

	public function proses_pejabat($param){
		$this->db->trans_start();

		$query1 = $this->db->query("DELETE FROM landclearing.master_pejabat 
	                                WHERE kode_pt = ? 
	                                AND lokasi = ?
	                                AND komposisi = ?",
	                                array($param['kode_pt'],
	                                $param['lokasi'],
	                                $param['k_komposisi']));

		$query2 = $this->db->query("INSERT INTO landclearing.master_pejabat 
                                  VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                                  array($param['kode_pt'],
                                  $param['lokasi'],
                                  $param['k_komposisi'],
                                  $param['ktp'][0],
                                  $param['nama'][0],
                                  $param['memoa'][0],
                                  $param['memob'][0],
                                  $param['memoc'][0],
                                  $param['ktp'][1],
                                  $param['nama'][1],
                                  $param['alamat'][0],
                                  $param['alamat'][1],
                                  $param['memoa'][1],
                                  $param['memob'][1],
                                  $param['memoc'][1],
                                  $param['ktp'][2],
                                  $param['nama'][2],
                                  $param['memoa'][2],
                                  $param['memob'][2],
                                  $param['memoc'][2],
                                  $param['ktp'][3],
                                  $param['nama'][3],
                                  $param['memoa'][3],
                                  $param['memob'][3],
                                  $param['memoc'][3],
                                  '2'));

		$container = $param['k_komposisi'];
		$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
		'insert : setup master pejabat | '.
		'data : '.$container;
		$this->master->log($string);

		$this->db->trans_complete();
		if ($this->db->trans_status() === FALSE) {
		  return false;
		}else{
		  return true;
		} 
	}

	public function update_pejabat($param){
		$this->db->trans_start();

		$query1 = $this->db->query("UPDATE landclearing.master_pejabat 
									SET flag = '2'
	                                WHERE kode_pt = ? 
	                                AND lokasi = ?
	                                AND komposisi = ?",
	                                array($param['kode_pt'],
	                                $param['lokasi'],
	                                $param['k_komposisi']));

		$container = $param['k_komposisi'];
		$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
		'update : setup master pejabat | '.
		'data : '.$container;
		$this->master->log($string);

		$this->db->trans_complete();
		if ($this->db->trans_status() === FALSE) {
		  return false;
		}else{
		  return true;
		} 
	}



	public function hitung_marihat($data){
		$this->db->trans_start();
		$sph = $data['sph'];
		$sql = $this->db->query("select * from landclearing.standard_marihat where kode_pt='".$data['kode_pt']."' ");
		foreach ($sql->result() as $row) {
			$s3 = ($sph * $row->rbt3 * $row->rjt3) / 1000;
			$this->db->query("update landclearing.standard_marihat set ts3='".$s3."', sph='".$sph."' where kode_pt='".$row->kode_pt."' and umur_tahun='".$row->umur_tahun."'");
		}

		$this->db->trans_complete();

		if ($this->db->trans_status() === FALSE) {
		  return false;
		}else{
		  return true;
		} 
	}

	public function tambah_marihatDari($data){
		$this->db->trans_start();
		$sph = $data['sph'];
		$sql = $this->db->query("select * from landclearing.standard_marihat where kode_pt='".$data['kode_pt2']."' ");
		foreach ($sql->result() as $row) {
			$sql2 = $this->db->query("select umur_tahun from landclearing.standard_marihat where kode_pt='".$data['kode_pt']."' and umur_tahun='".$row->umur_tahun."'");
			if ($sql2->num_rows() <= 0) {
				 $this->db->query("insert into landclearing.standard_marihat landclearing.standard_mariha (kode_pt,umur_tahun,umur_bulan_awal,umur_bulan_akhir,
									  ts1,ts2,ts3,ps1,rbt1,rjt1,ps2,rbt2,rjt2,ps3,rbt3,rjt3,insert_date,sph) values ('".$row->kode_pt."',".$row->umur_tahun.",
									  ".$row->umur_bulan_awal.",".$row->umur_bulan_akhir.",".$row->ts1.",".$row->ts2.",".$row->ts3.",".$row->ps1.",
									  ".$row->rbt1.",".$row->rbt2.",".$row->rjt2.",".$row->ps2.",".$row->rbt2.",".$row->rjt2.",".$row->p3.",
									  ".$row->rbt3.",".$row->rjt3.",now(),".$row->sph.")");
			}  		
		}

		$this->db->trans_complete();

		if ($this->db->trans_status() === FALSE) {
		  return false;
		}else{
		  return true;
		} 
	}

	public function fetch_dana_permohonan_data($param) {
    
    $where = "";    
    $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
    if (isset($param['kode_pt']) != "") {

      $where .= " and a.kode_pt = '".$param['kode_pt']."'";
    }

     if (isset($param['tgl_posting']) != "") {

      $where .= " and a.tgl_posting is null";
    }

    if (isset($param['is_approved']) != "") {

      $where .= " and a.is_approved ='t'";
    }
  
    if ($this->session->userdata['session_hak']['is_admin'] != 't') {

      $where .= " and a.kode_pt in (".$arrayTxt.")";
    }      
    $query = $this->db->query("select a.kode_pt,
                                     a.noreg,                                    
                                     to_char(a.tgl,'DD/MM/YYYY') as tgl                                                                  
                              from landclearing.dana_pembebasan_heading a  where 1=1                        
                              ".$where."
                              ORDER BY a.kode_pt");

      if ($query->num_rows() > 0) {
        return $query->result() ;
      }else{
        return false;
      }   
  }

	public function rubah_noktp($data){
		$this->db->trans_start();
		$sql = $this->db->query("update landclearing.master_biodata set no_ktp = '".$data['ktp_baru']."' where no_ktp ='".$data['ktp']."'");
		$sql = $this->db->query("update landclearing.check_list_heading set no_ktp = '".$data['ktp_baru']."' where no_ktp ='".$data['ktp']."'");
		$sql = $this->db->query("update landclearing.transaksi_check_list set no_ktp = '".$data['ktp_baru']."' where no_ktp ='".$data['ktp']."'");
		$sql = $this->db->query("update landclearing.transaksi_check_list_heading set no_ktp = '".$data['ktp_baru']."' where no_ktp ='".$data['ktp']."'");
		
		$this->db->trans_complete();

		if ($this->db->trans_status() === FALSE) {
		  return false;
		}else{
		  $this->master->log('rubah No KTP');
		  return true;
		} 
	}

	

	public function list_grup_checklist($data) {

        $where = "";
        $limitOffset = "";
        
        if (isset($data['kode_pt']) && $data['kode_pt'] != ""){
            $where .= " and upper(kode_pt) = '".$data['kode_pt'] ."' "; 
        }

        $query = $this->db->query("select ".$data['grup']." from landclearing.transaksi_check_list_heading 
                where 1=1
                ".$where."group by ".$data['grup']);

        if ($query->num_rows() > 0) {
          return $query->result() ;
        }
        else{ 
          return false;
        }
    } 

    //pragma mark trans pembebasan lahan
	public function record_count_pembebasan_lahan($filter) {
		$where = "";
		if ($filter['search'] != ""){
			$where .= " AND upper(b.kode_pt) like '%".$filter['search'] ."%'";
			$where .= " OR upper(a.no_persil) like'%".$filter['search'] ."%'";
			$where .= " OR upper(a.no_ktp) like'%".$filter['search'] ."%'";                   
		}

		if ($filter['date'] == "") {
			$filter['date'] = date('Y-m-d');
		}

		$arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and a.kode_pt in (".$arrayTxt.")";

		// if ($this->session->userdata['session_hak']['is_admin'] != 't'){
		// 	$where .= " AND a.id_posting='".$this->session->userdata['logged_in']['npk']."'" ;
		// }

		$query =  $this->db->query("SELECT * 
			      FROM landclearing.transaksi_check_list_heading a
			      INNER JOIN accounting.tperusahaan b on a.kode_pt=b.kode_pt
			      WHERE 1=1 
			      AND a.flag <> 'true' ".$where);
		return $query->num_rows();
	}

	public function record_count_persetujuan($filter) {
		$where = "";
		if ($filter['search'] != ""){
			$where .= " AND (upper(kode_pt) like '%".$filter['search'] ."%'";
			$where .= " OR upper(noreg) like'%".$filter['search'] ."%'";
			$where .= " OR upper(reg_permohonan) like'%".$filter['search'] ."%')";                   
		}

		if ($filter['date'] == "") {
			$filter['date'] = date('Y-m-d');
		}


		if ($this->session->userdata['session_hak']['is_admin'] != 't'){
			$where .= " AND id_posting='".$this->session->userdata['logged_in']['npk']."'" ;
		}

		$query =  $this->db->query("SELECT * 
			      FROM landclearing.dana_persetujuan_heading where tgl_posting is null ".$where);
		return $query->num_rows();
	}

	public function record_count_permohonan_dana($filter){
		$where = "";
		if ($filter['search'] != ""){
			$where .= " AND upper(b.kode_pt) like '%".$filter['search'] ."%'";
			$where .= " OR upper(a.noreg) like'%".$filter['search'] ."%'";                 
		}

		if ($filter['date'] == "") {
			$filter['date'] = date('Y-m-d');
		}


		if ($this->session->userdata['session_hak']['is_admin'] != 't'){
			$where .= " AND a.id_posting='".$this->session->userdata['logged_in']['npk']."'" ;
		}

		$query =  $this->db->query("SELECT * 
			      FROM landclearing.dana_pembebasan_heading a
			      INNER JOIN accounting.tperusahaan b on a.kode_pt=b.kode_pt
			      WHERE 1=1 
			      AND a.tgl_posting is null ".$where);
		return $query->num_rows();
	}

	public function fetch_data_pembebasan_lahan($limit, $offset, $filter) {
		$where = "";
		if ($filter['search'] != ""){
		  	$where .= " AND (upper(b.kode_pt) like '%".$filter['search'] ."%'";
			 $where .= " OR upper(a.no_persil) like'%".$filter['search'] ."%'";
			$where .= " OR upper(a.no_ktp) like'%".$filter['search'] ."%')";               
		}

		if ($filter['date'] == "") {
		  	$filter['date'] = date('Y-m-d');
		}

		// if ($this->session->userdata['session_hak']['is_admin'] != 't'){
		//   	$where .= " AND a.id_posting='".$this->session->userdata['logged_in']['npk']."'" ;
		// }

		$arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and a.kode_pt in (".$arrayTxt.")";


		$query =  $this->db->query("SELECT 
		          a.kode_pt,
		          a.no_ktp,
		          a.no_persil,
		          to_char(a.tgl_pernyataan,'DD-MM-YYYY') as tgl_pernyataan,
		          b.nama_pt,
		          (CASE 
		            WHEN COALESCE(a.status_bayar,'0') = '0' THEN 'BELUM'  
		            WHEN status_bayar = '1' THEN 'BELUM'  
		            ELSE 'SUDAH' 
		          END) AS status_bayar,
			      a.status_bayar as sts_bayar,	
				  a.status_jual 
		          FROM landclearing.check_list_heading a
		          INNER JOIN accounting.tperusahaan b on a.kode_pt=b.kode_pt
		          WHERE 1=1
		          AND a.flag <> 'true' ".$where.
		          "ORDER BY tgl_pernyataan desc  limit ".$limit." offset ".$offset);

		return $query->result() ;
	}

	public function fetch_data_persetujuan($limit, $offset, $filter) {
		$where = "";
		if ($filter['search'] != ""){
		  	$where .= " AND (upper(kode_pt) like '%".$filter['search'] ."%'";
			$where .= " OR upper(noreg) like'%".$filter['search'] ."%'";
			$where .= " OR upper(reg_permohonan) like'%".$filter['search'] ."%')";               
		}

		if ($filter['date'] == "") {
		  	$filter['date'] = date('Y-m-d');
		}

		if ($this->session->userdata['session_hak']['is_admin'] != 't'){
		  	$where .= " AND id_posting='".$this->session->userdata['logged_in']['npk']."'" ;
		}

		$query =  $this->db->query("select kode_pt,noreg,reg_permohonan,to_char(tgl,'DD/MM/YYYY') as Tanggal,tot_biaya_setuju,tot_biaya_tdk_setuju from landclearing.dana_persetujuan_heading where tgl_posting is null ".$where.
		          "ORDER BY tanggal desc  limit ".$limit." offset ".$offset);

		return $query->result() ;
	}

	public function fetch_data_permohonan_dana($limit, $offset, $filter){
		$where = "";
		if ($filter['search'] != ""){
		  	$where .= " AND upper(b.kode_pt) like '%".$filter['search'] ."%'";
			$where .= " OR upper(a.noreg) like'%".$filter['search'] ."%'";           
		}

		if ($filter['date'] == "") {
		  	$filter['date'] = date('Y-m-d');
		}

		if ($this->session->userdata['session_hak']['is_admin'] != 't'){
		  	$where .= " AND a.id_posting='".$this->session->userdata['logged_in']['npk']."'" ;
		}

		$query =  $this->db->query("SELECT
					a.kode_pt,
					a.noreg,
					to_char(a.tgl,'DD-MM-YYYY') AS tgl,
					b.nama_pt
					FROM
					landclearing.dana_pembebasan_heading AS a
					INNER JOIN accounting.tperusahaan AS b ON a.kode_pt = b.kode_pt
					WHERE
					a.tgl_posting is null ".$where.
		            "ORDER BY tgl desc  limit ".$limit." offset ".$offset);

		return $query->result() ;

	}
	public function model_biodata_list($param){
		$inti = (int)$param['k_pt']-1;
     	$plasma = (int)$param['k_pt']+1;
		$query = $this->db->query("SELECT no_ktp,
								nama,		
								umur,
								telpon,
								pekerjaan,
								tempat_lahir,
								to_char(tgl_lahir,'DD-MM-YYYY') as tgl_lahir,
								status,
								alamat_1,
								alamat_2
								FROM landclearing.master_biodata
								WHERE kode_pt = '".$param['k_pt']."' or kode_pt = '".$inti."' or kode_pt = '".$plasma."'");
		return $query->result() ;
	}

	public function model_ktp_detail($k_pt,$ktp){
		$query = $this->db->query("SELECT *
								FROM landclearing.master_biodata
								WHERE kode_pt = '".$k_pt."'
								AND no_ktp = '".$ktp."' LIMIT 1");
		return $query->result();
	}

	public function model_detail_persil($param){
		$query = $this->db->query("SELECT no_persil
								FROM landclearing.check_list_heading
								WHERE kode_pt = '".$param['k_pt']."'
								AND no_persil = '".$param['k_persil']."' LIMIT 1");
		return $query->result();
	}
	public function model_cek_luas_tanah($param){
		$query = $this->db->query("SELECT tanah_pmilik
								FROM landclearing.transaksi_check_list_heading
								WHERE kode_pt = '".$param['k_pt']."'
								AND no_persil = '".$param['k_persil']."'
                                LIMIT 1");
		return $query->result();
	}
	public function model_persil_list($param){
		$query = $this->db->query("SELECT no_persil,lokasi_tanah,desa,kecamatan,kabupaten,provinsi,tanah_pmilik
								FROM landclearing.transaksi_check_list_heading
								WHERE kode_pt = '".$param['k_pt']."' and no_ktp = '".$param['ktp']."'");
		return $query->result();
	}

	public function model_vegetasi_list(){
		$query = $this->db->query("SELECT vegetasi
								FROM landclearing.transaksi_check_list_heading
								GROUP BY vegetasi");
		return $query->result();
	}

	public function model_veg_list($param){
		if ($param['index'] == '5') {
			$param['index'] = '4';
		}

		$query = $this->db->query("SELECT VGTS_".$param['index']."
								FROM landclearing.transaksi_check_list_heading
								GROUP BY VGTS_".$param['index']."");
		return $query->result() ;
	}

	public function model_tanah_list(){
		$query = $this->db->query("SELECT lokasi_tanah
								FROM landclearing.transaksi_check_list_heading
								GROUP BY lokasi_tanah");
		return $query->result();
	}
    public function model_noreg_list($param){
        $kueri = $this->db->query("select no,luas_tanah_h,lokasi_tanah,desa,kecamatan,kabupaten,provinsi
                                    from landclearing.transaksi_check_list_heading
                                    where no_persil ='".$param['persil_id']."' and kode_pt ='".$param['k_pt']."'
                                    ");
        
        return $kueri->result();
    }

	public function model_desa_list(){
		$query = $this->db->query("SELECT desa
								FROM landclearing.transaksi_check_list_heading
								GROUP BY desa");
		return $query->result() ;
	}

	public function model_kabupaten_list(){
		$query = $this->db->query("SELECT kabupaten
								FROM landclearing.transaksi_check_list_heading
								GROUP BY kabupaten");
		return $query->result() ;
	}

	public function model_kecamatan_list(){
		$query = $this->db->query("SELECT kecamatan
								FROM landclearing.transaksi_check_list_heading
								GROUP BY kecamatan");
		return $query->result() ;
	}

	public function model_provinsi_list(){
		$query = $this->db->query("SELECT provinsi
								FROM landclearing.transaksi_check_list_heading
								GROUP BY provinsi");
		return $query->result() ;
	}


	public function model_status_list(){
		$query = $this->db->query("SELECT status
								FROM landclearing.transaksi_check_list_heading
								GROUP BY status");
		return $query->result() ;
	}

	public function model_bavl_list(){
		$query = $this->db->query("SELECT no_ba
								FROM landclearing.transaksi_check_list_heading
								GROUP BY no_ba");
		return $query->result() ;
	}

	public function model_bapl_list(){
		$query = $this->db->query("SELECT no_ba
								FROM landclearing.transaksi_check_list_heading
								GROUP BY no_ba");
		return $query->result() ;
	}

	public function model_mou_list(){
		$query = $this->db->query("SELECT no_ba
								FROM landclearing.transaksi_check_list_heading
								GROUP BY no_ba");
		return $query->result();
	}
    public function model_penjualan_plasma($data,&$persilBaru){
        $this->db->trans_start();
        $no_persil = $this->db->query("select max(no_persil) as no_persil from landclearing.transaksi_check_list_heading where no_persil like '".$data['persil_id']."%'")->row('no_persil');
 
        /*
        if(strpos($no_persil, '-') == true) {
            $x = explode('-', $no_persil); // array(1000, 01);
            $_y = array_shift($x); // dapatkan nomor yang didepan/no_persil (1000)
            $_x = array_pop($x); // dapatkan nomor yang dibelakang (01)
            $__x = intval($_x); // ubah string menjadi integer (01 -> 1)
            $___x = $__x+1; // tambahkan 1 (1+1 = 2)
            $____x = sprintf("%02d", $___x); // format 0 didepan angka (02)
            $_____x = $_y.'-'.$____x; // satukan no_persil dg nomor plasma 1000-02
            $persil = $_____x;
        } else {
            $persil = $no_persil.'-01';
        }
        */
        $tmp	="0";
        $cek4 = substr($no_persil,0,-2);
        if(strpos($no_persil,"-") > 0 )
    	{
		$cari = strstr($no_persil,"-");
		$dt = substr($cari,-1);
		#$dt = strlen($dt);
		$dt = $dt+1;
		$hasil = $cek4.$tmp.$dt;
	    }else{
		$hasil = $no_persil."-01";
		}
        #return $hasil;
        $persilBaru = $hasil;
       
        // 1 transaksi_cek_list_heading
       
        $this->db->query("INSERT into landclearing.transaksi_check_list_heading
                        (kode_pt,
                        no_persil,
                        no_ktp,
                        asal_tanah,
                        dari,
                        sbl_utara,
                        sbl_selatan,
                        sbl_timur,
                        sbl_barat,
                        luas_tanah,
                        tanah_prsh,
                        tanah_pmilik,
                        persen_prsh,
                        persen_pmilik,
                        total_harga_tanah,
                        total_dibayar,
                        kata_dibayar,
                        luas_tanah_h,
                        luas_tanah_m,
                        kata_ha,
                        lokasi_tanah,
                        harga_tanah,
                        kata_harga,
                        no_ba,
                        no_ba_pl,
                        juru_ukur,
                        desa,
                        kecamatan,
                        kabupaten,
                        provinsi,
                        status,
                        vegetasi,saksi_1,saksi_2,saksi_3,waris_1,waris_2,
                        waris_3,waris_4,waris_5, desa_1,desa_2,desa_3,no_mou,lokasi_1,vgts_1,l_vgts_1,h_vgts_1,t_vgts_1,lokasi_2,
                        vgts_2,l_vgts_2,h_vgts_2,t_vgts_2,lokasi_3,vgts_3,l_vgts_3,h_vgts_3,t_vgts_3,lokasi_4,vgts_4,l_vgts_4,
                        h_vgts_4,t_vgts_4,lokasi_5,vgts_5,l_vgts_5, h_vgts_5,t_vgts_5,id_kuasa,komposisi,flag,id_posting,no_jurnal)
                        SELECT kode_pt,
                        '".$hasil."',
                         no_ktp,
                         asal_tanah,
                         dari,
                         sbl_utara,
                         sbl_selatan,
                         sbl_timur,
                         sbl_barat,
                         '".$data['luas_tanah_id']."',
                        '".$data['luas_tanah_id']."',
                        '0',
                        '100',
                        '0',
                        total_harga_tanah,
                        total_dibayar,
                        kata_dibayar,
                        luas_tanah_h,
                        luas_tanah_m,
                        kata_ha,
                        lokasi_tanah,
                        harga_tanah,
                        kata_harga,no_ba,no_ba_pl,
                        juru_ukur,desa,kecamatan,kabupaten,provinsi,status,vegetasi,saksi_1,saksi_2,saksi_3,waris_1,waris_2,
                        waris_3,waris_4,waris_5, desa_1,desa_2,desa_3,no_mou,lokasi_1,vgts_1,l_vgts_1,h_vgts_1,t_vgts_1,lokasi_2,
                        vgts_2,l_vgts_2,h_vgts_2,t_vgts_2,lokasi_3,vgts_3,l_vgts_3,h_vgts_3,t_vgts_3,lokasi_4,vgts_4,l_vgts_4,
                        h_vgts_4,t_vgts_4,lokasi_5,vgts_5,l_vgts_5, h_vgts_5,t_vgts_5,id_kuasa,komposisi,'2','".$this->session->userdata['logged_in']['npk']."',no_jurnal
                        FROM landclearing.transaksi_check_list_heading
                        WHERE kode_pt='".$data['k_pt']."' and no_persil='".$data['persil_id']."'
        ");
       
        $ngecek = $this->db->query("select luas_tanah,tanah_prsh,tanah_pmilik from landclearing.transaksi_check_list_heading
                          where kode_pt='".$data['k_pt']."' and no_persil='".$data['persil_id']."'")->result();
               
        $plasma = $ngecek[0]->tanah_pmilik - $data['luas_tanah_id'];
        //$inti   = $ngecek[0]->tanah_prsh+$data['luas_tanah_id'];
        //$plasma2 =  $ngecek[0]->tanah_pmilik;
        $inti 	  = $ngecek[0]->tanah_prsh;
        $luas_tnh = $ngecek[0]->tanah_prsh+$plasma;
        $aa     = ($plasma/$luas_tnh)*100;
        $bb     = ($inti/$luas_tnh)*100;
        $persen_pemilik = round($aa);
        $persen_perusahaan = round($bb);
        #echo $persen_perusahaan;
        // echo "Luas tanah ".$luas_tnh;
        // echo "<br>";
        // echo "Tanah Perusahaan : ".$inti;
        // echo "<br>";
        // echo "Tanah pemilik ".$plasma."<br>";
        // echo "persen perusahaan ".$persen_perusahaan."<br>";
        // echo "Persen Pemilik ".$persen_pemilik;
        // die();
        $this->db->query("UPDATE landclearing.transaksi_check_list_heading
                          SET luas_tanah='".$luas_tnh."',
                          tanah_pmilik='".$plasma."',
                          persen_prsh='".$persen_perusahaan."',
        				  persen_pmilik='".$persen_pemilik."'
                          WHERE kode_pt='".$data['k_pt']."' and no_persil='".$data['persil_id']."'
        ");
       
        $this->db->query("INSERT into landclearing.transaksi_check_list(kode_pt,no_ktp,no_persil,kode_check_list,status,flag)
                          SELECT kode_pt,no_ktp,'".$hasil."',kode_check_list,'2','1'
                          FROM landclearing.transaksi_check_list
                          WHERE kode_pt='".$data['k_pt']."' and no_persil='".$data['persil_id']."'
        ");
        
        $this->db->query("INSERT into landclearing.check_list_heading(kode_pt,no_persil,no_ktp,no,status_jual,kode_lokasi,status_bayar,
                        flag,id_posting,no_jurnal,nama_file,nomer_berkas)
                        SELECT kode_pt,'".$hasil."',no_ktp,no,'3',kode_lokasi,'1','2','".$this->session->userdata['logged_in']['npk']."',
                        no_jurnal,nama_file,nomer_berkas
                        FROM landclearing.check_list_heading
                        WHERE kode_pt='".$data['k_pt']."' and no_persil='".$data['persil_id']."'
        ");
        $this->db->trans_complete();
        
		if ($this->db->trans_status() === FALSE) {
		  return false;
		}else{
		  return true;
		} 
    }

  public function model_list_dpl($data){
  	$this->db->trans_start();

  		$query =$this->db->query("SELECT noreg,to_char(tgl,'DD/MM/YYYY')as tgls FROM landclearing.dana_pembebasan_heading WHERE kode_pt='".$data['kode_pt']."'
  								");

  	$this->db->trans_complete();
  	return $query->result();
  }

  public function model_last_dpl($param){
      $this->db->trans_start();
      $query = $this->db->query("SELECT (CASE WHEN (trim(substring(noreg from 5 for 3)) IS NULL OR trim(substring(noreg from 5 for 3)) = ' ') 
                                THEN '0' ELSE trim(substring(noreg from 5 for 3)) END) AS no_akhir
                                FROM landclearing.dana_pembebasan_heading
                                WHERE trim(substring(noreg from 9 for 5)) = '".$param['kode_pt']."'
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(noreg from 18 for 4)) IS NULL OR trim(substring(noreg from 18 for 4)) = '') 
                                  THEN '0' ELSE trim(substring(noreg from 18 for 4)) 
                                  END) ,'0') as integer) = date_part('year', now())
                              
                                AND id_posting = '".$this->session->userdata['logged_in']['npk']."'
                                group by noreg 
                                order by noreg desc LIMIT 1");
      $this->db->trans_complete();
      return $query->result();
  }
  public function model_last_droppersil($param){
      $this->db->trans_start();
      $query = $this->db->query("SELECT (CASE WHEN (trim(substring(noreg from 5 for 3)) IS NULL OR trim(substring(noreg from 5 for 3)) = ' ') 
                                THEN '0' ELSE trim(substring(noreg from 5 for 3)) END) AS no_akhir
                                FROM landclearing.dropping_persil_heading
                                WHERE trim(substring(noreg from 9 for 5)) = '".$param['kode_pt']."'
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(noreg from 18 for 4)) IS NULL OR trim(substring(noreg from 18 for 4)) = '') 
                                  THEN '0' ELSE trim(substring(noreg from 18 for 4)) 
                                  END) ,'0') as integer) = date_part('year', now())
                              
                                AND id_posting = '".$this->session->userdata['logged_in']['npk']."'
                                group by noreg 
                                order by noreg desc LIMIT 1");
      $this->db->trans_complete();
      return $query->result();
  }
 	public function fetch_list_ppl_droping($param) {
    
    $where = "";    
    $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
    if (isset($param['kode_pt']) != "") {

      $where .= " and a.kode_pt = '".$param['kode_pt']."'";
    }

     if (isset($param['tgl_posting']) != "") {

      $where .= " and a.tgl_posting_dropping is null";
    }

    if (isset($param['is_approved']) != "") {

      $where .= " and a.is_approved ='t'";
    }
  
    if ($this->session->userdata['session_hak']['is_admin'] != 't') {

      $where .= " and a.kode_pt in (".$arrayTxt.")";
    }      
    $query = $this->db->query("select a.kode_pt,
                                     a.noreg,                                    
                                     to_char(a.tgl,'DD/MM/YYYY') as tgl                                                                  
                              from landclearing.dana_persetujuan_heading a  where 1=1                        
                              ".$where."
                              ORDER BY a.kode_pt");

      if ($query->num_rows() > 0) {
        return $query->result() ;
      }else{
        return false;
      }   
  }
public function model_last_ppl($param){
      $this->db->trans_start();
      $query = $this->db->query("SELECT (CASE WHEN (trim(substring(noreg from 5 for 3)) IS NULL OR trim(substring(noreg from 5 for 3)) = ' ') 
                                THEN '0' ELSE trim(substring(noreg from 5 for 3)) END) AS no_akhir
                                FROM landclearing.dana_persetujuan_heading
                                WHERE trim(substring(noreg from 9 for 5)) = '".$param['kode_pt']."'
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(noreg from 18 for 4)) IS NULL OR trim(substring(noreg from 18 for 4)) = '') 
                                  THEN '0' ELSE trim(substring(noreg from 18 for 4)) 
                                  END) ,'0') as integer) = date_part('year', now())
      
                                AND id_posting = '".$this->session->userdata['logged_in']['npk']."'
                                group by noreg 
                                order by noreg desc LIMIT 1");
      $this->db->trans_complete();
      return $query->result();
}

public function model_dpl_persil($data){
	$this->db->trans_start();
	$query = $this->db->query("SELECT
								landclearing.transaksi_check_list_heading.no_persil,
								landclearing.transaksi_check_list_heading.no_ktp,
								landclearing.transaksi_check_list_heading.tanah_prsh,
								coalesce(landclearing.transaksi_check_list_heading.l_vgts_5,0) as l_vgts_5,
								landclearing.transaksi_check_list_heading.tanah_pmilik,
								landclearing.transaksi_check_list_heading.total_dibayar,
								coalesce(landclearing.transaksi_check_list_heading.t_vgts_5,0) as t_vgts_5,
								landclearing.transaksi_check_list_heading.t_vgts_4,
								landclearing.master_biodata.nama
								FROM
								landclearing.transaksi_check_list_heading
								INNER JOIN landclearing.master_biodata ON landclearing.transaksi_check_list_heading.no_ktp = landclearing.master_biodata.no_ktp
								LEFT JOIN landclearing.check_list_heading ON landclearing.transaksi_check_list_heading.no_persil = landclearing.check_list_heading.no_persil
								WHERE
								landclearing.check_list_heading.kode_pt = '".$data['kode_pt']."' and landclearing.check_list_heading.status_bayar='1' and landclearing.check_list_heading.status_droping='f'
								");
	$this->db->trans_complete();
	return $query->result();
}
public function model_list_persil($data){
	$this->db->trans_start();
	$query = $this->db->query("SELECT
								no_persil,
								nama,
								approve,
								ket_gagal_appr,
								coalesce(lp_inti,0) as lp_inti,
								coalesce(lp_tdk_layak,0) as lp_tdk_layak,
								coalesce(lp_plasma,0) as lp_plasma,
								coalesce(lp_total,0) as lp_total,
								coalesce(bg_inti,0) as bg_inti,
								coalesce(bg_tdk_layak,0) as bg_tdk_layak,
								coalesce(bg_admin,0) as bg_admin,
								coalesce(bg_total,0) as bg_total,
								coalesce(COST,0) as COST,
								CASE
							WHEN plafon = '1' THEN
								'YA'
							ELSE
								'TIDAK'
							END AS plafon,
							 ket
							FROM
								landclearing.dana_persetujuan_detail
							WHERE
								noreg = '".$data['no_ppl']."'
							AND kode_pt = '".$data['kode_pt']."'
							AND cancel_dropping = 'f'");
	$this->db->trans_complete();
	return $query->result();
}
public function model_dpl_proses($data){
	$this->db->trans_start();

	$query1 = $this->db->query("DELETE from landclearing.dana_pembebasan_heading where kode_pt='".$data['k_pt']."' and noreg='".$data['noreg']."'");

	$query3 = $this->db->query("INSERT into landclearing.dana_pembebasan_heading
								VALUES(?,?,?,?,?,?,?,?,?,?,?,?)",
								array($data['k_pt'],
									$data['noreg'],
									$data['tgl'],
									$data['kode_npk1'],
									$data['kode_npk2'],
									$data['kode_npk3'],
									$data['kode_npk4'],
									$data['kode_npk5'],
									'2',
									$this->session->userdata['logged_in']['npk'],
									null,
									'now()'
								));
		
		$tot_lp =0;
		$tot_grl=0;
		
	    for($i = 0; $i<count($data['no_persil']); $i++){

      		$intiX = $this->tool_model->getAmount($data['intiX'][$i]);
			$adm = $this->tool_model->getAmount($data['adm'][$i]);
			$totalB = $this->tool_model->getAmount($data['totalB'][$i]);
			$cost = $this->tool_model->getAmount($data['cost'][$i]);

			$inti = floatval($data['inti'][$i]);
			//$intiX = floatval($data['intiX'][$i]);
			//$adm = floatval($data['adm'][$i]);
			//$totalB = floatval($data['totalB'][$i]);
			//$cost = floatval($data['cost'][$i]);

			$tot_lp  +=$data['totalA'][$i];
			$tot_grl +=$totalB;

		$query2 = $this->db->query("DELETE FROM landclearing.dana_pembebasan_detail where no_persil='".$data['persil_hiden'][$i]."' and noreg='".$data['noreg']."'");
        $query4 = $this->db->query("INSERT INTO landclearing.dana_pembebasan_detail
                                    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                                    array($data['no_persil'][$i],
                                    	$data['ktp_hiden'][$i],
                                    	$inti,
										$data['tdk_layak'][$i],
										$data['plasma'][$i],
										$data['totalA'][$i],
										$intiX,
										$data['tdk_layakX'][$i],
										$adm,
										$totalB,
										$cost,
										$data['plafon'][$i],
										$data['ket'][$i],
										'2',
										$data['k_pt'],
										$this->session->userdata['logged_in']['npk'],
										$data['noreg'],
										'now()',
										$data['namax'][$i]));

        $this->db->query("update landclearing.check_list_heading set status_droping='t' where no_persil='".$data['no_persil'][$i]."' and kode_pt='".$data['k_pt']."'" );
        $container = $data['noreg'][$i];
        $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
        'insert : trans permohonan dana | '.
        'data : '.$container;
        $this->master->log($string);

      //}
    }

    $sql = $this->db->query("UPDATE landclearing.dana_pembebasan_heading set tot_lp='".$tot_lp."', tot_grl='".$tot_grl."' 
    		WHERE kode_pt='".$data['k_pt']."' and noreg='".$data['noreg']."'");

    //insert authorisasi
    $data['site'] = $data['k_pt'];
    $data['modul'] = 'Dana Pembebasan Lahan';
    $data['no_transaksi']  =$data['noreg'];
    $data['url_doc'] = 'landclear/cetak_dpl/'.$data['site'].'/'.str_replace('/','_',$data['noreg']);
    $data['table'] = 'landclearing.dana_pembebasan_heading';
    $data['field'] = 'noreg';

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
      if(trim($data['kode_npk4']) !=''){

        $data['no_npk']=$data['kode_npk4'];
        $data['tingkat']=$tingkat++;
        $this->tool_model->add_approval($data);
      }
      if(trim($data['kode_npk5']) !=''){

        $data['no_npk']=$data['kode_npk5'];
        $data['tingkat']=$tingkat++;
        $data['send'] = 'true';
        $this->tool_model->add_approval($data);
      }
	$this->db->trans_complete();
	 if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
}



public function model_ppl_proses($data){
	$this->db->trans_start();
	$tot_biaya_setuju = 0;
	$tot_biaya_tdk_setuju = 0;
	$query0 = $this->db->query("Update landclearing.dana_pembebasan_heading set tgl_posting='now()' where noreg='".$data['reg_permohonan']."'");
	$query2 = $this->db->query("DELETE FROM landclearing.dana_persetujuan_detail where noreg='".$data['noreg']."'");
	for($i = 0; $i<count($data['no_persil']); $i++){

      		$bg_inti = $this->tool_model->getAmount($data['bg_inti'][$i]);
			$bg_admin = $this->tool_model->getAmount($data['bg_admin'][$i]);
			$bg_total = $this->tool_model->getAmount($data['bg_total'][$i]);
			$cost = $this->tool_model->getAmount($data['cost'][$i]);
			if($data['plafon'][$i] === 'Ya'){
				$plafon = '1';
			}else if($data['plafon'][$i] === 'Tidak'){
				$plafon = '2';
			}else{
				$plafon = $data['plafon'][$i];
			}

			if($data['approve'][$i] == 1){
				$tot_biaya_setuju += $bg_total;
			}else{
				$tot_biaya_tdk_setuju += $bg_total;
				$this->db->query("update landclearing.check_list_heading set status_droping='f' where no_persil='".$data['no_persil'][$i]."' and kode_pt='".$data['k_pt']."'" );
			}

			$inti = floatval($data['pl_inti'][$i]);
			//$intiX = floatval($data['intiX'][$i]);
			//$adm = floatval($data['adm'][$i]);
			//$totalB = floatval($data['totalB'][$i]);
			//$cost = floatval($data['cost'][$i]);


		
        $query4 = $this->db->query("INSERT INTO landclearing.dana_persetujuan_detail
                                    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                                    array($data['no_persil'][$i],
                                    	$data['ktp_hidden'][$i],                                    	
                                    	$inti,
										$data['pl_tdk_layak'][$i],
										$data['pl_plasma'][$i],
										$data['pl_total'][$i],
										$bg_inti,
										$data['bg_tdk_layak'][$i],
										$bg_admin,
										$bg_total,
										$cost,
										$plafon,
										$data['ket'][$i],
										'2',
										$data['k_pt'],
										$this->session->userdata['logged_in']['npk'],
										$data['noreg'],
										'now()',
										$data['nama'][$i],										
                                    	$data['keterangan'][$i],
										$data['approve'][$i]));
        $container = $data['noreg'][$i];
        $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
        'insert : trans persetujuan dana | '.
        'data : '.$container;
        $this->master->log($string);

      //}
    }

    $query1 = $this->db->query("DELETE from landclearing.dana_persetujuan_heading where kode_pt='".$data['k_pt']."' and noreg='".$data['noreg']."'");
	$query3 = $this->db->query("INSERT into landclearing.dana_persetujuan_heading
								VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
								array($data['k_pt'],
									$data['noreg'],									
									$data['tgl'],
									$data['kode_npk1'],
									$data['kode_npk2'],
									$data['kode_npk3'],
									$data['kode_npk4'],
									$data['kode_npk5'],
									'2',
									$this->session->userdata['logged_in']['npk'],
									null,
									'now()',
									null,
									$data['reg_permohonan'],$tot_biaya_setuju,$tot_biaya_tdk_setuju));
	// update  approval
       $this->db->query("update approval set tgl_posting =now() where no_transaksi='".$data['reg_permohonan']."' ");
    //insert authorisasi
    $data['site'] = $data['k_pt'];
    $data['modul'] = 'Dana Persetujuan Lahan';
    $data['no_transaksi']  =$data['noreg'];
    $data['url_doc'] = 'landclear/cetak_ppl/'.$data['k_pt'].'/'.str_replace('/','_',$data['noreg']);;
    $data['table'] = 'landclearing.dana_persetujuan_heading';
    $data['field'] = 'noreg';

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
      if(trim($data['kode_npk4']) !=''){

        $data['no_npk']=$data['kode_npk4'];
        $data['tingkat']=$tingkat++;
        $this->tool_model->add_approval($data);
      }
      if(trim($data['kode_npk5']) !=''){
        $data['no_npk']=$data['kode_npk5'];
        $data['tingkat']=$tingkat++;
        $data['send'] = 'true';
        $this->tool_model->add_approval($data);
      }
	$this->db->trans_complete();
	 if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
}










public function model_delete_ppl($data){
	$this->db->trans_start();
	$query1 = $this->db->query("delete from landclearing.dana_persetujuan_heading where noreg='".$data['noreg']."'");
	$query2 = $this->db->query("delete from landclearing.dana_persetujuan_detail where noreg='".$data['noreg']."'");
	$query3 = $this->db->query("update landclearing.dana_pembebasan_heading set tgl_posting=null where noreg='".$data['reg_permohonan']."'");
	$this->db->query("update approval set tgl_posting = null where no_transaksi='".$data['reg_permohonan']."' ");
	$this->db->query("delete from approval where no_transaksi='".$data['noreg']."'");
	$this->db->trans_complete();

	$container = $data['noreg'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'hapus : detail ppl '.$data['noreg'].' | '.
    'data : '.$container;
    $this->master->log($string);
    $this->db->trans_complete();

	if($this->db->trans_status() === FALSE){
		return false;
	}else{
		return true;
	}
}



public function model_hapus_dpl($data){
	 $this->db->trans_start();

    for($i = 0; $i<count($data['persil_hiden']) ; $i++){
      $query1 = $this->db->query("DELETE FROM landclearing.dana_pembebasan_detail
                                  WHERE kode_pt = ?
                                  AND  noreg = ?
                                  AND no_persil = ?",
                                  array($data['k_pt'],
                                  $data['noreg'],
                                  $data['no_persil'][$i]));

      $this->db->query("update landclearing.check_list_heading set status_droping='f' where no_persil='".$data['no_persil'][$i]."' and kode_pt='".$data['k_pt']."'" );

      $container = $data['persil_hiden'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'hapus : detail dpl '.$data['noreg'].' | '.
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
public function model_delete_dpl($data){
	$this->db->trans_start();
   $sql = $this->db->query("SELECT no_persil
                                FROM Landclearing.dana_pembebasan_detail
                                WHERE kode_pt = ?
                                AND noreg = ?",
                                array($data['k_pt'],
                                $data['noreg']));

    foreach ($sql->result() as $row) {
      $this->db->query("update landclearing.check_list_heading set status_droping='f' where no_persil='".$row->no_persil."' and kode_pt='".$data['k_pt']."'" );      
    }
      $query1 = $this->db->query("DELETE FROM landclearing.dana_pembebasan_detail
                                  WHERE kode_pt = '".$data['k_pt']."'
                                  AND  noreg = '".$data['noreg']."'
                                  ");

      $query2 = $this->db->query("DELETE FROM landclearing.dana_pembebasan_heading
                                  WHERE kode_pt = ?
                                  AND  noreg = ?",
                                  array($data['k_pt'],
                                  $data['noreg']));

      $container = $data['noreg'];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'hapus : detail dpl '.$data['noreg'].' | '.
      'data : '.$container;
      $this->master->log($string);
      $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
}

public function model_update_dpl($data){
	    $this->db->trans_start();
    $query1 = $this->db->query("UPDATE landclearing.dana_pembebasan_heading
                                SET flag = '1'
                                WHERE kode_pt = '".$data['k_pt']."'
                                AND noreg = '".$data['noreg']."'
                                ");

    $query2 = $this->db->query("UPDATE landclearing.dana_pembebasan_detail
                                SET flag = '1'
                                WHERE kode_pt = '".$data['k_pt']."'
                                AND noreg = '".$data['noreg']."' 
                                ");
    //delete approval
    $this->tool_model->delete_approval($data['noreg']);
    //end delete approval
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'open key : trans dpl | '.
    'data : '.$data['noreg'];
    
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
}

public function model_update_ppl($data){
	$this->db->trans_start();
    $sql = $this->db->query("SELECT no_persil
                                FROM Landclearing.dana_persetujuan_detail
                                WHERE kode_pt = ?
                                AND noreg = ?",
                                array($data['k_pt'],
                                $data['noreg']));

    foreach ($sql->result() as $row) {
      $this->db->query("update landclearing.check_list_heading set status_droping='t' where no_persil='".$row->no_persil."' and kode_pt='".$data['k_pt']."'" );      
    }
    $query1 = $this->db->query("UPDATE landclearing.dana_persetujuan_heading
                                SET flag = '1'
                                WHERE noreg = '".$data['noreg']."'
                                ");

    $query2 = $this->db->query("UPDATE landclearing.dana_persetujuan_detail
                                SET flag = '1'
                                WHERE noreg = '".$data['noreg']."' 
                                ");
    //delete approval
    $this->tool_model->delete_approval($data['noreg']);
    //end delete approval
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'open key : trans dpl | '.
    'data : '.$data['noreg'];
    
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
}

public function get_dpl_heading($data){
	$data['noreg'] = str_replace('_','/',$data['noreg']);
	$query = $this->db->query("SELECT a.*,
								a1.nama as npk1,
								a2.nama as npk2,
								a3.nama as npk3,
								a4.nama as npk4,
								a5.nama as npk5
								From landclearing.dana_pembebasan_heading a
								LEFT JOIN payroll.master_biodata a1 on a.kode_npk1 = a1.no_npk
								LEFT JOIN payroll.master_biodata a2 on a.kode_npk2 = a2.no_npk
								LEFT JOIN payroll.master_biodata a3 on a.kode_npk3 = a3.no_npk
								LEFT JOIN payroll.master_biodata a4 on a.kode_npk4 = a4.no_npk
								LEFT JOIN payroll.master_biodata a5 on a.kode_npk5 = a5.no_npk
								where a.kode_pt = '".$data['kode_pt']."' and a.noreg ='".$data['noreg']."'
							");
	return $query->result();
}
public function get_dropping_heading($data){
	$data['noreg'] = str_replace('_','/',$data['noreg']);
	$query = $this->db->query("SELECT a.*,
								a1.nama as npk1,
								a2.nama as npk2,
								a3.nama as npk3,
								a4.nama as npk4,
								a5.nama as npk5
								From landclearing.dropping_persil_heading a
								LEFT JOIN payroll.master_biodata a1 on a.kode_npk1 = a1.no_npk
								LEFT JOIN payroll.master_biodata a2 on a.kode_npk2 = a2.no_npk
								LEFT JOIN payroll.master_biodata a3 on a.kode_npk3 = a3.no_npk
								LEFT JOIN payroll.master_biodata a4 on a.kode_npk4 = a4.no_npk
								LEFT JOIN payroll.master_biodata a5 on a.kode_npk5 = a5.no_npk
								where a.noreg ='".$data['noreg']."' order by a.tgl desc
							");
	return $query->result();
}

public function get_ppl_heading($data){
	$data['noreg'] = str_replace('_','/',$data['noreg']);
	$query = $this->db->query("SELECT a.*,
								a1.nama as npk1,
								a2.nama as npk2,
								a3.nama as npk3,
								a4.nama as npk4,
								a5.nama as npk5,
								to_char(a6.tgl,'DD/MM/YYYY') as tgl_permohonan
								From landclearing.dana_persetujuan_heading a
								LEFT JOIN payroll.master_biodata a1 on a.kode_npk1 = a1.no_npk
								LEFT JOIN payroll.master_biodata a2 on a.kode_npk2 = a2.no_npk
								LEFT JOIN payroll.master_biodata a3 on a.kode_npk3 = a3.no_npk
								LEFT JOIN payroll.master_biodata a4 on a.kode_npk4 = a4.no_npk
								LEFT JOIN payroll.master_biodata a5 on a.kode_npk5 = a5.no_npk
								LEFT JOIN landclearing.dana_pembebasan_heading a6 on a.reg_permohonan=a6.noreg
								where a.noreg ='".$data['noreg']."' order by a.tgl desc
							");
	return $query->result();
}

public function get_dpl_detail($data){
	$data['noreg'] = str_replace('_','/',$data['noreg']);
	$query = $this->db->query("SELECT * FROM landclearing.dana_pembebasan_detail
								where kode_pt ='".$data['kode_pt']."' and noreg ='".$data['noreg']."'
							");
	return $query->result();
}

public function get_ppl_detail($data){
	$data['noreg'] = str_replace('_','/',$data['noreg']);
	$query = $this->db->query("SELECT * FROM landclearing.dana_persetujuan_detail
								where noreg ='".$data['noreg']."'
							");
	return $query->result();
}
public function get_dropping_detail($data){
	$data['noreg'] = str_replace('_','/',$data['noreg']);
	$query = $this->db->query("SELECT * FROM landclearing.dropping_persil_detail
								where kode_pt ='".$data['kode_pt']."' and noreg ='".$data['noreg']."'
							");
	return $query->result();
}
	public function model_batas_list($param){
		$query = $this->db->query("SELECT ".$param['batas']."
								FROM landclearing.transaksi_check_list_heading
								WHERE kode_pt = '".$param['k_pt']."'
								AND no_ktp = '".$param['ktp']."'
								GROUP BY ".$param['batas']."");
		return $query->result() ;
	}

	public function model_pejabat_list($param){
		$where = "";
		if ($param['kode_pt'] != '') {
			$where .= " AND a.kode_pt = '".$param['kode_pt']."'";
		}

		if ($param['desa']) {
			# code...
		}

		$query = $this->db->query("SELECT a.komposisi,
							a.NAMA_CAMAT,
							a.NAMA_KEPDES,
							a.NAMA_SEKDES,
							a.NAMA_BPD
							FROM landclearing.master_pejabat a
							WHERE 1=1 
							AND a.lokasi = '".$param['desa']."'");
		return $query->result() ;
	}

	public function model_pembebasan_detail($param){
		$query = $this->db->query("SELECT a.kode_check_list,b.keterangan_check_list,a.flag,a.status,a.k_lock
								FROM landclearing.transaksi_check_list a
								INNER JOIN landclearing.master_check_list b ON a.kode_pt = b.kode_pt AND a.kode_check_list = b.kode_check_list
								WHERE a.kode_pt = '".$param['k_pt']."'
								AND a.no_ktp = '".$param['ktp']."'
								AND a.no_persil = '".$param['k_persil']."'
								ORDER BY a.kode_check_list");
		return $query->result() ;
	}

	public function model_check_list_heading($param){
		$query = $this->db->query("SELECT *
								FROM landclearing.check_list_heading
								WHERE kode_pt = '".$param['k_pt']."'
					
								AND no_persil = '".$param['k_persil']."'");
		return $query->result() ;
	}

	public function model_check_list_foto($param){
		$query = $this->db->query("SELECT *
								FROM landclearing.persil_foto
								WHERE kode_pt = '".$param['k_pt']."'
		
								AND no_persil = '".$param['k_persil']."'");
		return $query->result() ;
	}

	public function model_trans_check_list_heading($param){
		$query = $this->db->query("SELECT *
								FROM landclearing.transaksi_check_list_heading
								WHERE kode_pt = '".$param['k_pt']."'
								AND no_persil = '".$param['k_persil']."'");
		return $query->result() ;
	}

	public function model_trans_check_list($param){
		$query = $this->db->query("SELECT a.*,
								b.keterangan_check_list
								FROM landclearing.transaksi_check_list a
								INNER JOIN landclearing.master_check_list b ON a.kode_pt = b.kode_pt AND a.kode_check_list = b.kode_check_list
								WHERE a.kode_pt = '".$param['k_pt']."'
								AND a.no_persil = '".$param['k_persil']."'
								ORDER BY kode_check_list");
		return $query->result() ;
	}


	public function model_proses_modal_pembebasan($param){
		$this->db->trans_start();
		if($param['o_bayar'] == '2'){
			$this->db->query("update landclearing.transaksi_check_list_heading
				              set no_ba='".$param['k_bavl']."' ,no_ba_pl='".$param['k_bapl']."', no_mou='".$param['k_mou']."',
				              tgl_ba='".$param['t_bavl']."' ,tgl_ba_pl='".$param['t_bapl']."', tgl_mou='".$param['t_mou']."',
				              saksi_1='".$param['k_saksi1']."' ,saksi_2='".$param['k_saksi2']."', saksi_3='".$param['k_saksi3']."'
				              where no_persil='".$param['k_persil']."' and kode_pt='".$param['k_pt']."'");
			$container = $param['k_persil'];
			$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
			'insert : update no surat dan saksi trans pembebasan lahan | '.
			'data : '.$container;
			$this->master->log($string);
		}else{

			$query1 = $this->db->query("DELETE FROM landclearing.transaksi_check_list_heading 
		                                WHERE kode_pt = ? 
		                                AND no_ktp = ?
		                                AND no_persil = ?",
		                                array($param['k_pt'],
		                                $param['ktp'],
		                                $param['k_persil']));

			$query2 = $this->db->query("DELETE FROM landclearing.check_list_heading 
		                                WHERE kode_pt = ? 
		                                AND no_ktp = ?
		                                AND no_persil = ?",
		                                array($param['k_pt'],
		                                $param['ktp'],
		                                $param['k_persil']));

			$query3 = $this->db->query("INSERT INTO landclearing.check_list_heading 
		                                  VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
		                                  array($param['k_pt'],
		                                  $param['k_persil'],
		                                  $param['ktp'],
		                                  '0',
		                                  $param['t_pernyataan'],
		                                  $param['o_jual'],
		                                  $param['k_lokasi'],
		                                  $param['o_bayar'],
		                                  '1',
		                                  'now()',
		                                  $this->session->userdata['logged_in']['npk'],
		                                  '-',
		                                  'now()',
		                                  '-',
		                                  'now()',
		                                  $param['nomer_brankas']));

			$query4 = $this->db->query("INSERT INTO landclearing.transaksi_check_list_heading 
		                                  VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
		                                  array($param['k_pt'],
		                                  $param['k_persil'],
		                                  $param['ktp'],
		                                  '0',
		                                  $param['o_asal'],
		                                  $param['t_tahun'],
		                                  $param['n_dari'],
		                                  $param['n_batas1'],
		                                  $param['n_batas2'],
		                                  $param['n_batas3'],
		                                  $param['n_batas4'],
		                                  floatval($param['n_luas1'])+floatval($param['n_luas2'])+floatval($param['n_luas3']),
		                                  $param['ha_inti'],
		                                  $param['ha_plasma'],
		                                  $param['p_inti'],
		                                  $param['p_plasma'],
		                                  $param['t_nilai_tanah'],
		                                  $param['t_inti'],
		                                  $param['n_terbilang'],
		                                  '0',
		                                  '0',
		                                  '-',
		                                  $param['n_lokasif'],
		                                  floatval($param['n_harga1'])+floatval($param['n_harga2'])+floatval($param['n_harga3']),
		                                  '-',
		                                  $param['t_ukur'],
		                                  $param['k_bavl'],
		                                  $param['t_bavl'],
		                                  $param['k_bapl'],
		                                  $param['k_ukur'],
		                                  $param['t_bapl'],
		                                  $param['n_desa'],
		                                  $param['n_kac'],
		                                  $param['n_kab'],
		                                  $param['n_prov'],
		                                  $param['n_stat'],
		                                  $param['n_vegetasi'],
		                                  $param['k_saksi1'],
		                                  $param['k_saksi2'],
		                                  $param['k_saksi3'],
		                                  $param['k_waris1'],
		                                  $param['k_waris2'],
		                                  $param['k_waris3'],
		                                  $param['k_waris4'],
		                                  $param['k_waris5'],
		                                  $param['k_id1'],
		                                  $param['k_id2'],
		                                  $param['k_id3'],
		                                  $param['k_mou'],
		                                  $param['t_mou'],
		                                  $param['t_spphpt'],
		                                  $param['t_sppaw'],
		                                  $param['t_bap'],
		                                  $param['k_lok1'],
		                                  $param['k_veg1'],
		                                  $param['n_luas1'],
		                                  $param['n_harga1'],
		                                  $param['t_total1'],
		                                  $param['k_lok2'],
		                                  $param['k_veg2'],
		                                  $param['n_luas2'],
		                                  $param['n_harga2'],
		                                  $param['t_total2'],
		                                  $param['k_lok3'],
		                                  $param['k_veg3'],
		                                  $param['n_luas3'],
		                                  $param['n_harga3'],
		                                  $param['t_total3'],
		                                  $param['k_lok4'],
		                                  $param['k_veg4'],
		                                  $param['n_luas4'],
		                                  $param['n_harga4'],
		                                  $param['t_total4'],
		                                  $param['k_lok5'],
		                                  $param['k_veg5'],
		                                  $param['n_luas5'],
		                                  $param['n_harga5'],
		                                  $param['t_total5'],
		                                  $param['k_kuasa1'],
		                                  $param['t_kuasa'],
		                                  $param['k_pejabat'],
		                                  '2',
		                                  'now()',
		                                  $this->session->userdata['logged_in']['npk'],
		                                  '-',
		                                  'now()',
		                                  'now()'));
			

			// cek apakah sudah di mohonkan
			$r= $this->db->query("select no_persil from landclearing.dana_pembebasan_detail where kode_pt='".$param['k_pt']."' and no_persil='".$param['k_persil']."'");
			if($r->num_rows() >0){
				$this->db->query("update landclearing.check_list_heading set status_droping='t' where  kode_pt='".$param['k_pt']."' and no_persil='".$param['k_persil']."'");
				// cek apakah sudah ada di persetujuan dan approved
				$q = $this->db->query("select no_persil from landclearing.dana_persetujuan_detail where kode_pt='".$param['k_pt']."' and no_persil='".$param['k_persil']."' and approve='2' ");
				if($q->num_rows() >0){
					$this->db->query("update landclearing.check_list_heading set status_droping='f' where  kode_pt='".$param['k_pt']."' and no_persil='".$param['k_persil']."'");
				}				
			}

		  	$container = $param['k_persil'];
			$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
			'insert : trans pembebasan lahan heading | '.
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

	public function model_update_modal_pembebasan($param){
		$this->db->trans_start();

		$query1 = $this->db->query("UPDATE landclearing.transaksi_check_list_heading 
									SET flag = '1'
	                                WHERE kode_pt = ? 
	                                AND no_ktp = ?
	                                AND no_persil = ?",
	                                array($param['k_pt'],
	                                $param['ktp'],
	                                $param['k_persil']));

		$query2 = $this->db->query("UPDATE landclearing.check_list_heading 
									SET flag = '1'
	                                WHERE kode_pt = ? 
	                                AND no_ktp = ?
	                                AND no_persil = ?",
	                                array($param['k_pt'],
	                                $param['ktp'],
	                                $param['k_persil']));

	  	$container = $param['k_persil'];
		$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
		'update : trans pembebasan lahan heading | '.
		'data : '.$container;
		$this->master->log($string);

		$this->db->trans_complete();
		if ($this->db->trans_status() === FALSE) {
		  return false;
		}else{
		  return true;
		} 
	}

	public function model_delete_modal_pembebasan($param){
		$this->db->trans_start();

		$query1 = $this->db->query("DELETE FROM landclearing.transaksi_check_list_heading 
	                                WHERE kode_pt = ? 
	                                AND no_ktp = ?
	                                AND no_persil = ?",
	                                array($param['k_pt'],
	                                $param['ktp'],
	                                $param['k_persil']));

		$query2 = $this->db->query("DELETE FROM landclearing.check_list_heading 
	                                WHERE kode_pt = ? 
	                                AND no_ktp = ?
	                                AND no_persil = ?",
	                                array($param['k_pt'],
	                                $param['ktp'],
	                                $param['k_persil']));

	  	$container = $param['k_persil'];
		$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
		'delete : trans pembebasan lahan heading | '.
		'data : '.$container;
		$this->master->log($string);

		$this->db->trans_complete();
		if ($this->db->trans_status() === FALSE) {
		  return false;
		}else{
		  return true;
		} 
	}

	public function model_proses_pembebasan($param){
		$this->db->trans_start();
		if($param['o_bayar'] == '2'){
			$this->db->query("update landclearing.transaksi_check_list_heading
				              set no_ba='".$param['k_bavl']."' ,no_ba_pl='".$param['k_bapl']."', no_mou='".$param['k_mou']."',
				              tgl_ba='".$param['t_bavl']."' ,tgl_ba_pl='".$param['t_bapl']."', tgl_mou='".$param['t_mou']."',
				              saksi_1='".$param['k_saksi1']."' ,saksi_2='".$param['k_saksi2']."', saksi_3='".$param['k_saksi3']."'
				              where no_persil='".$param['k_persil']."' and kode_pt='".$param['k_pt']."'");
				$container = $param['k_persil'];
				$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
				'insert : update no surat dan saksi trans pembebasan lahan | '.
				'data : '.$container;
				$this->master->log($string);
		}else{

			$query1 = $this->db->query("DELETE FROM landclearing.transaksi_check_list_heading 
		                                WHERE kode_pt = ? 
		                     
		                                AND no_persil = ?",
		                                array($param['k_pt'],
		                         
		                                $param['k_persil']));

			$query2 = $this->db->query("DELETE FROM landclearing.check_list_heading 
		                                WHERE kode_pt = ? 
		                       
		                                AND no_persil = ?",
		                                array($param['k_pt'],
		                     
		                                $param['k_persil']));

			$query3 = $this->db->query("DELETE FROM landclearing.transaksi_check_list 
		                                WHERE kode_pt = ? 
		                                AND no_persil = ?",
		                                array($param['k_pt'],
		                                $param['k_persil']));

			$query3a = $this->db->query("DELETE FROM landclearing.persil_foto 
		                                WHERE kode_pt = ? 
		                                AND no_persil = ?",
		                                array($param['k_pt'],
		                                $param['k_persil']));

			$query4 = $this->db->query("INSERT INTO landclearing.check_list_heading 
		                                  VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
		                                  array($param['k_pt'],
		                                  $param['k_persil'],
		                                  $param['ktp'],
		                                  '0',
		                                  $param['t_pernyataan'],
		                                  $param['o_jual'],
		                                  $param['k_lokasi'],
		                                  $param['o_bayar'],
		                                  '2',
		                                  'now()',
		                                  $this->session->userdata['logged_in']['npk'],
		                                  '-',
		                                  'now()',
		                                  '-',
		                                  'now()',
		                                  $param['nomer_brankas']));

			$query4a = $this->db->query("INSERT INTO landclearing.persil_foto 
		                                  VALUES (?,?,?,?,?,?,?,?,?)",
		                                  array($param['k_pt'],
		                                  $param['ktp'],
		                                  $param['k_persil'],
		                                  $param['imageBio1'],
		                                  $param['imageBio2'],
		                                  $param['imageBio3'],
		                                  $param['imageBio4'],
		                                  $param['imageBio5'],
		                                  '2'));

			$query5 = $this->db->query("INSERT INTO landclearing.transaksi_check_list_heading 
		                                  VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
		                                  array($param['k_pt'],
		                                  $param['k_persil'],
		                                  $param['ktp'],
		                                  '0',
		                                  $param['o_asal'],
		                                  $param['t_tahun'],
		                                  $param['n_dari'],
		                                  $param['n_batas1'],
		                                  $param['n_batas2'],
		                                  $param['n_batas3'],
		                                  $param['n_batas4'],
		                                  floatval($param['n_luas1'])+floatval($param['n_luas2'])+floatval($param['n_luas3']),
		                                  $param['ha_inti'],
		                                  $param['ha_plasma'],
		                                  $param['p_inti'],
		                                  $param['p_plasma'],
		                                  $param['t_nilai_tanah'],
		                                  $param['t_inti'],
		                                  $param['n_terbilang'],
		                                  '0',
		                                  '0',
		                                  '-',
		                                  $param['n_lokasif'],
		                                  floatval($param['n_harga1'])+floatval($param['n_harga2'])+floatval($param['n_harga3']),
		                                  '-',
		                                  $param['t_ukur'],
		                                  $param['k_bavl'],
		                                  $param['t_bavl'],
		                                  $param['k_bapl'],
		                                  $param['k_ukur'],
		                                  $param['t_bapl'],
		                                  $param['n_desa'],
		                                  $param['n_kac'],
		                                  $param['n_kab'],
		                                  $param['n_prov'],
		                                  $param['n_stat'],
		                                  $param['n_vegetasi'],
		                                  $param['k_saksi1'],
		                                  $param['k_saksi2'],
		                                  $param['k_saksi3'],
		                                  $param['k_waris1'],
		                                  $param['k_waris2'],
		                                  $param['k_waris3'],
		                                  $param['k_waris4'],
		                                  $param['k_waris5'],
		                                  $param['k_id1'],
		                                  $param['k_id2'],
		                                  $param['k_id3'],
		                                  $param['k_mou'],
		                                  $param['t_mou'],
		                                  $param['t_spphpt'],
		                                  $param['t_sppaw'],
		                                  $param['t_bap'],
		                                  $param['k_lok1'],
		                                  $param['k_veg1'],
		                                  $param['n_luas1'],
		                                  $param['n_harga1'],
		                                  $param['t_total1'],
		                                  $param['k_lok2'],
		                                  $param['k_veg2'],
		                                  $param['n_luas2'],
		                                  $param['n_harga2'],
		                                  $param['t_total2'],
		                                  $param['k_lok3'],
		                                  $param['k_veg3'],
		                                  $param['n_luas3'],
		                                  $param['n_harga3'],
		                                  $param['t_total3'],
		                                  $param['k_lok4'],
		                                  $param['k_veg4'],
		                                  $param['n_luas4'],
		                                  $param['n_harga4'],
		                                  $param['t_total4'],
		                                  $param['k_lok5'],
		                                  $param['k_veg5'],
		                                  $param['n_luas5'],
		                                  $param['n_harga5'],
		                                  $param['t_total5'],
		                                  $param['k_kuasa1'],
		                                  $param['t_kuasa'],
		                                  $param['k_pejabat'],
		                                  '2',
		                                  'now()',
		                                  $this->session->userdata['logged_in']['npk'],
		                                  '-',
		                                  'now()',
		                                  'now()'));

			for($i = 0; $i<count($param['kode']) ; $i++){
			  	$query4 = $this->db->query("INSERT INTO landclearing.transaksi_check_list 
		                                  VALUES (?,?,?,?,?,?,?,?)",
		                                  array($param['k_pt'],
		                                  $param['ktp'],
		                                  $param['k_persil'],
		                                  '0',
		                                  $param['kode'][$i],
		                                  $param['form_sdh'.$i][0],
		                                  '2',
		                                  'now()'));

			  	$container = $param['kode'][$i];
				$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
				'insert : trans pembebasan lahan | '.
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

	public function model_insert_pembebasan($param,$status){
		$this->db->trans_start();
		if($param['o_bayar'] == '2'){
			$this->db->query("update landclearing.transaksi_check_list_heading
				              set no_ba='".$param['k_bavl']."' ,no_ba_pl='".$param['k_bapl']."', no_mou='".$param['k_mou']."',
				              tgl_ba='".$param['t_bavl']."' ,tgl_ba_pl='".$param['t_bapl']."', tgl_mou='".$param['t_mou']."',
				              saksi_1='".$param['k_saksi1']."' ,saksi_2='".$param['k_saksi2']."', saksi_3='".$param['k_saksi3']."'
				              where no_persil='".$param['k_persil']."' and kode_pt='".$param['k_pt']."'");
			$container = $param['k_persil'];
			$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
			'insert : update no surat dan saksi trans pembebasan lahan | '.
			'data : '.$container;
			$this->master->log($string);
		}else{
			$query1 = $this->db->query("DELETE FROM landclearing.transaksi_check_list_heading 
	                                WHERE kode_pt = ? 
	                          
	                                AND no_persil = ?",
	                                array($param['k_pt'],
	                          
	                                $param['k_persil'])); 

			$query2 = $this->db->query("DELETE FROM landclearing.check_list_heading 
		                                WHERE kode_pt = ? 
		                            
		                                AND no_persil = ?",
		                                array($param['k_pt'],
		                                $param['ktp'],
		                                $param['k_persil']));

			$query2a = $this->db->query("DELETE FROM landclearing.persil_foto 
		                                WHERE kode_pt = ? 
		                                AND no_persil = ?
		                                ",
		                                array($param['k_pt'],
		                                $param['k_persil']));

			$query3 = $this->db->query("INSERT INTO landclearing.check_list_heading 
		                                  VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
		                                  array($param['k_pt'],
		                                  $param['k_persil'],
		                                  $param['ktp'],
		                                  '0',
		                                  $param['t_pernyataan'],
		                                  $param['o_jual'],
		                                  $param['k_lokasi'],
		                                  $param['o_bayar'],
		                                  '1',
		                                  'now()',
		                                  $this->session->userdata['logged_in']['npk'],
		                                  '-',
		                                  'now()',
		                                  '-',
		                                  'now()',
		                                  $param['nomer_brankas']));

			$query3a = $this->db->query("INSERT INTO landclearing.persil_foto 
		                                  VALUES (?,?,?,?,?,?,?,?,?)",
		                                  array($param['k_pt'],
		                                  $param['ktp'],
		                                  $param['k_persil'],
		                                  $param['imageBio1'],
		                                  $param['imageBio2'],
		                                  $param['imageBio3'],
		                                  $param['imageBio4'],
		                                  $param['imageBio5'],
		                                  '2'));

			$query4 = $this->db->query("INSERT INTO landclearing.transaksi_check_list_heading 
		                                  VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
		                                  array($param['k_pt'],
		                                  $param['k_persil'],
		                                  $param['ktp'],
		                                  '0',
		                                  $param['o_asal'],
		                                  $param['t_tahun'],
		                                  $param['n_dari'],
		                                  $param['n_batas1'],
		                                  $param['n_batas2'],
		                                  $param['n_batas3'],
		                                  $param['n_batas4'],
		                                  floatval($param['n_luas1'])+floatval($param['n_luas2'])+floatval($param['n_luas3']),
		                                  $param['ha_inti'],
		                                  $param['ha_plasma'],
		                                  $param['p_inti'],
		                                  $param['p_plasma'],
		                                  $param['t_nilai_tanah'],
		                                  $param['t_inti'],
		                                  $param['n_terbilang'],
		                                  '0',
		                                  '0',
		                                  '-',
		                                  $param['n_lokasif'],
		                                  floatval($param['n_harga1'])+floatval($param['n_harga2'])+floatval($param['n_harga3']),
		                                  '-',
		                                  $param['t_ukur'],
		                                  $param['k_bavl'],
		                                  $param['t_bavl'],
		                                  $param['k_bapl'],
		                                  $param['k_ukur'],
		                                  $param['t_bapl'],
		                                  $param['n_desa'],
		                                  $param['n_kac'],
		                                  $param['n_kab'],
		                                  $param['n_prov'],
		                                  $param['n_stat'],
		                                  $param['n_vegetasi'],
		                                  $param['k_saksi1'],
		                                  $param['k_saksi2'],
		                                  $param['k_saksi3'],
		                                  $param['k_waris1'],
		                                  $param['k_waris2'],
		                                  $param['k_waris3'],
		                                  $param['k_waris4'],
		                                  $param['k_waris5'],
		                                  $param['k_id1'],
		                                  $param['k_id2'],
		                                  $param['k_id3'],
		                                  $param['k_mou'],
		                                  $param['t_mou'],
		                                  $param['t_spphpt'],
		                                  $param['t_sppaw'],
		                                  $param['t_bap'],
		                                  $param['k_lok1'],
		                                  $param['k_veg1'],
		                                  $param['n_luas1'],
		                                  $param['n_harga1'],
		                                  $param['t_total1'],
		                                  $param['k_lok2'],
		                                  $param['k_veg2'],
		                                  $param['n_luas2'],
		                                  $param['n_harga2'],
		                                  $param['t_total2'],
		                                  $param['k_lok3'],
		                                  $param['k_veg3'],
		                                  $param['n_luas3'],
		                                  $param['n_harga3'],
		                                  $param['t_total3'],
		                                  $param['k_lok4'],
		                                  $param['k_veg4'],
		                                  $param['n_luas4'],
		                                  $param['n_harga4'],
		                                  $param['t_total5'],
		                                  $param['k_lok5'],
		                                  $param['k_veg5'],
		                                  $param['n_luas5'],
		                                  $param['n_harga5'],
		                                  $param['t_total5'],
		                                  $param['k_kuasa1'],
		                                  $param['t_kuasa'],
		                                  $param['k_pejabat'],
		                                  '2',
		                                  'now()',
		                                  $this->session->userdata['logged_in']['npk'],
		                                  '-',
		                                  'now()',
		                                  'now()'));
			
			$i = $param['index'];
			$todelete = "";
			if ($param['kode'][$i] != $param['last_data'][$i]) {
				$todelete = $param['last_data'][$i];
			}else{
				$todelete = $param['kode'][$i];
			}

			$query5 = $this->db->query("DELETE FROM landclearing.transaksi_check_list 
	                                WHERE kode_pt = ? 
	                      
	                                AND no_persil = ?
	                                AND kode_check_list = ?",
	                                array($param['k_pt'],
	                                
	                                $param['k_persil'],
	                                $todelete));

			$query6 = $this->db->query("INSERT INTO landclearing.transaksi_check_list 
	                                  VALUES (?,?,?,?,?,?,?,?)",
	                                  array($param['k_pt'],
	                                  $param['ktp'],
	                                  $param['k_persil'],
	                                  '0',
	                                  $param['kode'][$i],
	                                  $param['form_sdh'.$i][0],
	                                  '2',
	                                  'now()'));

		  	$container = $param['kode'][$i];
			$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
			'insert : trans pembebasan lahan | '.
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

	public function model_update_pembebasan($param){
		$this->db->trans_start();

		$query1 = $this->db->query("UPDATE landclearing.check_list_heading 
									SET flag = '1'
	                                WHERE kode_pt = ? 
	                                AND no_ktp = ?
	                                AND no_persil = ?",
	                                array($param['k_pt'],
	                                $param['ktp'],
	                                $param['k_persil']));

		$query2 = $this->db->query("UPDATE landclearing.transaksi_check_list 
									SET flag = '1'
	                                WHERE kode_pt = ? 
	                                AND no_ktp = ?
	                                AND no_persil = ?",
	                                array($param['k_pt'],
	                                $param['ktp'],
	                                $param['k_persil']));

	  	$container = $param['k_persil'];
		$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
		'update : trans pembebasan lahan | '.
		'data : '.$container;
		$this->master->log($string);

		$this->db->trans_complete();
		if ($this->db->trans_status() === FALSE) {
		  return false;
		}else{
		  return true;
		} 
	}

	public function model_hapus_pembebasan($param,$status){
		$this->db->trans_start();

		for($i = 0; $i<count($param['kode']) ; $i++){
			$query1 = $this->db->query("DELETE FROM landclearing.transaksi_check_list 
	                                WHERE kode_pt = ? 
	                                AND no_persil = ?
	                                AND kode_check_list = ?",
	                                array($param['k_pt'],
	                                $param['k_persil'],
	                                $param['kode'][$i]));

			$container = $param['kode'][$i];
			$string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
			'hapus : detail trans pembebasan lahan | '.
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


	  public function modelPermohonanDetail($noreg){
      //$condition = "kode_pt = '".$id."' and kode_dept = '".$dept_id."' order by kode_activity";
      //$this->db->select('kode_pt,kode_activity,nama_pekerjaan,kode_dept,nilai_hk,flag,flag2');
      //$this->db->from('payroll.master_kelompok_pekerjaan');
      //$this->db->where($condition);
      //$query = $this->db->get();
      $query = $this->db->query("select no_persil,nama,lp_inti,lp_tdk_layak,lp_plasma,lp_total,bg_inti,bg_tdk_layak,bg_admin,bg_total,cost,plafon,ket,flag from landclearing.dana_pembebasan_detail where noreg='".$noreg."'");

        
     return $query->result();
    }

	public function model_delete_pembebasan($param,$status){
		$this->db->trans_start();

		$query1 = $this->db->query("DELETE FROM landclearing.transaksi_check_list_heading 
	                                WHERE kode_pt = ? 
	                         
	                                AND no_persil = ?",
	                                array($param['k_pt'],
	                                
	                                $param['k_persil']));

		$query2 = $this->db->query("DELETE FROM landclearing.check_list_heading 
	                                WHERE kode_pt = ? 
	                            
	                                AND no_persil = ?",
	                                array($param['k_pt'],
	                          
	                                $param['k_persil']));

		$query3 = $this->db->query("DELETE FROM landclearing.transaksi_check_list 
	                                WHERE kode_pt = ? 
	                            
	                                AND no_persil = ?",
	                                array($param['k_pt'],
	                              
	                                $param['k_persil']));
		
		$query3a = $this->db->query("DELETE FROM landclearing.persil_foto 
	                                WHERE kode_pt = ? 
	                                AND no_persil = ?
	                             ",
	                                array($param['k_pt'],
	                                $param['k_persil']));

		$this->db->trans_complete();
		if ($this->db->trans_status() === FALSE) {
		  return false;
		}else{
		  return true;
		} 
	}
	
	public function get_persil_list($data){
		if (isset($data['kode_pt']) && $data['kode_pt']!='') {
	      $where = "AND kode_pt = '".$data['kode_pt']."'";
	    }
	    if (isset($data['no_persil']) && $data['no_persil']!='') {
	      $where = "AND no_persil = '".$data['no_persil']."'";
	    }
	    if (isset($data['open']) && $data['open']!='') {
	      $where = "AND d.status_bayar='0'";
	    }
		$query = $this->db->query("SELECT a.no_persil,to_char(a.tgl_ba,'DD/MM/YYYY') as tgl_ba,b.nama,a.total_dibayar
								FROM landclearing.transaksi_check_list_heading a
								left join landclearing.master_biodata b on a.no_ktp=b.no_ktp
								left join landclearing.check_list_heading d on a.no_persil=d.no_persil
								WHERE 1=1 ".$where);
		return $query->result() ;
	}

	public function get_cetak_lahan($data){
		$query = $this->db->query("SELECT b.KODE_PT, b.NO_KTP, b.NO, c.NAMA_PT, c.ALAMAT_P1, c.ALAMAT_P2,
							c.NO_KTP_PM, c.NAMA_PM, c.ALAMATPM_1,c.ALAMATPM_2, c.TELPONPM, c.JABATAN, d.NAMA, 
							d.JENIS_KELAMIN AS JENIS_KELAMIN_PEMILIK, d.NAMA_AYAH, d.MEMO_1, d.MEMO_2, d.MEMO_3,
							d.ALAMAT_1, d.ALAMAT_2, d.TELPON, d.PEKERJAAN,d.KETERANGAN, d.TEMPAT_LAHIR, d.TGL_LAHIR, 
							d.UMUR, b.NO_PERSIL, to_char(a.TGL_PERNYATAAN,'DD/MM/YYYY') as tgl_pernyataan,  
							b.TAHUN, b.DARI, mb13.NAMA AS NAMA_DARI, b.SBL_UTARA, b.SBL_SELATAN, b.SBL_TIMUR, b.SBL_BARAT,
							b.LUAS_TANAH, 
							b.KATA_HARGA, b.LOKASI_TANAH, b.LUAS_TANAH_H, b.LUAS_TANAH_M,
							b.KATA_HA, b.NO_BA, to_char(b.TGL_BA,'DD/MM/YYYY') as tgl_ba, b.NO_BA_PL, to_char(b.TGL_BA_PL,'DD/MM/YYYY') as tgl_ba_pl,
							b.DESA, b.KECAMATAN, b.KABUPATEN, b.PROVINSI, b.STATUS, b.VEGETASI, b.SAKSI_1, 
							b.SAKSI_2, b.SAKSI_3, b.JURU_UKUR, b.FLAG, mb1.NAMA AS NAMA_UTARA, mb2.NAMA AS NAMA_SELATAN, mb3.NAMA AS NAMA_TIMUR, 
							mb4.NAMA AS NAMA_BARAT, mb5.NAMA AS NAMA_SAKSI1, mb6.NAMA AS NAMA_SAKSI2, mb7.NAMA AS NAMA_SAKSI3, b.WARIS_1, b.WARIS_2,
							b.WARIS_3, b.WARIS_4, b.WARIS_5, mb8.NAMA AS NAMA_WARIS1, mb9.NAMA AS NAMA_WARIS2, mb10.NAMA AS NAMA_WARIS3, mb11.NAMA AS NAMA_WARIS4,
							mb12.NAMA AS NAMA_WARIS5, mb8.MEMO_3 AS STS_WARIS_1, mb9.MEMO_3 AS STS_WARIS_2,mb10.MEMO_3 AS STS_WARIS_3,mb11.MEMO_3 AS STS_WARIS_4,
							mb12.MEMO_3 AS STS_WARIS_5, e.NO_CAMAT, e.NAMA_CAMAT, e.MEMO_CAMAT1, e.MEMO_CAMAT2, e.MEMO_CAMAT3, e.NO_KEPDES, e.NAMA_KEPDES, e.MEMO_KEPDES1, 
							e.MEMO_KEPDES2, e.MEMO_KEPDES3, e.ALMT1_KEPDES, e.ALMT2_KEPDES, e.NO_BPD, e.NAMA_BPD, e.MEMO_BPD1, e.MEMO_BPD2, e.MEMO_BPD3, e.NO_SEKDES,
							e.NAMA_SEKDES, e.MEMO_SEKDES1, e.MEMO_SEKDES2, e.MEMO_SEKDES3, e.LOKASI, 
							mb14.NAMA AS NAMA_DESA1, mb15.NAMA AS NAMA_DESA2, mb16.NAMA AS NAMA_DESA3,
							mb17.NAMA AS NAMA_JU, b.NO_MOU, to_char(b.TGL_MOU,'DD/MM/YYYY') as tgl_mou, to_char(b.TGL_SPPHPT,'DD/MM/YYYY') as tgl_spphpt, 
							to_char(b.TGL_SPPAW,'DD/MM/YYYY') as tgl_sppaw, to_char(b.TGL_BAP,'DD/MM/YYYY') as tgl_bap, 
							b.TANAH_PRSH, b.TANAH_PMILIK, b.PERSEN_PRSH, b.PERSEN_PMILIK, 

							b.KATA_DIBAYAR, to_char(b.TGL_MHN_UKUR,'DD/MM/YYYY') as tgl_mhn_ukur, b.VGTS_1, b.L_VGTS_1, 

							b.VGTS_2, b.L_VGTS_2, 
							b.VGTS_3, b.L_VGTS_3,  
							b.VGTS_4, b.L_VGTS_4, 
							b.VGTS_5, b.L_VGTS_5, 
							b.ID_KUASA, mb18.NAMA AS NAMA_KUASA, mb18.UMUR AS UMUR_KUASA, mb18.JENIS_KELAMIN AS JENIS_KELAMIN_KUASA, mb18.PEKERJAAN AS PEKERJAAN_KUASA,
							mb18.ALAMAT_1 AS ALAMAT_1_KUASA, mb18.ALAMAT_2 AS ALAMAT_2_KUASA, mb18.MEMO_1, to_char(b.TGL_KUASA,'DD/MM/YYYY') as tgl_kuasa,
							 mb19.NO_KTP AS NO_KTP_HIBAH, 
							mb19.NAMA AS NAMA_HIBAH, mb19.UMUR AS UMUR_HIBAH, mb19.PEKERJAAN AS PEKERJAAN_HIBAH, mb19.ALAMAT_1 AS ALAMAT_1_HIBAH, 
							mb19.ALAMAT_2 AS ALAMAT_2_HIBAH, mb20.NAMA AS NAMA_HIBAH1, mb20.UMUR AS UMUR_HIBAH1, mb20.PEKERJAAN AS PEKERJAAN_HIBAH1, 
							mb20.ALAMAT_1 AS ALAMAT_1_HIBAH1, mb20.ALAMAT_2 AS ALAMAT_2_HIBAH1,mb21.NAMA AS NAMA_HIBAH2, mb21.UMUR AS UMUR_HIBAH2,
							mb21.PEKERJAAN AS PEKERJAAN_HIBAH2, mb21.ALAMAT_1 AS ALAMAT_1_HIBAH2, mb21.ALAMAT_2 AS ALAMAT_2_HIBAH2, mb22.NAMA AS NAMA_HIBAH3, mb22.UMUR AS UMUR_HIBAH3,
							mb22.PEKERJAAN AS PEKERJAAN_HIBAH3, mb22.ALAMAT_1 AS ALAMAT_1_HIBAH3, mb22.ALAMAT_2 AS ALAMAT_2_HIBAH3,
							mb23.NAMA AS NAMA_HIBAH4, mb23.UMUR AS UMUR_HIBAH4, mb23.PEKERJAAN AS PEKERJAAN_HIBAH4, mb23.ALAMAT_1 AS ALAMAT_1_HIBAH4, mb23.ALAMAT_2 AS ALAMAT_2_HIBAH4,
							mb24.NAMA AS NAMA_HIBAH5, mb24.UMUR AS UMUR_HIBAH5, mb24.PEKERJAAN AS PEKERJAAN_HIBAH5, mb24.ALAMAT_1 AS ALAMAT_1_HIBAH5, mb24.ALAMAT_2 AS ALAMAT_2_HIBAH5,
							mb25.NAMA AS NAMA_HIBAH6, mb25.UMUR AS UMUR_HIBAH6, mb25.PEKERJAAN AS PEKERJAAN_HIBAH6, mb25.ALAMAT_1 AS ALAMAT_1_HIBAH6, mb25.ALAMAT_2 AS ALAMAT_2_HIBAH6,
							(case when b.asal_tanah ='1' then 'Membuka Lahan'
							      when b.asal_tanah= '2' then 'Membeli'
							      else ' Hibah/Warisan'
							      end) as asalan_tanah,
							b.harga_tanah as tanah,
							to_char(b.tgl_ba,'d') AS hari_ini ,
							to_char(b.tgl_ba,'mm') AS bulan_ini,
							to_char(b.tgl_ba,'YYYY')AS tahun_ini, 
							to_char(b.tgl_ba,'dd') AS tgl_ini,
							to_char(b.tgl_ba,'YYYY')AS bil_tahun,
							to_char(b.tgl_ba_pl,'d') AS hari_ini_pl, 
							to_char(b.tgl_ba_pl,'mm') AS bulan_ini_pl,
							to_char(b.tgl_ba,'YYYY') AS tahun_ini_pl, 
							to_char(b.tgl_ba_pl,'YYYY') AS bil_tahun_pl, 
							to_char(b.tgl_ba_pl,'dd') AS tgl_ini_pl,
							to_char(b.tgl_SPPHPT,'dd') AS tgl_ini_SPPHPT, 
							to_char(b.tgl_SPPHPT,'d') AS hari_ini_SPPHPT,
							to_char(b.tgl_SPPHPT,'mm') AS bulan_ini_SPPHPT, 
							to_char(b.tgl_SPPHPT,'YYYY') AS bil_tahun_SPPHPT,
							to_char(b.tgl_bap,'dd') AS tgl_ini_BAP, 
							to_char(b.tgl_bap,'d') AS hari_ini_BAP,
							to_char(b.tgl_bap,'mm') AS bulan_ini_BAP,
							to_char(b.tgl_bap,'YYYY') AS bil_tahun_BAP,
							to_char(a.tgl_pernyataan,'dd') AS tgl_ini_pernyataan,
							to_char(a.tgl_pernyataan,'d') AS hari_ini_pernyataan,
							to_char(a.tgl_pernyataan,'mm') AS bulan_ini_pernyataan,
							to_char(a.tgl_pernyataan,'YYYY') AS bil_tahun_pernyataan,
							to_char(b.TGL_MHN_UKUR,'dd') AS tgl_ini_mhn_ukur,
							to_char(b.TGL_MHN_UKUR,'d') AS hari_ini_mhn_ukur,
							to_char(b.TGL_MHN_UKUR,'mm') AS bulan_ini_mhn_ukur,
							to_char(b.TGL_MHN_UKUR,'YYYY') AS bil_tahun_mhn_ukur,
							to_char(b.tgl_BA_PL,'dd') AS tgl_ini_BA_PL,
							to_char(b.tgl_ba_pl,'d') AS hari_ini_BA_PL,
							to_char(b.tgl_BA_PL,'mm') AS bulan_ini_BA_PL,
							to_char(b.tgl_BA_PL,'YYYY') AS bil_tahun_BA_PL,
							to_char(b.tgl_mou,'dd') AS tgl_ini_mou,
							to_char(b.tgl_mou,'d') AS hari_ini_mou,
							to_char(b.tgl_mou,'mm') AS bulan_ini_mou,
							to_char(b.tgl_mou,'YYYY') AS bil_tahun_mou,
							b.TOTAL_HARGA_TANAH AS TOTAL, 
							b.TOTAL_DIBAYAR AS DIBAYAR, 
							b.H_VGTS_1 AS NH_VGTS_1,
							b.T_VGTS_1 AS NT_VGTS_1,
							b.H_VGTS_2 AS NH_VGTS_2, 
							b.T_VGTS_2 AS NT_VGTS_2, 
							b.H_VGTS_3 AS NH_VGTS_3, 
							b.T_VGTS_3 AS NT_VGTS_3, 
							b.H_VGTS_4 AS NH_VGTS_4, 
							b.T_VGTS_4 AS NT_VGTS_4, 
							b.H_VGTS_5 AS NH_VGTS_5, 
							b.T_VGTS_5 AS NT_VGTS_5
														 
							FROM (((((((((((((((landclearing.CHECK_LIST_HEADING a LEFT JOIN 
								((((((((((((((landclearing.TRANSAKSI_CHECK_LIST_HEADING b LEFT JOIN landclearing.MASTER_BIODATA d ON b.NO_KTP = d.NO_KTP) 
									LEFT JOIN landclearing.master_biodata  mb1 ON b.SBL_UTARA = mb1.NO_KTP) 
									LEFT JOIN landclearing.master_biodata  mb2 ON b.SBL_SELATAN = mb2.NO_KTP) 
									LEFT JOIN landclearing.master_biodata  mb3 ON b.SBL_TIMUR = mb3.NO_KTP) 
									LEFT JOIN landclearing.master_biodata  mb4 ON b.SBL_BARAT = mb4.NO_KTP)
									LEFT JOIN landclearing.master_biodata  mb5 ON trim(b.SAKSI_1) = trim(mb5.NO_KTP))
									LEFT JOIN landclearing.master_biodata  mb6 ON trim(b.SAKSI_2) = trim(mb6.NO_KTP))
									LEFT JOIN landclearing.master_biodata  mb7 ON trim(b.SAKSI_3) = trim(mb7.NO_KTP))
									LEFT JOIN landclearing.master_biodata  mb8 ON b.WARIS_1 = mb8.NO_KTP) 
									LEFT JOIN landclearing.master_biodata  mb9 ON b.WARIS_2 = mb9.NO_KTP) 
									LEFT JOIN landclearing.master_biodata  mb10 ON b.WARIS_3 = mb10.NO_KTP) 
									LEFT JOIN landclearing.master_biodata  mb11 ON b.WARIS_4 = mb11.NO_KTP) 
									LEFT JOIN landclearing.master_biodata  mb12 ON b.WARIS_5 = mb12.NO_KTP) 
									LEFT JOIN landclearing.master_pejabat e ON (b.KOMPOSISI = e.KOMPOSISI) AND (b.KODE_PT = e.KODE_PT) AND (b.DESA = e.LOKASI)) 
									ON (a.KODE_PT = b.KODE_PT) AND (a.NO_KTP = b.NO_KTP) AND (a.NO_PERSIL = b.NO_PERSIL) AND (a.NO = b.NO))
									LEFT JOIN landclearing.master_biodata mb13 ON b.DARI = mb13.NO_KTP) 
									LEFT JOIN landclearing.master_biodata mb14 ON b.DESA_1 = mb14.NO_KTP) 
									LEFT JOIN landclearing.master_biodata mb15 ON b.DESA_2 = mb15.NO_KTP) 
									LEFT JOIN landclearing.master_biodata mb16 ON b.DESA_3 = mb16.NO_KTP) 
									LEFT JOIN landclearing.master_biodata mb17 ON b.JURU_UKUR = mb17.NO_KTP) 
									LEFT JOIN landclearing.master_biodata mb18 ON b.ID_KUASA = mb18.NO_KTP) 
									LEFT JOIN landclearing.master_biodata mb19 ON b.DARI = mb19.NO_KTP) 
									LEFT JOIN landclearing.transaksi_hibah g ON (b.no = g.no) AND (b.NO_PERSIL = g.NO_PERSIL) AND (b.NO_KTP = g.NO_KTP) AND (b.KODE_PT = g.KODE_PT)) 
									LEFT JOIN landclearing.master_biodata mb20 ON (g.HIBAH_1 = mb20.NO_KTP) AND (g.KODE_PT = mb20.KODE_PT)) 
									LEFT JOIN landclearing.master_biodata mb21 ON (g.HIBAH_2 = mb21.NO_KTP) AND (g.KODE_PT = mb21.KODE_PT)) 
									LEFT JOIN landclearing.master_biodata mb22 ON (g.NO_KTP = mb22.NO_KTP) AND (g.KODE_PT = mb22.KODE_PT)) 
									LEFT JOIN landclearing.master_biodata mb23 ON (g.NO_KTP = mb23.NO_KTP) AND (g.KODE_PT = mb23.KODE_PT)) 
									LEFT JOIN landclearing.master_biodata mb24 ON (g.NO_KTP = mb24.NO_KTP) AND (g.KODE_PT = mb24.KODE_PT)) 
									LEFT JOIN landclearing.master_biodata mb25 ON (g.HIBAH_6 = mb25.NO_KTP) AND (g.KODE_PT = mb25.KODE_PT)) 
									LEFT JOIN (SELECT TPERUSAHAAN.KODE_PT, TPERUSAHAAN.AREA, TPERUSAHAAN.NAMA_PT, TPERUSAHAAN.KOMODITI_1, 
												TPERUSAHAAN.KOMODITI_2, TPERUSAHAAN.ALAMAT_P1, TPERUSAHAAN.ALAMAT_P2, TPERUSAHAAN.TELPON, 
												TPERUSAHAAN.STATUS, TPERUSAHAAN.STATUS_AKTIF, TPERUSAHAAN.NO_KTP_PM, 
												TPERUSAHAAN.NAMA_PM, TPERUSAHAAN.ALAMATPM_1, TPERUSAHAAN.ALAMATPM_2, TPERUSAHAAN.TELPONPM, 
												TPERUSAHAAN.JABATAN FROM accounting.TPERUSAHAAN) c ON b.KODE_PT = c.KODE_PT
							WHERE (((b.KODE_PT)='".$data['kode_pt']."')  AND ((b.NO_PERSIL)='".$data['no_persil']."'))");
		return $query->result();
	}
	public function insert_persil_temp($data,$dataDetail){
	    $this->db->trans_start();
	    for ($i = 0 ; $i < count($dataDetail['no_persil']) ; $i++  ){
	        $this->db->query("insert into landclearing.print_persil (kode_pt,afdelling,no_persil)
	                          values ('".$data['kode_pt']."','".$data['afdelling']."','".$dataDetail['no_persil'][$i]."')");
	    }
	    $this->db->trans_complete();

	    if ($this->db->trans_status() === FALSE) {
	      return false;
	    }else{
	       $this->master->log('Tambah print persil');
	      return true;
	    }
  	}

  	public function getMasterBlokOnly($data){
		$where ='';

		if(isset($data['site']) && $data['site'] !=''){
			if (strlen($where) == 0){
				$where .=' where ';
			}else{
				$where .=' and ';
			}

			$where .="a.kode_pt='".$data['site']."'";
		}

		if(isset($data['site2']) && $data['site2'] !=''){
			if (strlen($where) == 0){
				$where .=' where ';
			}else{
				$where .=' and ';
			}

			$where .="a.kode_pt='".$data['site2']."'";
		}
		
		if(isset($data['afdelling']) && $data['afdelling']  !='' && $data['afdelling'] !='all'){
			if (strlen($where) == 0){
				$where .=' where ';
			}else{
				$where .=' and ';
			}

			$where .="substring(a.kode_blok from 1 for 2) ='".$data['afdelling']."'";
		}	

		if(isset($data['bulan']) && $data['bulan'] !=''){
			if (strlen($where) == 0){
				$where .=' where ';
			}else{
				$where .=' and ';
			}

			$where .="a.bulan_tanam ='".$data['bulan']."'";
		}

		if(isset($data['tahun']) && $data['tahun'] !=''){
			if (strlen($where) == 0){
				$where .=' where ';
			}else{
				$where .=' and ';
			}

			$where .="a.tahun_tanam ='".$data['tahun']."'";
		}

		if(isset($data['kode_identitas']) && $data['kode_identitas'] !=''){
			if (strlen($where) == 0){
				$where .=' where ';
			}else{
				$where .=' and ';
			}
 
			$where .="a.kode_identitas ='".$data['kode_identitas']."'";
		}



		$query = $this->db->query("select a.*,
								  (select to_char(periode_panen,'DD/MM/YYYY') as periode_panen from landclearing.transaksi_potensi_panen 
								  	where kode_pt=a.kode_pt and periode_tanam=a.periode and kode_blok=a.kode_blok
								  	and tm='".$data['tm']."' limit 1) as periode_panen
								   from landclearing.master_blok a
								   ".$where ." order by a.kode_blok desc");
		if ($query->num_rows() > 0) {
          return $query->result() ;
        }
        else{
          return false;
        }
	}

	public function realisasi_blok($data,$operation){
		$this->db->trans_start();

		//untuk master blok
		$data['groupPanen2'] = $data['groupPanen'];
		if(trim($data['groupPanen']) == 'PANEN'){
			$data['groupPanen'] = 'PANEN_JJG';			
		}else{
			$data['groupPanen'] = $data['groupPanen'];
		}
		if(trim($data['tahun_tanam']) != '' || trim($data['bulan_tanam']) != ''){
			//get bulan tanam asli
			$get = $this->db->query("select bulan_tanam,tahun_tanam from landclearing.master_blok where kode_pt='".$data['site']."' and kode_blok='".$data['kode_blok']."' 
									 and bulan_pembulatan='".$data['bulan_tanam']."' and tahun_pembulatan='".$data['tahun_tanam']."' order by luas desc limit 1");

			if ($get->num_rows() > 0){
				$bulan_tanam_asli = $get->row('bulan_tanam');
				$tahun_tanam_asli = $get->row('tahun_tanam');

				//cek transaksi realiasi
				$sql = $this->db->query("select kode_pt from landclearing.transaksi_realisasi where kode_pt='".$data['site']."' 
									and kode_blok='".$data['kode_blok']."' and bulan_trans='".$data['bulan_trans']."'
									and tahun_trans='".$data['tahun_trans']."' 
									and periode_tanam='01/".$bulan_tanam_asli."/".$tahun_tanam_asli."'");
				if($sql->num_rows() > 0 ){
					$this->db->query("update landclearing.transaksi_realisasi 
									  set ".$data['groupPanen']." = ".$data['groupPanen']." ".$operation." ".$data['jumlah'].
									  ",tm='".$data['tm']."'  where kode_pt='".$data['site']."' 
									and kode_blok='".$data['kode_blok']."' and bulan_trans='".$data['bulan_trans']."'
									and tahun_trans='".$data['tahun_trans']."'
								    and periode_tanam='01/".$bulan_tanam_asli."/".$tahun_tanam_asli."'");
				}else{
					$this->db->query("insert into landclearing.transaksi_realisasi 
										(kode_pt,kode_blok,periode_tanam,bulan_trans,tahun_trans,".$data['groupPanen']." ,insert_date,tm)
										values ('".$data['site']."','".$data['kode_blok']."','01/".$bulan_tanam_asli."/".$tahun_tanam_asli."',
										'".$data['bulan_trans']."','".$data['tahun_trans']."','".$data['jumlah']."',now(),'".$data['tm']."')");
				}
				//end cek transaksi realiasi

				

				//update saldo MB
				$this->db->query("update landclearing.master_blok  set ".$data['groupPanen2']." = ".$data['groupPanen2']." ".$operation." ".$data['jumlah']." 
									where kode_pt='".$data['site']."' and kode_blok='".$data['kode_blok']."' and bulan_tanam='".$bulan_tanam_asli."'
									and tahun_tanam='".$tahun_tanam_asli."'
								
									");
				//end update saldo
			
				//get std marihat
				// $qry = $this->db->query("select * from landclearing.transaksi_potensi_panen where kode_pt='".$data['site']."' and kode_blok='".$data['kode_blok']."' limit 1");
				// if($qry->num_rows() > 0){
				// 	$row=$qry->result();
				// 	$data['perhitungan'] = $row[0]->stat_perhitungan;
				// }else{
					$data['perhitungan'] = 'ps3';
				//}
				// hitung potensi 25 th
				if($data['groupPanen'] != 'PANEN_JJG'){
					$data['perhitungan'] = 'ps3';
					$afdelling = explode('.', $data['kode_blok']);
					$data['afdelling'] =$afdelling[0];
					$umurTanam = $this->getStandarMarihat($data);
					$data['tahun_panen'] = -2;
					foreach ($umurTanam as $row){		
						$data['kode_blok'] = $data['kode_blok'];	
						$data['bulan_tanam']=$bulan_tanam_asli;
						$data['tahun_tanam']=$tahun_tanam_asli;
						$data['bulan_panen'] = $row->umur_bulan_awal;
						$result = $this->transaksiPotensi($data);
						$data['tahun_panen']++;
						
					}

				}else{
					//update panen KG
					$query = $this->db->query("select b.tm from landclearing.master_blok a	
											left join landclearing.transaksi_potensi_panen b on b.kode_pt=a.kode_pt 
											and b.periode_tanam='01/".$bulan_tanam_asli."/".$tahun_tanam_asli."' and b.kode_blok=a.kode_blok 
											and to_char(b.periode_panen,'MM/YYYY')='".$data['bulan_trans']."/".$data['tahun_trans']."'
											where a.kode_pt='".$data['site']."' and a.kode_blok='".$data['kode_blok']."' and a.periode='01/".$bulan_tanam_asli."/".$tahun_tanam_asli."'");

					// if($query->num_rows > 0 ){
					$tmRow = $query->result();
					$tm = $tmRow[0]->tm;
					$umur_tahun = (int)$tm + 2;
					$qry2 = $this->db->query("select ".$data['perhitungan']." as pengali from landclearing.standard_marihat where umur_tahun='".$umur_tahun."' and kode_pt='".$data['site']."'");
					$rowstd = $qry2->result();
					//karena per bulan
					$panen_kg = ($data['jumlah'] * $rowstd[0]->pengali) / 12;
					$panen_kg= round($panen_kg,2);
					$this->db->query("update landclearing.transaksi_realisasi 
									  set panen_kg = panen_kg ".$operation." ".$panen_kg.
									  "  where kode_pt='".$data['site']."' 
									and kode_blok='".$data['kode_blok']."' and bulan_trans='".$data['bulan_trans']."'
									and tahun_trans='".$data['tahun_trans']."'
								    and periode_tanam='01/".$bulan_tanam_asli."/".$tahun_tanam_asli."'"); 
				// }else{
				// 	echo "select b.tm from landclearing.master_blok a	
				// 							left join landclearing.transaksi_potensi_panen b on b.kode_pt=a.kode_pt 
				// 							and b.periode_tanam='01/".$bulan_tanam_asli."/".$tahun_tanam_asli."' and b.kode_blok=a.kode_blok 
				// 							and to_char(b.periode_panen,'MM/YYYY')='".$data['bulan_trans']."/".$data['tahun_trans']."'
				// 							where a.kode_pt='".$data['site']."' and a.kode_blok='".$data['kode_blok']."' and a.periode='01/".$bulan_tanam_asli."/".$tahun_tanam_asli."' <br>";
				// }
				}		
			}
		}
		//end hitung potensi
		$this->db->trans_complete();
		if ($this->db->trans_status() === FALSE) {
	      return false;
	    }else{
	       //$this->master->log('Tambah realiasi panen/pokok');
	      return true;
	    }

	}

	public function potensiVsRrealisasiGraph($data){

		$where ="";
		$where2 ="";
		if(isset($data['afdelling']) && $data['afdelling'] !=''){
			$where .="and substring(a.kode_identitas from 1 for 2) = '".$data['afdelling']."'";
			$where2 .="and substring(kode_blok from 1 for 2) = '".$data['afdelling']."'";
		}

    	$query = $this->db->query("select to_char(b.periode_panen,'YYYY-MM') as periode,sum(b.jumlah_potensi) as potensi, c.panen as realisasi
									from landclearing.master_blok a 
									join landclearing.transaksi_potensi_panen b 
									on b.kode_identitas=a.kode_identitas and b.kode_blok=a.kode_blok and b.periode_tanam=a.periode and a.kode_pt=b.kode_pt
									left join(select sum(panen_kg) as panen,bulan_trans 
										from landclearing.transaksi_realisasi where kode_pt='".$data['site']."' 
										and tahun_trans = '".$data['tahun']."' ".$where2." group by bulan_trans) 
										c on c.bulan_trans = to_char(b.periode_panen,'MM')
									where a.pokok <> 0 and a.status_proses='yes' and a.kode_pt ='".$data['site']."'
									and to_char(b.periode_panen,'YYYY') = '".$data['tahun']."'
									".$where."
									group by to_char(b.periode_panen,'YYYY-MM'),c.panen 
									order by to_char(b.periode_panen,'YYYY-MM')
									");
		return $query->result();
    }


    public function list_biodata_pemilik_count($data) {

        $where = "";

        if (isset($data['kode_pt']) && $data['kode_pt'] != ""){
              $where .= " and upper(a.kode_pt) = '".$data['kode_pt'] ."' ";             
        }


        if (isset($data['no_ktp']) &&  $data['no_ktp'] != ""){
            $where .= " and upper(a.no_ktp) = '".$data['no_ktp'] ."' ";
        }


        $query = $this->db->query("select no_ktp
                from landclearing.master_biodata a
                where 1=1
                ".$where."  ORDER BY a.insert_date desc ");

        return  $query->num_rows();
       
    } 

    public function get_persil_list_for_pp($data){
		if (isset($data['kode_pt']) && $data['kode_pt']!='') {
	      $where = "AND a.kode_pt = '".$data['kode_pt']."'";
	    }
	    if (isset($data['no_reg']) && $data['no_reg']!='') {
	      $where = "AND a.no_reg = '".$data['no_reg']."'";
	    }
	    // if (isset($data['open']) && $data['open']!='') {
	    //   $where = "AND a.tgl_posting is null";
	    // }
		$query = $this->db->query("SELECT a.no_persil,b.bg_total as total
								FROM landclearing.check_list_heading a
								left join landclearing.dana_persetujuan_detail b on a.kode_pt=b.kode_pt and a.no_persil=b.no_persil
								left join landclearing.dana_persetujuan_heading c on b.noreg=c.noreg
								WHERE a.status_droping='t' and a.status_bayar='1' and c.is_approved='t' and b.is_cancel='f' ".$where);
		return $query->result() ;
	}

	public function cek_status_persil($data,&$msg){
		$sql = $this->db->query("select a.no_persil,b.no_transaksi from landclearing.dana_persetujuan_detail a 
								 left join accounting.transaksi_voucher_heading b on a.kode_pt=b.kode_pt and a.noreg=b.no_referensi where a.noreg='".$data['noref']."'");
		foreach ($sql->result() as $row) {
			$no_persil = $row->no_persil;
			$sql2 = $this->db->query("select status_bayar from landclearing.check_list_heading where no_persil='".$no_persil."'");	
			$rowx = $sql2->result();

			$sts_bayar = $rowx[0]->status_bayar;
			$no_pp = $row->no_transaksi;
			// echo $sts_bayar.$no_pp.$data['no_transaksi'];
			// die();

			if(($sts_bayar == '1') && (trim($no_pp) != trim($data['no_transaksi']))){
				$msg=" No. persil ".$row->no_persil." sudah dibayar pada pengajuan nomor :".$data['noref']." <br>";
			}

		}
	}

	public function copy_all_checklist(){
		$query = $this->db->query("SELECT a.Kode_pt FROM accounting.tperusahaan a WHERE a.grup_detail='D' and kode_pt <> '10211'");
	    foreach ($query->result() as $row) {
	    	$this->db->query("insert into landclearing.master_check_list (kode_pt,kode_check_list,keterangan_check_list,status,tgl_updated,flag,insert_date)
	    					  select ".$row->kode_pt.",kode_check_list,keterangan_check_list,status,tgl_updated,flag,insert_date from landclearing.master_check_list where kode_pt='10211' ");
	    }
		
	}

	public function model_list_ppl($data){
  		$this->db->trans_start();
  		$where="";
		if (isset($data['no_permohonan']) && $data['no_permohonan']!='') {
	      $where = "AND reg_permohonan = '".$data['no_permohonan']."'";
	    }
  		$query =$this->db->query("SELECT noreg,to_char(tgl,'DD/MM/YYYY')as tgls FROM landclearing.dana_persetujuan_heading WHERE kode_pt='".$data['kode_pt']."' 
  								".$where);

  	$this->db->trans_complete();
  	return $query->result();
  }

public function model_droping_proses($data){
	$this->db->trans_start();
	$tot_biaya_setuju = 0;
	$tot_biaya_tdk_setuju = 0;

	for($i = 0; $i<count($data['no_persil']); $i++){

      		$bg_inti = $this->tool_model->getAmount($data['bg_inti'][$i]);
			$bg_admin = $this->tool_model->getAmount($data['bg_admin'][$i]);
			$bg_total = $this->tool_model->getAmount($data['bg_total'][$i]);
			$cost = $this->tool_model->getAmount($data['cost'][$i]);
			$lp_total = $this->tool_model->getAmount($data['lp_total'][$i]); 
			$bg_tdk_layak = $this->tool_model->getAmount($data['bg_tdk_layak'][$i]); 
			if($data['plafon'][$i] == 'YA'){
				$plafon = '1';
			}else if($data['plafon'][$i] == 'TIDAK'){
				$plafon = '2';
			}
			 $kueri1 = $this->db->query("update landclearing.dana_persetujuan_detail set cancel_dropping ='t' where kode_pt='".$data['k_pt']."' and no_persil ='".$data['no_persil'][$i]."'");
			$inti = floatval($data['pl_inti'][$i]);
		$query89 = $this->db->query("DELETE FROM landclearing.dropping_persil_detail where no_persil='".$data['no_persil'][$i]."' and noreg='".$data['noreg']."'");

        $query4 = $this->db->query("INSERT INTO landclearing.dropping_persil_detail
                                    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                                    array($data['no_persil'][$i],
                                    	$data['nama'][$i],
                                   		$data['approve'][$i],
                                   		$data['keterangan'][$i],                                  	
                                    	$inti,
										$data['lp_tdk_layak'][$i],
										$data['lp_plasma'][$i],
										$lp_total,
										$bg_inti,
										$bg_tdk_layak,
										$bg_admin,
										$bg_total,
										$cost,
										$plafon,
										$data['ket_detail'][$i],
										'2',
										$data['k_pt'],
										$this->session->userdata['logged_in']['npk'],
										$data['noreg'],
										'now()'
										));
        $container = $data['noreg'][$i];
        $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
        'insert : trans droping persil | '.
        'data : '.$container;
        $this->master->log($string);

      //}
    }
    $kueri = $this->db->query("update landclearing.dana_persetujuan_heading set tgl_posting_dropping =now() where kode_pt='".$data['k_pt']."' and noreg ='".$data['no_ppl']."'");

    $query1 = $this->db->query("DELETE from landclearing.dropping_persil_heading where kode_pt='".$data['k_pt']."' and noreg='".$data['noreg']."'");
	$query3 = $this->db->query("INSERT into landclearing.dropping_persil_heading
								VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
								array($data['k_pt'],
									$data['noreg'],									
									$data['tgl'],
									$data['kode_npk1'],
									$data['kode_npk2'],
									$data['kode_npk3'],
									$data['kode_npk4'],
									$data['kode_npk5'],
									'2',
									$this->session->userdata['logged_in']['npk'],
									null,
									'now()',
									null,
									$data['no_ppl'],
									$data['ket']));
	 //insert authorisasi
    $data['site'] = $data['k_pt'];
    $data['modul'] = 'Dropping Persil';
    $data['no_transaksi']  = $data['noreg'];
    $data['url_doc'] = 'landclear/cetak_dropping/'.$data['site'].'/'.str_replace('/','_',$data['noreg']);
    $data['table'] = 'landclearing.dropping_persil_heading';
    $data['field'] = 'noreg';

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
      if(trim($data['kode_npk4']) !=''){

        $data['no_npk']=$data['kode_npk4'];
        $data['tingkat']=$tingkat++;
        $this->tool_model->add_approval($data);
      }
      if(trim($data['kode_npk5']) !=''){
        $data['no_npk']=$data['kode_npk5'];
        $data['tingkat']=$tingkat++;
        $data['send'] = 'true';
        $this->tool_model->add_approval($data);
      }
	$this->db->trans_complete();
	 if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
}

 	public function model_drop_dana_pp($data){
      if (isset($data['kode_pt']) &&  $data['kode_pt'] != ""){
        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }

      $sql = "SELECT *,a.noreg as no_transaksi FROM landclearing.dana_persetujuan_heading a 
              WHERE a.tgl_posting is null AND a.is_approved = 't'".$where;

      $qry = $this->db->query($sql);
      return $qry->result();
    }

    public function model_drop_dana_detail_pp($data){
      $sql = "SELECT '-' as lokasi, '-' as tm,b.kode_perkiraan , b.sts as status_perkiraan,c.nama_perkiraan,b.kode_activity,
               a.tot_biaya_setuju as jumlah, '-' as  bulan_tanam, '-' as tahun_tanam,'' as periode_panen
               FROM landclearing.dana_persetujuan_heading a
               left join accounting.setup_otomatis_jurnal b on a.kode_pt=b.kode_pt and b.kode_transaksi='026'
               left join accounting.setup_kode_perkiraan c on b.kode_pt=c.kode_pt and b.kode_perkiraan=c.kode_perkiraan
               WHERE a.noreg='".$data['no_transaksi']."'";

      $qry = $this->db->query($sql);
      return $qry->result();
    }

public function model_update_dropping_persil($data){
	    $this->db->trans_start();
    $query1 = $this->db->query("UPDATE landclearing.dropping_persil_heading
                                SET flag = '1'
                                WHERE kode_pt = '".$data['k_pt']."'
                                AND noreg = '".$data['noreg']."'
                                ");

    $query2 = $this->db->query("UPDATE landclearing.dropping_persil_detail
                                SET flag = '1'
                                WHERE kode_pt = '".$data['k_pt']."'
                                AND noreg = '".$data['noreg']."' 
                                ");
    //delete approval
    $this->tool_model->delete_approval($data['noreg']);
    //end delete approval
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'open key : trans droping update| '.
    'data : '.$data['noreg'];
    
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
}
public function model_hapus_dropping_persil($data){
	 $this->db->trans_start();

    for($i = 0; $i<count($data['persil_hidden']) ; $i++){
      $query1 = $this->db->query("DELETE FROM landclearing.dropping_persil_detail
                                  WHERE kode_pt = ?
                                  AND  noreg = ?
                                  AND no_persil = ?",
                                  array($data['k_pt'],
                                  $data['noreg'],
                                  $data['no_persil'][$i]));

       $kueri = $this->db->query("update landclearing.dana_persetujuan_heading set tgl_posting_dropping =now() where kode_pt='".$data['k_pt']."' and noreg ='".$data['no_ppl']."'");

      $container = $data['persil_hidden'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'hapus : detail Droping '.$data['noreg'].' | '.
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
public function model_delete_dropping_persil($data){
	$this->db->trans_start();
 		$kueri = $this->db->query("update landclearing.dana_persetujuan_heading set tgl_posting_dropping =null where kode_pt='".$data['k_pt']."' and noreg ='".$data['no_ppl']."'");
      $query1 = $this->db->query("DELETE FROM landclearing.dropping_persil_detail
                                  WHERE kode_pt = '".$data['k_pt']."'
                                  AND  noreg = '".$data['noreg']."'
                                  ");

      $query2 = $this->db->query("DELETE FROM landclearing.dropping_persil_heading
                                  WHERE kode_pt = ?
                                  AND  noreg = ?",
                                  array($data['k_pt'],
                                  $data['noreg']));

    $this->db->query("update approval set tgl_posting = null where no_transaksi='".$data['noreg']."' ");
	$this->db->query("delete from approval where no_transaksi='".$data['noreg']."'");

      $container = $data['noreg'];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'Delete : detail Droping persil '.$data['noreg'].' | '.
      'data : '.$container;
      $this->master->log($string);
      $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
}
	public function record_count_dropping_persil($filter){
		$where = "";
		if ($filter['search'] != ""){
			$where .= " AND upper(b.kode_pt) like '%".$filter['search'] ."%'";
			$where .= " OR upper(a.noreg) like'%".$filter['search'] ."%'";                 
		}

		if ($filter['date'] == "") {
			$filter['date'] = date('Y-m-d');
		}


		if ($this->session->userdata['session_hak']['is_admin'] != 't'){
			$where .= " AND a.id_posting='".$this->session->userdata['logged_in']['npk']."'" ;
		}

		$query =  $this->db->query("SELECT * 
			      FROM landclearing.dropping_persil_heading a
			      INNER JOIN accounting.tperusahaan b on a.kode_pt=b.kode_pt
			      WHERE 1=1 
			      AND a.tgl_posting is null ".$where);
		return $query->num_rows();
	}
	public function fetch_data_dropping_persil($limit, $offset, $filter){
		$where = "";
		if ($filter['search'] != ""){
		  	$where .= " AND upper(b.kode_pt) like '%".$filter['search'] ."%'";
			$where .= " OR upper(a.noreg) like'%".$filter['search'] ."%'";           
		}

		if ($filter['date'] == "") {
		  	$filter['date'] = date('Y-m-d');
		}

		if ($this->session->userdata['session_hak']['is_admin'] != 't'){
		  	$where .= " AND a.id_posting='".$this->session->userdata['logged_in']['npk']."'" ;
		}

		$query =  $this->db->query("SELECT
					a.kode_pt,
					a.noreg,
					to_char(a.tgl,'DD-MM-YYYY') AS tgl,
					b.nama_pt,
					a.no_ppl
					FROM
					landclearing.dropping_persil_heading AS a
					INNER JOIN accounting.tperusahaan AS b ON a.kode_pt = b.kode_pt
					WHERE
					a.tgl_posting is null ".$where.
		            "ORDER BY tgl desc  limit ".$limit." offset ".$offset);

		return $query->result() ;

	}
	// =====================================================================
	// PETANI / PEMILIK PER BLOK  (landclearing.master_blok_petani)
	// 1 blok (kode_pt + kode_blok) : n NPK master biodata
	// =====================================================================

	/** Daftar PT yang boleh diakses user; null = semua (admin). */
	public function bp_allowed_pt()
	{
		$hak = $this->session->userdata('session_hak');
		if (isset($hak['is_admin']) && $hak['is_admin'] === 't') return null;
		$pts = array();
		foreach ((array) $this->session->userdata('session_hak_pt') as $p) {
			$p = trim(str_replace("'", '', (string) $p));
			if ($p !== '') $pts[] = $p;
		}
		return array_values(array_unique($pts));
	}

	public function bp_can_pt($kode_pt)
	{
		$pts = $this->bp_allowed_pt();
		return $pts === null || in_array(trim((string) $kode_pt), $pts, true);
	}

	public function blok_exists($kode_pt, $kode_blok)
	{
		return $this->db->query(
			"SELECT 1 FROM landclearing.master_blok WHERE trim(kode_pt) = ? AND trim(kode_blok) = ? LIMIT 1",
			array(trim((string) $kode_pt), trim((string) $kode_blok))
		)->num_rows() > 0;
	}

	/** Jumlah petani per blok untuk satu PT: array(kode_blok => jumlah). */
	public function blok_petani_counts($kode_pt)
	{
		$rows = $this->db->query(
			"SELECT kode_blok, count(*) AS jml FROM landclearing.master_blok_petani
			  WHERE kode_pt = ? GROUP BY kode_blok",
			array(trim((string) $kode_pt))
		)->result();
		$out = array();
		foreach ($rows as $r) $out[$r->kode_blok] = (int) $r->jml;
		return $out;
	}

	public function blok_petani_list($kode_pt, $kode_blok)
	{
		return $this->db->query(
			"SELECT p.no_npk, p.keterangan, to_char(p.insert_date, 'DD/MM/YYYY') AS tgl_input, p.user_insert,
			        b.nama, b.kode_pt AS kode_pt_bio, coalesce(b.status_biodata, 'KARYAWAN') AS status_biodata,
			        to_char(b.tgl_keluar, 'DD/MM/YYYY') AS tgl_keluar
			   FROM landclearing.master_blok_petani p
			   LEFT JOIN payroll.master_biodata b ON b.no_npk = p.no_npk
			  WHERE p.kode_pt = ? AND p.kode_blok = ?
			  ORDER BY b.nama, p.no_npk",
			array(trim((string) $kode_pt), trim((string) $kode_blok))
		)->result();
	}

	/** Cari biodata aktif (NPK / nama), Petani ditampilkan lebih dulu. */
	public function blok_petani_search($q, $limit = 20)
	{
		$q = trim((string) $q);
		$params = array();
		// tgl_keluar = tanggal berhenti bekerja; tidak berlaku untuk biodata berstatus PETANI
		$where = "(coalesce(b.status_biodata, 'KARYAWAN') = 'PETANI' OR b.tgl_keluar IS NULL OR b.tgl_keluar >= current_date)"
		       . " AND coalesce(trim(b.nama), '') <> ''";
		if ($q !== '') {
			$where .= " AND (b.no_npk ILIKE ? OR b.nama ILIKE ?)";
			$like = '%' . str_replace(array('\\', '%', '_'), array('\\\\', '\\%', '\\_'), $q) . '%';
			$params[] = $like;
			$params[] = $like;
		}
		$pts = $this->bp_allowed_pt();
		if ($pts !== null) {
			if (!$pts) return array();
			$where .= " AND trim(b.kode_pt) IN (" . implode(',', array_fill(0, count($pts), '?')) . ")";
			$params = array_merge($params, $pts);
		}
		return $this->db->query(
			"SELECT b.no_npk, b.nama, b.kode_pt, coalesce(b.status_biodata, 'KARYAWAN') AS status_biodata
			   FROM payroll.master_biodata b
			  WHERE $where
			  ORDER BY (coalesce(b.status_biodata, 'KARYAWAN') = 'PETANI') DESC, b.nama
			  LIMIT " . (int) $limit,
			$params
		)->result();
	}

	/** Tambah NPK ke blok. Mengembalikan '' jika berhasil, atau pesan kesalahan. */
	public function blok_petani_add($kode_pt, $kode_blok, $no_npk, $keterangan, $user)
	{
		$kode_pt = trim((string) $kode_pt);
		$kode_blok = trim((string) $kode_blok);
		$no_npk = trim((string) $no_npk);
		$keterangan = trim((string) $keterangan);
		if ($kode_pt === '' || $kode_blok === '' || $no_npk === '') return 'PT, blok dan NPK wajib diisi.';
		if (strlen($keterangan) > 255) return 'Keterangan maksimal 255 karakter.';
		if (!$this->bp_can_pt($kode_pt)) return 'Anda tidak memiliki akses ke PT ' . $kode_pt . '.';
		if (!$this->blok_exists($kode_pt, $kode_blok)) return 'Blok ' . $kode_blok . ' belum tersimpan di master blok PT ' . $kode_pt . '.';

		$bio = $this->db->query(
			"SELECT kode_pt, tgl_keluar FROM payroll.master_biodata WHERE no_npk = ? LIMIT 1", array($no_npk)
		)->row();
		if (!$bio) return 'NPK ' . $no_npk . ' tidak ada di master biodata.';
		if (!$this->bp_can_pt($bio->kode_pt)) return 'Anda tidak memiliki akses ke biodata NPK ' . $no_npk . '.';

		$dup = $this->db->query(
			"SELECT 1 FROM landclearing.master_blok_petani WHERE kode_pt = ? AND kode_blok = ? AND no_npk = ?",
			array($kode_pt, $kode_blok, $no_npk)
		)->num_rows();
		if ($dup) return 'NPK ' . $no_npk . ' sudah terdaftar di blok ' . $kode_blok . '.';

		$ok = $this->db->query(
			"INSERT INTO landclearing.master_blok_petani (kode_pt, kode_blok, no_npk, keterangan, user_insert)
			 VALUES (?, ?, ?, ?, ?)",
			array($kode_pt, $kode_blok, $no_npk, $keterangan === '' ? null : $keterangan, (string) $user)
		);
		if (!$ok) return 'Gagal menyimpan.';
		$this->master->log('Tambah petani blok ' . $kode_pt . '/' . $kode_blok . ' NPK ' . $no_npk);
		return '';
	}

	public function blok_petani_delete($kode_pt, $kode_blok, $no_npk)
	{
		if (!$this->bp_can_pt($kode_pt)) return false;
		$this->db->query(
			"DELETE FROM landclearing.master_blok_petani WHERE kode_pt = ? AND kode_blok = ? AND no_npk = ?",
			array(trim((string) $kode_pt), trim((string) $kode_blok), trim((string) $no_npk))
		);
		$n = $this->db->affected_rows();
		if ($n) $this->master->log('Hapus petani blok ' . $kode_pt . '/' . $kode_blok . ' NPK ' . $no_npk);
		return $n > 0;
	}

	/**
	 * Jaga relasi saat blok diganti nama / dihapus di master blok:
	 * - blok lama sudah tidak ada & blok baru ada  -> pindahkan petani ke blok baru
	 * - blok lama sudah tidak ada sama sekali      -> hapus daftar petaninya
	 */
	public function blok_petani_sync($kode_pt, $old_blok, $new_blok = '')
	{
		$kode_pt = trim((string) $kode_pt);
		$old_blok = trim((string) $old_blok);
		$new_blok = trim((string) $new_blok);
		if ($kode_pt === '' || $old_blok === '' || $old_blok === $new_blok) return;
		if ($this->blok_exists($kode_pt, $old_blok)) return;

		if ($new_blok !== '' && $this->blok_exists($kode_pt, $new_blok)) {
			$this->db->query(
				"INSERT INTO landclearing.master_blok_petani (kode_pt, kode_blok, no_npk, keterangan, insert_date, user_insert)
				 SELECT kode_pt, ?, no_npk, keterangan, insert_date, user_insert
				   FROM landclearing.master_blok_petani WHERE kode_pt = ? AND kode_blok = ?
				 ON CONFLICT (kode_pt, kode_blok, no_npk) DO NOTHING",
				array($new_blok, $kode_pt, $old_blok)
			);
		}
		$this->db->query(
			"DELETE FROM landclearing.master_blok_petani WHERE kode_pt = ? AND kode_blok = ?",
			array($kode_pt, $old_blok)
		);
	}

}

