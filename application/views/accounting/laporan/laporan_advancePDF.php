<?php ini_set('memory_limit', '-1');
require_once('lib/lib.php');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";

##PARAM VALIDATION
$p = new PDF();




    
    $txt = '<table width="100%" border=0>
                <tr>         
                    <td align=center  colspan=2 size=21 border=0 height=7 >'.$title.'</td>
                </tr> 
                <tr>
                    <td>&nbsp;</td>
                </tr>           
            </table>';

    $txt2 ='';
    $p->setHeader($txt);
    $p->setFooter($txt2); 
    $p->SetMargins(5,12,5,15);
    $p->AddPage('L');
    $p->text(2,"",2,'C');
    $p->setType('Acc_rep9.1');

    //set table heading
    $html =  '<table width="100%">
                <tr repeat>
                    <td border=1 valign=middle align=center bgcolor="#86DECF" size=7 rowspan=2 width=8>No</td>
                    <td border=1 valign=middle align=center bgcolor="#86DECF" size=7 rowspan=2 width=20>Pemohon</td>                    
                    <td border=1 valign=middle align=center bgcolor="#86DECF" size=7 colspan=4>Pengajuan</td>
                    <td border=1 valign=middle align=center bgcolor="#86DECF" size=7 colspan=4>Deklarasi</td>
                    <td border=1 valign=middle align=center bgcolor="#86DECF" size=7 rowspan=2 width=20>Selisih</td>
                </tr>                           
                <tr repeat>
                    <td border=1 valign=middle align=center bgcolor="#86DECF" size=7 width=15>Nomor</td>
                    <td border=1 valign=middle align=center bgcolor="#86DECF" size=7 width=30>Keterangan</td>
                    <td border=1 valign=middle align=center bgcolor="#86DECF" size=7 width=10>Tgl</td>
                    <td border=1 valign=middle align=center bgcolor="#86DECF" size=7 width=20>Jumlah</td>
                    <td border=1 valign=middle align=center bgcolor="#86DECF" size=7 width=15>Nomor</td>
                    <td border=1 valign=middle align=center bgcolor="#86DECF" size=7 width=30>Keterangan</td>
                    <td border=1 valign=middle align=center bgcolor="#86DECF" size=7 width=10>Tgl</td>
                    <td border=1 valign=middle align=center bgcolor="#86DECF" size=7 width=15>Jumlah</td>
                </tr>';
    $i=1;
    $total_adv = 0;
    $total_dk  = 0;
    $total_selisih = 0;
    $min_total = 0;
    $plus_total = 0;            
    foreach ($result as $row) {
        $total_adv += $row->total;
        $total_dk += $row->total_deklarasi;
        if($row->status_deklarasi == 'PLUS') {
            $plus_total += $row->selisih;    
        } 
        if($row->status_deklarasi == 'MIN') {
            $min_total += $row->selisih;     
        }

        if($row->status_deklarasi == 'MIN') {
            $kurung_buka = '(';
            $kurung_tutup = ')';
        } else {
            $kurung_buka = '';
            $kurung_tutup = '';
        }


        $total_selisih = $plus_total - $min_total;
        $html .="<tr>
                    <td border=1 align=center size=7>".$i."</td>
                    <td border=1 align=left size=7>".strtoupper($row->nama_pemohon)."</td>
                    <td border=1 align=center size=7>".$row->no_transaksi."</td>
                    <td border=1 align=left size=7>".$row->keterangan."</td>
                    <td border=1 align=center size=7>".date('d/m/Y',strtotime($row->tgl_transaksi))."</td>
                    <td border=1 align=right size=7>".number_format($row->total, 0, ",", "."). "</td>
                    <td border=1 align=center size=7>".$row->no_deklarasi."</td>
                    <td border=1 align=left size=7>".$row->keterangan."</td>
                    <td border=1 align=center size=7>".date('d/m/Y',strtotime($row->tgl_deklarasi))."</td>
                    <td border=1 align=right size=7>".number_format($row->total_deklarasi, 0, ",", "."). "</td>
                    <td border=1 align=right size=7>".$kurung_buka.number_format(abs($row->selisih), 0, ",", ".").$kurung_tutup. "</td>
                </tr>";
        $i++;
    }

    $html .="<tr>
                <td colspan=5 border=1 align=left size=7 style=bold>TOTAL</td>
                <td border=1 align=right size=7 style=bold>".number_format($total_adv, 0, ",", "."). "</td>
                <td colspan=3 border=1 align=right size=7 ></td>
                <td border=1 align=right size=7 style=bold>".number_format($total_dk, 0, ",", "."). "</td>
                <td border=1 align=right size=7 style=bold>".number_format($total_selisih, 0, ",", "."). "</td>
            </tr>";   


    $html .= '</table>';   
    $p->htmltable($html);




$date =  date('H:i');
if($print == 'print'){
    $p->output('Laporan Pengajuan Deklarasi Advance'.$date.'.pdf','D');
}else{
    $p->output('Laporan Pengajuan Deklarasi Advance'.$date.'.pdf','I');
}
?>