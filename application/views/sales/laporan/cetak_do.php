<?php

// if ($jenis == 'KP' || $jenis =='KL' || $jenis =='SW'){
// 	if ($dept == '1'){
// 		$source = 'TANAMAN.docx';
// 	}else if ($dept=='2'){
// 		$source = 'TEKNIK.docx';
// 	}else if ($dept=='3'){
// 		$source = 'UMUM.doc';
// 	}

// }else{
// 	$source = $jenis.'.docx';

// }

$templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor('form/SALES/do.docx');

foreach ($first_level[0] as $key => $value) {
	// $value=str_replace('&', ',', $value);
	if (strpos(strtoupper($key),"AKHIR_KONTRAK") !== false){
		$value = $this->tool_model->TanggalIndo($value);
	}
	// }else if (strpos(strtoupper($key),"NILAI") !== false){
	// 	$value = number_format($value,0,',','.');
	// }else if (strpos(strtoupper($key),"KETERANGAN") !== false){
	// 	$value = $this->tool_model->to_text($value);
	// }else if (strpos(strtoupper($key),"NAMA_PT") !== false){
	// 	$value = $this->tool_model->to_text(trim($value));
	// }


	$templateProcessor->setValue(strtoupper($key), $value);
}

$jenis_barang = $second_level[0]->jenis_barang;
if($jenis_barang == '1'){
	$barang = 'BUAH';
}elseif($jenis_barang == '2'){
	$barang = 'CRUDE PALM OIL';
}else{
	$barang = 'KERNEL';
}
$jumlah = $second_level[0]->jumlah;
$satuan = $second_level[0]->satuan;

$total = $second_level[0]->total_harga;
$harga_satuan = $second_level[0]->satuan_harga;


$templateProcessor->setValue('BARANG', $barang);
$templateProcessor->setValue('JUMLAH', number_format($jumlah,0,',','.'));
$templateProcessor->setValue('SATUAN', $satuan);
$templateProcessor->setValue('TERBILANG_JUMLAH', strtoupper($this->tool_model->to_text(trim($jumlah))));
$templateProcessor->setValue('TERBILANG_TOTAL', strtoupper($this->tool_model->to_text(trim($total))));
$templateProcessor->setValue('TOTAL_HARGA', number_format($total,0,',','.'));
$templateProcessor->setValue('HARGA_SATUAN', number_format($harga_satuan,0,',','.'));

$now = date('d/m/Y');
$skrg = $this->tool_model->TanggalIndo($now);
$templateProcessor->setValue('TANGGAL', $skrg);

$temp_file = tempnam(sys_get_temp_dir(), 'PHPWord');
$templateProcessor->saveAs($temp_file);
$filename = "kontrak_do.docx";
header("Content-Disposition: attachment; filename='".$filename."'");
readfile($temp_file); // or echo file_get_contents($temp_file);
unlink($temp_file); 

?>