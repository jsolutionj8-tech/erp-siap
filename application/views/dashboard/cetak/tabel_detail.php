<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');

$judul = 'Grafik';

if($jenis == 1) {
    $judul = 'Grafik Tanam';
} else if($jenis == 2) {
    $judul = 'Grafik Panen';
} else if($jenis == 3) {
    $judul = 'Grafik Pembebasan Lahan';
} else if($jenis == 4) {
    $judul = 'Grafik Olah TBS';
} else if($jenis == 5) {
    $judul = 'Grafik Penjualan CPO';
}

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

    $txt = '<table width="70%" align=left>
                    <tr>
                        <td align=left  size=18 border=0>&nbsp;</td>
                    <tr>
                    <tr>
                        <td align=left  size=16 border=0>Lampiran Tabel '.$judul.'</td>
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
    $p->AddPage('P');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');
    $p->setType('das_rpt1.1');
}
//set table heading

$header1 = 'Kode';
$header2 = 'Tanggal';
$header3 = 'Value';

if($jenis == 1) {
    $header1 = 'Kode. Blok';
    $header2 = 'Tanggal';
    $header3 = 'Fisik Hasil';
} else if($jenis == 2) {
    $header1 = 'Kode. Blok';
    $header2 = 'Tanggal';
    $header3 = 'Fisik Hasil';
} else if($jenis == 3) {
    $header1 = 'No. Persil';
    $header2 = 'Tanggal';
    $header3 = 'Luas Tanah';
} else if($jenis == 4) {
    $header1 = 'Nomor Tiket';
    $header2 = 'Tanggal';
    $header3 = 'Berat';
} else if($jenis == 5) {
    $header1 = 'Nomor Surat Jalan';
    $header2 = 'Tanggal';
    $header3 = 'Berat';
}
$html = '
    <table width="70%">                           
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>No.</td>
            <td border=1 valign=middle align=left bgcolor="#86DECF" size=9>'.$header1.'</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>'.$header2.'</td>
            <td border=1 valign=middle align=right bgcolor="#86DECF" size=9 width=20>'.$header3.'</td>
        </tr>';

$i= 0;
$total = 0;
foreach ($result as $row) {
    $i++;
    $total += floatval($row->value);
    $html .="<tr>
                <td border=1 align=center size=7 width=5>".$i."</td>
                <td border=1 align=left size=7>".$row->kode."</td>
                <td border=1 align=center size=7 width=25>".date('d-m-Y', strtotime($row->tgl))."</td>
                <td border=1 valign=middle align=right size=7 width=25>".number_format($row->value, 2, ",", ".")."</td>
            </tr>";           
    }
    $html .="<tr>
                <td border=1 align=right colspan=3 size=7 style=bold>Total</td>
                <td border=1 align=right size=7 style=bold>".number_format($total, 2, ",", "."). "</td>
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