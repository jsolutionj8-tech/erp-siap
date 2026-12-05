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
                <td align=center  size=24 border=0>Daftar Jenis Pekerjaan</td>
            <tr>
        </table>

      ';

      
$p->setHeader($txt);
$p->setFooter(''); 
$p->SetMargins(5,12,5,15);
$p->AddPage('P');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('spk_master1');

$html = '
        <table width="100%"  border=1>                           
            <tr repeat >
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=10>Kode</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Jenis Pekerjaan</td>
            </tr>            
        ';
$i=1;        
foreach ($firstlevel as $row){
    $html .='<tr>
                <td border=1 size=8  height=7 border=1 align=center valign=middle >'.$row->kelompok.'</td>
                <td border=1 size=8  height=7 border=1 align=left valign=middle >'.$row->nama_kelompok.'</td>
             </tr>';
   
}
$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('laporan daftar jenis pekerjaan'.$date.'.pdf','D');
}else{
$p->output('laporan daftar jenis pekerjaan'.$date.'.pdf','I');
}
?>