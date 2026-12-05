<?php 
ini_set('memory_limit', '-1');
ini_set('max_execution_time', 0);
//require_once(basu_url()'lib/pdf2.inc.php');
if ($export == 'excel'){
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=laporan SPB rekap.xls");
}else{
##INIT PARAM
  $this->load->library('fpdf');  
    global $txt;
    $print ="";
    ##PARAM VALIDATION

    $p = new PDF();
    // Insert a dynamic image from a URL
    //set header
    $txt = '<table width="100%" align=center>
                <tr>
                    <td colspan=5 align=center  size=26 border=0>'.$judul.'</td>
                <tr>
                <tr>
                    <td colspan=5 align=center  size=10 border=0>&nbsp;</td>
                <tr>
            </table>';
    //set footer
    $p->setType("sal_rpt3.1"); 
    $p->setFooter("");   
    $p->setHeader($txt);
    $p->SetMargins(5,12,5,15);
    $p->AddPage('L');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');
}

//set table heading
$html = '
    <table width="100%"  >                           
        <tr repeat >
            <td height=9 border=1 valign=middle align=center bgcolor="#86decf" size=9 width=2>No.</td>
            <td border=1 valign=middle align=center bgcolor="#86decf" size=9 >No. SJ / Tanggal</td>
            <td border=1 valign=middle align=center bgcolor="#86decf" size=9 >NPK Supir</td>
            <td border=1  valign=middle align=center bgcolor="#86decf" align=center size=9 >NPK KTU / Jam</td>';

            if($firstlevel[0]->jenis_barang == '1') {
      $html .='<td valign=middle align=center border=1 bgcolor="#86decf" size=9 >Bruto / Tara</td>
               <td align=center border=1 bgcolor="#86decf" valign="middle" size=9>POT/Bersih</td>';
            } else {
      $html .='<td valign=middle align=center border=1 bgcolor="#86decf" size=9 >Berat Dipilih</td>
               <td valign=middle align=center border=1 bgcolor="#86decf" size=9 >Berat SPB</td>
               <td valign=middle align=center border=1 bgcolor="#86decf" size=9 >Berat Buyer</td>';
            }
      $html .='<td valign=middle align=center border=1 bgcolor="#86decf" size=9>Hrga/Total</td>
            <td valign=middle align=center border=1 bgcolor="#86decf" size=9>No. DO/Keterangan</td>            
        </tr>';
$i=1;
$tot_brutto=0;
$tot_tarra=0;
$tot_pot=0;
$tot_bersih=0;
$tot_berat_buyer=0;
$tot_harga=0;
$tot_totharga=0;
foreach ($firstlevel as $row){
    $tot_brutto +=$row->bruto;
    $tot_tarra +=$row->tarra;
    $tot_pot +=$row->potongan;
    if($row->jenis_barang == '1') {  
        $tot_bersih +=$row->bersih;
    }else{
        $tot_bersih +=$row->cpo_spb;
    } 
    
    $tot_berat_buyer +=$row->berat_buyer;
    $tot_harga +=$row->harga;
    $tot_totharga +=$row->total_harga;
    $html .="<tr>
                <td border=0111 rowspan=2 size=7 align=right valign=middle>".$i."</td>
                <td border=0101 align=center size=7>".$row->no_sj."</td>
                <td border=0101 align=center size=7>".$row->npk_supir."</td>
                <td border=0101 align=center size=7>".$row->npk_ktu."</td>";
       if($row->jenis_barang == '1') {         
        $html .= "<td border=0101 align=right size=7>".number_format($row->bruto, 2, ",", ".")."</td>
                 <td border=0101 align=right size=7>".number_format($row->potongan, 2, ",", ".")."</td>";
       } else {
         $html .= "<td border=1 align=center size=7 rowspan=2 valign=middle>".(trim($row->berat_dipilih) == '2' ? 'Berat Buyer' : (trim($row->berat_dipilih)=='1' ? 'Berat SPB' : ''))."</td>
                   <td border=1 align=right size=7 rowspan=2 valign=middle>".number_format($row->cpo_spb, 2, ",", ".")."</td>
                   <td border=1 align=right size=7 rowspan=2 valign=middle>".number_format($row->berat_buyer, 2, ",", ".")."</td>";
       }         
       $html .= "<td border=0101 align=right size=7>".number_format($row->harga, 2, ",", ".")."</td>
                 <td border=0101 align=center size=7>".$row->no_do."</td>
            </tr>
            <tr>
                <td border=0111 align=center size=7> Tanggal : ".$row->tgl."</td>
                <td border=0111 align=center size=7>".$row->no_mobil."</td>
                <td border=0111 align=center size=7>".$row->jam."</td>";
        if($row->jenis_barang == '1') {        
        $html .= "<td border=0111 align=right size=7>".number_format($row->tarra, 2, ",", ".")."</td>
                <td border=0111 align=right size=7>".number_format($row->bersih, 2, ",", ".")."</td>";
        } else {
            $html .= "";
        }        
       $html .= "<td border=0111 align=right size=7>".number_format($row->total_harga, 2, ",", ".")."</td>
                <td border=0111 align=center size=7>".$row->keterangan."</td>
            </tr>";

    $i++;        
}
$html .="<tr>
            <td border=0111 rowspan=2 size=9 colspan=4 align=right valign=middle style=bold>TOTAL </td>";
    if($row->jenis_barang == '1') {        
    $html .="<td border=0101 align=right size=9 style=bold>".number_format($tot_brutto, 2, ",", ".")."</td>
            <td border=0101 align=right size=9 style=bold>".number_format($tot_pot, 2, ",", ".")."</td>";
    } else {
    $html .="<td border=1 align=right size=9 rowspan=2 style=bold valign=middle></td>
             <td border=1 align=right size=9 rowspan=2 style=bold valign=middle>".number_format($tot_bersih, 2, ",", ".")."</td>
             <td border=1 align=right size=9 rowspan=2 style=bold valign=middle>".number_format($tot_berat_buyer, 2, ",", ".")."</td>";    
    }        
    $html .="<td border=0101 align=right size=9 style=bold>".number_format($tot_harga, 2, ",", ".")."</td>
            <td border=0101 align=center size=9 style=bold></td>
        </tr>
        <tr>";
    if($row->jenis_barang == '1') {    
    $html .="<td border=0111 align=right size=9 style=bold>".number_format($tot_tarra, 2, ",", ".")."</td>
            <td border=0111 align=right size=9 style=bold>".number_format($tot_bersih, 2, ",", ".")."</td>";
    } else {
        $html.="";
    }        
    $html .="<td border=0111 align=right size=9 style=bold>".number_format($tot_totharga, 2, ",", ".")."</td>
            <td border=0111 align=center size=9 style=bold></td>
        </tr>";
$html .="</table>";
if ($export == 'excel'){
    $html = str_replace('width=', '.', $html);
    echo $html;
}else{
    $p->htmltable($html);
    $date =  date('H:i');
    if($print == 'print'){
    $p->output('Laporan SPB Ringkas'.$date.'.pdf','D');
    }else{
    $p->output('Laporan SPB Ringkas'.$date.'.pdf','I');
 } 
}
?>