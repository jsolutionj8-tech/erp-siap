<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
if($export == 'excel'){
    header("Content-type: application/vdn-ms-excel");
    header("Content-Disposition: attachment; filename= Laporan TAHK by lokasi kerja.xls");
}else{
    global $txt;
    $print ="";
    ##PARAM VALIDATION
    $p = new PDF();
    // Insert a dynamic image from a URL
    $txt = '<table width="100%" align=center>
                <tr>
                    <td align=center  size=24 border=0>Transaksi Aktivitas Harian Kontraktor</td>
                <tr>

            </table>

          ';          
    $p->setHeader($txt);
    $p->setFooter(''); 
    $p->SetMargins(5,12,5,15);
    $p->AddPage('L');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');
    $p->setType('spk_rpt3.2');
}

$html = '
        <table width="100%"  border=1>                           
            <tr repeat >
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9  width=10>No</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9  >Kode </td>
                <td  border=1 valign=middle align=left bgcolor="#86decf" size=9  width=50>Pekerjaan</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >lokasi</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Sat</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Pencapaian Fisik</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Harga</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Amount (Rupiah)</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >No Bapp</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Tanggal</td>
            </tr>            
        ';
if(!($export == 'excel')){
    $html .= '</table>';
}
$i=1;        
$lastHeading="";
foreach ($firstlevel as $row){
    $first = $row->dept;
    $firstjenis = $row->jenis_pekerjaan;
    if ($lastHeading="" || $first!=$lastHeading){
        $html .='<tr >
                    <td border=1></td>
                    <td  border=1 valign=middle align=left style=bold colspan=11>'.$row->nama_dept.'</td>
                  
                </tr>';
    }
    $lastHeading=$row->dept;
    $i++;
    $j=1;
    $totalintiFisik=0;
    $totalplasmaFisik=0;
    $totaliniNilai=0;
    $totalplasmaNilai=0;
    foreach ($secondlevel as $row2){
        $second = $row2->kode_department;
        $secondJenis=$row2->jenis_pekerjaan;
        $namaTotal = $row2->nama_pekerjaan;
        $a = $first == $second;
        $a = $firstjenis == $secondJenis;
        if($a){
            $totalintiFisik += $row2->inti_qtybulan_ini;
            $totalplasmaFisik +=  $row2->plasma_qtybulan_ini;
            $totaliniNilai +=  $row2->bulan_ini;
            $totalplasmaNilai += $row2->sd_bulan_ini;
            $html .='<tr >
                <td  border=1 valign=middle align=right >'.$j.'</td>
                <td  border=1110 valign=middle align=center >'.$row2->jenis_pekerjaan.'</td>
                <td  border=1 valign=middle align=left >'.$row2->nama_pekerjaan.'</td>
                <td  border=1 valign=middle align=center >'.$row2->lokasi.'</td>
                <td  border=1 valign=middle align=center >'.$row2->satuan.'</td>
                <td  border=1 valign=middle align=right >'.number_format($row2->inti_qtybulan_ini,2,',','.').'</td>

                <td  border=1 valign=middle align=right >'.number_format($row2->harga,0,',','.').'</td>
                <td  border=1 valign=middle align=right >'.number_format($row2->bulan_ini,0,',','.').'</td>

                <td  border=1 valign=middle align=center >'.$row2->no_tahk.'</td>
                <td  border=1 valign=middle align=left >'.$row2->tgl_tahk.'</td>
            </tr>';  
            $j++;  
        }       
        
    }
     $html .='<tr >
                <td  border=1 valign=middle align=right colspan=5 style=bold>Total '.$row->nama_pekerjaan.': </td>
                <td  border=1 valign=middle align=right >'.number_format($totalintiFisik,2,',','.').'</td>

                <td border=1></td>
                <td  border=1 valign=middle align=right >'.number_format($totaliniNilai,0,',','.').'</td>

                <td border=1></td>
                <td border=1></td>
            </tr>'; 
        

}


if($export == 'excel'){
    $html .= '</table>';
    $html = str_replace('width=','.',$html);
    echo $html;
}else{
    $p->htmltable($html);
    $date =  date('H:i');
    if($print == 'print'){
    $p->output('laporan TAHK'.$date.'.pdf','D');
    }else{
    $p->output('laporan TAHK'.$date.'.pdf','I');
    }
}
?>