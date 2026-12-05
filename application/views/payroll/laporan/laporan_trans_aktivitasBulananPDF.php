<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();
$p->setType('Pay_trans1.1');
// Insert a dynamic image from a URL

//set header
$nama_dept = "";
if ($dept == '1') {
    $nama_dept = 'Tanaman';
}else if($dept == '2'){
    $nama_dept = 'Teknik';
}else if($dept == '3'){
    $nama_dept = 'Umum';
}else if($dept == '4'){
    $nama_dept = 'Pabrik';
}else if($dept == '5'){
    $nama_dept == 'CSR';
}else{
    $nama_dept = 'GIS';
}


$txt = '<table width="100%" align=center>
            <tr>
                <td align=center  size=30 border=0>Transaksi Absensi</td>
            <tr>
            <tr>
                <td align=left  size=12 border=0>'.$site_name['nama_pt'].'</td>
            <tr>
        </table>

    <table>
        <tr>
            <td align=left  size=10 border=0 width="25px">Tanggal</td>
            <td size=10>:</td>
            <td size=10>'.date("d/m/Y",strtotime($date)).'</td>
        <tr>
        <tr>
            <td align=left  size=10 border=0>Mandor/KEL</td>
            <td size=10>:</td>
            <td size=10>'.$mandor.' ---------->   '.$mandor_name['nama'].'</td>
        <tr>
        <tr>
            <td align=left  size=10 border=0>Departemen</td>
            <td size=10>:</td>
            <td size=10>'.$nama_dept.'</td>
        <tr>
    </table>  ';

       $approved1='';
        $approved2='';
        $approved3='';


        if(trim($result[0]->id_approval1) != '' ){
            $this->tool_model->create_approved($result[0]->id_approval1,'Tgl:'.$result[0]->tgl_approval1);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved1 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }
        if(trim($result[0]->id_approval2) !=''){
            $this->tool_model->create_approved($result[0]->id_approval2,$result[0]->tgl_approval2);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved2 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }
        if(trim($result[0]->id_approval3) !=''){
            $this->tool_model->create_approved($result[0]->id_approval3,'Tgl:'.$result[0]->tgl_approval3);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved3 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }



           $txt2 ='<table width="100%" border=1>
            <tr>
                <td border=1 align=center style=bold>Dikettahui</td>
                <td border=1 align=center style=bold>Disetujui</td>
                <td border=1 align=center style=bold>Dibuat</td>
            </tr>
            <tr>
                <td border=1 height=30 align=center style=bold>'.$approved1.'</td>
                <td border=1 align=center style=bold>'.$approved2.'</td>
                <td border=1 align=center style=bold>'.$approved3.'</td>
            </tr>
            <tr>
                <td border=1101 align=center style=bold>'.$result[0]->nama_npk1.'</td>
                <td border=1101 align=center style=bold>'.$result[0]->nama_npk2.'</td>
                <td border=1101 align=center style=bold>'.$result[0]->nama_npk3.'</td>
            </tr>
            <tr>
                <td border=0111 align=center style=bold>'.$result[0]->jabatan1.'</td>
                <td border=0111 align=center style=bold>'.$result[0]->jabatan2.'</td>
                <td border=0111 align=center style=bold>'.$result[0]->jabatan3.'</td>
            </tr>
        </table>'; 
     
        
      
        
$p->setHeader($txt);
$p->setFooter($txt2);  
$p->SetMargins(5,12,5,50);
$p->AddPage('P');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
//

//set table heading
$html = '
    <table width="100%"  >                           
        <tr repeat>
            <td rowspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9>No.</td>
            <td rowspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9>NPK.</td>
            <td rowspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=80>Nama Anggota</td>
            <td rowspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9>Kode Absen</td>
            <td colspan=2 align=center border=1 bgcolor="#86DECF" size=9>Jam</td>
            <td rowspan=2 valign=middle align=center border=1 bgcolor="#86DECF" size=9>Premi</td>
            <td rowspan=2 valign=middle align=center border=1 bgcolor="#86DECF" size=9>Lembur</td>
        </tr>
        <tr repeat>
            <td border=1 bgcolor="#86DECF" align=center size=9>Masuk</td>
            <td border=1 bgcolor="#86DECF" align=center size=9>Pulang</td>
        </tr>';

$i=0;
$total=0;
$totalHk2=0;
$totalNhk2=0;
$totalFisik2=0;
$totalPremi2=0;
$totalPuding2=0;
$totalLembur2=0;
$totalLevel2=0;

foreach ($result as $row) {
    $i++;
    $split_date_masuk = explode(' ',$row->jam_masuk);
    $split_hour_masuk = explode(':',$split_date_masuk[1]);
    $jam_masuk = $split_hour_masuk[0].':'.$split_hour_masuk[1];

    $split_date_keluar = explode(' ',$row->jam_keluar);
    $split_hour_keluar = explode(':',$split_date_keluar[1]);
    $jam_keluar = $split_hour_keluar[0].':'.$split_hour_keluar[1];

    $html .="<tr>
                <td border=1 align=right size=7>".$i."</td>
                <td border=1 align=center size=7>".$row->no_npk."</td>
                <td border=1 align=center size=7>".$row->nama."</td>
                <td border=1 align=center size=7>".$row->kode_absen."</td>
                <td border=1 align=center size=7>".$jam_masuk."</td>
                <td border=1 align=center size=7>".$jam_keluar."</td>
                <td border=1 align=center size=7>".$row->lembur."</td>
                <td border=1 align=center size=7>".$row->lembur."</td>
            </tr>                   
            ";
}  
$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan Aktivitas Bulanan'.$date.'.pdf','D');
}else{
$p->output('Laporan Aktivitas Bulanan'.$date.'.pdf','I');
}
?>