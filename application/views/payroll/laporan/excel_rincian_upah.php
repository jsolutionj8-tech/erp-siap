<?php
ini_set('memory_limit', '-1');

$this->excel->setActiveSheetIndex(0);
//name the worksheet
$this->excel->getActiveSheet()->setTitle('Daftar Rincian Upah');
//set cell A1 content with some text
//$this->excel->getActiveSheet()->setCellValue('A1', 'This is just some text value');
$this->excel->getActiveSheet()->setCellValue('A1', 'No.');
$this->excel->getActiveSheet()->setCellValue('B1', 'NPK');
$this->excel->getActiveSheet()->setCellValue('C1', 'Nama Anggota');
$this->excel->getActiveSheet()->setCellValue('D1', 'Jabatan');
$this->excel->getActiveSheet()->setCellValue('E1', 'Gaji Pokok');
$this->excel->getActiveSheet()->setCellValue('F1', 'Tunjangan Makan'); 
$this->excel->getActiveSheet()->setCellValue('G1', 'Tunjangan Jabatan');
$this->excel->getActiveSheet()->setCellValue('H1', 'Tunjangan Transport');
$this->excel->getActiveSheet()->setCellValue('I1', 'Tunjangan BPJS'); 
$this->excel->getActiveSheet()->setCellValue('J1', 'Lembur'); 
$this->excel->getActiveSheet()->setCellValue('K1', 'Total Pendapatan'); 
$this->excel->getActiveSheet()->setCellValue('L1', 'Potongan Makan'); 
$this->excel->getActiveSheet()->setCellValue('M1', 'Potongan Pinjaman');
$this->excel->getActiveSheet()->setCellValue('N1', 'Potongan Koperasi');
$this->excel->getActiveSheet()->setCellValue('O1', 'Potongan BPJS');
$this->excel->getActiveSheet()->setCellValue('P1', 'Potongan JKS');
$this->excel->getActiveSheet()->setCellValue('Q1', 'Potongan JHT');
$this->excel->getActiveSheet()->setCellValue('R1', 'Potongan JP');
$this->excel->getActiveSheet()->setCellValue('S1', 'Total Potongan');
$this->excel->getActiveSheet()->setCellValue('T1', 'Total Diterima');

//set width
$this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(5);
$this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(10);
$this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(30);
$this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(30);
$this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
$this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
$this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
$this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
$this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
$this->excel->getActiveSheet()->getColumnDimension('J')->setWidth(15);
$this->excel->getActiveSheet()->getColumnDimension('K')->setWidth(15);
$this->excel->getActiveSheet()->getColumnDimension('L')->setWidth(15);
$this->excel->getActiveSheet()->getColumnDimension('M')->setWidth(15);
$this->excel->getActiveSheet()->getColumnDimension('N')->setWidth(15);
$this->excel->getActiveSheet()->getColumnDimension('O')->setWidth(15);
$this->excel->getActiveSheet()->getColumnDimension('P')->setWidth(15);
$this->excel->getActiveSheet()->getColumnDimension('Q')->setWidth(15);
$this->excel->getActiveSheet()->getColumnDimension('R')->setWidth(15);
$this->excel->getActiveSheet()->getColumnDimension('S')->setWidth(15);
$this->excel->getActiveSheet()->getColumnDimension('T')->setWidth(15);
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
$this->excel->getActiveSheet()->getStyle('A1:R1')->applyFromArray($styleArray);

// load data
$i=2;
$j=1;

foreach ($result as $row){
     $tunjangan_bpjs = floatval($row->t_jkk_prs) + floatval($row->t_jkm_prs) + floatval($row->t_jht_prs) + floatval($row->t_jks_prs) + floatval($row->t_jp_prs);
    $sub_pendapatan=floatval($row->gpok)+floatval($row->t_makan)+floatval($row->t_jabatan)+floatval($row->t_transport)+floatval($row->lembur) + $tunjangan_bpjs;

//    if(trim($kode_pt) == trim($row->kode_pt_bio)){
        $p_jks_kry=$row->p_jks_kry;
        $p_jht_kry=$row->p_jht_kry;
        $p_jp_kry=$row->p_jp_kry;
         $bpjs_kry = floatval($row->p_jks_kry)+floatval($row->p_jht_kry)+floatval($row->p_jp_kry);
         $potongan_bpjs = $tunjangan_bpjs;
         // $potongan_bpjs = floatval($row->p_jkk_prs) + floatval($row->p_jkm_prs) + floatval($row->p_jht_prs) + floatval($row->p_jks_prs) + floatval($row->p_jp_prs);
    // }else{
    //     $bpjs_kry = 0;  
    //     $p_jks_kry=0;
    //     $p_jht_kry=0;
    //     $p_jp_kry=0;
    // } 

    $sub_potongan=floatval($row->p_kop)+floatval($row->p_makan)+floatval($row->p_pinjaman)+$bpjs_kry+$potongan_bpjs;
    $sub_diterima = $sub_pendapatan-$sub_potongan;
    $this->excel->getActiveSheet()->setCellValue('A'.$i, $j);
    $this->excel->getActiveSheet()->setCellValue('B'.$i, $row->no_npk);
    $this->excel->getActiveSheet()->setCellValue('C'.$i, $row->nama);
    $this->excel->getActiveSheet()->setCellValue('D'.$i, $row->jab);   
    $this->excel->getActiveSheet()->setCellValue('E'.$i, $row->gpok); 
    $this->excel->getActiveSheet()->setCellValue('F'.$i, $row->t_makan);
    $this->excel->getActiveSheet()->setCellValue('G'.$i, $row->t_jabatan); 
    $this->excel->getActiveSheet()->setCellValue('H'.$i, $row->t_transport); 
    $this->excel->getActiveSheet()->setCellValue('I'.$i, $tunjangan_bpjs); 
    $this->excel->getActiveSheet()->setCellValue('J'.$i, $row->lembur); 
    $this->excel->getActiveSheet()->setCellValue('K'.$i, $sub_pendapatan); 
    $this->excel->getActiveSheet()->setCellValue('L'.$i, $row->p_makan); 
    $this->excel->getActiveSheet()->setCellValue('M'.$i, $row->p_pinjaman); 
    $this->excel->getActiveSheet()->setCellValue('N'.$i, $row->p_kop);
    $this->excel->getActiveSheet()->setCellValue('O'.$i, $potongan_bpjs); 
    $this->excel->getActiveSheet()->setCellValue('P'.$i, $p_jks_kry); 
    $this->excel->getActiveSheet()->setCellValue('Q'.$i, $p_jht_kry); 
    $this->excel->getActiveSheet()->setCellValue('R'.$i, $p_jp_kry); 
    $this->excel->getActiveSheet()->setCellValue('S'.$i, $sub_potongan); 
    $this->excel->getActiveSheet()->setCellValue('T'.$i, $sub_diterima); 
    $i++;
    $j++;
}


//sheet 2
$this->excel->createSheet();
$this->excel->setActiveSheetIndex(1);
//name the worksheet
$this->excel->getActiveSheet()->setTitle('Transfer');
$this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(5);
$this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
$this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
$this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(40);
$this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(30);


$x = 2;
$arr=array();
$bold = array(
           'font'  => array(
                'bold'  => true
            ),
    );

$border = array(
       'borders' => array(
             'allborders' => array(
                    'style' => PHPExcel_Style_Border::BORDER_THIN,
                    'color' => array('argb' => '00000000'),
             ),
       ),
       'fill'  => array(
            'type'  => PHPExcel_Style_Fill::FILL_SOLID,
            'color' => array('argb' =>'CCCCCCCC')
        ),
);
$borderOnly = array(
       'borders' => array(
             'allborders' => array(
                    'style' => PHPExcel_Style_Border::BORDER_THIN,
                    'color' => array('argb' => '00000000'),
             ),
       )
);
foreach ($result as $row2) {
    if(!(in_array(trim($row2->nama_bank), $arr))){
        if(trim($row2->nama_bank) == ''){
            $row2->nama_bank = 'Belum disetting dimaster biodata';
        }
        $first_nb = trim($row2->nama_bank);
        array_push($arr, trim($row2->nama_bank));
        $this->excel->getActiveSheet()->setCellValue('B'.$x, trim($result[0]->nama_pt));
        $this->excel->getActiveSheet()->getStyle('B'.$x)->applyFromArray($bold);
        $x++;
        $periode = explode('/', $periodeakhir);
        $bulan = $periode[1];
        $bulan_str = $this->tool_model->bulanIndo($bulan);
        $tahun = $periode[2];
        $this->excel->getActiveSheet()->setCellValue('B'.$x, 'REF');
        $this->excel->getActiveSheet()->getStyle('B'.$x)->applyFromArray($bold);
        $this->excel->getActiveSheet()->setCellValue('C'.$x, ': '.$bulan_str." ".$tahun);
        $this->excel->getActiveSheet()->getStyle('C'.$x)->applyFromArray($bold);
        $x++;
        $this->excel->getActiveSheet()->setCellValue('B'.$x, 'Nama Bank');
        $this->excel->getActiveSheet()->getStyle('B'.$x)->applyFromArray($bold);
        $this->excel->getActiveSheet()->setCellValue('C'.$x, ': '.$row2->nama_bank);
        $this->excel->getActiveSheet()->getStyle('C'.$x)->applyFromArray($bold);
        $x = $x+2;

        $this->excel->getActiveSheet()->setCellValue('A'.$x, 'No.');
        $this->excel->getActiveSheet()->setCellValue('B'.$x, 'AMOUNT RP');
        $this->excel->getActiveSheet()->setCellValue('C'.$x, 'BANK NAME');
        $this->excel->getActiveSheet()->setCellValue('D'.$x, 'NAME');
        $this->excel->getActiveSheet()->setCellValue('E'.$x, 'ACCOUNT NUMBER');
        $this->excel->getActiveSheet()->getStyle('A'.$x.':E'.$x)->applyFromArray($border);

        $x++;

        $y=1;
        foreach ($result as $row3) {
            if(trim($row3->nama_bank) == ''){
                $row3->nama_bank = 'Belum disetting dimaster biodata';
            }
            $second_nb = trim($row3->nama_bank);

            $a = trim($first_nb) == trim($second_nb);
            if($a){
    
                $p_jks_kry=$row3->p_jks_kry;
                $p_jht_kry=$row3->p_jht_kry;
                $p_jp_kry=$row3->p_jp_kry;
                $bpjs_kry = floatval($row3->p_jks_kry)+floatval($row3->p_jht_kry)+floatval($row3->p_jp_kry);
                $tunjangan_bpjs = floatval($row3->t_jkk_prs) + floatval($row3->t_jkm_prs) + floatval($row3->t_jht_prs) + floatval($row3->t_jks_prs) + floatval($row3->t_jp_prs);
                $sub_pendapatan=floatval($row3->nilai_hk)+floatval($row3->t_makan)+floatval($row3->t_jabatan)+floatval($row3->t_transport)+floatval($row3->lembur)+floatval($row3->puding)+floatval($row3->premi) + $tunjangan_bpjs;
                
                $potongan_bpjs = $tunjangan_bpjs ;
                $sub_potongan=floatval($row3->p_kop)+floatval($row3->p_makan)+floatval($row3->p_pinjaman)+$bpjs_kry+$potongan_bpjs;
                $sub_diterima = $sub_pendapatan-$sub_potongan;
                $this->excel->getActiveSheet()->setCellValue('A'.$x, $y);
                $this->excel->getActiveSheet()
                ->getStyle('B'.$x)
                ->getNumberFormat()
                ->setFormatCode( PHPExcel_Style_NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1 );
                $this->excel->getActiveSheet()->setCellValue('B'.$x, $sub_diterima);
                $this->excel->getActiveSheet()->setCellValue('C'.$x, $row3->nama_bank);
                $this->excel->getActiveSheet()->setCellValue('D'.$x, $row3->nama);

                $this->excel->getActiveSheet()->setCellValueExplicit('E'.$x, $row3->no_rekening,PHPExcel_Cell_DataType::TYPE_STRING);
                $this->excel->getActiveSheet()->getStyle('A'.$x.':E'.$x)->applyFromArray($borderOnly);
                $y++;
                $x++;

            }   
        }

        $x = $x+3;
        

    }
    
}
$date = date('m/d/Y h:i:s a', time());
$filename='daftar_upah'.$date.'.xls'; //save our workbook as this file name
header('Content-Type: application/vnd.ms-excel'); //mime type
header('Content-Disposition: attachment;filename="'.$filename.'"'); //tell browser what's the file name
header('Cache-Control: max-age=0'); //no cache
            
$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');  
$objWriter->save('php://output');
 
?>