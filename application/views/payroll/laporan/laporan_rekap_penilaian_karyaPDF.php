<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
if ($export == 'excel'){
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=Laporan so detail.xls");
}else{
    ##PARAM VALIDATION

    $p = new PDF();
    // Insert a dynamic image from a URL

    //set header


    $txt = '<table width="100%" align=center>
                <tr>
                    <td align=center  size=22 border=0>Rekap Penilaian Karya</td>
                <tr>
            </table>
            <table width="100%">
            <tr><td></td></tr>
            </table>';


    $p->setHeader($txt);
    $p->setFooter('');   
    $p->SetMargins(5,12,5,15);
    $p->AddPage('P');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');
    //
    $p->setType('Payroll_trans6.1');
    //set table heading
}
$html = '
    
    <table width="100%">                           
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>No.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Npk.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=80>Nama PK.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>Nilai</td>
        </tr>';


$arr0 = array();
$total = 0;
$i = 0;
foreach ($result as $row) {
    if (!in_array($row->no_npk, $arr0)) {
        $i++;
        $arr = array();
        foreach ($result as $row1) {
            if ($row1->no_npk == $row->no_npk) {
                $total += intval($row1->nilai_pk);
            }
        }
        $html .="<tr bgcolor='#ffcc66'>
                    <td border=1011 size=7 align=right>".$i."</td>
                    <td border=1010 size=7 align=center>".$row->no_npk."</td>
                    <td border=1110 size=7 align=left>".$row->nama."</td>
                    <td border=1 align=right>".$total." </td>
                </tr>                   
                ";

        array_push($arr0, $row->no_npk);
        
      
    }  
}  
if ($export == 'excel'){
    $html = str_replace('width=', '.', $html);
    echo $html;
}else{
    $p->htmltable($html);


    $date =  date('H:i');
    if($print == 'print'){
    $p->output('Laporan Penilaian Karya'.$date.'.pdf','D');
    }else{
    $p->output('Laporan Penilaian Karya'.$date.'.pdf','I');
    }    
}

?>