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
    <td align="center" size=21 border=0 height=7>Laporan Adjustment</td>
  </tr>
		</table>';

$txt .= '<table width=40% border="0" cellspacing="0" cellpadding="0">
  
  <tr>
    <td width=35 size=8>Nama PT/Site</td>
    <td width=0>:</td>
    <td width=105 size=8>'.$first_level[0]->kode_pt.'&nbsp; &nbsp;&nbsp;=>&nbsp;&nbsp; '.$first_level[0]->nama_pt.'</td>
	<td width=110 align=right>'.$is_images.'</td>
  </tr>
  <tr>
    <td width=25 size=8>Nomor Register</td>
    <td width=0>:</td>
    <td width=5 size=8>'.$first_level[0]->noadjust.'</td>
	
  </tr>
  <tr>
    <td width=25 size=8>Tgl Permohonan</td>
    <td width=0>:</td>
    <td width=5 size=8>'.$first_level[0]->tgl.'</td>
  </tr>
   <tr>
    <td width=25 size=8>Periode</td>
    <td width=0>:</td>
    <td width=5 size=8>'.$first_level[0]->tgl_awal.' s/d '.$first_level[0]->tgl_akhir.'</td>
  </tr>
  
</table>';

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
        if(trim($first_level[0]->id_approval3) !=''){
            $this->tool_model->create_approved($first_level[0]->id_approval3,'Tgl:'.$first_level[0]->tgl_approval3);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved3 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
        }
      
		
     $txt2 ='<table width="100%" border="1" cellspacing="0" cellpadding="0">
  <tr>
    <td align="center">Disetujui oleh</td>
    <td align="center">Diperiksa oleh</td>
    <td width="19%" align="center">Dibuat oleh</td>
  </tr>
  <tr>
    <td align=center width="18%" height=20>'.$approved1.'</td>
    <td align=center width="20%">'.$approved2.'</td>
    <td align=center width="19%">'.$approved3.'</td>

  </tr>
  <tr>
    <td border=1101 align=center style=bold>'.$first_level[0]->npk1.'</span></td>
    <td border=1101 align=center style=bold>'.$first_level[0]->npk2.'</td>
    <td border=1101 align=center style=bold>'.$first_level[0]->npk3.'</td>
  </tr>
  <tr>
    <td border=0111 align=center>'.$first_level[0]->jbt1.'</td>
    <td border=0111 align=center>'.$first_level[0]->jbt2.'</td>
    <td border=0111 align=center>'.$first_level[0]->jbt3.'</td>
  </tr>
</table>'; 
     
$p->setHeader($txt);
$p->setFooter($txt2); 
$p->SetMargins(5,12,5,52);

$p->AddPage('L');
$p->text(2,"",2,'C');
$p->setType('RPT_ADJ1.1');

//set table heading firman
$html = '
    <table width="100%" border="1" cellspacing="0" cellpadding="0">
   <tr repeat>
    <td rowspan="2" align="center" valign="middle" size=8 bgcolor="#86DECF">Suplier</td>
    <td rowspan="2" align="center" valign="middle" size=8 bgcolor="#86DECF">Qty</td>
    <td colspan="6" align="center" size=8 bgcolor="#86DECF">Sebelum Adjustment</td>
    <td colspan="6" align="center" size=8 bgcolor="#86DECF">Setelah Adjustment</td>
    <td rowspan="2" size=7 align=center valign="middle" bgcolor="#86DECF">Grand Total<</td>
  </tr>
  <tr repeat>
    <td size=7 align=center bgcolor="#86DECF">Harga</td>
    <td size=7 align=center bgcolor="#86DECF">Subsidi</td>
    <td size=7 align=center bgcolor="#86DECF">Total</td>
    <td size=7 align=center bgcolor="#86DECF">Bongkar Muat</td>
    <td size=7 align=center bgcolor="#86DECF">PPH</td>
    <td size=7 align=center bgcolor="#86DECF">Subtotal</td>
    <td size=7 align=center bgcolor="#86DECF">Harga Adj</td>
    <td size=7 align=center bgcolor="#86DECF">Subsidi Adj</td>
    <td size=7 align=center bgcolor="#86DECF">Total</td>
    <td size=7 align=center bgcolor="#86DECF">Bongkar Muat</td>
    <td size=7 align=center bgcolor="#86DECF">PPH</td>
    <td size=7 align=center bgcolor="#86DECF">Subtotal</td>
  </tr>';
$no= 0;
$tot_qty=0;$tot_harga=0;$tot_subsidi=0;$tot_nya=0;$tot_bmuat=0;$tot_pph=0;$tot_subtotal=0;$tot_harga_adj=0;$tot_sub_adj=0;$tot_adjnya=0;$tot_bmuat_adj =0;$tot_pph_adj=0;$tot_subtot_adj=0;$tot_grand=0;
foreach ($second_level as $row) {
    $no++;
    $harganya = round($row->harga * $row->qty);
    $subsidinya = round($row->subsidi * $row->qty);
    $totalnya = round($harganya + $subsidinya);
    $subtot = $harganya + $subsidinya - round($row->bmuat) - round($row->pph); 
    $subtot_adj = round($row->adj_harga * $row->qty) + round($row->adj_subsidi * $row->qty) - round($row->bmuat_adj) - round($row->pph_adj);
    $grand_total = $subtot_adj - $subtot;
    $html .="<tr>
    
    <td size=7><strong>".$row->nama_suplier."</strong><br>
    norek : ".$row->no_rek."<br>
    a.n : ".$row->nama_rek."<br>
    subsidi : Rp. ".$row->subsidi."<br>
    Harga : Rp. ".$row->harga."
    </td>
    <td align=right size=6>".number_format($row->qty,2 ,",",".")."</td>
    <td align=right size=6>".number_format($harganya,0,"",".")."</td>
    <td align=right size=6>".number_format($subsidinya,0,"",".")."</td>
    <td align=right size=6>".number_format($totalnya,0,",",".")."</td>
    <td align=right size=6>".number_format($row->bmuat,0,",",".")."</td>
    <td align=right size=6>".number_format($row->pph,0,",",".")."</td>
    <td align=right size=6>".number_format($subtot,0,",",".")."</td>
    <td align=right size=6>".number_format($row->adj_harga,0,"",".")."</td>
    <td align=right size=6>".number_format($row->adj_subsidi,0,"",".")."</td>
    <td align=right size=6>".number_format($row->total_adj,0,",",".")."</td>
    <td align=right size=6>".number_format($row->bmuat_adj,0,",",".")."</td>
    <td align=right size=6>".number_format($row->pph_adj,0,",",".")."</td>
    <td align=right size=6>".number_format($subtot_adj,0,",",".")."</td>
    <td align=right size=6>".number_format($grand_total,0,",",".")."</td>
  </tr>
";
$tot_qty        += $row->qty;
$tot_harga      += round($harganya);
$tot_subsidi    += round($subsidinya);
$tot_nya        += round($totalnya);
$tot_bmuat      += round($row->bmuat); 
$tot_pph        += round($row->pph);
$tot_subtotal   += round($subtot);
//$tot_harga_adj  += $row->harga_adj;
//$tot_sub_adj    += $row->subsidi_adj;
$tot_adjnya     += round($row->total_adj);
$tot_bmuat_adj  += round($row->bmuat_adj);
$tot_pph_adj    += round($row->pph_adj);
$tot_subtot_adj += round($subtot_adj);
$tot_grand      += round($grand_total);
}
    
   
$html .='<tr>
    <td size=6 style=bold>Total</td>
    <td size=6 style=bold>'.number_format($tot_qty,2,",",".").'</td>
    <td size=6 style=bold>'.number_format($tot_harga,0,",",".").'</td>
    <td size=6 style=bold>'.number_format($tot_subsidi,0,",",".").'</td>
    <td size=6 style=bold>'.number_format($tot_nya,0,",",".").'</td>
    <td size=6 style=bold>'.number_format($tot_bmuat,0,",",".").'</td>
    <td size=6 style=bold>'.number_format($tot_pph,0,",",".").'</td>
    <td size=6 style=bold>'.number_format($tot_subtotal,0,",",".").'</td>
    <td size=6 style=bold>&nbsp;</td>
    <td size=6 style=bold>&nbsp;</td>
    <td size=6 style=bold>'.number_format($tot_adjnya,0,",",".").'</td>
    <td size=6 style=bold>'.number_format($tot_bmuat_adj,0,",",".").'</td>
    <td size=6 style=bold>'.number_format($tot_pph_adj,0,",",".").'</td>
    <td size=6 style=bold>'.number_format($tot_subtot_adj,0,",",".").'</td>
    <td size=6 style=bold>'.number_format($tot_grand,0,",",".").'</td>
    
  </tr>';
$html .="</table>";

$html .= '';

$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Cetak Adjustment'.$date.'.pdf','D');
}else{
$p->output('Cetak Adjustment'.$date.'.pdf','I');
}
?>