<?php ini_set('memory_limit', '-1');
require_once('lib/lib.php');
//require_once(basu_url()'lib/pdf2.inc.php');
$_isW=0;
$aktif=1;
if(date('d/m/Y') > '31/05/2018') {
    $aktif = 0;
}
if(isset($is_w) && $aktif==0) {
    $_isW = $is_w;
}
##INIT PARAM
global $txt;
$print ="";

##PARAM VALIDATION
$p = new PDF();

if($first_level[0]->status_transaksi  == '1'){
    $title='BUKTI PENERIMAAN';
}else{
    $title = 'BUKTI PENGELUARAN';
}
$is_images = '';
if ($first_level[0]->flag == 2) {
   $is_images = '<img align="right" src="./img/key_report.jpg" width=25 height=25>';
}
if ($first_level[0]->flag == 2) {
   $is_images = '<img align="right" src="./img/key_report.jpg" width=25 height=25>';
}
$txt = '<table width="100%" border=0>
            <tr>         
                    <td align=center  colspan=2 size=25 border=0 height=7 >'.$title.'</td>
            </tr> 
            <tr><td>&nbsp;</td></tr>           
        </table>

        <table width="100%" border="0">
            <tr>
                <td colspan=8 style=bold size=13>'.$site_name[0]->nama_pt.'&nbsp;-&nbsp;'.$site_fullname['nama_pt'].'</td>
            </tr>
            <tr>
                <td width=35 size=13>No Transaksi</td>
                <td width=5 size=13>:</td>
                <td colspan=2 size=13>'.$first_level[0]->no_transaksi.'</td>
                <td size=13>Tanggal</td>
                <td size=13>: '.$first_level[0]->tgl_transaksi.'</td>
                
            </tr>
            <tr>
                <td size=13>Kode Perkiraan</td>
                <td size=13>:</td>
                <td colspan=8 size=13>'.$first_level[0]->kode_perkiraan_heading.' &nbsp; '.$first_level[0]->nama_perkiraan.'</td>
                <td colspan=3 align=left size=13>Bagian</td>
                <td size=13>: '.dept_name($first_level[0]->dept).'</td>       
            </tr>
            <tr>
                <td size=13>Keterangan</td>
                <td size=13>:</td>
                <td colspan=2 size=13>'.$first_level[0]->keterangan.'</td>
                <td colspan=6 size=13>&nbsp;</td>
                <td colspan=3 align=left size=13>Kode Activity</td>
                <td width="30px;" size=13>: '.$first_level[0]->kode_activity.'</td>       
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
            $this->tool_model->create_approved($first_level[0]->id_approval3,'Tgl:'.$first_level[0]->tgl_approval3);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved3 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }
        if(trim($first_level[0]->id_approval4) !=''){
            $this->tool_model->create_approved($first_level[0]->id_approval4,'Tgl:'.$first_level[0]->tgl_approval4);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved4 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }
        if(trim($first_level[0]->id_approval5) !=''){
            $this->tool_model->create_approved($first_level[0]->id_approval5,'Tgl:'.$first_level[0]->tgl_approval5);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved5 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }



           $txt2 ='<table width="100%" border=1>
            <tr>
                <td border=1 align=center  style=bold>Diterima</td>
                <td border=1 align=center style=bold>Disetujui</td>
                <td border=1 align=center colspan=2 style=bold>Diperiksa</td>
                <td border=1 align=center  style=bold>Dibuat</td>
            </tr>
            <tr>
                <td border=1 height=30 align=center style=bold>'.$approved1.'</td>
                <td border=1 align=center style=bold>'.$approved2.'</td>
                <td border=1 align=center style=bold>'.$approved3.'</td>
                <td border=1 align=center style=bold>'.$approved4.'</td>
                <td border=1 align=center style=bold>'.$approved5.'</td>
            </tr>
            <tr>
                <td border=1101 align=center style=bold>'.$first_level[0]->nama_npk1.'</td>
                <td border=1101 align=center style=bold>'.$first_level[0]->nama_npk2.'</td>
                <td border=1101 align=center style=bold>'.$first_level[0]->nama_npk3.'</td>
                <td border=1101 align=center style=bold>'.$first_level[0]->nama_npk4.'</td>
                <td border=1101 align=center style=bold>'.$first_level[0]->nama_npk5.'</td>
            </tr>
            <tr>
                <td border=0111 align=center style=bold>'.$first_level[0]->jabatan1.'</td>
                <td border=0111 align=center style=bold>'.$first_level[0]->jabatan2.'</td>
                <td border=0111 align=center style=bold>'.$first_level[0]->jabatan3.'</td>
                <td border=0111 align=center style=bold>'.$first_level[0]->jabatan4.'</td>
                <td border=0111 align=center style=bold>'.$first_level[0]->jabatan5.'</td>
            </tr>
        </table>'; 
       
        
      
$p->setHeader($txt,$_isW);
$p->setFooter($txt2); 
$p->SetMargins(5,12,5,60);
$p->AddPage('L');
$p->text(2,"",2,'C');
$p->setType('Acc_trans2.1');

//set table heading
$html = '
    <table width="100%"  >                           
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=13 width=5>No.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=13 width=50>No. PP</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=13 width=80>Keterangan</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=13 width=30>Jumlah</td>
        </tr>';
$i= 0;
$total = 0;
foreach ($second_level as $row) {
    $i++;
    $html .="<tr>
                <td border=1 align=right size=12>".$i."</td>
                <td border=1 align=center size=12>".$row->no_faktur."</td>
                <td border=1 align=center size=12>".$row->ket."</td>
                <td border=1 align=right size=12>".number_format($row->jumlah,'2',',','.')."</td>
            </tr>";
    $total += $row->jumlah;
}

$html .= "<tr><td>&nbsp;</td></tr>";
$html .="</table>";
$html .= "<table width='100%' border=0>                           
            <tr>
                <td valign=middle align=left size=12 colspan=10>Terbilang&nbsp;: (".terbilang($total).")</td>
                <td valign=middle align=center>
                    <td border=1011 align=right size=12>Total : </td>
                    <td border=1110 align=right size=12>".number_format($total,'2',',','.')."</td>
                </td>
            </tr>
            <tr><td>&nbsp;</td></tr>
        </table>";

// $html .= "<table width='100%'>                           
//             <tr>
//                 <td border=1001 valign=middle align=center size=13>Dibuat</td>
//                 <td border=1 valign=middle align=center size=13>Diperiksa</td>
//                 <td border=1 valign=middle align=center size=13>Disetujui</td>
//                 <td border=1100 valign=middle align=center size=13>Diterima</td>
//             </tr>
//             <tr>
//                 <td height='15px' border=1 valign=middle align=center height=30></td>
//                 <td border=1 valign=middle align=center></td>
//                 <td border=1 valign=middle align=center></td>
//                 <td border=1 valign=middle align=center></td>
//             </tr>
//         </table>";

$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
    $p->output('Laporan Bukti Pengeluaran'.$date.'.pdf','D');
}else{
    $p->output('Laporan Bukti Pengeluaran'.$date.'.pdf','I');
}
?>