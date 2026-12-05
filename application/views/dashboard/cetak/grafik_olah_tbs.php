<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');

$judul = 'Grafik Olah TBS';

//pilihan export
if ($export == 'excel'){
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=lamp_".$judul."_".$x.".xls");
}else{
    $this->load->library('fpdf');
    ##INIT PARAM
    global $txt;
    $print ="";
    ##PARAM VALIDATION

    $p = new PDF();

    $txt = '<table width="80%" align=left>
                    <tr>
                        <td align=left  size=18 border=0>&nbsp;</td>
                    <tr>
                    <tr>
                        <td align=left  size=16 border=0>Detail '.$judul.'</td>
                    <tr>
                    <tr>
                        <td align=left  size=12 border=0>'.$site_name['nama_pt'].'</td>
                    <tr>
                    <tr>
                        <td align=left  size=9 border=0>'.$x.'</td>
                    <tr>
                </table>';


    $p->setHeader($txt);
    $p->setFooter('');   
    $p->SetMargins(5,12,5,15);
    $p->AddPage('L');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');
    $p->setType('das_rpt1.1');
}
//set table heading
$html = '
    <table width="100%">                           
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=15 height=10>No.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=30>Tanggal</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=60>No. Tiket</td>
            <td border=1 valign=middle align=left bgcolor="#86DECF" size=9 width=130>Sumber TBS</td>
            <td border=1 valign=middle align=right bgcolor="#86DECF" size=9>Berat Bersih</td>
        </tr>';
    if(!($export == 'excel')){
        $html .= '</table>';
    }    
$i= 1;
$total = 0;
foreach ($firstLevel as $row) {
    $firstDate = $row->tgl;
    $html .='<tr >
                <td border=1 valign=middle align=center style=bold>'.$i.'</td>
                <td border=1 valign=middle align=center style=bold>'.date('d-m-Y', strtotime($row->tgl)).'</td>
                <td border=1 valign=middle align=center colspan=3 size=9>&nbsp;</td>
            </tr>';
    $i++;
    $j=1;
    $subtotal = 0;
    foreach ($secondLevel as $row2){
        $secondDate = $row2->tgl;
        $a = $firstDate == $secondDate;
        if($a){
            $subtotal += $row2->netto;
            $total += $row2->netto;
            $html .='<tr>
                        <td border=1 valign=middle align=right colspan=2 size=9>'.$j.'</td>
                        <td border=1 valign=middle align=center>'.$row2->kode.'</td>
                        <td border=1 valign=middle align=left>'.($row2->lokasi == '1' ? 'External - '.$row2->nama_suplier : 'Internal - '.$row2->lokasi_buah).'</td>
                        <td border=1 valign=middle align=right>'.number_format($row2->netto,2,',','.').'</td>
                    </tr>';  
            $j++;
        }
    }
        $html .='<tr>
                 <td border=1 valign=middle align=right colspan=4 style=bold>Subtotal : </td>
                 <td border=1 valign=middle align=right style=bold>'.number_format($subtotal,2,',','.').'</td>
                 </tr>';

}
        $html .='<tr>
                    <td border=1 valign=middle align=right colspan=4 style=bold>Total : </td>
                    <td border=1 valign=middle align=right style=bold>'.number_format($total,2,',','.').'</td>
                </tr>';
    
if ($export == 'excel'){
    $html = str_replace('width=', '.', $html);
    echo $html;
}else{
    $p->htmltable($html);
    $date =  date('H:i');
    if($print == 'print'){
    $p->output('lamp_'.$judul.'_'.$x.'.pdf','D');
    }else{
    $p->output('lamp_'.$judul.'_'.$x.'.pdf','I');
    }  
}
?>