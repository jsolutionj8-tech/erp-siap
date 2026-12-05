<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();
// Insert a dynamic image from a URL

$txt = '<table width="100%" align=center>
            <tr>
                <td align=center  size=24 border=0>[KOSONG]</td>
            <tr>
            <tr>
                <td align=left  size=18 border=0>[KOSONG]</td>
            <tr>
        </table>

    <table>
        <tr>
            <td align=left  size=12 border=0 width="25px">[KOSONG]</td>
        </tr>
    </table>  ';

      
$p->setHeader($txt);
$p->setFooter(''); 
$p->SetMargins(5,12,5,50);
$p->AddPage('P');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('report kosong');

$html = '
        <table width="100%"  border=1>                           
            <tr repeat >
                <td rowspan=1 border=1 valign=middle align=center bgcolor="#86decf" size=10 width=5>[KOSONG]</td>
            </tr>
            <tr>
                <td border=1 valign=middle align=center size=10 width=5>[KOSONG]</td>
            </tr>
        </table>';
$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('laporan empty'.$date.'.pdf','D');
}else{
$p->output('laporan empty'.$date.'.pdf','I');
}
//ob_end_clean();
?>