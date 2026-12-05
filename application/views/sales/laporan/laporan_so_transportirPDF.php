<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();
// Insert a dynamic image from a URL

$txt = '<table width="100%" align=center border=0>
            <tr>
                <td colspan=3 align=center  size=24 border=0>Lampiran Biaya Transport</td>
            <tr>
            <tr>
                <td colspan=3 height=10>&nbsp;</td>
            <tr>
            <tr>
                <td border=0 width=20> No. SO </td>
                <td border=0 width=2> : </td>
                <td border=0> '.$first_level[0]->no_so.' </td>
            </tr>
            <tr>
                <td border=0 width=20> Tanggal SO </td>
                <td border=0 width=2> : </td>
                <td border=0> '.date('d/m/Y', strtotime($first_level[0]->tgl_so)).' </td>
            </tr>
            <tr>
                <td border=0 width=20> Periode </td>
                <td border=0 width=2> : </td>
                <td border=0> '.date('d/m/Y', strtotime($first_level[0]->awal_kontrak)). ' s/d ' .date('d/m/Y', strtotime($first_level[0]->akhir_kontrak)).' </td>
            </tr>
            <tr>
                <td border=0 width=20> Buyer </td>
                <td border=0 width=2> : </td>
                <td border=0> '.$first_level[0]->nama_suplier.' </td>
            </tr>
        </table>
      ';
      
$p->setHeader($txt);
$p->setFooter(''); 
$p->SetMargins(10,12,5,15);
$p->AddPage('P');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('Sal_rpt1.3');

$html = '
        <table width="100%"  border=1>                           
            <tr repeat >
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=10>No</td>
                <td  border=1 valign=middle align=left bgcolor="#86decf" size=9 >Nama Transportir</td>
                <td  border=1 valign=middle align=left bgcolor="#86decf" size=9 width=50>Tujuan</td>
                <td  border=1 valign=middle align=right bgcolor="#86decf" size=9 >Harga</td>
                <td  border=1 valign=middle align=right bgcolor="#86decf" size=9 width=25>Qty</td>
                <td  border=1 valign=middle align=right bgcolor="#86decf" size=9 >Subtotal</td>
            </tr>            
        ';
$i=1;        
foreach ($first_level as $row){
    $firstKode = $row->no_so;
    $i=1;
    foreach ($second_level as $row2) {
        $secondKode = $row2->no_so;
        $secondSuplier = $row2->kode_suplier;
        $a = $firstKode==$secondKode;
        $b = $row->buyer == $row2->kode_suplier;
        if ($a && $b){
            $i++;
            $j=1;
            $total=0;    
            foreach ($third_level as $row3) {
                $thirdKode = $row3->no_so;
                $thirdSuplier = $row3->kode_suplier;
                $c = $firstKode==$thirdKode;
                $d = $secondSuplier==$thirdSuplier;
                if ($c && $d){
                    $total += $row3->subtotal;
                     $html .='<tr>
                        <td border=1 size=8  height=7 border=1 align=center valign=middle >'.$j.'</td>
                        <td border=1 size=8  height=7 border=1 align=left valign=middle >'.$row3->nama_transportir.'</td>
                        <td border=1 size=8  height=7 border=1 align=left valign=middle >'.$row3->tujuan.'</td>
                        <td border=1 size=8  height=7 border=1 align=right valign=middle >'.number_format($row3->harga,'2',',','.').'</td>
                        <td border=1 size=8  height=7 border=1 align=right valign=middle >'.number_format($row3->qty,'0',',','.').' '.$row3->satuan.'</td>
                        <td border=1 size=8  height=7 border=1 align=right valign=middle >'.number_format($row3->subtotal,'2',',','.').'</td>
                    </tr>';
                    $j++;
                    
                }
            }
            $html .='<tr>
            <td border=1 size=8  height=7 border=1 align=right style=bold valign=middle colspan=5>Total Biaya Transport</td>
            <td border=1 size=8  height=7 border=1 align=right style=bold valign=middle colspan=1>'.number_format($total,'2',',','.').'</td>
            </tr>';

        }
         
    }
}

$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('laporan detail biaya transport'.$date.'.pdf','D');
}else{
$p->output('laporan detail biaya transport'.$date.'.pdf','I');
}
?>