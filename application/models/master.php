<?php

class Master extends CI_Model
{


  // Read data from database to show data in admin page
  public function tperusahaan()
  {
    $query = $this->db->query("select * from accounting.tperusahaan");
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function master_bagian()
  {
    $query = $this->db->query("select bagian from payroll.master_biodata group by bagian");
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function master_golongan()
  {
    $query = $this->db->query("select * from payroll.master_golongan");
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function log($ket)
  {
    $this->db->query(
      "insert into log values ((nextval('log_seq')),?,?,now())",
      array($ket, $this->session->userdata['logged_in']['npk'])
    );
  }

  public function master_biodata($data)
  {
    $where = "";

    if (isset($data['kode_pt']) &&  $data['kode_pt'] != "") {
      $where .= " and kode_pt='" . $data['kode_pt'] . "'";
    }

    $query = $this->db->query("select no_npk,nama,bagian from payroll.master_biodata where 1=1 " . $where);
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function master_blok()
  {
    $query = $this->db->query("select * from landclearing.master_blok");
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function master_blokJSON()
  {
    $query = $this->db->query("select kode_blok from landclearing.master_blok");
    $json = array();
    foreach ($query->result() as $row) {
      $json[] = array("kode_blok" => $row->kode_blok);
    }

    $data = array('data' => $json);
    print json_encode($data);
  }

  public function master_kodeAbsenJSON()
  {
    $query = $this->db->query("select * from payroll.master_kode_absen");
    $json = array();
    foreach ($query->result() as $row) {
      $json[] = array("kode_absen" => $row->kode_absen, "keterangan" => $row->keterangan);
    }

    $data = array('data' => $json);
    print json_encode($data);
  }

  public function setup_mandor_heading($data)
  {
    $query = $this->db->query("select * from payroll.setup_mandor_heading " . $where);
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function freeAnggota($data)
  {
    $where = "";
    $inti = (int)$data['site'] - 1;
    $plasma = (int)$data['site'] + 1;
    if (isset($data['site']) && $data['site'] != '') {
      $where .= " and (a.kode_pt = '" . $data['site'] . "' or a.kode_pt = '" . $inti . "' or a.kode_pt = '" . $plasma . "')";
    }
    if (isset($data['status_gaji']) && $data['status_gaji'] != '') {
      $where .= " and a.status_gaji = '" . $data['status_gaji'] . "'";
    }
    if (isset($data['lokasi']) && $data['lokasi'] != '') {
      $where .= " and a.lokasi = '" . $data['lokasi'] . "'";
    }
    $query = $this->db->query("select a.no_npk,a.nama from payroll.master_biodata a 
                                left join payroll.setup_mandor_detail b on 
                                (a.no_npk = b.no_npk)
                                where b.no_npk is null " . $where);
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function freeMandor($data)
  {
    $where = "";
    $inti = (int)$data['site'] - 1;
    $plasma = (int)$data['site'] + 1;
    if (isset($data['site']) && $data['site'] != '') {
      $where .= " and (a.kode_pt = '" . $data['site'] . "' or a.kode_pt = '" . $inti . "' or a.kode_pt = '" . $plasma . "')";
    }
    if (isset($data['lokasi']) && $data['lokasi'] != '') {
      $where .= " and a.lokasi = '" . $data['lokasi'] . "'";
    }
    $query = $this->db->query("select a.no_npk,a.nama from payroll.master_biodata a 
                                left join payroll.setup_mandor_heading b on 
                                (a.no_npk = b.npk_mandor)
                                where b.npk_mandor is null " . $where);
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function biodata_groupby($by)
  {
    $query = $this->db->query("select " . $by . " from payroll.master_biodata group by " . $by);
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function master_pendidikan()
  {
    $query = $this->db->query("select * from pendidikan order by id");
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function resizeImage($img)
  {
    //$data64 = 'iVBORw0KGgoAAAANSUhEUgAAABwAAAASCAMAAAB/2U7WAAAABl'
    // . 'BMVEUAAAD///+l2Z/dAAAASUlEQVR4XqWQUQoAIAxC2/0vXZDr'
    //    . 'EX4IJTRkb7lobNUStXsB0jIXIAMSsQnWlsV+wULF4Avk9fLq2r'
    // . '8a5HSE35Q3eO2XP1A1wQkZSgETvDtKdQAAAABJRU5ErkJggg==';
    $foto = explode(",", $img);
    $image = imagecreatefromstring(base64_decode($foto[1]));
    $w = imagesx($image);
    $h = imagesy($image);
    // Resample
    $image_p = imagecreatetruecolor('260', '360');
    imagecopyresampled($image_p, $image, 0, 0, 0, 0, '260', '360', $w, $h);


    // Buffering
    ob_start();
    imagejpeg($image_p);
    $data = ob_get_contents();
    ob_end_clean();

    $image_data_base64 = "data:image/jpeg;base64," . base64_encode($data);

    return    $image_data_base64;
  }

  public function master_kelompok_organisasi($data)
  {
    $where = "";
    $order = "order by kode_organisasi";
    if (isset($data['kode']) && $data['kode'] != '') {
      $where .= "AND kelompok_organisasi='" . trim($data['kode']) . "'";
      if ($data['kode'] == '6') {
        $order = "order by kode_organisasi::integer";
      }
    }
    if (isset($data['kode_parent']) && $data['kode_parent'] != '') {
      $where .= "AND kode_parent='" . trim($data['kode_parent']) . "'";
    }
    if (isset($data['lokasi']) && $data['lokasi'] != '') {
      $where .= "AND lokasi='" . ($data['lokasi'] == '1' ? '1' : '2') . "'";
    }
    $query = $this->db->query("select * from payroll.master_kelompok_organisasi where 1=1                                  
                                  " . $where . " " . $order);

    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function get_logo($type)
  {
    $qry = $this->db->query("select * from setup_perusahaan where nama ='AKB'");
    //$qry = $this->db->query("select * from setup_perusahaan");
    $row = $qry->result();
    // print_r($row);
    $logo = "";
    if (!empty($row[0]->jpg)) {
      if ($type == 'jpg') {
        $logo = $row[0]->jpg;
      } else  if ($type == 'png') {
        $logo = $row[0]->png;
      } else {
        $logo = $row[0]->custom;
      }
    }

    return $logo;
  }

  public function list_mandor($data)
  {
    $where = "";
    $inti = (int)$data['site'] - 1;
    if (isset($data['site']) && $data['site'] != '') {
      $where .= " and (a.kode_pt = '" . $data['site'] . "' or a.kode_pt = '" . $inti . "')";
    }
    if (isset($data['lokasi']) && $data['lokasi'] != '') {
      $where .= " and a.lokasi = '" . $data['lokasi'] . "'";
    }
    if (isset($data['statusaktifitas']) && $data['statusaktifitas'] != '') {
      $where .= " and a.status_gaji = '" . $data['statusaktifitas'] . "'";
    }
    $query = $this->db->query("select a.npk_mandor,b.nama from 
                                payroll.setup_mandor_heading a
                                left join payroll.master_biodata b 
                                on a.kode_pt=b.kode_pt and a.npk_mandor=b.no_npk
                                " . $where);
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }


  //pragma mark setup lokasi
  public function list_lokasi()
  {
    $query = $this->db->query("SELECT *
                              FROM setup_lokasi 
                              ORDER BY kode_lokasi");
    return $query->result();
  }

  public function proses_lokasi($param, &$status)
  {
    $this->db->trans_start();

    $arrs = array_count_values($param['kode_lokasi']);
    foreach ($arrs as $key) {
      if ($key > '1') {
        $status = "data-double";
        return false;
      }
    }

    $query1 = $this->db->query("DELETE FROM setup_lokasi");

    for ($i = 0; $i < count($param['kode_lokasi']); $i++) {
      $query2 = $this->db->query(
        "INSERT INTO setup_lokasi
                                      VALUES (?,?,'2')",
        array(
          $param['kode_lokasi'][$i],
          $param['nama_lokasi'][$i]
        )
      );

      $container = $param['kode_lokasi'][$i];
      $string = 'user : ' . $this->session->userdata['logged_in']['npk'] . ' | ' .
        'insert : setup lokasi | ' .
        'data : ' . $container;
      $this->master->log($string);
    }

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    } else {
      return true;
    }
  }

  public function insert_lokasi($param, &$status)
  {
    $this->db->trans_start();

    for ($i = 0; $i < count($param['kode_lokasi']); $i++) {

      if ($param['kode_lokasi'][$i] != $param['kode_hidden'][$i]) {
        $todelete = $param['kode_hidden'][$i];
      } else {
        $todelete = $param['kode_lokasi'][$i];
      }

      $query2 = $this->db->query(
        "DELETE FROM setup_lokasi 
                                  WHERE kode_lokasi = ?",
        array($todelete)
      );

      $query3 = $this->db->query(
        "INSERT INTO setup_lokasi
                                      VALUES (?,?,'2')",
        array(
          $param['kode_lokasi'][$i],
          $param['nama_lokasi'][$i]
        )
      );

      $container = $param['kode_lokasi'][$i];
      $string = 'user : ' . $this->session->userdata['logged_in']['npk'] . ' | ' .
        'insert : setup lokasi | ' .
        'data : ' . $container;
      $this->master->log($string);
    }

    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    } else {
      return true;
    }
  }

  public function update_lokasi($param, &$status)
  {
    $this->db->trans_start();

    for ($i = 0; $i < count($param['kode_lokasi']); $i++) {
      $query1 = $this->db->query(
        "UPDATE setup_lokasi
                              SET flag = '1'
                              WHERE kode_lokasi = ?",
        array($param['kode_lokasi'][$i])
      );

      $container = $param['kode_lokasi'][$i];
      $string = 'user : ' . $this->session->userdata['logged_in']['npk'] . ' | ' .
        'batal-simpan : setup lokasi | ' .
        'data : ' . $container;
      $this->master->log($string);
    }

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    } else {
      return true;
    }
  }

  public function hapus_lokasi($param, &$status)
  {
    $this->db->trans_start();

    for ($i = 0; $i < count($param['kode_lokasi']); $i++) {
      $query1 = $this->db->query(
        "DELETE FROM setup_lokasi
                                WHERE kode_lokasi = ?",
        array($param['kode_lokasi'][$i])
      );

      $container = $param['kode_lokasi'][$i];
      $string = 'user : ' . $this->session->userdata['logged_in']['npk'] . ' | ' .
        'delete : setup lokasi | ' .
        'data : ' . $container;
      $this->master->log($string);
    }

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    } else {
      return true;
    }
  }

  public function list_konversi()
  {
    $query = $this->db->query("SELECT a.kode,a.satuan,
                              case when (a.parent = '0') then
                                ''
                              else 
                                b.satuan
                              end  as nama_parent,a.parent,a.nilai,a.flag
                              FROM inventory.konversi_tabel a
                              left join inventory.konversi_tabel b on a.parent=b.kode 

                              ORDER BY kode");
    return $query->result();
  }

  public function grup_satuan()
  {
    $query = $this->db->query("SELECT satuan
                              from inventory.tabel_satuan 
                              group by satuan");
    return $query->result();
  }

  public function parent_konversi()
  {
    $query = $this->db->query("SELECT satuan,kode
                              from inventory.konversi_tabel 
                              where parent='0'
                              group by satuan,kode");
    return $query->result();
  }
  public function list_satuan()
  {
    $query = $this->db->query("SELECT satuan,flag,kode
                              FROM inventory.tabel_satuan 
                              ORDER BY kode::integer");
    return $query->result();
  }

  public function proses_modul($param, &$status)
  {
    $now = date('d/m/Y');
    $this->db->trans_start();
    for ($i = 0; $i < count($param['nama']); $i++) {

      $query2 = $this->db->query("DELETE FROM modul 
                                  WHERE   nama='" . trim($param['hidden_nama'][$i]) . "'  and 
                                  inisial='" . trim($param['hidden_inisial'][$i]) . "'  and jenis_modul='" . trim($param['hidden_jenis_modul'][$i]) . "' 
                                  and nama_modul='" . trim($param['hidden_nama_modul'][$i]) . "'");

      //cek apakah ada sudah  column yang dimaksud di hak aksus
      $sql = $this->db->query("SELECT attname 
                                FROM pg_attribute 
                                WHERE attrelid = (SELECT oid FROM pg_class WHERE relname = 'hak_akses') 
                                AND attname = '" . trim($param['hidden_inisial'][$i]) . "'");
      if ($sql->num_rows() > 0) {
        // apabila sudaha dan beda antara hidden dan current, rename colum hak akses menjadi yg terbaru
        if (trim($param['hidden_inisial'][$i] != $param['inisial'][$i])) {
          $this->db->query("ALTER TABLE hak_akses rename " . trim($param['hidden_inisial'][$i]) . " to " . trim($param['inisial'][$i]));
        }
      } else {
        // apabila belum ada tambahkan colum hak akses
        $this->db->query("ALTER TABLE hak_akses
                          ADD  " . $param['inisial'][$i] . " boolean");
      }


      $query3 = $this->db->query(
        "INSERT INTO modul
                                      VALUES (?,?,?,?,?,?,?,?,?,?)",
        array(
          $param['nama'][$i],
          $param['inisial'][$i],
          $param['jenis_modul'][$i],
          $param['nama_modul'][$i],
          $param['no_urut'][$i],
          $param['no_urut_modul'][$i],
          $param['controller'][$i],
          '2', $now, $param['tabel'][$i]
        )
      );

      $container = $param['nama'][$i];
      $string = 'user : ' . $this->session->userdata['logged_in']['npk'] . ' | ' .
        'insert : setup modul | ' .
        'data : ' . $container;
      $this->master->log($string);
    }

    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    } else {
      return true;
    }
  }

  public function update_modul($param, &$status)
  {
    $this->db->trans_start();

    for ($i = 0; $i < count($param['nama']); $i++) {
      $query1 = $this->db->query("UPDATE modul
                              SET flag = '1'
                              WHERE nama='" . trim($param['nama'][$i]) . "'  and 
                                  inisial='" . trim($param['inisial'][$i]) . "'  and jenis_modul='" . trim($param['jenis_modul'][$i]) . "' 
                                  and nama_modul='" . trim($param['nama_modul'][$i]) . "'");

      $container = $param['nama'][$i];
      $string = 'user : ' . $this->session->userdata['logged_in']['npk'] . ' | ' .
        'batal-simpan : setup modul | ' .
        'data : ' . $container;
      $this->master->log($string);
    }

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    } else {
      return true;
    }
  }

  public function hapus_modul($param, &$status)
  {
    $this->db->trans_start();

    for ($i = 0; $i < count($param['nama']); $i++) {
      $query1 = $this->db->query("DELETE FROM modul
                                WHERE nama='" . trim($param['nama'][$i]) . "'  and 
                                  inisial='" . trim($param['inisial'][$i]) . "'  and jenis_modul='" . trim($param['jenis_modul'][$i]) . "' 
                                  and nama_modul='" . trim($param['nama_modul'][$i]) . "'");

      $container = $param['nama'][$i];
      $string = 'user : ' . $this->session->userdata['logged_in']['npk'] . ' | ' .
        'delete : setup modul | ' .
        'data : ' . $container;
      $this->master->log($string);
    }

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    } else {
      return true;
    }
  }

  public function listApproval($data, $limit = '', $offset = '', $filter = 'and')
  {

    $where = "";
    $limitOffset = "";


    if (isset($data['mydoc']) && $data['mydoc'] != "") {

      $where .= " and  a.no_npk='" . $this->session->userdata['logged_in']['npk'] . "' and a.tgl_posting is null";
    }

    if (isset($data['no_transaksi']) && $data['no_transaksi'] != "") {
      $where .= " and  upper(a.no_transaksi) like '%" . strtoupper(trim($data['no_transaksi'])) . "%'";
    }

    if (isset($data['modul']) && $data['modul'] != "") {
      $where .= " and  upper(a.modul) like '%" . strtoupper(trim($data['modul'])) . "%'";
    }

    if (isset($data['status_approval']) && $data['status_approval'] != "") {
      $where .= " and  a.status='" . strtoupper(trim($data['status_approval'])) . "'";
    }


    if (isset($data['tanggal']) && $data['tanggal'] != "") {
      $where .= " and  to_char(a.insert_date,'DD/MM/YYYY')='" . $data['tanggal'] . "' ";
    }





    if (isset($data['search']) && $data['search'] != '') {
      $where .= " and (upper(b.nama_pt) like '%" . strtoupper(trim($data['search'])) . "%'";
      $where .= " or upper(a.no_transaksi) like '%" . strtoupper(trim($data['search'])) . "%'";
      $where .= " or upper(a.modul) like '%" . strtoupper(trim($data['search'])) . "%')";
    }


    if (($limit != '') || ($offset != '')) {
      $limitOffset .= "limit " . $limit . " offset " . $offset;
    }



    $query = $this->db->query("select a.*,b.nama_pt from approval a 
                                  left join accounting.tperusahaan b on a.kode_pt=b.kode_pt 
                                  left join approval c on a.no_transaksi=c.no_transaksi and c.tingkat::integer = a.tingkat::integer + 1
                                  where 1=1  and a.status_trx='1' and (c.status='t' or c.no_transaksi is null) 
               
                                  " . $where . "  ORDER BY insert_date desc " . $limitOffset);

    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function cek_level($data, $type, &$nama)
  {

    if ($type == 'approval') {
      $tingkat = floatval($data['tingkat']) + 1;
    } else {
      $tingkat = floatval($data['tingkat']) - 1;
    }
    $sql = $this->db->query("select a.status,a.no_npk,b.nama from approval a left join payroll.master_biodata b on a.no_npk=b.no_npk where a.no_transaksi='" . $data['no_transaksi'] . "' and a.tingkat = '" . $tingkat . "'");
    if ($sql->num_rows > 0) {
      $row = $sql->result();
      $status = $row[0]->status;
      if ($type == 'approval') {
        $a = $status == 'f';
      } else {
        $a = $status == 't';
      }
      if ($a) {
        $nama = $row[0]->nama;
        return false;
      } else {
        return true;
      }
    } else {
      return true;
    }
  }

  public function approval_proses($data)
  {
    $this->db->trans_start();
    $now = date('d/m/Y');
    $key = $this->tool_model->randomKey('approval', 'id_approval');
    $this->db->query("update approval set status='t' ,tgl_approval=now(), id_approval='" . $key . "' where trim(no_npk)='" . trim($this->session->userdata['logged_in']['npk']) . "' and trim(no_transaksi)='" . trim($data['no_transaksi']) . "'");

    if ($data['tingkat'] == '1') {

      $this->db->query("update " . $data['table'] . " set is_approved='t' where trim(" . $data['field'] . ")='" . trim($data['no_transaksi']) . "'");
      $this->db->query("update approval set is_approved_all='t' where trim(no_transaksi)='" . trim($data['no_transaksi']) . "'");

      if (trim($data['table']) == "inventory.transaksi_ppb_heading") {
        $sql = $this->db->query("select real_lokasi from payroll.master_biodata where no_npk='" . $this->session->userdata['logged_in']['npk'] . "'");
        $row = $sql->result();
        $lokasi = $row[0]->real_lokasi;
        if ($lokasi == '1') {
          $data['no_transaksi'] = $data['no_transaksi'];
          $sql = $this->db->query("select dept from inventory.transaksi_ppb_heading where no_ppb='" . TRIM($data['no_transaksi']) . "'");
          $row = $sql->result();
          $dept = $row[0]->dept;
          if ($dept == '2' || $dept == '4') {
            $data['email'] = "candra.setiadi@ciputraplantation.co.id";
            $data['nama'] = 'CANDRA SETIADI';
          } else {
            $data['email'] = "emeliana@ciputraplantation.co.id";
            $data['nama'] = 'EMELIANA';
          }

          $data['modul'] = 'PERMOHONAN PERMINTAAN BARANG';
          $data['tanggal'] = $this->tool_model->TanggalIndo($now);
          $type = 'follow_up';
          $this->tool_model->email($data, $type);
        }
      } else if (trim($data['table']) == "landclearing.dana_pembebasan_heading") {
        $data['no_transaksi'] = $data['no_transaksi'];
        $data['modul'] = 'DANA PEMBEBASAN LAHAN';
        $data['email'] = "dony.suprihartono@ciputraplantation.co.id";
        $data['nama'] = 'Dony Suprihartono';
        $data['tanggal'] = $this->tool_model->TanggalIndo($now);
        $type = 'follow_up';
        $this->tool_model->email($data, $type);
      } else {
        $sql = $this->db->query("select * from approval where no_transaksi='" . TRIM($data['no_transaksi']) . "'");
        $row = $sql->result();
        $table = $row[0]->tabel;
        $field = $row[0]->field;
        $modul = $row[0]->modul;

        $table_a = explode(".", $table);
        $table_name = $table_a[1];
        $schema_name = $table_a[0];

        $sql2 = $this->db->query("SELECT column_name
                                  FROM information_schema.columns
                                  WHERE table_schema = '" . trim($schema_name) . "'
                                    AND table_name   = '" . trim($table_name) . "'
                                    and column_name = 'id_posting'");

        if ($sql2->num_rows() > 0) {
          $qry  = $this->db->query("select b.e_mail,b.nama from " . $table . " a
                                  left join payroll.master_biodata b on a.id_posting=b.no_npk
                                  where " . $field . "='" . TRIM($data['no_transaksi']) . "'");
          $row2 = $qry->result();
          $data['modul']   = $modul;
          $data['email']   = $row2[0]->e_mail;
          $data['nama']    = $row2[0]->nama;
          $data['tanggal'] = $this->tool_model->TanggalIndo($now);
          $type            = 'approved';
          $this->tool_model->email($data, $type);
        }
      }
    }


    //send email atasan
    $tingkat = floatval($data['tingkat']) - 1;
    $sql = $this->db->query("select a.no_transaksi,a.tingkat,a.modul,b.e_mail,b.nama from approval a left join payroll.master_biodata b on a.no_npk=b.no_npk 
                             where trim(a.no_transaksi)='" . trim($data['no_transaksi']) . "' and a.tingkat='" . $tingkat . "'");
    if ($sql->num_rows() > 0) {

      $row = $sql->result();
      $data['no_transaksi'] = $row[0]->no_transaksi;
      $data['modul'] = $row[0]->modul;
      $data['email'] = $row[0]->e_mail;
      $data['nama'] = $row[0]->nama;
      $now = date('d/m/Y');
      $data['tanggal'] = $this->tool_model->TanggalIndo($now);

      //email notification
      if (trim($data['email']) != '' && trim($data['email']) != '-') {
        $this->tool_model->email($data);
      }
    }







    $string = 'user : ' . $this->session->userdata['logged_in']['npk'] . ' | ' .
      'insert : approval | ' . $data['no_transaksi'];
    $this->master->log($string);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    } else {
      return true;
    }
  }

  public function cancel_approval($data)
  {
    $this->db->trans_start();

    $this->db->query("update approval set status='f',tgl_approval=null, id_approval='' where trim(no_npk)='" . trim($this->session->userdata['logged_in']['npk']) . "' and trim(no_transaksi)='" . trim($data['no_transaksi']) . "'");
    if ($data['tingkat'] == '1') {
      $this->db->query("update " . $data['table'] . " set is_approved='f' where trim(" . $data['field'] . ")='" . trim($data['no_transaksi']) . "'");
      $this->db->query("update approval set is_approved_all='f' where trim(no_transaksi)='" . trim($data['no_transaksi']) . "'");
    }
    $string = 'user : ' . $this->session->userdata['logged_in']['npk'] . ' | ' .
      'cancel : approval | ' . $data['no_transaksi'];
    $this->master->log($string);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    } else {
      return true;
    }
  }

  public function listApprovalGrup($data, $limit = '', $offset = '', $filter = 'and')
  {

    $where = "";
    $limitOffset = "";
    $arrayTxt = implode(',', $this->session->userdata['session_hak_pt']);

    if (isset($data['mydoc']) && $data['mydoc'] != "") {

      $where .= " and  a.no_npk='" . $this->session->userdata['logged_in']['npk'] . "' and a.tgl_posting is null";
    }

    // if(isset($data['search']) && $data['search'] != ''){
    //     $where .= " and (upper(b.nama_pt) like '%".$data['search'] ."%'";
    //     $where .= " or upper(a.no_transaksi) like'%".$data['search'] ."%'";  
    //     $where .= " or upper(a.modul) like'%".$data['search'] ."%')";  
    // }

    if (isset($data['no_transaksi']) && $data['no_transaksi'] != "") {
      $where .= " and  upper(a.no_transaksi) like '%" . strtoupper(TRIM($data['no_transaksi'])) . "%'";
    }

    if (isset($data['modul']) && $data['modul'] != "") {
      $where .= " and  upper(a.modul) like '%" . strtoupper($data['modul']) . "%'";
    }

    if (isset($data['tanggal']) && $data['tanggal'] != "") {
      $where .= " and  to_char(a.insert_date,'DD/MM/YYYY')='" . $data['tanggal'] . "' ";
    }

    if (isset($data['status_approval']) && $data['status_approval'] != "") {
      $where .= " and  a.is_approved_all='" . $data['status_approval'] . "'";
    }

    if (isset($data['approve_by']) && $data['approve_by'] != "") {
      $where .= " and  c.real_lokasi='" . $data['approve_by'] . "'";
    }

    if (isset($data['status_doc']) && $data['status_doc'] != "") {
      if ($data['status_doc'] == '1') {
        $where .= " and  a.tgl_posting is null";
      } else {
        $where .= " and  a.tgl_posting is not null";
      }
    }

    if ($this->session->userdata['session_hak']['is_admin'] != 't') {
      $where .= " and  a.kode_pt in (" . $arrayTxt . ")";
    }
    if (($limit != '') || ($offset != '')) {
      $limitOffset .= "limit " . $limit . " offset " . $offset;
    }

    $query = $this->user->sessHak($this->session->userdata['logged_in']['iduser']);
    foreach ($query as $row) {
      $sql = $this->user->list_modul();
      $akses_modul = array();
      foreach ($sql as $row2) {
        $hak_akses[trim($row2->nama_modul)][trim($row2->inisial)] = $row[trim($row2->inisial)];

        if ($row[trim($row2->inisial)] == 't') {
          $inisial_modul = "'" . $row2->inisial . "'";
          array_push($akses_modul, $inisial_modul);
        }
      }
    }
    $arr_modul = implode(',', $akses_modul);
    $query = $this->db->query("select a.modul,a.no_transaksi,a.url_dokumen,a.tabel,b.nama_pt,a.is_approved_all,a.insert_date,a.tgl_posting,c.real_lokasi,a.status_trx, (a.tgl_posting is not NULL
AND a.status_trx ='1') AS statnya
                                 from approval a 
                                 left join accounting.tperusahaan b on a.kode_pt=b.kode_pt 
                                 left join payroll.master_biodata c on a.no_npk=c.no_npk 
                                 left join modul d on a.tabel=d.tabel
                                  where  a.tingkat='1' and d.inisial in (" . $arr_modul . ")
                                  " . $where . " group by a.modul,a.no_transaksi,a.url_dokumen,a.tabel,b.nama_pt,a.status_trx,
                                  a.insert_date,a.is_approved_all,a.tgl_posting,c.real_lokasi ORDER BY a.insert_date  desc " . $limitOffset . " ");

    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function list_bukatransaksi($data, $limit = '', $offset = '', $filter = 'and')
  {

    $where = "";
    $limitOffset = "";

    if (isset($data['search']) && $data['search'] != '') {
      $where .= " and (upper(b.nama_pt) like '%" . $data['search'] . "%'";
      $where .= " or upper(a.no_transaksi) like'%" . $data['search'] . "%')";
    }

    if (isset($data['kode_pt']) && $data['kode_pt'] != "") {
      $where .= " and upper(a.kode_pt) = '" . $data['kode_pt'] . "' ";
    }

    if (isset($data['nama_pt']) &&  $data['nama_pt'] != "") {
      $where .= " and upper(b.nama_pt) = '" . $data['nama_pt'] . "' ";
    }

    if (isset($data['no_transaksi']) &&  $data['no_transaksi'] != "") {
      $where .= " and upper(a.no_transaksi) = '" . $data['no_transaksi'] . "' ";
    }

    if (isset($data['tipe']) &&  $data['tipe'] != "") {
      $where .= " and upper(a.tipe) = '" . $data['tipe'] . "' ";
    }

    if (isset($data['nama_modul']) &&  $data['nama_modul'] != "") {
      $where .= " and upper(a.nama_modul) = '" . strtoupper($data['nama_modul']) . "' ";
    }

    if (($limit != '') || ($offset != '')) {
      $limitOffset .= "limit " . $limit . " offset " . $offset;
    }


    $query = $this->db->query("select a.* , to_char(a.tgl_transaksi,'DD/MM/YYYY') as tgl_transaksi,b.nama_pt from buka_transaksi a
                left join accounting.tperusahaan b on a.kode_pt=b.kode_pt
                where 1=1
                " . $where . "  ORDER BY a.insert_date desc " . $limitOffset);

    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function list_batch($data)
  {
    $where = "";
    if (isset($data['kode_pt']) &&  $data['kode_pt'] != "") {
      $where .= " and kode_pt = '" . $data['kode_pt'] . "' ";
    }

    if (isset($data['proses_batch']) &&  $data['proses_batch'] != "") {
      $where .= " and is_on_proses = 'f' ";
    }
    $query = $this->db->query("select * from batch where 1=1 " . $where);
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function model_proses_cctv($data)
  {
    $this->db->trans_start();

    $sql = $this->db->query("DELETE from pabrik.setup_cctv");
    for ($i = 0; $i < count($data['ch']); $i++) {
      $sql = $this->db->query("INSERT into pabrik.setup_cctv(userx,pass,chanel,ip,posisi) VALUES ('" . $data['user'][$i] . "','" . $data['pass'][$i] . "','" . $data['ch'][$i] . "','" . $data['ip'][$i] . "','" . $data['posisi'][$i] . "')");
    }


    $string = 'setup cctv : ' . $this->session->userdata['logged_in']['npk'] . ' | ' .
      'insert : setup cctv  ';

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    } else {
      return true;
    }
  }

  public function model_tampil_cctv()
  {
    $query = $this->db->query("SELECT * FROM pabrik.setup_cctv");
    return $query->result();
  }

  public function model_list_kode_pt($param)
  {
    $where = '';
    if ($param['k_pt'] != '') {
      $where .= " AND kode_pt = '" . $param['k_pt'] . "'";
    }

    $query = $this->db->query("SELECT * 
                              FROM accounting.tperusahaan 
                              WHERE 1=1 " . $where . " order by kode_pt");
    return $query->result();
  }

  public function proses_pt($param, &$status)
  {
    $this->db->trans_start();
    for ($i = 0; $i < count($param['kode_pt']); $i++) {

      $query1 = $this->db->query("DELETE FROM accounting.tperusahaan 
                                  WHERE kode_pt='" . trim($param['last_data'][$i]) . "'");

      $query2 = $this->db->query("INSERT INTO accounting.tperusahaan
                                      (kode_pt,nama_pt,option_level,alamat_p1,alamat_p2,grup_detail,no_lokasi,flag)
                                      VALUES
                                      ('" . $param['kode_pt'][$i] . "',
                                       '" . $param['nama_pt'][$i] . "',
                                        " . $param['option_level'][$i] . ",
                                       '" . $param['alamat_p1'][$i] . "',
                                       '" . $param['alamat_p2'][$i] . "', 
                                       '" . $param['group_detail'][$i] . "',
                                       '" . $param['no_lokasi'][$i] . "',
                                       '2')");

      $container = $param['kode_pt'][$i];
      $string = 'user : ' . $this->session->userdata['logged_in']['npk'] . ' | ' .
        'insert : setup perusahaan | ' .
        'data : ' . $container;
      $this->master->log($string);
    }

    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    } else {
      return true;
    }
  }

  public function update_pt($param, &$status)
  {
    $this->db->trans_start();

    for ($i = 0; $i < count($param['kode_pt']); $i++) {
      $query1 = $this->db->query("UPDATE accounting.tperusahaan
                              SET flag = '1'
                              WHERE kode_pt='" . trim($param['kode_pt'][$i]) . "'");

      $container = $param['kode_pt'][$i];
      $string = 'user : ' . $this->session->userdata['logged_in']['npk'] . ' | ' .
        'batal-simpan : setup perusahaan | ' .
        'data : ' . $container;
      $this->master->log($string);
    }

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    } else {
      return true;
    }
  }

  public function hapus_pt($param, &$status)
  {
    $this->db->trans_start();

    for ($i = 0; $i < count($param['kode_pt']); $i++) {
      $query1 = $this->db->query("DELETE FROM accounting.tperusahaan
                                WHERE kode_pt='" . trim($param['kode_pt'][$i]) . "'");

      $container = $param['kode_pt'][$i];
      $string = 'user : ' . $this->session->userdata['logged_in']['npk'] . ' | ' .
        'delete : setup modul | ' .
        'data : ' . $container;
      $this->master->log($string);
    }

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    } else {
      return true;
    }
  }

  public function model_list_no_lokasi($param)
  {
    $where = '';
    if ($param['no_lokasi'] != '') {
      $where .= " AND no_lokasi = '" . $param['no_lokasi'] . "'";
    }

    $query = $this->db->query("SELECT * 
                              FROM accounting.tperusahaan 
                              WHERE 1=1 " . $where . " order by kode_pt");
    return $query->result();
  }

  public function model_last_pengajuan_user($param)
  {
    $this->db->trans_start();
    $query = $this->db->query("SELECT (CASE WHEN (trim(substring(no_register from 5 for 3)) IS NULL OR trim(substring(no_register from 5 for 3)) = ' ') 
                                THEN '0' ELSE trim(substring(no_register from 5 for 3)) END) AS no_akhir
                                FROM pengajuan_user_heading
                                WHERE trim(substring(no_register from 11 for 5)) = '" . $param['kode_pt'] . "'
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_register from 20 for 4)) IS NULL OR trim(substring(no_register from 20 for 4)) = '') 
                                  THEN '0' ELSE trim(substring(no_register from 20 for 4)) 
                                  END) ,'0') as integer) = date_part('year', now())
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_register from 17 for 2)) IS NULL OR trim(substring(no_register from 17 for 2)) = '') 
                                  THEN '0' ELSE trim(substring(no_register from 17 for 2)) 
                                  END) ,'0') as integer) = date_part('month', now())
                              
                                AND id_posting = '" . $this->session->userdata['logged_in']['npk'] . "'
                                group by no_register 
                                order by no_register desc limit 1");
    $this->db->trans_complete();
    return $query->result();
  }

  public function list_pengajuan_user($data, $limit = '', $offset = '', $filter = 'and')
  {
    $limitOffset = "";
    $where = "";
    if (isset($data['search']) && $data['search'] != '') {
      $where .= " and (upper(a.no_register) like '%" . $data['search'] . "%'";
      $where .= " or upper(b.nama) like'%" . $data['search'] . "%'";
      $where .= " or upper(c.nama) like'%" . $data['search'] . "%'";
      $where .= " or upper(a.atasan) like'%" . $data['search'] . "%'";
      $where .= " or upper(a.pemohon) like'%" . $data['search'] . "%')";
    }
    if (($limit != '') || ($offset != '')) {
      $limitOffset .= "limit " . $limit . " offset " . $offset;
    }

    if (isset($data['no_transaksi']) && $data['no_transaksi'] != "") {

      $where .= " and a.no_register = '" . $data['no_transaksi'] . "'";
    }

    if (isset($data['approved']) && $data['approved'] != "") {

      $where .= " and a.is_approved = 't'";
    }
    $query = $this->db->query("select a.status,a.kode_pt,a.no_register, b.nama as nama_pemohon, c.nama as nama_atasan ,to_char(a.tgl_transaksi,'DD/MM/YYYY') as tgl_register,a.no_persetujuan,a.pemohon,a.atasan
                                  ,d.nama_organisasi as jabatan,e.nama_pt as nama_pt
                                   from pengajuan_user_heading a
                                  left join payroll.master_biodata b on a.pemohon=b.no_npk
                                  left join payroll.master_biodata c on a.atasan=c.no_npk
                                  left join payroll.master_kelompok_organisasi d on b.bagian=d.kode_organisasi and d.kelompok_organisasi='6' 

                                  

                                  left join accounting.tperusahaan e on a.kode_pt=e.kode_pt
                                  where 1=1
                                   " . $where . " ORDER BY a.insert_date desc " . $limitOffset);

    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function get_pengajuan_akses_modul($data)
  {
    $where = "";
    if (isset($data['no_transaksi']) && $data['no_transaksi'] != "") {
      $where .= " and a.no_register = '" . $data['no_transaksi'] . "'";
    }
    $query = $this->db->query("select trim(a.inisial_modul) as inisial_modul,b.nama_modul,b.nama as nama_sub,b.jenis_modul,a.status from pengajuan_user_akses_modul a 
                                  left join modul b on trim(a.inisial_modul) = trim(b.inisial)
                                  where 1=1 " . $where);

    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function get_pengajuan_akses_pt($data)
  {
    $where = "";
    if (isset($data['no_transaksi']) && $data['no_transaksi'] != "") {
      $where .= " and a.no_register = '" . $data['no_transaksi'] . "'";
    }
    $query = $this->db->query("select a.pt_akses,trim(a.pt_akses) as pt_akses,b.nama_pt,a.status from pengajuan_user_akses_pt a 
                                  left join accounting.tperusahaan b on a.pt_akses=b.kode_pt where 1=1 " . $where . " order by a.pt_akses");

    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function rpt_pengajuan_heading($data)
  {
    $where = "";

    if (isset($data['no_transaksi']) && $data['no_transaksi'] != "") {
      $where .= " and a.no_register = '" . $data['no_transaksi'] . "'";
    }

    $query = $this->db->query("select a.kode_pt,a.no_register, b.nama as nama_pemohon, c.nama as nama_atasan ,to_char(a.tgl_transaksi,'DD/MM/YYYY') as tgl_register,a.no_persetujuan,a.pemohon,a.atasan
                                  ,d.nama_organisasi as jabatan,e.nama_pt as nama_pt,f.nama as nama_pembuat,
                                  k.nama_organisasi as bagian_1,
                                  l.nama_organisasi as bagian_2,
                                  p.id_approval as id_approval1,q.id_approval as id_approval2,
                                  to_char(p.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(q.tgl_approval,'DD/MM/YYYY') as tgl_approval2
                                   from pengajuan_user_heading a
                                  left join payroll.master_biodata b on a.pemohon=b.no_npk
                                  left join payroll.master_biodata c on a.atasan=c.no_npk
                                  left join payroll.master_biodata f on a.id_posting=f.no_npk 
                                  left join payroll.master_kelompok_organisasi d on b.bagian=d.kode_organisasi and d.kelompok_organisasi='6' 

                                  left join payroll.master_kelompok_organisasi k on c.bagian=k.kode_organisasi and k.kelompok_organisasi='6'
                                  left join payroll.master_kelompok_organisasi l on f.bagian=l.kode_organisasi and l.kelompok_organisasi='6'
                                  

                                  left join approval p on p.no_transaksi=a.no_register and p.no_npk=a.atasan
                                  left join approval q on q.no_transaksi=a.no_register and q.no_npk=a.id_posting

                                  left join accounting.tperusahaan e on a.kode_pt=e.kode_pt
                                  where 1=1
                                   " . $where . " ORDER BY a.insert_date desc ");

    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }


  public function list_modul_status()
  {
    $query = $this->db->query("SELECT * FROM status_modul ORDER by no_urut asc");
    return $query->result();
  }
  public function model_no_sales($data)
  {
    $this->db->trans_start();
    $query = $this->db->query("SELECT
                                a.no_so,
                                a.keterangan,
                                b.no_do as donya,
                                b.no_so as sonya,
                                c.no_sj,
                                CASE a.status
                              WHEN '1' THEN
                                'Open'
                              WHEN '2' THEN
                                'Cancel'
                              WHEN '3' THEN
                                'Hold'
                              END AS statusnya,
                               a.status
                              FROM 
                                sales.transaksi_so_heading a
                              LEFT JOIN sales.transaksi_do_heading b on b.no_so=a.no_so
                              LEFT JOIN sales.transaksi_sj_heading c on c.no_do=b.no_do
                              where a.kode_pt='" . $data['kode_pt'] . "'
                                AND a.status <> '" . $data['status'] . "' and a.status <> '2' and c.no_sj is null");

    $this->db->trans_complete();
    return $query->result();
  }
  public function model_no_ppk($data)
  {
    $this->db->trans_start();
    $query = $this->db->query("SELECT
                                a.no_ppk,
                                a.nama_proyek,
                                b.no_ppk as ppknya,
                                b.no_kontrak,
                                c.no_tahk,
                                CASE a.status_trx
                                WHEN '1' THEN
                                'Open'
                                WHEN '2' THEN
                                'Cancel'
                                WHEN '3' THEN
                                'Hold'
                                END AS statusnya,
                                a.status_trx
                                FROM
                                spk.ppk_heading a
                                LEFT JOIN spk.kontrak_heading b on b.no_ppk=a.no_ppk
                                LEFT JOIN spk.tahk_heading c on c.no_kontrak = b.no_kontrak
                                WHERE a.kode_pt='" . $data['kode_pt'] . "'
                                AND a.status_trx <> '" . $data['status'] . "' and a.status_trx <> '2' AND c.no_tahk IS NULL");

    $this->db->trans_complete();
    return $query->result();
  }
  public function model_no_vc($data)
  {
    $this->db->trans_start();
    $query = $this->db->query("SELECT
                                a.no_transaksi,
                                a.keterangan,
                                CASE a.status_trx
                              WHEN '1' THEN
                                'Open'
                              WHEN '2' THEN
                                'Cancel'
                              WHEN '3' then
                                'Hold'
                              END AS statusnya,
                               a.status_trx
                              FROM
                                accounting.transaksi_pp_heading a
                              WHERE a.kode_pt='" . $data['site'] . "'
                              AND a.status_trx <> '" . $data['status'] . "' and a.status_trx <> '2'");

    $this->db->trans_complete();
    return $query->result();
  }
  public function model_jenis_status_ppb($data)
  {
    $this->db->trans_start();
    $query = $this->db->query("SELECT
                                a.no_ppb,
                                a.keterangan,
                                b.no_pr,
                                c.no_po,
                                d.no_ttg,
                                CASE a.status
                                WHEN '1' THEN
                                'Open'
                                WHEN '2' THEN
                                'Cancel'
                                WHEN '3' THEN
                                'Hold'
                                END AS statusnya,
                                a.status
                                FROM
                                inventory.transaksi_ppb_heading a
                                LEFT JOIN inventory.transaksi_pr_heading b ON b.no_ppb = a.no_ppb
                                LEFT JOIN inventory.transaksi_po_heading c on c.no_pr = b.no_pr
                                LEFT JOIN inventory.transaksi_ttg_heading d on c.no_po = d.no_po
                                WHERE a.kode_pt='" . $data['kode_pt'] . "'
                                AND a.status <> '" . $data['status'] . "' AND a.status <> '2' AND d.no_ttg IS NULL");

    $this->db->trans_complete();
    return $query->result();
  }
  public function record_count_perubahan_status($filter)
  {
    $where = "";
    if ($filter['search'] != "") {
      $where .= " AND upper(b.kode_pt) like '%" . $filter['search'] . "%'";
      $where .= " OR upper(a.noreg) like'%" . $filter['search'] . "%'";
    }

    if ($filter['date'] == "") {
      $filter['date'] = date('Y-m-d');
    }


    if ($this->session->userdata['session_hak']['is_admin'] != 't') {
      $where .= " AND a.id_posting='" . $this->session->userdata['logged_in']['npk'] . "'";
    }

    $query =  $this->db->query("SELECT * 
            FROM status_heading a
            INNER JOIN accounting.tperusahaan b on a.kode_pt=b.kode_pt
            WHERE 1=1 
            AND a.tgl_posting is null " . $where);
    return $query->num_rows();
  }

  public function fetch_data_perubahan_status($limit, $offset, $filter)
  {
    $where = "";
    if ($filter['search'] != "") {
      $where .= " AND upper(b.kode_pt) like '%" . $filter['search'] . "%'";
      $where .= " OR upper(a.noreg) like'%" . $filter['search'] . "%'";
    }

    if ($filter['date'] == "") {
      $filter['date'] = date('Y-m-d');
    }

    if ($this->session->userdata['session_hak']['is_admin'] != 't') {
      $where .= " AND a.id_posting='" . $this->session->userdata['logged_in']['npk'] . "'";
    }

    $query =  $this->db->query("SELECT
          a.kode_pt,
          a.noreg,
          to_char(a.tgl,'DD-MM-YYYY') AS tgl,
          a.status,
          b.nama_pt,
          CASE modul when '1' then 'Sales'
          when '2' then 'SPK & BAHP'
          when '3' then 'Accounting' 
          when '4' then 'inventory' end as modulnya
          FROM
          status_heading AS a
          INNER JOIN accounting.tperusahaan AS b ON a.kode_pt = b.kode_pt
          WHERE
          a.tgl_posting is null " . $where .
      "ORDER BY a.insert_date desc limit " . $limit . " offset " . $offset);

    return $query->result();
  }


  public function list_jabatan()
  {
    $query = $this->db->order_by('nama_organisasi', 'ASC')->get_where('payroll.master_kelompok_organisasi', array('kelompok_organisasi' => '6'));
    return $query->result();
  }

  public function list_modul()
  {
    $query = $this->db->query("SELECT no_urut_modul,nama_modul FROM modul GROUP BY no_urut_modul,nama_modul ORDER BY no_urut_modul,nama_modul");
    return $query->result();
  }

  public function list_sub_modul($param)
  {
    $where = '';
    if (isset($param['nama_modul']) && $param['nama_modul'] != "") {
      $where .= " and nama_modul = '" . $param['nama_modul'] . "'";
    }

    $query = $this->db->query("SELECT * FROM modul WHERE 1=1 " . $where . " ORDER BY nama_modul,jenis_modul,no_urut");

    return $query->result();
  }
  public function model_hapus_perubahan_status($data)
  {
    $this->db->trans_start();

    for ($i = 0; $i < count($data['kode_jenis_hidden']); $i++) {
      $query1 = $this->db->query(
        "DELETE FROM status_detail
                                  WHERE kode_pt = ?
                                  AND noreg = ?
                                  AND no_trx = ?",
        array(
          $data['kode_pt'],
          $data['noreg'],
          $data['kode_jenis_hidden'][$i]
        )
      );

      $container = $data['kode_jenis_hidden'][$i];
      $string = 'user : ' . $this->session->userdata['logged_in']['npk'] . ' | ' .
        'hapus : detail perubahan status ' . $data['noreg'] . ' | ' .
        'data : ' . $container;
      $this->master->log($string);
    }

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    } else {
      return true;
    }
  }
  public function model_last_status_noreg($param)
  {
    $this->db->trans_start();
    $query = $this->db->query("SELECT (CASE WHEN (trim(substring(noreg from 5 for 3)) IS NULL OR trim(substring(noreg from 5 for 3)) = ' ') 
                                THEN '0' ELSE trim(substring(noreg from 5 for 3)) END) AS no_akhir
                                FROM status_heading
                                WHERE trim(substring(noreg from 9 for 5)) = '" . $param['kode_pt'] . "'
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(noreg from 18 for 4)) IS NULL OR trim(substring(noreg from 18 for 4)) = '') 
                                  THEN '0' ELSE trim(substring(noreg from 18 for 4))
                                  END) ,'0') as integer) = date_part('year', now())
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(noreg from 15 for 2)) IS NULL OR trim(substring(noreg from 15 for 2)) = '') 
                                  THEN '0' ELSE trim(substring(noreg from 15 for 2)) 
                                  END) ,'0') as integer) = date_part('month', now())
                                AND id_posting = '" . $this->session->userdata['logged_in']['npk'] . "'
                                group by noreg 
                                order by noreg desc LIMIT 1");
    $this->db->trans_complete();
    return $query->result();
  }
  public function model_perubahan_status($data)
  {
    $this->db->trans_start();
    $query1 = $this->db->query("DELETE FROM status_heading where kode_pt='" . $data['kode_pt'] . "' AND noreg ='" . $data['noreg'] . "'");

    $query2 = $this->db->query(
      "INSERT into status_heading
                                  VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
      array(
        $data['kode_pt'],
        $data['noreg'],
        $data['tgl'],
        $data['optionStatus'],
        $data['keter'],
        '2',
        $data['kode_npk1'],
        $data['kode_npk2'],
        'f',
        null,
        'now()',
        $this->session->userdata['logged_in']['npk'],
        $data['upload_sk'],
        $data['optionModul']
      )
    );

    for ($i = 0; $i < count($data['kode_jenis']); $i++) {
      $query3 = $this->db->query("DELETE FROM status_detail where no_trx='" . $data['kode_jenis'][$i] . "' AND noreg ='" . $data['noreg'] . "'");

      $query4 = $this->db->query(
        "INSERT into status_detail VALUES(?,?,?,?,?,?,?)",
        array(
          $data['kode_pt'],
          $data['noreg'],
          $data['keterangan'][$i],
          $data['stat'][$i],
          '2',
          $data['kode_jenis'][$i],
          $data['dokumen'][$i]
        )
      );
      if ($data['optionModul'] == '1') //cek modul mana yg mau dirubah statusnya // Sales
      {
        $query5  = $this->db->query("UPDATE sales.transaksi_so_heading set status='" . $data['optionStatus'] . "' where no_so='" . $data['kode_jenis'][$i] . "'");
        $query6  = $this->db->query("UPDATE sales.transaksi_do_heading set status='" . $data['optionStatus'] . "' where no_so='" . $data['kode_jenis'][$i] . "'");
        $query07 = $this->db->query("select no_do from sales.transaksi_do_heading WHERE no_so='" . $data['kode_jenis'][$i] . "'");
        $dta07   = $query07->row('no_do');
        $query89 = $this->db->query("UPDATE approval set status_trx='" . $data['optionStatus'] . "' where no_transaksi='" . $data['kode_jenis'][$i] . "'");
        $query891 = $this->db->query("UPDATE approval set status_trx='" . $data['optionStatus'] . "' where no_transaksi='" . $dta07 . "'");
      } elseif ($data['optionModul'] == '2') // SPK & BAHP
      {
        $query7  = $this->db->query("UPDATE spk.ppk_heading set status_trx='" . $data['optionStatus'] . "' where no_ppk='" . $data['kode_jenis'][$i] . "'");
        $query8  = $this->db->query("UPDATE spk.kontrak_heading set status_trx='" . $data['optionStatus'] . "' where no_ppk='" . $data['kode_jenis'][$i] . "'");
        $query07 = $this->db->query("select no_ppk from spk.kontrak_heading WHERE no_ppk='" . $data['kode_jenis'][$i] . "'");
        $dta07   = $query07->row('no_ppk');
        $query89 = $this->db->query("UPDATE approval set status_trx='" . $data['optionStatus'] . "' where no_transaksi='" . $data['kode_jenis'][$i] . "'");
        $query891 = $this->db->query("UPDATE approval set status_trx='" . $data['optionStatus'] . "' where no_transaksi='" . $dta07 . "'");
      } elseif ($data['optionModul'] == '3') // Accounting
      {
        //$query9  = $this->db->query("UPDATE accounting.transaksi_voucher_heading set status_trx='".$data['optionStatus']."' where no_transaksi='".$data['kode_jenis'][$i]."'");

        //$kueri2 = $this->db->query("SELECT no_transaksi from accounting.transaksi_pp_detail WHERE kode_pt='".$data['kode_pt']."' and no_faktur='".$data['kode_jenis'][$i]."'");

        // $dtx1 = $kueri2->row('no_transaksi');
        // print_r($dtx1);
        // die();
        $query10  = $this->db->query("UPDATE accounting.transaksi_pp_heading set status_trx='" . $data['optionStatus'] . "' where no_transaksi='" . $data['kode_jenis'][$i] . "'");

        $query89 = $this->db->query("UPDATE approval set status_trx='" . $data['optionStatus'] . "' where no_transaksi='" . $data['kode_jenis'][$i] . "'");
      } elseif ($data['optionModul'] == '4') {
        $query11 = $this->db->query("UPDATE inventory.transaksi_ppb_heading set status='" . $data['optionStatus'] . "' where no_ppb='" . $data['kode_jenis'][$i] . "'");
        $query12 = $this->db->query("UPDATE inventory.transaksi_pr_heading set status='" . $data['optionStatus'] . "' where no_ppb='" . $data['kode_jenis'][$i] . "'");

        $query13 = $this->db->query("select no_pr from inventory.transaksi_pr_heading where kode_pt='" . $data['kode_pt'] . "' and no_ppb='" . $data['kode_jenis'][$i] . "'");
        $dta34 = $query13->num_rows();
        if ($dta34 > 0) {
          $query14 = $this->db->query("select no_pr from inventory.transaksi_pr_heading where kode_pt='" . $data['kode_pt'] . "' and no_ppb='" . $data['kode_jenis'][$i] . "'");
          $dta33 = $query14->row('no_pr');
          $query15 = $this->db->query("select no_pr from inventory.transaksi_po_heading where kode_pt='" . $data['kode_pt'] . "' and no_pr='" . $dta33 . "'");
          $data35 = $query15->row('no_pr');
          $query16 = $this->db->query("UPDATE inventory.transaksi_po_heading set status='" . $data['optionStatus'] . "' where no_pr='" . $data35 . "'");
        }
      }
      $container = $data['noreg'][$i];
      $string = 'user : ' . $this->session->userdata['logged_in']['npk'] . ' | ' .
        'insert : trans perubahan status | ' .
        'data : ' . $container;
      $this->master->log($string);
    }

    //insert authorisasi
    $data['site'] = $data['kode_pt'];
    $data['modul'] = 'Perubahan Status';
    $data['no_transaksi']  = $data['noreg'];
    $data['url_doc'] = 'setup/cetak_status/' . $data['site'] . '/' . str_replace('/', '_', $data['noreg']);
    $data['table'] = 'public.status_heading';
    $data['field'] = 'noreg';

    $tingkat = 1;
    $this->db->query("delete from approval where no_transaksi='" . $data['noreg'] . "'");

    if (trim($data['kode_npk1']) != '') {
      $data['no_npk'] = $data['kode_npk1'];
      $data['tingkat'] = $tingkat++;
      $this->tool_model->add_approval($data);
    }
    if (trim($data['kode_npk2']) != '') {

      $data['no_npk'] = $data['kode_npk2'];
      $data['tingkat'] = $tingkat++;
      $this->tool_model->add_approval($data);
    }


    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    } else {
      return true;
    }
  }
  public function model_heading_cetak_status($data)
  {
    $noreg = str_replace('_', '/', $data['noreg']);

    $where = '';
    if ($data['is_report'] == 'yes') {
      $cdate2 = explode("/", $data['date2']);
      $rdate2 = $cdate2[2] . "-" . $cdate2[1] . "-" . $cdate2[0];

      $cdate1 = explode("/", $data['date1']);
      $rdate1 = $cdate1[2] . "-" . $cdate1[1] . "-" . $cdate1[0];
      if (isset($data['kode_pt']) && $data['kode_pt'] != "" && $data['modol'] != "") {
        $where = " a.kode_pt ='" . $data['kode_pt'] . "' and a.modul ='" . $data['modol'] . "'";
      }
      if (isset($data['kode_pt']) && $data['modol'] == "") {
        $where = " a.kode_pt ='" . $data['kode_pt'] . "'";
      }
      if ($data['status'] != "") {
        $where = " a.kode_pt ='" . $data['kode_pt'] . "' and a.modul ='" . $data['modol'] . "' and a.status ='" . $data['status'] . "'";
      }
    } else {
      $where = " a.kode_pt ='" . $data['kode_pt'] . "' and a.noreg='" . $data['noreg'] . "'";
    }

    $query = $this->db->query("SELECT
                                  a.*,
                                   CASE a.modul when '1' then 'Sales'
                                  when '2' then 'SPK & BAHP'
                                  when '3' then 'Accounting' 
                                  when '4' then 'inventory' end as modulnya,
                                  b.nama_pt,
                                  to_char(A .tgl, 'DD/MM/YYYY') AS tanggal,
                                  c.nama as npk1,
                                  h.nama_organisasi as jbt1,
                                  d.nama as npk2,
                                  i.nama_organisasi as jbt2,
                                  m.id_approval as id_approval1,n.id_approval as id_approval2,to_char(m.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(n.tgl_approval,'DD/MM/YYYY') as tgl_approval2
                                FROM
                                  status_heading a
                                LEFT JOIN accounting.tperusahaan b ON a.kode_pt = b.kode_pt
                                LEFT JOIN payroll.master_biodata c ON  a.kode_npk1 = c.no_npk
                                LEFT JOIN payroll.master_biodata d ON  a.kode_npk2 = d.no_npk
                                left join payroll.master_kelompok_organisasi h on c.bagian=h.kode_organisasi and h.kelompok_organisasi='6'
                                left join payroll.master_kelompok_organisasi i on d.bagian=i.kode_organisasi and i.kelompok_organisasi='6'
                                left join approval m on m.no_transaksi=a.noreg and m.no_npk=a.kode_npk1
                                left join approval n on n.no_transaksi=a.noreg and n.no_npk=a.kode_npk2
                                WHERE " . $where . "                                    
                                  ");
    return $query->result();
  }
  public function model_detail_cetak_status($data)
  {
    $noreg = str_replace('_', '/', $data['noreg']);

    $where = '';
    if ($data['is_report'] == 'yes') {
      $cdate2 = explode("/", $data['date2']);
      $rdate2 = $cdate2[2] . "-" . $cdate2[1] . "-" . $cdate2[0];

      $cdate1 = explode("/", $data['date1']);
      $rdate1 = $cdate1[2] . "-" . $cdate1[1] . "-" . $cdate1[0];
      if (isset($data['kode_pt']) && $data['kode_pt'] != "" && $data['modol'] != "") {
        $where = " kode_pt ='" . $data['kode_pt'] . "'";
      }
      if (isset($data['kode_pt']) && $data['modol'] == "") {
        $where = " kode_pt ='" . $data['kode_pt'] . "'";
      }
    } else {
      $where = " kode_pt ='" . $data['kode_pt'] . "' and noreg='" . $data['noreg'] . "'";
    }

    $query = $this->db->query("SELECT * from status_detail
                                 WHERE " . $where . "                                    
                                  ");
    return $query->result();
  }
  public function get_perubahan_status_heading($data)
  {
    $data['noreg'] = str_replace('_', '/', $data['noreg']);
    $query = $this->db->query("SELECT a.*,
                  a1.nama as npk1,
                  a2.nama as npk2
                  From status_heading a
                  LEFT JOIN payroll.master_biodata a1 on a.kode_npk1 = a1.no_npk
                  LEFT JOIN payroll.master_biodata a2 on a.kode_npk2 = a2.no_npk
                  where a.kode_pt = '" . $data['kode_pt'] . "' and a.noreg ='" . $data['noreg'] . "'
                ");
    return $query->result();
  }

  public function get_perubahan_status_detail($data)
  {
    $data['noreg'] = str_replace('_', '/', $data['noreg']);
    $query = $this->db->query("SELECT * FROM status_detail
                  where kode_pt ='" . $data['kode_pt'] . "' and noreg ='" . $data['noreg'] . "'
                ");
    return $query->result();
  }
  public function model_update_perubahan_status($data)
  {
    $this->db->trans_start();
    $query1 = $this->db->query("SELECT * from status_detail where kode_pt='" . $data['kode_pt'] . "' and noreg='" . $data['noreg'] . "'");
    $kueri = $this->db->query("select * from status_heading where kode_pt='" . $data['kode_pt'] . "' and noreg='" . $data['noreg'] . "'");
    $datax = $kueri->row();

    foreach ($query1->result() as $row) {

      if ($datax->modul == '1') //cek modul mana yg mau dirubah statusnya // Sales
      {
        $query5  = $this->db->query("UPDATE sales.transaksi_so_heading set status='" . $row->status . "' where no_so='" . $row->no_trx . "'");
        $query6  = $this->db->query("UPDATE sales.transaksi_do_heading set status='" . $row->status . "' where no_so='" . $row->no_trx . "'");
      } elseif ($datax->modul == '2') // SPK & BAHP
      {
        $query7  = $this->db->query("UPDATE spk.ppk_heading set status_trx='" . $row->status . "' where no_ppk='" . $row->no_trx . "'");
        $query8  = $this->db->query("UPDATE spk.kontrak_heading set status_trx='" . $row->status . "' where no_ppk='" . $row->no_trx . "'");
      } elseif ($datax->modul == '3') // Accounting
      {
        //$query9  = $this->db->query("UPDATE accounting.transaksi_voucher_heading set status_trx='".$row->status."' where no_transaksi='".$row->no_trx."'");
        //$kueri2 = $this->db->query("SELECT no_transaksi from accounting.transaksi_pp_detail WHERE kode_pt='".$data['kode_pt']."' and no_faktur='".$row->no_trx."'");
        //$dtx1 = $kueri2->row('no_transaksi');
        $query10  = $this->db->query("UPDATE accounting.transaksi_pp_heading set status_trx='" . $row->status . "' where no_transaksi='" . $row->no_trx . "'");
      } elseif ($datax->modul == '4') { // Inventory
        $query11 = $this->db->query("UPDATE inventory.transaksi_ppb_heading set status='" . $row->status . "' where no_ppb='" . $row->no_trx . "'");
        $query12 = $this->db->query("UPDATE inventory.transaksi_pr_heading set status='" . $row->status . "' where no_ppb='" . $row->no_trx . "'");

        $query13 = $this->db->query("select no_pr from inventory.transaksi_pr_heading where kode_pt='" . $data['kode_pt'] . "' and no_ppb='" . $row->no_trx . "'");
        $dta34 = $query13->num_rows();
        if ($dta34 > 0) {
          $query14 = $this->db->query("select no_pr from inventory.transaksi_pr_heading where kode_pt='" . $data['kode_pt'] . "' and no_ppb='" . $row->no_trx . "'");
          $dta33 = $query14->row('no_pr');
          $query15 = $this->db->query("select no_pr from inventory.transaksi_po_heading where kode_pt='" . $data['kode_pt'] . "' and no_pr='" . $dta33 . "'");
          $data35 = $query15->row('no_pr');
          $query16 = $this->db->query("UPDATE inventory.transaksi_po_heading set status='" . $row->status . "' where no_pr='" . $data35 . "'");
        }
      }
    }

    $query3 = $this->db->query("UPDATE status_heading
                                  SET flag = '1'
                                  WHERE kode_pt = '" . $data['kode_pt'] . "'
                                  AND noreg = '" . $data['noreg'] . "'
                                  ");

    $query4 = $this->db->query("UPDATE status_detail
                                  SET flag = '1'
                                  WHERE kode_pt = '" . $data['kode_pt'] . "'
                                  AND noreg = '" . $data['noreg'] . "' 
                                  ");

    //$query5 = $this->db->query("UPDATE inventory.transaksi_ppb_heading set status=''");
    $container = $data['noreg'];
    $string = 'user : ' . $this->session->userdata['logged_in']['npk'] . ' | ' .
      'Edit : trans Perubahan status ' . $data['noreg'];
    $this->master->log($string);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    } else {
      return true;
    }
  }
}
