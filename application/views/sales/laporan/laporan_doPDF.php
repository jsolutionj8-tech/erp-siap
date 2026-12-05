<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();
// Insert a dynamic image from a URL

//set header
$_isW = 0;
if(isset($is_w)) {
    $_isW = $is_w;
}

//print_r($first_level);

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


$txt = '<table width="100%">
            <tr> 
                <td width=6>&nbsp;</td>
                <td border=0 margin-top=10 align=left size=9>'.$first_level[0]->kode_pt.'</td>
                <td rowspan=4 border=1 align=center valign=middle size=22 width=80>DELIVERY ORDER</td>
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

        <table>
            <tr>
                <td></td>
            </tr>
            <tr>
                <td border=0 width=20>Tanggal DO</td>
                <td>:</td>
                <td>'.date('d/m/Y', strtotime($first_level[0]->tgl_do)).'</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td width=53></td>
                <td rowspan=5 border=1 width=80 size=9>
                    '.$first_level[0]->nama_suplier.'
                    <br>'.trim($first_level[0]->suplier_alamat1.' '.$first_level[0]->suplier_alamat2).'
                    <br>Telp. '.trim($first_level[0]->telpon).'
                </td>
            <tr>
                <td border=0>SO No.</td>
                <td>:</td>
                <td colspan=3>'.$first_level[0]->no_so.'</td>
                <td>'.$is_images.'</td>
            <tr>
            <tr>
                <td border=0>DO No.</td>
                <td>:</td>
                <td colspan=3>'.$first_level[0]->no_do.'</td>
                <td></td>
            <tr>
            <tr>
                <td border=1001>Kirim Ke</td>
                <td border=1000>:</td>
                <td border=1200 colspan=3></td>
                <td></td>
            <tr>
            <tr>
                <td border=0101 colspan=5>'.$first_level[0]->heading_alamat1.'</td>
            <tr>
            <tr>
                <td border=0101 colspan=5>'.$first_level[0]->heading_alamat2.'</td>
            <tr>
            <tr>
                <td border=0111 colspan=5>'.$first_level[0]->heading_alamat3.'</td>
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




       $txt2 ='
               <table width="100%" border=1>
                <tr>
                    <td border=1 align=center  style=bold>Disetujui</td>
                    <td border=1 align=center  style=bold>Diperiksa oleh</td>
                    <td border=1 align=center  style=bold>Dibuat oleh</td>
                </tr>
                <tr>
                    <td border=1 height=30 align=center style=bold>'.$approved1.'</td>
                    <td border=1 align=center style=bold>'.$approved2.'</td>
                    <td border=1 align=center style=bold>'.$approved3.'</td>
                </tr>
                <tr>
                    <td border=1101 align=center style=bold>'.$first_level[0]->setuju_nama.'</td>
                    <td border=1101 align=center style=bold>'.$first_level[0]->periksa_nama.'</td>
                    <td border=1101 align=center style=bold>'.$first_level[0]->posting_nama.'</td>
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
$p->setType('Sal_trans2.1');
//set table heading
$html = '
    <table width="100%"  >                           
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>No.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=65>Keterangan.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Qty</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Unit</td>
        </tr>';
$i= 0;

$sub_total = 0;
$disc = 0;
$vat = 0;
$total = 0;
foreach ($second_level as $row) {
    $i++;
    $html .="<tr>
                <td border=1 align=center size=8>".$i."</td>
                <td border=1 align=center size=8 width=100>".strtoupper($row->nama_produk)."</td>
                <td border=1 align=right size=8 width=20>".number_format($row->jumlah, 2, ",", ".")."</td>
                <td border=1 align=center size=8 width=10>".strtoupper($row->satuan)."</td>
            </tr>";
}
$html .="</table>";
$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan DO'.$date.'.pdf','D');
}else{
$p->output('Laporan DO'.$date.'.pdf','I');
}
?>