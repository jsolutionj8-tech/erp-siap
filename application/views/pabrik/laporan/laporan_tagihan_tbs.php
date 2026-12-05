<?php 
ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
if($optionLokasi == '1'){
    $judul = 'Laporan Penerimaan TBS External';
}else if($optionLokasi == '2'){
    $judul = 'Laporan Penerimaan TBS Internal';
}else{
    $judul = 'Laporan Penerimaan TBS External & Internal';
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
$p->setType('RPT_TBS2.2');
}
$totA=0;
$totB=0;
//set table heading firman
$html ='<table width="100%" border="1" cellspacing="0" cellpadding="0">
  <tr bgcolor="#86DECF" repeat>
    <td rowspan="2">No</td>
	<td  rowspan="2" align="center" valign="middle" size=7>tanggal</td>
    <td  rowspan="2" align="center" valign="middle" size=7>No. Tiket</td>
    <td  rowspan="2" align="center" valign="middle" size=7>Jumlah Tandan</td>
    <td  rowspan="2" align="center" valign="middle" size=7>BJR</td>
    <td colspan="3" align="center" valign="middle" size=7>Timbangan PKS</td>
    <td  rowspan="2" align="center" valign="middle" size=7>Potongan</td>
    <td  rowspan="2" align="center" valign="middle" size=7>Tonase yg di byr</td>
    <td  rowspan="2" align="center" valign="middle" size=7>Harga Satuan</td>
	<td  rowspan="2" align="center" valign="middle" size=7>Total Harga Satuan</td>
	<td  rowspan="2" align="center" valign="middle" size=7>S. Ongks angkut</td>
	<td  rowspan="2" align="center" valign="middle" size=7>Total S. Ongks angkut</td>
    
    <td width="9%" rowspan="2" align="center" valign="middle" size=7>Jumlah (Rp)</td>
  </tr>
   <tr bgcolor="#86DECF" repeat>
   	<td align="center" size=7>Bruto</td>
    <td align="center" size=7>Tarra</td>
    <td align="center" size=7>Netto</td>
   </tr>';
   $xx=1;
  $arr0=array();
foreach ($keduax as $dta) {
  if(!in_array(trim($dta->spb_supplier),$arr0)){
    array_push($arr0, trim($dta->spb_supplier));
    $i= 1;
  $html .='<tr bgcolor="#cccccc">
   			<td colspan="20" align="left" size=7 style=bold>Supplier : '.$dta->nama_suplier.'</td>
  </tr>';
$i=0;
$total_bruto=0;$total_tarra=0;$total_netto=0;$total_potongan=0;$total_weight=0;
$total_tandan=0;$grand_total=0;
foreach ($keduax as $row) {
	  $firstkodept = $dta->kode_pt;
      $secondkodept = $row->kode_pt;
      $firstks = $dta->spb_supplier;
      $secondks = $row->spb_supplier;
	  if(trim($firstks) == trim($secondks) && trim($firstkodept)==trim($secondkodept)){  
	             if($row->harga_adj !=""){
                    $harga_satuan = $this->tool_model->getAmount($row->harga_adj);
                }else{
                    $harga_satuan = $this->tool_model->getAmount($row->harga);
                }
            //$harga_satuan=$this->tool_model->getAmount($row->harga);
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
            $i++;
        	 
            $html .='<tr>
        	<td>'.$i.'</td>
            <td size=5>'.$row->tgl.'</td>
        	<td size=5>'.$row->notiket.'</td>
            <td size=5 align="right">'.$row->jml_tandan.'</td>
            <td size=5 align="right">'.$bjr.'</td>
            <td size=5 align="right">'.number_format($row->bruto, 2 ,",", ".").'</td>
            <td size=5 align="right">'.number_format($row->tarra, 2 ,",", ".").'</td>
            <td size=5 align="right">'.number_format($row->netto, 2 ,",", ".").'</td>
            <td size=5 align="right">'.number_format($row->potongan, 2 ,",", ".").'</td>
            <td size=5 align="right">'.number_format($row->tot_weight, 2 ,",", ".").'</td>
            <td size=5 align="right">'.number_format($harga_satuan, 2 ,",", ".").'</td>
        	<td size=5 align="right">'.number_format($jumlah, 2 ,",", ".").'</td>
            <td size=5 align="right">'.number_format($row->subsidi_harga, 2 ,",", ".").'</td>
        	<td size=5 align="right">'.number_format($subsidi, 2 ,",", ".").'</td>
        	<td size=5 align="right">'.number_format($subtot_jml, 2 ,",", ".").'</td>
          </tr>';
        	}
		}

$html .='<tr>
    <td colspan="3" align="right" style=bold size=5>Total</td>
	<td style=bold align="right" size=7>'.number_format($total_tandan, 2 ,",", ".").'</td>
    <td style=bold align="right" size=5></td>
    <td style=bold align="right" size=5>'.number_format($total_bruto, 2 ,",", ".").'</td>
    <td style=bold align="right" size=5>'.number_format($total_tarra, 2 ,",", ".").'</td>
    <td style=bold align="right" size=5>'.number_format($total_netto, 2 ,",", ".").'</td>
    <td style=bold size=5 align="right">'.number_format($total_potongan, 2 ,",", ".").'</td>
    <td style=bold size=5 align="right">'.number_format($total_weight, 2 ,",", ".").'</td>
    <td style=bold align="right" size=7></td>
	<td style=bold align="right" size=5></td>
	<td style=bold align="right" size=5></td>
	<td style=bold align="right" size=5></td>
    <td style=bold align="right" size=5>'.number_format($grand_total, 2 ,",", ".").'</td>

  </tr>';
  //$ppn = $grand_total * 0.1;
	
  	$gr_total_tandan += $total_tandan;
	$gr_total_bruto +=$total_bruto;
	$gr_total_tarra +=$total_tarra;
	$gr_total_netto +=$total_netto;
	$gr_total_potongan +=$total_potongan;
	$gr_total_weight +=$total_weight;
	$gr_grand_total +=$grand_total;

  //$total_after_ppn = $grand_total + $ppn;
      }
  }
  if(!($export == 'excel')){
    $html .= '</table>';
}
  $html .='<tr>
    <td colspan="3" align="right" style=bold size=5> Grand Total</td>
  <td style=bold align="right" size=5>'.number_format($gr_total_tandan, 2 ,",", ".").'</td>
    <td style=bold align="right" size=5></td>
    <td style=bold align="right" size=5>'.number_format($gr_total_bruto, 2 ,",", ".").'</td>
    <td style=bold align="right" size=5>'.number_format($gr_total_tarra, 2 ,",", ".").'</td>
    <td style=bold align="right" size=5>'.number_format($gr_total_netto, 2 ,",", ".").'</td>
    <td style=bold size=5 align="right">'.number_format($gr_total_potongan, 2 ,",", ".").'</td>
    <td style=bold size=5 align="right">'.number_format($gr_total_weight, 2 ,",", ".").'</td>
    <td style=bold align="right" size=5></td>
  <td style=bold align="right" size=5></td>
  <td style=bold align="right" size=5></td>
  <td style=bold align="right" size=5></td>
    <td style=bold align="right" size=5>'.number_format($gr_grand_total, 2 ,",", ".").'</td>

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