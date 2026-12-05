<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');

$judul = 'Grafik';
$head_hasil = '';

if($jenis == 1) {
    $judul = 'Grafik Tanam';
    $head_hasil = 'Fisik Hasil';
} else if($jenis == 2) {
    $judul = 'Grafik Panen';
    $head_hasil = 'Tonase';
}

//pilihan export
if ($export == 'excel'){
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=lamp_".$judul."_".$x.".xls");
}else{
    $this->load->library('fpdf');
    ##INIT PARAM
    global $txt;
    $print ="";
    ##PARAM VALIDATION

    $p = new PDF();

    $txt = '<table width="70%" align=left>
                    <tr>
                        <td align=left  size=18 border=0>&nbsp;</td>
                    <tr>
                    <tr>
                        <td align=left  size=16 border=0>Detail '.$judul.'</td>
                    <tr>
                    <tr>
                        <td align=left  size=12 border=0>'.$site_name['nama_pt'].'</td>
                    <tr>
                    <tr>
                        <td align=left  size=9 border=0>'.$x.'</td>
                    <tr>
                </table>';


    $p->setHeader($txt);
    $p->setFooter('');   
    $p->SetMargins(5,12,5,15);
    $p->AddPage('L');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');
    $p->setType('das_rpt1.1');
}
//set table heading

$html = '
    <table width="100%">                           
        <tr repeat>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=15 height=10>No.</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=24>Kode Blok</td>
            <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=30>Tanggal</td>
            <td border=1 valign=middle align=left bgcolor="#86DECF" size=9>Nama Pekerja</td>
            <td border=1 valign=middle align=left bgcolor="#86DECF" size=9>Jenis Pekerjaan</td>
            <td border=1 valign=middle align=right bgcolor="#86DECF" size=9 width=23>'.$head_hasil.'</td>
        </tr>';

if(!($export == 'excel')){
    $html .= '</table>';
}
$i=1;
$total = 0;
foreach ($firstLevel as $row){
    $firstCode = $row->kode;
    $firstDate = $row->tgl;
    $html .='<tr >
                <td border=1 valign=middle align=center>'.$i.'</td>
                <td border=1 valign=middle align=center>'.$row->kode.'</td>
                <td border=0 valign=middle align=center>'.date('d-m-Y', strtotime($row->tgl)).'</td>
                <td border=1 valign=middle align=left colspan=3 size=9>&nbsp;</td>
            </tr>';
    $i++;
    $j=1;
    foreach ($secondLevel as $row2){
        $secondCode = $row2->kode;
        $secondDate = $row2->tgl;
        $secondMandor = $row2->npk_mandor;
        $a = $firstCode == $secondCode;
        $b = $firstDate == $secondDate;
        if($a && $b){
            $html .='<tr >
                <td  border=1 valign=middle align=right style=bold colspan =3>NAMA MANDOR : </td>
                <td  border=1 valign=middle align=left style=bold colspan=5>'.strtoupper($row2->nama_mandor).'</td>
            </tr>';  
            $j++;  
            $k=1;
            $subtotal = 0;
        foreach ($thirdLevel as $row3){
            $thirdCode = $row3->kode;
            $thirdDate = $row3->tgl;
            $thirdMandor = $row3->npk_mandor;
            $a=$firstCode==$thirdCode;
            $b=$firstDate==$thirdDate;
            $c=$secondMandor==$thirdMandor;
            if($a && $b && $c){
                $total += $row3->fisik_hasil;
                $subtotal += $row3->fisik_hasil;
                $html .='<tr >
                        <td  border=1 valign=middle align=right colspan=3>&nbsp;</td>
                        <td  border=1110 valign=middle align=left >'.$row3->nama_pekerja.'</td>
                        <td  border=1 valign=middle align=left >'.$row3->nama_pekerjaan.'</td>
                        <td  border=1110 valign=middle align=right >'.$row3->fisik_hasil.'</td>
                        </tr>';  
                $k++;  
            }
        }

        $html .='<tr>
                <td  border=1 valign=middle align=right colspan=5 style=bold>Subtotal : </td>
                <td  border=1 valign=middle align=right style=bold>'.number_format($subtotal,3,',','.').'</td>
                </tr>';
          
      }
         
    } 
}

    $html .='<tr>
                <td  border=1 valign=middle align=right colspan=5 style=bold>Total : </td>
                <td  border=1 valign=middle align=right style=bold>'.number_format($total,3,',','.').'</td>
            </tr>'; 

if ($export == 'excel'){
    $html = str_replace('width=', '.', $html);
    echo $html;
}else{
    $p->htmltable($html);
    $date =  date('H:i');
    if($print == 'print'){
    $p->output('lamp_'.$judul.'_'.$x.'.pdf','D');
    }else{
    $p->output('lamp_'.$judul.'_'.$x.'.pdf','I');
    }  
}
?>