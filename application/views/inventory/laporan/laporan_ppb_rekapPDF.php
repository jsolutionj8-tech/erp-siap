<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
$date =  date('H:i');
$fname = "Laporan Rekap PPB ".$date.".xls";
global $txt;

$hg ='height=7';
if($export == 'excel'){$hg='';}

$txt = '<table width="100%" border=0>
            <tr>         
                <td align=center rowspan=2 valign=middle colspan=7 size=21 border=0 '.$hg.' ><h2>Rekap Permohonan Purchase Request (PPB)</h2></td>
                <td></td>
                
            </tr>
            <tr><td>&nbsp;</td><td></td></tr> 
            <tr>
                <td width=25 >&nbsp;</td>
                <td border=0 valign=top align=left size=9>'.$site_name['nama_pt'].'</td>
            </tr>    
        </table>';

$txt2 ='';
if($export == 'excel'){ 
    header("Content-type: application/vdn-ms-excel");
    header("Content-Disposition: attachment; filename=".$fname);
}else{
    
    $print ="";
    ##PARAM VALIDATION
    $p = new PDF();
    $is_images = '';
    $p->setHeader($txt);
    $p->setFooter($txt2);   
    $p->SetMargins(5,12,5,15);
    $p->AddPage('L');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');
    $p->setType('Inv_rep1.1');
}


//set table heading

if($export == 'excel'){
    $html = '<table border=1>';
}else{
    $html = '<table width="100%">';
}

$html .= '<tr repeat>   
                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=15>No.</td>
                <td colspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=70>Permohonan Purchase Request (PPB)</td>
                <td rowspan=2  valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=50>Nama Request</td>
                <td rowspan=2  valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=70>Keterangan</td>
                <td rowspan=2  valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=30>Inventory Asset</td>
                <td rowspan=2  valign=middle align=center border=1 bgcolor="#86DECF" size=9 width=20>Status</td>
          </tr>
          <tr repeat>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=40>Nomor </td>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>TGL</td>
          </tr>';
$i= 0;
foreach ($result as $row) {
    $i++;
    $jenis = '';
    if ($row->jenis_ppb == '1') {
        $jenis = 'Inventory';
    }else{
        $jenis = 'Asset';
    }

    if ($row->tgl_posting !=''){
        $status = 'CLOSED';
    }else{
        $status = 'OPEN';
    }
    $html .="<tr>
                <td border=1 align=right size=7>".$i."</td>
                <td border=1 align=center size=7>".$row->no_ppb."</td>
                <td border=1 align=center size=7>".$row->tgl_ppb."</td>
                <td border=1 align=center size=7>".$row->nama_request."</td>
                <td border=1 align=center size=7>".$row->keterangan."</td>
                <td border=1 align=center size=7>".$jenis."</td>
                <td border=1 align=center size=7>".$status."</td>
            </tr>";
}

$html .="</table>";


if($export == 'excel'){
    $html = str_replace("width=",".",$html);
    echo $txt;
    echo $html;
}else{
    $p->htmltable($html);
    if($print == 'print'){
        $p->output('Laporan Rekap PPB'.$date.'.pdf','D');
    }else{
        $p->output('Laporan Rekap PPB'.$date.'.pdf','I');
    }
}
?>