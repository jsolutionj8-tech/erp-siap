<?php
if ($status_gaji == '1'){
    $judul = 'Level Karyawan';
    $show = 'none';
    $ismandor = 'Atasan';
}else{
    $judul = 'Kemandoran';
    $show='block';
    $ismandor = 'Mandor';
}
$kunci = isset($flag) && $flag == '2';
$kd = function($v) { return htmlspecialchars(trim((string) $v), ENT_QUOTES, 'UTF-8'); };
?>
<script type="text/javascript" src="<?php echo base_url();?>js/kemandoran.js?v=2"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/crud.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/popup_payroll.js"></script>

<div class="fkm">
    <div class="kepala">
        <p><?php echo $status_gaji == '1'
            ? 'Atur atasan dan karyawan yang berada di bawahnya.'
            : 'Atur mandor, kerani panen dan anggota kemandorannya. Anggota inilah yang dimuat otomatis saat input aktivitas harian.'; ?></p>
        <a class="btn btn-default" href="<?php echo site_url('payroll/kemandoran' . ($status_gaji == '1' ? '?gaji=1' : '')); ?>"><i class="fa fa-list"></i> Daftar <?php echo strtolower($judul); ?></a>
    </div>

    <div id="blok-key" class="kunci" <?php echo $kunci ? "style='display:block;'" : "style='display:none;'"; ?>>
        <i class="fa fa-lock"></i> Data ini sudah disimpan dan terkunci. Klik <b>Batal simpan</b> di bawah bila ingin mengubahnya.
    </div>

    <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
    <form role="form" class="form-submit" method="POST" id="formBiodatas" action="<?php echo site_url('payroll/postKemandoran'); ?>" name="<?php echo site_url('payroll/kemandoran'); ?>" sync="-1">
        <input type="text" id="selectedRow" name="selectedRow" value="0" style="display:none;"/>
        <input type="hidden" value="<?php echo $aksi;?>" name="action">
        <input type="hidden" value="<?php echo $status_gaji;?>" name="statusaktifitas" id="statusaktifitas">
        <input type="hidden" value="<?php echo site_url("payroll/cetakKemandoran"); ?>" id="urlCetak" name="urlCetak">
        <input type="hidden" id="urlBatal" value="<?php echo site_url("payroll/update_flag_kemandoran"); ?>">
        <input type="hidden" value="<?php echo site_url('payroll/deleteMandorBaris')?>" id="urlDelete">
        <input type="hidden" id="urlDeleteSeluruh" value="<?php echo site_url("payroll/deleteMandorBarisSeluruh"); ?>">
        <input type="hidden" id="urlMandor" value="<?php echo site_url("payroll/free_mandor"); ?>">
        <input type="hidden" id="urlKerani" value="<?php echo site_url("payroll/list_kerani"); ?>">
        <input type="hidden" id="urlAnggota" value="<?php echo site_url("payroll/free_anggota"); ?>">
        <input type="hidden" id="urlDeleteHeading" value="<?php echo site_url("payroll/delete_kemandoran"); ?>">
        <input type="hidden" value="<?php if (isset($flag)){echo trim($flag);}else{echo "1";}?>" name="flag" id="flag">

        <section class="kotak">
            <h2><i class="fa fa-user"></i> Data <?php echo strtolower($ismandor); ?></h2>
            <div class="kisi">
                <div class="isian">
                    <label>Domisili</label>
                    <div class="pil-domisili">
                        <label><input type="radio" class="radio heading" name="lokasi" id="lokasi1" value="1" <?php if(isset($domisili)&&(trim($domisili)=='1')){echo "checked ";}?> <?php if (isset($kode_pt)){echo trim('disabled="disabled"');}?>> <span>HO</span></label>
                        <label><input type="radio" class="radio heading" name="lokasi" id="lokasi2" value="2" <?php if(isset($domisili)&&(trim($domisili)=='2')){echo "checked ";}else if(!isset($domisili)    ){echo "checked";}?> <?php if (isset($kode_pt)){echo trim('disabled="disabled"');}?>> <span>Site</span></label>
                    </div>
                </div>
                <div class="isian">
                    <label for="input-site-id">PT / Site <span class="wajib">wajib</span></label>
                    <div class="input-group">
                        <input class="form-control heading pilih" id="input-site-id" readonly="readonly" name="site-id" placeholder="Pilih PT" value="<?php if (isset($kode_pt)){echo trim($kode_pt);}?>" >
                        <span class="input-group-btn heading">
                            <button id="btn-site" class="btn btn-default heading" type="button" title="Pilih PT / Site" url="<?php echo site_url("payroll/getSiteList"); ?>" <?php if (isset($kode_pt)){echo trim('disabled="disabled"');}?>><i class="fa fa-search"></i></button>
                        </span>
                    </div>
                </div>
                <div class="isian lebar">
                    <label>&nbsp;</label>
                    <input class="form-control nama" readonly="readonly" id="input-site-name" placeholder="Nama PT / Site" value="<?php if (isset($nama_pt)){echo trim($nama_pt);}?>" >
                </div>

                <div class="isian">
                    <label for="input-npk-id"><?php echo $ismandor;?> <span class="wajib">wajib</span></label>
                    <div class="input-group">
                        <input class="form-control heading pilih" readonly="readonly" id="input-npk-id" name="mandor_id" placeholder="Pilih <?php echo strtolower($ismandor); ?>" value="<?php if (isset($npk_mandor)){echo $npk_mandor;}?>" <?php if (isset($kode_pt)){echo trim('disabled="disabled"');}?>>
                        <span class="input-group-btn heading">
                            <button id="btn-npk" class="btn btn-default heading" type="button" title="Pilih <?php echo strtolower($ismandor); ?>" url="<?php echo site_url("payroll/getSiteList"); ?>" <?php if (isset($kode_pt)){echo trim('disabled="disabled"');}?> ><i class="fa fa-search"></i></button>
                        </span>
                    </div>
                </div>
                <div class="isian lebar2">
                    <label>&nbsp;</label>
                    <input class="form-control nama" readonly="readonly" id="input-npk-name" placeholder="Nama <?php echo strtolower($ismandor); ?>" value="<?php if (isset($nama_mandor)){echo $nama_mandor;}?>">
                </div>

                <?php if ($status_gaji != '1'){ $kerani_lock = $kunci ? 'disabled="disabled"' : ''; ?>
                <div class="isian">
                    <label for="input-kerani-id">Kerani panen <span class="opsi">opsional</span></label>
                    <div class="input-group">
                        <input class="form-control detail pilih" readonly="readonly" id="input-kerani-id" name="kerani_id" placeholder="Pilih kerani" value="<?php if (isset($npk_kerani)){echo htmlspecialchars($npk_kerani);}?>" <?php echo $kerani_lock;?>>
                        <span class="input-group-btn">
                            <button id="btn-kerani" class="btn btn-default detail" type="button" title="Pilih kerani panen" <?php echo $kerani_lock;?>><i class="fa fa-search"></i></button>
                        </span>
                    </div>
                </div>
                <div class="isian lebar2">
                    <label>&nbsp;</label>
                    <div class="input-group">
                        <input class="form-control nama" readonly="readonly" id="input-kerani-name" placeholder="Nama kerani panen" value="<?php if (isset($nama_kerani)){echo htmlspecialchars($nama_kerani);}?>">
                        <span class="input-group-btn">
                            <button id="btn-kerani-clear" class="btn btn-default detail" type="button" title="Kosongkan kerani panen" <?php echo $kerani_lock;?>><i class="fa fa-times"></i></button>
                        </span>
                    </div>
                </div>
                <?php } ?>

                <div class="isian">
                    <label for="lokasi">Departemen</label>
                    <div class="input-group">
                        <input type="text" class="form-control pilih" name="optionsRadiosInline" id="lokasi" readonly placeholder="Pilih" value="<?php if (isset($lokasi)){echo $lokasi;}?>">
                        <span class="input-group-btn">
                            <button class="btn btn-default" type="button" id="btn-dept" title="Pilih departemen" url="<?php echo site_url('setup/list_lokasi'); ?>" ><i class="fa fa-search"></i></button>
                        </span>
                    </div>
                </div>
                <div class="isian lebar2">
                    <label>&nbsp;</label>
                    <input type="text" class="form-control text nama" name="nama_lokasi" readonly="readonly" id="nama_lokasi" placeholder="Nama departemen" value="<?php if (isset($nama_lokasi)){echo $nama_lokasi;}?>">
                </div>

                <div class="isian penuh">
                    <label for="keterangan">Keterangan / afdeling</label>
                    <input class="form-control heading" id="keterangan" name="keterangan" placeholder="mis. AFD III INTI" value="<?php if (isset($ket_mandor)){echo $ket_mandor;}?>" <?php if (isset($kode_pt)){echo trim('disabled="disabled"');}?>>
                </div>
            </div>
        </section>

        <section class="kotak hideshow">
            <h2><i class="fa fa-leaf"></i> Pekerjaan default <small>dipakai sebagai isian awal saat input aktivitas</small></h2>
            <div class="kisi">
                <div class="isian">
                    <label for="input-jenis-pekerjaan">Jenis pekerjaan</label>
                    <div class="input-group">
                        <input class="form-control detail pilih" readonly="readonly" id="input-jenis-pekerjaan" name="jenis_pekerjaan" placeholder="Pilih" value="<?php if (isset($jenis_pekerjaan)){echo $jenis_pekerjaan;}?>" <?php if ($kunci){echo trim('disabled="disabled"');}?>>
                        <span class="input-group-btn heading">
                            <button id="btn-jenis-pekerjaan" class="btn btn-default detail" type="button" title="Pilih jenis pekerjaan" url="<?php echo site_url('payroll/list_jenis_aktivitas'); ?>" <?php if ($kunci){echo trim('disabled="disabled"');}?>><i class="fa fa-search"></i></button>
                        </span>
                    </div>
                </div>
                <div class="isian">
                    <label for="input-akt-id">Kode aktivitas</label>
                    <div class="input-group">
                        <input class="form-control detail pilih" readonly="readonly" id="input-akt-id" name="input-akt-id" placeholder="Pilih" value="<?php if (isset($kode_activity)){echo $kode_activity;}?>" <?php if ($kunci){echo trim('disabled="disabled"');}?>>
                        <span class="input-group-btn heading">
                            <button id="akt-mandor" class="btn btn-default detail" type="button" title="Pilih aktivitas" url="<?php echo site_url("payroll/list_aktivitas"); ?>" <?php if ($kunci){echo trim('disabled="disabled"');}?>><i class="fa fa-search"></i></button>
                        </span>
                    </div>
                </div>
                <div class="isian lebar">
                    <label>&nbsp;</label>
                    <input class="form-control nama" readonly="readonly" id="input-akt-name" name="input-akt-name" placeholder="Nama aktivitas" value="<?php if (isset($nama_pekerjaan)){echo $nama_pekerjaan;}?>">
                </div>
                <div class="isian">
                    <input type="hidden" id="bulan_tanam" name="bulan_tanam" value="<?php if (isset($bulan_tanam)){echo $bulan_tanam;}?>"/>
                    <input type="hidden" id="tahun_tanam" name="tahun_tanam" value="<?php if (isset($tahun_tanam)){echo $tahun_tanam;}?>"/>
                    <input type="hidden" id="periode_panen" name="periode_panen" value="<?php if (isset($periode_panen)){echo $periode_panen;}?>"/>
                    <label for="blok_id">Kode blok</label>
                    <div class="input-group">
                        <input class="form-control detail pilih" readonly="readonly" id="blok_id" name="blok_id" placeholder="Pilih" value="<?php if (isset($kode_blok)){echo $kode_blok;}?>" <?php if ($kunci){echo trim('disabled="disabled"');}?>>
                        <span class="input-group-btn heading">
                            <button id="btn-blok" class="btn btn-default detail" convert='tm' type="button" title="Pilih blok" url="<?php echo site_url("landclear/list_master_blok"); ?>" ><i class="fa fa-search"></i></button>
                        </span>
                    </div>
                </div>
                <div class="isian sempit">
                    <label for="tm">TM</label>
                    <input class="form-control nama" readonly="readonly" id="tm" name="tm" value="<?php if (isset($tm)){echo $tm;}?>">
                </div>
                <div class="isian">
                    <label>Status aktivitas</label>
                    <div class="pil-domisili mati">
                        <label><input type="radio" disabled class="radio heading" name="statusaktifitas" id="statusaktifitas1" value="1" <?php if (isset($status_gaji)){ if ($status_gaji =='1'){echo "checked";}}?> <?php if (isset($kode_pt)){echo trim('disabled="disabled"');}?>> <span>Tidak</span></label>
                        <label><input type="radio" disabled class="radio heading" name="statusaktifitas" id="statusaktifitas2" value="2" <?php if (isset($status_gaji)){ if ($status_gaji =='2'){echo "checked";}}?> <?php if (isset($kode_pt)){echo trim('disabled="disabled"');}?>> <span>Ya</span></label>
                    </div>
                </div>
            </div>
        </section>

        <section class="kotak anggota">
            <div class="alat">
                <h2><i class="fa fa-users"></i> Anggota</h2>
                <div class="grup">
                    <button title="Tambah satu baris anggota" id="btn-add-row" type="button" class="btn btn-default detail" <?php if ($kunci){echo trim('disabled="disabled"');}?>><i class="fa fa-plus"></i> Tambah anggota</button>
                    <button id="btn-remove-row" type="button" class="btn btn-default detail merah" title="Hapus anggota yang dicentang" name="input-npk-idkar" <?php if ($kunci){echo trim('disabled="disabled"');}?>><i class="fa fa-user-times"></i> Hapus dicentang</button>
                </div>
                <div class="cari">
                    <i class="fa fa-search"></i>
                    <input id="cari-anggota" type="search" class="form-control" placeholder="Cari NPK / nama anggota" autocomplete="off">
                </div>
            </div>
            <div class="bingkai-tabel">
                         <table id="fixed-table" class="table table-bordered table-hover"  style="margin-bottom:-5px;">
                            <thead>
                                <tr>
                                    <th>
                                        <input type="checkbox" id="check-all" class='detail' <?php if (isset($flag) && $flag=='2'){echo trim('disabled="disabled"');}?>/>
                                    </th>
                                    <th></th>
                                    <th>NPK</th>
                                    <th >Nama Karyawan</th>                                    
                                </tr>
                            </thead>
                            <tbody id="tbl-input-row">                                   
                                    <?php
                                        $i=0;

                                        if (isset($mandorDt) and ($mandorDt  > 0)){
                                    
                                            foreach ($mandorDt as $md ) {
                                            ?>
                                            
                                            <tr id="<?php echo $i;?>">
                                                <td align="center" valign="center" >
                                                    <input type="checkbox" name="checkbox" class="detail"  id="chk-box<?php echo $i;?>" <?php if ($md->flagdetail =='2'){echo trim('disabled="disabled"');}?>/>
                                                </td>
                                                 <td> 
                                                    <button id="btn-sync-a<?php echo $i;?>" type="button" class="btn btn-sync btn-sm detail" value="<?php echo $i;?>" <?php if ($md->flagdetail =='2'){echo trim('disabled="disabled" style="background-color:#009900"');}?>>

                                                        <p id="sync-a<?php echo $i;?>" class="fa  fa-rotate-right detail" style="margin:0 0 0px;display:none;" <?php if ($md->flagdetail =='2'){echo trim('disabled="disabled"');}?>></p>
                                                        <p id="de-sync-a<?php echo $i;?>" class="fa  fa-refresh detail" style="margin:0 0 0px;" disabled="disabled" ></p>
                                                    </button>
                                                </td>
                                                <td>
                                                    <div class="input-group custom-search-form">
                                                        <input class="form-control <?php echo $md->npk_kar;?> detail"   id="input-npk-idkar<?php echo $i;?>" style="width:150px; cursor:pointer !important; background-color:white !important;" name="kode_npk[]" value="<?php echo $md->npk_kar;?>" <?php if ($md->flagdetail =='2'){echo trim('disabled="disabled"');}?>>
                                                        <input type='hidden' class="form-control detail" id="hid-npk-idkar<?php echo $i;?>" readonly="readonly" style="width:250px;   background-color:white !important;" name="hid_kode_npk[]" value="<?php echo $md->npk_kar;?>" <?php if ($md->flagdetail =='2'){echo trim('disabled="disabled"');}?>>
                                                        <span class="input-group-btn heading">
                                                            <button id="btn-npk-idkar<?php echo $i;?>" class="btn btn-default detail" type="button" <?php if ($md->flagdetail =='2'){echo trim('disabled="disabled"');}?>>
                                                                <i class="fa fa-chevron-down"></i>
                                                            </button>
                                                        </span>
                                                    </div>
                                                   
                                                   
                                                </td>
                                                <td >
                                                    <input id="input-npk-namakar<?php echo $i;?>" style="width:650px;" class="form-control" readonly="readonly" name="nama_karyawan[]" value="<?php echo $md->nama_kar;?>">
                                                </td>                                   
                                            </tr>
                                            <?php
                                            $i++;
                                            }
                                    
                                        }else{
                                            ?>
                                            <tr id="0">
                                                <td align="center" valign="center" >
                                                    <input type="checkbox" id="chk-box0" class="detail"/>
                                                </td>
                                                 <td> 
                                                    <button id="btn-sync-a0" type="button" class="btn btn-sync btn-sm detail" value="0">
                                                        <p id="sync-a0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                                        <p id="de-sync-a0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                                    </button>
                                                </td>
                                                <td >
                                                    <div class="input-group custom-search-form">
                                                        <input class="form-control detail" id="input-npk-idkar0" style="width:150px; cursor:pointer !important; background-color:white !important;" name="kode_npk[]">
                                                        <input type='hidden' class="form-control" id="hid-npk-idkar0" readonly="readonly"  style="width:250px;   background-color:white !important;" name="hid_kode_npk[]">

                                                        <span class="input-group-btn heading">
                                                            <button id="btn-npk-idkar0" class="btn btn-default detail" type="button" >
                                                                <i class="fa fa-chevron-down"></i>
                                                            </button>
                                                        </span>
                                                    </div>
                                                </td>
                                                <td >
                                                    <input id="input-npk-namakar0" style="width:650px;"class="form-control" readonly="readonly" name="nama_karyawan[]">
                                                </td>
                                           
                                            </tr>    
                                            <?php
                                        }  
                                    ?>                                              
                                </tbody>
                         </table>
            </div>
            <p class="catatan"><span id="jml">Jumlah Baris :<?php echo isset($mandorDt) ? $i : 1; ?></span> · Klik kolom NPK untuk memilih karyawan. Tombol oranye = belum disimpan, hijau = tersimpan.</p>
        </section>

        <div class="bilah">
            <div class="ringkas">
                <div><small>Anggota</small><b id="r-anggota">0</b></div>
                <div><small>Tersimpan</small><b id="r-simpan">0</b></div>
                <div><small>Belum disimpan</small><b id="r-belum">0</b></div>
            </div>
            <div class="aksi">
                <a href="<?php echo site_url('payroll/formKemandoran')."/".$status_gaji;?>" title="Buat <?php echo strtolower($judul); ?> baru" id="btn-new" class="btn btn-default"><i class="fa fa-file-o"></i> Baru</a>
                <a id='cetak-action' href="#" class="btn btn-default" title="Cetak <?php echo strtolower($judul); ?> ini (PDF)"><i class="fa fa-print"></i> Cetak</a>
                <button id="btn-delete" title="Hapus <?php echo strtolower($judul); ?> ini (anggota harus dihapus dulu)" redirect="<?php echo site_url('payroll/formKemandoran')."/".$status_gaji;?>" name="input-site-id##input-npk-id" type="button" class="btn btn-default detail merah" <?php if ($kunci){echo trim('disabled="disabled"');}?>><i class="fa fa-trash-o"></i> Hapus</button>
                <button id="btnBatal" name="urlBatal#input-npk-id" type="button" class="btn btn-default" title="Buka kunci supaya bisa diubah"><i class="fa fa-unlock"></i> Batal simpan</button>
                <button title="Simpan semua data dan anggota" id="btnSimpan" type="button" class="btn btn-utama detail" <?php if ($kunci){echo trim('disabled="disabled"');}?>><i class="fa fa-save"></i> Simpan</button>
            </div>
        </div>
    </form>
</div>

<!-- Modal kerani panen -->
<div class="modal fade" id="kerani-modal" tabindex="-1" role="dialog" aria-labelledby="kerani-modal-label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="kerani-modal-label">Pilih Kerani Panen</h4>
                <br>
                <input type="text" class="form-control" placeholder="Cari NPK atau nama..." id="kerani-search" autocomplete="off">
            </div>
            <div class="modal-body" style="max-height:420px; overflow-y:auto;">
                <table class="table table-hover" style="cursor:pointer;"><tbody id="kerani-body"></tbody></table>
                <p id="kerani-info" class="text-muted" style="margin:0;"></p>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="mandor-modal" tabindex="-1" role="dialog" aria-labelledby="mandor-modal-label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <br>
                <div class="input-group custom-search-form">                   
                    <input type="text" class="form-control" placeholder="Search..." name="filterModal" id="searchModal1" title="tbl-sel-id-mandor">
                    <span class="input-group-btn">
                    <button class="btn btn-default" type="submit" id='search_modal' title='tbl-sel-id-mandor#searchModal1'>
                        <i class="fa fa-search"></i>
                    </button>                            
                    </span>
                </div>
            </div>
            <div id="modal-container">
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <input type="text" id="temp-id-kar" style="display:none;" value="" />
                    
                    <table  class="table table-hover" id="tbl-sel-id-mandor">
                  
                    </table>
                </div>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->

<!-- Modal -->
<div class="modal fade" id="anggota-modal" tabindex="-1" role="dialog" aria-labelledby="anggota-modal-label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <br>
                <div class="input-group custom-search-form">                   
                    <input type="text" class="form-control" placeholder="Search..." name="filterModal" id="searchModal2" title="tbl-sel-id-anggota">
                    <span class="input-group-btn">
                    <button class="btn btn-default" type="submit" id='search_modal' title="tbl-sel-id-anggota#searchModal2">
                        <i class="fa fa-search"></i>
                    </button>                            
                    </span>
                </div>
            </div>
            <div id="modal-container">
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <input type="text" id="temp-id-kar" style="display:none;" value="" />

                    <table  class="table table-hover" id="tbl-sel-id-anggota">
                    
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<div class="modal fade" id="akt-modal" tabindex="-1" role="dialog" aria-labelledby="akt-modal-label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <br>
                <div class="input-group custom-search-form">                   
                    <input type="text" class="form-control" placeholder="Search..." name="filterModal" id="searchModal3" title="tbl-akt-id">
                    <span class="input-group-btn">
                    <button class="btn btn-default" type="submit" id='search_modal' title="tbl-akt-id#searchModal3">
                        <i class="fa fa-search"></i>
                    </button>                            
                    </span>
                </div>
            </div>
            <div id="modal-container">
                <input type="text" id="urlAktivitas" style="display:none;" value="<?php echo site_url("payroll/urlAktivitas"); ?>" />
                <input type="text" id="temp-id-akt" style="display:none;" value="" />
                <input type="text" id="temp-name-akt" style="display:none;" value="" />
                <input type="text" id="temp-hk-akt" style="display:none;" value="" />
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">

                    <table  class="table table-hover" id="tbl-akt-id">
                        <tbody id="row-akt-id">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<div class="modal fade" id="global-modal" tabindex="-1" role="dialog" aria-labelledby="global-modal-label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <br>
                <div class="input-group custom-search-form" >                   
                    <input type="text" class="form-control" placeholder="Search..." name="filterModal" id="searchModal1" title="tbl-sel-id-mandor">
                    <span class="input-group-btn">
                    <button class="btn btn-default" type="submit" id='search_modal' title='global-sel-id#searchModal1'>
                        <i class="fa fa-search"></i>
                    </button>                            
                    </span>
                </div>
            </div>
            <div id="modal-container">
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <input type="hidden" id="tmp-no-lokasi">
                    <input type="text" id="temp-id-perkiraan" style="display:none;" value="" />
                    <input type="text" id="temp-id-aktivitas" style="display:none;" value="" />
                    <input type="text" id="temp-id-lokasi" style="display:none;" value="" />
                    <table  class="table table-hover" id="global-sel-id">
                        <tbody>
                            
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<style>
.fkm{--h:#1f6b45;--hg:#154d31;--hm:#e7f3ec;--t:#1f2a24;--m:#5b6a62;--g:#dfe6e2;color:var(--t);padding-bottom:8px}
.fkm .kepala{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin:-6px 0 14px}
.fkm .kepala p{margin:0;color:var(--m);max-width:780px}
.fkm .kepala .btn,.fkm .btn{border-radius:7px}
.fkm .kunci{background:var(--hm);border:1px solid #b9dbc7;color:var(--hg);border-radius:8px;padding:10px 14px;margin-bottom:14px}
.fkm .kotak{background:#fff;border:1px solid var(--g);border-radius:10px;box-shadow:0 1px 2px rgba(16,40,28,.05);margin-bottom:14px;padding:16px}
.fkm h2{font-size:15px;font-weight:700;margin:0 0 14px;color:var(--t)}
.fkm h2 .fa{color:var(--h);margin-right:6px}
.fkm h2 small{font-weight:400;color:var(--m);font-size:12px;margin-left:6px}
.fkm .kisi{display:grid;grid-template-columns:repeat(6,1fr);gap:12px 14px}
.fkm .isian{grid-column:span 1;min-width:0}
.fkm .isian.lebar{grid-column:span 4}
.fkm .isian.lebar2{grid-column:span 2}
.fkm .isian.penuh{grid-column:span 3}
.fkm .isian.sempit{grid-column:span 1}
.fkm .kisi>.isian:first-child{grid-column:span 1}
.fkm label{display:block;font-size:12px;font-weight:600;color:var(--m);margin:0 0 5px}
.fkm .wajib{font-weight:400;color:#b07a00}
.fkm .opsi{font-weight:400;color:#9aa6a0}
.fkm .form-control{height:38px;border-radius:7px;border-color:var(--g);box-shadow:none;background:#fff}
.fkm .form-control:focus{border-color:var(--h);box-shadow:0 0 0 3px rgba(31,107,69,.12)}
.fkm .form-control[disabled],.fkm .form-control.nama{background:#f4f6f5;color:#36423b}
.fkm .pilih{cursor:pointer}
.fkm .input-group .form-control{border-radius:7px 0 0 7px}
.fkm .input-group-btn .btn{height:38px;border-radius:0 7px 7px 0;border-color:var(--g)}
.fkm .pil-domisili{display:inline-flex;border:1px solid var(--g);border-radius:8px;overflow:hidden;height:38px}
.fkm .pil-domisili label{margin:0;display:flex;align-items:center;cursor:pointer;font-weight:500;color:var(--t);font-size:13px;border-right:1px solid var(--g)}
.fkm .pil-domisili label:last-child{border-right:0}
.fkm .pil-domisili input{position:absolute;opacity:0;pointer-events:none}
.fkm .pil-domisili span{padding:0 16px;height:100%;display:flex;align-items:center}
.fkm .pil-domisili input:checked+span{background:var(--h);color:#fff;font-weight:600}
.fkm .pil-domisili input[disabled]+span{cursor:not-allowed}
.fkm .pil-domisili input[disabled]:checked+span{background:#7fa891}
.fkm .anggota{padding:0}
.fkm .anggota .alat{display:flex;align-items:center;gap:10px;flex-wrap:wrap;padding:14px 16px 12px}
.fkm .anggota .alat h2{margin:0 8px 0 0}
.fkm .grup{display:flex;gap:6px;flex-wrap:wrap}
.fkm .btn-default.merah{color:#b3382c !important}
.fkm .btn-default.merah:hover{background:#fdf1f0;border-color:#e6b4ae}
.fkm #btn-remove-row,.fkm #btn-delete,.fkm #btnBatal{background:#fff !important;border-color:#ccc !important}
.fkm #btnBatal{color:var(--t) !important}
.fkm .cari{position:relative;width:240px;margin-left:auto}
.fkm .cari i{position:absolute;left:11px;top:12px;color:#8a978f}
.fkm .cari .form-control{padding-left:32px}
.fkm .bingkai-tabel{border-top:1px solid var(--g)}
.fkm .dataTables_wrapper{margin:0}
.fkm .dataTables_scrollBody{max-height:calc(100vh - 260px) !important;height:auto !important;min-height:180px}
.fkm .dataTables_scrollHead{background:#f4f7f5}
.fkm table#fixed-table,.fkm .dataTables_scrollHeadInner table{margin:0 !important;border:0 !important;width:100% !important}
.fkm .dataTables_scrollHeadInner{width:100% !important}
.fkm #fixed-table th,.fkm .dataTables_scrollHead th{background:#f4f7f5;color:var(--m);font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:.03em;padding:9px 10px !important;border:0 !important;border-bottom:1px solid var(--g) !important}
.fkm #fixed-table td{padding:5px 10px !important;border:0 !important;border-bottom:1px solid #edf1ee !important;vertical-align:middle}
.fkm #fixed-table tbody tr:hover td{background:#f6faf7}
.fkm #fixed-table tbody tr.dipilih td{background:#eef6f1}
.fkm #fixed-table td:first-child,.fkm .dataTables_scrollHead th:first-child{width:40px;text-align:center}
.fkm #fixed-table td:nth-child(2),.fkm .dataTables_scrollHead th:nth-child(2){width:56px}
.fkm #fixed-table input[name="kode_npk[]"]{height:34px;width:140px !important;cursor:pointer;font-variant-numeric:tabular-nums}
.fkm #fixed-table .input-group-btn .btn{height:34px}
.fkm #fixed-table .input-group{display:inline-table;width:auto}
.fkm #fixed-table td:nth-child(3),.fkm .dataTables_scrollHead th:nth-child(3){width:200px;white-space:nowrap}
@media(max-width:767px){.fkm #fixed-table input[name="nama_karyawan[]"]{min-width:200px}}
.fkm #fixed-table input[name="nama_karyawan[]"]{height:34px;width:100% !important;max-width:520px;border:0;background:transparent;box-shadow:none;color:var(--t);font-weight:500;cursor:pointer}
.fkm #fixed-table input[name="nama_karyawan[]"]:placeholder-shown{color:#9aa6a0}
.fkm #fixed-table input[name="kode_npk[]"][disabled]{background:#f4f6f5 !important;cursor:not-allowed}
.fkm #fixed-table .btn-sync{background-color:#c77700 !important;border:0;color:#fff;width:32px;height:30px;padding:0;margin:0;opacity:1}
.fkm #fixed-table .btn-sync[style*="0, 153, 0"],.fkm #fixed-table .btn-sync[style*="009900"]{background-color:#1f6b45 !important}
.fkm #fixed-table .btn-sync .fa-rotate-right:before{content:"\f0c7"}
.fkm #fixed-table .btn-sync .fa-refresh:before{content:"\f00c"}
.fkm .catatan{margin:0;padding:9px 16px;color:var(--m);font-size:12px;border-top:1px solid var(--g)}
.fkm .bilah{position:sticky;bottom:0;z-index:20;display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;background:#fff;border:1px solid var(--g);border-radius:10px;box-shadow:0 -4px 14px rgba(16,40,28,.08);padding:10px 16px}
.fkm .ringkas{display:flex;gap:22px}
.fkm .ringkas small{display:block;color:var(--m);font-size:12px}
.fkm .ringkas b{font-size:18px}
.fkm .ringkas b.perlu{color:#b07a00}
.fkm .bilah .aksi{display:flex;gap:6px;flex-wrap:wrap}
.fkm .bilah .btn{height:38px;display:inline-flex;align-items:center;gap:6px}
.fkm .btn-utama{background:var(--h) !important;border-color:var(--h) !important;color:#fff !important;font-weight:600;padding:0 18px}
.fkm .btn-utama:hover{background:var(--hg) !important}
.fkm .btn-utama[disabled]{opacity:.5}
#mandor-modal tr,#anggota-modal tr,#akt-modal tr,#global-modal tr,#kerani-modal tr{cursor:pointer}
#mandor-modal tbody tr:hover td,#anggota-modal tbody tr:hover td,#global-modal tbody tr:hover td{background:#eef6f1}
.fkm-judul-modal{font-size:16px;font-weight:700;margin:0 0 10px}
@media (max-width:1199px){.fkm .kisi{grid-template-columns:repeat(4,1fr)}.fkm .isian.lebar{grid-column:span 3}.fkm .isian.penuh{grid-column:span 4}}
@media (max-width:767px){
  .fkm .kisi{grid-template-columns:1fr}
  .fkm .isian,.fkm .isian.lebar,.fkm .isian.lebar2,.fkm .isian.penuh,.fkm .isian.sempit{grid-column:span 1}
  .fkm .isian.lebar>label,.fkm .isian.lebar2>label{display:none}
  .fkm .cari{width:100%}
  .fkm .bilah .aksi,.fkm .bilah .aksi .btn{flex:1 1 auto}
}
</style>

<script>
// ---- bantuan tampilan form ini; simpan/hapus tetap di js/crud.js dan js/formSubmit.js ----
$(function() {
    var baris = function() { return $('#tbl-input-row > tr'); };
    function ringkas() {
        var n = 0, simpan = 0;
        baris().each(function() {
            $(this).toggleClass('dipilih', $(this).find('input[id^="chk-box"]').prop('checked'));
            if ($.trim($(this).find('input[name="kode_npk[]"]').val()) === '') return;
            n++;
            if ($(this).find('p[id^="de-sync-a"]').css('display') != 'none') simpan++;
        });
        $('#r-anggota').text(n);
        $('#r-simpan').text(simpan);
        $('#r-belum').text(n - simpan).toggleClass('perlu', n - simpan > 0);
    }
    setInterval(ringkas, 700);
    ringkas();

    // klik nama anggota = pilih karyawan (bila baris belum terkunci)
    $(document).on('click', '#tbl-input-row input[name="nama_karyawan[]"]', function() {
        var b = $(this).closest('tr').find('button[id^="btn-npk-idkar"]');
        if (!b.prop('disabled')) b.trigger('click');
    });
    $('#input-npk-name').on('click', function() { if (!$('#btn-npk').prop('disabled')) $('#btn-npk').trigger('click'); });
    $('#input-site-name').on('click', function() { if (!$('#btn-site').prop('disabled')) $('#btn-site').trigger('click'); });
    $('#nama_lokasi').on('click', function() { $('#btn-dept').trigger('click'); });
    $('#input-kerani-name').on('click', function() { if (!$('#btn-kerani').prop('disabled')) $('#btn-kerani').trigger('click'); });
    $(document).on('mouseenter', '#tbl-input-row .btn-sync', function() {
        this.title = $(this).find('p[id^="de-sync-a"]').css('display') != 'none' ? 'Tersimpan' : 'Simpan baris ini';
    });
    $('#tbl-input-row input[name="nama_karyawan[]"]').attr('placeholder', 'Klik untuk memilih karyawan');
    $('#btn-add-row').on('click', function() { setTimeout(function() { baris().last().find('input[name="nama_karyawan[]"]').attr('placeholder', 'Klik untuk memilih karyawan'); }, 0); });

    // centang semua (yang tampil)
    $(document).on('change', '#check-all', function() {
        baris().filter(':visible').find('input[id^="chk-box"]:enabled').prop('checked', this.checked);
    });

    // cari anggota di tabel
    $('#cari-anggota').on('input', function() {
        var q = $.trim($(this).val()).toUpperCase();
        baris().each(function() {
            var teks = ($(this).find('input[name="kode_npk[]"]').val() + ' ' + $(this).find('input[name="nama_karyawan[]"]').val()).toUpperCase();
            $(this).toggle(teks.indexOf(q) >= 0);
        });
    });

    // popup: judul dan pencarian langsung saat mengetik
    var judulModal = {'mandor-modal': 'Pilih <?php echo strtolower($ismandor); ?>', 'anggota-modal': 'Pilih anggota', 'akt-modal': 'Pilih aktivitas', 'global-modal': 'Pilih'};
    $.each(judulModal, function(id, teks) {
        var h = $('#' + id + ' .modal-header');
        if (h.length && !h.find('.fkm-judul-modal').length) h.find('> br').replaceWith('<h4 class="fkm-judul-modal">' + teks + '</h4>');
    });
    $('#mandor-modal, #anggota-modal, #akt-modal, #global-modal').on('input', 'input[id^="searchModal"]', function() {
        var q = $.trim($(this).val()).toUpperCase();
        $(this).closest('.modal-content').find('.modal-body tr').each(function() { $(this).toggle($(this).text().toUpperCase().indexOf(q) >= 0); });
    }).on('shown.bs.modal', function() {
        $(this).find('input[id^="searchModal"]').val('').trigger('focus');
        $(this).find('.modal-body tr').show();
    });
});
</script>
