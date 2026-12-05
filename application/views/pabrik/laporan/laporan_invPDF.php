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

//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
$judul = 'Rekap Pembayaran TBS';

##PARAM VALIDATION
$date =  date('d-m-Y');
global $txt;
$print ="";
$txt ='<table width=100% cellpadding=0 cellspacing=0>
        <tr>
    <td align=center size=21 border=0 height=3>'.$judul.'</td>

  </tr>
  <tr>
    <td align=center size=12 border=0 height=3>'.$no_inv.'</td>
  </tr>
  <tr>
    <td align=center size=8 border=0 height=3> Tgl Invoice : '.date('d/m/Y',strtotime($tanggal_invoice)).'</td>
  </tr>
  <tr>
    <td align=center size=8 border=0 height=3>'.$keterangan_invoice.'</td>
  </tr>
  <tr>
  </tr>
        </table>';

$p = new PDF();
$p->setHeader($txt);
$p->setFooter('');
//$p->SetMargins(5,12,5,75);
$p->SetMargins(5,12,5,75);
$p->AddPage('L');
$p->text(2,"",2,'C');
$p->setType('pbr_trans8.1');

$totA=0;
$totB=0;
//set table heading firman
$head_gt = 'Grand Total';
$atur_tr = '<tr>';
$atur_td = '';

if($no_adj != '') {
    $head_gt = 'TOTAL SBLM KOREKSI';
    $atur_tr = '';
    $atur_td = '<td align="right" size=7>&nbsp;</td>
                <td align="right" size=7>&nbsp;</td>
                <td align="right" size=7>&nbsp;</td>
                <td align="right" size=7>&nbsp;</td>
                <td align="right" size=7>&nbsp;</td>';
}

$html ='<table width="100%" border="1" cellspacing="0" cellpadding="0">
          <tr bgcolor="#86DECF" repeat>  
            <td align="center" valign="top" width=35px size=8>NAMA SUPLIER</td>
            <td align="right" valign="top" size=8>BERAT (Kg)</td>
            <td align="right" valign="top" size=8>HARGA DASAR (Rp)</td>
            <td align="right" valign="top" size=8>SUBSIDI (Rp)</td>
            <td align="right" valign="top" size=8>TOTAL (Rp)</td>
            <td align="right" valign="top" size=8>BONGKAR MUAT (Rp)</td>
            <td align="right" valign="top" size=8>PPH 22 (Rp)</td>
            <td align="right" valign="top" size=8>'.$head_gt.' (Rp)</td>';
$html .= $atur_tr;

if($no_adj != '') {
  $html .= '<td align="right" valign="top" size=8>TOTAL KOREKSI (Rp)</td>
            <td align="right" valign="top" size=8>BONGKAR MUAT KOREKSI (Rp)</td>
            <td align="right" valign="top" size=8>PPH 22 KOREKSI (Rp)</td>
            <td align="right" valign="top" size=8>TOTAL BAYAR KOREKSI (Rp)</td>
            <td align="right" valign="top" size=8>GRAND TOTAL (Rp)</td></tr>';
}

$i=0;
$tot_tonase=0;$tot_rupiah=0;$tot_instansif=0;$tot_subsidi=0;$tot_pph=0;$grand_total=0;$tot_per_suplier=0;
$tot_per_suplier_adj=0;$tot_bongkar_muat_adj=0;$tot_pph_adj=0;$grand_total_adj=0;$grand_total_all=0;$gt_all=0;
foreach ($rekap as $row) {
  $i++;

    $sub_total= round($row->harga + $row->subsidi);
    $total = $sub_total - round($row->bongkar_muat);
    $pph = round($row->pph);

    $gtotal = round($total - $pph);

    $tot_tonase  += $row->tonase;
    $tot_rupiah  += $row->harga;;
    $tot_subsidi += $row->subsidi;
    $tot_per_suplier += round($sub_total);
    $tot_bongkar_muat += round($row->bongkar_muat);
    $tot_pph += round($pph);
    $grand_total += $gtotal;
    //koreksi
  
    $tot_bongkar_muat_adj += $row->total_adj_bmuat;
    $tot_pph_adj += $row->total_adj_pph;

    $adj_bayar =  $row->total_adj_bayar - $sub_total;
    $tot_per_suplier_adj += $adj_bayar;

    $gt_adj =  $adj_bayar -  $row->total_adj_bmuat - $row->total_adj_pph;
    $gt_all = round($gtotal+$gt_adj);
    $grand_total_all += $gt_all;

    $grand_total_adj +=$gt_adj;
    $html .='<tr>
                <td size=7>'.'Supplier : '.$row->nama_suplier.'<br>'.
                             'Pembayaran TBS periode '.($date1 == $date2 ? $date1 : $date1.' s/d '.$date2).'<br>'.
                             'Atas Nama : '.$row->nama_rek.'<br>'.
                             'No Rekening : '.$row->no_rek.'<br>'.
                             'Harga Satuan : @ Rp.'.number_format($row->harga_satuan, 0 ,",", ".").'<br>'.
                             'Subsidi : @ Rp.'.number_format($row->subsidi_satuan, 0 ,",", ".").'

                </td>
                <td size=7 valign="top" align="right">'.number_format($row->tonase, 2 ,",", ".").'</td>
                <td size=7 valign="top" align="right">'.number_format($row->harga, 0 ,",", ".").'</td>
                <td size=7 valign="top" align="right">'.number_format($row->subsidi, 0 ,",", ".").'</td>
                <td size=7 valign="top" style=bold align="right">'.number_format($sub_total, 0 ,",", ".").'</td>
                <td size=7 valign="top" align="right">'.number_format($row->bongkar_muat, 0 ,",", ".").'</td>
                <td size=7 valign="top" align="right">'.number_format($pph, 0 ,",", ".").'</td>
                <td size=7 valign="top" align="right">'.number_format($gtotal, 0 ,",", ".").'</td>';

    $html .= $atur_tr;
    if($no_adj != '') {
     $html .=  '<td size=7 valign="top" align="right">'.number_format($adj_bayar, 0 ,",", ".").'</td>
                <td size=7 valign="top" align="right">'.number_format($row->total_adj_bmuat, 0 ,",", ".").'</td>
                <td size=7 valign="top" align="right">'.number_format($row->total_adj_pph, 0 ,",", ".").'</td>
                <td size=7 valign="top" align="right">'.number_format($gt_adj, 0 ,",", ".").'</td>
                <td size=7 valign="top" style=bold align="right">'.number_format($gt_all, 0 ,",", ".").'</td>
              </tr>';
    }

}

$html .='<tr>
          <td align="left" size=7>TOTAL</td>
          <td align="right" size=7>'.number_format($tot_tonase, 0 ,",", ".").'</td>
          <td align="right" size=7>'.number_format($tot_rupiah, 0 ,",", ".").'</td>
          <td align="right" size=7>'.number_format($tot_subsidi, 0 ,",", ".").'</td>
          <td style=bold size=7 align="right">'.number_format($tot_per_suplier, 0 ,",", ".").'</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          '.$atur_td.'
        </tr>
        <tr>
          <td align="left" size=7>BONGKAR MUAT</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td style=bold align="right" size=7>'.number_format($tot_bongkar_muat, 0 ,",", ".").'</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          '.$atur_td.'
        </tr>
        <tr>
          <td align="left" size=7>PPH 22</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td style=bold align="right" size=7>'.number_format($tot_pph, 0 ,",", ".").'</td>
          <td align="right" size=7>&nbsp;</td>
          '.$atur_td.'
        </tr>
        <tr>
          <td style=bold align="left" size=7>'.$head_gt.'</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td style=bold align="right" size=7>'.number_format($grand_total, 0 ,",", ".").'</td>
          '.$atur_td.'
        </tr>';
if($no_adj != '') {
$html .='<tr>
          <td align="left" size=7>TOTAL KOREKSI</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7 align=right>'.number_format($tot_per_suplier_adj, 0 ,",", ".").'</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
        </tr>
        <tr>
          <td align="left" size=7>BONGKAR MUAT KOREKSI</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>'.number_format($tot_bongkar_muat_adj, 0 ,",", ".").'</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
        </tr>
        <tr>
          <td align="left" size=7>PPH 22 KOREKSI</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>'.number_format($tot_pph_adj, 0 ,",", ".").'</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
        </tr>
        <tr>
          <td style=bold align="left" size=7>TOTAL BAYAR KOREKSI</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td style=bold align="right" size=7>'.number_format($grand_total_adj, 0 ,",", ".").'</td>
          <td align="right" size=7>&nbsp;</td>
        </tr>
        <tr>
          <td style=bold align="left" size=7>GRAND TOTAL Total</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td align="right" size=7>&nbsp;</td>
          <td style=bold align="right" size=7>'.number_format($grand_total_all, 0 ,",", ".").'</td>
        </tr>';
}

$html .= '</table>';

$p->htmltable($html);

$judul = 'Detail Pembayaran TBS';

$txt = '<table width="100%" align=center>
            <tr>
                <td colspan=5 align=center  size=26 border=0>'.$judul.'</td>
            <tr>
            <tr>
                <td colspan=5 align=center  size=11 border=0>'.trim($firstlevel[0]->nama_pt).'</td>
            <tr>
        </table>';

foreach ($firstlevel as $heading) {
    $html = '
    <table width="100%"  >                           
        <tr>
            <td height=3 border=0 size=9 width=20 >No. Invoice</td>
            <td border=0 size=9 width=150>: '.$heading->no_inv.'</td>
            <td height=3 border=0 size=9 width=25 >Suplier</td>
            <td border=0 size=9 width=150>: '.$heading->nama_suplier.'</td>
        </tr>
        <tr>
            <td height=3 border=0 size=9>Tgl. Invoice</td>
            <td border=0 size=9 width=150>: '. date('d/m/Y', strtotime($heading->tgl_inv)).'</td>
            <td height=3 border=0 size=9>Atas Nama</td>
            <td border=0 size=9 width=150>: '.$heading->up.'</td>
        </tr>
        <tr>
            <td height=9 border=0 size=9 >Keterangan</td>
            <td border=0 size=9 width=150>: '.$heading->keterangan.'</td>
            <td height=3 border=0 size=9>No. Rekening</td>
            <td border=0 size=9 width=150>: '.$heading->no_rek.'</td>
        </tr></table>';
    $html .= '
    <table width="100%"  >                           
        <tr repeat >
            <td height=8 border=1 valign=middle align=center bgcolor="#86decf" size=9 width=1 rowspan=2>No.</td>
            <td border=1 valign=middle align=center bgcolor="#86decf" size=8 width=9 rowspan=2>Tanggal Transaksi</td>
            <td border=1 valign=middle align=center bgcolor="#86decf" size=8 width=9 rowspan=2>No. Tiket</td>
            <td border=1 valign=middle align=center bgcolor="#86decf" size=8 width=11 rowspan=2>Jml Tandan</td>
            <td border=1 valign=middle align=center bgcolor="#86decf" size=8 width=11 colspan=3>Timbangan PKS</td>
            <td border=1 valign=middle align=center bgcolor="#86decf" size=8 width=11 rowspan=2>Pot</td>
            <td border=1 valign=middle align=center bgcolor="#86decf" size=8 width=11 rowspan=2>Total Berat</td>
            <td border=1 valign=middle align=center bgcolor="#86decf" size=8 width=11 rowspan=2>Harga Satuan</td>
            <td border=1 valign=middle align=center bgcolor="#86decf" size=8 width=11 rowspan=2>S. Ongkos Angkut</td>
            <td border=1 valign=middle align=center bgcolor="#86decf" size=8 width=11 rowspan=2>Total Harga</td>
            <td border=1 valign=middle align=center bgcolor="#86decf" size=8 width=11 rowspan=2>Total S.Ongkos Angkut</td>
            <td border=1 valign=middle align=center bgcolor="#86decf" size=8 width=11 rowspan=2>Jumlah Harga</td>
            <td border=1 valign=middle align=center bgcolor="#86decf" size=8 width=11 rowspan=2>Bongkar Muat</td>
            <td border=1 valign=middle align=center bgcolor="#86decf" size=8 width=11 rowspan=2>PPH 22</td>
            <td border=1 valign=middle align=center bgcolor="#86decf" size=8 width=11 rowspan=2>Grand Total</td>
        </tr>
        <tr repeat >           
            <td border=1 valign=middle align=center bgcolor="#86decf" size=8>Bruto</td>
            <td border=1 valign=middle align=center bgcolor="#86decf" size=8 width=12>Tarra</td>
            <td border=1 valign=middle align=center bgcolor="#86decf" size=8 width=12>Netto</td>
        </tr>
        ';
        $i=1;
        $total = 0;
        $tot_weight = 0;
        $bongkar_muat = 0;
        $tot_pph = 0;
        $gt_harga = 0;
        $gt_all = 0;
        foreach ($secondlevel as $row) {

            if($lokasi == 1) {
                if($row->no_inv == $heading->no_inv) {
                    $total += $row->subtotal;
                    $tot_weight += $row->total_weight;
                    $bongkar_muat += $row->bongkar_muat;
                    $tot_pph += $row->pph_22;
                    $gt_harga += $row->gt_harga;
                    $html .="<tr>
                                <td border=1 size=7 align=center height=7 valign=middle> ".$i."</td>
                                <td border=1 size=7 align=center height=7 valign=middle> ".date('d/m/Y', strtotime($row->tgl_trans))."</td>
                                <td border=1 size=7 align=center height=7 valign=middle> ".$row->notiket."</td>
                                <td border=1 size=7 align=right height=7 valign=middle> ".number_format($row->jml_tandan, 0, ",", ".")."</td>
                                <td border=1 size=7 align=right height=7 valign=middle> ".number_format($row->bruto, 0, ",", ".")."</td>
                                <td border=1 size=7 align=right height=7 valign=middle> ".number_format($row->tarra, 0, ",", ".")."</td>
                                <td border=1 size=7 align=right height=7 valign=middle> ".number_format($row->netto, 0, ",", ".")."</td>
                                <td border=1 size=7 align=right height=7 valign=middle> ".number_format($row->potongan, 2, ",", ".")."</td>
                                <td border=1 size=7 align=right height=7 valign=middle> ".number_format($row->total_weight, 2, ",", ".")."</td>
                                <td border=1 size=7 align=right height=7 valign=middle> ".number_format($row->harga_satuan, 0, ",", ".")."</td>
                                <td border=1 size=7 align=right height=7 valign=middle> ".number_format($row->subsidi_satuan, 0, ",", ".")."</td>
                                <td border=1 size=7 align=right height=7 valign=middle> ".number_format($row->total_harga, 0, ",", ".")."</td>
                                <td border=1 size=7 align=right height=7 valign=middle> ".number_format($row->harga_subsidi, 0, ",", ".")."</td>
                                <td border=1 size=7 align=right height=7 valign=middle> ".number_format($row->subtotal, 0, ",", ".")."</td>
                                <td border=1 size=7 align=right height=7 valign=middle> ".number_format($row->bongkar_muat, 0, ",", ".")."</td>
                                <td border=1 size=7 align=right height=7 valign=middle> ".number_format($row->pph_22, 0, ",", ".")."</td>
                                <td border=1 size=7 align=right height=7 valign=middle> ".number_format($row->gt_harga, 0, ",", ".")."</td>
                            </tr>";
                            $i++;
                }
            } else {
                if($row->kode_suplier == $heading->kode_suplier) {
                    $total += $row->subtotal;
                    $tot_weight += $row->total_weight;
                    $bongkar_muat += $row->bongkar_muat;
                    $tot_pph += $row->pph_22;
                    $gt_harga += $row->gt_harga;
                    $html .="<tr>
                                <td border=1 size=7 align=center height=7 valign=middle> ".$i."</td>
                                <td border=1 size=7 align=center height=7 valign=middle> ".date('d/m/Y', strtotime($row->tgl_trans))."</td>
                                <td border=1 size=7 align=center height=7 valign=middle> ".$row->notiket."</td>
                                <td border=1 size=7 align=right height=7 valign=middle> ".number_format($row->jml_tandan, 0, ",", ".")."</td>
                                <td border=1 size=7 align=right height=7 valign=middle> ".number_format($row->bruto, 0, ",", ".")."</td>
                                <td border=1 size=7 align=right height=7 valign=middle> ".number_format($row->tarra, 0, ",", ".")."</td>
                                <td border=1 size=7 align=right height=7 valign=middle> ".number_format($row->netto, 0, ",", ".")."</td>
                                <td border=1 size=7 align=right height=7 valign=middle> ".number_format($row->potongan, 2, ",", ".")."</td>
                                <td border=1 size=7 align=right height=7 valign=middle> ".number_format($row->total_weight, 2, ",", ".")."</td>
                                <td border=1 size=7 align=right height=7 valign=middle> ".number_format($row->harga_satuan, 0, ",", ".")."</td>
                                <td border=1 size=7 align=right height=7 valign=middle> ".number_format($row->subsidi_satuan, 0, ",", ".")."</td>
                                <td border=1 size=7 align=right height=7 valign=middle> ".number_format($row->total_harga, 0, ",", ".")."</td>
                                <td border=1 size=7 align=right height=7 valign=middle> ".number_format($row->harga_subsidi, 0, ",", ".")."</td>
                                <td border=1 size=7 align=right height=7 valign=middle> ".number_format($row->subtotal, 0, ",", ".")."</td>
                                <td border=1 size=7 align=right height=7 valign=middle> ".number_format($row->bongkar_muat, 0, ",", ".")."</td>
                                <td border=1 size=7 align=right height=7 valign=middle> ".number_format($row->pph_22, 0, ",", ".")."</td>
                                <td border=1 size=7 align=right height=7 valign=middle> ".number_format($row->gt_harga, 0, ",", ".")."</td>
                            </tr>";
                            $i++;
                }
            } 
        }

        $total = $total;
        $tot_pph = $tot_pph;
        $pot_bongkar_muat = $bongkar_muat;
        $grandtotal = $gt_harga;
        $gt_all = $grandtotal + $heading->grand_total; 
        $tanggal = date ("j");
        //Array Bulan
        $array_bulan = array(1=>"Januari","Februari","Maret", "April", "Mei", "Juni","Juli","Agustus","September","Oktober", "November","Desember");
        $bulan = $array_bulan[date("n")];
        //Format Tahun
        $tahun = date("Y");
        //Menampilkan hari dan tanggal
        $today =  $tanggal ." ". $bulan ." ". $tahun;
        $html .="<tr>
                    <td border=1000 size=8 align=right height=8 colspan=11 align=left style=bold valign=middle>&nbsp;</td>
                    <td border=1100 size=8 align=right colspan=5 valign=middle> Total pembelian TBS</td>
                    <td border=1111 size=7 align=right valign=middle> ".number_format($total,0,',','.')."</td>
                   
                </tr>
                <tr>
                    <td border=0000 size=8 align=right height=8 colspan=11 align=left style=bold valign=middle>&nbsp;</td>
                    <td border=0100 size=8 align=right colspan=5 valign=middle> Pot. PPh</td>
                    <td border=1111 size=7 align=right valign=middle>".number_format($tot_pph,0,',','.')."</td>
                </tr>
                <tr>
                    <td border=0000 size=8 align=right height=8 colspan=11 align=left style=bold valign=middle>&nbsp; </td>
                    <td border=0100 size=8 align=right colspan=5 valign=middle> Pot. Biaya Bongkar Muat &nbsp;</td>
                    <td border=1111 size=7 align=right valign=middle>".number_format($pot_bongkar_muat,0,',','.')."</td>
                </tr>
                <tr>
                    <td border=0000 size=8 align=right height=8 colspan=11 align=left style=bold valign=middle>".($no_adj != '' ? ' &nbsp;' : ' Terbilang' )."</td>
                    <td border=0100 size=8 align=right colspan=5 valign=middle>Total ".($no_adj != '' ? ' sebelum koreksi' : ' yang harus dibayar ' )."</td>
                    <td border=1111 size=7 align=right valign=middle>".number_format($grandtotal,0,',','.')."</td>
                   
                </tr>";
      if($no_adj != '') {          
      $html .= "<tr>
                    <td border=0000 size=8 align=right height=8 colspan=11 align=left style=bold valign=middle>&nbsp; </td>
                    <td border=0100 size=8 align=right colspan=5 valign=middle>Total koreksi</td>
                    <td border=1111 size=7 align=right valign=middle>".number_format($heading->grand_total,0,',','.')."</td>
                </tr>
                <tr>
                    <td border=0000 size=8 align=right height=8 colspan=11 align=left style=bold valign=middle>Terbilang </td>
                    <td border=0100 size=8 align=right colspan=5 valign=middle>Total yang harus dibayar</td>
                    <td border=1111 size=7 align=right valign=middle>".number_format($gt_all,0,',','.')."</td>                   
                </tr>";
      }

      $html .=  "<tr>
                    <td border=0000 size=8 align=right height=8 colspan=11 align=left style=bold valign=middle>".ucwords($this->tool_model->to_text(($no_adj != '' ? $gt_all : $grandtotal )))." Rupiah </td>
                    <td border=0000 size=8 align=right colspan=5 valign=middle style=bold>&nbsp;</td>
                    <td border=0000 size=8 align=right valign=middle>&nbsp;</td>
                   
                </tr>
                </table>";  
                //set table heading
        $approved1='';
        $approved2='';
        $approved3='';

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
            $this->tool_model->create_approved($firstlevel[0]->id_approval3,$firstlevel[0]->tgl_approval3);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved3 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }
        if(trim($firstlevel[0]->id_approval4) !=''){
            $this->tool_model->create_approved($firstlevel[0]->id_approval4,$firstlevel[0]->tgl_approval4);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved4 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }

        $txt2 = '<table width="100%" border=1>
                        <tr>
                            <td border=1 align=center  style=bold>Diketahui oleh</td>
                            <td border=1 align=center  style=bold>Diajukan oleh</td>
                            <td border=1 align=center  style=bold>Diperiksa Oleh</td>
                            <td border=1 align=center  style=bold>Dibuat Oleh</td>
                        </tr>
                        <tr>
                            <td border=1 height=30 align=center style=bold>'.$approved4.'</td>
                            <td border=1 height=30 align=center style=bold>'.$approved3.'</td>
                            <td border=1 height=30 align=center style=bold>'.$approved2.'</td>
                            <td border=1 height=30 align=center style=bold>'.$approved1.'</td>
                        </tr>
                        <tr>
                            <td border=1101 align=center style=bold>'.$firstlevel[0]->nama_setuju4.'</td>
                            <td border=1101 align=center style=bold>'.$firstlevel[0]->nama_setuju3.'</td>
                            <td border=1101 align=center style=bold>'.$firstlevel[0]->nama_setuju2.'</td>
                            <td border=1101 align=center style=bold>'.$firstlevel[0]->nama_setuju1.'</td>
                        </tr>
                        <tr>
                            <td border=0111 align=center style=bold>'.$firstlevel[0]->bagian_4.'</td>
                            <td border=0111 align=center style=bold>'.$firstlevel[0]->bagian_3.'</td>
                            <td border=0111 align=center style=bold>'.$firstlevel[0]->bagian_2.'</td>
                            <td border=0111 align=center style=bold>'.$firstlevel[0]->bagian_1.'</td>
                        </tr>
                    </table>'; 
        //set footer
        $p->setType("pbr_trans8.1"); 
        $p->setFooter($txt2);   
        $p->setHeader($txt);
        $p->SetMargins(5,12,5,75);
        $p->AddPage('L');
        $p->setfont('times','',10);
        $p->text(2,"",2,'C');  
        $p->htmltable($html);

}


$date =  date('H:i');
ob_end_clean();
if($print == 'print'){
$p->output('Laporan Invoice'.$date.'.pdf','D');
}else{
$p->output('Laporan Invoice'.$date.'.pdf','I');
}
?>