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
                <td align=center  size=22 border=0>Setup Kategori Teknik</td>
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
$p->setType('Tek_master6.1');
//set table heading

$nama_pt = "";
$html = '
    
    <table width="100%">                           
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width="10">No,</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width="10">Kode</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width="10">Keterangan</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width="10">Kode</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width="100">Maintenance</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width="10">ID</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width="10">Hari</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width="10">Hour</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width="10">Man</td>
        </tr>';

$html .= '                       
        <tr repeat>
            <td colspan=1 border=1011 align=left bgcolor="#86DECF" size=9>PT. :</td>
            <td border=1010 valign=middle align=left bgcolor="#86DECF" size=9>'.$kode_pt.'</td>
            <td colspan=7 border=1110 align=left bgcolor="#86DECF" size=9> ---> '.$nama_pt.'</td>
        </tr>';
$i=1;
$arr = array();
foreach ($h_result as $row) {
    $html .= '<tr>
        <td border=1 size=7 align=right>'.$i.'</td>
        <td border=1011 valign=middle align=center  size=8 style=bold>'.$row->kode_kategori.'</td>
        <td colspan=10 border=1110 valign=middle align=left  size=8 style=bold>'.$row->keterangan.'</td>
    </tr>';
    $i++;
    $o=1;
    foreach ($d_result as $row1){
        if ($row1->kode_kategori == $row->kode_kategori) {
            $html .="<tr>
                    <td border=1 size=7 align=right>&nbsp;</td>
                    <td border=1 size=7 align=right>&nbsp;</td>
                    <td border=1 size=7 align=right>".$o."</td>
                    <td border=1 size=7 align=center>".$row1->kode_maintenance."</td>
                    <td border=1 size=7 align=left>".$row1->nama_maintenance."</td>
                    <td border=1 size=7 align=center>".$row1->kode_kerja."</td>
                    <td border=1 size=7 align=center>".$row1->periode."</td>
                    <td border=1 size=7 align=center>".$row1->time."</td>
                    <td border=1 size=7 align=center>".$row1->man."</td>
                </tr>                   
                ";
            $o++;
        }
        
    }
}
 
$p->htmltable($html);
$date =  date('H:i');
$p->output('Laporan Setup Kategori Teknik'.$date.'.pdf','I');

?>