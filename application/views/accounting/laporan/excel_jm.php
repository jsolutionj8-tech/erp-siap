<?php
ini_set('memory_limit', '-1');

$this->excel->setActiveSheetIndex(0);
//name the worksheet
$this->excel->getActiveSheet()->setTitle('Jurnal Memorial');
//set cell A1 content with some text
//$this->excel->getActiveSheet()->setCellValue('A1', 'This is just some text value');

$this->excel->getActiveSheet()->setCellValue('A1', 'No Jurnal');
$this->excel->getActiveSheet()->setCellValue('B1', 'Tanggal');
$this->excel->getActiveSheet()->setCellValue('C1', 'No Referensi');
$this->excel->getActiveSheet()->setCellValue('D1', 'Keterangan'); 
$this->excel->getActiveSheet()->setCellValue('E1', 'Kode Perkiraan'); 

$this->excel->getActiveSheet()->setCellValue('F1', 'Nama Perkiraan'); 
$this->excel->getActiveSheet()->setCellValue('G1', 'Kode Activitas');
$this->excel->getActiveSheet()->setCellValue('H1', 'Nama Activitas');  
$this->excel->getActiveSheet()->setCellValue('I1', 'DEBIT');  
$this->excel->getActiveSheet()->setCellValue('J1', 'KREDIT');  
$this->excel->getActiveSheet()->setCellValue('K1', 'No Referensi');  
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
// load data
$i=2;

foreach ($secondlevel as $row){ 
    
    $this->excel->getActiveSheet()->setCellValue('A'.$i, $row->no_jurnal);
    $this->excel->getActiveSheet()->setCellValue('B'.$i, $row->tgl_jurnal);
    $this->excel->getActiveSheet()->setCellValue('C'.$i, $row->no_referensi);
    
    $this->excel->getActiveSheet()->setCellValue('D'.$i, $row->keterangan);
    $this->excel->getActiveSheet()->setCellValue('E'.$i, $row->kode_perkiraan);
    $this->excel->getActiveSheet()->setCellValue('F'.$i, $row->nama_perkiraan);
    $this->excel->getActiveSheet()->setCellValue('G'.$i, $row->kode_activity); 
    $this->excel->getActiveSheet()->setCellValue('H'.$i, $row->nama_activity);
    if(trim($row->tm) == '-2'){
        $tm = 'TBM 1';
    }else if(trim($row->tm) == '-1'){
        $tm = 'TBM 2';
    }else if(trim($row->tm) == '0'){
        $tm = 'TBM 3';
    }else{
        $tm = 'TM '+$row->tm;
    }
    $this->excel->getActiveSheet()
    ->getStyle('I'.$i)
    ->getNumberFormat()
    ->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
    $this->excel->getActiveSheet()->setCellValue('I'.$i, $row->jumlah_debet);
    $this->excel->getActiveSheet()
    ->getStyle('J'.$i)
    ->getNumberFormat()
    ->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
    $this->excel->getActiveSheet()->setCellValue('J'.$i, $row->jumlah_kredit);
    $this->excel->getActiveSheet()->setCellValue('K'.$i, $row->no_referensi);
    $i++;
}
$date = date('m/d/Y h:i:s a', time());
$filename='jurnal_memorial'.$date.'.xls'; //save our workbook as this file name
header('Content-Type: application/vnd.ms-excel'); //mime type
header('Content-Disposition: attachment;filename="'.$filename.'"'); //tell browser what's the file name
header('Cache-Control: max-age=0'); //no cache
            
$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');  
$objWriter->save('php://output');
 
?>