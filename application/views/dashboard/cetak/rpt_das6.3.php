<?php
ini_set('memory_limit', '-1');
ini_set('max_execution_time', 0);
$this->excel->setActiveSheetIndex(0);
//name the worksheet
$this->excel->getActiveSheet()->setTitle('REKAP PANEN');
//set cell A1 content with some text
$this->excel->getActiveSheet()->setCellValue('A1', 'NO TAHK');
$this->excel->getActiveSheet()->setCellValue('B1', 'JENIS (PANEN/KUTIP)');
$this->excel->getActiveSheet()->setCellValue('C1', 'TANGGAL');
$this->excel->getActiveSheet()->setCellValue('D1', 'BLOK');
$this->excel->getActiveSheet()->setCellValue('E1', 'NAMA MANDOR'); 
$this->excel->getActiveSheet()->setCellValue('F1', 'NAMA ANGGOTA');
$this->excel->getActiveSheet()->setCellValue('G1', 'HASIL');
$this->excel->getActiveSheet()->setCellValue('H1', 'SATUAN');
// load data

$this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(50);
$this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(50);
$this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
$this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
$this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
$this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
$this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(20); 
$this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(20); 

$styleArray = array(
       'borders' => array(
             'outline' => array(
                    'style' => PHPExcel_Style_Border::BORDER_THIN,
                    'color' => array('argb' => '00000000'),
             ),
       ),
       'fill'  => array(
            'type'  => PHPExcel_Style_Fill::FILL_SOLID,
            'color' => array('argb' =>'CCCCCCCC')
        ),
);

$this->excel->getActiveSheet()->getStyle('A1')->applyFromArray($styleArray);
$this->excel->getActiveSheet()->getStyle('B1')->applyFromArray($styleArray);
$this->excel->getActiveSheet()->getStyle('C1')->applyFromArray($styleArray);
$this->excel->getActiveSheet()->getStyle('D1')->applyFromArray($styleArray);
$this->excel->getActiveSheet()->getStyle('E1')->applyFromArray($styleArray);
$this->excel->getActiveSheet()->getStyle('F1')->applyFromArray($styleArray);
$this->excel->getActiveSheet()->getStyle('G1')->applyFromArray($styleArray); 
$this->excel->getActiveSheet()->getStyle('H1')->applyFromArray($styleArray); 


$i=2;
foreach ($result as $row){

    $this->excel->getActiveSheet()->setCellValue('A'.$i, $row->no_transaksi);
    if($row->kode_activity =='301012601'){
        $tipe= 'PANEN';
    }else{
        $tipe = "KUTIP";
    }
    $this->excel->getActiveSheet()->setCellValue('B'.$i, $tipe);
    $this->excel->getActiveSheet()->setCellValue('C'.$i, $row->tanggal);   
    $this->excel->getActiveSheet()->setCellValue('D'.$i, $row->kode_blok); 
    $this->excel->getActiveSheet()->setCellValue('E'.$i, $row->nama_mandor);

    $this->excel->getActiveSheet()->setCellValue('F'.$i, $row->nama_anggota);
    $this->excel->getActiveSheet()
    ->getStyle('G'.$i)
    ->getNumberFormat()
    ->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
    $this->excel->getActiveSheet()->setCellValue('G'.$i, $row->fisik_hasil);
    $this->excel->getActiveSheet()->setCellValue('H'.$i, $row->satuan);
   
    $i++;
}


$date = date('m/d/Y h:i:s a', time());

$filename='rekap_panen_dan_kutip.xls'; //save our workbook as this file name
header('Content-Type: application/vnd.ms-excel'); //mime type
header('Content-Disposition: attachment;filename="'.$filename.'"'); //tell browser what's the file name
header('Cache-Control: max-age=0'); //no cache
            
$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel2007');  
$objWriter->save('php://output');
 exit();
?>