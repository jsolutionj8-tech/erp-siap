<?php
ini_set('memory_limit', '-1');

$this->excel->setActiveSheetIndex(0);
//name the worksheet
$this->excel->getActiveSheet()->setTitle('DAFTAR BUKTI PENGELUARAN');
//set cell A1 content with some text
//$this->excel->getActiveSheet()->setCellValue('A1', 'This is just some text value');
$this->excel->getActiveSheet()->setCellValue('A1', 'KODE_PT');
$this->excel->getActiveSheet()->setCellValue('B1', 'NO_SKB');
$this->excel->getActiveSheet()->setCellValue('C1', 'KODE_BARCODE');
$this->excel->getActiveSheet()->setCellValue('D1', 'LOKASI');
$this->excel->getActiveSheet()->setCellValue('E1', 'KODE_JENIS');
$this->excel->getActiveSheet()->setCellValue('F1', 'KODE_BARANG'); 
$this->excel->getActiveSheet()->setCellValue('G1', 'NAMA_BARANG');
$this->excel->getActiveSheet()->setCellValue('H1', 'SATUAN'); 
$this->excel->getActiveSheet()->setCellValue('I1', 'JUMLAH'); 
$this->excel->getActiveSheet()->setCellValue('J1', 'HARGA_SATUAN'); 
$this->excel->getActiveSheet()->setCellValue('K1', 'TOTAL_HARGA'); 
$this->excel->getActiveSheet()->setCellValue('L1', 'KETERANGAN'); 
$this->excel->getActiveSheet()->setCellValue('M1', 'PENERIMA'); 
$this->excel->getActiveSheet()->setCellValue('N1', 'TGL SKB'); 


$this->excel->getActiveSheet()->getStyle('A1:N1')->getFont()->setSize(13);

$this->excel->getActiveSheet()->getStyle('A1:N1')->getFont()->setBold(true);


//set width
$this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
$this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(5);
$this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(30);
$this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(5);
$this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(30);
$this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
$this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(15); 
$this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(6);
$this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(30); 
$this->excel->getActiveSheet()->getColumnDimension('J')->setWidth(15);
$this->excel->getActiveSheet()->getColumnDimension('K')->setWidth(30); 
$this->excel->getActiveSheet()->getColumnDimension('L')->setWidth(30);
$this->excel->getActiveSheet()->getColumnDimension('M')->setWidth(30);
$this->excel->getActiveSheet()->getColumnDimension('N')->setWidth(30);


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
$this->excel->getActiveSheet()->getStyle('J1')->applyFromArray($styleArray);
$this->excel->getActiveSheet()->getStyle('K1')->applyFromArray($styleArray); 
$this->excel->getActiveSheet()->getStyle('L1')->applyFromArray($styleArray);
$this->excel->getActiveSheet()->getStyle('M1')->applyFromArray($styleArray);
$this->excel->getActiveSheet()->getStyle('N1')->applyFromArray($styleArray);

// load data
$i=2;
foreach ($firstlevel as $row){
    $this->excel->getActiveSheet()->setCellValue('A'.$i, $row->kode_pt);
    $this->excel->getActiveSheet()->setCellValue('B'.$i, $row->no_fkb);
    $this->excel->getActiveSheet()->setCellValueExplicit('C'.$i, $row->kode_barcode,PHPExcel_Cell_DataType::TYPE_STRING);
    $this->excel->getActiveSheet()->setCellValue('D'.$i, $row->lokasi); 
    $this->excel->getActiveSheet()->setCellValue('E'.$i, $row->kode_jenis);
    $this->excel->getActiveSheet()->setCellValueExplicit('F'.$i, $row->kode_barang,PHPExcel_Cell_DataType::TYPE_STRING);
    $this->excel->getActiveSheet()->setCellValue('G'.$i, $row->nama_barang);  
    $this->excel->getActiveSheet()->setCellValue('H'.$i, $row->satuan); 
      $this->excel->getActiveSheet()
    ->getStyle('I'.$i)
    ->getNumberFormat()
    ->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
    $this->excel->getActiveSheet()->setCellValue('I'.$i, $row->jumlah); 
          $this->excel->getActiveSheet()
    ->getStyle('J'.$i)
    ->getNumberFormat()
    ->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
    $this->excel->getActiveSheet()->setCellValue('J'.$i, $row->harga_satuan); 
          $this->excel->getActiveSheet()
    ->getStyle('K'.$i)
    ->getNumberFormat()
    ->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
    $this->excel->getActiveSheet()->setCellValue('K'.$i, $row->total_harga); 
  

    $this->excel->getActiveSheet()->setCellValue('L'.$i, $row->keterangan_heading) ;
    $this->excel->getActiveSheet()->setCellValue('M'.$i, $row->nama_penerima) ;
    $this->excel->getActiveSheet()->setCellValue('N'.$i, $row->tgl_fkb) ;
    
    $i++;
}

$date = date('m/d/Y h:i:s a', time());

$filename='SKB.xls'; //save our workbook as this file name
header('Content-Type: application/vnd.ms-excel'); //mime type
header('Content-Disposition: attachment;filename="'.$filename.'"'); //tell browser what's the file name
header('Cache-Control: max-age=0'); //no cache
            
$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');  
$objWriter->save('php://output');
 
?>