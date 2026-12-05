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
    <td align=center size=21 border=0 height=7>Laporan Pinjaman Solar</td>
  </tr>
    </table>';

$p->setHeader($txt);
$p->setFooter(''); 
//$p->SetMargins(5,12,5,75);
$p->SetMargins(5,12,5,20);
$p->AddPage('L');
$p->text(2,"",2,'C');
$p->setType('RPT_SLR2.1');

//set table heading firman

$html ='<table width=100% border=1>                           
  <tr repeat>
  	<td width=2 bgcolor="#86DECF" size=9 style=bold align=center>No</td>
    <td bgcolor="#86DECF" size=9 style=bold align=center>Kontraktor</td>
    <td bgcolor="#86DECF" size=9 style=bold align=center>Tanggal</td>
    <td bgcolor="#86DECF" size=9 style=bold align=center>Keterangan</td>
    <td bgcolor="#86DECF" size=9 style=bold align=center>Pinjaman</td>
    <td bgcolor="#86DECF" size=9 style=bold align=center>Realisasi</td>
  </tr>';
  
  $xx=1;
  $arr0=array();
foreach ($firstlevel as $dta) {
    $i= 1;
     $first_kont = TRIM($dta->kode_kontraktor);
     $first_pt = TRIM($dta->kode_pt);
    $html .='<tr >
			<td>&nbsp;</td>
                  <td colspan="5" align=left border=1 size=9 style=bold>'.$dta->nama_kontraktor.'</td>
             </tr>
             ';
    
    $arr1= array();
    foreach ($secondlevel as $row1) {
      $second_kont = TRIM($row1->kode_kontraktor);
      $second_pt = TRIM($row1->kode_pt);

      if(($first_kont==$second_kont) && ($first_pt==$second_pt)){
            if($row1->tipe == '1'){
              $pinj = number_format($row1->realisasia, 2 ,",", ".");
              $realis = '0';
			  $tot_pinjaman += $row1->realisasia;
            }elseif($row1->tipe == '2'){
              $realis = number_format($row1->realisasia, 2 ,",", "."); 
              $pinj = '0';
			  $tot_realis += $row1->realisasia;
            }

        $html .='<tr>
                       <td align=center>'.$xx.'</td>
                       <td>'.$row1->no_trx.'</td>
                       <td>'.$row1->tgl.'</td>
                       <td>'.$row1->ket.'</td>
                       <td align=right>'.$pinj.'</td>
                       <td align=right>'.$realis.'</td>
             </tr>';
             $xx++;	
       }
        
     }
}
   $saldo = $tot_pinjaman - $tot_realis;
    $html .='<tr style=bold >
          <td colspan="4" align="right">Total</td>
		<td align=right style=bold>'.number_format($tot_pinjaman, 2 ,",", ".").'</td>
		<td align=right style=bold>'.number_format($tot_realis, 2 ,",", ".").'</td>
        </tr>
		<tr>
    <td colspan="4" align="right">Saldo</td>
    <td colspan="2" align="right" style=bold>'.number_format($saldo, 2 ,",", ".").'</td>
  </tr>';
    $html .="</table>";

    $html .= '';
      
    
$p->htmltable($html);
//ob_end_clean();
$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan Detail DPL'.$date.'.pdf','D');
}else{
$p->output('Laporan Detail DPL'.$date.'.pdf','I');
}
?>