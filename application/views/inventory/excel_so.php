<?php
ini_set('memory_limit', '-1');

$this->excel->setActiveSheetIndex(0);
//name the worksheet
$this->excel->getActiveSheet()->setTitle('Mutasi Barang');
//set cell A1 content with some text
//$this->excel->getActiveSheet()->setCellValue('A1', 'This is just some text value');
$this->excel->getActiveSheet()->setCellValue('A1', 'Kode PT');
$this->excel->getActiveSheet()->setCellValue('B1', 'Kode barcode');
$this->excel->getActiveSheet()->setCellValue('C1', 'Nama barang');
$this->excel->getActiveSheet()->setCellValue('D1', 'Tanggal');
$this->excel->getActiveSheet()->setCellValue('E1', 'Satuan');
$this->excel->getActiveSheet()->setCellValue('F1', 'Stock Awal'); 
$this->excel->getActiveSheet()->mergeCells('F1:H1');
$this->excel->getActiveSheet()->setCellValue('I1', 'Masuk'); 
$this->excel->getActiveSheet()->mergeCells('I1:K1');
$this->excel->getActiveSheet()->setCellValue('L1', 'Keluar'); 
$this->excel->getActiveSheet()->mergeCells('L1:P1');
$this->excel->getActiveSheet()->setCellValue('Q1', 'Saldo Akhir'); 
$this->excel->getActiveSheet()->mergeCells('Q1:S1');
$this->excel->getActiveSheet()->setCellValue('F2', 'Jumlah'); 
$this->excel->getActiveSheet()->setCellValue('G2', 'Harga Satuan'); 
$this->excel->getActiveSheet()->setCellValue('H2', 'Total Nilai'); 
$this->excel->getActiveSheet()->setCellValue('I2', 'Jumlah'); 
$this->excel->getActiveSheet()->setCellValue('J2', 'Harga Satuan'); 
$this->excel->getActiveSheet()->setCellValue('K2', 'Total Nilai');
$this->excel->getActiveSheet()->setCellValue('L2', 'Jumlah'); 
$this->excel->getActiveSheet()->setCellValue('M2', 'Harga Satuan'); 
$this->excel->getActiveSheet()->setCellValue('N2', 'Total Nilai');
$this->excel->getActiveSheet()->setCellValue('O2', 'Blok'); 
$this->excel->getActiveSheet()->setCellValue('P2', 'Tahun tanam'); 
$this->excel->getActiveSheet()->setCellValue('Q2', 'Jumlah'); 
$this->excel->getActiveSheet()->setCellValue('R2', 'Harga Satuan'); 
$this->excel->getActiveSheet()->setCellValue('S2', 'Total Nilai');
$this->excel->getActiveSheet()->setCellValue('T1', 'No. Transaksi');
$this->excel->getActiveSheet()->mergeCells('A1:A2');
$this->excel->getActiveSheet()->mergeCells('B1:B2');
$this->excel->getActiveSheet()->mergeCells('C1:C2');
$this->excel->getActiveSheet()->mergeCells('D1:D2');
$this->excel->getActiveSheet()->mergeCells('E1:E2');
$this->excel->getActiveSheet()->mergeCells('T1:T2');




//set width
$this->excel->getActiveSheet()->getColumnDimension('A:S')->setWidth(50);
$this->excel->getActiveSheet()->getStyle(
    'A1:S2'
)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
// load data
$i=3;
$sub_jumlah = 0;
$last_kode_barcode='';
foreach ($mutasi as $row){
    $kode_barcode = trim($row->kode_barcode);
    if($last_kode_barcode !=$kode_barcode){
        $sub_jumlah = 0;
    }

    if($row->harga_satuan_so > 0){
        $sub_harga = $row->harga_satuan_so;
    }else if($row->harga_satuan_ttg > 0){
        $sub_harga = $row->harga_satuan_ttg;
    }else if($row->harga_satuan_skb > 0){
        $sub_harga = $row->harga_satuan_skb;
    }
    
    $sub_jumlah += floatval($row->jumlah_so) + floatval($row->jumlah_ttg) - floatval($row->jumlah_skb);
    $sub_total   = $sub_jumlah * $sub_harga;
    $this->excel->getActiveSheet()->setCellValue('A'.$i, $row->kode_pt);    
    $this->excel->getActiveSheet()->setCellValueExplicit('B'.$i, $row->kode_barcode, PHPExcel_Cell_DataType::TYPE_STRING); 
    $this->excel->getActiveSheet()->setCellValue('C'.$i, $row->nama_barang);   

    $this->excel->getActiveSheet()->setCellValue('D'.$i, $row->tanggal); 
    
    $this->excel->getActiveSheet()->setCellValue('E'.$i, $row->satuan);
    $this->excel->getActiveSheet()->setCellValue('F'.$i, $row->jumlah_so); 
    $this->excel->getActiveSheet()->setCellValue('G'.$i, $row->harga_satuan_so); 
    $this->excel->getActiveSheet()->setCellValue('H'.$i, $row->total_so);    
    $this->excel->getActiveSheet()->setCellValue('I'.$i, $row->jumlah_ttg); 
    $this->excel->getActiveSheet()->setCellValue('J'.$i, $row->harga_satuan_ttg); 
    $this->excel->getActiveSheet()->setCellValue('K'.$i, $row->total_ttg);
    $this->excel->getActiveSheet()->setCellValue('L'.$i, $row->jumlah_skb); 
    $this->excel->getActiveSheet()->setCellValue('M'.$i, $row->harga_satuan_skb); 
    $this->excel->getActiveSheet()->setCellValue('N'.$i, $row->total_skb);
    $this->excel->getActiveSheet()->setCellValue('O'.$i, $row->lokasi); 
    $this->excel->getActiveSheet()->setCellValue('P'.$i, $row->tahun_pembulatan); 
    $this->excel->getActiveSheet()->setCellValue('Q'.$i, $sub_jumlah); 
    $this->excel->getActiveSheet()->setCellValue('R'.$i, $sub_harga); 
    $this->excel->getActiveSheet()->setCellValue('S'.$i, $sub_total); 
    $this->excel->getActiveSheet()->setCellValue('T'.$i, $row->no_transaksi); 
    
    $last_kode_barcode = trim($row->kode_barcode);
    $i++;
}
$date = date('m/d/Y h:i:s a', time());
$filename='mutasi_barang.xls'; //save our workbook as this file name
header('Content-Type: application/vnd.ms-excel'); //mime type
header('Content-Disposition: attachment;filename="'.$filename.'"'); //tell browser what's the file name
header('Cache-Control: max-age=0'); //no cache
            
$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');  
$objWriter->save('php://output');
 
?>