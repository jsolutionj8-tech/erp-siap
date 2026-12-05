<?php 
ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();
$txt ='<table width=100% cellpadding=0 cellspacing=0>
		<tr>
    <td align=center size=21 border=0 height=7>Laporan Rekap Permohonan Dana Pembebasan Lahan</td>
  </tr>
		</table>';

$p->setHeader($txt);
$p->setFooter(''); 
//$p->SetMargins(5,12,5,75);
$p->SetMargins(5,12,5,20);
$p->AddPage('L');
$p->text(2,"",2,'C');
$p->setType('RPT_DPL1.1');
$totA=0;
$totB=0;
//set table heading firman
$html ='<table width=100% border=1 cellspacing=0 cellpadding=0>
  <tr bgcolor="#86DECF">
    <td width=2 align=center>No</td>
    <td width="170%">NoReg</td>
    <td width="28%">Tanggal</td>
    <td width="19%">Total LP</td>
    <td width="20%">Total GRL</td>
  </tr>';
$i=0;
$arr0 = array();
foreach ($first_level as $row) {
    $i++;
	 if (!in_array($row->kode_pt, $arr0)) {
      $html .='<tr>
        <td colspan=5 border=1 style=bold>Kebun : '.$row->nama_pt.'</td>
      </tr>
      <tr>
        <td border=1 width=1 align=center>'.$i.'</td>
        <td border=1>'.$row->noreg.'</td>
        <td border=1>'.$row->tgl.'</td>
        <td border=1>'.$row->tot_lp.'</td>
        <td border=1>'.number_format($row->tot_grl,2 ,",", ".").'</td>
      </tr>';
   }else{
      $html .='
      <tr>
        <td border=1 width=1 align=center>'.$i.'</td>
        <td border=1>'.$row->noreg.'</td>
        <td border=1>'.$row->tgl.'</td>
        <td border=1>'.$row->tot_lp.'</td>
        <td border=1>'.number_format($row->tot_grl,2 ,",", ".").'</td>
      </tr>';
   }
   array_push($arr0, $row->kode_pt); 
  $totA +=$row->tot_lp;
  $totB +=$row->tot_grl;
}
$html .='<tr>
    <td colspan=3 align=right size=9 style=bold>Total : </td>
    <td size=9 style=bold>'.number_format($totA, 2 ,",", ".").'</td>
    <td size=9 style=bold>'.number_format($totB, 2 ,",", ".").'</td>
  </tr>';
$html .= '</table>';
$p->htmltable($html);
//ob_end_clean();
$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan Rekap DPL'.$date.'.pdf','D');
}else{
$p->output('Laporan Rekap DPL'.$date.'.pdf','I');
}
?>