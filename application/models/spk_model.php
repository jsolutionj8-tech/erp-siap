<?php

Class Spk_model extends CI_Model {

    public function list_jenis_pekerjaan($data) {
      $where = "";
      if (isset($data['kode_pt']) && $data['kode_pt'] != '') {
        $where .= "AND kode_pt = '".$data['kode_pt']."'";
      }      

      $query = $this->db->query("select * from spk.master_kelompok_pekerjaan where 1=1 ".$where);
      if ($query->num_rows() > 0) {
        return $query->result() ;
      }
      else{
        return false;
      }
    }

     public function insert_jenis_pekerjaan($data,$dataDetail){

      $this->db->trans_start();

      $sync= $data['sync'];
      if ($sync >= 0){
        $awal=$sync;
        $akhir=$sync;
      }else{
        $awal=0;
        $akhir=count($dataDetail['kode_pekerjaan']) - 1;
      }

      for ($i = $awal ; $i <= $akhir ; $i++  ){

        $kode_pekerjaan = $dataDetail['kode_pekerjaan'][$i];
        $last_kode_pekerjaan = $dataDetail['last_kode_pekerjaan'][$i];
        if ($kode_pekerjaan != ''){
         
              
         
          $this->db->query("delete from spk.master_kelompok_pekerjaan where kode_pt='".$data['kode_pt']."'
                          and kelompok='".$last_kode_pekerjaan."'" );
          $this->db->query("insert into spk.master_kelompok_pekerjaan
                          (kode_pt,kelompok,nama_kelompok,flag,insert_date)
                          values
                          ('".$data['kode_pt']."','".$kode_pekerjaan."'
                            ,'".$dataDetail['nama_pekerjaan'][$i]."','2',now())");
        }

      }
     
      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
         $this->master->log('Tambah jenis pekerjaan');
        return true;
      }
   }

   public function update_jenis_pekerjaan_flag($data){
    $this->db->trans_start();
    $this->db->query("update spk.master_kelompok_pekerjaan set flag='1' 
                      where kode_pt='".$data['kode_pt']."' and 
                      kelompok='".$data['kode_pekerjaan']."'");
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('batal Simpan jenis pekerjaan');
      return true;
    }
  }
  public function jenis_pekerjaan_detail_delete($data){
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
    // if(isset($data['kode_pekerjaan']) && $data['kode_pekerjaan'] !=''){
    //   if (strlen($where) == 0){
    //     $where .=' where ';
    //   }else{
    //     $where .=' and ';
    //   }
    //   $where .="kelompok='".$data['kode_pekerjaan']."'";
    // }

    $this->db->query("delete from spk.master_kelompok_pekerjaan where kode_pt='".$data['kode_pt']."' and kelompok='".$data['kode_pekerjaan']."' ");
  
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {

      return false;
    }else{
      return true;
       $this->master->log('delete detail jenis pekerjaan');
      
    }
  }

  public function list_detail_pekerjaan($data) {
      $where = "";
      if (isset($data['kode_pt']) && $data['kode_pt'] != '') {
        $where .= "AND a.kode_pt = '".$data['kode_pt']."'";
      }      

      if (isset($data['jenis']) && $data['jenis'] != '') {
        $where .= "AND a.kelompok = '".$data['jenis']."'";
      }     

      $query = $this->db->query("select a.*,b.nama_perkiraan from spk.master_detail_pekerjaan a 
                                  left join accounting.setup_kode_perkiraan b on
                                  a.kode_pt=b.kode_pt and a.kode_activity=b.kode_perkiraan
                                  where 1=1 ".$where);
      if ($query->num_rows() > 0) {
        return $query->result() ;
      }
      else{
        return false;
      }
  }

  public function insert_detail_pekerjaan($data,$dataDetail){

      $this->db->trans_start();

      $sync= $data['sync'];
      if ($sync >= 0){
        $awal=$sync;
        $akhir=$sync;
      }else{
        $awal=0;
        $akhir=count($dataDetail['kode_pekerjaan']) - 1;
      }

      for ($i = $awal ; $i <= $akhir ; $i++  ){

        $kode_pekerjaan = $dataDetail['kode_pekerjaan'][$i];
        $last_kode_pekerjaan = $dataDetail['last_kode_pekerjaan'][$i];
        if(isset($dataDetail['kode_perkiraan'][$i])){
          $kode_perkiraan = str_replace('-','',$dataDetail['kode_perkiraan'][$i]);
        } else{
          $kode_perkiraan="";
        }
        
        if ($kode_pekerjaan != ''){
                
          $this->db->query("delete from spk.master_detail_pekerjaan where kode_pt='".$data['kode_pt']."'
                          and jenis_pekerjaan='".$last_kode_pekerjaan."'
                          and kelompok='".$data['jenis_pekerjaan']."'");
          $this->db->query("insert into spk.master_detail_pekerjaan
                          (kode_pt,kelompok,jenis_pekerjaan,nama_pekerjaan,satuan,kode_activity,flag,insert_date)
                          values
                          ('".$data['kode_pt']."','".$data['jenis_pekerjaan']."',
                            '".$kode_pekerjaan."','".$dataDetail['nama_pekerjaan'][$i]."'
                            ,'".$dataDetail['satuan'][$i]."','".$kode_perkiraan."','2',now())");
        }

      }
     
      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
         $this->master->log('Tambah detail pekerjaan');
        return true;
      }
   }

  public function update_detail_pekerjaan_flag($data){
    $this->db->trans_start();
    $this->db->query("update spk.master_detail_pekerjaan set flag='1' 
                      where kode_pt='".$data['kode_pt']."' and 
                      kelompok='".$data['kelompok']."' and jenis_pekerjaan='".$data['kode_pekerjaan']."'");
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('batal Simpan detail pekerjaan');
      return true;
    }
  }

  public function detail_pekerjaan_detail_delete($data){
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
    // if(isset($data['kelompok']) && $data['kelompok'] !=''){
    //   if (strlen($where) == 0){
    //     $where .=' where ';
    //   }else{
    //     $where .=' and ';
    //   }
    //   $where .="kelompok='".$data['kelompok']."'";
    // }
    // if(isset($data['kode_pekerjaan']) && $data['kode_pekerjaan'] !=''){
    //   if (strlen($where) == 0){
    //     $where .=' where ';
    //   }else{
    //     $where .=' and ';
    //   }
    //   $where .="jenis_pekerjaan='".$data['kode_pekerjaan']."'";
    // }

    $this->db->query("delete from spk.master_detail_pekerjaan where kode_pt='".$data['kode_pt']."' and kelompok='".$data['kelompok']."' and jenis_pekerjaan='".$data['kode_pekerjaan']."'");
  
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {

      return false;
    }else{
      return true;
       $this->master->log('delete detail jenis pekerjaan');
      
    }
  }

  public function detail_pekerjaan_copy($data){
    $this->db->trans_start();
    $sql = $this->db->query("select * from spk.master_detail_pekerjaan where kode_pt='".$data['copyFromSite']."' and kelompok='".$data['kelompok']."'");
    foreach ($sql->result() as $row) {
       $this->db->query("insert into spk.master_detail_pekerjaan
                          (kode_pt,kelompok,jenis_pekerjaan,nama_pekerjaan,satuan,kode_activity,flag,insert_date)
                          values
                          ('".$data['copyToSite']."','".$data['kelompok']."',
                            '".$row->jenis_pekerjaan."','".$row->nama_pekerjaan."'
                            ,'".$this->tool_model->save($row->satuan)."','".$row->kode_activity."','2',now())");
    }
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('Copy dari site detail pekerjaan');
      return true;
    }
  }

  public function list_master_kontraktor($data) {
      $where = "";
      if (isset($data['kode_pt']) && $data['kode_pt'] != '') {
        $where .= "AND kode_pt = '".$data['kode_pt']."'";
      }      

      $query = $this->db->query("select * from spk.master_kontraktor where 1=1 ".$where);
      if ($query->num_rows() > 0) {
        return $query->result() ;
      }
      else{
        return false;
      }
  }

  public function insert_master_kontraktor($data,$dataDetail){

      $this->db->trans_start();

      $sync= $data['sync'];
      if ($sync >= 0){
        $awal=$sync;
        $akhir=$sync;
      }else{
        $awal=0;
        $akhir=count($dataDetail['kode_kontraktor']) - 1;
      }

      for ($i = $awal ; $i <= $akhir ; $i++  ){

        $kode_kontraktor = $dataDetail['kode_kontraktor'][$i];
        $last_kode_kontraktor = $dataDetail['last_kode_kontraktor'][$i];
        if ($kode_kontraktor != ''){
      //    echo "APA ini ";
      // print_r($dataDetail['nama_rekening']);
      // die();
          $this->db->query("delete from spk.master_kontraktor where kode_pt='".$data['kode_pt']."'
                          and kode_kontraktor='".$last_kode_kontraktor."'" );
          $this->db->query("insert into spk.master_kontraktor
                          (kode_pt,kode_kontraktor,nama_kontraktor,alamat_1,alamat_2,telpon
                            ,nama_pic,no_rekening,nama_rekening,flag,insert_date)
                          values
                          ('".$data['kode_pt']."','".$kode_kontraktor."'
                            ,'".$this->tool_model->save($dataDetail['nama_kontraktor'][$i])."','".$this->tool_model->save($dataDetail['alamat1'][$i])."'
                            ,'".$this->tool_model->save($dataDetail['alamat2'][$i])."','".$this->tool_model->save($dataDetail['telpon'][$i])."'
                            ,'".$this->tool_model->save($dataDetail['pic'][$i])."','".$this->tool_model->save($dataDetail['no_rekening'][$i])."',
                            '".$this->tool_model->save($dataDetail['nama_rekening'][$i])."'
                            ,'2',now())");
        }

      }
     
      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
         $this->master->log('Tambah master kontraktor');
        return true;
      }
   }

   public function update_master_kontraktor_flag($data){
    $this->db->trans_start();
    $this->db->query("update spk.master_kontraktor set flag='1' 
                      where kode_pt='".$data['kode_pt']."' and 
                      kode_kontraktor='".$data['kode_kontraktor']."'");
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('batal Simpan master kontraktor');
      return true;
    }
  }
  public function master_kontraktor_detail_delete($data){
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
    // if(isset($data['kode_kontraktor']) && $data['kode_kontraktor'] !=''){
    //   if (strlen($where) == 0){
    //     $where .=' where ';
    //   }else{
    //     $where .=' and ';
    //   }
    //   $where .="kode_kontraktor='".$data['kode_kontraktor']."'";
    // }

    $this->db->query("delete from spk.master_kontraktor where kode_pt='".$data['kode_pt']."' and kode_kontraktor='".$data['kode_kontraktor']."'");
  
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {

      return false;
    }else{
      return true;
       $this->master->log('delete detail master kontraktor');
      
    }
  }

  public function list_jenis_kontrak($data) {
      $where = "";
      if (isset($data['kode_pt']) && $data['kode_pt'] != '') {
        $where .= "AND kode_pt = '".$data['kode_pt']."'";
      }      

      $query = $this->db->query("select * from spk.master_jenis_kontrak where 1=1 ".$where);
      if ($query->num_rows() > 0) {
        return $query->result() ;
      }
      else{
        return false;
      }
    }

     public function insert_jenis_kontrak($data,$dataDetail){

      $this->db->trans_start();

      $sync= $data['sync'];
      if ($sync >= 0){
        $awal=$sync;
        $akhir=$sync;
      }else{
        $awal=0;
        $akhir=count($dataDetail['kode_kontrak']) - 1;
      }

      for ($i = $awal ; $i <= $akhir ; $i++  ){

        $kode_kontrak = $dataDetail['kode_kontrak'][$i];
        $last_kode_kontrak = $dataDetail['last_kode_kontrak'][$i];
        if ($kode_kontrak != ''){
         
              
         
          $this->db->query("delete from spk.master_jenis_kontrak where kode_pt='".$data['kode_pt']."'
                          and jenis_kontrak='".$last_kode_kontrak."'" );
          $this->db->query("insert into spk.master_jenis_kontrak
                          (kode_pt,jenis_kontrak,nama_kontrak,flag,insert_date)
                          values
                          ('".$data['kode_pt']."','".$kode_kontrak."'
                            ,'".$dataDetail['nama_kontrak'][$i]."','2',now())");
        }

      }
     
      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
         $this->master->log('Tambah jenis kontrak');
        return true;
      }
   }

   public function update_jenis_kontrak_flag($data){
    $this->db->trans_start();
    $this->db->query("update spk.master_jenis_kontrak set flag='1' 
                      where kode_pt='".$data['kode_pt']."' and 
                      jenis_kontrak='".$data['kode_kontrak']."'");
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('batal Simpan jenis kontrak');
      return true;
    }
  }
  public function jenis_kontrak_detail_delete($data){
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
    // if(isset($data['kode_kontrak']) && $data['kode_kontrak'] !=''){
    //   if (strlen($where) == 0){
    //     $where .=' where ';
    //   }else{
    //     $where .=' and ';
    //   }
    //   $where .="jenis_kontrak='".$data['kode_kontrak']."'";
    // }

    $this->db->query("delete from spk.master_jenis_kontrak ".$where);
  
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {

      return false;
    }else{
      return true;
       $this->master->log("delete detail jenis kontrak where kode_pt='".$data['kode_pt']."' and jenis_kontrak='".$data['kode_kontrak']."'");
      
    }
  }

  public function list_harga_kontraktor($data) {
      $where = "";
      if (isset($data['kode_pt']) && $data['kode_pt'] != '') {
        $where .= "AND kode_pt = '".$data['kode_pt']."'";
      }      
      if (isset($data['kode_kontraktor']) && $data['kode_kontraktor'] != '') {
        $where .= "AND kode_kontraktor = '".$data['kode_kontraktor']."'";
      }      
      if (isset($data['dept']) && $data['dept'] != '') {
        $where .= "AND dept = '".$data['dept']."'";
      }      

      $query = $this->db->query("select * from spk.master_harga_aktivitas_kontraktor where 1=1 ".$where);
      if ($query->num_rows() > 0) {
        return $query->result() ;
      }
      else{
        return false;
      }
    }

     public function insert_harga_kontraktor($data,$dataDetail){

      $this->db->trans_start();

      $sync= $data['sync'];
      if ($sync >= 0){
        $awal=$sync;
        $akhir=$sync;
      }else{
        $awal=0;
        $akhir=count($dataDetail['kode_activity']) - 1;
      }

      for ($i = $awal ; $i <= $akhir ; $i++  ){

        $kode_activity = str_replace('-','',$dataDetail['kode_activity'][$i]);
        $last_kode_activity = str_replace('-','',$dataDetail['last_kode_activity'][$i]);
        $harga = $this->tool_model->getAmount($dataDetail['harga'][$i]);
        if ($kode_activity != ''){      
         
          $this->db->query("delete from spk.master_harga_aktivitas_kontraktor
                          where kode_pt='".$data['kode_pt']."' and
                          kode_kontraktor='".$data['kode_kontraktor']."' and
                          dept='".$data['dept']."'
                          and kode_activity='".$last_kode_activity."'" );
          $this->db->query("insert into spk.master_harga_aktivitas_kontraktor
                          (kode_pt,kode_kontraktor,kode_activity,nama_activity,harga,dept,flag,insert_date)
                          values
                          ('".$data['kode_pt']."','".$data['kode_kontraktor']."','".$kode_activity."'
                            ,'".$dataDetail['nama_activity'][$i]."','".$harga."'
                            ,'".$data['dept']."','2',now())");
        }

      }
     
      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
         $this->master->log('Tambah master harga kontraktor');
        return true;
      }
   }

   public function update_harga_kontraktor_flag($data){
    $this->db->trans_start();
    $this->db->query("update spk.master_harga_aktivitas_kontraktor set flag='1' 
                      where kode_pt='".$data['kode_pt']."' and
                      kode_kontraktor='".$data['kode_kontraktor']."' and
                      dept='".$data['dept']."' and kode_activity='".$data['kode_activity']."'");
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('batal Simpan master harga kontraktor');
      return true;
    }
  }
  public function harga_kontraktor_delete_detail($data){
    $this->db->trans_start();
    $where="";
    if(isset($data['kode_pt']) && $data['kode_pt'] !=''){
      // if (strlen($where) == 0){
      //   $where .=' where ';
      // }else{
      //   $where .=' and ';
      // }
      $where .=" and kode_pt='".$data['kode_pt']."'";
    }
    if(isset($data['kode_kontraktor']) && $data['kode_kontraktor'] !=''){
      // if (strlen($where) == 0){
      //   $where .=' where ';
      // }else{
      //   $where .=' and ';
      // }
      $where .=" and kode_kontraktor='".$data['kode_kontraktor']."'";
    }

    if(isset($data['dept']) && $data['dept'] !=''){
      // if (strlen($where) == 0){
      //   $where .=' where ';
      // }else{
      //   $where .=' and ';
      // }
      $where .=" and dept='".$data['dept']."'";
    }

    $this->db->query("delete from spk.master_harga_aktivitas_kontraktor where kode_activity='".$data['kode_activity']."' ".$where);
   
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {

      return false;
    }else{
      return true;
       $this->master->log('delete detail master harga kontraktor');
      
    }
  }

   public function list_spk($data,$limit ='', $offset ='',$filter = 'and') {
        $where = "";
        $limitOffset = "";
        
        if(isset($data['search']) && $data['search'] != ''){
            $where .= " and (upper(b.nama_pt) like '%".$data['search'] ."%'";
            $where .= " or upper(a.no_kontrak) like'%".$data['search'] ."%'";
            $where .= " or upper(a.no_ppk) like'%".$data['search'] ."%')";  
        }

        if (isset($data['kode_pt']) && $data['kode_pt'] != ""){
            $where .= " and upper(a.kode_pt) = '".$data['kode_pt'] ."' "; 
        }

        if (isset($data['nama_pt']) &&  $data['nama_pt'] != ""){
              $where .= "and upper(b.nama_pt) = '".$data['nama_pt'] ."' ";
        }

        if (isset($data['no_kontrak']) &&  $data['no_kontrak'] != ""){
            $where .= " and upper(a.no_kontrak) = '".$data['no_kontrak'] ."' ";
        }
        if (isset($data['status_kontrak']) &&  $data['status_kontrak'] != ""){
              $where .= " and upper(a.status_kontrak) = '".$data['status_kontrak'] ."' ";
        }

        // if (isset($data['load_bahp']) &&  $data['load_bahp'] != ""){
        //       $where .= "  and (DATE_PART('year', now()) - DATE_PART('year', a.tgl_akhir)) * 12 +
        //                        (DATE_PART('month', now()) - DATE_PART('month', a.tgl_akhir)) <= 6 ";
        // }

       

        if (isset($data['open']) && $data['open'] != '') {
          $where .= " AND a.tgl_posting is null";
        }   

        if (isset($data['approved']) && $data['approved'] != '') {
          $where .= " AND a.is_approved ='t'";




        } 

        if ($filter == 'or'){
          if($this->session->userdata('is_admin') =='t'){
            $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
            $where .= " and a.kode_pt in (".$arrayTxt.")";
          }else{
            $where .=" and a.id_posting = '".$this->session->userdata['logged_in']['npk']."'";
          }
          // $where .= " and a.id_posting='".$this->session->userdata['logged_in']['npk']."'" ;
        }
        if (($limit !='') || ($offset != '')){
          $limitOffset .="limit ".$limit." offset ".$offset;
        }


        $query = $this->db->query("select a.kode_pt,a.no_kontrak,
                to_char(a.tgl_kontrak,'DD/MM/YYYY') as tgl_kontrak,
                to_char(a.tgl_penunjukkan,'DD/MM/YYYY') as tgl_penunjukkan,
                to_char(a.tgl_mulai,'DD/MM/YYYY') as tgl_mulai,
                to_char(a.tgl_akhir,'DD/MM/YYYY') as tgl_akhir,
                to_char(a.insert_date,'DD/MM/YYYY') as tgl_dokumen,
                dd.sisa,
                b.nama_pt,a.kode_department,c.nama_lokasi as nama_dept,a.no_ppk,a.kode_kontraktor,
                a.lokasi_pekerjaan,a.nama_proyek,a.jenis_kontrak,a.kode_lokasi,a.volume,
                a.nilai_kontrak,a.flag,d.nama_kontraktor,a.status_kontrak,a.no_npk1,a.no_npk2,
                e.nama as nama_npk1,e.bagian as bagian_npk1,f.nama as nama_npk2,f.bagian as bagian_npk2,a.persen_retensi,a.lama_retensi,a.uang_muka,a.no_ppk,
                dd.sisa,
                CASE WHEN dd.kd_kontraktor = a.kode_kontraktor THEN dd.sisa ELSE 0 END AS solarnya, 
                coalesce(fr.total,0) as pot_solar
                from spk.kontrak_heading a
                left join accounting.tperusahaan b on a.kode_pt=b.kode_pt
                left join setup_lokasi c on a.kode_department=c.kode_lokasi   
                left join spk.master_kontraktor d on a.kode_pt=d.kode_pt and
                a.kode_kontraktor=d.kode_kontraktor     
                left join payroll.master_biodata e on a.no_npk1=e.no_npk
                left join payroll.master_biodata f on a.no_npk2=f.no_npk 
                LEFT JOIN accounting.pinjaman_solar fr on a.kode_kontraktor = fr.kd_kontraktor and fr.kode_pt = a.kode_pt and fr.tgl_posting is not null
                LEFT JOIN accounting.sisa_potongan_solar dd on a.kode_kontraktor = dd.kd_kontraktor AND dd.kode_pt = a.kode_pt
                where 1=1
                and a.status_trx='1' ".$where."  ORDER BY a.insert_date desc ".$limitOffset);

        if ($query->num_rows() > 0) {
          return $query->result() ;
        }
        else{ 
          return false;
        }
  } 
  public function list_ppk($data) {
      $where = "";
      if (isset($data['kode_pt']) && $data['kode_pt'] != '') {
        $where .= "AND a.kode_pt = '".$data['kode_pt']."'";
      }      

      if (isset($data['open']) && $data['open'] != '') {
        $where .= " AND a.tgl_posting is null";
        $where .= " AND a.is_approved ='t'";
      }      

      $query = $this->db->query("select a.*,to_char(a.tgl_mulai,'DD/MM/YYYY') as tanggal_mulai,
                                  to_char(a.tgl_akhir,'DD/MM/YYYY') as tanggal_akhir,c.nama_lokasi as nama_dept,
                                  b.nama_kontraktor from spk.ppk_heading a 
                                  left join spk.master_kontraktor b on a.kode_pt=b.kode_pt 
                                  and a.kode_kontraktor=b.kode_kontraktor   
                                  left join setup_lokasi c on c.kode_lokasi=a.kode_department       
                                  where 1=1 ".$where);
      if ($query->num_rows() > 0) {
        return $query->result() ;
      }
      else{
        return false;
      }
    }
   public function model_last_spk($data){
    $this->db->trans_start();
    $query = $this->db->query("SELECT (CASE 
                                          WHEN (trim(substring(no_kontrak from 1 for 3)) IS NULL 
                                            OR trim(substring(no_kontrak from 1 for 3)) = '') 
                                          THEN '0' ELSE trim(substring(no_kontrak from 1 for 3)) 
                                        END) AS no_akhir
                                FROM spk.kontrak_heading
                                WHERE trim(substring(no_kontrak from 5 for 5)) = '".$data['kode_pt']."'
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_kontrak from 24 for 4)) IS NULL OR trim(substring(no_kontrak from 24 for 4)) = '') 
                                  THEN '0' ELSE trim(substring(no_kontrak from 24 for 4)) 
                                  END) ,'0') as integer) = date_part('year', now())
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_kontrak from 21 for 2)) IS NULL OR trim(substring(no_kontrak from 21 for 2)) = '') 
                                  THEN '0' ELSE trim(substring(no_kontrak from 21 for 2)) 
                                  END) ,'0') as integer) = date_part('month', now())
                                AND id_posting = '".$this->session->userdata['logged_in']['npk']."' group by no_kontrak ORDER BY no_kontrak desc LIMIT 1

                                      ");
    $this->db->trans_complete();
    return $query->result();
  }

  public function list_ppk_detail_group($data) {
      $where = "";
      if (isset($data['no_ppk']) && $data['no_ppk'] != '') {
        $where .= "AND no_ppk = '".$data['no_ppk']."'";
      }      

      $query = $this->db->query("select jenis_pekerjaan,nama_pekerjaan,sum(quantity) as quantity,satuan
                                ,harga,sum(harga_total) as harga_total from spk.ppk_detail where 1=1 ".$where." group by 
                                jenis_pekerjaan,nama_pekerjaan,satuan
                                ,harga
                                 ");
      if ($query->num_rows() > 0) {
        return $query->result() ;
      }
      else{
        return false;
      }
   }
   public function insert_spk($data,$dataDetail){

      $this->db->trans_start();

      $sync= $data['sync'];
      if ($sync >= 0){
        $awal=$sync;
        $akhir=$sync;
      }else{
        $awal=0;
        $akhir=count($dataDetail['kode_activity']) - 1;
      }
      $this->db->query("delete from spk.kontrak_heading where no_kontrak='".$data['no_spk']."'" );
       $this->db->query("insert into spk.kontrak_heading 
                        (kode_pt,kode_lokasi,volume,kode_department,jenis_kontrak,
                        tgl_kontrak,tgl_penunjukkan,no_kontrak,no_ppk,kode_kontraktor,
                        tgl_mulai,tgl_akhir,lokasi_pekerjaan,nama_proyek,id_posting,
                        nilai_inti,nilai_kontrak,flag,insert_date,no_npk1,no_npk2,
                        persen_retensi,lama_retensi,uang_muka,status_trx,lama_retensi_baru,tgl_tutup_kontrak) values
                        ('".$data['kode_pt']."','".$data['optionLokasi']."',".$data['volume'].",
                          '".$data['dept']."','".$data['jenis_kontrak']."','".$data['tanggal_kontrak']."',
                          '".$data['tanggal_penunjukan']."','".$data['no_spk']."','".$data['no_ppk']."',
                          '".$data['kode_kontraktor']."','".$data['tgl_mulai']."','".$data['tgl_akhir']."',
                          '".$data['lokasi_pekerjaan']."','".$data['nama_proyek']."',
                          '".$this->session->userdata['logged_in']['npk']."',
                          ".$data['total'].",".$data['total'].",'2',now(),'".$data['no_npk1']."',
                          '".$data['no_npk2']."','".$data['persen_retensi']."','".$data['lama_retensi']."','".$data['uang_muka']."',
                          '1','".$data['lama_retensi']."','".$data['tgl_akhir']."')");
      for ($i = $awal ; $i <= $akhir ; $i++  ){
        $kode_activity =  str_replace('-','',$dataDetail['kode_activity'][$i]);
        $last_kode_activity = str_replace('-','',$dataDetail['last_kode_activity'][$i]);
        $harga = $this->tool_model->getAmount($dataDetail['harga'][$i]);
        $total = $this->tool_model->getAmount($dataDetail['harga_total'][$i]);
        if ($kode_activity != ''){     
          $this->db->query("delete from spk.kontrak_detail where no_kontrak='".$data['no_spk']."' 
                            and jenis_pekerjaan='".$kode_activity."'" );
          $this->db->query("insert into spk.kontrak_detail
                          (kode_pt,no_kontrak,jenis_pekerjaan,nama_pekerjaan,satuan,harga,quantity,harga_total,
                          flag,insert_date)
                          values
                          ('".$data['kode_pt']."','".$data['no_spk']."','".$kode_activity."',
                            '".$dataDetail['nama_pekerjaan'][$i]."',
                            '".$this->tool_model->save($dataDetail['satuan'][$i])."',
                            ".$harga.",
                            ".$this->tool_model->getAmount($dataDetail['quantity'][$i]).",
                            ".$total.",'2',now())");
        }
      }
       //insert authorisasi
    $data['site'] = $data['kode_pt'];
    $data['modul'] = 'Surat Perintah Kerja';
    $data['no_transaksi']  =$data['no_spk'];
    $data['url_doc'] = 'spk/cetak_spk/'.str_replace('/','_',$data['no_spk']);
    $data['table'] = 'spk.kontrak_heading';
    $data['field'] = 'no_kontrak';

    $tingkat=1;
    $this->db->query("delete from approval where no_transaksi='".$data['no_spk']."'");
    if(trim($data['no_npk1']) !=''){
      $data['no_npk']=$data['no_npk1'];
      $data['tingkat']=$tingkat++;
      $this->tool_model->add_approval($data);
    }
    if(trim($data['no_npk2']) !=''){

      $data['no_npk']=$data['no_npk2'];
      $data['tingkat']=$tingkat++;
       $data['send'] = 'true';
      $this->tool_model->add_approval($data);
    }
    //end insert authorisasi

      // update flag ppk dan approval
      $this->db->query("update spk.ppk_heading set tgl_posting =now() where no_ppk='".$data['no_ppk']."' ");
      $this->db->query("update approval set tgl_posting =now() where no_transaksi='".$data['no_ppk']."' ");
      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
         $this->master->log('Tambah SPK');
        return true;
      }
   }
   //pragma mark ppk
  public function record_count_ppk($filter) {
    $where = "";
      if ($filter['search'] != ""){
        $where .= " AND upper(b.kode_pt) like '%".$filter['search'] ."%'";
        $where .= " OR upper(a.no_ppk) like'%".$filter['search'] ."%'";                
      }

      if ($filter['date'] == "") {
        $filter['date'] = date('Y-m-d');
      }

      $query =  $this->db->query("SELECT * 
              FROM spk.ppk_heading a
              INNER JOIN accounting.tperusahaan b on a.kode_pt=b.kode_pt
              WHERE a.status_trx ='1' and id_posting = '".$this->session->userdata['logged_in']['npk']."' 
              AND tgl_posting IS NULL ".$where);
      return $query->num_rows();
  }

  public function fetch_data_ppk($limit, $offset, $filter) {
    $where = "";
    if ($filter['search'] != ""){
      $where .= " AND (upper(b.kode_pt) like '%".$filter['search'] ."%'";
      $where .= " OR upper(a.no_ppk) like'%".$filter['search'] ."%')";                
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
              a.no_ppk,
              date(a.tgl_ppk) as tgl_transaksi,
              b.nama_pt 
              FROM spk.ppk_heading a
              INNER JOIN accounting.tperusahaan b on a.kode_pt=b.kode_pt
              WHERE a.status_trx ='1' and tgl_posting IS NULL ".$where.
              "ORDER BY no_ppk limit ".$limit." offset ".$offset);

    return $query->result() ;
  }

  public function model_list_kontraktor($param){
    $query = $this->db->query("SELECT * FROM spk.master_kontraktor 
                              WHERE kode_pt = '".$param['kode_pt']."'
                              ORDER BY kode_kontraktor");
    return $query->result() ;
  }

  public function model_list_pekerjaan($param){
    $where = '';
    if ($param['dept'] != '6') {
      $where = " AND b.kode_department = '".$param['dept']."'";
    }
    $query = $this->db->query("SELECT 
                              b.jenis_pekerjaan,
                              b.nama_pekerjaan
                              FROM spk.ppk_heading a
                              INNER JOIN spk.ppk_detail b ON a.no_ppk = b.no_ppk AND a.kode_pt = b.kode_pt
                              WHERE b.kode_pt = '".$param['kode_pt']."'
                              ".$where."
                              GROUP BY b.jenis_pekerjaan,b.nama_pekerjaan
                              ORDER BY b.jenis_pekerjaan");
    return $query->result() ;
  }

  public function model_list_lokasi($param){
    $query = $this->db->query("SELECT lokasi FROM spk.ppk_detail 
                              WHERE kode_pt = '".$param['kode_pt']."'
                              GROUP BY lokasi
                              ORDER BY lokasi");
    return $query->result() ;
  }

  public function model_last_ppk($param){
      $this->db->trans_start();
      $query = $this->db->query("SELECT (CASE 
                                          WHEN (trim(substring(no_ppk from 1 for 4)) IS NULL 
                                            OR trim(substring(no_ppk from 1 for 4)) = '') 
                                          THEN '0' ELSE trim(substring(no_ppk from 1 for 4)) 
                                        END) AS no_akhir
                                FROM spk.ppk_heading
                                WHERE trim(substring(no_ppk from 6 for 5)) = '".$param['kode_pt']."'
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_ppk from 25 for 4)) IS NULL OR trim(substring(no_ppk from 25 for 4)) = '') 
                                  THEN '0' ELSE trim(substring(no_ppk from 25 for 4)) 
                                  END) ,'0') as integer) = date_part('year', now())
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_ppk from 22 for 2)) IS NULL OR trim(substring(no_ppk from 22 for 2)) = '') 
                                  THEN '0' ELSE trim(substring(no_ppk from 22 for 2)) 
                                  END) ,'0') as integer) = date_part('month', now())
                                AND id_posting = '".$this->session->userdata['logged_in']['npk']."' group by no_ppk ORDER BY no_ppk desc LIMIT 1");
      $this->db->trans_complete();
      return $query->result();
  }

  public function model_list_ppk($param){
    $query = $this->db->query("SELECT * FROM spk.ppk_heading 
                              WHERE kode_pt = '".$param['kode_pt']."'
                              ORDER BY no_ppk");
    return $query->result() ;
  }

  /*new*/
  public function model_proses_ppk($data){
    $this->db->trans_start();
    $now=date('d/m/Y');
    $data['t_head'] = $this->tool_model->getAmount($data['t_head']);
    $data['volume'] = $this->tool_model->getAmount($data['volume']);

    $query1 = $this->db->query("DELETE FROM spk.ppk_heading 
                                WHERE kode_pt = ?
                                AND no_ppk = ?",
                                array($data['site'],
                                $data['no_transaksi']));

    $query2 = $this->db->query("INSERT INTO spk.ppk_heading 
                                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                                array(
                                $data['site'],
                                $data['no_transaksi'],
                                $data['date'],
                                $data['k_kontraktor'],
                                $data['dept'],
                                $data['masa1'],
                                $data['masa2'],
                                $data['l_pekerjaan'],
                                $data['n_proyek'],
                                $data['t_head'],
                                '1',
                                $data['volume'],
                                $data['t_head'],
                                '0',
                                $data['j_kontrak'],
                                $data['k_lokasi_h'],
                                '1',
                                $data['dept'],
                                '2',
                                $this->session->userdata['logged_in']['npk'],
                                NULL,'now()',$data['kode_npk1'],$data['kode_npk2'],$data['kode_npk3'],$data['kode_npk4'],$data['kode_npk5']));

    $query3 = $this->db->query("DELETE FROM spk.ppk_detail 
                                WHERE kode_pt = ?
                                AND no_ppk = ?",
                                array($data['site'],
                                $data['no_transaksi']));

    for($i = 0; $i<count($data['kode']) ; $i++){

      $data['qty'][$i] = $this->tool_model->getAmount($data['qty'][$i]);
      $data['harga'][$i] = $this->tool_model->getAmount($data['harga'][$i]);
      $data['t_detail'][$i] = $this->tool_model->getAmount($data['t_detail'][$i]);
      if(trim($data['tm'][$i]) == 'TBM 1'){
          $tm = '-2';
      }else if(trim($data['tm'][$i]) == 'TBM 2'){
          $tm = '-1';
      }else if(trim($data['tm'][$i]) == 'TBM 3'){
          $tm = '0';
      }else{
        $tm = preg_replace("/[^0-9]/","",$data['tm'][$i]);
        
      }
      $query4 = $this->db->query("INSERT INTO spk.ppk_detail
                                  VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                                  array(
                                  $data['site'],
                                  $data['no_transaksi'],
                                  $data['lokasi'][$i],
                                  '2',
                                  $data['kode'][$i],
                                  '1',
                                  $data['n_pekerjaan'][$i],
                                  $data['satuan'][$i],
                                  $data['harga'][$i],
                                  $data['qty'][$i],
                                  '2',
                                  $data['t_detail'][$i],$now,$data['bulan_tanam'][$i],$data['tahun_tanam'][$i],'now()'));

      $container = $data['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : trans detail ppk | '.
      'data : '.$container;
      $this->master->log($string);
    }

    //insert authorisasi
    $data['site'] = $data['site'];
    $data['modul'] = 'Permohonan Perintah Kerja';
    $data['no_transaksi']  =$data['no_transaksi'];
    $data['url_doc'] = 'spk/cetak_ppk/?nomer-id='.$data['no_transaksi']."&input-site-id=".$data['site'];
    $data['table'] = 'spk.ppk_heading';
    $data['field'] = 'no_ppk';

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
     //end insert authorisasi

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function model_insert_ppk($data,$status){
    $this->db->trans_start();
    $now=date('d/m/Y');
    $data['t_head'] = $this->tool_model->getAmount($data['t_head']);
    $data['volume'] = $this->tool_model->getAmount($data['volume']);

    $query1 = $this->db->query("DELETE FROM spk.ppk_heading 
                                WHERE kode_pt = ?
                                AND no_ppk = ?",
                                array($data['site'],
                                $data['no_transaksi']));

    $query2 = $this->db->query("INSERT INTO spk.ppk_heading 
                                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                                array(
                                $data['site'],
                                $data['no_transaksi'],
                                $data['date'],
                                $data['k_kontraktor'],
                                $data['dept'],
                                $data['masa1'],
                                $data['masa2'],
                                $data['l_pekerjaan'],
                                $data['n_proyek'],
                                $data['t_head'],
                                '1',
                                $data['volume'],
                                $data['t_head'],
                                '0',
                                $data['j_kontrak'],
                                $data['k_lokasi_h'],
                                '1',
                                $data['dept'],
                                '2',
                                $this->session->userdata['logged_in']['npk'],
                                NULL,'now()',$data['kode_npk1'],$data['kode_npk2'],$data['kode_npk3'],$data['kode_npk4'],$data['kode_npk5']));
    
    for($i = 0; $i<count($data['kode']) ; $i++){
      $todelete = "";
      if ($data['kode'][$i] != $data['last_data'][$i]) {
        $todelete = $data['last_data'][$i];
      }else{
        $todelete = $data['kode'][$i];
      }

      $query3 = $this->db->query("DELETE FROM spk.ppk_detail 
                                  WHERE kode_pt = ?
                                  AND no_ppk = ?
                                  AND lokasi = ?
                                  AND jenis_pekerjaan = ?",
                                  array($data['site'],
                                  $data['no_transaksi'],
                                  $data['lokasi'][$i],
                                  $todelete));

      
      $data['qty'][$i] = $this->tool_model->getAmount($data['qty'][$i]);
      $data['harga'][$i] = $this->tool_model->getAmount($data['harga'][$i]);
      $data['t_detail'][$i] = $this->tool_model->getAmount($data['t_detail'][$i]);
      if(trim($data['tm'][$i]) == 'TBM 1'){
          $tm = '-2';
      }else if(trim($data['tm'][$i]) == 'TBM 2'){
          $tm = '-1';
      }else if(trim($data['tm'][$i]) == 'TBM 3'){
          $tm = '0';
      }else{
        
        $tm = preg_replace("/[^0-9]/","",$data['tm'][$i]);
      }
      $query4 = $this->db->query("INSERT INTO spk.ppk_detail
                                  VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                                  array(
                                  $data['site'],
                                  $data['no_transaksi'],
                                  $data['lokasi'][$i],
                                  $tm,
                                  $data['kode'][$i],
                                  '1',
                                  $data['n_pekerjaan'][$i],
                                  $data['satuan'][$i],
                                  $data['harga'][$i],
                                  $data['qty'][$i],
                                  '2',
                                  $data['t_detail'][$i],$now,$data['bulan_tanam'][$i],$data['tahun_tanam'][$i],$this->tool_model->convertNull($data['periode_panen'][$i])));


      $container = $data['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : trans ppk | '.
      'data : '.$container;
      $this->master->log($string);
    }

     //insert authorisasi
    $data['site'] = $data['site'];
    $data['modul'] = 'Permohonan Perintah Kerja';
    $data['no_transaksi']  =$data['no_transaksi'];
    $data['url_doc'] = 'spk/cetak_ppk/?nomer-id='.$data['no_transaksi']."&input-site-id=".$data['site'];
    $data['table'] = 'spk.ppk_heading';
    $data['field'] = 'no_ppk';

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
     //end insert authorisasi

    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function model_update_ppk($param){
    //insert detail & header
    $this->db->trans_start();
    $query1 = $this->db->query("UPDATE spk.ppk_heading 
                                SET status = '1'
                                WHERE kode_pt = ?
                                AND no_ppk = ?",
                                array($param['site'],
                                $param['no_transaksi']));

    $query2 = $this->db->query("UPDATE spk.ppk_detail 
                                SET flag = '1'
                                WHERE kode_pt = ?
                                AND no_ppk = ?",
                                array($param['site'],
                                $param['no_transaksi']));

    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'open key : trans ppk | '.
    'data : '.$param['no_transaksi'];

    //delete approval
    $this->tool_model->delete_approval($param['no_transaksi']);
    //end delete approval

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function model_hapus_ppk($param,$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode']) ; $i++){
      $query1 = $this->db->query("DELETE FROM spk.ppk_detail
                                  WHERE kode_pt = ?
                                  AND no_ppk = ?
                                  AND jenis_pekerjaan = ?
                                  AND lokasi = ?",
                                  array($param['site'],
                                  $param['no_transaksi'],
                                  $param['kode'][$i],
                                  $param['lokasi'][$i]));

      $query2 = $this->db->query("UPDATE spk.ppk_heading
                                  SET nilai_kontrak = nilai_kontrak - ?,
                                  nilai_inti = nilai_inti - ?
                                  WHERE kode_pt = ?
                                  AND no_ppk = ?",
                                  array(
                                  $this->tool_model->getAmount($param['t_detail'][$i]),
                                  $this->tool_model->getAmount($param['t_detail'][$i]),
                                  $param['site'],
                                  $param['no_transaksi']));

      $container = $param['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'hapus : detail trans ppk | '.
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

  public function model_delete_ppk($param,$status){
    $this->db->trans_start();

    $query1 = $this->db->query("DELETE FROM spk.ppk_detail
                                WHERE kode_pt = ?
                                AND no_ppk = ?",
                                array($param['site'],
                                $param['no_transaksi']));

    $query2 = $this->db->query("DELETE FROM spk.ppk_heading
                                WHERE kode_pt = ?
                                AND no_ppk = ?",
                                array($param['site'],
                                $param['no_transaksi']));

    $container = $param['no_transaksi'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'delete : detail trans ppk | '.
    'data : '.$container;
    $this->master->log($string);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function model_trans_ppk_heading($param){
    $where = '';
    if ($param['is_report'] == 'yes') {

      if ($param['no_transaksi'] != '') {
        $where .= " AND a.no_ppk = '".$param['no_transaksi']."'";
      }else {
        $where .= " AND a.tgl_ppk between  '".$param['date1']."' and '".$param['date2']."'";
      }


      if ($param['k_kontraktor'] != '') {
        $where .= " AND a.kode_kontraktor = '".$param['k_kontraktor']."'";
      }



      if ($param['k_lokasi'] != '') {
        $where .= " AND a.kode_lokasi like '%".$param['k_lokasi']."%'";
      }

      if ($param['k_pekerjaan'] != '') {
        $where .= " AND a.kelompok = '%".$param['k_pekerjaan']."%'";
      }

      if ($param['dept'] != '6') {
        $where .= " AND a.kode_department = '".$param['dept']."'";
      }

    }else{
      $where .= " AND a.no_ppk = '".$param['no_transaksi']."'";
    }

    $query = $this->db->query("SELECT a.*, to_char(a.tgl_ppk,'DD/MM/YYYY') as tgl_ppk, to_char(a.tgl_mulai,'DD/MM/YYYY') as tgl_mulai, to_char(a.tgl_akhir,'DD/MM/YYYY') as tgl_akhir, 
                              DATE_PART('day', date(a.tgl_akhir)::timestamp - date(a.tgl_mulai)::timestamp)as hari_kalender,
                              b.nama_kontraktor,
                              (CASE 
                                WHEN a.kode_department = '1' THEN 'TANAMAN' 
                                WHEN a.kode_department = '2' THEN 'TEKNIK'
                                WHEN a.kode_department = '3' THEN 'UMUM'
                                WHEN a.kode_department = '4' THEN 'PABRIK'
                                ELSE 'CSR' 
                              END) AS nama_dept,
                              COALESCE(NULLIF(a.nama_proyek,''),'-') as nama_proyek,
                              c.nama_pt,d.nama as nama_npk1,e.nama as nama_npk2,f.nama as nama_npk3,g.nama as nama_npk4,h.nama as nama_npk5,
                              i.nama_organisasi as jabatan1,j.nama_organisasi as jabatan2,k.nama_organisasi as jabatan3,l.nama_organisasi as jabatan4,m.nama_organisasi as jabatan5,
                              n.id_approval as id_approval1,o.id_approval as id_approval2,p.id_approval as id_approval3,q.id_approval as id_approval4,r.id_approval as id_approval5,
                              to_char(n.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(o.tgl_approval,'DD/MM/YYYY') as tgl_approval2,to_char(p.tgl_approval,'DD/MM/YYYY') as tgl_approval3,
                              to_char(q.tgl_approval,'DD/MM/YYYY') as tgl_approval4,to_char(r.tgl_approval,'DD/MM/YYYY') as tgl_approval5
                              FROM spk.ppk_heading a 
                              INNER JOIN spk.master_kontraktor b ON a.kode_pt = b.kode_pt AND a.kode_kontraktor = b.kode_kontraktor
                              INNER JOIN accounting.tperusahaan c ON a.kode_pt = c.kode_pt 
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
                              left join approval n on n.no_transaksi=a.no_ppk and n.no_npk=a.kode_npk1
                              left join approval o on o.no_transaksi=a.no_ppk and o.no_npk=a.kode_npk2
                              left join approval p on p.no_transaksi=a.no_ppk and p.no_npk=a.kode_npk3
                              left join approval q on q.no_transaksi=a.no_ppk and q.no_npk=a.kode_npk4
                              left join approval r on r.no_transaksi=a.no_ppk and r.no_npk=a.kode_npk5
                              
                              WHERE a.kode_pt = '".$param['site_id']."' ".$where);
    return $query->result() ;
  }

  public function model_trans_ppk_detail($param){
    $where = '';
    if ($param['is_report'] == 'yes') {

      if ($param['no_transaksi'] != '') {
        $where .= " AND b.no_ppk = '".$param['no_transaksi']."'";
      }else {
        $where .= " AND b.tgl_ppk between  '".$param['date1']."' and '".$param['date2']."'";
      }

      if ($param['k_kontraktor'] != '') {
        $where .= " AND b.kode_kontraktor = '".$param['k_kontraktor']."'";
      }

      if ($param['k_lokasi'] != '') {
        $where .= " AND b.kode_lokasi like '%".$param['k_lokasi']."%'";
      }

      if ($param['k_pekerjaan'] != '') {
        $where .= " AND b.kelompok = '%".$param['k_pekerjaan']."%'";
      }

      if ($param['dept'] != '6') {
        $where .= " AND b.kode_department = '".$param['dept']."'";
      }

      if ($param['report'] == '1') {

        $query = $this->db->query("SELECT b.kode_pt,
                              b.no_ppk,
                              to_char(b.tgl_ppk,'DD/MM/YYYY') as tgl_ppk,
                              b.kode_kontraktor,
                              c.nama_kontraktor,
                              to_char(b.tgl_mulai,'DD/MM/YYYY') as tgl_mulai,
                              to_char(b.tgl_akhir,'DD/MM/YYYY') as tgl_akhir,
                              b.nilai_inti,
                              b.nilai_plasma,
                              b.nilai_kontrak,
                              COALESCE(NULLIF(b.nama_proyek,''),'-') as nama_proyek
                              FROM spk.ppk_heading b
                              LEFT JOIN spk.master_kontraktor c ON b.kode_pt = c.kode_pt AND b.kode_kontraktor = c.kode_kontraktor 
                              WHERE b.kode_pt = '".$param['site_id']."' ".$where);
      }else{
        $query = $this->db->query("SELECT a.kode_pt,
                              a.no_ppk,
                              a.lokasi,
                              a.jenis_pekerjaan,
                              a.nama_pekerjaan,
                              a.satuan,
                              a.harga,
                              a.quantity,
                              a.flag,
                              a.harga_total,
                              to_char(b.tgl_ppk,'DD/MM/YYYY') as tgl_ppk,
                              b.kode_kontraktor,
                              c.nama_kontraktor,
                              to_char(b.tgl_mulai,'DD/MM/YYYY') as tgl_mulai,
                              to_char(b.tgl_akhir,'DD/MM/YYYY') as tgl_akhir,
                              a.tm,to_char(a.periode_panen,'DD/MM/YYYY') as periode_panen,
                              a.bulan_tanam,a.tahun_tanam
                              FROM spk.ppk_detail a
                              INNER JOIN spk.ppk_heading b ON a.kode_pt = b.kode_pt AND a.no_ppk = b.no_ppk
                              LEFT JOIN spk.master_kontraktor c ON b.kode_pt = c.kode_pt AND b.kode_kontraktor = c.kode_kontraktor 
                              WHERE a.kode_pt = '".$param['site_id']."' ".$where);
      }
    }else{
      
      $where .= " AND a.no_ppk = '".$param['no_transaksi']."'";
      $query = $this->db->query("SELECT a.kode_pt,
                              a.no_ppk,
                              a.lokasi,
                              a.jenis_pekerjaan,
                              a.nama_pekerjaan,
                              a.satuan,
                              a.harga,
                              a.quantity,
                              a.flag,
                              a.harga_total,
                              a.tm,to_char(a.periode_panen,'DD/MM/YYYY') as periode_panen,a.bulan_tanam,a.tahun_tanam
                              FROM spk.ppk_detail a
                              WHERE a.kode_pt = '".$param['site_id']."' ".$where);
    }
    return $query->result() ;
  }


  /*pragma mark tahk*/
  public function list_tahk($data,$limit ='', $offset ='',$filter = 'and') {


        $where = "";
        $limitOffset = "";
        
        if(isset($data['search']) && $data['search'] != ''){
            $where .= " and (upper(b.nama_pt) like '%".$data['search'] ."%'";
            $where .= " or upper(a.no_tahk) like'%".$data['search'] ."%')";  
        }

        if (isset($data['kode_pt']) && $data['kode_pt'] != ""){
              $where .= " and upper(a.kode_pt) = '".$data['kode_pt'] ."' "; 
            
        }
        if (isset($data['nama_pt']) &&  $data['nama_pt'] != ""){
            $where .= " and upper(b.nama_pt) = '".$data['nama_pt'] ."' ";
        }

        if (isset($data['no_tahk']) &&  $data['no_tahk'] != ""){
            $where .= " and upper(a.no_tahk) = '".$data['no_tahk'] ."' ";
        }

        if (isset($data['open_posting']) &&  $data['open_posting'] != ""){
            $where .= " and a.tgl_posting_jurnal is  null";
        }

        if (isset($data['open']) &&  $data['open'] != ""){
            $where .= " and a.tgl_posting is  null";
        }
        if ($filter == 'or'){
       
         if($this->session->userdata('is_admin') =='t'){
            $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
            $where .= " and a.kode_pt in (".$arrayTxt.")";
          }else{
            $where .=" and trim(a.id_posting) = '".$this->session->userdata['logged_in']['npk']."'";
          }
        }
        if (($limit !='') || ($offset != '')){
          $limitOffset .="limit ".$limit." offset ".$offset;
        }


        $query = $this->db->query("select a.kode_pt,a.no_tahk,b.nama_pt,
                to_char(a.tgl_tahk,'DD/MM/YYYY') as tgl_tahk,
                c.jenis_kontrak,
                to_char(c.tgl_kontrak,'DD/MM/YYYY') as tgl_kontrak,c.kode_department,d.nama_lokasi as nama_dept,
                c.no_ppk,
                to_char(c.tgl_mulai,'DD/MM/YYYY') as tgl_mulai ,
                to_char(c.tgl_akhir,'DD/MM/YYYY') as tgl_akhir,c.kode_kontraktor,e.nama_kontraktor,
                c.nama_proyek,a.nilai_total,a.flag ,a.lokasi_pekerjaan,c.kode_lokasi,a.no_kontrak,
                a.kode_npk1,a.kode_npk2,a.kode_npk3,a.kode_npk4,f.nama as nama_npk1,g.nama as nama_npk2,h.nama as nama_npk3,i.nama as nama_npk4
                from spk.tahk_heading a
              left join accounting.tperusahaan b on a.kode_pt=b.kode_pt   
                left join spk.kontrak_heading c on a.no_kontrak=c.no_kontrak       
                left join setup_lokasi d on c.kode_department=d.kode_lokasi
                left join spk.master_kontraktor e on e.kode_pt=c.kode_pt 
                and e.kode_kontraktor=c.kode_kontraktor  
                left join payroll.master_biodata f on a.kode_npk1=f.no_npk
                left join payroll.master_biodata g on a.kode_npk2=g.no_npk  
                left join payroll.master_biodata h on a.kode_npk3=h.no_npk
                left join payroll.master_biodata i on a.kode_npk4=i.no_npk          
                where 1=1
                ".$where."  ORDER BY a.insert_date desc ".$limitOffset);

        if ($query->num_rows() > 0) {
          return $query->result() ;
        }
        else{ 
          return false;
        }
  } 

  public function model_last_tahk($data){
    $this->db->trans_start();
    $query = $this->db->query("SELECT (CASE 
                                          WHEN (trim(substring(no_tahk from 1 for 3)) IS NULL 
                                            OR trim(substring(no_tahk from 1 for 3)) = '') 
                                          THEN '0' ELSE trim(substring(no_tahk from 1 for 3)) 
                                        END) AS no_akhir
                                FROM spk.tahk_heading
                                WHERE trim(substring(no_tahk from 5 for 5)) = '".$data['kode_pt']."'
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_tahk from 26 for 4)) IS NULL OR trim(substring(no_tahk from 26 for 4)) = '') 
                                  THEN '0' ELSE trim(substring(no_tahk from 26 for 4)) 
                                  END) ,'0') as integer) = date_part('year', now())
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_tahk from 23 for 2)) IS NULL OR trim(substring(no_tahk from 23 for 2)) = '') 
                                  THEN '0' ELSE trim(substring(no_tahk from 23 for 2)) 
                                  END) ,'0') as integer) = date_part('month', now())
                                AND id_posting = '".$this->session->userdata['logged_in']['npk']."' group by no_tahk ORDER BY no_tahk desc LIMIT 1
                                  ");
    $this->db->trans_complete();
    return $query->result();
  }

  public function list_ppk_detail_for_tahk($data) {
      $where = "";
      if (isset($data['no_ppk']) && $data['no_ppk'] != '') {
        $where .= "AND a.no_ppk = '".$data['no_ppk']."'";
      }      

      $query = $this->db->query(" SELECT a.jenis_pekerjaan, 
                                       a.nama_pekerjaan, 
                                       a.lokasi, 
                                       a.satuan, 
                                       a.quantity                                                         AS 
                                       jumlah_ppk, 
                                       (COALESCE(d.jumlah, 0) +  COALESCE(h.jumlah, 0) )                  AS 
                                       jumlah_trans, 
                                       ( a.quantity - (COALESCE(d.jumlah, 0) +  COALESCE(h.jumlah, 0)) )                             AS 
                                       jumlah_sisa, 
                                       a.harga, 
                                       (COALESCE(d.jumlah, 0) +  COALESCE(h.jumlah, 0) )    *a.harga                            AS 
                                       nilai_trans, 
                                       ( a.quantity - (COALESCE(d.jumlah, 0) +  COALESCE(h.jumlah, 0))  )  * a.harga  AS 
                                       nilai_sisa, 
                                       a.tm, 
                                       a.bulan_tanam, 
                                       a.tahun_tanam, 
                                       To_char(a.periode_panen, 'DD/MM/YYYY')                             AS 
                                       periode_panen 
                                FROM   spk.ppk_detail a 
                                       LEFT JOIN (SELECT b.no_ppk, 
                                                         Sum(c.inti_qtybulan_ini) AS jumlah, 
                                                         c.jenis_pekerjaan, 
                                                         c.lokasi 
                                                  FROM   spk.tahk_heading b 
                                                         LEFT JOIN spk.tahk_detail c 
                                                                ON b.no_tahk = c.no_tahk 
                                                  GROUP  BY c.jenis_pekerjaan, 
                                                            b.no_ppk, 
                                                            c.lokasi) d 
                                              ON d.no_ppk = a.no_ppk 
                                                 AND d.jenis_pekerjaan = a.jenis_pekerjaan 
                                                 AND d.lokasi = a.lokasi 
                                  left join spk.kontrak_heading e on a.no_ppk=e.no_ppk and a.kode_pt=e.kode_pt
                                  LEFT JOIN (SELECT f.no_kontrak, 
                                                         Sum(g.inti_qtybulan_ini) AS jumlah, 
                                                         g.jenis_pekerjaan, 
                                                         g.lokasi 
                                                  FROM   spk.bapp_heading f 
                                                         LEFT JOIN spk.bapp_detail g 
                                                                ON f.no_bapp = g.no_bapp 
                                                                /*ciri tidak melalui tahk */
                                                          where f.kode_npk1 is null and f.kode_npk2 is null and f.kode_npk3 is null and f.kode_npk4 is null and f.kode_npk5 is null and f.kode_npk6 is null 
                                                  GROUP  BY g.jenis_pekerjaan, 
                                                            f.no_kontrak, 
                                                            g.lokasi) h 
                                              ON e.no_kontrak = h.no_kontrak
                                                 AND h.jenis_pekerjaan = a.jenis_pekerjaan 
                                                 AND h.lokasi = a.lokasi  
  
                                  where 1=1 ".$where);
      if ($query->num_rows() > 0) {
        return $query->result() ;
      }
      else{
        return false;
      }
    }

    public function insert_tahk($data,$dataDetail){
      $this->db->trans_start();

      $sync= $data['sync'];
      if ($sync >= 0){
        $awal=$sync;
        $akhir=$sync;
      }else{
        $awal=0;
        $akhir=count($dataDetail['activity']) - 1;
      }
      $this->db->query("delete from spk.tahk_heading where no_tahk='".$data['no_tahk']."'" );
       $this->db->query("insert into spk.tahk_heading 
                        (kode_pt,no_tahk,tgl_tahk,no_kontrak,no_ppk,lokasi_pekerjaan,nilai_total,flag,
                          status,nilai_inti,nilai_plasma,afdeling,id_posting,tgl_posting,
                          insert_date,kode_npk1,kode_npk2,kode_npk3) values
                        ('".$data['kode_pt']."','".$data['no_tahk']."','".$data['tanggal_tahk']."',
                          '".$data['no_kontrak']."','".$data['no_ppk']."',
                          '".$data['lokasi_pekerjaan']."',".$data['grandTotal'].",'2',
                          '1',".$data['grandTotal'].",0,
                          '-','".$this->session->userdata['logged_in']['npk']."',null,
                          now(),'".$data['no_npk1']."','".$data['no_npk2']."','".$data['no_npk3']."')");
       $grandTotal = 0;
      for ($i = $awal ; $i <= $akhir ; $i++  ){
        $kode_activity =  str_replace('-','',$dataDetail['activity'][$i]);
        $last_kode_activity = str_replace('-','',$dataDetail['hid_activity'][$i]);
        $harga = str_replace('.','',$dataDetail['harga'][$i]);
        
        $subtotal = $this->tool_model->getAmount($dataDetail['subtotal'][$i]);
        $grandTotal += floatval($subtotal);
        $harga_tahk = str_replace('.','',$dataDetail['harga_tahk'][$i]);
        $harga_sisa = str_replace('.','',$dataDetail['harga_sisa'][$i]);
        if(trim($dataDetail['tm'][$i]) == 'TBM 1'){
          $tm = '-2';
        }else if(trim($dataDetail['tm'][$i]) == 'TBM 2'){
            $tm = '-1';
        }else if(trim($dataDetail['tm'][$i]) == 'TBM 3'){
            $tm = '0';
        }else{
          
          $tm = preg_replace("/[^0-9]/","",$dataDetail['tm'][$i]);
        }

        if(trim($dataDetail['hid_tm'][$i]) == 'TBM 1'){
          $hid_tm = '-2';
        }else if(trim($dataDetail['hid_tm'][$i]) == 'TBM 2'){
            $hid_tm = '-1';
        }else if(trim($dataDetail['hid_tm'][$i]) == 'TBM 3'){
            $hid_tm = '0';
        }else{
          
          $hid_tm = preg_replace("/[^0-9]/","",$dataDetail['hid_tm'][$i]);
        }
        if ($kode_activity != ''){     
          $this->db->query("delete from spk.tahk_detail where no_tahk='".$data['no_tahk']."' 
                            and jenis_pekerjaan='".$last_kode_activity."' 
                            and lokasi='".$dataDetail['hid_lokasi'][$i]."' and  tm='".$hid_tm."'" );
          $this->db->query("insert into spk.tahk_detail
                          (kode_pt,no_tahk,jenis_pekerjaan,status,lokasi,nama_pekerjaan,satuan,
                            harga,inti_qtybulan_ini,plasma_qtybulan_ini,qty_sdbulan_ini,
                            qty_sisa_sdbulan_ini,bulan_ini,sd_bulan_ini,sisa_sd_bulan_ini,flag,
                            insert_date,tm,bulan_tanam,tahun_tanam,periode_panen)
                          values
                          ('".$data['kode_pt']."','".$data['no_tahk']."','".$kode_activity."',
                            '1',
                            '".$dataDetail['lokasi'][$i]."',
                            '".$dataDetail['nama_pekerjaan'][$i]."',
                            '".$this->tool_model->save($dataDetail['satuan'][$i])."',
                            ".$this->tool_model->getAmount($harga).",
                            ".$this->tool_model->getAmount($dataDetail['jumlah'][$i]).",
                            0,
                            ".$this->tool_model->getAmount($dataDetail['jumlah_tahk'][$i]).",
                            ".$this->tool_model->getAmount($dataDetail['jumlah_sisa'][$i]).",
                            ".$this->tool_model->getAmount($subtotal).",
                            ".$this->tool_model->getAmount($harga_tahk).",
                            ".$this->tool_model->getAmount($harga_sisa)."
                            ,'2',now(),'".$tm."','".$dataDetail['bulan_tanam'][$i]."','".$dataDetail['tahun_tanam'][$i]."',".$this->tool_model->convertNull($dataDetail['periode_panen'][$i]).")");
        }
      }

      $this->db->query("update spk.tahk_heading  set nilai_total=".$grandTotal." , nilai_inti=".$grandTotal." where no_tahk='".$data['no_tahk']."'");

      //insert authorisasi
        $data['site'] = $data['kode_pt'];
        $data['modul'] = 'Transaksi Aktifitas Harian Kontraktor';
        $data['no_transaksi']  =$data['no_tahk'];
        $data['url_doc'] = 'spk/cetak_tahk/'.str_replace('/','_',$data['no_tahk']);
        $data['table'] = 'spk.tahk_heading';
        $data['field'] = 'no_tahk';

        $tingkat=1;
        $this->db->query("delete from approval where no_transaksi='".$data['no_tahk']."'");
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
           $data['send'] = 'true';
          $this->tool_model->add_approval($data);
        }
        // if(trim($data['no_npk4']) !=''){

        //   $data['no_npk']=$data['no_npk4'];
        //   $data['tingkat']=$tingkat++;
        //   $this->tool_model->add_approval($data);
        // }

      //end insert authorisasi

      // update flag spk dan approval
      $query5 = $this->db->query("SELECT jenis_pekerjaan,quantity as jumlah 
                                FROM spk.kontrak_detail
                                WHERE kode_pt = '".$data['kode_pt']."' 
                                AND no_kontrak = '".$data['no_kontrak']."'");

      $counter = 0;
      $checker = $query5->num_rows();

      foreach ($query5->result() as $row5){
        $query6 = $this->db->query("SELECT COALESCE(sum(a.inti_qtybulan_ini),0) as jumlah
                                  FROM spk.tahk_detail a
                                  left join spk.tahk_heading b on a.no_tahk=b.no_tahk
                                  WHERE a.kode_pt = '".$data['kode_pt']."'
                                  AND b.no_kontrak = '".$data['no_kontrak']."'
                                  AND a.jenis_pekerjaan = '".$row5->jenis_pekerjaan."'");
        if (floatval($query6->row('jumlah')) >=  floatval($row5->jumlah)) {
          $counter += 1;
        }
      }

      if ($counter == $checker) {
        $this->db->query("update spk.kontrak_heading set tgl_posting =now() where no_kontrak='".$data['no_kontrak']."' ");
       

      }

      //
      $this->db->query("update approval set tgl_posting =now() where no_transaksi='".$data['no_kontrak']."' ");

      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
         $this->master->log('Tambah Transaksi Aktifitas Harian Kontraktor');
        return true;
      }
   }

   public function get_tahk_detail($data){
    $no_tahk =str_replace('_','/',$data['no_tahk']);
    $query = $this->db->query("SELECT a.*,a.flag as flagdetail , b.no_ppk,c.quantity as jumlah_ppk ,to_char(a.periode_panen,'DD/MM/YYYY') as periode_panen,b.is_approved
                              FROM spk.tahk_detail a 
                              left join spk.tahk_heading b on a.no_tahk=b.no_tahk 
                              left join spk.ppk_detail c on b.no_ppk=c.no_ppk 
                              and a.jenis_pekerjaan=c.jenis_pekerjaan and a.lokasi=c.lokasi 
                              WHERE a.no_tahk = '".$no_tahk."'");

    return $query->result();
  }
  public function update_tahk_flag($no_tahk){
    $this->db->trans_start();
    $this->db->query("update spk.tahk_heading set flag='1' where no_tahk='".$no_tahk."' ");
    $this->db->query("update spk.tahk_detail set flag='1' where no_tahk='".$no_tahk."' ");
    //delete approval
    $this->tool_model->delete_approval($no_tahk);
    //end delete approval
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('batal Simpan Transaksi Aktifitas harian kontraktor');
      return true;
    }
  }

  public function tahk_detail_delete($data){
    $this->db->trans_start();
    $where="";
    // if(isset($data['no_tahk']) && $data['no_tahk'] !=''){
    //   if (strlen($where) == 0){
    //     $where .=' where ';
    //   }else{
    //     $where .=' and ';
    //   }
    //   $where .="no_tahk='".$data['no_tahk']."'";
    // }
    // if(isset($data['kode_activity']) && $data['kode_activity'] !=''){
    //   if (strlen($where) == 0){
    //     $where .=' where ';
    //   }else{
    //     $where .=' and ';
    //   }
    //   $where .="jenis_pekerjaan='".$data['kode_activity']."'";
    // }
    // if(isset($data['kode_lokasi']) && $data['kode_lokasi'] !=''){
    //   if (strlen($where) == 0){
    //     $where .=' where ';
    //   }else{
    //     $where .=' and ';
    //   }
    //   $where .="lokasi='".$data['kode_lokasi']."'";
    // }

    $this->db->query("delete from spk.tahk_detail where no_tahk='".$data['no_tahk']."' and jenis_pekerjaan='".$data['kode_activity']."' and lokasi='".$data['kode_lokasi']."'");
  
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {

      return false;
    }else{
      return true;
       $this->master->log("delete detail transaksi aktifitas harian kontraktor where no_tahk='".$data['no_tahk']."' and jenis_pekerjaan='".$data['kode_activity']."' and lokasi='".$data['kode_lokasi']."'");
      
    }
  }
  public function tahkDelete($data){
      $no_tahk = $data['no_tahk'];
      $this->db->trans_start();
      $this->db->query("delete from spk.tahk_heading where no_tahk='".$no_tahk."'");
      $this->db->query("delete from spk.tahk_detail where no_tahk='".$no_tahk."'");
      //cek masih ada tahk dengan no kontrak tsb atau tidak
      $sql = $this->db->query("select no_tahk from spk.tahk_heading where no_kontrak='".$data['no_kontrak']."'");
      if($sql->num_rows() == 0){
           // update flag kontrak dan approval
          $this->db->query("update spk.kontrak_heading set tgl_posting = null where no_kontrak='".$data['no_kontrak']."' ");
          $this->db->query("update approval set tgl_posting = null where no_transaksi='".$data['no_kontrak']."' ");
      }
     
      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
         $this->master->log('delete transaksi aktifitas harian kontraktor');
        return true;
      }
  }
   public function list_bahp($data,$limit ='', $offset ='',$filter = 'and') {


        $where = "";
        $limitOffset = "";
        
        if(isset($data['search']) && $data['search'] != ''){
            $where .= " and (upper(b.nama_pt) like '%".$data['search'] ."%'";
            $where .= " or upper(a.no_bapp) like'%".$data['search'] ."%')";  
        }

        if (isset($data['kode_pt']) && $data['kode_pt'] != ""){
          $where .= " and upper(a.kode_pt) = '".$data['kode_pt'] ."' "; 
        }

        if (isset($data['nama_pt']) &&  $data['nama_pt'] != ""){
              $where .= " and upper(b.nama_pt) = '".$data['nama_pt'] ."' ";
        }

        if (isset($data['no_bahp']) &&  $data['no_bahp'] != ""){
            $where .= " and upper(a.no_bapp) = '".$data['no_bahp'] ."' ";
        }

        if (isset($data['open']) && $data['open'] != ""){
           $where .= " and date(a.tgl_posting) IS NULL "; 
        }

        if (isset($data['approved']) && $data['approved'] != ""){
           $where .= " and a.is_approved='t'"; 
        }

        if (isset($data['open_retensi']) && $data['open_retensi'] != ""){
            $where .= " and date(a.tgl_posting_retensi) IS NULL "; 
        }

        if ($filter == 'or'){       
           if($this->session->userdata('is_admin') =='t'){
            $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
            $where .= " and a.kode_pt in (".$arrayTxt.")";
          }else{
            $where .=" and a.id_posting = '".$this->session->userdata['logged_in']['npk']."'";
          }
        }
        if (($limit !='') || ($offset != '')){
          $limitOffset .="limit ".$limit." offset ".$offset;
        }


        $query = $this->db->query("select a.no_bapp,b.nama_pt,a.kode_pt,
                to_char(a.tgl_bapp,'DD/MM/YYYY') as tgl_bapp,
                c.jenis_kontrak,
                to_char(c.tgl_kontrak,'DD/MM/YYYY') as tgl_kontrak,c.kode_department,d.nama_lokasi as nama_dept,
                c.no_ppk,
                to_char(c.tgl_mulai,'DD/MM/YYYY') as tgl_mulai ,
                to_char(c.tgl_akhir,'DD/MM/YYYY') as tgl_akhir,
                to_char(a.tgl_mulai,'DD/MM/YYYY') as tgl_mulaibahp ,
                to_char(a.tgl_akhir,'DD/MM/YYYY') as tgl_akhirbahp,
                c.kode_kontraktor,e.nama_kontraktor,
                c.nama_proyek,a.nilai_total,a.flag ,a.lokasi_pekerjaan,c.kode_lokasi,a.no_kontrak,coalesce(a.nilai_total_retensi,0) as nilai_total_retensi ,coalesce(c.persen_retensi,0) as persen_retensi,coalesce(c.lama_retensi,0) as lama_retensi,
                a.kode_npk1,a.kode_npk2,a.kode_npk3,a.kode_npk4,a.kode_npk5,a.kode_npk6,f.nama as nama_npk1,g.nama as nama_npk2,h.nama as nama_npk3,i.nama as nama_npk4,j.nama as nama_npk5,k.nama as nama_npk6,
                coalesce(a.uang_muka,0) as  uang_muka, coalesce(a.grand_total,0) as grand_total,coalesce(c.persen_retensi,0) as persen_retensi
                from spk.bapp_heading a
                left join accounting.tperusahaan b on a.kode_pt=b.kode_pt 
                 left join spk.kontrak_heading c on a.no_kontrak=c.no_kontrak       
                left join setup_lokasi d on c.kode_department=d.kode_lokasi
                left join spk.master_kontraktor e on e.kode_pt=c.kode_pt 
                and e.kode_kontraktor=c.kode_kontraktor 
                left join payroll.master_biodata f on a.kode_npk1=f.no_npk
                left join payroll.master_biodata g on a.kode_npk2=g.no_npk  
                left join payroll.master_biodata h on a.kode_npk3=h.no_npk
                left join payroll.master_biodata i on a.kode_npk4=i.no_npk 
                left join payroll.master_biodata j on a.kode_npk5=j.no_npk
                left join payroll.master_biodata k on a.kode_npk6=k.no_npk 
                where 1=1
                ".$where."  ORDER BY a.insert_date desc ".$limitOffset);

        if ($query->num_rows() > 0) {
          return $query->result() ;
        }
        else{ 
          return false;
        }
  } 
   

  //pragma mark spk
  public function model_list_spk($param){
    $where ="";
    if (isset($param['kode_pt']) && $param['kode_pt'] != '') {
      $where .= "AND kode_pt = '".$param['kode_pt']."'";
    }  

    if (isset($param['n_ppk']) && $param['n_ppk'] != '') {
      $where .= "AND no_ppk = '".$param['n_ppk']."'";
    }  

    $query = $this->db->query("SELECT * FROM spk.kontrak_heading 
                              WHERE 1=1 ".$where."
                              ORDER BY no_kontrak");
    return $query->result() ;
  }

  public function model_trans_spk_heading($param){
    $where = '';
    if ($param['n_spk'] != '') {
      $where .= " AND a.no_kontrak = '".$param['n_spk']."'";
    }

    if ($param['n_ppk'] != '') {
      $where .= " AND a.no_ppk = '".$param['n_ppk']."'";
    }

    if ($param['date1'] != '' && $param['date2'] != '' && $param['n_spk'] == '' && $param['n_ppk'] == '' ) {
      $where .= " AND (date(a.tgl_mulai) >=  '".$param['date1']."' AND date(a.tgl_akhir) <= '".$param['date2']."')";
    }

    if ($param['k_kontraktor'] != '') {
      $where .= " AND a.kode_kontraktor = '".$param['k_kontraktor']."'";
    }

    if ($param['k_pekerjaan'] != '') {
      $where .= " AND a.kelompok = '%".$param['k_pekerjaan']."%'";
    }

    if ($param['k_lokasi'] != '3') {
      $where .= " AND a.status_kontrak = '".$param['k_lokasi']."'";
    }

    if ($param['dept'] != '6') {
      $where .= " AND a.kode_department = '".$param['dept']."'";
    }

    if ($param['lokasiKontrak'] != '') {
      if ($param['lokasiKontrak'] == '1') {
        $where .= " AND a.nilai_inti  > 10000000 ";
      }else{
        $where .= " AND a.nilai_inti  <= 10000000 ";
      }
      
    }
    $query = $this->db->query("SELECT a.*, date(a.tgl_kontrak) as tgl_kontrak, date(a.tgl_mulai) as tgl_mulai, date(a.tgl_akhir) as tgl_akhir, 
                              DATE_PART('day', date(a.tgl_akhir)::timestamp - date(a.tgl_mulai)::timestamp)as hari_kalender,
                              b.nama_kontraktor,
                              (CASE 
                                WHEN a.kode_department = '1' THEN 'TANAMAN' 
                                WHEN a.kode_department = '2' THEN 'TEKNIK'
                                WHEN a.kode_department = '3' THEN 'UMUM'
                                WHEN a.kode_department = '4' THEN 'PABRIK'
                                ELSE 'CSR' 
                              END) AS nama_dept,
                              c.nama_pt,
                              COALESCE(NULLIF(a.nama_proyek,''),'-') as nama_proyek
                              FROM spk.kontrak_heading a 
                              INNER JOIN spk.master_kontraktor b ON a.kode_pt = b.kode_pt AND a.kode_kontraktor = b.kode_kontraktor
                              INNER JOIN accounting.tperusahaan c ON a.kode_pt = c.kode_pt 
                              WHERE a.kode_pt = '".$param['site_id']."' ".$where);
    return $query->result() ;
  }

  public function model_trans_spk_detail($param){
    $where = '';
    if ($param['n_spk'] != '') {
      $where .= " AND b.no_kontrak = '".$param['n_spk']."'";
    }

    if ($param['n_ppk'] != '') {
      $where .= " AND b.no_ppk = '".$param['n_ppk']."'";
    }

    if ($param['date1'] != '' && $param['date2'] != '' && $param['n_spk'] == '' && $param['n_ppk'] == '') {
      $where .= " AND (date(b.tgl_mulai) >=  '".$param['date1']."' AND date(b.tgl_akhir) <= '".$param['date2']."')";
    }

    if ($param['k_kontraktor'] != '') {
      $where .= " AND b.kode_kontraktor = '".$param['k_kontraktor']."'";
    }

    if ($param['k_lokasi'] != '3') {
      $where .= " AND b.status_kontrak = '".$param['k_lokasi']."'";
    }

    if ($param['k_pekerjaan'] != '') {
      $where .= " AND b.kelompok = '%".$param['k_pekerjaan']."%'";
    }

    if ($param['dept'] != '6') {
      $where .= " AND b.kode_department = '".$param['dept']."'";
    }

    if ($param['lokasiKontrak'] != '') {
      if ($param['lokasiKontrak'] == '1') {
        $where .= " AND b.nilai_inti  > 10000000 ";
      }else{
        $where .= " AND b.nilai_inti  <= 10000000 ";
      }
      
    }

    if ($param['r_retensi'] != '') {
       if ($param['r_retensi'] == '1') {
          $where .= " AND b.tgl_posting_retensi is null ";
       } else {
          $where .= " AND b.tgl_posting_retensi is not null ";
       }
    }

    if ($param['report'] == '1') {

      $query = $this->db->query("SELECT b.kode_pt,
                            b.no_kontrak,
                            to_char(b.tgl_kontrak,'DD/MM/YYYY') as tgl_kontrak,
                            b.kode_kontraktor,
                            c.nama_kontraktor,
                            to_char(b.tgl_mulai,'DD/MM/YYYY') as tgl_mulai,
                            to_char(b.tgl_akhir,'DD/MM/YYYY') as tgl_akhir,
                            b.nilai_inti,
                            b.nilai_plasma,
                            b.nilai_kontrak,
                            COALESCE(NULLIF(b.nama_proyek,''),'-') as nama_proyek
                            FROM spk.kontrak_heading b
                            LEFT JOIN spk.master_kontraktor c ON b.kode_pt = c.kode_pt AND b.kode_kontraktor = c.kode_kontraktor 
                            WHERE b.kode_pt = '".$param['site_id']."' ".$where);
    }else if ($param['report'] == '4') {
      $query = $this->db->query("SELECT b.kode_pt,
                            b.no_kontrak,
                            to_char(b.tgl_kontrak,'DD/MM/YYYY') as tgl_kontrak,
                            b.kode_kontraktor,
                            c.nama_kontraktor,
                            to_char(b.tgl_mulai,'DD/MM/YYYY') as tgl_mulai,
                            to_char(b.tgl_akhir,'DD/MM/YYYY') as tgl_akhir,
                            COALESCE(NULLIF(b.nama_proyek,''),'-') as nama_proyek,
                            d.no_retensi,d.tgl_retensi,COALESCE(d.total_bahp,0) as total_bahp,COALESCE(d.total_retensi,0) as total_retensi
                            FROM spk.kontrak_heading b
                            LEFT JOIN spk.master_kontraktor c ON b.kode_pt = c.kode_pt AND b.kode_kontraktor = c.kode_kontraktor
                            LEFT JOIN spk.retensi_heading d ON b.kode_pt = d.kode_pt AND b.no_kontrak = d.no_kontrak
                            WHERE b.kode_pt = '".$param['site_id']."' ".$where);
    }else{
      $query = $this->db->query("SELECT a.kode_pt,
                            a.no_kontrak,
                            a.jenis_pekerjaan,
                            a.nama_pekerjaan,
                            a.satuan,
                            a.harga,
                            a.quantity,
                            a.flag,
                            a.harga_total,
                            b.nilai_inti,
                            b.nilai_plasma,
                            b.nilai_kontrak,
                            to_char(b.tgl_kontrak,'DD/MM/YYYY') as tgl_kontrak,
                            b.kode_kontraktor,
                            c.nama_kontraktor,
                            to_char(b.tgl_mulai,'DD/MM/YYYY') as tgl_mulai,
                            to_char(b.tgl_akhir,'DD/MM/YYYY') as tgl_akhir,
                            COALESCE(NULLIF(b.nama_proyek,''),'-') as nama_proyek,
                            (CASE 
                                WHEN b.status_kebun = '1' THEN 'INTI' 
                                WHEN b.status_kebun = '2' THEN 'PLASMA'
                                ELSE 'CSR' 
                              END) AS status_kebun
                            FROM spk.kontrak_detail a
                            INNER JOIN spk.kontrak_heading b ON a.kode_pt = b.kode_pt AND a.no_kontrak = b.no_kontrak
                            LEFT JOIN spk.master_kontraktor c ON b.kode_pt = c.kode_pt AND b.kode_kontraktor = c.kode_kontraktor 
                            WHERE a.kode_pt = '".$param['site_id']."' ".$where);
    }
    return $query->result() ;
  }

  public function get_spk_detail($data){
    $no_kontrak= str_replace('_','/',$data['no_kontrak']);
    $query = $this->db->query("SELECT a.*,a.flag as flagdetail
                              FROM spk.kontrak_detail a
                              WHERE no_kontrak = '".$no_kontrak."'");

    return $query->result();
  }

  public function update_spk_flag($no_kontrak){
    $this->db->trans_start();
    $this->db->query("update spk.kontrak_heading set flag='1' where no_kontrak='".$no_kontrak."' ");
    $this->db->query("update spk.kontrak_detail set flag='1' where no_kontrak='".$no_kontrak."' ");
    //delete approval
    $this->tool_model->delete_approval($no_kontrak);
    //end delete approval
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('batal Simpan Kemandoran');
      return true;
    }
  }

  //pragma mark tutup kontrak
  public function model_list_kontrak_heading($param){
    $query = $this->db->query("SELECT a.no_kontrak,
                              date(a.tgl_penunjukkan) as tgl_penunjukkan,
                              b.nama_kontraktor
                              FROM spk.kontrak_heading a
                              INNER JOIN spk.master_kontraktor b ON a.kode_kontraktor = b.kode_kontraktor and a.kode_pt = b.kode_pt
                              WHERE a.kode_pt = '".$param['kode_pt']."'
                              AND a.status_kontrak = '1'
                              ORDER BY no_kontrak");
    return $query->result() ;
  }

  public function model_list_kontrak_detail($param){
    // SELECT [KONTRAK HEADING].KODE_PT, 
    // [KONTRAK HEADING].NO_KONTRAK, 
    // [KONTRAK HEADING].TGL_PENUNJUKKAN, 
    // [KONTRAK HEADING].KODE_KONTRAKTOR, 
    // [KONTRAK HEADING].KELOMPOK, 
    // [KONTRAK HEADING].TGL_MULAI, 
    // [KONTRAK HEADING].TGL_AKHIR, 
    // [KONTRAK HEADING].NAMA_PROYEK, 
    // [KONTRAK HEADING].NILAI_KONTRAK
    // FROM [KONTRAK HEADING]
    // WHERE ((([KONTRAK HEADING].KODE_PT)=[Forms]![TUTUP KONTRAK]![mkode_pt]) 
    //   AND (([KONTRAK HEADING].NO_KONTRAK)=[Forms]![TUTUP KONTRAK]![MNO_KONTRAK]));
    $query = $this->db->query("SELECT a.no_kontrak,
                              to_char(a.tgl_penunjukkan,'DD/MM/YYYY') as tgl_penunjukkan,
                              a.kode_kontraktor,
                              b.nama_kontraktor,
                              to_char(a.tgl_mulai,'DD/MM/YYYY') as tgl_mulai,
                              to_char(a.tgl_akhir,'DD/MM/YYYY') as tgl_akhir,
                              a.nama_proyek,
                              a.nilai_kontrak,
                              a.kelompok,
                              c.nama_kelompok,
                              a.lama_retensi,
                              sum(d.nilai_inti) as total_bahp
                              FROM spk.kontrak_heading a
                              INNER JOIN spk.master_kontraktor b ON a.kode_kontraktor = b.kode_kontraktor and a.kode_pt = b.kode_pt
                              LEFT JOIN spk.master_kelompok_pekerjaan c ON a.kelompok = c.kelompok
                              LEFT JOIN spk.bapp_heading d ON a.kode_pt = d.kode_pt AND a.no_kontrak = d.no_kontrak
                              WHERE a.kode_pt = '".$param['kode_pt']."'
                              AND a.no_kontrak = '".$param['no_kontrak']."'
                              GROUP BY
                                A .no_kontrak,
                                A .tgl_penunjukkan,
                                A .kode_kontraktor,
                                b.nama_kontraktor,
                                A .tgl_mulai,
                                A .tgl_akhir,
                                A .nama_proyek,
                                A .nilai_kontrak,
                                A .kelompok,
                                C .nama_kelompok,
                                A .lama_retensi");
    return $query->result() ;
  }

  /*public function model_tutup_kontrak($data){
    //insert detail & header
    $this->db->trans_start();
    $query1 = $this->db->query("UPDATE spk.kontrak_heading 
                              SET status_kontrak = '2',
                              lama_retensi = ?
                              WHERE kode_pt = ?
                              AND no_kontrak = ?",
                              array($data['lama_retensi'],
                              $data['site'],
                              $data['no_transaksi']));

    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
        'open key : trans tutup kontrak | '.
        'data : '.$data['no_transaksi'];
        $this->master->log($string);

    
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }*/

  public function model_last_bahp($data){
    $this->db->trans_start();
    $query = $this->db->query("SELECT (CASE 
                                          WHEN (trim(substring(no_bapp from 1 for 3)) IS NULL 
                                            OR trim(substring(no_bapp from 1 for 3)) = '') 
                                          THEN '0' ELSE trim(substring(no_bapp from 1 for 3)) 
                                        END) AS no_akhir
                                FROM spk.bapp_heading
                                WHERE trim(substring(no_bapp from 5 for 5)) = '".$data['kode_pt']."'
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_bapp from 26 for 4)) IS NULL OR trim(substring(no_bapp from 26 for 4)) = '') 
                                  THEN '0' ELSE trim(substring(no_bapp from 26 for 4)) 
                                  END) ,'0') as integer) = date_part('year', now())
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_bapp from 23 for 2)) IS NULL OR trim(substring(no_bapp from 23 for 2)) = '') 
                                  THEN '0' ELSE trim(substring(no_bapp from 23 for 2)) 
                                  END) ,'0') as integer) = date_part('month', now())
                                AND id_posting = '".$this->session->userdata['logged_in']['npk']."' group by no_bapp ORDER BY no_bapp desc LIMIT 1
                                ");
    $this->db->trans_complete();
    return $query->result();
  }

  public function load_tahk_for_bapp($data) {
      $where = "";
      if (isset($data['no_kontrak']) && $data['no_kontrak'] != '') {
        $where .= "AND b.no_kontrak = '".$data['no_kontrak']."'";
      }  


      if (isset($data['open']) && $data['open'] != '') {
        $where .= " b.tgl_posting_jurnal is not null";
      }  

      if (isset($data['periode_a']) && $data['periode_b'] != '' && isset($data['periode_b']) && $data['periode_b'] != '') {
        $where .= " AND ( b.tgl_tahk between '".$data['periode_a']."' and '".$data['periode_b']."')";
      }   

      if (isset($data['approved']) && $data['approved'] != '') {
        $where .= " AND b.is_approved = 't'";
      } 

     
      $query = $this->db->query(" select a.jenis_pekerjaan,a.nama_pekerjaan,a.lokasi,
                                  a.satuan,
                                  f.quantity as jumlah_ppk,
                                  sum(a.inti_qtybulan_ini) as qty,

                                  (coalesce(d.jumlah,0) + sum(a.inti_qtybulan_ini)) as qty_sdbulan_ini,

                                  (f.quantity - coalesce(sum(a.inti_qtybulan_ini) + coalesce(d.jumlah,0),0)) as jumlah_sisa,
                                  sum(a.bulan_ini) as jumlah_harga,
                                  (sum(a.inti_qtybulan_ini) * a.harga) as nilai,
                                  ((coalesce(d.jumlah,0)+sum(a.inti_qtybulan_ini)) * a.harga) as nilai_bapp,
                                  ((f.quantity*a.harga)-(coalesce(sum(a.inti_qtybulan_ini)+ coalesce(d.jumlah,0),0) * a.harga)) as nilai_sisa,
                                  a.harga as harga,g.persen_retensi,a.tm,a.bulan_tanam,a.tahun_tanam,to_char(a.periode_panen,'DD/MM/YYYY') as periode_panen,coalesce(h.uang_muka,0) as uang_muka_bapp ,
                                  coalesce(g.uang_muka,0) as uang_muka_spk
                                  from spk.tahk_detail a 
                                  left join 
                                    spk.tahk_heading b on a.no_tahk=b.no_tahk
                                  left join 
                                         (select b.no_kontrak,sum(c.inti_qtybulan_ini) as jumlah,c.jenis_pekerjaan ,c.lokasi,b.kode_pt
                                          from spk.bapp_heading b 
                                          left join spk.bapp_detail c on b.no_bapp=c.no_bapp group by c.jenis_pekerjaan,b.no_kontrak,c.lokasi,b.kode_pt) 
                                          d on d.no_kontrak=b.no_kontrak and d.jenis_pekerjaan=a.jenis_pekerjaan and d.lokasi=a.lokasi and d.kode_pt=b.kode_pt
                                  left join 
                                    spk.ppk_heading e on b.no_ppk=e.no_ppk and b.kode_pt=e.kode_pt
                                  left join 
                                    spk.ppk_detail f on f.no_ppk=e.no_ppk and f.jenis_pekerjaan=a.jenis_pekerjaan and f.lokasi=a.lokasi and f.kode_pt=e.kode_pt
                                  left join 
                                    spk.kontrak_heading g on g.no_kontrak=b.no_kontrak and g.kode_pt=b.kode_pt
                                    left join 
                                    (select no_kontrak,sum(uang_muka) as uang_muka 
                                    from spk.bapp_heading  
                                    group by no_kontrak) 
                                    h on h.no_kontrak=b.no_kontrak  
                                  where  
                                  b.tgl_posting is null  ".$where."
                                  group by a.jenis_pekerjaan,a.nama_pekerjaan,a.lokasi,
                                  a.satuan,d.jumlah,f.quantity,a.harga,g.persen_retensi,a.tm,a.bulan_tanam,a.tahun_tanam,a.periode_panen,h.uang_muka,g.uang_muka
                                  ");
      if ($query->num_rows() > 0) {
        return $query->result() ;
      }
      else{
        return false;
      }
    }
    
    public function insert_bahp($data,$dataDetail){
      
    
      $this->db->trans_start();

      $sync= $data['sync'];
      if ($sync >= 0){
        $awal=$sync;
        $akhir=$sync;
      }else{
        $awal=0;
        $akhir=count($dataDetail['activity']) - 1;
      }
      $total=(int)$data['grandTotal']+(int)$data['total_retensi'];
      $this->db->query("delete from spk.bapp_heading where no_bapp='".$data['no_bahp']."'" );
       $this->db->query("insert into spk.bapp_heading 
                        (kode_pt,no_kontrak,no_bapp,tgl_bapp,lokasi_pekerjaan,nilai_total,flag,
                          status,nilai_inti,nilai_plasma,afdeling,id_posting,tgl_posting,
                          insert_date,tgl_mulai,tgl_akhir,nilai_total_retensi,kode_npk1,kode_npk2,kode_npk3,kode_npk4,kode_npk5,kode_npk6,uang_muka,grand_total) values
                        ('".$data['kode_pt']."','".$data['no_kontrak']."',
                          '".$data['no_bahp']."','".$data['tanggal_bahp']."',
                          '".$data['lokasi_pekerjaan']."',".$data['grandTotal'].",'2',
                          '1',".$total.",0,
                          '-','".$this->session->userdata['logged_in']['npk']."',null,
                          now(),'".$data['tanggal_awaltrans']."','".$data['tanggal_akhirtrans']."',".$data['total_retensi']."
                          ,'".$data['no_npk1']."','".$data['no_npk2']."','".$data['no_npk3']."'
                          ,'".$data['no_npk4']."','".$data['no_npk5']."','".$data['no_npk6']."','".$data['uang_muka']."','".$data['total_final']."')");
       //$cek_pot_solar = $this->db->query("select * from accounting.sisa_potongan_solar WHERE kode_pt='".$data['kode_pt']."'");
       
      for ($i = $awal ; $i <= $akhir ; $i++  ){
        $kode_activity =  str_replace('-','',$dataDetail['activity'][$i]);
        $last_kode_activity = str_replace('-','',$dataDetail['hid_activity'][$i]);
        $harga = str_replace('.','',$dataDetail['harga'][$i]);
        $subtotal = str_replace('.','',$dataDetail['subtotal'][$i]);
        $harga_bahp = str_replace('.','',$dataDetail['harga_bahp'][$i]);
        $harga_sisa = str_replace('.','',$dataDetail['harga_sisa'][$i]);
        if(trim($dataDetail['tm'][$i]) == 'TBM 1'){
          $tm = '-2';
        }else if(trim($dataDetail['tm'][$i]) == 'TBM 2'){
            $tm = '-1';
        }else if(trim($dataDetail['tm'][$i]) == 'TBM 3'){
            $tm = '0';
        }else{

          $tm = preg_replace("/[^0-9]/","",$dataDetail['tm'][$i]);
        }

        if(trim($dataDetail['hid_tm'][$i]) == 'TBM 1'){
          $hid_tm = '-2';
        }else if(trim($dataDetail['hid_tm'][$i]) == 'TBM 2'){
          $hid_tm = '-1';
        }else if(trim($dataDetail['hid_tm'][$i]) == 'TBM 3'){
          $hid_tm = '0';
        }else{
          $hid_tm = preg_replace("/[^0-9]/","",$dataDetail['hid_tm'][$i]);
        }

        if ($kode_activity != ''){     
          $this->db->query("delete from spk.bapp_detail where no_bapp='".$data['no_bahp']."' 
                            and jenis_pekerjaan='".$last_kode_activity."' 
                            and lokasi='".$dataDetail['hid_lokasi'][$i]."' and  tm ='".$hid_tm."'" );
          $this->db->query("insert into spk.bapp_detail
                          (kode_pt,no_bapp,jenis_pekerjaan,status,lokasi,nama_pekerjaan,satuan,
                            harga,inti_qtybulan_ini,plasma_qtybulan_ini,qty_sdbulan_ini,
                            qty_sisa_sdbulan_ini,bulan_ini,sd_bulan_ini,sisa_sd_bulan_ini,flag,
                            insert_date,tm,bulan_tanam,tahun_tanam,periode_panen)
                          values
                          ('".$data['kode_pt']."','".$data['no_bahp']."','".$kode_activity."',
                            '1',
                            '".$dataDetail['lokasi'][$i]."',
                            '".$dataDetail['nama_pekerjaan'][$i]."',
                            '".$this->tool_model->save($dataDetail['satuan'][$i])."',
                            '".$this->tool_model->getAmount($harga)."',
                            '".$this->tool_model->getAmount($dataDetail['jumlah'][$i])."',
                            0,
                            '".$this->tool_model->getAmount($dataDetail['jumlah_bahp'][$i])."',
                            '".$this->tool_model->getAmount($dataDetail['jumlah_sisa'][$i])."',
                            '".$this->tool_model->getAmount($subtotal)."',
                            '".$this->tool_model->getAmount($harga_bahp)."',
                            '".$this->tool_model->getAmount($harga_sisa)."'
                            ,'2',now(),'".$tm."','".$dataDetail['bulan_tanam'][$i]."','".$dataDetail['tahun_tanam'][$i]."',".$this->tool_model->convertNull($dataDetail['periode_panen'][$i]).")");
        }
      }

       //insert authorisasi
        $data['site'] = $data['kode_pt'];
        $data['modul'] = 'Berita Acara Hasil Pekerjaan';
        $data['no_transaksi']  =$data['no_bahp'];
        $data['url_doc'] = 'spk/cetak_bahp/'.str_replace('/','_',$data['no_bahp']);
        $data['table'] = 'spk.bapp_heading';
        $data['field'] = 'no_bapp';

        $tingkat=1;
        $this->db->query("delete from approval where no_transaksi='".$data['no_bahp']."'");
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
          $this->tool_model->add_approval($data);
        }
         if(trim($data['no_npk5']) !=''){

          $data['no_npk']=$data['no_npk5'];
          $data['tingkat']=$tingkat++;
          $this->tool_model->add_approval($data);
        }
         if(trim($data['no_npk6']) !=''){

          $data['no_npk']=$data['no_npk6'];
          $data['tingkat']=$tingkat++;
           $data['send'] = 'true';
          $this->tool_model->add_approval($data);
        }

      //end insert authorisasi
      
      $this->db->query("update spk.tahk_heading set tgl_posting=now() where no_kontrak='".$data['no_kontrak']."' 
                        and tgl_tahk between '".$data['periode_a']."' and '".$data['periode_b']."' ");




      
      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
         $this->master->log('Tambah Berita Acara hasil Pekerjaan');
        return true;
      }
   }
   public function get_bahp_detail($data){
    
    
    $where="";
    if (isset($data['no_bahp']) && $data['no_bahp'] !=''){
      $no_bahp= str_replace('_','/',$data['no_bahp']);
      $where .=" and a.no_bapp = '".$no_bahp."'";
    }
    if (isset($data['no_kontrak']) && $data['no_kontrak'] !=''){
      $no_kontrak= str_replace('_','/',$data['no_kontrak']);
      $where .=" and d.no_kontrak = '".$no_kontrak."'";
    }
    $query = $this->db->query("SELECT a.*,a.flag as flagdetail,c.kode_perkiraan ,c.status as status_perkiraan,c.nama_perkiraan,
                              f.quantity as jumlah_ppk ,to_char(a.periode_panen,'DD/MM/YYYY') as periode_panen
                              FROM spk.bapp_detail a
                              left join accounting.setup_kode_activity b on 
                              a.jenis_pekerjaan = b.kode_activity and
                              a.kode_pt = b.kode_pt 
                              left join accounting.setup_kode_perkiraan c on a.kode_pt=c.kode_pt
                              and b.kode_perkiraan=c.kode_perkiraan
                              left join spk.bapp_heading d on d.no_bapp=a.no_bapp
                              left join spk.kontrak_heading e on d.no_kontrak=e.no_kontrak
                               left join spk.ppk_detail f on f.no_ppk=e.no_ppk 
                              and a.jenis_pekerjaan=f.jenis_pekerjaan and a.lokasi=f.lokasi 
                              WHERE 1=1 ".$where);

    return $query->result();
  }

  public function update_bahp_flag($no_bahp,$no_kontrak){
    $this->db->trans_start();
    
    $this->db->query("update spk.bapp_heading set flag='1' where no_bapp='".$no_bahp."' ");
    $this->db->query("update spk.bapp_detail set flag='1' where no_bapp='".$no_bahp."' ");
    //delete approval
    $this->tool_model->delete_approval($no_bahp);
    //end delete approval
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('batal Simpan BAPP');
      return true;
    }
  }

  public function deleteDetailBahp($no_bahp){
    $this->db->trans_start();
    $this->db->query("delete from spk.bapp_detail where no_bapp='".$no_bahp."' ");
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('Hapus Detail BAHP');
      return true;
    }
  }
  public function bahpDelete($data){
      $no_bahp = $data['no_bahp'];
      $this->db->trans_start();
      $sql = $this->db->query("select no_kontrak,to_char(tgl_mulai,'DD/MM/YYYY') as tgl_mulai
                          ,to_char(tgl_akhir,'DD/MM/YYYY') as tgl_akhir from spk.bapp_heading where no_bapp='".$no_bahp."'");
      $row=$sql->result();
      $no_kontrak = $row[0]->no_kontrak;
      $tgl_mulai = $row[0]->tgl_mulai;
      $tgl_akhir = $row[0]->tgl_akhir;
      $this->db->query("update spk.tahk_heading set tgl_posting = null where no_kontrak='".$no_kontrak."' and tgl_tahk between '".$tgl_mulai."' and '".$tgl_akhir."'");

      $qry = $this->db->query("select no_tahk,kode_pt from spk.tahk_heading where no_kontrak='".$no_kontrak."' and tgl_tahk between '".$tgl_mulai."' and '".$tgl_akhir."'");
      if($qry->num_rows() > 0){
        foreach ($qry->result() as $row) {
          $this->db->query("update approval set tgl_posting = null where no_transaksi='".$row->no_tahk."' and kode_pt='".$row->kode_pt."'");
        }
      }
      
      $this->db->query("delete from spk.bapp_heading where no_bapp='".$no_bahp."'");
      $this->db->query("delete from spk.bapp_detail where no_bapp='".$no_bahp."'");


      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
         $this->master->log('delete BAHP');
        return true;
      }
  }
  public function deleteDetailSpk($data){
    $this->db->trans_start();
    $this->db->query("delete from spk.kontrak_detail where no_kontrak='".$data['no_spk']."' and jenis_pekerjaan='".$data['kode_activity']."' ");


    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('Hapus Detail SPK');
      return true;
    }
  }
  public function loadDetailkontrak($data){
    $query = $this->db->query("SELECT
                 (trim(o.nama_pt)|| ' - ' || trim(d.NAMA_PT)) as nama_pt,
                A .KODE_PT, a.KODE_PT, d.ALAMAT_1, d.ALAMAT_2, o.nama_pt as nama_pt_a,
                                                a.NO_KONTRAK, 
                                to_char(a.TGL_PENUNJUKKAN,'DD/MM/YYYY') AS TGL_PENUNJUKKANC,
                                to_char(a.TGL_KONTRAK,'DD/MM/YYYY') AS TGL_KONTRAKC, 
                                to_char(a.TGL_PENUNJUKKAN,'DD/MM/YYYY') AS TGL_PENUNJUKKAN, 
                                a.KODE_KONTRAKTOR,
                                b.NAMA_KONTRAKTOR, 
                                b.ALAMAT_1 as ALAMAT_1K, b.ALAMAT_2 as ALAMAT_2K, b.TELPON,
                                 a.KELOMPOK, c.NAMA_KELOMPOK, 
                                 to_char(a.TGL_MULAI,'DD/MM/YYYY') AS TGL_MULAI,
                                 to_char(a.TGL_AKHIR,'DD/MM/YYYY') AS TGL_AKHIR,
                                 a.LOKASI_PEKERJAAN, a.NAMA_PROYEK,
                                 to_char(a.NILAI_KONTRAK,'FM999999999999999999') as NILAI_KONTRAK , a.FLAG,
                                 a.STATUS, a.NILAI_INTI, 
                                 a.NILAI_PLASMA, 
                                 a.NILAI_KONTRAK AS keterangan, 
                                  DATE_PART('day',a.TGL_AKHIR-a.TGL_MULAI) AS HARI, a.VOLUME,
                                 b.NAMA_PIC, b.NO_REKENING, b.NAMA_REKENING,
                                 e.NO_NPK as NO_NPK1, e.NAMA as NAMA_NPK1,  f.NO_NPK as NO_NPK2, 
                                 f.NAMA as NAMA_NPK2,
                                m.nama_organisasi as BAGIAN_NPK1,
                                n.nama_organisasi as BAGIAN_NPK2,
                                p.harga as harga_x,p.satuan as satuan_x,p.quantity as quantity_x,p.harga_total as total_harga_x,p.harga_total as total_harga_ket,d.alamat_1 as alamat_pt
                                FROM ((((spk.kontrak_heading a
                                INNER JOIN 
                                  spk.master_kontraktor b ON (a.KODE_PT = b.KODE_PT)
                                  AND (a.KODE_KONTRAKTOR = b.KODE_KONTRAKTOR)) 
                                INNER JOIN 
                                  spk.master_kelompok_pekerjaan c ON (a.KODE_DEPARTMENT = c.KELOMPOK) 
                                  AND (a.KODE_PT = c.KODE_PT)) 
                                INNER JOIN 
                                  accounting.TPERUSAHAAN d ON a.KODE_PT = d.KODE_PT)
                                LEFT JOIN 
                                  payroll.master_biodata e ON a.NO_NPK1 = e.NO_NPK)
                                LEFT JOIN payroll.master_biodata f  ON a.NO_NPK2 = f.NO_NPK
                                left join payroll.master_kelompok_organisasi m on e.bagian=m.kode_organisasi and m.kelompok_organisasi='6'
                                left join payroll.master_kelompok_organisasi n on f.bagian=n.kode_organisasi and n.kelompok_organisasi='6'
                                left join accounting.tperusahaan o on o.kode_pt = substr(a.kode_pt,1,3)||'00'
                                left join (select kode_pt,satuan,harga,quantity,harga_total,no_kontrak from spk.kontrak_detail group by kode_pt,satuan,harga,quantity,harga_total,no_kontrak) p 
                                      on p.no_kontrak=a.no_kontrak
                                WHERE a.NO_KONTRAK='".$data['no_kontrak']."';
                                ");
      if ($query->num_rows() > 0) {
        return $query->result() ;
      }
      else{
        return false;
      }
  }


  //pragma mark authorisasi
  public function model_authorisasi_detail($param){
    $query = $this->db->query("SELECT a.*,b.nama as n_npk1, b.bagian as n_bagian1, c.nama as n_npk2, c.bagian as n_bagian2 
                              FROM spk.table_authorisasi a 
                              LEFT JOIN payroll.master_biodata b ON a.kode_pt = b.kode_pt AND a.no_npk1 = b.no_npk
                              LEFT JOIN payroll.master_biodata c ON a.kode_pt = c.kode_pt AND a.no_npk2 = c.no_npk
                              WHERE a.kode_pt = '".$param['k_pt']."'
                              AND a.kode_lokasi = '".$param['lok']."'
                              ORDER BY no_rut");
    return $query->result() ;
  }

  public function model_proses_authorisasi($param){
    $this->db->trans_start();

    $query1 = $this->db->query("DELETE FROM spk.table_authorisasi 
                                  WHERE kode_pt = ? 
                                  AND kode_lokasi = ?",
                                  array($param['k_pt'],
                                  $param['k_lokasi']));

    for($i = 0; $i<count($param['kode']) ; $i++){
      $query2 = $this->db->query("INSERT INTO spk.table_authorisasi 
                                  VALUES (?,?,?,?,?,?)",
                                  array($param['k_pt'],
                                  $param['k_lokasi'],
                                  $param['kode'][$i],
                                  $param['npk1'][$i],
                                  $param['npk2'][$i],
                                  '2'));

      $container = $param['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : SPK setup master authorisasi | '.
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

  public function model_insert_authorisasi($param,$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode']) ; $i++){

      $query1 = $this->db->query("DELETE FROM spk.table_authorisasi 
                                    WHERE kode_pt = ?
                                    AND kode_lokasi = ?
                                    AND no_rut = ?",
                                    array($param['k_pt'],
                                    $param['k_lokasi'],
                                    $param['kode'][$i]));


      $query2 = $this->db->query("INSERT INTO spk.table_authorisasi 
                                  VALUES (?,?,?,?,?,?)",
                                  array($param['k_pt'],
                                  $param['k_lokasi'],
                                  $param['kode'][$i],
                                  $param['npk1'][$i],
                                  $param['npk2'][$i],
                                  '2'));

      $container = $param['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : SPK setup master authorisasi | '.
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

  public function model_update_authorisasi($param,$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode']) ; $i++){
      $query1 = $this->db->query("UPDATE spk.table_authorisasi  
                                SET flag = '1'
                                WHERE kode_pt = ?
                                AND kode_lokasi = ?
                                AND no_rut = ?",
                                array($param['k_pt'],
                                $param['k_lokasi'],
                                $param['kode'][$i]));

      $container = $param['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'batal-simpan : SPK setup master authorisasi | '.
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

  public function model_delete_authorisasi($param,$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode']) ; $i++){
      $query1 = $this->db->query("DELETE FROM spk.table_authorisasi 
                                  WHERE kode_pt = ?
                                  AND kode_lokasi = ?
                                  AND no_rut = ?",
                                  array(
                                  $param['k_pt'],
                                  $param['k_lokasi'],
                                  $param['kode'][$i]));

      $container = $param['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'delete : SPK setup master authorisasi | '.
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

  public function list_ppk_detail_for_bahp($data) {
      $sql = $this->db->query("select no_ppk from spk.kontrak_heading where  no_kontrak='".$data['no_spk']."'");
      $no_ppk = $sql->row('no_ppk');
      $query = $this->db->query(" select a.jenis_pekerjaan,a.nama_pekerjaan,a.lokasi,
                                  a.satuan,a.quantity as jumlah_ppk,
                                  coalesce(d.jumlah,0) as jumlah_trans,
                                  (a.quantity - coalesce(d.jumlah,0)) as jumlah_sisa,a.harga,
                                  (coalesce(d.jumlah,0) * a.harga) as nilai_trans,
                                  ((a.quantity*a.harga)-(coalesce(d.jumlah,0) * a.harga)) as nilai_sisa,a.tm,a.bulan_tanam,a.tahun_tanam,to_char(a.periode_panen,'DD/MM/YYYY') as periode_panen
                                  from spk.ppk_detail a 
                                  left join 
                                    (select d.no_ppk,sum(c.inti_qtybulan_ini) as jumlah,c.jenis_pekerjaan ,c.lokasi
                                    from spk.bapp_heading b 
                                    left join spk.bapp_detail c on b.no_bapp=c.no_bapp 
                                    left join spk.kontrak_heading d on b.no_kontrak='".$data['no_spk']."' group by c.jenis_pekerjaan,d.no_ppk,c.lokasi) 
                                  d on d.no_ppk=a.no_ppk and d.jenis_pekerjaan=a.jenis_pekerjaan and d.lokasi=a.lokasi 
                                  where 1=1 and a.no_ppk='".$no_ppk."'");
      if ($query->num_rows() > 0) {
        return $query->result() ;
      }
      else{
        return false;
      }
    }

    public function list_retensi($data) {
        $where = "";
        if (isset($data['kode_pt']) && $data['kode_pt'] != ""){
          $where .= " and upper(a.kode_pt) = '".$data['kode_pt'] ."' "; 
        }

        if (isset($data['open_retensi']) && $data['open_retensi'] != ""){
            $where .= " and date(a.tgl_posting_retensi) IS NULL "; 
        }

        if (isset($data['no_spk']) && $data['no_spk'] != ""){
            $where .= " and a.no_kontrak =  '".$data['no_spk'] ."'"; 
        }

        $query = $this->db->query("select c.no_kontrak,b.nama_pt,
                c.kode_department,d.nama_lokasi as nama_dept,
                e.nama_kontraktor,
                sum(case when coalesce(a.nilai_total_retensi,0) > 0 then 
                          a.nilai_total_retensi
                      else 
                       0.1 * a.nilai_total
                      end)
                as nilai_total_retensi
                ,c.persen_retensi,sum(a.nilai_total) as nilai_inti,
                c.lama_retensi,max(to_char(a.tgl_bapp,'dd/mm/yyyy')) as tgl_kontrak
                from spk.bapp_heading a
                left join accounting.tperusahaan b on a.kode_pt=b.kode_pt 
                left join spk.kontrak_heading c on a.no_kontrak=c.no_kontrak       
                left join setup_lokasi d on c.kode_department=d.kode_lokasi
                left join spk.master_kontraktor e on e.kode_pt=c.kode_pt 
                and e.kode_kontraktor=c.kode_kontraktor 
                where 1=1 and a.is_approved='t'
                ".$where."  group by c.no_kontrak,b.nama_pt,
                c.kode_department,d.nama_lokasi,
                e.nama_kontraktor,
                c.persen_retensi,c.lama_retensi,c.tgl_kontrak");

        if ($query->num_rows() > 0) {
          return $query->result() ;
        }
        else{ 
          return false;
        }
  }

  public function get_bahp_detail_pp($data){
   
    $no_kontrak= str_replace('_','/',$data['no_kontrak']);
    $where="";

    if (isset($data['no_bahp']) && $data['no_bahp'] !=''){
      $where .=" and a.no_bapp = '".$data['no_bahp']."'";
    }

    //ciri apakah input desktop atau web
    $qry = $this->db->query("select kode_npk1 from spk.bapp_heading where no_bapp = '".$data['no_bahp']."' and tgl_bapp > now()");

    //apabila dibuat didesktop karena belum posting harian
    if($qry->num_rows() == 0){
      $query = $this->db->query("SELECT a.lokasi,a.tm,b.kode_perkiraan ,c.status as status_perkiraan,c.nama_perkiraan,b.kode_activity as jenis_pekerjaan,
                               sum(a.bulan_ini) as bulan_ini,a.bulan_tanam,a.tahun_tanam,to_char(a.periode_panen,'DD/MM/YYYY') as periode_panen,coalesce(x.nilai_total_retensi,0) as nilai_retensi
                              FROM spk.bapp_detail a
                              left join spk.bapp_heading x on a.no_bapp=x.no_bapp
                              left join accounting.setup_kode_activity b on a.kode_pt=b.kode_pt and a.jenis_pekerjaan=b.kode_activity
                              left join accounting.setup_kode_perkiraan c on b.kode_pt=c.kode_pt and b.kode_perkiraan=c.kode_perkiraan
                              WHERE a.no_bapp='".$data['no_bahp']."' and x.is_approved='t'  group by  a.lokasi,a.tm,b.kode_perkiraan ,c.status,c.nama_perkiraan,b.kode_activity,a.bulan_tanam,a.tahun_tanam,a.periode_panen,x.nilai_total_retensi
                             union  
                             SELECT '-' as lokasi, '-' as tm,b.kode_perkiraan ,'K' as status_perkiraan,c.nama_perkiraan,b.kode_activity as jenis_pekerjaan,
                               coalesce(a.nilai_total_retensi,0) as bulan_ini, '-' as  bulan_tanam, '-' as tahun_tanam,'' as periode_panen,coalesce(a.nilai_total_retensi,0) as nilai_retensi
                              FROM spk.bapp_heading a
                              left join accounting.setup_otomatis_jurnal b on a.kode_pt=b.kode_pt and b.kode_transaksi='017'
                              left join accounting.setup_kode_perkiraan c on b.kode_pt=c.kode_pt and b.kode_perkiraan=c.kode_perkiraan
                              WHERE a.no_bapp='".$data['no_bahp']."' and a.is_approved='t'  group by b.kode_perkiraan ,b.sts,c.nama_perkiraan,b.kode_activity,a.nilai_total_retensi   
                              union  
                             SELECT '-' as lokasi, '-' as tm,b.kode_perkiraan ,'K' as status_perkiraan,c.nama_perkiraan,b.kode_activity as jenis_pekerjaan,
                               coalesce(a.pot_solar,0) as bulan_ini, '-' as  bulan_tanam, '-' as tahun_tanam,'' as periode_panen,0 as nilai_retensi
                              FROM accounting.realisasi_solar a
                              left join accounting.setup_otomatis_jurnal b on a.kode_pt=b.kode_pt and b.kode_transaksi='013' and kel = '1'
                              left join accounting.setup_kode_perkiraan c on b.kode_pt=c.kode_pt and b.kode_perkiraan=c.kode_perkiraan
                              WHERE a.bapp='".$data['no_bahp']."' and a.is_approved='t' group by b.kode_perkiraan ,b.sts,c.nama_perkiraan,b.kode_activity ,a.pot_solar 
                                ");
    //apabila dibuat di web
     }else{
      $query = $this->db->query("sSELECT a.lokasi,a.tm,b.kode_perkiraan ,'D' as status_perkiraan,c.nama_perkiraan,b.kode_activity as jenis_pekerjaan,
                               sum(a.bulan_ini) as bulan_ini,a.bulan_tanam,a.tahun_tanam,to_char(a.periode_panen,'DD/MM/YYYY') as periode_panen,coalesce(x.nilai_total_retensi,0) as nilai_retensi
                              FROM spk.bapp_detail a
                              left join spk.bapp_heading x on a.no_bapp=x.no_bapp
                              left join accounting.setup_otomatis_jurnal b on a.kode_pt=b.kode_pt and b.kode_transaksi='013' and b.sts='D'
                              left join accounting.setup_kode_perkiraan c on b.kode_pt=c.kode_pt and b.kode_perkiraan=c.kode_perkiraan

                              WHERE 1=1 ".$where." group by  a.lokasi,a.tm,b.kode_perkiraan ,b.sts,c.nama_perkiraan,b.kode_activity,a.bulan_tanam,a.tahun_tanam,a.periode_panen,x.nilai_total_retensi
                              union 
                              SELECT '-' as lokasi, '-' as tm,b.kode_perkiraan ,'K' as status_perkiraan,c.nama_perkiraan,b.kode_activity as jenis_pekerjaan,
                               sum(coalesce(a.uang_muka)) as bulan_ini, '-' as  bulan_tanam, '-' as tahun_tanam,'' as periode_panen,coalesce(a.nilai_total_retensi) as nilai_retensi
                              FROM spk.bapp_heading a
                              left join accounting.setup_otomatis_jurnal b on a.kode_pt=b.kode_pt and b.kode_transaksi='015'
                              left join accounting.setup_kode_perkiraan c on b.kode_pt=c.kode_pt and b.kode_perkiraan=c.kode_perkiraan
                              WHERE a.no_bapp='".$data['no_bahp']."' group by b.kode_perkiraan ,b.sts,c.nama_perkiraan,b.kode_activity,a.nilai_total_retensi
                              ");
    }
    

    return $query->result();
  }

  public function get_retensi_pp($data){
        $query = $this->db->query("SELECT '-'             AS lokasi, 
                                         '-'             AS tm, 
                                         f.kode_perkiraan, 
                                         'K'           AS status_perkiraan, 
                                         g.nama_perkiraan, 
                                         f.kode_activity AS jenis_pekerjaan, 
                                         Sum(CASE 
                                               WHEN COALESCE(a.nilai_total_retensi, 0) > 0 THEN 
                                               a.nilai_total_retensi 
                                               ELSE 0.1 * a.nilai_total 
                                             END)        AS nilai_total_retensi, 
                                         '-'             AS bulan_tanam, 
                                         '-'             AS tahun_tanam 
                                  FROM   spk.bapp_heading a 
                                         LEFT JOIN accounting.tperusahaan b 
                                                ON a.kode_pt = b.kode_pt 
                                         LEFT JOIN spk.kontrak_heading c 
                                                ON a.no_kontrak = c.no_kontrak 
                                         LEFT JOIN accounting.setup_otomatis_jurnal f 
                                                ON a.kode_pt = f.kode_pt 
                                                   AND f.kode_transaksi = '017' 
                             
                                         LEFT JOIN accounting.setup_kode_perkiraan g 
                                                ON f.kode_pt = g.kode_pt 
                                                   AND f.kode_perkiraan = g.kode_perkiraan 
                                                   
                                  WHERE  1 = 1 
                                         AND c.no_kontrak = '".$data['no_kontrak']."' and a.tgl_posting_retensi is null
                                  GROUP  BY c.no_kontrak, 
                                            f.kode_perkiraan, f.sts,
                                            g.nama_perkiraan ,f.kode_activity");


    

    return $query->result();
  }

    public function spkDelete($data){
      $no_kontrak = $data['no_kontrak'];
      $this->db->trans_start();
      $this->db->query("delete from spk.kontrak_heading where no_kontrak='".$no_kontrak."'");
      $this->db->query("delete from spk.kontrak_detail where no_kontrak='".$no_kontrak."'");
          // update flag ppk dan approval
      $this->db->query("update spk.ppk_heading set tgl_posting = null where no_ppk='".$data['no_ppk']."' ");
      $this->db->query("update approval set tgl_posting = null where no_transaksi='".$data['no_ppk']."' ");
      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
         $this->master->log('delete SPK');
        return true;
      }
  }

  public function bahp_detail_delete($data){
    $this->db->trans_start();
    $where="";
    // if(isset($data['no_bahp']) && $data['no_bahp'] !=''){
    //   if (strlen($where) == 0){
    //     $where .=' where ';
    //   }else{
    //     $where .=' and ';
    //   }
    //   $where .="no_bapp='".$data['no_bahp']."'";
    // }
    // if(isset($data['kode_activity']) && $data['kode_activity'] !=''){
    //   if (strlen($where) == 0){
    //     $where .=' where ';
    //   }else{
    //     $where .=' and ';
    //   }
    //   $where .="jenis_pekerjaan='".$data['kode_activity']."'";
    // }
    // if(isset($data['kode_lokasi']) && $data['kode_lokasi'] !=''){
    //   if (strlen($where) == 0){
    //     $where .=' where ';
    //   }else{
    //     $where .=' and ';
    //   }
    //   $where .="lokasi='".$data['kode_lokasi']."'";
    // }

    $this->db->query("delete from spk.bapp_detail where no_bapp='".$data['no_bahp']."' and jenis_pekerjaan='".$data['kode_activity']."' and lokasi='".$data['kode_lokasi']."'");
  
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {

      return false;
    }else{
      return true;
       $this->master->log('delete detail bahp');
      
    }
  }

  public function posting_tahk($data,$dataDetail,&$status,&$no_trans){
      $this->db->trans_start();
      $where="";
      if(isset($data['kode_pt']) && $data['kode_pt'] !=''){
        $where .="and  a.kode_pt='".$data['kode_pt']."'";
      }
      if(isset($data['no_tahk']) && $data['no_tahk'] !=''){
        $where .="and  a.no_tahk='".$data['no_tahk']."'";
      }
      if(isset($data['sampaiTanggal']) && $data['sampaiTanggal'] !=''){

        $where .="and a.tgl_tahk <= '".$data['sampaiTanggal']."'";
      }

      if(isset($data['id_posting']) && $data['id_posting'] !=''){

        $where .="and  a.id_posting = '".$data['id_posting']."'";
      }
      

       //ambil  periode akuntansi
      $periode = $this->accounting_model->get_periode_akuntansi($data);
      $data['tahun'] = $periode[0]->tahun;
      $data['bulan'] = $periode[0]->bulan;

      //ambil nomor jurnal terakhir
      $no_nj = $this->accounting_model->get_last_nojurnal($data);


 
      $i=1;


        
      $not_approved=0;
      // foreach tahk yang akan d posting, transaksi pada web saja bukan desktop
      $sql = $this->db->query("select a.nilai_inti,a.tgl_posting_jurnal,a.no_tahk,to_char(a.tgl_tahk,'DD/MM/YYYY') as tgl_tahk,b.kode_department as dept,a.is_approved
                              from spk.tahk_heading a 
                              left join spk.kontrak_heading b on a.no_kontrak=b.no_kontrak                                
                              where a.flag='2' and  a.tgl_tahk > '28/04/2017' and trim(a.id_posting) ~ '^\d+$' and a.tgl_posting_jurnal is null 
                              ".$where);
      foreach($sql->result() as $row){
                if ($row->tgl_posting_jurnal == '' || $row->tgl_posting_jurnal == null){       
            //cek apakah dokumen sudah di approved
            $is_approved = $row->is_approved;

            if($is_approved != 't'){
              $not_approved +=1;
              $no_trans .=$row->no_tahk."<br>"; 
            }else if($not_approved == 0){
          //     $jumlah = $row->nilai_inti;
          //     //generate nomor jurnal
          //     $no_nj += $i;
          //     $no_jurnal = intval($data['tahun']).'/'.str_pad(intval($data['bulan']),'2','0',STR_PAD_LEFT).'/JT/'.$data['site'].'-'.str_pad($no_nj,'4','0',STR_PAD_LEFT).'.'.$this->session->userdata['logged_in']['ho_site'].'-'.$this->session->userdata['logged_in']['iduser'];
          //     $i++;

          //     //insert jurnal memorial heading
          //     $this->db->query("insert into accounting.jurnal_memorial_heading 
          //                 VALUES
          //                 ( '".$no_jurnal."',
          //                   '".$data['site']."',
          //                   '".$data['bulan']."',
          //                   '".$data['tahun']."',
          //                   '101',
          //                   '".$row->tgl_tahk."' ,
          //                   '".$row->no_tahk."' ,
          //                   'TAHK POSTING' ,
          //                   false,
          //                   ".$jumlah." ,
          //                   ".$jumlah.",
          //                   null,
          //                   '".$this->session->userdata['logged_in']['npk']."',
          //                   now(),
          //                   '2',
          //                   'JT',
          //                   '1',
          //                   '-',
          //                   '-',
          //                   '-',
          //                   '-',
          //                   now(),
          //                   now(),
          //                   '".$row->dept."',
          //                   now(),'2')");
               

          //     //select detail barang tahk
          //     $sql2 = $this->db->query("select a.kode_pt, 'D' AS status ,sum(a.bulan_ini) as total_harga ,a.lokasi,
          //                               a.tm ,a.bulan_tanam,a.tahun_tanam,a.periode_panen,b.kode_perkiraan as kp_debit,a.jenis_pekerjaan as ka_debit
          //                               from spk.tahk_detail a 
          //                               left join accounting.setup_kode_activity b on a.kode_pt=b.kode_pt and a.jenis_pekerjaan=b.kode_activity 
          //                               where a.no_tahk='".$row->no_tahk."'
          //                               group by a.kode_pt,a.lokasi,a.tm ,a.bulan_tanam,a.tahun_tanam,a.periode_panen,b.kode_perkiraan,a.jenis_pekerjaan");
          //     $total_kredit=0;
          //     $total_debit=0;
          //     $last_ka_d="";
          //     $last_tm_d="";
          //     $last_ka_k="";
          //     $last_tm_k="";
          //     foreach($sql2->result() as $row2){
          //       if ($row2->total_harga==''){
          //         $row2->total_harga=0;
          //       }

          //       // insert debit jurnal
          //       $kode_perkiraan = $row2->kp_debit;
          //       $kode_activity = $row2->ka_debit; 
          //       $tm_debit = $row2->tm;
          //       $bulan_tanam_debit = $row2->bulan_tanam;
          //       $tahun_tanam_debit = $row2->tahun_tanam;
          //       $periode_panen_debit = $this->tool_model->convertNull($row2->periode_panen);
         
                  
          //         //insert jurnal memorial pada sisi Debit
          //         $this->db->query("insert into accounting.jurnal_memorial_detail 
          //                           values 
          //                           ('".$data['site']."',
          //                             '".$no_jurnal."',
          //                             '101',
          //                             '".$row2->lokasi."',
          //                             '".$kode_perkiraan."',
          //                             '".$kode_activity."',
          //                             '".strtoupper($row2->status)."',
                                     
          //                             '".$row2->total_harga."',
          //                              '0',
          //                             '-'
          //                             ,false,
          //                             now(),'2','".$tm_debit."','".$bulan_tanam_debit."','".$tahun_tanam_debit."',now(),".$periode_panen_debit.")");
          //         //end insert debit jurnal

          //     // insert kredit jurnal
          //           $kode_kredit = '011';
          //           $tm_kredit = $row2->tm;;
          //           $bulan_tanam_kredit = $row2->bulan_tanam;
          //           $tahun_tanam_kredit = $row2->tahun_tanam;
          //           $periode_panen_kredit = $this->tool_model->convertNull($row2->periode_panen);

          //     // ambil kode perkiraan kredit dari setting otomatis jurnal
          //         $sql3 = $this->db->query("select kode_perkiraan,kode_activity,sts from accounting.setup_otomatis_jurnal 
          //                                   where kode_transaksi='".$kode_kredit."' and kode_pt='".$data['site']."' and sts='K'");
               

                  
          //         if ($sql3->num_rows() > 0){
          //             $row3 = $sql3->result();           
          //             $kode_kredit = $row3[0]->kode_perkiraan;
          //             $akt_kredit = $row3[0]->kode_activity;
          //           }else{
          //             $status='empty_auto_jurnal';
          //             $no_trans="011"; 
          //             return false;
          //           }


          //     //   //insert jurnal memorial pada sisi Kredit
          //     //   $this->db->query("insert into accounting.jurnal_memorial_detail 
          //     //                     values 
          //     //                     ('".$data['site']."',
          //     //                       '".$no_jurnal."',
          //     //                       '101',
          //     //                       '".$row2->lokasi."',
          //     //                       '".$kode_kredit."',
          //     //                       '".$akt_kredit."',
          //     //                       'K',
          //     //                       '0',
          //     //                       '".$row2->total_harga."',
                                    
          //     //                       '-'
          //     //                       ,false,
          //     //                       now(),'2','".$tm_kredit."','".$bulan_tanam_kredit."','".$tahun_tanam_kredit."',now(),".$periode_panen_kredit.")");
          //     // //end insert debit jurnal
          //           //insert jurnal memorial pada sisi Kredit ke temporary
          //       $this->db->query("insert into temp_jurnal 
          //                         values 
          //                         ('".$data['site']."',
          //                           '".$no_jurnal."',
          //                           '101',
          //                           '".$row2->lokasi."',
          //                           '".$kode_kredit."',
          //                           '".$akt_kredit."',
          //                           'K',
          //                           '0',
          //                           '".$row2->total_harga."',
                                    
          //                           '-'
          //                           ,false,
          //                           now(),'2','".$tm_kredit."','".$bulan_tanam_kredit."','".$tahun_tanam_kredit."',now(),".$periode_panen_kredit.")");
          //     //end insert debit jurnal
          //       }
          //       $total_kredit=0;
          //    $sql = $this->db->query("select kode_pt,no_jurnal,lokasi,kode_lokasi,kode_perkiraan,kode_activity,SUM(jumlah_kredit) as total_harga,tm,bulan_tanam,tahun_tanam,to_char(periode_panen,'DD/MM/YYYY') as periode_panen
          //                             from temp_jurnal where no_jurnal='".$no_jurnal."' group by kode_pt, no_jurnal, lokasi, kode_lokasi, kode_perkiraan, kode_activity, bulan_tanam, tahun_tanam, tm,periode_panen");
          //     foreach ($sql->result() as $rw) {
          //       //insert jurnal memorial pada sisi Kredit ke temporary
          //       $this->db->query("insert into accounting.jurnal_memorial_detail 
          //                         values 
          //                         ('".$data['site']."',
          //                           '".$no_jurnal."',
          //                           '101',
          //                           '".$rw->kode_lokasi."',
          //                           '".$rw->kode_perkiraan."',
          //                           '".$rw->kode_activity."',
          //                           'K',
          //                           '0',
          //                           '".$rw->total_harga."',
                                    
          //                           '-'
          //                           ,false,
          //                           now(),'2','".$rw->tm."','".$rw->bulan_tanam."','".$rw->tahun_tanam."',now(),".$periode_panen_kredit.")");
          //         $total_kredit +=$rw->total_harga;
          //    }   

          //    $this->db->query('truncate table temp_jurnal');
              

          //     // cek debit dan kredit
          //     if ($jumlah <> $total_kredit){
          //        $status='not_balance';
          //        $no_trans .="kode pt: ".$data['site'].", no_trans=".$row->no_tahk." <br>"; 
          //        return false;
          //     }
          //     $dataPosting['kode_pt'] = $data['site'];
          //     $dataPosting['site'] = $data['site'];
          //     $dataPosting['no_jurnal'] = $no_jurnal;
          //     $dataPosting['bulan'] = $data['bulan'];
          //     $dataPosting['tahun'] = $data['tahun'];
          //     $this->accounting_model->posting_jm($dataPosting,'');
      
              $this->db->query("update spk.tahk_heading set tgl_posting_jurnal=now() where no_tahk='".$row->no_tahk."'");
              $this->db->query("update approval set tgl_posting=now() where no_transaksi='".$row->no_tahk."'");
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
         $this->master->log('Posting SKB');
        return true;
      }
  }

   public function list_spk_dp_for_pp($data){
      $where="";

      if (isset($data['kode_pt']) &&  $data['kode_pt'] != ""){
        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }      

      $query = $this->db->query("select a.no_kontrak,a.uang_muka,a.kode_department,b.nama_lokasi as nama_dept,c.nama_kontraktor from spk.kontrak_heading a 
                                  left join setup_lokasi b on a.kode_department=b.kode_lokasi
                                  left join spk.master_kontraktor c on c.kode_pt=a.kode_pt 
                                  and c.kode_kontraktor=a.kode_kontraktor 
                                  where a.is_approved='t' and a.uang_muka <> 0 and tgl_posting_jurnal is null".$where);
      return $query->result();
  }

   public function get_bahp_detail_jm($data){
   
    $no_kontrak= str_replace('_','/',$data['no_kontrak']);
    $where="";

    if (isset($data['no_bahp']) && $data['no_bahp'] !=''){
      $where .=" and a.no_bapp = '".$data['no_bahp']."'";
    }

    //ciri apakah input desktop atau web
    $qry = $this->db->query("select kode_npk1 from spk.bapp_heading where no_bapp = '".$data['no_bahp']."' and tgl_bapp > now()");

    //apabila dibuat didesktop karena belum posting harian
    if($qry->num_rows() == 0){
      $sql = "SELECT a.lokasi,a.tm,b.kode_perkiraan ,c.status as status_perkiraan,c.nama_perkiraan,b.kode_activity as jenis_pekerjaan,
                               sum(a.bulan_ini) as bulan_ini,a.bulan_tanam,a.tahun_tanam,to_char(a.periode_panen,'DD/MM/YYYY') as periode_panen,coalesce(d.persen_retensi,0) as persen_retensi
                              FROM spk.bapp_detail a
                              left join spk.bapp_heading x on a.no_bapp=x.no_bapp
                              left join accounting.setup_kode_activity b on a.kode_pt=b.kode_pt and a.jenis_pekerjaan=b.kode_activity
                              left join accounting.setup_kode_perkiraan c on b.kode_pt=c.kode_pt and b.kode_perkiraan=c.kode_perkiraan
                              left join spk.kontrak_heading d on x.no_kontrak=d.no_kontrak AND x.kode_pt = d.kode_pt
                              WHERE a.no_bapp='".$data['no_bahp']."' group by  a.lokasi,a.tm,b.kode_perkiraan ,c.status,c.nama_perkiraan,
                              b.kode_activity,a.bulan_tanam,a.tahun_tanam,a.periode_panen,d.persen_retensi 
                              ";

      $sql .= " union
              SELECT '' as lokasi,'' as tm,b.kode_perkiraan as kode_perkiraan,'K' as status_perkiraan,c.nama_perkiraan as nama_perkiraan,'' as jenis_pekerjaan,
                  x.nilai_total_retensi AS bulan_ini,'-' as bulan_tanam,'-' as tahun_tanam,'' AS periode_panen,coalesce(d.persen_retensi,0) as persen_retensi
                              FROM spk.bapp_heading x 
                              left join accounting.setup_otomatis_jurnal b on x.kode_pt=b.kode_pt and b.kode_transaksi='017'
                              left join accounting.setup_kode_perkiraan c on b.kode_pt=c.kode_pt and b.kode_perkiraan=c.kode_perkiraan
                              left join spk.kontrak_heading d on x.no_kontrak=d.no_kontrak AND x.kode_pt = d.kode_pt
                              WHERE x.no_bapp='".$data['no_bahp']."' 
                union
                SELECT '-' as lokasi, '-' as tm,b.kode_perkiraan ,'K' as status_perkiraan,c.nama_perkiraan,b.kode_activity as jenis_pekerjaan,
                coalesce(a.pot_solar,0) as bulan_ini, '-' as  bulan_tanam, '-' as tahun_tanam,'' as periode_panen,0 as nilai_retensi
               FROM accounting.realisasi_solar a
               left join accounting.setup_otomatis_jurnal b on a.kode_pt=b.kode_pt and b.kode_transaksi='013' and trim(kel) = '1'
               left join accounting.setup_kode_perkiraan c on b.kode_pt=c.kode_pt and b.kode_perkiraan=c.kode_perkiraan
               WHERE a.bapp='".$data['no_bahp']."' and a.is_approved='t' group by b.kode_perkiraan ,b.sts,c.nama_perkiraan,b.kode_activity ,a.pot_solar  ";
      $sql .= "ORDER BY lokasi desc";

      $query = $this->db->query($sql);
    //apabila dibuat di web
     }else{
      $query = $this->db->query("sSELECT a.lokasi,a.tm,b.kode_perkiraan ,'D' as status_perkiraan,c.nama_perkiraan,b.kode_activity as jenis_pekerjaan,
                               sum(a.bulan_ini) as bulan_ini,a.bulan_tanam,a.tahun_tanam,to_char(a.periode_panen,'DD/MM/YYYY') as periode_panen,coalesce(x.nilai_total_retensi,0) as nilai_retensi
                              FROM spk.bapp_detail a
                              left join spk.bapp_heading x on a.no_bapp=x.no_bapp
                              left join accounting.setup_otomatis_jurnal b on a.kode_pt=b.kode_pt and b.kode_transaksi='013' and b.sts='D'
                              left join accounting.setup_kode_perkiraan c on b.kode_pt=c.kode_pt and b.kode_perkiraan=c.kode_perkiraan

                              WHERE 1=1 ".$where." group by  a.lokasi,a.tm,b.kode_perkiraan ,b.sts,c.nama_perkiraan,b.kode_activity,a.bulan_tanam,a.tahun_tanam,a.periode_panen,x.nilai_total_retensi
                              union 
                              SELECT '-' as lokasi, '-' as tm,b.kode_perkiraan ,'K' as status_perkiraan,c.nama_perkiraan,b.kode_activity as jenis_pekerjaan,
                               sum(coalesce(a.uang_muka)) as bulan_ini, '-' as  bulan_tanam, '-' as tahun_tanam,'' as periode_panen,coalesce(a.nilai_total_retensi) as nilai_retensi
                              FROM spk.bapp_heading a
                              left join accounting.setup_otomatis_jurnal b on a.kode_pt=b.kode_pt and b.kode_transaksi='015'
                              left join accounting.setup_kode_perkiraan c on b.kode_pt=c.kode_pt and b.kode_perkiraan=c.kode_perkiraan
                              WHERE a.no_bapp='".$data['no_bahp']."' group by b.kode_perkiraan ,b.sts,c.nama_perkiraan,b.kode_activity,a.nilai_total_retensi
                              ");
    }
    

    return $query->result();
  }

  public function fetch_data_retensi($data,$limit ='', $offset ='',$filter = 'and') {

        $where = "";
        $limitOffset = "";

        if(isset($data['search']) && $data['search'] != ''){
            $where .= " and (upper(a.kode_pt) like '%".$data['search'] ."%'";
            $where .= " or upper(b.nama_pt) like '%".$data['search'] ."%'"; 
            $where .= " or upper(a.no_retensi) like '%".$data['search'] ."%'";
            $where .= " or upper(a.no_kontrak) like '%".$data['search'] ."%')";
        }
        if (isset($data['kode_pt']) && $data['kode_pt'] != ""){
             $where .= " and upper(a.kode_pt) = '".$data['kode_pt'] ."' "; 
        }
        
        if (isset($data['no_retensi']) && $data['no_retensi'] != ""){
             $where .= " and upper(a.no_retensi) = '".$data['no_retensi'] ."' "; 
        }

        if (isset($data['no_kontrak']) && $data['no_kontrak'] != ""){
             $where .= " and upper(a.no_kontrak) = '".$data['no_kontrak'] ."' "; 
        }

        if ($filter == 'or' && $this->session->userdata['session_hak']['is_admin'] != 't'){
          $where .= " and a.id_posting='".$this->session->userdata['logged_in']['npk']."'" ;
        }
        
        if (($limit !='') || ($offset != '')){
          $limitOffset .="limit ".$limit." offset ".$offset;
        }


        $query = $this->db->query("select a.*,b.nama_pt FROM spk.retensi_heading a
                                    LEFT JOIN accounting.tperusahaan b ON a.kode_pt=b.kode_pt
                                    where 1=1 ".$where." 
                                    ORDER BY a.insert_date desc ".$limitOffset);

        if ($query->num_rows() > 0) {
          return $query->result() ;
        }else{ 
          return false;
        }
    }

    public function model_list_no_spk($param){
        $where ="";
        if (isset($param['kode_pt']) && $param['kode_pt'] != '') {
          $where .= "AND kode_pt = '".$param['kode_pt']."'";
        }   
        $query = $this->db->query("SELECT no_kontrak as no_spk,persen_retensi FROM spk.kontrak_heading 
                                  WHERE tgl_posting_retensi is NULL AND is_approved = 't' ".$where." ORDER BY no_spk");
        return $query->result() ;
    }

    public function model_last_retensi($site_id){
        $this->db->trans_start();

        $query = $this->db->query("SELECT (CASE WHEN (trim(substring(no_retensi from 5 for 3)) IS NULL OR trim(substring(no_retensi from 5 for 3)) = ' ') 
                                  THEN '0' ELSE trim(substring(no_retensi from 5 for 3)) END) AS no_akhir
                                  FROM spk.retensi_heading
                                  WHERE trim(substring(no_retensi from 9 for 5)) = '".$site_id."'
                                  AND CAST(coalesce(
                                    (CASE WHEN (trim(substring(no_retensi from 18 for 4)) IS NULL OR trim(substring(no_retensi from 18 for 4)) = '') 
                                    THEN '0' ELSE trim(substring(no_retensi from 18 for 4)) 
                                    END) ,'0') as integer) = date_part('year', now())
                                  AND CAST(coalesce(
                                    (CASE WHEN (trim(substring(no_retensi from 15 for 2)) IS NULL OR trim(substring(no_retensi from 15 for 2)) = '') 
                                    THEN '0' ELSE trim(substring(no_retensi from 15 for 2)) 
                                    END) ,'0') as integer) = date_part('month', now())
                                  AND trim(substring(no_retensi from 23 for 2)) = ( SELECT no_lokasi FROM accounting.tperusahaan where kode_pt = '".$site_id."')
                                  AND id_posting = '".$this->session->userdata['logged_in']['npk']."' group by no_retensi order by no_akhir");
        $this->db->trans_complete();

        $json = array();
        foreach ($query->result() as $row) {
            $json[] = array("no_akhir"=>$row->no_akhir);
        }

        $rtnData = array('rtnData'=>$json);
        print json_encode($rtnData);
    }

    public function model_bahp_by_spk($no_spk) {
        $no_spk = str_replace('_','/',$no_spk);
        $query = $this->db->query("SELECT no_bapp,nilai_inti FROM spk.bapp_heading WHERE no_kontrak = '".$no_spk."'");

        $json = array();
        foreach ($query->result() as $row) {
            $json[] = array("no_bapp"=>$row->no_bapp,
                            "nilai_inti"=>$row->nilai_inti);
        }

        $bappHeading = array('bappHeading'=>$json);
        print json_encode($bappHeading);
    }

    public function model_proses_retensi($param){
          $this->db->trans_start();
          $query1 = $this->db->query("DELETE FROM spk.retensi_heading 
                                      WHERE kode_pt = '".$param['kode_pt']."' 
                                      and no_retensi = '".$param['no_retensi']."'");

          $query3 = $this->db->query("INSERT INTO spk.retensi_heading 
                                      VALUES (?,?,?,?,?,?,?,?,?,?,
                                              ?,?,?,?,?,?,?)",
                                        array($param['kode_pt'],
                                              $param['no_retensi'],
                                              $param['lokasi'],
                                              $param['no_spk'],
                                              $param['tgl_retensi'],
                                              $param['total_retensi'],
                                              $param['total_bahp'],
                                              '2',
                                              $this->session->userdata['logged_in']['npk'],                                 
                                              NULL,
                                              $param['kode_npk1'],
                                              $param['kode_npk2'],
                                              $param['kode_npk3'],
                                              $param['kode_npk4'],
                                              $param['kode_npk5'],
                                              'f',
                                              'now()'));
       
          for($i = 0; $i<count($param['kode_hidden']); $i++){

              $nobahp   = $param['no_bahp'][$i];
              $jml_bahp = $this->tool_model->getAmount($param['jml_bahp'][$i]);

              $query2 = $this->db->query("DELETE FROM spk.retensi_detail 
                                WHERE kode_pt = '".$param['kode_pt']."' 
                                and no_retensi = '".$param['no_retensi']."'
                                and no_bahp = '".$param['kode_hidden'][$i]."'");

              $query4 = $this->db->query("INSERT INTO spk.retensi_detail 
                                          VALUES (?,?,?,?,?,?)",
                                          array($param['kode_pt'],
                                                $param['no_retensi'],
                                                $nobahp,
                                                $jml_bahp,
                                                '2',
                                                'now()'));

              $query5 = $this->db->query("UPDATE spk.bapp_heading SET tgl_posting_retensi = '".date('d/m/Y')."' WHERE kode_pt='".$param['kode_pt']."' AND no_bapp = '".$nobahp."'");
         }

        //insert authorisasi
            $data['site'] = $param['kode_pt'];
            $data['modul'] = 'RETENSI';
            $data['no_transaksi']  =$param['no_retensi'];
            $data['url_doc'] = 'spk/cetak_retensi/'.$param['kode_pt'].'/'.str_replace('/','_',$param['no_retensi']);
            $data['table'] = 'spk.retensi_heading';
            $data['field'] = 'no_retensi';

            $tingkat=1;
            $this->db->query("delete from approval where no_transaksi='".$param['no_retensi']."'");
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
              $data['no_npk'] = $param['kode_npk3'];
              $data['tingkat'] = $tingkat++;
              $data['send'] = 'true';
              $this->tool_model->add_approval($data);
            }
            if(trim($param['kode_npk4']) !=''){
              $data['no_npk'] = $param['kode_npk4'];
              $data['tingkat'] = $tingkat++;
              $data['send'] = 'true';
              $this->tool_model->add_approval($data);
            }
            if(trim($param['kode_npk5']) !=''){
              $data['no_npk']=$param['kode_npk5'];
              $data['tingkat']=$tingkat++;
              $this->tool_model->add_approval($data);
            }
         
            $container = $notiket;
            $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
            'insert : retensi | '.
            'data : '.$container;
            $this->master->log($string);

         $query6 = $this->db->query("UPDATE spk.kontrak_heading SET tgl_posting_trans_retensi = '".date('d/m/Y')."' WHERE kode_pt='".$param['kode_pt']."' AND no_kontrak = '".$param['no_spk']."'");

        $this->db->trans_complete();
        if ($this->db->trans_status() === FALSE) {
          return false;
        }else{
          return true;
        } 
    }

    public function model_update_retensi($param){
        //insert detail & header
        $this->db->trans_start();
        $query1 = $this->db->query("UPDATE spk.retensi_heading 
                                    SET flag = '1'
                                    WHERE kode_pt = ?
                                    AND no_retensi = ?",
                                    array($param['kode_pt'],
                                    $param['no_retensi']));

        $query2 = $this->db->query("UPDATE spk.retensi_detail 
                                  SET flag = '1'
                                  WHERE kode_pt = '".$param['kode_pt']."'
                                  AND no_retensi = '".$param['no_retensi']."'");

         //delete approval
        $this->tool_model->delete_approval($param['no_retensi']);
        //end delete approval

        $container = $param['no_retensi'];
        $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
        'buka kunci : Update Retensi (SPK) | '.
        'data : '.$container;
        $this->master->log($string);
        
        $this->db->trans_complete();
        if ($this->db->trans_status() === FALSE) {
          return false;
        }else{
          return true;
        } 
  }

  public function model_hapus_retensi($param){
      $this->db->trans_start();

      for($i = 0; $i<count($param['no_bapp']) ; $i++){
        $query1 = $this->db->query("DELETE FROM spk.retensi_detail
                                    WHERE kode_pt = ?
                                    AND no_retensi = ?
                                    AND no_bahp = ?",
                                    array($param['site'],
                                    $param['no_retensi'],
                                    $param['no_bapp'][$i]));
        
        $query5 = $this->db->query("UPDATE spk.bapp_heading SET tgl_posting_retensi = NULL WHERE kode_pt='".$param['kode_pt']."' AND no_bapp = '".$param['no_bapp'][$i]."'");

        $container = $param['no_bapp'][$i];
        $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
        'hapus : detail retensi '.$param['no_retensi'].' | '.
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

  public function model_delete_retensi($param){
    $this->db->trans_start();
    $query1 = $this->db->query("DELETE FROM spk.retensi_detail
                                WHERE kode_pt = ?
                                AND no_retensi = ?",
                                array($param['kode_pt'],
                                $param['no_retensi']));
    $query2 = $this->db->query("DELETE FROM spk.retensi_heading
                                WHERE kode_pt = ?
                                AND no_retensi = ?",
                                array($param['kode_pt'],
                                $param['no_retensi']));

    $query3 = $this->db->query("UPDATE spk.kontrak_heading SET tgl_posting_trans_retensi = NULL WHERE kode_pt='".$param['kode_pt']."' AND no_kontrak = '".$param['no_spk']."'");
    
    $container = $param['no_retensi'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'delete : heading retensi | '.
    'data : '.$container;
    $this->master->log($string);
    

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function model_retensi_heading($site_id,$no_retensi){
      $no = str_replace('_','/',$no_retensi);
      $where = ''; 
      $query = $this->db->query("SELECT a.*,mb1.nama as nama_npk1,mb2.nama as nama_npk2,mb3.nama as nama_npk3,mb4.nama as nama_npk4,mb5.nama as nama_npk5
                                FROM spk.retensi_heading a
                                LEFT JOIN payroll.master_biodata mb1 on a.kode_npk1 = mb1.no_npk
                                LEFT JOIN payroll.master_biodata mb2 on a.kode_npk2 = mb2.no_npk
                                LEFT JOIN payroll.master_biodata mb3 on a.kode_npk3 = mb3.no_npk
                                LEFT JOIN payroll.master_biodata mb4 on a.kode_npk4 = mb4.no_npk
                                LEFT JOIN payroll.master_biodata mb5 on a.kode_npk5 = mb5.no_npk
                                WHERE a.kode_pt = '".$site_id."' AND no_retensi = '".$no."'".$where);
      return $query->result() ;
  }

  public function model_retensi_detail($site_id,$no_retensi){

      $where = '';
      if ($site_id != 'empty') {
        $where  = " AND kode_pt = '".$site_id."'";
      }

      if ($no_retensi != 'empty') {
        $no_retensi = str_replace('_','/',$no_retensi);
        $where  = " AND no_retensi = '".$no_retensi."'";
      }

      
      $query = $this->db->query("SELECT * FROM spk.retensi_detail WHERE 1=1 ".$where);

      return $query->result() ;
  }

  public function record_count_tk($filter) {
    $where = "";
      if ($filter['search'] != ""){
        $where .= " AND upper(b.kode_pt) like '%".$filter['search'] ."%'";
        $where .= " OR upper(a.no_ppk) like'%".$filter['search'] ."%'";                
      }

      if ($filter['date'] == "") {
        $filter['date'] = date('Y-m-d');
      }

      $query =  $this->db->query("SELECT * 
              FROM spk.tutup_kontrak a
              INNER JOIN accounting.tperusahaan b on a.kode_pt=b.kode_pt
              WHERE a.status_trx ='1' and id_posting = '".$this->session->userdata['logged_in']['npk']."' 
              AND a.tgl_posting IS NULL ".$where);
      return $query->num_rows();
  }

  public function fetch_data_tk($limit, $offset, $filter) {
    $where = "";
    if ($filter['search'] != ""){
      $where .= " AND (upper(b.kode_pt) like '%".$filter['search'] ."%'";
      $where .= " OR upper(a.no_ppk) like'%".$filter['search'] ."%')";                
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
              a.no_tk,
              to_char(a.tgl_tutup_kontrak,'DD/MM/YYYY') as tgl_transaksi,
              b.nama_pt 
              FROM spk.tutup_kontrak a
              INNER JOIN accounting.tperusahaan b on a.kode_pt=b.kode_pt
              WHERE a.status_trx ='1' and a.tgl_posting IS NULL ".$where.
              "ORDER BY no_tk limit ".$limit." offset ".$offset);

    return $query->result() ;
  }

  public function model_last_tk($site_id){
      $this->db->trans_start();
      $query = $this->db->query("SELECT (CASE WHEN (trim(substring(no_tk from 4 for 3)) IS NULL OR trim(substring(no_tk from 4 for 3)) = ' ') 
                                THEN '0' ELSE trim(substring(no_tk from 4 for 3)) END) AS no_akhir
                                FROM spk.tutup_kontrak
                                WHERE trim(substring(no_tk from 8 for 5)) = '".$site_id."'
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_tk from 17 for 4)) IS NULL OR trim(substring(no_tk from 19 for 4)) = '') 
                                  THEN '0' ELSE trim(substring(no_tk from 17 for 4)) 
                                  END) ,'0') as integer) = date_part('year', now())
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_tk from 14 for 2)) IS NULL OR trim(substring(no_tk from 14 for 2)) = '') 
                                  THEN '0' ELSE trim(substring(no_tk from 14 for 2)) 
                                  END) ,'0') as integer) = date_part('month', now())
                                AND trim(substring(no_tk from 22 for 2)) = ( SELECT no_lokasi FROM accounting.tperusahaan where kode_pt = '".$site_id."')
                                AND id_posting = '".$this->session->userdata['logged_in']['npk']."' group by no_tk  order by no_tk DESC limit 1");
      $this->db->trans_complete();

      $json = array();
      foreach ($query->result() as $row) {
          $json[] = array("no_akhir"=>$row->no_akhir);
      }

      $tkData = array('tkData'=>$json);
      print json_encode($tkData);
  }

  public function model_proses_tk($data){
      $this->db->trans_start();
      $query1 = $this->db->query("DELETE FROM spk.tutup_kontrak 
                                  WHERE kode_pt = ?
                                  AND no_tk = ?",
                                  array($data['site'],
                                        $data['no_tk']));

      $query2 = $this->db->query("INSERT INTO spk.tutup_kontrak 
                                  VALUES (?,?,?,?,?,?,?,?,?,?,
                                          ?,?,?,?,?,?,?,?)",
                                  array(
                                  $data['site'],
                                  $data['no_tk'],
                                  $data['no_kontrak'],
                                  $data['tgl_transaksi'],
                                  $data['lama_retensi'],
                                  $data['keterangan'],
                                  $data['kode_npk1'],
                                  $data['kode_npk2'],
                                  $data['kode_npk3'],
                                  $data['kode_npk4'],
                                  $data['kode_npk5'],
                                  '2',
                                  NULL,
                                  'f',
                                  '1',
                                  $this->session->userdata['logged_in']['npk'],
                                  $data['lama_retensi_kontrak'],
                                  'now()'));

      $query3 = $this->db->query("UPDATE spk.kontrak_heading 
                                  SET status_kontrak = '2',
                                  lama_retensi_baru = ?,
                                  tgl_tutup_kontrak = ?
                                  WHERE kode_pt = ?
                                  AND no_kontrak = ?",
                                  array(
                                    $data['lama_retensi'],
                                    $data['tgl_transaksi'],
                                    $data['site'],
                                    $data['no_kontrak'])
                                );

      //insert authorisasi
      $data['site'] = $data['site'];
      $data['modul'] = 'Tutup kontrak';
      $data['no_transaksi']  =$data['no_transaksi'];
      $data['url_doc'] = 'spk/cetak_tk/'.$data['no_transaksi'];
      $data['table'] = 'spk.tutup_kontrak';
      $data['field'] = 'no_tk';

      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'open key : trans tutup kontrak | '.
      'data : '.$data['no_transaksi'];
      $this->master->log($string);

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
       //end insert authorisasi
      $this->db->trans_complete();
      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
        return true;
      } 
  }

  public function model_trans_tk($param){
        $where = '';
        //a.kode_pt = '".$param['site_id']."'
        $where .= " AND a.no_tk = '".$param['no_transaksi']."'";

        if(isset($param['site_id']) OR $param['site_id'] != '') {
          $where .= " AND a.kode_pt = '".$param['site_id']."'";
        }
        $query = $this->db->query("SELECT
                                        A.kode_pt,
                                        C.nama_pt,
                                        A.no_tk,
                                        to_char(A.tgl_tutup_kontrak,'DD/MM/YYYY') AS tgl_tutup_kontrak,
                                        A.no_kontrak,
                                        to_char(b.tgl_kontrak, 'DD/MM/YYYY') AS tgl_kontrak,
                                        to_char(b.tgl_mulai, 'DD/MM/YYYY') AS tgl_mulai,
                                        to_char(b.tgl_akhir, 'DD/MM/YYYY') AS tgl_akhir,
                                        A.lama_retensi,
                                        A.lama_retensi_kontrak,
                                        A.no_npk1 as kode_npk1,
                                        A.no_npk2 as kode_npk2,
                                        A.no_npk3 as kode_npk3,
                                        A.no_npk4 as kode_npk4,
                                        A.no_npk5 as kode_npk5,
                                        b1.kode_kontraktor,
                                        b1.nama_kontraktor,
                                        COALESCE (NULLIF (b.nama_proyek,''),'-') AS nama_proyek,
                                        b.nilai_kontrak as total_kontrak,
                                        sum(b3.nilai_inti) as total_bahp,
                                        b2.kelompok,
                                        b2.nama_kelompok,
                                        d.nama AS nama_npk1,
                                        e.nama AS nama_npk2,
                                        f.nama AS nama_npk3,
                                        G.nama AS nama_npk4,
                                        h.nama AS nama_npk5,
                                        i.nama_organisasi AS jabatan1,
                                        j.nama_organisasi AS jabatan2,
                                        K.nama_organisasi AS jabatan3,
                                        l.nama_organisasi AS jabatan4,
                                        M.nama_organisasi AS jabatan5,
                                        n.id_approval AS id_approval1,
                                        o.id_approval AS id_approval2,
                                        P.id_approval AS id_approval3,
                                        q.id_approval AS id_approval4,
                                        r.id_approval AS id_approval5,
                                        to_char(
                                          n.tgl_approval,
                                          'DD/MM/YYYY'
                                        ) AS tgl_approval1,
                                        to_char(
                                          o.tgl_approval,
                                          'DD/MM/YYYY'
                                        ) AS tgl_approval2,
                                        to_char(
                                          P.tgl_approval,
                                          'DD/MM/YYYY'
                                        ) AS tgl_approval3,
                                        to_char(
                                          q.tgl_approval,
                                          'DD/MM/YYYY'
                                        ) AS tgl_approval4,
                                        to_char(
                                          r.tgl_approval,
                                          'DD/MM/YYYY'
                                        ) AS tgl_approval5,
                                        a.flag
                                      FROM
                                        spk.tutup_kontrak A
                                      INNER JOIN spk.kontrak_heading b ON A .kode_pt = b.kode_pt
                                      AND A .no_kontrak = b.no_kontrak
                                      LEFT JOIN spk.master_kontraktor b1 ON A .kode_pt = b1.kode_pt
                                      AND b.kode_kontraktor = b1.kode_kontraktor
                                      LEFT JOIN spk.master_kelompok_pekerjaan b2 ON b.kelompok = b2.kelompok
                                      LEFT JOIN spk.bapp_heading b3 ON A .kode_pt = b3.kode_pt
                                      AND b.no_kontrak = b3.no_kontrak
                                      INNER JOIN accounting.tperusahaan C ON A .kode_pt = C .kode_pt
                                      LEFT JOIN payroll.master_biodata d ON A .no_npk1 = d.no_npk
                                      LEFT JOIN payroll.master_biodata e ON A .no_npk2 = e.no_npk
                                      LEFT JOIN payroll.master_biodata f ON A .no_npk3 = f.no_npk
                                      LEFT JOIN payroll.master_biodata G ON A .no_npk4 = G .no_npk
                                      LEFT JOIN payroll.master_biodata h ON A .no_npk5 = h.no_npk
                                      LEFT JOIN payroll.master_kelompok_organisasi i ON d.bagian = i.kode_organisasi
                                      AND i.kelompok_organisasi = '6'
                                      LEFT JOIN payroll.master_kelompok_organisasi j ON e.bagian = j.kode_organisasi
                                      AND j.kelompok_organisasi = '6'
                                      LEFT JOIN payroll.master_kelompok_organisasi K ON f.bagian = K .kode_organisasi
                                      AND K .kelompok_organisasi = '6'
                                      LEFT JOIN payroll.master_kelompok_organisasi l ON G .bagian = l.kode_organisasi
                                      AND l.kelompok_organisasi = '6'
                                      LEFT JOIN payroll.master_kelompok_organisasi M ON h.bagian = M .kode_organisasi
                                      AND M .kelompok_organisasi = '6'
                                      LEFT JOIN approval n ON n.no_transaksi = A .no_tk
                                      AND n.no_npk = A .no_npk1
                                      LEFT JOIN approval o ON o.no_transaksi = A .no_tk
                                      AND o.no_npk = A .no_npk2
                                      LEFT JOIN approval P ON P .no_transaksi = A .no_tk
                                      AND P .no_npk = A .no_npk3
                                      LEFT JOIN approval q ON q.no_transaksi = A .no_tk
                                      AND q.no_npk = A .no_npk4
                                      LEFT JOIN approval r ON r.no_transaksi = A .no_tk
                                      AND r.no_npk = A .no_npk5                        
                                    WHERE 1=1 ".$where."
                                    GROUP BY A.kode_pt,C .nama_pt,
                                            A.no_tk,
                                            A.tgl_tutup_kontrak,
                                            A.no_kontrak,
                                            b.tgl_kontrak,
                                            b.tgl_mulai,
                                            b.tgl_akhir,
                                            A.lama_retensi,
                                            A.lama_retensi_kontrak,
                                            b1.kode_kontraktor,
                                            b1.nama_kontraktor,
                                            b.nama_proyek,
                                            b.nilai_kontrak,
                                            b2.kelompok,
                                            b2.nama_kelompok,
                                            d.nama,
                                            e.nama,
                                            f.nama,
                                            G.nama,
                                            h.nama,
                                            i.nama_organisasi,
                                            j.nama_organisasi,
                                            K.nama_organisasi,
                                            l.nama_organisasi,
                                            M.nama_organisasi,
                                            n.id_approval,
                                            o.id_approval,
                                            P.id_approval,
                                            q.id_approval,
                                            r.id_approval,
                                            n.tgl_approval,
                                            o.tgl_approval,
                                            P.tgl_approval,
                                            q.tgl_approval,
                                            r.tgl_approval,
                                            A.no_npk1,
                                            A.no_npk2,
                                            A.no_npk3,
                                            A.no_npk4,
                                            A.no_npk5,
                                            A.flag");
        return $query->result() ;
  }

  public function model_update_tk($param){
      //insert detail & header
      $this->db->trans_start();
      $query1 = $this->db->query("UPDATE spk.tutup_kontrak 
                                  SET flag = '1'
                                  WHERE kode_pt = ?
                                  AND no_tk = ?",
                                  array($param['site'],
                                  $param['no_transaksi']));

      $query3 = $this->db->query("UPDATE spk.kontrak_heading 
                                    SET status_kontrak = '1',
                                    lama_retensi_baru = ?,
                                    tgl_tutup_kontrak = ?
                                    WHERE kode_pt = ?
                                    AND no_kontrak = ?",
                                    array(
                                      $param['lama_retensi_kontrak'],
                                      $param['tgl_akhir'],
                                      $param['site'],
                                      $param['no_kontrak'])
                                  );


      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'open key : update tutup kontrak | '.
      'data : '.$param['no_transaksi'];

      //delete approval
      $this->tool_model->delete_approval($param['no_transaksi']);
      //end delete approval

      $this->db->trans_complete();
      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
        return true;
      } 
  }

  public function model_delete_tk($param,$status){
      $this->db->trans_start();

      $query1 = $this->db->query("DELETE FROM spk.tutup_kontrak
                                  WHERE kode_pt = ?
                                  AND no_tk = ?
                                  AND no_kontrak = ?",
                                  array($param['site'],
                                  $param['no_tk'],
                                  $param['no_kontrak']));

      $container = $param['no_tk'];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'delete : detail trans tutup kontrak | '.
      'data : '.$container;
      $this->master->log($string);

      $this->db->trans_complete();
      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
        return true;
      } 
  }

  public function model_list_no_spk_retensi($param){
        $where ="";
        if (isset($param['kode_pt']) && $param['kode_pt'] != '') {
          $where .= "AND kode_pt = '".$param['kode_pt']."'";
        }   
        $query = $this->db->query("SELECT * FROM spk.vw_spk_retensi WHERE tgl_posting_trans_retensi is NULL AND is_approved = 't' AND is_reten = '1' ".$where." ORDER BY no_spk");
        return $query->result() ;
    }

}
