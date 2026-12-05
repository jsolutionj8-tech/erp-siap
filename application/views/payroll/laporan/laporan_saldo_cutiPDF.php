<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();
// Insert a dynamic image from a URL

//set header

$res = $result;
$txt = '<table width="100%" align=center>
            <tr>
                <td align=center  size=22 border=0>Saldo Cuti</td>
            <tr>
        </table>
        <table width="100%">
        <tr>
            <td>
            </td>
        </tr>
        </table>';


$p->setHeader($txt);
$p->setFooter('');   
$p->SetMargins(5,12,5,15);
$p->AddPage('P');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
//
$p->setType('Pay_master7.1');
//set table heading
$html = '
    
    <table width="100%">                           
        <tr repeat>
            <td rowspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>No.</td>
            <td rowspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Npk.</td>
            <td rowspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=50>Nama</td>
            <td rowspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Tgl. Masuk</td>
            <td colspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Periode</td>
            <td colspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Saldo</td>
        </tr>
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Awal</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Akhir</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Cuti</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Realisasi</td>
        </tr>';

$html .= '';
$i= 0;
$arr = array();
foreach ($result as $row) {
    if (!in_array($row->kode_pt, $arr)) {
        $html .="<tr bgcolor='#ffcc66'>
                <td colspan=8 border=1 size=8 align=left>".$row->kode_pt."</td>
            </tr>                   
            ";

        foreach ($result as $row1) {
            if ($row1->kode_pt == $row->kode_pt) {
                $i++;
                $html .="<tr>
                            <td border=1 size=7 align=right>".$i."</td>
                            <td border=1 size=7 align=center>".$row1->kode_npk."</td>
                            <td border=1 size=7 align=left>".$row1->nama."</td>
                            <td border=1 size=7 align=center>".$row1->tgl_masuk."</td>
                            <td border=1 size=7 align=center>".$row1->periode_awal."</td>
                            <td border=1 size=7 align=center>".$row1->periode_akhir."</td>
                            <td border=1 size=7 align=right>".$row1->saldo_cuti."</td>
                            <td border=1 size=7 align=right>".$row1->realisasi_cuti."</td>
                        </tr>                   
                        ";
            }
        } 
        array_push($arr, $row->kode_pt);
    }
} 

 
$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan Saldo Cuti'.$date.'.pdf','D');
}else{
$p->output('Laporan Saldo Cuti'.$date.'.pdf','I');
}
?>