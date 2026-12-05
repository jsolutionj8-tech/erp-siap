<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();
// Insert a dynamic image from a URL

$txt = '<table width="100%" align=center border=0>
            <tr>
                <td align=center  rowspan=2 size=24 >Budget COA</td>
                <td width="30" valign=bottom>Lokasi : '.$kode_pt.'<br><br>Tahun  : '.$tahun.'<br><br>Bulan &nbsp; : '.$bulan.'</td> 
            <tr>
            <tr>      
                <td align=center >'.$site_name[0]->nama_pt.'&nbsp;-&nbsp;'.$site_fullname['nama_pt'].'</td>         
                <td></td>
            </tr>
       </table>

      ';

      
$p->setHeader($txt);
$p->setFooter(''); 
$p->SetMargins(5,12,5,15);
$p->AddPage('P');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('act_trans5.1');

$html = '
        <table width="100%"  border=1>                           
            <tr repeat >
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=30>Kode</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=100>Nama Perkiraan</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Budget</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Koreksi</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Budget Akhir</td>
            </tr>
            
        </table>';
$i=1;        
$totalDebet=0;
$totalKredit=0;
foreach ($firstlevel as $row){
    $firstJenis_acc = $row->jenis_kode;
    if ($firstJenis_acc == '1'){
        $jenis = 'ASSET';
    }else if ($firstJenis_acc == '2'){
        $jenis = 'KEWAJIBAN';
    }else if ($firstJenis_acc == '3'){
        $jenis = 'EKUITAS';
    }else if ($firstJenis_acc == '4'){
        $jenis = 'PENJUALAN';
    }else if ($firstJenis_acc == '5'){
        $jenis = 'HARGA POKOK PENJUALAN';
    }else if ($firstJenis_acc == '6'){
        $jenis = 'BEBAN OPERASIONAL';
    }else if ($firstJenis_acc == '7'){
        $jenis = 'LAIN-LAIN';
    }

    $html .='<tr>
                <td border=1 size=8  colspan=4 height=7 border=0 align=left valign=middle style=underline,bold>'.$jenis.'</td>
             </tr>';
    $debet=0;
    $kredit=0;
    foreach ($secondlevel as $row2){
        $secondJenis_acc = substr($row2->kode_perkiraan,0,1);
        $a = $firstJenis_acc ==$secondJenis_acc;
        if ($a){
            $kode_perkiraan="";
            $budget = number_format($row2->bsaldo_awal, 2,",", ".");
            $koreksi = number_format($row2->bkoreksi, 2,",", ".");
            $saldo_akhir = number_format($row2->bsaldo_akhir, 2,",", ".");
            $string = str_split($row2->kode_perkiraan);
            foreach ($string as $key => $value) {
                if ($key == 0 || $key == 1) {
                    $kode_perkiraan .= $value.'-';
                }else{
                    if ($key+1 == 4 || $key+1 == 6) {
                        $kode_perkiraan .= $value.'-';
                    }else{
                        $kode_perkiraan .= $value;
                    }
                }
            }

            $html .='<tr>
                        <td border=1 size=7  border=0010 height=7 align=center valign=middle >'.$kode_perkiraan.'</td>
                        <td border=1 size=7  height=7 border=0010 align=left valign=middle >&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.$row2->nama_perkiraan.'</td>
                        <td border=1 size=7  height=7 border=0010 align=right valign=middle >'.$budget.'</td>
                        <td border=1 size=7  height=7 border=0010 align=right valign=middle >'.$koreksi.'</td>
                        <td border=1 size=7  height=7 border=0010 align=right valign=middle >'.$saldo_akhir.'</td>
                     </tr>';
        }

    }  
}


$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('laporan budget'.$date.'.pdf','D');
}else{
$p->output('laporan budget'.$date.'.pdf','I');
}
?>