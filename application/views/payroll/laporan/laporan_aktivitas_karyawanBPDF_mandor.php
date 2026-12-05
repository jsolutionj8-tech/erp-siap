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


    $nama_dept = "";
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
                    <td align=center  size=22 border=0>REKAP DAFTAR UPAH KEMANDORAN</td>
                <tr>
                <tr><td>&nbsp;</td></tr>
                <tr>
                    <td align=left  size=12 border=0>'.$site_name[0]->nama_pt.'&nbsp;'.$site_fullname['nama_pt'].'</td>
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
        $html = '<table width="100%"  border=1>                           
                        <tr repeat >
                            <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=7 width=5>No.</td>
                            <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=7 width=20>NPK Mandor</td>
                            <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=7 width=50>Nama Mandor</td>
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
                        </tr>';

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
        $GtotalHk = 0;
        $GtotalGPokok= 0;
        $GtotalTunj = 0;
        $GtotalPot = 0;
        $GtotalLembur = 0;
        $GtotalUangCuti = 0;
        $GtotalUangPisah = 0;
        $GtotalBpjs = 0;
        $Gtotal = 0;

        $i=1;
        foreach ($result as $row1){

                $tunj = floatval($row1->t_jabatan)+floatval($row1->t_makan)+floatval($row1->t_transport)+floatval($row1->t_jkk_prs)+floatval($row1->t_jht_prs)+floatval($row1->t_jp_prs)+floatval($row1->t_jkm_prs)+floatval($row1->t_jks_prs)+floatval($row1->t_lain);
                    
                $pot = floatval($row1->p_pinjaman)+floatval($row1->p_sp)+floatval($row1->p_kop)+floatval($row1->p_makan)+floatval($row1->t_jkk_prs)+floatval($row1->t_jht_prs)+floatval($row1->t_jp_prs)+floatval($row1->t_jkm_prs)+floatval($row1->t_jks_prs)+floatval($row1->p_lain);
                
                $bpjs = floatval($row1->p_jks_kry)+floatval($row1->p_jht_kry)+floatval($row1->p_jp_kry);
                $totalHk += floatval($row1->hk);
                $totalGPokok += floatval($row1->gpok);
                $totalTunj += $tunj;
                $totalPot += $pot;
                $totalJumlah += $total;
                $total = floatval($row1->gpok)+floatval($row1->lembur)+floatval($row1->uang_cuti)+floatval($row1->uang_pisah)+$tunj-$pot-$bpjs;

                $html .= '
                    
                        <tr>
                            <td align=left  size=7 border=1 >'.$i.'</td>
                            <td size=7 width=10 border=1> '.$row1->npk_mandor.'</td>
                            <td size=7 width=10 border=1> '.$row1->nama_mandor.'</td>
                             <td size=7 border=1 align=right valign=middle>'.number_format($row1->hk, 1, ",", ".").'</td>
                            <td size=7 border=1 align=right valign=middle>'.number_format($row1->gpok, 0, ",", ".").'</td>
                            <td size=7 border=1 align=right valign=middle>'.number_format($tunj, 0, ",", ".").'</td>
                            <td size=7 border=1 align=right valign=middle>'.number_format($pot, 0, ",", ".").'</td>
                            <td size=7 border=1 align=right valign=middle>'.number_format($row1->lembur, 0, ",", ".").'</td>
                            <td size=7 border=1 align=right valign=middle>'.number_format($row1->uang_pisah, 0, ",", ".").'</td>
                            <td size=7 border=1 align=right valign=middle>'.number_format($row1->uang_cuti, 0, ",", ".").'</td>
                            <td size=7 border=1 align=right valign=middle>'.number_format($bpjs, 0, ",", ".").'</td>
                            <td size=7 border=1 align=right valign=middle>'.number_format($total, 0, ",", ".").'</td>';
                        
                        // <tr>
                        //     <td colspan=2 align=left  size=9 border=0011>Departemen</td>
                        //     <td colspan=11 size=9 border=0110> :'.$nama_dept.'</td>
                        // <tr>';
                
                             $border = "0100";
                            if (($i%16) == 0) {
                                $border = "0110";
                            }    
                            if (($i%2)==0) {
                                $html .='<td size=11 border='.$border.' align=right valign=bottom>'.$i.'______</td>
                                        </tr>';
                            }else{
                                $html .='<td size=11 border='.$border.' align=left valign=bottom>'.$i.'______</td>
                                        </tr>';
                            }



              

                $i++;
                $GtotalHk += round($row1->hk,1);
                $GtotalGPokok+= round($row1->gpok);

                $GtotalTunj += round($tunj);
                $GtotalPot += round($pot);
                $GtotalLembur += round($row1->lembur);
                $GtotalUangCuti += round($row1->uang_cuti);
                $GtotalUangPisah += round($row1->uang_pisah);
                $GtotalBpjs += round($bpjs);
                $Gtotal += round($total);
                
      
        }
        $html .= '
                    
                        <tr>
                            <td align=left  size=7 border=1 colspan=3>Total keseluruhan</td>

                             <td size=7 border=1 align=right valign=middle>'.number_format($GtotalHk, 1, ",", ".").'</td>
                            <td size=7 border=1 align=right valign=middle>'.number_format($GtotalGPokok, 0, ",", ".").'</td>
                            <td size=7 border=1 align=right valign=middle>'.number_format($GtotalTunj, 0, ",", ".").'</td>
                            <td size=7 border=1 align=right valign=middle>'.number_format($GtotalPot, 0, ",", ".").'</td>
                            <td size=7 border=1 align=right valign=middle>'.number_format($GtotalLembur, 0, ",", ".").'</td>
                            <td size=7 border=1 align=right valign=middle>'.number_format($GtotalUangPisah, 0, ",", ".").'</td>
                            <td size=7 border=1 align=right valign=middle>'.number_format($GtotalUangCuti, 0, ",", ".").'</td>
                            <td size=7 border=1 align=right valign=middle>'.number_format($GtotalBpjs, 0, ",", ".").'</td>
                            <td size=7 border=1 align=right valign=middle>'.number_format($Gtotal, 0, ",", ".").'</td> </tr>';
          $html .="</table> ";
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
        $p->output('Laporan rekap Daftar Upah Kemandoran .pdf','D');
    }else{
        $p->output('Laporan rekap Daftar Upah Kemandoran.pdf','I');
    } 
}
?>