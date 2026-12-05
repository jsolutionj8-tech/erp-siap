<?php
if ($status_doc =='1'){
	if(substr($kode_pt, 0,3) == '103'){
		if ($status_jual=='1'){
			$source = 'form/LC/lama/103/inti/'.$doc.'.docx';
		}else if ($status_jual=='2'){
			$source = 'form/LC/lama/103/intiplasma/'.$doc.'.docx';
		}else if ($status_jual=='3'){
			$source = 'form/LC/lama/103/plasmainti/'.$doc.'.docx';
		}	
	}else{
		if ($status_jual=='1'){
			$source = 'form/LC/lama/102/inti/'.$doc.'.docx';
		}else if ($status_jual=='2'){
			$source = 'form/LC/lama/102/intiplasma/'.$doc.'.docx';
		}else if ($status_jual=='3'){
			$source = 'form/LC/lama/102/plasmainti/'.$doc.'.docx';
		}
	}
}else if ($status_doc =='2'){
	$source = 'form/LC/baru/'.$doc.'.docx';

}

$templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor($source);

foreach ($detail[0] as $key => $value) {
	$templateProcessor->setValue(strtoupper($key), $value);
}
$temp_file = tempnam(sys_get_temp_dir(), 'PhpWord');
$templateProcessor->saveAs($temp_file);

header("Content-Disposition: attachment; filename='".$doc.".docx'");
readfile($temp_file); // or echo file_get_contents($temp_file);
unlink($temp_file); 

?>