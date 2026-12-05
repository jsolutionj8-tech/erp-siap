<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();

$is_images = '';
if ($first_level[0]->flag == '2') {
   $is_images = '<img align="right" src="./img/key_report.jpg" width=25 height=25>';
}

$txt = '<table width="100%" border=0>
            <tr>         
                    <td align=center  colspan=2 size=21 border=0 height=7 >Pemutihan Barang</td>
            </tr> 
            <tr>
                <td width=25 >&nbsp;</td>
                <td border=0 valign=top align=left size=9>'.$first_level[0]->nama_pt.'</td>
            </tr>        
        </table>

        <table width="100%" border=0>
            <tr>
                <td width=20>BA No.</td>
                <td width=5>:</td>
                <td colspan=1>'.$first_level[0]->no_ba.'</td>
                <td>'.$is_images.'</td>   
                <td colspan=9>&nbsp;</td>
                <td rowspan=2 size=20>Total</td>
                <td rowspan=2 size=20>
                    : '.number_format($first_level[0]->total, 0 ,",", ".").'
                </td>
            <tr>
                <td>Tanggal</td>
                <td>:</td>
                <td>'.$first_level[0]->tgl_ba.'
                </td>     
            <tr>
            <tr>
                <td>Keterangan</td>
                <td>:</td>
                <td colspan=13>'.$first_level[0]->keterangan.'</td>   
            <tr>
            

        </table>';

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


       $txt2 ='<table>
                      <tr>
            <td colspan=6 border=0 align=left size=7>Keterangan</td>    
        </tr>
        <tr>
            <td  border=0 align=left size=7>Putih</td>   
            <td colspan=5 border=0 align=left size=7>: logistik HO</td>    
        </tr>
         <tr>
            <td  border=0 align=left size=7>Biru</td>   
            <td colspan=5 border=0 align=left size=7>: File Gudang</td>    
        </tr>
         <tr>
            <td  border=0 align=left size= >Kuning</td>   
            <td colspan=5 border=0 align=left size=7 >: File</td>    
        </tr>
            </table>
               <table width="100%" border=1>
                <tr>
                    <td border=1 align=center  style=bold>Disetujui</td>
                    <td border=1 align=center  colspan=2 style=bold>Diperiksa</td>
                </tr>
                <tr>
                    <td border=1 height=30 align=center style=bold>'.$approved1.'</td>
                    <td border=1 align=center style=bold>'.$approved2.'</td>
                    <td border=1 align=center style=bold>'.$approved3.'</td>

                </tr>
                <tr>
                    <td border=1101 align=center style=bold>'.$first_level[0]->nama_fc.'</td>
                    <td border=1101 align=center style=bold>'.$first_level[0]->nama_ktu.'</td>
                    <td border=1101 align=center style=bold>'.$first_level[0]->nama_gudang.'</td>
                </tr>
                <tr>
                    <td border=0111 align=center style=bold>'.$first_level[0]->bagian_1.'</td>
                    <td border=0111 align=center style=bold>'.$first_level[0]->bagian_2.'</td>
                    <td border=0111 align=center style=bold>'.$first_level[0]->bagian_3.'</td>
                </tr>
            </table>
            '; 
$p->setHeader($txt);
$p->setFooter($txt2 );   
$p->SetMargins(5,12,5,80);
$p->AddPage('P');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('Inv_trans7.1');

//set table heading
$html = '
    <table width="100%"  >                           
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=5>No.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=30>Barcode</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=80>Nama Barang</td>
            <td valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=10>Satuan</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>Jumlah</td>
            <td valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=20>Harga</td>
            <td valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=20>Total</td>
        </tr>';
$i= 0;
$grand_total = 0;
foreach ($second_level as $row) {
    $i++;
    $html .="<tr>
                <td border=1 align=right size=7>".$i."</td>
                <td border=1 align=center size=7>".$row->kode_barcode."</td>
                <td border=1 align=left size=7>".$row->nama_barang."</td>
                <td border=1 align=center size=7>".$row->satuan."</td>
                <td border=1 align=right size=7>".number_format($row->jumlah, 2 ,",", ".")."</td>
                <td border=1 align=right size=7>".number_format($row->harga_satuan, 0 ,",", ".")."</td>
                <td border=1 align=right size=7>".number_format($row->harga_total, 0 ,",", ".")."</td>
            </tr>";
    $grand_total += floatval($row->harga_total);
}
$html .="<tr>
            <td border=1 align=right size=7 colspan='6' style='bold'>Grand Total</td>
            <td border=1 align=right size=7>".number_format($grand_total, 0 ,",", ".")."</td>
        </tr>";


// $html .="<tr>
//             <td colspan=2 border=0001 align=left size=9>Disetujui Oleh,</td>
//             <td colspan=2 border=0000 align=left size=9>Diperiksa Oleh,</td> 
//             <td colspan=3 border=0100 align=left size=9></td> 
//         </tr>
//         <tr>
//             <td colspan=2 height=20 border=0001 align=left size=7></td>
//             <td colspan=5 border=0100 align=left size=7></td>      
//         </tr>
//         <tr>
//             <td colspan=2 border=0011 align=left size=9>".$first_level[0]->nama_fc." <br>PROJECT MANAGER</td>
//             <td colspan=2 border=0010 align=left size=9>".$first_level[0]->nama_ktu." <br>KTU</td> 
//             <td colspan=3 border=0110 align=left size=9>".$first_level[0]->nama_gudang." <br>Ka. Gudang</td>      
//         </tr>

//     </table>";

$html .= '';

$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan PemutihanTPM1'.$date.'.pdf','D');
}else{
$p->output('Laporan PemutihanTPM1'.$date.'.pdf','I');
}
?>