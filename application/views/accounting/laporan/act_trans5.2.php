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
                <td align=center  rowspan=2 size=24 >Budget COA dan Aktifitas</td>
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
$p->setType('act_trans5.2');

$html = '
        <table width="100%"  border=1>                           
            <tr repeat >
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=30>Kode</td>
                <td  border=1 colspan=3 valign=middle align=center bgcolor="#86decf" size=9 width=100>Nama Perkiraan</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Quantity</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Harga</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Total Akhir</td>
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
                <td size=8  colspan=7 height=7 border=0111 align=left valign=middle style=underline,bold>'.$jenis.'</td>
             </tr>';
    $debet=0;
    $kredit=0;
    foreach ($secondlevel as $row2){
        $secondKode = $row2->kode_perkiraan;
        $secondJenis_acc = substr($row2->kode_perkiraan,0,1);
        $a = $firstJenis_acc ==$secondJenis_acc;
        if ($a){
            $kode_perkiraan="";
            $budget = number_format($row2->bsaldo_awal, 2,",", ".");
            $koreksi = number_format($row2->bjumlah, 2,",", ".");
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
                        <td  border=1 size=7  style=bold height=7 align=center valign=middle >'.$kode_perkiraan.'</td>
                        <td  border=1 size=7  style=bold colspan=6 height=7  align=left valign=middle >'.$row2->nama_perkiraan.'</td>
                     </tr>';
             $grandTotal=0;
             foreach ($thirdlevel as $row3){
                $thirdKode=$row3->kode_perkiraan;
                $jumlah = number_format($row3->jumlah_qb, 2,",", ".");
                $harga = number_format($row3->harga_b, 2,",", ".");
                $total = number_format($row3->total_b, 2,",", ".");
                $b = $secondKode == $thirdKode;
                $kode_activity="";
                $string = str_split($row3->kode_activity);
                foreach ($string as $key => $value) {
                    if ($key == 0 ) {
                        $kode_activity .= $value.'-';
                    }else{
                        if ($key+1 == 3 || $key+1 == 5 | $key+1 == 7) {
                            $kode_activity .= $value.'-';
                        }else{
                            $kode_activity .= $value;
                        }
                    }
                }
                if ($b){

                    if ($row3->level == '5'){
                        $grandTotal += $row3->total_b;
                        $tableTD =" <td width=1 border=1011></td>
                                    <td width=1 border=1010></td>
                                    <td border=1110 size=7  height=7  align=left valign=middle >".$row3->nama_activity."</td>
                                        ";
                    }else{
                        $tableTD =" <td width=1 border=1011></td>
                                    <td border=1110 colspan=2 size=7  height=7  align=left valign=middle >".$row3->nama_activity."</td>
                                        ";
                    }
                    $html .='<tr>
                                <td border=1 size=7  height=7 align=center valign=middle >'.$kode_activity.'</td>
                                '.$tableTD.'
                                <td border=1 size=7  height=7  align=right valign=middle >'.$jumlah.'</td>
                                <td border=1 size=7  height=7  align=right valign=middle >'.$harga.'</td>
                                <td border=1 size=7  height=7  align=right valign=middle >'.$total.'</td>
                             </tr>';
                }
             }
              $html .='<tr>
                                <td border=1 size=8  style=bold colspan=6 height=7 align=right valign=middle >Total '.$row2->nama_perkiraan.' </td>
                                <td border=1 size=8 style=bold  height=7  align=right valign=middle >'.number_format($grandTotal, 2,",", ".").'</td>
                             </tr>';
                
        }


    }  
     $html .='<tr>
                            <td colspan=7 border=0>&nbsp; </td>
                         </tr>';
  
}


$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('laporan budget'.$date.'.pdf','D');
}else{
$p->output('laporan budget'.$date.'.pdf','I');
}
?>