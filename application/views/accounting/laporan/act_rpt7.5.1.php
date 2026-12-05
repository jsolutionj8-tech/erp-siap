<?php ini_set('memory_limit', '-1');
require_once('lib/lib.php');
##INIT PARAM
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=laporan Neraca.xls");

$html = '
        <table width="100%"  border=1>                           
            <tr repeat >     
                <td border=1  valign=middle align=center bgcolor="#86decf" size=9 width=25 height=8>Kode</td>
                <td border=1  valign=middle align=left bgcolor="#86decf" size=9 width=60 height=8 >Nama Perkiraan</td>
                <td border=1  valign=middle align=center bgcolor="#86decf"  size=9 width=10>Saldo Awal</td>
                <td border=1  valign=middle align=center bgcolor="#86decf" size=9 width=30>Saldo Akhir</td>
                <td border=1  valign=middle align=center bgcolor="#86decf" size=9 width=30>No Jurnal</td>
                <td border=1  valign=middle align=center bgcolor="#86decf" size=9 width=30>Jumlah Debet</td>
                <td border=1  valign=middle align=center bgcolor="#86decf" size=9 width=30>Jumlah Kredit</td>
                <td border=1  valign=middle align=center bgcolor="#86decf" size=9 width=30>Tgl Jurnal</td>
                <td border=1  valign=middle align=center bgcolor="#86decf" size=9 width=30>Keterangan</td>
                <td border=1  valign=middle align=center bgcolor="#86decf" size=9 width=30>Kode Act</td>
                <td border=1  valign=middle align=center bgcolor="#86decf" size=9 width=30>No Referensi</td>
            </tr>

            
        </table>';
$i=1;       
$totSaldoAwal=0;
$totDebit = 0;
$totKredit =0;
$totSaldoAkhir=0;
foreach ($firstlevel as $row){
            //$notnull = $row->saldo_awal + $row->jumlah_debet + $row->jumlah_kredit;
            //if ($notnull <> 0){
    if($row->grup != '2'){
        $saldo_akhir = $row->saldo_akhir;
    }else{
       $saldo_akhir = $row->saldo_akhir_lr; 
    }

    $html .='<table>';

                $html .= '<tr>
                                <td border=1 align=center style=bold>'.masking_perk($row->kode_perkiraan).'</td>
                                <td border=1 align=left style=bold>'.$row->nama_perkiraan.'</td>
                                <td border=1 align=right style=bold>'. number_format($row->saldo_awal,'0',',','.').'</td>
                                <td border=1 valign=middle align=right  size=9 style=bold >'. number_format($saldo_akhir,'0',',','.').'</td>
                                <td border=1 align=left colspan=7 style=bold></td>
                            </tr>';
                $totSaldoAwal +=$row->saldo_awal;
                $totDebit=0;
                $totKredit=0;
                foreach ($secondlevel as $row2) {
                    $a = $row->kode_perkiraan == $row2->kode_perkiraan;
                    if($a){
                        if(trim($row2->tm) == '-2'){
                            $tm = 'TBM 1';
                        }else if(trim($row2->tm) == '-1'){
                            $tm = 'TBM 2';
                        }else if(trim($row2->tm) == '0'){
                            $tm = 'TBM 3';
                        }else if(floatval($row2->tm > 0)){
                            $tm = 'TM '.$row2->tm;
                        }else{
                            $tm='-';
                        }

                        $html .= '<tr>
                                    <td border=1 align=left style=bold>'.masking_perk($row2->kode_perkiraan).'</td>
                                    <td border=1 align=left style=bold>'.$row2->nama_perkiraan.'</td>
                                    <td border=1 align=left colspan=2 style=bold></td>
                                    <td border=1 align=center>'.$row2->no_jurnal.'</td>
                                    <td border=1 valign=middle align=right  size=9 >'. number_format($row2->jumlah_debet,'0',',','.').'</td>
                                    <td border=1 valign=middle align=right  size=9 >'. number_format($row2->jumlah_kredit,'0',',','.').'</td>
                                    <td border=1 align=center>'. $row2->tgl_jurnal.'</td>
                                    <td border=1 valign=middle align=left  size=9 >'.$row2->keterangan.'</td>
                                    <td border=1 align=rcenter>'. masking_act($row2->kode_activity).'</td>
                                     <td border=1 align=center>'.$row2->no_referensi.'</td>
                                   
                                </tr>';  
                        $totDebit +=$row2->jumlah_debet;
                        $totKredit += $row2->jumlah_kredit;
                    }
                    
                }

                if(strtoupper($row->status == "D")){
                   $totSaldoAkhir =$row->saldo_awal + $totDebit - $totKredit;   
                }else if(strtoupper($row->status == "K")){
                    $totSaldoAkhir =$row->saldo_awal - $totDebit + $totKredit;   
                }
                 
                $html .= '<tr>
                            <td border=1 align=right colspan=5 size=9 style=bold >Saldo Akhir '.masking_perk($row->kode_perkiraan).' '.$row->nama_perkiraan.'</td>
                            <td border=1 valign=middle align=right   size=9 style=bold>'. number_format($totDebit,'0',',','.').'</td>
                            <td border=1 valign=middle align=right  size=9  style=bold>'. number_format($totKredit,'0',',','.').'</td>
                            <td border=1 align=left colspan=5 style=bold></td>
                        </tr> ';
                $html .='</table>';
           // }
            
}
// $html .= '<tr>
//                 <td border=1 align=right colspan=2 size=9 style=bold>Total</td>
//                 <td border=1 align=right style=bold>'. number_format($totSaldoAwal,'0',',','.').'</td>
//                 <td border=1 valign=middle align=right   size=9 style=bold>'. number_format($totDebit,'0',',','.').'</td>
//                 <td border=1 valign=middle align=right  size=9  style=bold>'. number_format($totKredit,'0',',','.').'</td>
//                 <td border=1 valign=middle align=right  size=9  style=bold>'. number_format($totSaldoAkhir,'0',',','.').'</td>
//             </tr>';        

    
    $html = str_replace('width=', '.', $html);
    echo $html;

?>