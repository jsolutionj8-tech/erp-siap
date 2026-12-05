<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$date =  date('H:i');
##PARAM VALIDATION

$is_images = '';
$txt = '<table width="100%" border=0>
            <tr>         
                <td align=center  colspan=2 size=21 border=0 height=7 >Rekap Slip Permintaan Barang (SPB)</td>
            </tr> 
            <tr>
                <td width=25 >&nbsp;</td>
                <td border=0 valign=top align=left size=9>'.$site_name['nama_pt'].'</td>
            </tr>    
        </table>';

$txt2 ='';
if($export == 'excel'){
    header("Content-type: application/vdn-ms-excel");
    header("Content-Disposition: attachment; filename=Laporan Rakap SPB ".$date.".xls");
}else{
    $p = new PDF();
    $print ="";
    $p->setHeader($txt);
    $p->setFooter($txt2);   
    $p->SetMargins(5,12,5,15);
    $p->AddPage('P');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');
    $p->setType('Inv_rep5.1');
}


//set table heading
$html = '
    <table width="100%" border=1 >                           
        <tr repeat>
            <td rowspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=5>No.</td>
            <td colspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=60>Slip Permintaan Barang</td>
            <td rowspan=2  valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=60>Keterangan</td>
            <td rowspan=2  valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=40>Total</td>
        </tr>
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=40>Nomor </td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>TGL</td>
        </tr>';
if(!($export == 'excel')){
    $html .= '</table>';
}
$i= 0;
$arr = array();
foreach ($result as $row) {
    if(!in_array($row->no_fpb,$arr)){
        array_push($arr, $row->no_fpb);
         $i++;
        $jenis = '';
        $html .="<tr>
                    <td border=1 align=right size=7>".$i."</td>
                    <td border=1 align=center size=7>".$row->no_fpb."</td>
                    <td border=1 align=center size=7>".$row->tgl_fpb."</td>
                    <td border=1 align=center size=7>".$row->keterangan."</td>
                    <td border=1 align=right size=7>".number_format($row->total, 0 ,",", ".")."</td>
                </tr>";
    }
   
}


if($export == 'excel'){
    $html .="</table>";
    $html = str_replace('width=','.',$html);
    echo $txt;
    echo $html;
}else{
    $p->htmltable($html);
    if($print == 'print'){
    $p->output('Laporan Rekap SPB'.$date.'.pdf','D');
    }else{
    $p->output('Laporan Rekap SPB'.$date.'.pdf','I');
    }
}

?>