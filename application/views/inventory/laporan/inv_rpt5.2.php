<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();
foreach ($firstlevel as $data) {

    $is_images = '';
    if ($data->flag == '2') {
       $is_images = '<img align="right" src="./img/key_report.jpg" width=25 height=25>';
    }


    if ($data->dept == '1'){
        $nama_dept ="TANAMAN";
    }elseif ($data->dept == '2'){
        $nama_dept="TEKNIK";
    }elseif ($data->dept == '3'){
        $nama_dept="UMUM";
    }elseif ($data->dept == '4'){
        $nama_dept ="PABRIK";
    }elseif ($data->dept == '5'){
        $nama_dept ="CSR";
    }else{
        $nama_dept ="";
    }
    $txt = '<table width="100%" border=0>
                <tr>         
                        <td align=center  colspan=2 size=21 border=0 height=7 >Slip Keluar Barang</td>
                </tr>            
                <tr>
                    <td width=25 >&nbsp;</td>
                    <td border=0 valign=top align=left size=9>'.$data->alamat_p1.'</td>
                </tr>
               
            </table>

            <table border="0">
                <tr>
                    <td colspan=6 style=bold size=9> Mohon dapat diberikan barang-barang tersebut dibawah ini.</td>
                </tr>
                <tr>
                    <td border=0 width=20>Kepada</td>
                    <td>:</td>
                    <td> '.$data->nama3.'</td>
                    <td width=80>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>SKB No.</td>
                    <td >
                        : '.$data->no_fkb.'
                    </td>
                <tr>
                    <td border=0>Bagian</td>
                    <td>:</td>
                    <td >'.$nama_dept.'</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>Tanggal</td>
                    <td >
                        : '.$data->tanggal_fkb.'
                    </td>     
                <tr>
                <tr>
                    <td border=0>Keterangan</td>
                    <td>:</td>
                    <td colspan=3>'.$data->keterangan.'</td>
                    <td>'.$is_images.'</td>     
                <tr>
                

            </table>';

    $txt2 ='';
    $p->setHeader($txt,1);
    $p->setFooter($txt2 );   
    $p->SetMargins(5,12,5,15);
    $p->AddPage('P');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');
    $p->setType('Inv_trans5.1');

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
    foreach ($secondlevel as $row) {
        $a=$row->no_fkb==$data->no_fkb;
        if ($a){
            $i++;
            $html .="<tr>
                        <td border=1 align=right size=7>".$i."</td>
                        <td border=1 align=right size=7>".$row->lokasi."</td>
                        <td border=1 align=center size=7>".$row->kode_barcode."</td>
                        <td border=1 align=left size=7>".$row->nama_barang."</td>
                        <td border=1 align=right size=7>".number_format($row->jumlah, 2 ,",", ".")."</td>
                        <td border=1 align=center size=7>".$row->satuan."</td>
                        <td border=1 align=right size=7>".$row->keterangan."</td>
                    </tr>";
        }
    }


    $html .="<tr>
                <td colspan=3 border=0001 align=left size=9 style=bold>Diperikas Oleh,</td>
                <td colspan=2 border=0000 align=left size=9 style=bold>Disetujui Oleh</td> 
                <td colspan=2 border=0100 align=left size=9 style=bold>Penerima</td> 
            </tr>
            <tr>
                <td colspan=4 height=20 border=0001 align=right size=20 style=bold>     </td>
                <td colspan=3 border=0100 align=left size=7 style=bold></td>      
            </tr>
            <tr>
                <td colspan=3 border=0011 align=left size=9 style=bold>KTU</td>
                <td colspan=2 border=0010 align=left size=9 style=bold>Ka. Gudang</td> 
                <td colspan=2 border=0110 align=left size=9 style=bold>".$data->nama3."</td>      
            </tr>
            <tr>
                <td colspan=6 border=0 align=left size=7 >Keterangan</td>    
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

    $p->htmltable($html);
}

$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan SKB'.$date.'.pdf','D');
}else{
$p->output('Laporan SKB'.$date.'.pdf','I');
}
?>