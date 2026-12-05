<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print = "";
##PARAM VALIDATION
$_isW=0;
if(isset($is_w)) {
    $_isW = $is_w;
}

$p = new PDF();

$is_images = '';
if ($firstlevel[0]->flag == '2') {
   $is_images = '<img align="right" src="./img/key_report.jpg" width=25 height=25>';
}

if($type == '1'){
    $title='Pengajuan Biaya Perjalanan Dinas';
}else{
    $title='Deklarasi Biaya Perjalanan Dinas';
}

$txt = '<table width="100%" align=center>
            <tr>
                <td align=center  size=24 border=0>'.$title.'</td>
            <tr>
            <tr>
                <td ></td>
            </tr>    
        </table>';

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
            $approved1 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
        }
        if(trim($firstlevel[0]->id_approval2) !=''){
            $this->tool_model->create_approved($firstlevel[0]->id_approval2,$firstlevel[0]->tgl_approval2);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved2 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
        }
        if(trim($firstlevel[0]->id_approval3) !=''){
            $this->tool_model->create_approved($firstlevel[0]->id_approval3,'Tgl:'.$firstlevel[0]->tgl_approval3);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved3 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
        }

if($type == '1'){
$txt2 ='
       <table width="100%" border=1>
        <tr>
            <td border=1 align=center style=bold>Disetujui</td>
            <td border=1 align=center style=bold>Yang melakukan perjalanan dinas</td>
        </tr>

        <tr>
            <td border=1 align=center style=bold>'.$approved2.'</td>
            <td border=1 align=center style=bold>'.$approved3.'</td>

        </tr>
        <tr>
            <td border=1101 align=center style=bold>'.$firstlevel[0]->nama_npk2.'</td>
            <td border=1101 align=center style=bold>'.$firstlevel[0]->nama_npk3.'</td>

        </tr>
        <tr>
            <td border=0111 align=center style=bold>'.$firstlevel[0]->jabatan2.'</td>
            <td border=0111 align=center style=bold>'.$firstlevel[0]->jabatan3.'</td>

        </tr>
    </table>';
}else{
    $txt2 ='
       <table width="100%" border=1>
        <tr>
            <td border=1 align=center style=bold>Disetujuis</td>
            <td border=1 align=center style=bold>Diperiksa</td>
            <td border=1 align=center style=bold>Yang melakukan perjalanan dinas</td>
        </tr>

        <tr>
            <td border=1 align=center style=bold>'.$approved1.'</td>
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
}
$p->setHeader($txt,$_isW);
$p->setFooter($txt2);    
$p->SetMargins(5,12,5,45);
$p->AddPage('P','');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('pay_trans3');

$html ="<table border=0 >
            <tr>
                <td size=9>No. Transaksi </td>
                <td width=100 size=9>: ".$firstlevel[0]->no_dl."</td>
                <td size=9>".$is_images."</td>
            </tr>
            <tr>
                <td size=9>Tanggal </td>
                <td colspan=2 size=9>: ".$firstlevel[0]->tgl_transaksi."</td>
            </tr>
            <tr>
                <td size=9>Periode DL </td>
                <td colspan=2 size=9>: ".$firstlevel[0]->tgl_awal." s/d ".$firstlevel[0]->tgl_akhir."</td>
            </tr>
            <tr>
                <td size=9>NO. NPK </td>
                <td colspan=2 size=9>: ".$firstlevel[0]->no_npk." --> ".$firstlevel[0]->nama_karyawan."</td>
            </tr>
            <tr>
                <td size=9>NPK. Atasan</td>
                <td colspan=2 size=9>: ".$firstlevel[0]->npk_atasan." --> ".$firstlevel[0]->nama_atasan." </td>
            </tr>
            <tr>
                <td size=9>Tujuan</td>
                <td colspan=2 size=9>: ".$firstlevel[0]->ket_tujuan."</td>
            </tr>";

$html .= '<table width="100%"  border=1>                           
            <tr repeat >
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=10>No</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=100>Keterangan</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >HC</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Qty</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Satuan</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=30>Harga</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=30>Jumlah</td>
            </tr>';
$GrndTotalHarga=0;
foreach ($secondlevel as $row){
    $html .= '<tr  >
                <td  border=1 valign=middle align=left  size=9 style=bold colspan=7>'.$row->nama_kelompok.'</td>             
            </tr>';
    $firstKodekelompok= $row->kode_kelompok;
    $i=1;
    $totalqtyKelompok=0;
    $totalHargaKelompok=0;
    foreach ($thirdlevel as $row2){
        $secondKodekelompok = $row2->kode_kelompok;
        $a = $firstKodekelompok==$secondKodekelompok;
        if ($a){
            if($row2->mflag_hr == 't'){
                $hc="Ya";

            }else{
                $hc="Tidak";
                $totalHargaKelompok +=$row2->jumlah_plan;
            }
            $totalqtyKelompok += $row2->qty_plan;
            
            $html .= '<tr>
                            <td  border=1 valign=middle align=right >'.$i.'</td>
                            <td  border=1 valign=middle align=left >'.$row2->item.'</td>
                            <td  border=1 valign=middle align=left >'.$hc.'</td>
                            <td  border=1 valign=middle align=right >'.number_format($row2->qty_plan,1,',','.').'</td>
                            <td  border=1 valign=middle align=center >'.$row2->satuan.'</td>
                            <td  border=1 valign=middle align=right >'.number_format($row2->harga_plan,0,',','.').'</td>
                            <td  border=1 valign=middle align=right >'.number_format($row2->jumlah_plan,0,',','.').'</td>             
                        </tr>';
            $i++;
        }
         

    }
    $html .= '<tr  >
                    <td  border=1 valign=middle align=right  size=9 style=bold colspan=6> Jumlah '.$row->nama_kelompok.' :</td>      
                    <td  border=1 valign=middle align=right  size=9 style=bold >'.number_format($totalHargaKelompok,0,',','.').'</td>             
                </tr>';
    $GrndTotalHarga += $totalHargaKelompok;            
}
$html .= '  <tr>
                <td  border=0 valign=middle align=right  size=9 style=bold colspan=6> Total :</td>      
                <td  border=0010 valign=middle align=right  size=9 style=bold >'.number_format($GrndTotalHarga,0,',','.').'</td>             
            </tr>
            <tr>
                <td colspan=6 border=0>Terbilang : </td>
            </tr>
            <tr>
                <td border=1 align=center style=bold colspan=7>'.strtoupper($this->tool_model->to_text($GrndTotalHarga)).' RUPIAH</td>
            </tr>';
$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan Perjadin'.$date.'.pdf','D');
}else{
$p->output('Laporan Perjadin'.$date.'.pdf','I');
}
?>