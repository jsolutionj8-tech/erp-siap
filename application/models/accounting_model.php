<?php

Class Accounting_model extends CI_Model {
    // Fetch data according to per_page limit.dor
  /**
   * Daftar PT untuk popup: PT yang menjadi hak user beserta baris induknya (level 0, 1, 2).
   * Induk hanya judul kelompok (is_header = true), bukan PT yang boleh dipilih.
   */
  public function fetch_site_popup($data = "") {
    $site = $this->fetch_site_data($data);
    if ($site === false || (isset($data['site']) && $data['site'] != "")) {
      return $site;
    }
    $ada = array();
    $induk = array();
    foreach ($site as $row) {
      $kode = trim($row->kode_pt);
      $ada[$kode] = true;
      $induk[substr($kode,0,1).'0000'] = true;
      $induk[substr($kode,0,3).'00'] = true;
      $induk[substr($kode,0,4).'0'] = true;
    }
    $cari = array_map('strval', array_keys(array_diff_key($induk, $ada)));
    if (count($cari) == 0) {
      return $site;
    }
    $query = $this->db->query("SELECT a.kode_pt,a.nama_pt,
                              a.no_lokasi,a.area,a.option_level,a.status_aktif,null as multiplier,
                              a.npk_ktu,a.npk_gudang,a.pt,true as is_header
                              FROM accounting.tperusahaan a
                              WHERE a.option_level < 3
                              AND a.kode_pt in (".implode(',', array_fill(0, count($cari), '?')).")", $cari);
    $site = array_merge($site, $query->result());
    usort($site, function($a, $b){ return strcmp($a->kode_pt, $b->kode_pt); });
    return $site;
  }

  /** Kode PT yang menjadi hak user; null bila tidak dibatasi (admin tanpa PT terdaftar). */
  public function pt_hak() {
    $kode = array();
    foreach ((array) $this->session->userdata('session_hak_pt') as $pt) {
      $pt = trim(str_replace("'", '', $pt));
      if ($pt != '') $kode[] = $pt;
    }
    if ($this->session->userdata['session_hak']['is_admin'] != 't') {
      return $kode;
    }
    if (count($kode) == 0) return null;
    $aktif = $this->db->query("select 1 from accounting.tperusahaan where option_level = 3 and kode_pt in ("
      .implode(',', array_fill(0, count($kode), '?')).") limit 1", $kode);
    return $aktif->num_rows() > 0 ? $kode : null;
  }

  public function fetch_site_data($data = "") {
    $where = "";
    $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
    if (isset($data['site']) && $data['site'] != "") {
       if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .= " a.kode_pt = '".$data['site']."'";
    }
    if (isset($data['option']) != "") {
       if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .= " a.option_level = '".$data['option']."'";
    }

    
  
    if(isset($data['ispabrik']) && $data['ispabrik'] =="1"){
      if (strlen($where) == 0){
            $where .=' where ';
          }else{
            $where .=' and ';
          }
        $where .= "  a.is_pabrik ='t'";
      }else if ($this->session->userdata['session_hak']['is_admin'] == 't') {
        // Admin yang PT-nya dicentang di Setup User hanya melihat PT tersebut.
        // Admin tanpa PT yang masih terdaftar tetap melihat semua, supaya tidak terkunci.
        if (!isset($data['full']) && !isset($data['admin_full']) && $this->pt_hak() !== null) {
          $where .= (strlen($where) == 0 ? ' where ' : ' and ')." a.kode_pt in (".$arrayTxt.")";
        }
      }else{
       

      if(!isset($data['full']) ){
        if (strlen($where) == 0){
            $where .=' where ';
          }else{
            $where .=' and ';
          }
          $where .= " a.kode_pt in (".($arrayTxt != '' ? $arrayTxt : "''").")";
      }
    }  

    $query = $this->db->query("SELECT a.kode_pt,a.nama_pt,
                              a.no_lokasi,a.area,a.option_level,a.status_aktif,b.multiplier,
                              a.npk_ktu,a.npk_gudang,a.pt
                              FROM accounting.tperusahaan a
                              LEFT JOIN payroll.parameter b ON a.kode_pt = b.kode_pt
                              ".$where."
                              ORDER BY a.kode_pt");

    if ($query->num_rows() > 0) {
      return $query->result() ;
    }else{
      return false;
    }
  }

  
  public function model_get_by_pt($param) {
    $where = "";
    if ($param['site_id']!='') {
      $where = "AND t.kode_pt = '".$param['site_id']."'";
    }
    // else{
    //   $where = "AND t.status_aktif = '2'";
    // }
    

    $query = $this->db->query("SELECT t.kode_pt,
                              t.npk_gudang,
                              t.npk_ktu,
                              t.npk_request,
                              t.npk_mng,
                              t.npk_fc,
                              t.npk_gm,
                              t.npk_dir,
                              t.nilai,
                              mb1.nama as nama_gudang,
                              mb2.nama as nama_ktu,
                              mb3.nama as nama_request,
                              mb4.nama as nama_mng,
                              mb5.nama as nama_fc,
                              mb6.nama as nama_gm,
                              mb7.nama as nama_dir
                              FROM accounting.tperusahaan t
                              LEFT JOIN payroll.master_biodata mb1 ON t.npk_gudang = mb1.no_npk
                              LEFT JOIN payroll.master_biodata mb2 ON t.npk_ktu = mb2.no_npk
                              LEFT JOIN payroll.master_biodata mb3 ON t.npk_request = mb3.no_npk
                              LEFT JOIN payroll.master_biodata mb4 ON t.npk_mng = mb4.no_npk
                              LEFT JOIN payroll.master_biodata mb5 ON t.npk_fc = mb5.no_npk
                              LEFT JOIN payroll.master_biodata mb6 ON t.npk_gm = mb6.no_npk
                              LEFT JOIN payroll.master_biodata mb7 ON t.npk_dir = mb7.no_npk
                              WHERE 1=1
                              ".$where."
                              ORDER BY t.kode_pt");

    if ($query->num_rows() > 0) {
      return $query->result() ;
    }else{
      return false;
    }
  }

  public function getSiteFullName($site){
    $query = $this->db->query("select nama_pt,nilai from accounting.tperusahaan where kode_pt = '".$site."'");
    if ($query->num_rows() == 1) {
      foreach ($query->result() as $row){
        $return = array(
            'nama_pt'=> trim($row->nama_pt),
            'nilai'=> trim($row->nilai)
        );
      }
      return $return;
    } else {
      return false;
    }
  }

  public function modelSiteList(){
    $query = $this->db->query("SELECT a.kode_pt,a.no_lokasi,a.area,a.nama_pt,a.option_level,b.multiplier 
                              FROM accounting.tperusahaan a
                              LEFT JOIN payroll.parameter b ON a.kode_pt = b.kode_pt
                              ORDER BY a.kode_pt");

    $json = array();
    foreach ($query->result() as $row) {
        $json[] = array("kode_pt"=>$row->kode_pt,
                  "no_lokasi"=>$row->no_lokasi,
                  "area"=>$row->area,
                  "nama_pt"=>$row->nama_pt,
                  "option_level"=>$row->option_level,
                  "multiplier"=>$row->multiplier);
    }

    $dataSiteList = array('dataSiteList'=>$json);
    print json_encode($dataSiteList);
  }

  public function model_site_list_aktif(){
    $query = $this->db->query("SELECT a.kode_pt,a.no_lokasi,a.area,a.nama_pt,a.option_level
                              FROM accounting.tperusahaan a
                              WHERE STATUS_AKTIF='2'
                              ORDER BY a.kode_pt");

    $json = array();
    foreach ($query->result() as $row) {
        $json[] = array("kode_pt"=>$row->kode_pt,
                  "no_lokasi"=>$row->no_lokasi,
                  "area"=>$row->area,
                  "nama_pt"=>$row->nama_pt,
                  "option_level"=>$row->option_level);
    }

    $dataSiteList = array('dataSiteList'=>$json);
    print json_encode($dataSiteList);
  }

  public function get_auth_site($param){
    $query = $this->db->query("SELECT a.npk_pemohon as npk_request, 
                              a.npk_gudang, 
                              a.npk_ktu, 
                              a.npk_mng, 
                              a.npk_fc, 
                              a.npk_gm, 
                              a.npk_dir,
                              b.nama as nama_request,
                              c.nama as nama_ktu,
                              d.nama as nama_mng,
                              e.nama as nama_fc,
                              f.nama as nama_gm,
                              g.nama as nama_dir,
                              h.nama as nama_gudang
                              FROM accounting.setup_auth_site a
                              LEFT JOIN payroll.master_biodata b ON a.npk_pemohon = b.no_npk
                              LEFT JOIN payroll.master_biodata c ON a.npk_ktu = c.no_npk
                              LEFT JOIN payroll.master_biodata d ON a.npk_mng = d.no_npk
                              LEFT JOIN payroll.master_biodata e ON a.npk_fc = e.no_npk
                              LEFT JOIN payroll.master_biodata f ON a.npk_gm = f.no_npk
                              LEFT JOIN payroll.master_biodata g ON a.npk_dir = g.no_npk
                              LEFT JOIN payroll.master_biodata h ON a.npk_gudang = h.no_npk
                              WHERE a.kode_pt = '".$param['site']."' AND a.domisili = '".$param['domisili']."'
                              LIMIT 1");
    return $query->result();
  }

  public function model_insert_detail_auth($data){
    //insert detail & header
    $this->db->trans_start();
    $query1 = $this->db->query("DELETE FROM accounting.setup_auth_site 
                                WHERE kode_pt = ?
                                AND domisili = ?",
                                array($data['kode_pt'],
                                $data['domisili']));

    $query2 = $this->db->query("INSERT INTO accounting.setup_auth_site  
                                VALUES (?,?,?,?,?,?,?,?,?,?)",
                                array(
                                $data['kode_pt'],
                                $data['domisili'],
                                $data['kode_npk1'],
                                $data['kode_npk2'],
                                $data['kode_npk3'],
                                $data['kode_npk4'],
                                $data['kode_npk5'],
                                $data['kode_npk6'],
                                $data['kode_npk7'],
                                '2'));

    
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      $container = '';
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'update : auth  | '.
      'data : '.$container;
      $this->master->log($string);
      return true;
    } 
  }

  public function get_plafond_site($param){
    $query = $this->db->query("SELECT NILAI
                              FROM accounting.tperusahaan
                              WHERE kode_pt = '".$param['site']."'");
    return $query->result();
  }

  public function model_insert_detail_plafond($param){
    //insert detail & header
    $this->db->trans_start();
    $query = $this->db->query("SELECT count(kode_pt) as count
                              FROM accounting.tperusahaan
                              WHERE kode_pt = '".$param['site']."'");
    $rs = $query->result();
    $count = $rs[0]->count;

    if ($count > 0 ) {
      $query3 = $this->db->query("UPDATE accounting.tperusahaan
                                  SET  NILAI = '".$param['nilai']."'
                                  WHERE kode_pt = '".$param['site']."'");
    }else{
      //$this->db->trans_complete();
      return false;
    }
    
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      $container = '';
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'update : plafond  | '.
      'data : '.$container;
      $this->master->log($string);
      return true;
    } 
  }

  public function get_kode_perkiraan($data) {
    $where = "";
    if ($data['kode_pt']!='') {
      $where .= "AND kode_pt = '".$data['kode_pt']."'";
    }    
    if ($data['level']!='') {
      $where .= "AND level = '".$data['level']."'";
    }  

    if (isset($data['tipe']) && $data['tipe'] == 'transfer_dana') {
      $where .= "AND kode_perkiraan like '1101%'";
    }      


    $query = $this->db->query("select *, level as option_level from accounting.setup_kode_perkiraan where 1=1 ".$where." order by kode_perkiraan");

    if ($query->num_rows() > 0) {
      return $query->result() ;
    }
    else{
      return false;
    }
  }

    public function saldo_awal_proses($data,&$status){
      $this->db->trans_start();

      // perkiraan ke saldo awal
      $this->db->query("INSERT INTO accounting.SALDO_AWAL_KODE_PERKIRAAN 
                      ( KODE_PERKIRAAN, BULAN, TAHUN, LOKASI, KODE_PT, LEVEL, TGL_ENTRY,FLAG2,INSERT_DATE,ID_POSTING )
                        SELECT a.KODE_PERKIRAAN,'".$data['bulan']."' AS bulan,
                        '".$data['tahun']."' AS tahun, 
                        '101' AS lokasi,
                        '".$data['kode_pt']."' AS PT, 
                        a.LEVEL, now() AS TGL_ENTRY,'1',now(),''
                        from accounting.setup_kode_perkiraan a 
                                left join accounting.saldo_awal_kode_perkiraan b on 
                                (a.kode_pt=b.kode_pt and a.kode_perkiraan=b.kode_perkiraan 
                                and b.bulan='".$data['bulan']."' and b.tahun='".$data['tahun']."' and b.kode_pt='".$data['kode_pt']."')
                                where b.kode_perkiraan is null and  a.kode_pt ='".$data['kode_pt']."'
                        and a.level='5'
                        and (substr(a.kode_perkiraan,1,1) = '1' or substr(a.kode_perkiraan,1,1) = '2'
                        or substr(a.kode_perkiraan,1,1) = '3')");

      $sqlx = $this->db->query("select * from accounting.saldo_kode_perkiraan where 
                               kode_pt = '".$data['kode_pt']."' and tahun = '".$data['tahun']."' 
                               and  bulan = '".$data['bulan']."' ");
      if ($sqlx->num_rows() == 0) {     
          //perkiraan ke saldo
          $this->db->query("INSERT INTO accounting.SALDO_KODE_PERKIRAAN
                           ( KODE_PERKIRAAN, BULAN, TAHUN, LOKASI, LEVEL, KODE_PT,FLAG2,INSERT_DATE )
                            SELECT a.KODE_PERKIRAAN, b.BULAN, '".$data['tahun']."' AS tahun,
                            '101' AS lokasi, a.LEVEL,  ".$data['kode_pt']." AS KODE_PT,'1',now()
                            FROM accounting.SETUP_KODE_PERKIRAAN a, accounting.SETUP_BULAN b
                            where a.kode_pt ='".$data['kode_pt']."'");
       }

      $this->db->trans_complete();
      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
          $this->master->log('Proses saldo awal');
          return true;
      } 

    }

    public function list_saldo_awal($data) {
      $where = "";


      if (isset($data['kode_pt']) && $data['kode_pt'] != '') {
        $where .= "AND a.kode_pt = '".$data['kode_pt']."'";
      }   
      if (isset($data['bulan']) && $data['bulan'] !='') {
        $where .= " AND a.bulan = '".$data['bulan']."'";
      }   
      if (isset($data['tahun']) && $data['bulan'] !='') {
        $where .= " AND a.tahun = '".$data['tahun']."'";
      }   
      if (isset($data['perkiraan']) && $data['perkiraan'] !='') {
        $where .= " AND a.kode_perkiraan like '".$data['perkiraan']."%'";
      }      

      $query = $this->db->query("select a.*,to_char(a.tgl_posting,'DD-MM-YYYY') as tanggal_posting
                                 ,b.nama_perkiraan from accounting.saldo_awal_kode_perkiraan a 
                                 left join accounting.setup_kode_perkiraan b
                                 on a.kode_perkiraan = b.kode_perkiraan and a.kode_pt=b.kode_pt
                                 where 1=1 ".$where." order by a.kode_perkiraan");

      if ($query->num_rows() > 0) {
        return $query->result() ;
      }
      else{
        return false;
      }
    }

    public function insert_saldo_awal($data,$dataDetail){
      $this->db->trans_start();
        $sync= $data['sync'];
        if ($sync >= 0){
          $flag='2';
          $awal=$sync;
          $akhir=$sync;
        }else{
          $flag='2';
          $awal=0;
          $akhir=count($dataDetail['kode_account']) - 1;
        }
        for ($i = $awal ; $i <= $akhir ; $i++  ){
          if ($dataDetail['kode_account'][$i] !== ''){
              $kode_account = str_replace('-','',$dataDetail['kode_account'][$i]);
              $saldo_awal = $this->tool_model->getAmount($dataDetail['saldo_awal'][$i]);
              $saldo_akhir = $this->tool_model->getAmount($dataDetail['saldo_akhir'][$i]);
              $this->db->query("update accounting.saldo_awal_kode_perkiraan
                                set saldo_awal='".$saldo_awal."',
                                saldo_akhir='".$saldo_akhir."',
                                flag2=2
                                where kode_pt='".$data['kode_pt']."' and
                                tahun='".$data['tahun']."'  and
                                bulan='".$data['bulan']."' and
                                kode_perkiraan='".$kode_account."'
                              ");
          }
        }

    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('update saldo awal');
      return true;
    }
  }

  public function posting_saldo_awal($data,$dataDetail,&$status){
     $this->db->trans_start();
        $sync= $data['sync'];
        if ($sync >= 0){
          $flag='2';
          $awal=$sync;
          $akhir=$sync;
        }else{
          $flag='2';
          $awal=0;
          $akhir=count($dataDetail['kode_account']) - 1;
        }
        $aktv = 0;
        $psv= 0;
        $mdl= 0;
        for ($i = $awal ; $i <= $akhir ; $i++  ){
          if ($dataDetail['kode_account'][$i] !== ''){
              $kode_account = str_replace('-','',$dataDetail['kode_account'][$i]);
              $saldo_awal = $this->tool_model->getAmount($dataDetail['saldo_awal'][$i]);
              $jenis_acc = substr($kode_account,0,1);

              if ($jenis_acc == '1'){
                $aktv += $saldo_awal; 
              }else if ($jenis_acc == '2'){
                $psv += $saldo_awal;
              }else if ($jenis_acc == '3'){
                $mdl += $saldo_awal;
              }

              // //update level 5
              $this->db->query("update accounting.saldo_kode_perkiraan set saldo_awal='".$saldo_awal."',
                                saldo_akhir = saldo_awal + '".$saldo_awal."' + jumlah
                                where kode_pt='".$data['kode_pt']."' and
                                tahun='".$data['tahun']."'  and
                                bulan='".$data['bulan']."' and
                                kode_perkiraan='".$kode_account."'");

              //update level 4
              $level4 = substr($kode_account,0,6)."00";

              $this->db->query("update accounting.saldo_kode_perkiraan
                                set saldo_awal = saldo_awal + '".$saldo_awal."',
                                saldo_akhir = saldo_awal + '".$saldo_awal."' + jumlah
                                where kode_pt='".$data['kode_pt']."' and
                                tahun='".$data['tahun']."'  and
                                bulan='".$data['bulan']."' and
                                kode_perkiraan='".$level4."'");

              // //update level 3
              $level3 = substr($kode_account,0,4)."0000";
        
              $this->db->query("update accounting.saldo_kode_perkiraan
                          set saldo_awal = saldo_awal + '".$saldo_awal."',
                          saldo_akhir = saldo_awal + '".$saldo_awal."' + jumlah
                          where kode_pt='".$data['kode_pt']."' and
                          tahun='".$data['tahun']."'  and
                          bulan='".$data['bulan']."' and
                          kode_perkiraan='".$level3."'");

              // //update level 2
              $level2 = substr($kode_account,0,2)."000000";
          
               $this->db->query("update accounting.saldo_kode_perkiraan
                            set saldo_awal = saldo_awal + '".$saldo_awal."',
                            saldo_akhir = saldo_awal + '".$saldo_awal."' + jumlah
                            where kode_pt='".$data['kode_pt']."' and
                            tahun='".$data['tahun']."'  and
                            bulan='".$data['bulan']."' and
                            kode_perkiraan='".$level2."'");

              // //update level 1
              $level1 = substr($kode_account,0,1)."0000000";
              
              $this->db->query("update accounting.saldo_kode_perkiraan
                            set saldo_awal = saldo_awal + '".$saldo_awal."',
                            saldo_akhir = saldo_awal + '".$saldo_awal."' + jumlah,
                            insert_date=now()
                            where kode_pt='".$data['kode_pt']."' and
                            tahun='".$data['tahun']."'  and
                            bulan='".$data['bulan']."' and
                            kode_perkiraan='".$level1."'");
        

          }
        }

        //update id posting
        $this->db->query("update accounting.saldo_awal_kode_perkiraan
                          set id_posting='".$this->session->userdata['logged_in']['npk']."',
                          tgl_posting=now(),
                          flag='yes',
                          flag2='2',
                          insert_date=now()
                          where kode_pt='".$data['kode_pt']."' and
                          tahun='".$data['tahun']."' and
                          bulan='".$data['bulan']."'");

      $balance = $aktv - ($psv + $mdl);
  
      if ($balance != 0){
        $status = "not_balance";
        return false;
      }else{
        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
          return false;
        }else{
           $this->master->log('posting saldo awal');
          return true;
        }
      }
  }
   public function reverse_saldo_awal($data,&$status){
      $this->db->trans_start();

      $query = $this->db->query("SELECT Sum(a.JUMLAH) AS TOTAL
                                 FROM accounting.SALDO_KODE_PERKIRAAN a
                                 GROUP BY a.BULAN, a.TAHUN, a.KODE_PT, a.LOKASI
                                 HAVING (((a.BULAN)='".$data['bulan']."') AND 
                                 ((a.TAHUN)='".$data['tahun']."') AND 
                                 ((a.KODE_PT)='".$data['kode_pt']."') AND 
                                 ((a.LOKASI)='101'))");

      $row = $query->result();
      $total = $row[0]->total;

      if ($total > 0 ){
          $status='is_trans';
          return false;
      }else{         
        
        //update id posting
        $this->db->query("update accounting.saldo_awal_kode_perkiraan
                          set id_posting='',
                          tgl_posting=null,
                          flag='false',
                          insert_date=now()
                          where kode_pt='".$data['kode_pt']."' and
                          tahun='".$data['tahun']."' and
                          bulan='".$data['bulan']."'");
        //update saldo awal akhir
        $this->db->query("update accounting.saldo_kode_perkiraan
                          set saldo_awal=0,
                          saldo_akhir=0,
                          insert_date=now()
                          where kode_pt='".$data['kode_pt']."' and
                          tahun='".$data['tahun']."' and
                          bulan='".$data['bulan']."'");

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
          return false;
        }else{
           $this->master->log('reverse saldo awal');
          return true;
        }
      }
    }

    public function get_jenis_jurnal($data) {
      $where = "";
      if (isset($data['kode_pt']) && $data['kode_pt'] != '') {
        $where = "AND a.kode_pt = '".$data['kode_pt']."'";
      }

      $query = $this->db->query("SELECT a.KODE_TRANSAKSI, a.KETERANGAN, a.JENIS
               FROM accounting.setup_transaksi a
               WHERE (((a.KODE_TRANSAKSI)<>'TB' And (a.KODE_TRANSAKSI)<>'TT') AND 
                ((a.KODE_PT)='".$data['kode_pt']."')) ".$where." 
               ORDER BY a.KODE_TRANSAKSI");
      if ($query->num_rows() > 0) {
        return $query->result() ;
      }
      else{
        return false;
      }
    }

    public function list_jurnal_otomatis($data) {
      $where = "";
      if (isset($data['kode_pt']) && $data['kode_pt'] != '') {
        $where .= "AND a.kode_pt = '".$data['kode_pt']."'";
      }
      if (isset($data['kode_transaksi']) && $data['kode_transaksi'] != '') {
        $where .= "AND a.kode_transaksi = '".$data['kode_transaksi']."'";
      }
      if (isset($data['kel']) && $data['kel'] != '') {
        $where .= "AND a.kel = '".$data['kel']."'";
      }

      $query = $this->db->query("SELECT a.flag,a.kode_perkiraan,b.nama_perkiraan,a.sts,a.lokasi,
                                 a.kode_activity,a.kel,a.jurnal from
                                 accounting.setup_otomatis_jurnal a 
                                 left join accounting.setup_kode_perkiraan b
                                 on a.kode_pt=b.kode_pt and a.kode_perkiraan=b.kode_perkiraan where 1=1 ".$where." order by a.sts");

        return $query->result() ;
   
    }

    public function get_kode_aktivitas($data) {
      $where = "";
      if (isset($data['kode_pt']) && $data['kode_pt'] != '') {
        $where .= " AND a.kode_pt = '".$data['kode_pt']."'";
      }    
      if (isset($data['level']) && $data['level'] != '') {
        $where .= " AND a.level = '".$data['level']."'";
      }   
      if (isset($data['kode_perkiraan']) && $data['kode_perkiraan'] != '') {
        $where .= " AND a.kode_perkiraan = '".$data['kode_perkiraan']."'";
      }    

      if (isset($data['dept']) && $data['dept'] != '') {
        $where .= " AND a.dept = '".$data['dept']."'";
      }

      if (isset($data['kode_departemen']) && $data['kode_departemen'] != '') {
        $where .= " AND dept = '".$data['dept']."'";
      }      
  
      $query = $this->db->query("SELECT a.*, coalesce(b.nilai_hk,0) as nilai_hk,a.level as option_level,c.nama_activity as nama_akumulasi
                                FROM accounting.setup_kode_activity a
                                LEFT JOIN payroll.master_kelompok_pekerjaan b ON a.kode_pt = b.kode_pt AND a.kode_activity = b.kode_activity
                                left join accounting.setup_kode_activity c on a.kode_pt=c.kode_pt and a.kode_akumulasi=c.kode_activity
                                WHERE 1=1 ".$where.' order by a.kode_activity');

      return $query->result() ;
    }

     public function insert_jurnal_otomatis($data,$dataDetail){

      $this->db->trans_start();

      $sync= $data['sync'];
      if ($sync >= 0){
        $awal=$sync;
        $akhir=$sync;
      }else{
        $awal=0;
        $akhir=count($dataDetail['kode_account']) - 1;
      }

      for ($i = $awal ; $i <= $akhir ; $i++  ){

        $a = $dataDetail['kode_account'][$i];
        $kode_account = str_replace('-','',$a);
        $kode_activity = str_replace('-','',$dataDetail['kode_aktivitas'][$i]);
        $lastKode_account = str_replace('-','',$dataDetail['last_kode_account'][$i]);
        if ($kode_account != ''){
         
              
         
          $this->db->query("delete from accounting.setup_otomatis_jurnal where kode_pt='".$data['kode_pt']."'
                          and kode_transaksi='".$data['jenis']."' 
                          and kode_perkiraan='".$lastKode_account."'" );
          $this->db->query("insert into accounting.setup_otomatis_jurnal
                          (kode_transaksi,kode_perkiraan,kode_activity,kode_pt,lokasi,sts,kel,jurnal,flag,insert_date)
                          values
                          ('".$data['jenis']."','".$kode_account."',
                            '".$kode_activity."','".$data['kode_pt']."','101'
                            ,'".$dataDetail['status'][$i]."','". $dataDetail['kel'][$i]."'
                            ,'".$dataDetail['jurnal'][$i]."','2',now())");
        }

      }
     
      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
         $this->master->log('Tambah setup otomatis jurnal');
        return true;
      }
   }

    public function update_jurnal_otomatis_flag($data){
    $this->db->trans_start();
    $this->db->query("update accounting.setup_otomatis_jurnal set flag='1' 
                      where kode_pt='".$data['kode_pt']."' and 
                      kode_transaksi='".$data['jenis']."' and 
                      kode_perkiraan='".$data['kode_perkiraan']."'");
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('batal Simpan SPB');
      return true;
    }
  }

  public function jurnal_otomatis_detail_delete($data){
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
    if(isset($data['kode_perkiraan']) && $data['kode_perkiraan'] !=''){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="kode_perkiraan='".$data['kode_perkiraan']."'";
    }
    if(isset($data['kode_transaksi']) && $data['kode_transaksi'] !=''){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="kode_transaksi='".$data['kode_transaksi']."'";
    }

    $this->db->query("delete from accounting.setup_otomatis_jurnal ".$where);
  
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {

      return false;
    }else{
      return true;
       $this->master->log('delete detail otomatis jurnal');
      
    }
  }

   public function tambah_ke_semua_pt_jo($data,$dataDetail){

      $this->db->trans_start();
      $jenis_tutup = array();
      $kode_perkiraan = array();
      $akhir=count($dataDetail['kode_account']) - 1;
      $sql = $this->db->query("select jenis_tutup,kode_perkiraan from accounting.setup_kode_laba_rugi where 
                                (jenis_tutup='TT' or jenis_tutup='TB') and kode_pt='".$data['kode_pt']."'");
      foreach ($sql->result() as $line) {
        $jenis_tutup[] = $line->jenis_tutup;
        $kode_perkiraan[] = $line->kode_perkiraan;
      }

      $query = $this->db->query("select kode_pt from accounting.tperusahaan where option_level='3' ");
      foreach ($query->result() as $row) {

        for ($i = 0 ; $i <= $akhir ; $i++  ){
      
          $kode_account = str_replace('-','',$dataDetail['kode_account'][$i]);
          $kode_activity = str_replace('-','',$dataDetail['kode_aktivitas'][$i]);
          $this->db->query("delete from accounting.setup_otomatis_jurnal 
                            where kode_pt='".$row->kode_pt."' 
                            and kode_transaksi='".$data['jenis']."'
                            and kode_perkiraan='".$kode_account."'");    
        
          $this->db->query("insert into accounting.setup_otomatis_jurnal
                          (kode_transaksi,kode_perkiraan,kode_activity,kode_pt,lokasi,sts,kel,jurnal,flag,insert_date)
                          values
                          ('".$data['jenis']."','".$kode_account."',
                            '".$kode_activity."','".$row->kode_pt."','101'
                            ,'".$dataDetail['status'][$i]."','". $dataDetail['kel'][$i]."'
                            ,'".$dataDetail['jurnal'][$i]."','2',now())");

          $qry = $this->db->query("select * from accounting.setup_kode_laba_rugi where
                                   kode_pt='".$row->kode_pt."'");

          if ($qry->num_rows() == 0){
            // /echo $jenis_tutup[0]."<br>".$jenis_tutup[1];
            $this->db->query("insert into accounting.setup_kode_laba_rugi
                            (kode_pt,jenis_tutup,kode_perkiraan,insert_date)
                            values
                            ('".$row->kode_pt."','".$jenis_tutup[0]."','".$kode_perkiraan[0]."'
                             ,now())");
            $this->db->query("insert into accounting.setup_kode_laba_rugi
                            (kode_pt,jenis_tutup,kode_perkiraan,insert_date)
                            values
                            ('".$row->kode_pt."','".$jenis_tutup[1]."','".$kode_perkiraan[1]."'
                             ,now())");
          }
       }
     }


      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
         $this->master->log('Tambah setup otomatis jurnal');
        return true;
      }
   }

     public function list_setup_jurnal($data) {
      $where = "";
      if (isset($data['kode_pt']) && $data['kode_pt'] != '') {
        $where .= "AND kode_pt = '".$data['kode_pt']."'";
      }   
   

      $query = $this->db->query("select kode_pt,kode_transaksi,keterangan,flag from
                                 accounting.setup_transaksi
                                 where 1=1 ".$where);

      if ($query->num_rows() > 0) {
        return $query->result() ;
      }
      else{
        return false;
      }
    }

    public function insert_setup_jurnal($data,$dataDetail){

      $this->db->trans_start();

      $sync= $data['sync'];
      if ($sync >= 0){
        $awal=$sync;
        $akhir=$sync;
      }else{
        $awal=0;
        $akhir=count($dataDetail['kode']) - 1;
      }

      for ($i = $awal ; $i <= $akhir ; $i++  ){
         if ($dataDetail['kode'][$i] != ''){             
         
          $this->db->query("delete from accounting.setup_transaksi where kode_pt='".$data['kode_pt']."'
                          and kode_transaksi ='".$dataDetail['last_kode'][$i]."'" );
          $this->db->query("insert into accounting.setup_transaksi
                          (kode_transaksi,kode_pt,keterangan,jenis,flag,insert_date)
                          values
                          ('".$dataDetail['kode'][$i]."','". $data['kode_pt']."'
                            ,'".$dataDetail['nama'][$i]."','-','2',now())");
        }
      }
     
      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
         $this->master->log('Tambah setup jurnal');
        return true;
      }
   }

   public function update_jurnal_setup_jurnal($data){
    $this->db->trans_start();
    $this->db->query("update accounting.setup_transaksi set flag='1' 
                      where kode_pt='".$data['kode_pt']."' and 
                      kode_transaksi='".$data['kode_transaksi']."'");
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('batal Simpan SPB');
      return true;
    }
  }

  public function setup_jurnal_delete($data){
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
    if(isset($data['kode_transaksi']) && $data['kode_transaksi'] !=''){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="kode_transaksi='".$data['kode_transaksi']."'";
    }

    $this->db->query("delete from accounting.setup_transaksi ".$where);
  
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {

      return false;
    }else{
      return true;
       $this->master->log('delete detail setup transaksi');
      
    }
  }

   public function list_permohonan_pengeluaran($data,$limit ='', $offset ='',$filter = 'and') {

        $where = "";
        $limitOffset = "";
        
        if(isset($data['search']) && $data['search'] != ''){
            $where .= " and (upper(b.nama_pt) like '%".$data['search'] ."%'";
            $where .= " or upper(a.no_transaksi) like'%".$data['search'] ."%')";  
        }

        if (isset($data['kode_pt']) && $data['kode_pt'] != ""){
              $where .= " and upper(a.kode_pt) = '".$data['kode_pt'] ."' "; 
        }

        if (isset($data['nama_pt']) &&  $data['nama_pt'] != ""){
            $where .= " and upper(b.nama_pt) = '".$data['nama_pt'] ."' ";
        }

        if (isset($data['no_transaksi']) &&  $data['no_transaksi'] != ""){
            $where .= " and upper(a.no_transaksi) = '".$data['no_transaksi'] ."' ";            
        }

        if ($filter == 'or' ){
          if($this->session->userdata('is_admin') =='t'){
            $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
            $where .= " and a.kode_pt in (".$arrayTxt.")";
          }else{
            $where .=" and a.id_posting = '".$this->session->userdata['logged_in']['npk']."'";
          }
        }

        if ($filter == 'or' ){
          $where .= " and tgl_posting is null" ;
        }
        
        if (($limit !='') || ($offset != '')){
          $limitOffset .="limit ".$limit." offset ".$offset;
        }


        $query = $this->db->query("select a.kode_pt,a.no_transaksi,
                a.no_referensi,to_char(tgl_transaksi,'DD/MM/YYYY') as tgl_transaksi,
                a.dept,a.status_transaksi,a.kode_modul,a.kepada,a.keterangan,
                a.total,a.tunai,a.cheq,b.nama_pt,d.nama_modul,c.nama_dept,a.flag as flagheading,
                a.status,
                (CASE 
                      WHEN a.status_transaksi = '1' THEN 'Penerimaan'  
                      ELSE 'Pengeluaran' 
                    END) AS sts_transaksi,
                (CASE 
                      WHEN a.bayar_terima = 'TRUE' THEN 'SDH'  
                      ELSE 'BLM' 
                    END) AS sts_bayar,a.persen_retensi,a.lama_retensi,a.kode_npk1,a.kode_npk2,a.kode_npk3,mb1.nama as nama_1,mb2.nama as nama_2,mb3.nama as nama_3,mb4.nama as nama_4,a.id_posting as kode_npk4,a.kode_suplier
                from accounting.transaksi_voucher_heading a
                left join accounting.tperusahaan b on a.kode_pt=b.kode_pt
                left join accounting.master_department c on c.dept = a.dept
                left join accounting.master_modul d on d.kode_modul = a.kode_modul
                left join payroll.master_biodata mb1 on a.kode_npk1=mb1.no_npk
                left join payroll.master_biodata mb2 on a.kode_npk2=mb2.no_npk
                left join payroll.master_biodata mb3 on a.kode_npk3=mb3.no_npk
                left join payroll.master_biodata mb4 on a.kode_npk4=mb4.no_npk
                where 1=1 and a.status_trx ='1'
                ".$where."  ORDER BY a.insert_date desc ".$limitOffset);

        if ($query->num_rows() > 0) {
          return $query->result() ;
        }
        else{ 
          return false;
        }
    } 

     public function get_dept(){
      $query = $this->db->query("SELECT * FROM setup_lokasi");
      return $query->result();
    }

    public function get_modul($param){
      $where = '';
      if ($param['is_jm'] != '') {
        $where .= " AND is_jm = '".$param['is_jm']."'";
      }
      $query = $this->db->query("SELECT * FROM accounting.master_modul WHERE 1=1 ".$where." order by kode_modul");
      return $query->result();
    }

  //pragma mark setup kode perkiraan
  public function model_last_pp($site_id,$bulan,$tahun){
      $this->db->trans_start();

      $query = $this->db->query("SELECT (CASE WHEN (trim(substring(no_transaksi from 18 for 4)) IS NULL OR trim(substring(no_transaksi from 18 for 4)) = ' ') 
                              THEN '0' ELSE trim(substring(no_transaksi from 18 for 4)) END) AS no_akhir
                              FROM accounting.transaksi_voucher_heading
                              WHERE trim(substring(no_transaksi from 12 for 5)) = '".$site_id."'
                              AND trim(substring(no_transaksi from 9 for 2)) = 'VC'
                              AND CAST(coalesce(
                                (CASE WHEN (trim(substring(no_transaksi from 0 for 5)) IS NULL OR trim(substring(no_transaksi from 0 for 5)) = '') 
                                THEN '0' ELSE trim(substring(no_transaksi from 0 for 5)) 
                                END) ,'0') as integer) = '".$tahun."'
                              AND CAST(coalesce(
                                (CASE WHEN (trim(substring(no_transaksi from 6 for 2)) IS NULL OR trim(substring(no_transaksi from 6 for 2)) = '') 
                                THEN '0' ELSE trim(substring(no_transaksi from 6 for 2)) 
                                END) ,'0') as integer) = '".$bulan."'
                              AND id_posting = '".$this->session->userdata['logged_in']['npk']."'
                              GROUP by no_akhir ORDER BY no_akhir desc LIMIT 1");
      $this->db->trans_complete();

      $json = array();
      foreach ($query->result() as $row) {
          $json[] = array("no_akhir"=>$row->no_akhir);
      }

      $data = array('data'=>$json);
      print json_encode($data);
  }

  public function model_unit_usaha($site){
    $query = $this->db->query("SELECT * FROM accounting.setup_unit_usaha LIMIT 1");
    return $query->result() ;
  } 

  public function model_list_accounting_pt(){
    $query = $this->db->query("SELECT * FROM accounting.tperusahaan 
                              WHERE (substring(kode_pt from length(kode_pt) for 1)) != '0'
                              ORDER BY kode_pt");
    return $query->result() ;
  }

  public function model_list_accounting_pt_name($param){
    $query = $this->db->query("SELECT nama_pt from accounting.tperusahaan
                              WHERE kode_pt = (substring(? from 0 for 4)||'00')",array($param['site_id']));
    return $query->result() ;
  }

  public function model_list_kode_perkiraan($param){
    $where = '';
    if ($param['k_pt'] != '') {
      $where .= " AND kode_pt = '".$param['k_pt']."'";
    }

    if (isset($param['grup']) && $param['grup']!= '') {
      $where .= " AND grup = '".$param['grup']."'";
    }

    if ($param['k_perk'] != '') {
      $where .= " AND kode_perkiraan like '".$param['k_perk']."%'";
    }

    
    $query = $this->db->query("SELECT kode_perkiraan,nama_perkiraan,level,status,grup 
                              FROM accounting.setup_kode_perkiraan 
                              WHERE 1=1 " .$where. "group by kode_perkiraan,nama_perkiraan,level,status,grup order by kode_perkiraan");
    return $query->result() ;
  }

  public function model_status_perkiraan($param){
    $where = '';
    $k_perk = substr($param['k_perk'],0,1);
    $k_perk = $k_perk.'0000000';    

    $query = $this->db->query("SELECT status
                              FROM accounting.setup_kode_perkiraan 
                              WHERE kode_pt = '".$param['k_pt']."'
                              AND grup = '".$param['grup']."'
                              AND kode_perkiraan = '".$k_perk."'
                              LIMIT 1");
    return $query->result() ;
  }

  public function model_kdperk_detail($param){
    $where = '';
    if ($param['k_pt'] != '') {
      $where .= " AND kode_pt = '".$param['k_pt']."'";
    }

    if ($param['k_perk'] != '') {
      $where .= " AND kode_perkiraan like '".$param['k_perk']."%'";
    }

    if ($param['level'] != '') {
      $where .= " AND level <= '".$param['level']."'";
    }else{
      $where .= " AND level <= '5'";
    }

    if ($param['grup'] != '') {
      $where .= " AND grup = '".$param['grup']."'";
    }
    
    $query = $this->db->query("SELECT kode_pt,
                              lokasi, 
                              kode_perkiraan, 
                              nama_perkiraan, 
                              kode_akumulasi, 
                              level, 
                              status, 
                              grup, 
                              status_aktivity,
                              flag
                              FROM accounting.setup_kode_perkiraan 
                              WHERE 1=1 ".$where. " ORDER BY kode_perkiraan");
    return $query->result() ;
  }

  public function model_copy_detail_perk($param){
    $this->db->trans_start();
    $where = '';
    if ($param['pt_tujuan'] != '') {
      $query1 = $this->db->query("INSERT INTO accounting.setup_kode_perkiraan
                                  SELECT '".$param['pt_tujuan']."',lokasi,kode_perkiraan,nama_perkiraan,kode_akumulasi,level,status,grup,status_aktivity,flag,'now()',kategori,sub_kategori 
                                  FROM accounting.setup_kode_perkiraan
                                  WHERE kode_pt = '".$param['pt_utama']."'
                                  AND kode_perkiraan NOT IN 
                                  (SELECT kode_perkiraan 
                                    FROM accounting.setup_kode_perkiraan
                                    WHERE kode_pt = '".$param['pt_tujuan']."')");

      //input saldo

          $bulan = array('01','02','03','04','05','06','07','08','09','10','11','12');
          $param['kode_pt'] = $param['pt_tujuan'];
          $d_tahun = $this->list_periode_akuntantsi($param);
          $tahun = '';
          foreach ($d_tahun as $tahun_d){
            $tahun = $tahun_d->tahun;
          }

          for ($y = 2015; $y <= $tahun ; $y++ ) {
            for ($z = 0; $z < count($bulan) ; $z++ ) {
              $query1 = $this->db->query("INSERT INTO accounting.saldo_kode_perkiraan
                                    SELECT '".$bulan[$z]."' as bulan ,'".$y."' as tahun,kode_perkiraan,'".$param['pt_tujuan']."' as kode_pt,lokasi,level,saldo_awal,jumlah,saldo_akhir,bsaldo_awal,bjumlah,bsaldo_akhir,flag_budget,insert_date,flag2,flag3,bkoreksi 
                                    FROM accounting.saldo_kode_perkiraan
                                    WHERE kode_pt = '".$param['pt_utama']."' and bulan='".$bulan[$z]."' and tahun='".$y."'
                                    AND kode_perkiraan NOT IN 
                                    (SELECT kode_perkiraan 
                                      FROM accounting.saldo_kode_perkiraan
                                      WHERE kode_pt = '".$param['pt_tujuan']."' and bulan='".$bulan[$z]."' and tahun='".$y."')
                                    group by bulan,tahun,kode_perkiraan,kode_pt,lokasi,level,saldo_awal,jumlah,saldo_akhir,bsaldo_awal,bjumlah,bsaldo_akhir,flag_budget,insert_date,flag2,flag3,bkoreksi");

            }
          }
      

    }else{
      $query1 = $this->db->query("SELECT kode_pt 
                                  FROM ACCOUNTING.TPERUSAHAAN
                                  WHERE KODE_PT <> '".$param['pt_utama']."' AND GRUP_DETAIL = 'D' ORDER BY KODE_PT");
      foreach ($query1->result() as $row) {
        $query2 = $this->db->query("INSERT INTO accounting.setup_kode_perkiraan
                                  SELECT '".$row->kode_pt."',lokasi,kode_perkiraan,nama_perkiraan,kode_akumulasi,level,status,grup,status_aktivity,flag,'now()',kategori,sub_kategori  
                                  FROM accounting.setup_kode_perkiraan
                                  WHERE kode_pt = '".$param['pt_utama']."'
                                  AND kode_perkiraan NOT IN 
                                  (SELECT kode_perkiraan 
                                    FROM accounting.setup_kode_perkiraan
                                    WHERE kode_pt = '".$row->kode_pt."')");

        //input saldo
        $sql = $this->db->query("select a.kode_perkiraan,a.kode_pt,lokasi,a.level from accounting.setup_kode_perkiraan a
                                  left join accounting.tperusahaan b on a.kode_pt=b.kode_pt
                                  where a.kode_pt='".$row->kode_pt."' and a.KODE_PT <> '".$param['pt_utama']."' AND b.GRUP_DETAIL = 'D'");
        foreach($sql->result() as $row2){
          $bulan = array('01','02','03','04','05','06','07','08','09','10','11','12');
          $param['kode_pt'] = $row2->kode_pt;

          $d_tahun = $this->list_periode_akuntantsi($param);
          $tahun = '';
          if (count($d_tahun) > 1){
            foreach ($d_tahun as $tahun_d){
              $tahun = $tahun_d->tahun;
            }

            for ($y = 2015; $y <= $tahun ; $y++ ) {
              for ($z = 0; $z < count($bulan) ; $z++ ) {
                 $bulan = array('01','02','03','04','05','06','07','08','09','10','11','12');
                  $param['kode_pt'] = $param['pt_tujuan'];
                  
                  for ($z = 0; $z < count($bulan) ; $z++ ) {
                  $query1 = $this->db->query("INSERT INTO accounting.saldo_kode_perkiraan
                                        SELECT '".$bulan[$z]."' as bulan ,'".$y."' as tahun,kode_perkiraan,'".$row2->kode_pt."' as kode_pt,lokasi,level,'0','0','0','0','0','0',flag_budget,insert_date,flag2,flag3,'0'
                                        FROM accounting.saldo_kode_perkiraan
                                        WHERE kode_pt = '".$param['pt_utama']."' and bulan='".$bulan[$z]."' and tahun='".$y."'
                                        AND kode_perkiraan NOT IN 
                                        (SELECT kode_perkiraan 
                                          FROM accounting.saldo_kode_perkiraan
                                          WHERE kode_pt = '".$row2->kode_pt."' and bulan='".$bulan[$z]."' and tahun='".$y."')
                                        group by bulan,tahun,kode_perkiraan,kode_pt,lokasi,level,saldo_awal,jumlah,saldo_akhir,bsaldo_awal,bjumlah,bsaldo_akhir,flag_budget,insert_date,flag2,flag3,bkoreksi");

                }
              }
            }
          }
        }
      }
    }



    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      $container = '';
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : copy kode aktivitas dari  | '.
      'data : '.$container;
      $this->master->log($string);
      return true;
    } 
  }

  public function model_proses_detail_perkiraan($param){
    $this->db->trans_start();
    for($i = 0; $i<count($param['kode']) ; $i++){
      $query1 = $this->db->query("DELETE FROM accounting.setup_kode_perkiraan 
                                  WHERE kode_pt = ? 
                                  AND lokasi = ?
                                  AND kode_perkiraan = ?
                                  AND grup = ?",
                                  array($param['site'],
                                  $param['lokasi'],
                                  str_replace("-","",$param['kode'][$i]),
                                  $param['grup']));
      
      $query2 = $this->db->query("INSERT INTO accounting.setup_kode_perkiraan
                                  VALUES (?,?,?,?,?,?,?,?,?,'2')",
                                  array($param['site'],
                                  $param['lokasi'],
                                  str_replace("-","",$param['kode'][$i]),
                                  $param['name'][$i],
                                  str_replace("-","",$param['akumulasi'][$i]),
                                  $param['level'][$i],
                                  strtoupper($param['status'][$i]),
                                  $param['grup'],
                                  $param['sts_akt'][$i]));

      $bulan = array('01','02','03','04','05','06','07','08','09','10','11','12');
      $param['kode_pt'] = $param['site'];
      $d_tahun = $this->list_periode_akuntantsi($param);
      $tahun = '';
      foreach ($d_tahun as $tahun_d){
        $tahun = $tahun_d->tahun;
      }


      //paste dari awal tahun
      for ($y = 2015; $y <= $tahun ; $y++ ) {
        for ($z = 0; $z < count($bulan) ; $z++ ) {
          $query3 = $this->db->query("SELECT count(*) as count 
                                      FROM accounting.saldo_kode_perkiraan
                                      WHERE kode_pt = ?
                                      AND kode_perkiraan = ?
                                      AND bulan = ?
                                      AND tahun = ?",
                                      array($param['site'],
                                      str_replace("-","",$param['kode'][$i]),
                                      $bulan[$z],
                                      $i));

          if ($query3->row('count') == '0') {
            $query4 = $this->db->query("INSERT INTO accounting.saldo_kode_perkiraan
                                      VALUES (?,?,?,?,?,?,'0','0','0','0','0','0','FALSE')",
                                      array($bulan[$z],
                                      $y,
                                      str_replace("-","",$param['kode'][$i]),
                                      $param['site'],
                                      $param['lokasi'],
                                      $param['level'][$y]));
          }
        }
      }

      $container = str_replace("-","",$param['kode'][$i]);
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : setup kode perkiraan | '.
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

  public function model_insert_detail_perkiraan($param,&$status){
    $container = "";
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode']) ; $i++){
      $todelete = "";
      if ($param['kode'][$i] != $param['last_data'][$i]) {
        $query10 = $this->db->query("SELECT count(kode_perkiraan) as count 
                            FROM accounting.transaksi_voucher_heading
                            WHERE kode_pt = ?
                            AND kode_perkiraan = ?",
                            array($param['site'],
                            str_replace("-","",$param['kode'][$i])));

        $query11 = $this->db->query("SELECT count(kode_perkiraan) as count 
                            FROM accounting.transaksi_pp_heading
                            WHERE kode_pt = ?
                            AND kode_perkiraan = ?",
                            array($param['site'],
                            str_replace("-","",$param['kode'][$i])));

        $query12 = $this->db->query("SELECT count(kode_perkiraan) as count 
                            FROM accounting.jurnal_memorial_detail
                            WHERE kode_pt = ?
                            AND kode_perkiraan = ?",
                            array($param['site'],
                            str_replace("-","",$param['kode'][$i])));

        $query13 = $this->db->query("SELECT count(kode_perkiraan) as count 
                            FROM accounting.setup_otomatis_jurnal
                            WHERE kode_pt = ?
                            AND kode_perkiraan = ?",
                            array($param['site'],
                            str_replace("-","",$param['kode'][$i])));
        
        // if ($query10->row('count') != 0 || $query11->row('count') != 0 || $query12->row('count') != 0 || $query13->row('count') != 0) {
        //   $table = "";
        //   if ($query10->row('count') != 0) {
        //     $table .= " TRANSAKSI PP";
        //   }

        //   if ($query11->row('count') != 0) {
        //     $table .= " /TRANSAKSI BPU";
        //   }

        //   if ($query12->row('count') != 0) {
        //     $table .= " /JURNAL MEMORIAL";
        //   }

        //   if ($query13->row('count') != 0) {
        //     $table .= " /SETUP OTOMATIS JURNAL";
        //   }

        //   $status= $param['kode'][$i]." trans-used di ".$table;
        //   return false;
        // }else{
        //   $todelete = str_replace("-","",$param['last_data'][$i]);
        // }

        $todelete = $param['last_data'][$i];
      }else{
        $todelete = $param['kode'][$i];
      }

      $query1 = $this->db->query("DELETE FROM accounting.setup_kode_perkiraan 
                                  WHERE kode_pt = ? 
                                  AND lokasi = ?
                                  AND kode_perkiraan = ?
                                  AND grup = ?",
                                  array($param['site'],
                                  $param['lokasi'],
                                  $todelete,
                                  $param['grup']));
      
      $query2 = $this->db->query("INSERT INTO accounting.setup_kode_perkiraan
                                  VALUES (?,?,?,?,?,?,?,?,?,'2')",
                                  array($param['site'],
                                  $param['lokasi'],
                                  str_replace("-","",$param['kode'][$i]),
                                  $param['name'][$i],
                                  str_replace("-","",$param['akumulasi'][$i]),
                                  $param['level'][$i],
                                  strtoupper($param['status'][$i]),
                                  $param['grup'],
                                  $param['sts_akt'][$i]));

      $bulan = array('01','02','03','04','05','06','07','08','09','10','11','12');
      $param['kode_pt'] = $param['site'];
      $d_tahun = $this->list_periode_akuntantsi($param);
      $tahun = '';
      foreach ($d_tahun as $tahun_d){
        $tahun = $tahun_d->tahun;
      }
      for ($y = 2015; $y <= $tahun ; $y++ ) {
        $tahun_x = $y;
            for ($z = 0; $z < count($bulan) ; $z++ ) {
              $query4 = $this->db->query("SELECT count(*) as count 
                                          FROM accounting.saldo_kode_perkiraan
                                          WHERE kode_pt = ?
                                          AND kode_perkiraan = ?
                                          AND bulan = ?
                                          AND tahun::integer = ?",
                                          array($param['site'],
                                          str_replace("-","",$param['kode'][$i]),
                                          $bulan[$z],
                                          $tahun_x));

              if ($query4->row('count') == '0') {
                $query5 = $this->db->query("INSERT INTO accounting.saldo_kode_perkiraan
                                          VALUES (?,?,?,?,?,?,'0','0','0','0','0','0','FALSE')",
                                          array($bulan[$z],
                                          $tahun_x,
                                          str_replace("-","",$param['kode'][$i]),
                                          $param['site'],
                                          $param['lokasi'],
                                          $param['level'][$i]));
              }
            }
          }

      $container = str_replace("-","",$param['kode'][$i]);
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : setup kode perkiraan | '.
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

  public function model_update_detail_perkiraan($param){
    //insert detail & header
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode']) ; $i++){
      $query1 = $this->db->query("UPDATE accounting.setup_kode_perkiraan 
                                  SET flag = ? 
                                  WHERE kode_pt = ?
                                  AND kode_perkiraan = ?
                                  AND grup = ?",
                                  array('1',
                                  $param['site'],
                                  str_replace("-","",$param['kode'][$i]),
                                  $param['grup']));

      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'open key : setup kode perkiraan  | '.
      'data : '.$param['kode'][$i];
      $this->master->log($string);
    }

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function model_delete_detail_perkiraan($param,&$status){
    //insert detail & header
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode']) ; $i++){
      if ($param['level'][$i] == '0') {
        $status= "not-allowed";
        return false;
      }else{
        if ($param['level'][$i] != '5' && $param['level'][$i] != '-') {
          $clean = str_replace("-","",$param['kode'][$i]);
          $level = array('1','2','4','6');
          $str = substr($clean,0,$level[$param['level'][$i]-1]);

          $query90 = $this->db->query("SELECT count(kode_perkiraan) as count 
                              FROM accounting.setup_kode_perkiraan
                              WHERE 
                              kode_pt = ?
                              AND kode_perkiraan like ?
                              AND kode_perkiraan != ?",
                              array($param['site'],$str.'%',$clean));

          if (count($query90->row('count'))>0 && $query90->row('count') != '0') {
            $status= "sub-exist";
            return false;
          }
        }

        $month = date('m');
        $year = date('Y');

        $query1 = $this->db->query("SELECT saldo_awal as saldo 
                                FROM accounting.saldo_kode_perkiraan
                                WHERE bulan = ?
                                AND tahun = ?
                                AND kode_pt = ?
                                AND kode_perkiraan = ?",
                                array($month,$year,$param['site'],str_replace("-","",$param['kode'][$i])));

        if (count($query1->row('saldo'))>0 && $query1->row('saldo') != '0') {
          $status= "kode-used";
          return false;
        }else{
          $query2 = $this->db->query("SELECT count(kode_perkiraan) as count 
                              FROM accounting.transaksi_voucher_heading
                              WHERE kode_pt = ?
                              AND kode_perkiraan = ?",
                              array($param['site'],
                              str_replace("-","",$param['kode'][$i])));

          $query3 = $this->db->query("SELECT count(kode_perkiraan) as count 
                              FROM accounting.transaksi_pp_heading
                              WHERE kode_pt = ?
                              AND kode_perkiraan = ?",
                              array($param['site'],
                              str_replace("-","",$param['kode'][$i])));

          $query4 = $this->db->query("SELECT count(kode_perkiraan) as count 
                              FROM accounting.jurnal_memorial_detail
                              WHERE kode_pt = ?
                              AND kode_perkiraan = ?",
                              array($param['site'],
                              str_replace("-","",$param['kode'][$i])));

          $query5 = $this->db->query("SELECT count(kode_perkiraan) as count 
                              FROM accounting.setup_otomatis_jurnal
                              WHERE kode_pt = ?
                              AND kode_perkiraan = ?",
                              array($param['site'],
                              str_replace("-","",$param['kode'][$i])));
          
          if ($query2->row('count') != 0 || $query3->row('count') != 0 || $query4->row('count') != 0 || $query5->row('count') != 0) {
            $table = "";
            if ($query2->row('count') != 0) {
              $table .= " TRANSAKSI PP";
            }

            if ($query3->row('count') != 0) {
              $table .= " /TRANSAKSI BPU";
            }

            if ($query4->row('count') != 0) {
              $table .= " /JURNAL MEMORIAL";
            }

            if ($query5->row('count') != 0) {
              $table .= " /SETUP OTOMATIS JURNAL";
            }

            $status= $param['kode'][$i]." trans-used di ".$table;
            return false;
          }else{
            $query8 = $this->db->query("DELETE FROM accounting.setup_kode_perkiraan
                                        WHERE kode_pt = ?
                                        AND kode_perkiraan = ?
                                        AND grup = ?",
                                        array($param['site'],str_replace("-","",$param['kode'][$i]),$param['grup']));

            $query9 = $this->db->query("DELETE FROM accounting.saldo_kode_perkiraan
                                        WHERE kode_pt = ?
                                        AND kode_perkiraan = ?",
                                        array($param['site'],str_replace("-","",$param['kode'][$i])));

            $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
            'delete : setup kode perkiraan | '.
            'data : site: '.$param['site'].' #kode: '.$param['kode'][$i];
            $this->master->log($string);
          }
          

          /*
          $query8 = $this->db->query("DELETE FROM accounting.setup_kode_perkiraan
                                      WHERE kode_pt = ?
                                      AND kode_perkiraan = ?
                                      AND grup = ?",
                                      array($data['site'],str_replace("-","",$data['kode'][$i]),$data['grup']));

          $query9 = $this->db->query("DELETE FROM accounting.saldo_kode_perkiraan
                                      WHERE kode_pt = ?
                                      AND kode_perkiraan = ?",
                                      array($data['site'],str_replace("-","",$data['kode'][$i])));
          
          
          $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
          'delete : setup kode perkiraan | '.
          'data : site: '.$data['site'].' #kode: '.$data['kode'][$i];
          $this->master->log($string);
          */
        }
      }
    }

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  //pragma mark setup kode aktivitas
  public function model_list_kode_aktivitas($param){
    $where = '';
    if ($param['k_pt'] != '') {
      $where .= " AND kode_pt = '".$param['k_pt']."'";
    }

    if ($param['k_akt'] != '') {
      $where .= " AND kode_activity like '".$param['k_akt']."%'";
    }
    
    $query = $this->db->query("SELECT kode_activity,nama_activity 
                              FROM accounting.setup_kode_activity
                              WHERE 1=1  " .$where." group by kode_activity,nama_activity  order by kode_activity");
    return $query->result() ;
  }

  public function model_aktivitas_list($param){
    $where = '';
    $query = $this->db->query("SELECT a.kode_activity,
                              trim(c.nama_activity || ' - ' ||a.nama_activity) as nama_activity,
                              a.dept,
                              a.level,
                              a.satuan,
                              COALESCE(b.harga,0) as harga
                              FROM accounting.setup_kode_activity a 
                              LEFT JOIN spk.master_harga_aktivitas_kontraktor b 
                              ON a.kode_pt = b.kode_pt AND a.kode_activity = b.kode_activity 
                              left join accounting.setup_kode_activity c on a.kode_pt=c.kode_pt and a.kode_akumulasi=c.kode_activity
                              WHERE a.kode_pt = '".$param['kode_pt']."' 
                              AND a.dept = '".$param['dept']."' 
                              AND b.kode_kontraktor = '".$param['kd_kontraktor']."' 
                              ORDER BY a.kode_activity");
    return $query->result() ;
  }


  public function model_kdakt_detail($param){
    $where = '';
    if ($param['k_pt'] != '') {
      $where .= " AND kode_pt = '".$param['k_pt']."'";
    }

    if ($param['k_akt'] != '') {
      $where .= " AND kode_activity like '".$param['k_akt']."%'";
    }

    if ($param['k_dept'] != '') {
      $where .= " AND dept ='".$param['k_dept']."'";
    }

    if ($param['level'] != '') {
      $where .= " AND level <= '".$param['level']."'";
    }else{
      $where .= " AND level <= '5'";
    }

    if ($param['h_status'] != '') {
      $where .= " AND status = '".$param['h_status']."'";
    }
    
    $query = $this->db->query("SELECT kode_pt,
                              kode_activity, 
                              nama_activity, 
                              level, 
                              status, 
                              kode_akumulasi, 
                              kode_perkiraan, 
                              dept, 
                              satuan,
                              norma,
                              flag
                              FROM accounting.setup_kode_activity 
                              WHERE 1=1 ".$where. " ORDER BY kode_activity");
    return $query->result() ;
  }

  public function model_copy_detail_akt($param){
    $this->db->trans_start();
    $where = '';
    if ($param['pt_tujuan'] != '') {
      $query1 = $this->db->query("INSERT INTO accounting.setup_kode_activity
                                  SELECT '".$param['pt_tujuan']."',kode_activity,nama_activity,level,status,kode_akumulasi,kode_perkiraan,dept,satuan,norma,flag 
                                  FROM accounting.setup_kode_activity
                                  WHERE kode_pt = '".$param['pt_utama']."'
                                  AND kode_activity NOT IN 
                                  (SELECT kode_activity 
                                    FROM accounting.setup_kode_activity
                                    WHERE kode_pt = '".$param['pt_tujuan']."')");

    }else{
      $query1 = $this->db->query("SELECT kode_pt 
                                  FROM ACCOUNTING.TPERUSAHAAN
                                  WHERE KODE_PT <> '".$param['pt_utama']."' AND GRUP_DETAIL = 'D' ORDER BY KODE_PT");
      foreach ($query1->result() as $row) {
        $query2 = $this->db->query("INSERT INTO accounting.setup_kode_activity
                                  SELECT '".$row->kode_pt."',kode_activity,nama_activity,level,status,kode_akumulasi,kode_perkiraan,dept,satuan,norma,flag 
                                  FROM accounting.setup_kode_activity
                                  WHERE kode_pt = '".$param['pt_utama']."'
                                  AND kode_activity NOT IN 
                                  (SELECT kode_activity 
                                    FROM accounting.setup_kode_activity
                                    WHERE kode_pt = '".$row->kode_pt."')");
      }
    }



    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      $container = '';
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : copy kode aktivitas dari  | '.
      'data : '.$container;
      $this->master->log($string);
      return true;
    } 
  }

  public function model_proses_detail_aktivitas($param){
    $this->db->trans_start();
    for($i = 0; $i<count($param['kode']) ; $i++){
        $query1 = $this->db->query("DELETE FROM accounting.setup_kode_activity 
                                WHERE kode_pt = ? 
                                AND dept = ?
                                AND kode_activity = ?",
                                array($param['site'],
                                $param['dept'],
                                str_replace("-","",$param['kode'][$i])));

        $query2 = $this->db->query("INSERT INTO accounting.setup_kode_activity
                                  VALUES (?,?,?,?,?,?,?,?,?,?,?)",
                                  array($param['site'],
                                  str_replace("-","",$param['kode'][$i]),
                                  $param['name'][$i],
                                  $param['level'][$i],
                                  $param['status'][$i],
                                  str_replace("-","",$param['akumulasi'][$i]),
                                  str_replace("-","",$param['perkiraan'][$i]),
                                  $param['dept'],
                                  $param['satuan'][$i],
                                  is_numeric($param['norma'][$i]) ? $param['norma'][$i] : 0,
                                  '2'));
    }

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      $container = "";
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : setup kode aktivitas | '.
      'data : '.$container;
      $this->master->log($string);
      return true;
    } 
  }

  public function model_insert_detail_aktivitas($param,&$status){
    $container = "";
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode']) ; $i++){
      $todelete = "";
      if ($param['kode'][$i] != $param['last_data'][$i]) {
        $todelete = $param['last_data'][$i];
      }else{
        $todelete = $param['kode'][$i];
      }

      $query1 = $this->db->query("DELETE FROM accounting.setup_kode_activity 
                              WHERE kode_pt = ? 
                              AND dept = ?
                              AND kode_activity = ?",
                              array($param['site'],
                              $param['dept'],
                              str_replace("-","",$todelete)));

      $query2 = $this->db->query("INSERT INTO accounting.setup_kode_activity
                                VALUES (?,?,?,?,?,?,?,?,?,?,?)",
                                array($param['site'],
                                str_replace("-","",$param['kode'][$i]),
                                $param['name'][$i],
                                $param['level'][$i],
                                $param['status'][$i],
                                str_replace("-","",$param['akumulasi'][$i]),
                                str_replace("-","",$param['perkiraan'][$i]),
                                $param['dept'],
                                $param['satuan'][$i],
                                is_numeric($param['norma'][$i]) ? $param['norma'][$i] : 0,
                                '2'));

      $container = str_replace("-","",$param['kode'][$i]);
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : setup kode aktivitas | '.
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

  public function model_update_detail_aktivitas($param){
    //insert detail & header
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode']) ; $i++){
      $query1 = $this->db->query("UPDATE accounting.setup_kode_activity 
                                  SET flag = ? 
                                  WHERE kode_pt = ?
                                  AND kode_activity = ?",
                                  array('1',
                                  $param['site'],
                                  str_replace("-","",$param['kode'][$i])));

      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'open key : setup kode aktivitas  | '.
      'data : '.$param['kode'][$i];
      $this->master->log($string);
    }

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function model_delete_detail_aktivitas($param,&$status){
    //insert detail & header
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode']) ; $i++){
      if ($param['level'][$i] != '5' && !isset($param['check-all'])) {
        $clean = str_replace("-","",$param['kode'][$i]);
        $level = array('1','2','4','6');
        $str = substr($clean,0,$level[$param['level'][$i]-1]);

        $query1 = $this->db->query("SELECT count(kode_activity) as count 
                            FROM accounting.setup_kode_activity
                            WHERE kode_pt = ?
                            AND kode_activity like ?
                            AND kode_activity != ?",
                            array($param['site'],$str.'%',$clean));

        if (count($query1->row('count'))>0 && $query1->row('count') != '0') {
          $status= "sub-exist";
          return false;
        }
      }
          
      $query2 = $this->db->query("DELETE 
                      FROM accounting.setup_kode_activity
                      WHERE kode_pt = ?
                      AND kode_activity = ?",
                      array($param['site'],
                      str_replace("-","",$param['kode'][$i])));
        
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'delete : setup kode aktivitas | '.
      'data : site: '.$param['site'].' #kode: '.$param['kode'][$i];
      $this->master->log($string);
    }

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function model_insertall_detail_aktivitas($data,&$status){
    $container = "";
    $this->db->trans_start();

    $query1 = $this->db->query("SELECT kode_pt FROM accounting.tperusahaan");
    $query2 = $this->db->query("CREATE TEMP TABLE temp_kode_activity AS SELECT * FROM accounting.setup_kode_activity WHERE kode_pt = '".$data['site']."'");
    $query3 = $this->db->query("DELETE FROM accounting.setup_kode_activity");
    foreach ($query1->result() as $row) {
      $query4 = $this->db->query("INSERT INTO accounting.setup_kode_activity
                                (kode_pt,
                                kode_activity,
                                nama_activity,
                                level,
                                status,
                                kode_akumulasi,
                                kode_perkiraan,
                                dept,
                                satuan,
                                flag)
                                SELECT ".$row->kode_pt.",
                                kode_activity,
                                nama_activity,
                                level,
                                status,
                                kode_akumulasi,
                                kode_perkiraan,
                                dept,
                                satuan,
                                2
                                FROM temp_kode_activity
                                WHERE kode_pt = '".$data['site']."'");

    }
    $query5 = $this->db->query("DROP TABLE temp_kode_activity");
    
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      $container = '';
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : setup kode aktivitas ke semua site | '.
      'data : '.$container;
      $this->master->log($string);
      return true;
    } 
  }

  //pragma mark jenis template
  public function model_jtemplate_detail($param){
    $where = '';
    $query = $this->db->query("SELECT kode_pt,
                              kode_template, 
                              nama_template,
                              flag
                              FROM accounting.jenis_template 
                              WHERE kode_pt = '".$param['site_id']."' ORDER BY kode_template");
    return $query->result() ;
  }

  public function model_proses_jtemplate($param,&$status){
    $this->db->trans_start();

    $arrs=array_count_values($param['kode']);
    foreach ($arrs as $key) {
      if ($key > '1') {
        $status="data-double";
        return false;
      }
    }

    $query1 = $this->db->query("DELETE FROM accounting.jenis_template 
                                  WHERE kode_pt = ?",
                                  array($param['site']));

    for($i = 0; $i<count($param['kode']) ; $i++){
      $query2 = $this->db->query("INSERT INTO accounting.jenis_template
                                  VALUES (?,?,?,'2')",
                                  array($param['site'],
                                  $param['kode'][$i],
                                  $param['name'][$i]));

      $container = $param['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : setup jenis template | '.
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

  public function model_insert_jtemplate($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode']) ; $i++){

      if ($param['kode'][$i] != $param['last_data'][$i]) {
        $todelete = $param['last_data'][$i];
      }else{
        $todelete = $param['kode'][$i];
      }

      $query1 = $this->db->query("DELETE FROM accounting.jenis_template 
                                  WHERE kode_pt = ?
                                  AND kode_template = ?",
                                  array($param['site'],
                                  $todelete));
      
      $query2 = $this->db->query("INSERT INTO accounting.jenis_template
                                  VALUES (?,?,?,'2')",
                                  array($param['site'],
                                  $param['kode'][$i],
                                  $param['name'][$i]));

      $container = $param['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : setup jenis template | '.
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

  public function model_update_jtemplate($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode']) ; $i++){
      $query1 = $this->db->query("UPDATE accounting.jenis_template 
                              SET flag = '1'
                              WHERE kode_pt = ?
                              AND kode_template = ?",
                              array($param['site'],
                              $param['kode'][$i]));

      $container = $param['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'batal-simpan : setup jenis template | '.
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

  public function model_delete_jtemplate($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode']) ; $i++){
       $query1 = $this->db->query("SELECT count(*) as count 
                                  FROM accounting.template_jurnal
                                  WHERE kode_pt = ?
                                  AND kode_template = ?",
                                  array($param['site'],
                                  $param['kode'][$i]));
      if ($query1->row('count') != '0') {
        $status= "used";
        return false;
      }else{
        $query2 = $this->db->query("DELETE FROM accounting.jenis_template
                                  WHERE kode_pt = ?
                                  AND kode_template = ?",
                                  array($param['site'],
                                  $param['kode'][$i]));
      }

      $container = $param['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'delete : setup jenis barang | '.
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

  //pragma mark template jurnal
  public function model_template_detail($param){
    $where = '';
    if ($param['template'] != ':') {
      $where = " AND kode_template = '".$param['template']."'";
    }
    $query = $this->db->query("SELECT a.kode_pt,
                              a.kode_template, 
                              a.kode_perkiraan,
                              a.lokasi,
                              a.status,
                              a.kel,
                              a.flag,
                              b.nama_perkiraan
                              FROM accounting.template_jurnal a
                              LEFT JOIN accounting.setup_kode_perkiraan b ON a.kode_pt = b.kode_pt AND a.kode_perkiraan = b.kode_perkiraan
                              WHERE a.kode_pt = '".$param['site_id']."'" .$where." ORDER BY a.kode_perkiraan");
    return $query->result() ;
  }

  public function model_proses_template($param,&$status){
    $this->db->trans_start();

    $arrs=array_count_values($param['kode']);
    foreach ($arrs as $key) {
      if ($key > '1') {
        $status="data-double";
        return false;
      }
    }

    $query1 = $this->db->query("DELETE FROM accounting.template_jurnal 
                                  WHERE kode_pt = ?
                                  AND kode_template = ?",
                                  array($param['site'],
                                  $param['bagian']));

    for($i = 0; $i<count($param['kode']) ; $i++){
      $query2 = $this->db->query("INSERT INTO accounting.template_jurnal
                                  VALUES (?,?,?,?,?,?,'2')",
                                  array(
                                  $param['bagian'],
                                  $param['site'],
                                  str_replace("-","",$param['kode'][$i]),
                                  $param['lokasi'],
                                  $param['tipe'][$i],
                                  $param['kel'][$i]));

      $container = $param['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : setup template | '.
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

  public function model_insert_template($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode']) ; $i++){

      if ($param['kode'][$i] != $param['last_data'][$i]) {
        $todelete = $param['last_data'][$i];
      }else{
        $todelete = $param['kode'][$i];
      }

      $query1 = $this->db->query("DELETE FROM accounting.template_jurnal 
                                  WHERE kode_pt = ?
                                  AND kode_template = ?
                                  AND kode_perkiraan = ?",
                                  array($param['site'],
                                  $param['bagian'],
                                  str_replace("-","",$todelete)));
      
      $query2 = $this->db->query("INSERT INTO accounting.template_jurnal
                                  VALUES (?,?,?,?,?,?,'2')",
                                  array(
                                  $param['bagian'],
                                  $param['site'],
                                  str_replace("-","",$param['kode'][$i]),
                                  $param['lokasi'],
                                  $param['tipe'][$i],
                                  $param['kel'][$i]));

      $container = $param['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : setup template | '.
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

  public function model_update_template($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode']) ; $i++){
      $query1 = $this->db->query("UPDATE accounting.template_jurnal 
                              SET flag = '1'
                              WHERE kode_pt = ?
                              AND kode_template = ?
                              AND kode_perkiraan = ?",
                              array($param['site'],
                              $param['bagian'], 
                              str_replace("-","",$param['kode'][$i])));

      $container = $param['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'batal-simpan : setup template | '.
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

  public function model_delete_template($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode']) ; $i++){
       $query1 = $this->db->query("DELETE FROM accounting.template_jurnal
                          WHERE kode_pt = ?
                          AND kode_template = ?
                          AND kode_perkiraan = ?",
                          array($param['site'],
                          $param['bagian'],  
                          str_replace("-","",$param['kode'][$i])));

      $container = $param['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'delete : setup template | '.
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

  //pragma mark trans bukti pengeluaran
  public function record_count_bukti_pengeluaran($filter) {
    $where = "";
      if ($filter['search'] != ""){
        $where .= " AND upper(b.kode_pt) like '%".$filter['search'] ."%'";
        $where .= " OR upper(a.no_transaksi) like'%".$filter['search'] ."%'";                
      }

      if ($filter['date'] == "") {
        $filter['date'] = date('Y-m-d');
      }

      if ($this->session->userdata['session_hak']['is_admin'] != 't'){
        $where .= " AND a.id_posting='".$this->session->userdata['logged_in']['npk']."'" ;
      }

      $query =  $this->db->query("SELECT * 
              FROM accounting.transaksi_pp_heading a
              INNER JOIN accounting.tperusahaan b on a.kode_pt=b.kode_pt
              WHERE 1=1 
              AND a.flag <> 'true' and status_trx='1' ".$where);
      return $query->num_rows();
  }

  public function fetch_data_bukti_pengeluaran($limit, $offset, $filter) {
    $where = "";
    if ($filter['search'] != ""){
      $where .= " AND (upper(b.kode_pt) like '%".$filter['search'] ."%'";
+      $where .= " OR upper(a.no_transaksi) like'%".$filter['search'] ."%'";  
+      $where .= " OR upper(a.keterangan) like'%".$filter['search'] ."%')";                               
    }

    if ($filter['date'] == "") {
      $filter['date'] = date('Y-m-d');
    }

    if ($this->session->userdata['session_hak']['is_admin'] != 't'){
      $where .= " AND a.id_posting='".$this->session->userdata['logged_in']['npk']."'" ;
    }

    $query =  $this->db->query("SELECT 
              a.kode_pt,
              a.no_transaksi,
              a.tgl_posting,
              date(a.tgl_transaksi) as tgl_transaksi,
              date(a.tgl_realisasi) as tgl_realisasi,
              b.nama_pt,
              (CASE 
                WHEN a.status_transaksi = '1' THEN 'Penerimaan'  
                ELSE 'Pengeluaran' 
              END) AS sts_transaksi 
              FROM accounting.transaksi_pp_heading a
              INNER JOIN accounting.tperusahaan b on a.kode_pt=b.kode_pt
              WHERE 1=1
              AND a.flag <> 'true' and status_trx='1' ".$where.
              "ORDER BY a.insert_date desc  limit ".$limit." offset ".$offset);

    return $query->result() ;
  }


  //pragma mark pp
  public function get_pp_detail($data){
    $no_transaksi = str_replace('_','/',$data['no_transaksi']);
    $query = $this->db->query("SELECT a.*,b.nama_perkiraan,a.flag2 as flagdetail,
                              to_char(a.periode_panen,'DD/MM/YYYY') as periode_panen
                              FROM accounting.transaksi_voucher_detail  a
                              left join accounting.setup_kode_perkiraan b 
                              on a.kode_perkiraan=b.kode_perkiraan 
                              and a.kode_pt=b.kode_pt
                              WHERE no_transaksi = '".$no_transaksi."'");

    return $query->result();
  }

  public function insert_jurnal_pp($data,$dataDetail){
    $this->db->trans_start();
    $log_sql="";
    $sync= $data['sync'];
    if ($sync >= 0){
      $flag=false;
      $awal=$sync;
      $akhir=$sync;
    }else{
      $flag=true;
      $awal=0;
      $akhir=count($dataDetail['kode_account']) - 1;
    }

    $this->db->query("delete from accounting.transaksi_voucher_heading where 
                      kode_pt='".$data['site']."' and no_transaksi='".$data['no_transaksi']."'");
    $log_sql .= "<br>".$this->db->last_query();
    $this->db->query("insert into accounting.transaksi_voucher_heading 
                      VALUES
                      ('".$data['site']."',
                        '".$data['no_transaksi']."',
                        '".$data['status']."',
                        '".$data['tanggal']."',
                        '-',
                        '".$data['keterangan']."',
                        ".$data['total'].",
                        ".$data['tunai']." ,
                        ".$data['cek'].",
                        '2',
                        '".$data['kepada']."',
                        null,
                        '".$this->session->userdata['logged_in']['npk']."',
                        '-',
                        false,
                        '".$data['dept']."',
                        '".$data['modul']."',
                        '".$data['noref']."',
                        true,
                        now(),".$data['persen_retensi'].",".$data['lama_retensi'].",'".$data['no_npk1']."','".$data['no_npk2']."','".$data['no_npk3']."','".$data['no_npk4']."','f',null,'".$data['kode_suplier']."')");
    $log_sql .= "<br>".$this->db->last_query();
    for ($i = $awal ; $i <= $akhir ; $i++  ){

      if ($dataDetail['kode_account'][$i] !== ''){
        $subtotal = $this->tool_model->getAmount($dataDetail['jumlah'][$i]);
        $last_subtotal = $this->tool_model->getAmount($dataDetail['last_jumlah'][$i]);
        $account = str_replace('-','',$dataDetail['kode_account'][$i]);
        $activity = str_replace('-','',$dataDetail['kode_aktivitas'][$i]);
        //$last_activity = str_replace('-','',$dataDetail['last_kode_aktivitas'][$i]);
        $last_account = str_replace('-','',$dataDetail['last_kode_account'][$i]);
        if(trim($dataDetail['tm'][$i]) == 'TBM 1'){
            $tm = '-2';
        }else if(trim($dataDetail['tm'][$i]) == 'TBM 2'){
            $tm = '-1';
        }else if(trim($dataDetail['tm'][$i]) == 'TBM 3'){
            $tm = '0';
        }else{
          $tm = preg_replace("/[^0-9]/","",$dataDetail['tm'][$i]);
          
        }
         if(trim($dataDetail['last_tm'][$i]) == 'TBM 1'){
            $last_tm = '-2';
        }else if(trim($dataDetail['last_tm'][$i]) == 'TBM 2'){
            $last_tm = '-1';
        }else if(trim($dataDetail['last_tm'][$i]) == 'TBM 3'){
            $last_tm = '0';
        }else{
          $last_tm = preg_replace("/[^0-9]/","",$dataDetail['last_tm'][$i]);
         
        }
        $this->db->query("delete from accounting.transaksi_voucher_detail
                    where kode_pt='".$data['site']."' and
                    kode_perkiraan='".trim($last_account)."' and kode_lokasi='".trim($dataDetail['last_lokasi'][$i])."'
                    and no_transaksi = '".$data['no_transaksi']."' and tm='".trim($last_tm)."' and jumlah='".$last_subtotal."' and kode_activity='".$activity."'");
        $log_sql .= "<br>".$this->db->last_query();
        $this->db->query("insert into accounting.transaksi_voucher_detail 
                        values 
                        ('".$data['site']."',
                          '".$data['no_transaksi']."',
                          '".$dataDetail['lokasi'][$i]."',
                          '".$account."',
                          '".$activity."',
                          '".strtoupper($dataDetail['status'][$i])."',
                          '".$subtotal."',
                          true
                          ,true,
                          now(),'2','".$tm."','".$dataDetail['bulan_tanam'][$i]."','".$dataDetail['tahun_tanam'][$i]."',
                          ".$this->tool_model->convertNull($dataDetail['periode_panen'][$i]).")");
        $log_sql .= "<br>".$this->db->last_query();

      }else{
        return false;
      }
     

    }

    if ($data['modul'] == '01'){
      $this->db->query("update spk.bapp_heading set tgl_posting=now(),
                        insert_date=now() where no_bapp='".$data['noref']."'");
      $this->db->query("update accounting.realisasi_solar set tgl_posting=now(),
                        insert_date=now() where bapp='".$data['noref']."'");
    }elseif ($data['modul'] == '02'){
      //$sql = $this->db->query("select no_persil,kode_pt from landclearing.dana_persetujuan_detail where noreg='".$data['noref']."' and approve='1' ");
      //foreach ($sql->result()  as $row) {
        $this->db->query("update landclearing.check_list_heading set status_bayar='2',no_pp='".$data['no_transaksi']."',
                        tgl_posting=now() where no_persil='".$data['noref']."' and kode_pt='".$data['site']."'");
      //}      
      // $this->db->query("update landclearing.dana_persetujuan_heading set tgl_posting=now(),
      //                   insert_date=now() where noreg='".$data['noref']."' and kode_pt='".$row->kode_pt."'");
    }elseif ($data['modul'] == '03'){
      $this->db->query("update inventory.transaksi_ttg_heading set tgl_posting=now(),
                        insert_date=now() where no_ttg='".$data['noref']."'");
    }elseif ($data['modul'] == '04'){
      $this->db->query("update payroll.gaji_heading set tgl_posting=now(),
                        insert_date=now() where no_ba='".$data['noref']."'");
    }else if ($data['modul'] == '05'){
      $this->db->query("update payroll.perjalanan_dinas_heading set tgl_posting_pengajuan=now(),
                        insert_date=now() where no_dl='".$data['noref']."'");
      $this->db->query("update payroll.perjalanan_dinas_detail set tgl_posting_jurnal=now(),
                        insert_date=now() where no_dl='".$data['noref']."' and kode_pt='".$data['kode_pt']."'");
    }else if ($data['modul'] == '06'){
      $this->db->query("update payroll.deklarasi_dinas_heading set tgl_posting_deklarasi=now(),
                        insert_date=now() where no_deklarasi='".$data['noref']."'");
    }else if ($data['modul'] == '07'){
      $this->db->query("update spk.bapp_heading set tgl_posting_retensi=now(),
                        insert_date=now() where no_kontrak='".$data['noref']."'");
     
      $this->db->query("update spk.kontrak_heading set status_kontrak = '2' where no_kontrak='".$data['noref']."'");
    }else if ($data['modul'] == '08'){
      $this->db->query("update sales.transaksi_invoice_heading set tgl_posting=now(),
                      insert_date=now() where no_inv='".$data['noref']."'");
    }else if ($data['modul'] == '09'){
      $this->db->query("update inventory.transaksi_po_heading set tgl_posting_jurnal=now(),
                      insert_date=now() where no_po='".$data['noref']."'");
    }else if ($data['modul'] == '10'){
      $this->db->query("update spk.kontrak_heading set tgl_posting_jurnal=now(),
                      insert_date=now() where no_kontrak='".$data['noref']."'");
    }else if ($data['modul'] == '11'){
      $where = '';
      if (isset($data['kode_suplier']) && $data['kode_suplier'] != ""){
         $where .="and kode_suplier='".$data['kode_suplier']."'";
      }
      $this->db->query("update pabrik.invoice_header set tgl_posting=now(),
                      insert_date=now() where no_inv='".$data['noref']."'");
      $this->db->query("update pabrik.invoice_detail set tgl_posting=now(),
                      insert_date=now() where no_inv='".$data['noref']."' ".$where);
    }else if ($data['modul'] == '12'){
      $this->db->query("update sales.transaksi_invoice_dp_heading set tgl_posting=now(),no_jurnal='".$data['no_transaksi']."',
                      insert_date=now() where no_inv='".$data['noref']."'");
    }else if ($data['modul'] == '13'){
      $this->db->query("update accounting.transaksi_advance set tgl_posting=now(),
                      insert_date=now() where no_transaksi='".$data['noref']."'");
    }else if ($data['modul'] == '14'){
      $this->db->query("update accounting.transaksi_deklarasi_advance set tgl_posting=now(),
                      insert_date=now() where no_transaksi='".$data['noref']."'");
    }else if ($data['modul'] == '15'){
      $this->db->query("update payroll.bonus_heading set tgl_posting=now(),
                      insert_date=now() where no_bonus='".$data['noref']."'");
    }else if ($data['modul'] == '16'){
      $this->db->query("update sales.transaksi_byr_transportir_heading set tgl_posting=now(),
                      insert_date=now() where no_transaksi='".$data['noref']."'");
    }else if ($data['modul'] == '17'){
      $where = '';
      if (isset($data['kode_suplier']) && $data['kode_suplier'] != ""){
         $where .="and kode_suplier='".$data['kode_suplier']."'";
      }

      $this->db->query("update pabrik.adjustment_detail set tgl_posting_pp=now() where noadjust ='".$data['noref']."' ".$where);
      $cek = $this->db->query("select tgl_posting_pp from pabrik.adjustment_detail where noadjust ='".$data['noref']."' and tgl_posting_pp is null");
        if($cek->num_rows() == 0){
          $this->db->query("update pabrik.adjutment_heading set tgl_posting=now() where noadjust ='".$data['noref']."'");
        }
    }
    $log_sql .= "<br>".$this->db->last_query();


    //insert authorisasi
      $data['site'] = $data['site'];
      if($data['status'] =='1'){
        $data['modul'] = 'Permohonan Penerimaan Uang';
      }else{
        $data['modul'] = 'Permohonan Pengeluaran Uang';
      }
      
      $data['no_transaksi']  =$data['no_transaksi'];
      $data['url_doc'] = 'accounting/cetak_pp/'.str_replace('/','_',$data['no_transaksi']);
      $data['table'] = 'accounting.transaksi_voucher_heading';
      $data['field'] = 'no_transaksi';

      $tingkat=1;
      $this->db->query("delete from approval where no_transaksi='".$data['no_transaksi']."'");
      $log_sql .= "<br>".$this->db->last_query();
      if(trim($data['no_npk1']) !=''){
        $data['no_npk']=$data['no_npk1'];
        $data['tingkat']=$tingkat++;
        $this->tool_model->add_approval($data);
      }
      if(trim($data['no_npk2']) !=''){

        $data['no_npk']=$data['no_npk2'];
        $data['tingkat']=$tingkat++;
        $this->tool_model->add_approval($data);
      }
      if(trim($data['no_npk3']) !=''){

        $data['no_npk']=$data['no_npk3'];
        $data['tingkat']=$tingkat++;
        $this->tool_model->add_approval($data);
      }
      if(trim($data['no_npk4']) !=''){

        $data['no_npk']=$data['no_npk4'];
        $data['tingkat']=$tingkat++;
         $data['send'] = 'true';

        $this->tool_model->add_approval($data);
      }
    //end insert authorisasi

    // update  approval
    $this->db->query("update approval set tgl_posting =now() where no_transaksi='".$data['noref']."' ");
    $log_sql .= "<br>".$this->db->last_query();
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('Tambah penerimaan pengeluaran <br>'.$log_sql);
      return true;
    }
  }

  public function update_pp_flag($no_transaksi){
    $this->db->trans_start();    
    $log_sql = "";
    $this->db->query("update accounting.transaksi_voucher_heading set status='1' where no_transaksi='".$no_transaksi."'");
    $log_sql .= "<br>".$this->db->last_query();
    $this->db->query("update accounting.transaksi_voucher_detail set flag2=1 where no_transaksi='".$no_transaksi."'");
    $log_sql .= "<br>".$this->db->last_query();
    //delete approval
    $this->tool_model->delete_approval($no_transaksi);
    //end delete approval
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('batal Simpan penerimaan pengeluaran <br>'. $log_sql);
      return true;
    }
  }

  public function delete_detail_pp($data){
    $this->db->trans_start();
    $where="";
    // if(isset($data['no_transaksi']) && $data['no_transaksi'] !=''){
    //   // if (strlen($where) == 0){
    //   //   $where .=' where ';
    //   // }else{
    //   //   $where .=' and ';
    //   // }
    //   $where .="and no_transaksi='".$data['no_transaksi']."'";
    // }
    if(isset($data['kode_account']) && $data['kode_account'] !=''){
      // if (strlen($where) == 0){
      //   $where .=' where ';
      // }else{
      //   $where .=' and ';
      // }
      $where .=" and kode_perkiraan='".$data['kode_account']."'";
    }
    if(isset($data['lokasi']) && $data['lokasi'] !=''){
      // if (strlen($where) == 0){
      //   $where .=' where ';
      // }else{
      //   $where .=' and ';
      // }
      $where .=" and kode_lokasi='".$data['lokasi']."'";
    }
   if(isset($data['tm']) && $data['tm'] !=''){
      // if (strlen($where) == 0){
      //   $where .=' where ';
      // }else{
      //   $where .=' and ';
      // }
    if(trim($data['tm']) == 'TBM 1'){
      $tm = '-2';
      }else if(trim($data['tm']) == 'TBM 2'){
        $tm = '-1';
      }else if(trim($data['tm']) == 'TBM 3'){
        $tm = '0';
      }else{
        $tm = preg_replace("/[^0-9]/","",$data['tm']);
        
      }
      $where .=" and tm='".$tm."'";
   }
   $log_sql = "";
    $this->db->query("delete from accounting.transaksi_voucher_detail where no_transaksi='".$data['no_transaksi']."' ".$where);
    $log_sql .= "<br>".$this->db->last_query();

    //update total heading
    $qry = $this->db->query("select coalesce(sum(jumlah),0) as jumlah  from accounting.transaksi_voucher_detail where no_transaksi = '".$data['no_transaksi']."' ");
    $row = $qry->result();
    $jumlah = $row[0]->jumlah; 
    $log_sql .= "<br>".$this->db->last_query();
    
    $this->db->query("update accounting.transaksi_voucher_heading set tunai=".$jumlah.", cheq=0,total=".$jumlah." where no_transaksi='".$data['no_transaksi']."'");
    $log_sql .= "<br>".$this->db->last_query();

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {

      return false;
    }else{
      return true;
       $this->master->log('delete detail penerimaan pengeluaran <br>'.$log_sql);
      
    }
  }

  public function ppDelete($data){
      $no_transaksi = $data['no_transaksi'];
      $this->db->trans_start();
      $log_sql = "";
      $this->db->query("delete from accounting.transaksi_voucher_heading where no_transaksi='".$no_transaksi."'");
      $log_sql .= "<br>".$this->db->last_query();
      $this->db->query("delete from accounting.transaksi_voucher_detail where no_transaksi='".$no_transaksi."'");
      $log_sql .= "<br>".$this->db->last_query();
      if ($data['modul'] == '01'){
        $this->db->query("update spk.bapp_heading set tgl_posting=null,
                          insert_date=now() where trim(no_bapp)='".trim($data['noref'])."'");
        $this->db->query("update accounting.realisasi_solar set tgl_posting = null,
                          insert_date=now() where bapp='".$data['noref']."'");
      }elseif ($data['modul'] == '02'){
        // $sql = $this->db->query("select no_persil,kode_pt from landclearing.dana_persetujuan_detail where noreg='".$data['noref']."' and approve='1' ");
        // foreach ($sql->result()  as $row) {
          $this->db->query("update landclearing.check_list_heading set status_bayar='1',no_pp='',
                          tgl_posting =null where no_persil='".$data['noref']."' and kode_pt='".$data['kode_pt']."'");
        // }  
        // $this->db->query("update landclearing.dana_persetujuan_heading set tgl_posting=null,
        //                   insert_date=now() where noreg='".$data['noref']."' and kode_pt='".$row->kode_pt."'");
      }else if ($data['modul'] == '03'){
        $this->db->query("update inventory.transaksi_ttg_heading set tgl_posting=null,
                          insert_date=now() where no_ttg='".$data['noref']."'");
                         
      }else if ($data['modul'] == '04'){
        $this->db->query("update payroll.gaji_heading set tgl_posting=null,
                          insert_date=now() where no_ba='".$data['noref']."'");
      }else if ($data['modul'] == '05'){
        $this->db->query("update payroll.perjalanan_dinas_heading set tgl_posting_pengajuan=null,
                          insert_date=now() where no_dl='".$data['noref']."'");
         $this->db->query("update payroll.perjalanan_dinas_detail set tgl_posting_jurnal=null,
                          insert_date=now() where no_dl='".$data['noref']."' and kode_pt='".$data['kode_pt']."'");
      }else if ($data['modul'] == '06'){
        $this->db->query("update payroll.deklarasi_dinas_heading set tgl_posting_deklarasi=null,
                          insert_date=now() where no_deklarasi='".$data['noref']."'");
      }else if ($data['modul'] == '07'){
        $this->db->query("update spk.bapp_heading set tgl_posting_retensi=null,
                          insert_date=now() where no_kontrak='".$data['noref']."'");
       
        $this->db->query("update spk.kontrak_heading set status_kontrak = '1' where no_kontrak='".$data['noref']."'");
      }else if ($data['modul'] == '08'){
        $this->db->query("update sales.transaksi_invoice_heading set tgl_posting=null,
                        insert_date=now() where no_inv='".$data['noref']."'");
      }else if ($data['modul'] == '09'){
        $this->db->query("update inventory.transaksi_po_heading set tgl_posting_jurnal=null,
                        insert_date=now() where no_po='".$data['noref']."'");
      }else if ($data['modul'] == '10'){
        $this->db->query("update spk.kontrak_heading set tgl_posting_jurnal=null,
                        insert_date=now() where no_kontrak='".$data['noref']."'");
      }else if ($data['modul'] == '11'){
        $where = '';
        if (isset($data['kode_suplier']) && $data['kode_suplier'] != ""){
           $where .="and kode_suplier='".$data['kode_suplier']."'";
        }
        $this->db->query("update pabrik.invoice_detail set tgl_posting=null,
                        insert_date=now() where no_inv='".$data['noref']."' ".$where);
        $sql = $this->db->query("select no_inv from pabrik.invoice_detail where no_inv='".$data['noref']."' and tgl_posting is not null");
        if($sql->num_rows() == 0 ){
           $this->db->query("update pabrik.invoice_header set tgl_posting=null,
                        insert_date=now() where no_inv='".$data['noref']."'");
        }
        
      }else if ($data['modul'] == '12'){
        $this->db->query("update sales.transaksi_invoice_dp_heading set tgl_posting=null,no_jurnal=null,
                        insert_date=now() where no_inv='".$data['noref']."'");
      }else if ($data['modul'] == '13'){
        $this->db->query("update accounting.transaksi_advance set tgl_posting=null,
                        insert_date=now() where no_transaksi='".$data['noref']."'");
      }else if ($data['modul'] == '14'){
        $this->db->query("update accounting.transaksi_deklarasi_advance set tgl_posting=null,
                        insert_date=now() where no_transaksi='".$data['noref']."'");
      }else if ($data['modul'] == '15'){
        $this->db->query("update payroll.bonus_heading set tgl_posting=null,
                      insert_date=now() where no_bonus='".$data['noref']."'");
      }else if ($data['modul'] == '16'){
        $this->db->query("update sales.transaksi_byr_transportir_heading set tgl_posting=null,
                        insert_date=now() where no_transaksi='".$data['noref']."'");
      }else if ($data['modul'] == '17'){
        $where = '';
        if (isset($data['kode_suplier']) && $data['kode_suplier'] != ""){
           $where .="and kode_suplier='".$data['kode_suplier']."'";
        }

        $this->db->query("update pabrik.adjustment_detail set tgl_posting_pp=null where noadjust ='".$data['noref']."' ".$where);
        $cek = $this->db->query("select tgl_posting_pp from pabrik.adjustment_detail where noadjust ='".$data['noref']."' and tgl_posting_pp is not null");
        if($cek->num_rows() == 0){
          $this->db->query("update pabrik.adjutment_heading set tgl_posting=null where noadjust ='".$data['noref']."'");
        }
      }
      $log_sql .= "<br>".$this->db->last_query();
      $this->db->query("update approval set tgl_posting = null where trim(no_transaksi)='".trim($data['noref'])."' ");
      $log_sql .= "<br>".$this->db->last_query();
      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
         $this->master->log('delete penerimaan pengeluaran heading <br>'.$log_sql);
        return true;
      }
  }

  public function list_jurnal_memorial($data,$limit ='', $offset ='',$filter = 'and') {

        $where = "";
        $limitOffset = "";
        
        if(isset($data['search']) && $data['search'] != ''){
            $where .= " and (upper(b.nama_pt) like '%".$data['search'] ."%'";
              $where .= "or upper(a.no_referensi) like '%".$data['search'] ."%'";
            $where .= " or upper(a.no_jurnal) like'%".$data['search'] ."%')";  
        }

        if (isset($data['kode_pt']) && $data['kode_pt'] != ""){
              $where .= " and upper(a.kode_pt) = '".$data['kode_pt'] ."' "; 
        }

        if (isset($data['nama_pt']) &&  $data['nama_pt'] != ""){
            $where .= " and upper(b.nama_pt) = '".$data['nama_pt'] ."' ";
        }

        if (isset($data['no_jurnal']) &&  $data['no_jurnal'] != ""){
            $where .= " and upper(a.no_jurnal) = '".$data['no_jurnal'] ."' ";
        }

        if (isset($data['flag']) &&  $data['flag'] != ""){
              $where .= "and a.flag = '".$data['flag'] ."'";
        }

        if (isset($data['jenis']) &&  $data['jenis'] != ""){
          $where .= "and a.no_jurnal like '%".trim($data['jenis'])."%'";
        }else{
          $where .= "and (a.no_jurnal not like '%JA%' or a.no_jurnal not like '%JD%')";
        }

         // if ($filter == 'or'){       
         //     $where .= " and (a.flag='f'
         //                 and a.bulan = (select bulan from accounting.setup_periode_akuntansi where kode_pt = a.kode_pt and status='t')
         //                 and a.tahun = (select tahun from accounting.setup_periode_akuntansi where kode_pt = a.kode_pt and status='t'))
         //                 " ;
         // }

         if ($filter == 'or' && $data['jenis'] != 'JA'){       
             $where .= " and (a.flag='f') " ;
         }

        // if ($filter == 'or'){
       
        //    $where .= " and a.id_posting='".$this->session->userdata['logged_in']['npk']."'" ;
        // }
        if (($limit !='') || ($offset != '')){
          $limitOffset .="limit ".$limit." offset ".$offset;
        }


        $query = $this->db->query("select a.kode_pt,a.no_jurnal,
                to_char(tgl_jurnal,'DD/MM/YYYY') as tgl_jurnal,
                to_char(tgl_posting,'DD/MM/YYYY') as tgl_posting,
                b.nama_pt,a.no_referensi,a.dept,a.keterangan,a.total_debet,a.total_kredit,d.nama_modul,a.kode_modul as modul,
                c.nama_dept,a.id_posting,a.flag,a.status,bulan,tahun,a.flag2,a.kode_npk1,a.kode_npk2,a.kode_npk3,mb1.nama as nama_1,mb2.nama as nama_2,mb3.nama as nama_3,mb4.nama as nama_4,a.id_posting as kode_npk4,a.tahun_adj,a.is_approved
                from accounting.jurnal_memorial_heading a
                left join accounting.tperusahaan b on a.kode_pt=b.kode_pt
                left join accounting.master_department c on a.dept=c.dept 
                left join accounting.master_modul d on a.kode_modul=d.kode_modul 
                left join payroll.master_biodata mb1 on a.kode_npk1=mb1.no_npk
                left join payroll.master_biodata mb2 on a.kode_npk2=mb2.no_npk
                left join payroll.master_biodata mb3 on a.kode_npk3=mb3.no_npk
                left join payroll.master_biodata mb4 on a.kode_npk4=mb4.no_npk              
                where 1=1
                ".$where."  ORDER BY a.insert_date desc ".$limitOffset);

        if ($query->num_rows() > 0) {
          return $query->result() ;
        }
        else{ 
          return false;
        }
  } 

  public function model_last_jurnal($site_id,$bulan,$tahun,$jenis_jm){
      $this->db->trans_start();

      $query = $this->db->query("SELECT (CASE WHEN (trim(substring(no_jurnal from 18 for 4)) IS NULL OR trim(substring(no_jurnal from 18 for 4)) = ' ') 
                              THEN '0' ELSE trim(substring(no_jurnal from 18 for 4)) END) AS no_akhir
                              FROM accounting.jurnal_memorial_heading
                              WHERE trim(substring(no_jurnal from 12 for 5)) = '".$site_id."'
                              AND trim(substring(no_jurnal from 9 for 2)) = '".$jenis_jm."'
                              AND CAST(coalesce(
                                (CASE WHEN (trim(substring(no_jurnal from 0 for 5)) IS NULL OR trim(substring(no_jurnal from 0 for 5)) = '') 
                                THEN '0' ELSE trim(substring(no_jurnal from 0 for 5)) 
                                END) ,'0') as integer) = '".$tahun."'
                              AND CAST(coalesce(
                                (CASE WHEN (trim(substring(no_jurnal from 6 for 2)) IS NULL OR trim(substring(no_jurnal from 6 for 2)) = '') 
                                THEN '0' ELSE trim(substring(no_jurnal from 6 for 2)) 
                                END) ,'0') as integer) = '".$bulan."'
                              AND id_posting = '".$this->session->userdata['logged_in']['npk']."'
                              GROUP by no_akhir ORDER BY no_akhir desc LIMIT 1");
      $this->db->trans_complete();

      $json = array();
      foreach ($query->result() as $row) {
          $json[] = array("no_akhir"=>$row->no_akhir);
      }

      $data = array('data'=>$json);
      print json_encode($data);
  }

  public function get_jenis_template($data) {
      $where = "";


      if (isset($data['kode_pt']) && $data['kode_pt'] != '') {
        $where .= "AND kode_pt = '".$data['kode_pt']."'";
      }   
  

      $query = $this->db->query("select * from accounting.jenis_template where 1=1 ".$where);

      if ($query->num_rows() > 0) {
        return $query->result() ;
      }
      else{
        return false;
      }
  }

  public function get_jurnal_template($data) {
      $where = "";
      if (isset($data['kode_pt']) && $data['kode_pt'] != '') {
        $where .= "AND a.kode_pt = '".$data['kode_pt']."'";
      }   
      if (isset($data['kode_template']) && $data['kode_template'] != '') {
        $where .= "AND a.kode_template = '".$data['kode_template']."'";
      }  

      $query = $this->db->query("select a.*,b.nama_perkiraan from accounting.template_jurnal a
                                  left join accounting.setup_kode_perkiraan b on a.kode_pt=b.kode_pt and a.kode_perkiraan=b.kode_perkiraan where 1=1 ".$where);

      if ($query->num_rows() > 0) {
        return $query->result() ;
      }
      else{
        return false;
      }
  }

  public function get_detail_jurnal_memorial($data) {
      $where = "";

      if (isset($data['kode_pt']) && $data['kode_pt'] != '') {
        $where .= "AND a.kode_pt = '".$data['kode_pt']."'";
      }   
      if (isset($data['no_jurnal']) && $data['no_jurnal'] != '') {
        $where .= "AND a.no_jurnal = '".$data['no_jurnal']."'";
      }
      if (isset($data['id_posting']) && $data['id_posting'] != '') {
        $where .= "AND c.id_posting = '".$data['id_posting']."'";
      }
      if (isset($data['sampaiTanggal']) && $data['sampaiTanggal'] != '') {
        $where .= "AND c.tgl_jurnal <= '".$data['sampaiTanggal']."'";
      } 
  

      $query = $this->db->query("select a.*,b.nama_perkiraan,a.flag2 as flagdetail,to_char(a.periode_panen,'DD/MM/YYYY') as periode_panen from accounting.jurnal_memorial_detail a
                                 left join accounting.setup_kode_perkiraan b on a.kode_pt=b.kode_pt  and a.kode_perkiraan=b.kode_perkiraan
                                 left join accounting.jurnal_memorial_heading c on a.no_jurnal=c.no_jurnal
                                 and a.kode_perkiraan=b.kode_perkiraan
                                 where 1=1 ".$where);

      if ($query->num_rows() > 0) {
        return $query->result() ;
      }
      else{
        return false;
      }
  }

  public function insert_jurnal_memorial($data,$dataDetail){
    $this->db->trans_start();
    $sync= $data['sync'];
    if ($sync >= 0){
      $flag=false;
      $awal=$sync;
      $akhir=$sync;
    }else{
      $flag=true;
      $awal=0;
      $akhir=count($dataDetail['kode_account']) - 1;
    }

    //get periode akuntansi
    //$sql2 = $this->list_periode_akuntantsi($data);
    $bulan = $data['bulan'];
    $tahun = $data['tahun'];
    $log_sql = "";
    $this->db->query("delete from accounting.jurnal_memorial_heading where 
                      kode_pt='".$data['site']."' and no_jurnal='".$data['no_jurnal']."'");
    $log_sql .= "<br>".$this->db->last_query();
    $this->db->query("insert into accounting.jurnal_memorial_heading 
                      VALUES
                      ( '".$data['no_jurnal']."',
                        '".$data['site']."',
                        '".$bulan."',
                        '".$tahun."',
                        '101',
                        '".$data['tanggal']."' ,
                        '".$data['noref']."' ,
                        '".$data['keterangan']."' ,
                        false,
                        ".$data['totalDebit']." ,
                        ".$data['totalKredit'].",
                        null,
                        '".$this->session->userdata['logged_in']['npk']."',
                        now(),
                        '2',
                        'JM',
                        '1',
                        '-',
                        '-',
                        '-',
                        '-',
                        now(),
                        now(),
                        '".$data['dept']."',
                        now(),'2','".$data['no_npk1']."','".$data['no_npk2']."','".$data['no_npk3']."','".$data['no_npk4']."','f','".$data['tahun_adj']."','".$data['kode_modul']."')");
    $log_sql .= "<br>".$this->db->last_query();
    

    for ($i = $awal ; $i <= $akhir ; $i++  ){
      if ($dataDetail['kode_account'][$i] !== ''){
        $subtotalDebit = $this->tool_model->getAmount($dataDetail['debit'][$i]);
        $subtotalKredit = $this->tool_model->getAmount($dataDetail['kredit'][$i]);
        $account = str_replace('-','',$dataDetail['kode_account'][$i]);
        $activity = str_replace('-','',$dataDetail['kode_aktivitas'][$i]);
        $last_account = str_replace('-','',$dataDetail['last_kode_account'][$i]);
        $last_lokasi = $dataDetail['last_kode_lokasi'][$i];
        if(trim($dataDetail['tm'][$i]) == 'TBM 1'){
          $tm = '-2';
        }else if(trim($dataDetail['tm'][$i]) == 'TBM 2'){
            $tm = '-1';
        }else if(trim($dataDetail['tm'][$i]) == 'TBM 3'){
            $tm = '0';
        }else{
          $tm = preg_replace("/[^0-9]/","",$dataDetail['tm'][$i]);
     
        }
        $this->db->query("delete from accounting.jurnal_memorial_detail
                    where kode_pt='".$data['site']."' and
                    kode_perkiraan='".$last_account."' and
                    kode_lokasi='".$last_lokasi."' and
                    kode_activity='".$activity."'
                    and no_jurnal = '".$data['no_jurnal']."'");
        $log_sql .= "<br>".$this->db->last_query();
        $this->db->query("insert into accounting.jurnal_memorial_detail 
                        values 
                        ('".$data['site']."',
                          '".$data['no_jurnal']."',
                          '101',
                          '".$dataDetail['lokasi'][$i]."',
                          '".$account."',
                          '".$activity."',
                          '".strtoupper($dataDetail['status'][$i])."',
                          '".$subtotalDebit."',
                          '".$subtotalKredit."',
                          '-'
                          ,false,
                          now(),'2','".$tm."','".$dataDetail['bulan_tanam'][$i]."','".$dataDetail['tahun_tanam'][$i]."',now(),
                          ".$this->tool_model->convertNull($dataDetail['periode_panen'][$i]).")");
        $log_sql .= "<br>".$this->db->last_query();
      }
       
    }

      if($data['kode_modul'] == '01') {
          $this->db->query("update spk.bapp_heading set tgl_posting=now(),
                          insert_date=now() where no_bapp='".$data['noref']."'");
      } else if($data['kode_modul'] == '06') {
          $this->db->query("update payroll.deklarasi_dinas_heading set tgl_posting_deklarasi=now(),
                          insert_date=now() where no_deklarasi='".$data['noref']."'");
      } else if($data['kode_modul'] == '14') {
          $this->db->query("update accounting.transaksi_deklarasi_advance set tgl_posting=now(),
                          insert_date=now() where no_transaksi='".$data['noref']."'");
      }

      $data['no_transaksi']  =$data['no_jurnal'];
      $data['modul'] = 'Jurnal Memorial';
      $data['url_doc'] = 'accounting/cetak_jm/'.str_replace('/','_',$data['no_jurnal']);
      $data['table'] = 'accounting.jurnal_memorial_heading';
      $data['field'] = 'no_jurnal';

      $tingkat=1;
      $this->db->query("delete from approval where no_transaksi='".$data['no_jurnal']."'");
      if(trim($data['no_npk1']) !=''){
        $data['no_npk']=$data['no_npk1'];
        $data['tingkat']=$tingkat++;
        $this->tool_model->add_approval($data);
      }
      if(trim($data['no_npk2']) !=''){

        $data['no_npk']=$data['no_npk2'];
        $data['tingkat']=$tingkat++;
        $this->tool_model->add_approval($data);
      }
      if(trim($data['no_npk3']) !=''){

        $data['no_npk']=$data['no_npk3'];
        $data['tingkat']=$tingkat++;
        $this->tool_model->add_approval($data);
      }
      if(trim($data['no_npk4']) !=''){

        $data['no_npk']=$data['no_npk4'];
        $data['tingkat']=$tingkat++;
         $data['send'] = 'true';
        $this->tool_model->add_approval($data);
      }
    //end insert authorisasi
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('Tambah jurnal memorial <br>'.$log_sql );
      return true;
    }
  }

  public function list_periode_akuntantsi($data){
      $where = "";

      if (isset($data['kode_pt']) && $data['kode_pt'] != '') {
        $where .= "AND a.kode_pt = '".$data['kode_pt']."'";
      }   


      $query = $this->db->query("select * from accounting.setup_periode_akuntansi a
                                 where 1=1 ".$where);

      if ($query->num_rows() > 0) {
        return $query->result() ;
      }
      else{
        return false;
      }
  }

  public function update_jm_flag($no_jurnal){
    $this->db->trans_start();    
    $log_sql = "";
    $this->db->query("update accounting.jurnal_memorial_heading set status='1' where no_jurnal='".$no_jurnal."'");
    $log_sql .= "<br>".$this->db->last_query();
    $this->db->query("update accounting.jurnal_memorial_detail set flag2='1' where no_jurnal='".$no_jurnal."'");
    $log_sql .= "<br>".$this->db->last_query();
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('batal Simpan jurnal memorial <br>'.$log_sql);
      return true;
    }
  }

  public function delete_detail_jm($data){
    $this->db->trans_start();
    $where="";
    // if(isset($data['no_jurnal']) && $data['no_jurnal'] !=''){
    //   if (strlen($where) == 0){
    //     $where .=' where ';
    //   }else{
    //     $where .=' and ';
    //   }
    //   $where .="no_jurnal='".$data['no_jurnal']."'";
    // }
    // if(isset($data['kode_account']) && $data['kode_account'] !=''){
    //   // if (strlen($where) == 0){
    //   //   $where .=' where ';
    //   // }else{
    //   //   $where .=' and ';
    //   // }
    //   $where .=" ";
    // }
    $log_sql = "";
    $this->db->query("delete from accounting.jurnal_memorial_detail where no_jurnal='".trim($data['no_jurnal'])."' and kode_perkiraan='".trim($data['kode_account'])."'");
    $log_sql .= "<br>".$this->db->last_query();
     //update total heading
    $qry = $this->db->query("select coalesce(sum(jumlah_debet),0) as jumlah_debet,coalesce(sum(jumlah_kredit),0) as jumlah_kredit 
                             from accounting.jurnal_memorial_detail where no_jurnal = '".trim($data['no_jurnal'])."' ");
    $log_sql .= "<br>".$this->db->last_query();
    $row = $qry->result();
    $jumlah_debet = $row[0]->jumlah_debet; 
    $jumlah_kredit = $row[0]->jumlah_kredit; 

    
    $this->db->query("update accounting.jurnal_memorial_heading 
                    set total_debet=".$jumlah_debet.", total_kredit=".$jumlah_kredit." where no_jurnal='".trim($data['no_jurnal'])."'");
    $log_sql .= "<br>".$this->db->last_query();
  
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {

      return false;
    }else{
      return true;
       $this->master->log('delete detail jurnal memorial '.$log_sql);
      
    }
  }

  public function jmDelete($data){
      $no_jurnal = $data['no_jurnal'];
      $this->db->trans_start();
      $log_sql = "";
      $this->db->query("delete from accounting.jurnal_memorial_heading where no_jurnal='".$no_jurnal."'");
      $log_sql .= "<br>".$this->db->last_query();
      $this->db->query("delete from accounting.jurnal_memorial_detail where no_jurnal='".$no_jurnal."'");
      $log_sql .= "<br>".$this->db->last_query();
      $this->db->query("update accounting.transaksi_pp_heading set tgl_posting = null , flag='f' where no_transaksi='".$data['noref']."'");
      $log_sql .= "<br>".$this->db->last_query();
      $this->db->query("update inventory.transaksi_fkb_heading set tgl_posting = null where no_fkb='".$data['noref']."'");
      $log_sql .= "<br>".$this->db->last_query();

      if($data['modul'] == '01') {
          $this->db->query("update spk.bapp_heading set tgl_posting=null,
                            insert_date=now() where trim(no_bapp)='".trim($data['noref'])."'");
          $log_sql .= "<br>".$this->db->last_query();
      } else if($data['modul'] == '06') {
          $this->db->query("update payroll.deklarasi_dinas_heading set tgl_posting_deklarasi=null,
                            insert_date=now() where no_deklarasi='".$data['noref']."'");
          $log_sql .= "<br>".$this->db->last_query();
      } else if($data['modul'] == '14') {
          $this->db->query("update accounting.transaksi_deklarasi_advance set tgl_posting=null,
                            insert_date=now() where no_transaksi='".$data['noref']."'");
          $log_sql .= "<br>".$this->db->last_query();
      }
        
      //delete approval
      $this->tool_model->delete_approval($no_jurnal);
    
      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
        $this->master->log('delete jurnal memorial heading <br>'.$log_sql);
        return true;
      }
  }

  public function posting_jm($data,$dataDetail,&$status='',&$no_trans=''){
      $this->db->trans_start();
      $where="";
      if(isset($data['kode_pt']) && $data['kode_pt'] !=''){
        $where .="and  a.kode_pt='".$data['kode_pt']."'";
      }
      if(isset($data['no_jurnal']) && $data['no_jurnal'] !=''){
        $where .="and  a.no_jurnal='".$data['no_jurnal']."'";
      }


      if(isset($data['bulan']) && $data['bulan'] !=''){

        $where .="and c.bulan = '".$data['bulan']."'";
      }
      if(isset($data['tahun']) && $data['tahun'] !=''){

        $where .="and c.tahun = '".$data['tahun']."'";
      }
      if(isset($data['sampaiTanggal']) && $data['sampaiTanggal'] !=''){

        $where .="and c.tgl_jurnal <= '".$data['sampaiTanggal']."'";
      }

      if(isset($data['jenis']) && $data['jenis'] !=''){

        $where .="and  a.jenis = '".$data['jenis']."'";
      }
      if(isset($data['id_posting']) && $data['id_posting'] !=''){

        $where .="and  c.id_posting = '".$data['id_posting']."'";
      }

      if (isset($data['jenis_jm']) &&  $data['jenis_jm'] != ""){
        $where .= "and a.no_jurnal like '%".trim($data['jenis_jm'])."%'";
      }else{
        $data['site']= $data['kode_pt'];
        $periode = $this->accounting_model->get_periode_akuntansi($data);
        $data['tahun'] = $periode[0]->tahun;
        $data['bulan'] = $periode[0]->bulan;
        $where .= "and a.no_jurnal not like '%JA%'";
      }
      
      // if(isset($dataDetail) && count($dataDetail) > '1'){

      //   $arrayTxt = implode( "','", $dataDetail['kode_account']);
      //   $kode = str_replace('-','',$arrayTxt);
      //   $where .="and a.kode_perkiraan in ('".$kode."')";
      // }
      //ambil  periode akuntansi
     

      $not_save=0;
      $not_balance=0;
      $sql = $this->db->query("select a.no_jurnal,c.bulan,c.tahun,a.kode_perkiraan,a.kode_pt,
                              a.lokasi, a.status as sts,
                              b.status as sts_sk,a.jumlah_debet,a.jumlah_kredit ,a.lokasi,c.flag,c.status as
                              status_simpan,d.saldo_akhir ,d.bsaldo_akhir as budget ,b.nama_perkiraan,c.id_posting,c.status,y.total_debet,y.total_kredit,c.is_approved,e.is_approved as approved_jd,c.no_referensi
                              from accounting.jurnal_memorial_detail a 
                              left join accounting.setup_kode_perkiraan b 
                              on a.kode_pt=b.kode_pt and a.kode_perkiraan=b.kode_perkiraan
                              left join accounting.jurnal_memorial_heading c on a.no_jurnal=c.no_jurnal
                              left join accounting.transaksi_transfer_dana e on trim(c.no_referensi) = trim(e.no_transaksi) 
                              left join accounting.saldo_kode_perkiraan d on a.kode_perkiraan=d.kode_perkiraan and a.kode_pt=d.kode_pt and d.bulan='".$data['bulan']."' and d.tahun='".$data['tahun']."'
                              left join (select x.no_jurnal, sum(x.jumlah_debet) as total_debet,sum(x.jumlah_kredit) as total_kredit from accounting.jurnal_memorial_detail x group by no_jurnal) y on a.no_jurnal=y.no_jurnal 
                              where c.flag=false
                              ".$where);
      $not_approved=0;
      foreach($sql->result() as $row){
        $sum_debet=0;
        $sum_kredit=0;
        $is_save = $row->status;
        $id_posting = $row->id_posting;
        $is_approved = $row->is_approved;
        $is_approved_dana = $row->approved_jd;
        $no_referensi = $row->no_referensi;
        
        if ($is_save != '2')  {
           $not_save +=1;
           $no_trans .=$row->no_jurnal."<br>"; 
        }else if($not_save == 0){
          //di comment karena approval JM belum jalan
           //$jm_manual = strpos($row->no_jurnal, 'JM');
           $jm_dana = strpos($row->no_jurnal, 'JD');
          if(($is_approved_dana != 't' && is_numeric($id_posting) && $jm_dana)){
             $not_approved +=1;
             $no_trans .= 'Transaksi transfer dana dengan nomor '.$row->no_jurnal."<br>"; 
           }else{
              $flag = $row->flag;
              $status = $row->status_simpan;
              $no_jurnal=$row->no_jurnal;
              $kode_pt = $row->kode_pt;
              // $bulan=$row->bulan;
              // $tahun = $row->tahun;
              $kode_perkiraan = $row->kode_perkiraan;
              $jumlah_debet = $row->jumlah_debet;
              $jumlah_kredit = $row->jumlah_kredit;
              $lokasi = $row->lokasi;
              $sts = $row->sts;
              $sts_sk = $row->sts_sk;
              if(trim(strtoupper($sts)) <> trim(strtoupper($sts_sk))){
                $total = ($jumlah_debet + $jumlah_kredit) *-1;
              }else{
                $total = $jumlah_debet + $jumlah_kredit;
              }

              if ($row->total_debet != $row->total_kredit) {
                $not_balance +=1;
                $no_trans = $no_jurnal."<br>";
              }else if($not_balance == 0){
                $posted = $this->insertSaldoPerkiraan($total, $data['tahun'], $data['bulan'],$kode_perkiraan,$kode_pt,$lokasi);
                if($posted){
                  $this->db->query("update accounting.jurnal_memorial_heading set flag='t' where no_jurnal='".$no_jurnal."'");
                  $this->db->query("update accounting.jurnal_memorial_heading set bulan='". $data['bulan']."' 
                              , tahun='". $data['tahun']."', tgl_posting=now() where no_jurnal='".$no_jurnal."' ");
                  //update transaksi dana apabila JM dari transaksi transfer dana
                  $this->db->query("update accounting.transaksi_transfer_dana set tgl_posting=now() where no_transaksi='".$no_referensi."'");
                }

                $budget = $row->budget;
                $saldo_akhir = $row->saldo_akhir + $total;
              }


              // if( ($saldo_akhir > $budget) && ($budget !=0) ){
              //   // Add user data in session
              //   $session = session_id();
              //   $sql = $this->db->query("select message from session_msg where message like '%".$row->kode_perkiraan."%' and session_id='".$session."'");
              //   if($sql->num_rows() ==0){
              //      $this->db->query("insert into session_msg values  ('".$session."','".trim($row->nama_perkiraan)."(".$row->kode_perkiraan.") melebihi budget')");  
              //   }            
              // }
            }

          }             
      }  


      if ($not_save > 0 ){
        $status='not_save';
        return false;
      }else if ($not_balance > 0 ){
        $status='not_balance';
        return false;
      }elseif ($not_approved > 0 ){
        $status='waiting_approval';
        return false;
      }

      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
         $this->master->log('Posting jurnal memorial');
        return true;
      }
  }

  public function insertSaldoPerkiraan($total,$tahun,$bulan,$kode_perkiraan,$kode_pt,$lokasi){
      $this->db->trans_start();
      // //update level 5


          $this->db->query("update accounting.saldo_kode_perkiraan 
                            set jumlah= coalesce(jumlah,0) + (".$total."),
                            saldo_akhir = saldo_awal + (".$total.") + jumlah,
                            insert_date=now()
                            where kode_pt='".$kode_pt."' and
                            tahun='".$tahun."'  and
                            bulan='".$bulan."' and
                            kode_perkiraan='".trim($kode_perkiraan)."' ");

          // //update level 4
          $level4 = substr($kode_perkiraan,0,6)."00";

          $this->db->query("update accounting.saldo_kode_perkiraan
                             set jumlah= jumlah + (".$total."),
                            saldo_akhir = saldo_awal + (".$total.") + jumlah,
                            insert_date=now()
                            where kode_pt='".$kode_pt."' and
                            tahun='".$tahun."'  and
                            bulan='".$bulan."' and
                            kode_perkiraan='".trim($level4)."'");

          // //update level 3
          $level3 = substr($kode_perkiraan,0,4)."0000";
    
          $this->db->query("update accounting.saldo_kode_perkiraan
                       set jumlah= jumlah + (".$total."),
                      saldo_akhir = saldo_awal + (".$total.") + jumlah,
                      insert_date=now()
                      where kode_pt='".$kode_pt."' and
                      tahun='".$tahun."'  and
                      bulan='".$bulan."' and
                      kode_perkiraan='".trim($level3)."'");

          // //update level 2
          $level2 = substr($kode_perkiraan,0,2)."000000";
      
           $this->db->query("update accounting.saldo_kode_perkiraan
                         set jumlah= jumlah + (".$total."),
                            saldo_akhir = saldo_awal + (".$total.") + jumlah,
                        insert_date=now()    
                        where kode_pt='".$kode_pt."' and
                        tahun='".$tahun."'  and
                        bulan='".$bulan."' and
                        kode_perkiraan='".trim($level2)."'");

          // //update level 1
          $level1 = substr($kode_perkiraan,0,1)."0000000";
          
          $this->db->query("update accounting.saldo_kode_perkiraan
                        set jumlah= jumlah + (".$total."),
                        saldo_akhir = saldo_awal + (".$total.") + jumlah,
                        insert_date=now()
                        where kode_pt='".$kode_pt."' and
                        tahun='".$tahun."'  and
                        bulan='".$bulan."' and
                        kode_perkiraan='".trim($level1)."'");
      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
        return true;
      }
  }
    
  public function list_saldo_kode_perkiraan($data) {
      $where = "";


      if (isset($data['kode_pt']) && $data['kode_pt'] != '') {
        $where .= "AND a.kode_pt = '".$data['kode_pt']."'";
      }   
      if (isset($data['bulan']) && $data['bulan'] !='') {
        $where .= " AND a.bulan = '".$data['bulan']."'";
      }   
      if (isset($data['tahun']) && $data['bulan'] !='') {
        $where .= " AND a.tahun = '".$data['tahun']."'";
      }  
      if (isset($data['dept']) && $data['dept'] !='') {
        $where .= " AND c.dept = '".$data['dept']."'";
      }   
      if (isset($data['perkiraan']) && $data['perkiraan'] !='') {
        $where .= " AND a.kode_perkiraan like '".$data['perkiraan']."%'";
      }      

      $query = $this->db->query("
                                 SELECT a.kode_perkiraan,a.bsaldo_awal,a.bjumlah,a.bsaldo_akhir ,a.bkoreksi,
                                         b.nama_perkiraan, 
                                         b.status_aktivity 
                                  FROM   accounting.saldo_kode_perkiraan a 
                                         LEFT JOIN accounting.setup_kode_perkiraan b 
                                                ON a.kode_perkiraan = b.kode_perkiraan 
                                                   AND a.kode_pt = b.kode_pt 
                                         LEFT JOIN accounting.setup_kode_activity c on a.kode_perkiraan=c.kode_perkiraan and a.kode_pt=c.kode_pt
                                  WHERE a.level = '5' 
                                          ".$where."
                                  group by  a.kode_perkiraan,a.bsaldo_awal,a.bjumlah,a.bsaldo_akhir ,
                                         b.nama_perkiraan, 
                                         b.status_aktivity,a.bkoreksi 
                                  ORDER  BY a.kode_perkiraan ");

      if ($query->num_rows() > 0) {
        return $query->result() ;
      }
      else{
        return false;
      }
  }

  public function list_saldo_kode_aktivitas($data) {
      $where = "";


      if (isset($data['kode_pt']) && $data['kode_pt'] != '') {
        $where .= "AND a.kode_pt = '".$data['kode_pt']."'";
      }   
      if (isset($data['bulan']) && $data['bulan'] !='') {
        $where .= " AND a.bulan = '".$data['bulan']."'";
      }   
      if (isset($data['tahun']) && $data['bulan'] !='') {
        $where .= " AND a.tahun = '".$data['tahun']."'";
      }   
      if (isset($data['perkiraan']) && $data['perkiraan'] !='') {
        $where .= " AND a.kode_perkiraan = '".$data['perkiraan']."'";
      }   

      if (isset($data['kode_blok']) && $data['kode_blok'] !='') {
        $where .= " AND a.kode_blok = '".$data['kode_blok']."'";
      }      

      $query = $this->db->query("select a.level,a.nama_activity,a.kode_activity,a.status,a.satuan,coalesce(b.jumlah_qb,0) as jumlah_qb,coalesce(b.harga_b,0) as harga_b,coalesce(b.total_b,0) as total_b from 
                                  accounting.setup_kode_activity a
                                  left join accounting.saldo_kode_aktivitas b on a.kode_activity = b.kode_activity 
                                  and a.kode_pt=b.kode_pt and  b.bulan = '".$data['bulan']."' AND b.tahun = '".$data['tahun']."' AND b.kode_blok = '".$data['kode_blok']."'
                                  where 1=1 AND a.kode_pt = '".$data['kode_pt']."' and a.kode_perkiraan = '".$data['perkiraan']."'  
                                  order by a.kode_activity");

      if ($query->num_rows() > 0) {
        return $query->result() ;
      }
      else{
        return false;
      }
  }

  public function posting_saldo_aktivitas($data,$dataDetail,&$total){
    $this->db->trans_start();

      $sql  = $this->db->query("select kode_pt from accounting.saldo_kode_aktivitas");
      if($sql->num_rows() == 0 ){
        $this->create_saldo($data);
      }
          $akhir=count($dataDetail['kode_account']) - 1;

          $grand_total=0;
          for ($i = 0 ; $i <= $akhir ; $i++  ){
            if($dataDetail['status'][$i] == 'D'){
              $qty   = $this->tool_model->getAmount($dataDetail['qty'][$i]);
              $hidden_qty   = $this->tool_model->getAmount($dataDetail['hidden_qty'][$i]);
              $harga = $this->tool_model->getAmount($dataDetail['harga'][$i]);
              $total = $this->tool_model->getAmount($dataDetail['total'][$i]);
              $hidden_total = $this->tool_model->getAmount($dataDetail['hidden_total'][$i]);
              $kode_account = str_replace('-','',$dataDetail['kode_account'][$i]);
              $grand_total +=$total;
              //update level 5
              $this->db->query("update accounting.saldo_kode_aktivitas
                                set total_b= ".$total.",
                                harga_b= ".$harga.",
                                jumlah_qb= ".$qty.",
                                flag_budget='2',
                                insert_date=now()
                                where kode_pt='".$data['kode_pt']."' and
                                tahun='".$data['tahun']."'  and
                                bulan='".$data['bulan']."' and
                                kode_activity='".$kode_account."' and kode_blok='".$data['kode_blok']."'");
              
              // //update level 4
              $level4 = substr($kode_account,0,7)."00";

              $this->db->query("update accounting.saldo_kode_aktivitas
                                set total_b= total_b + ".$total." - ".$hidden_total.",
                                jumlah_qb = jumlah_qb + ".$qty." - ".$hidden_qty.",
                                insert_date=now()
                                where kode_pt='".$data['kode_pt']."' and
                                tahun='".$data['tahun']."'  and
                                bulan='".$data['bulan']."' and
                                kode_activity='".$level4."' and kode_blok='".$data['kode_blok']."'");

              // //update level 3
              $level3 = substr($kode_account,0,5)."0000";
        
              $this->db->query("update accounting.saldo_kode_aktivitas
                                set total_b= total_b + ".$total." - ".$hidden_total.",
                                jumlah_qb = jumlah_qb + ".$qty." - ".$hidden_qty.",
                                insert_date=now()
                                where kode_pt='".$data['kode_pt']."' and
                                tahun='".$data['tahun']."'  and
                                bulan='".$data['bulan']."' and
                                kode_activity='".$level3."' and kode_blok='".$data['kode_blok']."'");

              // //update level 2
              $level2 = substr($kode_account,0,3)."000000";
          
               $this->db->query("update accounting.saldo_kode_aktivitas
                                set total_b= total_b + ".$total." - ".$hidden_total.",
                                jumlah_qb = jumlah_qb + ".$qty." - ".$hidden_qty.",
                                insert_date=now()
                                where kode_pt='".$data['kode_pt']."' and
                                tahun='".$data['tahun']."'  and
                                bulan='".$data['bulan']."' and
                                kode_activity='".$level2."' and kode_blok='".$data['kode_blok']."' ");

              // //update level 1
              $level1 = substr($kode_account,0,1)."00000000";
              
              $this->db->query("update accounting.saldo_kode_aktivitas
                                set total_b= total_b + ".$total." - ".$hidden_total.",
                                jumlah_qb = jumlah_qb + ".$qty." - ".$hidden_qty.",
                                insert_date=now()
                                where kode_pt='".$data['kode_pt']."' and
                                tahun='".$data['tahun']."'  and
                                bulan='".$data['bulan']."' and
                                kode_activity='".$level1."' and kode_blok='".$data['kode_blok']."'");
          
           }   
        }

        $sqlx = $this->db->query("select sum(total_b) as total from accounting.saldo_kode_aktivitas where  kode_pt='".$data['kode_pt']."' and
                                tahun='".$data['tahun']."'  and
                                bulan='".$data['bulan']."' and
                                 kode_perkiraan='".str_replace('-','',$data['perkiraan'])."' and status='D' ");

        $rowx = $sqlx->result();
        $total = $rowx[0]->total;
        $this->db->query("update accounting.saldo_kode_perkiraan
                                set bsaldo_awal= ".$total.",
                                bsaldo_akhir= bkoreksi + (".$total."),
                                insert_date=now()
                                where kode_pt='".$data['kode_pt']."' and
                                tahun='".$data['tahun']."'  and
                                bulan='".$data['bulan']."' and
                                kode_perkiraan='".str_replace('-','',$data['perkiraan'])."' ");

      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
        return true;
      }
    }

    public function create_saldo($data){
      $this->db->trans_start();
      $sql = $this->db->query("select * from accounting.setup_bulan");
      foreach ($sql->result() as $row) {

           //kode aktivitas
          // $qry = $this->db->query("select * from accounting.saldo_kode_aktivitas where 
          //                      kode_pt = '".$data['kode_pt']."' and tahun = '".$data['tahun']."' 
          //                      and  bulan = '".$row->bulan."' ");

          // if ($qry->num_rows() <= 0) {
            $this->db->query("INSERT INTO accounting.saldo_kode_aktivitas
                        ( BULAN, KODE_PT, TAHUN, KODE_PERKIRAAN, KODE_ACTIVITY, LEVEL, STATUS,KODE_BLOK )
                        SELECT '".$row->bulan."', '".$data['kode_pt']."', 
                        '".$data['tahun']."', a.KODE_PERKIRAAN, a.KODE_ACTIVITY, a.LEVEL, a.STATUS,b.kode_blok                       
                        FROM accounting.setup_kode_activity a
                         left join (select kode_pt,kode_blok from landclearing.master_blok where kode_pt='".$data['kode_pt']."' group by kode_pt,kode_blok ) b on a.kode_pt=b.kode_pt 
                        WHERE a.KODE_PT='".$data['kode_pt']."' 
                        AND a.kode_activity not in (select  kode_activity  FROM accounting.saldo_kode_aktivitas where bulan = '".$row->bulan."'
                                                                                                                            AND tahun = '".$data['tahun']."'
                                                                                                                            AND kode_pt = '".$data['kode_pt']."' and kode_blok = b.kode_blok )
                        ");
         // }

       

        // //kode perkiraan
        // $sql2 = $this->db->query("select * from accounting.SALDO_KODE_PERKIRAAN where 
        //                        kode_pt = '".$data['kode_pt']."' and tahun = '".$data['tahun']."' 
        //                        and  bulan = '".$row->bulan."'");

        // if ($sql2->num_rows() <= 0) {
            $this->db->query("INSERT INTO accounting.SALDO_KODE_PERKIRAAN 
                          ( BULAN, KODE_PT, TAHUN, KODE_PERKIRAAN, LOKASI, LEVEL )
                          SELECT '".$row->bulan."', '".$data['kode_pt']."', '".$data['tahun']."'
                          , a.KODE_PERKIRAAN, a.LOKASI, a.LEVEL
                          FROM  accounting.SETUP_KODE_PERKIRAAN a
                          WHERE a.KODE_PT='".$data['kode_pt']."'
                          AND a.kode_perkiraan not in (select  kode_perkiraan  FROM accounting.saldo_kode_perkiraan where bulan = '".$row->bulan."'
                                                                                                                            AND tahun = '".$data['tahun']."'
                                                                                                                            AND kode_pt = '".$data['kode_pt']."' )
                          ");
        //}

      }     
      
     
      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
        return true;
      }
    }

    public function budget_posting($data){
      $this->db->trans_start();
      $sql = $this->db->query("select bsaldo_awal,kode_perkiraan from accounting.saldo_kode_perkiraan where 
                               kode_pt = '".$data['kode_pt']."' and tahun = '".$data['tahun']."' 
                               and  bulan = '".$data['bulan']."' and bsaldo_awal <> '0' and level='5'");

      foreach($sql->result() as $row){
        $bsaldo_awal=$row->bsaldo_awal;
        $kode_account = $row->kode_perkiraan;
        //update level 4
              $level4 = substr($kode_account,0,6)."00";

              $this->db->query("update accounting.saldo_kode_perkiraan
                                set bsaldo_awal = bsaldo_awal + '".$bsaldo_awal."',
                                bsaldo_akhir = bsaldo_awal + '".$bsaldo_awal."' + bjumlah,
                                insert_date=now(),
                                flag_budget='1'
                                where kode_pt='".$data['kode_pt']."' and
                                tahun='".$data['tahun']."'  and
                                bulan='".$data['bulan']."' and
                                kode_perkiraan='".$level4."'");

              // //update level 3
              $level3 = substr($kode_account,0,4)."0000";
        
              $this->db->query("update accounting.saldo_kode_perkiraan
                          set bsaldo_awal = bsaldo_awal + '".$bsaldo_awal."',
                          bsaldo_akhir = bsaldo_awal + '".$bsaldo_awal."' + bjumlah,
                          insert_date=now(),
                            flag_budget='1'
                          where kode_pt='".$data['kode_pt']."' and
                          tahun='".$data['tahun']."'  and
                          bulan='".$data['bulan']."' and
                          kode_perkiraan='".$level3."'");

              // //update level 2
              $level2 = substr($kode_account,0,2)."000000";
          
               $this->db->query("update accounting.saldo_kode_perkiraan
                            set bsaldo_awal = bsaldo_awal + '".$bsaldo_awal."',
                            bsaldo_akhir = bsaldo_awal + '".$bsaldo_awal."' + bjumlah,
                            insert_date=now(),
                            flag_budget='1'
                            where kode_pt='".$data['kode_pt']."' and
                            tahun='".$data['tahun']."'  and
                            bulan='".$data['bulan']."' and
                            kode_perkiraan='".$level2."'");

              // //update level 1
              $level1 = substr($kode_account,0,1)."0000000";
              
              $this->db->query("update accounting.saldo_kode_perkiraan
                            set bsaldo_awal = bsaldo_awal + '".$bsaldo_awal."',
                            bsaldo_akhir = bsaldo_awal + '".$bsaldo_awal."' + bjumlah,
                            insert_date=now(),
                            flag_budget='1'
                            where kode_pt='".$data['kode_pt']."' and
                            tahun='".$data['tahun']."'  and
                            bulan='".$data['bulan']."' and
                            kode_perkiraan='".$level1."'");
      }
      //update flag
       $this->db->query("update accounting.saldo_kode_perkiraan
                            set
                            insert_date=now(),
                            flag_budget='t'
                            where kode_pt='".$data['kode_pt']."' and
                            tahun='".$data['tahun']."'  and
                            bulan='".$data['bulan']."'");
       //update flag
       $this->db->query("update accounting.saldo_kode_aktivitas
                            set
                            insert_date=now(),
                            flag_budget='2'
                            where kode_pt='".$data['kode_pt']."' and
                            tahun='".$data['tahun']."'  and
                            bulan='".$data['bulan']."'");

      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
        return true;
      }
    }

  public function budget_reverse($data){
    $this->db->trans_start();     
    $sql = $this->db->query("select bsaldo_awal,kode_perkiraan from accounting.saldo_kode_perkiraan where 
                               kode_pt = '".$data['kode_pt']."' and tahun = '".$data['tahun']."' 
                               and  bulan = '".$data['bulan']."' and bsaldo_awal <> '0' and level='5'");

      foreach($sql->result() as $row){
        $bsaldo_awal=$row->bsaldo_awal;
        $kode_account = $row->kode_perkiraan;
        //update level 4
              $level4 = substr($kode_account,0,6)."00";

              $this->db->query("update accounting.saldo_kode_perkiraan
                                set bsaldo_awal = bsaldo_awal - '".$bsaldo_awal."',
                                bsaldo_akhir = bsaldo_awal - '".$bsaldo_awal."' + bjumlah,
                                insert_date=now(),
                                flag_budget='1'
                                where kode_pt='".$data['kode_pt']."' and
                                tahun='".$data['tahun']."'  and
                                bulan='".$data['bulan']."' and
                                kode_perkiraan='".$level4."'");

              // //update level 3
              $level3 = substr($kode_account,0,4)."0000";
        
              $this->db->query("update accounting.saldo_kode_perkiraan
                          set bsaldo_awal = bsaldo_awal - '".$bsaldo_awal."',
                          bsaldo_akhir = bsaldo_awal - '".$bsaldo_awal."' + bjumlah,
                          insert_date=now(),
                            flag_budget='1'
                          where kode_pt='".$data['kode_pt']."' and
                          tahun='".$data['tahun']."'  and
                          bulan='".$data['bulan']."' and
                          kode_perkiraan='".$level3."'");

              // //update level 2
              $level2 = substr($kode_account,0,2)."000000";
          
               $this->db->query("update accounting.saldo_kode_perkiraan
                            set bsaldo_awal = bsaldo_awal - '".$bsaldo_awal."',
                            bsaldo_akhir = bsaldo_awal - '".$bsaldo_awal."' + bjumlah,
                            insert_date=now(),
                            flag_budget='1'
                            where kode_pt='".$data['kode_pt']."' and
                            tahun='".$data['tahun']."'  and
                            bulan='".$data['bulan']."' and
                            kode_perkiraan='".$level2."'");

              // //update level 1
              $level1 = substr($kode_account,0,1)."0000000";
              
              $this->db->query("update accounting.saldo_kode_perkiraan
                            set bsaldo_awal = bsaldo_awal - '".$bsaldo_awal."',
                            bsaldo_akhir = bsaldo_awal - '".$bsaldo_awal."' + bjumlah,
                            insert_date=now(),
                            flag_budget='1'
                            where kode_pt='".$data['kode_pt']."' and
                            tahun='".$data['tahun']."'  and
                            bulan='".$data['bulan']."' and
                            kode_perkiraan='".$level1."'");
      }
    //update id posting
    $this->db->query("update accounting.saldo_kode_perkiraan
                      set flag_budget='f',
                      insert_date=now()
                      where kode_pt='".$data['kode_pt']."' and
                      tahun='".$data['tahun']."' and
                      bulan='".$data['bulan']."'");

    //update flag
       $this->db->query("update accounting.saldo_kode_aktivitas
                            set
                            insert_date=now(),
                            flag_budget='1'
                            where kode_pt='".$data['kode_pt']."' and
                            tahun='".$data['tahun']."'  and
                            bulan='".$data['bulan']."'");
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('reverse budget');
      return true;
    }
  }

  //pragma mark bpu
  public function model_last_voucher($param){
    $this->db->trans_start();
    $query = $this->db->query("SELECT (CASE WHEN (trim(substring(no_transaksi from 18 for 4)) IS NULL OR trim(substring(no_transaksi from 18 for 4)) = ' ') 
                              THEN '0' ELSE trim(substring(no_transaksi from 18 for 4)) END) AS no_akhir
                              FROM accounting.transaksi_pp_heading
                              WHERE trim(substring(no_transaksi from 12 for 5)) = '".$param['site']."'
                              AND trim(substring(no_transaksi from 9 for 2)) = 'PP'
                              AND CAST(coalesce(
                                (CASE WHEN (trim(substring(no_transaksi from 0 for 5)) IS NULL OR trim(substring(no_transaksi from 0 for 5)) = '') 
                                THEN '0' ELSE trim(substring(no_transaksi from 0 for 5)) 
                                END) ,'0') as integer) = '".$param['year']."'
                              AND CAST(coalesce(
                                (CASE WHEN (trim(substring(no_transaksi from 6 for 2)) IS NULL OR trim(substring(no_transaksi from 6 for 2)) = '') 
                                THEN '0' ELSE trim(substring(no_transaksi from 6 for 2)) 
                                END) ,'0') as integer) = '".$param['month']."'
                              AND id_posting = '".$this->session->userdata['logged_in']['npk']."'
                              GROUP by no_akhir ORDER BY no_akhir desc LIMIT 1");
    $this->db->trans_complete();
    return $query->result();
  }

  public function model_setup_pp($param){
    $query = $this->db->query("SELECT kode_transaksi, nama_transaksi 
                              FROM accounting.setup_pp
                              WHERE kode_transaksi = ?",array($param['status']));
    return $query->result() ;
  }

  public function model_kdvc_detail($param){
    $query = $this->db->query("SELECT no_transaksi, keterangan, abs(total) as total 
                              FROM accounting.transaksi_voucher_heading a
                              WHERE a.status_trx='1' and kode_pt = ? 
                              AND flag = FALSE
                              AND status_transaksi = ?
                              and is_approved='t'
                              AND status = '2'",array($param['site'],$param['status']));
    return $query->result() ;
  }

  public function model_proses_detail_bukti_pengeluaran($param){
    $this->db->trans_start();
    $log_sql = "";
    $query1 = $this->db->query("DELETE FROM accounting.transaksi_pp_heading 
                                WHERE kode_pt = ?
                                AND no_transaksi = ?",
                                array($param['site'],
                                $param['no_transaksi']));
    $log_sql .= "<br>".$this->db->last_query();
    $query2 = $this->db->query("DELETE FROM accounting.transaksi_pp_detail 
                                WHERE kode_pt = ?
                                AND no_transaksi = ?",
                                array($param['site'],
                                $param['no_transaksi']));
    $log_sql .= "<br>".$this->db->last_query();
    $query3 = $this->db->query("INSERT INTO accounting.transaksi_pp_heading 
                                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,'1','0',NULL,?,'-',?,?,?,?,?,?,?)",
                                array(
                                $param['site'],
                                $param['no_transaksi'],
                                $param['date1'],
                                null,
                                $param['status_trans'],
                                $param['jenis_trans'],
                                $param['lokasi'],
                                str_replace("-","",$param['kdAkt']),
                                str_replace("-","",$param['kdPrk']),
                                $param['keterangan'],
                                $this->tool_model->getAmount($param['total']),
                                '2',
                                $this->session->userdata['logged_in']['npk'],
                                $param['dept'],'now()',$param['no_npk1'],$param['no_npk2'],$param['no_npk3'],$param['no_npk4'],$param['no_npk5']));
    $log_sql .= "<br>".$this->db->last_query();
    for($i = 0; $i<count($param['kode']) ; $i++){
      $todelete = "";
      $param['jum'] = $this->tool_model->getAmount($param['jumlah'][$i]);
      $query4 = $this->db->query("INSERT INTO accounting.transaksi_pp_detail
                                  VALUES (?,?,?,?,?,?,'-','2')",
                                  array(
                                  $param['site'],
                                  $param['no_transaksi'],
                                  $param['kode'][$i],
                                  str_replace("-","",$param['kdPrk']),
                                  $param['status_trans'],
                                  $param['jum']));
      $log_sql .= "<br>".$this->db->last_query();
      if ($param['kode'][$i] != $param['last_data'][$i]) {
        $todelete = $param['last_data'][$i];
      }else{
        $todelete = $param['kode'][$i];
      }

      $query5 = $this->db->query("UPDATE accounting.transaksi_voucher_heading
                                  SET flag = 't',
                                  tgl_posting = NULL
                                  WHERE kode_pt = ?
                                  AND no_transaksi = ?",
                                  array(
                                  $param['site'],
                                  $todelete));
      $log_sql .= "<br>".$this->db->last_query();
      $query6 = $this->db->query("UPDATE accounting.transaksi_voucher_heading
                                  SET flag = 't',
                                  tgl_posting = now()
                                  WHERE kode_pt = ?
                                  AND no_transaksi = ?",
                                  array(
                                  $param['site'],
                                  $param['kode'][$i]));
      $log_sql .= "<br>".$this->db->last_query();
      // update  approval
      $this->db->query("update approval set tgl_posting = null where no_transaksi='".trim($todelete)."' ");
      $log_sql .= "<br>".$this->db->last_query();
      $this->db->query("update approval set tgl_posting =now() where no_transaksi='".trim($param['kode'][$i])."' ");
      $log_sql .= "<br>".$this->db->last_query();
     
   

      $container = $param['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : trans bukti pengeluaran | '.
      'data : '.$container;
      $this->master->log($string."<br>".$log_sql);
    }


   //insert authorisasi
      $data['site'] = $param['site'];
      if($param['status_trans'] =='1'){
        $data['modul'] = 'Bukti Penerimaan Uang';
      }else{
        $data['modul'] = 'Bukti Pengeluaran Uang';
      }
      
      $data['no_transaksi']  =$param['no_transaksi'];
      $data['url_doc'] = 'accounting/cetak_bukti_pengeluaran/?is_report=no&input-site-id='.$param['site'].'&nomer-id='.$param['no_transaksi'].'&bagian-id='.$param['dept'].'&optionStatus='.$param['status_trans'].'&trans-id=1&tipe=1';
      $data['table'] = 'accounting.transaksi_pp_heading';
      $data['field'] = 'no_transaksi';

      $tingkat=1;
      $this->db->query("delete from approval where no_transaksi='".$data['no_transaksi']."'");
      if(trim($param['no_npk1']) !=''){
        $data['no_npk']=$param['no_npk1'];
        $data['tingkat']=$tingkat++;
        $this->tool_model->add_approval($data);
      }
      if(trim($param['no_npk2']) !=''){

        $data['no_npk']=$param['no_npk2'];
        $data['tingkat']=$tingkat++;
        $this->tool_model->add_approval($data);
      }
      if(trim($param['no_npk3']) !=''){

        $data['no_npk']=$param['no_npk3'];
        $data['tingkat']=$tingkat++;
        $this->tool_model->add_approval($data);
      }
      if(trim($param['no_npk4']) !=''){

        $data['no_npk']=$param['no_npk4'];
        $data['tingkat']=$tingkat++;
         
        $this->tool_model->add_approval($data);
      }
     if(trim($param['no_npk5']) !=''){
      $data['no_npk']=$param['no_npk5'];
      $data['tingkat']=$tingkat++;
      $data['send'] = 'true';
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

  public function model_insert_detail_bukti_pengeluaran($param,&$status){
    $container = "";
    $this->db->trans_start();
    $log_sql = "";
    $query1 = $this->db->query("DELETE FROM accounting.transaksi_pp_heading 
                                WHERE kode_pt = ?
                                AND no_transaksi = ?",
                                array($param['site'],
                                $param['no_transaksi']));
    $log_sql .= "<br>".$this->db->last_query();

    $query2 = $this->db->query("INSERT INTO accounting.transaksi_pp_heading 
                                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,'1','0',NULL,?,'-',?,?,?,?,?,?,?)",
                                array(
                                $param['site'],
                                $param['no_transaksi'],
                                $param['date1'],
                                null,
                                $param['status_trans'],
                                $param['jenis_trans'],
                                $param['lokasi'],
                                str_replace("-","",$param['kdAkt']),
                                str_replace("-","",$param['kdPrk']),
                                $param['keterangan'],
                                $this->tool_model->getAmount($param['total']),
                                '1',
                                $this->session->userdata['logged_in']['npk'],
                                $param['dept']),$param['no_npk2'],$param['no_npk3'],$param['no_npk4'],$param['no_npk5']);
    $log_sql .= "<br>".$this->db->last_query();
    for($i = 0; $i<count($param['kode']) ; $i++){
      $todelete = "";
      if ($param['kode'][$i] != $param['last_data'][$i]) {
        $todelete = $param['last_data'][$i];
      }else{
        $todelete = $param['kode'][$i];
      }

      $param['jum'] = $this->tool_model->getAmount($param['jumlah'][$i]);
      $query3 = $this->db->query("DELETE FROM accounting.transaksi_pp_detail 
                                WHERE kode_pt = ?
                                AND no_transaksi = ?
                                AND no_faktur = ?",
                                array($param['site'],
                                $param['no_transaksi'],
                                $todelete));
      $log_sql .= "<br>".$this->db->last_query();
      $query4 = $this->db->query("INSERT INTO accounting.transaksi_pp_detail
                                  VALUES (?,?,?,?,?,?,'-','2')",
                                  array(
                                  $param['site'],
                                  $param['no_transaksi'],
                                  $param['kode'][$i],
                                  str_replace("-","",$param['kdPrk']),
                                  $param['status_trans'],
                                  $param['jum']));
      $log_sql .= "<br>".$this->db->last_query();
      $query5 = $this->db->query("UPDATE accounting.transaksi_voucher_heading
                                  SET status = '2',
                                  tgl_posting = NULL
                                  WHERE kode_pt = ?
                                  AND no_transaksi = ?",
                                  array(
                                  $param['site'],
                                  $todelete));
      $log_sql .= "<br>".$this->db->last_query();
      $query6 = $this->db->query("UPDATE accounting.transaksi_voucher_heading
                                  SET status = '2',
                                  tgl_posting = now()
                                  WHERE kode_pt = ?
                                  AND no_transaksi = ?",
                                  array(
                                  $param['site'],
                                  $param['kode'][$i]));
      $log_sql .= "<br>".$this->db->last_query();
      // update  approval
      $this->db->query("update approval set tgl_posting = null where no_transaksi='".$todelete."' ");
      $log_sql .= "<br>".$this->db->last_query();
      $this->db->query("update approval set tgl_posting =now() where no_transaksi='".$param['kode'][$i]."' ");
      $log_sql .= "<br>".$this->db->last_query();
      
   
      $container = $param['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : trans bukti pengeluaran | '.
      'data : '.$container;
      $this->master->log($string."<br>".$log_sql);
    }

     //insert authorisasi
      $data['site'] = $param['site'];
      if($param['status_trans'] =='1'){
        $data['modul'] = 'Bukti Penerimaan Uang';
      }else{
        $data['modul'] = 'Bukti Pengeluaran Uang';
      }
      
      $data['no_transaksi']  =$param['no_transaksi'];
      $data['url_doc'] = 'accounting/cetak_bukti_pengeluaran/?is_report=no&input-site-id='.$param['site'].'&nomer-id='.$param['no_transaksi'].'&bagian-id='.$param['dept'].'&optionStatus='.$param['status_trans'].'&trans-id=1&tipe=1';
      $data['table'] = 'accounting.transaksi_pp_heading';
      $data['field'] = 'no_transaksi';

      $tingkat=1;
      $this->db->query("delete from approval where no_transaksi='".$data['no_transaksi']."'");
      if(trim($param['no_npk1']) !=''){
        $data['no_npk']=$param['no_npk1'];
        $data['tingkat']=$tingkat++;
        $this->tool_model->add_approval($data);
      }
      if(trim($param['no_npk2']) !=''){

        $data['no_npk']=$param['no_npk2'];
        $data['tingkat']=$tingkat++;
        $this->tool_model->add_approval($data);
      }
      if(trim($param['no_npk3']) !=''){

        $data['no_npk']=$param['no_npk3'];
        $data['tingkat']=$tingkat++;
        $this->tool_model->add_approval($data);
      }
      if(trim($param['no_npk4']) !=''){

        $data['no_npk']=$param['no_npk4'];
        $data['tingkat']=$tingkat++;
        $this->tool_model->add_approval($data);
      }
     if(trim($param['no_npk5']) !=''){
      $data['no_npk']=$param['no_npk5'];
      $data['tingkat']=$tingkat++;
      $data['send'] = 'true';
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

  public function model_update_detail_bukti_pengeluaran($param){
    //insert detail & header
    $this->db->trans_start();
    $query1 = $this->db->query("UPDATE accounting.transaksi_pp_heading 
                                SET status = '1'
                                WHERE kode_pt = ?
                                AND no_transaksi = ?",
                                array($param['site'],
                                $param['no_transaksi']));

    for($i = 0; $i<count($param['kode']) ; $i++){
      // $query2 = $this->db->query("UPDATE accounting.transaksi_pp_detail 
      //                             SET flag = '1'
      //                             WHERE kode_pt = ?
      //                             AND no_transaksi = ?
      //                             AND no_faktur = ?",
      //                             array($param['site'],
      //                             $param['no_transaksi'],
      //                             $param['kode'][$i]));

    //delete approval
    $this->tool_model->delete_approval($param['no_transaksi']);
    //end delete approval

      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'open key : trans bukti pengeluaran | '.
      'data : '.$param['kode'][$i];
      $this->master->log($string);
    }
    
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function model_hapus_detail_bukti_pengeluaran($param,$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode']) ; $i++){
      $query1 = $this->db->query("DELETE FROM accounting.transaksi_pp_detail
                                  WHERE kode_pt = ?
                                  AND no_transaksi = ?
                                  AND no_faktur = ?",
                                  array($param['site'],
                                  $param['no_transaksi'],
                                  $param['kode'][$i]));

      $query2 = $this->db->query("UPDATE accounting.transaksi_voucher_heading
                                  SET flag = 'f',
                                  tgl_posting = NULL
                                  WHERE kode_pt = ?
                                  AND no_transaksi = ?",
                                  array(
                                  $param['site'],
                                  $param['kode'][$i]));

      $query3 = $this->db->query("UPDATE accounting.transaksi_pp_heading
                                  SET total = total - ?
                                  WHERE kode_pt = ?
                                  AND no_transaksi = ?",
                                  array(
                                  $this->tool_model->getAmount($param['jumlah'][$i]),
                                  $param['site'],
                                  $param['no_transaksi']));

      $query2 = $this->db->query("UPDATE approval
                                  SET tgl_posting = NULL
                                  WHERE kode_pt = ?
                                  AND no_transaksi = ?",
                                  array(
                                  $param['site'],
                                  $param['kode'][$i]));

      $container = $param['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'hapus : detail trans bukti pengeluaran | '.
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

  public function model_delete_detail_bukti_pengeluaran($param,$status){
    $this->db->trans_start();

    $query1 = $this->db->query("SELECT no_faktur
                                FROM accounting.transaksi_pp_detail
                                WHERE kode_pt = ?
                                AND no_transaksi = ?",
                                array($param['site'],
                                $param['no_transaksi']));

    foreach ($query1->result() as $row) {
      $query2 = $this->db->query("UPDATE accounting.transaksi_voucher_heading
                              SET flag = 'f',
                              tgl_posting = NULL
                              WHERE kode_pt = ?
                              AND no_transaksi = ?",
                              array(
                              $param['site'],
                              $row->no_faktur));
      $this->db->query("update approval set tgl_posting = null where trim(no_transaksi)='".trim($row->no_faktur)."'");
    }

    $query3 = $this->db->query("DELETE FROM accounting.transaksi_pp_detail
                                WHERE kode_pt = ?
                                AND no_transaksi = ?",
                                array($param['site'],
                                $param['no_transaksi']));

    $query4 = $this->db->query("DELETE FROM accounting.transaksi_pp_heading
                                WHERE kode_pt = ?
                                AND no_transaksi = ?",
                                array($param['site'],
                                $param['no_transaksi']));

    
    $container = $param['no_transaksi'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'delete : detail trans bpu | '.
    'data : '.$container;
    $this->master->log($string);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function model_trans_bukti_pengeluaran_heading($param){
    $where = '';
    if ($param['is_report'] == 'yes') {

      if ($param['transaksi1'] != '' && $param['transaksi2'] != '') {
        $where .= " AND a.no_transaksi between '".$param['transaksi1']."' AND '".$param['transaksi2']."'";
      }else if($param['transaksi1'] != '' && $param['transaksi2'] == ''){
        $where .= " AND a.no_transaksi = '".$param['transaksi1']."'";
      }else if($param['transaksi1'] == '' && $param['transaksi2'] != ''){
        $where .= " AND a.no_transaksi = '".$param['transaksi2']."'";
      }

      if ($param['date1'] != '' && $param['date2'] != '') {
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

      if ($param['trans'] != '') {
        $where .= " AND a.jenis_transaksi = '".$param['trans']."'";
      }

      if ($param['ket'] != '') {
        $where .= " AND a.keterangan = '".$param['ket']."'";
      }
    }else{
      if ($param['report'] != 0 && $param['report'] == '2') {
        $where .= " AND a.status = '1'";
      }else{
        $where .= " AND a.no_transaksi = '".$param['no_transaksi']."'";
      }
    }

    $query = $this->db->query("SELECT a.*, date(a.tgl_transaksi) as tgl_transaksi,date(a.tgl_realisasi) as tgl_realisasi, b.nama_perkiraan, c.nama_activity,a.status as flag_heading,
                              d.nama as nama_npk1,e.nama as nama_npk2,f.nama as nama_npk3,g.nama as nama_npk4,h.nama as nama_npk5,
                              i.nama_organisasi as jabatan1,j.nama_organisasi as jabatan2,k.nama_organisasi as jabatan3,l.nama_organisasi as jabatan4,m.nama_organisasi as jabatan5,
                              n.id_approval as id_approval1,o.id_approval as id_approval2,p.id_approval as id_approval3,q.id_approval as id_approval4,r.id_approval as id_approval5,
                              to_char(n.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(o.tgl_approval,'DD/MM/YYYY') as tgl_approval2,to_char(p.tgl_approval,'DD/MM/YYYY') as tgl_approval3,
                              to_char(q.tgl_approval,'DD/MM/YYYY') as tgl_approval4,to_char(r.tgl_approval,'DD/MM/YYYY') as tgl_approval5
                              FROM accounting.transaksi_pp_heading a 
                              INNER JOIN accounting.setup_kode_perkiraan b on a.kode_pt = b.kode_pt AND a.kode_perkiraan = b.kode_perkiraan
                              LEFT JOIN accounting.setup_kode_activity c on a.kode_pt = c.kode_pt AND a.kode_activity = c.kode_activity
                               left join payroll.master_biodata d on a.kode_npk1=d.no_npk
                              left join payroll.master_biodata e on a.kode_npk2=e.no_npk
                              left join payroll.master_biodata f on a.kode_npk3=f.no_npk
                              left join payroll.master_biodata g on a.kode_npk4=g.no_npk
                              left join payroll.master_biodata h on a.kode_npk5=h.no_npk
                              left join payroll.master_kelompok_organisasi i on d.bagian=i.kode_organisasi and i.kelompok_organisasi='6'
                              left join payroll.master_kelompok_organisasi j on e.bagian=j.kode_organisasi and j.kelompok_organisasi='6'
                              left join payroll.master_kelompok_organisasi k on f.bagian=k.kode_organisasi and k.kelompok_organisasi='6'
                              left join payroll.master_kelompok_organisasi l on g.bagian=l.kode_organisasi and l.kelompok_organisasi='6'
                              left join payroll.master_kelompok_organisasi m on h.bagian=m.kode_organisasi and m.kelompok_organisasi='6'
                              left join approval n on n.no_transaksi=a.no_transaksi and n.no_npk=a.kode_npk1
                              left join approval o on o.no_transaksi=a.no_transaksi and o.no_npk=a.kode_npk2
                              left join approval p on p.no_transaksi=a.no_transaksi and p.no_npk=a.kode_npk3
                              left join approval q on q.no_transaksi=a.no_transaksi and q.no_npk=a.kode_npk4
                              left join approval r on r.no_transaksi=a.no_transaksi and r.no_npk=a.kode_npk5
                              WHERE a.kode_pt = '".$param['site_id']."' ".$where);
    return $query->result() ;
  }

  public function model_trans_bukti_pengeluaran_detail($param){
    $where = '';
    if ($param['is_report'] == 'yes') {
      if ($param['transaksi1'] != '' && $param['transaksi2'] != '') {
        $where .= " AND b.no_transaksi between '".$param['transaksi1']."' AND '".$param['transaksi2']."'";
      }else if($param['transaksi1'] != '' && $param['transaksi2'] == ''){
        $where .= " AND b.no_transaksi = '".$param['transaksi1']."'";
      }else if($param['transaksi1'] == '' && $param['transaksi2'] != ''){
        $where .= " AND b.no_transaksi = '".$param['transaksi2']."'";
      }

      if ($param['date1'] != '' && $param['date2'] != '') {
        $where .= " AND date(b.tgl_transaksi) between '".$param['date1']."' AND '".$param['date2']."'";
      }

      if ($param['date_realisasi1'] != '' && $param['date_realisasi2'] != '') {
        $where .= " AND date(b.tgl_realisasi) between '".$param['date_realisasi1']."' AND '".$param['date_realisasi2']."'";
      }

      if ($param['date_posting1'] != '' && $param['date_posting2'] != '') {
        $where .= " AND date(b.tgl_posting) between '".$param['date_posting1']."' AND '".$param['date_posting2']."'";
      }

      if ($param['optionStatus'] != '3') {
        $where .= " AND b.status_transaksi = '".$param['optionStatus']."'";
      }

      if ($param['dept'] != '6') {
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

      if ($param['trans'] != '') {
        $where .= " AND b.jenis_transaksi = '".$param['trans']."'";
      }

      if ($param['ket'] != '') {
        $where .= " AND b.keterangan like '%".$param['ket']."%'";
      }

      if ($param['report'] == '1') {
        $query = $this->db->query("SELECT a.no_transaksi,a.no_faktur,a.jumlah,c.keterangan as ket, d.nama_perkiraan
                              FROM accounting.transaksi_pp_detail a
                              INNER JOIN accounting.transaksi_pp_heading b ON a.kode_pt = b.kode_pt AND a.no_transaksi = b.no_transaksi
                              INNER JOIN accounting.transaksi_voucher_heading c ON a.kode_pt = c.kode_pt AND a.no_faktur = c.no_transaksi
                              INNER JOIN accounting.setup_kode_perkiraan d on a.kode_pt = d.kode_pt AND a.kode_perkiraan = d.kode_perkiraan
                              WHERE a.kode_pt = '".$param['site_id']."' ".$where."
                              GROUP BY a.no_transaksi,a.no_faktur,a.jumlah,c.keterangan, d.nama_perkiraan");
      }else{
        $query = $this->db->query("SELECT a.no_transaksi,a.no_faktur,a.jumlah,c.keterangan as ket, d.nama_perkiraan, e.kode_activity, e.kode_perkiraan
                              FROM accounting.transaksi_pp_detail a
                              INNER JOIN accounting.transaksi_pp_heading b ON a.kode_pt = b.kode_pt AND a.no_transaksi = b.no_transaksi
                              INNER JOIN accounting.transaksi_voucher_heading c ON a.kode_pt = c.kode_pt AND a.no_faktur = c.no_transaksi
                              INNER JOIN accounting.setup_kode_perkiraan d on a.kode_pt = d.kode_pt AND a.kode_perkiraan = d.kode_perkiraan
                              LEFT JOIN accounting.setup_kode_activity e ON b.kode_pt = e.kode_pt AND b.kode_activity = e.kode_activity 
                              WHERE a.kode_pt = '".$param['site_id']."' ".$where." 
                              GROUP BY a.no_transaksi,a.no_faktur,a.jumlah,c.keterangan, d.nama_perkiraan, e.kode_activity, e.kode_perkiraan");
      }
    }else{
      
      if ($param['report'] != 0 && $param['report'] == '2') {
        $where .= " AND b.status = '1'";
      }else{
        $where .= " AND a.no_transaksi = '".$param['no_transaksi']."'";
      }
      
      $query = $this->db->query("SELECT a.no_transaksi,a.no_faktur,a.jumlah,c.keterangan as ket, a.flag, b.kode_activity, b.kode_perkiraan, d.nama_perkiraan
                              FROM accounting.transaksi_pp_detail a
                              INNER JOIN accounting.transaksi_pp_heading b ON a.kode_pt = b.kode_pt AND a.no_transaksi = b.no_transaksi
                              INNER JOIN accounting.transaksi_voucher_heading c ON a.kode_pt = c.kode_pt AND a.no_faktur = c.no_transaksi
                              INNER JOIN accounting.setup_kode_perkiraan d on b.kode_pt = d.kode_pt AND b.kode_perkiraan = d.kode_perkiraan
                              WHERE a.kode_pt = '".$param['site_id']."' ".$where);
    }
    return $query->result() ;
  }

  //trans saldo kode perkiraan
  public function model_saldo_perkiraan_detail($param){
    $where = "";
    if ($param['kode'] != '') {
      $where .= " AND a.kode_perkiraan like '".$param['kode']."%'";
    }

    if (($param['level1'] != '' && $param['level2'] != '')) {
      $where .= " AND a.level BETWEEN '".$param['level1']."' AND '".$param['level2']."'";
    }

    if ($param['bulan'] != '') {
      $where .= " AND CAST(a.bulan AS INT) = '".intval($param['bulan'])."'";
    }

    if ($param['tahun'] != '') {
      $where .= " AND CAST(a.tahun AS INT) = '".intval($param['tahun'])."'";
    }

    $query = $this->db->query("SELECT a.kode_perkiraan,
                              a.saldo_awal,
                              a.saldo_akhir,
                              a.jumlah,
                              b.status,
                              b.nama_perkiraan,
                              b.level
                              FROM accounting.saldo_kode_perkiraan a
                              LEFT JOIN accounting.setup_kode_perkiraan b ON a.kode_pt = b.kode_pt AND a.kode_perkiraan = b.kode_perkiraan
                              WHERE a.kode_pt = '".$param['site']."'".$where." ORDER BY kode_perkiraan");

    return $query->result() ;
  }

  //pragma mark posting
  public function model_last_pp_jt($param){
    $this->db->trans_start();
    $query = $this->db->query("SELECT (CASE WHEN (trim(substring(no_jurnal from 18 for 4)) IS NULL OR trim(substring(no_jurnal from 18 for 4)) = ' ') 
                              THEN '0' ELSE trim(substring(no_jurnal from 18 for 4)) END) AS no_akhir
                              FROM accounting.jurnal_memorial_heading
                              WHERE trim(substring(no_jurnal from 12 for 5)) = '".$param['site']."'
                              AND trim(substring(no_jurnal from 9 for 2)) = 'JT'
                              AND CAST(coalesce(
                                (CASE WHEN (trim(substring(no_jurnal from 0 for 5)) IS NULL OR trim(substring(no_jurnal from 0 for 5)) = '') 
                                THEN '0' ELSE trim(substring(no_jurnal from 0 for 5)) 
                                END) ,'0') as integer) = '".$param['year']."'
                              AND CAST(coalesce(
                                (CASE WHEN (trim(substring(no_jurnal from 6 for 2)) IS NULL OR trim(substring(no_jurnal from 6 for 2)) = '') 
                                THEN '0' ELSE trim(substring(no_jurnal from 6 for 2)) 
                                END) ,'0') as integer) = '".$param['month']."'
                              AND status = '2'
                              GROUP by no_akhir ORDER by no_akhir desc LIMIT 1");
    $this->db->trans_complete();
    return $query->result();
  }

  public function model_saldo_perkiraan_jm_pp($param){
    $this->db->trans_start();
    
    $query0 = $this->db->query("SELECT BULAN, TAHUN 
                              FROM accounting.setup_periode_akuntansi 
                              WHERE kode_pt = '".$param['site']."' AND status = 'YES'");

    $query = $this->db->query("SELECT kode_perkiraan 
                               FROM accounting.saldo_kode_perkiraan
                               WHERE CAST(bulan as integer) = '".$query0->row('bulan')."'
                               AND CAST(tahun as integer) =  '".$query0->row('tahun')."'
                               AND kode_pt = '".$param['site']."'");
    $this->db->trans_complete();
    return $query->result();
  }

  public function model_saldo_perkiraan_jm_pp_util($param){
    $this->db->trans_start();
    $date = explode('/', $param['date']);

    $query0 = $this->db->query("SELECT BULAN, TAHUN 
                              FROM accounting.setup_periode_akuntansi 
                              WHERE kode_pt = '".$param['site']."' AND status = 'YES'");

    $query = $this->db->query("SELECT kode_perkiraan 
                               FROM accounting.saldo_kode_perkiraan
                               WHERE CAST(bulan as integer) = '".$query0->row('bulan')."'
                               AND CAST(tahun as integer) =  '".$query0->row('tahun')."'
                               AND kode_pt = '".$param['site']."'");
    $this->db->trans_complete();
    return $query->result();
  }

  public function model_periode_akuntansi($param){
    $where = "";
    if (!empty($param['tahun'])) {
      $where = " AND tahun = '".$param['tahun']."' ORDER BY bulan";
    }else{
      $where = " AND status = 'YES' LIMIT 1";
    }
    $query = $this->db->query("SELECT BULAN, TAHUN , status 
                              FROM accounting.setup_periode_akuntansi 
                              WHERE kode_pt = '".$param['site_id']."'".$where);
    if ($query->num_rows() > 0) {
        return $query->result() ;
      }
      else{
        return false;
      }
  }

  public function model_posting_pp($param,&$status,&$no_trans){
      $now = date('d/m/yyyy');
      $this->db->trans_start();
      $query1 = $this->db->query("DROP TABLE IF EXISTS temp_jurnal_posting");
      $query2 = $this->db->query("SELECT BULAN, TAHUN FROM accounting.setup_periode_akuntansi WHERE kode_pt = '".$param['site_id']."' AND status = 'YES'");
      $query3 = $this->db->query("SELECT lokasi FROM accounting.setup_lokasi WHERE aktif = 'YES'");

      $sql = $this->db->query("select is_approved from accounting.transaksi_pp_heading where no_transaksi='".$param['no_transaksi']."'");

      if($sql->num_rows() > 0 ){
          $row=$sql->result();
          $is_approved = $row[0]->is_approved;
          if($is_approved =='t'){
              if ($param['status_transaksi'] == '1') {
                      $query_bpu = $this->db->query("SELECT total 
                                                  FROM accounting.transaksi_pp_heading tph
                                                  WHERE tph.KODE_PT = '".$param['site_id']."'
                                                  AND tph.NO_TRANSAKSI = '".$param['no_transaksi']."' LIMIT 1");

                      $query_fk = $this->db->query("SELECT no_faktur 
                                                FROM accounting.transaksi_pp_detail tph
                                                WHERE tph.KODE_PT = '".$param['site_id']."'
                                                AND tph.NO_TRANSAKSI = '".$param['no_transaksi']."'");
                      $nilai_db = 0;
                      $nilai_kr = 0;
                      $nilai_vc = 0;
                      $nilai_bpu = 0;

                      foreach ($query_fk->result() as $row_fk){
                        $query_db = $this->db->query("SELECT SUM((CASE 
                                                  WHEN status = 'D' THEN jumlah  
                                                    ELSE '0' 
                                                  END)) jumlah_debet
                                                  FROM accounting.transaksi_voucher_detail
                                                  WHERE KODE_PT = '".$param['site_id']."'
                                                  AND NO_TRANSAKSI = '".$row_fk->no_faktur."'");

                        $query_kr = $this->db->query("SELECT SUM((CASE 
                                                  WHEN status = 'K' THEN jumlah  
                                                    ELSE '0' 
                                                  END)) jumlah_kredit
                                                  FROM accounting.transaksi_voucher_detail
                                                  WHERE KODE_PT = '".$param['site_id']."'
                                                  AND NO_TRANSAKSI = '".$row_fk->no_faktur."'");

                        $nilai_db += floatval($query_db->row('jumlah_debet'));
                        $nilai_kr += floatval($query_kr->row('jumlah_kredit'));
                      }
                      
                      $nilai_db += $query_bpu->row('total'); 
                      $nilai_kr = $nilai_kr;
                      
                      if (abs($nilai_db) != $nilai_kr) {
                        $status= "not-balanced";
                        $no_trans = $param['no_transaksi'];
                        return false;
                      }else{
                        //"QDELETE TEMP JURNAL POSTING"
                        $query4 = $this->db->query("CREATE TEMP TABLE temp_jurnal_posting AS 
                                                SELECT '".$param['no_jurnal']."'::character(35) AS NO_JURNAL, 
                                                tph.KODE_PT, 
                                                tph.KETERANGAN::character(300) AS KETERANGAN, 
                                                '".$query2->row('bulan')."'::character(2) AS BULAN, 
                                                '".$query2->row('tahun')."'::character(4) AS TAHUN, 
                                                '101'::character(3) AS LOKASI, 
                                                tph.TGL_TRANSAKSI AS TGL_JURNAL, 
                                                tph.DEPT, 
                                                tph.FLAG, 
                                                tph.STATUS, 
                                                tph.KODE_LOKASI, 
                                                tph.KODE_ACTIVITY, 
                                                skp.KODE_PERKIRAAN, 
                                                skp.KODE_AKUMULASI, 
                                                tph.TOTAL::double  AS JUMLAH_DEBET, 
                                                0::double AS JUMLAH_KREDIT, 
                                                now() AS TGL_POSTING, 
                                                '".$this->session->userdata['logged_in']['npk']."'::character(20) AS ID_POSTING, 
                                                '5'::character(1) AS LVL, 
                                                'K'::character(1) AS STS_SK, 
                                                'D'::character(1) AS STS,
                                                '-'::character(5) AS TM,
                                                '-'::character(2) as BULAN_TANAM,
                                                '-'::character(4) as TAHUN_TANAM,
                                                null::timestamp without time zone as PERIODE_PANEN
                                                FROM accounting.transaksi_pp_heading tph
                                                INNER JOIN accounting.setup_kode_perkiraan skp ON tph.KODE_PT = skp.KODE_PT AND tph.KODE_PERKIRAAN = skp.KODE_PERKIRAAN
                                                INNER JOIN accounting.transaksi_pp_detail tpd ON tph.NO_TRANSAKSI = tpd.NO_TRANSAKSI AND tph.KODE_PT = tpd.KODE_PT
                                     
                                                WHERE tph.KODE_PT = '".$param['site_id']."'
                                                AND tph.FLAG = 'FALSE' 
                                                AND tph.STATUS = '2' 
                                                AND tph.NO_TRANSAKSI = '".$param['no_transaksi']."'
                                                GROUP BY tph.NO_TRANSAKSI,tph.kode_pt,tph.dept,skp.kode_perkiraan,skp.KODE_AKUMULASI");
                        
                        //"QMAKE TEMP JURNAL POSTING PP HEADING MASUK"
                        $query5 = $this->db->query("INSERT INTO accounting.jurnal_memorial_heading 
                                                  ( DEPT, NO_JURNAL, NO_REFERENSI, KODE_PT, BULAN, TAHUN, LOKASI, TGL_JURNAL, KETERANGAN, FLAG, TOTAL_DEBET, TOTAL_KREDIT, TGL_POSTING, ID_POSTING, TGL_ENTRY, STATUS, JENIS )
                                                  SELECT DEPT, 
                                                  '".$param['no_jurnal']."'::character(35) AS JURNAL, 
                                                  '".$param['no_transaksi']."'::character(26) AS REFERENSI, 
                                                  KODE_PT, 
                                                  BULAN, 
                                                  TAHUN, 
                                                  LOKASI, 
                                                  TGL_JURNAL, 
                                                  KETERANGAN, 
                                                  'F' AS FLAG, 
                                                  JUMLAH_DEBET, 
                                                  JUMLAH_DEBET, 
                                                  now() AS TGL_POSTING, 
                                                  '".$this->session->userdata['logged_in']['npk']."'::character(20) AS USER_ID, 
                                                  now() AS TGL_ENTRY, 
                                                  '2' AS STATUS, 
                                                  ('".$param['status_transaksi']."'||'".$param['jenis_transaksi']."')::character(2) AS JENIS
                                                  FROM temp_jurnal_posting");

                        $query7 = $this->db->query("INSERT INTO temp_jurnal_posting
                                                  ( NO_JURNAL, KODE_PT, KETERANGAN, BULAN, TAHUN, LOKASI, TGL_JURNAL, FLAG, STATUS, KODE_LOKASI, KODE_ACTIVITY, KODE_PERKIRAAN, KODE_AKUMULASI, JUMLAH_DEBET, JUMLAH_KREDIT, TGL_POSTING, ID_POSTING, LVL, STS_SK, STS, TM,BULAN_TANAM,TAHUN_TANAM,PERIODE_PANEN )
                                                  SELECT '".$param['no_jurnal']."'::character(35) AS NO_JURNAL, 
                                                  tvd.KODE_PT, 
                                                  tvh.KETERANGAN, 
                                                  '".$query2->row('bulan')."'::character(2) AS BULAN, 
                                                  '".$query2->row('tahun')."'::character(4) AS TAHUN, 
                                                  '101'::character(3) AS LOKASI, 
                                                  tph.TGL_TRANSAKSI AS TGL_JURNAL, 
                                                  tph.FLAG, 
                                                  tph.STATUS_TRANSAKSI, 
                                                  tvd.KODE_LOKASI, 
                                                  tvd.KODE_ACTIVITY, 
                                                  tvd.KODE_PERKIRAAN, 
                                                  skp.KODE_AKUMULASI,
                                                  (CASE 
                                                    WHEN tvd.status = 'D' THEN tvd.jumlah 
                                                    ELSE '0' 
                                                  END) AS JUMLAH_DEBET,
                                                  (CASE 
                                                    WHEN tvd.status = 'K' THEN tvd.jumlah  
                                                    ELSE '0' 
                                                  END) AS JUMLAH_KREDIT,
                                                  now() AS TGL_POSTING, 
                                                  '".$this->session->userdata['logged_in']['npk']."'::character(20) AS USER_ID, 
                                                  '5'::character(1) AS LVL,
                                                  (CASE 
                                                    WHEN upper(tvd.status) = 'D' THEN 'D' 
                                                    ELSE 'K'
                                                  END) AS STS_SK,
                                                  (CASE 
                                                    WHEN upper(tvd.status) = 'K' THEN 'K' 
                                                    ELSE 'D'
                                                  END) AS STS,
                                                  tvd.tm,
                                                tvd.bulan_tanam as BULAN_TANAM,
                                                tvd.tahun_tanam as TAHUN_TANAM,
                                                tvd.periode_panen as PERIODE_PANEN
                                                  FROM accounting.transaksi_pp_heading tph
                                                  INNER JOIN accounting.transaksi_pp_detail tpd ON tph.NO_TRANSAKSI = tpd.NO_TRANSAKSI AND tph.KODE_PT = tpd.KODE_PT
                                                  INNER JOIN accounting.transaksi_voucher_heading tvh
                                                    INNER JOIN accounting.transaksi_voucher_detail tvd
                                                    ON tvh.KODE_PT = tvd.KODE_PT AND tvh.NO_TRANSAKSI = tvd.NO_TRANSAKSI
                                                      INNER JOIN accounting.setup_kode_perkiraan skp
                                                        ON tvd.KODE_PT = skp.KODE_PT AND tvd.KODE_PERKIRAAN = skp.KODE_PERKIRAAN 
                                                    ON tpd.KODE_PT = tvd.KODE_PT AND tpd.NO_FAKTUR = tvd.NO_TRANSAKSI
                                                  WHERE tvd.KODE_PT = '".$param['site_id']."'
                                                  AND tph.FLAG = 'No' 
                                                  AND tph.STATUS_TRANSAKSI = '".$param['status_transaksi']."' 
                                                  AND tpd.NO_TRANSAKSI = '".$param['no_transaksi']."'");
                      }
                    }else if($param['status_transaksi'] == '2'){
                      $query_bpu = $this->db->query("SELECT total 
                                                  FROM accounting.transaksi_pp_heading tph
                                                  WHERE tph.KODE_PT = '".$param['site_id']."'
                                                  AND tph.NO_TRANSAKSI = '".$param['no_transaksi']."' LIMIT 1");

                      $query_fk = $this->db->query("SELECT no_faktur 
                                                FROM accounting.transaksi_pp_detail tph
                                                WHERE tph.KODE_PT = '".$param['site_id']."'
                                                AND tph.NO_TRANSAKSI = '".$param['no_transaksi']."'");
                      $nilai_db = 0;
                      $nilai_kr = 0;
                      $nilai_vc = 0;
                      $nilai_bpu = 0;

                      foreach ($query_fk->result() as $row_fk){
                        $query_db = $this->db->query("SELECT SUM((CASE 
                                                  WHEN status = 'D' THEN jumlah  
                                                    ELSE '0' 
                                                  END)) jumlah_debet
                                                  FROM accounting.transaksi_voucher_detail
                                                  WHERE KODE_PT = '".$param['site_id']."'
                                                  AND NO_TRANSAKSI = '".$row_fk->no_faktur."'");

                        $query_kr = $this->db->query("SELECT SUM((CASE 
                                                  WHEN status = 'K' THEN jumlah  
                                                    ELSE '0' 
                                                  END)) jumlah_kredit
                                                  FROM accounting.transaksi_voucher_detail
                                                  WHERE KODE_PT = '".$param['site_id']."'
                                                  AND NO_TRANSAKSI = '".$row_fk->no_faktur."'");

                        $nilai_db += floatval($query_db->row('jumlah_debet'));
                        //echo $nilai_db;
                        $nilai_kr += floatval($query_kr->row('jumlah_kredit'));
                      }
                      
                      $nilai_db = $nilai_db;
                      $nilai_kr += $query_bpu->row('total');
                 
                      if (abs($nilai_db) != $nilai_kr) {
                        $status= "not-balanced";
                        $no_trans = $param['no_transaksi'];
                        return false;
                      }else{
                        //"QDELETE TEMP JURNAL POSTING"
                        $query4 = $this->db->query("CREATE TEMP TABLE temp_jurnal_posting AS 
                                                  SELECT 
                                                  tph.DEPT, 
                                                  '".$param['no_jurnal']."'::character(35) AS NO_JURNAL, 
                                                  tph.KODE_PT, 
                                                  tph.KETERANGAN::character(300) AS KETERANGAN, 
                                                  '".$query2->row('bulan')."'::character(2) AS BULAN, 
                                                  '".$query2->row('tahun')."'::character(4) AS TAHUN, 
                                                  '".$query3->row('lokasi')."'::character(3) AS LOKASI, 
                                                  tph.TGL_TRANSAKSI AS TGL_JURNAL,
                                                  tph.FLAG, 
                                                  tph.STATUS, 
                                                  tph.KODE_LOKASI, 
                                                  tph.KODE_ACTIVITY, 
                                                  skp.KODE_PERKIRAAN, 
                                                  skp.KODE_AKUMULASI, 
                                                  tph.TOTAL::double precision AS JUMLAH_KREDIT, 
                                                  0::double precision AS JUMLAH_DEBET, 
                                                  now() AS TGL_POSTING, 
                                                  '".$this->session->userdata['logged_in']['npk']."'::character(20) AS ID_POSTING, 
                                                  '5'::character(1)  AS LVL, 
                                                  'K'::character(1)  AS STS, 
                                                  'D'::character(1)  AS STS_SK,
                                                  '-'::character(5) AS TM,
                                                '-'::character(2) as BULAN_TANAM,
                                                '-'::character(4) as TAHUN_TANAM,
                                                null::timestamp without time zone as PERIODE_PANEN
                                                  FROM accounting.transaksi_pp_heading tph
                                                  INNER JOIN accounting.setup_kode_perkiraan skp ON tph.KODE_PT = skp.KODE_PT AND tph.KODE_PERKIRAAN = skp.KODE_PERKIRAAN
                                                  INNER JOIN accounting.transaksi_pp_detail tpd ON tph.NO_TRANSAKSI = tpd.NO_TRANSAKSI AND tph.KODE_PT = tpd.KODE_PT
                                                  WHERE tph.KODE_PT = '".$param['site_id']."'
                                                  AND tph.FLAG = 'FALSE' 
                                                  AND tph.STATUS = '2' 
                                                  AND tph.NO_TRANSAKSI = '".$param['no_transaksi']."'
                                                  GROUP BY tph.NO_TRANSAKSI,tph.kode_pt,tph.dept,skp.kode_perkiraan,skp.KODE_AKUMULASI");
                        
                        //"QMAKE TEMP JURNAL POSTING PP HEADING MASUK"
                        $query5 = $this->db->query("INSERT INTO accounting.jurnal_memorial_heading 
                                                  ( DEPT, NO_JURNAL, NO_REFERENSI, KODE_PT, BULAN, TAHUN, LOKASI, TGL_JURNAL, KETERANGAN, FLAG, TOTAL_DEBET, TOTAL_KREDIT, TGL_POSTING, ID_POSTING, TGL_ENTRY, STATUS, JENIS )
                                                  SELECT DEPT, 
                                                  '".$param['no_jurnal']."'::character(35) AS JURNAL, 
                                                  '".$param['no_transaksi']."'::character(26) AS REFERENSI, 
                                                  KODE_PT, 
                                                  BULAN, 
                                                  TAHUN, 
                                                  LOKASI, 
                                                  TGL_JURNAL, 
                                                  KETERANGAN, 
                                                  'F' AS FLAG, 
                                                  JUMLAH_KREDIT, 
                                                  JUMLAH_KREDIT, 
                                                  now() AS TGL_POSTING, 
                                                  '".$this->session->userdata['logged_in']['npk']."'::character(20)  AS USER_ID, 
                                                  now() AS TGL_ENTRY, 
                                                  '2'::character(1)  AS STATUS, 
                                                  ('".$param['status_transaksi']."'||'".$param['jenis_transaksi']."')::character(2)  AS JENIS
                                                  FROM temp_jurnal_posting");

                        $query7 = $this->db->query("INSERT INTO temp_jurnal_posting
                                                  ( NO_JURNAL, KODE_PT, KETERANGAN, BULAN, TAHUN, LOKASI, TGL_JURNAL, FLAG, STATUS, KODE_LOKASI, KODE_ACTIVITY, KODE_PERKIRAAN, KODE_AKUMULASI, JUMLAH_DEBET, JUMLAH_KREDIT, TGL_POSTING, ID_POSTING, LVL, STS_SK, STS, TM,BULAN_TANAM,TAHUN_TANAM,PERIODE_PANEN )
                                                  SELECT '".$param['no_jurnal']."'::character(35) AS NO_JURNAL, 
                                                  tvd.KODE_PT, 
                                                  tvh.KETERANGAN, 
                                                  '".$query2->row('bulan')."'::character(2) AS BULAN, 
                                                  '".$query2->row('tahun')."'::character(4) AS TAHUN, 
                                                  '".$query3->row('lokasi')."'::character(3) AS LOKASI, 
                                                  tph.TGL_TRANSAKSI AS TGL_JURNAL, 
                                                  tph.FLAG, 
                                                  tph.STATUS_TRANSAKSI, 
                                                  tvd.KODE_LOKASI, 
                                                  tvd.KODE_ACTIVITY, 
                                                  tvd.KODE_PERKIRAAN, 
                                                  skp.KODE_AKUMULASI,
                                                  (CASE 
                                                    WHEN tvd.status = 'D' THEN tvd.jumlah  
                                                    ELSE '0' 
                                                  END) AS JUMLAH_DEBET,
                                                  (CASE 
                                                    WHEN tvd.status = 'K' THEN tvd.jumlah  
                                                    ELSE '0' 
                                                  END) AS JUMLAH_KREDIT,
                                                  now() AS TGL_POSTING, 
                                                  '".$this->session->userdata['logged_in']['npk']."'::character(20) AS USER_ID, 
                                                  '5'::character(1) AS LVL,
                                                  (CASE 
                                                    WHEN upper(tvd.status) = 'K' THEN 'K' 
                                                    ELSE 'D'
                                                  END) AS STS_SK,
                                                  (CASE 
                                                    WHEN upper(tvd.status) = 'D' THEN 'D' 
                                                    ELSE 'K'
                                                  END) AS STS,
                                                  tvd.tm,
                                                tvd.bulan_tanam as BULAN_TANAM,
                                                tvd.tahun_tanam as TAHUN_TANAM,
                                                tvd.periode_panen as PERIODE_PANEN
                                                  FROM accounting.transaksi_pp_heading tph
                                                  INNER JOIN accounting.transaksi_pp_detail tpd ON tph.NO_TRANSAKSI = tpd.NO_TRANSAKSI AND tph.KODE_PT = tpd.KODE_PT
                                                  INNER JOIN accounting.transaksi_voucher_heading tvh
                                                    INNER JOIN accounting.transaksi_voucher_detail tvd
                                                    ON tvh.KODE_PT = tvd.KODE_PT AND tvh.NO_TRANSAKSI = tvd.NO_TRANSAKSI
                                                      INNER JOIN accounting.setup_kode_perkiraan skp
                                                        ON tvd.KODE_PT = skp.KODE_PT AND tvd.KODE_PERKIRAAN = skp.KODE_PERKIRAAN 
                                                    ON tpd.KODE_PT = tvd.KODE_PT AND tpd.NO_FAKTUR = tvd.NO_TRANSAKSI
                                                  WHERE tvd.KODE_PT = '".$param['site_id']."'
                                                  AND tph.FLAG = 'No' 
                                                  AND tph.STATUS_TRANSAKSI = '".$param['status_transaksi']."' 
                                                  AND tpd.NO_TRANSAKSI = '".$param['no_transaksi']."'");
                        }
                    }

                    $query8 = $this->db->query("INSERT INTO accounting.jurnal_memorial_detail
                                                ( NO_JURNAL, KODE_LOKASI, KODE_ACTIVITY, KODE_PERKIRAAN, KODE_PT, LOKASI, JUMLAH_DEBET, JUMLAH_KREDIT, STATUS, kel, tm,bulan_tanam,tahun_tanam,periode_panen,TGL_JURNAL ) 
                                                SELECT NO_JURNAL, 
                                                KODE_LOKASI,
                                                KODE_ACTIVITY,
                                                KODE_PERKIRAAN,
                                                KODE_PT, 
                                                LOKASI,
                                                Sum(JUMLAH_DEBET) AS JUMLAH_DEBET, 
                                                Sum(JUMLAH_KREDIT) AS JUMLAH_KREDIT, 
                                                STS, 
                                                '-' as kel,
                                                TM,BULAN_TANAM,TAHUN_TANAM,PERIODE_PANEN,NOW()
                                                FROM temp_jurnal_posting
                                                GROUP BY NO_JURNAL, 
                                                KODE_PT, 
                                                BULAN, 
                                                TAHUN, 
                                                LOKASI, 
                                                KODE_LOKASI,
                                                KODE_ACTIVITY, 
                                                KODE_PERKIRAAN, 
                                                STS,
                                                TM,BULAN_TANAM,TAHUN_TANAM,PERIODE_PANEN");
                    

                    $dataPosting['kode_pt'] = $param['site_id'];
                    $dataPosting['no_jurnal'] = $param['no_jurnal'];
                    $dataPosting['bulan'] = $query2->row('bulan');
                    $dataPosting['tahun'] = $query2->row('tahun');
                    $this->accounting_model->posting_jm($dataPosting,'');

                    // // //update level 5
                    // $total = "";
                    // $query9 = $this->db->query("select a.no_jurnal,c.bulan,c.tahun,a.kode_perkiraan,a.kode_pt,
                    //                             a.lokasi, a.status as sts,
                    //                             b.status as sts_sk,a.jumlah_debet,a.jumlah_kredit ,a.lokasi,c.flag,c.status as
                    //                             status_simpan
                    //                             from accounting.jurnal_memorial_detail a 
                    //                             left join accounting.setup_kode_perkiraan b 
                    //                             on a.kode_pt=b.kode_pt and a.kode_perkiraan=b.kode_perkiraan
                    //                             left join accounting.jurnal_memorial_heading c on a.no_jurnal=c.no_jurnal
                    //                             where a.no_jurnal  = '".$param['no_jurnal']."'");
                    
                    // foreach ($query9->result() as $row909){

                    //   if ($row909->sts <> $row909->sts_sk) {
                    //     $total = (intval($row909->jumlah_debet)+intval($row909->jumlah_kredit))*-1;
                    //   }else{
                    //     $total = intval($row909->jumlah_debet)+intval($row909->jumlah_kredit);
                    //   }

                    //   //blom
                    //   $this->db->query("update accounting.saldo_kode_perkiraan 
                    //                   set jumlah= jumlah+".$total.",
                    //                   saldo_akhir = saldo_awal + ".$total." + jumlah,
                    //                   insert_date=now()
                    //                   where kode_pt='".$param['site_id']."' and
                    //                   tahun='".$query2->row('tahun')."'  and
                    //                   bulan='".$query2->row('bulan')."' and
                    //                   kode_perkiraan='".$row909->kode_perkiraan."'");

                    //   // //update level 4
                    //   $level4 = substr($row909->kode_perkiraan,0,6)."00";

                    //   $this->db->query("update accounting.saldo_kode_perkiraan
                    //                     set jumlah= jumlah+".$total.",
                    //                     saldo_akhir = saldo_awal + ".$total." + jumlah,
                    //                     insert_date=now()
                    //                     where kode_pt='".$param['site_id']."' and
                    //                     tahun='".$query2->row('tahun')."'  and
                    //                     bulan='".$query2->row('bulan')."' and
                    //                     kode_perkiraan='".$level4."'");

                    //   // //update level 3
                    //   $level3 = substr($row909->kode_perkiraan,0,4)."0000";

                    //   $this->db->query("update accounting.saldo_kode_perkiraan
                    //                     set jumlah= jumlah+".$total.",
                    //                     saldo_akhir = saldo_awal + ".$total." + jumlah,
                    //                     insert_date=now()
                    //                     where kode_pt='".$param['site_id']."' and
                    //                     tahun='".$query2->row('tahun')."'  and
                    //                     bulan='".$query2->row('bulan')."' and
                    //                     kode_perkiraan='".$level3."'");

                    //   // //update level 2
                    //   $level2 = substr($row909->kode_perkiraan,0,2)."000000";
                  
                    //   $this->db->query("update accounting.saldo_kode_perkiraan
                    //                     set jumlah= jumlah+".$total.",
                    //                     saldo_akhir = saldo_awal + ".$total." + jumlah,
                    //                     insert_date=now()
                    //                     where kode_pt='".$param['site_id']."' and
                    //                     tahun='".$query2->row('tahun')."'  and
                    //                     bulan='".$query2->row('bulan')."' and
                    //                     kode_perkiraan='".$level2."'");

                    //   // //update level 1
                    //   $level1 = substr($row909->kode_perkiraan,0,1)."0000000";
                      
                    //   $this->db->query("update accounting.saldo_kode_perkiraan
                    //                     set jumlah= jumlah+".$total.",
                    //                     saldo_akhir = saldo_awal + ".$total." + jumlah,
                    //                     insert_date=now()
                    //                     where kode_pt='".$param['site_id']."' and
                    //                     tahun='".$query2->row('tahun')."'  and
                    //                     bulan='".$query2->row('bulan')."' and
                    //                     kode_perkiraan='".$level1."'");
                        
                    // }
                    
                    $this->db->query("update accounting.transaksi_pp_heading
                                      set 
                                      tgl_posting=now(),
                                      flag='yes',
                                      insert_date=now()
                                      where kode_pt='".$param['site_id']."'
                                      AND no_transaksi='".$param['no_transaksi']."'");

                    $query10 = $this->db->query("SELECT no_faktur FROM accounting.transaksi_pp_detail 
                                                WHERE kode_pt = '".$param['site_id']."'
                                                AND no_transaksi = '".$param['no_transaksi']."'");
                    
                    foreach ($query10->result() as $row){
                      $this->db->query("update accounting.transaksi_voucher_heading
                                      set
                                      tgl_posting=now(),
                                      flag='yes'
                                      where kode_pt = '".$param['site_id']."' 
                                      AND no_transaksi = '".$row->no_faktur."'");
                    }

                    $query11 = $this->db->query("DROP TABLE IF EXISTS temp_jurnal_posting");



          }else{
            $no_trans .=$param['no_transaksi']."<br>";         
              $status='waiting_approval';
              return false;        
          }

      }else{
        return false;
      }


      




      $this->db->trans_complete();
      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
        $container = '';
        $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
        'posting : bpu  | '.
        'data : '.$container;
        $this->master->log($string);
        return true;
      } 
  }

  public function model_bp_belum_tersimpan($param){
    $where = "";
    if ($param['npk_posting'] != '' && $param['npk_posting'] != '1234') {
      $where = " AND id_posting = '".$param['npk_posting']."'";
    }else  if ($param['npk_posting'] != '' && $param['npk_posting'] == '1234') {
      $where = ""; 
    }else{
      $where = " AND id_posting = '".$this->session->userdata['logged_in']['npk']."'";
    }

    $query = $this->db->query("SELECT no_transaksi
                               FROM accounting.transaksi_pp_heading
                               WHERE status = '1'
                               AND kode_pt = '".$param['site-id']."' ".$where);
    $this->db->trans_complete();
    return $query->result();
  }

  public function model_counter_jurnal_memorial_pp($param){
    $query = $this->db->query("SELECT no_transaksi as no_jurnal
                               FROM accounting.transaksi_pp_heading
                               WHERE date(tgl_transaksi) <= '".$param['date']."'
                               AND kode_pt = '".$param['site-id']."' 
                               AND flag <> 'true'");
    $this->db->trans_complete();
    return $query->result();
  }

  public function model_posting_pp_sampai($param,&$status,&$no_trans){
      $this->db->trans_start();

      $where = "";
      if ($param['npk'] != '' && $param['npk'] != '1234') {
        $where = " AND id_posting = '".$param['npk']."'";
      }else  if ($param['npk'] != '' && $param['npk'] == '1234') {
        $where = ""; 
      }

      $query1 = $this->db->query("DROP TABLE IF EXISTS temp_jurnal_posting");
      $query2 = $this->db->query("SELECT BULAN, TAHUN FROM accounting.setup_periode_akuntansi WHERE kode_pt = '".$param['site_id']."' AND status = 'YES'");
      $query3 = $this->db->query("SELECT lokasi FROM accounting.setup_lokasi WHERE aktif = 'YES'");
      //di comment karena input tgl realisasi belum berjalan
      $query21 = $this->db->query("SELECT tph.kode_pt,
                                tph.no_transaksi,
                                tpd.no_faktur,
                                tph.status_transaksi,
                                tph.jenis_transaksi,
                                tph.total,
                                tph.kode_perkiraan,tph.is_approved,tph.id_posting,tph.tgl_realisasi
                                FROM accounting.transaksi_pp_heading tph
                                INNER JOIN accounting.transaksi_pp_detail tpd ON tph.kode_pt = tpd.kode_pt
                                AND tph.no_transaksi = tpd.no_transaksi
                                WHERE tph.kode_pt = '".$param['site_id']."' 
                                AND date(tph.tgl_realisasi) <= '".$param['date']."' and tph.tgl_realisasi is not null and tph.status_trx = '1'
                                ".$where."
                                AND tph.flag <> 'true'");

         // $query21 = $this->db->query("SELECT tph.kode_pt,
         //                        tph.no_transaksi,
         //                        tpd.no_faktur,
         //                        tph.status_transaksi,
         //                        tph.jenis_transaksi,
         //                        tph.total,
         //                        tph.kode_perkiraan,tph.is_approved,tph.id_posting,tph.tgl_transaksi
         //                        FROM accounting.transaksi_pp_heading tph
         //                        INNER JOIN accounting.transaksi_pp_detail tpd ON tph.kode_pt = tpd.kode_pt
         //                        AND tph.no_transaksi = tpd.no_transaksi
         //                        WHERE tph.kode_pt = '".$param['site_id']."' 
         //                        AND date(tph.tgl_transaksi) <= '".$param['date']."'
         //                        ".$where."
         //                        AND tph.flag <> 'true'");

      $query_nj = $this->db->query("SELECT (CASE WHEN (trim(substring(no_jurnal from 18 for 4)) IS NULL OR trim(substring(no_jurnal from 18 for 4)) = ' ') 
                                    THEN '0' ELSE trim(substring(no_jurnal from 18 for 4)) END) AS no_akhir
                                    FROM accounting.jurnal_memorial_heading
                                    WHERE trim(substring(no_jurnal from 12 for 5)) = '".$param['site_id']."'
                                    AND trim(substring(no_jurnal from 9 for 2)) = 'JT'
                                    AND CAST(coalesce(
                                      (CASE WHEN (trim(substring(no_jurnal from 0 for 5)) IS NULL OR trim(substring(no_jurnal from 0 for 5)) = '') 
                                      THEN '0' ELSE trim(substring(no_jurnal from 0 for 5)) 
                                      END) ,'0') as integer) = '".$query2->row('tahun')."'
                                    AND CAST(coalesce(
                                      (CASE WHEN (trim(substring(no_jurnal from 6 for 2)) IS NULL OR trim(substring(no_jurnal from 6 for 2)) = '') 
                                      THEN '0' ELSE trim(substring(no_jurnal from 6 for 2)) 
                                      END) ,'0') as integer) = '".$query2->row('bulan')."'
                                    
                                    GROUP by no_akhir ORDER by no_akhir desc LIMIT 1");
      
      $no_nj = intval($query_nj->row('no_akhir'));
      $not_approved=0;
      foreach ($query21->result() as $row1){
        //pragma mark bom
          $is_approved = $row1->is_approved;
          $id_posting = $row1->id_posting;

          if($is_approved != 't' && is_numeric($id_posting)){
            $not_approved +=1;
            $no_trans .=$row1->no_transaksi."<br>"; 
          }else if($not_approved == 0){
            $no_nj += 1;
            $complete_nj = intval($query2->row('tahun')).'/'.str_pad(intval($query2->row('bulan')),'2','0',STR_PAD_LEFT).'/JT/'.$param['site_id'].'-'.str_pad($no_nj,'4','0',STR_PAD_LEFT).'.'.$this->session->userdata['logged_in']['ho_site'].'-'.$this->session->userdata['logged_in']['iduser'];
            
            if ($row1->status_transaksi == '1') {
              $query_bpu = $this->db->query("SELECT total 
                                        FROM accounting.transaksi_pp_heading tph
                                        WHERE tph.KODE_PT = '".$row1->kode_pt."'
                                        AND tph.NO_TRANSAKSI = '".$row1->no_transaksi."' LIMIT 1");

              $query_fk = $this->db->query("SELECT no_faktur 
                                        FROM accounting.transaksi_pp_detail tph
                                        WHERE tph.KODE_PT = '".$row1->kode_pt."'
                                        AND tph.NO_TRANSAKSI = '".$row1->no_transaksi."'");
              $nilai_db = 0;
              $nilai_kr = 0;
              $nilai_vc = 0;
              $nilai_bpu = 0;

              foreach ($query_fk->result() as $row_fk){
                $query_db = $this->db->query("SELECT SUM((CASE 
                                          WHEN a.status = 'K' THEN jumlah  
                                            ELSE '0' 
                                          END)) jumlah_debet
                                          FROM accounting.transaksi_voucher_detail a
                                          left join accounting.setup_kode_perkiraan b on a.kode_pt=b.kode_pt and a.kode_perkiraan=b.kode_perkiraan
                                          WHERE a.KODE_PT = '".$row1->kode_pt."'
                                          AND a.NO_TRANSAKSI = '".$row_fk->no_faktur."'");

                $query_kr = $this->db->query("SELECT SUM((CASE 
                                          WHEN a.status = 'D' THEN jumlah  
                                            ELSE '0' 
                                          END)) jumlah_kredit
                                          FROM accounting.transaksi_voucher_detail a
                                          left join accounting.setup_kode_perkiraan b on a.kode_pt=b.kode_pt and a.kode_perkiraan=b.kode_perkiraan
                                          WHERE a.KODE_PT = '".$row1->kode_pt."'
                                          AND a.NO_TRANSAKSI = '".$row_fk->no_faktur."'");

                $nilai_db += floatval($query_db->row('jumlah_debet'));
                $nilai_kr += floatval($query_kr->row('jumlah_kredit'));
              }
              
              $nilai_db += $query_bpu->row('total');
              $nilai_kr = $nilai_kr; 
              
              if (abs(round($nilai_db)) != round($nilai_kr)) {
                $status= "not_balance";

                $no_trans = $row1->no_transaksi;
                return false;
              }else{
                //"QDELETE TEMP JURNAL POSTING"
                $query4 = $this->db->query("CREATE TEMP TABLE temp_jurnal_posting AS 
                                        SELECT '".$complete_nj."'::character(35) AS NO_JURNAL, 
                                        tph.KODE_PT, 
                                        tph.KETERANGAN::character(300) AS KETERANGAN, 
                                        '".$query2->row('bulan')."'::character(2) AS BULAN, 
                                        '".$query2->row('tahun')."'::character(4) AS TAHUN, 
                                        '".$query3->row('lokasi')."'::character(3) AS LOKASI, 
                                        tph.tgl_realisasi AS TGL_JURNAL, 
                                        tph.DEPT, 
                                        tph.FLAG, 
                                        tph.STATUS, 
                                        tph.KODE_LOKASI, 
                                        coalesce(tph.KODE_ACTIVITY,'-') as KODE_ACTIVITY, 
                                        skp.KODE_PERKIRAAN, 
                                        skp.KODE_AKUMULASI, 
                                        tph.TOTAL::double precision AS JUMLAH_DEBET, 
                                        0::double precision AS JUMLAH_KREDIT, 
                                        now() AS TGL_POSTING, 
                                        '".$this->session->userdata['logged_in']['npk']."'::character(20) AS ID_POSTING, 
                                        '5'::character(1) AS LVL, 
                                        'K'::character(1) AS STS_SK, 
                                        'D'::character(1) AS STS,
                                        '-'::character(5) AS TM
                                        FROM accounting.transaksi_pp_heading tph
                                        INNER JOIN accounting.setup_kode_perkiraan skp ON tph.KODE_PT = skp.KODE_PT AND tph.KODE_PERKIRAAN = skp.KODE_PERKIRAAN
                                        INNER JOIN accounting.transaksi_pp_detail tpd ON tph.NO_TRANSAKSI = tpd.NO_TRANSAKSI AND tph.KODE_PT = tpd.KODE_PT
                                        INNER JOIN accounting.transaksi_voucher_heading tvh ON tpd.NO_FAKTUR = tvh.NO_TRANSAKSI AND tpd.KODE_PT = tvh.KODE_PT
                                        WHERE tph.KODE_PT = '".$row1->kode_pt."'
                                        AND tph.FLAG = 'FALSE' 
                                        AND tph.NO_TRANSAKSI = '".$row1->no_transaksi."'
                                        GROUP BY tph.NO_TRANSAKSI,tph.kode_pt,tph.dept,skp.kode_perkiraan,skp.KODE_AKUMULASI");
                
                //"QMAKE TEMP JURNAL POSTING PP HEADING MASUK"
                $query5 = $this->db->query("INSERT INTO accounting.jurnal_memorial_heading 
                                          ( DEPT, NO_JURNAL, NO_REFERENSI, KODE_PT, BULAN, TAHUN, LOKASI, TGL_JURNAL, KETERANGAN, FLAG, TOTAL_DEBET, TOTAL_KREDIT, TGL_POSTING, ID_POSTING, TGL_ENTRY, STATUS, JENIS )
                                          SELECT DEPT, 
                                          '".$complete_nj."'::character(35) AS NO_JURNAL, 
                                          '".$row1->no_transaksi."'::character(100) AS REFERENSI, 
                                          KODE_PT, 
                                          BULAN, 
                                          TAHUN, 
                                          LOKASI, 
                                          '".$row1->tgl_realisasi."' , 
                                          KETERANGAN, 
                                          'F' AS FLAG, 
                                          ".$nilai_db.", 
                                          ".$nilai_kr.", 
                                          now() AS TGL_POSTING, 
                                          '".$this->session->userdata['logged_in']['npk']."'::character(20) AS USER_ID, 
                                          now() AS TGL_ENTRY, 
                                          '2'::character(1) AS STATUS, 
                                          ('".$row1->status_transaksi."'||'".$row1->jenis_transaksi."')::character(2) AS JENIS
                                          FROM temp_jurnal_posting");

                $query7 = $this->db->query("INSERT INTO temp_jurnal_posting
                                        ( NO_JURNAL, KODE_PT, KETERANGAN, BULAN, TAHUN, LOKASI, TGL_JURNAL, FLAG, STATUS, KODE_LOKASI, KODE_ACTIVITY, KODE_PERKIRAAN, KODE_AKUMULASI, JUMLAH_DEBET, JUMLAH_KREDIT, TGL_POSTING, ID_POSTING, LVL, STS_SK, STS, TM)
                                        SELECT '".$complete_nj."'::character(35) AS NO_JURNAL, 
                                        tvd.KODE_PT, 
                                        tvh.KETERANGAN, 
                                        '".$query2->row('bulan')."'::character(2) AS BULAN, 
                                        '".$query2->row('tahun')."'::character(4) AS TAHUN, 
                                        '".$query3->row('lokasi')."'::character(3) AS LOKASI, 
                                        tph.TGL_TRANSAKSI AS TGL_JURNAL, 
                                        tph.FLAG, 
                                        tph.STATUS_TRANSAKSI, 
                                        tvd.KODE_LOKASI, 
                                        coalesce(tvd.KODE_ACTIVITY,'-') as KODE_ACTIVITY, 
                                        tvd.KODE_PERKIRAAN, 
                                        skp.KODE_AKUMULASI,
                                        (CASE 
                                          WHEN tvd.status = 'K' THEN tvd.jumlah 
                                          ELSE '0' 
                                        END)::double precision AS JUMLAH_DEBET,
                                        (CASE 
                                          WHEN tvd.status = 'D' THEN tvd.jumlah  
                                          ELSE '0' 
                                        END)::double precision AS JUMLAH_KREDIT,
                                        now() AS TGL_POSTING, 
                                        '".$this->session->userdata['logged_in']['npk']."'::character(20) AS USER_ID, 
                                        '5'::character(1) AS LVL,
                                        (CASE 
                                          WHEN upper(x.status) = 'D' THEN 'D' 
                                          ELSE 'K'
                                        END) AS STS_SK,
                                        (CASE 
                                          WHEN upper(tvd.status) = 'D' THEN 'K' 
                                          ELSE 'D'
                                        END) AS STS,
                                        tvd.tm
                                        FROM accounting.transaksi_pp_heading tph
                                        INNER JOIN accounting.transaksi_pp_detail tpd ON tph.NO_TRANSAKSI = tpd.NO_TRANSAKSI AND tph.KODE_PT = tpd.KODE_PT
                                        INNER JOIN accounting.transaksi_voucher_heading tvh
                                          INNER JOIN accounting.transaksi_voucher_detail tvd
                                          ON tvh.KODE_PT = tvd.KODE_PT AND tvh.NO_TRANSAKSI = tvd.NO_TRANSAKSI
                                            INNER JOIN accounting.setup_kode_perkiraan skp
                                              ON tvd.KODE_PT = skp.KODE_PT AND tvd.KODE_PERKIRAAN = skp.KODE_PERKIRAAN 
                                          ON tpd.KODE_PT = tvd.KODE_PT AND tpd.NO_FAKTUR = tvd.NO_TRANSAKSI
                                        left join accounting.setup_kode_perkiraan x on x.kode_pt=tvd.kode_pt and x.kode_perkiraan=tvd.kode_perkiraan
                                        WHERE tvd.KODE_PT = '".$row1->kode_pt."'
                                        AND tph.FLAG = 'No' 
                                        AND tph.STATUS_TRANSAKSI = '".$row1->status_transaksi."' 
                                        AND tpd.NO_TRANSAKSI = '".$row1->no_transaksi."'");
              }
            }else if($row1->status_transaksi == '2'){
              $query_bpu = $this->db->query("SELECT total 
                                        FROM accounting.transaksi_pp_heading tph
                                        WHERE tph.KODE_PT = '".$row1->kode_pt."'
                                        AND tph.NO_TRANSAKSI = '".$row1->no_transaksi."' LIMIT 1");

              $query_fk = $this->db->query("SELECT no_faktur 
                                        FROM accounting.transaksi_pp_detail tph
                                        WHERE tph.KODE_PT = '".$row1->kode_pt."'
                                        AND tph.NO_TRANSAKSI = '".$row1->no_transaksi."'");
              $nilai_db = 0;
              $nilai_kr = 0;
              $nilai_vc = 0;
              $nilai_bpu = 0;

              foreach ($query_fk->result() as $row_fk){
                $query_db = $this->db->query("SELECT SUM((CASE 
                                          WHEN a.status = 'D' THEN jumlah  
                                            ELSE '0' 
                                          END)) jumlah_debet
                                          FROM accounting.transaksi_voucher_detail a
                                          left join accounting.setup_kode_perkiraan b on a.kode_pt=b.kode_pt and a.kode_perkiraan=b.kode_perkiraan
                                          WHERE a.KODE_PT = '".$row1->kode_pt."'
                                          AND a.NO_TRANSAKSI = '".$row_fk->no_faktur."'");

                $query_kr = $this->db->query("SELECT SUM((CASE 
                                          WHEN a.status = 'K' THEN jumlah  
                                            ELSE '0' 
                                          END)) jumlah_kredit
                                          FROM accounting.transaksi_voucher_detail a
                                          left join accounting.setup_kode_perkiraan b on a.kode_pt=b.kode_pt and a.kode_perkiraan=b.kode_perkiraan
                                          WHERE a.KODE_PT = '".$row1->kode_pt."'
                                          AND a.NO_TRANSAKSI = '".$row_fk->no_faktur."'");

                $nilai_db += floatval($query_db->row('jumlah_debet'));
                $nilai_kr += floatval($query_kr->row('jumlah_kredit'));
              }
              
              $nilai_db = $nilai_db;
              $nilai_kr += $query_bpu->row('total');
       
              if (abs(round($nilai_db)) != round($nilai_kr)) {

                $status= "not_balance";
                $no_trans = $row1->no_transaksi;
                return false;
              }else{
                $query4 = $this->db->query("CREATE TEMP TABLE temp_jurnal_posting AS 
                                        SELECT 
                                        tph.DEPT, 
                                        '".$complete_nj."'::character(35) AS NO_JURNAL, 
                                        tph.KODE_PT, 
                                        tph.KETERANGAN::character(300) AS KETERANGAN, 
                                        '".$query2->row('bulan')."'::character(2) AS BULAN, 
                                        '".$query2->row('tahun')."'::character(4) AS TAHUN, 
                                        '".$query3->row('lokasi')."'::character(3) AS LOKASI, 
                                        tph.tgl_realisasi AS TGL_JURNAL,
                                        tph.FLAG, 
                                        tph.STATUS, 
                                        tph.KODE_LOKASI, 
                                        coalesce(tph.KODE_ACTIVITY,'-') as KODE_ACTIVITY, 
                                        skp.KODE_PERKIRAAN, 
                                        skp.KODE_AKUMULASI, 
                                        tph.TOTAL::double precision AS JUMLAH_KREDIT, 
                                        0::double precision AS JUMLAH_DEBET,
                                        now() AS TGL_POSTING, 
                                        '".$this->session->userdata['logged_in']['npk']."'::character(20) AS ID_POSTING, 
                                        '5'::character(1) AS LVL, 
                                        'K'::character(1) AS STS, 
                                        'D'::character(1) AS STS_SK,
                                        '-'::character(5) AS TM
                                        FROM accounting.transaksi_pp_heading tph
                                        INNER JOIN accounting.setup_kode_perkiraan skp ON tph.KODE_PT = skp.KODE_PT AND tph.KODE_PERKIRAAN = skp.KODE_PERKIRAAN
                                        INNER JOIN accounting.transaksi_pp_detail tpd ON tph.NO_TRANSAKSI = tpd.NO_TRANSAKSI AND tph.KODE_PT = tpd.KODE_PT
                                        INNER JOIN accounting.transaksi_voucher_heading tvh ON tpd.NO_FAKTUR = tvh.NO_TRANSAKSI AND tpd.KODE_PT = tvh.KODE_PT
                                        WHERE tph.KODE_PT = '".$row1->kode_pt."'
                                        AND tph.FLAG = 'FALSE' 
                        
                                        AND tph.NO_TRANSAKSI = '".$row1->no_transaksi."'
                                        GROUP BY tph.NO_TRANSAKSI,tph.kode_pt,tph.dept,skp.kode_perkiraan,skp.KODE_AKUMULASI");

                $query5 = $this->db->query("INSERT INTO accounting.jurnal_memorial_heading 
                                        ( DEPT, NO_JURNAL, NO_REFERENSI, KODE_PT, BULAN, TAHUN, LOKASI, TGL_JURNAL, KETERANGAN, FLAG, TOTAL_DEBET, TOTAL_KREDIT, TGL_POSTING, ID_POSTING, TGL_ENTRY, STATUS, JENIS )
                                        SELECT DEPT, 
                                        '".$complete_nj."'::character(35) AS NO_JURNAL, 
                                        '".$row1->no_transaksi."'::character(30) AS REFERENSI, 
                                        KODE_PT, 
                                        BULAN, 
                                        TAHUN, 
                                        LOKASI, 
                                        '".$row1->tgl_realisasi."' , 
                                        KETERANGAN, 
                                        'F' AS FLAG, 
                                        ".$nilai_db.", 
                                          ".$nilai_kr.",  
                                        now() AS TGL_POSTING, 
                                        '".$this->session->userdata['logged_in']['npk']."'::character(20) AS USER_ID, 
                                        now() AS TGL_ENTRY, 
                                        '2'::character(1) AS STATUS, 
                                        ('".$row1->status_transaksi."'||'".$row1->jenis_transaksi."')::character(2) AS JENIS
                                        FROM temp_jurnal_posting");

                $query7 = $this->db->query("INSERT INTO temp_jurnal_posting
                                      ( NO_JURNAL, KODE_PT, KETERANGAN, BULAN, TAHUN, LOKASI, TGL_JURNAL, FLAG, STATUS, KODE_LOKASI, KODE_ACTIVITY, KODE_PERKIRAAN, KODE_AKUMULASI, JUMLAH_DEBET, JUMLAH_KREDIT, TGL_POSTING, ID_POSTING, LVL, STS_SK, STS, TM )
                                      SELECT '".$complete_nj."'::character(35) AS NO_JURNAL, 
                                      tvd.KODE_PT, 
                                      tvh.KETERANGAN, 
                                      '".$query2->row('bulan')."'::character(2) AS BULAN, 
                                      '".$query2->row('tahun')."'::character(4) AS TAHUN, 
                                      '".$query3->row('lokasi')."'::character(3) AS LOKASI, 
                                      tph.TGL_TRANSAKSI AS TGL_JURNAL, 
                                      tph.FLAG, 
                                      tph.STATUS_TRANSAKSI, 
                                      tvd.KODE_LOKASI, 
                                      coalesce(tvd.KODE_ACTIVITY,'-') as KODE_ACTIVITY, 
                                      tvd.KODE_PERKIRAAN, 
                                      skp.KODE_AKUMULASI,
                                      (CASE 
                                        WHEN tvd.status = 'D' THEN tvd.jumlah  
                                        ELSE '0' 
                                      END)::double precision AS JUMLAH_DEBET,
                                      (CASE 
                                        WHEN tvd.status = 'K' THEN tvd.jumlah  
                                        ELSE '0' 
                                      END)::double precision AS JUMLAH_KREDIT,
                                      now() AS TGL_POSTING, 
                                      '".$this->session->userdata['logged_in']['npk']."'::character(20) AS USER_ID, 
                                      '5'::character(1) AS LVL,
                                      (CASE 
                                        WHEN upper(tvd.status) = 'K' THEN 'K' 
                                        ELSE 'D'
                                      END) AS STS_SK,
                                      tvd.status AS STS,
                                      tvd.tm
                                      FROM accounting.transaksi_pp_heading tph
                                      INNER JOIN accounting.transaksi_pp_detail tpd ON tph.NO_TRANSAKSI = tpd.NO_TRANSAKSI AND tph.KODE_PT = tpd.KODE_PT
                                      INNER JOIN accounting.transaksi_voucher_heading tvh
                                        INNER JOIN accounting.transaksi_voucher_detail tvd
                                        ON tvh.KODE_PT = tvd.KODE_PT AND tvh.NO_TRANSAKSI = tvd.NO_TRANSAKSI
                                          INNER JOIN accounting.setup_kode_perkiraan skp
                                            ON tvd.KODE_PT = skp.KODE_PT AND tvd.KODE_PERKIRAAN = skp.KODE_PERKIRAAN 
                                        ON tpd.KODE_PT = tvd.KODE_PT AND tpd.NO_FAKTUR = tvd.NO_TRANSAKSI
                                      left join accounting.setup_kode_perkiraan x on x.kode_pt=tvd.kode_pt and x.kode_perkiraan=tvd.kode_perkiraan
                                      WHERE tvd.KODE_PT = '".$row1->kode_pt."'
                                      AND tph.FLAG = 'No' 
                                      AND tph.STATUS_TRANSAKSI = '".$row1->status_transaksi."' 
                                      AND tpd.NO_TRANSAKSI = '".$row1->no_transaksi."'");
              }
            }

            $query8 = $this->db->query("INSERT INTO accounting.jurnal_memorial_detail
                                        ( NO_JURNAL, KODE_LOKASI, KODE_ACTIVITY, KODE_PERKIRAAN, KODE_PT, LOKASI, JUMLAH_DEBET, JUMLAH_KREDIT, STATUS, kel, tm ) 
                                        SELECT NO_JURNAL, 
                                        KODE_LOKASI,
                                        KODE_ACTIVITY,
                                        KODE_PERKIRAAN,
                                        KODE_PT, 
                                        LOKASI,
                                        Sum(JUMLAH_DEBET) AS JUMLAH_DEBET, 
                                        Sum(JUMLAH_KREDIT) AS JUMLAH_KREDIT, 
                                        STS, 
                                        '-',
                                        TM
                                        FROM temp_jurnal_posting
                                        GROUP BY NO_JURNAL, 
                                        KODE_PT, 
                                        BULAN, 
                                        TAHUN, 
                                        LOKASI, 
                                        KODE_LOKASI,
                                        KODE_ACTIVITY, 
                                        KODE_PERKIRAAN, 
                                        STS,
                                        TM");

            $dataPosting['kode_pt'] = $row1->kode_pt;
            $dataPosting['no_jurnal'] = $complete_nj;
            $dataPosting['bulan'] = $query2->row('bulan');
            $dataPosting['tahun'] = $query2->row('tahun');
            $this->accounting_model->posting_jm($dataPosting,'');
            
            // // //update level 5
            // $total = "";
            // $query9 = $this->db->query("select a.no_jurnal,c.bulan,c.tahun,a.kode_perkiraan,a.kode_pt,
            //                           a.lokasi, a.status as sts,
            //                           b.status as sts_sk,a.jumlah_debet,a.jumlah_kredit ,a.lokasi,c.flag,c.status as
            //                           status_simpan
            //                           from accounting.jurnal_memorial_detail a 
            //                           left join accounting.setup_kode_perkiraan b 
            //                           on a.kode_pt=b.kode_pt and a.kode_perkiraan=b.kode_perkiraan
            //                           left join accounting.jurnal_memorial_heading c on a.no_jurnal=c.no_jurnal
            //                           where a.no_jurnal  = '".$complete_nj."'");

            // foreach ($query9->result() as $row909){

            //   if ($row909->sts <> $row909->sts_sk) {
            //     $total = (intval($row909->jumlah_debet)+intval($row909->jumlah_kredit))*-1;
            //   }else{
            //     $total = intval($row909->jumlah_debet)+intval($row909->jumlah_kredit);
            //   }

            //   $this->db->query("update accounting.saldo_kode_perkiraan 
            //                     set jumlah= jumlah+".$total.",
            //                     saldo_akhir = saldo_awal + ".$total." + jumlah,
            //                     insert_date=now()
            //                     where kode_pt='".$row1->kode_pt."' and
            //                     tahun='".$query2->row('tahun')."'  and
            //                     bulan='".$query2->row('bulan')."' and
            //                     kode_perkiraan='".$row909->kode_perkiraan."'");

            //   // //update level 4
            //   $level4 = substr($row909->kode_perkiraan,0,6)."00";

            //   $this->db->query("update accounting.saldo_kode_perkiraan
            //                     set jumlah= jumlah+".$total.",
            //                     saldo_akhir = saldo_awal + ".$total." + jumlah,
            //                     insert_date=now()
            //                     where kode_pt='".$row1->kode_pt."' and
            //                     tahun='".$query2->row('tahun')."'  and
            //                     bulan='".$query2->row('bulan')."' and
            //                     kode_perkiraan='".$level4."'");

            //   // //update level 3
            //   $level3 = substr($row909->kode_perkiraan,0,4)."0000";

            //   $this->db->query("update accounting.saldo_kode_perkiraan
            //                   set jumlah= jumlah+".$total.",
            //                   saldo_akhir = saldo_awal + ".$total." + jumlah,
            //                   insert_date=now()
            //                   where kode_pt='".$row1->kode_pt."' and
            //                   tahun='".$query2->row('tahun')."'  and
            //                   bulan='".$query2->row('bulan')."' and
            //                   kode_perkiraan='".$level3."'");

            //   // //update level 2
            //   $level2 = substr($row909->kode_perkiraan,0,2)."000000";
          
            //   $this->db->query("update accounting.saldo_kode_perkiraan
            //                 set jumlah= jumlah+".$total.",
            //                 saldo_akhir = saldo_awal + ".$total." + jumlah,
            //                 insert_date=now()
            //                 where kode_pt='".$row1->kode_pt."' and
            //                 tahun='".$query2->row('tahun')."'  and
            //                 bulan='".$query2->row('bulan')."' and
            //                 kode_perkiraan='".$level2."'");

            //   // //update level 1
            //   $level1 = substr($row909->kode_perkiraan,0,1)."0000000";
              
            //   $this->db->query("update accounting.saldo_kode_perkiraan
            //                     set jumlah= jumlah+".$total.",
            //                     saldo_akhir = saldo_awal + ".$total." + jumlah,
            //                     insert_date=now()
            //                     where kode_pt='".$row1->kode_pt."' and
            //                     tahun='".$query2->row('tahun')."'  and
            //                     bulan='".$query2->row('bulan')."' and
            //                     kode_perkiraan='".$level1."'");
      
            //   //$this->insertSaldoPerkiraan($total,$query2->row('tahun'),$query2->row('bulan'),$row909->kode_perkiraan,$row1->kode_pt,$row909->lokasi);

            // }

            $this->db->query("update accounting.transaksi_pp_heading
                              set tgl_posting=now(),
                              flag='yes',
                              insert_date=now()
                              where kode_pt='".$row1->kode_pt."'
                              AND no_transaksi='".$row1->no_transaksi."'");

            $query10 = $this->db->query("SELECT no_faktur FROM accounting.transaksi_pp_detail 
                                        WHERE kode_pt = '".$row1->kode_pt."'
                                        AND no_transaksi = '".$row1->no_transaksi."'");
            
            foreach ($query10->result() as $row){
              $this->db->query("update accounting.transaksi_voucher_heading
                              set tgl_posting=now(),
                              flag='yes'
                              where kode_pt = '".$row1->kode_pt."' 
                              AND no_transaksi = '".$row1->no_faktur."'");
            }

          $query11 = $this->db->query("DROP TABLE IF EXISTS temp_jurnal_posting"); 
          $this->db->query("update approval set tgl_posting=now() where no_transaksi='".$row1->no_transaksi."'");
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
        $container = '';
        $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
        'posting : bpu s.d '.$param['date'].' | '.
        'data : '.$container;
        $this->master->log($string);
        return true;
      } 
  }

  public function model_posting_pp_cek($param,$status){
      $this->db->trans_start();

      $where = "";
      $status = "";
      if ($param['npk'] != '' && $param['npk'] != '1234') {
        $where = " AND id_posting = '".$param['npk']."'";
      }else  if ($param['npk'] != '' && $param['npk'] == '1234') {
        $where = ""; 
      }else{
        $where = " AND id_posting = '".$this->session->userdata['logged_in']['npk']."'";
      }

      $query1 = $this->db->query("DROP TABLE IF EXISTS temp_jurnal_posting");
      $query2 = $this->db->query("SELECT BULAN, TAHUN FROM accounting.setup_periode_akuntansi WHERE kode_pt = '".$param['site_id']."' AND status = 'YES'");
      $query3 = $this->db->query("SELECT lokasi FROM accounting.setup_lokasi WHERE aktif = 'YES'");
      $query21 = $this->db->query("SELECT tph.kode_pt,
                                tph.no_transaksi,
                                tpd.no_faktur,
                                tph.status_transaksi,
                                tph.jenis_transaksi,
                                tph.total,
                                tph.kode_perkiraan
                                FROM accounting.transaksi_pp_heading tph
                                INNER JOIN accounting.transaksi_pp_detail tpd ON tph.kode_pt = tpd.kode_pt
                                AND tph.no_transaksi = tpd.no_transaksi
                                WHERE tph.kode_pt = '".$param['site_id']."' 
                                AND date(tph.tgl_transaksi) between '01-01-2015' AND '31-12-2015'
                                ".$where."
                                AND tph.flag <> 'true'");

      $query_nj = $this->db->query("SELECT (CASE WHEN (trim(substring(no_jurnal from 18 for 4)) IS NULL OR trim(substring(no_jurnal from 18 for 4)) = ' ') 
                                    THEN '0' ELSE trim(substring(no_jurnal from 18 for 4)) END) AS no_akhir
                                    FROM accounting.jurnal_memorial_heading
                                    WHERE trim(substring(no_jurnal from 12 for 5)) = '".$param['site_id']."'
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
      foreach ($query21->result() as $row1){
        //pragma mark bom

        $no_nj += 1;
        $complete_nj = intval($query2->row('tahun')).'/'.str_pad(intval($query2->row('bulan')),'2','0',STR_PAD_LEFT).'/JT/'.$param['site_id'].'-'.str_pad($no_nj,'4','0',STR_PAD_LEFT).'.'.$this->session->userdata['logged_in']['ho_site'].'-'.$this->session->userdata['logged_in']['iduser'];
        
        if ($row1->status_transaksi == '1') {
          $query_bpu = $this->db->query("SELECT total 
                                    FROM accounting.transaksi_pp_heading tph
                                    WHERE tph.KODE_PT = '".$row1->kode_pt."'
                                    AND tph.NO_TRANSAKSI = '".$row1->no_transaksi."' LIMIT 1");

          $query_fk = $this->db->query("SELECT no_faktur 
                                    FROM accounting.transaksi_pp_detail tph
                                    WHERE tph.KODE_PT = '".$row1->kode_pt."'
                                    AND tph.NO_TRANSAKSI = '".$row1->no_transaksi."'");
          $nilai_db = 0;
          $nilai_kr = 0;
          $nilai_vc = 0;
          $nilai_bpu = 0;

          foreach ($query_fk->result() as $row_fk){
            $query_db = $this->db->query("SELECT SUM((CASE 
                                      WHEN status = 'D' THEN jumlah  
                                        ELSE '0' 
                                      END)) jumlah_debet
                                      FROM accounting.transaksi_voucher_detail
                                      WHERE KODE_PT = '".$row1->kode_pt."'
                                      AND NO_TRANSAKSI = '".$row_fk->no_faktur."'");

            $query_kr = $this->db->query("SELECT SUM((CASE 
                                      WHEN status = 'K' THEN jumlah  
                                        ELSE '0' 
                                      END)) jumlah_kredit
                                      FROM accounting.transaksi_voucher_detail
                                      WHERE KODE_PT = '".$row1->kode_pt."'
                                      AND NO_TRANSAKSI = '".$row_fk->no_faktur."'");

            $nilai_db += floatval($query_db->row('jumlah_debet'));
            $nilai_kr += floatval($query_kr->row('jumlah_kredit'));
          }
          
          $nilai_vc = $nilai_db - $nilai_kr;
          $nilai_bpu = $query_bpu->row('total');

          if ($nilai_vc != $nilai_bpu) {
            $status .= ' 2#'.$row1->no_transaksi.' #no VC : '.$row_fk->no_faktur.'--H-BPU : '.$nilai_bpu.'--D-PP : '.$nilai_vc.'#';
          }
        }else if($row1->status_transaksi == '2'){
          $query_bpu = $this->db->query("SELECT total 
                                    FROM accounting.transaksi_pp_heading tph
                                    WHERE tph.KODE_PT = '".$row1->kode_pt."'
                                    AND tph.NO_TRANSAKSI = '".$row1->no_transaksi."' LIMIT 1");

          $query_fk = $this->db->query("SELECT no_faktur 
                                    FROM accounting.transaksi_pp_detail tph
                                    WHERE tph.KODE_PT = '".$row1->kode_pt."'
                                    AND tph.NO_TRANSAKSI = '".$row1->no_transaksi."'");
          $nilai_db = 0;
          $nilai_kr = 0;
          $nilai_vc = 0;
          $nilai_bpu = 0;

          foreach ($query_fk->result() as $row_fk){
            $query_db = $this->db->query("SELECT SUM((CASE 
                                      WHEN status = 'D' THEN jumlah  
                                        ELSE '0' 
                                      END)) jumlah_debet
                                      FROM accounting.transaksi_voucher_detail
                                      WHERE KODE_PT = '".$row1->kode_pt."'
                                      AND NO_TRANSAKSI = '".$row_fk->no_faktur."'");

            $query_kr = $this->db->query("SELECT SUM((CASE 
                                      WHEN status = 'K' THEN jumlah  
                                        ELSE '0' 
                                      END)) jumlah_kredit
                                      FROM accounting.transaksi_voucher_detail
                                      WHERE KODE_PT = '".$row1->kode_pt."'
                                      AND NO_TRANSAKSI = '".$row_fk->no_faktur."'");

            $nilai_db += floatval($query_db->row('jumlah_debet'));
            $nilai_kr += floatval($query_kr->row('jumlah_kredit'));
          }
          
          $nilai_vc = $nilai_db - $nilai_kr;
          $nilai_bpu = $query_bpu->row('total');

          if ($nilai_vc != $nilai_bpu) {
            $status .= ' 2#'.$row1->no_transaksi.' #no VC : '.$row_fk->no_faktur.'--H-BPU : '.$nilai_bpu.'--D-PP : '.$nilai_vc.'#';
          }
        }

        $query11 = $this->db->query("DROP TABLE IF EXISTS temp_jurnal_posting"); 
      }

      echo $status;
      $this->db->trans_complete();
      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
        return true;
      } 
  }

  public function list_lokasi($data){
      $where = "";

      if (isset($data['kode_pt']) && $data['kode_pt'] != '') {
        $where .= "AND a.kode_pt = '".$data['kode_pt']."'";
      }   


      $query = $this->db->query("select * from accounting.setup_lokasi a
                                 where 1=1 ".$where);

      if ($query->num_rows() > 0) {
        return $query->result() ;
      }
      else{
        return false;
      }
  }

  public function get_groupIdposting($data) {
    $where = "";
    $query = $this->db->query("select a.id_posting,b.nama from
                               accounting.jurnal_memorial_heading a
                               left join payroll.master_biodata b on a.id_posting=b.no_npk
                               where 1=1 ".$where." group by a.id_posting,b.nama");

    if ($query->num_rows() > 0) {
      return $query->result() ;
    }
    else{
      return false;
    }
  }

  public function proses_tutup_buku_tahunan($data){
    $this->db->trans_start();

    //Query mengambil labarugi tahun berjalan
    $sql1 = $this->db->query("SELECT
                              a.KODE_PERKIRAAN,
                              (
                                (SELECT COALESCE(sum(a.SALDO_AKHIR),0)
                                FROM accounting.saldo_kode_perkiraan a
                                WHERE substr(a.KODE_PERKIRAAN,1,1)='1' and
                                a.LEVEL='5' AND 
                                a.BULAN='".$data['bulan']."' AND
                                a.TAHUN='".$data['tahun']."' AND a.KODE_PT='".$data['kode_pt']."') 
                                - 
                                ((SELECT COALESCE(sum(a.SALDO_AKHIR),0)
                                FROM accounting.saldo_kode_perkiraan a
                                WHERE substr(a.KODE_PERKIRAAN,1,1)='2' and
                                a.LEVEL='5' AND 
                                a.BULAN='".$data['bulan']."' AND
                                a.TAHUN='".$data['tahun']."' AND a.KODE_PT='".$data['kode_pt']."') 
                                + 
                                (SELECT COALESCE(sum(a.SALDO_AKHIR),0)
                                FROM accounting.saldo_kode_perkiraan a
                                WHERE substr(a.KODE_PERKIRAAN,1,1)='3' and
                                a.LEVEL='5' AND 
                                a.BULAN='".$data['bulan']."' AND
                                a.TAHUN='".$data['tahun']."' AND a.KODE_PT='".$data['kode_pt']."'))
                              ) as saldo_akhir
                              FROM accounting.setup_kode_laba_rugi a
                              WHERE a.JENIS_TUTUP='TB' 
                              AND a.KODE_PT='".$data['kode_pt']."'");
    $rowTb = $sql1->result();
    $var['kode_tb'] = $rowTb[0]->kode_perkiraan;
    $var['nilai_tb'] = $rowTb[0]->saldo_akhir;

    // end query ambil nilai laba rugi berjalan

    // update nilai laba rugi berjalan
   //update level 5
    $kode_account = $var['kode_tb'];

    $this->db->query("update accounting.saldo_kode_perkiraan set 
                      jumlah = jumlah + ('".$var['nilai_tb']."'),
                      saldo_akhir = saldo_awal + ('".$var['nilai_tb']."') + jumlah,
                      insert_date=now()
                      where kode_pt='".$data['kode_pt']."' and
                      tahun='".$data['tahun']."'  and
                      bulan='".$data['bulan']."' and
                      kode_perkiraan='".$kode_account."'");

    //update level 4
    $level4 = substr($kode_account,0,6)."00";

    $this->db->query("update accounting.saldo_kode_perkiraan
                      set 
                      jumlah = jumlah + ('".$var['nilai_tb']."'),
                      saldo_akhir = saldo_awal + ('".$var['nilai_tb']."') + jumlah,
                      insert_date=now()
                      where kode_pt='".$data['kode_pt']."' and
                      tahun='".$data['tahun']."'  and
                      bulan='".$data['bulan']."' and
                      kode_perkiraan='".$level4."'");

    // //update level 3
    $level3 = substr($kode_account,0,4)."0000";

    $this->db->query("update accounting.saldo_kode_perkiraan
                set 
                jumlah = jumlah + ('".$var['nilai_tb']."'),
                saldo_akhir = saldo_awal + ('".$var['nilai_tb']."') + jumlah,
                  insert_date=now()
                where kode_pt='".$data['kode_pt']."' and
                tahun='".$data['tahun']."'  and
                bulan='".$data['bulan']."' and
                kode_perkiraan='".$level3."'");

    // //update level 2
    $level2 = substr($kode_account,0,2)."000000";

     $this->db->query("update accounting.saldo_kode_perkiraan
                  set 
                  jumlah = jumlah + ('".$var['nilai_tb']."'),
                  saldo_akhir = saldo_awal + ('".$var['nilai_tb']."') + jumlah,
                  insert_date=now()
                  where kode_pt='".$data['kode_pt']."' and
                  tahun='".$data['tahun']."'  and
                  bulan='".$data['bulan']."' and
                  kode_perkiraan='".$level2."'");

    // //update level 1
    $level1 = substr($kode_account,0,1)."0000000";
    
    $this->db->query("update accounting.saldo_kode_perkiraan
                  set 
                  jumlah = jumlah + ('".$var['nilai_tb']."'),
                  saldo_akhir = saldo_awal + ('".$var['nilai_tb']."') + jumlah,
                  insert_date=now()
                  where kode_pt='".$data['kode_pt']."' and
                  tahun='".$data['tahun']."'  and
                  bulan='".$data['bulan']."' and
                  kode_perkiraan='".$level1."'");
    // end update laba rugi berjalan

    // memindahkan saldo akhir ke saldo awal tahun berikutnya
    
    //cek apaah clossing audit atau bukan, apabila clossing audit update saldo awal dan akhir
     if(!isset($data['type']) ){
          $this->db->query("delete from accounting.saldo_kode_perkiraan where tahun='".$data['tahun_berikutnya']."' AND kode_pt='".$data['kode_pt']."'");
          $this->db->query("INSERT INTO 
                        accounting.saldo_kode_perkiraan
                         ( BULAN, TAHUN, KODE_PT, KODE_PERKIRAAN, LOKASI, SALDO_AWAL,
                        JUMLAH, SALDO_AKHIR, LEVEL )
                        SELECT '".$data['bulan_berikutnya']."' AS BLN, 
                        '".$data['tahun_berikutnya']."' AS THN, 
                        a.KODE_PT, a.KODE_PERKIRAAN, a.LOKASI, 
                        a.SALDO_AKHIR, 0 AS JML, a.SALDO_AKHIR AS TOTAL, a.LEVEL
                        FROM accounting.saldo_kode_perkiraan a
                        where a.bulan='".$data['bulan']."' and
                        a.tahun='".$data['tahun']."' and 
                        a.kode_pt = '".$data['kode_pt']."'
                        AND a.kode_perkiraan not in (select  kode_perkiraan  FROM accounting.saldo_kode_perkiraan where bulan = '".$data['bulan_berikutnya']."'
                                                                                                                            AND tahun = '".$data['tahun_berikutnya']."'
                                                                                                                            AND kode_pt = '".$data['kode_pt']."')
                        ORDER BY a.KODE_PERKIRAAN;
                        ");

     }else{
         $sqlx = $this->db->query(" select kode_perkiraan,saldo_akhir from accounting.saldo_kode_perkiraan where kode_pt = '".$data['kode_pt']."' and bulan = '".$data['bulan']."' AND tahun = '".$data['tahun']."'    ");
         foreach ( $sqlx->result() as $row) {
            $this->db->query("update accounting.saldo_kode_perkiraan set saldo_awal = '".$row->saldo_akhir."' , saldo_akhir = ".floatval($row->saldo_akhir)." + jumlah 
                              where kode_pt = '".$data['kode_pt']."' and bulan = '".$data['bulan_berikutnya']."' AND tahun = '".$data['tahun_berikutnya']."' and kode_perkiraan = '".$row->kode_perkiraan."'" );
            
         }

         
     }   

    // end memindahkan saldo akhir ke saldo awal tahun berikutnya
    
    // update kode pendapatan dan biaya menjadi 0
      //cek apakah clossing audit atau bukan, apabila clossing audit update saldo akhir sesuai jumlah
     if(!isset($data['type']) ){
       $this->db->query("UPDATE accounting.saldo_kode_perkiraan SET 
                        SALDO_AWAL = 0, SALDO_AKHIR = 0, JUMLAH = 0
                        WHERE KODE_PT='".$data['kode_pt']."' AND 
                        BULAN='".$data['bulan_berikutnya']."' 
                        AND TAHUN='".$data['tahun_berikutnya']."' AND 
                        (substr(KODE_PERKIRAAN,1,1)='4' 
                        Or substr(KODE_PERKIRAAN,1,1)='5' Or substr(KODE_PERKIRAAN,1,1)='6'
                        Or substr(KODE_PERKIRAAN,1,1)='7'Or substr(KODE_PERKIRAAN,1,1)='8'
                        Or substr(KODE_PERKIRAAN,1,1)='9')
                        ");
    }else{
       $this->db->query("UPDATE accounting.saldo_kode_perkiraan SET 
                        SALDO_AWAL = 0, SALDO_AKHIR = jumlah
                        WHERE KODE_PT='".$data['kode_pt']."' AND 
                        BULAN='".$data['bulan_berikutnya']."' 
                        AND TAHUN='".$data['tahun_berikutnya']."' AND 
                        (substr(KODE_PERKIRAAN,1,1)='4' 
                        Or substr(KODE_PERKIRAAN,1,1)='5' Or substr(KODE_PERKIRAAN,1,1)='6'
                        Or substr(KODE_PERKIRAAN,1,1)='7'Or substr(KODE_PERKIRAAN,1,1)='8'
                        Or substr(KODE_PERKIRAAN,1,1)='9')
                        ");
    }
    //end update kode pendapatan dan biaya menjadi 0

    //memindahkan akumulasi (laba rugi berjalan dan laba ditahan tahun sebelumnya) ke laba ditahan tahun berikutnyaa
    $kode_laba_ditahan = substr($var['kode_tb'],0,6)."00";
    $sql2 =   $this->db->query("select a.kode_perkiraan 
                        from accounting.setup_kode_laba_rugi a
                              WHERE a.JENIS_TUTUP='TT' 
                              AND a.KODE_PT='".$data['kode_pt']."'");
    $rowTt = $sql2->result();
    $var['kode_tt'] = $rowTt[0]->kode_perkiraan;

    $sql3 = $this->db->query("  select saldo_akhir FROM
                                accounting.saldo_kode_perkiraan
                                where bulan='".$data['bulan']."'
                                and tahun = '".$data['tahun']."' 
                                and kode_pt = '".$data['kode_pt']."'
                                and kode_perkiraan = '".$kode_laba_ditahan."'");
    $row = $sql3->result();
    $var['jumlah_berikutnya'] = $row[0]->saldo_akhir;

     //update laba ditahan
    $kode_account_tt = $var['kode_tt'];        
    $this->db->query("update accounting.saldo_kode_perkiraan set 
                      saldo_awal = ('".$var['jumlah_berikutnya']."'),
                      saldo_akhir = ('".$var['jumlah_berikutnya']."'),
                      insert_date=now()
                      where kode_pt='".$data['kode_pt']."' and
                      tahun='".$data['tahun_berikutnya']."'  and
                      bulan='".$data['bulan_berikutnya']."' and
                      kode_perkiraan='".$kode_account_tt."'");
     //update level 4
    $level4 = substr($kode_account_tt,0,6)."00";

    $this->db->query("update accounting.saldo_kode_perkiraan set 
                      saldo_awal =  ('".$var['jumlah_berikutnya']."'),
                      saldo_akhir = jumlah + ('".$var['jumlah_berikutnya']."') ,
                      insert_date=now()
                      where kode_pt='".$data['kode_pt']."' and
                      tahun='".$data['tahun_berikutnya']."'  and
                      bulan='".$data['bulan_berikutnya']."' and
                      kode_perkiraan='".$level4."'");

    // //update level 3
    $level3 = substr($kode_account_tt,0,4)."0000";

    $this->db->query("update accounting.saldo_kode_perkiraan set 
                      saldo_awal =  ('".$var['jumlah_berikutnya']."'),
                      saldo_akhir = jumlah + ('".$var['jumlah_berikutnya']."') ,
                      insert_date=now()
                      where kode_pt='".$data['kode_pt']."' and
                      tahun='".$data['tahun_berikutnya']."'  and
                      bulan='".$data['bulan_berikutnya']."' and
                      kode_perkiraan='".$level3."'");

    // //update level 2
    $level2 = substr($kode_account_tt,0,2)."000000";

     $this->db->query("update accounting.saldo_kode_perkiraan set 
                      saldo_awal = ('".$var['jumlah_berikutnya']."'),
                      saldo_akhir = jumlah + ('".$var['jumlah_berikutnya']."') ,
                      insert_date=now()
                      where kode_pt='".$data['kode_pt']."' and
                      tahun='".$data['tahun_berikutnya']."'  and
                      bulan='".$data['bulan_berikutnya']."' and
                      kode_perkiraan ='".$level2."'");

    // //update level 1
    $level1 = substr($kode_account_tt,0,1)."0000000";
    
    $this->db->query("update accounting.saldo_kode_perkiraan set 
                      saldo_awal = ('".$var['jumlah_berikutnya']."'),
                      saldo_akhir = jumlah + ('".$var['jumlah_berikutnya']."') ,
                      insert_date=now()
                      where kode_pt='".$data['kode_pt']."' and
                      tahun='".$data['tahun_berikutnya']."'  and
                      bulan='".$data['bulan_berikutnya']."' and
                      kode_perkiraan='".$level1."'");

    //update laba rugi berjalan 0
    // cek apakah closing dari jurnal adjutment audit atau bukan, apabila clossing audit set saldo akhit = jumlah,
    if(!isset($data['type']) ){
      $this->db->query("update accounting.saldo_kode_perkiraan
                        set 
                        saldo_awal=0,
                        jumlah = 0,
                        saldo_akhir = 0,
                        insert_date=now()
                        where kode_pt='".$data['kode_pt']."' and
                        tahun='".$data['tahun_berikutnya']."'  and
                        bulan='".$data['bulan_berikutnya']."' 
                        and kode_perkiraan = '".$var['kode_tb']."'");
    }else{
      $this->db->query("update accounting.saldo_kode_perkiraan
                        set 
                        saldo_awal=0,
                        saldo_akhir = jumlah,
                        insert_date=now()
                        where kode_pt='".$data['kode_pt']."' and
                        tahun='".$data['tahun_berikutnya']."'  and
                        bulan='".$data['bulan_berikutnya']."' 
                        and kode_perkiraan = '".$var['kode_tb']."'");
    }
    //end update laba rugi berjalan 0
    //end update laba ditahan

    // cek apakah closing dari jurnal adjutment audit atau bukan
    if(!isset($data['type']) ){
    //tambah periode akuntansi di setup periode akuntansi, set periode akuntansi
      $this->db->query("delete from accounting.setup_periode_akuntansi where tahun='".$data['tahun_berikutnya']."' AND kode_pt='".$data['kode_pt']."'");
      $this->db->query("INSERT INTO 
                        accounting.setup_periode_akuntansi ( BULAN, TAHUN, LOKASI, KODE_PT )
                        SELECT BULAN, '".$data['tahun_berikutnya']."' AS TAHUN, 
                        '101', '".$data['kode_pt']."' AS kode_pt
                        FROM accounting.SETUP_BULAN");
      $this->db->query("update accounting.setup_periode_akuntansi set status='f' where 
                        kode_pt='".$data['kode_pt']."' and
                        tahun='".$data['tahun']."'  and
                        bulan='".$data['bulan']."'");
      $this->db->query("update accounting.setup_periode_akuntansi set status='t' where 
                        kode_pt='".$data['kode_pt']."' and
                        tahun='".$data['tahun_berikutnya']."'  and
                        bulan='".$data['bulan_berikutnya']."'");
      }
     //end  tambah periode akuntansi di setup periode akuntansi, set periode akuntansi

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{         
      $this->master->log('Proses Tutup Buku Tahunan');
      return true;
    } 
  }

      // public function list_periode_akuntansi(){
      //   $query = $this->db->query("SELECT BULAN, TAHUN,KODE_PT FROM accounting.setup_periode_akuntansi 
      //                             where status='t'");
      //   return $query->result();
      // }

  //laporan bpu 
  public function model_bpu_no_transaksi($param){
    $query = $this->db->query("SELECT no_transaksi 
                              FROM accounting.transaksi_pp_heading
                              WHERE kode_pt = '".$param['site']."'");
    return $query->result() ;
  }

  public function model_bpu_keterangan($param){
    $query = $this->db->query("SELECT keterangan 
                              FROM accounting.transaksi_pp_heading
                              WHERE kode_pt = '".$param['site']."'");
    return $query->result() ;
  }

  //utility periode akuntansi
  public function model_proses_periode_akuntansi($param){
    $this->db->trans_start();
    $query = $this->db->query("UPDATE accounting.setup_periode_akuntansi
                                SET  status = '".$param['checked']."'
                                WHERE kode_pt = '".$param['site']."'
                                AND tahun = '".$param['tahun']."'
                                AND bulan = '".$param['bulan']."'");
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      $container = '';
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'update : periode akuntansi  | '.
      'data : '.$container;
      $this->master->log($string);
      return true;
    } 
  }

  public function model_proses_tutup_buku_bulanan($param){
    $this->db->trans_start();
    $next = ((int)$param['bulan'])+1;
    if ($next < 10) {
      $next = '0'.$next;
    }


    //"QDROP IF EXIST"
    $query1 = $this->db->query("DROP TABLE IF EXISTS temp_saldo_laba_rugi_sebelumnya");

    //"QMAKE SALDO LABA/RUGI BULAN SEBELUMNYA"
    $query2 = $this->db->query("CREATE TEMP TABLE temp_saldo_laba_rugi_sebelumnya AS 
                              SELECT 
                              '".$param['bulan']."'::character(2) AS BULAN,
                              '".$param['tahun']."'::character(4) AS TAHUN,
                              '".$param['lokasi']."'::character(3) AS LOKASI,
                              '".$param['site']."'::character(5) AS KODE_PT,
                              '5'::character(1) AS LEVEL,
                              (SELECT 
                                COALESCE(SALDO_AKHIR,0)
                                FROM accounting.saldo_kode_perkiraan
                                WHERE 
                                substring(kode_perkiraan from 1 for 1) ='1'
                                AND LEVEL = '1'
                                AND BULAN='".$param['bulan']."' 
                                AND TAHUN='".$param['tahun']."'
                                AND KODE_PT='".$param['site']."'
                              )-
                              ((SELECT 
                                COALESCE(SALDO_AKHIR,0) 
                                FROM accounting.saldo_kode_perkiraan
                                WHERE 
                                substring(kode_perkiraan from 1 for 1) ='2'
                                AND LEVEL = '1'
                                AND BULAN='".$param['bulan']."' 
                                AND TAHUN='".$param['tahun']."'
                                AND KODE_PT='".$param['site']."'
                              )+
                              (SELECT 
                                COALESCE(SALDO_AKHIR,0)
                                FROM accounting.saldo_kode_perkiraan
                                WHERE 
                                substring(kode_perkiraan from 1 for 1) ='3'
                                AND LEVEL = '1'
                                AND BULAN='".$param['bulan']."' 
                                AND TAHUN='".$param['tahun']."'
                                AND KODE_PT='".$param['site']."'
                              )) AS JUMLAH,
                              (SELECT KODE_PERKIRAAN
                                FROM accounting.setup_kode_laba_rugi
                                WHERE JENIS_TUTUP = 'TB' 
                                AND KODE_PT =  '".$param['site']."'
                              ) AS KODE_PERKIRAAN");

    //"QAPPEND TEMP SALDO LR LEVEL4 BLN"
    $query3 = $this->db->query("INSERT INTO temp_saldo_laba_rugi_sebelumnya
                              (BULAN,TAHUN,LOKASI,LEVEL,JUMLAH,KODE_PERKIRAAN,KODE_PT)
                              SELECT temp.BULAN,
                              temp.TAHUN,
                              temp.LOKASI,
                              '4' AS LEVEL,
                              temp.JUMLAH,
                              substring(temp.kode_perkiraan from 1 for 6)||'00' AS LVL4,
                              temp.KODE_PT
                              FROM temp_saldo_laba_rugi_sebelumnya temp
                              INNER JOIN 
                              (SELECT KODE_PT,KODE_PERKIRAAN
                                FROM accounting.setup_kode_laba_rugi
                                WHERE jenis_tutup = 'TB'
                                AND kode_pt = '".$param['site']."'
                              ) AS klaba
                              ON temp.kode_perkiraan = klaba.kode_perkiraan
                              AND temp.kode_pt = klaba.kode_pt");

    //"QAPPEND TEMP SALDO LR LEVEL3 BLN"
    $query4 = $this->db->query("INSERT INTO temp_saldo_laba_rugi_sebelumnya
                              (BULAN,TAHUN,LOKASI,LEVEL,JUMLAH,KODE_PERKIRAAN,KODE_PT)
                              SELECT temp.BULAN,
                              temp.TAHUN,
                              temp.LOKASI,
                              '3' AS LEVEL,
                              temp.JUMLAH,
                              substring(temp.kode_perkiraan from 1 for 4)||'0000' AS LVL3,
                              temp.KODE_PT
                              FROM temp_saldo_laba_rugi_sebelumnya temp
                              INNER JOIN 
                              (SELECT KODE_PT,KODE_PERKIRAAN
                                FROM accounting.setup_kode_laba_rugi
                                WHERE jenis_tutup = 'TB'
                                AND kode_pt = '".$param['site']."'
                              ) AS klaba
                              ON temp.kode_perkiraan = klaba.kode_perkiraan
                              AND temp.kode_pt = klaba.kode_pt");

    //"QAPPEND TEMP SALDO LR LEVEL2 BLN"
    $query5 = $this->db->query("INSERT INTO temp_saldo_laba_rugi_sebelumnya
                              (BULAN,TAHUN,LOKASI,LEVEL,JUMLAH,KODE_PERKIRAAN,KODE_PT)
                              SELECT temp.BULAN,
                              temp.TAHUN,
                              temp.LOKASI,
                              '2' AS LEVEL,
                              temp.JUMLAH,
                              substring(temp.kode_perkiraan from 1 for 2)||'000000' AS LVL2,
                              temp.KODE_PT
                              FROM temp_saldo_laba_rugi_sebelumnya temp
                              INNER JOIN 
                              (SELECT KODE_PT,KODE_PERKIRAAN
                                FROM accounting.setup_kode_laba_rugi
                                WHERE jenis_tutup = 'TB'
                                AND kode_pt = '".$param['site']."'
                              ) AS klaba
                              ON temp.kode_perkiraan = klaba.kode_perkiraan
                              AND temp.kode_pt = klaba.kode_pt");

    //"QAPPEND TEMP SALDO LR LEVEL1 BLN"
    $query6 = $this->db->query("INSERT INTO temp_saldo_laba_rugi_sebelumnya
                              (BULAN,TAHUN,LOKASI,LEVEL,JUMLAH,KODE_PERKIRAAN,KODE_PT)
                              SELECT temp.BULAN,
                              temp.TAHUN,
                              temp.LOKASI,
                              '1' AS LEVEL,
                              temp.JUMLAH,
                              substring(temp.kode_perkiraan from 1 for 1)||'0000000' AS LVL1,
                              temp.KODE_PT
                              FROM temp_saldo_laba_rugi_sebelumnya temp
                              INNER JOIN 
                              (SELECT KODE_PT,KODE_PERKIRAAN
                                FROM accounting.setup_kode_laba_rugi
                                WHERE jenis_tutup = 'TB'
                                AND kode_pt = '".$param['site']."'
                              ) AS klaba
                              ON temp.kode_perkiraan = klaba.kode_perkiraan
                              AND temp.kode_pt = klaba.kode_pt");

    //"QUPDATE SALDO LR"
  if(!isset($param['type']) ){
      $query7 = $this->db->query("UPDATE accounting.saldo_kode_perkiraan AS skp
                                SET JUMLAH = skp.JUMLAH+temp.JUMLAH, 
                                SALDO_AKHIR = COALESCE(skp.SALDO_AWAL,0)+skp.JUMLAH+temp.JUMLAH
                                FROM temp_saldo_laba_rugi_sebelumnya AS temp
                                WHERE skp.kode_pt = temp.kode_pt
                                AND skp.level = temp.level
                                AND skp.kode_perkiraan = temp.kode_perkiraan
                                AND skp.tahun = temp.tahun
                                AND skp.bulan = temp.bulan");
    }
    

    //"QAPPEND SALDO AWAL BULAN BERIKUTNYA"
    //cek apaah clossing audit atau bukan, apabila clossing audit update saldo awal dan akhir
     if(!isset($param['type']) ){
      //"QDELETE SALDO AWAL BULAN BERIKUTNYA"
    $query8 = $this->db->query("DELETE FROM accounting.saldo_kode_perkiraan
                                WHERE kode_pt = '".$param['site']."'
                                AND tahun = '".$param['tahun']."'
                                AND bulan = '".$next."'");
    $query9 = $this->db->query("INSERT INTO accounting.saldo_kode_perkiraan
                              (BULAN,TAHUN,KODE_PERKIRAAN,LOKASI,SALDO_AWAL,JUMLAH,SALDO_AKHIR,LEVEL,KODE_PT)
                              SELECT '".$next."',
                              TAHUN,
                              KODE_PERKIRAAN,
                              LOKASI,
                              SALDO_AKHIR,
                              0 AS JML,
                              SALDO_AKHIR,
                              LEVEL,
                              KODE_PT
                              FROM accounting.saldo_kode_perkiraan
                              WHERE bulan = '".$param['bulan']."'
                              AND tahun = '".$param['tahun']."'
                              AND kode_pt = '".$param['site']."'
                              AND kode_perkiraan not in (select  kode_perkiraan  FROM accounting.saldo_kode_perkiraan where bulan = '".$next."'
                                                                                                                            AND tahun = '".$param['tahun']."'
                                                                                                                            AND kode_pt = '".$param['site']."')
                              ");
    }else{
         $sqlx = $this->db->query(" Select kode_perkiraan,saldo_akhir from accounting.saldo_kode_perkiraan where kode_pt = '".$param['site']."' and bulan = '".$param['bulan']."' AND tahun = '".$param['tahun']."'    ");
         foreach ( $sqlx->result() as $row) {
            $this->db->query("update accounting.saldo_kode_perkiraan set saldo_awal = '".$row->saldo_akhir."' , saldo_akhir = ".floatval($row->saldo_akhir)." + jumlah 
                              where kode_pt = '".$param['site']."' and bulan = '".$next."' AND tahun = '".$param['tahun']."' and kode_perkiraan = '".$row->kode_perkiraan."'" );
            
         }

         
     } 

    //"QKOSONGKAN LABA RUGI"
     //cek apakah clossing audit atau bukan, apabila clossing audit update saldo akhir sesuai jumlah
     if(!isset($param['type']) ){
    $query10 = $this->db->query("UPDATE accounting.saldo_kode_perkiraan
                                SET  saldo_awal = 0,
                                jumlah = 0,
                                saldo_akhir = 0
                                WHERE kode_pt = '".$param['site']."'
                                AND tahun = '".$param['tahun']."'
                                AND bulan = '".$next."'
                                AND 
                                (kode_perkiraan like '4%' 
                                  OR kode_perkiraan like '5%'
                                  OR kode_perkiraan like '6%'
                                  OR kode_perkiraan like '7%'
                                  OR kode_perkiraan like '8%'
                                  OR kode_perkiraan like '9%'
                                )");
      //"QUPDATE STATUS PERIODE AKUNTANSI BARU"
      $query11 = $this->db->query("UPDATE accounting.setup_periode_akuntansi
                                  SET  status = 'true'
                                  WHERE kode_pt = '".$param['site']."'
                                  AND tahun = '".$param['tahun']."'
                                  AND bulan = '".$next."'");

      //"QUPDATE STATUS PERIODE AKUNTANSI LAMA"
      $query12 = $this->db->query("UPDATE accounting.setup_periode_akuntansi
                                  SET  status = 'false'
                                  WHERE kode_pt = '".$param['site']."'
                                  AND tahun = '".$param['tahun']."'
                                  AND bulan = '".$param['bulan']."'");
    }else{
       $this->db->query("UPDATE accounting.saldo_kode_perkiraan
                                SET  saldo_awal = 0,
                               saldo_akhir = jumlah
                                WHERE kode_pt = '".$param['site']."'
                                AND tahun = '".$param['tahun']."'
                                AND bulan = '".$next."'
                                AND 
                                (kode_perkiraan like '4%' 
                                  OR kode_perkiraan like '5%'
                                  OR kode_perkiraan like '6%'
                                  OR kode_perkiraan like '7%'
                                  OR kode_perkiraan like '8%'
                                  OR kode_perkiraan like '9%'
                                )");
    }

  
    
    //"QDROP TEMP TABLE"
    $query13 = $this->db->query("DROP TABLE temp_saldo_laba_rugi_sebelumnya");

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      $container = '';
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'update : periode akuntansi & tutup buku bulanan  | '.
      'data : '.$container;
      $this->master->log($string);
      return true;
    } 
  }

  public function delete_detail_sap($data){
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
    if(isset($data['kode_account']) && $data['kode_account'] !=''){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="kode_perkiraan='".$data['kode_account']."'";
    }
    if(isset($data['tahun']) && $data['tahun'] !=''){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="tahun='".$data['tahun']."'";
    }
    if(isset($data['bulan']) && $data['bulan'] !=''){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="bulan='".$data['bulan']."'";
    }
    
    $this->db->query("delete from accounting.saldo_awal_kode_perkiraan ".$where);
  
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {

      return false;
    }else{
      return true;
       $this->master->log('delete detail saldo awal perkiraan');
      
    }
  }

  public function batal_posting_jm_all($data){
    $this->db->trans_start();    

    $qry = $this->db->query("SELECT no_referensi,no_jurnal from accounting.jurnal_memorial_heading where
                              kode_pt='".$data['kode_pt']."' and bulan='".$data['bulan']."'
                              and tahun='".$data['tahun']."'");
    foreach ($qry->result() as $row) {
      $no_referensi = $row->no_referensi;
      $no_jurnal = $row->no_jurnal;
      $jm_trans = strpos($no_jurnal, 'JT');
      $jm_trans_dana = strpos($no_jurnal, 'JD');
      if($jm_trans){          
        $this->db->query("update accounting.transaksi_pp_heading set flag='f'
                          where trim(no_transaksi)='".trim($no_referensi)."'");
         $this->db->query("delete from accounting.jurnal_memorial_heading 
                            where kode_pt='".$data['kode_pt']."' and no_jurnal='".$row->no_jurnal."'
                           ");
         $this->db->query("delete from accounting.jurnal_memorial_detail 
                          where kode_pt='".$data['kode_pt']."' and no_jurnal='".$row->no_jurnal."'");
      }else if ($jm_trans_dana) {
        $this->db->query("update accounting.jurnal_memorial_heading set flag='f' 
                          where kode_pt='".$data['kode_pt']."' and bulan='".$data['bulan']."'
                          and tahun='".$data['tahun']."'");
        $qry = $this->db->query("select * from accounting.jurnal_memorial_heading where trim(no_referensi)='".trim($no_referensi)."' and flag='t' ");
        
        if($qry->num_rows() == 0 ){
           $this->db->query("update accounting.transaksi_transfer_dana set tgl_posting =null
                  where trim(no_transaksi)='".trim($no_referensi)."'");
                
        } 
      }else{
        $this->db->query("update accounting.jurnal_memorial_heading set flag='f' 
                          where kode_pt='".$data['kode_pt']."' and bulan='".$data['bulan']."'
                          and tahun='".$data['tahun']."'");
      }
     
    }
    
    


    

    $this->db->query("update accounting.saldo_kode_perkiraan set saldo_akhir=saldo_awal, jumlah=0 
                      where kode_pt='".$data['kode_pt']."' and bulan='".$data['bulan']."'
                      and tahun='".$data['tahun']."'");
    
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('batal Posting seluruh Jurnal memorial');
      return true;
    }
  }
  public function proses_batal_posting($data){
      $this->db->trans_start();

      $query = $this->db->query("SELECT * from accounting.jurnal_memorial_heading where
                                  no_jurnal='".$data['nojurnal']."' and bulan='".$data['bulan']."'
                                  and tahun='".$data['tahun']."' and flag='t'");
      if ($query->num_rows() > 0 ){
        $sql = $this->db->query("select a.no_jurnal,c.bulan,c.tahun,a.kode_perkiraan,a.kode_pt,
                                  a.lokasi, a.status as sts,
                                  b.status as sts_sk,a.jumlah_debet,a.jumlah_kredit ,a.lokasi,
                                  c.flag,c.status as
                                  status_simpan,c.no_referensi
                                  from accounting.jurnal_memorial_detail a 
                                  left join accounting.setup_kode_perkiraan b 
                                  on a.kode_pt=b.kode_pt and a.kode_perkiraan=b.kode_perkiraan
                                  left join accounting.jurnal_memorial_heading c on a.no_jurnal=c.no_jurnal
                                  where a.no_jurnal='".$data['nojurnal']."' and c.flag='t'");
        foreach ($sql->result() as $row) {
          $no_jurnal=$row->no_jurnal;
          $kode_pt = $row->kode_pt;
          $bulan=$row->bulan;
          $tahun = $row->tahun;
          $kode_perkiraan = $row->kode_perkiraan;
          $jumlah_debet = $row->jumlah_debet;
          $jumlah_kredit = $row->jumlah_kredit;
          $lokasi = $row->lokasi;
          $sts = $row->sts;
          $sts_sk = $row->sts_sk;
          if($sts <> $sts_sk){
            $total = ($jumlah_debet + $jumlah_kredit) *-1;
          }else{
            $total = $jumlah_debet + $jumlah_kredit;
          }
          //update level 5
          $this->db->query("update accounting.saldo_kode_perkiraan 
                            set jumlah= jumlah - ".$total.",
                            saldo_akhir = saldo_awal + (jumlah - ".$total."),
                            insert_date=now()
                            where kode_pt='".$kode_pt."' and
                            tahun='".$tahun."'  and
                            bulan='".$bulan."' and
                            kode_perkiraan='".$kode_perkiraan."' and
                            lokasi ='".$lokasi."' ");

          // //update level 4
          $level4 = substr($kode_perkiraan,0,6)."00";

          $this->db->query("update accounting.saldo_kode_perkiraan
                             set jumlah= jumlah - ".$total.",
                            saldo_akhir = saldo_awal + (jumlah - ".$total."),
                            insert_date=now()
                            where kode_pt='".$kode_pt."' and
                            tahun='".$tahun."'  and
                            bulan='".$bulan."' and
                            kode_perkiraan='".$level4."' and
                            lokasi ='".$lokasi."' ");

          // //update level 3
          $level3 = substr($kode_perkiraan,0,4)."0000";
    
          $this->db->query("update accounting.saldo_kode_perkiraan
                       set jumlah= jumlah - ".$total.",
                      saldo_akhir = saldo_awal + (jumlah - ".$total."),
                      insert_date=now()
                      where kode_pt='".$kode_pt."' and
                      tahun='".$tahun."'  and
                      bulan='".$bulan."' and
                      kode_perkiraan='".$level3."' and
                            lokasi ='".$lokasi."' ");

          // //update level 2
          $level2 = substr($kode_perkiraan,0,2)."000000";
      
           $this->db->query("update accounting.saldo_kode_perkiraan
                            set jumlah= jumlah - ".$total.",
                            saldo_akhir = saldo_awal + (jumlah - ".$total."),
                            insert_date=now()    
                            where kode_pt='".$kode_pt."' and
                            tahun='".$tahun."'  and
                            bulan='".$bulan."' and
                            kode_perkiraan='".$level2."' and
                            lokasi ='".$lokasi."' ");

          // //update level 1
          $level1 = substr($kode_perkiraan,0,1)."0000000";
          
          $this->db->query("update accounting.saldo_kode_perkiraan
                        set jumlah= jumlah - ".$total.",
                        saldo_akhir = saldo_awal + (jumlah - ".$total."),
                        insert_date=now()
                        where kode_pt='".$kode_pt."' and
                        tahun='".$tahun."'  and
                        bulan='".$bulan."' and
                        kode_perkiraan='".$level1."' and
                        lokasi ='".$lokasi."' ");
        }
        

        $qry = $this->db->query("SELECT no_referensi from accounting.jurnal_memorial_heading where
                                  no_jurnal='".$data['nojurnal']."'");
        $dt = $qry->result();
        $no_referensi = $dt[0]->no_referensi;

       

        $jm_trans = strpos($row->no_jurnal, 'JT');
        $jm_trans_dana = strpos($row->no_jurnal, 'JD');
        if($jm_trans){
            $this->db->query("update accounting.transaksi_pp_heading set flag='f'
                              where no_transaksi='".$no_referensi."'");
           
            $this->db->query("update approval set tgl_posting=null
                              where no_transaksi='".$no_referensi."'");
            $this->db->query("delete from accounting.jurnal_memorial_heading 
                              where no_jurnal='".$data['nojurnal']."'");
            $this->db->query("delete from accounting.jurnal_memorial_detail 
                              where no_jurnal='".$data['nojurnal']."'");
        }else if($jm_trans_dana){
          $this->db->query("update accounting.jurnal_memorial_heading set flag='f' 
                             where no_jurnal='".$data['nojurnal']."'");
          $qry = $this->db->query("select * from accounting.jurnal_memorial_heading where no_referensi='".$no_referensi."' and flag='t' ");

          if($qry->num_rows() == 0 ){
             $this->db->query("update accounting.transaksi_transfer_dana set tgl_posting=null
                                where no_transaksi='".$no_referensi."'");
          }
          
          
        }else{
           $this->db->query("update accounting.jurnal_memorial_heading set flag='f' 
                             where no_jurnal='".$data['nojurnal']."'");
        }
      }
      $this->db->trans_complete();
      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
         $this->master->log('Batal Posting Jurnal memorial');
        return true;
      }
      
  }

  public function update_budget($data,$dataDetail){
      $this->db->trans_start();
        $sync= $data['sync'];
         $account = str_replace('-','',$dataDetail['account'][$sync]);
          $jumlah = $this->tool_model->getAmount($dataDetail['jumlah'][$sync]);

          $this->db->query("update accounting.saldo_kode_perkiraan
                              set bjumlah= ".$jumlah.",
                              insert_date=now()
                              where kode_pt='".$data['kode_pt']."' and
                              tahun='".$data['tahun']."'  and
                              bulan='".$data['bulan']."' and
                              kode_perkiraan='".$account."' ");
   
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('update saldo awal budget');
      return true;
    }
  }


   public function list_periode_akuntansi(){
     $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);

    $query = $this->db->query("SELECT a.Kode_pt,a.BULAN, a.TAHUN , a.status ,b.nama_pt 
                              FROM accounting.setup_periode_akuntansi a
                              left join accounting.tperusahaan b on a.kode_pt=b.kode_pt
                              WHERE a.status='t' and a.kode_pt in (".$arrayTxt.") order by a.kode_pt");
    if ($query->num_rows() > 0) {
        return $query->result() ;
      }
      else{
        return false;
      }
  }

  public function cek_budget($data,$dataDetail,&$msg){
    $msg='';
    $akhir=count($dataDetail['kode_account']) - 1;
    $query2 = $this->db->query("SELECT BULAN, TAHUN FROM accounting.setup_periode_akuntansi WHERE kode_pt = '".$data['kode_pt']."' AND status = 'YES'");
    $rs = $query2->result();
    $bulan = $rs[0]->bulan;
    $tahun = $rs[0]->tahun;

    for ($i = 0 ; $i <= $akhir ; $i++  ){
      if ($dataDetail['kode_account'][$i] !== ''){
        $subtotal = $this->tool_model->getAmount($dataDetail['jumlah'][$i]);
        $account = str_replace('-','',$dataDetail['kode_account'][$i]);
        $sql = $this->db->query("select a.bsaldo_akhir as budget,a.jumlah,b.nama_perkiraan,a.kode_perkiraan,b.status from accounting.saldo_kode_perkiraan a 
                                  left join accounting.setup_kode_perkiraan b on a.kode_pt=b.kode_pt and a.kode_perkiraan=b.kode_perkiraan
                                  where a.kode_pt='".$data['kode_pt']."'
                                  and a.bulan='".$bulan."' and a.tahun='".$tahun."' and  a.kode_perkiraan='".$account."'");
        if($sql->num_rows() >0 ){
          $row=$sql->result();
          $budget = $row[0]->budget;
          
          $status_master = strtoupper($row[0]->status);
          $status_trans = strtoupper($dataDetail['status'][$i]);
          if($status_trans != $status_master){
            $subtotal = $subtotal * -1;
          }

          $total_trans = floatval($row[0]->jumlah) + (floatval($subtotal));

          if($total_trans > $budget){
            // $sisa_budget = $budget - floatval($row[0]->jumlah);

            // $msg .=$row[0]->nama_perkiraan." (".$row[0]->kode_perkiraan.") melebihi budget, sisa budget = ".number_format($sisa_budget, 2,",", ".")."<br>";
          }
        }
      }
    }
    


  }

   public function list_revisi_budget($data,$limit ='', $offset ='',$filter = 'and') {

        $where = "";
        $limitOffset = "";
        
        if(isset($data['search']) && $data['search'] != ''){
            $where .= " and (upper(b.nama_pt) like '%".$data['search'] ."%'";
            $where .= " or upper(a.no_transaksi) like'%".$data['search'] ."%')";  
        }

        if (isset($data['kode_pt']) && $data['kode_pt'] != ""){
              $where .= " and upper(a.kode_pt) = '".$data['kode_pt'] ."' "; 
        }

        if (isset($data['nama_pt']) &&  $data['nama_pt'] != ""){
            $where .= " and upper(b.nama_pt) = '".$data['nama_pt'] ."' ";
        }

        if (isset($data['no_transaksi']) &&  $data['no_transaksi'] != ""){
            $where .= " and upper(a.no_transaksi) = '".$data['no_transaksi'] ."' ";            
        }

        if ($filter == 'or' ){
          if($this->session->userdata('is_admin') =='t'){
            $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
            $where .= " and a.kode_pt in (".$arrayTxt.")";
          }else{
            $where .=" and a.id_posting = '".$this->session->userdata['logged_in']['npk']."'";
          }
        }

        if ($filter == 'or' ){
          $where .= " and a.tgl_posting is null" ;
        }
        
        if (($limit !='') || ($offset != '')){
          $limitOffset .="limit ".$limit." offset ".$offset;
        }


        $query = $this->db->query("select a.kode_pt,a.no_transaksi,to_char(tgl_transaksi,'DD/MM/YYYY') as tgl_transaksi,a.tahun,a.bulan,b.nama_pt,a.flag,
                a.kode_npk1,a.kode_npk2,a.kode_npk3,mb1.nama as nama_1,mb2.nama as nama_2,mb3.nama as nama_3,mb4.nama as nama_4,mb5.nama as nama_5,a.kode_npk4 as kode_npk4,a.kode_npk5,a.keterangan
                from accounting.revisi_budget_heading a
                left join accounting.tperusahaan b on a.kode_pt=b.kode_pt

                left join payroll.master_biodata mb1 on a.kode_npk1=mb1.no_npk
                left join payroll.master_biodata mb2 on a.kode_npk2=mb2.no_npk
                left join payroll.master_biodata mb3 on a.kode_npk3=mb3.no_npk
                left join payroll.master_biodata mb4 on a.kode_npk4=mb4.no_npk
                left join payroll.master_biodata mb5 on a.kode_npk5=mb5.no_npk
                where 1=1
                ".$where."  ORDER BY a.insert_date desc ".$limitOffset);

        if ($query->num_rows() > 0) {
          return $query->result() ;
        }
        else{ 
          return false;
        }
    } 

     public function list_budget_for_revisi($data) {

       


        $query = $this->db->query("select  a.kode_activity,b.nama_activity,a.jumlah_qb as qty,coalesce(a.koreksi,0) as koreksi,a.total_b as budget  from accounting.saldo_kode_aktivitas a
                                    left join accounting.setup_kode_activity b on a.kode_pt=b.kode_pt and a.kode_activity=b.kode_activity
                                    where a.kode_pt='".$data['kode_pt']."' and a.bulan='".$data['bulan']."' and a.tahun='".$data['tahun']."' and a.kode_blok='".$data['kode_blok']."' and a.status='D' and a.flag_budget='2' ");

        if ($query->num_rows() > 0) {
          return $query->result() ;
        }
        else{ 
          return false;
        }
    }

    public function model_last_revisi($param){
      $this->db->trans_start();
      $query = $this->db->query("SELECT (CASE WHEN (trim(substring(no_transaksi from 5 for 3)) IS NULL OR trim(substring(no_transaksi from 5 for 3)) = ' ') 
                                THEN '0' ELSE trim(substring(no_transaksi from 5 for 3)) END) AS no_akhir
                                FROM accounting.revisi_budget_heading
                                WHERE trim(substring(no_transaksi from 11 for 5)) = '".$param['kode_pt']."'
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_transaksi from 20 for 4)) IS NULL OR trim(substring(no_transaksi from 20 for 4)) = '') 
                                  THEN '0' ELSE trim(substring(no_transaksi from 20 for 4)) 
                                  END) ,'0') as integer) = date_part('year', now())
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_transaksi from 17 for 2)) IS NULL OR trim(substring(no_transaksi from 17 for 2)) = '') 
                                  THEN '0' ELSE trim(substring(no_transaksi from 17 for 2)) 
                                  END) ,'0') as integer) = date_part('month', now())
                                AND trim(substring(no_transaksi from 25 for 2)) = ( SELECT no_lokasi FROM accounting.tperusahaan where kode_pt = '".$param['kode_pt']."')
                                AND id_posting = '".$this->session->userdata['logged_in']['npk']."'
                                group by no_transaksi 
                                order by no_transaksi desc limit 1");
      $this->db->trans_complete();
      return $query->result();
  }

  public function model_proses_revisi_budget($data){
    $this->db->trans_start();
    $query1 = $this->db->query("DELETE FROM accounting.revisi_budget_heading 
                                WHERE kode_pt = ?
                                AND no_transaksi = ?",
                                array($data['kode_pt'],
                                $data['no_transaksi']));

    $query2 = $this->db->query("INSERT INTO accounting.revisi_budget_heading(
                                          kode_pt, no_transaksi, tgl_transaksi, tahun, bulan, keterangan, 
                                          flag, tgl_posting, id_posting, kode_npk1, kode_npk2, kode_npk3, 
                                          kode_npk4, kode_npk5, insert_date)
                                  VALUES ('".$data['kode_pt']."', '".$data['no_transaksi']."', '".$data['tgl_transaksi']."', '".$data['tahun']."', '".$data['bulan']."', '".$data['keterangan']."', 
                                          '2', null, '".$this->session->userdata['logged_in']['npk']."', '".$data['kode_npk1']."', '".$data['kode_npk2']."', '".$data['kode_npk3']."', 
                                          '".$data['kode_npk4']."', '".$data['kode_npk5']."', now());
                              ");

    for($i = 0; $i<count($data['kode_activity']) ; $i++){
      $todelete = "";
      if ($data['kode_activity'][$i] != $data['kode_hidden'][$i]) {
        $todelete = str_replace('-','',$data['kode_hidden'][$i]);
      }else{
        $todelete = str_replace('-','',$data['kode_activity'][$i]);
      }

      if ($data['kode_blok'][$i] != $data['blok_hidden'][$i]) {
        $todeleteBlok = str_replace('-','',$data['blok_hidden'][$i]);
      }else{
        $todeleteBlok = str_replace('-','',$data['kode_blok'][$i]);
      }

      $todelete = str_replace('-','',$todelete);
      $query3 = $this->db->query("DELETE FROM accounting.revisi_budget_detail 
                                WHERE kode_pt = ?
                                AND no_transaksi = ?
                                AND kode_activity = ?
                                AND kode_blok =? ",
                                array($data['kode_pt'],
                                $data['no_transaksi'],
                                $todelete,
                                $todeleteBlok));

      
      $qty_budget = $data['qty_budget'][$i];
      $revisi_budget = $this->tool_model->getAmount($data['revisi_budget'][$i]);
      $total_budget = $this->tool_model->getAmount($data['total_budget'][$i]);
      $qty_revisi = $data['qty_revisi'][$i];
      $harga_revisi = $this->tool_model->getAmount($data['harga_revisi'][$i]);
      $total_revisi = $this->tool_model->getAmount($data['total_revisi'][$i]);
      $total_after = $this->tool_model->getAmount($data['total_after'][$i]);

      $query4 = $this->db->query("INSERT INTO accounting.revisi_budget_detail(
                                            kode_pt, no_transaksi, kode_activity, qty_budget, revisi_budget, 
                                            total_budget, qty_revisi, harga_revisi, total_revisi, total_after_revisi, 
                                            flag, insert_date,kode_blok)
                                    VALUES ('".$data['kode_pt']."', '".$data['no_transaksi']."', '".str_replace('-','',$data['kode_activity'][$i])."', '".$qty_budget."', '".$revisi_budget."', 
                                            '".$total_budget."', '".$qty_revisi."', '".$harga_revisi."', '".$total_revisi."','".$total_after."', 
                                            '2', now(),'".$data['kode_blok'][$i]."');
                                ");
    }

 //insert authorisasi
    $data['site'] = $data['kode_pt'];
    $data['modul'] = 'Revisi Budget';
    $data['no_transaksi']  =$data['no_transaksi'];
    $data['url_doc'] = 'accounting/cetak_revisi_budget/'.$data['kode_pt'].'/'.str_replace('/','_',$data['no_transaksi']);
    $data['table'] = 'accounting.revisi_budget_heading';
    $data['field'] = 'no_transaksi';

    $tingkat=1;
    $this->db->query("delete from approval where no_transaksi='".$data['no_transaksi']."'");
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

    $container = $data['no_transaksi'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'insert : trans revisi budget | '.
    'data : '.$container;
    $this->master->log($string);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }
  
   public function get_revisi_budget_detail($data){
    $no_transaksi = str_replace('_','/',$data['no_transaksi']);
    $query = $this->db->query("SELECT a.*,b.nama_activity
                              FROM accounting.revisi_budget_detail  a
                              left join accounting.setup_kode_activity b 
                              on a.kode_activity=b.kode_activity 
                              and a.kode_pt=b.kode_pt
                              WHERE no_transaksi = '".$no_transaksi."'");

    return $query->result();
  }

  public function model_update_revisi_budget($param){
    //insert detail & header
    $this->db->trans_start();
    $query1 = $this->db->query("UPDATE accounting.revisi_budget_heading
                                SET flag = '1'
                                WHERE kode_pt = ?
                                AND no_transaksi = ?",
                                array($param['kode_pt'],
                                $param['no_transaksi']));

    $query2 = $this->db->query("UPDATE accounting.revisi_budget_detail
                                SET flag = '1'
                                WHERE kode_pt = ?
                                AND no_transaksi = ?",
                                array($param['no_transaksi'],
                                str_replace('-','',$param['kode_activity'])));
    //delete approval
    $this->tool_model->delete_approval($param['no_transaksi']);
    //end delete approval
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'open key : trans revisi budget | '.
    'data : '.$param['kode_ppb'];
    
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

    public function model_hapus_revisi_budget($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode_hidden']) ; $i++){
      $query1 = $this->db->query("DELETE FROM accounting.revisi_budget_detail
                                  WHERE kode_pt = ?
                                  AND no_transaksi = ?
                                  AND kode_activity = ?
                                  AND kode_blok = ?",
                                  array($param['kode_pt'],
                                  $param['no_transaksi'],
                                 str_replace('-','',$param['kode_hidden'][$i]),
                                 $param['kode_blok'][$i]));

      $container = $param['kode_hidden'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'hapus : detail revisi budget '.$param['no_transaksi'].' | '.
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

  public function model_delete_revisi_budget($param,&$status){
    $this->db->trans_start();

    $query1 = $this->db->query("DELETE FROM accounting.revisi_budget_heading
                                WHERE kode_pt = ?
                                AND no_transaksi = ?",
                                array($param['kode_pt'],
                                $param['no_transaksi']));

    $query2 = $this->db->query("DELETE FROM accounting.revisi_budget_detail
                                WHERE kode_pt = ?
                                AND no_transaksi = ?",
                                array($param['kode_pt'],
                                $param['no_transaksi']));

    $container = $param['no_transaksi'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'delete : detail trans revisi budget | '.
    'data : '.$container;
    $this->master->log($string);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function posting_revisi_budget($data){
    $this->db->trans_start();

       $akhir=count($data['kode_activity']) - 1;
        $grand_total=0;
        for ($i = 0 ; $i <= $akhir ; $i++  ){
            $qty   = $this->tool_model->getAmount($data['qty_revisi'][$i]);
            $harga = $this->tool_model->getAmount($data['harga_revisi'][$i]);
            $total_revisi = $this->tool_model->getAmount($data['total_revisi'][$i]);
            $total_after = $this->tool_model->getAmount($data['total_after'][$i]);
            $kode_account = str_replace('-','',$data['kode_activity'][$i]);
      

            //update level 5
            $this->db->query("update accounting.saldo_kode_aktivitas
                              set total_b= ".$total_after.",
                              koreksi= koreksi + (".$total_revisi."),
                              harga_b= ".$harga.",
                              jumlah_qb= jumlah_qb + (".$qty."),
                              flag_budget='2',
                              insert_date=now()
                              where kode_pt='".$data['kode_pt']."' and
                              tahun='".$data['tahun']."'  and
                              bulan='".$data['bulan']."' and
                              kode_activity='".$kode_account."' and kode_blok='".$data['kode_blok'][$i]."'");
            //aktifitas cuman ada  level mangkannya di comment
            // // //update level 4
            $level4 = substr($kode_account,0,7)."00";

            $this->db->query("update accounting.saldo_kode_aktivitas
                              set total_b= total_b + ".$total_revisi.",
                              koreksi= koreksi + (".$total_revisi."),
                              insert_date=now()
                              where kode_pt='".$data['kode_pt']."' and
                              tahun='".$data['tahun']."'  and
                              bulan='".$data['bulan']."' and
                              kode_activity='".$level4."' and kode_blok='".$data['kode_blok'][$i]."'");

            // // //update level 3
            $level3 = substr($kode_account,0,5)."0000";
      
            $this->db->query("update accounting.saldo_kode_aktivitas
                              set total_b= total_b + ".$total_revisi.",
                              koreksi= koreksi + (".$total_revisi."),
                              insert_date=now()
                              where kode_pt='".$data['kode_pt']."' and
                              tahun='".$data['tahun']."'  and
                              bulan='".$data['bulan']."' and
                              kode_activity='".$level3."' and kode_blok='".$data['kode_blok'][$i]."'");

            // // //update level 2
            $level2 = substr($kode_account,0,3)."000000";
        
             $this->db->query("update accounting.saldo_kode_aktivitas
                              set total_b= total_b + ".$total_revisi.",
                              koreksi= koreksi + (".$total_revisi."),
                              insert_date=now()
                              where kode_pt='".$data['kode_pt']."' and
                              tahun='".$data['tahun']."'  and
                              bulan='".$data['bulan']."' and
                              kode_activity='".$level2."' and kode_blok='".$data['kode_blok'][$i]."'");

            // // //update level 1
            $level1 = substr($kode_account,0,2)."0000000";
            
            $this->db->query("update accounting.saldo_kode_aktivitas
                              set total_b= total_b + ".$total_revisi.",
                              koreksi= koreksi + (".$total_revisi."),
                              insert_date=now()
                              where kode_pt='".$data['kode_pt']."' and
                              tahun='".$data['tahun']."'  and
                              bulan='".$data['bulan']."' and
                              kode_activity='".$level1."' and kode_blok='".$data['kode_blok'][$i]."'");



          //update kode_perkiraan  
          $qry = $this->db->query("select kode_perkiraan from accounting.setup_kode_activity where kode_pt='".$data['kode_pt']."' and kode_activity = '".$kode_account."'");
          $rs = $qry->result();
          $this->db->query("update accounting.saldo_kode_perkiraan
                              set bkoreksi= bkoreksi + (".$total_revisi."),
                              bsaldo_akhir= bsaldo_akhir + (".$total_revisi."),
                              insert_date=now()
                              where kode_pt='".$data['kode_pt']."' and
                              tahun='".$data['tahun']."'  and
                              bulan='".$data['bulan']."' and
                              kode_perkiraan='".$rs[0]->kode_perkiraan."'");

      }

      $this->db->query("update accounting.revisi_budget_heading set tgl_posting=now() ,insert_date=now() where no_transaksi='".$data['no_transaksi']."'");
      $this->db->trans_complete();
      $container = $data['no_transaksi'];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'delete : posting trans revisi budget | '.
      'data : '.$container;
      $this->master->log($string);
      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
        return true;
      }
    }

    public function get_periode_akuntansi($data){

      $sql = $this->db->query("SELECT BULAN, TAHUN FROM accounting.setup_periode_akuntansi WHERE kode_pt = '".$data['site']."' AND status = 'YES'");
      return $sql->result();
    }

    public function get_last_nojurnal($data){
       $sql = $this->db->query("SELECT (CASE WHEN (trim(substring(no_jurnal from 18 for 4)) IS NULL OR trim(substring(no_jurnal from 18 for 4)) = ' ') 
                                    THEN '0' ELSE trim(substring(no_jurnal from 18 for 4)) END) AS no_akhir
                                    FROM accounting.jurnal_memorial_heading
                                    WHERE trim(substring(no_jurnal from 12 for 5)) = '".$data['site']."'
                                    AND trim(substring(no_jurnal from 9 for 2)) = 'JT'
                                    AND CAST(coalesce(
                                      (CASE WHEN (trim(substring(no_jurnal from 0 for 5)) IS NULL OR trim(substring(no_jurnal from 0 for 5)) = '') 
                                      THEN '0' ELSE trim(substring(no_jurnal from 0 for 5)) 
                                      END) ,'0') as integer) = '".$data['tahun']."'
                                    AND CAST(coalesce(
                                      (CASE WHEN (trim(substring(no_jurnal from 6 for 2)) IS NULL OR trim(substring(no_jurnal from 6 for 2)) = '') 
                                      THEN '0' ELSE trim(substring(no_jurnal from 6 for 2)) 
                                      END) ,'0') as integer) = '".$data['bulan']."'
                                    AND status = '2'
                                    GROUP by no_akhir ORDER by no_akhir desc LIMIT 1");
      if($sql->num_rows() > 0){
        return intval($sql->row('no_akhir')); 
      }else{
        return '0';
      } 
      
    }

    public function get_bpu_open($data) {
      $where ="";
      if (isset($data['tanggal']) && $data['tanggal']!= ""){

        $where .=" and tgl_realisasi <='".$data['tanggal']."'";
      }
      $query =  $this->db->query("SELECT no_transaksi,keterangan,coalesce(total,0)  as total,to_char(tgl_transaksi,'DD/MM/YYYY') as tgl_transaksi,
                                  coalesce(to_char(tgl_realisasi,'DD/MM/YYYY'),'') as tgl_realisasi , 
                                  case 
                                      when jenis_transaksi = '1' THEN
                                         'PENERIMAAN'
                                      else
                                        'PENGELURAN'
                                      end as jenis_transaksi
                                  FROM accounting.transaksi_pp_heading 
                                  WHERE flag <> 'true'  and  kode_pt='".$data['kode_pt']."' ".$where." order by date(tgl_transaksi)");
      return $query->result();
  }

  public function insert_tglrealisasi_bpu($data,$dataDetail){

      $this->db->trans_start();

      $awal=0;
      $akhir=count($dataDetail['no_bpu_update']) - 1;
      for ($i = $awal ; $i <= $akhir ; $i++  ){
        $tgl_realisasi = $dataDetail['tgl_realisasi_update'][$i];
        if ($tgl_realisasi != ''){
          $this->db->query("update accounting.transaksi_pp_heading set tgl_realisasi ='".$tgl_realisasi."' where kode_pt='".$data['kode_pt']."' and no_transaksi='".$dataDetail['no_bpu_update'][$i]."'" );
        }
     
      }
     
      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
         $this->master->log('update tanggal realisasi');
        return true;
      }
   }

   public function proses_batal_closing($data){
    $this->db->trans_start();

    //Query mengambil labarugi tahun berjalan
    $sql1 = $this->db->query("SELECT
                              a.KODE_PERKIRAAN,
                              (
                                ((SELECT COALESCE(sum(a.SALDO_AKHIR),0)
                                FROM accounting.saldo_kode_perkiraan a
                                WHERE substr(a.KODE_PERKIRAAN,1,1)='7' and
                                a.LEVEL='5' AND 
                                a.BULAN='".$data['bulan_sebelumnya']."' AND
                                a.TAHUN='".$data['tahun_sebelumnya']."' AND a.KODE_PT='".$data['kode_pt']."') 
                                +
                                (SELECT COALESCE(sum(a.SALDO_AKHIR),0)
                                FROM accounting.saldo_kode_perkiraan a
                                WHERE substr(a.KODE_PERKIRAAN,1,1)='4' and
                                a.LEVEL='5' AND 
                                a.BULAN='".$data['bulan_sebelumnya']."' AND
                                a.TAHUN='".$data['tahun_sebelumnya']."' AND a.KODE_PT='".$data['kode_pt']."') )

                                - 

                                ((SELECT COALESCE(sum(a.SALDO_AKHIR),0)
                                FROM accounting.saldo_kode_perkiraan a
                                WHERE substr(a.KODE_PERKIRAAN,1,1)='5' and
                                a.LEVEL='5' AND 
                                a.BULAN='".$data['bulan_sebelumnya']."' AND
                                a.TAHUN='".$data['tahun_sebelumnya']."' AND a.KODE_PT='".$data['kode_pt']."') 
                                + 
                                (SELECT COALESCE(sum(a.SALDO_AKHIR),0)
                                FROM accounting.saldo_kode_perkiraan a
                                WHERE substr(a.KODE_PERKIRAAN,1,1)='6' and
                                a.LEVEL='5' AND 
                                a.BULAN='".$data['bulan_sebelumnya']."' AND
                                a.TAHUN='".$data['tahun_sebelumnya']."' AND a.KODE_PT='".$data['kode_pt']."')
                                + 
                                (SELECT COALESCE(sum(a.SALDO_AKHIR),0)
                                FROM accounting.saldo_kode_perkiraan a
                                WHERE substr(a.KODE_PERKIRAAN,1,1)='8' and
                                a.LEVEL='5' AND 
                                a.BULAN='".$data['bulan_sebelumnya']."' AND
                                a.TAHUN='".$data['tahun_sebelumnya']."' AND a.KODE_PT='".$data['kode_pt']."')
                                + 
                                (SELECT COALESCE(sum(a.SALDO_AKHIR),0)
                                FROM accounting.saldo_kode_perkiraan a
                                WHERE substr(a.KODE_PERKIRAAN,1,1)='9' and
                                a.LEVEL='5' AND 
                                a.BULAN='".$data['bulan_sebelumnya']."' AND
                                a.TAHUN='".$data['tahun_sebelumnya']."' AND a.KODE_PT='".$data['kode_pt']."'))
                              ) as saldo_akhir
                              FROM accounting.setup_kode_laba_rugi a
                              WHERE a.JENIS_TUTUP='TB' 
                              AND a.KODE_PT='".$data['kode_pt']."'");
    $rowTb = $sql1->result();
    $var['kode_tb'] = $rowTb[0]->kode_perkiraan;
    $var['nilai_tb'] = $rowTb[0]->saldo_akhir;

    // end query ambil nilai laba rugi berjalan

    // update nilai laba rugi berjalan
   //update level 5
    $kode_account = $var['kode_tb'];

    $this->db->query("update accounting.saldo_kode_perkiraan set 
                      jumlah = jumlah - ('".$var['nilai_tb']."'),
                      saldo_akhir = saldo_akhir - ('".$var['nilai_tb']."') ,
                      insert_date=now()
                      where kode_pt='".$data['kode_pt']."' and
                      tahun='".$data['tahun_sebelumnya']."'  and
                      bulan='".$data['bulan_sebelumnya']."' and
                      kode_perkiraan='".$kode_account."'");

    //update level 4
    $level4 = substr($kode_account,0,6)."00";

    $this->db->query("update accounting.saldo_kode_perkiraan
                      set 
                      jumlah = jumlah - ('".$var['nilai_tb']."'),
                      saldo_akhir = saldo_akhir - ('".$var['nilai_tb']."') ,
                      insert_date=now()
                      where kode_pt='".$data['kode_pt']."' and
                      tahun='".$data['tahun_sebelumnya']."'  and
                      bulan='".$data['bulan_sebelumnya']."' and
                      kode_perkiraan='".$level4."'");

    // //update level 3
    $level3 = substr($kode_account,0,4)."0000";

    $this->db->query("update accounting.saldo_kode_perkiraan
                set 
                jumlah = jumlah - ('".$var['nilai_tb']."'),
                saldo_akhir = saldo_akhir - ('".$var['nilai_tb']."') ,
                  insert_date=now()
                where kode_pt='".$data['kode_pt']."' and
                tahun='".$data['tahun_sebelumnya']."'  and
                bulan='".$data['bulan_sebelumnya']."' and
                kode_perkiraan='".$level3."'");

    // //update level 2
    $level2 = substr($kode_account,0,2)."000000";

     $this->db->query("update accounting.saldo_kode_perkiraan
                  set 
                  jumlah = jumlah - ('".$var['nilai_tb']."'),
                  saldo_akhir = saldo_akhir - ('".$var['nilai_tb']."') ,
                  insert_date=now()
                  where kode_pt='".$data['kode_pt']."' and
                  tahun='".$data['tahun_sebelumnya']."'  and
                  bulan='".$data['bulan_sebelumnya']."' and
                  kode_perkiraan='".$level2."'");

    // //update level 1
    $level1 = substr($kode_account,0,1)."0000000";
    
    $this->db->query("update accounting.saldo_kode_perkiraan
                  set 
                  jumlah = jumlah - ('".$var['nilai_tb']."'),
                  saldo_akhir = saldo_akhir - ('".$var['nilai_tb']."') ,
                  insert_date=now()
                  where kode_pt='".$data['kode_pt']."' and
                  tahun='".$data['tahun_sebelumnya']."'  and
                  bulan='".$data['bulan_sebelumnya']."' and
                  kode_perkiraan='".$level1."'");
    // end update laba rugi berjalan


    //update saldo jadi 0 
      $this->db->query("update accounting.saldo_kode_perkiraan
                        set 
                        saldo_awal=0,
                        jumlah = 0,
                        saldo_akhir = 0,
                        insert_date=now()
                        where kode_pt='".$data['kode_pt']."' and
                        tahun='".$data['tahun']."'  and
                        bulan='".$data['bulan']."'");
    //end saldo jadi 0 

    //set periode akuntansi
      $this->db->query("update accounting.setup_periode_akuntansi set status='f' where 
                        kode_pt='".$data['kode_pt']."' and
                        tahun='".$data['tahun']."'  and
                        bulan='".$data['bulan']."'");
      $this->db->query("update accounting.setup_periode_akuntansi set status='t' where 
                        kode_pt='".$data['kode_pt']."' and
                        tahun='".$data['tahun_sebelumnya']."'  and
                        bulan='".$data['bulan_sebelumnya']."'");
     //end  set periode akuntansi

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{         
      $this->master->log('Proses batal closing');
      return true;
    } 
  }

  public function fetch_site_data_full($data = "") {
    
    $query = $this->db->query("SELECT a.kode_pt,a.nama_pt,
                              a.no_lokasi,a.area,a.option_level,a.status_aktif,b.multiplier,
                              a.npk_ktu,a.npk_gudang,a.pt
                              FROM accounting.tperusahaan a
                              LEFT JOIN payroll.parameter b ON a.kode_pt = b.kode_pt
                              
                              ORDER BY a.kode_pt");

    if ($query->num_rows() > 0) {
      return $query->result() ;
    }else{
      return false;
    }
  }


  public function model_posting_pp_sampai_dummy($param,&$status,&$no_trans){
      $this->db->trans_start();

      $query1 = $this->db->query("DROP TABLE IF EXISTS temp_jurnal_posting");
      $query2 = $this->db->query("SELECT BULAN, TAHUN FROM accounting.setup_periode_akuntansi WHERE kode_pt = '".$param['site_id']."' AND status = 'YES'");
      $query3 = $this->db->query("SELECT lokasi FROM accounting.setup_lokasi WHERE aktif = 'YES'");
      //di comment karena input tgl realisasi belum berjalan
      $query21 = $this->db->query("SELECT tph.kode_pt,
                                tph.no_transaksi,
                                tpd.no_faktur,
                                tph.status_transaksi,
                                tph.jenis_transaksi,
                                tph.total,
                                tph.kode_perkiraan,tph.is_approved,tph.id_posting,tph.tgl_transaksi
                                FROM accounting.transaksi_pp_heading tph
                                INNER JOIN accounting.transaksi_pp_detail tpd ON tph.kode_pt = tpd.kode_pt
                                AND tph.no_transaksi = tpd.no_transaksi
                               
                                where tph.flag <> 'true'");

      $query_nj = $this->db->query("SELECT (CASE WHEN (trim(substring(no_jurnal from 18 for 4)) IS NULL OR trim(substring(no_jurnal from 18 for 4)) = ' ') 
                                    THEN '0' ELSE trim(substring(no_jurnal from 18 for 4)) END) AS no_akhir
                                    FROM accounting.jurnal_memorial_heading
                                    WHERE trim(substring(no_jurnal from 12 for 5)) = '".$param['site_id']."'
                                    AND trim(substring(no_jurnal from 9 for 2)) = 'JT'
                                    AND CAST(coalesce(
                                      (CASE WHEN (trim(substring(no_jurnal from 0 for 5)) IS NULL OR trim(substring(no_jurnal from 0 for 5)) = '') 
                                      THEN '0' ELSE trim(substring(no_jurnal from 0 for 5)) 
                                      END) ,'0') as integer) = '".$query2->row('tahun')."'
                                    AND CAST(coalesce(
                                      (CASE WHEN (trim(substring(no_jurnal from 6 for 2)) IS NULL OR trim(substring(no_jurnal from 6 for 2)) = '') 
                                      THEN '0' ELSE trim(substring(no_jurnal from 6 for 2)) 
                                      END) ,'0') as integer) = '".$query2->row('bulan')."'
                                    
                                    GROUP by no_akhir ORDER by no_akhir desc LIMIT 1");
      
      $no_nj = intval($query_nj->row('no_akhir'));
      $not_approved=0;
      foreach ($query21->result() as $row1){
        //pragma mark bom
          $is_approved = $row1->is_approved;
          $id_posting = $row1->id_posting;

          if($is_approved != 't' && is_numeric($id_posting)){
            $not_approved +=1;
            $no_trans .=$row1->no_transaksi."<br>"; 
          }else if($not_approved == 0){
            $no_nj += 1;
            $complete_nj = intval($query2->row('tahun')).'/'.str_pad(intval($query2->row('bulan')),'2','0',STR_PAD_LEFT).'/JT/'.$param['site_id'].'-'.str_pad($no_nj,'4','0',STR_PAD_LEFT).'.'.$this->session->userdata['logged_in']['ho_site'].'-'.$this->session->userdata['logged_in']['iduser'];
            
            if ($row1->status_transaksi == '1') {
              $query_bpu = $this->db->query("SELECT total 
                                        FROM accounting.transaksi_pp_heading tph
                                        WHERE tph.KODE_PT = '".$row1->kode_pt."'
                                        AND tph.NO_TRANSAKSI = '".$row1->no_transaksi."' LIMIT 1");

              $query_fk = $this->db->query("SELECT no_faktur 
                                        FROM accounting.transaksi_pp_detail tph
                                        WHERE tph.KODE_PT = '".$row1->kode_pt."'
                                        AND tph.NO_TRANSAKSI = '".$row1->no_transaksi."'");
              $nilai_db = 0;
              $nilai_kr = 0;
              $nilai_vc = 0;
              $nilai_bpu = 0;

              foreach ($query_fk->result() as $row_fk){
                $query_db = $this->db->query("SELECT SUM((CASE 
                                          WHEN a.status = 'K' THEN jumlah  
                                            ELSE '0' 
                                          END)) jumlah_debet
                                          FROM accounting.transaksi_voucher_detail a
                                          left join accounting.setup_kode_perkiraan b on a.kode_pt=b.kode_pt and a.kode_perkiraan=b.kode_perkiraan
                                          WHERE a.KODE_PT = '".$row1->kode_pt."'
                                          AND a.NO_TRANSAKSI = '".$row_fk->no_faktur."'");

                $query_kr = $this->db->query("SELECT SUM((CASE 
                                          WHEN a.status = 'D' THEN jumlah  
                                            ELSE '0' 
                                          END)) jumlah_kredit
                                          FROM accounting.transaksi_voucher_detail a
                                          left join accounting.setup_kode_perkiraan b on a.kode_pt=b.kode_pt and a.kode_perkiraan=b.kode_perkiraan
                                          WHERE a.KODE_PT = '".$row1->kode_pt."'
                                          AND a.NO_TRANSAKSI = '".$row_fk->no_faktur."'");

                $nilai_db += floatval($query_db->row('jumlah_debet'));
                $nilai_kr += floatval($query_kr->row('jumlah_kredit'));
              }
              
              $nilai_db += $query_bpu->row('total');
              $nilai_kr = $nilai_kr; 
              
              if (abs(round($nilai_db)) != round($nilai_kr)) {
                $status= "not_balance";

                $no_trans = $row1->no_transaksi;
                return false;
              }else{
                //"QDELETE TEMP JURNAL POSTING"
                $query4 = $this->db->query("CREATE TEMP TABLE temp_jurnal_posting AS 
                                        SELECT '".$complete_nj."'::character(35) AS NO_JURNAL, 
                                        tph.KODE_PT, 
                                        tph.KETERANGAN::character(300) AS KETERANGAN, 
                                        '".$query2->row('bulan')."'::character(2) AS BULAN, 
                                        '".$query2->row('tahun')."'::character(4) AS TAHUN, 
                                        '".$query3->row('lokasi')."'::character(3) AS LOKASI, 
                                        tph.tgl_realisasi AS TGL_JURNAL, 
                                        tph.DEPT, 
                                        tph.FLAG, 
                                        tph.STATUS, 
                                        tph.KODE_LOKASI, 
                                        tph.KODE_ACTIVITY, 
                                        skp.KODE_PERKIRAAN, 
                                        skp.KODE_AKUMULASI, 
                                        tph.TOTAL::double precision AS JUMLAH_DEBET, 
                                        0::double precision AS JUMLAH_KREDIT, 
                                        now() AS TGL_POSTING, 
                                        '".$this->session->userdata['logged_in']['npk']."'::character(20) AS ID_POSTING, 
                                        '5'::character(1) AS LVL, 
                                        'K'::character(1) AS STS_SK, 
                                        'D'::character(1) AS STS,
                                        '-'::character(5) AS TM
                                        FROM accounting.transaksi_pp_heading tph
                                        INNER JOIN accounting.setup_kode_perkiraan skp ON tph.KODE_PT = skp.KODE_PT AND tph.KODE_PERKIRAAN = skp.KODE_PERKIRAAN
                                        INNER JOIN accounting.transaksi_pp_detail tpd ON tph.NO_TRANSAKSI = tpd.NO_TRANSAKSI AND tph.KODE_PT = tpd.KODE_PT
                                        INNER JOIN accounting.transaksi_voucher_heading tvh ON tpd.NO_FAKTUR = tvh.NO_TRANSAKSI AND tpd.KODE_PT = tvh.KODE_PT
                                        WHERE tph.KODE_PT = '".$row1->kode_pt."'
                                        AND tph.FLAG = 'FALSE' 
                                        AND tph.STATUS = '2' 
                                        AND tph.NO_TRANSAKSI = '".$row1->no_transaksi."'
                                        GROUP BY tph.NO_TRANSAKSI,tph.kode_pt,tph.dept,skp.kode_perkiraan,skp.KODE_AKUMULASI");
                
                //"QMAKE TEMP JURNAL POSTING PP HEADING MASUK"
                $query5 = $this->db->query("INSERT INTO accounting.jurnal_memorial_heading 
                                          ( DEPT, NO_JURNAL, NO_REFERENSI, KODE_PT, BULAN, TAHUN, LOKASI, TGL_JURNAL, KETERANGAN, FLAG, TOTAL_DEBET, TOTAL_KREDIT, TGL_POSTING, ID_POSTING, TGL_ENTRY, STATUS, JENIS )
                                          SELECT DEPT, 
                                          '".$complete_nj."'::character(35) AS NO_JURNAL, 
                                          '".$row1->no_transaksi."'::character(100) AS REFERENSI, 
                                          KODE_PT, 
                                          BULAN, 
                                          TAHUN, 
                                          LOKASI, 
                                          '".$row1->tgl_realisasi."' , 
                                          KETERANGAN, 
                                          'F' AS FLAG, 
                                          ".$nilai_db.", 
                                          ".$nilai_kr.", 
                                          now() AS TGL_POSTING, 
                                          '".$this->session->userdata['logged_in']['npk']."'::character(20) AS USER_ID, 
                                          now() AS TGL_ENTRY, 
                                          '2'::character(1) AS STATUS, 
                                          ('".$row1->status_transaksi."'||'".$row1->jenis_transaksi."')::character(2) AS JENIS
                                          FROM temp_jurnal_posting");

                $query7 = $this->db->query("INSERT INTO temp_jurnal_posting
                                        ( NO_JURNAL, KODE_PT, KETERANGAN, BULAN, TAHUN, LOKASI, TGL_JURNAL, FLAG, STATUS, KODE_LOKASI, KODE_ACTIVITY, KODE_PERKIRAAN, KODE_AKUMULASI, JUMLAH_DEBET, JUMLAH_KREDIT, TGL_POSTING, ID_POSTING, LVL, STS_SK, STS, TM)
                                        SELECT '".$complete_nj."'::character(35) AS NO_JURNAL, 
                                        tvd.KODE_PT, 
                                        tvh.KETERANGAN, 
                                        '".$query2->row('bulan')."'::character(2) AS BULAN, 
                                        '".$query2->row('tahun')."'::character(4) AS TAHUN, 
                                        '".$query3->row('lokasi')."'::character(3) AS LOKASI, 
                                        tph.TGL_TRANSAKSI AS TGL_JURNAL, 
                                        tph.FLAG, 
                                        tph.STATUS_TRANSAKSI, 
                                        tvd.KODE_LOKASI, 
                                        tvd.KODE_ACTIVITY, 
                                        tvd.KODE_PERKIRAAN, 
                                        skp.KODE_AKUMULASI,
                                        (CASE 
                                          WHEN tvd.status = 'K' THEN tvd.jumlah 
                                          ELSE '0' 
                                        END)::double precision AS JUMLAH_DEBET,
                                        (CASE 
                                          WHEN tvd.status = 'D' THEN tvd.jumlah  
                                          ELSE '0' 
                                        END)::double precision AS JUMLAH_KREDIT,
                                        now() AS TGL_POSTING, 
                                        '".$this->session->userdata['logged_in']['npk']."'::character(20) AS USER_ID, 
                                        '5'::character(1) AS LVL,
                                        (CASE 
                                          WHEN upper(x.status) = 'D' THEN 'D' 
                                          ELSE 'K'
                                        END) AS STS_SK,
                                        (CASE 
                                          WHEN upper(tvd.status) = 'D' THEN 'K' 
                                          ELSE 'D'
                                        END) AS STS,
                                        tvd.tm
                                        FROM accounting.transaksi_pp_heading tph
                                        INNER JOIN accounting.transaksi_pp_detail tpd ON tph.NO_TRANSAKSI = tpd.NO_TRANSAKSI AND tph.KODE_PT = tpd.KODE_PT
                                        INNER JOIN accounting.transaksi_voucher_heading tvh
                                          INNER JOIN accounting.transaksi_voucher_detail tvd
                                          ON tvh.KODE_PT = tvd.KODE_PT AND tvh.NO_TRANSAKSI = tvd.NO_TRANSAKSI
                                            INNER JOIN accounting.setup_kode_perkiraan skp
                                              ON tvd.KODE_PT = skp.KODE_PT AND tvd.KODE_PERKIRAAN = skp.KODE_PERKIRAAN 
                                          ON tpd.KODE_PT = tvd.KODE_PT AND tpd.NO_FAKTUR = tvd.NO_TRANSAKSI
                                        left join accounting.setup_kode_perkiraan x on x.kode_pt=tvd.kode_pt and x.kode_perkiraan=tvd.kode_perkiraan
                                        WHERE tvd.KODE_PT = '".$row1->kode_pt."'
                                        AND tph.FLAG = 'No' 
                                        AND tph.STATUS_TRANSAKSI = '".$row1->status_transaksi."' 
                                        AND tpd.NO_TRANSAKSI = '".$row1->no_transaksi."'");
              }
            }else if($row1->status_transaksi == '2'){
              $query_bpu = $this->db->query("SELECT total 
                                        FROM accounting.transaksi_pp_heading tph
                                        WHERE tph.KODE_PT = '".$row1->kode_pt."'
                                        AND tph.NO_TRANSAKSI = '".$row1->no_transaksi."' LIMIT 1");

              $query_fk = $this->db->query("SELECT no_faktur 
                                        FROM accounting.transaksi_pp_detail tph
                                        WHERE tph.KODE_PT = '".$row1->kode_pt."'
                                        AND tph.NO_TRANSAKSI = '".$row1->no_transaksi."'");
              $nilai_db = 0;
              $nilai_kr = 0;
              $nilai_vc = 0;
              $nilai_bpu = 0;

              foreach ($query_fk->result() as $row_fk){
                $query_db = $this->db->query("SELECT SUM((CASE 
                                          WHEN a.status = 'D' THEN jumlah  
                                            ELSE '0' 
                                          END)) jumlah_debet
                                          FROM accounting.transaksi_voucher_detail a
                                          left join accounting.setup_kode_perkiraan b on a.kode_pt=b.kode_pt and a.kode_perkiraan=b.kode_perkiraan
                                          WHERE a.KODE_PT = '".$row1->kode_pt."'
                                          AND a.NO_TRANSAKSI = '".$row_fk->no_faktur."'");

                $query_kr = $this->db->query("SELECT SUM((CASE 
                                          WHEN a.status = 'K' THEN jumlah  
                                            ELSE '0' 
                                          END)) jumlah_kredit
                                          FROM accounting.transaksi_voucher_detail a
                                          left join accounting.setup_kode_perkiraan b on a.kode_pt=b.kode_pt and a.kode_perkiraan=b.kode_perkiraan
                                          WHERE a.KODE_PT = '".$row1->kode_pt."'
                                          AND a.NO_TRANSAKSI = '".$row_fk->no_faktur."'");

                $nilai_db += floatval($query_db->row('jumlah_debet'));
                $nilai_kr += floatval($query_kr->row('jumlah_kredit'));
              }
              
              $nilai_db = $nilai_db;
              $nilai_kr += $query_bpu->row('total');
       
              if (abs(round($nilai_db)) != round($nilai_kr)) {

                $status= "not_balance";
                $no_trans = $row1->no_transaksi;
                return false;
              }else{
                $query4 = $this->db->query("CREATE TEMP TABLE temp_jurnal_posting AS 
                                        SELECT 
                                        tph.DEPT, 
                                        '".$complete_nj."'::character(35) AS NO_JURNAL, 
                                        tph.KODE_PT, 
                                        tph.KETERANGAN::character(300) AS KETERANGAN, 
                                        '".$query2->row('bulan')."'::character(2) AS BULAN, 
                                        '".$query2->row('tahun')."'::character(4) AS TAHUN, 
                                        '".$query3->row('lokasi')."'::character(3) AS LOKASI, 
                                        tph.tgl_realisasi AS TGL_JURNAL,
                                        tph.FLAG, 
                                        tph.STATUS, 
                                        tph.KODE_LOKASI, 
                                        tph.KODE_ACTIVITY, 
                                        skp.KODE_PERKIRAAN, 
                                        skp.KODE_AKUMULASI, 
                                        tph.TOTAL::double precision AS JUMLAH_KREDIT, 
                                        0::double precision AS JUMLAH_DEBET,
                                        now() AS TGL_POSTING, 
                                        '".$this->session->userdata['logged_in']['npk']."'::character(20) AS ID_POSTING, 
                                        '5'::character(1) AS LVL, 
                                        'K'::character(1) AS STS, 
                                        'D'::character(1) AS STS_SK,
                                        '-'::character(5) AS TM
                                        FROM accounting.transaksi_pp_heading tph
                                        INNER JOIN accounting.setup_kode_perkiraan skp ON tph.KODE_PT = skp.KODE_PT AND tph.KODE_PERKIRAAN = skp.KODE_PERKIRAAN
                                        INNER JOIN accounting.transaksi_pp_detail tpd ON tph.NO_TRANSAKSI = tpd.NO_TRANSAKSI AND tph.KODE_PT = tpd.KODE_PT
                                        INNER JOIN accounting.transaksi_voucher_heading tvh ON tpd.NO_FAKTUR = tvh.NO_TRANSAKSI AND tpd.KODE_PT = tvh.KODE_PT
                                        WHERE tph.KODE_PT = '".$row1->kode_pt."'
                                        AND tph.FLAG = 'FALSE' 
                                        AND tph.STATUS = '2' 
                                        AND tph.NO_TRANSAKSI = '".$row1->no_transaksi."'
                                        GROUP BY tph.NO_TRANSAKSI,tph.kode_pt,tph.dept,skp.kode_perkiraan,skp.KODE_AKUMULASI");

                $query5 = $this->db->query("INSERT INTO accounting.jurnal_memorial_heading 
                                        ( DEPT, NO_JURNAL, NO_REFERENSI, KODE_PT, BULAN, TAHUN, LOKASI, TGL_JURNAL, KETERANGAN, FLAG, TOTAL_DEBET, TOTAL_KREDIT, TGL_POSTING, ID_POSTING, TGL_ENTRY, STATUS, JENIS )
                                        SELECT DEPT, 
                                        '".$complete_nj."'::character(35) AS NO_JURNAL, 
                                        '".$row1->no_transaksi."'::character(30) AS REFERENSI, 
                                        KODE_PT, 
                                        BULAN, 
                                        TAHUN, 
                                        LOKASI, 
                                        '".$row1->tgl_realisasi."' , 
                                        KETERANGAN, 
                                        'F' AS FLAG, 
                                        ".$nilai_db.", 
                                          ".$nilai_kr.",  
                                        now() AS TGL_POSTING, 
                                        '".$this->session->userdata['logged_in']['npk']."'::character(20) AS USER_ID, 
                                        now() AS TGL_ENTRY, 
                                        '2'::character(1) AS STATUS, 
                                        ('".$row1->status_transaksi."'||'".$row1->jenis_transaksi."')::character(2) AS JENIS
                                        FROM temp_jurnal_posting");

                $query7 = $this->db->query("INSERT INTO temp_jurnal_posting
                                      ( NO_JURNAL, KODE_PT, KETERANGAN, BULAN, TAHUN, LOKASI, TGL_JURNAL, FLAG, STATUS, KODE_LOKASI, KODE_ACTIVITY, KODE_PERKIRAAN, KODE_AKUMULASI, JUMLAH_DEBET, JUMLAH_KREDIT, TGL_POSTING, ID_POSTING, LVL, STS_SK, STS, TM )
                                      SELECT '".$complete_nj."'::character(35) AS NO_JURNAL, 
                                      tvd.KODE_PT, 
                                      tvh.KETERANGAN, 
                                      '".$query2->row('bulan')."'::character(2) AS BULAN, 
                                      '".$query2->row('tahun')."'::character(4) AS TAHUN, 
                                      '".$query3->row('lokasi')."'::character(3) AS LOKASI, 
                                      tph.TGL_TRANSAKSI AS TGL_JURNAL, 
                                      tph.FLAG, 
                                      tph.STATUS_TRANSAKSI, 
                                      tvd.KODE_LOKASI, 
                                      tvd.KODE_ACTIVITY, 
                                      tvd.KODE_PERKIRAAN, 
                                      skp.KODE_AKUMULASI,
                                      (CASE 
                                        WHEN tvd.status = 'D' THEN tvd.jumlah  
                                        ELSE '0' 
                                      END)::double precision AS JUMLAH_DEBET,
                                      (CASE 
                                        WHEN tvd.status = 'K' THEN tvd.jumlah  
                                        ELSE '0' 
                                      END)::double precision AS JUMLAH_KREDIT,
                                      now() AS TGL_POSTING, 
                                      '".$this->session->userdata['logged_in']['npk']."'::character(20) AS USER_ID, 
                                      '5'::character(1) AS LVL,
                                      (CASE 
                                        WHEN upper(tvd.status) = 'K' THEN 'K' 
                                        ELSE 'D'
                                      END) AS STS_SK,
                                      tvd.status AS STS,
                                      tvd.tm
                                      FROM accounting.transaksi_pp_heading tph
                                      INNER JOIN accounting.transaksi_pp_detail tpd ON tph.NO_TRANSAKSI = tpd.NO_TRANSAKSI AND tph.KODE_PT = tpd.KODE_PT
                                      INNER JOIN accounting.transaksi_voucher_heading tvh
                                        INNER JOIN accounting.transaksi_voucher_detail tvd
                                        ON tvh.KODE_PT = tvd.KODE_PT AND tvh.NO_TRANSAKSI = tvd.NO_TRANSAKSI
                                          INNER JOIN accounting.setup_kode_perkiraan skp
                                            ON tvd.KODE_PT = skp.KODE_PT AND tvd.KODE_PERKIRAAN = skp.KODE_PERKIRAAN 
                                        ON tpd.KODE_PT = tvd.KODE_PT AND tpd.NO_FAKTUR = tvd.NO_TRANSAKSI
                                      left join accounting.setup_kode_perkiraan x on x.kode_pt=tvd.kode_pt and x.kode_perkiraan=tvd.kode_perkiraan
                                      WHERE tvd.KODE_PT = '".$row1->kode_pt."'
                                      AND tph.FLAG = 'No' 
                                      AND tph.STATUS_TRANSAKSI = '".$row1->status_transaksi."' 
                                      AND tpd.NO_TRANSAKSI = '".$row1->no_transaksi."'");
              }
            }

            $query8 = $this->db->query("INSERT INTO accounting.jurnal_memorial_detail
                                        ( NO_JURNAL, KODE_LOKASI, KODE_ACTIVITY, KODE_PERKIRAAN, KODE_PT, LOKASI, JUMLAH_DEBET, JUMLAH_KREDIT, STATUS, kel, tm ) 
                                        SELECT NO_JURNAL, 
                                        KODE_LOKASI,
                                        KODE_ACTIVITY,
                                        KODE_PERKIRAAN,
                                        KODE_PT, 
                                        LOKASI,
                                        Sum(JUMLAH_DEBET) AS JUMLAH_DEBET, 
                                        Sum(JUMLAH_KREDIT) AS JUMLAH_KREDIT, 
                                        STS, 
                                        '-',
                                        TM
                                        FROM temp_jurnal_posting
                                        GROUP BY NO_JURNAL, 
                                        KODE_PT, 
                                        BULAN, 
                                        TAHUN, 
                                        LOKASI, 
                                        KODE_LOKASI,
                                        KODE_ACTIVITY, 
                                        KODE_PERKIRAAN, 
                                        STS,
                                        TM");

            $dataPosting['kode_pt'] = $row1->kode_pt;
            $dataPosting['no_jurnal'] = $complete_nj;
            $dataPosting['bulan'] = $query2->row('bulan');
            $dataPosting['tahun'] = $query2->row('tahun');
            $this->accounting_model->posting_jm($dataPosting,'');
            
            

            $this->db->query("update accounting.transaksi_pp_heading
                              set tgl_posting=now(),
                              flag='yes',
                              insert_date=now()
                              where kode_pt='".$row1->kode_pt."'
                              AND no_transaksi='".$row1->no_transaksi."'");

            $query10 = $this->db->query("SELECT no_faktur FROM accounting.transaksi_pp_detail 
                                        WHERE kode_pt = '".$row1->kode_pt."'
                                        AND no_transaksi = '".$row1->no_transaksi."'");
            
            foreach ($query10->result() as $row){
              $this->db->query("update accounting.transaksi_voucher_heading
                              set tgl_posting=now(),
                              flag='yes'
                              where kode_pt = '".$row1->kode_pt."' 
                              AND no_transaksi = '".$row1->no_faktur."'");
            }

          $query11 = $this->db->query("DROP TABLE IF EXISTS temp_jurnal_posting"); 
          $this->db->query("update approval set tgl_posting=now() where no_transaksi='".$row1->no_transaksi."'");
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
        $container = '';
        $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
        'posting : bpu s.d '.$param['date'].' | '.
        'data : '.$container;
        $this->master->log($string);
        return true;
      } 
  }

  public function fetch_site_data_detail($data = "") {
  
    $query = $this->db->query("SELECT a.kode_pt,a.nama_pt,
                              a.no_lokasi,a.area,a.option_level,a.status_aktif,b.multiplier,
                              a.npk_ktu,a.npk_gudang
                              FROM accounting.tperusahaan a
                              LEFT JOIN payroll.parameter b ON a.kode_pt = b.kode_pt
                              WHERE grup_detail = 'D' OR grup_detail = 'd' 
                              ORDER BY a.kode_pt");

    if ($query->num_rows() > 0) {
      return $query->result() ;
    }else{
      return false;
    }
  }

  public function get_jurnal_detail($data){
      $query = $this->db->query("select * from accounting.jurnal_memorial_detail where no_jurnal='".$data['no_jurnal']."'");
      return $query->result();
  }

  public function get_last_transfer_dana($param){
      $this->db->trans_start();
      $query = $this->db->query("SELECT   ( 
                                           CASE 
                                                    WHEN ( 
                                                                      trim(substring(no_transaksi from 5 FOR 3)) IS NULL 
                                                             OR       trim(substring(no_transaksi FROM 5 FOR 3)) = ' ') THEN '0' 
                                                    ELSE trim(substring(no_transaksi FROM 5 FOR 3)) 
                                           END) AS no_akhir 
                                  FROM     accounting.transaksi_transfer_dana 
                                  WHERE    trim(substring(no_transaksi FROM 11 FOR 5)) = '".$param['kode_pt']."' 
                                  AND      cast(COALESCE( ( 
                                           CASE 
                                                    WHEN ( 
                                                                      trim(substring(no_transaksi FROM 20 FOR 4)) IS NULL 
                                                             OR       trim(substring(no_transaksi FROM 20 FOR 4)) = '') THEN '0' 
                                                    ELSE trim(substring(no_transaksi FROM 20 FOR 4)) 
                                           END) ,'0') AS integer) = date_part('year', now()) 
                                  AND      cast(COALESCE( ( 
                                           CASE 
                                                    WHEN ( 
                                                                      trim(substring(no_transaksi FROM 17 FOR 2)) IS NULL 
                                                             OR       trim(substring(no_transaksi FROM 17 FOR 2)) = '') THEN '0' 
                                                    ELSE trim(substring(no_transaksi FROM 17 FOR 2)) 
                                           END) ,'0') AS integer) = date_part('month', now()) 
                                  AND      trim(substring(no_transaksi FROM 25 FOR 2)) = 
                                           ( 
                                                  SELECT no_lokasi 
                                                  FROM   accounting.tperusahaan 
                                                  WHERE  kode_pt = '".$param['kode_pt']."') 
                                  AND      trim(id_posting) = '".trim($this->session->userdata['logged_in']['npk'])."' 
                                  GROUP BY no_transaksi 
                                  ORDER BY no_transaksi DESC limit 1");
      $this->db->trans_complete();
      return $query->result();
  }

  public function list_transfer_dana($data,$limit ='', $offset ='',$filter = 'and') {

        $where = "";
        $limitOffset = "";
        
        if(isset($data['search']) && $data['search'] != ''){
            $where .= " and (upper(b.nama_pt) like '%".$data['search'] ."%'";
              $where .= "or upper(a.keterangan) like '%".$data['search'] ."%'";
            $where .= " or upper(a.no_transaksi) like'%".$data['search'] ."%')";  
        }

        if (isset($data['kode_pt']) && $data['kode_pt'] != ""){
              $where .= " and upper(a.kode_pt) = '".$data['kode_pt'] ."' "; 
        }

        if (isset($data['nama_pt']) &&  $data['nama_pt'] != ""){
            $where .= " and upper(b.nama_pt) = '".$data['nama_pt'] ."' ";
        }

        if (isset($data['no_transaksi']) &&  $data['no_transaksi'] != ""){
            $where .= " and upper(a.no_transaksi) = '".$data['no_transaksi'] ."' ";
        }




         if ($filter == 'or'){       
             $where .= " and (a.tgl_posting is null) " ;
         }

        if (($limit !='') || ($offset != '')){
          $limitOffset .="limit ".$limit." offset ".$offset;
        }


        $query = $this->db->query("select a.lokasi,a.kode_pt,a.no_transaksi,
                to_char(tgl_transaksi,'DD/MM/YYYY') as tgl_transaksi,
                to_char(tgl_posting,'DD/MM/YYYY') as tgl_posting,
                b.nama_pt,e.nama_pt as nama_pt_tujuan,a.keterangan_penerimaan,a.total,a.kode_pt_penerima,a.keterangan_pengeluaran,a.kode_perkiraan_pengeluaran_a,a.kode_aktivitas_pengeluaran_a,a.status_pengeluaran_a,a.debit_pengeluaran_a,a.kredit_pengeluaran_a,
                a.kode_perkiraan_pengeluaran_b,a.kode_aktivitas_pengeluaran_b,a.status_pengeluaran_b,a.debit_pengeluaran_b,a.kredit_pengeluaran_b,
                a.kode_perkiraan_penerimaan_a,a.kode_aktivitas_penerimaan_a,a.status_penerimaan_a,a.debit_penerimaan_a,a.kredit_penerimaan_a,
                a.kode_perkiraan_penerimaan_b,a.kode_aktivitas_penerimaan_b,a.status_penerimaan_b,a.debit_penerimaan_b,a.kredit_penerimaan_b,
                a.id_posting,a.flag,a.kode_npk1,a.kode_npk2,a.kode_npk3,mb1.nama as nama_1,mb2.nama as nama_2,mb3.nama as nama_3,mb4.nama as nama_4,a.kode_npk4 as kode_npk4,a.is_approved,
                f.nama_perkiraan as nama_perkiraan_pengeluaran_a,
                g.nama_perkiraan as nama_perkiraan_pengeluaran_b,
                h.nama_perkiraan as nama_perkiraan_penerimaan_a,
                i.nama_perkiraan as nama_perkiraan_penerimaan_b,a.bank_penerima,a.bank_pengeluaran,j.nama_perkiraan as nama_bank_pengeluaran,k.nama_perkiraan as nama_bank_penerima
                from accounting.transaksi_transfer_dana a
                left join accounting.tperusahaan b on a.kode_pt=b.kode_pt
                left join accounting.tperusahaan e on a.kode_pt_penerima=e.kode_pt
                left join accounting.setup_kode_perkiraan f on a.kode_pt=f.kode_pt and a.kode_perkiraan_pengeluaran_a=f.kode_perkiraan
                left join accounting.setup_kode_perkiraan g on a.kode_pt=g.kode_pt and a.kode_perkiraan_pengeluaran_b=g.kode_perkiraan
                left join accounting.setup_kode_perkiraan h on a.kode_pt=h.kode_pt and a.kode_perkiraan_penerimaan_a=h.kode_perkiraan
                left join accounting.setup_kode_perkiraan i on a.kode_pt=i.kode_pt and a.kode_perkiraan_penerimaan_b=i.kode_perkiraan
                left join accounting.setup_kode_perkiraan j on a.kode_pt=j.kode_pt and a.bank_pengeluaran=j.kode_perkiraan
                left join accounting.setup_kode_perkiraan k on a.kode_pt=k.kode_pt and a.bank_penerima=k.kode_perkiraan
                left join payroll.master_biodata mb1 on a.kode_npk1=mb1.no_npk
                left join payroll.master_biodata mb2 on a.kode_npk2=mb2.no_npk
                left join payroll.master_biodata mb3 on a.kode_npk3=mb3.no_npk
                left join payroll.master_biodata mb4 on a.kode_npk4=mb4.no_npk              
                where 1=1
                ".$where."  ORDER BY a.insert_date desc ".$limitOffset);

        if ($query->num_rows() > 0) {
          return $query->result() ;
        }
        else{ 
          return false;
        }
  } 

   public function model_proses_transfer_dana($data){
    $this->db->trans_start();

    //get last no jurnal
    $query2 = $this->db->query("SELECT BULAN, TAHUN FROM accounting.setup_periode_akuntansi WHERE kode_pt = '".$data['kode_pt']."' AND status = 'YES'");
    $query_nj = $this->db->query("SELECT (CASE WHEN (trim(substring(no_jurnal from 18 for 4)) IS NULL OR trim(substring(no_jurnal from 18 for 4)) = ' ') 
                                    THEN '0' ELSE trim(substring(no_jurnal from 18 for 4)) END) AS no_akhir
                                    FROM accounting.jurnal_memorial_heading
                                    WHERE trim(substring(no_jurnal from 12 for 5)) = '".$data['kode_pt']."'
                                    AND trim(substring(no_jurnal from 9 for 2)) = 'JD'
                                    AND CAST(coalesce(
                                      (CASE WHEN (trim(substring(no_jurnal from 0 for 5)) IS NULL OR trim(substring(no_jurnal from 0 for 5)) = '') 
                                      THEN '0' ELSE trim(substring(no_jurnal from 0 for 5)) 
                                      END) ,'0') as integer) = '".$query2->row('tahun')."'
                                    AND CAST(coalesce(
                                      (CASE WHEN (trim(substring(no_jurnal from 6 for 2)) IS NULL OR trim(substring(no_jurnal from 6 for 2)) = '') 
                                      THEN '0' ELSE trim(substring(no_jurnal from 6 for 2)) 
                                      END) ,'0') as integer) = '".$query2->row('bulan')."'
                                    
                                    GROUP by no_akhir ORDER by no_akhir desc LIMIT 1");
      
    $no_nj = intval($query_nj->row('no_akhir'))+1;
    $no_jurnal_pengeluaran = intval($query2->row('tahun')).'/'.str_pad(intval($query2->row('bulan')),'2','0',STR_PAD_LEFT).'/JD/'.$data['kode_pt'].'-'.str_pad($no_nj,'4','0',STR_PAD_LEFT).'.'.$this->session->userdata['logged_in']['ho_site'].'-'.$this->session->userdata['logged_in']['iduser'];
    $query2 = $this->db->query("SELECT BULAN, TAHUN FROM accounting.setup_periode_akuntansi WHERE kode_pt = '".$data['kode_pt']."' AND status = 'YES'");
    $query_nj = $this->db->query("SELECT (CASE WHEN (trim(substring(no_jurnal from 18 for 4)) IS NULL OR trim(substring(no_jurnal from 18 for 4)) = ' ') 
                                    THEN '0' ELSE trim(substring(no_jurnal from 18 for 4)) END) AS no_akhir
                                    FROM accounting.jurnal_memorial_heading
                                    WHERE trim(substring(no_jurnal from 12 for 5)) = '".$data['kode_pt_penerima']."'
                                    AND trim(substring(no_jurnal from 9 for 2)) = 'JD'
                                    AND CAST(coalesce(
                                      (CASE WHEN (trim(substring(no_jurnal from 0 for 5)) IS NULL OR trim(substring(no_jurnal from 0 for 5)) = '') 
                                      THEN '0' ELSE trim(substring(no_jurnal from 0 for 5)) 
                                      END) ,'0') as integer) = '".$query2->row('tahun')."'
                                    AND CAST(coalesce(
                                      (CASE WHEN (trim(substring(no_jurnal from 6 for 2)) IS NULL OR trim(substring(no_jurnal from 6 for 2)) = '') 
                                      THEN '0' ELSE trim(substring(no_jurnal from 6 for 2)) 
                                      END) ,'0') as integer) = '".$query2->row('bulan')."'
                                    
                                    GROUP by no_akhir ORDER by no_akhir desc LIMIT 1");
    $no_nj2 = intval($query_nj->row('no_akhir'))+1;
    
    $no_jurnal_penerimaan  = intval($query2->row('tahun')).'/'.str_pad(intval($query2->row('bulan')),'2','0',STR_PAD_LEFT).'/JD/'.$data['kode_pt_penerima'].'-'.str_pad($no_nj2,'4','0',STR_PAD_LEFT).'.'.$this->session->userdata['logged_in']['ho_site'].'-'.$this->session->userdata['logged_in']['iduser'];

  //end get last no junal

    $this->db->query("DELETE FROM accounting.transaksi_transfer_dana 
                                WHERE kode_pt = ?
                                AND no_transaksi = ?",
                                array($data['kode_pt'],
                                $data['no_transaksi']));

    $this->db->query("INSERT INTO accounting.transaksi_transfer_dana(
                                        lokasi, kode_pt, kode_pt_penerima, no_transaksi, tgl_transaksi, 
                                        keterangan_pengeluaran, keterangan_penerimaan, total, kode_perkiraan_pengeluaran_a, 
                                        kode_aktivitas_pengeluaran_a, status_pengeluaran_a, debit_pengeluaran_a, 
                                        kredit_pengeluaran_a, kode_perkiraan_pengeluaran_b, kode_aktivitas_pengeluaran_b, 
                                        status_pengeluaran_b, debit_pengeluaran_b, kredit_pengeluaran_b, 
                                        kode_perkiraan_penerimaan_a, kode_aktivitas_penerimaan_a, status_penerimaan_a, 
                                        debit_penerimaan_a, kredit_penerimaan_a, kode_perkiraan_penerimaan_b, 
                                        kode_aktivitas_penerimaan_b, status_penerimaan_b, debit_penerimaan_b, 
                                        kredit_penerimaan_b, tgl_posting, id_posting, flag, insert_date, 
                                        kode_npk1, kode_npk2, kode_npk3, kode_npk4, is_approved,no_jurnal_penerimaan,no_jurnal_pengeluaran,bank_pengeluaran,bank_penerima)
                                VALUES ('".$data['lokasi']."', '".$data['kode_pt']."', '".$data['kode_pt_penerima']."', '".$data['no_transaksi']."', '".$data['tgl_transaksi']."', 
                                        '".$data['keterangan_pengeluaran']."', '".$data['keterangan_penerimaan']."', '".$data['total']."', '".$data['kode_perkiraan'][0]."', 
                                        '".$data['kode_aktivitas'][0]."', '".$data['status'][0]."', '".$this->tool_model->getAmount($data['debit'][0])."', 
                                        '".$this->tool_model->getAmount($data['kredit'][0])."', '".$data['kode_perkiraan'][1]."', '".$data['kode_aktivitas'][1]."', 
                                        '".$data['status'][1]."', '".$this->tool_model->getAmount($data['debit'][1])."', '".$this->tool_model->getAmount($data['kredit'][1])."', 
                                        '".$data['kode_perkiraan'][2]."', 
                                        '".$data['kode_aktivitas'][2]."', '".$data['status'][2]."', '".$this->tool_model->getAmount($data['debit'][2])."', 
                                        '".$this->tool_model->getAmount($data['kredit'][2])."', '".$data['kode_perkiraan'][3]."', '".$data['kode_aktivitas'][3]."', 
                                        '".$data['status'][3]."', '".$this->tool_model->getAmount($data['debit'][3])."', '".$this->tool_model->getAmount($data['kredit'][3])."', 
                                        null, '".$this->session->userdata['logged_in']['npk']."', '2', now(), 
                                        '".$data['kode_npk1']."', '".$data['kode_npk2']."', '".$data['kode_npk3']."', '".$data['kode_npk4']."', 'f', '".$no_jurnal_penerimaan."',
                                         '".$no_jurnal_pengeluaran."', '".$data['kode_perkiraan_pengeluaran']."', '".$data['kode_perkiraan_penerima']."');
                                                          ");
  
  
    
  //insert jurnal pengeluaran
     $debit_pengeluaran     = floatval($this->tool_model->getAmount($data['debit'][0])) +  floatval($this->tool_model->getAmount($data['debit'][1]));
    $kredit_pengeluaran    = floatval($this->tool_model->getAmount($data['kredit'][0])) + floatval($this->tool_model->getAmount($data['kredit'][1]));  
    $debit_penerimaan      = floatval($this->tool_model->getAmount($data['debit'][2])) +  floatval($this->tool_model->getAmount($data['debit'][3]));
    $kredit_penerimaan     = floatval($this->tool_model->getAmount($data['kredit'][2])) + floatval($this->tool_model->getAmount($data['kredit'][3]));   

    //insert jurnal pengeluaran 
    $query5 = $this->db->query("INSERT INTO accounting.jurnal_memorial_heading 
                                        ( DEPT, NO_JURNAL, NO_REFERENSI, KODE_PT, BULAN, TAHUN, LOKASI, TGL_JURNAL, KETERANGAN, FLAG, TOTAL_DEBET, TOTAL_KREDIT, TGL_POSTING, ID_POSTING, TGL_ENTRY, STATUS, JENIS )
                                        values( '3', 
                                        '".trim($no_jurnal_pengeluaran)."', 
                                        '".$data['no_transaksi']."', 
                                        '".$data['kode_pt']."', 
                                        '".$query2->row('bulan')."', 
                                        '".$query2->row('tahun')."', 
                                        101, 
                                        now() , 
                                        '".$data['keterangan_pengeluaran']."', 
                                        'F', 
                                        ".$debit_pengeluaran.", 
                                          ".$kredit_pengeluaran.",  
                                        now(), 
                                        '".$this->session->userdata['logged_in']['npk']."', 
                                        now(), 
                                        '2', 
                                        'JD')
                                        ");
   $query8 = $this->db->query("INSERT INTO accounting.jurnal_memorial_detail
                                        ( NO_JURNAL, KODE_LOKASI, KODE_ACTIVITY, KODE_PERKIRAAN, KODE_PT, LOKASI, JUMLAH_DEBET, JUMLAH_KREDIT, STATUS, kel, tm ) values
                                        ('".trim($no_jurnal_pengeluaran)."', 
                                        '-',
                                        '".$data['kode_aktivitas'][0]."',
                                        '".$data['kode_perkiraan'][0]."',
                                        '".$data['kode_pt']."', 
                                        '101',
                                        '".$this->tool_model->getAmount($data['debit'][0])."', 
                                        '".$this->tool_model->getAmount($data['kredit'][0])."', 
                                        '".$data['status'][0]."', 
                                        '-',
                                        '-')");
   $query8 = $this->db->query("INSERT INTO accounting.jurnal_memorial_detail
                                        ( NO_JURNAL, KODE_LOKASI, KODE_ACTIVITY, KODE_PERKIRAAN, KODE_PT, LOKASI, JUMLAH_DEBET, JUMLAH_KREDIT, STATUS, kel, tm ) values
                                        ('".trim($no_jurnal_pengeluaran)."', 
                                        '-',
                                        '".$data['kode_aktivitas'][1]."',
                                        '".$data['kode_perkiraan'][1]."',
                                        '".$data['kode_pt']."', 
                                        '101',
                                        '".$this->tool_model->getAmount($data['debit'][1])."', 
                                        '".$this->tool_model->getAmount($data['kredit'][1])."', 
                                        '".$data['status'][1]."', 
                                        '-',
                                        '-')");
   //end insert jurnal pengeluaran
   //insert jurnal pengeluaran 
    $query5 = $this->db->query("INSERT INTO accounting.jurnal_memorial_heading 
                                        ( DEPT, NO_JURNAL, NO_REFERENSI, KODE_PT, BULAN, TAHUN, LOKASI, TGL_JURNAL, KETERANGAN, FLAG, TOTAL_DEBET, TOTAL_KREDIT, TGL_POSTING, ID_POSTING, TGL_ENTRY, STATUS, JENIS )
                                        values( '3', 
                                        '".trim($no_jurnal_penerimaan)."', 
                                        '".$data['no_transaksi']."', 
                                        '".$data['kode_pt_penerima']."', 
                                        '".$query2->row('bulan')."', 
                                        '".$query2->row('tahun')."', 
                                        101, 
                                        now() , 
                                        '".$data['keterangan_penerimaan']."', 
                                        'F', 
                                        ".$debit_penerimaan.", 
                                        ".$kredit_penerimaan.",  
                                        now() ,
                                        '".$this->session->userdata['logged_in']['npk']."', 
                                        now(), 
                                        '2', 
                                        'JD')
                                        ");
   $query8 = $this->db->query("INSERT INTO accounting.jurnal_memorial_detail
                                        ( NO_JURNAL, KODE_LOKASI, KODE_ACTIVITY, KODE_PERKIRAAN, KODE_PT, LOKASI, JUMLAH_DEBET, JUMLAH_KREDIT, STATUS, kel, tm ) values
                                        ('".trim($no_jurnal_penerimaan)."', 
                                        '-',
                                        '".$data['kode_aktivitas'][2]."',
                                        '".$data['kode_perkiraan'][2]."',
                                        '".$data['kode_pt_penerima']."', 
                                        '101',
                                        '".$this->tool_model->getAmount($data['debit'][2])."', 
                                        '".$this->tool_model->getAmount($data['kredit'][2])."', 
                                        '".$data['status'][2]."', 
                                        '-',
                                        '-')");
   $query8 = $this->db->query("INSERT INTO accounting.jurnal_memorial_detail 
                                        ( NO_JURNAL, KODE_LOKASI, KODE_ACTIVITY, KODE_PERKIRAAN, KODE_PT, LOKASI, JUMLAH_DEBET, JUMLAH_KREDIT, STATUS, kel, tm ) values
                                        ('".trim($no_jurnal_penerimaan)."', 
                                        '-',
                                        '".$data['kode_aktivitas'][3]."',
                                        '".$data['kode_perkiraan'][3]."',
                                        '".$data['kode_pt_penerima']."', 
                                        '101',
                                        '".$this->tool_model->getAmount($data['debit'][3])."', 
                                        '".$this->tool_model->getAmount($data['kredit'][3])."', 
                                        '".$data['status'][3]."', 
                                        '-',
                                        '-')");
   //end insert jurnal pengeluaran
 // end insert jurnal pengeluaran
 //insert authorisasi
    $data['site'] = $data['kode_pt'];
    $data['modul'] = 'Transfer Dana';
    $data['no_transaksi']  =$data['no_transaksi'];
    $data['url_doc'] = 'accounting/cetak_transfer_dana/?kode_pt='.$data['kode_pt'].'&no_transaksi='.$data['no_transaksi'];
    $data['table'] = 'accounting.transaksi_transfer_dana';
    $data['field'] = 'no_transaksi';

    $tingkat=1;
    $this->db->query("delete from approval where no_transaksi='".$data['no_transaksi']."'");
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


    $container = $data['no_transaksi'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'insert : trans transfer dana | '.
    'data : '.$container;
    $this->master->log($string);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }


  public function model_update_transfer_dana($param){
    //insert detail & header
    $this->db->trans_start();
    $query1 = $this->db->query("UPDATE accounting.transaksi_transfer_dana
                                SET flag = '1'
                                WHERE kode_pt = ?
                                AND no_transaksi = ?",
                                array($param['kode_pt'],
                                $param['no_transaksi']));
    $sql = $this->db->query("select no_jurnal from accounting.jurnal_memorial_heading where trim(no_referensi)='".trim($param['no_transaksi'])."'");
    foreach ($sql->result() as $row) {
      $query1 = $this->db->query("delete from accounting.jurnal_memorial_detail 
                                WHERE 
                                 no_jurnal = ?",
                                array(trim($row->no_jurnal)));
    }
    $query1 = $this->db->query("delete from accounting.jurnal_memorial_heading 
                                WHERE 
                                no_referensi = ?",
                                array(trim($param['no_transaksi'])));


    //delete approval
    $this->tool_model->delete_approval($param['no_transaksi']);
    //end delete approval
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'open key : trans transfer dana | '.
    'data : '.$param['no_transaksi'];
    
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }
   
   public function model_delete_transfer_dana($param){
    $this->db->trans_start();

    $query1 = $this->db->query("DELETE FROM accounting.transaksi_transfer_dana
                                WHERE kode_pt = ?
                                AND no_transaksi = ?",
                                array($param['kode_pt'],
                                $param['no_transaksi']));

    $container = $param['no_transaksi'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'delete : transaksi transfer dana| '.
    'data : '.$container;
    $this->master->log($string);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function list_advance($data,$limit ='', $offset ='',$filter = 'and') {

        $where = "";
        $limitOffset = "";
        
        if(isset($data['search']) && $data['search'] != ''){
            $where .= " and (upper(b.nama_pt) like '%".$data['search'] ."%'";
            $where .= " or upper(a.no_transaksi) like'%".$data['search'] ."%')";  
        }

        if (isset($data['kode_pt']) && $data['kode_pt'] != ""){
              $where .= " and upper(a.kode_pt) = '".$data['kode_pt'] ."' "; 
        }

        if (isset($data['nama_pt']) &&  $data['nama_pt'] != ""){
            $where .= " and upper(b.nama_pt) = '".$data['nama_pt'] ."' ";
        }

        if (isset($data['no_transaksi']) &&  $data['no_transaksi'] != ""){
            $where .= " and upper(a.no_transaksi) = '".$data['no_transaksi'] ."' ";            
        }

        if ($filter == 'or' ){
          if($this->session->userdata('is_admin') =='t'){
            $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
            $where .= " and a.kode_pt in (".$arrayTxt.")";
          }else{
            $where .=" and a.id_posting = '".$this->session->userdata['logged_in']['npk']."'";
          }
        }

        if ($filter == 'or' ){
          $where .= " and a.tgl_posting is null" ;
        }
        
        if (($limit !='') || ($offset != '')){
          $limitOffset .="limit ".$limit." offset ".$offset;
        }


        $query = $this->db->query("Select a.kode_pt,
                                          a.no_transaksi,
                                          to_char(tgl_transaksi,'DD/MM/YYYY') as tgl_transaksi,
                                          b.nama_pt,
                                          a.flag,
                                          a.id_posting,
                                          a.npk_pemohon,
                                          a.npk_setuju1,
                                          a.npk_setuju2,
                                          mb1.nama as nama_setuju2,
                                          mb2.nama as nama_setuju1,
                                          mb3.nama as nama_pembuat,
                                          a.keterangan
                                  from accounting.transaksi_advance a
                                  left join accounting.tperusahaan b on a.kode_pt=b.kode_pt
                                  left join payroll.master_biodata mb1 on a.npk_setuju2=mb1.no_npk
                                  left join payroll.master_biodata mb2 on a.npk_setuju1=mb2.no_npk
                                  left join payroll.master_biodata mb3 on a.id_posting=mb3.no_npk
                                  where 1=1
                                  ".$where."  ORDER BY a.insert_date desc ".$limitOffset);

        if ($query->num_rows() > 0) {
          return $query->result() ;
        }
        else{ 
          return false;
        }
    }

    public function model_last_advance($param){
        $this->db->trans_start();
        $query = $this->db->query("SELECT (CASE WHEN (trim(substring(no_transaksi from 5 for 3)) IS NULL OR trim(substring(no_transaksi from 5 for 3)) = ' ') 
                                  THEN '0' ELSE trim(substring(no_transaksi from 5 for 3)) END) AS no_akhir
                                  FROM accounting.transaksi_advance
                                  WHERE trim(substring(no_transaksi from 11 for 5)) = '".$param['kode_pt']."'
                                  AND CAST(coalesce(
                                    (CASE WHEN (trim(substring(no_transaksi from 20 for 4)) IS NULL OR trim(substring(no_transaksi from 20 for 4)) = '') 
                                    THEN '0' ELSE trim(substring(no_transaksi from 20 for 4)) 
                                    END) ,'0') as integer) = date_part('year', now())
                                  AND CAST(coalesce(
                                    (CASE WHEN (trim(substring(no_transaksi from 17 for 2)) IS NULL OR trim(substring(no_transaksi from 17 for 2)) = '') 
                                    THEN '0' ELSE trim(substring(no_transaksi from 17 for 2)) 
                                    END) ,'0') as integer) = date_part('month', now())
                                  AND trim(substring(no_transaksi from 25 for 2)) = ( SELECT no_lokasi FROM accounting.tperusahaan where kode_pt = '".$param['kode_pt']."')
                                  AND id_posting = '".$this->session->userdata['logged_in']['npk']."'
                                  group by no_transaksi 
                                  order by no_transaksi desc limit 1");
        $this->db->trans_complete();
        return $query->result();
    }

    public function model_proses_advance($param){
        $this->db->trans_start();
        $this->db->query("delete from accounting.transaksi_advance where 
                          kode_pt='".$param['site']."' and no_transaksi='".$param['no_transaksi']."'");
        $this->db->query("INSERT INTO accounting.transaksi_advance 
                          VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)", 
                          array($param['site'],
                                $param['tgl_transaksi'],
                                $param['no_transaksi'],
                                $param['keterangan'],
                                $param['npk_pemohon'],
                                $param['total'],
                                $param['no_npk1'],
                                '',
                                null,
                                $this->session->userdata['logged_in']['npk'],
                                '2',
                                'f',
                                'now()',
                                null,
                                $param['lokasi']));
            
        //insert authorisasi
        $data['site'] = $param['site'];
        $data['modul'] = 'Transaksi Pengajuan Advance';
        $data['no_transaksi']  =$param['no_transaksi'];
        $data['url_doc'] = 'accounting/cetak_advance/'.$param['site'].'/'.str_replace('/','_',$param['no_transaksi']);
        $data['table'] = 'accounting.transaksi_advance';
        $data['field'] = 'no_transaksi';

        $tingkat=1;
        if(trim($param['no_npk1']) !=''){
          $data['no_npk']=$param['no_npk1'];
          $data['tingkat']=$tingkat++;
          $data['send'] = 'true';
          $this->tool_model->add_approval($data);
        }
        if(trim($param['npk_pembuat']) !=''){
          $data['no_npk']=$param['npk_pembuat'];
          $data['tingkat']=$tingkat++;
          $data['send'] = 'true';
          $this->tool_model->add_approval($data);
        }
      
        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
          return false;
        }else{
           $this->master->log('Tambah Transaksi Pengajuan Advance');
          return true;
        }

    }

    public function model_trans_advance($param){
      $where = "";
      if (isset($param['kode_pt']) && $param['kode_pt']!= ""){
          $where .=" and a.kode_pt='".$param['kode_pt']."'";
      }
      if (isset($param['no_transaksi']) &&  $param['no_transaksi'] != ""){
          $where .= " and upper(a.no_transaksi) = '".trim($param['no_transaksi']) ."' ";
      }
      $query = $this->db->query("SELECT a.*,mb1.nama as nama_pemohon,mb2.nama as nama_setuju1,mb3.nama as nama_pembuat FROM accounting.transaksi_advance a
                                  LEFT JOIN payroll.master_biodata mb1 on a.npk_pemohon = mb1.no_npk
                                  LEFT JOIN payroll.master_biodata mb2 on a.npk_setuju1 = mb2.no_npk
                                  LEFT JOIN payroll.master_biodata mb3 on a.id_posting = mb3.no_npk WHERE 1=1 ".$where."");

      return $query->result() ;
    }

    public function model_update_advance($param){
      //insert detail & header
      $this->db->trans_start();
      $query1 = $this->db->query("UPDATE accounting.transaksi_advance 
                                  SET flag = '1'
                                  WHERE kode_pt = ?
                                  AND no_transaksi = ?",
                                  array($param['site'],
                                  $param['no_transaksi']));
      
       //delete approval
      $this->tool_model->delete_approval($param['no_transaksi']);
      //end delete approval

      $container = $param['no_transaksi'];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'buka kunci : trans advance | '.
      'data : '.$container;
      $this->master->log($string);
      
      $this->db->trans_complete();
      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
        return true;
      } 
    }

    public function model_delete_advance($param){
      $this->db->trans_start();
      $query = $this->db->query("DELETE FROM accounting.transaksi_advance
                                  WHERE kode_pt = ?
                                  AND no_transaksi = ?",
                                  array($param['site'],
                                  $param['no_transaksi']));
      
      $container = $param['no_transaksi'];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'delete : pengajuan advance | '.
      'data : '.$container;
      $this->master->log($string);
      
      $this->db->trans_complete();
      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
        return true;
      } 
    }

    public function list_deklarasi_advance($data,$limit ='', $offset ='',$filter = 'and') {

        $where = "";
        $limitOffset = "";
        
        if(isset($data['search']) && $data['search'] != ''){
            $where .= " and (upper(b.nama_pt) like '%".$data['search'] ."%'";
            $where .= " or upper(a.no_transaksi) like'%".$data['search'] ."%'";
            $where .= " or upper(a.no_advance) like'%".$data['search'] ."%')";  
        }

        if (isset($data['kode_pt']) && $data['kode_pt'] != ""){
              $where .= " and upper(a.kode_pt) = '".$data['kode_pt'] ."' "; 
        }

        if (isset($data['nama_pt']) &&  $data['nama_pt'] != ""){
            $where .= " and upper(b.nama_pt) = '".$data['nama_pt'] ."' ";
        }

        if (isset($data['no_transaksi']) &&  $data['no_transaksi'] != ""){
            $where .= " and upper(a.no_transaksi) = '".$data['no_transaksi'] ."'";            
        }

        if ($filter == 'or' ){
          if($this->session->userdata('is_admin') =='t'){
            $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
            $where .= " and a.kode_pt in (".$arrayTxt.")";
          }else{
            $where .=" and a.id_posting = '".$this->session->userdata['logged_in']['npk']."'";
          }
        }

        if ($filter == 'or' ){
          $where .= " and a.tgl_posting is null" ;
        }
        
        if (($limit !='') || ($offset != '')){
          $limitOffset .="limit ".$limit." offset ".$offset;
        }


        $query = $this->db->query("Select a.*,b.nama_pt,
                                          to_char(tgl_transaksi,'DD/MM/YYYY') as tgl_transaksi,
                                          mb1.nama as nama_setuju2,
                                          mb2.nama as nama_setuju1,
                                          mb3.nama as nama_pembuat
                                  from accounting.transaksi_deklarasi_advance a
                                  left join accounting.tperusahaan b on a.kode_pt=b.kode_pt
                                  left join payroll.master_biodata mb1 on a.npk_setuju2=mb1.no_npk
                                  left join payroll.master_biodata mb2 on a.npk_setuju1=mb2.no_npk
                                  left join payroll.master_biodata mb3 on a.id_posting=mb3.no_npk
                                  where 1=1
                                  ".$where."  ORDER BY a.insert_date desc ".$limitOffset);

        if ($query->num_rows() > 0) {
          return $query->result() ;
        }
        else{ 
          return false;
        }
    }

    public function no_advance_list($param){

       $query = $this->db->query("SELECT a.*,b.nama as nama_pemohon FROM accounting.transaksi_advance a
                                    LEFT JOIN payroll.master_biodata b on a.npk_pemohon=b.no_npk
                                    WHERE a.id_posting = '".$this->session->userdata['logged_in']['npk']."' AND
                                    a.tgl_posting is not null AND a.is_approved = 't' AND 
                                    a.tgl_posting_deklarasi is null AND a.flag='2' AND a.kode_pt = '".$param['kode_pt']."'");

       if ($query->num_rows() > 0) {
          return $query->result() ;
       } else {
          return false;
       }
    }

    public function model_last_dk_advance($param){
        $this->db->trans_start();
        $query = $this->db->query("SELECT (CASE WHEN (trim(substring(no_transaksi from 5 for 3)) IS NULL OR trim(substring(no_transaksi from 5 for 3)) = ' ') 
                                  THEN '0' ELSE trim(substring(no_transaksi from 5 for 3)) END) AS no_akhir
                                  FROM accounting.transaksi_deklarasi_advance
                                  WHERE trim(substring(no_transaksi from 11 for 5)) = '".$param['kode_pt']."'
                                  AND CAST(coalesce(
                                    (CASE WHEN (trim(substring(no_transaksi from 20 for 4)) IS NULL OR trim(substring(no_transaksi from 20 for 4)) = '') 
                                    THEN '0' ELSE trim(substring(no_transaksi from 20 for 4)) 
                                    END) ,'0') as integer) = date_part('year', now())
                                  AND CAST(coalesce(
                                    (CASE WHEN (trim(substring(no_transaksi from 17 for 2)) IS NULL OR trim(substring(no_transaksi from 17 for 2)) = '') 
                                    THEN '0' ELSE trim(substring(no_transaksi from 17 for 2)) 
                                    END) ,'0') as integer) = date_part('month', now())
                                  AND trim(substring(no_transaksi from 25 for 2)) = ( SELECT no_lokasi FROM accounting.tperusahaan where kode_pt = '".$param['kode_pt']."')
                                  AND id_posting = '".$this->session->userdata['logged_in']['npk']."'
                                  group by no_transaksi 
                                  order by no_transaksi desc limit 1");
        $this->db->trans_complete();
        return $query->result();
    }

    public function model_proses_dk_advance($param){
        $this->db->trans_start();
        $this->db->query("delete from accounting.transaksi_deklarasi_advance where 
                          kode_pt='".$param['site']."' and no_transaksi='".$param['no_transaksi']."' and no_advance='".$param['no_advance']."'");

        $this->db->query("INSERT INTO accounting.transaksi_deklarasi_advance 
                          VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)", 
                          array($param['site'],
                                $param['tgl_transaksi'],
                                $param['no_transaksi'],
                                $param['no_advance'],
                                $param['keterangan'],
                                $param['total_deklarasi'],
                                $param['selisih'],
                                $param['no_npk1'],
                                '',
                                null,
                                $this->session->userdata['logged_in']['npk'],
                                '2',
                                'f',
                                'now()',
                                $param['status_dk'],
                                $param['lokasi']));

        $this->db->query("UPDATE accounting.transaksi_advance SET tgl_posting_deklarasi = '".date('d/m/Y')."' WHERE no_transaksi = '".$param['no_advance']."'");
            
        //insert authorisasi
        $data['site'] = $param['site'];
        $data['modul'] = 'Transaksi Deklarasi Advance';
        $data['no_transaksi']  =$param['no_transaksi'];
        $data['url_doc'] = 'accounting/cetak_deklarasi_advance/'.$param['site'].'/'.str_replace('/','_',$param['no_transaksi']);
        $data['table'] = 'accounting.transaksi_deklarasi_advance';
        $data['field'] = 'no_transaksi';

        $tingkat=1;
        if(trim($param['no_npk1']) !=''){
          $data['no_npk']=$param['no_npk1'];
          $data['tingkat']=$tingkat++;
          $data['send'] = 'true';
          $this->tool_model->add_approval($data);
        }
        if(trim($param['npk_pembuat']) !=''){
          $data['no_npk']=$param['npk_pembuat'];
          $data['tingkat']=$tingkat++;
          $data['send'] = 'true';
          $this->tool_model->add_approval($data);
        }
      
        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
          return false;
        }else{
           $this->master->log('Tambah Transaksi Deklarasi Advance');
          return true;
        }

    }

    public function model_trans_dk_advance($param){
      $where = "";
      if (isset($param['kode_pt']) && $param['kode_pt']!= ""){
          $where .=" and a.kode_pt='".$param['kode_pt']."'";
      }
      if (isset($param['no_transaksi']) &&  $param['no_transaksi'] != ""){
          $where .= " and upper(a.no_transaksi) = '".trim($param['no_transaksi']) ."' ";
      }
      $query = $this->db->query("SELECT a.*,b.keterangan as ket_advance,b.npk_pemohon,b.total as total_advance,
                                  mb1.nama as nama_pemohon,mb2.nama as nama_setuju1,mb3.nama as nama_pembuat FROM accounting.transaksi_deklarasi_advance a
                                  LEFT JOIN accounting.transaksi_advance b ON a.kode_pt = b.kode_pt AND a.no_advance = b.no_transaksi
                                  LEFT JOIN payroll.master_biodata mb1 on b.npk_pemohon = mb1.no_npk
                                  LEFT JOIN payroll.master_biodata mb2 on a.npk_setuju1 = mb2.no_npk
                                  LEFT JOIN payroll.master_biodata mb3 on a.id_posting = mb3.no_npk WHERE 1=1 ".$where."");

      return $query->result() ;
    }

    public function model_update_dk_advance($param){
      //insert detail & header
      $this->db->trans_start();
      $query1 = $this->db->query("UPDATE accounting.transaksi_deklarasi_advance 
                                  SET flag = '1'
                                  WHERE kode_pt = ?
                                  AND no_transaksi = ?
                                  AND no_advance = ?",
                                  array($param['site'],
                                  $param['no_transaksi'],
                                  $param['no_advance']));

      $this->db->query("UPDATE accounting.transaksi_advance SET tgl_posting_deklarasi = null WHERE no_transaksi = '".$param['no_advance']."'");
      
       //delete approval
      $this->tool_model->delete_approval($param['no_transaksi']);
      //end delete approval

      $container = $param['no_transaksi'];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'buka kunci : deklarasi advance | '.
      'data : '.$container;
      $this->master->log($string);
      
      $this->db->trans_complete();
      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
        return true;
      } 
    }

    public function model_delete_dk_advance($param){
      $this->db->trans_start();
      $query = $this->db->query("DELETE FROM accounting.transaksi_deklarasi_advance
                                  WHERE kode_pt = ?
                                  AND no_transaksi = ?",
                                  array($param['site'],
                                  $param['no_transaksi']));
      
      $container = $param['no_transaksi'];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'delete : deklarasi advance | '.
      'data : '.$container;
      $this->master->log($string);
      
      $this->db->trans_complete();
      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
        return true;
      } 
    }

    public function list_adv_for_pp($data){

        $where="";

        if (isset($data['kode_pt']) &&  $data['kode_pt'] != ""){
          $where .=" and a.kode_pt='".$data['kode_pt']."'";
        }      

        $query = $this->db->query("select a.no_transaksi,a.total,a.keterangan from accounting.transaksi_advance a 
                                   where a.is_approved='t'  and a.tgl_posting is null".$where);
        return $query->result();
    }
    public function model_proses_setup_pp($param){
      $this->db->trans_start();

      for($i=0; $i<count($param['kodeperkiraan_hiden']); $i++){
        $query = $this->db->query("DELETE from accounting.setup_kode_pp where kode_pt='".$param['kode_pt']."' and kode_modul='".$param['modul']."' and kode_perkiraan='".$param['kodeperkiraan_hiden'][$i]."'");

        $query2 = $this->db->query("INSERT into accounting.setup_kode_pp
                                    VALUES(?,?,?,?,?,?)",
                                    array($param['kode_pt'],
                                          $param['modul'],
                                          $param['kodeperkiraan'][$i],
                                          $this->session->userdata['logged_in']['npk'],
                                          '2',
                                          'now()'
                                    ));
      }
      
        $this->db->trans_complete();
        if ($this->db->trans_status() === FALSE) {
          return false;
        }else{
          return true;
        } 
    }

    public function model_get_setup_pp($data){
      $query = $this->db->query("select a.*, b.nama_perkiraan,b.level from accounting.setup_kode_pp a 
                                LEFT join accounting.setup_kode_perkiraan b on a.kode_perkiraan = b.kode_perkiraan and a.kode_pt = b.kode_pt
                                WHERE a.kode_pt='".$data['kode_pt']."' and a.kode_modul='".$data['modul']."'");

      return $query->result();
    }

    public function model_update_setup_pp($data){
      $this->db->trans_start();

        for($i=0; $i<count($data['kodeperkiraan']); $i++){

          $this->db->query("UPDATE accounting.setup_kode_pp
                            set flag='1'
                            where kode_pt ='".$data['kode_pt']."' and kode_modul ='".$data['modul']."' and kode_perkiraan ='".$data['kodeperkiraan'][$i]."'
                          ");
        }

        $this->db->trans_complete();
        if ($this->db->trans_status() === FALSE) {
          return false;
        }else{
          return true;
        } 
      
    }

    
    public function model_hapus_setup_pp($param){
        $this->db->trans_start();

        for($i = 0; $i<count($param['kodeperkiraan_hiden']) ; $i++){
          $query1 = $this->db->query("DELETE FROM accounting.setup_kode_pp 
                                        WHERE kode_pt = ?
                                        AND kode_modul = ? 
                                        AND kode_perkiraan = ?",
                                        array(
                                        $param['kode_pt'],
                                        $param['modul'],
                                        $param['kodeperkiraan_hiden'][$i]));

        }

        $this->db->trans_complete();
        if ($this->db->trans_status() === FALSE) {
          return false;
        }else{
          return true;
        } 
  }      

    public function list_dekadv_for_pp($data){
        $where="";

        if (isset($data['kode_pt']) &&  $data['kode_pt'] != ""){
          $where .=" and a.kode_pt='".$data['kode_pt']."'";
        }
        if (isset($data['status']) &&  $data['status'] != ""){
          $where .=" and a.status_deklarasi='".$data['status']."'";
        }      

        $query = $this->db->query("SELECT A .no_transaksi, abs(A .selisih) as selisih, A .keterangan, mb1.nama as nama_pemohon
                                    FROM
                                      accounting.transaksi_deklarasi_advance A
                                    LEFT JOIN
                                      accounting.transaksi_advance b ON a.no_advance = b.no_transaksi AND a.kode_pt = b.kode_pt
                                    LEFT JOIN
                                      payroll.master_biodata mb1 ON b.npk_pemohon = mb1.no_npk 
                                   where a.is_approved='t'  and a.tgl_posting is null ".$where);
        return $query->result();
    }

    public function get_deklarasi_adv_detail_pp($data){

      $kelompok = '';
      $stsA ='';
      $stsB ='';
      if($data['sts']=='2') {
        //$kelompok = "and b.kel='1'";
        $stsA = 'K';
        $stsB = 'D';
      } else {
        $stsA = 'D';
        $stsA = 'K';
        //$kelompok = "and b.kel='2'";
        
      }
    
      $sql = "SELECT '-' as lokasi, '-' as tm,b.kode_perkiraan , '".$stsA."' as status_perkiraan,c.nama_perkiraan,b.kode_activity ,
                                 d.total as jumlah, '-' as  bulan_tanam, '-' as tahun_tanam,'' as periode_panen
                                 FROM accounting.transaksi_deklarasi_advance a

                                 left join accounting.setup_otomatis_jurnal b on a.kode_pt=b.kode_pt and b.kode_transaksi='022' 
                                 left join accounting.setup_kode_perkiraan c on b.kode_pt=c.kode_pt and b.kode_perkiraan=c.kode_perkiraan
                                 left join accounting.transaksi_advance d on a.kode_pt=d.kode_pt and a.no_advance=d.no_transaksi
                                 WHERE a.no_transaksi='".$data['no_transaksi']."'";
      $sql .="union
               SELECT '-' as lokasi, '-' as tm,'' as kode_perkiraan , '".$stsB."' as status_perkiraan,'' as nama_perkiraan,b.kode_activity ,
               a.total_deklarasi as jumlah, '-' as  bulan_tanam, '-' as tahun_tanam,'' as periode_panen
               FROM accounting.transaksi_deklarasi_advance a
               left join accounting.setup_otomatis_jurnal b on a.kode_pt=b.kode_pt and b.kode_transaksi='022'
               left join accounting.setup_kode_perkiraan c on b.kode_pt=c.kode_pt and b.kode_perkiraan=c.kode_perkiraan
               WHERE a.no_transaksi='".$data['no_transaksi']."'";

      $qry = $this->db->query($sql);
      return $qry->result();
    }

    public function list_no_pengajuan($param){

        if (isset($param['kode_pt']) &&  $param['kode_pt'] != "") {
          $where .= " AND a.kode_pt = '".$param['kode_pt']."'";
        }

        if (isset($param['kode_npk1']) &&  $param['kode_npk1'] != "") {
          $where .= " AND a.npk_pemohon = '".$param['kode_npk1']."'";
        }

        if ($param['periode1'] != "" && $param['periode2'] != "") {
          $where .= " AND a.tgl_transaksi BETWEEN '".$param['periode1']."' AND '".$param['periode2']."'";
        }

        $query = $this->db->query("SELECT * FROM accounting.transaksi_advance a WHERE 1=1 ".$where." ORDER BY a.no_transaksi");

        return $query->result();
    }

    public function list_no_deklarasi($param){

        if (isset($param['kode_pt']) &&  $param['kode_pt'] != "") {
          $where .= " AND a.kode_pt = '".$param['kode_pt']."'";
        }

        if (isset($param['kode_npk1']) &&  $param['kode_npk1'] != "") {
          $where .= " AND b.npk_pemohon = '".$param['kode_npk1']."'";
        }

        if (isset($param['kode_transaksi']) &&  $param['kode_transaksi'] != "") {
          $where .= " AND a.no_advance = '".$param['kode_transaksi']."'";
        }

        if ($param['periode_dk1'] != "" && $param['periode_dk2'] != "") {
          $where .= " AND a.tgl_transaksi BETWEEN '".$param['periode_dk1']."' AND '".$param['periode_dk2']."'";
        }

        $query = $this->db->query("SELECT a.*,b.npk_pemohon,b.total as total_advance FROM accounting.transaksi_deklarasi_advance a 
                                    LEFT JOIN accounting.transaksi_advance b ON a.kode_pt = b.kode_pt AND a.no_advance=b.no_transaksi
                                    WHERE 1=1 ".$where." ORDER BY a.no_transaksi");

        return $query->result();
    }

    public function report_advance($param){

        if (isset($param['kode_pt']) &&  $param['kode_pt'] != "") {
          $where .= " AND a.kode_pt = '".$param['kode_pt']."'";
        }

        if (isset($param['kode_npk1']) &&  $param['kode_npk1'] != "") {
          $where .= " AND a.npk_pemohon = '".$param['kode_npk1']."'";
        }
     
        if (isset($param['kode_transaksi']) &&  $param['kode_transaksi'] != "") {
          $where .= " AND a.no_transaksi = '".$param['kode_transaksi']."'";
        }

        if ($param['periode1'] != "" && $param['periode2'] != "") {
          $where .= " AND a.tgl_transaksi BETWEEN '".$param['periode1']."' AND '".$param['periode2']."'";
        }

        if ($param['periode_dk1'] != "" && $param['periode_dk2'] != "") {
          $where .= " AND tgl_deklarasi BETWEEN '".$param['periode_dk1']."' AND '".$param['periode_dk2']."'";
        }
 
        $query = $this->db->query("SELECT a.*,b.no_transaksi as no_deklarasi,b.keterangan as ket_deklarasi,b.tgl_transaksi as tgl_deklarasi,b.status_deklarasi,
                                    b.total_deklarasi,b.selisih,c.nama as nama_pemohon
                                    FROM accounting.transaksi_advance a 
                                    LEFT JOIN accounting.transaksi_deklarasi_advance b ON a.kode_pt = b.kode_pt AND a.no_transaksi=b.no_advance
                                    LEFT JOIN payroll.master_biodata c ON a.npk_pemohon = c.no_npk
                                    WHERE 1=1 ".$where." ORDER BY a.no_transaksi");

        return $query->result();
    }
    public function model_copy_kode_perkiraan ($data){
      $query = $this->db->query("select kode_pt from accounting.tperusahaan WHERE kode_pt <> '".$data['kode_pt']."' and grup_detail='D'");
     
      foreach($query->result() as $row){
 
        $this->db->query("INSERT into accounting.setup_kode_pp(kode_pt,kode_modul,kode_perkiraan,id_posting,flag,insert_date)
          select ".$row->kode_pt.",kode_modul,kode_perkiraan,".$this->session->userdata['logged_in']['npk'].",flag,insert_date from accounting.setup_kode_pp WHERE 
          kode_pt ='".$data['kode_pt']."' and kode_modul ='".$data['modul']."' and kode_perkiraan not in(select kode_perkiraan from accounting.setup_kode_pp WHERE kode_pt ='".$row->kode_pt."')
          ");
      }
      return true;
    }

    public function model_last_noreg($param){
      $this->db->trans_start();
      $query = $this->db->query("SELECT (CASE WHEN (trim(substring(notrx from 5 for 3)) IS NULL OR trim(substring(notrx from 5 for 3)) = ' ') 
                                THEN '0' ELSE trim(substring(notrx from 5 for 3)) END) AS no_akhir
                                FROM accounting.pinjaman_solar
                                WHERE trim(substring(notrx from 9 for 5)) = '".$param['kode_pt']."'
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(notrx from 18 for 4)) IS NULL OR trim(substring(notrx from 18 for 4)) = '') 
                                  THEN '0' ELSE trim(substring(notrx from 18 for 4)) 
                                  END) ,'0') as integer) = date_part('year', now())
                              
                                AND id_posting = '".$this->session->userdata['logged_in']['npk']."'
                                group by notrx 
                                order by notrx desc LIMIT 1");

        $this->db->trans_complete();
        return $query->result();
    }
    public function model_last_rs($param){
      $this->db->trans_start();
      $query = $this->db->query("SELECT (CASE WHEN (trim(substring(no_realisasi from 5 for 3)) IS NULL OR trim(substring(no_realisasi from 5 for 3)) = ' ') 
                                THEN '0' ELSE trim(substring(no_realisasi from 5 for 3)) END) AS no_akhir
                                FROM accounting.realisasi_solar
                                WHERE trim(substring(no_realisasi from 9 for 5)) = '".$param['kode_pt']."'
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_realisasi from 18 for 4)) IS NULL OR trim(substring(no_realisasi from 18 for 4)) = '') 
                                  THEN '0' ELSE trim(substring(no_realisasi from 18 for 4)) 
                                  END) ,'0') as integer) = date_part('year', now())
                              
                                AND id_posting = '".$this->session->userdata['logged_in']['npk']."'
                                group by no_realisasi 
                                order by no_realisasi desc LIMIT 1");

        $this->db->trans_complete();
        return $query->result();
    }
    public function model_get_list_kontraktor($data){

      $query = $this->db->query("select kode_kontraktor,nama_kontraktor from spk.master_kontraktor WHERE kode_pt ='".$data['kode_pt']."' order by nama_kontraktor asc");

      return $query->result();
    }

    public function model_get_list_barcode($data){
      $query = $this->db->query("select * from inventory.master_barang where kode_pt='".$data['kode_pt']."' and kode_jenis='105'");
      return $query->result();
    }
    public function model_proses_solar($data){
      $this->db->trans_start();

      $query1 = $this->db->query("DELETE from accounting.pinjaman_solar WHERE kode_pt='".$data['kode_pt']."' and notrx='".$data['noreg']."'");

      $query2 = $this->db->query("INSERT into accounting.pinjaman_solar 
                    VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                    array($data['kode_pt'],
                        $data['noreg'],
                        $data['tgl'],
                        $data['kontraktor'],
                        $data['barcode'],
                        $data['ket'],
                        $data['jenis'],
                        $data['qty'],
                        $data['harga'],
                        $data['total'],
                        $data['kode_npk1'],
                        $data['kode_npk2'],
                        $data['kode_npk3'],
                        $data['kode_npk4'],
                        $data['kode_npk5'],
                        $this->session->userdata['logged_in']['npk'],
                        'f',
                        'now()',
                        '2',
                        null                
                    ));
    $cek_solar = $this->db->query("select kd_kontraktor,sisa,realisasi from accounting.sisa_potongan_solar WHERE kode_pt='".$data['kode_pt']."' and kd_kontraktor ='".$data['kontraktor']."'");

    if($cek_solar->num_rows() > 0){
    $get_realisasi = $cek_solar->result();
        $tbh_sisa = $data['total'] - $get_realisasi[0]->realisasi;
        $qry1 = $this->db->query("update accounting.sisa_potongan_solar set pinjaman = pinjaman + '".$data['total']."', sisa ='".$tbh_sisa."' WHERE kode_pt='".$data['kode_pt']."' and kd_kontraktor ='".$data['kontraktor']."'");
    }else{
        $qry1 = $this->db->query("INSERT into accounting.sisa_potongan_solar
                                  VALUES(?,?,?,?,?)",
                                  array($data['kode_pt'],
                                        $data['kontraktor'],
                                        $data['total'],
                                        '0',
                                        $data['total']
                                  ));
    }
  //insert authorisasi
    $data['site'] = $data['kode_pt'];
    $data['modul'] = 'Pinjaman Solar';
    $data['no_transaksi']  =$data['noreg'];
    $data['url_doc'] = 'accounting/cetak_pinjaman_solar/'.$data['site'].'/'.str_replace('/','_',$data['noreg']);
    $data['table'] = 'accounting.pinjaman_solar';
    $data['field'] = 'notrx';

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
        $this->tool_model->add_approval($data);
      }

      $this->db->trans_complete();
      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
        return true;
    }
  }
  public function record_count_list_solar($filter){
    $where = "";
    if ($filter['search'] != ""){
      $where .= " AND upper(b.kode_pt) like '%".$filter['search'] ."%'";
      $where .= " OR upper(a.notrx) like'%".$filter['search'] ."%'";                 
    }

    if ($this->session->userdata['session_hak']['is_admin'] != 't'){
      $where .= " AND a.id_posting='".$this->session->userdata['logged_in']['npk']."'" ;
    }

    $query =  $this->db->query("SELECT * 
            FROM accounting.pinjaman_solar a
            INNER JOIN accounting.tperusahaan b on a.kode_pt=b.kode_pt
            WHERE 1=1 
            AND a.tgl_posting is null ".$where);
    return $query->num_rows();

  }
  public function fetch_data_list_solar($limit, $offset, $filter){
    $where = "";
    if ($filter['search'] != ""){
        $where .= " AND upper(b.kode_pt) like '%".$filter['search'] ."%'";
       $where .= " OR upper(a.notrx) like'%".$filter['search'] ."%'";
                    
    }

    if ($filter['date'] == "") {
        $filter['date'] = date('Y-m-d');
    }

    if ($this->session->userdata['session_hak']['is_admin'] != 't'){
        $where .= " AND a.id_posting='".$this->session->userdata['logged_in']['npk']."'" ;
    }

    $query =  $this->db->query("SELECT 
              a.kode_pt,
              a.notrx,
              to_char(a.tgl,'DD-MM-YYYY') as tanggal,
              b.nama_pt
              FROM accounting.pinjaman_solar a
              INNER JOIN accounting.tperusahaan b on a.kode_pt=b.kode_pt
              WHERE 1=1
              AND a.flag <> 'true' ".$where.
              "ORDER BY tgl desc  limit ".$limit." offset ".$offset);

    return $query->result();
  }
    public function record_count_list_realisasi_solar($filter){
    $where = "";
    if ($filter['search'] != ""){
      $where .= " AND upper(b.kode_pt) like '%".$filter['search'] ."%'";
      $where .= " OR upper(a.no_realisasi) like'%".$filter['search'] ."%'";                 
    }

    if ($this->session->userdata['session_hak']['is_admin'] != 't'){
      $where .= " AND a.id_posting='".$this->session->userdata['logged_in']['npk']."'" ;
    }

    $query =  $this->db->query("SELECT * 
            FROM accounting.realisasi_solar a
            INNER JOIN accounting.tperusahaan b on a.kode_pt=b.kode_pt
            WHERE 1=1 
            AND a.tgl_posting is null ".$where);
    return $query->num_rows();

  }
  public function fetch_data_list_realisasi_solar($limit, $offset, $filter){
    $where = "";
    if ($filter['search'] != ""){
        $where .= " AND upper(b.kode_pt) like '%".$filter['search'] ."%'";
       $where .= " OR upper(a.no_realisasi) like'%".$filter['search'] ."%'";
                    
    }

    if ($filter['date'] == "") {
        $filter['date'] = date('Y-m-d');
    }

    if ($this->session->userdata['session_hak']['is_admin'] != 't'){
        $where .= " AND a.id_posting='".$this->session->userdata['logged_in']['npk']."'" ;
    }

    $query =  $this->db->query("SELECT 
              a.kode_pt,
              a.no_realisasi,
              to_char(a.tgl,'DD-MM-YYYY') as tanggal,
              b.nama_pt
              FROM accounting.realisasi_solar a
              INNER JOIN accounting.tperusahaan b on a.kode_pt=b.kode_pt
              WHERE 1=1
              AND a.flag <> 'true' and a.tgl_posting is null ".$where.
              "ORDER BY tgl desc  limit ".$limit." offset ".$offset);

    return $query->result();
  }
  public function get_edit_solar($data){
  $data['noreg'] = str_replace('_','/',$data['noreg']);
  $query = $this->db->query("SELECT
                            A .*, to_char(A .tgl, 'DD-MM-YYYY') AS tgl_trx,
                            a1.nama AS npk1,
                            a2.nama AS npk2,
                            a3.nama AS npk3,
                            a4.nama AS npk4,
                            a5.nama AS npk5,
                            b.nama_kontraktor,
                            c.nama_barang
                          FROM
                            accounting.pinjaman_solar A
                          LEFT JOIN spk.master_kontraktor b ON a.kd_kontraktor = b.kode_kontraktor AND a.kode_pt = b.kode_pt
                          LEFT JOIN inventory.master_barang c ON a.barcode = c.kode_barcode and a.kode_pt = c.kode_pt
                          LEFT JOIN payroll.master_biodata a1 ON A .kode_npk1 = a1.no_npk
                          LEFT JOIN payroll.master_biodata a2 ON A .kode_npk2 = a2.no_npk
                          LEFT JOIN payroll.master_biodata a3 ON A .kode_npk3 = a3.no_npk
                          LEFT JOIN payroll.master_biodata a4 ON A .kode_npk4 = a4.no_npk
                          LEFT JOIN payroll.master_biodata a5 ON A .kode_npk5 = a5.no_npk
                          WHERE
                            a .kode_pt = '".$data['kode_pt']."'
                          AND A.notrx = '".$data['noreg']."'
                       ");
  return $query->result();
  }
    public function get_edit_realisasi_solar($data){
  $data['noreg'] = str_replace('_','/',$data['noreg']);
  $query = $this->db->query("SELECT
                            A .*, to_char(A .tgl, 'DD-MM-YYYY') AS tgl_trx,
                            a1.nama AS npk1,
                            a2.nama AS npk2,
                            a3.nama AS npk3,
                            b.nama_kontraktor,
                            c.lokasi_pekerjaan
                          FROM
                            accounting.realisasi_solar A
                          LEFT JOIN spk.master_kontraktor b ON a.kontraktor = b.kode_kontraktor AND a.kode_pt = b.kode_pt
                          LEFT JOIN spk.bapp_heading c ON a.bapp = c.no_bapp and a.kode_pt = c.kode_pt
                          LEFT JOIN payroll.master_biodata a1 ON A .kode_npk1 = a1.no_npk
                          LEFT JOIN payroll.master_biodata a2 ON A .kode_npk2 = a2.no_npk
                          LEFT JOIN payroll.master_biodata a3 ON A .kode_npk3 = a3.no_npk
                          WHERE
                            a .kode_pt = '".$data['kode_pt']."'
                          AND A.no_realisasi = '".$data['noreg']."'
                       ");
  return $query->result();
  }
  public function model_update_solar($data){
    $this->db->trans_start();
    $query1 = $this->db->query("UPDATE accounting.pinjaman_solar
                                SET flag = '1'
                                WHERE kode_pt = '".$data['kode_pt']."'
                                AND notrx = '".$data['noreg']."'
                                ");

    $query2 = $this->db->query("UPDATE accounting.sisa_potongan_solar set pinjaman = pinjaman - '".$data['total']."', 
                                sisa = (pinjaman - ".$data['total'].") - realisasi
                                WHERE kode_pt = '".$data['kode_pt']."' and kd_kontraktor ='".$data['kontraktor']."'");
    //delete approval
    $this->tool_model->delete_approval($data['noreg']);
    //end delete approval
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'open key : trans Pinjaman Solar | '.
    'data : '.$data['noreg'];
    
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }
  public function model_update_realisasi_solar($data){
    $this->db->trans_start();
    $query1 = $this->db->query("UPDATE accounting.realisasi_solar
                                SET flag = '1'
                                WHERE kode_pt = '".$data['kode_pt']."'
                                AND no_realisasi = '".$data['noreg']."'
                                ");

    $query2 = $this->db->query("UPDATE accounting.sisa_potongan_solar set realisasi = realisasi - ".$data['pot_solar'].", sisa = pinjaman - (realisasi - ".$data['pot_solar'].") WHERE kode_pt = '".$data['kode_pt']."' and kd_kontraktor ='".$data['kontraktor']."'");
   
    //delete approval
    $this->tool_model->delete_approval($data['noreg']);
    //end delete approval
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'open key : trans realisasi Solar | '.
    'data : '.$data['noreg'];
    
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }
  public function model_cek_solar($data){
    $this->db->trans_start();

    $query = $this->db->query("select coalesce(total,0) as total from accounting.pinjaman_solar WHERE kode_pt ='".$data['kode_pt']."' and kd_kontraktor ='".$data['kd_kontraktor']."'");
    $this->db->trans_complete();
    return $query->result();
  } 
  public function model_get_list_bahp($data){
    $this->db->trans_start();
    $query = $this->db->query("SELECT
                                A .no_bapp,
                                A .lokasi_pekerjaan,
                                COALESCE (A .nilai_total, 0) AS nilai_total,
                                COALESCE (d .pjm, 0) - COALESCE (e .rls, 0) as pot_solar,
                                b.kode_kontraktor,
                                e.rls as realisasi 
                              FROM
                                spk.bapp_heading A
                              LEFT JOIN spk.kontrak_heading b ON A .no_kontrak = b.no_kontrak
                              AND b.kode_pt = A .kode_pt
                              AND A .tgl_posting IS NULL
                              LEFT JOIN (
                                SELECT
                                  SUM (total) AS pjm,kode_pt,kd_kontraktor
                                FROM
                                  accounting.pinjaman_solar WHERE is_approved = 't'
                              GROUP BY kode_pt,kd_kontraktor
                              ) AS d ON b.kode_pt = d.kode_pt and b.kode_kontraktor = d.kd_kontraktor
                              LEFT JOIN (
                                SELECT
                                  SUM (pot_solar) AS rls, kode_pt,kontraktor
                                FROM
                                  accounting.realisasi_solar
                              GROUP BY kode_pt,kontraktor
                              ) as e on b.kode_pt = e.kode_pt and b.kode_kontraktor = e.kontraktor
                              WHERE
                                A .kode_pt = '".$data['kode_pt']."'
                              AND b.kode_kontraktor = '".$data['kontraktor']."'
                             ");
    $this->db->trans_complete();
    return $query->result();
  }
  public function model_realisasi_solar($data){
      $this->db->trans_start();

      $query1 = $this->db->query("DELETE from accounting.realisasi_solar WHERE kode_pt='".$data['kode_pt']."' and no_realisasi='".$data['noreg']."'");

      $query2 = $this->db->query("INSERT into accounting.realisasi_solar 
                    VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                    array($data['kode_pt'],
                        $data['noreg'],
                        $data['tgl'],
                        $data['kontraktor'],
                        $data['no_bahp'],
                        $data['ket'],
                        $data['tot_bahp'],
                        $data['pot_solar'],
                        $data['total'],
                        $this->session->userdata['logged_in']['npk'],
                        'f',
                        'now()',
                        '2',
                        null,
                        $data['kode_npk1'],
                        $data['kode_npk2'],
                        $data['kode_npk3'],                
                    ));
      $cek_solar = $this->db->query("select kd_kontraktor,sisa,pinjaman,realisasi from accounting.sisa_potongan_solar WHERE kode_pt ='".$data['kode_pt']."' and kd_kontraktor ='".$data['kontraktor']."'");
      $get_pinjaman = $cek_solar->result();
      $sisanya = $get_pinjaman[0]->pinjaman - ($get_pinjaman[0]->realisasi + $data['pot_solar']);
      
      $this->db->query("UPDATE accounting.sisa_potongan_solar set realisasi = realisasi + '".$data['pot_solar']."', sisa = '".$sisanya."' WHERE kode_pt ='".$data['kode_pt']."' and kd_kontraktor ='".$data['kontraktor']."'");
      $this->db->query("UPDATE spk.bapp_heading set tgl_posting_solar =now() WHERE no_bapp ='".$data['no_bahp']."'");
  //insert authorisasi
    $data['site'] = $data['kode_pt'];
    $data['modul'] = 'Realisasi Solar';
    $data['no_transaksi']  =$data['noreg'];
    $data['url_doc'] = 'accounting/cetak_realisasi_solar/'.$data['site'].'/'.str_replace('/','_',$data['noreg']);
    $data['table'] = 'accounting.realisasi_solar';
    $data['field'] = 'no_realisasi';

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

  public function cek_jurnal_posting_ttg($no_ttg){
    $sql = $this->db->query("select no_jurnal from inventory.transaksi_ttg_heading where trim(no_ttg)='".trim($no_ttg)."' ");
    $row = $sql->result();
    $no_jurnal = $row[0]->no_jurnal;

    $qry = $this->db->query("select flag from accounting.jurnal_memorial_heading where trim(no_jurnal)='".trim($no_jurnal)."' and flag='t'");
    
    if ($qry->num_rows >0 ){   
      return false;
    }else{
      $this->db->query("delete from accounting.jurnal_memorial_heading where no_jurnal='".trim($no_jurnal)."'");
      $this->db->query("delete from accounting.jurnal_memorial_detail where no_jurnal='".trim($no_jurnal)."'");
      return true;
    }
  }

  public function cek_jurnal_posting_skb($no_skb){
    $sql = $this->db->query("select no_jurnal from inventory.transaksi_fkb_heading where trim(no_fkb)='".trim($no_skb)."' ");
    $row = $sql->result();
    $no_jurnal = $row[0]->no_jurnal;

    $qry = $this->db->query("select flag from accounting.jurnal_memorial_heading where trim(no_jurnal)='".trim($no_jurnal)."' and flag='t'");
    
    if ($qry->num_rows >0 ){   
      return false;
    }else{
      $this->db->query("delete from accounting.jurnal_memorial_heading where no_jurnal='".trim($no_jurnal)."'");
      $this->db->query("delete from accounting.jurnal_memorial_detail where no_jurnal='".trim($no_jurnal)."'");
      return true;
    }
  }

  public function model_delete_realisasi_solar($data){
  $this->db->trans_start();
    $this->db->query("update spk.bapp_heading set tgl_posting_solar = null WHERE kode_pt ='".$data['kode_pt']."' and no_bapp ='".$data['no_bahp']."'");
    
      $sql = $this->db->query("DELETE FROM accounting.realisasi_solar
                                  WHERE kode_pt = ?
                                  AND  no_realisasi = ?",
                                  array($data['kode_pt'],
                                  $data['noreg']));

      $container = $data['noreg'];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'hapus : Realisasi Solar '.$data['noreg'].' | '.
      'data : '.$container;
      $this->master->log($string);
      $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
}
}
?>