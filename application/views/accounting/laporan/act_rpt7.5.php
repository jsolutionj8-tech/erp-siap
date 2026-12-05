<?php ini_set('memory_limit', '-1');
require_once('lib/lib.php');
##INIT PARAM
global $txt;
if ($export == 'excel'){
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=laporan Neraca.xls");
}else{
$print ="";
##PARAM VALIDATION

$p = new PDF();
// Insert a dynamic image from a URL
if ($bulan =='01'){
    $bln='Januari';
}else if ($bulan =='02'){
    $bln='Februari';
}else if ($bulan =='03'){
    $bln='Maret';
}else if ($bulan =='04'){
    $bln='April';
}else if ($bulan =='05'){
    $bln='Mei';
}else if ($bulan =='06'){
    $bln='Juni';
}else if ($bulan =='07'){
    $bln='Juli';
}else if ($bulan =='08'){
    $bln='Agustus';
}else if ($bulan =='09'){
    $bln='September';
}else if ($bulan =='10'){
    $bln='Oktober';
}else if ($bulan =='11'){
    $bln='November';
}else if ($bulan =='12'){
    $bln='Desember';
} 
if(isset($site_name[0]->nama_pt)){
    $nama_pt = $site_name[0]->nama_pt.'&nbsp;-&nbsp;'.$site_fullname['nama_pt'];
}else{
    $nama_pt="";
}
$txt = '<table width="100%" align=center>
            <tr>
                <td align=center  colspan=2 size=24 border=0>Laporan Neraca</td>
            <tr>
           <tr>      
                 <td align=left ><br>'.$nama_pt.'</td>         
                <td align=right size=9><br>Periode : '.$bln.' '.$tahun.'</td>  
            </tr>
        </table>

      ';

      
$p->setHeader($txt);
$p->setFooter(''); 
$p->SetMargins(5,12,5,15);
$p->AddPage('L');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('act_rpt7.4');
}
$html = '
        <table width="100%"  border=1>                           
            <tr repeat >            
                <td border=1 rowspan=2 valign=middle align=center bgcolor="#86decf" size=9 width=25 height=8>Kode</td>
                <td border=1 rowspan=2 valign=middle align=left bgcolor="#86decf" size=9 width=60 height=8 colspan=2>Nama Perkiraan</td>
                <td border=1 rowspan=2 valign=middle align=center bgcolor="#86decf"  size=9 width=10>Saldo Awal</td>
                <td border=1 colspan=2 valign=middle align=center bgcolor="#86decf" size=9 >Mutasi</td>
                <td border=1 rowspan=2 valign=middle align=center bgcolor="#86decf" size=9 width=30>Saldo Akhir</td>
            </tr>
            <tr repeat >            
                <td border=1 valign=middle align=center bgcolor="#86decf" size=9 width=30 height=8>Debet</td>
                <td border=1 valign=middle align=center bgcolor="#86decf" size=9 width=30 height=8>Kredit</td>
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
        if ($export == 'excel'){

            $html .='<table>';
        }
                $html .= '<tr>
                        <td border=1 align=center style=bold>'.masking_perk($row->kode_perkiraan).'</td>
                        <td border=1 align=left colspan=2 style=bold>'.$row->nama_perkiraan.'</td>
                        <td border=1 align=right style=bold>'.number_format($row->saldo_awal,'0',',','.').'</td>
                        <td border=1 valign=middle align=right size=9 colspan=2>&nbsp;</td>
                        <td border=1 valign=middle align=right size=9 style=bold >'. number_format($saldo_akhir,'0',',','.').'</td>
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
                                    <td border=1 align=center>'.$row2->no_jurnal.'</td>
                                    <td border=1 align=center >'.$tm.'</td>
                                    <td border=1 align=center>'. $row2->tgl_jurnal.'</td>
                                    <td border=1 valign=middle align=left  size=9 rowspan=2>'. wordwrap($row2->keterangan,30, '<br />',true).'</td>
                                    <td border=1 valign=middle align=right  size=9  rowspan=2>'. number_format($row2->jumlah_debet,'0',',','.').'</td>
                                    <td border=1 valign=middle align=right  size=9  rowspan=2>'. number_format($row2->jumlah_kredit,'0',',','.').'</td>
                                    <td border=1 valign=middle align=right  size=9  rowspan=2>&nbsp;</td>
                                </tr>';  
                        $html .= '<tr>
                                    <td border=1 align=center>'.$row2->no_referensi.'</td>
                                    <td border=1 align=center >'.$tm.'</td>
                                    <td border=1 align=rcenter>'. masking_act($row2->kode_activity).'</td>
                                </tr>';    
                        $totDebit +=$row2->jumlah_debet;
                        $totKredit += $row2->jumlah_kredit;
                    }
                    
                }
                if($row->grup == '2'){
                    $totSaldoAkhir =$row->saldo_awal + $totDebit - $totKredit;   
                }else{
                   if(strtoupper($row->status == "D")){
                       $totSaldoAkhir =$row->saldo_awal + $totDebit - $totKredit;   
                    }else if(strtoupper($row->status == "K")){
                        $totSaldoAkhir =$row->saldo_awal - $totDebit + $totKredit;   
                    }  
                }
                
                 
                $html .= '<tr>
                            <td border=1 align=right colspan=4 size=9 style=bold >Saldo Akhir '.masking_perk($row->kode_perkiraan).' '.$row->nama_perkiraan.'</td>
                            <td border=1 valign=middle align=right   size=9 style=bold>'. number_format($totDebit,'0',',','.').'</td>
                            <td border=1 valign=middle align=right  size=9  style=bold>'. number_format($totKredit,'0',',','.').'</td>
                            <td border=1 valign=middle align=right  size=9  style=bold>'. number_format($totSaldoAkhir,'0',',','.').'</td>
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
   
 if ($export == 'excel'){
    
    $html = str_replace('width=', '.', $html);
    echo $html;

}else{
    $p->htmltable($html);
    $date =  date('H:i');
    if($print == 'print'){
    $p->output('laporan neraca Lajur'.$date.'.pdf','D');
    }else{
    $p->output('laporan neraca Lajur'.$date.'.pdf','I');
    }
}
?>