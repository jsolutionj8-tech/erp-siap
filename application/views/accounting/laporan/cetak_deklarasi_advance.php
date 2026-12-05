<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();
// Insert a dynamic image from a URL

//set header
$_isW=0;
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
if (strlen($result[0]->tgl_posting) > 0) {
   $is_images = '<img align="right" src="./img/key_report.jpg" width=25 height=25>';
}


$txt = '<table width="100%" align=center>
            <tr>
                <td colspan=5 align=center  size=26 border=0>'.$judul.'</td>
            <tr>
            <tr>
                <td colspan=5 align=center  size=14 border=0>'.$site_fullname['nama_pt'].'</td>
            <tr>
        </table>';

        $approved1='';
        $approved2='';

        if(trim($result[0]->id_approval1) != '' ){
            $this->tool_model->create_approved($result[0]->id_approval1,'Tgl:'.$result[0]->tgl_approval1);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved1 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }
        if(trim($result[0]->id_approval2) !=''){
            $this->tool_model->create_approved($result[0]->id_approval2,$result[0]->tgl_approval2);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved2 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }

       $txt2 ='<table width="100%" border=1>
                <tr>
                    <td border=1 align=center style=bold>Disetujui</td>
                    <td border=1 align=center style=bold>Dibuat oleh</td>
                </tr>
                <tr>
                    <td border=1 height=30 align=center>'.$approved1.'</td>
                    <td border=1 height=30 align=center>'.$approved2.'</td>
                </tr>
                <tr>
                    <td border=1101 align=center style=bold>'.$result[0]->nama1.'</td>
                    <td border=1101 align=center style=bold>'.$result[0]->nama2.'</td>
                </tr>
                <tr>
                    <td border=0111 align=center style=bold>'.$result[0]->jabatan1.'</td>
                    <td border=0111 align=center style=bold>'.$result[0]->jabatan2.'</td>
                </tr>
              </table>'; 

$p->setHeader($txt,$_isW);
$p->setFooter($txt2);   
$p->SetMargins(15,18,15,62);
$p->AddPage('P');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('acc_trans9.1');
//set table heading
$selisih = $result[0]->total_advance - $result[0]->total_deklarasi;
$html = '<table width="100%">                           
            <tr>
                <td height=10 valign=top border=0 size=12 width=65 >No. Pengajuan</td>
                <td width=2 valign=top>:</td>
                <td border=0 valign=top size=12 align=left colspan=2>'.$result[0]->no_advance.'</td>            
            </tr>
            <tr>
                <td height=10 border=0 size=12>Tgl. Transaksi</td>
                <td>:</td>
                <td border=0 size=12 colspan=2>'.date('d/m/Y',strtotime($result[0]->tgl_transaksi)).'</td>            
            </tr>
            <tr>
                <td height=10 valign=top border=0 size=12 width=65 >No. Transaksi</td>
                <td width=2 valign=top>:</td>
                <td border=0 valign=top size=12 align=left colspan=2>'.$result[0]->no_transaksi.'</td>            
            </tr>
            <tr>
                <td height=10 border=0 size=12>NPK Pemohon</td>
                <td>:</td>
                <td border=0 size=12 colspan=2>'.$result[0]->npk_pemohon.'</td>
            </tr>
            <tr>
                <td height=10 border=0 size=12>Nama Pemohon</td>
                <td>:</td>
                <td border=0 size=12 colspan=2>'.$result[0]->nama_pemohon.'</td>
            </tr>
            <tr>
                <td height=10 border=0 size=12>Keterangan</td>
                <td>:</td>
                <td border=0 size=12 colspan=2>'.($result[0]->keterangan == '' ? '-':$result[0]->keterangan).'</td>
            </tr>
            <tr>
                <td height=10 border=0 size=12>Jumlah Pengajuan</td>
                <td>:</td>
                <td border=0 size=12 align=right>'.number_format($result[0]->total_advance, 0, ",", ".").'</td>
                <td></td>
            </tr>
            <tr>
                <td height=10 border=0 size=12>Jumlah Deklarasi</td>
                <td>:</td>
                <td border=0 size=12 align=right>'.number_format($result[0]->total_deklarasi, 0, ",", ".").'</td>
                <td></td>
            </tr>
            <tr>
                <td height=10 border=0 size=11>'.($selisih >= 0 ? 'Uang Yang Dikembalikan Ke Perusahaan' : 'Uang Yang Dikembalikan Ke Karyawan').'</td>
                <td>:</td>
                <td border=0 size=12 align=right width=5%>'.number_format(abs($result[0]->selisih), 0, ",", ".").'</td>
                <td width=95%></td>
            </tr>
            <tr>
                <td height=10 border=0 size=12>Terbilang</td>
                <td>:</td>
                <td border=0 size=12 colspan=2>'.($result[0]->selisih == 0 ? 'Nol rupiah' : to_text($result[0]->selisih).'rupiah').'</td>
            </tr>';

$html .="</table>";
$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Pengajuan ADV'.$date.'.pdf','D');
}else{
$p->output('Pengajuan ADV'.$date.'.pdf','I');
}
?>