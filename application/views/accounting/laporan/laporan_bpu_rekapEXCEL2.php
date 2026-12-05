<?php
ini_set('memory_limit', '-1');

$this->excel->setActiveSheetIndex(0);
//name the worksheet
$this->excel->getActiveSheet()->setTitle('DAFTAR BUKTI PENGELUARAN');
//set cell A1 content with some text
//$this->excel->getActiveSheet()->setCellValue('A1', 'This is just some text value');
$this->excel->getActiveSheet()->setCellValue('A1', 'KODE_PT');
$this->excel->getActiveSheet()->setCellValue('B1', 'STS_BPU');
$this->excel->getActiveSheet()->setCellValue('C1', 'KETERANGAN');
$this->excel->getActiveSheet()->setCellValue('D1', 'S_HO_ST');
$this->excel->getActiveSheet()->setCellValue('E1', 'NO_BPU');
$this->excel->getActiveSheet()->setCellValue('F1', 'TGL_BPU'); 
$this->excel->getActiveSheet()->setCellValue('G1', 'TGL_REALISASI');
$this->excel->getActiveSheet()->setCellValue('H1', 'ID_BPU'); 
$this->excel->getActiveSheet()->setCellValue('I1', ''); 
$this->excel->getActiveSheet()->setCellValue('J1', 'KD_P_BPU'); 
$this->excel->getActiveSheet()->setCellValue('K1', 'NM_P_BPU'); 
$this->excel->getActiveSheet()->setCellValue('L1', 'JUMLAH'); 
$this->excel->getActiveSheet()->setCellValue('M1', 'NO_PP'); 
$this->excel->getActiveSheet()->setCellValue('N1', 'TGL_PP'); 
$this->excel->getActiveSheet()->setCellValue('O1', 'LOKASI'); 
$this->excel->getActiveSheet()->setCellValue('P1', 'KD_P_PP'); 
$this->excel->getActiveSheet()->setCellValue('Q1', 'NM_P_PP'); 
$this->excel->getActiveSheet()->setCellValue('R1', 'KD_AC_PP'); 
$this->excel->getActiveSheet()->setCellValue('S1', 'NM_AC_PP'); 
$this->excel->getActiveSheet()->setCellValue('T1', 'STS_PP'); 
$this->excel->getActiveSheet()->setCellValue('U1', 'JUML_PP'); 
$this->excel->getActiveSheet()->setCellValue('V1', 'ID_PP');

$this->excel->getActiveSheet()->getStyle('A1:U1')->getFont()->setSize(13);

$this->excel->getActiveSheet()->getStyle('A1:U1')->getFont()->setBold(true);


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
$this->excel->getActiveSheet()->getColumnDimension('N')->setWidth(15);
$this->excel->getActiveSheet()->getColumnDimension('O')->setWidth(5);
$this->excel->getActiveSheet()->getColumnDimension('P')->setWidth(30);
$this->excel->getActiveSheet()->getColumnDimension('Q')->setWidth(30);
$this->excel->getActiveSheet()->getColumnDimension('R')->setWidth(30);
$this->excel->getActiveSheet()->getColumnDimension('S')->setWidth(30); 
$this->excel->getActiveSheet()->getColumnDimension('T')->setWidth(5);
$this->excel->getActiveSheet()->getColumnDimension('U')->setWidth(30);
$this->excel->getActiveSheet()->getColumnDimension('V')->setWidth(30);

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
$this->excel->getActiveSheet()->getStyle('R1')->applyFromArray($styleArray);
$this->excel->getActiveSheet()->getStyle('S1')->applyFromArray($styleArray); 
$this->excel->getActiveSheet()->getStyle('T1')->applyFromArray($styleArray);
$this->excel->getActiveSheet()->getStyle('U1')->applyFromArray($styleArray);
$this->excel->getActiveSheet()->getStyle('V1')->applyFromArray($styleArray);
// load data
$i=2;
$no_bpu = array();
foreach ($excel as $row){
    if(!in_array($row->no_transaksi, $no_bpu)){
        $kode_pt = $row->kode_pt;
        $status_transaksi = $row->status_transaksi;
        $keterangan = $row->keterangan;
        $no_transaksi = $row->no_transaksi;
        $tgl_bpu = $row->tgl_bpu;
        $tgl_realisasi = $row->tgl_realisasi;  
        $id_posting = $row->id_posting; 
        $kode_perkiraan_heading = $row->kode_perkiraan_heading;
        $nama_perkiraan = $row->nama_perkiraan;
        if($row->status_transaksi == '1'){
            $total = $row->total ;
        }else{
            $total = $row->total * -1;
        }
        
    }else{
        $kode_pt = $row->kode_pt;
        $status_transaksi = "";
        $keterangan = "";
        $no_transaksi = "";
        $tgl_bpu = "";
        $tgl_realisasi = "";  
        $id_posting = ""; 
        $kode_perkiraan_heading ="";
        $nama_perkiraan = "";
        $total = "";
    }
    array_push($no_bpu, $row->no_transaksi);
    $this->excel->getActiveSheet()->setCellValue('A'.$i, $kode_pt);
    $this->excel->getActiveSheet()->setCellValue('B'.$i, $status_transaksi);
    $this->excel->getActiveSheet()->setCellValue('C'.$i, $keterangan);
    $this->excel->getActiveSheet()->setCellValue('D'.$i, ''); 
    $this->excel->getActiveSheet()->setCellValue('E'.$i, $no_transaksi);
    $this->excel->getActiveSheet()->setCellValue('F'.$i, $tgl_bpu);
    $this->excel->getActiveSheet()->setCellValue('G'.$i, $tgl_realisasi);  
    $this->excel->getActiveSheet()->setCellValue('H'.$i, $id_posting); 

    $this->excel->getActiveSheet()->setCellValue('I'.$i, ""); 
    $this->excel->getActiveSheet()->setCellValue('J'.$i, $kode_perkiraan_heading); 
    $this->excel->getActiveSheet()->setCellValue('K'.$i, $nama_perkiraan); 
    $this->excel->getActiveSheet()
    ->getStyle('L'.$i)
    ->getNumberFormat()
    ->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
    $this->excel->getActiveSheet()->setCellValue('L'.$i, $total); 
    $this->excel->getActiveSheet()->setCellValue('M'.$i, $row->no_faktur);
    $this->excel->getActiveSheet()->setCellValue('N'.$i, $row->tgl_transaksi_pp);
    $this->excel->getActiveSheet()->setCellValue('O'.$i, '-'); 
    $this->excel->getActiveSheet()->setCellValue('P'.$i, $row->kd_p_pp);
    $this->excel->getActiveSheet()->setCellValue('Q'.$i, $row->nm_p_pp);
    $this->excel->getActiveSheet()->setCellValue('R'.$i, $row->kd_ac_pp); 
    $this->excel->getActiveSheet()->setCellValue('S'.$i, $row->nm_ac_pp); 
    $sts_pp = $row->sts_pp;

    if($row->status_transaksi == '1'){
        if($row->sts_pp == 'K'){
            $sts_pp = 'D';
        }else if ($row->sts_pp == 'D'){
            $sts_pp = 'K';
        }
    }else{
        $sts_pp = $row->sts_pp;
    }
    $this->excel->getActiveSheet()->setCellValue('T'.$i, $sts_pp);
    if($sts_pp =='K'){
        $jumlah_pp = floatval($row->juml_pp) * -1;
    }else{
         $jumlah_pp = floatval($row->juml_pp);
    }

    $this->excel->getActiveSheet()
    ->getStyle('U'.$i)
    ->getNumberFormat()
    ->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
    $this->excel->getActiveSheet()->setCellValue('U'.$i, $jumlah_pp) ;
    $this->excel->getActiveSheet()->setCellValue('V'.$i, $row->id_pp);
    $i++;
}

$date = date('m/d/Y h:i:s a', time());

$filename='execel_bukti_pengeluaran'.$date.'.xls'; //save our workbook as this file name
header('Content-Type: application/vnd.ms-excel'); //mime type
header('Content-Disposition: attachment;filename="'.$filename.'"'); //tell browser what's the file name
header('Cache-Control: max-age=0'); //no cache
            
$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');  
$objWriter->save('php://output');
 
?>