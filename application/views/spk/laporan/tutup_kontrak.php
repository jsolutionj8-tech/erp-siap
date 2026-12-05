<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION
$_isW = 0;
if(isset($is_w)) {
    $_isW = $is_w;
}

$p = new PDF();

$is_images = '';
if ($result[0]->flag == '2') {
   $is_images = '<img align="right" src="./img/key_report.jpg" width=25 height=25>';
}


$txt = '<table width="100%" align=center>
            <tr>
                <td align=center size=20 border=0>Transaksi Tutup Kontrak</td>
            <tr>
            <tr>
                <td align=center size=12 border=0 width=200>'.$result[0]->nama_pt.'</td>
            </tr>
            <tr>
                <td height=10></td>
            </tr>
        </table>
        <table>
            <tr>
                <td size=9>No Transaksi </td>
                <td size=9>: '.$result[0]->no_tk.'</td>
            </tr>
            <tr>
                <td size=9>Tanggal Transaksi </td>
                <td size=9 >: '.$result[0]->tgl_tutup_kontrak.'</td>
            </tr>
            <tr>
                <td size=9>Lama Retensi</td>
                <td size=9>: '.$result[0]->lama_retensi.' hari'.'</td>
            </tr>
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
        if(trim($result[0]->id_approval4) !=''){
            $this->tool_model->create_approved($result[0]->id_approval4,'Tgl:'.$result[0]->tgl_approval4);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved4 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
        }
        if(trim($result[0]->id_approval5) !=''){
            $this->tool_model->create_approved($result[0]->id_approval5,'Tgl:'.$result[0]->tgl_approval5);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved5 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
        }
        
     $txt2 ='<table width="100%" border="1" cellspacing="0" cellpadding="0">
              <tr>
                <td colspan="2" align="center">Disetujui oleh</td>
                <td colspan="2" align="center">Diperiksa oleh</td>
                <td width="19%" align="center">Dibuat oleh</td>
              </tr>
              <tr>
                <td align=center width="18%" height=20>'.$approved1.'</td>
                <td align=center width="20%">'.$approved2.'</td>
                <td align=center width="19%">'.$approved3.'</td>
                <td align=center width="24%">'.$approved4.'</td>
                <td align=center>'.$approved5.'</td>
              </tr>
              <tr>
                <td border=1101 align=center style=bold>'.$result[0]->nama_npk1.'</span></td>
                <td border=1101 align=center style=bold>'.$result[0]->nama_npk2.'</td>
                <td border=1101 align=center style=bold>'.$result[0]->nama_npk3.'</td>
                <td border=1101 align=center style=bold>'.$result[0]->nama_npk4.'</td>
                <td border=1101 align=center style=bold style=bold>'.$result[0]->nama_npk5.'</td>
              </tr>
              <tr>
                <td border=0111 align=center>'.$result[0]->jabatan1.'</td>
                <td border=0111 align=center>'.$result[0]->jabatan2.'</td>
                <td border=0111 align=center>'.$result[0]->jabatan3.'</td>
                <td border=0111 align=center>'.$result[0]->jabatan4.'</td>
                <td border=0111 align=center>'.$result[0]->jabatan5.'</td>
              </tr>
            </table>';

$p->setHeader($txt,$_isW);
$p->setFooter($txt2);   
$p->SetMargins(5,12,5,65);
$p->AddPage('P','custom');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('spk_trans5');

$html = '
        <table width="100%"  border=1>                           
            <tr repeat >
                <td border=1 valign=middle align=center bgcolor="#86decf" size=9>No. Spk</td>
                <td border=1 valign=middle align=center bgcolor="#86decf" size=9>Tgl. Spk</td>
                <td border=1 valign=middle align=center bgcolor="#86decf" size=9>Kontraktor</td>
                <td border=1 valign=middle align=center bgcolor="#86decf" size=9>Pekerjaan</td>
                <td border=1 valign=middle align=center bgcolor="#86decf" size=9>Nama Proyek</td>
                <td border=1 valign=middle align=center bgcolor="#86decf" size=9>Masa Kontrak</td>
                <td border=1 valign=middle align=center bgcolor="#86decf" size=9 >Total Kontrak</td>
                <td border=1 valign=middle align=center bgcolor="#86decf" size=9 >Total BAHP</td>
            </tr>';

$i=1;
foreach ($result as $row){
    $html .= '<tr  >
                <td  border=1 valign=top align=center size=7 width=40>'.$row->no_kontrak.'</td>
                <td  border=1 valign=top align=center size=7 width=25>'.$row->tgl_kontrak.'</td>
                <td  border=1 valign=top align=left   size=7 >'.$row->nama_kontraktor.'</td>
                <td  border=1 valign=top align=left   size=7 >'.(isset($row->nama_kelompok) ? $row->nama_kelompok : '-').'</td>
                <td  border=1 valign=top align=center size=7 >'.$row->nama_proyek.'</td>
                <td  border=1 valign=top align=center size=7 width=25>'.$row->tgl_mulai.'<br>s/d<br>'.$row->tgl_akhir.'</td>
                <td  border=1 valign=top align=right  size=7 width=25>'.number_format($row->total_kontrak,'0',',','.').'</td>
                <td  border=1 valign=top align=right  size=7 width=20>'.number_format($row->total_bahp,'0',',','.').'</td>
             </tr>';
    $i++;
}

$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan Tutup Kontrak'.$date.'.pdf','D');
}else{
$p->output('Laporan Tutup Kontrak'.$date.'.pdf','I');
}
?>