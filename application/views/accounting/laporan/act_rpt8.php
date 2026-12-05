<?php ini_set('memory_limit', '-1');
require_once('lib/lib.php');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
if ($export == 'excel'){
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=laporan budget dan realisasi.xls");
}else{
$print ="";

##PARAM VALIDATION
$p = new PDF();
if(isset($site_name[0]->nama_pt)){
    $nama_pt = $site_name[0]->nama_pt.'&nbsp;-&nbsp;'.$site_fullname['nama_pt'];
}else{
    $nama_pt="";
}
$txt = '<table width="100%" border=0>
                <tr>         
                        <td align=center  colspan=2 size=21 border=0 height=7>Budget VS Realisasi</td>
                </tr> 
                <tr><td>&nbsp;</td></tr>           
            </table>';

$txt2 ='';
$p->setHeader($txt);
$p->setFooter($txt2); 
$p->SetMargins(5,12,5,15);
$p->AddPage('P');
$p->text(2,"",2,'C');
$p->setType('Act_rpt8');
}
$nama_pt = $site_name[0]->nama_pt;
$html = ''; 
$html .= '
        <table width="100%" border=0>
            <tr repeat>
                <td colspan=3 style=bold size=9>'.$nama_pt.'</td>
            </tr>
            <tr repeat>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=5>Kode</td>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=100>Nama Perkiraan</td>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=30>Budget</td>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=30>Realisasi</td>
            </tr>';

$full = 0;
$full_budget = 0;
$nama = '';
foreach ($first_level as $row) {
    //set table heading
    
    if ((substr($kdperk,0,4) == substr($row->level4,0,4))|| $kdperk == '') {
        $total = 0;
        $total_budget = 0;
        $html .="<tr>
                    <td border=1 align=center size=7 style='bold'>".masking_perk($row->level4)."00</td>
                    <td border=1 colspan=3 align=left size=7 style='bold'>".$row->nama_perkiraan."</td>
                </tr>";
        $nama = $row->nama_perkiraan;
        foreach ($second_level as $row2) {
            if ($row->level4 == $row2->level4) {
                $html .="<tr>
                            <td border=1 align=center size=7>".masking_perk($row2->level5)."</td>
                            <td border=1 align=left size=7>".$row2->nama_perkiraan."</td>
                            <td border=1 align=right size=7>".format_number($row2->budget)."</td>
                            <td border=1 align=right size=7>".format_number($row2->saldo_akhir)."</td>
                        </tr>";
                $total += $row2->saldo_akhir;
                $total_budget += $row2->budget;
            }
        }
        $html .="<tr>
                    <td border=1 colspan=2 align=right size=7 style='bold'>TOTAL ".$nama." :</td>
                    <td border=1 align=right size=7 style='bold'>".format_number($total_budget)."</td>
                    <td border=1 align=right size=7 style='bold'>".format_number($total)."</td>
                </tr>";  
        $full += $total;
        $full_budget += $total_budget;
    }  
}

$html .="<tr>
            <td border=1 colspan=2 align=right size=7 style='bold' bgcolor='#cccccc'>TOTAL ".$nm_perk." :</td>
            <td border=1 align=right size=7 style='bold' bgcolor='#cccccc'>".format_number($full_budget)."</td>
            <td border=1 align=right size=7 style='bold' bgcolor='#cccccc'>".format_number($full)."</td>
        </tr>
        <tr>
            <td colspan=3 align=right size=9 style='bold'>&nbsp;</td>
            <td align=right size=9>&nbsp;</td>
        </tr>";
$html .="</table>";

 if ($export == 'excel'){
    
    $html = str_replace('width=', '.', $html);
    echo $html;

}else{
    $p->htmltable($html);
    $date =  date('H:i');
    if($print == 'print'){
        $p->output('Laporan Rincian Keuangan'.$date.'.pdf','D');
    }else{
        $p->output('Laporan Rincian Keuangan'.$date.'.pdf','I');
    }
}
?>