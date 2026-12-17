<?php

Class Payroll_model extends CI_Model {


  // Read data from database to show data in admin page
    public function record_count($filter) {
      $where = "";
      $is_pay_aktivitas      =  $this->session->userdata['session_hak']['is_pay_aktivitas'];
      $is_pay_bulanan        =  $this->session->userdata['session_hak']['is_pay_bulanan'];
      $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        if ($filter != ""){
            $where .= "where upper(no_npk) like '%".$filter ."%'";
           

            $where .= " or upper(nama) like'%".$filter ."%'";                 
        }

        if($this->session->userdata['session_hak']['is_pay_aktivitas'] == 't' || $this->session->userdata['session_hak']['is_pay_aktivitas'] == 't'){
          if (strlen($where) == 0){
            $where .=' where (';
          }else{
            $where .=' and ( ';
          }

          if($this->session->userdata['session_hak']['is_pay_aktivitas'] == 't' && $this->session->userdata['session_hak']['is_pay_bulanan'] == 't'){
            $where .="status_gaji='2' or status_gaji='1'";
          }else if ($this->session->userdata['session_hak']['is_pay_aktivitas'] == 't'){
             $where .="status_gaji='2'";
          }else if ($this->session->userdata['session_hak']['is_pay_bulanan'] == 't'){
             $where .="status_gaji='1'";
          }
          $where .=")";
        }

        if ($this->session->userdata['session_hak']['is_admin'] != 't') {
           if (strlen($where) == 0){
            $where .=' where ';
          }else{
            $where .=' and ';
          }
          $where .= " kode_pt in (".$arrayTxt.")";
        }

       $query =  $this->db->query("select * from payroll.master_biodata ".$where);
       return $query->num_rows();
    }

    public function record_countKemandoran($filter,$data) {
      $arrayTxt              = implode( ',', $this->session->userdata['session_hak_pt']);
      $where = "";
        if ($filter != ""){
            $where .= " and (upper(b.nama_pt) like '%".$filter ."%'";
            $where .= " or upper(c.nama) like'%".$filter ."%'";   
            $where .= " or upper(a.kode_pt) like'%".$filter ."%'";   
            $where .= " or upper(a.npk_mandor) like'%".$filter ."%')";                 
        }
        if ($this->session->userdata['session_hak']['is_admin'] != 't') {
          
          $where .= "and  a.kode_pt in (".$arrayTxt.")";
        }

       if (isset($data['status_gaji']) && $data['status_gaji'] != '') {
          $where .= "AND a.status_gaji = '".$data['status_gaji']."'";
        } 

       $query =  $this->db->query("select * from payroll.setup_mandor_heading a
                join accounting.tperusahaan b on a.kode_pt=b.kode_pt
                join payroll.master_biodata c on a.npk_mandor = c.no_npk where 1=1 ".$where);
       return $query->num_rows();
    }




    // Fetch data according to per_page limit.
    public function fetch_data($limit, $offset,$filter) {
        $is_pay_aktivitas      =  $this->session->userdata['session_hak']['is_pay_aktivitas'];
        $is_pay_bulanan        =  $this->session->userdata['session_hak']['is_pay_bulanan'];
        $arrayTxt              = implode( ',', $this->session->userdata['session_hak_pt']);

        $where = "";
        if ($filter != ""){
           if (strlen($where) == 0){
            $where .=' where ';
            }else{
              $where .=' and ';
            }
            $where .= " (upper(a.no_npk) like '%".$filter ."%'";
            $where .= " or upper(a.nama) like'%".$filter ."%')";                 
        }

       //if($this->session->userdata['session_hak']['is_pay_aktivitas'] == 't' || $this->session->userdata['session_hak']['is_pay_aktivitas'] == 't'){
          
          if($this->session->userdata['session_hak']['is_pay_aktivitas'] == 't' && $this->session->userdata['session_hak']['is_pay_bulanan'] == 't'){
            if (strlen($where) == 0){
              $where .=' where (';
            }else{
              $where .=' and ( ';
            }
            $where .="a.status_gaji='2' or a.status_gaji='1' or a.status_gaji=''";
            $where .=")";
          }else if ($this->session->userdata['session_hak']['is_pay_aktivitas'] == 't' && $this->session->userdata['session_hak']['is_pay_bulanan'] == 'f'){
            if (strlen($where) == 0){
              $where .=' where (';
            }else{
              $where .=' and ( ';
            }
             $where .="a.status_gaji='2' or a.status_gaji=''";
             $where .=")";
          }else if ($this->session->userdata['session_hak']['is_pay_bulanan'] == 't' && $this->session->userdata['session_hak']['is_pay_aktivitas'] == 'f'){
            if (strlen($where) == 0){
              $where .=' where (';
            }else{
              $where .=' and ( ';
            }
             $where .="a.status_gaji='1' or a.status_gaji=''";
             $where .=")";
          }else{
            if (strlen($where) == 0){
              $where .=' where (';
            }else{
              $where .=' and ( ';
            }
            $where .="a.status_gaji='2' or a.status_gaji=''";
            $where .=")";
          }
          
      //}


        
       

        if ($this->session->userdata['session_hak']['is_admin'] != 't') {
         if (strlen($where) == 0){
            $where .=' where ';
          }else{
            $where .=' and ';
          }
          $where .= " a.kode_pt in (".$arrayTxt.")";
        }


        $query = $this->db->query("select a.no_npk,a.nama,a.bagian ,a.kode_pt,a.status_biodata,
                                  (select nama_organisasi from payroll.master_kelompok_organisasi e where a.bagian=e.kode_organisasi and e.kelompok_organisasi='6') as nama_jabatan
                                  from payroll.master_biodata a ".$where." ORDER BY a.insert_date DESC, a.no_npk limit ".$limit." offset ".$offset   );

        if ($query->num_rows() > 0) {
          return $query->result() ;
        }
        else{
          return false;
        }
    }

       // Fetch data according to per_page limit.
    public function fetch_dataKemandoran($limit, $offset,$filter,$data) {
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where = "";
        if ($filter != ""){
            $where .= "and (upper(b.nama_pt) like '%".$filter ."%'";
            $where .= " or upper(c.nama) like'%".$filter ."%'";  
            $where .= " or upper(a.kode_pt) like'%".$filter ."%'";    
            $where .= " or upper(a.npk_mandor) like'%".$filter ."%')";              
        }

        if ($this->session->userdata['session_hak']['is_admin'] != 't') {
          $where .= "and a.kode_pt in (".$arrayTxt.")";
        }

        if (isset($data['status_gaji']) && $data['status_gaji'] != '') {
          $where .= "AND a.status_gaji = '".$data['status_gaji']."'";
        } 

        $query = $this->db->query("select a.kode_pt as site ,a.npk_mandor as mandor ,b.*,c.* from payroll.setup_mandor_heading a
                join accounting.tperusahaan b on a.kode_pt=b.kode_pt
                join payroll.master_biodata c on a.npk_mandor = c.no_npk where 1=1  ".$where."  ORDER BY a.insert_date desc limit ".$limit." offset ".$offset   );

        if ($query->num_rows() > 0) {
          return $query->result() ;
        }
        else{
          return false;
        }
    }

    public function fetch_dataTransaksiHarian($limit, $offset, $filter) {

        $where = "";
        $filter_pt = "";
        if ($filter['search'] != ""){
            $where .= "and upper(a.npk_mandor) like '%".$filter['search'] ."%'";
            $where .= " or upper(c.nama) like'%".$filter['search'] ."%'";                 
        }

        if ($filter['date'] == "") {
            $filter['date'] = date('Y-m-d');
        }

        if ($filter['status'] == "") {
            $filter['status'] = "2";
        }

        if ($filter['kode_pt'] != "") {
          $filter_pt = "and a.kode_pt = '".$filter['kode_pt']."'";
        }

        $query = $this->db->query("select a.kode_pt as site,a.kode_dept,a.status_gaji , b.nama_pt, a.npk_mandor as mandor, c.nama, date(a.tgl_register) as tgl_register 
                from payroll.transaksi_aktifitas_heading a
                join accounting.tperusahaan b on a.kode_pt=b.kode_pt
                join payroll.master_biodata c on a.npk_mandor = c.no_npk 
                where a.flag != '3' 
                ".$filter_pt ."
                and id_posting = '".$this->session->userdata['logged_in']['npk']."' 
                and date(a.tgl_register) = '".$filter['date']."' 
                and status_closing != '2'
                and a.status_gaji = '".$filter['status']."'".$where."  ORDER BY a.kode_pt desc limit ".$limit." offset ".$offset   );
        
        if ($query->num_rows() > 0) {
          return $query->result() ;
        }
        else{
          return false;
        }
    }

    


    function insert_kelompok_pekerjaan($data){
      //insert user
      $this->db->trans_start();
      $this->db->query("DELETE FROM payroll.master_kelompok_pekerjaan where kode_pt = '".$data['site_id']."'  and kode_dept = '".$data['kode_dept']."'");

      //loop for each code act
      for ($i = 0 ; $i < count($data['kode_activity']) ; $i++  ){
        $this->db->query("INSERT INTO payroll.master_kelompok_pekerjaan (kode_pt,kode_activity,nama_pekerjaan,kode_dept,flag,nilai_hk,insert_date) 
          VALUES('".$data['site_id']."',
                '".$data['kode_activity'][$i]."',
                '".$data['nama_pekerjaan'][$i]."',
                '".$data['kode_dept']."',
                1,
                ".$data['nilai_hk'][$i].",
                'now()')");
      }
      
      //$this->db->query('ANOTHER QUERY...');
      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
        return true;
      }
    }


    public function biodataPost($data){
      /*
        Data[1] => KODE_PT 
        Data[2] => NO_NPK  
        Data[3] => KODE_DEPT 
        Data[4] => NO_KTP 
        Data[5] => NAMA 
        Data[6] => NAMA_AYAH 
        Data[7] => ALAMAT_1 
        Data[8] => ALAMAT_2 
        Data[9] => ALAMAT_3 
        Data[10] => ALAMAT_4 
        Data[11] => POS_HOME 
        Data[12] => TELPON 
        Data[13] => HP 
        Data[14] => E_MAIL V 
        Data[15] => BAGIAN 
        Data[16] => KETERANGAN 
        Data[17] => TEMPAT_LAHIR 
        Data[18] => TGL_LAHIR
        Data[19] => TGL_MASUK 
        Data[20] => TGL_ANGKAT 
        Data[21] => TGL_KELUAR 
        Data[22] => JENIS_KELAMIN
        Data[23] => STATUS_KARYAWAN 
        Data[24] => AWAL_KONTRAK 
        Data[25] => AKHIR_KONTRAK 
        Data[26] => LOKASI 
        Data[27] => NPK_MANDOR  
        Data[28] => PENDIDIKAN 
        Data[29] => GOLONGAN 
        Data[30] => NO_NPWP 
        Data[31] => TGL_NPWP  
        Data[32] => POS_NPWP 
        Data[33] => NO_REKENING 
        Data[34] => NAMA_BANK 
        Data[35] => AN_BANK 
        Data[36] => vAL_NPWP_1 
        Data[37] => AL_NPWP_2
        Data[38] => AL_NPWP_3 
        Data[39] => AL_NPWP_4 
        Data[40] => TUNJ_1
        Data[41] => TUNJ_2
        Data[42] => TUNJ_3 
        Data[43] => TUNJ_4 
        Data[44] => TUNJ_5 
        Data[45] => TUNJ_6 
        Data[46] => STATUS_GAJI 
        Data[47] => FLAG 
        Data[48] => GAJI_POKOK 
        Data[49] => T_JABATAN 
        Data[50] => T_MAKAN 
        Data[51] => T_JMKK 
        Data[52] => T_JHT
        Data[53] => LEMBUR 
        Data[54] => P_PINJAMAN 
        Data[55] => SD_PINJAMAN 
        Data[56] => P_SP 
        Data[57] => P_KOP 
        Data[58] => P_MAKAN
        Data[59] => P_JMKK
        Data[60] => P_JHT
        Data[61] => TOTAL
        Data[62] => sts_makan
        Data[63] => sts_jabatan
        Data[64] => INSERT_DATE
        Data[65] => USER_INSERT
        Data[66] => EDIT_DATE
        Data[67] => USER_EDIT
        Data[68] => FOTO
        Data[69] => t_jkk_prs
        Data[70] => t_jkm_prs 
        Data[71] => t_jht_prs 
        Data[72] => t_jks_prs 
        Data[73] => p_jkk_prs 
        Data[74] => p_jkm_prs 
        Data[75] => p_jht_prs 
        Data[76] => p_jks_prs 
        Data[77] => p_jks_kry 
        Data[78] => p_jht_kry 
        Data[79] => STATUS KAWIN
        Data[80] => transport
        Data[81] => direktorat
        Data[82] => divisi
        Data[83] => sts_transport
        Data[84] => kode_bagian
        Data[85] => tgl_direktorat
        Data[86] => tgl_divisi
        Data[87] => tgl_dept
        Data[88] => tgl_bagian
        Data[89] => DEPT
      */

        $query = $this->db->query("INSERT INTO payroll.MASTER_BIODATA VALUES ('".$data[1]."', '".$data[2]."','".$data[3]."',
        '".$data[4]."','".$data[5]."', '".$data[6]."','".$data[7]."','".$data[8]."','".$data[9]."', '".$data[10]."', '".$data[11]."',
        '".$data[12]."','".$data[13]."','".$data[14]."', '".$data[15]."','".$data[16]."','".$data[17]."', ".$data[18].",".$data[19].", 
        ".$data[20].", ".$data[21].",'".$data[22]."', '".$data[23]."', ".$data[24].",".$data[25].", '".$data[26]."','".$data[27]."',
        '".$data[28]."', '".$data[29]."', '".$data[30]."', ".$data[31].", '".$data[32]."', '".$data[33]."', '".$data[34]."', '".$data[35]."',
        '".$data[36]."', '".$data[37]."','".$data[38]."', '".$data[39]."', '".$data[40]."', '".$data[41]."', '".$data[42]."', '".$data[43]."', 
        '".$data[44]."', '".$data[45]."', '".$data[46]."','".$data[47]."', '".$data[48]."', '".$data[49]."', '".$data[50]."', '".$data[51]."',
        '".$data[52]."', '".$data[53]."', '".$data[54]."', ".$data[55].", '".$data[56]."', '".$data[57]."', '".$data[58]."', '".$data[59]."', 
        '".$data[60]."', '".$data[61]."','".$data[62]."','".$data[63]."',".$data[64].",'".$data[65]."',".$data[66].",'".$data[67]."'
        ,'".$data[68]."',".$data[69].",".$data[70].",".$data[71].",".$data[72].",".$data[73].",".$data[74].",".$data[75].",".$data[76]."
        ,".$data[77].",".$data[78].",'".$data[79]."',".$data[80].",'".$data[81]."','".$data[82]."','".$data[83]."'
        ,'".$data[84]."',".$data[85].",".$data[86].",".$data[87].",".$data[88].",'',now(),'".$data[89]."','".$data[95]."','".$data[96]."',".$data[99].",".$data[98].",'".$data[97]."','2','".$data[100]."')");

        if ($query && isset($data[101])) {
          $this->set_status_biodata($data[1], $data[2], $data[101]);
        }

        //refresh store cache
        $param['kode_pt'] = $data[1];
        //$this->tool_model->store_cache($param,'reload','master_biodata');    
        //EOF refresh

        $data['kode_pt'] =  $data[1];
        $data['no_npk'] =  $data[2];
    
        $this->model_generate_cuti($data);
        if ($query){
          $this->master->log('Insert master karyawan');
          return true;
        }else{
          return false;
        }
    }

    /** Status biodata yang diizinkan (kolom payroll.master_biodata.status_biodata). */
    public static function status_biodata_list(){
      return array('KARYAWAN' => 'Karyawan', 'PETANI' => 'Petani');
    }

    /** Simpan status biodata (KARYAWAN / PETANI); nilai lain dianggap KARYAWAN. */
    public function set_status_biodata($kode_pt, $no_npk, $status){
      $status = strtoupper(trim((string) $status));
      if (!array_key_exists($status, self::status_biodata_list())) {
        $status = 'KARYAWAN';
      }
      return $this->db->query(
        "UPDATE payroll.master_biodata SET status_biodata = ? WHERE no_npk = ? AND kode_pt = ?",
        array($status, (string) $no_npk, (string) $kode_pt)
      );
    }

    public function modelSiteDetail($id,$dept_id){
      $condition = "kode_pt = '".$id."' and kode_dept = '".$dept_id."' order by kode_activity";
      $this->db->select('kode_pt,kode_activity,nama_pekerjaan,kode_dept,nilai_hk,flag,flag2');
      $this->db->from('payroll.master_kelompok_pekerjaan');
      $this->db->where($condition);
      $query = $this->db->get();


      $json = array();
      foreach ($query->result() as $row) {
          $json[] = array("kode_pt"=>$row->kode_pt,
                  "kode_activity"=>$row->kode_activity,
                  "nama_pekerjaan"=>$row->nama_pekerjaan,
                  "flag"=>$row->flag,
                  "flag2"=>$row->flag2,
                  "nilai_hk"=>$row->nilai_hk);
      }

      $data = array('data'=>$json);
      print json_encode($data);
    } 

    public function modelSiteDetailReport($param){
      $query = $this->db->query("SELECT a.kode_activity, b.nama_activity, b.level, a.kode_dept, a.nilai_hk, a.flag 
                                FROM payroll.master_kelompok_pekerjaan a 
                                INNER JOIN accounting.setup_kode_activity b on a.kode_pt = b.kode_pt and a.kode_activity = b.kode_activity
                                WHERE a.kode_pt = ? 
                                AND a.kode_dept = ? 
                                ORDER BY a.kode_activity",
                                array($param['kode_pt'],
                                $param['dept']));

      return $query->result();
    }

    public function modelSiteNameReport($id){
      $condition = "kode_pt = '".$id."'";
      $this->db->select('nama_pt');
      $this->db->from('accounting.tperusahaan');
      $this->db->where($condition);
      $this->db->limit(1);
      $query = $this->db->get();

      if ($query->num_rows() == 1) {
        foreach ($query->result() as $row){
            $nama_pt = $row->nama_pt;
        }
        return $nama_pt;
      } else {
        return false;
      }
    }

    public function modelAktivitasDetail($site_id, $dept_id){
      $query = $this->db->query("select a.kode_activity,a.nama_activity,a.level,a.satuan,b.nama_activity as nama_akumulasi from accounting.setup_kode_activity a
                                  left join accounting.setup_kode_activity b on a.kode_pt=b.kode_pt and a.kode_akumulasi=b.kode_activity
                                  where a.kode_pt = '".$site_id."' and a.dept = '".$dept_id."'                                   
                                  group by a.kode_activity,a.nama_activity,a.level,a.satuan,b.nama_activity order by a.kode_activity");

      $json = array();
      foreach ($query->result() as $row) {
          $json[] = array("KODE_ACTIVITY"=>$row->kode_activity,
                  "NAMA_ACTIVITY"=>$row->nama_activity,
                  "satuan"=>$row->satuan,
                  "LEVEL"=>$row->level,
                  "NAMA_AKUMULASI"=>$row->nama_akumulasi);
      }

      $data = array('data'=>$json);
      print json_encode($data);
    }

    public function modelHKPerNPK($site_id,$npk_id,$date){
      $query = $this->db->query("select CASE WHEN sum(hk) IS NULL THEN 0 ELSE sum(hk) END  as hk_total from payroll.transaksi_aktifitas_detail where kode_pt = '".$site_id."' and no_npk = '".$npk_id."' and date(tgl_register) = '".$date."'");

      $json = array();
      foreach ($query->result() as $row) {
          $json[] = array("hk_total"=>$row->hk_total);
      }

      $data = array('data'=>$json);
      print json_encode($data);
    }

    public function modelNilaiPerAct($site_id,$act_id){
      $query = $this->db->query("select nilai_hk 
        from payroll.master_kelompok_pekerjaan 
        where kode_pt = '".$site_id."' and kode_activity = '".$act_id."'");

      $json = array();
      foreach ($query->result() as $row) {
          $json[] = array("nilai_hk"=>$row->nilai_hk);
      }
      
      $data = array('data'=>$json);
      print json_encode($data);
    }

    public function modelAktivitasDetailFull($site_id, $dept_id){
      $query = $this->db->query("select kode_activity,nama_activity,level from accounting.setup_kode_activity where kode_pt = '".$site_id."' and dept = '".$dept_id."' and level = '5' group by kode_activity,nama_activity,level order by kode_activity");

      $json = array();
      foreach ($query->result() as $row) {
          $json[] = array("kode_activity"=>$row->kode_activity,
                  "nama_pekerjaan"=>$row->nama_activity,
                  "level"=>$row->level);
      }

      $data = array('data'=>$json);
      print json_encode($data);
    }

    public function record_countTransHarian($filter) {
      $where = "";
      $filter_pt = "";
      if ($filter['search'] != ""){
          $where .= "and upper(a.npk_mandor) like '%".$filter['search'] ."%'";
          $where .= " or upper(c.nama) like'%".$filter['search'] ."%'";                 
      }

      if ($filter['date'] == "") {
        $filter['date'] = date('Y-m-d');
      }

      if ($filter['status'] == "") {
        $filter['status'] = "2";
      }

      if ($filter['kode_pt'] != "") {
        $filter_pt = "and a.kode_pt = '".$filter['kode_pt']."'";
      }

       $query =  $this->db->query("select * 
                from payroll.transaksi_aktifitas_heading a
                join accounting.tperusahaan b on a.kode_pt=b.kode_pt
                join payroll.master_biodata c on a.npk_mandor = c.no_npk 
                where a.flag != '3'
                ".$filter_pt ."
                and id_posting = '".$this->session->userdata['logged_in']['npk']."' 
                and date(a.tgl_register) = '".$filter['date']."' 
                and a.status_gaji = '".$filter['status']."'
                and status_closing != '2'".$where);
       return $query->num_rows();
    }

    public function modelKemandoranHeader($param){
      $where = "";
      $where2="";
      $inti = (int)$param['kode_pt']-1;
      $plasma = (int)$param['kode_pt']+1;
      if ($param['kode_pt'] != '-') {
        $where = " AND (a.kode_pt = '".$param['kode_pt']."' or a.kode_pt = '".$inti ."' or a.kode_pt = '".$plasma."' )";
    $where2 = " or b.kode_pt = '".$inti ."' or b.kode_pt = '".$plasma."' ";
      }

      if ($param['lokasi'] != '2' and $param['lokasi'] != '') {
        $where = " AND a.lokasi = '".$param['lokasi']."'";
      }


      $query = $this->db->query("select a.npk_mandor as no_npk,a.kode_dept,a.status_gaji,b.nama 
                                from payroll.setup_mandor_heading a 
                                inner join payroll.master_biodata b on (a.kode_pt = b.kode_pt ".$where2.") and (a.npk_mandor = b.no_npk) 
                                WHERE 1=1 ".$where." order by b.nama");


      $json = array();
      foreach ($query->result() as $row) {
          $json[] = array("no_npk"=>$row->no_npk,
                  "kode_dept"=>$row->kode_dept,
                  "nama"=>$row->nama,
                  "status_gaji"=>$row->status_gaji
                  );
      }

      $data = array('data'=>$json);
      print json_encode($data);
    }

    public function model_heading_mandor($data){
      $json = array();
      $query = $this->db->query("SELECT COUNT(npk_mandor) as count, id_posting 
                                FROM payroll.transaksi_aktifitas_heading 
                                WHERE kode_pt = '".$data['site_id']."'
                                AND npk_mandor = '".$data['mandor_id']."'
                                AND date(tgl_register) = '".$data['date']."'
                                AND (id_posting != '".$this->session->userdata['logged_in']['npk']."' OR status_closing = '2')
                                GROUP BY id_posting");

      foreach ($query->result() as $row) {
          $json[] = array("count"=>$row->count,
                          "id_posting"=>$row->id_posting);
      }

      $data = array('data'=>$json);
      print json_encode($data);
    }

    public function modelKemandoranDetail($kode_pt,$kode_npk){
      $query = $this->db->query("SELECT a.npk_mandor, 
                                b.kode_pt, 
                                b.no_npk, 
                                b.nama,
                                b.t_jabatan,
                                b.t_makan,
                                b.t_transport,
                                c.kode_blok,
                                coalesce(b.gaji_pokok,0) as gaji_pokok
                                FROM payroll.setup_mandor_detail a 
                                INNER JOIN payroll.setup_mandor_heading c ON a.npk_mandor = c.npk_mandor AND a.kode_pt = c.kode_pt
                                LEFT JOIN payroll.master_biodata b on a.no_npk = b.no_npk  and a.kode_pt=b.kode_pt
                                WHERE a.kode_pt = '".$kode_pt."' and a.npk_mandor =  '".$kode_npk."' order by b.no_npk");

      if ($query->num_rows() > 0) {
        return $query->result() ;
      }else{
        return false;
      }
    }

    

    public function modelKemandoranDetailwithDate($kode_pt,$kode_npk,$date){
      $query = $this->db->query("SELECT a.KODE_PT as kode_pt,
                                a.NPK_MANDOR as npk_mandor,
                                a.TGL_REGISTER as tgl_register,
                                a.NO_NPK as no_npk,
                                a.KODE_BLOK as no_blok,
                                a.KODE_ABSEN as kode_absen, 
                                a.KODE_ACTIVITY as kode_activity,
                                a.NAMA_PEKERJAAN as nama_pekerjaan,
                                a.HK as hk,
                                a.NILAI_HK as nilai_hk,
                                a.FISIK_HASIL as fisik_hasil, 
                                a.SATUAN as satuan,
                                a.PUDING as puding,
                                a.PREMI as premi,
                                a.LEMBUR as lembur,
                                a.NO_FKB as no_fkb,
                                a.KODE_BARCODE as kode_barcode, 
                                a.FISIK_BARANG as fisik_barang,
                                a.JAM_MASUK as jam_masuk,
                                a.JAM_KELUAR as jam_keluar,
                                b.NAMA as nama,
                                a.flag as flag,
                                a.t_makan,
                                a.t_jabatan,
                                a.t_transport,
                                a.bulan_tanam,
                                a.tahun_tanam,
                                a.mandor_asal,
                                a.tm
                                FROM payroll.transaksi_aktifitas_detail a
                                left join payroll.master_biodata b on a.no_npk = b.no_npk and a.kode_pt=b.kode_pt
                                where a.kode_pt = '".$kode_pt."' and a.npk_mandor = '".$kode_npk."' 
                                and a.tgl_register = '".$date."' and a.no_npk != '-'
                                order by no_npk");

      $json = array();
      foreach ($query->result() as $row) {
          $split_date_masuk = explode(' ',$row->jam_masuk);
          $split_hour_masuk = explode(':',$split_date_masuk[1]);
          $jam_masuk = $split_hour_masuk[0].':'.$split_hour_masuk[1];

          $split_date_keluar = explode(' ',$row->jam_keluar);
          $split_hour_keluar = explode(':',$split_date_keluar[1]);
          $jam_keluar = $split_hour_keluar[0].':'.$split_hour_keluar[1];

          $json[] = array("kode_pt"=>$row->kode_pt,
                  "npk_mandor"=>$row->npk_mandor,
                  "tgl_register"=>$row->tgl_register,
                  "no_npk"=>$row->no_npk,
                  "kode_block"=>$row->no_blok,
                  "kode_absen"=>$row->kode_absen,
                  "kode_activity"=>$row->kode_activity,
                  "nama_pekerjaan"=>$row->nama_pekerjaan,
                  "hk"=>$row->hk,
                  "nilai_hk"=>$row->nilai_hk,
                  "fisik_hasil"=>$row->fisik_hasil,
                  "satuan"=>$row->satuan,
                  "pudding"=>$row->puding,
                  "premi"=>$row->premi,
                  "lembur"=>$row->lembur,
                  "no_fkb"=>$row->no_fkb,
                  "kode_barcode"=>$row->kode_barcode,
                  "fisik_barang"=>$row->fisik_barang,
                  "var_masuk"=>$row->jam_masuk,
                  "var_keluar"=>$row->jam_keluar,
                  "jam_masuk"=>$jam_masuk,
                  "jam_keluar"=>$jam_keluar,
                  "nama"=>$row->nama,
                  "flag"=>$row->flag,
                  "t_makan"=>$row->t_makan,
                  "t_jabatan"=>$row->t_jabatan,
                  "t_transport"=>$row->t_transport,
                  "bulan_tanam"=>$row->bulan_tanam,
                  "tahun_tanam"=>$row->tahun_tanam,
                  "mandor_asal"=>$row->mandor_asal,
                  "tm"=>$row->tm
                  );
      }

      $data = array('data'=>$json);
      print json_encode($data);
    }

    public function modelKemandoranDetailBulananwithDate($kode_pt,$kode_npk,$date){
      $query = $this->db->query("SELECT a.KODE_PT as kode_pt,
                                a.NPK_MANDOR as npk_mandor,
                                a.TGL_REGISTER as tgl_register,
                                a.NO_NPK as no_npk,
                                a.KODE_ABSEN as kode_absen,
                                a.LEMBUR as lembur,
                                a.JAM_MASUK as jam_masuk,
                                a.JAM_KELUAR as jam_keluar,
                                a.t_transport,
                                b.NAMA as nama,
                                a.flag as flag
                                FROM payroll.transaksi_aktifitas_detail_bulanan a
                                left join payroll.master_biodata b on a.no_npk = b.no_npk and a.kode_pt=b.kode_pt
                                where a.kode_pt = '".$kode_pt."' and a.npk_mandor = '".$kode_npk."' 
                                and date(a.tgl_register) = '".$date."' and a.no_npk != '-'
                                order by no_npk");

      $json = array();
      foreach ($query->result() as $row) {
          $split_date_masuk = explode(' ',$row->jam_masuk);
          $split_hour_masuk = explode(':',$split_date_masuk[1]);
          $jam_masuk = $split_hour_masuk[0].':'.$split_hour_masuk[1];

          $split_date_keluar = explode(' ',$row->jam_keluar);
          $split_hour_keluar = explode(':',$split_date_keluar[1]);
          $jam_keluar = $split_hour_keluar[0].':'.$split_hour_keluar[1];

          $json[] = array("kode_pt"=>$row->kode_pt,
                  "npk_mandor"=>$row->npk_mandor,
                  "tgl_register"=>$row->tgl_register,
                  "no_npk"=>$row->no_npk,
                  "kode_absen"=>$row->kode_absen,
                  "lembur"=>$row->lembur,
                  "t_transport"=>$row->t_transport,
                  "jam_masuk"=>$jam_masuk,
                  "jam_keluar"=>$jam_keluar,
                  "nama"=>$row->nama,
                  "flag"=>$row->flag
                  );
      }

      $data = array('data'=>$json);
      print json_encode($data);
    }

    public function modelPostSimpanTransaksi($data,&$status){

      //insert detail & header

      $this->db->trans_start();

      $query1 = $this->db->query("SELECT date(akhir_posting) as akhir_posting 
                                FROM payroll.master_clossing_aktifitas 
                                WHERE kode_pt = '10211' AND status_posting = '2' 
                                ORDER BY akhir_posting desc limit 1");

      // $date1 = strtotime($query1->row('akhir_posting'));
      // $date2 = strtotime($data[0]['date']);

      $query2 = $this->db->query("UPDATE payroll.transaksi_aktifitas_heading 
                                  SET total = '".$data[0]['total']."',
                                  flag =  '".$data[0]['flag']."'
                                  WHERE kode_pt = '".$data[0]['site']."' and npk_mandor = '".$data[0]['mandor']."' 
                                  and date(tgl_register)  = '".$data[0]['date']."'");


      if ($data[0]['status'] == '1') {
        $query3 = $this->db->query("UPDATE payroll.transaksi_aktifitas_detail_bulanan
                                  SET flag =  '".$data[0]['flag']."'
                                  WHERE kode_pt = '".$data[0]['site']."' and npk_mandor = '".$data[0]['mandor']."' 
                                  and date(tgl_register)  = '".$data[0]['date']."'");
      }else{
        $query3 = $this->db->query("UPDATE payroll.transaksi_aktifitas_detail 
                                  SET flag =  '".$data[0]['flag']."'
                                  WHERE kode_pt = '".$data[0]['site']."' and npk_mandor = '".$data[0]['mandor']."' 
                                  and date(tgl_register)  = '".$data[0]['date']."'");
      }

      // update saldo MB dan trsansaksi realiassi panen/pokok
      $sql = $this->db->query("select kode_activity,fisik_hasil,to_char(tgl_register,'DD/MM/YYYY') as tgl_register,
                              bulan_tanam,tahun_tanam,kode_blok,tm
                               from payroll.transaksi_aktifitas_detail 
                              WHERE kode_pt = '".$data[0]['site']."' and npk_mandor = '".$data[0]['mandor']."' 
                              and date(tgl_register)  = '".$data[0]['date']."'" );
      foreach ($sql->result() as $row) {
         // start transaksi realisasi panen/pokok
                  //$sqlPenen =  $this->get_grup_panen($data[0]['site'],$row->kode_activity);
                  if(trim($row->kode_activity)=='301012601' || trim($row->kode_activity)=='206010901'){
                    $param['kode_activity'] = $row->kode_activity;
                    if(trim($row->kode_activity)=='301012601'){
                      $param['groupPanen'] = 'PANEN';
                    }else{
                      $param['groupPanen'] = 'TANAM';
                    } 
                    $param['kode_blok']  = $row->kode_blok;
                    $param['identitas']  = $row->kode_blok;
                    $param['site']  = $data[0]['site'];
                    $tgl = explode('/', $row->tgl_register);
                    $param['bulan_trans'] = $tgl[1];
                    $param['tahun_trans'] = $tgl[2];
                    $param['bulan_tanam'] = trim($row->bulan_tanam);
                    $param['tahun_tanam'] = $row->tahun_tanam;
                    $param['jumlah'] = $row->fisik_hasil;
                    $param['tm']=$row->tm;
                   // $this->landclear_model->realisasi_blok($param,'-');


                  }                
                // end transaksi realisasi panen/pokok
      }

      // end update saldo MB dan trsansaksi realiassi panen/pokok
      
      // $query2 = $this->db->query("SELECT flag, status_closing from payroll.transaksi_aktifitas_heading 
      //                           WHERE kode_pt = '".$data[0]['site']."' and npk_mandor = '".$data[0]['mandor']."' 
      //                             and date(tgl_register)  = '".$data[0]['date']."'");

      // $return = $query2->result();
      $this->db->trans_complete();
      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
        return true;
      } 
    }


    public function modelPostBulkAnggotaHarian($data){
      //insert detail & header

      $this->db->trans_start();
        if ($data[0]['tipeTrans'] == 'header') {
          $query1 = $this->db->query("SELECT count(kode_pt) as jum FROM payroll.transaksi_aktifitas_heading 
                                    WHERE kode_pt ='".$data[0]['site']."' and npk_mandor = '".$data[0]['mandor']."' 
                                    and date(tgl_register) = '".$data[0]['tgl']."'");

          $rs = $query1->result();
          $jum = $rs[0]->jum;
          if ($jum == 0) {
            $query2 = $this->db->query("INSERT INTO payroll.transaksi_aktifitas_heading VALUES ('".$data[0]['site']."', '".$data[0]['mandor']."','".$data[0]['tgl']."',
            '".$data[0]['kodeDept']."','".$data[0]['statusGaji']."', '".$this->session->userdata['logged_in']['npk']."','1','0','1')");
          }
        }

        foreach ($data as $key) {
          $jam_masuk = $key['tgl'].' '.'07:00:00';
          $jam_pulang =  $key['tgl'].' '.'16:00:00';

          $query4 = $this->db->query("INSERT INTO payroll.transaksi_aktifitas_detail VALUES('".$key['site']."', '".$key['mandor']."','".$key['tgl']."',
            '".$key['npk']."','','','','','K','','1','0','0','','0','0','0','0','".$jam_masuk."','".$jam_pulang."')");

        }
      
      $this->db->trans_complete();
      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
        return true;
      } 
    }

    public function modelPostBulkAnggotaBulanan($data){
      //insert detail & header

      $this->db->trans_start();
      if ($data[0]['tipeTrans'] == 'header') {
        $query1 = $this->db->query("SELECT count(kode_pt) as jum FROM payroll.transaksi_aktifitas_heading 
                                  WHERE kode_pt ='".$data[0]['site']."' and npk_mandor = '".$data[0]['mandor']."' 
                                  and date(tgl_register) = '".$data[0]['tgl']."'");

        $rs = $query1->result();
        $jum = $rs[0]->jum;
        if ($jum == 0) {
          $query2 = $this->db->query("INSERT INTO payroll.transaksi_aktifitas_heading VALUES ('".$data[0]['site']."', '".$data[0]['mandor']."','".$data[0]['tgl']."',
          '".$data[0]['kodeDept']."','".$data[0]['statusGaji']."', '".$this->session->userdata['logged_in']['npk']."','1','0','1')");
        }
      }
      
      foreach ($data as $key) {
        $jam_masuk = $key['tgl'].' '.'07:00:00';
        $jam_pulang =  $key['tgl'].' '.'16:00:00';

        $query4 = $this->db->query("INSERT INTO payroll.transaksi_aktifitas_detail_bulanan VALUES('".$key['site']."', '".$key['mandor']."','".$key['tgl']."',
          '".$key['npk']."','K','0','".$jam_masuk."','".$jam_pulang."')");
        // echo "INSERT INTO payroll.transaksi_aktifitas_detail_bulanan VALUES('".$key['site']."', '".$key['mandor']."','".$key['tgl']."',
        //   '".$key['npk']."','K','0','".$jam_masuk."','".$jam_pulang."')";

      }
      
      $this->db->trans_complete();
      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
        return true;
      }    
    }

    public function modelDeleteBulkAnggotaHarian($data){
      //insert detail & header
      $this->db->trans_start();
      if (!empty($data)) {
        foreach ($data as $key) {
            $query4 = $this->db->query("DELETE FROM payroll.transaksi_aktifitas_detail 
                                      WHERE kode_pt ='".$key['site']."' and npk_mandor = '".$key['mandor']."' 
                                      and date(tgl_register) = '".$key['tgl']."' and no_npk = '".$key['npk']."'");
            // echo ("DELETE FROM payroll.transaksi_aktifitas_detail 
            //                           WHERE kode_pt ='".$key['site']."' and npk_mandor = '".$key['mandor']."' 
            //                           and date(tgl_register) = '".$key['tgl']."' and no_npk = '".$key['npk']."'");
        }
      }
      $this->db->trans_complete();
      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
        return true;
      } 
    }

    public function modelDeleteBulkAnggotaBulanan($data){
      //insert detail & header
      $this->db->trans_start();
      if (!empty($data)) {
        foreach ($data as $key) {
            $query4 = $this->db->query("DELETE FROM payroll.transaksi_aktifitas_detail_bulanan 
                                      WHERE kode_pt ='".$key['site']."' and npk_mandor = '".$key['mandor']."' 
                                      and date(tgl_register) = '".$key['tgl']."' and no_npk = '".$key['npk']."'");
            // echo ("DELETE FROM payroll.transaksi_aktifitas_detail_bulanan 
            //                           WHERE kode_pt ='".$key['site']."' and npk_mandor = '".$key['mandor']."' 
            //                           and date(tgl_register) = '".$key['tgl']."' and no_npk = '".$key['npk']."'");
          echo "DELETE FROM payroll.transaksi_aktifitas_detail_bulanan 
                                      WHERE kode_pt ='".$key['site']."' and npk_mandor = '".$key['mandor']."' 
                                      and date(tgl_register) = '".$key['tgl']."' and no_npk = '".$key['npk']."'";
        }
      }

      $this->db->trans_complete();
      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
        return true;
      } 
    }

    public function deleteTransHarianAll($tipe,$site,$mandor,$date){
      $this->db->trans_start();
      $query = $this->db->query("delete from payroll.transaksi_aktifitas_heading 
                                where kode_pt='".$id."' and npk_mandor = '".$mandor."' and date(tgl_register) = '".$date."'");
      if ($tipe == '1') {
        $query = $this->db->query("delete from payroll.transaksi_aktifitas_detail_bulanan 
                                where kode_pt='".$id."' and npk_mandor = '".$mandor."' and date(tgl_register) = '".$date."'");
      }else{
         $query = $this->db->query("delete from payroll.transaksi_aktifitas_detail 
                                where kode_pt='".$id."' and npk_mandor = '".$mandor."' and date(tgl_register) = '".$date."'");
      }
     
      $this->db->trans_complete();
      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
        return true;
      } 
    }

    public function model_insert_multiplier($data){
      //insert detail & header
      $this->db->trans_start();
      $query1 = $this->db->query("DELETE FROM payroll.parameter
                                      WHERE kode_pt = '".$data['site']."'");
      $query2 = $this->db->query("INSERT INTO payroll.parameter (kode_pt,multiplier)
                                  VALUES ('".$data['site']."', ".$data['multiplier'].")");

      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
        return true;
      }      
    }

    public function model_insert_detail_trans($data){
      //insert detail & header
      $this->db->trans_start();
      $query1 = $this->db->query("DELETE FROM payroll.transaksi_aktifitas_heading 
                                      WHERE kode_pt = '".$data['site']."' 
                                      and npk_mandor = '".$data['mandor']."'
                                      and tgl_register = '".$data['date']."'");

      $tableName = "";
      if ($data['status'] == '1') {
        $tableName = "payroll.transaksi_aktifitas_detail_bulanan";
      }else{
        $tableName = "payroll.transaksi_aktifitas_detail";
      }
      
      if ($data['tipe'] != 'all') {
        $query2 = $this->db->query("INSERT INTO payroll.transaksi_aktifitas_heading 
                                    VALUES ('".$data['site']."', 
                                    '".$data['mandor']."',
                                    '".$data['date']."',
                                    '".$data['dept']."',
                                    '".$data['status']."',
                                    '".$this->session->userdata['logged_in']['npk']."','1',
                                    '".$data['total']."',
                                    '1',
                                    now(),
                                    '".$data['lokasi_h']."')");

        if($data['last_data'] != ""){
          $query3 = $this->db->query("DELETE FROM ".$tableName."
                                    where kode_pt = '".$data['site']."' and npk_mandor = '".$data['mandor']."'
                                    and date(tgl_register)  = '".$data['date']."' and no_npk = '".$data['last_data']."'");
        }else{
          $query3 = $this->db->query("DELETE FROM ".$tableName."
                                    where kode_pt = '".$data['site']."' and npk_mandor = '".$data['mandor']."'
                                    and date(tgl_register)  = '".$data['date']."' and no_npk = '".$data['npk']."'");
        }

        $jam_masuk = $data['date'].' '.$data['datang'].':00';
        $jam_pulang = $data['date'].' '.$data['pulang'].':00';
        


        if ($data['status'] == '2') {
          $query4 = $this->db->query("INSERT INTO payroll.transaksi_aktifitas_detail 
                                      VALUES( '".$data['site']."',
                                              '".$data['mandor']."',
                                              '".$data['date']."',
                                              '".$data['npk']."',
                                              '".$data['block']."', 
                                              '".$data['act']."',
                                              '".$data['skb']."',
                                              '".$data['barang']."',
                                              '".$data['absen']."',
                                              '".$data['act_name']."',
                                              '".$data['hk']."',
                                              '".$data['nilai_hk']."',
                                              '".$data['fisik1']."',
                                              ?,
                                              '".$data['pudding']."',
                                              '".$data['premi']."',
                                              '".$data['lembur']."',
                                              '".$data['fisik2']."',
                                              '".$jam_masuk."',
                                              '".$jam_pulang."',
                                              '".$data['tjabatan']."',
                                              '".$data['tmakan']."',
                                              '".$data['t_transport']."',
                                              '2','now()',
                                              '".$data['mandor_asli']."',
                                              '".$data['bulan_tanam']."',
                                              '".$data['tahun_tanam']."',
                                              '".$data['tm']."')",
                                              array($data['satuan']));
          // start transaksi realisasi panen/pokok
                  //$sqlPenen =  $this->get_grup_panen($data['site'],$data['act']);
                  if(trim($data['act'])=='301012601' || trim($data['act'])=='206010901'){
                    $param['kode_activity'] = $data['act'];
                    if(trim($data['act'])=='301012601'){
                      $param['groupPanen'] = 'PANEN';
                    }else{
                      $param['groupPanen'] = 'TANAM';
                    }    
                    $param['kode_blok']       = $data['block'];
                    $param['identitas']  = $data['block'];
                    $param['site']  = $data['site'];
                    $tgl = explode('/', $data['date']);
                    $param['bulan_trans'] = $tgl[1];
                    $param['tahun_trans'] = $tgl[2];
                    $param['bulan_tanam'] = $data['bulan_tanam'];
                    $param['tahun_tanam'] = $data['tahun_tanam'];
                    $param['jumlah'] =  $this->tool_model->getAmount($fisik1);
                    $param['tm']=$data['tm'];
                    //$this->landclear_model->realisasi_blok($param,'+');
                  }                
                // end transaksi realisasi panen/pokok
        }else if ($data['status'] == '1') {
          $query4 = $this->db->query("INSERT INTO payroll.transaksi_aktifitas_detail_bulanan 
                                      VALUES( '".$data['site']."',
                                              '".$data['mandor']."',
                                              '".$data['date']."',
                                              '".$data['npk']."',
                                              '".$data['absen']."',
                                              '".$data['premi']."',
                                              '".$jam_masuk."',
                                              '".$jam_pulang."','0',
                                              '".$data['t_transport']."',
                                              '2','now()',
                                              '".$data['mandor_asli']."')");
        }
      }else{
        if (!empty($data['npk'])) {
          $query2 = $this->db->query("INSERT INTO payroll.transaksi_aktifitas_heading 
                                    VALUES ('".$data['site']."', 
                                    '".$data['mandor']."',
                                    '".$data['date']."',
                                    '".$data['dept']."',
                                    '".$data['status']."',
                                    '".$this->session->userdata['logged_in']['npk']."','1',
                                    '".$data['total']."',
                                    '".$data['is_bulk']."',
                                    now(),
                                    '".$data['lokasi_h']."')");
          
          $query3 = $this->db->query("DELETE FROM ".$tableName."
                                    where kode_pt = '".$data['site']."' and npk_mandor = '".$data['mandor']."'
                                    and date(tgl_register)  = '".$data['date']."'");

  
          foreach ($data['npk'] as $idx => $key) {
            $jam_masuk = $data['date'].' '.$data['datang'][$idx].':00';
            $jam_pulang = $data['date'].' '.$data['pulang'][$idx].':00';
            
            if ($data['status'] == '2') {
              $nilai_hk = str_replace('.','',$data['nilai_hk'][$idx]);
              $nilai_hk = str_replace(',','.',$nilai_hk);

              $fisik1 = str_replace('.','',$data['fisik1'][$idx]);
              $fisik1 = str_replace(',','.',$fisik1);

              $lembur = str_replace('.','',$data['lembur'][$idx]);
              $lembur = str_replace(',','.',$lembur);

              $premi = str_replace('.','',$data['premi'][$idx]);
              $premi = str_replace(',','.',$premi);

              $pudding = str_replace('.','',$data['pudding'][$idx]);
              $pudding = str_replace(',','.',$pudding);

              $fisik2 = str_replace('.','',$data['fisik2'][$idx]);
              $fisik2 = str_replace(',','.',$fisik2);

              $hk = str_replace('.','',$data['hk'][$idx]);
              $hk = str_replace(',','.',$hk);

              $tmakan = $data['tmakan'][$idx];
              $tjabatan = $data['tjabatan'][$idx];
              $t_transport = $data['t_transport'][$idx];

              $query4 = $this->db->query("INSERT INTO payroll.transaksi_aktifitas_detail 
                                          VALUES( '".$data['site']."',
                                                  '".$data['mandor']."',
                                                  '".$data['date']."',
                                                  '".$data['npk'][$idx]."',
                                                  '".$data['block'][$idx]."', 
                                                  '".$data['act'][$idx]."',
                                                  '".$data['skb'][$idx]."',
                                                  '".$data['barang'][$idx]."',
                                                  '".$data['absen'][$idx]."',
                                                  '".$data['act_name'][$idx]."',
                                                  '".$hk."',
                                                  '".$nilai_hk."',
                                                  '".$fisik1."',
                                                  ?,
                                                  '".$pudding."',
                                                  '".$premi."',
                                                  '".$lembur."',
                                                  '".$fisik2."',
                                                  '".$jam_masuk."',
                                                  '".$jam_pulang."',
                                                  '".$tjabatan."',
                                                  '".$tmakan."',
                                                  '".$t_transport."',
                                                  '2','now()',
                                                  '".$data['mandor_asli'][$idx]."',
                                                  '".$data['bulan_tanam'][$idx]."',
                                                  '".$data['tahun_tanam'][$idx]."',
                                                  '".$data['tm'][$idx]."')",
                                                  array($data['satuan'][$idx]));
                // start transaksi realisasi panen/pokok
                  $sqlPenen =  $this->get_grup_panen($data['site'],$data['act'][$idx]);
                  if(trim($data['act'][$idx])=='301012601' || trim($data['act'][$idx])=='206010901'){
                    $param['kode_activity'] = $data['act'][$idx];
                    if(trim($data['act'][$idx])=='301012601'){
                      $param['groupPanen'] = 'PANEN';
                    }else{
                      $param['groupPanen'] = 'TANAM';
                    }   
                    $param['kode_blok']       = $data['block'][$idx];
                    $param['identitas']  = $data['block'][$idx];
                    $param['site']  = $data['site'];
                    $tgl = explode('/', $data['date']);
                    $param['bulan_trans'] = $tgl[1];
                    $param['tahun_trans'] = $tgl[2];
                    $param['bulan_tanam'] = $data['bulan_tanam'][$idx];
                    $param['tahun_tanam'] = $data['tahun_tanam'][$idx];
                    $param['jumlah'] = $this->tool_model->getAmount($fisik1);
                    $param['tm']=$data['tm'][$idx];
                    //$this->landclear_model->realisasi_blok($param,'+');
                  }                
                // end transaksi realisasi panen/pokok
            }else if ($data['status'] == '1') {
              $premi = str_replace('.','',$data['premi'][$idx]);
              $premi = str_replace(',','.',$premi);

              $t_transport = $data['t_transport'][$idx];

              $query4 = $this->db->query("INSERT INTO payroll.transaksi_aktifitas_detail_bulanan 
                                          VALUES( '".$data['site']."',
                                                  '".$data['mandor']."',
                                                  '".$data['date']."',
                                                  '".$data['npk'][$idx]."',
                                                  '".$data['absen'][$idx]."',
                                                  '".$premi."',
                                                  '".$jam_masuk."',
                                                  '".$jam_pulang."',
                                                  '0',
                                                  '".$t_transport."',
                                                  '2','now()',
                                                  '".$data['mandor_asli'][$idx]."')");
            }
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

    public function postAktivitasWithDetail($data){      
      //insert detail
      $this->db->trans_start();
      $tableName = "";

      if ($data[5] == '1') {
        $tableName = "payroll.transaksi_aktifitas_detail_bulanan";
      }else{
        $tableName = "payroll.transaksi_aktifitas_detail";
      }



      if($data[6] != ""){
        $query3 = $this->db->query("DELETE FROM ".$tableName." 
                                where kode_pt = '".$data[2]."' and npk_mandor = '".$data[4]."'
                                and date(tgl_register)  = '".$data[3]."' and no_npk = '".$data[6]."'");

        // echo "DELETE FROM ".$tableName." 
        //                         where kode_pt = '".$data[2]."' and npk_mandor = '".$data[4]."'
        //                         and date(tgl_register)  = '".$data[3]."' and no_npk = '".$data[6]."'";
      }else{
        $query3 = $this->db->query("DELETE FROM ".$tableName." 
                                where kode_pt = '".$data[2]."' and npk_mandor = '".$data[4]."'
                                and date(tgl_register)  = '".$data[3]."' and no_npk = '".$data[7]."'");
        // echo "DELETE FROM ".$tableName." 
        //                         where kode_pt = '".$data[2]."' and npk_mandor = '".$data[4]."'
        //                         and date(tgl_register)  = '".$data[3]."' and no_npk = '".$data[7]."'";
      }
      
      ///
      if ($data[5] == '2') {
        $jam_masuk = $data[3].' '.$data[17].':00';
        $jam_pulang = $data[3].' '.$data[18].':00';

        $query4 = $this->db->query("INSERT INTO payroll.transaksi_aktifitas_detail VALUES('".$data[2]."', '".$data[4]."','".$data[3]."',
          '".$data[7]."','".$data[9]."', '".$data[10]."','".$data[22]."','".$data[23]."','".$data[12]."','".$data[11]."','".$data[13]."',
          '".$data[14]."','".$data[15]."','".$data[16]."','".$data[20]."','".$data[19]."','".$data[21]."','".$data[24]."','".$jam_masuk."',
          '".$jam_pulang."','2',now())");
        // echo "INSERT INTO payroll.transaksi_aktifitas_detail VALUES('".$data[2]."', '".$data[4]."','".$data[3]."',
        //   '".$data[7]."','".$data[9]."', '".$data[10]."','".$data[22]."','".$data[23]."','".$data[12]."','".$data[11]."','".$data[13]."',
        //   '".$data[14]."','".$data[15]."','".$data[16]."','".$data[20]."','".$data[19]."','".$data[21]."','".$data[24]."','".$jam_masuk."',
        //   '".$jam_pulang."')";

      }else{
        $jam_masuk = $data[3].' '.$data[10].':00';
        $jam_pulang = $data[3].' '.$data[11].':00';
        $query4 = $this->db->query("INSERT INTO payroll.transaksi_aktifitas_detail_bulanan VALUES('".$data[2]."', '".$data[4]."','".$data[3]."',
        '".$data[7]."','".$data[9]."', '".$data[12]."','".$jam_masuk."','".$jam_pulang."','2',now())");
        // echo "INSERT INTO payroll.transaksi_aktifitas_detail_bulanan VALUES('".$data[2]."', '".$data[4]."','".$data[3]."',
        // '".$data[7]."','".$data[9]."', '".$data[12]."','".$jam_masuk."','".$jam_pulang."')";
      }
      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
        return true;
      }    
    }

    public function getTransaksiHeading($site,$mandor,$date){
      $query = $this->db->query("select kode_dept,status_gaji from payroll.transaksi_aktifitas_heading 
                                where kode_pt = '".$site."' and npk_mandor = '".$mandor."' and date(tgl_register) = '".$date."'");
      if ($query->num_rows() == 1) {
        foreach ($query->result() as $row){
          $return = array(
              'kode_dept'=> $row->kode_dept,
              'status_gaji'=> $row->status_gaji
          );
        }
        return $return;
      } else {
        return false;
      }
    }

    public function getSiteFullName($site){
      $query = $this->db->query("select nama_pt from accounting.tperusahaan where kode_pt = '".$site."'");
      if ($query->num_rows() == 1) {
        foreach ($query->result() as $row){
          $return = array(
              'nama_pt'=> trim($row->nama_pt),
          );
        }
        return $return;
      } else {
        return false;
      }
    }

    public function getMandorFullName($mandor){
      $query = $this->db->query("select nama from payroll.master_biodata where no_npk = '".$mandor."'");
      if ($query->num_rows() == 1) {
        foreach ($query->result() as $row){
          $return = array(
              'nama'=> $row->nama,
          );
        }
        return $return;
      } else {
        return false;
      }
    }
    
    public function modelBiodataDetail($kode_pt){
      $where = '';
      if ($kode_pt != '') {
        $where = " where mb.kode_pt = '".$kode_pt."' ";
      }
      $query = $this->db->query("SELECT mb.no_npk, 
                                mb.nama, 
                                mb.t_jabatan, 
                                mb.t_makan, 
                                mb.bagian,
                                mb.t_transport,
                                smd.npk_mandor as mandor_asli
                                FROM payroll.master_biodata mb
                                LEFT JOIN payroll.setup_mandor_detail smd ON mb.kode_pt = smd.kode_pt AND mb.no_npk = smd.no_npk
                                ".$where." order by mb.no_npk");
      $json = array();
      foreach ($query->result() as $row) {
          $json[] = array("no_npk"=>$row->no_npk,
                  "nama"=>$row->nama,
                  "t_jabatan"=>$row->t_jabatan,
                  "t_makan"=>$row->t_makan,
                  "t_transport"=>$row->t_transport,
                  "bagian"=>$row->bagian,
                  "mandor_asli"=>$row->mandor_asli
                  );
      }

      $data = array('data'=>$json);
      print json_encode($data);
    }

    public function list_biodata($param,$approval = true){
      $where = "";
      $select = "";
      $join = "";

      if (isset($param['kode_npk']) && $param['kode_npk'] != "") {
        $where .= " AND mb.no_npk = '".$param['kode_npk']."'";
      }

      if (isset($param['tgl_keluar']) && $param['tgl_keluar'] != "") {
        $where .= " AND (mb.tgl_keluar is null or mb.tgl_keluar >= now())";
      }


      if (isset($param['is_kemandoran']) && $param['is_kemandoran'] != "") {
        $select = ", smd.npk_mandor as mandor_asal";
        $join .= " LEFT JOIN payroll.setup_mandor_detail smd ON mb.kode_pt = smd.kode_pt AND mb.no_npk = smd.no_npk";
      }

      // if (isset($param['util_auth']) && $param['util_auth'] != "1") {
      //   if (isset($param['kode_pt']) && $param['kode_pt'] != "") {
      //      $inti = (int)$data['site']-1;
              // $plasma = (int)$data['site']+1;
              // if (isset($data['site']) && $data['site'] != '') {
              //    $where .= " and (a.kode_pt = '".$data['site']."' or a.kode_pt = '".$inti."' or a.kode_pt = '".$plasma."')";
              // }
      //   }
      // }else{
      //   if (isset($param['optionLokasi']) && $param['optionLokasi'] == "1") {
      //     if (isset($param['kode_pt']) && $param['kode_pt'] != "") {
      //        $where .= " AND mb.kode_pt  = '".$param['kode_pt']."'";
      //     }
      //   }
      // }

      if($approval == true){
        $where .=" AND (mb.nama <> '-' OR mb.nama is NOT NULL OR mb.nama != '') or mb.lokasi='1'";
      }
      if (isset($param['util_auth']) && $param['util_auth'] != "1") {
         if (isset($param['kode_pt']) && $param['kode_pt'] != "") {
            $inti = (int)$param['kode_pt']-1;
            $plasma = (int)$param['kode_pt']+1;
            $where .= " and (mb.kode_pt = '".$param['kode_pt']."' or mb.kode_pt = '".$inti."' or mb.kode_pt = '".$plasma."')";
          }
      }else{
        if (isset($param['kode_pt']) && $param['kode_pt'] != "") {
             $where .= " AND mb.kode_pt  = '".$param['kode_pt']."'";
        }
      }

      $query = $this->db->query("SELECT mb.no_npk, 
                                mb.nama,
                                mb.direktorat,
                                mb.divisi,
                                mb.kode_dept,
                                mb.kode_bagian,
                                mb.bagian as kode_jabatan,
                                mb.golongan as kode_golongan,
                                mo1.nama_organisasi as nama_direktorat,
                                mo2.nama_organisasi as nama_divisi,
                                mo3.nama_organisasi as nama_departemen,
                                mo4.nama_organisasi as nama_bagian,
                                mo5.nama_organisasi as nama_golongan,
                                mo6.nama_organisasi as nama_jabatan,
                                coalesce(mb.t_jabatan,0) as t_jabatan,
                                coalesce(mb.t_makan,0) as t_makan,
                                coalesce(mb.t_transport,0) t_transport,mb.kode_dept,mb.bagian
                                ".$select."
                                FROM payroll.master_biodata mb
                                LEFT JOIN payroll.master_kelompok_organisasi mo1 ON mb.direktorat = mo1.kode_organisasi AND mo1.kelompok_organisasi = '1'
                                LEFT JOIN payroll.master_kelompok_organisasi mo2 ON mb.divisi = mo2.kode_organisasi AND mo2.kelompok_organisasi = '2'
                                LEFT JOIN (select kode_organisasi,nama_organisasi from payroll.master_kelompok_organisasi where kelompok_organisasi='3' GROUP BY nama_organisasi,kode_organisasi)
                                mo3 ON mb.kode_dept = mo3.kode_organisasi 
                                LEFT JOIN payroll.master_kelompok_organisasi mo4 ON mb.kode_bagian = mo4.kode_organisasi AND mo4.kelompok_organisasi = '4'
                                LEFT JOIN payroll.master_kelompok_organisasi mo5 ON mb.golongan = mo5.kode_organisasi AND mo5.kelompok_organisasi = '5'
                                LEFT JOIN payroll.master_kelompok_organisasi mo6 ON mb.bagian = mo6.kode_organisasi AND mo6.kelompok_organisasi = '6'
                                ".$join."
                                WHERE 1=1 
                                AND mb.no_npk != '1234' ".$where."
                                
                                ORDER BY mb.nama");
      return $query->result();
    }

    public function latestNpk($firstSTR){
      $stringLast = $this->session->userdata['logged_in']['iduser'];
      if (strlen($stringLast) == 1){
         $stringLast = "0".$stringLast;
      }
      $query = $this->db->query("select max(SUBSTRING(no_npk FROM 1 for 7)) as maxnpk from payroll.master_biodata where no_npk like '".$firstSTR."%'");
     
          foreach ($query->result() as $row){
            $maxNpk = $row->maxnpk;
          } 
          if ($maxNpk != ""){
              $maxNpk = (int)$maxNpk + 1;
              $npk = $maxNpk."01";
          }else{
              $npk = $firstSTR."00101"; 
          }
      return $npk ;
    }

    public function bioDelete($id,$kode_pt){
      $query = $this->db->query("delete from payroll.master_biodata where no_npk='".$id."' and kode_pt='".$kode_pt."'");
      if ($query){
          return true;
      }else{
        return false;
      }
    }

    function selectBio($data){
       $where = "";

        if ($data['no_npk'] != ""){
            $where .= "and a.no_npk='".$data['no_npk'] ."'";
        }

        if (isset($data['kode_pt']) && $data['kode_pt'] != ""){
            $where .= " and a.kode_pt='".$data['kode_pt'] ."'";
        }
        $query = $this->db->query("select a.telpon as telponuser,a.flag as flagbio,a.*,b.*,to_char(a.tgl_direktorat,'DD/MM/YYYY') as tgldirektorat,
                to_char(a.tgl_divisi,'DD/MM/YYYY') as tgldivisi,to_char(a.tgl_dept,'DD/MM/YYYY') as tgldept,
                to_char(a.tgl_bagian,'DD/MM/YYYY') as tglbagian
                ,(select nama from payroll.master_biodata c where a.npk_mandor=c.no_npk) as nama_mandor,a.alamat_1 as  alamat_1_bio,a.alamat_2 as alamat_2_bio,
                (select nama_organisasi from payroll.master_kelompok_organisasi d where a.direktorat=d.kode_organisasi and d.kelompok_organisasi='1' LIMIT 1) as nama_direktorat,
                (select nama_organisasi from payroll.master_kelompok_organisasi e where a.divisi=e.kode_organisasi and e.kelompok_organisasi='2' LIMIT 1) as nama_divisi,
                (select nama_organisasi from payroll.master_kelompok_organisasi e where a.kode_dept=e.kode_organisasi and e.kelompok_organisasi='3' LIMIT 1) as nama_dept,
                (select nama_organisasi from payroll.master_kelompok_organisasi e where a.kode_bagian=e.kode_organisasi and e.kelompok_organisasi='4' LIMIT 1) as nama_bagian,
                (select nama_organisasi from payroll.master_kelompok_organisasi e where a.bagian=e.kode_organisasi and e.kelompok_organisasi='6' LIMIT 1) as nama_jabatan,
                (select nama_organisasi from payroll.master_kelompok_organisasi e where a.golongan=e.kode_organisasi and e.kelompok_organisasi='5' LIMIT 1) as golongan,
                a.golongan as kode_golongan,

                c.nama_lokasi,
                coalesce(t_jkk_prs,0) as t_jkk_prs,
                coalesce(t_jkm_prs,0) as t_jkm_prs,
                coalesce(t_jht_prs,0) as t_jht_prs,
                coalesce(t_jks_prs,0) as t_jks_prs,
                coalesce(p_jkk_prs,0) as p_jkk_prs,
                coalesce(p_jkm_prs,0) as p_jkm_prs,
                coalesce(p_jht_prs,0) as p_jht_prs,
                coalesce(p_jks_prs,0) as p_jks_prs,
                coalesce(p_jks_kry,0) as p_jks_kry,
                coalesce(p_jht_kry,0) as p_jht_kry,
                coalesce(t_jp_prs,0) as t_jp_prs,
                coalesce(p_jp_prs,0) as p_jp_prs,
                coalesce(p_jp_kry,0) as p_jp_kry,

                to_char(a.tgl_keluar,'DD/MM/YYYY') as tglkeluar
                from payroll.master_biodata a
                join accounting.tperusahaan b on a.kode_pt = b.kode_pt 
                left join setup_lokasi c on a.dept=c.kode_lokasi where 1=1
       
                ".$where." order by a.npk_mandor");

        return $query->result();
    }

    public function biodataEdit($data){
        $query = $this->db->query("update payroll.master_biodata set kode_pt='".$data[1]."', 
        no_npk = '".$data[2]."',kode_dept = '".$data[3]."',no_ktp = '".$data[4]."',nama = '".$data[5]."', 
        nama_ayah = '".$data[6]."',alamat_1 = '".$data[7]."',alamat_2 = '".$data[8]."',alamat_3 = '".$data[9]."', alamat_4 = '".$data[10]."', pos_home = '".$data[11]."',
        telpon = '".$data[12]."',hp = '".$data[13]."',e_mail = '".$data[14]."', bagian = '".$data[15]."',keterangan = '".$data[16]."',tempat_lahir = '".$data[17]."', tgl_lahir = ".$data[18].",tgl_masuk = ".$data[19].", 
        tgl_angkat = ".$data[20].", tgl_keluar = ".$data[21].",jenis_kelamin = '".$data[22]."', status_karyawan = '".$data[23]."', awal_kontrak = ".$data[24].", akhir_kontrak = ".$data[25].", lokasi = '".$data[26]."',npk_mandor = '".$data[27]."', 
        pendidikan = '".$data[28]."',golongan = '".$data[29]."', no_npwp = '".$data[30]."', tgl_npwp = ".$data[31].", pos_npwp = '".$data[32]."',no_rekening =  '".$data[33]."', nama_bank = '".$data[34]."', an_bank = '".$data[35]."',
        al_npwp_1 = '".$data[36]."', al_npwp_2 = '".$data[37]."',al_npwp_3 = '".$data[38]."', al_npwp_4 = '".$data[39]."', tunj_1 = '".$data[40]."',tunj_2 =  '".$data[41]."', tunj_3 = '".$data[42]."', tunj_4 = '".$data[43]."', 
        tunj_5 = '".$data[44]."', tunj_6 = '".$data[45]."', status_gaji = '".$data[46]."',flag = '".$data[47]."',gaji_pokok =  '".$data[48]."', t_jabatan = '".$data[49]."',t_makan =  '".$data[50]."', t_jmkk = '".$data[51]."',
        t_jht = '".$data[52]."', lembur = '".$data[53]."', p_pinjaman = '".$data[54]."', sd_pinjaman = ".$data[55].", p_sp = '".$data[56]."', p_kop = '".$data[57]."', p_makan = '".$data[58]."', p_jmkk = '".$data[59]."', 
        p_jht = '".$data[60]."', total = '".$data[61]."',sts_makan = '".$data[62]."',sts_jabatan = '".$data[63]."',insert_date = now(),user_edit = '".$data[67]."',foto = '".$data[68]."',sts_kawin = '".$data[79]."' ,
        t_jkk_prs =".$data[69]." , t_jkm_prs =".$data[70]." ,
        t_jht_prs =".$data[71]." , t_jks_prs =".$data[72]." ,
        p_jkk_prs =".$data[73]." , p_jkm_prs =".$data[74]." ,
        p_jht_prs =".$data[75]." , p_jks_prs =".$data[76]." ,
        p_jks_kry =".$data[77]." , p_jht_kry =".$data[78]." , 
        t_transport =".$data[80]." ,
        direktorat ='".$data[81]."' ,divisi ='".$data[82]."' ,sts_transport ='".$data[83]."'
        ,kode_bagian ='".$data[84]."',tgl_direktorat =".$data[85].",tgl_divisi =".$data[86].",tgl_dept =".$data[87]."
        ,dept ='".$data[89]."',fakultas ='".$data[95]."', gol_darah='".$data[96]."', agama ='".$data[97]."', t_jp_prs='".$data[98]."', p_jp_prs='".$data[99]."', p_jp_kry='".$data[100]."'
        where no_npk = '".$data[2]."'");

        if ($query && isset($data[101])) {
          $this->set_status_biodata($data[1], $data[2], $data[101]);
        }
        
         //refresh store cache
        $param['kode_pt'] = $data[1];
        //$this->tool_model->store_cache($param,'reload','master_biodata');   
        //EOF refresh
          

        if ($query){
          $this->master->log('edit master karyawan => '.$data);
          return true;
        }else{
          return false;
        }
    } 

    /** NPK kerani bila terdaftar di master biodata, selain itu string kosong. */
    public function kerani_valid($npk){
      $npk = trim($npk);
      if ($npk == ''){
        return '';
      }
      $query = $this->db->query("select 1 from payroll.master_biodata where no_npk = ? limit 1", array($npk));
      return $query->num_rows() > 0 ? $npk : '';
    }

    /**
     * Cari calon kerani panen di master biodata (karyawan yang belum keluar).
     * Cakupan PT sama dengan pilihan mandor (PT terpilih beserta inti/plasma-nya), PT terpilih tampil dulu.
     */
    public function kerani_search($kode_pt,$q,$limit = 50){
      $like = '%'.str_replace(array('\\','%','_'), array('\\\\','\\%','\\_'), trim($q)).'%';
      $query = $this->db->query("select trim(no_npk) as no_npk,trim(nama) as nama,trim(kode_pt) as kode_pt
                                 from payroll.master_biodata
                                 where kode_pt in (?,?,?)
                                 and (tgl_keluar is null or tgl_keluar >= current_date)
                                 and coalesce(trim(nama),'') <> ''
                                 and (no_npk ilike ? or nama ilike ?)
                                 order by (kode_pt = ?) desc, trim(nama), no_npk limit ".(int)$limit,
                                 array($kode_pt,(string)((int)$kode_pt-1),(string)((int)$kode_pt+1),$like,$like,$kode_pt));
      return $query->result();
    }

    public function kemandoranPost($data,$dataDetail){

      $this->db->trans_start();
      //heading
      if ($data[10] >= 0){
        $flag='1';
      }else{
        $flag='2';
      }
     
      $npk_kerani = $this->kerani_valid(isset($data[17]) ? $data[17] : '');
      $npk_kerani = $npk_kerani == '' ? 'null' : $this->db->escape($npk_kerani);

      $this->db->query("delete from payroll.setup_mandor_heading where kode_pt='".$data[1]."' and npk_mandor='".$data[2]."'");

      // if($data[7] == '1'){
      //     $data[15]='null';
      // }else{
      //   $data[15]="'".$data[15]."'";
      // }
      $this->db->query("insert into payroll.setup_mandor_heading
                       (kode_pt,npk_mandor,kode_dept,status_gaji,ket_mandor,
                        kode_blok,kode_activity,nama_pekerjaan,insert_date,
                        user_insert,edit_date,user_edit,flag,lokasi,tm,bulan_tanam,tahun_tanam,periode_panen,jenis_pekerjaan,npk_kerani) values ('".$data[1]."','".$data[2]."',
                        '".$data[3]."','".$data[7]."','".$data[4]."','".$data[8]."','".$data[5]."'
                        ,'".$data[6]."',now(),'".$this->session->userdata['logged_in']['npk']."'
                        ,now(),'','".$flag."','".$data[11]."','".$data[12]."','".$data[13]."','".$data[14]."',".$data[15].",'".$data[16]."',".$npk_kerani.") ");
     
       
      if ($data[10] >= 0){ // per baris  
        
          $this->db->query("update payroll.master_biodata set npk_mandor=''
                            where no_npk='".$dataDetail['lastNpk'][$data[10]]."'");
          $this->db->query("update payroll.master_biodata set npk_mandor='".$data[2]."'
                            where no_npk='".$dataDetail['kode_npk'][$data[10]]."'");
          $this->db->query("delete from payroll.setup_mandor_detail where npk_mandor='".$data[2]."'
                            and no_npk='".$dataDetail['lastNpk'][$data[10]]."'");
          $this->db->query("insert into payroll.setup_mandor_detail values ('".$data[1]."','".$data[2]."','".$dataDetail['kode_npk'][$data[10]]."','2',now(),now())");
         // $this->db->query("update payroll.master_biodata set tgl_keluar = null
                           // where no_npk='".$dataDetail['kode_npk'][$data[10]]."'");
        
      }else{// keseluruhan
          $this->db->query("delete from payroll.setup_mandor_detail where npk_mandor='".$data[2]."'");
          for ($i = 0 ; $i < count($dataDetail['kode_npk']) ; $i++  ){
            $this->db->query("update payroll.master_biodata set npk_mandor=''
                            where no_npk='".$dataDetail['lastNpk'][$i]."'");
            $this->db->query("update payroll.master_biodata set npk_mandor='".$data[2]."'
                              where no_npk='".$dataDetail['kode_npk'][$i]."'");
            $this->db->query("insert into payroll.setup_mandor_detail values ('".$data[1]."','".$data[2]."','".$dataDetail['kode_npk'][$i]."','2',now(),now())");
           
            //$this->db->query("update payroll.master_biodata set tgl_keluar = null
             //                 where no_npk='".$dataDetail['kode_npk'][$i]."'");
          }
      }
      //detail
     
      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
         $this->master->log('Tambah kemandoran');
        return true;
      }
   }

    public function kemandoranEdit($data,$dataDetail){

      $this->db->trans_start();
      //heading
      $query = $this->db->query("select no_npk from payroll.setup_mandor_detail where kode_pt='".$data[1]."' and npk_mandor='".$data[2]."'");
      foreach ($query->result() as $row) {
        $this->db->query("update payroll.master_biodata set npk_mandor=''
                          where no_npk='".$row->no_npk."'");
      }
      $this->db->query("delete from payroll.setup_mandor_heading where kode_pt='".$data[1]."' and npk_mandor='".$data[2]."'");
      $this->db->query("delete from payroll.setup_mandor_detail where kode_pt='".$data[1]."' and npk_mandor='".$data[2]."'");
      $this->db->query("insert into payroll.setup_mandor_heading
                       (kode_pt,npk_mandor,kode_dept,status_gaji,ket_mandor,
                        kode_blok,kode_activity,nama_pekerjaan,insert_date,
                        user_insert,edit_date,user_edit) values ('".$data[1]."','".$data[2]."',
                        '".$data[3]."','".$data[7]."','".$data[4]."','".$data[8]."','".$data[5]."'
                        ,'".$data[6]."',now(),'".$this->session->userdata['logged_in']['npk']."'
                        ,now(),'','".$data[12]."') ");
      //detail
      for ($i = 0 ; $i < count($dataDetail['kode_npk']) ; $i++  ){
        $this->db->query("update payroll.master_biodata set npk_mandor='".$data[2]."'
                          where no_npk='".$dataDetail['kode_npk'][$i]."'");
        $this->db->query("insert into payroll.setup_mandor_detail values ('".$data[1]."','".$data[2]."','".$dataDetail['kode_npk'][$i]."','2',now(),now())");
      }
      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
         $this->master->log('Tambah kemandoran');
        return true;
      }
   }

   public function kemandoranDelete($site,$mandor){
      $this->db->trans_start();
      $this->db->query("delete from payroll.setup_mandor_heading where kode_pt='".$site."' and npk_mandor='".$mandor."'");
      $this->db->query("delete from payroll.setup_mandor_detail where kode_pt='".$site."' and npk_mandor='".$mandor."'");
      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
         $this->master->log('Delete kemandoran');
        return true;
      }
    }

     public function mandorHeadingBykode($kode_pt,$npk_mandor) {

        $inti = (int)$kode_pt-1;
        $plasma = (int)$kode_pt+1;

        $query = $this->db->query("select a.flag as flagheading,a.kode_pt as site ,a.npk_mandor as mandor ,
                a.ket_mandor,a.kode_activity,a.kode_blok,a.kode_dept as dept,a.status_gaji as status,a.jenis_pekerjaan,
                b.*,c.*,d.nama_activity,e.nama_lokasi,a.kode_dept as dept_mandor,a.nama_pekerjaan,a.tm,a.bulan_tanam,a.tahun_tanam,
                to_char(a.periode_panen,'DD/MM/YYYY') as periode_panen,a.lokasi as lokasi_setup,
                trim(a.npk_kerani) as npk_kerani,(select trim(k.nama) from payroll.master_biodata k where k.no_npk=a.npk_kerani limit 1) as nama_kerani
                from payroll.setup_mandor_heading a
                left join accounting.tperusahaan b on a.kode_pt=b.kode_pt
                left join payroll.master_biodata c on a.npk_mandor = c.no_npk  and (a.kode_pt=c.kode_pt or c.kode_pt = '".$inti."' or c.kode_pt = '".$plasma."')
                left join accounting.setup_kode_activity d on a.kode_activity = d.kode_activity
                left join setup_lokasi e on a.kode_dept=e.kode_lokasi
                where a.kode_pt = '".$kode_pt."' and a.npk_mandor='".$npk_mandor."'");

        if ($query->num_rows() > 0) {
          return $query->result() ;
        }
        else{
          return false;
        }
    }

    public function mandorDetailBykode($kode_pt,$npk_mandor) {
        $inti = (int)$kode_pt-1;
        $plasma = (int)$kode_pt+1;
        $query = $this->db->query("select a.flag as flagdetail,a.no_npk as npk_kar
                                 ,c.nama as nama_kar from payroll.setup_mandor_detail a
                                 left join payroll.master_biodata c on a.no_npk = c.no_npk  and (a.kode_pt=c.kode_pt or c.kode_pt = '".$inti."' or c.kode_pt = '".$plasma."')
                                 where a.kode_pt = '".$kode_pt."' and a.npk_mandor='".$npk_mandor."'");

        if ($query->num_rows() > 0) {
          return $query->result() ;
        }
        else{
          return false;
        }
    }

    public function generatorBAHK($site,$date_ba){
      $query = $this->db->query("select substring(no_ba,1,2) as no_ba from payroll.gaji_heading where no_ba like '%".$date_ba."%' order by no_ba desc"); 
      $jmlh = $query->num_rows();
      $rs = $query->row();
     
      if ($jmlh > 0 ){
          $noUrut = (int)$rs->no_ba + 1;

         if (strlen($noUrut) == 1){
            $noUrut = "0".$noUrut;
         }
      }else{
        $noUrut = "01";
      }
      $noBa = $noUrut."/".$site."/BAHK/".$date_ba.".".$this->session->userdata['logged_in']['iduser'];
      return $noBa;
    }

    public function getProsesGajiBulanan($site_id,$periodeAwal,$periodeAkhir,$lokasi){
      $inti = (int)$site_id-1;
      $plasma = (int)$site_id+1;
      $query = $this->db->query("SELECT 

                                sum(case when b.kode_absen = 'K' then
                                         1
                                      else
                                        0
                                      end) as hk,

                                c.nama, a.KODE_PT, b.NO_NPK AS NO_NPK, Sum(coalesce(b.LEMBUR,0)) AS LEMBUR,
                                (CASE WHEN c.sts_makan = '1' THEN  
                                        sum(case when b.kode_absen <> 'M' then
                                           c.t_makan
                                        else
                                          0
                                        end)
                                     ELSE coalesce(c.t_makan,0)
                                END) as t_makan,
                                CASE WHEN c.sts_jabatan = '1' THEN  coalesce(Count(1) * c.t_jabatan,0)
                                                                ELSE coalesce(c.t_jabatan,0)
                                                                END as t_jabatan,
                                                                coalesce(c.GAJI_POKOK,0) as gaji_pokok,
                                case when (T_JKK_PRS > 100 ) then
                                    T_JKK_PRS
                                else
                                    coalesce(T_JKK_PRS*c.GAJI_POKOK,0) 
                                end AS TT_JKK_PRS,

                                case when (T_JKM_PRS > 100 ) then
                                    T_JKM_PRS
                                else
                                    coalesce(T_JKM_PRS*c.GAJI_POKOK,0) 
                                end as  TT_JKM_PRS ,

                                case when (T_JHT_PRS > 100 ) then
                                    T_JHT_PRS
                                else
                                    coalesce(T_JHT_PRS*c.GAJI_POKOK,0) 
                                end as  TT_JHT_PRS ,

                                case when (T_JKS_PRS > 100 ) then
                                    T_JKS_PRS
                                else
                                    coalesce(T_JKS_PRS*c.GAJI_POKOK,0) 
                                end as  TT_JKS_PRS ,

                                case when (T_JP_PRS > 100 ) then
                                    T_JP_PRS
                                else
                                    coalesce(T_JP_PRS*c.GAJI_POKOK,0) 
                                end as  TT_JP_PRS ,

                                case when (P_JKK_PRS > 100 ) then
                                    P_JKK_PRS
                                else
                                    coalesce(P_JKK_PRS*c.GAJI_POKOK,0) 
                                end as  TP_JKK_PRS ,

                                case when (P_JKK_PRS > 100 ) then
                                    P_JKK_PRS
                                else
                                    coalesce(P_JKK_PRS*c.GAJI_POKOK,0) 
                                end as  TP_JKK_PRS ,

                                case when (P_JKM_PRS > 100 ) then
                                    P_JKM_PRS
                                else
                                    coalesce(P_JKM_PRS*c.GAJI_POKOK,0) 
                                end as  TP_JKM_PRS ,

                                case when (P_JHT_PRS > 100 ) then
                                    P_JHT_PRS
                                else
                                    coalesce(P_JHT_PRS*c.GAJI_POKOK,0) 
                                end as  TP_JHT_PRS ,

                                case when (P_JKS_PRS > 100 ) then
                                    P_JKS_PRS
                                else
                                    coalesce(P_JKS_PRS*c.GAJI_POKOK,0) 
                                end as  TP_JKS_PRS ,

                                case when (P_JP_PRS > 100 ) then
                                    P_JP_PRS
                                else
                                    coalesce(P_JP_PRS*c.GAJI_POKOK,0) 
                                end as  TP_JP_PRS ,

                                case when (P_JP_KRY > 100 ) then
                                    P_JP_KRY
                                else
                                    coalesce(P_JP_KRY*c.GAJI_POKOK,0) 
                                end as  TP_JP_KRY ,

                                case when (P_JKS_KRY > 100 ) then
                                    P_JKS_KRY
                                else
                                    coalesce(P_JKS_KRY*c.GAJI_POKOK,0) 
                                end as  TP_JKS_KRY ,

                                case when (P_JHT_KRY > 100 ) then
                                    P_JHT_KRY
                                else
                                    coalesce(P_JHT_KRY*c.GAJI_POKOK,0) 
                                end as  TP_JHT_KRY ,

                              
                                CASE WHEN c.sd_pinjaman > now() THEN  c.p_pinjaman
                                ELSE 0
                                END as PINJAMAN,
                                coalesce(C.P_SP,0) AS SP,
                                coalesce(C.P_KOP,0) AS KOPERASI,
                                coalesce(C.P_MAKAN,0) AS MAKAN ,
                                CASE WHEN c.sts_transport = '1' THEN  coalesce(Count(1) * c.t_transport,0)
                                                                ELSE coalesce(c.t_transport,0)
                                                                END as t_transport,
                       
                                c.tgl_keluar,
                                Count(1) * coalesce(d.tunjangan_lain_harian,0) as tunjangan_lain_harian,
                                coalesce(e.tunjangan_lain_bulanan,0) as tunjangan_lain_bulanan,
                                Count(1) * coalesce(f.potongan_lain_harian,0) AS potongan_lain_harian,
                                coalesce(g.potongan_lain_bulanan,0) as potongan_lain_bulanan
                                FROM (payroll.transaksi_aktifitas_heading a INNER JOIN payroll.TRANSAKSI_AKTIFITAS_DETAIL_BULANAN b
                                ON (a .TGL_REGISTER = b.TGL_REGISTER) AND (a.NPK_MANDOR = b.NPK_MANDOR) AND (a.KODE_PT = b.KODE_PT)) 
                                INNER JOIN payroll.master_biodata c ON (b.NO_NPK = c.NO_NPK) AND (b.KODE_PT = c.KODE_PT or c.kode_pt='".$inti."' or c.kode_pt='".$plasma."')
                                LEFT JOIN (select a.kode_pt,a.kode_npk,     
                                    (sum( case when a.perhitungan='1' then
                                          (a.nilai / 100) * b.gaji_pokok
                                          else
                                          a.nilai
                                          end))
                                    as tunjangan_lain_harian             
                                     from payroll.biodata_tunjangan_potongan a 
                                     left join payroll.master_biodata b  on a.kode_pt=b.kode_pt and a.kode_npk=b.no_npk where a.tipe='1' and a.status='1' 
                                     group by a.kode_pt,a.kode_npk,a.status)
                                     d on a.kode_pt=d.kode_pt and b.no_npk=d.kode_npk
                                LEFT JOIN (select a.kode_pt,a.kode_npk,
                                    (sum( case when a.perhitungan='1' then
                                          (a.nilai / 100) * b.gaji_pokok
                                          else
                                          a.nilai
                                          end))       
                                      as tunjangan_lain_bulanan
                                     from payroll.biodata_tunjangan_potongan a 
                                     left join payroll.master_biodata b  on a.kode_pt=b.kode_pt and a.kode_npk=b.no_npk where a.tipe='1' and a.status='2'
                                     group by a.kode_pt,a.kode_npk)
                                     e on a.kode_pt=e.kode_pt and b.no_npk=e.kode_npk
                                LEFT JOIN (select a.kode_pt,a.kode_npk,     
                                    (sum( case when a.perhitungan='1' then
                                          (a.nilai / 100) * b.gaji_pokok
                                          else
                                          a.nilai
                                          end))
                                    as potongan_lain_harian            
                                     from payroll.biodata_tunjangan_potongan a 
                                     left join payroll.master_biodata b  on a.kode_pt=b.kode_pt and a.kode_npk=b.no_npk where a.tipe='2' and a.status='1' 
                                     group by a.kode_pt,a.kode_npk,a.status)
                                     f on a.kode_pt=f.kode_pt and b.no_npk=f.kode_npk
                                LEFT JOIN (select a.kode_pt,a.kode_npk,
                                    (sum( case when a.perhitungan='1' then
                                          (a.nilai / 100) * b.gaji_pokok
                                          else
                                          a.nilai
                                          end))       
                                      as potongan_lain_bulanan
                                     from payroll.biodata_tunjangan_potongan a 
                                     left join payroll.master_biodata b  on a.kode_pt=b.kode_pt and a.kode_npk=b.no_npk where a.tipe='2' and a.status='2'
                                     group by a.kode_pt,a.kode_npk)
                                     g on a.kode_pt=g.kode_pt and b.no_npk=g.kode_npk
                                    WHERE (((a.TGL_REGISTER) >= '".$periodeAwal."' AND a.tgl_register <= '".$periodeAkhir."')
                                    AND ((a.FLAG)='2') AND ((a.STATUS_CLOSING)='1') AND ((a.STATUS_GAJI)='1'))  and a.lokasi='".$lokasi."'
                                    GROUP BY a.KODE_PT, b.NO_NPK, c.T_JABATAN, c.T_MAKAN, c.GAJI_POKOK,c.nama,
                                    T_JKK_PRS,T_JKM_PRS,T_JHT_PRS,T_JKS_PRS,P_JKK_PRS,P_JKM_PRS,P_JHT_PRS,P_JKS_PRS,P_JKS_KRY,P_JHT_KRY,c.sts_makan,
                                    c.sts_jabatan,c.p_pinjaman,c.p_sp,c.p_makan,c.p_kop,c.sd_pinjaman,c.sts_transport,c.t_transport,c.tgl_keluar,d.tunjangan_lain_harian,
                                    e.tunjangan_lain_bulanan,f.potongan_lain_harian,g.potongan_lain_bulanan,T_JP_PRS,P_JP_PRS,P_JP_KRY
                                    HAVING (((a.KODE_PT)='".$site_id."')) ORDER BY B.NO_NPK");
      return $query->result();
    }

    public function getProsesGaji($site_id,$periodeAwal,$periodeAkhir,$lokasi){
      $query = $this->db->query(" SELECT a.KODE_DEPT, upper(b.KODE_BLOK) as kode_blok, b.KODE_ACTIVITY, b.NAMA_PEKERJAAN,c.KODE_PERKIRAAN, 
                                  Sum(b.HK) AS HK, 
                                  Sum(b.NILAI_HK) AS NILAI_HK, Sum(b.FISIK_HASIL) AS FISIK_HASIL, b.SATUAN,
                                  Sum(b.PUDING) AS PUDING, Sum(b.PREMI) AS PREMI, Sum(b.LEMBUR) AS LEMBUR, a.KODE_PT ,
                                  sum(b.t_makan) as makan,sum(b.t_jabatan) as t_jabatan,sum(b.t_transport) as t_transport,b.tm,sum(b.pinalti) as pinalti,b.bulan_tanam,b.tahun_tanam
                                  FROM payroll.TRANSAKSI_AKTIFITAS_HEADING a left JOIN payroll.TRANSAKSI_AKTIFITAS_DETAIL b ON a.KODE_PT = b.KODE_PT
                                  AND a.NPK_MANDOR = b.NPK_MANDOR AND a.TGL_REGISTER = b.TGL_REGISTER left JOIN accounting.setup_kode_activity c ON b.KODE_PT = c.KODE_PT
                                  AND b.KODE_ACTIVITY = c.KODE_ACTIVITY left JOIN payroll.MASTER_BIODATA d ON b.NO_NPK =d.NO_NPK and b.kode_pt=d.kode_pt
                                  WHERE (a.TGL_REGISTER >= '".$periodeAwal."' AND a.tgl_register <= '".$periodeAkhir."') AND a.STATUS_GAJI='2' AND (a.FLAG='2' or a.flag='3')  AND a.status_closing='1'
                                  and a.lokasi='".$lokasi."' and  b.no_npk <> '-'
                                  GROUP BY a.KODE_DEPT, upper(b.KODE_BLOK),b.tm, b.KODE_ACTIVITY, b.NAMA_PEKERJAAN, c.KODE_PERKIRAAN,b.SATUAN, a.KODE_PT,b.bulan_tanam,b.tahun_tanam
                                  HAVING a.KODE_PT='".$site_id."'");
      return $query->result();

      /*foreach($query->result() as $row){
         $this->db->query("insert into payroll.gaji_detail_temp 
          values ('10211','01/10211/BAHK/04-2015.99','".$row->kode_blok."','".$row->kode_activity."'
          ,'".$row->kode_perkiraan ."','".$row->kode_dept."'
          ,'".$row->nama_pekerjaan."','".$row->hk."','".$row->nilai_hk."','".$row->fisik_hasil."'
          ,'','".$row->puding."','".$row->premi."','".$row->lembur."'
          ,'0','".$row->makan."')");
      }*/
    }

    public function coratcoret(){
      $query = $this->db->query("select sum(nilai_hk) as nilai_hk,sum(puding) as puding,sum(premi) as premi,sum(lembur) as lembur,sum(t_jabatan) as jabatan,sum(t_makan) as makan from payroll.gaji_detail where no_ba='01/10211/BAHK/04-2015.99'");
      foreach($query->result() as $row){
        echo $row->nilai_hk."+".$row->puding."+".$row->premi."+".$row->lembur."+".$row->jabatan."+".$row->makan;
        $total = $row->nilai_hk + $row->puding + $row->premi + $row->lembur + $row->jabatan + $row->makan;
        echo "<br>".$total;
      };
    }

    public function selectProsesGaji($limit ='', $offset ='',$filter = 'and'){
      $limitOffset = "";
       if (($limit !='') || ($offset != '')){
          $limitOffset .="limit ".$limit." offset ".$offset;
        }

      $is_pay_aktivitas      =  $this->session->userdata['session_hak']['is_pay_aktivitas'];
      $is_pay_bulanan        =  $this->session->userdata['session_hak']['is_pay_bulanan'];
      $where = "";
       $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        if ($filter != ""){
            $where .= "and (upper(no_ba) like '%".$filter ."%'";
            $where .= " or to_char(tgl_ba,'DD-MM-YYYY') =  '".$filter ."'";  
            $where .= " or to_char(periode_awal,'DD-MM-YYYY') = '".$filter ."'";     
            $where .= " or to_char(periode_akhir,'DD-MM-YYYY') =  '".$filter ."'";    
            $where .= " or kode_pt like '%".$filter ."%')";    
                       
        }

      // if($this->session->userdata['session_hak']['is_pay_aktivitas'] == 't' || $this->session->userdata['session_hak']['is_pay_aktivitas'] == 't'){

      //       $where .=' and ( ';
     
      //     if($this->session->userdata['session_hak']['is_pay_aktivitas'] == 't' && $this->session->userdata['session_hak']['is_pay_bulanan'] == 't'){
      //       $where .="status_gaji='2' or status_gaji='1'";
      //     }else if ($this->session->userdata['session_hak']['is_pay_aktivitas'] == 't'){
      //        $where .="status_gaji='2'";
      //     }else if ($this->session->userdata['session_hak']['is_pay_bulanan'] == 't'){
      //        $where .="status_gaji='1'";
      //     }
      //     $where .=")";
      // }

        if($this->session->userdata['session_hak']['is_pay_aktivitas'] == 't' && $this->session->userdata['session_hak']['is_pay_bulanan'] == 't'){
          
            $where .=" and (status_gaji='2' or status_gaji='1' or status_gaji='')";
          
          }else if ($this->session->userdata['session_hak']['is_pay_aktivitas'] == 't' && $this->session->userdata['session_hak']['is_pay_bulanan'] == 'f'){
             $where .=" and(status_gaji='2' or status_gaji='')";
             
          }else if ($this->session->userdata['session_hak']['is_pay_bulanan'] == 't' && $this->session->userdata['session_hak']['is_pay_aktivitas'] == 'f'){
             $where .=" and(status_gaji='1' or status_gaji='')";
             
          }else{
             $where .=" and(status_gaji='2' or status_gaji='')";
            
          }
         //if ($this->session->userdata['session_hak']['is_admin'] != 't') {
        
          $where .= " and kode_pt in (".$arrayTxt.")";
        //}

        $query = $this->db->query("select *,to_char(tgl_ba,'DD-MM-YYYY') as tgl_ba,to_char(periode_awal,'DD-MM-YYYY') as periode_awalx,to_char(periode_akhir,'DD-MM-YYYY') as periode_akhirx 
                                    from payroll.gaji_heading where tgl_posting is null ".$where." order by periode_awal  desc ".$limitOffset );

        if ($query->num_rows() > 0) {
          return $query->result();
        }
        else{
          return false;
        }
    }

     public function countProsesGaji($filter){
       $is_pay_aktivitas      =  $this->session->userdata['session_hak']['is_pay_aktivitas'];
      $is_pay_bulanan        =  $this->session->userdata['session_hak']['is_pay_bulanan'];
      $where = "";
       $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
         if ($filter != ""){
            $where .= "and (upper(no_ba) like '%".$filter ."%'";
            $where .= " or to_char(tgl_ba,'DD-MM-YYYY') =  '".$filter."'";  
            $where .= " or to_char(periode_awal,'DD-MM-YYYY') = '".$filter."'";     
            $where .= " or to_char(periode_akhir,'DD-MM-YYYY') =  '".$filter."'";    
            $where .= " or kode_pt like '%".$filter ."%')";                           
        }

        if($this->session->userdata['session_hak']['is_pay_aktivitas'] == 't' || $this->session->userdata['session_hak']['is_pay_aktivitas'] == 't'){
          if (strlen($where) == 0){
            $where .=' where (';
          }else{
            $where .=' and ( ';
          }
          if($this->session->userdata['session_hak']['is_pay_aktivitas'] == 't' && $this->session->userdata['session_hak']['is_pay_bulanan'] == 't'){
            $where .="status_gaji='2' or status_gaji='1'";
          }else if ($this->session->userdata['session_hak']['is_pay_aktivitas'] == 't'){
             $where .="status_gaji='2'";
          }else if ($this->session->userdata['session_hak']['is_pay_bulanan'] == 't'){
             $where .="status_gaji='1'";
          }
          $where .=")";
         }

        if ($this->session->userdata['session_hak']['is_admin'] != 't') {
          if (strlen($where) == 0){
            $where .=' where (';
          }else{
            $where .=' and (';
          }
          $where .= " kode_pt in (".$arrayTxt."))";
        }

        if ($this->session->userdata['session_hak']['is_admin'] != 't') {
           if (strlen($where) == 0){
            $where .=' where (';
          }else{
            $where .=' and (';
          }
          $where .= " kode_pt in (".$arrayTxt."))";
        }

        $query = $this->db->query("select * from payroll.gaji_heading ".$where);

       return $query->num_rows();
       
    }

    public function prosesGajiPost($site,$no_ba,$tgl_ba,$periodeAwal,$periodeAkhir,$statusaktifitas,$total,$lokasi,&$status_ump,$kode_npk1,$kode_npk2,$kode_npk3,$kode_npk4,$kode_npk5,$detail){
        $this->db->trans_start();
        $this->db->query("delete from payroll.gaji_heading where no_ba ='".$no_ba."'");
        $this->db->query("delete from payroll.gaji_detail where no_ba ='".$no_ba."'");
        $this->db->query("delete from payroll.gaji_detail_akumulasi where no_ba ='".$no_ba."'");
        $this->db->query("delete from payroll.gaji_detail_sebelumnya  where no_ba ='".$no_ba."'");
        $this->db->query("delete from payroll.gaji_detail_bulanan where no_ba ='".$no_ba."'");
        $year=date("Y");
        $inti = (int)$site-1;
        $plasma = (int)$site+1;

        $this->db->query("INSERT INTO payroll.gaji_heading values 
                        ('".$site."','".$no_ba."','".$tgl_ba."','".$periodeAwal."','".$periodeAkhir."'
                          ,'2','".$this->session->userdata['logged_in']['npk']."','1','".$total."','".$statusaktifitas."',now(),'".$lokasi."',null,'".$kode_npk1."','".$kode_npk2."','".$kode_npk3."','".$kode_npk4."','f','".$kode_npk5."')");
        if ($statusaktifitas == '2'){
        $this->db->query("INSERT INTO payroll.gaji_detail_sebelumnya 
                          ( KODE_PT, NO_BA, KODE_DEPT, KODE_BLOK, KODE_ACTIVITY, NAMA_PEKERJAAN, KODE_PERKIRAAN, HK, NILAI_HK, FISIK_HASIL, SATUAN, PUDING, PREMI, LEMBUR,T_JABATAN,T_MAKAN,T_TRANSPORT,INSERT_DATE,TM,PINALTI,BULAN_TANAM,TAHUN_TANAM )
                          SELECT '".$site."', '".$no_ba."',a.KODE_DEPT,b.KODE_BLOK,b.KODE_ACTIVITY, b.NAMA_PEKERJAAN, 
                          CASE WHEN c.kode_perkiraan is null THEN '-'
                            ELSE c.kode_perkiraan
                          END
                          , 
                          Sum(b.HK) AS HK, Sum(b.NILAI_HK) AS NILAI_HK, Sum(b.FISIK_HASIL) AS FISIK_HASIL, 
                          CASE WHEN c.SATUAN is null THEN '-'
                            ELSE c.SATUAN
                          END, 
                          Sum(b.PUDING) AS PUDING, Sum(b.PREMI) AS PREMI, Sum(b.LEMBUR) AS LEMBUR,sum(b.T_JABATAN) as JABATAN,
                          sum(b.T_MAKAN) AS MAKAN ,sum(b.T_TRANSPORT) as t_transport,now(), 
                          CASE WHEN b.tm is null THEN '-'
                            ELSE b.tm
                          END,sum(b.pinalti),b.bulan_tanam,b.tahun_tanam
                          FROM ((payroll.TRANSAKSI_AKTIFITAS_HEADING a left JOIN payroll.TRANSAKSI_AKTIFITAS_DETAIL b 
                          ON (a.TGL_REGISTER = b.TGL_REGISTER) AND (a.NPK_MANDOR = b.NPK_MANDOR) AND (a.KODE_PT = b.KODE_PT)) 
                          left JOIN accounting.setup_kode_activity c ON (b.KODE_ACTIVITY = c.KODE_ACTIVITY) AND (b.KODE_PT = c.KODE_PT)) 
                          left JOIN payroll.MASTER_BIODATA d ON b.NO_NPK = d.NO_NPK 
                          WHERE to_char(a.tgl_register,'YYYY') ='".$year."' and a.TGL_REGISTER < '".$periodeAwal."'  AND a.STATUS_GAJI='2' AND a.FLAG <>'1'
                                    and a.lokasi='".$lokasi."' and  b.no_npk <> '-'
                          GROUP BY a.KODE_DEPT, b.KODE_BLOK, b.KODE_ACTIVITY, b.NAMA_PEKERJAAN, c.KODE_PERKIRAAN, c.SATUAN,a.KODE_PT,b.tm,b.bulan_tanam,b.tahun_tanam
                          HAVING (((a.KODE_PT)='".$site."'));
                          ");
        $this->db->query("INSERT INTO payroll.gaji_detail 
                          ( KODE_PT, NO_BA, KODE_DEPT, KODE_BLOK, KODE_ACTIVITY, NAMA_PEKERJAAN, KODE_PERKIRAAN, HK,
                           NILAI_HK, FISIK_HASIL, SATUAN, PUDING, PREMI, LEMBUR,T_JABATAN,T_MAKAN,T_TRANSPORT,INSERT_DATE,TM,PINALTI,BULAN_TANAM,TAHUN_TANAM )
                          SELECT '".$site."', '".$no_ba."',a.KODE_DEPT, UPPER(b.KODE_BLOK) as kode_blok, b.KODE_ACTIVITY, b.NAMA_PEKERJAAN,
                                    CASE WHEN c.kode_perkiraan is null THEN '-'
                                      ELSE c.kode_perkiraan
                                    END
                                    , Sum(b.HK) AS HK, 
                                    Sum(b.NILAI_HK) AS NILAI_HK, Sum(b.FISIK_HASIL) AS FISIK_HASIL, 
                                    CASE WHEN c.SATUAN is null THEN '-'
                                      ELSE c.SATUAN
                                    END,
                                    Sum(b.PUDING) AS PUDING, Sum(b.PREMI) AS PREMI, Sum(b.LEMBUR) AS LEMBUR,SUM(b.t_jabatan) ,
                                    sum(b.t_makan) as makan,SUM(b.t_transport) as t_transport ,now(),
                                    CASE WHEN b.tm is null THEN '-'
                                      ELSE b.tm
                                    END
                                    ,sum(b.pinalti),b.bulan_tanam,b.tahun_tanam
                                    FROM payroll.TRANSAKSI_AKTIFITAS_HEADING a left JOIN payroll.TRANSAKSI_AKTIFITAS_DETAIL b ON a.KODE_PT = b.KODE_PT
                                    AND a.NPK_MANDOR = b.NPK_MANDOR AND a.TGL_REGISTER = b.TGL_REGISTER left JOIN accounting.setup_kode_activity c ON b.KODE_PT = c.KODE_PT
                                    AND b.KODE_ACTIVITY = c.KODE_ACTIVITY left JOIN payroll.MASTER_BIODATA d ON b.NO_NPK =d.NO_NPK 
                                    WHERE a.TGL_REGISTER >= '".$periodeAwal."' AND  a.tgl_register <='".$periodeAkhir."' AND a.STATUS_GAJI='2' AND a.FLAG <>'1'
                                    and a.lokasi='".$lokasi."' and  b.no_npk <> '-'
                                    GROUP BY a.KODE_DEPT, UPPER(b.KODE_BLOK), b.KODE_ACTIVITY, b.NAMA_PEKERJAAN, c.KODE_PERKIRAAN,c.SATUAN, a.KODE_PT,b.tm,b.bulan_tanam,b.tahun_tanam
                                    HAVING (((a.KODE_PT)='".$site."'));
                          ");
         $this->db->query("INSERT INTO payroll.gaji_detail_akumulasi
                          ( KODE_PT, NO_BA, KODE_DEPT, KODE_BLOK, KODE_ACTIVITY, NAMA_PEKERJAAN, KODE_PERKIRAAN, HK, NILAI_HK, FISIK_HASIL, SATUAN, 
                            PUDING, PREMI, LEMBUR,T_JABATAN,T_MAKAN,T_TRANSPORT,INSERT_DATE,TM,PINALTI,BULAN_TANAM,TAHUN_TANAM )
                          SELECT '".$site."', '".$no_ba."',a.KODE_DEPT,b.KODE_BLOK,b.KODE_ACTIVITY, b.NAMA_PEKERJAAN, 
                          CASE WHEN c.kode_perkiraan is null THEN '-'
                            ELSE c.kode_perkiraan
                          END
                          , 
                          Sum(b.HK) AS HK, Sum(b.NILAI_HK) AS NILAI_HK, Sum(b.FISIK_HASIL) AS FISIK_HASIL, 
                          CASE WHEN c.SATUAN is null THEN '-'
                            ELSE c.SATUAN
                          END, 
                          Sum(b.PUDING) AS PUDING, Sum(b.PREMI) AS PREMI, Sum(b.LEMBUR) AS LEMBUR,
                          sum(b.T_JABATAN) as JABATAN,sum(b.T_MAKAN) AS MAKAN , sum(b.T_TRANSPORT) as t_transport ,now(),
                          CASE WHEN b.tm is null THEN '-'
                            ELSE b.tm
                          END
                          ,sum(b.pinalti),b.bulan_tanam,b.tahun_tanam
                          FROM ((payroll.TRANSAKSI_AKTIFITAS_HEADING a left JOIN payroll.TRANSAKSI_AKTIFITAS_DETAIL b 
                          ON (a.TGL_REGISTER = b.TGL_REGISTER) AND (a.NPK_MANDOR = b.NPK_MANDOR) AND (a.KODE_PT = b.KODE_PT)) 
                          left JOIN accounting.setup_kode_activity c ON (b.KODE_ACTIVITY = c.KODE_ACTIVITY) AND (b.KODE_PT = c.KODE_PT)) 
                          left JOIN payroll.MASTER_BIODATA d ON b.NO_NPK = d.NO_NPK 
                          WHERE  to_char(a.tgl_register,'YYYY') ='".$year."' and a.tgl_register <='".$periodeAkhir."' AND a.STATUS_GAJI='2' AND a.FLAG <>'1' AND a.status_closing ='1'
                                    and a.lokasi='".$lokasi."' and  b.no_npk <> '-'
                          GROUP BY a.KODE_DEPT, b.KODE_BLOK, b.KODE_ACTIVITY, b.NAMA_PEKERJAAN, c.KODE_PERKIRAAN, c.SATUAN,a.KODE_PT,b.tm,b.bulan_tanam,b.tahun_tanam
                          HAVING (((a.KODE_PT)='".$site."'));
                          ");
          $sql = $this->db->query("select nilai from payroll.setup_ump where kode_pt='".$site."'");
          if($sql->num_rows()>0){
            $pengali = $sql->row('nilai');
          }else{
            $status_ump = false;
            return false;
          }  
          

          $this->db->query("INSERT INTO payroll.gaji_detail_bulanan 
                           ( NO_BA, 
                            KODE_PT, 
                            NO_NPK,
                            LEMBUR, 
                            GAJI_POKOK,
                            puding, 
                            T_JABATAN,
                            premi, 
                            P_PINJAMAN,
                            T_JKK_PRS, 
                            T_JKM_PRS, 
                            T_JHT_PRS,
                            T_JKS_PRS,
                            T_JP_PRS, 
                            P_JKK_PRS, 
                            P_JKM_PRS, 
                            P_JHT_PRS, 
                            P_JKS_PRS, 
                            P_JKS_KRY, 
                            P_JHT_KRY, 
                            P_JP_PRS,
                            P_JP_KRY,
                            P_SP, 
                            P_KOP,
                            P_MAKAN,
                            T_LAIN,
                            P_LAIN,                            
                            TOTAL,
                            INSERT_DATE,HK,status_gaji,t_transport,t_makan,pinalti,kode_pt_bio)
                            SELECT  '".$no_ba."','".$site."',b.NO_NPK AS NO_NPK,
                                     Sum(b.LEMBUR)
                                       AS LEMBUR,
                                   sum(b.nilai_hk)
                                      AS gaji_pokok,         
                                    sum(b.puding) as puding ,
                                    sum(b.t_jabatan) as t_jabatan, 
                                    sum(b.premi) as premi, 
                                   
                                      (CASE WHEN c.sd_pinjaman > now() THEN  c.p_pinjaman
                                          ELSE 0 
                                          END)
                                      as POTONGAN_PINJAMAN,
                                      
                                      ( case when (T_JKK_PRS > 100) then 
                                          T_JKK_PRS
                                        else
                                           
                                                (T_JKK_PRS* ".$pengali.")
                                       
                                        end    
                                      )  AS TT_JKK_PRS,
                                      
                                      ( case when (T_JKM_PRS > 100) then 
                                          T_JKM_PRS
                                        else
                                            
                                          ( T_JKM_PRS*".$pengali.")
                                      
                                        end    
                                      )  AS TT_JKM_PRS,
                                      
                                      ( case when (T_JKK_PRS > 100) then 
                                          T_JHT_PRS
                                        else
                                         
                                          ( T_JHT_PRS*".$pengali.")
                                    
                                        end    
                                      )  AS TT_JHT_PRS,
                                      
                                      ( case when (T_JKS_PRS > 100) then 
                                          T_JKS_PRS
                                        else
                                            
                                          ( T_JKS_PRS*".$pengali.")
                                  
                                        end    
                                      )  AS TT_JKS_PRS,

                                      ( case when (T_JP_PRS > 100) then 
                                          T_JP_PRS
                                        else
                                            
                                          ( T_JP_PRS*".$pengali.")
                                 
                                        end    
                                      )  AS TT_JP_PRS,

                                      ( case when (P_JKK_PRS > 100) then 
                                          P_JKK_PRS
                                        else
                                           
                                          ( P_JKK_PRS*".$pengali.")
                                      
                                        end    
                                      )  AS TP_JKK_PRS,

                                      ( case when (P_JKM_PRS > 100) then 
                                          P_JKM_PRS
                                        else
                                           
                                          ( P_JKM_PRS*".$pengali.")
                                  
                                        end    
                                      )  AS TP_JKM_PRS,

                                      ( case when (P_JHT_PRS > 100) then 
                                          P_JHT_PRS
                                        else
                                          
                                          ( P_JHT_PRS*".$pengali.")
                                  
                                        end    
                                      )  AS TP_JHT_PRS,

                                      ( case when (P_JKS_PRS > 100) then 
                                          P_JKS_PRS
                                        else
                                            
                                          ( P_JKS_PRS*".$pengali.")
                                      
                                        end    
                                      )  AS TP_JKS_PRS,
                                      
                                      ( case when (P_JKS_KRY > 100) then 
                                          P_JKS_KRY
                                        else
                                           
                                          ( P_JKS_KRY*".$pengali.")
                                 
                                        end    
                                      )  AS TP_JKS_KRY,

                                      ( case when (P_JHT_KRY > 100) then 
                                          P_JHT_KRY
                                        else
                                           
                                          ( P_JHT_KRY*".$pengali.")
                                  
                                        end    
                                      )  AS TP_JHT_KRY, 

                                      ( case when (P_JP_PRS > 100) then 
                                          P_JP_PRS
                                        else
                                          
                                          ( P_JP_PRS*".$pengali.")
                                     
                                        end    
                                      )  AS TP_JP_PRS, 

                                      ( case when (P_JP_KRY > 100) then 
                                          P_JP_KRY
                                        else
                                           
                                          ( P_JP_KRY*".$pengali.")
                                   
                                        end    
                                      )  AS TP_JP_KRY,         
                                                           
                                                            
                                                            
                                      c.P_SP as p_sp,
                                                           
                                      c.P_KOP as p_kop, 
                                                            
                                      c.P_MAKAN as p_makan,
                                     
                                        (Count(1) * coalesce(d.tunjangan_lain_harian,0)) + (coalesce(e.tunjangan_lain_bulanan,0)) as T_LAIN, 
                                        (Count(1) * coalesce(f.potongan_lain_harian,0)) + (coalesce(g.potongan_lain_bulanan,0))  as P_LAIN, 
                                   
                                      (sum(b.nilai_hk)+
                                      sum(b.t_jabatan) +  
                                      sum(b.puding) +
                                      sum(b.premi) +
                                      sum(b.lembur) +
                                      ( case when (T_JKK_PRS > 100) then 
                                          T_JKK_PRS
                                        else
                                           
                                                (T_JKK_PRS* ".$pengali.")
                                          
                                        end    
                                      )  +
                                      
                                      ( case when (T_JKM_PRS > 100) then 
                                          T_JKM_PRS
                                        else
                                            
                                          ( T_JKM_PRS*".$pengali.")
                                        
                                        end    
                                      )  +
                                      
                                      ( case when (T_JKK_PRS > 100) then 
                                          T_JHT_PRS
                                        else
                                           
                                          ( T_JHT_PRS*".$pengali.")
                                       
                                        end    
                                      )  +
                                      
                                      ( case when (T_JKS_PRS > 100) then 
                                          T_JKS_PRS
                                        else
                                             
                                          ( T_JKS_PRS*".$pengali.")
                                     
                                        end    
                                      )  +

                                      ( case when (T_JP_PRS > 100) then 
                                          T_JP_PRS
                                        else
                                            
                                          ( T_JP_PRS*".$pengali.")
                                        
                                        end    
                                      )  +
                                      (Count(1) * coalesce(d.tunjangan_lain_harian,0)) + (coalesce(e.tunjangan_lain_bulanan,0)))-
                                      (CASE WHEN c.sd_pinjaman > now() THEN  c.p_pinjaman
                                      ELSE 0
                                      END+
                                      ( case when (P_JKK_PRS > 100) then 
                                          P_JKK_PRS
                                        else
                                            
                                          ( P_JKK_PRS*".$pengali.")
                                          
                                        end    
                                      )  +

                                      ( case when (P_JKM_PRS > 100) then 
                                          P_JKM_PRS
                                        else
                                            
                                          ( P_JKM_PRS*".$pengali.")
                                       
                                        end    
                                      )  +

                                      ( case when (P_JHT_PRS > 100) then 
                                          P_JHT_PRS
                                        else
                                            
                                          ( P_JHT_PRS*".$pengali.")
                                    
                                        end    
                                      )  +

                                      ( case when (P_JKS_PRS > 100) then 
                                          P_JKS_PRS
                                        else
                                           
                                          ( P_JKS_PRS*".$pengali.")
                                    
                                        end    
                                      )  +

                                      ( case when (P_JKS_KRY > 100) then 
                                          P_JKS_KRY
                                        else
                                          
                                          ( P_JKS_KRY*".$pengali.")
                                      
                                        end    
                                      ) +

                                      ( case when (P_JHT_KRY > 100) then 
                                          P_JHT_KRY
                                        else
                                          
                                          ( P_JHT_KRY*".$pengali.")
                                  
                                        end    
                                      )  + 

                                      ( case when (P_JP_PRS > 100) then 
                                          P_JP_PRS
                                        else
                                          
                                          ( P_JP_PRS*".$pengali.")
                                      
                                        end    
                                      )  + 

                                      ( case when (P_JP_KRY > 100) then 
                                          P_JP_KRY
                                        else
                                           
                                          ( P_JP_KRY*".$pengali.")
                                     
                                        end    
                                      )  +
                                      c.P_SP+c.P_KOP+ (Count(1) * coalesce(f.potongan_lain_harian,0)) + (coalesce(g.potongan_lain_bulanan,0))) 
                                    AS TOTAL,                                
                                now(),
                                sum(b.hk),'".$statusaktifitas."',sum(b.t_transport),sum(b.t_makan),
                                Sum(b.pinalti)  AS pinalti,c.kode_pt as kode_pt_bio
                                FROM (payroll.TRANSAKSI_AKTIFITAS_HEADING a INNER JOIN payroll.TRANSAKSI_AKTIFITAS_DETAIL b 
                                ON (a.TGL_REGISTER = b.TGL_REGISTER) AND (a.NPK_MANDOR = b.NPK_MANDOR) AND (a.KODE_PT = b.KODE_PT))
                                INNER JOIN payroll.MASTER_BIODATA c ON (b.NO_NPK = c.NO_NPK) 
                                LEFT JOIN (select a.kode_pt,a.kode_npk,     
                                    (sum( case when a.perhitungan='1' then
                                          (a.nilai / 100) * b.gaji_pokok
                                          else
                                          a.nilai
                                          end))
                                    as tunjangan_lain_harian             
                                     from payroll.biodata_tunjangan_potongan a 
                                     left join payroll.master_biodata b  on (a.kode_pt=b.kode_pt or b.kode_pt='".$inti."' or b.kode_pt='".$plasma."') and a.kode_npk=b.no_npk where a.tipe='1' and a.status='1' 
                                     group by a.kode_pt,a.kode_npk,a.status)
                                     d on a.kode_pt=d.kode_pt and b.no_npk=d.kode_npk
                                LEFT JOIN (select a.kode_pt,a.kode_npk,
                                    (sum( case when a.perhitungan='1' then
                                          (a.nilai / 100) * b.gaji_pokok
                                          else
                                          a.nilai
                                          end))       
                                      as tunjangan_lain_bulanan
                                     from payroll.biodata_tunjangan_potongan a 
                                     left join payroll.master_biodata b  on (a.kode_pt=b.kode_pt or b.kode_pt='".$inti."' or b.kode_pt='".$plasma."') and a.kode_npk=b.no_npk where a.tipe='1' and a.status='2'
                                     group by a.kode_pt,a.kode_npk)
                                     e on a.kode_pt=e.kode_pt and b.no_npk=e.kode_npk
                                LEFT JOIN (select a.kode_pt,a.kode_npk,     
                                    (sum( case when a.perhitungan='1' then
                                          (a.nilai / 100) * b.gaji_pokok
                                          else
                                          a.nilai
                                          end))
                                    as potongan_lain_harian            
                                     from payroll.biodata_tunjangan_potongan a 
                                     left join payroll.master_biodata b  on (a.kode_pt=b.kode_pt or b.kode_pt='".$inti."' or b.kode_pt='".$plasma."') and a.kode_npk=b.no_npk where a.tipe='2' and a.status='1' 
                                     group by a.kode_pt,a.kode_npk,a.status)
                                     f on a.kode_pt=f.kode_pt and b.no_npk=f.kode_npk
                                LEFT JOIN (select a.kode_pt,a.kode_npk,
                                    (sum( case when a.perhitungan='1' then
                                          (a.nilai / 100) * b.gaji_pokok
                                          else
                                          a.nilai
                                          end))       
                                      as potongan_lain_bulanan
                                     from payroll.biodata_tunjangan_potongan a 
                                     left join payroll.master_biodata b  on (a.kode_pt=b.kode_pt or b.kode_pt='".$inti."' or b.kode_pt='".$plasma."') and a.kode_npk=b.no_npk where a.tipe='2' and a.status='2'
                                     group by a.kode_pt,a.kode_npk)
                                     g on a.kode_pt=g.kode_pt and b.no_npk=g.kode_npk

                                WHERE a.TGL_REGISTER >= '".$periodeAwal."' AND  a.tgl_register <='".$periodeAkhir."' AND a.STATUS_GAJI='2' AND a.FLAG <>'1' 
                                    and a.lokasi='".$lokasi."' and  b.no_npk <> '-'
                                GROUP BY a.KODE_PT, b.NO_NPK ,c.sd_pinjaman,c.p_pinjaman
                                ,T_JKK_PRS,T_JKM_PRS,T_JHT_PRS,T_JKS_PRS,P_JKK_PRS,P_JKM_PRS,P_JHT_PRS,P_JKS_PRS,P_JKS_KRY,P_JHT_KRY,c.P_SP,
                                c.P_KOP,c.sts_makan,c.sts_jabatan,c.p_makan,c.sts_transport,d.tunjangan_lain_harian,
                                e.tunjangan_lain_bulanan,f.potongan_lain_harian,g.potongan_lain_bulanan,t_jp_prs,p_jp_prs,p_jp_kry,c.kode_pt
                                HAVING (((a.KODE_PT)='".$site."'));
                             ");

            //update kemandoran ke paling terakhir d setup
            $qry = $this->db->query("UPDATE
                                          payroll.transaksi_aktifitas_detail a
                                      SET
                                          mandor_asal = subquery.mandor_setup
                                      FROM
                                          (select a.kode_pt,a.npk_mandor,a.no_npk,a.tgl_register,b.npk_mandor as mandor_setup,a.mandor_asal from payroll.transaksi_aktifitas_detail a 
                                                                           left join payroll.setup_mandor_detail b on a.no_npk=b.no_npk
                                                                           left join payroll.transaksi_aktifitas_heading c on a.kode_pt=c.kode_pt and a.npk_mandor=c.npk_mandor 
                                                                           and a.tgl_register=c.tgl_register
                                                                           where
                                               a.kode_pt='".$site."' and 
                                                                          a.TGL_REGISTER >= '".$periodeAwal."' AND  a.tgl_register <='".$periodeAkhir."' AND c.STATUS_GAJI='2' 
                                                                          and a.mandor_asal <> b.npk_mandor 
                                                                          ) as subquery
                                      WHERE
                                          a.kode_pt=subquery.kode_pt and a.npk_mandor = subquery.npk_mandor and a.tgl_register=subquery.tgl_register and a.no_npk=subquery.no_npk");
            
            // foreach ($qry->result() as $row) {
            //     $this->db->query("update payroll.transaksi_aktifitas_detail set mandor_asal='".$row->npk_mandor."' where kode_pt='".$site."' 
            //                       and no_npk='".$row->no_npk."' and TGL_REGISTER >= '".$periodeAwal."' AND  
            //                       tgl_register <='".$periodeAkhir."'");
            // }
       
      }else{
          $this->db->query("INSERT INTO payroll.gaji_detail_bulanan 
                           (NO_BA, 
                            KODE_PT, 
                            NO_NPK,
                            LEMBUR, 
                            GAJI_POKOK,
                            T_MAKAN, 
                            T_JABATAN,
                            T_TRANSPORT, 
                            P_PINJAMAN,
                            T_JKK_PRS, 
                            T_JKM_PRS, 
                            T_JHT_PRS,
                            T_JKS_PRS,
                            T_JP_PRS ,
                            P_JKK_PRS, 
                            P_JKM_PRS, 
                            P_JHT_PRS, 
                            P_JKS_PRS,
                            P_JP_PRS, 
                            P_JKS_KRY, 
                            P_JHT_KRY, 
                            P_JP_KRY,
                            P_SP, 
                            P_KOP,
                            P_MAKAN,
                            T_LAIN,
                            P_LAIN,                            
                            TOTAL,
                            INSERT_DATE,HK,kode_pt_bio)
                            SELECT  '".$no_ba."','".$site."',b.NO_NPK AS NO_NPK,
                                     Sum(b.LEMBUR) AS LEMBUR,
                                    c.gaji_pokok AS gaji_pokok,         
                                                            
                                      (CASE WHEN c.sts_makan = '1' THEN 
                                            sum(case when b.kode_absen <> 'M' then
                                               c.t_makan
                                            else
                                              0
                                            end)
                                         ELSE 
                                            c.t_makan
                                         END)
                                        as t_makan,
                                   
                                      (CASE WHEN c.sts_jabatan = '1' THEN  Count(1) * c.t_jabatan
                                                                                            ELSE c.t_jabatan
                                                                                            END)
                                                                      as t_jabatan, 
                                   
                                      (CASE WHEN c.sts_transport = '1' THEN  Count(1) * c.t_transport
                                                                                          ELSE c.t_transport
                                                                                          END)
                                                                     as t_transport, 
                                                            
                                      (CASE WHEN c.sd_pinjaman > now() THEN  c.p_pinjaman
                                          ELSE 0
                                          END)
                                     as POTONGAN_PINJAMAN,
                                             
                                       ( case when (T_JKK_PRS > 100) then                                                 
                                          T_JKK_PRS
                                        else
                                            
                                                (T_JKK_PRS* C.GAJI_POKOK)
                                     
                                        end    
                                      )  AS TT_JKK_PRS,
                                      
                                      ( case when (T_JKM_PRS > 100) then 
                                          T_JKM_PRS
                                        else
                                            
                                          ( T_JKM_PRS* C.GAJI_POKOK)
                                
                                        end    
                                      )  AS TT_JKM_PRS,
                                      
                                      ( case when (T_JKK_PRS > 100) then 
                                          T_JHT_PRS
                                        else
                                             
                                          ( T_JHT_PRS* C.GAJI_POKOK)
                                    
                                        end    
                                      )  AS TT_JHT_PRS,
                                      
                                      ( case when (T_JKS_PRS > 100) then 
                                          T_JKS_PRS
                                        else
                                           
                                          ( T_JKS_PRS* C.GAJI_POKOK)
                                    
                                        end    
                                      )  AS TT_JKS_PRS,

                                      ( case when (T_JP_PRS > 100) then 
                                          T_JP_PRS
                                        else
                                          
                                          ( T_JP_PRS* C.GAJI_POKOK)
                                    
                                        end    
                                      )  AS TT_JP_PRS,

                                      ( case when (P_JKK_PRS > 100) then 
                                          P_JKK_PRS
                                        else
                                           
                                          ( P_JKK_PRS* C.GAJI_POKOK)
                                     
                                        end    
                                      )  AS TP_JKK_PRS,

                                      ( case when (P_JKM_PRS > 100) then 
                                          P_JKM_PRS
                                        else
                                           
                                          ( P_JKM_PRS* C.GAJI_POKOK)
                                    
                                        end    
                                      )  AS TP_JKM_PRS,

                                      ( case when (P_JHT_PRS > 100) then 
                                          P_JHT_PRS
                                        else
                                            
                                          ( P_JHT_PRS* C.GAJI_POKOK)
                               
                                        end    
                                      )  AS TP_JHT_PRS,
                                      
                                      ( case when (P_JKS_PRS > 100) then 
                                          P_JKS_PRS
                                        else
                                            
                                          ( P_JKS_PRS* C.GAJI_POKOK)
                                          
                                        end    
                                      )  AS TP_JKS_PRS,
                                      
                                      ( case when (P_JP_PRS > 100) then 
                                          P_JP_PRS
                                        else
                                            
                                          ( P_JP_PRS* C.GAJI_POKOK)
                                       
                                        end    
                                      )  AS TP_JP_PRS, 

                                      
                                      
                                      ( case when (P_JKS_KRY > 100) then 
                                          P_JKS_KRY
                                        else
                                           
                                          ( P_JKS_KRY* C.GAJI_POKOK)
                                      
                                        end    
                                      )  AS TP_JKS_KRY, 


                                      ( case when (P_JHT_KRY > 100) then 
                                          P_JHT_KRY
                                        else
                                           
                                          ( P_JHT_KRY* C.GAJI_POKOK)
                            
                                        end    
                                      )  AS TP_JHT_KRY, 

                                      

                                      ( case when (P_JP_KRY > 100) then 
                                          P_JP_KRY
                                        else
                                            
                                          ( P_JP_KRY* C.GAJI_POKOK)
                                
                                        end    
                                      )  AS TP_JP_KRY,   
                                                           
                                                            
                                                            
                                      c.P_SP as p_sp,
                                                           
                                      c.P_KOP as p_kop, 
                                                           
                                      c.P_MAKAN as p_makan,
                                     
                                        (Count(1) * coalesce(d.tunjangan_lain_harian,0)) + (coalesce(e.tunjangan_lain_bulanan,0)) as T_LAIN, 
                                      
                                        (Count(1) * coalesce(f.potongan_lain_harian,0)) + (coalesce(g.potongan_lain_bulanan,0)) as P_LAIN, 
                                     
                                      (c.GAJI_POKOK+
                                      CASE WHEN c.sts_jabatan = '1' THEN  Count(1) * c.t_jabatan
                                              ELSE c.t_jabatan
                                              END +  
                             
                                      (CASE WHEN c.sts_makan = '1' THEN 
                                            sum(case when b.kode_absen = 'K' then
                                               c.t_makan
                                            else
                                              0
                                            end)
                                         ELSE 
                                            c.t_makan
                                         END)
                                       +
                                      CASE WHEN c.sts_transport = '1' THEN  Count(1) * c.t_transport
                                                  ELSE c.t_transport
                                                  END +
                                      ( case when (T_JKK_PRS > 100) then 
                                          T_JKK_PRS
                                        else
                                            
                                                (T_JKK_PRS* C.GAJI_POKOK)
                                        
                                        end    
                                      )  +
                                      
                                      ( case when (T_JKM_PRS > 100) then 
                                          T_JKM_PRS
                                        else
                                           
                                          ( T_JKM_PRS* C.GAJI_POKOK)
                                         
                                        end    
                                      )  +
                                      
                                      ( case when (T_JKK_PRS > 100) then 
                                          T_JHT_PRS
                                        else
                                           
                                          ( T_JHT_PRS* C.GAJI_POKOK)
                                    
                                        end    
                                      )  +
                                      
                                      ( case when (T_JKS_PRS > 100) then 
                                          T_JKS_PRS
                                        else
                                         
                                          ( T_JKS_PRS* C.GAJI_POKOK)
                                         
                                        end    
                                      )  +

                                      ( case when (c.T_JP_PRS > 100) then 
                                          c.T_JP_PRS
                                        else
                                            
                                          ( c.T_JP_PRS* C.GAJI_POKOK)
                                        
                                        end    
                                      )  +
                                      (Count(1) * coalesce(d.tunjangan_lain_harian,0)) + (coalesce(e.tunjangan_lain_bulanan,0)))-
                                      (CASE WHEN c.sd_pinjaman > now() THEN  c.p_pinjaman
                                      ELSE 0
                                      END+
                                      
                                      ( case when (P_JKK_PRS > 100) then 
                                          P_JKK_PRS
                                        else
                                          
                                          ( P_JKK_PRS* C.GAJI_POKOK)
                                        
                                        end    
                                      )  +

                                      ( case when (P_JKM_PRS > 100) then 
                                          P_JKM_PRS
                                        else
                                            
                                          ( P_JKM_PRS* C.GAJI_POKOK)
                                      
                                        end    
                                      )  +

                                      ( case when (P_JHT_PRS > 100) then 
                                          P_JHT_PRS
                                        else
                                          
                                          ( P_JHT_PRS* C.GAJI_POKOK)
                                    
                                        end    
                                      )  +

                                      ( case when (P_JP_PRS > 100) then 
                                          P_JP_PRS
                                        else
                                          
                                          ( P_JP_PRS* C.GAJI_POKOK)
                                       
                                        end    
                                      )  +

                                      ( case when (P_JKS_PRS > 100) then 
                                          P_JKS_PRS
                                        else
                                            
                                          ( P_JKS_PRS* C.GAJI_POKOK)
                                        
                                        end    
                                      )  +
                                      
                                      ( case when (P_JKS_KRY > 100) then 
                                          P_JKS_KRY
                                        else
                                            
                                          ( P_JKS_KRY* C.GAJI_POKOK)
                                    
                                        end    
                                      )  + 


                                      ( case when (P_JHT_KRY > 100) then 
                                          P_JHT_KRY
                                        else
                                           
                                          ( P_JHT_KRY* C.GAJI_POKOK)
                                       
                                        end    
                                      ) + 

                                      

                                      ( case when (P_JP_KRY > 100) then 
                                          P_JP_KRY
                                        else
                                             
                                          ( P_JP_KRY* C.GAJI_POKOK)
                                      
                                        end    
                                      )  +
                                      c.P_SP+c.P_KOP+ (Count(1) * coalesce(f.potongan_lain_harian,0)) + (coalesce(g.potongan_lain_bulanan,0))) 
                                      AS TOTAL,                                
                                now(),
                                 sum(case when b.kode_absen <> 'M' then
                                         1
                                      else
                                        0
                                      end) as hk,c.kode_pt as kode_pt_bio
                                FROM (payroll.TRANSAKSI_AKTIFITAS_HEADING a INNER JOIN payroll.TRANSAKSI_AKTIFITAS_DETAIL_BULANAN b 
                                ON (a.TGL_REGISTER = b.TGL_REGISTER) AND (a.NPK_MANDOR = b.NPK_MANDOR) AND (a.KODE_PT = b.KODE_PT))
                                INNER JOIN payroll.MASTER_BIODATA c ON (b.NO_NPK = c.NO_NPK) 
                                LEFT JOIN (select a.kode_pt,a.kode_npk,     
                                    (sum( case when a.perhitungan='1' then
                                          (a.nilai / 100) * b.gaji_pokok
                                          else
                                          a.nilai
                                          end))
                                    as tunjangan_lain_harian             
                                     from payroll.biodata_tunjangan_potongan a 
                                     left join payroll.master_biodata b  on (a.kode_pt=b.kode_pt or b.kode_pt='".$inti."' or b.kode_pt='".$plasma."') and a.kode_npk=b.no_npk where a.tipe='1' and a.status='1' 
                                     group by a.kode_pt,a.kode_npk,a.status)
                                     d on a.kode_pt=d.kode_pt and b.no_npk=d.kode_npk
                                LEFT JOIN (select a.kode_pt,a.kode_npk,
                                    (sum( case when a.perhitungan='1' then
                                          (a.nilai / 100) * b.gaji_pokok
                                          else
                                          a.nilai
                                          end))       
                                      as tunjangan_lain_bulanan
                                     from payroll.biodata_tunjangan_potongan a 
                                     left join payroll.master_biodata b  on (a.kode_pt=b.kode_pt or b.kode_pt='".$inti."' or b.kode_pt='".$plasma."') and a.kode_npk=b.no_npk where a.tipe='1' and a.status='2'
                                     group by a.kode_pt,a.kode_npk)
                                     e on a.kode_pt=e.kode_pt and b.no_npk=e.kode_npk
                                LEFT JOIN (select a.kode_pt,a.kode_npk,     
                                    (sum( case when a.perhitungan='1' then
                                          (a.nilai / 100) * b.gaji_pokok
                                          else
                                          a.nilai
                                          end))
                                    as potongan_lain_harian            
                                     from payroll.biodata_tunjangan_potongan a 
                                     left join payroll.master_biodata b  on (a.kode_pt=b.kode_pt or b.kode_pt='".$inti."' or b.kode_pt='".$plasma."') and a.kode_npk=b.no_npk where a.tipe='2' and a.status='1' 
                                     group by a.kode_pt,a.kode_npk,a.status)
                                     f on a.kode_pt=f.kode_pt and b.no_npk=f.kode_npk
                                LEFT JOIN (select a.kode_pt,a.kode_npk,
                                    (sum( case when a.perhitungan='1' then
                                          (a.nilai / 100) * b.gaji_pokok
                                          else
                                          a.nilai
                                          end))       
                                      as potongan_lain_bulanan
                                     from payroll.biodata_tunjangan_potongan a 
                                     left join payroll.master_biodata b  on (a.kode_pt=b.kode_pt or b.kode_pt='".$inti."' or b.kode_pt='".$plasma."') and a.kode_npk=b.no_npk where a.tipe='2' and a.status='2'
                                     group by a.kode_pt,a.kode_npk)
                                     g on a.kode_pt=g.kode_pt and b.no_npk=g.kode_npk
                                WHERE (((a.TGL_REGISTER) Between  '".$periodeAwal."' AND '".$periodeAkhir."' and ((a.FLAG)='2') AND ((a.STATUS_GAJI)='1')))
                                and a.lokasi='".$lokasi."' and  b.no_npk <> '-'
                                GROUP BY a.KODE_PT, b.NO_NPK, c.T_JABATAN, c.T_MAKAN, c.GAJI_POKOK,c.sd_pinjaman,c.p_pinjaman
                                ,T_JKK_PRS,T_JKM_PRS,T_JHT_PRS,T_JKS_PRS,P_JKK_PRS,P_JKM_PRS,P_JHT_PRS,P_JKS_PRS,P_JKS_KRY,P_JHT_KRY,c.P_SP,
                                c.P_KOP,c.sts_makan,c.sts_jabatan,c.p_makan,c.sts_transport,c.t_transport,d.tunjangan_lain_harian,
                                e.tunjangan_lain_bulanan,f.potongan_lain_harian,g.potongan_lain_bulanan,t_jp_prs,p_jp_prs,p_jp_kry,c.kode_pt
                                HAVING (((a.KODE_PT)='".$site."'));
                             ");
          $tipe="proses";
          $this->pajak_bulanan($lokasi,$site,$periodeAwal,$periodeAkhir,$no_ba,$tgl_ba,$tipe);

          $count_detail = count($detail) -1;
          $total = 0;

          for ($i=0; $i < $count_detail ; $i++) { 
           
             $no_npk     = $detail['no_npk'][$i];
             $uang_cuti  = $this->tool_model->getAmount($detail['uang_cuti'][$i]);
             $uang_pisah = $this->tool_model->getAmount($detail['uang_pisah'][$i]);

             $this->db->query("update payroll.gaji_detail_bulanan set uang_cuti=".$uang_cuti.", uang_pisah =".$uang_pisah." ,  total = total + ".$uang_pisah."+".$uang_cuti." 
                              where no_ba='".$no_ba."' and no_npk='".$no_npk."'");
          }
      }

      $this->db->query("update  payroll.TRANSAKSI_AKTIFITAS_HEADING set status_closing='2',no_ba='".$no_ba."'
                    where tgl_register >= '".$periodeAwal."' and tgl_register <='".$periodeAkhir."' and status_gaji='".$statusaktifitas."' and lokasi='".$lokasi."' and kode_pt='".$site."'");

    //insert authorisasi
    $data['site'] = $site;
    $data['modul'] = 'Proses Gaji';
    $data['no_transaksi']  =$no_ba;
    $no_ba        = str_replace('/','_',$no_ba);
    $periodeAwal  = str_replace('/','-',$periodeAwal);
    $periodeAkhir = str_replace('/','-',$periodeAkhir);
    $status       = str_replace('/','_',$statusaktifitas);

    $data['url_doc'] = 'payroll/cetakProsesGaji/'.$no_ba.'/'.$periodeAwal.'/'.$periodeAkhir.'/'.$status.'/'.$status;
    $data['table'] = 'payroll.gaji_heading';
    $data['field'] = 'no_ba';

    $tingkat=1;
    $this->db->query("delete from approval where no_transaksi='".$data['no_transaksi']."'");
    if(trim($kode_npk1) !=''){
      $data['no_npk']=$kode_npk1;
      $data['tingkat']=$tingkat++;

      $this->tool_model->add_approval($data);
    }
    if(trim($kode_npk2) !=''){

      $data['no_npk']=$kode_npk2;
      $data['tingkat']=$tingkat++;
      $this->tool_model->add_approval($data);
    }
    if(trim($kode_npk3) !=''){
      $data['no_npk']=$kode_npk3;
      $data['tingkat']=$tingkat++;
      $this->tool_model->add_approval($data);
    }
    if(trim($kode_npk4) !=''){
      $data['no_npk']=$kode_npk4;
      $data['tingkat']=$tingkat++;
      $data['send'] = 'true';
      $this->tool_model->add_approval($data);
    }
    if(trim($kode_npk5) !=''){
      $data['no_npk']=$kode_npk5;
      $data['tingkat']=$tingkat++;
      $data['send'] = 'true';
      $this->tool_model->add_approval($data);
    }
    //end insert authorisasi


    $sql = $this->db->query("select no_transaksi  from payroll.TRANSAKSI_AKTIFITAS_HEADING 
                    where tgl_register >= '".$periodeAwal."' and tgl_register <='".$periodeAkhir."' and status_gaji='".$statusaktifitas."' and lokasi='".$lokasi."' and kode_pt='".$site."' ");

    foreach($sql->result() as $row){
      $no_transaksi= $row->no_transaksi;
       $this->db->query("update approval set tgl_posting=now() where no_transaksi='".$no_transaksi."'");
    }
   

      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
        return true;
      }
    }

    public function deleteHeadingGaji($no_ba){
     $this->db->trans_start();
      $this->db->query("delete from payroll.gaji_heading where no_ba='".$no_ba."'");
      $this->db->query("delete from payroll.gaji_detail where no_ba='".$no_ba."'");
      $this->db->query("delete from payroll.gaji_detail_bulanan where no_ba='".$no_ba."'");
      $this->db->query("delete from payroll.gaji_detail_akumulasi where no_ba='".$no_ba."'");
      $this->db->query("delete from payroll.gaji_detail_sebelumnya where no_ba='".$no_ba."'");
      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
        return true;
      }
    }

    public function modelBioMandor($site,$mandor){
      $where = "";

      if ($site != '-') {
        $where .= " and kode_pt = '".$site."'";
      }

      if ($mandor != '-') {
        $where .= " and npk_mandor = '".$mandor."'";
      }

      if($this->session->userdata['session_hak']['is_pay_aktivitas'] == 't' && $this->session->userdata['session_hak']['is_pay_bulanan'] == 't'){
          
        $where .=" and (status_gaji='2' or status_gaji='1' or status_gaji='')";
      
      }else if ($this->session->userdata['session_hak']['is_pay_aktivitas'] == 't' && $this->session->userdata['session_hak']['is_pay_bulanan'] == 'f'){
         $where .=" and(status_gaji='2' or status_gaji='')";
         
      }else if ($this->session->userdata['session_hak']['is_pay_bulanan'] == 't' && $this->session->userdata['session_hak']['is_pay_aktivitas'] == 'f'){
         $where .=" and(status_gaji='1' or status_gaji='')";
         
      }else{
         $where .=" and(status_gaji='2' or status_gaji='')";
        
      }

      $query = $this->db->query("SELECT no_npk, nama FROM payroll.master_biodata WHERE 1 = 1 ".$where);

      $json = array();
      foreach ($query->result() as $row) {
          $json[] = array("no_npk"=>$row->no_npk,
                    "nama"=>$row->nama);
      }

      $dataBiodataPerMandor = array('dataBiodataPerMandor'=>$json);
      print json_encode($dataBiodataPerMandor);
    }

    public function modelActSite($site){
      $where = "";
      if ($site != '-') {
        $where .= " where kode_pt = '".$site."'";
      }

      $query = $this->db->query("SELECT kode_activity, nama_pekerjaan FROM payroll.transaksi_aktifitas_detail ".$where." GROUP BY kode_activity,nama_pekerjaan");

      $json = array();
      foreach ($query->result() as $row) {
          $json[] = array("kode_activity"=>$row->kode_activity,
                    "nama_pekerjaan"=>$row->nama_pekerjaan);
      }

      $dataActSite = array('dataActSite'=>$json);
      print json_encode($dataActSite);
    }

    public function modelBlockAct($site,$act,$name){
      $where = "";
      if ($site != '-') {
        $where .= " and kode_pt = '".$site."'";
      }

      if ($act != '-') {
        $where .= " and kode_activity = '".$act."'";
      }

      if ($name != '-') {
        $where .= " and nama_pekerjaan = ".$this->db->escape($name);
      }

      $query = $this->db->query("SELECT kode_blok FROM payroll.transaksi_aktifitas_detail where 1=1 ".$where." GROUP BY kode_blok");
      //var_dump("SELECT kode_blok FROM payroll.transaksi_aktifitas_detail where 1=1 ".$where." GROUP BY kode_blok");

      $json = array();
      foreach ($query->result() as $row) {
          $json[] = array("kode_blok"=>$row->kode_blok);
      }

      $dataBlockAct = array('dataBlockAct'=>$json);
      print json_encode($dataBlockAct);
    }

    public function modelPekerjaanAct($site,$act){
      $where = "";
      if ($site != '-') {
        $where .= " and kode_pt = '".$site."'";
      }

      if ($act != '-') {
        $where .= " and kode_activity = '".$act."'";
      }

      $query = $this->db->query("SELECT kode_activity,nama_pekerjaan 
              FROM payroll.transaksi_aktifitas_detail GROUP BY nama_pekerjaan, kode_activity, kode_pt HAVING (1=1 ".$where.")");

      $json = array();
      foreach ($query->result() as $row) {
          $json[] = array("kode_activity"=>$row->kode_activity,
                          "nama_pekerjaan"=>$row->nama_pekerjaan);
      }

      $dataPekerjaanAct = array('dataPekerjaanAct'=>$json);
      print json_encode($dataPekerjaanAct);
    }


    //public function get data on change
    public function modelChangeMandor($mandor){
      $where = "where a.npk_mandor = '".$mandor."'";
      $query = $this->db->query("select a.npk_mandor as no_npk,a.kode_dept,a.status_gaji,b.nama from payroll.setup_mandor_heading a inner join payroll.master_biodata b on (a.kode_pt = b.kode_pt) and (a.npk_mandor = b.no_npk) ".$where." order by b.nama");

      $json = array();
      foreach ($query->result() as $row) {
          $json[] = array("nama"=>$row->nama);
      }

      $changeMandor = array('changeMandor'=>$json);
      print json_encode($changeMandor);
    }

    public function modelChangeBioMandor($tipe,$param){
      if ($tipe == '1') {
        $where = "where no_npk = '".$param."'";
      }else{
        $where = "where nama = '".$param."'";
      }

      $query = $this->db->query("select no_npk, nama from payroll.master_biodata ".$where);

      $json = array();
      foreach ($query->result() as $row) {
          $json[] = array("nama"=>$row->nama,
                          "no_npk"=>$row->no_npk);
      }

      $changeBioMandor = array('changeBioMandor'=>$json);
      print json_encode($changeBioMandor);
    }

    public function gajiheading_bynoba($noba){
        $query = $this->db->query("select a.*,to_char(a.tgl_ba,'dd/mm/YYYY') as tgl_ba,
                                   to_char(a.periode_awal,'dd/mm/YYYY') as periode_awal,
                                   to_char(a.periode_akhir,'dd/mm/YYYY') as periode_akhir,b.nama_pt,f.nama as nama_npk1,g.nama as nama_npk2,h.nama as nama_npk3,i.nama as nama_npk4,j.nama as nama_npk5 from payroll.gaji_heading a 
                                   inner join accounting.tperusahaan b on a.kode_pt=b.kode_pt  
                                   left join payroll.master_biodata f on a.kode_npk1=f.no_npk  
                                   left join payroll.master_biodata g on a.kode_npk2=g.no_npk  
                                    left join payroll.master_biodata h on a.kode_npk3=h.no_npk 
                                    left join payroll.master_biodata i on a.kode_npk4=i.no_npk 
                                    left join payroll.master_biodata j on a.kode_npk5=j.no_npk 
                                    where a.no_ba='".$noba."'");
        return $query->result();
    }

    public function gajiheading_bykodept($kode_pt){
        $query = $this->db->query("select 
                                   to_char(a.periode_awal,'dd/mm/YYYY') as periode_awal,
                                   to_char(a.periode_akhir,'dd/mm/YYYY') as periode_akhir,b.nama_pt from payroll.gaji_heading a 
                                   inner join accounting.tperusahaan b on a.kode_pt=b.kode_pt  where a.status_closing='1' and a.kode_pt='".$kode_pt."' 
                                   group by periode_akhir,periode_awal,nama_pt");
        return $query->result();
    }

    public function gajidetail_bynoba($noba){
        $query = $this->db->query("select a.*,b.nama_activity as nama_aktifitas,c.status as status_perkiraan,to_char(a.periode_panen,'DD/MM/YYYY') as periode_panen 
                                   from payroll.gaji_detail a
                                   left join accounting.setup_kode_activity b on 
                                   a.kode_activity = b.kode_activity and
                                   a.kode_pt = b.kode_pt 
                                   left join accounting.setup_kode_perkiraan c on a.kode_pt=c.kode_pt
                                   and a.kode_perkiraan=c.kode_perkiraan
                                   where a.no_ba='".$noba."'");
        return $query->result();
    }

    public function gajidetailbulanan_bynoba($noba){
        $query = $this->db->query("select a.*,b.nama as nama_karyawan from payroll.gaji_detail_bulanan a
                                  inner join payroll.master_biodata b on a.no_npk=b.no_npk
                                  where a.no_ba='".$noba."' order by b.nama");
        return $query->result();
    }

    public function qCheckAktivitasDetail($site_id,$mandor_id,$date){
      $query = $this->db->query("SELECT count(a.NPK_MANDOR) as count FROM payroll.transaksi_aktifitas_detail a
                                WHERE (((a.KODE_PT)='".$site_id."') AND ((a.NPK_MANDOR)='".$mandor_id."') AND ((a.TGL_REGISTER)='".$date."'))");

      $json = array();
      foreach ($query->result() as $row) {
          $json[] = array("count"=>$row->count
                  );
      }

      $data = array('data'=>$json);
      print json_encode($data);
    }

    public function qCheckAktivitasDetailBulanan($site_id,$mandor_id,$date){
      $query = $this->db->query("SELECT count(NPK_MANDOR) as count 
                                FROM payroll.transaksi_aktifitas_detail_bulanan
                                WHERE (((KODE_PT)='".$site_id."') AND ((NPK_MANDOR)='".$mandor_id."') AND ((TGL_REGISTER)='".$date."'))");

      $json = array();
      foreach ($query->result() as $row) {
          $json[] = array("count"=>$row->count);
      }

      $data = array('data'=>$json);
      print json_encode($data);
    }

    public function qCheckTglAkhirTransAktivitas($site_id){
      $query = $this->db->query("SELECT Max(date(AKHIR_POSTING)) AS akhir_posting FROM payroll.master_clossing_aktifitas
                                WHERE (((KODE_PT)='".$site_id."') AND ((STATUS_POSTING)='2'))");

      $json = array();
      foreach ($query->result() as $row) {
        $date = "";
        if ($row->akhir_posting != "" ) {
          $dt = new DateTime($row->akhir_posting);
          $date = $dt->format('d-m-Y');
        }
          
        $json[] = array("akhir_posting"=>$date);
      }

      $data = array('data'=>$json);
      print json_encode($data);
    }

    public function getFlagAndClosing($site_id,$mandor,$date){
      $query = $this->db->query("SELECT flag, status_closing from payroll.transaksi_aktifitas_heading 
                                WHERE kode_pt = '".$site_id."' and npk_mandor = '".$mandor."' 
                                   and date(tgl_register)  = '".$date."'");

      $json = array();
      foreach ($query->result() as $row) {
          $json[] = array("flag"=>$row->flag,
                          "status_closing"=>$row->status_closing);
      }

      $data = array('data'=>$json);
      print json_encode($data);
    }

    public function modelPostDeleteTransaksi($data){
      //insert detail & header
      $this->db->trans_start();
      $query2 = $this->db->query("DELETE FROM payroll.transaksi_aktifitas_heading 
                                  WHERE kode_pt = '".$data[0]['site']."' and npk_mandor = '".$data[0]['mandor']."' 
                                  and date(tgl_register)  = '".$data[0]['date']."'");

      if ($data[0]['status'] == 1) {
        $query3 = $this->db->query("DELETE FROM payroll.transaksi_aktifitas_detail_bulanan 
                                  WHERE kode_pt = '".$data[0]['site']."' and npk_mandor = '".$data[0]['mandor']."' 
                                  and date(tgl_register)  = '".$data[0]['date']."'");
      }else{
        $query3 = $this->db->query("DELETE FROM payroll.transaksi_aktifitas_detail 
                                  WHERE kode_pt = '".$data[0]['site']."' and npk_mandor = '".$data[0]['mandor']."' 
                                  and date(tgl_register)  = '".$data[0]['date']."'");
      }
      
      $this->db->trans_complete();
      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
        return true;
      } 
    }

    //pragma mark setup aktivitas

    public function model_insert_detail_aktivitas_bulk($data){
      //insert detail & header
      $this->db->trans_start();

      foreach ($data as $key) {
        $query2 = $this->db->query("DELETE FROM payroll.master_kelompok_pekerjaan 
                                  WHERE kode_pt = '".$data[0]['site']."' and kode_dept = '".$data[0]['dept']."' and kode_activity = '".$key['act']."'");
        $dept_name = "";
        if ($key['dept'] == '1') {
          $dept_name = "Tanaman";
        }else if ($key['dept'] == '2') {
          $dept_name = "Teknik";
        }else if ($key['dept'] == '3') {
          $dept_name = "Umum";
        }else if ($key['dept'] == '4') {
          $dept_name = "Pabrik";
        }else if ($key['dept'] == '5') {
          $dept_name = "CSR";
        }

        $query3 = $this->db->query("INSERT INTO payroll.master_kelompok_pekerjaan 
                                    VALUES (
                                    '".$key['site']."',
                                    '".$key['act']."',
                                    '".$key['ket']."',
                                    '".$key['dept']."',
                                    '".$dept_name."',
                                    '1',
                                    '".$key['nilai']."',
                                    'now()')");
      }
      $this->db->trans_complete();
      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
        return true;
      } 
    }

  public function model_proses_aktivitas($param){
    $this->db->trans_start();

    $query1 = $this->db->query("DELETE FROM payroll.master_kelompok_pekerjaan 
                                WHERE kode_pt = ? 
                                AND kode_dept = ?",
                                array($param['kode_pt'],
                                $param['dept']));

    for($i = 0; $i<count($param['kode']) ; $i++){

      $nilai = $this->tool_model->getAmount($param['nilai'][$i]);
      $query2 = $this->db->query("INSERT INTO payroll.master_kelompok_pekerjaan 
                                  VALUES (?,?,?,?,?,?,?,?)",
                                  array($param['kode_pt'],
                                  $param['kode'][$i],
                                  $param['ket'][$i],
                                  $param['dept'],
                                  $param['dept_name'],
                                  '2',
                                  $nilai,
                                  'now()'));

      $container = $param['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : setup aktivitas per hk | '.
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

  public function model_insert_aktivitas($param,$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode']) ; $i++){
      if ($param['kode'][$i] != $param['last_data'][$i]) {
        $todelete = $param['last_data'][$i];
      }else{
        $todelete = $param['kode'][$i];
      }

      $query1 = $this->db->query("DELETE FROM payroll.master_kelompok_pekerjaan 
                                WHERE kode_pt = ? 
                                AND kode_dept = ?
                                AND kode_activity = ?",
                                array($param['kode_pt'],
                                $param['dept'],
                                $todelete));


      $nilai = $this->tool_model->getAmount($param['nilai'][$i]);
      $query2 = $this->db->query("INSERT INTO payroll.master_kelompok_pekerjaan 
                                  VALUES (?,?,?,?,?,?,?,?)",
                                  array($param['kode_pt'],
                                  $param['kode'][$i],
                                  $param['ket'][$i],
                                  $param['dept'],
                                  $param['dept_name'],
                                  '2',
                                  $nilai,
                                  'now()'));

      $container = $param['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : setup aktivitas per hk | '.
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

  public function model_update_aktivitas($param,$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode']) ; $i++){
      $query1 = $this->db->query("UPDATE payroll.master_kelompok_pekerjaan 
                                  SET flag = '1'
                                  WHERE kode_pt = ?
                                  AND kode_dept = ?
                                  AND kode_activity = ?",
                                  array($param['kode_pt'],
                                  $param['dept'],
                                  $param['kode'][$i]));

      $container = $param['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'batal-simpan : setup aktivitas per hk | '.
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

  public function model_delete_aktivitas($param,$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode']) ; $i++){
      $query1 = $this->db->query("DELETE FROM payroll.master_kelompok_pekerjaan
                              WHERE kode_pt = ?
                              AND kode_activity = ?
                              AND kode_dept = ?",
                              array($param['kode_pt'],
                              $param['kode'][$i],
                              $param['dept']));

      $container = $param['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'delete : setup aktivitas per hk | '.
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

    public function tutupBukuPost($kode_pt,$periodeAwal,$periodeAkhir,$no_ba,$lokasi,$status_gaji,&$status){
      $this->db->trans_start();
      $bulan = substr($periodeAkhir, 3,2);
      $tahun = substr($periodeAkhir, 6,4);
      if($bulan =='12'){
        $bulan_berikutnya = 1;
        $tahun_berikutnya = $tahun + 1;
      }else{
        $bulan_berikutnya = $bulan + 1;
        $tahun_berikutnya = $tahun ;
      }

      $sql = $this->db->query("select kode_pt from payroll.gaji_heading where no_ba='".$no_ba."' and is_approved='t' ");
      
      if($sql->num_rows() <= 0){
        $status = "not_approved";
        return false;
      }
      $this->db->query("UPDATE payroll.transaksi_aktifitas_heading 
                        SET STATUS_CLOSING = '2'
                        ,insert_date=now()
                        WHERE (((KODE_PT)='".$kode_pt."') AND ((TGL_REGISTER) 
                        Between '".$periodeAwal."' And '".$periodeAkhir."'))
                        and lokasi='".$lokasi."' and status_gaji='".$status_gaji."' 
                        ");
      $this->db->query("UPDATE payroll.gaji_heading SET STATUS_CLOSING = '2'
                        ,insert_date=now()
                        WHERE KODE_PT='".$kode_pt."' 
                        
                        AND periode_awal='".$periodeAwal."' AND periode_akhir = '".$periodeAkhir."'
                         and lokasi='".$lokasi."' and status_gaji='".$status_gaji."' 
                       ");
      $this->db->query("update payroll.setup_periode_prosesgaji set bulan = ".$bulan_berikutnya." , tahun=".$tahun_berikutnya."
                        where lokasi='".$lokasi."' and kode_pt='".$kode_pt."' and status_gaji='".$status_gaji."'");
      
      $this->db->query("UPDATE payroll.pajak_detail SET STATUS_CLOSING = '2'
                        ,insert_date=now()
                        WHERE KODE_PT='".$kode_pt."' 
                        
                        AND bulan_hitung='".$bulan."' AND tahun_hitung = ".$tahun."
                         and lokasi='".$lokasi."' and status_gaji='".$status_gaji."' 
                       ");
      $this->db->query("UPDATE payroll.perhitungan_pajak SET STATUS_CLOSING = '2'
                        ,insert_date=now()
                        WHERE KODE_PT='".$kode_pt."' 
                        
                        AND bulan=".$bulan." AND tahun = ".$tahun."
                         and lokasi='".$lokasi."' and status_gaji='".$status_gaji."' 
                       ");


      $this->db->trans_complete();
      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
        return true;
      } 

    }

    public function cekMasterClosing($kode_pt,$periodeAwal,$periodeAkhir){
      $query = $this->db->query("select * from payroll.master_clossing_aktifitas WHERE
                        kode_pt='".$kode_pt."' and awal_posting='".$periodeAwal."'
                        and akhir_posting='".$periodeAkhir."'");
      return $query->num_rows();
    }

    public function gajiheading_bynobastatus($noba){
        $query = $this->db->query("select a.*,to_char(a.tgl_ba,'dd/mm/YYYY') as tgl_ba,
                                   to_char(a.periode_awal,'dd/mm/YYYY') as periode_awal,
                                   to_char(a.periode_akhir,'dd/mm/YYYY') as periode_akhir,b.nama_pt from payroll.gaji_heading a 
                                   inner join accounting.tperusahaan b on a.kode_pt=b.kode_pt  where a.no_ba='".$noba."' and status_closing='2'");
        return $query->result();
    }

    public function cekMandorExist($npk){
      $query = $this->db->query("select * from payroll.setup_mandor_heading where npk_mandor ='".$npk."'");
      return $query->num_rows();
    }

    public function cekAnggotaExist($npk,$mandor){
      $query = $this->db->query("select * from payroll.setup_mandor_detail where no_npk ='".$npk."' and npk_mandor='".$mandor."'");
      return $query->num_rows();
    }
     
    public function mandorbarisDelete($npk){
      $this->db->trans_start();
      $query = $this->db->query("delete from payroll.setup_mandor_detail where no_npk='".$npk."'");
      $query = $this->db->query("update payroll.master_biodata set npk_mandor='' where no_npk='".$npk."'");
     // $this->db->query("update payroll.master_biodata set tgl_keluar = now() where no_npk='".$npk."'");
      $this->db->trans_complete();
      if ($this->db->trans_status() === FALSE) {

        return false;
      }else{
         $this->master->log('delete detail Kemandoran');
        return true;
      }
    }

    public function cekGajiHead($kode_pt,$periodeAwal,$periodeAkhir,$lokasi,$status_gaji){
        $query = $this->db->query("select * from payroll.gaji_heading where
                                  kode_pt='".$kode_pt."' and periode_awal='".$periodeAwal."'
                                  and periode_akhir='".$periodeAkhir."'
                                  and lokasi='".$lokasi."' and status_gaji='".$status_gaji."' ");
        return $query->result();
    }

    public function get_list_kemandoran_detail($data){
    $where ='';

    if($data['npk_mandor'] !=''){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }

      $where .="npk_mandor='".$data['npk_mandor']."'";
    }

    $query = $this->db->query("select * from payroll.setup_mandor_detail ".$where);
    return $query->result();
  }

  public function update_kemandoran_flag($npk_mandor){
    $this->db->trans_start();
    $this->db->query("update payroll.setup_mandor_heading set flag='1' where npk_mandor='".$npk_mandor."' ");
    $this->db->query("update payroll.setup_mandor_detail set flag='1' where npk_mandor='".$npk_mandor."' ");
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('batal Simpan Kemandoran');
      return true;
    }
  }

  public function update_prosesgaji_flag($no_bahk,$periodeAwal,$periodeAkhir,$statusaktifitas,$lokasi){
    $this->db->trans_start();

    $this->db->query("update payroll.gaji_heading set flag='1' where no_ba='".$no_bahk."' ");

    $this->db->query("delete from payroll.perhitungan_pajak where no_ba='".$no_bahk."' ");
    $this->db->query("delete from payroll.pajak_detail where no_ba='".$no_bahk."' ");
    // $sql = $this->db->query("select no_transaksi  from payroll.TRANSAKSI_AKTIFITAS_HEADING 
    //                 where tgl_register >= '".$periodeAwal."' and tgl_register <='".$periodeAkhir."' and status_gaji='".$statusaktifitas."' and lokasi='".$lokasi."'");

    // foreach($sql->result() as $row){
    //   $no_transaksi= $row->no_transaksi;
       // $this->db->query("update payroll.transaksi_aktifitas_heading set status_closing=1 where 
       //                   tgl_register >= '".$periodeAwal."' and tgl_register <='".$periodeAkhir."' and status_gaji='".$statusaktifitas."' and lokasi='".$lokasi."'");
    //}
    //delete approval
    $this->tool_model->delete_approval($no_bahk);
    //end delete approval
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('batal Simpan Proses Gaji');
      return true;
    }
  }

  public function deleteDetailGaji($no_ba,$periodeAwal,$periodeAkhir,$statusaktifitas){
    $this->db->trans_start();
    $this->db->query("delete from payroll.gaji_detail where no_ba='".$no_ba."' ");
    $this->db->query("delete from payroll.gaji_detail_akumulasi where no_ba='".$no_ba."' ");
    $this->db->query("delete from payroll.gaji_detail_bulanan where no_ba='".$no_ba."' ");
    $this->db->query("delete from payroll.gaji_detail_sebelumnya where no_ba='".$no_ba."' ");
    $this->db->query("update  payroll.TRANSAKSI_AKTIFITAS_HEADING set status_closing='1', no_ba=''
                    where no_ba='".$no_ba."'");
    $sql = $this->db->query("select no_transaksi from payroll.transaksi_aktifitas_heading where  tgl_register between '".$periodeAwal."' and '".$periodeAkhir."'");
    foreach ($sql->result() as $row) {
      $this->db->query("update  approval set tgl_posting=null
                    where no_transaksi='".$row->no_transaksi."'");
    }
    $this->db->query("delete from payroll.perhitungan_pajak where no_ba='".$no_ba."' ");
    $this->db->query("delete from payroll.pajak_detail where no_ba='".$no_ba."' ");
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('Hapus Detail Proses Gaji '.$no_ba);
      return true;
    }
  }

  public function model_list_ba($site_id, $approved = '', $posting = ''){
    $where ='';
    if (isset($approved) && $approved!= ""){

      $where .=" and is_approved='t'";
    }
    if (isset($posting) && $posting!= ""){

      $where .=" and tgl_posting is null";
    }
    $query = $this->db->query("SELECT no_ba,
                              to_char(periode_awal,'DD/MM/YYYY')as periode_awal,
                              to_char(periode_akhir,'DD/MM/YYYY') as periode_akhir,total,status_gaji
                              FROM payroll.gaji_heading
                              WHERE kode_pt = '".$site_id."' ".$where." order by date(periode_awal) desc");

    $json = array();
    foreach ($query->result() as $row) {
        $json[] = array("no_ba"=>$row->no_ba,
                        "periode_awal"=>$row->periode_awal,
                        "periode_akhir"=>$row->periode_akhir,
                        "total"=>$row->total,
                        "status_gaji"=>$row->status_gaji);
    }

    $data = array('data'=>$json);
    print json_encode($data);
  }

  public function get_list_bio($data){
    $where="";

    if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="kode_pt='".$data['kode_pt']."'";
    }
    $query = $this->db->query("select no_npk,nama from payroll.master_biodata ".$where);
    return $query->result();
  }


  public function model_update_flag($site_data){
    //insert detail & header
    $this->db->trans_start();
    foreach ($site_data as $value) {
        $param['site'] = $value->kode_pt;
        $param['multiplier'] = $value->multiplier;
        if ($param['site'] != '' && $param['multiplier'] != '') {
          $query1 = $this->db->query("UPDATE payroll.transaksi_aktifitas_heading 
                                  SET flag = '3'
                                  WHERE kode_pt = '".$param['site']."' 
                                  AND DATE_PART('day', now() - tgl_register) >= '".$param['multiplier']."'");
        }
    }
    
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  //pragma mark utility buka trans
  public function model_trans_open($data) {
    $where = '';
    if ($data['mandor_id']!= '-') {
      $where .= "AND a.npk_mandor = '".$data['mandor_id']."'";
    }

    if ($data['tgl_register']!= '-') {
      $data['tgl_register'] = str_replace('_','/',$data['tgl_register']);
      $where .= "AND date(a.tgl_register) = '".$data['tgl_register']."'";
    }

    if ($data['id_posting']!= '-') {
      $where .= "AND a.id_posting = '".$data['id_posting']."'";
    }

    $query = $this->db->query("SELECT a.kode_pt,a.npk_mandor,to_char(a.tgl_register,'DD-MM-YYYY') as tgl_register,b.nama_pt,c.nama,a.id_posting
                            FROM payroll.transaksi_aktifitas_heading a
                            INNER JOIN accounting.tperusahaan b on a.kode_pt=b.kode_pt
                            INNER JOIN payroll.master_biodata c on a.npk_mandor = c.no_npk 
                            WHERE a.kode_pt = '".$data['site_id']."' AND a.flag = '3'
                            ".$where."");

    return $query->result();
  }

  public function model_edit_trans_open($data){
      //insert detail & header
      $this->db->trans_start();
       $query2 = $this->db->query("UPDATE payroll.transaksi_aktifitas_heading
                                  SET flag = '2' 
                                  WHERE kode_pt = '".$data[0]['kode_pt']."'
                                  AND npk_mandor = '".$data[0]['npk_mandor']."'
                                  AND to_char(tgl_register,'DD-MM-YYYY') = '".$data[0]['tgl_register']."'");
      $this->db->trans_complete();
      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
        $container = '';
        $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
        'edit_flag : trans_aktivitas_harian set 2  | '.
        'data : '.$container;
        $this->master->log($string);
        return true;
      } 
  }
  public function cekFlagTransaksi($kode_pt,$periodeAwal,$periodeAkhir,$lokasi,$status_gaji){
        $query = $this->db->query("select a.kode_pt,to_char(a.tgl_register,'DD/MM/YYYY') as tgl_register,b.nama as mandor,c.nama as pembuat,a.no_transaksi from payroll.transaksi_aktifitas_heading a 
                                  left join payroll.master_biodata b on a.npk_mandor=b.no_npk and a.kode_pt=b.kode_pt
                                  left join payroll.master_biodata c on a.id_posting=c.no_npk and a.kode_pt=c.kode_pt
                                  where
                                  a.kode_pt='".$kode_pt."' and a.tgl_register >='".$periodeAwal."'
                                  and a.tgl_register <='".$periodeAkhir."' and a.flag='1'
                                  and a.lokasi='".$lokasi."' and a.status_gaji='".$status_gaji."'  ");
        return $query->result();
    }

  public function model_biodata_list($param){
    $query = $this->db->query("SELECT no_ktp,
                              nama
                              FROM payroll.master_biodata
                              WHERE kode_pt = '".$param['k_pt']."'");
    return $query->result() ;
  }
  public function list_perjadin($data,$limit ='', $offset ='',$filter = 'and') {

        $where = "";
        $limitOffset = "";

        if(isset($data['search']) && $data['search'] != ''){
            $where .= " and  (upper(a.kode_pt) like '%".$data['search'] ."%'";
            $where .= " or upper(b.nama_pt) like '%".$data['search'] ."%'"; 
            $where .= " or upper(c.nama) like '%".$data['search'] ."%' "; 
            $where .= " or upper(a.no_dl) like '%".$data['search'] ."%' )"; 
        }
        if (isset($data['kode_pt']) && $data['kode_pt'] != ""){
             $where .= " and upper(a.kode_pt) = '".$data['kode_pt'] ."' "; 
        }

        if (isset($data['nama_pt']) &&  $data['nama_pt'] != ""){
            $where .= " and upper(b.nama_pt) = '".$data['nama_pt'] ."' ";
       }
        if (isset($data['no_dl']) &&  $data['no_dl'] != ""){
          $where .= " and upper(a.no_dl) = '".$data['no_dl'] ."' ";          
        }

        if (isset($data['nama_karyawan']) &&  $data['nama_karyawan'] != ""){
          $where .= " and upper(c.nama) = '".$data['nama_karyawan'] ."' ";
        }


        // if (isset($data['tgl_posting_pengajuan']) &&  $data['tgl_posting_pengajuan'] != ""){
        //     $where .= " and date(a.tgl_posting_pengajuan) is null ";        
            
        // }

        if (isset($data['tgl_posting_deklarasi']) &&  $data['tgl_posting_deklarasi'] != ""){
            $where .= " and date(a.tgl_posting_deklarasi) is null ";        
            
        }

        if (isset($data['open']) &&  $data['open'] != ""){
            $where .= " and date(a.tgl_posting) is null";        
            
        }

        if (isset($data['approved']) &&  $data['approved'] != ""){
            $where .= " and is_approved ='t'";        
            
        }
        if ($filter == 'or' ){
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


        $query = $this->db->query("select a.*,to_char(a.tgl_transaksi,'DD/MM/YYYY') as tgl_transaksi,
                to_char(a.tgl_awal,'DD/MM/YYYY') as tgl_awal,
                to_char(a.tgl_akhir,'DD/MM/YYYY') as tgl_akhir,
                b.nama_pt,c.nama as nama_karyawan,d.nama as nama_atasan,e.nama as nama_1
                from payroll.perjalanan_dinas_heading a
                left join accounting.tperusahaan b on a.kode_pt=b.kode_pt and a.kode_pt=b.kode_pt
                left join payroll.master_biodata c on a.no_npk=c.no_npk  
                left join payroll.master_biodata d on a.npk_atasan=d.no_npk  
                left join payroll.master_biodata e on a.kode_npk1=e.no_npk 
                where 1=1
                ".$where."  ORDER BY a.insert_date desc ".$limitOffset);

        if ($query->num_rows() > 0) {
          return $query->result() ;
        }
        else{ 
          return false;
        }
    } 

    public function model_last_perjadin($data){
      $this->db->trans_start();
      $query = $this->db->query("SELECT substring(no_dl from 4 for 3) AS no_akhir
                                    FROM payroll.perjalanan_dinas_heading
                                    WHERE kode_pt='".$data['kode_pt']."' 
                                    and id_posting='".$this->session->userdata['logged_in']['npk']."'
                                     order by no_akhir desc limit 1
                                    ");
      $this->db->trans_complete();
      return $query->result();
    }

     public function kode_perjadin($data){     
      $query = $this->db->query("select * from payroll.master_kelompok_item_dl
                                ");
      return $query->result();
    }

    public function keterangan_perjadin($data){     
      $query = $this->db->query("select item from payroll.perjalanan_dinas_detail where kode_kelompok='".$data['kode']."' group by  item");
      return $query->result();
    }

    public function satuan_perjadin(){     
      $query = $this->db->query("select satuan from payroll.perjalanan_dinas_detail  group by  satuan");
      return $query->result();
    }

    public function insert_perjadin($data,$dataDetail){

      $this->db->trans_start();

      $sync= $data['sync'];
      if ($sync >= 0){
        $awal=$sync;
        $akhir=$sync;
      }else{
        $awal=0;
        $akhir=count($dataDetail['kodedl']) - 1;
      }
      $this->db->query("delete from payroll.perjalanan_dinas_heading where no_dl='".$data['no_dl']."'" );
      $this->db->query("insert into payroll.perjalanan_dinas_heading 
                        (kode_pt,no_npk,no_dl,tgl_transaksi,tgl_awal,tgl_akhir,
                        npk_atasan,total_plan,total_real,total_sisa,ket_tujuan,
                        ket_hasil,id_posting,tgl_posting,flag,insert_date,kode_npk1) values
                        ('".$data['kode_pt']."','".$data['npk_karyawan']."','".$data['no_dl']."',
                          '".$data['tanggal']."','".$data['tgl_mulai']."','".$data['tgl_akhir']."',
                          '".$data['npk_atasan']."',".$data['total_plan'].",".$data['total_real'].",
                          ".$data['total_sisa'].",'".$data['tujuan']."','".$data['hasil']."',
                          '".$this->session->userdata['logged_in']['npk']."',
                          null,'2',now(),'".$data['kode_npk1']."')");
      for ($i = $awal ; $i <= $akhir ; $i++  ){

        $harga_plan = str_replace('.','',$dataDetail['harga_plan'][$i]);
        $harga_real = str_replace('.','',$dataDetail['harga_real'][$i]);
        $total_plan = str_replace('.','',$dataDetail['total_plan'][$i]);
        $total_real = str_replace('.','',$dataDetail['total_real'][$i]);
        if ($harga_plan != ''){     
          $this->db->query("delete from payroll.perjalanan_dinas_detail where no_dl='".$data['no_dl']."' 
                            and kode_kelompok='".$dataDetail['hid_kodedl'][$i]."' and item='".$dataDetail['hid_item_perjadin'][$i]."'" );
          $this->db->query("insert into payroll.perjalanan_dinas_detail
                          (kode_pt,no_dl,kode_kelompok,item,qty_plan,qty_real,satuan,harga_plan,harga_real,jumlah_plan,jumlah_real,
                          insert_date,flag,mflag_hr)
                          values
                          ('".$dataDetail['kode_pt'][$i]."','".$data['no_dl']."',
                            '".$dataDetail['kodedl'][$i]."',
                            '".$dataDetail['item_perjadin'][$i]."',
                            ".$this->tool_model->getAmount($dataDetail['qty_plan'][$i]).",
                            ".$this->tool_model->getAmount($dataDetail['qty_real'][$i]).",
                            '".$this->tool_model->save($dataDetail['satuan'][$i])."',
                            ".$harga_plan.",
                            ".$harga_real.",
                            ".$total_plan.",
                            ".$total_real.",
                            now(),
                            '2','".$dataDetail['hc'][$i]."')");
        }
      }
      
          //insert authorisasi
    $data['site'] = $data['kode_pt'];
    $data['modul'] = 'Pengajuan Perjalanan Dinas';
    $data['no_transaksi']  =$data['no_dl'];
    $data['url_doc'] = 'payroll/cetak_perjadin/'.str_replace('/','_',$data['no_dl']).'/1';
    $data['table'] = 'payroll.perjalanan_dinas_heading';
    $data['field'] = 'no_dl';

    $tingkat=1;
    $this->db->query("delete from approval where no_transaksi='".$data['no_dl']."'");
    if(trim($data['kode_npk1']) !=''){
      $data['no_npk']=$data['kode_npk1'];
      $data['tingkat']=$tingkat++;
      $this->tool_model->add_approval($data);
     } 
     if(trim($data['npk_atasan']) !=''){
      $data['no_npk']=$data['npk_atasan'];
      $data['tingkat']=$tingkat++;
      $this->tool_model->add_approval($data);
     } 
     if(trim($data['npk_karyawan']) !=''){
      $data['no_npk']=$data['npk_karyawan'];
      $data['tingkat']=$tingkat++;
      $this->tool_model->add_approval($data);
   $data['send'] = 'true';
     } 
    //end insert authorisasi

      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
         $this->master->log('Tambah Perjadin');
        return true;
      }
   }

   public function update_perjadin_flag($no_dl){
    $this->db->trans_start();
    $this->db->query("update payroll.perjalanan_dinas_heading set flag='1' where no_dl='".$no_dl."' ");
    $this->db->query("update payroll.perjalanan_dinas_detail set flag='1' where no_dl='".$no_dl."' ");
    //delete approval
    $this->tool_model->delete_approval($no_dl);
    //end delete approval
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('batal Simpan Perjadin');
      return true;
    }
  }
  public function get_perjadin_detail($data){
    $no_dl = str_replace('_','/',$data['no_dl']);
    $query = $this->db->query("SELECT a.*,a.flag as flagdetail
                              FROM payroll.perjalanan_dinas_detail  a                              
                              WHERE a.no_dl = '".$no_dl."'");

    return $query->result();
  }

  public function delete_detail_perjadin($data){
    $this->db->trans_start();
    $where="";
    // if(isset($data['no_dl']) && $data['no_dl'] !=''){
    //   if (strlen($where) == 0){
    //     $where .=' where ';
    //   }else{
    //     $where .=' and ';
    //   }
    //   $where .="no_dl='".$data['no_dl']."'";
    // }
    if(isset($data['kode_kelompok']) && $data['kode_kelompok'] !=''){
      // if (strlen($where) == 0){
      //   $where .=' where ';
      // }else{
      //   $where .=' and ';
      // }
      $where .=" and kode_kelompok='".$data['kode_kelompok']."'";
    }
    if(isset($data['item']) && $data['item'] !=''){
      // if (strlen($where) == 0){
      //   $where .=' where ';
      // }else{
      //   $where .=' and ';
      // }
      $where .=" and trim(item)='".trim($this->tool_model->save($data['item']))."'";
    }
    $total_sisa = $data['total_plan']  - $data['total_real'];
    $this->db->query("update payroll.perjalanan_dinas_heading set total_plan=total_plan - ".$data['total_plan']." ,
                      total_real=total_real-".$data['total_real'].", total_sisa=total_sisa - ".$total_sisa." where no_dl='".$data['no_dl']."'");
    $this->db->query("delete from payroll.perjalanan_dinas_detail where no_dl='".$data['no_dl']."' ".$where);
  
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {

      return false;
    }else{
      return true;
       $this->master->log('delete detail perjadin');
      
    }
  }

  public function perjadinDelete($data){
      $this->db->trans_start();
      $this->db->query("delete from payroll.perjalanan_dinas_heading where no_dl='".$data['no_dl']."'");
      $this->db->query("delete from payroll.perjalanan_dinas_detail where no_dl='".$data['no_dl']."'");
      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
         $this->master->log('Delete Perjadin');
        return true;
      }
  }

  /*pragma mark trans mutasi karyawan*/
  public function record_count_mutasi_karyawan($filter) {
    $where = "";
    if ($filter['search'] != ""){
      $where .= " AND upper(a.kode_pt) like '%".$filter['search'] ."%'";
      $where .= " OR upper(npk) like'%".$filter['search'] ."%'";
      $where .= " OR upper(no_sk) like'%".$filter['search'] ."%'";                
    }

    $query =  $this->db->query("SELECT *
                              FROM payroll.transaksi_surat_keputusan a
                              LEFT JOIN accounting.tperusahaan b ON a.kode_pt = b.kode_pt 
                              WHERE active <> 3 ".$where);
    return $query->num_rows();
  }

  public function fetch_data_mutasi_karyawan($limit, $offset, $filter) {
    $where = "";
    if ($filter['search'] != ""){
      $where .= " AND upper(a.kode_pt) like '%".$filter['search'] ."%'";
      $where .= " OR upper(no_sk) like'%".$filter['search'] ."%'";
      $where .= " OR upper(npk) like'%".$filter['search'] ."%'";                
    }

    $query =  $this->db->query("SELECT a.kode_pt,
                              b.nama_pt,
                              a.no_sk as no_transaksi,
                              a.npk,
                              a.jenis_transaksi as jenis_surat,
                              to_char(a.tgl_sk,'DD/MM/YYYY') as tgl_transaksi
                              FROM payroll.transaksi_surat_keputusan a
                              LEFT JOIN accounting.tperusahaan b ON a.kode_pt = b.kode_pt 
                              WHERE active <> 3 ".$where);

    return $query->result() ;
  }

  public function list_golongan(){
    $query = $this->db->query("SELECT kode_gol,
                              trim(nama_gol) as nama_gol 
                              FROM payroll.master_golongan");
    return $query->result();
  }

  public function list_bagian(){
    $query = $this->db->query("SELECT kode_bag, trim(nama_bag) as nama_bag 
                              FROM payroll.master_bagian");
    return $query->result();
  }

  public function list_mutasi($param){
    $query = $this->db->query("SELECT no_sk FROM payroll.transaksi_surat_keputusan 
                              WHERE kode_pt = '".$param['kode_pt']."'
                              AND jenis_transaksi = '".$param['kode_jenis']."'
                              ORDER BY no_sk");

    return $query->result();
  }

  public function detail_biodata($param){
    $query = $this->db->query("SELECT 
                                a.kode_pt,
                                a.no_npk,
                                a.kode_dept,
                                a.bagian ,
                                to_char(a.tgl_masuk,'DD/MM/YYYY') as tgl_masuk,
                                to_char(a.tgl_keluar,'DD/MM/YYYY') as tgl_keluar,
                                to_char(a.tgl_angkat,'DD/MM/YYYY') as tgl_angkat,
                                a.sts_kawin,
                                a.sts_jabatan,
                                a.npk_mandor,
                                d.nama as nama_atasan,
                                a.lokasi,
                                a.status_karyawan,
                                c.nama_pt,
                                a.direktorat,
                                a.divisi,
                                a.kode_bagian,
                                a.golongan,
                                mo5.nama_organisasi as nama_gol,
                                mo1.nama_organisasi as nama_direktorat,
                                mo2.nama_organisasi as nama_divisi,
                                mo3.nama_organisasi as nama_departemen,
                                mo4.nama_organisasi as nama_bagian,
                                mo6.nama_organisasi as nama_jabatan
                                FROM payroll.master_biodata a
                                LEFT JOIN accounting.tperusahaan c ON a.kode_pt = c.kode_pt
                                LEFT JOIN payroll.master_biodata d ON a.npk_mandor = d.no_npk and a.kode_pt=d.kode_pt
                                LEFT JOIN payroll.master_kelompok_organisasi mo1 ON a.direktorat = mo1.kode_organisasi AND mo1.kelompok_organisasi = '1'
                                LEFT JOIN payroll.master_kelompok_organisasi mo2 ON a.divisi = mo2.kode_organisasi AND mo2.kelompok_organisasi = '2'
                                LEFT JOIN (select kode_organisasi,nama_organisasi from payroll.master_kelompok_organisasi where kelompok_organisasi='3' GROUP BY nama_organisasi,kode_organisasi) mo3 ON a.kode_dept = mo3.kode_organisasi 
                                LEFT JOIN payroll.master_kelompok_organisasi mo4 ON a.kode_bagian = mo4.kode_organisasi AND mo4.kelompok_organisasi = '4'
                                LEFT JOIN payroll.master_kelompok_organisasi mo5 ON a.golongan = mo5.kode_organisasi AND mo5.kelompok_organisasi = '5'
                                LEFT JOIN payroll.master_kelompok_organisasi mo6 ON a.bagian = mo6.kode_organisasi AND mo6.kelompok_organisasi = '6'
                                WHERE a.no_npk = '".$param['kode_npk']."'");
    return $query->result();
  }

  public function last_sk($param){
    $this->db->trans_start();
    $query = $this->db->query("SELECT (CASE WHEN (trim(substring(no_sk from 18 for 4)) IS NULL OR trim(substring(no_sk from 18 for 4)) = ' ') 
                              THEN '0' ELSE trim(substring(no_sk from 18 for 4)) END) AS no_akhir
                              FROM payroll.transaksi_surat_keputusan
                              WHERE trim(substring(no_sk from 12 for 5)) = '".$param['kode_pt']."'
                              AND trim(substring(no_sk from 9 for 2)) = 'SK'
                              AND CAST(coalesce(
                                (CASE WHEN (trim(substring(no_sk from 1 for 2)) IS NULL OR trim(substring(no_sk from 1 for 2)) = '') 
                                THEN '0' ELSE trim(substring(no_sk from 1 for 2)) 
                                END) ,'0') as integer) = '".$param['bulan']."'
                              AND CAST(coalesce(
                                (CASE WHEN (trim(substring(no_sk from 4 for 4)) IS NULL OR trim(substring(no_sk from 4 for 4)) = '') 
                                THEN '0' ELSE trim(substring(no_sk from 4 for 4)) 
                                END) ,'0') as integer) = '".$param['tahun']."'
                              GROUP by no_sk ORDER BY no_sk desc LIMIT 1");
    $this->db->trans_complete();
    return $query->result();
  }

  public function proses_mutasi_karyawan($param){
    $this->db->trans_start();
    $param['kode_sk2'] = str_replace('SK', 'SP', $param['kode_sk']);
    $query1 = $this->db->query("DELETE FROM payroll.transaksi_surat_keputusan 
                                WHERE  no_sk = ?",
                                array($param['kode_sk']));

    $query2 = $this->db->query("SELECT 
                                a.no_npk,
                                a.kode_dept,
                                a.bagian,
                                a.tgl_masuk,
                                a.tgl_keluar,
                                a.sts_kawin,
                                a.golongan,
                                a.sts_jabatan,
                                a.npk_mandor,
                                a.lokasi,
                                a.kode_bagian,
                                a.golongan,
                                a.status_karyawan,
                                a.direktorat,
                                a.divisi
                                FROM payroll.master_biodata a
                                WHERE no_npk = '".$param['kode_npk']."'");

    $query3 = $this->db->query("INSERT INTO payroll.transaksi_surat_keputusan
                                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                                array($param['kode_sk'],
                                $param['kode_jenis'],
                                $param['tgl_transaksi'],
                                $param['tgl_sk'],
                                $param['kode_npk'],
                                $param['kode_pt'],
                                $param['kode_direktorat'],
                                $param['kode_divisi'],
                                $param['kode_dept'],
                                $param['kode_bag'],
                                $param['kode_golongan'],
                                $param['kode_fnpk'],
                                $param['nama_jabatan'],
                                $param['optionLokasi'],
                                $param['pt_asal'],
                                $query2->row('direktorat'),
                                $query2->row('divisi'),
                                $query2->row('kode_dept'),
                                $query2->row('kode_bagian'),
                                $query2->row('golongan'),
                                $query2->row('npk_mandor'),
                                $query2->row('bagian'),
                                $query2->row('lokasi'),
                                '0',
                                '1',
                                $param['kode_status'],
                                '2','NOW()',$param['npk_approval'],'f',$param['tgl_berlaku'],$param['jumlah_bulan'],$param['approval_basah'],$param['npk_hrd'],$param['kode_sk2']));

    

     //insert authorisasi
    $data['site'] = $param['kode_pt'];
    $data['modul'] = 'Surat Keputusan';
    $data['no_transaksi']  =$param['kode_sk'];
    $data['url_doc'] = 'payroll/cetak_mutasi_karyawan/'.str_replace('/','_',$param['kode_sk']).'/'.str_replace('/','_',$param['tgl_transaksi']).'/report';
    $data['table'] = 'payroll.transaksi_surat_keputusan';
    $data['field'] = 'no_sk';

    $tingkat=1;
    $this->db->query("delete from approval where no_transaksi='".$param['kode_sk']."'");
    if(trim($param['npk_hrd']) !=''){
        $data['no_npk']=$param['npk_hrd'];
        $data['tingkat']=$tingkat++;
        $this->tool_model->add_approval($data);
    }
    if(trim($param['npk_approval']) !=''){
      $data['no_npk']=$param['npk_approval'];
      $data['tingkat']=$tingkat++;
      $data['send'] = 'true';
      $this->tool_model->add_approval($data);
    }
    
    //end insert authorisasi


    $container = $param['kode_sk'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'insert : trans mutasi karyawan | '.
    'data : '.$container;
    $this->master->log($string);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function delete_mutasi_karyawan($param,&$status){
    $this->db->trans_start();

    $query1 = $this->db->query("SELECT count(*) as count FROM payroll.transaksi_surat_keputusan 
                                WHERE kode_pt = ? 
                                AND no_sk = ?
                                AND active = '2'",
                                array($param['pt_asal'],
                                $param['kode_sk']));

    if (intVal($query1->row('count')) > 0){
      $status = '1';
      return false;
    }else{
      $query1 = $this->db->query("DELETE FROM payroll.transaksi_surat_keputusan 
                                WHERE kode_pt = ? 
                                AND no_sk = ?
                                AND npk = ?",
                                array($param['pt_asal'],
                                $param['kode_sk'],
                                $param['kode_npk']));

      $query2 = $this->db->query("DELETE FROM payroll.transaksi_karyawan 
                                WHERE kode_pt = ? 
                                AND no_sk = ?
                                AND npk = ?",
                                array($param['pt_asal'],
                                $param['kode_sk'],
                                $param['kode_npk']));
    }

    $container = $param['kode_sk'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'delete : trans mutasi karyawan | '.
    'data : '.$container;
    $this->master->log($string);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function update_mutasi_karyawan($param){
    //insert detail & header
    $this->db->trans_start();
    $query1 = $this->db->query("UPDATE payroll.transaksi_surat_keputusan
                                SET flag = '1'
                                WHERE no_sk = ?",
                                array($param['kode_sk']));
        //delete approval
    $this->tool_model->delete_approval($param['kode_sk']);
    //end delete approval

    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'open key : trans mutasi karyawan | '.
    'data : '.$param['kode_sk'];
    
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function detail_mutasi_karyawan($param) {
    $kode_sk = str_replace('_','/',$param['kode_sk']);
    $query =  $this->db->query("SELECT
                              a.npk,
                              c.nama,
                              a.kode_pt,
                              (SELECT nama_pt 
                                  FROM accounting.tperusahaan
                                  WHERE kode_pt = (substring(a.kode_pt from 0 for 4)||'00')
                                  LIMIT 1) as nama_pt_asli,
                              a.kode_pt_lama,
                              CASE 
                                WHEN a.kode_pt = '10111'
                                THEN b.nama_pt
                                ELSE 
                                  concat((SELECT nama_pt 
                                  FROM accounting.tperusahaan
                                  WHERE kode_pt = (substring(a.kode_pt from 0 for 4)||'00')
                                  LIMIT 1 ),' - ',b.nama_pt)
                              END as nama_pt,
                              h.nama_pt as nama_pt_lama,
                              to_char(a.tgl_sk,'DD/MM/YYYY') as tgl_sk,
                              to_char(a.tgl_surat,'DD/MM/YYYY') as tgl_surat,
                              a.jenis_transaksi,
                              a.kode_atasan,
                              g.nama as nama_atasan,
                              (CASE 
                                WHEN a.jenis_transaksi = '1' THEN 'MUTASI'
                                WHEN a.jenis_transaksi = '2' THEN 'KELUAR'
                                WHEN a.jenis_transaksi = '3' THEN 'PROMOSI'
                                WHEN a.jenis_transaksi = '4' THEN 'PENGANGKATAN'
                                WHEN a.jenis_transaksi = '5' THEN 'DEMOSI' 
                                WHEN a.jenis_transaksi = '6' THEN 'MUTASI & PROMOSI'
                                WHEN a.jenis_transaksi = '7' THEN 'MUTASI & PENGANGKATAN'
                                WHEN a.jenis_transaksi = '8' THEN 'MUTASI & DEMOSI'
                                WHEN a.jenis_transaksi = '9' THEN 'PENSIUN'
                                WHEN a.jenis_transaksi = '10' THEN 'ROTASI'  
                                WHEN a.jenis_transaksi = '11' THEN 'ACTING'    
                                
                              END) AS nama_jenis,
                              a.kode_direktorat,
                              a.kode_divisi,
                              a.kode_departemen,
                              a.kode_bagian,
                              a.kode_golongan,
                              a.sts_karyawan as kode_status,
                               (CASE 
                                WHEN a.sts_karyawan = '1' THEN 'KONTRAK'
                                WHEN a.sts_karyawan = '2' THEN 'TETAP'
                                WHEN a.sts_karyawan = '3' THEN 'KHT'
                                WHEN a.sts_karyawan = '4' THEN 'KHL'
                                WHEN a.sts_karyawan = '5' THEN 'ACTING'
                                ELSE 'KHL'
                              END) AS nama_status,
                              a.lokasi,
                              a.lokasi_lama,
                              a.active,
                              mo1.nama_organisasi as nama_direktorat,
                              mo2.nama_organisasi as nama_divisi,
                              mo3.nama_organisasi as nama_departemen,
                              mo4.nama_organisasi as nama_bagian,
                              mo5.nama_organisasi as nama_golongan,
                              a.kode_jabatan as kode_kelompok6,
                              mo6.nama_organisasi as nama_kelompok6,
                              mo10.nama_organisasi as nama_jabatan1,

                              a.acting,
                              a.flag,
                              h.alamat_1,
                              h.alamat_2,
                              h.telpon,
                              ssk.menimbang,
                              ssk.mengingat,
                              ssk.menetapkan,
                              c.jenis_kelamin,
                              a.npk_approval,
                              i.nama as nama_approval,
                              mo8.nama_organisasi as nama_jabatan_approval,
                              mo9.nama_organisasi as nama_jabatan_atasan,
                              to_char(c.tgl_masuk,'DD/MM/YYYY') as tgl_masuk,
                              mo7.nama_organisasi as nama_golongan_lama,
                              q.id_approval as id_approval1,
                              to_char(q.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(a.tgl_berlaku,'DD/MM/YYYY') as tgl_berlaku,
                              a.jumlah_bulan,a.approval_basah, j.nama as nama_approval_basah,
                              mo11.nama_organisasi as jabatan_approval_basah,
                              k.nama AS nama_hrd,
                              a.mengetahui_hrd,a.no_sk2,b.nama_pt as nama_pt2 ,h.nama_pt as nama_pt1 , 'RO Region '||b.regional as regional_2, 'RO Region '||h.regional as regional_1 
                              FROM payroll.transaksi_surat_keputusan a
                              LEFT JOIN payroll.transaksi_karyawan e ON a.npk = e.npk AND a.no_sk = e.no_sk
                              LEFT JOIN accounting.tperusahaan b ON a.kode_pt = b.kode_pt
                              LEFT JOIN accounting.tperusahaan h ON a.kode_pt_lama = h.kode_pt
                              LEFT JOIN payroll.master_biodata c ON a.npk = c.no_npk 
                              LEFT JOIN payroll.master_biodata g ON a.kode_atasan = g.no_npk
                              LEFT JOIN payroll.master_biodata j ON a.approval_basah = j.no_npk
                              LEFT JOIN payroll.master_biodata k ON a.mengetahui_hrd = k.no_npk
                              LEFT JOIN payroll.master_kelompok_organisasi mo1 ON a.kode_direktorat = mo1.kode_organisasi AND mo1.kelompok_organisasi = '1'
                              LEFT JOIN payroll.master_kelompok_organisasi mo2 ON a.kode_divisi = mo2.kode_organisasi AND mo2.kelompok_organisasi = '2'
                              LEFT JOIN (select kode_organisasi,nama_organisasi from payroll.master_kelompok_organisasi where kelompok_organisasi='3' GROUP BY nama_organisasi,kode_organisasi) mo3 ON a.kode_departemen = mo3.kode_organisasi 
                              LEFT JOIN payroll.master_kelompok_organisasi mo4 ON a.kode_bagian = mo4.kode_organisasi AND mo4.kelompok_organisasi = '4'
                              LEFT JOIN payroll.master_kelompok_organisasi mo5 ON a.kode_golongan = mo5.kode_organisasi AND mo5.kelompok_organisasi = '5'
                              LEFT JOIN payroll.master_kelompok_organisasi mo6 ON a.kode_jabatan = mo6.kode_organisasi AND mo6.kelompok_organisasi = '6'
                              LEFT JOIN payroll.master_kelompok_organisasi mo7 ON a.kode_golongan_lama = mo7.kode_organisasi AND mo7.kelompok_organisasi = '5'
                              
                              LEFT JOIN payroll.setup_surat_keputusan ssk ON a.jenis_transaksi = ssk.kode_jenis
                              LEFT JOIN payroll.master_biodata i ON a.npk_approval = i.no_npk 
                              LEFT JOIN payroll.master_kelompok_organisasi mo8 ON i.bagian = mo8.kode_organisasi AND mo8.kelompok_organisasi = '6'
                              LEFT JOIN payroll.master_kelompok_organisasi mo9 ON g.bagian = mo9.kode_organisasi AND mo9.kelompok_organisasi = '6'
                              LEFT JOIN payroll.master_kelompok_organisasi mo10 ON a.kode_jabatan_lama = mo10.kode_organisasi AND mo6.kelompok_organisasi = '6'
                              LEFT JOIN payroll.master_kelompok_organisasi mo11 ON a.approval_basah = mo11.kode_organisasi AND mo11.kelompok_organisasi = '6'

                              left join approval q on q.no_transaksi=a.no_sk and q.no_npk=a.npk_approval
                              WHERE a.no_sk = '".$param['kode_sk']."'");

    return $query->result() ;
  }

  public function report_mutasi_karyawan($param) {
    $where = "";
    if (isset($param['kode_sk']) && $param['kode_sk'] != "") {
      $where .= " AND ts_kary.no_sk = '".$param['kode_sk']."'";
    }

    if (isset($param['kode_pt1']) && $param['kode_pt1'] != "") {
      $where .= " AND sk.kode_pt_lama = '".$param['kode_pt1']."'";
    }
    if (isset($param['kode_pt2']) && $param['kode_pt2'] != "") {
      $where .= " AND sk.kode_pt = '".$param['kode_pt2']."'";
    }

    if (isset($param['site']) && $param['site'] != "") {
      $where .= " AND bio.kode_pt = '".$param['site']."'";
    }

    if (isset($param['kode_jenis']) && $param['kode_jenis'] != "") {
      $where .= " AND sk.jenis_transaksi = '".$param['kode_jenis']."'";
    }

    if (isset($param['kode_npk1']) && $param['kode_npk1'] != "") {
      $where .= " AND ts_kary.no_npk = '".$param['kode_npk1']."'";
    }

    if (isset($param['npk']) && $param['npk'] != "") {
      $where .= " AND ts_kary.no_npk = '".$param['npk']."'";
    }

    if (isset($param['kode_status']) && $param['kode_status'] != "") {
      $where .= " AND bio.status_karyawan = '".$param['kode_status']."'";
    }

    if (isset($param['periode1']) && $param['periode1'] != "" && isset($param['periode2']) && $param['periode2'] != "") {
      $where .= " AND ts_kary.tgl_transaksi BETWEEN '".$param['periode1']."' AND '".$param['periode2']."'";
    }

    if (isset($param['kode_kelompok1']) && $param['kode_kelompok1'] != "") {
      $where .= " AND ts_kary.kode_direktorat = '".$param['kode_kelompok1']."'";
    }

    if (isset($param['kode_kelompok2']) && $param['kode_kelompok2'] != "") {
      $where .= " AND ts_kary.kode_divisi = '".$param['kode_kelompok2']."'";
    }

    if (isset($param['kode_kelompok3']) && $param['kode_kelompok3'] != "") {
      $where .= " AND ts_kary.kode_departemen = '".$param['kode_kelompok3']."'";
    }

    if (isset($param['kode_kelompok4']) && $param['kode_kelompok4'] != "") {
      $where .= " AND ts_kary.kode_bagian = '".$param['kode_kelompok4']."'";
    }

    if (isset($param['kode_kelompok5']) && $param['kode_kelompok5'] != "") {
      $where .= " AND ts_kary.kode_golongan = '".$param['kode_kelompok5']."'";
    }

    if (isset($param['nama_jabatan']) && $param['nama_jabatan'] != "") {
      $where .= " AND ts_kary.kode_jabatan = '".$param['nama_jabatan']."'";
    }

    if (isset($param['status_gaji']) && $param['status_gaji'] != "") {
      $where .= " AND sk.sts_karyawan = '".$param['status_gaji']."'";
    }

    $query2 =  $this->db->query("SELECT
                                  bio.no_npk AS npk,
                                  bio.nama,
                                  ts_kary.no_sk,
                                  to_char(
                                    ts_kary.tgl_awal,
                                    'dd/mm/YYYY'
                                  ) AS tgl_awal,
                                  CASE
                                WHEN (ts_kary.tgl_akhir IS NULL) THEN
                                  'Sekarang'
                                ELSE
                                  to_char(
                                    ts_kary.tgl_akhir,
                                    'dd/mm/YYYY'
                                  )
                                END AS tgl_akhir,
                                 to_char(
                                  ts_kary.tgl_transaksi,
                                  'dd/mm/YYYY'
                                ) AS tgl_transaksi,
                                 sk.kode_pt,
                                 pt.nama_pt,
                                 ts_kary.kode_direktorat,
                                 mo1.nama_organisasi AS nama_direktorat,
                                 ts_kary.kode_divisi,
                                 mo2.nama_organisasi AS nama_divisi,
                                 ts_kary.kode_departemen,
                                 mo3.nama_organisasi AS nama_departemen,
                                 ts_kary.kode_bagian,
                                 mo4.nama_organisasi AS nama_bagian,
                                 ts_kary.kode_jabatan,
                                 mo6.nama_organisasi AS nama_jabatan,
                                 ts_kary.kode_golongan,
                                 mo5.nama_organisasi AS nama_golongan,
                                 sk.jenis_transaksi AS TYPE,
                                 bio.kode_pt as kode_pt_saat_ini
                                FROM
                                  payroll.master_biodata bio
                                INNER JOIN payroll.transaksi_karyawan ts_kary ON bio.no_npk = ts_kary.npk
                                INNER JOIN payroll.transaksi_surat_keputusan sk ON TRIM (ts_kary.no_sk) = TRIM (sk.no_sk)
                                LEFT JOIN accounting.tperusahaan pt ON bio.kode_pt = pt.kode_pt
                                LEFT JOIN payroll.master_kelompok_organisasi mo1 ON sk.kode_direktorat = mo1.kode_organisasi
                                AND mo1.kelompok_organisasi = '1'
                                LEFT JOIN payroll.master_kelompok_organisasi mo2 ON sk.kode_divisi = mo2.kode_organisasi
                                AND mo2.kelompok_organisasi = '2'
                                LEFT JOIN (
                                  SELECT
                                    kode_organisasi,
                                    nama_organisasi
                                  FROM
                                    payroll.master_kelompok_organisasi
                                  WHERE
                                    kelompok_organisasi = '3'
                                  GROUP BY
                                    nama_organisasi,
                                    kode_organisasi
                                ) mo3 ON sk.kode_departemen = mo3.kode_organisasi
                                LEFT JOIN payroll.master_kelompok_organisasi mo4 ON sk.kode_bagian = mo4.kode_organisasi
                                AND mo4.kelompok_organisasi = '4'
                                LEFT JOIN payroll.master_kelompok_organisasi mo6 ON sk.kode_jabatan = mo6.kode_organisasi
                                AND mo6.kelompok_organisasi = '6'
                                LEFT JOIN payroll.master_kelompok_organisasi mo5 ON sk.kode_golongan = mo5.kode_organisasi
                                AND mo5.kelompok_organisasi = '5'
                              WHERE 1=1 ".$where." ORDER BY ts_kary.tgl_transaksi desc");

    return $query2->result() ;
  }

  /*pragma mark trans proses mutasi*/
  public function list_active_sk($param){
    $query = $this->db->query("SELECT no_sk, 
                              npk as kode_npk,
                              to_char(tgl_sk,'dd/mm/YYYY') as tgl_sk
                              FROM payroll.transaksi_surat_keputusan 
                              WHERE kode_pt_lama = '".$param['kode_pt']."'
                              AND (npk IS NOT NULL OR npk <> '')
                              AND active <> '3' and is_approved='t'");
    return $query->result();
  }

  public function proses_mutasi($param){
    $this->db->trans_start();

    if (!empty($param['kode_sk'])) {
      for ($i=0; $i < count($param['kode_sk']); $i++) { 
        $query1 = $this->db->query("SELECT a.*,b.nama_bag
                                  FROM payroll.transaksi_surat_keputusan a
                                  LEFT JOIN payroll.master_bagian b ON a.kode_bagian = b.kode_bag::varchar
                                  WHERE no_sk = '".$param['kode_sk'][$i]."'");

        if ($query1->row('no_sk') != '') {

          //update tgl akhir sk sebelumnya
          $query7 = $this->db->query("select no_sk from payroll.transaksi_karyawan where npk='".$query1->row('npk')."' order by tgl_transaksi desc limit 1");
          if($query7->num_rows >0){
            $row = $query7->result();
            $no_sk7 = $row[0]->no_sk;
            $this->db->query("update payroll.transaksi_karyawan set tgl_akhir='".$query1->row('tgl_sk')."' where no_sk='".$no_sk7."'");
          }


          //mutasi pajak by aditya nugraha
            $periodeAwal = date('01/m/Y');
            $periodeAkhir = date('28/m/Y');
            $no_ba='999999999';
            $tgl_ba=$periodeAwal;
            $tipe="mutasi";
            $npk_mutasi = $query1->row('npk');
            $kodeptlama = $query1->row('kode_pt_lama');
            $lokasilama = $query1->row('lokasi_lama');
            $kodeptbaru = $query1->row('kode_pt');
            $lokasibaru = $query1->row('lokasi');

            if ($kodeptlama != $kodeptbaru){
              $this->pajak_bulanan($lokasilama,$kodeptlama,$periodeAwal,$periodeAkhir,$no_ba,$tgl_ba,$tipe,$npk_mutasi,$kodeptbaru,$lokasibaru);    
            }       
          //end mutasi pajak
          $q1 = "";
          $q2 = "";
          $q3 = "";
          $q4 = "";

          if ($query1->row('kode_direktorat') !=  $query1->row('kode_direktorat_lama')) {
            $q1 = "tgl_direktorat = '".$query1->row('tgl_sk')."',";
          }

          if ($query1->row('kode_divisi') !=  $query1->row('kode_divisi_lama')) {
            $q2 = "tgl_divisi = '".$query1->row('tgl_sk')."',";
          }

          if ($query1->row('kode_departemen') !=  $query1->row('kode_departemen_lama')) {
            $q3 = "tgl_dept = '".$query1->row('tgl_sk')."',";
          }

          if ($query1->row('kode_bagian') !=  $query1->row('kode_bagian_lama')) {
            $q4 = "tgl_bagian = '".$query1->row('tgl_sk')."',";
          }

          $query2 = $this->db->query("SELECT 
                                      a.kode_pt,
                                      a.no_npk,
                                      a.kode_dept,
                                      a.bagian,
                                      a.tgl_masuk,
                                      a.tgl_keluar,
                                      a.sts_kawin,
                                      a.golongan,
                                      a.sts_jabatan,
                                      a.npk_mandor,
                                      a.lokasi,
                                      b.kode_bag,
                                      c.kode_gol,
                                      a.status_karyawan,
                                      a.direktorat,
                                      a.divisi,
                                      a.no_sk
                                      FROM payroll.master_biodata a
                                      LEFT JOIN payroll.master_bagian b ON a.bagian = b.nama_bag
                                      LEFT JOIN payroll.master_golongan c ON a.golongan = c.nama_gol 
                                      WHERE no_npk = '".$query1->row('npk')."'");

          // $last_sk = '-';
          // if (count($query2->row('no_sk')) > 0) {
          //   $last_sk = $query2->row('no_sk');
          // }


          $query3 = $this->db->query("DELETE FROM payroll.transaksi_karyawan 
                                      WHERE kode_pt = ? 
                                      AND npk = ?
                                      AND no_sk = ?",
                                      array($query2->row('kode_pt'),
                                      $query2->row('no_npk'),
                                      $param['kode_sk'][$i]));

          $query4 = $this->db->query("INSERT INTO payroll.transaksi_karyawan
                                        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                                        array($query2->row('no_npk'),
                                        $param['kode_sk'][$i],
                                        $query1->row('tgl_sk'),
                                        null,
                                        'now()',
                                        '-',
                                        '-',
                                        $query2->row('bagian'),
                                        $query2->row('status_karyawan'),
                                        $query2->row('kode_gol'),
                                        $query2->row('lokasi'),
                                        $query2->row('kode_pt'),
                                        $query2->row('direktorat'),
                                        $query2->row('divisi'),
                                        $query2->row('kode_dept'),
                                        $query2->row('kode_bag')));

          $query5 = $this->db->query("UPDATE payroll.master_biodata
                                    SET kode_pt = ?,
                                    kode_dept = ?,
                                    bagian = ?,
                                    golongan = ?,
                                    status_karyawan = ?,
                                    lokasi = ?,
                                    kode_bagian = ?,
                                    direktorat = ?,
                                    ".$q1.$q2.$q3.$q4."
                                    divisi = ?,
                                    no_sk = ?,
                                    tgl_awal_sk = ?
                                    WHERE no_npk = ?",
                                    array(
                                    $query1->row('kode_pt'),
                                    $query1->row('kode_departemen'),
                                    $query1->row('kode_jabatan'),
                                    $query1->row('kode_golongan'),
                                    $query1->row('sts_karyawan'),
                                    $query1->row('lokasi'),
                                    $query1->row('kode_bagian'),
                                    $query1->row('kode_direktorat'),
                                    $query1->row('kode_divisi'),
                                    $param['kode_sk'][$i],
                                    $query1->row('tgl_sk'),
                                    $query1->row('npk'),
                                    ));
          
          if ($query1->row('jenis_transaksi') == '2') {
              $this->db->query("update payroll.master_biodata set tgl_keluar = now() where no_npk='".$query1->row('npk')."'");
          }
          $query6 = $this->db->query("UPDATE payroll.transaksi_surat_keputusan
                                    SET active = '3'
                                    WHERE no_sk = ?",
                                    array($param['kode_sk'][$i]));

          $query6 = $this->db->query("UPDATE approval
                                    SET tgl_posting = now()
                                    WHERE no_transaksi = ?",
                                    array($param['kode_sk'][$i]));

          $container = $param['kode_sk'][$i];
          $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
          'aktivasi : trans proses mutasi | '.
          'data : '.$container;
          $this->master->log($string);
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

  public function get_grup_panen($kode_pt,$kode_activity){
    $sql= $this->db->query("select kode_aktivitas,grup from payroll.setup_grup_panen where kode_pt='".$kode_pt."'
                            and kode_aktivitas='".$kode_activity."'");
    return $sql->result(); 
  }

   public function master_itemdl($data){
    $sql= $this->db->query("select a.*,b.nama_perkiraan from payroll.master_kelompok_item_dl a 
                            left join accounting.setup_kode_perkiraan b on b.kode_pt='10211' and a.kode_perkiraan=b.kode_perkiraan order by a.kode_kelompok");
    return $sql->result(); 
  }

   public function update_itemdl_flag(){
    $this->db->trans_start();
    $this->db->query("update payroll.master_kelompok_item_dl set flag='1'");
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('batal Simpan master kelompok DL');
      return true;
    }
  }

  public function insert_itemdl($data,$dataDetail){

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
        $kode_account = str_replace('-','',$dataDetail['account'][$i]);
        if ($dataDetail['kode'][$i] != ''){     
          $this->db->query("delete from payroll.master_kelompok_item_dl where kode_kelompok='".$dataDetail['hid_kode'][$i]."'" );
          $this->db->query("insert into payroll.master_kelompok_item_dl
                          (kode_kelompok,nama_kelompok,flag,insert_date,kode_perkiraan)
                          values
                          ( '".$dataDetail['kode'][$i]."',
                            '".$dataDetail['nama'][$i]."',
                            '2',
                            now(),'".$kode_account."')");
        }
      }
     
      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
         $this->master->log('Tambah item DL');
        return true;
      }
   }

   public function delete_detail_itemdl($data){
    $this->db->trans_start();
    $where="";
    // if(isset($data['kode_kelompok']) && $data['kode_kelompok'] !=''){

    //   $where .=" and kode_kelompok='".$data['kode_kelompok']."'";
    // }
    $this->db->query("delete from payroll.master_kelompok_item_dl where kode_kelompok='".$data['kode_kelompok']."'");
  
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {

      return false;
    }else{
      return true;
       $this->master->log('delete detail item dl');
      
    }
  }

  public function master_grup_panen($data){
    $where = "";


    if (isset($data['kode_pt']) && $data['kode_pt'] != '') {
      $where .= "AND a.kode_pt = '".$data['kode_pt']."'";
    } 

    if (isset($data['grup']) && $data['grup'] != '') {
      $where .= "AND a.grup = '".$data['grup']."'";
    } 
    $sql= $this->db->query("select a.*,b.nama_activity as nama_aktivitas from payroll.setup_grup_panen a
                            left join accounting.setup_kode_activity b on a.kode_pt=b.kode_pt 
                            and a.kode_aktivitas=b.kode_activity where 1=1 ".$where);
    return $sql->result(); 
  }

  public function insert_grup_panen($data,$dataDetail){

      $this->db->trans_start();

      $sync= $data['sync'];
      if ($sync >= 0){
        $awal=$sync;
        $akhir=$sync;
      }else{
        $awal=0;
        $akhir=count($dataDetail['kode_aktivitas']) - 1;
      }



      for ($i = $awal ; $i <= $akhir ; $i++  ){
        $kode_activity = str_replace('-','',$dataDetail['kode_aktivitas'][$i]);
        $last_kode_activity = str_replace('-','',$dataDetail['hid_kode_aktivitas'][$i]);
        if ($kode_activity != ''){     
          $this->db->query("delete from payroll.setup_grup_panen where kode_pt='".$data['kode_pt']."' and
                            grup='".$data['grup']."' and kode_aktivitas = '".$last_kode_activity."'" );
          $this->db->query("insert into payroll.setup_grup_panen
                          (kode_pt,kode_aktivitas,grup,insert_date,flag)
                          values
                          ( '".$data['kode_pt']."',
                            '".$kode_activity."',
                            '".$data['grup']."',now(),
                            '2'
                            )");
        }
      }
     
      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
         $this->master->log('Tambah grup panen');
        return true;
      }
   }

   public function update_grup_panen_flag($data){
    $this->db->trans_start();
    $this->db->query("update payroll.setup_grup_panen set flag='1' where kode_pt='".$data['kode_pt']."' and grup='".$data['grup']."'");
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('batal Simpan grup panen');
      return true;
    }
  }


   public function delete_detail_grup_panen($data){
    $this->db->trans_start();
    $where="";
    if(isset($data['kode_pt']) && $data['kode_pt'] !=''){

      $where .=" and kode_pt='".$data['kode_pt']."'";
    }
    if(isset($data['grup']) && $data['grup'] !=''){

      $where .=" and grup='".$data['grup']."'";
    }
    if(isset($data['kode_activity']) && $data['kode_activity'] !=''){

      $where .=" and kode_aktivitas='".$data['kode_activity']."'";
    }
    $this->db->query("delete from payroll.setup_grup_panen where 1=1 ".$where);
  
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {

      return false;
    }else{
      return true;
       $this->master->log('delete detail grup panen');
      
    }
  }



  /*pragma mark kelompok organisasi*/
  public function list_kelompok_organisasi($data){
    $where = "";
    if ($data['kode_parent'] != '') {
      $where = " AND a.kode_parent = '".$data['kode_parent']."'";
    }

    if ($data['golongan_benefit'] == '1') {
      $where .= " AND a.kode_organisasi NOT IN (SELECT kode_golongan as kelompok_organisasi FROM payroll.master_benefit_golongan)";
    }


      $order = "order by kode_organisasi";
      if (isset($data['kelompok_organisasi']) && $data['kelompok_organisasi'] != '') {
        $where .= "AND kelompok_organisasi='".trim($data['kelompok_organisasi'])."'";
        if($data['kelompok_organisasi'] == '6'){
          $order = "order by kode_organisasi::integer";
        }
        
      }   


    $query = $this->db->query("SELECT a.* FROM payroll.master_kelompok_organisasi a
                              WHERE 1=1 ".$where." ".$order);

    return $query->result();
  }

  public function report_kelompok_organisasi(){
    $where = "";
    $query = $this->db->query("SELECT * FROM payroll.master_kelompok_organisasi 
                              ORDER BY kelompok_organisasi,kode_organisasi");

    return $query->result();
  }

  public function list_jabatan(){
      $query = $this->db->query("SELECT nama_bag FROM payroll.master_bagian 
                                ORDER BY nama_bag");

      return $query->result();
  }

  public function proses_kelompok_organisasi($param,&$status){
    $this->db->trans_start();

    $arrs=array_count_values($param['kode_organisasi']);
    foreach ($arrs as $key) {
      if ($key > '1') {
        $status="data-double";
        return false;
      }
    }

    for($i = 0; $i<count($param['kode_organisasi']) ; $i++){
      $query0 = $this->db->query("SELECT count(*) as count 
                                  FROM payroll.master_kelompok_organisasi
                                  WHERE kelompok_organisasi = ?
                                  AND kode_organisasi = ?
                                  AND kode_parent != ?",
                                  array($param['kelompok_organisasi'],
                                  $param['kode_organisasi'][$i],
                                  $param['kode_parent']));

      if ($query0->row('count') == '1') {
        $status = "used".$param['kode_organisasi'][$i];
        return false;
      }
    }

    $where = "";
    if ($param['kode_parent'] == "") {
      $where = " AND kode_parent =  '".$param['kode_parent']."'";
    }

    $query1 = $this->db->query("DELETE FROM payroll.master_kelompok_organisasi
                                WHERE kelompok_organisasi = ?".$where,
                                array($param['kelompok_organisasi']));

    for($i = 0; $i<count($param['kode_organisasi']) ; $i++){
      $query2 = $this->db->query("INSERT INTO payroll.master_kelompok_organisasi
                                      VALUES (?,?,?,?,'2',?,?)",
                                      array($param['kelompok_organisasi'],
                                      $param['kode_organisasi'][$i],
                                      $param['nama_organisasi'][$i],
                                      $param['kode_parent'],
                                      'now()',
                                      $param['lokasi'.$i]));

      $container = $param['kode_organisasi'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : setup kelompok organisasi | '.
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

  public function insert_kelompok_organisasi($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode_organisasi']) ; $i++){

      $query0 = $this->db->query("SELECT count(*) as count 
                                FROM payroll.master_kelompok_organisasi
                                WHERE kelompok_organisasi = ?
                                AND kode_organisasi = ?
                                AND kode_parent != ?",
                                array($param['kelompok_organisasi'],
                                $param['kode_organisasi'][$i],
                                $param['kode_parent']));

      if ($query0->row('count') == '1') {
        $status = "used";
        return false;
      }

      if ($param['kode_organisasi'][$i] != $param['kode_hidden'][$i]) {
        $todelete = $param['kode_hidden'][$i];
      }else{
        $todelete = $param['kode_organisasi'][$i];
      }

      $where = "";
      if ($param['kode_parent'] == "") {
        $where = " AND kode_parent =  '".$param['kode_parent']."'";
      }

      $query2 = $this->db->query("DELETE FROM payroll.master_kelompok_organisasi 
                                  WHERE kelompok_organisasi = ?
                                  AND kode_organisasi = ?".$where,
                                  array($param['kelompok_organisasi'],
                                  $todelete));

      $query3 = $this->db->query("INSERT INTO payroll.master_kelompok_organisasi
                                      VALUES (?,?,?,?,'2',?,?)",
                                      array($param['kelompok_organisasi'],
                                      $param['kode_organisasi'][$i],
                                      $param['nama_organisasi'][$i],
                                      $param['kode_parent'],
                                      'now()',
                                      $param['lokasi'.$i]));

      $container = $param['kode_organisasi'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : setup kelompok organisasi | '.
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

  public function update_kelompok_organisasi($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode_organisasi']) ; $i++){
      $query1 = $this->db->query("UPDATE payroll.master_kelompok_organisasi 
                              SET flag = '1'
                              WHERE kelompok_organisasi = ?
                              AND kode_parent = ?
                              AND kode_organisasi = ?",
                              array($param['kelompok_organisasi'],
                              $param['kode_parent'],
                              $param['kode_organisasi'][$i]));

      $container = $param['kode_organisasi'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'batal-simpan : setup kelompok organisasi | '.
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

  public function hapus_kelompok_organisasi($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode_organisasi']) ; $i++){
      $query1 = $this->db->query("DELETE FROM payroll.master_kelompok_organisasi
                                WHERE kelompok_organisasi = ?
                                AND kode_parent = ?
                                AND kode_organisasi = ?",
                                array($param['kelompok_organisasi'],
                                $param['kode_parent'],
                                $param['kode_organisasi'][$i]));

      $container = $param['kode_organisasi'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'delete : setup kelompok organisasi | '.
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

  /*pragma mark kelompok pelanggaran*/
  public function list_kelompok_pelanggaran(){
      $query = $this->db->query("SELECT * FROM payroll.master_kelompok_pelanggaran 
                                ORDER BY kode_pelanggaran");

      return $query->result();
  }

  public function proses_kelompok_pelanggaran($param,&$status){
    $this->db->trans_start();

    $arrs=array_count_values($param['kode_pelanggaran']);
    foreach ($arrs as $key) {
      if ($key > '1') {
        $status="data-double";
        return false;
      }
    }

    $query1 = $this->db->query("DELETE FROM payroll.master_kelompok_pelanggaran");

    for($i = 0; $i<count($param['kode_pelanggaran']) ; $i++){
      $query2 = $this->db->query("INSERT INTO payroll.master_kelompok_pelanggaran
                                      VALUES (?,?,'2')",
                                      array($param['kode_pelanggaran'][$i],
                                      $param['nama_pelanggaran'][$i]));

      $container = $param['kode_pelanggaran'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : setup kelompok pelanggaran | '.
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

  public function insert_kelompok_pelanggaran($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode_pelanggaran']) ; $i++){

      if ($param['kode_pelanggaran'][$i] != $param['kode_hidden'][$i]) {
        $todelete = $param['kode_hidden'][$i];
      }else{
        $todelete = $param['kode_pelanggaran'][$i];
      }

      $query2 = $this->db->query("DELETE FROM payroll.master_kelompok_pelanggaran 
                                  WHERE kode_pelanggaran = ?",
                                  array($todelete));

      $query3 = $this->db->query("INSERT INTO payroll.master_kelompok_pelanggaran
                                      VALUES (?,?,'2')",
                                      array($param['kode_pelanggaran'][$i],
                                      $param['nama_pelanggaran'][$i]));

      $container = $param['kode_pelanggaran'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : setup kelompok pelanggaran | '.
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

  public function update_kelompok_pelanggaran($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode_pelanggaran']) ; $i++){
      $query1 = $this->db->query("UPDATE payroll.master_kelompok_pelanggaran 
                              SET flag = '1'
                              WHERE kode_pelanggaran = ?",
                              array($param['kode_pelanggaran'][$i]));

      $container = $param['kode_pelanggaran'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'batal-simpan : setup kelompok pelanggaran | '.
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

  public function hapus_kelompok_pelanggaran($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode_pelanggaran']) ; $i++){
      $query1 = $this->db->query("DELETE FROM payroll.master_kelompok_pelanggaran
                                WHERE kode_pelanggaran = ?",
                                array($param['kode_pelanggaran'][$i]));

      $container = $param['kode_pelanggaran'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'delete : setup kelompok pelanggaran | '.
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


  /*pragma mark jenis sanksi*/
  public function list_jenis_sanksi(){
      $query = $this->db->query("SELECT * FROM payroll.master_jenis_sanksi 
                                ORDER BY kode_sanksi");

      return $query->result();
  }

  public function proses_jenis_sanksi($param,&$status){
    $this->db->trans_start();

    $arrs=array_count_values($param['kode_sanksi']);
    foreach ($arrs as $key) {
      if ($key > '1') {
        $status="data-double";
        return false;
      }
    }

    $query1 = $this->db->query("DELETE FROM payroll.master_jenis_sanksi");

    for($i = 0; $i<count($param['kode_sanksi']) ; $i++){
      $query2 = $this->db->query("INSERT INTO payroll.master_jenis_sanksi
                                      VALUES (?,?,?,'2')",
                                      array($param['kode_sanksi'][$i],
                                      $param['nama_sanksi'][$i],
                                      $param['bulan'][$i]));

      $container = $param['kode_sanksi'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : setup jenis sanksi | '.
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

  public function insert_jenis_sanksi($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode_sanksi']) ; $i++){

      if ($param['kode_sanksi'][$i] != $param['kode_hidden'][$i]) {
        $todelete = $param['kode_hidden'][$i];
      }else{
        $todelete = $param['kode_sanksi'][$i];
      }

      $query2 = $this->db->query("DELETE FROM payroll.master_jenis_sanksi 
                                  WHERE kode_sanksi = ?",
                                  array($todelete));

      $query3 = $this->db->query("INSERT INTO payroll.master_jenis_sanksi
                                      VALUES (?,?,?,'2')",
                                      array($param['kode_sanksi'][$i],
                                      $param['nama_sanksi'][$i],
                                      $param['bulan'][$i]));

      $container = $param['kode_sanksi'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : setup jenis sanksi | '.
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

  public function update_jenis_sanksi($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode_sanksi']) ; $i++){
      $query1 = $this->db->query("UPDATE payroll.master_jenis_sanksi 
                              SET flag = '1'
                              WHERE kode_sanksi = ?",
                              array($param['kode_sanksi'][$i]));

      $container = $param['kode_sanksi'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'batal-simpan : setup jenis sanksi | '.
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

  public function hapus_jenis_sanksi($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode_sanksi']) ; $i++){
      $query1 = $this->db->query("DELETE FROM payroll.master_jenis_sanksi
                                WHERE kode_sanksi = ?",
                                array($param['kode_sanksi'][$i]));

      $container = $param['kode_sanksi'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'delete : setup jenis sanksi | '.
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


  /*pragma mark trans sp*/
  public function record_count_sp($filter) {
    $where = "";
      if ($filter['search'] != ""){
        $where .= " AND upper(no_surat) like '%".$filter['search'] ."%'";             
      }

      if ($filter['date'] == "") {
        $filter['date'] = date('Y-m-d');
      }

      $query =  $this->db->query("SELECT * 
                                  FROM payroll.transaksi_surat_peringatan 
                                  WHERE 1=1 ".$where);
      return $query->num_rows();
  }

  public function fetch_data_sp($limit, $offset, $filter) {
    $where = "";
    if ($filter['search'] != ""){
      $where .= " AND upper(no_surat) like '%".$filter['search'] ."%'";             
    }

    if ($filter['date'] == "") {
      $filter['date'] = date('Y-m-d');
    }

    $query =  $this->db->query("SELECT 
                                kode_pt,
                                no_surat,
                                to_char(tgl_surat,'DD/MM/YYYY') as tgl_surat,
                                npk 
                                FROM payroll.transaksi_surat_peringatan 
                                WHERE 1=1 ".$where.
                                "ORDER BY no_surat limit ".$limit." offset ".$offset);
    return $query->result() ;
  }

  public function get_gaji_detail($no_ba) {
    $query =  $this->db->query("SELECT 
                                no_ba
                                FROM payroll.gaji_detail 
                                WHERE no_ba='".$no_ba."'
                                union
                                SELECT 
                                no_ba
                                FROM payroll.gaji_detail_bulanan 
                                WHERE no_ba='".$no_ba."'");
    return $query->result() ;
  }

  public function list_sp($param){
    $query = $this->db->query("SELECT no_surat FROM payroll.transaksi_surat_peringatan 
                              WHERE kode_pt = '".$param['kode_pt']."'
                              ORDER BY no_surat");

    return $query->result();
  }

  public function model_last_sp($param){
    $this->db->trans_start();
    $query = $this->db->query("SELECT (CASE WHEN (trim(substring(no_surat from 21 for 3)) IS NULL OR trim(substring(no_surat from 21 for 3)) = ' ') 
                              THEN '0' ELSE trim(substring(no_surat from 21 for 3)) END) AS no_akhir
                              FROM payroll.transaksi_surat_peringatan
                              WHERE trim(substring(no_surat from 15 for 5)) = '".$param['kode_pt']."'
                              AND trim(substring(no_surat from 9 for 5)) = 'SP-ST'
                              AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_surat from 4 for 4)) IS NULL OR trim(substring(no_surat from 4 for 4)) = '') 
                                  THEN '0' ELSE trim(substring(no_surat from 4 for 4)) 
                                  END) ,'0') as integer) = date_part('year', now())
                              AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_surat from 1 for 2)) IS NULL OR trim(substring(no_surat from 1 for 2)) = '') 
                                  THEN '0' ELSE trim(substring(no_surat from 1 for 2)) 
                                  END) ,'0') as integer) = date_part('month', now())
                              GROUP by no_surat ORDER BY no_surat desc LIMIT 1");
    $this->db->trans_complete();
    return $query->result();
  }

  public function npk_detail($param){
    $query = $this->db->query("SELECT mb.kode_dept, 
                                mb.bagian
                                FROM payroll.master_biodata mb
                                WHERE kode_pt  = '".$param['kode_pt']."'");
    return $query->result();
  }


  public function proses_sp($param,&$status){
    $this->db->trans_start();
    $query1 = $this->db->query("DELETE FROM payroll.transaksi_surat_peringatan
                                WHERE kode_pt = '".$param['kode_pt']."' 
                                AND no_surat = '".$param['kode_surat']."'");

    $query2 = $this->db->query("INSERT INTO payroll.transaksi_surat_peringatan
                                VALUES (?,?,?,?,?,?,?,?,?,?,?)",
                                array($param['kode_pt'],
                                $param['kode_surat'],
                                $param['kode_npk1'],
                                $param['kode_npk2'],
                                $param['tgl_surat'],
                                $param['tgl_bapp'],
                                $param['kode_sanksi'],
                                $param['kode_pelanggaran'],
                                $param['keterangan'],
                                $param['kode_status'],
                                '2'));

    $container = $param['kode_surat'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'insert : transaksi surat peringatan | '.
    'data : '.$container;
    $this->master->log($string);
    //insert authorisasi
    $data['site'] = $param['kode_pt'];
    $data['modul'] = 'Surat Peringatan';
    $data['no_transaksi']  =$param['kode_surat'];
    $data['url_doc'] = 'payroll/cetak_sp/'.str_replace('/','_',$param['kode_surat']).'/report';
    $data['table'] = 'payroll.transaksi_surat_peringatan';
    $data['field'] = 'no_surat';

    $tingkat=1;
    $this->db->query("delete from approval where no_transaksi='".$param['kode_surat']."'");
    if(trim($param['kode_npk2']) !=''){
      $data['no_npk']=$param['kode_npk2'];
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


  public function update_sp($param,&$status){
    $this->db->trans_start();

    $query1 = $this->db->query("UPDATE payroll.transaksi_surat_peringatan 
                              SET flag = '1'
                              WHERE no_surat = ?",
                              array($param['kode_surat']));
    //delete approval
    $this->tool_model->delete_approval($param['kode_surat']);
    //end delete approval
    $container = $param['kode_surat'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'batal-simpan : transaksi surat peringatan | '.
    'data : '.$container;
    $this->master->log($string);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function delete_sp($param,&$status){
    $this->db->trans_start();

    $query1 = $this->db->query("DELETE FROM payroll.transaksi_surat_peringatan
                                WHERE no_surat = ?",
                                array($param['kode_surat']));

    $container = $param['kode_surat'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'delete : transaksi surat peringatan | '.
    'data : '.$container;
    $this->master->log($string);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function detail_sp($param) {
    $no_transaksi = str_replace('_','/',$param['no_transaksi']);
    $query =  $this->db->query("SELECT a.kode_pt,
                              a.npk as kode_npk1,
                              a.npk_pemberi as kode_npk2,
                              to_char(a.tgl_surat,'DD/MM/YYYY') as tgl_surat,
                              to_char(a.tgl_bapp,'DD/MM/YYYY') as tgl_bapp,
                              to_char(current_date,'DD Mon YYYY') as tgl_sekarang,
                              a.jenis_sanksi,
                              a.jenis_pelanggaran,
                              a.perhatian,
                              a.status,
                              a.flag,
                              c.nama as nama1,
                              d.nama as nama2,
                              e.nama_sanksi,
                              f.nama_pelanggaran,
                              c.kode_dept,
                              c.bagian,
                              d.bagian as bagian2,
                              b.alamat_1,
                              b.alamat_2,
                              b.telpon,
                              a.no_surat,
                              e.bln,
                              CASE 
                                WHEN a.kode_pt = '10111'
                                THEN b.nama_pt
                                ELSE 
                                  concat((SELECT nama_pt 
                                  FROM accounting.tperusahaan
                                  WHERE kode_pt = (substring(a.kode_pt from 0 for 4)||'00')
                                  LIMIT 1 ),b.nama_pt)
                              END as nama_pt,
                              mo1.nama_organisasi as nama_direktorat,
                              mo2.nama_organisasi as nama_divisi,
                              mo3.nama_organisasi as nama_departemen,
                              mo4.nama_organisasi as nama_bagian,   
                                  q.id_approval as id_approval1,
                                  to_char(q.tgl_approval,'DD/MM/YYYY') as tgl_approval1
                              FROM payroll.transaksi_surat_peringatan a
                              LEFT JOIN accounting.tperusahaan b ON a.kode_pt = b.kode_pt
                              LEFT JOIN payroll.master_biodata c ON a.kode_pt = c.kode_pt AND a.npk = c.no_npk
                              LEFT JOIN payroll.master_biodata d ON a.kode_pt = d.kode_pt AND a.npk_pemberi = d.no_npk
                              LEFT JOIN payroll.master_jenis_sanksi e ON a.jenis_sanksi  =  e.kode_sanksi
                              LEFT JOIN payroll.master_kelompok_pelanggaran f ON a.jenis_pelanggaran = f.kode_pelanggaran
                              LEFT JOIN payroll.master_kelompok_organisasi mo1 ON c.direktorat = mo1.kode_organisasi AND mo1.kelompok_organisasi = '1'
                              LEFT JOIN payroll.master_kelompok_organisasi mo2 ON c.divisi = mo2.kode_organisasi AND mo2.kelompok_organisasi = '2'
                              LEFT JOIN (select kode_organisasi,nama_organisasi from payroll.master_kelompok_organisasi where kelompok_organisasi='3' GROUP BY nama_organisasi,kode_organisasi) mo3 ON c.kode_dept = mo3.kode_organisasi 
                              LEFT JOIN payroll.master_kelompok_organisasi mo4 ON c.kode_bagian = mo4.kode_organisasi AND mo4.kelompok_organisasi = '4'

                              left join approval q on q.no_transaksi=a.no_surat and q.no_npk=a.npk_pemberi
                              WHERE no_surat = '".$param['no_transaksi']."'");

    return $query->result() ;
  }

  public function report_sp($param) {
    $where = "";
    if ($param['kode_sk'] != "") {
      $where .= " AND a.no_surat = '".$param['kode_sk']."'";
    }

    if ($param['kode_npk1'] != "") {
      $where .= " AND a.npk = '".$param['kode_npk1']."'";
    }

    if ($param['kode_sanksi'] != "") {
      $where .= " AND a.jenis_sanksi = '".$param['kode_sanksi']."'";
    }

    if ($param['kode_pelanggaran'] != "") {
      $where .= " AND a.jenis_pelanggaran = '".$param['kode_pelanggaran']."'";
    }

    if ($param['periode1'] != "" && $param['periode2'] != "") {
      $where .= " AND a.tgl_surat BETWEEN '".$param['periode1']."' AND '".$param['periode2']."'";
    }

    if ($param['kode_kelompok1'] != "") {
      $where .= " AND a.kode_direktorat = '".$param['kode_kelompok1']."'";
    }

    if ($param['kode_kelompok2'] != "") {
      $where .= " AND a.kode_divisi = '".$param['kode_kelompok2']."'";
    }

    if ($param['kode_kelompok3'] != "") {
      $where .= " AND a.kode_departemen = '".$param['kode_kelompok3']."'";
    }

    if ($param['kode_kelompok4'] != "") {
      $where .= " AND a.kode_bagian = '".$param['kode_kelompok4']."'";
    }

    if ($param['nama_jabatan'] != "") {
      $where .= " AND a.kode_jabatan = '".$param['nama_jabatan']."'";
    }

    if ($param['tipe'] != 'report#') {
      $where .= " AND (a.tgl_bapp + interval '1 month' * e.bln) >= current_date";
    }

    $query =  $this->db->query("SELECT a.kode_pt,
                              a.npk as kode_npk1,
                              a.npk_pemberi as kode_npk2,
                              to_char(a.tgl_surat,'DD/MM/YYYY') as tgl_surat,
                              to_char(a.tgl_bapp,'DD/MM/YYYY') as tgl_bapp,
                              to_char(current_date,'DD Mon YYYY') as tgl_sekarang,
                              a.jenis_sanksi,
                              a.jenis_pelanggaran,
                              a.perhatian,
                              a.status,
                              a.flag,
                              c.nama as nama1,
                              d.nama as nama2,
                              e.nama_sanksi,
                              f.nama_pelanggaran,
                              c.kode_dept,
                              c.bagian,
                              d.bagian as bagian2,
                              b.alamat_1,
                              b.alamat_2,
                              b.telpon,
                              a.no_surat,
                              e.bln,
                              CASE 
                                WHEN a.kode_pt = '10111'
                                THEN b.nama_pt
                                ELSE 
                                  concat((SELECT nama_pt 
                                  FROM accounting.tperusahaan
                                  WHERE kode_pt = (substring(a.kode_pt from 0 for 4)||'00')
                                  LIMIT 1 ),b.nama_pt)
                              END as nama_pt,
                              mo1.nama_organisasi as nama_direktorat,
                              mo2.nama_organisasi as nama_divisi,
                              mo3.nama_organisasi as nama_departemen,
                              mo4.nama_organisasi as nama_bagian,
                              c.bagian as nama_jabatan
                              FROM payroll.transaksi_surat_peringatan a
                              LEFT JOIN accounting.tperusahaan b ON a.kode_pt = b.kode_pt
                              LEFT JOIN payroll.master_biodata c ON a.kode_pt = c.kode_pt AND a.npk = c.no_npk
                              LEFT JOIN payroll.master_biodata d ON a.kode_pt = d.kode_pt AND a.npk_pemberi = d.no_npk
                              LEFT JOIN payroll.master_jenis_sanksi e ON a.jenis_sanksi  =  e.kode_sanksi
                              LEFT JOIN payroll.master_kelompok_pelanggaran f ON a.jenis_pelanggaran = f.kode_pelanggaran
                              LEFT JOIN payroll.master_kelompok_organisasi mo1 ON c.direktorat = mo1.kode_organisasi AND mo1.kelompok_organisasi = '1'
                              LEFT JOIN payroll.master_kelompok_organisasi mo2 ON c.divisi = mo2.kode_organisasi AND mo2.kelompok_organisasi = '2'
                              LEFT JOIN (select kode_organisasi,nama_organisasi from payroll.master_kelompok_organisasi where kelompok_organisasi='3' GROUP BY nama_organisasi,kode_organisasi) mo3 ON c.kode_dept = mo3.kode_organisasi 
                              LEFT JOIN payroll.master_kelompok_organisasi mo4 ON c.kode_bagian = mo4.kode_organisasi AND mo4.kelompok_organisasi = '4'
                              WHERE 1=1 ".$where);


    return $query->result() ;
  }

  public function gajidetail_bynoba_pp($noba){

      $sql = $this->db->query("select status_gaji,kode_pt from payroll.gaji_heading where no_ba='".$noba."'");
      $row = $sql->result();
      $status_gaji = $row[0]->status_gaji;
      $kode_pt = $row[0]->kode_pt;
      $inti = (int)$kode_pt - 1;
      $plasma = (int)$kode_pt + 1;
      if ($status_gaji == '1'){
        $query = $this->db->query("select  '-' as bulan_tanam,'-' as tahun_tanam, 'null' as periode_panen,'-' as kode_blok,'-' as tm,'1' as status_gaji,'-' as  kode_activity,
                                    c.nama_perkiraan as nama_pekerjaan ,b.sts as status_perkiraan,b.kode_perkiraan,
                                    coalesce(sum(a.gaji_pokok + a.t_jabatan + a.t_makan + a.lembur + a.t_lain + a. t_transport - a.p_pinjaman - a.p_sp - a.p_kop - a.p_makan - a.p_lain),0) as total
                                    from payroll.gaji_detail_bulanan a
                                    left join accounting.setup_otomatis_jurnal b on a.kode_pt = b.kode_pt and b.kode_transaksi='007' and b.kel='1'
                                    left join accounting.setup_kode_perkiraan c on a.kode_pt=c.kode_pt and b.kode_perkiraan=c.kode_perkiraan
                                    where a.no_ba='".$noba."'
                                    group by c.nama_perkiraan,b.sts,b.kode_perkiraan
                                    union
                                    select  '-' as bulan_tanam,'-' as tahun_tanam, 'null' as periode_panen,'-' as kode_blok,'-' as tm,'1' as status_gaji,'-' as  kode_activity,
                                    c.nama_perkiraan as nama_pekerjaan ,b.sts as status_perkiraan,b.kode_perkiraan,
                                    coalesce(sum(a.t_jkk_prs + a.t_jkm_prs + a.t_jht_prs + a.t_jks_prs + a.t_jp_prs),0) as total
                                    from payroll.gaji_detail_bulanan a
                                    left join accounting.setup_otomatis_jurnal b on a.kode_pt = b.kode_pt and b.kode_transaksi='007' and b.kel='2'
                                    left join accounting.setup_kode_perkiraan c on a.kode_pt=c.kode_pt and b.kode_perkiraan=c.kode_perkiraan
                                    where a.no_ba='".$noba."'
                                    group by c.nama_perkiraan,b.sts,b.kode_perkiraan
                                    union
                                    select  '-' as bulan_tanam,'-' as tahun_tanam, 'null' as periode_panen,'-' as kode_blok,'-' as tm,'1' as status_gaji,'-' as  kode_activity,
                                    c.nama_perkiraan as nama_pekerjaan ,b.sts as status_perkiraan,b.kode_perkiraan,
                                    coalesce(sum(a.t_jkk_prs + a.t_jkm_prs + a.t_jht_prs + a.t_jks_prs + a.t_jp_prs + a.p_jks_kry + a.p_jht_kry + a.p_jp_kry),0) as total
                                    from payroll.gaji_detail_bulanan a
                                    left join accounting.setup_otomatis_jurnal b on a.kode_pt = b.kode_pt and b.kode_transaksi='007' and b.kel='3'
                                    left join accounting.setup_kode_perkiraan c on a.kode_pt=c.kode_pt and b.kode_perkiraan=c.kode_perkiraan
                                    where a.no_ba='".$noba."'
                                    group by c.nama_perkiraan,b.sts,b.kode_perkiraan
                                    order by status_perkiraan");

      }else{

        //ciri apakah input desktop atau web
        $query = $this->db->query("select tgl_ba from payroll.gaji_heading where no_ba = '".$noba."' and tgl_ba > now() ");

        //apabila dibuat didesktop karena belum posting harian
        if($query->num_rows() == 0){
          $leftjoin="left join accounting.setup_kode_activity b on a.kode_pt=b.kode_pt and a.kode_activity=b.kode_activity";
          
        }else{
          //apabila dibuat diweb
          $leftjoin="left join accounting.setup_otomatis_jurnal b on a.kode_pt = b.kode_pt and b.kode_transaksi='012'";
        }

        // master biodata masih ngaco, potongan bpjs masih pada d isi padahal ga dapet
         //  $query = $this->db->query("select a.bulan_tanam,a.tahun_tanam,to_char(a.periode_panen,'DD/MM/YYYY') as periode_panen,a.kode_blok ,a.tm,
         //                            sum(a.t_makan + a.nilai_hk + a.premi + a.lembur + a.puding+a.t_transport + a.t_jabatan - a.pinalti) as total ,
         //                              '-' as nama_aktifitas,'D' as status_perkiraan,a.kode_perkiraan,c.nama_perkiraan as nama_pekerjaan,a.kode_activity as kode_activity
         //                              from payroll.gaji_detail a
         //                              ".$leftjoin."
         //                              left join accounting.setup_kode_perkiraan c on a.kode_pt=c.kode_pt and b.kode_perkiraan=c.kode_perkiraan
         //                              where a.no_ba='".$noba."'
         //                              group by a.bulan_tanam,a.tahun_tanam,a.periode_panen,a.kode_blok ,a.tm,a.kode_perkiraan,c.nama_perkiraan,a.kode_activity
         //                              union
         //                              select '-' as bulan_tanam,'-' as tahun_tanam,'' as periode_penen,'-' as kode_blok,'-' as tm,sum(a.t_jkk_prs + a.t_jkm_prs + a.t_jht_prs + a.t_jks_prs) as total,'-' as nama_aktifitas,
         //                              b.sts as status_perkiraan,b.kode_perkiraan,c.nama_perkiraan  as nama_pekerjaan,'-' as  kode_activity
         //                              from payroll.gaji_detail_bulanan a
         //                              left join accounting.setup_otomatis_jurnal b on a.kode_pt = b.kode_pt and b.kode_transaksi='008' and b.kel='1'
         //                              left join accounting.setup_kode_perkiraan c on a.kode_pt=c.kode_pt and b.kode_perkiraan=c.kode_perkiraan
         //                              where a.no_ba='".$noba."'
         //                              group by b.sts,b.kode_perkiraan,c.nama_perkiraan
         //                              union
         //                              select '-' as bulan_tanam,'-' as tahun_tanam,'' as periode_penen,'-' as kode_blok,'-' as tm,sum(a.p_jkk_prs + a.p_jkm_prs + a.p_jht_prs + a.p_jks_prs + a.p_jks_kry + a.p_jht_kry) as total,'-' as nama_aktifitas,b.sts as status_perkiraan,
         //                              b.kode_perkiraan,c.nama_perkiraan as nama_pekerjaan,'-' as  kode_activity
         //                              from payroll.gaji_detail_bulanan a
         //                              left join accounting.setup_otomatis_jurnal b on a.kode_pt = b.kode_pt and b.kode_transaksi='008' and b.kel='2'
         //                              left join accounting.setup_kode_perkiraan c on a.kode_pt=c.kode_pt and b.kode_perkiraan=c.kode_perkiraan
         //                              where a.no_ba='".$noba."'
         //                              group by b.sts,b.kode_perkiraan,c.nama_perkiraan

         // order by status_perkiraan,kode_perkiraan");periode_panen

          $query = $this->db->query(" select '1'             AS index2,'-' as bulan_tanam,'-' as tahun_tanam,'' as periode_panen,'-' as kode_blok,'-' as tm,
                                      round(Sum( 
                                                 case when (a.kode_pt = a.kode_pt_bio) then
                                                    (coalesce(a.t_jkk_prs,0) + coalesce(a.t_jkm_prs,0) + coalesce(a.t_jht_prs,0) + coalesce(a.t_jks_prs,0) + coalesce(a.t_jp_prs,0))
                                                 ELSE
                                                    0
                                                end)) as total,

                                      '-' as nama_aktifitas,
                                      b.sts as status_perkiraan,b.kode_perkiraan,c.nama_perkiraan  as nama_pekerjaan,'-' as  kode_activity
                                      from payroll.gaji_detail_bulanan a
                                      left join accounting.setup_otomatis_jurnal b on a.kode_pt = b.kode_pt and b.kode_transaksi='008' and b.kel='1'
                                      left join accounting.setup_kode_perkiraan c on a.kode_pt=c.kode_pt and b.kode_perkiraan=c.kode_perkiraan
                                      LEFT JOIN payroll.master_biodata d 
                                        ON d.no_npk = a.no_npk 
                                           AND ( d.kode_pt = a.kode_pt 
                                                  OR d.kode_pt = '".$inti."' 
                                                  OR d.kode_pt = '".$plasma."' )  
                                      where a.no_ba='".$noba."'
                                      group by b.sts,b.kode_perkiraan,c.nama_perkiraan
                                      union
                                      select '2'              AS index2,'-' as bulan_tanam,'-' as tahun_tanam,'' as periode_panen,'-' as kode_blok,'-' as tm,
                                      round(Sum( 
                                                 case when (a.kode_pt = a.kode_pt_bio) then
                                                    (coalesce(a.t_jkk_prs,0) + coalesce(a.t_jkm_prs,0) + coalesce(a.t_jht_prs,0) + coalesce(a.t_jks_prs,0) + coalesce(a.t_jp_prs,0) + coalesce(a.p_jks_kry,0) + coalesce(a.p_jht_kry,0) + coalesce(a.p_jp_kry,0)   )
                                                 ELSE
                                                    0
                                                end)) as total,
                                      '-' as nama_aktifitas,b.sts as status_perkiraan,
                                      b.kode_perkiraan,c.nama_perkiraan as nama_pekerjaan,'-' as  kode_activity
                                      from payroll.gaji_detail_bulanan a
                                      left join accounting.setup_otomatis_jurnal b on a.kode_pt = b.kode_pt and b.kode_transaksi='008' and b.kel='2'
                                      left join accounting.setup_kode_perkiraan c on a.kode_pt=c.kode_pt and b.kode_perkiraan=c.kode_perkiraan
                                      LEFT JOIN payroll.master_biodata d 
                                        ON d.no_npk = a.no_npk 
                                           AND ( d.kode_pt = a.kode_pt 
                                                  OR d.kode_pt = '".$inti."' 
                                                  OR d.kode_pt = '".$plasma."' )  
                                      where a.no_ba='".$noba."'
                                      group by b.sts,b.kode_perkiraan,c.nama_perkiraan
                                         union
                                        select '3'              AS index2,'-' as bulan_tanam,'-' as tahun_tanam,'' as periode_panen,'-' as kode_blok,'-' as tm,round(sum(a.p_makan)) as total,
                                        '-' as nama_aktifitas,'K' as status_perkiraan,
                                         b.kode_perkiraan,c.nama_perkiraan as nama_pekerjaan,'-' as  kode_activity
                                         from payroll.gaji_detail_bulanan a
                                         left join accounting.setup_otomatis_jurnal b on a.kode_pt = b.kode_pt and b.kode_transaksi='008' and b.kel='3'
                                         left join accounting.setup_kode_perkiraan c on a.kode_pt=c.kode_pt and b.kode_perkiraan=c.kode_perkiraan
                                         where a.no_ba='".$noba."'
                                         group by b.sts,b.kode_perkiraan,c.nama_perkiraan
                                         
                                         union
                                         select '5'              AS index2,'-' as bulan_tanam,'-' as tahun_tanam,'' as periode_panen,'-' as kode_blok,'-' as tm,round(sum(a.p_pinjaman)) as total,
                                         '-' as nama_aktifitas,'K' as status_perkiraan,
                                         b.kode_perkiraan,c.nama_perkiraan as nama_pekerjaan,'-' as  kode_activity
                                         from payroll.gaji_detail_bulanan a
                                         left join accounting.setup_otomatis_jurnal b on a.kode_pt = b.kode_pt and b.kode_transaksi='008' and b.kel='5'
                                         left join accounting.setup_kode_perkiraan c on a.kode_pt=c.kode_pt and b.kode_perkiraan=c.kode_perkiraan
                                         where a.no_ba='".$noba."'
                                         group by b.sts,b.kode_perkiraan,c.nama_perkiraan
                                         union
                                      select '6'              AS index2,a.bulan_tanam,a.tahun_tanam,to_char(a.periode_panen,'DD/MM/YYYY') as periode_panen,a.kode_blok ,a.tm,
                                      round(sum(a.t_makan + a.nilai_hk + a.premi + a.lembur + a.puding+a.t_transport + a.t_jabatan - a.pinalti)) as total ,
                                        '-' as nama_aktifitas,'D' as status_perkiraan,a.kode_perkiraan,c.nama_perkiraan as nama_pekerjaan,a.kode_activity as kode_activity
                                        from payroll.gaji_detail a
                                        ".$leftjoin."
                                        left join accounting.setup_kode_perkiraan c on a.kode_pt=c.kode_pt and b.kode_perkiraan=c.kode_perkiraan
                                        where a.no_ba='".$noba."'
                                        group by a.bulan_tanam,a.tahun_tanam,a.periode_panen,a.kode_blok ,a.tm,a.kode_perkiraan,c.nama_perkiraan,a.kode_activity
                                        order by index2
                                        
                                         ");
      }
    
        return $query->result();
    }


    /*pragma mark report absensi*/
    public function report_absensi($param) {
    $where = "";


    $inti = (int)$param['kode_pt']-1;
    $plasma = (int)$param['kode_pt']+1;


    if ($param['kode_pt'] != "") {
      $where .= " AND a.kode_pt = '".$param['kode_pt']."'";
    }
    if ($param['kode_npk1'] != "") {
      $where .= " AND a.npk_mandor = '".$param['kode_npk1']."'";
    }

     if ($param['kode_npk2'] != "") {
      $where .= " AND a.no_npk = '".$param['kode_npk2']."'";
    }

    if ($param['bulan'] != "") {
      $where .= " AND date_part('month', a.tgl_register) = '".$param['bulan']."'";
    }

    if ($param['tahun'] != "") {
      $where .= " AND date_part('year', a.tgl_register) = '".$param['tahun']."'";
    }

    if ($param['kode_kelompok1'] != "") {
      $where .= " AND c.direktorat = '".$param['kode_kelompok1']."'";
    }

    if ($param['kode_kelompok2'] != "") {
      $where .= " AND c.divisi = '".$param['kode_kelompok2']."'";
    }

    if ($param['kode_kelompok3'] != "") {
      $where .= " AND c.kode_dept = '".$param['kode_kelompok3']."'";
    }

    if ($param['kode_kelompok4'] != "") {
      $where .= " AND c.kode_bagian = '".$param['kode_kelompok4']."'";
    }

    if ($param['nama_jabatan'] != "") {
      $where .= " AND c.kode_jabatan = '".$param['nama_jabatan']."'";
    }

    $from = ' payroll.transaksi_aktifitas_detail a';
    if ($param['status'] == '1') {
      $from = ' payroll.transaksi_aktifitas_detail_bulanan a';
    }

    $query =  $this->db->query("SELECT a.kode_pt,
                              CASE 
                                WHEN a.kode_pt = '10111'
                                THEN b.nama_pt
                                ELSE 
                                  concat((SELECT nama_pt 
                                  FROM accounting.tperusahaan
                                  WHERE kode_pt = (substring(a.kode_pt from 0 for 4)||'00')
                                  LIMIT 1 ),b.nama_pt)
                              END as nama_pt,
                              a.no_npk,
                              c.nama,
                              a.kode_absen,
                              (CASE 
                                WHEN a.kode_absen = 'C' THEN 'CUTI'
                                WHEN a.kode_absen = 'H1' THEN 'HAID'
                                WHEN a.kode_absen = 'H2' THEN 'CUTI HAMIL'
                                WHEN a.kode_absen = 'K' THEN 'KERJA/HADIR'
                                WHEN a.kode_absen = 'M' THEN 'MANGKIR' 
                                WHEN a.kode_absen = 'P1' THEN 'IZIN URUSAN PRIBADI'
                                WHEN a.kode_absen = 'P2' THEN 'IZIN URUSAN SOSIAL'
                                WHEN a.kode_absen = 'P3' THEN 'IZIN URUSAN PEMERINTAH'
                                WHEN a.kode_absen = 'S1' THEN 'SAKIT DIRAWAT DI KEBUN'
                                WHEN a.kode_absen = 'S2' THEN 'SAKIT DIRAWAT DI RS'
                                WHEN a.kode_absen = 'DL' THEN 'DINAS LUAR'    
                                ELSE 'PENSIUN'
                              END) AS nama_absen,
                              to_char(a.jam_masuk,'HH24') as jam_masuk,
                              to_char(a.jam_keluar,'HH24') as jam_keluar,
                              to_char(a.jam_masuk,'MI') as menit_masuk,
                              to_char(a.jam_keluar,'MI') as menit_keluar,
                              a.tgl_register,
                              to_char(a.tgl_register,'DD/MM/YYYY') as tgl,
                              mo1.nama_organisasi as nama_direktorat,
                              mo2.nama_organisasi as nama_divisi,
                              mo3.nama_organisasi as nama_departemen,
                              mo4.nama_organisasi as nama_bagian,
                              c.bagian as nama_jabatan,
                              coalesce(a.lembur,0) as lembur
                              FROM ".$from."
                              LEFT JOIN accounting.tperusahaan b ON a.kode_pt = b.kode_pt 
                              LEFT JOIN payroll.master_biodata c ON (a.kode_pt = c.kode_pt or c.kode_pt = '".$inti."' or c.kode_pt = '".$plasma."') AND a.no_npk = c.no_npk
                              LEFT JOIN payroll.master_kelompok_organisasi mo1 ON c.direktorat = mo1.kode_organisasi AND mo1.kelompok_organisasi = '1'
                              LEFT JOIN payroll.master_kelompok_organisasi mo2 ON c.divisi = mo2.kode_organisasi AND mo2.kelompok_organisasi = '2'
                              LEFT JOIN (select kode_organisasi,nama_organisasi from payroll.master_kelompok_organisasi where kelompok_organisasi='3' GROUP BY nama_organisasi,kode_organisasi) mo3 ON c.kode_dept = mo3.kode_organisasi 
                              LEFT JOIN payroll.master_kelompok_organisasi mo4 ON c.kode_bagian = mo4.kode_organisasi AND mo4.kelompok_organisasi = '4'
                              WHERE 1=1 ".$where."
                              ORDER BY a.tgl_register");


    return $query->result() ;
  }


  public function pajak_bulanan($lokasi,$site,$periodeAwal,$periodeAkhir,$noba,$tgl_ba,$tipe,$npkPajak='',$pt_mutasi='',$lokasi_mutasi=''){

    $this->db->trans_start();
    // ambil bulan tahun pajak
        
    $bulan = substr($periodeAkhir, 3,2);
    $tahun = substr($periodeAkhir, 6,4);
    //end ambil bulan tahun pajak

    //set penerima pajak 
    $sitx = $this->db->query("select no_npk from payroll.gaji_detail_bulanan where no_ba='".$noba."'");

    foreach ($sitx->result() as $sitmen) {
      $fk = $this->db->query("select no_npk from payroll.penerima_pajak where kode_pt='".$site."' 
                              and no_npk='".$sitmen->no_npk."' and tahun=".$tahun);
      if($fk->num_rows() == 0){
        $this->db->query("INSERT INTO payroll.penerima_pajak(
                                      no_npk, kode_pt,lokasi, tahun, insert_date)
                              VALUES ('".$sitmen->no_npk."', '".$site."','".$lokasi."', '".$tahun."', now());
                          ");
      }
    }
    //end set penerima pajak

    //ambil nilai ptkp
    $qry = $this->db->query("select * from payroll.setup_ptkp");
    $ptkpoy = $qry->result();
    $wp = $ptkpoy[0]->wp;
    $kawin = $ptkpoy[0]->kawin;
    $anak = $ptkpoy[0]->anak;
    // end ambil nilai ptkp

    // proses data dari gaji detail
    $totalPPH=0;
    $where_mutasi='';

    if($tipe=='mutasi' || $tipe == 'bonus'){
      $where_mutasi ="and a.no_npk = '".$npkPajak."' ";
    }

    $inti = (int)$site-1;
    $plasma = (int)$site+1;
    
    $sql = $this->db->query(" SELECT  a.no_npk as no_npk,'".$lokasi."' as lokasi ,'".$noba."' as no_ba,'".$site."' as kode_pt,
                             '".$bulan."' as bulan,'".$tahun."' as tahun,now() as tgl_pajak,
                              CASE WHEN c.tgl_keluar is null THEN  
                                  c.gaji_pokok 
                                  else 0  end as gaji_pokok,
                              CASE WHEN c.tgl_keluar is null THEN 
                                  (b.t_jabatan + b.t_makan + b.t_jkk_prs + b.t_jkm_prs + b.t_jht_prs + b.t_jks_prs + b.t_transport +
                                  b.lembur)
                                  else 0 end  as tunjangan,
                              CASE WHEN (c.tgl_keluar is null or (c.tgl_keluar > d.periode_akhir)) THEN 
                                  (b.p_jks_kry + b.p_jht_kry + b.p_jp_kry ) 
                                  else 0 end as potongan,
                              c.sts_kawin,c.tgl_keluar,c.no_npwp,
                              b.t_lain,b.p_lain
                              FROM payroll.penerima_pajak a
                              LEFT join payroll.gaji_detail_bulanan b  on a.kode_pt=b.kode_pt and a.no_npk=b.no_npk and b.no_ba = '".$noba."'                            
                              left join payroll.master_biodata c on a.no_npk=c.no_npk 
                              LEFT join payroll.gaji_heading d  on a.kode_pt=d.kode_pt and b.no_ba = d.no_ba                            
                              where  b.kode_pt = '".$site."'  and a.lokasi='".$lokasi."' and a.tahun='".$tahun."' ".$where_mutasi."
                              order by a.no_npk");


    foreach ($sql->result() as $row) {
      //cek apabila karyawan sudah keluar, di tahun berikutnya tidak di ikutkan pajak
      if (($row->tgl_keluar == '') or ($row->tgl_keluar != '' && $bulan !='01')){
        $no_npk = $row->no_npk;
        $qry_bns = $this->db->query("select a.no_bonus, sum(b.nilai) as nilai from payroll.bonus_heading a
                                      left join payroll.bonus_detail b on a.no_bonus=b.no_bonus
                                      where b.no_npk='".$no_npk."' and to_char(tgl_bonus,'MM') <= '".$bulan."' and to_char(tgl_bonus,'YYYY') ='".$tahun."'
                                      group by a.no_bonus");
        $bonus=0;

        foreach ($qry_bns->result() as $bns) {
          $no_bonus = $bns->no_bonus;
          // if ($tipe != 'mutasi' && $tipe != 'bonus'){
          //   $this->db->query("update payroll.bonus_heading set tgl_posting=now() where no_bonus='".$no_bonus."'");
          // }
          $bonus += $bns->nilai;        
        }

        $blnmsk = $this->db->query("select to_char(b.periode_akhir,'MM') as periode_akhir from payroll.gaji_detail_bulanan a 
                                    left join payroll.gaji_heading b on a.no_ba=b.no_ba where a.no_npk='".$no_npk."'
                                    and to_char(b.periode_akhir,'YYYY')='".$tahun."' and a.kode_pt='".$site."' and b.lokasi='".$lokasi."'");
        if($blnmsk->num_rows() > 0){
          $blnmk = $blnmsk->result();
          
          if ($blnmk[0]->periode_akhir < 10){
            $bulan_masuk = substr($blnmk[0]->periode_akhir,1,1);
          }else{
            $bulan_masuk = $blnmk[0]->periode_akhir;
          }
          
        }else{
          if ($bulan < 10){
            $bulan_masuk = substr($bulan,1,1);
          }else{
            $bulan_masuk = $bulan;
          }
        }   

        $lokasi = $row->lokasi;
        $kode_pt = $row->kode_pt;
        $no_ba = $row->no_ba;
        $bulan = $row->bulan;
        $tahun = $row->tahun;
        $tgl_keluar = $row->tgl_keluar;
        $sts_kawin = $row->sts_kawin;
        $bulansebelumnya = $bulan -1;
        $gapok=$row->gaji_pokok;

        $tunjangan= (int)$row->tunjangan + (int)$row->t_lain ;

        $potongan=(int)$row->potongan + (int)$row->p_lain  ;

        //koefisien tarif pph apabila ada atau tidak ada npwp
        if($row->no_npwp ==''){
          $tarif = array('0.06','0.18','0.3','0.36');
        }else{
          $tarif = array('0.05','0.015','0.025','0.30');
        }
        $maxpkp = array('50000000','200000000','250000000','999999999999999999');
        //end koefisien tarif pph apabila ada atau tidak ada npwp

        //cek anggota baru masuk atau perhitungan setelah anggota keluar
        $cekOut = $this->db->query("select pph21,ytb,status_hitung from payroll.pajak_detail where 
                                                       (bulan_hitung = '".$bulansebelumnya."' and tahun_hitung='".$tahun."'
                                                            and bulan_pajak =  '".$bulansebelumnya."' and tahun_pajak='".$tahun."')
                                      and no_npk='".$no_npk."' and kode_pt='".$site."' and lokasi='".$lokasi."'");


        if($cekOut->num_rows() == 0){
          $a=true;
          $ytb=0;
        }else{
          $r = $cekOut->result();
          $pphsebelum = $r[0]->pph21;
          $a = $pphsebelum > 0;

          //ambil pph yang telah dibayar
          if($r[0]->status_hitung == '1'){
            $ytb = $r[0]->pph21 + $r[0]->ytb;
          }else{
            $ytb = $r[0]->ytb;
          }
          //end ambil pph yang telah dibayar
        }    
        
        //cek anggota baru masuk atau perhitungan setelah anggota keluar
        
        //bonus masih hardcode untuk percobaan
        //$bonus = 0;
       
        if($tgl_keluar != ''){
          $bonus=0;
        }
        //end bonus masih hardcode untuk percobaan
        
        //loop apabila ada bonus
        $loop=1;
        //end loop apabila ada bonus


        // if($a) {
              // query get gapok,tunjangan,potongan bulan sebelumnya
              $q1 = $this->db->query("select coalesce(sum(a.gaji_pokok),0) as gapok,
                                             coalesce(sum(a.tunjangan),0) as tunjangan,
                                             coalesce(sum(a.potongan),0) as potongan ,
                                            (select count(*) as jumlah from payroll.pajak_detail 
                                            where (bulan_hitung < '".$bulan."' and tahun_hitung='".$tahun."'
                                            and bulan_pajak =  bulan_hitung and tahun_pajak='".$tahun."')
                                            and no_npk='".$no_npk."' and lokasi='".$lokasi."' and kode_pt='".$kode_pt."'
                                            and gaji_pokok <> 0) as masa_kerja 
                                           
                                      from payroll.pajak_detail a 
                                      where 
                                      (a.bulan_hitung < '".$bulan."' and a.tahun_hitung='".$tahun."'
                                      and a.bulan_pajak =  a.bulan_hitung and a.tahun_pajak='".$tahun."')
                                      and a.no_npk='".$no_npk."' and a.lokasi='".$lokasi."' and a.kode_pt='".$kode_pt."'");
              
              
              $rq1 = $q1->result();
              $gapok_sebelumnya  = $rq1[0]->gapok;
              $tunjangan_sebelumnya  = $rq1[0]->tunjangan;
              $potongan_sebelumnya  = $rq1[0]->potongan;

              //cek apakah masih aktif bekerja
              $sisabulan=0;
              if ($tgl_keluar == ''){       

                // hitung gaji pokok,tunjangan,potongan disetahunkan
                if($bulan < 10){
                  $sisabulan = 12 - (substr($bulan,1,1) -1);
                }else{
                  $sisabulan = 12 - ($bulan -1);  
                }
                
                $gapoksetahun = ($sisabulan * $gapok) + $gapok_sebelumnya; 
   
                $tunjangansetahun = ($sisabulan * $tunjangan) + $tunjangan_sebelumnya; 
                $potongansetahun = ($sisabulan * $potongan) + $potongan_sebelumnya;
              } else{
                $gapoksetahun = $gapok_sebelumnya; 
                $tunjangansetahun =$tunjangan_sebelumnya; 
                $potongansetahun = $potongan_sebelumnya;
              }  
              
              //end cek apakah masih aktif bekerja            
              
              // apabila ada bonus loop 2 kali, 1 perhitungan dengan bonus 1 lagi tnpa bonus
              if ($bonus > 0){
                $loop=2;
              }
              // end apabila ada bonus loop 2 kali, 1 perhitungan dengan bonus 1 lagi tnpa bonus

              //apabila transaksi bonus
              if ($tipe == 'bonus'){
                  $qry_bns2 = $this->db->query("select a.no_bonus, sum(b.nilai) as nilai from payroll.bonus_heading a
                                      left join payroll.bonus_detail b on a.no_bonus=b.no_bonus
                                      where b.no_npk='".$no_npk."' and to_char(tgl_bonus,'MM') = '".$bulan."' 
                                      group by a.no_bonus");
                $bonus2 = $qry_bns2->row('nilai');
                $loop =3;
              }
              
 
             
              for ($z=1; $z <= $loop ; $z++) { 
                $tunj_pph[$z]=0;      
                $pph21[$z] = -9999999;
                //apabila ada tunjangan pph lakukan do apabila tidak comment saja
                // do {   
                  $hit_bonus = $bonus; 
                   
                  // penghasilan brutto
                  if($z == '2'){
                    $hit_bonus=0;
                  }else if ($z == '3'){
                    $hit_bonus = $bonus2; 

                  }
                
            
                  $ph_brutto[$z] = $gapoksetahun + $tunjangansetahun + $tunj_pph[$z] + $hit_bonus;
                  $b_jabatan[$z] = $ph_brutto[$z] * 0.05;
                  
               
                  if ($tgl_keluar == ''){  
                    // apabila mutasi
                    if($gapok == '0' or $gapok ==''){
                      $masa_kerja = $rq1[0]->masa_kerja;
                    }else{
                      if ($bulan_masuk == '1'){
                        $masa_kerja =12;
                      }else{
                        $masa_kerja = 12 - ($bulan_masuk -1);
                      } 
                    }                                           
                  }else{
                    $masa_kerja = $rq1[0]->masa_kerja;
                  }


                 
                  

                  $max_biaya  = $masa_kerja * 500000;
                  if($b_jabatan[$z] > $max_biaya){
                    $b_jabatan[$z] = $max_biaya;
                  }       

                  // cek apakah pph mutasi dari pt sebelumnya
                  $mts = $this->db->query("select pph21,netto from payroll.pph_mutasi where  bulan < '12' and tahun='".$tahun."'
                                           and no_npk='".$no_npk."' and lokasi='".$lokasi."' and kode_pt='".$kode_pt."'
                                           order by bulan desc limit 1");
                  if($mts->num_rows > 0){
                    $pph_mts  = $mts->result();
                    $pph_mutasi = $pph_mts[0]->pph21;
                    $netto_mutasi = $pph_mts[0]->netto;
                  }else{
                    $pph_mutasi=0;
                    $netto_mutasi =0;
                  }
                  // end cek apakah pph mutasi dari pt sebelumnya               

                  // penghasilan netto
                  $ph_netto[$z] = ($ph_brutto[$z] - ($b_jabatan[$z] + $potongansetahun )) + $netto_mutasi;
             
                  // get ptkp                  
                  $ptkp_wp = $wp;
                  if(($sts_kawin == 'KW0')||($sts_kawin == 'KW1')||($sts_kawin == 'KW2')||($sts_kawin == 'KW3')){
                      $ptkp_kawin = $kawin;
                      $ptkp_anak = substr($sts_kawin, 2,1) * $anak;
                  }else{
                      $ptkp_kawin= 0;
                      $ptkp_anak= 0;
                  }
                  $ptkp[$z] = $ptkp_wp + $ptkp_kawin + $ptkp_anak;
                
                  $pkp = $ph_netto[$z] - $ptkp[$z];
                  $pkp = (floor($pkp/1000)*1000);
                  $pkp_insert[$z]= $pkp;
                  if ($pkp < 0 ){
                      $pph21[$z] = 0;
                      $pkp_insert[$z]= 0;
                  }else{
                    $stop = 'false';
                    $pph21[$z]=0;
                    // HITUNG PPH21
                    for ($i=0; $i <4 ; $i++) { 
                      if ($stop == 'false'){
                        if ($pkp > $maxpkp[$i]){
                          $pengali = $maxpkp[$i];
                          $pkp = $pkp  - $maxpkp[$i];
                        }else {
                          $pengali = $pkp;
                          $stop='true';
                        }
                        $prs  = $pengali * $tarif[$i];
                      }else{
                        $prs=0;
                      }
                      $pph21[$z] += $prs;
                    }
                  }
                  $pph21[$z] = ceil($pph21[$z]);
                  if($pph_mutasi >0){
                      $pph21[$z] = $pph21[$z] - $pph_mutasi;
                  }
                //   if ($tunj_pph[$z] == $pph21[$z]){
                //     break;                   
                //   }else{
                //     $tunj_pph[$z]=$pph21[$z];
                //   } 
       
                // }while ($tunj_pph[$z] == $pph21[$z]);  

              }       
              
                 
        // }else{
        //   $gapoksetahun = 0;
        //   $tunjangansetahun = 0;
        //   $tunj_pph[1] = 0;
        //   $potongansetahun = 0;
        //   $ph_netto[1] = 0;
        //   $ptkp[1] = 0;
        //   $pkp_insert[1] = 0;
        //   $pph21[1] = 0;
        //   $b_jabatan[1] = 0;
        //   $ph_brutto[1]=0;
        //   $ytb=0;
        //   $masa_kerja=0;
        // }      



        // //insert perhitungan pajak
        if ($tipe != 'mutasi' && $tipe != 'bonus'){
        $this->db->query("insert into payroll.perhitungan_pajak (no_npk ,
                                                      lokasi ,
                                                      kode_pt ,
                                                      no_ba ,
                                                      bulan ,
                                                      tahun ,
                                                      tgl_pajak,
                                                      gaji_pokok ,
                                                      tunjangan,
                                                      tunj_pph ,
                                                      bonus ,
                                                      potongan,
                                                      netto,
                                                      ptkp,
                                                      pkp,
                                                      pph21,
                                                      ytb,
                                                      status_hitung,
                                                      masa_kerja,
                                                      flag,
                                                      id_posting ,
                                                      status_closing,
                                                      status_gaji,insert_date,b_jabatan,brutto,bulan_masuk,pph_mutasi,netto_mutasi) values 
                                                      ('".$no_npk."','".$lokasi."','".$kode_pt."','".$no_ba."','".$bulan."','".$tahun."',
                                                        now(),".$gapoksetahun.",".$tunjangansetahun.",
                                                        ".$tunj_pph[1].",
                                                        ".$bonus.",
                                                        ".$potongansetahun.",
                                                        ".$ph_netto[1].",
                                                        ".$ptkp[1].",
                                                        ".$pkp_insert[1].",
                                                        ".$pph21[1].",
                                                        ".$ytb.",
                                                        '1',".$masa_kerja.",'2','".$this->session->userdata['logged_in']['npk']."','1','1',
                                                        now(),".$b_jabatan[1].",".$ph_brutto[1].",
                                                        ".$bulan_masuk.",".$pph_mutasi.",".$netto_mutasi.")");
        }
        //pph21 setahun
          $gaji_pokok_ =array();
          $tunjangan_ =array();
          $tunj_pph_ =array();
          $bonus_ =array();
          $brutto_ =array();
          $potongan_ =array();
          $netto_ =array();
          $ptkp_ =array();
          $pkp_ =array();
          $pph21_ =array();
          $ytb_ =array();

          $sumpphsebelum=0;
          $k=0;


          //ambil komponen sebelumnya
          for ($i=1; $i <$bulan ; $i++) { 
            $qry = $this->db->query("select * from payroll.pajak_detail where  bulan_hitung = '".$i."' and tahun_hitung='".$tahun."'
                                  and bulan_pajak= '".$i."' and tahun_pajak='".$tahun."'
                                  and no_npk='".$no_npk."' and lokasi='".$lokasi."' and kode_pt='".$kode_pt."' ");
            if($qry->num_rows() >0){
              $r = $qry->result();
              array_push($gaji_pokok_, $r[0]->gaji_pokok);
              array_push($tunjangan_, $r[0]->tunjangan);
              array_push($tunj_pph_, $r[0]->tunj_pph);
              array_push($bonus_, $r[0]->bonus);
              array_push($brutto_, $r[0]->brutto);
              array_push($potongan_, $r[0]->potongan);
              array_push($netto_, $r[0]->netto);
              array_push($ptkp_, $r[0]->ptkp);
              array_push($pkp_, $r[0]->pkp);
              array_push($pph21_, $r[0]->pph21);
              array_push($ytb_, $r[0]->ytb);
              if ($r[0]->status_hitung == '1'){
                $sumpphsebelum +=$r[0]->pph21;
              }
            }else{
              $r = $qry->result();
              array_push($gaji_pokok_, '0');
              array_push($tunjangan_, '0');
              array_push($tunj_pph_, '0');
              array_push($bonus_, '0');
              array_push($brutto_, '0');
              array_push($potongan_, '0');
              array_push($netto_, '0');
              array_push($ptkp_, '0');
              array_push($pkp_, '0');
              array_push($pph21_, '0');
              array_push($ytb_,'0');
            }
            
            $k++;
          }
          // end ambil komponen sebelumnya

          
          
          // get pajak bulan transaksi ada bonus dan tanpa bonus
          $pph21perbulan=array();
          $brutto=array();
          for ($n=1; $n <= $loop ; $n++) { 
              $bonus_hitung= $bonus;
              $pembagi = 12 - ($bulan -1);
              $pph21perbulan[$n] = ceil(($pph21[$n] - ($sumpphsebelum)) / $pembagi);

    
              if($n == $n+1){
                $bonus_hitung=0;
              }
              $brutto[$n] = $gapok + $tunjangan + $pph21perbulan[$n] + $bonus_hitung;  

            
          }
          //end get pajak bulan transaksi ada bonus dan tanpa bonus
          
          // SET KOMPONEN SETELAH BULAN HITUNG
          $lbulan = $bulan-1;
          for ($i=$lbulan; $i <=11 ; $i++) { 

            if($tgl_keluar ==''){// anggota aktif
              array_push($gaji_pokok_, $gapok);
              array_push($tunjangan_, $tunjangan);
              array_push($potongan_, $potongan);
              
              array_push($ptkp_, $ptkp[1]);
                             
              array_push($ytb_, ceil($ytb));
              
              // cek ada bonus atau tidak
              if($bonus != '0'){
                // apabila ada bonus, d bulan setelah bonus perhitungan pph nya tanpa bonus
                if ($i>$lbulan){
                  array_push($bonus_, '0');
                  array_push($brutto_, $brutto[2]);
                  array_push($netto_, $ph_netto[2]);
                  array_push($pkp_, $pkp_insert[2]);
                  array_push($pph21_, ceil($pph21perbulan[2]));
                  //di comment karena tida d gross up
                  //array_push($tunj_pph_, ceil($pph21perbulan[2]));  
                  array_push($tunj_pph_, 0);  
                }else{
                  array_push($pph21_, ceil($pph21perbulan[1]));
                  //di comment karena tida d gross up
                  //array_push($tunj_pph_, ceil($pph21perbulan[1])); 
                  array_push($tunj_pph_, 0); 
                  array_push($bonus_, $bonus);
                  array_push($brutto_, $brutto[1]);
                  array_push($netto_, $ph_netto[1]);  
                  array_push($pkp_, $pkp_insert[1]);           
                }
              }else{
                //apabila mutasi
                if ($gapok == '0' or $gapok==''){
                  //apabila bulan berikutnya
                  if(($i > $lbulan) && ($k!=0)){
                    if ((($i==$lbulan)&&($pph21_[$k-1] < 0)) || ($pph21_[$k-1] == 0)){     
                      array_push($pph21_, '0');
                      array_push($tunj_pph_, '0');  
                    }else{
                     array_push($pph21_, (ceil($pph21perbulan[1]) * (12-$i)));     
                     //di comment karena tida d gross up             
                      //array_push($tunj_pph_, (ceil($pph21perbulan[1])  * (12-$i))); 
                      array_push($tunj_pph_, 0); 
                    }                
                  }else{               
                    array_push($pph21_, (ceil($pph21perbulan[1]) * (12-$i)));   
                    //di comment karena tida d gross up                            
                    // array_push($tunj_pph_, (ceil($pph21perbulan[1])  * (12-$i))); 
                    array_push($tunj_pph_, 0); 
                  }
                }else{
                  array_push($pph21_, ceil($pph21perbulan[1]));
                  //di comment karena tida d gross up  
                  //array_push($tunj_pph_, ceil($pph21perbulan[1]));  
                  array_push($tunj_pph_, 0);  
                }
                array_push($bonus_, '0');
                array_push($brutto_, $brutto[1]); 
                array_push($netto_, $ph_netto[1]);
                array_push($pkp_, $pkp_insert[1]); 
              }            
            }else{ 
                  array_push($gaji_pokok_, '0');
                  array_push($tunjangan_, '0');
                  array_push($potongan_,'0');
                  array_push($netto_, '0');
                  array_push($ptkp_, '0');
                  array_push($pkp_, '0');  
                  array_push($brutto_, '0');
                  array_push($bonus_, '0');
                  array_push($ytb_, ceil($ytb));
               //jika bulan ini pph minus bulan selanjutnya dibikin 0 /  ada anggota keluar     

               if (($i > $lbulan) || (($i==$lbulan)&&($pph21_[$k-1] < 0)) || ($pph21_[$k-1] == 0)){     
                  array_push($pph21_, '0');
                  array_push($tunj_pph_, '0');                  
                }else{               
                  array_push($pph21_, (ceil($pph21perbulan[1]) * (12-$i))); 
                  //di comment karena tida d gross up                  
                  //array_push($tunj_pph_, (ceil($pph21perbulan[1])  * (12-$i))); 
                  array_push($tunj_pph_, 0); 
                }
            }          
          }

          // end SET KOMPONEN SETELAH BULAN HITUNG
          if ($tipe != 'mutasi' && $tipe != 'bonus'){
            //masukkan ke pajak_detail
            for ($i=0; $i <12 ; $i++) {          
              $b= $i+1;
              $this->db->query("insert into payroll.pajak_detail (no_npk,lokasi,kode_pt,no_ba,bulan_hitung,tahun_hitung,
                                                                  bulan_pajak,tahun_pajak,gaji_pokok,tunjangan,tunj_pph,
                                                                  bonus,brutto,
                                                                  potongan,netto,ptkp,pkp,pph21,ytb,status_hitung,flag,id_posting,
                                                                  status_closing,status_gaji,insert_date) values 
                                                                  ('".$no_npk."','".$lokasi."','".$kode_pt."','".$no_ba."'
                                                                    ,".$bulan.",".$tahun.",".$b.",".$tahun.",".$gaji_pokok_[$i]."
                                                                    ,".$tunjangan_[$i].",".$tunj_pph_[$i].",
                                                                    ".$bonus_[$i].",".$brutto_[$i]."
                                                                    ,".$potongan_[$i].",".$netto_[$i].",
                                                                    ".$ptkp_[$i]."
                                                                    ,".$pkp_[$i].",".$pph21_[$i]."
                                                                    ,".$ytb_[$i]."
                                                                    ,'1','2','".$this->session->userdata['logged_in']['npk']."'
                                                                    ,'1','1',now())");
            
            }
          }
          //end pph setahun
       
          $totalPPH += $pph21perbulan[1];
          // echo $bulan."=".$bonus."<br>";
      }    

      //  APABILA PROSES MUTASI
      if ($tipe=='mutasi'){
        $this->db->query("INSERT INTO payroll.pph_mutasi(no_npk, lokasi, kode_pt, bulan, tahun, pph21,netto, insert_date)
                              VALUES ('".$npkPajak."', '".$lokasi_mutasi."', '".$pt_mutasi."','".$bulan."', 
                                        ".$tahun.", ".$pph21[1].",".$ph_netto[1].", now())");

      }
          

      // apabila proses bonus
      if ($tipe =='bonus'){
        if(count($pph21perbulan) > 1){
          $pphBonus = $pph21perbulan[3] - $pph21perbulan[2];
        }else{
          $pphBonus = 0;
        }
       
        $this->db->query("INSERT INTO payroll.pph_bonus(no_bonus,kode_pt, lokasi, no_npk,bonus, pph, insert_date, tgl_bonus)
                VALUES ('".$no_bonus."','".$kode_pt."', '".$lokasi."', '".$no_npk."', ".$bonus.", ".$pphBonus.", now(), now())");
      }
    } 
    // cek apabila total pph minus, pph tidak di kalkulasikan ke perhitungan bulan berikutnya
    if ($tipe != 'mutasi'){
      if ($totalPPH < 0 ){
        $this->db->query("update payroll.pajak_detail set status_hitung = '2'  where 
                          lokasi='".$lokasi."' and kode_pt='".$kode_pt."' and no_ba='".$no_ba."'");
      }
    } 
      //end cek apabila total pph minus, pph tidak di kalkulasikan ke perhitungan bulan berikutnya
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
        $this->master->log('Proses Pajak');
        return true;
      }
  }



  public function list_perjalanan_dinas(){
    $sql= $this->db->query("SELECT no_dl 
                            FROM payroll.perjalanan_dinas_heading");
    return $sql->result(); 
  }

  public function report_perjalanan_dinas($param) {
    $where = "";

    
    // if ($param['status'] != "3") {
    //   if ($param['status'] == '1') {
    //     $where .= " AND a.tgl_posting_deklarasi IS NULL";
    //   }else{
    //     $where .= " AND a.tgl_posting_deklarasi IS NOT NULL";
    //   }
    // }

    if ($param['kode_transaksi'] != "") {
      $where .= " AND a.no_dl = '".$param['kode_transaksi']."'";
    }

    if ($param['kode_npk1'] != "") {
      $where .= " AND a.no_npk = '".$param['kode_npk1']."'";
    }

    if ($param['kode_npk2'] != "") {
      $where .= " AND a.npk_atasan = '".$param['kode_npk1']."'";
    }

    if ($param['kode_item'] != "") {
      $where .= " AND b.kode_kelompok = '".$param['kode_kelompok']."' ";
    }

    if ($param['bulan'] != "") {
      $where .= " AND (to_char(a.tgl_awal,'MM') = '".$param['bulan']."' or to_char(a.tgl_akhir,'MM') = '".$param['bulan']."')";
    }

    if ($param['tahun'] != "") {
      $where .= " AND (to_char(a.tgl_awal,'YYYY') = '".$param['tahun']."' or to_char(a.tgl_akhir,'YYYY') = '".$param['tahun']."')";
    }

    if ($param['kode_kelompok1'] != "") {
      $where .= " AND a.kode_direktorat = '".$param['kode_kelompok1']."'";
    }

    if ($param['kode_kelompok2'] != "") {
      $where .= " AND a.kode_divisi = '".$param['kode_kelompok2']."'";
    }

    if ($param['kode_kelompok3'] != "") {
      $where .= " AND a.kode_departemen = '".$param['kode_kelompok3']."'";
    }

    if ($param['kode_kelompok4'] != "") {
      $where .= " AND a.kode_bagian = '".$param['kode_kelompok4']."'";
    }

    if ($param['nama_jabatan'] != "") {
      $where .= " AND a.kode_jabatan = '".$param['nama_jabatan']."'";
    }

    $query =  $this->db->query("SELECT a.kode_pt,
                              CASE 
                                WHEN a.kode_pt = '10111'
                                THEN b.nama_pt
                                ELSE 
                                  concat((SELECT nama_pt 
                                  FROM accounting.tperusahaan
                                  WHERE kode_pt = (substring(a.kode_pt from 0 for 4)||'00')
                                  LIMIT 1 ),b.nama_pt)
                              END as nama_pt,
                              a.no_npk,
                              c.nama as nama1,
                              a.npk_atasan,
                              d.nama as nama2,
                              to_char(a.tgl_transaksi,'DD/MM/YYYY') as tgl_transaksi,
                              to_char(a.tgl_awal,'DD/MM/YYYY') as tgl_awal,
                              to_char(a.tgl_akhir,'DD/MM/YYYY') as tgl_akhir,
                              to_char(a.tgl_awal,'YYYY/MM/DD') as tgl_awal_strtime,
                              to_char(a.tgl_akhir,'YYYY/MM/DD') as tgl_akhir_strtime,
                              a.no_dl,
                              a.total_plan,
                              a.total_real,
                              a.total_sisa,
                              a.ket_tujuan,
                              a.ket_hasil,
                              e.kode_kelompok,
                              e.item,
                              e.qty_plan,
                              e.qty_real,
                              e.satuan,
                              e.harga_plan,
                              e.harga_real,
                              e.jumlah_plan,
                              e.jumlah_real,
                              mo1.nama_organisasi as nama_direktorat,
                              mo2.nama_organisasi as nama_divisi,
                              mo3.nama_organisasi as nama_departemen,
                              mo4.nama_organisasi as nama_bagian,
                              c.bagian as nama_jabatan,f.nama_kelompok
                              FROM payroll.perjalanan_dinas_heading a
                              LEFT JOIN accounting.tperusahaan b ON a.kode_pt = b.kode_pt 
                              LEFT JOIN payroll.master_biodata c ON a.no_npk = c.no_npk and  a.kode_pt = c.kode_pt
                              LEFT JOIN payroll.master_biodata d ON a.npk_atasan = d.no_npk and  a.kode_pt = d.kode_pt
                              LEFT JOIN payroll.perjalanan_dinas_detail e ON a.kode_pt = e.kode_pt AND a.no_dl = e.no_dl
                              LEFT JOIN payroll.master_kelompok_organisasi mo1 ON c.direktorat = mo1.kode_organisasi AND mo1.kelompok_organisasi = '1'
                              LEFT JOIN payroll.master_kelompok_organisasi mo2 ON c.divisi = mo2.kode_organisasi AND mo2.kelompok_organisasi = '2'
                              LEFT JOIN (select kode_organisasi,nama_organisasi from payroll.master_kelompok_organisasi where kelompok_organisasi='3' GROUP BY nama_organisasi,kode_organisasi) mo3 ON c.kode_dept = mo3.kode_organisasi 
                              LEFT JOIN payroll.master_kelompok_organisasi mo4 ON c.kode_bagian = mo4.kode_organisasi AND mo4.kelompok_organisasi = '4'
                              left join payroll.master_kelompok_item_dl f on e.kode_kelompok=f.kode_kelompok
                              WHERE 1=1 ".$where." order by a.no_npk");


    return $query->result() ;
  }


  public function cek_periodegaji($lokasi,$site,$periodeAkhir,$statusaktifitas){
      $bulan = substr($periodeAkhir, 3,2);
      $tahun = substr($periodeAkhir, 6,4);

      if($bulan == '1'){
        $bulan_sebelumnya='12';
        $tahun_sebelumnya = floatval($tahun) - 1;
      }else{
        $bulan_sebelumnya= floatval($bulan) - 1;;
        $tahun_sebelumnya = $tahun;
      }
      $query = $this->db->query("select * from payroll.setup_periode_prosesgaji where lokasi='".$lokasi."'
                                  and kode_pt='".$site."' and status_gaji='".$statusaktifitas."' and tahun = '".$tahun."' ORDER BY tahun,bulan desc");
      if ($query->num_rows() >0){
        $row = $query->result();
        $bulan_periode = $row[0]->bulan;
        $tahun_periode = $row[0]->tahun;

        $a = ($bulan_periode == $bulan) && ($tahun_periode == $tahun);      
        $b = ($bulan_periode == $bulan_sebelumnya) && ($tahun_periode == $tahun_sebelumnya);    
        if ($a ){
          return true;
        }else if ($b) {
           $this->db->query("insert into payroll.setup_periode_prosesgaji ( bulan, tahun, lokasi, kode_pt , status_gaji , insert_date,flag) values 
                          (".$bulan.",".$tahun.",'".$lokasi."','".$site."','".$statusaktifitas."',now(),'2')"); 
          return true;
        } else{
          return false;
        }
      }else{
        $this->db->query("insert into payroll.setup_periode_prosesgaji ( bulan, tahun, lokasi, kode_pt , status_gaji , insert_date,flag) values 
                          (".$bulan.",".$tahun.",'".$lokasi."','".$site."','".$statusaktifitas."',now(),'2')"); 
        return true;
      }
      return $query->result();
    }

    public function model_proses_tunjanganpotongan($param){
    $this->db->trans_start();

    $query1 = $this->db->query("DELETE FROM payroll.biodata_tunjangan_potongan 
                                WHERE kode_pt = ? 
                                AND kode_npk = ?",
                                array($param['kode_pt'],
                                $param['kode_npk']));

    for($i = 0; $i<count($param['nama']) ; $i++){

      $query2 = $this->db->query("INSERT INTO payroll.biodata_tunjangan_potongan 
                                  VALUES (?,?,?,?,?,?,?)",
                                  array($param['kode_pt'],
                                  $param['kode_npk'],
                                  $param['tipe'][$i],
                                  $param['status'][$i],
                                  $param['hitung'][$i],
                                  $param['nama'][$i],
                                  $this->tool_model->getAmount($param['nilai'][$i])));

      $container = $param['nama'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : setup tunjangan/potongan | '.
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

  public function list_tunjanganpotongan($param){
    $query = $this->db->query("SELECT *
                              FROM payroll.biodata_tunjangan_potongan 
                              WHERE kode_pt = '".$param['kode_pt']."'
                              AND kode_npk = '".$param['kode_npk']."'
                              order by tipe");

    return $query->result();
  }

   public function model_proses_tunjanganpotongan_baris($param){
     for($i = 0; $i<count($param['h_nama']) ; $i++){
      $query1 = $this->db->query("DELETE FROM payroll.biodata_tunjangan_potongan 
                                WHERE kode_pt = ? 
                                AND kode_npk = ?
                                and tipe=?
                                and status=?
                                and perhitungan=?
                                and nama = ? 
                                and nilai = ?",
                                array($param['kode_pt'],
                                  $param['kode_npk'],
                                  $param['h_tipe'][$i],
                                  $param['h_status'][$i],
                                  $param['h_hitung'][$i],
                                  $param['h_nama'][$i],
                                  $this->tool_model->getAmount($param['h_nilai'][$i])));

      $container = $param['nama'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : delete tunjangan/potongan | '.
      'data : '.$container;
      $this->master->log($string);
    }
  }  

  public function list_bonus_thr($data,$limit ='', $offset ='',$filter = 'and') {

        $where = "";
        $limitOffset = "";
        
        if(isset($data['search']) && $data['search'] != ''){
            $where .= " and (upper(a.kode_pt) like '%".$data['search'] ."%'";
            $where .= " or upper(c.nama_pt) like '%".$data['search'] ."%'";
            $where .= " or upper(a.keterangan) like'%".$data['search'] ."%'";
            $where .= " or upper(a.no_bonus) like'%".$data['search'] ."%')";  
        }

        if (isset($data['kode_pt']) && $data['kode_pt'] != ""){
              $where .= " and upper(a.kode_pt) = '".$data['kode_pt'] ."' "; 
        }

        if (isset($data['nama_pt']) &&  $data['nama_pt'] != ""){
            $where .= " and upper(c.nama_pt) = '".$data['nama_pt'] ."' ";
        }

        if (isset($data['no_bonus']) &&  $data['no_bonus'] != ""){
            $where .= " and upper(a.no_bonus) = '".$data['no_bonus'] ."' ";            
        }

        if (isset($data['status_gaji']) &&  $data['status_gaji'] != ""){
            $where .= " and upper(a.status_gaji) = '".$data['status_gaji'] ."' ";            
        }

        if ($filter == 'or' && $this->session->userdata['session_hak']['is_admin'] != 't'){
          $where .= " and a.id_posting='".$this->session->userdata['logged_in']['npk']."'" ;
        }

        if ($filter == 'or' ){
          $where .= " and a.tgl_posting is null " ;
        }
        
        if (($limit !='') || ($offset != '')){
          $limitOffset .="limit ".$limit." offset ".$offset;
        }

        if (isset($data['is_pp']) && $data['is_pp'] != '') {
          $where .= "and a.tgl_posting is null and a.is_approved = 't'";
        }

        $query = $this->db->query("select a.lokasi,a.no_bonus,a.keterangan,a.status,a.status_gaji,
                                   to_char(a.tgl_bonus,'DD/MM/YYYY') as tgl_bonus,a.flag,a.kode_pt,a.total_nilai as total,c.nama_pt,
                                   to_char(a.tgl_trans,'DD/MM/YYYY') as tgl_trans,kode_npk1,kode_npk2,kode_npk3,
                                   kode_npk4,kode_npk5,b1.nama as nama_npk1,b2.nama as nama_npk2,b3.nama as nama_npk3,
                                   b4.nama as nama_npk4,b5.nama as nama_npk5
                                   from payroll.bonus_heading a 
                                   left join payroll.master_biodata b1 on b1.no_npk=a.kode_npk1
                                   left join payroll.master_biodata b2 on b2.no_npk=a.kode_npk2
                                   left join payroll.master_biodata b3 on b3.no_npk=a.kode_npk3
                                   left join payroll.master_biodata b4 on b4.no_npk=a.kode_npk4
                                   left join payroll.master_biodata b5 on b5.no_npk=a.kode_npk5 
                                   left join accounting.tperusahaan c on a.kode_pt=c.kode_pt where 1=1
                                  ".$where."  ORDER BY a.tgl_bonus desc ".$limitOffset);

        if ($query->num_rows() > 0) {
          return $query->result() ;
        }
        else{ 
          return false;
        }
    } 

    public function model_last_bonus($site_id){
      $this->db->trans_start();

      $query = $this->db->query("SELECT substring(no_bonus from 19 for 4) AS no_akhir
                                FROM payroll.bonus_heading
                                WHERE kode_pt='".$site_id."' 
                                and id_posting='".$this->session->userdata['logged_in']['npk']."'
                                order by no_akhir desc limit 1");
      $this->db->trans_complete();

      $json = array();
      foreach ($query->result() as $row) {
          $json[] = array("no_akhir"=>$row->no_akhir);
      }

      $data = array('data'=>$json);
      print json_encode($data);
  }

  public function insert_bonus($data,$dataDetail){
    $this->db->trans_start();
    $sync= $data['sync'];
    if ($sync >= 0){
      $flag=false;
      $awal=$sync;
      $akhir=$sync;
    }else{
      $flag=true;
      $awal=0;
      $akhir=count($dataDetail['kode_npk']) - 1;
    }

    $this->db->query("delete from payroll.bonus_heading where 
                      kode_pt='".$data['kode_pt']."' and no_bonus='".$data['no_bonus']."'");
    $this->db->query("insert into payroll.bonus_heading
                      VALUES
                      ( '".$data['no_bonus']."',
                        '".$data['lokasi']."',
                        '".$data['kode_pt']."',
                        '".$data['tanggal_thr_bonus']."',
                         ".$data['statusaktifitas']." ,
                        '".$data['keterangan']."',
                        '2',
                        now(),
                        null,
                        '".$this->session->userdata['logged_in']['npk']."',
                        '".$data['status']."',
                        '".$data['kode_npk1']."',
                        '".$data['kode_npk2']."',
                        '".$data['kode_npk3']."',
                        '".$data['kode_npk4']."',
                        '".$data['kode_npk5']."',
                        '".$data['tanggal']."')");
    $this->db->query("delete from payroll.bonus_detail
                    where kode_pt='".$data['kode_pt']."' and
                    no_bonus='".$data['no_bonus']."'");
    $total_nilai = 0;
    for ($i = $awal ; $i <= $akhir ; $i++  ){
      if ($dataDetail['nilai'][$i] !== ''){
        $nilai = $this->tool_model->getAmount($dataDetail['nilai'][$i]);
        $gapok =  $this->tool_model->getAmount($dataDetail['gapok'][$i]);
        $t_makan =  $this->tool_model->getAmount($dataDetail['t_makan'][$i]);
        $t_jabatan =  $this->tool_model->getAmount($dataDetail['t_jabatan'][$i]);
        $pengali =  $this->tool_model->getAmount($dataDetail['pengali'][$i]);
        $p_lain2 =  $this->tool_model->getAmount($dataDetail['p_lain2'][$i]);
        $gtotal =  $this->tool_model->getAmount($dataDetail['gtotal'][$i]);
        $nama_atasan = $this->tool_model->save($dataDetail['nama_atasan'][$i]);
        $nama_karyawan = $this->tool_model->save($dataDetail['nama_karyawan'][$i]);
        $total_nilai += $gtotal;
        $tgl_masuk = (isset($dataDetail['tgl_masuk'][$i]) ? $dataDetail['tgl_masuk'][$i] : 'now()');
        $this->db->query("insert into payroll.bonus_detail
                        values 
                        ('".$data['no_bonus']."',
                         '".$data['kode_pt']."',
                         '".$dataDetail['kode_npk_atsn'][$i]."',
                         '".$dataDetail['kode_npk'][$i]."',
                         ".$gapok.",
                         ".$pengali.",
                         '2',
                         ".$nilai.",
                         now(),
                         '".$nama_karyawan."',
                         '".$nama_atasan."',
                         '".$data['status']."',
                         '".$tgl_masuk."',
                         ".$t_makan.",
                         ".$t_jabatan.",
                         ".$p_lain2.",
                         ".$gtotal.")");

         //proses pajak, kmprt 
        $periodeAwal = date('01/m/Y');
        $periodeAkhir = date('28/m/Y');
        $no_ba='999999999';
        $tgl_ba=$periodeAwal;
        $tipe="bonus";
        $npk = $dataDetail['kode_npk'][$i];
        $kodeptbaru = '';
        $lokasibaru = '';
        $this->pajak_bulanan($data['lokasi'],$data['kode_pt'],$periodeAwal,$periodeAkhir,$no_ba,$tgl_ba,$tipe,$npk,$kodeptbaru,$lokasibaru);
      }
    }  

    $this->db->query("UPDATE payroll.bonus_heading SET total_nilai = '".$total_nilai."' WHERE no_bonus = '".$data['no_bonus']."'");   
    //insert authorisasi
    $data['site'] = $data['kode_pt'];
    $data['modul'] = 'Transaksi THR/Bonus';
    $data['no_transaksi']  =$data['no_bonus'];
    $data['url_doc'] = 'payroll/cetak_bonus/'.str_replace('/','_',$data['no_bonus']);
    $data['table'] = 'payroll.bonus_heading';
    $data['field'] = 'no_bonus';

    $tingkat=1;
    $this->db->query("delete from approval where no_transaksi='".$data['no_bonus']."'");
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
      $this->tool_model->add_approval($data); //$data['send'] = 'true';
    }

    $container = $data['no_bonus'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'insert : Transaksi bonus / THR | '.
    'data : '.$container;
    $this->master->log($string);
    
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    }
  }

  public function get_detail_bonus($data) {
      $where = "";

      if (isset($data['no_bonus']) && $data['no_bonus'] != '') {
        $where .= "AND a.no_bonus = '".$data['no_bonus']."'";
      }   

      $query = $this->db->query("select a.*,to_char(a.tgl_masuk,'DD/MM/YYYY') as tgl_masuk,a.flag as flagdetail,b.nama from payroll.bonus_detail a
                                 left join payroll.master_biodata b on a.kode_pt=b.kode_pt and a.no_npk=b.no_npk                                
                                 where 1=1 ".$where."ORDER BY npk_mandor,no_npk");

      if ($query->num_rows() > 0) {
        return $query->result() ;
      }
      else{
        return false;
      }
  }

  public function bonusDelete($data){
      $no_bonus = $data['no_bonus'];
      $this->db->trans_start();
      $this->db->query("delete from payroll.bonus_heading where no_bonus='".$no_bonus."'");
      $this->db->query("delete from payroll.bonus_detail where no_bonus='".$no_bonus."'");
      
      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
         $this->master->log('delete bonus heading');
        return true;
      }
  }

   public function list_pengajuan_obat($data,$limit ='', $offset ='',$filter = 'and') {

        $where = "";
        $limitOffset = "";

        if(isset($data['search']) && $data['search'] != ''){
            $where .= " and  (upper(a.kode_pt) like '%".$data['search'] ."%'";
            $where .= " or upper(b.nama_pt) like '%".$data['search'] ."%'"; 
            $where .= " or upper(a.no_npk) like '%".$data['search'] ."%' "; 
            $where .= " or upper(c.nama) like '%".$data['search'] ."%' "; 
            $where .= " or upper(a.keterangan) like '%".$data['search'] ."%' )"; 
        }
        if (isset($data['kode_pt']) && $data['kode_pt'] != ""){
             $where .= " and upper(a.kode_pt) = '".$data['kode_pt'] ."' "; 
        }
        
        if (isset($data['no_transaksi']) && $data['no_transaksi'] != ""){
             $where .= " and upper(a.no_transaksi) = '".$data['no_transaksi'] ."' "; 
        }

        if (isset($data['tgl_posting']) &&  $data['tgl_posting'] != ""){
            $where .= " and date(a.tgl_posting) is null ";        
            
        }

        if ($filter == 'or' && $this->session->userdata['session_hak']['is_admin'] != 't'){
          $where .= " and a.id_posting='".$this->session->userdata['logged_in']['npk']."'" ;
        }
        
        if (($limit !='') || ($offset != '')){
          $limitOffset .="limit ".$limit." offset ".$offset;
        }


        $query = $this->db->query("select a.*,to_char(a.tgl_pengobatan,'DD/MM/YYYY') as tgl_transaksi,
                b.nama_pt,c.nama as nama_karyawan,d.nama as nama_atasan,e.nama_pengobatan, f.nama_organisasi as nama_golongan,
                g.nama as nama_setuju,h.nama_organisasi as jabatan_pemohon, i.nama_organisasi as jabatan_atasan,j.nama_organisasi as jabatan_setuju,
                m.id_approval as id_approval1,n.id_approval as id_approval2,o.id_approval as id_approval3,
                to_char(m.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(n.tgl_approval,'DD/MM/YYYY') as tgl_approval2,to_char(o.tgl_approval,'DD/MM/YYYY') as tgl_approval3
                from payroll.transaksi_pengobatan a
                left join accounting.tperusahaan b on a.kode_pt=b.kode_pt

                left join payroll.master_biodata c on a.no_npk=c.no_npk  and  a.kode_pt = c.kode_pt
                left join payroll.master_biodata d on a.npk_atasan=d.no_npk and  a.kode_pt = d.kode_pt
                left join payroll.master_biodata g on a.kode_npk1=g.no_npk and  a.kode_pt = g.kode_pt
                
                left join payroll.jenis_pengobatan e on a.kode_pengobatan=e.kode_pengobatan
                left join payroll.master_kelompok_organisasi f on a.golongan=f.kode_organisasi and f.kelompok_organisasi='5'

                left join payroll.master_kelompok_organisasi h on c.bagian=h.kode_organisasi and h.kelompok_organisasi='6'
                left join payroll.master_kelompok_organisasi i on d.bagian=i.kode_organisasi and i.kelompok_organisasi='6'
                left join payroll.master_kelompok_organisasi j on g.bagian=j.kode_organisasi and j.kelompok_organisasi='6'

                left join approval m on m.no_transaksi=a.no_transaksi and m.no_npk=a.kode_npk1
                left join approval n on n.no_transaksi=a.no_transaksi and n.no_npk=a.npk_atasan
                left join approval o on o.no_transaksi=a.no_transaksi and o.no_npk=a.no_npk

                where 1=1
                ".$where."  ORDER BY a.insert_date,a.no_npk desc ".$limitOffset);

        if ($query->num_rows() > 0) {
          return $query->result() ;
        }else{ 
          return false;
        }
    }

     public function getdetailplafond($param){
      $sql = $this->db->query("select DATEDIFF('month', tgl_masuk, now()::date) as bulan_kerja from payroll.master_biodata 
                             where no_npk='".$param['kode_npk']."'");      
      $bulan_kerja = $sql->row('bulan_kerja');
      
      $query2 = $this->db->query("SELECT jangka_waktu from payroll.jenis_pengobatan where kode_pengobatan='".$param['kode_pengobatan']."'");
      
      $bulan_tetap = floatval($bulan_kerja) - floatval($query2->row('jangka_waktu')-1);
      $periode_ke  =ceil(floatval($bulan_tetap)  / $query2->row('jangka_waktu'));
      
      $where = "";

      if (isset($param['kode_npk']) && $param['kode_npk'] != "") {
        $where = " AND mb.no_npk = '".$param['kode_npk']."'";
      }
      $query = $this->db->query("SELECT mb.no_npk, 
                                mb.nama,                              
                                mb.golongan as kode_golongan,
                                mo5.nama_organisasi as nama_golongan,                               
                                pp.nilai ,
                                sum(tp.nilai) as realisasi
                                FROM payroll.master_biodata mb
                                LEFT JOIN payroll.master_kelompok_organisasi mo5 ON mb.golongan = mo5.kode_organisasi AND mo5.kelompok_organisasi = '5'
                                left join payroll.plafond_pengobatan pp on mb.golongan=pp.golongan and pp.kode_pengobatan='".$param['kode_pengobatan']."'
                                left  join payroll.transaksi_pengobatan tp on mb.no_npk=tp.no_npk and tp.periode_ke='".$periode_ke."' and tp.kode_pengobatan='".$param['kode_pengobatan']."'
                                WHERE mb.no_npk != '1234'  ".$where."
                                AND (mb.nama <> '-' OR mb.nama is NOT NULL OR mb.nama != '')
                                group by mb.no_npk,mb.nama,mo5.nama_organisasi,pp.nilai,mb.golongan
                                ORDER BY mb.nama");
      return $query->result();
    } 

    public function model_last_pengajuanobat($site_id){
      $this->db->trans_start();

      $query = $this->db->query("SELECT substring(no_transaksi from 19 for 4) AS no_akhir
                                FROM payroll.transaksi_pengobatan
                                WHERE kode_pt='".$site_id."' 
                                and id_posting='".$this->session->userdata['logged_in']['npk']."'
                                order by no_akhir desc limit 1");
      $this->db->trans_complete();

      $json = array();
      foreach ($query->result() as $row) {
          $json[] = array("no_akhir"=>$row->no_akhir);
      }

      $data = array('data'=>$json);
      print json_encode($data);
  }

  public function cekGolongan($data){
      $query = $this->db->query("SELECT count(*) as jum from payroll.plafond_pengobatan where golongan='".$data['kode_golongan']."'
                                  and kode_pengobatan='".$data['kode_pengobatan']."'");

      if ($query->row('jum') <= 0){
        return true;
      }else{
        return false;
      }
  }

  public function cekMasaKerja($data){
      $query = $this->db->query("select DATEDIFF('month', tgl_masuk, now()::date) as bulan_kerja from payroll.master_biodata 
                                 where no_npk='".$data['no_npk']."'");      
      $query2 = $this->db->query("SELECT periode_start from payroll.jenis_pengobatan where kode_pengobatan='".$data['kode_pengobatan']."'");
      
      $bulan_kerja = $query->row('bulan_kerja');
      $periode_start = $query2->row('periode_start');

      if($bulan_kerja < $periode_start){
        return true;
      }else{
        return false;
      }


  }

  public function cekLastTrans($data){
    $sql = $this->db->query("select DATEDIFF('month', tgl_masuk, now()::date) as bulan_kerja from payroll.master_biodata 
                             where no_npk='".$data['no_npk']."'");      
    $bulan_kerja = $sql->row('bulan_kerja');
    
    $query2 = $this->db->query("SELECT jangka_waktu from payroll.jenis_pengobatan where kode_pengobatan='".$data['kode_pengobatan']."'");
    
    $bulan_tetap = floatval($bulan_kerja) - (floatval($query2->row('jangka_waktu')) )-1;

    $periode_ke  =ceil(floatval($bulan_tetap)  / floatval($query2->row('jangka_waktu')));
    

    $query3 = $this->db->query("select coalesce(sum(nilai),0) as nilai                                
                               from payroll.transaksi_pengobatan 
                               where no_npk='".$data['no_npk']."' and periode_ke='".$periode_ke."'
                               and no_transaksi <> '".$data['no_transaksi']."'");
    $nilai = $query3->row('nilai') + $this->tool_model->getAmount($data['nilai']);

    $query4=$this->db->query("select coalesce(nilai,0) as nilai from payroll.plafond_pengobatan where golongan='".$data['kode_golongan']."' 
                              and kode_pengobatan='".$data['kode_pengobatan']."'");
    
    $plafond = $query4->row('nilai');

    // echo $nilai;
    // die();
    if($nilai > $plafond){
      return true;
    }else{
      return false;
    }
  }

   public function insert_pengajuan_obat($data){
    $sql = $this->db->query("select DATEDIFF('month', tgl_masuk, now()::date) as bulan_kerja from payroll.master_biodata 
                             where no_npk='".$data['no_npk']."'");      
    $bulan_kerja = $sql->row('bulan_kerja');
    
    $query2 = $this->db->query("SELECT jangka_waktu from payroll.jenis_pengobatan where kode_pengobatan='".$data['kode_pengobatan']."'");
    
    $bulan_tetap = floatval($bulan_kerja) - floatval($query2->row('jangka_waktu')-1);
    $periode_ke  =ceil(floatval($bulan_tetap)  / $query2->row('jangka_waktu'));
    
    $this->db->query("delete from payroll.transaksi_pengobatan where no_transaksi='".$data['no_transaksi']."'" );
    $this->db->query("INSERT INTO payroll.transaksi_pengobatan(
                                      kode_pt, lokasi, no_transaksi, no_npk, npk_atasan, kode_pengobatan, 
                                      keterangan, tgl_pengobatan, plafond, nilai, golongan, tgl_posting, 
                                      id_posting, flag, insert_date,periode_ke,kode_npk1)
                              VALUES ('".$data['kode_pt']."', '".$data['lokasi']."', '".$data['no_transaksi']."', '".$data['no_npk']."', 
                                      '".$data['npk_atasan']."', '".$data['kode_pengobatan']."','".$data['keterangan']."', 
                                      '".$data['tgl_transaksi']."', ".$this->tool_model->getAmount($data['plafond']).", 
                                      ".$this->tool_model->getAmount($data['nilai']).",
                                      '".$data['kode_golongan']."',
                                      null,'".$this->session->userdata['logged_in']['npk']."', '2', now(),'".$periode_ke."','".$data['npk_setuju']."');
                          ");
      

      //insert authorisasi
        $data['site'] = $data['kode_pt'];
        $data['modul'] = 'Pengajuan Obat';
        $data['no_transaksi']  =$data['no_transaksi'];
        $data['url_doc'] = 'payroll/cetak_pengajuan_obat/'.str_replace('/','_',$data['no_transaksi']);
        $data['table'] = 'payroll.transaksi_pengobatan';
        $data['field'] = 'no_transaksi';

        $tingkat=1;
        $this->db->query("delete from approval where no_transaksi='".$data['no_transaksi']."'");
        $npk_pemohon = $data['no_npk'];
        if(trim($data['npk_setuju']) !=''){
          $data['no_npk']=$data['npk_setuju'];
          $data['tingkat']=$tingkat++;
          $this->tool_model->add_approval($data);
        }
        if(trim($data['npk_atasan']) !=''){
          $data['no_npk']=$data['npk_atasan'];
          $data['tingkat']=$tingkat++;
          $this->tool_model->add_approval($data);
        }
        if(trim($npk_pemohon) !=''){
          $data['no_npk']=$npk_pemohon;
          $data['tingkat']=$tingkat++;
       $data['send'] = 'true';
          $this->tool_model->add_approval($data);
        }
      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
         $this->master->log('Tambah pengajuan pengobatan');
        return true;
      }
   }

   public function getrealisasiPengobatan($param,&$nilai){
      $now = date('d/m/Y');
      $query = $this->db->query("select coalesce(DATEDIFF('month', '".$now."', now()::date),0) as jml_bulan");
      $query2 = $this->db->query("SELECT jangka_waktu from payroll.jenis_pengobatan where kode_pengobatan='".$param['kode_pengobatan']."'");
      if($query->row('jml_bulan') == '0'){
        $periode_ke='1';
      }else{
        $periode_ke  =ceil($query->row('jml_bulan') / $query2->row('jangka_waktu'));
      }

      $query3 = $this->db->query("select coalesce(sum(nilai),0) as nilai                                
                                 from payroll.transaksi_pengobatan 
                                 where no_npk='".$param['kode_npk1']."' and periode_ke='".$periode_ke."'
                                 and no_transaksi <> '".$param['no_transaksi']."'");
      $nilai = $query3->row('nilai');

      return true;
    }
    public function list_cuti_besar($data,$limit ='', $offset ='',$filter = 'and') {

        $where = "";
        $limitOffset = "";

        if(isset($data['search']) && $data['search'] != ''){
            $where .= " and  (upper(a.kode_pt) like '%".$data['search'] ."%'";
            $where .= " or upper(b.nama_pt) like '%".$data['search'] ."%'"; 
            $where .= " or upper(a.no_npk) like '%".$data['search'] ."%' "; 
            $where .= " or upper(c.nama) like '%".$data['search'] ."%' "; 
            $where .= " or upper(a.keterangan) like '%".$data['search'] ."%' )"; 
        }
        if (isset($data['kode_pt']) && $data['kode_pt'] != ""){
             $where .= " and upper(a.kode_pt) = '".$data['kode_pt'] ."' "; 
        }
        
        if (isset($data['no_transaksi']) && $data['no_transaksi'] != ""){
             $where .= " and upper(a.no_transaksi) = '".$data['no_transaksi'] ."' "; 
        }

        if (isset($data['tgl_posting']) &&  $data['tgl_posting'] != ""){
            $where .= " and date(a.tgl_posting) is null ";        
            
        }

        if ($filter == 'or' && $this->session->userdata['session_hak']['is_admin'] != 't'){
          $where .= " and a.id_posting='".$this->session->userdata['logged_in']['npk']."'" ;
        }
        
        if (($limit !='') || ($offset != '')){
          $limitOffset .="limit ".$limit." offset ".$offset;
        }


        $query = $this->db->query("select a.*,to_char(a.tgl_transaksi,'DD/MM/YYYY') as tgl_transaksi,
                to_char(a.periode_awal,'DD/MM/YYYY') as periode_awal,
                to_char(a.periode_akhir,'DD/MM/YYYY') as periode_akhir,
                b.nama_pt,c.nama as nama_karyawan,d.nama as nama_atasan,e.nama as nama_setuju,
                i.nama_organisasi as jabatan_pemohon,j.nama_organisasi as jabatan_atasan,k.nama_organisasi as jabatan_setuju,
                m.id_approval as id_approval1,n.id_approval as id_approval2,o.id_approval as id_approval3,
                to_char(m.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(n.tgl_approval,'DD/MM/YYYY') as tgl_approval2,to_char(o.tgl_approval,'DD/MM/YYYY') as tgl_approval3
                from payroll.transaksi_cuti_besar a
                left join accounting.tperusahaan b on a.kode_pt=b.kode_pt

                left join payroll.master_biodata c on a.no_npk=c.no_npk and  a.kode_pt = c.kode_pt
                left join payroll.master_biodata d on a.npk_atasan=d.no_npk and  a.kode_pt = d.kode_pt
                left join payroll.master_biodata e on a.kode_npk1=e.no_npk and  a.kode_pt = d.kode_pt

                left join payroll.master_kelompok_organisasi i on c.bagian=i.kode_organisasi and i.kelompok_organisasi='6'
                left join payroll.master_kelompok_organisasi j on d.bagian=j.kode_organisasi and j.kelompok_organisasi='6'
                left join payroll.master_kelompok_organisasi k on e.bagian=k.kode_organisasi and k.kelompok_organisasi='6'

                left join approval m on m.no_transaksi=a.no_transaksi and m.no_npk=a.kode_npk1
                left join approval n on n.no_transaksi=a.no_transaksi and n.no_npk=a.npk_atasan
                left join approval o on o.no_transaksi=a.no_transaksi and o.no_npk=a.no_npk
                where 1=1
                ".$where."  ORDER BY a.insert_date,a.no_npk desc ".$limitOffset);

        if ($query->num_rows() > 0) {
          return $query->result() ;
        }else{ 
          return false;
        }
    }

    public function list_penerimaCutiBesar($data){
        $query = $this->db->query("select a.kode_npk,b.nama ,b.gaji_pokok,to_char(a.periode_awal,'DD/MM/YYYY') as periode_awal
                                    ,to_char(a.periode_akhir,'DD/MM/YYYY') as periode_akhir from payroll.master_saldo_cuti a
                                    left join payroll.master_biodata b on a.kode_npk=b.no_npk
                                    where a.tipe_cuti='1' and a.status_aktif='1' and (a.periode_awal  <= now() and a.periode_akhir >= now())
                                    and a.kode_pt='".$data['kode_pt']."'");
        return $query->result();
    }

    public function model_last_cutiBesar($data){
      $this->db->trans_start();

      $query = $this->db->query("SELECT substring(no_transaksi from 19 for 4) AS no_akhir
                                FROM payroll.transaksi_cuti_besar
                                WHERE kode_pt='".$data['kode_pt']."' 
                                and id_posting='".$this->session->userdata['logged_in']['npk']."'
                                order by no_akhir desc limit 1");
      $this->db->trans_complete();

      $json = array();
      foreach ($query->result() as $row) {
          $json[] = array("no_akhir"=>$row->no_akhir);
      }

      $data = array('data'=>$json);
      print json_encode($data);
  }

  public function list_cuti_bersama($data,$limit ='', $offset ='',$filter = 'and') {

        $where = "";
        $limitOffset = "";

        if(isset($data['search']) && $data['search'] != ''){
            $where .= " and  (upper(a.no_cb) like '%".$data['search'] ."%')";
        }

        if ($filter == 'or' && $this->session->userdata['session_hak']['is_admin'] != 't'){
          $where .= " and a.id_posting='".$this->session->userdata['logged_in']['npk']."'" ;
        }
        
        if (($limit !='') || ($offset != '')){
          $limitOffset .="limit ".$limit." offset ".$offset;
        }


        $query = $this->db->query("select a.* FROM payroll.transaksi_cuti_bersama a
                                    where 1=1 ".$where." 
                                    ORDER BY a.insert_date desc ".$limitOffset);

        if ($query->num_rows() > 0) {
          return $query->result() ;
        }else{ 
          return false;
        }
    }

























































































































































































































































































































































































  public function report_jenis_sanksi(){
    $query = $this->db->query("SELECT * FROM payroll.master_jenis_sanksi");
    return $query->result();
  }

  public function report_jenis_pelanggaran(){
    $query = $this->db->query("SELECT * FROM payroll.master_kelompok_pelanggaran");
    return $query->result();
  }


  /*pragma mark jenis training*/
  public function list_jenis_training(){
      $query = $this->db->query("SELECT * FROM payroll.master_jenis_training 
                                ORDER BY kode_training");

      return $query->result();
  }

  public function proses_jenis_training($param,&$status){
    $this->db->trans_start();

    $arrs=array_count_values($param['kode_training']);
    foreach ($arrs as $key) {
      if ($key > '1') {
        $status="data-double";
        return false;
      }
    }

    $query1 = $this->db->query("DELETE FROM payroll.master_jenis_training");

    for($i = 0; $i<count($param['kode_training']) ; $i++){
      $query2 = $this->db->query("INSERT INTO payroll.master_jenis_training
                                      VALUES (?,?,'2')",
                                      array($param['kode_training'][$i],
                                      $param['nama_training'][$i]));

      $container = $param['kode_training'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : setup jenis training | '.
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

  public function insert_jenis_training($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode_training']) ; $i++){

      if ($param['kode_training'][$i] != $param['kode_hidden'][$i]) {
        $todelete = $param['kode_hidden'][$i];
      }else{
        $todelete = $param['kode_training'][$i];
      }

      $query2 = $this->db->query("DELETE FROM payroll.master_jenis_training 
                                  WHERE kode_training = ?",
                                  array($todelete));

      $query3 = $this->db->query("INSERT INTO payroll.master_jenis_training
                                      VALUES (?,?,'2')",
                                      array($param['kode_training'][$i],
                                      $param['nama_training'][$i]));

      $container = $param['kode_training'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : setup jenis training | '.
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

  public function update_jenis_training($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode_training']) ; $i++){
      $query1 = $this->db->query("UPDATE payroll.master_jenis_training 
                              SET flag = '1'
                              WHERE kode_training = ?",
                              array($param['kode_training'][$i]));

      $container = $param['kode_training'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'batal-simpan : setup jenis training | '.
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

  public function hapus_jenis_training($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode_training']) ; $i++){
      $query1 = $this->db->query("DELETE FROM payroll.master_jenis_training
                                WHERE kode_training = ?",
                                array($param['kode_training'][$i]));

      $container = $param['kode_training'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'delete : setup jenis training | '.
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

  public function report_jenis_training(){
    $query = $this->db->query("SELECT * FROM payroll.master_jenis_training");
    return $query->result();
  }


  


  


  /*pragma mark tambahan biodata*/
  public function list_pengalaman($param){
    $query = $this->db->query("SELECT to_char(awal,'DD/MM/YYYY') as awal,
                              to_char(akhir,'DD/MM/YYYY') as akhir,
                              nama_perusahan,
                              nama_jabatan
                              FROM payroll.biodata_pengalaman 
                              WHERE kode_pt = '".$param['kode_pt']."'
                              AND kode_npk = '".$param['kode_npk']."'
                              ORDER BY awal");

    return $query->result();
  }

  public function model_proses_pengalaman($param){
    $this->db->trans_start();

    $query1 = $this->db->query("DELETE FROM payroll.biodata_pengalaman 
                                WHERE kode_pt = ? 
                                AND kode_npk = ?",
                                array($param['kode_pt'],
                                $param['kode_npk']));

    for($i = 0; $i<count($param['nama_perusahan']) ; $i++){

      $query2 = $this->db->query("INSERT INTO payroll.biodata_pengalaman 
                                  VALUES (?,?,?,?,?,?)",
                                  array($param['kode_pt'],
                                  $param['kode_npk'],
                                  $param['awal'][$i],
                                  $param['akhir'][$i],
                                  $param['nama_perusahan'][$i],
                                  $param['nama_jabatan'][$i]));

      $container = $param['nama_perusahan'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : setup pengalaman | '.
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

  public function model_delete_pengalaman($param,$status){
    $this->db->trans_start();

    $query1 = $this->db->query("DELETE FROM payroll.biodata_pengalaman 
                                WHERE kode_pt = ? 
                                AND kode_npk = ?",
                                array($param['kode_pt'],
                                $param['kode_npk']));

    $container = $param['kode_npk'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'delete : setup pengalaman | '.
    'data : '.$container;
    $this->master->log($string);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }


  public function list_keluarga($param){
    $query = $this->db->query("SELECT to_char(tgl_lahir,'DD/MM/YYYY') as tgl_lahir,
                              nama,
                              tempat_lahir,
                              status,
                              umur
                              FROM payroll.biodata_keluarga 
                              WHERE kode_pt = '".$param['kode_pt']."'
                              AND kode_npk = '".$param['kode_npk']."'
                              ORDER BY status");

    return $query->result();
  }

  public function model_proses_keluarga($param){
    $this->db->trans_start();

    $query1 = $this->db->query("DELETE FROM payroll.biodata_keluarga 
                                WHERE kode_pt = ? 
                                AND kode_npk = ?",
                                array($param['kode_pt'],
                                $param['kode_npk']));

    for($i = 0; $i<count($param['nama']) ; $i++){

      $query2 = $this->db->query("INSERT INTO payroll.biodata_keluarga 
                                  VALUES (?,?,?,?,?,?,?)",
                                  array($param['kode_pt'],
                                  $param['kode_npk'],
                                  $param['nama'][$i],
                                  $param['tempat_lahir'][$i],
                                  $param['tgl_lahir'][$i],
                                  $param['status'][$i],
                                  $param['umur'][$i]));

      $container = $param['nama'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : setup keluarga | '.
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

  public function model_delete_keluarga($param,$status){
    $this->db->trans_start();

    $query1 = $this->db->query("DELETE FROM payroll.biodata_keluarga 
                                WHERE kode_pt = ? 
                                AND kode_npk = ?",
                                array($param['kode_pt'],
                                $param['kode_npk']));

    $container = $param['kode_npk'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'delete : setup keluarga | '.
    'data : '.$container;
    $this->master->log($string);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }





  /*pragma mark trans training karyawan*/
  public function record_count_training_karyawan($filter) {
    $where = "";
    if ($filter['search'] != ""){
      $where .= " AND upper(kode_pt) like '%".$filter['search'] ."%'";
      $where .= " OR upper(no_npk) like'%".$filter['search'] ."%'";                
    }

    $query =  $this->db->query("SELECT *
                              FROM payroll.transaksi_training_karyawan a
                              LEFT JOIN accounting.tperusahaan b ON a.kode_pt = b.kode_pt ".$where);
    return $query->num_rows();
  }

  public function fetch_data_training_karyawan($limit, $offset, $filter) {
    $where = "";
    if ($filter['search'] != ""){
      $where .= " AND upper(kode_pt) like '%".$filter['search'] ."%'";
      $where .= " OR upper(no_npk) like'%".$filter['search'] ."%'";                
    }

    $query =  $this->db->query("SELECT a.kode_pt,
                              b.nama_pt,
                              a.no_npk,
                              a.no_pic,
                              a.no_sertifikasi,
                              to_char(tgl_sertifikasi,'DD/MM/YYYY') as tgl_sertifikasi
                              FROM payroll.transaksi_training_karyawan a
                              LEFT JOIN accounting.tperusahaan b ON a.kode_pt = b.kode_pt ".$where);

    return $query->result() ;
  }

  public function proses_training_karyawan($param,&$status){
    $this->db->trans_start();

    $query1 = $this->db->query("DELETE FROM payroll.transaksi_training_karyawan
                                WHERE kode_pt = ?
                                AND no_npk = ?
                                AND no_sertifikasi = ?",
                                array($param['kode_pt'],
                                $param['kode_npk1'],
                                $param['kode_sertifikasi']));

    $query2 = $this->db->query("INSERT INTO payroll.transaksi_training_karyawan
                                      VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                                      array($param['kode_pt'],
                                      $param['kode_npk1'],
                                      $param['kode_npk2'],
                                      $param['kode_training'],
                                      $param['tgl_periode1'],
                                      $param['tgl_periode2'],
                                      $param['kode_sertifikasi'],
                                      $param['tgl_sertifikasi'],
                                      $param['tempat_sertifikasi'],
                                      $param['penyelenggara'],
                                      $param['kode_nilai'],
                                      '2',
                                      'now()',
                                      $param['sharing']
                                      ));

    $container = $param['kode_sertifikasi'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'insert : setup training karyawan | '.
    'data : '.$container;
    $this->master->log($string);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function update_training_karyawan($param,&$status){
    $this->db->trans_start();

     $query1 = $this->db->query("UPDATE payroll.transaksi_training_karyawan 
                              SET flag = '1'
                              WHERE kode_pt = ?
                              AND no_npk = ?
                              AND no_sertifikasi = ?",
                              array($param['kode_pt'],
                              $param['kode_npk1'],
                              $param['kode_sertifikasi']));

    $container = $param['kode_sertifikasi'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'batal-simpan : setup training karyawan | '.
    'data : '.$container;
    $this->master->log($string);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function hapus_training_karyawan($param,&$status){
    $this->db->trans_start();

    $query1 = $this->db->query("DELETE FROM payroll.transaksi_training_karyawan
                              WHERE kode_pt = ?
                              AND no_npk = ?
                              AND no_sertifikasi = ?",
                              array($param['kode_pt'],
                              $param['kode_npk1'],
                              $param['kode_sertifikasi']));

    $container = $param['kode_sertifikasi'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'delete : setup training karyawan | '.
    'data : '.$container;
    $this->master->log($string);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function detail_training_karyawan($param) {
    $query =  $this->db->query("SELECT
                              a.*,
                              b.nama as nama1,
                              c.nama as nama2,
                              d.nama_training,
                              CASE 
                                WHEN a.nilai = 'L' THEN 'LULUS' ELSE 'TIDAK LULUS' 
                              END  AS nama_nilai,
                              to_char(a.tgl_awal,'DD/MM/YYYY') as tgl_awal,
                              to_char(a.tgl_akhir,'DD/MM/YYYY') as tgl_akhir,
                              to_char(a.tgl_sertifikasi,'DD/MM/YYYY') as tgl_sertifikasi
                              FROM payroll.transaksi_training_karyawan a
                              LEFT JOIN payroll.master_biodata b ON a.no_npk = b.no_npk
                              LEFT JOIN payroll.master_biodata c ON a.no_pic = c.no_npk 
                              LEFT JOIN payroll.master_jenis_training d ON a.kode_training = d.kode_training
                              WHERE a.kode_pt = '".$param['kode_pt']."'
                              AND a.no_npk = '".$param['kode_npk1']."'
                              AND a.no_sertifikasi = '".$param['kode_sertifikasi']."'");

    return $query->result() ;
  }


  public function report_training_jabatan($param){
    $where = "";
    if ($param['kode_pt'] != "") {
      $where .= " AND a.kode_pt = '".$param['kode_pt']."'";
    }

    if ($param['kode_kelompok2'] != "" && $param['kode_kelompok3'] != "") {
      $where .= " AND b.golongan BETWEEN '".$param['kode_kelompok2']."' AND '".$param['kode_kelompok3']."'";
    }

    $query = $this->db->query("SELECT a.*, b.nama, c.nama_training,
                              to_char(a.tgl_awal,'DD/MM/YYYY') as tgl_awal,
                              to_char(a.tgl_akhir,'DD/MM/YYYY') as tgl_akhir,
                              mo5.kode_organisasi,
                              mo5.nama_organisasi
                              FROM payroll.transaksi_training_karyawan a
                              LEFT JOIN payroll.master_biodata b ON a.no_npk = b.no_npk AND a.kode_pt = b.kode_pt
                              LEFT JOIN payroll.master_jenis_training c ON a.kode_training = c.kode_training
                              LEFT JOIN payroll.master_kelompok_organisasi mo5 ON b.golongan = mo5.kode_organisasi AND mo5.kelompok_organisasi = '5'
                              WHERE 1=1 ".$where);
    return $query->result();
  }


  public function report_training_karyawan($param){
    $where = "";
    if (isset($param['kode_pt']) && $param['kode_pt'] != "") {
      $where .= " AND a.kode_pt = '".$param['kode_pt']."'";
    }

    if (isset($param['kode_npk1']) && $param['kode_npk1'] != "") {
      $where .= " AND a.no_npk = '".$param['kode_npk1']."'";
    }

    if (isset($param['kode_status']) && $param['kode_status'] != "") {
      $where .= " AND b.status_karyawan = '".$param['kode_status']."'";
    }

    if (isset($param['kode_training']) && $param['kode_training'] != "") {
      $where .= " AND a.kode_training = '".$param['kode_training']."'";
    }

    if (isset($param['kode_kelompok1']) && $param['kode_kelompok1'] != "") {
      $where .= " AND b.direktorat = '".$param['kode_kelompok1']."'";
    }

    if (isset($param['kode_kelompok2']) && $param['kode_kelompok2'] != "" && isset($param['kode_kelompok3']) && $param['kode_kelompok3'] != "") {
      $where .= " AND b.golongan BETWEEN '".$param['kode_kelompok2']."' AND '".$param['kode_kelompok3']."'";
    }

    if (isset($param['periode1']) && $param['periode1'] != "") {
      $where .= " AND a.tgl_awal >= '".$param['periode1']."'";
    }

    if (isset($param['periode2']) && $param['periode2'] != "") {
      $where .= " AND a.tgl_akhir <= '".$param['periode2']."'";
    }

    $query = $this->db->query("SELECT a.*, b.nama, c.nama_training,
                              to_char(a.tgl_awal,'DD/MM/YYYY') as tgl_awal,
                              to_char(a.tgl_akhir,'DD/MM/YYYY') as tgl_akhir
                              FROM payroll.transaksi_training_karyawan a
                              LEFT JOIN payroll.master_biodata b ON a.no_npk = b.no_npk AND a.kode_pt = b.kode_pt
                              LEFT JOIN payroll.master_jenis_training c ON a.kode_training = c.kode_training
                              WHERE 1=1 ".$where);
    return $query->result();
  }

  public function update_bonus_flag($no_bonus){
    $this->db->trans_start();
    $this->db->query("update payroll.bonus_heading set flag='1' where no_bonus='".$no_bonus."' ");
    $this->db->query("update payroll.bonus_detail set flag='1' where no_bonus='".$no_bonus."' ");
    $this->db->query("delete from payroll.pph_bonus where no_bonus='".$no_bonus."' ");
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('batal Simpan Kemandoran');
      return true;
    }
  }


  public function delete_detail_bonus($data){
    $this->db->trans_start();
    $where="";
    if(isset($data['no_bonus']) && $data['no_bonus'] !=''){
      $where .=" and no_bonus='".$data['no_bonus']."'";
    }
    if(isset($data['no_npk']) && $data['no_npk'] !=''){
      $where .=" and no_npk='".$data['no_npk']."'";
    }
    
    $this->db->query("delete from payroll.bonus_detail where 1=1 ".$where);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
       $this->master->log('delete detail bonus');
      
    }
  }

  public function list_ptkp(){
      $query = $this->db->query("SELECT * FROM payroll.setup_ptkp");

      return $query->result();
  }

  public function ptkpPost($data){
    $this->db->trans_start();

    $query1 = $this->db->query("truncate table payroll.setup_ptkp");

    $query2 = $this->db->query("INSERT INTO payroll.setup_ptkp(
                                          kode, wp, kawin, anak)
                                  VALUES ('1',".$this->tool_model->getAmount($data['n_wp'])." , 
                                    ".$this->tool_model->getAmount($data['n_kawin']).", 
                                    ".$this->tool_model->getAmount($data['n_anak']).");
                              ");

 
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'insert : setup ptkp  ';
    $this->master->log($string);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

   public function list_ump($data){
      $query = $this->db->query("SELECT * FROM payroll.setup_ump where kode_pt ='".$data['kode_pt']."'");

      return $query->result();
  }

  public function umpPost($data){
    $this->db->trans_start();

    $query1 = $this->db->query("delete from payroll.setup_ump where kode_pt='".$data['kode_pt']."' ");

    $query2 = $this->db->query("INSERT INTO payroll.setup_ump(
                                          kode_pt,nilai,insert_date)
                                  VALUES ('".$data['kode_pt']."',".$this->tool_model->getAmount($data['nilai']).",now());
                              ");

 
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'insert : setup ump  ';
    $this->master->log($string);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function lembur_post($data){
    $this->db->trans_start();
    if($data['jenis_hari'] != ''){
      $this->db->query("delete from payroll.setup_lembur where jenis_hari='".$data['jenis_hari']."' ");

      for($i = 0; $i<count($data['jam_ke']) ; $i++){
         $this->db->query("INSERT INTO payroll.setup_lembur(jenis_hari,pembulatan_setengah,pembulatan_satu,jam_ke,nilai,id_posting)
                                    VALUES ('".$data['jenis_hari']."',".$data['pembulatan_setengah'].",".$data['pembulatan_satu']."
                                            ,".$data['jam_ke'][$i].",".$this->tool_model->getAmount($data['nilai'][$i]).",'".$this->session->userdata['logged_in']['npk']."');
                                ");
      }
    }
    
 
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'insert : setup lembur  jenis hari '.$data['jenis_hari'];
    $this->master->log($string);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }






























































































































































































































































































































































































  //pragma mark ojt mentoring
  public function list_ojt_mentoring($param){
      $query = $this->db->query("SELECT * FROM payroll.master_ojt_mentoring
                                WHERE kode_departemen = '".$param['kode_departemen']."' 
                                ORDER BY kode_ojt");

      return $query->result();
  }

  public function proses_ojt_mentoring($param,&$status){
    $this->db->trans_start();

    $arrs=array_count_values($param['kode_ojt']);
    foreach ($arrs as $key) {
      if ($key > '1') {
        $status="data-double";
        return false;
      }
    }

    $query1 = $this->db->query("DELETE FROM payroll.master_ojt_mentoring
                                WHERE kode_departemen = '".$param['kode_departemen']."'");

    for($i = 0; $i<count($param['kode_ojt']) ; $i++){
      $query2 = $this->db->query("INSERT INTO payroll.master_ojt_mentoring
                                      VALUES (?,?,?,'2')",
                                      array($param['kode_departemen'],
                                      $param['kode_ojt'][$i],
                                      $param['nama_ojt'][$i]));

      $container = $param['kode_ojt'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : setup OJT mentoring | '.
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

  public function insert_ojt_mentoring($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode_ojt']) ; $i++){

      if ($param['kode_ojt'][$i] != $param['kode_hidden'][$i]) {
        $todelete = $param['kode_hidden'][$i];
      }else{
        $todelete = $param['kode_ojt'][$i];
      }

      $query2 = $this->db->query("DELETE FROM payroll.master_ojt_mentoring 
                                  WHERE kode_ojt = ?",
                                  array($todelete));

      $query3 = $this->db->query("INSERT INTO payroll.master_ojt_mentoring
                                  VALUES (?,?,?,'2')",
                                  array($param['kode_departemen'],
                                  $param['kode_ojt'][$i],
                                  $param['nama_ojt'][$i]));

      $container = $param['kode_ojt'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : setup OJT mentoring | '.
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

  public function update_ojt_mentoring($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode_ojt']) ; $i++){
      $query1 = $this->db->query("UPDATE payroll.master_ojt_mentoring 
                              SET flag = '1'
                              WHERE kode_ojt = ?
                              AND kode_departemen = ?",
                              array($param['kode_ojt'][$i],
                              $param['kode_departemen']));

      $container = $param['kode_ojt'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'batal-simpan : setup OJT mentoring | '.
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

  public function hapus_ojt_mentoring($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode_ojt']) ; $i++){
      $query1 = $this->db->query("DELETE FROM payroll.master_ojt_mentoring
                                WHERE kode_ojt = ?
                                AND kode_departemen = ?",
                                array($param['kode_ojt'][$i],
                                $param['kode_departemen']));

      $container = $param['kode_ojt'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'delete : setup OJT mentoring | '.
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

  public function report_ojt_mentoring(){
    $query = $this->db->query("SELECT a.*,
                              d.nama_organisasi as nama_departemen
                              FROM payroll.master_ojt_mentoring a
                              LEFT JOIN payroll.master_kelompok_organisasi d ON d.kode_organisasi = a.kode_departemen AND d.kelompok_organisasi = '3'");
    return $query->result();
  }


  //pragma mark trans ojt karyawan
  public function record_count_ojt_karyawan($filter) {
    $where = "";
    if ($filter['search'] != ""){
      $where .= " AND upper(kode_pt) like '%".$filter['search'] ."%'";
      $where .= " OR upper(no_npk) like'%".$filter['search'] ."%'";                
    }

    $query =  $this->db->query("SELECT *
                              FROM payroll.transaksi_ojt_karyawan_heading a
                              LEFT JOIN accounting.tperusahaan b ON a.kode_pt = b.kode_pt ".$where);
    return $query->num_rows();
  }

  public function fetch_data_ojt_karyawan($limit, $offset, $filter) {
    $where = "";
    if ($filter['search'] != ""){
      $where .= " AND upper(kode_pt) like '%".$filter['search'] ."%'";
      $where .= " OR upper(no_npk) like'%".$filter['search'] ."%'";                
    }

    $query =  $this->db->query("SELECT a.kode_pt,
                              b.nama_pt,
                              a.no_npk,
                              a.kode_departemen,
                              to_char(a.tgl_awal,'DD/MM/YYYY') as tgl_awal,
                              to_char(a.tgl_akhir,'DD/MM/YYYY') as tgl_akhir
                              FROM payroll.transaksi_ojt_karyawan_heading a
                              LEFT JOIN accounting.tperusahaan b ON a.kode_pt = b.kode_pt ".$where);

    return $query->result() ;
  }

  public function list_ojt_karyawan($param){
      $query = $this->db->query("SELECT * FROM payroll.transaksi_ojt_karyawan_heading
                                WHERE kode_pt = '".$param['kode_pt']."'
                                AND no_npk = '".$param['kode_npk']."'
                                AND kode_departemen = '".$param['kode_departemen']."'
                                AND tgl_awal = '".$param['tgl_awal']."'
                                AND tgl_akhir = '".$param['tgl_akhir']."'");

      return $query->result();
  }

  public function proses_ojt_karyawan($param,&$status){
    $this->db->trans_start();

    $query1 = $this->db->query("DELETE FROM payroll.transaksi_ojt_karyawan_heading
                                WHERE kode_pt = ?
                                AND no_npk = ?
                                AND kode_departemen = ?
                                AND tgl_awal = ?
                                AND tgl_akhir = ?",
                                array($param['kode_pt'],
                                $param['kode_npk1'],
                                $param['kode_departemen'],
                                $param['tgl_awal'],
                                $param['tgl_akhir']));

    $query2 = $this->db->query("DELETE FROM payroll.transaksi_ojt_karyawan_detail
                                WHERE kode_pt = ?
                                AND no_npk = ?
                                AND kode_departemen = ?
                                AND tgl_awal = ?
                                AND tgl_akhir = ?",
                                array($param['kode_pt'],
                                $param['kode_npk1'],
                                $param['kode_departemen'],
                                $param['tgl_awal'],
                                $param['tgl_akhir']));

    $query3 = $this->db->query("INSERT INTO payroll.transaksi_ojt_karyawan_heading
                                      VALUES (?,?,?,?,?,?,?)",
                                      array($param['kode_pt'],
                                      $param['kode_npk1'],
                                      $param['kode_npk2'],
                                      $param['kode_departemen'],
                                      $param['tgl_awal'],
                                      $param['tgl_akhir'],
                                      '2'));

    for($i = 0; $i<count($param['kode_ojt']) ; $i++){

      $query4 = $this->db->query("INSERT INTO payroll.transaksi_ojt_karyawan_detail
                                  VALUES (?,?,?,?,?,?,?,?,?,?)",
                                  array(
                                  $param['kode_pt'],
                                  $param['kode_npk1'],
                                  $param['kode_departemen'],
                                  $param['tgl_awal'],
                                  $param['tgl_akhir'],
                                  $param['kode_ojt'][$i],
                                  $param['tgl_ojt'][$i],
                                  $param['nilai_ojt'][$i],
                                  $param['status_nilai'][$i],
                                  '2'));
    }

    $container = $param['kode_npk1'].$param['tgl_awal'].$param['tgl_akhir'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'insert : setup OJT karyawan | '.
    'data : '.$container;
    $this->master->log($string);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function insert_ojt_karyawan($data,&$status){
    $this->db->trans_start();
    $query1 = $this->db->query("DELETE FROM payroll.transaksi_ojt_karyawan_heading
                                WHERE kode_pt = ?
                                AND no_npk = ?
                                AND kode_departemen = ?
                                AND tgl_awal = ?
                                AND tgl_akhir = ?",
                                array($data['kode_pt'],
                                $data['kode_npk1'],
                                $data['kode_departemen'],
                                $data['tgl_awal'],
                                $data['tgl_akhir']));

    $query1 = $this->db->query("INSERT INTO payroll.transaksi_ojt_karyawan_heading
                                VALUES (?,?,?,?,?,?,?)",
                                array($data['kode_pt'],
                                $data['kode_npk1'],
                                $data['kode_npk2'],
                                $data['kode_departemen'],
                                $data['tgl_awal'],
                                $data['tgl_akhir'],
                                '1'));

    
    for($i = 0; $i<count($data['kode_ojt']) ; $i++){
      $todelete1 = "";
      $todelete2 = "";
      if (($data['kode_ojt'][$i] != $data['kode_hiddenb'][$i]) || ($data['tgl_ojt'][$i] != $data['kode_hiddena'][$i])) {
        $todelete1 = $data['kode_hiddena'][$i];
        $todelete2 = $data['kode_hiddenb'][$i];
      }else{
        $todelete1 = $data['tgl_ojt'][$i];
        $todelete2 = $data['kode_ojt'][$i];
      }

      $query3 = $this->db->query("DELETE FROM payroll.transaksi_ojt_karyawan_detail 
                                WHERE kode_pt = ?
                                AND no_npk = ?
                                AND kode_departemen = ?
                                AND tgl_awal = ?
                                AND tgl_akhir = ?
                                AND kode_ojt = ?
                                AND tgl_ojt = ?",
                                array($data['kode_pt'],
                                $data['kode_npk1'],
                                $data['kode_departemen'],
                                $data['tgl_awal'],
                                $data['tgl_akhir'],
                                $todelete2,
                                $todelete1));


      $query4 = $this->db->query("INSERT INTO payroll.transaksi_ojt_karyawan_detail
                                  VALUES (?,?,?,?,?,?,?,?,?,?)",
                                  array(
                                  $data['kode_pt'],
                                  $data['kode_npk1'],
                                  $data['kode_departemen'],
                                  $data['tgl_awal'],
                                  $data['tgl_akhir'],
                                  $data['kode_ojt'][$i],
                                  $data['tgl_ojt'][$i],
                                  $data['nilai_ojt'][$i],
                                  $data['status_nilai'][$i],
                                  '2'));
    }

    $container = $data['kode_npk1'].$data['tgl_awal'].$data['tgl_akhir'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'insert : trans OJT karyawan | '.
    'data : '.$container;
    $this->master->log($string);

    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function update_ojt_karyawan($param,&$status){
    $this->db->trans_start();

     $query1 = $this->db->query("UPDATE payroll.transaksi_ojt_karyawan_heading 
                              SET flag = '1'
                              WHERE kode_pt = ?
                              AND no_npk = ?
                              AND kode_departemen = ?
                              AND tgl_awal = ?
                              AND tgl_akhir = ?",
                              array($param['kode_pt'],
                              $param['kode_npk1'],
                              $param['kode_departemen'],
                              $param['tgl_awal'],
                              $param['tgl_akhir']));

     $query2 = $this->db->query("UPDATE payroll.transaksi_ojt_karyawan_detail 
                              SET flag = '1'
                              WHERE kode_pt = ?
                              AND no_npk = ?
                              AND kode_departemen = ?
                              AND tgl_awal = ?
                              AND tgl_akhir = ?",
                              array($param['kode_pt'],
                              $param['kode_npk1'],
                              $param['kode_departemen'],
                              $param['tgl_awal'],
                              $param['tgl_akhir']));

    $container = $param['kode_npk1'].$param['tgl_awal'].$param['tgl_akhir'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'batal-simpan : setup OJT karyawan | '.
    'data : '.$container;
    $this->master->log($string);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function hapus_ojt_karyawan($param,&$status){
    $this->db->trans_start();


    for($i = 0; $i<count($param['kode_hiddenb']) ; $i++){
      $query1 = $this->db->query("DELETE FROM payroll.transaksi_ojt_karyawan_detail 
                                WHERE kode_pt = ?
                                AND no_npk = ?
                                AND kode_departemen = ?
                                AND tgl_awal = ?
                                AND tgl_akhir = ?
                                AND kode_ojt = ?
                                AND tgl_ojt = ?",
                                array($param['kode_pt'],
                                $param['kode_npk1'],
                                $param['kode_departemen'],
                                $param['tgl_awal'],
                                $param['tgl_akhir'],
                                $param['kode_hiddenb'][$i],
                                $param['kode_hiddena'][$i]));


      $container = $param['kode_hiddena'][$i].'#'.$param['kode_hiddenb'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'hapus : detail OJT karyawan | '.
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

  public function delete_ojt_karyawan($param,&$status){
    $this->db->trans_start();

    $query1 = $this->db->query("DELETE FROM payroll.transaksi_ojt_karyawan_heading
                                WHERE kode_pt = ?
                                AND no_npk = ?
                                AND kode_departemen = ?
                                AND tgl_awal = ?
                                AND tgl_akhir = ?",
                                array($param['kode_pt'],
                                $param['kode_npk1'],
                                $param['kode_departemen'],
                                $param['tgl_awal'],
                                $param['tgl_akhir']));

    $query2 = $this->db->query("DELETE FROM payroll.transaksi_ojt_karyawan_detail
                                WHERE kode_pt = ?
                                AND no_npk = ?
                                AND kode_departemen = ?
                                AND tgl_awal = ?
                                AND tgl_akhir = ?",
                                array($param['kode_pt'],
                                $param['kode_npk1'],
                                $param['kode_departemen'],
                                $param['tgl_awal'],
                                $param['tgl_akhir']));

    $container = $param['kode_npk1'].$param['tgl_awal'].$param['tgl_akhir'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'delete : detail OJT karyawan | '.
    'data : '.$container;
    $this->master->log($string);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function detail_ojt_karyawan($param) {
    $param['tgl_awal'] = str_replace('_','/',$param['tgl_awal']);
    $param['tgl_akhir'] = str_replace('_','/',$param['tgl_akhir']);
    $query =  $this->db->query("SELECT
                              a.*,
                              to_char(a.tgl_ojt,'DD/MM/YYYY') as tgl_ojt,
                              b.nama_ojt
                              FROM payroll.transaksi_ojt_karyawan_detail a
                              LEFT JOIN payroll.master_ojt_mentoring b ON a.kode_ojt = b.kode_ojt
                              WHERE a.kode_pt = '".$param['kode_pt']."'
                              AND a.no_npk = '".$param['kode_npk1']."'
                              AND a.kode_departemen = '".$param['kode_departemen']."'
                              AND a.tgl_awal = '".$param['tgl_awal']."' AND a.tgl_akhir = '".$param['tgl_akhir']."'");

    return $query->result() ;
  }

  public function heading_ojt_karyawan($param) {
    $param['tgl_awal'] = str_replace('_','/',$param['tgl_awal']);
    $param['tgl_akhir'] = str_replace('_','/',$param['tgl_akhir']);
    $query =  $this->db->query("SELECT
                              a.*,
                              b.nama as nama1,
                              c.nama as nama2,
                              d.nama_organisasi as nama_departemen,
                              to_char(a.tgl_awal,'DD/MM/YYYY') as tgl_awal,
                              to_char(a.tgl_akhir,'DD/MM/YYYY') as tgl_akhir
                              FROM payroll.transaksi_ojt_karyawan_heading a
                              LEFT JOIN payroll.master_biodata b ON a.no_npk = b.no_npk
                              LEFT JOIN payroll.master_biodata c ON a.no_penilai = c.no_npk 
                              LEFT JOIN payroll.master_kelompok_organisasi d ON d.kode_organisasi = a.kode_departemen AND d.kelompok_organisasi = '3'
                              WHERE a.kode_pt = '".$param['kode_pt']."'
                              AND a.kode_departemen = '".$param['kode_departemen']."'
                              AND a.no_npk = '".$param['kode_npk1']."'
                              AND a.tgl_awal = '".$param['tgl_awal']."' AND a.tgl_akhir = '".$param['tgl_akhir']."'");

    return $query->result() ;
  }

  public function report_ojt_karyawan($param){
    $where = '';
    if ($param['kode_pt'] != '') {
      $where .= " AND a.kode_pt = '".$param['kode_pt']."'";
    }

    if ($param['kode_npk1'] != '') {
      $where .= " AND a.no_npk = '".$param['kode_npk1']."'";
    }

    if ($param['kode_departemen'] != '') {
      $where .= " AND a.kode_departemen = '".$param['kode_departemen']."'";
    }

    if ($param['kode_jabatan'] != '') {
      $where .= " AND b.jabatan = '".$param['kode_jabatan']."'";
    }

    if ($param['tgl_awal'] != '' && $param['tgl_akhir'] != '') {
      $where .= " AND a.tgl_awal = '".$param['tgl_awal']."' AND a.tgl_akhir = '".$param['tgl_akhir']."'";
    }



    $query =  $this->db->query("SELECT
                              a.*,
                              to_char(a.tgl_ojt,'DD/MM/YYYY') as tgl_ojt,
                              b.nama_ojt,
                              c.nama as nama,
                              d.nama_organisasi as nama_departemen
                              FROM payroll.transaksi_ojt_karyawan_detail a
                              LEFT JOIN payroll.master_ojt_mentoring b ON a.kode_ojt = b.kode_ojt AND b.kode_departemen = a.kode_departemen
                              LEFT JOIN payroll.master_biodata c ON a.no_npk = c.no_npk
                              LEFT JOIN payroll.master_kelompok_organisasi d ON d.kode_organisasi = a.kode_departemen AND d.kelompok_organisasi = '3'
                              WHERE 1=1 ".$where);
    return $query->result();
  }


  //pragma mark KPI
  public function list_kpi(){
      $query = $this->db->query("SELECT * FROM payroll.master_kpi 
                                ORDER BY kode_kpi");

      return $query->result();
  }

  public function proses_kpi($param,&$status){
    $this->db->trans_start();

    $arrs=array_count_values($param['kode_kpi']);
    foreach ($arrs as $key) {
      if ($key > '1') {
        $status="data-double";
        return false;
      }
    }

    $query1 = $this->db->query("DELETE FROM payroll.master_kpi
                                WHERE kode_jabatan = '".$param['kode_jabatan']."'");

    for($i = 0; $i<count($param['kode_kpi']) ; $i++){
      $query2 = $this->db->query("INSERT INTO payroll.master_kpi
                                      VALUES (?,?,?,'2')",
                                      array($param['kode_jabatan'],
                                      $param['kode_kpi'][$i],
                                      $param['nama_kpi'][$i]));

      $container = $param['kode_kpi'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : setup KPI | '.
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

  public function insert_kpi($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode_kpi']) ; $i++){

      if ($param['kode_kpi'][$i] != $param['kode_hidden'][$i]) {
        $todelete = $param['kode_hidden'][$i];
      }else{
        $todelete = $param['kode_kpi'][$i];
      }

      $query2 = $this->db->query("DELETE FROM payroll.master_kpi 
                                  WHERE kode_kpi = ?",
                                  array($todelete));

      $query3 = $this->db->query("INSERT INTO payroll.master_kpi
                                  VALUES (?,?,?,'2')",
                                  array($param['kode_jabatan'],
                                  $param['kode_kpi'][$i],
                                  $param['nama_kpi'][$i]));

      $container = $param['kode_kpi'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : setup KPI | '.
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

  public function update_kpi($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode_kpi']) ; $i++){
      $query1 = $this->db->query("UPDATE payroll.master_kpi 
                              SET flag = '1'
                              WHERE kode_kpi = ?
                              AND kode_jabatan = ?",
                              array($param['kode_kpi'][$i],
                              $param['kode_jabatan']));

      $container = $param['kode_kpi'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'batal-simpan : setup KPI | '.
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

  public function hapus_kpi($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode_kpi']) ; $i++){
      $query1 = $this->db->query("DELETE FROM payroll.master_kpi
                                WHERE kode_kpi = ?
                                AND kode_jabatan = ?",
                                array($param['kode_kpi'][$i],
                                $param['kode_jabatan']));

      $container = $param['kode_kpi'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'delete : setup KPI | '.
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

  public function report_kpi(){
    $query = $this->db->query("SELECT * FROM payroll.master_kpi");
    return $query->result();
  }


  //pragma mark Penilaian karya
  public function list_penilaian_karya($param){
      $query = $this->db->query("SELECT * FROM payroll.master_penilaian_karya 
                                WHERE kode_departemen = '".$param['kode_departemen']."'
                                AND tahun = '".$param['tahun']."'
                                ORDER BY kode_penilaian");

      return $query->result();
  }

  public function proses_penilaian_karya($param,&$status){
    $this->db->trans_start();

    $arrs=array_count_values($param['kode_penilaian']);
    foreach ($arrs as $key) {
      if ($key > '1') {
        $status="data-double";
        return false;
      }
    }

    $query1 = $this->db->query("DELETE FROM payroll.master_penilaian_karya
                                WHERE kode_departemen = '".$param['kode_departemen']."'
                                AND tahun = '".$param['tahun']."'");

    for($i = 0; $i<count($param['kode_penilaian']) ; $i++){
      $query2 = $this->db->query("INSERT INTO payroll.master_penilaian_karya
                                      VALUES (?,?,?,?,'2')",
                                      array($param['kode_departemen'],
                                      $param['tahun'],
                                      $param['kode_penilaian'][$i],
                                      $param['nama_penilaian'][$i]));

      $container = $param['kode_penilaian'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : setup penilaian karya | '.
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

  public function insert_penilaian_karya($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode_penilaian']) ; $i++){

      if ($param['kode_penilaian'][$i] != $param['kode_hidden'][$i]) {
        $todelete = $param['kode_hidden'][$i];
      }else{
        $todelete = $param['kode_penilaian'][$i];
      }

      $query2 = $this->db->query("DELETE FROM payroll.master_penilaian_karya 
                                  WHERE kode_penilaian = ?
                                  AND kode_departemen = ?
                                  AND tahun = ?",
                                  array($todelete,
                                  $param['kode_departemen'],
                                  $param['tahun']));

      $query3 = $this->db->query("INSERT INTO payroll.master_penilaian_karya
                                  VALUES (?,?,?,?,'2')",
                                  array($param['kode_departemen'],
                                  $param['tahun'],
                                  $param['kode_penilaian'][$i],
                                  $param['nama_penilaian'][$i]));

      $container = $param['kode_penilaian'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : setup penilaian karya | '.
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

  public function update_penilaian_karya($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode_penilaian']) ; $i++){
      $query1 = $this->db->query("UPDATE payroll.master_penilaian_karya 
                              SET flag = '1'
                              WHERE kode_penilaian = ?
                              AND kode_departemen = ?
                              AND tahun = ?",
                              array($param['kode_penilaian'][$i],
                              $param['kode_departemen'],
                              $param['tahun']));

      $container = $param['kode_penilaian'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'batal-simpan : setup penilaian karya | '.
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

  public function hapus_penilaian_karya($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode_penilaian']) ; $i++){
      $query1 = $this->db->query("DELETE FROM payroll.master_penilaian_karya
                                WHERE kode_penilaian = ?
                                AND kode_departemen = ?
                                AND tahun = ?",
                                array($param['kode_penilaian'][$i],
                                $param['kode_departemen'],
                                $param['tahun']));

      $container = $param['kode_penilaian'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'delete : setup penilaian karya | '.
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

  public function report_penilaian_karya(){
    $query = $this->db->query("SELECT a.*,
                              d.nama_organisasi as nama_departemen
                              FROM payroll.master_penilaian_karya a
                              LEFT JOIN payroll.master_kelompok_organisasi d ON d.kode_organisasi = a.kode_departemen AND d.kelompok_organisasi = '3'");
    return $query->result();
  }

  //pragma mark kategori karya
  public function list_kategori_karya($param){
      $query = $this->db->query("SELECT * FROM payroll.master_kategori_penilaian 
                                WHERE lokasi = '".$param['lokasi']."'
                                AND tahun = '".$param['tahun']."'
                                ORDER BY kode_kategori");

      return $query->result();
  }

  public function proses_kopi_dari($param){
    $this->db->trans_start();
    $where = "";
    $where2 = "";
    if ($param['kode_kat'] != '') {
      $where = " AND kode_organisasi != '".$param['kode_kat']."'";
      $where2 = " AND kode_kategori = '".$param['kode_kat']."'";
    }

    $query0 = $this->db->query("SELECT a.* FROM payroll.master_kelompok_organisasi a
                                WHERE a.kelompok_organisasi = '6'".$where);


    foreach ($query0->result() as $row0) {
      $query2 = $this->db->query("INSERT INTO payroll.master_kategori_penilaian
                                  SELECT (nextval('payroll.kat_seq')),
                                  lokasi,
                                  tahun,
                                  '".$row0->kode_organisasi."',
                                  '".$row0->nama_organisasi."',
                                  awal,
                                  akhir,
                                  kategori,
                                  flag,
                                  'now()' 
                                  FROM payroll.master_kategori_penilaian a
                                  WHERE 1=1 ".$where2."
                                  AND NOT EXISTS  
                                  (SELECT kode_kategori 
                                    FROM payroll.master_kategori_penilaian
                                    WHERE 1=1  AND kode_kategori = '".$row0->kode_organisasi."'
                                    AND (a.awal = awal OR a.akhir = akhir))");

    }

      

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      $container = '';
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : copy kode PK dari  | '.
      'data : '.$container;
      $this->master->log($string);
      return true;
    } 
  }

  public function proses_kategori_karya($param,&$status){
    $this->db->trans_start();


    $query1 = $this->db->query("DELETE FROM payroll.master_kategori_penilaian
                                WHERE lokasi = '".$param['lokasi']."'
                                AND tahun = '".$param['tahun']."'");

    for($i = 0; $i<count($param['id']) ; $i++){
      $query2 = $this->db->query("INSERT INTO payroll.master_kategori_penilaian
                                      VALUES ((nextval('payroll.kat_seq')),?,?,?,?,?,?,?,'2')",
                                      array($param['lokasi'],
                                      $param['tahun'],
                                      $param['kode_kategori'][$i],
                                      $param['nama_kategori'][$i],
                                      $param['awal'][$i],
                                      $param['akhir'][$i],
                                      $param['kategori'][$i]));

      $container = $param['kode_kategori'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : setup kategori penilaian karya | '.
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

  public function insert_kategori_karya($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['id']) ; $i++){

      if ($param['id'][$i] != '' && $param['id'][$i] != '0') {
        $query2 = $this->db->query("DELETE FROM payroll.master_kategori_penilaian 
                                  WHERE id = ?
                                  AND lokasi = ?
                                  AND tahun = ?",
                                  array($param['id'][$i],
                                  $param['lokasi'],
                                  $param['tahun']));

        $query3 = $this->db->query("INSERT INTO payroll.master_kategori_penilaian
                                      VALUES (?,?,?,?,?,?,?,?,'2')",
                                      array(
                                      $param['id'][$i],
                                      $param['lokasi'],
                                      $param['tahun'],
                                      $param['kode_kategori'][$i],
                                      $param['nama_kategori'][$i],
                                      $param['awal'][$i],
                                      $param['akhir'][$i],
                                      $param['kategori'][$i]));
      }else{
        $query2 = $this->db->query("INSERT INTO payroll.master_kategori_penilaian
                                      VALUES ((nextval('payroll.kat_seq')),?,?,?,?,?,?,?,'2')",
                                      array(
                                      $param['lokasi'],
                                      $param['tahun'],
                                      $param['kode_kategori'][$i],
                                      $param['nama_kategori'][$i],
                                      $param['awal'][$i],
                                      $param['akhir'][$i],
                                      $param['kategori'][$i]));
      }
      

      $container = $param['kode_kategori'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : setup kategori penilaian karya | '.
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

  public function update_kategori_karya($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['id']) ; $i++){
      $query1 = $this->db->query("UPDATE payroll.master_kategori_penilaian 
                              SET flag = '1'
                              WHERE id = ?
                              AND lokasi = ?
                              AND tahun = ?",
                              array($param['id'][$i],
                              $param['lokasi'],
                              $param['tahun']));

      $container = $param['kode_kategori'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'batal-simpan : setup kategori penilaian karya | '.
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

  public function hapus_kategori_karya($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['id']) ; $i++){
      $query1 = $this->db->query("DELETE FROM payroll.master_kategori_penilaian
                                WHERE id = ?
                                AND lokasi = ?
                                AND tahun = ?",
                                array($param['id'][$i],
                                $param['lokasi'],
                                $param['tahun']));

      $container = $param['kode_kategori'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'delete : setup kategori penilaian karya | '.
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

  public function report_kategori_karya($param){
    $query = $this->db->query("SELECT a.*
                              FROM payroll.master_kategori_penilaian a
                              WHERE lokasi = '".$param['lokasi']."'
                              AND tahun = '".$param['tahun']."'");
    return $query->result();
  }

  //pragm mark penilaian karya
  public function record_count_penilaian_karya_karyawan($filter) {
    $where = "";
    if ($filter['search'] != ""){
      $where .= " AND upper(kode_pt) like '%".$filter['search'] ."%'";
      $where .= " OR upper(no_npk) like'%".$filter['search'] ."%'";                
    }

    $query =  $this->db->query("SELECT *
                              FROM payroll.transaksi_penilaian_karya a
                              LEFT JOIN accounting.tperusahaan b ON a.kode_pt = b.kode_pt ".$where);
    return $query->num_rows();
  }

  public function fetch_data_penilaian_karya_karyawan($limit, $offset, $filter) {
    $where = "";
    if ($filter['search'] != ""){
      $where .= " AND upper(kode_pt) like '%".$filter['search'] ."%'";
      $where .= " OR upper(no_npk) like'%".$filter['search'] ."%'";                
    }

    $query =  $this->db->query("SELECT a.kode_pt,
                              b.nama_pt,
                              a.no_npk,
                              a.no_penilai,
                              to_char(a.tgl_pk,'DD/MM/YYYY') as tgl_pk,
                              a.bulan,
                              a.tahun,
                              mb.kode_dept
                              FROM payroll.transaksi_penilaian_karya a
                              LEFT JOIN payroll.master_biodata mb ON a.no_npk = mb.no_npk
                              LEFT JOIN accounting.tperusahaan b ON a.kode_pt = b.kode_pt ".$where);

    return $query->result() ;
  }

  public function list_penilaian_karya_karyawan($param){
      $query = $this->db->query("SELECT a.*,b.bagian as kode_jabatan,c.nama,d.nama_penilaian
                                FROM payroll.transaksi_penilaian_karya a
                                LEFT JOIN payroll.master_biodata b ON a.kode_pt = b.kode_pt AND a.no_npk = b.no_npk
                                LEFT JOIN payroll.master_biodata c ON a.kode_pt = b.kode_pt AND a.no_penilai = b.no_npk
                                LEFT JOIN payroll.master_penilaian_karya d ON b.kode_dept = d.kode_departemen AND a.tahun = d.tahun
                                WHERE a.kode_pt = '".$param['kode_pt']."'
                                AND a.no_npk = '".$param['kode_npk1']."'
                                AND a.tgl_pk = '".$param['tgl_pk']."'
                                AND a.bulan = '".$param['bulan']."'
                                AND a.tahun = '".$param['tahun']."'
                                LIMIT 1");

      return $query->result();
  }

  public function proses_nilai($param){
      $query = $this->db->query("SELECT kategori
                                FROM payroll.master_kategori_penilaian
                                WHERE kode_kategori = '".$param['kode_kategori']."'
                                AND tahun = '".$param['tahun']."'
                                AND awal <= '".$this->tool_model->getAmount($param['nilai1'])."'
                                AND akhir >= '".$this->tool_model->getAmount($param['nilai1'])."'
                                LIMIT 1");

      return $query->result();
  }

  public function proses_penilaian_karya_karyawan($param,&$status){
    $this->db->trans_start();

    $arrs=array_count_values($param['kode_pk']);
    foreach ($arrs as $key) {
      if ($key > '1') {
        $status="data-double";
        return false;
      }
    }

    $query1 = $this->db->query("DELETE FROM payroll.transaksi_penilaian_karya
                                WHERE kode_pt = '".$param['kode_pt']."'
                                AND no_npk = '".$param['kode_npk1']."'
                                AND tgl_pk = '".$param['tgl_pk']."'
                                AND bulan = '".$param['bulan']."'
                                AND tahun = '".$param['tahun']."'");

    for($i = 0; $i<count($param['kode_pk']) ; $i++){

      $nilai_pk = $this->tool_model->getAmount($param['nilai_pk'][$i]);
      $query2 = $this->db->query("INSERT INTO payroll.transaksi_penilaian_karya
                                      VALUES (?,?,?,?,?,?,?,?,?,'2')",
                                      array($param['kode_pt'],
                                      $param['kode_npk1'],
                                      $param['kode_npk2'],
                                      $param['tgl_pk'],
                                      $param['bulan'],
                                      $param['tahun'],
                                      $param['kode_pk'][$i],
                                      $nilai_pk,
                                      '-'));

      $container = $param['kode_pk'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : setup transaksi penilaian karya | '.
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

  public function insert_penilaian_karya_karyawan($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode_pk']) ; $i++){

      if ($param['kode_pk'][$i] != $param['kode_hidden'][$i]) {
        $todelete = $param['kode_hidden'][$i];
      }else{
        $todelete = $param['kode_pk'][$i];
      }

      $query2 = $this->db->query("DELETE FROM payroll.transaksi_penilaian_karya 
                                  WHERE kode_pk = ?
                                  AND kode_pt = ?
                                  AND no_npk = ?
                                  AND tgl_pk = ?
                                  AND bulan = ? 
                                  AND tahun = ?",
                                  array($todelete,
                                  $param['kode_pt'],
                                  $param['kode_npk1'],
                                  $param['tgl_pk'],
                                  $param['bulan'],
                                  $param['tahun']));

      $nilai_pk = $this->tool_model->getAmount($param['nilai_pk'][$i]);
      $query2 = $this->db->query("INSERT INTO payroll.transaksi_penilaian_karya
                                      VALUES (?,?,?,?,?,?,?,?,?,'2')",
                                      array($param['kode_pt'],
                                      $param['kode_npk1'],
                                      $param['kode_npk2'],
                                      $param['tgl_pk'],
                                      $param['bulan'],
                                      $param['tahun'],
                                      $param['kode_pk'][$i],
                                      $nilai_pk,
                                      '-'));

      $container = $param['kode_pk'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : setup transaksi penilaian karya | '.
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

  public function update_penilaian_karya_karyawan($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode_pk']) ; $i++){
      $query1 = $this->db->query("UPDATE payroll.transaksi_penilaian_karya 
                              SET flag = '1'
                              WHERE kode_pk = ?
                              AND kode_pt = ?
                              AND no_npk = ?
                              AND tgl_pk = ?
                              AND bulan = ? 
                              AND tahun = ?",
                              array($param['kode_pk'][$i],
                              $param['kode_pt'],
                              $param['kode_npk1'],
                              $param['tgl_pk'],
                              $param['bulan'],
                              $param['tahun']));

      $container = $param['kode_pk'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'batal-simpan : setup transaksi penilaian karya | '.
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

  public function hapus_penilaian_karya_karyawan($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode_pk']) ; $i++){
      $query1 = $this->db->query("DELETE FROM payroll.transaksi_penilaian_karya
                                WHERE kode_pk = ?
                                AND kode_pt = ?
                                AND no_npk = ?
                                AND tgl_pk = ?
                                AND bulan = ? 
                                AND tahun = ?",
                                array($param['kode_pk'][$i],
                                $param['kode_pt'],
                                $param['kode_npk1'],
                                $param['tgl_pk'],
                                $param['bulan'],
                                $param['tahun']));

      $container = $param['kode_pk'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'delete : setup transaksi penilaian karya | '.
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

  public function report_penilaian_karya_karyawan($param){
    $where = "";
    $where2 = "";
    if ($param['kode_pt'] != '') {
      $where .= " AND a.kode_pt = '".$param['kode_pt']."'";
      $where2 .= " AND kode_pt = '".$param['kode_pt']."'";
    }

    if ($param['kode_npk1'] != '') {
      $where .= " AND a.no_npk = '".$param['kode_npk1']."'";
      $where2 .= " AND no_npk = '".$param['kode_npk1']."'";
    }

    if ($param['tgl_pk'] != '') {
      $where .= " AND a.tgl_pk = '".$param['tgl_pk']."'";
      $where2 .= " AND tgl_pk = '".$param['tgl_pk']."'";
    }

    if ($param['bulan'] != '') {
      $where .= " AND a.bulan = '".$param['bulan']."'";
      $where2 .= " AND bulan = '".$param['bulan']."'";
    }

    if ($param['tahun'] != '') {
      $where .= " AND a.tahun = '".$param['tahun']."'";
      $where2 .= " AND tahun = '".$param['tahun']."'";
    }

    if ($param['kode_direktorat'] != '') {
      $where .= " AND b.direktorat = '".$param['kode_direktorat']."'";
    }

    if ($param['kode_divisi'] != '') {
      $where .= " AND b.divisi = '".$param['kode_divisi']."'";
    }

    if ($param['kode_bagian'] != '') {
      $where .= " AND b.kode_bagian = '".$param['kode_bagian']."'";
    }

    if ($param['kode_departemen'] != '') {
      $where .= " AND b.kode_dept = '".$param['kode_departemen']."'";
    }

    if ($param['kode_jabatan'] != '') {
      $where .= " AND b.bagian = '".$param['kode_jabatan']."'";
    }

    $query = $this->db->query("SELECT a.*,
                                b.nama,
                                b.kode_dept, 
                                c.nama_organisasi,
                                d.nama_penilaian,
                                to_char(a.tgl_pk,'DD/MM/YYYY') as tgl_pk,
                                e.kategori
                                FROM payroll.transaksi_penilaian_karya a
                                LEFT JOIN payroll.master_biodata b ON a.kode_pt = b.kode_pt AND a.no_npk = b.no_npk
                                LEFT JOIN payroll.master_kelompok_organisasi c ON b.kode_dept = c.kode_organisasi AND c.kelompok_organisasi = '3'
                                LEFT JOIN payroll.master_penilaian_karya d ON a.kode_pk = d.kode_penilaian AND b.kode_dept = d.kode_departemen AND a.tahun = d.tahun
                                LEFT JOIN payroll.master_kategori_penilaian e ON b.bagian  = e.kode_kategori 
                                AND (SELECT sum(nilai_pk) nilai_pk FROM payroll.transaksi_penilaian_karya WHERE 1=1 ".$where.") BETWEEN e.awal AND e.akhir
                                WHERE 1=1 ".$where);

    return $query->result();
  }


   public function master_jnsobat($data){
    $sql= $this->db->query("select * from payroll.jenis_pengobatan");
    return $sql->result(); 
  }

    public function update_jnsobat_flag(){
    $this->db->trans_start();
    $this->db->query("update payroll.jenis_pengobatan set flag='1'");
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('batal Simpan jenis pengobatan');
      return true;
    }
  }

   public function insert_jnsobat($data,$dataDetail){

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
          $this->db->query("delete from payroll.jenis_pengobatan where kode_pengobatan='".$dataDetail['hid_kode'][$i]."'" );
          $this->db->query("insert into payroll.jenis_pengobatan
                          (kode_pengobatan, nama_pengobatan, jangka_waktu, periode_start,flag, insert_date)
                          values
                          ( '".$dataDetail['kode'][$i]."',
                            '".$dataDetail['nama'][$i]."',
                            '".$dataDetail['periode'][$i]."',
                            '".$dataDetail['start'][$i]."',
                            '2',
                            now())");
        }
      }
     
      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
         $this->master->log('Tambah jenis pengobatan');
        return true;
      }
   }

   public function delete_detail_jnsobat($data){
    $this->db->trans_start();
    $where="";
    if(isset($data['kode_pengobatan']) && $data['kode_pengobatan'] !=''){

      $where .=" and kode_pengobatan='".$data['kode_pengobatan']."'";
    }
    $this->db->query("delete from payroll.jenis_pengobatan where 1=1 ".$where);
  
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {

      return false;
    }else{
      return true;
       $this->master->log('delete detail jenis pengobatan');
      
    }
  }
    public function delete_detail_plfobat($data){
    $this->db->trans_start();

    $where="";
    if(isset($data['kode_pengobatan']) && $data['kode_pengobatan'] !=''){

      $where .=" and kode_pengobatan='".$data['kode_pengobatan']."'";
    }

    if(isset($data['kode_golongan']) && $data['kode_golongan'] !=''){

      $where .=" and golongan='".$data['kode_golongan']."'";
    }

    $this->db->query("delete from payroll.plafond_pengobatan where 1=1 ".$where);
  
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
       $this->master->log('delete detail plafond pengobatan');
      
    }
  }

  public function insert_plfobat($data,$dataDetail){

      $this->db->trans_start();

      $sync= $data['sync'];
      if ($sync >= 0){
        $awal=$sync;
        $akhir=$sync;
      }else{
        $awal=0;
        $akhir=count($dataDetail['golongan']) - 1;
      }



      for ($i = $awal ; $i <= $akhir ; $i++  ){
        $nilai = $this->tool_model->getAmount($dataDetail['nilai'][$i]);
        if ($dataDetail['golongan'][$i] != ''){     
          $this->db->query("delete from payroll.plafond_pengobatan where kode_pengobatan='".$data['kode_pengobatan']."' and
                            golongan='".$dataDetail['hid_golongan'][$i]."'" );
          $this->db->query("insert into payroll.plafond_pengobatan
                          (golongan, kode_pengobatan, nilai,flag, insert_date)
                          values
                          ( '".$dataDetail['golongan'][$i]."',
                            '".$data['kode_pengobatan']."',
                            ".$nilai.",
                            '2',
                            now())");
        }
      }
     
      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
         $this->master->log('Tambah plafond pengobatan');
        return true;
      }
   }

    public function update_plfobat_flag($data){
    $this->db->trans_start();
    $this->db->query("update payroll.plafond_pengobatan set flag='1' where kode_pengobatan='".$data['kode_pengobatan']."'");
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('batal Simpan jenis pengobatan');
      return true;
    }
  }

  public function master_plfobat($data){
    $where='';
    if(isset($data['kode_pengobatan']) && $data['kode_pengobatan'] !=''){
      $where .="and  a.kode_pengobatan='".$data['kode_pengobatan']."'";
    }
    $sql= $this->db->query("select a.*,b.nama_organisasi as nama_golongan from payroll.plafond_pengobatan a 
                            left join payroll.master_kelompok_organisasi b on a.golongan=kode_organisasi and b.kelompok_organisasi='5'
                            where 1=1 ".$where);
    return $sql->result(); 
  }

  public function update_flag_pengajuan_obat($param){
    $this->db->trans_start();

    $query1 = $this->db->query("UPDATE payroll.transaksi_pengobatan 
                              SET flag = '1'
                              WHERE no_transaksi = ?",
                              array($param['no_transaksi']));
    //delete approval
    $this->tool_model->delete_approval($param['no_transaksi']);
    //end delete approval
    $container = $param['no_transaksi'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'batal-simpan : transaksi pengobatan obat | '.
    'data : '.$container;
    $this->master->log($string);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function delete_pengajuan_obat($param){
    $this->db->trans_start();

    $query1 = $this->db->query("DELETE FROM payroll.transaksi_pengobatan
                                WHERE no_transaksi = ?",
                                array($param['no_transaksi']));

    $container = $param['no_transaksi'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'delete : transaksi pengajuan obat | '.
    'data : '.$container;
    $this->master->log($string);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function proses_cuti_besar($param,&$status){
    $this->db->trans_start();

  
    $query1 = $this->db->query("DELETE FROM payroll.transaksi_cuti_besar
                                WHERE kode_pt = '".$param['kode_pt']."' 
                                AND no_transaksi = '".$param['no_transaksi']."'");


    $query2 = $this->db->query("INSERT INTO payroll.transaksi_cuti_besar(
                                          kode_pt, lokasi, no_transaksi, no_npk, npk_atasan, gaji_pokok,pengali,total, keterangan, 
                                          tgl_transaksi, periode_awal,periode_akhir, id_posting, flag, insert_date,kode_npk1)
                                  VALUES ('".$param['kode_pt']."', '".$param['lokasi']."', '".$param['no_transaksi']."', '".$param['no_npk']."', 
                                          '".$param['npk_atasan']."',".$param['gapok'].",".$param['pengali'].",".$param['total'].", '".$param['keterangan']."', 
                                          '".$param['tgl_transaksi']."', '".$param['periode_awal']."', 
                                          '".$param['periode_akhir']."','".$this->session->userdata['logged_in']['npk']."', '2', now(), '".$param['npk_setuju']."')
                              "); 

    $this->db->query("update payroll.master_saldo_cuti set status_aktif='0' where kode_npk='".$param['no_npk']."' and periode_awal='".$param['periode_awal']."'
                      and periode_akhir='".$param['periode_akhir']."'  and tipe_cuti='1'");



        //insert authorisasi
        $data['site'] = $param['kode_pt'];
        $data['modul'] = 'Cuti Besar';
        $data['no_transaksi']  =$param['no_transaksi'];
        $data['url_doc'] = 'payroll/cetak_cuti_besar/'.str_replace('/','_',$param['no_transaksi']);
        $data['table'] = 'payroll.transaksi_cuti_besar';
        $data['field'] = 'no_transaksi';

        $tingkat=1;
        $this->db->query("delete from approval where no_transaksi='".$param['no_transaksi']."'");
        if(trim($param['npk_setuju']) !=''){
          $data['no_npk']=$param['npk_setuju'];
          $data['tingkat']=$tingkat++;
          $this->tool_model->add_approval($data);
        }
        if(trim($param['npk_atasan']) !=''){
          $data['no_npk']=$param['npk_atasan'];
          $data['tingkat']=$tingkat++;
          $this->tool_model->add_approval($data);
        }
        $npk_pemohon = $param['no_npk'];
        if(trim($npk_pemohon) !=''){
          $data['no_npk']=$npk_pemohon;
          $data['tingkat']=$tingkat++;
       $data['send'] = 'true';
          $this->tool_model->add_approval($data);
        }
    $container = $param['no_transaksi'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'insert : transaksi cuti Besar | '.
    'data : '.$container;
    $this->master->log($string);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function update_cuti_besar($param,&$status){
    $this->db->trans_start();

    $query1 = $this->db->query("UPDATE payroll.transaksi_cuti_besar
                              SET flag = '1'
                              WHERE no_transaksi = ?",
                              array($param['no_transaksi']));
    $this->db->query("update payroll.master_saldo_cuti set status_aktif='1' where kode_npk='".$param['no_npk']."' and periode_awal='".$param['periode_awal']."'
                      and periode_akhir='".$param['periode_akhir']."'  and tipe_cuti='1'");

        //delete approval
    $this->tool_model->delete_approval($param['no_transaksi']);
    //end delete approval
    $container = $param['no_transaksi'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'batal-simpan : transaksi cuti besar| '.
    'data : '.$container;
    $this->master->log($string);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function delete_cuti_besar($param,&$status){
    $this->db->trans_start();

    $query1 = $this->db->query("DELETE FROM payroll.transaksi_cuti_besar
                                WHERE no_transaksi = ?",
                                array($param['no_transaksi']));

    $container = $param['no_transaksi'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'delete : Delete Cuti Besar| '.
    'data : '.$container;
    $this->master->log($string);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }





























































































































































































































































































































































































  //list saldo cuti
  public function list_saldo_cuti($param){
    $query = $this->db->query("SELECT a.*,b.nama,
                              to_char(b.tgl_masuk,'DD/MM/YYYY') as tgl_masuk,
                              to_char(a.periode_awal,'DD/MM/YYYY') as periode_awal,
                              to_char(a.periode_akhir,'DD/MM/YYYY') as periode_akhir
                              FROM payroll.master_saldo_cuti a
                              LEFT JOIN payroll.master_biodata b ON a.kode_pt = b.kode_pt AND a.kode_npk = b.no_npk
                              WHERE a.kode_pt = '".$param['kode_pt']."'
                              ORDER BY a.kode_npk asc,  a.periode_akhir asc");
    return $query->result();
  }

  public function proses_saldo_cuti($param,&$status){
    $this->db->trans_start();

    $query1 = $this->db->query("SELECT * FROM
                                  (SELECT kode_pt,
                                  no_npk,
                                  tgl_masuk,
                                  DATEDIFF('month',tgl_masuk, now()::date) bulan_kerja
                                  FROM payroll.master_biodata 
                                  WHERE kode_pt = ? AND no_npk != '1234' AND status_gaji = '1' AND  tgl_keluar IS NULL) as subquery",
                                array($param['kode_pt']));

      
    
    foreach ($query1->result() as $row) {

      $saldo_awal = 12;
      $saldo_akhir = 0;
      $interval_awal = 0;
      $interval_akhir = 11;
      $status_aktif = 0;

      $leap = ceil(intval($row->bulan_kerja)/12);
      // if ($row->no_npk == '111100401') {
      //   echo $row->bulan_kerja;
      //   echo '</br>';
      //   echo $leap;
      //   die();
      // }
      
      $tipe_cuti = 0;
   
      for ($i=1; $i <= $leap ; $i++) { 

        if ($i > 1) {
          $interval_awal += 12;
          $interval_akhir += 12;
        }

        if (($leap-1 == $i)|| ($i == $leap)) {
          $status_aktif = 1;
        }

        
        

        $query2 = $this->db->query("SELECT * 
                                  FROM payroll.master_saldo_cuti
                                  WHERE kode_pt = ?
                                  AND kode_npk = ?
                                  AND periode_awal = ?::date + interval '".$interval_awal." month'
                                  AND periode_akhir = ?::date + interval '".$interval_akhir." month'
                                  LIMIT 1",
                                  array($row->kode_pt,
                                  $row->no_npk,
                                  $row->tgl_masuk,
                                  $row->tgl_masuk));

        $query2a = $this->db->query("SELECT tahun_cuti, coalesce(bonus_cuti,0) as bonus_cuti
                                  FROM payroll.master_cuti_tambahan
                                  LIMIT 1");



        $query3 = $this->db->query("DELETE 
                                  FROM payroll.master_saldo_cuti 
                                  WHERE kode_pt = ?
                                  AND kode_npk = ?
                                  AND periode_awal = ?::date + interval '".$interval_awal." month'
                                  AND periode_akhir = ?::date + interval '".$interval_akhir." month'",
                                  array($row->kode_pt,
                                  $row->no_npk,
                                  $row->tgl_masuk,
                                  $row->tgl_masuk));

        

        if ($i == intval($query2a->row('tahun_cuti'))) {
          $query3a = $this->db->query("SELECT * 
                                  FROM payroll.master_saldo_cuti
                                  WHERE kode_pt = ?
                                  AND kode_npk = ?
                                  AND periode_awal = ?::date + interval '".$interval_awal." month'
                                  AND periode_akhir = ?::date + interval '".$interval_akhir." month'
                                  LIMIT 1",
                                  array($row->kode_pt,
                                  $row->no_npk,
                                  $row->tgl_masuk,
                                  $row->tgl_masuk));

          $query3b = $this->db->query("DELETE 
                                  FROM payroll.master_saldo_cuti 
                                  WHERE kode_pt = ?
                                  AND kode_npk = ?
                                  AND periode_awal = ?
                                  AND periode_akhir = ?::date + interval '".(intval($query2a->row('tahun_cuti'))*12)." month'",
                                  array($row->kode_pt,
                                  $row->no_npk,
                                  $row->tgl_masuk,
                                  $row->tgl_masuk));

        }

        if ($query2->num_rows() > 0) {
          $saldo_akhir = $query2->row('realisasi_cuti');
          $status_aktif = $query2->row('status_aktif');
        }

        $query4 = $this->db->query("INSERT INTO payroll.master_saldo_cuti 
                                  VALUES (?,?,?::date + interval '".$interval_awal." month', ?::date + interval '".$interval_akhir." month',?,?,?,?,?)",
                                  array($row->kode_pt,
                                  $row->no_npk,
                                  $row->tgl_masuk,
                                  $row->tgl_masuk,
                                  $saldo_awal,
                                  $saldo_akhir,
                                  $status_aktif,
                                  $tipe_cuti,
                                  '2',
                                  'now()'));

        if ($i == intval($query2a->row('tahun_cuti'))) {
          if ($query2a->num_rows() > 0) {
            $saldo_awal = intval($query2a->row('bonus_cuti'));
            $tipe_cuti = 1;
          }

          if ($query3a->num_rows() > 0) {
            $saldo_akhir = $query2->row('realisasi_cuti');
          }

          $query5 = $this->db->query("INSERT INTO payroll.master_saldo_cuti 
                                  VALUES (?,?,?, ?::date + interval '".(intval($query2a->row('tahun_cuti'))*12)." month',?,?,?,?,?)",
                                  array($row->kode_pt,
                                  $row->no_npk,
                                  $row->tgl_masuk,
                                  $row->tgl_masuk,
                                  $saldo_awal,
                                  $saldo_akhir,
                                  $status_aktif,
                                  $tipe_cuti,
                                  '2',
                                  'now()'));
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

  public function proses_saldo_cuti_semua($param,&$status){
    $this->db->trans_start();

    $query0 = $this->db->query("SELECT kode_pt 
                              FROM accounting.tperusahaan 
                              WHERE grup_detail  = 'D'");

    foreach ($query0->result() as $row0) {

      $query1 = $this->db->query("SELECT * FROM
                                  (SELECT kode_pt,
                                  no_npk,
                                  tgl_masuk,
                                  DATEDIFF('month',tgl_masuk, now()::date) bulan_kerja
                                  FROM payroll.master_biodata 
                                  WHERE kode_pt = ? AND no_npk != '1234' AND status_gaji = '1' AND  tgl_keluar IS NULL) as subquery",
                                array($row0->kode_pt));

      
    
    foreach ($query1->result() as $row) {

      
      $saldo_akhir = 0;
      $interval_awal = 0;
      $interval_akhir = 11;
      $status_aktif = 0;
      $leap = ceil(intval($row->bulan_kerja)/12);
      // if ($row->no_npk == '111100401') {
      //   echo $row->bulan_kerja;
      //   echo '</br>';
      //   echo $leap;
      //   die();
      // }
      
      
   
      for ($i=1; $i <= $leap ; $i++) { 
        $tipe_cuti = 0;
        $saldo_awal = 12;
        if ($i > 1) {
          $interval_awal += 12;
          $interval_akhir += 12;
        }

        if (($leap-1 == $i)|| ($i == $leap)) {
          $status_aktif = 1;
        }

        
        

        $query2 = $this->db->query("SELECT * 
                                  FROM payroll.master_saldo_cuti
                                  WHERE kode_pt = ?
                                  AND kode_npk = ?
                                  AND periode_awal = ?::date + interval '".$interval_awal." month'
                                  AND periode_akhir = ?::date + interval '".$interval_akhir." month'
                                  LIMIT 1",
                                  array($row->kode_pt,
                                  $row->no_npk,
                                  $row->tgl_masuk,
                                  $row->tgl_masuk));

        $query2a = $this->db->query("SELECT tahun_cuti, coalesce(bonus_cuti,0) as bonus_cuti
                                  FROM payroll.master_cuti_tambahan
                                  LIMIT 1");



        $query3 = $this->db->query("DELETE 
                                  FROM payroll.master_saldo_cuti 
                                  WHERE kode_pt = ?
                                  AND kode_npk = ?
                                  AND periode_awal = ?::date + interval '".$interval_awal." month'
                                  AND periode_akhir = ?::date + interval '".$interval_akhir." month'",
                                  array($row->kode_pt,
                                  $row->no_npk,
                                  $row->tgl_masuk,
                                  $row->tgl_masuk));

        

        if ($i == intval($query2a->row('tahun_cuti'))) {
          $query3a = $this->db->query("SELECT * 
                                  FROM payroll.master_saldo_cuti
                                  WHERE kode_pt = ?
                                  AND kode_npk = ?
                                  AND periode_awal = ?::date + interval '".$interval_awal." month'
                                  AND periode_akhir = ?::date + interval '".$interval_akhir." month'
                                  LIMIT 1",
                                  array($row->kode_pt,
                                  $row->no_npk,
                                  $row->tgl_masuk,
                                  $row->tgl_masuk));

          $query3b = $this->db->query("DELETE 
                                  FROM payroll.master_saldo_cuti 
                                  WHERE kode_pt = ?
                                  AND kode_npk = ?
                                  AND periode_awal = ?
                                  AND periode_akhir = ?::date + interval '".(intval($query2a->row('tahun_cuti'))*12)." month'",
                                  array($row->kode_pt,
                                  $row->no_npk,
                                  $row->tgl_masuk,
                                  $row->tgl_masuk));

        }

        if ($query2->num_rows() > 0) {
          $saldo_akhir = $query2->row('realisasi_cuti');
          $status_aktif = $query2->row('status_aktif');
        }

        $query4 = $this->db->query("INSERT INTO payroll.master_saldo_cuti 
                                  VALUES (?,?,?::date + interval '".$interval_awal." month', ?::date + interval '".$interval_akhir." month',?,?,?,?,?)",
                                  array($row->kode_pt,
                                  $row->no_npk,
                                  $row->tgl_masuk,
                                  $row->tgl_masuk,
                                  $saldo_awal,
                                  $saldo_akhir,
                                  $status_aktif,
                                  $tipe_cuti,
                                  '2',
                                  'now()'));

        if ($i == intval($query2a->row('tahun_cuti'))) {
          if ($query2a->num_rows() > 0) {
            $saldo_awal = intval($query2a->row('bonus_cuti'));
            $tipe_cuti = 1;
          }

          if ($query3a->num_rows() > 0) {
            $saldo_akhir = $query2->row('realisasi_cuti');
          }

          $query5 = $this->db->query("INSERT INTO payroll.master_saldo_cuti 
                                  VALUES (?,?,?, ?::date + interval '".(intval($query2a->row('tahun_cuti'))*12)." month',?,?,?,?,?)",
                                  array($row->kode_pt,
                                  $row->no_npk,
                                  $row->tgl_masuk,
                                  $row->tgl_masuk,
                                  $saldo_awal,
                                  $saldo_akhir,
                                  $status_aktif,
                                  $tipe_cuti,
                                  '2',
                                  'now()'));
        }
        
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

  public function report_saldo_cuti($param){
    $query = $this->db->query("SELECT a.*,b.nama,
                              to_char(b.tgl_masuk,'DD/MM/YYYY') as tgl_masuk,
                              to_char(a.periode_awal,'DD/MM/YYYY') as periode_awal,
                              to_char(a.periode_akhir,'DD/MM/YYYY') as periode_akhir
                              FROM payroll.master_saldo_cuti a
                              LEFT JOIN payroll.master_biodata b ON a.kode_pt = b.kode_pt AND a.kode_npk = b.no_npk
                              WHERE a.kode_pt = '".$param['kode_pt']."'
                              ORDER BY a.kode_npk asc, a.periode_awal asc");

    return $query->result();
  }

  //pragma mark trans cuti
  public function record_count_cuti_karyawan($filter) {
    $where = "";
    if ($filter['search'] != ""){
      $where .= " AND a.kode_pt like '%".$filter['search'] ."%'";
      $where .= " OR a.no_npk like'%".$filter['search'] ."%'";                
    }

    $query =  $this->db->query("SELECT *
                              FROM payroll.transaksi_cuti_heading a
                              LEFT JOIN accounting.tperusahaan b ON a.kode_pt = b.kode_pt 
                              WHERE 1=1 ".$where);
    return $query->num_rows();
  }

  public function fetch_data_cuti_karyawan($limit, $offset, $filter) {
    $where = "";
    if ($filter['search'] != ""){
      $where .= " AND a.kode_pt like '%".$filter['search'] ."%'";
      $where .= " OR a.no_npk like'%".$filter['search'] ."%'";                
    }

    if($this->session->userdata('is_admin') =='t'){
      $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
      $where .= " and a.kode_pt in (".$arrayTxt.")";
    }else{
      $where .=" and a.id_posting = '".$this->session->userdata['logged_in']['npk']."'";
    }

    $query =  $this->db->query("SELECT a.kode_pt,
                              b.nama_pt,
                              a.no_npk,
                              a.no_transaksi as no_transaksi,
                              to_char(a.tgl_transaksi,'DD/MM/YYYY') as tgl_transaksi
                              FROM payroll.transaksi_cuti_heading a
                              LEFT JOIN accounting.tperusahaan b ON a.kode_pt = b.kode_pt 
                              WHERE 1=1 ".$where."ORDER BY a.insert_date desc");

    return $query->result() ;
  }

  public function model_last_cuti($param){
    $this->db->trans_start();
    $query = $this->db->query("SELECT (CASE WHEN (trim(substring(no_transaksi from 21 for 3)) IS NULL OR trim(substring(no_transaksi from 21 for 3)) = ' ') 
                              THEN '0' ELSE trim(substring(no_transaksi from 21 for 3)) END) AS no_akhir
                              FROM payroll.transaksi_cuti_heading
                              WHERE trim(substring(no_transaksi from 15 for 5)) = '".$param['kode_pt']."'
                              AND trim(substring(no_transaksi from 9 for 5)) = 'SR-CT'
                              AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_transaksi from 4 for 4)) IS NULL OR trim(substring(no_transaksi from 4 for 4)) = '') 
                                  THEN '0' ELSE trim(substring(no_transaksi from 4 for 4)) 
                                  END) ,'0') as integer) = date_part('year', now())
                              AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_transaksi from 1 for 2)) IS NULL OR trim(substring(no_transaksi from 1 for 2)) = '') 
                                  THEN '0' ELSE trim(substring(no_transaksi from 1 for 2)) 
                                  END) ,'0') as integer) = date_part('month', now())
                              GROUP by no_transaksi ORDER BY no_transaksi desc LIMIT 1");
    $this->db->trans_complete();
    return $query->result();
  }

  public function list_surat($param){
    $table = "";
    $alias = "";
    $order = "";
    $where = "";

    if($param['jenis_surat'] == '2'){
      $table = "payroll.transaksi_cuti_heading";
      $order = "no_transaksi";
      $alias = "";
    } else if($param['jenis_surat'] == '4'){
      $table = "payroll.transaksi_adj_cuti ";
      $order = "no_adj_cuti";
      $alias = ",no_adj_cuti as no_transaksi";
    } else {
      $table = "payroll.transaksi_ijin_karyawan"; 
      $order = "no_transaksi";
      $alias = "";
    }

    if ($param['kode_pt'] != "") {
      $where .= " AND kode_pt = '".$param['kode_pt']."'";
    }

    if ($param['kode_npk1'] != "") {
      $where .= " AND no_npk = '".$param['kode_npk1']."'";
    }

    $query = $this->db->query("SELECT * ".$alias." FROM ".$table."
                              WHERE 1=1 ".$where."
                              ORDER BY ".$order."");

    return $query->result();
  }


  public function calculate_cuti($param){
    $query = $this->db->query("SELECT coalesce(sum(saldo_cuti)-sum(realisasi_cuti),0) as sisa_cuti
                              FROM payroll.master_saldo_cuti a
                              WHERE a.kode_pt = '".$param['kode_pt']."'
                              AND a.kode_npk = '".$param['kode_npk1']."'
                              AND ('".$param['tgl_awal']."' BETWEEN a.periode_awal AND a.periode_akhir
                              OR status_aktif = '1')");
    return $query->result();
  }

  public function list_periode_cuti($param){
    $query = $this->db->query("SELECT to_char(periode_awal,'DD/MM/YYYY') as periode_awal2,
                              to_char(periode_akhir,'DD/MM/YYYY') as periode_akhir2,
                              *
                              FROM payroll.master_saldo_cuti 
                              WHERE kode_npk = '".$param['kode_npk']."'
                              AND realisasi_cuti <= saldo_cuti
                              AND status_aktif = '1'
                              ORDER BY periode_awal2");

    return $query->result();
  }

  public function proses_cuti_karyawan($data){
    $this->db->trans_start();

    $query1 = $this->db->query("DELETE FROM payroll.transaksi_cuti_heading 
                                WHERE kode_pt = ?
                                AND lokasi = ?
                                AND no_transaksi = ?
                                AND no_npk = ?",
                                array($data['kode_pt'],
                                $data['lokasi'],
                                $data['kode_surat'],
                                $data['kode_npk1']));

    $query2 = $this->db->query("INSERT INTO payroll.transaksi_cuti_heading 
                                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                                array(
                                $data['kode_pt'],
                                $data['lokasi'],
                                $data['kode_surat'],
                                $data['kode_npk1'],
                                $data['kode_npk2'],
                                $data['tgl_surat'],
                                $data['keterangan'],
                                'T',
                                '2',
                                $this->session->userdata['logged_in']['npk'],
                                'now()',
                                $data['npk_setuju'],
                                'f',
                                $data['tgl_awal'],
                                $data['tgl_akhir'],
                                $data['jumlah_cuti'],
                                $data['sts_cuti']));

       //insert authorisasi
        $data['site'] = $data['kode_pt'];
        $data['modul'] = 'Cuti Karyawan';
        $data['no_transaksi']  =$data['kode_surat'];
        $data['url_doc'] = 'payroll/cetak_cuti_karyawan/'.$data['kode_pt'].'/'.str_replace('/','_',$data['kode_surat']);
        $data['table'] = 'payroll.transaksi_cuti_karyawan';
        $data['field'] = 'no_transaksi';

        $tingkat=1;
        $this->db->query("delete from approval where no_transaksi='".$data['kode_surat']."'");
        if(trim($data['npk_setuju']) !=''){
          $data['no_npk']=$data['npk_setuju'];
          $data['tingkat']=$tingkat++;
          $this->tool_model->add_approval($data);
        }
        if(trim($data['kode_npk2']) !=''){
          $data['no_npk']=$data['kode_npk2'];
          $data['tingkat']=$tingkat++;
          $this->tool_model->add_approval($data);
        }
        if(trim($data['kode_npk1']) !=''){
          $data['no_npk']=$data['kode_npk1'];
          $data['tingkat']=$tingkat++;
          $data['send'] = 'true';
          $this->tool_model->add_approval($data);
        }

      $container = $data['kode_surat'];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : trans cuti karyawan | '.
      'data : '.$container;
      $this->master->log($string);

      $jml_hari = $data['jumlah_cuti'];
      $sts_cuti = $data['sts_cuti'];
      $this->db->query("DELETE FROM payroll.temp_cuti WHERE no_transaksi = ? AND no_npk = ?",array($data['kode_surat'], $data['kode_npk1']));
      $no_npk = $this->db->query("SELECT * FROM payroll.master_biodata WHERE no_npk = '".$data['kode_npk1']."' AND no_npk != '1234' AND status_gaji = '1' AND (tgl_keluar IS NULL or tgl_keluar >= now())");
      
      if($no_npk->num_rows > 0) {
        foreach ($no_npk->result() as $row_npk) {
          if($sts_cuti == 'CUTI BESAR') {
            $saldo_cuti_besar = $this->db->get_where('payroll.saldo_cuti', array('kode_pt' => $row_npk->kode_pt,'no_npk' => $row_npk->no_npk, 'status_aktif' => 't', 'status_cuti' => 'CUTI BESAR'));
            if($saldo_cuti_besar->num_rows() > 0) {
              if($jml_hari <= $saldo_cuti_besar->row()->saldo_akhir) {
                  $this->db->query("UPDATE payroll.saldo_cuti SET realisasi_cuti=realisasi_cuti+".$jml_hari.", saldo_akhir=".$saldo_cuti_besar->row()->saldo_awal."-(realisasi_cuti+".$jml_hari.") WHERE kode_pt = '".$saldo_cuti_besar->row()->kode_pt."' AND no_npk = '".$saldo_cuti_besar->row()->no_npk."' AND status_cuti = '".$saldo_cuti_besar->row()->status_cuti."';");
                  $this->db->query("INSERT INTO payroll.temp_cuti
                                    VALUES (?,?,?,?,?,?,?,?,?)",
                                    array(
                                    $data['kode_surat'],  
                                    $saldo_cuti_besar->row()->tahun,
                                    $saldo_cuti_besar->row()->no_npk,
                                    $jml_hari,
                                    '2',
                                    $this->session->userdata['logged_in']['npk'],
                                    'now()',
                                    $saldo_cuti_besar->row()->kode_pt,
                                    $saldo_cuti_besar->row()->status_cuti));
                  
              }
            }
          } else {
            $cek_saldo_tahun_ini = $this->db->get_where('payroll.saldo_cuti', array('kode_pt' => $row_npk->kode_pt,'no_npk' => $row_npk->no_npk,'status_cuti' => 'CUTI TAHUNAN'));
            if($cek_saldo_tahun_ini->num_rows() <= 0) {
                $data['kode_pt'] =  $row_npk->kode_pt;
                $data['no_npk']  =  $row_npk->no_npk;  
                $this->model_generate_cuti($data);
            }
            $saldo_cuti = $this->db->order_by('no_npk,tahun ASC')->get_where('payroll.saldo_cuti', array('kode_pt' => $row_npk->kode_pt,'no_npk' => $row_npk->no_npk, 'status_aktif' => 't', 'status_cuti' => 'CUTI TAHUNAN'));
            
            if($saldo_cuti->num_rows() > 0) {
              $i=1;
              foreach ($saldo_cuti->result() as $row_saldo) {
                  
                  if($i==1){
                    $sisa = $row_saldo->saldo_akhir - $jml_hari;
                    if ($row_saldo->saldo_akhir <=0){
                      $real_cuti=0;
                      $sisa = -$jml_hari;
                      if($saldo_cuti->num_rows() == 1) {
                        $real_cuti=$jml_hari;
                      }
                    }else if($sisa <= 0 && $saldo_cuti->num_rows() > 1){
                      $real_cuti = $row_saldo->saldo_akhir; 
                    }else{
                      $real_cuti = $jml_hari;
                    }    
                  }else{           
                    if($sisa < 0) {
                      $real_cuti = abs($sisa);
                    } else {
                      $real_cuti = 0; 
                    } 


                  }
                  
                  $this->db->query("UPDATE payroll.saldo_cuti SET realisasi_cuti= realisasi_cuti+".($real_cuti).", saldo_akhir=".$row_saldo->saldo_awal."- (realisasi_cuti+".($real_cuti).") WHERE kode_pt = '".$row_saldo->kode_pt."' AND no_npk = '".$row_saldo->no_npk."' AND tahun = '".$row_saldo->tahun."' AND status_cuti = '".$row_saldo->status_cuti."';");
                  $this->db->query("INSERT INTO payroll.temp_cuti
                                    VALUES (?,?,?,?,?,?,?,?,?)",
                                    array(
                                    $data['kode_surat'],  
                                    $row_saldo->tahun,
                                    $row_saldo->no_npk,
                                    $real_cuti,
                                    '2',
                                    $this->session->userdata['logged_in']['npk'],
                                    'now()',
                                    $row_saldo->kode_pt,
                                    $row_saldo->status_cuti));
                  $i++;              
              }
            }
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

  /*public function insert_cuti_karyawan($data,&$status){
    $this->db->trans_start();

    $query1 = $this->db->query("DELETE FROM payroll.transaksi_cuti_heading 
                                WHERE kode_pt = ?
                                AND lokasi = ?
                                AND no_transaksi = ?
                                AND no_npk = ?",
                                array($data['kode_pt'],
                                $data['lokasi'],
                                $data['kode_surat'],
                                $data['kode_npk1']));

    $query2 = $this->db->query("INSERT INTO payroll.transaksi_cuti_heading 
                                VALUES (?,?,?,?,?,?,?,?,?,?)",
                                array(
                                $data['kode_pt'],
                                $data['lokasi'],
                                $data['kode_surat'],
                                $data['kode_npk1'],
                                $data['kode_npk2'],
                                $data['tgl_surat'],
                                $data['keterangan'],
                                'T',
                                '2',
                                $this->session->userdata['logged_in']['npk']));
    
    for($i = 0; $i<count($data['periode_awal']) ; $i++){

      $todelete1 = "";
      if (($data['periode_awal'][$i] != $data['kode_hidden'][$i])) {
        $todelete1 = $data['kode_hidden'][$i];
      }else{
        $todelete1 = $data['periode_awal'][$i];
      }

      $query3 = $this->db->query("DELETE FROM payroll.transaksi_cuti_detail 
                                WHERE kode_pt = ?
                                AND lokasi = ?
                                AND no_transaksi = ?
                                AND no_npk = ?
                                AND periode_awal = ?",
                                array($data['kode_pt'],
                                $data['lokasi'],
                                $data['kode_surat'],
                                $data['kode_npk1'],
                                $todelete1));

      $query4 = $this->db->query("INSERT INTO payroll.transaksi_cuti_detail
                                  VALUES (?,?,?,?,?,?,?,?,?,?,?,?)",
                                  array(
                                  $data['kode_pt'],
                                  $data['lokasi'],
                                  $data['kode_surat'],
                                  $data['kode_npk1'],
                                  $data['tgl_awal'][$i],
                                  $data['tgl_akhir'][$i],
                                  $data['jumlah_cuti'][$i],
                                  $data['periode_awal'][$i],
                                  $data['periode_akhir'][$i],
                                  $data['sisa_cuti'][$i],
                                  '2',
                                  $this->session->userdata['logged_in']['npk']));

      $query5 = $this->db->query("UPDATE payroll.master_saldo_cuti
                                SET realisasi_cuti = realisasi_cuti+".$data['jumlah_cuti'][$i]."
                                WHERE kode_pt = ?
                                AND kode_npk = ?
                                AND periode_awal = ?
                                AND periode_akhir = ?",
                                array($param['kode_pt'],
                                $data['kode_npk1'],
                                $data['periode_awal'][$i],
                                $data['periode_akhir'][$i]));

      $query6 = $this->db->query("UPDATE payroll.master_saldo_cuti
                                SET status_aktif = 1
                                WHERE kode_pt = ?
                                AND kode_npk = ?
                                AND periode_awal = ?
                                AND periode_akhir = ?
                                AND realisasi_cuti = saldo_cuti",
                                array($data['kode_pt'],
                                $data['kode_npk1'],
                                $data['periode_awal'][$i],
                                $data['periode_akhir'][$i]));

      $container = $data['periode_awal'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : trans cuti karyawan | '.
      'data : '.$container;
      $this->master->log($string);
    }

    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }*/

  public function update_cuti_karyawan($data){
    //insert detail & header
    $this->db->trans_start();
    $data_cuti = $this->db->get_where('payroll.transaksi_cuti_heading', array('no_transaksi' => $data['kode_surat']));
    if($data_cuti->num_rows > 0) {
      if($data_cuti->row()->flag == '2') {
        $query1 = $this->db->query("UPDATE payroll.transaksi_cuti_heading
                                SET flag = '1'
                                WHERE kode_pt = ?
                                AND no_transaksi = ?
                                AND no_npk = ?",
                                array($data['kode_pt'],
                                $data['kode_surat'],
                                $data['kode_npk1']));

        $data_edit = $this->db->get_where('payroll.temp_cuti', array('no_transaksi' => $data['kode_surat'], 'no_npk' => $data['kode_npk1']));
        if($data_edit->num_rows > 0) {
            foreach ($data_edit->result() as $row_edit) {
                if(trim($row_edit->sts_cuti) == 'CUTI TAHUNAN') {
                  $this->db->query("UPDATE payroll.saldo_cuti SET realisasi_cuti = (realisasi_cuti-".($row_edit->jumlah_hari)."), saldo_akhir= (saldo_awal - (realisasi_cuti-".($row_edit->jumlah_hari)."))  WHERE status_cuti = '".$row_edit->sts_cuti."' AND kode_pt = '".$row_edit->kode_pt."' AND no_npk = '".$row_edit->no_npk."' AND tahun = '".$row_edit->tahun_saldo."';");
                } else {
                  $this->db->query("UPDATE payroll.saldo_cuti SET realisasi_cuti = (realisasi_cuti-".($row_edit->jumlah_hari)."), saldo_akhir= (saldo_awal - (realisasi_cuti-".($row_edit->jumlah_hari)."))  WHERE status_cuti = '".$row_edit->sts_cuti."' AND kode_pt = '".$row_edit->kode_pt."' AND no_npk = '".$row_edit->no_npk."';");
                }
            }
        }
      }
    }
    //delete approval
    $this->tool_model->delete_approval($data['kode_surat']);
    //end delete approval
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'open key : trans cuti karyawan | '.
    'data : '.$data['kode_npk1'];
    
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  /*public function hapus_cuti_karyawan($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode_hidden']) ; $i++){
      $query3 = $this->db->query("DELETE FROM payroll.transaksi_cuti_detail 
                                WHERE kode_pt = ?
                                AND no_transaksi = ?
                                AND no_npk = ?
                                AND periode_awal = ?
                                AND periode_akhir = ?",
                                array($param['kode_pt'],
                                $param['kode_surat'],
                                $param['kode_npk1'],
                                $param['kode_hidden'][$i],
                                $param['periode_akhir'][$i]));

      $query5 = $this->db->query("UPDATE payroll.master_saldo_cuti
                                SET realisasi_cuti = realisasi_cuti-".$param['jumlah_cuti'][$i]."
                                WHERE kode_pt = ?
                                AND kode_npk = ?
                                AND periode_awal = ?
                                AND periode_akhir = ?",
                                array($param['kode_pt'],
                                $param['kode_npk1'],
                                $param['periode_awal'][$i],
                                $param['periode_akhir'][$i]));

      $container = $param['kode_hidden'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'hapus : detail trans cuti karyawan '.$param['kode_npk1'].' | '.
      'data : '.$container;
      $this->master->log($string);
    }

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }*/

  public function delete_cuti_karyawan($data,&$status){
    $this->db->trans_start();

    $query1 = $this->db->query("DELETE FROM payroll.transaksi_cuti_heading 
                                WHERE kode_pt = ?
                                AND no_transaksi = ?
                                AND no_npk = ?",
                                array($data['kode_pt'],
                                $data['kode_surat'],
                                $data['kode_npk1']));

    $query2 = $this->db->query("DELETE FROM payroll.temp_cuti 
                                WHERE no_transaksi = ? AND no_npk = ? AND sts_cuti = ?",
                                array($data['kode_surat'],$data['kode_npk1'],$data['sts_cuti']));

    $container = $data['kode_surat'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'delete : detail trans cuti karyawan | '.
    'data : '.$container;
    $this->master->log($string);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }


  public function heading_cuti_karyawan($param) {
    $no_transaksi = str_replace('_','/',$param['no_transaksi']);

    $query =  $this->db->query("SELECT a.kode_pt,
                              a.no_npk as kode_npk1,
                              a.no_atasan as kode_npk2,
                              a.kode_npk1 as kode_npk3,
                              to_char(a.tgl_transaksi,'DD/MM/YYYY') as tgl_surat,
                              a.no_atasan,
                              a.disetujui,
                              a.keterangan,
                              a.flag,
                              c.nama as nama1,
                              d.nama as nama2,
                              e.nama as nama3,
                              c.kode_dept,
                              c.bagian kode_jabatan,
                              mo3.nama_organisasi as nama_departemen,
                              mo4.nama_organisasi as nama_jabatan,
                              CASE 
                                WHEN a.kode_pt = '10111'
                                THEN b.nama_pt
                                ELSE 
                                  concat((SELECT nama_pt 
                                  FROM accounting.tperusahaan
                                  WHERE kode_pt = (substring(a.kode_pt from 0 for 4)||'00')
                                  LIMIT 1 ),b.nama_pt)
                              END as nama_pt,
                              to_char(a.tgl_mulai,'DD/MM/YYYY') as tgl_awal,
                              to_char(a.tgl_akhir,'DD/MM/YYYY') as tgl_akhir,
                              a.jml_hari as jumlah_hari,
                              a.sts_cuti
                              FROM payroll.transaksi_cuti_heading a
                              LEFT JOIN accounting.tperusahaan b ON a.kode_pt = b.kode_pt
                              LEFT JOIN payroll.master_biodata c ON a.no_npk = c.no_npk
                              LEFT JOIN payroll.master_biodata d ON a.no_atasan = d.no_npk
                              LEFT JOIN payroll.master_biodata e ON a.kode_npk1 = e.no_npk
                              LEFT JOIN (select kode_organisasi,nama_organisasi from payroll.master_kelompok_organisasi where kelompok_organisasi='3' GROUP BY nama_organisasi,kode_organisasi) mo3 ON c.kode_dept = mo3.kode_organisasi 
                              LEFT JOIN payroll.master_kelompok_organisasi mo4 ON c.bagian = mo4.kode_organisasi AND mo4.kelompok_organisasi = '6'
                              WHERE no_transaksi = '".$param['no_transaksi']."'");

    return $query->result() ;
  }

  public function detail_cuti_karyawan($param) {
    $no_transaksi = str_replace('_','/',$param['no_transaksi']);

    $query =  $this->db->query("SELECT 
                              to_char(a.tgl_mulai,'DD/MM/YYYY') as tgl_awal,
                              to_char(a.tgl_akhir,'DD/MM/YYYY') as tgl_akhir,
                              to_char(a.periode_awal,'DD/MM/YYYY') as periode_awal,
                              to_char(a.periode_akhir,'DD/MM/YYYY') as periode_akhir,
                              a.jumlah_hari,
                              a.sisa_periode,
                              a.flag,
                              b.saldo_cuti,
                              (b.realisasi_cuti - a.jumlah_hari) as real_cuti,
                              (b.saldo_cuti - b.realisasi_cuti + a.jumlah_hari) as sisa_cuti
                              FROM payroll.transaksi_cuti_detail a
                              LEFT JOIN payroll.master_saldo_cuti b ON a.kode_pt = b.kode_pt AND a.no_npk = b.kode_npk AND a.periode_awal = b.periode_awal AND a.periode_akhir = b.periode_akhir
                              WHERE no_transaksi = '".$param['no_transaksi']."'");

    return $query->result() ;
  }

  public function report_cuti_karyawan($param){
    $query = $this->db->query("SELECT a.kode_pt,
                              a.no_npk as kode_npk1,
                              a.no_atasan as kode_npk2,
                              to_char(a.tgl_transaksi,'DD/MM/YYYY') as tgl_surat,
                              to_char(a.tgl_mulai,'DD/MM/YYYY') as tgl_mulai,
                              to_char(a.tgl_akhir,'DD/MM/YYYY') as tgl_akhir,
                              to_char(f.periode_awal,'DD/MM/YYYY') as periode_awal,
                              to_char(f.periode_akhir,'DD/MM/YYYY') as periode_akhir,
                              a.no_atasan,
                              a.jml_hari as jumlah_hari,
                              a.disetujui,
                              a.keterangan,
                              a.flag,
                              c.nama as nama_setuju,
                              d.nama as nama_atasan,
                              e.nama as nama_pemohon,
                              c.kode_dept,
                              c.bagian kode_jabatan,
                              mo3.nama_organisasi as nama_departemen,
                              mo1.nama_organisasi as nama_jabatan_setuju,
                              mo2.nama_organisasi as nama_jabatan_atasan,
                              mo4.nama_organisasi as nama_jabatan_pemohon,
                              CASE 
                                WHEN a.kode_pt = '10111'
                                THEN b.nama_pt
                                ELSE 
                                  concat((SELECT nama_pt 
                                  FROM accounting.tperusahaan
                                  WHERE kode_pt = (substring(a.kode_pt from 0 for 4)||'00')
                                  LIMIT 1 ),b.nama_pt)
                              END as nama_pt,p.id_approval as id_approval1,q.id_approval as id_approval2,r.id_approval as id_approval3,
                                to_char(p.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(q.tgl_approval,'DD/MM/YYYY') as tgl_approval2,to_char(r.tgl_approval,'DD/MM/YYYY') as tgl_approval3
                              FROM payroll.transaksi_cuti_heading a
                              LEFT JOIN accounting.tperusahaan b ON a.kode_pt = b.kode_pt
                              LEFT JOIN payroll.master_biodata c ON a.kode_npk1 = c.no_npk
                              LEFT JOIN payroll.master_biodata d ON a.no_atasan = d.no_npk
                              LEFT JOIN payroll.master_biodata e ON a.no_npk = e.no_npk
                               LEFT JOIN payroll.transaksi_cuti_detail f ON a.kode_pt =f.kode_pt AND a.no_transaksi = f.no_transaksi
                              LEFT JOIN payroll.master_kelompok_organisasi mo1 ON c.bagian = mo1.kode_organisasi AND mo1.kelompok_organisasi = '6'
                              LEFT JOIN payroll.master_kelompok_organisasi mo2 ON d.bagian = mo2.kode_organisasi AND mo2.kelompok_organisasi = '6'
                              LEFT JOIN (select kode_organisasi,nama_organisasi from payroll.master_kelompok_organisasi where kelompok_organisasi='3' GROUP BY nama_organisasi,kode_organisasi) mo3 ON e.kode_dept = mo3.kode_organisasi 
                              LEFT JOIN payroll.master_kelompok_organisasi mo4 ON e.bagian = mo4.kode_organisasi AND mo4.kelompok_organisasi = '6'
                              left join approval p on p.no_transaksi=a.no_transaksi and p.no_npk=a.kode_npk1
                              left join approval q on q.no_transaksi=a.no_transaksi and q.no_npk=a.no_atasan
                              left join approval r on r.no_transaksi=a.no_transaksi and r.no_npk=a.no_npk
                              WHERE a.kode_pt = '".$param['kode_pt']."'
                              AND a.no_transaksi = '".$param['kode_surat']."'");
    return $query->result();
  }

  public function report_ijin($param){
    $where ="";
    if ($param['kode_pt'] != "") {
      $where .= " AND a.kode_pt = '".$param['kode_pt']."'";
    }

    if ($param['kode_npk1'] != "") {
      $where .= " AND a.no_npk = '".$param['kode_npk1']."'";
    }

    if ($param['lokasi'] != "") {
      $where .= " AND a.lokasi = '".$param['lokasi']."'";
    }

    if ($param['periode1'] != "" && $param['periode2'] != "") {
      $where .= " AND a.tgl_transaksi BETWEEN '".$param['periode1']."' AND '".$param['periode2']."'";
    }

    $query = $this->db->query("SELECT a.*,b.nama,
                              to_char(a.tgl_transaksi,'DD/MM/YYYY') as tgl_transaksi,
                              to_char(a.tgl_mulai,'DD/MM/YYYY') as tgl_mulai,
                              to_char(a.tgl_akhir,'DD/MM/YYYY') as tgl_akhir
                              FROM payroll.transaksi_ijin_karyawan a
                              LEFT JOIN payroll.master_biodata b ON a.kode_pt = b.kode_pt AND a.no_npk = b.no_npk
                              WHERE 1=1 ".$where."");

    return $query->result();
  }

  public function report_cuti($param){
    $where ="";
    if ($param['kode_pt'] != "") {
      $where .= " AND a.kode_pt = '".$param['kode_pt']."'";
    }

    if ($param['kode_npk1'] != "") {
      $where .= " AND a.no_npk = '".$param['kode_npk1']."'";
    }

    if ($param['lokasi'] != "" && $param['lokasi'] != "3" ) {
      $where .= " AND a.lokasi = '".$param['lokasi']."'";
    }

    if ($param['periode1'] != "" && $param['periode2'] != "") {
      $where .= " AND a.tgl_transaksi BETWEEN '".$param['periode1']."' AND '".$param['periode2']."'";
    }

    if ($param['periode3'] != "" && $param['periode4'] != "") {
      $where .= " AND (a.tgl_mulai BETWEEN '".$param['periode3']."' AND '".$param['periode4']."') OR (a.tgl_akhir BETWEEN '".$param['periode3']."' AND '".$param['periode4']."')";
    }

    if (isset($param['sts_cuti']) && $param['sts_cuti'] != "") {
      $where .= " AND a.sts_cuti = '".$param['sts_cuti']."'";
    }

    $query = $this->db->query("SELECT A .*,b.nama FROM payroll.transaksi_cuti_heading A
                                LEFT JOIN payroll.master_biodata b ON A .kode_pt = b.kode_pt
                                AND A .no_npk = b.no_npk WHERE 1 = 1 ".$where."");

    return $query->result();
  }



  //pragma mark trans ijin
  public function record_count_ijin_karyawan($filter) {
    $where = "";
    if ($filter['search'] != ""){
      $where .= " AND upper(kode_pt) like '%".$filter['search'] ."%'";
      $where .= " OR upper(npk) like'%".$filter['search'] ."%'";                
    }

    $query =  $this->db->query("SELECT *
                              FROM payroll.transaksi_ijin_karyawan a
                              LEFT JOIN accounting.tperusahaan b ON a.kode_pt = b.kode_pt 
                              WHERE 1=1 ".$where);
    return $query->num_rows();
  }

  public function fetch_data_ijin_karyawan($limit, $offset, $filter) {
    $where = "";
    if ($filter['search'] != ""){
      $where .= " AND upper(kode_pt) like '%".$filter['search'] ."%'";
      $where .= " OR upper(npk) like'%".$filter['search'] ."%'";                
    }

    if($this->session->userdata('is_admin') =='t'){
      $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
      $where .= " and a.kode_pt in (".$arrayTxt.")";
    }else{
      $where .=" and a.no_npk = '".$this->session->userdata['logged_in']['npk']."'";
    }

    $query =  $this->db->query("SELECT a.kode_pt,
                              b.nama_pt,
                              a.no_npk,
                              a.no_transaksi as no_transaksi,
                              to_char(a.tgl_transaksi,'DD/MM/YYYY') as tgl_transaksi
                              FROM payroll.transaksi_ijin_karyawan a
                              LEFT JOIN accounting.tperusahaan b ON a.kode_pt = b.kode_pt 
                              WHERE 1=1 ".$where);

    return $query->result() ;
  }

  public function model_last_ijin($param){
    $this->db->trans_start();
    $query = $this->db->query("SELECT (CASE WHEN (trim(substring(no_transaksi from 21 for 3)) IS NULL OR trim(substring(no_transaksi from 21 for 3)) = ' ') 
                              THEN '0' ELSE trim(substring(no_transaksi from 21 for 3)) END) AS no_akhir
                              FROM payroll.transaksi_ijin_karyawan
                              WHERE trim(substring(no_transaksi from 15 for 5)) = '".$param['kode_pt']."'
                              AND trim(substring(no_transaksi from 9 for 5)) = 'SR-IJ'
                              AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_transaksi from 4 for 4)) IS NULL OR trim(substring(no_transaksi from 4 for 4)) = '') 
                                  THEN '0' ELSE trim(substring(no_transaksi from 4 for 4)) 
                                  END) ,'0') as integer) = date_part('year', now())
                              AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_transaksi from 1 for 2)) IS NULL OR trim(substring(no_transaksi from 1 for 2)) = '') 
                                  THEN '0' ELSE trim(substring(no_transaksi from 1 for 2)) 
                                  END) ,'0') as integer) = date_part('month', now())
                              GROUP by no_transaksi ORDER BY no_transaksi desc LIMIT 1");
    $this->db->trans_complete();
    return $query->result();
  }

  public function proses_ijin_karyawan($param,&$status){
    $this->db->trans_start();
    $query1 = $this->db->query("DELETE FROM payroll.transaksi_ijin_karyawan
                                WHERE kode_pt = '".$param['kode_pt']."' 
                                AND no_transaksi = '".$param['kode_surat']."'");

    $query2 = $this->db->query("INSERT INTO payroll.transaksi_ijin_karyawan
                                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                                array($param['kode_pt'],
                                $param['lokasi'],
                                $param['kode_surat'],
                                $param['kode_npk1'],
                                $param['kode_npk2'],
                                $param['tgl_surat'],
                                $param['tgl_awal'],
                                $param['tgl_akhir'],
                                $param['jumlah_hari'],
                                $param['keterangan'],
                                'F',
                                '2','now',$param['npk_setuju']));

    //insert authorisasi
        $data['site'] = $param['kode_pt'];
        $data['modul'] = 'Ijin Karyawan';
        $data['no_transaksi']  =$param['kode_surat'];
        $data['url_doc'] = 'payroll/cetak_ijin_karyawan/'.$param['kode_pt'].'/'.str_replace('/','_',$param['kode_surat']);
        $data['table'] = 'payroll.transaksi_ijin_karyawan';
        $data['field'] = 'no_transaksi';

        $tingkat=1;
        $this->db->query("delete from approval where no_transaksi='".$param['kode_surat']."'");
        if(trim($param['npk_setuju']) !=''){
          $data['no_npk']=$param['npk_setuju'];
          $data['tingkat']=$tingkat++;
          $this->tool_model->add_approval($data);
        }
        if(trim($param['kode_npk2']) !=''){
          $data['no_npk']=$param['kode_npk2'];
          $data['tingkat']=$tingkat++;
          $this->tool_model->add_approval($data);
        }
        if(trim($param['kode_npk1']) !=''){
          $data['no_npk']=$param['kode_npk1'];
          $data['tingkat']=$tingkat++;
       $data['send'] = 'true';
          $this->tool_model->add_approval($data);
        }
    $container = $param['kode_surat'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'insert : transaksi ijin | '.
    'data : '.$container;
    $this->master->log($string);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function update_ijin_karyawan($param,&$status){
    $this->db->trans_start();

    $query1 = $this->db->query("UPDATE payroll.transaksi_ijin_karyawan 
                              SET flag = '1'
                              WHERE no_transaksi = ?",
                              array($param['kode_surat']));
    //delete approval
    $this->tool_model->delete_approval($param['kode_surat']);
    //end delete approval
    $container = $param['kode_surat'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'batal-simpan : transaksi ijin | '.
    'data : '.$container;
    $this->master->log($string);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function delete_ijin_karyawan($param,&$status){
    $this->db->trans_start();

    $query1 = $this->db->query("DELETE FROM payroll.transaksi_ijin_karyawan
                                WHERE no_transaksi = ?",
                                array($param['kode_surat']));
     //delete approval
    $this->tool_model->delete_approval($param['kode_surat']);
    //end delete approval
    $container = $param['kode_surat'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'delete : transaksi ijin | '.
    'data : '.$container;
    $this->master->log($string);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function detail_ijin_karyawan($param) {
    $no_transaksi = str_replace('_','/',$param['no_transaksi']);
    $query =  $this->db->query("SELECT a.kode_pt,
                              a.no_npk as kode_npk1,
                              a.no_atasan as kode_npk2,
                              a.kode_npk1 as kode_npk3,
                              to_char(a.tgl_transaksi,'DD/MM/YYYY') as tgl_surat,
                              to_char(a.tgl_mulai,'DD/MM/YYYY') as tgl_awal,
                              to_char(a.tgl_akhir,'DD/MM/YYYY') as tgl_akhir,
                              a.jumlah_hari as jumlah_hari,
                              a.no_atasan,
                              a.disetujui,
                              a.keterangan,
                              a.flag,
                              c.nama as nama1,
                              d.nama as nama2,
                              e.nama as nama3,
                              c.kode_dept,
                              c.bagian kode_jabatan,
                              mo3.nama_organisasi as nama_departemen,
                              mo4.nama_organisasi as nama_jabatan,
                              CASE 
                                WHEN a.kode_pt = '10111'
                                THEN b.nama_pt
                                ELSE 
                                  concat((SELECT nama_pt 
                                  FROM accounting.tperusahaan
                                  WHERE kode_pt = (substring(a.kode_pt from 0 for 4)||'00')
                                  LIMIT 1 ),b.nama_pt)
                              END as nama_pt
                              FROM payroll.transaksi_ijin_karyawan a
                              LEFT JOIN accounting.tperusahaan b ON a.kode_pt = b.kode_pt
                              LEFT JOIN payroll.master_biodata c ON a.no_npk = c.no_npk
                              LEFT JOIN payroll.master_biodata d ON a.no_atasan = d.no_npk
                              LEFT JOIN payroll.master_biodata e ON a.kode_npk1 = e.no_npk
                              LEFT JOIN (select kode_organisasi,nama_organisasi from payroll.master_kelompok_organisasi where kelompok_organisasi='3' GROUP BY nama_organisasi,kode_organisasi) mo3 ON c.kode_dept = mo3.kode_organisasi 
                              LEFT JOIN payroll.master_kelompok_organisasi mo4 ON c.kode_bagian = mo4.kode_organisasi AND mo4.kelompok_organisasi = '6'
                              WHERE no_transaksi = '".$param['no_transaksi']."'");

    return $query->result() ;
  }

  public function report_ijin_karyawan($param){
    $query = $this->db->query("SELECT a.kode_pt,
                              a.no_npk as kode_npk1,
                              a.no_atasan as kode_npk2,
                              to_char(a.tgl_transaksi,'DD/MM/YYYY') as tgl_surat,
                              to_char(a.tgl_mulai,'DD/MM/YYYY') as tgl_awal,
                              to_char(a.tgl_akhir,'DD/MM/YYYY') as tgl_akhir,
                              a.jumlah_hari as jumlah_hari,
                              a.no_atasan,
                              a.disetujui,
                              a.keterangan,
                              a.flag,
                              c.nama as nama_setuju,
                              d.nama as nama_atasan,
                              e.nama as nama_pemohon,
                              
                              c.kode_dept,
                              c.bagian kode_jabatan,
                              mo3.nama_organisasi as nama_departemen,
                              mo1.nama_organisasi as nama_jabatan_setuju,
                              mo2.nama_organisasi as nama_jabatan_atasan,
                              mo4.nama_organisasi as nama_jabatan_pemohon,
                              CASE 
                                WHEN a.kode_pt = '10111'
                                THEN b.nama_pt
                                ELSE 
                                  concat((SELECT nama_pt 
                                  FROM accounting.tperusahaan
                                  WHERE kode_pt = (substring(a.kode_pt from 0 for 4)||'00')
                                  LIMIT 1 ),b.nama_pt)
                              END as nama_pt,p.id_approval as id_approval1,q.id_approval as id_approval2,r.id_approval as id_approval3,
                                to_char(p.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(q.tgl_approval,'DD/MM/YYYY') as tgl_approval2,to_char(r.tgl_approval,'DD/MM/YYYY') as tgl_approval3
                              FROM payroll.transaksi_ijin_karyawan a
                              LEFT JOIN accounting.tperusahaan b ON a.kode_pt = b.kode_pt

                              LEFT JOIN payroll.master_biodata c ON a.kode_npk1 = c.no_npk
                              LEFT JOIN payroll.master_biodata d ON a.no_atasan = d.no_npk
                              LEFT JOIN payroll.master_biodata e ON a.no_npk = e.no_npk

                              LEFT JOIN payroll.master_kelompok_organisasi mo1 ON c.bagian = mo1.kode_organisasi AND mo1.kelompok_organisasi = '6'
                              LEFT JOIN payroll.master_kelompok_organisasi mo2 ON d.bagian = mo2.kode_organisasi AND mo2.kelompok_organisasi = '6'
                              LEFT JOIN (select kode_organisasi,nama_organisasi from payroll.master_kelompok_organisasi where kelompok_organisasi='3' GROUP BY nama_organisasi,kode_organisasi) mo3 ON e.kode_dept = mo3.kode_organisasi
                              LEFT JOIN payroll.master_kelompok_organisasi mo4 ON e.bagian = mo4.kode_organisasi AND mo4.kelompok_organisasi = '6'
                              left join approval p on p.no_transaksi=a.no_transaksi and p.no_npk=a.kode_npk1
                              left join approval q on q.no_transaksi=a.no_transaksi and q.no_npk=a.no_atasan
                              left join approval r on r.no_transaksi=a.no_transaksi and r.no_npk=a.no_npk
                              WHERE a.kode_pt = '".$param['kode_pt']."'
                              AND a.no_transaksi = '".$param['kode_surat']."'");
    return $query->result();
  }

  //pragma mark jenis benefit
  public function list_jenis_benefit(){
    $query = $this->db->query("SELECT * FROM payroll.master_jenis_benefit 
                              ORDER BY kode_benefit");

    return $query->result();
  }

   public function list_jenis_benefit_golongan($param){
    $query = $this->db->query("SELECT distinct(a.kode_benefit),b.nama_benefit FROM payroll.master_benefit_golongan a
                              LEFT JOIN payroll.master_jenis_benefit b ON a.kode_benefit = b.kode_benefit
                              WHERE a.kode_golongan = '".$param['kode_golongan']."' 
                              ORDER BY a.kode_benefit");

    return $query->result();
  }

  public function list_benefit_karyawan($param){
    $where = "";
    if ($param['kode_pt'] != "") {
      $where .= " AND kode_pt = '".$param['kode_pt']."'";
    }

    if ($param['kode_npk1'] != "") {
      $where .= " AND no_npk = '".$param['kode_npk1']."'";
    }

    $query = $this->db->query("SELECT * FROM payroll.transaksi_benefit_karyawan
                              WHERE 1=1 ".$where."
                              ORDER BY no_transaksi");

    return $query->result();
  }

  public function proses_jenis_benefit($param,&$status){
    $this->db->trans_start();

    $arrs=array_count_values($param['kode_benefit']);
    foreach ($arrs as $key) {
      if ($key > '1') {
        $status="data-double";
        return false;
      }
    }

    $query1 = $this->db->query("DELETE FROM payroll.master_jenis_benefit");

    for($i = 0; $i<count($param['kode_benefit']) ; $i++){
      $query2 = $this->db->query("INSERT INTO payroll.master_jenis_benefit
                                      VALUES (?,?,?,'2')",
                                      array($param['kode_benefit'][$i],
                                      $param['nama_benefit'][$i],
                                      $param['keterangan'][$i]));

      $container = $param['kode_benefit'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : setup jenis benefit | '.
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

  public function insert_jenis_benefit($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode_benefit']) ; $i++){

      if ($param['kode_benefit'][$i] != $param['kode_hidden'][$i]) {
        $todelete = $param['kode_hidden'][$i];
      }else{
        $todelete = $param['kode_benefit'][$i];
      }

      $query2 = $this->db->query("DELETE FROM payroll.master_jenis_benefit 
                                  WHERE kode_benefit = ?",
                                  array($todelete));

      $query3 = $this->db->query("INSERT INTO payroll.master_jenis_benefit
                                      VALUES (?,?,?,'2')",
                                      array($param['kode_benefit'][$i],
                                      $param['nama_benefit'][$i],
                                      $param['keterangan'][$i]));

      $container = $param['kode_benefit'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : setup jenis benefit | '.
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

  public function update_jenis_benefit($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode_benefit']) ; $i++){
      $query1 = $this->db->query("UPDATE payroll.master_jenis_benefit 
                              SET flag = '1'
                              WHERE kode_benefit = ?",
                              array($param['kode_benefit'][$i]));

      $container = $param['kode_benefit'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'batal-simpan : setup jenis benefit | '.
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

  public function hapus_jenis_benefit($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode_benefit']) ; $i++){
      $query1 = $this->db->query("DELETE FROM payroll.master_jenis_benefit
                                WHERE kode_benefit = ?",
                                array($param['kode_benefit'][$i]));

      $container = $param['kode_benefit'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'delete : setup jenis benefit | '.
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

  public function report_jenis_benefit(){
    $query = $this->db->query("SELECT * FROM payroll.master_jenis_benefit");
    return $query->result();
  }

  

  //pragma mark golongan benefit
  public function list_golongan_benefit($param){
    $query = $this->db->query("SELECT a.*,
                              mo5.nama_organisasi as nama_golongan 
                              FROM payroll.master_benefit_golongan a
                              LEFT JOIN payroll.master_kelompok_organisasi mo5 ON a.kode_golongan = mo5.kode_organisasi AND mo5.kelompok_organisasi = '5'
                              WHERE a.kode_benefit = '".$param['kode_benefit']."'
                              ORDER BY a.kode_golongan");

    return $query->result();
  }

  public function proses_golongan_benefit($param,&$status){
    $this->db->trans_start();

    $arrs=array_count_values($param['kode_golongan']);
    foreach ($arrs as $key) {
      if ($key > '1') {
        $status="data-double";
        return false;
      }
    }

    $query1 = $this->db->query("DELETE FROM payroll.master_benefit_golongan
                                WHERE kode_benefit = '".$param['kode_benefit']."'");

    for($i = 0; $i<count($param['kode_golongan']) ; $i++){
      $query2 = $this->db->query("INSERT INTO payroll.master_benefit_golongan
                                      VALUES (?,?,?,'2')",
                                      array($param['kode_benefit'],
                                      $param['kode_golongan'][$i],
                                      $param['tahun'][$i]));

      $container = $param['kode_golongan'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : setup golongan benefit | '.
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

  public function insert_golongan_benefit($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode_golongan']) ; $i++){

      if ($param['kode_golongan'][$i] != $param['kode_hidden'][$i]) {
        $todelete = $param['kode_hidden'][$i];
      }else{
        $todelete = $param['kode_golongan'][$i];
      }

      $query2 = $this->db->query("DELETE FROM payroll.master_benefit_golongan 
                                  WHERE kode_benefit = ?
                                  AND kode_golongan = ?",
                                  array($param['kode_benefit'],
                                  $todelete));

      $query3 = $this->db->query("INSERT INTO payroll.master_benefit_golongan
                                      VALUES (?,?,'2')",
                                      array($param['kode_benefit'],
                                      $param['kode_golongan'][$i],
                                      $param['tahun'][$i]));

      $container = $param['kode_golongan'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : setup golongan benefit | '.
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

  public function update_golongan_benefit($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode_golongan']) ; $i++){
      $query1 = $this->db->query("UPDATE payroll.master_benefit_golongan 
                              SET flag = '1'
                              WHERE kode_benefit = ?
                              AND kode_golongan = ?",
                              array($param['kode_benefit'],
                              $param['kode_golongan'][$i]));

      $container = $param['kode_golongan'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'batal-simpan : setup golongan benefit | '.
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

  public function hapus_golongan_benefit($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode_benefit']) ; $i++){
      $query1 = $this->db->query("DELETE FROM payroll.master_benefit_golongan
                                WHERE kode_benefit = ?
                                AND kode_golongan = ?",
                                array($param['kode_benefit']
                                ,$param['kode_golongan'][$i]));

      $container = $param['kode_golongan'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'delete : setup golongan benefit | '.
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

  public function report_golongan_benefit(){
    $query = $this->db->query("SELECT a.*,
                              mo4.nama_organisasi as nama_golongan,
                              c.nama_benefit
                              FROM payroll.master_benefit_golongan a
                              INNER JOIN payroll.master_kelompok_organisasi mo4 ON a.kode_golongan = mo4.kode_organisasi AND mo4.kelompok_organisasi = '5'
                              INNER JOIN payroll.master_jenis_benefit c ON a.kode_benefit = c.kode_benefit");
    return $query->result();
  }


  //pragma mark trans benefit 
  public function record_count_benefit_karyawan($filter) {
    $where = "";
    if ($filter['search'] != ""){
      $where .= " AND upper(kode_pt) like '%".$filter['search'] ."%'";
      $where .= " OR upper(npk) like'%".$filter['search'] ."%'";                
    }

    $query =  $this->db->query("SELECT *
                              FROM payroll.transaksi_benefit_karyawan a
                              LEFT JOIN accounting.tperusahaan b ON a.kode_pt = b.kode_pt 
                              WHERE 1=1 ".$where);
    return $query->num_rows();
  }

  public function fetch_data_benefit_karyawan($limit, $offset, $filter) {
    $where = "";
    if ($filter['search'] != ""){
      $where .= " AND upper(kode_pt) like '%".$filter['search'] ."%'";
      $where .= " OR upper(npk) like'%".$filter['search'] ."%'";                
    }

    $query =  $this->db->query("SELECT a.kode_pt,
                              b.nama_pt,
                              a.no_npk,
                              a.no_transaksi as no_transaksi,
                              to_char(a.tgl_transaksi,'DD/MM/YYYY') as tgl_transaksi
                              FROM payroll.transaksi_benefit_karyawan a
                              LEFT JOIN accounting.tperusahaan b ON a.kode_pt = b.kode_pt 
                              WHERE 1=1 ".$where);

    return $query->result() ;
  }

  public function model_last_benefit($param){
    $this->db->trans_start();
    $query = $this->db->query("SELECT (CASE WHEN (trim(substring(no_transaksi from 21 for 3)) IS NULL OR trim(substring(no_transaksi from 21 for 3)) = ' ') 
                              THEN '0' ELSE trim(substring(no_transaksi from 21 for 3)) END) AS no_akhir
                              FROM payroll.transaksi_benefit_karyawan
                              WHERE trim(substring(no_transaksi from 15 for 5)) = '".$param['kode_pt']."'
                              AND trim(substring(no_transaksi from 9 for 5)) = 'BN-FT'
                              AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_transaksi from 4 for 4)) IS NULL OR trim(substring(no_transaksi from 4 for 4)) = '') 
                                  THEN '0' ELSE trim(substring(no_transaksi from 4 for 4)) 
                                  END) ,'0') as integer) = date_part('year', now())
                              AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_transaksi from 1 for 2)) IS NULL OR trim(substring(no_transaksi from 1 for 2)) = '') 
                                  THEN '0' ELSE trim(substring(no_transaksi from 1 for 2)) 
                                  END) ,'0') as integer) = date_part('month', now())
                              GROUP by no_transaksi ORDER BY no_transaksi desc LIMIT 1");
    $this->db->trans_complete();
    return $query->result();
  }

  public function proses_benefit_karyawan($param,&$status){
    $this->db->trans_start();

    // $query0 = $this->db->query("SELECT count(*) as count FROM
    //                               (SELECT
    //                               DATEDIFF('year', tgl_masuk, now()::date) as tahun_kerja
    //                               FROM payroll.master_biodata 
    //                               WHERE kode_pt = ? 
    //                               AND no_npk = ? 
    //                               LIMIT 1) as subquery
    //                             WHERE tahun_kerja >= (SELECT tahun FROM payroll.master_benefit_golongan WHERE kode_benefit = ? AND kode_golongan = ? LIMIT 1)",
    //                             array($param['kode_pt'],
    //                             $param['kode_npk1'],
    //                             $param['kode_benefit'],
    //                             $param['kode_golongan']));

    // if (intval($query0->row('count'))> 0) {

      $query0a = $this->db->query("SELECT count(*) as count FROM
                                  (SELECT
                                  a.tgl_transaksi,
                                  b.tahun
                                  FROM payroll.transaksi_benefit_karyawan a
                                  INNER JOIN payroll.master_benefit_golongan b ON a.kode_benefit = b.kode_benefit AND b.kode_golongan = ?
                                  WHERE kode_pt = ? 
                                  AND no_npk = ?
                                  AND a.kode_benefit = ? 
                                  AND a.no_transaksi != ?
                                  LIMIT 1) as subquery
                                WHERE ? <= (tgl_transaksi + (tahun || ' year')::INTERVAL)::date",
                                array($param['kode_golongan'],
                                $param['kode_pt'],
                                $param['kode_npk1'],
                                $param['kode_benefit'],
                                $param['kode_surat'],
                                $param['tgl_surat']));

      if (intval($query0a->row('count'))> 0) {
        $status = "date-elegible";
        return false;
      }


      $query1 = $this->db->query("DELETE FROM payroll.transaksi_benefit_karyawan
                                WHERE kode_pt = '".$param['kode_pt']."' 
                                AND no_transaksi = '".$param['kode_surat']."'");

      $query2 = $this->db->query("INSERT INTO payroll.transaksi_benefit_karyawan
                                VALUES (?,?,?,?,?,?,?,?,?,?)",
                                array($param['kode_pt'],
                                $param['lokasi'],
                                $param['kode_surat'],
                                $param['kode_npk1'],
                                $param['kode_npk2'],
                                $param['tgl_surat'],
                                $param['kode_benefit'],
                                $param['keterangan'],
                                'F',
                                '2'));

      //insert authorisasi
        $data['site'] = $param['kode_pt'];
        $data['modul'] = 'Benefit Karyawan';
        $data['no_transaksi']  =$param['kode_surat'];
        $data['url_doc'] = 'payroll/cetak_benefit_karyawan/'.$param['kode_pt'].'/'.str_replace('/','_',$param['kode_surat']).'/surat';
        $data['table'] = 'payroll.transaksi_benefit_karyawan';
        $data['field'] = 'no_transaksi';

        $tingkat=1;
        $this->db->query("delete from approval where no_transaksi='".$param['kode_surat']."'");
        if(trim($param['kode_npk2']) !=''){
          $data['no_npk']=$param['kode_npk2'];
          $data['tingkat']=$tingkat++;
       $data['send'] = 'true';
          $this->tool_model->add_approval($data);
        }

      $container = $param['kode_surat'];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : transaksi benefit | '.
      'data : '.$container;
      $this->master->log($string);


    // }else{
    //   $status = "not-elegible";
    //   return false;
    // }

    

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }


  public function update_benefit_karyawan($param,&$status){
    $this->db->trans_start();

    $query1 = $this->db->query("UPDATE payroll.transaksi_benefit_karyawan 
                              SET flag = '1'
                              WHERE no_transaksi = ?",
                              array($param['kode_surat']));
    //delete approval
    $this->tool_model->delete_approval($param['kode_surat']);
    //end delete approval
    $container = $param['kode_surat'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'batal-simpan : transaksi benefit | '.
    'data : '.$container;
    $this->master->log($string);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function delete_benefit_karyawan($param,&$status){
    $this->db->trans_start();


    $query1 = $this->db->query("DELETE FROM payroll.transaksi_benefit_karyawan
                                WHERE no_transaksi = ?",
                                array($param['kode_surat']));

    $container = $param['kode_surat'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'delete : transaksi benefit | '.
    'data : '.$container;
    $this->master->log($string);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function detail_benefit_karyawan($param) {
    $no_transaksi = str_replace('_','/',$param['no_transaksi']);
    $query =  $this->db->query("SELECT a.kode_pt,
                              a.no_npk as kode_npk1,
                              a.no_atasan as kode_npk2,
                              to_char(a.tgl_transaksi,'DD/MM/YYYY') as tgl_surat,
                              a.disetujui,
                              a.keterangan,
                              a.flag,
                              c.nama as nama1,
                              d.nama as nama2,
                              c.kode_dept,
                              c.golongan as kode_golongan,
                              mo3.nama_organisasi as nama_departemen,
                              mo4.nama_organisasi as nama_golongan,
                              CASE 
                                WHEN a.kode_pt = '10111'
                                THEN b.nama_pt
                                ELSE 
                                  concat((SELECT nama_pt 
                                  FROM accounting.tperusahaan
                                  WHERE kode_pt = (substring(a.kode_pt from 0 for 4)||'00')
                                  LIMIT 1 ),b.nama_pt)
                              END as nama_pt,
                              e.kode_benefit,
                              e.nama_benefit
                              FROM payroll.transaksi_benefit_karyawan a
                              LEFT JOIN accounting.tperusahaan b ON a.kode_pt = b.kode_pt
                              LEFT JOIN payroll.master_biodata c ON a.kode_pt = c.kode_pt AND a.no_npk = c.no_npk
                              LEFT JOIN payroll.master_biodata d ON a.kode_pt = d.kode_pt AND a.no_atasan = d.no_npk
                              LEFT JOIN payroll.master_jenis_benefit e ON a.kode_benefit = e.kode_benefit
                              LEFT JOIN (select kode_organisasi,nama_organisasi from payroll.master_kelompok_organisasi where kelompok_organisasi='3' GROUP BY nama_organisasi,kode_organisasi) mo3 ON c.kode_dept = mo3.kode_organisasi 
                              LEFT JOIN payroll.master_kelompok_organisasi mo4 ON c.golongan = mo4.kode_organisasi AND mo4.kelompok_organisasi = '5'
                              WHERE no_transaksi = '".$param['no_transaksi']."'");

    return $query->result() ;
  }

  public function report_benefit_karyawan($param){
    $where = "";
    if ($param['kode_pt'] != "") {
      $where .= " AND a.kode_pt = '".$param['kode_pt']."'";
    }

    if ($param['kode_npk1'] != "") {
      $where .= " AND a.no_npk = '".$param['kode_npk1']."'";
    }

    if ($param['lokasi'] != "") {
      $where .= " AND a.lokasi = '".$param['lokasi']."'";
    }

    if ($param['kode_benefit'] != "") {
      $where .= " AND a.kode_benefit = '".$param['kode_benefit']."'";
    }

    if ($param['periode1'] != "" && $param['periode2'] != "") {
      $where .= " AND a.tgl_transaksi BETWEEN '".$param['periode1']."' AND '".$param['periode2']."'";
    }

    if ($param['kode_sk'] != "") {
      $where .= " AND a.no_transaksi = '".$param['kode_sk']."'";
    }

    $query = $this->db->query("SELECT a.*,b.nama,f.nama as nama_atasan ,c.nama_benefit,c.keterangan,z.menimbang,
                              to_char(a.tgl_transaksi,'DD/MM/YYYY') as tgl_transaksi,
                              to_char((a.tgl_transaksi + (e.tahun || ' days')::INTERVAL)::date ,'DD/MM/YYYY') as akhir_transaksi,
                              CASE 
                                WHEN a.kode_pt = '10111'
                                THEN g.nama_pt
                                ELSE 
                                  concat((SELECT nama_pt 
                                  FROM accounting.tperusahaan
                                  WHERE kode_pt = (substring(a.kode_pt from 0 for 4)||'00')
                                  LIMIT 1 ),g.nama_pt)
                              END as nama_pt,q.id_approval as id_approval1,mo4.nama_organisasi as jabatan_atasan,
                               to_char(q.tgl_approval,'DD/MM/YYYY') as tgl_approval1
                              FROM payroll.transaksi_benefit_karyawan a
                              LEFT JOIN accounting.tperusahaan g ON a.kode_pt = g.kode_pt
                              LEFT JOIN payroll.master_biodata b ON a.kode_pt = b.kode_pt AND a.no_npk = b.no_npk
                              LEFT JOIN payroll.master_biodata f ON a.kode_pt = f.kode_pt AND a.no_atasan = f.no_npk
                              LEFT JOIN payroll.master_jenis_benefit c ON a.kode_benefit = c.kode_benefit
                              LEFT JOIN payroll.master_benefit_golongan e ON a.kode_benefit = e.kode_benefit AND b.golongan = e.kode_golongan
                              LEFT JOIN payroll.setup_surat_keputusan z ON z.kode_jenis = '12'
                              LEFT JOIN payroll.master_kelompok_organisasi mo4 ON f.bagian = mo4.kode_organisasi AND mo4.kelompok_organisasi = '6'
                              left join approval q on q.no_transaksi=a.no_transaksi and q.no_npk=a.no_atasan
                              WHERE 1=1 ".$where."");

    return $query->result();
  }

   public function rekap_benefit_karyawan($param){
    $where = "";
    if ($param['kode_pt'] != "") {
      $where .= " AND a.kode_pt = '".$param['kode_pt']."'";
    }

    if ($param['kode_npk1'] != "") {
      $where .= " AND a.no_npk = '".$param['kode_npk1']."'";
    }

    if ($param['lokasi'] != "") {
      $where .= " AND a.lokasi = '".$param['lokasi']."'";
    }

    if ($param['kode_benefit'] != "") {
      $where .= " AND a.kode_benefit = '".$param['kode_benefit']."'";
    }

    if ($param['periode1'] != "" && $param['periode2'] != "") {
      $where .= " AND a.tgl_transaksi BETWEEN '".$param['periode1']."' AND '".$param['periode2']."'";
    }


    $query = $this->db->query("SELECT count(a.no_transaksi) as count,a.kode_benefit,c.nama_benefit
                              FROM payroll.transaksi_benefit_karyawan a
                              LEFT JOIN payroll.master_jenis_benefit c ON a.kode_benefit = c.kode_benefit
                              WHERE 1=1 ".$where."
                              GROUP BY a.kode_benefit,c.nama_benefit");

    return $query->result();
  }

  //pragma mark transaksi aktivitas harian
  public function list_transaksi_harian($data,$limit ='', $offset ='',$filter = 'and') {

    $where = "";
    $limitOffset = "";

    if(isset($data['search']) && $data['search'] != ''){
      $where .= " and  (upper(a.kode_pt) like '%".$data['search'] ."%'";
      $where .= " or upper(c.nama_pt) like '%".$data['search'] ."%'"; 
      $where .= " or upper(a.npk_mandor) like '%".$data['search'] ."%'"; 
      $where .= " or upper(a.no_transaksi) like '%".$data['search'] ."%'"; 
      $where .= " or upper(b.nama) like '%".$data['search'] ."%' )"; 
    }

    if (isset($data['kode_pt']) && $data['kode_pt'] != ""){
      $where .= " and upper(a.kode_pt) = '".$data['kode_pt'] ."' "; 
    }

    if (isset($data['nama_pt']) &&  $data['nama_pt'] != ""){
      $where .= " and upper(c.nama_pt) = '".$data['nama_pt'] ."' ";
    }

    if (isset($data['nama_karyawan']) &&  $data['nama_karyawan'] != ""){
      $where .= " and upper(b.nama) = '".$data['nama_karyawan'] ."' ";
    }

    if ($filter == 'or'){
      if($this->session->userdata('is_admin') =='t'){
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and a.kode_pt in (".$arrayTxt.")";
      }else{
        $where .=" and a.id_posting = '".$this->session->userdata['logged_in']['npk']."'";
      }
    }

    if (isset($data['open_posting']) &&  $data['open_posting'] != ""){
            //karena belum ada posting harian
            //$where .= " and a.tgl_posting_jurnal is  null";

      
        }


        
    if (($limit !='') || ($offset != '')){
      $limitOffset .="limit ".$limit." offset ".$offset;
    }

    $query = $this->db->query("SELECT a.kode_pt,
            a.npk_mandor,
            b.nama,
            to_char(a.tgl_register,'DD/MM/YYYY') as tgl_register,
            CASE 
              WHEN a.kode_pt = '10111'
              THEN c.nama_pt
              ELSE 
                concat((SELECT nama_pt 
                FROM accounting.tperusahaan
                WHERE kode_pt = (substring(a.kode_pt from 0 for 4)||'00')
                LIMIT 1 ),' - ',c.nama_pt)
            END as nama_pt,
            coalesce(d.multiplier,0) as multiplier
            FROM payroll.transaksi_aktifitas_heading a
            LEFT JOIN payroll.master_biodata b on a.npk_mandor = b.no_npk
            LEFT JOIN accounting.tperusahaan c ON a.kode_pt = c.kode_pt
            LEFT JOIN payroll.parameter d ON a.kode_pt = d.kode_pt
            where 1=1
            AND status_closing != '2'
            AND a.status_gaji = '2'
            ".$where."  ORDER BY a.insert_date desc ".$limitOffset);
   
 
    if ($query->num_rows() > 0) {
      return $query->result() ;
    } else { 
      return false;
    }

  } 

  // ---- Daftar kemandoran (payroll/kemandoran) ----
  // Hak lihat sama dengan fetch_dataKemandoran: PT dibatasi bila bukan admin.
  private function where_daftar_mandor($f, &$arg) {
    $w = " WHERE 1=1";
    if ($this->session->userdata['session_hak']['is_admin'] != 't') {
      $w .= " AND a.kode_pt IN (" . implode(',', $this->session->userdata['session_hak_pt']) . ")";
    }
    if (!empty($f['gaji']))   { $w .= " AND a.status_gaji = ?"; $arg[] = $f['gaji']; }
    if (!empty($f['pt']))     { $w .= " AND a.kode_pt = ?"; $arg[] = $f['pt']; }
    if (!empty($f['dept']))   { $w .= " AND a.kode_dept = ?"; $arg[] = $f['dept']; }
    if (!empty($f['cari'])) {
      $w .= " AND (a.npk_mandor ILIKE ? OR c.nama ILIKE ? OR a.ket_mandor ILIKE ? OR k.nama ILIKE ? OR a.npk_kerani ILIKE ?)";
      $q = '%' . $f['cari'] . '%';
      array_push($arg, $q, $q, $q, $q, $q);
    }
    return $w;
  }

  private function dari_daftar_mandor() {
    return " FROM payroll.setup_mandor_heading a
      JOIN accounting.tperusahaan b ON a.kode_pt = b.kode_pt
      JOIN payroll.master_biodata c ON a.npk_mandor = c.no_npk
      LEFT JOIN payroll.master_biodata k ON a.npk_kerani = k.no_npk
      LEFT JOIN (SELECT kode_pt, npk_mandor, count(*) AS anggota FROM payroll.setup_mandor_detail GROUP BY 1, 2) d
        ON d.kode_pt = a.kode_pt AND d.npk_mandor = a.npk_mandor";
  }

  public function daftar_mandor($f, $limit, $offset) {
    $arg = array();
    $w = $this->where_daftar_mandor($f, $arg);
    $urut = array('nama' => 'c.nama', 'anggota' => 'coalesce(d.anggota,0) DESC, c.nama', 'pt' => 'a.kode_pt, c.nama');
    $urut = isset($urut[$f['urut']]) ? $urut[$f['urut']] : 'a.insert_date DESC NULLS LAST, c.nama';
    $arg[] = (int) $limit;
    $arg[] = (int) $offset;
    return $this->db->query("SELECT trim(a.kode_pt) AS kode_pt, trim(b.nama_pt) AS nama_pt, trim(a.npk_mandor) AS npk_mandor,
        trim(c.nama) AS nama_mandor, trim(a.status_gaji) AS status_gaji, trim(a.kode_dept) AS kode_dept,
        (SELECT trim(nama_lokasi) FROM setup_lokasi l WHERE l.kode_lokasi = a.kode_dept LIMIT 1) AS nama_dept,
        trim(a.ket_mandor) AS ket_mandor, trim(a.npk_kerani) AS npk_kerani, trim(k.nama) AS nama_kerani,
        coalesce(d.anggota, 0) AS anggota, to_char(coalesce(a.edit_date, a.insert_date),'DD/MM/YYYY') AS diubah
      " . $this->dari_daftar_mandor() . " $w ORDER BY $urut LIMIT ? OFFSET ?", $arg)->result();
  }

  public function ringkas_daftar_mandor($f) {
    $arg = array();
    $w = $this->where_daftar_mandor($f, $arg);
    return $this->db->query("SELECT count(*) AS jumlah, coalesce(sum(d.anggota),0) AS anggota,
        count(*) FILTER (WHERE coalesce(d.anggota,0) = 0) AS kosong,
        count(*) FILTER (WHERE coalesce(trim(a.npk_kerani),'') = '') AS tanpa_kerani
      " . $this->dari_daftar_mandor() . " $w", $arg)->row();
  }

  public function pilihan_daftar_mandor() {
    $arg = array();
    $w = $this->where_daftar_mandor(array(), $arg);
    $pt = $this->db->query("SELECT DISTINCT trim(a.kode_pt) AS kode, trim(b.nama_pt) AS nama
      FROM payroll.setup_mandor_heading a JOIN accounting.tperusahaan b ON a.kode_pt = b.kode_pt $w ORDER BY 1", $arg)->result();
    $dept = $this->db->query("SELECT trim(kode_lokasi) AS kode, trim(nama_lokasi) AS nama FROM setup_lokasi ORDER BY 1")->result();
    return array('pt' => $pt, 'dept' => $dept);
  }


  // ---- Daftar master biodata (payroll/biodata) ----
  // Hak lihat sama dengan fetch_data: status gaji sesuai hak payroll, PT dibatasi bila bukan admin.
  private function where_daftar_bio($f, &$arg) {
    $hak = $this->session->userdata('session_hak');
    $akt = isset($hak['is_pay_aktivitas']) ? $hak['is_pay_aktivitas'] : '';
    $bul = isset($hak['is_pay_bulanan']) ? $hak['is_pay_bulanan'] : '';
    if ($akt == 't' && $bul == 't')      $gaji = "'2','1',''";
    else if ($akt == 't' && $bul == 'f') $gaji = "'2',''";
    else if ($bul == 't' && $akt == 'f') $gaji = "'1',''";
    else                                 $gaji = "'2',''";
    $w = " WHERE a.status_gaji IN ($gaji)";
    if ($hak['is_admin'] != 't') {
      $w .= " AND a.kode_pt IN (" . implode(',', $this->session->userdata['session_hak_pt']) . ")";
    }
    if (!empty($f['pt']))      { $w .= " AND a.kode_pt = ?"; $arg[] = $f['pt']; }
    if (!empty($f['jenis']))   { $w .= " AND coalesce(a.status_biodata,'KARYAWAN') = ?"; $arg[] = $f['jenis']; }
    if (!empty($f['gaji']))    { $w .= " AND a.status_gaji = ?"; $arg[] = $f['gaji']; }
    if (!empty($f['status']))  { $w .= " AND a.status_karyawan = ?"; $arg[] = $f['status']; }
    if ($f['aktif'] == 'aktif')  $w .= " AND (a.tgl_keluar IS NULL OR a.tgl_keluar > now())";
    if ($f['aktif'] == 'keluar') $w .= " AND a.tgl_keluar <= now()";
    if (!empty($f['cari'])) {
      $w .= " AND (a.no_npk ILIKE ? OR a.nama ILIKE ? OR a.no_ktp ILIKE ?)";
      $q = '%' . $f['cari'] . '%';
      array_push($arg, $q, $q, $q);
    }
    return $w;
  }

  public function daftar_bio($f, $limit, $offset) {
    $arg = array();
    $w = $this->where_daftar_bio($f, $arg);
    $urut = array('nama' => 'a.nama, a.no_npk', 'npk' => 'a.no_npk', 'masuk' => 'a.tgl_masuk DESC NULLS LAST, a.no_npk');
    $urut = isset($urut[$f['urut']]) ? $urut[$f['urut']] : 'a.insert_date DESC NULLS LAST, a.no_npk';
    $arg[] = (int) $limit;
    $arg[] = (int) $offset;
    return $this->db->query("SELECT trim(a.no_npk) AS no_npk, trim(a.nama) AS nama, trim(a.kode_pt) AS kode_pt, trim(c.nama_pt) AS nama_pt,
        coalesce(trim(a.status_biodata),'KARYAWAN') AS status_biodata, a.status_karyawan, a.status_gaji, a.flag,
        a.jenis_kelamin, trim(a.hp) AS hp, to_char(a.tgl_masuk,'DD/MM/YYYY') AS tgl_masuk,
        to_char(a.tgl_keluar,'DD/MM/YYYY') AS tgl_keluar, (a.tgl_keluar IS NOT NULL AND a.tgl_keluar <= now()) AS keluar,
        (a.foto IS NOT NULL AND length(a.foto) > 30) AS ada_foto,
        (SELECT trim(nama_organisasi) FROM payroll.master_kelompok_organisasi e
          WHERE a.bagian = e.kode_organisasi AND e.kelompok_organisasi = '6' LIMIT 1) AS nama_jabatan
      FROM payroll.master_biodata a
      LEFT JOIN accounting.tperusahaan c ON a.kode_pt = c.kode_pt
      $w ORDER BY $urut LIMIT ? OFFSET ?", $arg)->result();
  }

  public function ringkas_daftar_bio($f) {
    $arg = array();
    $w = $this->where_daftar_bio($f, $arg);
    return $this->db->query("SELECT count(*) AS jumlah,
        count(*) FILTER (WHERE a.tgl_keluar IS NULL OR a.tgl_keluar > now()) AS aktif,
        count(*) FILTER (WHERE coalesce(a.status_biodata,'KARYAWAN') = 'KARYAWAN') AS karyawan,
        count(*) FILTER (WHERE a.status_biodata = 'PETANI') AS petani
      FROM payroll.master_biodata a $w", $arg)->row();
  }

  public function pt_daftar_bio() {
    $arg = array();
    $w = $this->where_daftar_bio(array('aktif' => ''), $arg);
    return $this->db->query("SELECT x.kode_pt, trim(c.nama_pt) AS nama_pt FROM
        (SELECT DISTINCT trim(a.kode_pt) AS kode_pt FROM payroll.master_biodata a $w) x
      LEFT JOIN accounting.tperusahaan c ON x.kode_pt = trim(c.kode_pt) ORDER BY x.kode_pt", $arg)->result();
  }

  // ---- Daftar transaksi aktivitas harian (payroll/detail_transaksi_harian) ----
  // Hak lihat sama dengan list_transaksi_harian: admin per PT, selain itu hanya transaksi yang ia input.
  private function where_daftar_harian($f, &$arg) {
    $w = " WHERE a.status_gaji = '2' AND a.status_closing != '2'";
    if ($this->session->userdata('is_admin') == 't') {
      $w .= " AND a.kode_pt IN (" . implode(',', $this->session->userdata['session_hak_pt']) . ")";
    } else {
      $w .= " AND a.id_posting = ?";
      $arg[] = $this->session->userdata['logged_in']['npk'];
    }
    if (!empty($f['pt']))     { $w .= " AND a.kode_pt = ?"; $arg[] = $f['pt']; }
    if (!empty($f['dari']))   { $w .= " AND a.tgl_register >= ?"; $arg[] = $f['dari']; }
    if (!empty($f['sampai'])) { $w .= " AND a.tgl_register < (?::date + 1)"; $arg[] = $f['sampai']; }
    if (!empty($f['status'])) { $w .= " AND a.flag = ?"; $arg[] = $f['status']; }
    if (!empty($f['cari'])) {
      $w .= " AND (a.npk_mandor ILIKE ? OR b.nama ILIKE ? OR a.no_transaksi ILIKE ?)";
      $q = '%' . $f['cari'] . '%';
      array_push($arg, $q, $q, $q);
    }
    return $w;
  }

  public function daftar_harian($f, $limit, $offset) {
    $arg = array();
    $w = $this->where_daftar_harian($f, $arg);
    $urut = ($f['urut'] == 'tanggal') ? 'a.tgl_register DESC, a.insert_date DESC' : 'a.insert_date DESC';
    $arg[] = (int) $limit;
    $arg[] = (int) $offset;
    return $this->db->query("SELECT a.kode_pt, trim(c.nama_pt) AS nama_pt, a.npk_mandor, trim(b.nama) AS nama_mandor,
        to_char(a.tgl_register,'DD/MM/YYYY') AS tgl, extract(isodow from a.tgl_register)::int AS hari,
        trim(l.nama_lokasi) AS nama_dept, a.total, a.flag, to_char(a.insert_date,'DD/MM/YYYY HH24:MI') AS diinput,
        (SELECT count(*) FROM payroll.transaksi_aktifitas_detail d
          WHERE d.kode_pt = a.kode_pt AND d.npk_mandor = a.npk_mandor AND d.tgl_register = a.tgl_register) AS anggota
      FROM payroll.transaksi_aktifitas_heading a
      LEFT JOIN payroll.master_biodata b ON a.npk_mandor = b.no_npk
      LEFT JOIN accounting.tperusahaan c ON a.kode_pt = c.kode_pt
      LEFT JOIN setup_lokasi l ON a.kode_dept = l.kode_lokasi
      $w ORDER BY $urut LIMIT ? OFFSET ?", $arg)->result();
  }

  public function ringkas_daftar_harian($f) {
    $arg = array();
    $w = $this->where_daftar_harian($f, $arg);
    return $this->db->query("SELECT count(*) AS jumlah, coalesce(sum(a.total),0) AS total,
        count(distinct a.npk_mandor) AS mandor,
        sum(CASE WHEN a.flag = '1' THEN 1 ELSE 0 END) AS draft
      FROM payroll.transaksi_aktifitas_heading a
      LEFT JOIN payroll.master_biodata b ON a.npk_mandor = b.no_npk
      $w", $arg)->row();
  }

  public function pt_daftar_harian() {
    $arg = array();
    $w = $this->where_daftar_harian(array(), $arg);
    return $this->db->query("SELECT x.kode_pt, trim(c.nama_pt) AS nama_pt FROM
        (SELECT DISTINCT a.kode_pt FROM payroll.transaksi_aktifitas_heading a $w) x
      LEFT JOIN accounting.tperusahaan c ON x.kode_pt = c.kode_pt ORDER BY x.kode_pt", $arg)->result();
  }

  public function list_kemandoran($param){
    $where = "";
    $where2 = "";

    $inti = (int)$param['kode_pt']-1;
    $plasma = (int)$param['kode_pt']+1;
    if (isset($param['kode_pt']) && $param['kode_pt'] != '') {
       $where .= " and (a.kode_pt = '".$param['kode_pt']."' or a.kode_pt = '".$inti."' or a.kode_pt = '".$plasma."')";
    }

    if ($param['lokasi'] != '') {
       $where .= " and a.lokasi = '".$param['lokasi']."'";
    }

    if ($param['status_gaji']  != '') {
       $where .= " and a.status_gaji = '".$param['status_gaji']."'";
    }

    if ($param['tgl_register']  != '') {
       $where2 .= " and tah.tgl_register = '".$param['tgl_register']."'";
    }

    $query = $this->db->query("SELECT a.npk_mandor, 
                              mb.nama,
                              a.kode_dept,
                              a.status_gaji,
                              tah.npk_mandor as mandor,
                              sl.nama_lokasi as nama_departemen
                              FROM payroll.setup_mandor_heading a
                              LEFT JOIN payroll.master_biodata mb ON a.npk_mandor = mb.no_npk
                              LEFT JOIN setup_lokasi sl ON a.kode_dept = sl.kode_lokasi
                              LEFT JOIN payroll.transaksi_aktifitas_heading tah ON tah.kode_pt='".$param['kode_pt']."' AND a.npk_mandor = tah.npk_mandor ".$where2."
                              WHERE 1=1 ".$where."
                              ORDER BY mb.nama, a.npk_mandor");
    return $query->result();
  }

  public function list_absensi(){
    $query = $this->db->query("SELECT * 
                              FROM payroll.master_kode_absen");
    return $query->result();
  }

  public function check_transaksi_karyawan($param){
    $query = $this->db->query("SELECT 
                                  multiplier,
                                  (CASE 
                                    WHEN ('".$param['tgl_transaksi']."' > (now() + (multiplier || 'days')::INTERVAL)::date) or ('".$param['tgl_transaksi']."' < now() )THEN '1'
                                    ELSE '0'
                                  END) AS to_date
                                  FROM
                                  (SELECT coalesce(multiplier,0) as multiplier
                                  FROM payroll.parameter 
                                  WHERE kode_pt = ?) as subquery
                                  LIMIT 1",
                                array($param['kode_pt']));
    return $query->result();
  }

  public function check_hk_harian($param){
    $query = $this->db->query("SELECT coalesce(sum(hk),0) as total_hk 
                                FROM payroll.transaksi_aktifitas_detail 
                                WHERE no_npk = '".$param['kode_npk']."'
                                AND tgl_register = '".$param['tgl_transaksi']."'
                                union
                                SELECT (coalesce(sum(hk),0) * -1) as total_hk
                                FROM payroll.transaksi_aktifitas_detail 
                                WHERE no_npk = '".$param['kode_npk']."'
                                AND tgl_register = '".$param['tgl_transaksi']."'    
                                AND npk_mandor = '".$param['mandor']."'                          
                                AND kode_pt = '".$param['kode_pt']."' 
                                ");
    return $query->result();
  }

  public function proses_harian_karyawan($data){

    $this->db->trans_start();
    $query1 = $this->db->query("DELETE FROM payroll.transaksi_aktifitas_heading 
                                WHERE kode_pt = ?
                                AND npk_mandor = ?
                                AND tgl_register = ?",
                                array($data['kode_pt'],
                                $data['kode_mandor'],
                                $data['tgl_register']));

    $data['total'] = $this->tool_model->getAmount($data['total']);
    $no_transaksi = $data['kode_pt'].$data['kode_mandor'].$data['tgl_register'].'-2';
    $query2 = $this->db->query("INSERT INTO payroll.transaksi_aktifitas_heading 
                                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                                array(
                                $data['kode_pt'],
                                $data['kode_mandor'],
                                $data['tgl_register'],
                                $data['lokasi'],
                                $data['status_gaji'],
                                $this->session->userdata['logged_in']['npk'],
                                '1',
                                $data['total'],
                                '2',
                                'now()',
                                $data['optionLokasi'],$data['kode_npk1'],$data['kode_npk2'],$data['kode_npk3'],$data['kode_npk4'],$no_transaksi));

    $query3 = $this->db->query("DELETE FROM payroll.transaksi_aktifitas_detail 
                                WHERE kode_pt = ?
                                AND npk_mandor = ?
                                AND tgl_register = ?",
                                array($data['kode_pt'],
                                $data['kode_mandor'],
                                $data['tgl_register']));

    for($i = 0; $i<count($data['kode_npk']) ; $i++){

      $data['nilai_total'][$i]     = $this->tool_model->getAmount($data['nilai_total'][$i]);
      $data['nilai_lembur'][$i]    = $this->tool_model->getAmount($data['nilai_lembur'][$i]);
      $data['nilai_premi'][$i]     = $this->tool_model->getAmount($data['nilai_premi'][$i]);
      $data['nilai_puding'][$i]    = $this->tool_model->getAmount($data['nilai_puding'][$i]);
      $data['nilai_jabatan'][$i]   = $this->tool_model->getAmount($data['nilai_jabatan'][$i]);
      $data['nilai_makan'][$i]     = $this->tool_model->getAmount($data['nilai_makan'][$i]);
      $data['nilai_transport'][$i] = $this->tool_model->getAmount($data['nilai_transport'][$i]);
      $data['jumlah_hk'][$i]       = str_replace(',','.',$data['jumlah_hk'][$i]);
      $data['fisik_hk'][$i]        = str_replace(',','.',$data['fisik_hk'][$i]);
      $data['fisik_barang'][$i]    = str_replace(',','.',$data['fisik_barang'][$i]);
      $data['nilai_pinalti'][$i]   = $this->tool_model->getAmount($data['nilai_pinalti'][$i]);
      $data['luas'][$i]            = $this->tool_model->getAmount($data['luas'][$i]);
      $data['hm_awal'][$i]         = $this->tool_model->getAmount($data['hm_awal'][$i]);
      $data['hm_akhir'][$i]        = $this->tool_model->getAmount($data['hm_akhir'][$i]);
      $data['hasil_hm'][$i]        = $this->tool_model->getAmount($data['hasil_hm'][$i]);

      if($data['periode_panen'][$i] == ''){
          //tidak ada tm, set default biar tidak error
          $data['periode_panen'][$i]='12/12/2016';
      }

      if(trim($data['kode_tm'][$i]) == 'TBM 1'){
          $tm = '-2';
      }else if(trim($data['kode_tm'][$i]) == 'TBM 2'){
          $tm = '-1';
      }else if(trim($data['kode_tm'][$i]) == 'TBM 3'){
          $tm = '0';
      }else{
        
        $tm = preg_replace("/[^0-9]/","",$data['kode_tm'][$i]);
      }
$harganya = $this->tool_model->getAmount($data['harga'][$i]);

      $query4 = $this->db->query("INSERT INTO payroll.transaksi_aktifitas_detail
                                  VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                                  array(
                                  $data['kode_pt'],
                                  $data['kode_mandor'],
                                  $data['tgl_register'],
                                  $data['kode_npk'][$i],
                                  $data['kode_lokasi'][$i],
                                  $data['kode_akt'][$i],
                                  $data['kode_skb'][$i],
                                  $data['kode_barcode'][$i],
                                  $data['kode_absen'][$i],
                                  $data['keterangan'][$i],
                                  $data['jumlah_hk'][$i],
                                  $data['nilai_total'][$i],
                                  $data['fisik_hk'][$i],
                                  $data['satuan'][$i],
                                  $data['nilai_puding'][$i],
                                  $data['nilai_premi'][$i],
                                  $data['nilai_lembur'][$i],
                                  $data['fisik_barang'][$i],
                                  $data['tgl_register'].':'.$data['masuk'][$i],
                                  $data['tgl_register'].':'.$data['pulang'][$i],
                                  $data['nilai_jabatan'][$i],
                                  $data['nilai_makan'][$i],
                                  $data['nilai_transport'][$i],
                                  '2',
                                  'now()',
                                  $data['mandor_asal'][$i],
                                  $data['bulan_tanam'][$i],
                                  $data['tahun_tanam'][$i],
                                  $tm,
                                  $data['nilai_pinalti'][$i],
                                  $data['periode_panen'][$i],$no_transaksi,$data['luas'][$i],$data['jenis_akt'][$i],$harganya,
                                  $data['hm_awal'][$i],
                                  $data['hm_akhir'][$i],
                                  $data['hasil_hm'][$i],
                                  $data['jam_awal'][$i],
                                  $data['jam_akhir'][$i],
                                  $data['total_jam'][$i],
                                  $data['kode_asset'][$i]
                                ));

      //$sqlPenen =  $this->get_grup_panen($data['kode_pt'],$data['kode_akt'][$i]);
      if(trim($data['kode_akt'][$i])=='301012601' || trim($data['kode_akt'][$i])=='206010901'){
        $param['kode_activity'] = $data['kode_akt'][$i];
        if(trim($data['kode_akt'][$i])=='301012601'){
          $param['groupPanen'] = 'PANEN';
        }else{
          $param['groupPanen'] = 'TANAM';
        }        
        $param['kode_blok']       = $data['kode_lokasi'][$i];
        $param['identitas']  = $data['kode_lokasi'][$i];
        $param['site']  = $data['kode_pt'];
        $tgl = explode('/', $data['tgl_register']);
        $param['bulan_trans'] = $tgl[1];
        $param['tahun_trans'] = $tgl[2];
        $param['bulan_tanam'] = $data['bulan_tanam'][$i];
        $param['tahun_tanam'] = $data['tahun_tanam'][$i];
        $param['jumlah'] =  $this->tool_model->getAmount($data['fisik_hk'][$i]);
        $param['tm']=$data['kode_tm'][$i];
        //$this->landclear_model->realisasi_blok($param,'+');
      } 

      $container = $data['kode_npk'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : trans aktitivas detail | '.
      'data : '.$container;
      $this->master->log($string);
    }

     //insert authorisasi
    $data['site'] = $data['kode_pt'];
    $data['modul'] = 'Transaksi Aktifitas Harian Karyawan';
    $data['no_transaksi']  =$no_transaksi;
    $data['url_doc'] = 'payroll/cetak_harian_karyawan/?kode_pt='.$data['kode_pt']."&kode_mandor=".$data['kode_mandor']."&tgl_register=".$data['tgl_register']."&lokasi=".$data['lokasi'];
    $data['table'] = 'payroll.transaksi_aktifitas_heading';
    $data['field'] = 'no_transaksi';

    $tingkat=1;
    $this->db->query("delete from approval where no_transaksi='".$no_transaksi."'");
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

  public function insert_harian_karyawan($data,&$status){
    $this->db->trans_start();

    $query1 = $this->db->query("DELETE FROM payroll.transaksi_aktifitas_heading 
                                WHERE kode_pt = ?
                                AND npk_mandor = ?
                                AND tgl_register = ?",
                                array($data['kode_pt'],
                                $data['kode_mandor'],
                                $data['tgl_register']));

    $data['total'] = $this->tool_model->getAmount($data['total']);
    $no_transaksi = $data['kode_pt'].$data['kode_mandor'].$data['tgl_register'].'-2';
    $query2 = $this->db->query("INSERT INTO payroll.transaksi_aktifitas_heading 
                                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                                array(
                                $data['kode_pt'],
                                $data['kode_mandor'],
                                $data['tgl_register'],
                                $data['lokasi'],
                                $data['status_gaji'],
                                $this->session->userdata['logged_in']['npk'],
                                '1',
                                $data['total'],
                                '2',
                                'now()',
                                $data['optionLokasi'],$data['kode_npk1'],$data['kode_npk2'],$data['kode_npk3'],$data['kode_npk4'],$no_transaksi));
    
    for($i = 0; $i<count($data['kode_npk']) ; $i++){

      $todelete1 = "";
      $todelete2 = "";
      $todelete3 = "";
      $todelete4 = "";
      if(trim($data['kode_tm'][$i]) == 'TBM 1'){
          $tm = '-2';
      }else if(trim($data['kode_tm'][$i]) == 'TBM 2'){
          $tm = '-1';
      }else if(trim($data['kode_tm'][$i]) == 'TBM 3'){
          $tm = '0';
      }else{
        $tm = preg_replace("/[^0-9]/","",$data['kode_tm'][$i]);
        
      }

      if(trim($data['kode_hiddend'][$i]) == 'TBM 1'){
          $kode_hiddend = '-2';
      }else if(trim($data['kode_hiddend'][$i]) == 'TBM 2'){
          $kode_hiddend = '-1';
      }else if(trim($data['kode_hiddend'][$i]) == 'TBM 3'){
          $kode_hiddend = '0';
      }else{
        $kode_hiddend = preg_replace("/[^0-9]/","",$data['kode_hiddend'][$i]);
        
      }
      
      if (($data['kode_npk'][$i] != $data['kode_hiddena'][$i]) || ($data['kode_lokasi'][$i] != $data['kode_hiddenb'][$i]) || ($data['kode_akt'][$i] != $data['kode_hiddenc'][$i]) || ($data['kode_tm'][$i] != $data['kode_hiddend'][$i])) {
        $todelete1 = $data['kode_hiddena'][$i];
        $todelete2 = $data['kode_hiddenb'][$i];
        $todelete3 = $data['kode_hiddenc'][$i];
        $todelete4 = $kode_hiddend;
      }else{
        $todelete1 = $data['kode_npk'][$i];
        $todelete2 = $data['kode_lokasi'][$i];
        $todelete3 = $data['kode_akt'][$i];
        $todelete4 = $tm;
      }

      $query3 = $this->db->query("DELETE FROM payroll.transaksi_aktifitas_detail 
                                WHERE kode_pt = ?
                                AND npk_mandor = ?
                                AND tgl_register = ?
                                AND no_npk = ?
                                AND kode_blok = ?
                                AND kode_activity = ?
                                AND tm = ?",
                                array($data['kode_pt'],
                                $data['kode_mandor'],
                                $data['tgl_register'],
                                $todelete1,
                                $todelete2,
                                $todelete3,
                                $todelete4));

      
      $data['nilai_total'][$i] = $this->tool_model->getAmount($data['nilai_total'][$i]);
      $data['nilai_lembur'][$i] = $this->tool_model->getAmount($data['nilai_lembur'][$i]);
      $data['nilai_premi'][$i] = $this->tool_model->getAmount($data['nilai_premi'][$i]);
      $data['nilai_puding'][$i] = $this->tool_model->getAmount($data['nilai_puding'][$i]);
      $data['nilai_jabatan'][$i] = $this->tool_model->getAmount($data['nilai_jabatan'][$i]);
      $data['nilai_makan'][$i] = $this->tool_model->getAmount($data['nilai_makan'][$i]);
      $data['nilai_transport'][$i] = $this->tool_model->getAmount($data['nilai_transport'][$i]);
      $data['jumlah_hk'][$i] = str_replace(',','.',$data['jumlah_hk'][$i]);
      $data['fisik_hk'][$i] = str_replace(',','.',$data['fisik_hk'][$i]);
      $data['fisik_barang'][$i] = str_replace(',','.',$data['fisik_barang'][$i]);
      $data['nilai_pinalti'][$i] = str_replace(',','.',$data['nilai_pinalti'][$i]);
       
      $query4 = $this->db->query("INSERT INTO payroll.transaksi_aktifitas_detail
                                  VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                                  array(
                                  $data['kode_pt'],
                                  $data['kode_mandor'],
                                  $data['tgl_register'],
                                  $data['kode_npk'][$i],
                                  $data['kode_lokasi'][$i],
                                  $data['kode_akt'][$i],
                                  $data['kode_skb'][$i],
                                  $data['kode_barcode'][$i],
                                  $data['kode_absen'][$i],
                                  $data['keterangan'][$i],
                                  $data['jumlah_hk'][$i],
                                  $data['nilai_total'][$i],
                                  $data['fisik_hk'][$i],
                                  $data['satuan'][$i],
                                  $data['nilai_puding'][$i],
                                  $data['nilai_premi'][$i],
                                  $data['nilai_lembur'][$i],
                                  $data['fisik_barang'][$i],
                                  $data['tgl_register'].':'.$data['masuk'][$i],
                                  $data['tgl_register'].':'.$data['pulang'][$i],
                                  $data['nilai_jabatan'][$i],
                                  $data['nilai_makan'][$i],
                                  $data['nilai_transport'][$i],
                                  '2',
                                  'now()',
                                  $data['mandor_asal'][$i],
                                  $data['bulan_tanam'][$i],
                                  $data['tahun_tanam'][$i],
                                  $tm,
                                  $data['nilai_pinalti'][$i],
                                  $data['periode_panen'][$i],$no_transaksi,$data['luas'][$i],$data['jenis_akt'][$i]));

      //$sqlPenen =  $this->get_grup_panen($data['kode_pt'],$data['kode_akt'][$i]);
      if(trim($data['kode_akt'][$i])=='301012601' || trim($data['kode_akt'][$i])=='206010901'){
        $param['kode_activity'] = $data['kode_akt'][$i];
        if(trim($data['kode_akt'][$i])=='301012601'){
          $param['groupPanen'] = 'PANEN';
        }else{
          $param['groupPanen'] = 'TANAM';
        }   
        $param['kode_blok']       = $data['kode_lokasi'][$i];
        $param['identitas']  = $data['kode_lokasi'][$i];
        $param['site']  = $data['kode_pt'];
        $tgl = explode('/', $data['tgl_register']);
        $param['bulan_trans'] = $tgl[1];
        $param['tahun_trans'] = $tgl[2];
        $param['bulan_tanam'] = $data['bulan_tanam'][$i];
        $param['tahun_tanam'] = $data['tahun_tanam'][$i];
        $param['jumlah'] =  $this->tool_model->getAmount($data['fisik_hk'][$i]);
        $param['tm']=$data['kode_tm'][$i];
        //$this->landclear_model->realisasi_blok($param,'+');

      }

      $container = $data['kode_npk'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : trans harian karyawan | '.
      'data : '.$container;
      $this->master->log($string);
    }

     //insert authorisasi
    $data['site'] = $data['kode_pt'];
    $data['modul'] = 'Transaksi Aktifitas Harian Karyawan';    
    $data['no_transaksi']  =$no_transaksi;
    $data['url_doc'] = 'payroll/cetak_harian_karyawan/?kode_pt='.$data['kode_pt']."&kode_mandor=".$data['kode_mandor']."&tgl_register=".$data['tgl_register']."&lokasi=".$data['lokasi'];
    $data['table'] = 'payroll.transaksi_aktifitas_heading';
    $data['field'] = 'no_transaksi';

    $tingkat=1;
    $this->db->query("delete from approval where no_transaksi='".$no_transaksi."'");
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

  public function update_harian_karyawan($data){
    //insert detail & header
    $this->db->trans_start();
    $query1 = $this->db->query("UPDATE payroll.transaksi_aktifitas_heading
                                SET flag = '1'
                                WHERE kode_pt = ?
                                AND npk_mandor = ?
                                AND tgl_register = ?",
                                array($data['kode_pt'],
                                $data['kode_mandor'],
                                $data['tgl_register']));

    $query2 = $this->db->query("UPDATE payroll.transaksi_aktifitas_detail
                                SET flag = '1'
                                WHERE kode_pt = ?
                                AND npk_mandor = ?
                                AND tgl_register = ?",
                                array($data['kode_pt'],
                                $data['kode_mandor'],
                                $data['tgl_register']));

    $no_transaksi = $data['kode_pt'].$data['kode_mandor'].$data['tgl_register'].'-2';
    //delete approval
    $this->tool_model->delete_approval($no_transaksi);
    //end delete approval

     // update saldo MB dan trsansaksi realiassi panen/pokok
      $sql = $this->db->query("select kode_activity,fisik_hasil,to_char(tgl_register,'DD/MM/YYYY') as tgl_register,
                              bulan_tanam,tahun_tanam,kode_blok,tm
                               from payroll.transaksi_aktifitas_detail 
                              WHERE kode_pt = '".$data['kode_pt']."' and npk_mandor = '".$data['kode_mandor']."' 
                              and date(tgl_register)  = '".$data['tgl_register']."'" );
      foreach ($sql->result() as $row) {
         // start transaksi realisasi panen/pokok
                  //$sqlPenen =  $this->get_grup_panen($data['kode_pt'],$row->kode_activity);
                  if(trim($row->kode_activity)=='301012601' || trim($row->kode_activity)=='206010901'){
                    $param['kode_activity'] = $row->kode_activity;
                    if(trim($row->kode_activity)=='301012601'){
                      $param['groupPanen'] = 'PANEN';
                    }else{
                      $param['groupPanen'] = 'TANAM';
                    } 
                    $param['kode_blok']  = $row->kode_blok;
                    $param['identitas']  = $row->kode_blok;
                    $param['site']  = $data['kode_pt'];
                    $tgl = explode('/', $row->tgl_register);
                    $param['bulan_trans'] = $tgl[1];
                    $param['tahun_trans'] = $tgl[2];
                    $param['bulan_tanam'] = trim($row->bulan_tanam);
                    $param['tahun_tanam'] = $row->tahun_tanam;
                    $param['jumlah'] = $row->fisik_hasil;
                    $param['tm']=$row->tm;
                    //$this->landclear_model->realisasi_blok($param,'-');
                  }                
                // end transaksi realisasi panen/pokok
      }

    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'open key : trans harian | '.
    'data : '.$data['kode_mandor'];
    
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function hapus_harian_karyawan($param,&$status){
    $this->db->trans_start();


    for($i = 0; $i<count($param['kode_hiddena']) ; $i++){
      $query1 = $this->db->query("DELETE FROM payroll.transaksi_aktifitas_detail
                                  WHERE kode_pt = ?
                                  AND npk_mandor = ?
                                  AND tgl_register = ?
                                  AND no_npk = ?
                                  AND kode_blok = ?
                                  AND kode_activity = ?
                                  AND tm = ?",
                                  array($param['kode_pt'],
                                  $param['kode_mandor'],
                                  $param['tgl_register'],
                                  $param['kode_hiddena'][$i],
                                  $param['kode_hiddenb'][$i],
                                  $param['kode_hiddenc'][$i],
                                  $param['kode_hiddend'][$i]));

      $container = $param['kode_hiddena'][$i].'#'.$param['kode_hiddenb'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'hapus : detail trans aktivitas harian '.$param['kode_hiddena'][$i].' | '.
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

  public function delete_harian_karyawan($data,&$status){
    $this->db->trans_start();

    $query1 = $this->db->query("DELETE FROM payroll.transaksi_aktifitas_heading
                                WHERE kode_pt = ?
                                AND npk_mandor = ?
                                AND tgl_register = ?",
                                array($data['kode_pt'],
                                $data['kode_mandor'],
                                $data['tgl_register']));

    $query2 = $this->db->query("DELETE FROM payroll.transaksi_aktifitas_detail
                                WHERE kode_pt = ?
                                AND npk_mandor = ?
                                AND tgl_register = ?",
                                array($data['kode_pt'],
                                $data['kode_mandor'],
                                $data['tgl_register']));

    $container = $data['kode_mandor'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'delete : detail trans aktivitas harian | '.
    'data : '.$container;
    $this->master->log($string);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function harian_heading($param){
    $query = $this->db->query("SELECT a.*,c.nama as nama_mandor, b.nama_lokasi as nama_dept,
                                (CASE
                                  WHEN a.status_gaji = '1' THEN 'Bulanan'
                                  ELSE 'Harian'
                                END) as nama_gaji,e.nama as nama_npk1,f.nama as nama_npk2,g.nama as nama_npk3,h.nama as nama_npk4
                                FROM payroll.transaksi_aktifitas_heading a
                                LEFT JOIN setup_lokasi b ON a.kode_dept = b.kode_lokasi
                                LEFT JOIN payroll.master_biodata c ON a.npk_mandor = c.no_npk

                                left join payroll.master_biodata e on  a.kode_npk1=e.no_npk
                                left join payroll.master_biodata f on  a.kode_npk2=f.no_npk
                                left join payroll.master_biodata g on  a.kode_npk3=g.no_npk
                                left join payroll.master_biodata h on  a.kode_npk4=h.no_npk

                                left join payroll.master_kelompok_organisasi i on e.bagian=i.kode_organisasi and i.kelompok_organisasi='6'
                                left join payroll.master_kelompok_organisasi j on f.bagian=j.kode_organisasi and j.kelompok_organisasi='6'
                                left join payroll.master_kelompok_organisasi k on g.bagian=k.kode_organisasi and k.kelompok_organisasi='6'
                                left join payroll.master_kelompok_organisasi l on h.bagian=l.kode_organisasi and l.kelompok_organisasi='6'

                                left join approval m on m.no_transaksi=a.no_transaksi and m.no_npk=a.kode_npk1
                                left join approval n on n.no_transaksi=a.no_transaksi and n.no_npk=a.kode_npk2
                                left join approval o on o.no_transaksi=a.no_transaksi and o.no_npk=a.kode_npk3
                                left join approval p on p.no_transaksi=a.no_transaksi and p.no_npk=a.kode_npk4

                                WHERE a.kode_pt = ?
                                AND a.npk_mandor = ?
                                AND a.tgl_register = ?",
                              array($param['kode_pt'],
                              $param['kode_mandor'],
                              $param['tgl_transaksi']));
    return $query->result();
  }

  public function harian_detail($param){
    $query = $this->db->query("SELECT a.*,b.nama,c.nilai_hk as hk_asli,
                                to_char(jam_masuk,'HH24:MI') as jam_masuk,
                                to_char(jam_keluar,'HH24:MI') as jam_keluar,to_char(a.periode_panen,'DD/MM/YYYY') as periode_panen,
                                coalesce(to_char(a.jam_awal,'HH24:MI'),'00:00') as jam_awal,
                                coalesce(to_char(a.jam_akhir,'HH24:MI'),'00:00') as jam_akhir,
                                coalesce(to_char(a.tot_jam,'HH24:MI'),'00:00') as tot_jam
                                FROM payroll.transaksi_aktifitas_detail a
                                LEFT JOIN payroll.master_biodata b ON a.no_npk = b.no_npk
                                LEFT JOIN payroll.master_kelompok_pekerjaan c ON a.kode_pt = c.kode_pt AND a.kode_activity = c.kode_activity
                                WHERE a.kode_pt = ?
                                AND a.npk_mandor = ?
                                AND a.tgl_register = ?",
                              array($param['kode_pt'],
                              $param['kode_mandor'],
                              $param['tgl_transaksi']));
    return $query->result();
  }

  //pragma mark trans bulanan
  public function list_transaksi_bulanan($data,$limit ='', $offset ='',$filter = 'and') {

    $where = "";
    $limitOffset = "";

    if(isset($data['search']) && $data['search'] != ''){
      $where .= " and  (upper(a.kode_pt) like '%".$data['search'] ."%'";
      $where .= " or upper(c.nama_pt) like '%".$data['search'] ."%'"; 
      $where .= " or upper(a.no_transaksi) like '%".$data['search'] ."%'";

      $where .= " or upper(b.nama) like '%".$data['search'] ."%') ";  
    }

    if (isset($data['kode_pt']) && $data['kode_pt'] != ""){
      $where .= " and upper(a.kode_pt) = '".$data['kode_pt'] ."' "; 
    }

    if (isset($data['nama_pt']) &&  $data['nama_pt'] != ""){
      $where .= " and upper(c.nama_pt) = '".$data['nama_pt'] ."' ";
    }

    if (isset($data['nama_karyawan']) &&  $data['nama_karyawan'] != ""){
      $where .= " and upper(b.nama) = '".$data['nama_karyawan'] ."' ";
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

    $query = $this->db->query("SELECT a.kode_pt,
            a.npk_mandor,
            b.nama,
            to_char(a.tgl_register,'DD/MM/YYYY') as tgl_register,
            CASE 
              WHEN a.kode_pt = '10111'
              THEN c.nama_pt
              ELSE 
                concat((SELECT nama_pt 
                FROM accounting.tperusahaan
                WHERE kode_pt = (substring(a.kode_pt from 0 for 4)||'00')
                LIMIT 1 ),' - ',c.nama_pt)
            END as nama_pt
            FROM payroll.transaksi_aktifitas_heading a
            LEFT JOIN payroll.master_biodata b on a.npk_mandor = b.no_npk
            LEFT JOIN accounting.tperusahaan c ON a.kode_pt = c.kode_pt
            LEFT JOIN payroll.parameter d ON a.kode_pt = d.kode_pt
            where 1=1
            AND status_closing != '2'
            AND a.status_gaji = '1'
            AND a.flag != '3'
            ".$where."  ORDER BY a.tgl_register desc ".$limitOffset);

    if ($query->num_rows() > 0) {
      return $query->result() ;
    } else { 
      return false;
    }
  }

  public function check_hk_bulanan($param){
    $query = $this->db->query("SELECT coalesce(count(no_npk),0) as total_hk
                                FROM payroll.transaksi_aktifitas_detail_bulanan
                                WHERE no_npk = ?
                                AND tgl_register = ?",
                              array($param['kode_npk'],
                              $param['tgl_transaksi']));
    return $query->result();
  }

  public function proses_bulanan_karyawan($data){
    $this->db->trans_start();
    $no_transaksi = $data['kode_pt'].$data['kode_mandor'].$data['tgl_register'].'-1';
    $query1 = $this->db->query("DELETE FROM payroll.transaksi_aktifitas_heading 
                                WHERE kode_pt = ?
                                AND npk_mandor = ?
                                AND tgl_register = ?",
                                array($data['kode_pt'],
                                $data['kode_mandor'],
                                $data['tgl_register']));

    $query2 = $this->db->query("INSERT INTO payroll.transaksi_aktifitas_heading 
                                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                                array(
                                $data['kode_pt'],
                                $data['kode_mandor'],
                                $data['tgl_register'],
                                $data['lokasi'],
                                $data['status_gaji'],
                                $this->session->userdata['logged_in']['npk'],
                                '1',
                                '0',
                                '2',
                                'now()',
                                $data['optionLokasi'],$data['kode_npk1'],$data['kode_npk2'],$data['kode_npk3'],'',$no_transaksi,null,'f',null,$data['jenis_hari'],
                                $data['tgl_register'].':'.$data['jam_masuk'],$data['tgl_register'].':'.$data['jam_keluar']));

    $query3 = $this->db->query("DELETE FROM payroll.transaksi_aktifitas_detail_bulanan
                                WHERE kode_pt = ?
                                AND npk_mandor = ?
                                AND tgl_register = ?",
                                array($data['kode_pt'],
                                $data['kode_mandor'],
                                $data['tgl_register']));

    for($i = 0; $i<count($data['kode_npk']) ; $i++){

      $data['nilai_lembur'][$i] = $this->tool_model->getAmount($data['nilai_lembur'][$i]);
      $data['nilai_transport'][$i] = $this->tool_model->getAmount($data['nilai_transport'][$i]);

      $query4 = $this->db->query("INSERT INTO payroll.transaksi_aktifitas_detail_bulanan
                                  VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                                  array(
                                  $data['kode_pt'],
                                  $data['kode_mandor'],
                                  $data['tgl_register'],
                                  $data['kode_npk'][$i],
                                  $data['kode_absen'][$i],
                                  $data['nilai_lembur'][$i],
                                  $data['tgl_register'].':'.$data['masuk'][$i],
                                  $data['tgl_register'].':'.$data['pulang'][$i],
                                  '0',
                                  $data['nilai_transport'][$i],
                                  '2',
                                  'now()',
                                  $data['mandor_asal'][$i],$no_transaksi));

      $this->db->query("update payroll.transaksi_aktifitas_detail_bulanan set kode_absen ='K' where kode_absen=''");

      $container = $data['kode_npk'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : trans aktitivas detail bulanan| '.
      'data : '.$container;
      $this->master->log($string);
    }

      //insert authorisasi
    $data['site'] = $data['kode_pt'];
    $data['modul'] = 'Transaksi Aktifitas Bulanan Karyawan';
    $data['no_transaksi']  =$no_transaksi;
    $data['url_doc'] = 'payroll/cetak_bulanan_karyawan/?kode_pt='.$data['kode_pt']."&kode_mandor=".$data['kode_mandor']."&tgl_register=".$data['tgl_register']."&lokasi=".$data['lokasi'];
    $data['table'] = 'payroll.transaksi_aktifitas_heading';
    $data['field'] = 'no_transaksi';

    $tingkat=1;
    $this->db->query("delete from approval where no_transaksi='".$no_transaksi."'");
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

  public function insert_bulanan_karyawan($data,&$status){
    $this->db->trans_start();
    $no_transaksi = $data['kode_pt'].$data['kode_mandor'].$data['tgl_register'].'-1';
    $query1 = $this->db->query("DELETE FROM payroll.transaksi_aktifitas_heading 
                                WHERE kode_pt = ?
                                AND npk_mandor = ?
                                AND tgl_register = ?",
                                array($data['kode_pt'],
                                $data['kode_mandor'],
                                $data['tgl_register']));

    $query2 = $this->db->query("INSERT INTO payroll.transaksi_aktifitas_heading 
                                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                                array(
                                $data['kode_pt'],
                                $data['kode_mandor'],
                                $data['tgl_register'],
                                $data['lokasi'],
                                $data['status_gaji'],
                                $this->session->userdata['logged_in']['npk'],
                                '1',
                                '0',
                                '2',
                                'now()',
                                $data['optionLokasi'],$data['kode_npk1'],$data['kode_npk2'],$data['kode_npk3'],'',$no_transaksi,null,'f',null,$data['jenis_hari'],
                                $data['tgl_register'].':'.$data['jam_masuk'],$data['tgl_register'].':'.$data['jam_keluar']));
    
    for($i = 0; $i<count($data['kode_npk']) ; $i++){

      $todelete1 = "";
      if ($data['kode_npk'][$i] != $data['kode_hiddena'][$i]) {
        $todelete1 = $data['kode_hiddena'][$i];
      }else{
        $todelete1 = $data['kode_npk'][$i];
      }

      $query3 = $this->db->query("DELETE FROM payroll.transaksi_aktifitas_detail 
                                WHERE kode_pt = ?
                                AND npk_mandor = ?
                                AND tgl_register = ?
                                AND no_npk = ?",
                                array($data['kode_pt'],
                                $data['kode_mandor'],
                                $data['tgl_register'],
                                $todelete1));

      

      $data['nilai_lembur'][$i] = $this->tool_model->getAmount($data['nilai_lembur'][$i]);
      $data['nilai_transport'][$i] = $this->tool_model->getAmount($data['nilai_transport'][$i]);

      $query4 = $this->db->query("INSERT INTO payroll.transaksi_aktifitas_detail_bulanan
                                  VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                                  array(
                                  $data['kode_pt'],
                                  $data['kode_mandor'],
                                  $data['tgl_register'],
                                  $data['kode_npk'][$i],
                                  $data['kode_absen'][$i],
                                  $data['nilai_lembur'][$i],
                                  $data['tgl_register'].':'.$data['masuk'][$i],
                                  $data['tgl_register'].':'.$data['pulang'][$i],
                                  '0',
                                  $data['nilai_transport'][$i],
                                  '2',
                                  'now()',
                                  $data['mandor_asal'][$i],$no_transaksi));

      $container = $data['kode_npk'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : trans bulanan karyawan | '.
      'data : '.$container;
      $this->master->log($string);
    }

          //insert authorisasi
    $data['site'] = $data['kode_pt'];
    $data['modul'] = 'Transaksi Aktifitas Bulanan Karyawan';
    $data['no_transaksi']  =$no_transaksi;
    $data['url_doc'] = 'payroll/cetak_bulanan_karyawan/?kode_pt='.$data['kode_pt']."&kode_mandor=".$data['kode_mandor']."&tgl_register=".$data['tgl_register']."&lokasi=".$data['lokasi'];
    $data['table'] = 'payroll.transaksi_aktifitas_heading';
    $data['field'] = 'no_transaksi';

    $tingkat=1;
    $this->db->query("delete from approval where no_transaksi='".$no_transaksi."'");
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

  public function update_bulanan_karyawan($data){
    //insert detail & header
    $this->db->trans_start();
    $query1 = $this->db->query("UPDATE payroll.transaksi_aktifitas_heading
                                SET flag = '1'
                                WHERE kode_pt = ?
                                AND npk_mandor = ?
                                AND tgl_register = ?",
                                array($data['kode_pt'],
                                $data['kode_mandor'],
                                $data['tgl_register']));

    $query2 = $this->db->query("UPDATE payroll.transaksi_aktifitas_detail_bulanan
                                SET flag = '1'
                                WHERE kode_pt = ?
                                AND npk_mandor = ?
                                AND tgl_register = ?",
                                array($data['kode_pt'],
                                $data['kode_mandor'],
                                $data['tgl_register']));

    $no_transaksi = $data['kode_pt'].$data['kode_mandor'].$data['tgl_register'].'-1';
    //delete approval
    $this->tool_model->delete_approval($no_transaksi);
    //end delete approval
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'open key : trans bulanan | '.
    'data : '.$data['kode_mandor'];
    
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function hapus_bulanan_karyawan($param,&$status){
    $this->db->trans_start();


    for($i = 0; $i<count($param['kode_hiddena']) ; $i++){
      $query1 = $this->db->query("DELETE FROM payroll.transaksi_aktifitas_detail_bulanan
                                  WHERE kode_pt = ?
                                  AND npk_mandor = ?
                                  AND tgl_register = ?
                                  AND no_npk = ?",
                                  array($param['kode_pt'],
                                  $param['kode_mandor'],
                                  $param['tgl_register'],
                                  $param['kode_hiddena'][$i]));

      $container = $param['kode_hiddena'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'hapus : detail trans aktivitas bulanan '.$param['kode_hiddena'][$i].' | '.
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

  public function delete_bulanan_karyawan($data,&$status){
    $this->db->trans_start();

    $query1 = $this->db->query("DELETE FROM payroll.transaksi_aktifitas_heading
                                WHERE kode_pt = ?
                                AND npk_mandor = ?
                                AND tgl_register = ?",
                                array($data['kode_pt'],
                                $data['kode_mandor'],
                                $data['tgl_register']));

    $query2 = $this->db->query("DELETE FROM payroll.transaksi_aktifitas_detail_bulanan
                                WHERE kode_pt = ?
                                AND npk_mandor = ?
                                AND tgl_register = ?",
                                array($data['kode_pt'],
                                $data['kode_mandor'],
                                $data['tgl_register']));

    $container = $data['kode_mandor'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'delete : detail trans aktivitas bulanan | '.
    'data : '.$container;
    $this->master->log($string);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

  public function bulanan_heading($param){
    $query = $this->db->query("SELECT a.*,c.nama as nama_mandor, b.nama_lokasi as nama_dept,
                                (CASE
                                  WHEN a.status_gaji = '1' THEN 'Bulanan'
                                  ELSE 'Harian'
                                END) as nama_gaji,e.nama as nama_npk1,f.nama as nama_npk2,g.nama as nama_npk3,a.lokasi as lokasi_trans,
                                to_char(a.jam_masuk,'HH24:MI') as jam_masuk_kantor,
                                to_char(a.jam_keluar,'HH24:MI') as jam_keluar_kantor
                                FROM payroll.transaksi_aktifitas_heading a
                                LEFT JOIN setup_lokasi b ON a.kode_dept = b.kode_lokasi
                                LEFT JOIN payroll.master_biodata c ON a.npk_mandor = c.no_npk

                                 left join payroll.master_biodata e on  a.kode_npk1=e.no_npk
                                left join payroll.master_biodata f on  a.kode_npk2=f.no_npk
                                left join payroll.master_biodata g on  a.kode_npk3=g.no_npk

                                left join payroll.master_kelompok_organisasi i on e.bagian=i.kode_organisasi and i.kelompok_organisasi='6'
                                left join payroll.master_kelompok_organisasi j on f.bagian=j.kode_organisasi and j.kelompok_organisasi='6'
                                left join payroll.master_kelompok_organisasi k on g.bagian=k.kode_organisasi and k.kelompok_organisasi='6'

                                left join approval m on m.no_transaksi=a.no_transaksi and m.no_npk=a.kode_npk1
                                left join approval n on n.no_transaksi=a.no_transaksi and n.no_npk=a.kode_npk2
                                left join approval o on o.no_transaksi=a.no_transaksi and o.no_npk=a.kode_npk3

                                WHERE a.kode_pt = ?
                                AND a.npk_mandor = ?
                                AND a.tgl_register = ?",
                              array($param['kode_pt'],
                              $param['kode_mandor'],
                              $param['tgl_transaksi']));
    return $query->result();
  }

  public function bulanan_detail($param){
    $query = $this->db->query("SELECT a.*,b.nama,
                                to_char(jam_masuk,'HH24:MI') as jam_masuk,
                                to_char(jam_keluar,'HH24:MI') as jam_keluar
                                FROM payroll.transaksi_aktifitas_detail_bulanan a
                                LEFT JOIN payroll.master_biodata b ON a.no_npk = b.no_npk
                                WHERE a.kode_pt = ?
                                AND a.npk_mandor = ?
                                AND a.tgl_register = ?",
                              array($param['kode_pt'],
                              $param['kode_mandor'],
                              $param['tgl_transaksi']));
    return $query->result();
  }


  //pragma mark cuti tambahan
  public function list_cuti_tambahan(){
      $query = $this->db->query("SELECT * FROM payroll.master_cuti_tambahan");

      return $query->result();
  }

  public function list_mandor_detail($param){
    $where = "";
    if ($param['tgl_transaksi'] != "") {
      //$where = " AND c.tgl_register = '".$param['tgl_transaksi']."'";
    }

    $inti = (int)$param['kode_pt']-1;
    $plasma = (int)$param['kode_pt']+1;

    $query = $this->db->query("SELECT a.npk_mandor, 
                              b.kode_pt, 
                              b.no_npk, 
                              b.nama,
                              coalesce(b.t_jabatan,0) as t_jabatan,
                              coalesce(b.t_makan,0) as t_makan,
                              coalesce(b.t_transport,0) as t_transport,
                              c.kode_blok,
                              (select sum(luas) from landclearing.master_blok where kode_pt=b.kode_pt and kode_blok=c.kode_blok ) as luas,
                              c.nama_pekerjaan,
                              coalesce(b.gaji_pokok,0) as gaji_pokok,
                              c.kode_activity,c.tm,c.bulan_tanam,c.tahun_tanam,coalesce(d.nilai_hk,0) as nilai_hk,to_char(c.periode_panen,'DD/MM/YYYY') as periode_panen,e.satuan,c.jenis_pekerjaan,
                              (f.nama_activity ||'-'||e.nama_activity) as nama_activity,
                              c.kode_dept
                              FROM payroll.setup_mandor_detail a 
                              INNER JOIN payroll.setup_mandor_heading c ON a.npk_mandor = c.npk_mandor AND a.kode_pt = c.kode_pt
                              LEFT JOIN payroll.master_biodata b on a.no_npk = b.no_npk  and (a.kode_pt=b.kode_pt or a.kode_pt=substr(b.kode_pt, 1 ,4)||'1' or a.kode_pt=substr(b.kode_pt, 1 ,4)||'2')
                              left join payroll.master_kelompok_pekerjaan d on a.kode_pt=d.kode_pt and c.kode_activity=d.kode_activity and c.kode_dept=d.kode_dept
                              left join accounting.setup_kode_activity e on c.kode_pt=e.kode_pt and c.kode_activity=e.kode_activity 
                              left join accounting.setup_kode_activity f on e.kode_pt=f.kode_pt and e.kode_akumulasi=f.kode_activity 

                              WHERE (a.kode_pt = '".$param['kode_pt']."' or a.kode_pt = '".$inti."' or a.kode_pt = '".$plasma."') 
                              AND a.npk_mandor =  '".$param['kode_mandor']."' 
                              ".$where."
                              ORDER BY b.no_npk");

    
    return $query->result();
  }

  public function proses_cuti_tambahan($param,&$status){
    $this->db->trans_start();

    $query1 = $this->db->query("DELETE FROM payroll.master_cuti_tambahan");

    for($i = 0; $i<count($param['tahun_cuti']) ; $i++){
      $query2 = $this->db->query("INSERT INTO payroll.master_cuti_tambahan
                                      VALUES (?,?,'2')",
                                      array($param['tahun_cuti'][$i],
                                      $param['bonus_cuti'][$i]));

      $container = $param['tahun_cuti'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : setup cuti tambahan | '.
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

  public function insert_cuti_tambahan($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['tahun_cuti']) ; $i++){

      if ($param['tahun_cuti'][$i] != $param['kode_hidden'][$i]) {
        $todelete = $param['kode_hidden'][$i];
      }else{
        $todelete = $param['tahun_cuti'][$i];
      }

      $query2 = $this->db->query("DELETE FROM payroll.master_cuti_tambahan 
                                  WHERE tahun_cuti = ?",
                                  array($todelete));

      $query3 = $this->db->query("INSERT INTO payroll.master_cuti_tambahan
                                      VALUES (?,?,'2')",
                                      array($param['tahun_cuti'][$i],
                                      $param['bonus_cuti'][$i]));

      $container = $param['tahun_cuti'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : setup cuti tambahan | '.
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

  public function update_cuti_tambahan($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['tahun_cuti']) ; $i++){
      $query1 = $this->db->query("UPDATE payroll.master_cuti_tambahan 
                              SET flag = '1'
                              WHERE tahun_cuti = ?",
                              array($param['tahun_cuti'][$i]));

      $container = $param['tahun_cuti'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'batal-simpan : setup cuti tambahan | '.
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

  public function hapus_cuti_tambahan($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['tahun_cuti']) ; $i++){
      $query1 = $this->db->query("DELETE FROM payroll.master_cuti_tambahan
                                WHERE tahun_cuti = ?",
                                array($param['tahun_cuti'][$i]));

      $container = $param['tahun_cuti'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'delete : setup cuti tambahan| '.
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

  public function report_cuti_tambahan(){
    $query = $this->db->query("SELECT * FROM payroll.master_cuti_tambahan");
    return $query->result();
  }




  //pragma mark surat keterangan
  public function list_surat_keterangan(){
    $query = $this->db->query("SELECT * FROM payroll.setup_surat_keputusan 
                              ORDER BY kode_jenis");

    return $query->result();
  }

  public function proses_surat_keterangan($param,&$status){
    $this->db->trans_start();

    $arrs=array_count_values($param['kode_surat']);
    foreach ($arrs as $key) {
      if ($key > '1') {
        $status="data-double";
        return false;
      }
    }

    $query1 = $this->db->query("DELETE FROM payroll.setup_surat_keputusan");

    for($i = 0; $i<count($param['kode_surat']) ; $i++){
      $query2 = $this->db->query("INSERT INTO payroll.setup_surat_keputusan
                                      VALUES (?,?,?,?,'2')",
                                      array($param['kode_surat'][$i],
                                      $param['menimbang'][$i],
                                      $param['mengingat'][$i],
                                      $param['menetapkan'][$i]));

      $container = $param['kode_surat'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : setup surat keterangan | '.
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

  public function insert_surat_keterangan($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode_surat']) ; $i++){

      if ($param['kode_surat'][$i] != $param['kode_hidden'][$i]) {
        $todelete = $param['kode_hidden'][$i];
      }else{
        $todelete = $param['kode_surat'][$i];
      }

      $query2 = $this->db->query("DELETE FROM payroll.setup_surat_keputusan 
                                  WHERE kode_jenis = ?",
                                  array($todelete));

      $query2 = $this->db->query("INSERT INTO payroll.setup_surat_keputusan
                                      VALUES (?,?,?,?,'2')",
                                      array($param['kode_surat'][$i],
                                      $param['menimbang'][$i],
                                      $param['mengingat'][$i],
                                      $param['menetapkan'][$i]));

      $container = $param['kode_surat'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'insert : setup surat keterangan | '.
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

  public function update_surat_keterangan($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode_surat']) ; $i++){
      $query1 = $this->db->query("UPDATE payroll.setup_surat_keputusan 
                              SET flag = '1'
                              WHERE kode_jenis = ?",
                              array($param['kode_surat'][$i]));

      $container = $param['kode_surat'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'batal-simpan : setup surat keterangan | '.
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

  public function hapus_surat_keterangan($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode_surat']) ; $i++){
      $query1 = $this->db->query("DELETE FROM payroll.setup_surat_keputusan
                                WHERE kode_jenis = ?",
                                array($param['kode_surat'][$i]));

      $container = $param['kode_surat'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'delete : setup surat keterangan | '.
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

  public function report_penilaian_karya_karyawan_profile($param){
    $where = "";
    $where2 = "";
    if (isset($param['kode_pt']) && $param['kode_pt'] != '') {
      $where .= " AND a.kode_pt = '".$param['kode_pt']."'";
      $where2 .= " AND kode_pt = '".$param['kode_pt']."'";
    }

    if (isset($param['npk']) && $param['npk'] != '') {
      $where .= " AND a.no_npk = '".$param['npk']."'";
      $where2 .= " AND no_npk = '".$param['npk']."'";
    }

    $query = $this->db->query("SELECT a.kode_pt,a.no_npk,a.tahun,to_char(a.tgl_pk,'DD/MM/YYYY') as tgl_pk,(sum(nilai_pk) / count(1)) as nilai_pk ,
                                e.kategori
                                FROM payroll.transaksi_penilaian_karya a
                                LEFT JOIN payroll.master_biodata b ON a.kode_pt = b.kode_pt AND a.no_npk = b.no_npk
                                LEFT JOIN payroll.master_kategori_penilaian e ON b.bagian  = e.kode_kategori 
                                AND (SELECT (sum(nilai_pk) / count(1)) as nilai_pk FROM payroll.transaksi_penilaian_karya WHERE 1=1 ".$where.") BETWEEN e.awal AND e.akhir
                                WHERE 1=1 ".$where." group by a.tahun,a.tgl_pk,e.kategori,a.kode_pt,a.no_npk");

    return $query->result();
  }

  public function report_peringatan_profile($param){
    $where = "";
    $where2 = "";
    if (isset($param['kode_pt']) && $param['kode_pt'] != '') {
      $where .= " AND kode_pt = '".$param['kode_pt']."'";

    }

    if (isset($param['npk']) && $param['npk'] != '') {
      $where .= " AND npk = '".$param['npk']."'";

    }

    $query = $this->db->query("SELECT kode_pt,npk,sum( case when (jenis_sanksi = '01' ) then 
                                              1
                                              else
                                              0
                                            end
                                          ) as st,
                                       sum( case when (jenis_sanksi = '02' ) then 
                                              1
                                              else
                                              0
                                            end
                                          ) as sp1,
                                        sum( case when (jenis_sanksi = '03' ) then 
                                              1
                                              else
                                              0
                                            end
                                          ) as sp2,
                                        sum( case when (jenis_sanksi = '04' ) then 
                                              1
                                              else
                                              0
                                            end
                                          ) as sp3
                                    from payroll.transaksi_surat_peringatan where 1=1 ".$where."GROUP BY
                                  kode_pt,npk");

    return $query->result();
  }

  public function report_mutasi_karyawan_awal($param) {
    $where = "";
    if (isset($param['kode_sk']) && $param['kode_sk'] != "") {
      $where .= " AND no_sk = '".$param['kode_sk']."'";
    }

    if (isset($param['kode_jenis']) && $param['kode_jenis'] != "") {
      $where .= " AND trs_kry.jenis_transaksi = '".$param['kode_jenis']."'";
    }

    if (isset($param['kode_pt1']) && $param['kode_pt1'] != "") {
      $where .= " AND trs_kry.kode_pt_lama = '".$param['kode_pt1']."'";
    }

    if (isset($param['kode_pt2']) && $param['kode_pt2'] != "") {
      $where .= " AND trs_kry.kode_pt = '".$param['kode_pt2']."'";
    }

    if (isset($param['site']) && $param['site'] != "") {
      $where .= " AND ms_bio.kode_pt = '".$param['site']."'";
    }

    if (isset($param['kode_npk1']) && $param['kode_npk1'] != "") {
      $where .= " AND ms_bio.no_npk = '".$param['kode_npk1']."'";
    }

    if (isset($param['npk']) && $param['npk'] != "") {
      $where .= " AND ms_bio.no_npk = '".$param['npk']."'";
    }

    if (isset($param['kode_status']) && $param['kode_status'] != "") {
      $where .= " AND bio.status_karyawan = '".$param['kode_status']."'";
    }


    if (isset($param['periode1']) && $param['periode1'] != "" && isset($param['periode2']) && $param['periode2'] != "") {
      $where .= " AND (trs_kry.tgl_transaksi BETWEEN '".$param['periode1']."' AND '".$param['periode2']."')";
    }

    if (isset($param['kode_kelompok1']) && $param['kode_kelompok1'] != "") {
      $where .= " AND trs_kry.kode_direktorat_lama = '".$param['kode_jenis']."'";
    }

    if (isset($param['kode_kelompok2']) && $param['kode_kelompok2'] != "") {
      $where .= " AND trs_kry.kode_divisi_lama = '".$param['kode_jenis']."'";
    }

    if (isset($param['kode_kelompok3']) && $param['kode_kelompok3'] != "") {
      $where .= " AND trs_kry.kode_departemen_lama = '".$param['kode_jenis']."'";
    }

    if (isset($param['kode_kelompok4']) && $param['kode_kelompok4'] != "") {
      $where .= " AND trs_kry.kode_bagian_lama = '".$param['kode_jenis']."'";
    }

    if (isset($param['kode_kelompok5']) && $param['kode_kelompok5'] != "") {
      $where .= " AND trs_kry.kode_golongan_lama = '".$param['kode_jenis']."'";
    }

    if (isset($param['nama_jabatan']) && $param['nama_jabatan'] != "") {
      $where .= " AND trs_kry.kode_jabatan_lama = '".$param['kode_jenis']."'";
    }

    if (isset($param['status_gaji']) && $param['status_gaji'] != "") {
      $where .= " AND trs_kry.sts_karyawan = '".$param['status_gaji']."'";
    }

    $query =  $this->db->query("SELECT
                                  ms_bio.no_npk as npk,
                                  ms_bio.nama,
                                  'Awal Masuk' as no_sk,
                                  to_char(ms_bio.tgl_masuk, 'dd/mm/YYYY') AS tgl_awal,
                                  COALESCE((
                                    SELECT to_char(tgl_awal, 'dd/mm/YYYY') FROM payroll.transaksi_karyawan WHERE npk = ms_bio.no_npk ORDER BY tgl_awal asc LIMIT 1
                                  ),'Sekarang') as tgl_akhir,
                                  COALESCE((
                                    SELECT 
                                      to_char(tgl_transaksi, 'dd/mm/YYYY') 
                                    FROM payroll.transaksi_karyawan 
                                      WHERE npk = ms_bio.no_npk AND tgl_awal ::TEXT = (SELECT to_char(tgl_awal, 'dd/mm/YYYY') FROM payroll.transaksi_karyawan WHERE npk = ms_bio.no_npk ORDER BY tgl_awal asc LIMIT 1
                                  )),to_char(ms_bio.tgl_masuk, 'dd/mm/YYYY')) as tgl_transaksi,
                                  COALESCE((
                                    SELECT kode_pt FROM payroll.transaksi_surat_keputusan WHERE npk = ms_bio.no_npk ORDER BY tgl_sk LIMIT 1
                                  ),ms_bio.kode_pt) as kode_pt,
                                  pt.nama_pt,
                                  COALESCE((
                                    SELECT kode_direktorat_lama FROM payroll.transaksi_surat_keputusan WHERE npk = ms_bio.no_npk ORDER BY tgl_sk LIMIT 1
                                  ),ms_bio.direktorat) as kode_direktorat,
                                  mo1.nama_organisasi AS nama_direktorat,
                                  COALESCE((
                                    SELECT kode_divisi_lama FROM payroll.transaksi_surat_keputusan WHERE npk = ms_bio.no_npk ORDER BY tgl_sk LIMIT 1
                                  ),ms_bio.divisi) as kode_divisi,
                                  mo2.nama_organisasi AS nama_divisi,
                                  COALESCE((
                                    SELECT kode_departemen_lama FROM payroll.transaksi_surat_keputusan WHERE npk = ms_bio.no_npk ORDER BY tgl_sk LIMIT 1
                                  ),ms_bio.dept) as kode_departemen,
                                  mo3.nama_organisasi AS nama_departemen,
                                  COALESCE((
                                    SELECT kode_bagian_lama FROM payroll.transaksi_surat_keputusan WHERE npk = ms_bio.no_npk ORDER BY tgl_sk LIMIT 1
                                  ),ms_bio.bagian) as kode_bagian,
                                  mo4.nama_organisasi AS nama_bagian,
                                  COALESCE((
                                    SELECT kode_jabatan_lama FROM payroll.transaksi_surat_keputusan WHERE npk = ms_bio.no_npk ORDER BY tgl_sk LIMIT 1
                                  ),ms_bio.bagian) as kode_jabatan,
                                  mo6.nama_organisasi AS nama_jabatan,
                                  COALESCE((
                                    SELECT kode_golongan_lama FROM payroll.transaksi_surat_keputusan WHERE npk = ms_bio.no_npk ORDER BY tgl_sk LIMIT 1
                                  ),ms_bio.golongan) as kode_golongan,
                                  mo5.nama_organisasi AS nama_golongan,
                                  '-' as TYPE,
                                  ms_bio.kode_pt as kode_pt_saat_ini
                                FROM
                                  payroll.master_biodata ms_bio
                                LEFT JOIN payroll.master_kelompok_organisasi mo1 ON COALESCE((
                                    SELECT kode_direktorat_lama FROM payroll.transaksi_surat_keputusan WHERE npk = ms_bio.no_npk ORDER BY tgl_sk LIMIT 1
                                  ),ms_bio.direktorat) = mo1.kode_organisasi
                                AND mo1.kelompok_organisasi = '1'

                                LEFT JOIN payroll.master_kelompok_organisasi mo2 ON COALESCE((
                                    SELECT kode_divisi_lama FROM payroll.transaksi_surat_keputusan WHERE npk = ms_bio.no_npk ORDER BY tgl_sk LIMIT 1
                                  ),ms_bio.divisi) = mo2.kode_organisasi
                                AND mo2.kelompok_organisasi = '2'
                                LEFT JOIN (
                                  SELECT
                                    kode_organisasi,
                                    nama_organisasi
                                  FROM
                                    payroll.master_kelompok_organisasi
                                  WHERE
                                    kelompok_organisasi = '3'
                                  GROUP BY
                                    nama_organisasi,
                                    kode_organisasi
                                ) mo3 ON COALESCE((
                                    SELECT kode_departemen_lama FROM payroll.transaksi_surat_keputusan WHERE npk = ms_bio.no_npk ORDER BY tgl_sk LIMIT 1
                                  ),ms_bio.dept) = mo3.kode_organisasi

                                LEFT JOIN payroll.master_kelompok_organisasi mo4 ON COALESCE((
                                    SELECT kode_bagian_lama FROM payroll.transaksi_surat_keputusan WHERE npk = ms_bio.no_npk ORDER BY tgl_sk LIMIT 1
                                  ),ms_bio.bagian) = mo4.kode_organisasi
                                AND mo4.kelompok_organisasi = '4'

                                LEFT JOIN payroll.master_kelompok_organisasi mo6 ON COALESCE((
                                    SELECT kode_jabatan_lama FROM payroll.transaksi_surat_keputusan WHERE npk = ms_bio.no_npk ORDER BY tgl_sk LIMIT 1
                                  ),ms_bio.bagian) = mo6.kode_organisasi
                                AND mo6.kelompok_organisasi = '6'

                                LEFT JOIN payroll.master_kelompok_organisasi mo5 ON COALESCE((
                                    SELECT kode_golongan_lama FROM payroll.transaksi_surat_keputusan WHERE npk = ms_bio.no_npk ORDER BY tgl_sk LIMIT 1
                                  ),ms_bio.golongan) = mo5.kode_organisasi
                                AND mo5.kelompok_organisasi = '5'
                                LEFT JOIN accounting.tperusahaan pt ON ms_bio.kode_pt = pt.kode_pt
                                Inner join (SELECT a.kode_pt,a.npk,a.jenis_transaksi,a.sts_karyawan ,a.kode_direktorat_lama,a.kode_divisi_lama,
                                                a.kode_departemen_lama,a.kode_bagian_lama,a.kode_golongan_lama,a.kode_jabatan_lama,b.tgl_transaksi,a.kode_pt_lama
                                         FROM   payroll.transaksi_surat_keputusan a
                                         inner join payroll.transaksi_karyawan b on a.no_sk=b.no_sk
                               
                                         group by a.kode_pt,a.npk,a.jenis_transaksi,a.sts_karyawan,a.kode_direktorat_lama,a.kode_divisi_lama,
                                                a.kode_departemen_lama,a.kode_bagian_lama,a.kode_golongan_lama,a.kode_jabatan_lama,b.tgl_transaksi,a.kode_pt_lama) trs_kry on ms_bio.no_npk = trs_kry.npk
                              WHERE 1=1 ".$where." order by tgl_transaksi desc");

  
    return $query->result() ;
  }

  public function posting_harian_karyawan($data,$dataDetail,&$status,&$no_trans){
      $this->db->trans_start();
      $where="";
      if(isset($data['kode_pt']) && $data['kode_pt'] !=''){
        $where .="and  a.kode_pt='".$data['kode_pt']."'";
      }

      if(isset($data['sampaiTanggal']) && $data['sampaiTanggal'] !=''){

        $where .="and a.tgl_register <= '".$data['sampaiTanggal']."'";
      }

      if(isset($data['id_posting']) && $data['id_posting'] !=''){

        $where .="and  a.id_posting = '".$data['id_posting']."'";
      }
      
      //ambil  periode akuntansi
      $query2 = $this->db->query("SELECT BULAN, TAHUN FROM accounting.setup_periode_akuntansi WHERE kode_pt = '".$data['site']."' AND status = 'YES'");
      $tahun = $query2->row('tahun');
      $bulan = $query2->row('bulan');

      //ambil nomor jurnal terakhir
      $query_nj = $this->db->query("SELECT (CASE WHEN (trim(substring(no_jurnal from 18 for 4)) IS NULL OR trim(substring(no_jurnal from 18 for 4)) = ' ') 
                                    THEN '0' ELSE trim(substring(no_jurnal from 18 for 4)) END) AS no_akhir
                                    FROM accounting.jurnal_memorial_heading
                                    WHERE trim(substring(no_jurnal from 12 for 5)) = '".$data['site']."'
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
      $i=1;

      $not_approved=0;
      // foreach tahk yang akan d posting, transaksi pada web saja bukan desktop
      $sql = $this->db->query("select a.total,a.tgl_posting_jurnal,a.no_transaksi as no_transaksi,to_char(a.tgl_register,'DD/MM/YYYY') as tgl_register,a.kode_dept as dept,a.is_approved,b.nama as nama_mandor
                              from payroll.transaksi_aktifitas_heading a 
                              left join payroll.master_biodata b on a.npk_mandor=b.no_npk
                              where a.flag='2' and  a.tgl_register > '28/04/2017' and trim(a.id_posting) ~ '^\d+$' and a.tgl_posting_jurnal is null and a.status_gaji='2'
                              ".$where);
      foreach($sql->result() as $row){
          // if ($row->tgl_posting_jurnal == '' || $row->tgl_posting_jurnal == null){       
          //   //cek apakah dokumen sudah di approved
          //   $is_approved = $row->is_approved;

          //   if($is_approved != 't'){
          //     $not_approved +=1;
          //     $no_trans .="kode pt: ".$data['site'].", npk_mandor:".$row->nama_mandor.", Tanggal:".$row->tgl_register." <br>"; 
          //   }else if($not_approved == 0){
          //     $jumlah = $row->total;
          //     //generate nomor jurnal
          //     $no_nj += $i;
          //     $no_jurnal = intval($query2->row('tahun')).'/'.str_pad(intval($query2->row('bulan')),'2','0',STR_PAD_LEFT).'/JT/'.$data['site'].'-'.str_pad($no_nj,'4','0',STR_PAD_LEFT).'.'.$this->session->userdata['logged_in']['ho_site'].'-'.$this->session->userdata['logged_in']['iduser'];
          //     $i++;

          //     //insert jurnal memorial heading
          //     $this->db->query("insert into accounting.jurnal_memorial_heading 
          //                 VALUES
          //                 ( '".$no_jurnal."',
          //                   '".$data['site']."',
          //                   '".$bulan."',
          //                   '".$tahun."',
          //                   '101',
          //                   now(),
          //                   '".$row->no_transaksi."' ,
          //                   'Aktifitas Harian Karyawan POSTING' ,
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
          //     $sql2 = $this->db->query("select a.kode_pt, 'D' AS status ,sum(a.t_makan + a.nilai_hk + a.premi + a.puding + a.lembur + a.t_jabatan + a.t_transport -  a.pinalti) as total_harga ,a.kode_blok as lokasi,
          //                               a.tm ,a.bulan_tanam,a.tahun_tanam,to_char(a.periode_panen,'DD/MM/YYYY') as periode_panen,b.kode_perkiraan as kp_debit,a.kode_activity as ka_debit
          //                               from payroll.transaksi_aktifitas_detail a 
          //                               left join accounting.setup_kode_activity b on a.kode_pt=b.kode_pt and a.kode_activity=b.kode_activity 
          //                               where a.no_transaksi='".$row->no_transaksi."'
          //                               group by a.kode_pt,a.kode_blok,a.tm ,a.bulan_tanam,a.tahun_tanam,a.periode_panen,b.kode_perkiraan,a.kode_activity");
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
          //           $kode_kredit = '012';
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
          //             $no_trans="012"; 
          //             return false;
          //           }


          //       //insert jurnal memorial pada sisi Kredit ke temporary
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

          //   $total_kredit=0;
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
          //        $no_trans .="kode pt: ".$data['site'].", npk_mandor:".$row->nama_mandor.", Tanggal:".$row->tgl_register." <br>"; 
          //        return false;
          //     }
          //     $dataPosting['kode_pt'] = $data['site'];
          //     $dataPosting['site'] = $data['site'];
          //     $dataPosting['no_jurnal'] = $no_jurnal;
          //     $dataPosting['bulan'] = $bulan;
          //     $dataPosting['tahun'] = $tahun;
          //     $this->accounting_model->posting_jm($dataPosting,'');
              $this->db->query("update payroll.transaksi_aktifitas_heading set tgl_posting_jurnal=now() where no_transaksi='".$row->no_transaksi."'");
              $this->db->query("update approval set tgl_posting=now() where no_transaksi='".$row->no_transaksi."'");
          //}
        //}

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
         $this->master->log('Posting harian karyawan');
        return true;
      }
  }

  public function cekApprovedTransaksi($kode_pt,$periodeAwal,$periodeAkhir,$lokasi,$status_gaji){
        $query = $this->db->query("select a.kode_pt,to_char(a.tgl_register,'DD/MM/YYYY') as tgl_register,b.nama as mandor,c.nama as pembuat,a.no_transaksi from payroll.transaksi_aktifitas_heading a 
                                  left join payroll.master_biodata b on a.npk_mandor=b.no_npk
                                  left join payroll.master_biodata c on a.id_posting=c.no_npk
                                  where
                                  a.kode_pt='".$kode_pt."' and a.tgl_register >='".$periodeAwal."'
                                  and a.tgl_register <='".$periodeAkhir."' and (a.is_approved = 'f' or a.is_approved is null)
                                  and a.lokasi='".$lokasi."' and a.status_gaji='".$status_gaji."' and trim(a.id_posting) ~ '^\d+$' ");
        return $query->result();
    }

    public function cekPostingTransaksi($kode_pt,$periodeAwal,$periodeAkhir,$lokasi,$status_gaji){
        $query = $this->db->query("select a.kode_pt,to_char(a.tgl_register,'DD/MM/YYYY') as tgl_register,b.nama as mandor,c.nama as pembuat from payroll.transaksi_aktifitas_heading a 
                                  left join payroll.master_biodata b on a.npk_mandor=b.no_npk
                                  left join payroll.master_biodata c on a.id_posting=c.no_npk
                                  where
                                  a.kode_pt='".$kode_pt."' and a.tgl_register >='".$periodeAwal."'
                                  and a.tgl_register <='".$periodeAkhir."' and a.tgl_posting_jurnal is null 
                                  and a.lokasi='".$lokasi."' and a.status_gaji='".$status_gaji."'  and trim(a.id_posting) ~ '^\d+$'  ");
        return $query->result();
    }

    public function list_deklarasi($data,$limit ='', $offset ='',$filter = 'and') {

        $where = "";
        $limitOffset = "";

        if(isset($data['search']) && $data['search'] != ''){
            $where .= " and  (upper(a.kode_pt) like '%".$data['search'] ."%'";
            $where .= " or upper(b.nama_pt) like '%".$data['search'] ."%'"; 
            $where .= " or upper(c.nama) like '%".$data['search'] ."%' "; 
            $where .= " or upper(a.no_deklarasi) like '%".$data['search'] ."%' "; 
            $where .= " or upper(a.no_dl) like '%".$data['search'] ."%' )"; 
        }
        if (isset($data['kode_pt']) && $data['kode_pt'] != ""){
             $where .= " and upper(a.kode_pt) = '".$data['kode_pt'] ."' "; 
        }

        if (isset($data['nama_pt']) &&  $data['nama_pt'] != ""){
            $where .= " and upper(b.nama_pt) = '".$data['nama_pt'] ."' ";
       }
        if (isset($data['no_dl']) &&  $data['no_dl'] != ""){
          $where .= " and upper(a.no_dl) = '".$data['no_dl'] ."' ";          
        }

         if (isset($data['no_deklarasi']) &&  $data['no_deklarasi'] != ""){
          $where .= " and upper(a.no_deklarasi) = '".$data['no_deklarasi'] ."' ";          
        }

        if (isset($data['nama_karyawan']) &&  $data['nama_karyawan'] != ""){
          $where .= " and upper(c.nama) = '".$data['nama_karyawan'] ."' ";
        }


        if (isset($data['tgl_posting_pengajuan']) &&  $data['tgl_posting_pengajuan'] != ""){
            $where .= " and date(a.tgl_posting_pengajuan) is null ";   
        }

        if (isset($data['tgl_posting_deklarasi']) &&  $data['tgl_posting_deklarasi'] != ""){
            $where .= " and date(a.tgl_posting_deklarasi) is null ";        
            
        }

        if (isset($data['approved']) &&  $data['approved'] != ""){
            $where .= " and is_approved='t' ";        
            
        }

        if ($filter == 'or' ){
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

        if (isset($data['pass']) &&  $data['pass'] != ""){
            if($data['pass'] == 'true') {
              $where .= " and a.total_sisa = 0";   
            } else {
              $where .= " and a.total_sisa <> 0";   
            }
        }


        $query = $this->db->query("select a.*,to_char(a.tgl_transaksi,'DD/MM/YYYY') as tgl_transaksi,
                to_char(a.tgl_awal,'DD/MM/YYYY') as tgl_awal,
                to_char(a.tgl_akhir,'DD/MM/YYYY') as tgl_akhir,
                b.nama_pt,c.nama as nama_karyawan,d.nama as nama_atasan,e.nama as nama_1
                from payroll.deklarasi_dinas_heading a
                left join accounting.tperusahaan b on a.kode_pt=b.kode_pt
                left join payroll.master_biodata c on a.no_npk=c.no_npk 
                left join payroll.master_biodata d on a.npk_atasan=d.no_npk 
                left join payroll.master_biodata e on a.kode_npk1=e.no_npk 
                where 1=1
                ".$where."  ORDER BY a.insert_date desc ".$limitOffset);

        if ($query->num_rows() > 0) {
          return $query->result() ;
        }
        else{ 
          return false;
        }
    } 

    public function model_last_deklarasi($data){
      $this->db->trans_start();
      $query = $this->db->query("SELECT substring(no_deklarasi from 4 for 3) AS no_akhir
                                    FROM payroll.deklarasi_dinas_heading
                                    WHERE kode_pt='".$data['kode_pt']."' 
                                    and id_posting='".$this->session->userdata['logged_in']['npk']."'
                                     order by no_akhir desc limit 1
                                    ");
      $this->db->trans_complete();
      return $query->result();
    }

    public function insert_deklarasi($data,$dataDetail){

      $this->db->trans_start();

      $sync= $data['sync'];
      if ($sync >= 0){
        $awal=$sync;
        $akhir=$sync;
      }else{
        $awal=0;
        $akhir=count($dataDetail['kodedl']) - 1;
      }
      $this->db->query("delete from payroll.deklarasi_dinas_heading where no_deklarasi='".$data['no_deklarasi']."'" );
      $this->db->query("insert into payroll.deklarasi_dinas_heading 
                        (kode_pt,no_npk,no_dl,tgl_transaksi,tgl_awal,tgl_akhir,
                        npk_atasan,total_plan,total_real,total_sisa,ket_tujuan,
                        ket_hasil,id_posting,tgl_posting,flag,insert_date,kode_npk1,no_deklarasi) values
                        ('".$data['kode_pt']."','".$data['npk_karyawan']."','".$data['no_dl']."',
                          '".$data['tanggal']."','".$data['tgl_mulai']."','".$data['tgl_akhir']."',
                          '".$data['npk_atasan']."',".$data['total_plan'].",".$data['total_real'].",
                          ".$data['total_sisa'].",'".$data['tujuan']."','".$data['hasil']."',
                          '".$this->session->userdata['logged_in']['npk']."',
                          null,'2',now(),'".$data['kode_npk1']."','".$data['no_deklarasi']."')");
      for ($i = $awal ; $i <= $akhir ; $i++  ){
        $harga_plan = str_replace('.','',$dataDetail['harga_plan'][$i]);
        $harga_real = str_replace('.','',$dataDetail['harga_real'][$i]);
        $total_plan = str_replace('.','',$dataDetail['total_plan'][$i]);
        $total_real = str_replace('.','',$dataDetail['total_real'][$i]);
        if ($harga_plan != ''){     
          $this->db->query("delete from payroll.deklarasi_dinas_detail where no_deklarasi='".$data['no_deklarasi']."' 
                            and kode_kelompok='".$dataDetail['hid_kodedl'][$i]."' and item='".$dataDetail['hid_item_perjadin'][$i]."'" );
          $this->db->query("insert into payroll.deklarasi_dinas_detail
                          (kode_pt,no_deklarasi,kode_kelompok,item,qty_plan,qty_real,satuan,harga_plan,harga_real,jumlah_plan,jumlah_real,
                          insert_date,flag,mflag_hr)
                          values
                          ('".$dataDetail['kode_pt'][$i]."','".$data['no_deklarasi']."',
                            '".$dataDetail['kodedl'][$i]."',
                            '".$dataDetail['item_perjadin'][$i]."',
                            ".$this->tool_model->getAmount($dataDetail['qty_plan'][$i]).",
                            ".$this->tool_model->getAmount($dataDetail['qty_real'][$i]).",
                            '".$this->tool_model->save($dataDetail['satuan'][$i])."',
                            ".$harga_plan.",
                            ".$harga_real.",
                            ".$total_plan.",
                            ".$total_real.",
                            now(),
                            '2','".$dataDetail['hc'][$i]."')");
        }
      }
    
    $this->db->query("update payroll.perjalanan_dinas_heading set tgl_posting=now() where no_dl='".$data['no_dl']."'");
    $this->db->query("update approval set tgl_posting=now() where no_transaksi='".$data['no_dl']."'");
    //insert authorisasi
    $data['site'] = $data['kode_pt'];
    $data['modul'] = 'Deklarasi Perjalanan Dinas';
    $data['no_transaksi']  =$data['no_deklarasi'];
    $data['url_doc'] = 'payroll/cetak_perjadin/'.str_replace('/','_',$data['no_deklarasi']).'/2';
    $data['table'] = 'payroll.deklarasi_dinas_heading';
    $data['field'] = 'no_deklarasi';

    $tingkat=1;
    $this->db->query("delete from approval where no_transaksi='".$data['no_deklarasi']."'");
     if(trim($data['npk_atasan']) !=''){
      $data['no_npk']=$data['npk_atasan'];
      $data['tingkat']=$tingkat++;
      $this->tool_model->add_approval($data);
     } 
    if(trim($data['kode_npk1']) !=''){
      $data['no_npk']=$data['kode_npk1'];
      $data['tingkat']=$tingkat++;
      $this->tool_model->add_approval($data);
     } 
    
     if(trim($data['npk_karyawan']) !=''){
      $data['no_npk']=$data['npk_karyawan'];
      $data['tingkat']=$tingkat++;
   $data['send'] = 'true';
      $this->tool_model->add_approval($data);
     } 
    //end insert authorisasi

      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
         $this->master->log('Tambah Perjadin');
        return true;
      }
   }

    public function get_deklarasi_detail($data){
    $no_deklarasi = str_replace('_','/',$data['no_deklarasi']);
    $query = $this->db->query("SELECT a.*,a.flag as flagdetail
                              FROM payroll.deklarasi_dinas_detail  a                              
                              WHERE a.no_deklarasi = '".$no_deklarasi."'");

    return $query->result();
  }

    public function update_deklarasi_flag($no_deklarasi){
    $this->db->trans_start();
    $this->db->query("update payroll.deklarasi_dinas_heading set flag='1' where no_deklarasi='".$no_deklarasi."' ");
    $this->db->query("update payroll.deklarasi_dinas_detail set flag='1' where no_deklarasi='".$no_deklarasi."' ");

    //delete approval
    $this->tool_model->delete_approval($no_deklarasi);
    //end delete approval
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('batal Simpan Perjadin');
      return true;
    }
  }

    public function deklarasiDelete($data){
      $this->db->trans_start();
      $this->db->query("delete from payroll.deklarasi_dinas_heading where no_deklarasi='".$data['no_deklarasi']."'");
      $this->db->query("delete from payroll.deklarasi_dinas_detail where no_deklarasi='".$data['no_deklarasi']."'");

      $this->db->query("update payroll.perjalanan_dinas_heading set tgl_posting=null where no_dl='".$data['no_dl']."'");
      $this->db->query("update approval set tgl_posting=null where no_transaksi='".$data['no_dl']."'");
      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
         $this->master->log('Delete deklarasi');
        return true;
      }
  }

    public function delete_detail_deklarasi($data){
    $this->db->trans_start();
    $where="";
    // if(isset($data['no_deklarasi']) && $data['no_deklarasi'] !=''){
    //   if (strlen($where) == 0){
    //     $where .=' where ';
    //   }else{
    //     $where .=' and ';
    //   }
    //   $where .="no_deklarasi='".$data['no_deklarasi']."'";
    // }
     if(isset($data['kode_kelompok']) && $data['kode_kelompok'] !=''){
    //   if (strlen($where) == 0){
    //     $where .=' where ';
    //   }else{
    //     $where .=' and ';
    //   }
      $where .=" and kode_kelompok='".$data['kode_kelompok']."'";
    }
    if(isset($data['item']) && $data['item'] !=''){
      // if (strlen($where) == 0){
      //   $where .=' where ';
      // }else{
      //   $where .=' and ';
      // }
      $where .=" and item='".$data['item']."'";
    }
    $total_sisa = $data['total_plan']  - $data['total_real'];
    $this->db->query("update payroll.deklarasi_dinas_heading set total_plan=total_plan - ".$data['total_plan']." ,
                      total_real=total_real-".$data['total_real'].", total_sisa=total_sisa - ".$total_sisa." where no_deklarasi='".$data['no_deklarasi']."'");
    $this->db->query("delete from payroll.deklarasi_dinas_detail where no_deklarasi='".$data['no_deklarasi']."' ".$where);
  
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {

      return false;
    }else{
      return true;
       $this->master->log('delete detail perjadin');
      
    }
  }

   public function list_biodata_short($param){
      $where = "";
      $select = "";
      $join = "";

      if (isset($param['kode_npk']) && $param['kode_npk'] != "") {
        $where .= " AND mb.no_npk = '".$param['kode_npk']."'";
      }
      if (isset($param['is_kemandoran']) && $param['is_kemandoran'] != "") {
        $where .= " AND mb.status_gaji = '".$param['is_kemandoran']."'";
      }

      if (isset($param['tgl_keluar']) && $param['tgl_keluar'] != "") {
        $where .= " AND (mb.tgl_keluar is null or mb.tgl_keluar >= now() )";
      }

      $inti = (int)$param['kode_pt']-1;
      $plasma = (int)$param['kode_pt']+1;
      if (isset($param['kode_pt']) && $param['kode_pt'] != '') {
         $where .= " and (mb.kode_pt = '".$param['kode_pt']."' or mb.kode_pt = '".$inti."' or mb.kode_pt = '".$plasma."')";
      }


      $query = $this->db->query("SELECT mb.no_npk, 
                                mb.nama,
                                mb.bagian as kode_jabatan,
                                mo6.nama_organisasi as nama_jabatan,
                                 mo3.nama_organisasi as nama_departemen,
                                 mb.kode_dept as kode_departemen
                                ".$select."
                                FROM payroll.master_biodata mb
            
                                LEFT JOIN (select kode_organisasi,nama_organisasi from payroll.master_kelompok_organisasi where kelompok_organisasi='3' GROUP BY nama_organisasi,kode_organisasi)
                                            mo3 ON mb.kode_dept = mo3.kode_organisasi 
                                LEFT JOIN payroll.master_kelompok_organisasi mo6 ON mb.bagian = mo6.kode_organisasi AND mo6.kelompok_organisasi = '6'
                                WHERE 1=1 
                                AND mb.no_npk != '1234' ".$where."
                                AND (mb.nama <> '-' OR mb.nama is NOT NULL OR mb.nama != '')  or (mb.lokasi='1' or mb.lokasi='3')
                                ORDER BY mb.nama");
      return $query->result();
    }

    public function list_mandor_detail_for_transaksi($param){
    $where = "";
    if ($param['tgl_transaksi'] != "") {
      //$where = " AND c.tgl_register = '".$param['tgl_transaksi']."'";
    }

    $query = $this->db->query("SELECT a.npk_mandor, 
                              b.kode_pt, 
                              b.no_npk, 
                              b.nama,
                              b.t_jabatan,
                              b.t_makan,
                              b.t_transport,
                              c.kode_blok,
                              c.nama_pekerjaan,
                              coalesce(b.gaji_pokok,0) as gaji_pokok,
                              c.kode_activity,c.tm,c.bulan_tanam,c.tahun_tanam,d.nilai_hk,to_char(c.periode_panen,'DD/MM/YYYY') as periode_panen,
                              case 
                                when (e.no_npk is not null ) then
                                'DL' 
                                else
                                  ''
                              end as absen
                              FROM payroll.setup_mandor_detail a 
                              INNER JOIN payroll.setup_mandor_heading c ON a.npk_mandor = c.npk_mandor AND a.kode_pt = c.kode_pt
                              LEFT JOIN payroll.master_biodata b on a.no_npk = b.no_npk  
                              left join payroll.master_kelompok_pekerjaan d on a.kode_pt=d.kode_pt and c.kode_activity=d.kode_activity and c.kode_dept=d.kode_dept
                              left join payroll.perjalanan_dinas_heading e on a.no_npk=e.no_npk and e.tgl_transaksi='".$param['tgl_transaksi']."'
                              left join payroll.transaksi_aktifitas_detail_bulanan f on a.kode_pt = f.kode_pt and a.no_npk=f.no_npk and f.tgl_register = '".$param['tgl_transaksi']."'
                              WHERE a.kode_pt = '".$param['kode_pt']."' 
                              AND a.npk_mandor =  '".$param['kode_mandor']."' 
                              and (b.tgl_keluar >= now() or b.tgl_keluar is null) and f.kode_pt is null
                              ".$where."
                              ORDER BY b.no_npk");

    
    return $query->result();
  }


  public function list_perjadin_for_pp($data) {

        $where = "";

        if (isset($data['kode_pt']) && $data['kode_pt'] != ""){
             $where .= " and upper(a.kode_pt) = '".$data['kode_pt'] ."' "; 
        }  


        if (isset($data['tgl_posting_pengajuan']) &&  $data['tgl_posting_pengajuan'] != ""){
            $where .= " and date(a.tgl_posting_jurnal) is null ";        
            
        }

        if (isset($data['approved']) &&  $data['approved'] != ""){
            $where .= " and b.is_approved ='t'";        
            
        }    


        $query = $this->db->query("select sum(a.jumlah_plan) as total_plan,a.no_dl
                from payroll.perjalanan_dinas_detail a
                left join payroll.perjalanan_dinas_heading b on a.no_dl=b.no_dl
                where a.mflag_hr='f'  
                ".$where." group by a.no_dl
                union
                select sum(a.jumlah_plan) as total_plan,a.no_dl
                from payroll.perjalanan_dinas_detail a
                left join payroll.perjalanan_dinas_heading b on a.no_dl=b.no_dl
                where  a.kode_pt <> b.kode_pt
                ".$where." group by a.no_dl
                 ");

        if ($query->num_rows() > 0) {
          return $query->result() ;
        }
        else{ 
          return false;
        }
    } 

     public function list_perjadin_detail_for_pp($data) {

        $where = "";

        if (isset($data['kode_pt']) && $data['kode_pt'] != ""){
             $where .= " and upper(a.kode_pt) = '".$data['kode_pt'] ."' "; 
        }  


        if (isset($data['tgl_posting_pengajuan']) &&  $data['tgl_posting_pengajuan'] != ""){
            $where .= " and date(b.tgl_posting_pengajuan) is null ";        
            
        }

        if (isset($data['no_dl']) &&  $data['no_dl'] != ""){
            $where .= " and a.no_dl='".$data['no_dl']."' ";        
            
        }

        if (isset($data['approved']) &&  $data['approved'] != ""){
            $where .= " and b.is_approved ='t'";        
            
        }    


        $query = $this->db->query("select b.kode_perkiraan ,c.nama_perkiraan,c.status as status_perkiraan,sum(a.jumlah_plan) as jumlah,a.mflag_hr,a.kode_pt as kode_pt_detail ,d.kode_pt as kode_pt_heading
                from payroll.perjalanan_dinas_detail a
                left join payroll.master_kelompok_item_dl b on a.kode_kelompok=b.kode_kelompok
                left join accounting.setup_kode_perkiraan c on c.kode_pt='10211' and b.kode_perkiraan=c.kode_perkiraan
                left join payroll.perjalanan_dinas_heading d on a.no_dl=d.no_dl
                where 1=1
                ".$where."    group by b.kode_perkiraan ,c.nama_perkiraan,c.status ,a.mflag_hr,a.kode_pt ,d.kode_pt        
                 ");

        if ($query->num_rows() > 0) {
          return $query->result() ;
        }
        else{ 
          return false;
        }
    } 

    public function list_jenis_aktivitas(){
    $query = $this->db->query("SELECT grup FROM payroll.setup_grup_panen 
                              group by grup");

    return $query->result();
  }

   public function list_aktivitas($data){
    $where="";

    if (isset($data['grup']) &&  $data['grup'] != ""){
       $where .= " and trim(a.grup) = '".trim($data['grup'][0])."'";        
            
    } 

    if (isset($data['jenis_akt']) &&  $data['jenis_akt'] != ""){
       $where .= " and trim(a.grup) = '".trim($data['jenis_akt'])."'";
    }

    $query = $this->db->query("SELECT a.kode_aktivitas as kode_activity,(trim(d.nama_activity) ||' - ' ||trim(b.nama_activity)) as nama_activity,b.satuan as satuan ,b.level as level,b.level as option_level ,c.nilai_hk,d.nama_activity as nama_akumulasi 
                                FROM payroll.setup_grup_panen  a
                                left join accounting.setup_kode_activity b on a.kode_pt=b.kode_pt and a.kode_aktivitas=b.kode_activity
                                LEFT JOIN payroll.master_kelompok_pekerjaan c ON a.kode_pt = c.kode_pt AND b.kode_activity = c.kode_activity
                                left join accounting.setup_kode_activity d on b.kode_pt=d.kode_pt and b.kode_akumulasi=d.kode_activity
                                where a.kode_pt = '".$data['kode_pt']."' ".$where." order by a.kode_aktivitas");

    return $query->result();
  }

  public function copy_all_grup_akt(){
    $query = $this->db->query("SELECT a.Kode_pt FROM accounting.tperusahaan a WHERE a.grup_detail='D' and kode_pt <> '10211'");
      foreach ($query->result() as $row) {
        $this->db->query("insert into payroll.setup_grup_panen (kode_pt,kode_aktivitas,grup,insert_date,flag)
                  select ".$row->kode_pt.",kode_aktivitas,grup,insert_date,flag from payroll.setup_grup_panen where kode_pt='10211' ");
      }
    
  }

  public function cek_transaksi_harian($param){
    $query = $this->db->query("SELECT kode_pt
                                FROM payroll.transaksi_aktifitas_heading
                                WHERE 
                                tgl_register = ?
                                AND npk_mandor = ?",
                              array(
                              $param['tgl_transaksi'],
                              $param['npk_mandor']));

    if($query->num_rows() > 0){
      return true;
    }else{
      return false;
    }
  }

  public function list_bio_jabatan($param){
      $where = "";

      if (isset($param['kode_organisasi']) && $param['kode_organisasi'] != "") {
        $where .= " AND mb.bagian = '".$param['kode_organisasi']."'";
      }

      if (isset($param['kode_pt']) && $param['kode_pt'] != '') {
         $where .= " AND mb.kode_pt = '".$param['kode_pt']."'";
      }

      $query = $this->db->query("SELECT * FROM payroll.vw_bio_jabatan mb WHERE 1=1 ".$where." ORDER BY mb.nama");

      return $query->result();
    }

  function selectBioByMandor($data){
       $where = "";

      $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
      if ($data['site'] != ""){
        if(strlen($where) > 0){
          $where .= " and ";
        }else{
          $where .= " where ";
        }
          $where .=" a.kode_pt = '".$data['site']."'";
      } else {
        if(strlen($where) > 0){
          $where .= " and ";
        }else{
          $where .= " where ";
        }
        $where .= " a.kode_pt in (".$arrayTxt.")";
      }

      if ($data['lokasi'] != ""){
        if(strlen($where) > 0){
          $where .= " and ";
        }else{
          $where .= " where ";
        }
          $where .="a.lokasi = '".$data['lokasi']."'";
      }
      if ( $data['departemen'] != ""){
        if(strlen($where) > 0){
          $where .= " and ";
        }else{
          $where .= " where ";
        }
          $where .="a.dept = '".$data['departemen']."'";
      }
      if ($data['npk']!= ""){
        if(strlen($where) > 0){
          $where .= " and ";
        }else{
          $where .= " where ";
        }
          $where .="a.no_npk = '".$data['npk']."'";
      }
      if ($data['npk_mandor'] != ""){
         if(strlen($where) > 0){
            $where .= " and ";
          }else{
          $where .= " where ";
        }
            $where .="a.npk_mandor = '".$data['npk_mandor']."'";
      }    
      if ($data['status_aktif'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
          $where .= " where ";
          }
          if ($data['status_aktif']  == '1'){
              $where .=" (a.tgl_keluar is null or trim(to_char(a.tgl_keluar,'DD/MM/YYYY')) = '') ";
          }else{
              $where .=" (a.tgl_keluar is not null or trim(to_char(a.tgl_keluar,'DD/MM/YYYY')) <> '')";
          }
      }
      if ($data['nama'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
          $where .= " where ";
          }
            $where .="a.nama = '".$data['nama']."'";
          
      }
      if ($data['no_ktp'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="a.no_ktp = '".$data['no_ktp']."'";
          
      }
      if ($data['status'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="a.status_gaji = '".$data['status']."'";
          
      }
      if ($data['jk'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="a.jenis_kelamin = '".$data['jk']."'";
          
      }
      if ($data['bag'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="a.bagian = '".$data['bag']."'";
          
      }
      if ($data['tpt_lahir'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="a.tempat_lahir = '".$data['tpt_lahir']."'";
          
      }
      if ($data['status_karyawan'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="a.status_karyawan = '".$data['status_karyawan']."'";
          
      }
      if (isset($data['status_biodata']) && array_key_exists((string)$data['status_biodata'], self::status_biodata_list())){
        $where .= " and coalesce(a.status_biodata,'KARYAWAN') = '".$data['status_biodata']."'";
      }
      if ($data['telpon'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="(a.telpon = '".$data['telpon']."' or a.hp ='".$data['telpon']."')";
          
      }
      if ($data['status_foto'] != ""){
        if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
          if ($data['status_foto']  == '1'){
              $where .="a.foto is not null";
          }else{
              $where .="a.foto is null";
          }
      }
      if ($data['direktorat'] != ""){
         if(strlen($where) > 0){
            $where .= " and ";
          }else{
          $where .= " where ";
        }
            $where .="a.direktorat = '".$data['direktorat']."'";
      } 
      if ($data['divisi'] != ""){
         if(strlen($where) > 0){
            $where .= " and ";
          }else{
          $where .= " where ";
        }
            $where .="a.divisi = '".$data['divisi']."'";
      } 
      if ($data['dept'] != ""){
         if(strlen($where) > 0){
            $where .= " and ";
          }else{
          $where .= " where ";
        }
            $where .="a.kode_dept = '".$data['dept']."'";
      } 
      if ($data['kode_bagian'] != ""){
         if(strlen($where) > 0){
            $where .= " and ";
          }else{
          $where .= " where ";
        }
            $where .="a.kode_bagian = '".$data['kode_bagian']."'";
      } 
      if ($data['bagian'] != ""){
         if(strlen($where) > 0){
            $where .= " and ";
          }else{
          $where .= " where ";
        }
            $where .="a.bagian = '".$data['bagian']."'";
      } 

        $query = $this->db->query("select a.telpon as telponuser,a.flag as flagbio,a.*,b.*,to_char(a.tgl_direktorat,'DD/MM/YYYY') as tgldirektorat,
                to_char(a.tgl_divisi,'DD/MM/YYYY') as tgldivisi,to_char(a.tgl_dept,'DD/MM/YYYY') as tgldept,
                to_char(a.tgl_bagian,'DD/MM/YYYY') as tglbagian
                ,(select nama from payroll.master_biodata c where a.npk_mandor=c.no_npk) as nama_mandor,a.alamat_1 as  alamat_1_bio,a.alamat_2 as alamat_2_bio,
                (select nama_organisasi from payroll.master_kelompok_organisasi d where a.direktorat=d.kode_organisasi and d.kelompok_organisasi='1') as nama_direktorat,
                (select nama_organisasi from payroll.master_kelompok_organisasi e where a.divisi=e.kode_organisasi and e.kelompok_organisasi='2') as nama_divisi,
                (select nama_organisasi from payroll.master_kelompok_organisasi e where a.kode_dept=e.kode_organisasi and e.kelompok_organisasi='3' group by nama_organisasi) as nama_dept,

                (select nama_organisasi from payroll.master_kelompok_organisasi e where a.kode_bagian=e.kode_organisasi and e.kelompok_organisasi='4') as nama_bagian,
                (select nama_organisasi from payroll.master_kelompok_organisasi e where a.bagian=e.kode_organisasi and e.kelompok_organisasi='6') as nama_jabatan,

                c.nama_lokasi,
                coalesce(t_jkk_prs,0) as t_jkk_prs,
                coalesce(t_jkm_prs,0) as t_jkm_prs,
                coalesce(t_jht_prs,0) as t_jht_prs,
                coalesce(t_jks_prs,0) as t_jks_prs,
                coalesce(p_jkk_prs,0) as p_jkk_prs,
                coalesce(p_jkm_prs,0) as p_jkm_prs,
                coalesce(p_jht_prs,0) as p_jht_prs,
                coalesce(p_jks_prs,0) as p_jks_prs,
                coalesce(p_jks_kry,0) as p_jks_kry,
                coalesce(p_jht_kry,0) as p_jht_kry,
                coalesce(t_jp_prs,0) as t_jp_prs,
                coalesce(p_jp_prs,0) as p_jp_prs,
                coalesce(p_jp_kry,0) as p_jp_kry,

                to_char(a.tgl_keluar,'DD/MM/YYYY') as tglkeluar
                from payroll.master_biodata a
                join accounting.tperusahaan b on a.kode_pt = b.kode_pt 
                left join setup_lokasi c on a.dept=c.kode_lokasi
                inner join payroll.setup_mandor_detail d on a.kode_pt=d.kode_pt and a.no_npk=d.no_npk
                ".$where." order by a.npk_mandor");

        return $query->result();
    }


    public function model_generate_cuti($data){

        // Write by : Aditya Nugraha
        // cron job dijalankan sebulan sekali
        $this->db->trans_start();
        $awal = date('d/m/Y H:i:s');
        $tahun_proses             = date('Y'); 

        $where ="";
        if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
          $where .=" and a.kode_pt='".$data['kode_pt']."'";
        }
        if (isset($data['no_npk']) && $data['no_npk']!= ""){

          $where .=" and a.no_npk='".$data['no_npk']."'";
        }
        $sql = $this->db->query("SELECT    a.kode_pt, 
                                           a.no_npk, 
                                           a.tgl_masuk, 
                                           Datediff('month', a.tgl_masuk, now()::date) AS total_bulan_kerja, 
                                           Datediff('month', a.tgl_masuk, ( '31/12/'||To_char(tgl_masuk, 'YYYY') ) :: DATE) AS sisa_bulan_ditahun_masuk, 
                                           Datediff('month', a.tgl_masuk, ( '31/12/'||To_char(now(), 'YYYY') ) :: DATE) AS sisa_bulan_ditahun_masuk, 
                                           ( to_char(a.tgl_masuk,'DD/MM')||'/'||To_char(now(), 'YYYY')) AS tgl_awal_cuti_besar,
                                           to_char(( to_char(a.tgl_masuk,'DD/MM')||'/'||To_char(now(), 'YYYY'))::DATE + INTERVAL '720 day','DD/MM/YYYY') AS tgl_akhir_cuti_besar, 
                                           Datediff('day',d.tgl_akhir_cuti_besar::date,now()::date)  as masa_berlaku_cuti_besar,
                                           To_char(a.tgl_masuk, 'DD') AS tanggal_masuk,
                                           To_char(now(), 'YYYY') AS tahun_proses,
                                           To_char(now(), 'MM') AS bulan_proses,
                                           b.no_npk as npk_saldo,
                                           coalesce(c.saldo_akhir,0) as saldo_tahun_lalu,
                                           coalesce(b.saldo_awal,0) as saldo_awal_tahun_ini
                                    FROM   payroll.master_biodata  a
                                    left join payroll.saldo_cuti b on a.kode_pt=b.kode_pt and a.no_npk=b.no_npk and b.tahun::integer = ".$tahun_proses."  and b.status_cuti='CUTI TAHUNAN'
                                    left join payroll.saldo_cuti c on a.kode_pt=c.kode_pt and a.no_npk=c.no_npk and c.tahun::integer = ".$tahun_proses." - 1 and c.status_cuti='CUTI TAHUNAN' 
                                      left join payroll.saldo_cuti d on a.kode_pt=d.kode_pt and a.no_npk=d.no_npk and d.status_aktif='t' and d.status_cuti='CUTI BESAR' 
                                    WHERE  a.no_npk != '1234' 
                                           AND a.status_gaji = '1' 
                                           AND (a.tgl_keluar IS NULL or a.tgl_keluar >= now()) ".$where."
                                    ORDER  BY total_bulan_kerja 
                                    ");
        foreach ($sql->result() as $row) {
          //inisialisai
          $kode_pt                  = $row->kode_pt;
          $no_npk                   = $row->no_npk;
          $tgl_masuk                = $row->tgl_masuk;
          $total_bulan_kerja        = $row->total_bulan_kerja;
          $sisa_bulan_ditahun_masuk = $row->sisa_bulan_ditahun_masuk;
          $tanggal_masuk            = $row->tanggal_masuk;                  
          $npk_saldo                = $row->npk_saldo;
          $saldo_tahun_lalu         = $row->saldo_tahun_lalu;
          $saldo_awal_tahun_ini     = $row->saldo_awal_tahun_ini;
          //end inisialisasi

          //cek masa kerja
          // cek apakah sudah lebih dari setahun
          if($total_bulan_kerja > 12){
            //cek apakah saldo tahun lalu minus atau tidak, apabla minus saldo awal dikurangi saldo akhir tahun lalu
            if($saldo_tahun_lalu < 0){
              $saldo_awal = 12 + $saldo_tahun_lalu;
            }else{
              $saldo_awal = 12;  
            }
            //end cek apakah saldo tahun lalu minus atau tidak, apabla minus saldo awal dikurangi saldo akhir tahun lalu
          
          //apabila tepat satu tahun
          }else if($total_bulan_kerja == 12){
            //cek tanggal masuk, apabila kurang dari tanggal 15 bulan masuk ditambahkan
            if($tanggal_masuk > 15){
              $saldo_awal = $sisa_bulan_ditahun_masuk ;
            }else{
              $saldo_awal = $sisa_bulan_ditahun_masuk + 1;
            }
            //end cek tanggal masuk, apabila lebih dari tanggal 15 bulan masuk ditambahkan

          // apabila belum satu tahun masa kerja
          }else{
            $saldo_awal = 0;
          }
          // end cek masa kerja

          //cek npk sudah ada di table saldo apa belum?
          if($npk_saldo == ''){
            //insert table saldo apabila belum ada
            $this->db->query("INSERT INTO payroll.saldo_cuti(
                                          kode_pt, no_npk, tahun, saldo_awal, realisasi_cuti, saldo_akhir, 
                                          status_aktif, status_cuti, insert_date)
                                  VALUES ('".$kode_pt."', '".$no_npk."', ".$tahun_proses.", ".$saldo_awal.", 0, ".$saldo_awal.", 
                                          true, 'CUTI TAHUNAN', now());
                              ");            
            // end insert table saldo apabila belum ada
          }else{
            //update aldo apabila sudah ada
            //apabila saldo awal masih 0, update
            if($saldo_awal_tahun_ini == 0){
              $this->db->query("update payroll.saldo_cuti set saldo_awal = ".$saldo_awal.",saldo_akhir = ".$saldo_awal." where kode_pt='".$kode_pt."' and no_npk='".$no_npk."' and tahun=".$tahun_proses);  
            }
            
            // end update aldo apabila sudah ada
          }
          // end cek npk sudah ada di table saldo apa belum?

          //insert cuti besar
          
          if(($total_bulan_kerja % 60) == 0){
            $tgl_awal_cuti_besar = $row->tgl_awal_cuti_besar;
            $tgl_akhir_cuti_besar = $row->tgl_akhir_cuti_besar;
             // apabila 5 hari kerja dapat 10 hari dan yang 6 hari kerja dapat 12 hari
             if(trim($kode_pt) =='10111'){
              $cuti_besar = 10;
             }else{
              $cuti_besar = 12;
             }

            $query = $this->db->query("select no_npk from payroll.saldo_cuti where  kode_pt = '".$kode_pt."' and no_npk = '".$no_npk ."' and tahun::integer = ".$tahun_proses." and status_cuti='CUTI BESAR'");
             if($query->num_rows() == 0){
                 $this->db->query("INSERT INTO payroll.saldo_cuti(
                                               kode_pt, no_npk, tahun, saldo_awal, realisasi_cuti, saldo_akhir, 
                                               status_aktif, status_cuti, insert_date,tgl_awal_cuti_besar,tgl_akhir_cuti_besar)
                                  VALUES ('".$kode_pt."', '".$no_npk."', ".$tahun_proses.", ".$cuti_besar.", 0,".$cuti_besar.", 
                                          true, 'CUTI BESAR', now(),'".$tgl_awal_cuti_besar."','".$tgl_akhir_cuti_besar."');
                              ");
              }
          }
          //end insert cuti besar

          // set aktif cuti , hanya 2 tahun yg aktif
          $tahun_sebelumnya = $tahun_proses - 1;
          $this->db->query("update payroll.saldo_cuti set status_aktif='f' where tahun < ".$tahun_sebelumnya. "and status_cuti='CUTI TAHUNAN'");
          // update status aktif cuti besar
          $masa_berlaku_cuti_besar = $row->masa_berlaku_cuti_besar;
          if($masa_berlaku_cuti_besar > 0){
            $this->db->query("update payroll.saldo_cuti set status_aktif='f' where kode_pt='".$kode_pt."' and no_npk='".$no_npk."' and status_cuti='CUTI BESAR'");
          }
          // end set aktif cuti


                  
      }

      
      $string = 'insert saldo cuti tahun '.$tahun_proses;
      $this->master->log($string);
      $akhir = date('d/m/Y H:i:s');

      if($data['status'] =='JOB'){
        $this->db->query("insert into  log_job values ('".$awal."','".$akhir."','JOB CUTI')");
      }
      $this->db->trans_complete();
      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
        return true;
      } 
    }

    public function list_adj_cuti($data,$limit ='', $offset ='',$filter = 'and') {

        $where = "";
        $limitOffset = "";

        if(isset($data['search']) && $data['search'] != ''){
            $where .= " and (upper(a.kode_pt) like '%".$data['search'] ."%'";
            $where .= " or upper(b.nama_pt) like '%".$data['search'] ."%'"; 
            $where .= " or upper(a.no_adj_cuti) like '%".$data['search'] ."%'"; 
            $where .= " or upper(a.keterangan) like '%".$data['search'] ."%' )"; 
        }
        if (isset($data['kode_pt']) && $data['kode_pt'] != ""){
             $where .= " and upper(a.kode_pt) = '".$data['kode_pt'] ."' "; 
        }
        
        if (isset($data['keterangan']) && $data['keterangan'] != ""){
             $where .= " and upper(a.keterangan) = '".$data['keterangan'] ."' "; 
        }

        if ($filter == 'or' && $this->session->userdata['session_hak']['is_admin'] != 't'){
          $where .= " and a.id_posting='".$this->session->userdata['logged_in']['npk']."'" ;
        }
        
        if (($limit !='') || ($offset != '')){
          $limitOffset .="limit ".$limit." offset ".$offset;
        }


        $query = $this->db->query("select a.*,b.nama_pt FROM payroll.transaksi_adj_cuti a
                                    LEFT JOIN accounting.tperusahaan b ON a.kode_pt=b.kode_pt
                                    where 1=1 ".$where." 
                                    ORDER BY a.insert_date desc ".$limitOffset);

        if ($query->num_rows() > 0) {
          return $query->result() ;
        }else{ 
          return false;
        }
    }

    public function list_biodata_with_saldo_cuti($param) {

       $query = $this->db->get_where("payroll.vw_saldo_cuti", array('kode_pt' => $param['kode_pt'], 'tahun' => $param['tahun']));
       if ($query->num_rows() > 0) {
            return $query->result();
       } else { 
            return false;
       }

    }
     public function list_gol_model(){
      $query = $this->db->query("SELECT * from payroll.master_kelompok_item_dl 
                                ");

      return $query->result() ;
    }

    public function model_gol_dl($param){
       $this->db->trans_start();

    for($i = 0; $i<count($param['kode_golongan']) ; $i++){
      $param['harga'][$i] = $this->tool_model->getAmount($param['harga'][$i]);

      $query1 = $this->db->query("DELETE FROM payroll.kelompok_gol_dl 
                                  WHERE kode_kelompok = ? 
                                  and kode_gol = ?
                                  ",
                                  array($param['kode_kelompok'],$param['kode_golongan'][$i]
                                  ));

      $cek_gol = $this->db->get_where('payroll.kelompok_gol_dl', array('kode_kelompok' => $param['kode_kelompok'], 'kode_gol' => $param['kode_golongan'][$i]));

      if($cek_gol->num_rows() > 0) {
        $status="duplicate";
        return false;
      } else {

        $query2 = $this->db->query("INSERT INTO payroll.kelompok_gol_dl 
                                  VALUES (?,?,?,?,?)",
                                  array($param['kode_kelompok'],
                                  $param['kode_golongan'][$i], 
                                  $param['harga'][$i],
                                  '2',
                                  'now()'));

          $container = $param['kode_golongan'][$i];
          $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
          'insert : setup golongan DL | '.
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
    public function model_get_gol_dl($data){

      $query = $this->db->query("SELECT a.*, b.nama_kelompok, c.nama_organisasi
                                FROM payroll.kelompok_gol_dl a
                                LEFT JOIN payroll.master_kelompok_item_dl b ON a.kode_kelompok = b.kode_kelompok
                                LEFT JOIN payroll.master_kelompok_organisasi c on a.kode_gol = c.kode_organisasi
                                WHERE a.kode_kelompok = '".$data['kode_kelompok']."' 
                                ");

      return $query->result() ;
  }
  public function model_update_gol_dl($param){
    $this->db->trans_start();

    $kueri = $this->db->query("update payroll.kelompok_gol_dl set flag='1' WHERE kode_kelompok='".$param['kode_kelompok']."'");
    //return $kueri->result();
    $this->db->trans_complete();
    if($this->db->trans_status() === false)
      { return false; }
    else
      { return true; }
  }  
  public function model_delete_gol_dl($param){
    $this->db->trans_start();

    for ($i=0; $i<count($param['kode_hidden']); $i++) { 
      $kueri = $this->db->query("DELETE from payroll.kelompok_gol_dl WHERE
                    kode_kelompok =? AND kode_gol=?",
                    array($param['kode_kelompok'],
                       $param['kode_hidden'][$i] 
                      ));
    }
    
    $this->db->trans_complete();
    if($this->db->trans_status()=== FALSE){
      return FALSE;
    }else
      { return true; }
  }
    public function model_harga($data){     
      $query = $this->db->query("select a.*,b.harga, c.golongan from payroll.master_kelompok_item_dl a
                                LEFT JOIN payroll.kelompok_gol_dl b ON a.kode_kelompok = b.kode_kelompok
                                LEFT JOIN payroll.master_biodata c ON b.kode_gol = c.golongan
                                WHERE c.no_npk ='".$data['npknya']."' and b.kode_kelompok ='".$data['kode_kel']."'
                                ");
      return $query->result();
    }

    public function list_lembur($data){
      $where="";

      if (isset($data['jam_ke']) && $data['jam_ke']!= ""){
        $where .=" and jam_ke=".$data['jam_ke'];
      }

      $query = $this->db->query("SELECT * FROM payroll.setup_lembur where jenis_hari ='".$data['jenis_hari']."' ".$where);

      return $query->result();
  }

    public function proses_cuti_bersama($param){
        $this->db->trans_start();

        for($i = 0; $i<count($param['tanggal']) ; $i++){

            if($param['last_data'][$i] != '') {
              $query1 = $this->db->query("DELETE FROM payroll.master_cuti_bersama 
                                        WHERE tahun = ? AND tanggal = ?",
                                        array($param['tahun'],$param['last_data'][$i]));
            }

            $query2 = $this->db->query("INSERT INTO payroll.master_cuti_bersama 
                                          VALUES (?,?,?,?,?,?)",
                                          array($param['tahun'],
                                                $param['tanggal'][$i],
                                                $param['ket'][$i],
                                                '2',
                                                $this->session->userdata['logged_in']['npk'],
                                                'now()'));

            $container = $param['tanggal'][$i];
            $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
            'insert : setup master cuti bersama | '.
            'data : '.$container;
            $this->master->log($string);
        }

        $jml_hari = count($param['tanggal']);
        $this->db->query("DELETE FROM payroll.temp_cuti_bersama WHERE tahun = ?",array($param['tahun']));
        $no_npk = $this->db->query("SELECT * FROM payroll.master_biodata WHERE no_npk != '1234' AND status_gaji = '1' AND (tgl_keluar IS NULL or tgl_keluar >= now())");
        if($no_npk->num_rows > 0) { 
          foreach ($no_npk->result() as $row_npk) {
            $cek_saldo_tahun_ini = $this->db->get_where('payroll.saldo_cuti', array('kode_pt' => $row_npk->kode_pt,'no_npk' => $row_npk->no_npk,'status_cuti' => 'CUTI TAHUNAN','tahun' => $param['tahun']));
            if($cek_saldo_tahun_ini->num_rows() <= 0) {
                $data['kode_pt'] =  $row_npk->kode_pt;
                $data['no_npk']  =  $row_npk->no_npk;  
                $this->model_generate_cuti($data);
            }

            $saldo_cuti = $this->db->order_by('no_npk,tahun ASC')->get_where('payroll.saldo_cuti', array('kode_pt' => $row_npk->kode_pt, 'no_npk' => $row_npk->no_npk, 'status_aktif' => 't', 'status_cuti' => 'CUTI TAHUNAN'));
            if($saldo_cuti->num_rows() > 0) {
              $sisa = 0;
              $i=1;
              foreach ($saldo_cuti->result() as $row_saldo) {
                  if($i==1){
                    $sisa = $row_saldo->saldo_akhir - $jml_hari;
                    if ($row_saldo->saldo_akhir <=0){
                      $real_cuti=0;
                      $sisa = -$jml_hari;
                      if($saldo_cuti->num_rows() == 1) {
                        $real_cuti=$jml_hari;
                      }
                    }else if($sisa <= 0 && $saldo_cuti->num_rows() > 1){
                      $real_cuti = $row_saldo->saldo_akhir; 
                    }else{
                      $real_cuti = $jml_hari;
                    }    
                  }else{           
                    if($sisa < 0) {
                      $real_cuti = abs($sisa);
                    } else {
                      $real_cuti = 0; 
                    } 
                  }
                
                $this->db->query("UPDATE payroll.saldo_cuti SET realisasi_cuti=realisasi_cuti+".($real_cuti).", saldo_akhir=".$row_saldo->saldo_awal."-(realisasi_cuti+".($real_cuti).") WHERE kode_pt = '".$row_saldo->kode_pt."' AND no_npk = '".$row_saldo->no_npk."' AND tahun = '".$row_saldo->tahun."' AND status_cuti = '".$row_saldo->status_cuti."';");
                $this->db->query("INSERT INTO payroll.temp_cuti_bersama 
                                  VALUES (?,?,?,?,?,?,?,?)",
                                  array(
                                  $param['tahun'],  
                                  $row_saldo->tahun,
                                  $row_saldo->no_npk,
                                  $real_cuti,
                                  '2',
                                  $this->session->userdata['logged_in']['npk'],
                                  'now()',
                                  $row_saldo->kode_pt));
                  $i++;              
              }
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

    public function update_cuti_bersama($param){
        $this->db->trans_start();
        for($i = 0; $i<count($param['tanggal']) ; $i++){
          $query1 = $this->db->query("UPDATE payroll.master_cuti_bersama 
                                    SET flag = '1'
                                    WHERE tahun = ?
                                    AND tanggal = ?",
                                    array($param['tahun'],
                                    $param['tanggal'][$i]));

          $container = $param['tanggal'][$i];
          $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
          'batal-simpan : setup master cuti bersama | '.
          'data : '.$container;
          $this->master->log($string);
        }

        $data_edit = $this->db->get_where('payroll.temp_cuti_bersama', array('tahun' => $param['tahun']));
        if($data_edit->num_rows > 0) {
            foreach ($data_edit->result() as $row_edit) {
                $this->db->query("UPDATE payroll.saldo_cuti SET realisasi_cuti = (realisasi_cuti-'".($row_edit->jml_hari)."'), saldo_akhir= (saldo_awal - (realisasi_cuti-'".($row_edit->jml_hari)."'))  WHERE kode_pt = '".$row_edit->kode_pt."' AND no_npk = '".$row_edit->no_npk."' AND tahun = '".$row_edit->tahun_saldo."';");
            }
        }

        $this->db->trans_complete();
        if ($this->db->trans_status() === FALSE) {
          return false;
        }else{
          return true;
        } 
    }

    public function hapus_cuti_bersama($param){
        $this->db->trans_start();

        for($i = 0; $i<count($param['tanggal']) ; $i++){

          if($param['tanggal'][$i] != '') {
              $query1 = $this->db->query("DELETE FROM payroll.master_cuti_bersama 
                                        WHERE tahun = ?
                                        AND tanggal = ?",
                                        array(
                                        $param['tahun'],
                                        $param['tanggal'][$i]));

              $query2 = $this->db->query("DELETE FROM payroll.temp_cuti_bersama 
                                            WHERE tahun = ?",
                                            array($param['tahun']));
          }

          $container = $param['tanggal'][$i];
          $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
          'delete : setup master cuti bersama | '.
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

    public function model_cb_detail($data) {
      $tahun = $data['tahun'];
      $query = $this->db->query("SELECT *,to_char(tanggal, 'DD-MM-YYYY') as tgl FROM payroll.master_cuti_bersama WHERE tahun='".$tahun."'");
      return $query->result();
    }

    public function mass_leave_date($param){
      $where = '';
      if ($param['tanggal'] != '') {
        $where .= " AND tanggal = '".$param['tanggal']."'";
      }
      
      $query = $this->db->query("SELECT * FROM payroll.master_cuti_bersama WHERE 1=1 " .$where. " order by tanggal");
      return $query->result() ;
    }


    public function get_gapok($data){
      $where ="";


      $inti = (int)$data['kode_pt']-1;
      $plasma = (int)$data['kode_pt']+1;

      if (isset($data['kode_npk']) && $data['kode_npk'] != "") {
        $where .= " AND no_npk = '".$data['kode_npk']."'";
                                        
      }

      if (isset($data['kode_pt']) && $data['kode_pt'] != "") {
        $where .= " AND (kode_pt = '".$data['kode_pt']."' or kode_pt = '".$inti."' or kode_pt = '".$plasma."')";
      }
      $query = $this->db->query("SELECT gaji_pokok FROM payroll.master_biodata WHERE 1=1 " .$where);
      
      if($query->num_rows > 0 ){
        return $query->result() ;        
      }else{
        return false;
      }   
}

    public function model_last_adj_cuti($site_id){
        $this->db->trans_start();
        $query = $this->db->query("SELECT (CASE WHEN (trim(substring(no_adj_cuti from 4 for 3)) IS NULL 
                                        OR trim(substring(no_adj_cuti from 4 for 3)) = '')THEN '0' 
                                        ELSE trim(substring(no_adj_cuti from 4 for 3)) END) AS no_akhir
                                   FROM payroll.transaksi_adj_cuti
                                        WHERE trim(substring(no_adj_cuti from 8 for 5)) = '".$site_id."'
                                        AND CAST(coalesce(
                                          (CASE WHEN (trim(substring(no_adj_cuti from 14 for 2)) IS NULL 
                                            OR trim(substring(no_adj_cuti from 14 for 2)) = '') 
                                          THEN '0' ELSE trim(substring(no_adj_cuti from 14 for 2)) 
                                          END) ,'0') as integer) = date_part('month', now())
                                        AND CAST(coalesce(
                                          (CASE WHEN (trim(substring(no_adj_cuti from 17 for 4)) IS NULL 
                                            OR trim(substring(no_adj_cuti from 17 for 4)) = '') 
                                          THEN '0' ELSE trim(substring(no_adj_cuti from 17 for 4)) 
                                          END) ,'0') as integer) = date_part('year', now())
                                        AND id_posting = '".$this->session->userdata['logged_in']['npk']."' 
                                        group by no_adj_cuti order by no_adj_cuti DESC limit 1");
        $this->db->trans_complete();

        $json = array();
        foreach ($query->result() as $row) {
            $json[] = array("no_akhir"=>$row->no_akhir);
        }

        $pcData = array('pcData'=>$json);
        print json_encode($pcData);
    }

    public function listTahunCuti(){
      $query = $this->db->query("SELECT tahun FROM payroll.saldo_cuti WHERE status_aktif = 't' and status_cuti = 'CUTI TAHUNAN' GROUP BY tahun ORDER BY tahun");
      return $query->result() ;
    }

    public function get_habis_kontrak(){
           $where = "";
    $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);

    if ($this->session->userdata['session_hak']['is_admin'] != 't') {
       
            $where .= " and a.kode_pt in (".$arrayTxt.")";
      }
     $kueri = $this->db->query("SELECT
                                a.kode_pt,
                                a.no_npk,
                                a.nama,
                                to_char(a.akhir_kontrak,'dd-mm-yyyy') as tanggal,
                                date_part('month', a.akhir_kontrak) AS bulan,
                                date_part('year', a.akhir_kontrak) as tahun,
                                b.nama_pt,
                                c.nama_organisasi
                              FROM
                                payroll.master_biodata a
                              INNER JOIN accounting.tperusahaan AS b ON a.kode_pt = b.kode_pt
                              LEFT JOIN payroll.master_kelompok_organisasi c on a.bagian = c.kode_organisasi
                              WHERE date_part('month', a.akhir_kontrak) = date_part('month', now())
                              AND
                              date_part('year', a.akhir_kontrak) = date_part('year', now())
                              ".$where."
                              ORDER BY a.nama ASC");

          return $kueri->result();
    }
    public function proses_adj_cuti($param) {
    
        $this->db->trans_start();

        $query1 = $this->db->query("DELETE FROM payroll.transaksi_adj_cuti
                                    WHERE kode_pt = '".$param['kode_pt']."' 
                                    and no_adj_cuti = '".$param['no_adj_cuti']."'");

        $query2 = $this->db->query("INSERT INTO payroll.transaksi_adj_cuti 
                                    VALUES (?,?,?,?,?,?,?,?)",
                                    array(
                                    $param['kode_pt'],
                                    $param['no_adj_cuti'],
                                    $param['ket'],
                                    '2',
                                    'now()',
                                    $param['kode_npk1'],
                                    $param['kode_npk2'],
                                    'f'));
        

        for($i = 0; $i<count($param['no_npk']); $i++) {
            if($param['kode_hiddenb'][$i] != '' && $param['kode_hiddena'][$i] != 0) {
                $query3 = $this->db->query("DELETE FROM payroll.transaksi_adj_cuti_detail 
                                        WHERE kode_pt = '".$param['kode_pt']."' 
                                        and no_adj_cuti = '".$param['no_adj_cuti']."'
                                        and tahun = ".$param['kode_hiddena'][$i]."
                                        and no_npk = '".$param['kode_hiddenb'][$i]."'");
            }
            $query4 = $this->db->query("INSERT INTO payroll.transaksi_adj_cuti_detail 
                                        VALUES (?,?,?,?,?,?,?,?,?,?)",
                                        array(
                                        $param['kode_pt'],
                                        $param['no_adj_cuti'],
                                        $param['tahun'][$i],
                                        $param['no_npk'][$i],
                                        $param['jml_cuti'][$i],
                                        $param['status'.$i],
                                        $param['jml_adj'][$i],
                                        '2',
                                        'now()',
                                        $param['kode_npk1']));
            $execute = '';
            if($param['status'.$i] == '1') {
                $execute = '-';
            } else {
                $execute = '+';
            }

            $query5 = $this->db->query("UPDATE payroll.saldo_cuti SET realisasi_cuti = (realisasi_cuti".$execute.$param['jml_adj'][$i]."), 
                                                                      saldo_akhir = saldo_awal - (realisasi_cuti".$execute.$param['jml_adj'][$i].")
                                                                      WHERE no_npk = '".$param['no_npk'][$i]."' AND tahun = '".$param['tahun'][$i]."' 
                                                                      AND status_cuti='CUTI TAHUNAN'");
        }
        //insert authorisasi
        $param['site'] = $param['kode_pt'];
        $param['modul'] = 'Penyesuaian Cuti';
        $param['no_transaksi']  =$param['no_adj_cuti'];
        $param['url_doc'] = 'payroll/cetak_adj_cuti/'.$param['kode_pt'].'/'.str_replace('/','_',$param['no_adj_cuti']);
        $param['table'] = 'payroll.transaksi_adj_cuti';
        $param['field'] = 'no_adj_cuti';

        $tingkat=1;
        $this->db->query("delete from approval where no_transaksi='".$param['no_adj_cuti']."'");
        if(trim($param['kode_npk2']) !=''){
          $param['no_npk']=$param['kode_npk2'];
          $param['tingkat']=$tingkat++;
          $param['send'] = 'true';
          $this->tool_model->add_approval($param);
        }
        if(trim($param['kode_npk1']) !=''){ 
          $param['no_npk']=$param['kode_npk1'];
          $param['tingkat']=$tingkat++;
          $param['send'] = 'true';          
          $this->tool_model->add_approval($param);
        }
       
        $container = $param['no_adj_cuti'];
        $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
        'insert : trans penyesuain cuti | '.
        'data : '.$container;
        $this->master->log($string);
       
        $this->db->trans_complete();
        if ($this->db->trans_status() === FALSE) {
          return false;
        }else{
          return true;
        } 
    }

    public function update_adj_cuti($param){
        //insert detail & header
        $this->db->trans_start();
        $query1 = $this->db->query("UPDATE payroll.transaksi_adj_cuti 
                                    SET flag = '1'
                                    WHERE kode_pt = ?
                                    AND no_adj_cuti = ?",
                                    array($param['kode_pt'],
                                    $param['no_adj_cuti']));

        $query2 = $this->db->query("UPDATE payroll.transaksi_adj_cuti_detail 
                                    SET flag = '1'
                                    WHERE kode_pt = '".$param['kode_pt']."'
                                    AND no_adj_cuti = '".$param['no_adj_cuti']."'");

        $detail_adj = $this->db->get_where('payroll.transaksi_adj_cuti_detail', 
                                            array('kode_pt' => $param['kode_pt'], 
                                                  'no_adj_cuti' => $param['no_adj_cuti']));
        if($detail_adj->num_rows() > 0) {
            foreach ($detail_adj->result() as $row) {
                $status_execute = '';
                if($row->status_adj == '1') {
                    $status_execute = '+';
                } else {
                    $status_execute = '-';
                }

                $query3 = $this->db->query("UPDATE payroll.saldo_cuti SET realisasi_cuti = (realisasi_cuti".$status_execute.$row->jml_adj."), 
                                                                      saldo_akhir = saldo_awal - (realisasi_cuti".$status_execute.$row->jml_adj.")
                                                                      WHERE no_npk = '".$row->no_npk."' AND tahun = '".$row->tahun."' 
                                                                      AND status_cuti='CUTI TAHUNAN'");
            }
        }
        
         //delete approval
        $this->tool_model->delete_approval($param['no_adj_cuti']);
        //end delete approval

        $container = $param['no_adj_cuti'];
        $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
        'buka kunci : trans penyesuain cuti | '.
        'data : '.$container;
        $this->master->log($string);
        
        $this->db->trans_complete();
        if ($this->db->trans_status() === FALSE) {
          return false;
        }else{
          return true;
        } 
  }

  
    public function get_five_years(){
     $where = "";
    $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);

    if ($this->session->userdata['session_hak']['is_admin'] != 't') {
       
            $where .= " and a.kode_pt in (".$arrayTxt.")";
      }
      $kueri = $this->db->query("SELECT
                                a.kode_pt,
                                a.no_npk,
                                a.nama,
                                to_char(a.tgl_masuk,'dd-mm-yyyy') as tanggal,
                                date_part('month', a.tgl_masuk) AS bulan,
                                date_part('year', a.tgl_masuk) as tahun,
                                date_part('year',now())- date_part('year',tgl_masuk) as selisih,
                                b.nama_pt,
                                c.nama_organisasi
                              FROM
                                payroll.master_biodata a
                              INNER JOIN accounting.tperusahaan AS b ON a.kode_pt = b.kode_pt
                              LEFT JOIN payroll.master_kelompok_organisasi c on a.bagian = c.kode_organisasi
                              WHERE date_part('month', a.tgl_masuk) = date_part('month', now())
                              AND
                              date_part('year',now())- date_part('year',a.tgl_masuk) = '5'
                              ".$where."
                              ORDER BY a.nama ASC");

          return $kueri->result();
    }

    public function get_karyawan_masuk(){
    $where = "";
    $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);

    if ($this->session->userdata['session_hak']['is_admin'] != 't') {
       
            $where .= " and a.kode_pt in (".$arrayTxt.")";
      }
        $kueri = $this->db->query("SELECT
                                  a.kode_pt,
                                  a.no_npk,
                                  a.nama,
                                  to_char(a.tgl_masuk,'dd-mm-yyyy') as tanggal,
                                  date_part('month', a.tgl_masuk) AS bulan,
                                  date_part('year', a.tgl_masuk) as tahun,
                                  date_part('year',now())- date_part('year',tgl_masuk) as selisih,
                                  b.nama_pt,
                                  c.nama_organisasi
                                FROM
                                  payroll.master_biodata a
                                INNER JOIN accounting.tperusahaan AS b ON a.kode_pt = b.kode_pt
                                LEFT JOIN payroll.master_kelompok_organisasi c on a.bagian = c.kode_organisasi
                                WHERE date_part('month', a.tgl_masuk) = date_part('month', now())
                                AND
                                date_part('year',a.tgl_masuk) = date_part('year', now())
                                ".$where."
                                ORDER BY a.nama ASC");

          return $kueri->result();
    }

  public function get_ultah(){
        $where = "";
    $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);

    if ($this->session->userdata['session_hak']['is_admin'] != 't') {
       
            $where .= " and a.kode_pt in (".$arrayTxt.")";
      }
      $kueri = $this->db->query("SELECT
                              a.kode_pt,
                              a.no_npk,
                              a.nama,
                              to_char(a.tgl_lahir,'dd-mm-yyyy') as tanggal,
                              date_part('month', a.tgl_lahir) AS bulan,
                              date_part('year', a.tgl_lahir) as tahun,
                              date_part('year',now())- date_part('year',tgl_lahir) as selisih,
                              b.nama_pt,
                              c.nama_organisasi
                            FROM
                              payroll.master_biodata a
                            INNER JOIN accounting.tperusahaan AS b ON a.kode_pt = b.kode_pt
                            LEFT JOIN payroll.master_kelompok_organisasi c on a.bagian = c.kode_organisasi
                            WHERE date_part('month', a.tgl_lahir) = date_part('month', now()) ".$where."
                            ORDER BY a.nama ASC");
      return $kueri->result();
  }

  public function get_resign(){
    $where = "";
    $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);

    if ($this->session->userdata['session_hak']['is_admin'] != 't') {
       
            $where .= " and a.kode_pt in (".$arrayTxt.")";
      }
      $kueri = $this->db->query("SELECT
                                A .kode_pt,
                                A .no_npk,
                                A .nama,
                                to_char(A .tgl_keluar, 'dd-mm-yyyy') AS tanggal,
                                date_part('month', A .tgl_masuk) AS bulan,
                                date_part('year', A .tgl_masuk) AS tahun,
                                A .tgl_keluar,
                                date_part('year', tgl_keluar) - date_part('year', tgl_masuk) AS selisih,
                                b.nama_pt,
                                C .nama_organisasi
                              FROM
                                payroll.master_biodata A
                              INNER JOIN accounting.tperusahaan AS b ON A .kode_pt = b.kode_pt
                              LEFT JOIN payroll.master_kelompok_organisasi C ON A .bagian = C .kode_organisasi
                              WHERE
                                date_part('month', A .tgl_keluar) = date_part('month', now())
                              AND date_part('year', A .tgl_keluar) = date_part('year', now())
                              ".$where."
                              ORDER BY
                                A .nama ASC");
      return $kueri->result();
  }
    
  public function hapus_adj_cuti($param){

    $this->db->trans_start();

    for($i = 0; $i<count($param['kode_hiddenb']) ; $i++){
      $query1 = $this->db->query("DELETE FROM payroll.transaksi_adj_cuti_detail
                                  WHERE kode_pt = ?
                                  AND no_adj_cuti = ?
                                  AND no_npk = ?",
                                  array($param['kode_pt'],
                                  $param['no_adj_cuti'],
                                  $param['kode_hiddenb'][$i]));

      $container = $param['kode_hiddenb'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
      'hapus : detail penyesuaian cuti '.$param['no_adj_cuti'].' | '.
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

  public function delete_adj_cuti($param){
    $this->db->trans_start();
    $query1 = $this->db->query("DELETE FROM payroll.transaksi_adj_cuti
                                WHERE kode_pt = ?
                                AND no_adj_cuti = ?",
                                array($param['kode_pt'],
                                $param['no_adj_cuti']));

    $query2 = $this->db->query("DELETE FROM payroll.transaksi_adj_cuti_detail
                                WHERE kode_pt = ?
                                AND no_adj_cuti = ?",
                                array($param['kode_pt'],
                                $param['no_adj_cuti']));
    
    $container = $param['no_adj_cuti'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
    'delete : trans penyesuaian cuti | '.
    'data : '.$container;
    $this->master->log($string);
    

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    } 
  }

    public function model_adj_cuti_heading($site_id,$no){
      $no = str_replace('_','/',$no);
      $query = $this->db->query("SELECT a.*,
                                  mb.nama as nama_pembuat,
                                  mbi.nama as nama_setuju
                                  FROM payroll.transaksi_adj_cuti a
                                  LEFT JOIN payroll.master_biodata mb on a.id_posting = mb.no_npk
                                  LEFT JOIN payroll.master_biodata mbi on a.id_setuju = mbi.no_npk
                                  WHERE a.kode_pt = '".$site_id."' AND a.no_adj_cuti = '".$no."'");

      return $query->result() ;
    }

    public function model_adj_cuti_detail($site_id,$no){
      $no = str_replace('_','/',$no);
      $query = $this->db->query("SELECT a.*,mb.nama FROM payroll.transaksi_adj_cuti_detail a
                                 LEFT JOIN payroll.master_biodata mb on a.no_npk = mb.no_npk        
                                WHERE a.kode_pt = '".$site_id."'
                                AND a.no_adj_cuti = '".$no."'
                                ORDER BY no_adj_cuti");

      return $query->result() ;
    }

     public function list_biodata_short2($param){
      $where = "";
      $select = "";
      $join = "";

      if (isset($param['kode_npk']) && $param['kode_npk'] != "") {
        $where .= " AND mb.no_npk = '".$param['kode_npk']."'";
      }

      if (isset($param['kode_pt']) && $param['kode_pt'] != "") {
        $where .= " AND  mb.kode_pt = '".$param['kode_pt']."'";
      }

      $query = $this->db->query("SELECT mb.no_npk, 
                                mb.nama,
                                mb.bagian as kode_jabatan,
                                mo6.nama_organisasi as nama_jabatan,
                                 mo3.nama_organisasi as nama_departemen,
                                 mb.kode_dept as kode_departemen
                                ".$select."
                                FROM payroll.master_biodata mb
            
                                LEFT JOIN (select kode_organisasi,nama_organisasi from payroll.master_kelompok_organisasi where kelompok_organisasi='3' GROUP BY nama_organisasi,kode_organisasi)
                                            mo3 ON mb.kode_dept = mo3.kode_organisasi 
                                LEFT JOIN payroll.master_kelompok_organisasi mo6 ON mb.bagian = mo6.kode_organisasi AND mo6.kelompok_organisasi = '6'
                                WHERE 1=1 
                                AND mb.no_npk != '1234' ".$where." ORDER BY mb.nama");
      return $query->result();
    }
    public function get_bio($data){
      $query = $this->db->query("select nama from payroll.master_biodata where no_npk = '".$data['kode_npk']."'");    
        return $query->result();
     }

    public function report_cuti_bersama($data){
        $where='';
        if (isset($data['tahun']) && $data['tahun'] != "") {
            $where .= " AND tahun = '".$data['tahun']."'";
        }
        $query = $this->db->query("SELECT * from payroll.master_cuti_bersama where 1=1".$where."");
        return $query->result();
    }

    public function report_adj_cuti($param){
        $where ="";
        if ($param['kode_pt'] != "") {
          $where .= " AND a.kode_pt = '".$param['kode_pt']."'";
        }

        if ($param['kode_npk1'] != "") {
          $where .= " AND a.no_npk = '".$param['kode_npk1']."'";
        }

        if ($param['periode1'] != "" && $param['periode2'] != "") {
          $where .= " AND a.insert_date BETWEEN '".$param['periode1']."' AND '".$param['periode2']."'";
        }

        $query = $this->db->query("SELECT A .*, b.keterangan,b.id_setuju,b.is_approved,c.nama
                                    FROM
                                      payroll.transaksi_adj_cuti_detail A
                                    LEFT JOIN payroll.transaksi_adj_cuti b ON A .no_adj_cuti = b.no_adj_cuti
                                    LEFT JOIN payroll.master_biodata c ON A.kode_pt = c.kode_pt AND A.no_npk = c.no_npk 
                                    WHERE 1 = 1 ".$where."");
        return $query->result();
    } 

    public function report_cuti_heading($param){
        $where ="";
        if ($param['kode_pt'] != "") {
          $where .= " AND a.kode_pt = '".$param['kode_pt']."'";
        }

        if ($param['kode_npk1'] != "") {
          $where .= " AND a.no_npk = '".$param['kode_npk1']."'";
        }

        if (isset($param['sts_cuti']) && $param['sts_cuti'] != "") {
          $where .= " AND a.status_cuti = '".$param['sts_cuti']."'";
        }

        $query = $this->db->query("SELECT
                                    A .kode_pt,
                                    A .no_npk,
                                    CASE
                                    WHEN (select saldo_awal from payroll.saldo_cuti where  status_aktif = 't' and  no_npk=a.no_npk and tahun=max(a.tahun) and status_cuti = '".$param['sts_cuti']."') < 0 THEN
                                      (select saldo_awal from payroll.saldo_cuti where  status_aktif = 't' and  no_npk=a.no_npk and tahun=max(a.tahun) and status_cuti = '".$param['sts_cuti']."')
                                    ELSE
                                      SUM (
                                      CASE
                                      WHEN A .saldo_awal < 0 THEN
                                        0
                                      ELSE
                                        A .saldo_awal
                                      END
                                    )
                                    END as saldo_awal,
                                    A .status_aktif,
                                    b.nama,
                                    A .status_cuti
                                  FROM
                                    payroll.saldo_cuti A
                                  LEFT JOIN payroll.master_biodata b ON A .kode_pt = b.kode_pt
                                  AND A .no_npk = b.no_npk
                                  WHERE
                                    A .status_aktif = 't' ".$where."
                                    GROUP BY a.kode_pt,a.no_npk,a.status_aktif,b.nama,a.status_cuti");
        return $query->result();
    }


    public function report_cuti_history($param){
      $where ="";
      if ($param['kode_pt'] != "") {
        $where .= " AND a.kode_pt = '".$param['kode_pt']."'";
      }

      if ($param['kode_npk1'] != "") {
        $where .= " AND a.no_npk = '".$param['kode_npk1']."'";
      }

      if ($param['lokasi'] != "" && $param['lokasi'] != "3" ) {
        $where .= " AND a.lokasi = '".$param['lokasi']."'";
      }

      if ($param['periode1'] != "" && $param['periode2'] != "") {
        $where .= " AND a.tgl_transaksi BETWEEN '".$param['periode1']."' AND '".$param['periode2']."'";
      }

      if ($param['periode3'] != "" && $param['periode4'] != "") {
        $where .= " AND (a.tgl_mulai BETWEEN '".$param['periode3']."' AND '".$param['periode4']."') OR (a.tgl_akhir BETWEEN '".$param['periode3']."' AND '".$param['periode4']."')";
      }

      if (isset($param['sts_cuti']) && $param['sts_cuti'] != "") {
        $where .= " AND a.sts_cuti = '".$param['sts_cuti']."'";
      }

      $query = $this->db->query("SELECT a.no_npk,a.no_transaksi,a.tgl_transaksi,a.tgl_mulai,
                                        a.tgl_akhir,a.jml_hari,a.keterangan,c.nama
                                  FROM
                                    payroll.transaksi_cuti_heading A
                                  LEFT JOIN payroll.saldo_cuti b ON A .kode_pt = b.kode_pt
                                  AND A .no_npk = b.no_npk
                                  LEFT JOIN payroll.master_biodata c ON A .kode_pt = c.kode_pt
                                  AND A .no_npk = c.no_npk WHERE 1=1 ".$where."
                                  GROUP BY
                                    a.no_npk,a.no_transaksi,a.tgl_transaksi,a.tgl_mulai,
                                    a.tgl_akhir,a.jml_hari,a.keterangan,c.nama");
      return $query->result();
    }

  public function check_skb_for_lhm($param){ 
    $query = $this->db->query("SELECT COALESCE(b.fisik_barang, 0) AS jumlah_lhm, 
                                       COALESCE(a.jumlah)          AS jumlah_skb 
                                FROM   inventory.transaksi_fkb_detail a 
                                       LEFT JOIN payroll.transaksi_aktifitas_detail b 
                                              ON a.no_fkb = b.no_fkb 
                                                 AND a.kode_barcode = b.kode_barcode 
                                                 AND b.tgl_register <> '".$param['tgl_transaksi']."' 
                                                 AND b.kode_pt <> '".$param['kode_pt']."' 
                                                 AND b.npk_mandor <> '".$param['mandor']."' 
                                WHERE  a.no_fkb = '".$param['no_skb']."'                                       
                                       AND a.kode_barcode = '".$param['kode_barcode']."' ");
    return $query->result();
  }

  public function list_perjadin_detail_for_jm($data){
    
      $sql = "SELECT '-' as lokasi, '-' as tm,b.kode_perkiraan , b.sts as status_perkiraan,c.nama_perkiraan,b.kode_activity ,
                                 a.total_plan as jumlah, '-' as  bulan_tanam, '-' as tahun_tanam,'' as periode_panen
                                 FROM payroll.perjalanan_dinas_heading a
                                 left join accounting.setup_otomatis_jurnal b on a.kode_pt=b.kode_pt and b.kode_transaksi='006' and b.kel = '1'
                                 left join accounting.setup_kode_perkiraan c on b.kode_pt=c.kode_pt and b.kode_perkiraan=c.kode_perkiraan
                                 WHERE a.no_dl='".$data['no_dl']."'";
      $sql .="union
               SELECT '-' as lokasi, '-' as tm,b.kode_perkiraan , b.sts as status_perkiraan,c.nama_perkiraan,b.kode_activity ,
               a.total_real as jumlah, '-' as  bulan_tanam, '-' as tahun_tanam,'' as periode_panen
               FROM payroll.deklarasi_dinas_heading a
               left join accounting.setup_otomatis_jurnal b on a.kode_pt=b.kode_pt and b.kode_transaksi='006' and b.kel = '2'
               left join accounting.setup_kode_perkiraan c on b.kode_pt=c.kode_pt and b.kode_perkiraan=c.kode_perkiraan
               WHERE a.no_deklarasi='".$data['no_transaksi']."'";

      $qry = $this->db->query($sql);
      return $qry->result();
    }

    public function list_status_cuti(){
        $query = $this->db->query("SELECT status_cuti FROM payroll.saldo_cuti GROUP BY status_cuti");
        return $query->result();
    }

    public function model_saldo_cuti($param){
        $where ="";
        if (isset($param['kode_pt']) && $param['kode_pt'] != "") {
          $where .= " AND kode_pt = '".$param['kode_pt']."'";
        }

        if (isset($param['kode_npk']) && $param['kode_npk'] != "") {
          $where .= " AND no_npk = '".$param['kode_npk']."'";
        }

        if (isset($param['sts']) && $param['sts'] != "") {
          $where .= " AND status_cuti = '".trim($param['sts'])."'";
        }

        $query = $this->db->query("SELECT
                                    a.kode_pt,
                                    a.no_npk,
                                    a.status_cuti,
                                    a.status_aktif,
                                    CASE
                                      WHEN (select saldo_akhir from payroll.saldo_cuti where status_aktif = 't' and  no_npk=a.no_npk and tahun=max(a.tahun) and status_cuti='".trim($param['sts'])."' ) < 0 THEN
                                        (select saldo_akhir from payroll.saldo_cuti where  status_aktif = 't' and  no_npk=a.no_npk and tahun=max(a.tahun) and status_cuti='".trim($param['sts'])."')
                                      ELSE
                                        SUM (
                                        CASE
                                        WHEN A .saldo_akhir < 0 THEN
                                          0
                                        ELSE
                                          A .saldo_akhir
                                        END
                                      )
                                    END as saldo_akhir
                                  FROM
                                    payroll.saldo_cuti a
                                  WHERE
                                    a.status_aktif = 't' ".$where." GROUP BY kode_pt,no_npk,status_cuti,status_aktif ");
        return $query->result();
    }

    public function model_list_thr_bonus($param){


      $plasma = (int)$param['kode_pt']+1;

      $query = $this->db->query("SELECT
                                    b.npk_mandor,
                                    C .nama AS nama_mandor,
                                    A .no_npk,
                                    A .nama AS nama_kary,
                                    to_char(A .tgl_masuk,'DD/MM/YYYY') as tgl_masuk,
                                    A .gaji_pokok,
                                    A .t_jabatan,
                                    A .sts_makan,
                                    (case 
                                      when A.sts_makan = '1' THEN
                                        A.t_makan*25
                                      else
                                        A.t_makan
                                    end) as t_makan,
                                    (CASE 
                                      WHEN EXTRACT (DAY FROM age(DATE ('".$param['tgl_thr_bonus']."'),A .tgl_masuk)) <= 10 AND EXTRACT (DAY FROM age(DATE ('".$param['tgl_thr_bonus']."'),A .tgl_masuk)) >= 0 THEN
                                        EXTRACT (MONTH FROM age(DATE ('".$param['tgl_thr_bonus']."'),A .tgl_masuk)) + 12 * EXTRACT (YEAR FROM age(DATE ('".$param['tgl_thr_bonus']."'),A .tgl_masuk))
                                      WHEN EXTRACT (DAY FROM age(DATE ('".$param['tgl_thr_bonus']."'),A .tgl_masuk)) <= 20 AND EXTRACT (DAY FROM age(DATE ('".$param['tgl_thr_bonus']."'),A .tgl_masuk)) >= 11 THEN
                                        (EXTRACT (MONTH FROM age(DATE ('".$param['tgl_thr_bonus']."'),A .tgl_masuk)) + 12 * EXTRACT (YEAR FROM age(DATE ('".$param['tgl_thr_bonus']."'),A .tgl_masuk)))+0.5  
                                      ELSE
                                        (EXTRACT (
                                            MONTH
                                            FROM
                                              age(DATE('".$param['tgl_thr_bonus']."'), A .tgl_masuk)
                                          ) + 12 * EXTRACT (
                                            YEAR
                                            FROM
                                              age(DATE('".$param['tgl_thr_bonus']."'), A .tgl_masuk)
                                          ))+1
                                      END)
                                    AS dasar_pengali
                                  FROM
                                    payroll.master_biodata A
                                  LEFT JOIN payroll.setup_mandor_detail b ON  (a.kode_pt=b.kode_pt or b.kode_pt = '".$plasma."') AND A .no_npk = b.no_npk
                                  LEFT JOIN payroll.master_biodata C ON b .kode_pt = C .kode_pt
                                  AND b.npk_mandor = C .no_npk WHERE (a.kode_pt = '".$param['kode_pt']."'  or a.kode_pt = '".$plasma."')  and a.status_gaji =  '".$param['status_gaji']."' order by b.npk_mandor,a.no_npk");

      if ($query->num_rows() > 0) {
        return $query->result() ;
      }else{
        return false;
      }
    }

    public function model_bonus_detail($data){

        $sql = "SELECT '-' AS lokasi,'-' AS tm,b.kode_perkiraan,b.sts as status_perkiraan,C .nama_perkiraan,b.kode_activity,'-' AS bulan_tanam,'-' AS tahun_tanam,'' AS periode_panen,
                                    a.total_nilai as jumlah
                                   FROM payroll.bonus_heading a
                                   left join accounting.setup_otomatis_jurnal b on a.kode_pt=b.kode_pt and b.kode_transaksi='024' and b.kel = '".$data['kelompok']."'  
                                   left join accounting.setup_kode_perkiraan c on b.kode_pt=c.kode_pt and b.kode_perkiraan=c.kode_perkiraan
                                   WHERE a.no_bonus='".$data['no_transaksi']."'";

        $qry = $this->db->query($sql);
        return $qry->result();
    }

    public function cek_periode_gaji($param){
      $query = $this->db->query("SELECT kode_pt
                                  FROM payroll.gaji_heading
                                  WHERE 
                                  periode_akhir >= ?
                                  AND kode_pt = ?
                                  AND status_gaji = ?",
                                array(
                                $param['tgl_transaksi'],
                                $param['kode_pt'],
                                $param['status_gaji']));

    if($query->num_rows() > 0){
      return true;
    }else{
      return false;
    }
  }

}
?>