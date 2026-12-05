<?php 
ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
if($optionLokasi == '1'){
    $judul = 'Laporan Penerimaan TBS External';
	$spb	='Supplier';
}else if($optionLokasi == '2'){
    $judul = 'Laporan Penerimaan TBS Internal';
	$spb	='SPB';
}else{
    $judul = 'Laporan Penerimaan TBS External & Internal';
	$spb ='SPB/Supplier';
}
##PARAM VALIDATION
$date =  date('d-m-Y');
        if($export == 'excel'){
    header("Content-type: application/vdn-ms-excel");
    header("Content-Disposition: attachment; filename= ".$judul." ".$date.".xls");
}else{
    global $txt;
    $print ="";
$txt ='<table width=100% cellpadding=0 cellspacing=0>
		<tr>
    <td align=center size=21 border=0 height=3>'.$judul.'</td>
  </tr>
  <tr>
    <td align=center size=7 border=0 height=3>Periode '.$date1.' s/d '.$date2.'</td>
  </tr>
		</table>';

$p = new PDF();
$p->setHeader($txt);
$p->setFooter('');
//$p->SetMargins(5,12,5,75);
$p->SetMargins(5,12,5,15);
$p->AddPage('L');
$p->text(2,"",2,'C');
$p->setType('RPT_TBS1.1');
}
$totA=0;
$totB=0;
//set table heading firman
$html ='<table width="100%" border="1" cellspacing="0" cellpadding="0">
  <tr bgcolor="#86DECF" repeat>
    
	<td  rowspan="2" align="center" valign="middle" size=7>tanggal</td>
	<td  rowspan="2" align="center" valign="middle" size=7>Suplier</td>
    <td  rowspan="2" align="center" valign="middle" size=7>No. Tiket</td>
    <td  rowspan="2" align="center" valign="middle" size=7>Jumlah Tandan</td>
    <td  rowspan="2" align="center" valign="middle" size=7>BJR</td>
    <td colspan="3" align="center" valign="middle" size=7>Timbangan PKS</td>
    <td  rowspan="2" align="center" valign="middle" size=7>Potongan</td>
    <td  rowspan="2" align="center" valign="middle" size=7>Tonase yg di byr</td>
    <td  rowspan="2" align="center" valign="middle" size=7>Harga Satuan</td>
    <td  rowspan="2" align="center" valign="middle" size=7>Harga Adjust</td>
	<td  rowspan="2" align="center" valign="middle" size=7>Total Harga Satuan</td>
    <td  rowspan="2" align="center" valign="middle" size=7>Total Harga Adjust</td>
	<td  rowspan="2" align="center" valign="middle" size=7>S. Ongks angkut</td>
    <td  rowspan="2" align="center" valign="middle" size=7>subsidi adjust</td>
	<td  rowspan="2" align="center" valign="middle" size=7>Total S. Ongks angkut</td>
    <td  rowspan="2" align="center" valign="middle" size=7>Total subsidi adjust</td>
    <td width="9%" rowspan="2" align="center" valign="middle" size=7>Jumlah (Rp)</td>
    <td  rowspan="2" align="center" valign="middle" size=7>Jml Adjustment</td>
  </tr>
   <tr bgcolor="#86DECF" repeat>
   	<td  align="center" size=7>Bruto</td>
    <td  align="center" size=7>Tarra</td>
    <td  align="center" size=7>Netto</td>
   </tr>';
$i=0;
$total_bruto=0;$total_tarra=0;$total_netto=0;$total_potongan=0;$total_weight=0;
$total_tandan=0;$grand_total=0;$jml_adjustment=0;
foreach ($keduax as $row) {
    $harga_satuan=$this->tool_model->getAmount($row->harga);
    $bjr = round(floatval($row->tot_weight) / floatval($row->jml_tandan));
    $total_tandan +=$row->jml_tandan;
    $total_bruto += $row->bruto; 
    $total_tarra += $row->tarra;  
    $total_netto += $row->netto; 
    $total_potongan += $row->potongan; 
    $total_weight += $row->tot_weight; 
	$subsidi = $row->tot_weight * $row->subsidi_harga;
	$total_subsidi += $subsidi;
    $jumlah = $row->tot_weight * $harga_satuan;
	$tot_jumlah += $jumlah;
	$subtot_jml = $jumlah + $subsidi;
	
    $grand_total +=$subtot_jml;
    $jml_adj = $row->tot_adjust + $row->tot_subsidi;
    $jml_adjustment += $jml_adj;
    $i++;
	 
    $html .='<tr>
    <td size=7>'.$row->tanggal.'</td>
	<td size=7>'.$row->nama_suplier.'</td>
    <td size=7>'.$row->notiket.'</td>
    <td size=7 align="right">'.$row->jml_tandan.'</td>
    <td size=7 align="right">'.$bjr.'</td>
    <td size=7 align="right">'.number_format($row->bruto, 2 ,",", ".").'</td>
    <td size=7 align="right">'.number_format($row->tarra, 2 ,",", ".").'</td>
    <td size=7 align="right">'.number_format($row->netto, 2 ,",", ".").'</td>
    <td size=7 align="right">'.number_format($row->potongan, 2 ,",", ".").'</td>
    <td size=7 align="right">'.number_format($row->tot_weight, 2 ,",", ".").'</td>
    <td size=7 align="right">'.number_format($harga_satuan, 2 ,",", ".").'</td>
    <td size=7 align="right">'.number_format($row->adjust_harga, 2 ,",", ".").'</td>
	<td size=7 align="right">'.number_format($jumlah, 2 ,",", ".").'</td>
    <td size=7 align="right">'.number_format($row->tot_adjust, 2 ,",", ".").'</td>
    <td size=7 align="right">'.number_format($row->subsidi_harga, 2 ,",", ".").'</td>
    <td size=7 align="right">'.number_format($row->adjust_subsidi, 2 ,",", ".").'</td>
	<td size=7 align="right">'.number_format($subsidi, 2 ,",", ".").'</td>
    <td size=7 align="right">'.number_format($row->tot_subsidi, 2 ,",", ".").'</td>
	<td size=7 align="right">'.number_format($subtot_jml, 2 ,",", ".").'</td>
    <td size=7 align="right">'.number_format($jml_adj, 2 ,",", ".").'</td>
  </tr>';

}
if(!($export == 'excel')){
    $html .= '</table>';
}

$html .='<tr>
    <td colspan="3" align="center" style=bold size=7>Total</td>
	<td style=bold align="right" size=7>'.number_format($total_tandan, 2 ,",", ".").'</td>
    <td style=bold align="right" size=7></td>
    <td style=bold align="right" size=7>'.number_format($total_bruto, 2 ,",", ".").'</td>
    <td style=bold align="right" size=7>'.number_format($total_tarra, 2 ,",", ".").'</td>
    <td style=bold align="right" size=7>'.number_format($total_netto, 2 ,",", ".").'</td>
    <td style=bold size=7 align="right">'.number_format($total_potongan, 2 ,",", ".").'</td>
    <td style=bold size=7 align="right">'.number_format($total_weight, 2 ,",", ".").'</td>
    <td style=bold align="right" size=7></td>
	<td style=bold align="right" size=7></td>
	<td style=bold align="right" size=7></td>
	<td style=bold align="right" size=7></td>
    <td style=bold align="right" size=7></td>
    <td style=bold align="right" size=7></td>
    <td style=bold align="right" size=7></td>
    <td style=bold align="right" size=7></td>
    <td style=bold align="right" size=7>'.number_format($grand_total, 2 ,",", ".").'</td>
    <td style=bold align="right" size=7>'.number_format($jml_adjustment, 2 ,",", ".").'</td>
  </tr>';
  //$ppn = $grand_total * 0.1;
  

  //$total_after_ppn = $grand_total + $ppn;
  
$html .= '</table>';

ob_end_clean();

if($export == 'excel'){
    $html .= '</table>';
    $html = str_replace('width=','.',$html);
    //echo $txt;
    echo $html;
}else{
	$p->htmltable($html);
	
   if($print == 'print'){
$p->output($judul.'pdf','D');
}else{
$p->output($judul.'.pdf','I');
}
}
?>