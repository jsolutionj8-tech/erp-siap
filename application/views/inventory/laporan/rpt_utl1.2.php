<?php 
ini_set('memory_limit', '-1');
ini_set('max_execution_time', 0);
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION
if ($export == 'excel'){
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=laporan Permohonan Pengeluaran.xls");
}else{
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
                <td colspan=3 align=left >Periode Saldo Awal :'.$tgl_opname.'</td>
                <td colspan=7 align=left >Periode Transaksi: '.$periode_awal.'     s/d     '.$periode_akhir.'</td>
             </tr>                   

        </table>';
//set footer
$p->setType("inv_utl1.2"); 
$p->setFooter("");   
$p->setHeader($txt);
$p->SetMargins(5,12,5,15);
$p->AddPage('L');
$p->setfont('times','',10);
$p->text(2,"",2,'C');

}
//set table heading
$html = '
    <table width="100%"  >                           
        <tr repeat >
            <td height=9 border=1 valign=middle align=center bgcolor="#86decf" size=7 width=2 rowspan=2>No.</td>
            <td border=1 valign=middle align=center bgcolor="#86decf" size=7 width=20 rowspan=2>Kode</td>
            <td border=1 valign=middle align=center bgcolor="#86decf" size=7 width=55 rowspan=2>Nama Barang</td>
            <td border=1  valign=middle align=center bgcolor="#86decf" align=center size=7 width=20 rowspan=2>Satuan</td>
            <td valign=middle align=center border=1 bgcolor="#86decf" size=7 rowspan=2>Harga </td>
            <td align=center border=1 bgcolor="#86decf" valign="middle" size=7 colspan=4>Jumlah Stok</td>
            <td align=center border=1 bgcolor="#86decf" valign="middle" size=7 colspan=4>Harga Stok</td>
        </tr>
        <tr repeat >
            <td align=center border=1 bgcolor="#86decf" valign="middle" size=7 >S.Awal</td>
            <td align=center border=1 bgcolor="#86decf" valign="middle" size=7 >Masuk</td>
            <td align=center border=1 bgcolor="#86decf" valign="middle" size=7 >Keluar</td>
            <td align=center border=1 bgcolor="#86decf" valign="middle" size=7 >S.Akhir</td>
             <td align=center border=1 bgcolor="#86decf" valign="middle" size=7 >S.Awal</td>
            <td align=center border=1 bgcolor="#86decf" valign="middle" size=7 >Masuk</td>
            <td align=center border=1 bgcolor="#86decf" valign="middle" size=7 >Keluar</td>
            <td align=center border=1 bgcolor="#86decf" valign="middle" size=7 >S.Akhir</td>
        </tr>
        ';
$i=1;
$total=0;
foreach ($firstlevel as $row){
    $jenisFirst = $row->kode_jenis;
    $kodePtFirst = $row->kode_pt;
    $html .="<tr>
                <td border=1 size=7 align=right valign=middle height=8 style=bold>".$i."</td>
                <td border=1 align=left size=7 valign=middle colspan=13 style=bold>".$row->nama_jenis."</td>
            </tr>";
    $i++;  
    $j=1;
    $totalHargaSo=0;
    $totalHargaTtg=0;
    $totalHargaSkb=0;
    $totalSaldoJenis = 0;
    foreach ($secondlevel as $row2){
        $jenisSecond = $row2->kode_jenis;
        $kodePtSecond = $row2->kode_pt;
        $a= trim($jenisSecond) == trim($jenisFirst);
        $b = trim($kodePtFirst) == trim($kodePtSecond);
        if ($a && $b){
            $saldo_stok = $row2->jumlah_so + $row2->jumlah_ttg -$row2->jumlah_skb;
            $harga_so = $row2->jumlah_so * $row2->harga_so;
            $harga_ttg = $row2->jumlah_ttg * $row2->harga_so;
            $harga_skb = $row2->jumlah_skb * $row2->harga_so;
            $saldo_harga = $harga_so + $harga_ttg - $harga_skb;
            $totalHargaSo +=$harga_so;
            $totalHargaTtg +=$harga_skb;
            $totalHargaSkb +=$harga_skb;
            $totalSaldoJenis +=$saldo_harga; 
            $html .="<tr>
                        <td border=1 size=7 align=right valign=middle height=8 >".$j."</td>
                        <td border=1 align=center size=7 valign=middle >".$row2->kode_barcode."</td>
                        <td border=1 align=left size=7 valign=middle >".$row2->nama_barang."</td>
                        <td border=1 align=left size=7 valign=middle >".$row2->satuan."</td>
                        <td border=1 align=right size=7 valign=middle >".number_format($row2->harga_so, 0, ",", ".")."</td>
                        <td border=1 align=right size=7 valign=middle >".number_format($row2->jumlah_so, 2, ",", ".")."</td>
                        <td border=1 align=right size=7 valign=middle >".number_format($row2->jumlah_ttg, 2, ",", ".")."</td>
                        <td border=1 align=right size=7 valign=middle >".number_format($row2->jumlah_skb, 2, ",", ".")."</td>
                        <td border=1 align=right size=7 valign=middle >".number_format($saldo_stok, 2, ",", ".")."</td>
                        <td border=1 align=right size=7 valign=middle >".number_format($harga_so, 0, ",", ".")."</td>
                        <td border=1 align=right size=7 valign=middle >".number_format($harga_ttg, 0, ",", ".")."</td>
                        <td border=1 align=right size=7 valign=middle >".number_format($harga_skb, 0, ",", ".")."</td>
                        <td border=1 align=right size=7 valign=middle >".number_format($saldo_harga, 0, ",", ".")."</td>
                    </tr>";
                    $j++;
        }
         
    }     
    $html .="<tr>
                <td border=1 size=7 align=right colspan=9 style=bold valign=middle height=7>TOTAL ".$row->nama_jenis."</td>
                <td border=1 align=right size=7 style=bold valign=middle>".number_format($totalHargaSo, 0, ",", ".")."</td>
                <td border=1 align=right size=7 style=bold valign=middle>".number_format($totalHargaTtg, 0, ",", ".")."</td>
                <td border=1 align=right size=7 style=bold valign=middle>".number_format($totalHargaSkb, 0, ",", ".")."</td>
                <td border=1 align=right size=7 style=bold valign=middle>".number_format($totalSaldoJenis, 0, ",", ".")."</td>
            </tr>"; 
}


 if ($export == 'excel'){
    $html .='</table>';
    $html = str_replace('width=', '.', $html);
    echo $html;
}else{
    $p->htmltable($html);
    $date =  date('H:i');
    if($print == 'print'){
        $p->output('Laporan SPB Ringkas'.$date.'.pdf','D');
    }else{
        $p->output('Laporan SPB Ringkas'.$date.'.pdf','I');
    }
} 

?>