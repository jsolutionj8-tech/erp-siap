<?php
ini_set('memory_limit', '-1');
function next_cell($cell){
    $address = $cell;
    $split = PHPExcel_Cell::coordinateFromString($address);
    ++$split[0];
    $address = implode($split);
    return $address;
}
$this->excel->setActiveSheetIndex(0);
//name the worksheet
$title = 'Afd '.$afdelling.' periode '.$bulan_text." ".$tahun;

$this->excel->getActiveSheet()->setTitle($title);

$style = array(
        'alignment' => array(
            'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
            'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
        ),
       'fill'  => array(
            'type'  => PHPExcel_Style_Fill::FILL_SOLID,
            'color' => array('argb' =>'C1EA4F')
        ),
    );

$style2 = array(
        
       'fill'  => array(
            'type'  => PHPExcel_Style_Fill::FILL_SOLID,
            'color' => array('argb' =>'C1EA4F')
        ),
    );

$styleBorder = array(
       'borders' => array(
             'outline' => array(
                    'style' => PHPExcel_Style_Border::BORDER_THIN,
                    'color' => array('argb' => '00000000'),
             ),
       )
);


$styleBlack = array(
        'alignment' => array(
            'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
            'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
        ),
       'fill'  => array(
            'type'  => PHPExcel_Style_Fill::FILL_SOLID,
            'color' => array('argb' =>'000000')
        ),
    );


//set cell A1 content with some text
$this->excel->getActiveSheet()->setCellValue('A1', 'No');
$this->excel->getActiveSheet()->mergeCells('A1:A2');
$this->excel->getActiveSheet()->getStyle('A1:B2')->applyFromArray($styleBorder);

$this->excel->getActiveSheet()->setCellValue('B1', 'Kode PT');
$this->excel->getActiveSheet()->mergeCells('B1:B2');
$this->excel->getActiveSheet()->getStyle('B1:B2')->applyFromArray($styleBorder);

$this->excel->getActiveSheet()->setCellValue('C1', 'AFD');
$this->excel->getActiveSheet()->mergeCells('C1:C2');
$this->excel->getActiveSheet()->getStyle('C1:C2')->applyFromArray($styleBorder);

$this->excel->getActiveSheet()->setCellValue('D1', 'Aktivitas');
$this->excel->getActiveSheet()->mergeCells('D1:D2');
$this->excel->getActiveSheet()->getStyle('D1:D2')->applyFromArray($styleBorder);

$this->excel->getActiveSheet()->setCellValue('E1', 'Pemanen');
$this->excel->getActiveSheet()->mergeCells('E1:E2'); 
$this->excel->getActiveSheet()->getStyle('E1:E2')->applyFromArray($styleBorder);

$this->excel->getActiveSheet()->setCellValue('F1', $bulan_text);
$this->excel->getActiveSheet()->getStyle('F1:F2')->applyFromArray($styleBorder);

$this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(4);
$this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(8);
$this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(4);
$this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(25);
$this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(25);



$start_cell = 'E2';
$date = $tahun."-".$bulan."-01";
$end = $tahun."-".$bulan."-" . date('t', strtotime($date)); //get end date of month
while(strtotime($date) <= strtotime($end)) {
  $day_num = date('d', strtotime($date));
  $day_name = date('l', strtotime($date));
  $date = date("Y-m-d", strtotime("+1 day", strtotime($date)));

  $cell = next_cell($start_cell);
  $this->excel->getActiveSheet()->setCellValue($cell, $day_num);
  $start_cell = $cell;
  $cell_split =  PHPExcel_Cell::coordinateFromString($cell);
  $cell_end_tgl = $cell_split[0].'1';
  $this->excel->getActiveSheet()->getColumnDimension($cell_split[0])->setWidth(6);
  $this->excel->getActiveSheet()->getStyle($cell)->applyFromArray($styleBorder);

  $tot['tgl_'.$day_num]=0;
  $tot['hk_'.$day_num]=0;
}

$this->excel->getActiveSheet()->mergeCells('F1:'.$cell_end_tgl); 

$cell_start_jjg = next_cell($cell_end_tgl);
$cell_split =  PHPExcel_Cell::coordinateFromString($cell_start_jjg);
$cell_end_jjg = $cell_split[0].'2';

$this->excel->getActiveSheet()->setCellValue($cell_start_jjg, 'Total JJG');
$this->excel->getActiveSheet()->mergeCells($cell_start_jjg.':'.$cell_end_jjg); 
$this->excel->getActiveSheet()->getStyle($cell_start_jjg.':'.$cell_end_jjg)->applyFromArray($styleBorder);
$this->excel->getActiveSheet()->getColumnDimension($cell_split[0])->setWidth(10);

$cell_start_output = next_cell($cell_start_jjg);
$cell_split =  PHPExcel_Cell::coordinateFromString($cell_start_output);
$cell_end_output = $cell_split[0].'2';

$this->excel->getActiveSheet()->setCellValue($cell_start_output, 'Output');
$this->excel->getActiveSheet()->mergeCells($cell_start_output.':'.$cell_end_output); 
$this->excel->getActiveSheet()->getStyle($cell_start_output.':'.$cell_end_output)->applyFromArray($styleBorder);
$this->excel->getActiveSheet()->getColumnDimension($cell_split[0])->setWidth(8);




$this->excel->getActiveSheet()->getStyle("A1:".$cell_end_output)->applyFromArray($style);
$this->excel->getActiveSheet()->getStyle("A1:".$cell_end_output)->getFont()->setBold(true);

$i=3;
$j=1;

foreach ($firstLevel as $row)
{
    $this->excel->getActiveSheet()->setCellValue('A'.$i, $j);
    $this->excel->getActiveSheet()->getStyle('A'.$i)->applyFromArray($styleBorder);
    $this->excel->getActiveSheet()->setCellValue('B'.$i, $row['kode_pt']);
    $this->excel->getActiveSheet()->getStyle('B'.$i)->applyFromArray($styleBorder);
    $this->excel->getActiveSheet()->setCellValue('C'.$i, $row['afdelling']);
    $this->excel->getActiveSheet()->getStyle('C'.$i)->applyFromArray($styleBorder);
    $this->excel->getActiveSheet()->setCellValue('D'.$i, $row['nama_pekerjaan']);
    $this->excel->getActiveSheet()->getStyle('D'.$i)->applyFromArray($styleBorder);
    $this->excel->getActiveSheet()->setCellValue('E'.$i, $row['nama']);
    $this->excel->getActiveSheet()->getStyle('E'.$i)->applyFromArray($styleBorder);

    //each value days
    $total_jjg = 0;
    $hk = 0;
    $start_cell = 'E'.$i;
    $date = $tahun."-".$bulan."-01";
    $end = $tahun."-".$bulan."-" . date('t', strtotime($date)); //get end date of month
    while(strtotime($date) <= strtotime($end)) {
      $day_num = date('d', strtotime($date));
      $day_name = date('l', strtotime($date));
      $date = date("Y-m-d", strtotime("+1 day", strtotime($date)));

      $cell = next_cell($start_cell);
      $this->excel->getActiveSheet()
          ->getStyle($cell)
          ->getNumberFormat()
          ->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED3);
      $this->excel->getActiveSheet()->setCellValue($cell, $row['tgl_'.$day_num]);
      $this->excel->getActiveSheet()->getStyle($cell)->applyFromArray($styleBorder);
      $start_cell = $cell;

      if($row['tgl_'.$day_num] > 0){
        $hk++;
      }
      $total_jjg += $row['tgl_'.$day_num];
      $tot['tgl_'.$day_num] += $row['tgl_'.$day_num];
      if($row['tgl_'.$day_num] > 0){
        $tot['hk_'.$day_num] ++;
      }      

    }
    //end each value days
    
    if($hk ==0){
      $output=0;
    }else{
      $output = $total_jjg / $hk;
    }
    // total jjg
    $cell_start_jjg = next_cell($cell);
    $this->excel->getActiveSheet()
    ->getStyle($cell_start_jjg)
    ->getNumberFormat()
    ->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED3);
    $this->excel->getActiveSheet()->setCellValue($cell_start_jjg, $total_jjg);
    $this->excel->getActiveSheet()->getStyle($cell_start_jjg)->applyFromArray($styleBorder);
    //end total jjg

    //total output
    $cell_start_output = next_cell($cell_start_jjg);
    $this->excel->getActiveSheet()
    ->getStyle($cell_start_output)
    ->getNumberFormat()
    ->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED3);
    $this->excel->getActiveSheet()->setCellValue($cell_start_output, round($output));
    $this->excel->getActiveSheet()->getStyle($cell_start_output)->applyFromArray($styleBorder);
    //end total output

    $i++;
    $j++;
}
$this->excel->getActiveSheet()->setCellValue('A'.$i, 'Total JJG');
$this->excel->getActiveSheet()->getStyle('A'.$i.':E'.$i)->applyFromArray($styleBorder);
$this->excel->getActiveSheet()->mergeCells('A'.$i.':E'.$i);
$this->excel->getActiveSheet()->getStyle('A'.$i.':E'.$i)->applyFromArray($style);
$this->excel->getActiveSheet()->getStyle('A'.$i.':E'.$i)->getFont()->setBold(true);

// each total jjg days
$start_cell = 'E'.$i;
$date = $tahun."-".$bulan."-01";
$end = $tahun."-".$bulan."-" . date('t', strtotime($date)); //get end date of month
while(strtotime($date) <= strtotime($end)) {
  $day_num = date('d', strtotime($date));
  $day_name = date('l', strtotime($date));
  $date = date("Y-m-d", strtotime("+1 day", strtotime($date)));

  $cell = next_cell($start_cell);
  $this->excel->getActiveSheet()
    ->getStyle($cell)
    ->getNumberFormat()
    ->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED3);
  $this->excel->getActiveSheet()->setCellValue($cell, $tot['tgl_'.$day_num]);
  $this->excel->getActiveSheet()->getStyle($cell)->applyFromArray($styleBorder);
  $start_cell = $cell;
  $this->excel->getActiveSheet()->getStyle($cell)->applyFromArray($style2);
  $this->excel->getActiveSheet()->getStyle($cell)->getFont()->setBold(true);
}
// each end total jjg  days

// black fill
$cell_start_jjg = next_cell($cell);
$this->excel->getActiveSheet()->setCellValue($cell_start_jjg,'');
$this->excel->getActiveSheet()->getStyle($cell_start_jjg)->applyFromArray($styleBorder);
$this->excel->getActiveSheet()->getStyle($cell_start_jjg.":".next_cell($cell_start_jjg))->applyFromArray($styleBlack);
$i++;
$this->excel->getActiveSheet()->setCellValue('A'.$i, 'JJG/HK');
$this->excel->getActiveSheet()->getStyle('A'.$i.':E'.$i)->applyFromArray($styleBorder);
$this->excel->getActiveSheet()->mergeCells('A'.$i.':E'.$i);
$this->excel->getActiveSheet()->getStyle('A'.$i.':E'.$i)->applyFromArray($style);
$this->excel->getActiveSheet()->getStyle('A'.$i.':E'.$i)->getFont()->setBold(true);
//end black fill

//each total output days
$start_cell = 'E'.$i;
$date = $tahun."-".$bulan."-01";
$end = $tahun."-".$bulan."-" . date('t', strtotime($date)); //get end date of month
while(strtotime($date) <= strtotime($end)) {
  $day_num = date('d', strtotime($date));
  $day_name = date('l', strtotime($date));
  $date = date("Y-m-d", strtotime("+1 day", strtotime($date)));

  $cell = next_cell($start_cell);
  if($tot['hk_'.$day_num] == 0){
    $output=0;
  }else{
    $output = $tot['tgl_'.$day_num] / $tot['hk_'.$day_num];
  }
  $this->excel->getActiveSheet()
    ->getStyle($cell)
    ->getNumberFormat()
    ->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED3);
  $this->excel->getActiveSheet()->setCellValue($cell, round($output));
  $this->excel->getActiveSheet()->getStyle($cell)->applyFromArray($styleBorder);
  $start_cell = $cell;
  $this->excel->getActiveSheet()->getStyle($cell)->applyFromArray($style2);
  $this->excel->getActiveSheet()->getStyle($cell)->getFont()->setBold(true);
}
//end each total output days

// black fill
$cell_start_output = next_cell($cell);
$this->excel->getActiveSheet()->setCellValue($cell_start_output,'');
$this->excel->getActiveSheet()->getStyle($cell_start_output)->applyFromArray($styleBorder);
$this->excel->getActiveSheet()->getStyle($cell_start_output.":".next_cell($cell_start_output))->applyFromArray($styleBlack);
//end black fill
$filename='output_pemanen.xls'; //save our workbook as this file name
header('Content-Type: application/vnd.ms-excel'); //mime type
header('Content-Disposition: attachment;filename="'.$filename.'"'); //tell browser what's the file name
header('Cache-Control: max-age=0'); //no cache
            
$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel2007');  
$objWriter->save('php://output');

?>