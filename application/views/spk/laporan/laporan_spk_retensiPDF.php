<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
$date =  date('H:i');
global $txt;
$txt = '<table width="100%" align=center>
                <tr>
                    <td align=center  size=24 border=0 colspan=7><h2>Surat Perintah Kerja</h2></td>
                <tr>
            </table>';
##PARAM VALIDATION
if($export == 'excel'){
    header("Content-type: application/vdn-ms-excel");
    header("Content-Disposition: attachment; filename= Laporan SPK Retensi ".$date.".xls");
}else{
    $print ="";
    $p = new PDF();
    $is_images = '';
  
    $p->setHeader($txt);
    $p->setFooter('');   
    $p->SetMargins(5,12,5,20);
    $p->AddPage('L','');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');
    $p->setType('rpt_spk1.1');
}

    $html = '<table width="100%"  border=1>                           
                <tr repeat>
                    <td border=1 valign=middle align=center bgcolor="#86decf" size=8 width=10 rowspan=2>No</td>
                    <td border=1 valign=middle align=center bgcolor="#86decf" size=8 colspan=5>KONTRAK</td>
                    <td border=1 valign=middle align=center bgcolor="#86decf" size=8 colspan=2>RETENSI</td>
                    <td border=1 valign=middle align=center bgcolor="#86decf" size=8 rowspan=2 width=25>Total BAHP</td>
                    <td border=1 valign=middle align=center bgcolor="#86decf" size=8 rowspan=2 width=23>Total Retensi</td>
                </tr>
                <tr repeat>
                    <td  border=1 valign=middle align=center bgcolor="#86decf" size=8 width=30>No.Kontrak</td>
                    <td  border=1 valign=middle align=center bgcolor="#86decf" size=8 width=10>Tanggal</td>
                    <td  border=1 valign=middle align=center bgcolor="#86decf" size=8 >Kontraktor</td>
                    <td  border=1 valign=middle align=center bgcolor="#86decf" size=8 >Nama Pekerjaan</td>
                    <td  border=1 valign=middle align=center bgcolor="#86decf" size=8 width=10>Periode Kontrak</td>
                    <td  border=1 valign=middle align=center bgcolor="#86decf" size=8 width=30>No.Retensi</td>
                    <td  border=1 valign=middle align=center bgcolor="#86decf" size=8 width=10>Tanggal</td>
                </tr>
            ';
if(!($export == 'excel')){$html .= '</table>';}
$arr0 = array();
foreach ($first_level as $row0) {
    if (!in_array($row0->kode_pt, $arr0)) {
        $total_retensi=0;
        $i=1;
        $html .= '<tr >
                    <td  border=1 valign=middle align=left  size=8 colspan=10 style=bold>KEBUN :'.$row0->nama_pt.'</td>
                </tr>';
        
        foreach ($second_level as $row){
            if ($row0->kode_pt == $row->kode_pt) {
                
                $html .= '<tr>
                            <td  border=1 valign=top align=center size=7>'.$i.'</td>
                            <td  border=1 valign=top align=center size=7>'.$row->no_kontrak.'</td>
                            <td  border=1 valign=top align=center size=7 >'.$row->tgl_kontrak.'</td>
                            <td  border=1 valign=top align=left size=7 >'.$row->nama_kontraktor.'</td>
                            <td  border=1 valign=top align=left size=7 >'.$row->nama_proyek.'</td>
                            <td  border=1 valign=top align=center size=7>'.$row->tgl_mulai.'<br> s/d <br>'.$row->tgl_akhir.'</td>
                            <td  border=1 valign=top align=center size=7>'.$row->no_retensi.'</td>
                            <td  border=1 valign=top align=center size=7 >'.($row->no_retensi != '' ? date('d/m/Y',strtotime($row->tgl_retensi)) : '').'</td>
                            <td  border=1 valign=top align=right size=7 >'.number_format($row->total_bahp,'0',',','.').'</td>
                            <td  border=1 valign=top align=right size=7 >'.number_format($row->total_retensi,'0',',','.').'</td>
                        </tr>';
                $i++;
                $total_retensi += $row->total_retensi;
                    
            }
        }
        $html .= '<tr border=1>
                    <td valign=middle align=right  size=7 width=10 colspan=9 style=bold>TOTAL : '.$row0->nama_pt.'</td>
                    <td style=bold size=7 align=right>'.number_format($total_retensi,'0',',','.').'</td>
                </tr>';
        array_push($arr0, $row0->kode_pt);
    }
}



if($export == 'excel'){
    $html .= '</table>';
    $html = str_replace('width=','.',$html);
    echo $txt;
    echo $html;
}else{
    $p->htmltable($html);
    ob_end_clean();
    if($print == 'print'){
        $p->output('Laporan SPK Rekap'.$date.'.pdf','D');
    }else{
        $p->output('Laporan SPK Rekap'.$date.'.pdf','I');
    }
}

?>