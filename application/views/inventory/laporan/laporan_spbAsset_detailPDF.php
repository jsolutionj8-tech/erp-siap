<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$date =  date('H:i');
##PARAM VALIDATION
if($export == 'excel'){
    header("Content-type: application/vdn-ms-excel");
    header("Content-Disposition: attachment; filename= Laporan SPB Asset ".$date.".xls");
}else{
    $p = new PDF();
    $print ="";
}

$arr = array();

foreach ($first_level as $row1) {
    if(!in_array($row1->no_fpb,$arr)){
        array_push($arr, $row1->no_fpb);
    $is_images = '';
    if (strlen($row1->flag) == '2') {
       $is_images = '<img align="right" src="./img/key_report.jpg" width=25 height=25>';
    }



//
    if ($row1->dept == '1'){
        $nama_dept ="TANAMAN";
    }elseif ($row1->dept == '2'){
        $nama_dept="TEKNIK";
    }elseif ($row1->dept == '3'){
        $nama_dept="UMUM";
    }elseif ($row1->dept == '4'){
        $nama_dept ="PABRIK";
    }elseif ($row1->dept == '5'){
        $nama_dept ="CSR";
    }else{
        $nama_dept ="";
    }
    $txt = '<table width="100%" border=0>
                <tr>         
                        <td align=center  colspan=2 size=21 border=0 height=7 >Slip Permintaan Barang</td>
                </tr> 
                <tr><td>&nbsp;</td></tr>           
            </table>

             <table width="100%" border="0">
                <tr>
                    <td colspan=8 style=bold size=9> Mohon dapat diberikan barang-barang tersebut dibawah ini.</td>
                </tr>
                <tr>
                    <td width=20>Kepada</td>
                    <td width=5>:</td>
                    <td colspan=2>'.$row1->nama_pemohon.'</td>
                    <td colspan=9>&nbsp;</td>
                    <td>SPB No.</td>
                    <td >
                        : '.$row1->no_fpb.'
                    </td>
                <tr>
                    <td>Bagian</td>
                    <td>:</td>
                    <td colspan=2>'.$row1->dept.'&nbsp;'.$nama_dept.'</td>
                    <td colspan=9>&nbsp;</td>
                    <td>Tanggal</td>
                    <td >
                        : '.$row1->tgl_fpb.'
                    </td>     
                <tr>
                <tr>
                    <td>Keterangan</td>
                    <td>:</td>
                    <td colspan=13>'.$row1->keterangan.'</td>   
                <tr>
                

            </table>';

    $txt2 ='';
    if(!($export == 'excel')){
        $p->setHeader($txt,1);
        $p->setFooter($txt2 );   
        $p->SetMargins(5,12,5,15);
        $p->AddPage('P');
        $p->setfont('times','',10);
        $p->text(2,"",2,'C');
        $p->setType('Inv_rep5.2');
    }


    //set table heading
    $html = '
        <table width="100%"  >                           
            <tr repeat>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=5>No.</td>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=5>Lokasi.</td>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=30>Kode</td>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=80>Nama Barang</td>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>Qty</td>
                <td valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=10>Satuan</td>
                <td valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=30>Keterangan</td>
            </tr>';
    $i= 0;

    $sub_total = 0;
    $disc = 0;
    $biaya_kirim = 0;
    $total = 0;
    foreach ($second_level as $row) {

        if ($row1->no_fpb == $row->no_fpb) {
            $i++;
            $html .="<tr>
                        <td border=1 align=right size=7>".$i."</td>
                        <td border=1 align=right size=7>".$row->lokasi."</td>
                        <td border=1 align=center size=7>".$row->kode_barcode."</td>
                        <td border=1 align=left size=7>".$row->nama_barang."</td>
                        <td border=1 align=right size=7>".number_format($row->jumlah, 2,",", ".")."</td>
                        <td border=1 align=center size=7>".$row->satuan."</td>
                        <td border=1 align=right size=7>".$row->keterangan."</td>
                    </tr>";
        }
    }
    if($export == 'excel'){
        $html1= $html;
        $html1 .='</table>'; 
    }
   
    $html .="<tr>
                <td colspan=3 border=0001 align=left size=9 style=bold></td>
                <td colspan=2 border=0000 align=left size=9 style=bold></td> 
                <td colspan=2 border=0100 align=left size=9 style=bold></td> 
            </tr>
            <tr>
                <td colspan=2 height=20 border=0001 align=left size=7 style=bold></td>
                <td colspan=5 border=0100 align=left size=7 style=bold></td>      
            </tr>
            <tr>
                <td colspan=3 border=0011 align=left size=9 style=bold></td>
                <td colspan=2 border=0010 align=left size=9 style=bold></td> 
                <td colspan=2 border=0110 align=left size=9 style=bold></td>      
            </tr>
            <tr>
                <td colspan=6 border=0 align=left size=7 ></td>    
            </tr>
            <tr>
                <td  border=0 align=left size=7 >Putih</td>   
                <td colspan=5 border=0 align=left size=7 >: logistik HO</td>    
            </tr>
             <tr>
                <td  border=0 align=left size=7 >Biru</td>   
                <td colspan=5 border=0 align=left size=7 >: File Gudang</td>    
            </tr>
             <tr>
                <td  border=0 align=left size= >Kuning</td>   
                <td colspan=5 border=0 align=left size=7 >: File Afdelling</td>    
            </tr>
        </table>";
    $html .= '';
    if($export == 'excel'){
        $html1 = str_replace('width=','.',$html1);
        echo $html1;
    }else{
        $p->htmltable($html); 
    }
   }
}

if(!($export == 'excel'))
{
    if($print == 'print'){
        $p->output('Laporan SPB Asset'.$date.'.pdf','D');
    }else{
        $p->output('Laporan SPB Asset'.$date.'.pdf','I');
    }
}

?>