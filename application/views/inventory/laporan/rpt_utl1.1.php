<?php 
ini_set('memory_limit', '-1');
ini_set('max_execution_time', 0);
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION
// header("Content-type: application/vdn-ms-excel");
// header("Content-Disposition: attachment; filename=master biodata.xls");
 $p = new PDF();
// Insert a dynamic image from a URL
//set header
$param['site_id'] = $kode_pt;
$site= $this->accounting_model->model_list_accounting_pt_name($param);
$site_fullname = $this->accounting_model->getSiteFullName($kode_pt);
$txt = '<table width="100%" align=center>
            <tr>
                <td colspan=5 align=center  size=26 border=0>Kartu Stok</td>
            <tr>
            <tr>
                <td colspan=5 align=center  size=10 border=0>'.$site[0]->nama_pt.' - '.$site_fullname['nama_pt'].'</td>
            <tr>
        </table>';
// //set footer
$p->setType("sal_rpt4.1"); 
$p->setFooter("");   
$p->setHeader($txt);
$p->SetMargins(5,12,5,15);
$p->AddPage('P');
$p->setfont('times','',10);
$p->text(2,"",2,'C');


//set table heading
$html = '
    <table width="100%"  >                           
        <tr repeat >
            <td height=9 border=1 valign=middle align=center bgcolor="#86decf" size=9 width=2>No.</td>
            <td border=1 valign=middle align=center bgcolor="#86decf" size=9 width=10>Kode</td>
            <td border=1 valign=middle align=center bgcolor="#86decf" size=9 width=50>No. REF</td>
            <td border=1  valign=middle align=center bgcolor="#86decf" align=center size=9 width=20 >Tanggal</td>
            <td valign=middle align=center border=1 bgcolor="#86decf" size=9 width=80>Keterangan </td>
            <td align=center border=1 bgcolor="#86decf" valign="middle" size=9 >Masuk</td>
            <td align=center border=1 bgcolor="#86decf" valign="middle" size=9 >Keluar</td>
        </tr>
        ';
$i=1;
$total=0;
foreach ($firstlevel as $row){
    $kodeFirst = $row->kode_barcode;
    $html .="<tr>
                <td border=1 size=7 align=right valign=middle height=7 style=bold>".$i."</td>
                <td border=1 align=center size=7 valign=middle colspan=2 style=bold>".$row->kode_barcode."</td>
                <td border=1 align=center size=7 valign=middle style=bold>".$row->kode_barang."</td>
                <td border=1 align=left size=7 valign=middle colspan=2 style=bold>".$row->nama_barang." -- SO Tgl.".$row->tanggal."</td>
                 <td border=1 align=right size=7 valign=middle  style=bold>".number_format($row->stok_akhir, 2, ",", ".")."</td>

            </tr>";
    $i++;        
    $j=0;
    $totalMasuk=0;
    $totalKeluar=0;
    foreach ($secondlevel as $row2){
        $kodeSecond = $row2->kode;
        $a = $kodeFirst == $kodeSecond;
        $is_mutasi= $row2->is_mutasi;
       if($is_mutasi == 't'){
            $keterangan = "Diserahkan kepada : ".$row2->nama_pt_mutasi;
        }else{
            $keterangan = "Diserahkan kepada : ".$row2->nama;
        }
        
        if ($a){
            $totalKeluar +=$row2->jumlah;
            $keluar = $row2->jumlah;
            $j++;
            $html .="<tr>
                        <td border=1 align=right size=7 valign=middle colspan=2>".$j."</td>
                        <td border=1 align=center size=7 valign=middle >".$row2->id."</td>
                        <td border=1 align=left size=7 valign=middle>".$row2->tgl."</td>
                        <td border=1 align=left size=7 valign=middle >".$keterangan."</td>
                        <td border=1 align=right size=7 valign=middle >0</td>
                        <td border=1 align=right size=7 valign=middle >".number_format($keluar, 2, ",", ".")."</td>
                    </tr>";
        }
    }

     foreach ($thirdlevel as $row3){
        $kodeThird = $row3->kode;
        $b = $kodeFirst == $kodeThird;
    
        
        if ($b){
            $totalMasuk +=$row3->jumlah;
            $masuk = $row3->jumlah;
            $jenis_ttg= $row3->jenis_ttg;
            if($jenis_ttg == '3'){
                $keterangan = "Diterima dari : ".$row3->nama_pt_mutasi;
            }else{
                $keterangan = "Dibeli dari : ".$row3->nama;
            }
     
            $j++;
            $html .="<tr>
                        <td border=1 align=right size=7 valign=middle colspan=2>".$j."</td>
                        <td border=1 align=center size=7 valign=middle >".$row3->id."</td>
                        <td border=1 align=left size=7 valign=middle>".$row3->tgl."</td>
                        <td border=1 align=left size=7 valign=middle >".$keterangan."</td>
                        <td border=1 align=right size=7 valign=middle >".number_format($masuk, 2, ",", ".")."</td>
                        <td border=1 align=right size=7 valign=middle>0</td>
                    </tr>";
        }
    }
    if($j==0){
        $html .="<tr>
                <td border=1 align=right size=7 valign=middle colspan=2>1</td>
                <td border=1 align=center size=7 valign=middle ></td>
                <td border=1 align=left size=7 valign=middle></td>
                <td border=1 align=left size=7 valign=middle  ></td>
                <td border=1 align=right size=7 valign=middle >0</td>
                <td border=1 align=right size=7 valign=middle >0</td>
            </tr>";
    }
    $html .="<tr>
                <td border=1 align=right size=7 valign=middle colspan=5 style=bold>TOTAL</td>
                <td border=1 align=right size=7 valign=middle style=bold >".number_format($totalMasuk, 2, ",", ".")."</td>
                <td border=1 align=right size=7 valign=middle style=bold >".number_format($totalKeluar, 2, ",", ".")."</td>
            </tr>";
    $saldo = $row->stok_akhir + $totalMasuk-$totalKeluar;
    $html .="<tr>
                <td border=1 align=right size=7 valign=middle colspan=5 style=bold>SALDO ---- ".$row->nama_barang."</td>
                <td border=1 align=right size=7 valign=middle colspan=2 style=bold>".number_format($saldo, 2, ",", ".")."</td>
                
            </tr>";
}
/*  $html .="<tr>
                <td border=1 size=9 align=right colspan=5 style=bold valign=middle height=7>TOTAL</td>
                <td border=1 align=right size=9 style=bold valign=middle>".number_format($total, 0, ",", ".")."</td>
            </tr>";
//             */
 $p->htmltable($html);
//echo $html;

$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan SPB Ringkas'.$date.'.pdf','D');
}else{
$p->output('Laporan SPB Ringkas'.$date.'.pdf','I');
}
?>