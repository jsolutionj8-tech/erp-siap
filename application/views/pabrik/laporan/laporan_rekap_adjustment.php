<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
$date =  date('d-m-Y');
$judul = 'Laporan Adjustment';
        if($export == 'excel'){
    header("Content-type: application/vdn-ms-excel");
    header("Content-Disposition: attachment; filename= ".$judul." ".$date.".xls");
}else{
global $txt;
$print ="";
##PARAM VALIDATION



$is_images = '';
if ($first_level[0]->flag == 2) {
   $is_images = '<img align=left src="./img/key_report.jpg" width=35 height=35>';
}
$txt ='<table width="100%" border="0" cellpadding="0" cellspacing="0">
		<tr>
    <td align="center" size=21 border=0 height=7>'.$judul.'</td>
  </tr>
		</table>';

$txt .= '<table width=40% border="0" cellspacing="0" cellpadding="0">
  
  <tr>
    <td width=35 size=8>Nama PT/Site</td>
    <td width=0>:</td>
    <td width=105 size=8>'.$first_level[0]->kode_pt.'&nbsp; &nbsp;&nbsp;=>&nbsp;&nbsp; '.$first_level[0]->nama_pt.'</td>
	<td width=110 align=right>'.$is_images.'</td>
  </tr>
  <tr>
    <td width=25 size=8>Nomor Register</td>
    <td width=0>:</td>
    <td width=5 size=8>'.$first_level[0]->noadjust.'</td>
	
  </tr>
  <tr>
    <td width=25 size=8>Tgl Permohonan</td>
    <td width=0>:</td>
    <td width=5 size=8>'.$first_level[0]->tgl.'</td>
  </tr>
   <tr>
    <td width=25 size=8>Periode</td>
    <td width=0>:</td>
    <td width=5 size=8>'.$first_level[0]->tgl_awal.' s/d '.$first_level[0]->tgl_akhir.'</td>
  </tr>
  
</table>';
$p = new PDF();
$p->setHeader($txt);
$p->setFooter(''); 
$p->SetMargins(5,12,5,15);
$p->AddPage('L');
$p->text(2,"",2,'C');
$p->setType('RPT_ADJ1.1');
}
//set table heading firman
$html = '
    <table width="100%" border="1" cellspacing="0" cellpadding="0">
   <tr repeat>
    <td rowspan="2" align="center" valign="middle" size=8 bgcolor="#86DECF">Suplier</td>
    <td rowspan="2" align="center" valign="middle" size=8 bgcolor="#86DECF">Qty</td>
    <td colspan="6" align="center" size=8 bgcolor="#86DECF">Sebelum Adjustment</td>
    <td colspan="6" align="center" size=8 bgcolor="#86DECF">Setelah Adjustment</td>
    <td rowspan="2" size=7 align=center valign="middle" bgcolor="#86DECF">Grand Total<</td>
  </tr>
  <tr repeat>
    <td size=7 align=center bgcolor="#86DECF">Harga</td>
    <td size=7 align=center bgcolor="#86DECF">Subsidi</td>
    <td size=7 align=center bgcolor="#86DECF">Total</td>
    <td size=7 align=center bgcolor="#86DECF">Bongkar Muat</td>
    <td size=7 align=center bgcolor="#86DECF">PPH</td>
    <td size=7 align=center bgcolor="#86DECF">Subtotal</td>
    <td size=7 align=center bgcolor="#86DECF">Harga Adj</td>
    <td size=7 align=center bgcolor="#86DECF">Subsidi Adj</td>
    <td size=7 align=center bgcolor="#86DECF">Total</td>
    <td size=7 align=center bgcolor="#86DECF">Bongkar Muat</td>
    <td size=7 align=center bgcolor="#86DECF">PPH</td>
    <td size=7 align=center bgcolor="#86DECF">Subtotal</td>
  </tr>';
$no= 0;
$tot_qty=0;$tot_harga=0;$tot_subsidi=0;$tot_nya=0;$tot_bmuat=0;$tot_pph=0;$tot_subtotal=0;$tot_harga_adj=0;$tot_sub_adj=0;$tot_adjnya=0;$tot_bmuat_adj =0;$tot_pph_adj=0;$tot_subtot_adj=0;$tot_grand=0;
foreach ($second_level as $row) {
    $no++;
    $harganya = $row->harga * $row->qty;
    $subsidinya = $row->subsidi * $row->qty;
    $totalnya = $harganya + $subsidinya;

    $html .="<tr>
    
    <td size=7><strong>".$row->nama_suplier."</strong><br>
    norek : ".$row->no_rek."<br>
    a.n : ".$row->nama_rek."<br>
    subsidi : Rp. ".$row->subsidi."<br>
    Harga : Rp. ".$row->harga."
    </td>
    <td align=right size=6>".number_format($row->qty,2 ,",",".")."</td>
    <td align=right size=6>".number_format($harganya,0,"",".")."</td>
    <td align=right size=6>".number_format($subsidinya,0,"",".")."</td>
    <td align=right size=6>".number_format($totalnya,2,",",".")."</td>
    <td align=right size=6>".number_format($row->bmuat,2,",",".")."</td>
    <td align=right size=6>".number_format($row->pph,2,",",".")."</td>
    <td align=right size=6>".number_format($row->subtotal,2,",",".")."</td>
    <td align=right size=6>".number_format($row->adj_harga,0,",",".")."</td>
    <td align=right size=6>".number_format($row->adj_subsidi,0,",",".")."</td>
    <td align=right size=6>".number_format($row->total_adj,2,",",".")."</td>
    <td align=right size=6>".number_format($row->bmuat_adj,0,",",".")."</td>
    <td align=right size=6>".number_format($row->pph_adj,2,",",".")."</td>
    <td align=right size=6>".number_format($row->subtotal_adj,2,",",".")."</td>
    <td align=right size=6>".number_format($row->grand_total,2,",",".")."</td>
  </tr>
";
$tot_qty        += $row->qty;
$tot_harga      += $harganya;
$tot_subsidi    += $subsidinya;
$tot_nya        += $totalnya;
$tot_bmuat      += $row->bMuat; 
$tot_pph        += $row->pph;
$tot_subtotal   += $row->subtotal;
$tot_harga_adj  += $row->harga_adj;
$tot_sub_adj    += $row->subsidi_adj;
$tot_adjnya     += $row->total_adj;
$tot_bmuat_adj  += $row->bMuat_adj;
$tot_pph_adj    += $row->pph_adj;
$tot_subtot_adj += $row->subtotal_adj;
$tot_grand      += $row->grand_total;
}
    
  if(!($export == 'excel')){
    $html .= '</table>';
} 
$html .='<tr>
    <td size=6 style=bold>Total</td>
    <td size=6 style=bold>'.number_format($tot_qty,2,",",".").'</td>
    <td size=6 style=bold>'.number_format($tot_harga,0,",",".").'</td>
    <td size=6 style=bold>'.number_format($tot_subsidi,0,",",".").'</td>
    <td size=6 style=bold>'.number_format($tot_nya,2,",",".").'</td>
    <td size=6 style=bold>'.number_format($tot_bmuat,2,",",".").'</td>
    <td size=6 style=bold>'.number_format($tot_pph,2,",",".").'</td>
    <td size=6 style=bold>'.number_format($tot_subtotal,2,",",".").'</td>
    <td size=6 style=bold>&nbsp;</td>
    <td size=6 style=bold>&nbsp;</td>
    <td size=6 style=bold>'.number_format($tot_adjnya,2,",",".").'</td>
    <td size=6 style=bold>'.number_format($tot_bmuat_adj,2,",",".").'</td>
    <td size=6 style=bold>'.number_format($tot_pph_adj,2,",",".").'</td>
    <td size=6 style=bold>'.number_format($tot_subtot_adj,2,",",".").'</td>
    <td size=6 style=bold>'.number_format($tot_grand,2,",",".").'</td>
    
  </tr>';
$html .="</table>";
ob_end_clean();
//$html .= '';
if($export == 'excel'){
    $html .= '</table>';
    $html = str_replace('width=','.',$html);
    //echo $txt;
    echo $html;
}else{
$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Cetak Adjustment'.$date.'.pdf','D');
}else{
$p->output('Cetak Adjustment'.$date.'.pdf','I');
}
}
?>