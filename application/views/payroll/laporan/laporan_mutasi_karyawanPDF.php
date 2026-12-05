<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
if ($export == 'excel'){
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=Laporan mutasi karyawan.xls");
}else{
    global $txt;
    $print ="";
    ##PARAM VALIDATION

    $p = new PDF();
    // Insert a dynamic image from a URL

    //set header
    $html ="";

    $txt = '<table width="100%" align=center>
                <tr>
                    <td align=center  size=22 border=0>HISTORICAL MUTASI PROMOSI KARYAWAN</td>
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
    $p->setType('Pay_rpt3.1');

}

$html = '        
    <table width="100%">                           
        <tr repeat>
            <td rowspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>No.</td>
            <td rowspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9>No. SK</td>
            <td rowspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9>Tipe</td>
            <td rowspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9>AWAL</td>
            <td rowspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9>AKHIR</td>
            <td colspan=5 border=1 valign=middle align=center bgcolor="#86DECF" size=9>POSISI</td>
        </tr>
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>PT</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>DIR</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>DIV</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>DEP</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>JAB</td>
        </tr>';

$merge=array_merge($result,$awal);

 // print_r($result);
 // die();

$arr = array();
foreach ($merge as $row) {

    if (!in_array($row->npk, $arr)) {

        
        $html .= '<tr>
                    <td border=1 colspan=10 align=left size=7 bgcolor="#66CAF2">NPK : '.$row->npk.' -- '.$row->nama.'</td>
                  </tr>';

            $i=1;
            foreach ($merge as $row1){
            if ($row->npk == $row1->npk) {
                if($row1->type == '1') {
                    $type_mutation = 'MUTASI';
                } else if($row1->type == '2') {
                    $type_mutation = 'KELUAR';
                } else if($row1->type == '3') {
                    $type_mutation = 'PROMOSI';
                } else if($row1->type == '4') {
                    $type_mutation = 'PENGANGKATAN';
                } else if($row1->type == '5') {
                    $type_mutation = 'DEMOSI';
                } else if($row1->type == '6') {
                    $type_mutation = 'MUTASI & PROMOSI';
                } else if($row1->type == '7') {
                    $type_mutation = 'MUTASI & PENGANGKATAN';
                } else if($row1->type == '8') {
                    $type_mutation = 'MUTASI & DEMOSI';
                } else if($row1->type == '9') {
                    $type_mutation = 'PENSIUN';
                } else if($row1->type == '10') {
                    $type_mutation = 'ROTASI';
                } else if($row1->type == '11') {
                    $type_mutation = 'ACTING';
                } else {
                    $type_mutation = '-';
                }
                $html .= '<tr>
                            <td width=10 border=1 size=7 align=center>'.$i.'</td>
                            <td border=1 size=7 align=center>'.$row1->no_sk.'</td>
                            <td border=1 size=7 align=center>'.$type_mutation.'</td>
                            <td width=10 border=1 size=7 align=center>'.$row1->tgl_awal.'</td>
                            <td width=10 border=1 size=7 align=center>'.$row1->tgl_akhir.'</td>
                            <td width=10 border=1 size=7>'.$row1->kode_pt.'</td>
                            <td border=1 size=7>'.$row1->nama_direktorat.'</td>
                            <td border=1 size=7>'.$row1->nama_divisi.'</td>
                            <td border=1 size=7>'.$row1->nama_departemen.'</td>
                            <td border=1 size=7>'.$row1->nama_jabatan.'</td>
                        </tr>'; 
                        $i++;
            }
        }
        array_push($arr, $row->npk);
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