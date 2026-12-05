<?php 
ini_set('memory_limit', '-1');
ini_set('max_execution_time', 0);
//require_once(basu_url()'lib/pdf2.inc.php');
if ($export == 'excel'){
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=laporan detail retensi.xls");
}else{
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION
$_isW = 0;
if(isset($is_w)) {
    $_isW = $is_w;
}

$p = new PDF();
// Insert a dynamic image from a URL
//set header
$txt = '<table width="100%" align=center>
            <tr>
                <td colspan=5 align=center size=26 border=0>'.$judul.'</td>
            <tr>
            <tr>
                <td colspan=5 align=center size=9 border=0 height=10>'.$result[0]->nama_pt.'</td>
            <tr>
        </table>';

        $approved1='';
        $approved2='';
        $approved3='';
        $approved4='';
        $approved5='';

        if(trim($result[0]->id_approval1) != '' ){
            $this->tool_model->create_approved($result[0]->id_approval1,'Tgl:'.$result[0]->tgl_approval1);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved1 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }
        if(trim($result[0]->id_approval2) !=''){
            $this->tool_model->create_approved($result[0]->id_approval2,$result[0]->tgl_approval2);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved2 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }
        if(trim($result[0]->id_approval3) !=''){
            $this->tool_model->create_approved($result[0]->id_approval3,$result[0]->tgl_approval3);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved3 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }
        if(trim($result[0]->id_approval4) !=''){
            $this->tool_model->create_approved($result[0]->id_approval4,$result[0]->tgl_approval4);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved4 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }
        if(trim($result[0]->id_approval5) !=''){
            $this->tool_model->create_approved($result[0]->id_approval5,$result[0]->tgl_approval5);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved5 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }

$txt2 ='<table width="100%" border=1>
            <tr>
                <td border=1 align=center colspan=2 style=bold>Disetujui</td>
                <td border=1 align=center colspan=2 style=bold>Diperiksa</td>
                <td border=1 align=center  style=bold>Dibuat</td>
            </tr>
            <tr>
                <td border=1 height=30 align=center style=bold>'.$approved1.'</td>
                <td border=1 align=center style=bold>'.$approved2.'</td>
                <td border=1 align=center style=bold>'.$approved3.'</td>
                <td border=1 align=center style=bold>'.$approved4.'</td>
                <td border=1 align=center style=bold>'.$approved5.'</td>
            </tr>
            <tr>
                <td border=1101 align=center style=bold>'.$result[0]->nama_npk1.'</td>
                <td border=1101 align=center style=bold>'.$result[0]->nama_npk2.'</td>
                <td border=1101 align=center style=bold>'.$result[0]->nama_npk3.'</td>
                <td border=1101 align=center style=bold>'.$result[0]->nama_npk4.'</td>
                <td border=1101 align=center style=bold>'.$result[0]->nama_npk5.'</td>
            </tr>
            <tr>
                <td border=0111 align=center style=bold>'.$result[0]->jabatan1.'</td>
                <td border=0111 align=center style=bold>'.$result[0]->jabatan2.'</td>
                <td border=0111 align=center style=bold>'.$result[0]->jabatan3.'</td>
                <td border=0111 align=center style=bold>'.$result[0]->jabatan4.'</td>
                <td border=0111 align=center style=bold>'.$result[0]->jabatan5.'</td>
            </tr>
        </table>'; 

//set footer
$p->setType("spk_rpt4.2"); 
$p->setFooter($txt2);   
$p->setHeader($txt,$_isW);
$p->SetMargins(10,16,10,65);
$p->AddPage('L');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
}

//set table heading
$html = '
    <table width="100%"  >                           
        <tr>
            <td height=9 border=0 size=9 width=25>No. Retensi</td>
            <td width=2> : </td>
            <td border=0 size=9 width=135>'.$result[0]->no_retensi.'</td>
            <td height=9 border=0 size=9 width=25>Kontraktor</td>
            <td width=2> : </td>
            <td border=0 size=9>'.$result[0]->nama_kontraktor.'</td>
        </tr>
        <tr>
            <td height=9 border=0 size=9>No. SPK</td>
            <td> : </td>
            <td border=0 size=9 width=135>'.$result[0]->no_kontrak.'</td>
            <td height=9 border=0 size=9 width=25></td>
            <td width=2></td>
            <td border=0 size=9>'.$result[0]->alamat_1.'</td>
        </tr>
        <tr>
            <td height=9 border=0 size=9>Tgl. Retensi</td>
            <td> : </td>
            <td border=0 size=9 >'.date('d/m/Y',strtotime($result[0]->tgl_retensi)).'</td>
            <td height=9 border=0 size=9 width=25></td>
            <td width=2></td>
            <td border=0 size=9>'.$result[0]->alamat_2.'</td>
        </tr>
        <tr>
            <td height=9 border=0 size=9>Periode SPK</td>
            <td> : </td>
            <td border=0 size=9>'.date('d/m/y',strtotime($result[0]->tgl_mulai)) .' s/d '. date('d/m/y',strtotime($result[0]->tgl_akhir)).'</td>
            <td height=9 border=0 size=9 width=25></td>
            <td width=2></td>
            <td border=0 size=9>'.$result[0]->telpon.'</td>
        </tr>
        <tr>
            <td colspan=3 heigth=30></td>
        </tr>
        ';

$html .= '
    <table width="100%">                           
        <tr repeat >
            <td border=1101 align=center bgcolor="#86decf" size=9 width=10 style=bold>No.</td>
            <td border=1101 align=center bgcolor="#86decf" size=9 style=bold>No. BAHP</td>
            <td border=1101 align=center bgcolor="#86decf" size=9 style=bold>No. PP</td>
            <td border=1101 align=center bgcolor="#86decf" size=9 style=bold>Tgl. BAHP</td>
            <td border=1101 align=right bgcolor="#86decf" size=9 style=bold>Total BAHP</td>
            <td border=1101 align=right bgcolor="#86decf" size=9 style=bold>Jumlah Retensi</td>
        </tr>';

$i=1;
$total_retensi = 0;
$total_retensi_all = 0;
foreach ($result as $row) {

    if($row->persen_retensi <= 0) {
        $total_retensi = (10/100) * $row->jml_bahp;
    } else {
        $total_retensi = ($row->persen_retensi/100) * $row->jml_bahp;
    }
    $total_retensi_all += $total_retensi;
    $html .="<tr>
                <td border=1 size=9 align=center> ".$i."</td>
                <td border=1 size=9 align=center> ".$row->no_bahp."</td>
                <td border=1 size=9 align=center> ".$row->no_transaksi."</td>
                <td border=1 size=9 align=center> ".date('d/m/Y',strtotime($row->tgl_bapp))."</td>
                <td border=1 size=9 align=right> ".number_format($row->jml_bahp, 0, ",", ".")."</td>
                <td border=1 size=9 align=right> ".number_format($total_retensi, 0, ",", ".")."</td>
            </tr>";
            $i++;
} 

    //$total_ppn = 0.1 * $total_retensi_all;
    $grand_total = $total_retensi_all;
    $html .= "<tr>
                <td border=0100 size=9 align=right colspan=5 style=bold>Grand Total</td>
                <td border=0111 size=9 align=right style=bold> ".number_format($grand_total, 0, ",", ".")."</td>
              </tr>";     

if ($export == 'excel'){
    $html = str_replace('width=', '.', $html);
    echo $html;
}else{
    $p->htmltable($html);
    $date =  date('H:i');
    if($print == 'print'){
    $p->output('Laporan Detail Retensi'.$date.'.pdf','D');
    }else{
    $p->output('Laporan Detail Retensi'.$date.'.pdf','I');
    }
}
?>