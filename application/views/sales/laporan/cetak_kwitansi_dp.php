<?php 
ini_set('memory_limit', '-1');
ini_set('max_execution_time', 0);
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
function Terbilang($x)
{
  $abil = array("", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas");
  if ($x < 12)
    return " " . $abil[$x];
  elseif ($x < 20)
    return Terbilang($x - 10) . "belas";
  elseif ($x < 100)
    return Terbilang($x / 10) . " puluh" . Terbilang($x % 10);
  elseif ($x < 200)
    return " seratus" . Terbilang($x - 100);
  elseif ($x < 1000)
    return Terbilang($x / 100) . " ratus" . Terbilang($x % 100);
  elseif ($x < 2000)
    return " seribu" . Terbilang($x - 1000);
  elseif ($x < 1000000)
    return Terbilang($x / 1000) . " ribu" . Terbilang($x % 1000);
  elseif ($x < 1000000000)
    return Terbilang($x / 1000000) . " juta" . Terbilang($x % 1000000);
  elseif ($x < 1000000000000)
    return Terbilang($x / 1000000000) . " milyar" . Terbilang($x % 1000000000);
  elseif ($x < 1000000000000000)
    return Terbilang($x / 1000000000000) . " trilyun" . Terbilang($x % 1000000000000);    
}
global $txt;
$print ="";
##PARAM VALIDATION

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
//set footer

        $approved1='';

        if(trim($result[0]->id_approval1) != '' ){
            $this->tool_model->create_approved($result[0]->id_approval1,'Tgl:'.$result[0]->tgl_approval1);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved1 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }

$p->setFooter("hide");   
$p->setHeader($txt);
$p->SetMargins(15,15,15,2);
$p->AddPage('P');
$p->setfont('times','',20);
$p->text(2,"",2,'C');

$dpp = $result[0]->uang_muka;
$ppn = 0.1 * $dpp;

$total = $dpp + $ppn;
if($result[0]->status_ppn == '2') {
    $total = $dpp + 0;
}

//set table heading
$html = '
    <table width="100%"  >                           
        <tr  >
            <td height=10 border=0 size=11 width=45 >No. Invoice</td>
            <td width=2 valign=top>:</td>
            <td border=0 size=11 width:140>'.$result[0]->no_inv.'</td>
            
        </tr>
        <tr  >
            <td height=10 border=0 size=11  >Telah terima dari</td>
            <td>:</td>
            <td border=0 size=11  >'.$result[0]->nama_suplier.'</td>
            
        </tr>
        <tr >
            <td height=10 border=0 size=11  >Uang sejumlah</td>
            <td>:</td>
            <td border=0 size=11 >'.Terbilang($total).' rupiah</td>

        </tr>
        <tr >
            <td height=10 border=0 size=11  >Untuk pembayaran</td>
            <td>:</td>
            <td border=0 size=11 >'.$result[0]->keterangan.'</td>
        </tr>
        ';
$p->htmltable($html);
$p->Ln(10);

$tanggal = date ('j',strtotime($result[0]->tgl_inv)); 

//Array Bulan
$array_bulan = array(1=>"Januari","Februari","Maret", "April", "Mei", "Juni","Juli","Agustus","September","Oktober", "November","Desember");
$bulan = $array_bulan[date('n',strtotime($result[0]->tgl_inv))];
//Format Tahun
$tahun = date('Y',strtotime($result[0]->tgl_inv));
//Menampilkan hari dan tanggal
$today =  $tanggal ." ". $bulan ." ". $tahun;
$html=' <table width="100%"  >                           
        <tr  >
            <td height=10 border=0 size=11 align=right width=10 ></td>
            <td border=1 size=11 width=60 align=center>Rp. '.number_format($total, 0, ",", ".").'</td>
            <td width=60></td>
            <td height=10 border=0 size=9 align=center valign=top>Jakarta, '.$today.'</td>
        </tr>
        <tr>
            <td border=0000 size=7 align=right height=28 colspan=3 align=left  valign=top></td>
            <td border=0 size=7  height=7  align=center  valign=middle>'.$approved1.'</td>            
        </tr>
        <tr>
            <td border=0000 size=7 align=right  colspan=3 align=left  valign=top></td>
            <td border=0010 size=7 align=center   valign=middle>'.$result[0]->nama1.'</td>            
        </tr><tr>
            <td border=0000 size=7 align=right  colspan=3 align=left  valign=top></td>
            <td border=0 size=7 align=center    valign=middle>'.$result[0]->bagian_1.'</td>            
        </tr>'; 
        
$p->htmltable($html);
$date =  date('H:i');
if($print == 'print'){
$p->output('Kwitansi'.$date.'.pdf','D');
}else{
$p->output('Kwitansi'.$date.'.pdf','I');
}
?>