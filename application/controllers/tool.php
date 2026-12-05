<?php
ini_set('memory_limit', '-1');
ini_set('max_execution_time', 0);
session_start(); //we need to start session in order to access it through CI

Class Tool extends CI_Controller {
	function __construct() {
        parent::__construct();
        $this->load->model('tool_model');
        $this->load->model('inventory_model');
         $this->load->model('payroll_model');
        $this->load->model('landclear_model');
        $this->load->model('spk_model');
        $this->load->model('user');
		//if( ! ini_get('date.timezone') )
		//{
			date_default_timezone_set('Asia/Jakarta');
		//}
            
    }

	public function fotoBorongan(){
		$this->tool_model->updateFoto();		
	}

	public function master_suplier_insert(){
		$qry_sales = $this->db->query("SELECT
											A.*,
											b.kode_suplier as ks
										FROM
											inventory.master_suplier A
										LEFT JOIN sales.master_suplier b ON A .kode_suplier = b.kode_suplier
										AND A .kode_pt = b.kode_pt
										WHERE
											b.kode_suplier IS NULL");

		foreach ($qry_sales->result() as $row) {
			$sup_name = str_replace("'", "_", $row->nama_suplier);
			$insert = $this->db->query("INSERT INTO sales.master_suplier (kode_pt,
																kode_suplier,
																nama_suplier,
																telpon,
																alamat_1,
																alamat_2,
																status_npwp,
																nomor_npwp,
																kode_perkiraan,
																flag,
																status,
																insert_date) 
														values ('".$row->kode_pt."',
																'".$row->kode_suplier."',
																'".$sup_name."',
																'".$row->telpon."',
																'".$row->alamat_1."',
																'".$row->alamat_2."',
																'".$row->status_npwp."',
																'".$row->nomor_npwp."',
																'".$row->kode_perkiraan."',
																'".$row->flag."',
																'2',
																'".$row->insert_date."')");
			echo $this->db->last_query().'<br><br>';
			
		}

	}

	// replace string dari tool ms acces to postgree
	public function dumpSql(){
		//read the entire string
		$schema = $this->uri->segment(3);
		$table = $this->tool_model->listTable($schema);
		$strFind = array();
		$path = base_url().'/sql/'.$schema.'.sql';
		$str=file_get_contents($path);
		$i=0;

		$str = str_replace('"', "", $str);
		$str = str_replace("LABA/RUGI","LABA RUGI",$str);
		$str = str_replace("LOKASI TANAH","LOKASI_TANAH",$str);
		$str = str_replace("TGL_UPDATED","INSERT_DATE",$str);
		if ($schema == 'payroll'){
			$str = str_replace("KODE_DEPT","DEPT",$str);
		}
		foreach ($table as $row){	
				$find = strtoupper(str_replace('_', " ", $row->table_name));
				$str  = str_replace($find, $schema.".".$row->table_name, strtoupper($str));
				$str  = str_replace("KET MANDOR","KET_MANDOR",$str);
		}
		//write the entire string
		file_put_contents('./sql/replace.sql', $str);
		//echo "done";
	}

	public function table2excel(){
		
	}

	public function backup(){
		$data['site'] = $this->input->post('site');
		$data['aksi'] = $this->input->post('aksi');
		$data['periode1'] = $this->input->post('periode1');
		$data['periode2'] = $this->input->post('periode2');	
		$schema = $this->input->post('schema');	
		if ($schema == 'payroll'){
			$this->tool_model->backup_payroll($data);	
		}	

	}

	public function restore(){
		$schema = $this->input->post('schema');
		$filename = $_FILES["zip_file"]["name"];
      	$source = $_FILES["zip_file"]["tmp_name"];
      	$type = $_FILES["zip_file"]["type"];
      	if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
	        $dir = FCPATH.'restore/'.preg_replace('/[^a-z_]/', '', strtolower($schema)).'/';
	    } else {
	    	$dir = '/tmp/restore/'.preg_replace('/[^a-z_]/', '', strtolower($schema)).'/';
	    }
     	
     	$name = explode(".", $filename);
     	$accepted_types = array('application/zip', 'application/x-zip-compressed', 'multipart/x-zip', 'application/x-compressed');
     	foreach($accepted_types as $mime_type) {
      	 if($mime_type == $type) {
      	   $okay = true;
      	   break;
     	  } 
     	}
  
	    
	    if(strtolower($name[1]) != 'zip') {
	      $data['msg']  = 'Tipe file harus .zip';
	    }else{
	    	/* PHP current path */
		    $path = $dir;  // absolute path to the directory where zipper.php is in
		    $filenoext = basename ($filename, '.zip');  // absolute path to the directory where zipper.php is in (lowercase)
		    $filenoext = basename ($filenoext, '.ZIP');  // absolute path to the directory where zipper.php is in (when uppercase)
		      
		    $targetdir = $path ; // target directory
		    $targetzip = $path . $filename; // target zip file
		       
		    /* create directory if not exists', otherwise overwrite */
		    /* target directory is same as filename without extension */
		       
		    if (!is_dir($targetdir)) {
			 	mkdir($targetdir, 0777);
		    }        
		       
		    /* here it is really happening */
		       
		    if(move_uploaded_file($source, $targetzip)) {
		       $zip = new ZipArchive();
		       $x = $zip->open($targetzip);  // open the zip file to extract
			    if ($x === true) {
			        $zip->extractTo($targetdir); // place in the directory with same name  
			        $zip->close();
			        unlink($targetzip);
			    }
			    $this->db->trans_start();
				// buka dan baca direktori
				if (is_dir($dir)){
				  if ($dh = opendir($dir)){
				    while (($file = readdir($dh)) !== false){
					    $filesize = filesize($dir.$file);	
					    $zipfile = strpos($file, "zip");
					    if (($filesize > 0) && ($file != '.') && ($file!='..') && ($zipfile == 0)){
					     	$name= explode(".", $file);		
					     	
						    $sql="COPY temp_restore.".$name[0]."
									FROM '".$dir.$file."'
									WITH DELIMITER '~'
									CSV;";
							// rcuncate table temporary
							$this->db->query('truncate  table temp_restore.'.$name[0].' cascade');		
							$this->db->query($sql);
							// select primary key table
							$prim = $this->db->query("select kc.column_name  as kolom
													from  
													    information_schema.table_constraints tc,  
													    information_schema.key_column_usage kc  
													where 
													    tc.constraint_type = 'PRIMARY KEY' 
													    and kc.table_name = tc.table_name and kc.table_schema = tc.table_schema
													    and kc.constraint_name = tc.constraint_name
													    and tc.table_name='".$name[0]."' and tc.table_schema='".$schema."'
													order by 1;");
							$i=0;
							$primary='';
							foreach ($prim->result_array() as $rows){
								$primary[$i] = $rows['kolom'];
								$i++;
							}	
							$str_prim='';
							$str2='';
							//if ($name[0] == 'gaji_detail'){
								//select table temprary
							  	$query = $this->db->query("select * from temp_restore.".$name[0]);	
							    foreach ($query->result_array() as $row) {
							    	$date1 = new DateTime($row['insert_date']);
							    	$count_primary = count($primary);
							    	$str_prim='';
							    	// penggabungan strin primary untuk pengkondisian
							    	for ($j=0; $j <=  $count_primary-1 ; $j++) { 
							    		if ($j != $count_primary-1){
							    			$str_prim .= $primary[$j]."='".str_replace("'", "''", $row[$primary[$j]])."' and ";
							    		}else{
							    			$str_prim .= $primary[$j]."='".str_replace("'", "''", $row[$primary[$j]])."'";	
							    		}							    		
							    	}	
							    	// select table yang akan d restore			    	
							    	$query2 = $this->db->query("select * from ".$schema.".".$name[0]." where ".$str_prim) ;
							    	$data= $query2->result_array();
							    	//persiapan sql insert
						    		$sql_insert = "INSERT INTO ".$schema.".".$name[0]." VALUES ('";
									$sql_insert .= utf8_decode(implode("','",str_replace("'","''",$row)));
									$sql_insert .= "');";
									
									$str2 = str_replace("''","NULL",$sql_insert);
							    	//cek apakah ada data yng sama d table target
							    	if ($query2->num_rows() > 0){
								    	$date2=new DateTime($data[0]['insert_date']);
								    	// cek apakah tanggal d temporary > dari table target
										if ($date1 > $date2){
											// delete recort target replace dengan temporary
											$this->db->query("delete from ".$schema.".".$name[0]." where $str_prim");
											$this->db->query($str2);
										}				    	
									}else{
										// memasukkan data ke table target
										
										$this->db->query($str2);
									}
							    }		
							//}
					    }
				   	
				    }
				    closedir($dh);
				  }

				}
				$this->db->trans_complete();
		 
		        if ($this->db->trans_status() === FALSE) {
		       		$data['msg']  = 'Data gagal di restore';
		        }else{
		       		   		
					$data['msg']  = 'Data berhasil di restore';					
		        }
		    	
		    } else {  
		      	$data['msg']  = 'Data gagal di restore';
		    }
	    }
	     
	    
	    $data['view'] = "payroll/formrestore.php";
	    if ($schema == 'payroll'){
	    	$data['sideMenu'] = "menu/menuPayroll.php";
	    	$this->master->log('Restore Payroll');
	    }else if ($schema == 'sales'){
	    	$data['sideMenu'] = "menu/menuSales.php";
	    	$this->master->log('Restore Sales');
	    }else if ($schema == 'inventory'){
	    	$data['sideMenu'] = "menu/menuProc.php";
	    	$this->master->log('Restore Inventory');
	    }else if ($schema == 'accounting'){
	    	$data['sideMenu'] = "menu/menuAccounting.php";
	    	$this->master->log('Restore Inventory');
	    }else if ($schema == 'spk'){
	    	$data['sideMenu'] = "menu/menuSpk.php";
	    	$this->master->log('Restore Inventory');
	    }				
		
	    $this->load->view('mainmenu',$data);
	}

	public function truncate_schema(){
		$this->db->trans_start();
		$schema = $this->uri->segment(3);
		$table = $this->tool_model->listTable($schema);
		foreach ($table as $row){
			if ((strtoupper($row->table_name) != 'TPERUSAHAAN') && (strtoupper($row->table_name) != 'KATEGORI_PERKIRAAN') && 
				(strtoupper($row->table_name) != 'SETUP_OTOMATIS_JURNAL') && (strtoupper($row->table_name) != 'MASTER_MODUL') &&
				(strtoupper($row->table_name) != 'SETUP_PTKP') && (strtoupper($row->table_name) != 'SETUP_UMP') && (strtoupper($row->table_name) != 'MASTER_KELOMPOK_PEKERJAAN') 
				&& (strtoupper($row->table_name) != 'KONVERSI_TABEL') && (strtoupper($row->table_name) != 'TABEL_SATUAN') ){
				$this->db->query("truncate table ".$schema.".".$row->table_name);
			}			
		}
		$this->db->trans_complete();
		if ($this->db->trans_status() === FALSE) {
	       return false;
	    }else{
	        return true;
	    }
	}

	public function not_balance_pp(){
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
                                WHERE  tph.flag <> 'true'");
		foreach ($query21->result() as $row1){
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

            $nilai_db += intval($query_db->row('jumlah_debet'));
            $nilai_kr += intval($query_kr->row('jumlah_kredit'));
          }
          
          $nilai_vc = $nilai_db - $nilai_kr;
          $nilai_bpu = $query_bpu->row('total');

          if ($nilai_vc != $nilai_bpu) {
            echo $row1->no_transaksi."<bR>";
            $this->db->query("update accounting.transaksi_pp_heading set flag='t' where no_transaksi='".$row1->no_transaksi."'");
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

            $nilai_db += intval($query_db->row('jumlah_debet'));
            $nilai_kr += intval($query_kr->row('jumlah_kredit'));
          }
          
          $nilai_vc = $nilai_db - $nilai_kr;
          $nilai_bpu = $query_bpu->row('total');

          if ($nilai_vc != $nilai_bpu) {
             echo $row1->no_transaksi."<bR>";
             $this->db->query("update accounting.transaksi_pp_heading set flag='t' where no_transaksi='".$row1->no_transaksi."'");
          }
        }        
      } 
	}	

	public function tambah_ke_semua_pt(){

      $this->db->trans_start();

      $query = $this->db->query("select kode_pt from accounting.tperusahaan where option_level='3' and kode_pt <> '10211' ");
      foreach ($query->result() as $row) {

          $this->db->query("insert into accounting.setup_transaksi
                          (kode_transaksi,kode_pt,keterangan,jenis,flag,insert_date)
                          values
                          ('-1','".$row->kode_pt."','SKB TBM 2','-','2',now())");
          $this->db->query("insert into accounting.setup_transaksi
                          (kode_transaksi,kode_pt,keterangan,jenis,flag,insert_date)
                          values
                          ('-2','".$row->kode_pt."','SKB TBM 3','-','2',now())");
          $this->db->query("insert into accounting.setup_transaksi
                          (kode_transaksi,kode_pt,keterangan,jenis,flag,insert_date)
                          values
                          ('0','".$row->kode_pt."','SKB TBM 1','-','2',now())");
          $this->db->query("insert into accounting.setup_transaksi
                          (kode_transaksi,kode_pt,keterangan,jenis,flag,insert_date)
                          values
                          ('003','".$row->kode_pt."','SKB POSTING','-','2',now())");
          $this->db->query("insert into accounting.setup_transaksi
                          (kode_transaksi,kode_pt,keterangan,jenis,flag,insert_date)
                          values
                          ('004','".$row->kode_pt."','TTG POSTING','-','2',now())");
          $this->db->query("insert into accounting.setup_transaksi
                          (kode_transaksi,kode_pt,keterangan,jenis,flag,insert_date)
                          values
                          ('005','".$row->kode_pt."','PENGAJUAN PERJADIN','-','2',now())");
          $this->db->query("insert into accounting.setup_transaksi
                          (kode_transaksi,kode_pt,keterangan,jenis,flag,insert_date)
                          values
                          ('006','".$row->kode_pt."','DEKLARASI PERJADIN','-','2',now())");

       
     }


      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) {
        return false;
      }else{

        return true;
      }
   }

   public function insert_all_checklist(){
   	$qry = $this->db->query("select kode_pt from accounting.tperusahaan");
   	foreach($qry->result() as $row){
   		$this->db->query("INSERT INTO landclearing.master_check_list(
            kode_pt, kode_check_list, keterangan_check_list, status)
    VALUES (".$row->kode_pt.", '101', 'Kwitansi Tidak Layak', '1');
");
   	}
   }

   public function insert_all_jenis_jurnal(){

      $query = $this->db->query("select kode_pt from accounting.tperusahaan where option_level='3' ");
      foreach ($query->result() as $row) {
         $sql = $this->db->query("select kode_transaksi,kode_pt,keterangan,jenis from accounting.setup_transaksi where  kode_pt='10211'");
         foreach ($sql->result() as $row2) {
            $this->db->query("delete from accounting.setup_transaksi 
                            where kode_pt='".$row->kode_pt."' 
                            and kode_transaksi='".$row2->kode_transaksi."'");    
        
            $this->db->query("insert into accounting.setup_transaksi
                          values
                          ('".$row2->kode_transaksi."','".$row->kode_pt."',
                            '".$row2->keterangan."','".$row2->jenis."','2',now())");            
         }

     }
    }

    public function test_dump(){
    	$targetdir = "./sql/";
    	//echo file_get_contents($targetdir."replace.sql");
		$this->db->query(file_get_contents($targetdir."replace.sql"));

    }

    public function alter_table_akses(){
    	$sql = $this->db->query("select inisial from modul order by no_urut_modul,jenis_modul,no_urut");
    	foreach ($sql->result() as $row) {
    		$this->db->query("alter table hak_akses add ".$row->inisial." boolean");
    	}
    }

    



	public function barcode($kode)
	{

		//$kode='P010001';
		// For demonstration purposes, get pararameters that are passed in through $_GET or set to the default value
		$filepath = "";
		$text = trim($kode);
		$size = "50";
		$orientation = "horizontal";
		$code_type = "code39";
		$print = false;
		$sizefactor ="1";

		// This function call can be copied into your project and can be made from anywhere in your code
		$this->tool_model->create_barcode($filepath, $text, $size, $orientation, $code_type, $print, $sizefactor );
	}

	public function email(){

		
		$this->load->library('email');
		//Create the Transport
		$transport = Swift_SmtpTransport::newInstance('mail.ciputraplantation.co.id', 465, "ssl")
		->setUsername('no-reply@ciputraplantation.co.id')
		->setPassword(getenv('SIAP_SMTP_PASSWORD') ?: '') // SIAP: jangan simpan password di kode
		;

		$email = 'nugraha.aditya6989@gmail.com';
		$subjectEmail = "test";
		try
		{
			// Create the mailer and message objects
			$mailer = Swift_Mailer::newInstance($transport);
			
			//Create a message
			$message = Swift_Message::newInstance($subjectEmail)
			->setFrom(array('no-reply@ciputraplantation.co.id' => 'no-reply@ciputraplantation.co.id'))
			->setTo(array($email))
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
				"<td style='border-bottom:0px solid #e0e0e0;padding:25px'>Yth, Aditya Nugraha</td>" .
				"</tr>" .
				"<tr>" .
				"<td style='border-bottom:0px solid #e0e0e0;padding:5px 25px 10px 25px'>Dokuman dibawah ini memerlukan persetujuan dari anda :</td>" .
				"</tr>" .
				"<tr>" .
				"<td style='border-bottom:0px solid #e0e0e0;padding:5px 25px 5px 40px'>Nama &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: Permohonan Perintah Kerja (PPK)</td>" .
				"</tr>" .
				"<tr>" .
				"<td style='border-bottom:0px solid #e0e0e0;padding:5px 25px 5px 40px'>No. Transaksi &nbsp;&nbsp;: 0002/10211/ST/SW/1/1/12-2016.1-110</td>" .
				"</tr>" .
				"<tr>" .
				"<td style='border-bottom:0px solid #e0e0e0;padding:5px 25px 0px 40px'>Tgl. Pengajuan : 30 Desember 2016</td>" .
				"</tr>" .
				"<tr>" .
				"<td style='border-bottom:0px solid #e0e0e0;padding:15px 25px 30px 25px'>Mohon untuk melakukan persetujuan pada website SIAP v2.0</td>" .
				"</tr>" .
				"<tr><td>" .
				"<table cellpadding='0' cellspacing='0' width='100%' style='width:100%;background:#f5f8fa;font-size:12px'><tbody><tr>" .
				"<td style='border-bottom:1px solid #e0e0e0;padding:20px 25px'>" .
				"<p style='font-weight:lighter;color:#77868c'></p>" .
				"</td>" .
				"<td style='border-bottom:1px solid #e0e0e0;font-size:30px;font-weight:bold;color:#a3b7bf'></td>" .
				"<td style='text-align:right;border-bottom:1px solid #e0e0e0;padding:20px 25px'>" .
				"<a href='http://36.37.111.210:8085/siap/' style='text-decoration:none;font-size:14px;color:#e6f2f7;text-transform:uppercase;font-weight:bold;letter-spacing:2px;background-color:#29556a;border-style:solid;display:inline-block;border-width:15px 25px;border-color:#29556a;white-space:nowrap' target='_blank'>Go to Apps</a>" .
				"</td>" .
				"</tr>" .
				"</tbody>" .
				"</table></td></tr>" .
				"<tr><td style='padding:25px;border-bottom:3px solid #f5f5f5';font-family:Georgia,serif;>" .
				"<p><br>ICT Division <br>PT.Ciputra Plantation Indonesia</p>" .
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
		echo "Email success to sent (Trial)  .<br>";
	}
	catch (Exception $e)
	{
		echo $e;
		// handle errors here
		echo "Email failed to sent  (Trial) <br>";
	}
	}

	public function insert_master_suplier(){
		$this->db->query(" insert into (kode_pt,kode_suplier,nama_suplier,telpon,alamat_1,alamat_2,status_npwp,nomor_npwp,flag,status) 
 						   select kode_pt,kode_suplier,nama_suplier,telpon,alamat_1,alamat_2,status_npwp,nomor_npwp,flag,'2' from inventory.master_suplier");
	}
	
	public function test2(){
		// manual connection to Mamcache
		$memcache = new Memcache;
		$memcache->connect("localhost",11211);
	
		$mm =  $memcache->get('master_blok'); 
		 print_r($mm);
	}

	public function test_comm_read(){
		$cmd_str = "MODE COM2: BAUD=9600 PARITY=N DATA=8 STOP=1 XON=OFF TO=OFF OCTS=OFF ODSR=OFF IDSR=OFF RTS=OFF DTR=OFF";
		$output = array();
		exec($cmd_str, $output, $result);
		set_time_limit(0);
		$serial_port = fopen("COM2", "rb");
		$hasil = fgets($serial_port, 2400);
		print_r($hasil);
		fflush($serial_port);
		fclose($serial_port); 


	}

	public function test_comm_write(){
		//for ($i=0; $i <1000000 ; $i++) { 
			// $cmd_str = "MODE COM1: BAUD=9600 PARITY=N DATA=8 STOP=1 XON=OFF TO=OFF OCTS=OFF ODSR=OFF IDSR=OFF RTS=OFF DTR=OFF";
			// $output = array();
			// exec($cmd_str, $output, $result);
			// set_time_limit(0);
		

			// $serial_port = fopen("COM1", "wb");
			// $a = "alhamdulillah";
			// $hasil = fwrite($serial_port,$a);
			// fclose($serial_port); 
		//}
		
exec("mode com2: BAUD=9600 PARITY=n DATA=8 STOP=1 to=off dtr=off rts=off");
$fp =fopen("com2", "w");
//$fp = fopen('/dev/ttyUSB0','r+'); //use this for Linux
fwrite($fp, "string to send"); //write string to serial
fclose($fp);


	}

	 public function fill_batch(){
	  	$qry = $this->db->query("select * from accounting.tperusahaan where option_level='3'");  
	 
	  	foreach ($qry->result() as $row) {
	  		$data['site_id'] = $row->kode_pt;
	  		for ($i=1; $i <=5 ; $i++) { 
	  			$kode  = "B.00".$i;
	  			$batch = "BATCH ".$i;
	  			$this->db->query("insert into batch values ('".$data['site_id']."','".$kode."','".$batch."','f','')");	
	  		}
	  	}
	}

	public function copy_all_setup_maintenance(){

	  	$qry = $this->db->query("select * from accounting.tperusahaan where option_level='3' and kode_pt <> '90111' ");  	
	  	foreach ($qry->result() as $row) {
			$sql = $this->db->query("insert into pabrik.setup_maintenance ( kode_maintenance,bagian ,nama_maintenance,status_transfer,insert_date,kode_pt)
									 select kode_maintenance,bagian ,nama_maintenance,status_transfer,insert_date,'".$row->kode_pt."' from pabrik.setup_maintenance where kode_pt='90111'");  
	  	}
	  	
    }

    public function periode_akuntansi(){
	  	$qry = $this->db->query("select * from accounting.tperusahaan where option_level='3'");  
	 
	  	foreach ($qry->result() as $row) {
	  		$this->db->query("INSERT INTO 
                            accounting.setup_periode_akuntansi ( BULAN, TAHUN, LOKASI, KODE_PT )
                            SELECT BULAN, '2017' AS TAHUN, 
                            '101', '".$row->kode_pt."' AS kode_pt
                            FROM accounting.SETUP_BULAN");
	  	}
	}

	 public function get_weight(){
	   $this->load->helper('file');
	   $string = read_file('./weight/bridge.txt');

	   

	  
	   $content = str_replace(' kg', '', $string);
	   
	    $content = explode(" ", $string);
	  

	   for ($i=0; $i < count($content); $i++) { 
	   		if(is_numeric($content[$i]) && $content[$i] != '99'){
	   			$weight=$content[$i];
	   		}
	   }

	    //$weight = $content[1];
	    //$date = $content[3];
	    //$hour = $content[4];
	   //$date_str = $date." ".$hour;
	   //echo $date_str;
	   //$diff = $this->diff_hour($date_str);
	    //if($diff > 1){
	    	//	$output=array('data'=>'closed');
	    //}else{
	   	$output=array('data'=>trim($weight));
	   //}
		echo json_encode($output);

	   //return trim($weight);
	}

	 public function insert_weight(){
	   $weight = $this->input->post('weight');
	   $sql = $this->db->query("insert into weight values (?)", array((float) str_replace(',', '.', (string) $weight)));

	   $output=array('data'=>$sql);
			echo json_encode($output);
	}

	public function diff_hour($date_str){
		$time = strtotime($date_str);
		$y = date('Y',$time);
		$m = date('m',$time);
		$d = date('d',$time);
		$h = date('H',$time);
		$i = date('i',$time);
		$s = date('s',$time);


		
				// tentukan waktu tujuan
		$waktu_tujuan = mktime($h,$i,$s,$m,$d,$y);

		// tentukan waktu saat ini
		$waktu_sekarang = mktime(date("H"), date("i"), date("s"), date("m"), date("d"), date("Y"));
		// hitung selisih kedua waktu
		$selisih_waktu = $waktu_sekarang - $waktu_tujuan;

		// Untuk menghitung jumlah dalam satuan hari:
		$jumlah_menit = floor($selisih_waktu/60);



		return $jumlah_menit;
	}

	public function isi_bagian_master_biodata(){
		$this->db->query("delete from payroll.master_kelompok_organisasi where kelompok_organisasi='6'");
		$sql = $this->db->query("select bagian from payroll.master_biodata group by bagian");
		$i=1;
		foreach ($sql->result() as $row) {
			$nama_bagian = $row->bagian;
			$this->db->query("INSERT INTO payroll.master_kelompok_organisasi(
							            kelompok_organisasi, kode_organisasi, nama_organisasi, kode_parent, 
							            flag, insert_date)
							    VALUES ('6', '".$i."', '".$nama_bagian."', '', 
							            '2', 'now()')");
			$this->db->query("update payroll.master_biodata set bagian='".$i."' where bagian='".$nama_bagian."'");
			$i++;
		}
	}

	public function isi_satuan_master_barang(){
		$this->db->query("truncate table inventory.tabel_satuan");
		$sql = $this->db->query("select satuan from inventory.master_barang group by satuan");
		$i=1;
		foreach ($sql->result() as $row) {
			$satuan = $row->satuan;
			$this->db->query("INSERT INTO inventory.tabel_satuan(
							            kode, satuan, flag, insert_date)
							    VALUES ('".$i."', '".$satuan."', '2', 'now()')
								");

			$i++;
		}
	}

	public function ubah_jenis_barang(){
		$file = $this->uri->segment(3);
        $file_path =  './uploads/'.$file.'.xlsx';
       	$this->load->library('excel');
        $inputFileName = $file_path; 
        $objPHPExcel = PHPExcel_IOFactory::load($inputFileName);

        $data = array();
        
        foreach ($objPHPExcel->getWorksheetIterator() as $worksheet) {
		    $worksheetTitle     = $worksheet->getTitle();
		    $highestRow         = $worksheet->getHighestRow(); // e.g. 10
		    $highestColumn      = $worksheet->getHighestColumn(); // e.g 'F'
		    $highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);
		    $nrColumns = ord($highestColumn) - 64;
		    $total_rows = $highestRow-1;
		    $allDataInSheet = $objPHPExcel->getActiveSheet()->toArray(null,true,true,true);

		    
		    for ($row = 2; $row <= $highestRow; ++ $row) {
		         $kode_barcode = $objPHPExcel->getActiveSheet()->getCell("A$row")->getValue();
				 $kode_pt = $objPHPExcel->getActiveSheet()->getCell("B$row")->getValue();
				 $jenis_lama = $objPHPExcel->getActiveSheet()->getCell("D$row")->getValue();
				 $jenis_baru = $objPHPExcel->getActiveSheet()->getCell("E$row")->getValue();
				 //	echo $kode_barcode." ".$kode_pt." ".$jenis_lama." ".$jenis_baru."<br>" ;
				 
				 $sql = $this->db->query("select d.table_name
                            from pg_class as c
                                inner join pg_attribute as a on a.attrelid = c.oid
                                left join  information_schema.tables d on d.table_name = c.relname
                            where a.attname = 'kode_jenis' and c.relkind = 'r' and d.table_schema <> 'temp_restore' and d.table_schema='inventory'
                            and d.table_name not in ('master_barang','master_barang_asset','master_jenis_barang','print_barcode','posisi_stock_barang')");
				 foreach ($sql->result() as $rowx) {
				  	$table = $rowx->table_name;
				  	$this->db->query("alter table inventory.".$table."
					 				ALTER COLUMN kode_jenis TYPE character(20)");
				 	
				  	$exec = $this->db->query("update inventory.".$table." set kode_jenis='".trim($jenis_baru)."' where trim(kode_barcode)='".trim($kode_barcode)."' and trim(kode_pt)='".trim($kode_pt)."' and trim(kode_jenis)='".trim($jenis_lama)."'");
				  }
				 
		        
		    }
		}

		if($exec){
			$output = array('data'=>'success');
		}else{
			$output = array('data'=>'failed');
		}
       	
		echo json_encode($output);
	
	}

	public function ubah_kode_blok(){
        $file_path =  './uploads/blok_nassal.xls';
       	$this->load->library('excel');
        $inputFileName = $file_path; 
        $objPHPExcel = PHPExcel_IOFactory::load($inputFileName);

        $data = array();
        
        foreach ($objPHPExcel->getWorksheetIterator() as $worksheet) {
		    $worksheetTitle     = $worksheet->getTitle();
		    $highestRow         = $worksheet->getHighestRow(); // e.g. 10
		    $highestColumn      = $worksheet->getHighestColumn(); // e.g 'F'
		    $highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);
		    $nrColumns = ord($highestColumn) - 64;
		    $total_rows = $highestRow-1;
		    $allDataInSheet = $objPHPExcel->getActiveSheet()->toArray(null,true,true,true);

		    
		    for ($row = 2; $row <= $highestRow; ++ $row) {
		         $kode_pt = $objPHPExcel->getActiveSheet()->getCell("A$row")->getValue();
				 $kode_blok_lama = $objPHPExcel->getActiveSheet()->getCell("B$row")->getValue();
				 $kode_blok_baru = $objPHPExcel->getActiveSheet()->getCell("C$row")->getValue();
					 $sql = $this->db->query("select d.table_name,d.table_schema ,a.attname
                            from pg_class as c
                                inner join pg_attribute as a on a.attrelid = c.oid
                                left join  information_schema.tables d on d.table_name = c.relname
                            where (a.attname = 'kode_blok') and c.relkind = 'r' and d.table_schema <> 'temp_restore' 
                            and d.table_name not in ('master_blok','setup_lokasi')");
				 foreach ($sql->result() as $rowx) {
				  	$table = $rowx->table_name;
				  	$schema = $rowx->table_schema;
				  	$field = $rowx->attname;
				 	if (trim($table) != ''){
				  		$exec = $this->db->query("update ".$schema.".".$table." set ".$field."='".$kode_blok_baru."' where kode_pt='".$kode_pt."' and ".$field."='".$kode_blok_lama."'");
				  	}
				  }
				 
		        
		    }
		}


		if($exec){
			$output = array('data'=>'success');
		}else{
			$output = array('data'=>'failed');
		}
       	
		echo json_encode($output);
	
	}

	public function update_idposting(){
		$sql = $this->db->query("select d.table_name,d.table_schema ,a.attname
                            from pg_class as c
                                inner join pg_attribute as a on a.attrelid = c.oid
                                left join  information_schema.tables d on d.table_name = c.relname
                            where (a.attname = 'is_approved') and c.relkind = 'r' and d.table_schema <> 'temp_restore' and d.table_schema <> 'temp_restore' " );
		 foreach ($sql->result() as $rowx) {
		 	$table = $rowx->table_name;
		  	$schema = $rowx->table_schema;
			$exec = $this->db->query("update ".$schema.".".$table." set is_approved='t' ");
		 }
		 if($exec){
			$output = array('data'=>'success');
		}else{
			$output = array('data'=>'failed');
		}
       	
		echo json_encode($output);
	}


	public function convert_id(){
        $file_path =  './uploads/convert_id.xlsx';
       	$this->load->library('excel');
        $inputFileName = $file_path; 
        $objPHPExcel = PHPExcel_IOFactory::load($inputFileName);

        $data = array();
        
        foreach ($objPHPExcel->getWorksheetIterator() as $worksheet) {
		    $worksheetTitle     = $worksheet->getTitle();
		    $highestRow         = $worksheet->getHighestRow(); // e.g. 10
		    $highestColumn      = $worksheet->getHighestColumn(); // e.g 'F'
		    $highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);
		    $nrColumns = ord($highestColumn) - 64;
		    $total_rows = $highestRow-1;
		    $allDataInSheet = $objPHPExcel->getActiveSheet()->toArray(null,true,true,true);

		    
		    for ($row = 2; $row <= $highestRow; ++ $row) {
		         $id_desktop = $objPHPExcel->getActiveSheet()->getCell("A$row")->getValue();
				 $npk = $objPHPExcel->getActiveSheet()->getCell("B$row")->getValue();
				 $sql = $this->db->query("select d.table_name,d.table_schema ,a.attname
                            from pg_class as c
                                inner join pg_attribute as a on a.attrelid = c.oid
                                left join  information_schema.tables d on d.table_name = c.relname
                            where (a.attname = 'id_posting') and c.relkind = 'r' and d.table_schema <> 'temp_restore' 
                            and d.table_name not in ('master_blok','setup_lokasi')");
				 foreach ($sql->result() as $rowx) {
				  	$table = $rowx->table_name;
				  	$schema = $rowx->table_schema;
				  	$field = $rowx->attname;
				 	if (trim($table) != ''){
				  		$exec = $this->db->query("update ".$schema.".".$table." set id_posting='".$npk."' where trim(upper(id_posting))='".trim(strtoupper($this->tool_model->save($id_desktop)))."' ");
				  	}
				  }
				 
		        
		    }
		}


		if($exec){
			$output = array('data'=>'success');
		}else{
			$output = array('data'=>'failed');
		}
       	
		echo json_encode($output);
	
	}

	public function rubah_satuan_aktivitas(){
        $file_path =  './uploads/grup_panen.xls';
       	$this->load->library('excel');
        $inputFileName = $file_path; 
        $objPHPExcel = PHPExcel_IOFactory::load($inputFileName);

        $data = array();
        
        foreach ($objPHPExcel->getWorksheetIterator() as $worksheet) {
		    $worksheetTitle     = $worksheet->getTitle();
		    $highestRow         = $worksheet->getHighestRow(); // e.g. 10
		    $highestColumn      = $worksheet->getHighestColumn(); // e.g 'F'
		    $highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);
		    $nrColumns = ord($highestColumn) - 64;
		    $total_rows = $highestRow-1;
		    $allDataInSheet = $objPHPExcel->getActiveSheet()->toArray(null,true,true,true);

		    
		    for ($row = 2; $row <= $highestRow; ++ $row) {
		    	 $kode_activity = $objPHPExcel->getActiveSheet()->getCell("B$row")->getValue();
		         $satuan_lama = $objPHPExcel->getActiveSheet()->getCell("D$row")->getValue();
				 $satuan_baru = $objPHPExcel->getActiveSheet()->getCell("E$row")->getValue();
				 $sql = $this->db->query("select d.table_name,d.table_schema ,a.attname
                            from pg_class as c
                                inner join pg_attribute as a on a.attrelid = c.oid
                                left join  information_schema.tables d on d.table_name = c.relname
                            where d.table_name = 'setup_kode_activity' or d.table_name = 'saldo_kode_aktivitas'");
				 foreach ($sql->result() as $rowx) {
				  	$table = $rowx->table_name;
				  	$schema = $rowx->table_schema;
				  	$field = $rowx->attname;
				 	if (trim($table) != ''){
				  		$exec = $this->db->query("update ".$schema.".".$table." set satuan='".trim(strtoupper($this->tool_model->save($satuan_baru)))."' where  kode_activity='".trim(strtoupper($kode_activity))."' ");
				  	}
				  }  
		    }
		}


		if($exec){
			$output = array('data'=>'success');
		}else{
			$output = array('data'=>'failed');
		}
       	
		echo json_encode($output);
	
	}
	public function tambah_nokontrak_spk(){
        $file_path =  './uploads/bintuhan.xls';
       	$this->load->library('excel');
        $inputFileName = $file_path; 
        $objPHPExcel = PHPExcel_IOFactory::load($inputFileName);

        $data = array();
        
        foreach ($objPHPExcel->getWorksheetIterator() as $worksheet) {
		    $worksheetTitle     = $worksheet->getTitle();
		    $highestRow         = $worksheet->getHighestRow(); // e.g. 10
		    $highestColumn      = $worksheet->getHighestColumn(); // e.g 'F'
		    $highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);
		    $nrColumns = ord($highestColumn) - 64;
		    $total_rows = $highestRow-1;
		    $allDataInSheet = $objPHPExcel->getActiveSheet()->toArray(null,true,true,true);
 
		    for ($row = 2; $row <= $highestRow; ++ $row) {
		    	 $kode_activity = $objPHPExcel->getActiveSheet()->getCell("B$row")->getValue();
		         
				 
				  	
				 	
				  		$exec = $this->db->query("update spk.kontrak_heading set status_kontrak ='1' where trim(no_kontrak) ='".trim($kode_activity)."'");
				  
		    }
		}


		if($exec){
			$output = array('data'=>'success');
		}else{
			$output = array('data'=>'failed');
		}
       	
		echo json_encode($output);
	
	}

	public function convert_jenis(){
        $file_path =  './uploads/convert_jenis.xlsx';
       	$this->load->library('excel');
        $inputFileName = $file_path; 
        $objPHPExcel = PHPExcel_IOFactory::load($inputFileName);

        $data = array();
        
        foreach ($objPHPExcel->getWorksheetIterator() as $worksheet) {
		    $worksheetTitle     = $worksheet->getTitle();
		    $highestRow         = $worksheet->getHighestRow(); // e.g. 10
		    $highestColumn      = $worksheet->getHighestColumn(); // e.g 'F'
		    $highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);
		    $nrColumns = ord($highestColumn) - 64;
		    $total_rows = $highestRow-1;
		    $allDataInSheet = $objPHPExcel->getActiveSheet()->toArray(null,true,true,true);
 
		    for ($row = 2; $row <= $highestRow; ++ $row) {
		    	 $jenis_lama = $objPHPExcel->getActiveSheet()->getCell("A$row")->getValue();
		    	 $jenis_baru = $objPHPExcel->getActiveSheet()->getCell("B$row")->getValue();
		         
				 
				  	
				 	
		  		$sql = $this->db->query("select d.table_name
                    from pg_class as c
                        inner join pg_attribute as a on a.attrelid = c.oid
                        left join  information_schema.tables d on d.table_name = c.relname
                    where a.attname = 'kode_jenis' and c.relkind = 'r' and d.table_schema <> 'temp_restore' and d.table_schema='inventory'
                    and d.table_name not in ('master_barang','master_barang_asset','master_jenis_barang','print_barcode','posisi_stock_barang')");
				 foreach ($sql->result() as $rowx) {
				  	$table = $rowx->table_name;
				  	$this->db->query("alter table inventory.".$table."
					 				ALTER COLUMN kode_jenis TYPE character(20)");
				 	
				  	$exec = $this->db->query("update inventory.".$table." set kode_jenis='".trim($jenis_baru)."' where trim(kode_jenis)='".trim($jenis_lama)."'");
				  }
				  
		    }
		}


		if($exec){
			$output = array('data'=>'success');
		}else{
			$output = array('data'=>'failed');
		}
       	
		echo json_encode($output);
	
	}


	public  function update_kemandoran(){
	    $sql = $this->db->query("select npk_mandor,no_npk,kode_pt from payroll.setup_mandor_detail");
	    foreach ($sql->result() as $row) {
	      $mandor = $row->npk_mandor;
	      $anggota = $row->no_npk;
	      $kode_pt = $row->kode_pt;
	      $this->db->query("update payroll.master_biodata set npk_mandor='".$mandor."' where kode_pt='".$kode_pt."' and no_npk='".$anggota."'");
	    }
	  }


	  public function copy_all_grup_akt(){
    $query = $this->db->query("SELECT a.Kode_pt FROM accounting.tperusahaan a WHERE a.grup_detail='D' and kode_pt <> '10211'");
      foreach ($query->result() as $row) {
        $this->db->query("insert into payroll.setup_grup_panen (kode_pt,kode_aktivitas,grup,insert_date,flag)
                  select ".$row->kode_pt.",kode_aktivitas,grup,insert_date,flag from payroll.setup_grup_panen where kode_pt='10211' and kode_aktivitas not in 
                  (select kode_aktivitas from payroll.setup_grup_panen where kode_pt='".$row->kode_pt."')");
      }
    
  }

  public function ubah_satuan_transaksi(){
    $query = $this->db->query("SELECT satuan,kode_pt,kode_jenis,kode_barcode FROM inventory.master_barang");
      foreach ($query->result() as $row) {
      	$satuan = $row->satuan;
      	$kode_pt=$row->kode_pt;
      	$jenis=$row->kode_jenis;
      	$barcode=$row->kode_barcode;
        $this->db->query("update inventory.transaksi_ppb_detail  
        					set kode_jenis='".$jenis."',satuan='".$satuan."' 
        					from inventory.transaksi_ppb_detail a 
        					left join inventory.transaksi_ppb_heading b on a.kode_pt=b.kode_pt and a.no_ppb=b.no_ppb 
        					where a.kode_pt='".$kode_pt."' and a.kode_barcode='".$barcode."' and b.jenis_ppb='1'");
         $this->db->query("update inventory.transaksi_pr_detail set kode_jenis='".$jenis."',satuan='".$satuan."'
         					from inventory.transaksi_pr_detail a 
        					left join inventory.transaksi_pr_heading b on a.kode_pt=b.kode_pt and a.no_pr=b.no_pr 
         					where a.kode_pt='".$kode_pt."' and a.kode_barcode='".$barcode."' and b.jenis_pr='1'");
         $this->db->query("update inventory.transaksi_po_detail set kode_jenis='".$jenis."',satuan='".$satuan."' 
         					from inventory.transaksi_po_detail a 
        					left join inventory.transaksi_po_heading b on a.kode_pt=b.kode_pt and a.no_po=b.no_po
        					left join inventory.transaksi_pr_heading c on b.kode_pt=c.kode_pt and b.no_pr=c.no_pr 
         					where a.kode_pt='".$kode_pt."' and a.kode_barcode='".$barcode."' and c.jenis_pr='1'");
         $this->db->query("update inventory.transaksi_ttg_detail set kode_jenis='".$jenis."',satuan='".$satuan."' 
         					from inventory.transaksi_ttg_detail a 
        					left join inventory.transaksi_ttg_heading b on a.kode_pt=b.kode_pt and a.no_ttg=b.no_ttg
        					left join inventory.transaksi_po_heading c on b.kode_pt=c.kode_pt and b.no_po=c.no_po 
        					left join inventory.transaksi_pr_heading d on c.kode_pt=d.kode_pt and c.no_po=d.no_pr 
         					where a.kode_pt='".$kode_pt."' and a.kode_barcode='".$barcode."' and d.jenis_pr='1'");
         // $this->db->query("update inventory.transaksi_fpb_detail set kode_jenis='".$jenis."',satuan='".$satuan."' 
         // 					from inventory.transaksi_fpb_detail a 
        	// 				left join inventory.transaksi_fpb_heading b on a.kode_pt=b.kode_pt and a.no_fpb=b.no_fpb
         // 					where a.kode_pt='".$kode_pt."' and a.kode_barcode='".$barcode."' and b.beban='1'");
         // $this->db->query("update inventory.transaksi_fkb_detail set kode_jenis='".$jenis."',satuan='".$satuan."'
         // 					from inventory.transaksi_fkb_detail a 
        	// 				left join inventory.transaksi_fkb_heading b on a.kode_pt=b.kode_pt and a.no_fkb=b.no_fkb
        	// 				left join inventory.transaksi_fpb_heading b on b.kode_pt=c.kode_pt and b.no_fpb=c.no_fpb
         // 					 where a.kode_pt='".$kode_pt."' and a.kode_barcode='".$barcode."' and c.beban='1'");
      }
    
  }

  public function append_master_barang(){
  	$sql=$this->db->query("select a.kode_barcode as barcode_po,b.kode_barcode,a.kode_pt,max(a.kode_barang) as kode_barang
  							,max(a.nama_barang) as nama_barang,max(a.kode_jenis) as kode_jenis,max(a.satuan) as satuan from inventory.transaksi_po_detail a left join inventory.master_barang b on a.kode_pt=b.kode_pt 
							and a.kode_barcode=b.kode_barcode 
							left join inventory.transaksi_po_heading c on a.no_po=c.no_po where c.tgl_po > '01/01/2017' and c.status_po='1' and b.kode_barcode is null
							group by a.kode_barcode,b.kode_barcode,a.kode_pt");

  	foreach ($sql->result() as $row) {
  		$kode_pt = $row->kode_pt;
  		$kode_barcode=$row->barcode_po;
  		$kode_barang=$row->kode_barang;
  		$nama_barang=$this->tool_model->save($row->nama_barang);
  		$kode_jenis=$row->kode_jenis;
  		$satuan=$row->satuan;
		$dept='3';

		$this->db->query("INSERT INTO inventory.master_barang(
				            kode_barcode, kode_pt, dept, kode_jenis, kode_barang, nama_barang, 
				            satuan, stok_awal, stok_akhir, harga_pokok, stock_min, stock_max, 
				            status_pakai, sp, flag, insert_date, kode_perkiraan, kode_satuan, 
				            is_master_asset)
							    VALUES ('".$kode_barcode."', '".$kode_pt."', '".$dept."', '".$kode_jenis."', '".$kode_barang."', '".$nama_barang."', 
							            '".$satuan."', '0', '0', '0', '0', '0', 
							            't', '1', '2', now(), '-', '-', 
							            'f');
							");


  	}

  }

  public function append_master_barang2(){
  	$sql=$this->db->query("select a.kode_barcode as barcode_po,b.kode_barcode,a.kode_pt,max(a.kode_barang) as kode_barang
  							,max(a.nama_barang) as nama_barang,max(a.kode_jenis) as kode_jenis,max(a.satuan) as satuan from inventory.transaksi_pr_detail a left join inventory.master_barang b on a.kode_pt=b.kode_pt 
							and a.kode_barcode=b.kode_barcode 
							left join inventory.transaksi_pr_heading c on a.no_pr=c.no_pr where c.tgl_pr > '01/01/2017' and c.jenis_pr='1' and b.kode_barcode is null
							group by a.kode_barcode,b.kode_barcode,a.kode_pt");

  	foreach ($sql->result() as $row) {
  		$kode_pt = $row->kode_pt;
  		$kode_barcode=$row->barcode_po;
  		$kode_barang=$row->kode_barang;
  		$nama_barang=$this->tool_model->save($row->nama_barang);
  		$kode_jenis=$row->kode_jenis;
  		$satuan=$row->satuan;
		$dept='3';

		$this->db->query("INSERT INTO inventory.master_barang(
				            kode_barcode, kode_pt, dept, kode_jenis, kode_barang, nama_barang, 
				            satuan, stok_awal, stok_akhir, harga_pokok, stock_min, stock_max, 
				            status_pakai, sp, flag, insert_date, kode_perkiraan, kode_satuan, 
				            is_master_asset)
							    VALUES ('".$kode_barcode."', '".$kode_pt."', '".$dept."', '".$kode_jenis."', '".$kode_barang."', '".$nama_barang."', 
							            '".$satuan."', '0', '0', '0', '0', '0', 
							            't', '1', '2', now(), '-', '-', 
							            'f');
							");


  	}

  }


    public function append_master_barang3(){
  	$sql=$this->db->query("select a.kode_barcode as barcode_po,b.kode_barcode,a.kode_pt,max(a.kode_barang) as kode_barang
  							,max(a.nama_barang) as nama_barang,max(a.kode_jenis) as kode_jenis,max(a.satuan) as satuan from inventory.transaksi_ppb_detail a left join inventory.master_barang b on a.kode_pt=b.kode_pt 
							and a.kode_barcode=b.kode_barcode 
							left join inventory.transaksi_ppb_heading c on a.no_ppb=c.no_ppb where c.tgl_ppb > '01/01/2017' and c.jenis_ppb='1' and b.kode_barcode is null
							group by a.kode_barcode,b.kode_barcode,a.kode_pt");

  	foreach ($sql->result() as $row) {
  		$kode_pt = $row->kode_pt;
  		$kode_barcode=$row->barcode_po;
  		$kode_barang=$row->kode_barang;
  		$nama_barang=$this->tool_model->save($row->nama_barang);
  		$kode_jenis=$row->kode_jenis;
  		$satuan=$row->satuan;
		$dept='3';

		$this->db->query("INSERT INTO inventory.master_barang(
				            kode_barcode, kode_pt, dept, kode_jenis, kode_barang, nama_barang, 
				            satuan, stok_awal, stok_akhir, harga_pokok, stock_min, stock_max, 
				            status_pakai, sp, flag, insert_date, kode_perkiraan, kode_satuan, 
				            is_master_asset)
							    VALUES ('".$kode_barcode."', '".$kode_pt."', '".$dept."', '".$kode_jenis."', '".$kode_barang."', '".$nama_barang."', 
							            '".$satuan."', '0', '0', '0', '0', '0', 
							            't', '1', '2', now(), '-', '-', 
							            'f');
							");


  	}

  }

  public function update_ttg(){
	$sql=$this->db->query(" select a.jumlah,a.harga_satuan,a.total_harga,a.no_ttg,a.kode_barcode,a.kode_pt from inventory.transaksi_ttg_detail a 
  							left join inventory.transaksi_ttg_heading b on a.no_ttg=b.no_ttg
  							where b.insert_date >='01/05/2017' ");

  	foreach ($sql->result() as $row) {
  		$kode_pt = $row->kode_pt;
  		$kode_barcode = $row->kode_barcode;
  		$no_ttg = $row->no_ttg;

  		$jumlah = $row->jumlah;
  		$harga_satuan=$row->harga_satuan;

  		$total_harga= floatval($jumlah) * floatval($harga_satuan);

		$this->db->query("update inventory.transaksi_ttg_detail set total_harga='".$total_harga."' where kode_pt='".$kode_pt."' and kode_barcode='".$kode_barcode."' and no_ttg='".$no_ttg."'");


  	}

  	$sql2=$this->db->query("select sum(a.total_harga) as total_harga,a.no_ttg from inventory.transaksi_ttg_detail a 
  							left join inventory.transaksi_ttg_heading b on a.no_ttg=b.no_ttg
  							where b.insert_date >='01/05/2017' 
  							group by a.no_ttg");

  	foreach ($sql2->result() as $row2) {
  		$no_ttg = $row2->no_ttg;
  		$total_harga = $row2->total_harga;


  		//$total_harga= floatval($jumlah) * floatval($harga_satuan); 

		$this->db->query("update inventory.transaksi_ttg_heading set total_harga='".$total_harga."' where  no_ttg='".$no_ttg."'");


  	}

  }

  public function update_jenis_po(){
  	$sql=$this->db->query("select a.kode_barcode as barcode_po,b.kode_barcode,a.kode_pt,max(a.kode_barang) as kode_barang
  							,max(a.nama_barang) as nama_barang,max(a.kode_jenis) as kode_jenis_po,max(b.kode_jenis) as kode_jenis_master,max(a.satuan) as satuan from inventory.transaksi_po_detail a left join inventory.master_barang b on a.kode_pt=b.kode_pt 
							and a.kode_barcode=b.kode_barcode 
							left join inventory.transaksi_po_heading c on a.no_po=c.no_po where c.tgl_po > '01/01/2017' and c.status_po='1' and a.kode_jenis <> b.kode_jenis
							group by a.kode_barcode,b.kode_barcode,a.kode_pt");

  	foreach ($sql->result() as $row) {
  		$kode_pt = $row->kode_pt;
  		$kode_barcode=$row->barcode_po;
  		$kode_barang=$row->kode_barang;
  		$nama_barang=$this->tool_model->save($row->nama_barang);
  		$kode_jenis_master=$row->kode_jenis_master;
  		$kode_jenis_po=$row->kode_jenis_po;
  		$satuan=$row->satuan;
		$dept='3';

		$this->db->query("update inventory.transaksi_po_detail set kode_jenis='".$kode_jenis_master."' where kode_pt='".$kode_pt."' and kode_barcode='".$kode_barcode."' and kode_jenis='".$kode_jenis_po."'
							");


  	}

  }

  public function update_jenis_pr(){
  	$sql=$this->db->query("select a.kode_barcode as barcode_po,b.kode_barcode,a.kode_pt,max(a.kode_barang) as kode_barang
  							,max(a.nama_barang) as nama_barang,max(a.kode_jenis) as kode_jenis_pr,max(b.kode_jenis) as kode_jenis_master,max(a.satuan) as satuan from inventory.transaksi_pr_detail a left join inventory.master_barang b on a.kode_pt=b.kode_pt 
							and a.kode_barcode=b.kode_barcode 
							left join inventory.transaksi_pr_heading c on a.no_pr=c.no_pr where c.tgl_pr > '01/01/2017' and c.jenis_pr='1' and a.kode_jenis <> b.kode_jenis
							group by a.kode_barcode,b.kode_barcode,a.kode_pt");

  	foreach ($sql->result() as $row) {
  		$kode_pt = $row->kode_pt;
  		$kode_barcode=$row->barcode_po;
  		$kode_barang=$row->kode_barang;
  		$nama_barang=$this->tool_model->save($row->nama_barang);
  		$kode_jenis_master=$row->kode_jenis_master;
  		$kode_jenis_pr=$row->kode_jenis_pr;
  		$satuan=$row->satuan;
		$dept='3';

		$this->db->query("update inventory.transaksi_pr_detail set kode_jenis='".$kode_jenis_master."' where kode_pt='".$kode_pt."' and kode_barcode='".$kode_barcode."' and trim(kode_jenis)='".$kode_jenis_pr."'
							");


  	}

  }

    public function update_jenis_ppb(){
  	$sql=$this->db->query("select a.kode_barcode as barcode_po,b.kode_barcode,a.kode_pt,max(a.kode_barang) as kode_barang
  							,max(a.nama_barang) as nama_barang,max(a.kode_jenis) as kode_jenis_ppb,max(b.kode_jenis) as kode_jenis_master,max(a.satuan) as satuan from inventory.transaksi_ppb_detail a left join inventory.master_barang b on a.kode_pt=b.kode_pt 
							and a.kode_barcode=b.kode_barcode 
							left join inventory.transaksi_ppb_heading c on a.no_ppb=c.no_ppb where c.tgl_ppb > '01/01/2017' and c.jenis_ppb='1' and a.kode_jenis <> b.kode_jenis
							group by a.kode_barcode,b.kode_barcode,a.kode_pt");

  	foreach ($sql->result() as $row) {
  		$kode_pt = $row->kode_pt;
  		$kode_barcode=$row->barcode_po;
  		$kode_barang=$row->kode_barang;
  		$nama_barang=$this->tool_model->save($row->nama_barang);
  		$kode_jenis_master=$row->kode_jenis_master;
  		$kode_jenis_ppb=$row->kode_jenis_ppb;
  		$satuan=$row->satuan;
		$dept='3';

		$this->db->query("update inventory.transaksi_ppb_detail set kode_jenis='".$kode_jenis_master."' where kode_pt='".$kode_pt."' and kode_barcode='".$kode_barcode."' and kode_jenis='".$kode_jenis_ppb."'
							");


  	}

  }

  	public function opname(){

		// $query = $this->db->query("SELECT a.Kode_pt FROM accounting.tperusahaan a WHERE a.grup_detail='D' ");
  //    	 foreach ($query->result() as $rowx) {

   
		
      

		$sql = $this->db->query("select a.kode_pt,a.kode_barcode from inventory.master_barang a
						 where a.kode_pt='10311'");	
			//cari tanggal last opname
        foreach ($sql->result() as $row) {
        	$kode_pt = $row->kode_pt;
			$kode_barcode=$row->kode_barcode;
			//$kode_jenis=$row->kode_jenis;
			//$qty =$row->jumlah;
			//$harga=$row->harga_satuan;
			//$satuan_ttg=$row->satuan;
       		
       		$xx = $this->db->query("select to_char(tgl_opname,'DD/MM/YYYY') as tgl_opname from inventory.master_barang_stock_opname where kode_pt='".$kode_pt."' order by tgl_opname  desc limit 1");
        	if($xx->num_rows > 0){
          		$opname = $xx->result();
         		 $lastOpname = $opname[0]->tgl_opname;
         	 }else{
          		$lastOpname='';
          	}
        //update stok dan harga barang
      	  //hitung opname untuk stok dan harga pokok    
      	  $hso = $this->inventory_model->hitung_stock_opname($kode_barcode,$kode_pt,$lastOpname,'30/05/2017');

          $stok_so   = $hso['jumlah_so'];
          $harga_so  = $hso['harga_so'];
          $stok_ttg  = $hso['jumlah_ttg'];
          $harga_ttg = $hso['harga_ttg'];
          $stok_skb  = $hso['jumlah_skb'];
          $harga_skb = $hso['harga_skb'];

            $hargapokok_so = floatval($stok_so) * floatval($harga_so);
            $hargapokok_ttg = floatval($harga_ttg);
           

            $sumStock = floatval($stok_so) + floatval($stok_ttg);

            if($sumStock == '0'){
              $harga_pokok=0;
            }else{
              $harga_pokok = (floatval($hargapokok_so)+floatval($hargapokok_ttg)) / floatval($sumStock);
              $harga_pokok = round($harga_pokok); 
            }
                

            $final_qty = (floatval($stok_so)+floatval($stok_ttg))-floatval($stok_skb);
            // //konversi satuan
            // $sat = $this->db->query("select satuan from inventory.master_barang where kode_barcode='".$kode_barcode."' and kode_pt='".$kode_pt."' and trim(kode_jenis)='".trim($kode_jenis)."' limit 1");
            // $satuan_master_ttg = $sat->row('satuan');
            // $konv = $this->inventory_model->konversi_satuan($satuan_master_ttg,$satuan_ttg,$qty,$harga);
            // $quantity  = round($konv['jumlah'],'2');

            // // end konversi satuan
        
            $this->db->query("update inventory.master_barang set stok_akhir = ".$final_qty." 
                              , harga_pokok =".$harga_pokok." where kode_barcode='".$kode_barcode."' 
                              and kode_pt='".$kode_pt."'");
           }

    
	   // }
	}

	public function sync_timbangan(){
	
		$sql = $this->db->query("select * from pabrik.transaksi_timbangan where (bruto > 0 and  tarra >0  and potongan >0 and netto > 0 and tot_weight > 0 ) and   (is_upload ='f' or is_upload is null)");
			foreach ($sql->result() as $row) {
			


								// set post fields
				$post = [
			    	'method' => 'insert:all',
					'kode_pt' => $row->kode_pt,
					'optionLokasi' => $row->lokasi,
					'spb_supplier' => $row->spb_supplier,

					'nomer-id' => $row->notiket,
					'tanggal' => $row->tgl,
					'no_kendaraan' => $row->no_kendaraan,
					'nm_supir' => $row->nama_supir,
					'jam_masuk' => $row->jam_masuk,
					'jam_keluar' => $row->jam_keluar,
					'keterangan' =>  $row->keterangan,
					'foto' => $row->foto,

					'bruto' => $row->bruto,
					'tarra' => $row->tarra,
					'netto' => $row->netto,
					'potongan' => $row->potongan,
					'tot_weight' => $row->tot_weight,

					'jml_tandan' => $row->jml_tandan,
					'pot_wajib' => $row->pot_wajib,
					'pot_pasir' => $row->pot_pasir,
					'pot_air' => $row->pot_air,
					'pot_bjr' => $row->pot_bjr,
					'pot_dura' => $row->pot_dura,
					'tkai_pjng' => $row->tkai_pjng,
					'tot_pot' => $row->tot_pot,			
					'kode_npk1' => $row->kode_npk1,
					'kode_npk2' => $row->kode_npk2,
					'kode_npk3' => $row->kode_npk3,
					'id_posting' =>$row->id_posting,
					'action' => 'sync'
				];
				$path =  'http://192.168.10.7/siap/index.php/pabrik/proses_timbangan';
				$ch = curl_init($path);
				curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
				curl_setopt($ch, CURLOPT_POSTFIELDS, $post);

				// execute!
				$response = curl_exec($ch);

				// close the connection, release resources used
				curl_close($ch);
				var_dump($response);
				// do anything you want with your response
				if($response == '{"output":"true"}'){
					$this->db->query("update pabrik.transaksi_timbangan set is_upload='t' where notiket='".$row->notiket."'");
				}

			}
		

	}

	function opname2(){
		  $this->db->trans_start();
      $where="";
      $where2="";
      $data['kode_pt']='10311';
      $data['kode_barcode']='10311';
      if (isset($data['kode_pt']) &&  $data['kode_pt'] != ""){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="kode_pt='".$data['kode_pt']."'";
      }

      if (isset($data['barcode']) &&  $data['barcode'] != "" &&  $data['barcode'] != "kosong"){
        if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .="kode_barcode='".$data['barcode']."'";
       
      }

      $periode_awal='25/04/2017';
      $periode_akhir='30/05/2017';
      //update yang bernilai null
      $this->db->query("update inventory.master_barang set stok_akhir=0 where stok_akhir is null");
      $this->db->query("update inventory.master_barang set harga_pokok=0 where harga_pokok is null");

      //stock opname barang
      $query = $this->db->query("select * from inventory.master_barang ".$where);
      foreach($query->result() as $row){
          $kode_barcode = $row->kode_barcode;
          $kode_pt      = $row->kode_pt;

          $hso = $this->inventory_model->hitung_stock_opname($kode_barcode,$kode_pt,$periode_awal,$periode_akhir);
         
          if ($hso){
            
            $stok_so   = $hso['jumlah_so'];
            $harga_so  = $hso['harga_so'];
            $stok_ttg  = $hso['jumlah_ttg'];
            $harga_ttg = $hso['harga_ttg'];
            $stok_skb  = $hso['jumlah_skb'];
            $harga_skb = $hso['harga_skb'];
            $stok_putih  = $hso['jumlah_putih'];
            $harga_putih = $hso['harga_putih'];

            $hargapokok_so = (int)$stok_so * (int)$harga_so;
            $hargapokok_ttg = (int)$harga_ttg;
            $sumStock = (int)$stok_so + (int)$stok_ttg;
            if ($sumStock > 0 ){
               $harga_pokok = round(((int)$hargapokok_so+(int)$hargapokok_ttg) / (int)$sumStock,0);
               $harga_pokok = round($harga_pokok);
               $setHPP = ", harga_pokok =".$harga_pokok;
            } else{
               $setHPP="";
            }
            
            //hitung stock akhir
            $currentStock = (int)$sumStock - (int)$stok_skb - (int)$stok_putih;

          //update stock dan harga master barang
          $this->db->query("update inventory.master_barang set stok_akhir = ".$currentStock." 
                             ".$setHPP." where kode_barcode='".$kode_barcode."'
                            and kode_pt='".$kode_pt."'");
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


	// public function update_barcode_ngaco(){
	// 	$sql="select a.kode_barcode,a.kode_pt,a.no_fkb,a.kode_jenis from inventory.transaksi_fkb_detail a 
	// 			left join inventory.transaksi_fkb_heading b on a.no_fkb=b.no_fkb where a.kode_pt='10321' and length(a.kode_barcode) =  5 and tgl_fkb >'25/04/2017' and kode_barcode in('02')";
	// 	foreach ($sql->result() as $row) {
	// 		$barcode1 = $row->kode_barcode;
	// 		$barcode2 = "0".$row->kode_barcode;
	// 		$kode_pt = $row->kode_pt;
	// 		$no_skb = $row->no_fkb;
	// 		$kode_jenis = $row->kode_jenis;

	// 		$sql2 = $this->db->query("select * from inventory.master_barang where kode_pt='10311' and kode_barcode =  '".$barcode2."'");
	// 		if($sql2->num_rows() >0){
	// 			//delete barcode yg length 5
	// 			$this->db->query("delete from inventory.master_barang where kode_pt='10311' and kode_barcode =  '".$barcode1."' and kode_pt='".$kode_pt."'");
	// 			//update jenis nya si barang
	// 			$this->db->query("update inventory.master_barang set kode_jenis='".$kode_jenis."' where kode_pt='10311' and kode_barcode =  '".$barcode2."' and kode_pt='".$kode_pt."'");
	// 			//update barcode skb jdi yg length6
	// 			$this->db->query("update inventory.transaksi_fkb_detail set kode_barcode='".$barcode2."' where no_fkb='".$no_skb."' and kode_pt='".$kode_pt."' and kode_barcode='".$barcode1."')";
	// 		}
	// 	}
	// }


    function reresh_bapp(){

    	$sql=$this->db->query("insert into spk.bapp_detail 
    									  (kode_pt,no_bapp,jenis_pekerjaan,status,lokasi,nama_pekerjaan,satuan,harga,inti_qtybulan_ini,plasma_qtybulan_ini,
    										qty_sdbulan_ini,qty_sisa_sdbulan_ini,bulan_ini,	sd_bulan_ini,sisa_sd_bulan_ini,flag,tm,	bulan_tanam,tahun_tanam	periode_panen)
    									  SELECT    a.jenis_pekerjaan, 
								          a.nama_pekerjaan, 
								          a.lokasi, 
								          a.satuan, 
								          f.quantity                                                                                              AS jumlah_ppk,
								          Sum(a.inti_qtybulan_ini)                                                                                AS qty,
								          (COALESCE(d.jumlah,0) + Sum(a.inti_qtybulan_ini))                                                       AS qty_sdbulan_ini,
								          (f.quantity           - COALESCE(Sum(a.inti_qtybulan_ini) + COALESCE(d.jumlah,0),0))                    AS jumlah_sisa,
								          Sum(a.bulan_ini)                                                                                        AS jumlah_harga,
								          (Sum(a.inti_qtybulan_ini) * a.harga)                                                                    AS nilai,
								          ((COALESCE(d.jumlah,0)+Sum(a.inti_qtybulan_ini)) * a.harga)                                             AS nilai_bapp,
								          ((f.quantity          *a.harga)-(COALESCE(Sum(a.inti_qtybulan_ini)+ COALESCE(d.jumlah,0),0) * a.harga)) AS nilai_sisa, 
								          a.harga                                                                                                 AS harga,
								          g.persen_retensi, 
								          a.tm, 
								          a.bulan_tanam, 
								          a.tahun_tanam, 
								          To_char(a.periode_panen,'DD/MM/YYYY') AS periode_panen, 
								          COALESCE(h.uang_muka,0)               AS uang_muka_bapp , 
								          COALESCE(g.uang_muka,0)               AS uang_muka_spk 
								FROM      spk.tahk_detail a 
								LEFT JOIN spk.tahk_heading b 
								ON        a.no_tahk=b.no_tahk 
								LEFT JOIN 
								          ( 
								                    SELECT    b.no_kontrak, 
								                              Sum(c.inti_qtybulan_ini) AS jumlah, 
								                              c.jenis_pekerjaan , 
								                              c.lokasi, 
								                              b.kode_pt 
								                    FROM      spk.bapp_heading b 
								                    LEFT JOIN spk.bapp_detail c 
								                    ON        b.no_bapp=c.no_bapp 
								                    GROUP BY  c.jenis_pekerjaan, 
								                              b.no_kontrak, 
								                              c.lokasi, 
								                              b.kode_pt) d 
								ON        d.no_kontrak=b.no_kontrak 
								AND       d.jenis_pekerjaan=a.jenis_pekerjaan 
								AND       d.lokasi=a.lokasi 
								AND       d.kode_pt=b.kode_pt 
								LEFT JOIN spk.ppk_heading e 
								ON        b.no_ppk=e.no_ppk 
								AND       b.kode_pt=e.kode_pt 
								LEFT JOIN spk.ppk_detail f 
								ON        f.no_ppk=e.no_ppk 
								AND       f.jenis_pekerjaan=a.jenis_pekerjaan 
								AND       f.lokasi=a.lokasi 
								AND       f.kode_pt=e.kode_pt 
								LEFT JOIN spk.kontrak_heading g 
								ON        g.no_kontrak=b.no_kontrak 
								AND       g.kode_pt=b.kode_pt 
								LEFT JOIN 
								          ( 
								                   SELECT   no_kontrak, 
								                            Sum(uang_muka) AS uang_muka 
								                   FROM     spk.bapp_heading 
								                   GROUP BY no_kontrak) h 
								ON        h.no_kontrak=b.no_kontrak 
								WHERE     b.tgl_posting IS NULL 
								AND       b.no_kontrak = '007/10221/KP/30/1/1/03-2017.1-02' 
								AND       ( 
								                    b.tgl_tahk BETWEEN '03/06/2017' AND       '03/06/2017') 
								AND       b.is_approved = 't' 
								GROUP BY  a.jenis_pekerjaan, 
								          a.nama_pekerjaan, 
								          a.lokasi");
		foreach ($sq->result() as $row) {
			# code...
		}
    }

    public function email_dadakan(){
    	$data['no_transaksi'] = '005/10411/KP/30/2/1/05-2017.2-96';
          $data['modul'] = 'SURAT PERINTAH KERJA';
          $data['email'] = "cakra@ciputraplantation.co.id";
          $data['nama'] = 'Cakra Ciputra';
          $now = date('d/m/Y');
          $data['tanggal'] = $this->tool_model->TanggalIndo($now);
          
          $this->tool_model->email($data);
    }

    /*public function upload_timbangan()
	{


		$awal = date('d/m/Y H:i:s');

		
		$db_obj = $this->load->database('pabrik',TRUE);
		$connected = $db_obj->initialize();
		// cek database connect atau tidak 
	 	if (!$connected) {
		   $status = "not connected";
		}else{ 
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

					//insert ke server
					$this->db->query("delete from pabrik.transaksi_timbangan where kode_pt='".$kode_pt."' and notiket='".$notiket."'");
					$query2 = $this->db->query("INSERT into pabrik.transaksi_timbangan
	  									VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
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
	  										$rendeman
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
 		}
	 	$akhir = date('d/m/Y H:i:s');

	 	$this->db->query("insert into  log_job values ('".$awal."','".$akhir."','".$status."')");


	  
	}*/

 public function upload_pabrik()
	{
		//firman tes
/*
		$awal = date('d/m/Y H:i:s');

		
		$db_obj = $this->load->database('pabrik',TRUE);
		$connected = $db_obj->initialize();
		// cek database connect atau tidak 
	 	if (!$connected) {
		   $status = "not connected";
		}else{ 
		  	$status = "connected";
	 	  	$pabrik = $this->load->database('pabrik', TRUE); // the TRUE paramater tells CI that you'd like to return the database object.
	 	  	
			//select setup harga dari server
			$kueri = $this->db->query("select * from pabrik.setup_harga");
			$kueri2 = $pabrik->query("delete from pabrik.setup_harga");
			foreach($kueri->result() as $row){
				$pabrik->query("INSERT into pabrik.setup_harga VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?)",
								array($row->kode_pt,
									  $row->tgl,
									  $row->harga,
									  $row->id_posting,
									  $row->insert_date,
									  $row->lokasi,
									  $row->nama_file,
									  $row->flag,
									  $row->kode_npk1,
									  $row->kode_npk2,
									  $row->kode_npk3,
									  $row->is_approved,
									  $row->no_trx
									));
			}	 
			  
 		}
	 	$akhir = date('d/m/Y H:i:s');

	 	$this->db->query("insert into  log_job values ('".$awal."','".$akhir."','".$status."')");  
	*/
	}
	public function view_log(){
		$sql = $this->db->query("select * from log order by insert_date desc limit 1");
		foreach ($sql->result() as $row) {
			echo $row->keterangan."<br>";
		}

	}


	public function refresh_realiasi_blok(){
		echo "ASd;";
			$sql = $this->db->query("select a.*,to_char(b.tgl_register,'DD/MM/YYYY') as tgl_register from payroll.transaksi_aktifitas_detail a
									 left join payroll.transaksi_aktifitas_heading b on a.kode_pt=b.kode_pt and a.no_transaksi=b.no_transaksi
									 where b.tgl_register between '01/12/2017' and '31/12/2017'
									 and (a.kode_activity ='301012601' ) order by a.kode_pt,b.tgl_register");
								 
		foreach($sql->result() as $row){
			$param['kode_activity'] = $row->kode_activity;
			if(trim($row->kode_activity)=='301012601'){
			  $param['groupPanen'] = 'PANEN';
			}else{
			  $param['groupPanen'] = 'TANAM';
			} 
			$param['kode_blok']  = $row->kode_blok;
			$param['identitas']  = $row->kode_blok;
			$param['site']  = $row->kode_pt;
			$tgl = explode('/', $row->tgl_register);
			$param['bulan_trans'] = $tgl[1];
			$param['tahun_trans'] = $tgl[2];
			$param['bulan_tanam'] = trim($row->bulan_tanam);
			$param['tahun_tanam'] = $row->tahun_tanam;
			$param['jumlah'] = $row->fisik_hasil;
			$param['tm']=$row->tm;
			$this->landclear_model->realisasi_blok($param,'+');

		}
	}

	public function get_image_cctv(){
		$url=$this->input->post('url');
		$channel=$this->input->post('channel');
		$username=$this->input->post('username');	
		$password=$this->input->post('password');

		$URL='http://192.168.6.250/stw-cgi/video.cgi?msubmenu=snapshot&action=view&channel='.$channel;

		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL,$URL);
		curl_setopt($ch, CURLOPT_TIMEOUT, 30); //timeout after 30 seconds
		curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
		curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_ANY);
		curl_setopt($ch, CURLOPT_USERPWD, "$username:$password");
		$result=curl_exec ($ch);
		$status_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);   //get status code
		curl_close ($ch);

		// $url = $this->input->post('url'); 		
		$im = imagecreatefromstring($result);
        ob_start();
        imagejpeg($im,NULL,100);
        $outputBuffer = ob_get_clean();
        $base64 = base64_encode($outputBuffer);

        $x= 'data:image/jpg;base64,'.$base64;
        $output=array('data'=>$x);
		echo json_encode($output);
            
	}

	public function get_weight_from_server(){
		$url=$this->input->post('url');
		$channel=$this->input->post('channel');
		$username=$this->input->post('username');	
		$password=$this->input->post('password');

		$URL='http://192.168.6.29/siap/index.php/tool/get_weight';

		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL,$URL);
		curl_setopt($ch, CURLOPT_TIMEOUT, 30); //timeout after 30 seconds
		curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
		curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_ANY);
		$result=curl_exec ($ch);
		$status_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);   //get status code
		curl_close ($ch);

	    echo $result;

            
	}

	public function test_coding(){

		 // $arr=array();
		 // for ($i=0; $i < 10 ; $i++) { 
		 // 	if ($i ==0 || $i==1){
		 // 		$nilai=1;
		 // 		echo "1,";		 		
		 // 		array_push($arr, $nilai);
		 // 	}
		 	
		 // 	 else if  ($i ==8 ){

		 // 		$nilai = (floatval($arr[$i-1]) + floatval($arr[$i-2]))  -1;
		 // 		echo $nilai .",";		 		
		 // 		array_push($arr, $nilai);
		 // 	 }else{

		 // 		$nilai = (floatval($arr[$i-1]) + floatval($arr[$i-2]))  ;
		 // 		if($i==9){
		 // 			echo $nilai;
		 // 		}else{
		 // 			echo $nilai .",";		
		 // 		}
		 				 		
		 // 		array_push($arr, $nilai);
		 // 	 }
		 // }
		 $this->showderet('20');
		 //print_r($arr);
	}

	public function showderet( $x) {
	     if($x>1){
	             $this->showDeret($x-1);
	     }
	    if(($x%5) != 0){
	          echo $x; 
	    }else{
	          echo '!';
	    }             
	}

	public function cetak_kontrak_borongan(){

		// $param = array("014/10411/PK/KL/2/1/08-2017.2-314","011/10411/PK/KL/2/1/08-2017.2-314");

		// for ($i=0; $i <=1 ; $i++) { 
		// 	$this->load->library('word');
		// 	$data['no_kontrak']=$param[$i];
		// 	$datax['no_kontrak']=$param[$i];
		// 	$datax['dept']='1';
		// 	$datax['detail'] = $this->spk_model->loadDetailkontrak($data);	
		// 	$this->load->view('spk/laporan/spk_trans2.2.php',$datax);
		// }
		$data['view'] = "setup/kontrak_borongan.php";
		$data['sideMenu'] = "menu/menuHome.php";	
		$this->load->view('mainmenu',$data);
		
		
	}

	public function proses_kontrak_borongan(){


			$this->load->library('word');
			$data['no_kontrak']=str_replace('_','/',$this->uri->segment(3));
			$datax['no_kontrak']=str_replace('_','/',$this->uri->segment(3));
			$datax['dept']='1';
			$datax['detail'] = $this->spk_model->loadDetailkontrak($data);	
			$this->load->view('spk/laporan/spk_trans2.2.php',$datax);

		
		
	}

	public function copy_laba_rugi(){
		 $query1 = $this->db->query("SELECT kode_pt,jenis_tutup,kode_perkiraan 
                                  FROM ACCOUNTING.setup_kode_laba_rugi
                                  WHERE KODE_PT <> '10111' ");
      foreach ($query1->result() as $row) {
        $query2 = $this->db->query("INSERT INTO accounting.setup_kode_laba_rugi
                                  SELECT '".$row->kode_pt."',jenis_tutup,kode_perkiraan,now() 
                                  FROM accounting.setup_kode_laba_rugi
                                  WHERE kode_pt = '10111'
                                  AND kode_perkiraan NOT IN 
                                  (SELECT kode_perkiraan 
                                    FROM accounting.setup_kode_laba_rugi
                                    WHERE kode_pt = '".$row->kode_pt."')");
      }
	}


	//1,1,2,3,5,8,13,21,33,54
	//1,1,2,3,5,8,13,21,33,54,
	 // / 1,1,2,3,5,8,13,21,34,55,

	public function insert_grafik_panen() {
		$this->db->query("TRUNCATE TABLE grafik_panen");
		$query = $this->db->get('payroll.vw_grafik_panen');
		$i=1;
		foreach ($query->result_array() as $row) {
			$query2 = $this->db->query("INSERT INTO grafik_panen 
	                                    VALUES (?,?,?,?,?,?,?,?,?,?,
	                                    	    ?,?,?)",
	                                    array(
			                                    $row['kode_pt'],
			                                    $row['npk_mandor'],
			                                    $row['tgl_register'],
			                                    $row['no_npk'],
			                                    $row['kode_blok'],
			                                    $row['kode_activity'],
			                                    $row['bulan_tanam'],
			                                    $row['tahun_tanam'],
			                                    $row['tm'],
			                                    $row['ps3'],
			                                    $row['fisik_hasil'],
			                                    $row['tot_panen'],
			                                    $row['nama_pekerjaan']));
			
			//echo $i.'==>'.$this->db->last_query().'<br>';
			$i++;
		}

		if($query2){
			echo "<script>setTimeout(function(){ alert('Data Telah Berhasil Terupdate'); }, 30000);</script>";
			$grafik_komparasi_url = base_url().'index.php/dashboard/form_grafik_komparasi';
			header('Location: ' . $grafik_komparasi_url);
		} else {
			echo "<script>setTimeout(function(){ alert('Data Gagal Terupdate'); }, 3000);</script>";
			header('Location: ' . $grafik_komparasi_url);
		} 
	}

	public function proses_insert_grafik_panen() {
		$result = array();
		$result['valid'] = 1;
		$result['msg'] = '';

		$this->db->query("TRUNCATE TABLE grafik_panen");
		$query = $this->db->get('payroll.vw_grafik_panen');
		$i=1;
		foreach ($query->result_array() as $row) {
			$query2 = $this->db->query("INSERT INTO grafik_panen 
	                                    VALUES (?,?,?,?,?,?,?,?,?,?,
	                                    	    ?,?,?)",
	                                    array(
			                                    $row['kode_pt'],
			                                    $row['npk_mandor'],
			                                    $row['tgl_register'],
			                                    $row['no_npk'],
			                                    $row['kode_blok'],
			                                    $row['kode_activity'],
			                                    $row['bulan_tanam'],
			                                    $row['tahun_tanam'],
			                                    $row['tm'],
			                                    $row['ps3'],
			                                    $row['fisik_hasil'],
			                                    $row['tot_panen'],
			                                    $row['nama_pekerjaan']));
			
			//echo $i.'==>'.$this->db->last_query().'<br>';
			$i++;
		}

		if($query2) {
			$result['msg'] = 'Data Realisasi Panen Berhasil di Update!';
		} else {
			$result['valid'] = 0;
			$result['msg'] = 'Data Realisasi Gagal terupdate!';
		}

		echo json_encode($result);
	}

	public function refresh_harga_satuan(){

		// $query = $this->db->query("SELECT a.Kode_pt FROM accounting.tperusahaan a WHERE a.grup_detail='D' ");
  //    	 foreach ($query->result() as $rowx) {

   
		
      

		$sql = $this->db->query("select a.kode_pt,a.kode_barcode from inventory.master_barang a
						 where a.kode_pt='10221' and kode_barcode in 
						('020001'
						,'01390002'
						,'70006'
						,'01340005'
						,'01410005'
						,'190045'
						,'02170059'
						,'170017'
						,'02170070'
						,'1700012'
						,'02170073')");	
			//cari tanggal last opname
        foreach ($sql->result() as $row) {
        	$kode_pt = $row->kode_pt;
			$kode_barcode=$row->kode_barcode;
			//$kode_jenis=$row->kode_jenis;
			//$qty =$row->jumlah;
			//$harga=$row->harga_satuan;
			//$satuan_ttg=$row->satuan;
       		
       		// $xx = $this->db->query("select to_char(tgl_opname,'DD/MM/YYYY') as tgl_opname from inventory.master_barang_stock_opname where kode_pt='".$kode_pt."' order by tgl_opname  desc limit 1");
        	// if($xx->num_rows > 0){
         //  		$opname = $xx->result();
         // 		 $lastOpname = $opname[0]->tgl_opname;
         // 	 }else{
         //  		$lastOpname='';
         //  	}
        //update stok dan harga barang
      	  //hitung opname untuk stok dan harga pokok    
      	  $hso = $this->inventory_model->hitung_stock_opname($kode_barcode,$kode_pt,'','30/12/2017');

          $stok_ttg  = $hso['jumlah_ttg'];
          $harga_ttg = $hso['harga_ttg'];
          

            $hargapokok_ttg = floatval($harga_ttg);
           

            $sumStock =  floatval($stok_ttg);

            if($sumStock == '0'){
              $harga_pokok=0;
            }else{
              $harga_pokok = floatval($hargapokok_ttg) / floatval($sumStock);
              $harga_pokok = round($harga_pokok); 
            }
                

           
          $this->db->query("update inventory.master_barang set harga_pokok =".$harga_pokok." where kode_barcode='".$kode_barcode."' 
                              and kode_pt='".$kode_pt."'");
          $this->db->query("update inventory.master_barang_stock_opname set harga_pokok =".$harga_pokok." where kode_barcode='".$kode_barcode."' 
                              and kode_pt='".$kode_pt."'");
           }

    
	   // }
	}

	public function upload_timbangan() { 
		$this->tool_model->model_upload_timbangan();
		
	}

	public function upload_harga(){
		$this->tool_model->model_upload_harga();
	}


	 public function copy_all_kode_jenis(){
    $query = $this->db->query("SELECT a.Kode_pt FROM accounting.tperusahaan a WHERE a.grup_detail='D' and kode_pt <> '10213'");
      foreach ($query->result() as $row) {
        $this->db->query("insert into inventory.master_jenis_barang(kode_jenis,kode_pt,jenis_barang,nama_jenis,flag,insert_date)
                  select kode_jenis,".$row->kode_pt.",jenis_barang,nama_jenis,flag,insert_date from inventory.master_jenis_barang where kode_pt='10213' and kode_jenis='999'");
      }
	}

	 public function update_sts_perkiraan(){
    $query = $this->db->query("select kode_pt,kode_perkiraan from accounting.setup_kode_activity where dept <> '3' group by kode_pt,kode_perkiraan");
      foreach ($query->result() as $row) {
      	$kode_pt 		= $row->kode_pt;
      	$kode_perkiraan = $row->kode_perkiraan;
        $this->db->query("update accounting.setup_kode_perkiraan set status_aktivity='t' where kode_pt ='".$kode_pt."' and kode_perkiraan='".$kode_perkiraan."'");
      }
	}

	public function test_coding2(){
		$N = 123;
		    // write your code in PHP7.0
		    $split_a = str_split($N);
		    $split_b = str_split($N);
		    $count_split_a = count($split_a);
		    $count_split_b = count($split_b);

			
		    $val = "";
		    $key = -1;
		    
		    for ($i=0; $i < $count_split_a; $i++) { 
		    	$exist = false;
	
			        $char_a = $split_a[$i];
			       	$max = -9999;
			        for ($j=0; $j < $count_split_b; $j++) { 
			        	if(isset($split_b[$j])){
				            $char_b = $split_b[$j];
				            $a = ($char_b >= $char_a) && ($char_b >= $max);
		
				           
				            if($a){
				                $string = $char_b;
				                $key = $j;
				                $exist = true;				             
				            }else if(($count_split_a-1) == $i){
				            	$string = $char_b;
				            	$exist = true;
				            }

			            	if($char_b > $max ){
			            		$string_b = $char_b;
			                	$key_b = $j;
			                	$max = $char_b;
			            	}

				            
				        }
			        }

			        if($exist){
			            	unset($split_b[$key]);	
				        	$order = $string;		  
			
			        }else{
			        	
				        	unset($split_b[$key_b]);	
				        	$order = $string_b;
				        	
					
			        }
			        
			 		$val .= $order;
			 		
			        
	
		    }

		   echo $val;
		   //print_r($val);
		 
	}

	public function update_heading_tad(){
		$sql = $this->db->query("select no_transaksi,sum(nilai_hk+puding+premi+lembur+t_jabatan + t_makan + t_transport - pinalti) as total from payroll.transaksi_aktifitas_detail 
								where kode_pt in ('10321','10322','10511') and (tgl_register between '26/12/2017' and '25/01/2018') group by no_transaksi");
		foreach ($sql->result() as $row) {
			$no_transaksi = $row->no_transaksi;
			$total = $row->total;
			$this->db->query("update payroll.transaksi_aktifitas_heading set total = ".$total." where no_transaksi='".$no_transaksi."'");
		}
	}

	public function refresh_pajak(){
		$this->load->model('payroll_model');
		$this->db->trans_start();

		$lokasi 	  = '2';
		$site  		  = '10211';
		$periodeAwal  = '26/12/2017';
		$periodeAkhir = '25/01/2018';
		$no_ba 		  = '20/10211/BAHK/01-2018.291';	
		$tgl_ba		  = "01/01/2017";
		$tipe 		  = "proses";
		$this->db->query("delete from payroll.perhitungan_pajak where no_ba='".$no_ba."' ");
    	$this->db->query("delete from payroll.pajak_detail where no_ba='".$no_ba."' ");
	    $this->payroll_model->pajak_bulanan($lokasi,$site,$periodeAwal,$periodeAkhir,$no_ba,$tgl_ba,$tipe);
	    
	    $this->db->trans_complete();
	}

	public function update_master_barang_price_by_po(){
		$sql=$this->db->query("select a.kode_pt,a.kode_barcode,a.nama_barang,b.harga_satuan from inventory.master_barang a
								left join (select kode_barcode,kode_pt,max(harga_satuan) as harga_satuan 
								from inventory.transaksi_po_detail group by kode_barcode,kode_pt) b
											on  a.kode_pt=b.kode_pt and a.kode_barcode=b.kode_barcode
								WHERE b.harga_satuan is not null and b.harga_satuan > 0");
		$i = 0;
		foreach ($sql->result() as $row) {
			$kode_pt 	  = $row->kode_pt;
			$kode_barcode = $row->kode_barcode;
			$harga_satuan = $row->harga_satuan;
			$this->db->query("update inventory.master_barang set harga_pokok = ".$harga_satuan." where kode_pt='".$kode_pt."' and kode_barcode='".$kode_barcode."'");
			$i++;
		}
		

		echo $i." rows affected";
	}

	public function update_master_barang_opname_price_by_po(){
		$sql=$this->db->query("select a.kode_pt,a.kode_barcode,a.nama_barang,b.harga_satuan from inventory.master_barang_stock_opname a
								left join (select kode_barcode,kode_pt,max(harga_satuan) as harga_satuan from inventory.transaksi_po_detail group by kode_barcode,kode_pt) b
											on  a.kode_pt=b.kode_pt and a.kode_barcode=b.kode_barcode
								WHERE b.harga_satuan is not null and b.harga_satuan > 0
								group by a.kode_pt,a.kode_barcode,a.nama_barang,b.harga_satuan
								");
		$i = 0;
		foreach ($sql->result() as $row) {
			$kode_pt 	  = $row->kode_pt;
			$kode_barcode = $row->kode_barcode;
			$harga_satuan = $row->harga_satuan;
			$this->db->query("update inventory.master_barang_stock_opname set harga_pokok = ".$harga_satuan." where kode_pt='".$kode_pt."' and kode_barcode='".$kode_barcode."'");
			$i++;
		}
		
		echo $i." rows affected";
	}

	public function update_skb_price_by_po(){
		$sql=$this->db->query("select a.kode_pt,a.kode_barcode,a.nama_barang,b.harga_satuan from inventory.transaksi_fkb_detail a
								left join (select kode_barcode,kode_pt,max(harga_satuan) as harga_satuan from inventory.transaksi_po_detail group by kode_barcode,kode_pt) b
											on  a.kode_pt=b.kode_pt and a.kode_barcode=b.kode_barcode
								WHERE b.harga_satuan is not null and b.harga_satuan > 0
								group by a.kode_pt,a.kode_barcode,a.nama_barang,b.harga_satuan
								");
		$i = 0;
		foreach ($sql->result() as $row) {
			$kode_pt 	  = $row->kode_pt;
			$kode_barcode = $row->kode_barcode;
			$harga_satuan = $row->harga_satuan;
			$this->db->query("update inventory.transaksi_fkb_detail set harga_satuan = ".$harga_satuan." , total_harga = jumlah * ".$harga_satuan." where kode_pt='".$kode_pt."' and kode_barcode='".$kode_barcode."'");
			$i++;
		}

		$sql2=$this->db->query("select a.no_fkb,sum(a.jumlah*a.harga_satuan) as total_harga from inventory.transaksi_fkb_detail a						
								group by a.no_fkb
								");
	
		foreach ($sql2->result() as $row2) {
			$no_skb	  = $row2->no_fkb;
			$total_harga = $row2->total_harga;
			if($total_harga != null){
				$this->db->query("update inventory.transaksi_fkb_heading set total_harga = ".$total_harga." where no_fkb='".$no_skb."'");
			}
			
			$i++;
		}
		
		echo $i." rows affected";
	}

	public function request_pak_tr(){
		$sql = $this->db->query("select  a.kode_pt,
												a.kode_barcode::text,
												b.nama_barang,
												date(a.tgl_opname) as tanggal,
												b.satuan , 
												a.stok_akhir as jumlah_so,
												a.harga_pokok as harga_satuan_so ,
												(a.stok_akhir * a.harga_pokok) as total_so,
												0 as jumlah_ttg,
												0 as harga_satuan_ttg ,
												0 as total_ttg,
												0 as jumlah_skb,
												0 as harga_satuan_skb ,
												0 as total_skb,
												'-' as lokasi,
												'-' as bulan_pembulatan,
												'-' as tahun_pembulatan,'1' as urutan
								from inventory.master_barang_stock_opname a
												left join inventory.master_barang b on a.kode_pt=b.kode_pt and a.kode_barcode=b.kode_barcode 
								where a.tgl_opname='31/12/2016' and  a.kode_pt='10211'
								union all
								select  a.kode_pt,
												b.kode_barcode::text,
												b.nama_barang,
												date(a.tgl_ttg) as tanggal,
												b.satuan , 
												0 as jumlah_so,
												0 as harga_satuan_so ,
												0 as total_so,
												b.jumlah as jumlah_ttg,
												b.harga_satuan as harga_satuan_ttg ,
												(b.jumlah * b.harga_satuan) as total_ttg,				
												0 as jumlah_skb,
												0 as harga_satuan_skb ,
												0 as total_skb ,
												'-' as lokasi,
												'-' as bulan_pembulatan,
												'-' as tahun_pembulatan,'2' as urutan
								from inventory.transaksi_ttg_heading a 
											left join inventory.transaksi_ttg_detail b on a.kode_pt=b.kode_pt and a.no_ttg=b.no_ttg
											left join inventory.master_barang c on b.kode_pt=c.kode_pt and b.kode_barcode=c.kode_barcode
								where a.tgl_ttg  between '01/01/2017' and '31/12/2017' and a.kode_pt='10211'
								union all
								select  a.kode_pt,
												b.kode_barcode::text,
												b.nama_barang,
												date(a.tgl_fkb) as tanggal,
												b.satuan , 
												0 as jumlah_so,
												0 as harga_satuan_so ,
												0 as total_so,
												0 as jumlah_ttg,
												0 as harga_satuan_ttg ,
												0 as total_ttg ,
												b.jumlah as jumlah_skb,
												b.harga_satuan as harga_satuan_skb ,
												(b.jumlah * b.harga_satuan) as total_skb ,
												b.lokasi as lokasi,
												d.bulan_pembulatan,
												d.tahun_pembulatan,'3' as urutan
								from inventory.transaksi_fkb_heading a 
											left join inventory.transaksi_fkb_detail b on a.kode_pt=b.kode_pt and a.no_fkb=b.no_fkb
											left join inventory.master_barang c on b.kode_pt=c.kode_pt and b.kode_barcode=c.kode_barcode
											left join (select kode_pt,kode_blok,bulan_pembulatan,tahun_pembulatan from landclearing.master_blok  group by kode_pt,kode_blok,bulan_pembulatan,tahun_pembulatan) 
															d on a.kode_pt = d.kode_pt and b.lokasi=d.kode_blok
								where a.tgl_fkb  between '01/01/2017' and '31/12/2017' and a.kode_pt='10211'
								order by kode_barcode,tanggal,urutan ");
		$data['mutasi'] = $sql->result();

		$this->load->library('excel');
		$this->load->view('inventory/excel_so',$data);
	}

	public function update_tgl_tutup_kontrak(){
		$data_kontrak = $this->db->get('spk.kontrak_heading');

		if($data_kontrak->num_rows() > 0) {
			foreach ($data_kontrak->result() as $row) {
				if($row->tgl_akhir != '' OR $row->tgl_akhir != NULL) {
					$this->db->query("UPDATE spk.kontrak_heading SET lama_retensi_baru = ".(($row->lama_retensi != NULL OR $row->lama_retensi != '') ? $row->lama_retensi : 0).",tgl_tutup_kontrak = '".$row->tgl_akhir."' WHERE no_kontrak = '".$row->no_kontrak."' ");
					echo $this->db->last_query().'<br>';
				}
			}
		}
	}

	public function loop(){
		$n = array('A','B','C','D','E');
		$num =1;
		for ($i=0; $i < count($n) ; $i++) { 
			//echo $n[$i]." ";
			for ($j=0; $j < count($n); $j++) { 
				if($j==0){
					echo $n[$i]." ";
				}else if ($i==0){
					echo $n[$j]." ";
				}else{
					echo $num." ";
					$num++;
				}
			}
			echo "<br>";
		}
	}

	public function generate_cuti(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['status'] = 'JOB';
		 
		$result = $this->payroll_model->model_generate_cuti($data);


		if ($result){
			$output=array('output'=>'true');	
		}else{
			$output=array('output'=>'fail');
		}
		echo json_encode($output);

	}

	public function update_master_barang_price_by_acuan_harga(){
		$sql=$this->db->query("
		select a.kode_pt,a.kode_barcode,a.nama_barang,b.harga_satuan from inventory.master_barang a
										left join (select kode_barcode,kode_pt,max(harga) as harga_satuan 
										from temp_harga_barang group by kode_barcode,kode_pt) b
													on  a.kode_pt=b.kode_pt and a.kode_barcode=b.kode_barcode
										WHERE b.harga_satuan is not null and b.harga_satuan > 0 and a.stok_akhir >0 and a.harga_pokok <=100");
		$i = 0;
		foreach ($sql->result() as $row) {
			$kode_pt 	  = $row->kode_pt;
			$kode_barcode = $row->kode_barcode;
			$harga_satuan = $row->harga_satuan;
			$this->db->query("update inventory.master_barang set harga_pokok = ".$harga_satuan." where kode_pt='".$kode_pt."' and kode_barcode='".$kode_barcode."'");
			$i++;
		}
		

		echo $i." rows affected";
	}

	public function update_master_barang_opname_price_by_acuan_harga(){
		$sql=$this->db->query("select a.kode_pt,a.kode_barcode,a.nama_barang,b.harga_satuan from inventory.master_barang_stock_opname a
								left join (select kode_barcode,kode_pt,max(harga) as harga_satuan from 
													temp_harga_barang group by kode_barcode,kode_pt) b
											on  a.kode_pt=b.kode_pt and a.kode_barcode=b.kode_barcode
								WHERE b.harga_satuan is not null and b.harga_satuan > 0 and a.stok_akhir >0 and a.harga_pokok <=100
								group by a.kode_pt,a.kode_barcode,a.nama_barang,b.harga_satuan
														");
		$i = 0;
		foreach ($sql->result() as $row) {
			$kode_pt 	  = $row->kode_pt;
			$kode_barcode = $row->kode_barcode;
			$harga_satuan = $row->harga_satuan;
			$this->db->query("update inventory.master_barang_stock_opname set harga_pokok = ".$harga_satuan." where kode_pt='".$kode_pt."' and kode_barcode='".$kode_barcode."'");
			$i++;
		}
		
		echo $i." rows affected";
	}

	public function update_skb_price_by_acuan_harga(){
		$sql=$this->db->query("select a.kode_pt,a.kode_barcode,a.nama_barang,b.harga_satuan from inventory.transaksi_fkb_detail a
								left join (select kode_barcode,kode_pt,max(harga) as harga_satuan from temp_harga_barang 
													group by kode_barcode,kode_pt) b
											on  a.kode_pt=b.kode_pt and a.kode_barcode=b.kode_barcode
								WHERE b.harga_satuan is not null and b.harga_satuan > 0 and a.jumlah >0 and a.harga_satuan <=100
								group by a.kode_pt,a.kode_barcode,a.nama_barang,b.harga_satuan
								");
		$i = 0;
		foreach ($sql->result() as $row) {
			$kode_pt 	  = $row->kode_pt;
			$kode_barcode = $row->kode_barcode;
			$harga_satuan = $row->harga_satuan;
			$this->db->query("update inventory.transaksi_fkb_detail set harga_satuan = ".$harga_satuan." , total_harga = jumlah * ".$harga_satuan." where kode_pt='".$kode_pt."' and kode_barcode='".$kode_barcode."'");
			$i++;
		}

		$sql2=$this->db->query("select a.no_fkb,sum(a.jumlah*a.harga_satuan) as total_harga from inventory.transaksi_fkb_detail a						
								group by a.no_fkb
								");
	
		foreach ($sql2->result() as $row2) {
			$no_skb	  = $row2->no_fkb;
			$total_harga = $row2->total_harga;
			if($total_harga != null){
				$this->db->query("update inventory.transaksi_fkb_heading set total_harga = ".$total_harga." where no_fkb='".$no_skb."'");
			}
			
			$i++;
		}
		
		echo $i." rows affected";
	}

	function update_blok_all_transaksi(){
		$this->db->trans_start();

		$blok_asal = $this->input->post('blok_asal');
		$blok_ubah = $this->input->post('blok_ubah');
		$kode_pt = $this->input->post('kode_pt');
		$this->db->query("update payroll.transaksi_aktifitas_detail set kode_blok='".$blok_ubah."' where kode_blok='".$blok_asal."' and kode_pt='".$kode_pt."'");
		$this->db->query("update payroll.gaji_detail set kode_blok='".$blok_ubah."' where kode_blok='".$blok_asal."'  and kode_pt='".$kode_pt."'");
		$this->db->query("update spk.ppk_detail set lokasi = '".$blok_ubah."' where lokasi='".$blok_asal."'  and kode_pt='".$kode_pt."'");
		$this->db->query("update spk.tahk_detail set lokasi='".$blok_ubah."' where lokasi='".$blok_asal."'  and kode_pt='".$kode_pt."'");
		$this->db->query("update spk.bapp_detail set lokasi='".$blok_ubah."' where lokasi='".$blok_asal."'  and kode_pt='".$kode_pt."'");
		$this->db->query("update inventory.transaksi_fpb_detail set lokasi='".$blok_ubah."' where lokasi='".$blok_asal."'  and kode_pt='".$kode_pt."'");
		$this->db->query("update inventory.transaksi_fkb_detail set lokasi='".$blok_ubah."' where lokasi='".$blok_asal."'  and kode_pt='".$kode_pt."'");
		$this->db->query("update landclearing.check_list_heading set kode_lokasi='".$blok_ubah."' where kode_lokasi='".$blok_asal."'  and kode_pt='".$kode_pt."'");
		$this->db->query("update landclearing.transaksi_check_list_heading set lokasi_1='".$blok_ubah."' where lokasi_1='".$blok_asal."'  and kode_pt='".$kode_pt."'");
		$this->db->query("update landclearing.transaksi_check_list_heading set lokasi_2='".$blok_ubah."' where lokasi_2='".$blok_asal."'  and kode_pt='".$kode_pt."'");
		$this->db->query("update landclearing.transaksi_check_list_heading set lokasi_3='".$blok_ubah."' where lokasi_3='".$blok_asal."'  and kode_pt='".$kode_pt."'");
		$this->db->query("update landclearing.transaksi_check_list_heading set lokasi_4='".$blok_ubah."' where lokasi_4='".$blok_asal."'  and kode_pt='".$kode_pt."'");
		$this->db->query("update landclearing.transaksi_check_list_heading set lokasi_5='".$blok_ubah."' where lokasi_5='".$blok_asal."'  and kode_pt='".$kode_pt."'");
		$this->db->query("update accounting.transaksi_voucher_detail set kode_lokasi='".$blok_ubah."' where kode_lokasi='".$blok_asal."'  and kode_pt='".$kode_pt."'");
		$this->db->query("update accounting.jurnal_memorial_detail set kode_lokasi='".$blok_ubah."' where kode_lokasi='".$blok_asal."'  and kode_pt='".$kode_pt."'");

		$this->db->trans_complete();
		if ($this->db->trans_status() === FALSE) {
			$output=array('output'=>'false');	
		}else{
			$output=array('output'=>'true');
		} 

		echo json_encode($output);
	}

	function update_saldo_by_cuti() {
		$this->db->trans_start();
		$saldo = $this->db->query("UPDATE payroll.saldo_cuti SET realisasi_cuti = 0, saldo_akhir=saldo_awal-0");			
		$data_cuti = $this->db->order_by('insert_date asc')->get("payroll.transaksi_cuti_heading");
		if($data_cuti->num_rows() > 0) {
			foreach ($data_cuti->result() as $row) {
				$jml_hari = $row->jml_hari;
				$kode_surat = $row->no_transaksi;
				$npk = $row->no_npk;
				$now = $row->insert_date;
				$this->db->query("DELETE FROM payroll.temp_cuti WHERE no_transaksi = ? AND no_npk = ?",array($kode_surat, $npk));
				if(trim($row->sts_cuti) == 'CUTI BESAR') {
					$saldo_cuti_besar = $this->db->get_where('payroll.saldo_cuti', array('kode_pt' => $row->kode_pt,'no_npk' => $row->no_npk, 'status_aktif' => 't', 'status_cuti' => 'CUTI BESAR'));

		            if($saldo_cuti_besar->num_rows() > 0) {
		              if($jml_hari <= $saldo_cuti_besar->row()->saldo_akhir) {
		                  $this->db->query("UPDATE payroll.saldo_cuti SET realisasi_cuti=realisasi_cuti+".$jml_hari.", saldo_akhir=".$saldo_cuti_besar->row()->saldo_awal."-(realisasi_cuti+".$jml_hari.") WHERE kode_pt = '".$saldo_cuti_besar->row()->kode_pt."' AND no_npk = '".$saldo_cuti_besar->row()->no_npk."' AND status_cuti = '".$saldo_cuti_besar->row()->status_cuti."';");
		                  $this->db->query("INSERT INTO payroll.temp_cuti
		                                    VALUES (?,?,?,?,?,?,?,?,?)",
		                                    array(
		                                    $kode_surat,  
		                                    $saldo_cuti_besar->row()->tahun,
		                                    $saldo_cuti_besar->row()->no_npk,
		                                    $jml_hari,
		                                    '2',
		                                    $npk,
		                                    $now,
		                                    $saldo_cuti_besar->row()->kode_pt,
		                                    $saldo_cuti_besar->row()->status_cuti));
		                  
		              }
		            }
				} else {
					$saldo_cuti = $this->db->order_by('no_npk,tahun ASC')->get_where('payroll.saldo_cuti', array('kode_pt' => $row->kode_pt,'no_npk' => $row->no_npk, 'status_aktif' => 't', 'status_cuti' => 'CUTI TAHUNAN')); 
		           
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
		                                    $kode_surat,  
		                                    $row_saldo->tahun,
		                                    $row_saldo->no_npk,
		                                    $real_cuti,
		                                    '2',
		                                    $this->session->userdata['logged_in']['npk'],
		                                    $now,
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
			echo "Failed";	
		}else{
			echo "Success";
		}
	}

	function update_saldo_by_adj() {
		$this->db->trans_start();
		$detail_adj = $this->db->order_by('no_npk asc')->get("payroll.transaksi_adj_cuti_detail");
		if($detail_adj->num_rows() > 0) {
			foreach ($detail_adj->result() as $row) {
		        if($row->status_adj == '1') {
		            $execute = '-';
		        } else {
		            $execute = '+';
		        }

		        $query = $this->db->query("UPDATE payroll.saldo_cuti SET realisasi_cuti = (realisasi_cuti".$execute.$row->jml_adj."), 
		                                                                  saldo_akhir = saldo_awal - (realisasi_cuti".$execute.$row->jml_adj.")
		                                                                  WHERE no_npk = '".$row->no_npk."' AND tahun = '".$row->tahun."' 
		                                                                  AND status_cuti='CUTI TAHUNAN'");
		        echo "UPDATE payroll.saldo_cuti SET realisasi_cuti = (realisasi_cuti".$execute.$row->jml_adj."), 
		                                                                  saldo_akhir = saldo_awal - (realisasi_cuti".$execute.$row->jml_adj.")
		                                                                  WHERE no_npk = '".$row->no_npk."' AND tahun = '".$row->tahun."' 
		                                                                  AND status_cuti='CUTI TAHUNAN';<br>";                                                          	
			}
		}
		$this->db->trans_complete();
		if ($this->db->trans_status() === FALSE) {
			echo "Failed";	
		}else{
			echo "Success";
		}
	}

	public function getAmount(){
		echo $this->tool_model->getAmount('689.564.712.312,52223423423424');
	}
	
	public function upload_sales() { 
		$this->tool_model->model_upload_sales();
		
	}

	public function testAmount(){
// 		$a = "aklimil";

// $b =  strrev($a);
// 		//$a =  $this->tool_model-getAmount('1123123123,0123');
// 		echo $b;
		$a =2;

		$v = $a %2;
		echo $v;
	}

	public function get_weight_spb(){
	    $this->load->helper('file');
	    $URL='http://192.168.6.29/siap/index.php/tool/get_weight';

		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL,$URL);
		curl_setopt($ch, CURLOPT_TIMEOUT, 30); //timeout after 30 seconds
		curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
		curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_ANY);
		$result=curl_exec ($ch);
		$status_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);   //get status code
		curl_close ($ch);

	    if($status_code == 200) {
	    	$status = true;
	    } else {
	    	$status = false;
	    }

	    $weight = '';
		for ($i = 0; $i < strlen($result); $i++) {
		    if (is_numeric($result[$i])) {
		        $weight .= $result[$i];
		    }
		}

	    $output=array('data'=>trim($weight),'status' => $status);
	    echo json_encode($output);
	}


	public function updateKodePtBio(){
		$sql = $this->db->query("select a.no_npk ,a.kode_pt,b.kode_pt as kode_pt_bio from payroll.gaji_detail_bulanan a 
								 left join payroll.master_biodata b on a.no_npk=b.no_npk group by a.no_npk,a.kode_pt,b.kode_pt");
		
		foreach ($sql->result() as $data) {
			$kode_pt_bio = $data->kode_pt_bio;
			$no_npk = $data->no_npk;
			$kode_pt = $data->kode_pt;

			$this->db->query("update payroll.gaji_detail_bulanan set kode_pt_bio = '".$kode_pt_bio."' where no_npk='".$no_npk."' and kode_pt='".$kode_pt."'");
		}
	}
	 
	public function update_tm_spb(){
		$sql = $this->db->query("select a.lokasi, to_char(b.tgl_sj,'MM/YYYY') as tgl_sj ,a.no_sj  from sales.transaksi_sj_detail a
							left join sales.transaksi_sj_heading b on a.no_sj=b.no_sj
							where a.kode_pt='10211' and b.tgl_sj > '01/01/2018'");
		foreach ($sql->result() as $row) {
			$kode_blok=trim($row->lokasi);
			$bulanTahun = trim($row->tgl_sj);
			$no_sj= trim($row->no_sj);

			$sqlx = $this->db->query("select 
			
								  	a.kode_blok ,
							  		a.bulan_pembulatan as bulan_tanam,
								  	a.tahun_pembulatan as tahun_tanam,
								  	
									max(b.tm) as tm
									FROM landclearing.master_blok a	
									left join landclearing.transaksi_potensi_panen b on b.kode_pt=a.kode_pt 
									and b.periode_tanam=(select z.periode from landclearing.master_blok z where z.kode_pt=a.kode_pt and z.kode_blok=b.kode_blok order by luas desc limit 1)
									and b.kode_blok=a.kode_blok 
									and to_char(b.panen_pembulatan,'MM/YYYY')='".$bulanTahun."'
									LEFT JOIN landclearing.standard_marihat y ON y.umur_tahun::integer = b.tm+2 AND a.kode_pt = y.kode_pt
									where a.kode_pt='10211' and a.kode_blok='".$kode_blok."' group by a.kode_pt ,
									a.kode_pt ,
									a.kode_identitas ,
								  	a.kode_blok ,
								  	a.status_proses,
									a.bulan_pembulatan ,
									a.tahun_pembulatan,y.ps3
									 order by a.kode_blok");
			$rowx = $sqlx->result();
			$tm = $rowx[0]->tm;
			$bulan_tanam = $rowx[0]->bulan_tanam;
			$tahun_tanam = $rowx[0]->tahun_tanam;

			$this->db->query("update sales.transaksi_sj_detail set tm='".$tm."', bulan='".$bulan_tanam."' , tahun='".$tahun_tanam."' where kode_pt='10211' and lokasi='".$kode_blok."' and no_sj='".$no_sj."'"); 
		}
	}

	public function update_harga_satuan(){
		// $kode_pt = array('10211');
		// $kode_barcode = '020009';

		
		$qry= $this->db->query("select kode_pt,kode_barcode,'4824' as harga_1,'4727' as harga_2,'4983' as harga_3,'3950' as harga_4,'4783,51' as harga_5 from inventory.master_barang where upper(nama_barang) = 'UREA' 
								UNION
								select kode_pt,kode_barcode,'1935' as harga_1,'1925' as harga_2,'1435' as harga_3,'1600' as harga_4,'1612,73' as harga_5 from inventory.master_barang where upper(nama_barang) = 'ROCK PHOSPHATE' 
								UNION
								select kode_pt,kode_barcode,'4773' as harga_1,'4986' as harga_2,'5050' as harga_3,'4213,64' as harga_4,'4590,91' as harga_5 from inventory.master_barang where upper(nama_barang) like '%MOP%' 
								UNION
								select kode_pt,kode_barcode,'2646' as harga_1,'2601' as harga_2,'2260' as harga_3,'2237,27' as harga_4,'3040' as harga_5 from inventory.master_barang where upper(nama_barang) = 'KIESERITE'  
								UNION
								select kode_pt,kode_barcode,'9637' as harga_1,'9297' as harga_2,'10868' as harga_3,'7750' as harga_4,'10020' as harga_5 from inventory.master_barang where upper(nama_barang) = 'HGFB'

								
								order by kode_pt ");

		foreach ($qry->result() as $data) {
			$kode_pt = $data->kode_pt;
			$kode_barcode=$data->kode_barcode;
			$harga_1 = $data->harga_1;
			$harga_2 = $data->harga_2;
			$harga_3 = $data->harga_3;
			$harga_4 = $data->harga_4;
			$harga_5 = $data->harga_5;

			$sql = $this->db->query("SELECT '2014 SEMESTER 1' AS SEMESTER ,SUM(A.JUMLAH) AS JUMLAH,'01/01/2014' AS TGL_AWAL,'30/06/2014' AS TGL_AKHIR,'1' as urutan,'".$harga_1."' as harga_satuan FROM INVENTORY.TRANSAKSI_TTG_DETAIL A
										LEFT JOIN INVENTORY.transaksi_ttg_heading B ON A.NO_TTG=B.NO_TTG AND A.KODE_PT=B.kode_pt
										WHERE B.TGL_TTG <= '30/06/2014' AND A.KODE_BARCODE='".$kode_barcode."' AND A.KODE_PT='".$kode_pt."'
										UNION
										SELECT '2014 SEMESTER 2' AS SEMESTER ,SUM(A.JUMLAH) AS JUMLAH,'01/07/2014' AS TGL_AWAL ,'31/12/2014' AS TGL_AKHIR,'2' as urutan,'".$harga_2."' as harga_satuan FROM INVENTORY.TRANSAKSI_TTG_DETAIL A
										LEFT JOIN INVENTORY.transaksi_ttg_heading B ON A.NO_TTG=B.NO_TTG AND A.KODE_PT=B.kode_pt
										WHERE (B.TGL_TTG BETWEEN '01/07/2014' AND '31/12/2014') AND A.KODE_BARCODE='".$kode_barcode."' AND A.KODE_PT='".$kode_pt."'
										UNION
										SELECT '2015 - 2016' AS SEMESTER ,SUM(A.JUMLAH) AS JUMLAH ,'01/01/2015' AS TGL_AWAL ,'31/12/2016' AS TGL_AKHIR,'3' as urutan,'".$harga_3."' as harga_satuan FROM INVENTORY.TRANSAKSI_TTG_DETAIL A
										LEFT JOIN INVENTORY.transaksi_ttg_heading B ON A.NO_TTG=B.NO_TTG AND A.KODE_PT=B.kode_pt
										WHERE (B.TGL_TTG BETWEEN '01/01/2015' AND '31/12/2016') AND A.KODE_BARCODE='".$kode_barcode."' AND A.KODE_PT='".$kode_pt."'
										UNION
										SELECT '2017' AS SEMESTER ,SUM(A.JUMLAH) AS JUMLAH ,'01/01/2017' AS TGL_AWAL ,'31/12/2017' AS TGL_AKHIR,'4' as urutan,'".$harga_4."' as harga_satuan FROM INVENTORY.TRANSAKSI_TTG_DETAIL A
										LEFT JOIN INVENTORY.transaksi_ttg_heading B ON A.NO_TTG=B.NO_TTG AND A.KODE_PT=B.kode_pt
										WHERE (B.TGL_TTG BETWEEN '01/01/2017' AND '31/12/2017') AND A.KODE_BARCODE='".$kode_barcode."' AND A.KODE_PT='".$kode_pt."'
										UNION
										SELECT '2018' AS SEMESTER ,SUM(A.JUMLAH) AS JUMLAH,'01/01/2018' AS TGL_AWAL ,'31/12/2018' AS TGL_AKHIR,'5' as urutan,'".$harga_5."' as harga_satuan FROM INVENTORY.TRANSAKSI_TTG_DETAIL A
										LEFT JOIN INVENTORY.transaksi_ttg_heading B ON A.NO_TTG=B.NO_TTG AND A.KODE_PT=B.kode_pt
										WHERE (B.TGL_TTG BETWEEN '01/01/2018' AND '31/12/2018') AND A.KODE_BARCODE='".$kode_barcode."' AND A.KODE_PT='".$kode_pt."'
										ORDER BY urutan");
			$jumlah_sebelumnya = 0;
			$harga_sebelumya = 0;
			$last_total_jumlah = 0;
			$last_total_harga=0;
			foreach ($sql->result() as $row) {
				$tgl_awal = $row->tgl_awal;
				$tgl_akhir = $row->tgl_akhir;
				$jumlah= round($row->jumlah);
				$harga= round($row->harga_satuan);
				$hpp = round((($jumlah * $harga) + ($last_total_harga)) / ($jumlah + $last_total_jumlah));

				$jumlah_sebelumnya = $jumlah;
				$harga_sebelumya  = $hpp;
				$last_total_harga += $jumlah * $hpp;
				$last_total_jumlah += $jumlah; 

				//upadte SKB
					$sql=$this->db->query("select b.kode_barcode,a.no_fkb from inventory.transaksi_fkb_heading a
											left join  inventory.transaksi_fkb_detail b on a.kode_pt=b.kode_pt and a.no_fkb=b.no_fkb								
											WHERE (a.tgl_fkb between  '".$tgl_awal."' and '".$tgl_akhir."' and a.kode_pt='".$kode_pt."' and b.kode_barcode='".$kode_barcode."')
											");
					$i = 0;
					foreach ($sql->result() as $row) {
						$no_fkb=$row->no_fkb;
						$this->db->query("update inventory.transaksi_fkb_detail set harga_satuan = ".$hpp." , total_harga = jumlah * ".$hpp." where kode_pt='".$kode_pt."' and kode_barcode='".$kode_barcode."' and no_fkb='".$no_fkb."'");
						$i++;
					}

					$sql2=$this->db->query("select a.no_fkb,sum(B.jumlah*B.harga_satuan) as total_harga from inventory.transaksi_fkb_heading a
											left join  inventory.transaksi_fkb_detail b on a.kode_pt=b.kode_pt and a.no_fkb=b.no_fkb								
											WHERE (a.tgl_fkb between  '".$tgl_awal."' and '".$tgl_akhir."') and a.kode_pt='".$kode_pt."' 				
											group by a.no_fkb
											");
				
					foreach ($sql2->result() as $row2) {
						$no_skb	  = $row2->no_fkb;
						$total_harga = $row2->total_harga;
						if($total_harga != null){
							$this->db->query("update inventory.transaksi_fkb_heading set total_harga = ".$total_harga." where no_fkb='".$no_skb."'");
						}
						
						$i++;
					}
				//EOF UPDATE SKB

				//update master barang opname
					$this->db->query("update inventory.master_barang_stock_opname set harga_pokok='".$hpp."' where kode_pt='".$kode_pt."' and (tgl_opname between '".$tgl_awal."' and '".$tgl_akhir."') and kode_barcode='".$kode_barcode."'");
				//EOF update master barang opname

				//update master barang
					$this->db->query("update inventory.master_barang set harga_pokok='".$hpp."' where kode_pt='".$kode_pt."' and kode_barcode='".$kode_barcode."'");
				//EOF update master barang 
			}
		}

		
	}

	public function update_harga_satuan2(){
		// $kode_pt = array('10211');
		// $kode_barcode = '020009';

		
		$qry= $this->db->query("select kode_pt,kode_barcode,'1085,91' as harga_1,'1368,26' as harga_2 from inventory.master_barang where upper(nama_barang) = 'DOLOMITE' 
								UNION
								select kode_pt,kode_barcode,'4440' as harga_1,'4818,18' as harga_2 from inventory.master_barang where upper(nama_barang) like '%NPK 14%' 
								order by kode_pt ");

		foreach ($qry->result() as $data) {
			$kode_pt = $data->kode_pt;
			$kode_barcode=$data->kode_barcode;
			$harga_1 = $data->harga_1;
			$harga_2 = $data->harga_2;

			$sql = $this->db->query("SELECT SUM(A.JUMLAH) AS JUMLAH,'01/01/2017' AS TGL_AWAL,'31/12/2017' AS TGL_AKHIR,'1' as urutan,'".$harga_1."' as harga_satuan FROM INVENTORY.TRANSAKSI_TTG_DETAIL A
										LEFT JOIN INVENTORY.transaksi_ttg_heading B ON A.NO_TTG=B.NO_TTG AND A.KODE_PT=B.kode_pt
										WHERE (B.TGL_TTG BETWEEN '01/01/2017' AND '31/12/2017') AND A.KODE_BARCODE='".$kode_barcode."' AND A.KODE_PT='".$kode_pt."'
										UNION
										SELECT SUM(A.JUMLAH) AS JUMLAH,'01/01/2018' AS TGL_AWAL ,'31/12/2018' AS TGL_AKHIR,'2' as urutan,'".$harga_2."' as harga_satuan FROM INVENTORY.TRANSAKSI_TTG_DETAIL A
										LEFT JOIN INVENTORY.transaksi_ttg_heading B ON A.NO_TTG=B.NO_TTG AND A.KODE_PT=B.kode_pt
										WHERE (B.TGL_TTG BETWEEN '01/01/2018' AND '31/12/2018') AND A.KODE_BARCODE='".$kode_barcode."' AND A.KODE_PT='".$kode_pt."'
										oRDER BY urutan");
			$jumlah_sebelumnya = 0;
			$harga_sebelumya = 0;
			$last_total_jumlah = 0;
			$last_total_harga=0;
			foreach ($sql->result() as $row) {
				$tgl_awal = $row->tgl_awal;
				$tgl_akhir = $row->tgl_akhir;
				$jumlah= round($row->jumlah);
				$harga= round($row->harga_satuan);
				$hpp = round((($jumlah * $harga) + ($last_total_harga)) / ($jumlah + $last_total_jumlah));

				$jumlah_sebelumnya = $jumlah;
				$harga_sebelumya  = $hpp;
				$last_total_harga += $jumlah * $hpp;
				$last_total_jumlah += $jumlah; 

				//upadte SKB
					$sql=$this->db->query("select b.kode_barcode,a.no_fkb from inventory.transaksi_fkb_heading a
											left join  inventory.transaksi_fkb_detail b on a.kode_pt=b.kode_pt and a.no_fkb=b.no_fkb								
											WHERE (a.tgl_fkb between  '".$tgl_awal."' and '".$tgl_akhir."' and a.kode_pt='".$kode_pt."' and b.kode_barcode='".$kode_barcode."')
											");
					$i = 0;
					foreach ($sql->result() as $row) {
						$no_fkb=$row->no_fkb;
						$this->db->query("update inventory.transaksi_fkb_detail set harga_satuan = ".$hpp." , total_harga = jumlah * ".$hpp." where kode_pt='".$kode_pt."' and kode_barcode='".$kode_barcode."' and no_fkb='".$no_fkb."'");
						$i++;
					}

					$sql2=$this->db->query("select a.no_fkb,sum(B.jumlah*B.harga_satuan) as total_harga from inventory.transaksi_fkb_heading a
											left join  inventory.transaksi_fkb_detail b on a.kode_pt=b.kode_pt and a.no_fkb=b.no_fkb								
											WHERE (a.tgl_fkb between  '".$tgl_awal."' and '".$tgl_akhir."') and a.kode_pt='".$kode_pt."' 				
											group by a.no_fkb
											");
				
					foreach ($sql2->result() as $row2) {
						$no_skb	  = $row2->no_fkb;
						$total_harga = $row2->total_harga;
						if($total_harga != null){
							$this->db->query("update inventory.transaksi_fkb_heading set total_harga = ".$total_harga." where no_fkb='".$no_skb."'");
						}
						
						$i++;
					}
				//EOF UPDATE SKB

				//update master barang opname
					$this->db->query("update inventory.master_barang_stock_opname set harga_pokok='".$hpp."' where kode_pt='".$kode_pt."' and (tgl_opname between '".$tgl_awal."' and '".$tgl_akhir."') and kode_barcode='".$kode_barcode."'");
				//EOF update master barang opname

				//update master barang
					$this->db->query("update inventory.master_barang set harga_pokok='".$hpp."' where kode_pt='".$kode_pt."' and kode_barcode='".$kode_barcode."'");
				//EOF update master barang 
			}
		}

		
	}

	public function update_harga_satuan3(){
		// $kode_pt = array('10211');
		// $kode_barcode = '020009';

		
		$qry= $this->db->query("select kode_pt,kode_barcode,'4636' as harga_1,'4600' as harga_2 from inventory.master_barang where upper(nama_barang) like '%NPK 12%' 
								order by kode_pt ");

		foreach ($qry->result() as $data) {
			$kode_pt = $data->kode_pt;
			$kode_barcode=$data->kode_barcode;
			$harga_1 = $data->harga_1;
			$harga_2 = $data->harga_2;

			$sql = $this->db->query("SELECT SUM(A.JUMLAH) AS JUMLAH,'01/07/2014' AS TGL_AWAL,'31/12/2014' AS TGL_AKHIR,'1' as urutan,'".$harga_1."' as harga_satuan FROM INVENTORY.TRANSAKSI_TTG_DETAIL A
										LEFT JOIN INVENTORY.transaksi_ttg_heading B ON A.NO_TTG=B.NO_TTG AND A.KODE_PT=B.kode_pt
										WHERE (B.TGL_TTG BETWEEN '01/07/2014' AND '31/12/2014') AND A.KODE_BARCODE='".$kode_barcode."' AND A.KODE_PT='".$kode_pt."'
										UNION
										SELECT SUM(A.JUMLAH) AS JUMLAH,'01/01/2015' AS TGL_AWAL ,'31/12/2018' AS TGL_AKHIR,'2' as urutan,'".$harga_2."' as harga_satuan FROM INVENTORY.TRANSAKSI_TTG_DETAIL A
										LEFT JOIN INVENTORY.transaksi_ttg_heading B ON A.NO_TTG=B.NO_TTG AND A.KODE_PT=B.kode_pt
										WHERE (B.TGL_TTG BETWEEN '01/01/2015' AND '31/12/2018') AND A.KODE_BARCODE='".$kode_barcode."' AND A.KODE_PT='".$kode_pt."'
										oRDER BY urutan");
			$jumlah_sebelumnya = 0;
			$harga_sebelumya = 0;
			$last_total_jumlah = 0;
			$last_total_harga=0;
			foreach ($sql->result() as $row) {
				$tgl_awal = $row->tgl_awal;
				$tgl_akhir = $row->tgl_akhir;
				$jumlah= round($row->jumlah);
				$harga= round($row->harga_satuan);
				$hpp = round((($jumlah * $harga) + ($last_total_harga)) / ($jumlah + $last_total_jumlah));

				$jumlah_sebelumnya = $jumlah;
				$harga_sebelumya  = $hpp;
				$last_total_harga += $jumlah * $hpp;
				$last_total_jumlah += $jumlah; 

				//upadte SKB
					$sql=$this->db->query("select b.kode_barcode,a.no_fkb from inventory.transaksi_fkb_heading a
											left join  inventory.transaksi_fkb_detail b on a.kode_pt=b.kode_pt and a.no_fkb=b.no_fkb								
											WHERE (a.tgl_fkb between  '".$tgl_awal."' and '".$tgl_akhir."' and a.kode_pt='".$kode_pt."' and b.kode_barcode='".$kode_barcode."')
											");
					$i = 0;
					foreach ($sql->result() as $row) {
						$no_fkb=$row->no_fkb;
						$this->db->query("update inventory.transaksi_fkb_detail set harga_satuan = ".$hpp." , total_harga = jumlah * ".$hpp." where kode_pt='".$kode_pt."' and kode_barcode='".$kode_barcode."' and no_fkb='".$no_fkb."'");
						$i++;
					}

					$sql2=$this->db->query("select a.no_fkb,sum(B.jumlah*B.harga_satuan) as total_harga from inventory.transaksi_fkb_heading a
											left join  inventory.transaksi_fkb_detail b on a.kode_pt=b.kode_pt and a.no_fkb=b.no_fkb								
											WHERE (a.tgl_fkb between  '".$tgl_awal."' and '".$tgl_akhir."') and a.kode_pt='".$kode_pt."' 				
											group by a.no_fkb
											");
				
					foreach ($sql2->result() as $row2) {
						$no_skb	  = $row2->no_fkb;
						$total_harga = $row2->total_harga;
						if($total_harga != null){
							$this->db->query("update inventory.transaksi_fkb_heading set total_harga = ".$total_harga." where no_fkb='".$no_skb."'");
						}
						
						$i++;
					}
				//EOF UPDATE SKB

				//update master barang opname
					$this->db->query("update inventory.master_barang_stock_opname set harga_pokok='".$hpp."' where kode_pt='".$kode_pt."' and (tgl_opname between '".$tgl_awal."' and '".$tgl_akhir."') and kode_barcode='".$kode_barcode."'");
				//EOF update master barang opname

				//update master barang
					$this->db->query("update inventory.master_barang set harga_pokok='".$hpp."' where kode_pt='".$kode_pt."' and kode_barcode='".$kode_barcode."'");
				//EOF update master barang 
			}
		}

		
	}

	public function update_sisa_po_on_ttg(){
		$sql = $this->db->query("
								select a.no_ttg,b.kode_barcode,coalesce(sum(b.jumlah),0) as jumlah_ttg ,
								coalesce(c.jumlah,0) as jumlah_po ,
								(select coalesce(sum(x.jumlah),0) from inventory.transaksi_ttg_detail x 
									left join inventory.transaksi_ttg_heading y on x.no_ttg=y.no_ttg
									where x.kode_pt=a.kode_pt and x.kode_barcode=b.kode_barcode and y.no_po=a.no_po and y.tgl_ttg < a.tgl_ttg) as ttg_sebelumnya
								from inventory.transaksi_ttg_heading a
								left join inventory.transaksi_ttg_detail b on a.kode_pt=b.kode_pt and a.no_ttg=b.no_ttg
								left join inventory.transaksi_po_detail c on a.kode_pt=c.kode_pt and b.kode_barcode=c.kode_barcode and a.no_po=c.no_po

								where (a.tgl_ttg between '31/05/2017 ' and '31/05/2018')
								group by a.no_ttg,b.kode_barcode,c.jumlah,a.kode_pt,a.no_po order by a.tgl_ttg");

		foreach($sql->result() as $row){
			$no_ttg = $row->no_ttg;
			$kode_barcode = $row->kode_barcode;
			$jumlah_ttg = $row->jumlah_ttg;
			$jumlah_po = $row->jumlah_po;
			$ttg_sebelumnya = $row->ttg_sebelumnya;
			$sisa_po = $jumlah_po - ($jumlah_ttg + $ttg_sebelumnya);

			$this->db->query("update inventory.transaksi_ttg_detail set sisa_po=".$sisa_po." , qty_po = ".$jumlah_po." , ttg_lainya = ".$ttg_sebelumnya." where no_ttg='".$no_ttg."' and kode_barcode='".$kode_barcode."' ");
		}
	
	}

	public function update_harga_satuan4(){
		$kode_pt = '10211';
	    $kode_barcode = '030002';

		$awal = date('H:i');
	


			$sql = $this->db->query("SELECT SUM(A.JUMLAH) AS JUMLAH,to_char(b.tgl_ttg,'DD/MM/YYYY') as tgl_awal, harga_satuan as harga_satuan,
									(select x.tgl_ttg from inventory.transaksi_ttg_heading x 
									 left join inventory.transaksi_ttg_detail y on x.no_ttg=y.no_ttg  
										where x.tgl_ttg > b.tgl_ttg and y.kode_barcode='030002' and y.kode_pt='10211' order by x.tgl_ttg limit 1
									) as tgl_akhir FROM INVENTORY.TRANSAKSI_TTG_DETAIL A
																			LEFT JOIN INVENTORY.transaksi_ttg_heading B ON A.NO_TTG=B.NO_TTG AND A.KODE_PT=B.kode_pt
																			WHERE A.KODE_BARCODE='030002' AND A.KODE_PT='10211' and a.no_ttg <> 'TG.003.1/10211/09-2016.04-46' and a.harga_satuan > 0 and b.flag='2'
																			group by b.tgl_ttg,a.harga_satuan order by b.tgl_ttg
									");
			$jumlah_sebelumnya = 0;
			$harga_sebelumya = 0;
			$last_total_jumlah = 0;
			$last_total_harga=0;

			foreach ($sql->result() as $row) {
				$tgl_awal=$row->tgl_awal;
				$tgl_akhir=$row->tgl_akhir;
				$jumlah= round($row->jumlah);
				$harga= round($row->harga_satuan);
				$hpp = round((($jumlah * $harga) + ($last_total_harga)) / ($jumlah + $last_total_jumlah));

				$jumlah_sebelumnya = $jumlah;
				$harga_sebelumya  = $hpp;
				$last_total_harga += $jumlah * $hpp;
				$last_total_jumlah += $jumlah; 

				//upadte SKB
					$sql=$this->db->query("select b.kode_barcode,a.no_fkb from inventory.transaksi_fkb_heading a
											left join  inventory.transaksi_fkb_detail b on a.kode_pt=b.kode_pt and a.no_fkb=b.no_fkb								
											WHERE (a.tgl_fkb between  '".$tgl_awal."' and '".$tgl_akhir."' and a.kode_pt='".$kode_pt."' and b.kode_barcode='".$kode_barcode."')
											");
					$i = 0;
					foreach ($sql->result() as $row) {
						$no_fkb=$row->no_fkb;
						$this->db->query("update inventory.transaksi_fkb_detail set harga_satuan = ".$hpp." , total_harga = jumlah * ".$hpp." where kode_pt='".$kode_pt."' and kode_barcode='".$kode_barcode."' and no_fkb='".$no_fkb."'");
						$i++;
					}

					$sql2=$this->db->query("select a.no_fkb,sum(B.jumlah*B.harga_satuan) as total_harga from inventory.transaksi_fkb_heading a
											left join  inventory.transaksi_fkb_detail b on a.kode_pt=b.kode_pt and a.no_fkb=b.no_fkb								
											WHERE (a.tgl_fkb between  '".$tgl_awal."' and '".$tgl_akhir."') and a.kode_pt='".$kode_pt."' 				
											group by a.no_fkb
											");
				
					foreach ($sql2->result() as $row2) {
						$no_skb	  = $row2->no_fkb;
						$total_harga = $row2->total_harga;
						if($total_harga != null){
							$this->db->query("update inventory.transaksi_fkb_heading set total_harga = ".$total_harga." where no_fkb='".$no_skb."'");
						}
						
						$i++;
					}
				//EOF UPDATE SKB

				//update master barang opname
					$this->db->query("update inventory.master_barang_stock_opname set harga_pokok='".$hpp."' where kode_pt='".$kode_pt."' and (tgl_opname between '".$tgl_awal."' and '".$tgl_akhir."') and kode_barcode='".$kode_barcode."'");
				//EOF update master barang opname

				//update master barang
					$this->db->query("update inventory.master_barang set harga_pokok='".$hpp."' where kode_pt='".$kode_pt."' and kode_barcode='".$kode_barcode."'");
				//EOF update master barang 
			}
		$akhir=date('H:i');

		echo $awal."=>".$akhir;
		
	}

	public function update_voucher_ppl(){
		// $sql = $$this->db->query("select * from accounting.transaksi_voucher_heading where keterangan like '%PPL%' ");

		// foreach ($sql->result() as $row) {
		// 	$no_referensi = $row->
		// }

		echo strrchr("Hello world! DPL.12312.123.1 ","PPL");
	}


}

