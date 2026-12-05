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
                <td colspan=5 align=center  size=26 border=0>Pengambilan Cuti Besar</td>
            <tr>
            
        </table>';
//set footer
$p->setType("pay_trans18.1"); 
   $approved1='';
$approved2='';
$approved3='';
$approved4='';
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
if(trim($result[0]->id_approval3) !=''){
    $this->tool_model->create_approved($result[0]->id_approval3,'Tgl:'.$result[0]->tgl_approval3);
    $path = "./barcode/approved.png";
    $data = file_get_contents($path);

    $base64 = base64_encode($data);
    $approved3 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
}


        $txt2 ='
               <table width="100%" border=1>
               <tr>
                    <td colspan=4 border=0 height=30></td>
               </tr>
                <tr>
                    <td border=1 align=center  style=bold>Disetujui</td>
                    <td border=1 align=center  style=bold>Disetujui</td>
                    <td border=1 align=center  style=bold>Pemohon</td>
                </tr>
                <tr>
                    <td border=1 height=20 align=center style=bold>'.$approved1.'</td>
                    <td border=1 align=center style=bold>'.$approved2.'</td>
                    <td border=1 align=center style=bold>'.$approved3.'</td>
                </tr>
                <tr>
                    <td border=1101 align=center style=bold>'.$result[0]->nama_setuju.'</td>
                    <td border=1101 align=center style=bold>'.$result[0]->nama_atasan.'</td>
                    <td border=1101 align=center style=bold>'.$result[0]->nama_karyawan.'</td>
                </tr>
                <tr>
                    <td border=0111 align=center style=bold>'.$result[0]->jabatan_setuju.'</td>
                    <td border=0111 align=center style=bold>'.$result[0]->jabatan_atasan.'</td>
                    <td border=0111 align=center style=bold>'.$result[0]->jabatan_pemohon.'</td>
                </tr>
            </table>'; 
        $p->setHeader($txt);
        $p->setFooter($txt2);
$p->SetMargins(5,12,5,80);
$p->AddPage('P','custom');
$p->setfont('times','',20);
$p->text(2,"",2,'C');


//set table heading
$html = '
    <table width="100%"  >                           
        <tr  >
            <td height=9 border=0 size=9 width=30 >No. Transaksi</td>
            <td border=0 size=9 >: '.$result[0]->no_transaksi.'</td>           
        </tr>
        <tr  >
            <td height=9 border=0 size=9 width=30 >Nama</td>
            <td border=0 size=9 >: '.$result[0]->nama_karyawan.'</td>           
        </tr>
        <tr  >
            <td height=9 border=0 size=9 width=30 >Periode cuti</td>
            <td border=0 size=9 >: '.$result[0]->periode_awal.' sd '.$result[0]->periode_akhir.'</td>           
        </tr>
        <tr  >
            <td height=9 border=0 size=9 width=30 >Tgl. Transaksi</td>
            <td border=0 size=9 >: '.$result[0]->tgl_transaksi.'</td>           
        </tr>
        <tr  >
            <td height=9 border=0 size=9 width=30 >Nilai</td>
            <td border=0 size=9 >: '.number_format($result[0]->total,0,',','.').'</td>           
        </tr>
        <tr  >
            <td height=9 border=0 size=9 width=30 >Terbilang</td>
            <td border=0 size=9 >: '.$this->tool_model->to_text($result[0]->total).' rupiah</td>           
        </tr>
        <tr>
            <td colspan=2 height=12></td>
        </tr>        
        ';
// $html.='<table width="100%">
//         <tr>
//             <td border=1 size=7 align=right height=7 align=center  valign=middle>Pemohon</td>
//             <td border=1 size=7 align=right height=7 align=center  valign=middle>Atasan</td> 
//             <td border=1 size=7 align=right height=7  align=center  valign=middle>HRD</td>            
//         </tr>
//         <tr>
//             <td border=1 size=7 align=right height=15  align=left  valign=top></td>
//             <td border=1 size=7 align=right height=7  align=left  valign=middle></td> 
//             <td border=1 size=7 align=right height=7  align=left  valign=middle></td>            
//         </tr>';
$p->htmltable($html);



$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan Pengambilan Cuti Besar'.$date.'.pdf','D');
}else{
$p->output('Laporan Pengambilan Cuti Besar'.$date.'.pdf','I');
}
?>