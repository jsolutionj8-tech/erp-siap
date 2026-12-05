<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();



$is_images = '';
if ($first_level[0]->flag == '2') {
   $is_images = '<img align="right" src="./img/key_report.jpg" width=25 height=25>';
}



$txt = '<table width="100%" align=center>
            <tr>
                <td align=center  size=24 border=0>Revisi Budget</td>
            <tr>
            <tr>
                <td ></td>
            </tr>    
        </table>
        <table width=100% border="0">
            <tr>
                <td size=9 style="bold">No. Transaksi </td>
                <td size=9 style="bold" colspan="3">: '.$first_level[0]->no_transaksi.'</td>
                <td size=9 style="bold">Tanggal</td>
                <td size=9>:'.$first_level[0]->tgl_transaksi.'</td>
            </tr>
            <tr>
                <td size=9>Periode </td>
                <td size=9 colspan="2">: '.$this->tool_model->bulanIndo($first_level[0]->bulan).' '.$first_level[0]->tahun.'</td>
                <td size=9 style="bold">&nbsp; </td>
                <td size=9 colspan="2">'.$is_images.'</td>
            </tr>
            <tr>
                <td size=9>Keterangan </td>
                <td size=9 >: '.$first_level[0]->keterangan.'</td>
                <td size=9 style="bold"></td>
            </tr>

        </table>

      ';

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


     
           $txt2 ='<table width="100%" border=1>
            <tr>
                <td border=1 align=center  colspan=5 style=bold>Disetujui</td>
            </tr>
            <tr>
                <td border=1 height=30 align=center style=bold>'.$approved1.'</td>
                <td border=1 align=center style=bold>'.$approved2.'</td>
                <td border=1 align=center style=bold>'.$approved3.'</td>
                <td border=1 align=center style=bold>'.$approved4.'</td>
                <td border=1 align=center style=bold>'.$approved5.'</td>
            </tr>
            <tr>
                <td border=1101 align=center style=bold>'.$first_level[0]->nama_1.'</td>
                <td border=1101 align=center style=bold>'.$first_level[0]->nama_2.'</td>
                <td border=1101 align=center style=bold>'.$first_level[0]->nama_3.'</td>
                <td border=1101 align=center style=bold>'.$first_level[0]->nama_4.'</td>
                <td border=1101 align=center style=bold>'.$first_level[0]->nama_5.'</td>
            </tr>
            <tr>
                <td border=0111 align=center style=bold>'.$first_level[0]->bagian_1.'</td>
                <td border=0111 align=center style=bold>'.$first_level[0]->bagian_2.'</td>
                <td border=0111 align=center style=bold>'.$first_level[0]->bagian_3.'</td>
                <td border=0111 align=center style=bold>'.$first_level[0]->bagian_4.'</td>
                <td border=0111 align=center style=bold>'.$first_level[0]->bagian_5.'</td>
            </tr>
        </table>'; 
        
      
        
$p->setHeader($txt);
$p->setFooter($txt2);   
$p->SetMargins(5,12,5,60);
$p->AddPage('L');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('act_trans6');
$html = '
        <table width="100%"  border=1>                           
            <tr repeat >
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 rowspan=2 width=10>No</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 rowspan=2 >Kode Blok</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 rowspan=2 width=30>Aktifitas</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 rowspan=2 width=60>Nama</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 colspan=3>Budget</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 colspan=3>Revisi</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 rowspan=2 width=20>Total setelah revisi</td>
            </tr>
            <tr repeat >
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9  width=10>Qty</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9  width=30>Revisi</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9  width=30>Total</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=10>Qty</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=30>Harga</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9  width=30>Total </td>
            </tr>
            
        </table>';
$total_full=0;
$i=1;
$total = 0;
foreach ($second_level as $row){ 
        $html .= '<tr>
                    <td  border=1 valign=middle align=left  size=8 width=10>'.$i.'</td>
                    <td  border=1 valign=middle align=center  size=8 >'.$row->kode_blok.'</td>
                    <td  border=1 valign=middle align=center  size=8 >'.$row->kode_activity.'</td>
                    <td  border=1 valign=middle align=left  size=8 >'.$row->nama_activity.'</td>
                    <td  border=1 valign=middle align=right  size=8 >'.$row->qty_budget.'</td>
                    <td  border=1011 valign=middle align=right size=8>'.number_format($row->revisi_budget,'0',',','.').'</td>
                    <td  border=1011 valign=middle align=right size=8>'.number_format($row->total_budget,'0',',','.').'</td>
                    <td  border=1 valign=middle align=right  size=8 >'.$row->qty_revisi.'</td>
                    <td  border=1 valign=middle align=right  size=8 >'.number_format($row->harga_revisi,'0',',','.').'</td>
                    <td  border=1 valign=middle align=right  size=8 >'.number_format($row->total_revisi,'0',',','.').'</td>
                    <td  border=1 valign=middle align=right  size=8 >'.number_format($row->total_after_revisi,'0',',','.').'</td>
                </tr>';
        $i++;
        $total += $row->total_after_revisi;
        
}
 $html .= '<tr>
                   
                    <td  border=1 valign=middle align=right  size=9 style=bold colspan=10>Total Revisi</td>
                    <td  border=1 valign=middle align=right  size=9 style=bold >'.number_format($total,'0',',','.').'</td>
                </tr>';
$p->htmltable($html);



$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan revisi budget'.$date.'.pdf','D');
}else{
$p->output('Laporan revisi budget'.$date.'.pdf','I');
}
?>