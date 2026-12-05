<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();

$is_images = '';
if ($first_level[0]->flag == 2) {
   $is_images = '<img align=left src="./img/key_report.jpg" width=35 height=35>';
}
$txt ='<table width="100%" border="0" cellpadding="0" cellspacing="0">
		<tr>
    <td align="center" size=21 border=0 height=7>Laporan Pinjaman Solar</td>
  </tr>
		</table>';
if($first_level[0]->pengembalian =="1"){
	$metode ="Solar";
}else{
	$metode ="Pemotongan BAHP";
}
$txt .= '<table width=40% border="0" cellspacing="0" cellpadding="0">
  
  <tr>
    <td width=35 size=10>Nama PT/Site</td>
    <td width=0>:</td>
    <td width=105 size=10>'.$first_level[0]->kode_pt.'&nbsp; &nbsp;&nbsp;=>&nbsp;&nbsp; '.$first_level[0]->nama_pt.'</td>
	<td width=110 align=right>&nbsp;</td>
  </tr>
  <tr>
    <td width=25 size=10>Nomor Transaksi</td>
    <td width=0>:</td>
    <td width=5 size=10>'.$first_level[0]->notrx.'</td>
  </tr>
  <tr>
    <td width=25 size=10>Tgl</td>
    <td width=0>:</td>
    <td width=5 size=10>'.$first_level[0]->tgl_trx.'</td>
  </tr>
  <tr>
    <td width=25 size=10>Kontraktor</td>
    <td width=0>:</td>
    <td width=5 size=10>'.$first_level[0]->kd_kontraktor.' &nbsp;=>&nbsp;'.$first_level[0]->nama_kontraktor.'</td>
  </tr>
 <tr>
    <td width=25 size=10>Barcode</td>
    <td width=0>:</td>
    <td width=5 size=10>'.$first_level[0]->barcode.' &nbsp;=>&nbsp;'.$first_level[0]->nama_barang.'</td>
  </tr> 
  <tr>
    <td width=25 size=10>Pengembalian</td>
    <td width=0>:</td>
    <td width=5 size=10>'.$metode.'</td>
  </tr> 
   <tr>
    <td width=25 size=10>Keterangan</td>
    <td width=0>:</td>
    <td width=5 size=10>'.$first_level[0]->keterangan.'</td>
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
		
     $txt2 ='<table width="100%" border="1" cellspacing="0" cellpadding="0">
  <tr>
   <td align="center">Ttd Kontraktor</td>
    <td align="center">Disetujui oleh</td>
    <td colspan="2" align="center">Diperiksa oleh</td>
    <td width="19%" align="center">Dibuat oleh</td>
  </tr>
  <tr>
    <td align=center width="18%" height=20></td>
    <td align=center width="20%">'.$approved1.'</td>
    <td align=center width="19%">'.$approved2.'</td>
    <td align=center width="24%">'.$approved3.'</td>
    <td align=center>'.$approved4.'</td>
  </tr>
  <tr>
    <td border=1101 align=center style=bold></td>
    <td border=1101 align=center style=bold>'.$first_level[0]->npk1.'</span></td>
    <td border=1101 align=center style=bold>'.$first_level[0]->npk2.'</td>
    <td border=1101 align=center style=bold>'.$first_level[0]->npk3.'</td>
    <td border=1101 align=center style=bold>'.$first_level[0]->npk4.'</td>
  </tr>
  <tr>
    <td border=0111 align=center></td>
    <td border=0111 align=center>'.$first_level[0]->jbt1.'</td>
    <td border=0111 align=center>'.$first_level[0]->jbt2.'</td>
    <td border=0111 align=center>'.$first_level[0]->jbt3.'</td>
    <td border=0111 align=center>'.$first_level[0]->jbt4.'</td>
  </tr>
</table>'; 
     
$p->setHeader($txt);
$p->setFooter($txt2); 
$p->SetMargins(5,12,5,52);

$p->AddPage('L');
$p->text(2,"",2,'C');
$p->setType('CTK_SOLAR1.1');

//set table heading firman
$html = '
    <table width=100% border=1>                           
    <tr>
    <td width=1 align=center bgcolor="#86DECF" size=12>No</td>
    <td width=34 align=center bgcolor="#86DECF" size=12>Qty</td>
    <td width=33 align=center bgcolor="#86DECF" size=12>Harga</td>
    <td width=29 align=center bgcolor="#86DECF" size=12>Total</td>
  </tr>';
$i= 0;
$i++;
    $html .="<tr>
    <td size=12 align=center>".$i."</td>
    <td size=12 align=right>".number_format($first_level[0]->qty, 0 ,",", ".")."</td>
    <td size=12 align=right>".number_format($first_level[0]->harga, 2 ,",", ".")."</td>
    <td size=12 align=right>".number_format($first_level[0]->total, 2 ,",", ".")."</td>
  </tr>";

$html .="</table>";

$html .= '';

$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('CETAK PINJAMAN SOLAR'.$date.'.pdf','D');
}else{
$p->output('CETAK PINJAMAN SOLAR'.$date.'.pdf','I');
}
?>