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

    //set footer
    $p->setType("sal_trans7.3"); 
    $p->setFooter($txt2);  
    $p->setHeader($txt,$_isW);
    $p->SetMargins(5,16,5,25);
    $p->AddPage('L');
    $p->setfont('times','',20);
    $p->text(2,"",2,'C');
}
       
    $html .='<table width=100% border=1 >
                <tr repeat>
                    <td align="center" size=10 bgcolor=#86decf style=bold width=9  valign=middle rowspan=2>No.</td>
                    <td align="center" size=10 bgcolor=#86decf style=bold width=50 valign=middle>No. Transaksi</td>        
                    <td align="center" size=10 bgcolor=#86decf style=bold width=50 valign=middle>No. DO</td>
                    <td align="center" size=10 bgcolor=#86decf style=bold width=35 valign=middle>Tgl. Transaksi</td>
                    <td align="center" size=10 bgcolor=#86decf style=bold width=70 valign=middle colspan=2>Transportir</td>
                </tr>
                <tr repeat>
                    <td align="center" size=10 bgcolor=#86decf valign=middle>No. Surat Jalan</td>        
                    <td align="center" size=10 bgcolor=#86decf valign=middle>Plat Nomor</td>
                    <td align="right" size=10 bgcolor=#86decf valign=middle>Berat</td>
                    <td align="right" size=10 bgcolor=#86decf width=35 valign=middle>Harga</td>
                    <td align="right" size=10 bgcolor=#86decf width=35 valign=middle>Subtotal</td>
                </tr>';

    $i=0;            
    $arr0 = array();
    $gtotal =0;
    $gtotal_berat =0;
    foreach ($result as $row) {
        if (!in_array($row->no_transaksi, $arr0)) {
          $i++;  
          $no_trans_A = $row->no_transaksi;  
          $html .='<tr>
                    <td border=1 size=8 width=1 style=bold align=center>'.$i.'</td>
                    <td border=1 size=8 align=center style=bold>'.$row->no_transaksi.'</td>
                    <td border=1 size=8 align=center style=bold>'.$row->no_do.'</td>
                    <td border=1 size=8 align=center style=bold>'.date('d/m/Y',strtotime($row->tgl_trans)).'</td>
                    <td border=1 size=8 colspan=2 align=center style=bold>'.$row->n_transp.'</td>
                   </tr>';
                   $j=0;
                   $sbtotal=0;
                   $total=0;
                   $tot_berat=0;
                   foreach ($result as $row2) {
                       $no_trans_B = $row2->no_transaksi;  
                       if($no_trans_A == $no_trans_B) {
                            $j++;
                            $sbtotal = $row2->berat * $row2->harga;
                            $total += $sbtotal;
                            $tot_berat += $row2->berat;
                            $html .='<tr>
                                        <td border=1 size=8 width=1 align=right>'.$j.'</td>
                                        <td border=1 size=8 align=center>'.$row2->no_sj.'</td>
                                        <td border=1 size=8 align=center>'.$row2->plat_no.'</td>
                                        <td border=1 size=8 align=right>'.number_format($row2->berat,2,',','.').'</td>
                                        <td border=1 size=8 align=right>'.number_format($row2->harga,0,',','.').'</td>
                                        <td border=1 size=8 align=right>'.number_format($sbtotal,0,',','.').'</td>
                                     </tr>';
                       }
                   }
            $gtotal += $total;
            $gtotal_berat += $tot_berat;       
            $html .="<tr>
                        <td border=1 size=8 align=right colspan=3 align=right style=bold valign=middle>TOTAL</td>
                        <td border=1 size=8 align=right valign=middle style=bold> ".number_format($tot_berat,2,',','.')."</td>
                        <td border=1 size=8 align=right valign=middle style=bold bgcolor=#808080></td>
                        <td border=1 size=8 align=right valign=middle style=bold> ".number_format($total,0,',','.')."</td>
                     </tr>";       

        }
        array_push($arr0, $row->no_transaksi);
    }

    $html .="<tr>
                <td border=1 size=9 align=right colspan=3 align=right style=bold valign=middle>GRAND TOTAL</td>
                <td border=1 size=9 align=right valign=middle style=bold> ".number_format($gtotal_berat,2,',','.')."</td>
                <td border=1 size=9 align=right valign=middle style=bold bgcolor=#808080></td>
                <td border=1 size=9 align=right valign=middle style=bold> ".number_format($gtotal,0,',','.')."</td>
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