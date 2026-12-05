<?php ini_set('memory_limit', '-1');
require_once('lib/lib.php');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";

##PARAM VALIDATION
$p = new PDF();

$txt = '<table width="100%" border=0>
                <tr>         
                        <td align=center  colspan=2 size=21 border=0 height=7>Daftar pemakaian OIL/BBM</td>
                </tr> 
                <tr><td>&nbsp;</td></tr>           
            </table>';

$txt2 ='';
$p->setHeader($txt);
$p->setFooter($txt2); 
$p->SetMargins(5,12,5,15);
$p->AddPage('L');
$p->text(2,"",2,'C');
$p->setType('pabrik_trans4');
$html = ''; 
$html .= '
        <table width="100%" border=0>
          
            <tr repeat>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=5 colspan=2>No.Asset</td>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 >Nama Alat</td>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20 rowspan=2>Jumlah</td>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 colspan=4></td>
            </tr>
            <tr >
                <td border=1  bgcolor="#86DECF" size=9>No.</td>
                <td border=1  bgcolor="#86DECF" size=9 width=30>Tanggal</td>
                <td border=1  bgcolor="#86DECF" size=9>Jenis</td>
                <td border=1  bgcolor="#86DECF" size=9 width=20>HM</td>
                <td border=1  bgcolor="#86DECF" size=9 width=20>Kode</td>
                <td border=1  bgcolor="#86DECF" size=9>Keterangan</td>
                
            </tr>';

foreach ($firstlevel as $row) {

    $html .="<tr>
            <td border=1 colspan=2 align=center size=7 style=bold>".$row->no_asset." </td>
            <td border=1 size=7 style=bold colspan=5>".$row->nama_barang."</td>            
        </tr>";  
    $firstPt = $row->kode_pt;
    $firstAsset= $row->no_asset;
    $i=1;
    $totalJumlah=0;
    foreach ($secondlevel as $row2) {
        $secondPt = $row2->kode_pt;
        $secondAsset=$row2->no_asset;
        $a = trim($firstPt)==trim($secondPt);
        $b = $firstAsset == $secondAsset;
        if ($a & $b){
            $totalJumlah +=$row2->jumlah;
             $html .="<tr>
                        <td border=1 align=center align=right size=7>".$i."</td>
                        <td border=1 align=center size=7 >".$row2->tgl_transaksi."</td>
                        <td border=1 align=left size=7>".$row2->nama_jenis."</td>
                        <td border=1 align=right size=7>".$row2->jumlah."</td>
                        <td border=1 align=right size=7>".$row2->hm."</td>
                        <td border=1 align=center size=7>".$row2->kode_oil."</td>
                        <td border=1 align=left size=7>".$row2->keterangan."</td>
                    </tr>";
                    $i++;
        }
    }
     $html .="<tr>
                        <td border=1 align=center align=right size=9 colspan=3 style=bold>Total</td>
                        <td border=1 align=center size=9 align=right style=bold>".$totalJumlah."</td>
                        <td border=1 colspan=3></td>

                    </tr>";

}



$p->htmltable($html);



$date =  date('H:i');
if($print == 'print'){
    $p->output('Laporan setup mesin pabrik'.$date.'.pdf','D');
}else{
    $p->output('Laporan setup mesin pabrik'.$date.'.pdf','I');
}
?>