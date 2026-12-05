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
    foreach ($slip_gaji as $row) {
        $txt = '<table width="100%" align=center>
                    <tr>
                        <td colspan=2 align=center size=20 border=0>SLIP BONUS</td>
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
                    <td size=9>'.$row->nama.'</td>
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
                    <td border=1001 width=10></td>
                    <td colspan=5 border=1100 valign=center align=center size=8>PENDAPATAN</td>
                    <td border=1001 width=10></td>
                    <td colspan=5 border=1100 valign=center align=center size=8>POTONGAN</td>
                </tr>';

        $p_total = 0;
        $t_total = 0;
        $arr = array();
        foreach ($slip_gaji as $row1) {
            if (!in_array($row->nama, $arr) && $row1->no_npk == $row->no_npk) {
                

                $html .= '
                        <tr>
                            <td align=right border=1001></td>
                            <td colspan=2 border=1000 align=left size=8 width=30>'.($row->status == '2' ? 'Tunjangan Hari Raya' : 'BONUS').'</td>
                            <td colspan=1 border=1000 align=left size=8 width=10>:</td>
                            <td colspan=1 border=1000 align=right size=8 width=30>'.number_format($row1->bonus, 0, ",", ".").'</td>
                            <td border=1100 width=5></td>
                            <td align=right border=1000></td>
                            <td colspan=2 border=1000 align=left size=8 width=30></td>
                            <td colspan=1 border=1000 align=left size=8 width=10></td>
                            <td colspan=1 border=1000 align=right size=8 width=30></td>
                            <td border=1100 width=5></td>
                        </tr>
                        <tr>
                            <td align=right border=0011>1.</td>
                            <td colspan=2 border=0010 align=left size=8 width=30>PPH</td>
                            <td colspan=1 border=0010 align=left size=8 width=10>:</td>
                            <td colspan=1 border=0010 align=right size=8 width=30>'.number_format($row1->pph, 0, ",", ".").'</td>
                            <td border=0110 width=5></td>
                         <td align=right border=0011>1.</td>
                            <td colspan=2 border=0010 align=left size=8 width=30>PPH</td>
                            <td colspan=1 border=0010 align=left size=8 width=10>:</td>
                            <td colspan=1 border=0010 align=right size=8 width=35>'.number_format($row1->pph, 0, ",", ".").'</td>
                            <td border=0110 width=5></td>
                        </tr>';

            array_push($arr, $row->nama);
            }

        }
            $html .="</table> ";
            $p->htmltable($html);
    }
}


$date =  date('H:i');
if($print == 'print'){
$p->output('Slip Potongan'.$date.'.pdf','D');
}else{
$p->output('Slip Potongan'.$date.'.pdf','I');
}
?>