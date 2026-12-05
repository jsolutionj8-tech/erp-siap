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
                <td align=center  size=22 border=0>Daftar Transportir</td>
            <tr>
        </table>';


$p->setHeader($txt);
$p->setFooter('');   
$p->SetMargins(5,12,5,50);
$p->AddPage('P');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
//
$p->setType('Sal_master1.1');
//set table heading
$html = '
    <table width="100%"  >                           
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>No.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>Kode.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=40>Nama Transportir</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=60>Alamat</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=30>Tujuan</td>
            <td border=1 valign=middle align=right bgcolor="#86DECF" size=9>Harga</td>
        </tr>';

$html .= '                       
        <tr repeat>
            <td colspan=1 border=1011 align=left bgcolor="#86DECF" size=9>PT.</td>
            <td border=1010 valign=middle align=left bgcolor="#86DECF" size=9> :'.$site.'</td>
            <td colspan=4 border=1110 align=left bgcolor="#86DECF" size=9> ---> '.$site_name['nama_pt'].'</td>
        </tr>';
$i= 0;
foreach ($result as $row) {
    $i++;
    $html .="<tr>
                <td border=1 size=7 align=center>".$i."</td>
                <td border=1 size=7 align=center>".$row->kode_transportir."</td>
                <td border=1 size=7 align=left>".$row->nama_transportir."</td>
                <td border=1 size=7 align=left>".$row->alamat."</td>
                <td border=1 size=7 align=left>".$row->tujuan."</td>
                <td border=1 size=7 align=right>".number_format($row->harga, 0 , '' , '.' )."</td>
            </tr>                   
            ";
}  
$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan Transportir'.$date.'.pdf','D');
}else{
$p->output('Laporan Transportir'.$date.'.pdf','I');
}
?>