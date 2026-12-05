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

        </tr>  
        <tr>
            <td colspan="19" height=10 valign=middle size=11>'.$site_name.'</td>
        </tr>';
    $p->text(0,"",0,'C');
    $j=1;

    $firstAfd = $row->afdelling;



    $html .='<tr >
                <td colspan="19" height=10 valign=middle size=11>Afdelling '.$row->afdelling.'</td>
            </tr>';
    foreach ($firstLevel as $row){
        $afd2 = $row->afdelling;
        if ($firstAfd == $afd2){

            $bulan = $row->bulan_tanam;

            if (strlen($bulan) == 1){
                $bulan= "0".$bulan;
            }

            if ($row->jan_tm =='-3'){
                $jan_tm ='0';
            }else{
                $jan_tm =$row->jan_tm;
            }

            if ($row->feb_tm =='-3'){
                $feb_tm ='0';
            }else{
                $feb_tm =$row->feb_tm;
            }

            if ($row->mar_tm =='-3'){
                $mar_tm ='0';
            }else{
                $mar_tm =$row->mar_tm;
            }

            if ($row->apr_tm =='-3'){
                $apr_tm ='0';
            }else{
                $apr_tm =$row->apr_tm;
            }

            if ($row->mei_tm =='-3'){
                $mei_tm ='0';
            }else{
                $mei_tm =$row->mei_tm;
            }

            if ($row->jun_tm =='-3'){
                $jun_tm ='0';
            }else{
                $jun_tm =$row->jun_tm;
            }

            if ($row->jul_tm =='-3'){
                $jul_tm ='0';
            }else{
                $jul_tm =$row->jul_tm;
            }

            if ($row->agu_tm =='-3'){
                $agu_tm ='0';
            }else{
                $agu_tm =$row->agu_tm;
            }

            if ($row->sep_tm =='-3'){
                $sep_tm ='0';
            }else{
                $sep_tm =$row->sep_tm;
            }

            if ($row->okt_tm =='-3'){
                $okt_tm ='0';
            }else{
                $okt_tm =$row->okt_tm;
            }

            if ($row->nov_tm =='-3'){
                $nov_tm ='0';
            }else{
                $nov_tm =$row->nov_tm;
            }
            
            if ($row->des_tm =='-3'){
                $des_tm ='0';
            }else{
                $des_tm =$row->des_tm;
            }

            $html .= "<tr>
                    <td size=11 height=4 >".$j."</td>
                    <td size=11 height=4 align=left >".$row->kode_blok."</td>
                    <td size=11 height=4 align=right>".$row->luas."</td>
                    <td size=11 height=4 align=right >".$row->pokok."</td>
                    <td size=11 height=4 align=right >".$row->sph."</td>
                    <td size=11 height=4 align=center >".$bulan."/".$row->tahun_tanam."</td>
                    <td size=9 height=4 align=right>".number_format($jan_tm,0,",",".")."</td>
                    <td size=9 height=4 align=right>".number_format($feb_tm,0,",",".")."</td>
                    <td size=9 height=4 align=right>".number_format($mar_tm,0,",",".")."</td>
                    <td size=9 height=4 align=right>".number_format($apr_tm,0,",",".")."</td>
                    <td size=9 height=4 align=right>".number_format($mei_tm,0,",",".")."</td>
                    <td size=9 height=4 align=right>".number_format($jun_tm,0,",",".")."</td>
                    <td size=9 height=4 align=right>".number_format($jul_tm,0,",",".")."</td>
                    <td size=9 height=4 align=right>".number_format($agu_tm,0,",",".")."</td>
                    <td size=9 height=4 align=right>".number_format($sep_tm,0,",",".")."</td>
                    <td size=9 height=4 align=right>".number_format($okt_tm,0,",",".")."</td>
                    <td size=9 height=4 align=right>".number_format($nov_tm,0,",",".")."</td>
                    <td size=9 height=4 align=right>".number_format($des_tm,0,",",".")."</td>

                </tr>
              "; 
             $j++;   
        }

    }

    $p->htmltable($html); 
}
$date =  date('d-m-Y');
if($print == 'print'){
    $p->output('Laporan Jumlah tm'.$date.'.pdf','D');
}else{
    $p->output('Laporan Jumlah tm'.$date.'.pdf','I');
}
?>