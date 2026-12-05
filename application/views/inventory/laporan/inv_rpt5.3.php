<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$date =  date('H:i');
##PARAM VALIDATION


// Insert a dynamic image from a URL

$txt = '<table width="100%" align=center>
            <tr>
                <td align=center  size=24 border=0>Daftar Keluar Barang</td>
            <tr>
            <tr>
                <td align=left  size=18 border=0></td>
            <tr>
        </table>
      ';  

if($export == 'excel'){
    header("Content-type: application/vdn-ms-excel");
    header("Content-Disposition: attachment; filename=Laporan Empty ".$date.".xls");
    $hg ='';
}else{
   $p = new PDF();    
    $p->setHeader($txt);
    $p->setFooter(''); 
    $p->SetMargins(5,12,5,15);
    $p->AddPage('P');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');
    $p->setType('Inv_rpt5.3');
    $hg='height=7';
}
$print ="";


$html = '
        <table width="100%"  border=1>                           
            <tr repeat >
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=5>No</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Kode</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Nama Barang</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Lokasi</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Satuan</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9  >QTY</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Harga</td>
                <td  valign=middle align=center bgcolor="#86decf" size=9 >Total Harga</td>
            </tr>        
        ';
if(!($export == 'excel')){
    $html .= '</table>';
}
 $j=1;
    $totalDept=0;      
foreach ($group_dept as $dept){
     if ($dept->dept == '1'){
        $nama_dept ="TANAMAN";
    }elseif ($dept->dept == '2'){
        $nama_dept="TEKNIK";
    }elseif ($dept->dept == '3'){
        $nama_dept="UMUM";
    }elseif ($dept->dept == '4'){
        $nama_dept ="PABRIK";
    }elseif ($dept->dept == '5'){
        $nama_dept ="CSR";
    }else{
        $nama_dept =$dept->dept;
    }
    $html .='<tr>
                <td border=1011 size=9 style=bold '.$hg.' align=left colspan=2 width=30>Bagian</td>
                <td border=1110 size=9 style=bold '.$hg.' align=left colspan=6>: '.$nama_dept.'</td>                
          </tr>';
   
    foreach ($group_lokasi as $lokasi){
        $a = trim($dept->dept) == trim($lokasi->dept);
        if ($a){
           $htmly ='<tr>
                <td border=1011 size=9 style=bold '.$hg.' align=left colspan=2>Lokasi / Asset</td>
                <td border=1110 size=9 style=bold '.$hg.' align=left colspan=6>: '.$lokasi->lokasi.'</td>                
          </tr>';  
           $x=1;
          foreach($firstlevel as $row){
                $b= trim($row->dept)==trim($dept->dept);
                $c=trim($row->lokasi_blok)==trim($lokasi->lokasi);

                if ($b&&$c){

                    $htmlx ='<tr>
                                <td border=1001 size=9 style=bold '.$hg.' align=left colspan=2>NO FKB</td>
                                <td border=1010 size=9 style=bold '.$hg.' align=left >:'.$row->no_fkb.'</td>
                                <td border=1110 size=9 style=bold '.$hg.' align=left colspan=5>Tanggal : '.$row->tanggal_fkb.'</td>                
                            </tr>'; 
                    $i=1; 
                    $j++;   
                    $totalSKB=0;    
                    foreach ($secondlevel as $data) {
                        $d=trim($row->no_fkb)==trim($data->no_fkb);
                        $e=trim($row->lokasi_blok)==trim($data->lokasi);
                        if($d&&$e){
                            $totalSKB +=$data->total_harga;
                            $totalDept += $data->total_harga;
                             if ($i=='1'){
                                if ($x=='1'){
                                    $html .=$htmly;   
                                   
                                }
                                $html .=$htmlx;
                             }
                             $html .='<tr>
                                <td border=1 size=7  '.$hg.' align=right >'.$i.'</td>
                                <td border=1 size=7  '.$hg.' align=center >'.$data->kode_barcode.'</td>
                                <td border=1 size=7  '.$hg.' align=left >'.$data->nama_barang.'</td> 
                                <td border=1 size=7  '.$hg.' align=center >'.$data->lokasi.'</td> 
                                <td border=1 size=7  '.$hg.' align=center >'.$data->satuan.'</td> 
                                <td border=1 size=7  '.$hg.' align=right >'.number_format($data->jumlah,2,',','.').'</td> 
                                <td border=1 size=7  '.$hg.' align=right >'.number_format($data->harga_satuan,2,',','.').'</td> 
                                <td border=1 size=7  '.$hg.' align=right >'.number_format($data->total_harga,2,',','.').'</td>               
                            </tr>';
                            $i++;  
                        }
                    }
                    if ($i > 1){
                        $html .='<tr>
                                <td border=1 size=8  '.$hg.' align=right colspan=7 style=bold>'.$row->no_fkb .' Total</td>
                                <td border=1 size=8  '.$hg.' align=right >'.number_format($totalSKB,2,',','.').'</td> 
                            </tr>';
                    }
                    $x++;
                }
                                
          }
          

        }
        
    }  

       
}

$html .='<tr>
    <td border=1 size=8  '.$hg.' align=right colspan=7 style=bold> Total '.$nama_dept.'</td>
    <td border=1 size=8  '.$hg.' align=right >'.number_format($totalDept,2,',','.').'</td> 
</tr>';
 
if($export == 'excel'){
    $html .= '</table>';
    $html = str_replace('width=','.',$html);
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