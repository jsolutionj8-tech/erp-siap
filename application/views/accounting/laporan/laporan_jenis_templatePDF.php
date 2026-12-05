<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();
// Insert a dynamic image from a URL

//set header


$txt = '<table width="100%" align=center>
            <tr>
                <td align=center  size=22 border=0>Template Jurnal</td>
            <tr>
        </table>
        <table width="100%">
        <tr><td></td></tr>
        </table>';


$p->setHeader($txt);
$p->setFooter('');   
$p->SetMargins(5,12,5,50);
$p->AddPage('P');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
//
$p->setType('Inv_master6.1');
//set table heading
$html = '
    
    <table width="100%">                           
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>No.</td>
            <td colspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Kode.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=155>Nama Perkiraan</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Status</td>
        </tr>';

$html .= '                       
        <tr repeat>
            <td colspan=1 border=1011 align=left bgcolor="#86DECF" size=9>PT.</td>
            <td border=1010 valign=middle align=left bgcolor="#86DECF" size=9> :'.$k_pt.'</td>
            <td colspan=5 border=1110 align=left bgcolor="#86DECF" size=9> ---> '.$site_name['nama_pt'].'</td>
        </tr>';
$i= 0;
$arr0 = array();
foreach ($result as $row) {
    if (!in_array($row->kode_template, $arr0)) {
        $i++;
        $arr = array();
        $html .="<tr>
                    <td border=1 size=7 align=right>".$i."</td>
                    <td border=1 size=7 align=center>".$row->kode_template."</td>
                    <td border=1010 size=7 align=center width=10>&nbsp;</td>
                    <td colspan=4 border=1100 size=7 align=left>".$row->nama_template."</td>
                </tr>                   
                ";

        array_push($arr0, $row->kode_template);
        foreach ($result as $row1) {
            if (!in_array($row->kode_perkiraan, $arr)) {
                $html .="<tr>
                        <td border=1 size=7 align=right>&nbsp;</td>
                        <td colspan=2 border=1 size=7 align=center>".$row->kode_perkiraan."</td>
                        <td border=1 size=7 align=left>".$row->nama_perkiraan."</td>
                        <td border=1 size=7 align=left>".$row->status."</td>
                    </tr>                   
                    ";
                array_push($arr, $row->kode_perkiraan);
            }
        }
    }  
}  

$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan Template Jurnal'.$date.'.pdf','D');
}else{
$p->output('Laporan Template Jurnal'.$date.'.pdf','I');
}
?>