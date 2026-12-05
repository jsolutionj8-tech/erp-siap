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
                <td align=center  size=22 border=0>Master Setup Authorisasi</td>
            <tr>
        </table>';


$p->setHeader($txt);
$p->setFooter('');   
$p->SetMargins(5,12,5,50);
$p->AddPage('P');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
//
$p->setType('Spk_master3.1');
//set table heading
$html = '
    <table width="100%"  >                           
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>No.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>Departemen</td>
            <td border=1 valign=middle align=left bgcolor="#86DECF" size=9 width=80>Pekerjaan</td>
            <td border=1 valign=middle align=left bgcolor="#86DECF" size=9>Jabatan</td>
        </tr>';

$html .= '                       
        <tr repeat>
            <td colspan=1 border=1011 align=left bgcolor="#86DECF" size=9>PT.</td>
            <td colspan=3 border=1110 valign=middle align=left bgcolor="#86DECF" size=9> :'.$site.' ---> '.$site_name['nama_pt'].'</td>
        </tr>';
$i= 0;
foreach ($result as $row) {
    $i++;
    if ($i == '1') {
        $html .= '
            <tr repeat>
                <td colspan=1 border=1011 align=left bgcolor="#86DECF" size=9>Lokasi</td>
                <td colspan=3 border=1110 valign=middle align=left bgcolor="#86DECF" size=9> :'.$row->n_lokasi.'</td>
            </tr>';
    }
    
    $html .="<tr>
                <td border=1 size=7 rowspan=2 align=center>".$row->no_rut."</td>
                <td border=1 size=7 align=center>".$row->no_npk1."</td>
                <td border=1 size=7 align=left>".$row->n_npk1."</td>
                <td border=1 size=7 align=left>".$row->n_bagian1."</td>
            </tr>        
            <tr>
                <td border=1 size=7 align=center>".$row->no_npk2."</td>
                <td border=1 size=7 align=left>".$row->n_npk2."</td>
                <td border=1 size=7 align=left>".$row->n_bagian2."</td>
            </tr>           
            ";
}  
$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan Suplier'.$date.'.pdf','D');
}else{
$p->output('Laporan Suplier'.$date.'.pdf','I');
}
?>