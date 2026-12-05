<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION
$_isW = 0;
if(isset($is_w)) {
    $_isW = $is_w;
}

$p = new PDF();
$approved1='';
$approved2='';

if(trim($firstlevel[0]->id_approval1) != '' ){
    $this->tool_model->create_approved($firstlevel[0]->id_approval1,'Tgl:'.$firstlevel[0]->tgl_approval1);
    $path = "./barcode/approved.png";
    $data = file_get_contents($path);

    $base64 = base64_encode($data);
    $approved1 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
}
if(trim($firstlevel[0]->id_approval2) !=''){
    $this->tool_model->create_approved($firstlevel[0]->id_approval2,$firstlevel[0]->tgl_approval2);
    $path = "./barcode/approved.png";
    $data = file_get_contents($path);

    $base64 = base64_encode($data);
    $approved2 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
}

$is_images = '';
if ($firstlevel[0]->flagheading == '2') {
   $is_images = '<img align="right" src="./img/key_report.jpg" width=25 height=25>';
}
if($firstlevel[0]->kode_lokasi == '1'){
    $kode_lokasi='HO';
}else{
    $kode_lokasi='SITE';
}
$param['site_id'] = $firstlevel[0]->kode_pt;
$site= $this->accounting_model->model_list_accounting_pt_name($param);
$site_fullname = $this->accounting_model->getSiteFullName($firstlevel[0]->kode_pt);
$txt = '<table width="100%" align=center>
            <tr>
                <td align=center  size=24 border=0>Lampiran Surat Perintah Kerja</td>
            <tr>
            <tr>

                <td border=0 align=left size=9 height=10>'.$site[0]->nama_pt.' - '.$site_fullname['nama_pt'].'</td>
            </tr>   
        </table>
        <table width=100% >
            <tr>
                <td size=9 width=30>No Kontrak </td>
                <td size=9 width=100>: '.$firstlevel[0]->no_kontrak.'</td>
                <td >'.$is_images.'</td>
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
                <td size=9 >: '.$firstlevel[0]->jenis_kontrak.'</td>
                <td size=9 >Tanggal : '.$firstlevel[0]->tgl_kontrak.'</td>
            </tr>
            <tr>
                <td size=9>Nama Proyek </td>
                <td size=9 >: '.$firstlevel[0]->nama_proyek.'</td>
                <td size=9 >SPK/PK : '.$kode_lokasi.'</td>
            </tr>
            <tr>
                <td size=9>Lokasi Pekerjaan</td>
                <td size=9>: '.$firstlevel[0]->lokasi_pekerjaan.'</td>
                <td size=9 >Volume : '.$firstlevel[0]->volume.' HA/UNIT</td>
            </tr>
            <tr>
                <td size=9>Department</td>
                <td size=9 colspan=2>: '.$firstlevel[0]->nama_lokasi.'</td>
            </tr>
        </table>';

// $txt2='<table width=100%><tr>
//                 <td height=75 colspan=2 border=0>&nbsp;</td>
//                 <td  border=0010 style=bold valign=bottom size=9>'.$firstlevel[0]->nama_npk1.'</td>
//                 <td border=0></td>
//                 <td colspan=3 border=0010 style=bold valign=bottom size=9>'.$firstlevel[0]->nama_npk2.'</td>
//             </tr>
//             <tr>
//                 <td colspan=2 border=0>&nbsp;</td>
//                 <td  border=0 style=bold valign=bottom size=9>'.$firstlevel[0]->bagian_npk1.'</td>
//                 <td border=0></td>
//                 <td colspan=3 border=0 style=bold valign=bottom size=9>'.$firstlevel[0]->bagian_npk2.'</td>
//             </tr></table>';
        $txt2 ='<table width="100%" border=1    >
            <tr>
                <td border=1 align=center height=30 >'.$approved1.'</td>
                <td border=1 align=center >'.$approved2.'</td>


            </tr>
            <tr>
                <td border=1 align=center style=bold>'.$firstlevel[0]->nama_npk1.'<br>'.$firstlevel[0]->bagian_npk1.'</td>
                <td border=1 align=center style=bold>'.$firstlevel[0]->nama_npk2.'<br>'.$firstlevel[0]->bagian_npk2.'</td>
            </tr>
        </table>';
$p->setHeader($txt,$_isW);
$p->setFooter($txt2);   
$p->SetMargins(5,12,5,60);
$p->AddPage('P','');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('spk_trans2');
$html = '
        <table width="100%"  border=1>                           
            <tr repeat >
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=10>No</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=30>Aktifitas</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=70>Pekerjaan</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Quantity</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=20>Satuan</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=30>Harga</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=30>Total</td>
            </tr>
            
        </table>';
$total=0;
$i=1;
foreach ($secondlevel as $row){
    $html .= '<tr  >
                <td  border=1 valign=middle align=right  size=8 width=10>'.$i.'</td>
                <td  border=1 valign=middle align=center  size=8 >'.$row->jenis_pekerjaan.'</td>
                <td  border=1 valign=middle align=left  size=8 >'.$row->nama_pekerjaan.'</td>
                <td  border=1 valign=middle align=right  size=8 >'.$row->quantity.'</td>
                <td  border=1011 valign=middle align=center size=8>'.$row->satuan.'</td>

                <td  border=1 valign=middle align=right  size=8 >'.number_format($row->harga,'2',',','.').'</td>
                <td  border=1 valign=middle align=right  size=8 >'.number_format($row->harga_total,'2',',','.').'</td>
            </tr>';
    $i++;
    $total +=$row->harga_total;
}

if($firstlevel[0]->uang_muka > 0){
     $grand_total = $total - $firstlevel[0]->uang_muka;
     $html .= '<tr>
                <td  border=0 valign=middle align=left  size=9 width=10 colspan=5 style=bold> </td>
                <td border=0010 style=bold size=9 align=right>TOTAL :</td>
                <td border=0010 style=bold size=9 align=right>'.number_format($total,'2',',','.').'</td>
            </tr>
            <tr>
                <td  border=0 valign=middle align=left  size=9 width=10 colspan=5 style=bold> </td>
                <td border=0010 style=bold size=9 align=right>UANG MUKA :</td>
                <td border=0010 style=bold size=9 align=right>'.number_format($firstlevel[0]->uang_muka,'2',',','.').'</td>
            </tr>
            <tr>
                <td  border=0 valign=middle align=left  size=9 width=10 colspan=5 style=bold> </td>
                <td border=0010 style=bold size=9 align=right>GRAND TOTAL :</td>
                <td border=0010 style=bold size=9 align=right>'.number_format($grand_total,'2',',','.').'</td>
            </tr>
            <tr>
                <td colspan=7 border=0 size=9 style=bold>Terbilang : </td>
            </tr>
            <tr>
                <td colspan=7 border=1 size=9 style=bold align=center>'.$this->tool_model->to_text($grand_total).' rupiah</td>
            </tr>
           ';
}else{
     $html .= '<tr>
                <td  border=0 valign=middle align=left  size=9 width=10 colspan=5 style=bold> </td>
                <td border=0010 style=bold size=9 align=right>TOTAL :</td>
                <td border=0010 style=bold size=9 align=right>'.number_format($total,'2',',','.').'</td>
            </tr>
            <tr>
                <td colspan=7 border=0 size=9 style=bold>Terbilang : </td>
            </tr>
            <tr>
                <td colspan=7 border=1 size=9 style=bold align=center>'.$this->tool_model->to_text(round($total)).' rupiah</td>
            </tr>
           ';
}


$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan SPK'.$date.'.pdf','D');
}else{
$p->output('Laporan SPK'.$date.'.pdf','I');
}
?>