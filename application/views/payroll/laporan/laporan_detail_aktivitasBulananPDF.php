<?php 
ini_set('memory_limit', '-1');
ini_set('max_execution_time', 0);
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION


$p = new PDF();
// Insert a dynamic image from a URL
//set header
$txt = '<table width="100%" align=center>
            <tr>
                <td colspan=5 align=center  size=16 border=0>'.$judul.'</td>
            <tr>
            <tr>
                <td colspan=5 align=center  size=20 border=0>&nbsp;</td>
            <tr>
        </table>
        <table>
            <tr>
                <td colspan=5 align=left  size=12 border=0>'.$site_name['nama_pt'].'</td>
            <tr>
            <tr>
                <td size=10>Periode Aktifitas</td>
                <td size=10>:</td>
                <td size=11>'.$date1.'</td>
                <td size=10> s/d </td>
                <td size=11>'.$date2.'</td>
            </tr>
    </table>  ';
//set footer

$p->setFooter("");   
$p->setHeader($txt);
$p->SetMargins(5,12,5,15);
$p->AddPage('L');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('Pay_rpt1.3');

//set table heading
$html = '
    <table width="100%"  >                           
        <tr repeat >
            <td height=12 rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=9 width=2>No.</td>
            <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=9 width=10>Tanggal</td>
            <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=9 width=10>Lokasi</td>
            <td rowspan=2 border=1  valign=middle align=center bgcolor="#86decf" align=center size=9 width=20>Aktifitas</td>
            <td rowspan=2 valign=middle align=center border=1 bgcolor="#86decf" size=9 width=50>Keterangan</td>
            <td colspan=2 align=center border=1 bgcolor="#86decf" size=9>HK</td>
            <td colspan=1 valign=middle align=center border=1000 bgcolor="#86decf" size=9>Fisik</td>
            <td rowspan=2 valign=middle align=center border=1 bgcolor="#86decf" size=9>Premi</td>
            <td rowspan=2 valign=middle align=center border=1 bgcolor="#86decf" size=9>T.Jabatan</td>
            <td rowspan=2 valign=middle align=center border=1 bgcolor="#86decf" size=9>Puding</td>
            <td rowspan=2 valign=middle align=center border=1 bgcolor="#86decf" size=9>Lembur</td>
            <td rowspan=2 valign=middle align=center border=1 bgcolor="#86decf" size=9>Jumlah</td>
            <td colspan=2 align=center border=1 bgcolor="#86decf" size=9>No. SKB/Keterangan</td>
        </tr>
        <tr repeat>
            <td border=1 bgcolor="#86decf" align=center size=9>HK</td>
            <td border=1 bgcolor="#86decf" align=center size=9>Nilai</td>
            <td border=1 bgcolor="#86decf" align=center size=9 border=0010>Satuan</td>
            <td border=1 bgcolor="#86decf" align=center size=9>Barcode</td>
            <td border=1 bgcolor="#86decf" align=center size=9>Qty</td>
        </tr>';

$i=0;
$totalHk0=0;
$totalNhk0=0;
$totalFisik0=0;
$totalPremi0=0;
$totalTJabatan0=0;
$totalPuding0=0;
$totalLembur0=0;
$totalJum0=0;
foreach ($getRUSecond['first'] as $row) {
    $npk_mandor = $row->npk_mandor;
    $nama_mandor = $row->nama; 
    $i++;
    $html .="<tr>
                <td size=7 border=1 align=right>".$i."</td>
                <td size=7 border=1 colspan=15>Mandor : ". $npk_mandor." ----------->".$nama_mandor."</td>
            </tr>                   
            ";


    $j=0;
    $totalHk1=0;
    $totalNhk1=0;
    $totalFisik1=0;
    $totalPremi1=0;
    $totalTJabatan1=0;
    $totalPuding1=0;
    $totalLembur1=0;
    $totalJum1=0;
    foreach ($getRUSecond['second'] as $row2) { 
        $npk_pegawai =  $row2->no_npk;
        $nama_pegawai = $row2->nama;
        $b = $row2->npk_mandor; 
    
        if ($npk_mandor && $b ){ 
            $j++;
            $html .=" <tr>
                        <td size=7 border=1 align=right>".$j."</td>
                        <td size=7 border=1 colspan=15>NPK : ".$row2->no_npk." ----------->".$row2->nama."</td>
                    </tr>";    

            $k=0;
            $totalHk=0;
            $totalNhk=0;
            $totalFisik=0;
            $totalPremi=0;
            $totalTJabatan=0;
            $totalPuding=0;
            $totalLembur=0;
            $totalJum=0;
            for($b=0;$b<count($getRUSecond['third']);$b++){

              foreach ($getRUSecond['third'][$b] as $row3) {
                $c = $row3->no_npk;

                $jum = 0;
                if ($row2->no_npk == $c) {
                    $k++;
                    $date = strtotime($row3->tgl_register);
                    if (floatval($row3->hk) == 0) {
                        $row3->hk = $row3->gaji_pokok;
                    }
                    $jum = floatval($row3->nilai_hk)+floatval($row3->premi)+floatval($row3->t_jabatan)+floatval($row3->t_makan)+floatval($row3->puding)+floatval($row3->lembur);

                    $totalHk += floatval($row3->hk);
                    $totalNhk += floatval($row3->nilai_hk);
                    $totalFisik += floatval($row3->fisik_hasil);
                    $totalPremi += floatval($row3->premi);
                    $totalTJabatan += floatval($row3->t_jabatan);
                    $totalPuding += (floatval($row3->puding)+floatval($row3->t_makan));
                    $totalLembur += floatval($row3->lembur);
                    $totalJum += floatval($jum);

                    $html .='<tr>
                            <td size=7 rowspan=2 border=1 align=right>'.$k.'</td>
                            <td size=7 rowspan=2 border=1 align=center>'.date('d/m/Y',$date).'</td>
                            <td size=7 rowspan=2 border=1 align=center>'.$row3->kode_blok.'</td>
                            <td size=7 rowspan=2 border=1 align=center>'.$row3->kode_activity.'</td>
                            <td size=7 border=1>'.$row3->nama_pekerjaan.'</td>
                            <td size=7 rowspan=2 border=1 align=right valign=bottom>'.$row3->hk.'</td>
                            <td size=7 rowspan=2 border=1 align=right valign=bottom>'.$row3->nilai_hk.'</td>
                            <td size=7 border=1  align=right valign=bottom>'.number_format($row3->fisik_hasil, 2, ",", ".").'</td>
                            <td size=7 rowspan=2 border=1 align=right valign=bottom>'.number_format($row3->premi, 0, ",", ".").'</td>
                            <td size=7 rowspan=2 border=1 align=right valign=bottom>'.number_format($row3->t_jabatan, 0, ",", ".").'</td>
                            <td size=7 rowspan=2 border=1 align=right valign=bottom>'.number_format(floatval($row3->puding)+floatval($row3->t_makan), 0,",", ".").'</td>
                            <td size=7  rowspan=2 border=1 align=right valign=bottom>'.number_format($row3->lembur, 0, ",", ".").'</td>
                            <td size=7 rowspan=2 border=1 align=right valign=bottom>'.number_format($jum, 0, ",", ".").'</td>
                            <td size=7 border=1 align=right colspan=2 valign=bottom>'.$row3->no_fkb.'</td>
                        </tr>
                        <tr>
                            <td size=7 border=1 align=left>ID. User : '.$row3->id_posting.'</td>
                            <td size=7 border=1 align=center valign=bottom>'.$row3->satuan.'</td>
                            <td size=7 border=1 align=center valign=bottom>'.$row3->no_fkb.'</td>
                            <td size=7 border=1 align=right valign=bottom>'.number_format($row3->fisik_barang, 2, ",", ".").'</td>
                        </tr>';
                }
            }   
        }        
    }

    $html .="<tr>
                <td border=1 align=center colspan=5 size=8 style=bold>Total NPK -> ".$row2->no_npk." ".$row2->nama."</td>
                <td border=1 align=right size=7 style=bold>".number_format($totalHk, 2, ",", ".")."</td>
                <td border=1 align=right size=7 style=bold>".number_format($totalNhk, 0, ",", ".")."</td>
                <td border=1 align=right size=7 style=bold>".number_format($totalFisik, 2, ",", ".")."</td>
                <td border=1 align=right size=7 style=bold>".number_format($totalPremi, 0, ",", ".")."</td>
                <td border=1 align=right size=7 style=bold>".number_format($totalTJabatan, 0, ",", ".")."</td>
                <td border=1 align=right size=7 style=bold>".number_format($totalPuding, 0, ",", ".")."</td>
                <td border=1 align=right size=7 style=bold>".number_format($totalLembur, 0, ",", ".")."</td>
                <td border=1 align=right size=7 style=bold>".number_format($totalJum, 0, ",", ".")."</td>
                <td border=1 align=right></td>
                <td border=1 align=right></td>
            </tr>
            ";
        $totalHk1+=$totalHk;
        $totalNhk1+=$totalNhk;
        $totalFisik1+=$totalFisik;
        $totalPremi1+=$totalPremi;
        $totalTJabatan1+=$totalTJabatan;
        $totalPuding1+=$totalPuding;
        $totalLembur1+=$totalLembur;
        $totalJum1+=$totalJum;
    }

    $html .="<tr>
                <td border=1 align=center colspan=5 size=8 style=bold>Total Mandor -> ".$npk_mandor." ".$nama_mandor."</td>
                <td border=1 align=right size=7 style=bold>".number_format($totalHk1, 2, ",", ".")."</td>
                <td border=1 align=right size=7 style=bold>".number_format($totalNhk1, 0, ",", ".")."</td>
                <td border=1 align=right size=7 style=bold>".number_format($totalFisik1, 2, ",", ".")."</td>
                <td border=1 align=right size=7 style=bold>".number_format($totalPremi1, 0, ",", ".")."</td>
                <td border=1 align=right size=7 style=bold>".number_format($totalTJabatan1, 0, ",", ".")."</td>
                <td border=1 align=right size=7 style=bold>".number_format($totalPuding1, 0, ",", ".")."</td>
                <td border=1 align=right size=7 style=bold>".number_format($totalLembur1, 0, ",", ".")."</td>
                <td border=1 align=right size=7 style=bold>".number_format($totalJum1, 0, ",", ".")."</td>
                <td border=1 align=right></td>
                <td border=1 align=right></td>
            </tr>
            ";

    $totalHk0+=$totalHk1;
    $totalNhk0+=$totalNhk1;
    $totalFisik0+=$totalFisik1;
    $totalPremi0+=$totalPremi1;
    $totalTJabatan0+=$totalTJabatan1;
    $totalPuding0+=$totalPuding1;
    $totalLembur0+=$totalLembur1;
    $totalJum0+=$totalJum1;
   

}  

$html .="</table> ";
$p->htmltable($html);

$html .= "
        <table>
            <tr><td border=0></td></tr>
            <tr><td border=0></td></tr>
        </table>
        <table>
            <tr><td border=1001 align=right  size=10 rowspan=8>Total Keseluruhan </td></tr>
            <tr>
                <td border=1000 align=left width=20 size=9>HK</td>
                <td border=1000 size=9>:</td>
                <td border=1100 size=9 >".number_format($totalHk0, 2, ",", ".")."</td>
            </tr>
            <tr><td border=0 align=left size=9>Nilai HK</td>
                <td border=0 size=9>:</td>
                <td border=0100 size=9>".number_format($totalNhk0, 0, ",", ".")."</td>
            </tr>
            <tr>
                <td border=0 align=left size=9>Premi</td>
                <td border=0 size=9>:</td>
                <td border=0100 size=9>".number_format($totalPremi0, 0, ",", ".")."</td>
            </tr>
            <tr>
                <td border=0 align=left size=9>Jabatan</td>
                <td border=0 size=9>:</td>
                <td border=0100 size=9>".number_format($totalTJabatan0, 0, ",", ".")."</td>
            </tr>
            <tr>
                <td border=0 align=left size=9>Puding</td>
                <td border=0 size=9>:</td>
                <td border=0100 size=9>".number_format($totalPuding0, 0, ",", ".")."</td>
            </tr>
            <tr>
                <td border=0 align=left size=9>Lembur</td>
                <td border=0 size=9>:</td>
                <td border=0100 size=9>".number_format($totalLembur0, 0, ",", ".")."</td>
            </tr>
            <tr>
                <td border=0100 align=left size=9 colspan=3>------------------</td>
            </tr>
            <tr>
                <td border=0011 align=right size=9 colspan=2>TOTAL</td>
                <td border=0010 size=9>:</td>
                <td border=0110 size=9>".number_format($totalJum0, 0, ",", ".")."</td>
            </tr>
        </table>";

$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan Rekap Gaji Bulanan'.$date.'.pdf','D');
}else{
$p->output('Laporan Rekap Gaji Bulanan'.$date.'.pdf','I');
}
?>