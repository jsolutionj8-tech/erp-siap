<?php ini_set('memory_limit', '-1');
require_once('lib/lib.php');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";

##PARAM VALIDATION
$p = new PDF();

$txt = '<table width="100%" border=0>
                <tr>         
                        <td align=center  colspan=2 size=21 border=0 height=7>Setup Mesin Pabrik</td>
                </tr> 
                <tr><td>&nbsp;</td></tr>           
            </table>';

$txt2 ='';
$p->setHeader($txt);
$p->setFooter($txt2); 
$p->SetMargins(5,12,5,15);
$p->AddPage('L');
$p->text(2,"",2,'C');
$p->setType('pabrik_master7');
$html = ''; 
$html .= '
        <table width="100%" border=0>
          
            <tr repeat>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=5>PT</td>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=30>Stasiun</td>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=40>No. Asset</td>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=15>Kode</td>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=60>Deskripsi</td>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=40>ID/Trade</td>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Start</td>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=15>Hari</td>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=15>Hour</td>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>Man</td>
                <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Plan. Akh</td>

            </tr>
            <tr >
                <td border=1 colspan=11 style=bold size=9>'.$site_fullname['nama_pt'].'</td>
            </tr>';

foreach ($firstlevel as $row) {
    if ($row->status == '1'){
        $status='OPERASI';
    }else if ($row->status == '2'){
        $status='STAND BY';
    }else if ($row->status == '3'){
        $status='REPAIRING';
    }else if ($row->status == '4'){
        $status='WAITING TOOLS';
    }else if ($row->status == '5'){
        $status='WAITING MEKANIK';
    }else if ($row->status == '6'){
        $status='WAITING S.PART';
    }else if ($row->status == '7'){
        $status='WAITING';
    }  
    $html .="<tr>
            <td border=1 colspan=2 align=center size=7 style=bold>".$status." </td>
            <td border=1 size=7 style=bold>".$row->no_asset."</td>
            <td border=1 colspan=8 style=bold>".$row->nama_alat."</td>
        </tr>";  
    $firstPt = $row->kode_pt;
    $firstAsset= $row->no_asset;
    $i=1;
    $totalMan = 0;
    $totalTime=0;

    foreach ($secondlevel as $row2) {
        $secondPt = $row2->kode_pt;
        $secondAsset=$row2->no_asset;
        $a = trim($firstPt)==trim($secondPt);
        $b = $firstAsset == $secondAsset;
        if ($a & $b){
            $totalMan +=$row2->man; 
            $totalTime += $this->tool_model->explode_time($row2->time);
             $html .="<tr>
                        <td border=1 align=center colspan=3 align=right size=7>".$i."</td>
                        <td border=1 align=left size=7>".$row2->kode_maintenance."</td>
                        <td border=1 align=left size=7>".$row2->nama_maintenance."</td>
                        <td border=1 align=left size=7>".$row2->nama_kerja."</td>
                        <td border=1 align=right size=7>".$row2->tgl_mulai."</td>
                        <td border=1 align=left size=7>".$row2->periode."</td>
                        <td border=1 align=center size=7>".$row2->time."</td>
                        <td border=1 align=center size=7>".$row2->man."</td>
                        <td border=1 align=left size=7>".$row2->tgl_akhir."</td>
                    </tr>";
                    $i++;
        }
    }
    $html .="<tr>
                <td border=1 colspan=8 align=right size=8 style=bold>Total</td>
                <td border=1 size=7 style=bold align=center valign=middle>".$this->tool_model->second_to_hhmm($totalTime)."</td>
                <td border=1  style=bold align=center>".$totalMan."</td>
                <td border=1></td>
            </tr>";

}



$p->htmltable($html);



$date =  date('H:i');
if($print == 'print'){
    $p->output('Laporan setup mesin pabrik'.$date.'.pdf','D');
}else{
    $p->output('Laporan setup mesin pabrik'.$date.'.pdf','I');
}
?>