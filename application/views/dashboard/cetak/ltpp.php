<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');

//pilihan export
if ($export == 'excel'){
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=laporan ltpp.xls");
}else{
    $this->load->library('fpdf');
    ##INIT PARAM
    global $txt;
    $print ="";
    ##PARAM VALIDATION

    $p = new PDF();
    $txt = '<table width="100%" align=center>
                    <tr>
                        <td align=center size=10 border=0></td>
                    <tr>
                    <tr><td>&nbsp;</td></tr>
                    <tr>
                        <td align=left size=11 border=0>'.$judul.'</td>
                    <tr>
                </table>';


    $p->setHeader($txt);
    $p->setFooter('');   
    $p->SetMargins(5,5,5,25);
    $p->AddPage('L');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');
    $p->setType('das_rpt6.1');
}
//set table heading
$html = '
    <table width="100%">
        <tr repeat>
            <td border=0 valign=middle align=center size=8></td>
            <td border=0 valign=middle align=center colspan=12 size=8>'.$tahun.'</td>
        </tr>                           
        <tr repeat>
            <td border=0 valign=middle align=center size=8></td>
            <td border=0 valign=middle align=center size=8 width=18>Jan</td>
            <td border=0 valign=middle align=center size=8 width=18>Feb</td>
            <td border=0 valign=middle align=center size=8 width=18>Mar</td>
            <td border=0 valign=middle align=center size=8 width=18>Apr</td>
            <td border=0 valign=middle align=center size=8 width=18>Mei</td>
            <td border=0 valign=middle align=center size=8 width=18>Jun</td>
            <td border=0 valign=middle align=center size=8 width=18>Jul</td>
            <td border=0 valign=middle align=center size=8 width=18>Ags</td>
            <td border=0 valign=middle align=center size=8 width=18>Sep</td>
            <td border=0 valign=middle align=center size=8 width=18>Okt</td>
            <td border=0 valign=middle align=center size=8 width=18>Nop</td>
            <td border=0 valign=middle align=center size=8 width=18>Des</td>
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
foreach ($data_regional->result() as $row1) {
        $a = $row1->regional;
        $nama_reg = '';
        if($a == 1) {
            $nama_reg = 'REGIONAL I';
        } else if ($a==2) {
            $nama_reg = 'REGIONAL II';
        } else if ($a==98) {
            $nama_reg = 'PABRIK KELAPA SAWIT';
        } else if($a==99) {
            $nama_reg = 'HO';
        }
        $count_row_reg += 1;
        $sum_tipe1_jan += round($sum_val_tipe1_jan/$count_row_tipe1);
        $sum_tipe1_feb += round($sum_val_tipe1_feb/$count_row_tipe1);
        $sum_tipe1_mar += round($sum_val_tipe1_mar/$count_row_tipe1);
        $sum_tipe1_apr += round($sum_val_tipe1_apr/$count_row_tipe1);
        $sum_tipe1_mei += round($sum_val_tipe1_mei/$count_row_tipe1);
        $sum_tipe1_jun += round($sum_val_tipe1_jun/$count_row_tipe1);
        $sum_tipe1_jul += round($sum_val_tipe1_jul/$count_row_tipe1);
        $sum_tipe1_ags += round($sum_val_tipe1_ags/$count_row_tipe1);
        $sum_tipe1_sep += round($sum_val_tipe1_sep/$count_row_tipe1);
        $sum_tipe1_okt += round($sum_val_tipe1_okt/$count_row_tipe1);
        $sum_tipe1_nov += round($sum_val_tipe1_nov/$count_row_tipe1);
        $sum_tipe1_des += round($sum_val_tipe1_des/$count_row_tipe1);
        $sum_tipe2_jan += round($sum_val_tipe2_jan/$count_row_tipe2);
        $sum_tipe2_feb += round($sum_val_tipe2_feb/$count_row_tipe2);
        $sum_tipe2_mar += round($sum_val_tipe2_mar/$count_row_tipe2);
        $sum_tipe2_apr += round($sum_val_tipe2_apr/$count_row_tipe2);
        $sum_tipe2_mei += round($sum_val_tipe2_mei/$count_row_tipe2);
        $sum_tipe2_jun += round($sum_val_tipe2_jun/$count_row_tipe2);
        $sum_tipe2_jul += round($sum_val_tipe2_jul/$count_row_tipe2);
        $sum_tipe2_ags += round($sum_val_tipe2_ags/$count_row_tipe2);
        $sum_tipe2_sep += round($sum_val_tipe2_sep/$count_row_tipe2);
        $sum_tipe2_okt += round($sum_val_tipe2_okt/$count_row_tipe2);
        $sum_tipe2_nov += round($sum_val_tipe2_nov/$count_row_tipe2);
        $sum_tipe2_des += round($sum_val_tipe2_des/$count_row_tipe2);
        $sum_tipe3_jan += round($sum_val_tipe3_jan/$count_row_tipe3);
        $sum_tipe3_feb += round($sum_val_tipe3_feb/$count_row_tipe3);
        $sum_tipe3_mar += round($sum_val_tipe3_mar/$count_row_tipe3);
        $sum_tipe3_apr += round($sum_val_tipe3_apr/$count_row_tipe3);
        $sum_tipe3_mei += round($sum_val_tipe3_mei/$count_row_tipe3);
        $sum_tipe3_jun += round($sum_val_tipe3_jun/$count_row_tipe3);
        $sum_tipe3_jul += round($sum_val_tipe3_jul/$count_row_tipe3);
        $sum_tipe3_ags += round($sum_val_tipe3_ags/$count_row_tipe3);
        $sum_tipe3_sep += round($sum_val_tipe3_sep/$count_row_tipe3);
        $sum_tipe3_okt += round($sum_val_tipe3_okt/$count_row_tipe3);
        $sum_tipe3_nov += round($sum_val_tipe3_nov/$count_row_tipe3);
        $sum_tipe3_des += round($sum_val_tipe3_des/$count_row_tipe3);
        $sum_tipe4_jan += round($sum_val_tipe4_jan/$count_row_tipe4);
        $sum_tipe4_feb += round($sum_val_tipe4_feb/$count_row_tipe4);
        $sum_tipe4_mar += round($sum_val_tipe4_mar/$count_row_tipe4);
        $sum_tipe4_apr += round($sum_val_tipe4_apr/$count_row_tipe4);
        $sum_tipe4_mei += round($sum_val_tipe4_mei/$count_row_tipe4);
        $sum_tipe4_jun += round($sum_val_tipe4_jun/$count_row_tipe4);
        $sum_tipe4_jul += round($sum_val_tipe4_jul/$count_row_tipe4);
        $sum_tipe4_ags += round($sum_val_tipe4_ags/$count_row_tipe4);
        $sum_tipe4_sep += round($sum_val_tipe4_sep/$count_row_tipe4);
        $sum_tipe4_okt += round($sum_val_tipe4_okt/$count_row_tipe4);
        $sum_tipe4_nov += round($sum_val_tipe4_nov/$count_row_tipe4);
        $sum_tipe4_des += round($sum_val_tipe4_des/$count_row_tipe4);
        $html .= '<tr>
                    <td border=0 valign=middle size=8 style=bold>'.$nama_reg.'</td>
                    <td border=0 valign=middle align=center colspan=12 size=8 width=18></td>
                  </tr>';
      
         $count_row_tipe1 = 0;
                $count_row_tipe2 = 0;
                $count_row_tipe3 = 0;
                $count_row_tipe4 = 0;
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
        foreach ($data_pt->result() as $row2) {
            $b = $row2->regional;
            $c = $row2->kode_pt;
            if($a == $b) {
                $html .= '<tr>
                            <td border=0 valign=middle size=7 colspan=2 style=bold>'.$row2->nama_pt.'</td>
                            <td border=0 valign=middle align=center colspan=11 size=8 width=18></td>
                          </tr>';

                $total_jan = 0;$total_feb = 0;$total_mar = 0;$total_apr = 0;$total_mei = 0;$total_jun = 0;
                $total_jul = 0;$total_ags = 0;$total_sep = 0;$total_okt = 0;$total_nov = 0;$total_des = 0;
               
                foreach ($result->result() as $row3) {
                    $d = $row3->regional;
                    $e = $row3->kode_pt;
                    $nama_tipe = '';    
                    if($a == $d && $c == $e) {
                        if($row3->_tipe == '1') {
                            $nama_tipe = "PPB Site - Received HO";
                            $count_row_tipe1 += 1;
                            $sum_val_tipe1_jan += round($row3->jan_day/$row3->januari);
                            $sum_val_tipe1_feb += round($row3->feb_day/$row3->februari);
                            $sum_val_tipe1_mar += round($row3->mar_day/$row3->maret);
                            $sum_val_tipe1_apr += round($row3->apr_day/$row3->april);
                            $sum_val_tipe1_mei += round($row3->mei_day/$row3->mei);
                            $sum_val_tipe1_jun += round($row3->jun_day/$row3->juni);
                            $sum_val_tipe1_jul += round($row3->jul_day/$row3->juli);
                            $sum_val_tipe1_ags += round($row3->ags_day/$row3->agustus);
                            $sum_val_tipe1_sep += round($row3->sep_day/$row3->september);
                            $sum_val_tipe1_okt += round($row3->okt_day/$row3->oktober);
                            $sum_val_tipe1_nov += round($row3->nov_day/$row3->november);
                            $sum_val_tipe1_des += round($row3->des_day/$row3->desember);
                        } else if($row3->_tipe == '2') {
                            $nama_tipe = "PPB - PO";
                            $count_row_tipe2 += 1;
                            $sum_val_tipe2_jan += round($row3->jan_day/$row3->januari);
                            $sum_val_tipe2_feb += round($row3->feb_day/$row3->februari);
                            $sum_val_tipe2_mar += round($row3->mar_day/$row3->maret);
                            $sum_val_tipe2_apr += round($row3->apr_day/$row3->april);
                            $sum_val_tipe2_mei += round($row3->mei_day/$row3->mei);
                            $sum_val_tipe2_jun += round($row3->jun_day/$row3->juni);
                            $sum_val_tipe2_jul += round($row3->jul_day/$row3->juli);
                            $sum_val_tipe2_ags += round($row3->ags_day/$row3->agustus);
                            $sum_val_tipe2_sep += round($row3->sep_day/$row3->september);
                            $sum_val_tipe2_okt += round($row3->okt_day/$row3->oktober);
                            $sum_val_tipe2_nov += round($row3->nov_day/$row3->november);
                            $sum_val_tipe2_des += round($row3->des_day/$row3->desember);
                        } else if($row3->_tipe == '3') {
                            $nama_tipe = "PO - TTG";
                            $count_row_tipe3 += 1;
                            $sum_val_tipe3_jan += round($row3->jan_day/$row3->januari);
                            $sum_val_tipe3_feb += round($row3->feb_day/$row3->februari);
                            $sum_val_tipe3_mar += round($row3->mar_day/$row3->maret);
                            $sum_val_tipe3_apr += round($row3->apr_day/$row3->april);
                            $sum_val_tipe3_mei += round($row3->mei_day/$row3->mei);
                            $sum_val_tipe3_jun += round($row3->jun_day/$row3->juni);
                            $sum_val_tipe3_jul += round($row3->jul_day/$row3->juli);
                            $sum_val_tipe3_ags += round($row3->ags_day/$row3->agustus);
                            $sum_val_tipe3_sep += round($row3->sep_day/$row3->september);
                            $sum_val_tipe3_okt += round($row3->okt_day/$row3->oktober);
                            $sum_val_tipe3_nov += round($row3->nov_day/$row3->november);
                            $sum_val_tipe3_des += round($row3->des_day/$row3->desember);
                        } else if($row3->_tipe == '4') {
                            $nama_tipe = "TTG - Bayar";
                            $count_row_tipe4 += 1;
                            $sum_val_tipe4_jan += round($row3->jan_day/$row3->januari);
                            $sum_val_tipe4_feb += round($row3->feb_day/$row3->februari);
                            $sum_val_tipe4_mar += round($row3->mar_day/$row3->maret);
                            $sum_val_tipe4_apr += round($row3->apr_day/$row3->april);
                            $sum_val_tipe4_mei += round($row3->mei_day/$row3->mei);
                            $sum_val_tipe4_jun += round($row3->jun_day/$row3->juni);
                            $sum_val_tipe4_jul += round($row3->jul_day/$row3->juli);
                            $sum_val_tipe4_ags += round($row3->ags_day/$row3->agustus);
                            $sum_val_tipe4_sep += round($row3->sep_day/$row3->september);
                            $sum_val_tipe4_okt += round($row3->okt_day/$row3->oktober);
                            $sum_val_tipe4_nov += round($row3->nov_day/$row3->november);
                            $sum_val_tipe4_des += round($row3->des_day/$row3->desember);
                        } 

                        $total_jan += round($row3->jan_day/$row3->januari);
                        $total_feb += round($row3->feb_day/$row3->februari);
                        $total_mar += round($row3->mar_day/$row3->maret);
                        $total_apr += round($row3->apr_day/$row3->april);
                        $total_mei += round($row3->mei_day/$row3->mei);
                        $total_jun += round($row3->jun_day/$row3->juni);
                        $total_jul += round($row3->jul_day/$row3->juli);
                        $total_ags += round($row3->ags_day/$row3->agustus);
                        $total_sep += round($row3->sep_day/$row3->september);
                        $total_okt += round($row3->okt_day/$row3->oktober);
                        $total_nov += round($row3->nov_day/$row3->november);
                        $total_des += round($row3->des_day/$row3->desember);

                        $html .= '<tr>
                                    <td border=0 valign=middle size=8>'.$nama_tipe.'</td>
                                    <td border=0 valign=middle align=center size=8 width=18>'.round($row3->jan_day/$row3->januari).'</td>
                                    <td border=0 valign=middle align=center size=8 width=18>'.round($row3->feb_day/$row3->februari).'</td>
                                    <td border=0 valign=middle align=center size=8 width=18>'.round($row3->mar_day/$row3->maret).'</td>
                                    <td border=0 valign=middle align=center size=8 width=18>'.round($row3->apr_day/$row3->april).'</td>
                                    <td border=0 valign=middle align=center size=8 width=18>'.round($row3->mei_day/$row3->mei).'</td>
                                    <td border=0 valign=middle align=center size=8 width=18>'.round($row3->jun_day/$row3->juni).'</td>
                                    <td border=0 valign=middle align=center size=8 width=18>'.round($row3->jul_day/$row3->juli).'</td>
                                    <td border=0 valign=middle align=center size=8 width=18>'.round($row3->ags_day/$row3->agustus).'</td>
                                    <td border=0 valign=middle align=center size=8 width=18>'.round($row3->sep_day/$row3->september).'</td>
                                    <td border=0 valign=middle align=center size=8 width=18>'.round($row3->okt_day/$row3->oktober).'</td>
                                    <td border=0 valign=middle align=center size=8 width=18>'.round($row3->nov_day/$row3->november).'</td>
                                    <td border=0 valign=middle align=center size=8 width=18>'.round($row3->des_day/$row3->desember).'</td>
                                  </tr>';               
                    }
                }

                        $html .= '<tr>
                                    <td border=0 valign=middle size=8 style=bold>Total</td>
                                    <td border=1000 style=bold valign=middle align=center size=8 width=18>'.$total_jan.'</td>
                                    <td border=1000 style=bold valign=middle align=center size=8 width=18>'.$total_feb.'</td>
                                    <td border=1000 style=bold valign=middle align=center size=8 width=18>'.$total_mar.'</td>
                                    <td border=1000 style=bold valign=middle align=center size=8 width=18>'.$total_apr.'</td>
                                    <td border=1000 style=bold valign=middle align=center size=8 width=18>'.$total_mei.'</td>
                                    <td border=1000 style=bold valign=middle align=center size=8 width=18>'.$total_jun.'</td>
                                    <td border=1000 style=bold valign=middle align=center size=8 width=18>'.$total_jul.'</td>
                                    <td border=1000 style=bold valign=middle align=center size=8 width=18>'.$total_ags.'</td>
                                    <td border=1000 style=bold valign=middle align=center size=8 width=18>'.$total_sep.'</td>
                                    <td border=1000 style=bold valign=middle align=center size=8 width=18>'.$total_okt.'</td>
                                    <td border=1000 style=bold valign=middle align=center size=8 width=18>'.$total_nov.'</td>
                                    <td border=1000 style=bold valign=middle align=center size=8 width=18>'.$total_des.'</td>
                                  </tr>
                                  <tr>
                                    <td border=0 colspan=13 height=5></td>
                                  </tr>';
            } 
        }    
        $html .= '<tr>
                    <td border=0 valign=middle size=8 colspan=2 style=bold>AVERAGE '.$nama_reg.'</td>
                    <td border=0 valign=middle align=center colspan=11 size=8 width=18></td>
                  </tr>';
        $html .= '<tr>
                    <td border=0 valign=middle size=8>PPB Site - Received HO</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe1_jan/$count_row_tipe1).'</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe1_feb/$count_row_tipe1).'</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe1_mar/$count_row_tipe1).'</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe1_apr/$count_row_tipe1).'</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe1_mei/$count_row_tipe1).'</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe1_jun/$count_row_tipe1).'</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe1_jul/$count_row_tipe1).'</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe1_ags/$count_row_tipe1).'</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe1_sep/$count_row_tipe1).'</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe1_okt/$count_row_tipe1).'</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe1_nov/$count_row_tipe1).'</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe1_des/$count_row_tipe1).'</td>
                  </tr>
                  <tr>
                    <td border=0 valign=middle size=8>PPB - PO</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe2_jan/$count_row_tipe2).'</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe2_feb/$count_row_tipe2).'</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe2_mar/$count_row_tipe2).'</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe2_apr/$count_row_tipe2).'</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe2_mei/$count_row_tipe2).'</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe2_jun/$count_row_tipe2).'</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe2_jul/$count_row_tipe2).'</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe2_ags/$count_row_tipe2).'</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe2_sep/$count_row_tipe2).'</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe2_okt/$count_row_tipe2).'</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe2_nov/$count_row_tipe2).'</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe2_des/$count_row_tipe2).'</td>
                  </tr>
                  <tr>
                    <td border=0 valign=middle size=8>PO - TTG</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe3_jan/$count_row_tipe3).'</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe3_feb/$count_row_tipe3).'</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe3_mar/$count_row_tipe3).'</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe3_apr/$count_row_tipe3).'</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe3_mei/$count_row_tipe3).'</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe3_jun/$count_row_tipe3).'</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe3_jul/$count_row_tipe3).'</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe3_ags/$count_row_tipe3).'</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe3_sep/$count_row_tipe3).'</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe3_okt/$count_row_tipe3).'</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe3_nov/$count_row_tipe3).'</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe3_des/$count_row_tipe3).'</td>
                  </tr>
                  <tr>
                    <td border=0 valign=middle size=8>TTG - Bayar</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe4_jan/$count_row_tipe4).'</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe4_feb/$count_row_tipe4).'</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe4_mar/$count_row_tipe4).'</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe4_apr/$count_row_tipe4).'</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe4_mei/$count_row_tipe4).'</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe4_jun/$count_row_tipe4).'</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe4_jul/$count_row_tipe4).'</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe4_ags/$count_row_tipe4).'</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe4_sep/$count_row_tipe4).'</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe4_okt/$count_row_tipe4).'</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe4_nov/$count_row_tipe4).'</td>
                    <td border=0 valign=middle align=center size=8 width=18>'.round($sum_val_tipe4_des/$count_row_tipe4).'</td>
                  </tr>';
                  $total_avg_jan = (round($sum_val_tipe1_jan/$count_row_tipe1)) + (round($sum_val_tipe2_jan/$count_row_tipe2)) + (round($sum_val_tipe3_jan/$count_row_tipe3)) + (round($sum_val_tipe4_jan/$count_row_tipe4));
                  $total_avg_feb = (round($sum_val_tipe1_feb/$count_row_tipe1)) + (round($sum_val_tipe2_feb/$count_row_tipe2)) + (round($sum_val_tipe3_feb/$count_row_tipe3)) + (round($sum_val_tipe4_feb/$count_row_tipe4));
                  $total_avg_mar = (round($sum_val_tipe1_mar/$count_row_tipe1)) + (round($sum_val_tipe2_mar/$count_row_tipe2)) + (round($sum_val_tipe3_mar/$count_row_tipe3)) + (round($sum_val_tipe4_mar/$count_row_tipe4));
                  $total_avg_apr = (round($sum_val_tipe1_apr/$count_row_tipe1)) + (round($sum_val_tipe2_apr/$count_row_tipe2)) + (round($sum_val_tipe3_apr/$count_row_tipe3)) + (round($sum_val_tipe4_apr/$count_row_tipe4));
                  $total_avg_mei = (round($sum_val_tipe1_mei/$count_row_tipe1)) + (round($sum_val_tipe2_mei/$count_row_tipe2)) + (round($sum_val_tipe3_mei/$count_row_tipe3)) + (round($sum_val_tipe4_mei/$count_row_tipe4));
                  $total_avg_jun = (round($sum_val_tipe1_jun/$count_row_tipe1)) + (round($sum_val_tipe2_jun/$count_row_tipe2)) + (round($sum_val_tipe3_jun/$count_row_tipe3)) + (round($sum_val_tipe4_jun/$count_row_tipe4));
                  $total_avg_jul = (round($sum_val_tipe1_jul/$count_row_tipe1)) + (round($sum_val_tipe2_jul/$count_row_tipe2)) + (round($sum_val_tipe3_jul/$count_row_tipe3)) + (round($sum_val_tipe4_jul/$count_row_tipe4));
                  $total_avg_ags = (round($sum_val_tipe1_ags/$count_row_tipe1)) + (round($sum_val_tipe2_ags/$count_row_tipe2)) + (round($sum_val_tipe3_ags/$count_row_tipe3)) + (round($sum_val_tipe4_ags/$count_row_tipe4));
                  $total_avg_sep = (round($sum_val_tipe1_sep/$count_row_tipe1)) + (round($sum_val_tipe2_sep/$count_row_tipe2)) + (round($sum_val_tipe3_sep/$count_row_tipe3)) + (round($sum_val_tipe4_sep/$count_row_tipe4));
                  $total_avg_okt = (round($sum_val_tipe1_okt/$count_row_tipe1)) + (round($sum_val_tipe2_okt/$count_row_tipe2)) + (round($sum_val_tipe3_okt/$count_row_tipe3)) + (round($sum_val_tipe4_okt/$count_row_tipe4));
                  $total_avg_nov = (round($sum_val_tipe1_nov/$count_row_tipe1)) + (round($sum_val_tipe2_nov/$count_row_tipe2)) + (round($sum_val_tipe3_nov/$count_row_tipe3)) + (round($sum_val_tipe4_nov/$count_row_tipe4));
                  $total_avg_des = (round($sum_val_tipe1_des/$count_row_tipe1)) + (round($sum_val_tipe2_des/$count_row_tipe2)) + (round($sum_val_tipe3_des/$count_row_tipe3)) + (round($sum_val_tipe4_des/$count_row_tipe4));
          $html .= '<tr>
                        <td border=0 valign=middle size=8 style=bold>Total</td>
                        <td border=1000 style=bold valign=middle align=center size=8 width=18>'.$total_avg_jan.'</td>
                        <td border=1000 style=bold valign=middle align=center size=8 width=18>'.$total_avg_feb.'</td>
                        <td border=1000 style=bold valign=middle align=center size=8 width=18>'.$total_avg_mar.'</td>
                        <td border=1000 style=bold valign=middle align=center size=8 width=18>'.$total_avg_apr.'</td>
                        <td border=1000 style=bold valign=middle align=center size=8 width=18>'.$total_avg_mei.'</td>
                        <td border=1000 style=bold valign=middle align=center size=8 width=18>'.$total_avg_jun.'</td>
                        <td border=1000 style=bold valign=middle align=center size=8 width=18>'.$total_avg_jul.'</td>
                        <td border=1000 style=bold valign=middle align=center size=8 width=18>'.$total_avg_ags.'</td>
                        <td border=1000 style=bold valign=middle align=center size=8 width=18>'.$total_avg_sep.'</td>
                        <td border=1000 style=bold valign=middle align=center size=8 width=18>'.$total_avg_okt.'</td>
                        <td border=1000 style=bold valign=middle align=center size=8 width=18>'.$total_avg_nov.'</td>
                        <td border=1000 style=bold valign=middle align=center size=8 width=18>'.$total_avg_des.'</td>
                      </tr>
                      <tr>
                        <td border=0 colspan=13 height=5></td>
                      </tr>';                     
}
$tot_reg_avg_jan = (round($sum_tipe1_jan/$count_row_reg)) + (round($sum_tipe2_jan/$count_row_reg)) + (round($sum_tipe3_jan/$count_row_reg)) + (round($sum_tipe4_jan/$count_row_reg));
$tot_reg_avg_feb = (round($sum_tipe1_feb/$count_row_reg)) + (round($sum_tipe2_feb/$count_row_reg)) + (round($sum_tipe3_feb/$count_row_reg)) + (round($sum_tipe4_feb/$count_row_reg));
$tot_reg_avg_mar = (round($sum_tipe1_mar/$count_row_reg)) + (round($sum_tipe2_mar/$count_row_reg)) + (round($sum_tipe3_mar/$count_row_reg)) + (round($sum_tipe4_mar/$count_row_reg));
$tot_reg_avg_apr = (round($sum_tipe1_apr/$count_row_reg)) + (round($sum_tipe2_apr/$count_row_reg)) + (round($sum_tipe3_apr/$count_row_reg)) + (round($sum_tipe4_apr/$count_row_reg));
$tot_reg_avg_mei = (round($sum_tipe1_mei/$count_row_reg)) + (round($sum_tipe2_mei/$count_row_reg)) + (round($sum_tipe3_mei/$count_row_reg)) + (round($sum_tipe4_mei/$count_row_reg));
$tot_reg_avg_jun = (round($sum_tipe1_jun/$count_row_reg)) + (round($sum_tipe2_jun/$count_row_reg)) + (round($sum_tipe3_jun/$count_row_reg)) + (round($sum_tipe4_jun/$count_row_reg));
$tot_reg_avg_jul = (round($sum_tipe1_jul/$count_row_reg)) + (round($sum_tipe2_jul/$count_row_reg)) + (round($sum_tipe3_jul/$count_row_reg)) + (round($sum_tipe4_jul/$count_row_reg));
$tot_reg_avg_ags = (round($sum_tipe1_ags/$count_row_reg)) + (round($sum_tipe2_ags/$count_row_reg)) + (round($sum_tipe3_ags/$count_row_reg)) + (round($sum_tipe4_ags/$count_row_reg));
$tot_reg_avg_sep = (round($sum_tipe1_sep/$count_row_reg)) + (round($sum_tipe2_sep/$count_row_reg)) + (round($sum_tipe3_sep/$count_row_reg)) + (round($sum_tipe4_sep/$count_row_reg));
$tot_reg_avg_okt = (round($sum_tipe1_okt/$count_row_reg)) + (round($sum_tipe2_okt/$count_row_reg)) + (round($sum_tipe3_okt/$count_row_reg)) + (round($sum_tipe4_okt/$count_row_reg));
$tot_reg_avg_nov = (round($sum_tipe1_nov/$count_row_reg)) + (round($sum_tipe2_nov/$count_row_reg)) + (round($sum_tipe3_nov/$count_row_reg)) + (round($sum_tipe4_nov/$count_row_reg));
$tot_reg_avg_des = (round($sum_tipe1_des/$count_row_reg)) + (round($sum_tipe2_des/$count_row_reg)) + (round($sum_tipe3_des/$count_row_reg)) + (round($sum_tipe4_des/$count_row_reg));
$html .= '<tr>
            <td border=0 valign=middle size=8 colspan=2 style=bold>AVG REG I + II + Pabrik Kelapa Sawit + HO</td>
            <td border=0 valign=middle align=center colspan=11 size=8 width=18></td>
          </tr>';
$html .= '<tr>
            <td border=0 valign=middle size=8>PPB Site - Received HO</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe1_jan/$count_row_reg).'</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe1_feb/$count_row_reg).'</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe1_mar/$count_row_reg).'</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe1_apr/$count_row_reg).'</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe1_mei/$count_row_reg).'</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe1_jun/$count_row_reg).'</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe1_jul/$count_row_reg).'</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe1_ags/$count_row_reg).'</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe1_sep/$count_row_reg).'</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe1_okt/$count_row_reg).'</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe1_nov/$count_row_reg).'</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe1_des/$count_row_reg).'</td>
          </tr>
          <tr>
            <td border=0 valign=middle size=8>PPB - PO</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe2_jan/$count_row_reg).'</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe2_feb/$count_row_reg).'</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe2_mar/$count_row_reg).'</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe2_apr/$count_row_reg).'</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe2_mei/$count_row_reg).'</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe2_jun/$count_row_reg).'</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe2_jul/$count_row_reg).'</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe2_ags/$count_row_reg).'</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe2_sep/$count_row_reg).'</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe2_okt/$count_row_reg).'</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe2_nov/$count_row_reg).'</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe2_des/$count_row_reg).'</td>
          </tr>
          <tr>
            <td border=0 valign=middle size=8>PO - TTG</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe3_jan/$count_row_reg).'</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe3_feb/$count_row_reg).'</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe3_mar/$count_row_reg).'</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe3_apr/$count_row_reg).'</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe3_mei/$count_row_reg).'</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe3_jun/$count_row_reg).'</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe3_jul/$count_row_reg).'</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe3_ags/$count_row_reg).'</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe3_sep/$count_row_reg).'</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe3_okt/$count_row_reg).'</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe3_nov/$count_row_reg).'</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe3_des/$count_row_reg).'</td>
          </tr>
          <tr>
            <td border=0 valign=middle size=8>TTG - Bayar</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe4_jan/$count_row_reg).'</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe4_feb/$count_row_reg).'</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe4_mar/$count_row_reg).'</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe4_apr/$count_row_reg).'</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe4_mei/$count_row_reg).'</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe4_jun/$count_row_reg).'</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe4_jul/$count_row_reg).'</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe4_ags/$count_row_reg).'</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe4_sep/$count_row_reg).'</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe4_okt/$count_row_reg).'</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe4_nov/$count_row_reg).'</td>
            <td border=0 valign=middle align=center size=8 width=18>'.round($sum_tipe4_des/$count_row_reg).'</td>
          </tr>';
$html .= '<tr>
            <td border=0 valign=middle size=8 style=bold>Total</td>
            <td border=1000 style=bold valign=middle align=center size=8 width=18>'.$tot_reg_avg_jan.'</td>
            <td border=1000 style=bold valign=middle align=center size=8 width=18>'.$tot_reg_avg_feb.'</td>
            <td border=1000 style=bold valign=middle align=center size=8 width=18>'.$tot_reg_avg_mar.'</td>
            <td border=1000 style=bold valign=middle align=center size=8 width=18>'.$tot_reg_avg_apr.'</td>
            <td border=1000 style=bold valign=middle align=center size=8 width=18>'.$tot_reg_avg_mei.'</td>
            <td border=1000 style=bold valign=middle align=center size=8 width=18>'.$tot_reg_avg_jun.'</td>
            <td border=1000 style=bold valign=middle align=center size=8 width=18>'.$tot_reg_avg_jul.'</td>
            <td border=1000 style=bold valign=middle align=center size=8 width=18>'.$tot_reg_avg_ags.'</td>
            <td border=1000 style=bold valign=middle align=center size=8 width=18>'.$tot_reg_avg_sep.'</td>
            <td border=1000 style=bold valign=middle align=center size=8 width=18>'.$tot_reg_avg_okt.'</td>
            <td border=1000 style=bold valign=middle align=center size=8 width=18>'.$tot_reg_avg_nov.'</td>
            <td border=1000 style=bold valign=middle align=center size=8 width=18>'.$tot_reg_avg_des.'</td>
          </tr>
          <tr>
            <td border=0 colspan=13 height=5></td>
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