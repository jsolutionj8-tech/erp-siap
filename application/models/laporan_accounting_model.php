<?php

Class Laporan_accounting_model extends CI_Model {

    public function firstLevelSA($data){
      $where="";

      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){

        $where .=" and kode_pt='".$data['kode_pt']."'";
      }else if ($this->session->userdata['session_hak']['is_admin'] != 't') {
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and a.kode_pt in (".$arrayTxt.")";
      }

      $query = $this->db->query("select kode_perkiraan,nama_perkiraan from accounting.setup_kode_perkiraan where level='1' and
                                 (substring(kode_perkiraan from 1 for 1) ='1' or
                                 substring(kode_perkiraan from 1 for 1) ='2' or
                                 substring(kode_perkiraan from 1 for 1) ='3') ".$where);
      return $query->result();
    }

    public function secondLevelSA($data){
      $where="";

      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){

        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }else if ($this->session->userdata['session_hak']['is_admin'] != 't') {
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and a.kode_pt in (".$arrayTxt.")";
      }

      if (isset($data['bulan']) && $data['tahun']!= ""){

        $where .=" and a.bulan='".$data['bulan']."'";
      }
      if (isset($data['tahun']) && $data['tahun']!= ""){

        $where .=" and a.tahun='".$data['tahun']."'";
      }
      if (isset($data['perkiraan']) && $data['perkiraan']!= ""){

        $where .=" and a.kode_perkiraan like '".$data['perkiraan']."%'";
      }
      $query = $this->db->query("select a.kode_perkiraan,b.nama_perkiraan,a.saldo_awal,b.status
                                 from accounting.saldo_awal_kode_perkiraan a
                                 left join accounting.setup_kode_perkiraan b
                                 on a.kode_pt=b.kode_pt and a.kode_perkiraan=b.kode_perkiraan
                                 where 1=1 and a.saldo_awal <> 0 ".$where);
      return $query->result();
    }    

    public function firstLevelSJO($data){
      $where="";

      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){

        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }else if ($this->session->userdata['session_hak']['is_admin'] != 't') {
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and a.kode_pt in (".$arrayTxt.")";
      }
      $query = $this->db->query("select a.kode_pt,a.kode_transaksi,b.keterangan from 
                                  accounting.setup_otomatis_jurnal a
                                  left join accounting.setup_transaksi b on a.kode_pt=b.kode_pt and
                                  a.kode_transaksi=b.kode_transaksi 
                                  where 1=1 ".$where."
                                  group by a.kode_pt,a.kode_transaksi,b.keterangan
                                  order by a.kode_transaksi");
      return $query->result();
    }

    public function secondLevelSJO($data){
      $where="";

      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){

        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }else if ($this->session->userdata['session_hak']['is_admin'] != 't') {
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and a.kode_pt in (".$arrayTxt.")";
      }
      $query = $this->db->query("select a.kode_pt,a.kode_transaksi,b.nama_perkiraan,
                                  a.kode_activity,a.sts,a.kel,a.kode_perkiraan from 
                                  accounting.setup_otomatis_jurnal a
                                  left join accounting.setup_kode_perkiraan b on a.kode_pt=b.kode_pt and
                                  a.kode_perkiraan=b.kode_perkiraan
                                  where 1=1 ".$where."
                                  order by a.kode_perkiraan");
      return $query->result();
    }

  //pragma mark laporan template jurnal
  public function model_laporan_template_jurnal($param){
    $query = $this->db->query("SELECT a.kode_template,
                              b.nama_template,
                              a.kode_perkiraan,
                              c.nama_perkiraan,
                              a.status
                              FROM accounting.template_jurnal a
                              INNER JOIN accounting.jenis_template b ON a.kode_pt = b.kode_pt AND a.kode_template = b.kode_template
                              INNER JOIN accounting.setup_kode_perkiraan c ON a.kode_pt = c.kode_pt AND a.kode_perkiraan = c.kode_perkiraan
                              WHERE a.kode_pt = '".$param['k_pt']."'
                              AND b.kode_template = '".$param['k_template']."'
                              ORDER BY kode_perkiraan");
    return $query->result();
  }

  //pragma mark laporan kode perkiraan
  public function model_laporan_perkiraan($param){
    $where = "";
    if ($param['kode'] != '') {
      $where .= " AND kode_perkiraan like '".$param['kode']."%'";
    }

    if ($param['level'] != '') {
      $where .= " AND level <= '".$param['level']."'";
    }else{
      $where .= " AND level <= '5'";
    }
        
    if ($param['lokasi'] != '') {
      $where .= " AND lokasi = '".$param['lokasi']."'";
    }
        
    if ($param['grup'] != '') {
      $where .= " AND grup = '".$param['grup']."'";
    }

    $query = $this->db->query("SELECT kode_pt,
                    kode_perkiraan,
                    nama_perkiraan,
                    kode_akumulasi,
                    level,
                    status,
                    lokasi,
                    grup
                    FROM accounting.setup_kode_perkiraan
                              WHERE kode_pt = '".$param['site_id']."'".$where."ORDER BY kode_perkiraan");
    return $query->result();
  }

    //pragma mark laporan kode aktivitas
  public function model_laporan_aktivitas($param){
    $where = "";
    if ($param['kode'] != '') {
      $where .= " AND kode_activity like '".$param['kode']."%'";
    }

    if ($param['level'] != '') {
      $where .= " AND level <= '".$param['level']."'";
    }else{
      $where .= " AND level <= '5'";
    }
        
    if ($param['status'] != '') {
      $where .= " AND status = '".$param['status']."'";
    }
        
    if ($param['dept'] != '') {
      $where .= " AND dept = '".$param['dept']."'";
    }

    $query = $this->db->query("SELECT kode_pt,
                kode_activity,
                nama_activity,
                kode_akumulasi,
                level,
                status,
                kode_perkiraan,
                dept,
                satuan
                FROM accounting.setup_kode_activity
                          WHERE kode_pt = '".$param['site_id']."'".$where." ORDER BY kode_activity");
    return $query->result();
  }

     public function firstLevelPP($data){
      $where="";

      if (isset($data['no_transaksi']) && $data['no_transaksi']!= ""){
        if (isset($data['no_transaksi2']) && $data['no_transaksi2']!= ""){
           $where .="and a.no_transaksi between '".$data['no_transaksi']."' and '".$data['no_transaksi2']."'";
        }else{
          $where .=" and a.no_transaksi='".$data['no_transaksi']."'";
        }  
      }
      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){

        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }else if ($this->session->userdata['session_hak']['is_admin'] != 't') {
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and a.kode_pt in (".$arrayTxt.")";
      }
      if (isset($data['tanggal_awal']) && $data['tanggal_awal']!= "" && isset($data['tanggal_akhir']) && $data['tanggal_akhir']!= ""){
        $where .=" and a.tgl_transaksi between '".$data['tanggal_awal']."' and '".$data['tanggal_akhir']."'";
      }
      if (isset($data['dept']) && $data['dept']!= ""){

        $where .=" and a.dept='".$data['dept']."'";
      }
      if (isset($data['kode_modul']) && $data['kode_modul']!= ""){

        $where .=" and a.kode_modul='".$data['kode_modul']."'";
      }
      if (isset($data['kode_perkiraan']) && $data['kode_perkiraan']!= ""){

        $where .=" and c.kode_perkiraan='".$data['kode_perkiraan']."'";
      }
      if (isset($data['kode_activity']) && $data['kode_activity']!= ""){

        $where .=" and c.kode_activity='".$data['kode_activity']."'";
      }
      if (isset($data['dibayarkan']) && $data['dibayarkan']!= ""){

        $where .=" and upper(a.kepada) like '%".strtoupper($data['dibayarkan'])."%'";
      }
      if (isset($data['keterangan']) && $data['keterangan']!= ""){

        $where .=" and upper(a.keterangan) like '%".strtoupper($data['keterangan'])."%'";
      }

      if (isset($data['id_posting']) && $data['id_posting']!= ""){

        $where .=" and a.id_posting='".$data['id_posting']."'";
      }
      if (isset($data['status']) && $data['status']!= ""){

        $where .=" and a.status_transaksi='".$data['status']."'";
      }

      if (isset($data['is_bpu']) && $data['is_bpu']!= ""){
        if($data['is_bpu'] == '1'){
          $where .=" and a.tgl_posting is not null";
        }else if($data['is_bpu'] == '2'){
          $where .=" and a.tgl_posting is  null";
        }
        
      }

      if (isset($data['no_referensi']) && $data['no_referensi']!= ""){

        $where .=" and upper(a.no_referensi) like '%".strtoupper($data['no_referensi'])."%'";
      }
      $query = $this->db->query("select a.no_transaksi,to_char(a.tgl_transaksi,'DD/MM/YYYY') as tgl_transaksi
                                 ,b.nama_pt,a.kepada,a.status_transaksi,a.flag as flagheading,
                                 a.tunai,a.cheq,a.total,a.keterangan,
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
                                  n.nama_organisasi as bagian_4,a.kode_pt,a.no_referensi,z.nama_modul,a.kode_modul
                                 from accounting.transaksi_voucher_heading a 
                                 left join accounting.tperusahaan b on a.kode_pt=b.kode_pt 
                                 left join accounting.transaksi_voucher_detail c 
                                 on a.no_transaksi = c.no_transaksi
                                  LEFT JOIN payroll.master_biodata g ON  a.kode_npk1 = g.no_npk
                                  LEFT JOIN payroll.master_biodata h ON  a.kode_npk2 = h.no_npk
                                  LEFT JOIN payroll.master_biodata i ON  a.kode_npk3 = i.no_npk
                                  LEFT JOIN payroll.master_biodata j ON  a.kode_npk4 = j.no_npk

                                  left join payroll.master_kelompok_organisasi k on g.bagian=k.kode_organisasi and k.kelompok_organisasi='6'
                                  left join payroll.master_kelompok_organisasi l on h.bagian=l.kode_organisasi and l.kelompok_organisasi='6'
                                  left join payroll.master_kelompok_organisasi m on i.bagian=m.kode_organisasi and m.kelompok_organisasi='6'
                                  left join payroll.master_kelompok_organisasi n on j.bagian=n.kode_organisasi and n.kelompok_organisasi='6'
                                  

                                  left join approval p on p.no_transaksi=a.no_transaksi and p.no_npk=a.kode_npk1
                                  left join approval q on q.no_transaksi=a.no_transaksi and q.no_npk=a.kode_npk2
                                  left join approval r on r.no_transaksi=a.no_transaksi and r.no_npk=a.kode_npk3
                                  left join approval s on s.no_transaksi=a.no_transaksi and s.no_npk=a.kode_npk4

                                  left join accounting.master_modul z on a.kode_modul=z.kode_modul
                                 where 1=1 ".$where."
                                 group by
                                  a.no_transaksi,
                                  to_char(a.tgl_transaksi,'DD/MM/YYYY') 
                                 ,b.nama_pt,a.kepada,a.status_transaksi,a.flag,
                                 a.tunai,a.cheq,a.total,a.keterangan,g.nama,
                                h.nama,
                                i.nama,
                                j.nama,k.nama_organisasi,
                                l.nama_organisasi,
                                m.nama_organisasi,
                                n.nama_organisasi,p.id_approval,q.id_approval,r.id_approval,s.id_approval,p.tgl_approval,q.tgl_approval,r.tgl_approval,s.tgl_approval,a.kode_pt,a.no_referensi,z.nama_modul,a.kode_modul");
      return $query->result();
    }

    public function secondLevelPP($data){
      $where="";


      if (isset($data['no_transaksi']) && $data['no_transaksi']!= ""){
        if (isset($data['no_transaksi2']) && $data['no_transaksi2']!= ""){
           $where .="and a.no_transaksi between '".$data['no_transaksi']."' and '".$data['no_transaksi2']."'";
        }else{
          $where .=" and a.no_transaksi='".$data['no_transaksi']."'";
        }  
      }
      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }else if ($this->session->userdata['session_hak']['is_admin'] != 't') {
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and a.kode_pt in (".$arrayTxt.")";
      }
      if (isset($data['tanggal_awal']) && $data['tanggal_awal']!= "" && isset($data['tanggal_akhir']) && $data['tanggal_akhir']!= ""){
        $where .=" and c.tgl_transaksi between '".$data['tanggal_awal']."' and '".$data['tanggal_akhir']."'";
      }
      if (isset($data['dept']) && $data['dept']!= ""){

        $where .=" and c.dept='".$data['dept']."'";
      }
      if (isset($data['kode_perkiraan']) && $data['kode_perkiraan']!= ""){

        $where .=" and c.kode_perkiraan='".$data['kode_perkiraan']."'";
      }
      if (isset($data['kode_activity']) && $data['kode_activity']!= ""){

        $where .=" and c.kode_activity='".$data['kode_activity']."'";
      }
      if (isset($data['dibayarkan']) && $data['dibayarkan']!= ""){

        $where .=" and upper(c.kepada) like '%".strtoupper($data['dibayarkan'])."%'";
      }
      if (isset($data['keterangan']) && $data['keterangan']!= ""){

        $where .=" and upper(c.keterangan) like '%".strtoupper($data['keterangan'])."%'";
      }
      if (isset($data['id_posting']) && $data['id_posting']!= ""){

        $where .=" and c.id_posting='".$data['id_posting']."'";
      }
      if (isset($data['status']) && $data['status']!= ""){

        $where .=" and c.status_transaksi='".$data['status']."'";
      }

      if (isset($data['is_bpu']) && $data['is_bpu']!= ""){
        if($data['is_bpu'] == '1'){
          $where .=" and c.tgl_posting is not null";
        }else if($data['is_bpu'] == '2'){
          $where .=" and c.tgl_posting is  null";
        }
        
      }

      if (isset($data['no_referensi']) && $data['no_referensi']!= ""){

        $where .=" and upper(c.no_referensi) like '%".strtoupper($data['no_referensi'])."%'";
      }


      $query = $this->db->query("select a.kode_lokasi,a.kode_perkiraan,a.kode_activity,b.nama_perkiraan,
                                 a.jumlah,a.no_transaksi,d.nama_activity,a.status
                                 from accounting.transaksi_voucher_detail a 
                                 left join accounting.setup_kode_perkiraan b on a.kode_pt=b.kode_pt
                                 and a.kode_perkiraan=b.kode_perkiraan
                                 left join accounting.transaksi_voucher_heading c 
                                 on a.no_transaksi=c.no_transaksi
                                 left join accounting.setup_kode_activity d on a.kode_pt=d.kode_pt
                                 and a.kode_activity=d.kode_activity
                                 where 1=1 "
                                 .$where);
      return $query->result();
    }
       public function secondLevelPP_rekap($data){
      $where="";


      if (isset($data['no_transaksi']) && $data['no_transaksi']!= ""){
        if (isset($data['no_transaksi2']) && $data['no_transaksi2']!= ""){
           $where .="and a.no_transaksi between '".$data['no_transaksi']."' and '".$data['no_transaksi2']."'";
        }else{
          $where .=" and a.no_transaksi='".$data['no_transaksi']."'";
        }  
      }
      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }else if ($this->session->userdata['session_hak']['is_admin'] != 't') {
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and a.kode_pt in (".$arrayTxt.")";
      }
      if (isset($data['tanggal_awal']) && $data['tanggal_awal']!= "" && isset($data['tanggal_akhir']) && $data['tanggal_akhir']!= ""){
        $where .=" and c.tgl_transaksi between '".$data['tanggal_awal']."' and '".$data['tanggal_akhir']."'";
      }
      if (isset($data['dept']) && $data['dept']!= ""){

        $where .=" and c.dept='".$data['dept']."'";
      }
      if (isset($data['kode_perkiraan']) && $data['kode_perkiraan']!= ""){

        $where .=" and c.kode_perkiraan='".$data['kode_perkiraan']."'";
      }
      if (isset($data['kode_activity']) && $data['kode_activity']!= ""){

        $where .=" and c.kode_activity='".$data['kode_activity']."'";
      }
      if (isset($data['dibayarkan']) && $data['dibayarkan']!= ""){

        $where .=" and upper(c.kepada) like '%".strtoupper($data['dibayarkan'])."%'";
      }
      if (isset($data['keterangan']) && $data['keterangan']!= ""){

        $where .=" and upper(c.keterangan) like '%".strtoupper($data['keterangan'])."%'";
      }
      if (isset($data['id_posting']) && $data['id_posting']!= ""){

        $where .=" and c.id_posting='".$data['id_posting']."'";
      }
      if (isset($data['status']) && $data['status']!= ""){

        $where .=" and c.status='".$data['status']."'";
      }

      if (isset($data['is_bpu']) && $data['is_bpu']!= ""){
        if($data['is_bpu'] == '1'){
          $where .=" and c.tgl_posting is not null";
        }else if($data['is_bpu'] == '2'){
          $where .=" and c.tgl_posting is  null";
        }
        
      }

      if (isset($data['no_referensi']) && $data['no_referensi']!= ""){

        $where .=" and upper(c.no_referensi) like '%".strtoupper($data['no_referensi'])."%'";
      }


      $query = $this->db->query("SELECT  A .kode_perkiraan,
                                A .kode_activity,
                                b.nama_perkiraan,
                              SUM(case when b.status = 'D' then
                                    a.jumlah
                                  else
                                    a.jumlah * -1 
                                  end) as jumlah
                              FROM
                                accounting.transaksi_voucher_detail A
                              LEFT JOIN accounting.setup_kode_perkiraan b ON A .kode_pt = b.kode_pt
                              AND A .kode_perkiraan = b.kode_perkiraan
                              LEFT JOIN accounting.transaksi_voucher_heading C ON A .no_transaksi = C .no_transaksi
                              LEFT JOIN accounting.setup_kode_activity d ON A .kode_pt = d.kode_pt
                              AND A .kode_activity = d.kode_activity
                                 where 1=1 "
                                 .$where.
                                "group by 
                              A .kode_perkiraan,
                              A .kode_activity,
                              b.nama_perkiraan,
                              A .no_transaksi
                               ");
      return $query->result();
    }
     public function firstLevelJM($data){
      $where="";

      if (isset($data['no_jurnal']) && $data['no_jurnal']!= ""){
        if (isset($data['no_jurnal2']) && $data['no_jurnal2']!= ""){
           $where .="and a.no_jurnal between '".$data['no_jurnal']."' and '".$data['no_jurnal2']."'";
        }else{
          $where .=" and a.no_jurnal='".$data['no_jurnal']."'";
        }          
      }

      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){

        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }else if ($this->session->userdata['session_hak']['is_admin'] != 't') {
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and a.kode_pt in (".$arrayTxt.")";
      }
      if (isset($data['tanggal_jurnal1']) && $data['tanggal_jurnal1']!= "" && isset($data['tanggal_jurnal2']) && $data['tanggal_jurnal2']!= ""){

        $where .=" and (date(a.tgl_jurnal) between '".$data['tanggal_jurnal1']."' and '".$data['tanggal_jurnal2']."') ";
      }
      if (isset($data['no_referensi']) && $data['no_referensi']!= ""){

        $where .=" and a.no_referensi='".$data['no_referensi']."'";
      }
      if (isset($data['keterangan']) && $data['keterangan']!= ""){

        $where .=" and a.keterangan like '%".$data['keterangan']."%'";
      }
      if (isset($data['bulan']) && $data['bulan']!= ""){

        $where .=" and a.bulan='".$data['bulan']."'";
      }
      if (isset($data['tahun']) && $data['tahun']!= ""){

        $where .=" and a.tahun='".$data['tahun']."'";
      }
      if (isset($data['tanggalEntry1']) && $data['tanggalEntry1']!= "" && isset($data['tanggalEntry2']) && $data['tanggalEntry2']!= ""){

        $where .=" and (date(a.tgl_entry) between '".$data['tanggalEntry1']."' and '".$data['tanggalEntry2']."') ";
      }
      if (isset($data['id_posting']) && $data['id_posting']!= ""){

        $where .=" and a.id_posting='".$data['id_posting']."'";
      }
      if (isset($data['tanggalPosting']) && $data['tanggalPosting']!= "" && isset($data['tanggalPosting2']) && $data['tanggalPosting2']!= ""){

        $where .=" and (date(a.tgl_posting) between '".$data['tanggalPosting']."' and '".$data['tanggalPosting2']."') ";
      }
      if (isset($data['tm']) && $data['tm']!= ""){

        $where .=" and b.tm='".$data['tm']."'";
      }

      $query = $this->db->query("select a.no_jurnal,to_char(a.tgl_jurnal,'DD/MM/YYYY') as tgl_jurnal
                                 ,a.no_referensi,a.keterangan,a.flag2 as flagheading,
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
                                  n.nama_organisasi as bagian_4,a.kode_pt
                                 from accounting.jurnal_memorial_heading a 
                                 left join accounting.jurnal_memorial_detail b on a.no_jurnal=b.no_jurnal
                                 LEFT JOIN payroll.master_biodata g ON  a.kode_npk1 = g.no_npk
                                  LEFT JOIN payroll.master_biodata h ON  a.kode_npk2 = h.no_npk
                                  LEFT JOIN payroll.master_biodata i ON  a.kode_npk3 = i.no_npk
                                  LEFT JOIN payroll.master_biodata j ON  a.kode_npk4 = j.no_npk

                                  left join payroll.master_kelompok_organisasi k on g.bagian=k.kode_organisasi and k.kelompok_organisasi='6'
                                  left join payroll.master_kelompok_organisasi l on h.bagian=l.kode_organisasi and l.kelompok_organisasi='6'
                                  left join payroll.master_kelompok_organisasi m on i.bagian=m.kode_organisasi and m.kelompok_organisasi='6'
                                  left join payroll.master_kelompok_organisasi n on j.bagian=n.kode_organisasi and n.kelompok_organisasi='6'
                                  

                                  left join approval p on p.no_transaksi=a.no_jurnal and p.no_npk=a.kode_npk1
                                  left join approval q on q.no_transaksi=a.no_jurnal and q.no_npk=a.kode_npk2
                                  left join approval r on r.no_transaksi=a.no_jurnal and r.no_npk=a.kode_npk3
                                  left join approval s on s.no_transaksi=a.no_jurnal and s.no_npk=a.kode_npk4
                                  where 1=1 "
                                 .$where ." group by  a.no_jurnal,a.tgl_jurnal,a.no_referensi,a.keterangan,a.flag2,g.nama,
                                h.nama,
                                i.nama,
                                j.nama,k.nama_organisasi,
                                l.nama_organisasi,
                                m.nama_organisasi,
                                n.nama_organisasi,p.id_approval,q.id_approval,r.id_approval,s.id_approval,p.tgl_approval,q.tgl_approval,r.tgl_approval,s.tgl_approval,a.kode_pt order by a.no_jurnal");
      return $query->result();
    }

    public function secondLevelJM($data){
      $where="";

      if (isset($data['no_jurnal']) && $data['no_jurnal']!= ""){
        if (isset($data['no_jurnal2']) && $data['no_jurnal2']!= ""){
           $where .="and a.no_jurnal between '".$data['no_jurnal']."' and '".$data['no_jurnal2']."'";
        }else{
          $where .=" and a.no_jurnal='".$data['no_jurnal']."'";
        }          
      }
      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){

        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }else if ($this->session->userdata['session_hak']['is_admin'] != 't') {
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and a.kode_pt in (".$arrayTxt.")";
      }
      if (isset($data['tanggal_jurnal1']) && $data['tanggal_jurnal1']!= "" && isset($data['tanggal_jurnal2']) && $data['tanggal_jurnal2']!= ""){

        $where .=" and (date(c.tgl_jurnal) between '".$data['tanggal_jurnal1']."' and '".$data['tanggal_jurnal2']."') ";
      }
      if (isset($data['no_referensi']) && $data['no_referensi']!= ""){

        $where .=" and c.no_referensi='".$data['no_referensi']."'";
      }
      if (isset($data['keterangan']) && $data['keterangan']!= ""){

        $where .=" and c.keterangan like '%".$data['keterangan']."%'";
      }
      if (isset($data['bulan']) && $data['bulan']!= ""){

        $where .=" and c.bulan='".$data['bulan']."'";
      }
      if (isset($data['tahun']) && $data['tahun']!= ""){

        $where .=" and c.tahun='".$data['tahun']."'";
      }
      if (isset($data['tanggalEntry1']) && $data['tanggalEntry1']!= "" && isset($data['tanggalEntry2']) && $data['tanggalEntry2']!= ""){

        $where .=" and (date(c.tgl_entry) between '".$data['tanggalEntry1']."' and '".$data['tanggalEntry2']."') ";
      }
      if (isset($data['id_posting']) && $data['id_posting']!= ""){

        $where .=" and c.id_posting='".$data['id_posting']."'";
      }
      if (isset($data['tanggalPosting']) && $data['tanggalPosting']!= "" && isset($data['tanggalPosting2']) && $data['tanggalPosting2']!= ""){

        $where .=" and (date(c.tgl_posting) between '".$data['tanggalPosting']."' and '".$data['tanggalPosting2']."') ";
      }
      if (isset($data['isposting']) && $data['isposting'] == 'true'){

        $where .=" and c.flag='t'";
      }
      if (isset($data['perkiraan']) && $data['perkiraan'] != ''){

        $where .=" and a.kode_perkiraan='".$data['perkiraan']."'";
      }
      if (isset($data['tm']) && $data['tm']!= ""){

        $where .=" and a.tm='".$data['tm']."'";
      }
      $query = $this->db->query("select a.no_jurnal,a.kode_lokasi,a.kode_perkiraan,b.nama_perkiraan,
                                 a.kode_activity,b.nama_perkiraan,
                                 a.jumlah_debet,a.jumlah_kredit,d.nama_activity,
                                 to_char(c.tgl_jurnal,'DD/MM/YYYY') as tgl_jurnal,
                                 c.no_referensi,c.keterangan,a.status as sts,b.status as sts_sk,a.tm
                                 from accounting.jurnal_memorial_detail a 
                                 left join accounting.setup_kode_perkiraan b on a.kode_pt=b.kode_pt
                                 and a.kode_perkiraan=b.kode_perkiraan
                                 left join accounting.jurnal_memorial_heading c on a.no_jurnal=c.no_jurnal
                                 left join accounting.setup_kode_activity d on a.kode_activity=d.kode_activity
                                 and a.kode_pt=d.kode_pt
                                 where 1=1 "
                                 .$where." order by a.no_jurnal,a.status,b.status");
      return $query->result();
    }

    public function firstLevelBudget($data){
      $where="";

      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){

        $where .=" and kode_pt='".$data['kode_pt']."'";
      }else if ($this->session->userdata['session_hak']['is_admin'] != 't') {
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and kode_pt in (".$arrayTxt.")";
      }
      if (isset($data['bulan']) && $data['bulan']!= ""){

        $where .=" and bulan='".$data['bulan']."'";
      }
      if (isset($data['tahun']) && $data['tahun']!= ""){

        $where .=" and tahun='".$data['tahun']."'";
      }
      $query = $this->db->query("select substring(kode_perkiraan from 1 for 1) as jenis_kode 
                                  from accounting.saldo_kode_perkiraan 
                                  where bsaldo_awal <> '0' ".$where." 
                                  group by jenis_kode order by jenis_kode");
      return $query->result();
    }

    public function secondLevelBudget($data){
      $where="";

      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){

        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }else if ($this->session->userdata['session_hak']['is_admin'] != 't') {
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and a.kode_pt in (".$arrayTxt.")";
      }
      if (isset($data['bulan']) && $data['bulan']!= ""){

        $where .=" and a.bulan='".$data['bulan']."'";
      }
      if (isset($data['tahun']) && $data['tahun']!= ""){

        $where .=" and a.tahun='".$data['tahun']."'";
      }
      $query = $this->db->query("select a.kode_perkiraan,b.nama_perkiraan,
                                 a.bsaldo_awal,a.bjumlah,bsaldo_akhir ,bkoreksi
                                  from accounting.saldo_kode_perkiraan a
                                  left join accounting.setup_kode_perkiraan b
                                  on a.kode_pt=b.kode_pt and a.kode_perkiraan=b.kode_perkiraan
                                  where a.bsaldo_awal <> '0'  ".$where." 
                                  order by kode_perkiraan");
      return $query->result();
    }

    public function thirdLevelBudget($data){
      $where="";

      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){

        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }else if ($this->session->userdata['session_hak']['is_admin'] != 't') {
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and a.kode_pt in (".$arrayTxt.")";
      }
      if (isset($data['bulan']) && $data['bulan']!= ""){

        $where .=" and a.bulan='".$data['bulan']."'";
      }
      if (isset($data['tahun']) && $data['tahun']!= ""){

        $where .=" and a.tahun='".$data['tahun']."'";
      }
      $query = $this->db->query("select a.kode_activity,a.kode_perkiraan,b.nama_activity,a.level,
                                 a.jumlah_qb,a.harga_b,total_b 
                                  from accounting.saldo_kode_aktivitas a
                                  left join accounting.setup_kode_activity b
                                  on a.kode_pt=b.kode_pt and a.kode_activity=b.kode_activity
                                  where 1=1 and a.kode_blok='01.G28' ".$where." 
                                  order by a.kode_perkiraan");
      return $query->result();
    }


    public function grupJmPosting($data){
      $where="";

      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){

        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }else if ($this->session->userdata['session_hak']['is_admin'] != 't') {
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and a.kode_pt in (".$arrayTxt.")";
      }
      if (isset($data['bulan']) && $data['bulan']!= ""){

        $where .=" and b.bulan='".$data['bulan']."'";
      }
      if (isset($data['tahun']) && $data['tahun']!= ""){

        $where .=" and b.tahun='".$data['tahun']."'";
      }
      if (isset($data['perkiraan']) && $data['perkiraan']!= ""){

        $where .=" and a.kode_perkiraan='".$data['perkiraan']."'";
      }
      if (isset($data['tanggal_jurnal1']) && $data['tanggal_jurnal1']!= "" && isset($data['tanggal_jurnal2']) && $data['tanggal_jurnal2']!= ""){

        $where .=" and b.tgl_jurnal between '".$data['tanggal_jurnal1']."' and '".$data['tanggal_jurnal2']."' ";
      }
      $query = $this->db->query("select a.kode_perkiraan,trim(c.nama_perkiraan) as nama_perkiraan,
                                 d.saldo_awal from accounting.jurnal_memorial_detail a
                                 left join accounting.jurnal_memorial_heading b 
                                 on a.no_jurnal=b.no_jurnal
                                 left join accounting.setup_kode_perkiraan c 
                                 on a.kode_perkiraan=c.kode_perkiraan and a.kode_pt=c.kode_pt
                                 left join accounting.saldo_kode_perkiraan d 
                                 on a.kode_perkiraan=d.kode_perkiraan and a.kode_pt=d.kode_pt
                                 and b.bulan=d.bulan and b.tahun=d.tahun 
                                 where b.flag='t' ".$where." 
                                 group by a.kode_perkiraan,trim(c.nama_perkiraan),d.saldo_awal");
      return $query->result();
    }

    public function firstLevelNeraca($data){
      $where="";

      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){

        $where .=" and a.kode_pt like '".$data['kode_pt']."%'";
      }else if ($this->session->userdata['session_hak']['is_admin'] != 't') {
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and a.kode_pt in (".$arrayTxt.")";
      }
       if (isset($data['bulan']) && $data['bulan']!= "" && isset($data['bulan2']) && $data['bulan2']!= ""){
        $where .=" and a.bulan between '".$data['bulan']."' and '".$data['bulan2']."'";
      }
      if (isset($data['tahun']) && $data['tahun']!= ""){

        $where .=" and a.tahun='".$data['tahun']."'";
      }
      if (isset($data['level']) && $data['level']!= ""){
        if($data['level'] == '5'){
          $where .=" and a.level between '3' and '5'";
        }else if($data['level'] == '4'){
           $where .=" and a.level between '2' and '4'";
        }else if($data['level'] == '3'){
           $where .=" and a.level between '1' and '3'";
        }else if($data['level'] == '2'){
           $where .=" and a.level between '1' and '2'";
        }
      }

      $query = $this->db->query(" select a.kode_perkiraan,trim(b.nama_perkiraan) as nama_perkiraan,
                                  sum(a.saldo_akhir) as saldo_akhir ,
                                  (case when substr(a.KODE_PERKIRAAN,1,1)='1' then 'ASET'
                                  when substr(a.KODE_PERKIRAAN,1,1)='2' then 'KEWAJIBAN DAN MODAL'
                                  when substr(a.KODE_PERKIRAAN,1,1)='3' then 'KEWAJIBAN DAN MODAL' 
                                  else '-' end) as kategori,
                                  (case when substr(a.KODE_PERKIRAAN,1,2)='10' then 'ASET'
                                  when substr(a.KODE_PERKIRAAN,1,2)='11' then 'ASET LANCAR'
                                  when substr(a.KODE_PERKIRAAN,1,2)='12' then 'ASET TIDAK LANCAR'
                                  when substr(a.KODE_PERKIRAAN,1,2)='20' then 'KEWAJIBAN DAN MODAL'
                                  when substr(a.KODE_PERKIRAAN,1,2)='21' then 'KEWAJIBAN LANCAR'
                                  when substr(a.KODE_PERKIRAAN,1,2)='22' then 'KEWAJIBAN TIDAK LANCAR'
                                  when substr(a.KODE_PERKIRAAN,1,2)='30' then 'KEWAJIBAN DAN MODAL'
                                  when substr(a.KODE_PERKIRAAN,1,2)='31' then 'MODAL'
                                  when substr(a.KODE_PERKIRAAN,1,2)='32' then 'LABA DITAHAN'
                                  when substr(a.KODE_PERKIRAAN,1,2)='33' then 'OCI'
                                  else '-' end) as sub_kategori,
                                  b.level
                                  from
                                  accounting.saldo_kode_perkiraan a
                                  left join  accounting.setup_kode_perkiraan b 
                                  on a.kode_pt=b.kode_pt and a.kode_perkiraan=b.kode_perkiraan
                                  where a.saldo_akhir <> 0 and b.grup='1'
                                  ".$where."
                                  group by a.kode_perkiraan,trim(b.nama_perkiraan),
                                  (case when substr(a.KODE_PERKIRAAN,1,1)='1' then 'ASET'
                                  when substr(a.KODE_PERKIRAAN,1,1)='2' then 'KEWAJIBAN DAN MODAL'
                                  when substr(a.KODE_PERKIRAAN,1,1)='3' then 'KEWAJIBAN DAN MODAL' 
                                  else '-' end),
                                  (case when substr(a.KODE_PERKIRAAN,1,2)='10' then 'ASET'
                                  when substr(a.KODE_PERKIRAAN,1,2)='11' then 'ASET LANCAR'
                                  when substr(a.KODE_PERKIRAAN,1,2)='12' then 'ASET TIDAK LANCAR'
                                  when substr(a.KODE_PERKIRAAN,1,2)='20' then 'KEWAJIBAN DAN MODAL'
                                  when substr(a.KODE_PERKIRAAN,1,2)='21' then 'KEWAJIBAN LANCAR'
                                  when substr(a.KODE_PERKIRAAN,1,2)='22' then 'KEWAJIBAN TIDAK LANCAR'
                                  when substr(a.KODE_PERKIRAAN,1,2)='30' then 'KEWAJIBAN DAN MODAL'
                                  when substr(a.KODE_PERKIRAAN,1,2)='31' then 'MODAL'
                                  when substr(a.KODE_PERKIRAAN,1,2)='32' then 'LABA DITAHAN'
                                  when substr(a.KODE_PERKIRAAN,1,2)='33' then 'OCI'
                                  else '-' end),b.level
                                  order by a.kode_perkiraan"
                                  );
      return $query->result();
    }

    public function kategori_perkiraan($data){
      $query = $this->db->query("select kategori from accounting.kategori_perkiraan where parent='0'");
      return $query->result();

    }

    public function subkategori_perkiraan($data){
      $query = $this->db->query("select kategori,parent from accounting.kategori_perkiraan where parent <> '0'");
      return $query->result();

    }

    public function firstLevelNeracaPT($data){
      $where="";

      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){

        $where .=" and a.kode_pt like '".$data['kode_pt']."%'";
      }else if ($this->session->userdata['session_hak']['is_admin'] != 't') {
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and a.kode_pt in (".$arrayTxt.")";
      }
       if (isset($data['bulan']) && $data['bulan']!= "" && isset($data['bulan2']) && $data['bulan2']!= ""){
        $where .=" and a.bulan between '".$data['bulan']."' and '".$data['bulan2']."'";
      }
      if (isset($data['tahun']) && $data['tahun']!= ""){

        $where .=" and a.tahun='".$data['tahun']."'";
      }
      if (isset($data['level']) && $data['level']!= ""){
        if($data['level'] == '5'){
          $where .=" and a.level between '3' and '4'";
        }else if($data['level'] == '4'){
           $where .=" and a.level between '2' and '3'";
        }else if($data['level'] == '3'){
           $where .=" and a.level between '1' and '2'";
        }else if($data['level'] == '2'){
           $where .=" and a.level between '1' and '1'";
        }
      }

      $query = $this->db->query(" select a.kode_perkiraan,b.nama_perkiraan,
                                  sum(a.saldo_akhir) as saldo_akhir ,b.kategori, sum(a.saldo_akhir) as saldo_akhir ,
                                  (case when substr(a.KODE_PERKIRAAN,1,1)='1' then 'ASET'
                                  when substr(a.KODE_PERKIRAAN,1,1)='2' then 'KEWAJIBAN DAN MODAL'
                                  when substr(a.KODE_PERKIRAAN,1,1)='3' then 'KEWAJIBAN DAN MODAL' 
                                  else '-' end) as kategori,
                                  (case when substr(a.KODE_PERKIRAAN,1,2)='10' then 'ASET'
                                  when substr(a.KODE_PERKIRAAN,1,2)='11' then 'ASET LANCAR'
                                  when substr(a.KODE_PERKIRAAN,1,2)='12' then 'ASET TIDAK LANCAR'
                                  when substr(a.KODE_PERKIRAAN,1,2)='20' then 'KEWAJIBAN DAN MODAL'
                                  when substr(a.KODE_PERKIRAAN,1,2)='21' then 'KEWAJIBAN LANCAR'
                                  when substr(a.KODE_PERKIRAAN,1,2)='22' then 'KEWAJIBAN TIDAK LANCAR'
                                  when substr(a.KODE_PERKIRAAN,1,2)='30' then 'KEWAJIBAN DAN MODAL'
                                  when substr(a.KODE_PERKIRAAN,1,2)='31' then 'MODAL'
                                  when substr(a.KODE_PERKIRAAN,1,2)='32' then 'LABA DITAHAN'
                                  else '-' end) as sub_kategori,b.level
                                  from
                                  accounting.saldo_kode_perkiraan a
                                  left join  accounting.setup_kode_perkiraan b 
                                  on a.kode_pt=b.kode_pt and a.kode_perkiraan=b.kode_perkiraan
                                  where  b.grup='1'
                                  ".$where."
                                  group by a.kode_perkiraan,b.nama_perkiraan,b.kategori,
                                  (case when substr(a.KODE_PERKIRAAN,1,1)='1' then 'ASET'
                                  when substr(a.KODE_PERKIRAAN,1,1)='2' then 'KEWAJIBAN DAN MODAL'
                                  when substr(a.KODE_PERKIRAAN,1,1)='3' then 'KEWAJIBAN DAN MODAL' 
                                  else '-' end),
                                  (case when substr(a.KODE_PERKIRAAN,1,2)='10' then 'ASET'
                                  when substr(a.KODE_PERKIRAAN,1,2)='11' then 'ASET LANCAR'
                                  when substr(a.KODE_PERKIRAAN,1,2)='12' then 'ASET TIDAK LANCAR'
                                  when substr(a.KODE_PERKIRAAN,1,2)='20' then 'KEWAJIBAN DAN MODAL'
                                  when substr(a.KODE_PERKIRAAN,1,2)='21' then 'KEWAJIBAN LANCAR'
                                  when substr(a.KODE_PERKIRAAN,1,2)='22' then 'KEWAJIBAN TIDAK LANCAR'
                                  when substr(a.KODE_PERKIRAAN,1,2)='30' then 'KEWAJIBAN DAN MODAL'
                                  when substr(a.KODE_PERKIRAAN,1,2)='31' then 'MODAL'
                                  when substr(a.KODE_PERKIRAAN,1,2)='32' then 'LABA DITAHAN'
                                  else '-' end),b.level
                                  order by a.kode_perkiraan");
      return $query->result();
    }

    public function secondlevelNeracaPT($data){
      $where="";

      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){

        $where .=" and a.kode_pt like '".$data['kode_pt']."%'";
      }else if ($this->session->userdata['session_hak']['is_admin'] != 't') {
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and a.kode_pt in (".$arrayTxt.")";
      }
       if (isset($data['bulan']) && $data['bulan']!= "" && isset($data['bulan2']) && $data['bulan2']!= ""){
        $where .=" and a.bulan between '".$data['bulan']."' and '".$data['bulan2']."'";
      }
      if (isset($data['tahun']) && $data['tahun']!= ""){

        $where .=" and a.tahun='".$data['tahun']."'";
      }
      if (isset($data['level']) && $data['level']!= ""){
        if($data['level'] == '5'){
          $where .=" and a.level ='5' ";
        }else if($data['level'] == '4'){
           $where .=" and a.level ='4' ";
        }else if($data['level'] == '3'){
           $where .=" anda.level ='3' ";
        }else if($data['level'] == '2'){
           $where .=" and a.level ='2' ";
        }
      }

      $query = $this->db->query(" select a.kode_perkiraan,b.nama_perkiraan,
                                  sum(a.saldo_akhir) as saldo_akhir ,b.kategori, sum(a.saldo_akhir) as saldo_akhir ,
                                  (case when substr(a.KODE_PERKIRAAN,1,1)='1' then 'ASET'
                                  when substr(a.KODE_PERKIRAAN,1,1)='2' then 'KEWAJIBAN DAN MODAL'
                                  when substr(a.KODE_PERKIRAAN,1,1)='3' then 'KEWAJIBAN DAN MODAL' 
                                  else '-' end) as kategori,
                                  (case when substr(a.KODE_PERKIRAAN,1,2)='10' then 'ASET'
                                  when substr(a.KODE_PERKIRAAN,1,2)='11' then 'ASET LANCAR'
                                  when substr(a.KODE_PERKIRAAN,1,2)='12' then 'ASET TIDAK LANCAR'
                                  when substr(a.KODE_PERKIRAAN,1,2)='20' then 'KEWAJIBAN DAN MODAL'
                                  when substr(a.KODE_PERKIRAAN,1,2)='21' then 'KEWAJIBAN LANCAR'
                                  when substr(a.KODE_PERKIRAAN,1,2)='22' then 'KEWAJIBAN TIDAK LANCAR'
                                  when substr(a.KODE_PERKIRAAN,1,2)='30' then 'KEWAJIBAN DAN MODAL'
                                  when substr(a.KODE_PERKIRAAN,1,2)='31' then 'MODAL'
                                  when substr(a.KODE_PERKIRAAN,1,2)='32' then 'LABA DITAHAN'
                                  else '-' end) as sub_kategori,b.level,a.kode_pt
                                  from
                                  accounting.saldo_kode_perkiraan a
                                  left join  accounting.setup_kode_perkiraan b 
                                  on a.kode_pt=b.kode_pt and a.kode_perkiraan=b.kode_perkiraan
                                  where a.saldo_akhir <> 0 and b.grup='1'
                                  ".$where."
                                  group by a.kode_perkiraan,b.nama_perkiraan,b.kategori,
                                  (case when substr(a.KODE_PERKIRAAN,1,1)='1' then 'ASET'
                                  when substr(a.KODE_PERKIRAAN,1,1)='2' then 'KEWAJIBAN DAN MODAL'
                                  when substr(a.KODE_PERKIRAAN,1,1)='3' then 'KEWAJIBAN DAN MODAL' 
                                  else '-' end),
                                  (case when substr(a.KODE_PERKIRAAN,1,2)='10' then 'ASET'
                                  when substr(a.KODE_PERKIRAAN,1,2)='11' then 'ASET LANCAR'
                                  when substr(a.KODE_PERKIRAAN,1,2)='12' then 'ASET TIDAK LANCAR'
                                  when substr(a.KODE_PERKIRAAN,1,2)='20' then 'KEWAJIBAN DAN MODAL'
                                  when substr(a.KODE_PERKIRAAN,1,2)='21' then 'KEWAJIBAN LANCAR'
                                  when substr(a.KODE_PERKIRAAN,1,2)='22' then 'KEWAJIBAN TIDAK LANCAR'
                                  when substr(a.KODE_PERKIRAAN,1,2)='30' then 'KEWAJIBAN DAN MODAL'
                                  when substr(a.KODE_PERKIRAAN,1,2)='31' then 'MODAL'
                                  when substr(a.KODE_PERKIRAAN,1,2)='32' then 'LABA DITAHAN'
                                  else '-' end),b.level,a.kode_pt
                                  order by a.kode_perkiraan"
                                  );
      return $query->result();
    }

    public function firstlevelNeracaLajur($data){
      $where="";
      $where2="";
      $where3="";

      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){

        $where .=" and a.kode_pt like '".$data['kode_pt']."%'";

      }else if ($this->session->userdata['session_hak']['is_admin'] != 't') {
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and a.kode_pt in (".$arrayTxt.")";
      }
       if (isset($data['bulan']) && $data['bulan']!= "" ){
        $where .=" and a.bulan = '".$data['bulan']."'";
      }
       if (isset($data['bulan2']) && $data['bulan2']!= ""){
        $where2 .=" and c.bulan = '".$data['bulan2']."' ";
      }
      if (isset($data['tahun']) && $data['tahun']!= ""){

        $where .=" and a.tahun='".$data['tahun']."'";
         $where2 .=" and c.tahun='".$data['tahun']."'";
      }
      
      if (isset($data['perkiraan']) && $data['perkiraan']!= "" && isset($data['perkiraan2']) && $data['perkiraan2']!= ""){
        $where .=" and a.kode_perkiraan between '".$data['perkiraan']."' and '".$data['perkiraan2']."'";
        $where3 .=" and (a.kode_perkiraan between '".$data['perkiraan']."' and '".$data['perkiraan2']."') ";

      }

      $query = $this->db->query("SELECT a.kode_perkiraan, 
                                       b.nama_perkiraan, 
                                       a.saldo_awal AS saldo_awal, 
                                       c.saldo_akhir AS saldo_akhir, 
                                       b.status ,
                                       d.saldo_akhir  as saldo_akhir_lr,b.grup
                                FROM   accounting.saldo_kode_perkiraan a 
                                       LEFT JOIN accounting.setup_kode_perkiraan b 
                                              ON a.kode_pt = b.kode_pt 
                                                 AND a.kode_perkiraan = b.kode_perkiraan 
                                       LEFT JOIN accounting.saldo_kode_perkiraan c 
                                              ON a.kode_pt = c.kode_pt 
                                                 AND a.kode_perkiraan = c.kode_perkiraan ".$where2." 
                                        Left join (select sum(a.jumlah_debet-a.jumlah_kredit) as saldo_akhir,a.kode_perkiraan,a.kode_pt from accounting.jurnal_memorial_detail a
                                                   left join accounting.jurnal_memorial_heading b on a.no_jurnal=b.no_jurnal and a.kode_pt=b.kode_pt
                                                   where a.kode_pt='".$data['kode_pt']."' and b.flag='t'
                                                  and (b.bulan between '".$data['bulan']."' and '".$data['bulan2']."') 
                                                  ".$where3."
                                                  and b.tahun='".$data['tahun']."' group by a.kode_perkiraan,a.kode_pt) d on d.kode_pt=a.kode_pt and d.kode_perkiraan = a.kode_perkiraan 
                                WHERE  b.level = '5' 
                                       ".$where." 
                                ORDER  BY a.kode_perkiraan "
                                  );
      return $query->result();
    }    
  //pragma mark mutasi buku besar
  public function model_rincian_keuangan_pre_heading($param){
    $where = "";
    if ($param['bulan1'] != '') {
      $where .= " AND skp.bulan = '".$param['bulan1']."'";
    }

    if ($param['tahun'] != '') {
      $where .= " AND skp.tahun = '".$param['tahun']."'";
    }

    if ($param['kdperk'] != '') {
      $where .= " AND skp.kode_perkiraan like '".substr($param['kdperk'],0,4)."%'";
    }

    $query = $this->db->query("SELECT skp.kode_perkiraan,
                              sekp.nama_perkiraan,
                              substring(skp.kode_perkiraan from 0 for 7) as key 
                              FROM accounting.saldo_kode_perkiraan skp 
                              INNER JOIN accounting.setup_kode_perkiraan sekp 
                              ON skp.LOKASI = sekp.LOKASI 
                              AND skp.KODE_PERKIRAAN = sekp.KODE_PERKIRAAN 
                              AND skp.KODE_PT = sekp.KODE_PT
                              INNER JOIN accounting.setup_kode_perkiraan skp1 
                              ON skp.LOKASI =  skp1.LOKASI 
                              AND skp1.KODE_PERKIRAAN = substring(skp.kode_perkiraan from 0 for 7)||'00'
                              AND skp1.KODE_PT = sekp.KODE_PT
                              WHERE skp.kode_pt = '".$param['site']."' 
                              AND skp.lokasi = '101' 
                              AND skp.level = '5' 
                              AND skp.saldo_akhir <> '0' ".$where." 
                              GROUP BY skp.kode_perkiraan,sekp.nama_perkiraan
                              ORDER BY skp.kode_perkiraan");
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function model_rincian_keuangan_heading($param){
    $where = "";
    if ($param['bulan1'] != '') {
      $where .= " AND skp.bulan = '".$param['bulan1']."'";
    }

    if ($param['tahun'] != '') {
      $where .= " AND skp.tahun = '".$param['tahun']."'";
    }

    if ($param['kdperk'] != '') {
      $where .= " AND skp.kode_perkiraan like '".substr($param['kdperk'],0,4)."%'";
    }

    $query = $this->db->query("SELECT
                              substring(skp.kode_perkiraan from 0 for 7) AS level4,
                              skp1.nama_perkiraan 
                              FROM accounting.saldo_kode_perkiraan skp 
                              INNER JOIN accounting.setup_kode_perkiraan sekp 
                              ON skp.LOKASI = sekp.LOKASI 
                              AND skp.KODE_PERKIRAAN = sekp.KODE_PERKIRAAN 
                              AND skp.KODE_PT = sekp.KODE_PT
                              INNER JOIN accounting.setup_kode_perkiraan skp1 
                              ON skp.LOKASI =  skp1.LOKASI 
                              AND skp1.KODE_PERKIRAAN = substring(skp.kode_perkiraan from 0 for 7)||'00'
                              AND skp1.KODE_PT = sekp.KODE_PT
                              WHERE skp.kode_pt = '".$param['site']."' 
                              AND skp.lokasi = '101' 
                              AND skp.level = '5' 
                              AND skp.saldo_akhir <> '0' ".$where." 
                              GROUP BY substring(skp.kode_perkiraan from 0 for 7),skp1.nama_perkiraan
                              ORDER BY substring(skp.kode_perkiraan from 0 for 7)");
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function model_rincian_keuangan_detail($param){
    $where = "";
    if ($param['bulan1'] != '') {
      $where .= " AND skp.bulan = '".$param['bulan1']."'";
    }

    if ($param['tahun'] != '') {
      $where .= " AND skp.tahun = '".$param['tahun']."'";
    }

    if ($param['kdperk'] != '') {
      $where .= " AND skp.kode_perkiraan like '".substr($param['kdperk'],0,4)."%'";
    }

    $query = $this->db->query("SELECT skp.BULAN, 
                              skp.TAHUN, 
                              skp.LOKASI, 
                              skp.KODE_PT, 
                              sekp.kode_akumulasi, 
                              sekp.LEVEL, 
                              sekp.KODE_PERKIRAAN, 
                              sekp.NAMA_PERKIRAAN, 
                              skp.SALDO_AWAL, 
                              skp.JUMLAH, 
                              skp.SALDO_AKHIR,
                              substring(skp.kode_perkiraan from 0 for 2) AS level1,
                              substring(skp.kode_perkiraan from 0 for 3) AS level2,
                              substring(skp.kode_perkiraan from 0 for 5) AS level3,
                              substring(skp.kode_perkiraan from 0 for 7) AS level4,
                              substring(skp.kode_perkiraan from 0 for 10) AS level5,
                              substring(skp.kode_perkiraan from 0 for 2) AS kepala
                              FROM accounting.saldo_kode_perkiraan skp
                              INNER JOIN accounting.setup_kode_perkiraan sekp
                              ON skp.LOKASI = sekp.LOKASI 
                              AND skp.KODE_PERKIRAAN = sekp.KODE_PERKIRAAN 
                              AND skp.KODE_PT = sekp.KODE_PT
                              WHERE skp.kode_pt = '".$param['site']."' 
                              AND skp.lokasi = '101' 
                              AND skp.level = '5' 
                              AND skp.saldo_akhir <> '0' ".$where." 
                              ORDER BY skp.kode_perkiraan");
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  
  //pragma mark laba rugi
  public function model_laba_rugi_heading($param){
    $where = "";
    $query = $this->db->query("SELECT  
                              sekp.NAMA_PERKIRAAN,
                              sekp.level,
                              substring(sekp.kode_perkiraan from 1 for 1) AS level1, 
                              substring(sekp.kode_perkiraan from 1 for 2) AS level2, 
                              substring(sekp.kode_perkiraan from 1 for 8) AS level5,
                              CASE
                 
                                WHEN (sekp.kode_perkiraan like '41%') THEN '41%'
                                WHEN (sekp.kode_perkiraan like '42%') THEN '42%'
                                WHEN (sekp.kode_perkiraan like '51%') THEN '51%'
                                WHEN (sekp.kode_perkiraan like '52%') THEN '52%'
                                WHEN (sekp.kode_perkiraan like '53%') THEN '53%'
                                WHEN (sekp.kode_perkiraan like '61%') THEN '61%'
                                WHEN (sekp.kode_perkiraan like '62%') THEN '62%'
                                WHEN (sekp.kode_perkiraan like '71%') THEN '71%'
                                WHEN (sekp.kode_perkiraan like '81%') THEN '81%'
                                WHEN (sekp.kode_perkiraan like '91%') THEN '91%'
                                WHEN (sekp.kode_perkiraan like '92%') THEN '92%'
                                ELSE '-'
                              END as group
                              FROM accounting.saldo_kode_perkiraan skp
                              LEFT JOIN accounting.setup_kode_perkiraan sekp
                              ON skp.LOKASI = sekp.LOKASI 
                              AND skp.KODE_PERKIRAAN = sekp.KODE_PERKIRAAN 
                              AND skp.KODE_PT = sekp.KODE_PT
                              LEFT JOIN accounting.saldo_kode_perkiraan skp2
                              ON skp.lokasi = skp2.lokasi
                              AND skp.KODE_PERKIRAAN = skp2.kode_perkiraan
                              AND skp.kode_pt = skp2.kode_pt
                              AND skp2.bulan between '".$param['bulan3']."' and '".$param['bulan4']."'
                              AND skp2.tahun = '".$param['tahun2']."'
                              WHERE skp.kode_pt = '".$param['site']."' 
                              AND skp.bulan between '".$param['bulan1']."' and '".$param['bulan2']."'
                              AND skp.tahun = '".$param['tahun1']."'
                              AND sekp.level = '2'
                              AND ( substring(sekp.kode_perkiraan from 1 for 1) = '4'
                                    OR substring(sekp.kode_perkiraan from 1 for 1) = '5'
                                    OR substring(sekp.kode_perkiraan from 1 for 1) = '6'
                                    OR substring(sekp.kode_perkiraan from 1 for 1) = '7'
                                    OR substring(sekp.kode_perkiraan from 1 for 1) = '8'
                                    OR substring(sekp.kode_perkiraan from 1 for 1) = '9'
                              ) ".$where." 
                              GROUP BY skp.LOKASI, sekp.KODE_AKUMULASI, sekp.NAMA_PERKIRAAN, sekp.kode_perkiraan,skp.KODE_PT,sekp.level
                              ORDER BY sekp.kode_perkiraan");
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function model_laba_rugi_detail($param){
    $where = "";
    $query = $this->db->query("SELECT sekp.KODE_AKUMULASI, 
                              sekp.NAMA_PERKIRAAN,
                              sekp.level, 
                              coalesce(skp1.SALDO_AWAL_FW,0) AS SALDO_AWAL_FW, 
                              coalesce(skp1.JUMLAH_FW,0) AS JUMLAH_FW,
                              coalesce(skp1.SALDO_AKHIR_FW,0) AS SALDO_AKHIR_FW,
                              coalesce(skp2.SALDO_AWAL_BW,0) AS SALDO_AWAL_BW, 
                              coalesce(skp2.JUMLAH_BW,0) AS JUMLAH_BW,
                              coalesce(skp2.SALDO_AKHIR_BW,0) AS SALDO_AKHIR_BW,
                              substring(sekp.kode_perkiraan from 1 for 1) AS level1, 
                              substring(sekp.kode_perkiraan from 1 for 2) AS level2,
                              substring(sekp.kode_perkiraan from 1 for 4) AS level3, 
                              substring(sekp.kode_perkiraan from 1 for 6) AS level4, 
                              substring(sekp.kode_perkiraan from 1 for 8) AS level5,
                              substring(sekp.kode_perkiraan from 1 for 1) AS kepala, 
                              sekp.KODE_PT,
                              CASE
                       
                                WHEN (sekp.kode_perkiraan like '41%') THEN '41%'
                                WHEN (sekp.kode_perkiraan like '42%') THEN '42%'
                                WHEN (sekp.kode_perkiraan like '51%') THEN '51%'
                                WHEN (sekp.kode_perkiraan like '52%') THEN '52%'
                                WHEN (sekp.kode_perkiraan like '53%') THEN '53%'
                                WHEN (sekp.kode_perkiraan like '61%') THEN '61%'
                                WHEN (sekp.kode_perkiraan like '62%') THEN '62%'
                                WHEN (sekp.kode_perkiraan like '71%') THEN '71%'
                                WHEN (sekp.kode_perkiraan like '81%') THEN '81%'
                                WHEN (sekp.kode_perkiraan like '91%') THEN '91%'
                                ELSE '-'
                              END as group
                              FROM accounting.setup_kode_perkiraan sekp
                              LEFT JOIN 
                                ( SELECT kode_pt,
                                  lokasi,
                                  kode_perkiraan,
                                  sum(SALDO_AWAL) SALDO_AWAL_FW,
                                  Sum(JUMLAH) AS JUMLAH_FW,
                                  Sum(SALDO_AKHIR) AS SALDO_AKHIR_FW
                                  FROM accounting.saldo_kode_perkiraan
                                  WHERE bulan between '".$param['bulan1']."' and '".$param['bulan2']."'
                                  AND tahun = '".$param['tahun1']."'
                                  GROUP BY kode_pt,lokasi,kode_perkiraan
                                ) skp1
                              ON skp1.LOKASI = sekp.LOKASI 
                              AND skp1.KODE_PERKIRAAN = sekp.KODE_PERKIRAAN 
                              AND skp1.KODE_PT = sekp.KODE_PT
                              LEFT JOIN 
                                ( SELECT kode_pt,
                                  lokasi,
                                  kode_perkiraan,
                                  sum(SALDO_AWAL) SALDO_AWAL_BW,
                                  Sum(JUMLAH) AS JUMLAH_BW,
                                  Sum(SALDO_AKHIR) AS SALDO_AKHIR_BW
                                  FROM accounting.saldo_kode_perkiraan
                                  WHERE bulan between '".$param['bulan3']."' and '".$param['bulan4']."'
                                  AND tahun = '".$param['tahun2']."'
                                  GROUP BY kode_pt,lokasi,kode_perkiraan
                                ) skp2
                              ON skp2.LOKASI = sekp.LOKASI 
                              AND skp2.KODE_PERKIRAAN = sekp.KODE_PERKIRAAN 
                              AND skp2.KODE_PT = sekp.KODE_PT
                              WHERE 
                              sekp.kode_pt = '".$param['site']."' 
                              AND sekp.level between '2' AND  '".$param['level']."'
                              AND ( substring(sekp.kode_perkiraan from 1 for 1) = '4'
                                    OR substring(sekp.kode_perkiraan from 1 for 1) = '5'
                                    OR substring(sekp.kode_perkiraan from 1 for 1) = '6'
                                    OR substring(sekp.kode_perkiraan from 1 for 1) = '7'
                                    OR substring(sekp.kode_perkiraan from 1 for 1) = '8'
                                    OR substring(sekp.kode_perkiraan from 1 for 1) = '9'
                              ) ".$where." 
                              ORDER BY sekp.kode_perkiraan");
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }


  public function model_budgetvsreal_heading($param){
    $where = "";
    if ($param['bulan_budget1'] != '' && $param['bulan_budget2']) {
      $where .= " AND skp.bulan between  '".$param['bulan_budget1']."' and '".$param['bulan_budget2']."'";
    }

    if ($param['tahun_budget'] != '') {
      $where .= " AND skp.tahun = '".$param['tahun_budget']."'";
    }
    // if ($param['bulan_real1'] != '' && $param['bulan_real2']) {
    //   $where .= " AND skp.bulan between  '".$param['bulan_real1']."' and '".$param['bulan_real2']."'";
    // }

    // if ($param['tahun_real'] != '') {
    //   $where .= " AND skp.tahun = '".$param['tahun_real']."'";
    // }

    if ($param['kdperk'] != '') {
      $where .= " AND skp.kode_perkiraan like '".substr($param['kdperk'],0,4)."%'";
    }

    $query = $this->db->query("SELECT
                              substring(skp.kode_perkiraan from 0 for 7) AS level4,
                              skp1.nama_perkiraan 
                              FROM accounting.saldo_kode_perkiraan skp 
                              INNER JOIN accounting.setup_kode_perkiraan sekp 
                              ON skp.LOKASI = sekp.LOKASI 
                              AND skp.KODE_PERKIRAAN = sekp.KODE_PERKIRAAN 
                              AND skp.KODE_PT = sekp.KODE_PT
                              INNER JOIN accounting.setup_kode_perkiraan skp1 
                              ON skp.LOKASI =  skp1.LOKASI 
                              AND skp1.KODE_PERKIRAAN = substring(skp.kode_perkiraan from 0 for 7)||'00'
                              AND skp1.KODE_PT = sekp.KODE_PT
                              WHERE skp.kode_pt = '".$param['site']."' 
                              AND skp.lokasi = '101' 
                              AND skp.level = '5' 
                              AND skp.saldo_akhir <> '0' ".$where." 
                              GROUP BY substring(skp.kode_perkiraan from 0 for 7),skp1.nama_perkiraan
                              ORDER BY substring(skp.kode_perkiraan from 0 for 7)");
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

   public function model_budgetvsreal_detail($param){
    $where = "";
    $where2 ="";
    if ($param['bulan_budget1'] != '' && $param['bulan_budget2']) {
      $where .= " AND skp.bulan between  '".$param['bulan_budget1']."' and '".$param['bulan_budget2']."'";
    }

    if ($param['tahun_budget'] != '') {
      $where .= " AND skp.tahun = '".$param['tahun_budget']."'";
    }
     if ($param['bulan_real1'] != '' && $param['bulan_real2']) {
       $where2 .= " AND bulan between  '".$param['bulan_real1']."' and '".$param['bulan_real2']."'";
     }

     if ($param['tahun_real'] != '') {
       $where2 .= " AND tahun = '".$param['tahun_real']."'";
     }

    if ($param['kdperk'] != '') {
      $where .= " AND skp.kode_perkiraan like '".substr($param['kdperk'],0,4)."%'";
      $where2 .= " AND kode_perkiraan like '".substr($param['kdperk'],0,4)."%'";
    }

    $query = $this->db->query("SELECT skp.BULAN, 
                              skp.TAHUN, 
                              skp.LOKASI, 
                              skp.KODE_PT, 
                              sekp.kode_akumulasi, 
                              sekp.LEVEL, 
                              sekp.KODE_PERKIRAAN, 
                              sekp.NAMA_PERKIRAAN, 
                              skp.SALDO_AWAL, 
                              sum(skp.JUMLAH), 
                              skp.SALDO_AKHIR,
                              substring(skp.kode_perkiraan from 0 for 2) AS level1,
                              substring(skp.kode_perkiraan from 0 for 3) AS level2,
                              substring(skp.kode_perkiraan from 0 for 5) AS level3,
                              substring(skp.kode_perkiraan from 0 for 7) AS level4,
                              substring(skp.kode_perkiraan from 0 for 10) AS level5,
                              substring(skp.kode_perkiraan from 0 for 2) AS kepala,a.budget
                              FROM accounting.saldo_kode_perkiraan skp
                              INNER JOIN accounting.setup_kode_perkiraan sekp
                              ON skp.LOKASI = sekp.LOKASI 
                              AND skp.KODE_PERKIRAAN = sekp.KODE_PERKIRAAN 
                              AND skp.KODE_PT = sekp.KODE_PT
                              LEFT JOIN 
                                (select sum(bsaldo_akhir) as budget ,kode_pt,kode_perkiraan from accounting.saldo_kode_perkiraan 
                                WHERE kode_pt = '".$param['site']."'  AND lokasi = '101' AND level = '5' AND saldo_akhir <> '0' ".$where2." 
                                GROUP BY kode_pt,kode_perkiraan) a 
                                on a.kode_pt=skp.kode_pt and a.kode_perkiraan=skp.kode_perkiraan 
                              WHERE skp.kode_pt = '".$param['site']."' 
                              AND skp.lokasi = '101' 
                              AND skp.level = '5' 
                              AND skp.saldo_akhir <> '0' ".$where." 
                              GROUP BY skp.BULAN, 
                              skp.TAHUN, 
                              skp.LOKASI, 
                              skp.KODE_PT, 
                              sekp.kode_akumulasi, 
                              sekp.LEVEL, 
                              sekp.KODE_PERKIRAAN, 
                              sekp.NAMA_PERKIRAAN, 
                              skp.SALDO_AWAL, 
                              skp.SALDO_AKHIR,
                              substring(skp.kode_perkiraan from 0 for 2) ,
                              substring(skp.kode_perkiraan from 0 for 3) ,
                              substring(skp.kode_perkiraan from 0 for 5) ,
                              substring(skp.kode_perkiraan from 0 for 7) ,
                              substring(skp.kode_perkiraan from 0 for 10),
                              substring(skp.kode_perkiraan from 0 for 2) ,a.budget
                              ");
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }


  public function model_laporan_bpu_heading($param){
    $where = '';
    
    if ($param['site_id'] != '') {
      $where .= " AND a.kode_pt = '".$param['site_id']."'";
    }else if ($this->session->userdata['session_hak']['is_admin'] != 't') {
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and a.kode_pt in (".$arrayTxt.")";
      }

    if ($param['transaksi1'] != '' && $param['transaksi2'] != '') {
      $where .= " AND a.no_transaksi between '".$param['transaksi1']."' AND '".$param['transaksi2']."'";
    }else if($param['transaksi1'] != '' && $param['transaksi2'] == ''){
      $where .= " AND a.no_transaksi = '".$param['transaksi1']."'";
    }else if($param['transaksi1'] == '' && $param['transaksi2'] != ''){
      $where .= " AND a.no_transaksi = '".$param['transaksi2']."'";
    }

    if ($param['date1'] != '' && $param['date2'] != '' && $param['date1'] != '-' && $param['date2'] != '-') {
      $where .= " AND date(a.tgl_transaksi) between '".$param['date1']."' AND '".$param['date2']."'";
    }

    if ($param['date_realisasi1'] != '' && $param['date_realisasi2'] != '') {
      $where .= " AND date(a.tgl_realisasi) between '".$param['date_realisasi1']."' AND '".$param['date_realisasi2']."'";
    }

    if ($param['date_posting1'] != '' && $param['date_posting2'] != '') {
      $where .= " AND date(a.tgl_posting) between '".$param['date_posting1']."' AND '".$param['date_posting2']."'";
    }

    if ($param['optionStatus'] != '3') {
      $where .= " AND a.status_transaksi = '".$param['optionStatus']."'";
    }

    if ($param['dept'] != '6') {
      $where .= " AND a.dept = '".$param['dept']."'";
    }

    if ($param['lokasi'] != '') {
      $where .= " AND a.kode_lokasi like '%".$param['lokasi']."%'";
    }

    if ($param['kdperk'] != '') {
      $where .= " AND a.kode_perkiraan = '%".$param['kdperk']."%'";
    }

    if ($param['kdakt'] != '') {
      $where .= " AND a.kode_activity = '%".$param['kdakt']."%'";
    }

    if ($param['posting'] != '') {
      $where .= " AND a.id_posting = '%".$param['posting']."%'";
    }

    // if ($param['trans'] != '') {
    //   $where .= " AND a.jenis_transaksi = '".$param['trans']."'";
    // }

    if ($param['ket'] != '') {
      $where .= " AND a.keterangan like  '%".$param['ket']."%'";
    }

    if ($param['kepada'] != '') {
      $where .= " AND e.kepada = '".$param['kepada']."'";
    }

    $query = $this->db->query("SELECT a.*, date(a.tgl_transaksi) as tgl_bpu,date(a.tgl_realisasi) as tgl_realisasi, b.nama_perkiraan, c.nama_activity,a.kode_perkiraan as kode_perkiraan_heading,
                              d.*,to_char(e.tgl_transaksi,'DD/MM/YYYY') as tgl_transaksi_pp, f.kode_perkiraan as kd_p_pp,g.nama_perkiraan as nm_p_pp,f.kode_activity as kd_ac_pp,f,h.nama_activity as nm_ac_pp,
                              f.status as sts_pp,f.jumlah as juml_pp, e.id_posting as id_pp,
                              i.nama as nama_npk1,j.nama as nama_npk2,k.nama as nama_npk3,l.nama as nama_npk4,m.nama as nama_npk5,
                              n.nama_organisasi as jabatan1,o.nama_organisasi as jabatan2,p.nama_organisasi as jabatan3,q.nama_organisasi as jabatan4,r.nama_organisasi as jabatan5,
                              s.id_approval as id_approval1,t.id_approval as id_approval2,u.id_approval as id_approval3,v.id_approval as id_approval4,w.id_approval as id_approval5,
                              to_char(s.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(t.tgl_approval,'DD/MM/YYYY') as tgl_approval2,to_char(u.tgl_approval,'DD/MM/YYYY') as tgl_approval3,
                              to_char(v.tgl_approval,'DD/MM/YYYY') as tgl_approval4,to_char(w.tgl_approval,'DD/MM/YYYY') as tgl_approval5,a.status_transaksi,
                              g.status as sts_sk
                              FROM accounting.transaksi_pp_heading a 
                              INNER JOIN accounting.setup_kode_perkiraan b on a.kode_pt = b.kode_pt AND a.kode_perkiraan = b.kode_perkiraan
                              LEFT JOIN accounting.setup_kode_activity c on a.kode_pt = c.kode_pt AND a.kode_activity = c.kode_activity
                              INNER JOIN accounting.transaksi_pp_detail d ON a.kode_pt = d.kode_pt AND a.no_transaksi = d.no_transaksi
                              LEFT JOIN accounting.transaksi_voucher_heading e ON a.kode_pt = e.kode_pt AND d.no_faktur = e.no_transaksi
                              left join accounting.transaksi_voucher_detail f ON e.no_transaksi = f.no_transaksi and e.kode_pt=f.kode_pt
                              left join accounting.setup_kode_perkiraan g ON a.kode_pt = g.kode_pt AND f.kode_perkiraan = g.kode_perkiraan
                              LEFT JOIN accounting.setup_kode_activity h on a.kode_pt = h.kode_pt AND h.kode_activity = f.kode_activity

                              left join payroll.master_biodata i on a.kode_npk1=i.no_npk
                              left join payroll.master_biodata j on a.kode_npk2=j.no_npk
                              left join payroll.master_biodata k on a.kode_npk3=k.no_npk
                              left join payroll.master_biodata l on a.kode_npk4=l.no_npk
                              left join payroll.master_biodata m on a.kode_npk5=m.no_npk
                              left join payroll.master_kelompok_organisasi n on i.bagian=n.kode_organisasi and n.kelompok_organisasi='6'
                              left join payroll.master_kelompok_organisasi o on j.bagian=o.kode_organisasi and o.kelompok_organisasi='6'
                              left join payroll.master_kelompok_organisasi p on k.bagian=p.kode_organisasi and p.kelompok_organisasi='6'
                              left join payroll.master_kelompok_organisasi q on l.bagian=q.kode_organisasi and q.kelompok_organisasi='6'
                              left join payroll.master_kelompok_organisasi r on m.bagian=r.kode_organisasi and r.kelompok_organisasi='6'
                              left join approval s on s.no_transaksi=a.no_transaksi and s.no_npk=a.kode_npk1
                              left join approval t on t.no_transaksi=a.no_transaksi and t.no_npk=a.kode_npk2
                              left join approval u on u.no_transaksi=a.no_transaksi and u.no_npk=a.kode_npk3
                              left join approval v on v.no_transaksi=a.no_transaksi and v.no_npk=a.kode_npk4
                              left join approval w on w.no_transaksi=a.no_transaksi and w.no_npk=a.kode_npk5
                              WHERE 1=1 ".$where." order by a.kode_pt,a.no_transaksi");
    return $query->result() ;
  }

  public function model_laporan_bpu_detail($param){
    $where = '';

    if ($param['site_id'] != '') {
      $where .= " AND a.kode_pt = '".$param['site_id']."'";
    }else if ($this->session->userdata['session_hak']['is_admin'] != 't') {
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and a.kode_pt in (".$arrayTxt.")";
      }

    if ($param['transaksi1'] != '' && $param['transaksi2'] != '') {
      $where .= " AND b.no_transaksi between '".$param['transaksi1']."' AND '".$param['transaksi2']."'";
    }else if($param['transaksi1'] != '' && $param['transaksi2'] == ''){
      $where .= " AND b.no_transaksi = '".$param['transaksi1']."'";
    }else if($param['transaksi1'] == '' && $param['transaksi2'] != ''){
      $where .= " AND b.no_transaksi = '".$param['transaksi2']."'";
    }

    if ($param['date1'] != '' && $param['date2'] != '' && $param['date1'] != '-' && $param['date2'] != '-') {
      $where .= " AND date(b.tgl_transaksi) between '".$param['date1']."' AND '".$param['date2']."'";
    }

    if ($param['date_realisasi1'] != '' && $param['date_realisasi2'] != '') {
      $where .= " AND date(b.tgl_realisasi) between '".$param['date_realisasi1']."' AND '".$param['date_realisasi2']."'";
    }

    if ($param['date_posting1'] != '' && $param['date_posting2'] != '') {
      $where .= " AND date(b.tgl_posting) between '".$param['date_posting1']."' AND '".$param['date_posting2']."'";
    }

    if (isset($param['optionStatus']) && $param['optionStatus'] != '3' && $param['optionStatus'] != '') {
      $where .= " AND b.status_transaksi = '".$param['optionStatus']."'";
    }

    if (isset($param['dept']) && $param['dept'] != '6' && $param['dept'] != '') {
      $where .= " AND b.dept = '".$param['dept']."'";
    }

    if ($param['lokasi'] != '') {
      $where .= " AND b.kode_lokasi like '%".$param['lokasi']."%'";
    }

    if ($param['kdperk'] != '') {
      $where .= " AND b.kode_perkiraan = '%".$param['kdperk']."%'";
    }

    if ($param['kdakt'] != '') {
      $where .= " AND b.kode_activity = '%".$param['kdakt']."%'";
    }

    if ($param['posting'] != '') {
      $where .= " AND b.id_posting = '%".$param['posting']."%'";
    }

    // if ($param['trans'] != '') {
    //   $where .= " AND b.jenis_transaksi = '".$param['trans']."'";
    // }

    if ($param['ket'] != '') {
      $where .= " AND upper(b.keterangan) like '%".strtoupper($param['ket'])."%'";
    }

    if ($param['kepada'] != '') {
      $where .= " AND upper(c.kepada) like '%".strtoupper($param['kepada'])."%'";
    }

    if ($param['report'] == '1') {
      $query = $this->db->query("SELECT a.no_transaksi,a.no_faktur,a.jumlah,c.keterangan as ket, d.nama_perkiraan
                              FROM accounting.transaksi_pp_detail a
                              INNER JOIN accounting.transaksi_pp_heading b ON a.kode_pt = b.kode_pt AND a.no_transaksi = b.no_transaksi
                              INNER JOIN accounting.transaksi_voucher_heading c ON a.kode_pt = c.kode_pt AND a.no_faktur = c.no_transaksi
                              inner JOIN accounting.setup_kode_perkiraan d on a.kode_pt = d.kode_pt AND b.kode_perkiraan = d.kode_perkiraan
                              WHERE 1=1 ".$where."
                              GROUP BY a.no_transaksi,a.no_faktur,a.jumlah,c.keterangan, d.nama_perkiraan");
    }else{
      $query = $this->db->query("SELECT a.no_transaksi,a.no_faktur,a.jumlah,c.keterangan as ket, d.nama_perkiraan, e.kode_activity, e.kode_perkiraan
                            FROM accounting.transaksi_pp_detail a
                            INNER JOIN accounting.transaksi_pp_heading b ON a.kode_pt = b.kode_pt AND a.no_transaksi = b.no_transaksi
                            INNER JOIN accounting.transaksi_voucher_heading c ON a.kode_pt = c.kode_pt AND a.no_faktur = c.no_transaksi
                            inner JOIN accounting.setup_kode_perkiraan d on a.kode_pt = d.kode_pt AND b.kode_perkiraan = d.kode_perkiraan
                            LEFT JOIN accounting.setup_kode_activity e ON b.kode_pt = e.kode_pt AND b.kode_activity = e.kode_activity 
                            WHERE 1=1 ".$where." 
                            GROUP BY a.no_transaksi,a.no_faktur,a.jumlah,c.keterangan, d.nama_perkiraan, e.kode_activity, e.kode_perkiraan");
    }
    return $query->result() ;
  }

  public function secondLevelBudget2($data){
      $where="";

      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){

        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }else if ($this->session->userdata['session_hak']['is_admin'] != 't') {
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and a.kode_pt in (".$arrayTxt.")";
      }
      if (isset($data['bulan']) && $data['bulan']!= ""){

        $where .=" and a.bulan='".$data['bulan']."'";
      }
      if (isset($data['tahun']) && $data['tahun']!= ""){

        $where .=" and a.tahun='".$data['tahun']."'";
      }
      $query = $this->db->query("select a.kode_perkiraan,b.nama_perkiraan,
                                 a.bsaldo_awal,a.bjumlah,bsaldo_akhir 
                                  from accounting.saldo_kode_perkiraan a
                                  left join accounting.setup_kode_perkiraan b
                                  on a.kode_pt=b.kode_pt and a.kode_perkiraan=b.kode_perkiraan
                                  left join accounting.saldo_kode_aktivitas c on a.kode_pt=c.kode_pt and a.kode_perkiraan=c.kode_perkiraan and a.bulan=c.bulan and a.tahun=c.tahun 
                                  where a.bsaldo_awal <> '0' and c.total_b <> 0 ".$where." 
                                  order by kode_perkiraan");
      return $query->result();
    }

    public function secondlevelNeracaLajur($data){
      $where="";

      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){

        $where .=" and a.kode_pt like '".$data['kode_pt']."%'";
      }else if ($this->session->userdata['session_hak']['is_admin'] != 't') {
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and a.kode_pt in (".$arrayTxt.")";
      }
       if (isset($data['bulan']) && $data['bulan']!= "" && isset($data['bulan2']) && $data['bulan2']!= ""){
        $where .=" and a.bulan between '".$data['bulan']."' and '".$data['bulan2']."'";
      }
      if (isset($data['tahun']) && $data['tahun']!= ""){

        $where .=" and a.tahun='".$data['tahun']."'";
      }
      
      if (isset($data['perkiraan']) && $data['perkiraan']!= "" && isset($data['perkiraan2']) && $data['perkiraan2']!= ""){
        $where .=" and b.kode_perkiraan between '".$data['perkiraan']."' and '".$data['perkiraan2']."'";
      }

      $query = $this->db->query(" select b.tm,a.keterangan,c.nama_perkiraan,
                                  b.kode_perkiraan,b.kode_activity,a.no_jurnal,a.no_referensi,b.jumlah_debet,b.jumlah_kredit,to_char(a.tgl_jurnal,'DD/MM/YYYY') as tgl_jurnal
                                  from accounting.jurnal_memorial_heading a 
                                  left join accounting.jurnal_memorial_detail b on  a.kode_pt=b.kode_pt and a.no_jurnal=b.no_jurnal  
                                  left join accounting.setup_kode_perkiraan c on  b.kode_pt=c.kode_pt and b.kode_perkiraan = c.kode_perkiraan where a.flag='t' "
                                  .$where.' order by b.kode_perkiraan'
                                  );
      return $query->result();
    }  

    public function model_laporan_revisi_budget_heading($data){
      $where ='';
      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){

        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }else if ($this->session->userdata['session_hak']['is_admin'] != 't') {
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and a.kode_pt in (".$arrayTxt.")";
      }
      if (isset($data['no_transaksi']) && $data['no_transaksi']!= ""){

        $where .=" and a.no_transaksi='".$data['no_transaksi']."'";
      }

      $query = $this->db->query("SELECT 
                a.kode_pt,a.no_transaksi,
                to_char(a.tgl_transaksi,'DD/MM/YYYYY') as tgl_transaksi,
                a.bulan, 
                a.tahun, 
                b.nama as nama_1,
               h.nama_organisasi as bagian_1,
               c.nama as nama_2,
               i.nama_organisasi as bagian_2,
               d.nama as nama_3,
               j.nama_organisasi as bagian_3,
               e.nama as nama_4,
               k.nama_organisasi as bagian_4,
               f.nama as nama_5,
               l.nama_organisasi as bagian_5,
               g.nama_pt,
               m.id_approval as id_approval1,n.id_approval as id_approval2,o.id_approval as id_approval3,p.id_approval as id_approval4,q.id_approval as id_approval5,
                     to_char(m.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(n.tgl_approval,'DD/MM/YYYY') as tgl_approval2,to_char(o.tgl_approval,'DD/MM/YYYY') as tgl_approval3,
                    to_char(p.tgl_approval,'DD/MM/YYYY') as tgl_approval4,
                    to_char(q.tgl_approval,'DD/MM/YYYY') as tgl_approval5,
                a.keterangan,a.flag
                FROM accounting.revisi_budget_heading a
                LEFT JOIN payroll.master_biodata b ON a.kode_npk1 = b.no_npk
                LEFT JOIN payroll.master_biodata c ON a.kode_npk2 = c.no_npk
                LEFT JOIN payroll.master_biodata d ON a.kode_npk3 = d.no_npk
                LEFT JOIN payroll.master_biodata e ON a.kode_npk4 = e.no_npk
                LEFT JOIN payroll.master_biodata f ON a.kode_npk5 = f.no_npk
                LEFT JOIN accounting.tperusahaan g ON a.KODE_PT = g.KODE_PT
                left join payroll.master_kelompok_organisasi h on b.bagian=h.kode_organisasi and h.kelompok_organisasi='6'
                left join payroll.master_kelompok_organisasi i on c.bagian=i.kode_organisasi and i.kelompok_organisasi='6'
                left join payroll.master_kelompok_organisasi j on d.bagian=j.kode_organisasi and j.kelompok_organisasi='6'
                left join payroll.master_kelompok_organisasi k on e.bagian=k.kode_organisasi and k.kelompok_organisasi='6'
                left join payroll.master_kelompok_organisasi l on f.bagian=l.kode_organisasi and l.kelompok_organisasi='6'

                left join approval m on m.no_transaksi=a.no_transaksi and m.no_npk=a.kode_npk1
                left join approval n on n.no_transaksi=a.no_transaksi and n.no_npk=a.kode_npk2
                left join approval o on o.no_transaksi=a.no_transaksi and o.no_npk=a.kode_npk3
                left join approval p on p.no_transaksi=a.no_transaksi and p.no_npk=a.kode_npk4
                left join approval q on q.no_transaksi=a.no_transaksi and q.no_npk=a.kode_npk5
   
                WHERE 1=1 ".$where);
 
    return $query->result();
  }

  public function model_laporan_revisi_budget_detail($data){
      $where='';
      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){

        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }else if ($this->session->userdata['session_hak']['is_admin'] != 't') {
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and a.kode_pt in (".$arrayTxt.")";
      }
      if (isset($data['no_transaksi']) && $data['no_transaksi']!= ""){

        $where .=" and a.no_transaksi='".$data['no_transaksi']."'";
      }

      $query = $this->db->query("SELECT 
                a.kode_activity, b.nama_activity, a.qty_budget, a.revisi_budget,a.total_budget,a.qty_revisi,a.harga_revisi,a.total_revisi,a.total_after_revisi,a.kode_blok
                FROM accounting.revisi_budget_detail a
                left join accounting.setup_kode_activity b on a.kode_pt=b.kode_pt and a.kode_activity=b.kode_activity   
                WHERE 1=1 ".$where);
 
    return $query->result();
  }

  public function model_laporan_bpu_heading2($param){
    $where = '';
    
    if ($param['site_id'] != '') {
      $where .= " AND a.kode_pt = '".$param['site_id']."'";
    }else if ($this->session->userdata['session_hak']['is_admin'] != 't') {
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and a.kode_pt in (".$arrayTxt.")";
      }

    if ($param['transaksi1'] != '' && $param['transaksi2'] != '') {
      $where .= " AND a.no_transaksi between '".$param['transaksi1']."' AND '".$param['transaksi2']."'";
    }else if($param['transaksi1'] != '' && $param['transaksi2'] == ''){
      $where .= " AND a.no_transaksi = '".$param['transaksi1']."'";
    }else if($param['transaksi1'] == '' && $param['transaksi2'] != ''){
      $where .= " AND a.no_transaksi = '".$param['transaksi2']."'";
    }

    if ($param['date1'] != '' && $param['date2'] != '' && $param['date1'] != '-' && $param['date2'] != '-') {
      $where .= " AND date(a.tgl_transaksi) between '".$param['date1']."' AND '".$param['date2']."'";
    }

    if ($param['date_realisasi1'] != '' && $param['date_realisasi2'] != '') {
      $where .= " AND date(a.tgl_realisasi) between '".$param['date_realisasi1']."' AND '".$param['date_realisasi2']."'";
    }

    if ($param['date_posting1'] != '' && $param['date_posting2'] != '') {
      $where .= " AND date(a.tgl_posting) between '".$param['date_posting1']."' AND '".$param['date_posting2']."'";
    }

    if (isset($param['optionStatus']) && $param['optionStatus'] != '3' && $param['optionStatus'] != '') {
      $where .= " AND a.status_transaksi = '".$param['optionStatus']."'";
    }

    if (isset($param['dept']) && $param['dept'] != '6' && $param['dept'] != '') {
      $where .= " AND a.dept = '".$param['dept']."'";
    }

    if ($param['lokasi'] != '') {
      $where .= " AND a.kode_lokasi like '%".$param['lokasi']."%'";
    }

    if ($param['kdperk'] != '') {
      $where .= " AND a.kode_perkiraan = '%".$param['kdperk']."%'";
    }

    if ($param['kdakt'] != '') {
      $where .= " AND a.kode_activity = '%".$param['kdakt']."%'";
    }

    if ($param['posting'] != '') {
      $where .= " AND a.id_posting = '%".$param['posting']."%'";
    }

    // if ($param['trans'] != '') {
    //   $where .= " AND a.jenis_transaksi = '".$param['trans']."'";
    // }

    if ($param['ket'] != '') {
      $where .= " AND upper(a.keterangan) like  '%".strtoupper($param['ket'])."%'";
    }

    // if ($param['kepada'] != '') {
    //   $where .= " AND a.kepada = '".$param['kepada']."'";
    // }

    $query = $this->db->query("SELECT a.*, date(a.tgl_transaksi) as tgl_transaksi,date(a.tgl_realisasi) as tgl_realisasi, b.nama_perkiraan, c.nama_activity,a.kode_perkiraan as kode_perkiraan_heading,
                              d.*,
                                                          i.nama as nama_npk1,j.nama as nama_npk2,k.nama as nama_npk3,l.nama as nama_npk4,m.nama as nama_npk5,
                              n.nama_organisasi as jabatan1,o.nama_organisasi as jabatan2,p.nama_organisasi as jabatan3,q.nama_organisasi as jabatan4,r.nama_organisasi as jabatan5,
                              s.id_approval as id_approval1,t.id_approval as id_approval2,u.id_approval as id_approval3,v.id_approval as id_approval4,w.id_approval as id_approval5,
                              to_char(s.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(t.tgl_approval,'DD/MM/YYYY') as tgl_approval2,to_char(u.tgl_approval,'DD/MM/YYYY') as tgl_approval3,
                              to_char(v.tgl_approval,'DD/MM/YYYY') as tgl_approval4,to_char(w.tgl_approval,'DD/MM/YYYY') as tgl_approval5,a.status_transaksi
                              FROM accounting.transaksi_pp_heading a 
                              INNER JOIN accounting.setup_kode_perkiraan b on a.kode_pt = b.kode_pt AND a.kode_perkiraan = b.kode_perkiraan
                              LEFT JOIN accounting.setup_kode_activity c on a.kode_pt = c.kode_pt AND a.kode_activity = c.kode_activity
                              INNER JOIN accounting.transaksi_pp_detail d ON a.kode_pt = d.kode_pt AND a.no_transaksi = d.no_transaksi


                              left join payroll.master_biodata i on a.kode_npk1=i.no_npk
                              left join payroll.master_biodata j on a.kode_npk2=j.no_npk
                              left join payroll.master_biodata k on a.kode_npk3=k.no_npk
                              left join payroll.master_biodata l on a.kode_npk4=l.no_npk
                              left join payroll.master_biodata m on a.kode_npk5=m.no_npk
                              left join payroll.master_kelompok_organisasi n on i.bagian=n.kode_organisasi and n.kelompok_organisasi='6'
                              left join payroll.master_kelompok_organisasi o on j.bagian=o.kode_organisasi and o.kelompok_organisasi='6'
                              left join payroll.master_kelompok_organisasi p on k.bagian=p.kode_organisasi and p.kelompok_organisasi='6'
                              left join payroll.master_kelompok_organisasi q on l.bagian=q.kode_organisasi and q.kelompok_organisasi='6'
                              left join payroll.master_kelompok_organisasi r on m.bagian=r.kode_organisasi and r.kelompok_organisasi='6'
                              left join approval s on s.no_transaksi=a.no_transaksi and s.no_npk=a.kode_npk1
                              left join approval t on t.no_transaksi=a.no_transaksi and t.no_npk=a.kode_npk2
                              left join approval u on u.no_transaksi=a.no_transaksi and u.no_npk=a.kode_npk3
                              left join approval v on v.no_transaksi=a.no_transaksi and v.no_npk=a.kode_npk4
                              left join approval w on w.no_transaksi=a.no_transaksi and w.no_npk=a.kode_npk5
                              WHERE 1=1 ".$where);
    return $query->result() ;
  }

  public function model_laporan_pp_heading($data){
    $where = '';
    
    if (isset($data['no_transaksi']) && $data['no_transaksi']!= ""){
        if (isset($data['no_transaksi2']) && $data['no_transaksi2']!= ""){
           $where .="and a.no_transaksi between '".$data['no_transaksi']."' and '".$data['no_transaksi2']."'";
        }else{
          $where .=" and a.no_transaksi='".$data['no_transaksi']."'";
        }  
      }
      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){

        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }else if ($this->session->userdata['session_hak']['is_admin'] != 't') {
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and a.kode_pt in (".$arrayTxt.")";
      }
      if (isset($data['tanggal_awal']) && $data['tanggal_awal']!= "" && isset($data['tanggal_akhir']) && $data['tanggal_akhir']!= ""){
        $where .=" and a.tgl_transaksi between '".$data['tanggal_awal']."' and '".$data['tanggal_akhir']."'";
      }
      if (isset($data['dept']) && $data['dept']!= ""){

        $where .=" and a.dept='".$data['dept']."'";
      }
      if (isset($data['kode_perkiraan']) && $data['kode_perkiraan']!= ""){

        $where .=" and c.kode_perkiraan='".$data['kode_perkiraan']."'";
      }
      if (isset($data['kode_activity']) && $data['kode_activity']!= ""){

        $where .=" and c.kode_activity='".$data['kode_activity']."'";
      }
      if (isset($data['dibayarkan']) && $data['dibayarkan']!= ""){

        $where .=" and upper(a.kepada) like '%".strtoupper($data['dibayarkan'])."%'";
      }
      if (isset($data['keterangan']) && $data['keterangan']!= ""){

        $where .=" and upper(a.keterangan) like '%".strtoupper($data['keterangan'])."%'";
      }

      if (isset($data['id_posting']) && $data['id_posting']!= ""){

        $where .=" and a.id_posting='".$data['id_posting']."'";
      }
      if (isset($data['status']) && $data['status']!= ""){

        $where .=" and a.status_transaksi='".$data['status']."'";
      }

      if (isset($data['is_bpu']) && $data['is_bpu']!= ""){
        if($data['is_bpu'] == '1'){
          $where .=" and a.tgl_posting is not null";
        }else{
          $where .=" and a.tgl_posting is  null";
        }
        
      }

      if (isset($data['no_referensi']) && $data['no_referensi']!= ""){

        $where .=" and upper(a.no_referensi) like '%".strtoupper($data['no_referensi'])."%'";
      }

    $query = $this->db->query("SELECT a.kode_pt,a.no_transaksi,to_char(a.tgl_transaksi,'DD/MM/YYYY') as tgl_transaksi,a.keterangan,a.kepada,a.no_referensi,a.total,a.status_transaksi,
                              d.no_transaksi as no_bpu
                              FROM accounting.transaksi_voucher_heading a 
                              left join accounting.transaksi_voucher_detail c 
                                 on a.no_transaksi = c.no_transaksi
                              left join accounting.transaksi_pp_detail d on a.kode_pt=d.kode_pt and d.no_faktur=a.no_transaksi
                                 WHERE 1=1 ".$where."
                              GROUP BY a.kode_pt,a.no_transaksi,a.tgl_transaksi,a.keterangan,a.kepada,a.no_referensi,a.total,a.status_transaksi,d.no_transaksi"
                              );
    return $query->result() ;
  }

  public function rekap_cost($data){

    $query = $this->db->query("SELECT a.kode_blok,sum(a.luas) as luas, 
                             b.hk_lc,
                             c.hk_lcc,
                             d.hk_tks  ,
                             e.hk_panen ,
                             f.hk_perawatan  
                      FROM   landclearing.master_blok a 
                             LEFT JOIN (SELECT a.kode_pt, 
                                               a.kode_blok, 
                                               Sum(( a.nilai_hk + a.premi + a.lembur + a.puding 
                                                     + a.t_jabatan + a.t_makan + a.t_transport - 
                                                     a.pinalti )) 
                                                                                 AS hk_lc 
                                        FROM   payroll.transaksi_aktifitas_detail a 
                                        WHERE a.kode_pt = '".$data['kode_pt']."' and  a.kode_activity IN (SELECT kode_aktivitas 
                                                                   FROM   payroll.setup_grup_panen 
                                                                   WHERE  grup = 'LAND CLEARING' GROUP BY kode_aktivitas) 
                                        GROUP  BY a.kode_blok, 
                                                  a.kode_pt) b 
                                    ON a.kode_blok = b.kode_blok 
                                       AND a.kode_pt = b.kode_pt
                              LEFT JOIN (SELECT a.kode_pt, 
                                               a.kode_blok, 
                                               Sum(( a.nilai_hk + a.premi + a.lembur + a.puding 
                                                     + a.t_jabatan + a.t_makan + a.t_transport - 
                                                     a.pinalti )) 
                                                                                 AS hk_lcc 
                                        FROM   payroll.transaksi_aktifitas_detail a 
                                        WHERE  a.kode_pt = '".$data['kode_pt']."' and a.kode_activity IN (SELECT kode_aktivitas 
                                                                   FROM   payroll.setup_grup_panen 
                                                                   WHERE  grup = 'TANAM LCC' GROUP BY kode_aktivitas) 
                                        GROUP  BY a.kode_blok, 
                                                  a.kode_pt) c 
                                    ON a.kode_blok = c.kode_blok 
                                       AND a.kode_pt = c.kode_pt
                              LEFT JOIN (SELECT a.kode_pt, 
                                               a.kode_blok, 
                                               Sum(( a.nilai_hk + a.premi + a.lembur + a.puding 
                                                     + a.t_jabatan + a.t_makan + a.t_transport - 
                                                     a.pinalti )) 
                                                                                 AS hk_tks 
                                        FROM   payroll.transaksi_aktifitas_detail a 
                                        WHERE  a.kode_pt = '".$data['kode_pt']."' and  a.kode_activity IN (SELECT kode_aktivitas 
                                                                   FROM   payroll.setup_grup_panen 
                                                                   WHERE  grup = 'TANAM KELAPA SAWIT' GROUP BY kode_aktivitas) 
                                        GROUP  BY a.kode_blok, 
                                                  a.kode_pt) d 
                                    ON a.kode_blok = d.kode_blok 
                                       AND a.kode_pt = d.kode_pt 
                               LEFT JOIN (SELECT a.kode_pt, 
                                               a.kode_blok, 
                                               Sum(( a.nilai_hk + a.premi + a.lembur + a.puding 
                                                     + a.t_jabatan + a.t_makan + a.t_transport - 
                                                     a.pinalti )) 
                                                                                 AS hk_panen 
                                        FROM   payroll.transaksi_aktifitas_detail a 
                                        WHERE  a.kode_pt = '".$data['kode_pt']."' and  a.kode_activity IN (SELECT kode_aktivitas 
                                                                   FROM   payroll.setup_grup_panen 
                                                                   WHERE  grup = 'PANEN' GROUP BY kode_aktivitas) 
                                        GROUP  BY a.kode_blok, 
                                                  a.kode_pt) e 
                                    ON a.kode_blok = e.kode_blok 
                                       AND a.kode_pt = e.kode_pt
                                LEFT JOIN (SELECT a.kode_pt, 
                                               a.kode_blok, 
                                               Sum(( a.nilai_hk + a.premi + a.lembur + a.puding 
                                                     + a.t_jabatan + a.t_makan + a.t_transport - 
                                                     a.pinalti )) 
                                                                                 AS hk_perawatan 
                                        FROM   payroll.transaksi_aktifitas_detail a 
                                        WHERE  a.kode_pt = '".$data['kode_pt']."' and a.kode_activity IN (SELECT kode_aktivitas 
                                                                   FROM   payroll.setup_grup_panen 
                                                                   WHERE  grup = 'PERAWATAN TBM 1' OR grup = 'PERAWATAN TBM 2' OR grup = 'PERAWATAN TBM 3' OR grup = 'PERAWATAN TM' GROUP BY kode_aktivitas) 
                                        GROUP  BY a.kode_blok, 
                                                  a.kode_pt) f 
                                    ON a.kode_blok = f.kode_blok 
                                       AND a.kode_pt = f.kode_pt  
                      WHERE  a.kode_pt = '".$data['kode_pt']."' group by a.kode_blok, 
                             b.hk_lc,
                             c.hk_lcc,
                             d.hk_tks  ,
                             e.hk_panen ,
                             f.hk_perawatan order by a.kode_blok  ");

    return $query->result() ;

  }

  public function get_bpu_open_all($data) {
    $where ="";
    if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
      $where .=" and kode_pt='".$data['kode_pt']."'";
    }

    $query =  $this->db->query("SELECT kode_pt,no_transaksi,keterangan,coalesce(total,0) as total ,to_char(tgl_transaksi,'DD/MM/YYYY') as tgl_trans,tgl_transaksi,
                                to_char(tgl_realisasi,'DD/MM/YYYY') as tgl_realisasi , 
                                case 
                                    when jenis_transaksi = '1' THEN
                                       'PENERIMAAN'
                                    else
                                      'PENGELURAN'
                                    end as jenis_transaksi
                                FROM accounting.transaksi_pp_heading 
                                WHERE flag <> 'true' and status_trx = '1' ".$where." order by kode_pt,tgl_transaksi ");
    return $query->result();
  }

  public function transfer_dana($data) {

        $where = "";
        $limitOffset = "";
        
        
        if (isset($data['no_transaksi']) &&  $data['no_transaksi'] != ""){
            $where .= " and upper(a.no_transaksi) = '".trim($data['no_transaksi']) ."' ";
        }



         $query = $this->db->query("select 
                                      a.lokasi,
                                      a.kode_pt,
                                      a.no_transaksi,
                                      to_char(tgl_transaksi,'DD/MM/YYYY') as tgl_transaksi,      
                                      b.nama_pt,
                                      e.nama_pt as nama_pt_tujuan,
                                      a.keterangan_penerimaan,
                                      a.total,
                                      a.kode_pt_penerima,
                                      a.keterangan_pengeluaran, 
                                      a.no_jurnal_penerimaan,
                                      a.no_jurnal_pengeluaran,     
                                      a.kode_perkiraan_pengeluaran_a,a.kode_aktivitas_pengeluaran_a,a.status_pengeluaran_a,a.debit_pengeluaran_a,a.kredit_pengeluaran_a,
                                      a.kode_perkiraan_pengeluaran_b,a.kode_aktivitas_pengeluaran_b,a.status_pengeluaran_b,a.debit_pengeluaran_b,a.kredit_pengeluaran_b,
                                      a.kode_perkiraan_penerimaan_a,a.kode_aktivitas_penerimaan_a,a.status_penerimaan_a,a.debit_penerimaan_a,a.kredit_penerimaan_a,
                                      a.kode_perkiraan_penerimaan_b,a.kode_aktivitas_penerimaan_b,a.status_penerimaan_b,a.debit_penerimaan_b,a.kredit_penerimaan_b,                              
                                      a.kode_npk1,
                                      a.kode_npk2,
                                      a.kode_npk3,
                                      a.kode_npk4,
                                      mb1.nama as nama1,
                                      mb2.nama as nama2,
                                      mb3.nama as nama3,
                                      mb4.nama as nama4,
                                      f.nama_perkiraan as nama_perkiraan_pengeluaran_a,
                                      g.nama_perkiraan as nama_perkiraan_pengeluaran_b,
                                      h.nama_perkiraan as nama_perkiraan_penerimaan_a,
                                      i.nama_perkiraan as nama_perkiraan_penerimaan_b,
                                      n.nama_organisasi as jabatan1,o.nama_organisasi as jabatan2,p.nama_organisasi as jabatan3,q.nama_organisasi as jabatan4,
                                      s.id_approval as id_approval1,t.id_approval as id_approval2,u.id_approval as id_approval3,v.id_approval as id_approval4,
                                      to_char(s.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(t.tgl_approval,'DD/MM/YYYY') as tgl_approval2,to_char(u.tgl_approval,'DD/MM/YYYY') as tgl_approval3,
                                      to_char(v.tgl_approval,'DD/MM/YYYY') as tgl_approval4
                                      from accounting.transaksi_transfer_dana a
                                      left join accounting.tperusahaan b on a.kode_pt=b.kode_pt
                                      left join accounting.tperusahaan e on a.kode_pt_penerima=e.kode_pt
                                      left join accounting.setup_kode_perkiraan f on a.kode_pt=f.kode_pt and a.kode_perkiraan_pengeluaran_a=f.kode_perkiraan
                                      left join accounting.setup_kode_perkiraan g on a.kode_pt=g.kode_pt and a.kode_perkiraan_pengeluaran_b=g.kode_perkiraan
                                      left join accounting.setup_kode_perkiraan h on a.kode_pt=h.kode_pt and a.kode_perkiraan_penerimaan_a=h.kode_perkiraan
                                      left join accounting.setup_kode_perkiraan i on a.kode_pt=i.kode_pt and a.kode_perkiraan_penerimaan_b=i.kode_perkiraan
                                      left join payroll.master_biodata mb1 on a.kode_npk1=mb1.no_npk
                                      left join payroll.master_biodata mb2 on a.kode_npk2=mb2.no_npk
                                      left join payroll.master_biodata mb3 on a.kode_npk3=mb3.no_npk
                                      left join payroll.master_biodata mb4 on a.kode_npk4=mb4.no_npk      

                                      left join payroll.master_kelompok_organisasi n on mb1.bagian=n.kode_organisasi and n.kelompok_organisasi='6'
                                      left join payroll.master_kelompok_organisasi o on mb2.bagian=o.kode_organisasi and o.kelompok_organisasi='6'
                                      left join payroll.master_kelompok_organisasi p on mb3.bagian=p.kode_organisasi and p.kelompok_organisasi='6'
                                      left join payroll.master_kelompok_organisasi q on mb4.bagian=q.kode_organisasi and q.kelompok_organisasi='6'

                                      left join approval s on s.no_transaksi=a.no_transaksi and s.no_npk=a.kode_npk1
                                      left join approval t on t.no_transaksi=a.no_transaksi and t.no_npk=a.kode_npk2
                                      left join approval u on u.no_transaksi=a.no_transaksi and u.no_npk=a.kode_npk3
                                      left join approval v on v.no_transaksi=a.no_transaksi and v.no_npk=a.kode_npk4
                               
                                      where 1=1
                                      ".$where."  ORDER BY a.insert_date desc ");

        if ($query->num_rows() > 0) {
          return $query->result() ;
        }
        else{ 
          return false;
        }
  }

    public function model_laporan_advance($data) {
        $where = "";
        if (isset($data['site']) && $data['site']!= ""){
            $where .=" and a.kode_pt='".$data['site']."'";
        }
        if (isset($data['no_transaksi']) &&  $data['no_transaksi'] != ""){
            $where .= " and upper(a.no_transaksi) = '".trim($data['no_transaksi']) ."' ";
        }

        $query = $this->db->query("SELECT a.*,mb1.nama as nama1,mb2.nama as nama2,mb0.nama as nama_pemohon,s.id_approval as id_approval1,t.id_approval as id_approval2,
                                   to_char(s.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(t.tgl_approval,'DD/MM/YYYY') as tgl_approval2,
                                   m.nama_organisasi as jabatan1,n.nama_organisasi as jabatan2 
                                   FROM accounting.transaksi_advance a 
                                    left join payroll.master_biodata mb0 on a.npk_pemohon=mb0.no_npk
                                    left join payroll.master_biodata mb1 on a.npk_setuju1=mb1.no_npk
                                    left join payroll.master_biodata mb2 on a.id_posting=mb2.no_npk
                                    left join payroll.master_kelompok_organisasi m on mb1.bagian=m.kode_organisasi and m.kelompok_organisasi='6'
                                    left join payroll.master_kelompok_organisasi n on mb2.bagian=n.kode_organisasi and n.kelompok_organisasi='6'
                                    left join approval s on s.no_transaksi=a.no_transaksi and s.no_npk=a.npk_setuju1
                                    left join approval t on t.no_transaksi=a.no_transaksi and t.no_npk=a.id_posting
                                    WHERE 1=1 ".$where."");

        if ($query->num_rows() > 0) {
          return $query->result() ;
        }
        else{ 
          return false;
        }
    }

    public function model_laporan_dk_advance($data) {
        $where = "";
        if (isset($data['site']) && $data['site']!= ""){
            $where .=" and a.kode_pt='".$data['site']."'";
        }
        if (isset($data['no_transaksi']) &&  $data['no_transaksi'] != ""){
            $where .= " and upper(a.no_transaksi) = '".trim($data['no_transaksi']) ."' ";
        }

        $query = $this->db->query("SELECT a.*,b.total as total_advance,b.npk_pemohon,mb1.nama as nama1,mb2.nama as nama2,mb0.nama as nama_pemohon,s.id_approval as id_approval1,t.id_approval as id_approval2,
                                   to_char(s.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(t.tgl_approval,'DD/MM/YYYY') as tgl_approval2,
                                   m.nama_organisasi as jabatan1,n.nama_organisasi as jabatan2 
                                   FROM accounting.transaksi_deklarasi_advance a 
                                    left join accounting.transaksi_advance b ON a.kode_pt = b.kode_pt AND a.no_advance = b.no_transaksi
                                    left join payroll.master_biodata mb0 on b.npk_pemohon=mb0.no_npk
                                    left join payroll.master_biodata mb1 on a.npk_setuju1=mb1.no_npk
                                    left join payroll.master_biodata mb2 on a.id_posting=mb2.no_npk
                                    left join payroll.master_kelompok_organisasi m on mb1.bagian=m.kode_organisasi and m.kelompok_organisasi='6'
                                    left join payroll.master_kelompok_organisasi n on mb2.bagian=n.kode_organisasi and n.kelompok_organisasi='6'
                                    left join approval s on s.no_transaksi=a.no_transaksi and s.no_npk=a.npk_setuju1
                                    left join approval t on t.no_transaksi=a.no_transaksi and t.no_npk=a.id_posting
                                    WHERE 1=1 ".$where."");

        if ($query->num_rows() > 0) {
          return $query->result() ;
        }
        else{ 
          return false;
        }
    }
  public function model_laporan_pinjaman_solar($data){
  $where =" a.kode_pt='".$data['site']."' and notrx='".$data['noreg']."'";
  $query = $this->db->query("SELECT
                            a .*, to_char(a .tgl, 'DD-MM-YYYY') AS tgl_trx,                       
                            ay.nama_kontraktor,
                            ar.nama_barang,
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
                            m.id_approval as id_approval1,n.id_approval as id_approval2,o.id_approval as id_approval3,p.id_approval as id_approval4, 
                            q.id_approval as id_approval5,
                            to_char(m.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(n.tgl_approval,'DD/MM/YYYY') as tgl_approval2,to_char(o.tgl_approval,'DD/MM/YYYY') as tgl_approval3,
                            to_char(p.tgl_approval,'DD/MM/YYYY') as tgl_approval4,
                            to_char(q.tgl_approval,'DD/MM/YYYY') as tgl_approval5,
                            z.nama_pt
                          FROM
                            accounting.pinjaman_solar a
                          LEFT JOIN spk.master_kontraktor ay ON a.kd_kontraktor = ay.kode_kontraktor AND a.kode_pt = ay.kode_pt
                          LEFT JOIN inventory.master_barang ar ON a.barcode = ar.kode_barcode and a.kode_pt = ar.kode_pt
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

                          left join approval m on m.no_transaksi=a.notrx and m.no_npk=a.kode_npk1
                          left join approval n on n.no_transaksi=a.notrx and n.no_npk=a.kode_npk2
                          left join approval o on o.no_transaksi=a.notrx and o.no_npk=a.kode_npk3
                          left join approval p on p.no_transaksi=a.notrx and p.no_npk=a.kode_npk4 
                          left join approval q on q.no_transaksi=a.notrx and q.no_npk=a.kode_npk5
                          WHERE ".$where. " order by a.kode_pt");
  return $query->result();
  }
    public function model_laporan_realisasi_solar($data){
  $where =" a.kode_pt='".$data['site']."' and no_realisasi  ='".$data['noreg']."'";
  $query = $this->db->query("SELECT
                            a .*, to_char(a .tgl, 'DD-MM-YYYY') AS tgl_trx,                       
                            ay.nama_kontraktor,
                            ar.lokasi_pekerjaan,
                            b.nama as npk1,
                            h.nama_organisasi as jbt1,
                            c.nama as npk2,
                            i.nama_organisasi as jbt2,
                            d.nama as npk3,
                            j.nama_organisasi as jbt3,
                            m.id_approval as id_approval1,n.id_approval as id_approval2,o.id_approval as id_approval3,
                            to_char(m.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(n.tgl_approval,'DD/MM/YYYY') as tgl_approval2,to_char(o.tgl_approval,'DD/MM/YYYY') as tgl_approval3,
                            z.nama_pt
                          FROM
                            accounting.realisasi_solar a
                          LEFT JOIN spk.master_kontraktor ay ON a.kontraktor = ay.kode_kontraktor AND a.kode_pt = ay.kode_pt
                          LEFT JOIN spk.bapp_heading ar ON a.bapp = ar.no_bapp and a.kode_pt = ar.kode_pt
                          LEFT JOIN payroll.master_biodata b ON  a.kode_npk1 = b.no_npk
                          LEFT JOIN payroll.master_biodata c ON  a.kode_npk2 = c.no_npk
                          LEFT JOIN payroll.master_biodata d ON  a.kode_npk3 = d.no_npk
                          LEFT JOIN accounting.tperusahaan z on a.kode_pt = z.kode_pt                   
                          left join payroll.master_kelompok_organisasi h on b.bagian=h.kode_organisasi and h.kelompok_organisasi='6'
                          left join payroll.master_kelompok_organisasi i on c.bagian=i.kode_organisasi and i.kelompok_organisasi='6'
                          left join payroll.master_kelompok_organisasi j on d.bagian=j.kode_organisasi and j.kelompok_organisasi='6'

                          left join approval m on m.no_transaksi=a.no_realisasi and m.no_npk=a.kode_npk1
                          left join approval n on n.no_transaksi=a.no_realisasi and n.no_npk=a.kode_npk2
                          left join approval o on o.no_transaksi=a.no_realisasi and o.no_npk=a.kode_npk3
                          WHERE ".$where. " order by a.kode_pt");
  return $query->result();
  }
  public function model_report_solar_heading($data){
      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
          $where .=" and a.kode_pt ='".$data['kode_pt']."'";
        }
      if (isset($data['kontraktor']) && $data['noreg']!= ""){
          $where .=" and a.kd_kontraktor ='".$data['kontraktor']."'";
       }
    $query = $this->db->query("SELECT a.kode_pt,a.kd_kontraktor, b.nama_kontraktor FROM accounting.pinjaman_solar a
                      LEFT JOIN spk.master_kontraktor b on a.kd_kontraktor = b.kode_kontraktor
                      WHERE 1=1 ".$where." GROUP by a.kode_pt,a.kd_kontraktor,b.nama_kontraktor");
    return $query->result();
  }
  public function model_report_solar_detail($data){
     if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
          $where .=" and a.kode_pt ='".$data['kode_pt']."'";
          $where2 .=" and a.kode_pt ='".$data['kode_pt']."'";
        }
      if (isset($data['kontraktor']) && $data['noreg']!= ""){
          $where .=" AND a.kontraktor = '".$data['kontraktor']."'";
          $where2 ." AND b.kode_kontraktor = '".$data['kontraktor']."'";
       }
                              
    $query = $this->db->query("SELECT
                              A .kode_pt,
                              A .notrx AS no_trx,
                              A .kd_kontraktor AS kontraktor,
                              b.nama_kontraktor AS nm_kontraktor,
                              A .keterangan AS ket,
                              A .total AS realisasia,
                              '1' AS tipe,
                              to_char(A .tgl, 'DD-MM-YYYY') AS tgl
                            FROM
                              accounting.pinjaman_solar A
                            LEFT JOIN spk.master_kontraktor b ON A .kd_kontraktor = b.kode_kontraktor
                            WHERE 1=1
                            ".$where2."
                            UNION
                              SELECT
                                A .kode_pt,
                                A .bapp AS no_trx,
                                '' AS kontraktor,
                                '' AS nm_kontraktor,
                                A .keterangan AS ket,
                                A .pot_solar AS realisasi,
                                '2' AS tipe,
                                to_char(a.tgl,'DD-MM-YYYY') as tgl_realisasi
                              FROM
                            accounting.realisasi_solar a
                              LEFT JOIN accounting.pinjaman_solar b ON A .kontraktor = b.kd_kontraktor
                              WHERE 1=1 ".$where."
                              ORDER BY tipe asc
                              ");
    return $query->result();
  }
}

?>