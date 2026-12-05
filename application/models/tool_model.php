<?php
ini_set('memory_limit', '-1');
ini_set('max_execution_time', 0);
error_reporting(0);
Class Tool_model extends CI_Model {

  public function updateFoto(){  
    $query = $this->db->query("select no_npk from payroll.master_biodata");
    foreach ($query->result() as $row){
      $path = base_url()."foto/".$row->no_npk.".jpg";

      if (is_file("foto/".$row->no_npk.".jpg")){

        $imagedata = file_get_contents($path);
        $base64 = base64_encode($imagedata);
        $img = "data:image/jpeg;base64,".$base64;
        $sql =  $this->db->query("update payroll.master_biodata set foto='".$img."' where no_npk='".$row->no_npk."'");

      }    // alternatively specify an URL, if PHP settings allow
          
    }
  }

  public function listTable($schema){
    $query = $this->db->query("SELECT table_schema,table_name FROM information_schema.tables
                              where table_schema='".$schema."'
                              ORDER BY table_schema,table_name desc;");
    return $query->result();
  }

  public function convertNull($data){
      if($data == '' || $data =='null'){
        $data = 'null';
      }else{
        $data ="'".$data."'";
      }
      return $data;
  }
  public function convertZero($data){
      if($data == ''){
        $data = '0';
      }else{
        $data ="'".$data."'";
      }
      return $data;
    }

    public function backup_payroll($data){
      //setting parameter
      $files = array();
      if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
        $path = 'C:/xampp/htdocs/SIAP/backup';
      } else {
        $path = '/tmp/backup';
      }
      if (!file_exists($path)) {
          mkdir($path, 7777, true);
      }
    
      if ($data['modul'] == '1'){
        $aksi = 'master';
      }else if ($data['modul'] == '2'){
        $aksi = 'transaksi';
      }else if ($data['modul'] == '3'){
        $aksi = 'all';
      }
      $dbname='payroll_'.$aksi;
      $periode1=$data['periode1'];
      $periode2=$data['periode2'];
      $site=$data['site'];
      // update satuan yang bernilai null karena satuan adalah primary key not null
      $sqlUpdate1="update payroll.gaji_detail_sebelumnya set satuan='-' where satuan is null";
      $sqlUpdate2="update payroll.gaji_detail_akumulasi set satuan='-' where satuan is null";
      $sqlUpdate3="update payroll.gaji_detail set satuan='-' where satuan is null";
      $this->db->query($sqlUpdate1);
      $this->db->query($sqlUpdate2);
      $this->db->query($sqlUpdate3);
      // cek apakah master,transaksi atau all
      if ($aksi=='master'){
        // list table apa saja yang ada termasuk master
        $list_table = array('master_kelompok_pekerjaan','setup_mandor_detail',
                            'setup_mandor_heading','master_biodata');      
      }else if ($aksi == 'transaksi'){
        //list table yang termasuk transaksi
        $list_table = array('transaksi_aktifitas_heading','transaksi_aktifitas_detail',
                            'gaji_heading','gaji_detail','gaji_detail_sebelumnya','gaji_detail_akumulasi');     
      }else if ($aksi == 'all'){
        //list semua table
        $list_table = array('master_kelompok_pekerjaan','setup_mandor_detail',
                            'setup_mandor_heading','transaksi_aktifitas_heading',
                            'transaksi_aktifitas_detail',
                            'gaji_heading','gaji_detail','gaji_detail_sebelumnya',
                            'gaji_detail_akumulasi','master_biodata');     
      }
      // jumlah table yang akan di backup
      $jumlah_table = count($list_table);
      //$back = fopen("$dbname.sql","w");
      $str="";
      //looping table yang akan di backup
      for ($i=0; $i < $jumlah_table ; $i++) { 
        if (in_array($list_table[$i], $list_table)){  
          $table="payroll.".$list_table[$i]; 
          $table_temp = 'temp.'.$list_table[$i];
          $sql="SELECT * FROM ".$table." where kode_pt='".$site."'";
          // query select table yang akan d backup
          if ($list_table[$i] == 'transaksi_aktifitas_heading' || $list_table[$i] == 'transaksi_aktifitas_detail' ){
            $sql="SELECT * FROM ".$table." where kode_pt='".$site."' and tgl_register between '".$periode1."' and '".$periode2."'";
          }elseif ($list_table[$i] == 'gaji_heading'){
            $sql="SELECT * FROM ".$table."   where kode_pt='".$site."' and tgl_ba between '".$periode1."' and '".$periode2."'";
          }elseif ($list_table[$i] == 'gaji_detail'){
            $sql="SELECT a.* FROM ".$table." a   
                inner join payroll.gaji_heading b on a.no_ba = b.no_ba 
                where a.kode_pt='".$site."' and b.tgl_ba between '".$periode1."' and '".$periode2."'";
          }elseif ($list_table[$i] == 'gaji_detail_akumulasi'){
            $sql="SELECT a.* FROM ".$table." a   
                inner join payroll.gaji_heading b on a.no_ba = b.no_ba 
                where a.kode_pt='".$site."' and b.tgl_ba between '".$periode1."' and '".$periode2."'";
          }elseif ($list_table[$i] == 'gaji_detail_sebelumnya'){
            $sql="SELECT a.* FROM ".$table." a   
                inner join payroll.gaji_heading b on a.no_ba = b.no_ba 
                where a.kode_pt='".$site."' and b.tgl_ba between '".$periode1."' and '".$periode2."'";
          }

         
          // membuat query copy to .csv
          $str = "COPY (".$sql.") TO '".$path."/".$list_table[$i].".csv' DELIMITER '~' CSV;";
          $this->db->query($str);
          $files[$i] = $path."/".$list_table[$i].".csv";
        }    
      }     
      //print_r ($files);
      $download_name = "payroll_".$aksi.".zip";
      //download file
      $this->zip_file($files,$download_name);
      //break;
    }

    public function backup_sales($data){
      //setting parameter
      $files = array();
      if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
        $path = 'C:/xampp/htdocs/SIAP/backup';
      } else {
        $path = '/tmp/backup';
      }
      if (!file_exists($path)) {
          mkdir($path, 7777, true);
      }
    
      $dbname='sales';
      $periode1=$data['periode1'];
      $periode2=$data['periode2'];
      $site=$data['site'];
      $list_table=array();
       // update lokasi yang null
      $sqlUpdate1="update sales.transaksi_sj_detail set lokasi='-' where lokasi is null or lokasi= '' ";
      $this->db->query($sqlUpdate1);
      // cek apakah master,transaksi atau all
      if ($data['master_buyer'] == 'master_buyer'){
        // list table apa saja yang ada termasuk master
        array_push($list_table,'master_suplier','master_barang');      
      }
      if ($data['so'] !== false){
        //list table yang termasuk transaksi
        if ($data['so'] !== ''){
           $where_so_heading = "and no_so='".$data['so'] ."'";
           $where_so_detail  = "and a.no_so='".$data['so'] ."'";
        }else{
            $where_so_heading = "";
            $where_so_detail  = "";
        }
        array_push($list_table,'transaksi_so_heading','transaksi_so_detail');     
      }
      if ($data['do'] !== false){
        //list table yang termasuk transaksi
        if ($data['do'] !== ''){
           $where_do_heading = "and no_do='".$data['do'] ."'";
           $where_do_detail  = "and a.no_do='".$data['do'] ."'";
        }else{
            $where_do_heading = "";
            $where_do_detail  = "";
        }
        array_push($list_table,'transaksi_do_heading','transaksi_do_detail');     
      }
      if ($data['spb'] !== false){
        //list table yang termasuk transaksi
        if ($data['spb'] != ''){
           $where_spb_heading = "and no_sj='".$data['spb'] ."'";
           $where_spb_detail  = "and a.no_sj='".$data['spb'] ."'";
        }else{
            $where_spb_heading = "";
            $where_spb_detail  = "";
        }
         array_push($list_table,'transaksi_sj_heading','transaksi_sj_detail');     
      }
      if ($data['inv'] !== false){
        //list table yang termasuk transaksi
        if ($data['inv'] !== ''){
           $where_inv_heading = "and no_inv='".$data['inv'] ."'";
           $where_inv_detail  = "and a.no_inv='".$data['inv'] ."'";
        }else{
            $where_inv_heading = "";
            $where_inv_detail  = "";
        }
        array_push($list_table,'transaksi_invoice_heading','transaksi_invoice_detail');     
      }

     
      // jumlah table yang akan di backup
      $jumlah_table = count($list_table);
      //$back = fopen("$dbname.sql","w");
     
      $str="";
      //looping table yang akan di backup
      for ($i=0; $i < $jumlah_table ; $i++) { 
        if (in_array($list_table[$i], $list_table)){  
          $table="sales.".$list_table[$i]; 
          $table_temp = 'temp.'.$list_table[$i];
          $sql="SELECT * FROM ".$table." where kode_pt='".$site."'";
          // query select table yang akan d backup
          if ($list_table[$i] == 'transaksi_so_heading'){
            $sql="SELECT * FROM ".$table."   where kode_pt='".$site."' and tgl_so between '".$periode1."' and '".$periode2."' ".$where_so_heading;
          }elseif ($list_table[$i] == 'transaksi_so_detail'){
            $sql="SELECT a.* FROM ".$table." a   
                inner join sales.transaksi_so_heading b on a.no_so = b.no_so 
                where a.kode_pt='".$site."' and b.tgl_so between '".$periode1."' and '".$periode2."' ".$where_so_detail;
          }elseif ($list_table[$i] == 'transaksi_do_heading'){
            $sql="SELECT * FROM ".$table."   where kode_pt='".$site."' and tgl_do between '".$periode1."' and '".$periode2."' ".$where_do_heading;
          }elseif ($list_table[$i] == 'transaksi_do_detail'){
            $sql="SELECT a.* FROM ".$table." a   
                inner join sales.transaksi_do_heading b on a.no_do = b.no_do 
                where a.kode_pt='".$site."' and b.tgl_do between '".$periode1."' and '".$periode2."' ".$where_do_detail;
          }elseif ($list_table[$i] == 'transaksi_sj_heading'){
            $sql="SELECT * FROM ".$table."   where kode_pt='".$site."' and tgl_sj between '".$periode1."' and '".$periode2."' ".$where_spb_heading;
          }elseif ($list_table[$i] == 'transaksi_sj_detail'){
            $sql="SELECT a.* FROM ".$table." a   
                inner join sales.transaksi_sj_heading b on a.no_sj = b.no_sj 
                where a.kode_pt='".$site."' and b.tgl_sj between '".$periode1."' and '".$periode2."' ".$where_spb_detail;
          }elseif ($list_table[$i] == 'transaksi_invoice_heading'){
            $sql="SELECT * FROM ".$table."   where kode_pt='".$site."' and tgl_inv between '".$periode1."' and '".$periode2."' ".$where_inv_heading;
          }elseif ($list_table[$i] == 'transaksi_invoice_detail'){
            $sql="SELECT a.* FROM ".$table." a   
                inner join sales.transaksi_invoice_heading b on a.no_inv = b.no_inv 
                where a.kode_pt='".$site."' and b.tgl_inv between '".$periode1."' and '".$periode2."' ".$where_inv_detail;
          }

         
          // membuat query copy to .csv
          $str = "COPY (".$sql.") TO '".$path."/".$list_table[$i].".csv' DELIMITER '~' CSV;";
          $this->db->query($str);
          $files[$i] = $path."/".$list_table[$i].".csv";
        }    
      }     
      
      $download_name = "sales.zip";
      //download file
      $this->zip_file($files,$download_name);
      //break;
    }

    public function backup_inventory($data){
      //setting parameter
      $files = array();
      if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
        $path = 'C:/xampp/htdocs/SIAP/backup';
      } else {
        $path = '/tmp/backup';
      }
      if (!file_exists($path)) {
          mkdir($path, 7777, true);
      }
    
      $dbname='inventory';
      $periode1=$data['periode1'];
      $periode2=$data['periode2'];
      $site=$data['site'];
      $list_table=array();
     // cek apakah master,transaksi atau all
      if ($data['master_suplier'] == 'master_suplier'){
        // list table apa saja yang ada termasuk master
        array_push($list_table,'master_suplier');      
      }
      if ($data['master_jenis'] == 'master_jenis'){
        // list table apa saja yang ada termasuk master
        array_push($list_table,'master_jenis_barang');      
      }
      if ($data['master_inventory'] == 'master_inventory'){
        // list table apa saja yang ada termasuk master
        array_push($list_table,'master_barang');      
      }
      if ($data['master_asset'] == 'master_asset'){
        // list table apa saja yang ada termasuk master
        array_push($list_table,'master_barang_asset');      
      }
      if ($data['master_so'] == 'master_so'){
        // list table apa saja yang ada termasuk master
        array_push($list_table,'master_barang_stock_opname');      
      }
      if ($data['pr'] !== false){
        //list table yang termasuk transaksi
        if ($data['pr'] !== ''){
           $where_pr_heading = "and no_pr='".$data['pr'] ."'";
           $where_pr_detail  = "and a.no_pr='".$data['pr'] ."'";
        }else{
            $where_pr_heading = "";
            $where_pr_detail  = "";
        }
        array_push($list_table,'transaksi_pr_heading','transaksi_pr_detail');     
      }
      if ($data['po'] !== false){
        //list table yang termasuk transaksi
        if ($data['po'] !== ''){
           $where_po_heading = "and no_po='".$data['po'] ."'";
           $where_po_detail  = "and a.no_po='".$data['po'] ."'";
        }else{
            $where_po_heading = "";
            $where_po_detail  = "";
        }
        array_push($list_table,'transaksi_po_heading','transaksi_po_detail');     
      }
      if ($data['ttg'] !== false){
        //list table yang termasuk transaksi
        if ($data['spb'] != ''){
           $where_sttg_heading = "and no_ttg='".$data['ttg'] ."'";
           $where_ttg_detail  = "and a.no_ttg='".$data['ttg'] ."'";
        }else{
            $where_ttg_heading = "";
            $where_ttg_detail  = "";
        }
         array_push($list_table,'transaksi_ttg_heading','transaksi_ttg_detail');     
      }
      if ($data['skb'] !== false){
        //list table yang termasuk transaksi
        if ($data['skb'] !== ''){
           $where_skb_heading = "and no_fkb='".$data['skb'] ."'";
           $where_skb_detail  = "and a.no_fkb='".$data['skb'] ."'";
        }else{
            $where_skb_heading = "";
            $where_skb_detail  = "";
        }
        array_push($list_table,'transaksi_fkb_heading','transaksi_fkb_detail');     
      }
      if ($data['spb'] !== false){
        //list table yang termasuk transaksi
        if ($data['spb'] !== ''){
           $where_spb_heading = "and no_fpb='".$data['spb'] ."'";
           $where_spb_detail  = "and a.no_fpb='".$data['spb'] ."'";
        }else{
            $where_spb_heading = "";
            $where_spb_detail  = "";
        }
        array_push($list_table,'transaksi_fpb_heading','transaksi_fpb_detail');     
      }


     
      // jumlah table yang akan di backup
      $jumlah_table = count($list_table);
      //$back = fopen("$dbname.sql","w");
     
      $str="";
      //looping table yang akan di backup
      for ($i=0; $i < $jumlah_table ; $i++) { 
        if (in_array($list_table[$i], $list_table)){  
          $table="inventory.".$list_table[$i]; 
          $sql="SELECT * FROM ".$table." where kode_pt='".$site."'";
          // query select table yang akan d backup
          if ($list_table[$i] == 'master_suplier'){
              $sql="SELECT * FROM sales.master_suplier where kode_pt='".$site."'";
          // query select table yang akan d backup
          }else if ($list_table[$i] == 'transaksi_pr_heading'){
            $sql="SELECT * FROM ".$table."   where kode_pt='".$site."' and tgl_pr between '".$periode1."' and '".$periode2."' ".$where_pr_heading;
          }elseif ($list_table[$i] == 'transaksi_pr_detail'){
            $sql="SELECT a.* FROM ".$table." a   
                inner join inventory.transaksi_pr_heading b on a.no_pr = b.no_pr 
                where a.kode_pt='".$site."' and b.tgl_pr between '".$periode1."' and '".$periode2."' ".$where_pr_detail;
          }elseif ($list_table[$i] == 'transaksi_po_heading'){
            $sql="SELECT * FROM ".$table."   where kode_pt='".$site."' and tgl_po between '".$periode1."' and '".$periode2."' ".$where_po_heading;
          }elseif ($list_table[$i] == 'transaksi_po_detail'){
            $sql="SELECT a.* FROM ".$table." a   
                inner join inventory.transaksi_po_heading b on a.no_po = b.no_po 
                where a.kode_pt='".$site."' and b.tgl_po between '".$periode1."' and '".$periode2."' ".$where_po_detail;
          }elseif ($list_table[$i] == 'transaksi_ttg_heading'){
            $sql="SELECT * FROM ".$table."   where kode_pt='".$site."' and tgl_ttg between '".$periode1."' and '".$periode2."' ".$where_ttg_heading;
          }elseif ($list_table[$i] == 'transaksi_ttg_detail'){
            $sql="SELECT a.* FROM ".$table." a   
                inner join inventory.transaksi_ttg_heading b on a.no_ttg = b.no_ttg 
                where a.kode_pt='".$site."' and b.tgl_ttg between '".$periode1."' and '".$periode2."' ".$where_ttg_detail;
          }elseif ($list_table[$i] == 'transaksi_fkb_heading'){
            $sql="SELECT * FROM ".$table."   where kode_pt='".$site."' and tgl_fkb between '".$periode1."' and '".$periode2."' ".$where_skb_heading;
          }elseif ($list_table[$i] == 'transaksi_fkb_detail'){
            $sql="SELECT a.* FROM ".$table." a   
                inner join inventory.transaksi_fkb_heading b on a.no_fkb = b.no_fkb
                where a.kode_pt='".$site."' and b.tgl_fkb between '".$periode1."' and '".$periode2."' ".$where_skb_detail;
          }elseif ($list_table[$i] == 'transaksi_fpb_heading'){
            $sql="SELECT * FROM ".$table."   where kode_pt='".$site."' and tgl_fpb between '".$periode1."' and '".$periode2."' ".$where_spb_heading;
          }elseif ($list_table[$i] == 'transaksi_fpb_detail'){
            $sql="SELECT a.* FROM ".$table." a   
                inner join inventory.transaksi_fpb_heading b on a.no_fpb = b.no_fpb
                where a.kode_pt='".$site."' and b.tgl_fpb between '".$periode1."' and '".$periode2."' ".$where_spb_detail;
          }
         
          // membuat query copy to .csv
          $str = "COPY (".$sql.") TO '".$path."/".$list_table[$i].".csv' DELIMITER '~' CSV;";
          $this->db->query($str);
          $files[$i] = $path."/".$list_table[$i].".csv";
        }    
      }     
      
      $download_name = "inventory.zip";
      //download file
      $this->zip_file($files,$download_name);
      //break;
    }

    function zip_file($files,$download_name){

       //$explode = explode(".",basename($file));
       //if (!is_file($files)) { die("<b>404 File not found!</b>"); }
       
       $filename = $download_name;
       $zip = new ZipArchive;
       $zip->open($filename, ZipArchive::CREATE);
       foreach ($files as $file) {
        if(file_exists($file)){
        $zip->addFromString(basename($file),  file_get_contents($file));  
        }
        else{
         echo"file does not exist";
        }
        unlink($file);
       }
       $zip->close();
     
       $len = filesize($filename);
       $file_extension = strtolower(substr(strrchr($filename,"."),1));
       $ctype="application/force-download";
       header("Pragma: public");
       header("Expires: 0");
       header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
       header("Cache-Control: public");
       header("Content-Description: File Transfer");
       header("Content-Type: $ctype");
       $header="Content-Disposition: attachment; filename=".$filename.";";
       header($header );
       header("Content-Transfer-Encoding: binary");
       header("Content-Length: ".$len);
       @readfile($filename);
       unlink($filename);

    }

    public function rmdir_recursive($dir) {
      foreach(scandir($dir) as $file) {
         if ('.' === $file || '..' === $file) continue;
         if (is_dir("$dir/$file")){
            rmdir_recursive("$dir/$file");
         }else{
            unlink("$dir/$file");
            
         } 
     }   
     rmdir($dir);
    }

    public function getAmount($money)
    {
    
    if ($money === '0,00' || $money == '0' || $money ==''){

        return '0';
    } else {
      $cleanString = preg_replace('/([^0-9\.,-])/i', '', $money);

      $onlyNumbersString = preg_replace('/([^0-9\-])/i', '', $money);      

      $separatorsCountToBeErased = strlen($cleanString) - strlen($onlyNumbersString) - 1;

      $stringWithCommaOrDot = preg_replace('/([,\.])/', '', $cleanString, $separatorsCountToBeErased);
      $removedThousendSeparator = preg_replace('/(\.|,)(?=[0-9]{3,}$)/', '',  $stringWithCommaOrDot);

      return (float) str_replace(',', '.', $removedThousendSeparator);
    } 
    
  }
  function barcode($kode)
  {
    $height = isset($_GET['height']) ? (int)$_GET['height'] : '75';  
    $width = isset($_GET['width']) ? (int)$_GET['width'] : '3'; //1,2,3,dst
    $this->load->library('zend');
        $this->zend->load('Zend/Barcode');
    $barcodeOPT = array(
        'text' => $kode, 
        'barHeight'=> $height, 
        'factor'=>$width,
    );


        
      $renderOPT = array();
        $render = Zend_Barcode::factory(
      'code39', 'image', $barcodeOPT, $renderOPT
      )->render();
  }

  function to_text($number){ 
    $number = floor($number);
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

   public function backup_accounting($data){
      //setting parameter
      $files = array();
      if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
        $path = 'C:/xampp/htdocs/SIAP/backup';
      } else {
        $path = '/tmp/backup';
      }
      if (!file_exists($path)) {
          mkdir($path, 7777, true);
      }
    
      if ($data['modul'] == '1'){
        $aksi = 'master';
      }else if ($data['modul'] == '2'){
        $aksi = 'transaksi';
      }else if ($data['modul'] == '3'){
        $aksi = 'all';
      }
      $dbname='accounting_'.$aksi;
      $periode1=$data['periode1'];
      $periode2=$data['periode2'];
      $site=$data['site'];

      // cek apakah master,transaksi atau all
      if ($aksi=='master'){
        // list table apa saja yang ada termasuk master
        $list_table = array('kategori_perkiraan','master_department','master_modul'
                              ,'saldo_awal_kode_perkiraan','saldo_kode_perkiraan',
                              'saldo_kode_aktivitas','setup_bulan','setup_kode_activity',
                              'setup_kode_laba_rugi','setup_kode_perkiraan','setup_lokasi',
                              'setup_otomatis_jurnal','setup_periode_akuntansi','setup_pp',
                              'setup_transaksi','setup_unit_usaha','template_jurnal','tperusahaan');      
      }else if ($aksi == 'transaksi'){
        //list table yang termasuk transaksi
        $list_table = array('transaksi_pp_heading','transaksi_pp_detail','transaksi_voucher_heading'
                             ,'transaksi_voucher_detail','jurnal_memorial_heading','jurnal_memorial_detail');     
      }else if ($aksi == 'all'){
        //list semua table
        $list_table = array('kategori_perkiraan','master_department','master_modul'
                              ,'saldo_awal_kode_perkiraan','saldo_kode_perkiraan',
                              'saldo_kode_aktivitas','setup_bulan','setup_kode_activity',
                              'setup_kode_laba_rugi','setup_kode_perkiraan','setup_lokasi',
                              'setup_otomatis_jurnal','setup_periode_akuntansi','setup_pp',
                              'setup_transaksi','setup_unit_usaha','template_jurnal','tperusahaan',
                              'transaksi_pp_heading','transaksi_pp_detail','transaksi_voucher_heading'
                             ,'transaksi_voucher_detail','jurnal_memorial_heading','jurnal_memorial_detail');     
      }
      // jumlah table yang akan di backup
      $jumlah_table = count($list_table);
      //$back = fopen("$dbname.sql","w");
      $str="";
      //looping table yang akan di backup
      for ($i=0; $i < $jumlah_table ; $i++) { 
        if (in_array($list_table[$i], $list_table)){  
          $table="accounting.".$list_table[$i]; 
          $table_temp = 'temp.'.$list_table[$i];
          $sql="SELECT * FROM ".$table." where kode_pt='".$site."'";
          // query select table yang akan d backup
          if ($list_table[$i] == 'transaksi_pp_heading' ){
            $sql="SELECT * FROM ".$table." where kode_pt='".$site."' and tgl_transaksi between '".$periode1."' and '".$periode2."'";
          }elseif ($list_table[$i] == 'transaksi_pp_detail'){
            $sql="SELECT a.* FROM ".$table." a   
                inner join accounting.transaksi_pp_heading b on a.no_transaksi = b.no_transaksi 
                where a.kode_pt='".$site."' and b.tgl_transaksi between '".$periode1."' and '".$periode2."' ";
          }elseif ($list_table[$i] == 'transaksi_voucher_heading'){
            $sql="SELECT * FROM ".$table."   where kode_pt='".$site."' and tgl_transaksi between '".$periode1."' and '".$periode2."'";
          }elseif ($list_table[$i] == 'transaksi_voucher_detail'){
            $sql="SELECT a.* FROM ".$table." a   
                inner join accounting.transaksi_voucher_heading b on a.no_transaksi = b.no_transaksi 
                where a.kode_pt='".$site."' and b.tgl_transaksi between '".$periode1."' and '".$periode2."'";
          }elseif ($list_table[$i] == 'jurnal_memorial_heading' ){
            $sql="SELECT * FROM ".$table."   where kode_pt='".$site."' and tgl_jurnal between '".$periode1."' and '".$periode2."'";
          }elseif ($list_table[$i] == 'jurnal_memorial_detail'){
            $sql="SELECT a.* FROM ".$table." a   
                inner join accounting.jurnal_memorial_heading b on a.no_jurnal = b.no_jurnal 
                where a.kode_pt='".$site."' and b.tgl_jurnal between '".$periode1."' and '".$periode2."' ";
          }elseif ($list_table[$i] == 'kategori_perkiraan' || $list_table[$i] == 'master_department'
                    || $list_table[$i] == 'master_modul' || $list_table[$i] == 'setup_bulan'
                    || $list_table[$i] == 'setup_pp' || $list_table[$i] == 'tperusahaan'){
              $sql="SELECT * FROM ".$table;
          }

         
          // membuat query copy to .csv
          $str = "COPY (".$sql.") TO '".$path."/".$list_table[$i].".csv' DELIMITER '~' CSV;";
          $this->db->query($str);
          $files[$i] = $path."/".$list_table[$i].".csv";
        }    
      }     
      //print_r ($files);
      $download_name = "accounting_".$aksi.".zip";
      //download file
      $this->zip_file($files,$download_name);
      //break;
    }

    public function backup_spk($data){
      //setting parameter
      $files = array();
      if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
        $path = 'C:/xampp/htdocs/SIAP/backup';
      } else {
        $path = '/tmp/backup';
      }
      if (!file_exists($path)) {
          mkdir($path, 7777, true);
      }
    
      if ($data['modul'] == '1'){
        $aksi = 'master';
      }else if ($data['modul'] == '2'){
        $aksi = 'transaksi';
      }else if ($data['modul'] == '3'){
        $aksi = 'all';
      }
      $dbname='spk_'.$aksi;
      $periode1=$data['periode1'];
      $periode2=$data['periode2'];
      $site=$data['site'];
      $kode_kontraktor = $data['kode_kontraktor'] ; 
      $no_ppk = $data['no_ppk'] ; 
      $no_kontrak = $data['no_kontrak']; 
      $no_bahp = $data['no_bahp'] ; 

      // cek apakah master,transaksi atau all
      if ($aksi=='master'){
        // list table apa saja yang ada termasuk master
        $list_table = array('master_detail_pekerjaan','master_harga_aktivitas_kontraktor','master_jenis_kontrak'
                              ,'master_kontraktor');      
      }else if ($aksi == 'transaksi'){
        //list table yang termasuk transaksi
        $list_table = array('bapp_heading','bapp_detail','kontrak_heading','kontrak_detail','ppk_heading','ppk_detail',
                            'tahk_heading','tahk_detail');     
      }else if ($aksi == 'all'){
        //list semua table
        $list_table = array('bapp_heading','bapp_detail','kontrak_heading','kontrak_detail','ppk_heading','ppk_detail',
                            'tahk_heading','tahk_detail','master_detail_pekerjaan','master_harga_aktivitas_kontraktor','master_jenis_kontrak'
                              ,'master_kontraktor');     
      }
      // jumlah table yang akan di backup
      $jumlah_table = count($list_table);
      //$back = fopen("$dbname.sql","w");
      $str="";
     
      //looping table yang akan di backup
      for ($i=0; $i < $jumlah_table ; $i++) { 
        if (in_array($list_table[$i], $list_table)){  
          $table="spk.".$list_table[$i]; 
          $table_temp = 'temp.'.$list_table[$i];
          $sql="SELECT * FROM ".$table." where kode_pt='".$site."'";
          // query select table yang akan d backup
          if ($list_table[$i] == 'ppk_heading' ){
             $where="";
            if($no_ppk != ''){
                $where = " and no_ppk='".$no_ppk."'";
            }
            if($kode_kontraktor != ''){
                $where .= " and kode_kontraktor='".$kode_kontraktor."'";
            }
            $sql="SELECT * FROM ".$table." where kode_pt='".$site."' and tgl_ppk between '".$periode1."' and '".$periode2."' ".$where;
          }elseif ($list_table[$i] == 'ppk_detail'){
             $where="";
            if($no_ppk != ''){
                $where = " and a.no_ppk='".$no_ppk."'";
            }
            if($kode_kontraktor != ''){
                $where .= " and a.kode_kontraktor='".$kode_kontraktor."'";
            }
            $sql="SELECT a.* FROM ".$table." a   
                inner join spk.ppk_heading b on a.no_ppk = b.no_ppk 
                where a.kode_pt='".$site."' and b.tgl_ppk between '".$periode1."' and '".$periode2."' ".$where;
          }elseif ($list_table[$i] == 'kontrak_heading'){
             $where="";
            if($no_kontrak != ''){
                $where = " and no_kontrak='".$no_kontrak."'";
            }
            if($kode_kontraktor != ''){
                $where .= " and kode_kontraktor='".$kode_kontraktor."'";
            }
            $sql="SELECT * FROM ".$table."   where kode_pt='".$site."' and tgl_kontrak between '".$periode1."' and '".$periode2."' ".$where;
          }elseif ($list_table[$i] == 'kontrak_detail'){
             $where="";
            if($no_kontrak != ''){
                $where = " and a.no_kontrak='".$no_kontrak."'";
            }
            if($kode_kontraktor != ''){
                $where .= " and a.kode_kontraktor='".$kode_kontraktor."'";
            }
            $sql="SELECT a.* FROM ".$table." a   
                inner join spk.kontrak_heading b on a.no_kontrak = b.no_kontrak                
                where a.kode_pt='".$site."' and b.tgl_kontrak between '".$periode1."' and '".$periode2."' ".$where;
          }elseif ($list_table[$i] == 'bapp_heading' ){
             $where="";
            if($no_bahp != ''){
                $where = " and a.no_bapp='".$no_bahp."'";
            }
            if($kode_kontraktor != ''){
                $where .= " and b.kode_kontraktor='".$kode_kontraktor."'";
            }
            $sql="SELECT a.* FROM ".$table." a   
                  left join spk.kontrak_heading b on a.no_kontrak=b.no_kontrak
                  where a.kode_pt='".$site."' and a.tgl_bapp between '".$periode1."' and '".$periode2."' ".$where;
          }elseif ($list_table[$i] == 'bapp_detail'){
             $where="";
            if($no_bahp != ''){
                $where = " and a.no_bapp='".$no_bahp."'";
            }
            if($kode_kontraktor != ''){
                $where .= " and c.kode_kontraktor='".$kode_kontraktor."'";
            }
            $sql="SELECT a.* FROM ".$table." a   
                inner join spk.bapp_heading b on a.no_bapp = b.no_bapp 
                left join spk.kontrak_heading c on b.no_kontrak=c.no_kontrak
                where a.kode_pt='".$site."' and b.tgl_bapp between '".$periode1."' and '".$periode2."' ";
          }
         
          // membuat query copy to .csv
          $str = "COPY (".$sql.") TO '".$path."/".$list_table[$i].".csv' DELIMITER '~' CSV;";
          $this->db->query($str);
          $files[$i] = $path."/".$list_table[$i].".csv";
        }    
      }     
      //print_r ($files);
      $download_name = "spk_".$aksi.".zip";
      //download file
      $this->zip_file($files,$download_name);
      //break;
    }

  public function save($s){
    $search=array("'",'"','`');
    $replace=array("''",'""','&');
    return str_replace($search, $replace, $s);
  }

  public function TanggalIndo($date){
    if($date != ''){
      $BulanIndo = array("Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");
   
    $tahun = substr($date, 6, 4);
    $bulan = substr($date, 3, 2);
    $tgl   = substr($date, 0, 2);
   
    $result = $tgl . " " . $BulanIndo[(int)$bulan-1] . " ". $tahun;     
    }else{
      $result = '';
    }
    
    return($result);
  }
  public function HariIndo($day){
    $hariIndo = array("Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu", "Minggu");
    $result = $hariIndo[(int)$day-1] ;   
    return($result);
  }

  public function bulanIndo($month){
    $BulanIndo = array("Januari", "Februari", "Maret", "April", "Mei", "Juni", "juli", "Agustus", "September", "Oktober", "November", "Desember");
    $month = ltrim($month,"0");
    $result = $BulanIndo[$month-1] ;   
    return($result);
  }

  public function cekFlag($table,$condition){
    $query = $this->db->query("select flag from ".$table." where ".$condition);
    $data = $query->result();
    $flag = $data[0]->flag;
    if ($flag == '2'){
      return true;
    }else{
      return false;
    }
  }

  public function selisih_hari($date1,$date2){

    $d1 = explode('/', $date1);
    $d2 = explode('/', $date2);
    $tgl1 = $d1[2]."/".$d1[1]."/".$d1[0]; 
    $tgl2 = $d2[2]."/".$d2[1]."/".$d2[0];  

    $pecah1 = explode("/", $tgl1);
    $date1 = $pecah1[2];
    $month1 = $pecah1[1];
    $year1 = $pecah1[0];



    $pecah2 = explode("/", $tgl2);

    $date2 = $pecah2[2];

    $month2 = $pecah2[1];

    $year2 =  $pecah2[0];


    $jd1 = GregorianToJD($month1, $date1, $year1);

    $jd2 = GregorianToJD($month2, $date2, $year2);



    $selisih = $jd2 - $jd1;

    return $selisih;

  }
  public function convertDateYYMMDD($date){
    $d1 = explode('/', $date);
    $tanggal = $d1[2]."-".$d1[1]."-".$d1[0]; 
    return $tanggal;
  }

  public function explode_time($time) { 
        //explode time and convert into seconds
        if ($time !=''){
                  $time = explode(':', $time);
           $time = $time[0] * 3600 + $time[1] * 60;     
        }

        return $time;
  }

  public function second_to_hhmm($time) { //convert seconds to hh:mm
          $hour = floor($time / 3600);
          $minute = strval(floor(($time % 3600) / 60));
          if ($minute == 0) {
              $minute = "00";
          } else {
              $minute = $minute;
          }
          if (strlen($hour) == 1){
            $hour ='0'.$hour;
          }
          $time = $hour . ":" . $minute;
          return $time;
  }
  public function smart_wordwrap($string, $width = 75, $break = "\n") {
    // split on problem words over the line length
    //print_r('isi string : '.$string);
    //ddie();
    $pattern = sprintf('/([^ ]{%d,})/', $width);
    $output = '';
    $words = preg_split($pattern, $string, -1, PREG_SPLIT_NO_EMPTY | PREG_SPLIT_DELIM_CAPTURE);

    foreach ($words as $word) {
        if (false !== strpos($word, ' ')) {
            // normal behaviour, rebuild the string
            $output .= $word;
        } else {
            // work out how many characters would be on the current line
            $wrapped = explode($break, wordwrap($output, $width, $break));
            $count = $width - (strlen(end($wrapped)) % $width);

            // fill the current line and add a break
            $output .= substr($word, 0, $count) . $//break;

            // wrap any remaining characters from the problem word
            //echo $output;
            //die();
            $output .= wordwrap(substr($word, $count), $width, $break, true);
        }
    }

    // wrap the final output
    return wordwrap($output, $width, $break);
}

  public function cek_transaction($data){
    

    $arrayTable = implode( ',', $data['table']);

    $sql = $this->db->query("select c.relname,d.table_schema
                            from pg_class as c
                                inner join pg_attribute as a on a.attrelid = c.oid
                                left join  information_schema.tables d on d.table_name = c.relname
                            where a.attname = '".$data['field']."' and c.relkind = 'r' and c.relname not in 
                            (".$arrayTable.") and d.table_schema <> 'temp_restore'");
    if ($sql->num_rows() > 0){
      $trans = 0;
      foreach ($sql->result() as $row) {
        $schema = $row->table_schema;
        $table = $schema.".".$row->relname;
        $qry = $this->db->query("select ".$data['field']." from ".$table." where ".$data['field']."='".$data['isi']."'");
        if ($qry->num_rows() > 0){

          $trans +=  1;
        }
      }  
      if($trans > 0){
        return true;
      }else{
        return false;
      }    
    }else{
      return false;
    }
  }

  public function cek_posting($table,$field_posting,$field_transaksi,$tgl_trans,$kode_pt){
    
    // $sql = $this->db->query("select count(*) as jumlah from ".$table." where (".$field_transaksi."  between  '28/04/2017' and   '".$tgl_trans."') and trim(id_posting) ~ '^\d+$' and kode_pt='".$kode_pt."'");
    // $rs = $sql->result();

    // if($rs[0]->jumlah > 0){
    //     $sql2 = $this->db->query("select count(*) as jumlah from ".$table." where ".$field_transaksi." < '".$tgl_trans."' and ".$field_posting." is null and  trim(id_posting) ~ '^\d+$'
    //     						 and kode_pt='".$kode_pt."'");
    //     $rs = $sql->result();
    //     $rs2 = $sql2->result();
    //     if($rs2[0]->jumlah <= 0){
    //       return true;
    //     }else{
    //       return false;
    //     }
    // } else{
    //   return true;
    // }
    return true;
  }

  /** TRUE bila transaksi BELUM disetujui (masih boleh diubah). */
  public function cek_approval($no_trans){
    $sql = $this->db->query("select status from approval where trim(no_transaksi) = ? and status='t'", array(trim((string) $no_trans)));
    if ($sql->num_rows() > 0){
      return false;
    }else{
      return true;
    }
  }

  public function delete_approval($no_trans){
    $sql = $this->db->query("delete from approval where trim(no_transaksi) = ?", array(trim((string) $no_trans)));
    if ($sql){
      return true;
    }else{
      return false;
    }
  }


  public function randomKey($table,$field){
  $v = substr(str_shuffle(str_repeat("0123456789", 10)), 0, 10);
  $sql=$this->db->query("select ".$field." from ".$table." where ".$field." ='".$v."'");
  $num = $sql->num_rows();
  if ($num > 0){
    $this->randomKey();
  }
  return $v;
}

public function create_barcode( $filepath="", $text="0", $size="20", $orientation="horizontal", $code_type="code128", $print=false, $SizeFactor=1 ) {
  $code_string = "";
  // Translate the $text into barcode the correct $code_type
  if ( in_array(strtolower($code_type), array("code128", "code128b")) ) {
    $chksum = 104;
    // Must not change order of array elements as the checksum depends on the array's key to validate final code
    $code_array = array(" "=>"212222","!"=>"222122","\""=>"222221","#"=>"121223","$"=>"121322","%"=>"131222","&"=>"122213","'"=>"122312","("=>"132212",")"=>"221213","*"=>"221312","+"=>"231212",","=>"112232","-"=>"122132","."=>"122231","/"=>"113222","0"=>"123122","1"=>"123221","2"=>"223211","3"=>"221132","4"=>"221231","5"=>"213212","6"=>"223112","7"=>"312131","8"=>"311222","9"=>"321122",":"=>"321221",";"=>"312212","<"=>"322112","="=>"322211",">"=>"212123","?"=>"212321","@"=>"232121","A"=>"111323","B"=>"131123","C"=>"131321","D"=>"112313","E"=>"132113","F"=>"132311","G"=>"211313","H"=>"231113","I"=>"231311","J"=>"112133","K"=>"112331","L"=>"132131","M"=>"113123","N"=>"113321","O"=>"133121","P"=>"313121","Q"=>"211331","R"=>"231131","S"=>"213113","T"=>"213311","U"=>"213131","V"=>"311123","W"=>"311321","X"=>"331121","Y"=>"312113","Z"=>"312311","["=>"332111","\\"=>"314111","]"=>"221411","^"=>"431111","_"=>"111224","\`"=>"111422","a"=>"121124","b"=>"121421","c"=>"141122","d"=>"141221","e"=>"112214","f"=>"112412","g"=>"122114","h"=>"122411","i"=>"142112","j"=>"142211","k"=>"241211","l"=>"221114","m"=>"413111","n"=>"241112","o"=>"134111","p"=>"111242","q"=>"121142","r"=>"121241","s"=>"114212","t"=>"124112","u"=>"124211","v"=>"411212","w"=>"421112","x"=>"421211","y"=>"212141","z"=>"214121","{"=>"412121","|"=>"111143","}"=>"111341","~"=>"131141","DEL"=>"114113","FNC 3"=>"114311","FNC 2"=>"411113","SHIFT"=>"411311","CODE C"=>"113141","FNC 4"=>"114131","CODE A"=>"311141","FNC 1"=>"411131","Start A"=>"211412","Start B"=>"211214","Start C"=>"211232","Stop"=>"2331112");
    $code_keys = array_keys($code_array);
    $code_values = array_flip($code_keys);
    for ( $X = 1; $X <= strlen($text); $X++ ) {
      $activeKey = substr( $text, ($X-1), 1);
      $code_string .= $code_array[$activeKey];
      $chksum=($chksum + ($code_values[$activeKey] * $X));
    }
    $code_string .= $code_array[$code_keys[($chksum - (intval($chksum / 103) * 103))]];

    $code_string = "211214" . $code_string . "2331112";
  } elseif ( strtolower($code_type) == "code128a" ) {
    $chksum = 103;
    $text = strtoupper($text); // Code 128A doesn't support lower case
    // Must not change order of array elements as the checksum depends on the array's key to validate final code
    $code_array = array(" "=>"212222","!"=>"222122","\""=>"222221","#"=>"121223","$"=>"121322","%"=>"131222","&"=>"122213","'"=>"122312","("=>"132212",")"=>"221213","*"=>"221312","+"=>"231212",","=>"112232","-"=>"122132","."=>"122231","/"=>"113222","0"=>"123122","1"=>"123221","2"=>"223211","3"=>"221132","4"=>"221231","5"=>"213212","6"=>"223112","7"=>"312131","8"=>"311222","9"=>"321122",":"=>"321221",";"=>"312212","<"=>"322112","="=>"322211",">"=>"212123","?"=>"212321","@"=>"232121","A"=>"111323","B"=>"131123","C"=>"131321","D"=>"112313","E"=>"132113","F"=>"132311","G"=>"211313","H"=>"231113","I"=>"231311","J"=>"112133","K"=>"112331","L"=>"132131","M"=>"113123","N"=>"113321","O"=>"133121","P"=>"313121","Q"=>"211331","R"=>"231131","S"=>"213113","T"=>"213311","U"=>"213131","V"=>"311123","W"=>"311321","X"=>"331121","Y"=>"312113","Z"=>"312311","["=>"332111","\\"=>"314111","]"=>"221411","^"=>"431111","_"=>"111224","NUL"=>"111422","SOH"=>"121124","STX"=>"121421","ETX"=>"141122","EOT"=>"141221","ENQ"=>"112214","ACK"=>"112412","BEL"=>"122114","BS"=>"122411","HT"=>"142112","LF"=>"142211","VT"=>"241211","FF"=>"221114","CR"=>"413111","SO"=>"241112","SI"=>"134111","DLE"=>"111242","DC1"=>"121142","DC2"=>"121241","DC3"=>"114212","DC4"=>"124112","NAK"=>"124211","SYN"=>"411212","ETB"=>"421112","CAN"=>"421211","EM"=>"212141","SUB"=>"214121","ESC"=>"412121","FS"=>"111143","GS"=>"111341","RS"=>"131141","US"=>"114113","FNC 3"=>"114311","FNC 2"=>"411113","SHIFT"=>"411311","CODE C"=>"113141","CODE B"=>"114131","FNC 4"=>"311141","FNC 1"=>"411131","Start A"=>"211412","Start B"=>"211214","Start C"=>"211232","Stop"=>"2331112");
    $code_keys = array_keys($code_array);
    $code_values = array_flip($code_keys);
    for ( $X = 1; $X <= strlen($text); $X++ ) {
      $activeKey = substr( $text, ($X-1), 1);
      $code_string .= $code_array[$activeKey];
      $chksum=($chksum + ($code_values[$activeKey] * $X));
    }
    $code_string .= $code_array[$code_keys[($chksum - (intval($chksum / 103) * 103))]];

    $code_string = "211412" . $code_string . "2331112";
  } elseif ( strtolower($code_type) == "code39" ) {
    $code_array = array("0"=>"111221211","1"=>"211211112","2"=>"112211112","3"=>"212211111","4"=>"111221112","5"=>"211221111","6"=>"112221111","7"=>"111211212","8"=>"211211211","9"=>"112211211","A"=>"211112112","B"=>"112112112","C"=>"212112111","D"=>"111122112","E"=>"211122111","F"=>"112122111","G"=>"111112212","H"=>"211112211","I"=>"112112211","J"=>"111122211","K"=>"211111122","L"=>"112111122","M"=>"212111121","N"=>"111121122","O"=>"211121121","P"=>"112121121","Q"=>"111111222","R"=>"211111221","S"=>"112111221","T"=>"111121221","U"=>"221111112","V"=>"122111112","W"=>"222111111","X"=>"121121112","Y"=>"221121111","Z"=>"122121111","-"=>"121111212","."=>"221111211"," "=>"122111211","$"=>"121212111","/"=>"121211121","+"=>"121112121","%"=>"111212121","*"=>"121121211");

    // Convert to uppercase
    $upper_text = strtoupper($text);

    for ( $X = 1; $X<=strlen($upper_text); $X++ ) {
      $code_string .= $code_array[substr( $upper_text, ($X-1), 1)] . "1";
    }

    $code_string = "1211212111" . $code_string . "121121211";
  } elseif ( strtolower($code_type) == "code25" ) {
    $code_array1 = array("1","2","3","4","5","6","7","8","9","0");
    $code_array2 = array("3-1-1-1-3","1-3-1-1-3","3-3-1-1-1","1-1-3-1-3","3-1-3-1-1","1-3-3-1-1","1-1-1-3-3","3-1-1-3-1","1-3-1-3-1","1-1-3-3-1");

    for ( $X = 1; $X <= strlen($text); $X++ ) {
      for ( $Y = 0; $Y < count($code_array1); $Y++ ) {
        if ( substr($text, ($X-1), 1) == $code_array1[$Y] )
          $temp[$X] = $code_array2[$Y];
      }
    }

    for ( $X=1; $X<=strlen($text); $X+=2 ) {
      if ( isset($temp[$X]) && isset($temp[($X + 1)]) ) {
        $temp1 = explode( "-", $temp[$X] );
        $temp2 = explode( "-", $temp[($X + 1)] );
        for ( $Y = 0; $Y < count($temp1); $Y++ )
          $code_string .= $temp1[$Y] . $temp2[$Y];
      }
    }

    $code_string = "1111" . $code_string . "311";
  } elseif ( strtolower($code_type) == "codabar" ) {
    $code_array1 = array("1","2","3","4","5","6","7","8","9","0","-","$",":","/",".","+","A","B","C","D");
    $code_array2 = array("1111221","1112112","2211111","1121121","2111121","1211112","1211211","1221111","2112111","1111122","1112211","1122111","2111212","2121112","2121211","1121212","1122121","1212112","1112122","1112221");

    // Convert to uppercase
    $upper_text = strtoupper($text);

    for ( $X = 1; $X<=strlen($upper_text); $X++ ) {
      for ( $Y = 0; $Y<count($code_array1); $Y++ ) {
        if ( substr($upper_text, ($X-1), 1) == $code_array1[$Y] )
          $code_string .= $code_array2[$Y] . "1";
      }
    }
    $code_string = "11221211" . $code_string . "1122121";
  }

  // Pad the edges of the barcode
  $code_length = 20;
  if ($print) {
    $text_height = 30;
  } else {
    $text_height = 0;
  }
  
  for ( $i=1; $i <= strlen($code_string); $i++ ){
    $code_length = $code_length + (integer)(substr($code_string,($i-1),1));
        }

  if ( strtolower($orientation) == "horizontal" ) {
    $img_width = $code_length*$SizeFactor;
    $img_height = $size;
  } else {
    $img_width = $size;
    $img_height = $code_length*$SizeFactor;
  }

  $image = imagecreate($img_width, $img_height + $text_height);
  $black = imagecolorallocate ($image, 0, 0, 0);
  $white = imagecolorallocate ($image, 255, 255, 255);

  imagefill( $image, 0, 0, $white );
  if ( $print ) {
    imagestring($image, 5, 31, $img_height, $text, $black );
  }

  $location = 10;
  for ( $position = 1 ; $position <= strlen($code_string); $position++ ) {
    $cur_size = $location + ( substr($code_string, ($position-1), 1) );
    if ( strtolower($orientation) == "horizontal" )
      imagefilledrectangle( $image, $location*$SizeFactor, 0, $cur_size*$SizeFactor, $img_height, ($position % 2 == 0 ? $white : $black) );
    else
      imagefilledrectangle( $image, 0, $location*$SizeFactor, $img_width, $cur_size*$SizeFactor, ($position % 2 == 0 ? $white : $black) );
    $location = $cur_size;
  }
  
  // Draw barcode to the screen or save in a file
  if ( $filepath=="" ) {
    header ('Content-type: image/png');
    imagepng($image);
    imagedestroy($image);
  } else {
    imagepng($image,$filepath);
    imagedestroy($image);   
  }
}

public function center_text($string, $font_size){

            $fontname = './font/arialbd.ttf';

            $image_width = 232;
            $dimensions = imagettfbbox($font_size, 0, $fontname, $string);
            
            return ceil(($image_width - $dimensions[4]) / 2);               
  }
public function create_approved($id,$tgl){
    
    $fontname = './font/arialbd.ttf';
    $my_img = imagecreate( 300, 180 );
    $background = imagecolorallocate( $my_img, 255, 255, 255 );
    $text_coloura = imagecolorallocate( $my_img, 255, 255, 255 );
    $line_colour = imagecolorallocate( $my_img, 10 , 10, 10 );
    imagerectangle($my_img, 0, 0, 230, 114, $text_coloura);

    $tgl= trim($tgl);

    if (strlen($tgl) > 20){
       $word = wordwrap($tgl,20,"\n");
    }else{
      $word=$tgl;
    }   
    $x = $this->center_text($word, '13'); 
    // Add the text
    $text_colourb = imagecolorallocate( $my_img, 0, 0, 0 );
    imagettftext($my_img, 13, 0, $x, 20, $text_colourb, $fontname, $word);    
    
    $path = "./img/approved.jpg";
    $data = file_get_contents($path);
    // echo $data;
    // die();
    $base64 = base64_encode($data);
    $decode = base64_decode($base64);
    $fotoxx=imagecreatefromstring($decode);  
    $ww = imagesx($fotoxx);
    $hh= imagesy($fotoxx);
    imagecopyresized ($my_img, $fotoxx, 45, 25, 0, 0, 150, 90, $ww, $hh);   

    $id_str= trim("ID: ".$id);

    if (strlen($id_str) > 20){
       $word = wordwrap($id_str,20,"\n");
    }else{
      $word=$id_str;
    }   
    $x = $this->center_text($word, '13'); 

    imagettftext($my_img, 13, 0, $x, 140, $text_colourb, $fontname, $word);
    $file="./barcode/approved.png";
    imagejpeg( $my_img ,$file);
    
  }

  public function add_approval($data){
    //$this->db->query("delete from approval where no_transaksi='".$data['no_transaksi']."'"); 
    $this->db->query("insert into approval values ('".$data['site']."','".$data['no_npk']."','".$data['modul']."','".$data['no_transaksi']."',null,'f','".$data['tingkat']."','".$data['url_doc']."','',now(),null,'".$data['table']."','".$data['field']."','f','1')");
    
    $sql = $this->db->query("select e_mail,nama from payroll.master_biodata where no_npk='".trim($data['no_npk'])."' and e_mail  like '%@%'");
    if($sql->num_rows() > 0 ){
      $row=$sql->result();
      // untuk testing default email aditya nugraha

      // if( $_SERVER['REMOTE_ADDR']== '::1' or  $_SERVER['REMOTE_ADDR']=='localhost'){
    //$data['email'] = "nugraha.aditya6989@gmail.com";
      // }else{
      //YANG PERTAMA APPROVE SEND EMAIL YANG LAIN NUNGGU APPROVE BAWAHAN
      $query=$this->db->query("select no_transaksi from approval where no_transaksi='".$data['no_transaksi']."'");

      if(isset($data['send']) && $data['send'] == 'true'){
        $data['email'] = $row[0]->e_mail;
        // }    
        $data['nama'] = $row[0]->nama;
        $now = date('d/m/Y');
        $data['tanggal'] = $this->tool_model->TanggalIndo($now);

        //email notification

        if(trim($data['email']) != '' && trim($data['email']) != '-'){
        	$this->email($data);
        }
      }
      
    }
    if($sql){
      return true;
    }else{
      return false;
    }
  }

  public function email($data,$type =''){

    if($type=="follow_up"){
      $subject ="Dokuman dibawah ini sudah disetujui dan memerlukan follow up dari anda :";
      $footer  ="Silahkan teruskan ke transaksi selanjutnya";
    }else if($type=='approved'){
      $subject ="Dokuman dibawah ini sudah disetujui :";
      $footer  ="Silahkan cetak dokumen sebelum diteruskan ke transaksi selanjutnya";
    }else{
      $subject ="Dokuman dibawah ini memerlukan persetujuan dari anda :";
      $footer  ="Mohon untuk melakukan persetujuan pada website SIAP v2.0 ";
    }
    

    $this->load->library('email');
    //Create the Transport
    $transport = Swift_SmtpTransport::newInstance('mail.ciputraplantation.co.id', 465, "ssl")
    ->setUsername('no-reply@ciputraplantation.co.id')
    ->setPassword('!admin*cpi2018')
    ;

    $subjectEmail = "Permohonan Persetujuan ".$data['modul'];
     try
     {
      // Create the mailer and message objects
      $mailer = Swift_Mailer::newInstance($transport);
      

      //Create a message
      $message = Swift_Message::newInstance($subjectEmail)
      ->setFrom(array('siap@ciputraplantation.co.id' => 'siap@ciputraplantation.co.id'))
      ->setTo(array($data['email']))
      ->setBody(
        '<html>' .
        ' <head></head>' .
        ' <body>' .
        
        "<div style='padding-top:0;padding-right:0;padding-bottom:0;padding-left:0;margin-top:0;margin-right:0;margin-bottom:0;margin-left:0;background:#fafafa;color:#444444'>" .
        "<table cellpadding='0' cellspacing='0' width='100%' style='width:100%;background:#fafafa;font-size:16px;line-height:20px;color:#444444;font-family:&#39;Helvetica Neue&#39;,Helvetica,Arial,Geneva,sans-serif'>" .
        "<tbody><tr><td>" .
        "<table width='700'; align='center' cellpadding='0' cellspacing='0' style='border:1px solid #e0e0e0;background:white;'>" .
        "<tbody><tr>" .
        "<td style='border-bottom:1px solid #e0e0e0;padding:25px'>" .
        "<img src='http://36.37.111.210:8085/siap/img/logo_blue.png' alt='ciputraplantation' width='500px'>" .
        "</td>" .
        "</tr>" .
        "<tr>" .
        "<td style='border-bottom:0px solid #e0e0e0;padding:25px'>Yth, ".$data['nama']."</td>" .
        "</tr>" .
        "<tr>" .
        "<td style='border-bottom:0px solid #e0e0e0;padding:5px 25px 10px 25px'>".$subject."</td>" .
        "</tr>" .
        "<tr>" .
        "<td style='border-bottom:0px solid #e0e0e0;padding:5px 25px 5px 40px'>Nama &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:".$data['modul']."</td>" .
        "</tr>" .
        "<tr>" .
        "<td style='border-bottom:0px solid #e0e0e0;padding:5px 25px 5px 40px'>No. Transaksi &nbsp;&nbsp;: ".$data['no_transaksi']."</td>" .
        "</tr>" .
        "<tr>" .
        "<td style='border-bottom:0px solid #e0e0e0;padding:5px 25px 0px 40px'>Tgl. Pengajuan : ".$data['tanggal']."</td>" .
        "</tr>" .
        "<tr>" .
        "<td style='border-bottom:0px solid #e0e0e0;padding:15px 25px 30px 25px'>".$footer."</td>" .
        "</tr>" .
        "<tr><td>" .
        "<table cellpadding='0' cellspacing='0' width='100%' style='width:100%;background:#f5f8fa;font-size:12px'><tbody><tr>" .
        "<td style='border-bottom:1px solid #e0e0e0;padding:20px 25px'>" .
        "<p style='font-weight:lighter;color:#77868c'></p>" .
        "</td>" .
        "<td style='border-bottom:1px solid #e0e0e0;font-size:30px;font-weight:bold;color:#a3b7bf'></td>" .
        "<td style='text-align:right;border-bottom:1px solid #e0e0e0;padding:20px 25px'>" .
        "<a href='http://apps.ciputraplantation.co.id/siap/' style='text-decoration:none;font-size:14px;color:#e6f2f7;text-transform:uppercase;font-weight:bold;letter-spacing:2px;background-color:#29556a;border-style:solid;display:inline-block;border-width:15px 25px;border-color:#29556a;white-space:nowrap' target='_blank'>Go to Apps</a>" .
        "</td>" .
        "</tr>" .
        "</tbody>" .
        "</table></td></tr>" .
        "<tr><td style='padding:25px;border-bottom:3px solid #f5f5f5';font-family:Georgia,serif;>" .
        "<p><br>ICT Division <br>PT. Ciputra Plantation Indonesia</p>" .
        "<p style='font-size:12px;color:#888888;line-height:1.5em'>" .
        "<span style='color:#bbbbbb;font-family:Georgia,serif;font-style:italic'>This message was sent to you by</span>" .
        "<br>PT.Ciputra Plantation Indonesia<br>Jln. Anggrek Neli Murni No. A2 <br>Kel. Kemanggisan, Kec. Palmerah<br> Jakarta Barat, 11480".
        
        "<p style='font-size:12px'>" .
        "</p>" .
        "</td></tr>" .
        "</tbody>" .
        
        
        ' </body>' .
        '</html>',
          'text/html' //Mark the content-type as HTML
        );
     
      //Send the message
   $mailer->send($message); 
      return true;
   }catch (phpmailerException $e) {
      //echo $e->errorMessage(); //Pretty error messages from PHPMailer
    } catch (Exception $e) {
      //echo $e->getMessage(); //Boring error messages from anything else!
    }
  }

  public function store_cache($param='',$type='',$name=''){
    $memcache = new Memcache;
    $memcache->connect("localhost",11211);
    $cache = $memcache->get('master_biodata_ttd');

    $where='';

    if(isset($param['kode_pt']) && $param['kode_pt'] !=''){
      $where .=" and a.kode_pt='".$param['kode_pt']."'";
    }


    //filter PT
    $query = $this->db->query("SELECT a.Kode_pt FROM accounting.tperusahaan a WHERE a.grup_detail='D' ".$where);
    foreach ($query->result() as $row) {
      //add data biodata
      $cache_bio = $memcache->get('master_biodata_ttd_'.$row->kode_pt);
      if( (!$cache_bio) || (($type=='reload') && ($name=='master_biodata'))){
        $data['kode_pt'] = $row->kode_pt;
        $data_bio = $this->payroll_model->list_biodata_short($data);
        $memcache->set('master_biodata_ttd_'.$row->kode_pt, $data_bio, NULL, 36000);      
      }
      //EOF Biodata

      //add data blok
      $cache_blok = $memcache->get('master_blok_'.$row->kode_pt);
      if( (!$cache_blok) || (($type=='reload')&& ($name=='master_blok'))) {
        $data['kode_pt'] = $row->kode_pt;
        $data['is_marihat']='true';
        $data_blok = $this->landclear_model->getMasterBlok($data);
        $memcache->set('master_blok_'.$row->kode_pt, $data_blok, NULL, 36000);      
      }
      //EOF blok
        
    }

    //all  PT bio
    $cache_bio = $memcache->get('master_biodata_ttd');
    if((!$cache_bio) || (($type=='reload')&& ($name=='master_biodata'))) {
      $data['kode_pt'] = $row->kode_pt;
      $data_bio = $this->payroll_model->list_biodata_short($data);
      $memcache->set('master_biodata_ttd', $data_bio, NULL, 36000);      
    }
     //all  PT blok
    $data['kode_pt']='';
    $data['is_marihat']='true';
    $cache_blok = $memcache->get('master_blok');
    if((!$cache_blok) || (($type=='reload')&& ($name=='master_blok'))) {
      $data_blok = $this->landclear_model->getMasterBlok($data);    
      $memcache->set('master_blok', $data_blok, NULL, 36000); 
    }
  }

   public function cek_hor($data ) {     
    $query = $this->db->query("SELECT a.bagian,b.nama_organisasi FROM payroll.master_biodata a 
                                left join payroll.master_kelompok_organisasi b on a.bagian=b.kode_organisasi and b.kelompok_organisasi='6' 
                                where a.no_npk in (".$data.") and trim(b.nama_organisasi) = 'HEAD OF REGION'
                              ");
    if ($query->num_rows() > 0) {
      return true;
    }else{
      return false;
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
                                WHERE a.NO_KONTRAK='".$data['no_kontrak']."' and a.no_kontrak in ( '002/10221/KP/KL/2/1/05-2017.2-181'
                                                                                                  ,'001/10221/KP/KL/2/1/05-2017.2-181'
                                                                                                  ,'003/10221/KP/KL/2/1/05-2017.2-181'
                                                                                                  ,'004/10221/KP/KL/2/1/05-2017.2-181'
                                                                                                  ,'005/10221/KP/KL/2/1/05-2017.2-181'
                                                                                                  ,'010/10221/KP/KL/2/1/05-2017.2-181'
                                                                                                  ,'009/10221/KP/KL/2/1/05-2017.2-181'
                                                                                                  ,'008/10221/KP/KL/2/1/05-2017.2-181'
                                                                                                  ,'007/10221/KP/KL/2/1/05-2017.2-181'
                                                                                                  ,'006/10221/KP/KL/2/1/05-2017.2-181'
                                                                                                  ,'011/10221/KP/KL/2/1/05-2017.2-181'
                                                                                                  ,'012/10221/KP/KL/2/1/05-2017.2-181'
                                                                                                  ,'014/10221/KP/KL/2/1/05-2017.2-181'
                                                                                                  ,'013/10221/KP/KL/2/1/05-2017.2-181'
                                                                                                  ,'017/10221/KP/KL/2/1/05-2017.2-181'
                                                                                                  ,'016/10221/KP/KL/2/1/05-2017.2-181'
                                                                                                  ,'015/10221/KP/KL/2/1/05-2017.2-181'
                                                                                                  ,'018/10221/KP/KL/2/1/05-2017.2-181'
                                                                                                  ,'019/10221/KP/KL/2/1/05-2017.2-181'
                                                                                                  ,'024/10221/KP/KL/2/1/05-2017.2-181'
                                                                                                  ,'023/10221/KP/KL/2/1/05-2017.2-181'
                                                                                                  ,'022/10221/KP/KL/2/1/05-2017.2-181'
                                                                                                  ,'021/10221/KP/KL/2/1/05-2017.2-181'
                                                                                                  ,'020/10221/KP/KL/2/1/05-2017.2-181'
                                                                                                  ,'026/10221/KP/KL/2/1/05-2017.2-181'
                                                                                                  ,'025/10221/KP/KL/2/1/05-2017.2-181'
                                                                                                  ,'031/10221/KP/KL/2/1/05-2017.2-181'
                                                                                                  ,'033/10221/KP/KL/2/1/05-2017.2-181'
                                                                                                  ,'032/10221/KP/KL/2/1/05-2017.2-181'
                                                                                                  ,'030/10221/KP/KL/2/1/05-2017.2-181'
                                                                                                  ,'029/10221/KP/KL/2/1/05-2017.2-181'
                                                                                                  ,'028/10221/KP/KL/2/1/05-2017.2-181'
                                                                                                  ,'027/10221/KP/KL/2/1/05-2017.2-181'
                                                                                                  ,'038/10221/KP/KL/2/1/05-2017.2-181'
                                                                                                  ,'037/10221/KP/KL/2/1/05-2017.2-181'
                                                                                                  ,'036/10221/KP/KL/2/1/05-2017.2-181'
                                                                                                  ,'035/10221/KP/KL/2/1/05-2017.2-181'
                                                                                                  ,'034/10221/KP/KL/2/1/05-2017.2-181'
                                                                                                  ,'039/10221/KP/KL/2/1/05-2017.2-181'
                                                                                                  ,'001/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'003/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'004/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'002/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'006/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'005/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'007/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'009/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'008/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'011/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'010/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'012/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'015/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'014/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'016/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'017/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'013/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'030/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'029/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'027/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'025/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'026/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'020/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'024/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'023/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'022/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'021/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'019/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'018/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'028/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'040/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'039/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'038/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'037/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'036/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'043/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'041/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'034/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'033/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'031/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'035/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'044/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'032/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'045/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'042/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'046/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'050/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'053/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'051/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'049/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'048/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'047/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'052/10221/PK/KL/2/1/06-2017.2-181'
                                                                                                  ,'008/10221/PK/KL/2/1/07-2017.2-181'
                                                                                                  ,'007/10221/PK/KL/2/1/07-2017.2-181'
                                                                                                  ,'006/10221/PK/KL/2/1/07-2017.2-181'
                                                                                                  ,'005/10221/PK/KL/2/1/07-2017.2-181'
                                                                                                  ,'004/10221/PK/KL/2/1/07-2017.2-181'
                                                                                                  ,'003/10221/PK/KL/2/1/07-2017.2-181'
                                                                                                  ,'002/10221/PK/KL/2/1/07-2017.2-181'
                                                                                                  ,'001/10221/PK/KL/2/1/07-2017.2-181'
                                                                                                  ,'009/10221/PK/KL/2/1/07-2017.2-181'
                                                                                                  ,'012/10221/PK/KL/2/1/07-2017.2-181'
                                                                                                  ,'013/10221/PK/KL/2/1/07-2017.2-181'
                                                                                                  ,'010/10221/PK/KL/2/1/07-2017.2-181'
                                                                                                  ,'011/10221/PK/KL/2/1/07-2017.2-181'
                                                                                                  ,'017/10221/PK/KL/2/1/07-2017.2-181'
                                                                                                  ,'016/10221/PK/KL/2/1/07-2017.2-181'
                                                                                                  ,'015/10221/PK/KL/2/1/07-2017.2-181'
                                                                                                  ,'014/10221/PK/KL/2/1/07-2017.2-181'
                                                                                                  ,'001/10221/PK/KL/2/1/08-2017.2-181'
                                                                                                  ,'005/10221/PK/KL/2/1/08-2017.2-181'
                                                                                                  ,'003/10221/PK/KL/2/1/08-2017.2-181'
                                                                                                  ,'004/10221/PK/KL/2/1/08-2017.2-181'
                                                                                                  ,'006/10221/PK/KL/2/1/08-2017.2-181'
                                                                                                  ,'007/10221/PK/KL/2/1/08-2017.2-181'
                                                                                                  ,'008/10221/PK/KL/2/1/08-2017.2-181'
                                                                                                  ,'002/10221/PK/KL/2/1/08-2017.2-181'
                                                                                                  ,'011/10221/PK/KL/2/1/08-2017.2-181'
                                                                                                  ,'010/10221/PK/KL/2/1/08-2017.2-181'
                                                                                                  ,'012/10221/PK/KL/2/1/08-2017.2-181'
                                                                                                  ,'013/10221/PK/KL/2/1/08-2017.2-181'
                                                                                                  ,'014/10221/PK/KL/2/1/08-2017.2-181'
                                                                                                  ,'015/10221/PK/KL/2/1/08-2017.2-181'
                                                                                                  ,'001/10222/KP/KL/2/1/05-2017.2-181'
                                                                                                  ,'001/10222/PK/KL/2/1/07-2017.2-181'
                                                                                                  ,'002/10222/PK/KL/2/1/07-2017.2-181'
                                                                                                  ,'002/10211/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'003/10211/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'005/10211/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'006/10211/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'008/10211/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'009/10211/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'010/10211/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'011/10211/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'012/10211/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'007/10211/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'013/10211/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'014/10211/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'016/10211/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'021/10211/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'017/10211/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'019/10211/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'020/10211/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'024/10211/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'026/10211/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'025/10211/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'015/10211/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'022/10211/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'001/10211/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'004/10211/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'018/10211/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'030/10211/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'027/10211/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'028/10211/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'023/10211/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'029/10211/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'032/10211/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'034/10211/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'041/10211/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'040/10211/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'039/10211/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'036/10211/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'033/10211/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'038/10211/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'042/10211/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'043/10211/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'035/10211/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'031/10211/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'037/10211/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'045/10211/PK/KL/2/1/05-2017.2-213'
                                                                                                  ,'047/10211/PK/KL/2/1/05-2017.2-213'
                                                                                                  ,'057/10211/PK/KL/2/1/05-2017.2-213'
                                                                                                  ,'055/10211/PK/KL/2/1/05-2017.2-213'
                                                                                                  ,'054/10211/PK/KL/2/1/05-2017.2-213'
                                                                                                  ,'053/10211/PK/KL/2/1/05-2017.2-213'
                                                                                                  ,'052/10211/PK/KL/2/1/05-2017.2-213'
                                                                                                  ,'051/10211/PK/KL/2/1/05-2017.2-213'
                                                                                                  ,'050/10211/PK/KL/2/1/05-2017.2-213'
                                                                                                  ,'049/10211/PK/KL/2/1/05-2017.2-213'
                                                                                                  ,'048/10211/PK/KL/2/1/05-2017.2-213'
                                                                                                  ,'056/10211/PK/KL/2/1/05-2017.2-213'
                                                                                                  ,'044/10211/PK/KL/2/1/05-2017.2-213'
                                                                                                  ,'058/10211/PK/KL/2/1/05-2017.2-213'
                                                                                                  ,'059/10211/PK/KL/2/1/05-2017.2-213'
                                                                                                  ,'046/10211/PK/KL/2/1/05-2017.2-213'
                                                                                                  ,'001/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'010/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'009/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'008/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'007/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'006/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'005/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'004/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'003/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'002/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'013/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'011/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'015/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'014/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'016/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'018/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'017/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'012/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'022/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'020/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'019/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'026/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'025/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'024/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'023/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'027/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'038/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'039/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'040/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'037/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'036/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'028/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'029/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'030/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'041/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'034/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'032/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'021/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'031/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'035/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'042/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'046/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'045/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'044/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'043/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'033/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'050/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'049/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'048/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'052/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'051/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'053/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'047/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'054/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'055/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'056/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'059/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'057/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'058/10211/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'001/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'003/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'005/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'004/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'006/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'009/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'008/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'002/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'007/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'002/10211/PK/KL/2/1/07-2017.2-226'
                                                                                                  ,'011/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'018/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'010/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'012/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'013/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'014/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'015/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'016/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'017/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'019/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'001/10211/PK/KL/2/1/07-2017.2-226'
                                                                                                  ,'021/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'020/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'024/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'025/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'023/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'027/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'026/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'022/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'029/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'028/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'030/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'032/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'033/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'031/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'034/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'038/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'037/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'035/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'039/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'040/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'041/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'052/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'051/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'050/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'049/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'048/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'045/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'046/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'044/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'043/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'042/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'047/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'036/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'057/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'056/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'055/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'054/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'053/10211/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'001/10212/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'002/10212/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'003/10212/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'004/10212/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'007/10212/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'008/10212/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'009/10212/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'010/10212/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'005/10212/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'006/10212/KP/KL/2/1/05-2017.2-213'
                                                                                                  ,'011/10212/PK/KL/2/1/05-2017.2-213'
                                                                                                  ,'001/10212/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'002/10212/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'004/10212/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'003/10212/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'005/10212/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'006/10212/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'007/10212/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'008/10212/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'009/10212/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'010/10212/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'011/10212/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'012/10212/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'013/10212/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'018/10212/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'014/10212/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'017/10212/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'016/10212/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'015/10212/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'019/10212/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'020/10212/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'021/10212/PK/KL/2/1/06-2017.2-213'
                                                                                                  ,'001/10212/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'002/10212/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'003/10212/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'004/10212/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'005/10212/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'006/10212/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'007/10212/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'008/10212/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'009/10212/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'011/10212/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'012/10212/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'013/10212/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'010/10212/PK/KL/2/1/07-2017.2-213'
                                                                                                  ,'001/10411/PK/KL/2/1/06-2017.2-314'
                                                                                                  ,'002/10411/PK/KL/2/1/06-2017.2-314'
                                                                                                  ,'003/10411/PK/KL/2/1/06-2017.2-314'
                                                                                                  ,'004/10411/PK/KL/2/1/06-2017.2-314'
                                                                                                  ,'005/10411/PK/KL/2/1/06-2017.2-314'
                                                                                                  ,'001/10411/PK/KL/2/1/07-2017.2-314'
                                                                                                  ,'002/10411/PK/KL/2/1/07-2017.2-314'
                                                                                                  ,'003/10411/PK/KL/2/1/07-2017.2-314'
                                                                                                  ,'004/10411/PK/KL/2/1/07-2017.2-314'
                                                                                                  ,'005/10411/PK/KL/2/1/07-2017.2-314'
                                                                                                  ,'006/10411/PK/KL/2/1/07-2017.2-314'
                                                                                                  ,'007/10411/PK/KL/2/1/07-2017.2-314'
                                                                                                  ,'008/10411/PK/KL/2/1/07-2017.2-314'
                                                                                                  ,'009/10411/PK/KL/2/1/07-2017.2-314'
                                                                                                  ,'010/10411/PK/KL/2/1/07-2017.2-314'
                                                                                                  ,'011/10411/PK/KL/2/1/07-2017.2-314'
                                                                                                  ,'012/10411/PK/KL/2/1/07-2017.2-314'
                                                                                                  ,'013/10411/PK/KL/2/1/07-2017.2-314'
                                                                                                  ,'014/10411/PK/KL/2/1/07-2017.2-314'
                                                                                                  ,'015/10411/PK/KL/2/1/07-2017.2-314'
                                                                                                  ,'016/10411/PK/KL/2/1/07-2017.2-314'
                                                                                                  ,'017/10411/PK/KL/2/1/07-2017.2-314'
                                                                                                  ,'018/10411/PK/KL/2/1/07-2017.2-314'
                                                                                                  ,'019/10411/PK/KL/2/1/07-2017.2-314'
                                                                                                  ,'020/10411/PK/KL/2/1/07-2017.2-314'
                                                                                                  ,'021/10411/PK/KL/2/1/07-2017.2-314'
                                                                                                  ,'022/10411/PK/KL/2/1/07-2017.2-314'
                                                                                                  ,'023/10411/PK/KL/2/1/07-2017.2-314'
                                                                                                  ,'024/10411/PK/KL/2/1/07-2017.2-314'
                                                                                                  ,'025/10411/PK/KL/2/1/07-2017.2-314'
                                                                                                  ,'026/10411/PK/KL/2/1/07-2017.2-314'
                                                                                                  ,'027/10411/PK/KL/2/1/07-2017.2-314'
                                                                                                  ,'028/10411/PK/KL/2/1/07-2017.2-314'
                                                                                                  ,'029/10411/PK/KL/2/1/07-2017.2-314'
                                                                                                  ,'030/10411/PK/KL/2/1/07-2017.2-314'
                                                                                                  ,'001/10411/PK/KL/2/1/08-2017.2-314'
                                                                                                  ,'002/10411/PK/KL/2/1/08-2017.2-314'
                                                                                                  ,'003/10411/PK/KL/2/1/08-2017.2-314'
                                                                                                  ,'005/10411/PK/KL/2/1/08-2017.2-314'
                                                                                                  ,'006/10411/PK/KL/2/1/08-2017.2-314'
                                                                                                  ,'007/10411/PK/KL/2/1/08-2017.2-314'
                                                                                                  ,'008/10411/PK/KL/2/1/08-2017.2-314'
                                                                                                  ,'009/10411/PK/KL/2/1/08-2017.2-314'
                                                                                                  ,'010/10411/PK/KL/2/1/08-2017.2-314'
                                                                                                  ,'011/10411/PK/KL/2/1/08-2017.2-314'
                                                                                                  ,'012/10411/PK/KL/2/1/08-2017.2-314'
                                                                                                  ,'013/10411/PK/KL/2/1/08-2017.2-314'
                                                                                                  ,'014/10411/PK/KL/2/1/08-2017.2-314'
                                                                                                  ,'004/10411/PK/KL/2/1/08-2017.2-314'
                                                                                                  ,'004/10321/PK/50/2/1/11-2017.2-96'
                                                                                                  ,'003/10321/PK/30/2/1/11-2017.2-96'
                                                                                                  ,'001/10511/PK/50/2/1/11-2017.2-96'
                                                                                                  )");
      if ($query->num_rows() > 0) {
        return $query->result() ;
      }
      else{
        return false;
      }
  }

  public function model_upload_timbangan() {

      $awal = date('d/m/Y H:i:s');
 
      $db_obj = $this->load->database('pabrik',TRUE);
      $connected = $db_obj->initialize();

      // cek database connect atau tidak 
      if (!$connected) {
          $status = "not connected";
          return false; 
      } else {   
          $status = "connected";
          $pabrik = $this->load->database('pabrik', TRUE); // the TRUE paramater tells CI that you'd like to return the database object.
            
             //select timbangan dari pabrik
            $sql = $pabrik->query("select * from pabrik.transaksi_timbangan where (bruto > 0 and  tarra >0  and netto > 0 and tot_weight > 0 ) and   (is_upload ='f' or is_upload is null)");
            foreach ($sql->result() as $row) {
              
              $kode_pt= $row->kode_pt;
              $optionLokasi= $row->lokasi;
              $spb_supplier=$row->spb_supplier;
              $notiket= $row->notiket;
              $tanggal=$row->tgl;
              $no_kendaraan=$row->no_kendaraan;
              $nm_supir=$row->nama_supir;
              $jam_masuk= $row->jam_masuk;
              $jam_keluar=$row->jam_keluar;
              $keterangan=$row->keterangan;
              $foto=$row->foto_masuk1;
              $bruto=$this->tool_model->getAmount($row->bruto);
              $tarra=$this->tool_model->getAmount($row->tarra);
              $netto=$this->tool_model->getAmount($row->netto);
              $potongan=$this->tool_model->getAmount($row->potongan);
              $tot_weight=$this->tool_model->getAmount($row->tot_weight);
              $jml_tandan=$this->tool_model->getAmount($row->jml_tandan);
              $pot_wajib=$this->tool_model->getAmount($row->pot_wajib);
              $pot_pasir=$this->tool_model->getAmount($row->pot_pasir);
              $pot_air=$this->tool_model->getAmount($row->pot_air);
              $pot_bjr=$this->tool_model->getAmount($row->pot_bjr);
              $pot_dura=$this->tool_model->getAmount($row->pot_dura);
              $tkai_pjng=$this->tool_model->getAmount($row->tkai_pjng);
              $tot_pot=$this->tool_model->getAmount($row->tot_pot);     
              $kode_npk1=$row->kode_npk1;
              $kode_npk2=$row->kode_npk2;
              $kode_npk3=$row->kode_npk3;
              $id_posting=$row->id_posting;
              $mentah=$row->mentah;
              $foto_keluar1=$row->foto_keluar1;
              $foto_masuk2=$row->foto_masuk2;
              $foto_keluar2=$row->foto_keluar2;
              $jml_tandan_mentah=$row->jml_tandan_mentah;
              $jml_tandan_dura=$row->jml_tandan_dura;
              $lokasi_buah=$row->lokasi_buah;
              $harga=$row->harga;
              $is_delete=$row->is_delete;
              $subsidi_harga=$row->subsidi_harga;
              $rendeman=$row->rendeman;
              $tipebuah=$row->tipebuah_ext;

              //insert ke server
              $this->db->query("delete from pabrik.transaksi_timbangan where kode_pt='".$kode_pt."' and notiket='".$notiket."'");
              $query2 = $this->db->query("INSERT into pabrik.transaksi_timbangan
                          VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                          array($kode_pt,
                            $notiket,
                            $optionLokasi,
                            $spb_supplier,
                            $tanggal,
                            $no_kendaraan,
                            $nm_supir,
                            $jam_masuk,
                            $jam_keluar,
                            $bruto,
                            $tarra,
                            $potongan,
                            $netto,
                            $jml_tandan,
                            $pot_wajib,
                            $pot_pasir,
                            $pot_air,
                            $pot_bjr,
                            $pot_dura,
                            $tkai_pjng,
                            $tot_pot,
                            $id_posting,
                            null,
                            '0',
                            '0',
                            '0',
                            null,
                            '2',
                            'now()',
                            $tot_weight,
                            $keterangan,
                            $foto,
                            't',
                            $mentah,
                            $foto_keluar1,
                            $foto_masuk2,
                            $foto_keluar2,
                            $jml_tandan_mentah,
                            $jml_tandan_dura,
                            $lokasi_buah,
                            $harga,
                            $is_delete,
                            $subsidi_harga,
                            $rendeman,
                            $tipebuah
                            ));
              //update is upload pabrik
              $pabrik->query("update pabrik.transaksi_timbangan set is_upload='t' where notiket='".$row->notiket."' and kode_pt='".$kode_pt."'");
            }


            //select suplier dari pabrik
           $sql2 = $this->db->query("select * from pabrik.master_suplier");
           $pabrik->query("delete from pabrik.master_suplier");
           foreach ($sql2->result() as $row2) {
            $pabrik->query("INSERT INTO pabrik.master_suplier 
                                            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                                            array($row2->kode_pt,
                                            $row2->kode_suplier,
                                            $row2->nama_suplier,
                                             $row2->telpon,
                                            $row2->alamat_1,
                                            $row2->alamat_2,
                                            $row2->nomor_npwp,
                                            '2',
                                            $row2->up,
                                            $row2->alm_byr1,
                                            $row2->alm_byr2,
                                            $row2->id_posting,
                                            $row2->no_rek,
                                            $row2->nama_rek,
                                            'now()',
                                            $row2->sumber,
                                            $row2->is_upload,
                                            $row2->target_rendeman,
                                            $row2->subsidi,
                                            $row2->kelas,
                                            $row2->ptkp,
                                            $row2->kode_npk1,
                                            $row2->kode_npk2,
                                            $row2->kode_npk3,
                                            $row2->is_approved,
                                            $row2->no_trx));
           }

   
        $akhir = date('d/m/Y H:i:s');

        //$this->db->query("insert into  log_job values ('".$awal."','".$akhir."','".$status."')");

        //echo "Berhasil Bozz";

        //return true;
      
      // }
      /* upload harga */

      // $awal = date('d/m/Y H:i:s');
 
      // $db_obj = $this->load->database('pabrik',TRUE);
      // $connected = $db_obj->initialize();

      // // cek database connect atau tidak 
      // if (!$connected) {
      //     $status = "not connected";
      //     return false; 
      // } else {   
         // $status = "connected";
         // $pabrik = $this->load->database('pabrik', TRUE); // the TRUE paramater tells CI that you'd like to return the database object.
          $pabrik->trans_start();
          //select setup harga dari server
          $kueri = $this->db->query("select * from pabrik.setup_harga");
          $pabrik->query("delete from pabrik.setup_harga");
          foreach($kueri->result() as $row3){
            $pabrik->query("INSERT into pabrik.setup_harga VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?)",
                    array($row3->kode_pt,
                        $row3->tgl,
                        $row3->harga,
                        $row3->id_posting,
                        $row3->insert_date,
                        $row3->lokasi,
                        $row3->nama_file,
                        $row3->flag,
                        $row3->kode_npk1,
                        $row3->kode_npk2,
                        $row3->kode_npk3,
                        $row3->is_approved,
                        $row3->no_trx
                      ));
          }  
        $pabrik->trans_complete();
        $akhir = date('d/m/Y H:i:s');

        $this->db->query("insert into  log_job values ('".$awal."','".$akhir."','".$status."')");

        //echo "Berhasil Bozz";

        return true;
      
      }

  }
  public function model_upload_harga() {

      $awal = date('d/m/Y H:i:s');
 
      $db_obj = $this->load->database('pabrik',TRUE);
      $connected = $db_obj->initialize();

      // cek database connect atau tidak 
      if (!$connected) {
          $status = "not connected";
          return false; 
      } else {   
          $status = "connected";
          $pabrik = $this->load->database('pabrik', TRUE); // the TRUE paramater tells CI that you'd like to return the database object.
          
          //select setup harga dari server
          $kueri = $this->db->query("select * from pabrik.setup_harga");
          $pabrik->query("delete from pabrik.setup_harga");
          foreach($kueri->result() as $row3){
            $pabrik->query("INSERT into pabrik.setup_harga VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?)",
                    array($row3->kode_pt,
                        $row3->tgl,
                        $row3->harga,
                        $row3->id_posting,
                        $row3->insert_date,
                        $row3->lokasi,
                        $row3->nama_file,
                        $row3->flag,
                        $row3->kode_npk1,
                        $row3->kode_npk2,
                        $row3->kode_npk3,
                        $row3->is_approved,
                        $row3->no_trx
                      ));
          }  
        
        $akhir = date('d/m/Y H:i:s');

        $this->db->query("insert into  log_job values ('".$awal."','".$akhir."','".$status."')");

        echo "Berhasil Bozz";

        return true;
      
      }
  }


  public function diff_hour($time_a,$time_b){
    $time1 = strtotime($time_a);
    $y1 = date('Y',$time1);
    $m1 = date('m',$time1);
    $d1 = date('d',$time1);
    $h1 = date('H',$time1);
    $i1 = date('i',$time1);
    $s1 = date('s',$time1);

    $time2 = strtotime($time_b);
    $y2 = date('Y',$time2);
    $m2 = date('m',$time2);
    $d2 = date('d',$time2);
    $h2 = date('H',$time2);
    $i2 = date('i',$time2);
    $s2 = date('s',$time2);


    
        // tentukan waktu tujuan
    $waktu_a = mktime($h1,$i1,$s1,$m1,$d1,$y1);

    // tentukan waktu saat ini
    $waktu_b = mktime($h2,$i2,$s2,$m2,$d2,$y2);
    // hitung selisih kedua waktu
    $selisih_waktu = $waktu_b - $waktu_a;

    // Untuk menghitung jumlah dalam satuan hari:
    $jumlah_menit = floor($selisih_waktu/60);



    return $jumlah_menit;
  }

   public function model_upload_sales() {
      $awal = date('d/m/Y H:i:s');
 
      $db_obj = $this->load->database('local',TRUE);
      $connected = $db_obj->initialize();

      // cek database connect atau tidak 
      if (!$connected) {
          $status = "not connected";
          return false; 
      } else {   
          $status = "connected";      
          
          // sync master suplier            
          $this->sync_master_suplier();
          //EOF sync master suplier
      }
   
      $akhir = date('d/m/Y H:i:s');
      $this->db->query("insert into  log_job values ('".$awal."','".$akhir."','".$status."')");

      //echo "Berhasil Bozz";

      return true;    
  }

  public function read_field($data){
    $sql = $this->db->query("SELECT column_name
                            FROM information_schema.columns
                            WHERE table_schema = '".$data['schema']."'
                              AND table_name   = '".$data['table']."' order by ordinal_position");
    return $sql->result();
  }

  public function sync_master_suplier(){
    $local          = $this->load->database('local', TRUE);
    $data['schema'] = 'sales';
    $data['table']  = 'master_suplier';
    $sql_col        = $this->read_field($data);

    //select supplier dari server
    $sql        = $this->db->query("select * from sales.master_suplier where (is_upload ='f' or is_upload is null) and status='1' ");

    foreach ($sql->result_array() as $row) {
      // inisialisai variable 
       $val_insert = array();
      foreach ($sql_col as $col) {
        array_push($val_insert, $row[$col->column_name]);
      }  
      //EOF inisialisai variable 

      // insert ke pabrik
      $local->trans_start();
      $local->query("delete from sales.master_suplier where kode_suplier='".$row['kode_suplier']."' and kode_pt='".$row['kode_pt']."' and status='1' ");
      $local->query("INSERT INTO sales.master_suplier VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",$val_insert);
      //update update is_upload server
      $this->db->query("update sales.master_suplier set is_upload='t' where kode_suplier='".$row['kode_suplier']."' and kode_pt='".$row['kode_pt']."' and status='1' ");
      //EOF update is_upload server
      $local->trans_complete();
      // EOF insert ke pabrik
      
      
    }
  }

  public function hari_indo($param) {
        $hari = date("D",strtotime($param));
        switch($hari){
          case 'Sun':
            $result = "Minggu";
          break;

          case 'Mon':     
            $result = "Senin";
          break;

          case 'Tue':
            $result = "Selasa";
          break;

          case 'Wed':
            $result = "Rabu";
          break;

          case 'Thu':
            $result = "Kamis";
          break;

          case 'Fri':
            $result = "Jumat";
          break;

          case 'Sat':
            $result = "Sabtu";
          break;
          
          default:
            $result = " ";   
          break;
        }

        return ($result);

    }
  
}
?>