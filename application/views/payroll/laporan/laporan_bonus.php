<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();

$txt = '<table width="100%" align=center>
            <tr>
                <td align=center  size=24 colspan=2>Mutasi Buku Besar</td>
            <tr>
            <tr>
                <td colspan=2></td>
            </tr>  
            <tr>      
                <td align=left >'.$nama_pt.'</td>         
            </tr>  
        </table>      

      ';

$p->setHeader($txt);
$p->setFooter('');   
$p->SetMargins(5,12,5,15);
$p->AddPage('L');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('');
$total=0;
$i=1;
$grandTotal=0;
$html = "<table width='100%' >
            <tr>
                 <td border=1 align=middle bgcolor='#86decf' size=9>No</td>
                 <td border=1 align=middle bgcolor='#86decf' size=9>No. Transaksi</td>
                 <td border=1 align=middle bgcolor='#86decf' size=9>Tgl.Transaksi</td>
                 <td border=1 align=middle bgcolor='#86decf' size=9>NPK</td>
                 <td border=1 align=middle bgcolor='#86decf' size=9>Nama</td>
                 <td border=1 align=middle bgcolor='#86decf' size=9>Nilai</td>
                 <td border=1 align=middle bgcolor='#86decf' size=9>Tipe</td>
                 <td border=1 align=middle bgcolor='#86decf' size=9>Keterangan</td>
            </tr>";
$i=1;
foreach ($firstlevel as $row){
    $html.=" <tr>
                 <td border=1 align=middle size=7>".$i."</td>
                 <td border=1 align=middle size=7>".$row->no_bonus."</td>
                 <td border=1 align=middle size=7>".$row->tgl_bonus."</td>
                 <td border=1 align=middle size=7>".$row->no_npk."</td>
                 <td border=1 align=left size=7>".$row->nama."</td>
                 <td border=1 align=right size=7>".$row->nilai."</td>
                 <td border=1 align=middle size=7>".$row->status."</td>
                 <td border=1 align=left size=7>".$row->keterangan."</td>
            </tr>";
}
$p->htmltable($html);

$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan Mutasi Buku Besar'.$date.'.pdf','D');
}else{
$p->output('Laporan Mutasi Buku Besar'.$date.'.pdf','I');
}
?>