<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();
// Insert a dynamic image from a URL

$txt = '<table width="100%" align=center>
            <tr>
                <td align=center  size=24 border=0>Daftar Pembebasan Lahan</td>
            <tr>
            <tr>
                <td align=left  size=18 border=0></td>
            <tr>
        </table>

      ';

      
$p->setHeader($txt);
$p->setFooter(''); 
$p->SetMargins(5,5,5,13);
$p->AddPage('L');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('lc_rpt1.1');

$html = '
        <table width="100%"  border=1>                           
            <tr repeat >
                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=9 width=5>No</td>
                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=9 >No.KTP/Nama/Pekerjaan/Alamat</td>
                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=9 width=30>No.Persil/Vegetasi</td>
                <td rowspan=2 border=1 valign=middle align=center  bgcolor="#86decf" size=9 width=40>Lokasi Lahan</td>
                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=9 width=10>Luas Tanah</td>
                <td colspan=4 border=1101 valign=middle align=center bgcolor="#86decf" size=9  >kebun (Ha)</td>
                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=9 >Harga Tanah</td>
                <td rowspan=2 border=1 valign=middle align=center bgcolor="#86decf" size=9 >Total Bayar</td>
            </tr>
            <tr repeat >
                 <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >%</td>
                 <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Inti</td>
                 <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Plasma</td>
                 <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >TL</td>
            </tr>
   
        </table>';
$i=1;        

foreach ($firstlevel as $row){
    $first_pt = $row->kode_pt;    
    $html .='<tr>
                <td border=1 size=7 height=7 align=left style=bold colspan=11>Kebun : '.$row->kode_pt.' -> '.$row->nama_pt.'</td>            
          </tr>';
    $total_estate = 0;
    
    $total_pembebasan=0;
    $total_adm=0;
    $total_tdk_layak=0;
    $total_sudah_dibayar=0;
    $total_belum_dibayar=0;
    $st_luas_tanah=0;
    $st_inti=0;
    $st_plasma=0;
    $st_tl=0;
    foreach ($secondlevel as $row2){
        $second_pt = $row2->kode_pt;
        $first_kec = $row2->kecamatan;
        $a = $first_pt==$second_pt;
        if ($a){
              $html .='<tr>
                <td border=1 size=7 height=7 align=left style=bold colspan=11>Kecamatan : '.$row2->kecamatan.'</td>            
          </tr>';
            $total_kecamatan=0;
            $kc_luas_tanah=0;
            $kc_inti=0;
            $kc_plasma=0;
            $kc_tl=0;
             
           foreach ($thirdlevel as $row3){
                $third_pt = $row3->kode_pt;
                $second_kec = $row3->kecamatan;
                $first_desa = $row3->desa;
                $a = $first_pt==$third_pt;
                $b = $first_kec==$second_kec;
                
                if ($a && $b){
                      $html .='<tr>
                        <td border=1 size=7 height=7 align=left style=bold colspan=11>Desa : '.$row3->desa.'</td>            
                    </tr>';
                    
                    $total_desa = 0;
                    $ds_luas_tanah=0;
                    $ds_inti=0;
                    $ds_plasma=0;
                    $ds_tl=0;
                    $t_pembebasan=0;
                    $t_adm=0;
                    $t_tdk_layak=0;
                    
                    foreach ($fourthlevel as $row4){
                        $fourth_pt = $row4->kode_pt;
                        $third_kec = $row4->kecamatan;
                        $second_desa = $row4->desa;
                        $a = $first_pt==$fourth_pt;
                        $b = $first_kec==$third_kec;
                        $c = $first_desa == $second_desa;
                        if ($a && $b && $c){

                            if($row4->tanah_prsh =='0' || $row4->total_dibayar ==''){
                                $harga_tanah= '0';
                            }else{
                                $harga_tanah= $row4->total_dibayar / $row4->tanah_prsh;
                            }

                            $total_desa  = (int)$row4->total_dibayar + (int)$row4->t_vgts_4 + (int)$row4->t_vgts_5;
                            $total_kecamatan += $total_desa;
                            $total_pembebasan += floatval($row4->total_dibayar);
                            $total_adm += floatval($row4->t_vgts_4);
                            $total_tdk_layak += floatval($row4->t_vgts_5);

                            if ($row4->status_bayar == '2') {
                                $flag1 = '<img align="right" src="./img/check-box.jpg" width=25 height=25>';
                                $total_sudah_dibayar += floatval($total_desa);
                            }else{
                                $flag1='';
                                $total_belum_dibayar += floatval($total_desa);
                            }
     
                            $html .='<tr>
                                <td border=1 size=7 height=7 align=left rowspan=6>'.$i.'</td>  
                                <td border=1101 size=7 height=7 align=left >'.$row4->no_ktp.' - '.$row4->nama.'</td>  
                                <td border=1101 size=7 height=7 align=center >'.$row4->no_persil.'</td>  
                                <td border=1101 size=7 height=7 align=left >Desa : '.$row4->desa.'</td>  
                                <td border=1 size=7 height=7 align=right >'.number_format($row4->luas_tanah,2,',','.').'</td>  
                                <td border=1 size=7 height=7 align=right >'.number_format($row4->persen_prsh,2,',','.').'</td>  
                                <td border=1 size=7 height=7 align=right >'.number_format($row4->tanah_prsh,2,',','.').'</td>  
                                <td border=1 size=7 height=7 align=right >'.number_format($row4->tanah_pmilik,2,',','.').'</td>  
                                <td border=1 size=7 height=7 align=right >'.number_format($row4->l_vgts_5,2,',','.').'</td>  
                                <td border=1 size=7 height=7 align=right >'.number_format($harga_tanah,0,',','.').'</td>  
                                <td border=1 size=7 height=7 align=right >'.number_format($row4->total_dibayar,0,',','.').'</td>    
                            </tr>';
                            $html .='<tr>
                                <td border=0101 size=7 height=7 align=left >'.$row4->pekerjaan.'</td>  
                                <td border=0101 size=7 height=7 align=center >'.$row4->vegetasi.'</td>  
                                <td border=0101 size=7 height=7 align=left >Kecamatan : '.$row4->kecamatan.'</td>  
                                <td border=0101 size=7 height=7 align=right >'.$row4->lokasi_1.'</td>  
                                <td border=1 size=7 height=7 align=right colspan=2>'.$row4->vgts_1.'</td>  
                                <td border=1 size=7 height=7 align=right >'.$row4->l_vgts_1.'</td> 
                                <td border=1 size=7 height=7 align=right >'.number_format($row4->h_vgts_1,0,',','.').'</td> 
                                <td border=1 size=7 height=7 align=right >'.number_format($row4->t_vgts_1,0,',','.').'</td> 
                                <td border=1 size=7 height=7 align=right rowspan=3>'.$flag1.'</td> 
               
                            </tr>';
                             $html .='<tr>
                                <td border=0101 size=7 height=7 align=left >'.$row4->alamat_1.', '.$row4->alamat_2.'</td>  
                                <td border=0101 size=7 height=7 align=left >AFD. Blok  : '.$row4->lokasi_1.'</td>  
                                <td border=0101 size=7 height=7 align=left >Kabupaten :'.$row4->kabupaten.'</td>  
                                <td border=1 size=7 height=7 align=right >'.$row4->lokasi_2.'</td>  
                                <td border=1 size=7 height=7 align=right colspan=2>'.$row4->vgts_2.'</td>  
                                <td border=1 size=7 height=7 align=right >'.$row4->l_vgts_2.'</td> 
                                <td border=1 size=7 height=7 align=right >'.number_format($row4->h_vgts_2,0,',','.').'</td> 
                                <td border=1 size=7 height=7 align=right >'.number_format($row4->t_vgts_2,0,',','.').'</td> 
                            </tr>';
                            $html .='<tr>
                                <td border=0111 size=7 height=7 align=left rowspan=3></td>  
                                <td border=0101 size=7 height=7 align=left >Tanggal  : '.$row4->tgl_pembebasan.'</td>  
                                <td border=0111 size=7 height=7 align=left rowspan=3>Provinsi :'.$row4->provinsi.'</td>  
                                <td border=1 size=7 height=7 align=right >'.$row4->lokasi_3.'</td>  
                                <td border=1 size=7 height=7 align=right colspan=2>'.$row4->vgts_3.'</td>  
                                <td border=1 size=7 height=7 align=right >'.$row4->l_vgts_3.'</td> 
                                <td border=1 size=7 height=7 align=right >'.number_format($row4->h_vgts_3,0,',','.').'</td> 
                                <td border=1 size=7 height=7 align=right >'.number_format($row4->t_vgts_3,0,',','.').'</td>  
                            </tr>';
                             $html .='<tr>
                                <td border=0111 size=7 height=7 align=left rowspan=2>No. Berkas : '.$row4->nomer_berkas.'</td>  
                                <td border=1 size=7 height=7 align=right >'.$row4->lokasi_4.'</td>  
                                <td border=1 size=7 height=7 align=right colspan=2>'.$row4->vgts_4.'</td>  
                                <td border=1 size=7 height=7 align=right >'.$row4->l_vgts_4.'</td> 
                                <td border=1 size=7 height=7 align=right >'.number_format($row4->h_vgts_4,0,',','.').'</td> 
                                <td border=1 size=7 height=7 align=right >'.number_format($row4->t_vgts_4,0,',','.').'</td> 
                                <td border=1 size=7 height=7 align=right >'.number_format($row4->t_vgts_4,0,',','.').'</td>  
                            </tr>';
                             $html .='<tr>
                             
                                <td border=1 size=7 height=7 align=right >'.$row4->lokasi_5.'</td>  
                                <td border=1 size=7 height=7 align=right colspan=2>'.$row4->vgts_5.'</td>  
                                <td border=1 size=7 height=7 align=right >'.$row4->l_vgts_5.'</td> 
                                <td border=1 size=7 height=7 align=right >'.number_format($row4->h_vgts_5,0,',','.').'</td> 
                                <td border=1 size=7 height=7 align=right >'.number_format($row4->t_vgts_5,0,',','.').'</td> 
                                <td border=1 size=7 height=7 align=right >'.number_format($row4->t_vgts_5,0,',','.').'</td>  
                            </tr>';
                            $i++;
                           

                            //total lusan desa
                            $ds_luas_tanah +=$row4->luas_tanah;
                            $ds_inti       +=$row4->tanah_prsh;
                            $ds_plasma     +=$row4->tanah_pmilik;
                            $ds_tl         +=$row4->l_vgts_5;

                            
                          
                        }

                        
                    }
                    $html  .='<tr>
                                        <td border=1 size=7 height=7 align=right style=bold colspan=4>Total '.$row3->desa.' </td>       
                                        <td border=1 size=7 height=7 align=right style=bold > '.number_format($ds_luas_tanah,2,',','.').'</td>       
                                        <td border=1 size=7 height=7 align=right style=bold colspan=2> '.number_format($ds_inti,2,',','.').'</td>       
                                        <td border=1 size=7 height=7 align=right style=bold > '.number_format($ds_plasma,2,',','.').'</td>       
                                        <td border=1 size=7 height=7 align=right style=bold > '.number_format($ds_tl,2,',','.').'</td>     
                                        <td border=1 size=7 height=7 align=right style=bold > &nbsp;</td>          
                                        <td border=1 size=7 height=7 align=right style=bold colspan=10>'.number_format($total_desa,0,',','.').'</td>            
                                    </tr>';

                      //total lusan kecamatan
                        $kc_luas_tanah +=$ds_luas_tanah;
                        $kc_inti       +=$ds_inti;
                        $kc_plasma     +=$ds_plasma;
                        $kc_tl         +=$ds_tl;

                        //$total_kecamatan += $total_desa;

                   
                }

                 
               
            }
            
            $html  .='<tr>
                             <td border=1 size=7 height=7 align=right style=bold colspan=4>Total '.$row2->kecamatan.'</td>       
                                <td border=1 size=7 height=7 align=right style=bold > '.number_format($kc_luas_tanah,2,',','.').'</td>       
                                <td border=1 size=7 height=7 align=right style=bold colspan=2> '.number_format($kc_inti,2,',','.').'</td>       
                                <td border=1 size=7 height=7 align=right style=bold > '.number_format($kc_plasma,2,',','.').'</td>       
                                <td border=1 size=7 height=7 align=right style=bold > '.number_format($kc_tl,2,',','.').'</td>     
                                <td border=1 size=7 height=7 align=right style=bold > &nbsp;</td>          
                                <td border=1 size=7 height=7 align=right style=bold colspan=10>'.number_format($total_kecamatan,0,',','.').'</td>                 
                        </tr>';
                        //total lusan estate
    $st_luas_tanah +=$kc_luas_tanah;
    $st_inti       +=$kc_inti;
    $st_plasma     +=$kc_plasma;
    $st_tl         +=$kc_tl;
    $total_estate  += $total_kecamatan;

        }

    
    }
    

    $html  .='<tr>
                 <td border=1 size=7 height=7 align=right style=bold colspan=4>Total '.$row->nama_pt.'</td>       
                                        <td border=1 size=7 height=7 align=right style=bold > '.number_format($st_luas_tanah,2,',','.').'</td>       
                                        <td border=1 size=7 height=7 align=right style=bold colspan=2> '.number_format($st_inti,2,',','.').'</td>       
                                        <td border=1 size=7 height=7 align=right style=bold > '.number_format($st_plasma,2,',','.').'</td>       
                                        <td border=1 size=7 height=7 align=right style=bold > '.number_format($st_tl,2,',','.').'</td>     
                                        <td border=1 size=7 height=7 align=right style=bold > &nbsp;</td>          
                                        <td border=1 size=7 height=7 align=right style=bold colspan=10>'.number_format($total_estate,0,',','.').'</td>                            
            </tr>';
}

 $html  .='<tr>
                <td border=1101 size=8 height=7 align=right style=bold colspan=10>Total Pembebasan</td>       
                <td border=1101 size=7 height=7 align=right style=bold > '.number_format($total_pembebasan,2,',','.').'</td>       
            </tr>
            <tr>
                 <td border=0101 size=8 height=7 align=right style=bold colspan=10>Total Administrasi</td>       
                <td border=0101 size=7 height=7 align=right style=bold > '.number_format($total_adm,2,',','.').'</td>                                                
                                                                
            </tr>
            <tr>
                <td border=0101 size=8 height=7 align=right style=bold colspan=10>Total Tidak Layak</td>       
                <td border=0101 size=7 height=7 align=right style=bold > '.number_format($total_tdk_layak,2,',','.').'</td>       
            </tr>
            <tr>
                <td border=0101 size=8 height=7 align=right style=bold colspan=10>Total Sudah Dibayar</td>       
                <td border=0101 size=7 height=7 align=right style=bold > '.number_format($total_sudah_dibayar,2,',','.').'</td>       
            </tr>
            <tr>
                <td border=0111 size=8 height=7 align=right style=bold colspan=10>Total Belum Dibayar</td>       
                <td border=0111 size=7 height=7 align=right style=bold > '.number_format($total_belum_dibayar,2,',','.').'</td>       
            </tr>';


$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('laporan pembebasan lahan'.$date.'.pdf','D');
}else{
$p->output('laporan pembebasan lahan'.$date.'.pdf','I');
}
?>