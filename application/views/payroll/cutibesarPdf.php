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
                    <td align=center  valign=middle size=25 border=0>Cuti Besar</td>
                <tr>
            </table>  ';
    //set footer
    $txt2 = "
        "; 
        $p->setType("pay_rpt13.1"); 
        $p->setFooter($txt2);   
        $p->setHeader($txt);
        $p->SetMargins(5,15,5,15);
        $p->AddPage('P');
        $p->setfont('times','',15);
        $p->text(0,"",0,'C');
    $html ='<table  width=100% border=1 >
                <tr>
                    <td align="center" width=10 size=9 bgcolor=#86decf height=12 valign=middle><b>No.</b></td>
                    <td align="center" width=20 size=9 bgcolor=#86decf valign=middle><b>Tanggal</b></td>
                    <td align="center" width=20 size=9 bgcolor=#86decf valign=middle><b>NPK</b></td>
                    <td align="left" size=9 bgcolor=#86decf valign=middle><b>Nama</b></td>
                    <td align="left" size=9 width=30 bgcolor=#86decf valign=middle><b>nilai  </b></td>
                    <td align="left" size=9 width=20 bgcolor=#86decf valign=middle><b>Awal Cuti</b></td>
                    <td align="left" size=9 width=20 bgcolor=#86decf valign=middle><b>Akhir Cuti</b></td>
                    <td align="left" size=9 bgcolor=#86decf valign=middle><b>Keterangan  </b></td>
                </tr>';
     $grandtotal = 0;
     $i=1;
    foreach ($heading as $row){

       $html .="<tr>
                           <td height=7 align=right valign=middle size=7>".$i."</td>
                           <td valign=middle align=center size=7>".$row->tgl_transaksi."</td>
                           <td valign=middle size=7 align=center>".$row->no_npk."</td>
                           <td valign=middle size=7>".$row->nama_karyawan."</td>
                           <td valign=middle size=7 align=right>".number_format($row->nilai,0,',','.')."</td>
                           <td valign=middle size=7 align=center>".$row->periode_awal."</td>
                           <td valign=middle size=7 align=center>".$row->periode_akhir."</td>
                           <td valign=middle size=7>".$row->keterangan."</td>
                        </tr>"; 
        $i++;
        
    }  

$p->htmltable($html); 
$date =  date('d-m-Y');
if($print == 'print'){
    $p->output('Laporan Cuti Besar'.$date.'.pdf','D');
}else{
    $p->output('Laporan  Cuti Besar'.$date.'.pdf','I');
}
?>