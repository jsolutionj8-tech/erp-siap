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
                <td align=center  valign=middle size=25 border=0>Master Blok</td>
            <tr>
        </table>  ';
//set footer
$txt2 = "
    "; 
$p->setFooter($txt2);   
$p->setHeader($txt);
$p->SetMargins(5,15,5,15);
$p->AddPage('P');
$p->setfont('times','',15);
$p->text(0,"",0,'C');



$html = '<table  width=100% border=1 >
        <tr repeat=1>
            <td align="center" rowspan=2 width=2 size=10 bgcolor=#86decf height=10 valign=middle><b>No.</b></td>
            <td align="center" rowspan=2 width=30 size=10 bgcolor=#86decf valign=middle><b>Blok</b></td>
            <td align="center" rowspan=2 size=10 bgcolor=#86decf valign=middle><b>Luas/Ha  </b></td>
            <td align="center" width=30 colspan=2 size=10 bgcolor=#86decf valign=middle><b>Jumlah</b></td>
            <td align="center" width=20 colspan=2 size=10 bgcolor=#86decf valign=middle><b>Tanam</b></td>
            <td align="center" width=30 colspan=4 size=10 bgcolor=#86decf valign=middle><b>Tonase Panen TM : '.$tahun_panen.'</b></td>
            <td align="center" rowspan=2 width=2 size=10 bgcolor=#86decf height=10 valign=middle>Status Perhitungan</td>
        </tr>     
        <tr repeat=1>
            <td align="center" size=10  bgcolor=#86decf valign=middle height=10>POKOK</td>
            <td align="center" size=10  bgcolor=#86decf valign=middle>SPH</td>
            <td align="center" size=10  bgcolor=#86decf valign=middle>Bln</td>
            <td align="center" size=10  bgcolor=#86decf valign=middle>Tahun</td>
            <td align="center" size=10  bgcolor=#86decf valign=middle>Periode</td>
            <td align="center" size=10  bgcolor=#86decf valign=middle>/Thn</td>
            <td align="center" size=10  bgcolor=#86decf valign=middle>/Bln</td>
            <td align="center" size=10  bgcolor=#86decf valign=middle>/Hari</td>
        </tr>  
        <tr>
            <td colspan="12" height=10 valign=middle size=10>'.$site_name.'</td>
        </tr>          
        ';

foreach ($firstLevel as $row){     
    $html .="<tr>
            <td colspan='12' height=10 valign=middle size=10>Tahun Tanam : ".$row->tahun_tanam."</td>
        </tr>";
    $j=1;
    $i=1;
    $lastPanen='';  
    $luas=0;   
    $pokok = 0 ;  
    $totalTahun=0;
    $totalBulan=0;
    $totalHari=0;
    $firstTahun = $row->tahun_tanam;
    foreach ($secondLevel as $row2){
        $secondTahun = $row2->tahun_tanam;
        $panen = $row2->periode;
        
        if ($firstTahun == $secondTahun){
            $luas += $row2->luas;
            $pokok += $row2->pokok;
            $totalTahun += $row2->potensipertahun;
            $totalBulan += $row2->potensiperbulan;
            $totalHari += $row2->potensiperhari;            
            $html .= "<tr>
                    <td size=8 height=4>".$j."</td>
                    <td size=8 height=5 align=right>".$row2->kode_blok."</td>
                    <td size=8 height=5 align=right>".$row2->luas."</td>
                    <td size=8 height=5 align=right>".$row2->pokok."</td>
                    <td size=8 height=5 align=right>".$row2->sph."</td>
                    <td size=8 height=5 align=center>".$row2->bulan_tanam."</td>
                    <td size=8 height=5 align=center>".$row2->tahun_tanam."</td>
                    <td size=8 height=5 align=center>".$panen."</td>
                    <td size=8 height=5 align=right>".$row2->potensipertahun."</td>
                    <td size=8 height=5 align=right>".$row2->potensiperbulan."</td>
                    <td size=8 height=5 align=right>".$row2->potensiperhari."</td>
                    <td size=8 height=5 align=right>".$row2->stat_perhitungan."</td>
                </tr>"; 
               
           }
           $j++;
         
        }
        $html .= "<tr>
                <td size=10 height=5 colspan='2' bgcolor=#cccccc></td>
                <td size=10 height=5 bgcolor=#cccccc align=right>".number_format($luas,2,",",".")."</td>
                <td size=10 height=5 bgcolor=#cccccc align=right>".number_format($pokok,0,",",".")."</td>
                <td size=10 height=5 colspan=3 bgcolor=#cccccc align=center>Tahun : ".$firstTahun." </td>
                <td size=10 height=5 bgcolor=#cccccc align=center>".$lastPanen."</td>
                <td size=10 height=5 bgcolor=#cccccc align=right>".number_format($totalTahun,2,",",".")."</td>
                <td size=10 height=5 bgcolor=#cccccc align=right>".number_format($totalBulan,2,",",".")."</td>
                <td size=10 height=5 bgcolor=#cccccc align=right>".number_format($totalHari,2,",",".")."</td>
                <td bgcolor=#cccccc>&nbsp;</td>
            </tr>";
    }

$p->htmltable($html); 
$date =  date('d-m-Y');
if($print == 'print'){
    $p->output('Laporan kemandoran'.$date.'.pdf','D');
}else{
    $p->output('Laporan kemandoran'.$date.'.pdf','I');
}
?>