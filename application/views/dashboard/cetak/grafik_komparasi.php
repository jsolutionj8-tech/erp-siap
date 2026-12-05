<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');

$judul = 'Grafik Komparasi (Panen, Potensi Panen dan Timbang Pabrik)';
$judul_sub_str = substr($judul, 0,16);

//pilihan export
if ($export == 'excel'){
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=lamp_".$judul_sub_str."_".$x.".xls");
}else{
    $this->load->library('fpdf');
    ##INIT PARAM
    global $txt;
    $print ="";
    ##PARAM VALIDATION

    $p = new PDF();

    $txt = '<table width="100%" align=left>
                    <tr>
                        <td align=left  size=18 border=0>&nbsp;</td>
                    <tr>
                    <tr>
                        <td align=left  size=14 border=0>Lampiran Tabel '.$judul.'</td>
                    <tr>
                    <tr>
                        <td align=left  size=10 border=0>'.$site_name['nama_pt'].'</td>
                    <tr>
                    <tr>
                        <td align=left  size=9 border=0>'.$x.'</td>
                    <tr>
                </table>';


    $p->setHeader($txt);
    $p->setFooter('');   
    $p->SetMargins(5,12,5,15);
    $p->AddPage('P');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');
    $p->setType('das_rpt1.1');
}

$html = '
    <table width="100%">                           
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>No.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>Tanggal</td>
            <td border=1 valign=middle align=right bgcolor="#86DECF" size=9>Potensi Panen (ton)</td>
            <td border=1 valign=middle align=right bgcolor="#86DECF" size=9>Realisasi Panen (ton)</td>
            <td border=1 valign=middle align=right bgcolor="#86DECF" size=9>Timbang Pabrik (ton)</td>
        </tr>';

$i= 0;
$tot_panen = 0;$tot_potensi = 0;$tot_olah_tbs = 0;
foreach ($result->result() as $row) {
    $i++;
    $tot_panen += floatval($row->val_panen);
    $tot_potensi += floatval($row->val_potensi);
    $tot_olah_tbs += floatval($row->val_olah_tbs);
    $html .="<tr>
                <td border=1 align=center size=8 width=15>".$i."</td>
                <td border=1 align=center size=8>".date('d-m-Y', strtotime($row->tgl))."</td>
                <td border=1 valign=middle align=right size=8>".$row->val_potensi."</td>
                <td border=1 valign=middle align=right size=8>".$row->val_panen."</td>
                <td border=1 valign=middle align=right size=8>".$row->val_olah_tbs."</td>
            </tr>";           
    }
    $html .="<tr>
                <td border=1 align=right colspan=2 size=9 style=bold>Total</td>
                <td border=1 align=right size=8 style=bold>".number_format($tot_potensi, 2, ",", "."). "</td>
                <td border=1 align=right size=8 style=bold>".number_format($tot_panen, 2, ",", "."). "</td>
                <td border=1 align=right size=8 style=bold>".number_format($tot_olah_tbs, 2, ",", "."). "</td>
            </tr>";
$html .="</table>";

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