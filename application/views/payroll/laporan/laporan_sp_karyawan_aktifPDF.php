<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
if ($export == 'excel'){
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=Laporan so detail.xls");
}else{
    ##INIT PARAM
    global $txt;
    $print ="";
    ##PARAM VALIDATION

    $p = new PDF();
    // Insert a dynamic image from a URL

    //set header
    $html ="";

    $txt = '<table width="100%" align=center>
                        <tr>
                            <td align=center  size=22 border=0>DAFTAR SP/ST KARYAWAN AKTIF</td>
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
    $p->setType('Pay_rpt3.1');
}
$html = '        
    <table width="100%">                           
        <tr repeat>
            <td rowspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>No.</td>
            <td rowspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9>No. Surat</td>
            <td colspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9>Tanggal</td>
            <td colspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9>Peringatan</td>
            <td rowspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9>PT</td>
            <td rowspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9>DIR</td>
            <td rowspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9>DIV</td>
            <td rowspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9>DEP</td>
            <td rowspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9>BAG</td>
            <td rowspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9>JAB</td>
        </tr>
        <tr repeat> 
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>Surat</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>BAPP</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>Sanksi</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>Melanggar</td>
        </tr>';


$arr = array();
foreach ($result as $row) {
    
    if (!in_array($row->kode_npk1, $arr)) {
        
        //set table heading

        $nama_pt = "";
        if(isset($result[0])){ 
            $nama_pt = $result[0]->nama_pt;
        }

        
        $html .= '<tr repeat>
                <td border=1 colspan=12 align=left size=7 bgcolor="#66CAF2">NPK : '.$row->kode_npk1.' -- '.$row->nama1.'</td>
            </tr>';

        $i=1;
        foreach ($result as $row1){
            if ($row->kode_npk1 == $row1->kode_npk1) {
                $html .= '<tr>
                    <td border=1 size=7>'.$i.'</td>
                    <td border=1 size=7 align=center>'.$row1->no_surat.'</td>
                    <td width=10 border=1 size=7 align=center>'.$row1->tgl_surat.'</td>
                    <td width=10 border=1 size=7 align=center>'.$row1->tgl_bapp.'</td>
                    <td width=10 border=1 size=7 align=center>'.$row1->jenis_sanksi.'</td>
                    <td width=10 border=1 size=7 align=center>'.$row1->jenis_pelanggaran.'</td>
                    <td width=10 border=1 size=7>'.$row1->kode_pt.'</td>
                    <td border=1 size=7>'.$row1->nama_direktorat.'</td>
                    <td border=1 size=7>'.$row1->nama_divisi.'</td>
                    <td border=1 size=7>'.$row1->nama_departemen.'</td>
                    <td border=1 size=7>'.$row1->nama_bagian.'</td>
                    <td border=1 size=7>'.$row1->nama_jabatan.'</td>
                </tr>'; 
                $i++;
            }
        }
        array_push($arr, $row->kode_npk1);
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