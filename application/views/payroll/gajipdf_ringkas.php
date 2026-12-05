<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM

global $txt;
$print ="";
##PARAM VALIDATION
if($export == 'excel'){
    header("Content-type: application/vdn-ms-excel");
    header("Content-Disposition: attachment; filename= ".$no_ba.".xls");
}
if (isset($tipe)  && $tipe =='8'){
    $periodeawal  = $firstLevel[0]->periode_awal;
    $periodeakhir = $firstLevel[0]->periode_akhir; 
}else{
    $periodeawal  = $periodeawal;
    $periodeakhir = $periodeakhir ;
}

$p = new PDF();
// Insert a dynamic image from a URL
//set header
    $txt = '<table width="100%" align=center>
            <tr>
        
                <td align=center  size=20 border=0>Rekap Berita Acara Hasil Kerja</td>
            <tr>
             <tr>
        
                <td align=center  size=5 border=0>NO : '.str_replace('_','/',$no_ba).'</td>
            <tr>
            <tr>
                <td size=9>Periode kerja :  '.$periodeawal.' s/d '.$periodeakhir.'</td>
            </tr>
        </table>  ';
    //set footer

$countafd = count($afdelling);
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
  
$x=0;
$z=0;
$totalHk2=0;
$totalNhk2=0;
$totalFisik2=0;
$totalPremi2=0;
$totalPuding2=0;
$totalMakan2=0;
$totalLembur2=0;
$totalPinalti2=0;
$totalLevel2=0;
$totalTunjangan2=0;
if($export =='excel'){
    $html ='<table width="100%"  >  '   ; 
    $html .= '
                      
    <tr repeat >
        <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=5>'.$z.'</td>
        <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=5>Aktifitas</td>
        <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=5 width=80>Keterangan</td>
        <td colspan=2 align=center border=1 bgcolor="#86decf" size=5>HK</td>
        <td rowspan=2 valign=middle align=center border=1 bgcolor="#86decf" size=5>Fisik</td>
        <td rowspan=2 valign=middle align=center border=1 bgcolor="#86decf" size=5>Satuan</td>
        <td rowspan=2 valign=middle align=center border=1 bgcolor="#86decf" size=5>Tunjangan</td>
        <td rowspan=2 valign=middle align=center border=1 bgcolor="#86decf" size=5>Premi</td>
        <td rowspan=2 valign=middle align=center border=1 bgcolor="#86decf" size=5>Puding </td>
        <td rowspan=2 valign=middle align=center border=1 bgcolor="#86decf" size=5>Makan </td>
        <td rowspan=2 valign=middle align=center border=1 bgcolor="#86decf" size=5>Lembur</td>  
        <td rowspan=2 valign=middle align=center border=1 bgcolor="#86decf" size=5>Pinalti</td>                
        <td rowspan=2 valign=middle align=center border=1 bgcolor="#86decf" size=5>Jumlah</td>
    </tr>
    <tr repeat>
        <td border=1 bgcolor="#86decf" align=center size=5>HK</td>
        <td border=1 bgcolor="#86decf" align=center size=5>Nilai</td>
    </tr>';
}
foreach ($afdelling as $data) {

        if($export !='excel'){
            $html ='<table width="100%"  >  '   ; 
            $html .= '
                              
            <tr repeat >
                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=5>'.$z.'</td>
                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=5>Aktifitas</td>
                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=5 width=80>Keterangan</td>
                <td colspan=2 align=center border=1 bgcolor="#86decf" size=5>HK</td>
                <td rowspan=2 valign=middle align=center border=1 bgcolor="#86decf" size=5>Fisik</td>
                <td rowspan=2 valign=middle align=center border=1 bgcolor="#86decf" size=5>Satuan</td>
                <td rowspan=2 valign=middle align=center border=1 bgcolor="#86decf" size=5>Tunjangan</td>
                <td rowspan=2 valign=middle align=center border=1 bgcolor="#86decf" size=5>Premi</td>
                <td rowspan=2 valign=middle align=center border=1 bgcolor="#86decf" size=5>Puding</td>
                <td rowspan=2 valign=middle align=center border=1 bgcolor="#86decf" size=5>Makan</td>
                <td rowspan=2 valign=middle align=center border=1 bgcolor="#86decf" size=5>Lembur</td>   
                <td rowspan=2 valign=middle align=center border=1 bgcolor="#86decf" size=5>Pinalti</td>                
                <td rowspan=2 valign=middle align=center border=1 bgcolor="#86decf" size=5>Jumlah</td>
            </tr>
            <tr repeat>
                <td border=1 bgcolor="#86decf" align=center size=5>HK</td>
                <td border=1 bgcolor="#86decf" align=center size=5>Nilai</td>
            </tr>';
            $repeat='repeat';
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
            $p->setType("pay_trans2.2");  
            $p->SetMargins(5,12,5,80);
        }else{
            $txt2='';
            $p->setType('Pay_rpt2.7');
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
                <td border=1  size=9 valign=middle colspan=13 style=bold>AFD /LOK : ".$data->kode_blok."</td>
            </tr>                   
                ";

    $i=0;
    $total=0;
    $totalHk=0;
    $totalNhk=0;
    $totalFisik=0;
    $totalPremi=0;
    $totalPuding=0;
    $totalMakan=0;
    $totalLembur=0;
    $totalPinalti=0;
    $totalLevel1=0;
    $totalTunjangan=0;
    foreach ($firstLevel as $row) {
        $secondfAfdelling = $row->kode_blok;
        
        if ($firstAfdelling === $secondfAfdelling){    
            $firstKodeActivity = $row->kode_activity;
            $namapekerjaan = $row->nama_pekerjaan; 
            $totalHk +=$row->hk;
            $totalNhk += $row->nilai_hk;
            $totalFisik += $row->fisik_hasil;
            $totalPremi += $row->premi;
            $totalPuding += $row->puding ;
            $totalMakan += $row->t_makan;
            $totalLembur += $row->lembur; 
            $totalPinalti += $row->pinalti; 
            $totalTunjangan += $row->t_jabatan +  $row->t_transport;  
            $subtotal = $row->t_makan + $row->nilai_hk + $row->premi + $row->puding +  $row->lembur +  $row->t_jabatan +  $row->t_transport - $row->pinalti;
            $totalLevel1 += $subtotal;  
            $i++;
            $html .='<tr>
                        <td border=1 height=7 valign=middle align=right size=5>'.$i.'</td>
                        <td border=1 align=center size=5>'.$row->kode_activity.'</td>
                        <td border=1 size=5>'.$row->nama_pekerjaan.'</td>
                        <td border=1 align=right valign=middle size=5>'.number_format($row->hk, 1, ",", ".").'</td>
                        <td border=1 align=right valign=middle size=5>'.number_format($row->nilai_hk, 0, ",", ".").'</td>
                        <td border=1 align=right valign=middle size=5>'.number_format($row->fisik_hasil, 2, ",", ".").'</td>
                        <td border=1 valign=middle size=5></td>
                        <td border=1 align= right valign=middle size=5>'.number_format($row->t_jabatan + $row->t_transport, 0, ",", ".").'</td>
                        <td border=1 align=right valign=middle size=5>'.number_format($row->premi, 0, ",", ".").'</td>
                        <td border=1 align=right valign=middle size=5>'.number_format($row->puding , 0,",", ".").'</td>
                        <td border=1 align=right valign=middle size=5>'.number_format($row->t_makan, 0,",", ".").'</td>
                        <td border=1 align= right valign=middle size=5>'.number_format($row->lembur, 0, ",", ".").'</td>  
                        <td border=1 align= right valign=middle size=5>'.number_format($row->pinalti, 0, ",", ".").'</td>                        
                        <td border=1 align=right valign=middle size=5 > '.number_format($subtotal, 0 ,",", ".").'</td>
                    </tr>                   
                    ';

        }
    }
      

    $html .="<tr>
            <td border=1 align=right colspan=3 size=5 style=bold height=6 valign=middle>Total Afdelling ".$data->kode_blok."  </td>
            <td border=1 align=right valign=middle size=5 style=bold>".number_format($totalHk, 1, ",", ".")."</td>
            <td border=1 align=right valign=middle size=5 style=bold>".number_format($totalNhk, 0, ",", ".")."</td>
            <td border=1 align=right valign=middle size=5 style=bold>".number_format($totalFisik, 2, ",", ".")."</td>
            <td border=1 ></td>
            <td border=1 size=5 align=right valign=middle style=bold>".number_format($totalTunjangan, 0, ",", ".")."</td>
            <td border=1 align=right valign=middle size=5 style=bold>".number_format($totalPremi, 0, ",", ".")."</td>
            <td border=1 align=right valign=middle size=5 style=bold>".number_format($totalPuding, 0, ",", ".")."</td>
            <td border=1 align=right valign=middle size=5 style=bold>".number_format($totalMakan, 0, ",", ".")."</td>
            <td border=1 align=right valign=middle size=5 style=bold>".number_format($totalLembur, 0, ",", ".")."</td>
            <td border=1 align=right valign=middle size=5 style=bold>".number_format($totalPinalti, 0, ",", ".")."</td>
            <td border=1 align=right valign=middle size=5 style=bold>".number_format($totalLevel1, 0, ",", ".")."</td>
            </tr>";
    $totalHk2 +=$totalHk;
    $totalNhk2 += $totalNhk;
    $totalFisik2 += $totalFisik;
    $totalPremi2 += $totalPremi;
    $totalPuding2 +=  $totalPuding;
    $totalMakan2 +=  $totalMakan;
    $totalLembur2 += $totalLembur;
    $totalLevel2 += $totalLevel1;
    $totalPinalti2 += $totalPinalti;
    $totalTunjangan2 +=$totalTunjangan;
    $x++;
    

    if ($x === $countafd){

        $html .="<tr>
            <td border=1 align=right colspan=3 size=5 style=bold  valign=middle>Total Keseluruhan  </td>
            <td border=1 align=right style=bold valign=middle size=5>".number_format($totalHk2, 1, ",", ".")."</td>
            <td border=1 align=right style=bold valign=middle size=5>".number_format($totalNhk2, 0, ",", ".")."</td>
            <td border=1 align=right style=bold valign=middle size=5>".number_format($totalFisik2, 2, ",", ".")."</td>
            <td border=1 style=bold ></td>
            <td border=1 size=5 align=right valign=middle style=bold>".number_format($totalTunjangan2, 0, ",", ".")."</td>
            <td border=1 align=right style=bold valign=middle size=5>".number_format($totalPremi2, 0, ",", ".")."</td>
            <td border=1 align=right style=bold valign=middle size=5>".number_format($totalPuding2, 0, ",", ".")."</td>
            <td border=1 align=right style=bold valign=middle size=5>".number_format($totalMakan2, 0, ",", ".")."</td>
            <td border=1 align=right style=bold valign=middle size=5>".number_format($totalLembur2, 0, ",", ".")."</td>
            <td border=1 align=right style=bold valign=middle size=5>".number_format($totalPinalti2, 0, ",", ".")."</td>
            <td border=1 align=right style=bold valign=middle size=5>".number_format($totalLevel2, 0, ",", ".")."</td>
            </tr>               
        </table> ";
        
    }
     if(!($export == 'excel')){
         $p->htmltable($html);
    }
}

    if($export =='excel'){
        $html = str_replace("width=80","width=200",$html);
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