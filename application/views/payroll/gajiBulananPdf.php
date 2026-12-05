<?php
//require_once(basu_url()'lib/pdf2.inc.php');
$_isW = 0;
if(isset($is_w)) {
    $_isW = $is_w;
}
##INIT PARAM
global $txt;
$print ="";
    ##PARAM VALIDATION

    $p = new PDF();
    // Insert a dynamic image from a URL

    //set header
    $txt = '<table width="100%" align=center>
                <tr>
            
                    <td align=center  size=20 border=0>Rekap Daftar Gaji</td>
                <tr>
                 <tr>
            
                    <td align=center  size=7 border=0>NO : '.str_replace('_','/',$no_ba).'</td>
                <tr>
                <tr>
                    <td size=9>Periode kerja :  '.$periodeawal.' s/d '.$periodeakhir.'</td>
                </tr>
            </table>  ';
    //set footer
$approved1='';
$approved2='';
$approved3='';
$approved4='';
$approved5='';
if(trim($result[0]->id_approval1) != '' ){
    $this->tool_model->create_approved($result[0]->id_approval1,'Tgl:'.$result[0]->tgl_approval1);
    $path = "./barcode/approved.png";
    $data = file_get_contents($path);

    $base64 = base64_encode($data);
    $approved1 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
}
if(trim($result[0]->id_approval2) !=''){
    $this->tool_model->create_approved($result[0]->id_approval2,$result[0]->tgl_approval2);
    $path = "./barcode/approved.png";
    $data = file_get_contents($path);

    $base64 = base64_encode($data);
    $approved2 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
}
if(trim($result[0]->id_approval3) !=''){
    $this->tool_model->create_approved($result[0]->id_approval3,'Tgl:'.$result[0]->tgl_approval3);
    $path = "./barcode/approved.png";
    $data = file_get_contents($path);

    $base64 = base64_encode($data);
    $approved3 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
}
if(trim($result[0]->id_approval4) !=''){
    $this->tool_model->create_approved($result[0]->id_approval4,'Tgl:'.$result[0]->tgl_approval4);
    $path = "./barcode/approved.png";
    $data = file_get_contents($path);

    $base64 = base64_encode($data);
    $approved4 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
}
if(trim($result[0]->id_approval5) !=''){
    $this->tool_model->create_approved($result[0]->id_approval5,'Tgl:'.$result[0]->tgl_approval5);
    $path = "./barcode/approved.png";
    $data = file_get_contents($path);

    $base64 = base64_encode($data);
    $approved5 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
}

        $txt2 ='
               <table width="100%" border=1>
               <tr>
                    <td colspan=4 border=0 height=5></td>
               </tr>
                <tr>
                    <td border=1 align=center  style=bold>Diketahui</td>
                    <td border=1 align=center  style=bold>Diketahui</td>
                    <td border=1 align=center  style=bold>Disetujui</td>
                    <td border=1 align=center  style=bold>Diperiksa</td>
                    <td border=1 align=center  style=bold>Dibuat</td>
                </tr>
                <tr>
                    <td border=1 height=20 align=center style=bold>'.$approved1.'</td>
                    <td border=1 align=center style=bold>'.$approved2.'</td>
                    <td border=1 align=center style=bold>'.$approved3.'</td>
                    <td border=1 align=center style=bold>'.$approved4.'</td>
                    <td border=1 align=center style=bold>'.$approved5.'</td>
                </tr>
                <tr>
                    <td border=1101 align=center style=bold>'.$result[0]->nama_npk1.'</td>
                    <td border=1101 align=center style=bold>'.$result[0]->nama_npk2.'</td>
                    <td border=1101 align=center style=bold>'.$result[0]->nama_npk3.'</td>
                    <td border=1101 align=center style=bold>'.$result[0]->nama_npk4.'</td>
                    <td border=1101 align=center style=bold>'.$result[0]->nama_npk5.'</td>
                </tr>
                <tr>
                    <td border=0111 align=center style=bold>'.$result[0]->jabatan1.'</td>
                    <td border=0111 align=center style=bold>'.$result[0]->jabatan2.'</td>
                    <td border=0111 align=center style=bold>'.$result[0]->jabatan3.'</td>
                    <td border=0111 align=center style=bold>'.$result[0]->jabatan4.'</td>
                    <td border=0111 align=center style=bold>'.$result[0]->jabatan5.'</td>
                </tr>
            </table>'; 
    $p->setType("pay_trans2.5"); 
    $p->setFooter($txt2);   
    $p->setHeader($txt,$_isW);
    $p->SetMargins(5,10,5,55);
    $p->AddPage('L');
    $p->setfont('times','',10);
    $p->text(0,"",0,'C');
    
    //set table heading
    $html = '<table width="100%"  >                           
                <tr repeat >
                    <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=9>No.</td>
                    <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=9>NPK</td>
                    <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=9 width=50>Nama Anggota</td>
                    <td colspan=8 border=1  valign=middle align=center bgcolor="#86decf" align=center size=9 >Komponen Gaji</td>
                    <td colspan=2 rowspan=2  valign=middle align=center border=1 bgcolor="#86decf" size=9 >Tanda Tangan</td>
                </tr>
                <tr repeat>
                    <td border=1 bgcolor="#86decf" align= center size=9 height=11 valign=middle>Gaji Pokok</td>
                    <td border=1 bgcolor="#86decf" align=center size=9 valign=middle>Tunjangan</td>
                    <td border=1 bgcolor="#86decf" align=center size=9 valign=middle>Lembur</td>
                    <td border=1 bgcolor="#86decf" align=center size=9 valign=middle>Uang Pisah</td>
                    <td border=1 bgcolor="#86decf" align=center size=9 valign=middle>Uang Cuti</td>
                    <td border=1 bgcolor="#86decf" align=center size=9 valign=middle>Potongan</td>
                    <td border=1 bgcolor="#86decf" align=center size=9 valign=middle>BPJS</td>
                    <td border=1 bgcolor="#86decf" align=center size=9 valign=middle>Total</td>
                </tr>';
       
        $i=0;
        $total=0;
        $totGapok=0;
        $tottujangan=0;
        $totpotongan=0;
        $totbpjs =0;
        $totLembur=0;
        $totPisah=0;
        $totCuti=0;
        foreach ($result as $row) {
            $i++;
            if($i % 2 == 0){
                $align = 'left';
                $ttdkiri = $i."._________ ";
                $ttdkanan = "";
            }else{
                $align = 'right';
                $ttdkiri = "";
                $ttdkanan = $i."._________ ";
            }

            $subtotal = floatval($row->gaji_pokok) + floatval($row->tunjangan) + floatval($row->lembur) + floatval($row->uang_pisah) + floatval($row->uang_cuti) - floatval($row->potongan) - floatval($row->bpjs) ;
                
            $html .='<tr>
                <td border=1 size=7 height=10 valign=middle align=center>'.$i.'</td>
                <td border=1 size=7 valign=middle>'.$row->no_npk.'</td>
                <td border=1 size=7 valign=middle>'.$row->nama.'</td>
                <td border=1 size=7 align=right valign=middle>'.number_format($row->gaji_pokok, 0, ",", ".").'</td>
                <td border=1 size=7 align=right valign=middle>'.number_format($row->tunjangan, 0, ",", ".").'</td>
                <td border=1 size=7 align=right valign=middle>'.number_format($row->lembur, 0, ",", ".").'</td>
                <td border=1 size=7 align=right valign=middle>'.number_format($row->uang_pisah, 0, ",", ".").'</td>
                <td border=1 size=7 align=right valign=middle>'.number_format($row->uang_cuti, 0, ",", ".").'</td>
                <td border=1 size=7 align=right valign=middle>'.number_format($row->potongan, 0, ",", ".").'</td>
                <td border=1 size=7 align=right valign=middle>'.number_format($row->bpjs, 0, ",", ".").'</td>
                <td border=1 size=7 align=right valign=middle>'.number_format($subtotal, 0, ",", ".").'</td>
                <td border=0000 size=7 align=left valign=bottom>'.$ttdkiri.'</td>
                <td border=0100 size=7 align= left valign=bottom>'.$ttdkanan.'</td>
              </tr>';
     
            
            $total += $subtotal;
            $totGapok +=floatval($row->gaji_pokok);
            $tottujangan +=floatval($row->tunjangan);
            $totpotongan +=floatval($row->potongan);
            $totLembur +=floatval($row->lembur);
            $totbpjs +=floatval($row->bpjs);
            $totCuti +=floatval($row->uang_cuti);
            $totPisah +=floatval($row->uang_pisah);
        }
        $html .="
        <tr>
            <td colspan='3' align=right size=9 border=1 style=bold><b>Total Keseluruhan :</b></td>
            <td size=9 border=1 align=right style=bold>".number_format($totGapok, 0, ',', '.')."</td>
            <td size=9 border=1 align=right style=bold>".number_format($tottujangan, 0, ',', '.')."</td>
            <td size=9 border=1 align=right style=bold>".number_format($totLembur, 0, ',', '.')."</td>
            <td size=9 border=1 align=right style=bold>".number_format($totPisah, 0, ',', '.')."</td>
            <td size=9 border=1 align=right style=bold>".number_format($totCuti, 0, ',', '.')."</td>
            <td size=9 border=1 align=right style=bold>".number_format($totpotongan, 0, ',', '.')."</td>
            <td size=9 border=1 align=right style=bold>".number_format($totbpjs, 0, ',', '.')."</td>
            <td size=9 border=1 align=right style=bold>".number_format($total, 0, ',', '.')."</td>
            <td colspan='2' border=1></td>
         </tr>           
    </table> ";
$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
    $p->output('Laporan Rekap Gaji Bulanan'.$date.'.pdf','D');
}else{
    $p->output('Laporan Rekap Gaji Bulanan'.$date.'.pdf','I');
}
?>