<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$date =  date('H:i');
// Insert a dynamic image from a URL

$txt = '<table width="100%" align=center>
            <tr>
                <td align=center  colspan=7 size=24 border=0><h2>History Dokumen</h2></td>
            <tr>
            <tr>
                <td align=left  size=18 border=0></td>
            <tr>
        </table>

      ';

if($export == 'excel'){
    header("Content-type: application/vdn-ms-excel");
    header("Content-Disposition: attachment; filename= Laporan Empty ".$date.".xls");
    $hg ='';
}else{
    $print ="";
    ##PARAM VALIDATION
    $p = new PDF();     
    $p->setHeader($txt);
    $p->setFooter(''); 
    $p->SetMargins(5,12,5,15);
    $p->AddPage('L');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');
    $p->setType('Inv_rpt3.3');
    $hg ='height=7';
}


$html = '
        <table width="100%"  border=1>                           
            <tr repeat >
                <td rowspan=5 border=1 valign=middle align=left bgcolor="#86decf" size=7 width=5>No</td>
                <td colspan=3 border=1 valign=middle align=left bgcolor="#86decf" size=7 width=40>Permohonan Bermintaan Barang (PPB)</td>
                <td colspan=2 border=1 valign=middle align=left bgcolor="#86decf" size=7 width=40>Purchase Requisition (PR)</td>
                <td colspan=2 border=1 valign=middle align=left bgcolor="#86decf" size=7 width=40>Purchase Order (PO)</td>
                <td colspan=2 border=1 valign=middle align=left bgcolor="#86decf" size=7 width=70>Tanda Terima Gudang</td>
                <td rowspan=5 border=1 valign=middle align=left bgcolor="#86decf" size=7 width=70>Total BPU</td>
            </tr>
            <tr repeat>
                <td border=1 valign=middle align=left bgcolor="#86decf" size=7 width=40>Nomor</td>
                <td border=1 valign=middle align=left bgcolor="#86decf" size=7 width=20>Tgl Dok.</td>
                <td border=1 valign=middle align=left bgcolor="#86decf" size=7 width=20>Tgl Approval</td>
                <td border=1 valign=middle align=left bgcolor="#86decf" size=7 width=40>Nomor</td>
                <td border=1 valign=middle align=left bgcolor="#86decf" size=7 width=20>Tgl</td>
                <td border=1 valign=middle align=left bgcolor="#86decf" size=7 width=40>Nomor</td>
                <td border=1 valign=middle align=left bgcolor="#86decf" size=7 width=20>Tgl</td>
                <td border=1 valign=middle align=left bgcolor="#86decf" size=7 width=40>Nomor</td>
                <td border=1 valign=middle align=left bgcolor="#86decf" size=7 width=20>Tgl</td>
            </tr> 
            <tr repeat>
                <td border=1 valign=middle align=left bgcolor="#86decf" size=7 colspan=3 rowspan=3>Keterangan PPB</td>
                <td border=1 valign=middle align=left bgcolor="#86decf" size=7 colspan=2 rowspan=3>Keterangan PR</td>
                <td border=1 valign=middle align=left bgcolor="#86decf" size=7 colspan=2 rowspan=3>Nama Suplier</td>
                <td border=1 valign=middle align=left bgcolor="#86decf" size=7 colspan=2>Keterangan TTG</td>
            </tr>  

            <tr repeat>
                <td border=1 valign=middle align=left bgcolor="#86decf" size=7 >No Voucher</td>
                <td border=1 valign=middle align=left bgcolor="#86decf" size=7 >Tgl Voucher</td>
              
            </tr>   
            <tr repeat>
                <td border=1 valign=middle align=left bgcolor="#86decf" size=7 >No BPU</td>
                <td border=1 valign=middle align=left bgcolor="#86decf" size=7 >Tgl BPU</td>
              
            </tr>  

        ';
if(!($export == 'excel')){
    $html .= '</table>';
}
$i=1;        
$total=0;


foreach ($firstlevel as $row){
    $total +=(int)$row->total_harga;
    $html .='<tr>
                <td border=1111 size=7 '.$hg.' align=right rowspan=4>'.$i.'</td>
                <td border=1 size=7 '.$hg.' align=left>'.$row->no_ppb.'</td>
                <td border=1 size=7 '.$hg.' align=center>'.$row->tgl_ppb.'</td>
                <td border=1 size=7 '.$hg.' align=center>'.$row->tgl_approval.'</td>
                <td border=1 size=7 '.$hg.' align=left>'.$row->no_pr.'</td>
                <td border=1 size=7 '.$hg.' align=center>'.$row->tgl_pr.'</td>
                <td border=1 size=7 '.$hg.' align=left>'.$row->no_po.'</td>
                <td border=1 size=7 '.$hg.' align=center>'.$row->tgl_po.'</td> 
                <td border=1 size=7 '.$hg.' align=left>'.$row->no_ttg.'</td>
                <td border=1 size=7 '.$hg.' align=center>'.$row->tanggal_ttg.'</td>
                <td rowspan=4 border=1 size=7 '.$hg.' align=center>'.number_format($row->total_bpu,0,',','.').'</td>
                
            </tr>';
     $html .='<tr>
             
                <td border=0111 size=7 '.$hg.' align=left colspan=3 rowspan=3>'.$row->keterangan_ppb.'</td>

                <td border=0111 size=7 '.$hg.' align=left colspan=2 rowspan=3>'.$row->keterangan_pr.'</td>

                <td border=0111 size=7 '.$hg.' align=left colspan=2 rowspan=3>'.$row->nama_suplier.'</td>

                <td border=0111 size=7 '.$hg.' align=left colspan=2 >'.$row->keterangan_ttg.'</td>
                
                
            </tr>';
    $html .='<tr>
             


                <td border=1 size=7 '.$hg.' align=left>'.$row->no_voucher.'</td>
                <td border=1 size=7 '.$hg.' align=center >'.$row->tgl_voucher.'</td>
                
                
            </tr>';
    $html .='<tr>
             


                <td border=1 size=7 '.$hg.' align=left>'.$row->no_bpu.'</td>
                <td border=1 size=7 '.$hg.' align=center>'.$row->tgl_bpu.'</td>
                
                
            </tr>';
    $i++;      
}

// $html .='<tr>
//                 <td border=1 size=8 '.$hg.' colspan=6 style=bold align=right>Total</td>
//                 <td border=1 size=8 '.$hg.' align=right style=bold>'.number_format($total,0,',','.').'</td>
//        </tr>';

if($export == 'excel'){
    $html .= '</table>';
    $html = str_replace('width=','.',$html);
    echo $txt;
    echo $html;
}else{
    $p->htmltable($html);
    if($print == 'print'){
    $p->output('laporan empty'.$date.'.pdf','D');
    }else{
    $p->output('laporan empty'.$date.'.pdf','I');
    }
}

?>