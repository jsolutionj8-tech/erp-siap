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
if ($firstlevel[0]->flag == '2') {
   $is_images = '<img align="right" src="./img/key_report.jpg" width=25 height=25>';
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

if ($firstlevel[0]->beban == '2'){    
    $lokasi = 'Asset';
    if ($firstlevel[0]->dept == '4'){
        $jenis_lokasi = 'Station';
    }else{
        $jenis_lokasi = 'Jenis Asset';
    }
}else{
    $lokasi = 'Blok';
    $jenis_lokasi = 'Afdelling';
}
$txt = '<table width="100%" border=0>
            <tr>         
                    <td align=center  colspan=2 size=21 border=0 height=7 >Slip Keluar Barang</td>
            </tr>            
            <tr>
                <td width=25 >&nbsp;</td>
                <td border=0 valign=top align=left size=9>'.$firstlevel[0]->alamat_p1.'</td>
            </tr>
           
        </table>

        <table border="0">
            <tr>
                <td colspan=6 style=bold size=9> Mohon dapat diberikan barang-barang tersebut dibawah ini.</td>
            </tr>
            <tr>
                <td border=0 width=20>Kepada</td>
                <td>:</td>
                <td colspan=2 width=100> '.$firstlevel[0]->nama3.'</td>

                <td>&nbsp;</td>
                <td>SKB No.</td>
                <td >
                    : '.$firstlevel[0]->no_fkb.'
                </td>
            <tr>
                <td border=0>Bagian</td>
                <td>:</td>
                <td >'.$nama_dept.'</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>Tanggal</td>
                <td >
                    : '.$firstlevel[0]->tanggal_fkb.'
                </td>     
            <tr>
            <tr>
                <td border=0>Keterangan</td>
                <td>:</td>
                <td colspan=3>'.$firstlevel[0]->keterangan.'</td>
                <td>'.$is_images.'</td>     
            <tr>
            

        </table>';

$approved1='';
        $approved2='';
        $approved3='';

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


//set footer
$txt2 = '<table>
  <tr>
            <td colspan=6 border=0 align=left size=7 >Keterangan</td>    
        </tr>
        <tr>
            <td  border=0 align=left size=7 >Putih</td>   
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
        <td align=center size=9 style="bold">Disetujui,</td>
        <td align=center size=9 style="bold">Diperiksa,</td>
        <td align=center size=9 style="bold">Pemohon</td>
    <tr>
    <tr>
        <td height=20 align=center>'.$approved1.'</td>
        <td align=center>'.$approved2.'</td>
        <td align=center>'.$approved3.'</td>

    <tr>
    <tr>
        <td align=center size=9>'.$firstlevel[0]->nama1.' <br>'.$firstlevel[0]->bagian_1.'</td>
        <td align=center size=9>'.$firstlevel[0]->nama2.' <br>'.$firstlevel[0]->bagian_2.'</td>
        <td align=center size=9>'.$firstlevel[0]->nama3.' <br>'.$firstlevel[0]->bagian_3.'</td>
    <tr>
</table>  ';
$p->setHeader($txt,$_isW);
$p->setFooter($txt2 );   
$p->SetMargins(5,12,5,70);
$p->AddPage('P');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('Inv_trans5.1');

//set table heading
$html = '
    <table width="100%"  >                           
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=5>No.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=15>'.$jenis_lokasi.'</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=15>'.$lokasi.'</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Barcode</td>';
if($firstlevel[0]->is_mutasi == 't'){
   $html .= '<td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Barcode mutasi</td>'; 
}
$html .='
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=60>Nama Barang</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>Qty</td>
            <td valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=10>Satuan</td>
            <td valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=30>Keterangan</td>
        </tr>';
$i= 0;

$sub_total = 0;
$disc = 0;
$biaya_kirim = 0;
$total = 0;
foreach ($secondlevel as $row) {
    $i++;
    $html .="<tr>
                <td border=1 align=right size=7>".$i."</td>
                <td border=1 align=center size=7>".$row->nama_jenis."</td>
                <td border=1 align=center size=7>".$row->kode_lokasi."</td>
                <td border=1 align=center size=7>".$row->kode_barcode."</td>";
    if($firstlevel[0]->is_mutasi == 't'){
        $html .="   <td border=1 align=center size=7>".$row->kode_barcode_mutasi."</td>";    
    }  
    $html .="          
                <td border=1 align=left size=7>".$row->nama_barang."</td>
                <td border=1 align=right size=7>".number_format($row->jumlah, 2 ,",", ".")."</td>
                <td border=1 align=center size=7>".$row->satuan."</td>
                <td border=1 align=right size=7>".$row->keterangan."</td>
            </tr>";
}




$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan SKB'.$date.'.pdf','D');
}else{
$p->output('Laporan SKB'.$date.'.pdf','I');
}
?>