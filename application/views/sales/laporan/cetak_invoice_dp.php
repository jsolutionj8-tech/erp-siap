<?php 
ini_set('memory_limit', '-1');
ini_set('max_execution_time', 0);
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
// Insert a dynamic image from a URL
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
        if(trim($result[0]->id_approval1) != '' ){
            $this->tool_model->create_approved($result[0]->id_approval1,'Tgl:'.$result[0]->tgl_approval1);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved1 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }

//set footer
$p->setType("sal_trans4.1"); 
$p->setFooter("hide");   
$p->setHeader($txt,$_isW);
$p->SetMargins(5,12,5,15);
$p->AddPage('P');
$p->setfont('times','',20);
$p->text(2,"",2,'C');


//set table heading
$html = '<table width="100%">                           
            <tr>
                <td height=3 border=0 size=9 width=30>No. Invoice</td>
                <td border=0 size=9 align=rigth width=2>:</td>
                <td border=0 size=9>'.$result[0]->no_inv.'</td>
            </tr>
            <tr>
                <td height=3 border=0 size=9>Tgl. Invoice</td>
                <td border=0 size=9 align=rigth>:</td>
                <td border=0 size=9 >'.date('d/m/Y',strtotime($result[0]->tgl_inv)).'</td>
            </tr>
            <tr>
                <td height=3 border=0 size=9>Pelanggan</td>
                <td border=0 size=9 align=rigth>:</td>
                <td border=0 size=9>'.$result[0]->nama_suplier.'</td>
            </tr>
            <tr>
                <td height=2 border=0 size=9></td>
                <td border=0 size=9 ></td>
                <td border=0 size=9>'.$result[0]->alamat_1.'</td>
            </tr>
            <tr>
                <td height=2 border=0 size=9></td>
                <td border=0 size=9></td>
                <td border=0 size=9>'.$result[0]->alamat_2.'</td>
            </tr>
            <tr>
                <td colspan=2 border=0 size=9 height=8></td>
            </tr>';


$html .= '<table width="100%">                           
            <tr repeat>
                <td border=1 valign=middle height=9 align=center bgcolor="#86decf" size=9 width=2 rowspan=2>No.</td>
                <td border=1 valign=middle align=center bgcolor="#86decf" size=9 width=90 rowspan=2>Keterangan</td>
                <td border=1100 valign=middle align=center bgcolor="#86decf" align=center size=9  width=30>Kuantitas</td>
                <td border=1100 valign=middle align=center bgcolor="#86decf" size=9  width=30>Harga/Kg </td>
                <td border=1100 valign=middle align=center bgcolor="#86decf" size=9 rowspan=2 width=40>Jumlah</td>
            </tr>
            <tr repeat>          
                <td align=center border=0100 bgcolor="#86decf" valign="middle" size=9  >(Kg)</td>
                <td align=center border=0100 bgcolor="#86decf" valign="middle" size=9 >(Rp)</td>
            </tr>';
$i=1;
foreach ($result as $row) {
    if($row->status_ppn == '1') {
        $kuan = $row->uang_muka / $row->satuan_harga;
        $jml = $kuan * $row->satuan_harga;
    } else {
        $kuan = $row->total_bayar / $row->satuan_harga;
        $jml = $kuan * $row->satuan_harga;
    }
    

    $html .="<tr>
                <td border=1 size=8 align=center height=7 valign=top> ".$i."</td>
                <td border=1 size=8 align=left valign=top width=90> ".$row->keterangan."</td>
                <td border=1 align=right size=8 valign=middle> ".number_format($kuan, 2, ",", ".")."</td>
                <td border=1 align=right size=8 valign=middle> ".number_format($row->satuan_harga, 0, ",", ".")."</td>
                <td border=1 align=right size=8 valign=middle width=40> ".number_format($jml, 0, ",", ".")."</td>

            </tr>";
            $i++;
}

$total  = $result[0]->uang_muka;
$ppn    = $result[0]->ppn;
$dpp    = $total;
$grandtotal = $dpp + $ppn;
$keterangan_ppn = 'yg dipungut';

if($result[0]->status_ppn == '2') {
    $grandtotal = $dpp + 0;
    $keterangan_ppn = 'yg tdk dipungut';
}
$tanggal = date ('j',strtotime($result[0]->tgl_inv));
//Array Bulan
$array_bulan = array(1=>"Januari","Februari","Maret", "April", "Mei", "Juni","Juli","Agustus","September","Oktober", "November","Desember");
$bulan = $array_bulan[date('n',strtotime($result[0]->tgl_inv))];
//Format Tahun
$tahun = date('Y',strtotime($result[0]->tgl_inv));
//Menampilkan hari dan tanggal
$today =  $tanggal ." ". $bulan ." ". $tahun;
$html .="<tr height=7>
            <td border=1000 size=8 align=right height=5 colspan=2 align=left style=bold valign=middle>&nbsp; </td>
            <td border=1100 size=8 align=right colspan=2 valign=middle> Subtotal</td>
            <td border=1100 size=8 align=right valign=middle> ".number_format($total,0,',','.')."</td>
           
        </tr>
        <tr>
            <td border=0000 size=8 align=right height=5 colspan=2 align=left style=bold valign=middle>&nbsp;</td>
            <td border=0100 size=8 align=right colspan=2 valign=middle> Discount</td>
            <td border=0110 size=8 align=right valign=middle> -</td>
           
        </tr>
        <tr>
            <td border=0000 size=8 align=right height=5 colspan=2 align=left style=bold valign=middle>&nbsp; </td>
            <td border=0100 size=8 align=right colspan=2 valign=middle> Dpp</td>
            <td border=0100 size=8 align=right valign=middle>".number_format($dpp,0,',','.')."</td>
           
        </tr>
        <tr>
            <td border=0000 size=8 align=right height=5 colspan=2 align=left style=bold valign=middle>&nbsp;</td>
            <td border=0100 size=8 align=right colspan=2 valign=middle> PPN ".$keterangan_ppn."</td>
            <td border=0110 size=8 align=right valign=middle>".number_format($ppn,0,',','.')."</td>
           
        </tr>
        <tr>
            <td border=0000 size=8 align=right height=7 colspan=2 align=left style=bold valign=middle>Terbilang :</td>
            <td border=0100 size=8 align=right colspan=2 valign=middle style=bold> TOTAL</td>
            <td border=0110 size=8 align=right valign=middle>".number_format($grandtotal,0,',','.')."</td>
           
        </tr>
        <tr>
            <td border=0000 size=8 align=right height=7 style=bold colspan=5 align=left  valign=middle>".strtoupper($this->tool_model->to_text($grandtotal))." RUPIAH </td>
        </tr>
        <tr>
            <td border=0000 size=8 align=right height=7 style=bold colspan=5 align=left  valign=middle></td>
        </tr>
        <tr>
            <td border=0000 size=8 align=right height=7 style=bold colspan=3 align=left  valign=middle>Keterangan penting: </td>
            <td border=0000 size=8 align=right height=7 colspan=2 align=center  valign=middle>Jakarta, ".$today."</td>
        </tr>
        <tr>
            <td border=0000 size=8 align=right height=7 colspan=3 align=left  valign=middle>Bank Rakyat Indonesia KC Mall Taman Anggrek</td>
            <td border=0000 size=8 align=right height=7 rowspan=3 colspan=2 align=left  valign=middle>".$approved1."</td>
        </tr>
        <tr>
            <td border=0000 size=8 align=right height=7 colspan=5 align=left  valign=middle>a.n PT.Ciptamas Bumi Selaras</td>            
        </tr>
        <tr>
            <td border=0000 size=8 align=right height=18 colspan=5 align=left  valign=top>No. Rekening 0505.01.000204.30.9</td>            
        </tr>
        <tr>
            <td border=0000 size=8 align=right  colspan=3 align=left  valign=top></td>
            <td border=0010 size=8 align=center colspan=2  valign=middle>".$result[0]->nama1."</td>            
        </tr><tr>
            <td border=0000 size=8 align=right  colspan=3 align=left  valign=top></td>
            <td border=0000 size=8 align=center  colspan=2  valign=middle>".$result[0]->bagian_1."</td>            
        </tr>";
$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan Invoice'.$date.'.pdf','D');
}else{
$p->output('Laporan Invoice'.$date.'.pdf','I');
}
?>