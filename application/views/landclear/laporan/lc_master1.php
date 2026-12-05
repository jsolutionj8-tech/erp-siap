<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();
// Insert a dynamic image from a URL



foreach ($firstlevel as $data){
    $html="";
    $txt = '<table width="100%" align=center>
            <tr>
                <td align=center  size=24 border=0>Biodata Pemilik Lahan</td>
            <tr>

        </table>

      ';

          
    $p->setHeader($txt);
    $p->setFooter(''); 
    $p->SetMargins(10,12,5,15);
    $p->AddPage('P');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');
    $p->setType('lc_master1');


    if ($data->flag == 2) {
       $is_images = '<img align="right" src="./img/key_report.jpg" width=35 >';
    }
    $html .= '
        <table width="100%"  border=0>   
            <tr>
                <td colspan=2></td><td colspan=2 align=right>'.$is_images.'</td>
            </tr>                        
            <tr>
               <td size=11 width=50 style=bold>Kebun </td> <td size=11 colspan=3>: '.$data->kode_pt.' => '.$data->nama_pt.'</td>
            </tr>
            <tr>
               <td size=11  style=bold>No. KTP </td> <td size=11 colspan=3>: '.$data->no_ktp.'</td>
            </tr>
            <tr>
               <td size=11 style=bold>Nama </td> <td size=11 colspan=2>: '.$data->nama.'</td>
            </tr>
            <tr>
               <td size=11 style=bold>Umur </td> <td size=11>: '.$data->umur.'</td> <td size=11 style=bold width=30>Nama Ayah</td><td size=11>: '.$data->nama_ayah.'</td>
            </tr>
            <tr>
               <td size=11 style=bold>Tempat / Tgl.Lahir </td> <td size=11 colspan=3>: '.$data->tempat_lahir.' / '.$data->tgl_lahirx.'</td>
            </tr>
             <tr>
               <td size=11 style=bold>Pekerjaan </td> <td size=11 colspan=3>: '.$data->pekerjaan.'</td>
            </tr>
             <tr>
               <td size=11 style=bold>memo</td> <td size=11 colspan=3>: '.$data->memo_1.'</td>
            </tr>
             <tr>
               <td size=11 style=bold></td> <td size=11 colspan=3>: '.$data->memo_2.'</td>
            </tr>
             <tr>
               <td size=11 style=bold></td> <td size=11 colspan=3>: '.$data->memo_3.'</td>
            </tr>
            <tr>
               <td size=11 style=bold>Status</td> <td size=11 colspan=3>: '.$data->status.'</td>
            </tr>
            <tr>
               <td size=11 style=bold>Alamat</td> <td size=11 colspan=3>: '.$data->alamat_1.'</td>
            </tr>
            <tr>
               <td size=11 style=bold></td> <td size=11 colspan=3>: '.$data->alamat_2.'</td>
            </tr>
            <tr>
               <td size=11 style=bold>Telepon</td> <td size=11 colspan=3>: '.$data->telpon.'</td>
            </tr>
        </table>';
$foto1='';
$foto2='';
$foto3='';
$foto4='';
$ktp='';
$kk='';
$akte_nikah='';
$peta='';

if ($data->foto_1 !=''){
  $foto1='<img align="center" src="'.$data->foto_1.'" width=60 height=60>';
}
if ($data->foto_2 !=''){
  $foto2='<img align="center" src="'.$data->foto_2.'" width=60 height=60>';
}
if ($data->foto_3 !=''){
  $foto3='<img align="center" src="'.$data->foto_3.'" width=60 height=60>';
}
if ($data->foto_4 !=''){
  $foto4='<img align="center" src="'.$data->foto_4.'" width=60 height=60>';
}
if ($data->ktp !=''){
  $ktp='<img align="center" src="'.$data->ktp.'" width=60 height=60>';
}
if ($data->kartu_keluarga !=''){
  $kk='<img align="center" src="'.$data->kartu_keluarga.'" width=60 height=60>';
}
if ($data->akte_nikah !=''){
  $akte_nikah='<img align="center" src="'.$data->akte_nikah.'" width=60 height=60>';
}
if ($data->peta !=''){
  $peta='<img align="center" src="'.$data->peta.'" width=60 height=60>';
}
$html .='<table width="100%"  border=0>   
            <tr>
                <td width=5></td><td>'.$foto1.'</td><td>'.$foto2.'</td>
            </tr>
            <tr><td width=5></td><td cospan=2></td></tr>
            <tr>
                <td width=5></td><td> '.$foto3.'</td><td>'.$foto4.'</td>
            </tr>';
            
$p->htmltable($html);
$p->setHeader($txt);
$p->setFooter(''); 
$p->SetMargins(10,12,5,15);
$p->AddPage('P');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('lc_master1');
$html ='<table width="100%"  border=0>   
            <tr>
                <td>'.$ktp.'></td>
            </tr>
          ';
$p->htmltable($html);
$p->setHeader($txt);
$p->setFooter(''); 
$p->SetMargins(10,12,5,15);
$p->AddPage('P');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('lc_master1');
$html ='<table width="100%"  border=0>   
            <tr>
                <td>'.$kk.'</td>
            </tr>
          ';
$p->htmltable($html);
$p->setHeader($txt);
$p->setFooter(''); 
$p->SetMargins(10,12,5,15);
$p->AddPage('P');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('lc_master1');
$html ='<table width="100%"  border=0>   
            <tr>
                <td> '.$akte_nikah.'</td>
            </tr>
          ';
$p->htmltable($html);
$p->setHeader($txt);
$p->setFooter(''); 
$p->SetMargins(10,12,5,15);
$p->AddPage('P');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('lc_master1');
$html ='<table width="100%"  border=0>   
            <tr>
                <td>'.$peta.'</td>
            </tr>
          ';
$p->htmltable($html);

} 




$date =  date('H:i');
if($print == 'print'){
$p->output('laporan biodata pemilik lahan'.$date.'.pdf','D');
}else{
$p->output('laporan pemilik lahan'.$date.'.pdf','I');
}
?>