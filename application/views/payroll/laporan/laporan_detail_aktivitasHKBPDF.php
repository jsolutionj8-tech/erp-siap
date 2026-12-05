<?php 
ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION
$judul=$status_karyawan;
if($judul == '3'){
    $judul='Aktifitas Karyawan (KHT)';
}else if ($judul =='4'){
     $judul='Aktifitas Karyawan (KHL)';
}else{
     $judul='Aktifitas Karyawan (KHL & KHT)';
}
$p = new PDF();
if($export == 'excel'){
    header("Content-type: application/vdn-ms-excel");
    header("Content-Disposition: attachment; filename= ".$no_ba.".xls");
}

// Insert a dynamic image from a URL

$i = 1;
$full_hk = 0;
$full_nilai_hk = 0;
$full_fisik = 0;
$full_premi = 0;
$full_puding = 0;
$full_tunjangan_jabatan = 0;
$full_tunjangan_transport = 0;
$full_lembur = 0;
$full_total = 0;

$arr = array();
$grand_hk = 0;
$grand_nilaihk =0;
$grand_premi = 0;
$grand_jabatan = 0;
$grand_transport =0;
$grand_puding = 0;
$grand_lembur = 0;
$grand_pinalti =0;
$grand_lembur =0;
$grand_puding =0;
$grand_bpjs = 0;
 
foreach ($result as $row) {
    if (!in_array($row->mandor_asal, $arr)) {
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
        $html = '
                        <table width="100%"  border=1>                           
                            <tr repeat >
                                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=7 width=10>No.</td>
                                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=7 width=10>Tanggal</td>
                                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=7 width=10>Lokasi</td>
                                <td width=10 rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=7>Aktivitas</td>
                                <td width=30 rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=7>Keterangan</td>
                                <td colspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=7 width=10>HK</td>
                                <td border=1 valign=middle align=center bgcolor="#86decf" size=6 width=10>Fisik</td>
                                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=7 width=15>Premi</td>
                                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=7 width=15>T.Jabt</td>
                                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=7 width=15>T.Trspt</td>
                                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=7 width=15>Pding</td>
                                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=7 width=15>Lmbur</td>
                                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=7 width=15>Pinalti</td>
                                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=7 width=15>BPJS</td>
                                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=7 width=15>Jumlah</td>
                                <td colspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=7 width=20>No.SKB / Keterangan</td>
                            </tr>
                            <tr repeat>
                                <td width=10 border=1 bgcolor="#86decf" align=center size=7 width=10>HK</td>
                                <td width=10 border=1 bgcolor="#86decf" align=center size=7>Nilai</td>
                                <td border=1 bgcolor="#86decf" align=center size=7>Satuan</td>
                                <td width=30 border=1 bgcolor="#86decf" align=center size=7>Barcode</td>
                                <td width=10  border=1 bgcolor="#86decf" align=center size=7>Qty</td>
                            </tr>';
        $txt = '<table width="100%" align=center>
                    <tr>
                        <td align=center  size=22 border=0>'.$judul.'</td>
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
            if($export !='excel'){
                $p->setHeader($txt);
                $p->setFooter('');   
                $p->SetMargins(5,12,5,20);
                $p->AddPage('L');
                $p->setfont('times','',10);
                $p->text(2,"",2,'C');
                $p->setType('Pay_rpt2.3');
            }
            
            $arr_mandor=array();
            foreach ($result as $row1){  
                if ($row->mandor_asal == $row1->mandor_asal && $row->kode_pt == $row1->kode_pt && !in_array($row1->mandor_asal.$row1->kode_pt, $arr_mandor) )  {
                   $html .='
                            <tr>
                                <td align=left  size=7 border=1>'.$i.'</td>
                                <td colspan=1 align=left  size=7 border=1011>Mandor</td>
                                <td colspan=16 size=7 width=10 border=1110> :'.$row1->mandor_asal.'----->'.$row1->nama_mandor.'</td>
                            <tr>';
                    $i++;

                    $j=0;
                    $total_hk=0;
                    $total_nilai_hk=0;
                    $total_fisik=0;
                    $total_premi=0;
                    $total_tunjangan_jabatan=0;
                    $total_tunjangan_transport=0;
                    $total_puding=0;
                    
                    $total_lembur=0;
                    $total_jumlah=0;
                    $total_pinalti=0;
                    $total_bpjs=0;
                    $arr_kar=array();
                    foreach ($result as $row2){
                        if ($row->kode_pt == $row2->kode_pt && $row1->mandor_asal == $row2->mandor_asal && !in_array($row2->mandor_asal.$row2->kode_pt.$row2->no_npk, $arr_kar))   {
                            array_push($arr_kar, $row2->mandor_asal.$row2->kode_pt.$row2->no_npk);
                            $j++;    

                            $html .='<tr>
                                        <td align=left  size=7 border=1>'.$j.'</td>
                                        <td colspan=1 align=left  size=7 border=1011>NPK. </td>
                                        <td colspan=16 size=7 width=10 border=1110>'.$row2->no_npk.'----->'.$row2->nama.'</td>
                                    <tr>';
                            $x=0;
                            foreach ($result as $row3){
                                if ($row->kode_pt == $row3->kode_pt && $row1->mandor_asal == $row3->mandor_asal && $row2->no_npk == $row3->no_npk) {
                                    $x++;    

                                    if (floatval($row3->hk) == 0) {
                                        $row3->hk = $row3->gaji_pokok;
                                    }
                                    $bpjs = floatval($row3->p_jht_kry)  + floatval($row3->p_jks_kry);
                                    $jum = floatval($row3->t_transport)+floatval($row3->nilai_hk)+floatval($row3->premi)+floatval($row3->t_jabatan)+floatval($row3->t_makan)+floatval($row3->puding)+floatval($row3->lembur) - floatval($row3->pinalti) - floatval($bpjs);

                                    $html .='<tr>
                                                <td rowspan=2 align=left  size=6 border=1>'.$x.'</td>
                                                <td rowspan=2  colspan=1 align=left  size=6 border=1>'.$row3->tgl_register.'</td>
                                                <td rowspan=2  colspan=1 align=left  size=6 border=1>'.$row3->kode_blok.'</td>
                                                <td rowspan=2  colspan=1 align=left  size=6 border=1>'.$row3->kode_activity.'</td>
                                                <td colspan=1 align=left  size=6 border=1>'.$row3->nama_pekerjaan.'</td>
                                                <td rowspan=2 align=right  size=6 border=1>'.number_format($row3->hk, 1, ",", ".").'</td>
                                                <td rowspan=2 align=right  size=6 border=1>'.number_format($row3->nilai_hk, 0, ",", ".").'</td>
                                                <td align=right  size=6 border=1>'.$row3->fisik_hasil.'</td>
                                                <td rowspan=2 align=right  size=6 border=1>'.number_format($row3->premi, 0, ",", ".").'</td>
                                                <td rowspan=2 align=right  size=6 border=1>'.number_format($row3->t_jabatan, 0, ",", ".").'</td>
                                                <td rowspan=2 align=right  size=6 border=1>'.number_format($row3->t_transport, 0, ",", ".").'</td>
                                                <td rowspan=2 align=right  size=6 border=1>'.number_format(floatval($row3->puding)+floatval($row3->t_makan), 0,",", ".").'</td>
                                                <td rowspan=2 align=right  size=6 border=1>'.number_format($row3->lembur, 0, ",", ".").'</td>
                                                <td rowspan=2 align=right  size=6 border=1>'.number_format($row3->pinalti, 0, ",", ".").'</td>
                                                <td rowspan=2 align=right  size=6 border=1>'.number_format($bpjs, 0, ",", ".").'</td>
                                                <td rowspan=2 align=right  size=6 border=1>'.number_format($jum, 0, ",", ".").'</td>
                                                <td colspan=2 align=right  size=6 border=1>'.$row3->no_fkb.'</td>
                                            </tr>
                                            <tr>
                                                <td>'.$row3->id_posting.'</td>
                                                <td align=center>'.$row3->satuan_hasil.'</td>
                                                <td align=right  size=6 border=1>'.$row3->kode_barcode.'</td>
                                                <td align=right  size=6 border=1>'.$row3->fisik_barang.'</td>
                                            </tr>';

                                    $total_hk += $row3->hk;
                                    $total_nilai_hk += $row3->nilai_hk;
                                    $total_fisik += $row3->fisik_hasil;
                                    $total_premi += $row3->premi;
                                    $total_tunjangan_jabatan += $row3->t_jabatan;
                                    $total_tunjangan_transport += $row3->t_transport;
                                    $total_puding += floatval($row3->puding)+floatval($row3->t_makan);
                                    $total_lembur += $row3->lembur;
                                    $total_jumlah += $jum;
                                    $total_pinalti +=$row3->pinalti;
                                    $total_bpjs +=$bpjs;
                                }
                            }
                        }
                    }


                    array_push($arr_mandor, $row1->mandor_asal.$row1->kode_pt);
                    

                    $grand_hk += $total_hk;
                    $grand_nilaihk +=$total_nilai_hk;
                    $grand_premi += $total_premi;
                    $grand_jabatan += $total_tunjangan_jabatan;
                    $grand_transport +=$total_tunjangan_transport;
                    $grand_puding += $total_puding;
                    $grand_lembur += $total_lembur;
                    $grand_pinalti +=$total_pinalti;
                    $grand_bpjs += $total_bpjs;
         
                    $html .="<tr>
                            <td border=1 align=center colspan=5 size=7 >Total Keseluruhan mandor : ".$row->nama_mandor." </td>
                            <td border=1 align=right size=6 >".number_format($total_hk, 1, ",", ".")."</td>
                            <td border=1 align=right size=6 >".number_format($total_nilai_hk, 0, ",", ".")."</td>
                            <td border=1 align=right size=6 >".number_format($total_fisik, 0, ",", ".")."</td>
                            <td border=1 align=right size=6 >".number_format($total_premi, 0, ",", ".")."</td>
                            <td border=1 align=right size=6 >".number_format($total_tunjangan_jabatan, 0, ",", ".")."</td>
                            <td border=1 align=right size=6 >".number_format($total_tunjangan_transport, 0, ",", ".")."</td>
                            <td border=1 align=right size=6 >".number_format($total_puding, 0, ",", ".")."</td>
                            <td border=1 align=right size=6 >".number_format($total_lembur, 0, ",", ".")."</td>
                            <td border=1 align=right size=6 >".number_format($total_pinalti, 0, ",", ".")."</td>
                            <td border=1 align=right size=6 >".number_format($total_bpjs, 0, ",", ".")."</td>
                            <td border=1 align=right size=6 >".number_format($total_jumlah, 0, ",", ".")."</td>
                            <td border=1 align=right size=6 >&nbsp;</td>
                            <td border=1 align=right size=6 >&nbsp;</td>

                        </tr>         
                     ";

                    
                }
            }

            $full_hk += $total_hk;
            $full_nilai_hk += $total_nilai_hk;
            $full_premi += $total_premi;
            $full_tunjangan_jabatan += $total_tunjangan_jabatan;
            $full_tunjangan_transport += $total_tunjangan_transport;
            $full_puding += $total_puding;
            $full_lembur += $total_lembur;
            $full_total += $total_jumlah;
            array_push($arr, $row->mandor_asal);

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
if(!($export == 'excel')){
$p->setHeader($txt);
$p->setFooter('');   
$p->SetMargins(5,12,5,20);
$p->AddPage('L');
$p->setfont('times','',10);
$p->text(2,"",2,'C');

$p->setType('Pay_rpt2.3');

$grand_total = $grand_nilaihk + $grand_premi + $grand_jabatan + $grand_transport + $grand_lembur + $grand_puding ;
$html = "<table>
                <tr><td border=0 style=bold>Total HK</td><td border=0 style=bold>".number_format($grand_hk, 1, ",", ".")."</td><td border=0 style=bold align=right>Nilai HK</td><td border=0 style=bold>".number_format($grand_nilaihk, 0, ",", ".")."</td></tr>
                <tr><td colspan=3 style=bold align=right>Premi</td><td border=0 style=bold align=right>".number_format($grand_premi, 0, ",", ".")."</td></tr>
                <tr><td colspan=3 style=bold align=right>Jabatan</td><td border=0 style=bold align=right>".number_format($grand_jabatan, 0, ",", ".")."</td></tr>
                <tr><td colspan=3 style=bold align=right>Transport</td><td border=0 style=bold align=right>".number_format($grand_transport, 0, ",", ".")."</td></tr>
                <tr><td colspan=3 style=bold align=right>Lembur</td><td border=0 style=bold align=right>".number_format($grand_lembur, 0, ",", ".")."</td></tr>
                <tr><td colspan=3 style=bold align=right>Puding</td><td border=0 style=bold align=right>".number_format($grand_puding, 0, ",", ".")."</td></tr>
                <tr><td colspan=3 style=bold align=right>Pinalti</td><td border=0 style=bold align=right>".number_format($grand_pinalti, 0, ",", ".")."</td></tr>
                <tr><td colspan=3 style=bold align=right>BPJS</td><td border=0 style=bold align=right>".number_format($grand_bpjs, 0, ",", ".")."</td></tr>
                <tr><td colspan=3 style=bold align=right>GRAND TOTAL</td><td border=0 style=bold align=right>".number_format($grand_total, 0, ",", ".")."</td></tr>
            </table>";

    $p->htmltable($html);
}

if($export =='excel'){
        $html = str_replace("width=",".",$html);
        $html = str_replace("height=7","height=35",$html);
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