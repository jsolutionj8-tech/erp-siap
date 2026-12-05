<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;

if(!($export == 'excel')){
   $print ="";
    ##PARAM VALIDATION
   $p = new PDF(); 
}

foreach($firstlevel as $data){
    $is_images = '';
    if ($data->flag == 2) {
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
    $txt = '<table width="100%">
                <tr> 
                    <td width=30>&nbsp;</td>
                    <td border=0 align=left size=9>'.$data->kode_pt.'</td>
                    <td rowspan=4 border=1 align=center valign=middle size=17 width=80>TANDA TERIMA GUDANG</td>
                </tr>
                <tr>
                    <td>&nbsp;</td>
                    <td border=0 align=left size=9>'.$data->nama_pt.'</td>
                </tr>
                <tr>
                    <td>&nbsp;</td>
                    <td border=0 align=left size=9>'.$data->alamat_p1.'</td>
                </tr>
                <tr>
                    <td>&nbsp;</td>
                    <td border=0 align=left size=9>'.$data->alamat_p2.'</td>
                </tr>
            </table>

            <table border="0">
                <tr>
                    <td></td>
                </tr>
                <tr>
                    <td border=0 width=20>Tanggal TTG</td>
                    <td>:</td>
                    <td>'.$data->tanggal_ttg.'</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td width=54></td>
                    <td rowspan=5 border=1 width=80 size=9>
                        '.$data->nama_suplier.'
                        <br>'.trim($data->alamat_1.' '.$data->alamat_2).'
                        <br>Telp. '.trim($data->telpon).'
                    </td>
                <tr>
                    <td border=0>TTG No.</td>
                    <td>:</td>
                    <td colspan=3>'.$data->no_ttg.'</td>
                    <td>'.$is_images.'</td>     
                <tr>
                <tr>
                    <td border=0>PO No.</td>
                    <td>:</td>
                    <td colspan=3>'.$data->no_po.'</td>
                    <td></td>     
                <tr>
                <tr>
                    <td border=0>Bagian</td>
                    <td>:</td>
                    <td colspan=3>'.$nama_dept.'</td>
                    <td></td>     
                <tr>
                <tr>
                    <td border=0>Keterangan</td>
                    <td>:</td>
                    <td colspan=3>'.$data->keterangan.'</td>
                    <td></td>     
                <tr>

            </table>';

    $txt2 ='';
    $p->setHeader($txt,1);
    $p->setFooter($txt2 );   
    $p->SetMargins(5,12,5,15);
    $p->AddPage('P');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');
    $p->setType('Inv_trans3.2');

    //set table heading
    $html = '
        <table width="100%"  >                           
            <tr repeat>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=5>No.</td>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=30>Kode</td>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=80>Nama Barang</td>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>Qty</td>
                <td valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=10>Unit</td>
                <td valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=30>Keterangan</td>
            </tr>';
    $i= 0;

    $sub_total = 0;
    $disc = 0;
    $biaya_kirim = 0;
    $total = 0;
    foreach ($secondlevel as $row) {

        $a=$row->no_ttg==$data->no_ttg;

        if($a){
            $i++;
       
            $html .="<tr>
                        <td border=1 align=right size=7>".$i."</td>
                        <td border=1 align=center size=7>".$row->kode_barcode."</td>
                        <td border=1 align=left size=7>".$row->nama_barang."</td>
                        <td border=1 align=right size=7>".number_format($row->jumlah, 2 ,",", ".")."</td>
                        <td border=1 align=center size=7>".$row->satuan."</td>
                        <td border=1 align=right size=7>".$row->keterangan."</td>
                    </tr>";
        }
    }


    $html .="<tr>
                       <td colspan=2 border=0001 align=left size=9 style=bold>Disetujui Oleh,</td>
                <td  border=0 align=left size=9 style=bold>Diterima Oleh</td>    
                   <td colspan=3 border=0110 align=center size=25 style=bold rowspan=3 ></td>
         
            </tr>
            <tr>
                <td colspan=2 height=20 border=0001 align=left size=7 style=bold></td>
                <td  border=0 align=left size=7 style=bold></td>      
            </tr>
            <tr>
                <td colspan=2 border=0011 align=left size=9 style=bold>KTU</td>
                <td  border=0010 align=left size=9 style=bold>Ka. Gudang</td>      
            </tr>
            <tr>
                <td colspan=6 border=0 align=left size=7 >Keterangan</td>    
            </tr>
            <tr>
                <td  border=0 align=left size=7 >Putih</td>   
                <td colspan=5 border=0 align=left size=7 >: Supplier</td>    
            </tr>
             <tr>
                <td  border=0 align=left size=7 >Biru</td>   
                <td colspan=5 border=0 align=left size=7 >: Accounting</td>    
            </tr>
             <tr>
                <td  border=0 align=left size= >Kuning</td>   
                <td colspan=5 border=0 align=left size=7 >: File Gudang</td>    
            </tr>
        </table>";

    $html .= '';
    $p->htmltable($html);
}



$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan PO'.$date.'.pdf','D');
}else{
$p->output('Laporan PO'.$date.'.pdf','I');
}
?>