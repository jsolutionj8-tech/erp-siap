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
    <td align="center" size=21 border=0 height=7>Form Kualitas Mutu TBS PKS Nasal</td>
  </tr>
		</table>';
$txt .= '<table width=100% border="0" cellspacing="0" cellpadding="0">
  <tr>
			<td>&nbsp;</td>
			<td>&nbsp;</td>
			<td>&nbsp;</td>
</tr>
  <tr>
    <td width=2 size=13>Nomor Tiket</td>
    <td width=0 size=13>:</td>
    <td width=50 size=13>'.$first_level[0]->notiket.'</td>
	<td>&nbsp;</td>
	<td>&nbsp;</td>
  </tr>
  <tr>
    <td width=1 size=13>Tanggal</td>
    <td width=0 size=13>:</td>
    <td width=5 size=13>'.$first_level[0]->tanggal.'</td>
	<td>&nbsp;</td>
	<td>&nbsp;</td>
  </tr>';
  if($first_level[0]->lokasi =='1'){
	  $lokasi ='External';
  }
  else
  { $lokasi ='Internal --> '.$first_level[0]->nama_pt; }
  $txt .='<tr>
    <td width=1 size=13>Lokasi</td>
    <td width=0 size=13>:</td>
    <td width=20 size=12>'.$lokasi.'</td>
	<td>&nbsp;</td>
	<td>&nbsp;</td>
  </tr>
  <tr>
    <td width=2 size=13>Supplier/SPB</td>
    <td width=0 size=13>:</td>
    <td width=5 size=11>'.$first_level[0]->spb_supplier.' --> '.$first_level[0]->nama_suplier.'</td>';
	if($first_level[0]->lokasi =='1')
		{
		$txt .='<td width=30 size=11>MAX Dura</td>
				<td size=11>: '.$first_level[0]->max_dura.' %</td>';
		}
  $nopol ='';
  		if($first_level[0]->lokasi =='1')
		{
				  if($cek_nopol[0]->no_pol == $first_level[0]->no_kendaraan)
					{
						$nopol ='No Kendaraan sudah terdaftar';
					}else
					{	$nopol ='No Kendaraan belum terdaftar di setup'; }
		}
  $txt .='</tr><tr>
    <td width=2 size=13>No Polis</td>
    <td width=0 size=13>:</td>
	<td width=5 size=13>'.$first_level[0]->no_kendaraan.'*</td>
	<td>&nbsp;</td>
	<td>&nbsp;</td>
  </tr>
  <tr>
    <td width=5 size=13>Nama Supir</td>
    <td width=0 size=13>:</td>
    <td width=5 size=13>'.$first_level[0]->nama_supir.'</td>
	
  </tr>
<tr>
    <td width=2 size=13 style=bold><strong>Jam Masuk</strong></td>
    <td width=0 size=13 style=bold>:</td>
    <td width=5 size=13 style=bold>'.$first_level[0]->jam_masuk.'</td>
  </tr>
  <tr>
    <td width=2 size=13 style=bold>Berat Bruto</td>
    <td width=0 size=13 style=bold>:</td>
    <td width=5 size=13 style=bold>'.number_format($first_level[0]->bruto, 0 ,",", ".").' Kg</td>
  </tr>
  <tr>
  	<td width=5 size=11>Keterangan</td>
	 <td width=0 size=13>:</td>
	<td width=5 size=12>'.$first_level[0]->keterangan.'</td>
  </tr>
  <tr>
    <td width=25 size=11 style=bold colspan="3">*'.$nopol.'</td>
 
  </tr>
</table>';
$txt .='
<table width="100%" border="1" cellspacing="0" cellpadding="0">
  <tr>
    <td colspan="3" align="center" size=13>Sortasi Umum (0,5%/1%/1,5%/2%)</td>
    <td align="center" border=0></td>
    <td colspan="3" align="center" size=13>Jumlah</td>
  </tr>
  <tr>
    <td align="center" size=10>Potongan Wajib</td>
    <td align="center" size=10>Pot Pasir /Tanah/Ktr</td>
    <td align="center" size=10>Pot Air/Hujan</td>
    <td align="center" border=0>&nbsp;</td>
    <td align="center" size=10>Tandan</td>
    <td align="center" size=10>Tandan Dura</td>
    <td align="center" size=10>Tandan Buah Mentah/busuk/abnormal/tankos</td>
	
  </tr>
  <tr>
    <td height=15 valign="bottom" align="center" size=10 style=bold>'.$first_level[0]->pot_wajib.' %</td>
    <td height=15 valign="bottom" align="center">&nbsp;</td>
    <td height=15 valign="bottom" align="center">&nbsp;</td>
    <td border=0>&nbsp;</td>
    <td valign="bottom" align="center">&nbsp;</td>
    <td valign="bottom" align="center">&nbsp;</td>
    <td valign="bottom" align="center">&nbsp;</td>
  </tr>
</table>
';
$txt2 ='<table width="100%" border="0" cellspacing="0" cellpadding="0" border="1">
  <tr>
    <td width="24%" align="center" height=23></td>
    
    <td width="37%" align="center"></td>
    
    <td width="35%" align="center"></td>
  </tr>
  <tr>
    <td align="center" size=10 style=bold>Sortasi</td>
    <td align="center" size=10 style=bold>Asisten Sortasi</td>   
    <td align="center" size=10 style=bold>Driver</td>
  </tr>
</table>';
ob_end_clean();
//$p->htmltable($html);  
$p->setHeader($txt);
$p->setFooter($txt2); 
$p->SetMargins(5,12,5,42);
$p->AddPage('L');
$p->setfont('times','',10);
$p->setType('CTK_TKT1.1');
//set table heading firman
$date =  date('H:i');
if($print == 'print'){
$p->output('Cetak Tiket'.$date.'.pdf','D');
}else{
$p->output('Cetak Tiket'.$date.'.pdf','I');
}
?>