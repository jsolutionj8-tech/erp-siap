<?php ini_set('memory_limit', '-1');
require_once('lib/lib.php');
##INIT PARAM
global $txt;
$html='';
if ($export == 'excel'){
    $var = 'html';
}else{
    $var = 'txt';
}
if(isset($site_name[0]->nama_pt)){
    $nama_pt = $site_name[0]->nama_pt.'&nbsp;-&nbsp;'.$site_fullname['nama_pt'];
}else{
    $nama_pt="";
}

${$var}  = '<table width="100%" align=center>
            <tr>
                <td align=center  size=24 border=0>Laporan Rekap Cost</td>
            <tr>
           <tr>      
                <td align=left ><br>'.$nama_pt.'</td>         
 
            </tr>
        </table>';
if ($export == 'excel'){
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=laporan Neraca ".$kode_pt.".xls");
}else{
$print ="";
##PARAM VALIDATION

$p = new PDF();
// Insert a dynamic image from a URL



      
$p->setHeader($txt);
$p->setFooter(''); 
$p->SetMargins(5,12,5,15);
$p->AddPage('L');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('act_rpt9.1');
}
$html .= '<table width="100%"  border=1>                           
            <tr repeat >
                <td border=1 rowspan=2 valign=middle align=center bgcolor="#86decf" size=7 width=5>No</td>
                <td border=1 rowspan=2 valign=middle align=center bgcolor="#86decf" size=7 >Blok</td>
                <td border=1 rowspan=2 valign=middle align=center bgcolor="#86decf" size=7 >Luas</td>
                <td border=1 colspan=5 valign=middle align=center bgcolor="#86decf" size=7 >HK</td>
                <td border=1 rowspan=2 valign=middle align=center bgcolor="#86decf" size=7 >Total</td>
                <td border=1 rowspan=2 valign=middle align=center bgcolor="#86decf" size=7 >Rp/Ha</td>
            </tr>   
            <tr repeat >
                <td border=1 valign=middle align=center bgcolor="#86decf" size=7 >LC</td>
                <td border=1 valign=middle align=center bgcolor="#86decf" size=7 >LCC</td>
                <td border=1 valign=middle align=center bgcolor="#86decf" size=7 >Tanam KS</td>
                <td border=1 valign=middle align=center bgcolor="#86decf" size=7 >PERAWATAN</td>
                <td border=1 valign=middle align=center bgcolor="#86decf" size=7 >PANEN</td>
            </tr>          
    ';
$i=1;        
$total_luas=0;
$total_hk_lc=0;
$total_hk_lcc=0;
$total_hk_tks=0;
$total_hk_perawatan=0;
$total_hk_panen=0;
$grand_total=0;
$total_rp_ha=0;
foreach ($firstlevel as $row){
    $total = $row->hk_lc + $row->hk_lcc + $row->hk_tks +$row->hk_perawatan + $row->hk_panen;
    $rp_ha = $total / $row->luas;
    $html .= '
            <tr>
                <td border=1 valign=middle align=right size=7 >'.$i.'</td>
                <td border=1 valign=middle align=left size=7 >'.$row->kode_blok.'</td>
                <td border=1 valign=middle align=right size=7 >'.number_format($row->luas,2,",",".").'</td>
                <td border=1 valign=middle align=right size=7 >'.number_format($row->hk_lc,2,",",".").'</td>
                <td border=1 valign=middle align=right size=7 >'.number_format($row->hk_lcc,2,",",".").'</td>
                <td border=1 valign=middle align=right size=7 >'.number_format($row->hk_tks,2,",",".").'</td>
                <td border=1 valign=middle align=right size=7 >'.number_format($row->hk_perawatan,2,",",".").'</td>
                <td border=1 valign=middle align=right size=7 >'.number_format($row->hk_panen,2,",",".").'</td>
                <td border=1 valign=middle align=right size=7 >'.number_format($total,2,",",".").'</td>
                <td border=1 valign=middle align=right size=7 >'.number_format($rp_ha,2,",",".").'</td>
                
            </tr>';
    $i++;
    $total_luas         +=  $row->luas;
    $total_hk_lcc       +=  $row->hk_lc;
    $total_hk_lcc       +=  $row->hk_lcc;
    $total_hk_tks       +=  $row->hk_tks;
    $total_hk_perawatan +=  $row->hk_perawatan;
    $total_hk_panen     +=  $row->hk_panen;
    $grand_total        +=  $total;
    $total_rp_ha        +=  $rp_ha;
}

$html .= '
            <tr>
                <td border=1 valign=middle align=right size=7 colspan=2>Total</td>
                <td border=1 valign=middle align=right size=7 >'.number_format($total_luas,2,",",".").'</td>
                <td border=1 valign=middle align=right size=7 >'.number_format($total_hk_lc,2,",",".").'</td>
                <td border=1 valign=middle align=right size=7 >'.number_format($total_hk_lcc,2,",",".").'</td>
                <td border=1 valign=middle align=right size=7 >'.number_format($total_hk_tks,2,",",".").'</td>
                <td border=1 valign=middle align=right size=7 >'.number_format($total_hk_perawatan,2,",",".").'</td>
                <td border=1 valign=middle align=right size=7 >'.number_format($total_hk_panen,2,",",".").'</td>
                <td border=1 valign=middle align=right size=7 >'.number_format($grand_total,2,",",".").'</td>
                <td border=1 valign=middle align=right size=7 >'.number_format($total_rp_ha,2,",",".").'</td>
                
            </tr>';
 if ($export == 'excel'){

    $html .='<table>';
}

 if ($export == 'excel'){
    
    $html = str_replace('width=', '.', $html);
    echo $html;

}else{
    $p->htmltable($html);
    $date =  date('H:i');
    if($print == 'print'){
    $p->output('laporan neraca '.$kode_pt.'.pdf','D');
    }else{
    $p->output('laporan neraca'.$kode_pt.'.pdf','I');
    }
}
?>