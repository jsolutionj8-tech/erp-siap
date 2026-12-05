<?php ini_set('memory_limit', '-1');
require_once('lib/lib.php');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
if ($export == 'excel'){
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=laporan Laba Rugi.xls");
}else{
$print ="";

##PARAM VALIDATION
$p = new PDF();

$txt = '<table width="100%" border=0>
                <tr>         
                        <td align=center  colspan=2 size=21 border=0 height=7>LABA / RUGI</td>
                </tr> 
                <tr><td>&nbsp;</td></tr>           
            </table>';

$txt2 ='';
$p->setHeader($txt);
$p->setFooter($txt2); 
$p->SetMargins(5,12,5,15);
$p->AddPage('P');
$p->text(2,"",2,'C');
$p->setType('Acc_rep6.1');
}
$html = '';
$html .= '
    <table width="100%" border=0>
        <tr repeat>
            <td colspan=7 style=bold size=9>'.$site_name[0]->nama_pt.'&nbsp;-&nbsp;'.$site_fullname['nama_pt'].'</td>
        </tr>                         
        <tr repeat>
            <td border=1011 rowspan=2 valign=middle align=center bgcolor="#86DECF" size=9 width=5>Kode</td>
            <td border=1110 rowspan=2 colspan=4 valign=middle align=center bgcolor="#86DECF" size=9 width=90>Nama Perkiraan</td>
            <td border=1 colspan=2 valign=middle align=center bgcolor="#86DECF" size=9 width=60>PERIODE</td>
        </tr>
        <tr repeat>
           <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=30>'.$bulan1.' s/d '.$bulan2.' '.$tahun1.'</td>
           <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=30>'.$bulan3.' s/d '.$bulan4.' '.$tahun2.'</td>
        </tr>';

$total1 = 0;
$total2 = 0;
$total3 = 0;
$total4 = 0;
$i = 0;
$j = 0;
// foreach ($first_level as $row) {
//     if ($row->group == '4%') {
//         $html .="<tr>
//             <td border=1 align=right size=8 style='bold'>".masking_perk($row->level5)."</td>
//             <td border=1 colspan=6 align=left size=8 style='bold'>".$row->nama_perkiraan."</td>
//         </tr>";
//         foreach ($second_level as $row2) {
            
//             if ($row2->level2 == $row->level2 && $row2->level >2) {

//                 if (($row2->saldo_akhir_fw) <> 0 && $row2->saldo_akhir_bw <> 0) {
//                     $html .="<tr>
//                             <td border=1 align=right size=7>".masking_perk($row2->level5)."</td>";
                    
//                     if ($row2->level == 2) {
//                         $html .= "<td border=1010 colspan='4' align=left>".$row2->nama_perkiraan."</td>";
//                     }

//                     if($row2->level == 3){
//                         $html .= "<td border=1010 colspan='1' width=5></td>";
//                         $html .= "<td border=1010 colspan='3' align=left>".$row2->nama_perkiraan."</td>";
                            
//                     }
//                     if($row2->level == 4){
//                         $html .= "<td border=1010 colspan='1' width=5></td>";
//                         $html .= "<td border=1010 colspan='1' width=5></td>";
//                         $html .= "<td border=1010 colspan='2' align=left>".$row2->nama_perkiraan."</td>";
//                     }

//                     if($row2->level == 5){
//                         $html .= "<td border=1010 colspan='1' width=5></td>";
//                         $html .= "<td border=1010 colspan='1' width=5></td>";
//                         $html .= "<td border=1010 colspan='1' width=5></td>";
//                         $html .= "<td border=1010 colspan='1' align=left>".$row2->nama_perkiraan."</td>";
//                     }        
//                     $html  .="<td border=1 align=right size=7>".format_number($row2->saldo_akhir_fw)."</td>
//                             <td border=1 align=right size=7>".format_number($row2->saldo_akhir_bw)."</td>
//                         </tr>";

//                     if($row2->level == 3){
//                         $total1 +=  $row2->saldo_akhir_fw;
//                         $total2 +=  $row2->saldo_akhir_bw;
//                     }

//                 }
                
//             } 
//         }
//     }
// }

// $html .="<tr>
//             <td border=1011 colspan=5 align=center size=9 style='bold' bgcolor='#cccccc'>LABA KOTOR USAHA :</td>
//             <td border=1110 align=right size=9 bgcolor='#cccccc'>".format_number($total1)."</td>
//             <td border=1110 align=right size=9 bgcolor='#cccccc'>".format_number($total2)."</td>
//         </tr>
//         <tr>
//             <td colspan=6 align=right size=9 style='bold'></td>
//             <td align=right size=9></td>
//         </tr>";

$t_tanam_fw = 0;
$t_tanam_bw = 0;
$t_op_fw = 0;
$t_op_bw = 0;
$t_pdll_fw = 0;
$t_pdll_bw = 0;
$t_bdll_fw = 0;
$t_bdll_bw = 0;
$t_pp_fw = 0;
$t_pp_bw = 0;
$t_oc_fw = 0;
$t_oc_bw = 0;
$t_opr_fw = 0;
$t_opr_bw = 0;
$t_nop_fw = 0;
$t_nop_bw = 0;
        $last_group = '';
foreach ($first_level as $row) {
    // if ($row->group != '4%') {
              if($last_group == '42%' && $row->group=='51%'){
                 $html .="<tr>
                            <td border=1011 colspan=5 align=center size=9 style='bold' bgcolor='#FAFAD2'>LABA KOTOR USAHA :</td>
                            <td border=1110 align=right size=9 bgcolor='#FAFAD2'>".format_number($total1)."</td>
                            <td border=1110 align=right size=9 bgcolor='#FAFAD2'>".format_number($total2)."</td>
                        </tr>
                        <tr>
                            <td colspan=6 align=right size=9 style='bold'></td>
                            <td align=right size=9></td>
                        </tr>"; 
            } 
        $html .="<tr>
            <td border=1 align=right size=8 style='bold'>".masking_perk($row->level5)."</td>
            <td border=1 colspan=6 align=left size=8 style='bold'>".$row->nama_perkiraan."</td>
        </tr>";
        $t_biaya_fw = 0;
        $t_biaya_bw = 0;

        foreach ($second_level as $row2) {
  
           
            if ($row2->level2 == $row->level2 && $row2->level >2) {

                if (($row2->saldo_akhir_fw <> 0) || ($row2->saldo_akhir_bw <> 0)) {
                    $html .="<tr>
                            <td border=1 align=right size=7>".masking_perk($row2->level5)."</td>";  

                    if ($row2->level == 2) {
                        $html .= "<td border=1010 colspan='4' align=left>".$row2->nama_perkiraan."</td>";
                    }

                    if($row2->level == 3){
                        $html .= "<td border=1010 colspan='1' width=5></td>";
                        $html .= "<td border=1010 colspan='3' align=left>".$row2->nama_perkiraan."</td>";
                            
                    }
                    if($row2->level == 4){
                        $html .= "<td border=1010 colspan='1' width=5></td>";
                        $html .= "<td border=1010 colspan='1' width=5></td>";
                        $html .= "<td border=1010 colspan='2' align=left>".$row2->nama_perkiraan."</td>";
                    }

                    if($row2->level == 5){
                        $html .= "<td border=1010 colspan='1' width=5></td>";
                        $html .= "<td border=1010 colspan='1' width=5></td>";
                        $html .= "<td border=1010 colspan='1' width=5></td>";
                        $html .= "<td border=1010 colspan='1' align=left>".$row2->nama_perkiraan."</td>";
                    }
                                
                    $html .="<td border=1 align=right size=7>".format_number($row2->saldo_akhir_fw)."</td>
                             <td border=1 align=right size=7>".format_number($row2->saldo_akhir_bw)."</td>
                            </tr>"; 

                    if($row2->level == 3){
                        $total3 +=  $row2->saldo_akhir_fw;
                        $total4 +=  $row2->saldo_akhir_bw; 
                        $t_biaya_fw +=  $row2->saldo_akhir_fw;
                        $t_biaya_bw +=  $row2->saldo_akhir_bw;   
                        if($row2->group == '41%' || $row2->group == '42%'){
                            $total1 +=  $row2->saldo_akhir_fw;
                            $total2 +=  $row2->saldo_akhir_bw; 
                        }
                    }

                    
                }
            }


           
        }

        $title = "";
        
        if (trim($row->group) == '41%') {
           $title = "TOTAL OPERASIONAL :";
           $t_opr_fw = $t_biaya_fw;
           $t_opr_bw = $t_biaya_bw;
        }

        if (trim($row->group) == '42%') {
           $title = "TOTAL NON OPERASIONAL :";
           $t_nop_fw = $t_biaya_fw;
           $t_nop_bw = $t_biaya_bw;
        }

        if (trim($row->group) == '51%') {
           $title = "TOTAL TANAMAN :";
           $t_tanam_fw = $t_biaya_fw;
           $t_tanam_bw = $t_biaya_bw;
        }

        if (trim($row->group) == '61%') {
           $title = "TOTAL BEBAN OPERASIONAL :";
           $t_op_fw = $t_biaya_fw;
           $t_op_bw = $t_biaya_bw;
        }    

        if (trim($row->group) == '71%') {
           $title = "TOTAL PENDAPATAN LAIN-LAIN :";
           $t_pdll_fw = $t_biaya_fw;
           $t_pdll_bw = $t_biaya_bw;
        }   

        if (trim($row->group) == '81%') {
           $title = "TOTAL BIAYA LAIN-LAIN :";
           $t_bdll_fw = $t_biaya_fw;
           $t_bdll_bw = $t_biaya_bw;
        }

        if (trim($row->group) == '91%') {
           $title = "TOTAL PAJAK PENGAHASILAN :";
           $t_pp_fw = $t_biaya_fw;
           $t_pp_bw = $t_biaya_bw;
        }

        if (trim($row->group) == '92%') {
           $title = "TOTAL OTHER COMPREHENSIVE INCOME :";
           $t_oc_fw = $t_biaya_fw;
           $t_oc_bw = $t_biaya_bw;
        }   

        $html .="<tr>
            <td border=1011 colspan=5 align=center size=9 style='bold' bgcolor='#cccccc'>".$title."</td>
            <td border=1110 align=right size=9 bgcolor='#cccccc'>".format_number($t_biaya_fw)."</td>
            <td border=1110 align=right size=9 bgcolor='#cccccc'>".format_number($t_biaya_bw)."</td>
        </tr>";
         $last_group=$row->group;
   // }
}

$html .="<tr>
            <td border=1011 colspan=5 align=center size=9 style='bold' bgcolor='#FAFAD2'>LABA BERSIH USAHA :</td>
            <td border=1110 align=right size=9 bgcolor='#FAFAD2'>".format_number(($t_pdll_fw + $t_opr_fw +  $t_nop_fw)- ($t_tanam_fw+$t_op_fw+$t_bdll_fw+$t_pp_fw+$t_oc_fw))."</td>
            <td border=1110 align=right size=9 bgcolor='#FAFAD2'>".format_number(($t_pdll_bw + $t_opr_bw +  $t_nop_bw)- ($t_tanam_bw+$t_op_bw+$t_bdll_bw+$t_pp_bw+$t_oc_bw))."</td>
        </tr>
        <tr>
            <td colspan=6 align=right size=9 style='bold'></td>
            <td align=right size=9></td>
        </tr>";
    
$html .="</table>";

 if ($export == 'excel'){
    $html = str_replace('width=', '.', $html);
    echo $html;

}else{
    $p->htmltable($html);
    $date =  date('H:i');
    if($print == 'print'){
        $p->output('Laporan Rincian Keuangan'.$date.'.pdf','D');
    }else{
        $p->output('Laporan Rincian Keuangan'.$date.'.pdf','I');
    }
}
?>