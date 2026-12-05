<?php
Class Inventory_model extends CI_Model {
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

  public function transaksi_SKBHeaderJSON($kode_pt){
    $query = $this->db->query("select no_fkb,date(tgl_fkb) as tgl_fkb,keterangan from inventory.transaksi_fkb_heading where kode_pt = '".$kode_pt."' order by no_fkb");
    $json = array();
    foreach ($query->result() as $row) {
      $json[] = array("no_fkb"=>$row->no_fkb,
        "tgl_fkb"=>$row->tgl_fkb,
        "keterangan"=>$row->keterangan);
    }

    $data = array('data'=>$json);
    print json_encode($data);
  }

  public function transaksi_SKBDetailJSON($kode_pt,$no_fkb){
    $query = $this->db->query("select kode_barcode, nama_barang, satuan from inventory.transaksi_fkb_detail where kode_pt = '".$kode_pt."' and no_fkb = '".$no_fkb."' group by kode_barcode,nama_barang,satuan,no_fkb order by no_fkb ");
    $json = array();
    foreach ($query->result() as $row) {
      $json[] = array("kode_barcode"=>$row->kode_barcode,
        "nama_barang"=>$row->nama_barang,
        "satuan"=>$row->satuan);
    }

    $data = array('data'=>$json);
    print json_encode($data);
  }


  // pragma mark trans suplier
public function model_master_suplier($data){
      $query = $this->db->query("SELECT * FROM sales.master_suplier
                                WHERE kode_pt = '".$data['site_id']."'
                                AND status = '2'
                                ORDER BY kode_suplier");

      $json = array();
      foreach ($query->result() as $row) {
          $json[] = array("kode_suplier"=>$row->kode_suplier,
                  "nama_suplier"   =>$row->nama_suplier,
                  "telpon"         =>$row->telpon,
                  "alamat_1"       =>$row->alamat_1,
                  "alamat_2"       =>$row->alamat_2,
                  "status_npwp"    =>$row->status_npwp,
                  "nomor_npwp"     =>$row->nomor_npwp,
                  "kode_perkiraan" =>$row->kode_perkiraan,
                  "flag"           =>$row->flag,
                  "up"             =>$row->up,
                  "alm_byr1"       =>$row->alm_byr1,
                  "alm_byr2"       =>$row->alm_byr2,
                  "alm_byr3"       =>$row->alm_byr3,
                  "no_rek"         =>$row->no_rek,
                  "nama_rek"       =>$row->nama_rek);
      }

      $data = array('data'=>$json);
      print json_encode($data);
  }

  public function model_proses_suplier($param){
    $this->db->trans_start();

    $query1 = $this->db->query("DELETE FROM sales.master_suplier
                                  WHERE kode_pt = ?
                                  AND status = ?",
                                  array($param['kode_pt'],
                                  '2'));

    for($i = 0; $i<count($param['kode']) ; $i++){
      $query2 = $this->db->query("INSERT INTO sales.master_suplier
                                  VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                                  array($param['kode_pt'],
                                  $param['kode'][$i],
                                  $param['name'][$i],
                                  $param['telpon'][$i],
                                  $param['alamat1'][$i],
                                  $param['alamat2'][$i],
                                  '1',
                                  $param['npwp'][$i],
                                  '1',
                                  '2',
                                  $param['up'][$i],
                                  '-',
                                  '-',
                                  '-',
                                  '2',
                                  '2',
                                  $param['norek'][$i],
                                  $param['namarek'][$i],
                                  'now()'));

      $container = $param['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '.
      'insert : setup master suplier | '.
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

  public function model_insert_suplier($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode']) ; $i++){

      $query1 = $this->db->query("DELETE FROM sales.master_suplier
                                    WHERE kode_pt = ?
                                    AND kode_suplier = ?
                                    AND status = '2'",
                                    array($param['kode_pt'],
                                    $param['kode'][$i]));


      $query2 = $this->db->query("INSERT INTO sales.master_suplier
                                  VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                                  array($param['kode_pt'],
                                  $param['kode'][$i],
                                  $param['name'][$i],
                                  $param['telpon'][$i],
                                  $param['alamat1'][$i],
                                  $param['alamat2'][$i],
                                  '1',
                                  $param['npwp'][$i],
                                  '1',
                                  '2',
                                  $param['up'][$i],
                                  '-',
                                  '-',
                                  '-',
                                  '2',
                                  '2',
                                  $param['norek'][$i],
                                  $param['namarek'][$i],
                                  'now()'));

      $container = $param['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '.
      'insert : setup master suplier | '.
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

  public function model_update_suplier($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode']) ; $i++){
      $query1 = $this->db->query("UPDATE sales.master_suplier
                                SET flag = '1'
                                WHERE kode_pt = ?
                                AND kode_suplier = ?
                                AND status = '2'",
                                array($param['kode_pt'],
                                $param['kode'][$i]));

      $container = $param['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '.
      'batal-simpan : setup master suplier | '.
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

  public function model_delete_suplier($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode']) ; $i++){
      $query1 = $this->db->query("DELETE FROM sales.master_suplier
                                    WHERE kode_pt = ?
                                    AND status = ?
                                    AND kode_suplier = ?",
                                    array(
                                    $param['kode_pt'],
                                    '2',
                                    $param['kode'][$i]));

      $container = $param['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '.
      'delete : setup master suplier | '.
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

  //pragma mark jenis barang
  public function model_count_jenis($param){
      $this->db->trans_start();


      $query = $this->db->query("SELECT count(jenis_barang) as count
                                FROM inventory.master_jenis_barang WHERE kode_pt = '".$param['kode_pt']."' AND jenis_barang = '".$param['jenis']."'");
      $this->db->trans_complete();
      return $query->result();
  }

  public function get_jenis_barang($data){
    $where="";

    if (isset($data['kode_pt']) &&  $data['kode_pt'] != ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="kode_pt='".$data['kode_pt']."'";
    }

    if (isset($data['jenis']) &&  $data['jenis'] != ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="jenis_barang='".$data['jenis']."'";
    }

    $query = $this->db->query("select * from inventory.master_jenis_barang ".$where." order by kode_jenis");
    return $query->result();
  }

  public function get_master_barang($data){
    $where="";

    if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.kode_pt='".$data['kode_pt']."'";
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
      $where .="trim(a.kode_jenis)='".$data['jenis']."'";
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
      $where .="a.stock_akhir between '".$data['stock1']."' and '".$data['stock2']."'";
    }

    if (isset($data['harga1']) and $data['harga1'] != "" and isset($data['harga2']) and $data['harga2'] != ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.harga_pokok between '".$data['stock1']."' and '".$data['stock2']."'";
    }

    $query = $this->db->query("select a.*,b.nama_perkiraan,coalesce(a.harga_pokok) as harga_pokok from inventory.master_barang a
                               left join accounting.setup_kode_perkiraan b on a.kode_pt=b.kode_pt and a.kode_perkiraan=b.kode_perkiraan
                               ".$where." order by a.kode_barcode");
    return $query->result();
  }

  public function get_master_asset($data){
    $where="";

    if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.kode_pt='".$data['kode_pt']."'";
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
    $query = $this->db->query("select a.*,to_char(tgl_pembelian,'DD/MM/YYYY') as tgl_beli,
                               to_char(a.tgl_stnk,'DD/MM/YYYY') as tgl_tempo,b.nama_jenis,a.kode_perkiraan,c.nama_perkiraan
                               from inventory.master_barang_asset a
                               left join inventory.master_jenis_barang b on a.kode_pt=b.kode_pt and a.kode_jenis=b.kode_jenis and b.jenis_barang='2'
                               left join accounting.setup_kode_perkiraan c on a.kode_pt=c.kode_pt and a.kode_perkiraan=c.kode_perkiraan
                               ".$where ." order by a.kode_barcode") ;
    return $query->result();
  }

  public function update_inventory_flag($site,$dept,$jenis,$barcode){
    $sql = $this->db->query("update inventory.master_barang set flag='1' where kode_pt='".$site."' and
                      dept='".$dept."' and kode_jenis='".$jenis."' and kode_barcode='".$barcode."'");
    if ($sql) {
      return true;
      $this->master->log('batal Simpan inventory');
    }else{

      return false;
    }

  }

  public function update_asset_flag($site,$dept,$jenis,$barcode){
    $sql = $this->db->query("update inventory.master_barang_asset set flag='1' where kode_pt='".$site."' and
                      dept='".$dept."' and kode_jenis='".$jenis."' and kode_barcode='".$barcode."'");
    if ($sql) {
      return true;
      $this->master->log('batal Simpan asset');
    }else{

      return false;
    }

  }

  public function inventoryPost($data,$dataDetail,&$status){

      $this->db->trans_start();

      //if ($data[4] >= 0){ // per baris
          // if ($dataDetail['lastBarcode'][$data[4]] != $dataDetail['barcode'][$data[4]]){

          //   $find['barcode'] = $dataDetail['barcode'][$data[4]];
          //   $cek = $this->get_master_barang($find);

          //   if ($cek){
          //     $status="duplicate";
          //     return false;
          //   }
          // }

          // $this->db->query("delete from inventory.master_barang where kode_pt='".$data[1]."'
          //                   and dept='".$data[2]."' and kode_jenis='".$data[3]."'
          //                   and kode_barcode='".$dataDetail['lastBarcode'][$data[4]]."'");
          // $this->db->query("insert into inventory.master_barang
          //                   (kode_pt,dept,kode_jenis,kode_barcode,kode_barang,nama_barang,satuan,insert_date,flag)
          //                   values
          //                   ('".$data[1]."','".$data[2]."','".$data[3]."','".$dataDetail['barcode'][$data[4]]."'
          //                     ,'".$dataDetail['kode'][$data[4]]."','".pg_escape_string($dataDetail['nama'][$data[4]])."'
          //                     ,'".$dataDetail['satuan'][$data[4]]."',now(),'2')");

      //}else{// keseluruhan

      $sync= $data[4];
      if ($sync >= 0){
        $awal=$sync;
        $akhir=$sync;
      }else{
        $awal=0;
        $akhir=count($dataDetail['barcode']) - 1;
      }

      for ($i = $awal ; $i <= $akhir ; $i++  ){
        if ($dataDetail['lastBarcode'][$i] != $dataDetail['barcode'][$i]){
          $find['barcode'] = $dataDetail['barcode'][$i];
           $find['kode_pt'] = $data[1];
          $cek = $this->get_master_barang($find);

          if ($cek){
              $status="duplicate";
              return false;
            }
        }
        $kode_account = str_replace('-','',$dataDetail['account'][$i]);
        $harga_pokok = $this->tool_model->getAmount($dataDetail['harga_pokok'][$i]);
        $stok_akhir = $this->tool_model->getAmount($dataDetail['stok_akhir'][$i]);
        $this->db->query("delete from inventory.master_barang where trim(kode_pt)='".trim($data[1])."'
                        and trim(dept)='".trim($data[2])."' and trim(kode_jenis)='".trim($data[3])."'
                        and trim(kode_barcode)='".trim($dataDetail['lastBarcode'][$i])."'" );
        $this->db->query("insert into inventory.master_barang
                        (kode_pt,dept,kode_jenis,kode_barcode,kode_barang,nama_barang,satuan,insert_date,flag,kode_perkiraan,harga_pokok,stok_akhir,is_master_asset)
                        values
                        ('".$data[1]."','".$data[2]."','".$data[3]."','".$dataDetail['barcode'][$i]."'
                          ,'".$dataDetail['kode'][$i]."','".pg_escape_string( $dataDetail['nama'][$i])."'
                          ,'".$dataDetail['satuan'][$i]."',now(),'2','".$kode_account."',".$harga_pokok.",".$stok_akhir.",'".$dataDetail['asset'][$i]."')");
     // }
      }
      //detail

      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
         $this->master->log('Tambah Master Barang Inventory');
        return true;
      }
   }

   public function inventorybarisDelete($data){
    $where="";

    // if (isset($data['kode_pt']) != ""){
    //   if (strlen($where) == 0){
    //     $where .=' where ';
    //   }else{
    //     $where .=' and ';
    //   }
    //   $where .="kode_pt='".$data['kode_pt']."'";
    // }
    if (isset($data['dept']) != ""){
      // if (strlen($where) == 0){
      //   $where .=' where ';
      // }else{
      //   $where .=' and ';
      // }
      $where .="dept='".$data['dept']."'";
    }

    if (isset($data['jenis']) != ""){
      // if (strlen($where) == 0){
      //   $where .=' where ';
      // }else{
      //   $where .=' and ';
      // }
      $where .="kode_jenis='".$data['jenis']."'";
    }
    // if (isset($data['barcode']) != ""){
    //   if (strlen($where) == 0){
    //     $where .=' where ';
    //   }else{
    //     $where .=' and ';
    //   }
    //   $where .="kode_barcode='".$data['barcode']."'";
    // }
    $query = $this->db->query("delete  from inventory.master_barang where kode_pt='".$data['kode_pt']."' and kode_barcode='".$data['barcode']."' ".$where);

    if ($query){
      return true;
       $this->master->log('delete baris inventory');
    }else{
      return false;
    }

  }

  public function assetbarisDelete($data){
    $where="";

    // if (isset($data['kode_pt']) != ""){
    //   if (strlen($where) == 0){
    //     $where .=' where ';
    //   }else{
    //     $where .=' and ';
    //   }
    //   $where .="kode_pt='".$data['kode_pt']."'";
    // }
    if (isset($data['dept']) != ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="dept='".$data['dept']."'";
    }

    if (isset($data['jenis']) != ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="kode_jenis='".$data['jenis']."'";
    }
    // if (isset($data['barcode']) != ""){
    //   if (strlen($where) == 0){
    //     $where .=' where ';
    //   }else{
    //     $where .=' and ';
    //   }
    //   $where .="kode_barcode='".$data['barcode']."'";
    // }
    $query = $this->db->query("delete  from inventory.master_barang_asset where kode_pt='".$data['kode_pt']."' and kode_barcode='".$data['barcode']."' ".$where);

    if ($query){
      return true;
       $this->master->log('delete baris inventory');
    }else{
      return false;
    }

  }

  public function insert_barcode_temp($dataDetail){
    $this->db->trans_start();
    $this->db->query("truncate table inventory.print_barcode");
    for ($i = 0 ; $i < count($dataDetail['barcode']) ; $i++  ){
        $this->db->query("insert into inventory.print_barcode
                          values ('".$dataDetail['barcode'][$i]."','".$dataDetail['kode_jenis'][$i]."'
                          ,'".$dataDetail['kode_barang'][$i]."','".$dataDetail['nama_barang'][$i]."')");
    }
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('Tambah print barcode');
      return true;
    }
  }

  public function cetak_barcode(){
    $query = $this->db->query("select kode_barcode,nama_barang from inventory.print_barcode");
    return $query->result();
  }

  public function create_barcode($kode,$nama){

    $fontname = './font/arialbd.ttf';
    $my_img = imagecreate( 232, 115 );
    $background = imagecolorallocate( $my_img, 255, 255, 255 );
    $text_colour = imagecolorallocate( $my_img, 0, 0, 0 );
    $line_colour = imagecolorallocate( $my_img, 128, 255, 0 );
    imagerectangle($my_img, 0, 0, 230, 114, $text_colour);

    $nama= trim($nama);
    $kode = $kode;
    if (strlen($nama) > 20){
       $word = wordwrap($nama,20,"\n");
    }else{
      $word=$nama;
    }
    $x = $this->center_text($word, '13');
    // Add the text
    imagettftext($my_img, 13, 0, $x, 20, $text_colour, $fontname, $word);

    $path = site_url('tool/barcode/')."/".trim($kode);

    $data = file_get_contents($path);
    // echo $data;
    // die();
    $base64 = base64_encode($data);
    $decode = base64_decode($base64);
    $fotoxx=imagecreatefromstring($decode);
    $ww = imagesx($fotoxx);
    $hh= imagesy($fotoxx);
    imagecopyresized ($my_img, $fotoxx, 2, 50, 0, 0, 228, 50, $ww, $hh);
    // Add the barcode
    $xx = $this->center_text($kode, '4');
    imagettftext($my_img, 8, 0, $xx, 113, $text_colour, $fontname, $kode);
    $file="./barcode/bar.png";
    imagejpeg( $my_img ,$file);

  }

  public function center_text($string, $font_size){

            $fontname = './font/arialbd.ttf';

            $image_width = 232;
            $dimensions = imagettfbbox($font_size, 0, $fontname, $string);

            return ceil(($image_width - $dimensions[4]) / 2);
  }

  public function get_list_supplier($data){
    $where="";

    if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
      $where .=" and kode_pt='".$data['kode_pt']."'";
    }
    $query = $this->db->query("select * from sales.master_suplier where status='2' ".$where);
    return $query->result();
  }

   public function assetPost($data,$dataDetail,&$status){

      $this->db->trans_start();

      // if ($data[4] >= 0){ // per baris
      //     if ($dataDetail['lastBarcode'][$data[4]] != $dataDetail['barcode'][$data[4]]){

      //       $find['barcode'] = $dataDetail['barcode'][$data[4]];
      //       $cek = $this->get_master_asset($find);

      //       if ($cek){
      //         $status="duplicate";
      //         return false;
      //       }
      //     }

      //     $this->db->query("delete from inventory.master_barang_asset where kode_pt='".$data[1]."'
      //                       and dept='".$data[2]."' and kode_jenis='".$data[3]."'
      //                       and kode_barcode='".$dataDetail['lastBarcode'][$data[4]]."'");
      //     $this->db->query("insert into inventory.master_barang_asset
      //                       (kode_barcode,kode_pt,dept,kode_jenis,kode_barang,nama_barang,satuan,no_referensi,tgl_pembelian,
      //                       kode_suplier,harga_asset,npk_pic,status_asset,merek,no_rangka,no_mesin,warna,no_polisi,
      //                       tgl_stnk,insert_date,flag,lokasi)
      //                       values
      //                       ('".$dataDetail['barcode'][$data[4]]."','".$data[1]."','".$data[2]."','".$data[3]."'
      //                         ,'".$dataDetail['kode'][$data[4]]."','".pg_escape_string($dataDetail['spesifikasi'][$data[4]])."'
      //                         ,'".$dataDetail['pcs'][$data[4]]."' ,'".$dataDetail['referensi'][$data[4]]."'
      //                         ,".$this->tool_model->convertNull($dataDetail['tgl_beli'][$data[4]])." ,'".$dataDetail['supplier'][$data[4]]."'
      //                         ,'".$dataDetail['nilai_asset'][$data[4]]."' ,'".$dataDetail['pic_asset'][$data[4]]."'
      //                         ,'".$dataDetail['status'][$data[4]]."' ,'".$dataDetail['merek'][$data[4]]."'
      //                         ,'".$dataDetail['rangka'][$data[4]]."' ,'".$dataDetail['mesin'][$data[4]]."'
      //                         ,'".$dataDetail['warna'][$data[4]]."' ,'".$dataDetail['polisi'][$data[4]]."'
      //                         ,".$this->tool_model->convertNull($dataDetail['tgl_tempo'][$data[4]])." ,now(),'2'
      //                         ,'".$dataDetail['lokasi'][$data[4]]."')");

      // }else{// keseluruhan


      $sync= $data[4];
      if ($sync >= 0){
        $awal=$sync;
        $akhir=$sync;
      }else{
        $awal=0;
        $akhir=count($dataDetail['barcode']) - 1;
      }

      for ($i = $awal ; $i <= $akhir ; $i++  ){
            if ($dataDetail['lastBarcode'][$i] != $dataDetail['barcode'][$i]){
            $find['barcode'] = $dataDetail['barcode'][$i];
            $find['kode_pt'] = $data[1];
            $cek = $this->get_master_asset($find);

            if ($cek){
                $status="duplicate";
                return false;
              }
            }
            $kode_account = str_replace('-','',$dataDetail['account'][$i]);
            $this->db->query("delete from inventory.master_barang_asset where kode_pt='".$data[1]."'
                            and dept='".$data[2]."' and kode_jenis='".$data[3]."'
                            and kode_barcode='".$dataDetail['lastBarcode'][$i]."'" );
            $this->db->query("insert into inventory.master_barang_asset
                            (kode_barcode,kode_pt,dept,kode_jenis,kode_barang,nama_barang,satuan,no_referensi,tgl_pembelian,
                            kode_suplier,harga_asset,npk_pic,status_asset,merek,no_rangka,no_mesin,warna,no_polisi,
                            tgl_stnk,insert_date,flag,lokasi,kode_perkiraan)
                            values
                            ('".$dataDetail['barcode'][$i]."','".$data[1]."','".$data[2]."','".$data[3]."'
                              ,'".$dataDetail['kode'][$i]."','".pg_escape_string($dataDetail['spesifikasi'][$i])."'
                              ,'".$dataDetail['pcs'][$i]."' ,'".$dataDetail['referensi'][$i]."'
                              ,".$this->tool_model->convertNull($dataDetail['tgl_beli'][$i])." ,'".$dataDetail['supplier'][$i]."'
                              ,'".$dataDetail['nilai_asset'][$i]."' ,'".$dataDetail['pic_asset'][$i]."'
                              ,'".$dataDetail['status'][$i]."' ,'".$dataDetail['merek'][$i]."'
                              ,'".$dataDetail['rangka'][$i]."' ,'".$dataDetail['mesin'][$i]."'
                              ,'".$dataDetail['warna'][$i]."' ,'".$dataDetail['polisi'][$i]."'
                              ,".$this->tool_model->convertNull($dataDetail['tgl_tempo'][$i])." ,now(),'2'
                              ,'".$dataDetail['lokasi'][$i]."','".$kode_account."')");
          }
      //}
      //detail

      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
        $this->master->log('Tambah Master Barang Asset');
        return true;
      }
   }

   public function listPO($data,$limit ='', $offset ='',$filter = 'or') {

        $where = "";

        $limitOffset = "";

        if(isset($data['search']) && $data['search'] != ''){
            $where .= " and (upper(b.nama_pt) like '%".$data['search'] ."%'";
            $where .= " or upper(a.no_po) like'%".$data['search'] ."%')";
        }

        if (isset($data['nama_pt']) &&  $data['nama_pt'] != ""){
            $where .= " and upper(b.nama_pt) = '".$data['nama_pt'] ."' ";
        }

        if (isset($data['no_po']) && $data['no_po'] != ""){
              $where .= " and upper(a.no_po) = '".$data['no_po'] ."' ";

        }

        if (isset($data['no_pr']) && $data['no_pr'] != ""){
              $where .= " and upper(a.no_pr) = '".$data['no_pr'] ."' ";
        }

        if (isset($data['kode_pt']) && $data['kode_pt'] != ""){
              $where .= " and upper(a.kode_pt) = '".$data['kode_pt'] ."' ";
        }

        if (isset($data['status_po']) && $data['status_po'] != ""){
              $where .= " and upper(a.status_po) = '".$data['status_po'] ."' ";
        }

        if (isset($data['approved']) && $data['approved'] != ""){
           $where .= " and a.is_approved='t'";
        }

        if (isset($data['open']) && $data['open'] != ""){
           $where .= " and a.tgl_posting is null";
        }

        // if ($filter == 'or'){
        //    $where .= " and a.id_posting='".$this->session->userdata['logged_in']['npk']."'" ;
        // }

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


        $query = $this->db->query("select b.nama_pt,a.no_po,a.kode_pt as site,
                a.lokasi,to_char(a.tgl_po,'DD/MM/YYYY') as tgl_po,a.status_ppn ,a.total_harga,
                a.total_ongkos,a.rtotal_harga,a.flag as flagheading,a.delivery_date,a.status_po,
                a.status_ppn,a.mata_uang,a.top,a.alamat_1,a.alamat_2,a.alamat_3,a.up,a.no_pr,a.kode_suplier,
                c.status_bbm,d.nama_suplier,
                f.nama as nama_npk1,
                g.nama as nama_npk2,
                h.nama as nama_npk3,
                i.nama as nama_npk4,a.kode_npk1,a.kode_npk2,a.kode_npk3,a.kode_npk4,a.uang_muka,a.discount
                from inventory.transaksi_po_heading a
                join accounting.tperusahaan b on a.kode_pt=b.kode_pt
                left join inventory.transaksi_pr_heading c on a.no_pr=c.no_pr
                left join sales.master_suplier d on a.kode_pt=d.kode_pt and a.kode_suplier=d.kode_suplier and d.status='2'
                left join payroll.master_biodata f on a.kode_npk1=f.no_npk
                left join payroll.master_biodata g on a.kode_npk2=g.no_npk
                left join payroll.master_biodata h on a.kode_npk3=h.no_npk
                left join payroll.master_biodata i on a.kode_npk4=i.no_npk
                where 1=1  and a.status='1'
                ".$where."  ORDER BY a.insert_date desc ".$limitOffset);

        if ($query->num_rows() > 0) {
          return $query->result() ;
        }
        else{
          return false;
        }
    }

    public function get_pr($data){
    $where="";

    if (isset($data['kode_pt']) &&  $data['kode_pt'] != ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="kode_pt='".$data['kode_pt']."'";
    }

    if (isset($data['isTransaksi']) &&  $data['isTransaksi'] == "true"){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="tgl_posting is NULL  and is_approved is not null";
    }



    $query = $this->db->query("select * from inventory.transaksi_pr_heading ".$where);
    return $query->result();
  }

  public function model_last_po($site_id){
      $this->db->trans_start();

      $query = $this->db->query("SELECT (CASE WHEN (trim(substring(no_po from 4 for 3)) IS NULL OR trim(substring(no_po from 4 for 3)) = ' ')
                                THEN '0' ELSE trim(substring(no_po from 4 for 3)) END) AS no_akhir
                                FROM inventory.transaksi_po_heading
                                WHERE trim(substring(no_po from 10 for 5)) = '".$site_id."'
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_po from 19 for 4)) IS NULL OR trim(substring(no_po from 19 for 4)) = '')
                                  THEN '0' ELSE trim(substring(no_po from 19 for 4))
                                  END) ,'0') as integer) = date_part('year', now())
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_po from 16 for 2)) IS NULL OR trim(substring(no_po from 16 for 2)) = '')
                                  THEN '0' ELSE trim(substring(no_po from 16 for 2))
                                  END) ,'0') as integer) = date_part('month', now())
                                AND trim(substring(no_po from 24 for 2)) = ( SELECT no_lokasi FROM accounting.tperusahaan where kode_pt = '".$site_id."')
                                AND id_posting = '".$this->session->userdata['logged_in']['npk']."' group by no_po order by no_akhir");
      $this->db->trans_complete();

      $json = array();
      foreach ($query->result() as $row) {
          $json[] = array("no_akhir"=>$row->no_akhir);
      }

      $soData = array('data'=>$json);
      print json_encode($soData);
  }

  public function get_pr_heading($data){
    $no_pr = str_replace('_','/',$data['no_pr']);
    $query = $this->db->query("SELECT a.*,
                                b.nama_suplier AS suplier1,
                                b.up as up1,
                                c.nama_suplier as suplier2,
                                c.up as up2,
                                 d.nama_suplier as suplier3,
                                d.up as up3
                                FROM inventory.transaksi_pr_heading  a
                                left JOIN (select kode_pt,kode_suplier,nama_suplier,up,status from sales.master_suplier ) b ON a.kode_pt = b.kode_pt AND a.suplier_1 = b.kode_suplier AND b.status = '2'
                                left JOIN (select kode_pt,kode_suplier,nama_suplier,up,status from sales.master_suplier ) c ON a.kode_pt = c.kode_pt AND a.suplier_2 = c.kode_suplier AND c.status = '2'
                                left JOIN (select kode_pt,kode_suplier,nama_suplier,up,status from sales.master_suplier ) d ON a.kode_pt = d.kode_pt AND a.suplier_3 = d.kode_suplier AND d.status = '2'
                                WHERE a.no_pr = '".$no_pr."'");

    return $query->result();
  }

  public function get_pr_detail($data){
    $no_pr = str_replace('_','/',$data['no_pr']);
    $query = $this->db->query("SELECT *
                              FROM inventory.transaksi_pr_detail  a
                              WHERE no_pr = '".$no_pr."'");

    return $query->result();
  }

  public function get_po_detail($data){
    $no_po = str_replace('_','/',$data['no_po']);
    $query = $this->db->query("SELECT *
                              FROM inventory.transaksi_po_detail  a
                              WHERE no_po = '".$no_po."'");

    return $query->result();
  }


   public function delete_detail_po($data){
    $this->db->trans_start();
    $where="";
    // if(isset($data['no_po']) && $data['no_po'] !=''){
    //   if (strlen($where) == 0){
    //     $where .=' where ';
    //   }else{
    //     $where .=' and ';
    //   }
    //   $where .="no_po='".$data['no_po']."'";
    // }
    if(isset($data['barcode']) && $data['barcode'] !=''){
      // if (strlen($where) == 0){
      //   $where .=' where ';
      // }else{
      //   $where .=' and ';
      // }
      $where .=" and kode_barcode='".$data['barcode']."'";
    }
    if(isset($data['kode_pt']) && $data['kode_pt'] !=''){
      // if (strlen($where) == 0){
      //   $where .=' where ';
      // }else{
      //   $where .=' and ';
      // }
      $where .=" and kode_pt='".$data['kode_pt']."'";
    }

    $this->db->query("delete from inventory.transaksi_po_detail where no_po='".$data['no_po']."' and kode_barcode='".$data['barcode']."' ");

    //update total heading
    $qry = $this->db->query("select kode_jenis,total_harga
                            from inventory.transaksi_po_detail where no_po = '".$data['no_po']."' ");
    $jumlah_harga=0;
    $jumlah_ongkir=0;
    if ($qry->num_rows() > 0){
        foreach ($qry->result() as $row) {
        if ($row->kode_jenis =='99'){
          $jumlah_ongkir += $row->total_harga;
        }else{
          $jumlah_harga += $row->total_harga;
        }
      }
    }
    $total_harga = $jumlah_harga +$jumlah_ongkir;


    $this->db->query("update inventory.transaksi_po_heading set total_harga=".$jumlah_harga.", total_ongkos=".$jumlah_ongkir.",
                      rtotal_harga=".$total_harga." where no_po='".$data['no_po']."'");


    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {

      return false;
    }else{
      return true;
       $this->master->log('delete detail PO');

    }
  }

  public function post_po($data,$dataDetail){

    $this->db->trans_start();
    $sync= $data['sync'];
    if ($sync >= 0){
      $flag='1';
      $awal=$sync;
      $akhir=$sync;
    }else{
      $flag='2';
      $awal=0;
      $akhir=count($dataDetail['kode']) - 1;
    }

    $this->db->query("delete from inventory.transaksi_po_heading where
                      kode_pt='".$data['site']."' and no_po='".$data['no_po']."'");
    $this->db->query("insert into inventory.transaksi_po_heading
                      VALUES
                      ('".$data['site']."',
                        '".$data['no_pr']."',
                        '".$data['no_po']."',
                        '".$data['tgl_po']."',
                        '".$data['status_po']."',
                        '".$data['suplier']."',
                        ".$data['total'].",
                        ".$data['biaya_kirim'].",
                        0,
                        '".$data['lokasi']."',
                        '".$data['alamat1']."',
                        '".$data['alamat2']."',
                        '".$data['alamat3']."',
                        '".$data['uang']."',
                        '".$data['up']."',
                        '".$data['tgl_kirim']."',
                        '".$data['term']."',
                        '".$data['status_ppn']."',
                        '2',
                        null,
                        '".$this->session->userdata['logged_in']['npk']."',
                        '',
                        now(),'".$data['no_npk1']."','".$data['no_npk2']."','".$data['no_npk3']."','".$data['no_npk4']."',null,".$data['uang_muka'].",".$data['total_discount'].")");

    for ($i = $awal ; $i <= $akhir ; $i++  ){
      if ($dataDetail['kode'][$i] !== ''){
        $qty = $this->tool_model->getAmount($dataDetail['qty'][$i]);
        $harga = $this->tool_model->getAmount($dataDetail['harga'][$i]);
        $total = $this->tool_model->getAmount($dataDetail['total'][$i]);
        $discount = $this->tool_model->getAmount($dataDetail['discount'][$i]);

        $this->db->query("delete from inventory.transaksi_po_detail
                    where kode_pt='".$data['site']."' and
                    kode_barcode='".$dataDetail['lastBarcode'][$i]."'
                    and no_po = '".$data['no_po']."'");
        $this->db->query("insert into inventory.transaksi_po_detail
                        values
                        ('".$data['site']."',
                          '".$data['no_po']."',
                          '".$dataDetail['barcode'][$i]."',
                          '".$dataDetail['jenis'][$i]."',
                          '".$dataDetail['kode'][$i]."',
                          '".$this->tool_model->save($dataDetail['nama'][$i])."',
                          '".$dataDetail['satuan'][$i]."',
                          ".$qty."
                          ,".$harga."
                          ,".$total.",'2',now(),".$discount.")");

      }
    }

    //insert authorisasi
      $data['site'] = $data['site'];
      $data['modul'] = 'Purchase Order (PO)';
      $data['no_transaksi']  =$data['no_po'];
      $data['url_doc'] = 'inventory/cetak_po/'.str_replace('/','_',$data['no_po']);
      $data['table'] = 'inventory.transaksi_po_heading';
      $data['field'] = 'no_po';

      $tingkat=1;
      $this->db->query("delete from approval where no_transaksi='".$data['no_po']."'");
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

    $this->db->query("update inventory.transaksi_pr_heading
                      set tgl_posting= '".$data['tgl_po']."'
                      where no_pr='".$data['no_pr']."' " ) ;

    $this->db->query("update approval
                      set tgl_posting= now()
                      where no_transaksi='".$data['no_pr']."' " ) ;

    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('Tambah PO');
      return true;
    }

  }

  public function update_po_flag($no_po){
    $this->db->trans_start();
    $this->db->query("update inventory.transaksi_po_heading set flag='1' where no_po='".$no_po."'");
    $this->db->query("update inventory.transaksi_po_detail set flag='1' where no_po='".$no_po."'");
    //delete approval
    $this->tool_model->delete_approval($no_po);
    //end delete approval
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('batal Simpan SPB');
      return true;
    }
  }

  public function poDelete($data){
      $no_po = $data['no_po'];
      $this->db->trans_start();
      $this->db->query("delete from inventory.transaksi_po_heading where no_po='".$no_po."'");
      $this->db->query("delete from inventory.transaksi_po_detail where no_po='".$no_po."'");
      $this->db->query("update inventory.transaksi_pr_heading
                      set tgl_posting = null
                      where no_pr='".$data['no_pr']."' " ) ;
       $this->db->query("update approval set tgl_posting = null where no_transaksi='".$data['no_pr']."' ");
      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
         $this->master->log('delete PO heading');
        return true;
      }
    }

     public function listTtg($data,$limit ='', $offset ='',$filter = 'and') {

        $where = "";
        $limitOffset = "";

        if(isset($data['search']) && $data['search'] != ''){
            $where .= " and (upper(b.nama_pt) like '%".$data['search'] ."%'";
            $where .= " or upper(a.no_ttg) like'%".$data['search'] ."%')";
        }

        if (isset($data['nama_pt']) &&  $data['nama_pt'] != ""){
             $where .= " and upper(b.nama_pt) = '".$data['nama_pt'] ."' ";
        }
        if (isset($data['no_ttg']) && $data['no_ttg'] != ""){
            $where .= " and upper(a.no_ttg) = '".$data['no_ttg'] ."' ";

        }

        if (isset($data['no_po']) && $data['no_po'] != ""){
              $where .= " and upper(a.no_po) = '".$data['no_po'] ."' ";
        }

        if (isset($data['kode_pt']) && $data['kode_pt'] != ""){
            $where .= "  and upper(a.kode_pt) = '".$data['kode_pt'] ."' ";
        }

        if (isset($data['open']) && $data['open'] != ""){
           $where .= " and date(a.tgl_posting) IS NULL ";
        }

        //belum jalan posting nya
        // if (isset($data['for_pp']) && $data['for_pp'] != ""){
        //    $where .= " and date(a.tgl_posting_hutang) IS not NULL or (tgl_ttg between '01/01/2017' and '28/04/2017')";
        // }

         if (isset($data['for_pp']) && $data['for_pp'] != ""){
            $where .= " and a.is_approved='t' or (tgl_ttg between '01/01/2017' and '28/04/2017')";
         }



        if ($filter == 'or'){
          if($this->session->userdata('is_admin') =='t'){
            $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
            $where .= " and a.kode_pt in (".$arrayTxt.")";
          }else{
            $where .=" and a.id_posting = '".$this->session->userdata['logged_in']['npk']."'";
          }

           $where .= " and a.tgl_posting is null ";
        }
        if (($limit !='') || ($offset != '')){
          $limitOffset .="limit ".$limit." offset ".$offset;
        }


        $query = $this->db->query("select b.nama_pt,a.no_ttg,a.kode_pt as site,
                to_char(a.tgl_ttg,'DD/MM/YYYY') as tgl_ttg,a.npk_gudang ,a.npk_ktu,
                a.keterangan,a.jenis_ttg,a.flag as flagheading,a.total_harga,a.dept,a.no_po,
                d.nama_suplier,a.total_harga,e.nama_dept,a.lokasi as lokasi,f.nama as nama_npk1,g.nama as nama_npk2,a.npk_ktu as no_npk1,a.npk_gudang as no_npk2,a.uang_muka,a.status_ppn
                from inventory.transaksi_ttg_heading a
                join accounting.tperusahaan b on a.kode_pt=b.kode_pt
                left join inventory.transaksi_po_heading c on a.no_po=c.no_po
                left JOIN sales.master_suplier d ON c.kode_pt = d.kode_pt AND c.kode_suplier = d.kode_suplier and d.status='2'
                left join accounting.master_department e on a.dept=e.dept
                left join payroll.master_biodata f on a.npk_ktu=f.no_npk
                left join payroll.master_biodata g on a.npk_gudang=g.no_npk
                where 1=1
                ".$where."  ORDER BY a.insert_date desc ".$limitOffset);

        if ($query->num_rows() > 0) {
          return $query->result() ;
        }
        else{
          return false;
        }
    }

    public function model_last_ttg($site_id){
      $this->db->trans_start();

      $query = $this->db->query("SELECT (CASE WHEN (trim(substring(no_ttg from 4 for 3)) IS NULL OR trim(substring(no_ttg from 4 for 3)) = ' ')
                                THEN '0' ELSE trim(substring(no_ttg from 4 for 3)) END) AS no_akhir
                                FROM inventory.transaksi_ttg_heading
                                WHERE trim(substring(no_ttg from 10 for 5)) = '".$site_id."'
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_ttg from 19 for 4)) IS NULL OR trim(substring(no_ttg from 19 for 4)) = '')
                                  THEN '0' ELSE trim(substring(no_ttg from 19 for 4))
                                  END) ,'0') as integer) = date_part('year', now())
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_ttg from 16 for 2)) IS NULL OR trim(substring(no_ttg from 16 for 2)) = '')
                                  THEN '0' ELSE trim(substring(no_ttg from 16 for 2))
                                  END) ,'0') as integer) = date_part('month', now())
                                AND trim(substring(no_ttg from 24 for 2)) = ( SELECT no_lokasi FROM accounting.tperusahaan where kode_pt = '".$site_id."')
                                AND id_posting = '".trim($this->session->userdata['logged_in']['npk'])."' group by no_ttg order by no_akhir")
                              ;
      $this->db->trans_complete();

      $json = array();
      foreach ($query->result() as $row) {
          $json[] = array("no_akhir"=>$row->no_akhir);
      }

      $soData = array('data'=>$json);
      print json_encode($soData);
  }

  public function post_ttg($data,$dataDetail,&$status){

    $this->db->trans_start();
    $sync= $data['sync'];
    if ($sync >= 0){
      $flag='1';
      $awal=$sync;
      $akhir=$sync;
    }else{
      $flag='2';
      $awal=0;
      $akhir=count($dataDetail['kode']) - 1;
    }
    $sql_str = "";
    $this->db->query("delete from inventory.transaksi_ttg_heading where
                      kode_pt='".$data['site']."' and no_ttg='".$data['no_ttg']."'");

    $this->db->query("insert into inventory.transaksi_ttg_heading
                      VALUES
                      ('".$data['site']."',
                        '".$data['no_po']."',
                        '".$data['no_ttg']."',
                        '".$data['tgl_ttg']."',
                        '".$data['npk_gudang']."',
                        '".$data['npk_ktu']."',
                        '".$data['ket']."',
                        '".$data['lokasi']."' ,
                        ".$data['total'].",
                        '".$data['dept']."',
                        '2',
                        null,
                        '".$this->session->userdata['logged_in']['npk']."',
                        '',
                        now(),null,'".$data['domisili']."',null,'".$data['status_ppn']."','".$data['uang_muka']."','".$data['batch']."')");
    $total_harga=0;
    for ($i = $awal ; $i <= $akhir ; $i++  ){
      if ($dataDetail['kode'][$i] !== ''){

      if ($data['lokasi'] == '1' ){

          $qry = $this->db->query("select jenis_pr from inventory.transaksi_po_heading a
                                   left join inventory.transaksi_pr_heading b on a.kode_pt=b.kode_pt and a.no_pr=b.no_pr where a.no_po='".$data['no_po']."'");
          $x = $qry->result();
          $jenis_pr = $x[0]->jenis_pr;
          if($jenis_pr=='1'){
            $table="inventory.master_barang";
            $y = $this->db->query("select satuan from ".$table." where kode_pt='".$data['site']."' and trim(kode_jenis)='".trim($dataDetail['jenis'][$i])."' and trim(kode_barcode)='".trim($dataDetail['barcode'][$i])."'");
            if($y->num_rows() == 0){
              $status='change';
              return false;
            }
          }else{
            $table="inventory.master_barang_asset";
          }
        }else{
           $jenis_pr='1';
           $table="inventory.master_barang";
            $y = $this->db->query("select satuan from ".$table." where kode_pt='".$data['site']."' and trim(kode_jenis)='".trim($dataDetail['jenis'][$i])."' and trim(kode_barcode)='".trim($dataDetail['barcode'][$i])."'");
            if($y->num_rows() == 0){
              if($data['lokasi'] == '3'){
                $pt_mutasi = substr($data['no_po'],9,5);

                $z = $this->db->query("select * from inventory.master_barang where kode_pt='".$pt_mutasi."' and kode_barcode='".$dataDetail['barcode'][$i]."'");
                foreach ($z->result() as $rowx) {
                  $this->db->query("insert into inventory.master_barang
                        (kode_pt,dept,kode_jenis,kode_barcode,kode_barang,nama_barang,satuan,insert_date,flag,kode_perkiraan,harga_pokok,stok_akhir,is_master_asset)
                        values
                        ('".$data['site']."','".$rowx->dept."','".$rowx->kode_jenis."','".$rowx->kode_barcode."'
                          ,'".$rowx->kode_barang."','".$this->tool_model->save($rowx->nama_barang)."'
                          ,'".$rowx->satuan."',now(),'2','".$rowx->kode_perkiraan."',".$rowx->harga_pokok.",0,'".$rowx->is_master_asset."')");
                }

              }else{
                $status='change';
                return false;
              }

            }
        }


        $qty = $this->tool_model->getAmount($dataDetail['qty'][$i]);
        $lastQty = $this->tool_model->getAmount($dataDetail['lastQty'][$i]);
        $harga = $this->tool_model->getAmount($dataDetail['harga'][$i]);
        $total = $this->tool_model->getAmount($dataDetail['total'][$i]);
        $rekon = $this->tool_model->getAmount($dataDetail['rekon'][$i]);

        $totpnye = $this->tool_model->getAmount($dataDetail['totpnye'][$i]);
        $ttg = $this->tool_model->getAmount($dataDetail['ttg'][$i]);
        $po = $this->tool_model->getAmount($dataDetail['po'][$i]);
        $sisa = $this->tool_model->getAmount($dataDetail['sisa'][$i]);

        $tot_rekon = $this->tool_model->getAmount($dataDetail['tot_rekon'][$i]);

        //set harga dan total harga
        if ($data['lokasi'] == '1' ){
          $qry = $this->db->query("select harga_satuan,coalesce(discount,0) as discount from inventory.transaksi_po_detail where no_po='".$data['no_po']."'  and kode_barcode='".trim($dataDetail['barcode'][$i])."' ");
          $dt  = $qry->result();
          $harga_satuan_po   = $dt[0]->harga_satuan;
          $peren_disc        = $dt[0]->discount;

          $total_harga_by_po = ($qty-$rekon) *   $harga_satuan_po  ;
          $discount = ($peren_disc/100) *  $total_harga_by_po;
          $total_harga_by_po_after_disc = $total_harga_by_po - $discount;


          $harga = $total_harga_by_po_after_disc / $qty;
          $total = $qty * $harga;
        }


        $total_harga += $total;
        $this->db->query("delete from inventory.transaksi_ttg_detail
                    where kode_pt='".$data['site']."' and
                    kode_barcode='".$dataDetail['lastBarcode'][$i]."'
                     and lokasi = '".$dataDetail['lokasi'][$i]."'
                    and tm = '".$dataDetail['tm'][$i]."'
                    and no_ttg = '".$data['no_ttg']."'");
        $this->db->query("insert into inventory.transaksi_ttg_detail
                        values
                        ('".$data['site']."',
                          '".$data['no_ttg']."',
                          '".trim($dataDetail['barcode'][$i])."',
                          '".$dataDetail['jenis'][$i]."',
                          '".$dataDetail['kode'][$i]."',
                          '".$this->tool_model->save($dataDetail['nama'][$i])."',
                          '".$dataDetail['satuan'][$i]."',
                          '".$totpnye."'
                          ,".$harga."
                          ,".$total."
                          ,'".$dataDetail['keterangan'][$i]."','2',now(),".$dataDetail['discount'][$i].",'".$dataDetail['lokasi'][$i]."','".$dataDetail['tm'][$i]."',
                          '-',
                          '".$rekon."',
                          '".$totpnye."',
                          '".$ttg."',
                          '".$po."',
                          '".$sisa."',
                          '".$qty."'
                        )");

      }
    }

    //apabila  po sudah d ttg kan semua rubah status closed
    $result = $this->get_sisa_po($data);
    $sisa=0;
    //cek apakah ada sisa po yang belum di ttg kan
    foreach ($result as $row){
        $sisa += (int)$row->jumlah - (int)$row->jumlah_ttg;
        }
        if ($sisa == '0'){
             $this->db->query("update inventory.transaksi_po_heading set status_po ='2'
                          where no_po='".$data['no_po']."'");
        }else{
            $this->db->query("update inventory.transaksi_po_heading set status_po ='1'
                          where no_po='".$data['no_po']."'");
        }
      if($jenis_pr=='1'){
       // external atau internal
        if ($data['lokasi'] == '1'){
            // memasukkan relaisasi harga ke po
            $this->db->query("update inventory.transaksi_po_heading set rtotal_harga = rtotal_harga + ".$total_harga."
                              where no_po='".$data['no_po']."'");
            //cari tanggal last opname
            $xx = $this->db->query("select to_char(tgl_opname,'DD/MM/YYYY') as tgl_opname from inventory.master_barang_stock_opname where kode_pt='".$data['site']."' and flag='2' order by tgl_opname  desc limit 1");
            if($xx->num_rows > 0){
              $opname = $xx->result();
              $lastOpname = $opname[0]->tgl_opname;
            }else{
              $lastOpname = '';
            }
            //update stok dan harga barang
            for ($i = $awal ; $i <= $akhir ; $i++  ){
                $total = $this->tool_model->getAmount($dataDetail['total'][$i]);
                $qty = $this->tool_model->getAmount($dataDetail['qty'][$i]);
                $harga = $this->tool_model->getAmount($dataDetail['harga'][$i]);

                //hitung opname untuk stok dan harga pokok
                $hso = $this->hitung_stock_opname($dataDetail['barcode'][$i],$data['site'],$lastOpname,$data['tgl_ttg']);

                //$sql = $this->db->query("select stok_akhir,harga_pokok from inventory.master_barang_stock_opname
                                          //where kode_barcode='".$dataDetail['barcode'][$i]."'
                                         // and kode_pt='".$data['site']."' order by tgl_opname desc limit 1");
              // if ($hso){

                  $stok_so   = $hso['jumlah_so'];
                  $harga_so  = $hso['harga_so'];
                  $stok_ttg  = $hso['jumlah_ttg'];
                  $harga_ttg = $hso['harga_ttg'];
                  $stok_skb  = $hso['jumlah_skb'];
                  $harga_skb = $hso['harga_skb'];

                    $hargapokok_so = floatval($stok_so) * floatval($harga_so);
                    $hargapokok_ttg = floatval($harga_ttg);


                    $sumStock = floatval($stok_so) + floatval($stok_ttg);

                    if($sumStock <= '0'){
                      $str_harga_pokok="";
                    }else{
                      $harga_pokok = (floatval($hargapokok_so)+floatval($hargapokok_ttg)) / floatval($sumStock);
                      $harga_pokok = round($harga_pokok);
                      $str_harga_pokok=" , harga_pokok =".$harga_pokok;
                    }

                    //var_dump($curHargaPokok);

               // }else{
                   //  $harga_pokok = int($total) / (int)$qty;
                //}
                $final_qty = (floatval($stok_so)+floatval($stok_ttg))-floatval($stok_skb);
                //konversi satuan
                $sat = $this->db->query("select satuan from inventory.master_barang where kode_barcode='".trim($dataDetail['barcode'][$i])."' and kode_pt='".$data['site']."' and trim(kode_jenis)='".trim($dataDetail['jenis'][$i])."' limit 1");
                $satuan_master_ttg = $sat->row('satuan');
                $konv = $this->konversi_satuan($satuan_master_ttg,$dataDetail['satuan'][$i],$qty,$harga);
                $quantity  = round($konv['jumlah'],'2');

                // end konversi satuan
                $sql_str = "update inventory.master_barang set stok_akhir = stok_akhir + ".$quantity."
                                  ".$str_harga_pokok." where kode_barcode='".trim($dataDetail['barcode'][$i])."' and trim(kode_jenis)='".trim($dataDetail['jenis'][$i])."'
                                  and kode_pt='".$data['site']."'";
                $this->db->query($sql_str);
                $sql_str .="<br>";


            }
        }else{
             //update master barang retur
             for ($i = $awal ; $i <= $akhir ; $i++  ){
                $qty = $this->tool_model->getAmount($dataDetail['qty'][$i]);
                $harga = $this->tool_model->getAmount($dataDetail['harga'][$i]);
                //konversi satuan
                $sat = $this->db->query("select satuan from inventory.master_barang where kode_barcode='".trim($dataDetail['barcode'][$i])."' and kode_pt='".$data['site']."'");
                $satuan_master_ttg = $sat->row('satuan');
                $konv = $this->konversi_satuan($satuan_master_ttg,$dataDetail['satuan'][$i],$qty,$harga);
                $quantity  = $konv['jumlah'];
                // end konversi satuan
                $sql_str = "update inventory.master_barang set stok_akhir = stok_akhir + ".$quantity."
                                  where kode_barcode='".trim($dataDetail['barcode'][$i])."'
                                  and kode_pt='".$data['site']."'";
                $this->db->query($sql_str);
                $sql_str .="<br>";
            }
        }
      }

      //update total harga heading
      $this->db->query("update inventory.transaksi_ttg_heading set total_harga = ".$total_harga."
                                  where no_ttg='".$data['no_ttg']."'");

      //update total harga heading
      $this->db->query("update inventory.transaksi_ttg_heading set total_harga = ".$total_harga."
                                  where no_ttg='".$data['no_ttg']."'");

    //insert authorisasi
        $data['site'] = $data['site'];
        $data['modul'] = 'Tanda Terima Gudang';
        $data['no_transaksi']  =$data['no_ttg'];
        $data['url_doc'] = 'inventory/cetak_ttg/'.str_replace('/','_',$data['no_ttg']).'/'.$data['site'].'/'.$data['supplier_id'];
        $data['table'] = 'inventory.transaksi_ttg_heading';
        $data['field'] = 'no_ttg';

        $tingkat=1;
         $this->db->query("delete from approval where no_transaksi='".$data['no_ttg']."'");
        if(trim($data['npk_ktu']) !=''){
          $data['no_npk']=$data['npk_ktu'];
          $data['tingkat']=$tingkat++;
          $this->tool_model->add_approval($data);
        }
        if(trim($data['npk_gudang']) !=''){

          $data['no_npk']=$data['npk_gudang'];
          $data['tingkat']=$tingkat++;
           $data['send'] = 'true';
          $this->tool_model->add_approval($data);
        }
      //update tgl posting po dan approval
       $this->db->query("update inventory.transaksi_po_heading set tgl_posting=now()
                      where no_po='".$data['no_po']."'");
       $this->db->query("update approval set tgl_posting =now() where no_transaksi='".$data['no_po']."' ");

    //update batch
    $this->db->query("update batch set  is_on_proses ='t' , ttg_on_going = '".$data['no_ttg']."' where kode='".$data['batch']."' and kode_pt='".$data['site']."'");


    $this->db->trans_complete();
    // insert jurnal TTG
    //$this->posting_ttg($data);
    // EOF insert jurnal TTG
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('Tambah TTG <br>'.$sql_str);
      return true;
    }

  }

  public function get_po_heading($data){
    $no_po = str_replace('_','/',$data['no_po']);
    $query = $this->db->query("SELECT a.*, coalesce(a.discount,0) as discount,
                              b.nama_suplier,
                              b.up
                              FROM inventory.transaksi_po_heading  a
                              left JOIN sales.master_suplier b ON a.kode_pt = b.kode_pt AND a.kode_suplier = b.kode_suplier  and b.status='2'
                              WHERE no_po = '".$no_po."' and b.status='2'");

    return $query->result();
  }

  public function get_ttg_detail($data){
    $no_ttg = str_replace('_','/',$data['no_ttg']);
    $where="";

    if (isset($no_ttg) && $no_ttg != '') {
      $where .= " AND a.no_ttg = '".$no_ttg."'";
    }

    if (isset($data['sampaiTanggal']) && $data['sampaiTanggal'] != '') {
        $where .= " AND b.tgl_ttg <= '".$data['sampaiTanggal']."'";
    }

    if (isset($data['id_posting']) && $data['id_posting'] != '') {
      $where .= " AND b.id_posting = '".$data['id_posting']."'";
    }
    $query = $this->db->query("SELECT *,a.lokasi as kode_blok
                              FROM inventory.transaksi_ttg_detail  a
                              left join inventory.transaksi_ttg_heading b  on a.kode_pt=b.kode_pt and a.no_ttg=b.no_ttg
                              WHERE 1=1 ".$where);

    return $query->result();
  }

  public function update_ttg_flag($no_ttg,&$status){
    $this->db->trans_start();

    $qry = $this->db->query("select jenis_ttg,to_char(tgl_ttg,'dd/mm/yyyy') as tgl_ttg,no_po,kode_pt from inventory.transaksi_ttg_heading where no_ttg='".$no_ttg."'");
    $data = $qry->result();
    $jenis = $data[0]->jenis_ttg;
    $tgl = $data[0]->tgl_ttg;
    $no_po = $data[0]->no_po;
    $kode_pt = $data[0]->kode_pt;

    $data['kode_pt'] = $kode_pt;
    $maxOpname = $this->max_tgl_opname($data);
    $tanggalOpname = $maxOpname[0]->max_opname;
    $tgl_opname = strtotime($tanggalOpname);
    $mydate = explode("/", $tgl);

    $my_date = strtotime($mydate[1]."/".$mydate[0]."/".$mydate[2]);


    $a = $my_date > $tgl_opname;

    if($a){

      $sql_str ="";
      $sql = $this->db->query("select jenis_pr from inventory.transaksi_po_heading a
                                     left join inventory.transaksi_pr_heading b on a.kode_pt=b.kode_pt and a.no_pr=b.no_pr where a.no_po='".$no_po."'");
      $jenis_pr='';
      if($sql->num_rows() >0){
        $x = $sql->result();
        $jenis_pr = $x[0]->jenis_pr;
      }


      if ( ($jenis== '2' || $jenis== '3') || ($jenis_pr== '1')){
        $query = $this->db->query("select a.kode_pt,a.kode_barcode,a.jumlah ,a.harga_satuan as harga,a.total_harga,b.no_po,a.satuan,c.satuan as satuan_master from inventory.transaksi_ttg_detail a
                                   left join inventory.transaksi_ttg_heading b on a.no_ttg=b.no_ttg
                                   left join inventory.master_barang c on a.kode_barcode=c.kode_barcode and a.kode_pt=c.kode_pt
                                   where a.no_ttg='".$no_ttg."'");
        foreach ($query->result() as $row){
          $xx = $this->db->query("select tgl_opname from inventory.master_barang_stock_opname where kode_pt='".$kode_pt."' and flag='2' order by tgl_opname desc limit 1");
          if($xx->num_rows > 0){
            $opname = $xx->result();
            $lastOpname = $opname[0]->tgl_opname;
          }else{
            $lastOpname = '';
          }

          $kode_pt = $row->kode_pt;
          $barcode = $row->kode_barcode;
          $jumlah  = $row->jumlah;
          $total   = $row->total_harga;
          $no_po   = $row->no_po;
          $satuan  = $row->satuan;
          $satuan_master  = $row->satuan_master;
          $harga  = $row->harga;
          //hitung opname untuk stok dan harga pokok
          $hso = $this->hitung_stock_opname($barcode,$kode_pt,$lastOpname,$tgl);

          $stok_so   = $hso['jumlah_so'];
          $harga_so  = $hso['harga_so'];
          $stok_ttg  = $hso['jumlah_ttg'];
          $harga_ttg = $hso['harga_ttg'];
          $stok_skb  = $hso['jumlah_skb'];
          $harga_skb = $hso['harga_skb'];

          $hargapokok_so = (int)$stok_so * (int)$harga_so;
          $hargapokok_ttg = (int)$harga_ttg;
          $curHargaPokok = (int)$total;
          //var_dump($hargapokok_so);
         // die();
          $sumStock = floatval($stok_so) + floatval($stok_ttg) - floatval($jumlah);
          if ($sumStock > 0){
            $harga_pokok = ((int)$hargapokok_so+(int)$hargapokok_ttg-(int)$curHargaPokok) / (int)$sumStock;
            $harga_pokok = round($harga_pokok);
            $str_harga_pokok=" , harga_pokok =".$harga_pokok;
          }else{
            $harga_pokok=0;
            $str_harga_pokok="";
          }



           $konv = $this->konversi_satuan($satuan_master,$satuan,$jumlah,$harga);
           $quantity  = round($konv['jumlah'],'2');
           $sql_str = "update inventory.master_barang set stok_akhir = stok_akhir - ".$quantity." ".$str_harga_pokok." where kode_pt='".$kode_pt."' and kode_barcode='".$barcode."'";

           $this->db->query($sql_str);
           $sql_str .="<br>";


        }
      //   $query = $this->db->query("select kode_pt,kode_barcode,jumlah from inventory.transaksi_ttg_detail where no_ttg='".$no_ttg."'");
      //   foreach ($query->result() as $row){
      //      $kode_pt = $row->kode_pt;
      //      $barcode = $row->kode_barcode;
      //      $jumlah = $row->jumlah;
      //      $this->db->query("update inventory.master_barang set stok_akhir = stok_akhir - ".$jumlah
      //                       ."where kode_pt='".$kode_pt."' and kode_barcode='".$barcode."'");
        // }
      }

      $this->db->query("update inventory.transaksi_ttg_heading set flag='1' where no_ttg='".$no_ttg."'");
      $this->db->query("update inventory.transaksi_ttg_detail set flag='1' where no_ttg='".$no_ttg."'");
      //delete approval
      $this->tool_model->delete_approval($no_ttg);
      //end delete approval
      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
         $this->master->log('batal Simpan TTG <br>'.$sql_str);
        return true;
      }
    }else{
      $status = false;
    }
  }

  public function delete_detail_ttg($data){
    $this->db->trans_start();
    $where="";
    // if(isset($data['no_ttg']) && $data['no_ttg'] !=''){
    //   if (strlen($where) == 0){
    //     $where .=' where ';
    //   }else{
    //     $where .=' and ';
    //   }
    //   $where .="no_ttg='".$data['no_ttg']."'";
    // }
    if(isset($data['barcode']) && $data['barcode'] !=''){
      // if (strlen($where) == 0){
      //   $where .=' where ';
      // }else{
      //   $where .=' and ';
      // }
      $where .=" ";
    }
    if(isset($data['kode_pt']) && $data['kode_pt'] !=''){
      // if (strlen($where) == 0){
      //   $where .=' where ';
      // }else{
      //   $where .=' and ';
      // }
      $where .=" ";
    }

    $this->db->query("delete from inventory.transaksi_ttg_detail where no_ttg='".$data['no_ttg']."'  and kode_barcode='".$data['barcode']."'");
    $this->db->query("update inventory.transaksi_po_heading set status_po='1' where no_po='".$data['no_po']."'");

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {

      return false;
    }else{
      return true;
       $this->master->log('delete detail ttg');

    }
  }

  public function ttgDelete($data){
    $no_ttg = $data['no_ttg'];
    $this->db->trans_start();
    $this->db->query("delete from inventory.transaksi_ttg_heading where no_ttg='".$no_ttg."'");
    $this->db->query("delete from inventory.transaksi_ttg_detail where no_ttg='".$no_ttg."'");
  //cek masih ada ttg dengan no po tsb atau tidak
    $sql = $this->db->query("select no_ttg from inventory.transaksi_ttg_heading where no_po='".$data['no_po']."'");
    if($sql->num_rows() == 0){
         // update flag kontrak dan approval
        $this->db->query("update inventory.transaksi_po_heading set tgl_posting = null where no_po='".$data['no_po']."' ");
        $this->db->query("update approval set tgl_posting = null where no_transaksi='".$data['no_po']."' ");
    }

    //update batch
    $this->db->query("update batch set  is_on_proses ='f' , ttg_on_going = '' where ttg_on_going='".$no_ttg."' ");
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('delete TTG heading');
      return true;
    }
  }

  public function listSKB($data,$limit ='', $offset ='',$filter = 'and') {

      $where = "";
      $limitOffset = "";

      if(isset($data['search']) && $data['search'] != ''){
          $where .= " and (upper(b.nama_pt) like '%".$data['search'] ."%'";
          $where .= " or upper(a.no_fkb) like'%".$data['search'] ."%')";
      }

      if (isset($data['nama_pt']) &&  $data['nama_pt'] != ""){
          $where .= " and upper(b.nama_pt) = '".$data['nama_pt'] ."' ";
      }

      if (isset($data['no_fkb']) && $data['no_fkb'] != ""){
            $where .= " and upper(a.no_fkb) = '".$data['no_fkb'] ."' ";
      }

      if (isset($data['no_spb']) && $data['no_spb'] != ""){
          $where .= " and upper(a.no_fpb) = '".$data['no_spb'] ."' ";
      }

      if (isset($data['approved']) && $data['approved'] != ""){
          $where .= " and a.is_approved = 't' ";
      }

      // mutasi atau bukan
      if (isset($data['type']) && $data['type'] == "3"){
          $where .= " and upper(a.pt_mutasi) = '".$data['kode_pt'] ."' ";
      }else{
        if (isset($data['kode_pt']) && $data['kode_pt'] != ""){
            $where .= " and upper(a.kode_pt) = '".$data['kode_pt'] ."' ";
        }
      }

      if ($filter == 'or'){
        if($this->session->userdata('is_admin') =='t'){
          $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
          $where .= " and a.kode_pt in (".$arrayTxt.")";
        }else{
          $where .=" and a.id_posting = '".$this->session->userdata['logged_in']['npk']."'";
        }

         $where .= " and a.tgl_posting is null" ;
      }

      if (($limit !='') || ($offset != '')){
        $limitOffset .="limit ".$limit." offset ".$offset;
      }


      $query = $this->db->query("select b.nama_pt,a.kode_pt as site,
              to_char(a.tgl_fkb,'DD/MM/YYYY') as tgl_skb,a.flag as flagheading,a.*,a.lokasi as domisili,e.nama as nama_penerima,c.nama as nama_ktu,d.nama as nama_gudang,f.nama_pt as nama_pt_mutasi
              from inventory.transaksi_fkb_heading a
              join accounting.tperusahaan b on a.kode_pt=b.kode_pt
              left join payroll.master_biodata c on a.npk_ktu=c.no_npk
              left join payroll.master_biodata d on a.npk_gudang=d.no_npk
              left join payroll.master_biodata e on a.npk_penerima=e.no_npk
              left join accounting.tperusahaan f on a.pt_mutasi=f.kode_pt
              where 1=1
              ".$where."  ORDER BY a.insert_date desc ".$limitOffset);

      if ($query->num_rows() > 0) {
        return $query->result() ;
      }
      else{
        return false;
      }
  }

  public function get_sisa_po($data){
    $no_po = str_replace('_','/',$data['no_po']);
    $query = $this->db->query(" select a.no_po,a.kode_barcode,a.kode_jenis,a.kode_barang,
                                a.nama_barang,a.satuan,a.jumlah , (coalesce(d.jumlah,0)- coalesce(d.penyesuaian,0)) as jumlah_ttg, d.no_po,
                                a.harga_satuan ,e.status_ppn,coalesce(a.discount,0) as discount,coalesce(e.uang_muka,0) as uang_muka
                                from inventory.transaksi_po_detail a
                                left join
                                  (select b.no_po,sum(c.jumlah) as jumlah,sum(c.penyesuaian) as penyesuaian,c.kode_barcode
                                  from inventory.transaksi_ttg_heading b
                                  left join inventory.transaksi_ttg_detail c on b.no_ttg=c.no_ttg group by c.kode_barcode,b.no_po)
                                d on d.no_po=a.no_po and d.kode_barcode=a.kode_barcode
                                left join inventory.transaksi_po_heading e on a.no_po=e.no_po
                                where a.no_po='".$no_po."'
                                ");
    return $query->result();
  }

    // pragma mark trans suplier
  public function model_jenis_barang($data){
      $query = $this->db->query("SELECT * FROM inventory.master_jenis_barang
                                WHERE kode_pt = ?
                                AND jenis_barang = ?
                                ORDER BY kode_jenis",
                                array($data['site'],$data['jenis']));

      return $query->result();
  }
  public function model_jenis_barang_tahk($data){
      $query = $this->db->query("SELECT * FROM inventory.master_jenis_barang
                                WHERE kode_pt = ?
                                AND jenis_barang = ?
                                and kode_jenis like 'P%'
                                ORDER BY kode_jenis",
                                array($data['kode_pt'],$data['optionjenis']));

      return $query->result();
  }
  public function model_proses_jBarang($param,&$status){
    $this->db->trans_start();

    $arrs=array_count_values($param['kode']);
    foreach ($arrs as $key) {
      if ($key > '1') {
        $status="data-double";
        return false;
      }
    }

    $query1 = $this->db->query("DELETE FROM inventory.master_jenis_barang
                                WHERE kode_pt = ?
                                AND jenis_barang = ?",
                                array($param['kode_pt'],
                                $param['kode_tipe']));

    for($i = 0; $i<count($param['kode']) ; $i++){
      $query2 = $this->db->query("INSERT INTO inventory.master_jenis_barang
                                      VALUES (?,?,?,?,'2')",
                                      array($param['kode'][$i],
                                      $param['kode_pt'],
                                      $param['kode_tipe'],
                                      $param['name'][$i]));

      $container = $param['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '.
      'insert : setup jenis barang | '.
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

  public function model_insert_jBarang($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode']) ; $i++){

      if ($param['kode'][$i] != $param['last_data'][$i]) {
        $todelete = $param['last_data'][$i];
      }else{
        $todelete = $param['kode'][$i];
      }

      $query2 = $this->db->query("DELETE FROM inventory.master_jenis_barang
                                  WHERE kode_pt = ?
                                  AND kode_jenis = ?
                                  AND jenis_barang = ?",
                                  array($param['kode_pt'],
                                  $todelete,
                                  $param['kode_tipe']));

      $query3 = $this->db->query("INSERT INTO inventory.master_jenis_barang
                                  VALUES (?,?,?,?,'2')",
                                  array($param['kode'][$i],
                                  $param['kode_pt'],
                                  $param['kode_tipe'],
                                  $param['name'][$i]));

      $container = $param['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '.
      'insert : setup jenis barang | '.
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

  public function model_update_jBarang($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode']) ; $i++){
      $query1 = $this->db->query("UPDATE inventory.master_jenis_barang
                              SET flag = '1'
                              WHERE kode_pt = ?
                              AND kode_jenis = ?
                              AND jenis_barang = ?",
                              array($param['kode_pt'],
                              $param['kode'][$i],
                              $param['kode_tipe']));

      $container = $param['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '.
      'batal-simpan : setup jenis barang | '.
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

  public function model_delete_jBarang($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode']) ; $i++){
      $query1 = $this->db->query("DELETE FROM inventory.master_jenis_barang
                              WHERE kode_pt = ?
                              AND kode_jenis = ?
                              AND jenis_barang = ?
                              AND flag = '1'",
                              array($param['kode_pt'],
                              $param['kode'][$i],
                              $param['kode_tipe']));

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



  //pragma mark trans pr
  public function record_count_pengiriman_barang($filter) {
    $where = "";
      if ($filter['search'] != ""){
        $where .= " AND (upper(b.kode_pt) like '%".$filter['search'] ."%'";
         $where .= " OR upper(a.no_ppb) like'%".$filter['search'] ."%'";
        $where .= " OR upper(a.no_pr) like'%".$filter['search'] ."%')";

      }

      if ($filter['date'] == "") {
        $filter['date'] = date('Y-m-d');
      }

      $query =  $this->db->query("sSELECT *
              FROM inventory.transaksi_pr_heading a
              INNER JOIN accounting.tperusahaan b on a.kode_pt=b.kode_pt
              WHERE id_posting = '".$this->session->userdata['logged_in']['npk']."'
              AND tgl_posting IS NULL ".$where);
      return $query->num_rows();
  }

  public function fetch_data_pengiriman_barang($limit ='', $offset ='' , $filter) {
    $where = "";
    $limitOffset = "";

    if ($filter['search'] != ""){
      $where .= " AND (upper(b.kode_pt) like '%".$filter['search'] ."%'";
         $where .= " OR upper(a.no_ppb) like'%".$filter['search'] ."%'";
      $where .= " OR upper(a.no_pr) like'%".$filter['search'] ."%')";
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

    if (($limit !='') || ($offset != '')){
          $limitOffset .="limit ".$limit." offset ".$offset;
        }


    $query =  $this->db->query("SELECT
              a.kode_pt,
              a.no_pr,
              date(a.tgl_pr) as tgl_pr,
              b.nama_pt
              FROM inventory.transaksi_pr_heading a
              INNER JOIN accounting.tperusahaan b on a.kode_pt=b.kode_pt
              WHERE a.status='1'and tgl_posting IS NULL ".$where.
              "ORDER BY no_pr ".$limitOffset);

    return $query->result() ;
  }

public function get_list_ppb($data){
    $where="";
    if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="kode_pt='".$data['kode_pt']."'";
    }
    $query = $this->db->query("select no_ppb from inventory.transaksi_ppb_heading ".$where);
    return $query->result();
  }

  public function model_last_pr($param){
      $this->db->trans_start();
      $query = $this->db->query("SELECT (CASE WHEN (trim(substring(no_pr from 4 for 3)) IS NULL OR trim(substring(no_pr from 4 for 3)) = ' ')
                                THEN '0' ELSE trim(substring(no_pr from 4 for 3)) END) AS no_akhir
                                FROM inventory.transaksi_pr_heading
                                WHERE trim(substring(no_pr from 10 for 5)) = '".$param['kode_pt']."'
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_pr from 19 for 4)) IS NULL OR trim(substring(no_pr from 19 for 4)) = '')
                                  THEN '0' ELSE trim(substring(no_pr from 19 for 4))
                                  END) ,'0') as integer) = date_part('year', now())
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_pr from 16 for 2)) IS NULL OR trim(substring(no_pr from 16 for 2)) = '')
                                  THEN '0' ELSE trim(substring(no_pr from 16 for 2))
                                  END) ,'0') as integer) = date_part('month', now())
                                AND trim(substring(no_pr from 24 for 2)) = ( SELECT no_lokasi FROM accounting.tperusahaan where kode_pt = '".$param['kode_pt']."')
                                AND trim(id_posting) = '".trim($this->session->userdata['logged_in']['npk'])."'
                                group by no_pr
                                order by no_pr desc LIMIT 1");
      $this->db->trans_complete();
      return $query->result();
  }

  public function model_barcode_detail($param){
    $this->db->trans_start();
    $where = "";
    $group = "";

    if ($param['kode_bagian'] != '') {
      $where .= " AND dept = '".$param['kode_bagian']."'";
    }

    if ($param['kode_jenis'] != '' && $param['kode_jenis'] != '-') {
      if ($param['kode_jenis2'] != '' && $param['kode_jenis2'] != '-') {
         $where .= " AND (kode_jenis = '".$param['kode_jenis']."' or kode_jenis = '".$param['kode_jenis2']."') ";
      }else{
         $where .= " AND kode_jenis = '".$param['kode_jenis']."'";
      }

    }





      //nanti dibuka klo asset di input diinventory dengan is assset true
    // if ($param['optionJenis'] == 1) {
    //      $where .= " AND is_master_asset = 'f'";
    // }else if($param['optionJenis'] == 2){
    //      $where .= " AND is_master_asset = 't'";
    // }
     // $query = $this->db->query("SELECT kode_barcode,
     //                           kode_jenis,
     //                           kode_barang,
     //                           nama_barang,
     //                           harga_pokok as harga,
     //                           stok_akhir as custom1,
     //                           satuan as custom2
     //                           FROM inventory.master_barang
     //                           WHERE status_pakai='t' and kode_pt = '".$param['kode_pt']."'".$where);

    if ($param['optionJenis'] == 1) {
      $query = $this->db->query("SELECT kode_barcode,
                                kode_jenis,
                                kode_barang,
                                nama_barang,
                                harga_pokok as harga,
                                stok_akhir as custom1,
                                satuan as custom2
                                FROM inventory.master_barang
                                WHERE status_pakai='t' and kode_pt = '".$param['kode_pt']."'".$where);
    }else if($param['optionJenis'] == 2){
      $query = $this->db->query(" SELECT kode_barcode,
                                kode_jenis,
                                kode_barang,
                                nama_barang,
                                harga_asset as harga,
                                date(tgl_pembelian) as custom1,
                                satuan as custom2
                                FROM inventory.master_barang_asset
                                WHERE kode_pt = '".$param['kode_pt']."'".$where);
    }else{
      $query = $this->db->query("SELECT kode_barcode,
                                nama_barang
                                FROM inventory.master_barang
                                WHERE kode_pt = '".$param['kode_pt']."'".$where."
                                ORDER BY nama_barang");
    }

    $this->db->trans_complete();
    return $query->result();
  }

  public function model_jenis_detail($param){
    $this->db->trans_start();
    $where = "";
    if ($param['optionJenis'] != '3') {
      $where = " AND jenis_barang = '".$param['optionJenis']."'";
    }

    $query = $this->db->query("SELECT kode_jenis,
                                jenis_barang,
                                nama_jenis
                                FROM inventory.master_jenis_barang
                                WHERE kode_pt = '".$param['kode_pt']."'".$where." order by kode_jenis");

    $this->db->trans_complete();
    return $query->result();
  }

  public function model_kode_detail($param){
      $this->db->trans_start();
      if ($param['jenis'] == 1) {
        $query = $this->db->query("SELECT kode_barcode,
                                kode_jenis,
                                kode_barang,
                                nama_barang,
                                harga_pokok as harga,
                                stok_akhir as custom1,
                                satuan as custom2
                                FROM inventory.master_barang
                                WHERE kode_pt = '".$param['site_id']."'
                                AND kode_jenis = '".$param['jenis_id']."'");
      }else{
        $query = $this->db->query("SELECT kode_barcode,
                                kode_jenis,
                                kode_barang,
                                nama_barang,
                                harga_asset as harga,
                                date(tgl_pembelian) as custom1,
                                kode_suplier as custom2
                                FROM inventory.master_barang_asset
                                WHERE kode_pt = '".$param['site_id']."'
                                AND kode_jenis = '".$param['jenis_id']."'");
      }

      $this->db->trans_complete();
      return $query->result();
  }

  public function model_trans_pr_heading($param){
    $param['kode_pr'] = str_replace('_','/',$param['kode_pr']);
    $query = $this->db->query("SELECT a.NO_PR,
                              a.no_ppb,
                              a.ongkos_s1,
                              a.ongkos_s2,
                              a.ongkos_s3,
                              a.keterangan,
                              a.mata_uang,
                              a.flag,
                              a.jenis_pr,
                              a.status_bbm,
                              a.\"USER\",
                              a.tgl_pr,
                              a.tgl_required,
                              a.npk_request,
                              a.npk_mng,
                              a.npk_fc,
                              a.npk_gm,
                              a.npk_dir,
                              a.suplier_1,
                              a.suplier_2,
                              a.suplier_3,
                              a.harga_s1,
                              a.harga_s2,
                              a.harga_s3,
                              a.lokasi,
                              ms1.nama_suplier as nama_suplier1,
                              ms2.nama_suplier as nama_suplier2,
                              ms3.nama_suplier as nama_suplier3,
                              mb1.nama as nama_request,
                              mb2.nama as nama_mng,
                              mb3.nama as nama_fc,
                              mb4.nama as nama_gm,
                              mb5.nama as nama_dir,
                              tp.nilai,
                              tp.no_lokasi
                              FROM inventory.transaksi_pr_heading a
                              LEFT JOIN sales.master_suplier ms1 on a.kode_pt = ms1.kode_pt AND a.suplier_1 = ms1.kode_suplier and ms1.status='2'
                              LEFT JOIN sales.master_suplier ms2 on a.kode_pt = ms2.kode_pt AND a.suplier_2 = ms2.kode_suplier and ms2.status='2'
                              LEFT JOIN sales.master_suplier ms3 on a.kode_pt = ms3.kode_pt AND a.suplier_3 = ms3.kode_suplier and ms3.status='2'
                              LEFT JOIN payroll.master_biodata mb1 on a.npk_request = mb1.no_npk
                              LEFT JOIN payroll.master_biodata mb2 on a.npk_mng = mb2.no_npk
                              LEFT JOIN payroll.master_biodata mb3 on a.npk_fc = mb3.no_npk
                              LEFT JOIN payroll.master_biodata mb4 on a.npk_gm  = mb4.no_npk
                              LEFT JOIN payroll.master_biodata mb5 on a.npk_dir = mb5.no_npk
                              LEFT JOIN accounting.tperusahaan tp on a.kode_pt = tp.kode_pt
                              WHERE a.kode_pt = '".$param['kode_pt']."'
                              AND a.no_pr = '".$param['kode_pr']."'
                              GROUP BY a.KODE_PT,
                              a.NO_PR,
                              a.no_ppb,
                              a.ongkos_s1,
                              a.ongkos_s2,
                              a.ongkos_s3,
                              a.keterangan,
                              a.mata_uang,
                              a.flag,
                              a.jenis_pr,
                              a.status_bbm,
                              a.\"USER\",
                              a.tgl_pr,
                              a.tgl_required,
                              a.npk_request,
                              a.npk_mng,
                              a.npk_fc,
                              a.npk_gm,
                              a.npk_dir,
                              a.suplier_1,
                              a.suplier_2,
                              a.suplier_3,
                              a.harga_s1,
                              a.harga_s2,
                              a.harga_s3,
                              a.lokasi,
                              ms1.nama_suplier,
                              ms2.nama_suplier,
                              ms3.nama_suplier,
                              mb1.nama,
                              mb2.nama,
                              mb3.nama,
                              mb4.nama,
                              mb5.nama,
                              tp.nilai,
                              tp.no_lokasi");

    return $query->result() ;
  }

  public function model_trans_pr_detail($param){
    $param['kode_pr'] = str_replace('_','/',$param['kode_pr']);
    $query = $this->db->query("SELECT * FROM inventory.transaksi_pr_detail
                              WHERE kode_pt = '".$param['kode_pt']."'
                              AND no_pr = '".$param['kode_pr']."'");

    return $query->result() ;
  }

  public function model_proses_pr($data){
    $this->db->trans_start();
    $data['total1'] = $this->tool_model->getAmount($data['total1']);
    $data['total2'] = $this->tool_model->getAmount($data['total2']);
    $data['total3'] = $this->tool_model->getAmount($data['total3']);
    $data['ongkos1'] = $this->tool_model->getAmount($data['ongkos1']);
    $data['ongkos2'] = $this->tool_model->getAmount($data['ongkos2']);
    $data['ongkos3'] = $this->tool_model->getAmount($data['ongkos3']);

    $query1 = $this->db->query("DELETE FROM inventory.transaksi_pr_heading
                                WHERE kode_pt = ?
                                AND no_pr = ?",
                                array($data['site'],
                                $data['kode_pr']));

    $query2 = $this->db->query("INSERT INTO inventory.transaksi_pr_heading
                                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                                array(
                                $data['kode_pt'],
                                $data['kode_pr'],
                                $data['kode_ppb'],
                                $data['tgl_transaksi'],
                                $data['tgl_penunjukan'],
                                $data['kode_npk5'],
                                $data['kode_npk4'],
                                $data['kode_npk3'],
                                $data['kode_npk2'],
                                $data['kode_npk1'],
                                $data['kode_suplier1'],
                                $data['total1'],
                                $data['kode_suplier2'],
                                $data['total2'],
                                $data['kode_suplier3'],
                                $data['total3'],
                                $data['kode_lokasi'],
                                $data['kode_user'],
                                $data['keterangan'],
                                $data['kode_uang'],
                                $data['kode_tipe'],
                                $data['ongkos1'],
                                $data['ongkos2'],
                                $data['ongkos3'],
                                '2',
                                $data['kode_bbm'],
                                NULL,
                                $this->session->userdata['logged_in']['npk']));

    $query3 = $this->db->query("DELETE FROM inventory.transaksi_pr_detail
                                WHERE kode_pt = ?
                                AND no_pr = ?",
                                array($data['kode_pt'],
                                $data['kode_pr']));

    for($i = 0; $i<count($data['kode_barcode']) ; $i++){

      $data['qty'][$i] = $this->tool_model->getAmount($data['qty'][$i]);
      $data['harga_a'][$i] = $this->tool_model->getAmount($data['harga_a'][$i]);
      $data['harga_b'][$i] = $this->tool_model->getAmount($data['harga_b'][$i]);
      $data['harga_c'][$i] = $this->tool_model->getAmount($data['harga_c'][$i]);
      $total_a = floatval($data['qty'][$i])*floatval($data['harga_a'][$i]);
      $total_b = floatval($data['qty'][$i])*floatval($data['harga_b'][$i]);
      $total_c = floatval($data['qty'][$i])*floatval($data['harga_c'][$i]);
      $disc_a = $this->tool_model->getAmount($data['disc_a'][$i]);
      $disc_b = $this->tool_model->getAmount($data['disc_b'][$i]);
      $disc_c = $this->tool_model->getAmount($data['disc_c'][$i]);


      $query4 = $this->db->query("INSERT INTO inventory.transaksi_pr_detail
                                  VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                                  array(
                                  $data['kode_pt'],
                                  $data['kode_pr'],
                                  $data['kode_ppb'],
                                  $data['kode_barcode'][$i],
                                  $data['kode_jenis'][$i],
                                  $data['kode_barang'][$i],
                                  $data['nama_barang'][$i],
                                  $data['nama_satuan'][$i],
                                  $data['qty'][$i],
                                  $data['harga_a'][$i],
                                  $total_a,
                                  $data['harga_b'][$i],
                                  $total_b,
                                  $data['harga_c'][$i],
                                  $total_c,
                                  '2','now()', $disc_a, $disc_b, $disc_c));
    }

    $query5 = $this->db->query("SELECT kode_barcode,jumlah
                                FROM inventory.transaksi_ppb_detail
                                WHERE kode_pt = '".$data['kode_pt']."'
                                AND no_ppb = '".$data['kode_ppb']."'");

    $counter = 0;
    $checker = $query5->num_rows();

    foreach ($query5->result() as $row5){
      $query6 = $this->db->query("SELECT COALESCE(sum(jumlah),0) as jumlah
                                FROM inventory.transaksi_pr_detail
                                WHERE kode_pt = '".$data['kode_pt']."'
                                AND no_ppb = '".$data['kode_ppb']."'
                                AND kode_barcode = '".$row5->kode_barcode."'");
      if (floatval($query6->row('jumlah')) >=  floatval($row5->jumlah)) {
        $counter += 1;
      }
    }

    if ($counter == $checker) {
      $query7 = $this->db->query("UPDATE inventory.transaksi_ppb_heading
                                SET tgl_posting = now()
                                WHERE kode_pt = '".$data['kode_pt']."'
                                AND no_ppb = '".trim($data['kode_ppb'],' ')."'");
    }

    //insert authorisasi
      $data['site'] = $data['kode_pt'];
      $data['modul'] = 'Purchase Request (PR)';
      $data['no_transaksi']  =$data['kode_pr'];
      $data['url_doc'] = 'inventory/cetak_pr/'.$data['kode_pt'].'/'.str_replace('/','_',$data['kode_pr']);
      $data['table'] = 'inventory.transaksi_pr_heading';
      $data['field'] = 'no_pr';

      $tingkat=1;
      $this->db->query("delete from approval where no_transaksi='".$data['kode_pr']."'");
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

     // update  approval
     $this->db->query("update approval set tgl_posting =now() where no_transaksi='".$data['kode_ppb']."' ");

    $container = $data['kode_pr'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '.
    'insert : trans detail pr | '.
    'data : '.$container;
    $this->master->log($string);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    }
  }

  public function model_insert_pr($data,&$status){
    $this->db->trans_start();
    $data['total1'] = $this->tool_model->getAmount($data['total1']);
    $data['total2'] = $this->tool_model->getAmount($data['total2']);
    $data['total3'] = $this->tool_model->getAmount($data['total3']);
    $data['ongkos1'] = $this->tool_model->getAmount($data['ongkos1']);
    $data['ongkos2'] = $this->tool_model->getAmount($data['ongkos2']);
    $data['ongkos3'] = $this->tool_model->getAmount($data['ongkos3']);

    $query1 = $this->db->query("DELETE FROM inventory.transaksi_pr_heading
                                WHERE kode_pt = ?
                                AND no_pr = ?",
                                array($data['site'],
                                $data['kode_pr']));

    $query2 = $this->db->query("INSERT INTO inventory.transaksi_pr_heading
                                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                                array(
                                $data['kode_pt'],
                                $data['kode_pr'],
                                $data['kode_ppb'],
                                $data['tgl_transaksi'],
                                $data['tgl_penunjukan'],
                                $data['kode_npk5'],
                                $data['kode_npk4'],
                                $data['kode_npk3'],
                                $data['kode_npk2'],
                                $data['kode_npk1'],
                                $data['kode_suplier1'],
                                $data['total1'],
                                $data['kode_suplier2'],
                                $data['total2'],
                                $data['kode_suplier3'],
                                $data['total3'],
                                $data['kode_lokasi'],
                                $data['kode_user'],
                                $data['keterangan'],
                                $data['kode_uang'],
                                $data['kode_tipe'],
                                $data['ongkos1'],
                                $data['ongkos2'],
                                $data['ongkos3'],
                                '1',
                                $data['kode_bbm'],
                                NULL,
                                $this->session->userdata['logged_in']['npk']));


    for($i = 0; $i<count($data['kode_barcode']) ; $i++){
      $todelete = "";
      if ($data['kode_barcode'][$i] != $data['kode_hidden'][$i]) {
        $todelete = $data['kode_hidden'][$i];
      }else{
        $todelete = $data['kode_barcode'][$i];
      }

      $query3 = $this->db->query("DELETE FROM inventory.transaksi_pr_detail
                                WHERE kode_pt = ?
                                AND no_pr = ?
                                AND kode_barcode = ?",
                                array($data['kode_pt'],
                                $data['kode_pr'],
                                $todelete));


      $data['qty'][$i] = $this->tool_model->getAmount($data['qty'][$i]);
      $data['harga_a'][$i] = $this->tool_model->getAmount($data['harga_a'][$i]);
      $data['harga_b'][$i] = $this->tool_model->getAmount($data['harga_b'][$i]);
      $data['harga_c'][$i] = $this->tool_model->getAmount($data['harga_c'][$i]);
      $total_a = floatval($data['qty'][$i])*floatval($data['harga_a'][$i]);
      $total_b = floatval($data['qty'][$i])*floatval($data['harga_b'][$i]);
      $total_c = floatval($data['qty'][$i])*floatval($data['harga_c'][$i]);
      $total_c = floatval($data['qty'][$i])*floatval($data['harga_c'][$i]);
      $disc_a = floatval($data['qty'][$i])*floatval($data['disc_a'][$i]);
      $disc_b = floatval($data['qty'][$i])*floatval($data['disc_b'][$i]);
      $disc_c = floatval($data['qty'][$i])*floatval($data['disc_c'][$i]);

      $query4 = $this->db->query("INSERT INTO inventory.transaksi_pr_detail
                                  VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                                  array(
                                  $data['kode_pt'],
                                  $data['kode_pr'],
                                  $data['kode_ppb'],
                                  $data['kode_barcode'][$i],
                                  $data['kode_jenis'][$i],
                                  $data['kode_barang'][$i],
                                  $data['nama_barang'][$i],
                                  $data['nama_satuan'][$i],
                                  $data['qty'][$i],
                                  $data['harga_a'][$i],
                                  $total_a,
                                  $data['harga_b'][$i],
                                  $total_b,
                                  $data['harga_c'][$i],
                                  $total_c,
                                  '2','now()', $disc_a, $disc_b, $disc_c));
    }

    $query5 = $this->db->query("SELECT kode_barcode,jumlah
                                FROM inventory.transaksi_ppb_detail
                                WHERE kode_pt = '".$data['kode_pt']."'
                                AND no_ppb = '".$data['kode_ppb']."'");

    $counter = 0;
    $checker = $query5->num_rows();

    foreach ($query5->result() as $row5){
      $query6 = $this->db->query("SELECT COALESCE(sum(jumlah),0) as jumlah
                                FROM inventory.transaksi_pr_detail
                                WHERE kode_pt = '".$data['kode_pt']."'
                                AND no_ppb = '".$data['kode_ppb']."'
                                AND kode_barcode = '".$row5->kode_barcode."'");
      if (floatval($query6->row('jumlah')) >=  floatval($row5->jumlah)) {
        $counter += 1;
      }
    }

     if ($counter == $checker) {
      $query7 = $this->db->query("UPDATE inventory.transaksi_ppb_heading
                                SET tgl_posting = now()
                                WHERE kode_pt = '".$data['kode_pt']."'
                                AND no_ppb = '".trim($data['kode_ppb'],' ')."'");


      }

      // update  approval
       $this->db->query("update approval set tgl_posting =now() where no_transaksi='".$data['kode_ppb']."' ");

     //insert authorisasi
      $data['site'] = $data['kode_pt'];
      $data['modul'] = 'Purchase Request (PR)';
      $data['no_transaksi']  =$data['kode_pr'];
      $data['url_doc'] = 'inventory/cetak_pr/'.$data['kode_pt'].'/'.str_replace('/','_',$data['kode_pr']);
      $data['table'] = 'inventory.transaksi_pr_heading';
      $data['field'] = 'no_pr';

      $tingkat=1;
      $this->db->query("delete from approval where no_transaksi='".$data['kode_pr']."'");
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
    $container = $data['kode_pr'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '.
    'insert : trans ppb | '.
    'data : '.$container;
    $this->master->log($string);

    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    }
  }
  public function model_update_pr($param){
    //insert detail & header
    $this->db->trans_start();
    $query1 = $this->db->query("UPDATE inventory.transaksi_pr_heading
                                SET flag = '1'
                                WHERE kode_pt = ?
                                AND no_pr = ?",
                                array($param['kode_pt'],
                                $param['kode_pr']));

    $query2 = $this->db->query("UPDATE inventory.transaksi_pr_detail
                                SET flag = '1'
                                WHERE kode_pt = ?
                                AND no_pr = ?",
                                array($param['kode_pt'],
                                $param['kode_pr']));
    //delete approval
    $this->tool_model->delete_approval($param['kode_pr']);
    //end delete approval

    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '.
    'open key : trans pr | '.
    'data : '.$param['kode_pr'];
    $this->master->log($string);
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    }
  }

  public function model_hapus_pr($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode_hidden']) ; $i++){
      $query1 = $this->db->query("DELETE FROM inventory.transaksi_pr_detail
                                  WHERE kode_pt = ?
                                  AND no_pr = ?
                                  AND kode_barcode = ?",
                                  array($param['kode_pt'],
                                  $param['kode_pr'],
                                  $param['kode_hidden'][$i]));

      $container = $param['kode_hidden'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '.
      'hapus : detail trans pr '.$param['kode_pr'].' | '.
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

  public function model_delete_pr($param,&$status){
    $this->db->trans_start();

    $query1 = $this->db->query("DELETE FROM inventory.transaksi_pr_heading
                                WHERE kode_pt = ?
                                AND no_pr = ?",
                                array($param['kode_pt'],
                                $param['kode_pr']));
     $query2 = $this->db->query("UPDATE inventory.transaksi_ppb_heading
                                SET tgl_posting = NULL
                                WHERE kode_pt = '".$param['kode_pt']."'
                                AND no_ppb = '".trim($param['kode_ppb'],' ')."'");

     //cek masih ada pr dengan no ppb tsb atau tidak
      $sql = $this->db->query("select no_pr from inventory.transaksi_pr_heading where no_ppb='".$param['kode_ppb']."'");
      if($sql->num_rows() == 0){
           // update flag kontrak dan approval
          $this->db->query("update inventory.transaksi_ppb_heading set tgl_posting = null where no_ppb='".$param['kode_ppb']."' ");
          $this->db->query("update approval set tgl_posting = null where no_transaksi='".$param['kode_ppb']."' ");
      }

    $container = $param['kode_pr'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '.
    'delete : detail trans pr | '.
    'data : '.$container;
    $this->master->log($string);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    }
  }

  //pragma mark trans spb
  public function model_list_ket(){
      $this->db->trans_start();
      $query = $this->db->query("SELECT keterangan
                                FROM inventory.transaksi_ttg_detail GROUP BY keterangan");
      $this->db->trans_complete();
      return $query->result();
  }

  public function record_count_spb($filter) {
    $where = "";
      if ($filter['search'] != ""){
        $where .= " AND (upper(b.kode_pt) like '%".$filter['search'] ."%'";
        $where .= " OR upper(a.no_fpb) like'%".$filter['search'] ."%')";
      }

      if ($filter['date'] == "") {
        $filter['date'] = date('Y-m-d');
      }

      $query =  $this->db->query("SELECT *
              FROM inventory.transaksi_fpb_heading a
              INNER JOIN accounting.tperusahaan b on a.kode_pt=b.kode_pt
              WHERE id_posting = '".$this->session->userdata['logged_in']['npk']."'
              AND tgl_posting IS NULL ".$where);
      return $query->num_rows();
  }

  public function fetch_data_spb($limit, $offset, $filter) {
    $where = "";
    if ($filter['search'] != ""){
      $where .= " AND (upper(b.kode_pt) like '%".$filter['search'] ."%'";
      $where .= " OR upper(a.no_fpb) like'%".$filter['search'] ."%')";
    }

    if (isset($data['open']) && $data['open'] != ""){
       $where .= " and a.tgl_posting is null";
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

    $query =  $this->db->query("SELECT
              a.kode_pt,
              a.no_fpb,
              date(a.tgl_fpb) as tgl_fpb,
              b.nama_pt
              FROM inventory.transaksi_fpb_heading a
              INNER JOIN accounting.tperusahaan b on a.kode_pt=b.kode_pt
              WHERE tgl_posting IS NULL ".$where.
              "ORDER BY no_fpb limit ".$limit." offset ".$offset);

    return $query->result() ;
  }

  public function model_last_spb($param){
      $this->db->trans_start();
      $query = $this->db->query("SELECT (CASE WHEN (trim(substring(no_fpb from 4 for 3)) IS NULL OR trim(substring(no_fpb from 4 for 3)) = ' ')
                                THEN '0' ELSE trim(substring(no_fpb from 4 for 3)) END) AS no_akhir
                                FROM inventory.transaksi_fpb_heading
                                WHERE trim(substring(no_fpb from 10 for 5)) = '".$param['site']."'
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_fpb from 19 for 4)) IS NULL OR trim(substring(no_fpb from 19 for 4)) = '')
                                  THEN '0' ELSE trim(substring(no_fpb from 19 for 4))
                                  END) ,'0') as integer) = date_part('year', now())
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_fpb from 16 for 2)) IS NULL OR trim(substring(no_fpb from 16 for 2)) = '')
                                  THEN '0' ELSE trim(substring(no_fpb from 16 for 2))
                                  END) ,'0') as integer) = date_part('month', now())
                                AND trim(substring(no_fpb from 24 for 2)) = ( SELECT no_lokasi FROM accounting.tperusahaan where kode_pt = '".$param['site']."')
                                AND id_posting = '".$this->session->userdata['logged_in']['npk']."' group by no_fpb order by no_akhir desc LIMIT 1");
      $this->db->trans_complete();
      return $query->result();
  }

  public function model_trans_spb_heading($param){
    $param['no_fpb'] = str_replace('_','/',$param['no_fpb']);
    $query = $this->db->query("SELECT a.*,
                              mb1.nama as nama_pemohon,
                              mb2.nama as nama_atasan,
                              mb3.nama as nama_ktu
                              FROM inventory.transaksi_fpb_heading a
                              LEFT JOIN payroll.master_biodata mb1 on a.npk_pemohon = mb1.no_npk
                              LEFT JOIN payroll.master_biodata mb2 on a.npk_atasan = mb2.no_npk
                              LEFT JOIN payroll.master_biodata mb3 on a.npk_ktu = mb3.no_npk
                              WHERE a.kode_pt = '".$param['site_id']."'
                              AND a.no_fpb = '".$param['no_fpb']."'
                              GROUP BY a.KODE_PT,
                              a.no_fpb,
                              a.status_fpb,
                              a.tgl_fpb,
                              a.npk_pemohon,
                              a.npk_atasan,
                              a.npk_ktu,
                              a.keterangan,
                              a.rtotal_harga,
                              a.total_harga,
                              a.dept,
                              a.lokasi,
                              a.jenis_kebun,
                              a.beban,
                              a.tgl_posting,
                              a.id_posting,
                              a.no_jurnal,
                              a.flag,
                              a.insert_date,
                              mb1.nama,
                              mb2.nama,
                              mb3.nama");

    return $query->result() ;
  }

  public function model_trans_spb_detail($param){
    $param['no_fpb'] = str_replace('_','/',$param['no_fpb']);
    $query = $this->db->query("SELECT a.*,to_char(a.periode_panen,'DD/MM/YYYY') as periode_panen FROM inventory.transaksi_fpb_detail a

                              WHERE kode_pt = '".$param['site_id']."'
                              AND no_fpb = '".$param['no_fpb']."'");

    return $query->result() ;
  }

  public function model_proses_spb($data,&$status){
    $this->db->trans_start();
    $now=date('d/m/Y');
    $harga = 0;
    $total = 0;

    for($i = 0; $i<count($data['total']) ; $i++){
      $harga += floatval($this->tool_model->getAmount($data['harga'][$i]));
      $total += floatval($this->tool_model->getAmount($data['total'][$i]));
    }



    $query1 = $this->db->query("DELETE FROM inventory.transaksi_fpb_heading
                                WHERE kode_pt = ?
                                AND no_fpb = ?",
                                array($data['kode_pt'],
                                $data['kode_spb']));

    $query2 = $this->db->query("INSERT INTO inventory.transaksi_fpb_heading
                                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                                array(
                                $data['kode_pt'],
                                $data['kode_spb'],
                                $data['kode_status'],
                                $data['tgl_transaksi'],
                                $data['kode_npk1'],
                                $data['kode_npk2'],
                                $data['kode_npk3'],
                                $data['keterangan_heading'],
                                $total,
                                $total,
                                $data['kode_bagian'],
                                '-',
                                '-',
                                $data['kode_pembebanan'],
                                '2',
                                NULL,
                                $this->session->userdata['logged_in']['npk'],
                                '-',
                                'now()',
                                $data['domisili'],'f',$data['status_mutasi'],$data['kode_pt_mutasi']));

    $query3 = $this->db->query("DELETE FROM inventory.transaksi_fpb_detail
                                WHERE kode_pt = ?
                                AND no_fpb = ?",
                                array($data['kode_pt'],
                                $data['kode_spb']));

    for($i = 0; $i<count($data['kode_barcode']) ; $i++){

      $data['qty'][$i] = $this->tool_model->getAmount($data['qty'][$i]);
      $data['harga'][$i] = $this->tool_model->getAmount($data['harga'][$i]);
      $data['total'][$i] = $this->tool_model->getAmount($data['total'][$i]);

      //konversi harga satuan apabila ada konnversi satuan
        $sat = $this->db->query("select satuan from inventory.master_barang where kode_barcode='".$data['kode_barcode'][$i]."' and kode_pt='".$data['kode_pt']."'");
        $satuan_master = $sat->row('satuan');
        $konv = $this->konversi_satuan($satuan_master,$data['satuan'][$i],$data['qty'][$i],$data['harga'][$i]);
        $harga_satuan  = round($konv['harga_satuan'],'2');
        $total_harga = $data['qty'][$i] * $harga_satuan;
      // end konversi satuan


      //apabila asset  , ga jadi dikosongin
      if($data['kode_pembebanan'] == '2'){
          // $data['tm'][$i]='';
          // $data['bulan_tanam'][$i]='';
          // $data['tahun_tanam'][$i]='';
          // $data['periode_panen'][$i]='';
          // $data['kode_akt'][$i]='';
          // $data['nama_akt'][$i]='';
      }else{
         if (trim($data['kode_akt'][$i]) =='' || trim($data['kode_akt'][$i]) =='-'){
          $status = 'empty_activity';
          return false;
         }
      }
      if(trim($data['tm'][$i]) == 'TBM 1'){
          $tm = '-2';
      }else if(trim($data['tm'][$i]) == 'TBM 2'){
          $tm = '-1';
      }else if(trim($data['tm'][$i]) == 'TBM 3'){
          $tm = '0';
      }else{
        $tm = preg_replace("/[^0-9]/","",$data['tm'][$i]);

      }
      $query4 = $this->db->query("INSERT INTO inventory.transaksi_fpb_detail VALUES ('".$data['kode_pt']."','". $data['kode_spb']."','".$data['kode_barcode'][$i]."','".$data['lokasi'][$i]."',
                                '".$tm."','". $data['kode_jenis'][$i]."','". $data['kode_barang'][$i]."','".$data['nama_barang'][$i]."',
                                '".$data['satuan'][$i]."','".$data['qty'][$i]."','".$harga_satuan."','".$total_harga."','".$data['keterangan'][$i]."','2',now()
                                ,'".$data['bulan_tanam'][$i]."','".$data['tahun_tanam'][$i]."',".$this->tool_model->convertNull($data['periode_panen'][$i]).",
                                '".$data['kode_akt'][$i]."','".$data['nama_akt'][$i]."','".$data['kode_barcode_mutasi'][$i]."','".$data['jenis_lok'][$i]."')");


    }


    //insert authorisasi
    $data['site'] = $data['kode_pt'];
    $data['modul'] = 'Slip Permintaan Barang';
    $data['no_transaksi']  =$data['kode_spb'];
    $data['url_doc'] = 'inventory/cetak_fpb/'.$data['kode_pt'].'/'.str_replace('/','_',$data['no_transaksi']).'/report#1';
    $data['table'] = 'inventory.transaksi_fpb_heading';
    $data['field'] = 'no_fpb';

    $tingkat=1;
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
    if(trim($data['kode_npk1']) !=''){
      $data['no_npk']=$data['kode_npk1'];
      $data['tingkat']=$tingkat++;
       $data['send'] = 'true';
      $this->tool_model->add_approval($data);
    }
     //end insert authorisasi

    $container = $data['kode_spb'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '.
    'insert : trans detail spb | '.
    'data : '.$container;
    $this->master->log($string);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    }
  }

  public function model_insert_spb($data,&$status){
    $this->db->trans_start();
    $now=date('d/m/Y');
    $harga = 0;
    $total = 0;

    for($i = 0; $i<count($data['total']) ; $i++){
      $harga += floatval($this->tool_model->getAmount($data['harga'][$i]));
      $total += floatval($this->tool_model->getAmount($data['total'][$i]));
    }

    $query1 = $this->db->query("DELETE FROM inventory.transaksi_fpb_heading
                                WHERE kode_pt = ?
                                AND no_fpb = ?",
                                array($data['kode_pt'],
                                $data['kode_spb']));

    $query2 = $this->db->query("INSERT INTO inventory.transaksi_fpb_heading
                                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                                array(
                                $data['kode_pt'],
                                $data['kode_spb'],
                                $data['kode_status'],
                                $data['tgl_transaksi'],
                                $data['kode_npk1'],
                                $data['kode_npk2'],
                                $data['kode_npk3'],
                                $data['keterangan_heading'],
                                $total,
                                $total,
                                $data['kode_bagian'],
                                '-',
                                '-',
                                $data['kode_pembebanan'],
                                '2',
                                NULL,
                                $this->session->userdata['logged_in']['npk'],
                                '-',
                                'now()',
                                $data['domisili'],'f',$data['status_mutasi'],$data['kode_pt_mutasi']));


    for($i = 0; $i<count($data['kode_barcode']) ; $i++){
      $todelete1 = "";
      $todelete2 = "";
      if (($data['kode_barcode'][$i] != $data['kode_hiddenb'][$i]) || ($data['lokasi'][$i] != $data['kode_hiddena'][$i])) {
        $todelete1 = $data['kode_hiddena'][$i];
        $todelete2 = $data['kode_hiddenb'][$i];
      }else{
        $todelete1 = $data['lokasi'][$i];
        $todelete2 = $data['kode_barcode'][$i];
      }

      $query3 = $this->db->query("DELETE FROM inventory.transaksi_fpb_detail
                                WHERE kode_pt = ?
                                AND no_fpb = ?
                                AND kode_barcode = ?
                                AND lokasi = ?",
                                array($data['kode_pt'],
                                $data['kode_spb'],
                                $todelete2,
                                $todelete1));


      $data['qty'][$i] = $this->tool_model->getAmount($data['qty'][$i]);
      $data['harga'][$i] = $this->tool_model->getAmount($data['harga'][$i]);
      $data['total'][$i] = $this->tool_model->getAmount($data['total'][$i]);

      //konversi harga satuan apabila ada konnversi satuan
        $sat = $this->db->query("select satuan from inventory.master_barang where kode_barcode='".$data['kode_barcode'][$i]."' and kode_pt='".$data['kode_pt']."'");
        $satuan_master = $sat->row('satuan');
        $konv = $this->konversi_satuan($satuan_master,$data['satuan'][$i],$data['qty'][$i],$data['harga'][$i]);
        $harga_satuan  = round($konv['harga_satuan'],'2');
        $total_harga = $data['qty'][$i] * $harga_satuan;
      // end konversi satuan

        //apabila asset
      if($data['kode_pembebanan'] == '2'){
          $data['tm'][$i]='';
          $data['bulan_tanam'][$i]='';
          $data['tahun_tanam'][$i]='';
          $data['periode_panen'][$i]='';
          $data['kode_akt'][$i]='';
          $data['nama_akt'][$i]='';
      }else{
         //harus isi aktivitas untuk pembebanan inventory
         if (trim($data['kode_akt'][$i]) =='' || trim($data['kode_akt'][$i]) =='-'){
          $status = 'empty_activity';
          return false;
         }
      }
      if(trim($data['tm'][$i]) == 'TBM 1'){
          $tm = '-2';
      }else if(trim($data['tm'][$i]) == 'TBM 2'){
          $tm = '-1';
      }else if(trim($data['tm'][$i]) == 'TBM 3'){
          $tm = '0';
      }else{
        $tm = preg_replace("/[^0-9]/","",$data['tm'][$i]);

      }
      $query4 = $this->db->query("INSERT INTO inventory.transaksi_fpb_detail VALUES ('".$data['kode_pt']."','". $data['kode_spb']."','".$data['kode_barcode'][$i]."','".$data['lokasi'][$i]."',
                                '".$tm."','". $data['kode_jenis'][$i]."','". $data['kode_barang'][$i]."','".$data['nama_barang'][$i]."',
                                '".$data['satuan'][$i]."','".$data['qty'][$i]."','".$harga_satuan."','".$total_harga."','".$data['keterangan'][$i]."','2',now()
                                ,'".$data['bulan_tanam'][$i]."','".$data['tahun_tanam'][$i]."',".$this->tool_model->convertNull($data['periode_panen'][$i]).",
                                '".$data['kode_akt'][$i]."','".$data['nama_akt'][$i]."','".$data['kode_barcode_mutasi'][$i]."')");
    }


    //insert authorisasi
    $data['site'] = $data['kode_pt'];
    $data['modul'] = 'Slip Permintaan Barang';
    $data['no_transaksi']  =$data['kode_spb'];
    $data['url_doc'] = 'inventory/cetak_fpb/'.$data['kode_pt'].'/'.str_replace('/','_',$data['no_transaksi']).'/report#1';
    $data['table'] = 'inventory.transaksi_fpb_heading';
    $data['field'] = 'no_fpb';

    $tingkat=1;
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
    if(trim($data['kode_npk1']) !=''){
      $data['no_npk']=$data['kode_npk1'];
      $data['tingkat']=$tingkat++;
       $data['send'] = 'true';
      $this->tool_model->add_approval($data);
    }
     //end insert authorisasi
    $container = $data['kode_spb'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '.
    'insert : trans spb | '.
    'data : '.$container;
    $this->master->log($string);

    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    }
  }

  public function model_update_spb($param){
    //insert detail & header
    $this->db->trans_start();
    $query1 = $this->db->query("UPDATE inventory.transaksi_fpb_heading
                                SET flag = '1'
                                WHERE kode_pt = ?
                                AND no_fpb = ?",
                                array($param['kode_pt'],
                                $param['kode_spb']));

    $query2 = $this->db->query("UPDATE inventory.transaksi_fpb_detail
                                SET flag = '1'
                                WHERE kode_pt = ?
                                AND no_fpb = ?",
                                array($param['kode_pt'],
                                $param['kode_spb']));

    //delete approval
    $this->tool_model->delete_approval($param['kode_spb']);
    //end delete approval

    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '.
    'open key : trans spb | '.
    'data : '.$param['kode_spb'];

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    }
  }

  public function model_hapus_spb($param,&$status){
    $this->db->trans_start();


    for($i = 0; $i<count($param['kode_hiddenb']) ; $i++){
      $query1 = $this->db->query("DELETE FROM inventory.transaksi_fpb_detail
                                  WHERE kode_pt = ?
                                  AND no_fpb = ?
                                  AND kode_barcode = ?
                                  AND lokasi = ?",
                                  array($param['kode_pt'],
                                  $param['kode_spb'],
                                  $param['kode_hiddenb'][$i],
                                  $param['kode_hiddena'][$i]));

      $container = $param['kode_hiddena'][$i].'#'.$param['kode_hiddenb'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '.
      'hapus : detail trans spb '.$param['kode_spb'].' | '.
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

  public function model_delete_spb($param,&$status){
    $this->db->trans_start();

    $query1 = $this->db->query("DELETE FROM inventory.transaksi_fpb_heading
                                WHERE kode_pt = ?
                                AND no_fpb = ?",
                                array($param['kode_pt'],
                                $param['kode_spb']));

    $query2 = $this->db->query("DELETE FROM inventory.transaksi_fpb_detail
                                WHERE kode_pt = ?
                                AND no_fpb = ?",
                                array($param['kode_pt'],
                                $param['kode_spb']));

    $container = $param['kode_spb'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '.
    'delete : detail trans spb | '.
    'data : '.$container;
    $this->master->log($string);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    }
  }


  //pragma mark trans pemutihan
  public function record_count_pemutihan($filter) {
    $where = "";
      if ($filter['search'] != ""){
        $where .= " AND (upper(b.kode_pt) like '%".$filter['search'] ."%'";
        $where .= " OR upper(a.no_ba) like'%".$filter['search'] ."%')";
      }

      if ($filter['date'] == "") {
        $filter['date'] = date('Y-m-d');
      }

      $query =  $this->db->query("SELECT *
              FROM inventory.transaksi_pemutihan_heading a
              INNER JOIN accounting.tperusahaan b on a.kode_pt=b.kode_pt
              WHERE id_posting = '".$this->session->userdata['logged_in']['npk']."'
              AND tgl_posting IS NULL ".$where);
      return $query->num_rows();
  }

  public function fetch_data_pemutihan($limit, $offset, $filter) {
    $where = "";
    if ($filter['search'] != ""){
      $where .= " AND (upper(b.kode_pt) like '%".$filter['search'] ."%'";
      $where .= " OR upper(a.no_ba) like'%".$filter['search'] ."%')";
    }

    if ($filter['date'] == "") {
      $filter['date'] = date('Y-m-d');
    }

    $query =  $this->db->query("SELECT
              a.kode_pt,
              a.no_ba,
              a.keterangan,
              b.nama_pt,
              date(a.tgl_ba) as tgl_ba
              FROM inventory.transaksi_pemutihan_heading a
              INNER JOIN accounting.tperusahaan b on a.kode_pt=b.kode_pt
              WHERE id_posting = '".$this->session->userdata['logged_in']['npk']."'
              AND tgl_posting IS NULL ".$where.
              "ORDER BY no_ba limit ".$limit." offset ".$offset);

    return $query->result() ;
  }

  public function model_last_pemutihan($param){
      $this->db->trans_start();
      $query = $this->db->query("SELECT (CASE WHEN (trim(substring(no_ba from 4 for 3)) IS NULL OR trim(substring(no_ba from 4 for 3)) = ' ')
                                THEN '0' ELSE trim(substring(no_ba from 4 for 3)) END) AS no_akhir
                                FROM inventory.transaksi_pemutihan_heading
                                WHERE trim(substring(no_ba from 10 for 5)) = '".$param['site']."'
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_ba from 19 for 4)) IS NULL OR trim(substring(no_ba from 19 for 4)) = '')
                                  THEN '0' ELSE trim(substring(no_ba from 19 for 4))
                                  END) ,'0') as integer) = date_part('year', now())
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_ba from 16 for 2)) IS NULL OR trim(substring(no_ba from 16 for 2)) = '')
                                  THEN '0' ELSE trim(substring(no_ba from 16 for 2))
                                  END) ,'0') as integer) = date_part('month', now())
                                AND trim(substring(no_ba from 24 for 2)) = ( SELECT no_lokasi FROM accounting.tperusahaan where kode_pt = '".$param['site']."')
                                AND id_posting = '".$this->session->userdata['logged_in']['npk']."' ORDER BY no_ba desc LIMIT 1");
      $this->db->trans_complete();
      return $query->result();
  }

  public function model_trans_pemutihan_heading($param){
    $param['no_ba'] = str_replace('_','/',$param['no_ba']);
    $query = $this->db->query("SELECT a.no_ba,
                              a.tgl_ba,
                              a.npk_fc,
                              a.npk_gudang,
                              a.npk_ktu,
                              a.lokasi,
                              a.keterangan,
                              a.status_barang,
                              a.flag,
                              mb1.nama as nama_fc,
                              mb2.nama as nama_ktu,
                              mb3.nama as nama_gudang
                              FROM inventory.transaksi_pemutihan_heading a
                              LEFT JOIN payroll.master_biodata mb1 on a.npk_fc = mb1.no_npk
                              LEFT JOIN payroll.master_biodata mb2 on a.npk_ktu = mb2.no_npk
                              LEFT JOIN payroll.master_biodata mb3 on a.npk_gudang = mb3.no_npk
                              WHERE a.kode_pt = '".$param['site_id']."'
                              AND a.no_ba = '".$param['no_ba']."'
                              GROUP BY a.KODE_PT,
                              a.no_ba,
                              a.tgl_ba,
                              a.npk_fc,
                              a.npk_gudang,
                              a.npk_ktu,
                              a.lokasi,
                              a.keterangan,
                              a.status_barang,
                              a.flag,
                              mb1.nama,
                              mb2.nama,
                              mb3.nama");

    return $query->result() ;
  }

  public function model_trans_pemutihan_detail($param){
    $param['no_ba'] = str_replace('_','/',$param['no_ba']);
    $query = $this->db->query("SELECT a.*,b.satuan FROM inventory.transaksi_pemutihan_detail a
                              LEFT JOIN inventory.master_barang b
                              ON a.kode_pt = b.kode_pt AND a.kode_barcode = b.kode_barcode
                              WHERE a.kode_pt = '".$param['site_id']."'
                              AND a.no_ba = '".$param['no_ba']."'");

    return $query->result() ;
  }

  public function model_proses_pemutihan($data){
    $this->db->trans_start();
    $data['total_heading'] = $this->tool_model->getAmount($data['total_heading']);

    $query1 = $this->db->query("DELETE FROM inventory.transaksi_pemutihan_heading
                                WHERE kode_pt = ?
                                AND no_ba = ?",
                                array($data['site'],
                                $data['kode_ba']));


    $query2 = $this->db->query("INSERT INTO inventory.transaksi_pemutihan_heading
                                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                                array(
                                $data['kode_pt'],
                                $data['kode_ba'],
                                $data['tgl_ba'],
                                $data['keterangan'],
                                $data['total_heading'],
                                NULL,
                                $this->session->userdata['logged_in']['npk'],
                                'FALSE',
                                NULL,
                                NULL,
                                NULL,
                                $data['kode_tipe'],
                                $data['kode_lokasi'],
                                $data['kode_fc'],
                                $data['kode_gudang'],
                                $data['kode_ktu'],
                                '2'));

    $query3 = $this->db->query("DELETE FROM inventory.transaksi_pemutihan_detail
                                WHERE kode_pt = ?
                                AND no_ba = ?",
                                array($data['kode_pt'],
                                $data['kode_ba']));

    for($i = 0; $i<count($data['kode_barcode']) ; $i++){

      $data['qty'][$i] = $this->tool_model->getAmount($data['qty'][$i]);
      $data['harga'][$i] = $this->tool_model->getAmount($data['harga'][$i]);
      $data['total'][$i] = $this->tool_model->getAmount($data['total'][$i]);

      $query4 = $this->db->query("INSERT INTO inventory.transaksi_pemutihan_detail
                                  VALUES (?,?,?,?,?,?,?,?,?,?)",
                                  array(
                                  $data['kode_pt'],
                                  $data['kode_ba'],
                                  $data['kode_barcode'][$i],
                                  $data['kode_jenis'][$i],
                                  $data['kode_barang'][$i],
                                  $data['nama_barang'][$i],
                                  $data['qty'][$i],
                                  $data['harga'][$i],
                                  $data['total'][$i],
                                  '2'));
    }

    //insert authorisasi
    $data['site'] = $data['site'];
    $data['modul'] = 'Pemutihan Barang';
    $data['no_transaksi']  =$data['kode_ba'];
    $data['url_doc'] = 'inventory/cetak_pemutihan/'.$data['site'].'/'.str_replace('/','_',$data['kode_ba']).'/report';
    $data['table'] = 'inventory.transaksi_pemutihan_heading';
    $data['field'] = 'no_ba';

    $tingkat=1;
    $this->db->query("delete from approval where no_transaksi='".$data['kode_ba']."'");
    if(trim($data['kode_fc']) !=''){
      $data['no_npk']=$data['kode_fc'];
      $data['tingkat']=$tingkat++;
      $this->tool_model->add_approval($data);
    }
    if(trim($data['kode_ktu']) !=''){

      $data['no_npk']=$data['kode_ktu'];
      $data['tingkat']=$tingkat++;
      $this->tool_model->add_approval($data);
    }
    if(trim($data['kode_gudang']) !=''){
      $data['no_npk']=$data['kode_gudang'];
      $data['tingkat']=$tingkat++;
       $data['send'] = 'true';
      $this->tool_model->add_approval($data);
    }
    //end insert authorisasi

    $container = $data['kode_ba'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '.
    'insert : trans detail pemutihan | '.
    'data : '.$container;
    $this->master->log($string);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    }
  }

  public function model_insert_pemutihan($data,&$status){
    $this->db->trans_start();
    $data['total_heading'] = $this->tool_model->getAmount($data['total_heading']);

    $query1 = $this->db->query("DELETE FROM inventory.transaksi_pemutihan_heading
                                WHERE kode_pt = ?
                                AND no_ba = ?",
                                array($data['site'],
                                $data['kode_ba']));


    $query2 = $this->db->query("INSERT INTO inventory.transaksi_pemutihan_heading
                                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                                array(
                                $data['kode_pt'],
                                $data['kode_ba'],
                                $data['tgl_ba'],
                                $data['keterangan'],
                                $data['total_heading'],
                                NULL,
                                $this->session->userdata['logged_in']['npk'],
                                'FALSE',
                                NULL,
                                NULL,
                                NULL,
                                $data['kode_tipe'],
                                $data['kode_lokasi'],
                                $data['kode_fc'],
                                $data['kode_gudang'],
                                $data['kode_ktu'],
                                '1'));


    for($i = 0; $i<count($data['kode_barcode']) ; $i++){
      $todelete = "";
      if ($data['kode_barcode'][$i] != $data['kode_hidden'][$i]) {
        $todelete = $data['kode_hidden'][$i];
      }else{
        $todelete = $data['kode_barcode'][$i];
      }

      $query3 = $this->db->query("DELETE FROM inventory.transaksi_pemutihan_detail
                                WHERE kode_pt = ?
                                AND no_ba = ?
                                AND kode_barcode = ?",
                                array($data['kode_pt'],
                                $data['kode_ba'],
                                $todelete));


      $data['qty'][$i] = $this->tool_model->getAmount($data['qty'][$i]);
      $data['harga'][$i] = $this->tool_model->getAmount($data['harga'][$i]);
      $data['total'][$i] = $this->tool_model->getAmount($data['total'][$i]);

      $query4 = $this->db->query("INSERT INTO inventory.transaksi_pemutihan_detail
                                  VALUES (?,?,?,?,?,?,?,?,?,?)",
                                  array(
                                  $data['kode_pt'],
                                  $data['kode_ba'],
                                  $data['kode_barcode'][$i],
                                  $data['kode_jenis'][$i],
                                  $data['kode_barang'][$i],
                                  $data['nama_barang'][$i],
                                  $data['qty'][$i],
                                  $data['harga'][$i],
                                  $data['total'][$i],
                                  '2'));
    }

      //insert authorisasi
    $data['site'] = $data['site'];
    $data['modul'] = 'Pemutihan Barang';
    $data['no_transaksi']  =$data['kode_ba'];
    $data['url_doc'] = 'inventory/cetak_pemutihan/'.$data['site'].'/'.str_replace('/','_',$data['kode_ba']).'/report';
    $data['table'] = 'inventory.transaksi_pemutihan_heading';
    $data['field'] = 'no_ba';

    $tingkat=1;
    $this->db->query("delete from approval where no_transaksi='".$data['kode_ba']."'");
    if(trim($data['kode_fc']) !=''){
      $data['no_npk']=$data['kode_fc'];
      $data['tingkat']=$tingkat++;
      $this->tool_model->add_approval($data);
    }
    if(trim($data['kode_ktu']) !=''){

      $data['no_npk']=$data['kode_ktu'];
      $data['tingkat']=$tingkat++;
      $this->tool_model->add_approval($data);
    }
    if(trim($data['kode_gudang']) !=''){
      $data['no_npk']=$data['kode_gudang'];
      $data['tingkat']=$tingkat++;
       $data['send'] = 'true';
      $this->tool_model->add_approval($data);
    }
    //end insert authorisasi

    $container = $data['kode_ba'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '.
    'insert : trans pemutihan | '.
    'data : '.$container;
    $this->master->log($string);

    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    }
  }

  public function model_update_pemutihan($param){
    //insert detail & header
    $this->db->trans_start();
    $query1 = $this->db->query("UPDATE inventory.transaksi_pemutihan_heading
                                SET flag = '1'
                                WHERE kode_pt = ?
                                AND no_ba = ?",
                                array($param['kode_pt'],
                                $param['kode_ba']));

    $query2 = $this->db->query("UPDATE inventory.transaksi_pemutihan_detail
                                SET flag = '1'
                                WHERE kode_pt = ?
                                AND no_ba = ?",
                                array($param['kode_pt'],
                                $param['kode_ba']));


    //delete approval
    $this->tool_model->delete_approval($param['kode_ba']);
    //end delete approval

    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '.
    'open key : trans pemutihan | '.
    'data : '.$param['kode_ba'];

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    }
  }

  public function model_hapus_pemutihan($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode_hidden']) ; $i++){
      if (!empty($data['kode_barcode'])) {
        foreach ($data['kode_barcode'] as $i => $key) {
          $data['qty'][$i] = $this->tool_model->getAmount($data['qty'][$i]);

          $query3 = $this->db->query("UPDATE inventory.master_barang
                                  SET stok_akhir = stok_akhir+".$data['qty'][$i]."
                                  WHERE kode_pt = '".$data['site']."'
                                  and kode_barcode = '".$data['kode_barcode'][$i]."'");
        }
      }

      $query1 = $this->db->query("DELETE FROM inventory.transaksi_pemutihan_detail
                                  WHERE kode_pt = ?
                                  AND no_ba = ?
                                  AND kode_barcode = ?",
                                  array($param['kode_pt'],
                                  $param['kode_ba'],
                                  $param['kode_hidden'][$i]));

      $container = $param['kode_hidden'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '.
      'hapus : detail pemutihan '.$param['kode_ba'].' | '.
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

  public function model_delete_pemutihan($param,&$status){
    $this->db->trans_start();

    $query1 = $this->db->query("DELETE FROM inventory.transaksi_pemutihan_detail
                                WHERE kode_pt = ?
                                AND no_ba = ?",
                                array($param['kode_pt'],
                                $param['kode_ba']));

    $query2 = $this->db->query("DELETE FROM inventory.transaksi_pemutihan_heading
                                WHERE kode_pt = ?
                                AND no_ba = ?",
                                array($param['kode_pt'],
                                $param['kode_ba']));

    $container = $param['kode_ba'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '.
    'delete : pemutihan | '.
    'data : '.$container;
    $this->master->log($string);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    }
  }

  public function get_sisavscurrent_ttg($data){
    $no_ttg=$data['no_ttg'];
    $no_po=$data['no_po'];
    $query=$this->db->query("select a.*,
                            (select sum(c.jumlah) as jumlah
                            from inventory.transaksi_ttg_heading b
                            left join inventory.transaksi_ttg_detail c on b.no_ttg=c.no_ttg
                            where b.no_po='".$no_po."' and c.kode_barcode=a.kode_barcode) as jumlah_ttg,
                            (select d.jumlah from inventory.transaksi_po_detail d where d.no_po='".$no_po."'
                            and d.kode_barcode=a.kode_barcode) as jumlah_po
                            from inventory.transaksi_ttg_detail a where a.no_ttg='".$no_ttg."'");
    return $query->result();

  }

  public function listFPB($data,$limit ='', $offset ='',$filter = 'and') {

        $where = "";
        $limitOffset = "";

        if(isset($data['search']) && $data['search'] != ''){
            $where .= " and (upper(b.nama_pt) like '%".$data['search'] ."%'";
            $where .= " or upper(a.no_fpb) like'%".$data['search'] ."%')";
        }

        if (isset($data['nama_pt']) &&  $data['nama_pt'] != ""){
            $where .= " and upper(b.nama_pt) = '".$data['nama_pt'] ."' ";
        }

        if (isset($data['no_fpb']) && $data['no_fpb'] != ""){
            $where .= " and upper(a.no_fpb) = '".$data['no_fpb'] ."' ";
        }

        if (isset($data['kode_pt']) && $data['kode_pt'] != ""){
              $where .= " and upper(a.kode_pt) = '".$data['kode_pt'] ."' ";
        }

        if (isset($data['status_spb']) && $data['status_spb'] != ""){
            $where .= " and upper(a.status_fpb) = '".$data['status_spb'] ."' ";
        }

        if (isset($data['approved']) && $data['approved'] != ""){
           $where .= " and a.is_approved='t'";
        }

        // if ($filter == 'or'){
        //    $where .= " and a.id_posting='".$this->session->userdata['logged_in']['npk']."'" ;
        // }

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



        $query = $this->db->query("select b.nama_pt,a.kode_pt as site,
                to_char(a.tgl_fpb,'DD/MM/YYYY') as tgl_fpb,a.flag as flagheading,a.*
                from inventory.transaksi_fpb_heading a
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
    public function model_list_solar($param){
      $query = $this->db->query("SELECT * from accounting.pinjaman_solar WHERE kode_pt='".$param['kode_pt']."' and is_approved='t' and tgl_posting ISNULL");
    return $query->result();
    }
    public function model_detail_solar($param){
      $query = $this->db->query("SELECT a.barcode as kode_barcode, a.qty, a.keterangan,b.harga_pokok as harga_satuan,
                                b.kode_jenis, b.kode_barang, b.nama_barang, b.satuan FROM accounting.pinjaman_solar a
                                LEFT JOIN inventory.master_barang b on a.kode_pt = b.kode_pt and a.barcode = b.kode_barcode
                                WHERE a.kode_pt = '".$param['kode_pt']."' and a.notrx ='".$param['notrx']."'");
    return $query->result();
    }
    public function model_last_skb($site_id){
      $this->db->trans_start();

      $query = $this->db->query("SELECT (CASE WHEN (trim(substring(no_fkb from 4 for 3)) IS NULL OR trim(substring(no_fkb from 4 for 3)) = ' ')
                                THEN '0' ELSE trim(substring(no_fkb from 4 for 3)) END) AS no_akhir
                                FROM inventory.transaksi_fkb_heading
                                WHERE trim(substring(no_fkb from 10 for 5)) = '".$site_id."'
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_fkb from 19 for 4)) IS NULL OR trim(substring(no_fkb from 19 for 4)) = '')
                                  THEN '0' ELSE trim(substring(no_fkb from 19 for 4))
                                  END) ,'0') as integer) = date_part('year', now())
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_fkb from 16 for 2)) IS NULL OR trim(substring(no_fkb from 16 for 2)) = '')
                                  THEN '0' ELSE trim(substring(no_fkb from 16 for 2))
                                  END) ,'0') as integer) = date_part('month', now())
                                AND trim(substring(no_fkb from 24 for 2)) = ( SELECT no_lokasi FROM accounting.tperusahaan where kode_pt = '".$site_id."')
                                AND id_posting = '".$this->session->userdata['logged_in']['npk']."' group by no_fkb order by no_akhir ")
                              ;
      $this->db->trans_complete();

      $json = array();
      foreach ($query->result() as $row) {
          $json[] = array("no_akhir"=>$row->no_akhir);
      }

      $soData = array('data'=>$json);
      print json_encode($soData);
  }

  public function get_spb_heading($data){
    $no_spb = str_replace('_','/',$data['no_spb']);
    $query = $this->db->query("SELECT a.*,b.nama_pt as nama_pt_mutasi
                              FROM inventory.transaksi_fpb_heading a
                              left join accounting.tperusahaan b on a.pt_mutasi=b.kode_pt
                              WHERE a.no_fpb = '".$no_spb."' ");

    return $query->result();
  }

  public function get_sisa_spb($data){
    $no_spb = str_replace('_','/',$data['no_spb']);
    $query = $this->db->query(" select a.no_fpb,a.kode_barcode,a.kode_jenis,a.kode_barang,
                                a.nama_barang,a.satuan,a.jumlah , d.jumlah as jumlah_fkb,
                                a.harga_satuan,

                                a.lokasi,
                                (case when (a.satuan = e.satuan) then
                                     e.stok_akhir
                                else
                                    case when f.nilai is not null then
                                     case when (g.parent < f.parent) then
                                              e.stok_akhir * f.nilai
                                           else
                                              e.stok_akhir / g.nilai
                                           end
                                    else
                                      e.stok_akhir
                                    end
                                end) as stok_akhir
                                ,a.tm,a.bulan_tanam,a.tahun_tanam,to_char(a.periode_panen,'DD/MM/YYYY') as periode_panen,a.kode_activity,a.nama_activity,a.kode_barcode_mutasi,a.jenis_lokasi
                                from inventory.transaksi_fpb_detail a
                                left join inventory.transaksi_fpb_heading x on a.no_fpb=x.no_fpb
                                left join (select b.no_fpb,sum(c.jumlah) as jumlah,c.kode_barcode ,c.lokasi,c.tm
                                from inventory.transaksi_fkb_heading b
                                left join inventory.transaksi_fkb_detail c
                                on b.no_fkb=c.no_fkb group by c.kode_barcode,b.no_fpb,c.lokasi,c.tm)
                                d on d.no_fpb=a.no_fpb and d.kode_barcode=a.kode_barcode and a.lokasi=d.lokasi and a.tm=d.tm
                                left join inventory.master_barang e on e.kode_barcode=a.kode_barcode
                                and e.kode_pt=a.kode_pt
                                left join inventory.konversi_tabel f on e.satuan = f.satuan
                                left join inventory.konversi_tabel g on a.satuan = g.satuan
                                where a.no_fpb='".$no_spb."'
                                ");
    return $query->result();
    }

    public function post_skb($data,$dataDetail,&$status){

    $this->db->trans_start();
    $sync= $data['sync'];
    if ($sync >= 0){
      $flag='1';
      $awal=$sync;
      $akhir=$sync;
    }else{
      $flag='2';
      $awal=0;
      $akhir=count($dataDetail['kode']) - 1;
    }

    $this->db->query("delete from inventory.transaksi_fkb_heading where
                      kode_pt='".$data['site']."' and no_fkb='".$data['no_skb']."'");
    $this->db->query("insert into inventory.transaksi_fkb_heading
                      VALUES
                      ('".$data['site']."',
                        '".$data['no_spb']."',
                        '".$data['no_skb']."',
                        '".$data['tgl_skb']."',
                        '".$data['npk_gudang']."',
                        '".$data['npk_ktu']."',
                        '".$data['npk_penerima']."',
                        '".$data['ket']."',
                        ".$data['total'].",
                        '2',
                         null,
                        '".$this->session->userdata['logged_in']['npk']."',
                        '',
                        now(),'".$data['domisili']."','f','".$data['status_mutasi']."','".$data['kode_pt_mutasi']."','".$data['sumber']."')");
    $this->db->query("update accounting.pinjaman_solar set tgl_posting =now() WHERE kode_pt='".$data['site']."' and notrx='".$data['no_spb']."'");
    $tot_head = 0;
    for ($i = $awal ; $i <= $akhir ; $i++  ){
      if ($dataDetail['kode'][$i] !== ''){
        $qty = $this->tool_model->getAmount($dataDetail['qty'][$i]);
        $lastQty = $this->tool_model->getAmount($dataDetail['lastQty'][$i]);
        $harga = $this->tool_model->getAmount($dataDetail['harga'][$i]);
        $total = $this->tool_model->getAmount($dataDetail['total'][$i]);

        $tot_head += $total;
        //konversi satuan sesuai skb
        $q = $this->db->query("select (
                                case when (a.satuan = '".$dataDetail['satuan'][$i]."') then
                                     a.stok_akhir
                                else
                                    case when b.nilai is not null then
                                     case when (c.parent < b.parent) then
                                              a.stok_akhir * b.nilai
                                           else
                                              a.stok_akhir / c.nilai
                                           end
                                    else
                                      a.stok_akhir
                                    end
                                end) as stok_akhir,
                                a.stok_akhir as real_stok from inventory.master_barang a
                               left join inventory.konversi_tabel b on a.satuan = b.satuan
                               left join inventory.konversi_tabel c on c.satuan = '".$dataDetail['satuan'][$i]."'
                               where a.kode_pt='".$data['site']."'
                               and a.kode_barcode='".$dataDetail['barcode'][$i]."'");
        $stok_akhir = ceil($q->row("stok_akhir"));

        if ($stok_akhir < $qty){
            $status="limited_stok";
            return false;
        }

        if($data['lokasi'] == '2'){
          $dataDetail['tm'][$i]='-';
          $dataDetail['bulan_tanam'][$i]='-';
          $dataDetail['tahun_tanam'][$i]='-';
          $dataDetail['periode_panen'][$i]='';
          $dataDetail['kode_akt'][$i]='';
          $dataDetail['nama_akt'][$i]='';
      }
      $this->db->query("delete from inventory.transaksi_fkb_detail
                    where kode_pt='".$data['site']."' and
                    kode_barcode='".$dataDetail['lastBarcode'][$i]."'
                    and lokasi = '".$dataDetail['lokasi'][$i]."'
                    and tm = '".$dataDetail['tm'][$i]."'
                    and no_fkb = '".$data['no_skb']."'");

        $this->db->query("insert into inventory.transaksi_fkb_detail
                        values
                        ('".$data['site']."',
                          '".$data['no_skb']."',
                          '".$dataDetail['barcode'][$i]."',
                          '".$dataDetail['lokasi'][$i]."',
                          '".$dataDetail['jenis'][$i]."',
                          '".$dataDetail['kode'][$i]."',
                          '".$this->tool_model->save($dataDetail['nama'][$i])."',
                          '".$dataDetail['satuan'][$i]."',
                          ".$qty."
                          ,".$harga."
                          ,".$total."
                          ,'".$dataDetail['keterangan'][$i]."','2',now(),'".$dataDetail['tm'][$i]."',0,'".$dataDetail['bulan_tanam'][$i]."','".$dataDetail['tahun_tanam'][$i]."',
                          ".$this->tool_model->convertNull($dataDetail['periode_panen'][$i]).",'".$dataDetail['kode_akt'][$i]."','".$dataDetail['nama_akt'][$i]."',
                          '".$dataDetail['barcode_mutasi'][$i]."','".$dataDetail['jenis_lokasi'][$i]."')");

        //konversi satuan
        $sat = $this->db->query("select satuan from inventory.master_barang where kode_barcode='".$dataDetail['barcode'][$i]."' and kode_pt='".$data['site']."'");
        $satuan_master = $sat->row('satuan');
        $konv = $this->konversi_satuan($satuan_master,$dataDetail['satuan'][$i],$qty,$harga);
        $quantity  = round($konv['jumlah'],'2');
        $real_stok = round($q->row("real_stok"),'2');
        // end konversi satuan

        //update stok
        // klo update sok_akhir = stok_akhir - nilai jadi ngacoooo
        $sql_str = "update inventory.master_barang set stok_akhir = ".$real_stok." - (".$quantity.")
                          where kode_barcode='".$dataDetail['barcode'][$i]."'
                          and kode_pt='".$data['site']."'";
        $this->db->query($sql_str);
        $sql_str .= "<br>";
      }
    }

    $this->db->query("update inventory.transaksi_fkb_heading set total_harga ='".$tot_head."' where kode_pt ='".$data['site']."' and no_fkb ='".$data['no_skb']."'");
    //apabila  spb sudah d skb kan semua rubah status closed
    $result = $this->get_sisa_spb($data);
    $sisa=0;
    //cek apakah ada sisa spb yang belum di skbget_sisa_spb kan
    foreach ($result as $row){
      $sisa += (int)$row->jumlah - (int)$row->jumlah_fkb;

    }

    if ($sisa == '0'){
         $this->db->query("update inventory.transaksi_fpb_heading set status_fpb ='2'
                      where no_fpb='".$data['no_spb']."'");
    }else{
        $this->db->query("update inventory.transaksi_fpb_heading set status_fpb ='1'
                      where no_fpb='".$data['no_spb']."'");
    }


        //insert authorisasi
        $data['site'] = $data['site'];
        $data['modul'] = 'Slip Keluar Barang';
        $data['no_transaksi']  =$data['no_skb'];
        $data['url_doc'] = 'inventory/cetak_skb/'.str_replace('/','_',$data['no_skb']).'/'.$data['site'];
        $data['table'] = 'inventory.transaksi_fkb_heading';
        $data['field'] = 'no_fkb';

        $tingkat=1;
        $this->db->query("delete from approval where no_transaksi='".$data['no_skb']."'");
        if(trim($data['npk_ktu']) !=''){
          $data['no_npk']=$data['npk_ktu'];
          $data['tingkat']=$tingkat++;
          $this->tool_model->add_approval($data);
        }
        if(trim($data['npk_gudang']) !=''){

          $data['no_npk']=$data['npk_gudang'];
          $data['tingkat']=$tingkat++;
          $this->tool_model->add_approval($data);
        }
        if(trim($data['npk_penerima']) !=''){

          $data['no_npk']=$data['npk_penerima'];
          $data['tingkat']=$tingkat++;
           $data['send'] = 'true';
          $this->tool_model->add_approval($data);
        }
      //update tgl posting po dan approval
       $this->db->query("update inventory.transaksi_fpb_heading set tgl_posting=now()
                      where no_fpb='".$data['no_spb']."'");
       $this->db->query("update approval set tgl_posting =now() where no_transaksi='".$data['no_spb']."' ");


    $this->db->trans_complete();
    // posting jurnal skb
    //$this->posting_skb($data);
    //EOF posting jurnal skb
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('Tambah SKB <br>'. $sql_str);
      return true;
    }
  }


  public function get_sisavscurrent_skb($data){
    $no_skb=$data['no_skb'];
    $no_spb=$data['no_spb'];
    $query=$this->db->query("select a.*,
                             a.harga_satuan,

                                a.lokasi,
                                (case when (a.satuan = e.satuan) then
                                     e.stok_akhir
                                else
                                    case when f.nilai is not null then
                                     case when (g.parent < f.parent) then
                                              e.stok_akhir * f.nilai
                                           else
                                              e.stok_akhir / g.nilai
                                           end
                                    else
                                      e.stok_akhir
                                    end
                                end) as stok_akhir,a.kode_barcode_mutasi,
                            (select sum(c.jumlah) as jumlah
                            from inventory.transaksi_fkb_heading b
                            left join inventory.transaksi_fkb_detail c on b.no_fkb=c.no_fkb
                            where b.no_fpb='".$no_spb."' and c.kode_barcode=a.kode_barcode and a.lokasi=c.lokasi and a.tm=c.tm) as jumlah_fkb,
                            (select d.jumlah from inventory.transaksi_fpb_detail d where d.no_fpb='".$no_spb."'
                            and d.kode_barcode=a.kode_barcode and a.lokasi=d.lokasi and a.tm=d.tm) as jumlah_fpb,to_char(a.periode_panen,'DD/MM/YYYY') as periode_panen
                            from inventory.transaksi_fkb_detail a
                            left join inventory.transaksi_fkb_heading x on a.no_fkb=x.no_fkb
                            left join inventory.transaksi_fpb_heading y on x.no_fpb=y.no_fpb
                            left join inventory.master_barang e on e.kode_barcode=a.kode_barcode  and e.kode_pt=a.kode_pt
                            left join inventory.konversi_tabel f on e.satuan = f.satuan
                            left join inventory.konversi_tabel g on a.satuan = g.satuan
                            and e.kode_pt=a.kode_pt
                            where a.no_fkb='".$no_skb."'");
    return $query->result();

  }

  public function update_skb_flag($no_skb){
    $this->db->trans_start();

    $query = $this->db->query("select a.kode_pt,a.kode_barcode,a.jumlah,a.harga_satuan,a.satuan,d.satuan as satuan_master from inventory.transaksi_fkb_detail a
                                left join inventory.transaksi_fkb_heading b on a.no_fkb=b.no_fkb
                                left join inventory.transaksi_fpb_heading c on b.no_fpb=c.no_fpb
                                left join inventory.master_barang d on a.kode_barcode=d.kode_barcode and a.kode_pt=d.kode_pt
                                where a.no_fkb='".$no_skb."'");
    foreach ($query->result() as $row){
       $kode_pt = $row->kode_pt;
       $barcode = $row->kode_barcode;
       $jumlah = $row->jumlah;
       $harga = $row->harga_satuan;
       $satuan = $row->satuan;
       $satuan_master = $row->satuan_master;
       //konversi satuan
       $konv = $this->konversi_satuan($satuan_master,$satuan,$jumlah,$harga);
       $quantity  = round($konv['jumlah'],'2');
       $sql_str="update inventory.master_barang set stok_akhir = stok_akhir + ".$quantity
                        ."where kode_pt='".$kode_pt."' and kode_barcode='".$barcode."'";
       $this->db->query($sql_str);
      $sql_str .="<br>";
    }

    $this->db->query("update inventory.transaksi_fkb_heading set flag='1' where no_fkb='".$no_skb."'");
    $this->db->query("update inventory.transaksi_fkb_detail set flag='1' where no_fkb='".$no_skb."'");
     //delete approval
    $this->tool_model->delete_approval($no_skb);
    //end delete approval
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('batal Simpan SKB <br>'.$sql_str);
      return true;
    }
  }

  public function delete_detail_skb($data){
    $this->db->trans_start();
    $where="";
    // if(isset($data['no_skb']) && $data['no_skb'] !=''){
    //   if (strlen($where) == 0){
    //     $where .=' where ';
    //   }else{
    //     $where .=' and ';
    //   }
    //   $where .="no_fkb='".$data['no_skb']."'";
    // }
    if(isset($data['barcode']) && $data['barcode'] !=''){
      // if (strlen($where) == 0){
      //   $where .=' where ';
      // }else{
      //   $where .=' and ';
      // }
      $where .=" ";
    }
    if(isset($data['kode_pt']) && $data['kode_pt'] !=''){
      // if (strlen($where) == 0){
      //   $where .=' where ';
      // }else{
      //   $where .=' and ';
      // }
      $where .=" ";
    }

    $this->db->query("delete from inventory.transaksi_fkb_detail where no_fkb='".$data['no_skb']."'  and kode_barcode='".$data['barcode']."'".$where);
    $this->db->query("update inventory.transaksi_fpb_heading set status_fpb='1' where no_fpb='".$data['no_spb']."'");

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {

      return false;
    }else{
      return true;
       $this->master->log('delete detail skb');

    }
  }
  public function get_skb_detail($data){
    $no_skb = str_replace('_','/',$data['no_skb']);
    $where="";

    if (isset($no_skb) && $no_skb != '') {
      $where .= " AND a.no_fkb = '".$no_skb."'";
    }

    if (isset($data['sampaiTanggal']) && $data['sampaiTanggal'] != '') {
        $where .= " AND b.tgl_fkb <= '".$data['sampaiTanggal']."'";
    }

    if (isset($data['id_posting']) && $data['id_posting'] != '') {
      $where .= " AND b.id_posting = '".$data['id_posting']."'";
    }
    $query = $this->db->query("SELECT a.*,a.lokasi as kode_blok,c.kode_jenis as kode_jenis_mutasi,c.nama_barang as nama_mutasi ,c.satuan as satuan_mutasi,c.kode_barang as kode_mutasi
                              FROM inventory.transaksi_fkb_detail  a
                              left join inventory.transaksi_fkb_heading b  on a.kode_pt=b.kode_pt and a.no_fkb=b.no_fkb
                              left join inventory.master_barang c on b.pt_mutasi=c.kode_pt and a.kode_barcode_mutasi = c.kode_barcode
                              WHERE 1=1 ".$where);

    return $query->result();
  }

  public function skbDelete($data){
      $no_skb = $data['no_skb'];
      $this->db->trans_start();
      $this->db->query("delete from inventory.transaksi_fkb_heading where no_fkb='".$no_skb."'");
      $this->db->query("delete from inventory.transaksi_fkb_detail where no_fkb='".$no_skb."'");
      //cek masih ada skb dengan no spb tsb atau tidak
      $sql = $this->db->query("select no_fkb from inventory.transaksi_fkb_heading where no_fpb='".$data['no_spb']."'");
      if($sql->num_rows() == 0){
           // update flag kontrak dan approval
          $this->db->query("update inventory.transaksi_fpb_heading set tgl_posting = null where no_fpb='".$data['no_spb']."' ");
          $this->db->query("update approval set tgl_posting = null where no_transaksi='".$data['no_spb']."' ");
      }
      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
         $this->master->log('delete SKB heading');
        return true;
      }
    }

    public function get_barang_po($data){
      $where="";
      if (isset($data['kode_pt']) &&  $data['kode_pt'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="tph.kode_pt='".$data['kode_pt']."'";
      }

      if (isset($data['no_pr']) &&  $data['no_pr'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="tph.no_pr='".$data['no_pr']."'";
      }

      if (isset($data['no_po']) &&  $data['no_po'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="tph.no_po='".$data['no_po']."'";
      }
      $query = $this->db->query("SELECT tpd.KODE_BARCODE, mb.NAMA_BARANG
                                FROM (inventory.transaksi_po_heading tph
                                INNER JOIN inventory.transaksi_po_detail tpd ON (
                                tph.NO_PO = tpd.NO_PO) AND (tph.KODE_PT = tpd.KODE_PT))
                                INNER JOIN inventory.master_barang mb ON (tpd.KODE_PT = mb.KODE_PT)
                                AND (tpd.KODE_BARCODE = mb.KODE_BARCODE) ".$where);

      return $query->result() ;
  }















  //pragma mark report ppb
  public function get_list_ppb_data($data){
    $where = '';
    if (isset($data['kode_pt']) && $data['kode_pt'] != '') {
      $where = " AND kode_pt='".$data['kode_pt']."'";
    }

    if (isset($data['is_report']) &&  $data['is_report'] == '0') {
      $where = ' AND date(tgl_posting) IS NULL';
    }

    if (isset($data['open']) && $data['open'] != '') {
      $where .= " AND tgl_posting is null";
      $where .= " AND is_approved ='t'";
    }

    $query = $this->db->query("SELECT no_ppb,tgl_ppb,keterangan
                              FROM inventory.transaksi_ppb_heading WHERE 1=1 ".$where);
    return $query->result();
  }

  public function get_list_ppb_barcode($data){
    $data['no_ppb'] = str_replace('_','/',$data['no_ppb']);
    $where = '';
    if ($data['no_ppb'] != '' && $data['no_ppb'] != ':') {
      $where = " AND a.no_ppb='".$data['no_ppb']."'";
    }

    if ($data['tipe'] == '2') {
      if ($data['barcode'] != '' && $data['barcode'] != ':') {
        $where = " AND b.kode_barcode='".$data['barcode']."'";
      }else{
        $where = " AND b.kode_barcode='<NOT FOUND>'";
      }
    }


    $query = $this->db->query("SELECT b.kode_barcode,
                              c.nama_barang
                              FROM inventory.transaksi_ppb_heading a
                              INNER JOIN inventory.transaksi_ppb_detail b ON a.no_ppb = b.no_ppb AND a.kode_pt = b.kode_pt
                              INNER JOIN inventory.master_barang c ON b.kode_pt = c.kode_pt AND b.kode_barcode = c.kode_barcode
                              WHERE a.kode_pt='".$data['kode_pt']."'"
                              .$where.
                              "GROUP BY b.kode_barcode, c.nama_barang");
    return $query->result();
  }

  public function get_list_ppb_barang($data){
    $data['no_ppb'] = str_replace('_','/',$data['no_ppb']);
    $where = '';
    if ($data['no_ppb'] != '' && $data['no_ppb'] != ':') {
      $where = " AND a.no_ppb='".$data['no_ppb']."'";
    }

    if ($data['tipe'] == '2') {
      if ($data['barang'] != '' && $data['barang'] != ':') {
        $where = " AND b.kode_jenis='".$data['barang']."'";
      }else{
        $where = " AND b.kode_barcode='<NOT FOUND>'";
      }
    }

    $query = $this->db->query("SELECT b.kode_jenis,
                              c.nama_jenis
                              FROM inventory.transaksi_ppb_heading a
                              INNER JOIN inventory.transaksi_ppb_detail b ON a.no_ppb = b.no_ppb AND a.kode_pt = b.kode_pt
                              LEFT JOIN inventory.master_jenis_barang c ON b.kode_pt = c.kode_pt AND b.kode_jenis = c.kode_jenis
                              WHERE a.kode_pt='".$data['kode_pt']."'"
                              .$where.
                              "GROUP BY b.kode_jenis, c.nama_jenis");
    return $query->result();
  }


  //pragma mark report pr
  public function get_list_pr_data($data){
    $where = '';
    $select = '';
    if ($data['kode_pt'] != '') {
      $where = "WHERE kode_pt='".$data['kode_pt']."'";
    }

    if (isset($data['is_currency'])) {
      $select = ' distinct(mata_uang) ';
    }else{
      $select = ' no_pr,tgl_pr ';
    }

    $query = $this->db->query("SELECT ".$select."
                              FROM inventory.transaksi_pr_heading ".$where);
    return $query->result();
  }

  public function get_list_pr_barcode($data){
    $data['no_pr'] = str_replace('_','/',$data['no_pr']);
    $where = '';
    if ($data['no_pr'] != '' && $data['no_pr'] != ':') {
      $where = " AND a.no_pr='".$data['no_pr']."'";
    }

    if ($data['tipe'] == '2') {
      if ($data['barcode'] != '' && $data['barcode'] != ':') {
        $where = " AND b.kode_barcode='".$data['barcode']."'";
      }else{
        $where = " AND b.kode_barcode='<NOT FOUND>'";
      }
    }


    $query = $this->db->query("SELECT b.kode_barcode,
                              c.nama_barang
                              FROM inventory.transaksi_pr_heading a
                              INNER JOIN inventory.transaksi_pr_detail b ON a.no_pr = b.no_pr AND a.kode_pt = b.kode_pt
                              INNER JOIN inventory.master_barang c ON b.kode_pt = c.kode_pt AND b.kode_barcode = c.kode_barcode
                              WHERE a.kode_pt='".$data['kode_pt']."'"
                              .$where.
                              "GROUP BY b.kode_barcode, c.nama_barang");
    return $query->result();
  }

  public function get_list_pr_barang($data){
    $data['no_pr'] = str_replace('_','/',$data['no_pr']);
    $where = '';
    if ($data['no_pr'] != '' && $data['no_pr'] != ':') {
      $where = " AND a.no_pr='".$data['no_pr']."'";
    }

    if ($data['tipe'] == '2') {
      if ($data['barang'] != '' && $data['barang'] != ':') {
        $where = " AND b.kode_jenis='".$data['barang']."'";
      }else{
        $where = " AND b.kode_barcode='<NOT FOUND>'";
      }
    }

    $query = $this->db->query("SELECT b.kode_jenis,
                              c.nama_jenis
                              FROM inventory.transaksi_pr_heading a
                              INNER JOIN inventory.transaksi_pr_detail b ON a.no_pr = b.no_pr AND a.kode_pt = b.kode_pt
                              LEFT JOIN inventory.master_jenis_barang c ON b.kode_pt = c.kode_pt AND b.kode_jenis = c.kode_jenis
                              WHERE a.kode_pt='".$data['kode_pt']."'"
                              .$where.
                              "GROUP BY b.kode_jenis, c.nama_jenis");
    return $query->result();
  }


  //pragma mark report spb
  public function get_list_asset($data){
    $where = "";
    if (isset($data['dept']) && $data['dept'] != "") {
      $where = " AND dept = '".$data['dept']."'";
    }
 if (isset($data['kode_lokasi']) &&  $data['kode_lokasi'] != ""){
       $where .= " and kode_jenis = '".$data['kode_lokasi'][0]."'";
      }

    $query = $this->db->query("SELECT kode_barcode,kode_jenis,kode_barang,nama_barang
                              FROM inventory.master_barang_asset WHERE kode_pt = '".$data['kode_pt']."'".$where);
    return $query->result();
  }
  public function get_list_asset2($data){
    $where = "";

 if (isset($data['kode_lokasi']) &&  $data['kode_lokasi'] != ""){
       $where .= " and kode_jenis = '".$data['kode_lokasi'][0]."'";
      }
    $query = $this->db->query("SELECT kode_barcode,kode_jenis,kode_barang,nama_barang
                              FROM inventory.master_barang_asset WHERE kode_pt = '".$data['kode_pt']."'".$where);
    return $query->result();
  }

  public function get_list_spb_data($data){
    $where = '';
    $to_select = '';
    $to_join = '';
    if ($data['kode_pt'] != '') {
      $where = "WHERE tfh.kode_pt='".$data['kode_pt']."'";
    }else{
      $to_select = ",tfd.lokasi ";
      $to_join = " INNER JOIN inventory.transaksi_fpb_detail tfd ON tfh.kode_pt = tfd.kode_pt AND tfh.no_fpb = tfd.no_fpb ";
    }

    $query = $this->db->query("SELECT tfh.no_fpb,date(tfh.tgl_fpb) as tgl_fpb,mb.nama ".$to_select.
                              "FROM inventory.transaksi_fpb_heading tfh
                              ".$to_join.
                              "INNER JOIN payroll.master_biodata mb ON tfh.npk_pemohon = mb.no_npk
                              ".$where);
    return $query->result();
  }

  public function get_list_fpb_barcode($data){
    $data['no_fpb'] = str_replace('_','/',$data['no_fpb']);
    $where = '';
    if ($data['no_fpb'] == '' && $data['no_fpb'] != ':') {
      $where = " AND a.no_fpb='".$data['no_fpb']."'";
    }

    if ($data['tipe'] == '2') {
      if ($data['barcode'] != '' && $data['barcode'] != ':') {
        $where = " AND b.kode_barcode='".$data['barcode']."'";
      }else{
        $where = " AND b.kode_barcode='<NOT FOUND>'";
      }
    }


    $query = $this->db->query("SELECT b.kode_barcode,
                              c.nama_barang
                              FROM inventory.transaksi_fpb_heading a
                              INNER JOIN inventory.transaksi_fpb_detail b ON a.no_fpb = b.no_fpb AND a.kode_pt = b.kode_pt
                              INNER JOIN inventory.master_barang c ON b.kode_pt = c.kode_pt AND b.kode_barcode = c.kode_barcode
                              WHERE a.kode_pt='".$data['kode_pt']."'"
                              .$where.
                              "GROUP BY b.kode_barcode, c.nama_barang");
    return $query->result();
  }

  public function get_list_fpb_barang($data){
    $data['no_fpb'] = str_replace('_','/',$data['no_fpb']);
    $where = '';
    if ($data['no_fpb'] == '' && $data['no_fpb'] != ':') {
      $where = " AND a.no_fpb='".$data['no_fpb']."'";
    }

    if ($data['tipe'] == '2') {
      if ($data['barang'] != '' && $data['barang'] != ':') {
        $where = " AND b.kode_jenis='".$data['barang']."'";
      }else{
        $where = " AND b.kode_barcode='<NOT FOUND>'";
      }
    }

    $query = $this->db->query("SELECT b.kode_jenis,
                              c.nama_jenis
                              FROM inventory.transaksi_fpb_heading a
                              INNER JOIN inventory.transaksi_fpb_detail b ON a.no_fpb = b.no_fpb AND a.kode_pt = b.kode_pt
                              LEFT JOIN inventory.master_jenis_barang c ON b.kode_pt = c.kode_pt AND b.kode_jenis = c.kode_jenis
                              WHERE a.kode_pt='".$data['kode_pt']."'"
                              .$where.
                              "GROUP BY b.kode_jenis, c.nama_jenis");
    return $query->result();
  }


    //pragma mark report pr
  public function get_list_pemutihan_data($data){
    $where = '';
    if ($data['kode_pt'] != '') {
      $where = "WHERE kode_pt='".$data['kode_pt']."'";
    }

    $query = $this->db->query("SELECT no_ba,date(tgl_ba) as tgl_ba
                              FROM inventory.transaksi_pemutihan_heading ".$where);
    return $query->result();
  }

  public function get_list_pemutihan_barcode($data){
    $data['no_ba'] = str_replace('_','/',$data['no_ba']);
    $where = '';
    if ($data['no_ba'] == '' && $data['no_ba'] != ':') {
      $where = " AND a.no_ba='".$data['no_ba']."'";
    }

    if ($data['tipe'] == '2') {
      if ($data['barcode'] != '' && $data['barcode'] != ':') {
        $where = " AND b.kode_barcode='".$data['barcode']."'";
      }else{
        $where = " AND b.kode_barcode='<NOT FOUND>'";
      }
    }


    $query = $this->db->query("SELECT b.kode_barcode,
                              c.nama_barang
                              FROM inventory.transaksi_pemutihan_heading a
                              INNER JOIN inventory.transaksi_pemutihan_detail b ON a.no_ba = b.no_ba AND a.kode_pt = b.kode_pt
                              INNER JOIN inventory.master_barang c ON b.kode_pt = c.kode_pt AND b.kode_barcode = c.kode_barcode
                              WHERE a.kode_pt='".$data['kode_pt']."'"
                              .$where.
                              "GROUP BY b.kode_barcode, c.nama_barang");
    return $query->result();
  }

  public function get_list_pemutihan_barang($data){
    $data['no_ba'] = str_replace('_','/',$data['no_ba']);
    $where = '';
    if ($data['no_ba'] == '' && $data['no_ba'] != ':') {
      $where = " AND a.no_ba='".$data['no_ba']."'";
    }

    if ($data['tipe'] == '2') {
      if ($data['barang'] != '' && $data['barang'] != ':') {
        $where = " AND b.kode_jenis='".$data['barang']."'";
      }else{
        $where = " AND b.kode_barcode='<NOT FOUND>'";
      }
    }

    $query = $this->db->query("SELECT b.kode_jenis,
                              c.nama_jenis
                              FROM inventory.transaksi_pemutihan_heading a
                              INNER JOIN inventory.transaksi_pemutihan_detail b ON a.no_ba = b.no_ba AND a.kode_pt = b.kode_pt
                              LEFT JOIN inventory.master_jenis_barang c ON b.kode_pt = c.kode_pt AND b.kode_jenis = c.kode_jenis
                              WHERE a.kode_pt='".$data['kode_pt']."'"
                              .$where.
                              "GROUP BY b.kode_jenis, c.nama_jenis");
    return $query->result();
  }

  public function get_jenis_po($data){
      $where="";
      if (isset($data['kode_pt']) &&  $data['kode_pt'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="tph.kode_pt='".$data['kode_pt']."'";
     }
     if (isset($data['no_pr']) &&  $data['no_pr'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="tph.no_pr='".$data['no_pr']."'";
     }

     if (isset($data['no_po']) &&  $data['no_po'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="tph.no_po='".$data['no_po']."'";
     }
    $query = $this->db->query("SELECT TPD.KODE_JENIS, MJB.NAMA_JENIS
                                FROM (INVENTORY.TRANSAKSI_PO_HEADING TPH
                                INNER JOIN INVENTORY.TRANSAKSI_PO_DETAIL TPD ON
                                (TPH.KODE_PT = TPD.KODE_PT) AND (TPH.NO_PO = TPD.NO_PO))
                                INNER JOIN INVENTORY.MASTER_JENIS_BARANG MJB
                                ON (TPD.KODE_JENIS = MJB.KODE_JENIS) AND (TPD.KODE_PT = MJB.KODE_PT)
                                ".$where."
                                GROUP BY TPD.KODE_JENIS, MJB.NAMA_JENIS");

    return $query->result() ;
  }

  public function get_barang_ttg($data){
      $where="";
      if (isset($data['kode_pt']) &&  $data['kode_pt'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="tth.kode_pt='".$data['kode_pt']."'";
     }
     if (isset($data['no_po']) &&  $data['no_po'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="tth.no_po='".$data['no_po']."'";
     }

     if (isset($data['no_ttg']) &&  $data['no_ttg'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="tth.no_ttg='".$data['no_ttg']."'";
     }
    $query = $this->db->query("SELECT ttd.KODE_BARCODE, mb.NAMA_BARANG
                                FROM (inventory.transaksi_ttg_heading tth
                                INNER JOIN inventory.transaksi_ttg_detail ttd ON (
                                tth.NO_ttg = ttd.NO_ttg) AND (tth.KODE_PT = ttd.KODE_PT))
                                INNER JOIN inventory.master_barang mb ON (ttd.KODE_PT = mb.KODE_PT)
                                AND (ttd.KODE_BARCODE = mb.KODE_BARCODE) ".$where);

    return $query->result() ;
  }

  public function get_jenis_ttg($data){
      $where="";
      if (isset($data['kode_pt']) &&  $data['kode_pt'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="TTH.kode_pt='".$data['kode_pt']."'";
     }
     if (isset($data['no_po']) &&  $data['no_po'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="TTH.no_po='".$data['no_po']."'";
     }

     if (isset($data['no_ttg']) &&  $data['no_ttg'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="TTH.no_ttg='".$data['no_ttg']."'";
     }
    $query = $this->db->query("SELECT TTD.KODE_JENIS, MJB.NAMA_JENIS
                                FROM (INVENTORY.TRANSAKSI_TTG_HEADING TTH
                                INNER JOIN INVENTORY.TRANSAKSI_TTG_DETAIL TTD ON
                                (TTH.KODE_PT = TTD.KODE_PT) AND (TTH.NO_ttg = TTD.NO_ttg))
                                INNER JOIN INVENTORY.MASTER_JENIS_BARANG MJB
                                ON (TTD.KODE_JENIS = MJB.KODE_JENIS) AND (TTD.KODE_PT = MJB.KODE_PT)
                                ".$where."
                                GROUP BY TTD.KODE_JENIS, MJB.NAMA_JENIS");

    return $query->result() ;
  }

  public function get_skb_heading($data){
    $no_skb = str_replace('_','/',$data['no_skb']);
    $query = $this->db->query("SELECT a.*,b.nama as nama_penerima
                              FROM inventory.transaksi_fkb_heading  a
                              left join payroll.master_biodata b on a.npk_penerima=b.no_npk
                              WHERE no_fkb = '".$no_skb."'");

    return $query->result();
  }

  public function get_barang_skb($data){
      $where="";
      if (isset($data['kode_pt']) &&  $data['kode_pt'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="tfh.kode_pt='".$data['kode_pt']."'";
     }
     if (isset($data['no_skb']) &&  $data['no_skb'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="tfh.no_fkb='".$data['no_skb']."'";
     }

     if (isset($data['no_spb']) &&  $data['no_spb'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="tfh.no_fpb='".$data['no_spb']."'";
     }
    $query = $this->db->query("SELECT tfd.KODE_BARCODE, mb.NAMA_BARANG
                                FROM (inventory.transaksi_fkb_heading tfh
                                INNER JOIN inventory.transaksi_fkb_detail tfd ON (
                                tfh.NO_FKB = tfd.NO_FKB) AND (tfh.KODE_PT = tfd.KODE_PT))
                                INNER JOIN inventory.master_barang mb ON (tfd.KODE_PT = mb.KODE_PT)
                                AND (tfd.KODE_BARCODE = mb.KODE_BARCODE) ".$where." group by tfd.KODE_BARCODE, mb.NAMA_BARANG");

    return $query->result() ;
  }

  public function get_jenis_skb($data){
      $where="";
      if (isset($data['kode_pt']) &&  $data['kode_pt'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="TFH.kode_pt='".$data['kode_pt']."'";
     }
     if (isset($data['no_skb']) &&  $data['no_skb'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="TFH.no_fkb='".$data['no_skb']."'";
     }

     if (isset($data['no_spb']) &&  $data['no_spb'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="TFH.no_fpb='".$data['no_spb']."'";
     }
    $query = $this->db->query("SELECT TFD.KODE_JENIS, MJB.NAMA_JENIS
                                FROM (INVENTORY.TRANSAKSI_FKB_HEADING TFH
                                INNER JOIN INVENTORY.TRANSAKSI_FKB_DETAIL TFD ON
                                (TFH.KODE_PT = TFD.KODE_PT) AND (TFH.NO_FKB = TFD.NO_FKB))
                                INNER JOIN INVENTORY.MASTER_JENIS_BARANG MJB
                                ON (TFD.KODE_JENIS = MJB.KODE_JENIS) AND (TFD.KODE_PT = MJB.KODE_PT)
                                ".$where."
                                GROUP BY TFD.KODE_JENIS, MJB.NAMA_JENIS");

    return $query->result() ;
  }

   public function hitung_stock_opname($kode,$kode_pt,$periode_awal,$periode_akhir,$tgl_opname=''){

    $return['jumlah_so']   = 0;
    $return['harga_so']  = 0;
    $return['jumlah_ttg']  = 0;
    $return['harga_ttg'] = 0;
    $return['jumlah_skb']  = 0;
    $return['harga_skb'] = 0;

  if($tgl_opname ==''){
    $tgl_opname = $periode_awal;
  }
    //if sudah stock opname
    if($periode_awal !=''){
      $query = $this->db->query("select a.stok_akhir as jumlah_so,a.harga_pokok as harga_so
                               from inventory.master_barang_stock_opname a
                               where trim(a.kode_barcode)='".trim($kode)."'
                               and a.kode_pt='".$kode_pt."'
                               and a.tgl_opname = '".$tgl_opname."'");
      $row = $query->result();
      if ($row){
        $return['jumlah_so']  = $row[0]->jumlah_so;
        $return['harga_so'] = $row[0]->harga_so;
      }

  $samadengan="";
      if (($periode_awal == $periode_akhir) || ($tgl_opname !=$periode_awal)){
          $samadengan = "=";
      }
      $wherettg = "c.tgl_ttg >".$samadengan." '".$periode_awal."' and c.tgl_ttg <= '".$periode_akhir."'";
      $wherejual = " f.tgl_fkb >".$samadengan." '".$periode_awal."' and f.tgl_fkb <= '".$periode_akhir."'";
      $whereputih = " f.tgl_ba >".$samadengan." '".$periode_awal."' and f.tgl_ba <= '".$periode_akhir."'";
    }else{
      $query = $this->db->query("select coalesce(a.stok_awal,0) as jumlah_so,coalesce(a.harga_pokok,0) as harga_so
                               from inventory.master_barang a
                               where trim(a.kode_barcode)='".trim($kode)."'
                               and a.kode_pt='".$kode_pt."'");
      $row = $query->result();
      if ($row){
        $return['jumlah_so']  = $row[0]->jumlah_so;
        $return['harga_so'] = $row[0]->harga_so;
      }
      $wherettg = "c.tgl_ttg <= '".$periode_akhir."'";
      $wherejual = "f.tgl_fkb <= '".$periode_akhir."'";
      $whereputih =  "f.tgl_ba <= '".$periode_akhir."'";
    }




    $query2 = $this->db->query("select b.kode_barcode,d.satuan as satuan_master,b.satuan as satuan_trans,b.jumlah as jumlah_ttg ,b.harga_satuan as harga_satuan
                               from inventory.transaksi_ttg_detail b
                               left join inventory.transaksi_ttg_heading c on b.no_ttg=c.no_ttg
                               left join inventory.transaksi_po_heading e on c.no_po=e.no_po
                               left join inventory.transaksi_pr_heading h on e.no_pr=h.no_pr
                               left join inventory.master_barang d on b.kode_barcode=d.kode_barcode and b.kode_pt=d.kode_pt  and b.kode_jenis=d.kode_jenis
                               where (h.jenis_pr='1' or c.jenis_ttg <> '1') and
                               ".$wherettg."
                               and trim(b.kode_barcode)='".trim($kode)."'
                               and b.kode_pt='".$kode_pt."'");
    $jumlah_ttg=0;
    $harga_ttg=0;
    if($query2->num_rows() > 0){
      $row2 = $query2->result();
      foreach ($row2 as $data) {
        $satuan_master_ttg = strtoupper($data->satuan_master);
        $satuan_trans_ttg = strtoupper($data->satuan_trans);

        //cek konversi satuan
        if($satuan_master_ttg == $satuan_trans_ttg ){
          $jumlah_ttg += $data->jumlah_ttg;
          $harga_ttg += floatval($data->jumlah_ttg) * floatval($data->harga_satuan);
        }else{

          $konv = $this->konversi_satuan($satuan_master_ttg,$satuan_trans_ttg,$data->jumlah_ttg,$data->harga_satuan);
          $jumlah_ttg += $konv['jumlah'];
          $harga_ttg += $konv['harga'];
        }

        //end cek kon versi satuan
      }
      $return['jumlah_ttg'] = $jumlah_ttg;
      $return['harga_ttg'] = $harga_ttg;
    }else{
      $return['jumlah_ttg'] = 0;
      $return['harga_ttg'] = 0;
    }

    $query3  = $this->db->query("select g.kode_barcode,i.satuan as satuan_master,g.satuan as satuan_trans, g.jumlah as jumlah_skb ,g.harga_satuan as harga_satuan
                              from inventory.transaksi_fkb_heading f
                              left join inventory.transaksi_fkb_detail g on f.no_fkb=g.no_fkb
                              left join inventory.transaksi_fpb_heading h on h.no_fpb=f.no_fpb
                              left join inventory.master_barang i on g.kode_barcode=i.kode_barcode and f.kode_pt=i.kode_pt and g.kode_jenis=i.kode_jenis
                              where 1=1 and
                             ".$wherejual."
                              and trim(g.kode_barcode)='".trim($kode)."'
                              and f.kode_pt='".$kode_pt."'");

    $jumlah_skb=0;
    $harga_skb=0;
    $row3 = $query3->result();
    if($query3->num_rows() > 0){
      $row3 = $query3->result();
      foreach ($row3 as $data2) {
        $satuan_master_skb = strtoupper($data2->satuan_master);
        $satuan_trans_skb = strtoupper($data2->satuan_trans);

        //cek konversi satuan
        if($satuan_master_skb == $satuan_trans_skb ){
          $jumlah_skb += $data2->jumlah_skb;
          $harga_skb += floatval($data2->jumlah_skb) * floatval($data2->harga_satuan);
        }else{
          $konv1 = $this->konversi_satuan($satuan_master_skb,$satuan_trans_skb,$data2->jumlah_skb,$data2->harga_satuan);
          $jumlah_skb += $konv1['jumlah'];
          $harga_skb += $konv1['harga'];
        }
        //end cek kon versi satuan
      }
      $return['jumlah_skb'] = $jumlah_skb;
      $return['harga_skb'] = $harga_skb;
    }else{
      $return['jumlah_skb'] = 0;
      $return['harga_skb'] = 0;
    }

    $query4  = $this->db->query("select sum(g.jumlah) as jumlah_putih ,sum(g.harga_total) as harga_putih
                              from inventory.transaksi_pemutihan_heading f, inventory.transaksi_pemutihan_detail g
                              where f.no_ba=g.no_ba and
                             ".$whereputih."
                              and trim(g.kode_barcode)='".trim($kode)."'
                              and f.kode_pt='".$kode_pt."'
                              group by g.kode_barcode,f.kode_pt");
    $row4 = $query4->result();
    if ($row4){
       $return['jumlah_putih'] = $row4[0]->jumlah_putih;
       $return['harga_putih'] = $row4[0]->harga_putih;
    }else{
       $return['jumlah_putih'] = 0;
       $return['harga_putih'] = 0;
    }



    /*$query = $this->db->query("select a.kode_pt,a.kode_barcode,a.stok_akhir as jumlah_so,a.harga_pokok as harga_so,
                              d.jumlah as jumlah_ttg,d.harga as harga_ttg,
                              e.jumlah as jumlah_skb ,e.harga as harga_skb
                              from inventory.master_barang_stock_opname a

                              full outer join
                              (select sum(b.jumlah) as jumlah ,sum(b.total_harga) as harga,b.kode_barcode,b.kode_pt
                               from inventory.transaksi_ttg_detail b, inventory.transaksi_ttg_heading c
                              where b.no_ttg=c.no_ttg and c.tgl_ttg between '".$periode_awal."' and '".$periode_akhir."' group by b.kode_barcode,b.kode_pt) d
                              on d.kode_barcode=a.kode_barcode and d.kode_pt=a.kode_pt

                              full outer join
                              (select sum(f.jumlah) as jumlah ,sum(f.total_harga) as harga,f.kode_barcode,f.kode_pt
                              from inventory.transaksi_fkb_detail f, inventory.transaksi_fkb_heading g
                              where f.no_fkb=g.no_fkb and g.tgl_fkb between '".$periode_awal."' and '".$periode_akhir."' group by f.kode_barcode,f.kode_pt) e
                              on e.kode_barcode=a.kode_barcode and e.kode_pt=a.kode_pt

                              where a.kode_barcode='".$kode."' or d.kode_barcode='".$kode."' or e.kode_barcode='".$kode."'
                              and a.kode_pt='".$kode_pt."'
                              and a.tgl_opname = '".$periode_awal."'
                              ");*/
    return $return;
  }

   //pragma mark stack opname
  public function model_periode_opname($data){
    $query = $this->db->query("SELECT to_char(TGL_OPNAME,'DD/MM/YYYY') as TGL_OPNAME
                              FROM inventory.master_barang_stock_opname
                              WHERE KODE_PT = '".$data['site_id']."'
                              GROUP BY TGL_OPNAME
                              ORDER BY DATE(TGL_OPNAME)");
    return $query->result();
    }

    public function cek_opname($data){
      $query = $this->db->query("select tgl_opname from inventory.master_barang_stock_opname
                                 where tgl_opname='".$data['periode_akhir']."' and dept='".$data['dept']."' and kode_pt='".$data['kode_pt']."'");
      return $query->result();
    }

    public function cek_opname_last($data){
      $query = $this->db->query("select to_char(tgl_opname,'DD/MM/YYYY') as tgl_opname from inventory.master_barang_stock_opname
                                 where dept='".$data['dept']."' and kode_pt='".$data['kode_pt']."' order by date(tgl_opname) desc");
      return $query->result();
    }

    public function cek_closed_opname($data){
      $query = $this->db->query("select tgl_opname from inventory.master_barang_stock_opname
                                 where tgl_opname='".$data['tgl_opname']."' and dept='".$data['dept']."' and kode_pt='".$data['kode_pt']."' and flag <> '2'");
      return $query->num_rows();
    }

    public function proses_so($data){
      $this->db->trans_start();
      $where="";
      $where2="";

      if (isset($data['kode_pt']) &&  $data['kode_pt'] != ""){
        // if (strlen($where) == 0){
        //   $where .=' where ';
        // }else{
        //   $where .=' and ';
        // }
        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }

      if (isset($data['barcode']) &&  $data['barcode'] != "" &&  $data['barcode'] != "kosong"){
        // if (strlen($where) == 0){
        //   $where .=' where ';
        // }else{
        //   $where .=' and ';
        // }
        $where .=" and a.kode_barcode='".$data['barcode']."'";

      }

      if (isset($data['dept']) &&  $data['dept'] != ""){
        // if (strlen($where) == 0){
        //   $where .=' where ';
        // }else{
        //   $where .=' and ';
        // }
        $where .=" and a.dept='".$data['dept']."'";
      }

      $now= date('d/m/Y');
      $tgl_opname = $data['tgl_opname'];
      $periode_awal=$data['periode_awal'];

      for ($i=1; $i <= 2 ; $i++) {
          //sudah ada opname
          if ($tgl_opname != '' ){

            $field = "coalesce(x.stok_akhir,0) as jumlah_so,
                                        case when coalesce(x.harga_pokok,0) = '0' then
                                            a.harga_pokok
                                        else
                                            coalesce(x.harga_pokok,0)
                                        end as harga_so";
            $join = "left join inventory.master_barang_stock_opname x on a.kode_pt=x.kode_pt and a.kode_barcode=x.kode_barcode  and x.tgl_opname='".$tgl_opname."'";

          }else{
            $field = "coalesce(a.stok_awal,0) as jumlah_so,
                                        a.harga_pokok as harga_so";
            $join="";
            //belum ada opname
            //$periode_awal='';
          }
          $periode_akhir=$data['periode_akhir'];
          //update yang bernilai null
          $this->db->query("update inventory.master_barang set stok_akhir=0 where stok_akhir is null");
          $this->db->query("update inventory.master_barang set harga_pokok=0 where harga_pokok is null");

          $tgl_opname = str_replace('\'', '', $tgl_opname);
          $samadengan = "";
          if (($periode_awal == $periode_akhir) || ( $tgl_opname !=$periode_awal || $tgl_opname =="")){
            $samadengan = "=";
          }

          if($i=='1'){
            $periode_akhir=$periode_akhir;
            //mengantisipasi opname tanggal mundur, jadi di proses lg sampai tg sekarang
          }else{
            $periode_akhir=$now;
          }

          //stock opname barang
          $query = $this->db->query("select a.kode_pt,a.kode_barcode,a.nama_barang,a.satuan,a.kode_jenis, ".$field.",
                                        coalesce(d.jumlah,0) as jumlah_ttg,d.harga as harga_ttg
                                        ,coalesce(e.jumlah,0)  as jumlah_skb,e.harga as harga_skb,
                                        coalesce(f.jumlah,0) as jumlah_putih,f.harga as harga_putih

                                        from inventory.master_barang a
                                        ".$join."
                                        left join
                                            (select
                                                sum(case when (b.satuan = e.satuan)  then
                                                 b.jumlah
                                                else
                                                    case when f.nilai is not null then
                                                     case when (g.parent < f.parent) then
                                                              b.jumlah / f.nilai
                                                           else
                                                              b.jumlah * g.nilai
                                                           end
                                                     else
                                                       b.jumlah
                                                     end
                                                end) as jumlah,
                                                sum(case when (f.satuan = g.satuan) then
                                                     b.total_harga
                                                else
                                                    case when f.nilai is not null then
                                                     case when (g.parent < f.parent) then
                                                              (b.jumlah / f.nilai) * (b.harga_satuan * f.nilai)
                                                           else
                                                              (b.jumlah * g.nilai) * (b.harga_satuan / g.nilai)
                                                           end
                                                    else
                                                      b.total_harga
                                                    end
                                                end) as harga,
                                                trim(b.kode_barcode) as kode_barcode ,b.kode_pt
                                            from inventory.transaksi_ttg_detail b
                                            left join inventory.transaksi_ttg_heading c on b.no_ttg=c.no_ttg
                                            left join inventory.transaksi_po_heading d on c.no_po=d.no_po
                                            left join inventory.transaksi_pr_heading h on d.no_pr=h.no_pr
                                            left join inventory.master_barang e on e.kode_barcode=trim(b.kode_barcode) and b.kode_pt=e.kode_pt
                                            left join inventory.konversi_tabel f on e.satuan = f.satuan
                                            left join inventory.konversi_tabel g on b.satuan = g.satuan
                                            where (h.jenis_pr='1' or c.jenis_ttg <> '1') and
                                            c.tgl_ttg >".$samadengan." '".$periode_awal."'  and c.tgl_ttg <= '".$periode_akhir."'  group by b.kode_barcode,b.kode_pt ) d
                                            on d.kode_barcode=a.kode_barcode and d.kode_pt=a.kode_pt
                                        left join
                                        (select
                                            sum(case when (b.satuan = e.satuan) then
                                                 b.jumlah
                                                else
                            case when f.nilai is not null then
                                                     case when (g.parent < f.parent) then
                                                              b.jumlah / f.nilai
                                                           else
                                                              b.jumlah * g.nilai
                                                           end
                                                      else
                                                       b.jumlah
                                                     end
                                                end) as jumlah,
                                                sum(case when (f.satuan = g.satuan) then
                                                     b.total_harga
                                                else
                                                     case when (g.parent < f.parent) then
                                                              (b.jumlah / f.nilai) * (b.harga_satuan * f.nilai)
                                                           else
                                                              (b.jumlah * g.nilai) * (b.harga_satuan / g.nilai)
                                                           end
                                                end) as harga,
                                            b.kode_barcode,b.kode_pt
                                        from inventory.transaksi_fkb_detail b
                                        left join  inventory.transaksi_fkb_heading c on b.no_fkb = c.no_fkb
                                        left join inventory.master_barang e on e.kode_barcode=b.kode_barcode and b.kode_pt=e.kode_pt
                                        left join inventory.konversi_tabel f on e.satuan = f.satuan
                                        left join inventory.konversi_tabel g on b.satuan = g.satuan
                                        where
                                        c.tgl_fkb >".$samadengan." '".$periode_awal."'  and c.tgl_fkb <= '".$periode_akhir."'  group by b.kode_barcode,b.kode_pt) e
                                        on e.kode_barcode=a.kode_barcode and e.kode_pt=a.kode_pt
                                           LEFT JOIN (SELECT Sum(b.jumlah )  AS jumlah,
                                                   Sum(b.harga_total) AS harga,
                                                   b.kode_barcode,
                                                   b.kode_pt
                                            FROM   inventory.transaksi_pemutihan_detail b
                                                   LEFT JOIN inventory.transaksi_pemutihan_heading c
                                                          ON b.no_ba = c.no_ba
                                            WHERE   c.tgl_ba >".$samadengan." '".$periode_awal."'  and c.tgl_ba <= '".$periode_akhir."'  group by b.kode_barcode,b.kode_pt) f
                                        ON f.kode_barcode = a.kode_barcode
                                           AND f.kode_pt = a.kode_pt
                                     where a.kode_pt='".$data['kode_pt']."'
                                      ".$where);
          foreach($query->result() as $row){
              $kode_barcode = $row->kode_barcode;
              $kode_pt      = $row->kode_pt;

              //$hso = $this->hitung_stock_opname($kode_barcode,$kode_pt,$periode_awal,$periode_akhir,$tgl_opname);

              //if ($hso){

                $stok_so   = $row->jumlah_so;
                $harga_so  = $row->harga_so;
                $stok_ttg  = $row->jumlah_ttg;
                $harga_ttg = $row->harga_ttg;
                $stok_skb  = $row->jumlah_skb;
                $harga_skb = $row->harga_skb;
                $stok_putih  = $row->jumlah_putih;
                $harga_putih = $row->harga_putih;
                $hargapokok_so = (int)$stok_so * (int)$harga_so;
                $hargapokok_ttg = (int)$harga_ttg;
                $sumStock = floatval($stok_so) + floatval($stok_ttg);
                if ($sumStock > 0 ){
                   $harga_pokok = round((floatval($hargapokok_so)+floatval($hargapokok_ttg)) / floatval($sumStock),0);
                   $harga_pokok = round($harga_pokok);
                   $setHPP = ", harga_pokok =".$harga_pokok;
                } else{
                   $setHPP="";
                }

                //hitung stock akhir
                $currentStock = floatval($sumStock) - floatval($stok_skb) - floatval($stok_putih);

              //update stock dan harga master barang
              $this->db->query("update inventory.master_barang set stok_akhir = ".$currentStock."
                                 ".$setHPP." where kode_barcode='".$kode_barcode."'
                                and kode_pt='".$kode_pt."'");
             // }
          }

          // jika opname sebenarnya
          if($i=='1'){
            //insert ke master barang stock opname
            $this->db->query("INSERT INTO inventory.master_barang_stock_opname
                            ( KODE_PT, TGL_OPNAME, DEPT, KODE_BARCODE, KODE_JENIS,
                             KODE_BARANG, NAMA_BARANG, SATUAN, STOK_AWAL, STOK_AKHIR,
                             HARGA_POKOK, STOCK_MIN, STOCK_MAX, STOK_OPNAME,FLAG,INSERT_DATE,TGL_AWAL )
                            SELECT a.KODE_PT, '".$data['periode_akhir']."', a.DEPT, a.KODE_BARCODE,
                             a.KODE_JENIS, a.KODE_BARANG, a.NAMA_BARANG, a.SATUAN,
                             a.STOK_AWAL, a.STOK_AKHIR, a.HARGA_POKOK, a.STOCK_MIN, a.STOCK_MAX, 0 ,1,now(),'".$periode_awal."'
                            FROM inventory.master_barang a
                            WHERE a.kode_pt = '".$data['kode_pt']."' AND a.dept='".$data['dept']."';
                              ");
          }

       }

      $this->db->trans_complete();
      if ($this->db->trans_status() === FALSE) {
          return false;
      }else{
         $this->master->log('Proses Stock Opname');
          return true;
      }
    }

    public function get_list_so($data){
    $where="";

    if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.kode_pt='".$data['kode_pt']."'";
    }

    if (isset($data['tgl_opname']) && $data['tgl_opname']!= ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.tgl_opname='".$data['tgl_opname']."'";
    }

    if (isset($data['dept']) && $data['dept']!= ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.dept='".$data['dept']."'";
    }

    if (isset($data['barcode']) && $data['barcode']!= ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.kode_barcode='".$data['barcode']."'";
    }

    if (isset($data['kode_jenis']) && $data['kode_jenis']!= ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="a.kode_jenis='".$data['kode_jenis']."'";
    }

    $query = $this->db->query("select a.kode_barang,a.kode_jenis,a.kode_barcode
                               ,a.nama_barang,a.satuan,coalesce(a.stok_akhir,0) as stok_akhir,coalesce(a.stok_opname,0) as stok_opname,a.flag,
                               coalesce(a.harga_pokok,0) as harga_pokok,a.kode_npk1,a.kode_npk2,b.nama as nama_npk1,c.nama as nama_npk2 from inventory.master_barang_stock_opname a
                               left join payroll.master_biodata b on a.kode_npk1 = b.no_npk
                               left join payroll.master_biodata c on a.kode_npk2 = c.no_npk ".$where ."
                               order by kode_barcode");
    return $query->result();
  }

  public function updateSO($data,&$status){
    $this->db->trans_start();

      $sql = $this->db->query("select * from inventory.master_barang_stock_opname where kode_pt='".$data['kode_pt']."' and dept='".$data['dept']."'
                               and tgl_opname='".$data['tgl_opname']."' and stok_akhir <> stok_opname");
      // if($sql->num_rows() >0){
      //   $status='not_match';
      //   return false;
      // }
      // $sync= $data['sync'];
      // if ($sync >= 0){
      //   $flag='1';
      //   $awal=$sync;
      //   $akhir=$sync;
      // }else{
      //   $flag='2';
      //   $awal=0;
      //   $akhir=count($dataDetail['kode_barcode']) - 1;
      // }

      // for ($i = $awal ; $i <= $akhir ; $i++  ){
      //   if ($dataDetail['kode_barcode'][$i] !== ''){
      //       $kode_barcode = $dataDetail['kode_barcode'][$i];
      //       $satuan = $dataDetail['satuan'][$i];
      //       $fisik = $this->tool_model->getAmount($dataDetail['fisik'][$i]);
      //       $stock = $this->tool_model->getAmount($dataDetail['stock'][$i]);
      //       $harga = $this->tool_model->getAmount($dataDetail['harga'][$i]);

            $no_transaksi = $data['kode_pt'].".".$data['tgl_opname'].".".$data['dept'];

            $this->db->query("update inventory.master_barang_stock_opname set flag='2',kode_npk1='".$data['no_npk1']."',kode_npk2='".$data['no_npk2']."',no_transaksi='".$no_transaksi."'
                               where kode_pt='".$data['kode_pt']."' and dept='".$data['dept']."'
                               and tgl_opname='".$data['tgl_opname']."'");

            $data['site'] = $data['kode_pt'];
            $data['modul'] = 'Stock Opname';
            $data['no_transaksi']  =$no_transaksi;

            $data['url_doc'] = 'inventory/cetak_so/?site_id='.$data['kode_pt'].'&dept='.$data['dept'].'&periode_opname='.$data['tgl_opname'].'&tipe=5';
            $data['table'] = 'inventory.master_barang_stock_opname';
            $data['field'] = 'no_transaksi';

            $tingkat=1;
            $this->db->query("delete from approval where no_transaksi='".$data['no_transaksi']."'");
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

      //       //update stock master barang

      //      // if ($sync < 0){
      //       // karena pas proses udh update master barang
      //         // if($fisik == $stock){
      //         //   $this->db->query("UPDATE inventory.master_barang
      //         //                   SET STOK_AKHIR ='".$fisik."', HARGA_POKOK = ".$harga.",
      //         //                   SATUAN = '".$satuan."'  where kode_pt='".$data['kode_pt']."'
      //         //                   and dept='".$data['dept']."' and kode_barcode='".$kode_barcode."'");
      //         //   }
      //         // $this->db->query("update inventory.master_barang_stock_opname set flag='2'
      //         //                   where tgl_opname='".$data['tgl_opname']."' and dept='".$data['dept']."'");
      //       //}

      //   }
      // }





    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('update fisik stock opname');
      return true;
    }
  }

  public function delete_detail_so($data){
    $where ="";

    // if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
    //   if (strlen($where) == 0){
    //     $where .=' where ';
    //   }else{
    //     $where .=' and ';
    //   }
    //   $where .="kode_pt='".$data['kode_pt']."'";
    // }

    if (isset($data['dept']) && $data['dept']!= ""){
      // if (strlen($where) == 0){
      //   $where .=' where ';
      // }else{
      //   $where .=' and ';
      // }
      $where .=" and dept='".$data['dept']."'";
    }

    // if (isset($data['tgl_opname']) && $data['tgl_opname']!= ""){
    //   if (strlen($where) == 0){
    //     $where .=' where ';
    //   }else{
    //     $where .=' and ';
    //   }
    //   $where .="";
    // }

    if (isset($data['kode_barcode']) && $data['kode_barcode']!= ""){
      // if (strlen($where) == 0){
      //   $where .=' where ';
      // }else{
      //   $where .=' and ';
      // }
      $where .=" and kode_barcode='".$data['kode_barcode']."'";
    }

    if (isset($data['kode_jenis']) && $data['kode_jenis']!= ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .="";
    }

    $this->db->trans_start();
    $this->db->query("delete from inventory.master_barang_stock_opname where kode_pt='".$data['kode_pt']."'  and tgl_opname='".$data['tgl_opname']."'".$where);
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('delete baris stock opname');
      return true;
    }
  }

  public function update_so_flag($data){
    $this->db->trans_start();
     $where ="";

    // if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
    //   if (strlen($where) == 0){
    //     $where .=' where ';
    //   }else{
    //     $where .=' and ';
    //   }
    //   $where .="kode_pt='".$data['kode_pt']."'";
    // }

    // if (isset($data['dept']) && $data['dept']!= ""){
    //   if (strlen($where) == 0){
    //     $where .=' where ';
    //   }else{
    //     $where .=' and ';
    //   }
    //   $where .="dept='".$data['dept']."'";
    // }

    // if (isset($data['tgl_opname']) && $data['tgl_opname']!= ""){
    //   if (strlen($where) == 0){
    //     $where .=' where ';
    //   }else{
    //     $where .=' and ';
    //   }
    //   $where .="tgl_opname='".$data['tgl_opname']."'";
    // }

    if (isset($data['kode_barcode']) && $data['kode_barcode']!= ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .=" and kode_barcode='".$data['kode_barcode']."'";
    }

    if (isset($data['kode_jenis']) && $data['kode_jenis']!= ""){
      if (strlen($where) == 0){
        $where .=' where ';
      }else{
        $where .=' and ';
      }
      $where .=" and kode_jenis='".$data['kode_jenis']."'";
    }
    $this->db->query("update inventory.master_barang_stock_opname set flag='1' where kode_pt='".$data['kode_pt']."' and dept='".$data['dept']."' and tgl_opname='".$data['tgl_opname']."' ".$where);

    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('Batal Simpan Stock Opname');
      return true;
    }
  }


  //pragma mark trans pr
  public function record_count_ppb($filter) {
    $where = "";
      if ($filter['search'] != ""){
        $where .= " AND (upper(b.kode_pt) like '%".$filter['search'] ."%'";
        $where .= " OR upper(a.no_ppb) like'%".$filter['search'] ."%')";
      }

      if ($filter['date'] == "") {
        $filter['date'] = date('Y-m-d');
      }

      $query =  $this->db->query("SELECT *
              FROM inventory.transaksi_ppb_heading a
              INNER JOIN accounting.tperusahaan b on a.kode_pt=b.kode_pt
              WHERE a.status='1' and id_posting = '".$this->session->userdata['logged_in']['npk']."'
              AND tgl_posting IS NULL ".$where);
      return $query->num_rows();
  }

  public function fetch_data_ppb($limit, $offset, $filter) {
    $where = "";
    if ($filter['search'] != ""){
      $where .= " AND (upper(b.kode_pt) like '%".$filter['search'] ."%'";
      $where .= " OR upper(a.no_ppb) like'%".$filter['search'] ."%')";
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
              a.no_ppb,
              to_char(a.tgl_ppb,'DD/MM/YYYY') as tgl_ppb,
              b.nama_pt
              FROM inventory.transaksi_ppb_heading a
              INNER JOIN accounting.tperusahaan b on a.kode_pt=b.kode_pt
              WHERE  a.status='1' and tgl_posting IS NULL ".$where.
              "ORDER BY no_ppb limit ".$limit." offset ".$offset);

    return $query->result() ;
  }

  public function model_last_ppb($param){
      $this->db->trans_start();
      $query = $this->db->query("SELECT (CASE WHEN (trim(substring(no_ppb from 5 for 3)) IS NULL OR trim(substring(no_ppb from 5 for 3)) = ' ')
                                THEN '0' ELSE trim(substring(no_ppb from 5 for 3)) END) AS no_akhir
                                FROM inventory.transaksi_ppb_heading
                                WHERE trim(substring(no_ppb from 11 for 5)) = '".$param['kode_pt']."'
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_ppb from 20 for 4)) IS NULL OR trim(substring(no_ppb from 20 for 4)) = '')
                                  THEN '0' ELSE trim(substring(no_ppb from 20 for 4))
                                  END) ,'0') as integer) = date_part('year', now())
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_ppb from 17 for 2)) IS NULL OR trim(substring(no_ppb from 17 for 2)) = '')
                                  THEN '0' ELSE trim(substring(no_ppb from 17 for 2))
                                  END) ,'0') as integer) = date_part('month', now())
                                AND trim(substring(no_ppb from 25 for 2)) = ( SELECT no_lokasi FROM accounting.tperusahaan where kode_pt = '".$param['kode_pt']."')
                                AND id_posting = '".$this->session->userdata['logged_in']['npk']."'
                                group by no_ppb
                                order by no_ppb desc limit 1");
      $this->db->trans_complete();
      return $query->result();
  }

  public function model_trans_ppb_heading($param){
    $param['no_ppb'] = str_replace('_','/',$param['no_ppb']);
    $query = $this->db->query("SELECT a.*,
                              mb1.nama as nama_request,
                              mb2.nama as nama_mng,
                              mb3.nama as nama_fc,
                              mb4.nama as nama_gm,
                              mb5.nama as nama_dir
                              FROM inventory.transaksi_ppb_heading a
                              LEFT JOIN payroll.master_biodata mb1 on a.npk_request = mb1.no_npk
                              LEFT JOIN payroll.master_biodata mb2 on a.npk_mng = mb2.no_npk
                              LEFT JOIN payroll.master_biodata mb3 on a.npk_fc = mb3.no_npk
                              LEFT JOIN payroll.master_biodata mb4 on a.npk_gm  = mb4.no_npk
                              LEFT JOIN payroll.master_biodata mb5 on a.npk_dir = mb5.no_npk
                              WHERE a.kode_pt = '".$param['site_id']."'
                              AND a.no_ppb = '".$param['no_ppb']."'");

    return $query->result() ;
  }

  public function model_trans_ppb_detail($param){
    $param['no_ppb'] = str_replace('_','/',$param['no_ppb']);
    $query = $this->db->query("SELECT a.*,b.jenis_ppb FROM inventory.transaksi_ppb_detail a
                               left join inventory.transaksi_ppb_heading b on a.kode_pt=b.kode_pt and a.no_ppb=b.no_ppb
                               WHERE a.kode_pt = '".$param['site_id']."'
                              AND a.no_ppb = '".$param['no_ppb']."'");

    return $query->result() ;
  }

  public function model_proses_ppb($data){
    $this->db->trans_start();
    $log_sql="";
    $query1 = $this->db->query("DELETE FROM inventory.transaksi_ppb_heading
                                WHERE kode_pt = ?
                                AND no_ppb = ?",
                                array($data['site'],
                                $data['kode_ppb']));
    $log_sql .= "<br>".$this->db->last_query();

    $query2 = $this->db->query("INSERT INTO inventory.transaksi_ppb_heading
                                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                                array(
                                $data['kode_pt'],
                                $data['kode_ppb'],
                                $data['tgl_transaksi'],
                                $data['kode_lokasi'],
                                $data['kode_dept'],
                                $data['keterangan'],
                                $data['kode_tipe'],
                                '2',
                                NULL,
                                $this->session->userdata['logged_in']['npk'],
                                '-',
                                $data['kode_npk5'],
                                $data['kode_npk4'],
                                $data['kode_npk3'],
                                $data['kode_npk2'],
                                $data['kode_npk1']));
    $log_sql .= "<br>".$this->db->last_query();
    $query3 = $this->db->query("DELETE FROM inventory.transaksi_ppb_detail
                                WHERE kode_pt = ?
                                AND no_ppb = ?",
                                array($data['kode_pt'],
                                $data['kode_ppb']));
    $log_sql .= "<br>".$this->db->last_query();
    for($i = 0; $i<count($data['kode_barcode']) ; $i++){

      $data['qty'][$i] = $this->tool_model->getAmount($data['qty'][$i]);
      $query4 = $this->db->query("INSERT INTO inventory.transaksi_ppb_detail
                                  VALUES (?,?,?,?,?,?,?,?,?)",
                                  array(
                                  $data['kode_pt'],
                                  $data['kode_ppb'],
                                  $data['kode_barcode'][$i],
                                  $data['kode_jenis'][$i],
                                  $data['kode_barang'][$i],
                                  $data['nama_barang'][$i],
                                  $data['nama_satuan'][$i],
                                  $data['qty'][$i],
                                  '2'));
      $log_sql .= "<br>".$this->db->last_query();
    }

 //insert authorisasi
    $data['site'] = $data['site'];
    $data['modul'] = 'Permohonan Pembelian Barang';
    $data['no_transaksi']  =$data['kode_ppb'];
    $data['url_doc'] = 'inventory/cetak_ppb/'.$data['site'].'/'.str_replace('/','_',$data['kode_ppb']);
    $data['table'] = 'inventory.transaksi_ppb_heading';
    $data['field'] = 'no_ppb';

    $tingkat=1;
    $this->db->query("delete from approval where no_transaksi='".$data['kode_ppb']."'");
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

    $container = $data['kode_ppb'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '.
    'insert : trans detail ppb | '.
    'data : '.$container;

    $this->master->log($string."<br>".$log_sql);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    }
  }

  public function model_insert_ppb($data,&$status){
    $this->db->trans_start();


    $query1 = $this->db->query("DELETE FROM inventory.transaksi_ppb_heading
                                WHERE kode_pt = ?
                                AND no_ppb = ?",
                                array($data['site'],
                                $data['kode_ppb']));

    $query2 = $this->db->query("INSERT INTO inventory.transaksi_ppb_heading
                                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                                array(
                                $data['kode_pt'],
                                $data['kode_ppb'],
                                $data['tgl_transaksi'],
                                $data['kode_lokasi'],
                                $data['kode_dept'],
                                $data['keterangan'],
                                $data['kode_tipe'],
                                '1',
                                NULL,
                                $this->session->userdata['logged_in']['npk'],
                                '-',
                                $data['kode_npk5'],
                                $data['kode_npk4'],
                                $data['kode_npk3'],
                                $data['kode_npk2'],
                                $data['kode_npk1']));

    for($i = 0; $i<count($data['kode_barcode']) ; $i++){
      $todelete = "";
      if ($data['kode_barcode'][$i] != $data['kode_hidden'][$i]) {
        $todelete = $data['kode_hidden'][$i];
      }else{
        $todelete = $data['kode_barcode'][$i];
      }

      $query3 = $this->db->query("DELETE FROM inventory.transaksi_ppb_detail
                                WHERE kode_pt = ?
                                AND no_ppb = ?
                                AND kode_barcode = ?",
                                array($data['kode_pt'],
                                $data['kode_ppb'],
                                $todelete));


      $data['qty'][$i] = $this->tool_model->getAmount($data['qty'][$i]);
      $query4 = $this->db->query("INSERT INTO inventory.transaksi_ppb_detail
                                  VALUES (?,?,?,?,?,?,?,?,?)",
                                  array(
                                  $data['kode_pt'],
                                  $data['kode_ppb'],
                                  $data['kode_barcode'][$i],
                                  $data['kode_jenis'][$i],
                                  $data['kode_barang'][$i],
                                  $data['nama_barang'][$i],
                                  $data['nama_satuan'][$i],
                                  $data['qty'][$i],
                                  '2'));
    }
     //insert authorisasi
    $data['site'] = $data['site'];
    $data['modul'] = 'Permohonan Pembelian Barang';
    $data['no_transaksi']  =$data['kode_ppb'];
    $data['url_doc'] = 'inventory/cetak_ppb/'.$data['site'].'/'.str_replace('/','_',$data['kode_ppb']);
    $data['table'] = 'inventory.transaksi_ppb_heading';
    $data['field'] = 'no_ppb';

    $tingkat=1;
    $this->db->query("delete from approval where no_transaksi='".$data['kode_ppb']."'");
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
    $container = $data['kode_ppb'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '.
    'insert : trans ppb | '.
    'data : '.$container;
    $this->master->log($string);

    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    }
  }

  public function model_update_ppb($param){
    //insert detail & header
    $this->db->trans_start();
    $query1 = $this->db->query("UPDATE inventory.transaksi_ppb_heading
                                SET flag = '1'
                                WHERE kode_pt = ?
                                AND no_ppb = ?",
                                array($param['kode_pt'],
                                $param['kode_ppb']));

    $query2 = $this->db->query("UPDATE inventory.transaksi_ppb_detail
                                SET flag = '1'
                                WHERE kode_pt = ?
                                AND no_ppb = ?",
                                array($param['kode_pt'],
                                $param['kode_ppb']));
    //delete approval
    $this->tool_model->delete_approval($param['kode_ppb']);
    //end delete approval
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '.
    'open key : trans ppb | '.
    'data : '.$param['kode_ppb'];

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    }
  }

  public function model_hapus_ppb($param,&$status){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode_hidden']) ; $i++){
      $query1 = $this->db->query("DELETE FROM inventory.transaksi_ppb_detail
                                  WHERE kode_pt = ?
                                  AND no_ppb = ?
                                  AND kode_barcode = ?",
                                  array($param['kode_pt'],
                                  $param['kode_ppb'],
                                  $param['kode_hidden'][$i]));

      $container = $param['kode_hidden'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '.
      'hapus : detail trans ppb '.$param['kode_ppb'].' | '.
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

  public function model_delete_ppb($param,&$status){
    $this->db->trans_start();

    $query1 = $this->db->query("DELETE FROM inventory.transaksi_ppb_heading
                                WHERE kode_pt = ?
                                AND no_ppb = ?",
                                array($param['kode_pt'],
                                $param['kode_ppb']));

    $query2 = $this->db->query("DELETE FROM inventory.transaksi_ppb_detail
                                WHERE kode_pt = ?
                                AND no_ppb = ?",
                                array($param['kode_pt'],
                                $param['kode_ppb']));

    $container = $param['kode_ppb'];
    $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '.
    'delete : detail trans ppb | '.
    'data : '.$container;
    $this->master->log($string);

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    }
  }

  /*pragma mark check opname*/
  public function max_tgl_opname($data){
      $where="";

      if (isset($data['site']) &&  $data['site'] != ""){
        $where .=" and kode_pt='".$data['site']."'";
      }

      if  (isset($data['kode_pt']) &&  $data['kode_pt'] != ""){
        $where .=" and kode_pt='".$data['kode_pt']."'";
      }

      $query = $this->db->query("select to_char(max(tgl_opname),'MM/DD/YYYY')  as max_opname from inventory.master_barang_stock_opname
                                 where 1=1 ".$where);
      return $query->result() ;
  }

  public function gambar_post_asset($data){
    $query = $this->db->query("update inventory.master_barang_asset set foto='".$data['foto']."'
                      where kode_pt='".$data['kode_pt']."' and kode_barcode='".$data['barcode']."' ");
    if($query){
      $this->master->log('Upload gambar asset');
      return true;
    }else{
      return false;
    }
  }

  /*pragma mark skb list*/
  public function model_skb_list($data){
    $query = $this->db->query("SELECT no_fkb
                              FROM inventory.transaksi_fkb_heading
                              WHERE kode_pt = '".$data['kode_pt']."'
                              AND tgl_posting IS NULL
                              ORDER BY no_fkb");
    return $query->result();
  }

  public function model_skb_list_for_pbr($data){
    $query = $this->db->query("SELECT no_fkb
                              FROM inventory.transaksi_fkb_heading
                              WHERE kode_pt = '".$data['kode_pt']."'
                              and is_approved='t'
                              ORDER BY no_fkb");
    return $query->result();
  }

  public function model_skb_detail_list($data){
    $query = $this->db->query("SELECT kode_barcode as kode_barang,
                              nama_barang,
                              jumlah,harga_satuan,
                              satuan ,lokasi
                              FROM inventory.transaksi_fkb_detail
                              WHERE kode_pt = '".$data['kode_pt']."'
                              AND no_fkb = '".$data['kode_skb']."'
                              ORDER BY kode_barcode");
    return $query->result();
  }

  public function posting_skb($data,$dataDetail,&$status,&$no_trans){
      $this->db->trans_start();
      $where="";
      if(isset($data['kode_pt']) && $data['kode_pt'] !=''){
        $where .="and  a.kode_pt='".$data['kode_pt']."'";
      }
      if(isset($data['no_skb']) && $data['no_skb'] !=''){
        $where .="and  a.no_fkb='".$data['no_skb']."'";
      }
      if(isset($data['sampaiTanggal']) && $data['sampaiTanggal'] !=''){

        $where .="and a.tgl_fkb <= '".$data['sampaiTanggal']."'";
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
      // foreach skb yang akan d posting, transaksi pada web saja bukan desktop
      $sql = $this->db->query("select a.total_harga ,a.tgl_posting,a.no_fkb,to_char(a.tgl_fkb,'DD/MM/YYYY') as tgl_skb,b.dept,b.beban,a.is_approved,a.sumber
                              from inventory.transaksi_fkb_heading a
                              left join inventory.transaksi_fpb_heading b on a.kode_pt=b.kode_pt and a.no_fpb=b.no_fpb
                              where a.flag='2' and a.tgl_fkb > '28/04/2017' and trim(a.id_posting) ~ '^\d+$'
                              ".$where);
      foreach($sql->result() as $row){
          if ($row->tgl_posting == '' || $row->tgl_posting == null){
            $is_approved = $row->is_approved;
            $sumber  = $row->sumber;

            //pengecekan apabila ada dokumen yang belum di approved
            // if($is_approved != 't'){
            //   $not_approved +=1;
            //   $no_trans .=$row->no_fkb."<br>";
            // }else if($not_approved == 0){
              $jumlah = $row->total_harga;
              //generate nomor jurnal
              $no_nj += $i;
              $no_jurnal = intval($query2->row('tahun')).'/'.str_pad(intval($query2->row('bulan')),'2','0',STR_PAD_LEFT).'/JT/'.$data['site'].'-'.str_pad($no_nj,'4','0',STR_PAD_LEFT).'.'.$this->session->userdata['logged_in']['ho_site'].'-'.$this->session->userdata['logged_in']['iduser'];
              $i++;

              if($sumber=='1'){
                $keterangan = "SKB Pinjaman Solar";
              }else{
                // seleksi apakah asset atau inventory
                if($row->beban == '1'){
                  $keterangan = "SKB Inventory";
                }else{
                  $keterangan = "SKB Asset";
                }
              }

              //insert jurnal memorial heading
              $this->db->query("insert into accounting.jurnal_memorial_heading
                          VALUES
                          ( '".$no_jurnal."',
                            '".$data['site']."',
                            '".$bulan."',
                            '".$tahun."',
                            '101',
                            '".$row->tgl_skb."' ,
                            '".$row->no_fkb."' ,
                            '".$keterangan."' ,
                            false,
                            ".$jumlah." ,
                            ".$jumlah.",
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


              //select detail barang FKb
              $sql2 = $this->db->query("select a.kode_barcode,a.kode_pt, 'D' AS status ,sum(a.total_harga) as total_harga ,a.lokasi,
                                        a.tm ,a.bulan_tanam,a.tahun_tanam,a.periode_panen,f.kode_perkiraan as kp_debit,a.kode_activity as ka_debit,e.kode_perkiraan as kp_kredit
                                        from inventory.transaksi_fkb_detail a
                                        left join inventory.transaksi_fkb_heading b on a.no_fkb=b.no_fkb
                                        left join inventory.transaksi_fpb_heading c on b.no_fpb=c.no_fpb
                                        left join inventory.master_barang d on a.kode_pt=d.kode_pt and a.kode_barcode=d.kode_barcode
                                        left join accounting.setup_kode_perkiraan e on a.kode_pt=e.kode_pt and d.kode_perkiraan=e.kode_perkiraan
                                        left join accounting.setup_kode_activity f on a.kode_pt=f.kode_pt and a.kode_activity=f.kode_activity
                                        where a.no_fkb='".$row->no_fkb."'
                                        group by a.kode_barcode,d.kode_perkiraan, a.kode_pt,a.lokasi,a.tm ,a.bulan_tanam,a.tahun_tanam,a.periode_panen,f.kode_perkiraan,a.kode_activity,e.kode_perkiraan");
              $total_kredit=0;
              $total_debit=0;
              $last_ka_d="";
              $last_tm_d="";
              $last_ka_k="";
              $last_tm_k="";
              foreach($sql2->result() as $row2){
                if ($row2->total_harga==''){
                  $row2->total_harga=0;
                }

                // insert debit jurnal

                  // seleksi apakah asset atau inventory
                  //dicomment belum ada VRA
                  //if ($row->beban ==  '1'){

                  //if internal
                  if($sumber =='1'){
                    if ($row2->kp_debit !=''){
                      $kode_perkiraan = $row2->kp_debit;
                      $kode_activity = $row2->ka_debit;
                    }else{
                      $status='empty_activity';
                      $no_trans=$row->no_fkb;
                      return false;
                    }

                    $tm_debit = $row2->tm;;
                    $bulan_tanam_debit = $row2->bulan_tanam;
                    $tahun_tanam_debit = $row2->tahun_tanam;
                    $periode_panen_debit = "'".$row2->periode_panen."'";
                  }else{
                    if ($row2->kp_debit !=''){
                      $kode_perkiraan = $row2->kp_debit;
                      $kode_activity = $row2->ka_debit;
                    }else{
                      $status='empty_activity';
                      $no_trans=$row->no_fkb;
                      return false;
                    }

                    $tm_debit = $row2->tm;;
                    $bulan_tanam_debit = $row2->bulan_tanam;
                    $tahun_tanam_debit = $row2->tahun_tanam;
                    $periode_panen_debit = "'".$row2->periode_panen."'";
                  }


                  // }else{
                  //   //ambil kode perkiraan untuk posisi debit asset
                  //   $qryx = $this->db->query("select kode_perkiraan,kode_activity,sts from accounting.setup_otomatis_jurnal
                  //                             where kode_pt='".$data['site']."' and kode_transaksi='009' and sts='D'");
                  //   if ($qryx->num_rows() > 0){
                  //     $rowx = $qryx->result();
                  //     $kode_perkiraan = $rowx[0]->kode_perkiraan;
                  //     $kode_activity = $rowx[0]->kode_activity;
                  //   }else{
                  //     $status='empty_auto_jurnal';
                  //     $no_trans="009";
                  //     return false;
                  //   }
                  //     $tm_debit = '';
                  //     $bulan_tanam_debit = '';
                  //     $tahun_tanam_debit = '';
                  //     $periode_panen_debit ="null";
                  // }

                  //insert jurnal memorial pada sisi Debit
                  $this->db->query("insert into accounting.jurnal_memorial_detail
                                    values
                                    ('".$data['site']."',
                                      '".$no_jurnal."',
                                      '101',
                                      '".$row2->lokasi."',
                                      '".$kode_perkiraan."',
                                      '".$kode_activity."',
                                      '".strtoupper($row2->status)."',

                                      '".$row2->total_harga."',
                                       '0',
                                      '-'
                                      ,false,
                                      now(),'2','".$tm_debit."','".$bulan_tanam_debit."','".$tahun_tanam_debit."',now(),".$periode_panen_debit.")");



                  //end insert debit jurnal

              // insert debit jurnal
              //dico
                // seleksi apakah asset atau inventory
         //         if ($row->beban ==  '1'){
                    $kode_kredit = '003';
                    $tm_kredit = $row2->tm;;
                    $bulan_tanam_kredit = $row2->bulan_tanam;
                    $tahun_tanam_kredit = $row2->tahun_tanam;
                    $periode_panen_kredit = "'".$row2->periode_panen."'";
                  // }else{
                  //   $kode_kredit = '009';
                  //   $tm_kredit = '';
                  //   $bulan_tanam_kredit = '';
                  //   $tahun_tanam_kredit = '';
                  //   $periode_panen_kredit ="null";
                  // }

              // ambil kode perkiraan kredit dari setting otomatis jurnal

                if ($row2->kp_kredit==''){
                  $sql3 = $this->db->query("select kode_perkiraan,kode_activity,sts from accounting.setup_otomatis_jurnal
                                            where kode_transaksi='".$kode_kredit."' and kode_pt='".$data['site']."' and sts='K'");
                  $row3 = $sql3->result();

                  $kode_kredit = $row3[0]->kode_perkiraan;
                  $akt_kredit = $row3[0]->kode_activity;
                }else{
                  $kode_kredit = $row2->kp_kredit;
                  $akt_kredit = '-';
                }
                if ($jumlah==''){
                    $jumlah=0;
                  }
                //insert jurnal memorial pada sisi Kredit
                $this->db->query("insert into accounting.jurnal_memorial_detail
                                  values
                                  ('".$data['site']."',
                                    '".$no_jurnal."',
                                    '101',
                                    '".$row2->lokasi."',
                                    '".$kode_kredit."',
                                    '".$akt_kredit."',
                                    'K',
                                    '0',
                                    '".$row2->total_harga."',

                                    '-'
                                    ,false,
                                    now(),'2','".$tm_kredit."','".$bulan_tanam_kredit."','".$tahun_tanam_kredit."',now(),".$periode_panen_kredit.")");
              //end insert debit jurnal
                }




          //     $dataPosting['kode_pt'] = $data['site'];
          //     $dataPosting['site'] = $data['site'];
          //     $dataPosting['no_jurnal'] = $no_jurnal;
          //     $dataPosting['bulan'] = $bulan;
          //     $dataPosting['tahun'] = $tahun;
          //      if($row->beban == '1'){
          //       $this->accounting_model->posting_jm($dataPosting,'');
          //     }

              $this->db->query("update inventory.transaksi_fkb_heading set tgl_posting=now() where no_fkb='".$row->no_fkb."'");
              $this->db->query("update approval set tgl_posting=now() where no_transaksi='".$row->no_fkb."'");
              $this->db->query("update inventory.transaksi_fkb_heading set  no_jurnal = '".$no_jurnal."' where no_fkb='".$row->no_fkb."'");
         //}
       }

      }

      //apabila ada dokumen yang belum di approved

      // if ($not_approved > 0 ){
      //   $status='waiting_approval';
      //   return false;
      // }

      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
         $this->master->log('Posting SKB');
        return true;
      }
  }

  public function posting_ttg($data,$dataDetail,&$status,&$no_trans){
      $this->db->trans_start();
      $where="";
      if(isset($data['kode_pt']) && $data['kode_pt'] !=''){
        $where .="and  a.kode_pt='".$data['kode_pt']."'";
      }
      if(isset($data['no_ttg']) && $data['no_ttg'] !=''){
        $where .="and  a.no_ttg='".$data['no_ttg']."'";
      }
      if(isset($data['sampaiTanggal']) && $data['sampaiTanggal'] !=''){

        $where .="and a.tgl_ttg <= '".$data['sampaiTanggal']."'";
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

      // foreach ttg yang akan d posting , transaksi pada web saja bukan desktop
      $sql = $this->db->query("select
                                    a.total_harga ,a.tgl_posting_hutang,a.no_ttg,
                                    to_char(a.tgl_ttg,'DD/MM/YYYY') as tgl_ttg,b.dept,
                                    a.is_approved,a.uang_muka,a.jenis_ttg,d.jenis_pr
                              from inventory.transaksi_ttg_heading a
                              left join inventory.transaksi_ttg_heading b on
                                   a.kode_pt=b.kode_pt and a.no_ttg=b.no_ttg
                              left join inventory.transaksi_po_heading c on b.kode_pt=c.kode_pt and b.no_po=c.no_po
                              left join inventory.transaksi_pr_heading d on d.kode_pt=c.kode_pt and d.no_pr=c.no_pr
                              where a.flag='2' and a.tgl_ttg > '28/04/2017' and trim(a.id_posting) ~ '^\d+$' and a.tgl_posting_hutang is null   ".$where);

      foreach($sql->result() as $row){
        $is_approved = $row->is_approved;
        $jenis_ttg = $row->jenis_ttg;
        $jenis_pr = $row->jenis_pr;
        // if($is_approved != 't'){
        //   $not_approved +=1;
        //   $no_trans .=$row->no_ttg."<br>";
        // }else if($not_approved == 0){
          $jumlah = $row->total_harga ;
          //generate nomor jurnal
          $no_nj += $i;
          $no_jurnal = intval($data['tahun']).'/'.str_pad(intval($data['bulan']),'2','0',STR_PAD_LEFT).'/JT/'.$data['site'].'-'.str_pad($no_nj,'4','0',STR_PAD_LEFT).'.'.$this->session->userdata['logged_in']['ho_site'].'-'.$this->session->userdata['logged_in']['iduser'];

          //$i++;
          //insert jurnal memorial heading
          $this->db->query("insert into accounting.jurnal_memorial_heading
                      VALUES
                      ( '".$no_jurnal."','".$data['site']."','".$data['bulan']."','".$data['tahun']."','101',now(),'".$row->no_ttg."' ,'Penerimaan Barang' , false,".$jumlah." , ".$jumlah.",
                        null,'".$this->session->userdata['logged_in']['npk']."',now(),'2','JT','1','-','-','-','-',now(),now(),'".$row->dept."',now(),'2')");


          // cek apakah inventory atau assset
          if($jenis_pr =='1'){
            $tableBarang = 'inventory.master_barang';
          }else{
            $tableBarang = 'inventory.master_barang_asset';
          }
          //EOF cek apakah inventory atau asset

          //select detail barang ttg, dengan pengecekan apakah ada kode perkiraan di master barang
          $sql2 = $this->db->query("select
                                        (CASE
                                          WHEN
                                            (c.kode_perkiraan = '' or c.kode_perkiraan is null or c.kode_perkiraan = 'null')
                                          THEN
                                            (select kode_perkiraan from accounting.setup_otomatis_jurnal where kode_pt='".$data['site']."' and kode_transaksi='004' and sts='D')
                                          ELSE
                                            c.kode_perkiraan
                                        END) AS kode_perkiraan,
                                        a.kode_pt,
                                        (CASE
                                          WHEN
                                            (c.kode_perkiraan = '' or c.kode_perkiraan is null )
                                          THEN
                                            (select kode_activity from accounting.setup_kode_activity
                                            where kode_pt=a.kode_pt and kode_perkiraan=(select kode_perkiraan from accounting.setup_otomatis_jurnal
                                            where kode_pt='".$data['site']."' and kode_transaksi='004' and sts='D') limit 1)
                                                ELSE (select kode_activity from accounting.setup_kode_activity where kode_pt=a.kode_pt and kode_perkiraan=c.kode_perkiraan limit 1)
                                        END) AS kode_activity,
                                        'D' AS status ,sum(coalesce(a.total_harga,0)) as  total_harga  ,f.beban,b.no_po,g.kode_barcode,g.lokasi,g.tm
                                  from inventory.transaksi_ttg_detail a
                                  left join inventory.transaksi_ttg_heading b on a.no_ttg=b.no_ttg
                                  left join (select kode_pt,kode_barcode,kode_perkiraan from ".$tableBarang." group by kode_pt,kode_barcode,kode_perkiraan) c on
                                            a.kode_pt=c.kode_pt and a.kode_barcode=c.kode_barcode
                                  left join accounting.setup_kode_perkiraan d on a.kode_pt=d.kode_pt and c.kode_perkiraan=d.kode_perkiraan
                                  left join inventory.transaksi_fkb_heading e on b.no_po=e.no_fkb
                                  left join inventory.transaksi_fpb_heading f on e.no_fpb=f.no_fpb
                                  left join inventory.transaksi_fkb_detail g on b.no_po=g.no_fkb and a.kode_barcode=g.kode_barcode and a.tm=g.tm and a.lokasi=g.lokasi

                                  where a.no_ttg='".$row->no_ttg."'
                                  group by c.kode_perkiraan, a.kode_pt,status,f.beban,b.no_po,g.kode_barcode,g.lokasi,g.tm");


          $total_debet=0;
          foreach($sql2->result() as $row2){
            //insert jurnal detail
            $total_harga = $row2->total_harga;
            $total_debet += $total_harga;


            //apabila ttg external
            if($jenis_ttg =='1'){
                $kode_perkiraan = $row2->kode_perkiraan;
                $kode_activity  = $row2->kode_activity;
                $status         = strtoupper($row2->status);
                if ($row2->kode_perkiraan ==''){
                  $status='empty_auto_jurnal';
                  $no_trans="004";
                  return false;
                }
                //insert jurnal memorial detail
                $this->db->query("insert into accounting.jurnal_memorial_detail
                            values
                            ('".$data['site']."','".$no_jurnal."','101','-','".$kode_perkiraan."',
                              '".$kode_activity."','".strtoupper($status)."','".$total_harga."',
                              '0','-',false,now(),'2','')");

                // EOF insert jurnal detail
            }
            //apabila ttg internal atau retur
            elseif ($jenis_ttg =='2'){
              $no_skb       = $row2->no_po;
              $lokasi       = $row2->lokasi;
              $tm           = $row2->tm;
              $kode_barcode = $row2->kode_barcode;

              $a = $this->db->query("select
                                          a.kode_activity,b.kode_perkiraan,c.nama_perkiraan,c.status,d.kode_perkiraan as perkiraan_master,f.status as status_master,
                                          a.kode_barcode,a.lokasi,a.tm,a.bulan_tanam,a.tahun_tanam,a.periode_panen
                                      from inventory.transaksi_fkb_detail a
                                      left join accounting.setup_kode_activity b on
                                          a.kode_activity=b.kode_activity and a.kode_pt=b.kode_pt
                                      left join accounting.setup_kode_perkiraan c on
                                          b.kode_perkiraan=c.kode_perkiraan and b.kode_pt=c.kode_pt
                                      left join (select kode_pt,kode_barcode,kode_perkiraan from inventory.master_barang group by kode_pt,kode_barcode,kode_perkiraan) d on
                                          a.kode_pt=d.kode_pt and a.kode_barcode=d.kode_barcode
                                      left join inventory.transaksi_fkb_heading e on a.no_fkb=e.no_fkb
                                      left join accounting.setup_kode_perkiraan f on
                                          d.kode_perkiraan=f.kode_perkiraan and d.kode_pt=f.kode_pt
                                      where
                                        a.no_fkb='".$no_skb."' and a.lokasi='".$lokasi."' and
                                        a.tm='".$tm."' and a.kode_barcode='".$kode_barcode."'");
              $rt = $a->result();




              // seleksi apakah asset atau inventory
              // dicomment karena blum ada VRA
              //if ($row2->beban ==  '1'){
                $kode_perkiraan = $rt[0]->kode_perkiraan;
                $kode_activity  = $rt[0]->kode_activity;
                $status         = strtoupper($rt[0]->status);
                $kode_jurnal    = '003';
                $tm             = $rt[0]->tm;
                $bulan_tanam    = $rt[0]->bulan_tanam;
                $tahun_tanam    = $rt[0]->bulan_tanam;
                $lokasi         = $rt[0]->lokasi;
                $kode_barcode   = $rt[0]->kode_barcode;
                $periode_panen  = "'".$rt[0]->periode_panen."'";
              // }

              // else{
              //   $qryx = $this->db->query("select kode_perkiraan,kode_activity,sts from accounting.setup_otomatis_jurnal
              //                                 where kode_pt='".$data['site']."' and kode_transaksi='009' and sts='D'");
              //   if ($qryx->num_rows() > 0){
              //     $rowx = $qryx->result();
              //     $kode_perkiraan = $rowx[0]->kode_perkiraan;
              //     $kode_activity  = $rowx[0]->kode_activity;
              //     $status         = strtoupper($rowx[0]->sts);
              //   }else{
              //     $status='empty_auto_jurnal';
              //     $no_trans="009";
              //     return false;
              //   }
              //   $kode_jurnal   = '009';
              //   $tm            = '';
              //   $bulan_tanam   = '';
              //   $tahun_tanam   = '';
              //   $lokasi        = '';
              //   $kode_barcode  = '';
              //   $periode_panen = "null";
              // }


              //dibalik karena retur
              if($status =='D'){
                $status        = 'K';
                $jumlah_debet  = 0;
                $jumlah_kredit = $total_harga;
              }else{
                $status ='D';
                $jumlah_debet  = $total_harga;
                $jumlah_kredit = 0;
              }

              //insert jurnal memorial detail
              $jm[0] = "insert into accounting.jurnal_memorial_detail
                                values
                                ('".$data['site']."','".$no_jurnal."','101','".$lokasi."','".$kode_perkiraan."','".$kode_activity."',
                                  '".strtoupper($status)."','".$jumlah_debet."','".$jumlah_kredit."','-',false,
                                  now(),'2','".$tm."','".$bulan_tanam."','".$tahun_tanam."',now(),".$periode_panen.")";
              $this->db->query($jm[0]);
              // EOF insert jurnal detail


            // ambil kode perkiraan kredit dari setting otomatis jurnal

              if (trim($rt[0]->perkiraan_master) =='null' || $rt[0]->perkiraan_master==''){
                $sql3 = $this->db->query("select kode_perkiraan,kode_activity,sts from accounting.setup_otomatis_jurnal
                                          where kode_transaksi='".$kode_jurnal."' and kode_pt='".$data['site']."' and sts='K'");
                $row3 = $sql3->result();
                $status=$row3[0]->sts;


                $kode_perkiraan  = $row3[0]->kode_perkiraan;
                $kode_activity   = $row3[0]->kode_activity;
              }else{
                $status          = $rt[0]->status_master;
                $kode_perkiraan  = $rt[0]->perkiraan_master;
                $kode_activity   = '-';
              }

              //dibalik karena retur
              if($status=='D'){
                $status        = 'K';
                $jumlah_debet  = 0;
                $jumlah_kredit = $total_harga;
              }else{
                $status        = 'D';
                $jumlah_debet  = $total_harga;
                $jumlah_kredit = 0;
              }

              $jm[1] = "insert into accounting.jurnal_memorial_detail
                                  values
                                  ('".$data['site']."','".$no_jurnal."','101','".$lokasi."','".$kode_perkiraan."',
                                    '".$kode_activity."','".strtoupper($status)."', '".$jumlah_debet."','".$jumlah_kredit."','-',false,
                                    now(),'2','".$tm."','".$bulan_tanam."','".$tahun_tanam."',now(),".$periode_panen.")";
              $this->db->query($jm[1]);
            }



          }

          //EOF sql2

          //apabila internal
           if($jenis_ttg =='1'){
              // ambil kode perkiraan Kredit dari setting otomatis jurnal
              $sql3 = $this->db->query("select kode_perkiraan,kode_activity,sts from accounting.setup_otomatis_jurnal
                                        where kode_transaksi='004' and kode_pt='".$data['site']."' and sts='K'");


              if ($sql3->num_rows() > 0){
                $row3 = $sql3->result();
                if ($jumlah==''){
                      $jumlah=0;
                }
                $row3[0]->kode_perkiraan = $row3[0]->kode_perkiraan;
                $row3[0]->kode_activity= $row3[0]->kode_activity;
              }else{
                $status='empty_auto_jurnal';
                $no_trans="004";
                return false;
              }

              //insert jurnal memorial pada sisi Kredit
              $this->db->query("insert into accounting.jurnal_memorial_detail
                                values
                                ('".$data['site']."',
                                  '".$no_jurnal."',
                                  '101',
                                  '-',
                                  '".$row3[0]->kode_perkiraan."',
                                  '".$row3[0]->kode_activity."',
                                  '".strtoupper($row3[0]->sts)."',
                                  '0',
                                  '".$jumlah."',
                                  '-'
                                  ,false,
                                  now(),'2','')");

              // cek debit dan kredit
          }

          if ($jumlah <> $total_debet){
             $status='not_balance';
             $no_trans=$row->no_ttg;
             return false;
          }
        //   $dataPosting['kode_pt'] = $data['site'];
        //   $dataPosting['site'] = $data['site'];
        //   $dataPosting['no_jurnal'] = $no_jurnal;
        //   $dataPosting['bulan'] = $data['bulan'];
        //   $dataPosting['tahun'] = $data['tahun'];
        //   $this->accounting_model->posting_jm($dataPosting,'');
          $this->db->query("update inventory.transaksi_ttg_heading set tgl_posting_hutang=now() where no_ttg='".$row->no_ttg."'");
          $this->db->query("update approval set tgl_posting=now() where no_transaksi='".$row->no_ttg."'");
          $this->db->query("update inventory.transaksi_ttg_heading set  no_jurnal = '".$no_jurnal."' where no_ttg='".$row->no_ttg."'");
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
         $this->master->log('Posting TTG');
        return true;
      }
  }



  public function list_skb($param){
    $where = "";
    if (isset($param['type']) && $param['type'] == 'LHM') {
         $where .=" and tgl_fkb > CURRENT_DATE - INTERVAL '360 day'";
       }
    $query = $this->db->query("SELECT no_fkb,
                              to_char(tgl_fkb,'DD/MM/YYYY') as tgl_fkb,
                              keterangan
                              FROM inventory.transaksi_fkb_heading
                              WHERE kode_pt = '".$param['kode_pt']."' ".$where."
                              ORDER BY no_fkb");
    return $query->result();
  }

  public function list_skb_teknik($param){
    $query = $this->db->query("SELECT a.no_fkb,
                              to_char(a.tgl_fkb,'DD/MM/YYYY') as tgl_fkb,
                              a.keterangan
                              FROM inventory.transaksi_fkb_heading a
                              left join inventory.transaksi_fpb_heading b on a.kode_pt=b.kode_pt and a.no_fpb=b.no_fpb
                              WHERE a.kode_pt = '".$param['kode_pt']."' and a.tgl_posting is not null and b.beban='2'
                              ORDER BY a.no_fkb");
    return $query->result();
  }

  public function model_konversi_satuan($data){
    $sql = $this->db->query("select * from inventory.konversi_tabel where upper(satuan) = '".$data['satuan']."'");
    if($sql->num_rows() > 0){
      $parent = $sql->row('parent');

      if (trim($parent) == '0'){
        $id = $sql->row('kode');
      }else{
        $id = $sql->row('parent');
      }

      $qry = $this->db->query("select * from inventory.konversi_tabel where kode ='".$id."' or parent='".$id."'");
      return $qry->result();
    }else{
      return false;
    }

  }

  public function konversi_satuan($satuan_master,$satuan_trans,$jumlah,$harga_satuan){
      $return=array();

      if(($satuan_master == $satuan_trans) || (trim($satuan_master)  !='') || (trim($satuan_trans) !='')){
         $return['jumlah'] = $jumlah;
         //untuk ttg
         $return['harga'] =$harga_satuan;
         //untuk skb
         $return['harga_satuan'] = $harga_satuan;
      }else{
        $q = $this->db->query("select parent,nilai,satuan from inventory.konversi_tabel where upper(satuan) = '".$satuan_master."'");
        if($q->num_rows() == 0){
           $return['jumlah'] = $jumlah;
           //untuk ttg
           $return['harga'] =$harga_satuan;
           //untuk skb
           $return['harga_satuan'] = $harga_satuan;
        }else{
          $row= $q->result();
          $parent_master= $row[0]->parent;
          $nilai_master = $row[0]->nilai;

          $q2 = $this->db->query("select parent,nilai,satuan from inventory.konversi_tabel where upper(satuan) = '".$satuan_trans."'");
          $row2= $q2->result();
          $parent_trans = $row2[0]->parent;
          $nilai_trans = $row2[0]->nilai;

          if($parent_trans < $parent_master){
            $return['jumlah'] = ($jumlah / $nilai_master);
            $return['harga'] = ($jumlah / $nilai_master) * ($harga_satuan* $nilai_master) ;
            $return['harga_satuan'] = $harga_satuan / $nilai_master ;
          }else{
            $return['jumlah']  = $jumlah * $nilai_trans ;
            $return['harga'] = ($jumlah* $nilai_trans) * ($harga_satuan / $nilai_trans) ;
            $return['harga_satuan'] = $harga_satuan * $nilai_trans ;

          }
        }

      }
      return $return;
  }



  public function proses_konv_satuan($dataDetail){
    $this->db->trans_start();


    $flag='2';
    $awal=0;
    $akhir=count($dataDetail['kode']) - 1;

    for ($i = $awal ; $i <= $akhir ; $i++  ){
      if ($dataDetail['kode'][$i] !== ''){
        $nilai = $this->tool_model->getAmount($dataDetail['nilai'][$i]);
        if ($dataDetail['parent'][$i] ==''){
          $dataDetail['parent'][$i]='0';
        }
        $this->db->query("delete from inventory.konversi_tabel
                    where
                    kode='".$dataDetail['kode_hidden'][$i]."'");
        $this->db->query("insert into inventory.konversi_tabel
                        values
                        ( '".$dataDetail['kode'][$i]."',
                          '".$dataDetail['parent'][$i]."',
                          '".$dataDetail['satuan'][$i]."'
                          ,".$nilai."
                          ,'2',now())");

      }
    }

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
      return true;
    }
  }

   public function update_konv_satuan($param){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode']) ; $i++){
      $query1 = $this->db->query("UPDATE inventory.konversi_tabel
                              SET flag = '1'
                              WHERE kode = ?",
                              array($param['kode'][$i]));

      $container = $param['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '.
      'batal-simpan : setup konversi satuan | '.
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

  public function hapus_konv_satuan($param){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode']) ; $i++){
      $query1 = $this->db->query("DELETE FROM inventory.konversi_tabel
                                WHERE kode = ?",
                                array($param['kode'][$i]));

      $container = $param['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '.
      'delete : setup konversi satuan | '.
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

  public function proses_satuan($dataDetail){
    $this->db->trans_start();


    $flag='2';
    $awal=0;
    $akhir=count($dataDetail['kode']) - 1;

    for ($i = $awal ; $i <= $akhir ; $i++  ){
      if ($dataDetail['kode'][$i] !== ''){
        $this->db->query("delete from inventory.tabel_satuan
                    where
                    kode='".$dataDetail['kode_hidden'][$i]."'");
        $this->db->query("insert into inventory.tabel_satuan
                        values
                        ( '".$dataDetail['kode'][$i]."',
                          '".$dataDetail['satuan'][$i]."'
                          ,'2',now())");

        $container = $dataDetail['kode'][$i];
        $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '.
        'insert : setup konversi satuan | '.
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

   public function update_satuan($param){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode']) ; $i++){
      $query1 = $this->db->query("UPDATE inventory.tabel_satuan
                              SET flag = '1'
                              WHERE kode = ?",
                              array($param['kode'][$i]));

      $container = $param['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '.
      'batal-simpan : setup konversi satuan | '.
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

  public function hapus_satuan($param){
    $this->db->trans_start();

    for($i = 0; $i<count($param['kode']) ; $i++){
      $query1 = $this->db->query("DELETE FROM inventory.tabel_satuan
                                WHERE kode = ?",
                                array($param['kode'][$i]));

      $container = $param['kode'][$i];
      $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '.
      'delete : setup konversi satuan | '.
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

  public function ttg_for_pp($no_ttg){
    //ciri apakah input desktop atau web
    $qry = $this->db->query("select tgl_posting_hutang from inventory.transaksi_ttg_heading where no_ttg = '".$no_ttg."' and tgl_ttg > now()");
    //apabila dibuat didesktop karena belum posting harian
    if($qry->num_rows() == 0){
       //apabila dibuat di desktop, karena belum posting harian
      $kode="004";
    }else{
       //apabila dibuat diweb
      $kode="002";
    }
        $query = $this->db->query("select  '-' as bulan_tanam,'-' as tahun_tanam, 'null' as periode_panen,'-' as kode_blok,'-' as tm,'1' as status_gaji,'-' as  kode_activity,
                                    c.nama_perkiraan as nama_pekerjaan ,b.sts as status_perkiraan,b.kode_perkiraan,
                                    a.total_harga as total
                                    from inventory.transaksi_ttg_heading a
                                    left join accounting.setup_otomatis_jurnal b on a.kode_pt = b.kode_pt and b.kode_transaksi='".$kode."' and b.sts='D'
                                    left join accounting.setup_kode_perkiraan c on a.kode_pt=c.kode_pt and b.kode_perkiraan=c.kode_perkiraan
                                    where a.no_ttg='".$no_ttg."'
                                    union
                                    select  '-' as bulan_tanam,'-' as tahun_tanam, 'null' as periode_panen,'-' as kode_blok,'-' as tm,'1' as status_gaji,'-' as  kode_activity,
                                    c.nama_perkiraan as nama_pekerjaan ,'K' as status_perkiraan,b.kode_perkiraan,
                                    coalesce(a.uang_muka,0) as total
                                    from inventory.transaksi_ttg_heading a
                                    left join accounting.setup_otomatis_jurnal b on a.kode_pt = b.kode_pt and b.kode_transaksi='014'
                                    left join accounting.setup_kode_perkiraan c on a.kode_pt=c.kode_pt and b.kode_perkiraan=c.kode_perkiraan
                                    where a.no_ttg='".$no_ttg."'
                                   ");



        return $query->result();
    }

    public function list_po_for_pp($data){
      $where="";

      if (isset($data['kode_pt']) &&  $data['kode_pt'] != ""){
        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }

      $query = $this->db->query("select a.no_po,a.uang_muka,b.nama_suplier from inventory.transaksi_po_heading a
                                  left join sales.master_suplier b on a.kode_pt=b.kode_pt and a.kode_suplier=b.kode_suplier and b.status='2'
                                  where a.is_approved='t' and a.uang_muka <> 0 and tgl_posting_jurnal is null".$where);
      return $query->result();
  }

  public function model_batch_list($data){
    $this->db->trans_start();

    $query = $this->db->query("SELECT * from public.batch where kode_pt ='".$data['kode_pt']."'
    ");
    $this->db->trans_complete();
    return $query->result();
  }
  public function model_last_noreg_batch($param){
     $this->db->trans_start();
      $query = $this->db->query("SELECT (CASE WHEN (trim(substring(no_transaksi from 5 for 3)) IS NULL OR trim(substring(no_transaksi from 5 for 3)) = ' ')
                                THEN '0' ELSE trim(substring(no_transaksi from 5 for 3)) END) AS no_akhir
                                FROM inventory.so_benih_heading
                                WHERE trim(substring(no_transaksi from 9 for 5)) = '".$param['kode_pt']."'
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_transaksi from 18 for 4)) IS NULL OR trim(substring(no_transaksi from 18 for 4)) = '')
                                  THEN '0' ELSE trim(substring(no_transaksi from 18 for 4))
                                  END) ,'0') as integer) = date_part('year', now())
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(no_transaksi from 15 for 2)) IS NULL OR trim(substring(no_transaksi from 15 for 2)) = '')
                                  THEN '0' ELSE trim(substring(no_transaksi from 15 for 2))
                                  END) ,'0') as integer) = date_part('month', now())
                                AND id_posting = '".$this->session->userdata['logged_in']['npk']."'
                                group by no_transaksi
                                order by no_transaksi desc LIMIT 1");
      $this->db->trans_complete();
      return $query->result();
  }
  public function model_sop_detail($param){
     $this->db->trans_start();
     $query = $this->db->query("select kode_activity,nama_pekerjaan,nilai_hk FROM payroll.transaksi_aktifitas_detail where kode_pt ='".$param['kode_pt']."'
      ");
     $this->db->trans_complete();
     return $query->result();
  }
  public function posting_retur_ttg($data,$dataDetail,&$status,&$no_trans){
      $this->db->trans_start();
      $where="";
      if(isset($data['kode_pt']) && $data['kode_pt'] !=''){
        $where .="and  a.kode_pt='".$data['kode_pt']."'";
      }
      if(isset($data['no_ttg']) && $data['no_ttg'] !=''){
        $where .="and  a.no_ttg='".$data['no_ttg']."'";
      }
      if(isset($data['sampaiTanggal']) && $data['sampaiTanggal'] !=''){

        $where .="and a.tgl_ttg <= '".$data['sampaiTanggal']."'";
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
      // foreach skb yang akan d posting , transaksi pada web saja bukan desktop
      $sql = $this->db->query("select a.total_harga ,a.tgl_posting_hutang,a.no_ttg,to_char(a.tgl_ttg,'DD/MM/YYYY') as tgl_ttg,b.dept,a.is_approved,a.uang_muka
                              from inventory.transaksi_ttg_heading a
                              left join inventory.transaksi_ttg_heading b on a.kode_pt=b.kode_pt and a.no_ttg=b.no_ttg
                              where a.flag='2' and trim(a.id_posting) ~ '^\d+$'
                              ".$where);
      foreach($sql->result() as $row){
          if ($row->tgl_posting_hutang == '' || $row->tgl_posting_hutang == null){
            $is_approved = $row->is_approved;

            if($is_approved != 't'){
              $not_approved +=1;
              $no_trans .=$row->no_ttg."<br>";
            }else if($not_approved == 0){
              $jumlah = $row->total_harga ;
              //generate nomor jurnal
              $no_nj += $i;
              $no_jurnal = intval($query2->row('tahun')).'/'.str_pad(intval($query2->row('bulan')),'2','0',STR_PAD_LEFT).'/JT/'.$data['site'].'-'.str_pad($no_nj,'4','0',STR_PAD_LEFT).'.'.$this->session->userdata['logged_in']['ho_site'].'-'.$this->session->userdata['logged_in']['iduser'];

              //$i++;
              //insert jurnal memorial heading
              $this->db->query("insert into accounting.jurnal_memorial_heading
                          VALUES
                          ( '".$no_jurnal."',
                            '".$data['site']."',
                            '".$bulan."',
                            '".$tahun."',
                            '101',
                            now(),
                            '".$row->no_ttg."' ,
                            'Penerimaan Barang' ,
                            false,
                            ".$jumlah." ,
                            ".$jumlah.",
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


              //select detail barang ttg, dengan pengecekan apakah ada kode perkiraan di master barang
              $sql2 = $this->db->query("select  a.kode_barcode,sum(a.total_harga) as  total_harga,
                                                e.tm,e.bulan_tanam,e.tahun_tanam,e.periode_panen
                                                from inventory.transaksi_ttg_detail a
                                                left join inventory.transaksi_ttg_heading b on a.no_ttg=b.no_ttg
                                                left join (select kode_pt,kode_barcode,kode_perkiraan from inventory.master_barang group by kode_pt,kode_barcode,kode_perkiraan) c
                                                          on a.kode_pt=c.kode_pt and a.kode_barcode=c.kode_barcode
                                                left join accounting.setup_kode_perkiraan d on a.kode_pt=d.kode_pt and c.kode_perkiraan=d.kode_perkiraan
                                                left join inventory.transaksi_fkb_heading e on a.no_po=e.no_fkb
                                                where a.no_ttg='".$row->no_ttg."'
                                                group by a.kode_barcode,e.tm,e.bulan_tanam,e.tahun_tanam,e.periode_panen");


              $total_debet=0;
              foreach($sql2->result() as $row2){
                    if ($row2->total_harga==''){
                      $row2->total_harga=0;
                    }

                    if ($row2->kode_perkiraan ==''){
                      $status='empty_auto_jurnal';
                      $no_trans="004";
                      return false;

                    }
                    $total_harga = $row2->total_harga;
                    //insert jurnal memorial pada sisi debet
                    $this->db->query("insert into accounting.jurnal_memorial_detail
                                values
                                ('".$data['site']."',
                                  '".$no_jurnal."',
                                  '101',
                                  '-',
                                  '".$row2->kode_perkiraan."',
                                  '".$row2->kode_activity."',
                                  '".strtoupper($row2->status)."',
                                  '".$total_harga."',
                                  '0',
                                  '-'
                                  ,false,
                                  now(),'2','')");
                    $total_debet += $total_harga;
              }

              // ambil kode perkiraan Kredit dari setting otomatis jurnal
              $sql3 = $this->db->query("select kode_perkiraan,kode_activity,sts from accounting.setup_otomatis_jurnal
                                        where kode_transaksi='004' and kode_pt='".$data['site']."' and sts='K'");


              if ($sql3->num_rows() > 0){
                $row3 = $sql3->result();
                if ($jumlah==''){
                      $jumlah=0;
                }
                $row3[0]->kode_perkiraan = $row3[0]->kode_perkiraan;
                $row3[0]->kode_activity= $row3[0]->kode_activity;
              }else{
                $status='empty_auto_jurnal';
                $no_trans="009";
                return false;
              }

              //insert jurnal memorial pada sisi Kredit
              $this->db->query("insert into accounting.jurnal_memorial_detail
                                values
                                ('".$data['site']."',
                                  '".$no_jurnal."',
                                  '101',
                                  '-',
                                  '".$row3[0]->kode_perkiraan."',
                                  '".$row3[0]->kode_activity."',
                                  '".strtoupper($row3[0]->sts)."',
                                  '0',
                                  '".$jumlah."',
                                  '-'
                                  ,false,
                                  now(),'2','')");

              // cek debit dan kredit


              if ($jumlah <> $total_debet){
                 $status='not_balance';
                 $no_trans=$row->no_ttg;
                 return false;
              }
              $dataPosting['kode_pt'] = $data['site'];
              $dataPosting['site'] = $data['site'];
              $dataPosting['no_jurnal'] = $no_jurnal;
              $dataPosting['bulan'] = $bulan;
              $dataPosting['tahun'] = $tahun;
              $this->accounting_model->posting_jm($dataPosting,'');
              $this->db->query("update inventory.transaksi_ttg_heading set tgl_posting_hutang=now() where no_ttg='".$row->no_ttg."'");
              $this->db->query("update approval set tgl_posting=now() where no_transaksi='".$row->no_ttg."'");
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
         $this->master->log('Posting TTG');
        return true;
      }
  }
  public function model_last_status_noreg($param){
      $this->db->trans_start();
      $query = $this->db->query("SELECT (CASE WHEN (trim(substring(noreg from 5 for 3)) IS NULL OR trim(substring(noreg from 5 for 3)) = ' ')
                                THEN '0' ELSE trim(substring(noreg from 5 for 3)) END) AS no_akhir
                                FROM inventory.trans_cancel_heading
                                WHERE trim(substring(noreg from 9 for 5)) = '".$param['kode_pt']."'
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(noreg from 18 for 4)) IS NULL OR trim(substring(noreg from 18 for 4)) = '')
                                  THEN '0' ELSE trim(substring(noreg from 18 for 4))
                                  END) ,'0') as integer) = date_part('year', now())
                                AND CAST(coalesce(
                                  (CASE WHEN (trim(substring(noreg from 15 for 2)) IS NULL OR trim(substring(noreg from 15 for 2)) = '')
                                  THEN '0' ELSE trim(substring(noreg from 15 for 2))
                                  END) ,'0') as integer) = date_part('month', now())
                                AND id_posting = '".$this->session->userdata['logged_in']['npk']."'
                                group by noreg
                                order by noreg desc LIMIT 1");
      $this->db->trans_complete();
      return $query->result();
  }
    public function model_jenis_status_ppb($data){
      $this->db->trans_start();
      $query =$this->db->query("SELECT no_ppb,keterangan,
                                CASE status when '1' then 'Open'
                                when '2' then 'Close'
                                when '3' then 'Hold' end as statusnya,
                                status
                                 FROM inventory.transaksi_ppb_heading where kode_pt='".$data['kode_pt']."'
                                AND status <> '".$data['status']."'");

      $this->db->trans_complete();
      return $query->result();
  }
  public function model_perubahan_status($data){
    $this->db->trans_start();
      $query1 = $this->db->query("DELETE FROM inventory.trans_cancel_heading where kode_pt='".$data['kode_pt']."' AND noreg ='".$data['noreg']."'");

      $query2 = $this->db->query("INSERT into inventory.trans_cancel_heading
                                  VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?)",
                                  array($data['kode_pt'],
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
                                        $data['upload_sk']
                                        ));

      for($i=0; $i<count($data['kode_jenis']);$i++){
        $query3 = $this->db->query("DELETE FROM inventory.trans_cancel_detail where no_ppb='".$data['kode_jenis'][$i]."' AND noreg ='".$data['noreg']."'");

        $query4 = $this->db->query("INSERT into inventory.trans_cancel_detail VALUES(?,?,?,?,?,?,?)",
          array($data['kode_pt'],
                $data['noreg'],
                $data['keterangan'][$i],
                $data['stat'][$i],
                '2',
                $data['kode_jenis'][$i],
                $data['dokumen'][$i]
            ));
                $query5 = $this->db->query("UPDATE inventory.transaksi_ppb_heading set status='".$data['optionStatus']."' where no_ppb='".$data['kode_jenis'][$i]."'");
                $query6 = $this->db->query("UPDATE inventory.transaksi_pr_heading set status='".$data['optionStatus']."' where no_ppb='".$data['kode_jenis'][$i]."'");

              $query34 = $this->db->query("select no_pr from inventory.transaksi_pr_heading where kode_pt='".$data['kode_pt']."' and no_ppb='".$data['kode_jenis'][$i]."'");
              $dta34 = $query34->num_rows();
              if($dta34 > 0)
              {
                $query77 = $this->db->query("select no_pr from inventory.transaksi_pr_heading where kode_pt='".$data['kode_pt']."' and no_ppb='".$data['kode_jenis'][$i]."'");
                $dta33 = $query77->row('no_pr');
                $query35 = $this->db->query("select no_pr from inventory.transaksi_po_heading where kode_pt='".$data['kode_pt']."' and no_pr='".$dta33."'");
                $data35 = $query35->row('no_pr');
                $query7 = $this->db->query("UPDATE inventory.transaksi_po_heading set status='".$data['optionStatus']."' where no_pr='".$data35."'");
              }

        $container = $data['noreg'][$i];
        $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '.
        'insert : trans perubahan status | '.
        'data : '.$container;
        $this->master->log($string);
      }

       //insert authorisasi
    $data['site'] = $data['kode_pt'];
    $data['modul'] = 'Perubahan Status PPB';
    $data['no_transaksi']  =$data['noreg'];
    $data['url_doc'] = 'inventory/cetak_status_ppb/'.$data['site'].'/'.str_replace('/','_',$data['noreg']);
    $data['table'] = 'inventory.trans_cancel_heading';
    $data['field'] = 'noreg';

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


    $this->db->trans_complete();
     if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
        return true;
      }
  }

    public function record_count_perubahan_status($filter){
    $where = "";
    if ($filter['search'] != ""){
      $where .= " AND upper(b.kode_pt) like '%".$filter['search'] ."%'";
      $where .= " OR upper(a.noreg) like'%".$filter['search'] ."%'";
    }

    if ($filter['date'] == "") {
      $filter['date'] = date('Y-m-d');
    }


    if ($this->session->userdata['session_hak']['is_admin'] != 't'){
      $where .= " AND a.id_posting='".$this->session->userdata['logged_in']['npk']."'" ;
    }

    $query =  $this->db->query("SELECT *
            FROM inventory.trans_cancel_heading a
            INNER JOIN accounting.tperusahaan b on a.kode_pt=b.kode_pt
            WHERE 1=1
            AND a.tgl_posting is null ".$where);
    return $query->num_rows();
  }

  public function fetch_data_perubahan_status($limit, $offset, $filter){
    $where = "";
    if ($filter['search'] != ""){
        $where .= " AND upper(b.kode_pt) like '%".$filter['search'] ."%'";
      $where .= " OR upper(a.noreg) like'%".$filter['search'] ."%'";
    }

    if ($filter['date'] == "") {
        $filter['date'] = date('Y-m-d');
    }

    if ($this->session->userdata['session_hak']['is_admin'] != 't'){
        $where .= " AND a.id_posting='".$this->session->userdata['logged_in']['npk']."'" ;
    }

    $query =  $this->db->query("SELECT
          a.kode_pt,
          a.noreg,
          to_char(a.tgl,'DD-MM-YYYY') AS tgl,
          a.status,
          b.nama_pt
          FROM
          inventory.trans_cancel_heading AS a
          INNER JOIN accounting.tperusahaan AS b ON a.kode_pt = b.kode_pt
          WHERE
          a.tgl_posting is null ".$where.
                "ORDER BY tgl desc  limit ".$limit." offset ".$offset);

    return $query->result() ;

  }

  public function get_perubahan_status_heading($data){
    $data['noreg'] = str_replace('_','/',$data['noreg']);
    $query = $this->db->query("SELECT a.*,
                  a1.nama as npk1,
                  a2.nama as npk2
                  From inventory.trans_cancel_heading a
                  LEFT JOIN payroll.master_biodata a1 on a.kode_npk1 = a1.no_npk
                  LEFT JOIN payroll.master_biodata a2 on a.kode_npk2 = a2.no_npk
                  where a.kode_pt = '".$data['kode_pt']."' and a.noreg ='".$data['noreg']."'
                ");
    return $query->result();
  }

  public function get_perubahan_status_detail($data){
    $data['noreg'] = str_replace('_','/',$data['noreg']);
    $query = $this->db->query("SELECT * FROM inventory.trans_cancel_detail
                  where kode_pt ='".$data['kode_pt']."' and noreg ='".$data['noreg']."'
                ");
    return $query->result();
  }

  public function model_update_perubahan_status($data){
      $this->db->trans_start();
      $query1 = $this->db->query("SELECT no_ppb,status from inventory.trans_cancel_detail where kode_pt='".$data['kode_pt']."' and noreg='".$data['noreg']."'");
      $dta = $query1->row('no_ppb');
      $dta2 = $query1->row('status');
        foreach($query1->result() as $row){
                  $query2  = $this->db->query("UPDATE inventory.transaksi_ppb_heading set status='".$row->status."' WHERE kode_pt='".$data['kode_pt']."' and no_ppb='".$row->no_ppb."'");
                  $query22 = $this->db->query("UPDATE inventory.transaksi_pr_heading set status='".$row->status."' where kode_pt='".$data['kode_pt']."' and no_ppb='".$row->no_ppb."'");
                 $query34 = $this->db->query("select no_pr from inventory.transaksi_pr_heading where kode_pt='".$data['kode_pt']."' and no_ppb='".$row->no_ppb."'");
                  $dtax = $query34->num_rows();


                  if($dtax > 0){
                  $query77 = $this->db->query("select no_pr from inventory.transaksi_pr_heading where kode_pt='".$data['kode_pt']."' and no_ppb='".$row->no_ppb."'");
                  $dta34 = $query77->row('no_pr');
                  $query35 = $this->db->query("select no_pr from inventory.transaksi_po_heading where kode_pt='".$data['kode_pt']."' and no_pr='".$dta34."'");
                  $data35  = $query35->row('no_pr');


                  $query33 = $this->db->query("UPDATE inventory.transaksi_po_heading set status='".$row->status."' where kode_pt='".$data['kode_pt']."' and no_pr='".$data35."'");
                  }
        }

      $query3 = $this->db->query("UPDATE inventory.trans_cancel_heading
                                  SET flag = '1'
                                  WHERE kode_pt = '".$data['kode_pt']."'
                                  AND noreg = '".$data['noreg']."'
                                  ");

      $query4 = $this->db->query("UPDATE inventory.trans_cancel_detail
                                  SET flag = '1'
                                  WHERE kode_pt = '".$data['kode_pt']."'
                                  AND noreg = '".$data['noreg']."'
                                  ");

      //$query5 = $this->db->query("UPDATE inventory.transaksi_ppb_heading set status=''");
        $container = $data['noreg'];
        $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '.
        'Edit : trans Perubahan status '.$data['noreg'];
        $this->master->log($string);

      $this->db->trans_complete();
      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{
        return true;
      }
  }
  public function model_hapus_perubahan_status($data){
     $this->db->trans_start();

      for($i = 0; $i<count($data['kode_jenis_hidden']) ; $i++){
        $query1 = $this->db->query("DELETE FROM inventory.trans_cancel_detail
                                    WHERE kode_pt = ?
                                    AND  noreg = ?
                                    AND no_ppb = ?",
                                    array($data['kode_pt'],
                                    $data['noreg'],
                                    $data['kode_jenis'][$i]));

        $container = $data['kode_jenis_hidden'][$i];
        $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '.
        'hapus : detail ppb '.$data['noreg'].' | '.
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
  public function model_delete_perubahan_status($data){
    $this->db->trans_start();

    $kueri = $this->db->query("DELETE FROM inventory.trans_cancel_heading WHERE kode_pt='".$data['kode_pt']."' AND noreg='".$data['noreg']."'");

    $kueri2 = $this->db->query("DELETE FROM inventory.trans_cancel_detail WHERE kode_pt='".$data['kode_pt']."' AND noreg='".$data['noreg']."'");

    $container = $data['noreg'];
        $string = 'user : '.$this->session->userdata['logged_in']['npk'].' | '.
        'hapus : trans Perubahan Status '.$container;
        $this->master->log($string);

    $this->db->trans_complete();
    if($this->db->trans_status() === false)
      { return false; }
    else
      { return true; }
  }

  public function model_trans_ppb_detail_for_pr($param){
    $param['no_ppb'] = str_replace('_','/',$param['no_ppb']);
    $query = $this->db->query("SELECT a.*,b.jenis_ppb,
                              coalesce((select sum(coalesce(b.jumlah,0)) from inventory.transaksi_pr_detail b
                                left join inventory.transaksi_pr_heading c on b.kode_pt=c.kode_pt and b.no_pr=c.no_pr
                                where c.no_ppb='".$param['no_ppb']."' and b.kode_barcode=a.kode_barcode),0) as jml_pr FROM inventory.transaksi_ppb_detail a
                               left join inventory.transaksi_ppb_heading b on a.kode_pt=b.kode_pt and a.no_ppb=b.no_ppb
                               WHERE a.kode_pt = '".$param['site_id']."'
                              AND a.no_ppb = '".$param['no_ppb']."'");

    return $query->result() ;
  }


   public function get_master_barang_opname($data){
    $where="";

    if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
      $where .="a.kode_pt='".$data['kode_pt']."'";
    }
    if (isset($data['tgl_opname']) && $data['tgl_opname']!= ""){

      $where .="a.tgl_opname='".$data['tgl_opname']."'";
    }

     if (isset($data['barcode']) and $data['barcode'] != ""){
      $where .="a.kode_barcode='".$data['barcode']."'";
    }
    $query = $this->db->query("select a.nama_barang,a.stock_akhir
                               from inventory.master_barang_stock_opname a
                               where 1=1 ".$where ) ;
    return $query->result();
  }

  public function update_fisik_opname($data){
    $this->db->trans_start();

    $this->db->query("update inventory.master_barang_stock_opname
                      set stok_opname='".$data['stok_fisik']."'
                       where kode_pt='".$data['kode_pt']."' and dept='".$data['dept']."'
                       and kode_barcode='".$data['kode_barcode']."' and tgl_opname='".$data['tgl_opname']."'");

    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      return false;
    }else{
       $this->master->log('update fisik stock opname');
      return true;
    }
  }


  public function list_suplier($param){
      $where = "";
      if (isset($param['kode_pt']) && $param['kode_pt'] != '') {
           $where .=" and kode_pt = '".$param['kode_pt']."'";
      }

      $query = $this->db->query("SELECT kode_suplier,nama_suplier FROM sales.master_suplier
                                WHERE status='2' ".$where." ORDER BY kode_suplier");
      return $query->result();
  }

  public function model_cek_qty($data,$dataDetail){
    $this->db->trans_start();

    $sync= $data['sync'];
    if ($sync >= 0){
      $flag='1';
      $awal=$sync;
      $akhir=$sync;
    }else{
      $flag='2';
      $awal=0;
      $akhir=count($dataDetail['kode']) - 1;
    }
   for ($i = $awal ; $i <= $akhir ; $i++  ){
      if ($dataDetail['kode'][$i] !== ''){
        $qty = $this->tool_model->getAmount($dataDetail['qty'][$i]);
         $query = $this->db->query("select * from inventory.master_barang WHERE kode_pt ='".$data['site']."' and kode_barcode ='".$dataDetail['barcode'][$i]."'");
            foreach($query->result() as $row){
                if($qty > $row->stok_akhir){
                return false;
                }else
                {
                 return true;
                }
              }
            }
        }
    $this->db->trans_complete();
  }


  public function getJenisBarangAsset($data){
      $where = "";
      if (isset($data['kode_pt']) && $data['kode_pt'] != '') {
           $where .=" and kode_pt = '".$data['kode_pt']."'";
      }
      if (isset($data['is_pabrik']) && $data['is_pabrik'] == 't') {
           $where .=" and kode_jenis like 'P%' ";
      }
      $query = $this->db->query("SELECT * FROM inventory.master_jenis_barang
                                WHERE jenis_barang = '2' ".$where."
                                ORDER BY kode_jenis");

      return $query->result();
  }
}
?>
