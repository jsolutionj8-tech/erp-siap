<?php ini_set('memory_limit', '-1');
require_once('lib/lib.php');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";

##PARAM VALIDATION
$p = new PDF();


foreach ($first_level as $row1) {
    $is_images = '';
    if ($row1->flag == 2) {
       $is_images = '<img align="right" src="./img/key_report.jpg" width=25 height=25>';
    }

    if($row1->status_transaksi  == '1'){
        $title='BUKTI PENERIMAAN';
    }else{
        $title = 'BUKTI PENGELUARAN';
    }
    $txt = '<table width="100%" border=0>
            <tr>         
                    <td align=center  colspan=2 size=21 border=0 height=7 >'.$title.'</td>
            </tr> 
            <tr><td>&nbsp;</td></tr>           
        </table>

        <table width="100%" border="0">
            <tr>
                <td colspan=8 style=bold size=9>'.$site_name[0]->nama_pt.'&nbsp;-&nbsp;'.$site_fullname['nama_pt'].'</td>
            </tr>
            <tr>
                <td width=25>No Transaksi</td>
                <td width=5>:</td>
                <td colspan=2>'.$row1->no_transaksi.'</td>
                <td>Tanggal</td>
                <td>: '.$row1->tgl_transaksi.'</td>
                
            </tr>
            <tr>
                <td>Kode Perkiraan</td>
                <td>:</td>
                <td colspan=8>'.$row1->kode_perkiraan_heading.' &nbsp; '.$row1->nama_perkiraan.'</td>
                <td colspan=3 align=left>Bagian</td>
                <td>: '.dept_name($row1->dept).'</td>       
            </tr>
            <tr>
                <td>Keterangan</td>
                <td>:</td>
                <td colspan=2>'.$row1->keterangan.'</td>
                <td colspan=6>&nbsp;</td>
                <td colspan=3 align=left>Kode Activity</td>
                <td width="20px;">: '.$row1->kode_activity.'</td>       
            </tr>
        </table>';

    $txt2 ='';
    $p->setHeader($txt);
    $p->setFooter($txt2); 
    $p->SetMargins(5,12,5,15);
    $p->AddPage('P');
    $p->text(2,"",2,'C');
    $p->setType('Acc_rep2.1');

    //set table heading
    $html = '
        <table width="100%"  >                           
            <tr repeat>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=5>No.</td>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=50>No. PP</td>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=80>Keterangan</td>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=30>Jumlah</td>
            </tr>';
    
    $i= 0;
    $total = 0;
    foreach ($second_level as $row) {
        if ($row1->no_transaksi == $row->no_transaksi) {
            $i++;
            $html .="<tr>
                        <td border=1 align=right size=7>".$i."</td>
                        <td border=1 align=center size=7>".$row->no_faktur."</td>
                        <td border=1 align=center size=7>".$row->ket."</td>
                        <td border=1 align=right size=7>".format_number($row->jumlah)."</td>
                    </tr>";
            $total += $row->jumlah;
            
            
        }
    }
    $html .= "<tr><td>&nbsp;</td></tr>";
    $html .="</table>"; 
    $html .= "<table width='100%' border=0>                           
            <tr>
                <td valign=middle align=left size=7 colspan=10>Terbilang&nbsp;: (".terbilang($total).")</td>
                <td valign=middle align=center>
                    <td border=1011 align=right>Total : </td>
                    <td border=1110 align=right>".format_number($total)."</td>
                </td>
            </tr>
            <tr><td>&nbsp;</td></tr>
        </table>";

    $html .= "<table width='100%'>                           
                <tr>
                    <td border=1001 valign=middle align=center size=8>Dibuat</td>
                    <td border=1 valign=middle align=center size=8 colspan=2>Diperiksa</td>
                    <td border=1 valign=middle align=center size=8 colspan=2>Disetujui</td>
                    <td border=1100 valign=middle align=center size=8>Diterima</td>
                </tr>
                <tr>
                    <td height='15px' border=0101 valign=middle align=center></td>
                    <td border=1 valign=middle align=center></td>
                    <td border=1 valign=middle align=center></td>
                    <td border=1 valign=middle align=center></td>
                    <td border=1 valign=middle align=center></td>
                    <td border=0101 valign=middle align=center></td>
                </tr>
                <tr>
                    <td valign=middle border=0111 align=center></td>
                    <td valign=middle border=1 align=center>FC</td>
                    <td valign=middle border=1 align=center>As.Dir</td>
                    <td valign=middle border=1 align=center>Dir.1</td>
                    <td valign=middle border=1 align=center>Dir.2</td>
                    <td valign=middle border=0111 align=center></td>
                </tr>
            </table>";   
    $p->htmltable($html);
}



$date =  date('H:i');
if($print == 'print'){
    $p->output('Laporan Bukti Pengeluaran'.$date.'.pdf','D');
}else{
    $p->output('Laporan Bukti Pengeluaran'.$date.'.pdf','I');
}
?>