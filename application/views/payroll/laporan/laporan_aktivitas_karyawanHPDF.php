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
$fullHK = 0;
$fullNilaiHK = 0;
$fullPremi = 0;
$fullJabatan = 0;
$fullPuding = 0;
$fullMakan = 0;
$full_transport = 0;
$fullLembur = 0;
$fullTotal = 0;
$full_pendapatan_bpjs = 0;
$full_potongan_bpjs = 0;
$fullTmakan = 0;
$fullPinalti = 0;
$fullPpinj = 0;
$fullPkop = 0;
$fullPmakan = 0;
$fullBpjs=0;
if($export == 'excel'){
    header("Content-type: application/vdn-ms-excel");
    header("Content-Disposition: attachment; filename= daftar upah.xls");
    $html="";
}

$arr = array();
$x=1;
foreach ($result as $row) {
    if (!in_array($row->mandor_asal, $arr)) {
        array_push($arr, $row->mandor_asal);
        $txt= '<table width="100%" align=center>
                    <tr>
                        <td align=center  size=22 border=0>REKAP DAFTAR UPAH KEMANDORAN</td>
                    <tr>
                    <tr><td>&nbsp;</td></tr>
                    <tr>
                        <td align=left  size=12 border=0>'.$row->nama_pt.'</td>
                    <tr>
                </table>

            <table>
                <tr>
                    <td align=left  size=7 border=0 width="25px">Tanggal</td>
                    <td size=7>:</td>
                    <td size=7 width=10>'.$date1.'</td>
                    <td size=7 align=center>s/d</td>
                    <td size=7>'.$date2.'</td>
                    <td size=7 width=75></td>
                    <td size=7></td>
                    <td size=7></td>
                <tr>
                <tr>
                    <td align=left  size=7 border=0 width="25px">Mandor / Kel</td>
                    <td size=7>:</td>
                    <td size=7 width=10>'.$row->mandor_asal.'</td>
                    <td size=7>-----></td>
                    <td size=7 colspan=4>'.$row->nama_mandor.'</td>
                <tr>

            </table>  ';

            $txtFooter = '
            <table width="100%">
                <tr>
                    <td align=center size=7  border=1 >Diketahui</td>
                    <td colspan=3  align=center size=7 border=1>Disetujui</td>
                    <td align=center size=7  border=1 width="22%">Diperiksa Oleh</td>
                    <td align=center size=7  border=1 width="22%">Dibuat Oleh</td>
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
                    <td align=center size=7  border=1 width="16%">Project Manager</td>
                    <td align=center size=7  border=1 width="16%">KTU</td>
                    <td align=center size=7  border=1 width="16%">SPI</td>
                    <td align=center size=7  border=1 width="16%">Ka.Kebun / Teknik</td>
                    <td align=center size=7  border=1 width="16%">Ast. Afdeling</td>
                    <td align=center size=7  border=1 width="16%">Kerani</td>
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
            
            

                    if(!($export == 'excel')){  

                    $html = '
                        <table width="100%"  border=1>                           
                            <tr repeat >
                                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=7 width=5>No.</td>
                                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=7 width=20>NPK</td>
                                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=7 width=30>Nama Anggota</td>
                                <td colspan=8 border=1 valign=middle align=center bgcolor="#86decf" align=center size=7>Pendapatan</td>
                                <td colspan=5 border=1 valign=middle align=center bgcolor="#86decf" align=center size=7>Potongan</td>
                                <td rowspan=2 border=1 bgcolor="#86decf" align=center size=7>Jumlah</td>
                                <td rowspan=2 valign=middle align=center border=1 bgcolor="#86decf" size=7 width=30>Tanda Tangan</td>

                            </tr>
                            <tr repeat>
                                <td border=1 bgcolor="#86decf" align=center size=7 width=10>HK</td>
                                <td border=1 bgcolor="#86decf" align=center size=7>Nilai HK.</td>
                                <td border=1 bgcolor="#86decf" align=center size=7>Premi</td>
                                <td border=1 bgcolor="#86decf" align=center size=7>T.Jab</td>
                                <td border=1 bgcolor="#86decf" align=center size=7>T.Trans</td>
                                <td border=1 bgcolor="#86decf" align=center size=7>Puding</td>
                                <td border=1 bgcolor="#86decf" align=center size=7>Makan</td>
                                <td border=1 bgcolor="#86decf" align=center size=7>Lembur</td>
                                <td border=1 bgcolor="#86decf" align=center size=7>Pinalti</td>
                                <td border=1 bgcolor="#86decf" align=center size=7>BPJS</td>
                                <td border=1 bgcolor="#86decf" align=center size=7>Kop</td>
                                <td border=1 bgcolor="#86decf" align=center size=7>Makan</td>
                                <td border=1 bgcolor="#86decf" align=center size=7>Pinj.</td>
                            </tr>';
                        }else{

                            if($x==1){
                                $x++;
                                $html .= '
                                    <table width="100%"  border=1>                           
                                        <tr repeat >
                                            <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=7 width=5>No.</td>
                                            <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=7 width=20>NPK</td>
                                            <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=7 width=30>Nama Anggota</td>
                                            <td colspan=8 border=1 valign=middle align=center bgcolor="#86decf" align=center size=7>Pendapatan</td>
                                            <td colspan=5 border=1 valign=middle align=center bgcolor="#86decf" align=center size=7>Potongan</td>
                                            <td rowspan=2 border=1 bgcolor="#86decf" align=center size=7>Jumlah</td>
                                            <td rowspan=2 valign=middle align=center border=1 bgcolor="#86decf" size=7 width=30>Tanda Tangan</td>

                                        </tr>
                                        <tr repeat>
                                            <td border=1 bgcolor="#86decf" align=center size=7 width=10>HK</td>
                                            <td border=1 bgcolor="#86decf" align=center size=7>Nilai HK.</td>
                                            <td border=1 bgcolor="#86decf" align=center size=7>Premi</td>
                                            <td border=1 bgcolor="#86decf" align=center size=7>T.Jab</td>
                                            <td border=1 bgcolor="#86decf" align=center size=7>T.Trans</td>
                                            <td border=1 bgcolor="#86decf" align=center size=7>Puding</td>
                                            <td border=1 bgcolor="#86decf" align=center size=7>Makan</td>
                                            <td border=1 bgcolor="#86decf" align=center size=7>Lembur</td>
                                            <td border=1 bgcolor="#86decf" align=center size=7>Pinalti</td>
                                            <td border=1 bgcolor="#86decf" align=center size=7>BPJS</td>
                                            <td border=1 bgcolor="#86decf" align=center size=7>Kop</td>
                                            <td border=1 bgcolor="#86decf" align=center size=7>Makan</td>
                                            <td border=1 bgcolor="#86decf" align=center size=7>Pinj.</td>
                                        </tr>';
                            }
                        }
                    $j=0;
                    $totalHk=0;
                    $totalHKNilai=0;
                    $total_transport=0;
                    $totalPremi=0;
                    $totalTJabatan=0;
                    $totalPuding=0;
                    $totalMakan=0;
                    
                    $totalLembur=0;
                    $totalPinalti=0;
                    $totalBpjs=0;
                    $totalPmakan=0;
                    $totalPkop=0;
                    $totalPpinj=0;
                    $totalJumlah=0;
                    $totalTmakan = 0;
                    $total_pendapatan_bpjs = 0;
                    $total_potongan_bpjs = 0;
                    $jumlah = 0;
                    foreach ($result as $row2){
                        if ($row->kode_pt == $row2->kode_pt && $row->mandor_asal == $row2->mandor_asal) {
                            $j++;    

                            $totalHk += floatval($row2->hk);
                            $totalHKNilai += floatval($row2->nilai_hk);
                            $totalPremi += floatval($row2->premi);
                            $totalTJabatan += floatval($row2->t_jabatan);
                            $totalPuding += floatval($row2->puding);
                            $totalMakan += +floatval($row2->t_makan);
                            $total_transport += floatval($row2->t_transport);

                            $totalLembur += floatval($row2->lembur);
                            $totalTmakan += floatval($row2->t_makan);

                            if(trim($row->kode_pt) == trim($row2->kode_pt_bio)){
                                $bpjs_kry = floatval($row2->p_jks_kry)+floatval($row2->p_jht_kry) +floatval($row2->p_jp_kry);
                            }else{
                                $bpjs_kry = 0;  
                            }
                            
                            $jumlah = floatval($row2->nilai_hk)+floatval($row2->premi)+floatval($row2->t_jabatan)+floatval($row2->puding)+floatval($row2->t_makan)+floatval($row2->lembur)+floatval($row2->t_transport)-floatval($row2->pinalti) - floatval($bpjs_kry) - floatval($row2->p_pinjaman) - floatval($row2->p_kop) - floatval($row2->p_makan);
                            $totalJumlah += $jumlah;
                            $sub_pendapatan_bpjs = floatval($row2->t_jkk_prs)+floatval($row2->t_jkm_prs)+floatval($row2->t_jht_prs)+floatval($row2->t_jks_prs)+floatval($row2->t_jp_prs);
                            $sub_potongan_bpjs = floatval($row2->p_jkk_prs)+floatval($row2->p_jkm_prs)+floatval($row2->p_jht_prs)+floatval($row2->p_jks_prs)+floatval($row2->p_jp_prs);

                            $total_potongan_bpjs += $sub_potongan_bpjs;
                            $total_pendapatan_bpjs += $sub_pendapatan_bpjs;
                           
                            $totalPinalti += floatval($row2->pinalti);
                            $totalPkop += floatval($row2->p_kop);
                            $totalPmakan += floatval($row2->p_makan);
                            $totalPpinj += floatval($row2->p_pinjaman);
                            $totalBpjs += floatval($bpjs_kry);
                            $fullBpjs += floatval($bpjs_kry);
                            $html .='
                            <tr>
                                <td size=7 border=1 height=9 align=right valign=middle>'.$j.'</td>
                                <td size=7 border=1 align=center valign=middle>'.$row2->no_npk.'</td>
                                <td size=7 border=1 align=left valign=middle>'.$row2->nama.'</td>
                                <td size=7 border=1 align=right valign=middle>'.number_format($row2->hk, 1, ",", ".").'</td>
                                <td size=7 border=1 align=right valign=middle>'.number_format($row2->nilai_hk, 0, ",", ".").'</td>
                                <td size=7 border=1 align=right valign=middle>'.number_format($row2->premi, 0, ",", ".").'</td>
                                <td size=7 border=1 align=right valign=middle>'.number_format($row2->t_jabatan, 0, ",", ".").'</td>
                                <td size=7 border=1 align=right valign=middle>'.number_format($row2->t_transport, 0, ",", ".").'</td>
                                <td size=7 border=1 align=right valign=middle>'.number_format(floatval($row2->puding), 0, ",", ".").'</td>
                                <td size=7 border=1 align=right valign=middle>'.number_format(floatval($row2->t_makan), 0, ",", ".").'</td>
                                <td size=7 border=1 align=right valign=middle>'.number_format($row2->lembur, 0, ",", ".").'</td>
                                <td size=7 border=1 align=right valign=middle>'.number_format($row2->pinalti, 0, ",", ".").'</td>
                                <td size=7 border=1 align=right valign=middle>'.number_format($bpjs_kry, 0, ",", ".").'</td>
                                <td size=7 border=1 align=right valign=middle>'.number_format($row2->p_kop, 0, ",", ".").'</td>
                                <td size=7 border=1 align=right valign=middle>'.number_format($row2->p_makan, 0, ",", ".").'</td>
                                <td size=7 border=1 align=right valign=middle>'.number_format($row2->p_pinjaman, 0, ",", ".").'</td>
                                <td size=7 border=1 align=right valign=middle>'.number_format($jumlah, 0, ",", ".").'</td>';


                            $border = "0100";
                            if (($j%16) == 0) {
                                $border = "0110";
                            }    
                            if (($j%2)==0) {
                                $html .='<td size=8 border='.$border.' align=right valign=bottom>'.$j.'______</td>
                                        </tr>';
                            }else{
                                $html .='<td size=8 border='.$border.' align=left valign=bottom>'.$j.'______</td>
                                        </tr>';
                            }
                        }


                    }

                    

                    if(!($export == 'excel')){  
                    $html .="<tr>
                            <td border=1 align=center colspan=3 size=8>Total Keseluruhan mandor : ".$row->nama_mandor." </td>
                            <td border=1 align=right size=7>".number_format($totalHk, 1, ",", ".")."</td>
                            <td border=1 align=right size=7>".number_format($totalHKNilai, 0, ",", ".")."</td>
                            <td border=1 align=right size=7>".number_format($totalPremi, 0, ",", ".")."</td>
                            <td border=1 align=right size=7>".number_format($totalTJabatan, 0, ",", ".")."</td>
                            <td border=1 align=right size=7>".number_format($total_transport, 0, ",", ".")."</td>
                            <td border=1 align=right size=7>".number_format($totalPuding, 0, ",", ".")."</td>
                            <td border=1 align=right size=7>".number_format($totalMakan, 0, ",", ".")."</td>
                            <td border=1 align=right size=7>".number_format($totalLembur, 0, ",", ".")."</td>                            
                            <td border=1 align=right size=7>".number_format($totalPinalti, 0, ",", ".")."</td>
                            <td border=1 align=right size=7>".number_format($totalBpjs, 0, ",", ".")."</td>
                            <td border=1 align=right size=7>".number_format($totalPkop, 0, ",", ".")."</td>
                            <td border=1 align=right size=7>".number_format($totalPmakan, 0, ",", ".")."</td>
                            <td border=1 align=right size=7>".number_format($totalPpinj, 0, ",", ".")."</td>
                            <td border=1 align=right size=7>".number_format($totalJumlah, 0, ",", ".")."</td>
                            <td border=0110 align=right></td>
                        </tr>         
                    </table> ";
                }
     
            

            $fullHK += $totalHk;
            $fullNilaiHK += $totalHKNilai;
            $fullPremi += $totalPremi;
            $fullJabatan += $totalTJabatan;
            $full_transport += $total_transport;
            $fullPuding += $totalPuding;
            $fullMakan += $totalMakan;
            $fullLembur += $totalLembur;
           
            $full_pendapatan_bpjs += $total_pendapatan_bpjs;
            $full_potongan_bpjs += $total_potongan_bpjs;
            $fullTotal += $totalJumlah;
            $fullPinalti += $totalPinalti;
            $fullPkop += $totalPkop;
            $fullPpinj += $totalPpinj;
            $fullPmakan += $totalPmakan;
            
            

            if(!($export == 'excel')){
                $p->htmltable($html);
            }
    }


}


 $txt = '<table width="100%" align=center>
                    <tr>
                        <td align=center  size=22 border=0>REKAP DAFTAR UPAH KEMANDORAN</td>
                    <tr>
                    <tr><td>&nbsp;</td></tr>
                    <tr>
                        <td align=left  size=12 border=0>'.$row->nama_pt.'</td>
                    <tr>
                </table>

            <table>
                <tr>
                    <td align=left  size=7 border=0 width="25px">Tanggal</td>
                    <td size=7>:</td>
                    <td size=7 width=10>'.$date1.'</td>
                    <td size=7 align=center>s/d</td>
                    <td size=7>'.$date2.'</td>
                    <td size=7 width=75></td>
                    <td size=7></td>
                    <td size=7></td>
                <tr>
            </table>  ';
$txtFooter = '
            <table width="100%">
                <tr>
                    <td align=center size=7  border=1 >Diketahui</td>
                    <td colspan=3  align=center size=7 border=1>Disetujui</td>
                    <td align=center size=7  border=1 width="22%">Diperiksa Oleh</td>
                    <td align=center size=7  border=1 width="22%">Dibuat Oleh</td>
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
                    <td align=center size=7  border=1 width="16%">Project Manager</td>
                    <td align=center size=7  border=1 width="16%">KTU</td>
                    <td align=center size=7  border=1 width="16%">SPI</td>
                    <td align=center size=7  border=1 width="16%">Ka.Kebun / Teknik</td>
                    <td align=center size=7  border=1 width="16%">Ast. Afdeling</td>
                    <td align=center size=7  border=1 width="16%">Kerani</td>
                <tr>
            </table>  ';
if($export !='excel'){
    $p->setHeader($txt);
    $p->setFooter($txtFooter);   
    $p->SetMargins(15,20,15,35);
    $p->AddPage('L');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');

    $p->setType('Pay_rpt2.3');
}
$grand_total = $fullNilaiHK + $fullPremi + $fullJabatan + $full_transport + $fullMakan + $fullPuding + $fullLembur - $fullPinalti - $fullBpjs - $fullPkop - $fullPmakan - $fullPpinj;
$total_pendapatan =  $fullNilaiHK + $fullPremi + $fullJabatan + $full_transport +$fullLembur +$fullPuding +$fullMakan;
$total_potongan =  $fullPinalti + $fullBpjs + $fullPkop + $fullPpinj + $fullPmakan ;
if(!($export == 'excel')){  
$html = "<table>
                <tr><td border=0 style=bold>Total HK</td><td border=0 style=bold>".number_format($fullHK, 1, ",", ".")."</td><td border=0 style=bold align=right>Nilai HK</td>
                <td border=0 style=bold align=right>".number_format($fullNilaiHK, 0, ",", ".")."</td></tr>
                <tr><td colspan=3 style=bold align=right>Premi</td><td border=0 style=bold align=right>".number_format($fullPremi, 0, ",", ".")."</td></tr>
                <tr><td colspan=3 style=bold align=right>Jabatan</td><td border=0 style=bold align=right>".number_format($fullJabatan, 0, ",", ".")."</td></tr>
                <tr><td colspan=3 style=bold align=right>Transport</td><td border=0 style=bold align=right>".number_format($full_transport, 0, ",", ".")."</td></tr>
                <tr><td colspan=3 style=bold align=right>Lembur</td><td border=0 style=bold align=right>".number_format($fullLembur, 0, ",", ".")."</td></tr>
                <tr><td colspan=3 style=bold align=right>Puding</td><td border=0 style=bold align=right>".number_format($fullPuding, 0, ",", ".")."</td></tr>
                <tr><td colspan=3 style=bold align=right>Makan</td><td border=0010 style=bold align=right>".number_format($fullMakan, 0, ",", ".")."</td></tr>
                <tr><td colspan=3 style=bold align=right height=15 size=9>Total Pendapatan</td><td border=0 style=bold align=right size=9>".number_format($total_pendapatan, 0, ",", ".")."</td></tr>
                <tr><td colspan=3 style=bold align=right>Pinalti</td><td border=0 style=bold align=right>".number_format($fullPinalti, 0, ",", ".")."</td></tr>
                <tr><td colspan=3 style=bold align=right>BPJS</td><td border=0 style=bold align=right>".number_format($fullBpjs, 0, ",", ".")."</td></tr>
                <tr><td colspan=3 style=bold align=right>Pot. Koperasi</td><td border=0 style=bold align=right>".number_format($fullPkop, 0, ",", ".")."</td></tr>
                <tr><td colspan=3 style=bold align=right>Pot. Makan</td><td border=0 style=bold align=right>".number_format($fullPmakan, 0, ",", ".")."</td></tr>
                <tr><td colspan=3 style=bold align=right>Pot. Pinjaman</td><td border=0010 style=bold align=right>".number_format($fullPpinj, 0, ",", ".")."</td></tr>
                <tr><td colspan=3 style=bold align=right height=15 size=9>Total Potongan</td><td  style=bold align=right size=9>".number_format($total_potongan, 0, ",", ".")."</td></tr>
                <tr><td colspan=3 style=bold align=right size=9>GRAND TOTAL</td><td border=0 style=bold align=right size=9>".number_format($grand_total, 0, ",", ".")."</td></tr>
            </table>";
}else{
    
    $html .= "<table>
                <tr><td border=0 style=bold>Total HK</td><td border=0 style=bold>".number_format($fullHK, 1, ",", ".")."</td>
                    <td border=0 style=bold align=right>Nilai HK</td><td border=0 style=bold align=right>".number_format($fullNilaiHK, 0, ",", ".")."</td></tr>
                <tr><td colspan=3 style=bold align=right>Premi</td><td border=0 style=bold align=right>".number_format($fullPremi, 0, ",", ".")."</td></tr>
                <tr><td colspan=3 style=bold align=right>Jabatan</td><td border=0 style=bold align=right>".number_format($fullJabatan, 0, ",", ".")."</td></tr>
                <tr><td colspan=3 style=bold align=right>Transport</td><td border=0 style=bold align=right>".number_format($full_transport, 0, ",", ".")."</td></tr>
                <tr><td colspan=3 style=bold align=right>Lembur</td><td border=0 style=bold align=right>".number_format($fullLembur, 0, ",", ".")."</td></tr>
                <tr><td colspan=3 style=bold align=right>Puding</td><td border=0 style=bold align=right>".number_format($fullPuding, 0, ",", ".")."</td></tr>
                <tr><td colspan=3 style=bold align=right>Makan</td><td border=0010 style=bold align=right>".number_format($fullMakan, 0, ",", ".")."</td></tr>
                <tr><td colspan=3 style=bold align=right height=15 size=9>Total Pendapatan</td><td border=0010 style=bold align=right size=9>".number_format($total_pendapatan, 0, ",", ".")."</td></tr>
                <tr><td colspan=3 style=bold align=right>Pinalti</td><td border=0 style=bold align=right>".number_format($fullPinalti, 0, ",", ".")."</td></tr>
                <tr><td colspan=3 style=bold align=right>BPJS</td><td border=0 style=bold align=right>".number_format($fullBpjs, 0, ",", ".")."</td></tr>
                <tr><td colspan=3 style=bold align=right>Pot. Koperasi</td><td border=0 style=bold align=right>".number_format($fullPkop, 0, ",", ".")."</td></tr>
                <tr><td colspan=3 style=bold align=right>Pot. Makan</td><td border=0010 style=bold align=right>".number_format($fullPmakan, 0, ",", ".")."</td></tr>
                <tr><td colspan=3 style=bold align=right>Pot. Pinjaman</td><td border=0 style=bold align=right>".number_format($fullPpinj, 0, ",", ".")."</td></tr>
                <tr><td colspan=3 style=bold align=right height=15 size=9>Total Potongan</td><td border=0010 style=bold align=right size=9>".number_format($total_potongan, 0, ",", ".")."</td></tr>
                <tr><td colspan=3 style=bold align=right size=9>GRAND TOTAL</td><td border=0 style=bold align=right size=9>".number_format($grand_total, 0, ",", ".")."</td></tr>
            </table>";
}
if(!($export == 'excel')){
    $p->htmltable($html);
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
$p->output('Laporan Daftar Upah Kemandoran'.$date.'.pdf','D');
}else{
$p->output('Laporan Daftar Upah Kemandoran'.$date.'.pdf','I');
}
}
?>