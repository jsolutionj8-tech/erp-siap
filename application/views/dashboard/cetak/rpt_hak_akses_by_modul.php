<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');

$judul = 'Laporan Pengguna Hak Akses Per Modul';

//pilihan export
if ($export == 'excel'){
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=lamp_".$judul.".xls");
}else{
    $this->load->library('fpdf');
    ##INIT PARAM
    global $txt;
    $print ="";
    ##PARAM VALIDATION

    $p = new PDF();

    $txt = '<table width="100%" align=left>
                    <tr>
                        <td align=left  size=18 border=0>&nbsp;</td>
                    <tr>
                    <tr>
                        <td align=left  size=16 border=0>Detail '.$judul.'</td>
                    <tr>
                </table>';

    $p->setHeader($txt);
    $p->setFooter('');   
    $p->SetMargins(5,12,5,15);
    $p->AddPage('L');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');
    $p->setType('das_rpt1.1');
}
//set table heading
$html2='';
$html = '
    <table width="100%">                           
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=7 rowspan=1 width=12 height=10>NO.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=7 rowspan=1 width=20>No. NPK</td>
            <td border=1 valign=middle align=left bgcolor="#86DECF" rowspan=1 size=7>NAMA KARYAWAN</td>
            <td border=1 valign=middle align=left bgcolor="#86DECF" rowspan=1 size=7 width=40>JABATAN</td>
            <td border=1 valign=middle align=left bgcolor="#86DECF" rowspan=1 size=7 width=40>PT</td>';

            $data_header = $data_head_mod;            
            foreach ($data_header->result() as $head) {
                $count_smod = $data_head_smod->num_rows();
                $html .= '<td border=1 valign=middle align=center bgcolor="#86DECF" colspan='.$count_smod.' size=7 width=12>'.strtoupper($head->nama_modul).'</td>';     
                for($i=1;$i<=$count_smod;$i++) {
                    $html2 .= '<td border=1 valign=middle align=center bgcolor="#86DECF" size=7 width=2>'.$i.'</td>';
                }
               
            }
             $html .= '</tr>';
             $html .= "<tr repeat><td border=1 bgcolor='#86DECF' colspan=5></td>".$html2."</tr>";

    $i= 1;
    foreach ($result as $row) {
        $arr = array();
        $arr2 = array();
        $data_module = $qry_modul;
        $html .='<tr>
                <td border=1 valign=top align=center size=7>'.$i.'</td>
                <td border=1 valign=top align=center size=7>'.$row['npk'].'</td>
                <td border=1 valign=top align=left size=7>'.$row['nama'].'</td>
                <td border=1 valign=top align=left size=7>'.$row['jab'].'</td>
                <td border=1 valign=top align=left size=7>'.$row['nama_pt'].'</td>';

                foreach ($data_header->result() as $value) {
                    foreach ($data_module->result() as $row2) {
                        $inisial = trim($row2->inisial);
                        if($row[$inisial] == 't'){                              
                            if(!in_array(trim($row2->nama_modul), $arr)) {
                                array_push($arr, trim($row2->nama_modul));
                            }
                            if(!in_array(trim($row2->jenis_modul.$row2->nama_modul), $arr2)) {
                                array_push($arr2, trim($row2->jenis_modul.$row2->nama_modul)); 
                            }
                            $html .='<td border=1 valign=middle align=center size=7 style=bold>v</td>';
                        } else {
                            $html .='<td border=1 valign=middle align=center size=7 style=bold></td>';
                        }
                    }

                }

        $html .= '</tr>';
        $i++;
    }
    $html .= '</table>';

    if($export != 'excel') {
        $p->htmltable($html);
        $p->setHeader($txt);
        $p->setFooter('');   
        $p->SetMargins(5,12,5,15);
        $p->AddPage('L');
        $p->setfont('times','',10);
        $p->text(2,"",2,'C');
        $p->setType('das_rpt1.1');
    } else {
        $html = str_replace('width=', '.', $html);
        echo $html;
    }

    $html = '<table width="100%"><tr><td colspan=2 style=bold>Keterangan :</td></tr>';
            $num =1;
            foreach ($data_head_smod->result() as $row_foot) {
                $html .= '<tr><td>'.$num.' : '.$row_foot->nama.'=>'.$row_foot->inisial.'</td></tr>';
                $num++;
            }          
    $html .= '</table>';

    
    
    if ($export == 'excel'){
        $html = str_replace('width=', '.', $html);
        echo $html;
    }else{
        $p->htmltable($html);
        $date =  date('H:i');
        if($print == 'print'){
            $p->output('lamp_'.$judul.'.pdf','D');
        }else{
            $p->output('lamp_'.$judul.'.pdf','I');
        }  
    }
?>