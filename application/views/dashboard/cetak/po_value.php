<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');

//pilihan export
if ($export == 'excel'){
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=laporan po value.xls");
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
                        <td align=left size=8 border=0>'.$judul.'</td>
                    <tr>
                </table>';


    $p->setHeader($txt);
    $p->setFooter('');   
    $p->SetMargins(2,10,2,30);
    $p->AddPage('L');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');
    $p->setType('das_rpt6.2');
}
//set table heading
$html = '
    <table width="100%">
        <tr repeat>
            <td border=0 valign=middle align=center '.$size.'></td>
            <td border=0 valign=middle align=center height=10 colspan=12 '.$size.'>'.$tahun.'</td>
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
$count_row_reg = 0;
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
$tokesreg_tipe1 = 0;
$tokesreg_tipe2 = 0;
$tokesreg_all = 0;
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
        $count_row_reg += 1;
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
        
        $html .= '<tr>
                    <td border=0 valign=middle '.$size.' style=bold>'.$nama_reg.'</td>
                    <td border=0 valign=middle align=center colspan=12 '.$size.' width=18></td>
                  </tr>';
      
        $count_row_tipe1 = 0;
        $count_row_tipe2 = 0;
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
        $total_tipe1 = 0;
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
        $total_tipe2 = 0;

        $tokestot = 0;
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
                $tokes = 0;
                foreach ($result->result() as $row3) {
                    $d = $row3->regional;
                    $e = $row3->kode_pt;
                    $nama_tipe = '';  
                    if($a == $d && $c == $e) {
                        if($row3->is_ho == 'f') {
                            $nama_tipe = "PO Site";
                            $count_row_tipe1 += 1;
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
                        } else {
                            $nama_tipe = "PO Ho";
                            $count_row_tipe2 += 1;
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
                        $tokes = $row3->januari+$row3->februari+$row3->maret+$row3->april+$row3->mei+$row3->juni+$row3->juli+$row3->agustus+$row3->september+$row3->oktober+$row3->november+$row3->desember;
                        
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
                                <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($tokes,'0',',','.').'</td>
                              </tr>';
                                      
                    }
                }
                    $tokestot = $total_jan+$total_feb+$total_mar+$total_apr+$total_mei+$total_jun+$total_jul+$total_ags+$total_sep+$total_okt+$total_nov+$total_des;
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
                                    <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($tokestot,'0',',','.').'</td>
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
        $total_tipe1 = $sum_val_tipe1_jan+$sum_val_tipe1_feb+$sum_val_tipe1_mar+$sum_val_tipe1_apr+$sum_val_tipe1_mei+$sum_val_tipe1_jun+$sum_val_tipe1_jul+$sum_val_tipe1_ags+$sum_val_tipe1_sep+$sum_val_tipe1_okt+$sum_val_tipe1_nov+$sum_val_tipe1_des;
        $total_tipe2 = $sum_val_tipe2_jan+$sum_val_tipe2_feb+$sum_val_tipe2_mar+$sum_val_tipe2_apr+$sum_val_tipe2_mei+$sum_val_tipe2_jun+$sum_val_tipe2_jul+$sum_val_tipe2_ags+$sum_val_tipe2_sep+$sum_val_tipe2_okt+$sum_val_tipe2_nov+$sum_val_tipe2_des;          
        $html .= '<tr>
                    <td border=0 valign=middle '.$size.'>PO Site</td>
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
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($total_tipe1,'0',',','.').'</td>
                  </tr>
                  <tr>
                    <td border=0 valign=middle '.$size.'>PO Ho</td>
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
                    <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($total_tipe2,'0',',','.').'</td>
                  </tr>';
                  $total_avg_jan = $sum_val_tipe1_jan + $sum_val_tipe2_jan + $sum_val_tipe3_jan + $sum_val_tipe4_jan;
                  $total_avg_feb = $sum_val_tipe1_feb + $sum_val_tipe2_feb + $sum_val_tipe3_feb + $sum_val_tipe4_feb;
                  $total_avg_mar = $sum_val_tipe1_mar + $sum_val_tipe2_mar + $sum_val_tipe3_mar + $sum_val_tipe4_mar;
                  $total_avg_apr = $sum_val_tipe1_apr + $sum_val_tipe2_apr + $sum_val_tipe3_apr + $sum_val_tipe4_apr;
                  $total_avg_mei = $sum_val_tipe1_mei + $sum_val_tipe2_mei + $sum_val_tipe3_mei + $sum_val_tipe4_mei;
                  $total_avg_jun = $sum_val_tipe1_jun + $sum_val_tipe2_jun + $sum_val_tipe3_jun + $sum_val_tipe4_jun;
                  $total_avg_jul = $sum_val_tipe1_jul + $sum_val_tipe2_jul + $sum_val_tipe3_jul + $sum_val_tipe4_jul;
                  $total_avg_ags = $sum_val_tipe1_ags + $sum_val_tipe2_ags + $sum_val_tipe3_ags + $sum_val_tipe4_ags;
                  $total_avg_sep = $sum_val_tipe1_sep + $sum_val_tipe2_sep + $sum_val_tipe3_sep + $sum_val_tipe4_sep;
                  $total_avg_okt = $sum_val_tipe1_okt + $sum_val_tipe2_okt + $sum_val_tipe3_okt + $sum_val_tipe4_okt;
                  $total_avg_nov = $sum_val_tipe1_nov + $sum_val_tipe2_nov + $sum_val_tipe3_nov + $sum_val_tipe4_nov;
                  $total_avg_des = $sum_val_tipe1_des + $sum_val_tipe2_des + $sum_val_tipe3_des + $sum_val_tipe4_des;
                  $tokes_regional = $total_avg_jan+$total_avg_feb+$total_avg_mar+$total_avg_apr+$total_avg_mei+$total_avg_jun+$total_avg_jul+$total_avg_ags+$total_avg_sep+$total_avg_okt+$total_avg_nov+$total_avg_des;
          $html .= '<tr>
                        <td border=0 valign=middle '.$size.' style=bold>Total</td>
                        <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($total_avg_jan,'0',',','.').'</td>
                        <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($total_avg_feb,'0',',','.').'</td>
                        <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($total_avg_mar,'0',',','.').'</td>
                        <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($total_avg_apr,'0',',','.').'</td>
                        <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($total_avg_mei,'0',',','.').'</td>
                        <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($total_avg_jun,'0',',','.').'</td>
                        <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($total_avg_jul,'0',',','.').'</td>
                        <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($total_avg_ags,'0',',','.').'</td>
                        <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($total_avg_sep,'0',',','.').'</td>
                        <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($total_avg_okt,'0',',','.').'</td>
                        <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($total_avg_nov,'0',',','.').'</td>
                        <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($total_avg_des,'0',',','.').'</td>
                        <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($tokes_regional,'0',',','.').'</td>
                      </tr>
                      <tr>
                        <td border=0 colspan=13 height=3></td>
                      </tr>';                     
}
$tot_reg_avg_jan = $sum_tipe1_jan + $sum_tipe2_jan + $sum_tipe3_jan + $sum_tipe4_jan;
$tot_reg_avg_feb = $sum_tipe1_feb + $sum_tipe2_feb + $sum_tipe3_feb + $sum_tipe4_feb;
$tot_reg_avg_mar = $sum_tipe1_mar + $sum_tipe2_mar + $sum_tipe3_mar + $sum_tipe4_mar;
$tot_reg_avg_apr = $sum_tipe1_apr + $sum_tipe2_apr + $sum_tipe3_apr + $sum_tipe4_apr;
$tot_reg_avg_mei = $sum_tipe1_mei + $sum_tipe2_mei + $sum_tipe3_mei + $sum_tipe4_mei;
$tot_reg_avg_jun = $sum_tipe1_jun + $sum_tipe2_jun + $sum_tipe3_jun + $sum_tipe4_jun;
$tot_reg_avg_jul = $sum_tipe1_jul + $sum_tipe2_jul + $sum_tipe3_jul + $sum_tipe4_jul;
$tot_reg_avg_ags = $sum_tipe1_ags + $sum_tipe2_ags + $sum_tipe3_ags + $sum_tipe4_ags;
$tot_reg_avg_sep = $sum_tipe1_sep + $sum_tipe2_sep + $sum_tipe3_sep + $sum_tipe4_sep;
$tot_reg_avg_okt = $sum_tipe1_okt + $sum_tipe2_okt + $sum_tipe3_okt + $sum_tipe4_okt;
$tot_reg_avg_nov = $sum_tipe1_nov + $sum_tipe2_nov + $sum_tipe3_nov + $sum_tipe4_nov;
$tot_reg_avg_des = $sum_tipe1_des + $sum_tipe2_des + $sum_tipe3_des + $sum_tipe4_des;
$html .= '<tr>
            <td border=0 valign=middle '.$size.' colspan=2 style=bold>TOTAL REG I + II + PKS + HO</td>
            <td border=0 valign=middle align=center colspan=11 '.$size.' width=20></td>
          </tr>';
$tokesreg_tipe1 = $sum_tipe1_jan+$sum_tipe1_feb+$sum_tipe1_mar+$sum_tipe1_apr+$sum_tipe1_mei+$sum_tipe1_jun+$sum_tipe1_jul+$sum_tipe1_ags+$sum_tipe1_sep+$sum_tipe1_okt+$sum_tipe1_nov+$sum_tipe1_des;
$tokesreg_tipe2 = $sum_tipe2_jan+$sum_tipe2_feb+$sum_tipe2_mar+$sum_tipe2_apr+$sum_tipe2_mei+$sum_tipe2_jun+$sum_tipe2_jul+$sum_tipe2_ags+$sum_tipe2_sep+$sum_tipe2_okt+$sum_tipe2_nov+$sum_tipe2_des;
$tokesreg_all = $tot_reg_avg_jan+$tot_reg_avg_feb+$tot_reg_avg_mar+$tot_reg_avg_apr+$tot_reg_avg_mei+$tot_reg_avg_jun+$tot_reg_avg_jul+$tot_reg_avg_ags+$tot_reg_avg_sep+$tot_reg_avg_okt+$tot_reg_avg_nov+$tot_reg_avg_des;
$html .= '<tr>
            <td border=0 valign=middle '.$size.'>PO Site</td>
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
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($tokesreg_tipe1,'0',',','.').'</td>
          </tr>
          <tr>
            <td border=0 valign=middle '.$size.'>PO HO</td>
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
            <td border=0 valign=middle align=right '.$size.' width=18>'.number_format($tokesreg_tipe2,'0',',','.').'</td>
          </tr>';
$html .= '<tr>
            <td border=0 valign=middle '.$size.' style=bold>Total</td>
            <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($tot_reg_avg_jan,'0',',','.').'</td>
            <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($tot_reg_avg_feb,'0',',','.').'</td>
            <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($tot_reg_avg_mar,'0',',','.').'</td>
            <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($tot_reg_avg_apr,'0',',','.').'</td>
            <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($tot_reg_avg_mei,'0',',','.').'</td>
            <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($tot_reg_avg_jun,'0',',','.').'</td>
            <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($tot_reg_avg_jul,'0',',','.').'</td>
            <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($tot_reg_avg_ags,'0',',','.').'</td>
            <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($tot_reg_avg_sep,'0',',','.').'</td>
            <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($tot_reg_avg_okt,'0',',','.').'</td>
            <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($tot_reg_avg_nov,'0',',','.').'</td>
            <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($tot_reg_avg_des,'0',',','.').'</td>
            <td border=1000 style=bold valign=middle align=right '.$size.' width=18>'.number_format($tokesreg_all,'0',',','.').'</td>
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