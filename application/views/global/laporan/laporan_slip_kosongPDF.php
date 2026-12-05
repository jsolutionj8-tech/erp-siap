<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION
function terbilang($x) {
  $abil = array("", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas");
  if ($x < 12)
    return " " . $abil[$x];
  elseif ($x < 20)
    return Terbilang($x - 10) . "belas";
  elseif ($x < 100)
    return Terbilang($x / 10) . " puluh" . Terbilang($x % 10);
  elseif ($x < 200)
    return " seratus" . Terbilang($x - 100);
  elseif ($x < 1000)
    return Terbilang($x / 100) . " ratus" . Terbilang($x % 100);
  elseif ($x < 2000)
    return " seribu" . Terbilang($x - 1000);
  elseif ($x < 1000000)
    return Terbilang($x / 1000) . " ribu" . Terbilang($x % 1000);
  elseif ($x < 1000000000)
    return Terbilang($x / 1000000) . " juta" . Terbilang($x % 1000000);
}

$p = new PDF();
// Insert a dynamic image from a URL

    //set header

    $txt = '<table width="100%" align=center>
                <tr>
                    <td colspan=2 align=center  size=20 border=0>SLIP GAJI</td>
                <tr>
                <tr> 
                    <td width=10></td>
                    <td align=left  size=8 border=0>&nbsp;[KOSONG]</td>
                <tr>
            </table>

        <table>
            <tr>
                <td align=left  size=11 border=0 width="25px">NPK</td>
                <td size=11>:</td>
                <td size=11 width=10>[KOSONG]</td>
                <td size=11 align=center>---></td>
                <td size=11>:</td>
                <td size=11>[KOSONG]</td>
            <tr>
        </table>
        <table width="100%">
            <tr>
                <td border=0010></td>
            </tr>
        </table>   ';
      
    $p->setHeader($txt);
    $p->setFooter(''); 
    $p->SetMargins(5,12,5,30);
    $p->AddPage('P','custom');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');

    //set table heading
    $html = '
        <table width="100%"  border=1>                           
            <tr>
                <td border=1001 width=10></td>
                <td colspan=5 border=1100 valign=left align=left size=8>PENDAPATAN</td>
                <td border=1001 width=10></td>
                <td colspan=5 border=1100 valign=left align=left size=8>POTONGAN</td>
            </tr>
            <tr>
                <td align=right border=1001>1.</td>
                <td colspan=2 border=1000 align=left size=8 width=30>Gaji Pokok</td>
                <td colspan=1 border=1000 align=left size=8 width=10>:</td>
                <td colspan=1 border=1000 align=right size=8 width=30>'.number_format(0, 2, ",", ".").'</td>
                <td border=1100 width=5></td>
                <td align=right border=1001>1.</td>
                <td colspan=2 border=1000 align=left size=8 width=30>Pinjaman</td>
                <td colspan=1 border=1000 align=left size=8 width=10>:</td>
                <td colspan=1 border=1000 align=right size=8 width=35>'.number_format(0, 2, ",", ".").'</td>
                <td border=1100 width=5></td>
            </tr>
            <tr>
                <td border=0001></td>
                <td colspan=4 border=0 valign=left align=left size=8>Tunjangan :</td>
                <td border=0100></td>
                <td align=right border=0001>2.</td>
                <td colspan=2 border=0 align=left size=8>Koperasi</td>
                <td colspan=1 border=0 align=left size=8 width=10>:</td>
                <td colspan=1 border=0 align=right size=8>'.number_format(0, 2, ",", ".").'</td>
                <td border=0100></td>
            </tr>
            <tr>
                <td align=right border=0001>2.</td>
                <td colspan=2 border=0 align=left size=8>Jabatan</td>
                <td colspan=1 border=0 align=left size=8 width=10>:</td>
                <td colspan=1 border=0 align=right size=8>'.number_format(0, 2, ",", ".").'</td>
                <td border=0100></td>
                <td align=right border=0001>3.</td>
                <td colspan=2 border=0 align=left size=8>Uang Makan</td>
                <td colspan=1 border=0 align=left size=8 width=10>:</td>
                <td colspan=1 border=0 align=right size=8>'.number_format(0, 2, ",", ".").'</td>
                <td border=0100></td>
            </tr>
            <tr>
                <td align=right border=0001>3.</td>
                <td colspan=2 border=0 align=left size=8>Uang Makan</td>
                <td colspan=1 border=0 align=left size=8 width=10>:</td>
                <td colspan=1 border=0 align=right size=8>'.number_format(0, 2, ",", ".").'</td>
                <td border=0100></td>
                <td align=right border=0001>4.</td>
                <td colspan=2 border=0 align=left size=8>IURAN JKK 0,54 % (Prs)</td>
                <td colspan=1 border=0 align=left size=8 width=10>:</td>
                <td colspan=1 border=0 align=right size=8>'.number_format(0, 2, ",", ".").'</td>
                <td border=0100></td>
            </tr>
            <tr>
                <td align=right border=0001>4.</td>
                <td colspan=2 border=0 align=left size=8>IURAN JMKK 0,54% (Prs)</td>
                <td colspan=1 border=0 align=left size=8 width=10>:</td>
                <td colspan=1 border=0 align=right size=8>'.number_format(0, 2, ",", ".").'</td>
                <td border=0100></td>
                <td align=right border=0001>5.</td>
                <td colspan=2 border=0 align=left size=8>IURAN JKM 0,30 % (Prs)</td>
                <td colspan=1 border=0 align=left size=8 width=10>:</td>
                <td colspan=1 border=0 align=right size=8>'.number_format(0, 2, ",", ".").'</td>
                <td border=0100></td>
            </tr>
            <tr>
                <td align=right border=0001>5.</td>
                <td colspan=2 border=0 align=left size=8>IURAN JKM 0,30 (Prs)</td>
                <td colspan=1 border=0 align=left size=8 width=10>:</td>
                <td colspan=1 border=0 align=right size=8>'.number_format(0, 2, ",", ".").'</td>
                <td border=0100></td>
                <td align=right border=0001>6.</td>
                <td colspan=2 border=0 align=left size=8>IURAN JHT 0,37 % (Prs)</td>
                <td colspan=1 border=0 align=left size=8 width=10>:</td>
                <td colspan=1 border=0 align=right size=8>'.number_format(0, 2, ",", ".").'</td>
                <td border=0100></td>
            </tr>
            <tr>
                <td align=right border=0001>6.</td>
                <td colspan=2 border=0 align=left size=8>IURAN JHT 0,37 (Prs)</td>
                <td colspan=1 border=0 align=left size=8 width=10>:</td>
                <td colspan=1 border=0 align=right size=8>'.number_format(0, 2, ",", ".").'</td>
                <td border=0100></td>
                <td align=right border=0001>7.</td>
                <td colspan=2 border=0 align=left size=8>IURAN JKS 0,40 % (Prs)</td>
                <td colspan=1 border=0 align=left size=8 width=10>:</td>
                <td colspan=1 border=0 align=right size=8>'.number_format(0, 2, ",", ".").'</td>
                <td border=0100></td>
            </tr>
            <tr>
                <td align=right border=0001>7.</td>
                <td colspan=2 border=0 align=left size=8>IURAN JKS 0,40 (Prs)</td>
                <td colspan=1 border=0 align=left size=8 width=10>:</td>
                <td colspan=1 border=0 align=right size=8>'.number_format(0, 2, ",", ".").'</td>
                <td border=0100></td>
                <td align=right border=0001>8.</td>
                <td colspan=2 border=0 align=left size=8>IURAN JKS 0,50 % (Kry)</td>
                <td colspan=1 border=0 align=left size=8 width=10>:</td>
                <td colspan=1 border=0 align=right size=8>'.number_format(0, 2, ",", ".").'</td>
                <td border=0100></td>
            </tr>
            <tr>
                <td align=right border=0011>8.</td>
                <td colspan=2 border=0010 align=left size=8>LEMBUR</td>
                <td colspan=1 border=0010 align=left size=8 width=10>:</td>
                <td colspan=1 border=0010 align=right size=8>'.number_format(0, 2, ",", ".").'</td>
                <td border=0100></td>
                <td align=right border=0011>9.</td>
                <td colspan=2 border=0010 align=left size=8>IURAN JHT 0,20 % (Kry)</td>
                <td colspan=1 border=0010 align=left size=8 width=10>:</td>
                <td colspan=1 border=0010 align=right size=8>'.number_format(0, 2, ",", ".").'</td>
                <td border=0100></td>
            </tr>
            <tr>
                <td border=0011></td>
                <td colspan=2 border=0010 align=right size=8>TOTAL</td>
                <td colspan=1 border=0010 align=left size=8 width=10>:</td>
                <td colspan=1 border=0010 align=right size=8>'.number_format(0, 2, ",", ".").'</td>
                <td border=1100></td>
                <td border=0011></td>
                <td colspan=2 border=0010 align=RIGHT size=8>TOTAL</td>
                <td colspan=1 border=0010 align=left size=8 width=10>:</td>
                <td colspan=1 border=0010 align=right size=8>'.number_format(0, 2, ",", ".").'</td>
                <td border=1100></td>
            </tr>
            <tr>
                <td border=0001></td>
                <td colspan=2 border=0 align=LEFT size=8>TOTAL DITERIMA</td>
                <td colspan=1 border=0 align=left size=8 width=10>:</td>
                <td colspan=1 border=0 align=right size=8 width=40>'.number_format(0, 2, ",", ".").'</td>
                <td colspan=7 border=1100></td>
            </tr>
            <tr>
                <td border=0011></td>
                <td colspan=2 border=0010 align=LEFT size=8>TERBILANG</td>
                <td colspan=1 border=0010 align=left size=8 width=10>:</td>
                <td colspan=8 border=0110 align=center size=12 width=40> ([KOSONG])</td>
            </tr>';
    
        //$total += $subtotal;
     

        $html .="</table> ";
        $p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Slip Gaji'.$date.'.pdf','D');
}else{
$p->output('Slip Gaji'.$date.'.pdf','I');
}
?>