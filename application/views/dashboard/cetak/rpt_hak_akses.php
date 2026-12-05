<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');

$judul = 'Laporan Pengguna Hak Akses';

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
$html = '
    <table width="100%">                           
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=8 width=15 height=10>No.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=8 width=26>No. NPK</td>
            <td border=1 valign=middle align=left bgcolor="#86DECF" size=8>Nama Karyawan</td>
            <td border=1 valign=middle align=left bgcolor="#86DECF" size=8 width=50>Jabatan</td>
            <td border=1 valign=middle align=left bgcolor="#86DECF" size=8 width=70>PT</td>
            <td border=1 valign=middle align=left bgcolor="#86DECF" size=8 width=22>Departemen</td>
        </tr>';
    if(!($export == 'excel')){
        $html .= '</table>';
    }
    $i= 1;
    foreach ($result as $row) {
        $arr = array();
        $arr2 = array();
        $data_module = $qry_modul;
        if($nama_modul == '') {
            $html .='<tr>
                    <td style=bold border=1 valign=top align=center size=8>'.$i.'</td>
                    <td style=bold border=1 valign=top align=center size=8>'.$row['npk'].'</td>
                    <td style=bold border=1 valign=top align=left   size=8>'.$row['nama'].'</td>
                    <td style=bold border=1 valign=top align=left   size=8>'.$row['jab'].'</td>
                    <td style=bold border=1 valign=top align=left   size=8>'.$row['nama_pt'].'</td>
                    <td style=bold border=1 valign=top align=left   size=8>'.$row['nama_lokasi'].'</td>
                 </tr>';
        } else {
            $html .= '';
        }
                foreach ($data_module->result() as $row2) {
                    $inisial = trim($row2->inisial);
                    if($row[$inisial] == 't'){          
                        
                        if(!in_array(trim($row2->nama_modul), $arr)) {
                            array_push($arr, trim($row2->nama_modul));
                            if($nama_modul != '') {
                                $html .='<tr>
                                        <td style=bold border=1 valign=top align=center size=8>'.$i.'</td>
                                        <td style=bold border=1 valign=top align=center size=8>'.$row['npk'].'</td>
                                        <td style=bold border=1 valign=top align=left   size=8>'.$row['nama'].'</td>
                                        <td style=bold border=1 valign=top align=left   size=8>'.$row['jab'].'</td>
                                        <td style=bold border=1 valign=top align=left   size=8>'.$row['nama_pt'].'</td>
                                        <td style=bold border=1 valign=top align=left   size=8>'.$row['nama_lokasi'].'</td>
                                     </tr>';
                            } else {
                                $html .='';
                            }
                            
                            $html .='<tr>
                                        <td border=1 bgcolor="#B8B81A" valign=middle align=left colspan=6 size=8 style=bold>'.strtoupper($row2->nama_modul).'</td>
                                    </tr>';  
                            
                            if($nama_modul != '') {
                               $i++;     
                            }         
                        }
                        if(!in_array(trim($row2->jenis_modul.$row2->nama_modul), $arr2)) {
                            array_push($arr2, trim($row2->jenis_modul.$row2->nama_modul));  
                            //echo $row2->jenis_modul.'<br>';
                            if($row2->jenis_modul == '1') {
                                $jns = 'SETUP';
                            } else if($row2->jenis_modul == '2') {
                                $jns = 'TRANSAKSI';
                            } else if($row2->jenis_modul == '3') {
                                $jns = 'LAPORAN';
                            } else {
                                $jns = 'UTILITY';
                            }
                            $html .='<tr>
                                        <td border=1 valign=middle bgcolor="#cccccc" align=left colspan=1 size=8>&nbsp;</td>
                                        <td border=1 bgcolor="#cccccc" valign=middle align=left colspan=5 size=8 style=bold>'.$jns.'</td>
                                    </tr>';
                         
                        }
                        //echo $row2->nama."<br>";
                            $html .='<tr>
                                        <td border=1 valign=middle align=left colspan=1 size=8>&nbsp;</td>
                                        <td border=1 valign=middle align=left colspan=5 size=8>'.$row2->nama.'</td>
                                    </tr>';  
                     }
                     
                }
        if($nama_modul == '') {
            $i++;
        }        
    }
    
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