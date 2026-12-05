<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$date =  date('H:i');
##PARAM VALIDATION


// Insert a dynamic image from a URL

$txt = '<table width="100%" align=center>
            <tr>
                <td align=center  size=24 border=0>Rekap Detail Purchase Order (PO)</td>
            <tr>
            <tr>
                <td align=left  size=18 border=0></td>
            <tr>
        </table>

      ';
if($export == 'excel'){
    header("Content-type: applicarion/vdn-ms-excel");
    header("Content-Disposition: attachment; filename= laporan empty ".$date.".xls");
    $hg = '';
}else{
    $print ="";
    $p = new PDF();     
    $p->setHeader($txt);
    $p->setFooter(''); 
    $p->SetMargins(5,12,5,15);
    $p->AddPage('L');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');
    $p->setType('Inv_rpt2.3');
    $hg = 'height =7';
}


$html = '
        <table width="100%"  border=1>                           
            <tr repeat >
                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=9 width=5>No</td>
                <td colspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=9 >No.Purchase Order (PO)</td>
                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=9 width=50>Nama Suplier</td>
                <td rowspan=2 border=1 valign=middle align=center colspan=2 bgcolor="#86decf" size=9 width=70>Nama Barang</td>
                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=9 >QTY</td>
                <td border=1101 valign=middle align=center bgcolor="#86decf" size=9  >Harga</td>
                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=9 >Total</td>
            </tr>
            <tr repeat>
                <td border=1 valign=middle align=center bgcolor="#86decf" size=9 >Nomor</td>
                <td border=1 valign=middle align=center bgcolor="#86decf" size=9 >Tgl</td>
                <td border=0111 valign=middle align=center bgcolor="#86decf" size=9 >Satuan</td>
            </tr>
            
        ';
if(!($export == 'excel')){
    $html .= '</table>';
}
$i=1;        
$total=0;

foreach ($firstlevel as $row){
    $html .='<tr>
                <td border=1 size=7 '.$hg.' align=right style=bold>'.$i.'</td>
                <td border=1 size=7 '.$hg.' align=center>'.$row->no_po.'</td>
                <td border=1 size=7 '.$hg.' align=center>'.$row->tanggal_po.'</td>
                <td border=1 size=7 '.$hg.' align=left>'.$row->nama_suplier.'</td>
                <td border=1 size=7 '.$hg.' align=left colspan=5 style=bold>Mata Uang :'.$row->mata_uang.'</td>
               
          </tr>';
    $i++; 
    $j=1;     
    $total_po=0;
    foreach ($secondlevel as $data) {
        $a= $row->no_po==$data->no_po;
        if ($a){
            $total_po +=$data->total_harga;
            $html .='<tr>
                <td border=1 size=7 '.$hg.'align=right colspan=4 style=bold>'.$j.'</td>
                <td border=1 size=7 '.$hg.' align=center >'.$data->kode_barcode.'</td>
                <td border=1 size=7 '.$hg.' align=left width=50>'.$data->nama_barang.'</td>
                <td border=1 size=7 '.$hg.' align=right style=bold>'.number_format($data->jumlah,2,',','.').'</td>
                <td border=1 size=7 '.$hg.' align=right style=bold>'.number_format($data->harga_satuan,2,',','.').'</td>
                <td border=1 size=7 '.$hg.' align=right style=bold>'.number_format($data->total_harga,2,',','.').'</td>
               
          </tr>';
          $j++;     
        }     
    }
    $total +=$total_po;
    $html .='<tr>
                <td border=1 size=8 '.$hg.' colspan=8 style=bold align=right>Total No. :  '.$row->no_po.'</td>
                <td border=1 size=8 '.$hg.' align=right style=bold>'.number_format($total_po,2,',','.').'</td>
                
          </tr>';
}
$html .='<tr>
                <td border=1 size=8 '.$hg.' colspan=8 style=bold align=right>Total</td>
                <td border=1 size=8 '.$hg.' align=right style=bold>'.number_format($total,2,',','.').'</td>
                
          </tr>';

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