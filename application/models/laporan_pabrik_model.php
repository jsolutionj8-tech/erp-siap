<?php

Class Laporan_pabrik_model extends CI_Model {

	public function firstLevelSM($data){
      $where="";

      if (isset($data['no_asset']) && $data['no_asset']!= ""){
        
          $where .=" and a.no_asset='".$data['no_asset']."'";

      }
      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){

        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }
     
      $query = $this->db->query("select a.kode_pt,a.no_asset,a.nama_alat,a.status from pabrik.setup_mesin_heading a where a.bagian='4' ".$where);
      return $query->result();
    }

    public function secondLevelSM($data){
      $where="";

      if (isset($data['no_asset']) && $data['no_asset']!= ""){
        
          $where .=" and a.no_asset='".$data['no_asset']."'";

      }
      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){

        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }
     
      $query = $this->db->query("select a.*,to_char(a.mulai,'DD/MM/YYYY') as tgl_mulai,
      							to_char(a.tanggal_plan,'DD/MM/YYYY') as tgl_akhir,b.nama_maintenance,c.keterangan as nama_kerja
      							 from pabrik.setup_mesin_detail a 
      							 left join pabrik.setup_maintenance b on a.kode_maintenance = b.kode_maintenance
      							 and a.kode_pt=b.kode_pt and a.bagian=b.bagian
      							 left join pabrik.setup_pekerja c on a.kode_kerja=c.kode_kerja
      							 where a.bagian='4' ".$where);
      return $query->result();
    }

    public function firstLevelTOB($data){
      $where="";

      if (isset($data['no_asset']) && $data['no_asset']!= ""){
        
          $where .=" and a.no_asset='".$data['no_asset']."'";

      }
      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){

        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }
      if (isset($data['kode_skb']) && $data['kode_skb']!= ""){

        $where .=" and a.no_fpb='".$data['kode_skb']."'";
      }
      if (isset($data['tanggal']) && $data['tanggal']!= ""){

        $where .=" and a.tgl_transaksi='".$data['tanggal']."'";
      }
     
      $query = $this->db->query("select a.kode_pt,a.no_asset,b.nama_barang 
      							from pabrik.transaksi_oil_bbm a 
      							left join ( select kode_pt,kode_barcode,nama_barang  from inventory.master_barang_asset group by kode_pt,kode_barcode,nama_barang) 
								b on a.kode_pt=b.kode_pt and a.no_asset=b.kode_barcode 
								where 1=1 ".$where." group by a.kode_pt,a.no_asset,b.nama_barang");
      return $query->result();
    }

    public function secondLevelTOB($data){
    	$where="";

      if (isset($data['no_asset']) && $data['no_asset']!= ""){
        
          $where .=" and a.no_asset='".$data['no_asset']."'";

      }
      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){

        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }
      if (isset($data['kode_skb']) && $data['kode_skb']!= ""){

        $where .=" and a.no_fpb='".$data['kode_skb']."'";
      }
      if (isset($data['tanggal']) && $data['tanggal']!= ""){

        $where .=" and a.tgl_transaksi='".$data['tanggal']."'";
      }
     
      $query = $this->db->query("select a.kode_pt,a.no_asset,b.nama_barang ,c.nama_barang as nama_jenis,d.keterangan,
      							to_char(a.tgl_transaksi,'DD/MM/YYYY') as tgl_transaksi,a.hm,a.jumlah,a.kode_oil
      							from pabrik.transaksi_oil_bbm a 
      							left join ( select kode_pt,kode_barcode,nama_barang  from inventory.master_barang_asset group by  kode_pt,kode_barcode,nama_barang) 
								b on a.kode_pt=b.kode_pt and a.no_asset=b.kode_barcode 
								left join ( select kode_pt,kode_barcode,nama_barang  from inventory.master_barang group by kode_pt,kode_barcode,nama_barang) 
								c on a.kode_pt=c.kode_pt and a.jenis=c.kode_barcode 
								left join pabrik.setup_oil_bbm d on a.kode_pt=d.kode_pt and a.kode_oil = d.kode_oil
								where 1=1 ".$where);
      return $query->result();	

    }
    public function firstLevelMaintenance($data){
      $where="";

      if (isset($data['kode_asset']) && $data['kode_asset']!= ""){
        
          $where .=" and a.no_asset='".$data['kode_asset']."'";

      }
      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){

        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }

      if (isset($data['kode_maintain1']) && $data['kode_maintain1']!= "" && isset($data['kode_maintain2']) && $data['kode_maintain2']!= ""){
        $where .=" and a.kode_maintenance >='".$data['kode_maintain1']."' and a.kode_maintenance <='".$data['kode_maintain2']."'";
      }
      $kalender= CAL_GREGORIAN;
      $bulan = $data['bulan'];
      $tahun = $data['tahun'];
      $hari = cal_days_in_month($kalender, $bulan, $tahun);

      if (isset($data['bulan']) && $data['bulan']!= "" && isset($data['tahun']) && $data['tahun']!= ""){

        $where .=" and a.tanggal_plan >= '01/".$data['bulan']."/".$data['tahun']."' and  a.tanggal_plan <= '".$hari."/".$data['bulan']."/".$data['tahun']."'";
      }      
      $query = $this->db->query("select a.kode_pt,a.no_asset,a.nama_alat from pabrik.setup_plan_maintenance a where a.bagian='4' ".$where
                                ." group by a.kode_pt,a.no_asset,a.nama_alat");
      return $query->result();
    }

    public function secondLevelMaintenance($data){
      $where="";

      if (isset($data['kode_asset']) && $data['kode_asset']!= ""){
        
          $where .=" and a.no_asset='".$data['kode_asset']."'";

      }
      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){

        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }

      if (isset($data['kode_maintain1']) && $data['kode_maintain1']!= "" && isset($data['kode_maintain2']) && $data['kode_maintain2']!= ""){
        $where .=" and a.kode_maintenance >='".$data['kode_maintain1']."' and a.kode_maintenance <='".$data['kode_maintain2']."'";
      }
      $kalender= CAL_GREGORIAN;
      $bulan = $data['bulan'];
      $tahun = $data['tahun'];
      $hari = cal_days_in_month($kalender, $bulan, $tahun);

      if (isset($data['bulan']) && $data['bulan']!= "" && isset($data['tahun']) && $data['tahun']!= ""){

        $where .=" and a.tanggal_plan >= '01/".$data['bulan']."/".$data['tahun']."' and  a.tanggal_plan <= '".$hari."/".$data['bulan']."/".$data['tahun']."'";
      }      
      $query = $this->db->query("select a.kode_pt,a.no_asset,a.nama_alat,b.nama_maintenance,a.kode_maintenance,c.periode
                                from pabrik.setup_plan_maintenance a 
                                left join pabrik.setup_maintenance b on a.kode_pt=b.kode_pt and a.kode_maintenance=b.kode_maintenance and a.bagian=b.bagian
                                left join pabrik.setup_mesin_detail c on a.kode_pt=c.kode_pt and a.no_asset=c.no_asset and a.kode_maintenance=c.kode_maintenance and a.bagian=c.bagian
                                where a.bagian='4' ".$where."
                                group by a.kode_pt,a.no_asset,a.nama_alat,b.nama_maintenance,a.kode_maintenance,c.periode
                                ");

      return $query->result();
    }

    public function thirdLevelMaintenance($data){
      $where="";

      if (isset($data['kode_asset']) && $data['kode_asset']!= ""){
        
          $where .=" and a.no_asset='".$data['kode_asset']."'";

      }
      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){

        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }

      if (isset($data['kode_maintain1']) && $data['kode_maintain1']!= "" && isset($data['kode_maintain2']) && $data['kode_maintain2']!= ""){
        $where .=" and a.kode_maintenance >='".$data['kode_maintain1']."' and a.kode_maintenance <='".$data['kode_maintain2']."'";
      }
      $kalender= CAL_GREGORIAN;
      $bulan = $data['bulan'];
      $tahun = $data['tahun'];
      $hari = cal_days_in_month($kalender, $bulan, $tahun);

      if (isset($data['bulan']) && $data['bulan']!= "" && isset($data['tahun']) && $data['tahun']!= ""){

        $where .=" and a.tanggal_plan >= '01/".$data['bulan']."/".$data['tahun']."' and  a.tanggal_plan <= '".$hari."/".$data['bulan']."/".$data['tahun']."'";
      }      
      $query = $this->db->query("select a.kode_pt,a.no_asset,a.nama_alat,b.nama_maintenance,a.kode_maintenance,c.periode,
                                to_char(a.tanggal_plan,'DD/MM/YYYY') as tgl_plan ,a.status,a.time,a.kode_prioritas,c.time as time_plan
                                from pabrik.setup_plan_maintenance a 
                                left join pabrik.setup_maintenance b on a.kode_pt=b.kode_pt and a.kode_maintenance=b.kode_maintenance and a.bagian=b.bagian
                                left join pabrik.setup_mesin_detail c on a.kode_pt=c.kode_pt and a.no_asset=c.no_asset and a.kode_maintenance=c.kode_maintenance
                                where a.bagian='4' ".$where."
                               ");

      return $query->result();
    }

    public function hariLibur($data){
      $where="";

      if (isset($data['bagian']) && $data['bagian']!= ""){
        
          $where .=" and a.bagian='".$data['bagian']."'";

      }
      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){

        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }
     
      $query = $this->db->query("select to_char(a.tgl_libur,'DD/MM/YYYY') as tgl_libur
                                 from pabrik.setup_hari_libur a where 1=1 ".$where);
      return $query->result();
    }

    public function model_laporan_suplier($site){
       $query = $this->db->query("SELECT * FROM pabrik.master_suplier
                              WHERE kode_pt = '".$site."' ");
      return $query->result();
    }

    public function model_laporan_cetak_tiket($data){
        $notiket = str_replace('_','/',$data['notiket']);

        $query = $this->db->query("SELECT a.*, b.nama_suplier,c.max_dura, to_char(a.tgl,'DD/MM/YYYY') as tanggal,z.nama_pt
                  FROM pabrik.transaksi_timbangan a
                  left join pabrik.master_suplier b on a.spb_supplier = b.kode_suplier
                  LEFT JOIN pabrik.kelas_suplier c on b.kelas = c.id_kelas
                  LEFT JOIN accounting.tperusahaan z on a.lokasi_buah = z.kode_pt 
                  WHERE a.kode_pt = '".$data['kode_pt']."' and a.notiket ='".$notiket."'");
      return $query->result();
    }

    public function model_laporan_cetak_harga($data){
           $notiket = str_replace('_','/',$data['no_trx']);
           
           $where ='';
           if($data['modul'] =='report#1'){
            $where =" a.kode_pt ='".$data['kode_pt']."' AND a.lokasi='".$data['lokasi']."'";
           }else{
            $where = "a.kode_pt = '".$data['kode_pt']."' AND a.no_trx = '".$notiket."'";
           }

        $query = $this->db->query("SELECT
                                  a.*, b.nama_pt,
                                  to_char(A .tgl, 'DD/MM/YYYY') AS tanggal,
                                  c.nama as npk1,
                                  h.nama_organisasi as jbt1,
                                  d.nama as npk2,
                                  i.nama_organisasi as jbt2,
                                  e.nama as npk3,
                                  j.nama_organisasi as jbt3,
                                  m.id_approval as id_approval1,n.id_approval as id_approval2,o.id_approval as id_approval3,to_char(m.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(n.tgl_approval,'DD/MM/YYYY') as tgl_approval2,to_char(o.tgl_approval,'DD/MM/YYYY') as tgl_approval3
                                FROM
                                  pabrik.setup_harga a
                                LEFT JOIN accounting.tperusahaan b ON a.kode_pt = b.kode_pt
                                LEFT JOIN payroll.master_biodata c ON  a.kode_npk1 = c.no_npk
                                LEFT JOIN payroll.master_biodata d ON  a.kode_npk2 = d.no_npk
                                LEFT JOIN payroll.master_biodata e ON  a.kode_npk3 = e.no_npk
                                left join payroll.master_kelompok_organisasi h on c.bagian=h.kode_organisasi and h.kelompok_organisasi='6'
                                left join payroll.master_kelompok_organisasi i on d.bagian=i.kode_organisasi and i.kelompok_organisasi='6'
                                left join payroll.master_kelompok_organisasi j on e.bagian=j.kode_organisasi and j.kelompok_organisasi='6'
                                left join approval m on m.no_transaksi=a.no_trx and m.no_npk=a.kode_npk1
                                left join approval n on n.no_transaksi=a.no_trx and n.no_npk=a.kode_npk2
                                left join approval o on o.no_transaksi=a.no_trx and o.no_npk=a.kode_npk3
                                WHERE ".$where."                                    
                                  ");
      return $query->result();
    }
    public function model_laporan_cetak_suplier($data){
       $notiket = str_replace('_','/',$data['no_trx']);
           
           $where ='';
           //if($data['modul'] =='report#1'){
           // $where =" a.kode_pt ='".$data['kode_pt']."' AND a.lokasi='".$data['lokasi']."'";
           //}else{
            $where = "a.kode_pt = '".$data['kode_pt']."' AND a.no_trx = '".$notiket."'";
           //}

        $query = $this->db->query("SELECT
                                  a.*, b.nama_pt,
                                  c.nama as npk1,
                                  x.kelas as kelasnya,
                                  x.max_dura as duranya,
                                  h.nama_organisasi as jbt1,
                                  d.nama as npk2,
                                  i.nama_organisasi as jbt2,
                                  e.nama as npk3,
                                  j.nama_organisasi as jbt3,
                                  m.id_approval as id_approval1,n.id_approval as id_approval2,o.id_approval as id_approval3,to_char(m.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(n.tgl_approval,'DD/MM/YYYY') as tgl_approval2,to_char(o.tgl_approval,'DD/MM/YYYY') as tgl_approval3
                                FROM
                                  pabrik.master_suplier a
                                LEFT JOIN pabrik.kelas_suplier x on a.kelas = x.id_kelas
                                LEFT JOIN accounting.tperusahaan b ON a.kode_pt = b.kode_pt
                                LEFT JOIN payroll.master_biodata c ON  a.kode_npk1 = c.no_npk
                                LEFT JOIN payroll.master_biodata d ON  a.kode_npk2 = d.no_npk
                                LEFT JOIN payroll.master_biodata e ON  a.kode_npk3 = e.no_npk
                                left join payroll.master_kelompok_organisasi h on c.bagian=h.kode_organisasi and h.kelompok_organisasi='6'
                                left join payroll.master_kelompok_organisasi i on d.bagian=i.kode_organisasi and i.kelompok_organisasi='6'
                                left join payroll.master_kelompok_organisasi j on e.bagian=j.kode_organisasi and j.kelompok_organisasi='6'
                                left join approval m on m.no_transaksi=a.no_trx and m.no_npk=a.kode_npk1
                                left join approval n on n.no_transaksi=a.no_trx and n.no_npk=a.kode_npk2
                                left join approval o on o.no_transaksi=a.no_trx and o.no_npk=a.kode_npk3
                                WHERE ".$where."                                    
                                  ");
      return $query->result();
    }
    public function model_laporan_timbangan($data){
       // $tgl1 = $data['date1']->format('d/m/Y');
       // $tgl2 = $data['date2']->format('d/m/Y');
      $where = '';
      if (isset($data['kode_pt']) && $data['kode_pt']!= "" && $data['notiket'] == "" && $data['optionLokasi'] =="3"){
          $where .=" a.kode_pt='".$data['kode_pt']."' and tgl between '".$data['date1']."' and '".$data['date2']."'";
        }
        if (isset($data['notiket']) && $data['notiket']!= ""){
          $where .=" a.notiket='".$data['notiket']."'";
       }
       if (isset($data['kd_suplier'])  && $data['kd_suplier']!= "" && $data['optionLokasi'] == "1"){
          $where .=" AND a.spb_supplier='".$data['kd_suplier']."'";
       }
       if (isset($data['kode_pt']) && $data['optionLokasi'] == "1" && $data['notiket'] == ""){
          $where .=" a.kode_pt='".$data['kode_pt']."' and a.lokasi ='".$data['optionLokasi']."' and tgl between '".$data['date1']."' and '".$data['date2']."'";
       }
        if (isset($data['kode_pt']) && $data['optionLokasi'] == "5" && $data['notiket'] == ""){
          $where .=" a.kode_pt='".$data['kode_pt']."' and a.lokasi_buah='plasma' and tgl between '".$data['date1']."' and '".$data['date2']."'";
       }
        if (isset($data['kode_pt']) && $data['optionLokasi'] == "2" && $data['notiket'] =="" && $data['kode_pt2'] !=""){
          $where .=" a.kode_pt='".$data['kode_pt']."' and tgl between '".$data['date1']."' and '".$data['date2']."' and lokasi_buah ='".$data['kode_pt2']."'";
       }
       if(isset($data['kode_pt']) && $data['optionLokasi'] =="2" && $data['kode_pt2'] ==""){
          $where .=" a.kode_pt='".$data['kode_pt']."' and tgl between '".$data['date1']."' and '".$data['date2']."' and lokasi ='2'";
       }

       $query = $this->db->query("SELECT a.*,b.nama_suplier, to_char(a.tgl,'DD/MM/YYYY') as tanggal,
                    COALESCE(a.tot_weight * a.harga_adj,0) as tot_adjust,
                    COALESCE(a.tot_weight * a.subsidi_adj,0) as tot_subsidi,
                    COALESCE(a.harga_adj,0) as adjust_harga,
                    COALESCE(a.subsidi_adj,0) as adjust_subsidi
                  FROM pabrik.transaksi_timbangan a
                 LEFT JOIN pabrik.master_suplier b ON A.spb_supplier = b.kode_suplier AND a.kode_pt = b.kode_pt
                  WHERE ".$where." ORDER BY tanggal asc");
    return $query->result();
      
    }

    public function rekap_tonase_pemasok($data){
      // $tgl1 = $data['date1']->format('d/m/Y');
      // $tgl2 = $data['date2']->format('d/m/Y');
      $where = '';
      if (isset($data['kode_pt']) && $data['kode_pt']!= "" ){
          $where .=" and a.kode_pt='".$data['kode_pt']."'";
        }
        if (isset($data['notiket']) && $data['notiket']!= ""){
          $where .=" and a.notiket='".$data['notiket']."'  ";
       }

        if (isset($data['date1']) && $data['date1']!= ""){
          $where .=" and a.tgl between '".$data['date1']."' and '".$data['date2']."'";
       }

     
       $query = $this->db->query("SELECT b.nama_suplier,b.nomor_npwp,b.no_rek,b.nama_rek,a.harga as harga_satuan, a.subsidi_harga as subsidi_satuan, sum(tot_weight) as tonase, sum(coalesce(harga,0) * tot_weight) as harga ,sum(tot_weight*5) as bongkar_muat,sum(coalesce(subsidi_harga,0) * tot_weight) as subsidi
                  FROM pabrik.transaksi_timbangan a
                  left join pabrik.master_suplier b on a.kode_pt=b.kode_pt and  a.spb_supplier=b.kode_suplier
                  WHERE a.lokasi='1' ".$where. " group by b.nama_suplier,b.nomor_npwp,b.no_rek,b.nama_rek,a.harga,a.subsidi_harga");
       return $query->result();
      
    }

    public function model_laporan_stok_opname_tbs($data){
        $where = '';
        if (!empty($data['periode1']) && !empty($data['periode2'])) {
          $where .= " AND (date(tso.tgl_stok_opname) >= '".$data['periode1']."' AND date(tso.tgl_stok_opname) <= '".$data['periode2']."')";
        }

        $query = $this->db->query("SELECT *
                                      FROM pabrik.transaksi_stok_opname tso
                                   WHERE tso.kode_pt = '".$data['site']."' AND tso.jenis_produk = '1' ".$where." order by tso.tgl_stok_opname");
          if ($query->num_rows() > 0) {
            return $query->result();
          } else {
            return false;
          } 
    }

    public function model_laporan_stok_opname_cpo_kernel($data){
        $where = '';
        if (!empty($data['periode1']) && !empty($data['periode2'])) {
          $where .= " AND (date(tso.tgl_stok_opname) >= '".$data['periode1']."' AND date(tso.tgl_stok_opname) <= '".$data['periode2']."')";
        }

        $query = $this->db->query("SELECT *
                                      FROM pabrik.transaksi_stok_opname tso
                                   WHERE tso.kode_pt = '".$data['site']."' AND tso.jenis_produk = '".$data['jns_brg']."' ".$where." order by tso.tgl_stok_opname");

          if ($query->num_rows() > 0) {
            return $query->result();
          } else {
            return false;
          } 
    }

    public function model_cek_nopol($data){

        $kueri = $this->db->query("SELECT a.no_kendaraan, b.no_pol FROM pabrik.transaksi_timbangan a
                                  LEFT JOIN pabrik.master_mobil b on a.spb_supplier = b.kode_suplier
                                  where b.kode_pt ='".$data['kode_pt']."' AND b.kode_suplier = '".$data['kode_suplier']."' AND a.no_kendaraan = b.no_pol");

        return $kueri->result();
    }

    public function model_laporan_inv_heading($data){
        $no_inv  = str_replace('_','/',$data['no_inv']);
        $site_id = $data['site'];
        $query = $this->db->query("SELECT A .kode_pt,
                                  A .no_inv,
                                  B .kode_suplier,
                                  C .nama_suplier,
                                  C.up,
                                  C.no_rek,
                                  A .tgl_inv,
                                  COALESCE(D.grand_total,0) as grand_total,
                                  A .keterangan,
                                  mb4.nama as nama_setuju4,
                                  mb3.nama as nama_setuju3,
                                  mb2.nama as nama_setuju2,
                                  mb1.nama as nama_setuju1,
                                  p.id_approval as id_approval4,
                                  q.id_approval as id_approval3,
                                  r.id_approval as id_approval2,
                                  s.id_approval as id_approval1,
                                  to_char(p.tgl_approval,'DD/MM/YYYY') as tgl_approval4,
                                  to_char(q.tgl_approval,'DD/MM/YYYY') as tgl_approval3,
                                  to_char(r.tgl_approval,'DD/MM/YYYY') as tgl_approval2,
                                  to_char(s.tgl_approval,'DD/MM/YYYY') as tgl_approval1,
                                  k.nama_organisasi as bagian_4,
                                  l.nama_organisasi as bagian_3,
                                  m.nama_organisasi as bagian_2,
                                  n.nama_organisasi as bagian_1
                                FROM pabrik.invoice_header a
                                LEFT JOIN payroll.master_biodata mb4 on a.kode_npk3 = mb4.no_npk
                                LEFT JOIN payroll.master_biodata mb3 on a.kode_npk2 = mb3.no_npk
                                LEFT JOIN payroll.master_biodata mb2 on a.kode_npk1 = mb2.no_npk
                                LEFT JOIN payroll.master_biodata mb1 on a.id_posting = mb1.no_npk

                                left join payroll.master_kelompok_organisasi k on mb4.bagian=k.kode_organisasi and k.kelompok_organisasi='6'
                                left join payroll.master_kelompok_organisasi l on mb3.bagian=l.kode_organisasi and l.kelompok_organisasi='6'
                                left join payroll.master_kelompok_organisasi m on mb2.bagian=m.kode_organisasi and m.kelompok_organisasi='6'                               
                                left join payroll.master_kelompok_organisasi n on mb1.bagian=n.kode_organisasi and n.kelompok_organisasi='6'                               

                                LEFT JOIN pabrik.invoice_detail B ON A.no_inv = B.no_inv AND A.kode_pt=B.kode_pt
                                LEFT JOIN pabrik.master_suplier C ON B.kode_suplier = C.kode_suplier AND B.kode_pt=C.kode_pt
                                LEFT JOIN pabrik.adjustment_detail D ON A.noadjust = d .noadjust AND B.kode_suplier = d.kode_suplier AND A.kode_pt = D .kode_pt
                                left join approval p on p.no_transaksi=a.no_inv and p.no_npk=a.kode_npk3
                                left join approval q on q.no_transaksi=a.no_inv and q.no_npk=a.kode_npk2
                                left join approval r on r.no_transaksi=a.no_inv and r.no_npk=a.kode_npk1
                                left join approval s on s.no_transaksi=a.no_inv and s.no_npk=a.id_posting
                                WHERE a.kode_pt = '".$site_id."'
                                  AND a.no_inv = '".$no_inv."' GROUP BY A .kode_pt,
                                  A .no_inv,
                                  B .kode_suplier,
                                  C .nama_suplier,
                                  C.up,
                                  C.no_rek,
                                  A .tgl_inv,
                                  d.grand_total,
                                  A .keterangan,
                                  mb4.nama,
                                  mb3.nama,
                                  mb2.nama,
                                  mb1.nama,
                                  p.id_approval,
                                  q.id_approval,
                                  r.id_approval,
                                  s.id_approval,
                                  p.tgl_approval,
                                  q.tgl_approval,
                                  r.tgl_approval,
                                  s.tgl_approval,
                                  k.nama_organisasi,
                                  l.nama_organisasi,
                                  m.nama_organisasi,
                                  n.nama_organisasi");
        return $query->result();
    }

    public function model_laporan_inv_heading2($data){
        $no_inv  = str_replace('_','/',$data['no_inv']);
        $site_id = $data['site'];
        $query = $this->db->query("SELECT A .kode_pt,
                                  A .no_inv,
                                  A .tgl_inv,
                                  A .keterangan,
                                  mb4.nama as nama_setuju4,
                                  mb3.nama as nama_setuju3,
                                  mb2.nama as nama_setuju2,
                                  mb1.nama as nama_setuju1,
                                  p.id_approval as id_approval4,
                                  q.id_approval as id_approval3,
                                  r.id_approval as id_approval2,
                                  s.id_approval as id_approval1,
                                  to_char(p.tgl_approval,'DD/MM/YYYY') as tgl_approval4,
                                  to_char(q.tgl_approval,'DD/MM/YYYY') as tgl_approval3,
                                  to_char(r.tgl_approval,'DD/MM/YYYY') as tgl_approval2,
                                  to_char(s.tgl_approval,'DD/MM/YYYY') as tgl_approval1,
                                  k.nama_organisasi as bagian_4,
                                  l.nama_organisasi as bagian_3,
                                  m.nama_organisasi as bagian_2,
                                  n.nama_organisasi as bagian_1
                                FROM pabrik.invoice_header a
                                LEFT JOIN payroll.master_biodata mb4 on a.kode_npk3 = mb4.no_npk
                                LEFT JOIN payroll.master_biodata mb3 on a.kode_npk2 = mb3.no_npk
                                LEFT JOIN payroll.master_biodata mb2 on a.kode_npk1 = mb2.no_npk
                                LEFT JOIN payroll.master_biodata mb1 on a.id_posting = mb1.no_npk

                                left join payroll.master_kelompok_organisasi k on mb4.bagian=k.kode_organisasi and k.kelompok_organisasi='6'
                                left join payroll.master_kelompok_organisasi l on mb3.bagian=l.kode_organisasi and l.kelompok_organisasi='6'
                                left join payroll.master_kelompok_organisasi m on mb2.bagian=m.kode_organisasi and m.kelompok_organisasi='6'                               
                                left join payroll.master_kelompok_organisasi n on mb1.bagian=n.kode_organisasi and n.kelompok_organisasi='6'                               

                                LEFT JOIN pabrik.invoice_detail B ON A.no_inv = B.no_inv AND A.kode_pt=B.kode_pt
      
                                left join approval p on p.no_transaksi=a.no_inv and p.no_npk=a.kode_npk3
                                left join approval q on q.no_transaksi=a.no_inv and q.no_npk=a.kode_npk2
                                left join approval r on r.no_transaksi=a.no_inv and r.no_npk=a.kode_npk1
                                left join approval s on s.no_transaksi=a.no_inv and s.no_npk=a.id_posting
                                WHERE a.kode_pt = '".$site_id."'
                                  AND a.no_inv = '".$no_inv."'
                                  GROUP BY
                                  A .kode_pt,
                                  A .no_inv,
                                  A .tgl_inv,
                                  A .keterangan,
                                  mb4.nama,
                                  mb3.nama,
                                  mb2.nama,
                                  mb1.nama,
                                  P .id_approval,
                                  q.id_approval,
                                  r.id_approval,
                                  s.id_approval,
                                  P .tgl_approval,
                                  q.tgl_approval,
                                  r.tgl_approval,
                                  s.tgl_approval,
                                  K .nama_organisasi,
                                  l.nama_organisasi,
                                  M .nama_organisasi,
                                  n.nama_organisasi");
        return $query->result();
    }

    public function model_laporan_inv_detail($data){
        $no_inv = str_replace('_','/',$data['no_inv']);
        $site_id = $data['site'];
        $query = $this->db->query("SELECT *,to_char(tgl_trans,'DD/MM/YYYY') as _tgl FROM pabrik.invoice_detail 
                                  WHERE kode_pt = '".$site_id."'
                                  AND no_inv = '".$no_inv."'
                                  ORDER BY tgl_trans");
        return $query->result();
    }

    public function rekap_pembayaran($data){
      // $tgl1 = $data['date1']->format('d/m/Y');
      // $tgl2 = $data['date2']->format('d/m/Y');
      $where = '';
      if (isset($data['kode_pt']) && $data['kode_pt']!= "" ){
          $where .=" and a.kode_pt='".$data['kode_pt']."'";
        }
        if (isset($data['no_inv']) && $data['no_inv']!= ""){
          $where .=" and a.no_inv='".$data['no_inv']."'  ";
       }

        if (isset($data['date1']) && $data['date1']!= ""){
          $where .=" and a.tgl between '".$data['date1']."' and '".$data['date2']."'";
       }

       if($data['lokasi'] == 1) {
          $query = $this->db->query("SELECT a.harga_satuan as harga_satuan, 
                  sum(total_weight) as tonase, sum(coalesce(harga_satuan,0) * total_weight) as harga ,
                  sum(bongkar_muat) as bongkar_muat,sum(coalesce(harga_subsidi,0) ) as subsidi,sum(pph_22) as pph,a.subsidi_satuan
                  FROM pabrik.invoice_detail a
                  WHERE 1=1 ".$where. " group by a.harga_satuan,a.subsidi_satuan");
       } else {
          $query = $this->db->query("SELECT
                                        A .nama_suplier,
                                        A .nomor_npwp,
                                        A .no_rek,
                                        A .nama_rek,
                                        A .harga_satuan AS harga_satuan,
                                        A .total_weight AS tonase,
                                        A .harga,
                                        A .bongkar_muat AS bongkar_muat,
                                        A .harga_subsidi AS subsidi,
                                        A .pph_22 AS pph,
                                        A .subsidi_satuan,
                                        COALESCE (
                                          SUM (
                                            (
                                              (d.qty * d.harga_adj) + (d.qty * subsidi_adj)
                                            )
                                          ),
                                          0
                                        ) AS total_adj_bayar,
                                        COALESCE (
                                              round(SUM(d.pph_adj - d.pph)),
                                              0
                                            ) AS total_adj_pph,
                                        COALESCE (
                                              round(SUM(d.bmuat_adj)) - round(sum(d.bmuat)),
                                              0
                                            ) AS total_adj_bmuat,
                                        COALESCE (
                                          (
                                            round(SUM(d.subtotal_adj)) - (round(SUM(d.subtotal)))
                                          ) - (
                                            round(SUM(d.bmuat_adj)) - (round(SUM(d.bmuat)))
                                          ) - (
                                            round(SUM(d.pph_adj-d.pph))
                                          ),
                                          0
                                        ) AS gt_adj,
                                        d.noadjust
                                      FROM
                                        pabrik.vw_group_sup_inv A
                                      LEFT JOIN pabrik.invoice_header C ON A .kode_pt = C .kode_pt
                                      AND A .no_inv = C .no_inv
                                      LEFT JOIN pabrik.adjustment_detail d ON A .kode_pt = d.kode_pt
                                      AND d.kode_suplier = A .kode_suplier
                                      AND C .noadjust = d.noadjust
                                      AND A .harga_satuan = d.harga
                                      WHERE
                                        1 = 1
                                      ".$where."
                                      GROUP BY
                                        A .kode_suplier,
                                        A .nama_suplier,
                                        A .nomor_npwp,
                                        A .no_rek,
                                        A .nama_rek,
                                        A .harga_satuan,
                                        A .subsidi_satuan,
                                        d.noadjust,
                                        A .harga_satuan,
                                        A .total_weight,
                                        A .harga,
                                        A .bongkar_muat,
                                        A .harga_subsidi,
                                        A .pph_22
                                      ORDER BY
                                        A .nama_suplier");
       }
       
       return $query->result();
      
    }

     public function model_invoice_tbs($data){

      $where = '';
      if (isset($data['kode_pt']) && $data['kode_pt']!= "" ){
          $where .=" and a.kode_pt='".$data['kode_pt']."'";
        }
        if (isset($data['no_inv']) && $data['no_inv']!= ""){
          $where .=" and a.no_inv='".$data['no_inv']."'  ";
       }
       if (isset($data['notiket']) && $data['notiket']!= ""){
          $where .=" and b.notiket='".$data['notiket']."'  ";
       }

        if (isset($data['date1']) && $data['date1']!= ""){
          $where .=" and a.tgl_inv between '".$data['date1']."' and '".$data['date2']."'";
       }

     
       $query = $this->db->query("SELECT a.no_inv,c.nama_suplier,sum(b.total_weight) as tonase,sum(b.total_harga) as total_harga,
                                sum(b.harga_subsidi) as subsidi,sum(b.subtotal) as subtotal,sum(b.bongkar_muat) as bongkar_muat ,sum(pph_22) as pph_22,sum(b.gt_harga) as gt_harga from pabrik.invoice_header a
                                  left join pabrik.invoice_detail b on a.no_inv=b.no_inv
                                  left join pabrik.master_suplier c on b.kode_pt=c.kode_pt and b.kode_suplier=c.kode_suplier
                                  group by a.no_inv,b.kode_suplier,c.nama_suplier
                                  ");
       return $query->result();
      
    }
    public function model_laporan_adj_heading($data){
      $where = "";
      if($data['tipe'] =='adj'){
        $where = "a.kode_pt='".$data['kode_pt']."' and a.noadjust ='".$data['adjust']."'";
      }else{
        $where =" a.kode_pt='".$data['site']."' and noadjust='".$data['noreg']."'";
      }
      
      $query = $this->db->query("SELECT a.*,
                  b.nama as npk1,
                  h.nama_organisasi as jbt1,
                  c.nama as npk2,
                  i.nama_organisasi as jbt2,
                  d.nama as npk3,
                  j.nama_organisasi as jbt3,
                  z.nama_pt,
                  to_char(a.tgl_trx,'DD/MM/YYYY') as tgl,
                  to_char(a.tgl_awal,'DD/MM/YYYY') as tgl_awal,
                  to_char(a.tgl_akhir,'DD/MM/YYYY') as tgl_akhir,
                  m.id_approval as id_approval1,n.id_approval as id_approval2,o.id_approval as id_approval3,
                                  to_char(m.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(n.tgl_approval,'DD/MM/YYYY') as tgl_approval2,to_char(o.tgl_approval,'DD/MM/YYYY') as tgl_approval3                    
                  from pabrik.adjustment_heading a
                                LEFT JOIN payroll.master_biodata b ON  a.kode_npk1 = b.no_npk
                                LEFT JOIN payroll.master_biodata c ON  a.kode_npk2 = c.no_npk
                                LEFT JOIN payroll.master_biodata d ON  a.kode_npk3 = d.no_npk
                                LEFT JOIN accounting.tperusahaan z on a.kode_pt = z.kode_pt                   
                                left join payroll.master_kelompok_organisasi h on b.bagian=h.kode_organisasi and h.kelompok_organisasi='6'
                                left join payroll.master_kelompok_organisasi i on c.bagian=i.kode_organisasi and i.kelompok_organisasi='6'
                                left join payroll.master_kelompok_organisasi j on d.bagian=j.kode_organisasi and j.kelompok_organisasi='6'

                                left join approval m on m.no_transaksi=a.noadjust and m.no_npk=a.kode_npk1
                                left join approval n on n.no_transaksi=a.noadjust and n.no_npk=a.kode_npk2
                                left join approval o on o.no_transaksi=a.noadjust and o.no_npk=a.kode_npk3

                  WHERE ".$where. " order by a.kode_pt" 
                );
    return $query->result();
    }
    public function model_laporan_adj_detail($data){
$where = "";
      if($data['tipe'] =='adj'){
        $where = "a.kode_pt='".$data['kode_pt']."' and a.noadjust ='".$data['adjust']."'";
      }else{
        $where =" a.kode_pt='".$data['site']."' and noadjust='".$data['noreg']."'";
      }
          $query = $this->db->query("SELECT
                                    SUM (qty) AS qty,
                                    SUM (total) AS harganya,
                                    (a.subsidi) AS subsidi,
                                    SUM (total) AS total,
                                    SUM (a.bmuat) AS bMuat,
                                    SUM (pph) AS pph,
                                    SUM (subtotal) AS subtotal,
                                    SUM (harga_adj) AS harga_adj,
                                    SUM (subsidi_adj) AS subsidi_adj,
                                    SUM (total_adj) AS total_adj,
                                    SUM (bMuat_adj) AS bMuat_adj,
                                    SUM (pph_adj) AS pph_adj,
                                    SUM (subtotal_adj) AS subtotal_adj,
                                    SUM (grand_total) AS grand_total,
                                    A .harga,
                                    sup.nama_suplier,
                                    sup.no_rek,
                                    sup.nama_rek,
                                    a.subsidi_adj as adj_subsidi,
                                    a.harga_adj as adj_harga
                                  FROM
                                    pabrik.adjustment_detail a
                                  LEFT JOIN pabrik.master_suplier sup on a.kode_suplier = sup.kode_suplier
                                  WHERE
                                   ".$where. "
                                  GROUP by a.harga,
                                  sup.nama_suplier,
                                  sup.no_rek,
                                  sup.nama_rek,
                                  sup.subsidi,
                                  a.subsidi_adj,
                                  a.harga_adj,
                                  a.subsidi
                                  ");
       return $query->result();     
    }
}
?>