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
                    <td align=center  valign=middle size=25 border=0>Master Kemandoran</td>
                <tr>
            </table>  ';
    //set footer
    $txt2 = "
        "; 
    foreach ($heading as $mandorH){
        $p->setType("pay_master3"); 
        $p->setFooter($txt2);   
        $p->setHeader($txt);
        $p->SetMargins(5,15,5,15);
        $p->AddPage('P');
        $p->setfont('times','',15);
        $p->text(0,"",0,'C');
        $firstKodePT = $mandorH->kode_pt;
        $firstMandor = $mandorH->no_npk;
        switch ($mandorH->dept) {
            case "1":
                $dept = "Tanaman";
              
            case "2":
                $dept = "Teknik";
               
            case "3":
                $dept = "Umum";
               
            case "4":
                $dept = "Pabrik";
               
            case "5":
                $dept = "CSR";
                
            case "6":
                $dept = "GIS";
              
            case "7":
                $dept = "SPI";
            case "8":
                $dept = "BIBITAN";    

                break;                   
        }
        switch ($mandorH->lokasi) {
            case "1":
                $lokasi =  "HO";
              
            case "2":
                $lokasi = "Site";
                                                  
        }
        switch ($mandorH->status_gaji) {
            case "1":
                $status_gaji = "Tidak";
               
            case "2":
                $status_gaji ="Ya";
                                              
        }
        // $html = '<table  width=100% border=1 >
        //         <tr>
        //             <td align="center" width=10 size=9 bgcolor=#86decf height=12 valign=middle><b>No.</b></td>
        //             <td align="center" width=30 size=9 bgcolor=#86decf valign=middle><b>NPK</b></td>
        //             <td align="left" size=9 bgcolor=#86decf valign=middle><b>NAMA ANGGOTA  </b></td>
        //         </tr>
        //         <tr>
        //             <td colspan="3" size=9 height=10 valign=middle style=bold ><b>'.$mandorH->nama_pt.'</b></td>
        //         </tr>
        //         <tr>
        //     <td colspan="2" size=9 style=bold > <b>Dept : 
        //         '.$dept.'
        //         </b><br>
        //         <b>Staff 
        //         '.$lokasi.'
        //         </b>            
        //     </td>
        //     <td size=9 valign=middle style=bold ><b>Status Aktifitas : 
        //             '.$status_gaji.'
        //         </b>
        //     </td>
        // </tr>
        // <tr>
        //     <td colspan="3"  height=7 valign=middle size=9 style=bold > <b>Mandor / Kel : &nbsp;&nbsp;&nbsp;('. $mandorH->no_npk.')&nbsp;&nbsp;&nbsp; '.$mandorH->nama.'</b></td>
        // </tr>        
        // ';

        $html = '<table  width=100% border=1 >
                <tr>
                    <td align="center" width=10 size=9 bgcolor=#86decf height=12 valign=middle><b>No.</b></td>
                    <td align="center" width=30 size=9 bgcolor=#86decf valign=middle><b>NPK</b></td>
                    <td align="left" size=9 bgcolor=#86decf valign=middle><b>NAMA ANGGOTA  </b></td>
                </tr>
                <tr>
                    <td colspan="3" size=9 height=10 valign=middle style=bold ><b>'.$mandorH->nama_pt.'</b></td>
                </tr>
                <tr>
                <td size=9 valign=middle style=bold colspan=3><b>Status Aktifitas : 
                        '.$status_gaji.'
                    </b>
                </td>
            </tr>
            <tr>
                <td colspan="3"  height=7 valign=middle size=9 style=bold > <b>Mandor / Kel : &nbsp;&nbsp;&nbsp;('. $mandorH->no_npk.')&nbsp;&nbsp;&nbsp; '.$mandorH->nama.'</b></td>
            </tr>        
            ';
        if (trim($mandorH->npk_kerani) != ''){
            $html .= '<tr>
                <td colspan="3"  height=7 valign=middle size=9 style=bold > <b>Kerani Panen : &nbsp;&nbsp;&nbsp;('. $mandorH->npk_kerani.')&nbsp;&nbsp;&nbsp; '.$mandorH->nama_kerani.'</b></td>
            </tr>';
        }
        $i=1;

        foreach($detail as $dt){

            $secondKodePT = $dt->kode_pt;
            $secondMandor = $dt->npk_mandor;
            $a = trim($secondKodePT) == trim($firstKodePT);
            $b = trim($secondMandor) == trim($firstMandor);
            //if ($a && $b){
                $html .="<tr>
                           <td height=7 align=right valign=middle size=7>".$i."</td>
                           <td valign=middle align=center size=7>".$dt->npk_kar."</td>
                           <td valign=middle size=7>".$dt->nama_kar."</td>
                        </tr>";  
                        $i++;     
            //}    
        }
        $html .="</table>";
        $p->htmltable($html);
    }   
$date =  date('d-m-Y');
if($print == 'print'){
    $p->output('Laporan kemandoran'.$date.'.pdf','D');
}else{
    $p->output('Laporan kemandoran'.$date.'.pdf','I');
}
?>