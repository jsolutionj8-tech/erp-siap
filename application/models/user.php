<?php

Class User extends CI_Model {

  // Insert registration data in database
  public function registration_insert($data) {

    // Query to check whether username already exist or not
    $condition = "npk =" . "'" . $data['npk'] . "'";
    $this->db->select('*');
    $this->db->from('users');
    $this->db->where($condition);
    $this->db->limit(1);
    $query = $this->db->get();
    if ($query->num_rows() == 0) {

    // Query to insert data in database
      $this->db->insert('users', $data);
      if ($this->db->affected_rows() > 0) {
        return true;
      }
    } else {
     return false;
    }
  }

  // Read data using username and password
  /** Hash password baru (bcrypt). */
  public static function hash_password($plain) {
    return password_hash($plain, PASSWORD_DEFAULT);
  }

  /**
   * Cek password: mendukung hash bcrypt baru dan MD5 lama.
   * Mengembalikan 'ok', 'rehash' (cocok tapi masih MD5), atau false.
   */
  public static function check_password($plain, $stored) {
    $stored = trim((string) $stored);
    if ($stored === '') return false;
    if (strlen($stored) === 32 && ctype_xdigit($stored)) {
      return hash_equals(strtolower($stored), md5($plain)) ? 'rehash' : false;
    }
    return password_verify($plain, $stored) ? 'ok' : false;
  }

  // Login: data = array('npk' => ..., 'password' => ...)
  public function login($data) {
    $npk = trim($data['npk']);
    $isSuperAdmin = ($npk === '1234'); // akun admin bawaan, tidak punya data biodata

    $query = $this->db->query(
      "SELECT usr.id, usr.password, mb.nama, mb.foto, mb.kode_pt, mb.lokasi, mb.tgl_keluar, mb.no_npk
         FROM users usr
         LEFT JOIN payroll.master_biodata mb ON usr.npk = mb.no_npk
        WHERE trim(usr.npk) = ? AND coalesce(usr.is_delete, false) = false
        ORDER BY usr.id LIMIT 1",
      array($npk)
    );
    if ($query->num_rows() !== 1) return false;
    $row = $query->row();

    // Karyawan biasa wajib punya biodata aktif (belum keluar)
    if (!$isSuperAdmin && (empty($row->no_npk) || !empty($row->tgl_keluar))) return false;

    $check = self::check_password($data['password'], $row->password);
    if ($check === false) return false;
    if ($check === 'rehash') {
      // migrasi otomatis dari MD5 ke bcrypt
      $this->db->query("UPDATE users SET password = ? WHERE id = ?", array(self::hash_password($data['password']), $row->id));
    }

    // Token login acak (satu user = satu sesi aktif). Disimpan di session CI dan tabel user_session.
    // Token disimpan di session CI agar penanda sesi selalu ikut cookie session yang dipakai untuk autentikasi.
    $token = bin2hex(random_bytes(16));
    $this->db->query("DELETE FROM user_session WHERE trim(npk) = ?", array($npk));
    $this->db->query("INSERT INTO user_session VALUES (?, ?)", array($npk, $token));

    if ($isSuperAdmin) {
      return array('id_user' => $row->id, 'nama' => 'administrator', 'foto' => '', 'lokasi' => '10111', 'ho_site' => '1', 'token' => $token);
    }
    return array(
      'token'   => $token,
      'id_user' => $row->id,
      'nama'    => $row->nama,
      'foto'    => $row->foto,
      'lokasi'  => $row->kode_pt,
      'ho_site' => $row->lokasi,
    );
  }

  // Read data from database to show data in admin page
  public function read_user_information($sess_array) {

    $condition = "npk =" . "'" . $sess_array['npk'] . "'";
    $this->db->select('*');
    $this->db->from('users');
    $this->db->where($condition);
    $this->db->limit(1);
    $query = $this->db->get();

    if ($query->num_rows() == 1) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function read_all_user_information() {
    $query = $this->db->query("SELECT a.*,b.nama
                            FROM users a
                            INNER JOIN payroll.master_biodata b on a.npk = b.no_npk");

    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function read_user_information_byid($id) {
    $condition = "id =".$id;
    $this->db->select('*');
    $this->db->from('users');
    $this->db->where($condition);
    $this->db->limit(1);
    $query = $this->db->get();

    if ($query->num_rows() == 1) {
      return $query->result();
    } else {
      return false;
    }
  }



  public function record_count() {
    $query = $this->db->query('select * from users where is_delete = FALSE and user_role !=1 ');
    $jum = $query->num_rows($query);
    return $jum;
  }

  // Fetch data according to per_page limit.
  public function fetch_data($limit, $offset, $filter = '') {
      $where ="";
      if ($filter != ""){
          $where .= " and upper(b.no_npk) like '%".$filter ."%'";
          $where .= " or upper(b.nama) like'%".$filter ."%'";                 
      }
      $query = $this->db->query("select a.*,b.nama,c.nama_pt,d.nama_organisasi as nama_jabatan ,e.nama_lokasi as lokasi  from users a 
                                  left join payroll.master_biodata b on a.npk = b.no_npk  
                                  left join accounting.tperusahaan c on b.kode_pt=c.kode_pt
                                  left join payroll.master_kelompok_organisasi d on b.bagian=d.kode_organisasi and d.kelompok_organisasi='6'
                                  left join setup_lokasi e on b.dept=e.kode_lokasi
                                  where is_delete = FALSE  ".$where." limit ".$limit." offset ".$offset );

      if ($query->num_rows() > 0) {
        return $query->result() ;
      }
      else{
        return false;
      }
     
      
  }

  public function delete_user_data($id){
    $query = $this->db->query("delete from users where id = ?", array((int) $id));
  }


  function insert_user($data){
    //insert user11
    $query = $this->db->query("SELECT count(npk) as jum FROM USERS WHERE npk = ? and is_delete != 'true'", array($data['npk']));
    $rs = $query->result();

    if ($rs[0]->jum > 0) {
      $warning_message = "NPK sudah terdaftar!";
      return $warning_message;
    }else{
      $this->db->trans_start();
      $user_id = (int) $this->db->query("SELECT nextval('users_seq') AS id")->row()->id;
      $this->db->query("INSERT INTO USERS VALUES (?, ?, ?, 0, FALSE, now())",
        array($user_id, $data['npk'], self::hash_password($data['password'])));

      if (!empty($data['check_list_pt']) && is_array($data['check_list_pt'])) {

        foreach ($data['check_list_pt'] as $list_pt) {
          $query = $this->db->query("insert into hak_akses_pt values ('".$user_id."','".$list_pt."' )");
        }
      }
      
      $sql = "INSERT INTO hak_akses 
        VALUES ((nextval('akses_seq')), 
          ".$user_id.",
          'now()',
          '".$data['is_admin']."',
          '".$data['is_aktivitas']."',
          '".$data['is_bulanan']."'";
      $post = $this->user->column_hak_akses();

      foreach ($post as $row) {
            $sql .= ",'".$data[trim($row->column_name)]."'";
      }    
      $sql.=")";

      $query2 = $this->db->query($sql);
      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        $warning_message = "Data gagal disimpan";
        return $warning_message;
      }else{
        return '1';
      }
    }
  }

  function edit_user($data){
    //insert user
    $this->db->trans_start();
    if ($data['password'] != "") {
      $this->db->query("UPDATE USERS SET PASSWORD = ?, insert_date = now() WHERE id = ?", array(self::hash_password($data['password']), (int) $data['id']));
    }

     $this->db->query("delete from hak_akses where user_id='".$data['id']."'");
     $this->db->query("delete from hak_akses_pt where user_id='".$data['id']."'");
    $sql = "INSERT INTO hak_akses 
        VALUES ((nextval('akses_seq')), 
          ".$data['id'].",
          'now()',
          '".$data['is_admin']."',
          '".$data['is_aktivitas']."',
          '".$data['is_bulanan']."'";
      $post = $this->user->column_hak_akses();
      foreach ($post as $row) {
            $sql .= ",'".$data[trim($row->column_name)]."'";
      }    
      $sql.=")";

      $this->db->query($sql);
      $this->db->trans_complete();

      
      if (!empty($data['check_list_pt']) && is_array($data['check_list_pt'])) {

        foreach ($data['check_list_pt'] as $list_pt) {

          $this->db->query("insert into hak_akses_pt values ('".$data['id']."','".$list_pt."' )");
        }
      }

    //$this->db->query('ANOTHER QUERY...');
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    }
  }

  function edit_personal($data){
    //insert user
    $this->db->trans_start();
    if ($data['password'] != "") {
      $this->db->query("UPDATE USERS SET PASSWORD = ?, insert_date = now() WHERE id = ?", array(self::hash_password($data['password']), (int) $data['id']));
    }
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      $container = '';
        $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '. 
        'edit : password  | '.
        'data : '.$container;
        $this->master->log($string);
      return true;
    }
  }

  public function sessHak($id){
      $query = $this->db->query("select * from hak_akses where user_id = ".$id);
      
      foreach ($query->result() as $row){
          $sess_hak = array(
            'is_admin'  => $row->is_admin,
            // 'is_pay_smb'=> $row->is_pay_smb,
            // 'is_pay_snaph'=> $row->is_pay_snaph,
            // 'is_pay_sk'   => $row->is_pay_sk,
            // 'is_pay_tah'  => $row->is_pay_tah,
            // 'is_pay_tpg'  => $row->is_pay_tpg,
            // 'is_pay_rmb'  => $row->is_pay_rmb,
            // 'is_pay_ru'   => $row->is_pay_ru,
            // 'is_pay_utt'  => $row->is_pay_utt,
            // 'is_sal_sb'   => $row->is_sal_sb,
            // 'is_sal_tso'  => $row->is_sal_tso,
            // 'is_sal_tdo'  => $row->is_sal_tdo,
            // 'is_sal_tspb' => $row->is_sal_tspb,
            // 'is_sal_ti'   => $row->is_sal_ti,
            // 'is_sal_rso'  => $row->is_sal_rso,
            // 'is_sal_rdo'  => $row->is_sal_rdo,
            // 'is_sal_rspb' => $row->is_sal_rspb,
            // 'is_sal_ri' => $row->is_sal_ri,
             'is_pay_aktivitas'=> $row->is_aktivitas,
             'is_pay_bulanan'  => $row->is_bulanan,
            // 'is_pay_backup'   => $row->is_pay_backup,
            // 'is_pay_restore'  => $row->is_pay_restore,
            // 'is_sal_backup'   => $row->is_sal_backup,
            // 'is_sal_restore'  => $row->is_sal_restore,
            // 'is_inv_ss'   => $row->is_inv_ss,
            // 'is_inv_sjb'  => $row->is_inv_sjb,
            // 'is_inv_mbi'  => $row->is_inv_mbi,
            // 'is_inv_mba'  => $row->is_inv_mba,
            // 'is_inv_pr'   => $row->is_inv_pr,
            // 'is_inv_po'   => $row->is_inv_po,
            // 'is_inv_ttg'  => $row->is_inv_ttg,
            // 'is_inv_spb'  => $row->is_inv_spb,
            // 'is_inv_skb'  => $row->is_inv_skb,
            // 'is_inv_pb'   => $row->is_inv_pb,
            // 'is_inv_rpr'  => $row->is_inv_rpr,
            // 'is_inv_rttg' => $row->is_inv_rttg,
            // 'is_inv_rspb' => $row->is_inv_rspb,
            // 'is_inv_rskb' => $row->is_inv_rskb,
            // 'is_inv_rpb'  => $row->is_inv_rpb,
            // 'is_inv_so'   => $row->is_inv_so,
            // 'is_inv_a'    => $row->is_inv_a,
            // 'is_inv_ppe'  => $row->is_inv_ppe,
            // 'is_inv_rpo'  => $row->is_inv_rpo,
            // 'is_inv_rmd'  => $row->is_inv_rmd,
            // 'is_inv_backup'  => $row->is_inv_backup,
            // 'is_inv_restore' => $row->is_inv_restore,
            // 'is_akt_kp'   => $row->is_akt_kp,
            // 'is_akt_sakp'  => $row->is_akt_sakp,
            // 'is_akt_ka'  => $row->is_akt_ka,
            // 'is_akt_soj'  => $row->is_akt_soj,
            // 'is_akt_jtj'   => $row->is_akt_jtj,
            // 'is_akt_tj'   => $row->is_akt_tj,
            // 'is_akt_ppp'  => $row->is_akt_ppp,
            // 'is_akt_bpu'  => $row->is_akt_bpu,
            // 'is_akt_jm'  => $row->is_akt_jm,
            // 'is_akt_skp'   => $row->is_akt_skp,
            // 'is_akt_budget'  => $row->is_akt_budget,
            // 'is_akt_rppp' => $row->is_akt_rppp,
            // 'is_akt_rbpu' => $row->is_akt_rbpu,
            // 'is_akt_rjm' => $row->is_akt_rjm,
            // 'is_akt_rmbb'  => $row->is_akt_rmbb,
            // 'is_akt_rrk'   => $row->is_akt_rrk,
            // 'is_akt_rlr'    => $row->is_akt_rlr,
            // 'is_akt_rn'  => $row->is_akt_rn,
            // 'is_akt_patb'  => $row->is_akt_patb,
            // 'is_akt_tbat'  => $row->is_akt_tbat,
            // 'is_akt_backup'  => $row->is_akt_backup,
            // 'is_akt_restore' => $row->is_akt_restore

          );

        $this->session->set_userdata('session_hak', $sess_hak);

        

     }
     return $query->result_array();
  }

  public function sessHak_pt($id){
      $hak_pt=array();
      $query = $this->db->query("select kode_pt from hak_akses_pt where user_id = '".$id."'");
      foreach ($query->result() as $row){
        $site = "'". $row->kode_pt."'";
        array_push($hak_pt,$site);
      }
      $this->session->set_userdata('session_hak_pt', $hak_pt);
  }
  public function modelUserId(){
      $query = $this->db->query("SELECT u.id,u.npk,mb.nama
                                FROM public.users u 
                                INNER JOIN payroll.master_biodata mb ON u.npk = mb.no_npk 
                                WHERE u.is_delete = FALSE GROUP BY u.npk,u.id,mb.nama order by u.npk");

      $json = array();
      foreach ($query->result() as $row) {
          $json[] = array("id_user"=>$row->id,
                          "npk"=>trim($row->npk),
                          "nama"=>trim($row->nama));
      }

      $dataUserId = array('dataUserId'=>$json);
      print json_encode($dataUserId);
    }

     public function cekSession($npk) {
      $query = $this->db->query("select npk from user_session where npk='".$npk."'");
      
      if ($query->num_rows() > 0) {
        return true;
      }else{
        return false;
      }
     }
     public function buka_session($data,$dataDetail){
        $this->db->trans_start();
        $kode_pt = $data['kode_pt'];
        $awal = 0;
        $akhir=count($dataDetail['npk']) - 1;
        for ($i = $awal ; $i <= $akhir ; $i++  ){
            if ($dataDetail['npk'][$i] !== ''){
                $this->db->query("delete from user_session where npk='".$dataDetail['npk'][$i]."'");
            }
        }
        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
          return false;
        }else{
           $this->master->log('Buka Session');
          return true;
        }
     }

    public function list_modul($jenis='',$modul=''){
      $where ="";
      if (isset($jenis) && $jenis != '') {
        $where .= "AND trim(jenis_modul) = '".trim($jenis)."'";
      }  
      if (isset($modul) && $modul != '') {
        $where .= "AND trim(nama_modul) = '".trim($modul)."'";
      }  
      $sql = $this->db->query("select * from modul where 1=1 ".$where." order by no_urut_modul,jenis_modul,no_urut");
      return $sql->result();
    }

     public function model_proses_buka_transaksi($data,&$status){
        $this->db->trans_start();

        //inisialiasi table
        if(trim($data['nama_modul']) == 'Aktivitas HK Karyawan'){
          $table = 'payroll.transaksi_aktifitas_heading';
          $field ='no_transaksi'; 
          $field_posting = 'tgl_posting_jurnal';
          $field_closing = "and status_closing='1'";
        }else if(trim($data['nama_modul']) == 'Tanda Terima Gudang (TTG)'){
          $table = 'inventory.transaksi_ttg_heading';
          $field ='no_ttg'; 
          $field_posting = 'tgl_posting_hutang';
          $field_closing = "and tgl_posting is null";
        }else if(trim($data['nama_modul']) == 'Slip Keluar Barang (SKB)'){
          $table = 'inventory.transaksi_fkb_heading';
          $field ='no_fkb'; 
          $field_posting = 'tgl_posting';
          $field_closing = "";
        }else if(trim($data['nama_modul']) == 'Transaksi Aktifitas Harian Kerja (TAHK)'){
          $table = 'spk.tahk_heading';
          $field ='no_tahk'; 
          $field_posting = 'tgl_posting_jurnal';
          $field_closing = "and tgl_posting is null";
        }else if(trim($data['nama_modul']) == 'Transaksi Operasional Teknik'){
          $table = 'pabrik.transaksi_operasional_teknik';
          $field ='no_transaksi'; 
          $field_posting = 'tgl_posting';
          $field_closing = "";
        }

        //cek apakah edit transaksi
        if($data['tipe'] == '2'){
          $sql = $this->db->query("select ".$field." from ".$table. " where ".$field."='".$data['no_transaksi']."' and ".$field_posting." is not null ".$field_closing);
          if($sql->num_rows == 0){
            $status = 'empty';
            return false;
          }


          //get no jurnal yang akan dibalik
          $sqlx = $this->db->query("select no_jurnal from accounting.jurnal_memorial_heading where trim(no_referensi)='".$data['no_transaksi']."' order by tgl_jurnal desc limit 1");
          $rw = $sqlx->result();
          $nojurnal_balik =trim($rw[0]->no_jurnal);

          //jurnal balik
          $qry = $this->db->query("select * from accounting.jurnal_memorial_heading where trim(no_jurnal)='".$nojurnal_balik."'");
          if($qry->num_rows > 0){
            foreach ($qry->result() as $row) {
              //ambil  periode akuntansi
              $query2 = $this->db->query("SELECT BULAN, TAHUN FROM accounting.setup_periode_akuntansi WHERE kode_pt = '".$data['kode_pt']."' AND status = 'YES'");
              $tahun = $query2->row('tahun');
              $bulan = $query2->row('bulan');
              //ambil nomor jurnal terakhir
              $query_nj = $this->db->query("SELECT (CASE WHEN (trim(substring(no_jurnal from 18 for 4)) IS NULL OR trim(substring(no_jurnal from 18 for 4)) = ' ') 
                                            THEN '0' ELSE trim(substring(no_jurnal from 18 for 4)) END) AS no_akhir
                                            FROM accounting.jurnal_memorial_heading
                                            WHERE trim(substring(no_jurnal from 12 for 5)) = '".$data['kode_pt']."'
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
              $no_nj += 1;
              $no_jurnal = intval($query2->row('tahun')).'/'.str_pad(intval($query2->row('bulan')),'2','0',STR_PAD_LEFT).'/JT/'.$data['kode_pt'].'-'.str_pad($no_nj,'4','0',STR_PAD_LEFT).'.'.$this->session->userdata['logged_in']['ho_site'].'-'.$this->session->userdata['logged_in']['iduser'];
              $this->db->query("insert into accounting.jurnal_memorial_heading 
                      VALUES
                      ( '".$no_jurnal."',
                        '".$data['kode_pt']."',
                        '".$bulan."',
                        '".$tahun."',
                        '101',
                        'now()' ,
                        '".$data['no_transaksi']."' ,
                        'Jurnal Balik Transaksi' ,
                        false,
                        ".$row->total_kredit." ,
                        ".$row->total_debet.",
                        null,
                        '".$this->session->userdata['logged_in']['npk']."',
                        now(),
                        '2',
                        'JT',
                        '1',
                        '-',
                        '-',
                        '-',
                        '-',
                        now(),
                        now(),
                        '".$row->dept."',
                        now(),'2')");
              $qry2 = $this->db->query("select a.* from accounting.jurnal_memorial_detail a where trim(a.no_jurnal)='".$nojurnal_balik."'");
              if($qry2->num_rows > 0){
                foreach ($qry2->result() as $row2) {
                  if(trim($row2->status) == 'D'){  
                    $status='K';
                    $jumlah_kredit = $row2->jumlah_debet;
                    $jumlah_debet =0;
                  }else if(trim($row2->status) == 'K'){  
                    $status='D';
                    $jumlah_debet = $row2->jumlah_kredit;
                    $jumlah_kredit=0;
                  }

  
                  $this->db->query("insert into accounting.jurnal_memorial_detail 
                            values 
                            ('".$data['kode_pt']."',
                              '".$no_jurnal."',
                              '".$row2->lokasi."',
                              '".$row2->kode_lokasi."',
                              '".$row2->kode_perkiraan."',
                              '".$row2->kode_activity."',
                              '".strtoupper($status)."',
                              '".$jumlah_debet."',
                              '".$jumlah_kredit."',
                              '-'
                              ,false,
                              now(),'2','".$row2->tm."','".$row2->bulan_tanam."','".$row2->tahun_tanam."','now()','".$row2->periode_panen."')");
                  //end jurnal balik


                }

                //posting jurnal balik
                  $dataPosting['kode_pt'] = $data['kode_pt'];
                  $dataPosting['no_jurnal'] = $no_jurnal;
                  $dataPosting['bulan'] = $bulan;
                  $dataPosting['tahun'] = $tahun;
                  $this->accounting_model->posting_jm($dataPosting,'');

              }
            }
             
          }
          //buka transaksi
          $this->db->query("update ".$table." set ".$field_posting."=null where ".$field."='".$data['no_transaksi']."'");
        }

        
        

        //upload dokumen ba
        // SIAP: buang path & batasi ekstensi dokumen BA
        $data['filename'] = basename(str_replace(chr(92), '/', $data['filename']));
        if (!in_array(strtolower(pathinfo($data['filename'], PATHINFO_EXTENSION)), siap_upload_types('dokumen'), true)) {
          $data['filename'] = '';
        }
        $target = "./doc_ba/" . $data['filename'];
  
        move_uploaded_file($data['tmpname'],$target);

        //insert table buka transaksi
        $this->db->query("INSERT INTO buka_transaksi(
            id,kode_pt, no_transaksi, tipe, nama_modul, dokumen, flag, id_posting, 
            tgl_transaksi, insert_date) values (nextval('buka_seq'),'".$data['kode_pt']."','".$data['no_transaksi']."','".$data['tipe']."','".$data['nama_modul']."','".$data['filename']."','2','".$this->session->userdata['logged_in']['npk']."'
                                                ,".$data['tgl_transaksi'].",'now()')" );

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
          return false;
        }else{
           $this->master->log('Buka transaksi');
          return true;
        }
     }

    public function column_hak_akses(){
      $sql = $this->db->query("select column_name,data_type from information_schema.columns where table_name = 'hak_akses' limit 10000 offset 6");
      return $sql->result();
    }

     public function column_hak_akses2(){
      $sql = $this->db->query("select column_name,data_type from information_schema.columns where table_name = 'hak_akses' and column_name <> 'is_hom_set1'  and column_name <> 'is_hom_set2' limit 10000 offset 6");
      return $sql->result();
    }
    public function list_perusahaan(){  
      $sql = $this->db->query("select * from accounting.tperusahaan order by kode_pt");
      return $sql->result();
    }

    public function insert_pengajuan_user($rs_data,$rs_data_modul){
    
      $this->db->trans_start();
      $this->db->query("delete from pengajuan_user_heading where no_register = '".$rs_data['noreg']."'");
      //insert pengajuan user heading
      $this->db->query("INSERT INTO pengajuan_user_heading(
                                    kode_pt, no_register, tgl_transaksi, pemohon, atasan, id_posting)
                            VALUES ('".$rs_data['kode_pt']."', '".$rs_data['noreg']."', '".$rs_data['tgl_register']."', '".$rs_data['npk_pemohon']."', '".$rs_data['npk_atasan']."', 
                              '".$this->session->userdata['logged_in']['npk']."');
                        ");

      //insert pengajuan user modul 
      $this->db->query("delete from pengajuan_user_akses_modul where no_register = '".$rs_data['noreg']."'");
      $length_arr = count($rs_data_modul);

      for ($i=0; $i < $length_arr; $i++) { 
        $this->db->query("INSERT INTO pengajuan_user_akses_modul(
                                  kode_pt, no_register, inisial_modul,status)
                          VALUES ('".$rs_data['kode_pt']."', '".$rs_data['noreg']."', '".$rs_data_modul[$i]."','t')");

      }


      if (!empty($rs_data['check_list_pt']) && is_array($rs_data['check_list_pt'])) {
        $this->db->query("delete from pengajuan_user_akses_pt where no_register = '".$rs_data['noreg']."'");
        foreach ($rs_data['check_list_pt'] as $list_pt) {
          $query = $this->db->query("INSERT INTO pengajuan_user_akses_pt(
                                                kode_pt, no_register, pt_akses)
                                        VALUES ('".$rs_data['kode_pt']."','".$rs_data['noreg']."', '".$list_pt."');
                                    ");
        }
      }
      

      $data['no_transaksi']  =$rs_data['noreg'];
      $data['url_doc'] = 'setup/cetak_fpu/'.str_replace('/','_',$data['no_transaksi']);
      $data['table'] = 'pengajuan_user_heading';
      $data['field'] = 'no_register';
      $data['modul'] = 'Form Pengajuan User';
      $data['site'] = $rs_data['kode_pt'];

      $tingkat=1;
      $this->db->query("delete from approval where no_transaksi='".$data['no_transaksi']."'");
      $log_sql .= "<br>".$this->db->last_query();
      if(trim($rs_data['npk_atasan']) !=''){
        $data['no_npk']=trim($rs_data['npk_atasan']);
        $data['tingkat']=$tingkat++;
        $this->tool_model->add_approval($data);
      }
      if(trim($this->session->userdata['logged_in']['npk']) !=''){
        $data['no_npk']=$this->session->userdata['logged_in']['npk'];
        $data['tingkat']=$tingkat++;
        $this->tool_model->add_approval($data);
      }
      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        $warning_message = "Data gagal disimpan";
        return $warning_message;
      }else{
        return '1';
      }
    
  }

  public function delete_pengajuan_user($noreg){
    $query = $this->db->query("delete  from pengajuan_user_heading  where no_register = '".$noreg."'");
    $query = $this->db->query("delete  from pengajuan_user_akses_modul  where no_register = '".$noreg."'");
    $query = $this->db->query("delete  from pengajuan_user_akses_pt  where no_register = '".$noreg."'");
  }

  public function insert_persetujuan_user_baru($rs_data,$rs_data_modul){
    
      $this->db->trans_start();
      //insert table user
      $user_id = (int) $this->db->query("SELECT nextval('users_seq') AS id")->row()->id;
      $this->db->query("INSERT INTO USERS VALUES (?, ?, ?, 0, FALSE, now())", array($user_id, $rs_data['npk_pemohon'], self::hash_password('a')));

      //get user id
      //end get user id

      //insert table akses pt
      if (!empty($rs_data['check_list_pt']) && is_array($rs_data['check_list_pt'])) {

        foreach ($rs_data['check_list_pt'] as $list_pt) {
          $query = $this->db->query("insert into hak_akses_pt values ('".$user_id."','".$list_pt."' )");
          //update pengajuan PT
          $this->db->query("update pengajuan_user_akses_pt set status='t'
                            where no_register='".$rs_data['noreg']."' and pt_akses='".$list_pt."'");
          //end update pengajuan PT
        }
      }
      //end insert table akses pt      

      //insert table akses modul
      $sql = "INSERT INTO hak_akses (id,user_id,insert_date,is_admin,is_aktivitas,is_bulanan,is_hom_set1,is_hom_set2)
        VALUES ((nextval('akses_seq')), 
          ".$user_id.",
          'now()',
          'f','t',
           'f','f','f')";
      $this->db->query($sql);
    
      $post = $this->user->column_hak_akses2();
      //print_r($rs_data_modul);die();
      foreach ($post as $row) {
         if(!empty($rs_data_modul[trim($row->column_name)])){
            //apabila approved
            if($rs_data['status'] == '2'){
              $sts_modul=$rs_data_modul[trim($row->column_name)];
            }else{
              $sts_modul = 'f';
            }
            $sql .= ",'".$sts_modul."'";
            //echo $row->column_name."-".$rs_data_modul[trim($row->column_name)]."1<br>"; 
            //update status pengajuan modul            
            $this->db->query("update hak_akses set ".$row->column_name." = '".$sts_modul."' where user_id='".$user_id."'");
            $this->db->query("update pengajuan_user_akses_modul set status='".$sts_modul."'
                            where no_register='".$rs_data['noreg']."' and inisial_modul='".$row->column_name."'");
            //end status pengajuan modul
        }
      }//end insert table akses modul

     // die();  
      // update heading pengajuan
      $this->db->query("update pengajuan_user_heading set status='".$rs_data['status']."' where no_register='".$rs_data['noreg']."'");
      // end update heading pengajuan

      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        $warning_message = "Data gagal disimpan";
        return $warning_message;
      }else{
        return '1';
      }
    
  }

  public function cek_user($no_npk){
    $sql = $this->db->query("select * from users where trim(npk)='".trim($no_npk)."'");
    if ($sql->num_rows >0 ){
      return true;
    }else{
      return false;
    }
  }


  public function insert_persetujuan_user_edit($rs_data,$rs_data_modul){
    
      $this->db->trans_start();
       //get user id
      $query = $this->db->query("SELECT ID FROM USERS WHERE npk ='".$rs_data['npk_pemohon']."' ");
      $rs = $query->result();
      $user_id = $rs[0]->id;
      //end get user id

      //insert table akses pt
      if (!empty($rs_data['check_list_pt']) && is_array($rs_data['check_list_pt'])) {

        $this->db->query("delete from hak_akses_pt where user_id = '".$user_id."' and kode_pt in (select pt_akses as kode_pt from pengajuan_user_akses_pt where no_register='".trim($rs_data['noreg'])."')");
        $this->db->query("update pengajuan_user_akses_pt set status='f' where no_register='".$rs_data['noreg']."'");
        foreach ($rs_data['check_list_pt'] as $list_pt) {
          $query = $this->db->query("insert into hak_akses_pt values ('".$user_id."','".$list_pt."' )");
          //update pengajuan PT
          $this->db->query("update pengajuan_user_akses_pt set status='t'
                            where no_register='".$rs_data['noreg']."' and pt_akses='".$list_pt."'");
          //end update pengajuan PT
        }
      }
      //end insert table akses pt      

      //insert table akses modul    
      $post = $this->user->column_hak_akses2();
      //print_r($rs_data_modul);die();
      foreach ($post as $row) {

            if(!empty($rs_data_modul[trim($row->column_name)])){
              //apabila approved
              if($rs_data['status'] == '2'){
                $sts_modul=$rs_data_modul[trim($row->column_name)];
              }else{
                $sts_modul = 'f';
              }
              //echo $row->column_name."-".$rs_data_modul[trim($row->column_name)]."1<br>"; die();
              //update status pengajuan modul            
              $this->db->query("update hak_akses set ".$row->column_name." = '".$sts_modul."' where user_id='".$user_id."'");
              $this->db->query("update pengajuan_user_akses_modul set status='".$sts_modul."'
                              where no_register='".$rs_data['noreg']."' and inisial_modul='".$row->column_name."'");
              //end status pengajuan modul
            }
      }//end insert table akses modul

     // die();  
      // update heading pengajuan
      $this->db->query("update pengajuan_user_heading set status='".$rs_data['status']."' where no_register='".$rs_data['noreg']."'");
      // end update heading pengajuan

      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        $warning_message = "Data gagal disimpan";
        return $warning_message;
      }else{
        return '1';
      }
    
  }

  

}

?>