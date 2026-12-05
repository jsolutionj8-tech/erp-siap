<?php ini_set('memory_limit', '-1');

require_once('lib/lib.php');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
if ($export == 'excel'){
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=Laporan so detail.xls");
}else{
    global $txt;
    $print ="";
    ##PARAM VALIDATION

    $p = new PDF();
    // Insert a dynamic image from a URL
}

if ($export == 'excel'){
            $var = 'html';
            $var2 = 'html';
        }else{
            $var = 'txt';
            $var = 'txt2';
        }

${$var}  = '<table width="100%" border=0>
                <tr>         
                        <td align=center  colspan=3 size=21 border=0 height=7>Report Perjalanan Dinas</td>
                </tr> 
                <tr><td>&nbsp;</td></tr>
                <tr>
                    <td size=8 style=bold>'.$site_fullname['nama_pt'].'</td>
                    <td size=8 style=bold align=right>Bulan: '.$this->tool_model->bulanIndo($bulan).'</td>
                    <td size=8 style=bold align=right>Tahun: '.$tahun.'</td>
                </tr>           
            </table>';

${$var2}  ='<table width=100% border=0>
            <tr> 
                <td bgcolor=#00FA08 width=10> </td><td> : Dinas Luar</td> </tr>
                ';
if ($export == 'pdf'){
    $p->setHeader($txt);
    $p->setFooter($txt2); 
    $p->SetMargins(5,12,5,20);
    $p->AddPage('L');
    $p->text(2,"",2,'C');
    $p->setType('Pay_rpt6.3');
}
$html = ''; 
$html .= '
        <table width="100%" border=0>
          
            <tr repeat>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=5>No</td>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=30>Npk</td>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=50>Nama </td>

            ';
$kalender= CAL_GREGORIAN;
$bulan = $bulan;
$tahun = $tahun;
$hari = cal_days_in_month($kalender, $bulan, $tahun);
// $lbr=array();
// foreach ($libur as $hari_libur) {
//     array_push($lbr, $hari_libur->tgl_libur);
// }
for ($i=1; $i <= $hari; $i++) { 
    $html .= '<td border=1 valign=middle align=center bgcolor=#86DECF size=9 width=5>'.$i.'</td>';
}
$html .= '</tr>';
$x=1;
$colspan=$hari +1;
$arr = array();
$arr2 = array();
foreach ($result as $row) {
    
    if(!in_array($row->no_npk,$arr)){
        $html .="<tr>
                <td border=1>".$x."</td>
                <td border=1 align=left   size=7 style=bold>".$row->no_npk." </td>
                <td border=1 size=7 style=bold  >".$row->nama1."</td>";
        $z=0;        
        for ($k=1; $k <= $hari; $k++) { 
            $color = '#FFFFFF';
            $date =$k;
            if (strlen($k) == 1){
                $date='0'.$date;
            }
            $tgl_acuan = strtotime($tahun."/".$bulan."/".$date);
            $tgl_perjadin_awal = strtotime($row->tgl_awal_strtime);
            $tgl_perjadin_akhir = strtotime($row->tgl_akhir_strtime);
            if(($tgl_perjadin_awal <= $tgl_acuan) && ($tgl_perjadin_akhir >= $tgl_acuan)){
                $color ='#00FA08';    
                // $html .="<td border=1 align=center  align=right size=7 bgcolor=".$color.">".$k." f</td>";                        
            }else{
                
                array_push($arr2, $row->no_npk."#".$row->no_dl);
                foreach ($result as $row2) {
                    if($row->no_npk == $row2->no_npk){
                        if(!in_array(trim($row2->no_npk."#".$row2->no_dl),$arr2)){
                            for ($l=$k; $l <= $hari; $l++) { 
                                $date_x =$l;
                                if (strlen($l) == 1){
                                    $date_x='0'.$date_x;
                                }
                                $tgl_acuan_x = strtotime($tahun."/".$bulan."/".$date_x);
                                $tgl_perjadin_awal_x = strtotime($row2->tgl_awal_strtime);
                                $tgl_perjadin_akhir_x = strtotime($row2->tgl_akhir_strtime);
                                if(($tgl_perjadin_awal_x <= $tgl_acuan_x) && ($tgl_perjadin_akhir_x >= $tgl_acuan_x)){    
                                    $z=$l;                                      
                                    $html .="<td border=1 align=center  align=right size=7 bgcolor=#00FA08></td>";
                                }
                            }
                        }        

                        array_push($arr2, trim($row2->no_npk."#".$row2->no_dl));
                   }
                }

            }

            if($z < $k){
                $html .="<td border=1 align=center  align=right size=7 bgcolor=".$color."></td>";
            }

        }
        $x++;

        $html .="</tr>";
    }
    array_push($arr, $row->no_npk);
    
}



if ($export == 'excel'){
$html = str_replace('width=', '.', $html);
echo $html;
}else{
$p->htmltable($html);
$date =  date('H:i');
$p->output('Laporan Perjalanan Dinas'.$date.'.pdf','I');
}
?>