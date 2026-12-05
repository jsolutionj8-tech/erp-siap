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
if (strlen($firstlevel[0]->tgl_posting) > 0) {
   $is_images = '<img align="right" src="./img/key_report.jpg" width=25 height=25>';
}

if ($suplier == false){
    $nama_suplier = "" ;
    $alamat_sup1  = "";
    $alamat_sup2  = "";
    $telpon_sup   = "";
}else{
    $nama_suplier = $suplier[0]->nama_suplier ;
    $alamat_sup1  = $suplier[0]->alamat_1;
    $alamat_sup2  = $suplier[0]->alamat_2;
    $telpon_sup   = $suplier[0]->telpon;
}

if ($firstlevel[0]->dept == '1'){
    $nama_dept ="TANAMAN";
}elseif ($firstlevel[0]->dept == '2'){
    $nama_dept="TEKNIK";
}elseif ($firstlevel[0]->dept == '3'){
    $nama_dept="UMUM";
}elseif ($firstlevel[0]->dept == '4'){
    $nama_dept ="PABRIK";
}elseif ($firstlevel[0]->dept == '5'){
    $nama_dept ="CSR";
}else{
    $nama_dept ="";
}
$txt = '<table width="100%">
            <tr> 
                <td width=30>&nbsp;</td>
                <td border=0 align=left size=9>'.$firstlevel[0]->kode_pt.'</td>
                <td rowspan=4 border=1 align=center valign=middle size=17 width=80>TANDA TERIMA GUDANG</td>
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

        <table border="0">
            <tr>
                <td></td>
            </tr>
            <tr>
                <td border=0 width=20>Tanggal TTG</td>
                <td>:</td>
                <td>'.$firstlevel[0]->tanggal_ttg.'</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td width=54></td>
                <td rowspan=5 border=1 width=80 size=9>
                    '.$nama_suplier.'
                    <br>'.trim($alamat_sup1.' '.$alamat_sup2).'
                    <br>Telp. '.trim($telpon_sup).'
                </td>
            <tr>
                <td border=0>TTG No.</td>
                <td>:</td>
                <td colspan=3>'.$firstlevel[0]->no_ttg.'</td>
                <td>'.$is_images.'</td>     
            <tr>
            <tr>
                <td border=0>PO No.</td>
                <td>:</td>
                <td colspan=3>'.$firstlevel[0]->no_po.'</td>
                <td></td>     
            <tr>
            <tr>
                <td border=0>Bagian</td>
                <td>:</td>
                <td colspan=3>'.$nama_dept.'</td>
                <td></td>     
            <tr>
            <tr>
                <td border=0>Keterangan</td>
                <td>:</td>
                <td colspan=3>'.$firstlevel[0]->keterangan.'</td>
                <td></td>     
            <tr>

        </table>';

$approved1='';
        $approved2='';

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


       $txt2 ='<table>
                <tr>
                <td colspan=6 border=0 align=left size=7 >Keterangan</td>    
            </tr>
            <tr>
                <td  border=0 align=left size=7 >Putih</td>   
                <td colspan=5 border=0 align=left size=7 >: Supplier</td>    
            </tr>
             <tr>
                <td  border=0 align=left size=7 >Biru</td>   
                <td colspan=5 border=0 align=left size=7 >: Accounting</td>    
            </tr>
             <tr>
                <td  border=0 align=left size= >Kuning</td>   
                <td colspan=5 border=0 align=left size=7 >: File Gudang</td>    
        </tr>
            </table>
               <table width="100%" border=1>
                <tr>
                    <td border=1 align=center  style=bold>Disetujui</td>
                    <td border=1 align=center  style=bold>Dterima oleh</td>
                </tr>
                <tr>
                    <td border=1 height=30 align=center style=bold>'.$approved1.'</td>
                    <td border=1 align=center style=bold>'.$approved2.'</td>

                </tr>
                <tr>
                    <td border=1101 align=center style=bold>'.$firstlevel[0]->nama1.'</td>
                    <td border=1101 align=center style=bold>'.$firstlevel[0]->nama2.'</td>

                </tr>
                <tr>
                    <td border=0111 align=center style=bold>'.$firstlevel[0]->bagian_1.'</td>
                    <td border=0111 align=center style=bold>'.$firstlevel[0]->bagian_2.'</td>
                </tr>
            </table>
            '; 
$p->setHeader($txt,$_isW);
$p->setFooter($txt2 );   
$p->SetMargins(5,12,5,80);
$p->AddPage('P');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('Inv_trans3.1');

//set table heading

if ($firstlevel[0]->jenis_ttg =='1'){
    if($secondlevel[0]->penyesuaian =='0'){
        $tdcols = "4";
    }else{
        $tdcols = "5";
        $tdnya = '<td border=1  valign=middle align=center bgcolor="#86DECF" size=9 width=10>Penyesuaian</td>';
    }
    $html = '
    <table width="100%"  >                           
        <tr repeat>
            <td border=1 rowspan=2 valign=middle align=center bgcolor="#86DECF" size=9 width=5>No.</td>
            <td border=1 rowspan=2 valign=middle align=center bgcolor="#86DECF" size=9 width=30>Kode</td>
            <td border=1 rowspan=2 valign=middle align=center bgcolor="#86DECF" size=9 width=60>Nama Barang</td>
            <td valign=middle rowspan=2 align=center border=1 bgcolor="#86DECF" size=9 width=10>Satuan</td>
            <td border=1 colspan='.$tdcols.' valign=middle align=center bgcolor="#86DECF" size=9 width=10>Quantity</td>
            
            <td valign=middle rowspan=2 align=center border=1 bgcolor="#86DECF" size=9 width=30>Keterangan</td>
        </tr>
        <tr>
            <td border=1  valign=middle align=center bgcolor="#86DECF" size=9 width=10>TTG</td>
            <td border=1  valign=middle align=center bgcolor="#86DECF" size=9 width=10>TTG Sebelumnya</td>
            <td border=1  valign=middle align=center bgcolor="#86DECF" size=9 width=10>PO</td>
            <td border=1  valign=middle align=center bgcolor="#86DECF" size=9 width=10>Sisa</td>
            '.$tdnya.'
        </tr>';
}else{
    $html = '
    <table width="100%"  >                           
        <tr repeat>
            <td border=1  valign=middle align=center bgcolor="#86DECF" size=9 width=5>No.</td>
            <td border=1  valign=middle align=center bgcolor="#86DECF" size=9 width=30>Kode</td>
            <td border=1  valign=middle align=center bgcolor="#86DECF" size=9 width=60>Nama Barang</td>
            <td valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=10>Satuan</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>Quantity</td>            
            <td valign=middle  align=center border=1 bgcolor="#86DECF" size=9 width=30>Keterangan</td>
        </tr>
        ';   
}

$i= 0;

$sub_total = 0;
$disc = 0;
$biaya_kirim = 0;
$total = 0;
foreach ($secondlevel as $row) {
    $i++;
    if ($row->kode_jenis =='99'){
        $biaya_kirim += $row->total_harga;
    }else{
        $total += $row->total_harga;
    }
    $sub_total += floatval($row->total_harga);
    $html .="<tr>
                <td border=1 align=right size=7>".$i."</td>
                <td border=1 align=center size=7>".$row->kode_barcode."</td>
                <td border=1 align=left size=7>".$row->nama_barang."</td>
                <td border=1 align=center size=7>".$row->satuan."</td>

                <td border=1 align=right size=7>".number_format($row->qty_sebelumnya, 2 ,",", ".")."</td>";

    if ($firstlevel[0]->jenis_ttg =='1'){
    if($row->penyesuaian !='0'){
        $tdpnye = "<td border=1 align=right size=7>".number_format($row->penyesuaian, 2 ,",", ".")."</td>";
    }
        $html .="
                <td border=1 align=right size=7>".number_format($row->ttg_lainya, 2 ,",", ".")."</td>
                <td border=1 align=right size=7>".number_format($row->qty_po, 2 ,",", ".")."</td>
                <td border=1 align=right size=7>".number_format($row->sisa_po, 2 ,",", ".")."</td>
                ".$tdpnye."";
    
    }
    $html .="   <td border=1 align=right size=7>".$row->keterangan."</td>
            </tr>";
}


// // $html .="<tr>
// //             <td colspan=2 border=0001 align=left size=9 style=bold>Disetujui Oleh,</td>
// //             <td colspan=4 border=0100 align=left size=9 style=bold>Diterima Oleh</td>      
// //         </tr>
// //         <tr>
// //             <td colspan=2 height=20 border=0001 align=left size=7 style=bold></td>
// //             <td colspan=4 border=0100 align=left size=7 style=bold></td>      
// //         </tr>
// //         <tr>
// //             <td colspan=2 border=0011 align=left size=9 style=bold>KTU</td>
// //             <td colspan=4 border=0110 align=left size=9 style=bold>Ka. Gudang</td>      
// //         </tr>
//         $html.="
//     </table>";

$html .= '';
$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan PO'.$date.'.pdf','D');
}else{
$p->output('Laporan PO'.$date.'.pdf','I');
}
?>