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
                    <td align=center  valign=middle size=25 border=0>Bonus / THR</td>
                <tr>
            </table>  ';
    //set footer
    $txt2 = "
        "; 
        $p->setType("pay_master3"); 
        $p->setFooter($txt2);   
        $p->setHeader($txt);
        $p->SetMargins(5,15,5,15);
        $p->AddPage('P');
        $p->setfont('times','',15);
        $p->text(0,"",0,'C');
    $html ='<table  width=100% border=1 >
                <tr>
                    <td align="center" width=10 size=9 bgcolor=#86decf height=12 valign=middle><b>No.</b></td>                    
                    <td align="center" width=30 size=9 bgcolor=#86decf valign=middle><b>No. Transaksi</b></td>
                    <td align="center" width=30 size=9 bgcolor=#86decf valign=middle><b>Tanggal</b></td>
                    <td align="center" width=30 size=9 bgcolor=#86decf valign=middle><b>NPK</b></td>
                    <td align="left" size=9 bgcolor=#86decf valign=middle><b>Nama  </b></td>
                    <td align="left" size=9 bgcolor=#86decf valign=middle><b>Jenis Pengobatan  </b></td>
                    <td align="left" size=9 bgcolor=#86decf valign=middle><b>Plafond  </b></td>
                    <td align="left" size=9 bgcolor=#86decf valign=middle><b>Nilai  </b></td>
                </tr>';

    $grandtotal = 0;
    $i=1;
    $total = 0;
    foreach($result as $row){
        $total +=$dt->nilai;
        $html .="<tr>
                   <td height=7 align=right valign=middle size=7>".$i."</td>                   
                   <td valign=middle size=7>".$dt->no_transaksi."</td>
                   <td valign=middle size=7>".$dt->tgl_transaksi."</td>
                   <td valign=middle size=7>".$dt->no_npk."</td>
                   <td valign=middle size=7>".$dt->nama."</td>
                   <td valign=middle size=7 align=right>".$dt->nama_pengobatan."</td>
                   <td valign=middle size=7 align=right>".number_format($dt->plafond,0,',','.')."</td>
                   <td valign=middle size=7 align=right>".number_format($dt->nilai,0,',','.')."</td>
                </tr>";  
                $i++;     
    }


$p->htmltable($html); 
$date =  date('d-m-Y');
if($print == 'print'){
    $p->output('Laporan Klaim Obat'.$date.'.pdf','D');
}else{
    $p->output('Laporan Klaim Obat'.$date.'.pdf','I');
}
?>