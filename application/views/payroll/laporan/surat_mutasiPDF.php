<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
if ($export == 'excel'){
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=Laporan so detail.xls");
}else{
    global $txt;
    $print ="";
    ##PARAM VALIDATION

    $p = new PDF();
    // Insert a dynamic image from a URL
}
 $approved1='';

if(trim($result[0]->id_approval1) != '' ){
    $this->tool_model->create_approved($result[0]->id_approval1,'Tgl:'.$result[0]->tgl_approval1);
    $path = "./barcode/approved.png";
    $data = file_get_contents($path);

    $base64 = base64_encode($data);
    $approved1 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
}

//set header
$kode_pt = "";
$kode_pt = "";
$nama_pt_lama = "";
$nama_jenis = "";
$kode_npk = "";
$nama = "";
$nama_atasan = "";
$kode_transaksi = "1";
$tgl_sk = "";
$tgl_surat = "";
$nama_jabatan1 = "";
$nama_jabatan2 = "";
$acting = "";
$nama_golongan = "";
$alamat_1 = "";
$alamat_2 = "";
$telpon = "";
$menetapkan = "";
$mengingat = "";
$menetapkan = "";

 
if(isset($result[0])){ 
    $kode_pt = $result[0]->kode_pt;
    $kode_sk2 = $result[0]->no_sk2;
    $kode_pt_lama = $result[0]->kode_pt_lama;
    $nama_pt = $result[0]->nama_pt;
    $nama_pt_lama = $result[0]->nama_pt_lama;
    $nama_pt_asli = $result[0]->nama_pt_asli;
    $nama_jenis = $result[0]->nama_jenis;
    $kode_npk = $result[0]->npk;
    $jk = $result[0]->jenis_kelamin;
    if($jk=='1'){
        $nama = 'Sdr. '.$result[0]->nama;
    }else{
        $nama = 'Sdri. '.$result[0]->nama;
    }
    $nama_atasan = $result[0]->nama_atasan;
    $kode_transaksi = $result[0]->jenis_transaksi;
    $tgl_sk =$this->tool_model->TanggalIndo($result[0]->tgl_sk);
    $tgl_surat = $this->tool_model->TanggalIndo($result[0]->tgl_surat);
    $tgl_masuk = $this->tool_model->TanggalIndo($result[0]->tgl_masuk);
    $tgl_berlaku = $this->tool_model->TanggalIndo($result[0]->tgl_berlaku);
    $acting = $result[0]->acting;
    $nama_golongan = $result[0]->nama_golongan;
    $nama_golongan_lama = $result[0]->nama_golongan_lama;
    $nama_jabatan1 = $result[0]->nama_jabatan1;
    $nama_jabatan2 = $result[0]->nama_kelompok6;
    $alamat_1 = $result[0]->alamat_1;
    $alamat_2 = $result[0]->alamat_2;
    $telpon = $result[0]->telpon;
    $menetapkan = $result[0]->menetapkan;
    $mengingat = $result[0]->mengingat;
    $menetapkan = $result[0]->menetapkan;
    $nama_approval = $result[0]->nama_approval;
    $nama_jabatan_approval = $result[0]->nama_jabatan_approval;
    $nama_jabatan_atasan = $result[0]->nama_jabatan_atasan;
    $tgl_transaksi = $this->tool_model->TanggalIndo($tgl_transaksi);
    $jumlah_bulan = $result[0]->jumlah_bulan;
    $approval_basah = $result[0]->approval_basah;
    $nama_approval_basah = $result[0]->nama_approval_basah;
    $jabatan_approval_basah = $result[0]->jabatan_approval_basah;
    $lokasi      = $result[0]->lokasi;
    $lokasi_lama = $result[0]->lokasi_lama;
    $nama_pt1 = $result[0]->nama_pt1;
    $nama_pt2 = $result[0]->nama_pt2;
    $regional_1 = $result[0]->regional_1;
    $regional_2 = $result[0]->regional_2;
    
    // $namanya ='<font style=bold>'.$nama.'</font>';
    // $nama_jabatan1 ='<font style=bold>'.$nama_jabatan1.'</font>';
}


for ($i=1; $i <=2  ; $i++) { 
$txt = '<table width="100%" align="CENTER">
            <tr>
                <td align=center  size=24 border=0>'.$nama_pt_lama.'</td>
            </tr>
        </table>
        <table width="100%" align="CENTER">
            <tr><td></td></tr>
            <tr>
                <td width=30></td>
                <td width=20 align=left  size=10 border=0>Kantor Pusat</td>
                <td width=5 align=left  size=10 border=0>:</td>
                <td align=left  size=10 border=0>'.$alamat_1.' '.$alamat_2.'</td>
                <td></td>
            </tr>
            <tr>
                <td width=30></td>
                <td align=left  size=10 border=0>Telepon</td>
                <td align=left  size=10 border=0>:</td>
                <td align=left  size=10 border=0>'.$telpon.'</td>
                <td></td>
            </tr>
        </table>
        ';

$p->setHeader('');
$p->setFooter('hide_footer');   
$p->SetMargins(5,15,15,5);
$p->AddPage('P');
$p->SetFont('','B');
$p->text(2,"",2,'C');
$p->setType('Pay_trans7.1');

//set table heading

if ($i == 1){
    $html = '<table width="100%" align="CENTER">
            <tr><td></td></tr>
            <tr>
                <td></td>
                <td align=center  size=14 border=0>Surat Persetujuan '.ucfirst(strtolower($nama_jenis)).'</td>
            </tr>
            <tr>
                <td></td>
                <td align=center  size=12 style=bold>'.$kode_sk2.'</td>
                <td></td>
            </tr>
         
        </table>'; 
}else{
    $html = '<table width="100%" align="CENTER">
            <tr><td></td></tr>
            <tr>
                <td></td>
                <td align=center  size=14 border=0>Surat Keputusan</td>
            </tr>
            <tr>
                <td></td>
                <td align=center  size=12 style=bold>'.$kode_sk.'</td>
                <td></td>
            </tr>
            <tr>
                <td></td>
                <td align=center  size=11>Tentang</td>
            </tr>
            <tr>
                <td></td>
                <td align=center  size=12 style=bold>'.$nama_jenis.'</td>
                <td></td>
            </tr>
        </table>';    
}




// $content = '<table width="100%" align="CENTER">
//             <tr>
//                 <td width=10 align=left  size=10></td>
//                 <td width=5 align=left  size=10>Menetapkan</td>
//                 <td width=5 align=left  size=10></td>
//                 <td width=5 align=left  size=10>1. </td>
//                 <td width=30 align=left  size=10>NPK</td>
//                 <td align=left  size=10 style="bold"> : '.$kode_npk.'</td>
//             </tr>
//             <tr>
//                 <td width=10 align=left  size=10></td>
//                 <td width=5 align=left  size=10></td>
//                 <td width=5 align=left  size=10></td>
//                 <td width=5 align=left  size=10></td>
//                 <td width=5 align=left  size=10>Nama</td>
//                 <td align=left  size=10 style="bold"> : <b>'.$nama.'</b></td>
//             </tr>
//             <tr>
//                 <td width=10 align=left  size=10></td>
//                 <td width=5 align=left  size=10></td>
//                 <td width=5 align=left  size=10></td>
//                 <td width=5 align=left  size=10></td>
//                 <td colspan=2 align=left  size=10>Terhitung Tanggal '.$tgl_sk.' di mutasi dari :</td>
//             </tr>
//             <tr>
//                 <td width=10 align=left  size=10></td>
//                 <td width=5 align=left  size=10></td>
//                 <td width=5 align=left  size=10></td>
//                 <td width=5 align=left  size=10></td>
//                 <td align=left  size=10>Tempat Kerja Lama</td>
//                 <td align=left  size=10 style="bold"> : '.$nama_pt_lama.'</td>
//             </tr>
//             <tr>
//                 <td width=10 align=left  size=10></td>
//                 <td width=5 align=left  size=10></td>
//                 <td width=5 align=left  size=10></td>
//                 <td width=5 align=left  size=10></td>
//                 <td align=left  size=10>Jabatan Lama</td>
//                 <td align=left  size=10 style="bold"> : '.$nama_jabatan1.'</td>
//             </tr>
//             <tr>
//                 <td width=10 align=left  size=10></td>
//                 <td width=5 align=left  size=10></td>
//                 <td width=5 align=left  size=10></td>
//                 <td width=5 align=left  size=10></td>
//                 <td align=left  size=10>Tempat Kerja Baru</td>
//                 <td align=left  size=10 style="bold"> : '.$nama_pt.'</td>
//             </tr>
//             <tr>
//                 <td width=10 align=left  size=10></td>
//                 <td width=5 align=left  size=10></td>
//                 <td width=5 align=left  size=10></td>
//                 <td width=5 align=left  size=10></td>
//                 <td align=left  size=10>Jabatan Baru</td>
//                 <td align=left  size=10 style="bold"> : '.$nama_jabatan2.'</td>
//             </tr>
//             <tr><td></td></tr>
//             <tr>
//                 <td width=10 align=left  size=10></td>
//                 <td width=5 align=left  size=10></td>
//                 <td width=5 align=left  size=10></td>
//                 <td width=5 align=left  size=10>2. </td>
//                 <td align=left  size=10>'.$menetapkan.'</td>
//             </tr>
//             </table>';
 $content = '<table width="100%" align="CENTER">
            <tr>
                <td  align=left  size=10></td>
                <td  width=15 align=left  size=10 style=bold>Menimbang</td>
                <td  width=2 align=left  size=10></td>
                <td  align=left  width=5 size=10>1. </td>
                <td  align=left  size=10 colspan=2>Bahwa  '.$nama.' telah bekerja di '.$nama_pt_asli.' terhitung sejak tanggal '.$tgl_masuk.' sampai dengan saat ini.</td>
                
            </tr>
            <tr>
                <td width=10 align=left  size=10></td>
                <td  align=left  size=10></td>
                <td  align=left  size=10></td>
                <td  align=left  size=10>2. </td>
                <td  align=left  size=10 colspan=2 height=15>Bahwa selama bekerja di '.$nama_pt_asli.', '.$nama.' telah menunjukkan prestasi yang baik</td>
                
            </tr>
            <tr>
                <td width=10 align=left  size=10></td>
                <td  align=left  size=10></td>
                <td  align=left  size=10></td>
                <td  align=left  size=10>3. </td>
                <td  align=left  size=10 colspan=2 height=15>Adanya kebutuhan mengisi posisi '.$nama_jabatan2.' di '.$nama_pt_asli.'</td>
                
            </tr>
            <tr>
                <td width=10 align=left  size=10></td>
                <td  align=left  size=10 style=bold>Mengingat</td>
                <td  align=left  size=10></td>
                <td  align=left  size=10>1. </td>
                <td  align=left  size=10 colspan=2>Peraturan perusahaan '.$nama_pt_asli.'</td>
                
            </tr>
            <tr>
                <td width=10 align=left  size=10></td>
                <td  align=left  size=10></td>
                <td  align=left  size=10></td>
                <td  align=left  size=10>2. </td>
                <td  align=left  size=10 colspan=2 height=10>Struktur organisasi '.$nama_pt_asli.'</td>
                
            </tr>
             <tr>
                <td align=center colspan=6 size=10 height=10>Maka dengan ini manajemen memutuskan '.$nama_pt_asli.'</td>

            </tr>
            <tr>
                <td  align=center colspan=6 size=11 style=bold height=10>MEMUTUSKAN</td>

            </tr>
            <tr>
                <td align=left  size=10 colspan=6>1. Memutasikan '.$nama.' dari '.$nama_pt_lama.' ke '.$nama_pt.', terhitung sejak tanggal '.$tgl_sk.'</td>
            </tr>
            <tr><td></td></tr>
            <tr>
                <td  align=left  size=10 colspan=6>2. Terhitung sejak tanggal mutasi sebagaimana tersebut pada butir (1) di atas  '.$nama.' bertugas sebagai '.$nama_jabatan2.' di '.$nama_pt.' dan bertanggung jawab kepada '.$nama_jabatan_atasan.'.</td>
            </tr>
            <tr><td></td></tr>
            <tr>
                <td  align=left  size=10 colspan=6>3. Keputusan ini berlaku sejak tanggal  '.$tgl_sk.'.</td>
            </tr>
            <tr><td></td></tr>
                <tr>
                <td align=left  size=10 colspan=6>Demikian Surat Keputusan ini dibuat untuk dilaksanakan. Apabila di kemudian hari terdapat kekurangan/kekeliruan maka  akan diperbaiki sebagaimana mestinya.</td>
            </tr>
            <tr><td></td></tr>
            </table>';
if ($kode_transaksi == '2') {
    $content = '<table width="100%" align="CENTER">
            <tr>
                <td width=10 align=left  size=10></td>
                <td width=5 align=left  size=10>Menetapkan</td>
                <td width=5 align=left  size=10></td>
                <td colspan=3 align=left  size=10>1. Pengakhiran Hubungan Kerja </td>
            </tr>
            <tr>
                <td width=10 align=left  size=10></td>
                <td width=5 align=left  size=10></td>
                <td width=5 align=left  size=10></td>
                <td width=5 align=left  size=10>NPK</td>
                <td align=left  size=10 style="bold"> : '.$kode_npk.'</td>
            </tr>
            <tr>
                <td width=10 align=left  size=10></td>
                <td width=5 align=left  size=10></td>
                <td width=5 align=left  size=10></td>
                <td width=5 align=left  size=10>Nama</td>
                <td align=left  size=10 style="bold"> : '.$nama.'</td>
            </tr>
            <tr>
                <td width=10 align=left  size=10></td>
                <td width=5 align=left  size=10></td>
                <td width=5 align=left  size=10></td>
                <td width=5 align=left  size=10>Jabatan</td>
                <td align=left  size=10 style="bold"> : '.$nama_jabatan1.'</td>
            </tr>
            <tr><td></td></tr>
            <tr>
                <td width=10 align=left  size=10></td>
                <td width=5 align=left  size=10></td>
                <td width=5 align=left  size=10></td>
                <td colspan=2 align=left  size=10>2.  Keputusan  ini  berlaku  mulai  tanggal '.$tgl_sk.', bilamana dikemudian hari terdapat kekeliruan, maka keputusan ini dapat ditinjau kembali.</td>
            </tr>
            </table>';
}else if ($kode_transaksi == '3') {

    if ($lokasi_lama != '3'){
        $lokasi_jabatan_1 = $nama_pt1 ;
    }else{
        $lokasi_jabatan_1 = $regional_1; 
    }

    if ($lokasi != '3'){
        $lokasi_jabatan_2 = '' ;
    }else{
        $lokasi_jabatan_2 = $regional_2; 
    }   
    $content = '<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td>&nbsp;</td>
    <td style=bold size=10>Menimbang</td>
    <td>&nbsp;</td>
    <td size=10>1.</td>
    <td width=150 size=10>Bahwa '.$nama.' telah bekerja di '.$nama_pt_asli.' terhitung sejak tanggal '.$tgl_masuk.' sampai dengan saat ini.</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td size=10>2.</td>
    <td size=10>Bahwa selama bekerja di '.$nama_pt_asli.', telah menunjukkan prestasi kerja yang baik</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td size=10>3.</td>
    <td size=10>Adanya penyempurnaan  struktur organisasi dan penyesuaian nama jabatan di dalamnya</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td size=10 style=bold>Mengingat</td>
    <td>&nbsp;</td>
    <td size=10>1.</td>
    <td size=10>Peraturan perusahaan '.$nama_pt_asli.'</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td size=10>2.</td>
    <td size=10>Struktur organisasi '.$nama_pt_asli.'</td>
  </tr>
  <tr>

    <td colspan=5 align=center size=10>Maka dengan ini  manajemen '.$nama_pt_asli.'</td>

  </tr>
  <tr>

    <td size=10 style=bold colspan=5 align=center>MEMUTUSKAN</td>

  </tr>
  <tr>
    <td size=10>1.</td>
    <td colspan="4" size=10>Menyesuaikan nama  jabatan  '.$nama.' dari posisi '.$nama_jabatan1.' ke posisi '.$nama_jabatan2.' '.$lokasi_jabatan_2.'</td>
  </tr>
  <tr>
    <td size=10>3.</td>
    <td colspan="4" size=10>Keputusan ini berlaku sejak tanggal  '.$tgl_sk.'.</td>
  </tr>
  <tr>
    <td colspan="5" size=10>Manajemen Grup Ciputra mengucapkan selamat, semoga keberhasilan ini memacu semangat Saudara untuk memberi kontribusi secara lebih optimal bagi perusahaan.</td>
  </tr>
  <tr>
    <td colspan="5" size=10>Demikian Surat Keputusan ini dibuat untuk dilaksanakan. Apabila di kemudian hari terdapat kekurangan/kekeliruan maka  akan diperbaiki sebagaimana mestinya.</td>
  </tr>
  </table>';
}else if ($kode_transaksi == '4') {


    $content = '<table width="100%" align="CENTER" border=0>
            <tr>
                <td width=1 align=left  size=10></td>
                <td width=5 align=left  size=10>MENIMBANG</td>
    
                <td width=1 align=left  size=10>1. </td>
                <td width=150 align=left  size=10>Bahwa '.$nama.' telah menjalani masa kontrak di '.$nama_pt_asli.' terhitung sejak tanggal '.$tgl_masuk.'</td>
            </tr>
            <tr>
                <td width=1 align=left  size=10></td>
                <td width=5 align=left  size=10></td>
 
                <td width=1 align=left  size=10>2.</td>
                <td align=left  size=10  width=30> Bahwa selama bekerja di '.$nama_pt_asli.', '.$nama.' telah menunjukkan prestasi kerja yang baik. </td>
            </tr>

              <tr>
                <td width=1 align=left  size=10></td>
                <td width=5 align=left  size=10>MENGINGAT</td>
 
                <td width=1 align=left  size=10>1. </td>
                <td width=30 align=left  size=10 width=30>Peraturan Perusahaan '.$nama_pt_asli.'</td>
            </tr>

              <tr>
                <td width=1 align=left  size=10></td>
                <td width=5 align=left  size=10></td>

                <td width=1 align=left  size=10>2. </td>
                <td width=30 align=left  size=10 >Struktur Organisasi '.$nama_pt_asli.'</td>
            </tr>

             <tr>
                <td width=1 align=center  height=15 size=10 colspan=4>Maka dengan ini manajeman '.$nama_pt_asli.'</td>               
            </tr>
            <tr>
                <td width=1 align=center  size=10 height=10 colspan=4 style=bold>MEMUTUSKAN</td>               
            </tr>
            <tr>
                <td width=1 align=left  size=10></td>
                <td width=1 align=left  size=10 colspan=4 >1. Mengangkat '.$nama.' sebagai karyawan tetap '.$nama_pt_asli.' </td>               
            </tr>
            <tr>
                <td width=1 align=left  size=10></td>
                <td width=1 align=left  size=10 colspan=4 >2. Keputusan ini berlaku sejak tanggal '.$tgl_transaksi.'</td>               
            </tr>

            <tr>
                <td width=1 align=left  size=10></td>
                <td width=1 align=left  size=10 colspan=4 >Demikian Surat Keputusan ini dibuat untuk dilaksanakan. Apabila dikemudian hari terdapat kekurangan/kekeliruan maka akan diperbaiki sebagaimana mestinya</td>               
            </tr>
            </table>';
}else if ($kode_transaksi == '5') {
    $content = '<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td>&nbsp;</td>
    <td style=bold size=10>Menimbang</td>
    <td>&nbsp;</td>
    <td size=10>1.</td>
    <td width=150 size=10>Bahwa '.$nama.' telah bekerja di '.$nama_pt_asli.' terhitung sejak tanggal '.$tgl_masuk.' </td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td size=10>2.</td>
    <td size=10>Bahwa saat ini bekerja di '.$nama_pt_asli.', telah menunjukkan performa kerja yang menurun dan tidak sesuai dengan kebutuhan perusahaan</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td size=10 style=bold>Mengingat</td>
    <td>&nbsp;</td>
    <td size=10>1.</td>
    <td size=10>Peraturan perusahaan '.$nama_pt_asli.'</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td size=10>2.</td>
    <td size=10>Struktur organisasi '.$nama_pt_asli.'</td>
  </tr>
  <tr>

    <td colspan=5 align=center size=10>Maka dengan ini  '.$nama_pt_asli.'</td>

  </tr>
  <tr>

    <td size=10 style=bold colspan=5 align=center>MEMUTUSKAN</td>

  </tr>
  <tr>
    <td size=10>1.</td>
    <td colspan="4" size=10>Menurunkan jabatan '.$nama.' dari posisi '.$nama_jabatan1.' di '.$nama_pt_asli.' ke posisi '.$nama_jabatan2.' di '.$nama_pt_lama.'</td>
  </tr>
  <tr>
    <td size=10>2.</td>
    <td colspan="4" size=10>Keputusan ini berlaku sejak tanggal  '.$tgl_sk.'.</td>
  </tr>
  <tr>
    <td colspan="5" size=10>Demikian Surat Keputusan ini dibuat untuk dilaksanakan. Apabila di kemudian hari terdapat kekurangan/kekeliruan maka  akan diperbaiki sebagaimana mestinya.</td>
  </tr>
  </table>';
}else if ($kode_transaksi == '6') {
    $content = '<table width="100%" align="CENTER">
            <tr>
                <td  align=left  size=10></td>
                <td  width=15 align=left  size=10 style=bold>Menimbang</td>
                <td  width=2 align=left  size=10></td>
                <td  align=left  width=5 size=10>1. </td>
                <td  align=left  size=10 colspan=2>Bahwa  '.$nama.' telah bekerja di '.$nama_pt_asli.' terhitung sejak tanggal '.$tgl_masuk.' sampai dengan saat ini.</td>
                
            </tr>
            <tr>
                <td width=10 align=left  size=10></td>
                <td  align=left  size=10></td>
                <td  align=left  size=10></td>
                <td  align=left  size=10>2. </td>
                <td  align=left  size=10 colspan=2 >Bahwa selama bekerja di '.$nama_pt_asli.', '.$nama.' telah menunjukkan prestasi yang baik</td>
                
            </tr>
            <tr>
                <td width=10 align=left  size=10></td>
                <td  align=left  size=10></td>
                <td  align=left  size=10></td>
                <td  align=left  size=10>3. </td>
                <td  align=left  size=10 colspan=2 height=15>Adanya kebutuhan mengisi posisi '.$nama_jabatan2.' di '.$nama_pt_asli.'</td>
                
            </tr>
            <tr>
                <td width=10 align=left  size=10></td>
                <td  align=left  size=10 style=bold>Mengingat</td>
                <td  align=left  size=10></td>
                <td  align=left  size=10>1. </td>
                <td  align=left  size=10 colspan=2>Peraturan perusahaan '.$nama_pt_asli.'</td>
                
            </tr>
            <tr>
                <td width=10 align=left  size=10></td>
                <td  align=left  size=10></td>
                <td  align=left  size=10></td>
                <td  align=left  size=10>2. </td>
                <td  align=left  size=10 colspan=2 height=10>Struktur organisasi '.$nama_pt_asli.'</td>
                
            </tr>
             <tr>
                <td align=center colspan=6 size=10 height=10>Maka dengan ini manajemen memutuskan '.$nama_pt_asli.'</td>

            </tr>
            <tr>
                <td  align=center colspan=6 size=11 style=bold height=10>MEMUTUSKAN</td>

            </tr>
            <tr>
                <td align=left  size=10 colspan=6>1. Memutasikan '.$nama.' dari '.$nama_pt_lama.' menjadi '.$nama_pt.', terhitung sejak tanggal '.$tgl_sk.'</td>
            </tr>

            <tr>
                <td  align=left  size=10 colspan=6>2. Terhitung sejak tanggal mutasi sebagaimana tersebut pada butir (1) di atas  '.$nama.' bertugas sebagai '.$nama_jabatan2.' di '.$nama_pt.' dan bertanggung jawab kepada '.$nama_pt.'.</td>
            </tr>

            <tr>
                <td  align=left  size=10 colspan=6>3. Keputusan ini berlaku sejak tanggal  '.$tgl_sk.'.</td>
            </tr>

                <tr>
                <td align=left  size=10 colspan=6>Demikian Surat Keputusan ini dibuat untuk dilaksanakan. Apabila di kemudian hari terdapat kekurangan/kekeliruan maka  akan diperbaiki sebagaimana mestinya.</td>
            </tr>
            <tr><td></td></tr>
            </table>';
}else if ($kode_transaksi == '7') {
    $content = '<table width="100%" align="CENTER">
            <tr>
                <td width=10 align=left  size=10></td>
                <td width=5 align=left  size=10>Menetapkan</td>
                <td width=5 align=left  size=10></td>
                <td width=5 align=left  size=10>1. </td>
                <td width=30 align=left  size=10>NPK</td>
                <td align=left  size=10 style="bold"> : '.$kode_npk.'</td>
            </tr>
            <tr>
                <td width=10 align=left  size=10></td>
                <td width=5 align=left  size=10></td>
                <td width=5 align=left  size=10></td>
                <td width=5 align=left  size=10></td>
                <td align=left  size=10>Nama</td>
                <td align=left  size=10 style="bold"> : '.$nama.'</td>
            </tr>
            <tr>
                <td width=10 align=left  size=10></td>
                <td width=5 align=left  size=10></td>
                <td width=5 align=left  size=10></td>
                <td width=5 align=left  size=10></td>
                <td align=left  size=10>Terhitung Tanggal</td>
                <td align=left  size=10> : '.$tgl_sk.'</td>
            </tr>
            <tr>
                <td width=10 align=left  size=10></td>
                <td width=5 align=left  size=10></td>
                <td width=5 align=left  size=10></td>
                <td width=5 align=left  size=10></td>
                <td align=left  size=10>Tempat Kerja Lama</td>
                <td align=left  size=10 style="bold"> : '.$nama_pt_lama.'</td>
            </tr>
            <tr>
                <td width=10 align=left  size=10></td>
                <td width=5 align=left  size=10></td>
                <td width=5 align=left  size=10></td>
                <td width=5 align=left  size=10></td>
                <td align=left  size=10>Jabatan Lama</td>
                <td align=left  size=10 style="bold"> : '.$nama_jabatan1.'</td>
            </tr>
            <tr>
                <td width=10 align=left  size=10></td>
                <td width=5 align=left  size=10></td>
                <td width=5 align=left  size=10></td>
                <td width=5 align=left  size=10></td>
                <td align=left  size=10>Tempat Kerja Baru</td>
                <td align=left  size=10 style="bold"> : '.$nama_pt.'</td>
            </tr>
            <tr>
                <td width=10 align=left  size=10></td>
                <td width=5 align=left  size=10></td>
                <td width=5 align=left  size=10></td>
                <td width=5 align=left  size=10></td>
                <td align=left  size=10>Jabatan Baru</td>
                <td align=left  size=10 style="bold"> : '.$nama_jabatan2.'</td>
            </tr>
            <tr>
                <td width=10 align=left  size=10></td>
                <td width=5 align=left  size=10></td>
                <td width=5 align=left  size=10></td>
                <td width=5 align=left  size=10>2. </td>
                <td colspan=2 align=left  size=10>'.$menetapkan.' '.$tgl_sk.'</td>
            </tr>
            </table>';
}else if ($kode_transaksi == '10') {
    
    
       $content = '<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td>&nbsp;</td>
    <td style=bold size=10>Menimbang</td>
    <td>&nbsp;</td>
    <td size=10>1.</td>
    <td width=150 size=10>Bahwa '.$nama.' telah bekerja di '.$nama_pt_asli.' terhitung sejak tanggal '.$tgl_masuk.' sampai dengan saat ini.</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td size=10>2.</td>
    <td size=10>Bahwa selama bekerja di '.$nama_pt_asli.', dengan posisi '.$nama_jabatan1.' '.$nama.' telah menunjukkan prestasi yang baik</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td size=10>3.</td>
    <td size=10>Adanya kebutuhan untuk mengisi posisi '.$nama_jabatan2.' di '.$nama_pt_asli.'</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td size=10 style=bold>Mengingat</td>
    <td>&nbsp;</td>
    <td size=10>1.</td>
    <td size=10>Peraturan perusahaan '.$nama_pt_asli.'</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td size=10>2.</td>
    <td size=10>Struktur organisasi '.$nama_pt_asli.'</td>
  </tr>
  <tr>

    <td colspan=5 align=center size=10>Maka dengan ini  '.$nama_pt_asli.'</td>

  </tr>
  <tr>

    <td size=10 style=bold colspan=5 align=center>MEMUTUSKAN</td>

  </tr>
  <tr>
    <td size=10>1.</td>
    <td colspan="4" size=10>Merotasikan '.$nama.' dari posisi '.$nama_jabatan1.' ke posisi '.$nama_jabatan2.' terhitung sejak tanggal '.$tgl_sk.'</td>
  </tr>
  <tr>
    <td size=10>2.</td>
    <td colspan="4" size=10>Terhitung sejak tanggal rotasi sebagaimana tersebut pada butir (1) di atas  '.$nama.' bertugas sebagai '.$nama_jabatan2.' di '.$nama_pt.' dan bertanggung jawab kepada '.$nama_atasan.'.</td>
  </tr>
  <tr>
    <td size=10>3.</td>
    <td colspan="4" size=10>Keputusan ini berlaku sejak tanggal  '.$tgl_sk.'.</td>
  </tr>
  <tr>
    <td colspan="5" size=10>Demikian Surat Keputusan ini dibuat untuk dilaksanakan. Apabila di kemudian hari terdapat kekurangan/kekeliruan maka  akan diperbaiki sebagaimana mestinya.</td>
  </tr>
  </table>
';
}else if ($kode_transaksi == '11') {
    
    
       $content = '<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td size=10 colspan=5>Sehubungan dengan usulan yang telah diterima Perusahaan dan menimbang kinerja Saudara, maka dengan ini kami beritahukan kepada :</td>
    
  </tr>
  <tr>

    <td size=10  colspan=5 align=justify>&nbsp;</td>

  </tr>
  
  <tr>
    <td width=5>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td width=30 size=10>Nama</td>
    <td width=150 size=10>: '.$nama.'</td>
  </tr>
  <tr>
    <td width=5>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td size=10>TMK</td>
    <td width=150 size=10>: '.$tgl_berlaku.'</td>
  </tr>
  <tr>
    <td width=5>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td size=10>Jabatan Lama</td>
    <td width=150 size=10>: '.$nama_jabatan1.'</td>
  </tr>
  <tr>
    <td width=5>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td size=10>Jabatan Baru</td>
    <td width=150 size=10>: ACTING '.$nama_jabatan2.'</td>
  </tr>
  <tr>

    <td size=10  colspan=5 align=justify>&nbsp;</td>

  </tr>
  
  <tr>

    <td size=10  colspan=5 align=justify>Surat Penugasan Acting ini efektif mulai tanggal '.$tgl_berlaku.', 
        dan berlaku selama '.$jumlah_bulan.' Bulan. Kinerja Saudara akan dievalusi dan diberi penilaian pada waktu '.$jumlah_bulan.' Bulan tersebut.</td>

  </tr>

  <tr>

    <td size=10  colspan=5 align=justify>Demikian Surat Acting ini diberikan / disampaikan pada Saudara dengan harapan agar Saudara dapat lebih meningkatkan kinerja serta loyalitasnya terhadap perusahaan.</td>

  </tr>

  </table>
';
}

// $html .= '<table width="100%" align="CENTER">
//          <tr><td></td></tr>
//          <tr><td></td></tr>
//             <tr>
//              <td width=10 align=left  size=10></td>
//              <td width=5 align=left  size=10>Management</td>
//                 <td width=5 align=left  size=10>:</td>
//                 <td align=left  size=10>'.$nama_pt.'</td>
//             </tr>
//             <tr>
//              <td width=10 align=left  size=10></td>
//              <td width=5 align=left  size=10>Menimbang</td>
//                 <td width=5 align=left  size=10>:</td>
//                 <td align=left  size=10>Perjanjian Kerja Bersama '.$nama_pt.'</td>
//             </tr>
//         </table>'.$content; 

$html .= '<table><tr><td height=10></td></tr></table>'.$content.'<table><tr><td height=10></td></tr></table>'; 


if($i==1){
    $html .='<table > 
            <tr><td width=5></td><td size=10>Ditetapkan di </td><td size=10 colspan=2>: Jakarta</td></tr>
            <tr><td></td><td size=10 height=10>Tanggal </td><td size=10 colspan=2>: '.$tgl_transaksi.'</td></tr>
            <tr><td size=10 colspan=4> '.$approved1.'</td></tr>

            <tr><td></td><td size=10 border=0010 align=center style=bold>'.$nama_approval.'</td><td width=100></td><td size=10 border=0000 align=center style=bold></td></tr>
            <tr><td></td><td size=10 >'.$nama_jabatan_approval.'</td><td></td><td size=10 ></td></tr>
               
        </table>';

}else{
  $html .='<table > 
            <tr><td width=5></td><td size=10>Ditetapkan di </td><td size=10 colspan=2>: Jakarta</td></tr>
            <tr><td></td><td size=10 height=10>Tanggal </td><td size=10 colspan=2>: '.$tgl_transaksi.'</td></tr>
            <tr><td size=10 colspan=4> </td></tr>

            <tr><td></td><td size=10 border=0010 align=center style=bold>'.$nama_approval_basah.'</td><td width=100></td><td size=10 border=0000 align=center style=bold></td></tr>
            <tr><td></td><td size=10 >'.$jabatan_approval_basah.'</td><td></td><td size=10 ></td></tr>
               
        </table>';
  
}




    $html .='<table width="100%" align="left"> 
                <tr><td></td></tr>
                <tr>
                    <td width=10 align=left  size=7></td>
                    <td width=10 align=left  size=7>CC :</td>
                    <td align=left  size=7>'.$nama_atasan.'</td>
                </tr>
                <tr>
                    <td width=10 align=left  size=7></td>
                    <td width=10 align=left  size=7></td>
                    <td align=left  size=7> - Dept Head '.$nama_pt.'</td>
                </tr>
                <tr>
                    <td width=10 align=left  size=7></td>
                    <td width=10 align=left  size=7></td>
                    <td align=left  size=7> - File</td>
                </tr>
            </table>';

$p->htmltable($html);
}

$date =  date('H:i');
if($print == 'print'){
$p->output('Surat Mutasi '.$kode_sk.' '.$date.'.pdf','D');
}else{
$p->output('Surat Mutasi '.$kode_sk.' '.$date.'.pdf','I');
}
?>