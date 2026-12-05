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
if (strlen($first_level[0]->flag) == '2') {
   $is_images = '<img align="right" src="./img/key_report.jpg" width=25 height=25>';
}


if ($first_level[0]->dept == '1'){
    $nama_dept ="TANAMAN";
}elseif ($first_level[0]->dept == '2'){
    $nama_dept="TEKNIK";
}elseif ($first_level[0]->dept == '3'){
    $nama_dept="UMUM";
}elseif ($first_level[0]->dept == '4'){
    $nama_dept ="PABRIK";
}elseif ($first_level[0]->dept == '5'){
    $nama_dept ="CSR";
}else{
    $nama_dept ="";
}
$txt = '<table width="100%" border=0>
            <tr>         
                    <td align=center  colspan=2 size=21 border=0 height=7 >Slip Permintaan Barang</td>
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
                <td colspan=2>'.$first_level[0]->nama_pemohon.'</td>
                <td colspan=9>&nbsp;</td>
                <td>SPB No.</td>
                <td >
                    : '.$first_level[0]->no_fpb.'
                </td>
            <tr>
                <td>Bagian</td>
                <td>:</td>
                <td colspan=2>'.$first_level[0]->dept.'&nbsp;'.$nama_dept.'</td>
                <td colspan=9>&nbsp;</td>
                <td>Tanggal</td>
                <td >
                    : '.$first_level[0]->tgl_fpb.'
                </td>     
            <tr>
            <tr>
                <td>Keterangan</td>
                <td>:</td>
                <td colspan=13>'.$first_level[0]->keterangan.'</td>   
            <tr>
            

        </table>';

$txt2 ='';
$p->setHeader($txt,$_isW);
$p->setFooter($txt2 );   
$p->SetMargins(5,12,5,15);
$p->AddPage('P');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('Inv_trans5.1');

//set table heading
$html = '
    <table width="100%"  >                           
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=5>No.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=5>Lokasi.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=30>Kode</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=80>Nama Barang</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>Qty</td>
            <td valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=10>Satuan</td>
            <td valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=30>Keterangan</td>
        </tr>';
$i= 0;

$sub_total = 0;
$disc = 0;
$biaya_kirim = 0;
$total = 0;
foreach ($second_level as $row) {
    $i++;
    $html .="<tr>
                <td border=1 align=right size=7>".$i."</td>
                <td border=1 align=center size=7>".$row->lokasi.'=='.$_isW."</td>
                <td border=1 align=center size=7>".$row->kode_barcode."</td>
                <td border=1 align=left size=7>".$row->nama_barang."</td>
                <td border=1 align=right size=7>".number_format($row->jumlah, 2 ,",", ".")."</td>
                <td border=1 align=center size=7>".$row->satuan."</td>
                <td border=1 align=right size=7>".$row->keterangan."</td>
            </tr>";
}


$html .="<tr>
            <td colspan=3 border=0001 align=left size=9 style=bold>Diperikas Oleh,</td>
            <td colspan=2 border=0000 align=left size=9 style=bold>Disetujui Oleh</td> 
            <td colspan=2 border=0100 align=left size=9 style=bold>Pemohon</td> 
        </tr>
        <tr>
            <td colspan=2 height=20 border=0001 align=left size=7 style=bold></td>
            <td colspan=5 border=0100 align=left size=7 style=bold></td>      
        </tr>
        <tr>
            <td colspan=3 border=0011 align=left size=9 style=bold>".$first_level[0]->nama_ktu." <br>KTU</td>
            <td colspan=2 border=0010 align=left size=9 style=bold>".$first_level[0]->nama_atasan." <br>Atasan</td> 
            <td colspan=2 border=0110 align=left size=9 style=bold>".$first_level[0]->nama_pemohon."</td>      
        </tr>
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
    </table>";

$html .= '';

$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan SPB'.$date.'.pdf','D');
}else{
$p->output('Laporan SPB'.$date.'.pdf','I');
}
?>