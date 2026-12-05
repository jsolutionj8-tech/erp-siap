<?php
ini_set('memory_limit', '-1');

$this->excel->setActiveSheetIndex(0);
//name the worksheet
$this->excel->getActiveSheet()->setTitle('Pajak Bulanan');
//set cell A1 content with some text
//$this->excel->getActiveSheet()->setCellValue('A1', 'This is just some text value');
$this->excel->getActiveSheet()->setCellValue('A1', 'Masa Pajak');
$this->excel->getActiveSheet()->setCellValue('B1', 'Tahun Pajak');
$this->excel->getActiveSheet()->setCellValue('C1', 'Pembetulan');
$this->excel->getActiveSheet()->setCellValue('D1', 'Nomor Bukti Potong');
$this->excel->getActiveSheet()->setCellValue('E1', 'Masa Perolehan Awal'); 
$this->excel->getActiveSheet()->setCellValue('F1', 'Masa perolehan Akhir');
$this->excel->getActiveSheet()->setCellValue('G1', 'NPWP'); 
$this->excel->getActiveSheet()->setCellValue('H1', 'NIK'); 
$this->excel->getActiveSheet()->setCellValue('I1', 'Nama'); 
$this->excel->getActiveSheet()->setCellValue('J1', 'Alamat'); 
$this->excel->getActiveSheet()->setCellValue('K1', 'Jenis Kelamin'); 
$this->excel->getActiveSheet()->setCellValue('L1', 'Status PTKP'); 
$this->excel->getActiveSheet()->setCellValue('M1', 'Jumlah Tanggungan'); 
$this->excel->getActiveSheet()->setCellValue('N1', 'Nama Jabatan'); 
$this->excel->getActiveSheet()->setCellValue('O1', 'WP Luar Negri'); 
$this->excel->getActiveSheet()->setCellValue('P1', 'Kode Negara'); 
$this->excel->getActiveSheet()->setCellValue('Q1', 'Kode Pajak'); 
$this->excel->getActiveSheet()->setCellValue('R1', 'Jumlah 1'); 
$this->excel->getActiveSheet()->setCellValue('S1', 'Jumlah 2'); 
$this->excel->getActiveSheet()->setCellValue('T1', 'Jumlah 3'); 
$this->excel->getActiveSheet()->setCellValue('U1', 'Jumlah 4'); 
$this->excel->getActiveSheet()->setCellValue('V1', 'Jumlah 5'); 
$this->excel->getActiveSheet()->setCellValue('W1', 'Jumlah 6'); 
$this->excel->getActiveSheet()->setCellValue('X1', 'Jumlah 7'); 
$this->excel->getActiveSheet()->setCellValue('Y1', 'Jumlah 8'); 
$this->excel->getActiveSheet()->setCellValue('Z1', 'Jumlah 9'); 
$this->excel->getActiveSheet()->setCellValue('AA1', 'Jumlah 10'); 
$this->excel->getActiveSheet()->setCellValue('AB1', 'Jumlah 11'); 
$this->excel->getActiveSheet()->setCellValue('AC1', 'Jumlah 12'); 
$this->excel->getActiveSheet()->setCellValue('AD1', 'Jumlah 13'); 
$this->excel->getActiveSheet()->setCellValue('AE1', 'Jumlah 14'); 
$this->excel->getActiveSheet()->setCellValue('AF1', 'Jumlah 15'); 
$this->excel->getActiveSheet()->setCellValue('AG1', 'Jumlah 16'); 
$this->excel->getActiveSheet()->setCellValue('AH1', 'Jumlah 17'); 
$this->excel->getActiveSheet()->setCellValue('AI1', 'Jumlah 18'); 
$this->excel->getActiveSheet()->setCellValue('AJ1', 'Jumlah 19'); 
$this->excel->getActiveSheet()->setCellValue('AK1', 'Jumlah 20'); 
$this->excel->getActiveSheet()->setCellValue('AL1', 'Status pindah'); 
$this->excel->getActiveSheet()->setCellValue('AM1', 'NPWP Pemotong'); 
$this->excel->getActiveSheet()->setCellValue('AN1', 'Nama Pemotong'); 
$this->excel->getActiveSheet()->setCellValue('AO1', 'Tanggal Bukti Potong'); 


// load data
$i=2;
foreach ($perhitungan as $row){
  $this->excel->getActiveSheet()->setCellValue('A'.$i, $row->masa_kerja);
    $this->excel->getActiveSheet()->setCellValue('B'.$i, $row->tahun);
    $this->excel->getActiveSheet()->setCellValue('C'.$i, '0');   
    $this->excel->getActiveSheet()->setCellValue('D'.$i, '0');
    $this->excel->getActiveSheet()->setCellValue('E'.$i, $row->bulan_masuk);
    $this->excel->getActiveSheet()->setCellValue('F'.$i, $row->bulan_keluar);     
    $this->excel->getActiveSheet()->setCellValue('G'.$i, $row->no_npwp);   
    $this->excel->getActiveSheet()
    ->getStyle('G'.$i)
    ->getNumberFormat()
    ->setFormatCode( PHPExcel_Style_NumberFormat::FORMAT_NUMBER );
    
    $this->excel->getActiveSheet()->setCellValue('H'.$i, $row->no_npk); 
    $this->excel->getActiveSheet()
    ->getStyle('H'.$i)
    ->getNumberFormat()
    ->setFormatCode( PHPExcel_Style_NumberFormat::FORMAT_NUMBER );
    
    $this->excel->getActiveSheet()->setCellValue('I'.$i, $row->nama); 
    $this->excel->getActiveSheet()->setCellValue('J'.$i, $row->alamat_1);
    if($row->jenis_kelamin == '1'){
        $jk = 'M';
    }else{
        $jk = 'F';
    } 
    $this->excel->getActiveSheet()->setCellValue('K'.$i, $jk);
    if($row->sts_kawin == 'TK'){
        $sts_ptkp = $row->sts_kawin;
    }else{
        $sts_ptkp = 'K';
    } 
    $this->excel->getActiveSheet()->setCellValue('L'.$i, $sts_ptkp); 
    if(($row->sts_kawin == 'KW0')||($row->sts_kawin == 'KW1')||($row->sts_kawin == 'KW2')||($row->sts_kawin == 'KW3')){
        $jt = substr($row->sts_kawin, 2,1) ;
    }else{
        $jt= 0;
    }
    $this->excel->getActiveSheet()->setCellValue('M'.$i, $jt);
    $this->excel->getActiveSheet()->setCellValue('N'.$i, $row->bagian); 
    $this->excel->getActiveSheet()->setCellValue('O'.$i, 'N'); 
    $this->excel->getActiveSheet()->setCellValue('P'.$i, ''); 
    $this->excel->getActiveSheet()->setCellValue('Q'.$i, '21-100-01'); 
    $this->excel->getActiveSheet()->setCellValue('R'.$i, $row->gaji_pokok); 
    $this->excel->getActiveSheet()
    ->getStyle('R'.$i)
    ->getNumberFormat()
    ->setFormatCode( PHPExcel_Style_NumberFormat::FORMAT_NUMBER );
    
    $this->excel->getActiveSheet()->setCellValue('S'.$i, $row->tunj_pph);
    $this->excel->getActiveSheet()
    ->getStyle('S'.$i)
    ->getNumberFormat()
    ->setFormatCode( PHPExcel_Style_NumberFormat::FORMAT_NUMBER );
    
    $this->excel->getActiveSheet()->setCellValue('T'.$i, $row->tunjangan); 
    $this->excel->getActiveSheet()
    ->getStyle('T'.$i)
    ->getNumberFormat()
    ->setFormatCode( PHPExcel_Style_NumberFormat::FORMAT_NUMBER );
    
    $this->excel->getActiveSheet()->setCellValue('U'.$i, '0'); 
    $this->excel->getActiveSheet()->setCellValue('V'.$i, '0');
    $this->excel->getActiveSheet()->setCellValue('W'.$i, '0'); 
    $this->excel->getActiveSheet()->setCellValue('X'.$i, $row->bonus_akhir); 
    $this->excel->getActiveSheet()
    ->getStyle('X'.$i)
    ->getNumberFormat()
    ->setFormatCode( PHPExcel_Style_NumberFormat::FORMAT_NUMBER );
    
    $this->excel->getActiveSheet()->setCellValue('Y'.$i, $row->brutto);
    $this->excel->getActiveSheet()
    ->getStyle('Y'.$i)
    ->getNumberFormat()
    ->setFormatCode( PHPExcel_Style_NumberFormat::FORMAT_NUMBER );
    
    $this->excel->getActiveSheet()->setCellValue('Z'.$i, $row->b_jabatan); 
    $this->excel->getActiveSheet()
    ->getStyle('Z'.$i)
    ->getNumberFormat()
    ->setFormatCode( PHPExcel_Style_NumberFormat::FORMAT_NUMBER );
    
    $this->excel->getActiveSheet()->setCellValue('AA'.$i, $row->potongan); 
    $this->excel->getActiveSheet()
    ->getStyle('AA'.$i)
    ->getNumberFormat()
    ->setFormatCode( PHPExcel_Style_NumberFormat::FORMAT_NUMBER );
    
    $this->excel->getActiveSheet()->setCellValue('AB'.$i, floatval($row->b_jabatan) + floatval($row->potongan));
    $this->excel->getActiveSheet()
    ->getStyle('AB'.$i)
    ->getNumberFormat()
    ->setFormatCode( PHPExcel_Style_NumberFormat::FORMAT_NUMBER );
    
    $this->excel->getActiveSheet()->setCellValue('AC'.$i, $row->netto); 
    $this->excel->getActiveSheet()
    ->getStyle('AC'.$i)
    ->getNumberFormat()
    ->setFormatCode( PHPExcel_Style_NumberFormat::FORMAT_NUMBER );
    
    $this->excel->getActiveSheet()->setCellValue('AD'.$i, $row->netto_mutasi);
    $this->excel->getActiveSheet()->setCellValue('AE'.$i, floatval($row->netto) + floatval($row->netto_mutasi)); 
    $this->excel->getActiveSheet()
    ->getStyle('AE'.$i)
    ->getNumberFormat()
    ->setFormatCode( PHPExcel_Style_NumberFormat::FORMAT_NUMBER );
    
    $this->excel->getActiveSheet()->setCellValue('AF'.$i, $row->ptkp); 
    $this->excel->getActiveSheet()
    ->getStyle('AF'.$i)
    ->getNumberFormat()
    ->setFormatCode( PHPExcel_Style_NumberFormat::FORMAT_NUMBER );
    
    $this->excel->getActiveSheet()->setCellValue('AG'.$i, $row->pkp);
    $this->excel->getActiveSheet()
    ->getStyle('AG'.$i)
    ->getNumberFormat()
    ->setFormatCode( PHPExcel_Style_NumberFormat::FORMAT_NUMBER );
    
    $this->excel->getActiveSheet()->setCellValue('AH'.$i, $row->pph21);
    $this->excel->getActiveSheet()
    ->getStyle('AH'.$i)
    ->getNumberFormat()
    ->setFormatCode( PHPExcel_Style_NumberFormat::FORMAT_NUMBER );
    

    $this->excel->getActiveSheet()->setCellValue('AI'.$i, $row->pph_mutasi);
    $this->excel->getActiveSheet()
    ->getStyle('AI'.$i)
    ->getNumberFormat()
    ->setFormatCode( PHPExcel_Style_NumberFormat::FORMAT_NUMBER );
    
    $this->excel->getActiveSheet()->setCellValue('AJ'.$i, floatval($row->pph21) + floatval($row->pph_mutasi) );
    $this->excel->getActiveSheet()
    ->getStyle('AJ'.$i)
    ->getNumberFormat()
    ->setFormatCode( PHPExcel_Style_NumberFormat::FORMAT_NUMBER );
    
    $this->excel->getActiveSheet()->setCellValue('AK'.$i, floatval($row->pph21)+floatval($row->pph_mutasi));
    $this->excel->getActiveSheet()
    ->getStyle('AK'.$i)
    ->getNumberFormat()
    ->setFormatCode( PHPExcel_Style_NumberFormat::FORMAT_NUMBER );
    
    $this->excel->getActiveSheet()->setCellValue('AL'.$i, '0');
    $this->excel->getActiveSheet()->setCellValue('AM'.$i, '0');
    $this->excel->getActiveSheet()->setCellValue('AN'.$i, '0');
    $now = date('d/m/Y'); 
    $this->excel->getActiveSheet()->setCellValue('AO'.$i, $now);

    $i++;
}
$date = date('m/d/Y h:i:s a', time());
$filename='pajak_tahunan_'.$date.'.xls'; //save our workbook as this file name
header('Content-Type: application/vnd.ms-excel'); //mime type
header('Content-Disposition: attachment;filename="'.$filename.'"'); //tell browser what's the file name
header('Cache-Control: max-age=0'); //no cache
            
$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');  
$objWriter->save('php://output');
 
?>