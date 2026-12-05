<?php

Class Laporan_teknik_model extends CI_Model {

	public function firstLevelSM($data){
      $where="";

      if (isset($data['no_asset']) && $data['no_asset']!= ""){
        
          $where .=" and a.no_asset='".$data['no_asset']."'";

      }
      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){

        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }
     
      $query = $this->db->query("select a.kode_pt,a.no_asset,a.nama_alat,a.status from pabrik.setup_mesin_heading a where a.bagian='2' ".$where);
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
      							 where a.bagian='2' ".$where);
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
      $query = $this->db->query("select a.kode_pt,a.no_asset,a.nama_alat from pabrik.setup_plan_maintenance a where a.bagian='2' ".$where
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
                                left join pabrik.setup_mesin_detail c on a.kode_pt=c.kode_pt and a.no_asset=c.no_asset and a.kode_maintenance=c.kode_maintenance
                                where a.bagian='2' ".$where."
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
                                where a.bagian='2' ".$where."
                               ");

      return $query->result();
    }

    public function firstLevelTeknikOpr($data){
      $where="";

      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){        
          $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }

      if (isset($data['kode_asset']) && $data['kode_asset']!= ""){
        $where .=" and a.no_asset='".$data['kode_asset']."'";
      }

      if (isset($data['tgl_transaksi']) && $data['tgl_transaksi']!= ""){
        $where .=" and a.tgl_transaksi='".$data['tgl_transaksi']."'";
      }
     
      $query = $this->db->query("select a.*,to_char(a.tgl_transaksi,'DD/MM/YYYY') as tgl_transaksi ,b.nama_pt,c.nama_barang,d.nama_barang as nama_asset,
                                 trim(f.nama_activity) ||'-'|| trim(e.nama_activity) as nama_item,
                                 g.nama as nama_npk1,h.nama as nama_npk2,i.nama as nama_npk3,j.nama as nama_npk4,
                                  k.nama_organisasi as jabatan1,l.nama_organisasi as jabatan2,m.nama_organisasi as jabatan3,n.nama_organisasi as jabatan4,
                                  o.id_approval as id_approval1,p.id_approval as id_approval2,q.id_approval as id_approval3,r.id_approval as id_approval4,
                                  to_char(o.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(p.tgl_approval,'DD/MM/YYYY') as tgl_approval2,to_char(q.tgl_approval,'DD/MM/YYYY') as tgl_approval3,
                                  to_char(r.tgl_approval,'DD/MM/YYYY') as tgl_approval4
                                 from pabrik.transaksi_operasional_teknik a 
                                 left join accounting.tperusahaan b on a.kode_pt=b.kode_pt
                                 left join inventory.master_barang c on a.kode_pt=c.kode_pt and a.kode_barcode=c.kode_barcode
                                 left join inventory.master_barang_asset d on a.kode_pt=d.kode_pt and a.no_asset=d.kode_barcode
                                 left join accounting.setup_kode_activity e on a.item_kerja=e.kode_activity and a.kode_pt=e.kode_pt
                                 left join accounting.setup_kode_activity f on e.kode_akumulasi=f.kode_activity and e.kode_pt=f.kode_pt 

                                left join payroll.master_biodata g on  a.kode_npk1=g.no_npk
                                left join payroll.master_biodata h on  a.kode_npk2=h.no_npk
                                left join payroll.master_biodata i on  a.kode_npk3=i.no_npk
                                left join payroll.master_biodata j on  a.kode_npk4=j.no_npk

                                left join payroll.master_kelompok_organisasi k on g.bagian=k.kode_organisasi and k.kelompok_organisasi='6'
                                left join payroll.master_kelompok_organisasi l on h.bagian=l.kode_organisasi and l.kelompok_organisasi='6'
                                left join payroll.master_kelompok_organisasi m on i.bagian=m.kode_organisasi and m.kelompok_organisasi='6'
                                left join payroll.master_kelompok_organisasi n on j.bagian=n.kode_organisasi and n.kelompok_organisasi='6'

                                left join approval o on o.no_transaksi=a.no_transaksi and o.no_npk=a.kode_npk1
                                left join approval p on p.no_transaksi=a.no_transaksi and p.no_npk=a.kode_npk2
                                left join approval q on q.no_transaksi=a.no_transaksi and q.no_npk=a.kode_npk3
                                left join approval r on r.no_transaksi=a.no_transaksi and r.no_npk=a.kode_npk4
                                 where 1=1 ".$where);
      return $query->result();
    }
}
?>