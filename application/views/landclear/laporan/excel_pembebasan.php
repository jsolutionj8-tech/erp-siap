<?php
ini_set('memory_limit', '-1');

$this->excel->setActiveSheetIndex(0);
//name the worksheet
$this->excel->getActiveSheet()->setTitle('Report Daftar Upah');
//set cell A1 content with some text
//$this->excel->getActiveSheet()->setCellValue('A1', 'This is just some text value');

$this->excel->getActiveSheet()->setCellValue('A1', 'Lokasi');
$this->excel->getActiveSheet()->setCellValue('B1', 'Kode PT');
$this->excel->getActiveSheet()->setCellValue('C1', 'No Persil');
$this->excel->getActiveSheet()->setCellValue('D1', 'Status bayar'); 
$this->excel->getActiveSheet()->setCellValue('E1', 'No KTP');
$this->excel->getActiveSheet()->setCellValue('F1', 'Nama'); 
$this->excel->getActiveSheet()->setCellValue('G1', 'Inti'); 
$this->excel->getActiveSheet()->setCellValue('H1', 'Plasma'); 
$this->excel->getActiveSheet()->setCellValue('I1', 'Tdk. Layak'); 
$this->excel->getActiveSheet()->setCellValue('J1', 'H. Tanah'); 
$this->excel->getActiveSheet()->setCellValue('K1', 'Total Harga Tanah');
$this->excel->getActiveSheet()->setCellValue('L1', 'Total Tidak Layak'); 
$this->excel->getActiveSheet()->setCellValue('M1', 'Administrasi'); 
$this->excel->getActiveSheet()->setCellValue('N1', 'Total Keseluruhan'); 
$this->excel->getActiveSheet()->setCellValue('O1', 'Desa'); 
$this->excel->getActiveSheet()->setCellValue('P1', 'TGL BAP'); 
$this->excel->getActiveSheet()->getStyle('A1:P1')->getFont()->setSize(13);

$this->excel->getActiveSheet()->getStyle('A1:P1')->getFont()->setBold(true);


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

// load data
$i=2;
foreach ($detail as $row){
   if($row->status_bayar=='1'){
    $status_bayar = 'BELUM';
  }else{
    $status_bayar = 'SUDAH';
  }
  $total = floatval($row->total_dibayar) + floatval($row->t_vgts_4) + floatval($row->t_vgts_5);
    
    $this->excel->getActiveSheet()->setCellValue('A'.$i, $row->lokasi_1);
    $this->excel->getActiveSheet()->setCellValue('B'.$i, $row->kode_pt);
    /* $this->excel->getActiveSheet()
    ->getStyle('C'.$i)
    ->getNumberFormat()
    ->setFormatCode( PHPExcel_Cell_DataType::TYPE_STRING ); */
    
    $this->excel->getActiveSheet()->setCellValueExplicit('C'.$i, $row->no_persil,  PHPExcel_Cell_DataType::TYPE_STRING);
    // $this->excel->getActiveSheet()->setCellValue('C'.$i, $row->no_persil);
    
    $this->excel->getActiveSheet()->setCellValue('D'.$i, $status_bayar);
     $this->excel->getActiveSheet()
    ->getStyle('E'.$i)
    ->getNumberFormat()
    ->setFormatCode( PHPExcel_Style_NumberFormat::FORMAT_NUMBER );
    $this->excel->getActiveSheet()->setCellValue('E'.$i, $row->no_ktp); 
    $this->excel->getActiveSheet()->setCellValue('F'.$i, $row->nama); 
    $this->excel->getActiveSheet()->setCellValue('G'.$i, round($row->tanah_prsh,2)); 
    $this->excel->getActiveSheet()->setCellValue('H'.$i, round($row->tanah_pmilik,2)); 
    $this->excel->getActiveSheet()->setCellValue('I'.$i, round($row->l_vgts_5,2)); 
     $this->excel->getActiveSheet()
    ->getStyle('J'.$i)
    ->getNumberFormat()
    ->setFormatCode( PHPExcel_Style_NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1 );
     $this->excel->getActiveSheet()->setCellValue('J'.$i, $row->harga_tanah); 
       $this->excel->getActiveSheet()
    ->getStyle('K'.$i)
    ->getNumberFormat()
    ->setFormatCode( PHPExcel_Style_NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1 );
     $this->excel->getActiveSheet()->setCellValue('K'.$i, $row->total_dibayar); 
     $this->excel->getActiveSheet()
     ->getStyle('L'.$i)
    ->getNumberFormat()
    ->setFormatCode( PHPExcel_Style_NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1 );
      $this->excel->getActiveSheet()->setCellValue('L'.$i, $row->t_vgts_5); 
       $this->excel->getActiveSheet()
    ->getStyle('M'.$i)
    ->getNumberFormat()
    ->setFormatCode( PHPExcel_Style_NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1 );
     $this->excel->getActiveSheet()->setCellValue('M'.$i, $row->t_vgts_4); 
     $this->excel->getActiveSheet()
     ->getStyle('N'.$i)
    ->getNumberFormat()
    ->setFormatCode( PHPExcel_Style_NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1 );
    $total = floatval($row->total_dibayar) + floatval($row->t_vgts_4) + floatval($row->t_vgts_5);
     $this->excel->getActiveSheet()->setCellValue('N'.$i, $total); 
     


     $this->excel->getActiveSheet()->setCellValue('O'.$i, $row->desa); 
     $this->excel->getActiveSheet()->setCellValue('P'.$i, $row->tanggal_bap); 
    
    
    $i++;
}
$date = date('m/d/Y h:i:s a', time());
$filename='pembebasan_lahan_'.$date.'.xls'; //save our workbook as this file name
header('Content-Type: application/vnd.ms-excel'); //mime type
header('Content-Disposition: attachment;filename="'.$filename.'"'); //tell browser what's the file name
header('Cache-Control: max-age=0'); //no cache
            
$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');  
$objWriter->save('php://output');
 
?>
?>