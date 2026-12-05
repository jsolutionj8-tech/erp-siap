<?php
ini_set('memory_limit', '-1');
ini_set('max_execution_time', 0);
$this->excel->setActiveSheetIndex(0);
//name the worksheet
$this->excel->getActiveSheet()->setTitle('DAFTAR BUKTI PENGELUARAN');
//set cell A1 content with some text
$this->excel->getActiveSheet()->setCellValue('A1', 'KODE PT');
$this->excel->getActiveSheet()->setCellValue('B1', 'TGL REGISTER');
$this->excel->getActiveSheet()->setCellValue('C1', 'NPK MANDOR TRANSAKSI');
$this->excel->getActiveSheet()->setCellValue('D1', 'STATUS GAJI');
$this->excel->getActiveSheet()->setCellValue('E1', 'NAMA MANDOR TRANSAKSI'); 
$this->excel->getActiveSheet()->setCellValue('F1', 'JABATAN MANDOR TRANSAKSI'); 
$this->excel->getActiveSheet()->setCellValue('G1', 'NPK MANDOR ASAL'); 
$this->excel->getActiveSheet()->setCellValue('H1', 'NAMA MANDOR ASAL'); 
$this->excel->getActiveSheet()->setCellValue('I1', 'JABATAN MANDOR ASAL'); 
$this->excel->getActiveSheet()->setCellValue('J1', 'NO NPK');
$this->excel->getActiveSheet()->setCellValue('K1', 'NAMA ANGGOTA');
$this->excel->getActiveSheet()->setCellValue('L1', 'JABATAN ANGGOTA');
$this->excel->getActiveSheet()->setCellValue('M1', 'STS KARYAWAN');   
$this->excel->getActiveSheet()->setCellValue('N1', 'KODE BLOK'); 
$this->excel->getActiveSheet()->setCellValue('O1', 'JENIS'); 
$this->excel->getActiveSheet()->setCellValue('P1', 'KODE ACTIVITY'); 
$this->excel->getActiveSheet()->setCellValue('Q1', 'NAMA PEKERJAAN'); 
$this->excel->getActiveSheet()->setCellValue('R1', 'HK'); 
$this->excel->getActiveSheet()->setCellValue('S1', 'GAJI POKOK'); 
$this->excel->getActiveSheet()->setCellValue('T1', 'NILAI HK'); 
$this->excel->getActiveSheet()->setCellValue('U1', 'GAJI'); 
$this->excel->getActiveSheet()->setCellValue('V1', 'FISIK HASIL'); 
$this->excel->getActiveSheet()->setCellValue('W1', 'SATUAN');
$this->excel->getActiveSheet()->setCellValue('X1', 'PREMI');
$this->excel->getActiveSheet()->setCellValue('Y1', 'T JABATAN');
$this->excel->getActiveSheet()->setCellValue('Z1', 'T MAKAN');
$this->excel->getActiveSheet()->setCellValue('AA1', 'PUDING');
$this->excel->getActiveSheet()->setCellValue('AB1', 'LEMBUR');
$this->excel->getActiveSheet()->setCellValue('AC1', 'PINALTI');
$this->excel->getActiveSheet()->setCellValue('AD1', 'NO FKB'); 
$this->excel->getActiveSheet()->setCellValue('AE1', 'KODE BARCODE'); 
$this->excel->getActiveSheet()->setCellValue('AF1', 'JENIS BARANG'); 
$this->excel->getActiveSheet()->setCellValue('AG1', 'NAMA BARANG'); 
$this->excel->getActiveSheet()->setCellValue('AH1', 'SATUAN');
$this->excel->getActiveSheet()->setCellValue('AI1', 'FISIK BARANG'); 
$this->excel->getActiveSheet()->setCellValue('AJ1', 'FLAG'); 
$this->excel->getActiveSheet()->setCellValue('AK1', 'TOTAL'); 

// load data
$i=2;
foreach ($excel as $row){
    if($row->status_karyawan == '1'){
        $sts_karyawan = "KONTRAK";
    }else if ($row->status_karyawan == '2'){
        $sts_karyawan = "TETAP";
    }else if ($row->status_karyawan == '3'){
        $sts_karyawan  = "KHT";
    }else if ($row->status_karyawan == '4'){
        $sts_karyawan = "KHL";
    }else if ($row->status_karyawan == '5'){
        $sts_karyawan = "Acting";
    }
    $bpjs_kry = floatval($row->p_jks_kry)+floatval($row->p_jht_kry);
    // $jumlah = floatval($row->nilai_hk)+floatval($row->premi)+floatval($row->t_jabatan)+floatval($row->puding)+floatval($row->t_makan)+floatval($row->lembur)+floatval($row->t_transport)-floatval($row->pinalti) - floatval($bpjs_kry);
    $jumlah = floatval($row->nilai_hk)+floatval($row->premi)+floatval($row->t_jabatan)+floatval($row->puding)+floatval($row->t_makan)+floatval($row->lembur)+floatval($row->t_transport)-floatval($row->pinalti);
    
    $this->excel->getActiveSheet()->setCellValue('A'.$i, $row->kode_pt);
    $this->excel->getActiveSheet()->setCellValue('B'.$i, $row->tgl_register);
    $this->excel->getActiveSheet()->setCellValue('C'.$i, $row->npk_mandor);   
    $this->excel->getActiveSheet()->setCellValue('D'.$i, 'HARIAN'); 
    $this->excel->getActiveSheet()->setCellValue('E'.$i, $row->nama_mandor);
    $this->excel->getActiveSheet()->setCellValue('F'.$i, $row->jabatan_mandor_trans);
    $this->excel->getActiveSheet()->setCellValue('G'.$i, $row->mandor_asal);
    $this->excel->getActiveSheet()->setCellValue('H'.$i, $row->nama_mandor_asal);
    $this->excel->getActiveSheet()->setCellValue('I'.$i, $row->jabatan_mandor_asal);
    $this->excel->getActiveSheet()->setCellValue('J'.$i, $row->no_npk); 
    $this->excel->getActiveSheet()->setCellValue('K'.$i, $row->nama_anggota); 
    $this->excel->getActiveSheet()->setCellValue('L'.$i, $row->jabatan_anggota);
    $this->excel->getActiveSheet()->setCellValue('M'.$i, $sts_karyawan);
    $this->excel->getActiveSheet()->setCellValue('N'.$i, $row->kode_blok); 
    $this->excel->getActiveSheet()->setCellValue('O'.$i, $row->jenis_pekerjaan); 
    $this->excel->getActiveSheet()->setCellValue('P'.$i, $row->kode_activity); 
    $this->excel->getActiveSheet()->setCellValue('Q'.$i, $row->nama_pekerjaan); 
    $this->excel->getActiveSheet()
    ->getStyle('R'.$i)
    ->getNumberFormat()
    ->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
    $this->excel->getActiveSheet()->setCellValue('R'.$i, $row->hk); 
    $this->excel->getActiveSheet()
    ->getStyle('S'.$i)
    ->getNumberFormat()
    ->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
    $this->excel->getActiveSheet()->setCellValue('S'.$i, $row->gaji_pokok); 
    $this->excel->getActiveSheet()
    ->getStyle('T'.$i)
    ->getNumberFormat()
    ->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
    $this->excel->getActiveSheet()->setCellValue('T'.$i, $row->nilai_hk); 
    $this->excel->getActiveSheet()
    ->getStyle('U'.$i)
    ->getNumberFormat()
    ->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
    $this->excel->getActiveSheet()->setCellValue('U'.$i, $row->gaji); 
    $this->excel->getActiveSheet()
    ->getStyle('V'.$i)
    ->getNumberFormat()
    ->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
    $this->excel->getActiveSheet()->setCellValue('V'.$i, $row->fisik_hasil); 

    $this->excel->getActiveSheet()->setCellValue('W'.$i, $row->satuan); 
    $this->excel->getActiveSheet()
    ->getStyle('X'.$i)
    ->getNumberFormat()
    ->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
    $this->excel->getActiveSheet()->setCellValue('X'.$i, $row->premi); 
    $this->excel->getActiveSheet()
    ->getStyle('Y'.$i)
    ->getNumberFormat()
    ->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
    $this->excel->getActiveSheet()->setCellValue('Y'.$i, $row->t_jabatan); 
    $this->excel->getActiveSheet()
    ->getStyle('Z'.$i)
    ->getNumberFormat()
    ->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
    $this->excel->getActiveSheet()->setCellValue('Z'.$i, $row->t_makan); 
    $this->excel->getActiveSheet()
    ->getStyle('AA'.$i)
    ->getNumberFormat()
    ->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
    $this->excel->getActiveSheet()->setCellValue('AA'.$i, $row->puding); 
    $this->excel->getActiveSheet()
    ->getStyle('AB'.$i)
    ->getNumberFormat()
    ->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
    $this->excel->getActiveSheet()->setCellValue('AB'.$i, $row->lembur); 
    $this->excel->getActiveSheet()
    ->getStyle('AC'.$i)
    ->getNumberFormat()
    ->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
    $this->excel->getActiveSheet()->setCellValue('AC'.$i, $row->pinalti); 
    $this->excel->getActiveSheet()->setCellValue('AD'.$i, $row->no_fkb); 
    $this->excel->getActiveSheet()->setCellValue('AE'.$i, $row->kode_barcode); 
    $this->excel->getActiveSheet()->setCellValue('AF'.$i, $row->nama_jenis); 
    $this->excel->getActiveSheet()->setCellValue('AG'.$i, $row->nama_barang); 
    $this->excel->getActiveSheet()->setCellValue('AH'.$i, $row->satuan); 
    $this->excel->getActiveSheet()
    ->getStyle('AI'.$i)
    ->getNumberFormat()
    ->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
    $this->excel->getActiveSheet()->setCellValue('AI'.$i, $row->fisik_barang); 
    $this->excel->getActiveSheet()->setCellValue('AJ'.$i, $row->flag);
    $this->excel->getActiveSheet()
    ->getStyle('AK'.$i)
    ->getNumberFormat()
    ->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1); 
    $this->excel->getActiveSheet()->setCellValue('AK'.$i, $jumlah); 


   
    $i++;
}
$date = date('m/d/Y h:i:s a', time());

$filename='daftar_upah'.$date.'.xls'; //save our workbook as this file name
header('Content-Type: application/vnd.ms-excel'); //mime type
header('Content-Disposition: attachment;filename="'.$filename.'"'); //tell browser what's the file name
header('Cache-Control: max-age=0'); //no cache
            
$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel2007');  
$objWriter->save('php://output');
 exit();
?>