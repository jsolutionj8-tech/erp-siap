<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();
// Insert a dynamic image from a URL

//set header
$nama_pt = "";
$nama_benefit = "";
$tgl_transaksi = "";
$no_npk = "";
$nama = "";
$nama_atasan = "";
$no_transaksi = "";
$keterangan = "";
$menimbang = "";
if(isset($result[0])){ 
    $nama_pt = $result[0]->nama_pt;
    $nama_benefit = $result[0]->nama_benefit;
    $tgl_transaksi = $result[0]->tgl_transaksi;
    $no_npk = $result[0]->no_npk;
    $nama = $result[0]->nama;
    $nama_atasan = $result[0]->nama_atasan;
    $jabatan_atasan = $result[0]->jabatan_atasan;
    $no_transaksi = $result[0]->no_transaksi;
    $keterangan = $result[0]->keterangan;
    $menimbang = $result[0]->menimbang;
}

$txt = '<table width="100%" align="CENTER">
            <tr>
                <td align=center  size=24 border=0>'.$nama_pt.'</td>
            </tr>
        </table>
        ';

$p->setHeader($txt);
$p->setFooter('hide');   
$p->SetMargins(5,12,5,15);
$p->AddPage('P');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('Pay_trans7.1');

//set table heading
$html = '<table width="100%" align="CENTER">
            <tr><td></td></tr>
            <tr>
                <td></td>
                <td align=center  size=12 border=0010>Surat Keputusan</td>
            </tr>
            <tr>
                <td></td>
                <td align=center  size=12 border=0>NOMOR : '.$no_transaksi.'</td>
                <td></td>
            </tr>
        </table>'; 

$html .= '<table width="100%" align="CENTER">
            <tr><td></td></tr>
            <tr><td></td></tr>
            <tr><td></td></tr>
            <tr><td></td></tr>
            <tr>
                <td width=10 align=left  size=8></td>
                <td width=5 align=left  size=8>Management</td>
                <td width=5 align=left  size=8>:</td>
                <td align=left  size=9>'.$nama_pt.'</td>
            </tr>
            <tr>
                <td width=10 align=left  size=8></td>
                <td width=5 align=left  size=8>Karyawan</td>
                <td width=5 align=left  size=8>:</td>
                <td align=left  size=8 style=bold>'.$no_npk.' - '.$nama.'</td>
            </tr>
            <tr>
                <td width=10 align=left  size=8></td>
                <td width=5 align=left  size=8>Perihal</td>
                <td width=5 align=left  size=8>:</td>
                <td align=left  size=8>'.$menimbang.'&nbsp;'.$nama_benefit.' - '.$keterangan.'</td>
            </tr>
            <tr><td></td></tr>
            <tr><td></td></tr>
        </table>'; 

$approved1='';

if(trim($result[0]->id_approval1) != '' ){
    $this->tool_model->create_approved($result[0]->id_approval1,'Tgl:'.$result[0]->tgl_approval1);
    $path = "./barcode/approved.png";
    $data = file_get_contents($path);

    $base64 = base64_encode($data);
    $approved1 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
}
$html .='<table width="100%" align="CENTER"> 
            <tr><td></td></tr>
            <tr><td></td></tr>
            <tr><td></td></tr>
            <tr><td></td></tr>
            <tr><td></td></tr>
            <tr><td></td></tr>
            <tr><td></td></tr>
            <tr><td></td></tr>
            <tr><td></td></tr>
            <tr><td></td></tr>
            <tr><td></td></tr>
            <tr><td></td></tr>
            <tr><td></td></tr>
            <tr><td></td></tr>
            <tr><td></td></tr>
            <tr><td></td></tr>
            <tr><td></td></tr>
            <tr><td></td></tr>
            <tr>
                <td width=140 align=left  size=8></td>
                <td align=right  size=8>Jakarta, '.$tgl_transaksi.'</td>
                <td width=30 align=left  size=8></td>
            </tr>
            <tr>
                <td width=140 align=left  size=8></td>
                <td align=center  height=20 size=8 border=0>'.$approved1.'</td>
                <td width=30 align=left  size=8></td>
            </tr>
            <tr>
                <td width=140 align=left  size=8></td>
                <td align=center  size=8 border=0010>'.$nama_atasan.'</td>
                <td width=30 align=left  size=8></td>
            </tr>
            <tr>
                <td width=140 align=left  size=8></td>
                <td align=center  size=8 border=0>'.$jabatan_atasan.'</td>
                <td width=30 align=left  size=8></td>
            </tr>
        </table>';

$html .='<table width="100%" align="left"> 
            <tr><td></td></tr>
            <tr>
                <td width=10 align=left  size=7></td>
                <td colspan=3 align=left  size=7>Kepada Yth,</td>
            </tr>
        </table>';

$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Surat Benefit '.$no_transaksi.' '.$date.'.pdf','D');
}else{
$p->output('Surat Benefit '.$no_transaksi.' '.$date.'.pdf','I');
}
?>