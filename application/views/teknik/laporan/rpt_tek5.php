<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();


$txt = '<table width="100%" border=0>
            <tr>         
                    <td align=center  colspan=2 size=21 border=0 height=7 >Transaksi Operasional Teknik</td>
            </tr> 
            <tr><td>&nbsp;</td></tr>           
        </table>

        <table width="100%" border="0">
            <tr>
                <td width=20>PT / Site</td>
                <td width=5>:</td>
                <td>'.$firstlevel[0]->nama_pt.'</td>
            </tr>
            <tr>
                <td>Asset</td>
                <td>:</td>
                <td >
                    '.$firstlevel[0]->no_asset.' - '.$firstlevel[0]->nama_asset.'
                </td>       
            </tr>
            <tr>
                <td>Tgl Transaksi</td>
                <td>:</td>
                <td>'.$firstlevel[0]->tgl_transaksi.'</td>  
            </tr>
        </table>';

        $approved1='';
        $approved2='';
        $approved3='';
        $approved4='';

        if(trim($firstlevel[0]->id_approval1) != '' ){
            $this->tool_model->create_approved($firstlevel[0]->id_approval1,'Tgl:'.$firstlevel[0]->tgl_approval1);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved1 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }
        if(trim($firstlevel[0]->id_approval2) !=''){
            $this->tool_model->create_approved($firstlevel[0]->id_approval2,$firstlevel[0]->tgl_approval2);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved2 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }
        if(trim($firstlevel[0]->id_approval3) !=''){
            $this->tool_model->create_approved($firstlevel[0]->id_approval3,'Tgl:'.$firstlevel[0]->tgl_approval3);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved3 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }
        if(trim($firstlevel[0]->id_approval4) !=''){
            $this->tool_model->create_approved($firstlevel[0]->id_approval4,'Tgl:'.$firstlevel[0]->tgl_approval4);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved4 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }



           $txt2 ='<table width="100%" border=1>
            <tr>
                <td border=1 align=center style=bold>Disetujui</td>
                <td border=1 align=center colspan=2 style=bold>Diperiksa</td>
                <td border=1 align=center style=bold>Dibuat</td>
            </tr>
            <tr>
                <td border=1 height=30 align=center style=bold>'.$approved1.'</td>
                <td border=1 align=center style=bold>'.$approved2.'</td>
                <td border=1 align=center style=bold>'.$approved3.'</td>
                <td border=1 align=center style=bold>'.$approved4.'</td>
            </tr>
            <tr>
                <td border=1101 align=center style=bold>'.$firstlevel[0]->nama_npk1.'</td>
                <td border=1101 align=center style=bold>'.$firstlevel[0]->nama_npk2.'</td>
                <td border=1101 align=center style=bold>'.$firstlevel[0]->nama_npk3.'</td>
                <td border=1101 align=center style=bold>'.$firstlevel[0]->nama_npk4.'</td>
            </tr>
            <tr>
                <td border=0111 align=center style=bold>'.$firstlevel[0]->jabatan1.'</td>
                <td border=0111 align=center style=bold>'.$firstlevel[0]->jabatan2.'</td>
                <td border=0111 align=center style=bold>'.$firstlevel[0]->jabatan3.'</td>
                <td border=0111 align=center style=bold>'.$firstlevel[0]->jabatan4.'</td>
            </tr>
        </table>'; 
     
        
      $p->setHeader($txt);
$p->setFooter($txt2); 
$p->SetMargins(5,12,5,60);
$p->AddPage('L');
$p->text(2,"",2,'C');
$p->setType('rpt_tek5');

// //set table heading
$html = '
    <table width="100%"  >                           
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 rowspan=2 width=5>No.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 rowspan=2 width=10>Lokasi</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 rowspan=2 width=5>TM</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 rowspan=2 width=50>Pekerjaan</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 rowspan=2 width=30>No. SKB</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 rowspan=2 width=30>Nama Barang</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 rowspan=2 width=10>Qty</td>
            <td valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=10>HM/KM Awal</td>
            <td valign=middle align=center border=1 bgcolor="#86DECF" size=9 rowspan=2 width=10>Hasil</td>
            <td valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=10>Jam Awal</td>
            <td valign=middle align=center border=1 bgcolor="#86DECF" size=9 rowspan=2 width=10>Total Jam</td>
            
        </tr>
        <tr repeat>
            <td valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=10>HM / KM Akhir</td>
            <td valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=10>Jam Akhir</td>
            
        </tr>';
$i= 0;
foreach ($firstlevel as $row) {
    $i++;
    if(trim($row->tm) == '-2'){
        $tm = 'TBM 1';
    }else if(trim($row->tm) == '-1'){
        $tm = 'TBM 2';
    }else if(trim($row->tm) == '0'){
        $tm = 'TBM 3';
    }else{
        $tm = 'TM '+$row->tm;
    }
    $html .="<tr>
                <td border=1 rowspan=2  align=right size=7>".$i."</td>
                <td border=1 rowspan=2  align=center size=7>".$row->lokasi."</td>
                <td border=1 rowspan=2  align=center size=7>".$tm."</td>
                <td border=1 rowspan=2  align=center size=7>".$row->nama_item."</td>
                <td border=1 rowspan=2  align=left size=7>".$row->no_skb."</td>
                <td border=1 rowspan=2  align=left size=7>".$row->nama_barang."</td>
                <td border=1 rowspan=2  align=left size=7>".$row->satuan."</td>
                <td border=1 align=right size=7>".$row->hm_awal."</td>
                <td border=1 rowspan=2 align=right size=7>".$row->hm_hasil."</td>
                <td border=1 align=center size=7>".$row->jam_awal."</td>
                <td border=1 rowspan=2 align=center size=7>".$row->jam_hasil."</td>

            </tr>
            <tr>
                <td border=1 align=right size=7>".$row->hm_akhir."</td>
                <td border=1 align=center size=7>".$row->jam_akhir."</td></tr>";
}

$html .="</table>";

$html .= '';

$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan PPB'.$date.'.pdf','D');
}else{
$p->output('Laporan PPB'.$date.'.pdf','I');
}
?>