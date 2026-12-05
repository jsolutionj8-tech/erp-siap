<?php ini_set('memory_limit', '-1');
require_once('lib/lib.php');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION
if ($export == 'excel'){
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=Laporan.xls");
}else{
    $p = new PDF();
    // Insert a dynamic image from a URL

    //set header
    $txt = '<table width="100%" align=center>
                <tr>
                    <td align=center  size=22 border=0>Report Benefit Karyawan</td>
                <tr>
            </table>
            <table width="100%">
            <tr>
                <td></td>
            </tr>
            </table>';



    $p->setHeader($txt);
    $p->setFooter('');   
    $p->SetMargins(5,12,5,15);
    $p->AddPage('P');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');
    //
    $p->setType('Payroll_trans6.1');
}
//set table heading
$html = '
    
    <table width="100%">                           
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>No.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>NPK.</td>
            <td colspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=30>No Transaksi</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=30>Tanggal Transaksi</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=30>Tipe</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=50>Periode</td>
        </tr>';


$arr0 = array();
foreach ($result as $row) {
    if (!in_array($row->no_npk, $arr0)) {
        $i= 0;
        $arr = array();
        $html .="<tr bgcolor='#ffcc66'>
                    <td border=1011 size=7 align=right>&nbsp;</td>
                    <td border=1010 size=7 align=center>".$row->no_npk."</td>
                    <td border=1010 size=7 align=left>".$row->nama."</td>
                    <td border=1110 colspan=6>&nbsp;</td>
                </tr>                   
                ";

        array_push($arr0, $row->no_npk);
        foreach ($result as $row1) {
            if ($row1->no_npk == $row->no_npk) {
                $i++;

                $html .="<tr>
                        <td border=1 size=7 align=right>".$i."</td>
                        <td border=1011>&nbsp;</td>
                        <td colspan=2 border=1010 size=7 align=left>".$row1->no_transaksi."</td>
                        <td border=1 size=7 align=center width=10>".$row1->tgl_transaksi."</td>
                        <td border=1 size=7 align=center width=10>".$row1->kode_benefit." - ".$row1->nama_benefit."</td>
                        <td border=1 size=7 align=center width=10>".$row1->tgl_transaksi." - ".$row1->akhir_transaksi."</td>
                    </tr>                   
                    ";
            }
        }
    }  
}  

if ($export == 'excel'){
    $html = str_replace('width=', '.', $html);
    echo $html;
}else{

    $p->htmltable($html);


    $date =  date('H:i');
    if($print == 'print'){
    $p->output('Laporan '.$date.'.pdf','D');
    }else{
    $p->output('Laporan '.$date.'.pdf','I');
    }
}
?>