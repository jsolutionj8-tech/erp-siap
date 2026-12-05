<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION
if ($export == 'excel'){
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=Laporan so detail.xls");
}else{
    $p = new PDF();
    // Insert a dynamic image from a URL

    //set header


    $txt = '<table width="100%" align=center>
                <tr>
                    <td align=center  size=22 border=0>Penilaian Karya</td>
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
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>Tanggal</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Nilai</td>
        </tr>';


$arr0 = array();
foreach ($result as $row) {
    if (!in_array($row->no_npk, $arr0)) {
       
        $arr = array();
        $html .="<tr bgcolor='#ffcc66'>
                    <td border=1011 size=7 align=right>&nbsp;</td>
                    <td border=1010 size=7 align=center>".$row->no_npk."</td>
                    <td border=1010 size=7 align=left>".$row->nama."</td>
                    <td border=1110 colspan=2>".$row->kode_dept." ".$row->nama_organisasi." </td>
                </tr>                   
                ";

        array_push($arr0, $row->no_npk);
        $i= 0;
        $total = 0;
        foreach ($result as $row1) {
            $i++;
            if ($row1->no_npk == $row->no_npk) {
                $html .="<tr>
                        <td border=1011 size=7 align=right>".$i."</td>
                        <td border=1010 >&nbsp;</td>
                        <td border=1110 size=7 align=left>".$row1->kode_pk." &nbsp; ".$row1->nama_penilaian."</td>
                        <td border=1110 size=7 align=center>".$row1->tgl_pk."</td>
                        <td border=1110 size=7 align=center>".$row1->nilai_pk."</td>
                    </tr>                   
                    ";
                $total += intval($row1->nilai_pk);
            }
        }
        $html .="<tr bgcolor=#9999ff >
                        <td border=1011 size=7 align=right>NILAI :</td>
                        <td border=1010 >".$row1->kategori."</td>
                        <td border=1110 size=7 align=left>&nbsp;</td>
                        <td border=1010 size=7 align=center>TOTAL : </td>
                        <td border=1110 size=7 align=center>".$total."</td>
                    </tr>                   
                    ";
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