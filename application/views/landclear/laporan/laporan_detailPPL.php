<?php 
ini_set('memory_limit', '-1');
ini_set('max_execution_time', 0);
//require_once(basu_url()'lib/pdf2.inc.php');

if ($export == 'excel'){
  header("Content-type: application/vnd-ms-excel");
  header("Content-Disposition: attachment; filename=laporan PPL detail.xls");
  $size = 'size=9';
  $size2 = 'size=9';
} else {
  ##INIT PARAM
  global $txt;
  $print ="";
  ##PARAM VALIDATION

  $p = new PDF();
  $txt ='<table width=100% cellpadding=0 cellspacing=0>
            <tr>
                <td align=center size=21 border=0 height=7>Laporan Detail Persetujuan Dana Pembebasan Lahan</td>
            </tr>
         </table>';

  $p->setHeader($txt);
  $p->setFooter(''); 
  //$p->SetMargins(5,12,5,75);
  $p->SetMargins(5,12,5,20);
  $p->AddPage('L');
  $p->text(2,"",2,'C');
  $p->setType('RPT_DPL2.1');
}

//set table heading firman
$html ='<table width=100% border=1>                           
          <tr repeat>
            <td width=1 rowspan=2 valign=bottom align=center bgcolor="#86DECF">No</td>   
            <td width=2 rowspan=2 valign=bottom align=center bgcolor="#86DECF"><center>Persil</center></td>
            <td width=10 rowspan=2 valign="bottom" bgcolor="#86DECF"><center><strong>Nama Pemilik</strong></center></td>
            <td colspan=4 align=center valign=middle bgcolor="#86DECF"><strong>Luas Pembebasan</strong></td>
            <td colspan=4 align=center valign=middle bgcolor="#86DECF"><strong>Biaya GRL</strong></td>
            <td width=5 rowspan=2 valign=middle bgcolor="#86DECF">Cost/HA Inti</td>
            <td width=5 rowspan=2 valign=middle bgcolor="#86DECF">Disetujui</td>
            <td width=5 rowspan=2 valign=middle bgcolor="#86DECF">Diatas Plafon</td>
            <td width=5 rowspan=2 valign=middle bgcolor="#86DECF">Keterangan</td>
          </tr>
          <tr repeat>
            <td width=5 bgcolor="#86DECF"><center>Inti</center></td>
            <td width=5 bgcolor="#86DECF"><center>Tdk Layak</center></td>
            <td width=5 bgcolor="#86DECF"><center>Plasma</center></td>
            <td width=5 bgcolor="#86DECF"><center>Total</center></td>
            <td width=5 bgcolor="#86DECF"><center>Inti</center></td>
            <td width=5 bgcolor="#86DECF">Tdk Layak</td>
            <td width=5 bgcolor="#86DECF">ADM</td>
            <td width=5 bgcolor="#86DECF">Total</td>
          </tr>';
  
  $xx=1;
  $arr0=array();
foreach ($first_level as $dta) {
  if(!in_array($dta->kode_pt,$arr0)){
    $i= 1;
      
    $html .='<tr >
                  <td colspan="15" align=left border=1 size=8 style=bold>Kebun : '.$dta->nama_pt.'</td>
             </tr>
             ';
    
    $arr1= array();
    foreach ($first_level as $row1) {
        if(!in_array($row1->noreg, $arr1)){
          $html .='<tr bgcolor="#cccccc">
                     <td border=1 align=center size=7 style=bold>'.$xx.'</td>
                     <td colspan="4" style=bold>'.$row1->noreg.'</td>
                     <td colspan="10" style=bold>'.$row1->tgl.'</td>
                   </tr>';
               $xx++;
               array_push($arr1, $row1->noreg);

           $i= 0;
            $total_lp_inti=0;$total_lp_tdk_layak=0;$total_lp_plasma=0;$total_lp_total=0;$total_bg_inti=0;$total_bg_tdk_layak=0;$total_bg_admin=0;$total_bg_total=0;$total_cost=0;
            
            foreach ($second_level as $row) {
              $firstkodept = $row1->kode_pt;
              $secondkodept = $row->kode_pt;
              $firstnoreg = $row1->noreg;
              $secondnoreg = $row->noreg;
              if(trim($firstnoreg) == trim($secondnoreg) && trim($firstkodept)==trim($secondkodept)){  
                  $i++;
                  if($row->plafon =="1") {
                    $oke ="Ya";
                  }
        		  
        		      if($row->approve =="1") {
                    $approve ="Ya";
                  } else { 
        			      $approve ="Tidak";
        		      }
                    $html .="<tr>
                                <td border=1 align=center size=7>".$i."</td>
                                <td border=1 align=center size=7>".$row->no_persil."</td>
                                <td border=1 align=center size=7>".$row->nama."</td>
                                <td border=1 align=center size=7>".number_format($row->lp_inti, 2 ,",", ".")."</td>
                                <td border=1 align=left size=7>".number_format($row->lp_tdk_layak, 2 ,",", ".")."</td>
                                <td border=1 align=left size=7>".number_format($row->lp_plasma, 2 ,",", ".")."</td>
                                <td border=1 align=left size=7>".number_format($row->lp_total, 2 ,",", ".")."</td>
                                <td border=1 align=right size=7>".number_format($row->bg_inti, 2 ,",", ".")."</td>
                                <td border=1 align=right size=7>".number_format($row->bg_tdk_layak, 2 ,",", ".")."</td>
                                <td border=1 align=right size=7>".number_format($row->bg_admin, 2 ,",", ".")."</td>
                                <td border=1 align=right size=7>".number_format($row->bg_total, 2 ,",", ".")."</td>						
                                <td border=1 align=right size=7>".number_format($row->cost, 2 ,",", ".")."</td>
        						            <td border=1 align=left size=7>".$approve."</td>
                                <td border=1 align=left size=7>".$oke."</td>
                                <td border=1 align=center size=7>".$row->ket_gagal_appr."</td>
                            </tr>";
                  $total_lp_inti += $row->lp_inti;
                  $total_lp_tdk_layak +=$row->lp_tdk_layak;
                  $total_lp_plasma +=$row->lp_plasma;
                  $total_lp_total +=$row->lp_total;
                  $total_bg_inti += $row->bg_inti;
                  $total_bg_tdk_layak += $row->bg_tdk_layak;
                  $total_bg_admin +=$row->bg_admin;
                  $total_bg_total +=$row->bg_total;
                  $total_cost +=$row->cost;
              }
            }
            
           
            $html .='<tr style=bold >
                        <td colspan=3 style=bold align=right size=10>Total</td>
                        <td style=bold align=right>'.number_format($total_lp_inti,2,",",".").'</td>
                        <td style=bold align=right>'.number_format($total_lp_tdk_layak,2,",",".").'</td>
                        <td style=bold align=right>'.number_format($total_lp_plasma,2,",",".").'</td>
                        <td style=bold align=right>'.number_format($total_lp_total,2,",",".").'</td>
                        <td style=bold align=right>'.number_format($total_bg_inti,2,",",".").'</td>
                        <td style=bold align=right>'.number_format($total_bg_tdk_layak,2,",",".").'</td>
                        <td style=bold align=right>'.number_format($total_bg_admin,2,",",".").'</td>
                        <td style=bold  align=right>'.number_format($total_bg_total,2,",",".").'</td>
                        <td style=bold colspan=2 align=right>'.number_format($total_cost,2,",",".").'</td>
                        <td colspan=2></td>
                      </tr>';
            /*$html .="</table>";

            $html .= '';*/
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
    //ob_end_clean();
    $date =  date('H:i');
    if($print == 'print'){
      $p->output('Laporan Detail DPL'.$date.'.pdf','D');
    }else{
      $p->output('Laporan Detail DPL'.$date.'.pdf','I');
    }
}
?>