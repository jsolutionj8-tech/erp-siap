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
$total_pokok2 = 0 ;  
$total_janpokok2=0;
$total_febpokok2=0;
$total_marpokok2=0;
$total_aprpokok2=0;
$total_meipokok2=0;
$total_junpokok2=0;
$total_julpokok2=0;
$total_agtpokok2=0;
$total_seppokok2=0;
$total_oktpokok2=0;
$total_novpokok2=0;
$total_despokok2=0;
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
            <td align="center" size=11  bgcolor=#86decf valign=middle height=10>POKOK</td>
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
    $total_janpokok=0;
    $total_febpokok=0;
    $total_marpokok=0;
    $total_aprpokok=0;
    $total_meipokok=0;
    $total_junpokok=0;
    $total_julpokok=0;
    $total_agtpokok=0;
    $total_seppokok=0;
    $total_oktpokok=0;
    $total_novpokok=0;
    $total_despokok=0;
    $total=0;
  
    $firstAfd = $row->afdelling;



    $html .='<tr >
                <td colspan="19" height=10 valign=middle size=11>Afdelling '.$row->afdelling.'</td>
            </tr>';
    foreach ($firstLevel as $row){
        $afd2 = $row->afdelling;
        if ($firstAfd == $afd2){
            $subTotal=$row->jan_pokok + $row->feb_pokok + $row->mar_pokok + $row->apr_pokok + $row->mei_pokok
            + $row->jun_pokok + $row->jul_pokok + $row->agu_pokok + $row->sep_pokok + $row->okt_pokok 
                        + $row->nov_pokok + $row->des_pokok;
            $total +=$subTotal;
            $total_luas+=$row->luas;   
            $total_pokok += $row->pokok ;  
            $total_janpokok+=$row->jan_pokok;
            $total_febpokok+=$row->feb_pokok;
            $total_marpokok+=$row->mar_pokok;
            $total_aprpokok+=$row->apr_pokok;
            $total_meipokok+=$row->mei_pokok;
            $total_junpokok+=$row->jun_pokok;
            $total_julpokok+=$row->jul_pokok;
            $total_agtpokok+=$row->agu_pokok;
            $total_seppokok+=$row->sep_pokok;
            $total_oktpokok+=$row->okt_pokok;
            $total_novpokok+=$row->nov_pokok;
            $total_despokok+=$row->des_pokok;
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
                    <td size=9 height=4 align=right>".number_format($row->jan_pokok,0,",",".")."</td>
                    <td size=9 height=4 align=right>".number_format($row->feb_pokok,0,",",".")."</td>
                    <td size=9 height=4 align=right>".number_format($row->mar_pokok,0,",",".")."</td>
                    <td size=9 height=4 align=right>".number_format($row->apr_pokok,0,",",".")."</td>
                    <td size=9 height=4 align=right>".number_format($row->mei_pokok,0,",",".")."</td>
                    <td size=9 height=4 align=right>".number_format($row->jun_pokok,0,",",".")."</td>
                    <td size=9 height=4 align=right>".number_format($row->jul_pokok,0,",",".")."</td>
                    <td size=9 height=4 align=right>".number_format($row->agu_pokok,0,",",".")."</td>
                    <td size=9 height=4 align=right>".number_format($row->sep_pokok,0,",",".")."</td>
                    <td size=9 height=4 align=right>".number_format($row->okt_pokok,0,",",".")."</td>
                    <td size=9 height=4 align=right>".number_format($row->nov_pokok,0,",",".")."</td>
                    <td size=9 height=4 align=right>".number_format($row->des_pokok,0,",",".")."</td>
                    <td size=9 height=4 align=right>".number_format($subTotal,0,",",".")."</td>
                </tr>
              "; 
             $j++;   
        }

    }
     $html .= "<tr>
                <td size=11 height=4 align=center colspan=2  bgcolor=#cccccc> Afdelling ".$firstAfd."</td>
 
                <td size=11 height=4 align=right  bgcolor=#cccccc>".number_format($total_luas,0,",",".")."</td>
                <td size=11 height=4 align=right  bgcolor=#cccccc>".number_format($total_pokok,0,",",".")."</td>
                 <td size=9 height=4 align=center colspan=2 bgcolor=#cccccc></td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_janpokok,0,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_febpokok,0,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_marpokok,0,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_aprpokok,0,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_meipokok,0,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_junpokok,0,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_julpokok,0,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_agtpokok,0,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_seppokok,0,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_oktpokok,0,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_novpokok,0,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_despokok,0,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total,0,",",".")."</td>
            </tr>
            ";  
     
    $total12 +=$total;
    $total_luas2+=$total_luas;   
    $total_pokok2 += $total_pokok;  
    $total_janpokok2+=$total_janpokok;
    $total_febpokok2+=$total_febpokok;
    $total_marpokok2+=$total_marpokok;
    $total_aprpokok2+=$total_aprpokok;
    $total_meipokok2+=$total_meipokok2;
    $total_junpokok2+=$total_junpokok;
    $total_julpokok2+=$total_julpokok;
    $total_agtpokok2+=$total_agtpokok;
    $total_seppokok2+=$total_seppokok;
    $total_oktpokok2+=$total_oktpokok;
    $total_novpokok2+=$total_novpokok;
    $total_despokok2+=$total_despokok;
    
    $z++;
    if ($z == $count){
    $html .= "<tr>
                <td size=12 height=4 align=center colspan=2 bgcolor=#cccccc> Total</td>
 
                <td size=11 height=4 align=right bgcolor=#cccccc>".number_format($total_luas2,0,",",".")."</td>
                <td size=11 height=4 align=right bgcolor=#cccccc>".number_format($total_pokok2,0,",",".")."</td>
                 <td size=9 height=4 align=center colspan=2   bgcolor=#cccccc></td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_janpokok2,0,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_febpokok2,0,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_marpokok2,0,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_aprpokok2,0,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_meipokok2,0,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_junpokok2,0,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_julpokok2,0,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_agtpokok2,0,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_seppokok2,0,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_oktpokok2,0,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_novpokok2,0,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_despokok2,0,",",".")."</td>
                <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total12,0,",",".")."</td>
            </tr>
            "; 
    }
    $p->htmltable($html); 
}
$date =  date('d-m-Y');
if($print == 'print'){
    $p->output('Laporan Jumlah Pokok'.$date.'.pdf','D');
}else{
    $p->output('Laporan Jumlah Pokok'.$date.'.pdf','I');
}
?>