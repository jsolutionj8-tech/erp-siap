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
$fullHK2 = 0;
$fullGpok2 = 0;
$fullTunj2 = 0;
$fullPot2 = 0;
$fullTotal2 = 0;

if($export == 'excel'){
    header("Content-type: application/vdn-ms-excel");
    header("Content-Disposition: attachment; filename= daftar upah.xls");
}

$arr = array();

$full_hk = 0;
$fulll_gpok = 0;
$full_tunj = 0;
$full_pot = 0;
$full_lembur = 0;
$full_uang_pisah = 0;
$full_uang_cuti = 0;
$full_bpjs = 0;
$full_total = 0;
// foreach ($result as $row) {
//     if (!in_array($row->npk_mandor, $arr)) {
//         $nama_dept = "";
//         // $kode_dept = $row->kode_dept;
//         // if ($kode_dept == 1) {
//         //     $nama_dept = 'Tanaman';
//         // }else if($kode_dept == 2){
//         //     $nama_dept = 'Teknik';
//         // }else if($kode_dept == 3){
//         //     $nama_dept = 'Umum';
//         // }else if($kode_dept == 4){
//         //     $nama_dept = 'Pabrik';
//         // }else if($kode_dept == 5){
//         //     $nama_dept = 'CSR';
//         // }else{
//         //     $nama_dept = 'GIS';
//         // }

       

            foreach ($result as $row1){
                if (!in_array(trim($row1->npk_mandor), $arr)) {
                     $txt = '<table width="100%" align=center>
                                    <tr>
                                        <td align=center  size=22 border=0>REKAP DAFTAR UPAH KEMANDORAN</td>
                                    <tr>
                                    <tr><td>&nbsp;</td></tr>
                                    <tr>
                                        <td align=left  size=12 border=0>'.$row1->nama_pt.'</td>
                                    <tr>
                                </table>

                            <table>
                                <tr>
                                    <td align=left  size=9 border=0 width="25px">Tanggal</td>
                                    <td size=9>:</td>
                                    <td size=9 width=10>'.$date1.'</td>
                                    <td size=9 align=center>s/d</td>
                                    <td size=9>'.$date2.'</td>
                                    <td size=9 width=75></td>
                                    <td size=9></td>
                                    <td size=9></td>
                                <tr>
                            </table>  ';

                            $txtFooter = '
                            <table width="100%">
                                <tr>
                                    <td align=center size=9  border=1 >Diketahui</td>
                                    <td colspan=3  align=center size=9 border=1>Disetujui</td>
                                    <td align=center size=9  border=1 width="22%">Diperiksa Oleh</td>
                                    <td align=center size=9  border=1 width="22%">Dibuat Oleh</td>
                                <tr>
                                <tr>
                                    <td align=center border=1 height="20px;"></td>
                                    <td align=center border=1></td>
                                    <td align=center border=1></td>
                                    <td align=center border=1></td>
                                    <td align=center border=1></td>
                                    <td align=center border=1></td>

                                <tr>
                                <tr>
                                    <td align=center size=8  border=1 width="16%">Project Manager</td>
                                    <td align=center size=8  border=1 width="16%">KTU</td>
                                    <td align=center size=8  border=1 width="16%">SPI</td>
                                    <td align=center size=8  border=1 width="16%">Ka.Kebun / Teknik</td>
                                    <td align=center size=8  border=1 width="16%">Ka. Afdeling</td>
                                    <td align=center size=8  border=1 width="16%">Kerani</td>
                                <tr>
                            </table>  ';
                             if($export !='excel'){
                                $p->setHeader($txt);
                                $p->setFooter($txtFooter);   
                                $p->SetMargins(5,12,5,50);
                                $p->AddPage('L');
                                $p->setfont('times','',10);
                                $p->text(2,"",2,'C');
                                //
                                $p->setType('Pay_rpt2.1');
                            }
                    

                    $html = '
                        <table width="100%"  border=1>                           
                            <tr repeat >
                                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=7 width=5>No.</td>
                                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=7 width=20>NPK</td>
                                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=7 width=50>Nama Anggota</td>
                                <td colspan=9 border=1 valign=middle align=center bgcolor="#86decf" align=center size=7>Komponen Gaji</td>
                                <td rowspan=2 valign=middle align=center border=1 bgcolor="#86decf" size=7 width=50>Tanda Tangan</td>

                            </tr>
                            <tr repeat>
                                <td border=1 bgcolor="#86decf" align=center size=7 width=10>HK</td>
                                <td border=1 bgcolor="#86decf" align=center size=7>Gaji Pokok</td>
                                <td border=1 bgcolor="#86decf" align=center size=7>Tunj.</td>
                                <td border=1 bgcolor="#86decf" align=center size=7>Pot.</td>
                                <td border=1 bgcolor="#86decf" align=center size=7>Lembur</td>
                                <td border=1 bgcolor="#86decf" align=center size=7>Uang Pisah</td>
                                <td border=1 bgcolor="#86decf" align=center size=7>Uang Cuti</td>
                                <td border=1 bgcolor="#86decf" align=center size=7>BPJS</td>
                                <td border=1 bgcolor="#86decf" align=center size=7>Jumlah</td>
                            </tr>
                            <tr>
                                <td colspan=2 align=left  size=9 border=1001 width="25px">Kelompok</td>
                                <td colspan=11 size=9 width=10 border=1100> :'.$row1->npk_mandor.'----->'.$row1->nama_mandor.'</td>
                            <tr>';
                            // <tr>
                            //     <td colspan=2 align=left  size=9 border=0011>Departemen</td>
                            //     <td colspan=11 size=9 border=0110> :'.$nama_dept.'</td>
                            // <tr>';
                    $j=0;
                    $total_hk = 0;
                    $total_gpok = 0;
                    $total_tunj = 0;
                    $total_pot = 0;
                    $total_lembur = 0;
                    $total_uang_pisah = 0;
                    $total_uang_cuti = 0;
                    $total_bpjs = 0;
                    $grand_total = 0;
                    foreach ($result as $row2){
                        if ($row1->kode_pt == $row2->kode_pt && $row1->npk_mandor == $row2->npk_mandor) {
                            $j++;    
                     
                            $tunj = floatval($row2->t_jabatan)+floatval($row2->t_makan)+floatval($row2->t_transport)+floatval($row2->t_jkk_prs)+floatval($row2->t_jht_prs)+floatval($row2->t_jp_prs)+floatval($row2->t_jkm_prs)+floatval($row2->t_jks_prs)+floatval($row2->t_lain);
                            
                            $pot = floatval($row2->p_pinjaman)+floatval($row2->p_sp)+floatval($row2->p_kop)+floatval($row2->p_makan)+floatval($row2->t_jkk_prs)+floatval($row2->t_jht_prs)+floatval($row2->t_jp_prs)+floatval($row2->t_jkm_prs)+floatval($row2->t_jks_prs)+floatval($row2->p_lain);
                            
                            $bpjs = floatval($row2->p_jks_kry)+floatval($row2->p_jht_kry)+floatval($row2->p_jp_kry);
                            $totalHk += floatval($row2->hk);
                            $totalGPokok += floatval($row2->gpok);
                            $totalTunj += $tunj;
                            $totalPot += $pot;
                            $totalJumlah += $total;
                            $total = floatval($row2->gpok)+floatval($row2->lembur)+floatval($row2->uang_cuti)+floatval($row2->uang_pisah)+$tunj-$pot-$bpjs;
                            $html .='
                            <tr>
                                <td size=7 border=1 height=11 align=right valign=middle>'.$j.'</td>
                                <td size=7 border=1 align=center valign=middle>'.$row2->no_npk.'</td>
                                <td size=7 border=1 align=left valign=middle>'.$row2->nama.'</td>
                                <td size=7 border=1 align=right valign=middle>'.number_format($row2->hk, 1, ",", ".").'</td>
                                <td size=7 border=1 align=right valign=middle>'.number_format($row2->gpok, 0, ",", ".").'</td>
                                <td size=7 border=1 align=right valign=middle>'.number_format($tunj, 0, ",", ".").'</td>
                                <td size=7 border=1 align=right valign=middle>'.number_format($pot, 0, ",", ".").'</td>
                                <td size=7 border=1 align=right valign=middle>'.number_format($row2->lembur, 0, ",", ".").'</td>
                                <td size=7 border=1 align=right valign=middle>'.number_format($row2->uang_pisah, 0, ",", ".").'</td>
                                <td size=7 border=1 align=right valign=middle>'.number_format($row2->uang_cuti, 0, ",", ".").'</td>
                                <td size=7 border=1 align=right valign=middle>'.number_format($bpjs, 0, ",", ".").'</td>
                                <td size=7 border=1 align=right valign=middle>'.number_format($total, 0, ",", ".").'</td>';


                            $border = "0100";
                            if (($j%16) == 0) {
                                $border = "0110";
                            }    
                            if (($j%2)==0) {
                                $html .='<td size=11 border='.$border.' align=right valign=bottom>'.$j.'______</td>
                                        </tr>';
                            }else{
                                $html .='<td size=11 border='.$border.' align=left valign=bottom>'.$j.'______</td>
                                        </tr>';
                            }

                            $total_hk += round($row2->hk);
                            $total_gpok += round($row2->gpok);
                            $total_tunj += round($tunj);
                            $total_pot += round($pot);
                            $total_lembur += round($row2->lembur);
                            $total_uang_pisah += round($row2->uang_pisah);
                            $total_uang_cuti += round($row2->uang_cuti);
                            $total_bpjs += round($bpjs);
                            $grand_total += round($total);
                        }
                    }

                    $full_hk += round($total_hk);
                    $full_gpok += round($total_gpok);
                    $full_tunj += round($total_tunj);
                    $full_pot += round($total_pot);
                    $full_lembur += round($total_lembur);
                    $full_uang_pisah += round($total_uang_pisah);
                    $full_uang_cuti += round($total_uang_cuti);
                    $full_bpjs += round($total_bpjs);
                    $full_total += round($grand_total);
                   

                    
                array_push($arr, trim($row1->npk_mandor));
                        if(!($export == 'excel')){
                            $p->htmltable($html);
                        }
                }

                }
        

            

            


if($export !='excel'){
    $p->setHeader('');
    $p->setFooter('');   
    $p->SetMargins(5,12,5,50);
    $p->AddPage('L');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');
    //
    $p->setType('Pay_rpt2.1');
}

$pendapatan = $full_gpok + $full_tunj + $full_lembur + $full_uang_pisah + $full_uang_cuti;
$potongan = $full_pot + $full_bpjs;

 $htmlx .= "<table>
                <tr><td border=0 style=bold>Total HK</td><td border=0 style=bold>".number_format($full_hk, 1, ",", ".")."</td>
                    <td border=0 style=bold align=right>Gaji Pokok</td><td border=0 style=bold align=right>".number_format($full_gpok, 0, ",", ".")."</td></tr>
                <tr><td colspan=3 style=bold align=right>Tunjangan</td><td border=0 style=bold align=right>".number_format($full_tunj, 0, ",", ".")."</td></tr>
                <tr><td colspan=3 style=bold align=right>Lembur</td><td border=0 style=bold align=right>".number_format($full_lembur, 0, ",", ".")."</td></tr>
                <tr><td colspan=3 style=bold align=right>Uang Pisah</td><td border=0 style=bold align=right>".number_format($full_uang_pisah, 0, ",", ".")."</td></tr>
                <tr><td colspan=3 style=bold align=right>Uang Cuti</td><td border=0010 style=bold align=right>".number_format($full_uang_cuti, 0, ",", ".")."</td></tr>
                <tr><td colspan=3 size=9  style=bold align=right>Total Pendapatan</td><td size=9  border=0 style=bold align=right>".number_format($pendapatan, 0, ",", ".")."</td></tr>
                <tr><td colspan=4 height=10 style=bold align=right></td></tr>
                <tr><td  colspan=3 style=bold align=right>Potongan</td><td border=0 style=bold align=right>".number_format($full_pot, 0, ",", ".")."</td></tr>
                <tr><td colspan=3 style=bold align=right>BPJS</td><td border=0010 style=bold align=right>".number_format($full_bpjs, 0, ",", ".")."</td></tr>
                <tr><td colspan=3 size=9 style=bold align=right>Total Potongan</td><td  size=9  border=0 style=bold align=right>".number_format($potongan, 0, ",", ".")."</td></tr>
                <tr><td colspan=4 height=10 style=bold align=right></td></tr>

                <tr><td colspan=3 size=10 style=bold align=right>Grand Total</td><td  size=10  border=0 style=bold align=right>".number_format($full_total, 0, ",", ".")."</td></tr>
                
            </table>";
 if(!($export == 'excel')){
    $p->htmltable($htmlx);
}
if($export =='excel'){
    $html = str_replace("width=",".",$html);
    $html = str_replace("height=11","height=35",$html);
    $html = str_replace("height=6","height=35",$html);
      echo $html;
    
}
$date =  date('H:i');
if(!($export == 'excel')){     
    if($print == 'print'){
        $p->output('Laporan Daftar Upah Kemandoran.pdf','D');
    }else{
        $p->output('Laporan Daftar Upah Kemandoran.pdf','I');
    } 
}
?>