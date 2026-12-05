<?php ini_set('memory_limit', '-1');

function explode_time($time) { //explode time and convert into seconds
        $time = explode(':', $time);
        $time = $time[0] * 3600 + $time[1] * 60;
        return $time;
}

function second_to_hhmm($time) { //convert seconds to hh:mm
        $hour = floor($time / 3600);
        $minute = strval(floor(($time % 3600) / 60));
        if ($minute == 0) {
            $minute = "00";
        } else {
            $minute = $minute;
        }
        $time = $hour . ":" . $minute;
        return $time;
}
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();
// Insert a dynamic image from a URL

//set header
$nama_pt = "";
if(isset($result[0])){ 
    $nama_pt = $result[0]->nama_pt;
}

$txt = '<table width="100%" align=center>
            <tr>
                <td align=center  size=22 border=0>Preventif Schedule Maintenance Teknik</td>
            <tr>
        </table>
        <table width="100%" border="0">
            <tr>
                <td colspan=8 size=9>&nbsp;</td>
            </tr>
        </table>
        <table width="100%" border="0">
            <tr>
                <td colspan=4 size=9>'.$nama_pt.'</td>
                <td size=9>Periode : </td>
                <td size=9 align=right>'.$first_date.' s/d </td>
                <td size=9 align=left>'.$end_date.'</td>
            </tr>
        </table>';


$p->setHeader($txt);
$p->setFooter('');   
$p->SetMargins(5,12,5,20);
$p->AddPage('P');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
//
$p->setType('Tek_trans1.1');
//set table heading


$html = '
    <table width="100%">                           
        <tr repeat>
            <td rowspan=2 colspan=6 border=1 valign=middle align=center bgcolor="#86DECF" size=9>Tanggal</td>
            <td rowspan=2 colspan=3 border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=30>Nama Alat</td>
            <td rowspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9>Trade</td>
            <td rowspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9 >FRQ</td>
            <td colspan=3 border=1 valign=middle align=center bgcolor="#86DECF" size=9>Plan</td>
            <td colspan=4 border=1 valign=middle align=center bgcolor="#86DECF" size=9>Realisasi</td>
            <td rowspan=2 colspan=3 border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=30 >Worker</td>
        </tr>
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>Hour</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>Man</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>MH</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>Tanggal</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>Hour</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>Man</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>MH</td>
        </tr>';


$arr = array();
$o = 1;
foreach ($result as $row) {
    if (!in_array($row->tanggal_plan, $arr)) {
        $html .= '<tr bgcolor="#CFF266">
            <td border=1 size=7 align=right width="10">'.$o.'</td>
            <td colspan=20 border=1 size=7 align=left>'.$row->tanggal_plan.'</td>
        </tr>';
        $o++;
        $arr1 = array();
        $x = 1;
        foreach ($result as $row1){
            if ($row1->tanggal_plan == $row->tanggal_plan) {

                if (!in_array($row1->no_asset, $arr1)) {
                    $html .= '<tr>
                        <td colspan=2 border=1 size=7 align=right>'.$x.'</td>
                        <td colspan=7 border=1 size=7 align=center bgcolor="#66CAF2">'.$row1->no_asset.'</td>
                        <td colspan=5 border=1 size=7 align=left bgcolor="#66CAF2">'.$row1->nama_alat.'</td>
                        <td colspan=7 border=1 size=7 align=left bgcolor="#66CAF2"></td>
                    </tr>';
                    $x++;
                    
                    $arr2 = array();
                    $y = 1;
                    $p_total = 0;
                    $r_total = 0;
                    foreach ($result as $row2){
                        if ($row->tanggal_plan == $row2->tanggal_plan && $row2->no_asset == $row1->no_asset) {
                            if (!in_array($row2->kode_maintenance, $arr2)) {
                                if (empty($row2->ptime)) {
                                    $row2->ptime = '00:00';
                                }

                                if (empty($row2->time)) {
                                    $row2->time = '00:00';
                                }

                                $p_multiply = explode_time($row2->ptime) * $row2->pman;
                                $p_total += $p_multiply;

                                $r_multiply = explode_time($row2->time) * $row2->man;
                                $r_total += $r_multiply;
                                $html .= '<tr>
                                    <td colspan=3 border=1 size=7 align=right>'.$y.'</td>
                                    <td colspan=2 border=1 size=7 align=center width=10>'.$row2->kode_maintenance.'</td>
                                    <td colspan=4 border=1 size=7 align=center>'.$row2->nama_maintenance.'</td>
                                    <td border=1 size=7 align=center>'.$row2->kode_kerja.'</td>
                                    <td border=1 size=7 align=center>'.$row2->periode.'</td>
                                    <td border=1 size=7 align=right>'.$row2->ptime.'</td>
                                    <td border=1 size=7 align=center>'.$row2->pman.'</td>
                                    <td border=1 size=7 align=right>'.second_to_hhmm($p_multiply).'</td>
                                    <td border=1 size=7 align=center>'.$row2->tanggal_real.'</td>
                                    <td border=1 size=7 align=right>'.$row2->time.'</td>
                                    <td border=1 size=7 align=center>'.$row2->man.'</td>
                                    <td border=1 size=7 align=right>'.second_to_hhmm($r_multiply).'</td>
                                    <td border=1011 size=7 align=right>/</td>
                                    <td border=1010 size=7 align=right>/</td>
                                    <td border=1110 size=7 align=right>&nbsp;</td>
                                </tr>';
                                $y++;
                                array_push($arr2, $row2->kode_maintenance);
                            }
                        }
                    }
                    $html .= '<tr>
                                    <td colspan=10 border=1 size=7 align=right>&nbsp;</td>
                                    <td colspan=3 border=1 size=7 align=right style=bold>Jumlah Plan :</td>
                                    <td border=1 size=7 align=right>'.second_to_hhmm($p_total).'</td>
                                    <td colspan=3 border=1 size=7 align=right style=bold>Jumlah Real :</td>
                                    <td border=1 size=7 align=right>'.second_to_hhmm($r_total).'</td>
                                    <td colspan=3 border=1 size=7 align=right>&nbsp;</td>
                                </tr>';
                    array_push($arr1, $row1->no_asset);
                }
            }   
        }
        array_push($arr, $row->tanggal_plan);
    }
}

 
$p->htmltable($html);
$date =  date('H:i');
$p->output('Laporan Trans Preventive Teknik'.$date.'.pdf','I');

?>