<?php 
ini_set('memory_limit', '-1');
ini_set('max_execution_time', 0);
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM

if ($export == 'excel'){
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=Laporan Pembayaran Transportir.xls");
} else {
    global $txt;
    $print ="";
    ##PARAM VALIDATION
    $_isW = 0;
    if(isset($is_w)) {
        $_isW = $is_w;
    }

    $p = new PDF();
    // Insert a dynamic image from a URL
    //set header
    $txt = '<table width="100%" align=center>
                <tr>
                    <td colspan=5 align=center  size=20 border=0>'.$judul.'</td>
                <tr>
                <tr>
                    <td colspan=5 align=center  size=11 border=0>'.$site_fullname['nama_pt'].'</td>
                <tr>
            </table>';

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
        $this->tool_model->create_approved($result[0]->id_approval3,$result[0]->tgl_approval3);
        $path = "./barcode/approved.png";
        $data = file_get_contents($path);

        $base64 = base64_encode($data);
        $approved3 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
    }
    if(trim($result[0]->id_approval4) !=''){
        $this->tool_model->create_approved($result[0]->id_approval4,$result[0]->tgl_approval4);
        $path = "./barcode/approved.png";
        $data = file_get_contents($path);

        $base64 = base64_encode($data);
        $approved4 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
    }

    $txt2 ='<table width="100%" border=1>
                <tr>
                    <td border=1 align=center  style=bold>Disetujui</td>
                    <td border=1 align=center  style=bold>Disetujui</td>
                    <td border=1 align=center  style=bold>Disetujui</td>
                    <td border=1 align=center  style=bold>Disetujui</td>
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
                    <td border=0111 align=center style=bold>'.$result[0]->bagian_1.'</td>
                    <td border=0111 align=center style=bold>'.$result[0]->bagian_2.'</td>
                    <td border=0111 align=center style=bold>'.$result[0]->bagian_3.'</td>
                    <td border=0111 align=center style=bold>'.$result[0]->bagian_4.'</td>
                </tr>
            </table>';

    //set footer
    $p->setType("sal_trans7.1"); 
    $p->setFooter($txt2);  
    $p->setHeader($txt,$_isW);
    $p->SetMargins(5,16,5,65);
    $p->AddPage('P');
    $p->setfont('times','',20);
    $p->text(2,"",2,'C');
}
    
    $html = '<table width="100%">                           
            <tr>
                <td border=0 size=9 width=25>No. Transaksi</td>
                <td border=0 size=9 align=rigth width=2>:</td>
                <td border=0 size=9 width=80>'.$result[0]->no_transaksi.'</td>
                <td border=0 size=9 width=35>No. DO</td>
                <td border=0 size=9 align=rigth width=2>:</td>
                <td border=0 size=9>'.$result[0]->no_do.'</td>
            </tr>
            <tr>
                <td height=3 border=0 size=9>Tgl. Transaksi</td>
                <td border=0 size=9 align=rigth>:</td>
                <td border=0 size=9 width=80>'.date('d/m/Y',strtotime($result[0]->tgl_trans)).'</td>
                <td border=0 size=9>Kode Transportir</td>
                <td border=0 size=9 align=rigth width=2>:</td>
                <td border=0 size=9>'.$result[0]->k_transp.'</td>
            </tr>
            <tr>
                <td height=3 border=0 size=9>Keterangan</td>
                <td border=0 size=9 align=rigth>:</td>
                <td border=0 size=9 width=80>'.$result[0]->keterangan.'</td>
                <td border=0 size=9>Nama Transportir</td>
                <td border=0 size=9 align=rigth width=2>:</td>
                <td border=0 size=9>'.$result[0]->n_transp.'</td>
            </tr>
            <tr>
                <td colspan=2 border=0 size=9 height=8></td>
            </tr>';
    $html .= '</table>';        
    $html .='<table width=100% border=1 >
                <tr repeat>
                    <td align="center" width=9 size=9 bgcolor=#86decf  valign=middle><b>NO.</b></td>
                    <td align="left"   size=9 bgcolor=#86decf valign=middle><b>NOMOR SURAT JALAN</b></td>        
                    <td align="center" size=9 bgcolor=#86decf width=25 valign=middle><b>PLAT NO.  </b></td>
                    <td align="right"  size=9 bgcolor=#86decf width=30 valign=middle><b>BERAT  </b></td>
                    <td align="right"  size=9 bgcolor=#86decf width=25 valign=middle><b>HARGA  </b></td>
                    <td align="right"  size=9 bgcolor=#86decf width=40 valign=middle><b>SUBTOTAL  </b></td>
                </tr>';
    $i=1;
    $sbtotal=0;
    $total=0;
    $tot_berat=0;
    foreach ($result as $row) {
        $sbtotal = $row->berat * $row->harga;
        $total += $sbtotal;
        $tot_berat += $row->berat;
        $html .="<tr>
                    <td border=1 size=8 align=center valign=middle> ".$i."</td>
                    <td border=1 size=8 align=left   valign=top> ".$row->no_sj."</td>
                    <td border=1 size=8 align=center valign=middle> ".$row->plat_no."</td>
                    <td border=1 size=8 align=right  valign=middle> ".number_format($row->berat, 2, ",", ".")."</td>
                    <td border=1 size=8 align=right  valign=middle> ".number_format($row->harga, 0, ",", ".")."</td>
                    <td border=1 size=8 align=right  valign=middle> ".number_format($sbtotal, 0, ",", ".")."</td>
                </tr>";
                $i++;
    }
    $tot_plus_ppn = $total+$result[0]->ppn;
    $tot_pph = 0.04 * $tot_plus_ppn;
    $persen_pph = '(4%)';
    if($result[0]->status_npwp == '1') {
        $tot_pph = 0.02 * $tot_plus_ppn;
        $persen_pph = '2%';
    }
    $gtotal = $total+$row->ppn-$tot_pph;
    $html .="<tr>
                <td border=1 size=8 align=right colspan=3 align=right style=bold valign=middle>TOTAL</td>
                <td border=1 size=8 align=right valign=middle> ".number_format($tot_berat,2,',','.')."</td>
                <td border=1 size=8 align=right valign=middle bgcolor=#808080></td>
                <td border=1 size=8 align=right valign=middle> ".number_format($total,0,',','.')."</td>
             </tr>
             <tr>
                <td border=0 size=8 align=right colspan=4 align=right style=bold valign=middle> </td>
                <td border=0100 size=8 align=right valign=middle style=bold> PPN (10%)</td>
                <td border=1 size=8 align=right valign=middle> ".number_format($result[0]->ppn,0,',','.')."</td>
             </tr>
             <tr>
                <td border=0 size=8 align=right colspan=3 align=right style=bold valign=middle> </td>
                <td border=0100 size=8 align=right valign=middle colspan=2 style=bold> TOTAL BAYAR + PPN</td>
                <td border=1 size=8 align=right valign=middle> ".number_format($tot_plus_ppn,0,',','.')."</td>
             </tr>
             <tr>
                <td border=0 size=8 align=right colspan=3 align=right style=bold valign=middle> </td>
                <td border=0100 size=8 align=right valign=middle colspan=2 style=bold> POT. PPH ".$persen_pph."</td>
                <td border=1 size=8 align=right valign=middle> ".number_format($tot_pph,0,',','.')."</td>
             </tr>
             <tr>
                <td border=0 size=8 align=right colspan=4 align=right style=bold valign=middle> </td>
                <td border=0100 size=8 align=right valign=middle style=bold> GRAND TOTAL</td>
                <td border=1 size=8 align=right valign=middle> ".number_format($gtotal,0,',','.')."</td>
             </tr>";

    $html .= '</table>';         
if ($export == 'excel'){
    $html = str_replace('width=', '.', $html);
    echo $html;
} else {
    $p->htmltable($html);
    $date =  date('H:i');
    if($print == 'print'){
        $p->output('Laporan Pembayaran Transportir'.$date.'.pdf','D');
    }else{
        $p->output('Laporan Pembayaran Transportir'.$date.'.pdf','I');
    }
}
?>