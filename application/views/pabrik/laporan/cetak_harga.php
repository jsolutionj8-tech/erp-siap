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
			<td>&nbsp;</td>
		</tr>
		<tr>
    <td align="center" size=21 border=0 height=7>Laporan Setup Harga</td>
  </tr>
		</table>';
$txt .= '<table width=100% border="0" cellspacing="0" cellpadding="0">
  <tr>
			<td>&nbsp;</td>
			<td>&nbsp;</td>
			<td>&nbsp;</td>
</tr>
  <tr>
    <td width=5 size=10>Nama PT</td>
    <td width=0 size=10>:</td>
    <td width=180 size=10>'.$first_level[0]->nama_pt.' => '.$first_level[0]->kode_pt.'</td>

  </tr>
  <tr>
    <td width=1 size=10>Tanggal</td>
    <td width=0 size=10>:</td>
    <td width=2 size=10>'.$first_level[0]->tanggal.'</td>

  </tr>';
  if($first_level[0]->lokasi =='1'){
	  $lokasi ='External';
  }
  else
  { $lokasi ='Internal'; }
  $txt .='<tr>
    <td width=1 size=10>Lokasi</td>
    <td width=0 size=10>:</td>
    <td width=5 size=10>'.$lokasi.'</td>

  </tr>
  
</table>';
$txt .='<table width="100%" border="1" cellspacing="0" cellpadding="0">
  <tr>
    <td width=5 bgcolor="#86DECF">No</td>
    <td bgcolor="#86DECF">Tgl Berlaku</td>
    <td bgcolor="#86DECF">Harga</td>
    <td bgcolor="#86DECF">Status</td>
  </tr>';
  $no=0;
  foreach($first_level as $row){
 $no++;
 if($row->is_approved =='f')
 { $status ="Belum Di Approve"; }
 else
 { $status ="Sudah Di Approve";}
  $txt .='<tr>
    <td>'.$no.'</td>
    <td>'.$row->tanggal.'</td>
    <td>Rp. '.number_format($row->harga,2 ,",", ".").'</td>
    <td>'.$status.'</td>
  </tr>';
   }
 
$txt .= '</table>';
		$approved1='';
        $approved2='';
        $approved3='';
        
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
       
        
$txt2 ='<table width="100%" border="0" cellspacing="0" cellpadding="0" border="1">
 <tr>
    <td width="24%" align="center">Disetujui oleh</td>
    
    <td width="37%" align="center">Diperiksa oleh</td>
    
  </tr>
  <tr>
    <td width="24%" align="center" height=18>'.$approved1.'</td>
    
    <td width="37%" align="center">'.$approved2.'</td>
    
 
  </tr>
  <tr>
    <td border=1101 align=center style=bold>'.$first_level[0]->npk1.'</td>
    
    <td border=1101 align=center style=bold>'.$first_level[0]->npk2.'</td>
 
  </tr>
  <tr>
    <td border=0111 align=center>'.$first_level[0]->jbt1.'</td>
    <td border=0111 align=center>'.$first_level[0]->jbt2.'</td>

  </tr>
</table>';
ob_end_clean();
//$p->htmltable($html);  
$p->setHeader($txt);
$p->setFooter($txt2);
$p->SetMargins(5,12,5,45);
//$p->SetMargins(5,12,5,42);

$p->AddPage('P');
$p->text(2,"",2,'C');
$p->setfont('times','',10);
$p->setType('CTK_HRG1.1');

//set table heading firman
$date =  date('H:i');
if($print == 'print'){
$p->output('Cetak Tiket'.$date.'.pdf','D');
}else{
$p->output('Cetak Tiket'.$date.'.pdf','I');
}
?>