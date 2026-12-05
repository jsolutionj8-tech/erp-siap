<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
if ($export == 'excel'){
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=Laporan so detail.xls");
}else{
    global $txt;
    $print ="";
    ##PARAM VALIDATION

    $p = new PDF();
    $txt = '<table width="100%" align=center>
                    <tr>
                        <td align=center  size=22 border=0>SALES ORDER</td>
                    <tr>
                    <tr><td>&nbsp;</td></tr>
                    <tr>
                        <td align=left  size=12 border=0>'.$site_name['nama_pt'].'</td>
                    <tr>
                </table>';


    $p->setHeader($txt);
    $p->setFooter('');   
    $p->SetMargins(5,12,5,50);
    $p->AddPage('L');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');
    $p->setType('Sal_rpt1.2');
}

//set table heading
$html = '
    <table width="100%">                           
        <tr repeat>
            <td border=1 rowspan=2 valign=middle align=center bgcolor="#86DECF" size=9>No.</td>
            <td border=1 rowspan=2 colspan=2 valign=middle align=center bgcolor="#86DECF" size=9>No. SO/TGL </td>
            <td border=1 colspan=3 valign=middle align=center bgcolor="#86DECF" size=9 width=20 width=80>BUYER</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Periode</td>
            <td border=2 valign=middle align=center bgcolor="#86DECF" size=9>Keterangan</td>
        </tr>
        <tr repeat>
            <td border=1 colspan=3 valign=middle align=center bgcolor="#86DECF" size=9>Jenis Barang</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>Satuan</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>Jumlah</td>
        </tr>';
$i= 0;
foreach ($first_level as $row) {
    $i++;
    $j= 0;
    $a = $row->no_so;
    $html .="<tr>
                <td border=1 rowspan=2 align=right size=7 width=10>".$i."</td>
                <td border=1101 colspan=2 align=center size=7 width=40>".$row->no_so."</td>
                <td border=1 align=right size=7>".$row->buyer_1."</td>
                <td border=1 align=right size=7>".$row->buyer_2."</td>
                <td border=1 align=right size=7>".$row->buyer_3."</td>
                <td border=1 align=center size=7>".str_replace("-","/",$row->awal_kontrak)."</td>
                <td rowspan=2 border=1 align=left size=7 width=100>".$row->keterangan."</td>
            </tr>
            <tr>
                <td border=0011 align=center size=7>Tanggal :</td>
                <td border=0110 align=center size=7>".$row->tgl_so."</td>
                <td border=1 align=right size=7>".number_format($row->harga_b1, 2, ",", ".")."</td>
                <td border=1 align=right size=7>".number_format($row->harga_b2, 2, ",", ".")."</td>
                <td border=1 align=right size=7>".number_format($row->harga_b3, 2, ",", ".")."</td>
                <td border=1 align=center size=7>".str_replace("-","/",$row->akhir_kontrak)."</td>
            </tr>";
    $jum = 0;
    $arr0 = array();
    foreach ($second_level as $row2) {
        if ($a == $row2->no_so) {
            if (!in_array($row2->no_so, $arr0)) {

                if ($row2->jenis_barang == '1') {
                    $keterangan = 'Tandan Buah Segar';
                }else if($row2->jenis_barang == '2') {
                    $keterangan = 'C P O';
                }else{
                    $keterangan = 'K E R N E L';
                }
                $html .="<tr>
                    <td border=1 colspan=3 align=right size=7>".$j."</td>
                    <td border=1 colspan=3 align=center size=7>".$keterangan."</td>
                    <td border=1 align=center size=7>".$row2->satuan."</td>
                    <td border=1 align=right size=7>".number_format($row2->jumlah, 2, ",", ".")."</td>
                </tr>";
                $jum += $row2->jumlah;
                $j++;
                array_push($arr0, $row2->no_so);
            }
        } 
    }
    $html .="<tr>
                <td border=1 colspan=7 align=right size=9 style=bold>Total</td>
                <td border=1 align=right size=9>".number_format($jum, 2, ",", ".")."</td>
            </tr>";

}
$html .="</table>";
$html .="</table>";
if ($export == 'excel'){
    $html = str_replace('width=', '.', $html);
    echo $html;
}else{
    $p->htmltable($html);
    $date =  date('H:i');
    if($print == 'print'){
    $p->output('Laporan SO Detail'.$date.'.pdf','D');
    }else{
    $p->output('Laporan SO Detail'.$date.'.pdf','I');
    }
}


?>