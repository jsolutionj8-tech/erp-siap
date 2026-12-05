<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION
$_isW = 0;
if(isset($is_w)) {
    $_isW = $is_w;
}

$p = new PDF();

$is_images = '';
if (strlen($first_level[0]->flag) == 2) {
   $is_images = '<img align="right" src="./img/key_report.jpg" width=25 height=25>';
}

$txt = '<table width="100%" border=0>
            <tr>         
                <td align=center  colspan=2 size=21 border=0 height=7 >Pemutihan Belum Tersimpan</td>
            </tr> 
            <tr>
                <td width=25 >&nbsp;</td>
                <td border=0 valign=top align=left size=9>'.$first_level[0]->nama_pt.'</td>
            </tr>    
        </table>';

$txt2 ='';
$p->setHeader($txt,$_isW);
$p->setFooter($txt2 );   
$p->SetMargins(5,12,5,15);
$p->AddPage('P');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('Inv_trans7.2');

//set table heading
$html = '
    <table width="100%"  >                           
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=5>No.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=30>No Ba</td>
            <td valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=20>Tanggal</td>
            <td valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=80>Keterangan</td>
            <td valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=20>Total</td>
        </tr>';
$i= 0;
foreach ($first_level as $row) {
    $i++;
    $html .="<tr>
                <td border=1 align=right size=7>".$i."</td>
                <td border=1 align=center size=7>".$row->no_ba."</td>
                <td border=1 align=center size=7>".$row->tgl_ba."</td>
                <td border=1 align=center size=7>".$row->keterangan."</td>
                <td border=1 align=right size=7>".number_format($row->total, 0 ,",", ".")."</td>
            </tr>";
}

$html .="</table>";
$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan PemutihanTPM2'.$date.'.pdf','D');
}else{
$p->output('Laporan PemutihanTPM2'.$date.'.pdf','I');
}
?>