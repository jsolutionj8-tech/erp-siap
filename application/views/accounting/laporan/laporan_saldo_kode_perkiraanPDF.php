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
$monthNum  = $bulan;
$dateObj   = DateTime::createFromFormat('!m', $monthNum);
$monthName = $dateObj->format('F'); // March

$txt = '<table width="100%" align=center>
            <tr>
                <td align=center  size=22 border=0>Daftar Saldo Kode Perkiraan</td>
            <tr>
        </table>
        <table width="100%" align=center>
            <tr><td>&nbsp;</td></tr>
        </table>

        <table width="100%" align=center>
            <tr>
                <td align=left  size=8 border=0 colspan="4">'.$site_name[0]->nama_pt.'&nbsp;-&nbsp;'.$site_fullname['nama_pt'].'</td>
                <td align=left  size=8 border=0>Bulan : '.$monthName.',&nbsp;Tahun :'.$tahun.'</td>
            <tr>
        </table>';

$p->setHeader($txt);
$p->setFooter('');   
$p->SetMargins(5,12,5,50);
$p->AddPage('P');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('Acc_trans4.1');

//set table heading
$html = '
    <table width="100%">                           
        <tr repeat>
            <td border=1011 valign=middle align=center bgcolor="#86DECF" size=9 height="8px">Kode</td>
            <td border=1010 valign=middle align=center bgcolor="#86DECF" colspan="6" size=9 width=80>Nama Perkiraan</td>
            <td border=1010 valign=middle align=center bgcolor="#86DECF" size=9>Saldo Awal</td>
            <td border=1010 valign=middle align=center bgcolor="#86DECF" size=9>Jumlah</td>
            <td border=1110 valign=middle align=center bgcolor="#86DECF" size=9>Saldo Akhir</td>
        </tr>';

if (!empty($result)) {
    foreach ($result as $row) {
        $html .="<tr>
                    <td border=1010 size=7 align=center width=10>".masking_perk($row->kode_perkiraan)."</td>";

        if ($row->level == 0) {
            $html .= "<td border=1010 colspan='6' align=left>".$row->nama_perkiraan."</td>";
        }

        if ($row->level == 1) {
            $html .= "<td border=1010 colspan='1' width=0>&nbsp;</td>";
            $html .= "<td border=1010 colspan='5' align=left>".$row->nama_perkiraan."</td>";
        }

        if ($row->level == 2) {
            $html .= "<td border=1010 colspan='1' width=0>&nbsp;</td>";
            $html .= "<td border=1010 colspan='1' width=0>&nbsp;</td>";
            $html .= "<td border=1010 colspan='4' align=left>".$row->nama_perkiraan."</td>";
        }

        if($row->level == 3){
            $html .= "<td border=1010 colspan='1' width=0>&nbsp;</td>";
            $html .= "<td border=1010 colspan='1' width=0>&nbsp;</td>";
            $html .= "<td border=1010 colspan='1' width=0>&nbsp;</td>";
            $html .= "<td border=1010 colspan='3' align=left>".$row->nama_perkiraan."</td>";
                
        }
        if($row->level == 4){
            $html .= "<td border=1010 colspan='1' width=0>&nbsp;</td>";
            $html .= "<td border=1010 colspan='1' width=0>&nbsp;</td>";
            $html .= "<td border=1010 colspan='1' width=0>&nbsp;</td>";
            $html .= "<td border=1010 colspan='1' width=0>&nbsp;</td>";
            $html .= "<td border=1010 colspan='2' align=left>".$row->nama_perkiraan."</td>";
        }

        if($row->level == 5){
            $html .= "<td border=1010 colspan='1' width=0>&nbsp;</td>";
            $html .= "<td border=1010 colspan='1' width=0>&nbsp;</td>";
            $html .= "<td border=1010 colspan='1' width=0>&nbsp;</td>";
            $html .= "<td border=1010 colspan='1' width=0>&nbsp;</td>";
            $html .= "<td border=1010 colspan='1' width=0>&nbsp;</td>";
            $html .= "<td border=1010 colspan='1' align=left>".$row->nama_perkiraan."</td>";
        }
        $html .= "<td border=1010 align=right>".format_number($row->saldo_awal)."</td>";
        $html .= "<td border=1010 align=right>".format_number($row->jumlah)."</td>";
        $html .= "<td border=1010 align=right>".format_number($row->saldo_akhir)."</td></tr>";
    }  
}  
      

$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
    $p->output('Laporan Saldo Kode Perkiraan'.$date.'.pdf','D');
}else{
    $p->output('Laporan Saldo Kode Perkiraan'.$date.'.pdf','I');
}
?>