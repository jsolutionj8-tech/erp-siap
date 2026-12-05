<?php
ini_set('memory_limit', '-1');

$this->excel->setActiveSheetIndex(0);
//name the worksheet
$this->excel->getActiveSheet()->setTitle($kode_pt);
//set cell A1 content with some text
//$this->excel->getActiveSheet()->setCellValue('A1', 'This is just some text value');
$this->excel->getActiveSheet()->setCellValue('A1', 'NPK_MANDOR');
$this->excel->getActiveSheet()->setCellValue('B1', 'NAMA_MANDOR');
$this->excel->getActiveSheet()->setCellValue('C1', 'NO_NPK');
$this->excel->getActiveSheet()->setCellValue('D1', 'NAMA_KARYAWAN');
$this->excel->getActiveSheet()->setCellValue('E1', 'TGL_MASUK');
$this->excel->getActiveSheet()->setCellValue('F1', 'BONUS_THR');

$this->excel->getActiveSheet()->getStyle('A1:F1')->getFont()->setSize(13);

$this->excel->getActiveSheet()->getStyle('A1:F1')->getFont()->setBold(true);


//set width
$this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
$this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(30);
$this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(10);
$this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(30);
$this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(10);
$this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(15);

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

// load data
$i=2;
foreach ($excel as $row){
    $this->excel->getActiveSheet()->setCellValue('A'.$i, $row->npk_mandor);
    $this->excel->getActiveSheet()->setCellValue('B'.$i, $row->nama_mandor);
    $this->excel->getActiveSheet()->setCellValue('C'.$i, $row->no_npk);
    $this->excel->getActiveSheet()->setCellValue('D'.$i, $row->nama);
    $this->excel->getActiveSheet()->setCellValue('E'.$i, $row->tgl_masuk); 
    $this->excel->getActiveSheet()
    ->getStyle('F'.$i)
    ->getNumberFormat()
    ->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
    $this->excel->getActiveSheet()->setCellValue('F'.$i, $row->bonus_thr);
    $i++;
}

$date = date('m/d/Y h:i:s a', time());

$filename='format_excel_import'.$date.'.xls'; //save our workbook as this file name
header('Content-Type: application/vnd.ms-excel'); //mime type
header('Content-Disposition: attachment;filename="'.$filename.'"'); //tell browser what's the file name
header('Cache-Control: max-age=0'); //no cache
            
$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');  
$objWriter->save('php://output');
 
?>