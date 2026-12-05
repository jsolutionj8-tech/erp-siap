<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
if($export == 'excel'){
    header("Content-type: application/vdn-ms-excel");
    header("Content-Disposition: attachment; filename=Laporan berita acara rekap.xls");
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
    $p->SetMargins(5,12,5,15);
    $p->AddPage('P');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');
    $p->setType('spk_rpt4.1');
}

$html = '<table width="100%"  border=1>                           
            <tr repeat >
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=10>No</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 colspan=2 width=20>No.BAPP</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=20>Tanggal</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Jumlah</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Retensi</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Status Bayar</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=20>Tanggal</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=30 >No. Voucher</td>
            </tr>
        ';
if(!($export == 'excel')){
    $html .= '</table>';
}
$i=1;        

foreach ($firstlevel as $row){
    $first = $row->no_kontrak;
    $html .='<tr>
                <td  border=1 valign=middle align=right rowspan=2>'.$i.'</td>
                <td  border=1001 valign=middle align=left style=bold width=15>No. Ktr :</td>
                <td  border=1000 valign=middle align=left >'.$row->no_kontrak.'</td>
                <td  border=1000 valign=middle align=left >'.$row->tgl_kontrak.'</td>
                <td  border=1100 valign=middle align=left colspan=5>'.$row->nama_kontraktor.'</td>
            </tr>';
    $html .='<tr >
                <td  border=0011 valign=middle align=left style=bold width=15>Periode:</td>
                <td  border=0010 valign=middle align=left>'.$row->tgl_mulai.' s.d '.$row->tgl_akhir.'</td>
                <td  border=0010 valign=middle align=right style=bold>Nilai : </td>
                <td  border=0110 valign=middle align=left colspan=5>'.number_format($row->nilai_kontrak,0,',','.').'</td>
            </tr>';        
    $i++;
    $j=1;
    $total_kontrak=0;
    $total_retensi=0;
    foreach ($secondlevel as $row2){
        $second = $row2->no_kontrak;
        $a = $first==$second;
        if($a){
            $total_kontrak +=$row2->nilai_total;
            $total_retensi +=$row2->nilai_total_retensi;
            $html .='<tr >
                <td  border=1 valign=middle align=right >'.$j.'</td>
                <td  border=1110 valign=middle align=right colspan=2>'.$row2->no_bapp.'</td>
                <td  border=1 valign=middle align=center>'.$row2->tgl_bapp.'</td>
                <td  border=1 valign=middle align=right >'.number_format($row2->nilai_total,0,',','.').'</td>
                <td  border=1 valign=middle align=right >'.number_format($row2->nilai_total_retensi,0,',','.').'</td>
                <td  border=1 valign=middle align=center >'.$row2->status_bapp.'</td>
                <td  border=1 valign=middle align=right >'.$row2->tgl_pp.'</td>
                <td  border=1 valign=middle align=right >'.$row2->no_transaksi.'</td>
            </tr>';  
            $j++;  
        }
    }
    $html .='<tr >
                <td  border=1 valign=middle align=right colspan=4 style=bold>No Kontrak : '.$row->no_kontrak.'</td>
                <td  border=1 valign=middle align=right>'.number_format($total_kontrak,0,',','.').'</td>
                <td  border=1 valign=middle align=right>'.number_format($total_retensi,0,',','.').'</td>
                <td  border=1 valign=middle align=right ></td>
                <td  border=1 valign=middle align=right colspan=3>&nbsp;</td>
               
            </tr>';  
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