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
                <td align=center  size=22 border=0>Setup Penilaian Karya</td>
            <tr>
        </table>
        <table width="100%">
        <tr><td></td></tr>
        </table>';


$p->setHeader($txt);
$p->setFooter('');   
$p->SetMargins(5,12,5,15);
$p->AddPage('P');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
//
$p->setType('Payroll_master6.1');
//set table heading
$html = '
    
    <table width="100%">                           
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>No.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>Kode.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Departemen.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=30>Kode Modul.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=125>Nama Modul</td>
        </tr>';

$i= 0;
$arr0 = array();
foreach ($result as $row) {
    if (!in_array($row->kode_departemen, $arr0)) {
        $i++;
        $arr = array();
        $html .="<tr bgcolor='#ffcc66'>
                    <td border=1011 size=7 align=right>&nbsp;</td>
                    <td border=1010 size=7 align=center>".$row->kode_departemen."</td>
                    <td border=1010 size=7 align=center>".$row->nama_departemen."</td>
                    <td border=1110 colspan=2>&nbsp;</td>
                </tr>                   
                ";

        array_push($arr0, $row->kode_departemen);
        foreach ($result as $row1) {
            if (!in_array($row1->kode_penilaian, $arr) && $row1->kode_departemen == $row->kode_departemen) {
                $html .="<tr>
                        <td border=1011 size=7 align=right>".$i."</td>
                        <td border=1010 colspan=2>&nbsp;</td>
                        <td border=1010 size=7 align=center>".$row1->kode_penilaian."</td>
                        <td border=1110 size=7 align=left>".$row1->nama_penilaian."</td>
                    </tr>                   
                    ";
                array_push($arr, $row1->kode_penilaian);
            }
        }
    }  
}  

$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan Setup Penilaian Karya'.$date.'.pdf','D');
}else{
$p->output('Laporan Setup Penilaian Karya'.$date.'.pdf','I');
}
?>