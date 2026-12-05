<?php
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
ini_set('memory_limit', '-1');
function create_idfront($user){

        $i=30;
        //JPG image quality 0-100
        $quality = 90;
        $fontname = './font/arialbd.ttf';
        $file ="./idcard/front/".$user[0]['filename']."_".md5($user[0]['name'].$user[1]['name'].$user[2]['name'].$user[3]['name']).".jpg";   
    
    // if the file already exists dont create it again just serve up the original   
    if (!file_exists($file)) {    
            // define the base image that we lay our text on
            //imagecreatefromstring untuk base64
        if ($user[1]['name'] != "none"){
            $foto = explode(",",$user[1]['name']);
            $stringx = base64_decode($foto[1]);
            $fotox = imagecreatefromstring($stringx);
            $w = imagesx($fotox);
            $h = imagesy($fotox);
        }
        /*
       $foto = base64_decode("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");
        $fotox=imagecreatefromstring($foto);
        $w = imagesx($fotox);
        $h = imagesy($fotox);*/

        // membuat barcode 
        $path = site_url('tool/barcode/')."/".$user[3]['name'];
        $data = file_get_contents($path);
        $base64 = base64_encode($data);
        $decode = base64_decode($base64);
        $fotoxx=imagecreatefromstring($decode);  
        $ww = imagesx($fotoxx);
        $hh= imagesy($fotoxx);

        $im = imagecreatefromjpeg(base_url()."./img/id_front.jpg");
      
        
        // setup the text colours
        $color['grey'] = imagecolorallocate($im, 255, 255, 255);
        $color['green'] = imagecolorallocate($im, 55, 189, 102);
        
        // this defines the starting height for the text block
        $y = 50;
        $j = 1; 
        
        /*start id card depan*/  
        //Lokasi karyawan 
        $x = center_text($user[0]['name'], $user[0]['font-size']); 
        imagettftext($im, $user[0]['font-size'], 0, $x-145, $y+$i, $color[$user[0]['color']], $fontname,$user[0]['name']);       
        $i = $i+330;
        
        //foto karyawan
        if ($user[1]['name'] != 'none'){
          imagecopyresized ($im, $fotox, 70, 110, 0, 0, 180, 240, $w, $h);  
        }
        

        //Nama Karyawan
        $x = center_text($user[2]['name'], $user[2]['font-size']); 
        imagettftext($im, $user[2]['font-size'], 0, $x-100, $y+$i,$color[$user[2]['color']], $fontname,$user[2]['name']);        
        $i = $i+50;

        //barcode npk
        imagecopyresized ($im, $fotoxx, 2, 445, 0, 0, 320, 93, $ww, $hh);
        /*end id card depan*/  
            
        imagejpeg($im, $file, $quality);
    }      
    
        $file ="idcard/front/".$user[0]['filename']."_".md5($user[0]['name'].$user[1]['name'].$user[2]['name'].$user[3]['name']).".jpg";                
        return $file;   
}

function create_idback($user2){

        $i=30;
        //JPG image quality 0-100
        $quality = 90;
        $fontname = './font/arialbd.ttf';
        $file ="./idcard/back/".$user2[0]['filename']."_".md5($user2[0]['name'].$user2[1]['name'].$user2[2]['name']).".jpg";   
    
    // if the file already exists dont create it again just serve up the original   
    if (!file_exists($file)) {    
  
        $im = imagecreatefromjpeg(base_url()."./img/id_back.jpg");
        
        // setup the text colours
        $color['grey'] = imagecolorallocate($im, 255, 255, 255);
        $color['green'] = imagecolorallocate($im, 55, 189, 102);
        
        // this defines the starting height for the text block
        $y = 100;
        $j = 1; 
        
        /*start id card belakang*/  
        //informasi PT 
        $x = center_text($user2[0]['name'], $user2[0]['font-size']); 
        imagettftext($im, $user2[0]['font-size'], 0, $x-90, $y+$i, $color[$user2[0]['color']], $fontname,$user2[0]['name']);       
        $i = $i+50;

        //no npk
        $x = center_text($user2[1]['name'], $user2[1]['font-size']); 
        imagettftext($im, $user2[1]['font-size'], 0, $x-90, $y+$i, $color[$user2[1]['color']], $fontname,$user2[1]['name']);       
        $i = $i+100;
        
        //Status Karyawan
        $x = center_text($user2[2]['name'], $user2[2]['font-size']); 
        imagettftext($im, $user2[2]['font-size'], 0, $x-90, $y+$i,$color[$user2[2]['color']], $fontname,$user2[2]['name']);        
        $i = $i+100;        
        /*end id card belakang*/  
            
        imagejpeg($im, $file, $quality);
    }      
     
        $file ="idcard/back/".$user2[0]['filename']."_".md5($user2[0]['name'].$user2[1]['name'].$user2[2]['name']).".jpg";                    
        return $file;   
}
function center_text($string, $font_size){

            $fontname = './font/arialbd.ttf';

            $image_width = 532;
            $dimensions = imagettfbbox($font_size, 0, $fontname, $string);
            
            return ceil(($image_width - $dimensions[4]) / 2);               
}
/*$user = array(        
            array(
                'name'=> 'Head Office', 
                'font-size'=>'40',
                'color'=>'grey',
                'filename' => 'test'),
            array(
                'name'=> 'ada',
                'font-size'=>'27',
                'color'=>'grey',
                'filename' => 'test'),
            array(
                'name'=> 'SOEKARTONO SOEDOMO',
                'font-size'=>'35',
                'color'=>'grey',
                'filename' => 'test'),
            array(
                'name'=> '130100001',
                'font-size'=>'35',
                'color'=>'grey',
                'filename' => 'test'),           
            );

$user2 = array(        
            array(
                'name'=> 'CIPUTRA PLANTATION', 
                'font-size'=>'27',
                'color'=>'grey',
                'filename' => 'test'),
            array(
                'name'=> 'NPK : 130100101',
                'font-size'=>'27',
                'color'=>'grey',
                'filename' => 'test'),
            array(
                'name'=> 'TETAP',
                'font-size'=>'35',
                'color'=>'grey',
                'filename' => 'test'),
            );
create_idfront($user); 
create_idback($user2);

foreach ($detailLevel as $row){
    if ($row->foto != ''){        
        $foto=$row->foto;
    }else{
        $foto="none";
    }
    if ($row->status_karyawan =='1' ){
        $stat='KONTRAK';
    }elseif ($row->status_karyawan =='2' ){
        $stat='TETAP';
    }elseif ($row->status_karyawan =='3' ){
        $stat='KHT';
    }elseif ($row->status_karyawan =='4' ){
        $stat='KHL';
    }
    $user = array(        
            array(
                'name'=> $row->nama_pt, 
                'font-size'=>'15',
                'color'=>'grey',
                'filename' => $row->no_npk),
            array(
                'name'=> $foto,
                'font-size'=>'12',
                'color'=>'grey',
                'filename' => $row->no_npk),
            array(
                'name'=> $row->nama,
                'font-size'=>'15',
                'color'=>'grey',
                'filename' => $row->no_npk),
            array(
                'name'=> $row->no_npk,
                'font-size'=>'12',
                'color'=>'grey',
                'filename' => $row->no_npk),           
            );

        $user2 = array(        
            array(
                'name'=> 'CIPUTRA PLANTATION', 
                'font-size'=>'15',
                'color'=>'grey',
                'filename' => $row->no_npk),
            array(
                'name'=> 'NPK : '.$row->no_npk,
                'font-size'=>'15',
                'color'=>'grey',
                'filename' => $row->no_npk),
            array(
                'name'=> $stat,
                'font-size'=>'15',
                'color'=>'grey',
                'filename' => $row->no_npk),
            );  
      $filename =  create_idfront($user);
$filename2 =  create_idback($user2);   
}

   */    

global $txt;
$print ="";
    ##PARAM VALIDATION

    $p = new PDF();
    // Insert a dynamic image from a URL

    //set header
    $txt = "hide";
    //set footer
    $txt2 = "hide"; 
    $p->setFooter($txt2);   
    $p->setHeader($txt);
    $p->SetMargins(10,5,5,5);
    $p->AddPage('L');
    $p->setfont('times','',10);
    $p->text(0,"",0,'C');
    $html = "<table width='100%'><tr>";
    $i=1;
    foreach ($detailLevel as $row){
      
    if ($row->foto != ''){        
        $foto=$row->foto;
    }else{
        $foto="none";
    }
    if ($row->status_karyawan =='1' ){
        $stat='KONTRAK';
    }elseif ($row->status_karyawan =='2' ){
        $stat='TETAP';
    }elseif ($row->status_karyawan =='3' ){
        $stat='KHT';
    }elseif ($row->status_karyawan =='4' ){
        $stat='KHL';
    }
    $user = array(        
            array(
                'name'=> $row->nama_pt, 
                'font-size'=>'15',
                'color'=>'grey',
                'filename' => $row->no_npk),
            array(
                'name'=> $foto,
                'font-size'=>'12',
                'color'=>'grey',
                'filename' => $row->no_npk),
            array(
                'name'=> $row->nama,
                'font-size'=>'15',
                'color'=>'grey',
                'filename' => $row->no_npk),
            array(
                'name'=> $row->no_npk,
                'font-size'=>'12',
                'color'=>'grey',
                'filename' => $row->no_npk),           
            );

        $user2 = array(        
            array(
                'name'=> 'CIPUTRA PLANTATION', 
                'font-size'=>'15',
                'color'=>'grey',
                'filename' => $row->no_npk),
            array(
                'name'=> 'NPK : '.$row->no_npk,
                'font-size'=>'15',
                'color'=>'grey',
                'filename' => $row->no_npk),
            array(
                'name'=> $stat,
                'font-size'=>'15',
                'color'=>'grey',
                'filename' => $row->no_npk),
            );  
       
       //$filename ="./idcard/front/".md5($row->nama_pt.$user[1]['name'].$user[2]['name'].$user[3]['name']).".jpg";   
       // $filename2 ="./idcard/back/".md5($row->nama_pt.$user2[1]['name'].$user2[2]['name']).".jpg"; 
    
        //if (!file_exists($filename)) {  
          $filename =  create_idfront($user);

          $filename2 =  create_idback($user2);

        //}
        

       if ( ($i % 2) == 1){
            $html .="<tr>
                    <td border=0 valign=middle align=center size=10  ><img src='".$filename."' width=220 height=320></td>
                    <td border=0 valign=middle align=center size=10  ><img src='".$filename2."' width=220 height=320></td>";

        }else if ( ($i % 2) == 0){
            $html .="<td border=0 valign=middle align=center size=10  ><img src='".$filename."' width=220 height=320></td>
                    <td border=0 valign=middle align=center size=10  ><img src='".$filename2."' width=220 height=320></td>
                    <tr><td height=5>.</td><td>.</td><td>.</td><td>.</td>";

        }else{
            $html .="<td border=0 valign=middle align=center size=10  ><img src='".$filename."' width=220 height=320></td>
                <td border=0 valign=middle align=center size=10  ><img src='".$filename2."' width=220 height=320></td>";
        }        $i++;
    }

$p->ln(5);
//var_dump($html);
//die();
$p->htmltable($html);


$date =  date('d-m-Y');
if($print == 'print'){
    $p->output('idcard'.$date.'.pdf','D');
}else{
    $p->output('idcard'.$date.'.pdf','I');
}
?>