<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();
// Insert a dynamic image from a URL

//set header


$txt = '<table width="100%" align=center>
            <tr>
                <td align=center  size=22 border=0>STRUKTURAL</td>
            <tr>
        </table>
        <table width="100%" align=center>
            <tr><td>&nbsp;</td></tr>
        </table>';

$p->setHeader($txt);
$p->setFooter('');   
$p->SetMargins(5,12,5,15);
$p->AddPage('P');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('Pay_master2.1');

//set table heading
$html = '
    <table width="100%"  >                           
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF"  width=10 size=9>No.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>Kode Organisasi</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" colspan="4" size=9>Keterangan</td>
        </tr>';

$i= 0;
if (!empty($result)) {
    $arr = array();
    foreach ($result as $row) {
        if (!in_array($row->kode_organisasi, $arr) && $row->kelompok_organisasi == '1') {
            $i++;
            $html .="<tr bgcolor='#ffcc66'>
                        <td border=1010 size=7 align=right width=10>".$i."</td>
                        <td border=1010 size=7 align=left width=20>".$row->kode_organisasi."</td>
                        <td border=1010 size=7 align=left width=20 colspan=4>".$row->nama_organisasi."</td>
                    </tr>";

            $arr2 = array();
            $j=0;
            foreach ($result as $row1) {
                if ($row1->kode_parent == $row->kode_organisasi && $row1->kelompok_organisasi == '2') {
                    $j++;
                    $html .="<tr bgcolor='#ff8c1a'>
                                <td border=1010 size=7 align=right width=10>".$j."</td>
                                <td border=1010 size=7 align=left width=20>".$row1->kode_organisasi."</td>
                                <td border=1010 width=5>&nbsp;</td>
                                <td border=1010 size=7 align=left width=20 colspan=3>".$row1->nama_organisasi."</td>
                            </tr>";

                    $k=0;
                    foreach ($result as $row2) {
                        if ($row2->kode_parent == $row1->kode_organisasi && $row2->kelompok_organisasi == '3') {
                            $k++;
                            $html .="<tr>
                                        <td border=1010 size=7 align=right width=10>".$k."</td>
                                        <td border=1010 size=7 align=left width=20>".$row->kode_organisasi."</td>
                                        <td border=1010 width=5>&nbsp;</td>
                                        <td border=1010 width=5>&nbsp;</td>
                                        <td border=1010 size=7 align=left width=20 colspan=2>".$row2->nama_organisasi."</td>
                                    </tr>";

                            $l=0;
                            foreach ($result as $row3) {
                                if ($row3->kode_parent == $row2->kode_organisasi && $row3->kelompok_organisasi == '4') {
                                    $l++;
                                    $html .="<tr>
                                                <td border=1010 size=7 align=right width=10>".$l."</td>
                                                <td border=1010 size=7 align=left width=20>".$row3->kode_organisasi."</td>
                                                <td border=1010 width=5>&nbsp;</td>
                                                <td border=1010 width=5>&nbsp;</td>
                                                <td border=1010 width=5>&nbsp;</td>
                                                <td border=1010>".$row3->nama_organisasi."</td>
                                            </tr>";

                                }
                            }
                        }
                    }
                }
            }

            array_push($arr, $row->kode_organisasi);
        }
    }  
}  
      

$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan Aktivitas Nilai per HK'.$date.'.pdf','D');
}else{
$p->output('Laporan Aktivitas Nilai per HK'.$date.'.pdf','I');
}
?>