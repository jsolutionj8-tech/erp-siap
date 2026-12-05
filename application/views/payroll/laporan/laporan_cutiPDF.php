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
                    <td align=center  size=22 border=0>'.$judul.'</td>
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
    $p->AddPage('L');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');
    $p->setType('Payroll_trans6.1');
}
//set table heading
$html = '
    
    <table width="100%">                           
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>No.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>NPK.</td>
            <td colspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=30>No Transaksi</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=25>Tgl Transaksi</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=25>Tgl Awal</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=25>Tgl Akhir</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>Hari</td>
            <td border=1 valign=middle align=left bgcolor="#86DECF" size=9 width=80>Keterangan</td>
        </tr>';


$arr0 = array();
$x=1;
foreach ($result as $row) {
    if (!in_array($row->no_npk, $arr0)) {   
        $arr = array();
        $html .="<tr bgcolor='#ffcc66'>
                    <td border=1011 size=7 align=left>".$x.')'."</td>
                    <td border=1010 size=7 align=center>".$row->no_npk."</td>
                    <td border=1010 size=7 align=left>".$row->nama."</td>
                    <td border=1110 colspan=6>&nbsp;</td>
                </tr>                   
                ";

        array_push($arr0, $row->no_npk);
        $arr1 = array();
        $cuti = 0;
        $i= 0;
        foreach ($result as $row1) {
            if ($row1->no_npk == $row->no_npk) {
                $i++;
                if(trim($row1->sts_cuti) == 'CUTI BESAR') {
                    $color = "bgcolor='#fc948a'";
                } else {
                    $color = '';
                }
                $html .="<tr ".$color.">
                            <td border=1 size=7 align=right colspan=2>".$i."</td>
                            <td colspan=2 border=1010 size=7 align=left>".$row1->no_transaksi."</td>
                            <td border=1 size=7 align=center width=10>".date('d/m/Y', strtotime($row1->tgl_transaksi))."</td>
                            <td border=1 size=7 align=center width=10>".date('d/m/Y', strtotime($row1->tgl_mulai))."</td>
                            <td border=1 size=7 align=center width=10>".date('d/m/Y', strtotime($row1->tgl_akhir))."</td>
                            <td border=1 size=7 align=right width=10>".$row1->jml_hari."</td>
                            <td border=1 size=7 align=left width=10>".strtoupper($row1->keterangan)."</td>
                        </tr>";

                $cuti += floatval($row1->jml_hari);
            }
        }
                $cuti = $cuti;
                $html .="<tr bgcolor='#df9fbf'>
                            <td colspan=6 border=1011 size=7 align=right>&nbsp;</td>
                            <td border=1010 size=7 align=left style=bold>TOTAL CUTI :</td>
                            <td border=1010 size=7 align=right style=bold>".$cuti."</td>
                            <td border=1110 colspan=6 size=7 align=left>&nbsp;</td>
                        </tr>";
        $x++; 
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