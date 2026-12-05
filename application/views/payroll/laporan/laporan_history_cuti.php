<?php ini_set('memory_limit', '-1');
require_once('lib/lib.php');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION
if ($export == 'excel'){
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=Laporan_hist_cuti.xls");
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
    $p->setType('Payroll_trans6.5');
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
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10 colspan=2>Hari</td>
            <td border=1 valign=middle align=left bgcolor="#86DECF" size=9 width=80>Keterangan</td>
        </tr>';

$x=1;
$saldo_akhir = 0;
foreach ($heading as $row_h) {
        $firstNPK = $row_h->no_npk;
        $html .="<tr bgcolor='#ffcc66'>
                    <td border=1011 size=7 align=left>".$x."</td>
                    <td border=1010 size=7 align=center>".$row_h->no_npk."</td>
                    <td border=1010 size=7 align=left colspan=2>".$row_h->nama."</td>
                    <td border=1010 >&nbsp;</td>
                    <td border=1010 size=7 align=right style=bold colspan=2>SALDO AWAL CUTI :</td>
                    <td border=1010 size=7 align=center style=bold colspan=2>".$row_h->saldo_awal."</td>
                    <td border=1>&nbsp;</td>
                </tr>";
        $i=1;
        $total_cuti = 0;
        foreach ($cuti as $row_cuti) {
            $secondNPK = $row_cuti->no_npk;
            $a = $firstNPK==$secondNPK;
            if($a) {
                $html .="<tr bgcolor='#B9F6CA'>
                            <td border=1 size=7 align=right colspan=2></td>
                            <td border=1010 size=7 align=left colspan=2>".$row_cuti->no_transaksi."</td>
                            <td border=1 align=center>".date('d/m/Y', strtotime($row_cuti->tgl_transaksi))."</td>
                            <td border=1 align=center>".date('d/m/Y', strtotime($row_cuti->tgl_mulai))."</td>
                            <td border=1 align=center>".date('d/m/Y', strtotime($row_cuti->tgl_akhir))."</td>
                            <td border=1 size=7 align=center style=bold width=10>&nbsp;</td>
                            <td border=1 size=7 align=center style=bold width=10>".$row_cuti->jml_hari."</td>
                            <td border=1>".strtoupper($row_cuti->keterangan)."</td>
                        </tr>";
                        $total_cuti += $row_cuti->jml_hari;
                $i++;        
            }
        }
        $total_cuti_bersama = 0;
        foreach ($cuti_bersama as $row_cuti2) {   
            $html .="<tr bgcolor='#FF8A80'>
                        <td border=1 size=7 align=right colspan=2></td>
                        <td border=1010 size=7 align=left colspan=2>CUTI BERSAMA TANGGAL ".date('d/m/Y', strtotime($row_cuti2->tanggal))."</td>
                        <td border=1010></td>
                        <td border=1010></td>
                        <td border=1010></td>
                        <td border=1 size=7 align=center style=bold width=10>&nbsp;</td>
                        <td border=1 size=7 align=center style=bold width=10>1</td>
                        <td border=1>".strtoupper($row_cuti2->keterangan)."</td>
                    </tr>";
                    $total_cuti_bersama += 1;
        }
        $tambah = 0;
        $kurang = 0;
        foreach ($adj_cuti as $row_cuti3) {
            $secondNPK = $row_cuti3->no_npk;
            $a = $firstNPK==$secondNPK;
            if($a) {
                $html .="<tr>
                            <td border=1 size=7 align=right colspan=2></td>
                            <td border=1010 size=7 align=left colspan=2>".$row_cuti3->no_adj_cuti."</td>
                            <td border=1 align=center>".date('d/m/Y', strtotime($row_cuti3->insert_date))."</td>
                            <td border=1010 colspan=2 align=center> Penyesuaian Cuti </td>
                            <td border=1 size=7 align=center style=bold width=10>".($row_cuti3->status_adj > 0 ? $row_cuti3->jml_adj : '')."</td>
                            <td border=1 size=7 align=center style=bold width=10>".($row_cuti3->status_adj <= 0 ? $row_cuti3->jml_adj : '')."</td>
                            <td border=1>".strtoupper($row_cuti3->keterangan)."</td>
                        </tr>";
                        if($row_cuti3->status_adj > 0) {
                            $tambah += $row_cuti3->jml_adj;
                        } else {
                            $kurang += $row_cuti3->jml_adj;
                        }
                $i++;        
            }
        }

        $saldo_akhir = $row_h->saldo_awal - $total_cuti - $total_cuti_bersama - $kurang + $tambah;    
        $html .="<tr bgcolor='#df9fbf'>
                    <td colspan=5 border=1011 size=7 align=right>&nbsp;</td>
                    <td border=1010 size=7 align=right style=bold colspan=2>SALDO AKHIR CUTI : </td>
                    <td border=1010 size=7 align=center style=bold colspan=2>".$saldo_akhir."</td>
                    <td border=1110 colspan=6 size=7 align=left>&nbsp;</td>
                </tr>";
    $x++;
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