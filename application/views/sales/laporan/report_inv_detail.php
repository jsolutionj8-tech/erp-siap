<?php 
ini_set('memory_limit', '-1');
ini_set('max_execution_time', 0);
//require_once(basu_url()'lib/pdf2.inc.php');
if ($export == 'excel'){
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=laporan detail Invoice.xls");
}else{
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();
// Insert a dynamic image from a URL
//set header
$txt = '<table width="100%" align=center>
            <tr>
                <td colspan=5 align=center  size=26 border=0>'.$judul.'</td>
            <tr>
            <tr>
                <td colspan=5 align=center  size=9 border=0>&nbsp;</td>
            <tr>
        </table>';
//set footer
$p->setType("sal_rpt4.2"); 
$p->setFooter("");   
$p->setHeader($txt);
$p->SetMargins(5,12,5,15);
$p->AddPage('L');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
}

//set table heading
$html = '
    <table width="100%"  >                           
        <tr repeat >
            <td height=9 border=1 rowspan=2 valign=middle align=center bgcolor="#86decf" size=9 width=2>No.</td>
            <td border=1 valign=middle align=center bgcolor="#86decf" size=9 width=40 colspan=2>No. Invoice</td>
            <td border=1 valign=middle align=center bgcolor="#86decf" size=9 width=20>NPK Supir</td>
            <td border=1  valign=middle align=center bgcolor="#86decf" align=center rowspan=2 size=9 width=30 >NPK KTU / Jam</td>
            <td valign=middle align=center border=1 bgcolor="#86decf"  size=9 rowspan=2 width=30>Brutto/Tarra </td>
            <td align=center border=1 bgcolor="#86decf" valign="middle" size=9 rowspan=2 width=30>Pot/Bersih</td>
            <td align=center border=1 bgcolor="#86decf" valign="middle" size=9 rowspan=2 width=30>Harga/Total</td>
            <td align=center border=1 bgcolor="#86decf" valign="middle" size=9 >no. DO/Keterangan</td>
        </tr>
        <tr repeat >
            <td height=9 border=1 colspan=2 valign=middle align=center bgcolor="#86decf" size=9 width=2>no.SJ / Tgl</td>
            <td height=9 border=1 valign=middle align=center bgcolor="#86decf" size=9 width=2>No.Mobil</td>
            <td align=center border=1 bgcolor="#86decf" valign="middle" size=9 >Keterangan</td>
        </tr>
        ';
$i=1;
$total=0;
foreach ($firstlevel as $row){
    $firstInv = $row->no_inv;
    $total +=  $row->total;
    if ($row->status_bayar == '1'){
        $status = 'BELUM';
    }else{
        $status = 'SUDAH';
    }
    $html .="<tr>
                <td border=1 size=8 align=right style=bold height=7 valign=middle>".$i."</td>
                <td border=1 align=left size=8 colspan=2 style=bold valign=middle>".$row->no_inv."</td>
                <td border=1 align=center size=8 style=bold valign=middle>".$row->tgl_inv."</td>
                <td border=1 align=left size=8 align=center style=bold valign=middle>".$status."</td>
                <td border=1 align=left size=8 colspan=3 style=bold valign=middle>".$row->keterangan."</td>
                <td border=1 align=right size=8 style=bold valign=middle>".number_format($row->total, 0, ",", ".")."</td>
            </tr>";
    $j=1;
    foreach ($secondlevel as $data){
        $secondInv = $data->no_inv;
        if ($firstInv === $secondInv){
            $html .="<tr>
                        <td border=1011 size=7 align=right height=7 valign=middle rowspan=2></td>
                        <td border=1010 size=7 align=right width=20 valign=middle rowspan=2>".$j."</td>
                        <td border=1 align=left size=7 align=right valign=middle>".$data->no_sj."</td>
                        <td border=1 align=left size=7 align=center valign=middle>".$data->npk_supir."</td>
                        <td border=1 align=left size=7 align=center valign=middle>".$data->npk_ktu."</td>
                        <td border=1 align=right size=7 align=right valign=middle>".number_format($data->bruto, 2, ",", ".")."</td>
                        <td border=1 align=left size=7 align=right valign=middle>".number_format($data->potongan, 2, ",", ".")."</td>
                        <td border=1 align=left size=7 align=right valign=middle>".number_format($data->harga, 2, ",", ".")."</td>
                        <td border=1 align=left size=7 align=center valign=middle>".$data->no_do."</td>
                    </tr>
                    <tr>
                        <td border=1 align=left size=7 align=right valign=middle>Tanggal : ".$data->tgl_sj."</td>
                        <td border=1 align=left size=7 align=center valign=middle>".$data->no_mobil."</td>
                        <td border=1 align=left size=7 align=center valign=middle>".$data->jam_berangkat."</td>
                        <td border=1 align=right size=7 align=right valign=middle>".number_format($data->tarra, 2, ",", ".")."</td>
                        <td border=1 align=left size=7 align=right valign=middle>".number_format($data->bersih, 2, ",", ".")."</td>
                        <td border=1 align=left size=7 align=right valign=middle>".number_format($data->total_harga, 2, ",", ".")."</td>
                        <td border=1 align=left size=7 align=center valign=middle>".$data->keterangan."</td>
                    </tr>";
            $j++;
        }   
    }        
    $i++;        
}
// $html .="<tr>
//             <td border=1 size=9 align=right colspan=9 style=bold valign=middle height=7>TOTAL </td>
//             <td border=1 align=right size=9  style=bold valign=middle height=7>".number_format($total, 0, ",", ".")."</td>
//         </tr>";
if ($export == 'excel'){
    $html = str_replace('width=', '.', $html);
    echo $html;
}else{
    $p->htmltable($html);
    $date =  date('H:i');
    if($print == 'print'){
    $p->output('Laporan Detail Invoice'.$date.'.pdf','D');
    }else{
    $p->output('Laporan Detail Invoice'.$date.'.pdf','I');
    }
}
?>