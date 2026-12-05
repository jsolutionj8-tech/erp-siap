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
                <td align=center  size=24 border=0>Setup Otomatis Jurnal</td>
            <tr>
        </table>

      ';

      
$p->setHeader($txt);
$p->setFooter(''); 
$p->SetMargins(5,15,5,15);
$p->AddPage('P');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('act_master2');

$html = '<table>';
$i=1;        
$totalDebet=0;
$totalKredit=0;
foreach ($firstlevel as $row){
    $firstJenis_acc = $row->kode_transaksi;
    $html .='<tr>
                <td border=1 size=9  colspan=2 height=7 border=0 align=left valign=middle style=bold>Kode</td>
                <td border=1 size=9  colspan=4 height=7 border=0 align=left valign=middle style=bold>: '.$row->kode_transaksi.'</td>
             </tr>
             <tr>
                <td border=1 size=9  colspan=2 height=7 border=0 align=left valign=middle style=bold>Transaksi</td>
                <td border=1 size=9  colspan=4 height=7 border=0 align=left valign=middle style=bold>: '.$row->keterangan.'</td>
             </tr>
              <tr >
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=10>No</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=30 >Perkiraan</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=100>Keterangan</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=30>Aktifitas</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Debet/Kredit</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=10>Kel</td>
            </tr>'
             ;
    $debet=0;
    $kredit=0;
    $i=1;
     foreach ($secondlevel as $row2){
         $secondJenis_acc = $row2->kode_transaksi;
         $a = $firstJenis_acc ==$secondJenis_acc;
         if ($a){
                $html .='<tr >
                            <td  border=1 valign=middle align=right  size=9 width=10>'.$i.'</td>
                            <td  border=1 valign=middle align=center  size=9 width=30 >'.$row2->kode_perkiraan.'</td>
                            <td  border=1 valign=middle align=left  size=9 width=100>'.$row2->nama_perkiraan.'</td>
                            <td  border=1 valign=middle align=center  size=9 width=30>'.$row2->kode_activity.'</td>
                            <td  border=1 valign=middle align=center  size=9 >'.$row2->sts.'</td>
                            <td  border=1 valign=middle align=left  size=9 width=10>'.$row2->kel.'</td>
                        </tr>';
                $i++;
         }
       

     }  

}


$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('laporan saldo awal'.$date.'.pdf','D');
}else{
$p->output('laporan saldo awal'.$date.'.pdf','I');
}
?>