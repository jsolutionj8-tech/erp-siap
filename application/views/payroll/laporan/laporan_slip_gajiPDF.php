<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION
function terbilang($x) {
  $abil = array("", "SATU", "DUA", "TIGA", "EMPAT", "LIMA", "ENAM", "TUJUH", "DELAPAN", "SEMBILAN", "SEPULUH", "SEBELAS");
  if ($x < 12)
    return " " . $abil[$x];
  elseif ($x < 20)
    return Terbilang($x - 10) . "BELAS";
  elseif ($x < 100)
    return Terbilang($x / 10) . " PULUH" . Terbilang($x % 10);
  elseif ($x < 200)
    return " SERATUS" . Terbilang($x - 100);
  elseif ($x < 1000)
    return Terbilang($x / 100) . " RATUS" . Terbilang($x % 100);
  elseif ($x < 2000)
    return " SERIBU" . Terbilang($x - 1000);
  elseif ($x < 1000000)
    return Terbilang($x / 1000) . " RIBU" . Terbilang($x % 1000);
  elseif ($x < 1000000000)
    return Terbilang($x / 1000000) . " JUTA" . Terbilang($x % 1000000);
}


$p = new PDF();
// Insert a dynamic image from a URL

    //set header
if (!empty($slip_gaji)) {
    foreach ($slip_gaji as $row) {
        $txt = '<table width="100%" align=center>
                    <tr>
                        <td colspan=2 align=center size=20 border=0>SLIP GAJI</td>
                    <tr>
                    <tr> 
                        <td width=28></td>
                        <td align=left  size=8 border=0></td>
                    <tr>
                </table>
            <table>
                <tr>
                    <td align=left  size=9 border=0 width="25px">NPK</td>
                    <td size=9>:</td>
                    <td size=9 width=10>'.$row->no_npk.'</td>
                    <td size=9 align=center></td>
                    <td size=9>:</td>
                    <td size=9>'.$row->nama_anggota.'</td>
                <tr>
                <tr>
                    <td align=left  size=9 border=0 width="25px">JABATAN</td>
                    <td size=9>:</td>
                    <td colspan=4 size=9 width=10>'.$row->bagian.'</td>
                <tr>
            </table> ';
        $p->setHeader($txt);
        $p->setFooter(''); 
        $p->SetMargins(5,12,5,15);
        $p->AddPage('L');
        $p->setfont('times','',10);
        $p->text(2,"",2,'C');
        $p->setType('Pay_rpt2.6');

        $totalPend = floatval($row->gaji_pokok)
                    +floatval($row->t_jabatan)
                    +floatval($row->t_makan)
                    +floatval($row->t_jkk_prs)
                    +floatval($row->t_jkm_prs)
                    +floatval($row->t_jht_prs)
                    +floatval($row->t_jks_prs)
                    +floatval($row->t_jp_prs)
                    +floatval($row->lembur)
                    +floatval($row->t_transport)
                    +floatval($row->t_lain);

        $totalPinj = floatval($row->p_pinjaman)
                    +floatval($row->p_sp)
                    +floatval($row->p_kop)
                    +floatval($row->p_makan)
                    +floatval($row->p_jkk_prs)
                    +floatval($row->p_jkm_prs)
                    +floatval($row->p_jht_prs)
                    +floatval($row->p_jks_prs)
                    +floatval($row->p_jp_prs)
                    +floatval($row->p_jp_kry)
                    +floatval($row->p_jks_kry)
                    +floatval($row->p_jht_kry)
                    +floatval($row->p_lain);

        $percPenJKK = floatval($row->persen_t_jkk_prs)*100;
        $percPenJKM = floatval($row->persen_t_jkm_prs)*100;
        $percPenJHT = floatval($row->persen_t_jht_prs)*100;
        $percPenJKS = floatval($row->persen_t_jks_prs)*100;
        $percPenJp = floatval($row->persen_t_jp_prs)*100;

        $percPotJKK = floatval($row->persen_p_jkk_prs)*100;
        $percPotJKM = floatval($row->persen_p_jkm_prs)*100;
        $percPotJHT = floatval($row->persen_p_jht_prs)*100;
        $percPotJKS = floatval($row->persen_p_jks_prs)*100;
        $percPotJP = floatval($row->persen_p_jp_prs)*100;
        $kryPotJP = floatval($row->persen_p_jp_kry)*100;
        $kryPotJHT = floatval($row->persen_p_jht_kry)*100;
        $kryPotJKS = floatval($row->persen_p_jks_kry)*100;

        $totalTerbilang = $totalPend - $totalPinj;
        //set table heading
        $html = '
           <table width="100%"  border=1>                           
                <tr>
                    <td border=1001 width=10></td>
                    <td colspan=5 border=1100 valign=center align=center size=8>PENDAPATAN</td>
                    <td border=1001 width=10></td>
                    <td colspan=5 border=1100 valign=center align=center size=8>POTONGAN</td>
                </tr>
                <tr>
                    <td align=right border=1001>1.</td>
                    <td colspan=2 border=1000 align=left size=8 width=30>Gaji Pokok</td>
                    <td colspan=1 border=1000 align=left size=8 width=10>:</td>
                    <td colspan=1 border=1000 align=right size=8 width=30>'.number_format($row->gaji_pokok, 0, ",", ".").'</td>
                    <td border=1100 width=5></td>
                    <td align=right border=1001>1.</td>
                    <td colspan=2 border=1000 align=left size=8 width=30>Pinjaman</td>
                    <td colspan=1 border=1000 align=left size=8 width=10>:</td>
                    <td colspan=1 border=1000 align=right size=8 width=35>'.number_format($row->p_pinjaman, 0, ",", ".").'</td>
                    <td border=1100 width=5></td>
                </tr>
                <tr>
                    <td border=0001></td>
                    <td colspan=4 border=0 valign=left align=left size=8>Tunjangan </td>
                    <td border=0100></td>
                    <td align=right border=0001>2.</td>
                    <td colspan=2 border=0 align=left size=8>Koperasi</td>
                    <td colspan=1 border=0 align=left size=8 width=10>:</td>
                    <td colspan=1 border=0 align=right size=8>'.number_format($row->p_kop, 0, ",", ".").'</td>
                    <td border=0100></td>
                </tr>
                <tr>
                    <td align=right border=0001>2.</td>
                    <td colspan=2 border=0 align=left size=8>Jabatan</td>
                    <td colspan=1 border=0 align=left size=8 width=10>:</td>
                    <td colspan=1 border=0 align=right size=8>'.number_format($row->t_jabatan, 0, ",", ".").'</td>
                    <td border=0100></td>
                    <td align=right border=0001>3.</td>
                    <td colspan=2 border=0 align=left size=8>Uang Makan</td>
                    <td colspan=1 border=0 align=left size=8 width=10>:</td>
                    <td colspan=1 border=0 align=right size=8>'.number_format($row->p_makan, 0, ",", ".").'</td>
                    <td border=0100></td>
                </tr>
                <tr>
                    <td align=right border=0001>3.</td>
                    <td colspan=2 border=0 align=left size=8>Uang Makan</td>
                    <td colspan=1 border=0 align=left size=8 width=10>:</td>
                    <td colspan=1 border=0 align=right size=8>'.number_format($row->t_makan, 0, ",", ".").'</td>
                    <td border=0100></td>
                    <td align=right border=0001>4.</td>
                    <td colspan=2 border=0 align=left size=8>P. Lain</td>
                    <td colspan=1 border=0 align=left size=8 width=10>:</td>
                    <td colspan=1 border=0 align=right size=8>'.number_format($row->p_lain, 0, ",", ".").'</td>
                    <td border=0100></td>
                </tr>
                <tr>
                  <td align=right border=0001>4.</td>
                  <td colspan=2 border=0 align=left size=8>Lembur</td>
                  <td colspan=1 border=0 align=left size=8>:</td>
                  <td colspan=1 border=0 align=right size=8>'.number_format($row->lembur, 0, ",", ".").'</td>
                  <td border=0100></td>
                  <td align=right border=0001>5.</td>
                  <td colspan=2 border=0 align=left size=8>Iuran SP </td>
                  <td colspan=1 border=0 align=left size=8>:</td>
                  <td colspan=1 border=0 align=right size=8> '.number_format($row->p_sp, 0, ",", ".").' </td>
                  <td border=0100></td>
                </tr>
                <tr>
                  <td align=right border=0001>5.</td>
                  <td colspan=2 border=0 align=left size=8>Transport</td>
                  <td colspan=1 border=0 align=left size=8>:</td>
                  <td colspan=1 border=0 align=right size=8>'.number_format($row->t_transport, 0, ",", ".").'</td>
                  <td border=0100></td>
                  <td align=right border=0001>6.</td>
                  <td colspan=2 border=0 align=left size=8> Iuran JKK '.$percPotJKK.' % (Prs) </td>
                  <td colspan=1 border=0 align=left size=8>:</td>
                  <td colspan=1 border=0 align=right size=8>'.number_format($row->p_jkk_prs, 0, ",", ".").' </td>
                  <td border=0100></td>
                </tr>
                <tr>
                  <td align=right border=0001>6.</td>
                  <td colspan=2 border=0 align=left size=8>T. Lain</td>
                  <td colspan=1 border=0 align=left size=8>:</td>
                  <td colspan=1 border=0 align=right size=8>'.number_format($row->t_lain, 0, ",", ".").'</td>
                  <td border=0100></td>
                  <td align=right border=0001>7.</td>
                  <td colspan=2 border=0 align=left size=8>Iuran JKM  (Prs) </td>
                  <td colspan=1 border=0 align=left size=8>:</td>
                  <td colspan=1 border=0 align=right size=8>'.number_format($row->p_jkm_prs, 0, ",", ".").'</td>
                  <td border=0100></td>
                </tr>
                <tr>
                    <td align=right border=0001>7.</td>
                    <td colspan=2 border=0 align=left size=8> Iuran JKK (Prs)</td>
                    <td colspan=1 border=0 align=left size=8 width=10>:</td>
                    <td colspan=1 border=0 align=right size=8>'.number_format($row->t_jkk_prs, 0, ",", ".").'</td>
                    <td border=0100></td>
                    <td align=right border=0001>8.</td>
                    <td colspan=2 border=0 align=left size=8>Iuran JHT (Prs)  </td>
                    <td colspan=1 border=0 align=left size=8 width=10>:</td>
                    <td colspan=1 border=0 align=right size=8>'.number_format($row->p_jht_prs, 0, ",", ".").'  </td>
                    <td border=0100></td>
                </tr>
                <tr>
                    <td align=right border=0001>8.</td>
                    <td colspan=2 border=0 align=left size=8>Iuran JKM  (Prs)</td>
                    <td colspan=1 border=0 align=left size=8 width=10>:</td>
                    <td colspan=1 border=0 align=right size=8>'.number_format($row->t_jkm_prs, 0, ",", ".").'</td>
                    <td border=0100></td>
                    <td align=right border=0001>9.</td>
                    <td colspan=2 border=0 align=left size=8>Iuran JKS  (Prs) </td>
                    <td colspan=1 border=0 align=left size=8 width=10>:</td>
                    <td colspan=1 border=0 align=right size=8>'.number_format($row->p_jks_prs, 0, ",", ".").' </td>
                    <td border=0100></td>
                </tr>
                <tr>
                    <td align=right border=0001>9.</td>
                    <td colspan=2 border=0 align=left size=8>Iuran JHT  (Prs)</td>
                    <td colspan=1 border=0 align=left size=8 width=10>:</td>
                    <td colspan=1 border=0 align=right size=8>'.number_format($row->t_jht_prs, 0, ",", ".").'</td>
                    <td border=0100></td>
                    <td align=right border=0001>10.</td>
                    <td colspan=2 border=0 align=left size=8>Iuran JP (Prs) </td>
                    <td colspan=1 border=0 align=left size=8 width=10>:</td>
                    <td colspan=1 border=0 align=right size=8>'.number_format($row->p_jp_prs, 0, ",", ".").' </td>
                    <td border=0100></td>
                </tr>
                <tr>
                    <td align=right border=0001>9.</td>
                    <td colspan=2 border=0 align=left size=8>Iuran JKS (Prs)</td>
                    <td colspan=1 border=0 align=left size=8 width=10>:</td>
                    <td colspan=1 border=0 align=right size=8>'.number_format($row->t_jks_prs, 0, ",", ".").'</td>
                    <td border=0100></td>
                    <td align=right border=0001>10.</td>
                    <td colspan=2 border=0 align=left size=8>Iuran JHT  (Kry) </td>
                    <td colspan=1 border=0 align=left size=8 width=10>:</td>
                    <td colspan=1 border=0 align=right size=8>'.number_format($row->p_jht_kry, 0, ",", ".").' </td>
                    <td border=0100></td>
                </tr>
                <tr>
                    <td align=right border=0001>10.</td>
                    <td colspan=2 border=0 align=left size=8>Iuran JP (Prs)</</td>
                    <td colspan=1 border=0 align=left size=8 width=10>:</td>
                    <td colspan=1 border=0 align=right size=8>'.number_format($row->t_jp_prs, 0, ",", ".").'</td>
                    <td border=0100></td>
                    <td align=right border=0001>10.</td>
                    <td colspan=2 border=0 align=left size=8>Iuran JKS  (Kry) </td>
                    <td colspan=1 border=0 align=left size=8 width=10>:</td>
                    <td colspan=1 border=0 align=right size=8>'.number_format($row->p_jks_kry, 0, ",", ".").' </td>
                    <td border=0100></td>
                </tr>
                <tr>
                    <td align=right border=0011></td>
                    <td colspan=2 border=0010 align=left size=8></td>
                    <td colspan=1 border=0010 align=left size=8 width=10>:</td>
                    <td colspan=1 border=0010 align=right size=8></td>
                    <td border=0100></td>
                    <td align=right border=0010>11.</td>
                    <td colspan=2 border=0010 align=left size=8> Iuran JP  (Kry)</td>
                    <td colspan=1 border=0010 align=left size=8 width=10>:</td>
                    <td colspan=1 border=0010 align=right size=8>'.number_format($row->p_jp_kry, 0, ",", ".").'</td>
                    <td border=0100></td>
                </tr>
                <tr>
                    <td border=0011></td>
                    <td colspan=2 border=0010 align=right size=8>TOTAL</td>
                    <td colspan=1 border=0010 align=left size=8 width=10>:</td>
                    <td colspan=1 border=0010 align=right size=8>'.number_format($totalPend, 0, ",", ".").'</td>
                    <td border=1100></td>
                    <td border=0011></td>
                    <td colspan=2 border=0010 align=RIGHT size=8>TOTAL</td>
                    <td colspan=1 border=0010 align=left size=8 width=10>:</td>
                    <td colspan=1 border=0010 align=right size=8>'.number_format($totalPinj, 0, ",", ".").'</td>
                    <td border=1100></td>
                </tr>
                <tr>
                    <td border=0001></td>
                    <td colspan=2 border=0 align=LEFT size=8>TOTAL DITERIMA</td>
                    <td colspan=1 border=0 align=left size=8 width=10>:</td>
                    <td colspan=1 border=0 align=right size=8 width=40>'.number_format($totalTerbilang, 0, ",", ".").'</td>
                    <td colspan=7 border=1100></td>
                </tr>
                <tr>
                    <td border=0011></td>
                    <td colspan=11 border=0110 align=LEFT size=12>TERBILANG : ('.terbilang($totalTerbilang).' ) </td>
                </tr>';

            //$total += $subtotal;
         

            $html .="</table> ";
            $p->htmltable($html);
    }
}


$date =  date('H:i');
if($print == 'print'){
$p->output('Slip Gaji'.$date.'.pdf','D');
}else{
$p->output('Slip Gaji'.$date.'.pdf','I');
}
?>