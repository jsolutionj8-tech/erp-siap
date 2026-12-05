<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();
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

if ($bulan =='01'){
    $bln='Januari';
}else if ($bulan =='02'){
    $bln='Februari';
}else if ($bulan =='03'){
    $bln='Maret';
}else if ($bulan =='04'){
    $bln='April';
}else if ($bulan =='05'){
    $bln='Mei';
}else if ($bulan =='06'){
    $bln='Juni';
}else if ($bulan =='07'){
    $bln='Juli';
}else if ($bulan =='08'){
    $bln='Agustus';
}else if ($bulan =='09'){
    $bln='September';
}else if ($bulan =='10'){
    $bln='Oktober';
}else if ($bulan =='11'){
    $bln='November';
}else if ($bulan =='2'){
    $bln='Desember';
} 
if(isset($site_name[0]->nama_pt)){
    $nama_pt = $site_name[0]->nama_pt.'&nbsp;-&nbsp;'.$site_fullname['nama_pt'];
}else{
    $nama_pt="";
}
$txt = '<table width="100%" align=center>
            <tr>
                <td align=center  size=24 colspan=2>Mutasi Buku Besar</td>
            <tr>
            <tr>
                <td colspan=2></td>
            </tr>  
            <tr>      
                <td align=left >'.$nama_pt.'</td>         
                <td align=right size=9>Periode : '.$bln.' '.$tahun.'</td>
            </tr>  
        </table>      

      ';

$p->setHeader($txt);
$p->setFooter('');   
$p->SetMargins(5,12,5,15);
$p->AddPage('L');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('act_rpt4.2');
$html = '<table width="100%"  border=0>';
$total=0;
$i=1;
$grandTotal=0;
foreach ($firstlevel as $row){
       $firstKode = $row->kode_perkiraan;
       $html .= '<tr  >
                <td  border=0 valign=middle align=left size=9 width=10 style=bold colspan=2>'.substrkode($row->kode_perkiraan).'</td>
                <td  border=0 valign=middle align=left size=9 style=bold colspan=2>'.$row->nama_perkiraan.'</td>
                <td  border=0 valign=middle align=right size=9 colspan=3>Tgl. Jurnal : '.$tanggal_jurnal1.' s/d '.$tanggal_jurnal2.'</td>
            </tr>
            <tr>
                <td border=1 colspan=6 style=bold size=9>Saldo awal bulan sebelumnya .....</td>
                <td border=1 align=right style=bold size=9> '.number_format($row->saldo_awal,'0',',','.').'</td>
            </tr>
            <tr>
                <td border=1 align=middle bgcolor="#86decf" size=9>No</td>
                <td border=1 align=middle bgcolor="#86decf" size=9 width=20 align=center>Tanggal</td>
                <td border=1 align=middle bgcolor="#86decf" size=9 width=40 align=center>No. Jurnal</td>
                <td border=1 align=middle bgcolor="#86decf" size=9 width=40 align=center>No. Referensi</td>
                <td border=1 align=middle bgcolor="#86decf" size=9 colspan=2>Keterangan</td>
                <td border=1 align=middle bgcolor="#86decf" size=9 align=center width=40>JMLAH</td>';

    $i++;
    $total=0;
    $j=1;
    foreach ($secondlevel as $row2){
        $secondKode = $row2->kode_perkiraan;
        $a = $firstKode == $secondKode;

        if($a){
            $jumlah = $row2->jumlah_debet - $row2->jumlah_kredit;
            $html .=   '<tr>
                            <td border=1>'.$j.'</td>
                            <td  border=1 valign=middle align=right  size=8 width=10 >'.$row2->tgl_jurnal.'</td>
                            <td  border=1 valign=middle align=center  size=8 width=10 >'.$row2->no_jurnal.'</td>
                            <td  border=1 valign=middle align=center  size=8 width=10 >'.$row2->no_referensi.'</td>
                            <td  border=1 valign=middle align=left  size=8 colspan=2>
                           '.$row2->keterangan.'</td>
                            <td  border=1 valign=middle align=right   size=8 >
                            '.number_format($jumlah,'0',',','.').'</td>
                         </tr>';
                        $j++;
            $total += $jumlah;

        }
    }
    $grand_total = $row->saldo_awal + $total;
    $html .= '  <tr>
                    <td  border=1 valign=middle align=right  style=bold size=8 width=10 colspan=6>TOTAL SALDO '.$row->nama_perkiraan.'</td>
                    <td  border=1 valign=middle align=right  style=bold size=8 >'.number_format($grand_total,'0',',','.').'</td>
                          </tr>
                <tr>
                    <td colspan=6></td>
                </tr>';
}

$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan Mutasi Buku Besar2'.$date.'.pdf','D');
}else{
$p->output('Laporan Mutasi Buku Besar2'.$date.'.pdf','I');
}
?>