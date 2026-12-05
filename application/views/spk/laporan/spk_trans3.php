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

$is_images = '';
if ($firstlevel[0]->flagheading == '2') {
   $is_images = '<img align="right" src="./img/key_report.jpg" width=25 height=25>';
}

$data['site_id'] = $firstlevel[0]->kode_pt;
$site= $this->accounting_model->model_list_accounting_pt_name($data);
$site_fullname = $this->accounting_model->getSiteFullName($firstlevel[0]->kode_pt);
$txt = '<table width="100%" align=center>
            <tr>
                <td align=center  size=24 border=0>Transaksi Aktivitas Harian Kontraktor</td>
            <tr>
            <tr>
               <td border=0 align=left size=9 height=10>'.$site[0]->nama_pt.' - '.$site_fullname['nama_pt'].'</td>
            </tr>    
        </table>
        <table>
            <tr>
                <td size=9 style=bold>No TAHK </td>
                <td size=9>: '.$firstlevel[0]->no_tahk.'</td>
                <td size=9 style=bold>Tanggal :</td>
                <td size=9>: '.$firstlevel[0]->tgl_tahk.'</td>
                <td size=9 style=bold>Kebun </td>
                <td size=9 colspan=2 width=100>: '.$firstlevel[0]->nama_pt.'</td>
                
            </tr>
            <tr>
                <td size=9 style=bold>No. Kontrak </td>
                <td size=9 >: '.$firstlevel[0]->no_kontrak.'</td>
                <td size=9 style=bold>Tanggal :</td>
                <td size=9>: '.$firstlevel[0]->tgl_kontrak.'</td>
                <td size=9 style=bold>No. PPK </td>
                <td size=9 >: '.$firstlevel[0]->no_ppk.'</td>
                <td size=9>'.$is_images.'</td>

            </tr>
            <tr>
                <td size=9 style=bold>Kontraktor </td>
                <td size=9 colspan=7>: '.$firstlevel[0]->kode_kontraktor.' => '.$firstlevel[0]->nama_kontraktor.'</td>
            </tr>
            <tr>
                <td size=9 style=bold>Periode Kontrak </td>
                <td size=9 colspan=7>: '.$firstlevel[0]->tgl_mulai.' s/d .'.$firstlevel[0]->tgl_akhir.'</td>
            </tr>
            <tr>
                <td size=9 style=bold>Nama Proyek </td>
                <td size=9 colspan=7>: '.$firstlevel[0]->nama_proyek.'</td>
            </tr>
            <tr>
                <td size=9 style=bold>Keterangan</td>
                <td size=9 colspan=7>: '.$firstlevel[0]->lokasi_pekerjaan.'</td>
            </tr>
            <tr>
                <td size=14 style=bold colspan=5 align=right>Total :</td>
                <td size=14 border=0010 colspan=3 align=right style=bold>'.number_format($firstlevel[0]->nilai_total,2,',','.').'</td>
            </tr>
        </table>

      ';
        $approved1='';
        $approved2='';
        $approved3='';
        $approved4='';
        $approved5='';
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
        if(trim($firstlevel[0]->id_approval3) !=''){
            $this->tool_model->create_approved($firstlevel[0]->id_approval3,'Tgl:'.$firstlevel[0]->tgl_approval3);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved3 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }
        if(trim($firstlevel[0]->id_approval4) !=''){
            $this->tool_model->create_approved($firstlevel[0]->id_approval4,'Tgl:'.$firstlevel[0]->tgl_approval4);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved4 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }


       $txt2 ='<table width="100%" border=1>
        <tr>
            <td border=1 align=center  style=bold>Disetujui</td>
            <td border=1 align=center colspan=3 style=bold>Diperiksa</td>
        </tr>
        <tr>
            <td border=1 height=30 align=center style=bold>'.$approved1.'</td>
            <td border=1 align=center style=bold>'.$approved2.'</td>
            <td border=1 align=center style=bold>'.$approved3.'</td>

        </tr>
        <tr>
            <td border=1101 align=center style=bold>'.$firstlevel[0]->nama_npk1.'</td>
            <td border=1101 align=center style=bold>'.$firstlevel[0]->nama_npk2.'</td>
            <td border=1101 align=center style=bold>'.$firstlevel[0]->nama_npk3.'</td>

        </tr>
        <tr>
            <td border=0111 align=center style=bold>'.$firstlevel[0]->jabatan1.'</td>
            <td border=0111 align=center style=bold>'.$firstlevel[0]->jabatan2.'</td>
            <td border=0111 align=center style=bold>'.$firstlevel[0]->jabatan3.'</td>

        </tr>
        </table>'; 
  
$p->setHeader($txt,$_isW);
$p->setFooter($txt2);   
$p->SetMargins(5,12,5,60);
$p->AddPage('L','');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('spk_trans3');
$html = '
        <table width="100%"  border=1>                           
            <tr repeat >
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 rowspan=2 width=10>No</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 rowspan=2 width=18>Aktifitas</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 rowspan=2 width=70>Pekerjaan</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 rowspan=2 width=15>Lokasi</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 rowspan=2 width=15>Satuan</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 colspan=3>Pencapaian Fisik</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 rowspan=2>Harga</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 colspan=3>Amount(Rupiah)</td>
            </tr>
            <tr repeat>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >QTY</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Sd. Bln. Ini</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Sisa</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Bln. Ini</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Sd. Bln. Ini</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Sisa</td>
            </tr>

                ';
$total_bln_ini=0;
$total_sdbln_ini=0;
$total_sisabln_ini=0;
$i=1;
foreach ($secondlevel as $row){
    $html .= '<tr  >
                <td  border=1 valign=middle align=right   size=8 width=10>'.$i.'</td>
                <td  border=1 valign=middle align=center  size=8 >'.$row->jenis_pekerjaan.'</td>
                <td  border=1 valign=middle align=left  size=8 >'.$row->nama_pekerjaan.'</td>
                <td  border=1 valign=middle align=center  size=8 >'.$row->lokasi.'</td>
                <td  border=1 valign=middle align=center    size=8 >'.$row->satuan.'</td>
                <td  border=1 valign=middle align=right    size=8 >'.number_format($row->inti_qtybulan_ini,'2',',','.').'</td>
                <td  border=1 valign=middle align=right    size=8 >'.number_format($row->qty_sdbulan_ini,'2',',','.').'</td>
                <td  border=1 valign=middle align=right    size=8 >'.number_format($row->qty_sisa_sdbulan_ini,'2',',','.').'</td>
                <td  border=1 valign=middle align=right   size=8 >'.number_format($row->harga,'2',',','.').'</td>
                 <td  border=1 valign=middle align=right   size=8 >'.number_format($row->bulan_ini,'2',',','.').'</td>
                <td  border=1 valign=middle align=right   size=8 >'.number_format($row->sd_bulan_ini,'2',',','.').'</td>
                 <td  border=1 valign=middle align=right   size=8 >'.number_format($row->sisa_sd_bulan_ini,'2',',','.').'</td>
            </tr>';
    $i++;
    $total_bln_ini +=$row->bulan_ini;
    $total_sdbln_ini +=$row->sd_bulan_ini;
    $total_sisabln_ini +=$row->sisa_sd_bulan_ini;
}
 $html .= '<tr>
                <td border=0011 style=bold size=9 align=right colspan=9>TOTAL :</td>
                <td border=1 style=bold size=9 align=right>'.number_format($total_bln_ini,'2',',','.').'</td>
                <td border=1 style=bold size=9 align=right>'.number_format($total_sdbln_ini,'2',',','.').'</td>
                <td border=1 style=bold size=9 align=right>'.number_format($total_sisabln_ini,'2',',','.').'</td>
            </tr>';

$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan SPK'.$date.'.pdf','D');
}else{
$p->output('Laporan SPK'.$date.'.pdf','I');
}
?>