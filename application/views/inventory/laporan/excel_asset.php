<?php
ini_set('memory_limit', '-1');

$this->excel->setActiveSheetIndex(0);
//name the worksheet
$this->excel->getActiveSheet()->setTitle('Report Daftar Upah');
//set cell A1 content with some text
//$this->excel->getActiveSheet()->setCellValue('A1', 'This is just some text value');
$this->excel->getActiveSheet()->setCellValue('A1', 'No Referensi');
$this->excel->getActiveSheet()->setCellValue('B1', 'Kode PT');
$this->excel->getActiveSheet()->setCellValue('C1', 'Dept');
$this->excel->getActiveSheet()->setCellValue('D1', 'Nama PT');
$this->excel->getActiveSheet()->setCellValue('E1', 'Kode Jenis'); 
$this->excel->getActiveSheet()->setCellValue('F1', 'Nama Jenis');
$this->excel->getActiveSheet()->setCellValue('G1', 'Kode Barcode'); 
$this->excel->getActiveSheet()->setCellValue('H1', 'Kode Barang'); 
$this->excel->getActiveSheet()->setCellValue('I1', 'Nama Barang'); 
$this->excel->getActiveSheet()->setCellValue('J1', 'Satuan'); 
$this->excel->getActiveSheet()->setCellValue('K1', 'Harga Asset'); 
$this->excel->getActiveSheet()->setCellValue('L1', 'Tgl Pembelian'); 
$this->excel->getActiveSheet()->setCellValue('M1', 'Kode Suplier'); 
$this->excel->getActiveSheet()->setCellValue('N1', 'Nama Suplier'); 
$this->excel->getActiveSheet()->setCellValue('O1', 'Nilai'); 
$this->excel->getActiveSheet()->setCellValue('P1', 'NPK Pic'); 
$this->excel->getActiveSheet()->setCellValue('Q1', 'Status Asset'); 
$this->excel->getActiveSheet()->getStyle('A1:Q1')->getFont()->setSize(13);

$this->excel->getActiveSheet()->getStyle('A1:Q1')->getFont()->setBold(true);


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
$this->excel->getActiveSheet()->getColumnDimension('L')->setWidth(30);
$this->excel->getActiveSheet()->getColumnDimension('M')->setWidth(30);
$this->excel->getActiveSheet()->getColumnDimension('N')->setWidth(30);
$this->excel->getActiveSheet()->getColumnDimension('O')->setWidth(30);
$this->excel->getActiveSheet()->getColumnDimension('P')->setWidth(30);
$this->excel->getActiveSheet()->getColumnDimension('Q')->setWidth(30);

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
$this->excel->getActiveSheet()->getStyle('O1')->applyFromArray($styleArray);
$this->excel->getActiveSheet()->getStyle('P1')->applyFromArray($styleArray);
$this->excel->getActiveSheet()->getStyle('Q1')->applyFromArray($styleArray);

// load data
$i=2;
foreach ($detail as $row){
  
    
    $this->excel->getActiveSheet()->setCellValue('A'.$i, $row->no_referensi);
    $this->excel->getActiveSheet()->setCellValue('B'.$i, $row->kode_pt);
    $this->excel->getActiveSheet()->setCellValue('C'.$i, $row->dept);
    
    $this->excel->getActiveSheet()->setCellValue('D'.$i, $row->nama_pt);
    $this->excel->getActiveSheet()->setCellValue('E'.$i, $row->kode_jenis); 
    $this->excel->getActiveSheet()->setCellValue('F'.$i, $row->nama_jenis); 
    $this->excel->getActiveSheet()->setCellValue('G'.$i, $row->kode_barcode); 
    $this->excel->getActiveSheet()->setCellValue('H'.$i, $row->kode_barang); 
    $this->excel->getActiveSheet()->setCellValue('I'.$i, $row->nama_barang); 
    $this->excel->getActiveSheet()->setCellValue('J'.$i, $row->satuan); 
     $this->excel->getActiveSheet()
    ->getStyle('K'.$i)
    ->getNumberFormat()
    ->setFormatCode( PHPExcel_Style_NumberFormat::FORMAT_NUMBER );
    $this->excel->getActiveSheet()->setCellValue('L'.$i, $row->harga_asset);     
    $this->excel->getActiveSheet()->setCellValue('L'.$i, $row->tgl_beli); 
    $this->excel->getActiveSheet()->setCellValue('M'.$i, $row->kode_suplier); 
    $this->excel->getActiveSheet()->setCellValue('N'.$i, $row->nama_suplier); 
     $this->excel->getActiveSheet()
    ->getStyle('O'.$i)
    ->getNumberFormat()
    ->setFormatCode( PHPExcel_Style_NumberFormat::FORMAT_NUMBER );
    $this->excel->getActiveSheet()->setCellValue('O'.$i, $row->nilai_buku);  

    $this->excel->getActiveSheet()->setCellValue('P'.$i, $row->npk_pic); 
    $this->excel->getActiveSheet()->setCellValue('Q'.$i, $row->status_asset); 
    
    $i++;
}
$date = date('m/d/Y h:i:s a', time());
$filename='master_asset_'.$date.'.xls'; //save our workbook as this file name
header('Content-Type: application/vnd.ms-excel'); //mime type
header('Content-Disposition: attachment;filename="'.$filename.'"'); //tell browser what's the file name
header('Cache-Control: max-age=0'); //no cache
            
$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');  
$objWriter->save('php://output');
 
?>