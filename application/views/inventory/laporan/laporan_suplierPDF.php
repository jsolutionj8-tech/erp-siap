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
                <td align=center  size=22 border=0>Daftar Suplier</td>
            <tr>
        </table>';


$p->setHeader($txt);
$p->setFooter('');   
$p->SetMargins(5,12,5,50);
$p->AddPage('P');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
//
$p->setType('Inv_master1.1');
//set table heading
$html = '
    <table width="100%"  >                           
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>No.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>Kode.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=80>Suplier / No. NPWP</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>Telepon</td>
            <td valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=80>Alamat</td>
        </tr>';

$html .= '                       
        <tr repeat>
            <td colspan=1 border=1011 align=left bgcolor="#86DECF" size=9>PT.</td>
            <td border=1010 valign=middle align=left bgcolor="#86DECF" size=9> :'.$site.'</td>
            <td colspan=3 border=1110 align=left bgcolor="#86DECF" size=9> ---> '.$site_name['nama_pt'].'</td>
        </tr>';
$i= 0;
foreach ($result as $row) {
    $i++;
    $html .="<tr>
                <td border=1 size=7 rowspan=2 align=right>".$i."</td>
                <td border=1 size=7 rowspan=2 align=center>".$row->kode_suplier."</td>
                <td border=1 size=7 align=left>".$row->nama_suplier."</td>
                <td border=1 size=7 rowspan=2 align=center>".$row->telpon."</td>
                <td border=1 size=7 rowspan=2 align=left>".$row->alamat_1.' '.$row->alamat_1. "</td>
            </tr>        
            <tr>
                <td border=1 size=7 align=left>".$row->nomor_npwp."</td>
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