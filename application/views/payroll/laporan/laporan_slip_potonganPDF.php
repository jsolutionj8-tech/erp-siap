<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();
// Insert a dynamic image from a URL

    //set header

if (!empty($slip_gaji)) {
    $arr0 = array();
    foreach ($slip_gaji as $row) {
         if (!in_array($row->no_npk, $arr0)) {
        $txt = '<table width="100%" align=center>
                    <tr>
                        <td colspan=2 align=center size=20 border=0>SLIP PENDAPATAN & POTONGAN LAIN LAIN</td>
                    <tr>
                    <tr> 
                        <td width=28>&nbsp;</td>
                        <td align=left  size=8 border=0>&nbsp;</td>
                    <tr>
                </table>

            <table>
                <tr>
                    <td align=left  size=9 border=0 width="25px">NPK</td>
                    <td size=9>:</td>
                    <td size=9 width=10>'.$row->no_npk.'</td>
                    <td size=9 align=center>---></td>
                    <td size=9>:</td>
                    <td size=9>'.$row->nama_anggota.'</td>
                <tr>
                <tr>
                    <td align=left  size=9 border=0 width="25px">JABATAN</td>
                    <td size=9>:</td>
                    <td colspan=4 size=9 width=10>'.$row->bagian.'</td>
                <tr>
            </table> ';
        $p->setHeader($txt);
        $p->setFooter(''); 
        $p->SetMargins(5,12,5,15);
        $p->AddPage('P','custom');
        $p->setfont('times','',10);
        $p->text(2,"",2,'C');
        $p->setType('Pay_rpt2.7');

        //set table heading
        $html = '
            <table width="100%"  border=1>                           
                <tr>
                    <td border=1011 width=10></td>
                    <td colspan=5 border=1110 valign=center align=center size=8>PENDAPATAN</td>
                    <td border=1011 width=10></td>
                    <td colspan=5 border=1110 valign=center align=center size=8>POTONGAN</td>
                </tr>';

        $p_total = 0;
        $t_total = 0;
        $arr1= array();
        $arr2= array();
        $x=1;
        $y=1;
        foreach ($slip_gaji as $row1) {
            
            if($row1->no_npk == $row->no_npk){
                if (!in_array($row1->nama1, $arr1) ) {
                    if($row1->perhitungan1 =='1'){
                        $nilai1= (floatval($row1->nilai1) /100) * floatval($row1->gaji_pokok); 
                    }else {
                         $nilai1=$row->nilai1;
                    }
                    $html .= '
                            <tr>
                                <td align=right border=0001>'.$x.'.</td>
                                <td colspan=2 border=0000 align=left size=8 width=30>'.$row1->nama1.'</td>
                                <td colspan=1 border=0000 align=left size=8 width=10>:</td>
                                <td colspan=1 border=0000 align=right size=8 width=30>'.number_format($nilai1, 0, ",", ".").'</td>
                                <td border=0100 width=5></td>';
                                $x++;
                    $t_total +=$nilai1;
                }else{
                    $html .= '
                            <tr>
                                <td align=right border=0001></td>
                                <td colspan=2 border=0000 align=left size=8 width=30></td>
                                <td colspan=1 border=0000 align=left size=8 width=10></td>
                                <td colspan=1 border=0000 align=right size=8 width=30></td>
                                <td border=0100 width=5></td>';
                }

                if (!in_array($row1->nama2, $arr2)) {
                     if($row1->perhitungan2 =='1'){
                        $nilai2= (floatval($row1->nilai2) /100) * floatval($row1->gaji_pokok); 
                    }else {
                         $nilai2=$row1->nilai2;
                    }
                    $html .= '<td align=right border=0001>'.$y.'.</td>
                                <td colspan=2 border=0000 align=left size=8 width=30>'.$row1->nama2.'</td>
                                <td colspan=1 border=0000 align=left size=8 width=10>:</td>
                                <td colspan=1 border=0000 align=right size=8 width=35>'.number_format($nilai2, 0, ",", ".").'</td>
                                <td border=0100 width=5></td>
                            </tr>';
                            $y++;
                    $p_total +=$nilai2;
                }else{
                      $html .= '
                           <td align=right border=0001>2.</td>
                                <td colspan=2 border=0000 align=left size=8 width=30></td>
                                <td colspan=1 border=0000 align=left size=8 width=10>:</td>
                                <td colspan=1 border=0000 align=right size=8 width=35></td>
                                <td border=0100 width=5></td>
                            </tr>';
                }
                array_push($arr1, $row->nama1);
                array_push($arr2, $row->nama2);
            }
        }
        $total_terbilang = $p_total - $t_total;
        $html .=
            '<tr>
                <td border=1011></td>
                <td colspan=2 border=1010 align=right size=8>TOTAL</td>
                <td colspan=1 border=1010 align=left size=8 width=10>:</td>
                <td colspan=1 border=1010 align=right size=8>'.number_format($t_total, 0, ",", ".").'</td>
                <td border=1110></td>
                <td border=1011></td>
                <td colspan=2 border=1010 align=RIGHT size=8>TOTAL</td>
                <td colspan=1 border=1010 align=left size=8 width=10>:</td>
                <td colspan=1 border=1010 align=right size=8>'.number_format($p_total, 0, ",", ".").'</td>
                <td border=1110></td>
            </tr>';

            //$total += $subtotal;
         

            $html .="</table> ";
            $p->htmltable($html);
            array_push($arr0, $row->no_npk);
        }
    }
}


$date =  date('H:i');
if($print == 'print'){
$p->output('Slip Potongan'.$date.'.pdf','D');
}else{
$p->output('Slip Potongan'.$date.'.pdf','I');
}
?>