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
                <td align=center  size=22 border=0>LAPORAN PENGHASILAN DAN PPH</td>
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
                        <td border=1 valign=middle align=center bgcolor="#86decf" size=8 width=50>NPK</td>
                        <td border=1 valign=middle align=center bgcolor="#86decf" size=8 >Gaji</td>
                        <td border=1 valign=middle align=center bgcolor="#86decf" size=8 >Tunjangan</td>
                        <td border=1 valign=middle align=center bgcolor="#86decf" align=center size=8>Tunj. PPH</td>
                        <td border=1 valign=middle align=center bgcolor="#86decf" align=center size=8>Bonus</td>
                        <td border=1 valign=middle align=center bgcolor="#86decf" align=center size=8>Peng. Brutto</td>
                        <td border=1 valign=middle align=center bgcolor="#86decf" align=center size=8 >Potongan</td>
                        <td border=1 valign=middle align=center bgcolor="#86decf" align=center size=8 >PPH 21 / tahun</td>
                        <td border=1 valign=middle align=center bgcolor="#86decf" align=center size=8 >PPH 21 bulan '.$bulan.'</td>
                    </tr>';
    $i = 1;
    $tot_gapok=0;
    $tot_tunjangan=0;
    $tot_tunjpph=0;
    $tot_bonus=0;
    $tot_brutto=0;
    $tot_potongan=0;
    $tot_pphpertahun=0;
    $tot_pph21=0;
    foreach ($detail as $row){
        $html .= '<tr>
                    <td border=1 size=7>'.$i.'</td>
                    <td border=1 size=7>'.$row->nama.'</td>
                    <td border=1 size=7 align=right >'.number_format($row->gaji_pokok,'0',',','.').'</td>
                    <td border=1 size=7 align=right >'.number_format($row->tunjangan,'0',',','.').'</td>
                    <td border=1 size=7 align=right >'.number_format($row->tunj_pph,'0',',','.').'</td>
                    <td border=1 size=7 align=right >'.number_format($row->bonus,'0',',','.').'</td>
                    <td border=1 size=7 align=right >'.number_format($row->brutto,'0',',','.').'</td>
                    <td border=1 size=7 align=right >'.number_format($row->potongan,'0',',','.').'</td>                        
                    <td border=1 size=7 align=right >'.number_format($row->pphpertahun,'0',',','.').'</td>                        
                    <td border=1 size=7 align=right >'.number_format($row->pph21,'0',',','.').'</td>';

        $i++;
        $tot_gapok += $row->gaji_pokok;
        $tot_tunjangan +=$row->tunjangan;
        $tot_tunjpph += $row->tunj_pph;
        $tot_bonus += $row->bonus;
        $tot_brutto += $row->brutto;
        $tot_potongan +=$row->potongan;
        $tot_pphpertahun +=$row->pphpertahun;
        $tot_pph21 += $row->pph21;
    }
     $html .= '<tr>
                    <td border=1 size=7 colspan=2>Total</td>
                    <td border=1 size=7 align=right >'.number_format($tot_gapok,'0',',','.').'</td>
                    <td border=1 size=7 align=right >'.number_format($tot_tunjangan,'0',',','.').'</td>
                    <td border=1 size=7 align=right >'.number_format($tot_tunjpph,'0',',','.').'</td>
                    <td border=1 size=7 align=right >'.number_format($tot_bonus,'0',',','.').'</td>
                    <td border=1 size=7 align=right >'.number_format($tot_brutto,'0',',','.').'</td>
                    <td border=1 size=7 align=right >'.number_format($tot_potongan,'0',',','.').'</td>                        
                    <td border=1 size=7 align=right >'.number_format($tot_pphpertahun,'0',',','.').'</td>                        
                    <td border=1 size=7 align=right >'.number_format($tot_pph21,'0',',','.').'</td>
           ';
    $p->htmltable($html);

$date =  date('H:i');
$p->output('Laporan Penghasilan dan PPH'.$date.'.pdf','I');
?>