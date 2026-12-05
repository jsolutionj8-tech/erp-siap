<?php 
ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();
// Insert a dynamic image from a URL

$i = 0;
$arr = array();


$txt = '<table width="100%" align=center>
            <tr>
                <td align=center  size=22 border=0>LAPORAN '.$title.'</td>
            <tr>
            <tr><td>&nbsp;</td></tr>
            <tr>
                <td align=left  size=12 border=0>'.$nama_pt.'</td>
            <tr>
        </table>

    <table>
        <tr>
            <td align=left  size=9 border=0 width="25px" style=bold>Bulan</td>
            <td size=9>:</td>
            <td size=9 width=10>'.$bulan.'</td>
            <td size=9 align=center style=bold>TAHUN</td>
            <td size=9> : '.$tahun.'</td>
            <td size=9 width=75></td>
            <td size=9></td>
            <td size=9></td>
        <tr>
    </table>  ';

    $p->setHeader($txt);
    $p->setFooter('');   
    $p->SetMargins(5,12,5,15);
    $p->AddPage('L');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');
    //
    $p->setType('Pay_rpt7.1');
    $html = '<table width="100%"  border=1>                           
                    <tr repeat >
                        <td border=1 valign=middle align=center bgcolor="#86decf" size=8 width=5>No.</td>
                        <td border=1 valign=middle align=center bgcolor="#86decf" size=8 width=50>NAMA</td>
                        <td border=1 valign=middle align=center bgcolor="#86decf" size=8 >Jan</td>
                        <td border=1 valign=middle align=center bgcolor="#86decf" size=8 >Feb</td>
                        <td border=1 valign=middle align=center bgcolor="#86decf" align=center size=8>Mar</td>
                        <td border=1 valign=middle align=center bgcolor="#86decf" align=center size=8>Apr</td>
                        <td border=1 valign=middle align=center bgcolor="#86decf" align=center size=8>Mei</td>
                        <td border=1 valign=middle align=center bgcolor="#86decf" align=center size=8 >Jun</td>
                        <td border=1 valign=middle align=center bgcolor="#86decf" align=center size=8 >Jul</td>
                        <td border=1 valign=middle align=center bgcolor="#86decf" align=center size=8 >Agu</td>
                        <td border=1 valign=middle align=center bgcolor="#86decf" align=center size=8 >Sep</td>
                        <td border=1 valign=middle align=center bgcolor="#86decf" align=center size=8 >Okt</td>
                        <td border=1 valign=middle align=center bgcolor="#86decf" align=center size=8 >Nov</td>
                        <td border=1 valign=middle align=center bgcolor="#86decf" align=center size=8 >Des</td>
                        <td border=1 valign=middle align=center bgcolor="#86decf" align=center size=8 >Total</td>
                    </tr>';
    $i = 1;
    $tot_jan=0;
    $tot_feb=0;
    $tot_mar=0;
    $tot_apr=0;
    $tot_mei=0;
    $tot_jun=0;
    $tot_jul=0;
    $tot_agu=0;
    $tot_okt=0;
    $tot_sep=0;
    $tot_nov=0;
    $tot_des=0;
    $total=0;
    foreach ($detail_setahun as $row){
        $subtotal = $row->jan + $row->feb + $row->mar + $row->apr + $row->mei + $row->jun 
                    + $row->jul + $row->agu + $row->sep + $row->okt +$row->nov + $row->des;
        $total +=$subtotal;
        $html .= '<tr>
                    <td border=1 size=6>'.$i.'</td>
                    <td border=1 size=6>'.$row->nama.'</td>
                    <td border=1 size=6 align=right >'.number_format($row->jan,'0',',','.').'</td>
                    <td border=1 size=6 align=right >'.number_format($row->feb,'0',',','.').'</td>
                    <td border=1 size=6 align=right >'.number_format($row->mar,'0',',','.').'</td>
                    <td border=1 size=6 align=right >'.number_format($row->apr,'0',',','.').'</td>
                    <td border=1 size=6 align=right >'.number_format($row->mei,'0',',','.').'</td>
                    <td border=1 size=6 align=right >'.number_format($row->jun,'0',',','.').'</td>                        
                    <td border=1 size=6 align=right >'.number_format($row->jul,'0',',','.').'</td>                        
                    <td border=1 size=6 align=right >'.number_format($row->agu,'0',',','.').'</td>
                    <td border=1 size=6 align=right >'.number_format($row->sep,'0',',','.').'</td>
                    <td border=1 size=6 align=right >'.number_format($row->okt,'0',',','.').'</td>
                    <td border=1 size=6 align=right >'.number_format($row->nov,'0',',','.').'</td>
                    <td border=1 size=6 align=right >'.number_format($row->des,'0',',','.').'</td>
                    <td border=1 size=6 align=right >'.number_format($subtotal,'0',',','.').'</td>';

        $i++;
        $tot_jan+=$row->jan;
        $tot_feb+=$row->feb;
        $tot_mar+=$row->mar;
        $tot_apr+=$row->apr;
        $tot_mei+=$row->mei;
        $tot_jun+=$row->jun;
        $tot_jul+=$row->jul;
        $tot_agu+=$row->agu;
        $tot_sep+=$row->sep;
        $tot_okt+=$row->okt;
        $tot_nov+=$row->nov;
        $tot_des+=$row->des;
    }
     $html .= '<tr>
                    <td border=1 size=6 colspan=2 align=right>Total</td>
                    <td border=1 size=6 align=right >'.number_format($tot_jan,'0',',','.').'</td>
                    <td border=1 size=6 align=right >'.number_format($tot_feb,'0',',','.').'</td>
                    <td border=1 size=6 align=right >'.number_format($tot_mar,'0',',','.').'</td>
                    <td border=1 size=6 align=right >'.number_format($tot_apr,'0',',','.').'</td>
                    <td border=1 size=6 align=right >'.number_format($tot_mei,'0',',','.').'</td>
                    <td border=1 size=6 align=right >'.number_format($tot_jun,'0',',','.').'</td>                        
                    <td border=1 size=6 align=right >'.number_format($tot_jul,'0',',','.').'</td>                        
                    <td border=1 size=6 align=right >'.number_format($tot_agu,'0',',','.').'</td>
                    <td border=1 size=6 align=right >'.number_format($tot_sep,'0',',','.').'</td>
                    <td border=1 size=6 align=right >'.number_format($tot_okt,'0',',','.').'</td>
                    <td border=1 size=6 align=right >'.number_format($tot_nov,'0',',','.').'</td>
                    <td border=1 size=6 align=right >'.number_format($tot_des,'0',',','.').'</td>
                    <td border=1 size=6 align=right >'.number_format($total,'0',',','.').'</td>';
    $p->htmltable($html);

$date =  date('H:i');
$p->output('Laporan Gaji Pokok'.$date.'.pdf','I');
?>