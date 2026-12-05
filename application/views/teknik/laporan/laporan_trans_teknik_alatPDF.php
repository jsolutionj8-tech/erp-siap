<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();
// Insert a dynamic image from a URL

//set header
$kode_pt = "";
$nama_pt = "";
$txt = '<table width="100%" align=center>
            <tr>
                <td align=center  size=22 border=0>Daftar Perbaikan Alat</td>
            <tr>
        </table>
        <table width="100%" border="0">
            <tr>
                <td colspan=8 size=9></td>
            </tr>
        </table>';


$p->setHeader($txt);
$p->setFooter('');   
$p->SetMargins(5,12,5,20);
$p->AddPage('P');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
//
$p->setType('Tek_trans3.1');
//set table heading


$html = '
    <table width="100%">                           
        <tr repeat>
            <td rowspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9 width="20">Tanggal</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width="20">No. Asset</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>Nama Asset</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width="10">Qty</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>NPK</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>Nama Mekanik</td>
        </tr>
        <tr repeat>
            <td colspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9 width="20">Kode Maintenance</td>
            <td colspan=4 border=1 valign=middle align=center bgcolor="#86DECF" size=9>Nama Maintenance</td>
        </tr>';


$arr = array();
foreach ($result as $row) {
    if (!in_array($row->tanggal_plan, $arr)) {
        $html .= '<tr bgcolor="#CFF266">
            <td border=1 size=7 align=right>'.$row->tanggal_plan.'</td>
            <td border=1 colspan=5 size=7 align=right>&nbsp;</td>
        </tr>';

        $arr1 = array();
        foreach ($result as $row1){
            if ($row1->tanggal_plan == $row->tanggal_plan) {

                if (!in_array($row1->no_asset, $arr1)) {
                    $html .= '<tr>
                        <td colspan=3 border=1 size=7 align=center bgcolor="#66CAF2">'.$row1->no_asset.'</td>
                        <td colspan=3 border=1 size=7 align=left bgcolor="#66CAF2">'.$row1->nama_asset.'</td>
                    </tr>';
                    
                    $arr2 = array();

                    foreach ($result as $row2){
                        if ($row->tanggal_plan == $row2->tanggal_plan && $row2->no_asset == $row1->no_asset) {

                            if (!in_array($row2->kode_maintenance, $arr2)) {
                                $i=1;
                                $html .= '<tr>
                                            <td border=1 size=7 align=right>&nbsp;</td>
                                            <td border=1 colspan=2 size=7 align=left bgcolor="#F2B566">'.$row2->kode_maintenance.'</td>
                                            <td border=1 colspan=3 size=7 align=left bgcolor="#F2B566">'.$row2->nama_maintenance.'</td>
                                        </tr>';

                                    $arr3 = array();
                                    foreach ($result as $row3){
                                        if ($row->tanggal_plan == $row3->tanggal_plan && $row3->no_asset == $row1->no_asset && $row3->kode_maintenance == $row2->kode_maintenance) {
                                             $html .= '<tr>
                                                    <td border=1011 size=7 align=right>&nbsp;</td>
                                                    <td border=1110 size=7 align=left>NO SKB :</td>
                                                    <td colspan=4 border=1 size=7 align=right>&nbsp;</td>
                                                </tr>';
                                                for ($i=0; $i < 5 ; $i++) { 
                                                    $kode_barang = '';
                                                    if ($i == '0') {
                                                        $kode_barang = 'Kode Barang :';
                                                    }
                                                    $html .= '<tr>
                                                    <td border=1011 size=7 align=right>&nbsp;</td>
                                                        <td border=1010 size=7 align=left>'.$kode_barang.'</td>
                                                        <td border=1 size=7 align=left>&nbsp;</td>
                                                        <td border=1 size=7 align=left>&nbsp;</td>
                                                        <td border=1 size=7 align=left>&nbsp;</td>
                                                        <td border=1 size=7 align=left>&nbsp;</td>
                                                    </tr>';
                                                }
                                        }
                                    }
                                array_push($arr2, $row2->kode_maintenance);
                            }
                        }
                    }
                    array_push($arr1, $row1->no_asset);
                }
            }   
        }
        array_push($arr, $row->tanggal_plan);
    }
}

 
$p->htmltable($html);
$date =  date('H:i');
$p->output('Laporan Perbaikan alat Teknik'.$date.'.pdf','I');

?>