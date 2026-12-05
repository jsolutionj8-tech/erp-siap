<?php
ini_set('memory_limit', '-1');

$this->excel->setActiveSheetIndex(0);
//name the worksheet
$this->excel->getActiveSheet()->setTitle('Report Daftar Upah');
//set cell A1 content with some text
//$this->excel->getActiveSheet()->setCellValue('A1', 'This is just some text value');

$this->excel->getActiveSheet()->setCellValue('A1', 'Kode Barcode');
$this->excel->getActiveSheet()->setCellValue('B1', 'kode PT');
$this->excel->getActiveSheet()->setCellValue('C1', 'Kode Jenis');
$this->excel->getActiveSheet()->setCellValue('D1', 'Nama Jenis'); 
$this->excel->getActiveSheet()->setCellValue('E1', 'Kode Barang');
$this->excel->getActiveSheet()->setCellValue('F1', 'TGL Opname'); 
$this->excel->getActiveSheet()->setCellValue('G1', 'Nama Barang'); 
$this->excel->getActiveSheet()->setCellValue('H1', 'Satuan'); 
$this->excel->getActiveSheet()->setCellValue('I1', 'Stok Akhir'); 
$this->excel->getActiveSheet()->setCellValue('J1', 'Stock Opname'); 
$this->excel->getActiveSheet()->setCellValue('K1', 'Harga Pokok'); 

$this->excel->getActiveSheet()->getStyle('A1:K1')->getFont()->setSize(13);

$this->excel->getActiveSheet()->getStyle('A1:K1')->getFont()->setBold(true);


//set width
$this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(30);
$this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(50);
$this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(30);
$this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(30);
$this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(30);
$this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(30);
$this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(30); 
$this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(30);
$this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(30); 
$this->excel->getActiveSheet()->getColumnDimension('J')->setWidth(30);
$this->excel->getActiveSheet()->getColumnDimension('K')->setWidth(30); 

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

// load data
$i=2;
foreach ($detail as $row){
  
    
    $this->excel->getActiveSheet()->setCellValue('A'.$i, $row->kode_barcode);
    $this->excel->getActiveSheet()
    ->getStyle('A'.$i)
    ->getNumberFormat()
    ->setFormatCode( PHPExcel_Style_NumberFormat::FORMAT_TEXT );
    $this->excel->getActiveSheet()->setCellValue('B'.$i, $row->kode_pt);
    $this->excel->getActiveSheet()->setCellValue('C'.$i, $row->kode_jenis);
    
    $this->excel->getActiveSheet()->setCellValue('D'.$i, $row->nama_jenis);
    $this->excel->getActiveSheet()
    ->getStyle('E'.$i)
    ->getNumberFormat()
    ->setFormatCode( PHPExcel_Style_NumberFormat::FORMAT_TEXT );
    $this->excel->getActiveSheet()->setCellValue('E'.$i, $row->kode_barang); 
    $this->excel->getActiveSheet()->setCellValue('F'.$i, $row->tgl_opname); 
    $this->excel->getActiveSheet()->setCellValue('G'.$i, $row->nama_barang); 
    $this->excel->getActiveSheet()->setCellValue('H'.$i, $row->satuan); 
     $this->excel->getActiveSheet()
    ->getStyle('I'.$i)
    ->getNumberFormat()
    ->setFormatCode( PHPExcel_Style_NumberFormat::FORMAT_NUMBER );
    $this->excel->getActiveSheet()->setCellValue('I'.$i, $row->stok_akhir); 
     $this->excel->getActiveSheet()
    ->getStyle('J'.$i)
    ->getNumberFormat()
    ->setFormatCode( PHPExcel_Style_NumberFormat::FORMAT_NUMBER );
    $this->excel->getActiveSheet()->setCellValue('J'.$i, $row->stok_opname); 
     $this->excel->getActiveSheet()
    ->getStyle('K'.$i)
    ->getNumberFormat()
    ->setFormatCode( PHPExcel_Style_NumberFormat::FORMAT_NUMBER );
    $this->excel->getActiveSheet()->setCellValue('K'.$i, $row->harga_pokok);     
    
    $i++;
}
$date = date('m/d/Y h:i:s a', time());
$filename='stock opname'.$date.'.xls'; //save our workbook as this file name
header('Content-Type: application/vnd.ms-excel'); //mime type
header('Content-Disposition: attachment;filename="'.$filename.'"'); //tell browser what's the file name
header('Cache-Control: max-age=0'); //no cache
            
$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');  
$objWriter->save('php://output');
 
?>