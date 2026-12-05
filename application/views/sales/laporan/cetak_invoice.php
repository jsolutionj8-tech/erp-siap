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

$_isW = 0;
if(isset($is_w)) {
    $_isW = $is_w;
}
//set header
$txt = '<table width="100%" align=center>
            <tr>
                <td colspan=5 align=center  size=26 border=0>'.$judul.'</td>
            <tr>
            <tr>
                <td colspan=5 align=center  size=11 border=0>'.$site_fullname['nama_pt'].'</td>
            <tr>
        </table>';

        $approved1='';

        if(trim($firstlevel[0]->id_approval1) != '' ){
            $this->tool_model->create_approved($firstlevel[0]->id_approval1,'Tgl:'.$firstlevel[0]->tgl_approval1);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved1 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }

//set footer

$p->setType("sal_trans4.1"); 
$p->setFooter("hide");   
$p->setHeader($txt,$_isW);
$p->SetMargins(5,12,8,15);
$p->AddPage('P');
$p->setfont('times','',20);
$p->text(2,"",2,'C');


//set table heading
$html = '
    <table width="100%"  >                           
        <tr  >
            <td border=0 size=9 width=20 >No. Invoice</td>
            <td border=0 size=9 align=right width=2>:</td>
            <td border=0 size=9 width=90>'.$firstlevel[0]->no_inv.'</td>
            <td border=0 size=9 width=20 >Pelanggan</td>
            <td border=0 size=9 align=right width=2>:</td>
            <td border=0 size=9 >'.$firstlevel[0]->nama_suplier.'</td>
        </tr>
        <tr  >
            <td border=0 size=9>Tgl. Invoice</td>
            <td border=0 size=9 align=right>:</td>
            <td border=0 size=9>'.$firstlevel[0]->tgl_inv.'</td>
            <td border=0 size=9 rowspan=2>Alamat</td>
            <td border=0 size=9 align=right rowspan=2>:</td>
            <td border=0 size=9 rowspan=2>'.strtoupper($firstlevel[0]->alamat_1).strtoupper($firstlevel[0]->alamat_2).'</td>
        </tr>
        <tr >
            <td border=0 size=9  >Keterangan</td>
            <td border=0 size=9 align=right>:</td>
            <td border=0 size=9 >'.$firstlevel[0]->keterangan.'</td>
        </tr>
        <tr><td colspan=6 height=5></td></tr>
        ';
$html .= '
    <table width="100%"  >                           
        <tr repeat >
            <td height=9 border=1 valign=middle align=center bgcolor="#86decf" size=9 width=2 rowspan=2>No.</td>
            <td border=1 valign=middle align=center bgcolor="#86decf" size=9 width=30 colspan=2>Surat Jalan</td>
            <td border=1 valign=middle align=center bgcolor="#86decf" size=9 width=20 colspan=2>Tanda Terima</td>
            <td border=1  valign=middle align=center bgcolor="#86decf" align=center size=9  width=20>Kuantitas</td>
            <td valign=middle align=center border=1 bgcolor="#86decf" size=9  width=20>Harga/Kg </td>
            <td align=center border=1 bgcolor="#86decf" valign="middle" size=9 rowspan=2>Jumlah</td>
        </tr>
        <tr repeat >
           
            <td border=1 valign=middle align=center bgcolor="#86decf" size=9 >no.</td>
            <td border=1 valign=middle align=center bgcolor="#86decf" size=9  width=20  >Tanggal</td>
            <td border=1  valign=middle align=center bgcolor="#86decf" align=center size=9 width=40 >No</td>
            <td valign=middle align=center border=1 bgcolor="#86decf" size=9 >Tanggal </td>
            <td align=center border=1 bgcolor="#86decf" valign="middle" size=9  >(Kg)</td>
            <td align=center border=1 bgcolor="#86decf" valign="middle" size=9  >(Rp)</td>
        </tr>
        ';
$i=1;
$total = 0;
$total_qty = 0;
$dpp = 0;
foreach ($secondlevel as $row) {
    $total += $row->total_harga;
    $total_qty += $row->bersih;
    $html .="<tr>
                <td border=1 size=7 align=right height=7 valign=middle> ".$i."</td>
                <td border=1 size=7 align=center valign=middle> ".$row->no_sj."</td>
                <td border=1 size=7 align=center valign=middle> ".$row->tgl_sj."</td>
                <td border=1 size=7> </td>
                <td border=1 size=7 align=center valign=middle> ".$row->tgl_inv."</td>
                <td border=1 align=right size=7 valign=middle> ".number_format($row->bersih, 2, ",", ".")."</td>
                <td border=1 align=right size=7 valign=middle> ".number_format($row->harga, 2, ",", ".")."</td>
                <td border=1 align=right size=7 valign=middle width=40> ".number_format($row->total_harga, 2, ",", ".")."</td>
            </tr>";
            $i++;
}
$uang_muka = $firstlevel[0]->uang_muka;
$pot = $firstlevel[0]->potongan_harga;
$peny = $firstlevel[0]->penyesuaian_harga;
$dpp = $total - $uang_muka - $pot + $peny;
$ppn = $dpp * 0.1;
$keterangan_ppn = '';
$grandtotal = ($dpp + $ppn)-$pot;
if($firstlevel[0]->status_ppn == '2') {
    $grandtotal = $dpp + 0;
    $keterangan_ppn = 'yg tdk dipungut';
}
$tanggal = date ("j",strtotime($firstlevel[0]->tgl_transaksi));
//Array Bulan
$array_bulan = array(1=>"Januari","Februari","Maret", "April", "Mei", "Juni","Juli","Agustus","September","Oktober", "November","Desember");
$bulan = $array_bulan[date("n",strtotime($firstlevel[0]->tgl_transaksi))];
//Format Tahun
$tahun = date("Y",strtotime($firstlevel[0]->tgl_transaksi));
//Menampilkan hari dan tanggal
$today =  $tanggal ." ". $bulan ." ". $tahun;
$html .="<tr height=7>
            <td border=1000 size=7 align=right height=5 colspan=5 align=right valign=middle>Total Kuantitas</td>
            <td border=1010 size=7 align=right valign=middle> ".number_format($total_qty,2,',','.')."</td> 
            <td border=1100 size=7 align=right valign=middle> Subtotal</td>
            <td border=1100 size=7 align=right valign=middle> ".number_format($total,0,',','.')."</td> 
        </tr>
        <tr>
            <td border=0000 size=7 align=right height=5 colspan=5 align=left style=bold valign=middle>&nbsp;</td>
            <td border=0100 size=7 align=right colspan=2 valign=middle> Pot. Harga</td>
            <td border=0100 size=7 align=right valign=middle>".number_format($pot,0,',','.')."</td>
           
        </tr>
        <tr>
            <td border=0000 size=7 align=right height=5 colspan=5 align=left style=bold valign=middle>&nbsp;</td>
            <td border=0100 size=7 align=right colspan=2 valign=middle> Peny. Harga</td>
            <td border=0100 size=7 align=right valign=middle>".number_format($peny,0,',','.')."</td>
           
        </tr>
        <tr>
            <td border=0000 size=7 align=right height=5 colspan=5 align=left style=bold valign=middle>&nbsp; </td>
            <td border=0100 size=7 align=right colspan=2 valign=middle> Uang Muka</td>
            <td border=0110 size=7 align=right valign=middle>".number_format($uang_muka,0,',','.')."</td> 
           
        </tr>
        <tr>
            <td border=0000 size=7 align=right height=5 colspan=5 align=left style=bold valign=middle>&nbsp; </td>
            <td border=0100 size=7 align=right colspan=2 valign=middle> Dpp</td>
            <td border=0100 size=7 align=right valign=middle>".number_format($dpp,0,',','.')."</td>
           
        </tr>
        <tr>
            <td border=0000 size=7 align=right height=5 colspan=5 align=left style=bold valign=middle>&nbsp;</td>
            <td border=0100 size=7 align=right colspan=2 valign=middle> PPN ".$keterangan_ppn."</td>
            <td border=0110 size=7 align=right valign=middle>".number_format($ppn,0,',','.')."</td>
           
        </tr>
        <tr>
            <td border=0000 size=7 align=right height=7 colspan=5 align=left style=bold valign=middle>Terbilang :</td>
            <td border=0100 size=7 align=right colspan=2 valign=middle style=bold> TOTAL</td>
            <td border=0110 size=7 align=right valign=middle>".number_format($grandtotal,0,',','.')."</td>
           
        </tr>
        <tr>
            <td border=0000 size=7 align=right height=7 style=bold colspan=8 align=left  valign=middle>".strtoupper($this->tool_model->to_text($grandtotal))." RUPIAH </td>
        </tr>
        <tr>
            <td border=0000 size=7 align=right height=17 style=bold colspan=8 align=left  valign=middle></td>
        </tr>
        <tr>
            <td border=0000 size=7 align=right height=7 style=bold colspan=6 align=left  valign=middle>Keterangan penting: </td>
            <td border=0000 size=7 align=right height=7 colspan=2 align=center  valign=middle>Jakarta, ".$today."</td>
        </tr>
        <tr>
            <td border=0000 size=7 align=right height=7 colspan=6 align=left  valign=middle>Bank Rakyat Indonesia KCP Mal Taman Anggrek Jakarta</td>
            <td border=0000 size=7 align=right height=7 rowspan=3 colspan=2 align=left  valign=middle>".$approved1."</td>
        </tr>
        <tr>
            <td border=0000 size=7 align=right height=7 colspan=8 align=left  valign=middle>a.n PT.Ciptamas Bumi Selaras</td>            
        </tr>
        <tr>
            <td border=0000 size=7 align=right height=18 colspan=6 align=left  valign=top>No. Rekening 0505.01.000204.30.9</td>            
        </tr>
        <tr>
            <td border=0000 size=7 align=right  colspan=6 align=left  valign=top></td>
            <td border=0010 size=7 align=center  colspan=2  valign=middle>".$firstlevel[0]->nama1."</td>            
        </tr><tr>
            <td border=0000 size=7 align=right  colspan=6 align=left  valign=top></td>
            <td border=0000 size=7 align=center  colspan=2  valign=middle>".$firstlevel[0]->bagian_1."</td>            
        </tr>";
$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan Invoice'.$date.'.pdf','D');
}else{
$p->output('Laporan Invoice'.$date.'.pdf','I');
}

?>