<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();
// Insert a dynamic image from a URL

//set header



$arr = array();
foreach ($result as $row) {
    $html ="";
    if (!in_array($row->komoditi, $arr)) {
        $tipe = "Pabrik";
        if ($status == '2') {
            $tipe = 'Alat Berat & Kendaraan';
        }

        $txt = '<table width="100%" align=center>
                    <tr>
                        <td align=center  size=22 border=0>Setup Lokasi Alat '.$tipe.'</td>
                    <tr>
                </table>
                <table width="100%">
                <tr><td></td></tr>
                </table>';


        $p->setHeader($txt);
        $p->setFooter('');   
        $p->SetMargins(5,12,5,20);
        $p->AddPage('P');
        $p->setfont('times','',10);
        $p->text(2,"",2,'C');
        //
        $p->setType('Pab_master2.1');
        //set table heading

        $nama_pt = "";
        if(isset($result[0])){ 
            $nama_pt = $result[0]->nama_pt;
        }

        $html = '
            
            <table width="100%">                           
                <tr repeat>
                    <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Bagian</td>
                    <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Komoditi</td>
                    <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=165>Lokasi Alat</td>
                </tr>';

        $html .= '                       
                <tr repeat>
                    <td colspan=1 border=1011 align=left bgcolor="#86DECF" size=9>PT. :</td>
                    <td border=1010 valign=middle align=left bgcolor="#86DECF" size=9>'.$kode_pt.'</td>
                    <td colspan=3 border=1110 align=left bgcolor="#86DECF" size=9> ---> '.$nama_pt.'</td>
                </tr>';
        $i=1;
        $html .= '<tr>
                    <td  colspan=2 border=1011 valign=middle align=center  size=8 style=bold>'.$row->komoditi.' '.$row->nama_komoditi.'</td>
                    <td  colspan=2 border=1110 valign=middle align=left  size=8 style=bold></td>
                </tr>';

        foreach ($result as $row1){
            if ($row1->komoditi == $row->komoditi) {
                $html .="<tr>
                        <td border=1 size=7 align=right>".$i."</td>
                        <td border=1 size=7 align=center>".$row1->kode_prev."</td>
                        <td border=1 size=7 align=left>".$row1->nama_prev."</td>
                    </tr>                   
                    ";
                $i++;
            }
            
        }
        array_push($arr, $row->komoditi);
    }

    $p->htmltable($html);
}  

$date =  date('H:i');
$p->output('Laporan Setup Lokasi & Jenis'.$date.'.pdf','I');

?>