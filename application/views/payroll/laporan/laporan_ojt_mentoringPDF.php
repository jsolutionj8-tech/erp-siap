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
                <td align=center  size=22 border=0>Setup OJT Mentoring</td>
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
            <td colspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Departemen.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=155>Nama OJT Mentoring</td>
        </tr>';

$i= 0;
$arr0 = array();
foreach ($result as $row) {
    if (!in_array($row->kode_departemen, $arr0)) {
        $i++;
        $arr = array();
        $html .="<tr bgcolor='#ffcc66'>
                    <td border=1 size=7 align=right>&nbsp;</td>
                    <td border=1011 size=7 align=right>".$row->kode_departemen."</td>
                    <td colspan=4 border=1100 size=7 align=left>".$row->nama_departemen."</td>
                </tr>                   
                ";

        array_push($arr0, $row->kode_departemen);
        foreach ($result as $row1) {
            if (!in_array($row1->kode_ojt, $arr)) {
                $html .="<tr>
                        <td border=1 size=7 align=right>".$i."</td>
                        <td colspan=2 border=1011 size=7 align=right>".$row1->kode_ojt."</td>
                        <td border=1110 size=7 align=left>".$row1->nama_ojt."</td>
                    </tr>                   
                    ";
                array_push($arr, $row1->kode_ojt);
            }
        }
    }  
}  

$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan Setup OJT Mentoring'.$date.'.pdf','D');
}else{
$p->output('Laporan Setup OJT Mentoring'.$date.'.pdf','I');
}
?>