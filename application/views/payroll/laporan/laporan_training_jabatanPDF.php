<?php ini_set('memory_limit', '-1');
require_once('lib/lib.php');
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
                    <td align=center  size=22 border=0>DAFTAR TRAINING PER JABATAN</td>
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
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=60>Jabatan.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>No.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=120>Nama Training</td>
        </tr>';


$arr0 = array();
$i= 0;
foreach ($result as $row) {
    if (!in_array($row->kode_organisasi, $arr0)) {
        $i++;
        $arr = array();
        $html .="<tr bgcolor='#ffcc66'>
                    <td border=1 size=7 align=right>".$i."</td>
                    <td border=1010 size=7 align=center>".$row->kode_organisasi."</td>
                    <td border=1010 size=7 align=left>".$row->nama_organisasi."</td>
                    <td border=1110 colspan=3>&nbsp;</td>
                </tr>                   
                ";

        $j= 0;
        array_push($arr0, $row->no_npk);
        foreach ($result as $row1) {
            if ($row1->no_npk == $row->no_npk) {
                $j++;
                $html .="<tr>
                        <td border=1 size=7 align=right>&nbsp;</td>
                        <td border=1010>&nbsp;</td>
                        <td border=1 size=7 align=right>".$j."</td>
                        <td border=1 size=7 align=left>".$row1->kode_training." ".$row1->nama_training."</td>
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
    $p->output('Laporan Training Perjabatan'.$date.'.pdf','D');
    }else{
    $p->output('Laporan Training Perjabatan'.$date.'.pdf','I');
    }
}

?>