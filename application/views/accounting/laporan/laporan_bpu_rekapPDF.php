<?php ini_set('memory_limit', '-1');
require_once('lib/lib.php');
//require_once(basu_url()'lib/pdf2.inc.php');

if ($export == 'excel'){
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=laporan bukti pengeluaran-penerimaan.xls");
}else{
    $this->load->library('fpdf');
##INIT PARAM
global $txt;
$print ="";

##PARAM VALIDATION
$p = new PDF();
if($first_level[0]->status_transaksi  == '1'){
    $title='BUKTI PENERIMAAN';
}else{
    $title = 'BUKTI PENGELUARAN';
}
$txt = '<table width="100%" border=0>
        <tr>         
                <td align=center  colspan=2 size=21 border=0 height=7 >DAFTAR '.$title.'</td>
        </tr> 
        <tr><td>&nbsp;</td></tr>           
    </table>

    <table width="100%" border="0">
        <tr>
            <td colspan=8 size=9>'.$site_name[0]->nama_pt.'&nbsp;-&nbsp;'.$site_fullname['nama_pt'].'</td>
        </tr>
    </table>';

$txt2 ='';
$p->setHeader($txt);
$p->setFooter($txt2); 
$p->SetMargins(5,12,5,15);
$p->AddPage('L');
$p->text(2,"",2,'C');
$p->setType('Acc_rep2.2');
}
//set table heading
$html = '
    <table width="100%"  >                           
        <tr repeat>
            <td border=1 rowspan=2 valign=middle align=center bgcolor="#86DECF" size=9 width=5>No.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=50>No. Transaksi</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=15>Tanggal</td>
            <td border=1 rowspan=2 colspan=2 valign=middle align=center bgcolor="#86DECF" size=9 width=40>Kode Perkiraan</td>
        	<td border=1 rowspan=2 valign=middle align=center bgcolor="#86DECF" size=9 width=80>Keterangan</td>
        	<td border=1 rowspan=2 valign=middle align=right bgcolor="#86DECF" size=9 width=40>Jumlah</td>
        </tr>
        <tr repeat>
        	<td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=50>No. Voucher</td>
        	<td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Kd Activity</td>
        </tr>';

$i= 0;
$full = 0;
foreach ($first_level as $row1) {
	$html .="<tr>
                <td border=1101 align=right size=7>".$i."</td>
                <td border=1101 align=center size=7>".$row1->no_transaksi."</td>
                <td border=1101 align=center size=7>".$row1->tgl_transaksi."</td>
                <td border=1001 align=center size=7>".masking_perk($row1->kode_perkiraan)."</td>
                <td border=1100 align=left size=7>".$row1->nama_perkiraan."</td>
                <td border=1101 align=left size=7>".$row1->keterangan."</td>
                <td border=1101 align=right size=7>".format_number($row1->total)."</td>
            </tr>
            <tr>
                <td border=0111 align=right size=7>&nbsp;</td>
                <td border=0111 align=right size=7 style='bold'>Tgl. Realisasi :</td>
                <td border=0111 align=center size=7>".$row1->tgl_realisasi."</td>
                <td border=0001 align=center size=7>&nbsp;</td>
                <td border=0100 align=center size=7>&nbsp;</td>
                <td border=0111 align=center size=7>&nbsp;</td>
                <td border=0111 align=right size=7>&nbsp;</td>
            </tr>";
    $j= 0;
    $total = 0;
	foreach ($second_level as $row) {
	    if ($row1->no_transaksi == $row->no_transaksi) {
	        $j++;
	        $html .="<tr>
	                    <td border=1 align=right size=7>".$j."</td>
	                    <td border=1 align=center size=7>".$row->no_faktur."</td>
	                    <td border=1 align=center size=7>".masking_act($row->kode_activity)."</td>
	                    <td border=1 align=center size=7>".masking_perk($row->kode_perkiraan)."</td>
	                    <td border=1 align=left size=7>".$row->nama_perkiraan."</td>
	                    <td border=1 align=left size=7>".$row->ket."</td>
	                    <td border=1 align=right size=7>".format_number($row->jumlah)."</td>
	                </tr>";
	        $total += $row->jumlah;
	  
	    }
	}
    $html .= "<tr>
                <td border=1 colspan=6 align=right size=8 style='bold'>Total :</td>
                <td border=1 align=right size=7>".format_number($total)."</td>
            </tr>";
    $full += $total;
}
$html .= "<tr>
            <td border=1 colspan=6 align=right size=8 style='bold'>Total Keseluruhan :</td>
            <td border=1 align=right size=7>".format_number($full)."</td>
        </tr>";
$html .="</table>";
if ($export == 'excel'){
    $html = str_replace('width=', '.', $html);
    echo $html;
}else{
    $p->htmltable($html);
    $date =  date('H:i');
    if($print == 'print'){
        $p->output('Laporan Bukti Pengeluaran Rekap'.$date.'.pdf','D');
    }else{
        $p->output('Laporan Bukti Pengeluaran Rekap'.$date.'.pdf','I');
    }
}
?>