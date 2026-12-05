<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');

//pilihan export
if ($export == 'excel'){
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=laporan ttpv.xls");
    $size = "size=10";
}else{
    $this->load->library('fpdf');
    ##INIT PARAM
    global $txt;
    $print ="";
    ##PARAM VALIDATION
    $size = "size=9";

    $p = new PDF();
    $txt = '<table width="100%" align=center>
                    <tr>
                        <td align=center size=10 border=0></td>
                    <tr>
                    <tr><td>&nbsp;</td></tr>
                    <tr>
                        <td align=left size=10 border=0>'.$judul.' in '.$tahun.'</td>
                    <tr>
                </table>';


    $p->setHeader($txt);
    $p->setFooter('');   
    $p->SetMargins(15,10,10,20);
    $p->AddPage('P');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');
    $p->setType('das_rpt6.5');
}
//set table heading
$html = '<table width="80%">';       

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
        
        $html .= '<tr>
                    <td border=0 valign=middle '.$size.' colspan=2 style=bold>'.$nama_reg.'</td>
                    <td border=0 valign=middle align=center '.$size.' width=18></td>
                  </tr>';

        foreach ($data_pt->result() as $row2) {
            $b = $row2->regional;
            $c = $row2->kode_pt;
            if($a == $b) {
                $html .= '<tr>
                            <td border=0 valign=middle '.$size.' colspan=2 style=bold>'.$row2->nama_pt.'</td>
                            <td border=0 valign=middle align=center '.$size.' width=18></td>
                          </tr>
                          <tr>
                            <td border=0010 valign=middle align=center '.$size.' width=10>No.</td>
                            <td border=0010 valign=middle align=left '.$size.'>VENDOR</td>
                            <td border=0010 valign=middle align=right '.$size.' width=35>VALUE</td>
                          </tr>';
                $n = 1;          
                foreach ($result->result() as $row3) {
                    $d = $row3->regional;
                    $e = $row3->kode_pt; 
                    if($a == $d && $c == $e) {
                        if($n<=10) {
                            $html .= '<tr>
                                        <td border=0 valign=middle align=center '.$size.' width=10>'.$n.'.'.'</td>
                                        <td border=0 valign=middle align=left '.$size.'>'.($row3->nama_suplier != '' ? $row3->nama_suplier : 'Unknown').'</td>
                                        <td border=0 valign=middle align=right '.$size.' width=35>'.number_format($row3->total_harga,'0',',','.').'</td>
                                      </tr>';
                        }
                        $n++; 
                    }
                }

                $html .= '<tr><td border=0 valign=middle align=center '.$size.' width=10 height=2></td></tr>';
            } 
        }                       
}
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