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
                <td align=center  size=22 border=0>Daftar Jenis Sanksi</td>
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
$p->setType('Pay_master2.1');
//set table heading
$html = '
    
    <table width="100%">                           
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>No.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Kode.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=155>Nama Sanksi</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Waktu</td>
        </tr>';

$html .= '';
$i= 0;
foreach ($result as $row) {
    $i++;

    $html .="<tr>
                <td border=1 size=7 align=right>".$i."</td>
                <td border=1 size=7 align=center>".$row->kode_sanksi."</td>
                <td border=1 size=7 align=left>".$row->nama_sanksi."</td>
                <td border=1 size=7 align=center>".$row->bln."</td>
            </tr>                   
            ";
}  
$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan Jenis Sanksi'.$date.'.pdf','D');
}else{
$p->output('Laporan Jenis Sanksi'.$date.'.pdf','I');
}
?>