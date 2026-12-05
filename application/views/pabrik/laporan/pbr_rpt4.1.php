<?php 
ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
$date =  date('d-m-Y');
if($export == 'excel'){
    header("Content-type: application/vdn-ms-excel");
    header("Content-Disposition: attachment; filename= permohonan pembayara tbs ".$date.".xls");
}else{
    global $txt;
    $print ="";
    $txt ='<table width=100% cellpadding=0 cellspacing=0>
            <tr>
        <td align=center size=21 border=0 height=3>Laporan Permohonan Pembayaran TBS</td>
      </tr>
            </table>';

    $p = new PDF();
    $p->setHeader($txt);
    $p->setFooter('');
    //$p->SetMargins(5,12,5,75);
    $p->SetMargins(5,12,5,15);
    $p->AddPage('L');
    $p->text(2,"",2,'C');
    $p->setType('pbr_rpt4.1');
}
//set table heading firman
$html ='<table width="100%" border="1" cellspacing="0" cellpadding="0">
  <tr bgcolor="#86DECF" repeat>
    <td width="1%"  align="center" valign="middle" size=8>No</td>
    <td   align="center" valign="middle" size=8>Nama Supplier</td>
	<td  align="center" valign="middle" size=8>Tonase</td>
    <td  align="center" valign="middle" size=8>Harga Dasar</td>
    <td  align="center" valign="middle" size=8>Subsidi</td>
    <td   align="center" valign="middle" size=8>Total</td>
    <td  align="center" valign="middle" size=8>Bongkar Muat</td>
    <td  align="center" valign="middle" size=8>PPH</td>
    <td align="center" valign="middle" size=8>Grand Total</td>

  </tr>
';
$i=1;
$arr=array();
foreach ($result as $row) {
    if(!in_array($row->no_inv, $arr)){
        $no_invFisrt=$row->no_inv;
        
        $html .="<tr>
                    <td style=bold>".$i."</td>
                    <td style=bold colspan=8>".$row->no_inv."</td>
                </tr>";
        $i++;
        $j=1;

        $tot_tonase=0;
        $tot_harga=0;
        $tot_subsidi=0;
        $tot_subtotal=0;
        $tot_bongkar_muat=0;
        $tot_pph_22=0;
        $tot_gt_harga=0;
        foreach ($result as $row2) {
            $no_invSecond = $row2->no_inv;
            $a=$no_invFisrt==$no_invSecond;
            if($a){
                $html .="<tr>
                    <td align=right>".$j."</td>
                    <td >".$row2->nama_suplier."</td>
                    <td align=right>".number_format($row2->tonase,'2',',','.')."</td>
                    <td align=right>".number_format($row2->total_harga,'2',',','.')."</td>
                    <td align=right>".number_format($row2->subsidi,'2',',','.')."</td>
                    <td align=right>".number_format($row2->subtotal,'2',',','.')."</td>
                    <td align=right>".number_format($row2->bongkar_muat,'2',',','.')."</td>
                    <td align=right>".number_format($row2->pph_22,'2',',','.')."</td>
                    <td align=right>".number_format($row2->gt_harga,'2',',','.')."</td>
                </tr>";
                  $tot_tonase += $row2->tonase;
                  $tot_harga +=$row2->total_harga;
                  $tot_subsidi +=$row2->subsidi;
                  $tot_subtotal +=$row2->subtotal;
                  $tot_bongkar_muat += $row2->bongkar_muat;
                  $tot_pph_22 += $row2->pph_22;
                  $tot_gt_harga +=$row2->gt_harga;
                $j++;
            }
        }
        $html .="<tr>
                    <td align=right style=bold colspan=2>Total</td>
                
                    <td style=bold align=right>".number_format($tot_tonase,'2',',','.')."</td>
                    <td style=bold align=right>".number_format($tot_harga,'2',',','.')."</td>
                    <td style=bold align=right>".number_format($tot_subsidi,'2',',','.')."</td>
                    <td style=bold align=right>".number_format($tot_subtotal,'2',',','.')."</td>
                    <td style=bold align=right>".number_format($tot_bongkar_muat,'2',',','.')."</td>
                    <td style=bold align=right>".number_format($tot_pph_22,'2',',','.')."</td>
                    <td style=bold align=right>".number_format( $tot_gt_harga,'2',',','.')."</td>
                </tr>";
        array_push($arr, $row->no_inv);
    }
}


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