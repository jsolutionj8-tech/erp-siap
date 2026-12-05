<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();
// Insert a dynamic image from a URL
  $approved1='';

if(trim($result[0]->id_approval1) != '' ){
    $this->tool_model->create_approved($result[0]->id_approval1,'Tgl:'.$result[0]->tgl_approval1);
    $path = "./barcode/approved.png";
    $data = file_get_contents($path);

    $base64 = base64_encode($data);
    $approved1 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
}
//set header
$nama_pt = "";
$alamat1 = "";
$alamat2 = "";
$telpon = "";
$nama_sanksi = "";
$perhatian = "";
$nama1 = "";
$nama2 = "";
$kode_npk1 = "";
$bagian = "";
$bagian2 = "";
$tgl_bapp = "";
$bln = "";
$tgl_sekarang = "";

if(isset($result[0])){ 
    $nama_pt = $result[0]->nama_pt;
    $alamat1 = $result[0]->alamat_1;
    $alamat2 = $result[0]->alamat_2;
    $telpon = $result[0]->telpon;
    $nama_sanksi = $result[0]->nama_sanksi;
    $perhatian = $result[0]->perhatian;
    $nama1 = $result[0]->nama1;
    $nama2 = $result[0]->nama2;
    $kode_npk1 = $result[0]->kode_npk1;
    $bagian = $result[0]->bagian;
    $bagian2 = $result[0]->bagian2;
    $tgl_bapp = $result[0]->tgl_bapp;
    $bln = $result[0]->bln;
    $tgl_sekarang = $result[0]->tgl_sekarang;
}

$txt = '<table width="100%" align="CENTER">
            <tr>
                <td align=center  size=24 border=0>'.$nama_pt.'</td>
            </tr>
        </table>
        <table width="100%" align="CENTER">
        	<tr><td></td></tr>
            <tr>
            	<td width=30></td>
                <td width=5 align=left  size=8 border=0>Alamat</td>
                <td width=5 align=left  size=8 border=0>:</td>
                <td align=left  size=8 border=0>'.$alamat1.' '.$alamat2.'</td>
                <td></td>
            </tr>
            <tr>
            	<td width=30></td>
                <td width=5 align=left  size=8 border=0>Telp</td>
                <td width=5 align=left  size=8 border=0>:</td>
                <td align=left  size=8 border=0>'.$telpon.'</td>
                <td></td>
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
                <td align=center  size=12 border=0010>'.$nama_sanksi.'</td>
            </tr>
            <tr>
            	<td></td>
                <td align=center  size=12 border=0>'.$no_transaksi.'</td>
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
            	<td width=5 align=left  size=8>Mengingat</td>
                <td width=5 align=left  size=8></td>
                <td align=left  size=8>1. Undang-Undang Nomor : 13 tahun 2003 tentang ketenagakerjaan</td>
            </tr>
            <tr>
            	<td width=10 align=left  size=8></td>
            	<td width=5 align=left  size=8></td>
                <td width=5 align=left  size=8></td>
                <td align=left  size=8>2. Perjanjian Kerja Bersama '.$nama_pt.'</td>
            </tr>
            <tr>
            	<td width=10 align=left  size=8></td>
            	<td width=5 align=left  size=8>Memperhatikan</td>
                <td width=5 align=left  size=8>:</td>
                <td align=left  size=8>'.$perhatian.'</td>
            </tr>
            <tr><td></td></tr>
			<tr><td></td></tr>
			<tr><td></td></tr>
			<tr>
            	<td width=10 align=left  size=8></td>
            	<td width=5 align=left  size=8>Memutuskan</td>
            	<td width=5 align=left  size=8></td>
            	<td align=left  size=8 style="bold">1. '.$nama_sanksi.', atas '.$nama1.', '.$kode_npk1.', '.$bagian.'</td>
            </tr>
            <tr>
            	<td width=10 align=left  size=8></td>
            	<td width=5 align=left  size=8></td>
            	<td width=5 align=left  size=8></td>
            	<td align=left  size=8 style="bold>2. Surat Keputusan ini berlaku mulai '.$tgl_bapp.' dan selama '.$bln.' bulan</td>
            </tr>
            <tr><td></td></tr>
            <tr>
            	<td width=10 align=left  size=8></td>
            	<td colspan=3 size=8>Demikian keputusan ini dibuat apabila terdapat kekeliruan dalam keputusan ini dikemudian hari akan diadakan perbaikan sebagaimana mestinya</td>
            </tr>
        </table>'; 

$html .='<table width="100%" align="CENTER"> 
			<tr><td></td></tr>
			<tr><td></td></tr>
			<tr><td></td></tr>
			<tr><td></td></tr>
			<tr>
				<td width=140 align=left  size=8></td>
	            <td align=right  size=8>Jakarta, '.$tgl_sekarang.'</td>
	            <td width=30 align=left  size=8></td>
	        </tr>
	        <tr>
                <td width=140 align=left  size=8></td>
                <td align=center  size=8 border=0>'.$approved1.'</td>
                <td width=30 align=left  size=8></td>
            </tr>
	        <tr>
	        	<td width=140 align=left  size=8></td>
	            <td align=center  size=8 border=0010>'.$nama2.'</td>
	            <td width=30 align=left  size=8></td>
	        </tr>
	        <tr>
	        	<td width=140 align=left  size=8></td>
	            <td align=center  size=8 border=0>'.$bagian2.'</td>
	            <td width=30 align=left  size=8></td>
	        </tr>
        </table>';

$html .='<table width="100%" align="left"> 
			<tr><td></td></tr>
			<tr>
				<td width=10 align=left  size=7></td>
	            <td colspan=3 align=left  size=7>Kepada Yth,</td>
	        </tr>
	        <tr>
	        	<td width=10 align=left  size=7></td>
				<td width=10 align=left  size=7>Sdr.</td>
	            <td colspan=2 align=left  size=7 style="bold">'.$nama1.'</td>
	        </tr>
	        <tr><td></td></tr>
	        <tr>
	        	<td width=10 align=left  size=7></td>
	        	<td width=10 align=left  size=7>CC :</td>
	            <td align=left  size=7> - Administratur '.$nama_pt.'</td>
	        </tr>
	        <tr>
	        	<td width=10 align=left  size=7></td>
	        	<td width=10 align=left  size=7></td>
	            <td align=left  size=7> - File</td>
	        </tr>
        </table>';

$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Surat Peringatan '.$no_transaksi.' '.$date.'.pdf','D');
}else{
$p->output('Surat Peringatan '.$no_transaksi.' '.$date.'.pdf','I');
}
?>