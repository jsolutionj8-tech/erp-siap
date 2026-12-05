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
$full_transport = 0;
$fullLembur = 0;
$fullTotal = 0;
$full_pendapatan_bpjs = 0;
$full_potongan_bpjs = 0;
$fullTmakan = 0;


$arr = array();

foreach ($result as $row) {
    if (!in_array($row->npk_mandor, $arr)) {
        // $nama_dept = "";
        // $kode_dept = $row->kode_dept;
        // if ($kode_dept == 1) {
        //     $nama_dept = 'Tanaman';
        // }else if($kode_dept == 2){
        //     $nama_dept = 'Teknik';
        // }else if($kode_dept == 3){
        //     $nama_dept = 'Umum';
        // }else if($kode_dept == 4){
        //     $nama_dept = 'Pabrik';
        // }else if($kode_dept == 5){
        //     $nama_dept = 'CSR';
        // }else{
        //     $nama_dept = 'GIS';
        // }

        $txt = '<table width="100%" align=center>
                    <tr>
                        <td align=center  size=22 border=0>Pecahan Uang</td>
                    <tr>
                    <tr><td>&nbsp;</td></tr>
                    <tr>
                        <td align=left  size=12 border=0>'.$row->nama_pt.'</td>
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
                <tr>
                    <td align=left  size=9 border=0 width="25px">Mandor / Kel</td>
                    <td size=9>:</td>
                    <td size=9 width=10>'.$row->npk_mandor.'</td>
                    <td size=9>-----></td>
                    <td size=9 colspan=4>'.$row->nama_mandor.'</td>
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
            $p->AddPage('L');
            $p->setfont('times','',10);
            $p->text(2,"",2,'C');
            //
            $p->setType('Pay_rpt2.1');
            foreach ($result as $row1){
                if ($row->npk_mandor == $row1->npk_mandor && $row->kode_pt == $row1->kode_pt) {
                    $html = '
                        <table width="100%"  border=1>                           
                            <tr repeat >
                                <td  border=1 valign=middle align=center bgcolor="#86decf" size=7 width=5>No.</td>
                                <td  border=1 valign=middle align=center bgcolor="#86decf" size=7 width=20>NPK</td>
                                <td  border=1 valign=middle align=center bgcolor="#86decf" size=7 width=50>Nama Anggota</td>
                                <td  border=1 valign=middle align=center bgcolor="#86decf" align=center size=7>HK</td>
                                <td  border=1 valign=middle align=center bgcolor="#86decf" align=center size=7>Nilai</td>
                                <td  border=1 valign=middle align=center bgcolor="#86decf" align=center size=7>100.000</td>
                                <td  border=1 valign=middle align=center bgcolor="#86decf" align=center size=7>50.000</td>
                                <td  border=1 valign=middle align=center bgcolor="#86decf" align=center size=7>20.000</td>
                                <td  border=1 valign=middle align=center bgcolor="#86decf" align=center size=7>10.000</td>
                                <td  border=1 valign=middle align=center bgcolor="#86decf" align=center size=7>5.000</td>
                                <td  border=1 valign=middle align=center bgcolor="#86decf" align=center size=7>2.000</td>
                                <td  border=1 valign=middle align=center bgcolor="#86decf" align=center size=7>1.000</td>
                                <td  border=1 valign=middle align=center bgcolor="#86decf" align=center size=7>500</td>
                                <td  border=1 valign=middle align=center bgcolor="#86decf" align=center size=7>100</td>

                            </tr>';
                    $j=0;
                    $total=0;
                    $total1=0;
                    $total2=0;
                    $total3=0;
                    $total4=0;
                    $total5=0;
                    $total6=0;
                    $total7=0;
                    $total8=0;
                    $total9=0;
                    $totalHk=0;
                    foreach ($result as $row2){
                        if ($row->kode_pt == $row2->kode_pt && $row1->npk_mandor == $row2->npk_mandor) {
                            $j++;
                            
                            $bpjs_kry = floatval($row2->p_jks_kry)+floatval($row2->p_jht_kry);
                            $jumlah = floatval($row2->nilai_hk)+floatval($row2->premi)+floatval($row2->t_jabatan)+floatval($row2->puding)+floatval($row2->t_makan)+floatval($row2->lembur)+floatval($row2->t_transport)-floatval($row2->pinalti) - floatval($bpjs_kry);
                            $nilai = $jumlah;

                            $nilai1 = floor(floatval($nilai / 100000));
                            $nilai = round(floatval($nilai % 100000),0);

                            $nilai2 = floor(floatval($nilai / 50000));
                            $nilai = round(floatval($nilai % 50000),0);

                            $nilai3 = floor(floatval($nilai / 20000));
                            $nilai = round(floatval($nilai % 20000),0);

                            $nilai4 = floor(floatval($nilai / 10000));
                            $nilai = round(floatval($nilai % 10000),0);

                            $nilai5 = floor(floatval($nilai / 5000));
                            $nilai = round(floatval($nilai % 5000),0);

                            $nilai6 = floor(floatval($nilai / 2000));
                            $nilai = round(floatval($nilai % 2000),0);

                            $nilai7 = floor(floatval($nilai / 1000));
                            $nilai = round(floatval($nilai % 1000),0);

                            $nilai8 = floor(floatval($nilai / 500));
                            $nilai = round(floatval($nilai % 500),0);

                            $nilai9 = floor(floatval($nilai / 100));
                            $nilai = round(floatval($nilai % 100),0);

                            $total+=$jumlah;
                            $total1+=$nilai1;
                            $total2+=$nilai2;
                            $total3+=$nilai3;
                            $total4+=$nilai4;
                            $total5+=$nilai5;
                            $total6+=$nilai6;
                            $total7+=$nilai7;
                            $total8+=$nilai8;
                            $total9+=$nilai9;
                            $html .='
                            <tr>
                                <td size=7 border=1 height=9 align=right valign=middle>'.$j.'</td>
                                <td size=7 border=1 align=center valign=middle>'.$row2->no_npk.'</td>
                                <td size=7 border=1 align=left valign=middle>'.$row2->nama.'</td>
                                <td size=7 border=1 align=right valign=middle>'.number_format($row2->hk, 1, ",", ".").'</td>
                                <td size=7 border=1 align=right valign=middle>'.number_format($jumlah, 0, ",", ".").'</td>
                                <td size=7 border=1 align=right valign=middle>'.$nilai1.'</td>
                                <td size=7 border=1 align=right valign=middle>'.$nilai2.'</td>
                                <td size=7 border=1 align=right valign=middle>'.$nilai3.'</td>
                                <td size=7 border=1 align=right valign=middle>'.$nilai4.'</td>
                                <td size=7 border=1 align=right valign=middle>'.$nilai5.'</td>
                                <td size=7 border=1 align=right valign=middle>'.$nilai6.'</td>
                                <td size=7 border=1 align=right valign=middle>'.$nilai7.'</td>
                                <td size=7 border=1 align=right valign=middle>'.$nilai8.'</td>
                                <td size=7 border=1 align=right valign=middle>'.$nilai9.'</td>';                           
                        }
                    }

                    


                    $html .="<tr>
                            <td border=1 align=center colspan=3 size=8>Total Keseluruhan mandor : ".$row->nama_mandor." </td>
                            <td border=1 align=right size=7>".number_format($totalHk, 1, ",", ".")."</td>
                            <td border=1 align=right size=7>".number_format($total, 0, ",", ".")."</td>
                            <td border=1 align=right size=7>".number_format($total1, 0, ",", ".")."</td>
                            <td border=1 align=right size=7>".number_format($total2, 0, ",", ".")."</td>
                            <td border=1 align=right size=7>".number_format($total3, 0, ",", ".")."</td>
                            <td border=1 align=right size=7>".number_format($total4, 0, ",", ".")."</td>
                            <td border=1 align=right size=7>".number_format($total5, 0, ",", ".")."</td>
                            <td border=1 align=right size=7>".number_format($total6, 0, ",", ".")."</td>
                            <td border=1 align=right size=7>".number_format($total7, 0, ",", ".")."</td>
                            <td border=1 align=right size=7>".number_format($total8, 0, ",", ".")."</td>
                            <td border=1 align=right size=7>".number_format($total9, 0, ",", ".")."</td>
                        </tr>         
                    </table> ";

                    
                }
            }

            array_push($arr, $row->npk_mandor);

            $p->htmltable($html);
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
$p->setHeader($txt);

$html = "<table>
            <tr><td border=0></td></tr>
            <tr><td border=0></td></tr>
        </table>";
$p->htmltable($html);



$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan Daftar Upah Kemandoran'.$date.'.pdf','D');
}else{
$p->output('Laporan Daftar Upah Kemandoran'.$date.'.pdf','I');
}
?>