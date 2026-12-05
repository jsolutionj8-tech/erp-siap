<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
$rh = '';
##PARAM VALIDATION

$p = new PDF();
// Insert a dynamic image from a URL

$txt = '<table width="100%" align=center>
            <tr>
                <td align=center  size=24 border=0>Rekap Purchase Order</td>
            <tr>
            <tr>
                <td align=left  size=18 border=0></td>
            <tr>
        </table>

      ';

if($export == 'excel'){
    header("Content-type: application/vdn-ms-excel");
    header("Content-Disposition: attachment; filename=Laporan Empty.xls");
}else{
    $p->setHeader($txt);
    $p->setFooter(''); 
    $p->SetMargins(5,12,5,15);
    $p->AddPage('L');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');
    $p->setType('Inv_rpt2.1');
    $rh='height=7 ';
}


$html = '
        <table width="100%"  border=1>                           
            <tr repeat >
                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=7 width=5>No</td>
                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=7 >No.Purchase Request</td>
                <td colspan=3 border=1 valign=middle align=center bgcolor="#86decf" size=7 >Purchase Order (PO)</td>
                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=7 width=50>Nama Kontraktor</td>
                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=7 >Uang</td>
                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=7  >PPN</td>
                <td colspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=7 >Nilai</td>
                <td border=1101 valign=middle align=center bgcolor="#86decf" size=7 >Sisa</td>
            </tr>
            <tr repeat>
                <td border=1 valign=middle align=center bgcolor="#86decf" size=7 >Nomor</td>
                <td border=1 valign=middle align=center bgcolor="#86decf" size=7 >ID</td>
                <td border=1 valign=middle align=center bgcolor="#86decf" size=7 >Tgl</td>
                <td border=1 valign=middle align=center bgcolor="#86decf" size=7 >PO</td>
                <td border=1 valign=middle align=center bgcolor="#86decf" size=7 >Realisasi</td>
                <td border=0111 valign=middle align=center bgcolor="#86decf" size=7 >Rupiah</td>
            </tr>
            
        ';
        if(!($export == 'excel')){$html .='</table>';}

$i=1;        
$harga=0;
$tot_realiasi=0;

foreach ($firstlevel as $row){
    
    if ($row->status_ppn == 1){
        $status = "YA";
        $ppn = floatval($row->realisasi) * 0.1;
        $realisasi = floatval($row->realisasi) + $ppn;

    }else{
        $status="TIDAK";
        $realisasi = floatval($row->realisasi);
    }
    $sisa = floatval($row->total_harga) - floatval($realisasi);
    $harga +=floatval($row->total_harga);
    $tot_realiasi +=floatval($realisasi);
    $ex = explode('-', $row->no_po);
    $id =$ex[2];
    $html .='<tr>
                <td border=1 size=7 '.$rh.' align=right>'.$i.'</td>
                <td border=1 size=7 '.$rh.' align=center>'.$row->no_pr.'</td>
                <td border=1 size=7 '.$rh.' align=center>'.$row->no_po.'</td>
                <td border=1 size=7 '.$rh.' align=center>'.$id.'</td>
                <td border=1 size=7 '.$rh.' align=center>'.$row->tanggal_po.'</td>
                <td border=1 size=7 '.$rh.' align=left>'.$row->nama_suplier.'</td>
                <td border=1 size=7 '.$rh.' align=center>'.$row->mata_uang.'</td>
                <td border=1 size=7 '.$rh.' align=center>'.$status.'</td>
                <td border=1 size=7 '.$rh.' align=right style=bold>'.number_format($row->total_harga,0,',','.').'</td>
                <td border=1 size=7 '.$rh.' align=right style=bold>'.number_format($realisasi,0,',','.').'</td>
                <td border=1 size=7 '.$rh.' align=right style=bold>'.number_format($sisa,0,',','.').'</td>
          </tr>';
    $i++;      
}

$total_sisa = $harga - $tot_realiasi;
$html .='<tr>
                <td border=1 size=8 '.$rh.' colspan=8 style=bold align=right>Total</td>
                <td border=1 size=8 '.$rh.' align=right style=bold>'.number_format($harga,0,',','.').'</td>
                <td border=1 size=8 '.$rh.' align=right style=bold>'.number_format($tot_realiasi,0,',','.').'</td>
                <td border=1 size=8 '.$rh.' align=right style=bold>'.number_format($total_sisa,0,',','.').'</td>
          </tr>';


if($export == 'excel'){
    $html .= '</table>';
    $html = str_replace("width=",".",$html);
    echo $html;
}else{
    $p->htmltable($html);

    $date =  date('H:i');
    if($print == 'print'){
    $p->output('laporan empty'.$date.'.pdf','D');
    }else{
    $p->output('laporan empty'.$date.'.pdf','I');
    }  
}

?>