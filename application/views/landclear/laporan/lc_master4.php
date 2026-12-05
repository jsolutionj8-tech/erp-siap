<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();
// Insert a dynamic image from a URL

$txt = '<table width="100%" align=center>
            <tr>
                <td align=center  size=24 border=0>Standar Potensi Marihat</td>
            <tr>

        </table>

      ';

      
$p->setHeader($txt);
$p->setFooter(''); 
$p->SetMargins(5,12,5,15);
$p->AddPage('P');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('lc_master4');

$html = '
        <table width="100%"  border=1>                           
            <tr repeat >
             <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 rowspan=2 width=5>No</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 rowspan=2 width=10>Tahun</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 rowspan=2 width=10>Awal</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 rowspan=2 width=10>Akhir</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 colspan=3>Ton/HA</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 colspan=9>Ton/Pokok</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 rowspan=2>SPH</td>
            </tr>
            <tr repeat>
              <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >S1</td>
              <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >S2</td>
              <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >S3</td>
              <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >P1</td>
              <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >RBT1</td>
              <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >RJT1</td>
              <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >P2</td>
              <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >RBT2</td>
              <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >RJT2</td>
              <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >P3</td>
              <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >RBT3</td>
              <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >RJT3</td>
            </tr>
            
        </table>';
$i=1;        


foreach ($firstlevel as $row){

    $html .='<tr>
              <td border=1 size=8   height=7 border=1 align=right valign=middle >'.$i.'</td>
              <td border=1 size=8   height=7 border=1 align=right valign=middle >'.$row->umur_tahun.'</td>
              <td border=1 size=8   height=7 border=1 align=right valign=middle >'.$row->umur_bulan_awal.'</td>
              <td border=1 size=8   height=7 border=1 align=right valign=middle >'.$row->umur_bulan_akhir.'</td>
              <td border=1 size=8   height=7 border=1 align=right valign=middle >'.number_format($row->ts1,2,',','.').'</td>
              <td border=1 size=8   height=7 border=1 align=right valign=middle >'.number_format($row->ts2,2,',','.').'</td>
              <td border=1 size=8   height=7 border=1 align=right valign=middle >'.number_format($row->ts3,2,',','.').'</td>
              <td border=1 size=8   height=7 border=1 align=right valign=middle >'.number_format($row->ps1,3,',','.').'</td>
              <td border=1 size=8   height=7 border=1 align=right valign=middle >'.number_format($row->rbt1,3,',','.').'</td>
              <td border=1 size=8   height=7 border=1 align=right valign=middle >'.number_format($row->rjt1,3,',','.').'</td>
              <td border=1 size=8   height=7 border=1 align=right valign=middle >'.number_format($row->ps2,3,',','.').'</td>
              <td border=1 size=8   height=7 border=1 align=right valign=middle >'.number_format($row->rbt2,3,',','.').'</td>
              <td border=1 size=8   height=7 border=1 align=right valign=middle >'.number_format($row->rjt2,3,',','.').'</td>
              <td border=1 size=8   height=7 border=1 align=right valign=middle >'.number_format($row->ps3,3,',','.').'</td>
              <td border=1 size=8   height=7 border=1 align=right valign=middle >'.number_format($row->rbt3,3,',','.').'</td>
              <td border=1 size=8   height=7 border=1 align=right valign=middle >'.number_format($row->rjt3,3,',','.').'</td>
              <td border=1 size=8   height=7 border=1 align=right valign=middle >'.$row->sph.'</td>
             </tr>';
    $i++;
}

$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('laporan standar marihat'.$date.'.pdf','D');
}else{
$p->output('laporan standar marihat'.$date.'.pdf','I');
}
?>