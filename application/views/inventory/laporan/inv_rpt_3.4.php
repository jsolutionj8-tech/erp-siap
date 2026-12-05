<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
$date =  date('H:i');
##PARAM VALIDATION


// Insert a dynamic image from a URL

$txt = '<table width="100%" align=center>
            <tr>
                <td align=center  colspan=5 size=24 border=0><h2>Rekap Tanda Terima Gudang</h2></td>
            <tr>
            <tr>
                <td align=left  size=18 border=0></td>
            <tr>
        </table>';

if($export == 'excel'){
    header("Content-type: application/vdn-ms-excel");
    header("Content-Disposition: attachment; filename= Laporan Empty ".$date.".xls");
    $hg='';
}else{
    $p = new PDF();      
    $p->setHeader($txt);
    $p->setFooter(''); 
    $p->SetMargins(5,12,5,15);
    $p->AddPage('L');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');
    $p->setType('Inv_rpt3.1');   
    $hg='height=7';
}


$html = '
        <table width="100%"  border=1>                           
            <tr repeat >
                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=9 width=5>No</td>
                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=9 width=50>Purchase Order (PO)</td>
                <td colspan=5 border=1 valign=middle align=center bgcolor="#86decf" size=9 width=70>Tanda Terima Gudang</td>
            </tr>
            <tr repeat>
                <td border=1 valign=middle align=center bgcolor="#86decf" size=9 width=50>Nomor</td>
                <td border=1 valign=middle align=center bgcolor="#86decf" size=9 width=50>Nama Barang</td>
                <td border=1 valign=middle align=center bgcolor="#86decf" size=9 width=20>Harga</td>
                <td border=1 valign=middle align=center bgcolor="#86decf" size=9 width=10>QTY</td>
                <td border=1 valign=middle align=center bgcolor="#86decf" size=9 width=20>Tgl</td>
            </tr>
            
        ';
if(!($export == 'excel')){
    $html .= '</table>';
}
$i=1;        
$total=0;


foreach ($firstlevel as $row){
    $total +=(int)$row->total_harga;
    $html .='<tr>
                <td border=1 size=7 '.$hg.' align=right>'.$i.'</td>
                <td border=1 size=7 '.$hg.' align=center>'.$row->no_po.'</td>
                <td border=1 size=7 '.$hg.' align=center>'.$row->no_ttg.'</td>
                <td border=1 size=7 '.$hg.' align=left>'.$row->nama_barang.'</td>
                <td border=1 size=7 '.$hg.' align=right>'.number_format($row->total_harga,'2',',','.').'</td>
                <td border=1 size=7 '.$hg.' align=right>'.$row->jumlah.'</td>
                <td border=1 size=7 '.$hg.' align=center>'.$row->tanggal_ttg.'</td>
            </tr>';
    $i++;      
}

$html .='<tr>
                <td border=1 size=8 '.$hg.' colspan=4 style=bold align=right>Total</td>
       </tr>';

if($export == 'excel'){
    $html .= '</table>';
    $html = str_replace('width=','.',$html);
    echo $txt;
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