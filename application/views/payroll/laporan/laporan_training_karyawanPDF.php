<?php ini_set('memory_limit', '-1');
require_once('lib/lib.php');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION
if ($export == 'excel'){
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=Laporan so detail.xls");
}else{
    $p = new PDF();
    // Insert a dynamic image from a URL

    //set header
    $txt = '<table width="100%" align=center>
                <tr>
                    <td align=center  size=22 border=0>DAFTAR TRAINING</td>
                <tr>
            </table>
            <table width="100%">
            <tr>
                <td></td>
            </tr>
            </table>';


    $p->setHeader($txt);
    $p->setFooter('');   
    $p->SetMargins(5,12,5,15);
    $p->AddPage('L');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');
    //
    $p->setType('Payroll_trans6.1');
}
//set table heading
$html = '
    
    <table width="100%">                           
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>No.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>NPK.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=30>Nama</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=50>Nama Training</td>
            <td colspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=30>Periode Training</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>Hari</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>Tempat</td>
			<td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>Berbagi Ilmu</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Status</td>
        </tr>';


$arr0 = array();
foreach ($result as $row) {
    if (!in_array($row->no_npk, $arr0)) {
        $i= 0;
        $arr = array();
        $html .="<tr bgcolor='#ffcc66'>
                    <td border=1011 size=7 align=right>&nbsp;</td>
                    <td border=1010 size=7 align=center>".$row->no_npk."</td>
                    <td border=1010 size=7 align=left>".$row->nama."</td>
                    <td border=1110 colspan=7>&nbsp;</td>
                </tr>                   
                ";

        array_push($arr0, $row->no_npk);
        foreach ($result as $row1) {
            if ($row1->no_npk == $row->no_npk) {
                $i++;
                $status = "";
                if ($row1->nilai == 'L') {
                    $status = "LULUS";
                }else{
                    $status = "TIDAK LULUS";
                }
                $html .="<tr>
                        <td border=1 size=7 align=right>".$i."</td>
                        <td border=1010>&nbsp;</td>
                        <td border=1 size=7 align=center>".$row1->kode_training."</td>
                        <td border=1 size=7 align=left>".$row1->nama_training."</td>
                        <td border=1 size=7 align=center width=10>".$row1->tgl_awal."</td>
                        <td border=1 size=7 align=center width=10>".$row1->tgl_akhir."</td>
                        <td border=1 size=7 align=center>".calculate_day($row1->tgl_awal,$row1->tgl_akhir)."</td>
                        <td border=1 size=7 align=center width=30>".$row1->tempat_sertifikasi."</td>
						<td border=1 size=7 align=center width=30>".$row1->sharing."</td>
                        <td border=1 size=7 align=center>".$status."</td>
                    </tr>                   
                    ";
            }
        }
    }  
}  
if ($export == 'excel'){
    $html = str_replace('width=', '.', $html);
    echo $html;
}else{
    $p->htmltable($html);


    $date =  date('H:i');
    if($print == 'print'){
    $p->output('Laporan Setup Kategori Penilaian Karya'.$date.'.pdf','D');
    }else{
    $p->output('Laporan Setup Kategori Penilaian Karya'.$date.'.pdf','I');
    }
}
?>