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
                <td align=center  size=22 border=0>Check List</td>
            <tr>
        </table>';


$p->setHeader($txt);
$p->setFooter('');   
$p->SetMargins(5,20,5,20);
$p->AddPage('P');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
//
$p->setType('LC_master2.1');
//set table heading
$html = '
    <table width="100%"  >                           
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>Kode.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=180>Keterangan</td>
        </tr>';

$html .= '                       
        <tr repeat>
            <td border=1011 valign=middle align=center bgcolor="#86DECF" size=9></td>
            <td border=1110 align=left bgcolor="#86DECF" size=9> '.$kode_pt.' '.$site_name[0]->nama_pt.'</td>
        </tr>';
$i= 0;
foreach ($result as $row) {
    $i++;
    $html .="<tr>
                <td border=1 size=7 align=center width='10'>".$row->kode_check_list."</td>
                <td border=1 size=7 align=left>".$row->keterangan_check_list."</td>
            </tr>                   
            ";
}  
$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan Check List'.$date.'.pdf','D');
}else{
$p->output('Laporan Check List'.$date.'.pdf','I');
}
?>