<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();
// Insert a dynamic image from a URL

//set header


$txt = '<table width="100%" align=center>
            <tr>
                <td align=center  size=22 border=0>Transaksi NO.PERSIL</td>
            <tr>
        </table>';


$p->setHeader($txt);
$p->setFooter('');   
$p->SetMargins(5,20,5,20);
$p->AddPage('P');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
//
$p->setType('LC_trans1.1');
//set table heading

$i= 0;
$html = "";
foreach ($result as $row) {
    $i++;
    $html .= '
    <table width="100%"  >                           
        <tr>
            <td size=9>Kebun</td>
            <td size=9>:</td>
            <td align=left size=9 width=10>'.$row->kode_pt.'</td>  
            <td align=left size=9 width=120 colspan=2>'.$row->nama_pt.'</td>
        </tr>
        <tr>
            <td size=9>No. KTP</td>
            <td size=9 width=10>:</td>
            <td align=left size=9 width=10>'.$row->no_ktp.'</td>
            <td align=left size=9 width=120 colspan=2>'.$row->nama.'</td>
        </tr>
        <tr>
            <td size=9>No Persil</td>
            <td size=9 width=10>:</td>
            <td align=left size=9 width=10 colspan=5>'.$row->no_persil.'</td>
        </tr>
        <tr>
            <td size=9>Luas Tanah</td>
            <td size=9 width=10>:</td>
            <td align=left size=9 width=10>'.$row->luas_tanah.' Ha</td>
            <td size=9>Harga Tanah Rp.</td>
            <td size=9 colspan=2>'.$row->total_harga_tanah.' Ha</td>
        </tr>
        <tr>
            <td size=9>Kebun Inti</td>
            <td size=9 width=10>:</td>
            <td size=9>'.$row->persen_prsh.' %</td>
            <td size=9>'.$row->tanah_prsh.' Ha</td>
            <td size=9>Nilai Rp. '.$row->total_dibayar.'</td>
        </tr>
        <tr>
            <td size=9>Kebun Plasma</td>
            <td size=9 width=10>:</td>
            <td size=9>'.$row->persen_pmilik.' %</td>
            <td size=9>'.$row->tanah_pmilik.' Ha</td>
        </tr>
        <tr>
            <td size=9>Terbilang</td>
            <td size=9 width=10>:</td>
            <td size=9 colspan=3>('.$row->kata_dibayar.')</td>
        </tr>
        <tr>
            <td size=9>Lokasi</td>
            <td size=9 width=10>:</td>
            <td size=9>'.$row->lokasi_tanah.'</td>
        </tr>
        <tr>
            <td size=9>Desa</td>
            <td size=9 width=10>:</td>
            <td size=9>'.$row->desa.'</td>
            <td size=9>KEC :</td>
            <td size=9>'.$row->kecamatan.'</td>
        </tr>
        <tr>
            <td size=9>Kabupaten</td>
            <td size=9 width=10>:</td>
            <td size=9>'.$row->kabupaten.'</td>
            <td size=9>Prov :</td>
            <td size=9>'.$row->provinsi.'</td>
        </tr>
        <tr>
            <td size=9>Status</td>
            <td size=9 width=10>:</td>
            <td size=9>'.$row->status.'</td>
            <td size=9>Vegetasi :</td>
            <td size=9>'.$row->vegetasi.'</td>
        </tr>
    </table>';

    $html .='
        <table width="100%">
            <tr><td>&nbsp;</td></tr>                           
        </table>';

    $html .='
        <table width="100%"  border=1>                           
        <tr>
            <td size=10 bgcolor="#86DECF">No</td>
            <td size=10 bgcolor="#86DECF">Kode</td>
            <td align=left size=10 width=120 bgcolor="#86DECF">Keterangan</td>  
            <td align=center size=10 bgcolor="#86DECF">FORM</td>
        </tr>';
    

    $o = 1;
    foreach ($d_result as $d_row) {
        $sts_form = 'Belum';
        if ($d_row->status == '2') {
            $sts_form = 'Sudah';
        }

        $html .= '<tr>
                    <td align=right width=10>'.$o.'</td>
                    <td align=center width=10>'.$d_row->kode_check_list.'</td>
                    <td align=left width=160>'.$d_row->keterangan_check_list.'</td>
                    <td align=center width=10>'.$sts_form.'</td>
                </tr>'; 
        $o++;
    }
    $html .= '</table>';
}  
$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan Check List'.$date.'.pdf','D');
}else{
$p->output('Laporan Check List'.$date.'.pdf','I');
}
?>