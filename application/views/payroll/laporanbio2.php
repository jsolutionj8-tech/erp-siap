<?php
//require_once(basu_url()'lib/pdf2.inc.php');
ini_set('memory_limit', '-1');
##INIT PARAM
##INIT PARAM
global $txt;
$print ="";
    ##PARAM VALIDATION

    $p = new PDF();
    // Insert a dynamic image from a URL

    //set header
    $txt = '<table width="100%" align=center>
                <tr>        
                    <td align=center  size=25 border=0>Daftar Biodata</td>
                <tr>
            </table>';
    //set footer
    $txt2 = "
        "; 
    $p->setType("pay_rpt1.2"); 
    $p->setFooter($txt2);   
    $p->setHeader($txt);
    $p->SetMargins(5,20,5,15);
    $p->AddPage('L');
    $p->setfont('times','',10);
    $p->text(0,"",0,'C');
    $html = "<table width='100%'>
                <tr repeat>
                    <td rowspan=3 border=1011  bgcolor=#86decf valign=middle align=center size=9 width=5 >No </td>
                    <td border=1101  bgcolor=#86decf valign=middle align=center size=9>NPK </td>
                    <td border=1000  bgcolor=#86decf valign=middle align=left size=9>No.KTP </td>
                    <td rowspan=2 border=1011 colspan=3 size=9 bgcolor=#86decf valign=middle align=center>Masuk </td>
                    <td rowspan=2 border=1011 colspan=3 size=9 bgcolor=#86decf valign=middle align=center>Lahir </td>
                    <td rowspan=3 border=1 bgcolor=#86decf valign=middle align=center size=9 width=30 >Foto </td>
                </tr>
                <tr repeat>
                    <td border=1101  bgcolor=#86decf valign=middle size=9 asize=10 align=center>NPK. Atasan</td>
                    <td border=0  bgcolor=#86decf valign=middle size=9 align=left>Nama</td>
                </tr>
                <tr repeat>
                    <td border=1  bgcolor=#86decf valign=middle size=9 align=center>Jenis Kelamin</td>
                    <td border=0010  bgcolor=#86decf valign=middle size=9 align=left>Jabatan/Bagian</td>
                    <td border=0011  bgcolor=#86decf valign=middle size=9 align=center>Tanggal</td>
                    <td border=0011  bgcolor=#86decf valign=middle size=9 align=center>Tahun</td>
                    <td border=0011  bgcolor=#86decf valign=middle size=9 align=center>Bln</td>
                    <td border=0011  bgcolor=#86decf valign=middle size=9 align=center>Tanggal</td>
                    <td border=0011  bgcolor=#86decf valign=middle size=9 align=center>Tahun</td>
                    <td border=0011  bgcolor=#86decf valign=middle size=9 align=center>Bln</td>
                </tr>";

                $arr_lokasi = array();
                foreach ($detailLevel as $row) {
                    $first_lokasi = $row->lokasi;
                    if(!in_array(trim($row->lokasi), $arr_lokasi)) {
                        array_push($arr_lokasi, trim($row->lokasi));
                        if ($row->lokasi =='1'){
                            $lokasi = "HO";
                        }else if ($row->lokasi =='2'){
                            $lokasi= "SITE";
                        }else if ($row->lokasi =='3') {
                            $lokasi= "RO";
                        }else{
                            $lokasi= "";
                        }


                        $html .="<tr><td colspan=12 border=1 size=9 style=bold>---> ".$lokasi."</td></tr>";
                        $arr_kode_pt = array();
                        foreach ($detailLevel as $row2) {
                            $second_lokasi = $row2->lokasi;
                            $second_kodept = $row2->kode_pt;
                            $a  = $first_lokasi==$second_lokasi;
                            if($a){
                                if(!in_array(trim($row2->kode_pt.$row2->lokasi), $arr_kode_pt)) {
                                    array_push($arr_kode_pt, trim($row2->kode_pt.$row2->lokasi));
                                    $html .="<tr><td colspan=12 border=1 size=9 style=bold>PT: ".$row2->kode_pt." --- > ".$row2->nama_pt."</td></tr>";
                                    $arr_dept = array();                              
                                    foreach ($detailLevel as $row3) {
                                        $third_lokasi = $row3->lokasi;
                                        $third_kodept = $row3->kode_pt;
                                        $third_dept   = $row3->dept;
                                        $a  = $first_lokasi==$third_lokasi;
                                        $b  = $second_kodept==$third_kodept;

                                        if ($third_dept =='1'){
                                            $dept = "Tanaman";
                                        }else if ($third_dept =='2'){
                                            $dept = "Teknik";
                                        }else if ($third_dept =='3'){
                                            $dept = "Umum";
                                        }else if ($third_dept =='4'){
                                            $dept = "Pabrik";
                                        }else if ($third_dept =='5'){
                                            $dept = "CSR";
                                        }else if ($third_dept =='6'){
                                            $dept = "GIS";
                                        }else if ($third_dept =='7'){
                                            $dept = "SPI";
                                        }else {
                                            $dept = $third_dept;
                                        }

                                        if($a && $b) {
                                            if(!in_array(trim($row3->dept.$row3->kode_pt.$row3->lokasi), $arr_dept)) {
                                                array_push($arr_dept, trim($row3->dept.$row3->kode_pt.$row3->lokasi));
                                                $html .="<tr><td colspan=12 border=1 size=9 style=bold>Dept: ".$dept." </td></tr>";
                                                $j=0;
                                                foreach ($detailLevel as $row4) {
                                                    $detailLokasi = $row4->lokasi;
                                                    $detailKodePt = $row4->kode_pt; 
                                                    $detaildept = $row4->dept;

                                                    $a  = $first_lokasi==$detailLokasi;
                                                    $b  = $second_kodept==$detailKodePt;
                                                    $c  = $third_dept==$detaildept;

                                                    if ($row4->jenis_kelamin == '1'){
                                                        $jk = 'L';                            
                                                    }else{
                                                        $jk ='P';
                                                    }
                                                    if ($row->status_gaji == '1'){
                                                        $statusAktifitas = 'Tidak';                            
                                                    }else{
                                                        $statusAktifitas = 'Ya';     
                                                    }

                                                    if ($row4->foto != ''){
                                                        $foto = "<img src='".$row4->foto."' width=25 height=30>";
                                                    }else{
                                                       $foto='';
                                                    }

                                                    if($a && $b && $c){
                                                        $j++;
                                                        $html .="<tr>
                                                                    <td valign=middle align=right border=1 size=7 rowspan=6>".$j."</td>
                                                                    <td valign=middle align=center border=1 size=7 height=7>".$row4->no_npk."</td>
                                                                    <td valign=middle align=left border=1000 size=7> ".$row4->no_ktp."</td>
                                                                    <td valign=middle align=center border=1 size=7 rowspan=6>".$row4->tgl_masuk."</td>
                                                                    <td valign=middle align=center border=1 size=7 rowspan=6>".$row4->lama_kerja_tahun."</td>
                                                                    <td valign=middle align=center border=1 size=7 rowspan=6>".$row4->lama_kerja_bulan."</td>
                                                                    <td valign=middle align=center border=1 size=7 rowspan=6>".$row4->tgl_lahir."</td>
                                                                    <td valign=middle align=center border=1 size=7 rowspan=6>".$row4->umur_tahun."</td>
                                                                    <td valign=middle align=center border=1 size=7 rowspan=6>".$row4->umur_bulan."</td>
                                                                    <td valign=middle align=center border=1 size=7 rowspan=6 height=5>".$foto."</td>
                                                                 </tr>
                                                                 <tr>
                                                                    <td valign=middle align=center border=1 size=7 height=7>".$row4->npk_mandor."</td>
                                                                    <td valign=middle align=left border=0 size=7 >".$row4->nama."</td>


                                                                 </tr>
                                                                 <tr>
                                                                    <td valign=middle align=center border=1 size=7 rowspan=4>".$jk."</td>
                                                                    <td valign=middle align=left border=0 size=7>".$row4->alamat_1."</td>
                                                                  
                                                                 </tr>
                                                                 <tr>
                                                                    <td valign=middle align=left border=0 size=7>".$row4->alamat_3."</td>                                      
                                                                 </tr>
                                                                 <tr>                                    
                                                                    <td valign=middle align=left border=0 size=7>".$row4->telpon."</td>                                      
                                                                 </tr>
                                                                 <tr>
                                                                    <td valign=middle align=left border=0010 size=7>".$row4->bagian."</td>                                      
                                                                 </tr>";
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }    
                            } 
                        }   
                    }       
                }

    $html .="</table>";
    $p->ln(5);
    $p->htmltable($html);

    $date =  date('d-m-Y');
    if($print == 'print') {
        $p->output('Laporan Biodata foto'.$date.'.pdf','D');
    } else {
        $p->output('Laporan Biodata foto'.$date.'.pdf','I');
    }
?>