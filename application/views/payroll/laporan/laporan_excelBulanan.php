<?php


header("Content-type: application/vdn-ms-excel");
header("Content-Disposition: attachment; filename=Daftar Upah.xls");

echo " <table width='100%' border=1>
        <tr>
            <td>KODE_PT</td> 
            <td>NPK_MANDOR</td>   
            <td>NAMA_MANDOR</td>
            <td>NO_NPK</td>
            <td>NAMA_ANGGOTA</td> 
            <td>HK</td>
            <td>GAJI_POKOK</td>
            <td>TUNJANGAN</td> 
            <td>Lembur</td> 
            <td>POTONGAN</td>
            <td>BPJS</td> 
            <td>TOTAL</td> 
        </tr>";

$i=2;

foreach ($excel as $row){
    $tunj = floatval($row->t_jabatan)+floatval($row->t_makan)+floatval($row->t_transport)+floatval($row->t_jkk_prs)+floatval($row->t_jht_prs)+floatval($row->t_jkm_prs)+floatval($row->t_jks_prs)+floatval($row->t_jp_prs)+floatval($row->t_lain);
    $pot = floatval($row->p_pinjaman)+floatval($row->p_sp)+floatval($row->p_kop)+floatval($row->p_makan)+floatval($row->p_jkk_prs)+floatval($row->p_jht_prs)+floatval($row->p_jkm_prs)+floatval($row->p_jks_prs)+floatval($row->p_jp_prs)+floatval($row->p_lain);
    $bpjs = floatval($row->p_jks_kry)+floatval($row->p_jht_kry) +floatval($row->p_jp_kry);
    $total = floatval($row->gpok)+$tunj+floatval($row->lembur)-$pot-$bpjs;
    echo "<tr>
            <td>".$row->kode_pt."</td>
            <td>".$row->npk_mandor."</td>
            <td>".$row->nama_mandor."</td>
            <td>".$row->no_npk."</td>
            <td>".$row->nama."</td>
            <td>".$row->hk."</td>
            <td>".str_replace('.',',',round($row->gpok,2))."</td>
            <td>".str_replace('.',',',round($tunj,2))."</td>
            <td>".str_replace('.',',',round($row->lembur,2))."</td>
            <td>".str_replace('.',',',round($pot,2))."</td>
            <td>".str_replace('.',',',round($bpjs,2))."</td>
            <td>".str_replace('.',',',round($total,2))."</td>        
        </tr>";

    $i++;
}


 
?>