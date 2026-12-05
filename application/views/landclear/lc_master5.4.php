<?php
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
ini_set('memory_limit', '-1');

global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();
// Insert a dynamic image from a URL

//set header
$txt = '<table width="100%" align=center>
            <tr>            
                <td align=center  valign=middle size=25 border=0>POTENSI PANEN</td>
            <tr>
        </table>  ';
//set footer
$txt2 = "
    "; 


$total_luas2=0;   
$total_luas2 = 0 ;  
$total_janluas2=0;
$total_febluas2=0;
$total_marluas2=0;
$total_aprluas2=0;
$total_meiluas2=0;
$total_junluas2=0;
$total_julluas2=0;
$total_agtluas2=0;
$total_sepluas2=0;
$total_oktluas2=0;
$total_novluas2=0;
$total_desluas2=0;
$total12=0;
$total_janrel2=0;
$total_febrel2=0;
$total_marrel2=0;
$total_aprrel2=0;
$total_meirel2=0;
$total_junrel2=0;
$total_julrel2=0;
$total_agtrel2=0;
$total_seprel2=0;
$total_oktrel2=0;
$total_novrel2=0;
$total_desrel2=0;
$total22=0;
$z=0;
foreach ($grupAfdelling as $row){
    $count = count($grupAfdelling);
    
    $p->setFooter($txt2);   
    $p->setHeader($txt);
    $p->SetMargins(5,15,5,15);
    $p->AddPage('L');
    $p->setfont('times','',15);
    $html = '<table  width=100% border=1 >
        <tr repeat=1>
            <td align="center" rowspan=2 width=2 size=11 bgcolor=#86decf height=10 valign=middle><b>No.</b></td>
            <td align="center" rowspan=2 width=15 size=11 bgcolor=#86decf valign=middle><b>Blok</b></td>
            <td align="center" rowspan=2 size=11 bgcolor=#86decf valign=middle><b>Luas/Ha  </b></td>
            <td align="center" width=30 colspan=2 size=11 bgcolor=#86decf valign=middle><b>Jumlah</b></td>
            <td align="center" width=30 size=11 bgcolor=#86decf valign=middle width=20><b>Periode</b></td>
            <td align="center" width=30 colspan=13 size=11 bgcolor=#86decf valign=middle >'.$tahunRepPotensi.'</td>
        </tr>     
        <tr repeat=1>
            <td align="center" size=11  bgcolor=#86decf valign=middle height=10>Pokok</td>
            <td align="center" size=11  bgcolor=#86decf valign=middle>SPH</td>
            <td align="center" size=11  bgcolor=#86decf valign=middle>Tanam</td>
            <td align="center" size=11  bgcolor=#86decf valign=middle>Jan</td>
            <td align="center" size=11  bgcolor=#86decf valign=middle>Feb</td>
            <td align="center" size=11  bgcolor=#86decf valign=middle>Mar</td>
            <td align="center" size=11  bgcolor=#86decf valign=middle>Apr</td>
            <td align="center" size=11  bgcolor=#86decf valign=middle>Mei</td>
            <td align="center" size=11  bgcolor=#86decf valign=middle>Jun</td>
            <td align="center" size=11  bgcolor=#86decf valign=middle>Jul</td>
            <td align="center" size=11  bgcolor=#86decf valign=middle>Agt</td>
            <td align="center" size=11  bgcolor=#86decf valign=middle>Sep</td>
            <td align="center" size=11  bgcolor=#86decf valign=middle>Okt</td>
            <td align="center" size=11  bgcolor=#86decf valign=middle>Nov</td>
            <td align="center" size=11  bgcolor=#86decf valign=middle>Des</td>
            <td align="center" size=11  bgcolor=#86decf valign=middle>Total</td>
        </tr>  
        <tr>
            <td colspan="19" height=10 valign=middle size=11>'.$site_name.'</td>
        </tr>';
    $p->text(0,"",0,'C');
    $j=1;
    $total_luas=0;   
    $total_pokok = 0 ;  
    $total_janluas=0;
    $total_febluas=0;
    $total_marluas=0;
    $total_aprluas=0;
    $total_meiluas=0;
    $total_junluas=0;
    $total_julluas=0;
    $total_agtluas=0;
    $total_sepluas=0;
    $total_oktluas=0;
    $total_novluas=0;
    $total_desluas=0;
    $total=0;
  
    $firstAfd = $row->afdelling;



    $html .='<tr >
                <td colspan="19" height=10 valign=middle size=11>Afdelling '.$row->afdelling.'</td>
            </tr>';
    foreach ($firstLevel as $row){
        $afd2 = $row->afdelling;
        if ($firstAfd == $afd2){
            $subTotal=$row->jan_luas + $row->feb_luas + $row->mar_luas + $row->apr_luas + $row->mei_luas
            + $row->jun_luas + $row->jul_luas + $row->agu_luas + $row->sep_luas + $row->okt_luas 
                        + $row->nov_luas + $row->des_luas;
            $total +=$subTotal;
            $total_luas+=$row->luas;   
            $total_luas += $row->luas ;  
            $total_janluas+=$row->jan_luas;
            $total_febluas+=$row->feb_luas;
            $total_marluas+=$row->mar_luas;
            $total_aprluas+=$row->apr_luas;
            $total_meiluas+=$row->mei_luas;
            $total_junluas+=$row->jun_luas;
            $total_julluas+=$row->jul_luas;
            $total_agtluas+=$row->agu_luas;
            $total_sepluas+=$row->sep_luas;
            $total_oktluas+=$row->okt_luas;
            $total_novluas+=$row->nov_luas;
            $total_desluas+=$row->des_luas;
            $bulan = $row->bulan_tanam;

            if (strlen($bulan) == 1){
                $bulan= "0".$bulan;
            }
            
     
            $html .= "<tr>
                    <td size=11 height=4 >".$j."</td>
                    <td size=11 height=4 align=left >".$row->kode_blok."</td>
                    <td size=11 height=4 align=right>".$row->luas."</td>
                    <td size=11 height=4 align=right >".$row->pokok."</td>
                    <td size=11 height=4 align=right >".$row->sph."</td>
                    <td size=11 height=4 align=center >".$bulan."/".$row->tahun_tanam."</td>
                    <td size=9 height=4 align=right>".number_format($row->jan_luas,2,",",".")."</td>
                    <td size=9 height=4 align=right>".number_format($row->feb_luas,2,",",".")."</td>
                    <td size=9 height=4 align=right>".number_format($row->mar_luas,2,",",".")."</td>
                    <td size=9 height=4 align=right>".number_format($row->apr_luas,2,",",".")."</td>
                    <td size=9 height=4 align=right>".number_format($row->mei_luas,2,",",".")."</td>
                    <td size=9 height=4 align=right>".number_format($row->jun_luas,2,",",".")."</td>
                    <td size=9 height=4 align=right>".number_format($row->jul_luas,2,",",".")."</td>
                    <td size=9 height=4 align=right>".number_format($row->agu_luas,2,",",".")."</td>
                    <td size=9 height=4 align=right>".number_format($row->sep_luas,2,",",".")."</td>
                    <td size=9 height=4 align=right>".number_format($row->okt_luas,2,",",".")."</td>
                    <td size=9 height=4 align=right>".number_format($row->nov_luas,2,",",".")."</td>
                    <td size=9 height=4 align=right>".number_format($row->des_luas,2,",",".")."</td>
                    <td size=9 height=4 align=right>".number_format($subTotal,2,",",".")."</td>
                </tr>
              "; 
             $j++;   
        }

    }
     $html .= "<tr>
                <td size=11 height=4 align=center colspan=2  bgcolor=#cccccc> Afdelling ".$firstAfd."</td>
 
                <td size=11 height=4 align=right  bgcolor=#cccccc>".number_format($total_luas,2,",",".")."</td>
                <td size=11 height=4 align=right  bgcolor=#cccccc>".number_format($total_luas,2,",",".")."</td>
                 <td size=9 height=4 align=center colspan=2 bgcolor=#cccccc></td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_janluas,2,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_febluas,2,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_marluas,2,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_aprluas,2,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_meiluas,2,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_junluas,2,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_julluas,2,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_agtluas,2,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_sepluas,2,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_oktluas,2,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_novluas,2,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_desluas,2,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total,2,",",".")."</td>
            </tr>
            ";  
     
    $total12 +=$total;
    $total_luas+=$row->luas;   
    $total_pokok += $row->pokok ; 
    $total_janluas2+=$total_janluas;
    $total_febluas2+=$total_febluas;
    $total_marluas2+=$total_marluas;
    $total_aprluas2+=$total_aprluas;
    $total_meiluas2+=$total_meiluas2;
    $total_junluas2+=$total_junluas;
    $total_julluas2+=$total_julluas;
    $total_agtluas2+=$total_agtluas;
    $total_sepluas2+=$total_sepluas;
    $total_oktluas2+=$total_oktluas;
    $total_novluas2+=$total_novluas;
    $total_desluas2+=$total_desluas;
    
    $z++;
    if ($z == $count){
    $html .= "<tr>
                <td size=12 height=4 align=center colspan=2 bgcolor=#cccccc> Total</td>
 
                <td size=11 height=4 align=right bgcolor=#cccccc>".number_format($total_luas2,2,",",".")."</td>
                <td size=11 height=4 align=right bgcolor=#cccccc>".number_format($total_luas2,0,",",".")."</td>
                 <td size=9 height=4 align=center colspan=2   bgcolor=#cccccc></td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_janluas2,2,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_febluas2,2,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_marluas2,2,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_aprluas2,2,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_meiluas2,2,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_junluas2,2,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_julluas2,2,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_agtluas2,2,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_sepluas2,2,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_oktluas2,2,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_novluas2,2,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_desluas2,2,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total12,2,",",".")."</td>
            </tr>
            "; 
    }
    $p->htmltable($html); 
}
$date =  date('d-m-Y');
if($print == 'print'){
    $p->output('Laporan Jumlah luas'.$date.'.pdf','D');
}else{
    $p->output('Laporan Jumlah luas'.$date.'.pdf','I');
}
?>