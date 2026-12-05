<?php
ini_set('memory_limit', '-1');

$this->excel->setActiveSheetIndex(0);
//name the worksheet
$this->excel->getActiveSheet()->setTitle('DAFTAR BUKTI PENGELUARAN');
//set cell A1 content with some text
//$this->excel->getActiveSheet()->setCellValue('A1', 'This is just some text value');
$this->excel->getActiveSheet()->setCellValue('A1', 'KODE_PT');
$this->excel->getActiveSheet()->setCellValue('B1', 'STATUS TRANSAKSI');
$this->excel->getActiveSheet()->setCellValue('C1', 'NO TRANSAKSI');
$this->excel->getActiveSheet()->setCellValue('D1', 'TGL TRANSAKSI');
$this->excel->getActiveSheet()->setCellValue('E1', 'KETERANGAN');
$this->excel->getActiveSheet()->setCellValue('F1', 'KEPADA'); 
$this->excel->getActiveSheet()->setCellValue('G1', 'NO_REFERENSI');
$this->excel->getActiveSheet()->setCellValue('H1', 'TOTAL'); 
$this->excel->getActiveSheet()->setCellValue('I1', 'NP BPU'); 


$this->excel->getActiveSheet()->getStyle('A1:U1')->getFont()->setSize(13);

$this->excel->getActiveSheet()->getStyle('A1:I1')->getFont()->setBold(true);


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
foreach ($excel as $row){
    $this->excel->getActiveSheet()->setCellValue('A'.$i, $row->kode_pt);
    $this->excel->getActiveSheet()->setCellValue('B'.$i, $row->status_transaksi);
    $this->excel->getActiveSheet()->setCellValue('C'.$i, $row->no_transaksi);
    $this->excel->getActiveSheet()->setCellValue('D'.$i, $row->tgl_transaksi); 
    $this->excel->getActiveSheet()->setCellValue('E'.$i, $row->keterangan);
    $this->excel->getActiveSheet()->setCellValue('F'.$i, $row->kepada);
    $this->excel->getActiveSheet()->setCellValue('G'.$i, $row->no_referensi); 
    $this->excel->getActiveSheet()
    ->getStyle('H'.$i)
    ->getNumberFormat()
    ->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1); 
    $this->excel->getActiveSheet()->setCellValue('H'.$i, $row->total); 
    $this->excel->getActiveSheet()->setCellValue('I'.$i, $row->no_bpu); 
    $i++;
}

$date = date('m/d/Y h:i:s a', time());

$filename='exeel_penerimaan_pengeluaran'.$date.'.xls'; //save our workbook as this file name
header('Content-Type: application/vnd.ms-excel'); //mime type
header('Content-Disposition: attachment;filename="'.$filename.'"'); //tell browser what's the file name
header('Cache-Control: max-age=0'); //no cache
            
$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');  
$objWriter->save('php://output');
 
?>