<?php
header("Content-type: application/vdn-ms-excel");
header("Content-Disposition: attachment; filename=master biodata.xls");

echo " <table width='100%' border=1>
        <tr>
            <td>Kode PT</td>
            <td>Nama PT</td>
            <td>No NPK</td>
            <td>No KTP</td>
            <td>Nama</td> 
            <td>Nama Ayah</td>
            <td>Alamat 1</td>
            <td>Alamat 2</td>
            <td>Telpon</td>
             
            <td>Keterangan</td>
            <td>Tempat Lahir</td>
            <td>Tgl Lahir'</td>
            <td>Jenis Kelamin</td> 
            <td>Status Kawin</td>
            <td>Lokasi</td>
            <td>Tahun Umur</td>
            <td>Bulan Umur</td>
            <td>Tgl Masuk</td>
            <td>Tahun Masuk </td>
            <td>Bulan Masuk</td>
            <td>Status Gaji</td> 
            <td>Status Karyawan</td> 
            <td>Awal Kontrak
            <td>Akhir Kontrak
            <td>NPK Atasan
            <td>Direktorat
            <td>Divisi
            <td>Department
             <td>Golongan
            <td>Jabatan</td>
        </tr>";

$i=2;
foreach ($allBio as $row){
    if($row->tgl_masuk !=''){
        $a = explode('/', $row->tgl_masuk);  
 
        $tgl_masuk = $a[2].'-'.$a[1].'-'.$a[0];

        $data = $this->global_model->dateDiff($tgl_masuk);
        $tahunMasuk = $data['tahun'];
        $bulanMasuk = $data['bulan'];
    }else{
        $tahunMasuk = 0;
        $bulanMasuk = 0;
    }

    if($row->tgl_lahir !=''){
        $a = explode('/', $row->tgl_lahir);  
 
        $tgl_lahir = $a[2].'-'.$a[1].'-'.$a[0];

        $data2 = $this->global_model->dateDiff($tgl_lahir);
        $tahunLahir = $data2['tahun'];
        $bulanLahir = $data2['bulan'];
    }else{
        $tahunLahir = 0;
        $bulanLahir = 0;
    }

   


    if($row->jenis_kelamin == '1'){
        $jenis_kelamin = "Pria";
    }else{
        $jenis_kelamin = "Wanita";
    }

    if($row->lokasi == '1'){
        $lokasi = "HO";
    }else if($row->lokasi == '2'){
        $lokasi = "SITE";
    }else{
        $lokasi = "RO";
    }

    if($row->status_karyawan == '1'){
        $status_karyawan = "Kontrak";
    }elseif($row->status_karyawan == '2'){
        $status_karyawan = "Tetap";
    }elseif($row->status_karyawan == '3'){
        $status_karyawan = "KHT";
    }elseif($row->status_karyawan == '4'){
        $status_karyawan = "KHL";
    }elseif($row->status_karyawan == '5'){
        $status_karyawan = "Acting";
    }else{
        $status_karyawan = "";
    }

    if($row->status_gaji == '1'){
        $status_gaji = "Bulanan";
    }else{
        $status_gaji = "Harian";
    }

    echo "<tr>
            <td>".$row->kode_pt."</td>
            <td>".$row->nama_pt."</td>
            <td>".$row->no_npk."</td>
            <td>'".$row->no_ktp."'</td>
            <td>".$row->nama."</td>
            <td>".$row->nama_ayah."</td>
            <td>".$row->alamat_1."</td>
            <td>".$row->alamat_2."</td>
            <td>".$row->telpon."</td>
            
            <td>".$row->keterangan."</td>
            <td>".$row->tempat_lahir."</td>
            <td>".$row->tgl_lahir."</td>
            <td>".$jenis_kelamin."</td>
            <td>".$row->sts_kawin."</td>
            <td>".$lokasi."</td>
            <td>".$tahunLahir."</td>
            <td>".$bulanLahir."</td>
            <td>".$row->tgl_masuk."</td>
            <td>".$tahunMasuk."</td>
            <td>".$bulanMasuk."</td>
            <td>".$status_gaji."</td>
            <td>".$status_karyawan."</td>
            <td>".$row->awal_kontrak."</td>
            <td>".$row->akhir_kontrak."</td>
            <td>".$row->npk_mandor."</td>
            <td>".$row->nama_direktorat."</td>
            <td>".$row->nama_divisi."</td>
            <td>".$row->nama_dept."</td>
          
            <td>".$row->nama_golongan."</td>
            <td>".$row->nama_jabatan."</td>
        </tr>";

   
 
    $i++;
}

 
?>