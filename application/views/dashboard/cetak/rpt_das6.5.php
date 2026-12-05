<?php
ini_set('memory_limit', '-1');
ini_set('max_execution_time', 0);
$this->excel->setActiveSheetIndex(0);
//name the worksheet
$this->excel->getActiveSheet()->setTitle('MUTASI GUDANG');
//set cell A1 content with some text
$this->excel->getActiveSheet()->setCellValue('A1', 'NO TRANSAKSI');
$this->excel->getActiveSheet()->setCellValue('B1', 'KODE BARANG');
$this->excel->getActiveSheet()->setCellValue('C1', 'NAMA BARANG');
$this->excel->getActiveSheet()->setCellValue('D1', 'TANGGAL');
$this->excel->getActiveSheet()->setCellValue('E1', 'SATUAN'); 
$this->excel->getActiveSheet()->setCellValue('F1', 'JML MASUK');
$this->excel->getActiveSheet()->setCellValue('G1', 'JML KELUAR');
$this->excel->getActiveSheet()->setCellValue('H1', 'NO. KENDARAAN / ALAT BERAT');
$this->excel->getActiveSheet()->setCellValue('I1', 'KETERANGAN');
// load data

$this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(50);
$this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
$this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(50);
$this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
$this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
$this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
$this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(20); 
$this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(20); 
$this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(70); 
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
$this->excel->getActiveSheet()->getStyle('I1')->applyFromArray($styleArray); 

$i=2;
foreach ($result as $row){
    
    $this->excel->getActiveSheet()->setCellValue('A'.$i, $row->no_transaksi);
    $this->excel->getActiveSheet()->setCellValueExplicit('B'.$i, $row->kode_barcode, PHPExcel_Cell_DataType::TYPE_STRING); 
    $this->excel->getActiveSheet()->setCellValue('C'.$i, $row->nama_barang);   
    $this->excel->getActiveSheet()->setCellValue('D'.$i, $row->tanggal); 
    $this->excel->getActiveSheet()->setCellValue('E'.$i, $row->satuan); 
    $this->excel->getActiveSheet()
    ->getStyle('F'.$i)
    ->getNumberFormat()
    ->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
    $this->excel->getActiveSheet()->setCellValue('F'.$i, $row->jumlah_ttg);
    $this->excel->getActiveSheet()
    ->getStyle('G'.$i)
    ->getNumberFormat()
    ->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
    $this->excel->getActiveSheet()->setCellValue('G'.$i, $row->jumlah_skb);
    $this->excel->getActiveSheet()
    ->getStyle('H'.$i)
    ->getNumberFormat()
    ->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
    $this->excel->getActiveSheet()->setCellValue('H'.$i, $row->nama_asset);
    $this->excel->getActiveSheet()->setCellValue('I'.$i, $row->keterangan);
   
    $i++;
}
$date = date('m/d/Y h:i:s a', time());

$filename='mutasi_gudang.xls'; //save our workbook as this file name
header('Content-Type: application/vnd.ms-excel'); //mime type
header('Content-Disposition: attachment;filename="'.$filename.'"'); //tell browser what's the file name
header('Cache-Control: max-age=0'); //no cache
            
$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel2007');  
$objWriter->save('php://output');
 exit();
?>