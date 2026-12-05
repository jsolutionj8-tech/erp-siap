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
$data['site_id'] = $first_level[0]->kode_pt;
$site= $this->accounting_model->model_list_accounting_pt_name($data);
$site_fullname = $this->accounting_model->getSiteFullName($first_level[0]->kode_pt);
$is_images = '';
if (strlen($first_level[0]->tgl_posting) > 0) {
   $is_images = '<img align="right" src="./img/key_report.jpg" width=25 height=25>';
}

$txt = '<table width="100%" align=center>
                <tr>
                    <td align=center  size=22 border=0>SLIP PENGANTAR BARANG</td>
                <tr>
                <td border=0 align=center size=9 height=15>'.$site[0]->nama_pt.' - '.$site_fullname['nama_pt'].'</td>
            </table>

        <table>
            <tr>
                <td border=0>No. DO</td>
                <td>:</td>
                <td colspan=3>'.$first_level[0]->no_do.'</td>
                <td>'.$is_images.'</td>
                <td colspan=2>----> Buyer</td>
                <td>:</td>
                <td>'.$first_level[0]->nama_suplier.'</td>
                <td></td>
            </tr>
            <tr>
                <td border=0>No Transaksi</td>
                <td>:</td>
                <td colspan=3>'.$first_level[0]->no_sj.'</td>
                <td></td>
            </tr>
            <tr>
                <td border=0>Tanggal</td>
                <td>:</td>
                <td colspan=3>'.$first_level[0]->tgl_sj.'</td>
                <td></td>
            </tr>
            <tr>
                <td border=0>No. Mobil</td>
                <td>:</td>
                <td colspan=3>'.$first_level[0]->no_mobil.'</td>
                <td>&nbsp;</td>
                <td colspan=2>----> Nama Supir/Transportir</td>
                <td>:</td>
                <td>'.$first_level[0]->supir_nama.'</td>
                <td></td>             
            <tr>
        </table>  ';
    //set footer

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
$p->SetMargins(5,12,5,60);
$p->AddPage('P');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('Sal_trans.3.1');
//set table heading
$html = '
    <table width="100%"  >                           
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>No.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Lokasi.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Bulan</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Tahun</td>
            <td valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=30>Jumlah Janjang</td>
            <td valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=30>Brondolan (KG)</td>
            <td valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=50>Keterangan</td>
        </tr>';
$i= 0;
$total = 0;
$brondolan = 0;
foreach ($second_level as $row) {
    $i++;
    $html .="<tr>
                <td border=1 align=center size=7>".$i."</td>
                <td border=1 align=center size=7>".$row->lokasi."</td>
                <td border=1 align=right size=7>".$row->bulan."</td>
                <td border=1 align=right size=7>".$row->tahun."</td>
                <td border=1 align=right size=7>".number_format($row->jumlah, 2, ",", ".")."</td>
                <td border=1 align=right size=7>".number_format($row->brondolan, 2, ",", ".")."</td>
                <td border=1 align=right size=7>".$row->keterangan. "</td>
            </tr>";
    $total += floatval($row->jumlah);
    $brondolan += floatval($row->brondolan);
}



$html .="<tr>
            <td colspan=4 border=0 align=right size=8 style=bold>TOTAL</td>
            <td border=0010 align=right size=8 style=bold>".number_format($total, 2, ",", "."). "</td>
            <td border=0010 align=right size=8 style=bold>".number_format($brondolan, 2, ",", "."). "</td>
        </tr>
    </table>";

$html .= '<table>
            <tr>
                <td></td>
            </tr>
        </table>';
$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan SJ'.$date.'.pdf','D');
}else{
$p->output('Laporan SJ'.$date.'.pdf','I');
}
?>