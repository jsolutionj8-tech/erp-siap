<?php
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
ini_set('memory_limit', '-1');

global $txt;
$print ="";
    ##PARAM VALIDATION

    $p = new PDF();
    // Insert a dynamic image from a URL

    //set header
    $txt = '<table width="100%" align=center>
                <tr>            
                    <td align=center  valign=middle size=15 border=0>Rekap Bonus/THR</td>
                <tr>
                <tr>            
                    <td align=center  valign=middle size=10 border=0>'.$heading[0]->nama_pt.'</td>
                <tr>
                <tr repeat><td height=3></td></tr>
            </table>';
    $txt .= '<table width="100%">                           
                <tr>
                    <td border=0 size=8 width=35>No. Transaksi</td>
                    <td border=0 size=8 width=2>:</td>
                    <td border=0 size=8>'.$heading[0]->no_bonus.'</td>
                </tr>
                <tr>
                    <td border=0 size=8 width=35>Tgl. THR/Bonus</td>
                    <td border=0 size=8 width=2>:</td>
                    <td border=0 size=8>'.$heading[0]->tgl_bonus.'</td>
                </tr>
                <tr>
                    <td border=0 size=8 width=35>Keterangan</td>
                    <td border=0 size=8 width=2>:</td>
                    <td border=0 size=8>'.$heading[0]->keterangan.'</td>
                </tr>
            </table>';   

    $approved1='';
    $approved2='';
    $approved3='';
    $approved4='';
    $approved5='';
    
    if(trim($heading[0]->id_approval1) != '' ){
        $this->tool_model->create_approved($heading[0]->id_approval1,'Tgl:'.$heading[0]->tgl_approval1);
        $path = "./barcode/approved.png";
        $data = file_get_contents($path);

        $base64 = base64_encode($data);
        $approved1 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
    }
    if(trim($heading[0]->id_approval2) !=''){
        $this->tool_model->create_approved($heading[0]->id_approval2,$heading[0]->tgl_approval2);
        $path = "./barcode/approved.png";
        $data = file_get_contents($path);

        $base64 = base64_encode($data);
        $approved2 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
    }
    if(trim($heading[0]->id_approval3) !=''){
        $this->tool_model->create_approved($heading[0]->id_approval3,'Tgl:'.$heading[0]->tgl_approval3);
        $path = "./barcode/approved.png";
        $data = file_get_contents($path);

        $base64 = base64_encode($data);
        $approved3 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
    }
    if(trim($heading[0]->id_approval4) !=''){
        $this->tool_model->create_approved($heading[0]->id_approval4,'Tgl:'.$heading[0]->tgl_approval4);
        $path = "./barcode/approved.png";
        $data = file_get_contents($path);

        $base64 = base64_encode($data);
        $approved4 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
    }
    if(trim($heading[0]->id_approval5) !=''){
        $this->tool_model->create_approved($heading[0]->id_approval5,'Tgl:'.$heading[0]->tgl_approval5);
        $path = "./barcode/approved.png";
        $data = file_get_contents($path);

        $base64 = base64_encode($data);
        $approved5 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
    }        
    //set footer
    $txt2 ='<table width="100%" border=1>
               <tr>
                    <td colspan=4 border=0 height=30></td>
               </tr>
                <tr>
                    <td border=1 align=center  style=bold>Disetujui,</td>
                    <td border=1 align=center  style=bold>Disetujui,</td>
                    <td border=1 align=center  style=bold>Disetujui,</td>
                    <td border=1 align=center  style=bold>Disetujui,</td>
                    <td border=1 align=center  style=bold>Disetujui,</td>
                </tr>
                <tr>
                    <td border=1 height=20 align=center style=bold>'.$approved1.'</td>
                    <td border=1 align=center style=bold>'.$approved2.'</td>
                    <td border=1 align=center style=bold>'.$approved3.'</td>
                    <td border=1 align=center style=bold>'.$approved4.'</td>
                    <td border=1 align=center style=bold>'.$approved5.'</td>
                </tr>
                <tr>
                    <td border=1101 align=center style=bold>'.$heading[0]->nama_npk1.'</td>
                    <td border=1101 align=center style=bold>'.$heading[0]->nama_npk2.'</td>
                    <td border=1101 align=center style=bold>'.$heading[0]->nama_npk3.'</td>
                    <td border=1101 align=center style=bold>'.$heading[0]->nama_npk4.'</td>
                    <td border=1101 align=center style=bold>'.$heading[0]->nama_npk5.'</td>
                </tr>
                <tr>
                    <td border=0111 align=center style=bold>'.$heading[0]->jabatan1.'</td>
                    <td border=0111 align=center style=bold>'.$heading[0]->jabatan2.'</td>
                    <td border=0111 align=center style=bold>'.$heading[0]->jabatan3.'</td>
                    <td border=0111 align=center style=bold>'.$heading[0]->jabatan4.'</td>
                    <td border=0111 align=center style=bold>'.$heading[0]->jabatan5.'</td>
                </tr>
            </table>';

    $p->setType("pay_trans3"); 
    $p->setFooter($txt2);   
    $p->setHeader($txt);
    $p->SetMargins(5,15,5,85);
    $p->AddPage('P');
    $p->setfont('times','',15);
    $p->text(0,"",0,'C');

    if($heading[0]->status_gaji == '2') {
        $html .='<table width=100% border=1 >
                <tr repeat>
                    <td align="center" width=10 size=8 bgcolor=#86decf height=12 valign=middle><b>No.</b></td>
                    <td align="center" width=20 size=8 bgcolor=#86decf valign=middle><b>NPK</b></td>
                    <td align="left" size=8 bgcolor=#86decf valign=middle><b>NAMA ANGGOTA  </b></td>
                    <td align="center" width=25 size=8 bgcolor=#86decf valign=middle><b>TGL MASUK  </b></td>
                    <td align="right" width=25 size=8 bgcolor=#86decf valign=middle><b>NILAI  </b></td>
                </tr>';
    } else {
        $html .='<table width=100% border=1 >
                <tr repeat>
                    <td align="center" width=10 size=8 bgcolor=#86decf height=12 valign=middle><b>No.</b></td>
                    <td align="center" width=20 size=8 bgcolor=#86decf valign=middle><b>NPK</b></td>
                    <td align="left"  size=8 bgcolor=#86decf valign=middle><b>NAMA ANGGOTA  </b></td>
                    <td align="center" size=8 bgcolor=#86decf width=12 valign=middle><b>TANGGAL MASUK  </b></td>
                    <td align="right" size=8 bgcolor=#86decf width=20 valign=middle><b>GAJI POKOK  </b></td>
                    <td align="right" size=8 bgcolor=#86decf width=20 valign=middle><b>TUNJ. MAKAN  </b></td>
                    <td align="right" size=8 bgcolor=#86decf width=20 valign=middle><b>TUNJ. JABATAN  </b></td>
                    <td align="right" size=8 bgcolor=#86decf width=10 valign=middle><b>PERSEN  </b></td>
                    <td align="right" size=8 bgcolor=#86decf width=20 valign=middle><b>NILAI  </b></td>
                    <td align="right" size=8 bgcolor=#86decf width=20 valign=middle><b>PEND. LAINNYA  </b></td>
                    <td align="right" size=8 bgcolor=#86decf width=20 valign=middle><b>TOTAL  </b></td>
                </tr>';
    } 

    
    $grandtotal = 0;
    $grandtotal2 = 0;
    foreach ($heading as $mandorH){
        $firstMandor  = $mandorH->mandor;
        $firstID      = $mandorH->no_bonus;
        
        $html .= '<tr>
                    <td colspan="11" height=10 valign=middle size=8 style=bold > <b>NPK/Nama Atasan => '. $mandorH->mandor.'/'.$mandorH->nama_mandor.'</b></td>
                 </tr>';
        $i=1;
        $total = 0;
        $total2 = 0;
        foreach($detail as $dt){
            $secondID     = $dt->no_bonus;
            $secondMandor = $dt->mandor;
            $b = $secondID == $firstID;
            $c = $secondMandor == $firstMandor;
            if ($b && $c){
                $total +=$dt->gtotal;
                $total2 +=$dt->nilai;
                $pengali = $dt->pengali * 100 .'%'; 
                if($heading[0]->status_gaji == '2') {
                    $html .="<tr>
                           <td height=7 align=center valign=middle size=7>".$i."</td>
                           <td valign=middle align=center size=7>".$dt->npk_kar."</td>
                           <td valign=middle size=7>".$dt->nama_kar."</td>
                           <td valign=middle align=center size=7>".$dt->tgl_masuk."</td>
                           <td valign=middle size=7 align=right>".number_format($dt->nilai,0,',','.')."</td>
                        </tr>";  
                        $i++;
                } else {
                    $html .="<tr>
                           <td height=7 align=center valign=middle size=6>".$i."</td>
                           <td valign=middle align=center size=6>".$dt->npk_kar."</td>
                           <td valign=middle size=6>".$dt->nama_kar."</td>
                           <td valign=middle align=center size=6>".$dt->tgl_masuk."</td>
                           <td valign=middle size=6 align=right>".number_format($dt->gaji_pokok,0,',','.')."</td>
                           <td valign=middle size=6 align=right>".number_format($dt->t_makan,0,',','.')."</td>
                           <td valign=middle size=6 align=right>".number_format($dt->t_jabatan,0,',','.')."</td>
                           <td valign=middle size=6 align=right>".$pengali."</td>
                           <td valign=middle size=6 align=right>".number_format($dt->nilai,0,',','.')."</td>
                           <td valign=middle size=6 align=right>".number_format($dt->p_lain_lain,0,',','.')."</td>
                           <td valign=middle size=6 align=right>".number_format($dt->gtotal,0,',','.')."</td>
                        </tr>";  
                        $i++;
                }     
            }    
        }
        $grandtotal +=$total;
        $grandtotal2 +=$total2;
        if($heading[0]->status_gaji == '2') {
            $html .= "<tr>
                   <td height=7 align=right valign=middle size=7 style=bold colspan=4>TOTAL</td>
                   <td valign=middle size=7 align=right style=bold >".number_format($total2,0,',','.')."</td>
                  </tr>
                  </table>";  
        } else {
            $html .= "<tr>
                   <td height=7 align=right valign=middle size=7 style=bold colspan=10>SUB TOTAL</td>
                   <td valign=middle size=7 align=right style=bold >".number_format($total,0,',','.')."</td>
                  </tr>
                  </table>";  
        }
        
    } 
    if($heading[0]->status_gaji == '2') {
        $html .="<tr>
                <td height=7 align=right valign=middle size=7 style=bold colspan=4>GRAND TOTAL</td>
                <td valign=middle size=7 align=right style=bold >".number_format($grandtotal2,0,',','.')."</td>
            </tr></table>";
    } else {
        $html .="<tr>
                <td height=7 align=right valign=middle size=7 style=bold colspan=10>GRAND TOTAL</td>
                <td valign=middle size=7 align=right style=bold >".number_format($grandtotal,0,',','.')."</td>
            </tr></table>";
    }
    

$p->htmltable($html); 
$date =  date('d-m-Y');
if($print == 'print'){
    $p->output('Laporan bonus'.$date.'.pdf','D');
}else{
    $p->output('Laporan bonus'.$date.'.pdf','I');
}
?>