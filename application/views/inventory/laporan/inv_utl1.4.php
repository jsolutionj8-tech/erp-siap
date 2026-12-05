<?php 
ini_set('memory_limit', '-1');
ini_set('max_execution_time', 0);
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();
// Insert a dynamic image from a URL
//set header
$param['site_id'] = $kode_pt;
$site= $this->accounting_model->model_list_accounting_pt_name($param);
$site_fullname = $this->accounting_model->getSiteFullName($kode_pt);
$txt = '<table width="100%" align=center>
            <tr>
                <td colspan=5 align=center  size=26 border=0>Laporan Stok Gudang</td>
            <tr>
            <tr>
                <td colspan=5 align=center  size=10 border=0>'.$site[0]->nama_pt.' - '.$site_fullname['nama_pt'].'</td>
            <tr>
             <tr>
                <td colspan=3 align=left ></td>
                <td colspan=7 align=left >Tanggal: '.$periode_opname.'   </td>
             </tr>                  

        </table>';
//set footer
$p->setType("inv_utl1.4"); 
$p->setFooter("");   
$p->setHeader($txt);
$p->SetMargins(5,12,5,15);
$p->AddPage('P');
$p->setfont('times','',10);
$p->text(2,"",2,'C');


//set table heading
 if ($dept == '1'){
	$nama_dept="TANAMAN";
}else if ($dept == '2'){
	$nama_dept = "TEKNIK";
}else if ($dept == '3'){
	$nama_dept = "UMUM";
}else if ($dept == '4'){
	$nama_dept = "PABRIK";
}
//set table heading
$html ='
    <table width="100%">                           
        <tr repeat >
            <td height=9 border=1 valign=middle align=center bgcolor="#86decf" size=9 width=2 >No.</td>
            <td border=1 valign=middle align=center bgcolor="#86decf" size=9 width=37 >Kode</td>
            <td border=1 valign=middle align=center bgcolor="#86decf" size=9 width=80 >Nama Barang</td>
            <td border=1  valign=middle align=center bgcolor="#86decf" align=center size=9 width=20 >Satuan</td>
            <td valign=middle align=center border=1 bgcolor="#86decf" size=9 >Stok Sistem </td>
            <td align=center border=1 bgcolor="#86decf" valign="middle"  size=9 >Fisik</td>
            <td align=center border=1 bgcolor="#86decf" valign="middle" size=9 >Sisa</td>
        </tr>

        <tr>
        	<td align=left	border=1  valign="middle" size=9 colspan=7>Department : '.$dept.' --> '.$nama_dept.'</td>
        </tr>';
$i=1;
$total=0;
$totalKeseluruhanStok=0;
$totalKeseluruhanOpname=0;
foreach ($firstlevel as $row){
	$kodeFirst = $row->kode_jenis;
    $kodePtFirst = $row->kode_pt;
	$html .='<tr>
				<td align=right	border=1  valign="middle" size=9 >'.$i.'</td>
				<td align=center border=1  valign="middle" size=9 >'.$row->kode_jenis.'</td>
				<td align=left	border=1  valign="middle" size=9 colspan=5>'.$row->nama_jenis.'</td>
			</tr>';
	$i++;
	$totalOpname=0;
	$totalStok=0;
	foreach ($secondlevel as $row2) {
		$kodeSecond = $row2->kode_jenis;
        $kodePtSecond = $row2->kode_pt;
		$a=trim($kodeFirst) == trim($kodeSecond);
        $b = $row2->kode_barcode != '';
        $c = trim($kodePtFirst) == trim($kodePtSecond);
		if ($a && $b && $c){
			$this->inventory_model->create_barcode($row2->kode_barcode,$row2->nama_barang);
        $path = "./barcode/bar.png";
        $data = file_get_contents($path);

        $base64 = base64_encode($data);
			$total = $row2->harga_pokok * $row2->stok_akhir;
			$totalOpname += $row2->harga_pokok * $row2->stok_opname;
			$totalStok += $row2->harga_pokok * $row2->stok_akhir;
			$html .='<tr>
				<td align=right	border=1011  valign="middle" size=7 rowspan=2 colspan=2><img src="data:image/png;base64,'.$base64.'" width=40 height=15></td>
				<td align=left	border=1100  valign="middle" size=7 height=7>'.$row2->kode_barcode.'</td>
				<td align=center border=1  valign="middle" size=7 rowspan=2>'.$row2->satuan.'</td>
				<td align=right border=1  valign="middle" size=7 rowspan=2>'.number_format($row2->stok_akhir,2,',','.').'</td>
				<td align=right border=1  valign="middle" size=7 rowspan=2>'.number_format($row2->stok_opname,2,',','.').'</td>
				<td align=right border=1  valign="middle" size=7 rowspan=2>'.number_format(floatval($row2->stok_akhir) - floatval($row2->stok_opname),2,',','.').'</td>
			</tr>
			<tr>				 
				<td align=left	border=0110   valign="top" size=7 height=13>'.$row2->nama_barang.'</td>
			</tr>';

		}
	}
	
}
$approved1='';
$approved2='';

if(trim($secondlevel[0]->id_approval1) != '' ){
    $this->tool_model->create_approved($secondlevel[0]->id_approval1,'Tgl:'.$secondlevel[0]->tgl_approval1);
    $path = "./barcode/approved.png";
    $data = file_get_contents($path);

    $base64 = base64_encode($data);
    $approved1 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
}
if(trim($secondlevel[0]->id_approval2) !=''){
    $this->tool_model->create_approved($secondlevel[0]->id_approval2,$secondlevel[0]->tgl_approval2);
    $path = "./barcode/approved.png";
    $data = file_get_contents($path);

    $base64 = base64_encode($data);
    $approved2 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
}
$html .='<table width="100%" border=0><tr><td height=15></td></tr></table>
       <table width="100%" border=1>
        <tr>
            <td border=1 align=center style=bold>Disetujui</td>
            <td border=1 align=center style=bold>Diperiksa Oleh,</td>
        </tr>

        <tr>
            <td border=1 height=15 align=center style=bold>'.$approved1.'</td>
            <td border=1 align=center style=bold>'.$approved2.'</td>

        </tr>
        <tr>
            <td border=1101 align=center style=bold>'.$secondlevel[0]->nama1.'</td>
            <td border=1101 align=center style=bold>'.$secondlevel[0]->nama2.'</td>

        </tr>
        <tr>
            <td border=0111 align=center style=bold>'.$secondlevel[0]->bagian_1.'</td>
            <td border=0111 align=center style=bold>'.$secondlevel[0]->bagian_2.'</td>
        </tr>
    </table>';
$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan Stock Opname'.$date.'.pdf','D');
}else{
$p->output('Laporan Stock Opname'.$date.'.pdf','I');
}
?>