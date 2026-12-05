<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION
$_isW=0;
$aktif=1;
if(date('d/m/Y') > '31/05/2018') {
    $aktif = 0;
}
if(isset($is_w) && $aktif == 0) {
    $_isW = $is_w;
}

$p = new PDF();

$is_images = '';
if ($firstlevel[0]->flagheading == 't') {
   $is_images = '<img align="right" src="./img/key_report.jpg" width=25 height=25>';
}

if($firstlevel[0]->status_transaksi == 1){
    $title='Permohonan Penerimaan';
	$kepada ='Diterima dari';
}else{
    $title='Permohonan Pengeluaran';
	$kepada ='Dibayarkan kepada';
}
$data['site_id'] = $firstlevel[0]->kode_pt;
$data['site'] = $firstlevel[0]->kode_pt;
$site_name = $this->accounting_model->model_list_accounting_pt_name($data);
$site_fullname = $this->accounting_model->getSiteFullName($data['site']);
$txt = '<table width="100%" align=center>
            <tr>
                <td align=center  size=24 border=0>'.$title.'</td>
            <tr>
            <tr>
                <td  size=13 style=bold>'.$site_name[0]->nama_pt.'&nbsp;-&nbsp;'.$site_fullname['nama_pt'].'</td>
            </tr>    
        </table>
        <table>
            <tr>
                <td size=13>No Transaksi </td>
                <td size=13>: '.$firstlevel[0]->no_transaksi.'</td>
                <td>'.$is_images.'</td>
            </tr>
            <tr>
                <td size=13>Tanggal </td>
                <td size=13 colspan=2>: '.$firstlevel[0]->tgl_transaksi.'</td>
            </tr>
            <tr>
				<td size=13>'.$kepada.' </td>
				<td size=13 colspan=2>: '.$firstlevel[0]->kepada.'</td>
           </tr>
           <tr>
                <td size=13>No. Referensi </td>
                <td size=13 colspan=2>: '.$firstlevel[0]->no_referensi.'</td>
           </tr>
           <tr>
                <td size=13>Modul </td>
                <td size=13 colspan=2>: '.$firstlevel[0]->nama_modul.'</td>
           </tr>
			<tr>
				<td size=13>Keterangan</td>
				<td size=13>: '.$firstlevel[0]->keterangan.'</td>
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
$p->SetMargins(5,12,5,52);
$p->AddPage('L');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('act_trans1');
$html = '
        <table width="100%"  border=1>                           
            <tr repeat >
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=13 width=10>No</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=13 >Lokasi</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=13 >Account</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=13 >Aktivitas</td>
                <td  border=1 valign=middle align=center colspan=2 bgcolor="#86decf" size=13 width=90>Keterangan</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=13 >jumlah</td>
            </tr>
            
        ';
$total=0;
$i=1;
foreach ($secondlevel as $row){
    if ($row->status == 'K') {
        $total = $total - $row->jumlah;
        $txtJumlah = '('.number_format($row->jumlah,'2',',','.').')';
    }else{
        $txtJumlah = ' '.number_format($row->jumlah,'2',',','.').'&nbsp;';
        $total +=$row->jumlah;
    }
    $html .= '<tr  >
                <td  border=1 valign=middle align=right  size=12 width=10>'.$i.'</td>
                <td  border=1 valign=middle align=center  size=12 >'.$row->kode_lokasi.'</td>
                <td  border=1 valign=middle align=center  size=12 >'.$row->kode_perkiraan.'</td>
                <td  border=1 valign=middle align=center  size=12 >'.$row->kode_activity.'</td>
                <td  border=1011 valign=middle align=left size=12 width=90>'.$row->nama_perkiraan.'</td>
                <td border=1110></td>
                <td  border=1 valign=middle align=right  size=12 >'.$txtJumlah.'</td>
            </tr>';
    $i++;
    
}
    if ($total < 0) {
        $txtTotal = '('.number_format(abs($total),'2',',','.').')';
    }else{
        $txtTotal = ' '.number_format($total,'2',',','.').'&nbsp;';

    }
    if ($firstlevel[0]->tunai < 0) {
        $txtTunai = '('.number_format(abs($firstlevel[0]->tunai),'2',',','.').')';
     }else{
         $txtTunai = ' '.number_format($firstlevel[0]->tunai,'2',',','.').'&nbsp;';

     }
    if ($firstlevel[0]->total < 0) {
        $txtGrand = '('.number_format(abs($firstlevel[0]->total),'2',',','.').')';
    }else{
        $txtGrand = ' '.number_format($total,'2',',','.').'&nbsp;';

    }
 $html .= '<tr>
                <td  border=0 valign=middle align=left  size=12 width=10 colspan=5 style=bold> Terbilang : '.$this->tool_model->to_text($total).' rupiah</td>
                <td border=0010 style=bold size=12 align=right>TOTAL :</td>
                <td border=0010 style=bold size=12 align=right>'.$txtTotal.'</td>
            </tr>
            <tr>
                <td colspan=7 border=0></td>
            </tr>';
$html .="<table width=100%>
            <tr>
                <td border=0 rowspan=3 align=center valign=top width=30 size=12></td>
                <td border=0 colspan=3 size=12></td>
                <td align=right size=12 width=90 style=bold>TUNAI :</td>
                <td align=right size=12 style=bold border=0>".$txtTunai."</td>
            </tr>
            <tr>
                <td border=0 rowspan=2 width=20></td>
                <td border=0 rowspan=2 width=20></td>
                <td border=0 rowspan=2 width=20></td>
                <td align=right size=12 style=bold>CHEQUE/BG :</td>
                <td align=right size=12 style=bold border=0010>".number_format($firstlevel[0]->cheq,'2',',','.')."</td>
            </tr>
            <tr>
                <td align=right size=12 style=bold>JUMLAH :</td>
                <td align=right size=12 style=bold border=0010>".$txtGrand."</td>
            </tr>";
$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan PP'.$date.'.pdf','D');
}else{
$p->output('Laporan PP'.$date.'.pdf','I');
}
?>