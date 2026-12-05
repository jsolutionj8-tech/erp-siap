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

$txt = '<table width="100%" align=center>
            <tr>
                <td align=center  colspan=2 size=24 border=0>Laporan Neraca</td>
            <tr>
           <tr>      
                <td align=left ></td>         
                <td align=right size=9><br>Periode : '.$bln.' '.$tahun.'</td>
            </tr>
        </table>

      ';

      
$p->setHeader($txt);
$p->setFooter(''); 
$p->SetMargins(5,12,5,15);
$p->AddPage('P');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('act_rpt7.2');
}

    $html = '
        <table width="100%"  border=1>                           
            <tr repeat >            
                <td border=1 valign=middle align=center bgcolor="#86decf" size=9 width=25 height=8>Kode PT</td>
                <td border=1 valign=middle align=center bgcolor="#86decf" size=9 width=25 height=8>Kode</td>
                <td border=1 valign=middle align=left bgcolor="#86decf" colspan=3 size=9 height=8>Nama Perkiraan</td>
                <td border=1 valign=middle align=center bgcolor="#86decf" size=9 width=40 height=8>Jumlah</td>
            </tr>
            
        </table>';
$i=1;        

foreach ($kategori as $row){

    $firstKategori=$row->kategori;
    $total=0;
    foreach ($sub_kategori as $row2){
        $secondKategori=$row2->kategori;
        $secondParent = $row2->parent;
        $a=$firstKategori ==$secondParent;
     
        if($a){
            $totalSub=0;
            $lastLevel='';
            foreach ($firstlevel as $row3){
                
                $thirdKategori = $row3->sub_kategori;
                $b=trim($secondKategori) ==trim($thirdKategori);
                if($b){
                    
                    if ($level == '5'){
                        $firstPerkiraan = substr($row3->kode_perkiraan, 0,6);
                        if ($row3->level == '3'){
                            $td='';
                            $style='colspan=3';
                            $jumlah= '';
                         
                        }else if ($row3->level == '4'){
                            $td='<td width=10 border=1011>&nbsp;</td>';
                            $style='colspan=2';
                            $jumlah= number_format($row3->saldo_akhir,'0',',','.');
                            $totalSub += $row3->saldo_akhir;
                       
                        }
                    }else if ($level == '4'){
                        $firstPerkiraan = substr($row3->kode_perkiraan, 0,4);
                        if ($row3->level == '2'){
                            $td='';
                            $style='colspan=3';
                            $jumlah= '';
                        }else if ($row3->level == '3'){
                            $td='<td width=10 border=1011>&nbsp;</td>';
                            $style='colspan=2';
                            $jumlah= number_format($row3->saldo_akhir,'0',',','.');
                            $totalSub += $row3->saldo_akhir;
                        }
                    }else if ($level == '3'){
                        $firstPerkiraan = substr($row3->kode_perkiraan, 0,2);
                        if ($row3->level == '1'){
                            $td='';
                            $style='colspan=3';
                            $jumlah= '';
                        }else if ($row3->level == '2'){
                            $td='<td width=10 border=1011>&nbsp;</td>';
                            $style='colspan=2';
                            $jumlah= number_format($row3->saldo_akhir,'0',',','.');      
                            $totalSub += $row3->saldo_akhir;                      
                        }
                    }else if ($level == '2'){
                        $firstPerkiraan = substr($row3->kode_perkiraan, 0,1);
                        if ($row3->level == '1'){
                            $td='';
                            $style='colspan=3';
                            $jumlah= number_format($row3->saldo_akhir,'0',',','.'); 
                            $totalSub += $row3->saldo_akhir; 

                        }
                    }
                    $perkiraan = masking_perk($row3->kode_perkiraan);

                     if ($export == 'excel'){

    $html .='<table>';
}

                    $html .= '<tr>
                                <td border=1 align=center style=bold></td>
                                <td border=1 align=center style=bold>'.$perkiraan.'</td>
                                    '.$td.'
                                    <td border=1110 valign=middle align=left  '.$style.' style=bold size=9 >'.$row3->nama_perkiraan.'</td>
                                    <td border=1 valign=middle align=right  size=8  style=bold>'.$jumlah.'</td>
                                </tr>';
                    foreach ($secondlevel as $row4){
                        if ($level == '5'){
                            $secondPerkiraan = substr($row4->kode_perkiraan, 0,6);
                        }else if($level == '4'){
                            $secondPerkiraan = substr($row4->kode_perkiraan, 0,4);
                        }else if($level == '3'){
                            $secondPerkiraan = substr($row4->kode_perkiraan, 0,2);
                        }else if($level == '2'){
                            $secondPerkiraan = substr($row4->kode_perkiraan, 0,1);
                        }
                         
                        
                        $c = $firstPerkiraan == $secondPerkiraan;
                        if ($c){
                                $html .= '<tr>
                                            <td border=1 align=center style=bold>'.$row4->kode_pt.'</td>
                                            <td border=1 align=center style=bold>'.masking_perk($row4->kode_perkiraan).'</td>
                                            <td width=10 border=1011 ></td><td width=10 border=1010></td>
                                            <td border=1110 valign=middle align=left   size=9 >'.$row4->nama_perkiraan.'</td>
                                            <td border=1 valign=middle align=right  size=8  >'. number_format($row4->saldo_akhir,'0',',','.').'</td>
                                        </tr>';
                            }
                    }
                }
                
            }

            $html .= '                        
            <tr>
            <td border=1011  bgcolor=#e9e9e9></td>
                <td border=1010 valign=middle colspan=4 align=left  bgcolor=#e9e9e9 size=9 style=bold height=8>Total '.$row2->kategori.'</td>
                <td border=1110 valign=middle align=right bgcolor=#e9e9e9 size=8 style=bold>'.number_format($totalSub,'0',',','.').'</td>
            </tr>';
            $total += $totalSub;


        }
    }
    $html .= '                       
            <tr>
            <td border=1011  bgcolor=#cccccc></td>
                <td border=1010 valign=middle align=left  colspan=4 bgcolor=#cccccc size=9 style=bold height=9>Total '.$row->kategori.'</td>
                <td border=1110 valign=middle align=right bgcolor=#cccccc size=8 style=bold>'.number_format($total,'0',',','.').'</td>
            </tr>';
            $html .='</table>';
}
 if ($export == 'excel'){
    
    $html = str_replace('width=', '.', $html);
    echo $html;

}else{
    $p->htmltable($html);
    $date =  date('H:i');
    if($print == 'print'){
    $p->output('laporan neraca'.$date.'.pdf','D');
    }else{
    $p->output('laporan neraca'.$date.'.pdf','I');
    }
}
?>