<?php 
ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
if ($export == 'excel'){
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=Laporan so detail.xls");
}else{
    global $txt;
    $print ="";
    ##PARAM VALIDATION

    $p = new PDF();
    // Insert a dynamic image from a URL
}
$i = 0;
$arr = array();

foreach ($result as $row) {
    if (!in_array($row->npk_atasan, $arr)) {
        if ($export == 'excel'){
            $var = 'html';
        }else{
            $var = 'txt';
        }


        ${$var} = '<table width="100%" align=center>
                    <tr>
                        <td align=center  size=22 border=0>LAPORAN PERJALANAN DINAS REKAP</td>
                    <tr>
                    <tr><td>&nbsp;</td></tr>
                    <tr>
                        <td align=left  size=12 border=0>'.$row->nama_pt.'</td>
                    <tr>
                </table>

            <table>
                <tr>
                    <td align=left  size=9 border=0 width="25px">Periode</td>
                    <td size=9>:</td>
                    <td size=9 width=10>'.$this->tool_model->bulanIndo($bulan).'</td>
                    <td size=9 align=center></td>
                    <td size=9>'.$tahun.'</td>
                    <td size=9 width=75></td>
                    <td size=9></td>
                    <td size=9></td>
                <tr>
            </table>  ';
            if ($export == 'pdf'){
                $p->setHeader($txt);
                $p->setFooter('');   
                $p->SetMargins(5,12,5,15);
                $p->AddPage('P');
                $p->setfont('times','',10);
                $p->text(2,"",2,'C');
                //
                $p->setType('Pay_rpt6.2');
            }
            foreach ($result as $row1){
                if ($row->npk_atasan == $row1->npk_atasan && $row->kode_pt == $row1->kode_pt) {
                    

                    $html = '
                        <table width="100%"  border=1>                           
                            <tr repeat >
                                <td border=1 valign=middle align=center bgcolor="#86decf" size=8 width=5>No.</td>
                                <td border=1 valign=middle align=center bgcolor="#86decf" size=8 width=10>NPK</td>
                                <td border=1 valign=middle align=center bgcolor="#86decf" size=8 width=50>Nama Anggota</td>
                                <td border=1 valign=middle align=center bgcolor="#86decf" size=8 width=10>Tanggal</td>
                                <td border=1 valign=middle align=center bgcolor="#86decf" align=center size=8>Total Plan</td>
                                <td border=1 valign=middle align=center bgcolor="#86decf" align=center size=8>Total Real</td>
                                <td border=1 valign=middle align=center bgcolor="#86decf" align=center size=8>Total Sisa</td>
                                <td border=1 valign=middle align=center bgcolor="#86decf" align=center size=8 width=50>Keterangan</td>
                            </tr>
                            <tr>
                                <td colspan=2 align=left  size=9 border=1001 width="25px">Atasan</td>
                                <td colspan=11 size=9 width=10 border=1100> :'.$row1->npk_atasan.'----->'.$row1->nama2.'</td>
                            <tr>';
                    $j=0;
                    $total_plan = 0;
                    $total_real = 0;
                    $total_sisa = 0;

                    $arr2 = array();
                    $arr3 = array();
                    foreach ($result as $row2){
                        if ($row->kode_pt == $row2->kode_pt && $row1->npk_atasan == $row2->npk_atasan) {
                            if (!in_array($row2->tgl_transaksi, $arr2) && !in_array($row2->no_npk."#".$row2->no_dl, $arr3)) {
                                $j++;
                                $total_plan += floatval($row2->total_plan);
                                $total_real += floatval($row2->total_real);
                                $total_sisa += floatval($row2->total_sisa);

                                $html .='
                                <tr>
                                    <td rowspan=2 size=7 border=1 align=right valign=middle>'.$j.'</td>
                                    <td rowspan=2 size=7 border=1 align=center valign=middle>'.$row2->no_npk.'</td>
                                    <td rowspan=2 size=7 border=1 align=left valign=middle>'.$row2->nama1.'</td>
                                    <td size=7 border=1 align=center valign=middle>'.$row2->tgl_awal.'</td>
                                    <td rowspan=2 size=7 border=1 align=right valign=middle>'.number_format($row2->total_plan, 0, ",", ".").'</td>
                                    <td rowspan=2 size=7 border=1 align=right valign=middle>'.number_format($row2->total_real, 0, ",", ".").'</td>
                                    <td rowspan=2 size=7 border=1 align=right valign=middle>'.number_format($row2->total_sisa, 0, ",", ".").'</td>
                                    <td size=7 border=1 align=left valign=middle>'.$row2->ket_tujuan.'</td>
                                </tr>
                                <tr>
                                    <td size=7 border=1 align=center valign=middle>'.$row2->tgl_akhir.'</td>
                                    <td size=7 border=1 align=left valign=middle>'.$row2->ket_hasil.'</td>
                                </tr>';
                                array_push($arr2, $row2->tgl_transaksi);
                                array_push($arr3, $row2->no_npk."#".$row2->no_dl);
                            }
                        }
                    }


                    $html .="<tr>
                                <td border=1 align=center colspan=4 size=8 style=bold>Total Keseluruhan ".$row->nama2." </td>
                                <td border=1 align=right size=7 style=bold>".number_format($total_plan, 2, ",", ".")."</td>
                                <td border=1 align=right size=7 style=bold>".number_format($total_real, 0, ",", ".")."</td>
                                <td border=1 align=right size=7 style=bold>".number_format($total_sisa, 0, ",", ".")."</td>
                                <td border=0110 align=right></td>
                            </tr>     
                        </table> ";

                    
                }
            }
            array_push($arr, $row->npk_atasan);
        if ($export == 'excel'){
            $html = str_replace('width=', '.', $html);
            echo $html;
        }else{
            $p->htmltable($html);
            $date =  date('H:i');
            $p->output('Laporan Perjalanan Dinas'.$date.'.pdf','I');
        }
            
    }
}

?>