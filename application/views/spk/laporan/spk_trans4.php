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

$grand_total = $firstlevel[0]->nilai_total -$firstlevel[0]->uang_muka;
$data['site_id'] = $firstlevel[0]->kode_pt;
$site= $this->accounting_model->model_list_accounting_pt_name($data);
$site_fullname = $this->accounting_model->getSiteFullName($firstlevel[0]->kode_pt);
$txt = '<table width="100%" align=center>
            <tr>
                <td align=center  size=24 border=0>Berita Acara Hasil Pekerjaan</td>
            <tr>
            <tr>
                <td border=0 align=left size=7 height=10>'.$site[0]->nama_pt.' - '.$site_fullname['nama_pt'].'</td>
            </tr>    
        </table>
        <table>
            <tr>
                <td size=7 style=bold>No BAHP </td>
                <td size=7 width=130>: '.$firstlevel[0]->no_bapp.'</td>
                <td size=7 style=bold>Tanggal :</td>
                <td size=7>: '.$firstlevel[0]->tgl_bapp.'</td>
                <td size=7 style=bold>Kebun </td>
                <td size=7 colspan=2 width=100>: '.$firstlevel[0]->nama_pt.'</td>
                
            </tr>
            <tr>
                <td size=7 style=bold>No. Kontrak </td>
                <td size=7 >: '.$firstlevel[0]->no_kontrak.'</td>
                <td size=7 style=bold>Tanggal :</td>
                <td size=7>: '.$firstlevel[0]->tgl_kontrak.'</td>
                <td size=7 colspan=3>'.$is_images.'</td>

            </tr>
            <tr>
                <td size=7 style=bold>Kontraktor </td>
                <td size=7 >: '.$firstlevel[0]->kode_kontraktor.' => '.$firstlevel[0]->nama_kontraktor.'</td>
                <td size=7 style=bold>Periode Kontrak </td>
                <td size=7 colspan=3>: '.$firstlevel[0]->tgl_mulai.' s/d .'.$firstlevel[0]->tgl_akhir.'</td>
            </tr>
            <tr>
                
            </tr>
            <tr>
                <td size=7 style=bold>Nama Proyek </td>
                <td size=7 colspan=7>: '.$firstlevel[0]->nama_proyek.'</td>
            </tr>
            <tr>
                <td size=7 style=bold>Keterangan</td>
                <td size=7 colspan=7>: '.$firstlevel[0]->lokasi_pekerjaan.'</td>
            </tr>
            
        </table>
        <table>
        <tr>
                <td size=12 style=bold  align=right>Total BAHP:</td>
                <td size=12 border=0 width=40  align=right style=bold>'.number_format(floatval($firstlevel[0]->nilai_total)+floatval($firstlevel[0]->nilai_total_retensi),2,',','.').'</td>
                <td size=12 style=bold  align=right width=110></td>
                <td size=12 style=bold align=right>Total retensi:</td>
                <td size=12 border=0 align=right style=bold width=40>'.number_format($firstlevel[0]->nilai_total_retensi,2,',','.').'</td>
            </tr>
                <tr>
                <td size=12 style=bold  align=right>Uang Muka:</td>
                <td size=12 border=0 width=40  align=right style=bold>'.number_format($firstlevel[0]->uang_muka,2,',','.').'</td>
                <td size=12 style=bold  align=right width=110></td>
                <td size=12 style=bold align=right>Total Dibayar:</td>
                <td size=12 border=0 align=right style=bold width=40>'.number_format($grand_total,2,',','.').'</td>
            </tr>
        </table>

      ';
        $approved1='';
        $approved2='';
        $approved3='';
        $approved4='';
        $approved5='';
        $approved6='';
        if(trim($firstlevel[0]->id_approval1) != '' ){
            $this->tool_model->create_approved($firstlevel[0]->id_approval1,'Tgl:'.$firstlevel[0]->tgl_approval1);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved1 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=25>';
        }
        if(trim($firstlevel[0]->id_approval2) !=''){
            $this->tool_model->create_approved($firstlevel[0]->id_approval2,$firstlevel[0]->tgl_approval2);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved2 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=25>';
        }
        if(trim($firstlevel[0]->id_approval3) !=''){
            $this->tool_model->create_approved($firstlevel[0]->id_approval3,'Tgl:'.$firstlevel[0]->tgl_approval3);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved3 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=25>';
        }
        if(trim($firstlevel[0]->id_approval4) !=''){
            $this->tool_model->create_approved($firstlevel[0]->id_approval4,'Tgl:'.$firstlevel[0]->tgl_approval4);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved4 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=25>';
        }
        if(trim($firstlevel[0]->id_approval5) !=''){
            $this->tool_model->create_approved($firstlevel[0]->id_approval5,'Tgl:'.$firstlevel[0]->tgl_approval5);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved5 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=25>';
        }
        if(trim($firstlevel[0]->id_approval6) !=''){
            $this->tool_model->create_approved($firstlevel[0]->id_approval6,'Tgl:'.$firstlevel[0]->tgl_approval6);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved6 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=25>';
        }


       $txt2 ='<table width="100%" border=1>
        <tr>
            <td border=1 align=center colspan=2 style=bold>Disetujui</td>
            <td border=1 align=center colspan=4 style=bold>Diperiksa</td>
        </tr>
        <tr>
            <td border=1 height=20 align=center style=bold>'.$approved1.'</td>
            <td border=1 align=center style=bold>'.$approved2.'</td>
            <td border=1 align=center style=bold>'.$approved3.'</td>
            <td border=1 align=center style=bold>'.$approved4.'</td>
            <td border=1 align=center style=bold>'.$approved5.'</td>
            <td border=1 align=center style=bold>'.$approved6.'</td>
        </tr>
        <tr>
            <td border=1101 align=center style=bold>'.$firstlevel[0]->nama_npk1.'</td>
            <td border=1101 align=center style=bold>'.$firstlevel[0]->nama_npk2.'</td>
            <td border=1101 align=center style=bold>'.$firstlevel[0]->nama_npk3.'</td>
            <td border=1101 align=center style=bold>'.$firstlevel[0]->nama_npk4.'</td>
            <td border=1101 align=center style=bold>'.$firstlevel[0]->nama_npk5.'</td>
            <td border=1101 align=center style=bold>'.$firstlevel[0]->nama_npk6.'</td>
        </tr>
        <tr>
            <td border=0111 align=center style=bold>'.$firstlevel[0]->jabatan1.'</td>
            <td border=0111 align=center style=bold>'.$firstlevel[0]->jabatan2.'</td>
            <td border=0111 align=center style=bold>'.$firstlevel[0]->jabatan3.'</td>
            <td border=0111 align=center style=bold>'.$firstlevel[0]->jabatan4.'</td>
            <td border=0111 align=center style=bold>'.$firstlevel[0]->jabatan5.'</td>
            <td border=0111 align=center style=bold>'.$firstlevel[0]->jabatan6.'</td>

        </tr>
        </table>'; 
$p->setHeader($txt,$_isW);
$p->setFooter($txt2);   
$p->SetMargins(5,12,5,60);
$p->AddPage('L','');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('spk_trans4');
$html = '
        <table width="100%"  border=1>                           
            <tr repeat >
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=7 rowspan=2 width=10>No</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=7 rowspan=2 width=18>Aktifitas</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=7 rowspan=2 width=70>Pekerjaan</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=7 rowspan=2 width=15>Lokasi</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=7 rowspan=2 width=15>Satuan</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=7 colspan=3>Pencapaian Fisik</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=7 rowspan=2>Harga</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=7 colspan=3>Amount(Rupiah)</td>
            </tr>
            <tr repeat>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=7 >QTY</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=7 >Sd. Bln. Ini</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=7 >Sisa</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=7 >Bln. Ini</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=7 >Sd. Bln. Ini</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=7 >Sisa</td>
            </tr>

                ';


$arr0 = array();
$last_nama_pekerjaan='';
$gr_total_qty_bln_ini =0;
 $gr_total_qty_sdbln_ini =0;
 $gr_total_qty_sisabln_ini =0;
 $gr_total_bln_ini =0;
 $gr_total_sdbln_ini =0;
 $gr_total_sisabln_ini =0;
foreach ($secondlevel as $row){
    $jenisFirst=$row->jenis_pekerjaan;
    if (!in_array($row->jenis_pekerjaan, $arr0)) {
        $total_qty_bln_ini=0;
        $total_qty_sdbln_ini=0;
        $total_qty_sisabln_ini=0;
        $total_bln_ini=0;
        $total_sdbln_ini=0;
        $total_sisabln_ini=0;
        $i=1;
        foreach ($secondlevel as $row2){
            $jenisSecond = $row2->jenis_pekerjaan;
            if($jenisFirst == $jenisSecond){
                $html .= '<tr  >
                    <td  border=1 valign=middle align=right   size=7 width=10>'.$i.'</td>
                    <td  border=1 valign=middle align=center  size=7 >'.$row2->jenis_pekerjaan.'</td>
                    <td  border=1 valign=middle align=left  size=7 >'.$row2->nama_pekerjaan.'</td>
                    <td  border=1 valign=middle align=center  size=7 >'.$row2->lokasi.'</td>
                    <td  border=1 valign=middle align=center    size=7 >'.$row2->satuan.'</td>
                    <td  border=1 valign=middle align=right    size=7 >'.number_format($row2->inti_qtybulan_ini,'2',',','.').'</td>
                    <td  border=1 valign=middle align=right    size=7 >'.number_format($row2->qty_sdbulan_ini,'2',',','.').'</td>
                    <td  border=1 valign=middle align=right    size=7 >'.number_format($row2->qty_sisa_sdbulan_ini,'2',',','.').'</td>
                    <td  border=1 valign=middle align=right   size=7 >'.number_format($row2->harga,'2',',','.').'</td>
                    <td  border=1 valign=middle align=right   size=7 >'.number_format($row2->bulan_ini,'2',',','.').'</td>
                    <td  border=1 valign=middle align=right   size=7 >'.number_format($row2->sd_bulan_ini,'2',',','.').'</td>
                    <td  border=1 valign=middle align=right   size=7 >'.number_format($row2->sisa_sd_bulan_ini,'2',',','.').'</td>
                </tr>';
                $total_qty_bln_ini +=$row2->inti_qtybulan_ini;
                $total_qty_sdbln_ini +=$row2->qty_sdbulan_ini;
                $total_qty_sisabln_ini +=$row2->qty_sisa_sdbulan_ini;
                $total_bln_ini += $row2->bulan_ini;
                $total_sdbln_ini +=$row2->sd_bulan_ini;
                $total_sisabln_ini += $row2->sisa_sd_bulan_ini;
                 $i++;
            }
        }
   
         $html .= '<tr  >
                <td  border=1 valign=middle align=right  style=bold  size=7 width=10 colspan=5>Total '.$row->nama_pekerjaan.'</td>
                <td  border=1 valign=middle align=right  style=bold   size=7 >'.number_format($total_qty_bln_ini,'2',',','.').'</td>
                <td  border=1 valign=middle align=right  style=bold   size=7 >'.number_format($total_qty_sdbln_ini,'2',',','.').'</td>
                <td  border=1 valign=middle align=right  style=bold   size=7 >'.number_format($total_qty_sisabln_ini,'2',',','.').'</td>
                <td  border=1 valign=middle align=right  style=bold  size=7 >'.number_format($row->harga,'2',',','.').'</td>
                 <td  border=1 valign=middle align=right style=bold   size=7 >'.number_format($total_bln_ini,'2',',','.').'</td>
                <td  border=1 valign=middle align=right  style=bold  size=7 >'.number_format($total_sdbln_ini,'2',',','.').'</td>
                <td  border=1 valign=middle align=right  style=bold  size=7 >'.number_format($total_sisabln_ini,'2',',','.').'</td>
            </tr>';
         $gr_total_qty_bln_ini +=$total_qty_bln_ini;
         $gr_total_qty_sdbln_ini +=$total_qty_sdbln_ini;
         $gr_total_qty_sisabln_ini +=$total_qty_sisabln_ini;
         $gr_total_bln_ini +=$total_bln_ini;
         $gr_total_sdbln_ini +=$total_sdbln_ini;
         $gr_total_sisabln_ini +=$total_sisabln_ini;
    }    
    array_push($arr0, $row->jenis_pekerjaan);

}
 $html .= '<tr>
                <td border=0011 style=bold size=7 align=right colspan=5>GRAND TOTAL </td>
                <td border=1 style=bold size=7 align=right>'.number_format($gr_total_qty_bln_ini,'2',',','.').'</td>
                <td border=1 style=bold size=7 align=right>'.number_format($gr_total_qty_sdbln_ini,'2',',','.').'</td>
                <td border=1 style=bold size=7 align=right>'.number_format($gr_total_qty_sisabln_ini,'2',',','.').'</td>
                <td border=1 style=bold size=7 align=right></td>
                <td border=1 style=bold size=7 align=right>'.number_format($gr_total_bln_ini,'2',',','.').'</td>
                <td border=1 style=bold size=7 align=right>'.number_format($gr_total_sdbln_ini,'2',',','.').'</td>
                <td border=1 style=bold size=7 align=right>'.number_format($gr_total_sisabln_ini,'2',',','.').'</td>
            </tr>';

$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan SPK'.$date.'.pdf','D');
}else{
$p->output('Laporan SPK'.$date.'.pdf','I');
}
?>