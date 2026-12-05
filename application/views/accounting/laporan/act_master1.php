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
                <td align=center  size=24 border=0>Daftar Saldo Awal Perkiraan</td>
            <tr>

        </table>

      ';

      
$p->setHeader($txt);
$p->setFooter(''); 
$p->SetMargins(5,12,5,15);
$p->AddPage('P');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('act_master2');

$html = '
        <table width="100%"  border=1>                           
            <tr repeat >
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=30>Kode</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=100>Nama Perkiraan</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Debet</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Kredit</td>
            </tr>
            
        </table>';
$i=1;        
$totalDebet=0;
$totalKredit=0;
foreach ($firstlevel as $row){
    $firstJenis_acc = substr($row->kode_perkiraan,0,1);
    $html .='<tr>
                <td border=1 size=8  colspan=4 height=7 border=0 align=left valign=middle style=underline,bold>'.$row->nama_perkiraan.'</td>
             </tr>';
    $debet=0;
    $kredit=0;
    foreach ($secondlevel as $row2){
        $secondJenis_acc = substr($row2->kode_perkiraan,0,1);
        $a = $firstJenis_acc ==$secondJenis_acc;
        if ($a){
            if ($row2->status == 'D'){
                $debet += $row2->saldo_awal;
                $str_debit = number_format($row2->saldo_awal, 2,",", ".");
                $str_kredit = '0,00';
            }else {
                $kredit += $row2->saldo_awal;
                $str_debit = '0,00';
                $str_kredit = number_format($row2->saldo_awal,2 ,",", ".");
            }
            $html .='<tr>
                <td border=1 size=7  border=0010 height=7 align=center valign=middle >'.$row2->kode_perkiraan.'</td>
                <td border=1 size=7  height=7 border=0010 align=left valign=middle >'.$row2->nama_perkiraan.'</td>
                <td border=1 size=7  height=7 border=0010 align=right valign=middle >'.$str_debit.'</td>
                <td border=1 size=7  height=7 border=0010 align=right valign=middle >'.$str_kredit.'</td>
             </tr>';
        }

    }  
    $totalDebet += $debet;
    $totalKredit +=$kredit;
     $html .='<tr>
                <td border=1 size=8  colspan=2 height=7 border=0 align=right valign=middle style=bold>Total '.$row->nama_perkiraan.' :</td>
                <td border=1 size=8  height=7 border=0010 align=right valign=middle style=bold >'.number_format($debet, 2 ,",", ".").'</td>
                <td border=1 size=8  height=7 border=0010 align=right valign=middle style=bold>'.number_format($kredit, 2 ,",", ".").'</td>
             </tr>';
}
$html .='<tr>
                <td border=1 size=9  colspan=2 height=7 border=0 align=right valign=middle style=bold>Total :</td>
                <td border=1 size=9  height=7 border=0010 align=right valign=middle style=bold >'.number_format($totalDebet, 2 ,",", ".").'</td>
                <td border=1 size=9  height=7 border=0010 align=right valign=middle style=bold>'.number_format($totalKredit, 2 ,",", ".").'</td>
             </tr>';

$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('laporan saldo awal'.$date.'.pdf','D');
}else{
$p->output('laporan saldo awal'.$date.'.pdf','I');
}
?>