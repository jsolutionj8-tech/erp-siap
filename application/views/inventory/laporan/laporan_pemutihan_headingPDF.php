<?php 
ini_set('memory_limit', '-1');
ini_set('max_execution_time', 0);
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$date =  date('H:i');
##PARAM VALIDATION


// Insert a dynamic image from a URL
//set header
$txt = '<table width="100%" align=center>
            <tr>
                <td colspan=5 align=center  size=26 border=0>Pemutihan Barang</td>
            <tr>
            <tr>
                <td colspan=5 align=center  size=10 border=0>&nbsp;</td>
            <tr>
        </table>';
if($export == 'excel'){
    header("Content-type: application/vdn-ms-excel");
    header("Content-Disposition: attachment; filename=Laporan SPB Asset ".$date.".xls");
}else{
    $p = new PDF();
    //set footer
    $print ="";
    $p->setType("Inv_rpt7.3"); 
    $p->setFooter("");   
    $p->setHeader($txt);
    $p->SetMargins(5,12,5,15);
    $p->AddPage('L');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');

}


//set table heading
$html = '
    <table width="100%"  border=1>                           
        <tr repeat >
            <td height=9 border=1 valign=middle rowspan=2 align=center bgcolor="#86decf" size=9 width=2>No.</td>
            <td border=1 valign=middle align=center bgcolor="#86decf" size=9 >No. BA</td>
            <td border=1 valign=middle align=center bgcolor="#86decf" size=9 >Tanggal BA</td>
            <td align=center border=1 bgcolor="#86decf" valign="middle" size=9 colspan="4">Keterangan</td>   
        </tr>
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Barcode</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=80>Nama Barang</td>
            <td valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=10>Satuan</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>Qty</td>
            <td valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=30>Harga</td>
            <td valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=30>Total</td> 
        </tr>
        ';
$j=0;
foreach ($first_level as $row1) {

    $html .="";

    $i= 0;
    $sub_total = 0;
    $disc = 0;
    $biaya_kirim = 0;
    $total = 0;
    $j++;
        $html .="<tr>
                    <td border=1 align=right size=7 style='bold'>".$j."</td>
                    <td border=1 align=center size=7>".$row1->no_ba."</td>
                    <td border=1 align=center size=7>".$row1->tgl_ba."</td>
                    <td border=1 align=right size=7 colspan='4' align='center'>".$row1->keterangan."</td>
                </tr>"; 

    foreach ($second_level as $row) {
        if ($row1->no_ba == $row->no_ba) {
            $i++;
            $html .="<tr>
                        <td border=1 align=right size=7>".$i."</td>
                        <td border=1 align=center size=7>".$row->kode_barcode."</td>
                        <td border=1 align=left size=7>".$row->nama_barang."</td>
                        <td border=1 align=center size=7>".$row->satuan."</td>
                        <td border=1 align=right size=7>".number_format($row->jumlah, 2 ,",", ".")."</td>
                        <td border=1 align=right size=7>".number_format($row->harga_satuan, 0 ,",", ".")."</td>
                        <td border=1 align=right size=7>".number_format($row->harga_total, 0 ,",", ".")."</td>
                    </tr>"; 
        }     
    }   
    $html .="";     
}
$html .='</table>';
if($export == 'excel'){
    $html =str_replace('width','.',$html);
    echo $html;
}else{
    $p->htmltable($html);
    if($print == 'print'){
        $p->output('Laporan SPB Asset'.$date.'.pdf','D');
    }else{
        $p->output('Laporan SPB Asset'.$date.'.pdf','I');
    }
}

?>