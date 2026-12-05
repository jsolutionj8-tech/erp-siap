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
$p->setType('Pay_trans1.2');
// Insert a dynamic image from a URL

//set header
$nama_dept = "";
$judulnya = "";
if ($dept == '1') {
    $nama_dept = 'Tanaman';
}else if($dept == '2'){
    $nama_dept = 'Teknik';
}else if($dept == '3'){
    $nama_dept = 'Umum';
}else if($dept == '4'){
    $nama_dept = 'Pabrik';
}else if($dept == '5'){
    $nama_dept == 'CSR';
}else if($dept == '6'){
    $nama_dept == 'BIBITAN';
}else{
    $nama_dept = 'GIS';
}

if($dept =='4'){
    $judulnya = 'Station';
    $judul_aset = '<td rowspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=7>Asset</td>';
    $cols = '7';
}else{
    $judulnya ='Lokasi';
    $cols ='6';
}
$totalHeader = 0;
foreach ($result as $row) {
    $totalHeader += ($row->nilai_hk+$row->premi+$row->t_jabatan+$row->puding+$row->t_makan+$row->lembur) - $row->pinalti;
}


$txt = '<table width="100%" align=center>
            <tr>
                <td align=center  size=30 border=0>Transaksi Aktivitas Harian</td>
            <tr>
            <tr>
                <td align=left  size=12 border=0>'.$site_name['nama_pt'].'</td>
            <tr>
        </table>

    <table>
        <tr>
            <td align=left  size=10 border=0 width="25px">No. Transaksi</td>
            <td size=10>:</td>
            <td size=10>'.$result[0]->no_transaksi.'</td>
        <tr>
        <tr>
            <td align=left  size=10 border=0 width="25px">Tanggal</td>
            <td size=10>:</td>
            <td size=10>'.$date.'</td>
        <tr>
        <tr>
            <td align=left  size=10 border=0>Mandor/KEL</td>
            <td size=10>:</td>
            <td size=10>'.$mandor.' ---------->   '.$mandor_name['nama'].'</td>
        <tr>
        <tr>
            <td align=left  size=10 border=0>Departemen</td>
            <td size=10>:</td>
            <td width="150px" size=10>'.$nama_dept.'</td>
            <td size=14 border=0>TOTAL</td>
            <td size=14 border=0>:</td>
            <td align=right width="68px" size=14 border=1>'.number_format($totalHeader, 2, ",", ".").'</td>
        <tr>
    </table>  ';

       $approved1='';
        $approved2='';
        $approved3='';
        $approved4='';

        if(trim($result[0]->id_approval1) != '' ){
            $this->tool_model->create_approved($result[0]->id_approval1,'Tgl:'.$result[0]->tgl_approval1);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved1 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }
        if(trim($result[0]->id_approval2) !=''){
            $this->tool_model->create_approved($result[0]->id_approval2,$result[0]->tgl_approval2);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved2 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }
        if(trim($result[0]->id_approval3) !=''){
            $this->tool_model->create_approved($result[0]->id_approval3,'Tgl:'.$result[0]->tgl_approval3);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved3 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }
        if(trim($result[0]->id_approval4) !=''){
            $this->tool_model->create_approved($result[0]->id_approval4,'Tgl:'.$result[0]->tgl_approval4);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved4 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }



           $txt2 ='<table width="100%" border=1>
            <tr>
                <td border=1 align=center style=bold>Disetujui</td>
                <td border=1 align=center colspan=2 style=bold>Diperiksa</td>
                <td border=1 align=center style=bold>Dibuat</td>
            </tr>
            <tr>
                <td border=1 height=30 align=center style=bold>'.$approved1.'</td>
                <td border=1 align=center style=bold>'.$approved2.'</td>
                <td border=1 align=center style=bold>'.$approved3.'</td>
                <td border=1 align=center style=bold>'.$approved4.'</td>
            </tr>
            <tr>
                <td border=1101 align=center style=bold>'.$result[0]->nama_npk1.'</td>
                <td border=1101 align=center style=bold>'.$result[0]->nama_npk2.'</td>
                <td border=1101 align=center style=bold>'.$result[0]->nama_npk3.'</td>
                <td border=1101 align=center style=bold>'.$result[0]->nama_npk4.'</td>
            </tr>
            <tr>
                <td border=0111 align=center style=bold>'.$result[0]->jabatan1.'</td>
                <td border=0111 align=center style=bold>'.$result[0]->jabatan2.'</td>
                <td border=0111 align=center style=bold>'.$result[0]->jabatan3.'</td>
                <td border=0111 align=center style=bold>'.$result[0]->jabatan4.'</td>
            </tr>
        </table>'; 
     
        
      
        
$p->setHeader($txt,$_isW);
$p->setFooter($txt2);    
$p->SetMargins(5,12,5,60);
$p->AddPage('L');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
//

//set table heading
$html = '
    <table width="100%"  >                           
        <tr repeat>
            <td rowspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=7>No.</td>
            <td rowspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=7>NPK.</td>
            <td rowspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=7>Nama Anggota</td>
            <td rowspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=7>'.$judulnya.'</td>
            '.$judul_aset.'
            <td rowspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=7>Aktifitas</td>
            <td rowspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=7>Keterangan</td>
            <td colspan=2 align=center border=1 bgcolor="#86DECF" size=7>HK</td>
            <td rowspan=2 valign=middle align=center border=1 bgcolor="#86DECF" size=7>Fisik Akt</td>
			<td  valign=middle colspan=4 align=center border=1 bgcolor="#86DECF" size=7>Material</td>
            <td rowspan=2 valign=middle align=center border=1 bgcolor="#86DECF" size=7>Premi</td>
            <td rowspan=2 valign=middle align=center border=1 bgcolor="#86DECF" size=7>T.Jabatan</td>
            <td rowspan=2 valign=middle align=center border=1 bgcolor="#86DECF" size=7>Pudding & Makan</td>
            <td rowspan=2 valign=middle align=center border=1 bgcolor="#86DECF" size=7>Lembur</td>
            <td rowspan=2 valign=middle align=center border=1 bgcolor="#86DECF" size=7>Pinalti</td>
            <td rowspan=2 valign=middle align=center border=1 bgcolor="#86DECF" size=7>Jumlah</td>
        </tr>
        <tr repeat>
            <td border=1 bgcolor="#86DECF" align=center size=7>HK</td>
            <td border=1 bgcolor="#86DECF" align=center size=7>Nilai</td>
            <td border=1 bgcolor="#86DECF" align=center size=7>No. SKB</td>
            <td border=1 bgcolor="#86DECF" align=center size=7>Kode Barcode</td>
            <td border=1 bgcolor="#86DECF" align=center size=7>Nama Barang</td>
            <td border=1 bgcolor="#86DECF" align=center size=7>Qty</td>
        </tr>';

$i=0;
$total=0;
$totalHk2=0;
$totalNhk2=0;
$totalFisik2=0;
$totalPremi2=0;
$totalPuding2=0;
$totalLembur2=0;
$totalpinalti2=0;
$tJabatan=0;
$totalAll=0;
$total = 0;
$totalfb = 0;
foreach ($result as $row) {
    $i++;
    $pudding_makan=floatval($row->puding)+floatval($row->t_makan);
    $total = ($row->nilai_hk+$row->premi+$row->t_jabatan+$row->lembur+$pudding_makan) - $row->pinalti;
    if($row->kode_dept =='4'){
        $lokasinya = $row->nama_jenis;
        $isi_aset = "<td border=1 size=5 align='left'>".$row->nama_barang_aset."</td>";
    }else{
        $lokasinya = $row->kode_blok;
    }
    $html .="<tr>
                <td border=1 size=6 align='right'>".$i."</td>
                <td border=1 size=6 align='center'>".$row->no_npk."</td>
                <td border=1 size=6 align='center'>".$row->nama."</td>
                <td border=1 size=5 align='left'>".$lokasinya."</td>
                ".$isi_aset."
                <td border=1 size=6 align='center'>".$row->kode_activity."</td>
                <td border=1 size=6 align='center'>".$row->nama_pekerjaan."</td>
                <td border=1 size=6 align='right'>".number_format($row->hk, 2, ",", ".")."</td>
                <td border=1 size=6 align='right'>".number_format($row->nilai_hk, 2, ",", ".")."</td>
				 <td border=1 size=6 align='right'>".number_format($row->fisik_hasil, 2, ",", ".")."</td>
                <td border=1 size=6 align='right'>".$row->no_fkb."</td>
                 <td border=1 size=6 align='center'>".$row->kode_barcode."</td>
                 <td border=1 size=6 align='center'>".$row->nama_barang."</td>
                <td border=1 size=6 align='right'>".number_format($row->fisik_barang, 2, ",", ".")."</td>
                <td border=1 size=6 align='right'>".number_format($row->premi, 2, ",", ".")."</td>
                <td border=1 size=6 align='right'>".number_format($row->t_jabatan, 2, ",", ".")."</td>
                <td border=1 size=6 align='right'>".number_format($pudding_makan, 2, ",", ".")."</td>
                <td border=1 size=6 align='right'>".number_format($row->lembur, 2, ",", ".")."</td>
                <td border=1 size=6 align='right'>".number_format($row->pinalti, 2, ",", ".")."</td>
                <td border=1 size=6 align='right'>".number_format($total, 2, ",", ".")."</td>
            </tr>                   
            ";
    $totalHk2+= floatval($row->hk);
    $totalNhk2 += floatval($row->nilai_hk);
    $totalFisik2 += floatval($row->fisik_hasil);
    $totalPremi2 += floatval($row->premi);
    $tJabatan += floatval($row->t_jabatan);
    $totalPuding2 += floatval($pudding_makan);
    $totalLembur2 += floatval($row->lembur);
    $totalpinalti2 += floatval($row->pinalti);
    $totalAll += $total;
	$totalfb += floatval($row->fisik_barang);
}   
$html .="<tr>
            <td border=1 size=8 align=right colspan=".$cols." style=bold>Total</td>
            <td border=1 size=7 align=right style=bold>".number_format($totalHk2, 2, ",", ".")."</td>
            <td border=1 size=7 align=right style=bold>".number_format($totalNhk2, 2, ",", ".")."</td>
            <td border=1 size=7 align=right style=bold>".number_format($totalFisik2, 2, ",", ".")."</td>
            <td border=1 size=7 align=right colspan=3 style=bold></td>
			<td border=1 size=7 align=right  style=bold>".number_format($totalfb, 2, ",", ".")."</td>
            <td border=1 size=7 align=right style=bold>".number_format($totalPremi2, 2, ",", ".")."</td>
            <td border=1 size=7 align=right style=bold>".number_format($tJabatan, 2, ",", ".")."</td>
            <td border=1 size=7 align=right style=bold>".number_format($totalPuding2, 2, ",", ".")."</td>
            <td border=1 size=7 align=right style=bold>".number_format($totalLembur2, 2, ",", ".")."</td>
            <td border=1 size=7 align=right style=bold>".number_format($totalpinalti2, 2, ",", ".")."</td>
            <td border=1 size=7 align=right style=bold>".number_format($totalAll, 2, ",", ".")."</td>
            </tr>  
             
</table> ";

$p->htmltable($html);


//$date =  date('H:i');
//if($print == 'print'){
//$p->output('Laporan Aktivitas Harian'.$date.'.pdf','D');
//}else{
//$p->output('Laporan Aktivitas Harian'.$date.'.pdf','I');
//}
//============== REPORTING TEKNIK ==============

// Insert a dynamic image from a URL
if($dept == '2'){
	
//set header
$nama_dept = "";
if ($dept == '1') {
    $nama_dept = 'Tanaman';
}else if($dept == '2'){
    $nama_dept = 'Teknik';
}else if($dept == '3'){
    $nama_dept = 'Umum';
}else if($dept == '4'){
    $nama_dept = 'Pabrik';
}else if($dept == '5'){
    $nama_dept == 'CSR';
}else if($dept == '6'){
    $nama_dept == 'BIBITAN';
}else{
    $nama_dept = 'GIS';
}
$txt = '<table width="100%" align=center>
            <tr>
                <td align=center  size=30 border=0>Transaksi Aktivitas Harian</td>
            <tr>
            <tr>
                <td align=left  size=12 border=0>'.$site_name['nama_pt'].'</td>
            <tr>
        </table>

    <table>
        <tr>
            <td align=left  size=10 border=0 width="25px">No. Transaksi</td>
            <td size=10>:</td>
            <td size=10>'.$result[0]->no_transaksi.'</td>
        <tr>
        <tr>
            <td align=left  size=10 border=0 width="25px">Tanggal</td>
            <td size=10>:</td>
            <td size=10>'.$date.'</td>
        <tr>
        <tr>
            <td align=left  size=10 border=0>Mandor/KEL</td>
            <td size=10>:</td>
            <td size=10>'.$mandor.' ---------->   '.$mandor_name['nama'].'</td>
        <tr>
        <tr>
            <td align=left  size=10 border=0>Departemen</td>
            <td size=10>:</td>
            <td width="150px" size=10>'.$nama_dept.'</td>
            <td size=14 border=0>TOTAL</td>
            <td size=14 border=0>:</td>
            <td align=right width="68px" size=14 border=1>'.number_format($totalHeader, 2, ",", ".").'</td>
        <tr>
    </table>  ';



$htmlx .='<table width="100%"  >                           
        <tr repeat>
			<td rowspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=7 width=1>No.</td>
			<td border=1 valign=middle align=center bgcolor="#86DECF" size=7 rowspan=2 width=2>NPK</td>
			<td border=1 valign=middle align=center bgcolor="#86DECF" size=7 rowspan=2 width=50>Nama</td>
			<td border=1 valign=middle align=center bgcolor="#86DECF" size=7 rowspan=2 width=4>No Asset</td>
			<td border=1 valign=middle align=center bgcolor="#86DECF" size=7 rowspan=2>Nama Asset</td>
            <td colspan=3 align=center border=1 bgcolor="#86DECF" size=7>HM</td>
             <td colspan=3 align=center border=1 bgcolor="#86DECF" size=7>Jam</td> 
        </tr>
        <tr repeat>
            <td border=1 bgcolor="#86DECF" align=center size=7 width=2>Awal</td>
            <td border=1 bgcolor="#86DECF" align=center size=7 width=2>Akhir</td>
            <td border=1 bgcolor="#86DECF" align=center size=7 width=2>Hasil</td>
            <td border=1 bgcolor="#86DECF" align=center size=7 width=2>Awal</td>
            <td border=1 bgcolor="#86DECF" align=center size=7 width=2>Akhir</td>
            <td border=1 bgcolor="#86DECF" align=center size=7 width=2>Total</td>
        </tr>';
	$tot_jam = 0;
	$tot_menit = 0;
	
foreach ($result as $data) {
    $i++;
	$jm_awal = substr($data->jam_awal,0,5);
	$jm_akhir = substr($data->jam_akhir,0,5);
	$tot_jam = substr($data->tot_jam,0,5);
	$jam = substr($tot_jam,0,2);
	$menit = substr($tot_jam,3,2);
$htmlx .='<tr>
         <td border=1 size=6 align="center">'.$i.'</td>
		 <td border=1 size=6 align="left">'.$data->no_npk.'</td>
		 <td border=1 size=6 align="left">'.$data->nama.'</td>
		 <td border=1 size=6 align="right">'.$data->no_asset.'</td>
		 <td border=1 size=6 align="left">'.$data->nama_barang_aset.'</td>
		 <td border=1 size=6 align="right">'.$data->hm_awal.'</td>
		 <td border=1 size=6 align="right">'.$data->hm_akhir.'</td>
		 <td border=1 size=6 align="right">'.$data->hasil_hm.'</td>
		 <td border=1 size=6 align="right">'.$jm_awal.'</td>
		 <td border=1 size=6 align="right">'.$jm_akhir.'</td>
		 <td border=1 size=6 align="right">'.$tot_jam.'</td>
		 </tr>';
 $totnya_hm += floatval($data->hasil_hm);
 
 $tot_jam1 += $jam;
 $tot_menit += $menit;
	
}
	$total_menit = floatval($tot_menit) % 60;
	$minute_add = floor(floatval($tot_menit) / 60);
	$total_jam = floatval($tot_jam1) + floatval($minute_add);
	if(floatval($total_jam) <= 9){
		$total_jam = "0".$total_jam;
	}
	elseif(floatval($total_menit) <= 9){
		$total_menit = "0".$total_menit;
	}
$htmlx .='<tr>
			<td border=1 size=8 align=right colspan=7 style=bold>Total</td>
			<td border=1 size=7 align=right style=bold>'.number_format($totnya_hm, 0, ",", ".").'</td>
			<td border=1 size=7 align=right style=bold colspan=2></td>
			<td border=1 size=7 align=right style=bold>'.$total_jam.':'.$total_menit.'</td>
		 </tr>';
$htmlx .='</table>';
 $approved1='';
        $approved2='';
        $approved3='';
        $approved4='';

        if(trim($result[0]->id_approval1) != '' ){
            $this->tool_model->create_approved($result[0]->id_approval1,'Tgl:'.$result[0]->tgl_approval1);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved1 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }
        if(trim($result[0]->id_approval2) !=''){
            $this->tool_model->create_approved($result[0]->id_approval2,$result[0]->tgl_approval2);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved2 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }
        if(trim($result[0]->id_approval3) !=''){
            $this->tool_model->create_approved($result[0]->id_approval3,'Tgl:'.$result[0]->tgl_approval3);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved3 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }
        if(trim($result[0]->id_approval4) !=''){
            $this->tool_model->create_approved($result[0]->id_approval4,'Tgl:'.$result[0]->tgl_approval4);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved4 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }



           $txt2 ='<table width="100%" border=1>
            <tr>
                <td border=1 align=center style=bold>Disetujui</td>
                <td border=1 align=center colspan=2 style=bold>Diperiksa</td>
                <td border=1 align=center style=bold>Dibuat</td>
            </tr>
            <tr>
                <td border=1 height=30 align=center style=bold>'.$approved1.'</td>
                <td border=1 align=center style=bold>'.$approved2.'</td>
                <td border=1 align=center style=bold>'.$approved3.'</td>
                <td border=1 align=center style=bold>'.$approved4.'</td>
            </tr>
            <tr>
                <td border=1101 align=center style=bold>'.$result[0]->nama_npk1.'</td>
                <td border=1101 align=center style=bold>'.$result[0]->nama_npk2.'</td>
                <td border=1101 align=center style=bold>'.$result[0]->nama_npk3.'</td>
                <td border=1101 align=center style=bold>'.$result[0]->nama_npk4.'</td>
            </tr>
            <tr>
                <td border=0111 align=center style=bold>'.$result[0]->jabatan1.'</td>
                <td border=0111 align=center style=bold>'.$result[0]->jabatan2.'</td>
                <td border=0111 align=center style=bold>'.$result[0]->jabatan3.'</td>
                <td border=0111 align=center style=bold>'.$result[0]->jabatan4.'</td>
            </tr>
        </table>'; 
$p->setHeader($txt,$_isW);
$p->setFooter($txt2);    
$p->SetMargins(5,12,5,60);
$p->AddPage('L');
$p->setfont('times','',10);
$p->text(2,"",2,'C');

 $p->htmltable($htmlx);
}     
$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan Aktivitas Harian'.$date.'.pdf','D');
}else{
$p->output('Laporan Aktivitas Harian'.$date.'.pdf','I');
}
?>