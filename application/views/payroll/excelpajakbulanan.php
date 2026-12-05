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
$this->excel->getActiveSheet()->setCellValue('D1', 'NPWP');
$this->excel->getActiveSheet()->setCellValue('E1', 'Nama'); 
$this->excel->getActiveSheet()->setCellValue('F1', 'Kode Pajak');
$this->excel->getActiveSheet()->setCellValue('G1', 'Jumlah Brutto'); 
$this->excel->getActiveSheet()->setCellValue('H1', 'Jumlah PPH'); 
$this->excel->getActiveSheet()->setCellValue('I1', 'Kode Negara'); 

//set width
$this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(5);
$this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(10);
$this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(5);
$this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(30);
$this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(30);
$this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(10);
$this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(20); 
$this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(20);
$this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(10); 

// load data
$i=2;
foreach ($perhitungan as $row){
    $this->excel->getActiveSheet()->setCellValue('A'.$i, $row->masa_kerja);
    $this->excel->getActiveSheet()->setCellValue('B'.$i, $row->tahun);
    $this->excel->getActiveSheet()->setCellValue('C'.$i, '0');   
    $this->excel->getActiveSheet()->setCellValue('D'.$i, $row->no_npwp); 
    $this->excel->getActiveSheet()->setCellValue('E'.$i, $row->nama);
    $this->excel->getActiveSheet()->setCellValue('F'.$i, '21-100-01'); 
    $this->excel->getActiveSheet()->setCellValue('G'.$i, $row->brutto); 
    $this->excel->getActiveSheet()
    ->getStyle('G'.$i)
    ->getNumberFormat()
    ->setFormatCode( PHPExcel_Style_NumberFormat::FORMAT_NUMBER );
    $this->excel->getActiveSheet()->setCellValue('H'.$i, $row->pphbulan); 
    $this->excel->getActiveSheet()
    ->getStyle('H'.$i)
    ->getNumberFormat()
    ->setFormatCode( PHPExcel_Style_NumberFormat::FORMAT_NUMBER );
    $this->excel->getActiveSheet()->setCellValue('I'.$i, '-');     
    $i++;
}
$date = date('m/d/Y h:i:s a', time());
$filename='pajak_bulanan_'.$date.'.xls'; //save our workbook as this file name
header('Content-Type: application/vnd.ms-excel'); //mime type
header('Content-Disposition: attachment;filename="'.$filename.'"'); //tell browser what's the file name
header('Cache-Control: max-age=0'); //no cache
            
$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');  
$objWriter->save('php://output');
 
?>