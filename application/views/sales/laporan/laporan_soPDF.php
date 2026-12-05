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
// Insert a dynamic image from a URL

//set header

//print_r($first_level);

function number_to_words($number) {
    $before_comma = trim(to_word($number));
    $after_comma = trim(comma($number));
    return ucwords($results = $before_comma.' koma '.$after_comma);
}

function to_word($number) {
    $words = "";
    $arr_number = array(
    "",
    "satu",
    "dua",
    "tiga",
    "empat",
    "lima",
    "enam",
    "tujuh",
    "delapan",
    "sembilan",
    "sepuluh",
    "sebelas");

    if($number<12) {
        $words = " ".$arr_number[$number];
    } else if($number<20) {
        $words = to_word($number-10)." belas";
    } else if($number<100) {
        $words = to_word($number/10)." puluh ".to_word($number%10);
    } else if($number<200) {
        $words = "seratus ".to_word($number-100);
    } else if($number<1000) {
        $words = to_word($number/100)." ratus ".to_word($number%100);
    } else if($number<2000) {
        $words = "seribu ".to_word($number-1000);
    } else if($number<1000000) {
        $words = to_word($number/1000)." ribu ".to_word($number%1000);
    } else if($number<1000000000) {
        $words = to_word($number/1000000)." juta ".to_word($number%1000000);
    } else {
        $words = "undefined";
    }
    return $words;
}

function comma($number) {
    $after_comma = stristr($number,',');
    $arr_number = array(
    "nol",
    "satu",
    "dua",
    "tiga",
    "empat",
    "lima",
    "enam",
    "tujuh",
    "delapan",
    "sembilan");

    $results = "";
    $length = strlen($after_comma);
    $i = 1;
    while($i<$length) {
        $get = substr($after_comma,$i,1);
        $results .= " ".$arr_number[$get];
        $i++;
    }
    return $results;
}

function to_text($number){ 
    if (!is_numeric($number)) return $number; 
    else $string=''; 
    $angka=array('',' satu',' dua',' tiga',' empat',' lima',' enam',' tujuh',' delapan',' sembilan');
    $level=array('',' ribu',' juta',' milyar',' trilyun',' bilyun',' quartilyun',' quintilyun'); 
    $number=strrev($number); 
    for($i=0;$i<intval(ceil(strlen($number)/3));$i++){ 
        $char=substr($number,$i*3,3); 
        if ($char==0) continue; 
        elseif ((strrev($char)==1)&&($i==1)) $string=' seribu'.$string; 
        else { 
            $string=$level[$i].$string; 
            $satu=intval(substr($char,0,1)); 
            $dua=intval(substr($char,1,1)); 
            $tiga=intval(substr($char,2,1)); 
            if (($dua==1)&&($satu==0)) $string=' sepuluh'.$string; 
            elseif (($dua==1)&&($satu==1)) $string=' sebelas'.$string; 
            elseif ($dua==1) $string=$angka[$satu].' belas'.$string; 
            else { 
                $string=$angka[$satu].$string; 
                if ($dua>1) $string=$angka[$dua].' puluh'.$string; 
            } 
            if ($tiga==1) $string=' seratus'.$string; 
            elseif ($tiga>1) $string=$angka[$tiga].' ratus'.$string; 
        } 
    } 
    return $string; 
}

$is_images = '';
if (strlen($first_level[0]->tgl_posting) > 0) {
   $is_images = '<img align="right" src="./img/key_report.jpg" width=25 height=25>';
}

// print_r($first_level[0]);
// die();

$txt = '<table width="100%">
            <tr> 
                <td width=6>&nbsp;</td>
                <td border=0 align=left size=9>'.$first_level[0]->kode_pt.'</td>
                <td rowspan=4 border=1 align=center valign=middle size=22 width=80>SALES ORDER</td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td border=0 align=left size=9>'.$first_level[0]->nama_pt.'</td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td border=0 align=left size=9>'.$first_level[0]->alamat_p1.'</td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td border=0 align=left size=9>'.$first_level[0]->alamat_p2.'</td>
            </tr>
        </table>

        <table border="0">
            <tr>
                <td></td>
            </tr>
            <tr>
                <td border=0 width=30>Tanggal SO</td>
                <td>:</td>
                <td>'.date('d/m/Y',strtotime($first_level[0]->tgl_so)).'</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td width=43></td>
                <td rowspan=5 border=1 width=80 size=9>
                    '.$first_level[0]->nama_suplier.'
                    <br>'.trim($first_level[0]->alamat_1.' '.$first_level[0]->alamat_2).'
                    <br>Telp. '.trim($first_level[0]->telpon).'
                </td>
            <tr>
                <td border=0>SO No.</td>
                <td>:</td>
                <td colspan=3>'.$first_level[0]->no_so.'</td>
                <td>'.$is_images.'</td>     
            <tr>
            <tr>
                <td border=0>Periode</td>
                <td>:</td>
                <td>'.date('d/m/Y',strtotime(trim($first_level[0]->awal_kontrak))).'</td>
                <td>s/d</td>
                <td>'.date('d/m/Y',strtotime(trim($first_level[0]->akhir_kontrak))).'</td>    
            <tr>
            <tr>
                <td border=0>Jenis Pengiriman</td>
                <td>:</td>
                <td colspan=3>'.$first_level[0]->jns_pengiriman.'</td>
            </tr>';
            if($first_level[0]->cara_bayar == '2') {
                $txt .='<tr>
                            <td border=0>Metode Pembayaran</td>
                            <td>:</td>
                            <td colspan=3>BAYAR DIMUKA</td>
                        </tr>';
            }
            
        $txt .='</table>';


        $approved1='';
        $approved2='';
		$approved3='';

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
            $this->tool_model->create_approved($first_level[0]->id_approval3,$first_level[0]->tgl_approval3);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved3 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }




       $txt2 ='
               <table width="100%" border=1>
                <tr>
					<td border=1 align=center  style=bold>Disetujui</td>
                    <td border=1 align=center  style=bold>Disetujui</td>
                    <td border=1 align=center  style=bold>Dibuat oleh</td>
                </tr>
                <tr>
                    <td border=1 height=30 align=center style=bold>'.$approved1.'</td>
                    <td border=1 align=center style=bold>'.$approved2.'</td>
                    <td border=1 align=center style=bold>'.$approved3.'</td>
                </tr>
                <tr>
                    <td border=1101 align=center style=bold>'.$first_level[0]->nama_setuju.'</td>
                    <td border=1101 align=center style=bold>'.$first_level[0]->nama_setuju2.'</td>
                    <td border=1101 align=center style=bold>'.$first_level[0]->nama.'</td>

                </tr>
                <tr>
                    <td border=0111 align=center style=bold>'.$first_level[0]->bagian_1.'</td>
                    <td border=0111 align=center style=bold>'.$first_level[0]->bagian_2.'</td>
                    <td border=0111 align=center style=bold>'.$first_level[0]->bagian_3.'</td>
                </tr>
            </table>'; 

$p->setHeader($txt,$_isW);
$p->setFooter($txt2);   
$p->SetMargins(5,16,5,65);
$p->AddPage('P');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('Sal_trans1.1');

//set table heading
$html = '
    <table width="100%"  >                           
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>No.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 >Keterangan.</td>
            <td border=1 valign=middle align=left bgcolor="#86DECF" size=9 width=20>Qty</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>Unit</td>
            <td valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=30>Harga Satuan</td>
            <td valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=30>Total</td>
        </tr>';
$i= 0;

$sub_total = 0;
$disc = 0;
$vat = 0;
$total = 0;
$sisa_bayar = 0;
foreach ($second_level as $row) {
    $i++;
    $sub_total += floatval($row->total_harga);
    $html .="<tr>
                <td border=1 align=center size=8>".$i."</td>
                <td border=1 align=center size=8>".strtoupper($row->nama_produk)."</td>
                <td border=1 align=right size=8>".number_format($row->jumlah, 2, ",", ".")."</td>
                <td border=1 align=center size=8>".strtoupper($row->satuan)."</td>
                <td border=1 align=right size=8>".number_format($row->satuan_harga, 2, ",", ".")."</td>
                <td border=1 align=right size=8>".number_format($row->total_harga, 2, ",", "."). "</td>
            </tr>";
}
$disc = ($first_level[0]->discount /100)*$sub_total;
if($first_level[0]->status_ppn == 't') {
    $vat  = 10/100*$sub_total;
}
$total = $sub_total-$disc+$vat;
$uang_muka = $first_level[0]->uang_muka;
$sisa_bayar = $total - $uang_muka; 

$html .="<tr>
            <td colspan=5 border=1101 align=right size=7 style=bold>Sub Total</td>
            <td border=1 align=right size=7 style=bold>".number_format($sub_total, 2, ",", "."). "</td>
        </tr>
        <tr>
            <td colspan=5 border=0101 align=right size=7 style=bold>Diskon</td>
            <td border=1 align=right size=7 style=bold>".number_format($disc, 2, ",", "."). "</td>
        </tr>
        <tr>
            <td colspan=5 border=0101 align=right size=7 style=bold>PPN 10%</td>
            <td border=1 align=right size=7 style=bold>".number_format($vat, 2, ",", "."). "</td>
        </tr>
        <tr>
            <td colspan=5 border=0101 align=right size=7 style=bold>Uang Muka</td>
            <td border=1 align=right size=7 style=bold>".number_format($uang_muka, 2, ",", "."). "</td>
        </tr>
        <tr>
            <td colspan=5 border=0111 align=right size=7 style=bold>TOTAL</td>
            <td border=1 align=right size=7 style=bold>".number_format($sisa_bayar, 2, ",", "."). "</td>
        </tr>
    </table>";

$html .= '<table width="100%">
            <tr repeat>
              <td colspan=5></td>
            </tr>
          </table>';

$p->htmltable($html);

/*$html2 = '<table width="100%">
            <tr repeat>
              <td colspan=5>Data Transportir</td>
            </tr>
          </table>';
$html2 .= '
    <table width="100%"  >                           
        <tr repeat>
            <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=10>No</td>
            <td  border=1 valign=middle align=center bgcolor="#86decf" size=9>Nama Transportir</td>
            <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=50>Tujuan</td>
            <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=15>Qty</td>
            <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=30>Harga</td>
            <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=30>Subtotal</td>
        </tr>';
        $j=1;
        $total = 0;
        foreach ($transportir->result() as $row_trans) {
            $total += $row_trans->subtotal;
            $html2 .='<tr>
                        <td border=1 size=7  height=6 border=1 align=center valign=middle >'.$j.'</td>
                        <td border=1 size=7  height=6 border=1 align=left valign=middle >'.$row_trans->nama_transportir.'</td>
                        <td border=1 size=7  height=6 border=1 align=left valign=middle >'.$row_trans->tujuan.'</td>
                        <td border=1 size=7  height=6 border=1 align=right valign=middle >'.number_format($row_trans->qty,'2',',','.').'</td>
                        <td border=1 size=7  height=6 border=1 align=right valign=middle >'.number_format($row_trans->harga,'2',',','.').'</td>
                        <td border=1 size=7  height=6 border=1 align=right valign=middle >'.number_format($row_trans->subtotal,'2',',','.').'</td>
                    </tr>';
                    $j++;
        }
        $html2 .='<tr>
                        <td border=1 size=7  height=6 border=1 align=right style=bold valign=middle colspan=5>Total Biaya Transport</td>
                        <td border=1 size=7  height=6 border=1 align=right style=bold valign=middle colspan=1>'.number_format($total,'2',',','.').'</td>
                    </tr>';

$p->htmltable($html2);*/


$date =  date('H:i');
ob_end_clean();
if($print == 'print'){
$p->output('Laporan SO'.$date.'.pdf','D');
}else{
$p->output('Laporan SO'.$date.'.pdf','I');
}
?>