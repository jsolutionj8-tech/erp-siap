<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();

$is_images = '';
if ($first_level[0]->flag == 2) {
   $is_images = '<img align=left src="./img/key_report.jpg" width=35 height=35>';
}
$txt ='<table width="100%" border="0" cellpadding="0" cellspacing="0">
		<tr>
			<td>&nbsp;</td>
		</tr>
		<tr>
    <td align="center" size=21 border=0 height=7>Laporan Setup Harga Harian</td>
  </tr>
		</table>';
$txt .= '<table width=100% border="0" cellspacing="0" cellpadding="0">
  <tr>
			<td>&nbsp;</td>
			<td>&nbsp;</td>
			<td>&nbsp;</td>
</tr>
  <tr>
    <td width=20 size=10>Nama PT</td>
    <td width=0 size=10>:</td>
    <td width=180 size=10>'.$first_level[0]->nama_pt.' => '.$first_level[0]->kode_pt.'</td>

  </tr>';
  if($first_level[0]->lokasi =='1'){
	  $lokasi ='External';
  }
  else
  { $lokasi ='Internal'; }
  $txt .='<tr>
    <td width=1 size=10>Lokasi</td>
    <td width=0 size=10>:</td>
    <td width=0 size=10>'.$lokasi.'</td>

  </tr>
  <tr>
			<td>&nbsp;</td>
			<td>&nbsp;</td>
			<td>&nbsp;</td>
</tr>
</table>';
$txt .='<table width="100%" border="1" cellspacing="0" cellpadding="0">
  <tr>
    <td width=5 bgcolor="#86DECF" align=center>No</td>
    <td bgcolor="#86DECF" align=center>Tgl Berlaku</td>
    <td bgcolor="#86DECF" align=center>Harga (Rp.)</td>
    <td bgcolor="#86DECF" align=center>Status</td>
  </tr>';
  $no=0;
  foreach($first_level as $row){
 $no++;
 if($row->is_approved =='f')
 { $status ="Belum Di Approve"; }
 else
 { $status ="Sudah Di Approve";}
  $txt .='<tr>
    <td>'.$no.'</td>
    <td>'.$row->tanggal.'</td>
    <td align=right>'.number_format($row->harga,2 ,",", ".").'</td>
    <td align=center>'.$status.'</td>
  </tr>';
   }
 
$txt .= '</table>';
ob_end_clean();
//$p->htmltable($html);  
$p->setHeader($txt);
$p->setFooter('');
$p->SetMargins(5,12,5,15);
//$p->SetMargins(5,12,5,42);

$p->AddPage('P');
$p->text(2,"",2,'C');
$p->setfont('times','',10);
$p->setType('CTK_HRG1.1');

//set table heading firman



$date =  date('H:i');
if($print == 'print'){
$p->output('Cetak Harga'.$date.'.pdf','D');
}else{
$p->output('Cetak Harga'.$date.'.pdf','I');
}
?>