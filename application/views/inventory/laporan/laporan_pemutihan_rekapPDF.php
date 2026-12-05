<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$date =  date('H:i');

##PARAM VALIDATION



$is_images = '';
$txt = '<table width="100%" border=0>
            <tr>         
                <td align=center  colspan=2 size=21 border=0 height=7 >Rekap Pemutihan Barang</td>
            </tr> 
            <tr>
                <td width=25 >&nbsp;</td>
                <td border=0 valign=top align=left size=9>'.$site_name['nama_pt'].'</td>
            </tr>    
        </table>';

$txt2 ='';
if($export == 'excel'){
    header("Content-type: application/vdn-ms-excel");
    header("Content-Disposition: attachment; filename=Laporan Rakap Pemutihan ".$date.".xls");
}else{
    $print ="";
    $p = new PDF();
    $p->setHeader($txt);
    $p->setFooter($txt2);   
    $p->SetMargins(5,12,5,15);
    $p->AddPage('L');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');
    $p->setType('Inv_rep7.1');
}


//set table heading
$html = '
    <table width="100%"  border=1>                           
        <tr repeat>
            <td rowspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=5>No.</td>
            <td colspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=60>Pemutihan Barang</td>
            <td rowspan=2  valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=40>Nama Gudang</td>
            <td rowspan=2  valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=60>Keterangan</td>
            <td rowspan=2  valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=40>Total</td>
            <td rowspan=2  valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=20>Inventory Asset</td>
        </tr>
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=40>Nomor </td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>TGL</td>
        </tr>';
$i= 0;
foreach ($result as $row) {
    $i++;
    $jenis = '';
    if ($row->status_barang == '1') {
        $jenis = 'Inventory';
    }else{
        $jenis = 'Asset';
    }
    $html .="<tr>
                <td border=1 align=right size=7>".$i."</td>
                <td border=1 align=center size=7>".$row->no_ba."</td>
                <td border=1 align=center size=7>".$row->tgl_ba."</td>
                <td border=1 align=center size=7>".$row->nama_gudang."</td>
                <td border=1 align=center size=7>".$row->keterangan."</td>
                <td border=1 align=right size=7>".number_format($row->total, 0 ,",", ".")."</td>
                <td border=1 align=center size=7>".$jenis."</td>
            </tr>";
}

$html .="</table>";
if($export == 'excel'){
    $html = str_replace('width=','.',$html);
    echo $html;
}else{
    $p->htmltable($html);
    if($print == 'print'){
    $p->output('Laporan Rekap Pemutihan'.$date.'.pdf','D');
    }else{
    $p->output('Laporan Rekap Pemutihan'.$date.'.pdf','I');
    }
}

?>