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
    <td align="center" size=21 border=0 height=7>Form Terima Buah</td>
  </tr>
		</table>';

$txt .= '<table width=100% border="0" cellspacing="0" cellpadding="0">
   <tr>
			<td>&nbsp;</td>
			<td>&nbsp;</td>
			<td>&nbsp;</td>
</tr>
  <tr>
    <td width=35 size=13>Nomor Tiket</td>
    <td width=0>:</td>
    <td width=105 size=13>'.$first_level[0]->notiket.'</td>
  	<td>&nbsp;</td>
	<td width=25 size=13>Tanggal</td>
	<td width=0>:</td>
	<td width=70 size=13>'.$first_level[0]->tanggal.'</td>
  </tr>
	';
  if($first_level[0]->lokasi =='1'){
    $lokasi ='External';
  }
  else
  { $lokasi ='Internal --> '.$first_level[0]->nama_pt; }
  $txt .='
  <tr>
    <td width=25 size=13>Supplier/SPB</td>
    <td width=0>:</td>
    <td width=5 size=11>'.$first_level[0]->spb_supplier.' --> '.$first_level[0]->nama_suplier.'</td>
  	<td>&nbsp;</td>
    <td width=25 size=13>Lokasi</td>
    <td width=0>:</td>
    <td width=5 size=13>'.$lokasi.'</td>
  </tr> 
  <tr>
    <td width=25 size=13>No Kendaraan</td>
    <td width=0>:</td>
    <td width=5 size=13>'.$first_level[0]->no_kendaraan.'</td>
	<td>&nbsp;</td>
    <td width=5 size=13>Supir</td>
    <td width=0>:</td>
    <td width=5 size=13>'.$first_level[0]->nama_supir.'</td>
  </tr>
<tr>
    <td width=25 size=13>Jam Masuk</td>
    <td width=0>:</td>
    <td width=5 size=13>'.$first_level[0]->jam_masuk.'</td>
  </tr>
 <tr>
    <td width=25 size=13>Jam Keluar</td>
    <td width=0>:</td>
    <td width=5 size=13>'.$first_level[0]->jam_keluar.'</td>
  </tr>
  <tr>
    <td width=25 size=13>Keterangan</td>
    <td width=0 valign="middle">:</td>
    <td width=5 size=13>'.$first_level[0]->keterangan.'</td>
  </tr>
<tr>
<td width=0>&nbsp;</td>
</tr>
</table>';

$wajib = $first_level[0]->netto*$first_level[0]->pot_wajib/100;
$pasir = $first_level[0]->netto*$first_level[0]->pot_pasir/100;
$air = $first_level[0]->netto*$first_level[0]->pot_air/100;
//$bjr = $first_level[0]->netto*$first_level[0]->pot_bjr/100;
$dura = $first_level[0]->netto*$first_level[0]->pot_dura/100;
$mentah = $first_level[0]->mentah;
$total = $wajib+$pasir+$air+$dura+$mentah;

$txt .='<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="35%" size=13>Bruto</td>
    <td width="3%">:</td>
    <td width="40%" align="center" size=13>'.number_format($first_level[0]->bruto, 0 ,",", ".").' Kg</td>
	<td>&nbsp;</td>
	<td colspan="2" align="center" size=13 border=0010>Rincian Potongan</td>
  </tr>
  <tr>
    <td size=13>Tarra</td>
    <td>:</td>
    <td border=0010 align="center" size=13>'.number_format($first_level[0]->tarra, 0 ,",", ".").' Kg</td>
	<td size=13 style=bold>-</td>
	<td width="20%" size=13>Wajib</td>
	<td size=13>: '.number_format($wajib, 0 ,",", ".").' Kg</td>
  </tr>
  <tr>
    <td size=13>Netto</td>
    <td>:</td>
    <td align="center" size=13>'.number_format($first_level[0]->netto, 0 ,",", ".").' Kg</td>
	<td>&nbsp;</td>
	<td width="20%" size=13>Pasir</td>
	<td size=13>: '.number_format($pasir, 0 ,",", ".").' Kg</td>
  </tr>
   <tr>
    <td size=13>Potongan</td>
    <td>:</td>
    <td align="center" size=13 border=0010>'.round($first_level[0]->potongan).' Kg</td>
	<td size=13 style=bold>-</td>
	<td width="20%" size=13>Air</td>
	<td size=13>: '.number_format($air, 0 ,",", ".").' Kg</td>
  </tr>
  <tr>
    <td size=13>Total Weight</td>
    <td>:</td>
    <td align="center" size=13>'.number_format($first_level[0]->tot_weight, 0 ,",", ".").' Kg</td>
	<td>&nbsp;</td>
	<td width="20%" size=13>Dura</td>
	<td size=13>: '.number_format($dura, 0 ,",", ".").' Kg</td>
  </tr>
  <tr>
  	<td></td>
	<td></td>
	<td></td>
	<td></td>
	<td size=13>Mentah</td>
	<td size=13>: '.number_format($first_level[0]->mentah, 0 ,",", ".").' Kg</td>
  </tr>
  <tr>
    <td></td>
  <td></td>
  <td></td>
  <td></td>
  <td size=13 style=bold>Total</td>
  <td size=13 style=bold>: '.number_format($total, 0 ,",", ".").' Kg</td>
  </tr>
</table>';

$txt2 ='<table width="100%" border="0" cellspacing="0" cellpadding="0" border="1">
 
  <tr>
    
    
    <td width="37%" align="center" height="30"></td>
    
    <td width="35%" align="center"></td>
  </tr>
  <tr>
   
    
    <td align="center" size=10 style=bold>Krani Timbang</td>
    
    <td align="center" size=10 style=bold>Driver</td>
  </tr>
</table>';
//$p->htmltable($html);  
$p->setHeader($txt);
$p->setFooter($txt2); 
$p->SetMargins(5,12,5,42);

$p->AddPage('L');
$p->text(2,"",2,'C');
$p->setfont('times','',10);
$p->setType('CTK_TKT2.1');


//set table heading firman


$date =  date('H:i');
if($print == 'print'){
$p->output('Cetak Tiket'.$date.'.pdf','D');
}else{
$p->output('Cetak Tiket'.$date.'.pdf','I');
}
?>