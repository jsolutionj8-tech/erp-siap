<?php 
ini_set('memory_limit', '-1');
ini_set('max_execution_time', 0);
//require_once(basu_url()'lib/pdf2.inc.php');
if ($export == 'excel'){
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=laporan rekap Invoice.xls");
}else{
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();
// Insert a dynamic image from a URL
//set header
$txt = '<table width="100%" align=center>
            <tr>
                <td colspan=5 align=center  size=26 border=0>'.$judul.'</td>
            <tr>
            <tr>
                <td colspan=5 align=center  size=10 border=0>&nbsp;</td>
            <tr>
        </table>';
//set footer
$p->setType("sal_rpt4.1"); 
$p->setFooter("");   
$p->setHeader($txt);
$p->SetMargins(5,12,5,15);
$p->AddPage('P');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
}

//set table heading
$html = '
    <table width="100%"  >                           
        <tr repeat >
            <td height=9 border=1 valign=middle align=center bgcolor="#86decf" size=9 width=2>No.</td>
            <td border=1 valign=middle align=center bgcolor="#86decf" size=9 width=30>No. Invoice</td>
            <td border=1 valign=middle align=center bgcolor="#86decf" size=9 width=20>Tanggal</td>
            <td border=1  valign=middle align=center bgcolor="#86decf" align=center size=9 width=20 >Status Bayar</td>
            <td valign=middle align=center border=1 bgcolor="#86decf" size=9 >Keterangan </td>
            <td align=center border=1 bgcolor="#86decf" valign="middle" size=9 width=40>Total</td>
        </tr>
        ';
$i=1;
$total=0;
foreach ($firstlevel as $row){
    $total +=  $row->total;
    if ($row->status_bayar == '1'){
        $status = 'BELUM';
    }else{
        $status = 'SUDAH';
    }
    $html .="<tr>
                <td border=1 size=7 align=right valign=middle height=7>".$i."</td>
                <td border=1 align=center size=7 valign=middle>".$row->no_inv."</td>
                <td border=1 align=center size=7 valign=middle>".$row->tgl_inv."</td>
                <td border=1 align=left size=7 valign=middle>".$status."</td>
                <td border=1 align=left size=7 valign=middle>".$row->keterangan."</td>
                <td border=1 align=right size=7 valign=middle>".number_format($row->total, 0, ",", ".")."</td>
            </tr>";
    $i++;        
}
  $html .="<tr>
                <td border=1 size=9 align=right colspan=5 style=bold valign=middle height=7>TOTAL</td>
                <td border=1 align=right size=9 style=bold valign=middle>".number_format($total, 0, ",", ".")."</td>
            </tr>";
$html .="</table>";
if ($export == 'excel'){
    $html = str_replace('width=', '.', $html);
    echo $html;
}else{
    $p->htmltable($html);
    $date =  date('H:i');
    if($print == 'print'){
    $p->output('Laporan rekap Invoice'.$date.'.pdf','D');
    }else{
    $p->output('Laporan rekap Invoice'.$date.'.pdf','I');
    }
}
?>