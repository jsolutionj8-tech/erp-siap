<?php

Class Laporan_landclearing extends CI_Model {

    public function groupAfdelling($data){
    	$where="";
    	if ($data['afdelling'] != ''){
    		$where .="and substring(kode_identitas from 1 for 2) = '".$data['afdelling']."'";
    	}
    	$query = $this->db->query("select substring(kode_identitas from 1 for 2) as afdelling,
    								stat_perhitungan from
									landclearing.transaksi_potensi_panen 
									where kode_pt='".$data['site']."' ".$where."
									group by substring(kode_identitas from 1 for 2),stat_perhitungan
									order by substring(kode_identitas from 1 for 2)");
    	return $query->result();
    }

    public function groupPeriode($data){	
    	$where="";
    	if ($data['afdelling'] != ''){
    		//$where .="and substring(kode_identitas from 1 for 2) = '".$data['afdelling']."'";
    	}
		$query = $this->db->query("select to_char((PERIODE + INTERVAL '".$data['bulan_panen']." month'),'DD-MM-YYYY') as aaperiode,substring(kode_identitas from 1 for 2) as afdelling
						  from landclearing.master_blok
						  where
						  kode_pt='".$data['site']."' ".$where."
						  group by periode,substring(kode_identitas from 1 for 2) order by (CASE WHEN periode IS NULL THEN 1 ELSE 0 END) DESC,periode asc");
		if ($query->num_rows() > 0) {
          return $query->result() ;
        }
        else{
          return false;
        }
	}

	public function model_laporan_dpl_heading($data){
			$noreg = str_replace('_','/',$data['noreg']);
			$where = '';
	    if ($data['is_report'] == 'yes') {
	    	$cdate2 = explode("/",$data['date2']);
		 	$rdate2 = $cdate2[2]."-".$cdate2[1]."-".$cdate2[0];

		 	$cdate1 = explode("/",$data['date1']);
		 	$rdate1 = $cdate1[2]."-".$cdate1[1]."-".$cdate1[0];

		 	if (isset($data['site']) && $data['site']!= ""){
	        $where .=" and a.kode_pt='".$data['site']."' and tgl between '".$data['date1']."' AND '".$data['date2']."'";
	     	}
	     	if (isset($data['noreg']) && $data['noreg']!= ""){
	        $where .=" and a.noreg='".$data['noreg']."'";
	     }
	 	}
	  	else
  			{	
  		$where .=" and a.kode_pt = '".$data['site']."' And noreg ='".$data['noreg']."' ";
			}
			// echo "apa ini ";
			// echo $where;
			// die();
				$query = $this->db->query("SELECT a.*,
									b.nama as npk1,
									h.nama_organisasi as jbt1,
									c.nama as npk2,
									i.nama_organisasi as jbt2,
									d.nama as npk3,
									j.nama_organisasi as jbt3,
									e.nama as npk4,
									k.nama_organisasi as jbt4,
									f.nama as npk5,
									l.nama_organisasi as jbt5,
									z.nama_pt,
									to_char(a.tgl,'DD/MM/YYYY') as tgl_persetujuan,
									m.id_approval as id_approval1,n.id_approval as id_approval2,o.id_approval as id_approval3,p.id_approval as id_approval4, 
                            		q.id_approval as id_approval5,
                                  to_char(m.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(n.tgl_approval,'DD/MM/YYYY') as tgl_approval2,to_char(o.tgl_approval,'DD/MM/YYYY') as tgl_approval3,
                                  to_char(p.tgl_approval,'DD/MM/YYYY') as tgl_approval4,
                                  to_char(q.tgl_approval,'DD/MM/YYYY') as tgl_approval5
									from landclearing.dana_pembebasan_heading a
									LEFT JOIN payroll.master_biodata b ON  a.kode_npk1 = b.no_npk
		                            LEFT JOIN payroll.master_biodata c ON  a.kode_npk2 = c.no_npk
		                            LEFT JOIN payroll.master_biodata d ON  a.kode_npk3 = d.no_npk
		                            LEFT JOIN payroll.master_biodata e ON  a.kode_npk4 = e.no_npk
		                            LEFT JOIN payroll.master_biodata f ON  a.kode_npk5 = f.no_npk
		                            LEFT JOIN accounting.tperusahaan z on a.kode_pt = z.kode_pt                   
		                            left join payroll.master_kelompok_organisasi h on b.bagian=h.kode_organisasi and h.kelompok_organisasi='6'
		                            left join payroll.master_kelompok_organisasi i on c.bagian=i.kode_organisasi and i.kelompok_organisasi='6'
		                            left join payroll.master_kelompok_organisasi j on d.bagian=j.kode_organisasi and j.kelompok_organisasi='6'
		                            left join payroll.master_kelompok_organisasi k on e.bagian=k.kode_organisasi and k.kelompok_organisasi='6'
		                            left join payroll.master_kelompok_organisasi l on f.bagian=l.kode_organisasi and l.kelompok_organisasi='6'

		                            left join approval m on m.no_transaksi=a.noreg and m.no_npk=a.kode_npk1
		                            left join approval n on n.no_transaksi=a.noreg and n.no_npk=a.kode_npk2
		                            left join approval o on o.no_transaksi=a.noreg and o.no_npk=a.kode_npk3
		                            left join approval p on p.no_transaksi=a.noreg and p.no_npk=a.kode_npk4 
		                            left join approval q on q.no_transaksi=a.noreg and q.no_npk=a.kode_npk5
									WHERE 1=1 ".$where. " order by a.kode_pt,a.noreg" 
								);
		return $query->result();
	}
	public function model_laporan_dropping_heading($data){
			//$noreg = str_replace('_','/',$data['noreg']);
			//$where = '';
	
  			$where .=" and a.kode_pt = '".$data['site']."' And noreg ='".$data['noreg']."' ";

				$query = $this->db->query("SELECT a.*,
									b.nama as npk1,
									h.nama_organisasi as jbt1,
									c.nama as npk2,
									i.nama_organisasi as jbt2,
									d.nama as npk3,
									j.nama_organisasi as jbt3,
									e.nama as npk4,
									k.nama_organisasi as jbt4,
									f.nama as npk5,
									l.nama_organisasi as jbt5,
									z.nama_pt,
									to_char(a.tgl,'DD/MM/YYYY') as tgl_permohonan,
									m.id_approval as id_approval1,n.id_approval as id_approval2,o.id_approval as id_approval3,p.id_approval as id_approval4, 
                            		q.id_approval as id_approval5,
                                  to_char(m.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(n.tgl_approval,'DD/MM/YYYY') as tgl_approval2,to_char(o.tgl_approval,'DD/MM/YYYY') as tgl_approval3,
                                  to_char(p.tgl_approval,'DD/MM/YYYY') as tgl_approval4,
                                  to_char(q.tgl_approval,'DD/MM/YYYY') as tgl_approval5
									from landclearing.dropping_persil_heading a
									LEFT JOIN payroll.master_biodata b ON  a.kode_npk1 = b.no_npk
		                            LEFT JOIN payroll.master_biodata c ON  a.kode_npk2 = c.no_npk
		                            LEFT JOIN payroll.master_biodata d ON  a.kode_npk3 = d.no_npk
		                            LEFT JOIN payroll.master_biodata e ON  a.kode_npk4 = e.no_npk
		                            LEFT JOIN payroll.master_biodata f ON  a.kode_npk5 = f.no_npk
		                            LEFT JOIN accounting.tperusahaan z on a.kode_pt = z.kode_pt                   
		                            left join payroll.master_kelompok_organisasi h on b.bagian=h.kode_organisasi and h.kelompok_organisasi='6'
		                            left join payroll.master_kelompok_organisasi i on c.bagian=i.kode_organisasi and i.kelompok_organisasi='6'
		                            left join payroll.master_kelompok_organisasi j on d.bagian=j.kode_organisasi and j.kelompok_organisasi='6'
		                            left join payroll.master_kelompok_organisasi k on e.bagian=k.kode_organisasi and k.kelompok_organisasi='6'
		                            left join payroll.master_kelompok_organisasi l on f.bagian=l.kode_organisasi and l.kelompok_organisasi='6'

		                            left join approval m on m.no_transaksi=a.noreg and m.no_npk=a.kode_npk1
		                            left join approval n on n.no_transaksi=a.noreg and n.no_npk=a.kode_npk2
		                            left join approval o on o.no_transaksi=a.noreg and o.no_npk=a.kode_npk3
		                            left join approval p on p.no_transaksi=a.noreg and p.no_npk=a.kode_npk4 
		                            left join approval q on q.no_transaksi=a.noreg and q.no_npk=a.kode_npk5
									WHERE 1=1 ".$where. " order by a.kode_pt,a.noreg" 
								);
		return $query->result();
	}
	public function model_laporan_dropping_detail($data){
		$noreg = str_replace('_', '/', $data['noreg']);
		$where = '';
	
  		$where .=" kode_pt='".$data['site']."' And noreg ='".$data['noreg']."'";

		$query = $this->db->query("SELECT *
									FROM landclearing.dropping_persil_detail
									WHERE ".$where );
		return $query->result();
	}

	public function model_laporan_ppl_heading($data){
			$noreg = str_replace('_','/',$data['no_persetujuan']);

			$where = '';

		if (isset($data['no_persetujuan']) && $data['no_persetujuan']!= ""){
			$where .=" and a.noreg='".$data['no_persetujuan']."'";
		}
		if (isset($data['no_permohonan']) && $data['no_permohonan']!= ""){
			$where .=" and a.reg_permohonan='".$data['no_permohonan']."'";
		}

		if (isset($data['site']) && $data['site']!= ""){
			$where .=" and a.kode_pt='".$data['site']."'";
		}
		if (isset($data['date1']) && $data['date1']!= "" && $data['no_persetujuan'] =='' && $data['no_permohonan']==''){
			$where .=" and (a.tgl between '".$data['date1']."' and '".$data['date2']."')";
		}
			        
				$query = $this->db->query("SELECT a.*,
									b.nama as npk1,
									h.nama_organisasi as jbt1,
									c.nama as npk2,
									i.nama_organisasi as jbt2,
									d.nama as npk3,
									j.nama_organisasi as jbt3,
									e.nama as npk4,
									k.nama_organisasi as jbt4,
									f.nama as npk5,
									l.nama_organisasi as jbt5,
									z.nama_pt,
									to_char(a.tgl,'DD/MM/YYYY') as tgl_pemohon,
									m.id_approval as id_approval1,n.id_approval as id_approval2,o.id_approval as id_approval3,p.id_approval as id_approval4, 
                            		q.id_approval as id_approval5,
                                  	to_char(m.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(n.tgl_approval,'DD/MM/YYYY') as tgl_approval2,to_char(o.tgl_approval,'DD/MM/YYYY') as tgl_approval3,
                                  	to_char(p.tgl_approval,'DD/MM/YYYY') as tgl_approval4,
                                  	to_char(q.tgl_approval,'DD/MM/YYYY') as tgl_approval5,r.noreg as no_permohonan,
									s.no_transaksi as no_vc,
									s.tgl_transaksi as tgl_vc,
									s.keterangan as ket_vc,
									u.no_transaksi as no_bpu,
									u.tgl_transaksi as tgl_bpu,
									u.tgl_realisasi
									from landclearing.dana_persetujuan_heading a
									LEFT JOIN payroll.master_biodata b ON  a.kode_npk1 = b.no_npk
		                            LEFT JOIN payroll.master_biodata c ON  a.kode_npk2 = c.no_npk
		                            LEFT JOIN payroll.master_biodata d ON  a.kode_npk3 = d.no_npk
		                            LEFT JOIN payroll.master_biodata e ON  a.kode_npk4 = e.no_npk
		                            LEFT JOIN payroll.master_biodata f ON  a.kode_npk5 = f.no_npk
		                            LEFT JOIN accounting.tperusahaan z on a.kode_pt = z.kode_pt                   
		                            left join payroll.master_kelompok_organisasi h on b.bagian=h.kode_organisasi and h.kelompok_organisasi='6'
		                            left join payroll.master_kelompok_organisasi i on c.bagian=i.kode_organisasi and i.kelompok_organisasi='6'
		                            left join payroll.master_kelompok_organisasi j on d.bagian=j.kode_organisasi and j.kelompok_organisasi='6'
		                            left join payroll.master_kelompok_organisasi k on e.bagian=k.kode_organisasi and k.kelompok_organisasi='6'
		                            left join payroll.master_kelompok_organisasi l on f.bagian=l.kode_organisasi and l.kelompok_organisasi='6'

		                            left join approval m on m.no_transaksi=a.noreg and m.no_npk=a.kode_npk1
		                            left join approval n on n.no_transaksi=a.noreg and n.no_npk=a.kode_npk2
		                            left join approval o on o.no_transaksi=a.noreg and o.no_npk=a.kode_npk3
		                            left join approval p on p.no_transaksi=a.noreg and p.no_npk=a.kode_npk4 
		                            left join approval q on q.no_transaksi=a.noreg and q.no_npk=a.kode_npk5
		                            left join landclearing.dana_pembebasan_heading r on a.kode_pt=r.kode_pt and r.noreg=a.reg_permohonan
		                            LEFT JOIN accounting.transaksi_voucher_heading s ON a.kode_pt = s.kode_pt AND a.noreg = s.no_referensi
									LEFT JOIN accounting.transaksi_pp_detail t ON s.kode_pt = t.kode_pt AND s.no_transaksi = t.no_faktur
									LEFT JOIN accounting.transaksi_pp_heading u ON t.kode_pt = u.kode_pt AND t.no_transaksi = u.no_transaksi
									WHERE 1=1 ".$where. " order by a.kode_pt,a.noreg" 
								);
		return $query->result();
	}


	public function model_laporan_ppl_detail($data){
		$noreg = str_replace('_', '/', $data['no_persetujuan']);
		$where = '';
		



		if (isset($data['site']) && $data['site']!= ""){
	        $where .=" and a.kode_pt='".$data['site']."'";
	     }
	     if (isset($data['no_persetujuan']) && $data['no_persetujuan']!= ""){
	        $where .=" and a.noreg='".$data['no_persetujuan']."'";
	     }

	     if (isset($data['no_permohonan']) && $data['no_permohonan']!= ""){
	        $where .=" and b.reg_permohonan='".$data['no_permohonan']."'";
	     }
		 if (isset($data['date1']) && $data['date1']!= "" && $data['no_persetujuan'] =='' && $data['no_permohonan']==''){
			$where .=" and (b.tgl between '".$data['date1']."' and '".$data['date2']."')";
		}
		$query = $this->db->query("SELECT a.*,c.no_transaksi as no_vc,
									c.tgl_transaksi as tgl_vc,
									c.keterangan as ket_vc,
									e.no_transaksi as no_bpu,
									e.tgl_transaksi as tgl_bpu,e.tgl_realisasi
									FROM landclearing.dana_persetujuan_detail a
									LEFT JOIN landclearing.dana_persetujuan_heading b on a.kode_pt=b.kode_pt and a.noreg=b.noreg
									LEFT JOIN accounting.transaksi_voucher_heading c ON a.kode_pt = c.kode_pt AND a.no_persil = c.no_referensi
									LEFT JOIN accounting.transaksi_pp_detail d ON c.kode_pt = d.kode_pt AND c.no_transaksi = d.no_faktur
									LEFT JOIN accounting.transaksi_pp_heading e ON d.kode_pt = e.kode_pt AND d.no_transaksi = e.no_transaksi
									WHERE 1=1 ".$where );
		return $query->result();
	}
	
	public function model_laporan_dpl_detail($data){
		$noreg = str_replace('_', '/', $data['noreg']);
		$where = '';
		if ($data['is_report'] == 'No') {
		 	$cdate1 = explode("/",$data['date1']);
		 	$rdate1 = $cdate1[2]."-".$cdate1[1]."-".$cdate1[0];
		      if ($data['noreg'] != '') {
		        $where .= " AND a.noreg = '".$data['noreg']."'";
		      }
		     if($data['site'] !=''){
		      	$where .=" a.kode_pt ='".$data['site']."' AND ";
		      }
	 	}
	  // 	else
  	// 		{	
  	// 	$where .=" And noreg ='".$data['noreg']."'";
			// }	

		// if (isset($data['site']) && $data['site']!= ""){
	 //        $where .=" and kode_pt='".$data['site']."'";
	 //     }
	 //     if (isset($data['noreg']) && $data['noreg']!= ""){
	 //        $where .=" and noreg='".$data['noreg']."'";
	 //     }


		else if ($data['is_report'] == 'yes') {
	    	$cdate2 = explode("/",$data['date2']);
		 	$rdate2 = $cdate2[2]."-".$cdate2[1]."-".$cdate2[0];

		 	$cdate1 = explode("/",$data['date1']);
		 	$rdate1 = $cdate1[2]."-".$cdate1[1]."-".$cdate1[0];

		 	if (isset($data['site']) && $data['site']!= ""){
	        $where .=" and a.kode_pt='".$data['site']."'";
	     	}
	     	if (isset($data['noreg']) && $data['noreg']!= ""){
	        $where .=" and a.noreg='".$data['noreg']."'";
		      }
	 	}
	  	else
  			{	
  		$where .=" And noreg ='".$data['noreg']."'";
			}
			
	 	// echo "apa ini ";
	 	// echo $where;
	 	// die();
		$query = $this->db->query("SELECT a.*
									FROM landclearing.dana_pembebasan_detail a
									WHERE 1=1 ".$where );
		return $query->result();
	}

    public function firstlevel_perAfdelling($data){
    	$query = $this->db->query("select substring(a.kode_identitas from 1 for 2) as afdelling,
    						    a.kode_blok,
								round(a.luas::numeric,2) as luas,
								round(a.pokok::numeric) as pokok,
								round(sph::numeric) as sph,
								a.bulan_tanam ,
								a.tahun_tanam,
								to_char((a.PERIODE + INTERVAL '".$data['bulan_panen']." month'),'DD-MM-YYYY') as periode,								 
								round((c.jumlah_potensi*12)::numeric,2) as potensipertahun,
								round(c.jumlah_potensi::numeric,2) as potensiperbulan,
								round((c.jumlah_potensi/30)::numeric,2) as potensiperhari 
								from landclearing.master_blok a 
								left join 
									(select kode_identitas,kode_blok,periode_tanam,jumlah_potensi 
									from landclearing.transaksi_potensi_panen  
									where tm='".$data['tahun_panen']."' 
									group by kode_identitas,kode_blok,jumlah_potensi,periode_tanam ) 
									AS c on c.kode_identitas=a.kode_identitas and c.kode_blok=a.kode_blok 
									and c.periode_tanam=a.periode
								where a.status_proses='yes' 
								and a.kode_pt='".$data['site']."' 
								order by afdelling,(CASE WHEN a.periode IS NULL THEN 1 ELSE 0 END) DESC,a.periode asc");
   		return $query->result();
    }

    public function firstLevel_perTahun($data){
    	$where="";
    	if ($data['afdelling'] != ''){
    		$where .="substring(kode_identitas from 1 for 2) = '".$data['afdelling']."' and ";
    	}
    	$query = $this->db->query("select tahun_tanam from landclearing.master_blok 
							where ".$where." pokok <> 0
							group by tahun_tanam order by tahun_tanam");
    	return $query->result();
    }

    public function secondLevel_perTahun($data){
    	$query = $this->db->query("select c.stat_perhitungan,a.kode_blok,
								round(a.luas::numeric,2) as luas,
								round(a.pokok::numeric) as pokok,
								round(sph::numeric) as sph,
								a.bulan_tanam ,
								a.tahun_tanam,
								to_char((a.PERIODE + INTERVAL '".$data['bulan_panen']." month'),'DD-MM-YYYY') as periode,								 
								round((c.jumlah_potensi*12)::numeric,2) as potensipertahun,
								round(c.jumlah_potensi::numeric,2) as potensiperbulan,
								round((c.jumlah_potensi/30)::numeric,2) as potensiperhari, 
								a.tahun_tanam
								from landclearing.master_blok a 
								left join 
									(select kode_identitas,kode_blok,periode_tanam,jumlah_potensi,stat_perhitungan 
									from landclearing.transaksi_potensi_panen  
									where tm='".$data['tahun_panen']."' 
									group by kode_identitas,kode_blok,jumlah_potensi,periode_tanam,stat_perhitungan ) 
									AS c on c.kode_identitas=a.kode_identitas and c.kode_blok=a.kode_blok 
									and c.periode_tanam=a.periode
								where  
								a.status_proses='yes' 
								and a.kode_pt='".$data['site']."'
								and a.pokok <> 0 
								order by a.tahun_tanam asc,kode_blok asc");
   		return $query->result();
    }

    public function potensiVsRrealisasi($data){
    	$where="";
    	$where2="";
    	if ($data['afdelling'] != ''){
    		$where .="and substring(a.kode_blok from 1 for 2) = '".$data['afdelling']."'";
    		$where2 .="and substring(kode_blok from 1 for 2) = '".$data['afdelling']."'";
    	}

    	if (isset($data['kode_blok']) && $data['kode_blok']!= ""){
    		$where .="and a.kode_blok = '".$data['kode_blok']."'";
    		$where2 .="and kode_blok  = '".$data['kode_blok']."'";
    	}
    	$query = $this->db->query("select substring(a.kode_blok from 1 for 2) as afdelling,
    								a.kode_blok,round(a.luas::numeric,2) as luas,a.pokok,round(a.sph::numeric,0) as sph,a.bulan_tanam,a.tahun_tanam,
									MAX(CASE WHEN to_char(b.periode_panen,'YYYY-MM')  = '".$data['tahunRepPotensi']."-01' THEN round(b.jumlah_potensi::numeric,2) ELSE round(0,2) END) AS jan_pot,
									MAX(CASE WHEN c.bulan_trans='01' THEN round(c.panen::numeric,2) ELSE round(0,2) END) AS jan_rel,
									

									MAX(CASE WHEN to_char(b.periode_panen,'YYYY-MM')  = '".$data['tahunRepPotensi']."-02' THEN round(b.jumlah_potensi::numeric,2) ELSE round(0,2) END) AS feb_pot,
									MAX(CASE WHEN c.bulan_trans='02' THEN round(c.panen::numeric,2) ELSE round(0,2) END) AS feb_rel,

									MAX(CASE WHEN to_char(b.periode_panen,'YYYY-MM')  = '".$data['tahunRepPotensi']."-03' THEN round(b.jumlah_potensi::numeric,2) ELSE round(0,2) END) AS mar_pot,
									MAX(CASE WHEN c.bulan_trans='03' THEN round(c.panen::numeric,2) ELSE round(0,2) END) AS mar_rel,

									MAX(CASE WHEN to_char(b.periode_panen,'YYYY-MM')  = '".$data['tahunRepPotensi']."-04' THEN round(b.jumlah_potensi::numeric,2) ELSE round(0,2) END) AS apr_pot,
									MAX(CASE WHEN c.bulan_trans='04' THEN round(c.panen::numeric,2) ELSE round(0,2) END) AS apr_rel,

									MAX(CASE WHEN to_char(b.periode_panen,'YYYY-MM')  = '".$data['tahunRepPotensi']."-05' THEN round(b.jumlah_potensi::numeric,2) ELSE round(0,2) END) AS mei_pot,
									MAX(CASE WHEN c.bulan_trans='05' THEN round(c.panen::numeric,2) ELSE round(0,2) END) AS mei_rel,

									MAX(CASE WHEN to_char(b.periode_panen,'YYYY-MM')  = '".$data['tahunRepPotensi']."-06' THEN round(b.jumlah_potensi::numeric,2) ELSE round(0,2) END) AS jun_pot,
									MAX(CASE WHEN c.bulan_trans='06' THEN round(c.panen::numeric,2) ELSE round(0,2) END) AS jun_rel,

									MAX(CASE WHEN to_char(b.periode_panen,'YYYY-MM')  = '".$data['tahunRepPotensi']."-07' THEN round(b.jumlah_potensi::numeric,2) ELSE round(0,2) END) AS jul_pot,
									MAX(CASE WHEN c.bulan_trans='07' THEN round(c.panen::numeric,2) ELSE round(0,2) END) AS jul_rel,

									MAX(CASE WHEN to_char(b.periode_panen,'YYYY-MM')  = '".$data['tahunRepPotensi']."-08' THEN round(b.jumlah_potensi::numeric,2) ELSE round(0,2) END) AS agu_pot,
									MAX(CASE WHEN c.bulan_trans='08' THEN round(c.panen::numeric,2) ELSE round(0,2) END) AS agu_rel,

									MAX(CASE WHEN to_char(b.periode_panen,'YYYY-MM')  = '".$data['tahunRepPotensi']."-09' THEN round(b.jumlah_potensi::numeric,2) ELSE round(0,2) END) AS sep_pot,
									MAX(CASE WHEN c.bulan_trans='09' THEN round(c.panen::numeric,2) ELSE round(0,2) END) AS sep_rel,

									MAX(CASE WHEN to_char(b.periode_panen,'YYYY-MM')  = '".$data['tahunRepPotensi']."-10' THEN round(b.jumlah_potensi::numeric,2) ELSE round(0,2) END) AS okt_pot,
									MAX(CASE WHEN c.bulan_trans='10' THEN round(c.panen::numeric,2) ELSE round(0,2) END) AS okt_rel,

									MAX(CASE WHEN to_char(b.periode_panen,'YYYY-MM')  = '".$data['tahunRepPotensi']."-11' THEN round(b.jumlah_potensi::numeric,2) ELSE round(0,2) END) AS nov_pot,
									MAX(CASE WHEN c.bulan_trans='11' THEN round(c.panen::numeric,2) ELSE round(0,2) END) AS nov_rel,

									MAX(CASE WHEN to_char(b.periode_panen,'YYYY-MM')  = '".$data['tahunRepPotensi']."-12' THEN round(b.jumlah_potensi::numeric,2) ELSE round(0,2) END) AS des_pot,
									MAX(CASE WHEN c.bulan_trans='12' THEN round(c.panen::numeric,2) ELSE round(0,2) END) AS des_rel

									from landclearing.master_blok a
									join landclearing.transaksi_potensi_panen b on 
									b.kode_identitas=a.kode_identitas and b.kode_blok=a.kode_blok 
									and b.periode_tanam=a.periode and a.kode_pt=b.kode_pt
									left join (SELECT kode_pt, 
												       Sum(tot_panen2)                  AS panen, 
												       kode_blok, 
												       Date_part('month', tgl_register) AS bulan_trans, 
												       Date_part('year', tgl_register)  AS tahun_trans, 
												       ( '01/' 
												         || bulan_tanam 
												         || '/' 
												         || tahun_tanam )::timestamp               AS periode_tanam 
												FROM   payroll.vw_grafik_panen 
												WHERE  kode_pt = '".$data['site']."' 
												       AND Date_part('year', tgl_register) =  '".$data['tahunRepPotensi']."' ".$where2."
												GROUP  BY Date_part('month', tgl_register), 
												          Date_part('year', tgl_register), 
												          kode_pt, 
												          kode_blok, 
												          bulan_tanam, 
												          tahun_tanam  ) c on a.kode_pt=c.kode_pt
												and a.kode_blok=c.kode_blok and a.periode=c.periode_tanam
									where a.pokok <> 0
									and a.status_proses='yes'
									and a.kode_pt ='".$data['site']."'
									and to_char(b.periode_panen,'YYYY') = '".$data['tahunRepPotensi']."' ".$where."
									group by a.kode_blok,a.luas,a.pokok,a.sph,a.bulan_tanam,
									a.tahun_tanam,substring(a.kode_identitas from 1 for 2)
									order by kode_blok");
		return $query->result();
    }

     public function firstleveBio($data){
      $where="";

      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){

        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }

      if (isset($data['no_ktp']) && $data['no_ktp']!= ""){
        $where .=" and a.no_ktp='".$data['no_ktp']."'";
      }

      $query = $this->db->query("select to_char(a.tgl_lahir,'DD-MM-YYYY') as tgl_lahirx,b.nama_pt,a.*,c.foto_1,c.foto_2,c.foto_3,c.foto_4,c.ktp,c.kartu_keluarga,c.akte_nikah,c.peta
                from landclearing.master_biodata a
                left join accounting.tperusahaan b on a.kode_pt=b.kode_pt
                left join landclearing.transaksi_foto c on a.no_ktp=c.no_ktp 
                where 1=1
                ".$where);
      return $query->result();
    }

    public function firstlevelStandarMarihat($data){
		$where ='';
		if($data['kode_pt'] !=''){
			if (strlen($where) == 0){
				$where .=' where ';
			}else{
				$where .=' and ';
			}

			$where .="kode_pt ='".$data['kode_pt']."'";
		}
		$query = $this->db->query("select * from landclearing.standard_marihat ".$where ." order by umur_tahun");
		if ($query->num_rows() > 0) {
          return $query->result() ;
        }
        else{
          return false;
        }
	}

	public function jumlah_pokok($data){
    	$query = $this->db->query("select substring(a.kode_identitas from 1 for 2) as afdelling,
	    								a.kode_blok,round(a.luas::numeric,2) as luas,a.pokok,round(a.sph::numeric,0) as sph,a.bulan_tanam,a.tahun_tanam,
										MAX(CASE WHEN b.periode_tanam  <= '".$data['tahunRepPotensi']."-01-01' THEN a.pokok ELSE round(0,2) END) AS jan_pokok,
										MAX(CASE WHEN b.periode_tanam  <= '".$data['tahunRepPotensi']."-02-01' THEN a.pokok ELSE round(0,2) END) AS feb_pokok,
										MAX(CASE WHEN b.periode_tanam  <= '".$data['tahunRepPotensi']."-03-01' THEN a.pokok ELSE round(0,2) END) AS mar_pokok,									
										MAX(CASE WHEN b.periode_tanam  <= '".$data['tahunRepPotensi']."-04-01' THEN a.pokok ELSE round(0,2) END) AS apr_pokok,							
										MAX(CASE WHEN b.periode_tanam  <= '".$data['tahunRepPotensi']."-05-01' THEN a.pokok ELSE round(0,2) END) AS mei_pokok,
										MAX(CASE WHEN b.periode_tanam  <= '".$data['tahunRepPotensi']."-06-01' THEN a.pokok ELSE round(0,2) END) AS jun_pokok,
										MAX(CASE WHEN b.periode_tanam  <= '".$data['tahunRepPotensi']."-07-01' THEN a.pokok ELSE round(0,2) END) AS jul_pokok,
										MAX(CASE WHEN b.periode_tanam  <= '".$data['tahunRepPotensi']."-08-01' THEN a.pokok ELSE round(0,2) END) AS agu_pokok,
										MAX(CASE WHEN b.periode_tanam  <= '".$data['tahunRepPotensi']."-09-01' THEN a.pokok ELSE round(0,2) END) AS sep_pokok,
										MAX(CASE WHEN b.periode_tanam  <= '".$data['tahunRepPotensi']."-10-01' THEN a.pokok ELSE round(0,2) END) AS okt_pokok,
										MAX(CASE WHEN b.periode_tanam  <= '".$data['tahunRepPotensi']."-11-01' THEN a.pokok ELSE round(0,2) END) AS nov_pokok,
										MAX(CASE WHEN b.periode_tanam  <= '".$data['tahunRepPotensi']."-12-01' THEN a.pokok ELSE round(0,2) END) AS des_pokok
									from landclearing.master_blok a
									join landclearing.transaksi_potensi_panen b on 
									b.kode_identitas=a.kode_identitas and b.kode_blok=a.kode_blok 
									and b.periode_tanam=a.periode
									where a.pokok <> 0
									and a.status_proses='yes'
									and a.kode_pt ='".$data['site']."'
									and to_char(b.periode_panen,'YYYY') = '".$data['tahunRepPotensi']."'
									group by a.kode_blok,a.luas,a.pokok,a.sph,a.bulan_tanam,
									a.tahun_tanam,substring(a.kode_identitas from 1 for 2)
									order by kode_blok");
		return $query->result();
    }

    public function jumlah_luas($data){
    	$query = $this->db->query("select substring(a.kode_identitas from 1 for 2) as afdelling,
	    								a.kode_blok,round(a.luas::numeric,2) as luas,a.pokok,round(a.sph::numeric,0) as sph,a.bulan_tanam,a.tahun_tanam,
										MAX(CASE WHEN b.periode_tanam  <= '".$data['tahunRepPotensi']."-01-01' THEN a.luas ELSE round(0,2) END) AS jan_luas,
										MAX(CASE WHEN b.periode_tanam  <= '".$data['tahunRepPotensi']."-02-01' THEN a.luas ELSE round(0,2) END) AS feb_luas,
										MAX(CASE WHEN b.periode_tanam  <= '".$data['tahunRepPotensi']."-03-01' THEN a.luas ELSE round(0,2) END) AS mar_luas,									
										MAX(CASE WHEN b.periode_tanam  <= '".$data['tahunRepPotensi']."-04-01' THEN a.luas ELSE round(0,2) END) AS apr_luas,							
										MAX(CASE WHEN b.periode_tanam  <= '".$data['tahunRepPotensi']."-05-01' THEN a.luas ELSE round(0,2) END) AS mei_luas,
										MAX(CASE WHEN b.periode_tanam  <= '".$data['tahunRepPotensi']."-06-01' THEN a.luas ELSE round(0,2) END) AS jun_luas,
										MAX(CASE WHEN b.periode_tanam  <= '".$data['tahunRepPotensi']."-07-01' THEN a.luas ELSE round(0,2) END) AS jul_luas,
										MAX(CASE WHEN b.periode_tanam  <= '".$data['tahunRepPotensi']."-08-01' THEN a.luas ELSE round(0,2) END) AS agu_luas,
										MAX(CASE WHEN b.periode_tanam  <= '".$data['tahunRepPotensi']."-09-01' THEN a.luas ELSE round(0,2) END) AS sep_luas,
										MAX(CASE WHEN b.periode_tanam  <= '".$data['tahunRepPotensi']."-10-01' THEN a.luas ELSE round(0,2) END) AS okt_luas,
										MAX(CASE WHEN b.periode_tanam  <= '".$data['tahunRepPotensi']."-11-01' THEN a.luas ELSE round(0,2) END) AS nov_luas,
										MAX(CASE WHEN b.periode_tanam  <= '".$data['tahunRepPotensi']."-12-01' THEN a.luas ELSE round(0,2) END) AS des_luas
									from landclearing.master_blok a
									join landclearing.transaksi_potensi_panen b on 
									b.kode_identitas=a.kode_identitas and b.kode_blok=a.kode_blok 
									and b.periode_tanam=a.periode
									where 
									a.status_proses='yes'
									and a.kode_pt ='".$data['site']."'
									group by a.kode_blok,a.luas,a.pokok,a.sph,a.bulan_tanam,
									a.tahun_tanam,substring(a.kode_identitas from 1 for 2)
									order by kode_blok");
		return $query->result();
    }

     public function tahun_tanam($data){
    	$query = $this->db->query("select substring(a.kode_identitas from 1 for 2) as afdelling,
    								a.kode_blok,round(a.luas::numeric,2) as luas,a.pokok,round(a.sph::numeric,0) as sph,a.bulan_tanam,a.tahun_tanam,
									MAX(CASE WHEN to_char(b.periode_panen,'YYYY-MM')  = '".$data['tahunRepPotensi']."-01' THEN b.tm ELSE  CAST('-3' AS int) END) AS jan_tm,
									
									MAX(CASE WHEN to_char(b.periode_panen,'YYYY-MM')  = '".$data['tahunRepPotensi']."-02' THEN b.tm ELSE  CAST('-3' AS int) END) AS feb_tm,
									
									MAX(CASE WHEN to_char(b.periode_panen,'YYYY-MM')  = '".$data['tahunRepPotensi']."-03' THEN b.tm ELSE  CAST('-3' AS int) END) AS mar_tm,
									
									MAX(CASE WHEN to_char(b.periode_panen,'YYYY-MM')  = '".$data['tahunRepPotensi']."-04' THEN b.tm ELSE  CAST('-3' AS int) END) AS apr_tm,
									
									MAX(CASE WHEN to_char(b.periode_panen,'YYYY-MM')  = '".$data['tahunRepPotensi']."-05' THEN b.tm ELSE  CAST('-3' AS int) END) AS mei_tm,
									
									MAX(CASE WHEN to_char(b.periode_panen,'YYYY-MM')  = '".$data['tahunRepPotensi']."-06' THEN b.tm ELSE  CAST('-3' AS int) END) AS jun_tm,
									
									MAX(CASE WHEN to_char(b.periode_panen,'YYYY-MM')  = '".$data['tahunRepPotensi']."-07' THEN b.tm ELSE  CAST('-3' AS int) END) AS jul_tm,
									
									MAX(CASE WHEN to_char(b.periode_panen,'YYYY-MM')  = '".$data['tahunRepPotensi']."-08' THEN b.tm ELSE  CAST('-3' AS int) END) AS agu_tm,
									
									MAX(CASE WHEN to_char(b.periode_panen,'YYYY-MM')  = '".$data['tahunRepPotensi']."-09' THEN b.tm ELSE  CAST('-3' AS int) END) AS sep_tm,
									
									MAX(CASE WHEN to_char(b.periode_panen,'YYYY-MM')  = '".$data['tahunRepPotensi']."-10' THEN b.tm ELSE  CAST('-3' AS int) END) AS okt_tm,
									
									MAX(CASE WHEN to_char(b.periode_panen,'YYYY-MM')  = '".$data['tahunRepPotensi']."-11' THEN b.tm ELSE  CAST('-3' AS int) END) AS nov_tm,
									
									MAX(CASE WHEN to_char(b.periode_panen,'YYYY-MM')  = '".$data['tahunRepPotensi']."-12' THEN b.tm ELSE  CAST('-3' AS int) END) AS des_tm
									
									from landclearing.master_blok a
									join landclearing.transaksi_potensi_panen b on 
									b.kode_identitas=a.kode_identitas and b.kode_blok=a.kode_blok 
									and b.periode_tanam=a.periode
									where a.pokok <> 0
									and a.status_proses='yes'
									and a.kode_pt ='".$data['site']."'
									and to_char(b.periode_panen,'YYYY') = '".$data['tahunRepPotensi']."'
									group by a.kode_blok,a.luas,a.pokok,a.sph,a.bulan_tanam,
									a.tahun_tanam,substring(a.kode_identitas from 1 for 2)
									order by kode_blok");
		return $query->result();
    }

    public function firstlevelPL($data,$dataDetail){
		$where ='';
		if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
        	$where .=" and a.kode_pt='".$data['kode_pt']."'";
      	}

		if (isset($data['tgl_awal']) && $data['tgl_awal']!= "" && isset($data['tgl_akhir']) && $data['tgl_akhir']!= ""){
        	$where .=" and a.tgl_kuasa between '".$data['tgl_awal']."' and '".$data['tgl_akhir']."'";
      	}

		if (isset($data['ktp']) && $data['ktp']!= ""){
        	$where .=" and a.no_ktp='".$data['ktp']."'";
      	}

		if (isset($data['nama']) && $data['nama']!= ""){
        	$where .=" and b.nama='".$data['nama']."'";
      	}
		
		if (isset($data['persil']) && $data['persil']!= ""){
        	$where .=" and a.no_persil='".$data['persil']."'";
      	}

		if (isset($data['lokasi']) && $data['lokasi']!= ""){
        	$where .=" and a.lokasi_tanah='".$data['lokasi']."'";
      	}

		if (isset($data['desa']) && $data['desa']!= ""){
        	$where .=" and a.desa='".$data['desa']."'";
      	}
		
		if (isset($data['status']) && $data['status']!= ""){
        	$where .=" and a.status='".$data['status']."'";
      	}

		if (isset($data['kabupaten']) && $data['kabupaten']!= ""){
        	$where .=" and a.kabupaten='".$data['kabupaten']."'";
      	}

		if (isset($data['provinsi']) && $data['provinsi']!= ""){
        	$where .=" and a.provinsi='".$data['provinsi']."'";
      	}
		
		if (isset($data['blok']) && $data['blok']!= ""){
        	$where .=" and a.lokasi_1='".$data['blok']."'";
      	}

		if (isset($data['jukur']) && $data['jukur']!= ""){
        	$where .=" and a.juru_ukur='".$data['jukur']."'";
      	}

		if (isset($data['tgl_mohonawal']) && $data['tgl_awal']!= "" && isset($data['tgl_mohonakhir']) && $data['tgl_mohonakhir']!= ""){
        	$where .=" and a.tgl_mhn_ukur between '".$data['tgl_mohonawal']."' and '".$data['tgl_mohonakhir']."'";
      	}
		
		if (isset($data['bavl']) && $data['bavl']!= ""){
        	$where .=" and a.no_ba='".$data['bavl']."'";
      	}
		
		if (isset($data['tgl_bavlawal']) && $data['tgl_bavlawal']!= "" && isset($data['tgl_bavlakhir']) && $data['tgl_bavlakhir']!= ""){
        	$where .=" and a.tgl_ba between '".$data['tgl_bavlawal']."' and '".$data['tgl_bavlakhir']."'";
      	}

		if (isset($data['bapl']) && $data['bapl']!= ""){
        	$where .=" and a.no_ba_pl='".$data['bapl']."'";
      	}

		if (isset($data['tgl_baplawal']) && $data['tgl_baplawal']!= "" && isset($data['tgl_baplakhir']) && $data['tgl_baplakhir']!= ""){
        	$where .=" and a.tgl_ba_pl between '".$data['tgl_baplawal']."' and '".$data['tgl_baplakhir']."'";
      	}

		if (isset($data['mou']) && $data['mou']!= ""){
        	$where .=" and a.no_mou='".$data['mou']."'";
      	}

		if (isset($data['tgl_mouawal']) && $data['tgl_mouawal']!= "" && isset($data['tgl_mouakhir']) && $data['tgl_mouakhir']!= ""){
        	$where .=" and a.tgl_mou between '".$data['tgl_mouawal']."' and '".$data['tgl_mouakhir']."'";
      	}

		if (isset($data['tgl_spphptawal']) && $data['tgl_spphptawal']!= "" && isset($data['tgl_spphptakhir']) && $data['tgl_spphptakhir']!= ""){
        	$where .=" and a.tgl_spphpt between '".$data['tgl_spphptawal']."' and '".$data['tgl_spphptakhir']."'";
      	}

		if (isset($data['luas_inti1']) && $data['luas_inti1']!= "" && isset($data['luas_inti2']) && $data['luas_inti2']!= ""){
        	$where .=" and (a.tanah_prsh >= '".$data['luas_inti1']."' and a.tanah_prsh <='".$data['luas_inti2']."')";
      	}

		if (isset($data['tgl_sppawawal']) && $data['tgl_sppawawal']!= "" && isset($data['tgl_sppawakhir']) && $data['tgl_sppawakhir']!= ""){
        	$where .=" and a.tgl_sppaw between '".$data['tgl_sppawawal']."' and '".$data['tgl_sppawakhir']."'";
      	}

		if (isset($data['luas_plasma1']) && $data['luas_plasma1']!= "" && isset($data['luas_plasma2']) && $data['luas_plasma2']!= ""){
        	$where .=" and (a.tanah_pmilik >= '".$data['luas_plasma1']."' and a.tanah_pmilik <='".$data['luas_plasma2']."')";
      	}

		if (isset($data['tgl_bapawal']) && $data['tgl_bapawal']!= "" && isset($data['tgl_bapakhir']) && $data['tgl_bapakhir']!= ""){
        	$where .=" and a.tgl_bap between '".$data['tgl_bapawal']."' and '".$data['tgl_bapakhir']."'";
      	}

		if (isset($data['persen1']) && $data['persen1']!= "" && isset($data['persen2']) && $data['persen2']!= ""){
        	$where .=" and (a.persen_prsh >= '".$data['persen1']."' and a.persen_prsh <='".$data['persen2']."')";
      	}
		$data['optionStatus']    = $this->input->post("optionStatus");
		if (isset($data['optionStatus']) && $data['optionStatus']!= ""){
			if ($data['optionStatus'] == '1'){
				$where .=" and a.tanah_pmilik <= '0'";
			}elseif ($data['optionStatus'] == '2'){
				$where .=" and a.tanah_prsh <= '0'";
			}
        	
      	}
      	if ($dataDetail != ''){
      		$arrayTxt = implode( "','", $dataDetail['no_persil']);
      		$where .=" and a.no_persil in ('".$arrayTxt."')";
      	}

      	if (isset($data['status_bayar']) && $data['status_bayar']!= "" && $data['status_bayar'] != "3"){
        	$where .=" and d.status_bayar='".$data['status_bayar']."'";
      	}
		$query = $this->db->query("select a.kode_pt,c.nama_pt from landclearing.transaksi_check_list_heading a
									left join landclearing.master_biodata b on a.no_ktp=b.no_ktp
									left join accounting.tperusahaan c on a.kode_pt=c.kode_pt 
									left join landclearing.check_list_heading d on a.no_persil=d.no_persil
									where 1=1 and d.no_persil is not null
									".$where ." group by a.kode_pt,c.nama_pt order by a.kode_pt");
		if ($query->num_rows() > 0) {
          return $query->result() ;
        }
        else{
          return false;
        }
	}

	public function secondlevelPL($data,$dataDetail){
		$where ='';
		if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
        	$where .=" and a.kode_pt='".$data['kode_pt']."'";
      	}

		if (isset($data['tgl_awal']) && $data['tgl_awal']!= "" && isset($data['tgl_akhir']) && $data['tgl_akhir']!= ""){
        	$where .=" and a.tgl_kuasa between '".$data['tgl_awal']."' and '".$data['tgl_akhir']."'";
      	}

		if (isset($data['ktp']) && $data['ktp']!= ""){
        	$where .=" and a.no_ktp='".$data['ktp']."'";
      	}

		if (isset($data['nama']) && $data['nama']!= ""){
        	$where .=" and b.nama='".$data['nama']."'";
      	}
		
		if (isset($data['persil']) && $data['persil']!= ""){
        	$where .=" and a.no_persil='".$data['persil']."'";
      	}

		if (isset($data['lokasi']) && $data['lokasi']!= ""){
        	$where .=" and a.lokasi_tanah='".$data['lokasi']."'";
      	}

		if (isset($data['desa']) && $data['desa']!= ""){
        	$where .=" and a.desa='".$data['desa']."'";
      	}
		
		if (isset($data['status']) && $data['status']!= ""){
        	$where .=" and a.status='".$data['status']."'";
      	}

		if (isset($data['kabupaten']) && $data['kabupaten']!= ""){
        	$where .=" and a.kabupaten='".$data['kabupaten']."'";
      	}

		if (isset($data['provinsi']) && $data['provinsi']!= ""){
        	$where .=" and a.provinsi='".$data['provinsi']."'";
      	}
		
		if (isset($data['blok']) && $data['blok']!= ""){
        	$where .=" and a.lokasi_1='".$data['blok']."'";
      	}

		if (isset($data['jukur']) && $data['jukur']!= ""){
        	$where .=" and a.juru_ukur='".$data['jukur']."'";
      	}

		if (isset($data['tgl_mohonawal']) && $data['tgl_awal']!= "" && isset($data['tgl_mohonakhir']) && $data['tgl_mohonakhir']!= ""){
        	$where .=" and a.tgl_mhn_ukur between '".$data['tgl_mohonawal']."' and '".$data['tgl_mohonakhir']."'";
      	}
		
		if (isset($data['bavl']) && $data['bavl']!= ""){
        	$where .=" and a.no_ba='".$data['bavl']."'";
      	}
		
		if (isset($data['tgl_bavlawal']) && $data['tgl_bavlawal']!= "" && isset($data['tgl_bavlakhir']) && $data['tgl_bavlakhir']!= ""){
        	$where .=" and a.tgl_ba between '".$data['tgl_bavlawal']."' and '".$data['tgl_bavlakhir']."'";
      	}

		if (isset($data['bapl']) && $data['bapl']!= ""){
        	$where .=" and a.no_ba_pl='".$data['bapl']."'";
      	}

		if (isset($data['tgl_baplawal']) && $data['tgl_baplawal']!= "" && isset($data['tgl_baplakhir']) && $data['tgl_baplakhir']!= ""){
        	$where .=" and a.tgl_ba_pl between '".$data['tgl_baplawal']."' and '".$data['tgl_baplakhir']."'";
      	}

		if (isset($data['mou']) && $data['mou']!= ""){
        	$where .=" and a.no_mou='".$data['mou']."'";
      	}

		if (isset($data['tgl_mouawal']) && $data['tgl_mouawal']!= "" && isset($data['tgl_mouakhir']) && $data['tgl_mouakhir']!= ""){
        	$where .=" and a.tgl_mou between '".$data['tgl_mouawal']."' and '".$data['tgl_mouakhir']."'";
      	}

		if (isset($data['tgl_spphptawal']) && $data['tgl_spphptawal']!= "" && isset($data['tgl_spphptakhir']) && $data['tgl_spphptakhir']!= ""){
        	$where .=" and a.tgl_spphpt between '".$data['tgl_spphptawal']."' and '".$data['tgl_spphptakhir']."'";
      	}

		if (isset($data['luas_inti1']) && $data['luas_inti1']!= "" && isset($data['luas_inti2']) && $data['luas_inti2']!= ""){
        	$where .=" and (a.tanah_prsh >= '".$data['luas_inti1']."' and a.tanah_prsh <='".$data['luas_inti2']."')";
      	}

		if (isset($data['tgl_sppawawal']) && $data['tgl_sppawawal']!= "" && isset($data['tgl_sppawakhir']) && $data['tgl_sppawakhir']!= ""){
        	$where .=" and a.tgl_sppaw between '".$data['tgl_sppawawal']."' and '".$data['tgl_sppawakhir']."'";
      	}

		if (isset($data['luas_plasma1']) && $data['luas_plasma1']!= "" && isset($data['luas_plasma2']) && $data['luas_plasma2']!= ""){
        	$where .=" and (a.tanah_pmilik >= '".$data['luas_plasma1']."' and a.tanah_pmilik <='".$data['luas_plasma2']."')";
      	}

		if (isset($data['tgl_bapawal']) && $data['tgl_bapawal']!= "" && isset($data['tgl_bapakhir']) && $data['tgl_bapakhir']!= ""){
        	$where .=" and a.tgl_bap between '".$data['tgl_bapawal']."' and '".$data['tgl_bapakhir']."'";
      	}

		if (isset($data['persen1']) && $data['persen1']!= "" && isset($data['persen2']) && $data['persen2']!= ""){
        	$where .=" and (a.persen_prsh >= '".$data['persen1']."' and a.persen_prsh <='".$data['persen2']."')";
      	}
		$data['optionStatus']    = $this->input->post("optionStatus");
		if (isset($data['optionStatus']) && $data['optionStatus']!= ""){
			if ($data['optionStatus'] == '1'){
				$where .=" and a.tanah_pmilik <= '0'";
			}elseif ($data['optionStatus'] == '2'){
				$where .=" and a.tanah_prsh <= '0'";
			}
        	
      	}
      	if ($dataDetail != ''){
      		$arrayTxt = implode( "','", $dataDetail['no_persil']);
      		$where .=" and a.no_persil in ('".$arrayTxt."')";
      	}

      	if (isset($data['status_bayar']) && $data['status_bayar']!= "" && $data['status_bayar']!= "3"){
        	$where .=" and d.status_bayar='".$data['status_bayar']."'";
      	}
		$query = $this->db->query(" select a.kode_pt,a.kecamatan from landclearing.transaksi_check_list_heading a
									left join landclearing.master_biodata b on a.no_ktp=b.no_ktp
									left join accounting.tperusahaan c on a.kode_pt=c.kode_pt 
									left join landclearing.check_list_heading d on a.no_persil=d.no_persil
									where 1=1 and d.no_persil is not null
									".$where ." group by a.kode_pt,a.kecamatan order by a.kecamatan");
		if ($query->num_rows() > 0) {
          return $query->result() ;
        }
        else{
          return false;
        }
	}

	public function thirdlevelPL($data,$dataDetail){
		$where ='';
		if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
        	$where .=" and a.kode_pt='".$data['kode_pt']."'";
      	}

		if (isset($data['tgl_awal']) && $data['tgl_awal']!= "" && isset($data['tgl_akhir']) && $data['tgl_akhir']!= ""){
        	$where .=" and a.tgl_kuasa between '".$data['tgl_awal']."' and '".$data['tgl_akhir']."'";
      	}

		if (isset($data['ktp']) && $data['ktp']!= ""){
        	$where .=" and a.no_ktp='".$data['ktp']."'";
      	}

		if (isset($data['nama']) && $data['nama']!= ""){
        	$where .=" and b.nama='".$data['nama']."'";
      	}
		
		if (isset($data['persil']) && $data['persil']!= ""){
        	$where .=" and a.no_persil='".$data['persil']."'";
      	}

		if (isset($data['lokasi']) && $data['lokasi']!= ""){
        	$where .=" and a.lokasi_tanah='".$data['lokasi']."'";
      	}

		if (isset($data['desa']) && $data['desa']!= ""){
        	$where .=" and a.desa='".$data['desa']."'";
      	}
		
		if (isset($data['status']) && $data['status']!= ""){
        	$where .=" and a.status='".$data['status']."'";
      	}

		if (isset($data['kabupaten']) && $data['kabupaten']!= ""){
        	$where .=" and a.kabupaten='".$data['kabupaten']."'";
      	}

		if (isset($data['provinsi']) && $data['provinsi']!= ""){
        	$where .=" and a.provinsi='".$data['provinsi']."'";
      	}
		
		if (isset($data['blok']) && $data['blok']!= ""){
        	$where .=" and a.lokasi_1='".$data['blok']."'";
      	}

		if (isset($data['jukur']) && $data['jukur']!= ""){
        	$where .=" and a.juru_ukur='".$data['jukur']."'";
      	}

		if (isset($data['tgl_mohonawal']) && $data['tgl_awal']!= "" && isset($data['tgl_mohonakhir']) && $data['tgl_mohonakhir']!= ""){
        	$where .=" and a.tgl_mhn_ukur between '".$data['tgl_mohonawal']."' and '".$data['tgl_mohonakhir']."'";
      	}
		
		if (isset($data['bavl']) && $data['bavl']!= ""){
        	$where .=" and a.no_ba='".$data['bavl']."'";
      	}
		
		if (isset($data['tgl_bavlawal']) && $data['tgl_bavlawal']!= "" && isset($data['tgl_bavlakhir']) && $data['tgl_bavlakhir']!= ""){
        	$where .=" and a.tgl_ba between '".$data['tgl_bavlawal']."' and '".$data['tgl_bavlakhir']."'";
      	}

		if (isset($data['bapl']) && $data['bapl']!= ""){
        	$where .=" and a.no_ba_pl='".$data['bapl']."'";
      	}

		if (isset($data['tgl_baplawal']) && $data['tgl_baplawal']!= "" && isset($data['tgl_baplakhir']) && $data['tgl_baplakhir']!= ""){
        	$where .=" and a.tgl_ba_pl between '".$data['tgl_baplawal']."' and '".$data['tgl_baplakhir']."'";
      	}

		if (isset($data['mou']) && $data['mou']!= ""){
        	$where .=" and a.no_mou='".$data['mou']."'";
      	}

		if (isset($data['tgl_mouawal']) && $data['tgl_mouawal']!= "" && isset($data['tgl_mouakhir']) && $data['tgl_mouakhir']!= ""){
        	$where .=" and a.tgl_mou between '".$data['tgl_mouawal']."' and '".$data['tgl_mouakhir']."'";
      	}

		if (isset($data['tgl_spphptawal']) && $data['tgl_spphptawal']!= "" && isset($data['tgl_spphptakhir']) && $data['tgl_spphptakhir']!= ""){
        	$where .=" and a.tgl_spphpt between '".$data['tgl_spphptawal']."' and '".$data['tgl_spphptakhir']."'";
      	}

		if (isset($data['luas_inti1']) && $data['luas_inti1']!= "" && isset($data['luas_inti2']) && $data['luas_inti2']!= ""){
        	$where .=" and (a.tanah_prsh >= '".$data['luas_inti1']."' and a.tanah_prsh <='".$data['luas_inti2']."')";
      	}

		if (isset($data['tgl_sppawawal']) && $data['tgl_sppawawal']!= "" && isset($data['tgl_sppawakhir']) && $data['tgl_sppawakhir']!= ""){
        	$where .=" and a.tgl_sppaw between '".$data['tgl_sppawawal']."' and '".$data['tgl_sppawakhir']."'";
      	}

		if (isset($data['luas_plasma1']) && $data['luas_plasma1']!= "" && isset($data['luas_plasma2']) && $data['luas_plasma2']!= ""){
        	$where .=" and (a.tanah_pmilik >= '".$data['luas_plasma1']."' and a.tanah_pmilik <='".$data['luas_plasma2']."')";
      	}

		if (isset($data['tgl_bapawal']) && $data['tgl_bapawal']!= "" && isset($data['tgl_bapakhir']) && $data['tgl_bapakhir']!= ""){
        	$where .=" and a.tgl_bap between '".$data['tgl_bapawal']."' and '".$data['tgl_bapakhir']."'";
      	}

		if (isset($data['persen1']) && $data['persen1']!= "" && isset($data['persen2']) && $data['persen2']!= ""){
        	$where .=" and (a.persen_prsh >= '".$data['persen1']."' and a.persen_prsh <='".$data['persen2']."')";
      	}
		$data['optionStatus']    = $this->input->post("optionStatus");
		if (isset($data['optionStatus']) && $data['optionStatus']!= ""){
			if ($data['optionStatus'] == '1'){
				$where .=" and a.tanah_pmilik <= '0'";
			}elseif ($data['optionStatus'] == '2'){
				$where .=" and a.tanah_prsh <= '0'";
			}
        	
      	}
      	if ($dataDetail != ''){
      		$arrayTxt = implode( "','", $dataDetail['no_persil']);
      		$where .=" and a.no_persil in ('".$arrayTxt."')";
      	}
      	if (isset($data['status_bayar']) && $data['status_bayar']!= "" && $data['status_bayar']!= "3"){
        	$where .=" and d.status_bayar='".$data['status_bayar']."'";
      	}
		$query = $this->db->query(" select a.kode_pt,a.desa,a.kecamatan from landclearing.transaksi_check_list_heading a
									left join landclearing.master_biodata b on a.no_ktp=b.no_ktp
									left join accounting.tperusahaan c on a.kode_pt=c.kode_pt 
									left join landclearing.check_list_heading d on a.no_persil=d.no_persil and a.kode_pt=d.kode_pt
									where 1=1 and d.no_persil is not null
									".$where ." group by a.kode_pt,a.desa,a.kecamatan order by a.desa");
		if ($query->num_rows() > 0) {
          return $query->result() ;
        }
        else{
          return false;
        }
	}

	public function fourthlevelPL($data,$dataDetail){
		$where ='';
		if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
        	$where .=" and a.kode_pt='".$data['kode_pt']."'";
      	}

		if (isset($data['tgl_awal']) && $data['tgl_awal']!= "" && isset($data['tgl_akhir']) && $data['tgl_akhir']!= ""){
        	$where .=" and a.tgl_kuasa between '".$data['tgl_awal']."' and '".$data['tgl_akhir']."'";
      	}

		if (isset($data['ktp']) && $data['ktp']!= ""){
        	$where .=" and a.no_ktp='".$data['ktp']."'";
      	}

		if (isset($data['nama']) && $data['nama']!= ""){
        	$where .=" and b.nama='".$data['nama']."'";
      	}
		
		if (isset($data['persil']) && $data['persil']!= ""){
        	$where .=" and a.no_persil='".$data['persil']."'";
      	}

		if (isset($data['lokasi']) && $data['lokasi']!= ""){
        	$where .=" and a.lokasi_tanah='".$data['lokasi']."'";
      	}

		if (isset($data['desa']) && $data['desa']!= ""){
        	$where .=" and a.desa='".$data['desa']."'";
      	}
		
		if (isset($data['status']) && $data['status']!= ""){
        	$where .=" and a.status='".$data['status']."'";
      	}

		if (isset($data['kabupaten']) && $data['kabupaten']!= ""){
        	$where .=" and a.kabupaten='".$data['kabupaten']."'";
      	}

		if (isset($data['provinsi']) && $data['provinsi']!= ""){
        	$where .=" and a.provinsi='".$data['provinsi']."'";
      	}
		
		if (isset($data['blok']) && $data['blok']!= ""){
        	$where .=" and a.lokasi_1='".$data['blok']."'";
      	}

		if (isset($data['jukur']) && $data['jukur']!= ""){
        	$where .=" and a.juru_ukur='".$data['jukur']."'";
      	}

		if (isset($data['tgl_mohonawal']) && $data['tgl_awal']!= "" && isset($data['tgl_mohonakhir']) && $data['tgl_mohonakhir']!= ""){
        	$where .=" and a.tgl_mhn_ukur between '".$data['tgl_mohonawal']."' and '".$data['tgl_mohonakhir']."'";
      	}
		
		if (isset($data['bavl']) && $data['bavl']!= ""){
        	$where .=" and a.no_ba='".$data['bavl']."'";
      	}
		
		if (isset($data['tgl_bavlawal']) && $data['tgl_bavlawal']!= "" && isset($data['tgl_bavlakhir']) && $data['tgl_bavlakhir']!= ""){
        	$where .=" and a.tgl_ba between '".$data['tgl_bavlawal']."' and '".$data['tgl_bavlakhir']."'";
      	}

		if (isset($data['bapl']) && $data['bapl']!= ""){
        	$where .=" and a.no_ba_pl='".$data['bapl']."'";
      	}

		if (isset($data['tgl_baplawal']) && $data['tgl_baplawal']!= "" && isset($data['tgl_baplakhir']) && $data['tgl_baplakhir']!= ""){
        	$where .=" and a.tgl_ba_pl between '".$data['tgl_baplawal']."' and '".$data['tgl_baplakhir']."'";
      	}

		if (isset($data['mou']) && $data['mou']!= ""){
        	$where .=" and a.no_mou='".$data['mou']."'";
      	}

		if (isset($data['tgl_mouawal']) && $data['tgl_mouawal']!= "" && isset($data['tgl_mouakhir']) && $data['tgl_mouakhir']!= ""){
        	$where .=" and a.tgl_mou between '".$data['tgl_mouawal']."' and '".$data['tgl_mouakhir']."'";
      	}

		if (isset($data['tgl_spphptawal']) && $data['tgl_spphptawal']!= "" && isset($data['tgl_spphptakhir']) && $data['tgl_spphptakhir']!= ""){
        	$where .=" and a.tgl_spphpt between '".$data['tgl_spphptawal']."' and '".$data['tgl_spphptakhir']."'";
      	}

		if (isset($data['luas_inti1']) && $data['luas_inti1']!= "" && isset($data['luas_inti2']) && $data['luas_inti2']!= ""){
        	$where .=" and (a.tanah_prsh >= '".$data['luas_inti1']."' and a.tanah_prsh <='".$data['luas_inti2']."')";
      	}

		if (isset($data['tgl_sppawawal']) && $data['tgl_sppawawal']!= "" && isset($data['tgl_sppawakhir']) && $data['tgl_sppawakhir']!= ""){
        	$where .=" and a.tgl_sppaw between '".$data['tgl_sppawawal']."' and '".$data['tgl_sppawakhir']."'";
      	}

		if (isset($data['luas_plasma1']) && $data['luas_plasma1']!= "" && isset($data['luas_plasma2']) && $data['luas_plasma2']!= ""){
        	$where .=" and (a.tanah_pmilik >= '".$data['luas_plasma1']."' and a.tanah_pmilik <='".$data['luas_plasma2']."')";
      	}

		if (isset($data['tgl_bapawal']) && $data['tgl_bapawal']!= "" && isset($data['tgl_bapakhir']) && $data['tgl_bapakhir']!= ""){
        	$where .=" and a.tgl_bap between '".$data['tgl_bapawal']."' and '".$data['tgl_bapakhir']."'";
      	}

		if (isset($data['persen1']) && $data['persen1']!= "" && isset($data['persen2']) && $data['persen2']!= ""){
        	$where .=" and (a.persen_prsh >= '".$data['persen1']."' and a.persen_prsh <='".$data['persen2']."')";
      	}
		$data['optionStatus']    = $this->input->post("optionStatus");
		if (isset($data['optionStatus']) && $data['optionStatus']!= "" ){
			if ($data['optionStatus'] == '1'){
				$where .=" and a.tanah_pmilik <= '0'";
			}elseif ($data['optionStatus'] == '2'){
				$where .=" and a.tanah_prsh <= '0'";
			}
        	
      	}

      	if ($dataDetail != ''){
      		$arrayTxt = implode( "','", $dataDetail['no_persil']);
      		$where .=" and a.no_persil in ('".$arrayTxt."')";
      	}
      	if (isset($data['status_bayar']) && $data['status_bayar']!= "" && $data['status_bayar']!= "3"){
        	$where .=" and d.status_bayar='".$data['status_bayar']."'";
      	}
		$query = $this->db->query(" select a.*,b.nama,b.alamat_1,b.alamat_2,b.pekerjaan,to_char(a.tgl_kuasa,'DD/MM/YYYY') as tgl_pembebasan,d.nomer_berkas
									,d.status_bayar,to_char(a.tgl_bap,'DD/MM/YYYY') as tanggal_bap from landclearing.transaksi_check_list_heading a
									left join landclearing.master_biodata b on a.no_ktp=b.no_ktp and a.kode_pt=b.kode_pt
									left join accounting.tperusahaan c on a.kode_pt=c.kode_pt 
									left join landclearing.check_list_heading d on a.no_persil=d.no_persil and a.kode_pt=d.kode_pt
						

									where 1=1  and d.no_persil is not null
									".$where ."order by a.kode_pt");
		if ($query->num_rows() > 0) {
          return $query->result() ;
        }
        else{
          return false;
        }
	}


	public function model_laporan_pembebasan($param){
		$query = $this->db->query("SELECT 
									a.kode_pt,
									e.nama_pt,
									a.no_persil,
									a.no_ktp,
									f.nama,
									b.luas_tanah,
									b.total_harga_tanah,
									b.tanah_prsh,
									b.persen_prsh,
									b.tanah_pmilik,
									b.persen_pmilik,
									b.total_dibayar,
									b.kata_dibayar,
									b.lokasi_tanah,
									b.desa,
									b.kecamatan,
									b.kabupaten,
									b.provinsi,
									b.status,
									b.vegetasi
									FROM landclearing.check_list_heading a
									INNER join landclearing.transaksi_check_list_heading b ON a.kode_pt=b.kode_pt AND a.no_persil = b.no_persil AND a.no_ktp = b.no_ktp
									INNER join accounting.tperusahaan e on a.kode_pt=e.kode_pt
									LEFT join landclearing.master_biodata f on a.no_ktp =f.no_ktp

									WHERE a.kode_pt = '".$param['k_pt']."'
									AND a.no_ktp = '".$param['ktp']."'
									AND a.no_persil = '".$param['k_persil']."'");
		if ($query->num_rows() > 0) {
          return $query->result() ;
        }else{
          return false;
        }
	}

	public function model_laporan_pembebasan_detail($param){
		$query = $this->db->query("SELECT
									a.kode_check_list,
									b.keterangan_check_list,
									a.status 
									FROM landclearing.transaksi_check_list a
									INNER JOIN landclearing.master_check_list b ON a.kode_pt = b.kode_pt AND a.kode_check_list=b.kode_check_list 
									WHERE a.kode_pt = '".$param['k_pt']."'
									AND a.no_persil = '".$param['k_persil']."'");
		if ($query->num_rows() > 0) {
          return $query->result() ;
        }else{
          return false;
        }
	}

	public function model_laporan_pembebasan_belum($param){
		$query = $this->db->query("SELECT
									a.no_ktp,
									b.nama,
									a.no_persil 
									FROM landclearing.check_list_heading a
									LEFT join landclearing.master_biodata b on a.no_ktp = b.no_ktp
									WHERE a.flag = '1'");
		if ($query->num_rows() > 0) {
          return $query->result() ;
        }else{
          return false;
        }
	}

	public function model_laporan_pembebasan_ndetail($param){
		$query = $this->db->query("SELECT
									a.no_ktp,
									b.nama,
									a.no_persil 
									FROM landclearing.check_list_heading a
									LEFT join landclearing.master_biodata b on a.no_ktp = b.no_ktp
									WHERE no_persil NOT IN(
										SELECT
										no_persil 
											FROM landclearing.transaksi_check_list_heading 
									)");
		if ($query->num_rows() > 0) {
          return $query->result() ;
        }else{
          return false;
        }
	}

	public function potensiVsRrealisasiTM($data){
    	$where="";
    	$where2="";
    	if ($data['afdelling'] != ''){
    		$where .="and substring(a.kode_blok from 1 for 2) = '".$data['afdelling']."'";
    		$where2 .="and substring(kode_blok from 1 for 2) = '".$data['afdelling']."'";
    	}

    	if (isset($data['kode_blok']) && $data['kode_blok']!= ""){
    		$where .="and a.kode_blok = '".$data['kode_blok']."'";
    		$where2 .="and kode_blok  = '".$data['kode_blok']."'";
    	}
    	$query = $this->db->query("SELECT    substring(a.kode_blok from 1 FOR 2) AS afdelling, 
									            a.kode_blok, b.tm,
									          	round(a.luas::numeric,2) AS luas, 
									            a.pokok, 
									            round(a.sph::numeric,0) AS sph, 
									            a.bulan_tanam, 
									            a.tahun_tanam,												
												MAX(CASE WHEN to_char(b.periode_panen,'MM')  = '01' THEN COALESCE(round(b.jumlah_potensi::numeric,2),0) ELSE round(0,2) END) AS jan_pot,
												MAX(CASE WHEN to_char(b.periode_panen,'MM')  = '02' THEN COALESCE(round(b.jumlah_potensi::numeric,2),0) ELSE round(0,2) END) AS feb_pot,
												MAX(CASE WHEN to_char(b.periode_panen,'MM')  = '03' THEN COALESCE(round(b.jumlah_potensi::numeric,2),0) ELSE round(0,2) END) AS mar_pot,
												MAX(CASE WHEN to_char(b.periode_panen,'MM')  = '04' THEN COALESCE(round(b.jumlah_potensi::numeric,2),0) ELSE round(0,2) END) AS apr_pot,
												MAX(CASE WHEN to_char(b.periode_panen,'MM')  = '05' THEN COALESCE(round(b.jumlah_potensi::numeric,2),0) ELSE round(0,2) END) AS mei_pot,
												MAX(CASE WHEN to_char(b.periode_panen,'MM')  = '06' THEN COALESCE(round(b.jumlah_potensi::numeric,2),0) ELSE round(0,2) END) AS jun_pot,
												MAX(CASE WHEN to_char(b.periode_panen,'MM')  = '07' THEN COALESCE(round(b.jumlah_potensi::numeric,2),0) ELSE round(0,2) END) AS jul_pot,
												MAX(CASE WHEN to_char(b.periode_panen,'MM')  = '08' THEN COALESCE(round(b.jumlah_potensi::numeric,2),0) ELSE round(0,2) END) AS agu_pot,
												MAX(CASE WHEN to_char(b.periode_panen,'MM')  = '09' THEN COALESCE(round(b.jumlah_potensi::numeric,2),0) ELSE round(0,2) END) AS sep_pot,
												MAX(CASE WHEN to_char(b.periode_panen,'MM')  = '10' THEN COALESCE(round(b.jumlah_potensi::numeric,2),0) ELSE round(0,2) END) AS okt_pot,
												MAX(CASE WHEN to_char(b.periode_panen,'MM')  = '11' THEN COALESCE(round(b.jumlah_potensi::numeric,2),0) ELSE round(0,2) END) AS nov_pot,
												MAX(CASE WHEN to_char(b.periode_panen,'MM')  = '12' THEN COALESCE(round(b.jumlah_potensi::numeric,2),0) ELSE round(0,2) END) AS des_pot,
												MAX(CASE WHEN c.bulan_trans  = '1' THEN COALESCE(round(c.panen::numeric,2),0) ELSE round(0,2) END) AS jan_rel,
												MAX(CASE WHEN c.bulan_trans  = '2' THEN COALESCE(round(c.panen::numeric,2),0) ELSE round(0,2) END) AS feb_rel,
												MAX(CASE WHEN c.bulan_trans  = '3' THEN COALESCE(round(c.panen::numeric,2),0) ELSE round(0,2) END) AS mar_rel,
												MAX(CASE WHEN c.bulan_trans  = '4' THEN COALESCE(round(c.panen::numeric,2),0) ELSE round(0,2) END) AS apr_rel,
												MAX(CASE WHEN c.bulan_trans  = '5' THEN COALESCE(round(c.panen::numeric,2),0) ELSE round(0,2) END) AS mei_rel,
												MAX(CASE WHEN c.bulan_trans  = '6' THEN COALESCE(round(c.panen::numeric,2),0) ELSE round(0,2) END) AS jun_rel,
												MAX(CASE WHEN c.bulan_trans  = '7' THEN COALESCE(round(c.panen::numeric,2),0) ELSE round(0,2) END) AS jul_rel,
												MAX(CASE WHEN c.bulan_trans  = '8' THEN COALESCE(round(c.panen::numeric,2),0) ELSE round(0,2) END) AS agu_rel,
												MAX(CASE WHEN c.bulan_trans  = '9' THEN COALESCE(round(c.panen::numeric,2),0) ELSE round(0,2) END) AS sep_rel,
												MAX(CASE WHEN c.bulan_trans  = '10' THEN COALESCE(round(c.panen::numeric,2),0) ELSE round(0,2) END) AS okt_rel,
												MAX(CASE WHEN c.bulan_trans  = '11' THEN COALESCE(round(c.panen::numeric,2),0) ELSE round(0,2) END) AS nov_rel,
												MAX(CASE WHEN c.bulan_trans  = '12' THEN COALESCE(round(c.panen::numeric,2),0) ELSE round(0,2) END) AS des_rel
										FROM      landclearing.master_blok a 
										JOIN      landclearing.transaksi_potensi_panen b 
										ON        b.kode_identitas=a.kode_identitas 
										AND       b.kode_blok=a.kode_blok 
										AND       b.periode_tanam=a.periode 
										AND       a.kode_pt=b.kode_pt 
										LEFT JOIN 
										          ( 
										                   SELECT   kode_pt, 
										                            sum(tot_panen2) AS panen, 
										                            kode_blok, 
										                            date_part('month', tgl_register) AS bulan_trans, 
										                            date_part('year', tgl_register)  AS tahun_trans, 
										                            ( '01/' 
										                                     || bulan_tanam 
										                                     || '/' 
										                                     || tahun_tanam )::timestamp AS periode_tanam 
										                   FROM     payroll.vw_grafik_panen 
										                   WHERE    kode_pt = '".$data['site']."' 
										                   AND      date_part('year', tgl_register) = '".$data['tahunRepPotensi']."' 
										                   GROUP BY date_part('month', tgl_register), 
										                            date_part('year', tgl_register), 
										                            kode_pt, 
										                            kode_blok, 
										                            bulan_tanam, 
										                            tahun_tanam ) c 
										ON        a.kode_pt=c.kode_pt 
										AND       a.kode_blok=c.kode_blok 
										AND       a.periode=c.periode_tanam and date_part('month', b.periode_panen)=c.bulan_trans and date_part('year', b.periode_panen)=c.tahun_trans
										WHERE     a.pokok <> 0 
										AND       a.status_proses='yes' 
										AND       a.kode_pt ='".$data['site']."' 
										AND       to_char(b.periode_panen,'YYYY') = '".$data['tahunRepPotensi']."' 
										GROUP BY  a.kode_blok, 
										          a.luas, 
										          a.pokok, 
										          a.sph, 
										          a.bulan_tanam, 
										          a.tahun_tanam, 
															b.tm
										ORDER BY  b.tm,kode_blok");
		return $query->result();
    }
	
	public function groupTM($data){
    	$where="";
    	if ($data['afdelling'] != ''){
    		$where .="and substring(b.kode_blok from 1 for 2) = '".$data['afdelling']."'";
    	}
    	$query = $this->db->query("SELECT    b.tm
									FROM      landclearing.master_blok a 
									JOIN      landclearing.transaksi_potensi_panen b 
									ON        b.kode_identitas=a.kode_identitas 
									AND       b.kode_blok=a.kode_blok 
									AND       b.periode_tanam=a.periode 
									AND       a.kode_pt=b.kode_pt 
									WHERE     a.pokok <> 0 
									AND       a.status_proses='yes' 
									AND       a.kode_pt ='".$data['site']."' 
									AND       to_char(b.periode_panen,'YYYY') = '".$data['tahunRepPotensi']."' ".$where."
									GROUP BY  
									b.tm
									ORDER BY  b.tm");
    	
    	return $query->result();
    }



}