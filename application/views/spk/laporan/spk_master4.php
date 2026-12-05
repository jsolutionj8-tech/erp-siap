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
                <td align=center  size=24 border=0>Master Harga Kontraktor</td>
            <tr>
        </table>
      ';
      
$p->setHeader($txt);
$p->setFooter(''); 
$p->SetMargins(10,12,5,15);
$p->AddPage('P');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('spk_master4');

$html = '
        <table width="100%"  border=1>                           
            <tr repeat >
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=10>No</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=30>Departement</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=110>Pekerjaan</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Harga</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=20>Satuan</td>
            </tr>            
        ';
$i=1;        
foreach ($firstlevel as $row){
    $firstKode = $row->kode_kontraktor;
    $html .='<tr>
                <td border=1 size=8  height=7 border=1 align=left style=bold valign=middle colspan=5>Nama Kontraktor : '.$row->nama_kontraktor.'</td>
 
             </tr>';
    $i=1;
    foreach ($secondlevel as $row2) {
        $secondKode = $row2->kode_kontraktor;
        $secondDept = $row2->dept;
        $a = $firstKode==$secondKode;
        if ($a){
            $html .='<tr>
                        <td border=1 size=8  height=7 border=1 align=right style=bold valign=middle colspan=2>'.$i.'</td>
                        <td border=1 size=8  height=7 border=1 align=left style=bold valign=middle colspan=3>'.$row2->nama_dept.'</td>
                    </tr>';
            $i++;
            $j=1;    
            foreach ($thirdlevel as $row3) {
                $thirdKode = $row3->kode_kontraktor;
                $thirdDept = $row3->dept;
                $c = $firstKode==$thirdKode;
                $d = $secondDept==$thirdDept;
                if ($c && $d){
                     $html .='<tr>
                        <td border=1 size=8  height=7 border=1 align=right valign=middle >'.$j.'</td>
                        <td border=1 size=8  height=7 border=1 align=center valign=middle >'.$row3->kode_activity.'</td>
                        <td border=1 size=8  height=7 border=1 align=left valign=middle >'.$row3->nama_activity.'</td>
                        <td border=1 size=8  height=7 border=1 align=right valign=middle >'.number_format($row3->harga,'2',',','.').'</td>
                        <td border=1 size=8  height=7 border=1 align=left valign=middle >'.$row3->satuan.'</td>
                    </tr>';
                    $j++;
                }
            }
        }
         
    }
}
$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('laporan daftar master harga kontraktor'.$date.'.pdf','D');
}else{
$p->output('laporan daftar master harga kontraktor'.$date.'.pdf','I');
}
?>