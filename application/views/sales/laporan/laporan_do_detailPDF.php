<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
if ($export == 'excel'){
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=laporan do Detail.xls");
}else{
$this->load->library('fpdf');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();
$txt = '<table width="100%" align=center>
                <tr>
                    <td align=center  size=22 border=0>DELIVERY ORDER</td>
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
$p->setType('Sal_rpt2.1');
//set table heading
}
$html = '
    <table width="100%"  >                           
        <tr repeat>
            <td border=1 rowspan=2 valign=middle align=center bgcolor="#86DECF" size=9 width=10>No.</td>
            <td border=1 rowspan=2 colspan=2 valign=middle align=center bgcolor="#86DECF" size=9>No. SO/TGL </td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=60>No. DO </td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=60>Buyer</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=30>Delivery Date</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=40>UP</td>
        </tr>
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=60>Jenis Barang</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=60>Satuan</td>
            <td border=1 colspan=2 valign=middle align=center bgcolor="#86DECF" size=9 width=40>Jumlah</td>
        </tr>';
$i= 0;
foreach ($first_level as $row) {
    $i++;
    $j= 0;
    $a = $row->no_do;
    $html .="<tr>
                    <td border=1 rowspan=2 align=right size=7 width=10>".$i."</td>
                    <td border=1101 colspan=2 align=center size=7>".$row->no_so."</td>
                    <td border=1 rowspan=2 align=center size=7>".$row->no_do."</td>
                    <td border=1 align=center size=7>".$row->kode_buyer."</td>
                    <td border=1 rowspan=2 align=center size=7>".$row->delivery_date."</td>
                    <td border=1 rowspan=2 align=center size=7>".$row->up."</td>
                </tr>
                <tr>
                    <td border=0011 align=right size=7>Tanggal :</td>
                    <td border=0110 align=left size=7>".$row->tgl_do."</td>
                    <td border=0110 align=center size=7>".$row->nama_suplier."</td>
                </tr>";
    $jum = 0;
    foreach ($second_level as $row2) {
        if ($a == $row2->no_do) {
            if ($row2->jenis_barang == '1') {
                $keterangan = 'Tandan Buah Segar';
            }else if($row2->jenis_barang == '2') {
                $keterangan = 'C P O';
            }else{
                $keterangan = 'K E R N E L';
            }
            $html .="<tr>
                <td border=1 colspan=3 align=right size=7 width=10>".$j."</td>
                <td border=1 align=center size=7>".$keterangan."</td>
                <td border=1 align=center size=7>".$row2->satuan."</td>
                <td border=1 colspan=2 align=right size=7>".number_format($row2->jumlah, 2, ",", ".")."</td>
            </tr>";
            $jum += $row2->jumlah;
            $j++;
        }
        $html .="<tr>
                <td border=1 colspan=5 align=right size=9 style=bold>Total</td>
                <td border=1 colspan=2 align=right size=9>".number_format($jum, 2, ",", ".")."</td>
            </tr>";
    }
}
$html .="</table>";
if ($export == 'excel'){
    $html = str_replace('width=', '.', $html);
    echo $html;
}else{
$p->htmltable($html);
$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan DO'.$date.'.pdf','D');
}else{
$p->output('Laporan DO'.$date.'.pdf','I');
}
}
?>