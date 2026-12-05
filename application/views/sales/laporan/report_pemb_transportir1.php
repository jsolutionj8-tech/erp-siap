<?php 
ini_set('memory_limit', '-1');
ini_set('max_execution_time', 0);
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM

if ($export == 'excel'){
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=Laporan Pembayaran Transportir.xls");
} else {
    global $txt;
    $print ="";
    ##PARAM VALIDATION
    $_isW = 0;
    if(isset($is_w)) {
        $_isW = $is_w;
    }

    $p = new PDF();
    // Insert a dynamic image from a URL
    //set header
    $txt = '<table width="100%" align=center>
                <tr>
                    <td colspan=5 align=center  size=20 border=0>'.$judul.'</td>
                <tr>
                <tr>
                    <td colspan=5 align=center  size=11 border=0>'.$site_fullname['nama_pt'].'</td>
                <tr>
            </table>';

    //set footer
    $p->setType("sal_trans7.2"); 
    $p->setFooter($txt2);  
    $p->setHeader($txt,$_isW);
    $p->SetMargins(5,16,5,25);
    $p->AddPage('P');
    $p->setfont('times','',20);
    $p->text(2,"",2,'C');
}
            
    $html .='<table width=100% border=1>
                <tr repeat>
                    <td align="center" size=8 bgcolor=#86decf width=5  valign=middle rowspan=2>NO.</td>
                    <td align="center" size=8 bgcolor=#86decf width=60 valign=middle colspan=2>PEMBAYARAN TRANSPORTIR</td>
                    <td align="center" size=8 bgcolor=#86decf width=70 valign=middle rowspan=2>KETERANGAN</td>
                    <td align="center" size=8 bgcolor=#86decf width=30 valign=middle rowspan=2>TOTAL</td>
                </tr>
                <tr repeat>               
                    <td border=1 valign=middle align=center bgcolor="#86DECF" size=8 width=40>NOMOR</td>
                    <td border=1 valign=middle align=center bgcolor="#86DECF" size=8 width=20>TANGGAL</td>
                </tr>';
    $i=1;
    $gtotal = 0;
    foreach ($result as $row) {
        $gtotal += $row->total;
        $html .="<tr>
                    <td border=1 size=8 align=center valign=middle> ".$i."</td>
                    <td border=1 size=8 align=center valign=moddle> ".$row->no_transaksi."</td>
                    <td border=1 size=8 align=center valign=middle> ".date('d/m/Y',strtotime($row->tgl_trans))."</td>
                    <td border=1 size=8 align=left  valign=middle> ".$row->keterangan."</td>
                    <td border=1 size=8 align=right  valign=middle> ".number_format($row->total, 0, ",", ".")."</td>
                </tr>";
                $i++;
    }
    
    $html .="<tr>
                <td border=1100 size=8 align=right colspan=4 align=right style=bold valign=middle>GRAND TOTAL</td>
                <td border=1 size=8 align=right valign=middle> ".number_format($gtotal,0,',','.')."</td>
             </tr>";

    $html .= '</table>';         
if ($export == 'excel'){
    $html = str_replace('width=', '.', $html);
    echo $html;
} else {
    $p->htmltable($html);
    $date =  date('H:i');
    if($print == 'print'){
        $p->output('Laporan Pembayaran Transportir'.$date.'.pdf','D');
    }else{
        $p->output('Laporan Pembayaran Transportir'.$date.'.pdf','I');
    }
}
?>