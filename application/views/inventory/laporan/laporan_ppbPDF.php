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
if ($first_level[0]->flag == 2) {
   $is_images = '<img align="right" src="./img/key_report.jpg" width=25 height=25>';
}


if ($first_level[0]->lokasi == 1){
    $nama_lokasi = "HO";
}else if ($first_level[0]->lokasi == 2){
    $nama_lokasi = "SITE";
}


if ($first_level[0]->dept == 1){
    $nama_dept ="TANAMAN";
}else if ($first_level[0]->dept == 2){
    $nama_dept="TEKNIK";
}else if ($first_level[0]->dept == 3){
    $nama_dept="UMUM";
}else if ($first_level[0]->dept == 4){
    $nama_dept ="PABRIK";
}else if ($first_level[0]->dept == 5){
    $nama_dept ="CSR";
}else{
    $nama_dept ="";
}

$txt = '<table width="100%" border=0>
            <tr>         
                    <td align=center  colspan=2 size=21 border=0 height=7 >Permohonan Pembelian Barang</td>
            </tr> 
            <tr><td>&nbsp;</td></tr>           
        </table>

        <table width="100%" border="0">
            <tr>
                <td colspan=8 style=bold size=9> Mohon dapat diberikan barang-barang tersebut dibawah ini.</td>
            </tr>
            <tr>
                <td width=20>Kepada</td>
                <td width=5>:</td>
                <td colspan=2>BAGIAN PROCUREMENT</td>
                <td colspan=9>&nbsp;</td>
                <td>PPB No.</td>
                <td>
                    : '.$first_level[0]->no_ppb.'
                </td>
                
            </tr>
            <tr>
                <td>Domisili</td>
                <td>:</td>
                <td colspan=2>'.$nama_lokasi.'</td>
                <td colspan=9>&nbsp;</td>
                <td>Tanggal</td>
                <td >
                    : '.$first_level[0]->tgl_ppb.'
                </td>       
            </tr>
            <tr>
                <td>Lokasi</td>
                <td>:</td>
                <td colspan=2>['.$first_level[0]->dept.']&nbsp;'.$nama_dept.'</td>
                <td>'.$is_images.'</td>  
            </tr>
            <tr>
                <td>Keterangan</td>
                <td>:</td>
                <td colspan=13>'.$first_level[0]->keterangan.'</td>   
            <tr>
            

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



       $txt2 ='<table>
                    <tr>
                        <td align=left size=7 >Putih</td>   
                        <td colspan=5 border=0 align=left size=7 >: logistik HO</td>    
                    </tr>
                     <tr>
                        <td  border=0 align=left size=7 >Biru</td>   
                        <td colspan=5 border=0 align=left size=7 >: File Gudang</td>    
                    </tr>
                     <tr>
                        <td  border=0 align=left size= >Kuning</td>   
                        <td colspan=5 border=0 align=left size=7 >: File Afdelling</td>    
                    </tr>
                </table>
               <table width="100%" border=1>
                <tr>
                    <td border=1 align=center  colspan=4 style=bold>Disetujui</td>
                    <td border=1 align=center  style=bold>Dibuat oleh</td>
                </tr>
                <tr>
                    <td border=1 height=30 align=center style=bold>'.$approved1.'</td>
                    <td border=1 align=center style=bold>'.$approved2.'</td>
                    <td border=1 align=center style=bold>'.$approved3.'</td>
                    <td border=1 align=center style=bold>'.$approved4.'</td>
                    <td border=1 align=center style=bold>'.$approved5.'</td>
                </tr>
                <tr>
                    <td border=1101 align=center style=bold>'.$first_level[0]->nama_dir.'</td>
                    <td border=1101 align=center style=bold>'.$first_level[0]->nama_gm.'</td>
                    <td border=1101 align=center style=bold>'.$first_level[0]->nama_fc.'</td>
                    <td border=1101 align=center style=bold>'.$first_level[0]->nama_mng.'</td>
                    <td border=1101 align=center style=bold>'.$first_level[0]->nama_req.'</td>
                </tr>
                <tr>
                    <td border=0111 align=center style=bold>'.$first_level[0]->bagian_dir.'</td>
                    <td border=0111 align=center style=bold>'.$first_level[0]->bagian_gm.'</td>
                    <td border=0111 align=center style=bold>'.$first_level[0]->bagian_fc.'</td>
                    <td border=0111 align=center style=bold>'.$first_level[0]->bagian_mng.'</td>
                    <td border=0111 align=center style=bold>'.$first_level[0]->bagian_req.'</td>
                </tr>
            </table>'; 
     
$p->setHeader($txt,$_isW);
$p->setFooter($txt2); 
$p->SetMargins(5,12,5,75);
$p->AddPage('P');
$p->text(2,"",2,'C');
$p->setType('Inv_trans1.1');

//set table heading
$html = '
    <table width="100%"  >                           
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=5>No.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=50>Kode Barcode.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Jenis</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Kode</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=80>Nama Barang</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>Qty</td>
            <td valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=10>Satuan</td>
        </tr>';
$i= 0;
foreach ($second_level as $row) {
    $i++;
    $html .="<tr>
                <td border=1 align=right size=7>".$i."</td>
                <td border=1 align=center size=7>".$row->kode_barcode."</td>
                <td border=1 align=center size=7>".$row->kode_jenis."</td>
                <td border=1 align=center size=7>".$row->kode_barang."</td>
                <td border=1 align=left size=7>".$row->nama_barang."</td>
                <td border=1 align=right size=7>".number_format($row->jumlah, 2 ,",", ".")."</td>
                <td border=1 align=center size=7>".$row->satuan."</td>
            </tr>";
}

$html .="</table>";

// $html .="<table width='100%'>
//         <tr>
//             <td border=1001 align=left size=9 style=bold width=140>Request oleh,</td>
//             <td border=1100 align=left size=9 style=bold width=60>Disetujui oleh,</td> 
//         </tr>
//         <tr>
//             <td border=0001 align=left size=9 height=15></td>
//             <td border=0100 align=left size=9></td> 
//         </tr>
//         <tr>
//             <td border=0001 align=left size=9 style=bold>".$first_level[0]->nama_req."</td>
//             <td border=0100 align=left size=9 style=bold>".$first_level[0]->nama_mng."</td> 
//         </tr>
//         <tr>
//             <td border=0001 align=left size=9 style=bold>".$first_level[0]->bagian_req."</td>
//             <td border=0100 align=left size=9 style=bold>".$first_level[0]->bagian_mng."</td> 
//         </tr>
//         <tr>
//             <td border=0001 align=left size=9 height=15></td>
//             <td border=0100 align=left size=9></td> 
//         </tr>
//         <tr>
//             <td border=0001 align=left size=9></td>
//             <td border=0100 align=left size=9 style=bold>".$first_level[0]->nama_fc."</td> 
//         </tr>
//         <tr>
//             <td border=0001 align=left size=9></td>
//             <td border=0100 align=left size=9 style=bold>".$first_level[0]->bagian_fc."</td> 
//         </tr>
//         <tr>
//             <td border=0001 align=left size=9 height=15></td>
//             <td border=0100 align=left size=9></td> 
//         </tr>
//         <tr>
//             <td border=0001 align=left size=9></td>
//             <td border=0100 align=left size=9 style=bold>".$first_level[0]->nama_gm."</td> 
//         </tr>
//         <tr>
//             <td border=0001 align=left size=9></td>
//             <td border=0100 align=left size=9 style=bold>".$first_level[0]->bagian_gm."</td> 
//         </tr>
//         <tr>
//             <td border=0001 align=left size=9 height=15></td>
//             <td border=0100 align=left size=9></td> 
//         </tr>
//         <tr>
//             <td border=0001 align=left size=9></td>
//             <td border=0100 align=left size=9 style=bold>".$first_level[0]->nama_dir."</td> 
//         </tr>
//         <tr>
//             <td border=0011 align=left size=9></td>
//             <td border=0110 align=left size=9 style=bold>".$first_level[0]->bagian_dir."</td> 
//         </tr>
//         <tr>
//             <td border=1 colspan=6 border=0 align=left size=7 >Keterangan</td>    
//         </tr>
//     </table>
//     <table>
//         <tr>
//             <td align=left size=7 >Putih</td>   
//             <td colspan=5 border=0 align=left size=7 >: logistik HO</td>    
//         </tr>
//          <tr>
//             <td  border=0 align=left size=7 >Biru</td>   
//             <td colspan=5 border=0 align=left size=7 >: File Gudang</td>    
//         </tr>
//          <tr>
//             <td  border=0 align=left size= >Kuning</td>   
//             <td colspan=5 border=0 align=left size=7 >: File Afdelling</td>    
//         </tr>
//     </table>";

$html .= '';

$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan PPB'.$date.'.pdf','D');
}else{
$p->output('Laporan PPB'.$date.'.pdf','I');
}
?>