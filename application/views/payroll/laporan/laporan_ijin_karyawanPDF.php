<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();
// Insert a dynamic image from a URL
//set header
foreach ($result as $row) {
        $txt = '<table width="100%" align=center>
                    <tr>
                        <td align=center size=12 border=0>FORM IJIN</td>
                    </tr>
                </table>
                <table width="100%" align=center>
                    <tr>
                        <td align=center size=12 border=0010></td>
                    </tr>
                </table>';

   $approved1='';
$approved2='';
$approved3='';
$approved4='';
if(trim($result[0]->id_approval1) != '' ){
    $this->tool_model->create_approved($result[0]->id_approval1,'Tgl:'.$result[0]->tgl_approval1);
    $path = "./barcode/approved.png";
    $data = file_get_contents($path);

    $base64 = base64_encode($data);
    $approved1 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
}
if(trim($result[0]->id_approval2) !=''){
    $this->tool_model->create_approved($result[0]->id_approval2,$result[0]->tgl_approval2);
    $path = "./barcode/approved.png";
    $data = file_get_contents($path);

    $base64 = base64_encode($data);
    $approved2 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
}
if(trim($result[0]->id_approval3) !=''){
    $this->tool_model->create_approved($result[0]->id_approval3,'Tgl:'.$result[0]->tgl_approval3);
    $path = "./barcode/approved.png";
    $data = file_get_contents($path);

    $base64 = base64_encode($data);
    $approved3 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
}


        $txt2 ='
               <table width="100%" border=1>
               <tr>
                    <td colspan=4 border=0 height=30></td>
               </tr>
                <tr>
                    <td border=1 align=center  style=bold>Disetujui</td>
                    <td border=1 align=center  style=bold>Disetujui</td>
                    <td border=1 align=center  style=bold>Pemohon</td>
                </tr>
                <tr>
                    <td border=1 height=20 align=center style=bold>'.$approved1.'</td>
                    <td border=1 align=center style=bold>'.$approved2.'</td>
                    <td border=1 align=center style=bold>'.$approved3.'</td>
                </tr>
                <tr>
                    <td border=1101 align=center style=bold>'.$result[0]->nama_setuju.'</td>
                    <td border=1101 align=center style=bold>'.$result[0]->nama_atasan.'</td>
                    <td border=1101 align=center style=bold>'.$result[0]->nama_pemohon.'</td>
                </tr>
                <tr>
                    <td border=0111 align=center style=bold>'.$result[0]->nama_jabatan_setuju.'</td>
                    <td border=0111 align=center style=bold>'.$result[0]->nama_jabatan_atasan.'</td>
                    <td border=0111 align=center style=bold>'.$result[0]->nama_jabatan_pemohon.'</td>
                </tr>
            </table>'; 
        $p->setHeader($txt);
        $p->setFooter($txt2); 
        $p->SetMargins(5,12,5,80);
        $p->AddPage('P','custom');
        $p->setfont('times','',10);
        $p->text(2,"",2,'C');
        $p->setType('Pay_trans2.6');
                //set table heading
        $html = '
            <table>
                <tr>
                    <td align=left  size=9 border=0 width="30px">NPK</td>
                    <td size=9>:</td>
                    <td size=9 width=20>'.$row->kode_npk1.'</td>
                    <td size=9 align=center></td>
                    <td size=9> - </td>
                    <td size=9>'.$row->nama_pemohon.'</td>
                    <td size=9 align=center width="35px"></td>
                    <td align=left  size=9 border=0 width="25px">DEPARTEMEN</td>
                    <td size=9>:</td>
                    <td size=9 width=10>'.$row->nama_departemen.'</td>
                </tr>
                <tr>
                    <td align=left  size=9 border=0>TGL SURAT</td>
                    <td size=9>:</td>
                    <td colspan=4 size=9>'.$row->tgl_surat.'</td>
                    <td size=9 align=center width="35px"></td>
                </tr>
                <tr>
                    <td align=left  size=9 border=0>TGL IJIN</td>
                    <td size=9>:</td>
                    <td colspan=5 size=9 style="bold">'.$row->tgl_awal.' s.d '.$row->tgl_akhir.'</td>
                    <td size=9 align=center width="35px"></td>
                </tr>
                <tr>
                    <td colspan=3 align=left  size=9 border=0>BERMAKSUD IJIN SELAMA</td>
                    <td size=9>:</td>
                    <td colspan=4 size=9 style="bold">'.$row->jumlah_hari.' Hari</td>
                <tr>
                <tr>
                    <td colspan=3 align=left  size=9 border=0>KEPERLUAN IJIN </td>
                    <td size=9>:</td>
                    <td colspan=4 size=9>'.$row->keterangan.'</td>
                <tr>
            </table>';

            //$total += $subtotal;
            $p->htmltable($html);
    }


$date =  date('H:i');
if($print == 'print'){
    $p->output('Form Ijin'.$date.'.pdf','D');
}else{
    $p->output('Form Ijin'.$date.'.pdf','I');
}
?>