<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM

if($export == 'excel'){
    header("Content-type: application/vdn-ms-excel");
    header("Content-Disposition: attachment; filename=laporan TAHK rekap.xls");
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
    $p->AddPage('P');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');
    $p->setType('spk_rpt3.1');
}


$html = '
        <table width="100%"  border=1>                           
            <tr repeat >
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=30 rowspan=2 width=10>No</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 colspan=4 >TAHK</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 rowspan=2>Amount (Rupiah) </td>

                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 rowspan=2>Total</td>
            </tr>
            <tr repeat >
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 colspan=2>Nomor</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 colspan=2 0>Tgl</td>
            </tr>            
        ';
if(!($export == 'excel')){
    $html .= '</table>';
}
$i=1;        

foreach ($firstlevel as $row){
    $first = $row->no_kontrak;
    $html .='<tr >
                <td  border=1 valign=middle align=right >'.$i.'</td>
                <td  border=1011 valign=middle align=left style=bold>No. Ktr :</td>
                <td  border=1110 valign=middle align=left>'.$row->no_kontrak.'</td>
                <td  border=1 valign=middle align=left >'.$row->tgl_kontrak.'</td>
                <td  border=1 valign=middle align=left colspan=4>'.$row->nama_kontraktor.'</td>
            </tr>';
    $i++;
    $j=1;
    foreach ($secondlevel as $row2){
        $second = $row2->no_kontrak;
        $a = $first==$second;
        if($a){
            $html .='<tr >
                <td  border=1 valign=middle align=right >'.$j.'</td>
                <td  border=1110 valign=middle align=right colspan=2>'.$row2->no_tahk.'</td>
                <td  border=1 valign=middle align=right colspan=2>'.$row2->tgl_tahk.'</td>
                <td  border=1 valign=middle align=right >'.number_format($row2->nilai_inti,0,',','.').'</td>
                <td  border=1 valign=middle align=right >'.number_format($row2->nilai_total,0,',','.').'</td>
            </tr>';  
            $j++;  
        }
    }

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