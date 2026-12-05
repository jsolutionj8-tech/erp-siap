<?php
	$templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor('form/payroll/surat_sp.docx');
	foreach ($detail as $key => $value){
		$templateProcessor->setValue(strtoupper($key), $value);
	}

	$temp_file = tempnam(sys_get_temp_dir(), 'PHPWord');
	$templateProcessor->saveAs($temp_file);

	header("Content-Disposition: attachment; filename='surat_sp.docx'");
	readfile($temp_file); // or echo file_get_contents($temp_file);
	unlink($temp_file); 
?>