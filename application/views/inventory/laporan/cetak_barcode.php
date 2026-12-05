<?php
   
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM


global $txt;
$print ="";
    ##PARAM VALIDATION

    $p = new PDF();
    // Insert a dynamic image from a URL

    //set header
    $txt = "hide";
    //set footer
    $txt2 = "hide"; 
    $p->setFooter($txt2);   
    $p->setHeader($txt);
    $p->SetMargins(0,0,0,0);
    $p->AddPage('P');
    $p->setfont('times','',10);
    $p->text(0,"",0,'C');
    $html = "<table width='100%'><tr>";
    $i=1;
    foreach ($barcode as $row){
        $this->inventory_model->create_barcode($row->kode_barcode,$row->nama_barang);
        $path = "./barcode/bar.png";
        $data = file_get_contents($path);

        $base64 = base64_encode($data);
        $kode = $row->kode_barcode;
        $name = $row->nama_barang;  
        if ( ($i % 3) == 1){
            $html .="<tr>
                    <td border=0 valign=middle align=center size=10  ><img src='data:image/png;base64,".$base64."' width=68 height=25></td>";

        }else if ( ($i % 3) == 0){
            $html .="<td border=0 valign=middle align=center size=10  ><img src='data:image/png;base64,".$base64."' width=68 height=25></td>
                    <tr><td height=1>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>";

        }else{
            $html .="<td border=0 valign=middle align=center size=10  ><img src='data:image/png;base64,".$base64."' width=68 height=25></td>";
        }      
        $i++;
    }

$p->ln(5);
//var_dump($html);
//die();
$p->htmltable($html);


$date =  date('d-m-Y');
if($print == 'print'){
    $p->output('idcard'.$date.'.pdf','D');
}else{
    $p->output('idcard'.$date.'.pdf','I');
}
?>