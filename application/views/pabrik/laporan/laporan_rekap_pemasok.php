<?php 
ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
$judul = 'Rekap Tonase dan Rupiah Pemasok TBS';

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
    <td align=center size=9 border=0 height=3>Periode '.($date1 == $date2 ? $date1 : $date1.' s/d '.$date2).'</td>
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
	  <td align="center" valign="middle" size=8>Nama Supplier</td>
	  <td align="right" valign="middle" width="23px" size=8>Berat(Kg)</td>
    <td align="right" valign="middle" width="30px" size=8>Harga Dasar(Rp)</td>
    <td align="right" valign="middle" width="28px" size=8>Subsidi(Rp)</td>
    <td align="right" valign="middle" width="32px" size=8>Total(Rp)</td>
    <td align="right" valign="middle" width="28px" size=8>Bongkar Muat(Rp)</td>
    <td align="right" valign="middle" width="30px" size=8>PPH 22(Rp)</td>
    <td align="right" valign="middle" width="32px" size=8>Grand Total (Rp)</td>
  </tr>';
$i=0;
$tot_tonase=0;$tot_rupiah=0;$tot_instansif=0;$tot_subsidi=0;$tot_pph;$grand_total=0;$tot_per_suplier=0;
foreach ($results as $row) {
  $i++;

	  $sub_total= $row->harga + $row->subsidi;
    $total = $sub_total - $row->bongkar_muat;
    $pph = $total * 0.0025;
    if($row->nomor_npwp == '') {
       $pph = $total * 0.005;
    }
    $gtotal = $total - $pph;

    $tot_tonase  += $row->tonase;
    $tot_rupiah  += $row->harga;;
    $tot_subsidi += $row->subsidi;
    $tot_per_suplier += $sub_total;
    $tot_bongkar_muat += $row->bongkar_muat;
    $tot_pph += $pph;
    $grand_total += $gtotal;

    $html .='<tr>
    <td size=8>'.'Supplier : '.$row->nama_suplier.'<br>'.
                 'Pembayaran TBS periode '.($date1 == $date2 ? $date1 : $date1.' s/d '.$date2).'<br>'.
                 'Atas Nama : '.$row->nama_rek.'<br>'.
                 'No Rekening : '.$row->no_rek.'<br>'.
                 'Harga Satuan : @ Rp.'.number_format($row->harga_satuan, 0 ,",", ".").'<br>'.
                 'Subsidi : @ Rp.'.number_format($row->subsidi_satuan, 0 ,",", ".").'

    </td>
	  <td size=8 valign="top" align="right">'.number_format($row->tonase, 2 ,",", ".").'</td>
    <td size=8 valign="top" align="right">'.number_format($row->harga, 0 ,",", ".").'</td>
    <td size=8 valign="top" align="right">'.number_format($row->subsidi, 0 ,",", ".").'</td>
    <td size=8 valign="top" style=bold align="right">'.number_format($sub_total, 0 ,",", ".").'</td>
    <td size=8 valign="top" align="right">'.number_format($row->bongkar_muat, 0 ,",", ".").'</td>
    <td size=8 valign="top" align="right">'.number_format($pph, 0 ,",", ".").'</td>
    <td size=8 valign="top" align="right">'.number_format($gtotal, 0 ,",", ".").'</td>
  </tr>';

}
if(!($export == 'excel')){
    $html .= '</table>';
}

$html .='<tr>
          <td align="center" size=8>Total</td>
      	  <td align="right" size=8>'.number_format($tot_tonase, 2 ,",", ".").'</td>
          <td align="right" size=8>'.number_format($tot_rupiah, 0 ,",", ".").'</td>
          <td align="right" size=8>'.number_format($tot_subsidi, 0 ,",", ".").'</td>
          <td style=bold size=8 align="right">'.number_format($tot_per_suplier, 0 ,",", ".").'</td>
          <td align="right" size=8>&nbsp;</td>
          <td align="right" size=8>&nbsp;</td>
          <td align="right" size=8>&nbsp;</td>
        </tr>
        <tr>
          <td align="center" size=8>Bongkar Muat</td>
          <td align="right" size=8>&nbsp;</td>
          <td align="right" size=8>&nbsp;</td>
          <td align="right" size=8>&nbsp;</td>
          <td align="right" size=8>&nbsp;</td>
          <td style=bold align="right" size=8>'.number_format($tot_bongkar_muat, 0 ,",", ".").'</td>
          <td align="right" size=8>&nbsp;</td>
          <td align="right" size=8>&nbsp;</td>
        </tr>
        <tr>
          <td align="center" size=8>PPH 22</td>
          <td align="right" size=8>&nbsp;</td>
          <td align="right" size=8>&nbsp;</td>
          <td align="right" size=8>&nbsp;</td>
          <td align="right" size=8>&nbsp;</td>
          <td align="right" size=8>&nbsp;</td>
          <td style=bold align="right" size=8>'.number_format($tot_pph, 0 ,",", ".").'</td>
          <td align="right" size=8>&nbsp;</td>
        </tr>
        <tr>
          <td style=bold align="center" size=8>Grand Total</td>
          <td align="right" size=8>&nbsp;</td>
          <td align="right" size=8>&nbsp;</td>
          <td align="right" size=8>&nbsp;</td>
          <td align="right" size=8>&nbsp;</td>
          <td align="right" size=8>&nbsp;</td>
          <td align="right" size=8>&nbsp;</td>
          <td style=bold align="right" size=8>'.number_format($grand_total, 0 ,",", ".").'</td>
        </tr>';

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