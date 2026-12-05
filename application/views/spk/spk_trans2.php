<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();

$is_images = '';
if ($firstlevel[0]->flagheading == 't') {
   $is_images = '<img align="right" src="./img/key_report.jpg" width=25 height=25>';
}


$txt = '<table width="100%" align=center>
            <tr>
                <td align=center  size=24 border=0>Lampiran Surat Perintah Kerja</td>
            <tr>
            <tr>
                <td ></td>
            </tr>    
        </table>
        <table>
            <tr>
                <td size=9>No Kontrak </td>
                <td size=9>: '.$firstlevel[0]->no_kontrak.'</td>
                <td>'.$is_images.'</td>
            </tr>
            <tr>
                <td size=9>No. PPK </td>
                <td size=9 colspan=2>: '.$firstlevel[0]->no_ppk.'</td>
            </tr>
            <tr>
                <td size=9>Kontraktor </td>
                <td size=9 colspan=2>: '.$firstlevel[0]->kode_kontraktor.' => '.$firstlevel[0]->nama_kontraktor.'</td>
            </tr>
            <tr>
                <td size=9>Periode Kontrak </td>
                <td size=9 colspan=2>: '.$firstlevel[0]->tgl_mulai.' s/d .'.$firstlevel[0]->tgl_akhir.'</td>
            </tr>
            <tr>
                <td size=9>Jenis Kontrak </td>
                <td size=9 colspan=2>: '.$firstlevel[0]->jenis_kontrak.'</td>
            </tr>
            <tr>
                <td size=9>Nama Proyek </td>
                <td size=9 colspan=2>: '.$firstlevel[0]->nama_proyek.'</td>
            </tr>
            <tr>
                <td size=9>Lokasi Pekerjaan</td>
                <td size=9 colspan=2>: '.$firstlevel[0]->lokasi_pekerjaan.'</td>
            </tr>
            <tr>
                <td size=9>Department</td>
                <td size=9 colspan=2>: '.$firstlevel[0]->nama_lokasi.'</td>
            </tr>
        </table>

      ';

$p->setHeader($txt);
$p->setFooter('');   
$p->SetMargins(5,12,5,30);
$p->AddPage('P','custom');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('spk_trans2');
$html = '
        <table width="100%"  border=1>                           
            <tr repeat >
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=10>No</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=10>Aktifitas</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=50>Pekerjaan</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Quantity</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Satuan</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Harga</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Total</td>
            </tr>
                ';
$total=0;
$i=1;
foreach ($secondlevel as $row){
    $html .= '<tr  >
                <td  border=1 valign=middle align=right   size=8 width=10>'.$i.'</td>
                <td  border=1 valign=middle align=center  size=8 >'.$row->jenis_pekerjaan.'</td>
                <td  border=1 valign=middle align=center  size=8 >'.$row->nama_pekerjaan.'</td>
                <td  border=1 valign=middle align=center  size=8 >'.$row->quantity.'</td>
                <td  border=1 valign=middle align=center    size=8 >'.$row->satuan.'</td>
                <td  border=1 valign=middle align=right   size=8 >'.number_format($row->harga,'0',',','.').'</td>
                <td  border=1 valign=middle align=right   size=8 >'.number_format($row->harga_total,'0',',','.').'</td>
            </tr>';
    $i++;
    $total +=$row->harga_total;
}
 $html .= '<tr>
                <td  border=0 valign=middle align=left  size=9 width=10 colspan=5 style=bold> </td>
                <td border=0010 style=bold size=9 align=right>TOTAL :</td>
                <td border=0010 style=bold size=9 align=right>a'.number_format($total,'0',',','.').'</td>
            </tr>
            <tr>
                <td  border=0 valign=middle align=left  size=9 width=10 colspan=5 style=bold> </td>
                <td border=0010 style=bold size=9 align=right>Uang Muka :</td>
                <td border=0010 style=bold size=9 align=right>a'.number_format($row->uang_muka,'0',',','.').'</td>
            </tr>
            <tr>
                <td colspan=7 border=0>Terbilang : '.$this->tool_model->to_text(round($total)).' rupiah</td>
            </tr>';

$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan SPK'.$date.'.pdf','D');
}else{
$p->output('Laporan SPK'.$date.'.pdf','I');
}
?>