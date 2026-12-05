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
                    <td align=center  valign=middle size=25 border=0>Laporan Klaim Pengobatan</td>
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
                    <td align="center" width=20 size=9 bgcolor=#86decf valign=middle><b>Tanggal</b></td>
                    <td align="center" width=20 size=9 bgcolor=#86decf valign=middle><b>NPK</b></td>
                    <td align="center" size=9 bgcolor=#86decf valign=middle><b>Nama  </b></td>
                    <td align="center" size=9 bgcolor=#86decf valign=middle><b>Jenis Pengobatan  </b></td>
                    <td align="center" size=9 bgcolor=#86decf valign=middle><b>Nilai  </b></td>
                </tr>';

    $grandtotal = 0;
    $i=1;
    $total = 0;
    $arr=array();
    $arr2=array(); 
    $arr3=array();    
    $total = 0;
    foreach($result as $row){       

        if (!in_array($row->periode_ke."_".$row->no_npk, $arr2)) {
            $html .="<tr>
                    <td height=7 align=left style=bold valign=middle size=7 colspan=7>".$row->no_npk." : ".$row->nama_karyawan."</td>
                    </tr>";
            $html .="<tr>
                    <td border=1011 height=7 align=left style=bold valign=middle size=7 colspan=5>Periode : ".$row->tgl_transaksi." => ".$row->next_period."   </td>
                    <td border=1010 height=7 align=right valign=middle size=7 style=bold>Plafond</td>    
                    <td border=1110 height=7 align=right valign=middle size=7 style=bold>".number_format($row->plafond,0,',','.')."</td>    
                    </tr>";
        }
        $total = 0;
        foreach($result as $row1){
            $a = $row->no_npk == $row1->no_npk;
            $b = $row->periode_ke == $row1->periode_ke;
            if (!in_array($row1->no_transaksi,$arr3) && $a && $b){
                $total +=$row1->nilai;
                $html .="<tr>
                   <td height=7 align=right valign=middle size=7>".$i."</td>                   
                   <td valign=middle align=center size=7>".$row1->no_transaksi."</td>
                   <td valign=middle align=center size=7>".$row1->tgl_transaksi."</td>
                   <td valign=middle align=center size=7>".$row1->no_npk."</td>
                   <td valign=middle size=7>".$row1->nama_karyawan."</td>
                   <td valign=middle size=7 align=left>".$row1->nama_pengobatan."</td>
                   <td valign=middle size=7 align=right>".number_format($row1->nilai,0,',','.')."</td>
                </tr>";  
                $i++;   
                array_push($arr3, $row1->no_transaksi);
            }
            
        }
        if (!in_array($row->periode_ke."_".$row->no_npk, $arr2)) {
            $sisa = $row->plafond - $total;
            $html .="<tr>
                    <td height=7 align=right style=bold valign=middle size=7 colspan=6>Total</td>
                    <td valign=middle size=7 align=right style=bold>".number_format($total,0,',','.')."</td>
                    </tr>";
                     $html .="<tr>
                    <td height=7 align=right style=bold valign=middle size=7 colspan=6>Sisa</td>
                    <td valign=middle size=7 align=right style=bold>".number_format($sisa,0,',','.')."</td>
                    </tr>";
        }
        array_push($arr2, $row->periode_ke."_".$row->no_npk);
        
    }


$p->htmltable($html); 
$date =  date('d-m-Y');
if($print == 'print'){
    $p->output('Laporan Klaim Obat'.$date.'.pdf','D');
}else{
    $p->output('Laporan Klaim Obat'.$date.'.pdf','I');
}
?>