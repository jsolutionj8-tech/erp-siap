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
if ($first_level[0]->flag == '2') {
   $is_images = '<img align="right" src="./img/key_report.jpg" width=25 height=25>';
}

if($first_level[0]->kode_lokasi == '1'){
    $kode_lokasi='HO';
}else{
    $kode_lokasi='SITE';
}
$data['site_id'] = $first_level[0]->kode_pt;
$site= $this->accounting_model->model_list_accounting_pt_name($data);
$site_fullname = $this->accounting_model->getSiteFullName($first_level[0]->kode_pt);
$txt = '<table width="100%" align=center>
            <tr>
                <td align=center  size=24 border=0>Permohonan Perintah Kerja</td>
            <tr>
            <tr>
                <td border=0 align=left size=9 height=10>'.$site[0]->nama_pt.' - '.$site_fullname['nama_pt'].'</td>
            </tr>    
        </table>
        <table width=100% border="0">
            <tr>
                <td size=9 style="bold">No. PPK </td>
                <td size=9 style="bold" colspan="3">: '.$no_transaksi.'</td>
                <td size=9 style="bold">Tanggal</td>
                <td size=9>:'.$first_level[0]->tgl_ppk.'</td>
            </tr>
            <tr>
                <td size=9>Kontraktor</td>
                <td size=9 colspan="2">: '.$first_level[0]->kode_kontraktor.' => '.$first_level[0]->nama_kontraktor.'</td>
                <td size=9 style="bold">Periode Kerja </td>
                <td size=9 colspan="2">: '.$first_level[0]->tgl_mulai.' s/d .'.$first_level[0]->tgl_akhir.'</td>
            </tr>
            <tr>
                <td size=9>Jenis Pekerjaan </td>
                <td size=9 >: '.$first_level[0]->nama_dept.'</td>
              
            </tr>
            <tr>
                <td size=9>Nama Proyek </td>
                <td size=9 colspan="3">: '.$first_level[0]->nama_proyek.'</td>
                <td size=9 style="bold">PPK : '.$kode_lokasi.'</td>
            </tr>
            <tr>
                <td size=9>Lokasi Pekerjaan</td>
                <td size=9 colspan="5">: '.$first_level[0]->lokasi_pekerjaan.'</td>
                
            </tr>
        </table>

      ';

        $approved1='';
        $approved2='';
        $approved3='';
        $approved4='';
        $approved5='';
        if(trim($first_level[0]->id_approval1) != '' ){
            $this->tool_model->create_approved($first_level[0]->id_approval1,'Tgl:'.$first_level[0]->tgl_approval1);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved1 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }
        if(trim($first_level[0]->id_approval2) !=''){
            $this->tool_model->create_approved($first_level[0]->id_approval2,$first_level[0]->tgl_approval2);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved2 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }
        if(trim($first_level[0]->id_approval3) !=''){
            $this->tool_model->create_approved($first_level[0]->id_approval3,'Tgl:'.$first_level[0]->tgl_approval3);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved3 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }
        if(trim($first_level[0]->id_approval4) !=''){
            $this->tool_model->create_approved($first_level[0]->id_approval4,'Tgl:'.$first_level[0]->tgl_approval4);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved4 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }
        if(trim($first_level[0]->id_approval5) !=''){
            $this->tool_model->create_approved($first_level[0]->id_approval5,'Tgl:'.$first_level[0]->tgl_approval5);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved5 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }


        // if ($first_level[0]->nilai_kontrak <= 10000000){
        //     $txt2 ='<table width="100%" border=1>
        //     <tr>
        //         <td border=1 align=center   style=bold>Disetujui</td>
        //         <td border=1 align=center colspan=3 style=bold>Diperiksa</td>
        //     </tr>
        //     <tr>
        //         <td border=1 height=30 align=center style=bold>'.$approved1.'</td>
        //         <td border=1 height=30 align=center style=bold>'.$approved3.'</td>
        //         <td border=1 height=30 align=center style=bold>'.$approved4.'</td>
        //         <td border=1 height=30 align=center style=bold>'.$approved5.'</td>

        //     </tr>
        //     <tr>
        //         <td border=1101 align=center style=bold>'.$first_level[0]->nama_npk1.'</td>
        //         <td border=1101 align=center style=bold>'.$first_level[0]->nama_npk3.'</td>
        //         <td border=1101 align=center style=bold>'.$first_level[0]->nama_npk4.'</td>
        //         <td border=1101 align=center style=bold>'.$first_level[0]->nama_npk5.'</td>

        //     </tr>
        //     <tr>
        //         <td border=0111 align=center style=bold>'.$first_level[0]->jabatan1.'</td>
        //         <td border=0111 align=center style=bold>'.$first_level[0]->jabatan3.'</td>
        //         <td border=0111 align=center style=bold>'.$first_level[0]->jabatan4.'</td>
        //         <td border=0111 align=center style=bold>'.$first_level[0]->jabatan5.'</td>

        //     </tr>
        //</table>';
       // }else{
           $txt2 ='<table width="100%" border=1>
            <tr>
                <td border=1 align=center  colspan=2 style=bold>Disetujui</td>
                <td border=1 align=center colspan=3 style=bold>Diperiksa</td>
            </tr>
            <tr>
                <td border=1 height=30 align=center style=bold>'.$approved1.'</td>
                <td border=1 align=center style=bold>'.$approved2.'</td>
                <td border=1 align=center style=bold>'.$approved3.'</td>
                <td border=1 align=center style=bold>'.$approved4.'</td>
                <td border=1 align=center style=bold>'.$approved5.'</td>
            </tr>
            <tr>
                <td border=1101 align=center style=bold>'.$first_level[0]->nama_npk1.'</td>
                <td border=1101 align=center style=bold>'.$first_level[0]->nama_npk2.'</td>
                <td border=1101 align=center style=bold>'.$first_level[0]->nama_npk3.'</td>
                <td border=1101 align=center style=bold>'.$first_level[0]->nama_npk4.'</td>
                <td border=1101 align=center style=bold>'.$first_level[0]->nama_npk5.'</td>
            </tr>
            <tr>
                <td border=0111 align=center style=bold>'.$first_level[0]->jabatan1.'</td>
                <td border=0111 align=center style=bold>'.$first_level[0]->jabatan2.'</td>
                <td border=0111 align=center style=bold>'.$first_level[0]->jabatan3.'</td>
                <td border=0111 align=center style=bold>'.$first_level[0]->jabatan4.'</td>
                <td border=0111 align=center style=bold>'.$first_level[0]->jabatan5.'</td>
            </tr>
        </table>'; 
        //}
        
      
      
$p->setHeader($txt,$_isW);
$p->setFooter($txt2);   
$p->SetMargins(5,12,5,66);
$p->AddPage('L');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('spk_trans2');
$html = '
        <table width="100%"  border=1>                           
            <tr repeat >
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=10>No</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=30>Aktifitas</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=60>Pekerjaan</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Lokasi</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Quantity</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=20>Satuan</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=30>Harga</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=30>Total</td>
            </tr>
            
        </table>';
$total_full=0;
$i=1;
$arr = array();
foreach ($second_level as $row){

    if (!in_array($row->jenis_pekerjaan, $arr)) {
        $html .= '<tr>
                    <td  border=1 valign=middle align=right  size=8 width=10 style=bold>'.$i.'</td>
                    <td  border=1 valign=middle align=center  size=8 style=bold>'.$row->jenis_pekerjaan.'</td>
                    <td  border=1 valign=middle align=left  size=8 colspan="6" style=bold>'.$row->nama_pekerjaan.'</td>
                </tr>';
        $i++;
        $total=0;
        $qty = 0;
        $j=1;
        $arr2 = array();
        $arr3 = array();
        foreach ($second_level as $row2){

            //if (!in_array($row2->jenis_pekerjaan, $arr2) && !in_array($row2->lokasi, $arr3)) {
                if ($row2->jenis_pekerjaan == $row->jenis_pekerjaan) {
                    $html .= '<tr>
                                <td  border=1 valign=middle align=right  size=8 width=10>'.$j.'</td>
                                <td  border=1 valign=middle align=center  size=8 colspan="2"></td>
                                <td  border=1 valign=middle align=right  size=8 >'.$row2->lokasi.'</td>
                                <td  border=1 valign=middle align=right  size=8 >'.number_format($row2->quantity,'2',',','.').'</td>
                                <td  border=1011 valign=middle align=center size=8>'.$row2->satuan.'</td>
                                <td  border=1 valign=middle align=right  size=8 >'.number_format($row2->harga,'2',',','.').'</td>
                                <td  border=1 valign=middle align=right  size=8 >'.number_format($row2->harga_total,'2',',','.').'</td>
                            </tr>';
                    $j++;
                    $total += $row2->harga*$row2->quantity;
                    $qty += $row2->quantity; 
                    array_push($arr2, $row2->jenis_pekerjaan);
                    array_push($arr3, $row2->lokasi);
                }
            //}

        }
            
        $html .= '<tr border=1 >
                    <td valign=middle align=left  size=9 width=10 colspan=4 style=bold>TOTAL '.$row->nama_pekerjaan.' :</td>
                    <td style=bold size=9 align=right>'.number_format($qty,'2',',','.').'</td>
                    <td style=bold size=9 align=center>'.$row->satuan.'</td>
                    <td style=bold size=9 align=center></td>
                    <td style=bold size=9 align=right>'.number_format($total,'2',',','.').'</td>
                </tr>';
        $total_full += $total;
        array_push($arr, $row->jenis_pekerjaan);
    }
}
$html .= '<tr border=1>
            <td  valign=middle align=right  size=9 width=10 colspan=7 style=bold>TOTAL :</td>
            <td  style=bold size=9 align=right>'.number_format($total_full,'0',',','.').'</td>
        </tr>';

$p->htmltable($html);


ob_end_clean(); 
$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan PPK'.$date.'.pdf','D');
}else{
$p->output('Laporan PPK'.$date.'.pdf','I');
}
?>