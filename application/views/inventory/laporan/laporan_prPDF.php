<?php 
ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
// print_r($first_level[0]);
// die();
$_isW = 0;
if(isset($is_w)) {
    $_isW = $is_w;
}

global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();
// Insert a dynamic image from a URL
$is_images = '';
if ($first_level[0]->flag == 2) {
   $is_images = '<img align="right" src="./img/key_report.jpg" width=25 height=25>';
}
//set header

$txt = '<table width="100%" align=center>
            <tr>
                <td align=center  size=22 colspan="9" >QUOTATION COMPARISON FORM</td>
            </tr>
            <tr>
                <td width=24>&nbsp;</td>
                <td align=left colspan=3></td>
                <td align=right rowspan=2 colspan=2>'.$is_images.'</td>
                <td align=left width=20 size=10>PPB. NO</td>
                <td align=left width=5 size=10> : </td>
                <td align=left width=40 size=10>'.$first_level[0]->no_ppb.'</td>
            </tr>
            <tr>
                <td width=24>&nbsp;</td>
                <td align=left colspan=3 size=10 valign=top>'.$first_level[0]->nama_pt.'</td>
                <td align=left size=10>PR. NO</td>
                <td align=left width=5 size=10> : </td>
                <td align=left width=40 size=10>'.$first_level[0]->no_pr.'</td>
            </tr>
            <tr>
                <td width=24 colspan=3>&nbsp;</td>
                <td align=left colspan=3></td>
                <td align=left size=10>Date</td>
                <td align=left size=10> : </td>
                <td align=left size=10>'.$first_level[0]->tgl_pr.'</td>
            </tr>
        </table>';
        $approved1='';
        $approved2='';
        $approved3='';
        $approved4='';
        $approved5='';
        if(trim($first_level[0]->id_approval1) != '' ){
            $this->tool_model->create_approved($first_level[0]->id_approval1,'Tgl:'.$first_level[0]->tgl_approval1);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved1 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
        }
        if(trim($first_level[0]->id_approval2) !=''){
            $this->tool_model->create_approved($first_level[0]->id_approval2,$first_level[0]->tgl_approval2);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved2 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
        }
        if(trim($first_level[0]->id_approval3) !=''){
            $this->tool_model->create_approved($first_level[0]->id_approval3,'Tgl:'.$first_level[0]->tgl_approval3);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved3 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
        }
        if(trim($first_level[0]->id_approval4) !=''){
            $this->tool_model->create_approved($first_level[0]->id_approval4,'Tgl:'.$first_level[0]->tgl_approval4);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved4 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
        }
        if(trim($first_level[0]->id_approval5) !=''){
            $this->tool_model->create_approved($first_level[0]->id_approval5,'Tgl:'.$first_level[0]->tgl_approval5);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved5 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
        }

//set footer
$txtFooter = '
<table width="100%">
    <tr>
        <td align=left size=9 style="bold">Date Required: '.$first_level[0]->tgl_required.'</td>
        
        <td colspan=4 align=left size=9 style="bold" border=1>Approved by,</td>
        <td align=left size=9 style="bold" border=1>Prepared by,</td>
    
    <tr>
    <tr>
        <td align=left height="10px;" style="bold">Purpose / Location Of Use : <br>'.$first_level[0]->nama_pt.'</td>
        <td align=center border=1>'.$approved5.'</td>
        <td align=center border=1>'.$approved4.'</td>
        <td align=center border=1>'.$approved3.'</td>
        <td align=center border=1>'.$approved2.'</td>
        <td align=center border=1>'.$approved1.'</td>
    <tr>
    <tr>
        <td align=center size=9 width="45"></td>
        <td align=left size=9 align=center border=1>'.$first_level[0]->nama5.' <br>'.$first_level[0]->bagian_dir.'</td>
        <td align=left size=9 align=center border=1>'.$first_level[0]->nama4.' <br>'.$first_level[0]->bagian_gm .'</td>
        <td align=left size=9 align=center border=1>'.$first_level[0]->nama3.' <br>'.$first_level[0]->bagian_fc.'</td>
        <td align=left size=9 align=center border=1>'.$first_level[0]->nama2.' <br>'.$first_level[0]->bagian_mng.'</td>
        <td align=left size=9 align=center border=1>'.$first_level[0]->nama1.' <br>'.$first_level[0]->bagian_req.'</td>
    <tr> 
</table>  ';

  
$p->setHeader($txt,$_isW);
$p->setFooter($txtFooter); 
//$p->SetMargins(5,12,5,50);
$p->SetMargins(5,6,5,53);
$p->AddPage('L');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('Inv_trans2.1');

//set table heading
$flag1 = '<img align="right" src="./img/check-box.jpg" width=16>';
$flag2 = "";
$flag3 = "";
if ($first_level[0]->USER == '2') {
    $flag1 = "";
    $flag2 = '<img align="right" src="./img/check-box.jpg" width=16>';
    $flag3 = "";
}else if($first_level[0]->USER == '3'){
    $flag1 = "";
    $flag2 = "";
    $flag3 = '<img align="right" src="./img/check-box.jpg" width=16>';
}

$html = '
    <table width="100%">                           
        <tr repeat>
            <td border=1 rowspan=6 valign=middle align=center bgcolor="#86DECF" size=9>No.</td>
            <td border=1 rowspan=6 valign=middle align=center bgcolor="#86DECF" size=9 width=30>Material Code.</td>
            <td border=1 rowspan=6 valign=middle align=center bgcolor="#86DECF" size=9 width=50>Material Name.</td>
            <td border=1 rowspan=6 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Qty</td>
            <td border=1 rowspan=6 valign=middle align=center bgcolor="#86DECF" size=9 width=10>UOM</td>
          
            <td valign=middle align=center border=1011 bgcolor="#86DECF">Suplier 1</td>
            <td valign=bottom align=center border=1110 bgcolor="#86DECF" width=10>'.$flag1.'</td>
            <td valign=middle align=center border=1011 bgcolor="#86DECF" size=9 width=10 height=20>Suplier 2</td>
            <td valign=bottom align=center border=1110 bgcolor="#86DECF" width=8>'.$flag2.'</td>
            <td valign=middle align=center border=1011 bgcolor="#86DECF" size=9 width=10 height=20>Suplier 3</td>
            <td valign=bottom align=center border=1110 bgcolor="#86DECF" width=8>'.$flag3.'</td>
        </tr>
        <tr repeat>
            <td colspan=2 border=1 valign=middle align=left bgcolor="#86DECF" size=9>Name : '.$first_level[0]->nama_suplier1.'</td>
            <td colspan=2 border=1 valign=middle align=left bgcolor="#86DECF" size=9>Name : '.$first_level[0]->nama_suplier2.'</td>
            <td colspan=2 border=1 valign=middle align=left bgcolor="#86DECF" size=9>Name : '.$first_level[0]->nama_suplier3.'</td>
        </tr>
        <tr repeat>
            <td colspan=2 border=1 valign=middle align=left bgcolor="#86DECF" size=9>'.$first_level[0]->telpon1.' </td>
            <td colspan=2 border=1 valign=middle align=left bgcolor="#86DECF" size=9>'.$first_level[0]->telpon2.' </td>
            <td colspan=2 border=1 valign=middle align=left bgcolor="#86DECF" size=9>'.$first_level[0]->telpon3.' </td>
        </tr>
        <tr repeat>
            <td colspan=2 border=1 valign=middle align=left bgcolor="#86DECF" size=9>'.$first_level[0]->alamata1.' </td>
            <td colspan=2 border=1 valign=middle align=left bgcolor="#86DECF" size=9>'.$first_level[0]->alamata2.' </td>
            <td colspan=2 border=1 valign=middle align=left bgcolor="#86DECF" size=9>'.$first_level[0]->alamata3.' </td>
        </tr>
        <tr repeat>
            <td colspan=2 border=1 valign=middle align=left bgcolor="#86DECF" size=9>'.$first_level[0]->alamatb1.'</td>
            <td colspan=2 border=1 valign=middle align=left bgcolor="#86DECF" size=9>'.$first_level[0]->alamatb2.'</td>
            <td colspan=2 border=1 valign=middle align=left bgcolor="#86DECF" size=9>'.$first_level[0]->alamatb3.'</td>
        </tr>
        <tr repeat>
            <td  border=1 valign=middle align=left bgcolor="#86DECF" size=9>Price/Unit</td>
            <td  border=1 valign=middle align=left bgcolor="#86DECF" size=9>Total Price</td>
            <td  border=1 valign=middle align=left bgcolor="#86DECF" size=9>Price/Unit</td>
            <td  border=1 valign=middle align=left bgcolor="#86DECF" size=9>Total Price</td>
            <td  border=1 valign=middle align=left bgcolor="#86DECF" size=9>Price/Unit</td>
            <td  border=1 valign=middle align=left bgcolor="#86DECF" size=9>Total Price</td>
        </tr>';

$i = 0;

$total_disc1=0;
$total_disc2=0;
$total_disc3=0;

foreach ($second_level as $row) {
    $i++;
    $html .="<tr>
                <td border=1 align=right size=7 width=5>".$i."</td>
                <td border=1 align=center size=7 width=10>".$row->kode_barcode."</td>
                <td border=1 align=center size=7 width=10>".$row->nama_barang."</td>
                <td border=1 align=right size=7>".number_format($row->jumlah, 2, ",", ".")."</td>
                <td border=1 align=center size=7 width=10>".$row->satuan."</td>
                
                <td border=1  align=right size=7 width=20>".number_format($row->satuan_s1_harga, 2, ",", ".")."</td>
                <td border=1  align=right size=7 width=20>".number_format($row->total_s1_harga, 2, ",", ".")."</td>
                <td border=1  align=right size=7 width=20>".number_format($row->satuan_s2_harga, 2, ",", ".")."</td>
                <td border=1  align=right size=7 width=20>".number_format($row->total_s2_harga, 2, ",", ".")."</td>
                <td border=1  align=right size=7 width=20>".number_format($row->satuan_s3_harga, 2, ",", ".")."</td>
                <td border=1  align=right size=7 width=20>".number_format($row->total_s3_harga, 2, ",", ".")."</td>
            </tr>";
    $discount1 = (floatval($row->disc1) * floatval($row->satuan_s1_harga) * floatval($row->jumlah)) / 100;
    $discount2 = (floatval($row->disc2) * floatval($row->satuan_s2_harga) * floatval($row->jumlah)) / 100;
    $discount3 = (floatval($row->disc3) * floatval($row->satuan_s3_harga) * floatval($row->jumlah)) / 100;
    $total_disc1+=$discount1;
    $total_disc2+=$discount2;
    $total_disc3+=$discount3;


}
$total1 = floatval($first_level[0]->harga_s1)+floatval($first_level[0]->ongkos_s1);
$total2 = floatval($first_level[0]->harga_s2)+floatval($first_level[0]->ongkos_s2);
$total3 = floatval($first_level[0]->harga_s3)+floatval($first_level[0]->ongkos_s3);
$html .="<tr>
            <td colspan=5 border=1 align=right size=7>Total Price :</td>
            <td border=1  colspan=2 align=right size=7>".number_format(floatval($first_level[0]->harga_s1) + floatval($total_disc1), 2, ",", ".")."</td>
            <td border=1  colspan=2 align=right size=7>".number_format(floatval($first_level[0]->harga_s2) + floatval($total_disc2), 2, ",", ".")."</td>
            <td border=1  colspan=2 align=right size=7>".number_format(floatval($first_level[0]->harga_s3) + floatval($total_disc3), 2, ",", ".")."</td>
        </tr>
        <tr>
            <td colspan=5 border=1 align=right size=7>Discount:</td>
            <td border=1 colspan=2 align=right size=7>".number_format($total_disc1, 2, ",", ".")."</td>
            <td border=1 colspan=2 align=right size=7>".number_format($total_disc2, 2, ",", ".")."</td>
            <td border=1 colspan=2 align=right size=7>".number_format($total_disc3, 2, ",", ".")."</td>
        </tr>
        <tr>
            <td colspan=5 border=1 align=right size=7>Transportation cost :</td>
            <td border=1 colspan=2 align=right size=7>".number_format($first_level[0]->ongkos_s1, 2, ",", ".")."</td>
            <td border=1 colspan=2 align=right size=7>".number_format($first_level[0]->ongkos_s2, 2, ",", ".")."</td>
            <td border=1 colspan=2 align=right size=7>".number_format($first_level[0]->ongkos_s3, 2, ",", ".")."</td>
        </tr>
        <tr>
            <td colspan=5 border=1 align=right size=7>Grand Total :</td>
            <td border=1 colspan=2  align=right size=7>".number_format($total1, 2, ",", ".")."</td>
            <td border=1 colspan=2 align=right size=7>".number_format($total2, 2, ",", ".")."</td>
            <td border=1 colspan=2 align=right size=7>".number_format($total3, 2, ",", ".")."</td>
        </tr>";
$html .="</table>";
$html .= "<table>
            <tr>
                <td style='bold' size=10> NOTE : ".$first_level[0]->keterangan."</td>
                <td></td>
            </tr>
          </table>";
$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan PR'.$date.'.pdf','D');
}else{
$p->output('Laporan PR'.$date.'.pdf','I');
}
?>