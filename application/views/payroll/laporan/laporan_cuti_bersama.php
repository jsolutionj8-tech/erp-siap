<?php ini_set('memory_limit', '-1');
require_once('lib/lib.php');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION
if ($export == 'excel'){
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=Laporan_cuti_bersama.xls");
}else{
    $p = new PDF();
    // Insert a dynamic image from a URL

    //set header
    $txt = '<table width="100%" align=center>
                <tr>
                    <td align=left size=22 border=0>'.$judul.'</td>
                <tr>
            </table>';

    $p->setHeader($txt);
    $p->setFooter('');   
    $p->SetMargins(10,15,10,20);
    $p->AddPage('P');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');
    //
    $p->setType('Payroll_trans6.3');
}
//set table heading
$html = '
    
    <table width="100%">                           
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>No.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Tahun</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=35>Tgl Cuti Bersama</td>
            <td border=1 valign=middle align=left bgcolor="#86DECF" size=9>Keterangan</td>
        </tr>';
$i= 1;
foreach ($result as $row) {      
        $html .="<tr>
                    <td border=1 size=8 align=center>".$i."</td>
                    <td border=1 size=8 align=center>".$row->tahun."</td>
                    <td border=1 size=8 align=center>".date('d/m/Y',strtotime($row->tanggal))."</td>
                    <td border=1 size=8 >".$row->keterangan."</td>
                </tr>";
        $i++;        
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