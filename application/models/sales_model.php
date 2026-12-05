<?php
Class Sales_model extends CI_Model {
  // Fetch data according to per_page limit.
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

  public function model_last_suplier($site_id){
      $query = $this->db->query("SELECT max(kode_suplier) as kode_suplier 
                                FROM sales.master_suplier 
                                WHERE kode_pt = '".$site_id."' AND status = '1' LIMIT 1");

      $json = array();
      foreach ($query->result() as $row) {
          $kode_suplier = explode('.',$row->kode_suplier);

          $kode_depan = $kode_suplier[0];
          $kode_belakang = $kode_suplier[1];

          $json[] = array("kode_depan"=>$kode_depan,
                          "kode_belakang"=>$kode_belakang);
      }

      $kodeData = array('kodeData'=>$json);
      print json_encode($kodeData);
  }

  public function model_last_so($site_id){
      $this->db->trans_start();
      $query = $this->db->query("SELECT (CASE WHEN (trim(substring(no_so from 4 for 3)) IS NULL OR trim(substring(no_so from 4 for 3)) = ' ') 
                                THEN '0' ELSE trim(substring(no_so from 4 for 3)) END) AS no_akhir
                                FROM sales.transaksi_so_heading
                                WHERE trim(substring(no_so from 10 for 5)) = '".$site_id."'
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_so from 19 for 4)) IS NULL OR trim(substring(no_so from 19 for 4)) = '') 
                                  THEN '0' ELSE trim(substring(no_so from 19 for 4)) 
                                  END) ,'0') as integer) = date_part('year', now())
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_so from 16 for 2)) IS NULL OR trim(substring(no_so from 16 for 2)) = '') 
                                  THEN '0' ELSE trim(substring(no_so from 16 for 2)) 
                                  END) ,'0') as integer) = date_part('month', now())
                                AND trim(substring(no_so from 24 for 2)) = ( SELECT no_lokasi FROM accounting.tperusahaan where kode_pt = '".$site_id."')
                                AND id_posting = '".$this->session->userdata['logged_in']['npk']."' group by no_so  order by no_so DESC limit 1");
      $this->db->trans_complete();

      $json = array();
      foreach ($query->result() as $row) {
          $json[] = array("no_akhir"=>$row->no_akhir);
      }

      $soData = array('soData'=>$json);
      print json_encode($soData);
  }

  public function model_list_so($site_id){
      $query = $this->db->query("SELECT no_so
                                FROM sales.transaksi_so_heading
                                WHERE kode_pt = '".$site_id."'
                                AND flag='2' and status='1'
                                AND tgl_posting IS NULL and is_approved='t'
                                AND no_so NOT IN 
                                  (SELECT no_so 
                                    FROM sales.transaksi_do_heading
                                    WHERE kode_pt = '".$site_id."'
                                  )");

      $json = array();
      foreach ($query->result() as $row) {
          $json[] = array("no_so"=>$row->no_so);
      }

      $soListData = array('soListData'=>$json);
      print json_encode($soListData);
  }

  public function model_list_do($site_id,$param){
      $inti = (int)$site_id-1;
      $plasma = (int)$site_id+1;
      $where = '';

      if ($param == 1) {
         $tgl_posting = 'AND a.tgl_posting is NULL';
         $where .= " and (a.kode_pt = '".$site_id."' or a.kode_pt = '".$inti."' or a.kode_pt = '".$plasma."')";
      } else if($param == 2) {
         $tgl_posting = 'AND a.tgl_posting_inv is NULL';
         $where .= " and a.kode_pt = '".$site_id."'";
      } else {
         $tgl_posting = '';
         $where .= " and a.kode_pt = '".$site_id."'";
      }
      $query = $this->db->query("SELECT a.no_do, COALESCE(CASE 
                                                    WHEN (b.user = '1') THEN b.uang_muka1
                                                    WHEN (b.user = '2') THEN b.uang_muka2
                                                    ELSE b.uang_muka3
                                               END,0) AS uang_muka
                                FROM sales.transaksi_do_heading a
                                LEFT JOIN sales.transaksi_so_heading b ON a.kode_pt=b.kode_pt AND a.no_so = b.no_so
                                WHERE a.flag='2'".$where.' '.$tgl_posting." and a.is_approved ='t' ORDER BY a.insert_date desc");

      $json = array();
      foreach ($query->result() as $row) {
          $json[] = array("no_do"=>$row->no_do,"uang_muka"=>$row->uang_muka,"k_transp"=>$row->kode_transportir,"n_transp"=>$row->nama_transportir);
      }

      $doListData = array('doListData'=>$json);
      print json_encode($doListData);
  }

  public function model_last_do($site_id){
      $this->db->trans_start();
      $query = $this->db->query("SELECT id FROM users where npk = '".$this->session->userdata['logged_in']['npk']."' LIMIT 1");
      $rs = $query->result();
      $user_id = $rs[0]->id;

      //AND flag = '2'
      $query = $this->db->query("SELECT (CASE WHEN (trim(substring(no_do from 4 for 3)) IS NULL OR trim(substring(no_do from 4 for 3)) = ' ') 
                                THEN '0' ELSE trim(substring(no_do from 4 for 3)) END) AS no_akhir
                                FROM sales.transaksi_do_heading
                                WHERE trim(substring(no_do from 10 for 5)) = '".$site_id."'
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_do from 19 for 4)) IS NULL OR trim(substring(no_do from 19 for 4)) = '') 
                                  THEN '0' ELSE trim(substring(no_do from 19 for 4)) 
                                  END) ,'0') as integer) = date_part('year', now())
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_do from 16 for 2)) IS NULL OR trim(substring(no_do from 16 for 2)) = '') 
                                  THEN '0' ELSE trim(substring(no_do from 16 for 2)) 
                                  END) ,'0') as integer) = date_part('month', now())
                                
                                AND trim(substring(no_do from 24 for 2)) = ( SELECT no_lokasi FROM accounting.tperusahaan where kode_pt = '".$site_id."')
                                AND id_posting = '".$this->session->userdata['logged_in']['npk']."' group by no_do  order by no_do DESC limit 1");
      $this->db->trans_complete();

      $json = array();
      foreach ($query->result() as $row) {
          $json[] = array("no_akhir"=>$row->no_akhir);
      }

      $doData = array('doData'=>$json);
      print json_encode($doData);
  }

  public function model_last_sj($site_id){
      $this->db->trans_start();
      $query = $this->db->query("SELECT id FROM users where npk = '".$this->session->userdata['logged_in']['npk']."' LIMIT 1");
      $rs = $query->result();
      $user_id = $rs[0]->id;

      //AND flag = '2'
      $query = $this->db->query("SELECT (CASE WHEN (trim(substring(no_sj from 4 for 3)) IS NULL OR trim(substring(no_sj from 4 for 3)) = ' ') 
                                THEN '0' ELSE trim(substring(no_sj from 4 for 3)) END) AS no_akhir
                                FROM sales.transaksi_sj_heading
                                WHERE trim(substring(no_sj from 10 for 5)) = '".$site_id."'
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_sj from 19 for 4)) IS NULL OR trim(substring(no_sj from 19 for 4)) = '') 
                                  THEN '0' ELSE trim(substring(no_sj from 19 for 4)) 
                                  END) ,'0') as integer) = date_part('year', now())
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_sj from 16 for 2)) IS NULL OR trim(substring(no_sj from 16 for 2)) = '') 
                                  THEN '0' ELSE trim(substring(no_sj from 16 for 2)) 
                                  END) ,'0') as integer) = date_part('month', now())
                                
                                AND trim(substring(no_sj from 24 for 2)) = ( SELECT no_lokasi FROM accounting.tperusahaan where kode_pt = '".$site_id."')
                                AND id_posting = '".$this->session->userdata['logged_in']['npk']."' group by no_sj  order by no_sj DESC limit 1");
      $this->db->trans_complete();

      $json = array();
      foreach ($query->result() as $row) {
          $json[] = array("no_akhir"=>$row->no_akhir);
      }

      $sjData = array('sjData'=>$json);
      print json_encode($sjData);
  }


  public function model_id_posting($site_id = ''){
    $this->db->trans_start();
    $query = $this->db->query("SELECT id_posting
                              FROM sales.transaksi_so_heading
                              GROUP BY id_posting");
    $this->db->trans_complete();

    $json = array();
    foreach ($query->result() as $row) {
        $json[] = array("id_posting"=>$row->id_posting);
    }

    $postingData = array('postingData'=>$json);
    print json_encode($postingData);
  }

  public function model_id_select($site_id,$lokasi){
    $this->db->trans_start();
    /*
    $query = $this->db->query("SELECT no_npk, nama
                              FROM payroll.master_biodata
                              WHERE kode_pt = '".$site_id."'
                              AND lokasi = '".$lokasi."'");
    */
    $query = $this->db->query("SELECT no_npk, nama
                              FROM payroll.master_biodata
                              WHERE kode_pt = '".$site_id."'");
    
    $this->db->trans_complete();
    $json = array();
    foreach ($query->result() as $row) {
        $json[] = array("no_npk"=>$row->no_npk,
                        "nama"=>$row->nama);
    }

    $setujuData = array('setujuData'=>$json);
    print json_encode($setujuData);
  }

  /*public function model_list_currency(){
      $query = $this->db->query("SELECT *  FROM sales.master_mata_uang ORDER BY id_mata_uang asc");

      $json = array();
      foreach ($query->result() as $row) {
          $json[] = array("nama_mata_uang"=>$row->mata_uang);
      }

      $data = array('data'=>$json);
      print json_encode($data);
  }*/


  // pragma mark trans buyer
  public function model_master_buyer($data){
    $query = $this->db->query("SELECT * FROM sales.master_suplier 
                              WHERE kode_pt = ? 
                              AND status = ? 
                              ORDER BY kode_suplier",
                              array($data['kode_pt'],$data['status']));

    return $query->result() ;
  }

  public function model_proses_buyer($param){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode']) ; $i++){
        $query1 = $this->db->query("DELETE FROM sales.master_suplier 
                                  WHERE kode_pt = ? 
                                  AND status = ?
                                  AND kode_suplier = ?",
                                  array(($param['kode_pt'] != '' ? $param['kode_pt'] : '0'),
                                  '1', $param['last_data'][$i]));
        
        $query2 = $this->db->query("INSERT INTO sales.master_suplier 
                                      VALUES (?,?,?,?,?,?,'1',?,'-','2',?,?,?,'','1','1',?,?,?)",
                                      array($param['kode_pt'],
                                      $param['kode'][$i],
                                      $param['name'][$i],
                                      $param['telpon'][$i],
                                      $param['alamat1'][$i],
                                      $param['alamat2'][$i],
                                      $param['npwp'][$i],
                                      $param['up'][$i],
                                      $param['bayar1'][$i],
                                      $param['bayar2'][$i],
                                      $param['norek'][$i],
                                      $param['namarek'][$i],'now()'));

        $container = $param['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : setup master buyer | '.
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

  public function model_insert_buyer($param,$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode']) ; $i++){

      $query1 = $this->db->query("DELETE FROM sales.master_suplier
                                    WHERE kode_pt = ?
                                    AND kode_suplier = ?
                                    AND status = '1'",
                                    array($param['kode_pt'],
                                    $param['kode'][$i]));


      $query2 = $this->db->query("INSERT INTO sales.master_suplier 
                                      VALUES (?,?,?,?,?,?,'1',?,'-','2',?,?,?,'','1','1',?,?)",
                                      array($param['kode_pt'],
                                      $param['kode'][$i],
                                      $param['name'][$i],
                                      $param['telpon'][$i],
                                      $param['alamat1'][$i],
                                      $param['alamat2'][$i],
                                      $param['npwp'][$i],
                                      $param['up'][$i],
                                      $param['bayar1'][$i],
                                      $param['bayar2'][$i],
                                      $param['norek'][$i],
                                      $param['namarek'][$i],'now()'));

      $container = $param['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : setup master buyer | '.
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

  public function model_update_buyer($param,$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode']) ; $i++){
      $query1 = $this->db->query("UPDATE sales.master_suplier 
                                SET flag = '1'
                                WHERE kode_pt = ?
                                AND kode_suplier = ?
                                AND status = '1'",
                                array($param['kode_pt'],
                                $param['kode'][$i]));

      $container = $param['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'batal-simpan : setup master buyer | '.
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

  public function model_delete_buyer($param,$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode']) ; $i++){
      $query1 = $this->db->query("DELETE FROM sales.master_suplier 
                                    WHERE kode_pt = ?
                                    AND status = ?
                                    AND kode_suplier = ?",
                                    array(
                                    $param['kode_pt'],
                                    '1',
                                    $param['kode'][$i]));

      $container = $param['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'delete : setup master buyer | '.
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

  public function model_hapus_buyer($param,$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode']) ; $i++){
      $query1 = $this->db->query("DELETE FROM sales.master_suplier 
                                    WHERE kode_pt = ?
                                    AND status = ?
                                    AND kode_suplier = ?",
                                    array(
                                    ($param['kode_pt'] != '' ? $param['kode_pt'] : '0'),
                                    '1',
                                    $param['kode'][$i]));

      $container = $param['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'delete : setup master buyer | '.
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

  /*pragma mark trans so */
  public function record_count_sales_order($filter) {
    $where = "";
      if ($filter['search'] != ""){
        $where .= " AND upper(b.kode_pt) like '%".$filter['search'] ."%'";
        $where .= " OR upper(a.no_so) like'%".$filter['search'] ."%'";                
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
              FROM sales.transaksi_so_heading a
              INNER JOIN accounting.tperusahaan b on a.kode_pt=b.kode_pt
              WHERE  a.status ='1' and tgl_posting IS NULL ".$where);
      return $query->num_rows();
  }

  public function fetch_data_sales_order($limit, $offset, $filter) {
    $where = "";
    if ($filter['search'] != ""){
      $where .= " AND (upper(b.kode_pt) like '%".$filter['search'] ."%'";
      $where .= " OR upper(a.no_so) like'%".$filter['search'] ."%')";                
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
              a.no_so,
              a.lokasi,
              a.id_setuju,
              date(a.awal_kontrak) as awal_kontrak,
              date(a.akhir_kontrak) as akhir_kontrak,
              b.nama_pt 
              FROM sales.transaksi_so_heading a
              INNER JOIN accounting.tperusahaan b on a.kode_pt=b.kode_pt
              WHERE  a.status ='1' and tgl_posting IS NULL ".$where.
              "ORDER BY no_so limit ".$limit." offset ".$offset);

    return $query->result() ;
  }


  public function model_trans_so_heading($site_id,$no_so){
    $no_so = str_replace('_','/',$no_so);
    $query = $this->db->query("SELECT a.*,
                              ms1.nama_suplier as nama_suplier1,
                              ms2.nama_suplier as nama_suplier2,
                              ms3.nama_suplier as nama_suplier3,
                              mb.nama,mb2.nama as nama_setuju2,
                              mbi.nama as nama_pembuat
                              FROM sales.transaksi_so_heading a
                              LEFT JOIN sales.master_suplier ms1 on a.kode_pt = ms1.kode_pt AND a.buyer_1 = ms1.kode_suplier AND ms1.status = '1'
                              LEFT JOIN sales.master_suplier ms2 on a.kode_pt = ms2.kode_pt AND a.buyer_2 = ms2.kode_suplier AND ms2.status = '1'
                              LEFT JOIN sales.master_suplier ms3 on a.kode_pt = ms3.kode_pt AND a.buyer_3 = ms3.kode_suplier AND ms3.status = '1'
                              LEFT JOIN payroll.master_biodata mb on a.id_setuju = mb.no_npk
                              LEFT JOIN payroll.master_biodata mb2 on a.id_setuju2 = mb2.no_npk
                              LEFT JOIN payroll.master_biodata mbi on a.id_posting = mbi.no_npk
                              WHERE a.kode_pt = '".$site_id."'
                              AND a.no_so = '".$no_so."'");

    return $query->result() ;
  }

  public function model_trans_so_detail($site_id,$no_so){
    $no_so = str_replace('_','/',$no_so);
    $query = $this->db->query("SELECT * FROM sales.transaksi_so_detail 
                              WHERE kode_pt = '".$site_id."'
                              AND no_so = '".$no_so."'
                              ORDER BY jenis_barang");

    return $query->result() ;
  }

  public function model_transportir_detail($site_id,$no_so,$buyer_id) {
    $no_so = str_replace('_','/',$no_so);
    $query = $this->db->query("SELECT
                                transp_suplier.*,
                                ms_transp.nama_transportir,
                                ms_transp.tujuan,
                                ms_transp.harga
                              FROM
                                sales.transportir_suplier transp_suplier
                                INNER JOIN sales.master_transportir ms_transp ON transp_suplier.kode_transportir = ms_transp.kode_transportir AND transp_suplier.kode_pt = ms_transp.kode_pt
                              WHERE transp_suplier.kode_pt = '".$site_id."'
                              AND transp_suplier.no_so = '".$no_so."'
                              AND transp_suplier.kode_suplier = '".$buyer_id."'");
    return $query->result() ;
  }


  public function model_proses_so($param){
    //   for($i = 0; $i<count($param['last_data']); $i++){
    //   $barang_no = 'barang'.$i;
    //   print_r($param['last_data']);
    //   echo "<br>";
    // }
    //  die();
    $this->db->trans_start();

    $query1 = $this->db->query("DELETE FROM sales.transaksi_so_heading 
                                WHERE kode_pt = '".$param['site']."' 
                                and no_so = '".$param['no_so']."'");

    $query8 = $this->db->query("DELETE FROM sales.transportir_suplier 
                                WHERE kode_pt = '".$param['site']."' 
                                and no_so = '".$param['no_so']."'");

    $query2 = $this->db->query("DELETE FROM sales.transaksi_so_detail 
                                WHERE kode_pt = '".$param['site']."' 
                                and no_so = '".$param['no_so']."'");

    $date_so = $this->tool_model->convertDateYYMMDD($param['tgl_so']); 
    $periode1 = $this->tool_model->convertDateYYMMDD($param['periode1']);
    $periode2 = $this->tool_model->convertDateYYMMDD($param['periode2']);

    $query3 = $this->db->query("INSERT INTO sales.transaksi_so_heading 
                                VALUES (?,?,?,?,?,?,?,?,?,?,
                                        ?,?,?,?,?,?,?,?,?,?,
                                        ?,?,?,?,?,?,?,?,?,?,
                                        ?,?,?,?,?,?,?,?,?,?,
                                        ?,?,?,?,?,?,?,?,?)",
                                array(
                                $param['site'],
                                $param['no_so'],
                                $date_so,
                                $param['buyer1'],
                                $param['total1'],
                                $param['buyer2'],
                                $param['total2'],
                                $param['buyer3'],
                                $param['total3'],
                                $param['lokasi'],
                                $param['chk_buyer'],
                                $param['ket'],
                                $param['uang'],
                                '2',
                                NULL,
                                $this->session->userdata['logged_in']['npk'],
                                $param['setuju'],
                                $periode1,
                                $periode2,
                                $param['disc1'],
                                $param['disc2'],
                                $param['disc3'],
                                '0',
                                '-',
                                '-',
                                'now()',
                                'f',
                                $param['transport1'],
                                $param['transport2'],
                                $param['transport3'],
                                $param['syarat_penyerahan'],
                                $param['syarat_pembayaran'],
                                $param['mutu'],
                                $param['jenis_pengiriman'],
                                $param['gt_harga1'],
                                $param['gt_harga2'],
                                $param['gt_harga3'],
                                $param['setuju2'],
                                $param['status_ppn'],
                                $param['uang_muka1'],
                                $param['uang_muka2'],
                                $param['uang_muka3'],
                                $param['sisa_bayar1'],
                                $param['sisa_bayar2'],
                                $param['sisa_bayar3'],
                                $param['toleransi_qty'],
                                '1',
                                NULL,
                                $param['cara_bayar']));
    $sum_qty = 0;
    for($i = 0; $i<count($param['barang']); $i++){
        //$barang_no = 'barang'.$i;
        //if (!empty($param[$barang_no])) {

       // $jenis_barang = $param[$barang_no][0];
        $jenis_barang = $param['barang'][$i];
        $qty = $this->tool_model->getAmount($param['qty'][$i]);
        $harga1 = $this->tool_model->getAmount($param['harga1'][$i]);
        $harga2 = $this->tool_model->getAmount($param['harga2'][$i]);
        $harga3 = $this->tool_model->getAmount($param['harga3'][$i]);

        $total1 = floatval($qty)*floatval($harga1);
        $total2 = floatval($qty)*floatval($harga2);
        $total3 = floatval($qty)*floatval($harga3);

        $sum_qty += $qty;

        $query4 = $this->db->query("INSERT INTO sales.transaksi_so_detail 
                                    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)",
                                    array(
                                    $param['site'],
                                    $param['no_so'],
                                    $jenis_barang,
                                    strtoupper($param['satuan'][$i]),
                                    $qty,
                                    $harga1,
                                    $total1,
                                    $harga2,
                                    $total2,
                                    $harga3,
                                    $total3,
                                    '2',
                                    'now()'));
        if($param['transport1'] > 0) {
          for($x = 0; $x<count($param['last_data_transp1']); $x++) {
             $query5 = $this->db->query("INSERT INTO sales.transportir_suplier 
                                          VALUES (?,?,?,?,?,?)",
                                          array(
                                          $param['site'],
                                          $param['no_so'],
                                          $param['buyer1'],
                                          $param['last_data_transp1'][$x],
                                          $this->tool_model->getAmount($param['transport_qty1'][$x]),
                                          $this->tool_model->getAmount($param['transport_subtotal1'][$x])));
          }
        }

        if($param['transport2'] > 0) {
          for($y = 0; $y<count($param['last_data_transp2']); $y++){
              $query6 = $this->db->query("INSERT INTO sales.transportir_suplier 
                                            VALUES (?,?,?,?,?,?)",
                                            array(
                                            $param['site'],
                                            $param['no_so'],
                                            $param['buyer2'],
                                            $param['last_data_transp2'][$y],
                                            $this->tool_model->getAmount($param['transport_qty2'][$y]),
                                            $this->tool_model->getAmount($param['transport_subtotal2'][$y])));
          }
        }

        if($param['transport3'] > 0) {
            for($z = 0; $z<count($param['last_data_transp3']); $z++){
                $query7 = $this->db->query("INSERT INTO sales.transportir_suplier 
                                              VALUES (?,?,?,?,?,?)",
                                              array(
                                              $param['site'],
                                              $param['no_so'],
                                              $param['buyer3'],
                                              $param['last_data_transp3'][$z],
                                              $this->tool_model->getAmount($param['transport_qty3'][$z]),
                                              $this->tool_model->getAmount($param['transport_subtotal3'][$z])));
            }
        }

     //insert authorisasi
    $data['site'] = $param['site'];
    $data['modul'] = 'Sales Order';
    $data['no_transaksi']  =$param['no_so'];
    $data['url_doc'] = 'sales/cetak_so/'.$param['site'].'/'.str_replace('/','_',$param['no_so']);
    $data['table'] = 'sales.transaksi_so_heading';
    $data['field'] = 'no_so';

    $tingkat=1;
    $this->db->query("delete from approval where no_transaksi='".$param['no_so']."'");
    if(trim($param['setuju']) !=''){
      $data['no_npk']=$param['setuju'];
      $data['tingkat']=$tingkat++;
      $this->tool_model->add_approval($data);
    }
    if(trim($param['setuju2']) !=''){
 
      $data['no_npk']=$param['setuju2'];
      $data['tingkat']=$tingkat++;
       $data['send'] = 'true';
        $data['send'] = 'true';
      $this->tool_model->add_approval($data);
    }
    if(trim($param['pembuat']) !=''){
 
      $data['no_npk']=$param['pembuat'];
      $data['tingkat']=$tingkat++;
       $data['send'] = 'true';
        $data['send'] = 'true';
      $this->tool_model->add_approval($data);
    }
   
        $container = $jenis_barang;
        $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
        'insert : trans sales order | '.
        'data : '.$container;
        $this->master->log($string);
   }

   if($jenis_barang != '1') {
      $cek_stok_so = $this->db->get_where('pabrik.master_stok_produksi', array('kode_pt' => $param['site']));

      if($cek_stok_so->num_rows() > 0) {
          if($jenis_barang == '2') {
            $jenis_stok = 'stok_so_cpo';
          } else {
            $jenis_stok = 'stok_so_kernel';
          }

          $query8 = $this->db->query("UPDATE pabrik.master_stok_produksi SET ".$jenis_stok." = ".$jenis_stok." + ".$sum_qty." WHERE kode_pt = '".$param['site']."' ");
      }
   }

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function model_insert_so($param,&$status){
    $container = "";
    $this->db->trans_start();

    $query1 = $this->db->query("DELETE FROM sales.transaksi_so_heading 
                                WHERE kode_pt = '".$param['site']."' 
                                and no_so = '".$param['no_so']."'");

    $query2 = $this->db->query("INSERT INTO sales.transaksi_so_heading 
                                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                                array(
                                $param['site'],
                                $param['no_so'],
                                $param['tgl_so'],
                                $param['buyer1'],
                                $param['total1'],
                                $param['buyer2'],
                                $param['total2'],
                                $param['buyer3'],
                                $param['total3'],
                                $param['lokasi'],
                                $param['chk_buyer'],
                                $param['ket'],
                                $param['uang'],
                                '1',
                                NULL,
                                $this->session->userdata['logged_in']['npk'],
                                $param['setuju'],
                                $param['periode1'],
                                $param['periode2'],
                                $param['disc1'],
                                $param['disc2'],
                                $param['disc3'],
                                '0',
                                '-',
                                '-',
                                $param['status_ppn']));
    
    foreach ($param['index'] as $i) {
      $barang_no = 'barang'.$i;
      
      if (!empty($param[$barang_no])) {
        $todelete = "";
        if ($param[$barang_no][0] != $param['last_data'][0]) {
          $todelete = $param['last_data'][0];
        }else{
          $todelete = $param[$barang_no][0] ;
        }

        $query2 = $this->db->query("DELETE FROM sales.transaksi_so_detail 
                                    WHERE kode_pt = '".$param['site']."' 
                                    AND no_so = '".$param['no_so']."'
                                    AND jenis_barang = '".$todelete."'");


        $jenis_barang = $param[$barang_no][0];
        $qty = $this->tool_model->getAmount($param['qty'][0]);
        $harga1 = $this->tool_model->getAmount($param['harga1'][0]);
        $harga2 = $this->tool_model->getAmount($param['harga2'][0]);
        $harga3 = $this->tool_model->getAmount($param['harga3'][0]);

        $total1 = floatval($qty)*floatval($harga1);
        $total2 = floatval($qty)*floatval($harga2);
        $total3 = floatval($qty)*floatval($harga3);

        $query4 = $this->db->query("INSERT INTO sales.transaksi_so_detail 
                                    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)",
                                    array(
                                    $param['site'],
                                    $param['no_so'],
                                    $jenis_barang,
                                    strtoupper($param['satuan'][0]),
                                    $qty,
                                    $harga1,
                                    $total1,
                                    $harga2,
                                    $total2,
                                    $harga3,
                                    $total3,
                                    '2',
                                    'now()'));
        }
         }
 //insert authorisasi
    $data['site'] = $data['site'];
    $data['modul'] = 'Sales Order';
    $data['no_transaksi']  =$data['no_so'];
    $data['url_doc'] = 'sales/cetak_so/'.$data['site'].'/'.str_replace('/','_',$data['no_so']);
    $data['table'] = 'sales.transaksi_so_heading';
    $data['field'] = 'no_so';

    $tingkat=1;
    $this->db->query("delete from approval where no_transaksi='".$data['no_so']."'");
    if(trim($data['setuju']) !=''){
      $data['no_npk']=$data['setuju'];
      $data['tingkat']=$tingkat++;
      $this->tool_model->add_approval($data);
    }
    if(trim($data['pembuat']) !=''){
 
      $data['no_npk']=$data['pembuat'];
      $data['tingkat']=$tingkat++;
       $data['send'] = 'true';
        $data['send'] = 'true';
      $this->tool_model->add_approval($data);
    }
        $container = $jenis_barang;
        $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
        'insert : trans sales order | '.
        'data : '.$container;
        $this->master->log($string);

     
    
    
    
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function model_update_so($param){
    //insert detail & header
    $this->db->trans_start();
    $query1 = $this->db->query("UPDATE sales.transaksi_so_heading 
                                SET flag = '1'
                                WHERE kode_pt = ?
                                AND no_so = ?",
                                array($param['site'],
                                $param['no_so']));

    $query2 = $this->db->query("UPDATE sales.transaksi_so_detail 
                              SET flag = '1'
                              WHERE kode_pt = '".$param['site']."'
                              AND no_so = '".$param['no_so']."'");

    $detail_so = $this->db->get_where('sales.transaksi_so_detail', array('kode_pt' => $param['site'], 'no_so' => $param['no_so']));
    if($detail_so->num_rows() > 0) {
        $row = $detail_so->row();
        $jenis_barang = $row->jenis_barang;
        $qty = $row->jumlah;
  
        if($jenis_barang == '2') {
          $jenis_stok = 'stok_so_cpo';
        } else {
          $jenis_stok = 'stok_so_kernel';
        }

        $query3 = $this->db->query("UPDATE pabrik.master_stok_produksi SET ".$jenis_stok." = ".$jenis_stok." - ".$qty." WHERE kode_pt = '".$param['site']."' ");
    }
    
     //delete approval
    $this->tool_model->delete_approval($param['no_so']);
    //end delete approval

    $container = $param['no_so'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'buka kunci : trans sales order | '.
    'data : '.$container;
    $this->master->log($string);
    
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function model_hapus_so($param,$status){
    $this->db->trans_start();

    //foreach ($param['index'] as $i) {
      $barang_no = 'barang0';
      
      if (!empty($param[$barang_no])) {
        $jenis_barang = $param[$barang_no][0];
        $query1 = $this->db->query("DELETE FROM sales.transaksi_so_detail 
                                    WHERE kode_pt = '".$param['site']."' 
                                    AND no_so = '".$param['no_so']."'
                                    AND jenis_barang = '".$jenis_barang."'");
        $container = $jenis_barang;
        $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
        'hapus : trans sales order | '.
        'data : '.$container;
        $this->master->log($string);

      }
    //}

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function model_delete_so($param,$status){
    $this->db->trans_start();
    $query1 = $this->db->query("DELETE FROM sales.transaksi_so_heading
                                WHERE kode_pt = ?
                                AND no_so = ?",
                                array($param['site'],
                                $param['no_so']));

    $query2 = $this->db->query("DELETE FROM sales.transaksi_so_detail
                                WHERE kode_pt = ?
                                AND no_so = ?",
                                array($param['site'],
                                $param['no_so']));
    $query3 = $this->db->query("DELETE FROM sales.transportir_suplier
                                WHERE kode_pt = ?
                                AND no_so = ?",
                                array($param['site'],
                                $param['no_so']));
    
    $container = $param['no_so'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'delete : trans sales order | '.
    'data : '.$container;
    $this->master->log($string);
    

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }


  /*pragma mark trans do */
  public function record_count_delivery_order($filter) {
    $where = "";
      if ($filter['search'] != ""){
        $where .= " AND (upper(b.kode_pt) like '%".$filter['search'] ."%'";
        $where .= " OR upper(a.no_so) like'%".$filter['search'] ."%'"; 
        $where .= " OR upper(a.no_do) like'%".$filter['search'] ."%')";               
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

      $query =  $this->db->query("SELECT * 
              FROM sales.transaksi_do_heading a
              INNER JOIN accounting.tperusahaan b on a.kode_pt=b.kode_pt
              WHERE a.status='1' and tgl_posting IS NULL ".$where);
      return $query->num_rows();
  }

  public function fetch_data_delivery_order($limit, $offset, $filter) {
    $where = "";
    if ($filter['search'] != ""){
      $where .= " AND (upper(b.kode_pt) like '%".$filter['search'] ."%'";
      $where .= " OR upper(a.no_so) like'%".$filter['search'] ."%'";    
      $where .= " OR upper(a.no_do) like'%".$filter['search'] ."%')";             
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
              a.no_so,
              a.no_do,
              a.lokasi,
              a.id_periksa,
              a.id_setuju,
              date(a.tgl_do) as tgl_do,
              b.nama_pt 
              FROM sales.transaksi_do_heading a
              INNER JOIN accounting.tperusahaan b on a.kode_pt=b.kode_pt
              WHERE a.status='1' and tgl_posting IS NULL ".$where.
              "ORDER BY no_so,no_do limit ".$limit." offset ".$offset);

    return $query->result() ;
  }

  public function model_count_so_by_do($site_id,$no_so){
    $this->db->trans_start();
    $no_so = str_replace('_','/',$no_so);
    $query = $this->db->query("SELECT count(no_so) as count
                              FROM sales.transaksi_do_heading
                              WHERE kode_pt = '".$site_id."' 
                              AND no_so = '".$no_so."'");
    $this->db->trans_complete();

    $json = array();
    foreach ($query->result() as $row) {
        $json[] = array("count"=>$row->count);
    }

    $countData = array('countData'=>$json);
    print json_encode($countData);
  }

  public function model_trans_so_heading_by_do($no_so){
    $no_so = str_replace('_','/',$no_so);
    $query = $this->db->query("SELECT tsh.buyer_1,
                              tsh.buyer_2, 
                              tsh.buyer_3,  
                              tsh.harga_b1,
                              tsh.harga_b2,
                              tsh.harga_b3,
                              tsh.mata_uang,
                              ms1.nama_suplier as nama_suplier_1,
                              ms2.nama_suplier as nama_suplier_2,
                              ms3.nama_suplier as nama_suplier_3, 
                              ms1.up as up1,
                              ms2.up as up2, 
                              ms3.up as up3,
                              tsh.USER,
                              tsh.mata_uang ,
                              tsh.disc_1,tsh.disc_2,tsh.disc_3,
                              tsd.total_b1_harga,tsd.total_b2_harga,tsd.total_b3_harga,
                              tsh.uang_muka1,tsh.uang_muka2,tsh.uang_muka3,
                              tsh.sisa_bayar1,tsh.sisa_bayar2,tsh.sisa_bayar3
                              FROM sales.transaksi_so_heading  tsh
                              INNER JOIN sales.transaksi_so_detail tsd ON tsh.no_so = tsd.no_so
                              LEFT JOIN sales.master_suplier ms1 ON tsh.kode_pt = ms1.kode_pt AND tsh.buyer_1 = ms1.kode_suplier AND ms1.status = '1'
                              LEFT JOIN sales.master_suplier ms2 ON tsh.kode_pt = ms2.kode_pt AND tsh.buyer_2 = ms2.kode_suplier AND ms2.status = '1'
                              LEFT JOIN sales.master_suplier ms3 ON tsh.kode_pt = ms3.kode_pt AND tsh.buyer_3 = ms3.kode_suplier AND ms3.status = '1'
                              WHERE tsh.no_so = '".$no_so."'");

    $json = array();
    foreach ($query->result() as $row) {
        $terbilang1 = ucwords($this->to_text($row->total_b1_harga));
        $terbilang2 = ucwords($this->to_text($row->total_b2_harga));
        $terbilang3 = ucwords($this->to_text($row->total_b3_harga));
        $json[] = array(
                "buyer_1"=>$row->buyer_1,
                "buyer_2"=>$row->buyer_2,
                "buyer_3"=>$row->buyer_3,
                "harga_b1"=>$row->harga_b1,
                "harga_b2"=>$row->harga_b2,
                "harga_b3"=>$row->harga_b3,
                "mata_uang"=>$row->mata_uang,
                "nama_suplier_1"=>$row->nama_suplier_1,
                "nama_suplier_2"=>$row->nama_suplier_2,
                "nama_suplier_3"=>$row->nama_suplier_3,
                "up1"=>$row->up1,
                "up2"=>$row->up2,
                "up3"=>$row->up3,
                "terbilang1"=>$terbilang1,
                "terbilang2"=>$terbilang2,
                "terbilang3"=>$terbilang3,
                "USER"=>$row->user,
                "disc_1"=>$row->disc_1,
                "disc_2"=>$row->disc_2,
                "disc_3"=>$row->disc_3,
                "total_b1_harga"=>$row->total_b1_harga,
                "total_b2_harga"=>$row->total_b2_harga,
                "total_b3_harga"=>$row->total_b3_harga);
    }

    $soHeading = array('soHeading'=>$json);
    print json_encode($soHeading);
  }

  public function model_trans_so_detail_by_do($no_so){
    $no_so = str_replace('_','/',$no_so);
    $query = $this->db->query("SELECT tsd.*,tsh.USER,
                                case 
                                when (tsh.user = '1') then 
                                    tsd.SATUAN_B1_HARGA - (tsd.SATUAN_B1_HARGA * (tsh.disc_1/100)) 
                                   when (tsh.user='2') then
                                    tsd.SATUAN_B2_HARGA - (tsd.SATUAN_B2_HARGA * (tsh.disc_2/100)) 
                                   else 
                                    tsd.SATUAN_B3_HARGA - (tsd.SATUAN_B3_HARGA * (tsh.disc_3/100)) 
                                   end as SATUAN_HARGA,
                               case 
                                when (tsh.user = '1') then 
                                    tsd.TOTAL_B1_HARGA - (tsd.TOTAL_B1_HARGA * (tsh.disc_1/100)) 
                                   when (tsh.user='2') then
                                    tsd.TOTAL_B2_HARGA - (tsd.TOTAL_B2_HARGA * (tsh.disc_2/100)) 
                                   else tsd.TOTAL_B3_HARGA - (tsd.TOTAL_B3_HARGA * (tsh.disc_3/100)) 
                                   end as TOTAL_HARGA, produk.inisial as nama_produk FROM sales.transaksi_so_detail tsd 
                              INNER JOIN sales.transaksi_so_heading tsh ON tsd.kode_pt = tsh.kode_pt AND tsd.no_so = tsh.no_so
                              LEFT JOIN sales.master_produk produk ON tsd.jenis_barang = produk.kode_produk
                              WHERE  tsd.no_so = '".$no_so."'");

    $json = array();
    foreach ($query->result() as $row) {
        $json[] = array("jenis_barang"=>$row->jenis_barang,
                        "nama_produk"=>$row->nama_produk,
                        "satuan"=>$row->satuan,
                        "jumlah"=>$row->jumlah,
                        "satuan_harga"=>$row->satuan_harga,
                        "total_harga"=>$row->total_harga,
                        "flag"=>$row->flag,
                        "USER"=>$row->user);
    }

    $soDetail = array('soDetail'=>$json);
    print json_encode($soDetail);
  }

  public function model_trans_do_heading($site_id,$no_do,$urut=''){

    $where = '';
    $group = '';
    if ($site_id != '-') {
      $where  .= " AND tdh.kode_pt = '".$site_id."'";
    }

    if ($no_do != '-') {
      $no_do = str_replace('_','/',$no_do);
      $where  .= " AND tdh.no_do = '".$no_do."'";
    }

    if ($site_id == '-' || $no_do == '-') {

      if ($urut == '1') {
        $where .= " AND tdh.alamat_1 != ''";
        $group= "GROUP BY tdh.alamat_1,tdh.tgl_do,tdh.no_so,ms.nama_suplier,tdh.top,tdh.delivery_date,tdh.mata_uang,tdh.up,tdh.kode_buyer,tdh.total_harga,tdh.lokasi,tdh.alamat_1,tdh.alamat_2,tdh.alamat_3,tdh.flag,mb1.nama,mb2.nama,mb3.nama,tdh.id_periksa,tdh.id_setuju,tdh.status_do,tdh.tgl_posting,tdh.uang_muka,tdh.sisa_pembayaran";
      }else if($urut == '2'){
        $where .= " AND tdh.alamat_2 != ''";
        $group= "GROUP BY tdh.alamat_2,tdh.tgl_do,tdh.no_so,ms.nama_suplier,tdh.top,tdh.delivery_date,tdh.mata_uang,tdh.up,tdh.kode_buyer,tdh.total_harga,tdh.lokasi,tdh.alamat_1,tdh.alamat_2,tdh.alamat_3,tdh.flag,mb1.nama,mb2.nama,mb3.nama,tdh.id_periksa,tdh.id_setuju,tdh.status_do,tdh.tgl_posting,tdh.uang_muka,tdh.sisa_pembayaran";
      }else if($urut == '3'){
        $where .= " AND tdh.alamat_3 != ''";
        $group= "GROUP BY tdh.alamat_3,tdh.tgl_do,tdh.no_so,ms.nama_suplier,tdh.top,tdh.delivery_date,tdh.mata_uang,tdh.up,tdh.kode_buyer,tdh.total_harga,tdh.lokasi,tdh.alamat_1,tdh.alamat_2,tdh.alamat_3,tdh.flag,mb1.nama,mb2.nama,mb3.nama,tdh.id_periksa,tdh.id_setuju,tdh.status_do,tdh.tgl_posting,tdh.uang_muka,tdh.sisa_pembayaran";
      }
    }
    
    $query = $this->db->query("SELECT 
                              tdh.no_so,
                              tdh.tgl_do,
                              tdh.kode_buyer,
                              ms.nama_suplier,
                              tdh.total_harga,
                              tdh.lokasi,
                              tdh.status_do,
                              tdh.alamat_1,
                              tdh.alamat_2,
                              tdh.alamat_3,
                              tdh.top,
                              tdh.delivery_date,
                              tdh.mata_uang,
                              tdh.up,
                              tdh.flag,
                              tdh.id_periksa,
                              tdh.uang_muka,
                              tdh.sisa_pembayaran,
                              tdh.id_setuju,
                              tdh.tgl_posting,
                              mb1.nama as nama1,
                              mb2.nama as nama2,
                              mb3.nama as nama3
                              FROM sales.transaksi_do_heading tdh
                              LEFT JOIN sales.master_suplier ms on tdh.kode_pt = ms.kode_pt AND tdh.kode_buyer = ms.kode_suplier and ms.status='1'
                              LEFT JOIN payroll.master_biodata mb1 on tdh.id_periksa = mb1.no_npk
                              LEFT JOIN payroll.master_biodata mb2 on tdh.id_setuju = mb2.no_npk
                              LEFT JOIN payroll.master_biodata mb3 on tdh.id_posting = mb3.no_npk
                              WHERE 1=1 ".$where .$group);

    return $query->result() ;

  }

  public function model_trans_do_detail($site_id,$no_do){

    $where = '';
    if ($site_id != 'empty') {
      $where  = " AND kode_pt = '".$site_id."'";
    }

    if ($no_do != 'empty') {
      $no_do = str_replace('_','/',$no_do);
      $where  = " AND no_do = '".$no_do."'";
    }

    
    $query = $this->db->query("SELECT a.*,b.inisial as nama_produk FROM sales.transaksi_do_detail a LEFT JOIN sales.master_produk b ON a.jenis_barang = b.kode_produk
                              WHERE 1=1 ".$where);

    return $query->result() ;
  }

  public function model_proses_do($param){
    $this->db->trans_start();

    $query1 = $this->db->query("DELETE FROM sales.transaksi_do_heading 
                                WHERE kode_pt = '".$param['site']."' 
                                AND no_so = '".$param['no_so']."'
                                AND no_do =  '".$param['no_do']."'");

    $query2 = $this->db->query("DELETE FROM sales.transaksi_do_detail 
                                WHERE kode_pt = '".$param['site']."' 
                                AND no_do =  '".$param['no_do']."'");

    $tgl_do = $this->tool_model->convertDateYYMMDD($param['tgl_do']);
    $tgl_kirim = $this->tool_model->convertDateYYMMDD($param['tgl_kirim']); 

    $query3 = $this->db->query("INSERT INTO sales.transaksi_do_heading 
                                VALUES (?,?,?,?,?,?,?,?,?,?,
                                        ?,?,?,?,?,?,?,?,?,?,
                                        ?,?,?,?,?,?)",
                                array(
                                $param['site'],
                                $param['no_so'],
                                $param['no_do'],
                                $tgl_do,
                                $param['suplier'],
                                $param['total_suplier'],
                                '0',
                                $param['lokasi'],
                                $param['uang'],
                                $param['up'],
                                '-',
                                $param['periksa'],
                                $param['setuju'],
                                $this->session->userdata['logged_in']['npk'],
                                NULL,
                                '2',
                                $param['alamat1'],
                                $param['alamat2'],
                                $param['alamat3'],
                                $param['term'],
                                $tgl_kirim,
                                $param['status_po'],
                                date('d/m/Y'),
                                'f',
                                $param['uang_muka'],
                                $param['sisa_pembayaran']));

    for($i = 0; $i<count($param['barang']); $i++){
        $jenis_barang = $param['barang'][$i];
        $qty          = $this->tool_model->getAmount($param['qty'][$i]);
        $harga        = $this->tool_model->getAmount($param['harga'][$i]);
        $total        = $this->tool_model->getAmount($param['total'][$i]);


        $query4 = $this->db->query("INSERT INTO sales.transaksi_do_detail 
                                    VALUES (?,?,?,?,?,?,?)",
                                    array(
                                    $param['site'],
                                    $param['no_do'],
                                    $jenis_barang,
                                    $param['satuan'][$i],
                                    $qty,
                                    $harga,
                                    $total));       
        $container = $jenis_barang;
        $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
        'insert : trans delivery order | '.
        'data : '.$container;
        $this->master->log($string);    
    }
                 //insert authorisasi
        $data['site'] = $param['site'];
        $data['modul'] = 'Delivery Order';
        $data['no_transaksi']  =$param['no_do'];
        $data['url_doc'] = 'sales/cetak_do/'.$param['site'].'/'.str_replace('/','_',$param['no_do']);
        $data['table'] = 'sales.transaksi_do_heading';
        $data['field'] = 'no_do';

        $tingkat=1;
        $this->db->query("delete from approval where no_transaksi='".$param['no_do']."'");
        if(trim($param['setuju']) !=''){
          $data['no_npk']=$param['setuju'];
          $data['tingkat']=$tingkat++;
          $this->tool_model->add_approval($data);
        }
        if(trim($param['periksa']) !=''){
     
          $data['no_npk']=$param['periksa'];
          $data['tingkat']=$tingkat++;
          $this->tool_model->add_approval($data);
        }
        if(trim($param['pembuat']) !=''){
     
          $data['no_npk']=$param['pembuat'];
          $data['tingkat']=$tingkat++;
           $data['send'] = 'true';
          $this->tool_model->add_approval($data);
        }

        $this->db->query("update sales.transaksi_so_heading 
                          set tgl_posting = '".date('d/m/Y')."'
                          where no_so='".$param['no_so']."'");

        // update  approval
        $this->db->query("update approval set tgl_posting =now() where no_transaksi='".$param['no_so']."' ");

        $this->db->trans_complete();
        if ($this->db->trans_status() === FALSE) {
          return false;
        }else{
          return true;
        } 
  }

  public function list_transportir_by_so($param) {
      $query = $this->db->query("SELECT
                                  A .kode_pt,
                                  A .no_so,
                                  c.no_so,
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
                                left join sales.transaksi_do_heading d ON C.no_so = d.no_so AND c .kode_pt = d.kode_pt and d.kode_buyer = case when (c.user='1') then c.buyer_1 when (c.user='2') then c.buyer_2 else c.buyer_3 end
                                where a.kode_suplier= case when (c.user='1') then c.buyer_1 when (c.user='2') then c.buyer_2 else c.buyer_3 end
                                and d.no_do = '".$param['kode_do']."' ORDER By a.kode_transportir asc");
      return $query->result();
  }

  public function check_qty_transportir($param) {
      $query = $this->db->query("SELECT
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
                                left JOIN sales.transaksi_so_heading c ON A.no_so = c.no_so
                                left join sales.transaksi_do_heading d ON A.no_so = c.no_so and a.kode_suplier = case when (c.user='1') then c.buyer_1 when (c.user='2') then c.buyer_2 else c.buyer_3 end
                                where a.kode_suplier= case when (c.user='1') then c.buyer_1 when (c.user='2') then c.buyer_2 else c.buyer_3 end
                                and d.no_do = '".$param['kode_do']."' and A .kode_transportir = '".$param['kode_npk4']."' ORDER By a.kode_transportir asc");
      if ($query->num_rows >0 ){
        return false;
      }else{
      return true;
      }
  }

  public function model_insert_do($param, &$status = null){
    $container = "";
    $this->db->trans_start();

    $query1 = $this->db->query("DELETE FROM sales.transaksi_do_heading 
                                WHERE kode_pt = '".$param['site']."' 
                                AND no_so = '".$param['no_so']."'
                                AND no_do =  '".$param['no_do']."'");

    $query2 = $this->db->query("INSERT INTO sales.transaksi_do_heading 
                                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                                array(
                                $param['site'],
                                $param['no_so'],
                                $param['no_do'],
                                $param['tgl_do'],
                                $param['suplier'],
                                $param['total_suplier'],
                                '0',
                                $param['lokasi'],
                                $param['uang'],
                                $param['up'],
                                '-',
                                $param['periksa'],
                                $param['setuju'],
                                $this->session->userdata['logged_in']['npk'],
                                NULL,
                                '2',
                                $param['alamat1'],
                                $param['alamat2'],
                                $param['alamat3'],
                                $param['term'],
                                $param['tgl_kirim'],
                                $param['status_po']));
    
    foreach ($param['index'] as $i) {
      $barang_no = 'barang'.$i;
      
      if (!empty($param[$barang_no])) {
        $todelete = "";
        if ($param[$barang_no][0] != $param['last_data'][0]) {
          $todelete = $param['last_data'][0];
        }else{
          $todelete = $param[$barang_no][0] ;
        }

        $query3 = $this->db->query("DELETE FROM sales.transaksi_do_detail 
                                    WHERE kode_pt = '".$param['site']."' 
                                    AND no_do = '".$param['no_do']."'
                                    AND jenis_barang = '".$todelete."'");


        $jenis_barang = $param[$barang_no][0];
        $qty = $this->tool_model->getAmount($param['qty'][$i]);
        $harga = $this->tool_model->getAmount($param['harga'][$i]);
        $total = $this->tool_model->getAmount($param['total'][$i]);

        $query4 = $this->db->query("INSERT INTO sales.transaksi_do_detail 
                                    VALUES (?,?,?,?,?,?,?)",
                                    array(
                                    $param['site'],
                                    $param['no_do'],
                                    $jenis_barang,
                                    $param['satuan'][$i],
                                    $qty,
                                    $harga,
                                    $total));



        $container = $jenis_barang;
        $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
        'insert : trans delivery order | '.
        'data : '.$container;
        $this->master->log($string);

      }
    }
    
                         //insert authorisasi
        $data['site'] = $param['site'];
        $data['modul'] = 'Delivery Order';
        $data['no_transaksi']  =$param['no_do'];
        $data['url_doc'] = 'sales/cetak_do/'.$param['site'].'/'.str_replace('/','_',$param['no_do']);
        $data['table'] = 'sales.transaksi_do_heading';
        $data['field'] = 'no_do';

        $tingkat=1;
        $this->db->query("delete from approval where no_transaksi='".$param['no_do']."'");
        if(trim($param['setuju']) !=''){
          $data['no_npk']=$param['setuju'];
          $data['tingkat']=$tingkat++;
          $this->tool_model->add_approval($data);
        }
        if(trim($param['periksa']) !=''){
     
          $data['no_npk']=$param['periksa'];
          $data['tingkat']=$tingkat++;
          $this->tool_model->add_approval($data);
        }
        if(trim($param['pembuat']) !=''){
     
          $data['no_npk']=$param['pembuat'];
          $data['tingkat']=$tingkat++;
           $data['send'] = 'true';
          $this->tool_model->add_approval($data);
        }

        // update  approval
        $this->db->query("update approval set tgl_posting =now() where no_transaksi='".$param['no_so']."' ");
    
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function model_update_do($param){
    //insert detail & header
    $this->db->trans_start();
    $query1 = $this->db->query("UPDATE sales.transaksi_do_heading 
                                SET flag = '1'
                                WHERE kode_pt = ?
                                AND no_so = ?
                                AND no_do = ?",
                                array($param['site'],
                                $param['no_so'],
                                $param['no_do']));

    $this->db->query("update sales.transaksi_so_heading 
                          set tgl_posting = NULL
                          where no_so='".$param['no_so']."'");


        //delete approval
    $this->tool_model->delete_approval($param['no_do']);
    //end delete approval


    $container = $param['no_do'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'buka kunci : trans delivery order | '.
    'data : '.$container;
    $this->master->log($string);
    
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function model_hapus_do($param, $status = null){
    $this->db->trans_start();

    //foreach ($param['index'] as $i) {
      $barang_no = 'barang0';
      
      if (!empty($param[$barang_no])) {
        $jenis_barang = $param[$barang_no][0];
        $query1 = $this->db->query("DELETE FROM sales.transaksi_do_detail 
                                    WHERE kode_pt = '".$param['site']."'
                                    AND no_do = '".$param['no_do']."'
                                    AND jenis_barang = '".$jenis_barang."'");
        $container = $jenis_barang;
        $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
        'hapus : trans delivery order | '.
        'data : '.$container;
        $this->master->log($string);

      }
    //}

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function model_delete_do($param){
    $this->db->trans_start();
    $query1 = $this->db->query("DELETE FROM sales.transaksi_do_heading
                                WHERE kode_pt = ?
                                AND no_so = ?
                                AND no_do = ?",
                                array($param['site'],
                                $param['no_so'],
                                $param['no_do']));

    $query2 = $this->db->query("DELETE FROM sales.transaksi_do_detail
                                WHERE kode_pt = ?
                                AND no_do = ?",
                                array($param['site'],
                                $param['no_do']));
      //cek masih ada do dengan no so tsb atau tidak
      $sql = $this->db->query("select no_do from sales.transaksi_do_heading where no_so='".$param['no_so']."'");
      if($sql->num_rows() == 0){
           // update flag kontrak dan approval
          $this->db->query("update approval set tgl_posting = null where no_transaksi='".$param['no_so']."' ");
      }
    
    $container = $param['no_do'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'delete : trans delivery order | '.
    'data : '.$container;
    $this->master->log($string);
    

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  /*pragma mark trans sj*/
  public function record_count_slip_jalan($filter) {
    $where = "";
      if ($filter['search'] != ""){
        $where .= " AND upper(b.kode_pt) like '%".$filter['search'] ."%'";
        $where .= " OR upper(a.no_do) like'%".$filter['search'] ."%'"; 
        $where .= " OR upper(a.no_sj) like'%".$filter['search'] ."%'";               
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
      $query =  $this->db->query("SELECT * 
              FROM sales.transaksi_sj_heading a
              INNER JOIN accounting.tperusahaan b on a.kode_pt=b.kode_pt
              WHERE tgl_posting IS NULL ".$where);
      return $query->num_rows();
  }

  public function fetch_data_slip_jalan($limit, $offset, $filter) {
    $where = "";
    if ($filter['search'] != ""){
      $where .= " AND (upper(b.kode_pt) like '%".$filter['search'] ."%'";
      $where .= " OR upper(a.no_do) like'%".$filter['search'] ."%'"; 
      $where .= " OR upper(a.no_sj) like'%".$filter['search'] ."%')";          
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
              a.no_do,
              a.no_sj,
              a.lokasi,
              date(a.tgl_sj) as tgl_sj,
              b.nama_pt,
              a.npk_supir,
              a.npk_ktu 
              FROM sales.transaksi_sj_heading a
              INNER JOIN accounting.tperusahaan b on a.kode_pt=b.kode_pt
              WHERE tgl_posting IS NULL ".$where.
              "ORDER BY a.insert_date desc limit ".$limit." offset ".$offset);

    return $query->result() ;
  }

  public function model_trans_sj_heading($site_id,$no_sj){
    $no_sj = str_replace('_','/',$no_sj);
    $query = $this->db->query("SELECT sjh.*,
                              tdh.kode_buyer,
                              ms.nama_suplier,
                              mb1.nama as nama_ktu,
                              CASE 
                                WHEN sjh.jenis_transport = '1' THEN mb2.nama 
                                WHEN sjh.jenis_transport = '2' THEN transportir.nama_transportir 
                              ELSE sjh.npk_supir END as nama_supir,  
                              mb3.nama as nama_periksa,
                              mb4.nama as nama_pembuat 
                              FROM sales.transaksi_sj_heading  sjh
                              LEFT JOIN sales.transaksi_do_heading tdh ON sjh.no_do = tdh.no_do AND sjh.kode_pt = tdh.kode_pt
                              LEFT JOIN sales.master_suplier ms ON tdh.kode_pt = ms.kode_pt AND tdh.kode_buyer = ms.kode_suplier AND sjh.kode_pt = ms.kode_pt and ms.status='1'
                              LEFT JOIN payroll.master_biodata mb1 on sjh.npk_ktu = mb1.no_npk 
                              LEFT JOIN payroll.master_biodata mb2 on sjh.npk_supir = mb2.no_npk
                              LEFT JOIN payroll.master_biodata mb3 on sjh.npk_periksa = mb3.no_npk
                              LEFT JOIN payroll.master_biodata mb4 on sjh.id_posting = mb4.no_npk
                              LEFT JOIN sales.master_transportir transportir on sjh.npk_supir = transportir.kode_transportir AND sjh.kode_pt = transportir.kode_pt
                              WHERE sjh.kode_pt = '".$site_id."'
                              AND no_sj = '".$no_sj."'");

    return $query->result() ;
  }

  public function model_trans_sj_detail($site_id,$no_sj){

    $where = '';
    if ($site_id != 'empty') {
      $where  = " AND a.kode_pt = '".$site_id."'";
    }

    if ($no_sj != 'empty') {
      $no_sj = str_replace('_','/',$no_sj);
      $where  = " AND no_sj = '".$no_sj."'";
    }

    $query = $this->db->query("SELECT a.* ,
                                y.ps3 as perhitungan,
                                y.ps3*a.jumlah as bjr,
                                produk.inisial as nama_produk
                                FROM sales.transaksi_sj_detail a                          
                                LEFT JOIN landclearing.standard_marihat y ON cast(y.umur_tahun as integer) = cast (trim(A.tm) as integer)+2 AND a.kode_pt = y.kode_pt
                                LEFT JOIN sales.master_produk produk ON a.jenis_barang = produk.kode_produk
                                WHERE 1=1 ".$where);

    return $query->result() ;
  }

  public function model_trans_do_heading_by_sj($no_do){
    $no_do = str_replace('_','/',$no_do);
    $query = $this->db->query("SELECT tdh.kode_buyer, 
                              tdh.total_harga,
                              ms.nama_suplier,
                              tsd.jenis_barang,
                              tsd.jumlah,
                              tsh.jns_pengiriman,
                              produk.inisial as nama_produk
                              FROM sales.transaksi_do_heading  tdh
                              INNER JOIN sales.transaksi_so_detail tsd ON tdh.kode_pt = tsd.kode_pt AND tdh.no_so=tsd.no_so
                              INNER JOIN sales.transaksi_so_heading tsh ON tdh.kode_pt = tsh.kode_pt AND tdh.no_so=tsh.no_so
                              INNER JOIN sales.master_suplier ms ON tdh.kode_pt = ms.kode_pt AND tdh.kode_buyer = ms.kode_suplier and ms.status='1'
                              LEFT JOIN sales.master_produk produk ON tsd.jenis_barang = produk.kode_produk
                              WHERE no_do = '".$no_do."'");

    $json = array();
    foreach ($query->result() as $row) {
        $terbilang = ucwords($this->to_text($row->total_harga));
        $json[] = array(
                "kode_buyer"=>$row->kode_buyer,
                "nama_produk"=>$row->nama_produk,
                "total_harga"=>$row->total_harga,
                "nama_suplier"=>$row->nama_suplier,
                "terbilang"=>$terbilang,
                "jns_pengiriman"=>$row->jns_pengiriman,
                "jenis_barang" => $row->jenis_barang);
    }

    $data = array('data'=>$json);
    print json_encode($data);
  }

  public function model_trans_do_detail_by_sj($no_do,$jenis_barang){
    $no_do = str_replace('_','/',$no_do);

    $where = '';
    if ($jenis_barang != '') {
      $where = " AND jenis_barang = '".$jenis_barang."'";
    }

    $query = $this->db->query("SELECT b.*,a.inisial as nama_produk FROM sales.transaksi_do_detail b LEFT JOIN sales.master_produk a ON b.jenis_barang = a.kode_produk 
                              WHERE no_do = '".$no_do."'".$where);

    $json = array();
    foreach ($query->result() as $row) {
        $json[] = array("jenis_barang"=>$row->jenis_barang,
                        "nama_produk"=>$row->nama_produk,
                        "satuan"=>$row->satuan,
                        "jumlah"=>$row->jumlah,
                        "harga_satuan"=>$row->harga_satuan,
                        "total_harga"=>$row->total_harga,
                        "flag"=>$row->flag);
    }

    $doDetail = array('doDetail'=>$json);
    print json_encode($doDetail);
  }

  public function model_proses_sj($data){
    $this->db->trans_start();

    $query1 = $this->db->query("DELETE FROM sales.transaksi_sj_heading 
                                WHERE kode_pt = '".$data['site']."' 
                                and no_do = '".$data['no_do']."'
                                and no_sj = '".$data['no_sj']."'");
    
    $tgl_sj = $this->tool_model->convertDateYYMMDD($data['tgl_sj']); 

    $jam_berangkat = date('Y-m-d').' '.$data['jam_kirim'].':00';
    $jam_datang = date('Y-m-d').' '.$data['jam_datang'].':00';
    $query3 = $this->db->query("INSERT INTO sales.transaksi_sj_heading 
                                VALUES (?,?,?,?,?,?,?,?,?,?,
                                        ?,?,?,?,?,?,?,?,?,?,
                                        ?,?,?,?,?,?,?,?,?,?,
                                        ?,?,?,?,?,?,?,?)",
                                array(
                                $data['site'],
                                $data['no_do'],
                                $data['no_sj'],
                                $data['lokasi'],
                                $tgl_sj,
                                $data['supir'],
                                $data['mobil'],
                                $data['setuju'],
                                '',
                                $data['bruto'],
                                $data['tarra'],
                                $data['potongan'],
                                $data['bersih'],
                                $data['harga'],
                                $data['total_suplier'],
                                '1',
                                '2',
                                null,
                                $this->session->userdata['logged_in']['npk'],
                                '0',
                                $jam_berangkat,
                                $data['ttd'],
                                null,
                                'now()',
                                $data['periksa'],
                                'f',
                                '1',
                                $data['jns_transport'],
                                $data['_bruto'],
                                $data['_tarra'],
                                $data['supir_franco'],
                                $jam_datang,
                                $data['no_sim'],
                                $data['no_segel'],
                                $data['ffa'],
                                $data['moist'],
                                $data['dirt'],
                                '1'));

    $query2 = $this->db->query("DELETE FROM sales.transaksi_sj_detail 
                                WHERE kode_pt = ?
                                and no_sj = ?",
                                array($data['site'],
                                $data['no_sj']));
    $akhir=count($data['lokasi_dt']);
    // for($i=0; $i<$akhir;$i++){
    //   print_r($data['no_sj']);
    //   echo "<br>";
    // }
    // die();
    for($i=0; $i<$akhir;$i++){
      //$barang_no = $data['barang0'];
     // if (!empty($data[$barang_no])) {
       
        
        $jenis_barang = $data['jenis_barang'][$i];

        //$jenis_barang = '1';
        $data['satuan'] = "KG";
        $bulan = substr($data['bulan'][$i],2);
        if (!is_numeric($bulan)) {
          $bulan = 0;
        }

        $tahun = substr($data['tahun'][$i],4);
        if (!is_numeric($tahun)) {
          $tahun = 0;
        }
 
        $total = $this->tool_model->getAmount($data['total'][$i]);
        $berat = $this->tool_model->getAmount($data['berat'][$i]);
        $bjr = $this->tool_model->getAmount($data['bjr'][$i]);
        $brondolan = $this->tool_model->getAmount($data['brondolan'][$i]);

        if(trim($data['tm'][$i]) == 'TBM 1'){
          $tm = '-2';
        }else if(trim($data['tm'][$i]) == 'TBM 2'){
            $tm = '-1';
        }else if(trim($data['tm'][$i]) == 'TBM 3'){
            $tm = '0';
        }else{
          $tm = preg_replace("/[^0-9]/","",$data['tm'][$i]);
          
        }

        //apabila CPO
        if($jenis_barang !='1'){
          $tm='999';
        }
              
        $query4 = $this->db->query("INSERT INTO sales.transaksi_sj_detail 
                                    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                                    array(
                                    $data['site'],
                                    $data['no_sj'],
                                    $jenis_barang,
                                    $data['lokasi_dt'][$i],
                                    $data['bulan'][$i],
                                    $data['tahun'][$i],
                                    $data['satuan'],
                                    $total,
                                    $data['ket'][$i],
                                    '2',
                                    null,
                                    $berat,
                                    $tm,
                                    $bjr,$brondolan));

        $container = $jenis_barang;
        $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
        'insert : trans slip jalan | '.
        'data : '.$container;
        $this->master->log($string);
        
      //}
    }

    //update is sortasi untuk membedakan cpo
    if($jenis_barang !='1'){
      $this->db->query("update sales.transaksi_sj_heading set is_sortasi='3' where no_sj='".$data['no_sj']."'");
    }

      //insert authorisasi
        $data['site'] = $data['site'];
        $data['modul'] = 'Slip Pengantar Barang';
        $data['no_transaksi']  =$data['no_sj'];
        $data['url_doc'] = 'sales/cetak_sj/'.$data['site'].'/'.str_replace('/','_',$data['no_sj']);
        $data['table'] = 'sales.transaksi_sj_heading';
        $data['field'] = 'no_sj';

        $tingkat=1;
        $this->db->query("delete from approval where no_transaksi='".$data['no_sj']."'");
        if(trim($data['setuju']) !=''){
          $data['no_npk']=$data['setuju'];
          $data['tingkat']=$tingkat++;
          $this->tool_model->add_approval($data);
        }
        if(trim($data['periksa']) !=''){   
          $data['no_npk']=$data['periksa'];
          $data['tingkat']=$tingkat++;
          $this->tool_model->add_approval($data);
        }
        if(trim($data['pembuat']) !=''){  
          $data['no_npk']=$data['pembuat'];
          $data['tingkat']=$tingkat++;
           $data['send'] = 'true';
          $this->tool_model->add_approval($data);
        }
        
        $berat_do = 0;
        $berat_sj = 0;
        $count_berat_do = $this->db->query("SELECT
                                              sum(((b.toleransi_qty/100)*c.jumlah)+c.jumlah) as berat_do
                                            FROM
                                              sales.transaksi_do_heading A
                                            LEFT JOIN sales.transaksi_so_heading b ON A .kode_pt = b.kode_pt
                                            AND A .no_so = b.no_so
                                            LEFT JOIN sales.transaksi_do_detail c ON A .kode_pt = b.kode_pt
                                            AND A .no_do = c.no_do WHERE a.no_do = '".$data['no_do']."'");

        if($count_berat_do->num_rows() > 0) {
          $berat_do = $count_berat_do->row()->berat_do;
        }

        $count_berat_sj = $this->db->query("SELECT
                                              SUM(b.berat) AS berat_sj
                                            FROM
                                              sales.transaksi_sj_heading A
                                            LEFT JOIN sales.transaksi_sj_detail b ON A .kode_pt = b.kode_pt
                                            AND A .no_sj = b.no_sj
                                            WHERE a.no_do = '".$data['no_do']."'");

        if($count_berat_sj->num_rows() > 0) {
          $berat_sj = $count_berat_sj->row()->berat_sj;
        }

        if($berat_sj >= $berat_do) {
            $this->db->query("update sales.transaksi_do_heading 
                              set tgl_posting = '".date('d/m/Y')."'
                              where no_do='".$data['no_do']."'");
        }
        // update  approval
     $this->db->query("update approval set tgl_posting =now() where no_transaksi='".$data['no_do']."' ");
    
    

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function model_insert_sj($data,&$status){
    $container = "";
    $this->db->trans_start();

    $query1 = $this->db->query("DELETE FROM sales.transaksi_sj_heading 
                                WHERE kode_pt = '".$data['site']."' 
                                and no_do = '".$data['no_do']."'
                                and no_sj = '".$data['no_sj']."'");

    $jam_berangkat = date('d-m-Y').' '.$data['jam_kirim'].':00';
    $query2 = $this->db->query("INSERT INTO sales.transaksi_sj_heading 
                                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                                array(
                                $data['site'],
                                $data['no_do'],
                                $data['no_sj'],
                                $data['lokasi'],
                                $data['tgl_sj'],
                                $data['supir'],
                                $data['mobil'],
                                $data['setuju'],
                                '',
                                $data['bruto'],
                                $data['tarra'],
                                $data['potongan'],
                                $data['bersih'],
                                $data['harga'],
                                $data['total_suplier'],
                                '1',
                                '2',
                                NULL,
                                $this->session->userdata['logged_in']['npk'],
                                '0',
                                $jam_berangkat,
                                $data['ttd'],
                                null,'now()',$data['periksa']));
    
   //foreach ($data['index'] as $i) {
     $akhir=count($data['lokasi_dt']);
  
    for($i = 0; $i<$akhir;$i++){
      $barang_no = 'barang'.$i;
      
      if (!empty($data[$barang_no])) {
        $todelete = "";
        if ($data[$barang_no][0] != $data['last_data'][0]) {
          $todelete = $data['last_data'][0];
        }else{
          $todelete = $data[$barang_no][0] ;
        }

        $query3 = $this->db->query("DELETE FROM sales.transaksi_sj_detail 
                                    WHERE kode_pt = '".$data['site']."' 
                                    AND no_sj = '".$data['no_sj']."'
                                    AND jenis_barang = '".$todelete."'");


        $jenis_barang = $data[$barang_no][0];
        $data['satuan'] = "KG";
        $bulan = substr($data['bulan'][$i],2);
        if (!is_numeric($bulan)) {
          $bulan = 0;
        }

        $tahun = substr($data['tahun'][$i],4);
        if (!is_numeric($tahun)) {
          $tahun = 0;
        }

        $total = $this->tool_model->getAmount($data['total'][$i]);
        $berat = $this->tool_model->getAmount($data['berat'][$i]);
        $bjr = $this->tool_model->getAmount($data['bjr'][$i]);
        if(trim($data['tm'][$i]) == 'TBM 1'){
          $tm = '-2';
        }else if(trim($data['tm'][$i]) == 'TBM 2'){
            $tm = '-1';
        }else if(trim($data['tm'][$i]) == 'TBM 3'){
            $tm = '0';
        }else{
          $tm = preg_replace("/[^0-9]/","",$data['tm'][$i]);
          
        }
        $query4 = $this->db->query("INSERT INTO sales.transaksi_sj_detail 
                                    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                                    array(
                                    $data['site'][$i],
                                    $data['no_sj'][$i],
                                    $jenis_barang,
                                    $data['lokasi_dt'][$i],
                                    $bulan,
                                    $tahun,
                                    $data['satuan'][$i],
                                    $total,
                                    $data['ket'][$i],
                                    '2',
                                    'now()',
                                    $berat,
                                    $tm,
                                    $bjr,$brondolan));

        $container = $jenis_barang;
        $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
        'insert : trans slip jalan | '.
        'data : '.$container;
        $this->master->log($string);

      }
    }

    $this->db->query("select");

        //update is sortasi untuk membedakan cpo
    if($jenis_barang !='1'){
      $this->db->query("update sales.transaksi_sj_heading set is_sortasi='3' where no_sj='".$data['no_sj']."'");
    }
    
                             //insert authorisasi
        $data['site'] = $data['site'];
        $data['modul'] = 'Slip Pengantar Barang';
        $data['no_transaksi']  =$data['no_sj'];
        $data['url_doc'] = 'sales/cetak_sj/'.$data['site'].'/'.str_replace('/','_',$data['no_sj']);
        $data['table'] = 'sales.transaksi_sj_heading';
        $data['field'] = 'no_sj';

        $tingkat=1;
        $this->db->query("delete from approval where no_transaksi='".$data['no_sj']."'");
        if(trim($data['setuju']) !=''){
          $data['no_npk']=$data['setuju'];
          $data['tingkat']=$tingkat++;
          $this->tool_model->add_approval($data);
        }
        if(trim($data['periksa']) !=''){
     
          $data['no_npk']=$data['periksa'];
          $data['tingkat']=$tingkat++;
          $this->tool_model->add_approval($data);
        }
        if(trim($data['pembuat']) !=''){
     
          $data['no_npk']=$data['pembuat'];
          $data['tingkat']=$tingkat++;
           $data['send'] = 'true';
          $this->tool_model->add_approval($data);
        }

      // update  approval
      $this->db->query("update approval set tgl_posting =now() where no_transaksi='".$data['no_do']."' ");
    
    
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function model_update_sj($param){
    //insert detail & header
    $this->db->trans_start();
    $query1 = $this->db->query("UPDATE sales.transaksi_sj_heading 
                                SET flag = '1'
                                WHERE kode_pt = ?
                                AND no_do = ?
                                AND no_sj = ?",
                                array($param['site'],
                                $param['no_do'],
                                $param['no_sj']));
    //update tgl_posting
    $this->db->query("update sales.transaksi_do_heading 
                          set tgl_posting = NULL
                          where no_do='".$param['no_do']."'");
    //delete approval
    $this->tool_model->delete_approval($param['no_sj']);
    //end delete approval

    $container = $param['no_sj'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'buka kunci : trans slip jalan | '.
    'data : '.$container;
    $this->master->log($string);
    
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function model_hapus_sj($param,$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['jenis_barang']) ; $i++){
       $query1 = $this->db->query("DELETE FROM sales.transaksi_sj_detail 
                                    WHERE kode_pt = '".$param['site']."'
                                    AND no_sj = '".$param['no_sj']."' 
                                    AND jenis_barang = '".$param['jenis_barang'][$i]."'
                                    and lokasi = '".$param['lokasi_dt'][$i]."'");
       $container = $param;
       $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
        'hapus : trans slip jalan | '.
        'data : '.$container;
        $this->master->log($string);
    }

    // foreach ($param['index'] as $i) {
    //   $barang_no = 'barang'.$i;
      
    //   if (!empty($param[$barang_no])) {
    //     $jenis_barang = $param[$barang_no][0];
    //     $query1 = $this->db->query("DELETE FROM sales.transaksi_sj_detail 
    //                                 WHERE kode_pt = '".$param['site']."'
    //                                 AND no_sj = '".$param['no_sj']."' 
    //                                 AND jenis_barang = '".$jenis_barang."'");
    //     $this->db->query("update sales.transaksi_sj_heading set tgl_posting = null where no_sj='".$param['no_sj']."' ");
    //     $container = $jenis_barang;
       

    //   }
    // }

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function model_delete_sj($param,$status){
    $this->db->trans_start();
    $query1 = $this->db->query("DELETE FROM sales.transaksi_sj_heading
                                WHERE kode_pt = ?
                                AND no_do = ?
                                AND no_sj = ?",
                                array($param['site'],
                                $param['no_do'],
                                $param['no_sj']));

    $query2 = $this->db->query("DELETE FROM sales.transaksi_sj_detail
                                WHERE kode_pt = ?
                                AND no_sj = ?",
                                array($param['site'],
                                $param['no_sj']));

    //cek masih ada sj dengan no do tsb atau tidak
      $sql = $this->db->query("select no_sj from sales.transaksi_sj_heading where no_do='".$param['no_do']."'");
      if($sql->num_rows() == 0){
           // update flag kontrak dan approval
          $this->db->query("update approval set tgl_posting = null where no_transaksi='".$param['no_do']."' ");
      }
    
    $container = $param['no_sj'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'delete : trans slip jalan | '.
    'data : '.$container;
    $this->master->log($string);
    

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function model_last_invoice($site_id){
      $this->db->trans_start();

      $query = $this->db->query("SELECT (CASE WHEN (trim(substring(no_inv from 5 for 3)) IS NULL OR trim(substring(no_inv from 5 for 3)) = ' ') 
                                THEN '0' ELSE trim(substring(no_inv from 5 for 3)) END) AS no_akhir
                                FROM sales.transaksi_invoice_heading
                                WHERE trim(substring(no_inv from 11 for 5)) = '".$site_id."'
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_inv from 20 for 4)) IS NULL OR trim(substring(no_inv from 20 for 4)) = '') 
                                  THEN '0' ELSE trim(substring(no_inv from 20 for 4)) 
                                  END) ,'0') as integer) = date_part('year', now())
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_inv from 17 for 2)) IS NULL OR trim(substring(no_inv from 17 for 2)) = '') 
                                  THEN '0' ELSE trim(substring(no_inv from 17 for 2)) 
                                  END) ,'0') as integer) = date_part('month', now())
                                AND trim(substring(no_inv from 25 for 2)) = ( SELECT no_lokasi FROM accounting.tperusahaan where kode_pt = '".$site_id."')
                                AND id_posting = '".$this->session->userdata['logged_in']['npk']."' group by no_inv order by no_akhir");
      $this->db->trans_complete();

      $json = array();
      foreach ($query->result() as $row) {
          $json[] = array("no_akhir"=>$row->no_akhir);
      }

      $invData = array('invData'=>$json);
      print json_encode($invData);
  }

  public function list_spb($site_id,$no_do,$open){
      $where ='';
      if ($no_do != ''){
        $where .="and no_do='".$no_do."'";
      }
      if ($open == 'open'){
        $where .="and tgl_posting is null and is_approved='t'";
      }
      $query = $this->db->query(" SELECT *
                                FROM sales.transaksi_sj_heading
                                WHERE kode_pt = '".$site_id."'                               
                                AND flag='2' ".$where);

      return $query->result();
  }

  public function invoicePost($data,$dataDetail){

    $this->db->trans_start();
    $sync= $data['sync'];
    if ($sync >= 0){
      $flag='1';
      $awal=$sync;
      $akhir=$sync;
    }else{
      $flag='2';
      $awal=0;
      $akhir=count($dataDetail['spb']) - 1;
    }

    $this->db->query("delete from sales.transaksi_invoice_heading where 
                      kode_pt='".$data['site']."' and no_inv='".$data['invoice_id']."'");
    $this->db->query("insert into sales.transaksi_invoice_heading 
                      (kode_pt,no_inv,tgl_inv,lokasi,keterangan,status_bayar,flag,id_posting,total,
                        insert_date,kode_npk1,uang_muka,sisa_pembayaran,status_ppn,potongan_harga,penyesuaian_harga)
                      VALUES
                      ('".$data['site']."','".$data['invoice_id']."','".$data['tanggal']."',
                        '".$data['lokasi']."','".$data['keterangan']."'
                        ,'".$data['status_bayar']."','".$flag."','".$this->session->userdata['logged_in']['npk']."',
                        ".$data['total'].",now(),'".$data['kode_npk1']."','".$this->tool_model->getAmount($data['uang_muka'])."','".$this->tool_model->getAmount($data['sisa_pembayaran'])."',
                        '".$data['status_ppn']."','".$this->tool_model->getAmount($data['pot'])."','".$this->tool_model->getAmount($data['peny'])."')");


    for ($i = $awal ; $i <= $akhir ; $i++  ){
      if ($dataDetail['spb'][$i] !== ''){
        $brutto = $this->tool_model->getAmount($dataDetail['brutto'][$i]);
        $tarra = $this->tool_model->getAmount($dataDetail['tarra'][$i]);
        $potongan = $this->tool_model->getAmount($dataDetail['potongan'][$i]);
        $bersih = $this->tool_model->getAmount($dataDetail['bersih'][$i]);
        $harga = $this->tool_model->getAmount($dataDetail['harga'][$i]);
        $jumlah = $this->tool_model->getAmount($dataDetail['jumlah'][$i]);   
        $this->db->query("delete from sales.transaksi_invoice_detail
                    where kode_pt='".$data['site']."' and
                    no_sj='".$dataDetail['lastSpb'][$i]."'
                    and no_inv = '".$data['invoice_id']."'");
        $this->db->query("insert into sales.transaksi_invoice_detail 
                        (kode_pt,no_inv,no_sj,bruto,tarra,potongan,bersih,harga,total_harga,flag,insert_date)
                        values 
                        ('".$data['site']."','".$data['invoice_id']."','".$dataDetail['spb'][$i]."',
                          ".$brutto.",".$tarra."
                          ,".$potongan."
                          ,".$bersih.",".$harga."
                          ,".$jumlah.",'2',now())");
        //updata tgl posting SPB
        /*$this->db->query("UPDATE sales.transaksi_sj_heading 
                        SET TGL_POSTING = '".$data['tanggal']."'
                        WHERE no_sj='".$dataDetail['spb'][$i]."'");*/

        //updata tgl posting Sortasi
        $this->db->query("UPDATE sales.transaksi_sortasi_buah
                        SET TGL_POSTING = '".$data['tanggal']."'
                        WHERE no_sj='".$dataDetail['spb'][$i]."'");

        //update tgl posting DO
        $query=$this->db->query("select no_do from sales.transaksi_sj_heading 
                                 where no_sj='".$dataDetail['spb'][$i]."'");
        $row = $query->result();
        $no_do = $row[0]->no_do;
        $this->db->query("update sales.transaksi_do_heading 
                          set tgl_posting_inv = '".$data['tanggal']."'
                          where no_do='".$no_do."'");

        //Update tanggal posting SO
        /*$query=$this->db->query("select no_so from sales.transaksi_do_heading 
                                 where no_do='".$no_do."'");
        $row = $query->result();
        $no_so = $row[0]->no_so;
        $this->db->query("update sales.transaksi_so_heading 
                          set tgl_posting = '".$data['tanggal']."'
                          where no_so='".$no_so."'");*/
            //update tgl posting spb dan approval 
       $this->db->query("update approval set tgl_posting =now() where no_transaksi='".$dataDetail['spb'][$i]."' ");

      }
    } 
        
    //insert authorisasi
        $data['site'] = $data['site'];
        $data['modul'] = 'Invoice Penjualan Buah';
        $data['no_transaksi']  =$data['invoice_id'];
        $data['url_doc'] = 'sales/cetak_invoice/'.str_replace('/','_',$data['invoice_id']);
        $data['table'] = 'sales.transaksi_invoice_heading';
        $data['field'] = 'no_inv';

        $tingkat=1;
        if(trim($data['kode_npk1']) !=''){
          $data['no_npk']=$data['kode_npk1'];
          $data['tingkat']=$tingkat++;
           $data['send'] = 'true';
          $this->tool_model->add_approval($data);
        }

  
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('Tambah SPB');
      return true;
    }

  }

  public function update_inv_flag($no_inv){
    $this->db->trans_start();
    $this->db->query("update sales.transaksi_invoice_heading set flag='1' where no_inv='".$no_inv."' ");
    $this->db->query("update sales.transaksi_invoice_detail set flag='1' where no_inv='".$no_inv."' ");
      //delete approval
    $this->tool_model->delete_approval($no_inv);
    //end delete approval
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('batal Simpan SPB');
      return true;
    }
  }

  public function delete_detail_inv($no_sj,$no_inv =''){
    $this->db->trans_start();
    $this->db->query("delete from sales.transaksi_invoice_detail where no_sj='".$no_sj."' and no_inv='".$no_inv."'");
    $this->db->query("update sales.transaksi_sj_heading set tgl_posting= null where no_sj='".$no_sj."'");
    $this->db->query("update sales.transaksi_sortasi_buah set tgl_posting= null where no_sj='".$no_sj."'");

    $query1=$this->db->query("select no_do from sales.transaksi_sj_heading 
                             where no_sj='".$no_sj."'");
    $row2 = $query1->result();
    if ($query1->num_rows > 0){
      $no_do = $row2[0]->no_do;
      $this->db->query("update sales.transaksi_do_heading 
                        set tgl_posting_inv = null
                        where no_do='".$no_do."'");

      //Update tanggal posting SO
      $query2=$this->db->query("select no_so from sales.transaksi_do_heading 
                               where no_do='".$no_do."'");
      $row3 = $query2->result();
      $no_so = $row3[0]->no_so;
      $this->db->query("update sales.transaksi_so_heading 
                        set tgl_posting = null
                        where no_so='".$no_so."'");
      if ($no_inv !=''){
        $this->db->query("update sales.transaksi_invoice_heading set total=0 where no_inv='".$no_inv."'");
      }
    }
   
    $this->db->query("update approval set tgl_posting = null where no_transaksi='".$no_sj."' ");
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {

      return false;
    }else{
      return true;
       $this->master->log('delete detail SPB');
      
    }
  }

  public function get_list_inv_detail($data){
    $where ='';

    if (isset($data['no_inv']) && $data['no_inv'] != ""){
        if (strlen($where) > 0){
          $where .=" and ";
        }else{
          $where .=" where " ; 
        }
        $where .= " upper(a.no_inv) = '".$data['no_inv'] ."' ";                   
    }
    if (isset($data['kode_pt']) && $data['kode_pt'] != ""){
        if (strlen($where) > 0){
          $where .=" and ";
        }else{
          $where .=" where " ;
        }
        $where .= " upper(a.kode_pt) = '".$data['kode_pt'] ."' ";   
       
    }

    $query = $this->db->query("select a.flag as flagdetail,a.kode_pt,
                              a.no_sj,a.bruto,a.tarra,a.potongan,a.bersih,a.harga,a.total_harga from sales.transaksi_invoice_detail a ".$where);
    return $query->result();
  }

  public function listInvoice($data,$limit ='', $offset ='',$filter = 'and') {

        $where = "";
        $limitOffset = "";

        if(isset($data['search']) && $data['search'] != ''){
            $where .= " and (upper(b.nama_pt) like '%".strtoupper($data['search']) ."%'";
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

        if(!isset($data['type'])){
          if($this->session->userdata('is_admin') =='t'){
            $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
            $where .= " and a.kode_pt in (".$arrayTxt.")";
          }else{
            $where .=" and a.id_posting = '".$this->session->userdata['logged_in']['npk']."'";
          }
        }
         
        $query = $this->db->query("select b.nama_pt,a.no_inv,a.kode_pt as site,a.uang_muka,a.sisa_pembayaran,
                a.lokasi,to_char(a.tgl_inv,'DD/MM/YYYY') as tgl_inv,a.keterangan,a.status_bayar ,a.total,a.flag as flagheading,c.nama_dept,mb.nama as nama_npk1,a.kode_npk1 ,a.dept,a.status_ppn,a.potongan_harga,a.penyesuaian_harga
                from sales.transaksi_invoice_heading a
                join accounting.tperusahaan b on a.kode_pt=b.kode_pt
                left join accounting.master_department c on a.dept=c.dept
                left join payroll.master_biodata mb on a.kode_npk1=mb.no_npk
                where 1=1 
                ".$where."  ORDER BY a.insert_date desc ".$limitOffset);

        if ($query->num_rows() > 0) {
          return $query->result() ;
        }
        else{ 
          return false;
        }
    }   
    public function invoiceDelete($data){
      $no_inv = $data['no_inv'];
      $this->db->trans_start();
      $this->db->query("delete from sales.transaksi_invoice_heading where no_inv='".$no_inv."'");
      $this->db->query("delete from sales.transaksi_invoice_detail where no_inv='".$no_inv."'");

      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
         $this->master->log('delete Invoice heading');
        return true;
      }
    }

    public function ListSortasi($data,$limit ='', $offset ='',$filter = 'and') {

        $where = "";
        $limitOffset = "";

        if(isset($data['search']) && $data['search'] != ''){
            $where .= " and (upper(b.nama_pt) like '%".strtoupper($data['search']) ."%'";
            $where .= " or upper(a.no_sj) like'%".strtoupper($data['search']) ."%'";
            $where .= " or upper(a.no_ttd) like'%".strtoupper($data['search']) ."%'";
            $where .= " or upper(a.no_transaksi) like'%".strtoupper($data['search']) ."%')";  
        }

        if (isset($data['nama_pt']) &&  $data['nama_pt'] != ""){
            $where .= " and upper(b.nama_pt) = '".$data['nama_pt'] ."' ";
        }

        if (isset($data['no_transaksi']) && $data['no_transaksi'] != ""){
            $where .= " and upper(a.no_transaksi) = '".$data['no_transaksi'] ."' ";        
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

         if($this->session->userdata('is_admin') =='t'){
          $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
          $where .= " and a.kode_pt in (".$arrayTxt.")";
        }else{
          $where .=" and a.id_posting = '".$this->session->userdata['logged_in']['npk']."'";
        }
        $query = $this->db->query("select b.nama_pt,a.no_sj,a.no_ttd,a.no_transaksi,a.kode_pt as site,
                to_char(a.tgl_transaksi,'DD/MM/YYYY') as tgl_transaksi,a.total_harga,a.flag 
                from sales.transaksi_sortasi_buah a
                join accounting.tperusahaan b on a.kode_pt=b.kode_pt
                
                where 1=1 
                ".$where."  ORDER BY a.insert_date desc ".$limitOffset);

        if ($query->num_rows() > 0) {
          return $query->result() ;
        }
        else{ 
          return false;
        }
    }  

     public function model_last_sortasi($site_id){
      $this->db->trans_start();
      $query = $this->db->query("SELECT id FROM users where npk = '".$this->session->userdata['logged_in']['npk']."' LIMIT 1");
      $rs = $query->result();
      $user_id = $rs[0]->id;

      //AND flag = '2'
      $query = $this->db->query("SELECT (CASE WHEN (trim(substring(no_transaksi from 4 for 3)) IS NULL OR trim(substring(no_transaksi from 4 for 3)) = ' ') 
                                THEN '0' ELSE trim(substring(no_transaksi from 4 for 3)) END) AS no_akhir
                                FROM sales.transaksi_sortasi_buah
                                WHERE trim(substring(no_transaksi from 10 for 5)) = '".$site_id."'
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_transaksi from 19 for 4)) IS NULL OR trim(substring(no_transaksi from 19 for 4)) = '') 
                                  THEN '0' ELSE trim(substring(no_transaksi from 19 for 4)) 
                                  END) ,'0') as integer) = date_part('year', now())
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_transaksi from 16 for 2)) IS NULL OR trim(substring(no_transaksi from 16 for 2)) = '') 
                                  THEN '0' ELSE trim(substring(no_transaksi from 16 for 2)) 
                                  END) ,'0') as integer) = date_part('month', now())
                                
                                AND trim(substring(no_transaksi from 24 for 2)) = ( SELECT no_lokasi FROM accounting.tperusahaan where kode_pt = '".$site_id."')
                                AND id_posting = '".$this->session->userdata['logged_in']['npk']."' order by no_transaksi desc limit 1");
      $this->db->trans_complete();

      $json = array();
      foreach ($query->result() as $row) {
          $json[] = array("no_akhir"=>$row->no_akhir);
      }

      $sjData = array('sjData'=>$json);
      print json_encode($sjData);
  }

   public function listSpb($data){
      $where ='';

      if ($data['open'] != ''){
        $where .="and a.tgl_posting is null ";
      }

       if (isset($data['is_approved']) && $data['is_approved'] != ''){
        $where .="and a.is_approved='t' ";
      }

       if ($data['is_sortasi'] !=''){
        $where .="and (a.is_sortasi is null or a.is_sortasi ='1' or a.is_sortasi ='3')";
      }

      $query = $this->db->query("SELECT a.no_sj,b.jenis_barang,sum(b.berat) as berat
                                FROM sales.transaksi_sj_heading a
                                INNER JOIN sales.transaksi_sj_detail b ON a.no_sj=b.no_sj
                                WHERE a.kode_pt = '".$data['site_id']."'                               
                                AND a.flag='2' ".$where."  group by a.no_sj,b.jenis_barang");

      return $query->result();
  }


  public function model_proses_sortasi($data){
    $this->db->trans_start();

    $query1 = $this->db->query("DELETE FROM sales.transaksi_sortasi_buah
                                WHERE kode_pt = '".$data['site']."' 
                                and no_transaksi = '".$data['no_transaksi']."'");

    $query3 = $this->db->query("INSERT INTO sales.transaksi_sortasi_buah (kode_pt, lokasi,no_transaksi,no_sj ,no_ttd,tgl_transaksi ,bruto,tarra,potongan ,bersih,harga,total_harga ,flag ,
                                                                          id_posting,tgl_ttd,jenis_barang,ket_penerima,berat_buyer,berat_dipilih) 
                                VALUES ('".$data['site']."','".$data['lokasi']."','".$data['no_transaksi']."','".$data['no_sj']."','".$data['no_ttd']."','".$data['tgl_transaksi']."','".$data['bruto']."','".$data['tarra']."',
                                        '".$data['potongan']."','".$data['bersih']."','".$data['harga']."','".$data['total_harga']."','2','".$this->session->userdata['logged_in']['npk']."',
                                        '".$data['tgl_ttd']."','".$data['jenis']."','".$data['keterangan']."','".$data['bersih_buyer']."','".$data['choose']."')");

    $container = $data['no_transaksi'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'insert : trans sortasi  buah| '.
    'data : '.$container;
    $this->master->log($string);

    //updata tgl posting SPB
    $this->db->query("UPDATE sales.transaksi_sj_heading 
                    SET TGL_POSTING = '".date('d/m/Y')."'
                    WHERE no_sj='".$data['no_sj']."'");
   
    $this->db->query("update sales.transaksi_sj_heading set is_sortasi ='2' where no_sj='".$data['no_sj']."' ");
    
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

    public function model_update_sortasi($param){
    //insert detail & header
    $this->db->trans_start();
    $query1 = $this->db->query("UPDATE sales.transaksi_sortasi_buah
                                SET flag = '1'
                                WHERE kode_pt = ?
                                AND no_transaksi = ?",
                                array($param['site'],
                                $param['no_transaksi']));

    //updata tgl posting SPB
    $this->db->query("UPDATE sales.transaksi_sj_heading 
                        SET TGL_POSTING = NULL
                        WHERE no_sj='".$param['no_sj']."'");

    $container = $param['no_transaksi'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'buka kunci : trans sortasi  buah| '.
    'data : '.$container;
    $this->master->log($string);
    
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

    public function model_delete_sortasi($param,$status){
    $this->db->trans_start();
    $query1 = $this->db->query("DELETE FROM sales.transaksi_sortasi_buah
                                WHERE kode_pt = ?
                                AND no_transaksi = ?
                                ",
                                array($param['site'],
                                $param['no_transaksi']));

     $this->db->query("update sales.transaksi_sj_heading set is_sortasi ='1' where no_sj='".$param['no_sj']."' ");

    $container = $param['no_transaksi'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'delete : trans sortasi buah | '.
    'data : '.$container;
    $this->master->log($string);
    

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function model_trans_sortasi_heading($site_id,$no_transaksi){
    $no_transaksi = str_replace('_','/',$no_transaksi);
    $query = $this->db->query("SELECT * FROM sales.transaksi_sortasi_buah 
                              WHERE kode_pt = '".$site_id."'
                              AND no_transaksi = '".$no_transaksi."'");

    return $query->result() ;
  }

  public function list_spb_for_inv($site_id,$no_do,$open){
      $where ='';
      $where2='';
      if ($no_do != ''){
        $where .="and b.no_do='".$no_do."'";
        $where2 .="and a.no_do='".$no_do."'";

      }
      if ($open == 'open'){
        $where2 .="and b.tgl_posting is null and a.is_sortasi='2'";
        //$where2 .="and a.tgl_posting is null and is_sortasi='2'";
      }
      $inti = (int)$site_id-1;
      $plasma = (int)$site_id+1;
      $query = $this->db->query(" 
                               
                                SELECT a.no_sj,
                                    (case when (a.bruto = 0) then 
                                      b.bruto
                                    else
                                      a.bruto
                                    end) as bruto,

                                    (case when (a.tarra = 0) then       
                                      b.tarra
                                    else
                                      a.tarra
                                    end) as tarra,

                                    (case when (a.potongan = 0) then      
                                      b.potongan
                                    else
                                      a.potongan
                                    end) as potongan,

                                    (case when (a.harga = 0) then       
                                      b.harga
                                    else
                                      a.harga
                                    end) as harga,
                                    
                                    (case when b.jenis_barang='1' then
                                     (case when (a.total_harga = 0) then       
                                        (SUBSTRING((b.total_harga)::text FROM 1 for LENGTH((b.total_harga)::text)-3)||'000')::integer
                                      else
                                        (SUBSTRING((a.total_harga)::text FROM 1 for LENGTH((a.total_harga)::text)-3)||'000')::integer
                                      end) 
                                    else 
                                      b.total_harga 
                                    end) as total_harga,
                                     

                                    (case when berat_dipilih='1' then 
                                     (case when (a.bersih = 0) then      
                                        b.bersih
                                      else
                                        a.bersih
                                      end)
                                    else b.berat_buyer end) 
                                    as bersih
                                                 
                                FROM sales.transaksi_sj_heading a
                                left join sales.transaksi_sortasi_buah b on a.no_sj=b.no_sj
                                WHERE (a.kode_pt = '".$site_id."' or a.kode_pt = '".$inti."' or a.kode_pt = '".$plasma."')                       
                                AND a.flag='2' ".$where2);

      return $query->result();
  }



  public function model_master_suplier($data){
      $query = $this->db->query("SELECT * FROM sales.master_suplier 
                                WHERE kode_pt = '".$data['site_id']."' 
                                AND status = '1' 
                                ORDER BY kode_suplier");

      $json = array();
      foreach ($query->result() as $row) {
          $json[] = array("kode_suplier"=>$row->kode_suplier,
                  "nama_suplier"=>$row->nama_suplier,
                  "telpon"=>$row->telpon,
                  "alamat_1"=>$row->alamat_1,
                  "alamat_2"=>$row->alamat_2,
                  "status_npwp"=>$row->status_npwp,
                  "nomor_npwp"=>$row->nomor_npwp,
                  "kode_perkiraan"=>$row->kode_perkiraan,
                  "flag"=>$row->flag,
                  "up"=>$row->up,
                  "alm_byr1"=>$row->alm_byr1,
                  "alm_byr2"=>$row->alm_byr2,
                  "alm_byr3"=>$row->alm_byr3,
                  "no_rek"=>$row->no_rek,
                  "nama_rek"=>$row->nama_rek);
      }

      $data = array('data'=>$json);
      print json_encode($data);
  }



  // pragma mark transportir

  // pragma mark trans buyer
  public function model_master_transportir($data){
    $query = $this->db->query("SELECT * FROM sales.master_transportir
                              WHERE kode_pt = ? 
                              ORDER BY kode_transportir",
                              array($data['site_id']));
    return $query->result() ;
  }

  public function model_proses_transportir($param){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode']) ; $i++){

        $query1 = $this->db->query("DELETE FROM sales.master_transportir 
                                  WHERE kode_pt = ?
                                  AND kode_transportir = ?",
                                  array($param['kode_pt'],$param['last_data'][$i]));

        $query2 = $this->db->query("INSERT INTO sales.master_transportir 
                                      VALUES (?,?,?,?,?,?,?,'2',?)",
                                      array($param['kode_pt'],
                                      $param['kode'][$i],
                                      $param['name'][$i],
                                      $param['telpon'][$i],
                                      $param['alamat'][$i],
                                      $param['tujuan'][$i],
                                      $this->tool_model->getAmount($param['harga'][$i]),
                                      $this->session->userdata['logged_in']['npk']));

      $container = $param['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : setup master transportir | '.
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

  public function model_update_transportir($param){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode']) ; $i++){
      $query1 = $this->db->query("UPDATE sales.master_transportir 
                                SET flag = '1'
                                WHERE kode_pt = ?
                                AND kode_transportir = ?",
                                array($param['kode_pt'],
                                $param['kode'][$i]));

      $container = $param['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'batal-simpan : setup master transportir | '.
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

  public function model_hapus_transportir($param){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode']) ; $i++){
      $query1 = $this->db->query("DELETE FROM sales.master_transportir 
                                    WHERE kode_pt = ?
                                    AND kode_transportir = ?",
                                    array(
                                    $param['kode_pt'],
                                    $param['kode'][$i]));
      $container = $param['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'delete : setup master transportir | '.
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

  public function model_master_produk(){
      $query = $this->db->query("SELECT * FROM sales.master_produk ORDER BY kode_produk");
      return $query->result() ;
  }

  public function model_proses_produk($param){
      $this->db->trans_start();

      for($i = 0; $i<count($param['kode']) ; $i++){

          $query1 = $this->db->query("DELETE FROM sales.master_produk 
                                    WHERE kode_produk = ?",
                                    array($param['last_data'][$i]));

          $query2 = $this->db->query("INSERT INTO sales.master_produk 
                                        VALUES (?,?,?,?,?,?)",
                                        array($param['kode'][$i],
                                              $param['nama'][$i],
                                              $param['inisial'][$i],
                                              $this->session->userdata['logged_in']['npk'],
                                              date('d/m/Y'),
                                              '2'));
          $container = $param['kode'][$i];
          $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
          'insert : setup master produk | '.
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

  public function model_update_produk($param){
      $this->db->trans_start();

      for($i = 0; $i<count($param['kode']) ; $i++){
        $query1 = $this->db->query("UPDATE sales.master_produk 
                                  SET flag = '1'
                                  WHERE kode_produk = ?",
                                  array($param['kode'][$i]));

        $container = $param['kode'][$i];
        $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
        'batal-simpan : setup master produk | '.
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

  public function model_hapus_produk($param){
      $this->db->trans_start();

      for($i = 0; $i<count($param['kode']) ; $i++){
        $query1 = $this->db->query("DELETE FROM sales.master_produk 
                                      WHERE kode_produk = ?",
                                      array($param['kode'][$i]));
        $container = $param['kode'][$i];
        $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
        'delete : setup master transportir | '.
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

  public function listInvoice_dp($data,$limit ='', $offset ='',$filter = 'and') {

        $where = "";
        $limitOffset = "";

        if(isset($data['search']) && $data['search'] != ''){
            $where .= " and (upper(b.nama_pt) like '%".strtoupper($data['search']) ."%'";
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
        $query = $this->db->query("select a.*,b.nama_pt,to_char(a.tgl_inv,'DD/MM/YYYY') as tgl_inv,mb.nama as nama_npk1
                                    from sales.transaksi_invoice_dp_heading a
                                    join accounting.tperusahaan b on a.kode_pt=b.kode_pt
                                    left join payroll.master_biodata mb on a.kode_npk1=mb.no_npk
                                    where 1=1 
                                    ".$where."  ORDER BY a.insert_date desc ".$limitOffset);

        if ($query->num_rows() > 0) {
          return $query->result() ;
        }
        else{ 
          return false;
        }
    }

    public function list_so_dp($data){
        $query = $this->db->query("SELECT a.no_so, CASE 
                                                        WHEN (a.user = '1') THEN ms1.nama_suplier
                                                        WHEN (a.user = '2') THEN ms2.nama_suplier
                                                        ELSE ms2.nama_suplier
                                                   END AS nama_suplier,
                                                   CASE 
                                                        WHEN (a.user = '1') THEN a.uang_muka1
                                                        WHEN (a.user = '2') THEN a.uang_muka2
                                                        ELSE a.uang_muka3
                                                   END AS uang_muka,
                                                   CASE 
                                                        WHEN (a.user = '1') THEN a.sisa_bayar1
                                                        WHEN (a.user = '2') THEN a.sisa_bayar2
                                                        ELSE a.sisa_bayar3
                                                   END AS sisa_bayar,a.status_ppn,a.cara_bayar
                                    FROM sales.transaksi_so_heading a
                                    LEFT JOIN sales.master_suplier ms1 on a.kode_pt = ms1.kode_pt AND a.buyer_1 = ms1.kode_suplier AND ms1.status = '1'
                                    LEFT JOIN sales.master_suplier ms2 on a.kode_pt = ms2.kode_pt AND a.buyer_2 = ms2.kode_suplier AND ms2.status = '1'
                                    LEFT JOIN sales.master_suplier ms3 on a.kode_pt = ms3.kode_pt AND a.buyer_3 = ms3.kode_suplier AND ms3.status = '1'
                                    WHERE a.kode_pt = '".$data['site']."'
                                    AND a.flag='2' and a.status='1'
                                    AND a.tgl_posting_dp IS NULL 
                                    AND a.is_approved='t'");

        return $query->result() ;
    }

    public function model_last_invoice_dp($site_id,$tgl){
      $this->db->trans_start();

      $query = $this->db->query("SELECT (CASE WHEN (trim(substring(no_inv from 5 for 3)) IS NULL OR trim(substring(no_inv from 5 for 3)) = ' ') 
                                THEN '0' ELSE trim(substring(no_inv from 5 for 3)) END) AS no_akhir
                                FROM sales.transaksi_invoice_dp_heading
                                WHERE trim(substring(no_inv from 11 for 5)) = '".$site_id."'
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_inv from 20 for 4)) IS NULL OR trim(substring(no_inv from 20 for 4)) = '') 
                                  THEN '0' ELSE trim(substring(no_inv from 20 for 4)) 
                                  END) ,'0') as integer) = date_part('year', date('".$tgl."'))
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_inv from 17 for 2)) IS NULL OR trim(substring(no_inv from 17 for 2)) = '') 
                                  THEN '0' ELSE trim(substring(no_inv from 17 for 2)) 
                                  END) ,'0') as integer) = date_part('month', date('".$tgl."'))
                                AND trim(substring(no_inv from 25 for 2)) = ( SELECT no_lokasi FROM accounting.tperusahaan where kode_pt = '".$site_id."')
                                AND id_posting = '".$this->session->userdata['logged_in']['npk']."' group by no_inv order by no_akhir");
      $this->db->trans_complete();

      $json = array();
      foreach ($query->result() as $row) {
          $json[] = array("no_akhir"=>$row->no_akhir);
      }

      $invData = array('invData'=>$json);
      print json_encode($invData);
  }

  public function model_proses_inv_dp($data){
    $this->db->trans_start();
    $this->db->query("delete from sales.transaksi_invoice_dp_heading where 
                      kode_pt='".$data['site']."' and no_inv='".$data['no_inv']."'");
    $this->db->query("insert into sales.transaksi_invoice_dp_heading 
                      (kode_pt,
                       no_so,
                       no_inv,
                       tgl_inv,
                       lokasi,
                       keterangan,
                       uang_muka,
                       ppn,
                       total_bayar,
                       flag,
                       status_bayar,
                       id_posting,
                       is_approved,
                       insert_date,
                       no_jurnal,
                       status_ppn,
                       kode_npk1)
                      VALUES
                      ('".$data['site']."',
                       '".$data['no_so']."',
                       '".$data['no_inv']."',
                       '".$data['tanggal']."',
                       '".$data['lokasi']."',
                       '".$data['keterangan']."',
                       ".$this->tool_model->getAmount($data['uang_muka']).",
                       ".$this->tool_model->getAmount($data['ppn']).",
                       ".$this->tool_model->getAmount($data['total_bayar']).",
                       '2',
                       '".$data['status_bayar']."',
                       '".$this->session->userdata['logged_in']['npk']."',
                       'f',
                       'now()',
                       null,
                       '".$data['status_ppn']."',
                       '".$data['kode_npk1']."')");

    //updata tgl posting dp SO
    $this->db->query("UPDATE sales.transaksi_so_heading SET tgl_posting_dp = now() WHERE no_so='".$data['no_so']."'");

    $data_so_bayar_dimuka = $this->db->get_where('sales.transaksi_so_heading',array('no_so' => $data['no_so'], 'cara_bayar' => '2'));

    if($data_so_bayar_dimuka->num_rows() > 0) {
        //get_no_do
        $data_do = $this->db->get_where('sales.transaksi_do_heading',array('no_so' => $data_so_bayar_dimuka->row()->no_so));

        if($data_do->num_rows() > 0) {
            $this->db->query("UPDATE sales.transaksi_do_heading SET tgl_posting_inv = now() WHERE no_do='".$data_do->row()->no_do."'");
        }
    }
        
    //insert authorisasi
    $data['site'] = $data['site'];
    $data['modul'] = 'Invoice Uang Muka';
    $data['no_transaksi']  =$data['no_inv'];
    $data['url_doc'] = 'sales/cetak_invoice_dp/'.$data['site'].'/'.str_replace('/','_',$data['no_inv']);
    $data['table'] = 'sales.transaksi_invoice_dp_heading';
    $data['field'] = 'no_inv';

    $tingkat=1;
    if(trim($data['kode_npk1']) !=''){
      $data['no_npk']=$data['kode_npk1'];
      $data['tingkat']=$tingkat++;
       $data['send'] = 'true';
      $this->tool_model->add_approval($data);
    }
  
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('Tambah Invoice Uang Muka');
      return true;
    }

  }

  public function model_update_inv_dp($param){
    //insert detail & header
    $this->db->trans_start();
    $query1 = $this->db->query("UPDATE sales.transaksi_invoice_dp_heading 
                                SET flag = '1'
                                WHERE kode_pt = ?
                                AND no_so = ?",
                                array($param['site'],
                                $param['no_inv']));

    $query2 = $this->db->query("UPDATE sales.transaksi_so_heading
                              SET tgl_posting_dp = null
                              WHERE kode_pt = '".$param['site']."'
                              AND no_so = '".$param['no_so']."'");
    
     //delete approval
    $this->tool_model->delete_approval($param['no_inv']);
    //end delete approval

    $container = $param['no_so'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'buka kunci : trans sales order | '.
    'data : '.$container;
    $this->master->log($string);
    
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function model_inv_dp_heading($site_id,$no_inv){
    $query = $this->db->query("SELECT 
                              a.*,
                              mb1.nama as nama_npk1
                              FROM sales.transaksi_invoice_dp_heading a
                              LEFT JOIN payroll.master_biodata mb1 on a.kode_npk1 = mb1.no_npk
                              WHERE 1=1 AND a.kode_pt = '".$site_id."' AND a.no_inv = '".$no_inv."'");

    return $query->result() ;

  }

  public function model_delete_inv_dp($param){
    $this->db->trans_start();
    $query = $this->db->query("DELETE FROM sales.transaksi_invoice_dp_heading
                                WHERE kode_pt = ?
                                AND no_inv = ?",
                                array($param['site'],
                                $param['no_inv']));
    
    $container = $param['no_inv'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'delete : invoice uang muka | '.
    'data : '.$container;
    $this->master->log($string);
    

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function list_inv_dp_for_pp($data){
      $where="";

      if (isset($data['kode_pt']) &&  $data['kode_pt'] != ""){
        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }      

      $query = $this->db->query("select a.no_inv,a.total_bayar,a.keterangan from sales.transaksi_invoice_dp_heading a 
                                 where a.is_approved='t'  and a.tgl_posting is null".$where);
      return $query->result();
  }

  public function get_inv_dp_detail_pp($data){
     $query = $this->db->query("select d.jenis_barang from sales.transaksi_invoice_detail a 
                    left join sales.transaksi_sj_heading b on a.no_sj=b.no_sj 
                    left join sales.transaksi_do_heading c on c.no_do=b.no_do
                    left join sales.transaksi_do_detail d on d.no_do=c.no_do
                    where a.no_inv='".$data['no_inv']."'
                    group by d.jenis_barang ");
      $xs = $query->result();
      if ($query->num_rows() > 0 ){
        $jenis_barang = $xs[0]->jenis_barang;
      }else{
         $jenis_barang ='';
      }

    $sql = "SELECT '-' as lokasi, '-' as tm,b.kode_perkiraan , b.sts as status_perkiraan,c.nama_perkiraan,b.kode_activity ,
                               a.uang_muka as jumlah, '-' as  bulan_tanam, '-' as tahun_tanam,'' as periode_panen,a.status_ppn
                               FROM sales.transaksi_invoice_dp_heading a
                               left join accounting.setup_otomatis_jurnal b on a.kode_pt=b.kode_pt and b.kode_transaksi='023' and b.kel='".$jenis_barang."'
                               left join accounting.setup_kode_perkiraan c on b.kode_pt=c.kode_pt and b.kode_perkiraan=c.kode_perkiraan
                               WHERE a.no_inv='".$data['no_inv']."'";

    $query = $this->db->query("select * from sales.transaksi_invoice_dp_heading where no_inv='".$data['no_inv']."' and status_ppn = '1' ");
    if($query->num_rows() > 0){
      $sql .="union
             SELECT '-' as lokasi, '-' as tm,b.kode_perkiraan , b.sts as status_perkiraan,c.nama_perkiraan,b.kode_activity ,
             a.ppn as jumlah, '-' as  bulan_tanam, '-' as tahun_tanam,'' as periode_panen,a.status_ppn
             FROM sales.transaksi_invoice_dp_heading a
             left join accounting.setup_otomatis_jurnal b on a.kode_pt=b.kode_pt and b.kode_transaksi='023' and b.kel='99'
             left join accounting.setup_kode_perkiraan c on b.kode_pt=c.kode_pt and b.kode_perkiraan=c.kode_perkiraan
             WHERE a.no_inv='".$data['no_inv']."'";
    }

    $qry = $this->db->query($sql);
    return $qry->result();
  }

  public function get_inv_detail_pp($data){
    $query = $this->db->query("select d.jenis_barang from sales.transaksi_invoice_detail a 
                    left join sales.transaksi_sj_heading b on a.no_sj=b.no_sj 
                    left join sales.transaksi_do_heading c on c.no_do=b.no_do
                    left join sales.transaksi_do_detail d on d.no_do=c.no_do
                    where a.no_inv='".$data['no_inv']."'
                    group by d.jenis_barang ");
      $xs = $query->result();
      if ($query->num_rows() > 0 ){
        $jenis_barang = $xs[0]->jenis_barang;
      }else{
         $jenis_barang ='';
      }

    $sql = "SELECT '-' as lokasi, '-' as tm,b.kode_perkiraan , b.sts as status_perkiraan,c.nama_perkiraan,b.kode_activity ,
                               a.sisa_pembayaran as jumlah, '-' as  bulan_tanam, '-' as tahun_tanam,'' as periode_panen,a.status_ppn
                               FROM sales.transaksi_invoice_heading a
                               left join accounting.setup_otomatis_jurnal b on a.kode_pt=b.kode_pt and b.kode_transaksi='023' and b.kel='".$jenis_barang."'
                               left join accounting.setup_kode_perkiraan c on b.kode_pt=c.kode_pt and b.kode_perkiraan=c.kode_perkiraan
                               WHERE a.no_inv='".$data['no_inv']."'";

    $query = $this->db->query("select * from sales.transaksi_invoice_dp_heading where no_inv='".$data['no_inv']."' and status_ppn = '1' ");
    if($query->num_rows() > 0){
      $sql .="union
             SELECT '-' as lokasi, '-' as tm,b.kode_perkiraan , b.sts as status_perkiraan,c.nama_perkiraan,b.kode_activity ,
             (a.sisa_pembayaran * 0,1) as jumlah, '-' as  bulan_tanam, '-' as tahun_tanam,'' as periode_panen,a.status_ppn
             FROM sales.transaksi_invoice_heading a
             left join accounting.setup_otomatis_jurnal b on a.kode_pt=b.kode_pt and b.kode_transaksi='023' and b.kel='99'
             left join accounting.setup_kode_perkiraan c on b.kode_pt=c.kode_pt and b.kode_perkiraan=c.kode_perkiraan
             WHERE a.no_inv='".$data['no_inv']."'";
    }

    $qry = $this->db->query($sql);
    return $qry->result();
  }

  public function listPembayaran_transportir($data,$limit ='', $offset ='',$filter = 'and') {

        $where = "";
        $limitOffset = "";

        if(isset($data['search']) && $data['search'] != ''){
            $where .= " and (upper(b.nama_pt) like '%".strtoupper($data['search']) ."%'";
            $where .= " or (upper(a.kode_pt) like '%".strtoupper($data['search']) ."%'";
            $where .= " or (upper(a.keterangan) like '%".strtoupper($data['search']) ."%'";  
            $where .= " or upper(a.no_transaksi) like'%".strtoupper($data['search']) ."%')";  
        }

        if (isset($data['nama_pt']) &&  $data['nama_pt'] != ""){
            $where .= " and upper(b.nama_pt) = '".$data['nama_pt'] ."' ";
        }

        if (isset($data['no_transaksi']) && $data['no_transaksi'] != ""){
            $where .= " and upper(a.no_transaksi) = '".$data['no_transaksi'] ."' ";        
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
        $query = $this->db->query("select a.*,b.nama_pt,to_char(a.tgl_trans,'DD/MM/YYYY') as tgl_trans,mb.nama as nama_npk1
                                    from sales.transaksi_byr_transportir_heading a
                                    join accounting.tperusahaan b on a.kode_pt=b.kode_pt
                                    left join payroll.master_biodata mb on a.kode_npk1=mb.no_npk
                                    where 1=1 
                                    ".$where."  ORDER BY a.insert_date desc ".$limitOffset);

        if ($query->num_rows() > 0) {
          return $query->result() ;
        }
        else{ 
          return false;
        }
    }

    public function model_last_pemb_transp($site_id,$tgl){
      $this->db->trans_start();

      $query = $this->db->query("SELECT (CASE WHEN (trim(substring(no_transaksi from 5 for 3)) IS NULL OR trim(substring(no_transaksi from 5 for 3)) = ' ') 
                                THEN '0' ELSE trim(substring(no_transaksi from 5 for 3)) END) AS no_akhir
                                FROM sales.transaksi_byr_transportir_heading
                                WHERE trim(substring(no_transaksi from 9 for 5)) = '".$site_id."'
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_transaksi from 18 for 4)) IS NULL OR trim(substring(no_transaksi from 18 for 4)) = '') 
                                  THEN '0' ELSE trim(substring(no_transaksi from 18 for 4)) 
                                  END) ,'0') as integer) = date_part('year', date('".$tgl."'))
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_transaksi from 15 for 2)) IS NULL OR trim(substring(no_transaksi from 15 for 2)) = '') 
                                  THEN '0' ELSE trim(substring(no_transaksi from 15 for 2)) 
                                  END) ,'0') as integer) = date_part('month', date('".$tgl."'))
                                AND trim(substring(no_transaksi from 23 for 2)) = ( SELECT no_lokasi FROM accounting.tperusahaan where kode_pt = '".$site_id."')
                                AND id_posting = '".$this->session->userdata['logged_in']['npk']."' group by no_transaksi order by no_akhir");
      $this->db->trans_complete();

      $json = array();
      foreach ($query->result() as $row) {
          $json[] = array("no_akhir"=>$row->no_akhir);
      }

      $tptData = array('tptData'=>$json);
      print json_encode($tptData);
    }

    public function model_do_pemb_transp($site_id){     
      $where = '';
      if($site_id != '') {
        $where .= " and a.kode_pt = '".$site_id."'";
      }
      
      $query = $this->db->query("SELECT
                                    b.no_do
                                  FROM
                                    sales.transaksi_sortasi_buah A
                                  LEFT JOIN sales.transaksi_sj_heading b ON A .kode_pt = b.kode_pt AND A .no_sj = b.no_sj
                                  LEFT JOIN sales.master_transportir C ON b .kode_pt = C .kode_pt AND b.npk_supir = C .kode_transportir
                                  WHERE
                                    A .tgl_posting_transp IS NULL AND C.nama_transportir != '' ".$where."
                                  GROUP BY b.no_do,a.insert_date ORDER BY a.insert_date desc");

      $json = array();
      foreach ($query->result() as $row) {
          $json[] = array("no_do"=>$row->no_do);
      }

      $doPt = array('doPt'=>$json);
      print json_encode($doPt);
  
    }//model_k_transp_by_do_kode_pt

    public function model_k_transp_by_do_kode_pt($param){
        $where ='';
        if(isset($param['kode_pt']) && $param['kode_pt'] != '') {
            $where .= " AND a.kode_pt = '".$param['kode_pt']."'";
        }

        if(isset($param['no_do']) && $param['no_do'] != '') {
            $where .= " AND b.no_do = '".$param['no_do']."'";
        } 
        $query = $this->db->query("SELECT
                                      b.no_do,d.kode_transportir,e.nama_transportir
                                    FROM
                                      sales.transaksi_sortasi_buah a
                                    LEFT JOIN sales.transaksi_sj_heading b ON a .kode_pt = b.kode_pt AND a .no_sj = b.no_sj
                                    LEFT JOIN sales.transaksi_do_heading c ON b.no_do = c.no_do AND b.kode_pt = c.kode_pt
                                    LEFT JOIN sales.transportir_suplier d ON c.no_so = d.no_so AND c.kode_pt = d.kode_pt
                                    LEFT JOIN sales.master_transportir e ON d.kode_pt = e.kode_pt AND d.kode_transportir = e.kode_transportir
                                    WHERE
                                      d .tgl_posting_transp IS NULL
                                    AND e .nama_transportir != ''
                                    ".$where."
                                    GROUP BY
                                      b.no_do,
                                      a .insert_date,
                                      d .kode_transportir,
                                      e .nama_transportir
                                    ORDER BY
                                      d.kode_transportir ASC");

        return $query->result();
    }

    public function model_list_bayar_transp($param){
        $where ='';
        if(isset($param['kode_pt']) && $param['kode_pt'] != '') {
            $where .= " AND a.kode_pt = '".$param['kode_pt']."'";
        }

        if(isset($param['no_do']) && $param['no_do'] != '') {
            $where .= " AND b.no_do = '".$param['no_do']."'";
        } 

        if(isset($param['k_transp']) && $param['k_transp'] != '') {
            $where .= " AND b.npk_supir = '".$param['k_transp']."'";
        }
        $query = $this->db->query("SELECT
                                      A .no_sj,
                                      b.no_mobil,
                                      a.berat_dipilih,
                                      (CASE
                                        WHEN a.berat_dipilih = '1' THEN a.bersih
                                        ELSE
                                         a.berat_buyer
                                      END) as berat,
                                      c.harga,a.flag
                                    FROM
                                      sales.transaksi_sortasi_buah A
                                    LEFT JOIN sales.transaksi_sj_heading b ON A .kode_pt = b.kode_pt AND A .no_sj = b.no_sj
                                    LEFT JOIN sales.master_transportir c ON A .kode_pt = c.kode_pt AND b .npk_supir = c.kode_transportir
                                    WHERE a.tgl_posting_transp is null ".$where." ORDER BY no_sj");
        return $query->result();
    }

    public function model_proses_pemb_transp($param){
          $this->db->trans_start();
          $query1 = $this->db->query("DELETE FROM sales.transaksi_byr_transportir_heading 
                                      WHERE kode_pt = '".$param['site']."' 
                                      and no_transaksi = '".$param['no_trans']."'");

          $query2 = $this->db->query("INSERT INTO sales.transaksi_byr_transportir_heading 
                                      VALUES (?,?,?,?,?,?,?,?,?,?,
                                              ?,?,?,?,?,?,?,?,?,?,
                                              ?,?,?,?)",
                                      array(
                                      $param['site'],
                                      $param['no_trans'],
                                      $param['tgl_trans'],
                                      $param['ket'],
                                      $param['total'],
                                      '2',
                                      NULL,
                                      $this->session->userdata['logged_in']['npk'],
                                      '',
                                      'now()',
                                      $param['kode_npk1'],
                                      $param['kode_npk2'],
                                      $param['kode_npk3'],
                                      $param['kode_npk4'],
                                      'f',
                                      $param['status_ppn'],
                                      $param['tot_ppn'],
                                      $param['k_transp'],
                                      $param['n_transp'],
                                      $param['tot_plus_ppn'],
                                      $param['no_do'],
                                      $param['status_npwp'],
                                      $param['tot_pph'],
                                      $param['tokes']));
       
          for($i = 0; $i<count($param['last_data']); $i++) {
              $no_sj = $param['d_no_sj'][$i];
              $berat = $this->tool_model->getAmount($param['berat'][$i]);
              $harga = $this->tool_model->getAmount($param['harga'][$i]);
              
              $query3 = $this->db->query("DELETE FROM sales.transaksi_byr_transportir_detail 
                                      WHERE kode_pt = '".$param['site']."' 
                                      and no_transaksi = '".$param['no_trans']."'
                                      and no_sj = '".$param['last_data'][$i]."'");

              $query4 = $this->db->query("INSERT INTO sales.transaksi_byr_transportir_detail 
                                          VALUES (?,?,?,?,?,?,?,?)",
                                          array(
                                          $param['site'],
                                          $param['no_trans'],
                                          $no_sj,
                                          $param['plat_no'][$i],
                                          $berat,
                                          $harga,
                                          '2',
                                          'now()'));

              $this->db->query("UPDATE sales.transaksi_sortasi_buah SET tgl_posting_transp = '".$param['tgl_trans']."' WHERE no_sj = '".$no_sj."'");
            }

            $data_do = $this->db->get_where('sales.transaksi_do_heading',array('no_do' => $param['no_do'], 'kode_pt' => $param['site']));
            $no_so = '';
            if($data_do->num_rows() > 0) {
              $no_so = $data_do->row()->no_so;
            }

            $this->db->query("UPDATE sales.transportir_suplier SET tgl_posting_transp = '".$param['tgl_trans']."' WHERE no_so = '".$no_so."' AND kode_transportir = '".$param['k_transp']."'");

            $cek_transp = $this->db->query("SELECT * FROM sales.transportir_suplier WHERE no_so = '".$no_so."' AND kode_pt = '".$param['site']."' AND tgl_posting_transp is null");

            if($cek_transp->num_rows() <= 0) {
              $this->db->query("UPDATE sales.transaksi_do_heading SET tgl_posting_transp = '".$param['tgl_trans']."' WHERE no_do = '".$param['no_do']."'");                
            }

             //insert authorisasi
            $data['site']         = $param['site'];
            $data['modul']        = 'Pembayaran Transportir';
            $data['no_transaksi'] = $param['no_trans'];
            $data['url_doc']      = 'sales/cetak_byr_transportir/'.$param['site'].'/'.str_replace('/','_',$param['no_trans']);
            $data['table']        = 'sales.transaksi_byr_transportir_heading';
            $data['field']        = 'no_transaksi';

            $tingkat=1;
            $this->db->query("delete from approval where no_transaksi='".$param['no_trans']."'");
            if(trim($param['kode_npk1']) !=''){
              $data['no_npk'] = $param['kode_npk1'];
              $data['tingkat'] = $tingkat++;
              $data['send'] = 'true';
              $this->tool_model->add_approval($data);
            }
            if(trim($param['kode_npk2']) !=''){
              $data['no_npk'] = $param['kode_npk2'];
              $data['tingkat'] = $tingkat++;
              $data['send'] = 'true';
              $this->tool_model->add_approval($data);
            }
            if(trim($param['kode_npk3']) !=''){
              $data['no_npk']=$param['kode_npk3'];
              $data['tingkat']=$tingkat++;
              $this->tool_model->add_approval($data);
            }
            if(trim($param['kode_npk4']) !=''){
              $data['no_npk'] = $param['kode_npk4'];
              $data['tingkat'] = $tingkat++;
              $this->tool_model->add_approval($data);
            }
         
              $container = $param['no_trans'];
              $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
              'insert : Pembayaran Transportir | '.
              'data : '.$container;
              $this->master->log($string);
         

          $this->db->trans_complete();
          if ($this->db->trans_status() === FALSE) {
            return false;
          }else{
            return true;
          } 
    }

    public function model_byr_transp_heading($site_id,$no_trans){
          $no_trans = str_replace('_','/',$no_trans);
          $query = $this->db->query("SELECT a.*,
                                        mb1.nama as nama_npk1,
                                        mb2.nama as nama_npk2,
                                        mb3.nama as nama_npk3,
                                        mb4.nama as nama_npk4
                                      FROM sales.transaksi_byr_transportir_heading a
                                      LEFT JOIN payroll.master_biodata mb1 on A.kode_npk1 = mb1.no_npk
                                      LEFT JOIN payroll.master_biodata mb2 on A.kode_npk2 = mb2.no_npk
                                      LEFT JOIN payroll.master_biodata mb3 on A.kode_npk3 = mb3.no_npk
                                      LEFT JOIN payroll.master_biodata mb4 on A.kode_npk4 = mb4.no_npk
                                      WHERE a.kode_pt = '".$site_id."' AND a.no_transaksi = '".$no_trans."'");
          return $query->result() ;
    }

    public function model_byr_transp_detail($site_id,$no_trans){
          $no_trans = str_replace('_','/',$no_trans);
          $query = $this->db->query("SELECT * FROM sales.transaksi_byr_transportir_detail 
                                    WHERE kode_pt = '".$site_id."'
                                    AND no_transaksi = '".$no_trans."'
                                    ORDER BY no_sj");

          return $query->result() ;
    }

    public function model_update_pemb_transp($param){
        //insert detail & header
        $this->db->trans_start();
        $query1 = $this->db->query("UPDATE sales.transaksi_byr_transportir_heading
                                    SET flag = '1'
                                    WHERE kode_pt = ?
                                    AND no_transaksi = ?",
                                    array($param['site'],
                                    $param['no_trans']));

        $query2 = $this->db->query("UPDATE sales.transaksi_byr_transportir_detail 
                                  SET flag = '1'
                                  WHERE kode_pt = '".$param['site']."'
                                  AND no_transaksi = '".$param['no_trans']."'");

         //delete approval
        $this->tool_model->delete_approval($param['no_trans']);
        //end delete approval

        $container = $param['no_trans'];
        $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
        'buka kunci : trans pembayaran transportir (Sales) | '.
        'data : '.$container;
        $this->master->log($string);
        
        $this->db->trans_complete();
        if ($this->db->trans_status() === FALSE) {
          return false;
        }else{
          return true;
        } 
    }

    public function model_hapus_pemb_transp($param){
        $this->db->trans_start();

        for($i = 0; $i<count($param['d_no_sj']) ; $i++){
          $query1 = $this->db->query("DELETE FROM sales.transaksi_byr_transportir_detail
                                      WHERE kode_pt = ?
                                      AND no_transaksi = ?
                                      AND no_sj = ?",
                                      array($param['site'],
                                      $param['no_trans'],
                                      $param['d_no_sj'][$i]));
          
          $query2 = $this->db->query("UPDATE sales.transaksi_sortasi_buah SET tgl_posting_transp = NULL
                          WHERE no_sj = '".$param['d_no_sj'][$i]."'");

          $container = $param['d_no_sj'][$i];
          $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
          'hapus : detail pembayaran transportir '.$param['no_trans'].' | '.
          'data : '.$container;
          $this->master->log($string);
        }

        $data_do = $this->db->get_where('sales.transaksi_do_heading',array('no_do' => $param['no_do'], 'kode_pt' => $param['site']));
        $no_so = '';
        if($data_do->num_rows() > 0) {
          $no_so = $data_do->row()->no_so;
        }

        $this->db->query("UPDATE sales.transportir_suplier SET tgl_posting_transp = null WHERE no_so = '".$no_so."' AND kode_transportir = '".$param['k_transp']."'");


        $this->db->trans_complete();
        if ($this->db->trans_status() === FALSE) {
          return false;
        }else{
          return true;
        } 
    }

    public function model_delete_pemb_transp($param){
        $this->db->trans_start();
        $query1 = $this->db->query("DELETE FROM sales.transaksi_byr_transportir_heading
                                    WHERE kode_pt = ?
                                    AND no_transaksi = ?",
                                    array($param['site'],
                                    $param['no_trans']));
        $query1 = $this->db->query("DELETE FROM sales.transaksi_byr_transportir_detail
                                    WHERE kode_pt = ?
                                    AND no_transaksi = ?",
                                    array($param['site'],
                                    $param['no_trans']));

        $this->db->query("UPDATE sales.transaksi_do_heading SET tgl_posting_transp = null WHERE no_do = '".$param['no_do']."'");
         
        $container = $param['no_trans'];
        $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
        'delete : pembayaran transportir | '.
        'data : '.$container;
        $this->master->log($string);
        
        $this->db->trans_complete();
        if ($this->db->trans_status() === FALSE) {
          return false;
        }else{
          return true;
        } 
    }

    public function model_list_p_transp($site_id){
        $inti = (int)$site_id-1;
        $plasma = (int)$site_id+1;
        $where = '';

        if($site_id != '') {
          $where .= " and kode_pt = '".$site_id."'";
        }
        $query = $this->db->query("SELECT * FROM sales.transaksi_byr_transportir_heading WHERE 1=1 ".$where." ORDER BY insert_date desc");

        $json = array();
        foreach ($query->result() as $row) {
            $json[] = array("no_transaksi"=>$row->no_transaksi);
        }

        $pTranspData = array('pTranspData'=>$json);
        print json_encode($pTranspData);
    }

    public function model_pemb_tranp_pp($data){
      if (isset($data['kode_pt']) &&  $data['kode_pt'] != ""){
        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }

      $sql = "SELECT a.no_transaksi,a.tokes as total,
                    a.keterangan, a.k_transp as kode_transportir, 
                    a.n_transp as nama_pemohon
              FROM sales.transaksi_byr_transportir_heading a 
              WHERE a.tgl_posting is null AND a.is_approved = 't'".$where;

      $qry = $this->db->query($sql);
      return $qry->result();
    }

    public function model_pemb_tranp_detail_pp($data){
      $sql = "SELECT '-' as lokasi, '-' as tm,b.kode_perkiraan , b.sts as status_perkiraan,c.nama_perkiraan,b.kode_activity,
               a.total as jumlah, '-' as  bulan_tanam, '-' as tahun_tanam,'' as periode_panen
               FROM sales.transaksi_byr_transportir_heading a
               left join accounting.setup_otomatis_jurnal b on a.kode_pt=b.kode_pt and b.kode_transaksi='025' and b.kel = '1' 
               left join accounting.setup_kode_perkiraan c on b.kode_pt=c.kode_pt and b.kode_perkiraan=c.kode_perkiraan
               WHERE a.no_transaksi='".$data['no_transaksi']."'";
      $sql .="union
               SELECT '-' as lokasi, '-' as tm,'' as kode_perkiraan , b.sts as status_perkiraan,c.nama_perkiraan,b.kode_activity,
               a.ppn as jumlah, '-' as  bulan_tanam, '-' as tahun_tanam,'' as periode_panen
               FROM sales.transaksi_byr_transportir_heading a
               left join accounting.setup_otomatis_jurnal b on a.kode_pt=b.kode_pt and b.kode_transaksi='025' and kel = '2'
               left join accounting.setup_kode_perkiraan c on b.kode_pt=c.kode_pt and b.kode_perkiraan=c.kode_perkiraan
               WHERE a.no_transaksi='".$data['no_transaksi']."'";
      $sql .="union
               SELECT '-' as lokasi, '-' as tm,'' as kode_perkiraan , b.sts as status_perkiraan,c.nama_perkiraan,b.kode_activity,
               a.tot_pph as jumlah, '-' as  bulan_tanam, '-' as tahun_tanam,'' as periode_panen
               FROM sales.transaksi_byr_transportir_heading a
               left join accounting.setup_otomatis_jurnal b on a.kode_pt=b.kode_pt and b.kode_transaksi='025' and kel = '3'
               left join accounting.setup_kode_perkiraan c on b.kode_pt=c.kode_pt and b.kode_perkiraan=c.kode_perkiraan
               WHERE a.no_transaksi='".$data['no_transaksi']."'";

      $qry = $this->db->query($sql);
      return $qry->result();
    }

}


?>