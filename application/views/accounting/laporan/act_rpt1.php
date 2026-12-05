<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
function substrKode($kode){  
    $kode_perkiraan='';
    $string = str_split($kode);
            foreach ($string as $key => $value) {
                if ($key == 0 || $key == 1) {
                    $kode_perkiraan .= $value.'-';
                }else{
                    if ($key+1 == 4 || $key+1 == 6) {
                        $kode_perkiraan .= $value.'-';
                    }else{
                        $kode_perkiraan .= $value;
                    }
                }
            }
    return $kode_perkiraan;
}

function substrActivity($kode){  
    $kode_activity="";
                $string = str_split($kode);
                foreach ($string as $key => $value) {
                    if ($key == 0 ) {
                        $kode_activity .= $value.'-';
                    }else{
                        if ($key+1 == 3 || $key+1 == 5 | $key+1 == 7) {
                            $kode_activity .= $value.'-';
                        }else{
                            $kode_activity .= $value;
                        }
                    }
                }
    return $kode_activity;
}
if ($export == 'excel'){
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=laporan Permohonan Pengeluaran.xls");
}else{
 
global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();

if($status == 1){
    $title='Permohonan Penerimaan';
}else{
    $title='Permohonan Pengeluaran';
}

if(isset($site_name[0]->nama_pt)){
    $nama_pt = $site_name[0]->nama_pt.'&nbsp;-&nbsp;'.$site_fullname['nama_pt'];
}else{
    $nama_pt="";
}
$txt = '<table width="100%" align=center>
            <tr>
                <td align=center  size=24 >'.$title.'</td>
            <tr>
            <tr>
                <td ></td>
            </tr>  
            <tr>      
                <td align=left >'.$nama_pt.'</td>         
            </tr>  
        </table>      

      ';

$p->setHeader($txt);
$p->setFooter('');   
$p->SetMargins(5,12,5,30);
$p->AddPage('L');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('act_trans1');
}
$html = '
        <table width="100%"  border=1>                           
            <tr repeat >
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=10 rowspan=3>No</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=40 colspan=3>No Transaksi</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=20>Tanggal</td>
                <td  border=1 valign=middle align=center  bgcolor="#86decf" size=9 colspan=2>Keterangan</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=30>Total</td>
            </tr>
            <tr repeat >
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 rowspan=2>No</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=45 colspan=2>Kode Perkiraan</td>
                <td  border=1 valign=middle align=left bgcolor="#86decf" size=9 colspan=2 width=140>Nama Perkiraan</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Jumlah</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 ></td>  
              </tr>   
            <tr repeat >
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Lokasi</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=30 >Kode Akt</td>
                <td  border=1 valign=middle align=left bgcolor="#86decf" size=9 colspan=4 width=140>Nama Aktivitas</td>
            </tr>
        </table>';
$total=0;
$i=1;
$grandTotal=0;
if($export=="excel")
{
    $html.='<table>';
}

foreach ($firstlevel as $row){
    if ($row->total < 0) {
        $txtTotal = '('.number_format(abs($row->total),'0',',','.').')';
    }else{
        $txtTotal = ' '.number_format($row->total,'0',',','.').'&nbsp;';

    }
    $firstTransaksi = $row->no_transaksi;
    $html .= '<tr  >
                <td  border=1 valign=middle align=right size=8 width=10 style=bold >'.$i.'</td>
                <td  border=1 valign=middle align=center size=8 style=bold colspan=3>'.$row->no_transaksi.'</td>
                <td  border=1 valign=middle align=center size=8 >'.$row->tgl_transaksi.'</td>
                <td  border=1 valign=middle align=left size=8 width=90 >'.$row->keterangan.' , kepada '.$row->kepada.'</td>
                <td  border=1 valign=middle align=right size=8 ></td>
                <td  border=1 valign=middle align=right size=8>'.$txtTotal.'</td>
            </tr>

                ';

    $i++;
    $j=1;
    foreach ($secondlevel as $row2){
        $secondTransaksi = $row2->no_transaksi;
        $a = trim($firstTransaksi) == trim($secondTransaksi);
        if($a){
            if ($row2->status == 'K') {
                $txtjumlah = '('.number_format(abs($row2->jumlah),'0',',','.').')';
            }else{
                $txtjumlah = ' '.number_format($row2->jumlah,'0',',','.').'&nbsp;';

            }
            $html .=   '<tr>
                            <td border=0001></td>
                            <td  border=1 valign=middle align=right  size=8 width=10 rowspan=2>'.$j.'</td>
                            <td  border=1 valign=middle align=left  size=8 colspan=2>
                            '.substrkode($row2->kode_perkiraan).'</td>
                            <td  border=1 valign=middle align=left  colspan=2 size=8 >
                            '.$row2->nama_perkiraan.'</td>
                            <td  border=1 valign=middle align=right  size=8 rowspan=2>'.$txtjumlah.'</td>
                            <td  border=0101 valign=middle align=center  size=8 colspan=2></td>
                        </tr>
                        <tr >
                             <td border=0001></td>
                             <td border=1 valign=middle align=left size=8 width=10 >'.$row2->kode_lokasi.'</td>
                             <td>'.substrActivity($row2->kode_activity).'</td>
                             <td border=1 valign=middle align=left size=8 width=10 colspan=2>'.$row2->nama_activity.'</td>
                             <td  border=0101 valign=middle align=center  size=8 colspan=2></td>';
                $j++;
        }
    }
    $grandTotal +=$row->total;

    $html .= ' <tr>
                    <td  border=1 valign=middle align=right  style=bold size=8 width=10 colspan=6>Total No. Voucher '.$row->no_transaksi.'</td>
                    <td  border=1 valign=middle align=right  style=bold size=8 >'.$txtTotal.'</td>
                    <td  border=1 valign=middle align=center  size=8 colspan=2></td>
                </tr>';
}
if ($grandTotal < 0) {
    $txtGrand = '('.number_format(abs($grandTotal),'0',',','.').')';
}else{
    $txtGrand = ' '.number_format($grandTotal,'0',',','.').'&nbsp;';

}
$html .= '  <tr>
                <td  border=1 valign=middle align=right  style=bold size=8 width=10 colspan=6>Total Keseluruhan</td>
                <td  border=1 valign=middle align=right  style=bold size=8 >'.$txtGrand.'</td>
                <td  border=1 valign=middle align=center  size=8 colspan=2></td>
            </tr>';
$html .='</table>';
if ($export == 'excel'){
    $html = str_replace('width=', '.', $html);
    echo $html;
}else{
    $p->htmltable($html);
    $date =  date('H:i');
    if($print == 'print'){
        $p->output('Laporan PP'.$date.'.pdf','D');
    }else{
        $p->output('Laporan PP'.$date.'.pdf','I');
    }
}
?>