<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION
if ($export == 'excel'){
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=Laporan.xls");
}else{
    $p = new PDF();
    // Insert a dynamic image from a URL

    //set header


    $txt = '<table width="100%" align=center>
                <tr>
                    <td align=center  size=22 border=0>Daftar Rekap Benefit</td>
                <tr>
            </table>
            <table width="100%">
            <tr><td></td></tr>
            </table>';


    $p->setHeader($txt);
    $p->setFooter('');   
    $p->SetMargins(5,12,5,15);
    $p->AddPage('P');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');
    //
    $p->setType('Pay_master2.1');
}
//set table heading
$html = '
    
    <table width="100%">                           
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>No.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=155>Kode Benefit.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>Jumlah</td>
        </tr>';

$html .= '';
$i= 0;
foreach ($result as $row) {
    $i++;

    $html .="<tr>
                <td border=1 size=7 align=right>".$i."</td>
                <td border=1 size=7 align=left>".$row->kode_benefit." - ".$row->nama_benefit."</td>
                <td border=1 size=7 align=right>".$row->count."</td>
            </tr>                   
            ";
}  

if ($export == 'excel'){
    $html = str_replace('width=', '.', $html);
    echo $html;
}else{
    $p->htmltable($html);
    $date =  date('H:i');
    if($print == 'print'){
    $p->output('Laporan Rekap Benefit'.$date.'.pdf','D');
    }else{
    $p->output('Laporan Rekap Benefit'.$date.'.pdf','I');
    }
}
?>