<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION
$_isW=0;
if(isset($is_w)) {
    $_isW = $is_w;
}

$p = new PDF();

$data['site_id'] = $firstlevel[0]->kode_pt;
$data['site'] = $firstlevel[0]->kode_pt;
$site_name = $this->accounting_model->model_list_accounting_pt_name($data);
$site_fullname = $this->accounting_model->getSiteFullName($data['site']);
$txt = '<table width="100%" align=center>
            <tr>
                <td align=center  size=24 border=0>Jurnal Memorial</td>
            <tr>
            <tr>
                <td  size=14 style=bold>'.$site_name[0]->nama_pt.'&nbsp;-&nbsp;'.$site_fullname['nama_pt'].'</td>
            </tr>    
        </table>
        <table>
            <tr>
                <td size=14>No Jurnal</td>
                <td size=14>: '.$firstlevel[0]->no_jurnal.'</td>
                <td></td>
            </tr>
            <tr>
                <td size=14>Tgl. jurnal </td>
                <td size=14 colspan=2>: '.$firstlevel[0]->tgl_jurnal.'</td>
            </tr>
            <tr>
                <td size=14>No. Referensi </td>
                <td size=14 colspan=2>: '.$firstlevel[0]->no_referensi.'</td>
            </tr>
            <tr>
                <td size=14>Keterangan</td>
                <td size=14 colspan=2>: '.$firstlevel[0]->keterangan.'</td>
            </tr>
        </table>

      ';
$approved1='';
        $approved2='';
        $approved3='';
        $approved4='';
        $approved5='';
        if(trim($firstlevel[0]->id_approval1) != '' ){
            $this->tool_model->create_approved($firstlevel[0]->id_approval1,'Tgl:'.$firstlevel[0]->tgl_approval1);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved1 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
        }
        if(trim($firstlevel[0]->id_approval2) !=''){
            $this->tool_model->create_approved($firstlevel[0]->id_approval2,$firstlevel[0]->tgl_approval2);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved2 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
        }
        if(trim($firstlevel[0]->id_approval3) !=''){
            $this->tool_model->create_approved($firstlevel[0]->id_approval3,'Tgl:'.$firstlevel[0]->tgl_approval3);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved3 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
        }
        if(trim($firstlevel[0]->id_approval4) !=''){
            $this->tool_model->create_approved($firstlevel[0]->id_approval4,'Tgl:'.$firstlevel[0]->tgl_approval4);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved4 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
        }
$txt2 ='
       <table width="100%" border=1>
        <tr>
            <td border=1 align=center colspan=3 style=bold>Disetujui</td>
            <td border=1 align=center style=bold>Dibuat</td>
        </tr>

        <tr>
            <td border=1 height=15 align=center style=bold>'.$approved1.'</td>
            <td border=1 align=center style=bold>'.$approved2.'</td>
            <td border=1 align=center style=bold>'.$approved3.'</td>
            <td border=1 align=center style=bold>'.$approved4.'</td>

        </tr>
        <tr>
            <td border=1101 align=center style=bold>'.$firstlevel[0]->nama1.'</td>
            <td border=1101 align=center style=bold>'.$firstlevel[0]->nama2.'</td>
            <td border=1101 align=center style=bold>'.$firstlevel[0]->nama3.'</td>
            <td border=1101 align=center style=bold>'.$firstlevel[0]->nama4.'</td>

        </tr>
        <tr>
            <td border=0111 align=center style=bold>'.$firstlevel[0]->bagian_1.'</td>
            <td border=0111 align=center style=bold>'.$firstlevel[0]->bagian_2.'</td>
            <td border=0111 align=center style=bold>'.$firstlevel[0]->bagian_3.'</td>
            <td border=0111 align=center style=bold>'.$firstlevel[0]->bagian_4.'</td>

        </tr>
    </table>';
$p->setHeader($txt,$_isW);
$p->setFooter($txt2);   
$p->SetMargins(5,12,5,50);
$p->AddPage('L');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('act_trans3');
$html = '
        <table width="100%"  border=1>                           
            <tr repeat >
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=13 width=10>No</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=13 >Lokasi</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=13 >Account</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=13 >Aktivitas</td>
                <td  border=1 valign=middle align=center     bgcolor="#86decf" size=13 width=70>Keterangan</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=13 width=30>Debet</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=13 width=30>Kredit</td>
            </tr>
            
        </table>';
$totalDebit=0;
$totalKredit=0;
$i=1;
foreach ($secondlevel as $row){
    $kode_perkiraan = "";
        $string = str_split($row->kode_perkiraan);
        foreach ($string as $key => $value) {
            if ($key == 0 || $key == 1) {
                $kode_perkiraan .= $value.'-';
            }else{
                if ($key+1 == 4 || $key+1 == 6) {
                    $kode_perkiraan .= $value.'-';
                }else{
                    $kode_perkiraan .= $value;
                }
            }
        }

        $kode_activity="";
        $string = str_split($row->kode_activity);
        foreach ($string as $key => $value) {
            if ($key == 0 ) {
                $kode_activity .= $value.'-';
            }else{
                if ($key+1 == 3 || $key+1 == 5 | $key+1 == 7) {
                    $kode_activity .= $value.'-';
                }else{
                    $kode_activity .= $value;
                }
            }
        }
    $html .= '<tr  >
                <td  border=1 valign=middle align=right  size=12 width=10>'.$i.'</td>
                <td  border=1 valign=middle align=center  size=12 >'.$row->kode_lokasi.'</td>
                <td  border=1 valign=middle align=center  size=12 >'.$kode_perkiraan.'</td>
                <td  border=1 valign=middle align=center  size=12 >'.$kode_activity.'</td>
                <td  border=1011 valign=middle align=left size=12 >'.$row->nama_perkiraan.'</td>
  
                <td  border=1 valign=middle align=right  size=12 >'.number_format($row->jumlah_debet,'0',',','.').'</td>
                <td  border=1 valign=middle align=right  size=12 >'.number_format($row->jumlah_kredit,'0',',','.').'</td>
            </tr>';
    $i++;
    $totalDebit +=$row->jumlah_debet;
    $totalKredit +=$row->jumlah_kredit;
}
 $html .= '<tr>
                <td border=0 style=bold size=12 align=right colspan=5>TOTAL :</td>
                <td border=0010 style=bold size=12 align=right>'.number_format($totalDebit,'0',',','.').'</td>
                <td border=0010 style=bold size=12 align=right>'.number_format($totalKredit,'0',',','.').'</td>
            </tr>
            <tr>
                <td colspan=7 border=0></td>
            </tr>';

$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan PP'.$date.'.pdf','D');
}else{
$p->output('Laporan PP'.$date.'.pdf','I');
}
?>