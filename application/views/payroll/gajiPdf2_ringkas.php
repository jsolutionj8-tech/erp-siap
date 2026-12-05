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

if (isset($tipe)  && $tipe =='10'){
    $periodeawal  = $firstLevel[0]->periode_awal;
    $periodeakhir = $firstLevel[0]->periode_akhir; 
}else{
    $periodeawal  = $periodeawal;
    $periodeakhir = $periodeakhir ;
}
//set header
$txt = '<table width="100%" align=center>
        <tr>
    
            <td align=center  size=20 border=0>Rekap Berita Acara Hasil Kerja</td>
        <tr>
         <tr>
    
            <td align=center  size=5 border=0>NO : '.str_replace('_','/',$no_ba).'</td>
        <tr>
        <tr>
            <td size=7>Periode kerja :  '.$periodeawal.' s/d '.$periodeakhir.'</td>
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
$totalHk2_lalu=0;
$totalHk2=0;
$totalHk2_akumulasi=0;

$totalAmmount_lalu2=0;
$totalAmmount2=0;
$totalAmmount_akumulasi2=0;

$totalFisik2_lalu=0;
$totalFisik2=0;
$totalFisik2_akumulasi=0;
if($export =='excel'){
        $html = '
        <table width="100%"  >                           
            <tr repeat >
                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=7>No.</td>
                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=7>Aktifitas</td>
                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=7 width=80>Keterangan</td>
                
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
        $p->setType("pay_trans2.4");  
        $p->SetMargins(5,12,5,80);
        }else{
            $txt2='';
            $p->setType('Pay_rpt2.8');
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


    $totalHk_lalu=0;
    $totalHk=0;
    $totalHk_akumulasi=0;

    $totalAmmount_lalu=0;
    $totalAmmount=0;
    $totalAmmount_akumulasi=0;

    $totalFisik_lalu=0;
    $totalFisik=0;
    $totalFisik_akumulasi=0;
    foreach ($firstLevel as $row) {
        $secondfAfdelling = $row->kode_blok;
        
        if ($firstAfdelling === $secondfAfdelling){  
            $firstKodeActivity = $row->kode_activity;
            $namapekerjaan = $row->nama_pekerjaan; 
            $totalHk_lalu +=$row->hk_lalu;
            $totalHk +=$row->hk;
            $totalHk_akumulasi +=$row->hk_akumulasi;

            $totalAmmount_lalu +=$row->ammount_lalu;
            $totalAmmount +=$row->ammount;
            $totalAmmount_akumulasi +=$row->ammount_akumulasi;

            $totalFisik_lalu +=$row->fisik_hasil_lalu;
            $totalFisik +=$row->fisik_hasil;
            $totalFisik_akumulasi+=$row->fisik_hasil_akumulasi; 
            $i++;
            $html .='<tr>
                        <td border=1 align=right height=7 valign=middle size=5>'.$i.'</td>
                        <td border=1 align=center valign=middle size=5>'.$row->kode_activity.'</td>
                        <td border=1  size=5>'.$row->nama_pekerjaan.'</td>
                        <td border=1 align=right valign=middle size=5>'.number_format($row->hk_lalu,1, ",", ".").'</td>
                        <td border=1 align=right valign=middle size=5>'.number_format($row->hk, 1, ",", ".").'</td>
                        <td border=1 align=right valign=middle size=5>'.number_format($row->hk_akumulasi,1, ",", ".").'</td>
                        <td border=1 align=right valign=middle size=5>'.number_format($row->fisik_hasil_lalu, 2, ",", ".").'</td>
                        <td border=1 align=right valign=middle size=5>'.number_format($row->fisik_hasil, 2, ",", ".").'</td>
                        <td border=1 align=right valign=middle size=5>'.number_format($row->fisik_hasil_akumulasi, 2,",", ".").'</td>
                        <td border=1 align= right valign=middle size=5 >'.number_format($row->ammount_lalu, 0, ",", ".").'</td>
                        <td border=1 align=right valign=middle size=5>'.number_format($row->ammount, 0, ",", ".").'</td>
                         <td border=1 align=right valign=middle size=5>'.number_format($row->ammount_akumulasi, 0, ",", ".").'</td>

                    </tr>                   
                    ';
   
        //$total += $subtotal;
        }
    }  

    $html .="<tr>
                <td border=1 align=right colspan=3 size=5 style=bold>Total Afdelling ".$data->kode_blok."</td>
                <td border=1 align=right size=5 style=bold style=bold>".number_format(round($totalHk_lalu),1, ",", ".")."</td>
                <td border=1 align=right size=5 style=bold>".number_format($totalHk, 1, ",", ".")."</td>
                <td border=1 align=right size=5 style=bold>".number_format($totalHk_akumulasi, 1, ",", ".")."</td>
                <td border=1 align=right size=5 style=bold>".number_format($totalFisik_lalu, 2, ",", ".")."</td>
                <td border=1 align=right size=5 style=bold>".number_format($totalFisik, 2 ,",", ".")."</td>
                <td border=1 align=right size=5 style=bold>".number_format($totalFisik_akumulasi, 2, ",", ".")."</td>
                <td border=1 align=right size=5 style=bold>".number_format($totalAmmount_lalu, 0, ",", ".")."</td>
                <td border=1 align=right size=5 style=bold>".number_format($totalAmmount, 0, ",", ".")."</td>
                <td border=1 align=right size=5 style=bold>".number_format($totalAmmount_akumulasi, 0, ",", ".")."</td>
            </tr> 
                 
    ";
    $totalHk2_lalu +=$totalHk_lalu;
    $totalHk2 +=$totalHk;
    $totalHk2_akumulasi += $totalHk_akumulasi;

    $totalAmmount_lalu2 +=$totalAmmount_lalu;
    $totalAmmount2 += $totalAmmount;
    $totalAmmount_akumulasi2 += $totalAmmount_akumulasi;

    $totalFisik2_lalu += $totalFisik_lalu;
    $totalFisik2 += $totalFisik;
    $totalFisik2_akumulasi += $totalFisik_akumulasi;
    $x++;
    

    if ($x === $countafd){
        $html .="<tr>
                    <td border=1 align=right colspan=3  style=bold size=5>Total Keseluruhan</td>
                    <td border=1 align=right  size=5 style=bold>".number_format($totalHk2_lalu, 1, ",", ".")."</td>
                    <td border=1 align=right  size=5 style=bold>".number_format($totalHk2, 1, ",", ".")."</td>
                    <td border=1 align=right  size=5 style=bold>".number_format($totalHk2_akumulasi, 1, ",", ".")."</td>
                    <td border=1 align=right  size=5 style=bold>".number_format($totalFisik2_lalu, 2, ",", ".")."</td>
                    <td border=1 align=right  size=5 style=bold>".number_format($totalFisik2, 2, ",", ".")."</td>
                    <td border=1 align=right  size=5 style=bold>".number_format($totalFisik2_akumulasi, 2, ",", ".")."</td>
                    <td border=1 align=right  size=5 style=bold>".number_format($totalAmmount_lalu2, 0, ",", ".")."</td>
                    <td border=1 align=right  size=5 style=bold>".number_format($totalAmmount2, 0, ",", ".")."</td>
                    <td border=1 align=right  size=5 style=bold>".number_format($totalAmmount_akumulasi2, 0, ",", ".")."</td>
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