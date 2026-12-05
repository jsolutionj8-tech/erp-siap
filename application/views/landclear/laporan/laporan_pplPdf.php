<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION
$_isW=0;
if(isset($is_w)) {
    $_isW = $is_w;
}

$p = new PDF();
//$txt="";

$is_images = '';
if ($first_level[0]->flag == 2) {
   $is_images = '<img align=left src="./img/key_report.jpg" width=35 height=35>';
}
$txt ='<table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td align="center" size=21 border=0 height=7>Persetujuan Dana Pembebasan Lahan</td>
          </tr>
       </table>';

$txt .= '<table width=40% border="0" cellspacing="0" cellpadding="0">
  
            <tr>
              <td width=35 size=7>Nama PT/Site</td>
              <td width=0>:</td>
              <td width=105 size=7>'.$first_level[0]->kode_pt.'&nbsp; &nbsp;&nbsp;=>&nbsp;&nbsp; '.$param['nama_pt'].'</td>
            <td width=110 align=right>'.$is_images.'</td>
            </tr>
            <tr>
              <td width=25 size=7>Nomor Permohonan</td>
              <td width=0>:</td>
              <td width=5 size=7>'.$first_level[0]->no_permohonan.'</td>
            
            </tr>
            <tr>
              <td width=25 size=7>Nomor Register</td>
              <td width=0>:</td>
              <td width=5 size=7>'.$first_level[0]->noreg.'</td>
            
            </tr>
            <tr>
              <td width=25 size=7>Tgl Permohonan</td>
              <td width=0>:</td>
              <td width=5 size=7>'.$first_level[0]->tgl_pemohon.'</td>
            </tr>           
          </table>';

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
            $approved1 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
        }
        if(trim($first_level[0]->id_approval2) !=''){
            $this->tool_model->create_approved($first_level[0]->id_approval2,$first_level[0]->tgl_approval2);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved2 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
        }
        if(trim($first_level[0]->id_approval3) !=''){
            $this->tool_model->create_approved($first_level[0]->id_approval3,'Tgl:'.$first_level[0]->tgl_approval3);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved3 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
        }
        if(trim($first_level[0]->id_approval4) !=''){
            $this->tool_model->create_approved($first_level[0]->id_approval4,'Tgl:'.$first_level[0]->tgl_approval4);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved4 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
        }
        if(trim($first_level[0]->id_approval5) !=''){
            $this->tool_model->create_approved($first_level[0]->id_approval5,'Tgl:'.$first_level[0]->tgl_approval5);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved5 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
        }
    
     $txt2 ='<table width="100%" border="1" cellspacing="0" cellpadding="0">
                <tr>
                  <td colspan="2" align="center">Disetujui oleh</td>
                  <td colspan="2" align="center">Diperiksa oleh</td>
                  <td width="19%" align="center">Dibuat oleh</td>
                </tr>
                <tr>
                  <td width="18%" height=20>'.$approved1.'</td>
                  <td width="20%" height=20>'.$approved2.'</td>
                  <td width="19%" height=20>'.$approved3.'</td>
                  <td width="24%" height=20>'.$approved4.'</td>
                  <td height=20>'.$approved5.'</td>
                </tr>
                <tr>
                  <td border=1101 align=center style=bold>'.$first_level[0]->npk1.'</span></td>
                  <td border=1101 align=center style=bold>'.$first_level[0]->npk2.'</td>
                  <td border=1101 align=center style=bold>'.$first_level[0]->npk3.'</td>
                  <td border=1101 align=center style=bold>'.$first_level[0]->npk4.'</td>
                  <td border=1101 align=center style=bold>'.$first_level[0]->npk5.'</td>
                </tr>
                <tr>
                  <td border=0111 align=center>'.$first_level[0]->jbt1.'</td>
                  <td border=0111 align=center>'.$first_level[0]->jbt2.'</td>
                  <td border=0111 align=center>'.$first_level[0]->jbt3.'</td>
                  <td border=0111 align=center>'.$first_level[0]->jbt4.'</td>
                  <td border=0111 align=center>'.$first_level[0]->jbt5.'</td>
                </tr>
              </table>'; 
$p->setHeader($txt,$_isW);
$p->setFooter($txt2); 
$p->SetMargins(5,12,5,55);
$p->AddPage('L');
$p->text(2,"",2,'C');
$p->setType('RPT_PPL1.1');

//set table heading firman
$html = '
    <table width=100% border=1>                           
        <tr repeat>
              <td width=1 rowspan=2 valign=bottom align=center bgcolor="#86DECF">No</td>
              <td width=2 rowspan=2 valign=bottom align=center bgcolor="#86DECF"><center>Persil</center></td>
              <td width=10 rowspan=2 valign="bottom" bgcolor="#86DECF"><center><strong>Nama Pemilik</strong></center></td>
              <td colspan=4 align=center valign=middle bgcolor="#86DECF"><strong>Luas (Ha)</strong></td>
              <td colspan=4 align=center valign=middle bgcolor="#86DECF"><strong>Biaya (Rp)</strong></td>
              <td width=5 rowspan=2 valign=middle bgcolor="#86DECF" align=center>Cost/Ha (Rp)</td>
              <td width=5 rowspan=2 valign=middle bgcolor="#86DECF" align=center>Diatas Plafon</td>
              <td width=5 rowspan=2 valign=middle bgcolor="#86DECF" align=center>Ket permhonan</td>
              <td width=5 rowspan=2 valign=middle bgcolor="#86DECF" align=center>Disetujui</td>
              <td width=5 rowspan=2 valign=middle bgcolor="#86DECF">Keterangan</td>
            </tr>
            <tr repeat>
                <td width=5 bgcolor="#86DECF"><center>Inti</center></td>
                <td width=5 bgcolor="#86DECF"><center>Tdk Layak</center></td>
                <td width=5 bgcolor="#86DECF"><center>Plasma</center></td>
                <td width=5 bgcolor="#86DECF"><center>Total</center></td>
                <td width=5 bgcolor="#86DECF"><center>Inti</center></td>
                <td width=5 bgcolor="#86DECF">Tdk Layak</td>
                <td width=5 bgcolor="#86DECF">ADM</td>
                <td width=5 bgcolor="#86DECF">Total</td>
            </tr>';
                $i= 0;
                $total_lp_inti=0;$total_lp_tdk_layak=0;$total_lp_plasma=0;$total_lp_total=0;$total_bg_inti=0;$total_bg_tdk_layak=0;$total_bg_admin=0;$total_bg_total=0;$total_cost=0;
                $total_disetujui_lp_inti=0;$total_disetujui_lp_tdk_layak=0;$total_disetujui_lp_plasma=0;$total_disetujui_lp_total=0;$total_disetujui_bg_inti=0;$total_disetujui_bg_tdk_layak=0;$total_disetujui_bg_admin=0;$total_disetujui_bg_total=0;
                $total_tdk_disetujui_lp_inti=0;$total_tdk_disetujui_lp_tdk_layak=0;$total_tdk_disetujui_lp_plasma=0;$total_tdk_disetujui_lp_total=0;$total_tdk_disetujui_bg_inti=0;$total_tdk_disetujui_bg_tdk_layak=0;$total_tdk_disetujui_bg_admin=0;$total_tdk_disetujui_bg_total=0;
                $total_dibayar=0;
                $total_tdk_dibayar=0;
                foreach ($second_level as $row) {
                    $i++;
                  if($row->plafon =="1")
                  {
                    $oke ="Ya";
                  }
                  else{ $oke ="Tidak";}

                  if($row->approve =="1")
                  {
                    $total_dibayar += $row->bg_total;
                    $appr ="Ya";
                    $total_disetujui_lp_inti += $row->lp_inti;
                    $total_disetujui_lp_tdk_layak += $row->lp_tdk_layak;
                    $total_disetujui_lp_plasma +=$row->lp_plasma;
                    $total_disetujui_lp_total +=$row->lp_total;
                    $total_disetujui_bg_inti +=$row->bg_inti;
                    $total_disetujui_bg_tdk_layak +=$row->bg_tdk_layak;
                    $total_disetujui_bg_admin +=$row->bg_admin;
                    $total_disetujui_bg_total +=$row->bg_total;
                  }
                  else{ 
                    $appr ="Tidak";
                    $total_tdk_dibayar +=$row->bg_total;
                    $total_tdk_disetujui_lp_inti += $row->lp_inti;
                    $total_tdk_disetujui_lp_tdk_layak += $row->lp_tdk_layak;
                    $total_tdk_disetujui_lp_plasma +=$row->lp_plasma;
                    $total_tdk_disetujui_lp_total +=$row->lp_total;
                    $total_tdk_disetujui_bg_inti +=$row->bg_inti;
                    $total_tdk_disetujui_bg_tdk_layak +=$row->bg_tdk_layak;
                    $total_tdk_disetujui_bg_admin +=$row->bg_admin;
                    $total_tdk_disetujui_bg_total +=$row->bg_total;
                  }

                  if(($row->lp_inti ==0) && ($row->lp_tdk_layak ==0)){
                    $cost = $row->bg_total / $row->lp_plasma;
                  }else{
                    $cost = $row->bg_total / ($row->lp_inti + $row->lp_tdk_layak);
                  }
    $html .="<tr>
                <td border=1 align=center size=7>".$i."</td>
                <td border=1 align=center size=7>".$row->no_persil."</td>
                <td border=1 align=center size=7 align=left>".$row->nama."</td>
                <td border=1 align=center size=7 align=right>".number_format($row->lp_inti,2,",",".")."</td>
                <td border=1 align=left size=7 align=right>".number_format($row->lp_tdk_layak,2,",",".")."</td>
                <td border=1 align=left size=7 align=right>".number_format($row->lp_plasma,2,",",".")."</td>
                <td border=1 align=left size=7 align=right>".number_format($row->lp_total,2,",",".")."</td>
                <td border=1 align=right size=7 align=right>".number_format($row->bg_inti, 2 ,",", ".")."</td>
                <td border=1 align=right size=7 align=right>".number_format($row->bg_tdk_layak, 2 ,",", ".")."</td>
                <td border=1 align=right size=7 align=right>".number_format($row->bg_admin, 2 ,",", ".")."</td>
                <td border=1 align=right size=7 align=right>".number_format($row->bg_total, 2 ,",", ".")."</td>
                <td border=1 align=right size=7 align=right>".number_format($cost, 2 ,",", ".")."</td>
                <td border=1 align=left size=7 align=right>".$oke."</td>
                <td border=1 align=center size=7>".$row->ket."</td>
                <td border=1 align=center size=7>".$appr."</td>
        <td border=1 align=center size=7>".$row->ket_gagal_appr."</td>
            </tr>";
            $total_lp_inti += $row->lp_inti;
            $total_lp_tdk_layak +=$row->lp_tdk_layak;
            $total_lp_plasma +=$row->lp_plasma;
            $total_lp_total +=$row->lp_total;
            $total_bg_inti += $row->bg_inti;
            $total_bg_tdk_layak += $row->bg_tdk_layak;
            $total_bg_admin +=$row->bg_admin;
            $total_bg_total +=$row->bg_total;
            
            }
    if(($total_lp_inti+$total_lp_tdk_layak) == 0){
      $total_cost =($total_bg_admin)/($total_lp_plasma) ;
    }else{
       $total_cost =($total_bg_inti + $total_bg_tdk_layak + $total_bg_admin )/($total_lp_inti+$total_lp_tdk_layak) ;
    }
    $html .='<tr style=bold >
                <td colspan=3 style=bold align=right size=6>Total</td>
                <td style=bold size=6 align=right>'.number_format($total_lp_inti,2,",",".").'</td>
                <td style=bold size=6 align=right>'.number_format($total_lp_tdk_layak,2,",",".").'</td>
                <td style=bold size=6 align=right>'.number_format($total_lp_plasma,2,",",".").'</td>
                <td style=bold size=6 align=right>'.number_format($total_lp_total,2,",",".").'</td>
                <td style=bold size=6 align=right>'.number_format($total_bg_inti,2,",",".").'</td>
                <td style=bold size=6 align=right>'.number_format($total_bg_tdk_layak,2,",",".").'</td>
                <td style=bold size=6 align=right>'.number_format($total_bg_admin,2,",",".").'</td>
                <td style=bold size=6 align=right>'.number_format($total_bg_total,2,",",".").'</td>
                <td colspan=5></td>
            </tr>
            <tr>
                <td colspan=3 style=bold align=right size=6>Total Disetujui</td>
                <td style=bold size=6 align=right>'.number_format($total_disetujui_lp_inti,2,",",".").'</td>
                <td style=bold size=6 align=right>'.number_format($total_disetujui_lp_tdk_layak,2,",",".").'</td>
                <td style=bold size=6 align=right>'.number_format($total_disetujui_lp_plasma,2,",",".").'</td>
                <td style=bold size=6 align=right>'.number_format($total_disetujui_lp_total,2,",",".").'</td>
                <td style=bold size=6 align=right>'.number_format($total_disetujui_bg_inti,2,",",".").'</td>
                <td style=bold size=6 align=right>'.number_format($total_disetujui_bg_tdk_layak,2,",",".").'</td>
                <td style=bold size=6 align=right>'.number_format($total_disetujui_bg_admin,2,",",".").'</td>
                <td style=bold size=6 align=right>'.number_format($total_disetujui_bg_total,2,",",".").'</td>
                <td colspan=4 style=bold align=right border=1110 > Total Dibayar</td>
                <td style=bold align=right >'.number_format($total_dibayar,2,",",".").' </td>
            </tr>
            <tr>
                <td colspan=3 style=bold align=right size=6>Total Tidak Disetujui</td>
                <td style=bold size=6 align=right>'.number_format($total_tdk_disetujui_lp_inti,2,",",".").'</td>
                <td style=bold size=6 align=right>'.number_format($total_tdk_disetujui_lp_tdk_layak,2,",",".").'</td>
                <td style=bold size=6 align=right>'.number_format($total_tdk_disetujui_lp_plasma,2,",",".").'</td>
                <td style=bold size=6 align=right>'.number_format($total_tdk_disetujui_lp_total,2,",",".").'</td>
                <td style=bold size=6 align=right>'.number_format($total_tdk_disetujui_bg_inti,2,",",".").'</td>
                <td style=bold size=6 align=right>'.number_format($total_tdk_disetujui_bg_tdk_layak,2,",",".").'</td>
                <td style=bold size=6 align=right>'.number_format($total_tdk_disetujui_bg_admin,2,",",".").'</td>
                <td style=bold size=6 align=right>'.number_format($total_tdk_disetujui_bg_total,2,",",".").'</td>
                <td colspan=4 style=bold align=right border=1110 > Total Tidak Dibayar</td>
                <td style=bold align=right >'.number_format($total_tdk_dibayar,2,",",".").' </td>
            </tr>';
$html .="</table>";

$html .= '';
ob_end_clean();
$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan PPL'.$date.'.pdf','D');
}else{
$p->output('Laporan PPL'.$date.'.pdf','I');
}
?>