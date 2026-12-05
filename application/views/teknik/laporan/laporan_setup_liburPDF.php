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
                <td align=center  size=22 border=0>Daftar Hari Libur Nasional</td>
            <tr>
        </table>
        <table width="100%">
        <tr><td></td></tr>
        </table>';


$p->setHeader($txt);
$p->setFooter('');   
$p->SetMargins(5,12,5,20);
$p->AddPage('P');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
//
$p->setType('Tek_master3.1');
//set table heading

$nama_pt = "";
if(isset($result[0])){ 
    $nama_pt = $result[0]->nama_pt;
}

$html = '
    
    <table width="100%">                           
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>No.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Tanggal.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=175>Keterangan</td>
        </tr>';

$html .= '                       
        <tr repeat>
            <td colspan=1 border=1011 align=left bgcolor="#86DECF" size=9>PT. :</td>
            <td border=1010 valign=middle align=left bgcolor="#86DECF" size=9>'.$kode_pt.'</td>
            <td colspan=3 border=1110 align=left bgcolor="#86DECF" size=9> ---> '.$nama_pt.'</td>
        </tr>';
$i= 0;
foreach ($result as $row) {
    $i++;
    $html .="<tr>
                <td border=1010 size=7 align=right>".$i."</td>
                <td border=1010 size=7 align=center>".$row->kode_prev."</td>
                <td border=1010 size=7 align=left>".$row->nama_prev."</td>
            </tr>                   
            ";
}  
$p->htmltable($html);
$date =  date('H:i');
$p->output('Laporan Setup Hari Libur'.$date.'.pdf','I');

?>