<?php 
ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
$date =  date('d-m-Y');
        if($export == 'excel'){
    header("Content-type: application/vdn-ms-excel");
    header("Content-Disposition: attachment; filename= Laporan pembelian TBS external ".$date.".xls");
}else{
    global $txt;
    $print ="";
$txt ='<table width=100% cellpadding=0 cellspacing=0>
        <tr>
    <td align=center size=21 border=0 height=3>Laporan Pembelian TBS Luar</td>
  </tr>
        </table>';
$p = new PDF();
$p->setHeader($txt);
$p->setFooter('');
//$p->SetMargins(5,12,5,75);
$p->SetMargins(5,12,5,15);
$p->AddPage('L');
$p->text(2,"",2,'C');
$p->setType('RPT_TBS2.1');
}
//set table heading firman
$html ='<table width="100%" border="1" cellspacing="0" cellpadding="0">
  <tr bgcolor="#86DECF" repeat>
    <td width="1%" rowspan="2" align="center" valign="middle" size=7>No</td>
    <td width="1%" rowspan="2" align="center" valign="middle" size=7>tanggal</td>
	<td width="7%" colspan="2" align="center" valign="middle" size=7>Jam</td>
    <td width="7%" rowspan="2" align="center" valign="middle" size=7>Suplier</td>
    <td width="7%" rowspan="2" align="center" valign="middle" size=7>No. Polisi</td>
    <td width="12%" rowspan="2" align="center" valign="middle" size=7>Notiket</td>
    <td width="6%" rowspan="2" align="center" valign="middle" size=7>Jml JJg</td>
    <td width="6%" rowspan="2" align="center" valign="middle" size=7>Jml JJg Mentah</td>
    <td colspan="3" align="center" valign="middle" size=7>Timbangan PKS</td>
    <td width="6%" colspan="5" align="center" valign="middle" size=7>Potongan (KG)</td>
    <td width="6%" rowspan="2" align="center" valign="middle" size=7>Tot Potongan</td>
    <td width="9%" rowspan="2" align="center" valign="middle" size=7>Berat Bersih</td>
    
    <td width="9%" rowspan="2" align="center" valign="middle" size=7>Ket</td>
  </tr>
   <tr bgcolor="#86DECF" repeat>
    <td width="9%" align="center" size=7>Masuk</td>
    <td width="9%" align="center" size=7>Keluar</td>
    <td width="9%" align="center" size=7>Bruto (KG)</td>
    <td width="6%" align="center" size=7>Tarra (KG)</td>
    <td width="6%" align="center" size=7>Netto (KG)</td>
    <td width="9%" align="center" size=7>Wajib</td>
    <td width="6%" align="center" size=7>Pasir</td>
    <td width="6%" align="center" size=7>Air</td>
    <td width="6%" align="center" size=7>BJR</td>
    <td width="6%" align="center" size=7>Dura</td>
  </tr>';
  /*$xx=1;
  $arr0=array();
foreach ($keduax as $dta) {
  if(!in_array($dta->nama_suplier,$arr0)){
    $i= 1;
  $html .='<tr>
   			<td colspan="20" align="left" size=7>Supplier : </td>
  </tr>';
$i=0;
*/
$total_bruto=0;$total_tarra=0;$total_netto=0;$total_potongan=0;$total_weight=0;$total_tkai_pjng=0;$total_pot_dura=0;$total_pot_bjr=0;$total_pot_air=0;$total_pot_pasir=0;$total_pot_wajib=0;$total_tandan_mentah=0;
foreach ($keduax as $row) {
$total_tandan +=$row->jml_tandan;
$total_bjr += $row->pot_bjr;
$total_bruto += $row->bruto; 
$total_tarra += $row->tarra;  
$total_netto += $row->netto; 

$total_tandan_mentah += $row->jml_tandan_mentah;
$wajib = $row->netto*$row->pot_wajib/100;
$pasir = $row->netto*$row->pot_pasir/100;
$air = $row->netto*$row->pot_air/100;
$bjr = $row->netto*$row->pot_bjr/100;
$dura = $row->netto*$row->pot_dura/100;
$tot_pot = $wajib+$pasir+$air+$bjr+$dura;

$total_potongan += $tot_pot; 
$total_weight += $row->tot_weight; 
//$total_tkai_pjng += $row->tkai_pjng; 
$total_pot_dura += $dura;
$total_pot_bjr += $bjr;
$total_pot_air += $air;
$total_pot_pasir += $pasir;
$total_pot_wajib += $wajib;
    $i++;
     
      $html .='<tr>
    <td align="center" size=5>'.$i.'</td>
    <td size=5>'.$row->tanggal.'</td>
	<td size=5>'.$row->jam_masuk.'</td>
    <td size=5>'.$row->jam_keluar.'</td>
    <td size=5>'.$row->nama_suplier.'</td>
    <td size=5>'.$row->no_kendaraan.'</td>
    <td size=5>'.$row->notiket.'</td>
    <td align="right" size=5>'.$row->jml_tandan.'</td>
    <td align="right" size=5>'.$row->jml_tandan_mentah.'</td>
    <td size=5 align="right">'.number_format($row->bruto, 0 ,",", ".").'</td>
    <td size=5 align="right">'.number_format($row->tarra, 0 ,",", ".").'</td>
    <td size=5 align="right">'.number_format($row->netto, 0 ,",", ".").'</td>
    <td size=5 align="right">'.number_format($wajib, 0 ,",", ".").'</td>
    <td size=5 align="right">'.number_format($pasir, 0 ,",", ".").'</td>

    <td size=5 align="right">'.number_format($air,0,",",",").'</td>
    <td size=5 align="right">'.number_format($bjr,",",",").'</td>
    <td size=5 align="right">'.number_format($dura,",",",").'</td>
    <td size=5 align="right">'.number_format($tot_pot, 0 ,",", ".").'</td>
    <td size=5 align="right">'.number_format($row->tot_weight, 0 ,",", ".").'</td>
    <td size=5>'.$row->keterangan.'</td>
  </tr>';

}
if(!($export == 'excel')){
    $html .= '</table>';
}

$html .='<tr>
    <td colspan="7" align="right" style=bold size=5>Total</td>
    <td style=bold align="right" size=5>'.number_format($total_tandan, 0 ,",", ".").'</td>
    <td style=bold align="right" size=5>'.number_format($total_tandan_mentah, 0 ,",", ".").'</td>
    <td style=bold align="right" size=5>'.number_format($total_bruto, 0 ,",", ".").'</td>
    <td style=bold align="right" size=5>'.number_format($total_tarra, 0 ,",", ".").'</td>
    <td style=bold align="right" size=5>'.number_format($total_netto, 0 ,",", ".").'</td>
	<td style=bold align="right" size=5>'.number_format($total_pot_wajib, 0 ,",", ".").'</td>
    <td style=bold align="right" size=5>'.number_format($total_pot_pasir, 0 ,",", ".").'</td>
    <td style=bold size=5 align="right">'.number_format($total_pot_air, 0 ,",", ".").'</td>
    <td style=bold size=5 align="right">'.number_format($total_pot_bjr, 0 ,",", ".").'</td>
    <td style=bold size=5 align="right">'.number_format($total_pot_dura, 0 ,",", ".").'</td>
    <td style=bold size=5 align="right">'.number_format($total_potongan, 0 ,",", ".").'</td>
    <td style=bold size=5 align="right">'.number_format($total_weight, 0 ,",", ".").'</td>
    <td style=bold></td>
  </tr>';
$html .= '</table>';
 //}
  
//}
//array_push($arr0, $dta->nama_suplier);
 
ob_end_clean();
if($export == 'excel'){
    $html .= '</table>';
    $html = str_replace('width=','.',$html);
    //echo $txt;
    echo $html;
}else{
    $p->htmltable($html);
   if($print == 'print'){
$p->output('Laporan Pembelian TBS Luar'.$date.'.pdf','D');
}else{
$p->output('Laporan Pembelian TBS Luar'.$date.'.pdf','I');
}
}
?>