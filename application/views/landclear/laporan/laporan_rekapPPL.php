<?php 
ini_set('memory_limit', '-1');
ini_set('max_execution_time', 0);
//require_once(basu_url()'lib/pdf2.inc.php');

if ($export == 'excel'){
  header("Content-type: application/vnd-ms-excel");
  header("Content-Disposition: attachment; filename=laporan PPL rekap.xls");
  $size = 'size=9';
  $size2 = 'size=9';
} else {
  ##INIT PARAM
  $size = 'size=5';
  $size2 = 'size=7';
  global $txt;
  $print ="";
  ##PARAM VALIDATION
  $_isW = 0;
  if(isset($is_w)) {
      $_isW = $is_w;
  }

  $p = new PDF();
  $txt ='<table width=100% cellpadding=0 cellspacing=0>
          <tr>
              <td align=center size=18 border=0 height=7>Laporan Rekap Persetujuan Dana Pembebasan Lahan</td>
          </tr>
         </table>';
  $p->setHeader($txt,$_isW);
  $p->setFooter(''); 
  //$p->SetMargins(5,12,5,75);
  $p->setHeader($txt);
  $p->setFooter(''); 
  //$p->SetMargins(5,12,5,75);
  $p->SetMargins(5,15,5,20);
  $p->AddPage('L');
  $p->text(2,"",2,'C');
  $p->setType('RPT_PPL1.1');
  $totA=0;
  $totB=0;
}

//set table heading firman
$html ='<table width=100% border=1 cellspacing=0 cellpadding=0>
          <tr bgcolor="#86DECF">
            <td rowspan=2 width=2 align=center '.$size2.'>No</td>
            <td rowspan=2 '.$size2.' width=25>No Permohonan</td>
        	  <td rowspan=2 '.$size2.' width=25>No Persetujuan</td>
            <td rowspan=2 '.$size2.' width=10 align=center>Tanggal</td>
            <td rowspan=2 '.$size2.' width=20 align=right>Total Disetujui</td>
            <td rowspan=2 '.$size2.' width=20 align=right>Total Tidak Disetujui</td>
            <td colspan=3 '.$size2.' align=center>Voucher</td>
            <td colspan=3 '.$size2.' align=center>BPU</td>
          </tr>
          <tr bgcolor="#86DECF">
            <td '.$size2.' width=25>No</td>
            <td '.$size2.' width=10 align=center>Tanggal</td>
            <td '.$size2.'>Keterangan</td>
            <td '.$size2.' width=25>No</td>
            <td '.$size2.' width=10 align=center>Tgl. Dok.</td>
            <td '.$size2.' width=10 align=center>Tgl. Realisasi</td>
          </tr>';

$i=0;
$arr0 = array();
foreach ($first_level as $row) {
    $i++;
	 if (!in_array($row->kode_pt, $arr0)) {
      $html .='<tr>
                  <td colspan=12 border=1 style=bold '.$size.'>Kebun : '.$row->nama_pt.'</td>
               </tr>
               <tr>
                 <td border=1 width=1 align=center '.$size.'>'.$i.'</td>
                 <td border=1 '.$size.'>'.$row->no_permohonan.'</td>
        		     <td border=1 '.$size.'>'.$row->noreg.'</td>
                 <td border=1 '.$size.' align=center>'.date('d/m/Y',strtotime($row->tgl)).'</td>
                 <td border=1 '.$size.' align=right>'.number_format($row->tot_biaya_setuju,2 ,",", ".").'</td>
                 <td border=1 '.$size.' align=right>'.number_format($row->tot_biaya_tdk_setuju,2 ,",", ".").'</td>
                 <td border=1 '.$size.'>'.$row->no_vc.'</td>
                 <td border=1 '.$size.'>'.(date('d/m/Y',strtotime($row->tgl_vc)) <= '01/01/1970' ? '' : date('d/m/Y',strtotime($row->tgl_vc))).'</td>
                 <td border=1 '.$size.'>'.$row->ket_vc.'</td>
                 <td border=1 '.$size.'>'.$row->no_bpu.'</td>
                 <td border=1 '.$size.'>'.(date('d/m/Y',strtotime($row->tgl_bpu)) <= '01/01/1970' ? '' : date('d/m/Y',strtotime($row->tgl_bpu))).'</td>
                 <td border=1 '.$size.'>'.(date('d/m/Y',strtotime($row->tgl_realisasi)) <= '01/01/1970' ? '' : date('d/m/Y',strtotime($row->tgl_realisasi))).'</td>
               </tr>';
   }else{
      $html .='<tr>
                  <td border=1 '.$size.' width=1 align=center>'.$i.'</td>
                  <td border=1 '.$size.'>'.$row->no_permohonan.'</td>
          		    <td border=1 '.$size.'>'.$row->noreg.'</td>
                  <td border=1 '.$size.' align=center>'.date('d/m/Y',strtotime($row->tgl)).'</td>
                  <td border=1 '.$size.' align=right>'.number_format($row->tot_biaya_setuju,2 ,",", ".").'</td>
                  <td border=1 '.$size.' align=right>'.number_format($row->tot_biaya_tdk_setuju,2 ,",", ".").'</td>
                  <td border=1 '.$size.'>'.$row->no_vc.'</td>
                 <td border=1 '.$size.'>'.(date('d/m/Y',strtotime($row->tgl_vc)) <= '01/01/1970' ? '' : date('d/m/Y',strtotime($row->tgl_vc))).'</td>
                 <td border=1 '.$size.'>'.$row->ket_vc.'</td>
                 <td border=1 '.$size.'>'.$row->no_bpu.'</td>
                 <td border=1 '.$size.'>'.(date('d/m/Y',strtotime($row->tgl_bpu)) <= '01/01/1970' ? '' : date('d/m/Y',strtotime($row->tgl_bpu))).'</td>
                 <td border=1 '.$size.'>'.(date('d/m/Y',strtotime($row->tgl_realisasi)) <= '01/01/1970' ? '' : date('d/m/Y',strtotime($row->tgl_realisasi))).'</td>
                </tr>';
   }
   array_push($arr0, $row->kode_pt); 
   $totA +=$row->tot_biaya_setuju;
   $totB +=$row->tot_biaya_tdk_setuju;
}

$html .='<tr>
          <td colspan=4 align=right '.$size.' style=bold>Total : </td>
          <td '.$size.' style=bold align=right>'.number_format($totA, 2 ,",", ".").'</td>
          <td '.$size.' align=right style=bold>'.number_format($totB, 2 ,",", ".").'</td>
          <td colspan=6 align=right '.$size.'></td>
        </tr>';

$html .= '</table>';
if ($export == 'excel'){
    $html = str_replace('width=', '.', $html);
    echo $html;
} else {
    $p->htmltable($html);
    $date =  date('H:i');
    if($print == 'print'){
      $p->output('Laporan Rekap PPL'.$date.'.pdf','D');
    }else{
      $p->output('Laporan Rekap PPL'.$date.'.pdf','I');
    }
}
?>