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
                <td align=center  size=24 border=0>Daftar Kontraktor</td>
            <tr>
        </table>

      ';

      
$p->setHeader($txt);
$p->setFooter(''); 
$p->SetMargins(5,12,5,15);
$p->AddPage('L');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('spk_master3.1');

$html = '
        <table width="100%"  border=1>                           
            <tr repeat >
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=10>No</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=10>Kode</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=70>Kontraktor</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=30>Telpon </td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Alamat</td>
            </tr>            
        ';
        
foreach ($firstlevel as $row){
    $firstPT = $row->kode_pt;
    $html .='<tr>
                <td border=1 size=8  colspan=5 height=7 border=1 align=left valign=middle style=bold>Kebun : '.$row->kode_pt.' '.$row->nama_pt.'</td>
             </tr>';
    $i=1;
    foreach ($secondlevel as $row2) {
        $secondPT = $row2->kode_pt;
        $a = $firstPT==$secondPT;
        if ($a){
            $html .='<tr>
                       <td border=1 size=8   height=7 border=1 align=right valign=middle rowspan=2>'.$i.'</td>
                       <td border=1 size=8   height=7 border=1 align=center valign=middle rowspan=2>'.$row2->kode_kontraktor.'</td>
                       <td border=1 size=8   height=7 border=1 align=left valign=middle rowspan=2>'.$row2->nama_kontraktor.'</td>
                       <td border=1 size=8   height=7 border=1101 align=left valign=middle >'.$row2->nama_pic.'</td>
                       <td border=1 size=8   height=7 border=1101 align=left valign=middle >'.$row2->alamat_1.'</td>
                     </tr>
                     <tr>
                        <td border=1 size=8   height=7 border=0111 align=left valign=middle >'.$row2->telpon.'</td>
                        <td border=1 size=8   height=7 border=0111 align=left valign=middle >'.$row2->alamat_2.'</td>
                     </tr>';
            $i++;
        }
    }
   
}
$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('laporan Master Kontraktor'.$date.'.pdf','D');
}else{
$p->output('laporan Master Kontraktor'.$date.'.pdf','I');
}
?>