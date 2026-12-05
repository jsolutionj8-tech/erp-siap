<?php 
ini_set('memory_limit', '-1');
ini_set('max_execution_time', 0);
//require_once(basu_url()'lib/pdf2.inc.php');

if ($export == 'excel'){
  header("Content-type: application/vnd-ms-excel");
  header("Content-Disposition: attachment; filename=laporan PPL detail with voucher.xls");
  $size = 'size=9';
  $size2 = 'size=9';
} else {
  ##INIT PARAM
  $size = 'size=7';
  $size2 = 'size=8';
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
              <td align=center size=18 border=0 height=7>Laporan Detail Persetujuan Dana Pembebasan Lahan s/d Voucher</td>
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
  $p->setType('RPT_DPL2.2');
  $totA=0;
  $totB=0;
}

//set table heading firman
$html ='<table width=100% border=1 cellspacing=0 cellpadding=0>
          <tr repeat>
            <td rowspan=2 width=2 align=center bgcolor="#86DECF" valign=middle '.$size2.'>No</td>
            <td rowspan=2 '.$size2.' valign=middle bgcolor="#86DECF" width=35>No. Persil</td>
        	  <td rowspan=2 '.$size2.' valign=middle bgcolor="#86DECF" width=15 align=right>Luas Tanah</td>
            <td rowspan=2 '.$size2.' valign=middle bgcolor="#86DECF" width=15 align=right>Total Biaya</td>
            <td rowspan=2 '.$size2.' valign=middle bgcolor="#86DECF" >Keterangan</td>
            <td colspan=3 '.$size2.' valign=middle bgcolor="#86DECF" align=center>Voucher</td>
            <td colspan=3 '.$size2.' valign=middle bgcolor="#86DECF" align=center>BPU</td>
          </tr>
          <tr repeat>
            <td '.$size2.' valign=middle bgcolor="#86DECF" width=25>No</td>
            <td '.$size2.' valign=middle bgcolor="#86DECF" width=10 align=center>Tanggal</td>
            <td '.$size2.' valign=middle bgcolor="#86DECF">Keterangan</td>
            <td '.$size2.' valign=middle bgcolor="#86DECF" width=25>No</td>
            <td '.$size2.' valign=middle bgcolor="#86DECF" width=15 align=center>Tgl. Dok.</td>
            <td '.$size2.' valign=middle bgcolor="#86DECF" width=15 align=center>Tgl. Realisasi</td>
          </tr>';
$xx=1;
$arr0=array();
foreach ($first_level as $dta) {
  if(!in_array($dta->kode_pt,$arr0)){
    $i= 1;
      
    $html .='<tr><td colspan="11" align=left border=1 '.$size.' style=bold>Kebun : '.$dta->nama_pt.'</td></tr>';
    
    $arr1= array();
    foreach ($first_level as $row1) {
        if(!in_array($row1->noreg, $arr1)){
          $html .='<tr bgcolor="#cccccc">
                     <td border=1 align=center '.$size.' style=bold>'.$xx.'</td>
                     <td colspan="4" '.$size.' style=bold>'.$row1->noreg.'</td>
                     <td colspan="6" '.$size.' style=bold>Tgl Transaksi : '.date('d/m/Y',strtotime($row1->tgl)).'</td>
                   </tr>';
          $xx++;
          array_push($arr1, $row1->noreg);

          $i= 0;
          $total_lp_total=0;
          $total_bg_total=0;
            
          foreach ($second_level as $row) {
            $firstkodept = $row1->kode_pt;
            $secondkodept = $row->kode_pt;
            $firstnoreg = $row1->noreg;
            $secondnoreg = $row->noreg;
            if(trim($firstnoreg) == trim($secondnoreg) && trim($firstkodept)==trim($secondkodept)){  
                $i++;                  
                $html .="<tr>
                            <td border=1 ".$size." align=center>".$i."</td>
                            <td border=1 ".$size." align=center>".$row->no_persil."</td>
                            <td border=1 ".$size." align=right >".number_format($row->lp_total, 2 ,",", ".")."</td>
                            <td border=1 ".$size." align=right >".number_format($row->bg_total, 2 ,",", ".")."</td>
                            <td border=1 ".$size." align=center>".$row->ket."</td>
                            <td border=1 ".$size.">".$row->no_vc."</td>
                            <td border=1 ".$size.">".(date('d/m/Y',strtotime($row->tgl_vc)) <= '01/01/1970' ? '' : date('d/m/Y',strtotime($row->tgl_vc)))."</td>
                            <td border=1 ".$size.">".$row->ket_vc."</td>
                            <td border=1 ".$size.">".$row->no_bpu."</td>
                            <td border=1 ".$size.">".(date('d/m/Y',strtotime($row->tgl_bpu)) <= '01/01/1970' ? '' : date('d/m/Y',strtotime($row->tgl_bpu)))."</td>
                            <td border=1 ".$size.">".(date('d/m/Y',strtotime($row->tgl_realisasi)) <= '01/01/1970' ? '' : date('d/m/Y',strtotime($row->tgl_realisasi)))."</td>
                        </tr>";
                
                $total_lp_total +=$row->lp_total;
                $total_bg_total +=$row->bg_total;
            }
          }
             
          $html .='<tr style=bold >
                      <td colspan=2  '.$size.' valign=middle style=bold align=right>Total</td>
                      <td style=bold '.$size.' valign=middle align=right>'.number_format($total_lp_total,2,",",".").'</td>
                      <td style=bold '.$size.' valign=middle align=right>'.number_format($total_bg_total,2,",",".").'</td>
                      <td colspan=7></td>
                    </tr>';
        }
        
    }
    array_push($arr0, $dta->kode_pt);
  }
  
}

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