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
                <td align=center  size=22 border=0>LAPORAN PERHITUNGAN PPH21</td>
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
    $p->setType('Pay_rpt7.2');
    $html = '<table width="100%"  border=1>                           
                    <tr repeat >
                        <td border=1 valign=middle align=center bgcolor="#86decf" size=8 width=5>No.</td>
                        <td border=1 valign=middle align=center bgcolor="#86decf" size=8 width=40>NPK</td>
                        <td border=1 valign=middle align=center bgcolor="#86decf" size=8 width=5>TM</td>
                        <td border=1 valign=middle align=center bgcolor="#86decf" size=8 width=5>NP</td>
                        <td border=1 valign=middle align=center bgcolor="#86decf" size=8 width=5>MK</td>
                        <td border=1 valign=middle align=center bgcolor="#86decf" size=8 width=5>sts</td>
                        <td border=1 valign=middle align=center bgcolor="#86decf" align=center size=8>Total Gaji</td>
                        <td border=1 valign=middle align=center bgcolor="#86decf" align=center size=8>Tunjangan</td>
                        <td border=1 valign=middle align=center bgcolor="#86decf" align=center size=8>Bonus / THR</td>
                        <td border=1 valign=middle align=center bgcolor="#86decf" align=center size=8 >Brutto</td>
                        <td border=1 valign=middle align=center bgcolor="#86decf" align=center size=8 >B.Jabatan</td>
                        <td border=1 valign=middle align=center bgcolor="#86decf" align=center size=8 >Potongan</td>
                        <td border=1 valign=middle align=center bgcolor="#86decf" align=center size=8 >Netto sebelumnya</td>
                        <td border=1 valign=middle align=center bgcolor="#86decf" align=center size=8 >Ptkp</td>
                        <td border=1 valign=middle align=center bgcolor="#86decf" align=center size=8 >Pkp</td>
                        <td border=1 valign=middle align=center bgcolor="#86decf" align=center size=8 >PPH 21 / Tahun</td>
                        <td border=1 valign=middle align=center bgcolor="#86decf" align=center size=8 >PPH Sebelumnya</td>
                        <td border=1 valign=middle align=center bgcolor="#86decf" align=center size=8 >ytb</td>
                        <td border=1 valign=middle align=center bgcolor="#86decf" align=center size=8 >PPH 21 bulan '.$bulan.'</td>
                        
                    </tr>';
    $i = 1;
    $tot_gapok=0;
    $tot_tunjangan=0;
    $tot_tunjpph=0;
    $tot_bonus=0;
    $tot_brutto=0;
    $tot_bjabatan=0;
    $tot_potongan=0;
    $tot_pphpertahun=0;
    $tot_pph21=0;
    $tot_ptkp=0;
    $tot_pkp=0;
    $tot_ytb=0;
    $tot_mutasi=0;
    $tot_netmutasi=0;

    foreach ($perhitungan as $row){

        if($row->no_npwp ==''){
            $npwp='N';
        }else{
            $npwp='Y';
        }
        $html .= '<tr>
                    <td border=1 size=5>'.$i.'</td>
                    <td border=1 size=5>'.$row->nama.'</td>
                    <td border=1 size=5>'.$row->bulan_masuk.'</td>
                    <td border=1 size=5>'.$npwp.'</td>
                    <td border=1 size=5 align=right >'.$row->masa_kerja.'</td>
                    <td border=1 size=5 align=right >'.$row->sts_kawin.'</td>
                    <td border=1 size=5 align=right >'.number_format($row->gaji_pokok,'0',',','.').'</td>
                    <td border=1 size=5 align=right >'.number_format($row->tunjangan+$row->tunj_pph,'0',',','.').'</td>
                    <td border=1 size=5 align=right >'.number_format($row->bonus,'0',',','.').'</td>
                    <td border=1 size=5 align=right >'.number_format($row->brutto_tahun,'0',',','.').'</td>
                    <td border=1 size=5 align=right >'.number_format($row->b_jabatan,'0',',','.').'</td>
                    <td border=1 size=5 align=right >'.number_format($row->potongan,'0',',','.').'</td>
                    <td border=1 size=5 align=right >'.number_format($row->netto_mutasi,'0',',','.').'</td>                        
                    <td border=1 size=5 align=right >'.number_format($row->ptkp,'0',',','.').'</td>                        
                    <td border=1 size=5 align=right >'.number_format($row->pkp,'0',',','.').'</td>                    
                    <td border=1 size=5 align=right >'.number_format($row->pph21,'0',',','.').'</td>
                    <td border=1 size=5 align=right >'.number_format($row->pph_mutasi,'0',',','.').'</td>
                    <td border=1 size=5 align=right >'.number_format($row->ytb,'0',',','.').'</td>
                    <td border=1 size=5 align=right >'.number_format($row->pphbulan,'0',',','.').'</td>';

        $i++;
        $tot_gapok += $row->gaji_pokok;
        $tot_tunjangan +=$row->tunjangan+$row->tunj_pph;
        $tot_tunjpph += $row->tunj_pph;
        $tot_bonus += $row->bonus;
        $tot_brutto += $row->brutto;
        $tot_potongan +=$row->potongan;
        $tot_pphpertahun +=$row->pph21;
        $tot_pph21 += $row->pphbulan;
        $tot_bjabatan +=$row->b_jabatan;
        $tot_ptkp += $row->ptkp;
        $tot_pkp += $row->pkp;
        $tot_mutasi += $row->pph_mutasi;
        $tot_netmutasi += $row->netto_mutasi;
        $tot_ytb += $row->ytb;
    }
     $html .= '<tr>
                    <td border=1 size=5 colspan=6 align=right>Total</td>
                    <td border=1 size=5 align=right >'.number_format($tot_gapok,'0',',','.').'</td>
                    <td border=1 size=5 align=right >'.number_format($tot_tunjangan,'0',',','.').'</td>
                    <td border=1 size=5 align=right >'.number_format($tot_bonus,'0',',','.').'</td>
                    <td border=1 size=5 align=right >'.number_format($tot_brutto,'0',',','.').'</td>
                    <td border=1 size=5 align=right >'.number_format($tot_bjabatan,'0',',','.').'</td>
                    <td border=1 size=5 align=right >'.number_format($tot_potongan,'0',',','.').'</td> 
                    <td border=1 size=5 align=right >'.number_format($tot_netmutasi,'0',',','.').'</td> 
                    <td border=1 size=5 align=right >'.number_format($tot_ptkp,'0',',','.').'</td> 
                    <td border=1 size=5 align=right >'.number_format($tot_pkp,'0',',','.').'</td>  
                    <td border=1 size=5 align=right >'.number_format($tot_pphpertahun,'0',',','.').'</td> 
                    <td border=1 size=5 align=right >'.number_format($tot_mutasi,'0',',','.').'</td>     
                    <td border=1 size=5 align=right >'.number_format($tot_ytb,'0',',','.').'</td>                        
                    <td border=1 size=5 align=right >'.number_format($tot_pph21,'0',',','.').'</td>
           ';
    $p->htmltable($html);

$date =  date('H:i');
$p->output('Laporan Penghasilan dan PPH'.$date.'.pdf','I');
?>