<?php ini_set('memory_limit', '-1');
require_once('lib/lib.php');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";

##PARAM VALIDATION
$p = new PDF();

$txt = '<table width="100%" border=0>
                <tr>         
                        <td align=center  colspan=3 size=21 border=0 height=7>Rekap Time Plan Pabrik</td>
                </tr> 
                <tr><td>&nbsp;</td></tr>
                <tr>
                    <td size=8 style=bold>'.$site_fullname['nama_pt'].'</td>
                    <td size=8 style=bold align=right>Bulan: '.$this->tool_model->bulanIndo($bulan).'</td>
                    <td size=8 style=bold align=right>Tahun: '.$tahun.'</td>
                </tr>           
            </table>';

$txt2 ='<table width=100% border=0>
            <tr>    
                <td bgcolor=#FA002A width=10></td><td> : Belum Dikerjakan</td>
                <td bgcolor=#00FA08 width=10> </td><td> : Sudah Dikerjakan</td>';
$p->setHeader($txt);
$p->setFooter($txt2); 
$p->SetMargins(5,12,5,20);
$p->AddPage('L');
$p->text(2,"",2,'C');
$p->setType('pabrik_rpt2.1');
$html = ''; 
$html .= '
        <table width="100%" border=0>
          
            <tr repeat>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=5>No</td>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>Asset</td>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=40>Nama Alat</td>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=5>Frq</td>

            ';
$kalender= CAL_GREGORIAN;
$bulan = $bulan;
$tahun = $tahun;
$hari = cal_days_in_month($kalender, $bulan, $tahun);
$data=array();
for ($i=1; $i <= $hari; $i++) { 
    $data['total_jam'][$i]=0;

    $html .= '<td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=5>'.$i.'</td>';
}
$html .= '</tr>';
$i=1;
$colspan=$hari +1;

foreach ($firstlevel as $row) {
    $html .="<tr>
            <td border=1>".$i."</td>
            <td border=1 colspan=2 align=left  valign=middle size=6 style=bold>".$row->no_asset." </td>
            <td border=1 size=6 style=bold valign=middle colspan=".$colspan.">".$row->nama_alat."</td>

        </tr>";  
    $firstPt = $row->kode_pt;
    $firstAsset= $row->no_asset;
    $j=1;
    foreach ($secondlevel as $row2) {
        $secondPt = $row2->kode_pt;
        $secondAsset=$row2->no_asset;
        $secondMaintain = $row2->kode_maintenance;
        $a = trim($firstPt)==trim($secondPt);
        $b = $firstAsset == $secondAsset;
        if ($a & $b){
             $html .="<tr>
                        <td border=1 align=center valign=middle align=right size=6>".$j."</td>
                        <td border=1 align=center valign=middle size=6>".$row2->kode_maintenance."</td>
                        <td border=1 align=left valign=middle size=6>".$row2->nama_maintenance."</td>
                        <td border=1 align=right valign=middle size=6>".$row2->periode."</td>
                        ";
                    for ($k=1; $k <= $hari; $k++) { 
                        $time = '';
                        $date =$k;
                        if (strlen($k) == 1){
                            $date='0'.$date;
                        }
                        $firstTglPlan = $date."/".$bulan."/".$tahun;
                        foreach ($thirdlevel as $row3) {
                            $thirdPt = $row3->kode_pt;
                            $thirdAsset = $row3->no_asset;
                            $thirdTglPlan =$row3->tgl_plan;
                            $thirdMaintain = $row3->kode_maintenance;
                            $a = $firstPt == $thirdPt;
                            $b = $firstAsset == $thirdAsset;
                            $c = $firstTglPlan == $thirdTglPlan;
                            $d = $secondMaintain == $thirdMaintain;
                            if ($a && $b && $c && $d){
                                if ($row3->status == '1'){
                                    $time ='00:00';
                                }else{
                                    $jam = $waktu[0];
                                    $menit = $waktu[1];
                                    if ($row3->time != '' ){
                                        $data['total_jam'][$k] += $this->tool_model->explode_time($row3->time);
                                        $time =$row3->time;
                                    }
                                    
                                }     
                            }
                        }
                        $html .="<td border=1 align=center  align=right size=5 valign=middle style=bold>".$time."</td>";
                    }
            $j++;
        }

        
    }
 $i++;
 }
$html .="<tr>
            <td border=1 colspan=4 align=right  valign=middle align=right style=bold size=5 >TOTAL</td>";
for ($n=1; $n <= $hari; $n++) { 
    
    $html .= '<td border=1 valign=middle align=center size=5 style=bold width=5>'.$this->tool_model->second_to_hhmm($data['total_jam'][$n]).'</td>';
}


$p->htmltable($html);



$date =  date('H:i');
if($print == 'print'){
    $p->output('Laporan setup mesin pabrik'.$date.'.pdf','D');
}else{
    $p->output('Laporan setup mesin pabrik'.$date.'.pdf','I');
}
?>