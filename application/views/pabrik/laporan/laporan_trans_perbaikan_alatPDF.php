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
            <td colspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9>Tanggal</td>
            <td colspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9  width="20">No. Asset</td>
            <td colspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9>Nama Alat</td>
            <td rowspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9 width="10">Qty</td>
            <td border=1101 valign=middle align=center bgcolor="#86DECF" size=9 width="10">RF/</td>
            <td rowspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9>Keterangan</td>
            <td rowspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9>NPK</td>
            <td rowspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9>Nama Mekanik</td>
        </tr>
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width="10">No</td>
            <td colspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9 width="20">No. Part</td>
            <td colspan=3 border=1 valign=middle align=center bgcolor="#86DECF" size=9 width="30">Nama. Part</td>
            <td border=0111 valign=middle align=center bgcolor="#86DECF" size=9 width="10">MH</td>
        </tr>';


$arr = array();
foreach ($result as $row) {
    if (!in_array($row->tgl_transaksi, $arr)) {

         $html .= '<tr bgcolor="#CFF266">
            <td colspan=2 border=1 size=7 align=right>'.$row->tgl_transaksi.'</td>
            <td colspan=9 border=1 size=7 align=right>&nbsp;</td>
         </tr>';
 
         $arr1 = array();
         foreach ($result as $row1){
            if ($row1->tgl_transaksi == $row->tgl_transaksi) {
 
                if (!in_array($row1->hm_akhir, $arr1)) {
                     $html .= '<tr>
                        <td colspan=2 border=1 size=7 align=right>&nbsp;</td>
                        <td colspan=2 border=1 size=7 align=center bgcolor="#66CAF2">'.$row1->no_asset.'</td>
                        <td colspan=2 border=1 size=7 align=left bgcolor="#66CAF2">'.$row1->nama_asset.'</td>
                        <td colspan=5 border=1 size=7 align=left bgcolor="#66CAF2">HM :'.$row1->hm_akhir.'</td>
                     </tr>';
                     
                     $arr2 = array();
 
                     foreach ($result as $row2){
                        if ($row->tgl_transaksi == $row2->tgl_transaksi && $row2->hm_akhir == $row1->hm_akhir) {

                            if (!in_array($row2->no_fpb, $arr2)) {
                                 $i=1;
                                 $html .= '<tr>
                                            <td colspan=2 border=1 size=7 align=right>&nbsp;</td>
                                            <td colspan=10 border=1 size=7 align=left bgcolor="#F2B566">'.$row2->no_fpb.'</td>
                                         </tr>';
 
                                     $arr3 = array();
                                     foreach ($result as $row3){
                                        if ($row->tgl_transaksi == $row3->tgl_transaksi && $row3->hm_akhir == $row1->hm_akhir && $row3->no_fpb == $row2->no_fpb) {
                                            if (!in_array($row3->no_serie, $arr3)) {
                                                $html .= '<tr>
                                                    <td border=1 size=7 align=right>'.$i.'</td>
                                                    <td colspan=2 border=1 size=7 align=center>'.$row3->no_serie.'</td>
                                                    <td colspan=3 border=1 size=7 align=left>'.$row3->nama_part.'</td>
                                                    <td border=1 size=7 align=center>'.$row3->jumlah.'</td>
                                                    <td border=1 size=7 align=center>'.$row3->kode_field.'</td>
                                                    <td border=1 size=7 align=left>'.$row3->nama_field.'</td>
                                                    <td border=1 size=7 align=center>'.$row3->npk.'</td>
                                                    <td border=1 size=7 align=left>'.$row3->nama.'</td>
                                                 </tr>';
                                                $i++;
                                                array_push($arr3, $row3->no_serie);
                                            }
                                         }
                                     }
                                array_push($arr2, $row2->no_fpb);
                             }
                         }
                     }
                    array_push($arr1, $row1->hm_akhir);
                 }
             }   
         }
        array_push($arr, $row->tgl_transaksi);
     }
 }

 
$p->htmltable($html);
$date =  date('H:i');
$p->output('Laporan Perbaikan alat Teknik'.$date.'.pdf','I');

?>