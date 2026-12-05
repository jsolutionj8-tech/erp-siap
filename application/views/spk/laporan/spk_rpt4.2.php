<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
if($export == 'excel'){
    header("Content-type: application/vdn-ms-excel");
    header("Content-Disposition: attachment; filename= Laporan BAHP by lokasi kerja.xls");
}else{
    global $txt;
    $print ="";
    ##PARAM VALIDATION
    $p = new PDF();
    // Insert a dynamic image from a URL
    $txt = '<table width="100%" align=center>
                <tr>
                    <td align=center  size=24 border=0>Berita Acara Hasil Pekerjaan</td>
                <tr>

            </table>

          ';

          
    $p->setHeader($txt);
    $p->setFooter(''); 
    $p->SetMargins(5,15,5,15);
    $p->AddPage('L');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');
    $p->setType('spk_rpt4.2');
}

$html = '<table width="100%"  border=1>                           
            <tr repeat >
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 rowspan=2 width=10>No</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 colspan=2 >BAHP</td>
                <td  border=1 valign=middle align=left bgcolor="#86decf" size=9 colspan=2>Tanggal</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 rowspan=2>Satuan</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 colspan=3>Pencapaian Fisik</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 rowspan=2>Harga</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 colspan=3>Amount (Rupiah)</td>
            </tr>
            <tr repeat >
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Kode</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=50>Pekerjaan</td>
                <td  border=1 valign=middle align=right bgcolor="#86decf" size=9 colspan=2>Lokasi</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Qty</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >D.Bln.ini</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Sisa</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Bln.ini</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Sd.Bln.ini</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Sisa</td>
            </tr>
            
        ';
if(!($export == 'excel')){
    $html .= '</table>';
}
$i=1;        

foreach ($firstlevel as $row){
    $first = $row->no_kontrak;
    $html .='<tr >
                <td  border=1 valign=middle align=right style=bold>'.$i.'</td>
                <td  border=1011 valign=middle align=left style=bold colspan=4>No. Kontrak : '.$row->no_kontrak.'</td>
                <td  border=1 valign=middle align=center style=bold colspan=2>'.$row->tgl_kontrak.'</td>
                <td  border=1 valign=middle align=left style=bold colspan=3>'.$row->nama_kontraktor.'</td>
                <td  border=1 valign=middle align=right style=bold colspan=3>Total Kontrak : '.number_format($row->nilai_kontrak,0,',','.').'</td>
            </tr>';
    $i++;
    $j=1;
    foreach ($secondlevel as $row2){
        $second = $row2->no_kontrak;
        $secondBahp = $row2->no_bapp;
        $a = $first == $second;
        if($a){
            $html .='<tr >
                <td  border=1 valign=middle align=right >'.$j.'</td>
                <td  border=1110 valign=middle align=left colspan=2>'.$row2->no_bapp.'</td>
                <td  border=1 valign=middle align=left colspan=10>'.$row2->tgl_bapp.'</td>
            </tr>';  
            $j++;  
             $k=1;
        $totalblnni = 0;
        $totalsdblnini=0;
        $totalsisa=0;
        foreach ($thirdlevel as $row3){
            $third = $row3->no_kontrak;
            $thirdBapp = $row3->no_bapp;
            $b=$first==$third;
            $c=$secondBahp==$thirdBapp;
            if($b && $c){
                $totalblnni += $row3->bulan_ini;
                $totalsdblnini += $row3->sd_bulan_ini;
                $totalsisa += $row3->sisa_sd_bulan_ini;
                $html .='<tr >
                        <td  border=1 valign=middle align=right >'.$k.'</td>
                        <td  border=1110 valign=middle align=center >'.$row3->jenis_pekerjaan.'</td>
                        <td  border=1 valign=middle align=left >'.$row3->nama_pekerjaan.'</td>
                        <td  border=1110 valign=middle align=center colspan=2>'.$row3->lokasi.'</td>
                        <td  border=1110 valign=middle align=center >'.$row3->satuan.'</td>
                        <td  border=1110 valign=middle align=right >'.number_format($row3->inti_qtybulan_ini,2,',','.').'</td>
                        <td  border=1110 valign=middle align=right >'.number_format($row3->qty_sdbulan_ini,2,',','.').'</td>
                        <td  border=1110 valign=middle align=right >'.number_format($row3->qty_sisa_sdbulan_ini,2,',','.').'</td>
                        <td  border=1110 valign=middle align=right >'.number_format($row3->harga,0,',','.').'</td>
                        <td  border=1110 valign=middle align=right >'.number_format($row3->bulan_ini,0,',','.').'</td>
                        <td  border=1110 valign=middle align=right >'.number_format($row3->sd_bulan_ini,0,',','.').'</td>
                        <td  border=1110 valign=middle align=right >'.number_format($row3->sisa_sd_bulan_ini,0,',','.').'</td>
                    </tr>';  
                $k++;  
            }
        }
        $html .='<tr >
                <td  border=1 valign=middle align=right colspan=10 style=bold>Total : </td>
                <td  border=1 valign=middle align=right >'.number_format($totalblnni,0,',','.').'</td>
                <td  border=1 valign=middle align=right >'.number_format($totalsdblnini,0,',','.').'</td>
                <td  border=1 valign=middle align=right >'.number_format($totalsisa,0,',','.').'</td>
            </tr>';  
        }
          
    }
     

}


if($export == 'excel'){
    $html .= '</table>';
    $html = str_replace("width=",".",$html);
    echo $html;
}else{
    $p->htmltable($html);
    $date =  date('H:i');
    if($print == 'print'){
    $p->output('laporan BAHP'.$date.'.pdf','D');
    }else{
    $p->output('laporan BAHP'.$date.'.pdf','I');
    }
}
?>