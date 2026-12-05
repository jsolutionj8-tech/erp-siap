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
            
                    <td align=center  size=25 border=0>Daftar Barang Asset</td>
                <tr>
            </table>  ';
    //set footer
    $txt2 = "
        "; 
    $p->setType("inv_master4"); 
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
                    <td  border=1  bgcolor=#86decf valign=middle size=9 align=left width=70>Nama Barang</td>
                    <td  border=1  bgcolor=#86decf size=9 valign=middle align=center>STS</td>
                    <td  border=1  bgcolor=#86decf size=9 valign=middle align=center>Tgl Beli</td>
                    <td  border=1  bgcolor=#86decf size=9 valign=middle align=center>PIC </td>
                    <td  border=1  bgcolor=#86decf size=9 valign=middle align=center>Suplier</td>
                    <td  border=1  bgcolor=#86decf size=9 valign=middle align=right>Harga </td>
                    
                </tr>
            ";
    $lastSite="";
    $lastDept="";
    $lastJenis="";        
    $i=1;
    $j=0;
    $total=0;
    foreach ($detail as $row){
        $site = $row->kode_pt;
        $dept = $row->dept;
        $jenis= $row->kode_jenis;
        $status= $row->status_asset;
        $this->inventory_model->create_barcode($row->kode_barcode,$row->nama_barang);
        $path = "./barcode/bar.png";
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

        if ($status == '1'){
            $nama_sts ="BAIK";
        }else if($dept == '2'){
            $nama_sts ="REPAIR";
        }else if($dept == '3'){
            $nama_sts ="RUSAK";
        }else if($dept == '4'){
            $nama_sts ="HILANG";
        }else{
            $nama_sts ="UNDEFINED";
        }

        
        $total +=$row->harga_asset;
        if ($lastSite != $site && $lastDept!=$dept && $lastJenis!=$jenis){
            $html .="   <tr>
                            <td border=1 size=8 height=9 colspan=9 valign=middle style=bold>PT. : ".$row->kode_pt." --> ".$row->nama_pt." </td>
                        </tr>
                         <tr>
                            <td border=1 size=8 height=9 colspan=9 valign=middle style=bold>Department : ".$row->dept." --> ".$nama_dept."</td>
                        </tr>
                        <tr>
                            <td border=1 size=8 height=9 valign=middle style=bold align=right>".$i."</td>
                            <td border=1 size=8 height=9 valign=middle style=bold align=center>".$jenis."</td>
                            <td border=1 size=8 height=9 colspan=7 valign=middle style=bold align=left>".$row->nama_jenis."</td>
                        </tr>";
            $i++;
        }
        $html .="<tr>
                    <td border=1 size=7 height=70 colspan=2 valign=top ><img src='data:image/png;base64,".$base64."' width=35 height=10></td>
                    <td border=1 size=7 height=15 valign=middle align=center>".$row->kode_barcode."</td>
                    <td border=1 size=7 valign=middle >".$row->nama_barang."</td>
                    <td border=1 size=7 valign=middle align=center>".$nama_sts."</td>
                    <td border=1 size=7 valign=middle align=center>".$row->tgl_beli."</td>
                    <td border=1 size=7 valign=middle align=center>".$row->nama_pic."</td>
                    <td border=1 size=7 valign=middle align=center>".$row->nama_suplier."</td>
                    <td border=1 size=7 valign=middle align=right>".number_format($row->harga_asset,0,',','.')."</td>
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
    

    $html .="</table>";
$p->ln(5);
$p->htmltable($html);


$date =  date('d-m-Y');
if($print == 'print'){
    $p->output('Laporan Barang Inventory'.$date.'.pdf','D');
}else{
    $p->output('Laporan Barang Inventory'.$date.'.pdf','I');
}
?>
