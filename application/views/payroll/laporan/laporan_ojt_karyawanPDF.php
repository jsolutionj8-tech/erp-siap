<?php ini_set('memory_limit', '-1');
require_once('lib/lib.php');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();
// Insert a dynamic image from a URL

//set header
$txt = '<table width="100%" align=center>
            <tr>
                <td align=center  size=22 border=0>Penilaian OJT Mentoring</td>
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
//set table heading
$html = '
    
    <table width="100%">                           
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>No.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>NPK.</td>
            <td colspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=30>Nama OJT Mentoring</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>Tanggal</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>Nilai</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=25>Kategori</td>
        </tr>';


$arr0 = array();
foreach ($result as $row) {
    if (!in_array($row->no_npk, $arr0)) {
        $i= 0;
        $arr = array();
        $html .="<tr bgcolor='#ffcc66'>
                    <td border=1011 size=7 align=right>&nbsp;</td>
                    <td border=1010 size=7 align=center>".$row->no_npk."</td>
                    <td border=1010 colspan=2 size=7 align=left>".$row->nama."</td>
                    <td border=1110 colspan=5>&nbsp;</td>
                </tr>                   
                ";

        array_push($arr0, $row->no_npk);
        foreach ($result as $row1) {
            if ($row1->no_npk == $row->no_npk) {
                $i++;
                $nama_nilai = "";
                if ($row1->nama_nilai == 'SK') {
                    $nama_nilai = " SANGAT KURANG";
                }else if ($row1->nama_nilai == 'K') {
                    $nama_nilai = " KURANG";
                }else if ($row1->nama_nilai == 'B') {
                    $nama_nilai = " BAIK";
                }else if ($row1->nama_nilai == 'SB') {
                    $nama_nilai = " SANGAT BAIK";
                }

                $html .="<tr>
                        <td border=1 size=7 align=right>".$i."</td>
                        <td border=1>&nbsp;</td>
                        <td border=1010 size=7 align=center>".$row1->kode_ojt."</td>
                        <td border=1010 size=7 align=left>".$row1->nama_ojt."</td>
                        <td border=1 size=7 align=center width=10>".$row1->tgl_ojt."</td>
                        <td border=1 size=7 align=center width=10>".$row1->nilai."</td>
                        <td border=1 size=7 align=center width=25>".$nama_nilai."</td>
                    </tr>                   
                    ";
            }
        }
    }  
}  



$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan Penilaian OJT Mentoring'.$date.'.pdf','D');
}else{
$p->output('Laporan Penilaian OJT Mentoring'.$date.'.pdf','I');
}
?>