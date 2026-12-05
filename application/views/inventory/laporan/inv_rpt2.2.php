<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$date =  date('H:i'); 
$p = new PDF();
$print ="";
if($export == 'excel'){
    header("Content-type: application/vdn-ms-excel");
    header("Content-Disposition: attachment; filename= Laporan PO ".$date.".xls");
}

##PARAM VALIDATION

foreach($firstlevel as $data){
    $is_images = '';
    if ($data->flagheading == 2) {
       $is_images = '<img align="right" src="./img/key_report.jpg" width=25 height=25>';
    }

    $txt = '<table width="100%">
                <tr> 
                    <td width=30>&nbsp;</td>
                    <td border=0 align=left size=9>'.$data->kode_pt.'</td>
                    <td rowspan=4 border=1 align=center valign=middle size=22 width=80>PURCHASE ORDER</td>
                </tr>
                <tr>
                    <td>&nbsp;</td>
                    <td border=0 align=left size=9>'.$data->nama_pt.'</td>
                </tr>
                <tr>
                    <td>&nbsp;</td>
                    <td border=0 align=left size=9>'.$data->alamat_p1.'</td>
                </tr>
                <tr>
                    <td>&nbsp;</td>
                    <td border=0 align=left size=9>'.$data->alamat_p2.'</td>
                </tr>
            </table>

            <table border="0" width=100%>
                <tr>
                    <td></td>
                </tr>
                <tr>
                    <td border=0 width=20>Tanggal SO</td>
                    <td>:</td>
                    <td>'.$data->tanggal_po.'</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td width=54></td>
                    <td rowspan=5 border=1 width=80 size=9>
                        '.$data->nama_suplier.'
                        <br>'.trim($data->alamat_1.' '.$data->alamat_2).'
                        <br>Telp. '.trim($data->telpon).'
                    </td>
                <tr>
                    <td border=0>PO No.</td>
                    <td>:</td>
                    <td colspan=3>'.$data->no_po.'</td>
                    <td>'.$is_images.'</td>     
                <tr>
                <tr>
                    <td border=0>PR No.</td>
                    <td>:</td>
                    <td colspan=3>'.$data->no_pr.'</td>
                    <td></td>     
                <tr>

            </table>';
    foreach ($autorisasi as $dataautor){        
    $a = $dataautor->no_po == $data->no_po;    
    if ($a){
        $txt2 ='<table width=100% >
                <tr>
                    <td size=9 colspan=2>Delivery To</td>
                    <td border=0010>'.$dataautor->nama_mng.'</td>
                </tr>
                <tr>
                    <td width=50% size=9 colspan=2>- '.$data->alm1.'</td>
                    <td>'.$dataautor->bagian_mng.'</td>
                </tr>
                <tr>
                    <td width=50% size=9 colspan=2>- '.$data->alm2.'</td>
                    <td></td>
                </tr>
                <tr>
                    <td width=50% size=9 colspan=2>- '.$data->alm3.'</td>
                    <td></td>
                </tr>
                <tr>
                    <td width=50% size=9 colspan=2>Delivery Date : '.$data->delivery_date.'</td>
                    <td border=0010>'.$dataautor->nama_fc.'</td>
                </tr>
                <tr>
                    <td width=50% size=9 style=underline colspan=2>Syarat - syarat pembayaran</td>
                    <td >'.$dataautor->bagian_fc.'</td>
                </tr>
                <tr>
                    <td width=50% size=9 colspan=2 >'.$data->top.'</td>
                    <td> </td>
                </tr>
                <tr>
                    <td width=50% size=9 colspan=2 ></td>
                    <td border=0010>'.$dataautor->nama_gm.'</td>
                </tr>
                <tr>
                    <td size=9 border=1 width=100>Commencement of execution of this order deems that the supplier / subcontractor
                    accept that terms condition of this order</td>
                    <td></td>
                    <td >'.$dataautor->bagian_gm.'</td>
                </tr>
                <tr>
                    <td width=50% size=9 colspan=2 >Original : Suplier</td>
                    <td border=0010>'.$dataautor->nama_dir.'</td>
                </tr>
                <tr>
                    <td width=50% size=9 colspan=2 >Copies : Accounts, Receiver, File</td>
                    <td>'.$dataautor->bagian_dir.'</td>
                </tr>
            </table>';
        }
     } 
    
        $p->setHeader($txt,1);
        $p->setFooter($txt2 );   
        $p->SetMargins(5,12,5,100);
        $p->AddPage('P');
        $p->setfont('times','',10);
        $p->text(2,"",2,'C');
        $p->setType('Inv_rpt2.2');

    //set table heading
    if($export == 'excel'){
        $html = '<table border=1 width="100%"  >';
    }else{
        $html = '<table width="100%"  >';
    }
    
    $html .= '                                   
            <tr repeat>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=5>No.</td>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=30>Material Code</td>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=80>Material Name</td>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>Qty</td>
                <td valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=10>Unit</td>
                <td valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=30>Unit Price</td>
                <td valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=30>Total Price</td>
            </tr>';
    $i= 0;

    $sub_total = 0;
    $disc = 0;
    $biaya_kirim = 0;
    $total = 0;
    foreach ($secondlevel as $row) {
        $a = $row->no_po == $data->no_po;

        if ($a){
            $i++;
            if ($row->kode_jenis =='99'){
                $biaya_kirim += $row->total_harga;
            }else{
                $total += $row->total_harga;
            }
            $sub_total += floatval($row->total_harga);
            $html .="<tr>
                        <td border=1 align=right size=7>".$i."</td>
                        <td border=1 align=center size=7>".$row->no_po."</td>
                        <td border=1 align=left size=7>".$row->nama_barang."</td>
                        <td border=1 align=right size=7>".number_format($row->jumlah, 2 ,",", ".")."</td>
                        <td border=1 align=center size=7>".$row->satuan."</td>
                        <td border=1 align=right size=7>".number_format($row->harga_satuan, 2, ",", "."). "</td>
                        <td border=1 align=right size=7>".number_format($row->total_harga, 2, ",", "."). "</td>
                    </tr>";
        }
    }

    $grandTotal= (int)$total + (int)$biaya_kirim;
    $html .="<tr>
                
                <td colspan=6 border=0101 align=right size=7 style=bold>Sub Total</td>
                <td border=1 align=right size=7 style=bold>".number_format($total, 2, ",", "."). "</td>
            </tr>
            <tr>
                <td  colspan=6 border=0101 align=right size=7 style=bold>Discount</td>
                <td border=1 align=right size=7 style=bold>".number_format('0', 0, ",", "."). "</td>
            </tr>";
    if ($data->status_ppn == 1){
        $vat = 10/100 * (int)$total;
        $total += (int)$vat;
        $grandTotal += (int)$vat;
        $html .="<tr>
                <td colspan=6 border=0101 align=right size=7 style=bold >VAT 10%</td>
                <td border=1 align=right size=7 style=bold>".number_format($vat, 0, ",", "."). "</td>
            </tr>";
    }
    $html .="<tr>
               
                <td  colspan=6 border=0100 align=right size=7 style=bold>Total</td>
                <td border=1 align=right size=7 style=bold>".number_format($total, 0, ",", "."). "</td>
            </tr>
            <tr>
                <td colspan=6 border=0100 align=right size=7 style=bold>Biaya Kirim</td>
                <td border=1 align=right size=7 style=bold>".number_format($biaya_kirim, 0, ",", "."). "</td>
            </tr>
            <tr>
                <td colspan=6 border=0110 align=right size=7 style=bold>Grand Total</td>
                <td border=1 align=right size=7 style=bold>".number_format($grandTotal, 0, ",", "."). "</td>
            </tr>
        </table>";

    $html .= '';
    if(!($export == 'excel')){
         $p->htmltable($html);
    }else{
        $html = str_replace("width=",".",$html);
        echo $txt;
        echo $html;
        
    }
}


if(!($export == 'excel')){     
    if($print == 'print'){
        $p->output('Laporan PO'.$date.'.pdf','D');
    }else{
        $p->output('Laporan PO'.$date.'.pdf','I');
    } 
}

?>