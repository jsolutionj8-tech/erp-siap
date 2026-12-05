<?php 
ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
// print_r($first_level[0]);
$date =  date('H:i');
// die();
if($export != 'excel'){
    global $txt;
    $print ="";
    ##PARAM VALIDATION
    $p = new PDF();
}


//set header
foreach ($first_level as $row1) {
    // Insert a dynamic image from a URL
    $is_images = '';
    if (strlen($row1->flag) == 2) {
       $is_images = '<img align="right" src="./img/key_report.jpg" width=25 height=25>';
    }
    if ($row1->tgl_posting !=''){
        $status = 'CLOSED';
    }else{
        $status = 'OPEN';
    }
    $txt = '<table width="100%" align=center>
                <tr>
                    <td align=center  size=22 colspan="3" >PERMOHONAN PERMINTAAN BARANG</td>
                </tr>
                <tr>
                    <td width=24>&nbsp;</td>
                    <td align=left></td>
                    <td align=right>'.$is_images.'</td>
                </tr>
            </table>';
    $approved1='';
        $approved2='';
        $approved3='';
        $approved4='';
        $approved5='';
        if(trim($first_level[0]->id_approval1) != '' ){
            $this->tool_model->create_approved($first_level[0]->id_approval1,'Tgl:'.$first_level[0]->tgl_approval1);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved1 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }
        if(trim($first_level[0]->id_approval2) !=''){
            $this->tool_model->create_approved($first_level[0]->id_approval2,$first_level[0]->tgl_approval2);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved2 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }
        if(trim($first_level[0]->id_approval3) !=''){
            $this->tool_model->create_approved($first_level[0]->id_approval3,'Tgl:'.$first_level[0]->tgl_approval3);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved3 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }
        if(trim($first_level[0]->id_approval4) !=''){
            $this->tool_model->create_approved($first_level[0]->id_approval4,'Tgl:'.$first_level[0]->tgl_approval4);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved4 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }
        if(trim($first_level[0]->id_approval5) !=''){
            $this->tool_model->create_approved($first_level[0]->id_approval5,'Tgl:'.$first_level[0]->tgl_approval5);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved5 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }

    //set footer
    $txtFooter = '
    <table width="100%">
        <tr>
            <td align=left height="10px;" style="bold">Purpose / Location Of Use : <br>'.$row1->nama_pt.'</td>
            <td align=center>'.$approved1.'</td>
            <td align=center>'.$approved2.'</td>
            <td align=center>'.$approved3.'</td>
            <td align=center>'.$approved4.'</td>
            <td align=center>'.$approved5.'</td>
        <tr>
        <tr>
            <td align=center size=9 width="55"></td>
            <td align=left size=9>'.$row1->nama_dir.' <br>'.$row1->bagian_dir.'</td>
            <td align=left size=9>'.$row1->nama_gm.' <br>'.$row1->bagian_gm.'</td>
            <td align=left size=9>'.$row1->nama_fc.' <br>'.$row1->bagian_fc.'</td>
            <td align=left size=9>'.$row1->nama_mng.' <br>'.$row1->bagian_mng.'</td>
            <td align=left size=9>'.$row1->nama_req.' <br>'.$row1->bagian_req.'</td>           
            
            
            
        <tr>
    </table>  ';
    if($export == 'excel'){
        header("Content-type: application/vdn-ms-excel");
        header("Content-Disposition: attachment; filename=Laporan Detail PPB ".$date.".xls");
    }else{
        $p->setHeader($txt);
        $p->setFooter($txtFooter); 
        //$p->SetMargins(5,12,5,50);
        $p->SetMargins(5,6,5,50);
        $p->AddPage('L');
        $p->setfont('times','',10);
        $p->text(2,"",2,'C');
        $p->setType('Inv_rep1.2');
    }


    $html = '
        <table width="100%" border=1>                           
            <tr repeat>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9>No.</td>
                <td border=1 align=middle align=center bgcolor="#86DECF" size=9 width=50>Kode Barcode</td>
                <td border=1 align=middle align=center bgcolor="#86DECF" size=9 width=50>Nama Barang</td>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Qty</td>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>Satuan</td>
            </tr>';
            
    $i = 0;
    $html .="<tr>
                <td border=1011 colspan=2 align=left size=8 width=5 style='bold'>PPB.NO : ".$row1->no_ppb."</td>
                <td border=1000  align=left size=8 width=5 style='bold'>Date : ".$row1->tgl_ppb."</td>
                <td border=1110  align=left size=8 width=5 style='bold'>Status : ".$status."</td>
            </tr>";
          
    foreach ($second_level as $row) {
        # code...
        if ($row1->no_ppb == $row->no_ppb) {
            $i++;

            $html .="<tr>
                        <td border=1 align=right size=7 width=5>".$i."</td>
                        <td border=1 align=center size=7 width=10>".$row->kode_barcode."</td>
                        <td border=1 align=center size=7 width=10>".$row->nama_barang."</td>
                        <td border=1 align=right size=7>".number_format($row->jumlah, 2, ",", ".")."</td>
                        <td border=1 align=center size=7 width=10>".$row->satuan."</td>
                    </tr>";
        }
    }

    $html .="";
    $html .="</table>";
    $html .= "<table>
                <tr>
                    <td style='bold' size=10> KETERANGAN : ".$row1->keterangan."</td>
                    <td></td>
                </tr>
              </table>";
    if(!($export == 'excel')){
        $p->htmltable($html);
    }else{
        $html = str_replace("width=",".",$html);
        echo $html;
    }
    
}
if(!($export == 'excel'))
{
    if($print == 'print'){
        $p->output('Laporan Detail PPB'.$date.'.pdf','D');
    }else{
        $p->output('Laporan Detail PPB'.$date.'.pdf','I');
    }
}

?>