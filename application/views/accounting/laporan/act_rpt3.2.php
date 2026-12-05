<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();

if(isset($site_name[0]->nama_pt)){
    $nama_pt = $site_name[0]->nama_pt.'&nbsp;-&nbsp;'.$site_fullname['nama_pt'];
}else{
    $nama_pt="";
}
    
    $txt = '<table width="100%" align=center>
                <tr>
                    <td align=center  size=24 border=0>Jurnal Memorial</td>
                <tr>
                <tr>
                    <td align=center>'.$nama_pt.'</td>
                </tr>    
            </table>';
    $txt2 = '';
    $p->setHeader($txt);
    $p->setFooter('');   
    $p->SetMargins(5,12,5,15);
    $p->AddPage('P');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');
    $p->setType('act_rpt3.2');
    foreach ($firstlevel as $row){
        $is_images="";
        if ($row->flagheading == '2') {
           $is_images = '<img align="right" src="./img/key_report.jpg" width=25 height=25>';
        }
        $firstNojurnal = $row->no_jurnal;
       $html   ='    <table>
                <tr>
                    <td size=9>No Jurnal</td>
                    <td size=9 style=bold>: '.$row->no_jurnal.'</td>
                    <td size=9>Tgl. jurnal </td>
                    <td size=9 >: '.$row->tgl_jurnal.'</td>
                </tr>
                <tr>
                    <td size=9>No. Referensi </td>
                    <td size=9 colspan=4>: '.$row->no_referensi.'</td>
                </tr>
                <tr>
                    <td size=9>Keterangan</td>
                    <td size=9 colspan=3>: '.$row->keterangan.'</td>
                    <td>'.$is_images.'</td>
                </tr>
            </table>';
    $html .= '
            <table width="100%"  border=1>                           
                <tr repeat >
                    <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=10>No</td>
                    <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Lokasi</td>
                    <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=10>TM</td>
                    <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Account</td>
                    <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Aktivitas</td>
                    <td  border=1 valign=middle align=center     bgcolor="#86decf" size=9 width=70>Keterangan</td>
                    <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=30>Debet</td>
                    <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=30>Kredit</td>
                </tr>
                
            </table>';
    $totalDebit=0;
    $totalKredit=0;
    $i=1;
    foreach ($secondlevel as $row){
        $secondNojurnal = $row->no_jurnal;
        $a = $firstNojurnal == $secondNojurnal;
        if($a){
            $kode_perkiraan = "";
                $string = str_split($row->kode_perkiraan);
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

                $kode_activity="";
                $string = str_split($row->kode_activity);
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
            if(trim($row->tm) == '-2'){
                $tm = 'TBM 1';
            }else if(trim($row->tm) == '-1'){
                $tm = 'TBM 2';
            }else if(trim($row->tm) == '0'){
                $tm = 'TBM 3';
            }else{
                $tm = 'TM '+$row->tm;
            }
            $html .= '<tr  >
                        <td  border=1 valign=middle align=right  size=8 width=10>'.$i.'</td>
                        <td  border=1 valign=middle align=center  size=8 >'.$row->kode_lokasi.'</td>
                        <td  border=1 valign=middle align=center  size=8 >'.$tm.'</td>
                        <td  border=1 valign=middle align=center  size=8 >'.$kode_perkiraan.'</td>
                        <td  border=1 valign=middle align=center  size=8 >'.$kode_activity.'</td>
                        <td  border=1011 valign=middle align=left size=8 >'.$row->nama_perkiraan.'</td>
          
                        <td  border=1 valign=middle align=right  size=8 >'.number_format($row->jumlah_debet,'0',',','.').'</td>
                        <td  border=1 valign=middle align=right  size=8 >'.number_format($row->jumlah_kredit,'0',',','.').'</td>
                    </tr>';
            $i++;
            $totalDebit +=$row->jumlah_debet;
            $totalKredit +=$row->jumlah_kredit;
        }
    }
     $html .= '<tr>
                    <td border=0 style=bold size=9 align=right colspan=6>TOTAL :</td>
                    <td border=0010 style=bold size=9 align=right>'.number_format($totalDebit,'0',',','.').'</td>
                    <td border=0010 style=bold size=9 align=right>'.number_format($totalKredit,'0',',','.').'</td>
                </tr>
                <tr>
                    <td colspan=7 border=0></td>
                </tr>';

    $p->htmltable($html);
}

$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan PP'.$date.'.pdf','D');
}else{
$p->output('Laporan PP'.$date.'.pdf','I');
}
?>