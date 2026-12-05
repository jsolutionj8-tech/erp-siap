<?php
       
        
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
ini_set('memory_limit', '-1');

global $txt;
$print ="";
    ##PARAM VALIDATION

    $p = new PDF();
    // Insert a dynamic image from a URL

    //set header
    $txt = '<table width="100%" align=center>
                <tr>
            
                    <td align=center  size=25 border=0>Daftar Barang Inventory</td>
                <tr>
            </table>  ';
    //set footer
    $txt2 = "
        "; 
    $p->setType("inv_rpt6.1"); 
    $p->setFooter($txt2);   
    $p->setHeader($txt);
    $p->SetMargins(5,20,5,15);
    $p->AddPage('P');
    $p->setfont('times','',10);
    $p->text(0,"",0,'C');
    $html = "<table width='100%'>
                <tr repeat>
                    <td  height=9 border=1  bgcolor=#86decf valign=middle align=center width=5 size=9 width=3>No </td>
                    <td  border=1  bgcolor=#86decf valign=middle align=center size=9>Barcode </td>
                    <td  border=1  bgcolor=#86decf valign=middle align=left size=9>Kode </td>
                    <td  border=1  bgcolor=#86decf valign=middle size=9 align=left width=60>Nama Barang</td>
                    <td  border=1  bgcolor=#86decf size=9 valign=middle align=center>Satuan</td>
                    <td  border=1  bgcolor=#86decf size=9 valign=middle align=right>Stock</td>
                    <td  border=1  bgcolor=#86decf size=9 valign=middle align=right>Harga </td>
                    <td  border=1  bgcolor=#86decf size=9 valign=middle align=right>Total </td>
                    
                </tr>
            ";
       
    
$j=0;
$grand_total=0;    
foreach ($group_pt as $pt){
     $html .="  <tr>
                    <td border=1 size=9 height=9 colspan=8 valign=middle style=bold>PT. : ".$pt->kode_pt." --> ".$pt->nama_pt." </td>
                </tr>
                        ";
    $i=1;                    
    foreach ($group_jenis as $jns) {
        $jenis= $jns->kode_jenis;
        $a = $pt->kode_pt == $jns->kode_pt ;
        if ($a){
          $html .="<tr>
                    <td border=1 size=9 height=9 valign=middle style=bold align=right>".$i."</td>
                    <td border=1 size=9 height=9 valign=middle style=bold align=center>".$jenis."</td>
                    <td border=1 size=9 height=9 colspan=6 valign=middle style=bold align=left>".$jns->nama_jenis."</td>
                </tr>   ";  
            $i++;
            $total_jenis=0;
            foreach ($detail as $row){
                $site = $row->kode_pt;
                $dept = $row->dept;
                $jenis= $row->kode_jenis;
                $b = $site == $pt->kode_pt;
                $c = $jenis == $jns->kode_jenis;
                if($b && $c){
                    $path = site_url('tool/barcode/')."/".$row->kode_barcode;
                    $data = file_get_contents($path);

                    $base64 = base64_encode($data);
                    if ($dept == '1'){
                        $nama_dept ="TANAMAN";
                    }else if($dept == '2'){
                        $nama_dept ="TEKNIK";
                    }else if($dept == '3'){
                        $nama_dept ="UMUM";
                    }else if($dept == '4'){
                        $nama_dept ="PABRIK";
                    }else if($dept == '5'){
                        $nama_dept ="CSR";
                    }
                    $subtotal = $row->stok_akhir * $row->harga_pokok;
                    $total_jenis +=$subtotal;
                   
                    $html .="<tr>
                                <td border=1 size=7 height=70 colspan=2 valign=top ><img src='data:image/png;base64,".$base64."' width=50 height=10></td>
                                <td border=1 size=7 height=15 valign=middle align=center>".$row->kode_barcode."</td>
                                <td border=1 size=7 valign=middle >".$row->nama_barang."</td>
                                <td border=1 size=7 valign=middle align=center>".$row->satuan."</td>
                                <td border=1 size=7 valign=middle align=right>".number_format($row->stok_akhir,2,',','.')."</td>
                                <td border=1 size=7 valign=middle align=right>".number_format($row->harga_pokok,2,',','.')."</td>
                                <td border=1 size=7 valign=middle align=right>".number_format($subtotal,2,',','.')."</td>
                            </tr>";
                    $j++;  
                }
                          
                    
            }
            $grand_total += $total_jenis;
            $html .="<tr>
                        <td border=1011 size=9 height=9 colspan=7 valign=middle style=bold align=right>Total ".$jns->nama_jenis." Rp.</td>
                        <td border=1110 size=9 height=9 valign=middle style=bold align=right>".number_format($total_jenis,2,',','.')."</td>
                     </tr>";
        }
        
    }
    /*foreach ($detail as $row){
        $site = $row->kode_pt;
        $dept = $row->dept;
        $jenis= $row->kode_jenis;
        $path = site_url('tool/barcode/')."/".$row->kode_barcode;
        $data = file_get_contents($path);

        $base64 = base64_encode($data);
        if ($dept == '1'){
            $nama_dept ="TANAMAN";
        }else if($dept == '2'){
            $nama_dept ="TEKNIK";
        }else if($dept == '3'){
            $nama_dept ="UMUM";
        }else if($dept == '4'){
            $nama_dept ="PABRIK";
        }else if($dept == '5'){
            $nama_dept ="CSR";
        }
        $subtotal = $row->stok_akhir * $row->harga_pokok;
        $total +=$subtotal;
       
        $html .="<tr>
                    <td border=1 size=7 height=70 colspan=2 valign=top ><img src='data:image/png;base64,".$base64."' width=50 height=10></td>
                    <td border=1 size=7 height=15 valign=middle align=center>".$row->kode_barcode."</td>
                    <td border=1 size=7 valign=middle >".$row->nama_barang."</td>
                    <td border=1 size=7 valign=middle align=center>".$row->satuan."</td>
                    <td border=1 size=7 valign=middle align=right>".$row->stok_akhir."</td>
                    <td border=1 size=7 valign=middle align=right>".$row->harga_pokok."</td>
                    <td border=1 size=7 valign=middle align=right>".$subtotal."</td>
                </tr>";
        $lastSite  = $site;
        $lastDept  = $dept;
        $lastJenis = $jenis;
        $j++;
        if ($j == count($detail)){
              $html .="  <tr>
                            <td border=1011 size=9 height=9 colspan=7 valign=middle style=bold align=right>Total ".$row->nama_jenis." Rp.</td>
                            <td border=1110 size=9 height=9 valign=middle style=bold align=right>".number_format($total,0,',','.')."</td>
                        </tr>";
        }
            
    }
     $html .="  <tr>
                    <td border=1011 size=9 height=9 colspan=7 valign=middle style=bold align=right>Total ".$nama_dept." Rp.</td>
                    <td border=1110 size=9 height=9 valign=middle style=bold align=right>".number_format($total,0,',','.')."</td>
                </tr>";
    

    $html .="</table>";*/
}
 $html .="  <tr>
                    <td border=1011 size=9 height=9 colspan=7 valign=middle style=bold align=right>Grand Total Rp.</td>
                    <td border=1110 size=9 height=9 valign=middle style=bold align=right>".number_format($grand_total,0,',','.')."</td>
                </tr>";   
$p->htmltable($html);


$date =  date('d-m-Y');
if($print == 'print'){
    $p->output('Laporan Barang Inventory'.$date.'.pdf','D');
}else{
    $p->output('Laporan Barang Inventory'.$date.'.pdf','I');
}
?>
