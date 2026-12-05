<?php 
$today = date('d/m/Y');
ini_set('memory_limit', '-1');
ini_set('max_execution_time', 0);
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();
// Insert a dynamic image from a URL
//set header
$txt = '<table width="100%" align=center>
            <tr>
                <td height=2></td>
            </tr>
            <tr>
                <td align=center  size=24 border=0>Transaksi Penyesuaian Cuti</td>
            <tr>
            <tr>
                <td height=5></td>
            </tr>
            <tr>
                <td align=left  size=11 border=0>'.$site_name['nama_pt'].'</td>
            <tr>
        </table>
        <table>
            <tr>
                <td align=left  size=10 border=0 width="25px">Tanggal</td>
                <td size=10>:</td>
                <td size=10>'.date("d/m/Y",strtotime($result[0]->insert_date)).'</td>
            <tr>
            <tr>
                <td align=left  size=10 border=0>Nomor</td>
                <td size=10>:</td>
                <td size=10>'.$result[0]->no_adj_cuti.'</td>
            <tr>
            <tr>
                <td align=left  size=10 border=0>Keterangan</td>
                <td size=10>:</td>
                <td size=10>'.$result[0]->keterangan.'</td>
            <tr>
        </table>';

$approved1='';
$approved2='';

if(trim($result[0]->id_approval1) != '' ){
    $this->tool_model->create_approved($result[0]->id_approval1,'Tgl:'.$result[0]->tgl_approval1);
    $path = "./barcode/approved.png";
    $data = file_get_contents($path);

    $base64 = base64_encode($data);
    $approved1 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
}
if(trim($result[0]->id_approval2) !=''){
    $this->tool_model->create_approved($result[0]->id_approval2,$result[0]->tgl_approval2);
    $path = "./barcode/approved.png";
    $data = file_get_contents($path);

    $base64 = base64_encode($data);
    $approved2 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
}

//set footer
$p->setType("pay_trans19.1"); 

$txt2 ='<table width="100%" border=1>
            <tr>
                <td border=1 align=center  style=bold>Disetujui</td>
                <td border=1 align=center  style=bold>Dibuat oleh</td>
            </tr>
            <tr>
                <td border=1 height=30 align=center style=bold>'.$approved1.'</td>
                <td border=1 align=center style=bold>'.$approved2.'</td>
            </tr>
            <tr>
                <td border=1101 align=center style=bold>'.$result[0]->nama_setuju.'</td>
                <td border=1101 align=center style=bold>'.$result[0]->nama_pembuat.'</td>
            </tr>
            <tr>
                <td border=0111 align=center style=bold>'.$result[0]->bagian_2.'</td>
                <td border=0111 align=center style=bold>'.$result[0]->bagian_1.'</td>
            </tr>
        </table>'; 

$p->setHeader($txt);
$p->setFooter($txt2); 
$p->SetMargins(12,12,12,65);
$p->AddPage('L');
$p->setfont('times','',20);
$p->text(2,"",2,'C');


//set table heading
$html = '<table width="100%">                           
         <tr repeat>
            <td  border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=13>No.</td>
            <td  border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=15>Tahun.</td>
            <td  border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=23>NPK.</td>
            <td  border=1 valign=middle align=left bgcolor="#86DECF" size=9>Nama Karyawan</td>
            <td  border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=15>Jumlah Cuti</td>
            <td  border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Jumlah Penyesuaian</td>
         </tr>';
$i=0;
foreach ($result as $row) {
    $i++;
    $html .="<tr>
                <td border=1 align=center size=7>".$i."</td>
                <td border=1 align=center size=7>".$row->tahun."</td>
                <td border=1 align=center size=7>".$row->no_npk."</td>
                <td border=1 align=left size=7>".$row->nama_karyawan."</td>
                <td border=1 align=center size=7>".$row->jml_cuti."</td>
                <td border=1 align=center size=7>".($row->status_adj == 0 ? '-':'+').$row->jml_adj."</td>
            </tr>                   
            ";
} 

$p->htmltable($html);

$date =  date('H:i');
if($print == 'print'){
    $p->output('Laporan Pengajuan Obat'.$date.'.pdf','D');
}else{
    $p->output('Laporan Pengajuan Obat'.$date.'.pdf','I');
}
?>