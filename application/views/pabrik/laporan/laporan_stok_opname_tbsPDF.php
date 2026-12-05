<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');

//pilihan export
if ($export == 'excel'){
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=laporan stok opname tbs.xls");
}else{
    $this->load->library('fpdf');
    ##INIT PARAM
    global $txt;
    $print ="";
    ##PARAM VALIDATION

    $p = new PDF();
    $txt = '<table width="100%" align=center>
                    <tr>
                        <td align=center  size=22 border=0>LAPORAN STOK OPNAME TBS</td>
                    <tr>
                    <tr><td>&nbsp;</td></tr>
                    <tr>
                        <td align=left  size=12 border=0>'.$site_name['nama_pt'].'</td>
                    <tr>
                </table>';


    $p->setHeader($txt);
    $p->setFooter('');   
    $p->SetMargins(5,12,5,15);
    $p->AddPage('L');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');
    $p->setType('Pab_rpt3.1');
}
//set table heading
$html = '
    <table width="100%">                           
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>No.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>No. Stok Opnme</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>Tgl Awal Opname</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>Tgl Opname</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Stok Pada Tgl Awal Opname (Kg)</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Transaksi Timbangan (Kg)</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>TBS Yang Diolah (Kg)</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Stok TBS (Kg)</td>
        </tr>';

$i= 0;
foreach ($result as $row) {
    $i++;
    $html .="<tr>
                <td border=1 align=center size=7 width=10>".$i."</td>
                <td border=1 align=center size=7 width=40>".$row->kode_stok_opname."</td>
                <td border=1 align=center size=7 width=10>".date('d-m-Y', strtotime($row->tgl_akhir_opname))."</td>
                <td border=1 align=center size=7 width=10>".date('d-m-Y', strtotime($row->tgl_stok_opname))."</td>
                <td border=1 valign=middle align=right size=7 width=10>".number_format($row->sisa_tbs_kmrn, 2, ",", ".")."</td>
                <td border=1 valign=middle align=right size=7 width=10>".number_format($row->stok_1, 2, ",", ".")."</td>
                <td border=1 valign=middle align=right size=7 width=10>".number_format($row->stok_3, 2, ",", ".")."</td>
                <td border=1 valign=middle align=right size=7 width=10>".number_format($row->stok_2, 2, ",", ".")."</td>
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
    $p->output('Laporan Stok Opname Tbs'.$date.'.pdf','D');
    }else{
    $p->output('Laporan Stok Opname Tbs'.$date.'.pdf','I');
    }  
}
?>