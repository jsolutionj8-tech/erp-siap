<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();
// Insert a dynamic image from a URL
if($export == 'excel'){
    header("Content-type: application/vdn-ms-excel");
    header("Content-Disposition: attachment; filename= ".$no_ba.".xls");
}

if (isset($tipe)  && $tipe =='11'){
    $periodeawal  = $firstLevel[0]->periode_awal;
    $periodeakhir = $firstLevel[0]->periode_akhir; 
}else{
    $periodeawal  = $periodeawal;
    $periodeakhir = $periodeakhir ;
}
//set header
$txt = '<table width="100%" align=center>
        <tr>
    
            <td align=center  size=20 border=0>Berita Acara Hasil Kerja</td>
        <tr>
         <tr>
    
            <td align=center  size=5 border=0>NO : '.str_replace('_','/',$no_ba).'</td>
        <tr>
        <tr>
            <td size=7>Periode kerja :  '.$periodeawal.' s/d '.$periodeakhir.'</td>
        </tr>
    </table>  ';
  $approved1='';
$approved2='';
$approved3='';
$approved4='';
$approved5='';
if(trim($firstLevel[0]->id_approval1) != '' ){
    $this->tool_model->create_approved($firstLevel[0]->id_approval1,'Tgl:'.$firstLevel[0]->tgl_approval1);
    $path = "./barcode/approved.png";
    $data = file_get_contents($path);

    $base64 = base64_encode($data);
    $approved1 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
}
if(trim($firstLevel[0]->id_approval2) !=''){
    $this->tool_model->create_approved($firstLevel[0]->id_approval2,$firstLevel[0]->tgl_approval2);
    $path = "./barcode/approved.png";
    $data = file_get_contents($path);

    $base64 = base64_encode($data);
    $approved2 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
}
if(trim($firstLevel[0]->id_approval3) !=''){
    $this->tool_model->create_approved($firstLevel[0]->id_approval3,'Tgl:'.$firstLevel[0]->tgl_approval3);
    $path = "./barcode/approved.png";
    $data = file_get_contents($path);

    $base64 = base64_encode($data);
    $approved3 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
}
if(trim($firstLevel[0]->id_approval4) !=''){
    $this->tool_model->create_approved($firstLevel[0]->id_approval4,'Tgl:'.$firstLevel[0]->tgl_approval4);
    $path = "./barcode/approved.png";
    $data = file_get_contents($path);

    $base64 = base64_encode($data);
    $approved4 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
}
if(trim($firstLevel[0]->id_approval5) !=''){
    $this->tool_model->create_approved($firstLevel[0]->id_approval5,'Tgl:'.$firstLevel[0]->tgl_approval5);
    $path = "./barcode/approved.png";
    $data = file_get_contents($path);

    $base64 = base64_encode($data);
    $approved5 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
}
//set footer
$countafd = count($afdelling);
  
$x=0;
$totalHk3_lalu=0;
$totalHk3=0;
$totalHk3_akumulasi=0;

$totalAmmount_lalu3=0;
$totalAmmount3=0;
$totalAmmount_akumulasi3=0;

$totalFisik3_lalu=0;
$totalFisik3=0;
$totalFisik3_akumulasi=0;
 if($export == 'excel'){
        $html = '
        <table width="100%"  >                           
            <tr repeat >
                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=7>No.</td>
                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=7>Aktifitas</td>
                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=7 width=80>Keterangan</td>
                <td rowspan=2 border=1  valign=middle align=center bgcolor="#86decf" align=center size=7>No.</td>
                <td rowspan=2 valign=middle align=center border=1 bgcolor="#86decf" size=7>Lokasi</td>
                <td rowspan=2 valign=middle align=center border=1 bgcolor="#86decf" size=7>Cost/HK</td>
                <td colspan=3 align=center border=1 bgcolor="#86decf" size=7>PENGUNAAN HK</td>
                <td colspan=3 valign=middle align=center border=1 bgcolor="#86decf" size=7>PENCAPAIAN FISIK</td>
                <td colspan=3 valign=middle align=center border=1 bgcolor="#86decf" size=7>Amount(Rupiah)</td>
                
            </tr>
            <tr repeat>
                <td border=1 bgcolor="#86decf" align=center size=7>s/d Bln. Lalu</td>
                <td border=1 bgcolor="#86decf" align=center size=7>Bln. ini</td>
                <td border=1 bgcolor="#86decf" align=center size=7>s/d Bln. ini</td>
                <td border=1 bgcolor="#86decf" align=center size=7>s/d Bln. Lalu</td>
                <td border=1 bgcolor="#86decf" align=center size=7>Bln. ini</td>
                <td border=1 bgcolor="#86decf" align=center size=7>s/d Bln. ini</td>
                <td border=1 bgcolor="#86decf" align=center size=7>s/d Bln. Lalu</td>
                <td border=1 bgcolor="#86decf" align=center size=7>Bln. ini</td>
                <td border=1 bgcolor="#86decf" align=center size=7>s/d Bln. ini</td>
            </tr>';
}
foreach ($afdelling as $data) {
   
    if($export !='excel'){
        $html = '
        <table width="100%"  >                           
            <tr repeat >
                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=7>No.</td>
                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=7>Aktifitas</td>
                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=7 width=80>Keterangan</td>
                <td rowspan=2 border=1  valign=middle align=center bgcolor="#86decf" align=center size=7>No.</td>
                <td rowspan=2 valign=middle align=center border=1 bgcolor="#86decf" size=7>Lokasi</td>
                <td rowspan=2 valign=middle align=center border=1 bgcolor="#86decf" size=7>Cost/HK</td>
                <td colspan=3 align=center border=1 bgcolor="#86decf" size=7>PENGUNAAN HK</td>
                <td colspan=3 valign=middle align=center border=1 bgcolor="#86decf" size=7>PENCAPAIAN FISIK</td>
                <td colspan=3 valign=middle align=center border=1 bgcolor="#86decf" size=7>Amount(Rupiah)</td>
                
            </tr>
            <tr repeat>
                <td border=1 bgcolor="#86decf" align=center size=7>s/d Bln. Lalu</td>
                <td border=1 bgcolor="#86decf" align=center size=7>Bln. ini</td>
                <td border=1 bgcolor="#86decf" align=center size=7>s/d Bln. ini</td>
                <td border=1 bgcolor="#86decf" align=center size=7>s/d Bln. Lalu</td>
                <td border=1 bgcolor="#86decf" align=center size=7>Bln. ini</td>
                <td border=1 bgcolor="#86decf" align=center size=7>s/d Bln. ini</td>
                <td border=1 bgcolor="#86decf" align=center size=7>s/d Bln. Lalu</td>
                <td border=1 bgcolor="#86decf" align=center size=7>Bln. ini</td>
                <td border=1 bgcolor="#86decf" align=center size=7>s/d Bln. ini</td>
            </tr>';
    if ($is_report == 0) {
         $txt2 ='
               <table width="100%" border=1>
               <tr>
                    <td colspan=4 border=0 height=30></td>
               </tr>
                <tr>
                    <td border=1 align=center  style=bold>Diketahui</td>
                    <td border=1 align=center  style=bold>Disetujui</td>
                    <td border=1 align=center  style=bold>Disetujui</td>
                    <td border=1 align=center  style=bold>Disetujui</td>
                    <td border=1 align=center  style=bold>Disetujui</td>
                </tr>
                <tr>
                    <td border=1 height=20 align=center style=bold>'.$approved1.'</td>
                    <td border=1 align=center style=bold>'.$approved2.'</td>
                    <td border=1 align=center style=bold>'.$approved3.'</td>
                    <td border=1 align=center style=bold>'.$approved4.'</td>
                    <td border=1 align=center style=bold>'.$approved5.'</td>
                </tr>
                <tr>
                    <td border=1101 align=center style=bold>'.$firstLevel[0]->nama_npk1.'</td>
                    <td border=1101 align=center style=bold>'.$firstLevel[0]->nama_npk2.'</td>
                    <td border=1101 align=center style=bold>'.$firstLevel[0]->nama_npk3.'</td>
                    <td border=1101 align=center style=bold>'.$firstLevel[0]->nama_npk4.'</td>
                    <td border=1101 align=center style=bold>'.$firstLevel[0]->nama_npk5.'</td>
                </tr>
                <tr>
                    <td border=0111 align=center style=bold>'.$firstLevel[0]->jabatan1.'</td>
                    <td border=0111 align=center style=bold>'.$firstLevel[0]->jabatan2.'</td>
                    <td border=0111 align=center style=bold>'.$firstLevel[0]->jabatan3.'</td>
                    <td border=0111 align=center style=bold>'.$firstLevel[0]->jabatan4.'</td>
                    <td border=0111 align=center style=bold>'.$firstLevel[0]->jabatan5.'</td>
                </tr>
            </table>'; 
        $p->setType("pay_trans2.3");  
        $p->SetMargins(5,12,5,80);
    }else{
        $txt2='';
        $p->setType('Pay_rpt2.9');
        $p->SetMargins(5,12,5,15);
    }
    $p->setFooter($txt2);   
    $p->setHeader($txt);
    
    $p->AddPage('L');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');
}   
    $firstAfdelling = $data->kode_blok;
    //set table heading
    
     $html .="<tr>
                <td border=1 height=6 size=7 valign=middle colspan=13 style=bold>AFD /LOK : ".$data->kode_blok."</td>
            </tr>                   
                ";        

    $i=0;
    $totalHk2_lalu=0;
    $totalHk2=0;
    $totalHk2_akumulasi=0;

    $totalAmmount_lalu2=0;
    $totalAmmount2=0;
    $totalAmmount_akumulasi2=0;

    $totalFisik2_lalu=0;
    $totalFisik2=0;
    $totalFisik2_akumulasi=0;

    foreach ($firstLevel as $row) {
        $secondfAfdelling = $row->kode_blok;
        
        if (trim($firstAfdelling) === trim($secondfAfdelling)){  
            $firstKodeActivity = $row->kode_activity;
            $namapekerjaan = $row->nama_pekerjaan; 
            $i++;
            $html .="<tr>
                        <td border=1 align=right height=7 size=5 valign=middle>".$i."</td>
                        <td border=1 align=center size=5 valign=middle>".$row->kode_activity."</td>
                        <td border=1 colspan=13 size=5 valign=middle>".$row->nama_pekerjaan."</td>
                    </tr>                   
                    ";
            $totalHk_lalu=0;
            $totalHk=0;
            $totalHk_akumulasi=0;

            $totalAmmount_lalu=0;
            $totalAmmount=0;
            $totalAmmount_akumulasi=0;

            $totalFisik_lalu=0;
            $totalFisik=0;
            $totalFisik_akumulasi=0;

            $j=0;
            foreach ($secondLevel as $row2) { 
                $secondkodeActivity =  $row2->kode_activity;
                $namapekerjaan2 = $row2->nama_pekerjaan; 
                $thirdAfdelling = $row2->lokasi;
                $a = trim($firstKodeActivity) == trim($secondkodeActivity);
                $b = trim($namapekerjaan) == trim($namapekerjaan2);
                $c = trim($secondfAfdelling) === trim($thirdAfdelling);
                if ($a && $b && $c ){ 
                    $totalHk_lalu +=$row2->hk_lalu;
                    $totalHk +=$row2->hk;
                    $totalHk_akumulasi +=$row2->hk_akumulasi;

                    $totalAmmount_lalu +=$row2->ammount_lalu;
                    $totalAmmount +=$row2->ammount;
                    $totalAmmount_akumulasi +=$row2->ammount_akumulasi;

                    $totalFisik_lalu +=$row2->fisik_hasil_lalu;
                    $totalFisik +=$row2->fisik_hasil;
                    $totalFisik_akumulasi+=$row2->fisik_hasil_akumulasi; 
                    $j++;    

                    $html .='
                    <tr>
                        <td border=1 colspan=3 height=7 size=5 valign=middle></td>
                        <td border=1 align=right size=5 valign=middle>'.$j.'</td>
                        <td border=1 align=center size=5 valign=middle>'.$row2->kode_blok.'</td>
                        <td border=1 align=right size=5 valign=middle>'.number_format($row2->nilai_hk, 0, ",", ".").'</td>
                        <td border=1 align=right size=5 valign=middle>'.number_format($row2->hk_lalu, 1, ",", ".").'</td>
                        <td border=1 align=right size=5 valign=middle>'.number_format($row2->hk, 1, ",", ".").'</td>
                        <td border=1 align=right size=5 valign=middle>'.number_format($row2->hk_akumulasi, 1, ",", ".").'</td>
                        <td border=1 align=right size=5 valign=middle>'.number_format($row2->fisik_hasil_lalu, 2, ",", ".").'</td>
                        <td border=1 align=right size=5 valign=middle>'.number_format($row2->fisik_hasil, 2, ",", ".").'</td>
                        <td border=1 align=right size=5 valign=middle>'.number_format($row2->fisik_hasil_akumulasi, 2,",", ".").'</td>
                        <td border=1 align= right size=5 valign=middle>'.number_format($row2->ammount_lalu, 0, ",", ".").'</td>
                        <td border=1 align=right size=5 valign=middle>'.number_format($row2->ammount, 0, ",", ".").'</td>
                         <td border=1 align=right size=5 valign=middle>'.number_format($row2->ammount_akumulasi ,0, ",", ".").'</td>
                    </tr>';
                }  

            }
            $html .=" <tr>
                <td border=1 align=right colspan=6 size=5 style=bold>Total Aktifitas ".$row->nama_pekerjaan." </td>
                <td border=1 align=right size=5>".number_format($totalHk_lalu, 1, ",", ".")."</td>
                <td border=1 align=right size=5>".number_format($totalHk, 1, ",", ".")."</td>
                <td border=1 align=right size=5>".number_format($totalHk_akumulasi, 1, ",", ".")."</td>
                <td border=1 align=right size=5>".number_format($totalFisik_lalu, 2, ",", ".")."</td>
                <td border=1 align=right size=5>".number_format($totalFisik, 2, ",", ".")."</td>
                <td border=1 align=right size=5>".number_format($totalFisik_akumulasi, 2, ",", ".")."</td>
                <td border=1 align=right size=5>".number_format($totalAmmount_lalu, 0, ",", ".")."</td>
                <td border=1 align=right size=5>".number_format($totalAmmount, 0, ",", ".")."</td>
                <td border=1 align=right size=5>".number_format($totalAmmount_akumulasi, 0, ",", ".")."</td>
            </tr>";
            $totalHk2_lalu +=$totalHk_lalu;
            $totalHk2 +=$totalHk;
            $totalHk2_akumulasi += $totalHk_akumulasi;

            $totalAmmount_lalu2 +=$totalAmmount_lalu;
            $totalAmmount2 += $totalAmmount;
            $totalAmmount_akumulasi2 += $totalAmmount_akumulasi;

            $totalFisik2_lalu += $totalFisik_lalu;
            $totalFisik2 += $totalFisik;
            $totalFisik2_akumulasi += $totalFisik_akumulasi;

        //$total += $subtotal;
        }
    }  

    $html .="<tr>
                <td border=1 align=right colspan=6 size=5 style=bold>Total Afdelling ".$data->kode_blok."</td>
                <td border=1 align=right size=5>".number_format($totalHk2_lalu, 1, ",", ".")."</td>
                <td border=1 align=right size=5>".number_format($totalHk2, 1, ",", ".")."</td>
                <td border=1 align=right size=5>".number_format($totalHk2_akumulasi, 1, ",", ".")."</td>
                <td border=1 align=right size=5>".number_format($totalFisik2_lalu, 2, ",", ".")."</td>
                <td border=1 align=right size=5>".number_format($totalFisik2, 2, ",", ".")."</td>
                <td border=1 align=right size=5>".number_format($totalFisik2_akumulasi, 2, ",", ".")."</td>
                <td border=1 align=right size=5>".number_format($totalAmmount_lalu2, 0, ",", ".")."</td>
                <td border=1 align=right size=5>".number_format($totalAmmount2, 0, ",", ".")."</td>
                <td border=1 align=right size=5>".number_format($totalAmmount_akumulasi2, 0, ",", ".")."</td>
            </tr> 
                 
    ";
    $totalHk3_lalu +=$totalHk2_lalu;
    $totalHk3 +=$totalHk2;
    $totalHk3_akumulasi += $totalHk2_akumulasi;

    $totalAmmount_lalu3 +=$totalAmmount_lalu2;
    $totalAmmount3 += $totalAmmount2;
    $totalAmmount_akumulasi3 += $totalAmmount_akumulasi2;

    $totalFisik3_lalu += $totalFisik2_lalu;
    $totalFisik3 += $totalFisik2;
    $totalFisik3_akumulasi += $totalFisik2_akumulasi;
    $x++;
    

    if ($x === $countafd){
        $html .="<tr>
                    <td border=1 align=right colspan=6 size=5 style=bold>Total Keseluruhan</td>
                    <td border=1 align=right size=5 style=bold>".number_format($totalHk3_lalu, 1, ",", ".")."</td>
                    <td border=1 align=right size=5 style=bold>".number_format($totalHk3, 1, ",", ".")."</td>
                    <td border=1 align=right size=5 style=bold>".number_format($totalHk3_akumulasi, 1, ",", ".")."</td>
                    <td border=1 align=right size=5 style=bold>".number_format($totalFisik3_lalu, 2, ",", ".")."</td>
                    <td border=1 align=right size=5 style=bold>".number_format($totalFisik3, 2, ",", ".")."</td>
                    <td border=1 align=right size=5 style=bold>".number_format($totalFisik3_akumulasi, 2, ",", ".")."</td>
                    <td border=1 align=right size=5 style=bold>".number_format($totalAmmount_lalu3, 0, ",", ".")."</td>
                    <td border=1 align=right size=5 style=bold>".number_format($totalAmmount3, 0, ",", ".")."</td>
                    <td border=1 align=right size=5 style=bold>".number_format($totalAmmount_akumulasi3, 0, ",", ".")."</td>
                </tr> 
                     
        ";
    }
       if(!($export == 'excel')){
         $p->htmltable($html);
    }
}
if($export =='excel'){
       
        $html = str_replace("height=7","height=35",$html);
        $html = str_replace("height=6","height=35",$html);
          echo $html;
        
    }
$date =  date('H:i');
if(!($export == 'excel')){     
    if($print == 'print'){
        $p->output('Laporan Rekap Gaji.pdf','D');
    }else{
        $p->output('Laporan Rekap Gaji.pdf','I');
    } 
}
?>