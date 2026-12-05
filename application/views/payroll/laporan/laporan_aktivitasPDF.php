<?php ini_set('memory_limit', '-1');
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
                <td align=center  size=22 border=0>AKTIVITAS NILAI PER HK</td>
            <tr>
        </table>
        <table width="100%" align=center>
            <tr><td>&nbsp;</td></tr>
        </table>

        <table width="100%" align=center>
            <tr>
                <td align=left  size=12 border=0>'.$site.' '.$site_name['nama_pt'].'</td>
            <tr>
        </table>';

$p->setHeader($txt);
$p->setFooter('');   
$p->SetMargins(5,12,5,50);
$p->AddPage('P');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('Pay_master2.1');

//set table heading
$html = '
    <table width="100%"  >                           
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>No.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>Aktivitas</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" colspan="5" size=9 width=80>Keterangan</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>Nilai HK</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>LVL</td>
        </tr>';

$i= 0;
$html .='
        <tr>
            <td colspan="5" border=1 colspan="9">'.$site.' '.$site_name['nama_pt'].'</td>
        </tr>
        <tr>
            <td colspan="5" border=1 colspan="9" style="bold">Dept : '.$dept.'</td>
        </tr>';

if (!empty($result)) {
    foreach ($result as $row) {
        $i++;
        $html .="<tr>
                    <td border=1 size=7 align=right width=10>".$i."</td>
                    <td border=1 size=7 align=center width=20>".$row->kode_activity."</td>";
        // if ($row->level == 1) {
        //     $html .= "<td border=1 colspan='5'>".$row->nama_activity."</td>";
        // }

        // if ($row->level == 2) {
        //     $html .= "<td border=1011 colspan='1' width=5>&nbsp;</td>";
        //     $html .= "<td border=1110 colspan='4'>".$row->nama_activity."</td>";
        // }

        // if($row->level == 3){
        //     $html .= "<td border=1011 colspan='1' width=5>&nbsp;</td>";
        //     $html .= "<td border=1010 colspan='1' width=5>&nbsp;</td>";
        //     $html .= "<td border=1110 colspan='3'>".$row->nama_activity."</td>";
                
        // }
        // if($row->level == 4){
        //     $html .= "<td border=1011 colspan='1' width=5>&nbsp;</td>";
        //     $html .= "<td border=1010 colspan='1' width=5>&nbsp;</td>";
        //     $html .= "<td border=1010 colspan='1' width=5>&nbsp;</td>";
        //     $html .= "<td border=1110 colspan='2'>".$row->nama_activity."</td>";
        // }

        // if($row->level == 5){
        //     $html .= "<td border=1011 colspan='1' width=5>&nbsp;</td>";
        //     $html .= "<td border=1010 colspan='1' width=5>&nbsp;</td>";
        //     $html .= "<td border=1010 colspan='1' width=5>&nbsp;</td>";
        //     $html .= "<td border=1010 colspan='1' width=5>&nbsp;</td>";
        //     $html .= "<td border=1110 colspan='1'>".$row->nama_activity."</td>";
        // }

        if($row->level == 5){
            $html .= "<td border=1 colspan='5'>".$row->nama_activity."</td>";
        }

        if($row->level == 2 || $row->level == 3 || $row->level == 4){
            $html .= '<td border=1>&nbsp;</td>';
        }else{
            $html .= '<td border=1 align=right width=30>'.number_format($row->nilai_hk,0,"",".").'</td>';
        }

        if ($row->level == "") {
            $html .= "<td border=1 align=center width=10></td>
                </tr>";  
        }else{
            $html .= "<td border=1 align=center width=10>".$row->level."</td>
                </tr>";   
        }
    }  
}  
      

$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan Aktivitas Nilai per HK'.$date.'.pdf','D');
}else{
$p->output('Laporan Aktivitas Nilai per HK'.$date.'.pdf','I');
}
?>