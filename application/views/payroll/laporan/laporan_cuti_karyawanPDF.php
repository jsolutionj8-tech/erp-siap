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
$txt = '<table width="100%" align=center>
            <tr>
                <td align=center size=17 border=0>FORM CUTI</td>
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
                    <td border=1 align=center  style=bold>Diketahui</td>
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
$arr = array();
foreach ($result as $row) {
    if (!in_array($row->kode_npk1.'#'.$row->tgl_surat, $arr)) {
        $html = '
            <table width="100%">
                <tr>
                    <td style=bold align=left width=60  size=9 border=0>NPK</td>
                    <td colspan=6 size=9>:  '.$row->kode_npk1.'</td>
 
                </tr>
                <tr>
                    <td style=bold align=left    size=9 border=0>Nama</td>
                    <td colspan=6 size=9>:  '.$row->nama_pemohon.'</td>
 
                </tr>
                <tr>
                    <td style=bold align=left   size=9 border=0>Departemen</td>
                    <td colspan=6 size=9>:  '.$row->nama_departemen.'</td>
 
                </tr>
                
                <tr>
                    <td style=bold align=left   size=9 border=0>TGL SURAT</td>
                    <td size=9 colspan=2>: '.$row->tgl_surat.'</td>
       
                </tr>';
                

       // $jumlah_hari = 0;
       // $i = 1;
       // foreach ($result as $row1) {
            // if ($i == 1) {
                $html .= '<tr>
                            <td style=bold align=left  size=9 border=0>TGL CUTI</td>
                            <td colspan=6 size=9>:  '.$row->tgl_mulai.' s.d '.$row->tgl_akhir.'</td>
         
                        </tr>';
            // }else{
            //     $html .='<tr>
            //             <td align=left  size=9 border=0>&nbsp;</td>
            //             <td colspan=6 size=9>'.$row1->tgl_mulai.' s.d '.$row1->tgl_mulai.'</td>
            //             <td colspan=6 size=9>Periode '.$row1->periode_awal.' s.d '.$row1->periode_akhir.'</td>
            //         </tr>';   
            // }
            //$i++;
            //$jumlah_hari += intval($row1->jumlah_hari);
       // }

        $html .='<tr>
                <td style=bold align=left  size=9 border=0>BERMAKSUD CUTI SELAMA</td>
                <td size=9 >: '.$row->jumlah_hari.' Hari</td>
         
            </tr>
            <tr>
                <td style=bold align=left  size=9 border=0>KEPERLUAN CUTI </td>
                <td size=9>: '.$row->keterangan.'</td>
               
            </tr>
        </table>';

        //$total += $subtotal;
    array_push($arr, $row->kode_npk1.'#'.$row->tgl_surat);
    }
}

$p->htmltable($html);

$date =  date('H:i');
if($print == 'print'){
    $p->output('Form CUTI'.$date.'.pdf','D');
}else{
    $p->output('Form CUTI'.$date.'.pdf','I');
}
?>