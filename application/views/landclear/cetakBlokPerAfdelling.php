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





$htg="";
$totalLuas=0;
$totalPokok=0;
$z=0;
foreach ($grupAfdelling as $row){
    $count = count($grupAfdelling);
    
    $p->setFooter($txt2);   
    $p->setHeader($txt);
    $p->SetMargins(5,15,5,15);
    $p->AddPage('P');
    $p->setfont('times','',15);
    $p->text(0,"",0,'C');
    $html = '<table  width=100% border=1 >
        <tr repeat=1>
            <td align="center" rowspan=2 width=2 size=11 bgcolor=#86decf height=10 valign=middle><b>No.</b></td>
            <td align="center" rowspan=2 width=30 size=11 bgcolor=#86decf valign=middle><b>Blok</b></td>
            <td align="center" rowspan=2 size=11 bgcolor=#86decf valign=middle><b>Luas/Ha  </b></td>
            <td align="center" width=30 colspan=2 size=11 bgcolor=#86decf valign=middle><b>Jumlah</b></td>
            <td align="center" width=30 colspan=2 size=11 bgcolor=#86decf valign=middle><b>Tanam</b></td>
            <td align="center" width=30 colspan=4 size=11 bgcolor=#86decf valign=middle><b>Tonase Panen TM : '.$tahun_panen.' </b></td>
        </tr>     
        <tr repeat=1>
            <td align="center" size=11  bgcolor=#86decf valign=middle height=10>POKOK</td>
            <td align="center" size=11  bgcolor=#86decf valign=middle>SPH</td>
            <td align="center" size=11  bgcolor=#86decf valign=middle>Bln</td>
            <td align="center" size=11  bgcolor=#86decf valign=middle>Tahun</td>
            <td align="center" size=11  bgcolor=#86decf valign=middle>Periode</td>
            <td align="center" size=11  bgcolor=#86decf valign=middle>/Thn</td>
            <td align="center" size=11  bgcolor=#86decf valign=middle>/Bln</td>
            <td align="center" size=11  bgcolor=#86decf valign=middle>/Hari</td>
        </tr>  
        <tr>
            <td colspan="11" height=10 valign=middle size=11>'.$site_name.'</td>
        </tr>
        
        ';
    $firstAfd = $row->afdelling;

    if ($row->stat_perhitungan == "ts1"){
        $htg = 'Metode Perhitungan Ton/Ha (ts1)';
    }else if ($row->stat_perhitungan == 'ts2'){
        $htg = 'Metode Perhitungan Ton/Ha (ts2)';
    }else if ($row->stat_perhitungan == 'ts3'){
        $htg = 'Metode Perhitungan Ton/Ha (ts3)';
    }else if ($row->stat_perhitungan == 'ps1'){
        $htg = 'Metode Perhitungan Ton/Pokok (ps1)';
    }else if ($row->stat_perhitungan == 'ps2'){
        $htg = 'Metode Perhitungan Ton/Pokok (ps2)';
    }else if ($row->stat_perhitungan == 'ps3'){
        $htg = 'Metode Perhitungan Ton/Pokok (ps3)';
    }

    $html .='<tr >
                <td colspan="7" height=10 valign=middle size=11>Afdelling '.$row->afdelling.'</td>
                 <td colspan="5" height=10 valign=middle size=11>'.$htg.'</td>           
            </tr>';
    $luas2=0;
    $pokok2=0;
    foreach ($grupPeriode as $row){
        $afd2 = $row->afdelling;
          
        $i=1;
        $lastPanen='';  
        $luas=0;   
        $pokok = 0 ;  
        $totalTahun=0;
        $totalBulan=0;
        $totalHari=0;
        if ($firstAfd == $afd2){
            $periode1 = $row->aaperiode;     
            foreach ($firstLevel as $row){
                $panen = $row->periode;
                $afd3 = $row->afdelling;
                $periode2 = $row->periode;
                if (($firstAfd == $afd3) && ($periode1 == $periode2)){
                    $luas += $row->luas;
                    $pokok += $row->pokok;
                    $totalTahun += $row->potensipertahun;
                    $totalBulan += $row->potensiperbulan;
                    $totalHari += $row->potensiperhari;
                    $html .= "<tr>
                            <td size=10 height=4>".$i."</td>
                            <td size=10 height=4 align=left>".$row->kode_blok."</td>
                            <td size=10 height=4 align=right>".$row->luas."</td>
                            <td size=10 height=4 align=right>".$row->pokok."</td>
                            <td size=10 height=4 align=right>".$row->sph."</td>
                            <td size=10 height=4 align=center>".$row->bulan_tanam."</td>
                            <td size=10 height=4 align=center>".$row->tahun_tanam."</td>
                            <td size=10 height=4 align=center>".$panen."</td>
                            <td size=10 height=4 align=right>".$row->potensipertahun."</td>
                            <td size=10 height=4 align=right>".$row->potensiperbulan."</td>
                            <td size=10 height=4 align=right>".$row->potensiperhari."</td>
                        </tr>";
                        $i++;                    
                }
            }
           $html .= "<tr>
                <td size=11 height=4 colspan='2' bgcolor=#cccccc></td>
                <td size=11 height=4 bgcolor=#cccccc align=right>".number_format($luas,2,",",".")."</td>
                <td size=11 height=4 bgcolor=#cccccc align=right>".number_format($pokok,0,",",".")."</td>
                <td size=11 height=4 colspan=3 bgcolor=#cccccc align=center>Total Periode : </td>
                <td size=11 height=4 bgcolor=#cccccc align=center>".$lastPanen."</td>
                <td size=11 height=4 bgcolor=#cccccc align=right>".number_format($totalTahun,2,",",".")."</td>
                <td size=11 height=4 bgcolor=#cccccc align=right>".number_format($totalBulan,2,",",".")."</td>
                <td size=11 height=4 bgcolor=#cccccc align=right>".number_format($totalHari,2,",",".")."</td>
            </tr>";  
            $luas2 +=$luas;
            $pokok2 +=$pokok;           
        }
        
        
    }
    $html .= "<tr>
                    <td size=11 height=4 colspan='2' bgcolor=#cccccc>Afdelling ".$firstAfd."</td>
                    <td size=11 height=4 bgcolor=#cccccc align=right>".number_format($luas2,2,",",".")."</td>
                    <td size=11 height=4 bgcolor=#cccccc align=right>".number_format($pokok2,0,",",".")."</td>
                    <td size=11 height=4 colspan=7 bgcolor=#cccccc align=center>&nbsp;</td>
                  </tr>";  
    $totalLuas +=$luas2;
    $totalPokok +=$pokok2;   

    $z++;
    if ($z == $count){
        $html .= "<tr>
            <td size=12 height=4 colspan='2' bgcolor=#cccccc>Total </td>
            <td size=11 height=4 bgcolor=#cccccc align=right>".number_format($totalLuas,2,",",".")."</td>
            <td size=11 height=4 bgcolor=#cccccc align=right>".number_format($totalPokok,0,",",".")."</td>
            <td size=11 height=4 colspan=7 bgcolor=#cccccc align=center><-- Total Kebun ".$site_name."</td>
          </tr>";     
    }           
    $p->htmltable($html); 
}     

       
 
$date =  date('d-m-Y');
if($print == 'print'){
    $p->output('Laporan kemandoran'.$date.'.pdf','D');
}else{
    $p->output('Laporan kemandoran'.$date.'.pdf','I');
}
?>