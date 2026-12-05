<?php ini_set('memory_limit', '-1');
require_once('lib/lib.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION



$p = new PDF();
// Insert a dynamic image from a URL
//set header
$txt = '<table width="100%" align=center>
            <tr>
                <td align=center  size=22 border=0>SETUP KODE AKTIVITAS</td>
            <tr>
        </table>
        <table width="100%" align=center>
            <tr><td>&nbsp;</td></tr>
        </table>

        <table width="100%" align=center>
            <tr>
                <td align=left  size=12 border=0>'.$site_name[0]->nama_pt.'&nbsp;'.$site_fullname['nama_pt'].'</td>
            <tr>
        </table>';

$p->setHeader($txt);
$p->setFooter('');   
$p->SetMargins(5,12,5,50);
$p->AddPage('P');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('Acc_master2.1');

//set table heading
$html = '
    <table width="100%"  >                           
        <tr repeat>
            <td border=1010 valign=middle align=center bgcolor="#86DECF" size=9>Kode</td>
            <td border=1010 valign=middle align=center bgcolor="#86DECF" colspan="6" size=9 width=80>Nama Aktivitas</td>
            <td border=1010 valign=middle align=center bgcolor="#86DECF" size=9>L</td>
            <td border=1010 valign=middle align=center bgcolor="#86DECF" size=9>Akumulasi</td>
            <td border=1010 valign=middle align=center bgcolor="#86DECF" size=9>COA</td>
            <td border=1010 valign=middle align=center bgcolor="#86DECF" size=9>STS</td>
            <td border=1010 valign=middle align=center bgcolor="#86DECF" size=9>SAT</td>
        </tr>';

$html .='
        <tr>
            <td colspan="6" border=1010 colspan="9" style="bold">Bagian : '.dept_name($dept).'</td>
        </tr>';

if (!empty($result)) {
    foreach ($result as $row) {
        $html .="<tr>
                    <td border=1010 size=7 align=center width=10>".masking_act($row->kode_activity)."</td>";
        
        if ($row->level == 0) {
            $html .= "<td border=1010 colspan='6' align=left>".$row->nama_activity."</td>";
        }

        if ($row->level == 1) {
            $html .= "<td border=1010 colspan='1' width=5>&nbsp;</td>";
            $html .= "<td border=1010 colspan='5' align=left>".$row->nama_activity."</td>";
        }

        if ($row->level == 2) {
            $html .= "<td border=1010 colspan='1' width=5>&nbsp;</td>";
            $html .= "<td border=1010 colspan='1' width=5>&nbsp;</td>";
            $html .= "<td border=1010 colspan='4' align=left>".$row->nama_activity."</td>";
        }

        if($row->level == 3){
            $html .= "<td border=1010 colspan='1' width=5>&nbsp;</td>";
            $html .= "<td border=1010 colspan='1' width=5>&nbsp;</td>";
            $html .= "<td border=1010 colspan='1' width=5>&nbsp;</td>";
            $html .= "<td border=1010 colspan='3' align=left>".$row->nama_activity."</td>";
                
        }
        if($row->level == 4){
            $html .= "<td border=1010 colspan='1' width=5>&nbsp;</td>";
            $html .= "<td border=1010 colspan='1' width=5>&nbsp;</td>";
            $html .= "<td border=1010 colspan='1' width=5>&nbsp;</td>";
            $html .= "<td border=1010 colspan='1' width=5>&nbsp;</td>";
            $html .= "<td border=1010 colspan='2' align=left>".$row->nama_activity."</td>";
        }

        if($row->level == 5){
            $html .= "<td border=1010 colspan='1' width=5>&nbsp;</td>";
            $html .= "<td border=1010 colspan='1' width=5>&nbsp;</td>";
            $html .= "<td border=1010 colspan='1' width=5>&nbsp;</td>";
            $html .= "<td border=1010 colspan='1' width=5>&nbsp;</td>";
            $html .= "<td border=1010 colspan='1' width=5>&nbsp;</td>";
            $html .= "<td border=1010 colspan='1' align=left>".$row->nama_activity."</td>";
        }

        $html .= "<td border=1010 width='10' align=center>".$row->level."</td>";

        $html .= "<td border=1010 align=center>".masking_act($row->kode_akumulasi)."</td>";
        $html .= "<td border=1010 align=center>".masking_perk($row->kode_perkiraan)."</td>";
        $html .= "<td border=1010 width='10' align=center>".$row->status."</td>";
        $html .= "<td border=1010 width='10' align=center>".$row->satuan."</td></tr>";
    }  
}  
      

$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan Kode Perkiraan'.$date.'.pdf','D');
}else{
$p->output('Laporan Kode Perkiraan'.$date.'.pdf','I');
}
?>