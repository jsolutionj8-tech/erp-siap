<?php


// if($detail[0]->nilai_kontrak <= 10000000){
// 	if ($dept == '1'){
// 		$source = 'tanaman_lokal.docx';
// 	}else if ($dept=='2'){
// 		$source = 'teknik_lokal.docx';
// 	}else if ($dept=='3'){
// 		$source = 'teknik_lokal.docx';
// 	}else if($dept=='5'){
// 		$source = 'teknik_lokal.docx';
// 	}
// }elseif ($jenis == 'KP' || $jenis =='KL' || $jenis =='SW'){
// 	if ($dept == '1'){
// 		$source = 'TANAMAN.docx';
// 	}else if ($dept=='2'){
// 		$source = 'TEKNIK.docx';
// 	}else if ($dept=='3'){
// 		$source = 'UMUM.doc';
// 	}else if($dept=='5'){
// 		$source = 'CSR.doc';
// 	}

// }else{
// 	$source = $jenis.'.docx';

// }

if ($jenis =='KL' ){
	if ($dept == '1'){
		$source = 'tanaman_lokal.docx';
	}else if ($dept=='2'){
		$source = 'teknik_lokal.docx';
	}else if ($dept=='3'){
		$source = 'teknik_lokal.docx';
	}else if($dept=='5'){
		$source = 'teknik_lokal.docx';
	}
}elseif ($jenis == 'KP'  || $jenis =='SW'){
	if ($dept == '1'){
		$source = 'TANAMAN.docx';
	}else if ($dept=='2'){
		$source = 'TEKNIK.docx';
	}else if ($dept=='3'){
		$source = 'UMUM.doc';
	}else if($dept=='5'){
		$source = 'CSR.doc';
	}
}else{
	$source = $jenis.'.docx';

}

$templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor('form/SPK/'.$source);

foreach ($detail[0] as $key => $value) {
	$value=str_replace('&', ',', $value);
	if (strpos(strtoupper($key),"TGL") !== false){
		$value = $this->tool_model->TanggalIndo($value);
	}else if (strpos(strtoupper($key),"NILAI") !== false){
		$value = number_format($value,0,',','.');
	}else if (strpos(strtoupper($key),"KETERANGAN") !== false){
		$value = $this->tool_model->to_text($value);
	}else if (strpos(strtoupper($key),"HARGA_X") !== false){
		$value = number_format($value,0,',','.');
	}else if (strpos(strtoupper($key),"TOTAL_HARGA") !== false){
		$value = $this->tool_model->to_text($value);
	}else if (strpos(strtoupper($key),"TOTAL_HARGA_KET") !== false){
		$value = $this->tool_model->to_text($value);

	}

	$templateProcessor->setValue(strtoupper($key), $value);
}
$temp_file = tempnam(sys_get_temp_dir(), 'PHPWord');
$templateProcessor->saveAs($temp_file);
$filename = $no_kontrak.".docx";
header("Content-Disposition: attachment; filename='".$filename."'");
readfile($temp_file); // or echo file_get_contents($temp_file);
unlink($temp_file); 

?>