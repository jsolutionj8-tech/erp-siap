<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');

//pilihan export
if ($export == 'excel'){
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=laporan pvpi.xls");
    $size = "size=10";
}else{
    $this->load->library('fpdf');
    ##INIT PARAM
    global $txt;
    $print ="";
    ##PARAM VALIDATION
    $size = "size=5";
    $p = new PDF();
    $txt = '<table width="100%" align=center>
                    <tr>
                        <td align=center size=10 border=0></td>
                    <tr>
                    <tr><td>&nbsp;</td></tr>
                    <tr>
                        <td align=left size=9 border=0>'.$judul.'</td>
                    <tr>
                </table>';


    $p->setHeader($txt);
    $p->setFooter('');   
    $p->SetMargins(3,5,3,25);
    $p->AddPage('L');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');
    $p->setType('das_rpt6.4');
}
//set table heading
$html = '
    <table width="100%">
        <tr repeat>
            <td border=0 valign=middle align=center '.$size.'></td>
            <td border=0 valign=middle align=center colspan=12 '.$size.' height=10>'.$tahun.'</td>
        </tr>                           
        <tr repeat>
            <td border=0 valign=middle align=right '.$size.'></td>
            <td border=0 valign=middle align=right '.$size.' width=18>Januari</td>
            <td border=0 valign=middle align=right '.$size.' width=18>Februari</td>
            <td border=0 valign=middle align=right '.$size.' width=18>Maret</td>
            <td border=0 valign=middle align=right '.$size.' width=18>April</td>
            <td border=0 valign=middle align=right '.$size.' width=18>Mei</td>
            <td border=0 valign=middle align=right '.$size.' width=18>Juni</td>
            <td border=0 valign=middle align=right '.$size.' width=18>Juli</td>
            <td border=0 valign=middle align=right '.$size.' width=18>Agustus</td>
            <td border=0 valign=middle align=right '.$size.' width=18>September</td>
            <td border=0 valign=middle align=right '.$size.' width=18>Oktober</td>
            <td border=0 valign=middle align=right '.$size.' width=18>Nopember</td>
            <td border=0 valign=middle align=right '.$size.' width=18>Desember</td>
            <td border=0 valign=middle align=right '.$size.' width=18>Total</td>
        </tr>';       
$sum_tipe1_jan = 0;
$sum_tipe1_feb = 0;
$sum_tipe1_mar = 0;
$sum_tipe1_apr = 0;
$sum_tipe1_mei = 0;
$sum_tipe1_jun = 0;
$sum_tipe1_jul = 0;
$sum_tipe1_ags = 0;
$sum_tipe1_sep = 0;
$sum_tipe1_okt = 0;
$sum_tipe1_nov = 0;
$sum_tipe1_des = 0;
$sum_tipe2_jan = 0;
$sum_tipe2_feb = 0;
$sum_tipe2_mar = 0;
$sum_tipe2_apr = 0;
$sum_tipe2_mei = 0;
$sum_tipe2_jun = 0;
$sum_tipe2_jul = 0;
$sum_tipe2_ags = 0;
$sum_tipe2_sep = 0;
$sum_tipe2_okt = 0;
$sum_tipe2_nov = 0;
$sum_tipe2_des = 0;
$sum_tipe3_jan = 0;
$sum_tipe3_feb = 0;
$sum_tipe3_mar = 0;
$sum_tipe3_apr = 0;
$sum_tipe3_mei = 0;
$sum_tipe3_jun = 0;
$sum_tipe3_jul = 0;
$sum_tipe3_ags = 0;
$sum_tipe3_sep = 0;
$sum_tipe3_okt = 0;
$sum_tipe3_nov = 0;
$sum_tipe3_des = 0;
$sum_tipe4_jan = 0;
$sum_tipe4_feb = 0;
$sum_tipe4_mar = 0;
$sum_tipe4_apr = 0;
$sum_tipe4_mei = 0;
$sum_tipe4_jun = 0;
$sum_tipe4_jul = 0;
$sum_tipe4_ags = 0;
$sum_tipe4_sep = 0;
$sum_tipe4_okt = 0;
$sum_tipe4_nov = 0;
$sum_tipe4_des = 0;
$sum_tipe5_jan = 0;
$sum_tipe5_feb = 0;
$sum_tipe5_mar = 0;
$sum_tipe5_apr = 0;
$sum_tipe5_mei = 0;
$sum_tipe5_jun = 0;
$sum_tipe5_jul = 0;
$sum_tipe5_ags = 0;
$sum_tipe5_sep = 0;
$sum_tipe5_okt = 0;
$sum_tipe5_nov = 0;
$sum_tipe5_des = 0;
$sum_tipe6_jan = 0;
$sum_tipe6_feb = 0;
$sum_tipe6_mar = 0;
$sum_tipe6_apr = 0;
$sum_tipe6_mei = 0;
$sum_tipe6_jun = 0;
$sum_tipe6_jul = 0;
$sum_tipe6_ags = 0;
$sum_tipe6_sep = 0;
$sum_tipe6_okt = 0;
$sum_tipe6_nov = 0;
$sum_tipe6_des = 0;
$sum_tipe7_jan = 0;
$sum_tipe7_feb = 0;
$sum_tipe7_mar = 0;
$sum_tipe7_apr = 0;
$sum_tipe7_mei = 0;
$sum_tipe7_jun = 0;
$sum_tipe7_jul = 0;
$sum_tipe7_ags = 0;
$sum_tipe7_sep = 0;
$sum_tipe7_okt = 0;
$sum_tipe7_nov = 0;
$sum_tipe7_des = 0;
$tokes_jan=0;
$tokes_feb=0;
$tokes_mar=0;
$tokes_apr=0;
$tokes_mei=0;
$tokes_jun=0;
$tokes_jul=0;
$tokes_ags=0;
$tokes_sep=0;
$tokes_okt=0;
$tokes_nov=0;
$tokes_des=0;
$tokes_all_bulan=0;
foreach ($data_regional->result() as $row1) {
        $a = $row1->regional;
        $nama_reg = '';
        if($a == 1) {
            $nama_reg = 'REGIONAL I';
        } else if ($a==2) {
            $nama_reg = 'REGIONAL II';
        } else if ($a==98) {
            $nama_reg = 'PKS';
        } else if($a==99) {
            $nama_reg = 'HO';
        }
        $sum_tipe1_jan += $sum_val_tipe1_jan;
        $sum_tipe1_feb += $sum_val_tipe1_feb;
        $sum_tipe1_mar += $sum_val_tipe1_mar;
        $sum_tipe1_apr += $sum_val_tipe1_apr;
        $sum_tipe1_mei += $sum_val_tipe1_mei;
        $sum_tipe1_jun += $sum_val_tipe1_jun;
        $sum_tipe1_jul += $sum_val_tipe1_jul;
        $sum_tipe1_ags += $sum_val_tipe1_ags;
        $sum_tipe1_sep += $sum_val_tipe1_sep;
        $sum_tipe1_okt += $sum_val_tipe1_okt;
        $sum_tipe1_nov += $sum_val_tipe1_nov;
        $sum_tipe1_des += $sum_val_tipe1_des;
        $sum_tipe2_jan += $sum_val_tipe2_jan;
        $sum_tipe2_feb += $sum_val_tipe2_feb;
        $sum_tipe2_mar += $sum_val_tipe2_mar;
        $sum_tipe2_apr += $sum_val_tipe2_apr;
        $sum_tipe2_mei += $sum_val_tipe2_mei;
        $sum_tipe2_jun += $sum_val_tipe2_jun;
        $sum_tipe2_jul += $sum_val_tipe2_jul;
        $sum_tipe2_ags += $sum_val_tipe2_ags;
        $sum_tipe2_sep += $sum_val_tipe2_sep;
        $sum_tipe2_okt += $sum_val_tipe2_okt;
        $sum_tipe2_nov += $sum_val_tipe2_nov;
        $sum_tipe2_des += $sum_val_tipe2_des;
        $sum_tipe3_jan += $sum_val_tipe3_jan;
        $sum_tipe3_feb += $sum_val_tipe3_feb;
        $sum_tipe3_mar += $sum_val_tipe3_mar;
        $sum_tipe3_apr += $sum_val_tipe3_apr;
        $sum_tipe3_mei += $sum_val_tipe3_mei;
        $sum_tipe3_jun += $sum_val_tipe3_jun;
        $sum_tipe3_jul += $sum_val_tipe3_jul;
        $sum_tipe3_ags += $sum_val_tipe3_ags;
        $sum_tipe3_sep += $sum_val_tipe3_sep;
        $sum_tipe3_okt += $sum_val_tipe3_okt;
        $sum_tipe3_nov += $sum_val_tipe3_nov;
        $sum_tipe3_des += $sum_val_tipe3_des;
        $sum_tipe4_jan += $sum_val_tipe4_jan;
        $sum_tipe4_feb += $sum_val_tipe4_feb;
        $sum_tipe4_mar += $sum_val_tipe4_mar;
        $sum_tipe4_apr += $sum_val_tipe4_apr;
        $sum_tipe4_mei += $sum_val_tipe4_mei;
        $sum_tipe4_jun += $sum_val_tipe4_jun;
        $sum_tipe4_jul += $sum_val_tipe4_jul;
        $sum_tipe4_ags += $sum_val_tipe4_ags;
        $sum_tipe4_sep += $sum_val_tipe4_sep;
        $sum_tipe4_okt += $sum_val_tipe4_okt;
        $sum_tipe4_nov += $sum_val_tipe4_nov;
        $sum_tipe4_des += $sum_val_tipe4_des;
        $sum_tipe5_jan += $sum_val_tipe5_jan;
        $sum_tipe5_feb += $sum_val_tipe5_feb;
        $sum_tipe5_mar += $sum_val_tipe5_mar;
        $sum_tipe5_apr += $sum_val_tipe5_apr;
        $sum_tipe5_mei += $sum_val_tipe5_mei;
        $sum_tipe5_jun += $sum_val_tipe5_jun;
        $sum_tipe5_jul += $sum_val_tipe5_jul;
        $sum_tipe5_ags += $sum_val_tipe5_ags;
        $sum_tipe5_sep += $sum_val_tipe5_sep;
        $sum_tipe5_okt += $sum_val_tipe5_okt;
        $sum_tipe5_nov += $sum_val_tipe5_nov;
        $sum_tipe5_des += $sum_val_tipe5_des;
        $sum_tipe6_jan += $sum_val_tipe6_jan;
        $sum_tipe6_feb += $sum_val_tipe6_feb;
        $sum_tipe6_mar += $sum_val_tipe6_mar;
        $sum_tipe6_apr += $sum_val_tipe6_apr;
        $sum_tipe6_mei += $sum_val_tipe6_mei;
        $sum_tipe6_jun += $sum_val_tipe6_jun;
        $sum_tipe6_jul += $sum_val_tipe6_jul;
        $sum_tipe6_ags += $sum_val_tipe6_ags;
        $sum_tipe6_sep += $sum_val_tipe6_sep;
        $sum_tipe6_okt += $sum_val_tipe6_okt;
        $sum_tipe6_nov += $sum_val_tipe6_nov;
        $sum_tipe6_des += $sum_val_tipe6_des;
        $sum_tipe7_jan += $sum_val_tipe7_jan;
        $sum_tipe7_feb += $sum_val_tipe7_feb;
        $sum_tipe7_mar += $sum_val_tipe7_mar;
        $sum_tipe7_apr += $sum_val_tipe7_apr;
        $sum_tipe7_mei += $sum_val_tipe7_mei;
        $sum_tipe7_jun += $sum_val_tipe7_jun;
        $sum_tipe7_jul += $sum_val_tipe7_jul;
        $sum_tipe7_ags += $sum_val_tipe7_ags;
        $sum_tipe7_sep += $sum_val_tipe7_sep;
        $sum_tipe7_okt += $sum_val_tipe7_okt;
        $sum_tipe7_nov += $sum_val_tipe7_nov;
        $sum_tipe7_des += $sum_val_tipe7_des;
        $html .= '<tr>
                    <td border=0 valign=middle '.$size.' style=bold>'.$nama_reg.'</td>
                    <td border=0 valign=middle align=center colspan=12 '.$size.' width=18></td>
                  </tr>';

        $sum_val_tipe1_jan = 0;
        $sum_val_tipe1_feb = 0;
        $sum_val_tipe1_mar = 0;
        $sum_val_tipe1_apr = 0;
        $sum_val_tipe1_mei = 0;
        $sum_val_tipe1_jun = 0;
        $sum_val_tipe1_jul = 0;
        $sum_val_tipe1_ags = 0;
        $sum_val_tipe1_sep = 0;
        $sum_val_tipe1_okt = 0;
        $sum_val_tipe1_nov = 0;
        $sum_val_tipe1_des = 0;
        $sum_val_tipe2_jan = 0;
        $sum_val_tipe2_feb = 0;
        $sum_val_tipe2_mar = 0;
        $sum_val_tipe2_apr = 0;
        $sum_val_tipe2_mei = 0;
        $sum_val_tipe2_jun = 0;
        $sum_val_tipe2_jul = 0;
        $sum_val_tipe2_ags = 0;
        $sum_val_tipe2_sep = 0;
        $sum_val_tipe2_okt = 0;
        $sum_val_tipe2_nov = 0;
        $sum_val_tipe2_des = 0;
        $sum_val_tipe3_jan = 0;
        $sum_val_tipe3_feb = 0;
        $sum_val_tipe3_mar = 0;
        $sum_val_tipe3_apr = 0;
        $sum_val_tipe3_mei = 0;
        $sum_val_tipe3_jun = 0;
        $sum_val_tipe3_jul = 0;
        $sum_val_tipe3_ags = 0;
        $sum_val_tipe3_sep = 0;
        $sum_val_tipe3_okt = 0;
        $sum_val_tipe3_nov = 0;
        $sum_val_tipe3_des = 0;
        $sum_val_tipe4_jan = 0;
        $sum_val_tipe4_feb = 0;
        $sum_val_tipe4_mar = 0;
        $sum_val_tipe4_apr = 0;
        $sum_val_tipe4_mei = 0;
        $sum_val_tipe4_jun = 0;
        $sum_val_tipe4_jul = 0;
        $sum_val_tipe4_ags = 0;
        $sum_val_tipe4_sep = 0;
        $sum_val_tipe4_okt = 0;
        $sum_val_tipe4_nov = 0;
        $sum_val_tipe4_des = 0;
        $sum_val_tipe5_jan = 0;
        $sum_val_tipe5_feb = 0;
        $sum_val_tipe5_mar = 0;
        $sum_val_tipe5_apr = 0;
        $sum_val_tipe5_mei = 0;
        $sum_val_tipe5_jun = 0;
        $sum_val_tipe5_jul = 0;
        $sum_val_tipe5_ags = 0;
        $sum_val_tipe5_sep = 0;
        $sum_val_tipe5_okt = 0;
        $sum_val_tipe5_nov = 0;
        $sum_val_tipe5_des = 0;
        $sum_val_tipe6_jan = 0;
        $sum_val_tipe6_feb = 0;
        $sum_val_tipe6_mar = 0;
        $sum_val_tipe6_apr = 0;
        $sum_val_tipe6_mei = 0;
        $sum_val_tipe6_jun = 0;
        $sum_val_tipe6_jul = 0;
        $sum_val_tipe6_ags = 0;
        $sum_val_tipe6_sep = 0;
        $sum_val_tipe6_okt = 0;
        $sum_val_tipe6_nov = 0;
        $sum_val_tipe6_des = 0;
        $sum_val_tipe7_jan = 0;
        $sum_val_tipe7_feb = 0;
        $sum_val_tipe7_mar = 0;
        $sum_val_tipe7_apr = 0;
        $sum_val_tipe7_mei = 0;
        $sum_val_tipe7_jun = 0;
        $sum_val_tipe7_jul = 0;
        $sum_val_tipe7_ags = 0;
        $sum_val_tipe7_sep = 0;
        $sum_val_tipe7_okt = 0;
        $sum_val_tipe7_nov = 0;
        $sum_val_tipe7_des = 0; 
        $total_tot_bulan = 0;
        $total_bulan_1 = 0;
        $total_bulan_2 = 0;
        $total_bulan_3 = 0;     
        $total_bulan_4 = 0;
        $total_bulan_5 = 0;
        $total_bulan_6 = 0;
        $total_bulan_7 = 0;
        foreach ($data_pt->result() as $row2) {
            $b = $row2->regional;
            $c = $row2->kode_pt;
            if($a == $b) {
                $html .= '<tr>
                            <td border=0 valign=middle '.$size.' colspan=2 style=bold>'.$row2->nama_pt.'</td>
                            <td border=0 valign=middle align=center colspan=11 '.$size.' width=18></td>
                          </tr>';

                $total_jan = 0;$total_feb = 0;$total_mar = 0;$total_apr = 0;$total_mei = 0;$total_jun = 0;
                $total_jul = 0;$total_ags = 0;$total_sep = 0;$total_okt = 0;$total_nov = 0;$total_des = 0;
                $total_bulan = 0;
                foreach ($result->result() as $row3) {
                    $d = $row3->regional;
                    $e = $row3->kode_pt;
                    $nama_tipe = '';    
                    if($a == $d && $c == $e) {
                        if($row3->dept == '1') {
                            $nama_tipe = "AGRONOMY";
                            $sum_val_tipe1_jan += $row3->januari;
                            $sum_val_tipe1_feb += $row3->februari;
                            $sum_val_tipe1_mar += $row3->maret;
                            $sum_val_tipe1_apr += $row3->april;
                            $sum_val_tipe1_mei += $row3->mei;
                            $sum_val_tipe1_jun += $row3->juni;
                            $sum_val_tipe1_jul += $row3->juli;
                            $sum_val_tipe1_ags += $row3->agustus;
                            $sum_val_tipe1_sep += $row3->september;
                            $sum_val_tipe1_okt += $row3->oktober;
                            $sum_val_tipe1_nov += $row3->november;
                            $sum_val_tipe1_des += $row3->desember;
                        } else if($row3->dept == '2') {
                            $nama_tipe = "TEKNIK";
                            $sum_val_tipe2_jan += $row3->januari;
                            $sum_val_tipe2_feb += $row3->februari;
                            $sum_val_tipe2_mar += $row3->maret;
                            $sum_val_tipe2_apr += $row3->april;
                            $sum_val_tipe2_mei += $row3->mei;
                            $sum_val_tipe2_jun += $row3->juni;
                            $sum_val_tipe2_jul += $row3->juli;
                            $sum_val_tipe2_ags += $row3->agustus;
                            $sum_val_tipe2_sep += $row3->september;
                            $sum_val_tipe2_okt += $row3->oktober;
                            $sum_val_tipe2_nov += $row3->november;
                            $sum_val_tipe2_des += $row3->desember;
                        } else if($row3->dept == '3') {
                            $nama_tipe = "UMUM";
                            $sum_val_tipe3_jan += $row3->januari;
                            $sum_val_tipe3_feb += $row3->februari;
                            $sum_val_tipe3_mar += $row3->maret;
                            $sum_val_tipe3_apr += $row3->april;
                            $sum_val_tipe3_mei += $row3->mei;
                            $sum_val_tipe3_jun += $row3->juni;
                            $sum_val_tipe3_jul += $row3->juli;
                            $sum_val_tipe3_ags += $row3->agustus;
                            $sum_val_tipe3_sep += $row3->september;
                            $sum_val_tipe3_okt += $row3->oktober;
                            $sum_val_tipe3_nov += $row3->november;
                            $sum_val_tipe3_des += $row3->desember;
                        } else if($row3->dept == '4') {
                            $nama_tipe = "PABRIK";
                            $sum_val_tipe4_jan += $row3->januari;
                            $sum_val_tipe4_feb += $row3->februari;
                            $sum_val_tipe4_mar += $row3->maret;
                            $sum_val_tipe4_apr += $row3->april;
                            $sum_val_tipe4_mei += $row3->mei;
                            $sum_val_tipe4_jun += $row3->juni;
                            $sum_val_tipe4_jul += $row3->juli;
                            $sum_val_tipe4_ags += $row3->agustus;
                            $sum_val_tipe4_sep += $row3->september;
                            $sum_val_tipe4_okt += $row3->oktober;
                            $sum_val_tipe4_nov += $row3->november;
                            $sum_val_tipe4_des += $row3->desember;
                        } else if($row3->dept == '5') {
                            $nama_tipe = "CSR";
                            $sum_val_tipe5_jan += $row3->januari;
                            $sum_val_tipe5_feb += $row3->februari;
                            $sum_val_tipe5_mar += $row3->maret;
                            $sum_val_tipe5_apr += $row3->april;
                            $sum_val_tipe5_mei += $row3->mei;
                            $sum_val_tipe5_jun += $row3->juni;
                            $sum_val_tipe5_jul += $row3->juli;
                            $sum_val_tipe5_ags += $row3->agustus;
                            $sum_val_tipe5_sep += $row3->september;
                            $sum_val_tipe5_okt += $row3->oktober;
                            $sum_val_tipe5_nov += $row3->november;
                            $sum_val_tipe5_des += $row3->desember;
                        } else if($row3->dept == '6') {
                            $nama_tipe = "BIBITAN";
                            $sum_val_tipe6_jan += $row3->januari;
                            $sum_val_tipe6_feb += $row3->februari;
                            $sum_val_tipe6_mar += $row3->maret;
                            $sum_val_tipe6_apr += $row3->april;
                            $sum_val_tipe6_mei += $row3->mei;
                            $sum_val_tipe6_jun += $row3->juni;
                            $sum_val_tipe6_jul += $row3->juli;
                            $sum_val_tipe6_ags += $row3->agustus;
                            $sum_val_tipe6_sep += $row3->september;
                            $sum_val_tipe6_okt += $row3->oktober;
                            $sum_val_tipe6_nov += $row3->november;
                            $sum_val_tipe6_des += $row3->desember;
                        } else {
                            $nama_tipe = "LAIN-LAIN";
                            $sum_val_tipe7_jan += $row3->januari;
                            $sum_val_tipe7_feb += $row3->februari;
                            $sum_val_tipe7_mar += $row3->maret;
                            $sum_val_tipe7_apr += $row3->april;
                            $sum_val_tipe7_mei += $row3->mei;
                            $sum_val_tipe7_jun += $row3->juni;
                            $sum_val_tipe7_jul += $row3->juli;
                            $sum_val_tipe7_ags += $row3->agustus;
                            $sum_val_tipe7_sep += $row3->september;
                            $sum_val_tipe7_okt += $row3->oktober;
                            $sum_val_tipe7_nov += $row3->november;
                            $sum_val_tipe7_des += $row3->desember;
                        } 

                        $total_jan += $row3->januari;
                        $total_feb += $row3->februari;
                        $total_mar += $row3->maret;
                        $total_apr += $row3->april;
                        $total_mei += $row3->mei;
                        $total_jun += $row3->juni;
                        $total_jul += $row3->juli;
                        $total_ags += $row3->agustus;
                        $total_sep += $row3->september;
                        $total_okt += $row3->oktober;
                        $total_nov += $row3->november;
                        $total_des += $row3->desember;

                        $total_bulan = ($row3->januari)+($row3->februari)+($row3->maret)+($row3->april)+($row3->mei)+($row3->juni)+($row3->juli)+($row3->agustus)+($row3->september)+($row3->oktober)+($row3->november)+($row3->desember);
                        $html .= '<tr>
                                    <td border=0 valign=middle '.$size.'>'.$nama_tipe.'</td>
                                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($row3->januari,'0',',','.').'</td>
                                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($row3->februari,'0',',','.').'</td>
                                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($row3->maret,'0',',','.').'</td>
                                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($row3->april,'0',',','.').'</td>
                                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($row3->mei,'0',',','.').'</td>
                                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($row3->juni,'0',',','.').'</td>
                                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($row3->juli,'0',',','.').'</td>
                                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($row3->agustus,'0',',','.').'</td>
                                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($row3->september,'0',',','.').'</td>
                                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($row3->oktober,'0',',','.').'</td>
                                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($row3->november,'0',',','.').'</td>
                                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($row3->desember,'0',',','.').'</td>
                                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($total_bulan,'0',',','.').'</td>
                                  </tr>';               
                    }
                }
                $total_tot_bulan = $total_jan+$total_feb+$total_mar+$total_apr+$total_mei+$total_jun+$total_jul+$total_ags+$total_sep+$total_okt+$total_nov+$total_des;

                        $html .= '<tr>
                                    <td border=0 valign=middle '.$size.' style=bold>Total</td>
                                    <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($total_jan,'0',',','.').'</td>
                                    <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($total_feb,'0',',','.').'</td>
                                    <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($total_mar,'0',',','.').'</td>
                                    <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($total_apr,'0',',','.').'</td>
                                    <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($total_mei,'0',',','.').'</td>
                                    <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($total_jun,'0',',','.').'</td>
                                    <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($total_jul,'0',',','.').'</td>
                                    <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($total_ags,'0',',','.').'</td>
                                    <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($total_sep,'0',',','.').'</td>
                                    <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($total_okt,'0',',','.').'</td>
                                    <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($total_nov,'0',',','.').'</td>
                                    <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($total_des,'0',',','.').'</td>
                                    <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($total_tot_bulan,'0',',','.').'</td>
                                  </tr>
                                  <tr>
                                    <td border=0 colspan=13 height=3></td>
                                  </tr>';
            } 
        }    
        $html .= '<tr>
                    <td border=0 valign=middle '.$size.' colspan=2 style=bold>TOTAL '.$nama_reg.'</td>
                    <td border=0 valign=middle align=center colspan=11 '.$size.' width=18></td>
                  </tr>';
        $total_bulan_1=($sum_val_tipe1_jan)+($sum_val_tipe1_feb)+($sum_val_tipe1_mar)+($sum_val_tipe1_apr)+($sum_val_tipe1_mei)+($sum_val_tipe1_jun)+($sum_val_tipe1_jul)+($sum_val_tipe1_ags)+($sum_val_tipe1_sep)+($sum_val_tipe1_okt)+($sum_val_tipe1_nov)+($sum_val_tipe1_des);
        $total_bulan_2=($sum_val_tipe2_jan)+($sum_val_tipe2_feb)+($sum_val_tipe2_mar)+($sum_val_tipe2_apr)+($sum_val_tipe2_mei)+($sum_val_tipe2_jun)+($sum_val_tipe2_jul)+($sum_val_tipe2_ags)+($sum_val_tipe2_sep)+($sum_val_tipe2_okt)+($sum_val_tipe2_nov)+($sum_val_tipe2_des);
        $total_bulan_3=($sum_val_tipe3_jan)+($sum_val_tipe3_feb)+($sum_val_tipe3_mar)+($sum_val_tipe3_apr)+($sum_val_tipe3_mei)+($sum_val_tipe3_jun)+($sum_val_tipe3_jul)+($sum_val_tipe3_ags)+($sum_val_tipe3_sep)+($sum_val_tipe3_okt)+($sum_val_tipe3_nov)+($sum_val_tipe3_des);
        $total_bulan_4=($sum_val_tipe4_jan)+($sum_val_tipe4_feb)+($sum_val_tipe4_mar)+($sum_val_tipe4_apr)+($sum_val_tipe4_mei)+($sum_val_tipe4_jun)+($sum_val_tipe4_jul)+($sum_val_tipe4_ags)+($sum_val_tipe4_sep)+($sum_val_tipe4_okt)+($sum_val_tipe4_nov)+($sum_val_tipe4_des);
        $total_bulan_5=($sum_val_tipe5_jan)+($sum_val_tipe5_feb)+($sum_val_tipe5_mar)+($sum_val_tipe5_apr)+($sum_val_tipe5_mei)+($sum_val_tipe5_jun)+($sum_val_tipe5_jul)+($sum_val_tipe5_ags)+($sum_val_tipe5_sep)+($sum_val_tipe5_okt)+($sum_val_tipe5_nov)+($sum_val_tipe5_des);
        $total_bulan_6=($sum_val_tipe6_jan)+($sum_val_tipe6_feb)+($sum_val_tipe6_mar)+($sum_val_tipe6_apr)+($sum_val_tipe6_mei)+($sum_val_tipe6_jun)+($sum_val_tipe6_jul)+($sum_val_tipe6_ags)+($sum_val_tipe6_sep)+($sum_val_tipe6_okt)+($sum_val_tipe6_nov)+($sum_val_tipe6_des);
        $total_bulan_7=($sum_val_tipe7_jan)+($sum_val_tipe7_feb)+($sum_val_tipe7_mar)+($sum_val_tipe7_apr)+($sum_val_tipe7_mei)+($sum_val_tipe7_jun)+($sum_val_tipe7_jul)+($sum_val_tipe7_ags)+($sum_val_tipe7_sep)+($sum_val_tipe7_okt)+($sum_val_tipe7_nov)+($sum_val_tipe7_des);           
        $html .= '<tr>
                    <td border=0 valign=middle '.$size.'>AGRONOMY</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe1_jan,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe1_feb,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe1_mar,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe1_apr,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe1_mei,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe1_jun,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe1_jul,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe1_ags,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe1_sep,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe1_okt,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe1_nov,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe1_des,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($total_bulan_1,'0',',','.').'</td>
                  </tr>
                  <tr>
                    <td border=0 valign=middle '.$size.'>TENIK</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe2_jan,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe2_feb,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe2_mar,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe2_apr,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe2_mei,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe2_jun,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe2_jul,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe2_ags,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe2_sep,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe2_okt,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe2_nov,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe2_des,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($total_bulan_2,'0',',','.').'</td>
                  </tr>
                  <tr>
                    <td border=0 valign=middle '.$size.'>UMUM</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe3_jan,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe3_feb,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe3_mar,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe3_apr,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe3_mei,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe3_jun,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe3_jul,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe3_ags,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe3_sep,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe3_okt,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe3_nov,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe3_des,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($total_bulan_3,'0',',','.').'</td>
                  </tr>
                  <tr>
                    <td border=0 valign=middle '.$size.'>PABRIK</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe4_jan,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe4_feb,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe4_mar,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe4_apr,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe4_mei,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe4_jun,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe4_jul,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe4_ags,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe4_sep,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe4_okt,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe4_nov,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe4_des,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($total_bulan_4,'0',',','.').'</td>
                  </tr>
                  <tr>
                    <td border=0 valign=middle '.$size.'>CSR</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe5_jan,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe5_feb,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe5_mar,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe5_apr,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe5_mei,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe5_jun,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe5_jul,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe5_ags,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe5_sep,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe5_okt,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe5_nov,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe5_des,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($total_bulan_5,'0',',','.').'</td>
                  </tr>
                  <tr>
                    <td border=0 valign=middle '.$size.'>BIBITAN</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe6_jan,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe6_feb,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe6_mar,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe6_apr,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe6_mei,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe6_jun,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe6_jul,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe6_ags,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe6_sep,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe6_okt,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe6_nov,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe6_des,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($total_bulan_6,'0',',','.').'</td>
                  </tr>
                  <tr>
                    <td border=0 valign=middle '.$size.'>LAIN-LAIN</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe7_jan,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe7_feb,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe7_mar,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe7_apr,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe7_mei,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe7_jun,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe7_jul,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe7_ags,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe7_sep,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe7_okt,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe7_nov,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_val_tipe7_des,'0',',','.').'</td>
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($total_bulan_7,'0',',','.').'</td>
                  </tr>';
                  $total_jan = ($sum_val_tipe1_jan) + ($sum_val_tipe2_jan) + ($sum_val_tipe3_jan) + ($sum_val_tipe4_jan)+ ($sum_val_tipe5_jan) + ($sum_val_tipe6_jan) + ($sum_val_tipe7_jan);
                  $total_feb = ($sum_val_tipe1_feb) + ($sum_val_tipe2_feb) + ($sum_val_tipe3_feb) + ($sum_val_tipe4_feb)+ ($sum_val_tipe5_feb) + ($sum_val_tipe6_feb) + ($sum_val_tipe7_feb);
                  $total_mar = ($sum_val_tipe1_mar) + ($sum_val_tipe2_mar) + ($sum_val_tipe3_mar) + ($sum_val_tipe4_mar)+ ($sum_val_tipe5_mar) + ($sum_val_tipe6_mar) + ($sum_val_tipe7_mar);
                  $total_apr = ($sum_val_tipe1_apr) + ($sum_val_tipe2_apr) + ($sum_val_tipe3_apr) + ($sum_val_tipe4_apr)+ ($sum_val_tipe5_apr) + ($sum_val_tipe6_apr) + ($sum_val_tipe7_apr);
                  $total_mei = ($sum_val_tipe1_mei) + ($sum_val_tipe2_mei) + ($sum_val_tipe3_mei) + ($sum_val_tipe4_mei)+ ($sum_val_tipe5_mei) + ($sum_val_tipe6_mei) + ($sum_val_tipe7_mei);
                  $total_jun = ($sum_val_tipe1_jun) + ($sum_val_tipe2_jun) + ($sum_val_tipe3_jun) + ($sum_val_tipe4_jun)+ ($sum_val_tipe5_jun) + ($sum_val_tipe6_jun) + ($sum_val_tipe7_jun);
                  $total_jul = ($sum_val_tipe1_jul) + ($sum_val_tipe2_jul) + ($sum_val_tipe3_jul) + ($sum_val_tipe4_jul)+ ($sum_val_tipe5_jul) + ($sum_val_tipe6_jul) + ($sum_val_tipe7_jul);
                  $total_ags = ($sum_val_tipe1_ags) + ($sum_val_tipe2_ags) + ($sum_val_tipe3_ags) + ($sum_val_tipe4_ags)+ ($sum_val_tipe5_ags) + ($sum_val_tipe6_ags) + ($sum_val_tipe7_ags);
                  $total_sep = ($sum_val_tipe1_sep) + ($sum_val_tipe2_sep) + ($sum_val_tipe3_sep) + ($sum_val_tipe4_sep)+ ($sum_val_tipe5_sep) + ($sum_val_tipe6_sep) + ($sum_val_tipe7_sep);
                  $total_okt = ($sum_val_tipe1_okt) + ($sum_val_tipe2_okt) + ($sum_val_tipe3_okt) + ($sum_val_tipe4_okt)+ ($sum_val_tipe5_okt) + ($sum_val_tipe6_okt) + ($sum_val_tipe7_okt);
                  $total_nov = ($sum_val_tipe1_nov) + ($sum_val_tipe2_nov) + ($sum_val_tipe3_nov) + ($sum_val_tipe4_nov)+ ($sum_val_tipe5_nov) + ($sum_val_tipe6_nov) + ($sum_val_tipe7_nov);
                  $total_des = ($sum_val_tipe1_des) + ($sum_val_tipe2_des) + ($sum_val_tipe3_des) + ($sum_val_tipe4_des)+ ($sum_val_tipe5_des) + ($sum_val_tipe6_des) + ($sum_val_tipe7_des);

                  $total_all_bulan = $total_jan+$total_feb+$total_mar+$total_apr+$total_mei+$total_jun+$total_jul+$total_ags+$total_sep+$total_okt+$total_nov+$total_des;
          $html .= '<tr>
                        <td border=0 valign=middle '.$size.' style=bold>Total</td>
                        <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($total_jan,'0',',','.').'</td>
                        <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($total_feb,'0',',','.').'</td>
                        <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($total_mar,'0',',','.').'</td>
                        <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($total_apr,'0',',','.').'</td>
                        <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($total_mei,'0',',','.').'</td>
                        <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($total_jun,'0',',','.').'</td>
                        <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($total_jul,'0',',','.').'</td>
                        <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($total_ags,'0',',','.').'</td>
                        <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($total_sep,'0',',','.').'</td>
                        <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($total_okt,'0',',','.').'</td>
                        <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($total_nov,'0',',','.').'</td>
                        <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($total_des,'0',',','.').'</td>
                        <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($total_all_bulan,'0',',','.').'</td>
                      </tr>
                      <tr>
                        <td border=0 colspan=13 height=3></td>
                      </tr>';                     
}
$tot_reg_jan = ($sum_tipe1_jan) + ($sum_tipe2_jan) + ($sum_tipe3_jan) + ($sum_tipe4_jan)+ ($sum_tipe5_jan) + ($sum_tipe6_jan) + ($sum_tipe7_jan);
$tot_reg_feb = ($sum_tipe1_feb) + ($sum_tipe2_feb) + ($sum_tipe3_feb) + ($sum_tipe4_feb)+ ($sum_tipe5_feb) + ($sum_tipe6_feb) + ($sum_tipe7_feb);
$tot_reg_mar = ($sum_tipe1_mar) + ($sum_tipe2_mar) + ($sum_tipe3_mar) + ($sum_tipe4_mar)+ ($sum_tipe5_mar) + ($sum_tipe6_mar) + ($sum_tipe7_mar);
$tot_reg_apr = ($sum_tipe1_apr) + ($sum_tipe2_apr) + ($sum_tipe3_apr) + ($sum_tipe4_apr)+ ($sum_tipe5_apr) + ($sum_tipe6_apr) + ($sum_tipe7_apr);
$tot_reg_mei = ($sum_tipe1_mei) + ($sum_tipe2_mei) + ($sum_tipe3_mei) + ($sum_tipe4_mei)+ ($sum_tipe5_mei) + ($sum_tipe6_mei) + ($sum_tipe7_mei);
$tot_reg_jun = ($sum_tipe1_jun) + ($sum_tipe2_jun) + ($sum_tipe3_jun) + ($sum_tipe4_jun)+ ($sum_tipe5_jun) + ($sum_tipe6_jun) + ($sum_tipe7_jun);
$tot_reg_jul = ($sum_tipe1_jul) + ($sum_tipe2_jul) + ($sum_tipe3_jul) + ($sum_tipe4_jul)+ ($sum_tipe5_jul) + ($sum_tipe6_jul) + ($sum_tipe7_jul);
$tot_reg_ags = ($sum_tipe1_ags) + ($sum_tipe2_ags) + ($sum_tipe3_ags) + ($sum_tipe4_ags)+ ($sum_tipe5_ags) + ($sum_tipe6_ags) + ($sum_tipe7_ags);
$tot_reg_sep = ($sum_tipe1_sep) + ($sum_tipe2_sep) + ($sum_tipe3_sep) + ($sum_tipe4_sep)+ ($sum_tipe5_sep) + ($sum_tipe6_sep) + ($sum_tipe7_sep);
$tot_reg_okt = ($sum_tipe1_okt) + ($sum_tipe2_okt) + ($sum_tipe3_okt) + ($sum_tipe4_okt)+ ($sum_tipe5_okt) + ($sum_tipe6_okt) + ($sum_tipe7_okt);
$tot_reg_nov = ($sum_tipe1_nov) + ($sum_tipe2_nov) + ($sum_tipe3_nov) + ($sum_tipe4_nov)+ ($sum_tipe5_nov) + ($sum_tipe6_nov) + ($sum_tipe7_nov);
$tot_reg_des = ($sum_tipe1_des) + ($sum_tipe2_des) + ($sum_tipe3_des) + ($sum_tipe4_des)+ ($sum_tipe5_des) + ($sum_tipe6_des) + ($sum_tipe7_des);
$html .= '<tr>
            <td border=0 valign=middle '.$size.' colspan=2 style=bold>TOTAL REG I + II + PKS + HO</td>
            <td border=0 valign=middle align=center colspan=11 '.$size.' width=18></td>
          </tr>';
$tokes_bulan_1 = ($sum_tipe1_jan)+($sum_tipe1_feb)+($sum_tipe1_mar)+($sum_tipe1_apr)+($sum_tipe1_mei)+($sum_tipe1_jun)+($sum_tipe1_jul)+($sum_tipe1_ags)+($sum_tipe1_sep)+($sum_tipe1_okt)+($sum_tipe1_nov)+($sum_tipe1_des);
$tokes_bulan_2 = ($sum_tipe2_jan)+($sum_tipe2_feb)+($sum_tipe2_mar)+($sum_tipe2_apr)+($sum_tipe2_mei)+($sum_tipe2_jun)+($sum_tipe2_jul)+($sum_tipe2_ags)+($sum_tipe2_sep)+($sum_tipe2_okt)+($sum_tipe2_nov)+($sum_tipe2_des);
$tokes_bulan_3 = ($sum_tipe3_jan)+($sum_tipe3_feb)+($sum_tipe3_mar)+($sum_tipe3_apr)+($sum_tipe3_mei)+($sum_tipe3_jun)+($sum_tipe3_jul)+($sum_tipe3_ags)+($sum_tipe3_sep)+($sum_tipe3_okt)+($sum_tipe3_nov)+($sum_tipe3_des);
$tokes_bulan_4 = ($sum_tipe4_jan)+($sum_tipe4_feb)+($sum_tipe4_mar)+($sum_tipe4_apr)+($sum_tipe4_mei)+($sum_tipe4_jun)+($sum_tipe4_jul)+($sum_tipe4_ags)+($sum_tipe4_sep)+($sum_tipe4_okt)+($sum_tipe4_nov)+($sum_tipe4_des);
$tokes_bulan_5 = ($sum_tipe5_jan)+($sum_tipe5_feb)+($sum_tipe5_mar)+($sum_tipe5_apr)+($sum_tipe5_mei)+($sum_tipe5_jun)+($sum_tipe5_jul)+($sum_tipe5_ags)+($sum_tipe5_sep)+($sum_tipe5_okt)+($sum_tipe5_nov)+($sum_tipe5_des);
$tokes_bulan_6 = ($sum_tipe6_jan)+($sum_tipe6_feb)+($sum_tipe6_mar)+($sum_tipe6_apr)+($sum_tipe6_mei)+($sum_tipe6_jun)+($sum_tipe6_jul)+($sum_tipe6_ags)+($sum_tipe6_sep)+($sum_tipe6_okt)+($sum_tipe6_nov)+($sum_tipe6_des);
$tokes_bulan_7 = ($sum_tipe7_jan)+($sum_tipe7_feb)+($sum_tipe7_mar)+($sum_tipe7_apr)+($sum_tipe7_mei)+($sum_tipe7_jun)+($sum_tipe7_jul)+($sum_tipe7_ags)+($sum_tipe7_sep)+($sum_tipe7_okt)+($sum_tipe7_nov)+($sum_tipe7_des);           

$tokes_all_bulan = $tot_reg_jan+$tot_reg_feb+$tot_reg_mar+$tot_reg_apr+$tot_reg_mei+$tot_reg_jun+$tot_reg_jul+$tot_reg_ags+$tot_reg_sep+$tot_reg_okt+$tot_reg_nov+$tot_reg_des;
$html .= '<tr>
            <td border=0 valign=middle '.$size.'>AGRONOMY</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe1_jan,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe1_feb,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe1_mar,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe1_apr,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe1_mei,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe1_jun,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe1_jul,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe1_ags,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe1_sep,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe1_okt,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe1_nov,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe1_des,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($tokes_bulan_1,'0',',','.').'</td>
          </tr>
          <tr>
            <td border=0 valign=middle '.$size.'>TEKNIK</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe2_jan,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe2_feb,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe2_mar,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe2_apr,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe2_mei,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe2_jun,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe2_jul,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe2_ags,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe2_sep,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe2_okt,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe2_nov,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe2_des,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($tokes_bulan_2,'0',',','.').'</td>
          </tr>
          <tr>
            <td border=0 valign=middle '.$size.'>UMUM</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe3_jan,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe3_feb,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe3_mar,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe3_apr,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe3_mei,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe3_jun,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe3_jul,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe3_ags,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe3_sep,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe3_okt,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe3_nov,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe3_des,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($tokes_bulan_3,'0',',','.').'</td>
          </tr>
          <tr>
            <td border=0 valign=middle '.$size.'>PABRIK</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe4_jan,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe4_feb,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe4_mar,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe4_apr,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe4_mei,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe4_jun,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe4_jul,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe4_ags,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe4_sep,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe4_okt,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe4_nov,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe4_des,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($tokes_bulan_4,'0',',','.').'</td>
          </tr>
          <tr>
            <td border=0 valign=middle '.$size.'>CSR</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe5_jan,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe5_feb,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe5_mar,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe5_apr,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe5_mei,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe5_jun,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe5_jul,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe5_ags,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe5_sep,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe5_okt,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe5_nov,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe5_des,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($tokes_bulan_5,'0',',','.').'</td>
          </tr>
          <tr>
            <td border=0 valign=middle '.$size.'>BIBITAN</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe6_jan,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe6_feb,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe6_mar,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe6_apr,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe6_mei,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe6_jun,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe6_jul,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe6_ags,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe6_sep,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe6_okt,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe6_nov,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe6_des,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($tokes_bulan_6,'0',',','.').'</td>
          </tr>
          <tr>
            <td border=0 valign=middle '.$size.'>LAIN-LAIN</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe7_jan,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe7_feb,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe7_mar,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe7_apr,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe7_mei,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe7_jun,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe7_jul,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe7_ags,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe7_sep,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe7_okt,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe7_nov,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($sum_tipe7_des,'0',',','.').'</td>
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($tokes_bulan_7,'0',',','.').'</td>
          </tr>';
$html .= '<tr>
            <td border=0 valign=middle '.$size.' style=bold>Total</td>
            <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($tot_reg_jan,'0',',','.').'</td>
            <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($tot_reg_feb,'0',',','.').'</td>
            <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($tot_reg_mar,'0',',','.').'</td>
            <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($tot_reg_apr,'0',',','.').'</td>
            <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($tot_reg_mei,'0',',','.').'</td>
            <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($tot_reg_jun,'0',',','.').'</td>
            <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($tot_reg_jul,'0',',','.').'</td>
            <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($tot_reg_ags,'0',',','.').'</td>
            <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($tot_reg_sep,'0',',','.').'</td>
            <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($tot_reg_okt,'0',',','.').'</td>
            <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($tot_reg_nov,'0',',','.').'</td>
            <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($tot_reg_des,'0',',','.').'</td>
            <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($tokes_all_bulan,'0',',','.').'</td>
          </tr>
          <tr>
            <td border=0 colspan=13 height=3></td>
          </tr>';


$html .="</table>";

if ($export == 'excel'){
    $html = str_replace('width=', '.', $html);
    echo $html;
}else{
    $p->htmltable($html);
    $date =  date('H:i');
    if($print == 'print'){
    $p->output('laporan ltpp'.$date.'.pdf','D');
    }else{
    $p->output('laporan ltpp'.$date.'.pdf','I');
    }  
}
?>