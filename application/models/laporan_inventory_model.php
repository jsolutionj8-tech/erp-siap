<?php

Class Laporan_inventory_model extends CI_Model {

    public function firstLevelInventory($data){
      $where="";

    if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.kode_pt='".$data['kode_pt']."'";
    }else{
         if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " a.kode_pt in (".$arrayTxt.")";
      }

    if (isset($data['dept']) && $data['dept']!= ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.dept='".$data['dept']."'";
    }
    if (isset($data['jenis']) && $data['jenis'] != ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.kode_jenis='".$data['jenis']."'";
    }
     if (isset($data['barcode']) and $data['barcode'] != ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.kode_barcode='".$data['barcode']."'";
    }

    if (isset($data['dept']) and $data['dept'] != ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.dept='".$data['dept']."'";
    }

    if (isset($data['stock1']) and $data['stock1'] != "" and isset($data['stock2']) and $data['stock2'] != ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.stok_akhir between '".$data['stock1']."' and '".$data['stock2']."'";
    }

    if (isset($data['harga1']) and $data['harga1'] != "" and isset($data['harga2']) and $data['harga2'] != ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.harga_pokok between '".$data['stock1']."' and '".$data['stock2']."'";
    }
      $query = $this->db->query("select a.*,b.nama_pt,c.nama_jenis from inventory.master_barang a 
                                 inner join accounting.tperusahaan b on b.kode_pt=a.kode_pt
                                 inner join inventory.master_jenis_barang c on c.kode_jenis=a.kode_jenis
                                 and c.kode_pt=a.kode_pt "
                                 .$where." order by a.kode_pt,a.dept,a.kode_jenis");
      return $query->result();
    }
    
    public function model_laporan_suplier($site){
       $query = $this->db->query("SELECT * FROM sales.master_suplier
                              WHERE kode_pt = '".$site."' AND STATUS = '2' order by kode_suplier");
      return $query->result();
    }

    public function firstLevelAsset($data){
      $where="";

      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.kode_pt='".$data['kode_pt']."'";
    }else{
         if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " a.kode_pt in (".$arrayTxt.")";
      }

    if (isset($data['dept']) && $data['dept']!= ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.dept='".$data['dept']."'";
    }
    if (isset($data['jenis']) && $data['jenis'] != ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.kode_jenis='".$data['jenis']."'";
    }
     if (isset($data['barcode']) and $data['barcode'] != ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.kode_barcode='".$data['barcode']."'";
    }

    if (isset($data['dept']) and $data['dept'] != ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.dept='".$data['dept']."'";
    }

    if (isset($data['pic']) and $data['pic'] != ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.npk_pic='".$data['pic']."'";
    }

    if (isset($data['status']) and $data['status'] != ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.status_asset='".$data['status']."'";
    }

   /* if (isset($data['stock1']) and $data['stock1'] != "" and isset($data['stock2']) and $data['stock2'] != ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.stok_akhir between '".$data['stock1']."' and '".$data['stock2']."'";
    }

    if (isset($data['harga1']) and $data['harga1'] != "" and isset($data['harga2']) and $data['harga2'] != ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.harga_pokok between '".$data['stock1']."' and '".$data['stock2']."'";
    }*/
      $query = $this->db->query("select a.*,b.nama_pt,c.nama_jenis,to_char(a.tgl_pembelian,'DD/MM/YYYY') as tgl_beli,
                                d.nama_suplier,e.nama as nama_pic
                                 from inventory.master_barang_asset a 
                                 inner join accounting.tperusahaan b on b.kode_pt=a.kode_pt
                                 inner join inventory.master_jenis_barang c on c.kode_jenis=a.kode_jenis
                                 and c.kode_pt=a.kode_pt and c.jenis_barang='2'
                                 left join sales.master_suplier d on a.kode_suplier=d.kode_suplier and d.status='2' 
                                 and a.kode_pt=d.kode_pt 
                                 left join payroll.master_biodata e on a.npk_pic=e.no_npk"
                                
                                 .$where);
      return $query->result();
    }

    public function firstlevelPO($data){
      $where="";

      if (isset($data['kode_pt']) &&  $data['kode_pt'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="a.kode_pt='".$data['kode_pt']."'";
      }else{
         if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " a.kode_pt in (".$arrayTxt.")";
      }

      if (isset($data['no_po']) && $data['no_po'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="a.no_po='".$data['no_po']."'";
      }

      if (isset($data['no_pr']) &&  $data['no_pr'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="a.no_pr='".$data['no_pr']."'";
      }
      if (isset($data['lokasi']) &&  $data['lokasi'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="a.lokasi='".$data['lokasi']."'";
      }

      if (isset($data['bbm']) &&  $data['bbm'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="d.status_bbm='".$data['bbm']."'";
      }

      if (isset($data['status_po']) &&  $data['status_po'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="a.status_po='".$data['status_po']."'";
      }

      if (isset($data['status_ppn']) &&  $data['status_ppn'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="a.status_ppn='".$data['status_ppn']."'";
      }

      if (isset($data['jenis_pr']) &&  $data['jenis_pr'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="d.jenis_pr='".$data['jenis_pr']."'";
      }

      if(isset($data['periode_awal']) && $data['periode_awal']!= "" && isset($data['periode_akhir']) && $data['periode_akhir'] != "") {
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .= "(date(a.tgl_po) between '".$data['periode_awal']."' and '".$data['periode_akhir']."')";
      }

      if (isset($data['mata_uang']) &&  $data['mata_uang'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{ 
          $where .=' and ';
        }
        $where .="a.mata_uang='".$data['mata_uang']."'";
      }

      if (isset($data['kode_barcode']) &&  $data['kode_barcode'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="e.kode_barcode='".$data['kode_barcode']."'";
      }

      if (isset($data['kode_jenis']) &&  $data['kode_jenis'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="e.kode_jenis='".$data['kode_jenis']."'";
      }
      
      $query = $this->db->query("select a.*,b.kode_pt as site,b.nama_pt,b.alamat_p1,b.alamat_p2,
                                c.NAMA_SUPLIER, 
                                c.ALAMAT_1, 
                                c.ALAMAT_2,
                                c.TELPON, 
                                c.UP,
                                a.up as up_trans,
                                to_char(a.tgl_po,'DD/MM/YYYY') as tanggal_po,
                                a.alamat_1 as alm1,
                                a.alamat_2 as alm2,
                                a.alamat_3 as alm3,
                                a.flag as flagheading,
                                f.no_ppb,
                                p.id_approval as id_approval1,q.id_approval as id_approval2,r.id_approval as id_approval3,s.id_approval as id_approval4,
                                to_char(p.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(q.tgl_approval,'DD/MM/YYYY') as tgl_approval2,to_char(r.tgl_approval,'DD/MM/YYYY') as tgl_approval3,
                                to_char(s.tgl_approval,'DD/MM/YYYY') as tgl_approval4,
                                g.nama as nama1,
                                h.nama as nama2,
                                i.nama as nama3,
                                j.nama as nama4,
                                k.nama_organisasi as bagian_1,
                                l.nama_organisasi as bagian_2,
                                m.nama_organisasi as bagian_3,
                                n.nama_organisasi as bagian_4,
                                coalesce(u.realisasi,0) as realisasi,
                                a.status_ppn
                                from inventory.transaksi_po_heading a
                                LEFT JOIN accounting.tperusahaan b ON a.KODE_PT = b.KODE_PT 
                                LEFT JOIN sales.master_suplier c ON (a.KODE_PT = c.KODE_PT)                                 
                                AND (a.kode_suplier = c.KODE_SUPLIER) and (c.status='2')
                                LEFT JOIN inventory.transaksi_pr_heading d on a.no_pr=d.no_pr
                                LEFt JOIN inventory.transaksi_po_detail e on a.no_po=e.no_po
                                left join inventory.transaksi_ppb_heading f on d.no_ppb=f.no_ppb

                                LEFT JOIN payroll.master_biodata g ON  a.kode_npk1 = g.no_npk
                                LEFT JOIN payroll.master_biodata h ON  a.kode_npk2 = h.no_npk
                                LEFT JOIN payroll.master_biodata i ON  a.kode_npk3 = i.no_npk
                                LEFT JOIN payroll.master_biodata j ON  a.kode_npk4 = j.no_npk

                                left join payroll.master_kelompok_organisasi k on g.bagian=k.kode_organisasi and k.kelompok_organisasi='6'
                                left join payroll.master_kelompok_organisasi l on h.bagian=l.kode_organisasi and l.kelompok_organisasi='6'
                                left join payroll.master_kelompok_organisasi m on i.bagian=m.kode_organisasi and m.kelompok_organisasi='6'
                                left join payroll.master_kelompok_organisasi n on j.bagian=n.kode_organisasi and n.kelompok_organisasi='6'
                                

                                left join approval p on p.no_transaksi=a.no_po and p.no_npk=a.kode_npk1
                                left join approval q on q.no_transaksi=a.no_po and q.no_npk=a.kode_npk2
                                left join approval r on r.no_transaksi=a.no_po and r.no_npk=a.kode_npk3
                                left join approval s on s.no_transaksi=a.no_po and s.no_npk=a.kode_npk4

                                left join (select b.no_po,sum(a.jumlah * a.harga_satuan) as realisasi from inventory.transaksi_ttg_detail a 
                                          left join inventory.transaksi_ttg_heading b on a.no_ttg=b.no_ttg and a.kode_pt=b.kode_pt 
                                          group by b.no_po) u on trim(u.no_po)=trim(a.no_po)
                                
                                "
                                .$where."
                                group by  a.kode_pt ,
                                a.no_pr ,
                                a.no_po ,
                                a.tgl_po ,
                                a.status_po ,
                                a.kode_suplier,
                                a.total_harga ,
                                a.total_ongkos ,
                                a.rtotal_harga ,
                                a.lokasi ,
                                a.alamat_1 ,
                                a.alamat_2 ,
                                a.alamat_3 ,
                                a.mata_uang ,
                                a.up ,
                                a.delivery_date ,
                                a.top ,
                                a.status_ppn ,
                                a.flag ,
                                a.tgl_posting ,
                                a.id_posting ,
                                a.no_jurnal ,
                                a.insert_date ,b.kode_pt ,b.nama_pt,b.alamat_p1,b.alamat_p2, c.NAMA_SUPLIER, c.ALAMAT_1, c.ALAMAT_2, c.TELPON,
                                c.UP, a.tgl_po, a.alamat_1 , a.alamat_2 , a.alamat_3 , a.flag,f.no_ppb,g.nama,
                                h.nama,
                                i.nama,
                                j.nama,k.nama_organisasi,
                                l.nama_organisasi,
                                m.nama_organisasi,
                                n.nama_organisasi,p.id_approval,q.id_approval,r.id_approval,s.id_approval,p.tgl_approval,q.tgl_approval,r.tgl_approval,s.tgl_approval,u.realisasi ");
      return $query->result();
    }

    public function secondLevelPo($data){
    $where="";

      if (isset($data['kode_pt']) &&  $data['kode_pt'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="a.kode_pt='".$data['kode_pt']."'";
      }else{
         if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " a.kode_pt in (".$arrayTxt.")";
      }

      if (isset($data['no_po']) && $data['no_po'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="a.no_po='".$data['no_po']."'";
      }

      if (isset($data['no_pr']) &&  $data['no_pr'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="b.no_pr='".$data['no_pr']."'";
      }
      if (isset($data['lokasi']) &&  $data['lokasi'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="b.lokasi='".$data['lokasi']."'";
      }

      if (isset($data['bbm']) &&  $data['bbm'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="c.status_bbm='".$data['bbm']."'";
      }

      if (isset($data['status_po']) &&  $data['status_po'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="b.status_po='".$data['status_po']."'";
      }

      if (isset($data['status_ppn']) &&  $data['status_ppn'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="b.status_ppn='".$data['status_ppn']."'";
      }

      if (isset($data['jenis_pr']) &&  $data['jenis_pr'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="c.jenis_pr='".$data['jenis_pr']."'";
      }

      if(isset($data['periode_awal']) && $data['periode_awal']!= "" && isset($data['periode_akhir']) && $data['periode_akhir'] != "") {
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .= "(date(b.tgl_po) between '".$data['periode_awal']."' and '".$data['periode_akhir']."')";
      }

      if (isset($data['mata_uang']) &&  $data['mata_uang'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="b.mata_uang='".$data['mata_uang']."'";
      }

      if (isset($data['kode_barcode']) &&  $data['kode_barcode'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="a.kode_barcode='".$data['kode_barcode']."'";
      }

      if (isset($data['kode_jenis']) &&  $data['kode_jenis'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="a.kode_jenis='".$data['kode_jenis']."'";
      }
      
     $query = $this->db->query("select a.* from inventory.transaksi_po_detail a
                                left join inventory.transaksi_po_heading b on a.no_po=b.no_po
                                left join inventory.transaksi_pr_heading c on b.no_pr=c.no_pr ".$where);
      if ($query->num_rows() > 0) {
        return $query->result();
      } else {
        return false;
      } 
  }

  public function firstlevelTtg($data){
      $where="";

      if (isset($data['kode_pt']) &&  $data['kode_pt'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="a.kode_pt='".$data['kode_pt']."'";
      }else{
         if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " a.kode_pt in (".$arrayTxt.")";
      }

      if (isset($data['no_po']) && $data['no_po'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="a.no_po='".$data['no_po']."'";
      }

      if (isset($data['no_ttg']) &&  $data['no_ttg'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="a.no_ttg='".$data['no_ttg']."'";
      }

      if (isset($data['no_ppb']) &&  $data['no_ppb'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="g.no_ppb='".$data['no_ppb']."'";
      }
     
      if (isset($data['jenis_pr']) &&  $data['jenis_pr'] != "" &&  $data['jenis_pr'] != "3"){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="d.jenis_pr='".$data['jenis_pr']."'";
      }

      if(isset($data['periode_awal']) && $data['periode_awal']!= "" && isset($data['periode_akhir']) && $data['periode_akhir'] != "") {
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .= "(date(a.tgl_ttg) between '".$data['periode_awal']."' and '".$data['periode_akhir']."')";
      }

      if (isset($data['mata_uang']) &&  $data['mata_uang'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="a.mata_uang='".$data['mata_uang']."'";
      }

      if (isset($data['dept']) &&  $data['dept'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="a.dept='".$data['dept']."'";
      }

       if (isset($data['kode_barcode']) &&  $data['kode_barcode'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="f.kode_barcode='".$data['kode_barcode']."'";
      }

      if (isset($data['kode_jenis']) &&  $data['kode_jenis'] != "" ){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="f.kode_jenis='".$data['kode_jenis']."'";
      }
      
      $query = $this->db->query("select a.*,b.kode_pt as site,b.nama_pt,b.alamat_p1,b.alamat_p2,
                                to_char(a.tgl_ttg,'DD/MM/YYYY') as tanggal_ttg,
                                e.NAMA_SUPLIER, 
                                e.ALAMAT_1, 
                                e.ALAMAT_2,
                                e.TELPON, 
                                e.UP,
                                d.no_pr,
                                g.no_ppb,
                                p.id_approval as id_approval1,q.id_approval as id_approval2,
                                to_char(p.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(q.tgl_approval,'DD/MM/YYYY') as tgl_approval2,
                                h.nama as nama1,
                                i.nama as nama2,
                                k.nama_organisasi as bagian_1,
                                l.nama_organisasi as bagian_2,
                                to_char(g.tgl_ppb,'DD/MM/YYYY') as tgl_ppb,
                                to_char(d.tgl_pr,'DD/MM/YYYY') as tgl_pr,
                                to_char(c.tgl_po,'DD/MM/YYYY') as tgl_po
                                from inventory.transaksi_ttg_heading a
                                LEFT JOIN accounting.tperusahaan b ON a.KODE_PT = b.KODE_PT
                                left join inventory.transaksi_po_heading c on a.no_po=c.no_po
                                left join inventory.transaksi_pr_heading d on c.no_pr=d.no_pr
                                LEFT JOIN sales.master_suplier e ON (c.KODE_PT = e.KODE_PT)                                 
                                AND (c.kode_suplier = e.KODE_SUPLIER) and (e.status='2')
                                LEFT JOIN inventory.transaksi_ttg_detail f on f.no_ttg=a.no_ttg
                                left join inventory.transaksi_ppb_heading g on d.no_ppb=g.no_ppb

                                 LEFT JOIN payroll.master_biodata h ON  a.npk_ktu = h.no_npk
                                LEFT JOIN payroll.master_biodata i ON  a.npk_gudang = i.no_npk


                                left join payroll.master_kelompok_organisasi k on h.bagian=k.kode_organisasi and k.kelompok_organisasi='6'
                                left join payroll.master_kelompok_organisasi l on i.bagian=l.kode_organisasi and l.kelompok_organisasi='6'
                                

                                left join approval p on p.no_transaksi=a.no_ttg and p.no_npk=a.npk_ktu
                                left join approval q on q.no_transaksi=a.no_ttg and q.no_npk=a.npk_gudang
                                "
                                .$where."
                                 group by
                                a.kode_pt,
                                a.no_po ,
                                a.no_ttg ,
                                a.tgl_ttg ,
                                a.npk_gudang ,
                                a.npk_ktu ,
                                a.keterangan ,
                                a.jenis_ttg ,
                                a.total_harga ,
                                a.dept ,
                                a.flag ,
                                a.tgl_posting ,
                                a.id_posting ,
                                a.no_jurnal ,
                                a.insert_date ,
                                b.kode_pt ,b.nama_pt,b.alamat_p1,b.alamat_p2,a.tgl_ttg,
                               e.NAMA_SUPLIER, e.ALAMAT_1, e.ALAMAT_2, e.TELPON, e.UP,d.no_pr,g.no_ppb,
                               h.nama,i.nama,
                                k.nama_organisasi,
                                l.nama_organisasi,p.id_approval,q.id_approval,p.tgl_approval,q.tgl_approval,g.tgl_ppb,d.tgl_pr,c.tgl_po");
      return $query->result();
    }

    public function secondLevelttg($data){
      $where="";

      if (isset($data['kode_pt']) &&  $data['kode_pt'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="a.kode_pt='".$data['kode_pt']."'";
      }else{
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " a.kode_pt in (".$arrayTxt.")";
      }

      if (isset($data['no_po']) && $data['no_po'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="b.no_po='".$data['no_po']."'";
      }

      if (isset($data['no_ttg']) &&  $data['no_ttg'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="a.no_ttg='".$data['no_ttg']."'";
      }
      
      if (isset($data['jenis_pr']) &&  $data['jenis_pr'] != "" &&  $data['jenis_pr'] != "3"){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="d.jenis_pr='".$data['jenis_pr']."'";
      }

      if(isset($data['periode_awal']) && $data['periode_awal']!= "" && isset($data['periode_akhir']) && $data['periode_akhir'] != "") {
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .= "(date(b.tgl_ttg) between '".$data['periode_awal']."' and '".$data['periode_akhir']."')";
      }

      if (isset($data['mata_uang']) &&  $data['mata_uang'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="b.mata_uang='".$data['mata_uang']."'";
      }

      if (isset($data['kode_barcode']) &&  $data['kode_barcode'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="a.kode_barcode='".$data['kode_barcode']."'";
      }

      if (isset($data['kode_jenis']) &&  $data['kode_jenis'] != "" ){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="a.kode_jenis='".$data['kode_jenis']."'";
      }
     $query = $this->db->query("select a.*,b.no_po,to_char(b.tgl_ttg,'DD/MM/YYYY') as tanggal_ttg,e.jumlah as jumlah_po,
                                e.jumlah as jumlah_po,b.keterangan as keterangan_heading,
                                coalesce((select sum(jumlah) from inventory.transaksi_ttg_detail f  
                                left join inventory.transaksi_ttg_heading g on f.no_ttg=g.no_ttg and f.kode_barcode=a.kode_barcode where g.no_po=b.no_po ),0) as jumlah_ttg
                                from inventory.transaksi_ttg_detail a  
                                left join inventory.transaksi_ttg_heading b on a.no_ttg=b.no_ttg
                                left join inventory.transaksi_po_heading c on b.no_po=c.no_po
                                left join inventory.transaksi_pr_heading d on c.no_pr=d.no_pr
                                left join inventory.transaksi_po_detail e  on a.kode_pt=e.kode_pt and b.no_po=e.no_po and a.kode_barcode=e.kode_barcode
                                ".$where);
      if ($query->num_rows() > 0) {
        return $query->result();
      } else {
        return false;
      } 
  }

  

  public function secondLevelskb($data){
    $where="";

      if (isset($data['kode_pt']) &&  $data['kode_pt'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="a.kode_pt='".$data['kode_pt']."'";
      }else{
         if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " a.kode_pt in (".$arrayTxt.")";
      }

      if (isset($data['no_skb']) && $data['no_skb'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="a.no_fkb='".$data['no_skb']."'";
      }

      if (isset($data['no_spb']) &&  $data['no_spb'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="b.no_fpb='".$data['no_spb']."'";
      }
      if (isset($data['lokasi']) &&  $data['lokasi'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="c.lokasi='".$data['lokasi']."'";
      }

     
      if (isset($data['kebun']) &&  $data['kebun'] != "" &&  $data['kebun'] != "3"){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="c.jenis_kebun='".$data['kebun']."'";
      }

      if(isset($data['periode_awal']) && $data['periode_awal']!= "" && isset($data['periode_akhir']) && $data['periode_akhir'] != "") {
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .= "(date(b.tgl_fkb) between '".$data['periode_awal']."' and '".$data['periode_akhir']."')";
      }

      if (isset($data['dept']) &&  $data['dept'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="c.dept='".$data['dept']."'";
      }

      if (isset($data['kode_barcode']) &&  $data['kode_barcode'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="a.kode_barcode='".$data['kode_barcode']."'";
      }

      if (isset($data['kode_jenis']) &&  $data['kode_jenis'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="a.kode_jenis='".$data['kode_jenis']."'";
      }
      
     $query = $this->db->query("select a.*,a.lokasi,c.dept,b.npk_penerima,d.nama as nama_penerima,to_char(b.tgl_fkb,'DD/MM/YYYY') as tgl_fkb,b.keterangan as keterangan_heading ,
                                case when e.beban='1' then
                                     a.lokasi
                                else
                                    f.nama_barang
                                end as kode_lokasi,
                                case when e.beban='1' then
                                     a.jenis_lokasi
                                else
                                    g.nama_jenis
                                end as nama_jenis 
                                 from inventory.transaksi_fkb_detail a
                                left join inventory.transaksi_fkb_heading b on a.no_fkb=b.no_fkb
                                left join inventory.transaksi_fpb_heading c on b.no_fpb=c.no_fpb
                                left join payroll.master_biodata d on b.npk_penerima=d.no_npk 
                                left JOIN inventory.transaksi_fpb_heading e ON e.kode_pt = a.kode_pt AND e.no_fpb = b.no_fpb
                                left join inventory.master_barang_asset f on a.kode_pt=f.kode_pt and a.lokasi=f.kode_barcode
                                left join inventory.master_jenis_barang g on a.kode_pt=g.kode_pt and a.jenis_lokasi=g.kode_jenis and g.jenis_barang='2'".$where);

    
    // }else{
      if ($query->num_rows() > 0) {
        return $query->result();
      } else {
        return false;
      } 
  }
  public function get_suplier_name($kode_pt,$kode_suplier){
      $query = $this->db->query("select * from sales.master_suplier where kode_suplier='".$kode_suplier."' and status='2'
                                and kode_pt='".$kode_pt."'");
      if ($query->num_rows() > 0) {
        return $query->result();
      } else {
        return false;
      } 
  }
  
  public function model_laporan_jenis_barang($data){
    $query = $this->db->query("SELECT * FROM inventory.master_jenis_barang
                              WHERE kode_pt = '".$data['site']."' 
                              AND jenis_barang = '".$data['kode_tipe']."'");
    return $query->result();
  }

  //pragma mark laporan ppb
  public function model_laporan_ppb_rekap($data){
    $where = '';
    if ($data['lokasi'] != '3') {
      $where .= " AND tph.lokasi = '".$data['lokasi']."'";
    }

    if ($data['jenis'] != '3') {
      $where .= " AND tph.jenis_ppb = '".$data['jenis']."'";
    }

    if ($data['no_ppb'] != '' && $data['no_ppb'] != '*') {
      $where .= " AND tph.no_ppb = '".$data['no_ppb']."'";
    }

    if (!empty($data['periode1']) && !empty($data['periode2'])) {
      $where .= " AND (date(tph.tgl_ppb) BETWEEN '".$data['periode1']."' AND '".$data['periode2']."')";
    }

    if ($data['barcode'] != '' && $data['barcode'] != '*') {
      $where .= " AND tpd.kode_barcode = '".$data['barcode']."'";
    }

    if ($data['barang'] != '' && $data['barang'] != '*') {
      $where .= " AND tpd.kode_jenis = '".$data['barang']."'";
    }

    if ($data['status'] != '' && $data['status'] == '1') {
      $where .= " AND tph.tgl_posting  is null ";
    }else if ($data['status'] != '' && $data['status'] == '2') {
      $where .= " AND tph.tgl_posting  is not null ";
    }


    $query = $this->db->query("SELECT 
                tph.kode_pt,
                tph.no_ppb,
                tph.jenis_ppb,
                tph.lokasi, 
                date(tph.tgl_ppb) as tgl_ppb, 
                mb.nama as nama_request,
                tph.keterangan,tph.tgl_posting
                FROM inventory.transaksi_ppb_heading tph
                INNER JOIN inventory.transaksi_ppb_detail tpd ON tph.kode_pt = tpd.kode_pt AND tph.no_ppb = tpd.no_ppb
                LEFT JOIN payroll.master_biodata mb ON tph.kode_pt = mb.kode_pt AND tph.npk_request = mb.no_npk
                WHERE tph.kode_pt = '".$data['site']."'".$where."
                GROUP BY tph.kode_pt,tph.no_ppb,mb.nama,tph.jenis_ppb,tph.lokasi,tph.tgl_ppb,tph.keterangan,tph.tgl_posting");
      if ($query->num_rows() > 0) {
        return $query->result();
      } else {
        return false;
      } 
  }

  public function model_laporan_ppb_heading($data){
    $data['no_ppb'] = str_replace('_','/',$data['no_ppb']);
    if (isset($data['is_rep'])) {
      $where = '';
      if ($data['lokasi'] != '3') {
        $where .= " AND tph.lokasi = '".$data['lokasi']."'";
      }

      if ($data['jenis'] != '3') {
        $where .= " AND tph.jenis_ppb = '".$data['jenis']."'";
      }

      if ($data['no_ppb'] != '' && $data['no_ppb'] != '*') {
        $where .= " AND tph.no_ppb = '".$data['no_ppb']."'";
      }

      if (!empty($data['periode1']) && !empty($data['periode2'])) {
        $where .= " AND (date(tph.tgl_ppb) BETWEEN '".$data['periode1']."' AND '".$data['periode2']."')";
      }

      if ($data['barcode'] != '' && $data['barcode'] != '*') {
        $where .= " AND tpd.kode_barcode = '".$data['barcode']."'";
      }

      if ($data['barang'] != '' && $data['barang'] != '*') {
        $where .= " AND tpd.kode_jenis = '".$data['barang']."'";
      }

      if ($data['status'] != '' && $data['status'] == '1') {
        $where .= " AND tph.tgl_posting  is null ";
      }else if ($data['status'] != '' && $data['status'] == '2') {
        $where .= " AND tph.tgl_posting  is not null ";
      }

      $query = $this->db->query("SELECT 
                tph.kode_pt,
                tph.no_ppb,
                tph.jenis_ppb,
                tph.lokasi, 
                date(tph.tgl_ppb) as tgl_ppb, 
                            b.nama as nama_req,
                            h.nama_organisasi as bagian_req,
                            c.nama as nama_mng,
                            i.nama_organisasi as bagian_mng,
                            d.nama as nama_fc,
                            j.nama_organisasi as bagian_fc,
                            e.nama as nama_gm,
                            k.nama_organisasi as bagian_gm,
                            f.nama as nama_dir,
                            l.nama_organisasi as bagian_dir,
                            g.nama_pt,
                            m.id_approval as id_approval1,n.id_approval as id_approval2,o.id_approval as id_approval3,p.id_approval as id_approval4,q.id_approval as id_approval5,
                                  to_char(m.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(n.tgl_approval,'DD/MM/YYYY') as tgl_approval2,to_char(o.tgl_approval,'DD/MM/YYYY') as tgl_approval3,
                                  to_char(p.tgl_approval,'DD/MM/YYYY') as tgl_approval4,
                                  to_char(q.tgl_approval,'DD/MM/YYYY') as tgl_approval5,
                g.nama_pt,
                tph.flag,
                tph.keterangan,tph.tgl_posting
                FROM inventory.transaksi_ppb_heading tph
                left join inventory.transaksi_ppb_detail tpd on tph.kode_pt=tpd.kode_pt and tph.no_ppb=tpd.no_ppb
                LEFT JOIN payroll.master_biodata b ON tph.npk_request = b.no_npk
                LEFT JOIN payroll.master_biodata c ON tph.npk_mng = c.no_npk
                LEFT JOIN payroll.master_biodata d ON tph.npk_fc = d.no_npk
                LEFT JOIN payroll.master_biodata e ON tph.npk_gm = e.no_npk
                LEFT JOIN payroll.master_biodata f ON tph.npk_dir = f.no_npk
                LEFT JOIN accounting.tperusahaan g ON tph.KODE_PT = g.KODE_PT
                left join payroll.master_kelompok_organisasi h on b.bagian=h.kode_organisasi and h.kelompok_organisasi='6'
                left join payroll.master_kelompok_organisasi i on c.bagian=i.kode_organisasi and i.kelompok_organisasi='6'
                left join payroll.master_kelompok_organisasi j on d.bagian=j.kode_organisasi and j.kelompok_organisasi='6'
                left join payroll.master_kelompok_organisasi k on e.bagian=k.kode_organisasi and k.kelompok_organisasi='6'
                left join payroll.master_kelompok_organisasi l on f.bagian=l.kode_organisasi and l.kelompok_organisasi='6'

                left join approval m on m.no_transaksi=tph.no_ppb and m.no_npk=tph.npk_dir
                left join approval n on n.no_transaksi=tph.no_ppb and n.no_npk=tph.npk_gm
                left join approval o on o.no_transaksi=tph.no_ppb and o.no_npk=tph.npk_fc
                left join approval p on p.no_transaksi=tph.no_ppb and p.no_npk=tph.npk_mng 
                left join approval q on q.no_transaksi=tph.no_ppb and q.no_npk=tph.npk_request
                WHERE tph.kode_pt = '".$data['site']."'".$where."
                group by
                tph.kode_pt,
                tph.no_ppb,
                tph.jenis_ppb,
                tph.lokasi, 
                tph.tgl_ppb, 
                b.nama,
                h.nama_organisasi,
                c.nama,
                i.nama_organisasi,
                d.nama ,
                j.nama_organisasi,
                e.nama,
                k.nama_organisasi,
                f.nama,
                l.nama_organisasi,
                g.nama_pt,
                m.id_approval,n.id_approval,o.id_approval ,p.id_approval ,q.id_approval,
                      m.tgl_approval,n.tgl_approval,o.tgl_approval,
                     p.tgl_approval,
                      q.tgl_approval,
                g.nama_pt,
                tph.flag,
                tph.keterangan,tph.tgl_posting");
    }else{
      if ($data['tipe'] == 1) {
        $query = $this->db->query("SELECT a.*,
                            date(a.tgl_ppb) as tgl_ppb,
                            b.nama as nama_req,
                            h.nama_organisasi as bagian_req,
                            c.nama as nama_mng,
                            i.nama_organisasi as bagian_mng,
                            d.nama as nama_fc,
                            j.nama_organisasi as bagian_fc,
                            e.nama as nama_gm,
                            k.nama_organisasi as bagian_gm,
                            f.nama as nama_dir,
                            l.nama_organisasi as bagian_dir,
                            g.nama_pt,
                            m.id_approval as id_approval1,n.id_approval as id_approval2,o.id_approval as id_approval3,p.id_approval as id_approval4,q.id_approval as id_approval5,
                                  to_char(m.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(n.tgl_approval,'DD/MM/YYYY') as tgl_approval2,to_char(o.tgl_approval,'DD/MM/YYYY') as tgl_approval3,
                                  to_char(p.tgl_approval,'DD/MM/YYYY') as tgl_approval4,
                                  to_char(q.tgl_approval,'DD/MM/YYYY') as tgl_approval5
                            FROM inventory.transaksi_ppb_heading a
                            LEFT JOIN payroll.master_biodata b ON  a.npk_request = b.no_npk
                            LEFT JOIN payroll.master_biodata c ON  a.npk_mng = c.no_npk
                            LEFT JOIN payroll.master_biodata d ON  a.npk_fc = d.no_npk
                            LEFT JOIN payroll.master_biodata e ON  a.npk_gm = e.no_npk
                            LEFT JOIN payroll.master_biodata f ON  a.npk_dir = f.no_npk
                            LEFT JOIN accounting.tperusahaan g ON a.KODE_PT = g.KODE_PT
                            left join payroll.master_kelompok_organisasi h on b.bagian=h.kode_organisasi and h.kelompok_organisasi='6'
                            left join payroll.master_kelompok_organisasi i on c.bagian=i.kode_organisasi and i.kelompok_organisasi='6'
                            left join payroll.master_kelompok_organisasi j on d.bagian=j.kode_organisasi and j.kelompok_organisasi='6'
                            left join payroll.master_kelompok_organisasi k on e.bagian=k.kode_organisasi and k.kelompok_organisasi='6'
                            left join payroll.master_kelompok_organisasi l on f.bagian=l.kode_organisasi and l.kelompok_organisasi='6'

                            left join approval m on m.no_transaksi=a.no_ppb and m.no_npk=a.npk_dir
                            left join approval n on n.no_transaksi=a.no_ppb and n.no_npk=a.npk_gm
                            left join approval o on o.no_transaksi=a.no_ppb and o.no_npk=a.npk_fc
                            left join approval p on p.no_transaksi=a.no_ppb and p.no_npk=a.npk_mng 
                            left join approval q on q.no_transaksi=a.no_ppb and q.no_npk=a.npk_request
                            WHERE a.kode_pt = '".$data['site']."' and a.no_ppb = '".$data['no_ppb']."'");
      }else{
        $query = $this->db->query("SELECT a.*,
                              date(a.tgl_ppb) as tgl_ppb,
                              b.nama_pt
                              FROM inventory.transaksi_ppb_heading a
                              LEFT JOIN accounting.tperusahaan b ON a.KODE_PT = b.KODE_PT
                              WHERE a.kode_pt = '".$data['site']."' and a.no_ppb = '".$data['no_ppb']."'");
      } 
    }
    return $query->result();
  }

  public function model_laporan_ppb_detail($data){
    $data['no_ppb'] = str_replace('_','/',$data['no_ppb']);
    if (isset($data['is_rep'])) {
      $where = '';
      if ($data['lokasi'] != '3') {
        $where .= " AND tph.lokasi = '".$data['lokasi']."'";
      }

      if ($data['jenis'] != '3') {
        $where .= " AND tph.jenis_ppb = '".$data['jenis']."'";
      }

      if ($data['no_ppb'] != '' && $data['no_ppb'] != '*') {
        $where .= " AND tph.no_ppb = '".$data['no_ppb']."'";
      }

      if (!empty($data['periode1']) && !empty($data['periode2'])) {
        $where .= " AND (date(tph.tgl_ppb) BETWEEN '".$data['periode1']."' AND '".$data['periode2']."')";
      }

      if ($data['barcode'] != '' && $data['barcode'] != '*') {
        $where .= " AND tpd.kode_barcode = '".$data['barcode']."'";
      }

      if ($data['barang'] != '' && $data['barang'] != '*') {
        $where .= " AND tpd.kode_jenis = '".$data['barang']."'";
      }

      if ($data['status'] != '' && $data['status'] == '1') {
        $where .= " AND tph.tgl_posting  is null ";
      }else if ($data['status'] != '' && $data['status'] == '2') {
        $where .= " AND tph.tgl_posting  is not null ";
      }
      $query = $this->db->query("SELECT tpd.*
                            FROM inventory.transaksi_ppb_detail tpd
                            INNER JOIN inventory.transaksi_ppb_heading tph ON tpd.kode_pt = tph.kode_pt AND tpd.no_ppb = tph.no_ppb
                            LEFT JOIN inventory.master_barang b ON tpd.kode_pt = b.kode_pt AND tpd.kode_barcode = b.kode_barcode
                            WHERE tpd.kode_pt = '".$data['site']."'".$where);
    }else{
      $query = $this->db->query("SELECT a.*
                            FROM inventory.transaksi_ppb_detail a
                            LEFT JOIN inventory.master_barang b ON a.kode_pt = b.kode_pt AND a.kode_barcode = b.kode_barcode and a.kode_jenis = b.kode_jenis
                            WHERE a.kode_pt = '".$data['site']."' and a.no_ppb = '".$data['no_ppb']."'");
    }
    return $query->result();
  }

  //pragma mark laporan pr
  public function model_laporan_pr_heading($data){
    $data['no_pr'] = str_replace('_','/',$data['no_pr']);
    $query = $this->db->query("SELECT a.*,
                            date(a.tgl_pr) as tgl_pr,
                            date(a.tgl_required) as tgl_required,
                            b.nama as nama1,
                            c.nama as nama2,
                            d.nama as nama3,
                            e.nama as nama4,
                            f.nama as nama5 ,
                             b.nama as nama_req,
                            k.nama_organisasi as bagian_req,
                            c.nama as nama_mng,
                            l.nama_organisasi as bagian_mng,
                            d.nama as nama_fc,
                            m.nama_organisasi as bagian_fc,
                            e.nama as nama_gm,
                            n.nama_organisasi as bagian_gm,
                            f.nama as nama_dir,
                            o.nama_organisasi as bagian_dir,
                            g.nama_pt as nama_pt,
                            h.nama_suplier as nama_suplier1,
                            i.nama_suplier as nama_suplier2,
                            j.nama_suplier as nama_suplier3,
                            h.telpon as telpon1,
                            i.telpon as telpon2,
                            j.telpon as telpon3,
                            h.alamat_1 as alamata1,
                            i.alamat_1 as alamata2,
                            j.alamat_1 as alamata3,
                            h.alamat_2 as alamatb1,
                            i.alamat_2 as alamatb2,
                            j.alamat_2 as alamatb3,
                             p.id_approval as id_approval1,q.id_approval as id_approval2,r.id_approval as id_approval3,s.id_approval as id_approval4,t.id_approval as id_approval5,
                                  to_char(p.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(q.tgl_approval,'DD/MM/YYYY') as tgl_approval2,to_char(r.tgl_approval,'DD/MM/YYYY') as tgl_approval3,
                                  to_char(s.tgl_approval,'DD/MM/YYYY') as tgl_approval4,
                                  to_char(t.tgl_approval,'DD/MM/YYYY') as tgl_approval5,a.uang_muka
                            FROM inventory.transaksi_pr_heading a
                            LEFT JOIN accounting.tperusahaan g ON a.KODE_PT = g.KODE_PT 
                            LEFT JOIN payroll.master_biodata b ON  a.npk_request = b.no_npk
                            LEFT JOIN payroll.master_biodata c ON  a.npk_mng = c.no_npk
                            LEFT JOIN payroll.master_biodata d ON  a.npk_fc = d.no_npk
                            LEFT JOIN payroll.master_biodata e ON  a.npk_gm = e.no_npk
                            LEFT JOIN payroll.master_biodata f ON  a.npk_dir = f.no_npk
                            LEFT JOIN sales.master_suplier h on a.kode_pt = h.kode_pt AND a.suplier_1 = h.kode_suplier and h.status='2'
                            LEFT JOIN sales.master_suplier i on a.kode_pt = i.kode_pt AND a.suplier_2 = i.kode_suplier and i.status='2'
                            LEFT JOIN sales.master_suplier j on a.kode_pt = j.kode_pt AND a.suplier_3 = j.kode_suplier and j.status='2'

                            left join payroll.master_kelompok_organisasi k on b.bagian=k.kode_organisasi and k.kelompok_organisasi='6'
                            left join payroll.master_kelompok_organisasi l on c.bagian=l.kode_organisasi and l.kelompok_organisasi='6'
                            left join payroll.master_kelompok_organisasi m on d.bagian=m.kode_organisasi and m.kelompok_organisasi='6'
                            left join payroll.master_kelompok_organisasi n on e.bagian=n.kode_organisasi and n.kelompok_organisasi='6'
                            left join payroll.master_kelompok_organisasi o on f.bagian=o.kode_organisasi and o.kelompok_organisasi='6'

                            left join approval p on p.no_transaksi=a.no_pr and p.no_npk=a.npk_request
                            left join approval q on q.no_transaksi=a.no_pr and q.no_npk=a.npk_mng
                            left join approval r on r.no_transaksi=a.no_pr and r.no_npk=a.npk_fc 
                            left join approval s on s.no_transaksi=a.no_pr and s.no_npk=a.npk_gm 
                            left join approval t on t.no_transaksi=a.no_pr and t.no_npk=a.npk_dir


                            WHERE a.kode_pt = '".$data['site']."' and a.no_pr = '".$data['no_pr']."'");
    return $query->result();
  }

  public function model_laporan_pr_detail($data){
    $data['no_pr'] = str_replace('_','/',$data['no_pr']);
    $query = $this->db->query("SELECT * FROM inventory.transaksi_pr_detail
                            WHERE kode_pt = '".$data['site']."' and no_pr = '".$data['no_pr']."'");
    return $query->result();
  }

  public function autorisasiPR($data){
    $where ="";
    if (isset($data['no_po']) &&  $data['no_po'] != ""){
        $where .="WHERE no_po = '".$data['no_po']."'";
    }  
    $query = $this->db->query("SELECT d.nama as nama_mng,d.bagian as bagian_mng,
                              e.nama as nama_fc,e.bagian as bagian_fc,
                              f.nama as nama_gm,f.bagian as bagian_gm,
                              g.nama as nama_dir,g.bagian as bagian_dir,
                              a.no_po
                              FROM inventory.transaksi_po_heading a
                              left join inventory.transaksi_pr_heading b on a.no_pr=b.no_pr
                              left join payroll.master_biodata d on b.npk_mng=d.no_npk
                              left join payroll.master_biodata e on b.npk_fc=e.no_npk
                              left join payroll.master_biodata f on b.npk_gm=f.no_npk
                              left join payroll.master_biodata g on b.npk_dir=g.no_npk ".$where
                              );
    return $query->result();
  }

  public function firstlevelSkb($data){
      $where="";

      if (isset($data['kode_pt']) &&  $data['kode_pt'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="a.kode_pt='".$data['kode_pt']."'";
      }else{
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " a.kode_pt in (".$arrayTxt.")";
      }

      if (isset($data['no_skb']) && $data['no_skb'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="a.no_fkb='".$data['no_skb']."'";
      }

      if (isset($data['no_spb']) &&  $data['no_spb'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="a.no_fpb='".$data['no_spb']."'";
      }
      
      if (isset($data['kebun']) &&  $data['kebun'] != ""  &&  $data['kebun'] != "3"){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="d.jenis_kebun='".$data['kebun']."'";
      }

      if(isset($data['periode_awal']) && $data['periode_awal']!= "" && isset($data['periode_akhir']) && $data['periode_akhir'] != "") {
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .= "(date(a.tgl_fkb) between '".$data['periode_awal']."' and '".$data['periode_akhir']."')";
      }

      if (isset($data['dept']) &&  $data['dept'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="d.dept='".$data['dept']."'";
      }

       if (isset($data['kode_barcode']) &&  $data['kode_barcode'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="e.kode_barcode='".$data['kode_barcode']."'";
      }

      if (isset($data['kode_jenis']) &&  $data['kode_jenis'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="e.kode_jenis='".$data['kode_jenis']."'";
      }

      
      $query = $this->db->query("select a.*,b.alamat_p1,d.dept,
                                to_char(a.tgl_fkb,'DD/MM/YYYY') as tanggal_fkb,d.lokasi,
                                c.nama as nama1,
                                f.nama as nama2,
                                g.nama as nama3,

                                k.nama_organisasi as bagian_1,l.nama_organisasi as bagian_2,m.nama_organisasi as bagian_3,
                                q.id_approval as id_approval1,r.id_approval as id_approval2,s.id_approval as id_approval3,
                                to_char(q.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(r.tgl_approval,'DD/MM/YYYY') as tgl_approval2,to_char(s.tgl_approval,'DD/MM/YYYY') as tgl_approval3,e.lokasi as lokasi_blok,z.beban
                                from inventory.transaksi_fkb_heading a
                                LEFT JOIN accounting.tperusahaan b ON a.KODE_PT = b.KODE_PT
                                left join payroll.master_biodata c on  a.npk_ktu     = c.no_npk
                                left join inventory.transaksi_fpb_heading d on a.no_fpb=d.no_fpb
                                left join inventory.transaksi_fkb_detail e on e.no_fkb=a.no_fkb 

                                
                                LEFT JOIN payroll.master_biodata f ON  a.npk_gudang  = f.no_npk
                                LEFT JOIN payroll.master_biodata g ON  a.npk_penerima = g.no_npk

                                left join payroll.master_kelompok_organisasi k on c.bagian=k.kode_organisasi and k.kelompok_organisasi='6'
                                left join payroll.master_kelompok_organisasi l on f.bagian=l.kode_organisasi and l.kelompok_organisasi='6'
                                left join payroll.master_kelompok_organisasi m on g.bagian=m.kode_organisasi and m.kelompok_organisasi='6'


                                left join approval q on q.no_transaksi=a.no_fkb and q.no_npk=a.npk_ktu
                                left join approval r on r.no_transaksi=a.no_fkb and r.no_npk=a.npk_gudang
                                left join approval s on s.no_transaksi=a.no_fkb and s.no_npk=a.npk_penerima
                                
                                left join inventory.transaksi_fpb_heading z on a.no_fpb=z.no_fpb and a.kode_pt=z.kode_pt
                                "
                                

                                .$where."
                                group by
                                a.kode_pt ,
                                a.no_fpb ,
                                a.no_fkb ,
                                a.tgl_fkb,
                                a.npk_gudang ,
                                a.npk_ktu ,
                                a.npk_penerima ,
                                a.keterangan ,
                                a.total_harga,
                                a.flag ,
                                a.tgl_posting ,
                                a.id_posting ,
                                a.no_jurnal ,
                                a.insert_date ,
                                b.alamat_p1,c.nama ,d.dept,
                                a.tgl_fkb,d.lokasi,f.nama,g.nama,q.id_approval,r.id_approval,s.id_approval,q.tgl_approval,r.tgl_approval,s.tgl_approval,k.nama_organisasi,l.nama_organisasi,
                                m.nama_organisasi,e.lokasi,z.beban
                                ");
      return $query->result();
  }

 
























  //pragma mark report PR
  public function model_laporan_pr_heading_rep($data){
    $where = '';
    if ($data['lokasi'] != '3') {
      $where .= " AND tph.lokasi = '".$data['lokasi']."'";
    }

    if ($data['jenis'] != '3') {
      $where .= " AND tph.jenis_pr = '".$data['jenis']."'";
    }

    if ($data['no_pr'] != '' && $data['no_pr'] != '*') {
      $where .= " AND tph.no_pr = '".$data['no_pr']."'";
    }

    if (!empty($data['periode1']) && !empty($data['periode2'])) {
      $where .= " AND (date(tph.tgl_pr) BETWEEN '".$data['periode1']."' AND '".$data['periode2']."')";
    }

    if ($data['mata_uang'] != '' && $data['mata_uang'] != '*') {
      $where .= " AND tph.mata_uang = '".$data['mata_uang']."'";
    }

    if ($data['barcode'] != '' && $data['barcode'] != '*') {
      $where .= " AND tpd.kode_barcode = '".$data['barcode']."'";
    }

    if ($data['barang'] != '' && $data['barcode'] != '*') {
      $where .= " AND tpd.kode_jenis = '".$data['barang']."'";
    }

    $query = $this->db->query("SELECT tph.kode_pt, 
                tph.kode_pt,
                tph.no_pr,
                tph.no_ppb,
                tph.jenis_pr,
                tph.mata_uang, 
                date(tph.tgl_pr) as tgl_pr,
                tph.keterangan,
                tph.harga_s1,
                tph.harga_s2,
                tph.harga_s3,
                ms1.nama_suplier as nama_suplier1,
                ms2.nama_suplier as nama_suplier2,
                ms3.nama_suplier as nama_suplier3,
                ms1.telpon as telpon1,
                ms2.telpon as telpon2,
                ms3.telpon as telpon3,
                ms1.alamat_1 as alamata1,
                ms2.alamat_1 as alamata2,
                ms3.alamat_1 as alamata3,
                ms1.alamat_2 as alamatb1,
                ms2.alamat_2 as alamatb2,
                ms3.alamat_2 as alamatb3,
                mb1.nama as nama1,
                mb2.nama as nama2,
                mb3.nama as nama3,
                mb4.nama as nama4,
                mb5.nama as nama5,
                tph.flag,
                t.nama_pt,
                tph.harga_s1,
                tph.harga_s2,
                tph.harga_s3,
                tph.ongkos_s1,
                tph.ongkos_s2,
                tph.ongkos_s3,
                tph.\"USER\",
                date(tph.tgl_required) as tgl_required
                FROM inventory.transaksi_pr_heading tph
                INNER JOIN inventory.transaksi_pr_detail tpd ON tph.kode_pt = tpd.kode_pt AND tph.no_pr = tpd.no_pr
                LEFT JOIN accounting.tperusahaan t ON tph.KODE_PT = t.KODE_PT 
                LEFT JOIN sales.master_suplier ms1 ON tph.kode_pt = ms1.kode_pt AND tph.suplier_1 = ms1.kode_suplier and ms1.status='2'
                LEFT JOIN sales.master_suplier ms2 ON tph.kode_pt = ms2.kode_pt AND tph.suplier_2 = ms2.kode_suplier and ms2.status='2'
                LEFT JOIN sales.master_suplier ms3 ON tph.kode_pt = ms3.kode_pt AND tph.suplier_3 = ms3.kode_suplier and ms3.status='2'
                LEFT JOIN payroll.master_biodata mb1 ON tph.npk_request = mb1.no_npk
                LEFT JOIN payroll.master_biodata mb2 ON tph.npk_mng = mb2.no_npk
                LEFT JOIN payroll.master_biodata mb3 ON tph.npk_fc = mb3.no_npk
                LEFT JOIN payroll.master_biodata mb4 ON tph.npk_gm = mb4.no_npk
                LEFT JOIN payroll.master_biodata mb5 ON tph.npk_dir = mb5.no_npk
                WHERE tph.kode_pt = '".$data['site']."'".$where."
                GROUP BY tph.no_pr,tph.no_ppb,tph.kode_pt,tph.jenis_pr,tph.mata_uang,tph.tgl_pr,tph.tgl_required,ms1.nama_suplier, ms2.nama_suplier, ms3.nama_suplier,
                ms1.telpon, ms2.telpon, ms3.telpon, ms1.alamat_1, ms2.alamat_1, ms3.alamat_1, ms1.alamat_2, ms2.alamat_2, ms3.alamat_2, 
                mb1.nama, mb2.nama, mb3.nama, mb4.nama, mb5.nama, t.nama_pt,tph.keterangan,tph.harga_s1,tph.harga_s2,tph.harga_s3,tph.flag,
                tph.ongkos_s1,tph.ongkos_s2,tph.ongkos_s3,tph.\"USER\"");

    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    } 
  }

  public function model_laporan_pr_detail_rep($data){
    $where = '';
    if ($data['lokasi'] != '3') {
      $where .= " AND tph.lokasi = '".$data['lokasi']."'";
    }

    if ($data['jenis'] != '3') {
      $where .= " AND tph.jenis_pr = '".$data['jenis']."'";
    }

    if ($data['no_pr'] != '' && $data['no_pr'] != '*') {
      $where .= " AND tph.no_pr = '".$data['no_pr']."'";
    }

    if (!empty($data['periode1']) && !empty($data['periode2'])) {
      $where .= " AND (date(tph.tgl_pr) BETWEEN '".$data['periode1']."' AND '".$data['periode2']."')";
    }

    if ($data['mata_uang'] != '' && $data['mata_uang'] != '*') {
      $where .= " AND tph.mata_uang = '".$data['mata_uang']."'";
    }

    if ($data['barcode'] != '' && $data['barcode'] != '*') {
      $where .= " AND tpd.kode_barcode = '".$data['barcode']."'";
    }

    if ($data['barang'] != '' && $data['barang'] != '*') {
      $where .= " AND tpd.kode_jenis = '".$data['barang']."'";
    }

    $query = $this->db->query("SELECT 
                tpd.kode_pt,
                tpd.no_pr,
                tph.no_ppb,
                tpd.kode_barcode,
                mb.nama_barang,
                mba.nama_barang as nama_barang_asset,
                tpd.jumlah,
                tpd.satuan,
                tpd.satuan_s1_harga,
                tpd.satuan_s2_harga,
                tpd.satuan_s3_harga
                FROM inventory.transaksi_pr_heading tph
                INNER JOIN inventory.transaksi_pr_detail tpd ON tph.kode_pt = tpd.kode_pt AND tph.no_pr = tpd.no_pr
                LEFT JOIN inventory.master_barang mb ON tph.kode_pt =  mb.kode_pt AND tpd.kode_barcode = mb.kode_barcode
                LEFT JOIN inventory.master_barang_asset mba ON tph.kode_pt =  mba.kode_pt AND tpd.kode_barcode = mba.kode_barcode
                WHERE tph.kode_pt = '".$data['site']."'".$where);

    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    } 
  }


  public function model_laporan_pr_rekap($data){
    $where = '';
    if ($data['lokasi'] != '3') {
      $where .= " AND tph.lokasi = '".$data['lokasi']."'";
    }

    if ($data['jenis'] != '3') {
      $where .= " AND tph.jenis_pr = '".$data['jenis']."'";
    }

    if ($data['no_pr'] != '' && $data['no_pr'] != '*') {
      $where .= " AND tph.no_pr = '".$data['no_pr']."'";
    }

    if (!empty($data['periode1']) && !empty($data['periode2'])) {
      $where .= " AND (date(tph.tgl_pr) BETWEEN '".$data['periode1']."' AND '".$data['periode2']."')";
    }

    if ($data['mata_uang'] != '' && $data['mata_uang'] != '*') {
      $where .= " AND tph.mata_uang = '".$data['mata_uang']."'";
    }

    if ($data['barcode'] != '' && $data['barcode'] != '*') {
      $where .= " AND tpd.kode_barcode = '".$data['barcode']."'";
    }

    if ($data['barang'] != '' && $data['barcode'] != '*') {
      $where .= " AND tpd.kode_jenis = '".$data['barang']."'";
    }

    $query = $this->db->query("SELECT tph.kode_pt, 
                tph.kode_pt,
                tph.no_pr,
                tph.no_ppb,
                tph.jenis_pr,
                tph.mata_uang, 
                date(tph.tgl_pr) as tgl_pr, 
                mb.nama as nama_request,
                tph.keterangan,
                (CASE 
                    WHEN tph.\"USER\" = '1' THEN tph.harga_s1 
                    WHEN tph.\"USER\" = '2' THEN tph.harga_s2 
                    ELSE tph.harga_s3 
                  END) AS total
                FROM inventory.transaksi_pr_heading tph
                INNER JOIN inventory.transaksi_pr_detail tpd ON tph.kode_pt = tpd.kode_pt AND tph.no_pr = tpd.no_pr
                LEFT JOIN payroll.master_biodata mb ON tph.kode_pt = mb.kode_pt AND tph.npk_request = mb.no_npk
                WHERE tph.kode_pt = '".$data['site']."'".$where);
      if ($query->num_rows() > 0) {
        return $query->result();
      } else {
        return false;
      } 
  }

  public function group_dept_skb($data){
     $where="";

      if (isset($data['kode_pt']) &&  $data['kode_pt'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="a.kode_pt='".$data['kode_pt']."'";
      }else{
         if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " a.kode_pt in (".$arrayTxt.")";
      }

      if (isset($data['no_skb']) && $data['no_skb'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="a.no_fkb='".$data['no_skb']."'";
      }

      if (isset($data['no_spb']) &&  $data['no_spb'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="a.no_fpb='".$data['no_spb']."'";
      }
      
      if (isset($data['kebun']) &&  $data['kebun'] != "" &&  $data['kebun'] != "3"){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="b.jenis_kebun='".$data['kebun']."'";
      }

      if(isset($data['periode_awal']) && $data['periode_awal']!= "" && isset($data['periode_akhir']) && $data['periode_akhir'] != "") {
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .= "(date(a.tgl_fkb) between '".$data['periode_awal']."' and '".$data['periode_akhir']."')";
      }

      if (isset($data['dept']) &&  $data['dept'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="b.dept='".$data['dept']."'";
      }

      if (isset($data['kode_barcode']) &&  $data['kode_barcode'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="c.kode_barcode='".$data['kode_barcode']."'";
      }

      if (isset($data['kode_jenis']) &&  $data['kode_jenis'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="c.kode_jenis='".$data['kode_jenis']."'";
      }

    $query = $this->db->query("select b.dept from inventory.transaksi_fkb_heading a
                              left join inventory.transaksi_fpb_heading b on a.no_fpb=b.no_fpb
                              left join inventory.transaksi_fkb_detail c on c.no_fkb=a.no_fkb"
                              .$where."
                              group by b.dept order by b.dept
                              ");

    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    } 
  }

  public function group_lokasi_skb($data){
    $where="";

      if (isset($data['kode_pt']) &&  $data['kode_pt'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="a.kode_pt='".$data['kode_pt']."'";
      }else{
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " a.kode_pt in (".$arrayTxt.")";
      }

      if (isset($data['no_skb']) && $data['no_skb'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="a.no_fkb='".$data['no_skb']."'";
      }

      if (isset($data['no_spb']) &&  $data['no_spb'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="a.no_fpb='".$data['no_spb']."'";
      }
      
      if (isset($data['kebun']) &&  $data['kebun'] != "" &&  $data['kebun'] != "3"){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="c.jenis_kebun='".$data['kebun']."'";
      }

      if(isset($data['periode_awal']) && $data['periode_awal']!= "" && isset($data['periode_akhir']) && $data['periode_akhir'] != "") {
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .= "(date(a.tgl_fkb) between '".$data['periode_awal']."' and '".$data['periode_akhir']."')";
      }

      if (isset($data['dept']) &&  $data['dept'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="c.dept='".$data['dept']."'";
      }
    if (isset($data['kode_barcode']) &&  $data['kode_barcode'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="d.kode_barcode='".$data['kode_barcode']."'";
      }

      if (isset($data['kode_jenis']) &&  $data['kode_jenis'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="d.kode_jenis='".$data['kode_jenis']."'";
      }

    $query = $this->db->query("select b.lokasi,c.dept from inventory.transaksi_fkb_heading a
                                left join inventory.transaksi_fkb_detail b on a.no_fkb=b.no_fkb
                                left join inventory.transaksi_fpb_heading c on a.no_fpb=c.no_fpb
                                left join inventory.transaksi_fkb_detail d on d.no_fkb=a.no_fkb ".$where."
                                group by b.lokasi,c.dept order by b.lokasi
                              ");

    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    } 
  }

  public function pt_master_barang($data){
    $where="";
   if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.kode_pt='".$data['kode_pt']."'";
    }else{
         if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " a.kode_pt in (".$arrayTxt.")";
      }

    if (isset($data['dept']) && $data['dept']!= ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.dept='".$data['dept']."'";
    }
    if (isset($data['jenis']) && $data['jenis'] != ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.kode_jenis='".$data['jenis']."'";
    }
     if (isset($data['barcode']) and $data['barcode'] != ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.kode_barcode='".$data['barcode']."'";
    }

    if (isset($data['dept']) and $data['dept'] != ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.dept='".$data['dept']."'";
    }

    if (isset($data['stock1']) and $data['stock1'] != "" and isset($data['stock2']) and $data['stock2'] != ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.stok_akhir between '".$data['stock1']."' and '".$data['stock2']."'";
    }

    if (isset($data['harga1']) and $data['harga1'] != "" and isset($data['harga2']) and $data['harga2'] != ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.harga_pokok between '".$data['stock1']."' and '".$data['stock2']."'";
    }
    $query=$this->db->query("select a.kode_pt, b.nama_pt from inventory.master_barang a 
                              left join accounting.tperusahaan b on a.kode_pt = b.kode_pt ".$where." 
                              group by a.kode_pt,b.nama_pt order by a.kode_pt ");
    //if ($query->num_rows() > 0) {
      return $query->result();
   // } else {
     // return false;
   // }
  }

  public function kode_jenis_master_barang($data){
    $where ="";
   if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.kode_pt='".$data['kode_pt']."'";
    }else{
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " a.kode_pt in (".$arrayTxt.")";
      }

    if (isset($data['jenis']) && $data['jenis'] != ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.kode_jenis='".$data['jenis']."'";
    }
     if (isset($data['barcode']) and $data['barcode'] != ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.kode_barcode='".$data['barcode']."'";
    }

    if (isset($data['dept']) and $data['dept'] != ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.dept='".$data['dept']."'";
    }

    if (isset($data['stock1']) and $data['stock1'] != "" and isset($data['stock2']) and $data['stock2'] != ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.stok_akhir between '".$data['stock1']."' and '".$data['stock2']."'";
    }

    if (isset($data['harga1']) and $data['harga1'] != "" and isset($data['harga2']) and $data['harga2'] != ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.harga_pokok between '".$data['stock1']."' and '".$data['stock2']."'";
    }
    $query=$this->db->query("select a.kode_jenis,b.nama_jenis,b.kode_pt from inventory.master_barang a 
                              left join inventory.master_jenis_barang b on b.kode_jenis=a.kode_jenis and a.kode_pt=b.kode_pt
                               and b.jenis_barang='1' ".$where."
                              group by a.kode_jenis,b.nama_jenis,b.kode_pt order by a.kode_jenis 
  ");
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  
  //pragma mark laporan fpb
  public function model_laporan_fpb_rekap($data){
    $where = '';
    if ($data['closed'] != '3') {
      $where .= " AND tfh.status_fpb = '".$data['closed']."'";
    }

    if ($data['lokasi'] != '' && $data['lokasi'] != '*') {
      $where .= " AND tfh.lokasi = '".$data['lokasi']."'";
    }

    if ($data['asset'] != ''  && $data['asset'] != '*') {
      $where .= " AND tfh.lokasi = '".$data['asset']."'";
    }

    if ($data['no_fpb'] != ''  && $data['no_fpb'] != '*') {
      $where .= " AND tfh.no_fpb = '".$data['no_fpb']."'";
    }

    if (!empty($data['periode1']) && !empty($data['periode2'])) {
      $where .= " AND (date(tfh.tgl_fpb) BETWEEN '".$data['periode1']."' AND '".$data['periode2']."')";
    }

    if ($data['dept'] != '' && $data['dept'] != '6') {
      $where .= " AND tfh.dept = '".$data['dept']."'";
    }

    if ($data['barcode'] != ''  && $data['barcode'] != '*') {
      $where .= " AND tfd.kode_barcode = '".$data['barcode']."'";
    }

    if ($data['barang'] != ''  && $data['barang'] != '*') {
      $where .= " AND tfd.kode_jenis = '".$data['barang']."'";
    }

    $query = $this->db->query("SELECT
                tfh.kode_pt,
                tfh.no_fpb,
                date(tfh.tgl_fpb) as tgl_fpb, 
                tfh.keterangan,
                tfh.total_harga as total
                FROM inventory.transaksi_fpb_heading tfh
                INNER JOIN inventory.transaksi_fpb_detail tfd ON tfh.kode_pt = tfd.kode_pt AND tfh.no_fpb = tfd.no_fpb
                WHERE tfh.kode_pt = '".$data['site']."'".$where);
      if ($query->num_rows() > 0) {
        return $query->result();
      } else {
        return false;
      } 
  }

  public function model_laporan_fpb_heading($data){
    $data['no_fpb'] = str_replace('_','/',$data['no_fpb']);

    if (isset($data['is_rep'])) {
      $where = '';
      if ($data['closed'] != '3') {
        $where .= " AND tfh.status_fpb = '".$data['closed']."'";
      }

      if ($data['lokasi'] != ''  && $data['lokasi'] != '*') {
        $where .= " AND tfh.lokasi = '".$data['lokasi']."'";
      }

      if ($data['asset'] != ''  && $data['asset'] != '*') {
        $where .= " AND tfh.lokasi = '".$data['asset']."'";
      }

      if ($data['no_fpb'] != ''  && $data['no_fpb'] != '*') {
        $where .= " AND tfh.no_fpb = '".$data['no_fpb']."'";
      }

      if (!empty($data['periode1']) && !empty($data['periode2'])) {
        $where .= " AND (date(tfh.tgl_fpb) BETWEEN '".$data['periode1']."' AND '".$data['periode2']."')";
      }

      if ($data['dept'] != ''  && $data['dept'] != '6') {
        $where .= " AND tfh.dept = '".$data['dept']."'";
      }

      if ($data['barcode'] != ''  && $data['barcode'] != '*') {
        $where .= " AND tfd.kode_barcode = '".$data['barcode']."'";
      }

      if ($data['barang'] != ''  && $data['barang'] != '*') {
        $where .= " AND tfd.kode_jenis = '".$data['barang']."'";
      }

      $query = $this->db->query("SELECT tfh.*,
                            date(tfh.tgl_fpb) as tgl_fpb,
                            mb.nama as nama_pemohon
                            FROM inventory.transaksi_fpb_heading tfh
                            INNER JOIN inventory.transaksi_fpb_detail tfd ON tfh.kode_pt = tfd.kode_pt AND tfh.no_fpb = tfd.no_fpb
                            LEFT JOIN payroll.master_biodata mb ON tfh.kode_pt = mb.kode_pt AND tfh.npk_pemohon = mb.no_npk
                            WHERE tfh.kode_pt = '".$data['site']."'".$where);
    }else{
      $query = $this->db->query("SELECT a.*,
                            date(a.tgl_fpb) as tgl_fpb,
                            b.nama as nama1,
                            c.nama as nama2,
                            d.nama as nama3,

                            k.nama_organisasi as bagian_1,l.nama_organisasi as bagian_2,m.nama_organisasi as bagian_3,
                            q.id_approval as id_approval1,r.id_approval as id_approval2,s.id_approval as id_approval3,
                            to_char(q.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(r.tgl_approval,'DD/MM/YYYY') as tgl_approval2,to_char(s.tgl_approval,'DD/MM/YYYY') as tgl_approval3
                            FROM inventory.transaksi_fpb_heading a
                            LEFT JOIN payroll.master_biodata b ON  a.npk_ktu = b.no_npk
                            LEFT JOIN payroll.master_biodata c ON  a.npk_atasan = c.no_npk
                            LEFT JOIN payroll.master_biodata d ON  a.npk_pemohon = d.no_npk

                            left join payroll.master_kelompok_organisasi k on b.bagian=k.kode_organisasi and k.kelompok_organisasi='6'
                            left join payroll.master_kelompok_organisasi l on c.bagian=l.kode_organisasi and l.kelompok_organisasi='6'
                            left join payroll.master_kelompok_organisasi m on d.bagian=m.kode_organisasi and m.kelompok_organisasi='6'


                            left join approval q on q.no_transaksi=a.no_fpb and q.no_npk=a.npk_ktu
                            left join approval r on r.no_transaksi=a.no_fpb and r.no_npk=a.npk_atasan
                            left join approval s on s.no_transaksi=a.no_fpb and s.no_npk=a.npk_pemohon
                                  
                            WHERE a.kode_pt = '".$data['site']."' and a.no_fpb = '".$data['no_fpb']."'");
    }
    return $query->result();
  }

  public function model_laporan_fpb_detail($data){
    $data['no_fpb'] = str_replace('_','/',$data['no_fpb']);

    //if (isset($data['is_rep'])) {
      $where = '';
      if ($data['closed'] != '3' && isset($data['closed'])) {
        $where .= " AND tfh.status_fpb = '".$data['closed']."'";
      }
      
      if (isset($data['lokasi']) && $data['lokasi'] != ''  && $data['lokasi'] != '*') {
        $where .= " AND tfh.lokasi = '".$data['lokasi']."'";
      }

      if ( isset($data['asset']) && $data['asset'] != ''  && $data['asset'] != '*') {
        $where .= " AND tfh.lokasi = '".$data['asset']."'";
      }

      if ( isset($data['no_fpb']) && $data['no_fpb'] != ''  && $data['no_fpb'] != '*') {
        $where .= " AND tfh.no_fpb = '".$data['no_fpb']."'";
      }

      if ( isset($data['no_fpb']) && !empty($data['periode1']) && !empty($data['periode2'])) {
        $where .= " AND (date(tfh.tgl_fpb) BETWEEN '".$data['periode1']."' AND '".$data['periode2']."')";
      }

      if ( isset($data['dept']) && $data['dept'] != ''  && $data['dept'] != '6') {
        $where .= " AND tfh.dept = '".$data['dept']."'";
      }

      if ( isset($data['barcode']) && $data['barcode'] != ''  && $data['barcode'] != '*') {
        $where .= " AND tfd.kode_barcode = '".$data['barcode']."'";
      }

      if ( isset($data['barang']) && $data['barang'] != ''  && $data['barang'] != '*') {
        $where .= " AND tfd.kode_jenis = '".$data['barang']."'";
      }

      $query = $this->db->query("SELECT tfd.*,tfh.is_mutasi,
                            case when tfh.beban='1' then
                                 tfd.lokasi
                            else
                                c.nama_barang
                            end as kode_lokasi,
                            case when tfh.beban='1' then
                                 tfd.jenis_lokasi
                            else
                                d.nama_jenis
                            end as nama_jenis  FROM inventory.transaksi_fpb_detail tfd 
                            INNER JOIN inventory.transaksi_fpb_heading tfh ON tfh.kode_pt = tfd.kode_pt AND tfh.no_fpb = tfd.no_fpb
                            left join inventory.master_barang_asset c on tfd.kode_pt=c.kode_pt and tfd.lokasi=c.kode_barcode
                            left join inventory.master_jenis_barang d on tfd.kode_pt=d.kode_pt and tfd.jenis_lokasi=d.kode_jenis and d.jenis_barang='2'
                            WHERE tfd.kode_pt = '".$data['site']."'".$where);
    // }else{
    //   $query = $this->db->query("SELECT * FROM inventory.transaksi_fpb_detail
    //                         WHERE kode_pt = '".$data['site']."' and no_fpb = '".$data['no_fpb']."'");
    // }
    return $query->result();
  }

  //pragma mark laporan pemutihan
  public function model_laporan_pemutihan_rekap($data){
    $where = '';
    if ($data['lokasi'] != '3') {
      $where .= " AND tph.lokasi = '".$data['lokasi']."'";
    }

    if ($data['jenis'] != '3') {
      $where .= " AND tph.status_barang = '".$data['jenis']."'";
    }

    if ($data['no_ba'] != '' && $data['no_ba'] != '*') {
      $where .= " AND tph.no_ba = '".$data['no_ba']."'";
    }

    if (!empty($data['periode1']) && !empty($data['periode2'])) {
      $where .= " AND (date(tph.tgl_ba) BETWEEN '".$data['periode1']."' AND '".$data['periode2']."')";
    }

    if ($data['barcode'] != '' && $data['barcode'] != '*') {
      $where .= " AND tpd.kode_barcode = '".$data['barcode']."'";
    }

    if ($data['barang'] != '' && $data['barang'] != '*') {
      $where .= " AND tpd.kode_jenis = '".$data['barang']."'";
    }

    $query = $this->db->query("SELECT 
                tph.kode_pt,
                tph.no_ba,
                tph.status_barang,
                tph.lokasi, 
                date(tph.tgl_ba) as tgl_ba, 
                mb.nama as nama_gudang,
                tph.keterangan,
                tph.total
                FROM inventory.transaksi_pemutihan_heading tph
                INNER JOIN inventory.transaksi_pemutihan_detail tpd ON tph.kode_pt = tpd.kode_pt AND tph.no_ba = tpd.no_ba
                LEFT JOIN payroll.master_biodata mb ON tph.kode_pt = mb.kode_pt AND tph.npk_gudang = mb.no_npk
                WHERE tph.kode_pt = '".$data['site']."'".$where."
                GROUP BY tph.kode_pt,tph.no_ba,tph.tgl_ba,mb.nama,tph.status_barang,tph.lokasi,tph.keterangan,tph.total");
      if ($query->num_rows() > 0) {
        return $query->result();
      } else {
        return false;
      } 
  }

  public function model_laporan_pemutihan_heading($data){
    $data['no_ba'] = str_replace('_','/',$data['no_ba']);
    if (isset($data['report']) && $data['report'] != "") {
      $where = '';
      if ($data['lokasi'] != '3') {
        $where .= " AND tph.lokasi = '".$data['lokasi']."'";
      }

      if ($data['jenis'] != '3') {
        $where .= " AND tph.status_barang = '".$data['jenis']."'";
      }

      if ($data['no_ba'] != '' && $data['no_ba'] != '*') {
        $where .= " AND tph.no_ba = '".$data['no_ba']."'";
      }

      if (!empty($data['periode1']) && !empty($data['periode2'])) {
        $where .= " AND (date(tph.tgl_ba) BETWEEN '".$data['periode1']."' AND '".$data['periode2']."')";
      }

      if ($data['barcode'] != '' && $data['barcode'] != '*') {
        $where .= " AND tpd.kode_barcode = '".$data['barcode']."'";
      }

      if ($data['barang'] != '' && $data['barang'] != '*') {
        $where .= " AND tpd.kode_jenis = '".$data['barang']."'";
      }

      $query = $this->db->query("SELECT 
                tph.kode_pt,
                tph.no_ba,
                tph.status_barang,
                tph.lokasi, 
                date(tph.tgl_ba) as tgl_ba, 
                b.nama as nama_fc,
                c.nama as nama_ktu,
                d.nama as nama_gudang,
                tph.keterangan,
                tph.total,
                tph.flag,
                e.nama_pt
                FROM inventory.transaksi_pemutihan_heading tph
                INNER JOIN inventory.transaksi_pemutihan_detail tpd ON tph.kode_pt = tpd.kode_pt AND tph.no_ba = tpd.no_ba
                LEFT JOIN payroll.master_biodata b ON tph.kode_pt = b.kode_pt AND tph.npk_fc = b.no_npk
                LEFT JOIN payroll.master_biodata c ON tph.kode_pt = c.kode_pt AND tph.npk_ktu = c.no_npk
                LEFT JOIN payroll.master_biodata d ON tph.kode_pt = d.kode_pt AND tph.npk_gudang = d.no_npk
                LEFT JOIN accounting.tperusahaan e ON tph.KODE_PT = e.KODE_PT
                WHERE tph.kode_pt = '".$data['site']."'".$where."");
    }else{
      if ($data['modul'] == 'report#1' || $data['modul'] == 'report') {
        $query = $this->db->query("SELECT a.*,
                            date(a.tgl_ba) as tgl_ba,
                            b.nama as nama_fc,
                            c.nama as nama_ktu,
                            d.nama as nama_gudang,
                            e.nama_pt,
                            p.id_approval as id_approval1,q.id_approval as id_approval2,r.id_approval as id_approval3,
                            to_char(p.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(q.tgl_approval,'DD/MM/YYYY') as tgl_approval2,to_char(r.tgl_approval,'DD/MM/YYYY') as tgl_approval3,
                            k.nama_organisasi as bagian_1,
                            l.nama_organisasi as bagian_2,
                            m.nama_organisasi as bagian_3,a.total
                            FROM inventory.transaksi_pemutihan_heading a
                            LEFT JOIN payroll.master_biodata b ON a.npk_fc = b.no_npk
                            LEFT JOIN payroll.master_biodata c ON a.npk_ktu = c.no_npk
                            LEFT JOIN payroll.master_biodata d ON a.npk_gudang = d.no_npk
                            LEFT JOIN accounting.tperusahaan e ON a.KODE_PT = e.KODE_PT

                              left join payroll.master_kelompok_organisasi k on b.bagian=k.kode_organisasi and k.kelompok_organisasi='6'
                              left join payroll.master_kelompok_organisasi l on c.bagian=l.kode_organisasi and l.kelompok_organisasi='6'
                              left join payroll.master_kelompok_organisasi m on d.bagian=m.kode_organisasi and m.kelompok_organisasi='6'
   
                              

                              left join approval p on p.no_transaksi=a.no_ba and p.no_npk=a.npk_fc 
                              left join approval q on q.no_transaksi=a.no_ba and q.no_npk=a.npk_ktu
                              left join approval r on r.no_transaksi=a.no_ba and r.no_npk=a.npk_gudang

                            WHERE a.kode_pt = '".$data['site']."' and a.no_ba = '".$data['no_ba']."'");
      }else{
        $query = $this->db->query("SELECT a.*,
                              date(a.tgl_ba) as tgl_ba,
                              b.nama_pt
                              FROM inventory.transaksi_pemutihan_heading a
                              LEFT JOIN accounting.tperusahaan b ON a.KODE_PT = b.KODE_PT
                              WHERE a.kode_pt = '".$data['site']."' and a.no_ba = '".$data['no_ba']."'");
      } 
    }
    return $query->result();
  }

  public function model_laporan_pemutihan_detail($data){
    $data['no_ba'] = str_replace('_','/',$data['no_ba']);
    if (isset($data['report']) && $data['report'] != "") {
      $where = '';
      if ($data['lokasi'] != '3') {
        $where .= " AND tph.lokasi = '".$data['lokasi']."'";
      }

      if ($data['jenis'] != '3') {
        $where .= " AND tph.status_barang = '".$data['jenis']."'";
      }

      if ($data['no_ba'] != '' && $data['no_ba'] != '*') {
        $where .= " AND tph.no_ba = '".$data['no_ba']."'";
      }

      if (!empty($data['periode1']) && !empty($data['periode2'])) {
        $where .= " AND (date(tph.tgl_ba) BETWEEN '".$data['periode1']."' AND '".$data['periode2']."')";
      }

      if ($data['barcode'] != '' && $data['barcode'] != '*') {
        $where .= " AND tpd.kode_barcode = '".$data['barcode']."'";
      }

      if ($data['barang'] != '' && $data['barang'] != '*') {
        $where .= " AND tpd.kode_jenis = '".$data['barang']."'";
      }

      $query = $this->db->query("SELECT tpd.*, b.satuan 
                            FROM inventory.transaksi_pemutihan_detail tpd
                            INNER JOIN inventory.transaksi_pemutihan_heading tph ON tpd.kode_pt = tph.kode_pt AND tpd.no_ba = tph.no_ba
                            LEFT JOIN inventory.master_barang b ON tpd.kode_pt = b.kode_pt AND tpd.kode_barcode = b.kode_barcode
                            WHERE tpd.kode_pt = '".$data['site']."'".$where);
    }else{
      $query = $this->db->query("SELECT a.*, b.satuan 
                            FROM inventory.transaksi_pemutihan_detail a
                            LEFT JOIN inventory.master_barang b ON a.kode_pt = b.kode_pt AND a.kode_barcode = b.kode_barcode
                            WHERE a.kode_pt = '".$data['site']."' and a.no_ba = '".$data['no_ba']."'");
    }
    return $query->result();
  }

  public function pt_master_asset($data){
    $where="";
   if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.kode_pt='".$data['kode_pt']."'";
    }else{
         if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " a.kode_pt in (".$arrayTxt.")";
      }
      
    if (isset($data['dept']) && $data['dept']!= ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.dept='".$data['dept']."'";
    }
    if (isset($data['jenis']) && $data['jenis'] != ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.kode_jenis='".$data['jenis']."'";
    }
     if (isset($data['barcode']) and $data['barcode'] != ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.kode_barcode='".$data['barcode']."'";
    }

    if (isset($data['dept']) and $data['dept'] != ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.dept='".$data['dept']."'";
    }

    if (isset($data['pic']) and $data['pic'] != ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.npk_pic='".$data['pic']."'";
    }

    if (isset($data['status']) and $data['status'] != ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.status_asset='".$data['status']."'";
    }

    /*if (isset($data['stock1']) and $data['stock1'] != "" and isset($data['stock2']) and $data['stock2'] != ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.stok_akhir between '".$data['stock1']."' and '".$data['stock2']."'";
    }

    if (isset($data['harga1']) and $data['harga1'] != "" and isset($data['harga2']) and $data['harga2'] != ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.harga_pokok between '".$data['stock1']."' and '".$data['stock2']."'";
    }*/
    $query=$this->db->query("select a.kode_pt, b.nama_pt from inventory.master_barang_asset a 
                              left join accounting.tperusahaan b on a.kode_pt = b.kode_pt ".$where." 
                              group by a.kode_pt,b.nama_pt order by a.kode_pt ");
      return $query->result();

  }

  public function kode_jenis_master_asset($data){
    $where ="";
   if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.kode_pt='".$data['kode_pt']."'";
    }else{
         if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " a.kode_pt in (".$arrayTxt.")";
      }

    if (isset($data['jenis']) && $data['jenis'] != ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.kode_jenis='".$data['jenis']."'";
    }
     if (isset($data['barcode']) and $data['barcode'] != ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.kode_barcode='".$data['barcode']."'";
    }

    if (isset($data['dept']) and $data['dept'] != ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.dept='".$data['dept']."'";
    }

    if (isset($data['pic']) and $data['pic'] != ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.npk_pic='".$data['pic']."'";
    }

    if (isset($data['status']) and $data['status'] != ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.status_asset='".$data['status']."'";
    }

    /*if (isset($data['stock1']) and $data['stock1'] != "" and isset($data['stock2']) and $data['stock2'] != ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.stok_akhir between '".$data['stock1']."' and '".$data['stock2']."'";
    }

    if (isset($data['harga1']) and $data['harga1'] != "" and isset($data['harga2']) and $data['harga2'] != ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.harga_pokok between '".$data['stock1']."' and '".$data['stock2']."'";
    }*/
    $query=$this->db->query("select a.kode_jenis,b.nama_jenis,b.kode_pt from inventory.master_barang_asset a 
                              left join inventory.master_jenis_barang b on b.kode_jenis=a.kode_jenis and a.kode_pt=b.kode_pt
                               and b.jenis_barang='2' ".$where."
                              group by a.kode_jenis,b.nama_jenis,b.kode_pt order by a.kode_jenis 
  ");
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }


  public function history_ppb($data){
      $where = '';
      $where2 = '';

      $inti = (int)$data['site']-1;
      $plasma = (int)$data['site']+1;
      
      if ($data['lokasi'] != '3') {
        $where .= " AND tph.lokasi = '".$data['lokasi']."'";
      }

      if ($data['jenis'] != '3') {
        $where .= " AND tph.jenis_ppb = '".$data['jenis']."'";
      }

      if ($data['no_ppb'] != '' && $data['no_ppb'] != '*') {
        $where .= " AND tph.no_ppb = '".$data['no_ppb']."'";
      }

      if (!empty($data['periode1']) && !empty($data['periode2']) && $data['no_ppb'] == '') {
        $where .= " AND (date(tph.tgl_ppb) BETWEEN '".$data['periode1']."' AND '".$data['periode2']."')";
      }

      if ($data['barcode'] != '' && $data['barcode'] != '*') {
        $where .= " AND tpd.kode_barcode = '".$data['barcode']."'";
      }

      if ($data['barang'] != '' && $data['barang'] != '*') {
        $where .= " AND tpd.kode_jenis = '".$data['barang']."'";
      }

      if ($data['site'] != '' && $data['site'] != '*') {
        $where .= " AND tph.kode_pt = '".$data['site']."'";
        $where2 .= " and (a.kode_pt = '".$data['site']."' or a.kode_pt='".$inti."' or a.kode_pt='".$plasma."')";
      }

      if (isset($data['kode_suplier']) && $data['kode_suplier'] != '') {
        $where .= " AND s.kode_suplier = '".$data['kode_suplier']."'";
      }

      if ($data['status'] != '' && $data['status'] == '1') {
        $where .= " AND tph.tgl_posting  is null ";
      }else if ($data['status'] != '' && $data['status'] == '2') {
        $where .= " AND tph.tgl_posting  is not null ";
      }

      if(isset($data['status_bayar'])) {
          if ($data['status_bayar'] != '' && $data['status_bayar'] == '1') {
            $where .= " AND w.tgl_realisasi  is not null ";
          }else if ($data['status_bayar'] != '' && $data['status_bayar'] == '2') {
            $where .= " AND w.tgl_realisasi  is null ";
          }        
      } 

      $query = $this->db->query("SELECT tph.kode_pt, 

                                     tph.no_ppb, 
                                     tph.jenis_ppb, 
                                     tph.lokasi, 
                                     To_char(tph.tgl_ppb, 'DD/MM/YYYY')       AS tgl_ppb,                                      
                                     b.nama                                AS nama_req, 
                                     h.nama_organisasi                     AS bagian_req, 
                                     c.nama                                AS nama_mng, 
                                     i.nama_organisasi                     AS bagian_mng, 
                                     d.nama                                AS nama_fc, 
                                     j.nama_organisasi                     AS bagian_fc, 
                                     e.nama                                AS nama_gm, 
                                     k.nama_organisasi                     AS bagian_gm, 
                                     f.nama                                AS nama_dir, 
                                     l.nama_organisasi                     AS bagian_dir, 
                                     g.nama_pt, 
                                     m.id_approval                         AS id_approval1, 
                                     n.id_approval                         AS id_approval2, 
                                     o.id_approval                         AS id_approval3, 
                                     p.id_approval                         AS id_approval4, 
                                     q.id_approval                         AS id_approval5, 
                                     To_char(m.tgl_approval, 'DD/MM/YYYY') AS tgl_approval1, 
                                     To_char(n.tgl_approval, 'DD/MM/YYYY') AS tgl_approval2, 
                                     To_char(o.tgl_approval, 'DD/MM/YYYY') AS tgl_approval3, 
                                     To_char(p.tgl_approval, 'DD/MM/YYYY') AS tgl_approval4, 
                                     To_char(q.tgl_approval, 'DD/MM/YYYY') AS tgl_approval5, 
                                     g.nama_pt, 
                                     tph.flag, 
                                     tph.keterangan as keterangan_ppb, 
                                     tph.tgl_posting, 
                                     r.no_pr, 
                                     To_char(r.tgl_pr, 'DD/MM/YYYY')       AS tgl_pr, 
                                     r.keterangan as keterangan_pr, 
                                     s.no_po, 
                                     To_char(s.tgl_po, 'DD/MM/YYYY')       AS tgl_po, 
                                     u.nama_suplier, 
                                     t.no_ttg, 
                                     To_char(t.tgl_ttg, 'DD/MM/YYYY')      AS tanggal_ttg, t.total_harga as total_harga,
                                     t.keterangan as keterangan_ttg,v.no_transaksi as no_voucher,w.no_transaksi as no_bpu,v.keterangan as keterangan_voucher,v.tgl_voucher,
                                     w.tgl_bpu, w.tgl_realisasi,
                                     to_char(x.tgl_approval,'DD/MM/YYYY') as tgl_approval,w.total as total_bpu,w.keterangan_vc ,w.keterangan_bpu,
                                     (case when w.keterangan_bpu is null THEN
                                        t.total_harga 
                                      else
                                        w.total
                                      end) as total_ttg,

                                     s.total_harga as total_po,ss.nama_suplier
                              FROM   inventory.transaksi_ppb_heading tph 
                                     left join inventory.transaksi_ppb_detail tpd  on tph.kode_pt=tpd.kode_pt and tph.no_ppb=tpd.no_ppb
                                     LEFT JOIN approval x on x.no_transaksi=tph.no_ppb and x.tingkat='1'
                                     LEFT JOIN payroll.master_biodata b 
                                            ON tph.npk_request = b.no_npk 
                                     LEFT JOIN payroll.master_biodata c 
                                            ON tph.npk_mng = c.no_npk 
                                     LEFT JOIN payroll.master_biodata d 
                                            ON tph.npk_fc = d.no_npk 
                                     LEFT JOIN payroll.master_biodata e 
                                            ON tph.npk_gm = e.no_npk 
                                     LEFT JOIN payroll.master_biodata f 
                                            ON tph.npk_dir = f.no_npk 
                                     LEFT JOIN accounting.tperusahaan g 
                                            ON tph.kode_pt = g.kode_pt 
                                     LEFT JOIN payroll.master_kelompok_organisasi h 
                                            ON b.bagian = h.kode_organisasi 
                                               AND h.kelompok_organisasi = '6' 
                                     LEFT JOIN payroll.master_kelompok_organisasi i 
                                            ON c.bagian = i.kode_organisasi 
                                               AND i.kelompok_organisasi = '6' 
                                     LEFT JOIN payroll.master_kelompok_organisasi j 
                                            ON d.bagian = j.kode_organisasi 
                                               AND j.kelompok_organisasi = '6' 
                                     LEFT JOIN payroll.master_kelompok_organisasi k 
                                            ON e.bagian = k.kode_organisasi 
                                               AND k.kelompok_organisasi = '6' 
                                     LEFT JOIN payroll.master_kelompok_organisasi l 
                                            ON f.bagian = l.kode_organisasi 
                                               AND l.kelompok_organisasi = '6' 
                                     LEFT JOIN approval m 
                                            ON m.no_transaksi = tph.no_ppb 
                                               AND m.no_npk = tph.npk_dir 
                                     LEFT JOIN approval n 
                                            ON n.no_transaksi = tph.no_ppb 
                                               AND n.no_npk = tph.npk_gm 
                                     LEFT JOIN approval o 
                                            ON o.no_transaksi = tph.no_ppb 
                                               AND o.no_npk = tph.npk_fc 
                                     LEFT JOIN approval p 
                                            ON p.no_transaksi = tph.no_ppb 
                                               AND p.no_npk = tph.npk_mng 
                                     LEFT JOIN approval q 
                                            ON q.no_transaksi = tph.no_ppb 
                                               AND q.no_npk = tph.npk_request 
                                     LEFT JOIN inventory.transaksi_pr_heading r 
                                            ON tph.no_ppb = r.no_ppb 
                                     LEFT JOIN inventory.transaksi_po_heading s 
                                            ON r.no_pr = s.no_pr 
                                     Left join sales.master_suplier ss
                                            on s.kode_pt=ss.kode_pt and s.kode_suplier=ss.kode_suplier and ss.status='2'
                                     LEFT JOIN inventory.transaksi_ttg_heading t 
                                            ON s.no_po = t.no_po 
                                     LEFT JOIN sales.master_suplier u 
                                            ON s.kode_pt = u.kode_pt 
                                               AND s.kode_suplier = u.kode_suplier 
                                               AND u.status = '2'
                                    left join (select a.kode_pt,a.no_referensi,a.no_transaksi,a.keterangan,to_char(a.tgl_transaksi,'DD/MM/YYYY') as tgl_voucher from accounting.transaksi_voucher_heading a 
                                               where 1=1 ".$where2." ) v on trim(v.no_referensi)=trim(t.no_ttg)
                                    left join (select a.kode_pt,c.no_faktur,c.no_transaksi,a.no_ttg,to_char(d.tgl_transaksi,'DD/MM/YYYY') as tgl_bpu,to_char(d.tgl_realisasi,'DD/MM/YYYY') as tgl_realisasi,b.total,
                                                b.keterangan as keterangan_vc 
                                                ,d.keterangan as keterangan_bpu from inventory.transaksi_ttg_heading a
                                                left join accounting.transaksi_voucher_heading b on a.no_ttg=b.no_referensi
                                                left join accounting.transaksi_pp_detail c  on b.kode_pt=c.kode_pt and c.no_faktur=b.no_transaksi
                                                left join accounting.transaksi_pp_heading d  on d.kode_pt=c.kode_pt and d.no_transaksi=c.no_transaksi
                                               where 1=1 ".$where2." ) w on w.no_ttg=t.no_ttg

                                              WHERE 1=1 ".$where."
                                              
                                              group by 
                                              tph.kode_pt, 

                                     tph.no_ppb, 
                                     tph.jenis_ppb, 
                                     tph.lokasi, 
                                     tph.tgl_ppb,                                      
                                     b.nama                               , 
                                     h.nama_organisasi                     , 
                                     c.nama                                , 
                                     i.nama_organisasi                     , 
                                     d.nama                                , 
                                     j.nama_organisasi                    , 
                                     e.nama                               , 
                                     k.nama_organisasi                    , 
                                     f.nama                               , 
                                     l.nama_organisasi                  , 
                                     g.nama_pt, 
                                     m.id_approval             , 
                                     n.id_approval             , 
                                     o.id_approval                        , 
                                     p.id_approval                        , 
                                     q.id_approval                         , 
                                     m.tgl_approval, 
                                     n.tgl_approval, 
                                     o.tgl_approval, 
                                     p.tgl_approval, 
                                     q.tgl_approval, 
                                     g.nama_pt, 
                                     tph.flag, 
                                     tph.keterangan , 
                                     tph.tgl_posting, 
                                     r.no_pr, 
                                     r.tgl_pr, 
                                     r.keterangan, 
                                     s.no_po, 
                                     s.tgl_po, 
                                     u.nama_suplier, 
                                     t.no_ttg, 
                                    t.tgl_ttg, t.total_harga ,
                                     t.keterangan,v.no_transaksi ,w.no_transaksi ,v.keterangan,v.tgl_voucher,
                                     w.tgl_bpu, w.tgl_realisasi,
                                    x.tgl_approval,w.total ,w.keterangan_vc ,w.keterangan_bpu,
                                  
                                        t.total_harga ,
                                   
                                        w.total,
                            

                                     s.total_harga,ss.nama_suplier");
    
    return $query->result();
  }
  public function model_heading_cetak_status($data){
    $noreg = str_replace('_','/',$data['noreg']);
           
           //$where ='';
           //if($data['modul'] =='report#1'){
            $where =" a.kode_pt ='".$data['kode_pt']."' and a.noreg='".$data['noreg']."' AND a.status='".$data['status']."'";
          // }else{
            //$where = "a.kode_pt = '".$data['kode_pt']."' and a.noreg='".$data['noreg']."' AND a.status='".$data['status']."'";
           //}

        $query = $this->db->query("SELECT
                                  a.*, b.nama_pt,
                                  to_char(A .tgl, 'DD/MM/YYYY') AS tanggal,
                                  c.nama as npk1,
                                  h.nama_organisasi as jbt1,
                                  d.nama as npk2,
                                  i.nama_organisasi as jbt2,
                                  m.id_approval as id_approval1,n.id_approval as id_approval2,to_char(m.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(n.tgl_approval,'DD/MM/YYYY') as tgl_approval2
                                FROM
                                  inventory.trans_cancel_heading a
                                LEFT JOIN accounting.tperusahaan b ON a.kode_pt = b.kode_pt
                                LEFT JOIN payroll.master_biodata c ON  a.kode_npk1 = c.no_npk
                                LEFT JOIN payroll.master_biodata d ON  a.kode_npk2 = d.no_npk
                                left join payroll.master_kelompok_organisasi h on c.bagian=h.kode_organisasi and h.kelompok_organisasi='6'
                                left join payroll.master_kelompok_organisasi i on d.bagian=i.kode_organisasi and i.kelompok_organisasi='6'
                                left join approval m on m.no_transaksi=a.noreg and m.no_npk=a.kode_npk1
                                left join approval n on n.no_transaksi=a.noreg and n.no_npk=a.kode_npk2
                                WHERE ".$where."                                    
                                  ");
      return $query->result();
  }
  public function model_detail_cetak_status($data){
    $noreg = str_replace('_','/',$data['noreg']);
           
           //$where ='';
           //if($data['modul'] =='report#1'){
            $where =" kode_pt ='".$data['kode_pt']."' and noreg='".$data['noreg']."'";
          // }else{
            //$where = "a.kode_pt = '".$data['kode_pt']."' and a.noreg='".$data['noreg']."' AND a.status='".$data['status']."'";
           //}

        $query = $this->db->query("SELECT * from inventory.trans_cancel_detail
                                 WHERE ".$where."                                    
                                  ");
      return $query->result();
  }
}

?>