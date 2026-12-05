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
$fullLembur = 0;
$fullTotal = 0;
$fullTmakan = 0;

$fullHK2 = 0;
$fullGpok2 = 0;
$fullTunj2 = 0;
$fullPot2 = 0;
$fullTotal2 = 0;


if (!empty($first_level) || !empty($second_level) || !empty($third_level)) {
    foreach ($first_level as $row) {
        //set header
        $i++;
        $nama_dept = "";
        $kode_dept = $row->kode_dept;
        if ($kode_dept == 1) {
            $nama_dept = 'Tanaman';
        }else if($kode_dept == 2){
            $nama_dept = 'Teknik';
        }else if($kode_dept == 3){
            $nama_dept = 'Umum';
        }else if($kode_dept == 4){
            $nama_dept = 'Pabrik';
        }else if($kode_dept == 5){
            $nama_dept = 'CSR';
        }else{
            $nama_dept = 'GIS';
        }

        $txt = '<table width="100%" align=center>
                    <tr>
                        <td align=center  size=22 border=0>REKAP DAFTAR UPAH KEMANDORAN</td>
                    <tr>
                    <tr><td>&nbsp;</td></tr>
                    <tr>
                        <td align=left  size=12 border=0>'.$site_name['nama_pt'].'</td>
                    <tr>
                </table>

            <table>
                <tr>
                    <td align=left  size=10 border=0 width="25px">Tanggal</td>
                    <td size=10>:</td>
                    <td size=11 width=10>'.$date1.'</td>
                    <td size=10 align=center>s/d</td>
                    <td size=11>'.$date2.'</td>
                    <td size=10 width=75></td>
                    <td size=10></td>
                    <td size=10></td>
                <tr>
                <tr>
                    <td align=left  size=10 border=0 width="25px">Mandor / Kel</td>
                    <td size=10>:</td>
                    <td size=11 width=10>'.$row->mandor_asal.'</td>
                    <td size=10>-----></td>
                    <td size=11 colspan=4>'.$row->nama.'</td>
                <tr>
                <tr>
                    <td align=left  size=10 border=0>Departemen</td>
                    <td size=10>:</td>
                    <td size=10>'.$nama_dept.'</td>
                    <td size=10></td>
                    <td size=10></td>
                    <td size=10></td>
                    <td size=16 valign=top>Afdeling :</td>
                    <td size=16 valign=top>'.substr($row->kode_blok, 0, 2).'</td>
                <tr>
            </table>  ';
        //set footer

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
                    <td align=center size=9  border=1 width="16%">Project Manager</td>
                    <td align=center size=9  border=1 width="16%">KTU</td>
                    <td align=center size=9  border=1 width="16%">SPI</td>
                    <td align=center size=9  border=1 width="16%">Ka.Kebun / Teknik</td>
                    <td align=center size=9  border=1 width="16%">Ast. Afdeling</td>
                    <td align=center size=9  border=1 width="16%">Kerani</td>
                <tr>
            </table>  ';

          
        $p->setHeader($txt);
        $p->setFooter($txtFooter); 
        $p->SetMargins(5,12,5,50);
        $p->AddPage('P');
        $p->setfont('times','',10);
        $p->text(2,"",2,'C');

        //set table heading
        if ($status == '1') {
            $p->setType('Pay_rpt2.1');
            $html = '
            <table width="100%"  border=1>                           
                <tr repeat >
                    <td height="11" rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=9 width=5>No.</td>
                    <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=9 width=20>NPK</td>
                    <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=9 width=50>Nama Anggota</td>
                    <td colspan=5 border=1 valign=middle align=center bgcolor="#86decf" align=center size=9>Komponen Gaji</td>
                    <td rowspan=2 valign=middle align=center border=1 bgcolor="#86decf" size=9 width=30>Tanda Tangan</td>
                </tr>
                <tr repeat>
                    <td border=1 bgcolor="#86decf" align=center size=9 width=10>HK</td>
                    <td border=1 bgcolor="#86decf" align=center size=9>Gaji Pokok</td>
                    <td border=1 bgcolor="#86decf" align=center size=9>Tunj.</td>
                    <td border=1 bgcolor="#86decf" align=center size=9>Pot.</td>
                    <td border=1 bgcolor="#86decf" align=center size=9>Jumlah</td>
                </tr>';
        }else{
            $p->setType('Pay_rpt2.2');
            $html = '
            <table width="100%"  border=1>                           
                <tr repeat >
                    <td height="11" rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=9 width=5>No.</td>
                    <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=9 width=20>NPK</td>
                    <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=9 width=50>Nama Anggota</td>
                    <td colspan=7 border=1 valign=middle align=center bgcolor="#86decf" align=center size=9>Jumlah Upah</td>
                    <td rowspan=2 valign=middle align=center border=1 bgcolor="#86decf" size=9 width=30>Tanda Tangan</td>
                </tr>
                <tr repeat>
                    <td border=1 bgcolor="#86decf" align=center size=9 width=10>HK</td>
                    <td border=1 bgcolor="#86decf" align=center size=9>Nilai HK.</td>
                    <td border=1 bgcolor="#86decf" align=center size=9>Premi</td>
                    <td border=1 bgcolor="#86decf" align=center size=9>T.Jabatan</td>
                    <td border=1 bgcolor="#86decf" align=center size=9>Puding</td>
                    <td border=1 bgcolor="#86decf" align=center size=9>Lembur</td>
                    <td border=1 bgcolor="#86decf" align=center size=9>Jumlah</td>
                </tr>';
        }

        if ($status == '1') {

            $totalHk=0;
            $totalGPokok=0;

            $totalTunj=0;
            $totalPot=0;

            $totalJumlah=0;
            $tunj = 0;
            $pot = 0;
            $total = 0;

            $j=0;
            foreach ($second_level as $row2) { 
               
                $a = $row->npk_mandor;
                $b = $row2->npk_mandor;
                if ($a == $b ){ 
                    $j++;    

                    $tunj = floatval($row2->t_jabatan)+floatval($row2->t_makan)+floatval($row2->lembur);
                    $pot = floatval($row2->p_pinjaman)+floatval($row2->p_sp)+floatval($row2->p_kop)+floatval($row2->p_makan);
                    $total = floatval($row2->gpok)+$tunj-$pot;

                    $totalHk += floatval($row2->hk);
                    $totalGPokok += floatval($row2->gpok);
                    $totalTunj += $tunj;
                    $totalPot += $pot;
                    $totalJumlah += $total;

                    $html .='
                    <tr>
                        <td size=7 border=1 height=9 align=right valign=middle>'.$j.'</td>
                        <td size=7 border=1 align=center valign=middle>'.$row2->no_npk.'</td>
                        <td size=7 border=1 align=left valign=middle>'.$row2->nama.'</td>
                        <td size=7 border=1 align=right valign=middle>'.number_format($row2->hk, 0, ",", ".").'</td>
                        <td size=7 border=1 align=right valign=middle>'.number_format($row2->gpok, 0, ",", ".").'</td>
                        <td size=7 border=1 align=right valign=middle>'.number_format($tunj, 0, ",", ".").'</td>
                        <td size=7 border=1 align=right valign=middle>'.number_format($pot, 0, ",", ".").'</td>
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
                        
                }  

            }
            $html .="<tr>
                        <td border=1 align=center colspan=3 size=8 style=bold>Total Keseluruhan mandor ".$row->nama." </td>
                        <td border=1 align=right size=7 style=bold>".number_format($totalHk, 2, ",", ".")."</td>
                        <td border=1 align=right size=7 style=bold>".number_format($totalGPokok, 0, ",", ".")."</td>
                        <td border=1 align=right size=7 style=bold>".number_format($totalTunj, 0, ",", ".")."</td>
                        <td border=1 align=right size=7 style=bold>".number_format($totalPot, 0, ",", ".")."</td>
                        <td border=1 align=right size=7 style=bold>".number_format($totalJumlah, 0, ",", ".")."</td>
                        <td border=0110 align=right></td>
                    </tr> 
                         
            </table> ";
            $fullHK2 += $totalHk;
            $fullGpok2 += $totalGPokok;
            $fullTunj2 += $totalTunj;
            $fullPot2 += $totalPot;
            $fullTotal2 += $totalJumlah;

            $p->htmltable($html);


        }else{
            $totalHk=0;
            $totalHKNilai=0;

            $totalPremi=0;
            $totalTJabatan=0;
            $totalPuding=0;

            $totalLembur=0;
            $totalJumlah=0;
            $totalTmakan = 0;
            $jumlah = 0;
            $j=0;
            foreach ($second_level as $row2) { 
               
                $a = $row->mandor_asal;
                $b = $row2->mandor_asal;
                if ($a == $b ){ 
                    $j++;    

                    $totalHk += floatval($row2->hk);
                    $totalHKNilai += floatval($row2->nilai_hk);
                    $totalPremi += floatval($row2->premi);
                    $totalTJabatan += floatval($row2->t_jabatan);
                    $totalPuding += floatval($row2->puding);
                    
                    $totalLembur += floatval($row2->lembur);
                    $totalTmakan += floatval($row2->t_makan);
                    $jumlah = floatval($row2->gaji)+floatval($row2->premi)+floatval($row2->t_jabatan)+floatval($row2->puding)+floatval($row2->t_makan)+floatval($row2->lembur);
                    $totalJumlah += $jumlah;
                    $html .='
                    <tr>
                        <td size=7 border=1 height=9 align=right valign=middle>'.$j.'</td>
                        <td size=7 border=1 align=center valign=middle>'.$row2->no_npk.'</td>
                        <td size=7 border=1 align=left valign=middle>'.$row2->nama.'</td>
                        <td size=7 border=1 align=right valign=middle>'.number_format($row2->hk, 0, ",", ".").'</td>
                        <td size=7 border=1 align=right valign=middle>'.number_format($row2->gaji, 0, ",", ".").'</td>
                        <td size=7 border=1 align=right valign=middle>'.number_format($row2->premi, 0, ",", ".").'</td>
                        <td size=7 border=1 align=right valign=middle>'.number_format($row2->t_jabatan, 0, ",", ".").'</td>
                        <td size=7 border=1 align=right valign=middle>'.number_format((floatval($row2->puding)+ floatval($row2->t_makan)), 0, ",", ".").'</td>
                        <td size=7 border=1 align=right valign=middle>'.number_format($row2->lembur, 0, ",", ".").'</td>
                        <td size=7 border=1 align=right valign=middle>'.number_format($jumlah, 0, ",", ".").'</td>';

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
                        
                }  

            }

            //$total += $subtotal;
         

            $html .="<tr>
                        <td border=1 align=center colspan=3 size=8 style=bold>Total Keseluruhan mandor : ".$row->nama." </td>
                        <td border=1 align=right size=7 style=bold>".number_format($totalHk, 2, ",", ".")."</td>
                        <td border=1 align=right size=7 style=bold>".number_format($totalHKNilai, 0, ",", ".")."</td>
                        <td border=1 align=right size=7 style=bold>".number_format($totalPremi, 0, ",", ".")."</td>
                        <td border=1 align=right size=7 style=bold>".number_format($totalTJabatan, 0, ",", ".")."</td>
                        <td border=1 align=right size=7 style=bold>".number_format($totalPuding, 0, ",", ".")."</td>
                        <td border=1 align=right size=7 style=bold>".number_format($totalLembur, 0, ",", ".")."</td>
                        <td border=1 align=right size=7 style=bold>".number_format($totalJumlah, 0, ",", ".")."</td>
                        <td border=0110 align=right></td>
                    </tr> 
                         
            </table> ";


            $fullHK += $totalHk;
            $fullNilaiHK += $totalHKNilai;
            $fullPremi += $totalPremi;
            $fullJabatan += $totalTJabatan;
            $fullPuding += $totalPuding;
            $fullLembur += $totalLembur;
            $fullTmakan += $totalTmakan;
            $fullTotal += $totalJumlah;
            $p->htmltable($html);
        }
    }
}


if ($status == '1') {
}else{
    $txt = '<table width="100%" align=center>
                    <tr>
                        <td align=center  size=22 border=0></td>
                    <tr>
                    <tr><td>&nbsp;</td></tr>
                    <tr>
                        <td align=left  size=12 border=0></td>
                    <tr>
                </table>';
    //set footer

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
            <td align=center size=9  border=1 width="16%">Project Manager</td>
            <td align=center size=9  border=1 width="16%">KTU</td>
            <td align=center size=9  border=1 width="16%">SPI</td>
            <td align=center size=9  border=1 width="16%">Ka.Kebun / Teknik</td>
            <td align=center size=9  border=1 width="16%">Ast. Afdeling</td>
            <td align=center size=9  border=1 width="16%">Kerani</td>
        <tr>
    </table>  ';

    $p->setHeader($txt);
    $p->setFooter($txtFooter ); 
    $p->SetMargins(5,12,5,50);
    $p->AddPage('P');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');

    $html = "
            <table>
                <tr><td border=0></td></tr>
                <tr><td border=0></td></tr>
            </table>
            <table>
                <tr><td border=1001 align=right  size=12 rowspan=8>Total Keseluruhan </td></tr>
                <tr>
                    <td border=1000 align=left width=20 size=12>HK</td>
                    <td border=1000 size=12>:</td>
                    <td border=1100 size=12 align='right'>".number_format($fullHK, 0, ",", ".")."</td>
                </tr>
                <tr><td border=0 align=left size=12>Nilai HK</td>
                    <td border=0 size=12>:</td>
                    <td border=0100 size=12 align='right'>".number_format($fullNilaiHK, 0, ",", ".")."</td>
                </tr>
                <tr>
                    <td border=0 align=left size=12>Premi</td>
                    <td border=0 size=12>:</td>
                    <td border=0100 size=12 align='right'>".number_format($fullPremi, 0, ",", ".")."</td>
                </tr>
                <tr>
                    <td border=0 align=left size=12>Jabatan</td>
                    <td border=0 size=12>:</td>
                    <td border=0100 size=12 align='right'>".number_format($fullJabatan, 0, ",", ".")."</td>
                </tr>
                <tr>
                    <td border=0 align=left size=12>Puding</td>
                    <td border=0 size=12>:</td>
                    <td border=0100 size=12 align='right'>".number_format(floatVal($fullPuding)+floatVal($fullTmakan), 0, ",", ".")."</td>
                </tr>
                <tr>
                    <td border=0 align=left size=12>Lembur</td>
                    <td border=0 size=12>:</td>
                    <td border=0100 size=12 align='right'>".number_format($fullLembur, 0, ",", ".")."</td>
                </tr>
                <tr>
                    <td border=0100 align=left size=12 colspan=3>------------------</td>
                </tr>
                <tr>
                    <td border=0011 align=right size=12 colspan=2>TOTAL</td>
                    <td border=0010 size=12>:</td>
                    <td border=0110 size=12 align='right'>".number_format($fullTotal, 0, ",", ".")."</td>
                </tr>
            </table>";
    $p->htmltable($html);
}

$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan Daftar Upah Kemandoran'.$date.'.pdf','D');
}else{
$p->output('Laporan Daftar Upah Kemandoran'.$date.'.pdf','I');
}
?>