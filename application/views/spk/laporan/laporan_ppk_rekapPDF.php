<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
 global $txt;
 $date =  date('H:i');
 $txt = '<table width="100%" align=center>
                    <tr>
                        <td align=center  size=24 border=0 colspan=7><h2>Permohonan Perintah Kerja rekap ppk</h2></td>
                    <tr>
                </table>';
if($export == 'excel'){
    header("Content-type: application/vdn-ms-excel");
    header("Content-Disposition: attachment; filename=laporan ppk rekap ".$date.".xls");
}else{
    $this->load->library('fpdf');
    
    $print ="";
    ##PARAM VALIDATION

    $p = new PDF();
    $is_images = '';
       

    $p->setHeader($txt);
    $p->setFooter('');   
    $p->SetMargins(5,12,5,20);
    $p->AddPage('L','');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');
    $p->setType('rpt_ppk1.1');

}
    $html = '<table width="100%"  border=1>                           
                <tr repeat>
                    <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=5>No</td>
                    <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=30>No.PPK</td>
                    <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=10>Tanggal</td>
                    <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=50>Kontraktor</td>
                    <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=50>Nama Pekerjaan</td>
                    <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=40>Periode Kerja</td>
                    <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=30>Total</td>
                </tr> 
              ';
    
    if(!($export == 'excel')){$html .= '</table>';}
 
//print_r($html);
$arr0 = array();
foreach ($first_level as $row0) {
    if (!in_array($row0->kode_pt, $arr0)) {
        $total_inti=0;
        $total_plasma=0;
        $total=0;
        $i=1;
        $arr = array();        
        $html .= '<tr >
                    <td  border=1 valign=middle align=left  size=8 colspan=7 style=bold>KEBUN :'.$row0->nama_pt.'</td>
                </tr>';
              
        foreach ($second_level as $row){
            if ($row0->kode_pt == $row->kode_pt) {
                $html .= '<tr>
                            <td  border=1 valign=middle align=right  size=8>'.$i.'</td>
                            <td  border=1 valign=middle align=center  size=8>'.$row->no_ppk.'</td>
                            <td  border=1 valign=middle align=center  size=8 >'.$row->tgl_ppk.'</td>
                            <td  border=1 valign=middle align=center  size=8 >'.$row->nama_kontraktor.'</td>
                            <td  border=1 valign=middle align=center  size=8 >'.$row->nama_proyek.'</td>
                            <td  border=1 valign=middle align=center size=8>'.$row->tgl_mulai.' s/d '.$row->tgl_akhir.'</td>
                            <td  border=1 vlign=middle align=right  size=8 >'.number_format($row->nilai_kontrak,'0',',','.').'</td>
                        </tr>';
                //print_r("looping : ".$i);
                //print_r($html);
                $i++;
                $total_inti += $row->nilai_inti;
                $total_plasma += $row->nilai_plasma;
                $total += $row->nilai_kontrak;
            }
        }
                $html .= '<tr border=1>
                            <td valign=middle align=right  size=9 width=10 colspan=6 style=bold>TOTAL : '.$row0->nama_pt.'</td>
                            <td style=bold size=9 align=right>'.number_format($total,'0',',','.').'</td>
                        </tr>';
                array_push($arr0, $row0->kode_pt);
    }
}
if ($export == 'excel'){$html .= '</table>';}

//print_r($html);
//die();

//print_r($second_level);
//die();


if($export == 'excel'){  
    $html = str_replace('width=','.', $html);
    echo $txt;
    echo $html;
}else{
    $p->htmltable($html);
    ob_end_clean();
    if($print == 'print'){
        $p->output('Laporan PPK Rekap'.$date.'.pdf','D');
    }else{
        $p->output('Laporan PPK Rekap'.$date.'.pdf','I');
    }

}
?>