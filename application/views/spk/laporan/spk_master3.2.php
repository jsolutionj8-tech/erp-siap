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
                <td align=center  size=24 border=0>Daftar Jenis Kontrak</td>
            <tr>
        </table>

      ';

      
$p->setHeader($txt);
$p->setFooter(''); 
$p->SetMargins(5,12,5,15);
$p->AddPage('P');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('spk_master3.2');

$html = '
        <table width="100%"  border=1>                           
            <tr repeat >
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=10>No</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=10>Kode</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9>Nama Kontrak</td>
            </tr>            
        ';
        
foreach ($firstlevel as $row){
    $firstPT = $row->kode_pt;
    $html .='<tr>
                <td border=1 size=8  colspan=3 height=7 border=1 align=left valign=middle style=bold>Kebun : '.$row->kode_pt.' '.$row->nama_pt.'</td>
             </tr>';
    $i=1;
    foreach ($secondlevel as $row2) {
        $secondPT = $row2->kode_pt;
        $a = $firstPT==$secondPT;
        if ($a){ 
            $html .='<tr>
                       <td border=1 size=8   height=7 border=1 align=right valign=middle >'.$i.'</td>
                       <td border=1 size=8   height=7 border=1 align=center valign=middle >'.$row2->jenis_kontrak.'</td>
                       <td border=1 size=8   height=7 border=1 align=left valign=middle >'.$row2->nama_kontrak.'</td>
                       
                     </tr>';
            $i++;
        }
    }
   
}
$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('laporan daftar jenis kontrak'.$date.'.pdf','D');
}else{
$p->output('laporan daftar jenis kontrak'.$date.'.pdf','I');
}
?>