<?php 
ini_set('memory_limit', '-1');
ini_set('max_execution_time', 0);
//require_once(basu_url()'lib/pdf2.inc.php');
if ($export == 'excel'){
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=laporan SPB rekap.xls");
}else{
    $this->load->library('fpdf');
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
                    <td colspan=5 align=center  size=10 border=0>&nbsp;</td>
                <tr>
            </table>';
    //set footer
    $p->setType("sal_rpt3.2"); 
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
            <td height=9 border=1 valign=middle rowspan=2 align=center bgcolor="#86decf" size=9 width=2>No.</td>
            <td border=1 valign=middle align=center rowspan=2 bgcolor="#86decf" size=9 >No. SJ / Tanggal</td>
            <td border=1 valign=middle align=center bgcolor="#86decf" size=9 >NPK Supir</td>
            <td border=1  valign=middle align=center bgcolor="#86decf" align=center size=9 >NPK KTU / Jam</td>
            <td valign=middle align=center border=1 bgcolor="#86decf" size=9 >Bruto / Tara</td>
            <td align=center border=1 bgcolor="#86decf" valign="middle" size=9>POT/Bersih</td>
            <td valign=middle align=center border=1 bgcolor="#86decf" size=9>Hrga/Total</td>
            <td valign=middle align=center border=1 bgcolor="#86decf" size=9>No. DO/Keterangan</td>            
        </tr>
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86decf" size=9 >LOKASI</td>
            <td border=1  valign=middle align=center bgcolor="#86decf" align=center size=9 >BULAN</td>
            <td valign=middle align=center border=1 bgcolor="#86decf" size=9 >TAHUN</td>
            <td align=center border=1 bgcolor="#86decf" valign="middle" size=9>JUMLAH</td>
            <td valign=middle align=center border=1 bgcolor="#86decf" size=9>SATUAN</td>
            <td valign=middle align=center border=1 bgcolor="#86decf" size=9>Keterangan</td>
        </tr>
        ';
$i=1;
foreach ($firstlevel as $row){
    $firstSJ = $row->no_sj;
    $html .="<tr>
                <td border=0111 height=7 rowspan=2 size=7 align=right valign=middle>".$i."</td>
                <td border=0101 align=center size=7>".$row->no_sj."</td>
                <td border=0101 align=center size=7>".$row->npk_supir."</td>
                <td border=0101 align=center size=7>".$row->npk_ktu."</td>
                <td border=0101 align=right size=7>".number_format($row->bruto, 2, ",", ".")."</td>
                <td border=0101 align=right size=7>".number_format($row->potongan, 2, ",", ".")."</td>
                <td border=0101 align=right size=7>".number_format($row->harga, 0, ",", ".")."</td>
                <td border=0101 align=center size=7>".$row->no_do."</td>
            </tr>
            <tr>
                <td border=0111 align=center size=7> Tanggal : ".$row->tgl."</td>
                <td border=0111 align=center size=7>".$row->no_mobil."</td>
                <td border=0111 align=center size=7>".$row->jam."</td>
                <td border=0111 align=right size=7>".number_format($row->tarra, 2, ",", ".")."</td>
                <td border=0111 align=right size=7>".number_format($row->bersih, 2, ",", ".")."</td>
                <td border=0111 align=right size=7>".number_format($row->total_harga, 0, ",", ".")."</td>
                <td border=0111 align=center size=7>".$row->keterangan."</td>
            </tr>";

    $i++;
    $j=1;
    $total=0;
    foreach ($secondlevel as $data){
        $secondSJ = $data->no_sj;

        if ($firstSJ == $secondSJ){
           $total += $data->jumlah;  
           $html .="<tr>
                
                <td border=1 align=right colspan=2 size=7>".$j."</td>
                <td border=1 align=center size=7>".$data->lokasi."</td>
                <td border=1 align=center size=7>".$data->bulan."</td>
                <td border=1 align=right size=7>".$data->tahun."</td>
                <td border=1 align=right size=7>".number_format($data->jumlah, 2, ",", ".")."</td>
                <td border=1 align=right size=7>".$data->satuan."</td>
                <td border=1 align=center size=7>".$data->keterangan."</td>
            </tr>"; 
            $j++;
        }     
    }   
    $html .="<tr>
                <td border=01 height=7 size=9 colspan=5 align=right style=bold>TOTAL</td>
                <td border=1 size=9 align=right style=bold>".number_format($total, 2, ",", ".")."</td>
                <td border=1 align=center ></td>
                <td border=1 align=center ></td>
            </tr>";     
}
$html .="</table>";
if ($export == 'excel'){
    $html = str_replace('width=', '.', $html);
    echo $html;
}else{
    $p->htmltable($html);
    $date =  date('H:i');
    if($print == 'print'){
    $p->output('Laporan SPB Ringkas'.$date.'.pdf','D');
    }else{
    $p->output('Laporan SPB Ringkas'.$date.'.pdf','I');
    }
}
?>