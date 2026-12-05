<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
if ($export == 'excel'){
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=Laporan so detail.xls");
}else{
    $print ="";
    ##PARAM VALIDATION

    $p = new PDF();
    // Insert a dynamic image from a URL

    //set header
    $html ="";

    $txt = '<table width="100%" align=center>
                        <tr>
                            <td align=center  size=22 border=0>Laporan Absensi Karyawan</td>
                        <tr>
                    </table>
                    <table width="100%">
                    <tr><td></td></tr>
                    </table>';

    $p->setHeader($txt);
    $p->setFooter('');   
    $p->SetMargins(5,12,5,20);
    $p->AddPage('L');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');
    //
    $p->setType('Pay_rpt5.2');


}
global $txt;

$html = '        
    <table width="100%">                           
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>No.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>Tanggal</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>Absen</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>Status Absen</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>Jam Masuk</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>Jam Keluar</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>Lembur</td>
        </tr>';


$arr = array();
foreach ($result as $row) {
    if (!in_array($row->kode_pt, $arr)) {

        $html .= '<tr>
                    <td border=1 colspan=8 align=left size=7 bgcolor="#66CAF2">'.$row->kode_pt.' -- '.$row->nama_pt.'</td>
                </tr>';

        $arr1 = array();
        foreach ($result as $row1) {

            if (!in_array($row->kode_pt, $arr) && !in_array($row1->no_npk, $arr1)) {
                $i=1;
                $html .= '<tr>
                            <td border=1011 size=7 bgcolor="#D4B890">&nbsp;</td>
                            <td border=1110 colspan=8 align=left size=7 bgcolor="#D4B890">'.$row1->no_npk.' -- '.$row1->nama.'</td>
                        </tr>';

                foreach ($result as $row2){
                    if ($row1->no_npk == $row2->no_npk) {
                        $color = '#FFFFFF';
                        if ($row2->kode_absen != 'K' && $row2->kode_absen != 'DL') {
                            $color ='#FA002A';
                        }
                        $html .= '<tr>
                            <td border=1 size=7>'.$i.'</td>
                            <td border=1 size=7 align=center>'.$row2->tgl.'</td>
                            <td width=15 border=1 size=7 align="center" bgcolor='.$color.'>'.$row2->kode_absen.'</td>
                            <td border=1 size=7 align="left">'.$row2->nama_absen.'</td>
                            <td width=20 border=1 size=7 align="center">'.$row2->jam_masuk.':'.$row2->menit_masuk.' </td>
                            <td width=20 border=1 size=7 align="center">'.$row2->jam_keluar.':'.$row2->menit_keluar.'</td>
                            <td width=20 border=1 size=7 align="right">'.number_format($row2->lembur,0,',','.').'</td>
                        </tr>'; 
                        $i++;
                    }
                } 
            
                array_push($arr1, $row1->no_npk);
            } 

        }
        array_push($arr, $row->kode_pt);
    }
    
}  
if ($export == 'excel'){
    $html = str_replace('width=', '.', $html);
    echo $html;
}else{
   $p->htmltable($html);

    $date =  date('H:i');
    $p->output('Laporan Mutasi Karyawan'.$date.'.pdf','I');     
}


?>