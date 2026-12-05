<?php
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
ini_set('memory_limit', '-1');

global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF('L','mm','LEGAL');
// Insert a dynamic image from a URL

//set header
$txt = '<table width="100%" align=center>
            <tr>            
                <td align=center  valign=middle size=25 border=0>Potensi & Realisasi Panen Blok</td>
            <tr>
        </table>  ';
//set footer
$txt2 = "
    "; 


$total_luas2=0;   
$total_pokok2 = 0 ;  
$total_janpot2=0;
$total_febpot2=0;
$total_marpot2=0;
$total_aprpot2=0;
$total_meipot2=0;
$total_junpot2=0;
$total_julpot2=0;
$total_agtpot2=0;
$total_seppot2=0;
$total_oktpot2=0;
$total_novpot2=0;
$total_despot2=0;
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
$arr = array();
foreach ($grupTM as $row){
    $count = count($grupTM);
    // if (!in_array(trim($row->tm), $arr)){
    //     array_push($arr, trim($row->tm)) ;
        $firstTM =  trim($row->tm);

        if($row->tm == '-2'){
            $nama_tm = "TBM 3";
        }else if($row->tm == '-1'){
            $nama_tm = "TBM 2";
        }else if($row->tm == '-0'){
            $nama_tm = "TBM 1";
        }else{
             $nama_tm = "TM ".$row->tm;
        }
        $p->setFooter($txt2);   
        $p->setHeader($txt);
        $p->SetMargins(5,15,5,15);
        $p->AddPage('L','LEGAL');
        $p->setfont('times','',15);
        $html = '<table  width=100% border=1 >
            <tr repeat=1>
                <td align="center" rowspan=2 width=2 size=9 bgcolor=#86decf height=10 valign=middle><b>No.</b></td>
                <td align="center" rowspan=2 width=5 size=9 bgcolor=#86decf valign=middle><b>Blok</b></td>
                <td align="center" rowspan=2 size=9 bgcolor=#86decf valign=middle><b>Luas/Ha  </b></td>
                <td align="center" width=20 colspan=2 size=9 bgcolor=#86decf valign=middle><b>Jumlah</b></td>
                <td align="center" width=20 size=9 bgcolor=#86decf valign=middle><b>Periode</b></td>
                <td align="center" width=30 colspan=13 size=9 bgcolor=#86decf valign=middle >'.$tahunRepPotensi.'</td>
            </tr>     
            <tr repeat=1>
                <td align="center" size=9  bgcolor=#86decf valign=middle height=10>POKOK</td>
                <td align="center" size=9  bgcolor=#86decf valign=middle>SPH</td>
                <td align="center" size=9  bgcolor=#86decf valign=middle>Tanam</td>
                <td align="center" size=9  bgcolor=#86decf valign=middle>Jan</td>
                <td align="center" size=9  bgcolor=#86decf valign=middle>Feb</td>
                <td align="center" size=9  bgcolor=#86decf valign=middle>Mar</td>
                <td align="center" size=9  bgcolor=#86decf valign=middle>Apr</td>
                <td align="center" size=9  bgcolor=#86decf valign=middle>Mei</td>
                <td align="center" size=9  bgcolor=#86decf valign=middle>Jun</td>
                <td align="center" size=9  bgcolor=#86decf valign=middle>Jul</td>
                <td align="center" size=9  bgcolor=#86decf valign=middle>Agt</td>
                <td align="center" size=9  bgcolor=#86decf valign=middle>Sep</td>
                <td align="center" size=9  bgcolor=#86decf valign=middle>Okt</td>
                <td align="center" size=9  bgcolor=#86decf valign=middle>Nov</td>
                <td align="center" size=9  bgcolor=#86decf valign=middle>Des</td>
                <td align="center" size=9  bgcolor=#86decf valign=middle>Total</td>
            </tr>  
            <tr>
                <td colspan="19" height=10 valign=middle size=9>'.$site_name.'</td>
            </tr>';
        $p->text(0,"",0,'C');
        $j=1;
        $total_luas=0;   
        $total_pokok = 0 ;  
        $total_janpot=0;
        $total_febpot=0;
        $total_marpot=0;
        $total_aprpot=0;
        $total_meipot=0;
        $total_junpot=0;
        $total_julpot=0;
        $total_agtpot=0;
        $total_seppot=0;
        $total_oktpot=0;
        $total_novpot=0;
        $total_despot=0;
        $total=0;
        $total_janrel=0;
        $total_febrel=0;
        $total_marrel=0;
        $total_aprrel=0;
        $total_meirel=0;
        $total_junrel=0;
        $total_julrel=0;
        $total_agtrel=0;
        $total_seprel=0;
        $total_oktrel=0;
        $total_novrel=0;
        $total_desrel=0;
        $total2=0;
        $firstAfd = $row->tm;


        $html .='<tr >
                    <td colspan="7" height=10 valign=middle size=9 style=bold> '.$nama_tm.'</td>
                     <td colspan=12 height=10 valign=middle size=9></td>           
                </tr>';
        foreach ($firstLevel as $row){
            $secondTM =  trim($row->tm);
            if($firstTM == $secondTM){
      
                    $subTotal=$row->jan_pot + $row->feb_pot + $row->mar_pot + $row->apr_pot + $row->mei_pot
                    + $row->jun_pot + $row->jul_pot + $row->agu_pot + $row->sep_pot + $row->okt_pot 
                                + $row->nov_pot + $row->des_pot;
                    $total +=$subTotal;
                    $total_luas+=$row->luas;   
                    $total_pokok += $row->pokok ;  
                    $total_janpot+=$row->jan_pot;
                    $total_febpot+=$row->feb_pot;
                    $total_marpot+=$row->mar_pot;
                    $total_aprpot+=$row->apr_pot;
                    $total_meipot+=$row->mei_pot;
                    $total_junpot+=$row->jun_pot;
                    $total_julpot+=$row->jul_pot;
                    $total_agtpot+=$row->agu_pot;
                    $total_seppot+=$row->sep_pot;
                    $total_oktpot+=$row->okt_pot;
                    $total_novpot+=$row->nov_pot;
                    $total_despot+=$row->des_pot;
                    $subTotal2=$row->jan_rel + $row->feb_rel + $row->mar_rel + $row->apr_rel + $row->mei_rel
                    + $row->jun_rel + $row->jul_rel + $row->agu_rel + $row->sep_rel + $row->okt_rel 
                                + $row->nov_rel + $row->des_rel;
                    $total2 +=$subTotal2;
                    $total_janrel+=$row->jan_rel;
                    $total_febrel+=$row->feb_rel;
                    $total_marrel+=$row->mar_rel;
                    $total_aprrel+=$row->apr_rel;
                    $total_meirel+=$row->mei_rel;
                    $total_junrel+=$row->jun_rel;
                    $total_julrel+=$row->jul_rel;
                    $total_agtrel+=$row->agu_rel;
                    $total_seprel+=$row->sep_rel;
                    $total_oktrel+=$row->okt_rel;
                    $total_novrel+=$row->nov_rel;
                    $total_desrel+=$row->des_rel;
                    $bulan = $row->bulan_tanam;

                    if (strlen($bulan) == 1){
                        $bulan= "0".$bulan;
                    }
                    
             
                    $html .= "<tr>
                            <td size=7 height=4 rowspan=2>".$j."</td>
                            <td size=7 height=4 align=left rowspan=2>".$row->kode_blok."</td>
                            <td size=7 height=4 align=right rowspan=2>".$row->luas."</td>
                            <td size=7 height=4 align=right rowspan=2>".$row->pokok."</td>
                            <td size=7 height=4 align=right rowspan=2>".$row->sph."</td>
                            <td size=7 height=4 align=center rowspan=2>".$bulan."/".$row->tahun_tanam."</td>
                            <td size=7 height=4 align=right>".number_format($row->jan_pot,2,",",".")."</td>
                            <td size=7 height=4 align=right>".number_format($row->feb_pot,2,",",".")."</td>
                            <td size=7 height=4 align=right>".number_format($row->mar_pot,2,",",".")."</td>
                            <td size=7 height=4 align=right>".number_format($row->apr_pot,2,",",".")."</td>
                            <td size=7 height=4 align=right>".number_format($row->mei_pot,2,",",".")."</td>
                            <td size=7 height=4 align=right>".number_format($row->jun_pot,2,",",".")."</td>
                            <td size=7 height=4 align=right>".number_format($row->jul_pot,2,",",".")."</td>
                            <td size=7 height=4 align=right>".number_format($row->agu_pot,2,",",".")."</td>
                            <td size=7 height=4 align=right>".number_format($row->sep_pot,2,",",".")."</td>
                            <td size=7 height=4 align=right>".number_format($row->okt_pot,2,",",".")."</td>
                            <td size=7 height=4 align=right>".number_format($row->nov_pot,2,",",".")."</td>
                            <td size=7 height=4 align=right>".number_format($row->des_pot,2,",",".")."</td>
                            <td size=7 height=4 align=right>".number_format($subTotal,2,",",".")."</td>
                        </tr>
                        <tr>
                            <td size=7 height=4 align=right bgcolor=#6fdc6f>".number_format($row->jan_rel,2,",",".")."</td>
                            <td size=7 height=4 align=right bgcolor=#6fdc6f>".number_format($row->feb_rel,2,",",".")."</td>
                            <td size=7 height=4 align=right bgcolor=#6fdc6f>".number_format($row->mar_rel,2,",",".")."</td>
                            <td size=7 height=4 align=right bgcolor=#6fdc6f>".number_format($row->apr_rel,2,",",".")."</td>
                            <td size=7 height=4 align=right bgcolor=#6fdc6f>".number_format($row->mei_rel,2,",",".")."</td>
                            <td size=7 height=4 align=right bgcolor=#6fdc6f>".number_format($row->jun_rel,2,",",".")."</td>
                            <td size=7 height=4 align=right bgcolor=#6fdc6f>".number_format($row->jul_rel,2,",",".")."</td>
                            <td size=7 height=4 align=right bgcolor=#6fdc6f>".number_format($row->agu_rel,2,",",".")."</td>
                            <td size=7 height=4 align=right bgcolor=#6fdc6f>".number_format($row->sep_rel,2,",",".")."</td>
                            <td size=7 height=4 align=right bgcolor=#6fdc6f>".number_format($row->okt_rel,2,",",".")."</td>
                            <td size=7 height=4 align=right bgcolor=#6fdc6f>".number_format($row->nov_rel,2,",",".")."</td>
                            <td size=7 height=4 align=right bgcolor=#6fdc6f>".number_format($row->des_rel,2,",",".")."</td>
                            <td size=7 height=4 align=right bgcolor=#6fdc6f>".number_format($subTotal2,2,",",".")."</td>
                        </tr>"; 
                     $j++;   
                

            }
        }
         $html .= "<tr>
                    <td size=9 height=4 align=center colspan=2 rowspan=2 bgcolor=#cccccc>  ".$nama_tm."</td>
     
                    <td size=9 height=4 align=right rowspan=2 bgcolor=#cccccc>".number_format($total_luas,2,",",".")."</td>
                    <td size=9 height=4 align=right rowspan=2 bgcolor=#cccccc>".number_format($total_pokok,0,",",".")."</td>
                     <td size=9 height=4 align=center colspan=2 rowspan=2 bgcolor=#cccccc></td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_janpot,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_febpot,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_marpot,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_aprpot,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_meipot,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_junpot,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_julpot,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_agtpot,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_seppot,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_oktpot,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_novpot,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_despot,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total,2,",",".")."</td>
                </tr>
                <tr>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_janrel,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_febrel,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_marrel,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_aprrel,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_meirel,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_junrel,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_julrel,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_agtrel,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_seprel,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_oktrel,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_novrel,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_desrel,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total2,2,",",".")."</td>
                </tr>";  
         
        $total12 +=$total;
        $total_luas2+=$total_luas;   
        $total_pokok2 += $total_pokok;  
        $total_janpot2+=$total_janpot;
        $total_febpot2+=$total_febpot;
        $total_marpot2+=$total_marpot;
        $total_aprpot2+=$total_aprpot;
        $total_meipot2+=$total_meipot;
        $total_junpot2+=$total_junpot;
        $total_julpot2+=$total_julpot;
        $total_agtpot2+=$total_agtpot;
        $total_seppot2+=$total_seppot;
        $total_oktpot2+=$total_oktpot;
        $total_novpot2+=$total_novpot;
        $total_despot2+=$total_despot;
        $total22 +=$total2;
        $total_janrel2+=$total_janrel;
        $total_febrel2+=$total_febrel;
        $total_marrel2+=$total_marrel;
        $total_aprrel2+=$total_aprrel;
        $total_meirel2+=$total_meirel;
        $total_junrel2+=$total_junrel;
        $total_julrel2+=$total_julrel;
        $total_agtrel2+=$total_agtrel;
        $total_seprel2+=$total_seprel;
        $total_oktrel2+=$total_oktrel;
        $total_novrel2+=$total_novrel;
        $total_desrel2+=$total_desrel;
        $z++;
        if ($z == $count){
        $html .= "<tr>
                    <td size=12 height=4 align=center colspan=2 rowspan=2 bgcolor=#cccccc> Total</td>
     
                    <td size=9 height=4 align=right rowspan=2 bgcolor=#cccccc>".number_format($total_luas2,2,",",".")."</td>
                    <td size=9 height=4 align=right rowspan=2 bgcolor=#cccccc>".number_format($total_pokok2,0,",",".")."</td>
                     <td size=9 height=4 align=center colspan=2 rowspan=2 bgcolor=#cccccc></td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_janpot2,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_febpot2,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_marpot2,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_aprpot2,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_meipot2,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_junpot2,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_julpot2,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_agtpot2,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_seppot2,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_oktpot2,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_novpot2,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_despot2,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total12,2,",",".")."</td>
                </tr>
                <tr>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_janrel2,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_febrel2,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_marrel2,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_aprrel2,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_meirel2,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_junrel2,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_julrel2,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_agtrel2,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_seprel2,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_oktrel2,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_novrel2,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total_desrel2,2,",",".")."</td>
                    <td size=9 height=4 align=right bgcolor=#cccccc>".number_format($total22,2,",",".")."</td>
                </tr>"; 
        }
        $p->htmltable($html); 

    //}
}
$date =  date('d-m-Y');
if($print == 'print'){
    $p->output('Laporan kemandoran'.$date.'.pdf','D');
}else{
    $p->output('Laporan kemandoran'.$date.'.pdf','I');
}
?>