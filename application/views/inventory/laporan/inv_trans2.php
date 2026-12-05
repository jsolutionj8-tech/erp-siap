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

$is_images = '';
if ($firstlevel[0]->flagheading == 2) {
   $is_images = '<img align="right" src="./img/key_report.jpg" width=25 height=25>';
}

$txt = '<table width="100%">
            <tr> 
                <td width=30>&nbsp;</td>
                <td border=0 align=left size=9>'.$firstlevel[0]->kode_pt.'</td>
                <td rowspan=4 border=1 align=center valign=middle size=22 width=80>PURCHASE ORDER</td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td border=0 align=left size=9>'.$firstlevel[0]->nama_pt.'</td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td border=0 align=left size=9>'.$firstlevel[0]->alamat_p1.'</td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td border=0 align=left size=9>'.$firstlevel[0]->alamat_p2.'</td>
            </tr>
        </table>

        <table border=0 width=100%>
            <tr>
                <td></td>
            </tr>
            <tr>
                <td border=0 width=20>Tanggal SO</td>
                <td>:</td>
                <td>'.$firstlevel[0]->tanggal_po.'</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td width=54></td>
                <td rowspan=5 border=1 width=80 size=9>
                    '.$firstlevel[0]->nama_suplier.'
                    <br>'.trim($firstlevel[0]->alamat_1.' '.$firstlevel[0]->alamat_2).'
                    <br>Telp. '.trim($firstlevel[0]->telpon).'
                    <br>UP. '.$firstlevel[0]->up_trans.'
                </td>
            <tr>
                <td border=0>PO No.</td>
                <td>:</td>
                <td colspan=3>'.$firstlevel[0]->no_po.'</td>
                <td>'.$is_images.'</td>     
            <tr>
            <tr>
                <td border=0>PR No.</td>
                <td>:</td>
                <td colspan=3>'.$firstlevel[0]->no_pr.'</td>
                <td></td>     
            <tr>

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
        if(trim($firstlevel[0]->id_approval4) !=''){
            $this->tool_model->create_approved($firstlevel[0]->id_approval4,'Tgl:'.$firstlevel[0]->tgl_approval4);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved4 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
        }

$txt2 ='<table width=100% >
            <tr>
                <td width=100  size=10 >Delivery To</td>
                <td colspan=2 border=0 ></td>
            </tr>
            <tr>
                <td width=50% size=10 colspan=3>- '.$firstlevel[0]->alm1.'</td>
                
            </tr>
            <tr>
                <td width=50% size=10 colspan=3>- '.$firstlevel[0]->alm2.'</td>

            </tr>
            <tr>
                <td  width=50% size=10 >- '.$firstlevel[0]->alm3.'</td>
                <td colspan=2 border=1>Commencement of execution of this order deems that the supplier / subcontractor
                accept that terms condition of this order</td>
            </tr>
            <tr>
                <td width=50% size=10 >Delivery Date : '.$firstlevel[0]->delivery_date.'</td>
                <td border=0 colspan=2>Original : Suplier</td>
            </tr>
            <tr>
                <td width=50% size=10 style=underline height=20 >Syarat - syarat pembayaran</td>
                <td colspan=2>Copies : Accounts, Receiver, File</td>
            </tr>
            <tr>
                <td width=50% size=10 colspan=2 >'.$firstlevel[0]->top.'</td>
                <td> </td>
            </tr>

        </table>
       <table width="100%" border=1>

        <tr>
            <td border=1 height=23 align=center style=bold>'.$approved1.'</td>
            <td border=1 align=center style=bold>'.$approved2.'</td>
            <td border=1 align=center style=bold>'.$approved3.'</td>
            <td border=1 align=center style=bold>'.$approved4.'</td>

        </tr>
        <tr>
            <td border=1101 align=center style=bold>'.$firstlevel[0]->nama1.'</td>
            <td border=1101 align=center style=bold>'.$firstlevel[0]->nama2.'</td>
            <td border=1101 align=center style=bold>'.$firstlevel[0]->nama3.'</td>
            <td border=1101 align=center style=bold>'.$firstlevel[0]->nama4.'</td>

        </tr>
        <tr>
            <td border=0111 align=center style=bold>'.$firstlevel[0]->bagian_1.'</td>
            <td border=0111 align=center style=bold>'.$firstlevel[0]->bagian_2.'</td>
            <td border=0111 align=center style=bold>'.$firstlevel[0]->bagian_3.'</td>
            <td border=0111 align=center style=bold>'.$firstlevel[0]->bagian_4.'</td>

        </tr>
    </table>';
$p->setHeader($txt,$_isW);
$p->setFooter($txt2 );   
$p->SetMargins(5,12,5,111);
$p->AddPage('P');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('Inv_trans2.1');

//set table heading
$html = '
    <table width="100%"  >                           
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=5>No.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=30>Material Code</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=80>Material Name</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>Qty</td>
            <td valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=10>Unit</td>
            <td valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=25>Unit Price</td>
            <td valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=5>Disc (%)</td>
            <td valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=30>Total Price</td>
        </tr>';
$i= 0;

$sub_total = 0;
$disc = 0;
$biaya_kirim = 0;
$total = 0;
$total_discount = 0;
foreach ($secondlevel as $row) {
    $i++;
    if (trim($row->kode_jenis) =='401'){
        $biaya_kirim += $row->total_harga;

    }else{
        $total += $row->total_harga;
        $sub_total += floatval($row->total_harga);
    
    }
    
    $html .="<tr>
                <td border=1 align=right size=7>".$i."</td>
                <td border=1 align=center size=7>".$row->kode_barcode."</td>
                <td border=1 align=left size=7>".$row->nama_barang."</td>
                <td border=1 align=right size=7>".number_format($row->jumlah, 2 ,",", ".")."</td>
                <td border=1 align=center size=7>".$row->satuan."</td>
                <td border=1 align=right size=7>".number_format($row->harga_satuan, 2, ",", "."). "</td>
                <td border=1 align=center size=7>".$row->discount." %</td>
                <td border=1 align=right size=7>".number_format($row->total_harga, 2, ",", "."). "</td>
            </tr>";

    $disc  = $row->discount;
    $discount = (floatval($row->jumlah) * floatval($row->harga_satuan) * floatval($disc)) / 100;
    $total_discount += $discount;
    
}

$grandTotal = (int)$total + (int)$biaya_kirim  - floatval($firstlevel[0]->uang_muka);
$html .="<tr>
            <td colspan=7 border=1101 align=right size=7 style=bold>Total sebelum discount</td>
            <td border=1 align=right size=7 style=bold>".number_format($total + $total_discount , 2, ",", "."). "</td>
        </tr>
        <tr>
            <td colspan=7 border=0101 align=right size=7 style=bold>Discount</td>
            <td border=1 align=right size=7 style=bold>".number_format($total_discount  , 2, ",", "."). "</td>
        </tr>";
if ($firstlevel[0]->status_ppn == 1){
    $vat = 10/100 * (int)$total;
    $total += (int)$vat;
    $grandTotal += (int)$vat;
    $html .="<tr>
            <td colspan=7 border=0101 align=right size=7 style=bold>VAT 10%</td>
            <td border=1 align=right size=7 style=bold>".number_format($vat, 2, ",", "."). "</td>
        </tr>";
}
$html .="
        <tr>
            <td colspan=7 border=0101 align=right size=7 style=bold>Uang Muka</td>
            <td border=1 align=right size=7 style=bold>".number_format($firstlevel[0]->uang_muka, 2, ",", "."). "</td>
        </tr>
        <tr>
            <td colspan=7 border=0101 align=right size=7 style=bold>Total</td>
            <td border=1 align=right size=7 style=bold>".number_format($total - floatval($firstlevel[0]->uang_muka) , 2, ",", "."). "</td>
        </tr>
        <tr>
            <td colspan=7 border=0101 align=right size=7 style=bold>Biaya Kirim</td>
            <td border=1 align=right size=7 style=bold>".number_format($biaya_kirim, 2, ",", "."). "</td>
        </tr>
        <tr>
            <td colspan=7 border=0111 align=right size=7 style=bold>Grand Total</td>
            <td border=1 align=right size=7 style=bold>".number_format($grandTotal, 2, ",", "."). "</td>
        </tr>
    </table>";

$html .= '';
$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan PO'.$date.'.pdf','D');
}else{
$p->output('Laporan PO'.$date.'.pdf','I');
}
?>