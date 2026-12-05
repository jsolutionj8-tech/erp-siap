<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();
// Insert a dynamic image from a URL

//set header
$head_data = $result;
$shift_data = array_shift($head_data);

$txt = '<table width="100%" align=center>
            <tr>
                <td align=center  size=22 border=0>Setup Kategori Penilaian</td>
            <tr>
        </table>
        <table width="100%">
        <tr>
            <td>Lokasi : '.$shift_data->lokasi.'</td>
        </tr>
        </table>';


$p->setHeader($txt);
$p->setFooter('');   
$p->SetMargins(5,12,5,15);
$p->AddPage('P');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
//
$p->setType('Payroll_master6.1');
//set table heading
$html = '
    
    <table width="100%">                           
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>No.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Kode.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=80>Jabatan.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>Awal</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>Akhir</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Kategori</td>
        </tr>';


$arr0 = array();
foreach ($result as $row) {
    if (!in_array($row->kode_kategori, $arr0)) {
        $i= 0;
        $arr = array();
        $html .="<tr bgcolor='#ffcc66'>
                    <td border=1011 size=7 align=right>&nbsp;</td>
                    <td border=1010 size=7 align=center>".$row->kode_kategori."</td>
                    <td border=1010 size=7 align=left>".$row->nama_kategori."</td>
                    <td border=1110 colspan=3>&nbsp;</td>
                </tr>                   
                ";

        array_push($arr0, $row->kode_kategori);
        foreach ($result as $row1) {
            if ($row1->kode_kategori == $row->kode_kategori) {
                $i++;
                $html .="<tr>
                        <td border=1 size=7 align=right>".$i."</td>
                        <td border=1010 colspan=2>&nbsp;</td>
                        <td border=1 size=7 align=center>".$row1->awal."</td>
                        <td border=1 size=7 align=center>".$row1->akhir."</td>
                        <td border=1 size=7 align=center>".$row1->kategori."</td>
                    </tr>                   
                    ";
            }
        }
    }  
}  

$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan Setup Kategori Penilaian Karya'.$date.'.pdf','D');
}else{
$p->output('Laporan Setup Kategori Penilaian Karya'.$date.'.pdf','I');
}
?>