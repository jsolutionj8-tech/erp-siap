<?php ini_set('memory_limit', '-1');

require_once('lib/lib.php');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
if ($export == 'excel'){
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=Laporan so detail.xls");
}else{
    global $txt;
    $print ="";

    ##PARAM VALIDATION
    $p = new PDF();
    $txt = '<table width="100%" border=0>
                    <tr>         
                            <td align=center  colspan=3 size=21 border=0 height=7>Report Absensi Karyawan</td>
                    </tr> 
                    <tr><td>&nbsp;</td></tr>
                    <tr>
                        <td size=8 style=bold align=right>Bulan: '.$this->tool_model->bulanIndo($bulan).'</td>
                        <td size=8 style=bold align=right>Tahun: '.$tahun.'</td>
                    </tr>           
                </table>';

    $p->setHeader($txt);
    $p->setFooter(''); 
    $p->SetMargins(5,12,5,20);
    $p->AddPage('L');
    $p->text(2,"",2,'C');
    $p->setType('Pay_rpt5.1');
}
$html = ''; 
$html .= '
        <table width="100%" border=0>
          
            <tr repeat>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=5>No</td>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>NPK</td>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=30>Nama</td>

            ';
$kalender= CAL_GREGORIAN;
$bulan = $bulan;
$tahun = $tahun;
$hari = cal_days_in_month($kalender, $bulan, $tahun);
for ($i=1; $i <= $hari; $i++) { 
    $tgl=$i;
    if (strlen($i) == 1){
        $tgl='0'.$i;
    }
    $tanggal = $tgl."/".$bulan."/".$tahun;
    $bgcolor = '#86DECF';
    $html .= '<td border=1 valign=middle align=center bgcolor="'.$bgcolor.'" size=9 width=5>'.str_pad($i, 2, "0", STR_PAD_LEFT).'</td>';
}
$html .= '</tr>';

$colspan=$hari+3;
$arr = array();

foreach ($result as $row) {
    if (!in_array($row->kode_pt, $arr)) {
        $html .="<tr>
            <td border=1 align=left bgcolor='#66CAF2' size=7 style=bold colspan=".$colspan.">".$row->kode_pt." -- ".$row->nama_pt." </td>
        </tr>";  

        $i=1;
        $arr2 = array();
        foreach ($result as $row2) {
            if (!in_array($row2->no_npk, $arr2)) {
                $html .="<tr>
                    <td border=1 align=left size=7>".$i." </td>
                    <td border=1 align=left size=7>".$row2->no_npk."</td>
                    <td border=1 align=left size=7>".$row2->nama."</td>
              ";  

                
                for ($k=1; $k <= $hari; $k++) { 
                    $color = '#FFFFFF';
                    $date = $k;
                    $kode_absen = "";
                    $jam_masuk = "";
                    $jam_keluar = "";
                    foreach ($result as $row3) {
                            
                        if ($row3->no_npk == $row2->no_npk && $row3->kode_pt == $row->kode_pt) {
                            $date='0'.$date;
                            $day_register = date('d', strtotime($row3->tgl_register));
                            $month_register = date('m', strtotime($row3->tgl_register));
                            $year_register = date('Y', strtotime($row3->tgl_register));
                            if ($k == ltrim($day_register, '0') 
                                && ltrim($bulan, '0') == ltrim($month_register, '0') 
                                && ltrim($tahun, '0') == ltrim($year_register, '0')) {
                                $kode_absen = $row3->kode_absen;
                                $color ='#00FA08';
                                if ($row3->kode_absen != 'K' || $row3->kode_absen != 'DL') {
                                    $color ='#90EE90';

                                }else{
                                    $kode_absen = "";
                                    if ($row3->jam_masuk != '' && $row3->menit_masuk != '') {
                                        $jam_masuk = $row3->jam_masuk.':'.$row3->menit_masuk;
                                    }

                                    if ($row3->jam_keluar != '') {
                                        $jam_keluar = $row3->jam_keluar.':'.$row3->menit_keluar;
                                    }
                                }

                                

                            }

                        }
                    }
                    $html .="<td border=1 align=center  align=center size=5 bgcolor=".$color.">".$kode_absen."</br></br>".$jam_masuk."</br>".$jam_keluar."</td>";
                }

                $i+=1;
                array_push($arr2, $row2->no_npk);
            }
        }
        array_push($arr, $row->kode_pt);
    }
}

// foreach ($result as $row) {
//     $html .="<tr>
//             <td border=1>".$i."</td>
//             <td border=1 colspan=2 align=left   size=7 style=bold>".$row->nama." </td>
//             <td border=1 size=7 style=bold colspan=".$colspan.">".$row->nama_alat."</td>

//         </tr>";  
//     $firstPt = $row->kode_pt;
//     $firstAsset= $row->no_asset;
//     $j=1;
//     foreach ($secondlevel as $row2) {
//         $secondPt = $row2->kode_pt;
//         $secondAsset=$row2->no_asset;
//         $secondMaintain = $row2->kode_maintenance;
//         $a = trim($firstPt)==trim($secondPt);
//         $b = $firstAsset == $secondAsset;
//         if ($a & $b){
//              $html .="<tr>
//                         <td border=1 align=center  align=right size=7>".$j."</td>
//                         <td border=1 align=center size=7>".$row2->kode_maintenance."</td>
//                         <td border=1 align=left size=7>".$row2->nama_maintenance."</td>
//                         <td border=1 align=right size=7>".$row2->periode."</td>
//                         ";
//                     for ($k=1; $k <= $hari; $k++) { 
//                         $color = '#FFFFFF';
//                         $date =$k;
//                         if (strlen($k) == 1){
//                             $date='0'.$date;
//                         }
//                         $firstTglPlan = $date."/".$bulan."/".$tahun;
//                         foreach ($thirdlevel as $row3) {
//                             $thirdPt = $row3->kode_pt;
//                             $thirdAsset = $row3->no_asset;
//                             $thirdTglPlan =$row3->tgl_plan;
//                             $thirdMaintain = $row3->kode_maintenance;
//                             $a = $firstPt == $thirdPt;
//                             $b = $firstAsset == $thirdAsset;
//                             $c = $firstTglPlan == $thirdTglPlan;
//                             $d = $secondMaintain == $thirdMaintain;
//                             if ($a && $b && $c && $d){
//                                 if ($row3->status == '1'){
//                                     $color ='#FA002A';
//                                 }else{
//                                     $color ='#00FA08';
//                                 }     
//                             }
//                         }
//                         $html .="<td border=1 align=center  align=right size=7 bgcolor=".$color."></td>";
//                     }
//             $j++;
//         }

        
//     }
// $i++;
// }


if ($export == 'excel'){
    $html = str_replace('width=', '.', $html);
    echo $html;
}else{
    $p->htmltable($html);
    $date =  date('H:i');
    if($print == 'print'){
        $p->output('Laporan setup mesin pabrik'.$date.'.pdf','D');
    }else{
        $p->output('Laporan setup mesin pabrik'.$date.'.pdf','I');
    }   
}

?>