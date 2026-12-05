<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$date =  date('H:i');
##PARAM VALIDATION


// Insert a dynamic image from a URL

$txt = '<table width="100%" align=center>
            <tr>
                <td align=center  size=24 border=0>Rekap Slip Keluar Barang (SKB)</td>
            <tr>
            <tr>
                <td align=left  size=18 border=0></td>
            <tr>
        </table>

      ';
if($export == 'excel'){
    header("Content-type: application/vdn-ms-excel");
    header("Content-Disposition: attachment; filename=Laporan Empty ".$date.".xls");
    $hg ='';
    $wd1 = '';
    $wd2 = '';
}else{
    $print ="";
    $p = new PDF();     
    $p->setHeader($txt);
    $p->setFooter(''); 
    $p->SetMargins(5,12,5,15);
    $p->AddPage('P');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');
    $p->setType('Inv_rpt5.1');
    $hg = 'height=7';
    $wd1 = 'width=5';
    $wd2 = 'width=50';
}


$html = '
        <table width="100%"  border=1>                           
            <tr repeat >
                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=9 '.$wd1.'>No</td>
                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=9 >Nomor</td>
                <td colspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=9 >Slip Keluar Barang</td>
                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=9 >Lokasi</td>
                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=9 '.$wd2.'>Pemohon Barang</td>
            </tr>
            <tr repeat>
                <td border=1 valign=middle align=center bgcolor="#86decf" size=9 >Nomor</td>
                <td border=1 valign=middle align=center bgcolor="#86decf" size=9 >Tgl</td>
            </tr>
            
        ';
if(!($export == 'excel')){
    $html .= '</table>';
}
$i=1;        

foreach ($firstlevel as $row){
    $html .='<tr>
                <td border=1 size=7 '.$hg.' align=right>'.$i.'</td>
                <td border=1 size=7 '.$hg.' align=center>'.$row->no_fpb.'</td>
                <td border=1 size=7 '.$hg.' align=center>'.$row->no_fkb.'</td>
                <td border=1 size=7 '.$hg.' align=center>'.$row->tanggal_fkb.'</td>
                <td border=1 size=7 '.$hg.' align=center>'.$row->lokasi.'</td>
                <td border=1 size=7 '.$hg.' align=center>'.$row->nama3.'</td>
             </tr>';
    $i++;      
}

if($export == 'excel'){
    $html .= '</table>';
    echo $html;
}else{
    $p->htmltable($html);
    if($print == 'print'){
        $p->output('laporan empty'.$date.'.pdf','D');
    }else{
        $p->output('laporan empty'.$date.'.pdf','I');
    }
}

?>