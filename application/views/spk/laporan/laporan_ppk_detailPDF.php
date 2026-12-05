<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
$date =  date('H:i');
global $txt;
$txt = '<table width="100%" align=center>
                    <tr>
                        <td align=center  size=24 border=0 colspan=10><h2>Permohonan Perintah Kerja detail</h2></td>
                    <tr>
                </table>';

if($export == 'excel'){
    header("Content-type: application/vdn-ms-excel");
    header("Content-Disposition: attachment; filename=laporan ppk rekap ".$date.".xls");
}else{
    $this->load->library('fpdf');    
    $print ="";
    ##PARAM VALIDATION
    $p = new PDF();
    $is_images = '';
    $p->setHeader($txt);
    $p->setFooter('');   
    $p->SetMargins(5,12,5,20);
    $p->AddPage('L','');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');
    $p->setType('rpt_ppk1.1');
}


    $html = '<table width="100%"  border=1>                           
                <tr repeat>
                    <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=5>No</td>
                    <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 colspan=3 width=30>No.PPK</td>
                    <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=10>Tanggal</td>
                    <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=50>Kontraktor</td>
                    <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 colspan=2 width=20>Quantity</td>
                    <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=40>Harga</td>
                    <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=30>TOTAL</td>
                </tr>   
            ';
    if(!($export == 'excel')){
        $html .= '</table>';
    }
    $arr0 = array();

foreach ($first_level as $row0) {
    if (!in_array($row0->kode_pt, $arr0)) {
        
        $i=1;
        $arr = array();
        $html .= '<tr >
                    <td  border=1 valign=middle align=left  size=8 colspan=10 style=bold>KEBUN :'.$row0->nama_pt.'</td>
                </tr>';
        
        foreach ($second_level as $row){
            if (!in_array($row->no_ppk, $arr)) {
                $total=0;
                if ($row0->kode_pt == $row->kode_pt) {
                    $html .= '<tr bgcolor="#B8B81A">
                                <td  border=1 valign=middle align=right size=8 style=bold>'.$i.'</td>
                                <td  border=1 valign=middle align=left colspan=3 size=8 style=bold>'.$row->no_ppk.'</td>
                                <td  border=1 valign=middle align=center size=8>'.$row->tgl_ppk.'</td>
                                <td  border=1011 valign=middle align=center  size=8 colspan=2>'.$row->nama_kontraktor.'</td>
                                <td  border=1110 valign=middle align=center  size=8 colspan=3 style=bold>Periode Kerja '.$row->tgl_mulai.' s/d '.$row->tgl_akhir.'</td>
                            </tr>';
                    $i++;
                    array_push($arr, $row->no_ppk);
                    $j=1;
                    foreach ($second_level as $row1){
                        if ($row->no_ppk == $row1->no_ppk) {
                            $html .= '<tr>
                                        <td  border=1 valign=middle align=right  size=8>'.$j.'</td>
                                        <td  border=1 valign=middle align=center  size=8>'.$row1->lokasi.'</td>
                                        <td  border=1 valign=middle align=center  size=8>'.$row1->jenis_pekerjaan.'</td>
                                        <td  border=1 valign=middle align=center  size=8 colspan=3>'.$row1->nama_pekerjaan.'</td>
                                        <td  border=1 valign=middle align=right  size=8 width=20>'.number_format($row1->quantity,'2',',','.').'</td>
                                        <td  border=1 valign=middle align=center  size=8 width=10>'.$row1->satuan.'</td>
                                        <td  border=1 valign=middle align=right  size=8>'.number_format($row1->harga,'0',',','.').'</td>
                                        <td  border=1 valign=middle align=right  size=8>'.number_format($row1->harga_total,'0',',','.').'</td>
                                    </tr>';
                            $j++;
                            $total += $row1->harga_total;
                        }
                        
                    }
                    
                }

                $html .= '<tr border=1>
                            <td bgcolor="#cccccc" valign=middle align=right  size=8 width=10 colspan=9>'.$row->no_ppk.'</td>
                            <td bgcolor="#cccccc" size=8 align=right>'.number_format($total,'0',',','.').'</td>
                        </tr>';
            }
        }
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
    if($print == 'print'){
        $p->output('Laporan PPK Rekap'.$date.'.pdf','D');
    }else{
        $p->output('Laporan PPK Rekap'.$date.'.pdf','I');
    }

}
   


?>