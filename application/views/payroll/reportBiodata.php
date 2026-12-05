<link href="<?php echo base_url();?>css/multi-select.css" rel="stylesheet">
<script type="text/javascript" src="<?php echo base_url();?>js/report_payroll.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/popup_payroll.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/jquery.multi-select.js"></script>
<h1 class="page-header">Laporan Master Biodata</h1>
<form action="<?php echo site_url('payroll/laporanBiodata');?>" id="form_report_biodata" method="POST" target="_blank">
 <div class="modal fade" id="modal-pilih-field" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="global-modal-label" aria-hidden="true">
    <div class="modal-dialog" style="width:500px;">
        <div id="global-modal-content" class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Pilih Field Laporan</h4>
                <div>&nbsp;</div>    
            </div>
            <div id="modal-container"  style="margin-left:55px">
                <div class="modal-body">
                    <div class="row">
                        <select id='field' name="field[]" multiple='multiple'>
                            <?php
                            $qry_field = $this->db->query("select column_name as field
                                                            from information_schema.columns 
                                                            where table_name = 'vw_master_biodata';");
                            foreach ($qry_field->result() as $row_field) {
                                echo '<option value="' . $row_field->field . '">' . $row_field->field . '</option>';
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" value='7' name='aksi' class="btn btn-success btn-sm btn-review" data-toggle="tooltip" data-placement="top" title="Review Laporan">Review</button>
                </div>
            </div>
        </div>
    </div>
</div>   
 <div class="col-xs-12">
    <div class="panel panel-default">
        <div class="panel-heading">
            Laporan Master Biodata
        </div>
        <div class="panel-body">
            <input type="hidden" id="urlStruktural" value="<?php echo site_url("payroll/list_master_kelompok"); ?>"> 
            <div class="row">
                <div class="col-xs-8 col-sm-4 col-md-4 col-lg-2">
                    <div class="form-group">
                        <label>PT / SITE</label>                          
                            <div class="input-group custom-search-form">
                                 <input class="form-control" id="input-site-id" style="background-color:white !important;" name="site_id">
                                <span class="input-group-btn">
                                    <button id="btn-site" class="btn btn-default" type="button">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </table>
                    </div>
                </div> 
            </div>
            <div class="row">
                <div class="col-xs-12 col-sm-10 col-md-5 col-lg-5">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <b>Lokasi</b>
                        </div>
                        <div class="panel-body" style="padding-bottom:0px;">
                            <div class="form-group">
                                <label class="radio-inline">
                                    <input type="radio" name="lokasi" id="lokasi1" value="1" >HO
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="lokasi" id="lokasi2" value="2">Site
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="lokasi" id="lokasi4" value="3">RO
                                </label>                           
                                <label class="radio-inline">
                                    <input type="radio" name="lokasi" id="lokasi3" value="" checked>Keseluruhan
                                </label>
                               
                            </div>
                        </div>
                    </div>
                </div> 
            </div> 
            <div class="row">
                <div class="col-md-2 col-lg-2" >
                     <div class="form-group">
                        <label>Direktorat</label>                          
                            <div class="input-group custom-search-form">
                                 <input class="form-control" id="direktorat" style="background-color:white !important;" name="direktorat">
                                <span class="input-group-btn">
                                    <button id="direktorat_button" class="btn btn-default" type="button" tipe="report">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                    </div>
                </div>
                <div class="col-md-3 col-lg-3 col-xs-5">
                    <label>&nbsp;</label> 
                     <input type="text" class="form-control text" name="nama_direktorat" readonly="readonly" id="nama_direktorat" style="text-align:inline;cursor:pointer !important;display:inline">
                </div>         
                 <div class="col-md-2 col-lg-2" >
                     <div class="form-group">
                        <label>Lokasi</label>                          
                            <div class="input-group custom-search-form">
                                 <input class="form-control" id="lokasi" style="background-color:white !important;" name="departemen">
                                <span class="input-group-btn">
                                    <button id="btn-dept" class="btn btn-default" type="button" tipe="report" url="<?php echo site_url('setup/list_lokasi'); ?>">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                    </div>
                </div>
                <div class="col-md-3 col-lg-4 col-xs-5">
                    <label>&nbsp;</label> 
                     <input type="text" class="form-control text" name="nama_lokasi" readonly="readonly" id="nama_lokasi" style="text-align:inline;cursor:pointer !important;display:inline">
                </div>                                  
            </div> 
            
            <div class="separator">&nbsp;</div>
            <div class="row">
                <div class="col-md-2 col-lg-2" >
                     <div class="form-group">
                        <label>Divisi</label>                          
                            <div class="input-group custom-search-form">
                                 <input class="form-control" id="divisi" style="background-color:white !important;" name="divisi">
                                <span class="input-group-btn">
                                    <button id="divisi_button" class="btn btn-default" type="button" tipe="report">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                    </div>
                </div>
                <div class="col-md-3 col-lg-3 col-xs-5">
                    <label>&nbsp;</label> 
                     <input type="text" class="form-control text" name="nama_divisi" readonly="readonly" id="nama_divisi" style="text-align:inline;cursor:pointer !important;display:inline">
                </div>
                <div class="col-md-2 col-lg-2" >
                     <div class="form-group">
                        <label>Department</label>                          
                            <div class="input-group custom-search-form">
                                 <input class="form-control" id="dept" style="background-color:white !important;" name="dept">
                                <span class="input-group-btn">
                                    <button id="dept_button" class="btn btn-default" type="button" tipe="report">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                    </div>
                </div>
                <div class="col-md-3 col-lg-4 col-xs-5">
                    <label>&nbsp;</label> 
                     <input type="text" class="form-control text" name="kodeb" readonly="readonly" id="nama_dept" style="text-align:inline;cursor:pointer !important;display:inline">
                </div>
                  
            </div>
            <div class="separator">&nbsp;</div>
            <div class="row">
                <div class="col-md-2 col-lg-2" >
                     <div class="form-group">
                        <label>Bagian</label>                          
                            <div class="input-group custom-search-form">
                                 <input class="form-control" id="kodebagian" style="background-color:white !important;" name="kodebagian">
                                <span class="input-group-btn">
                                    <button id="kodebagian_button" class="btn btn-default" type="button" tipe="report">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                    </div>
                </div>
                <div class="col-md-3 col-lg-3 col-xs-5">
                    <label>&nbsp;</label> 
                     <input type="text" class="form-control text" name="nama_kodebagian" readonly="readonly" id="nama_kodebagian" style="text-align:inline;cursor:pointer !important;display:inline">
                </div>
                <div class="col-md-2 col-lg-2" >
                     <div class="form-group">
                        <label>Jabatan</label>                          
                            <div class="input-group custom-search-form">
                                 <input class="form-control" id="bagian" style="background-color:white !important;" name="bagian">
                                <span class="input-group-btn">
                                    <button id="jabatan_button" class="btn btn-default" type="button" tipe="report">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                    </div>
                </div>
                <div class="col-md-3 col-lg-4 col-xs-5">
                    <label>&nbsp;</label> 
                     <input type="text" class="form-control text" name="nama_jabatan" readonly="readonly" id="nama_jabatan" style="text-align:inline;cursor:pointer !important;display:inline">
                </div>
                  
            </div>
             <div class="separator">&nbsp;</div>
            <div class="row">
            <div class="col-xs-10    col-sm-10 col-md-6 col-lg-5" style="padding-left:0px;!important">
                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12" style="padding-left:0px;">
                    <div class="col-xs-12 col-sm-12 col-md-6 col-lg-5">
                    <div class="form-group">
                        <label>NPK</label>               
                             <div class="input-group custom-search-form">
                                <input class="form-control" id="input-npk-id" style="background-color:white !important;" name="npk">
                                <span class="input-group-btn">
                                    <button id="btn-npk" class="btn btn-default" type="button">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </table>
                    </div>

                    </div> 
                    <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6" tyle="padding-left:0px;">
                        <div class="form-group">
                            <label>NPK mandor</label>               
                                <div class="input-group custom-search-form">
                                     <input class="form-control"  id="input-mandor-id" style="background-color:white !important;" name="npk_mandor">
                                     <span class="input-group-btn">
                                        <button id="btn-mandor" class="btn btn-default" type="button">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </table>
                        </div>
                    </div> 
                </div>
                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12" style="padding-left:0px;">
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12" >
                        <div class="form-group">
                            <label>Nama</label>               
                                 <div class="input-group custom-search-form">
                                    <input class="form-control"  id="input-nama-id" style="background-color:white !important;" name="nama">
                                        <span class="input-group-btn">
                                        <button id="btn-nama" class="btn btn-default" type="button">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </table>
                        </div>
                    </div> 
                </div>
                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12" style="padding-left:0px;">
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12" >
                        <div class="form-group">
                            <label>No. KTP</label>               
                                <div class="input-group custom-search-form">
                                   <input class="form-control"  id="input-ktp-id" style="background-color:white !important;" name="no_ktp">
                                      <span class="input-group-btn">
                                        <button id="btn-ktp" class="btn btn-default" type="button">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </table>
                        </div>
                    </div> 
                </div>
                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12" style="padding-left:0px;">
                <div class="col-xs-8 col-sm-8 col-md-12 col-lg-12">
                    <div class="form-group">
                        <label>Bagian</label>               
                              <div class="input-group custom-search-form">
                                  <input class="form-control"  id="input-bag-id" style=" background-color:white !important;" name="bag">
                                    <span class="input-group-btn">
                                        <button id="btn-bag" class="btn btn-default" type="button">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                        </table>
                    </div>
                </div> 
                </div>
                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12" style="padding-left:0px;">
                <div class="col-xs-8 col-sm-8 col-md-12 col-lg-12">
                    <div class="form-group">
                        <label>Tempat Lahir</label>               
                             <input class="form-control"  id="input-tpt_lahir-id" style="  background-color:white !important;" name="tpt_lahir">
                        </table>
                    </div>
                </div> 
                </div>
                 <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12" style="padding-left:0px;">
                 <div class="col-xs-8 col-sm-8 col-md-12 col-lg-12">
                    <div class="form-group">
                        <label>Telepon</label>               
                             <input class="form-control" id="input-tlp-id" style="  background-color:white !important;" name="telpon">
                        </table>
                    </div>
                </div> 
                </div>   
                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12" style="padding-left:0px;">
                    <div class="col-sm-3 col-md-3 col-lg-2 col-xs-2">
                        <label>Umur</label>
                        <input id="umur_awal" name="umur_awal" class="form-control " value="0" style="text-align:right"/>
                    </div>
                    <div class="col-sm-1 col-md-2 col-lg-1 col-xs-1" style="padding-top:25px;">
                        <label>s.d</label>
                    </div>
                    <div class="col-sm-3 col-md-3 col-lg-2 col-xs-2">
                        <label>&nbsp;</label>
                        <input id="umur_akhir" name="umur_akhir" class="form-control " value="999" style="text-align:right"/>
                    </div>
                    <div class="col-sm-3 col-md-3 col-lg-2 col-xs-2">
                    </div>
                    <div class="col-sm-3 col-md-3 col-lg-2 col-xs-2">
                        <label>Lama Kerja</label>
                        <input id="kerja_awal" name="kerja_awal" class="form-control " value="0" style="text-align:right"/>
                    </div>
                    <div class="col-sm-1 col-md-2 col-lg-1 col-xs-1" style="padding-top:25px;">
                        <label>s.d</label>
                    </div>
                    <div class="col-sm-3 col-md-3 col-lg-2 col-xs-2">
                        <label>&nbsp;</label>
                        <input id="kerja_akhir" name="kerja_akhir" class="form-control " value="999" style="text-align:right"/>
                    </div>
                </div>
 
            </div>
                <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6" >
                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-8" >
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <b>Status Aktif</b>
                        </div>
                        <div class="panel-body" style="padding-bottom:0px;">
                            <div class="form-group">
                                <label class="radio-inline">
                                    <input type="radio" name="status_aktif" id="status_aktif1" value="1" >Aktif
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="status_aktif" id="status_aktif2" value="2">Keluar
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="status_aktif" id="status_aktif3" value="" checked>Keseluruhan
                                </label>                               
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-8" >
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <b>Status Aktifitas</b>
                        </div>
                        <div class="panel-body" style="padding-bottom:0px;">
                            <div class="form-group">
                                <label class="radio-inline">
                                    <input type="radio" name="status" id="status1" value="1" >Tidak
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="status" id="status2" value="2">Ya
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="status" id="status3" value="" checked>Keseluruhan
                                </label>                               
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-8" >
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <b>Jenis Kelamin</b>
                        </div>
                        <div class="panel-body" style="padding-bottom:0px;">
                            <div class="form-group">
                                <label class="radio-inline">
                                    <input type="radio" name="jk" id="jk1" value="1" >Laki- Laki
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="jk" id="jk2" value="2">Perempuan
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="jk" id="jk3" value="" checked>Keseluruhan
                                </label>                               
                            </div>
                        </div>
                    </div>
                </div>
                 <div class="col-xs-12 col-sm-12 col-md-12 col-lg-9" >
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <b>Status Karyawan</b>
                        </div>
                        <div class="panel-body" style="padding-bottom:0px;">
                            <div class="form-group">
                                <label class="radio-inline">
                                    <input type="radio" name="status_karyawan" id="status_karyawan1" value="1" >kontrak
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="status_karyawan" id="status_karyawan2" value="2">Tetap
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="status_karyawan" id="status_karyawan3" value="3" >KHT
                                </label>   
                                <label class="radio-inline">
                                    <input type="radio" name="status_karyawan" id="status_karyawan3" value="4" >KHL
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="status_karyawan" id="status_karyawan3" value="5" >Acting
                                </label>   
                                <label class="radio-inline">
                                    <input type="radio" name="status_karyawan" id="status_karyawan3" value="" checked>Keseluruhan
                                </label>                             
                            </div>
                        </div>
                    </div>
                </div>
                 <div class="col-xs-12 col-sm-12 col-md-12 col-lg-8" >
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <b>Status Foto</b>
                        </div>
                        <div class="panel-body" style="padding-bottom:0px;">
                            <div class="form-group">
                                <label class="radio-inline">
                                    <input type="radio" name="status_foto" id="status_foto1" value="1" >Ada
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="status_foto" id="status_foto2" value="2">Tidak Ada
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="status_foto" id="status_foto3" value="" checked>Keseluruhan
                                </label>                             
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>
            <div class="separator">&nbsp;</div>
            <div class="separator">&nbsp;</div>
            <div class="row">
                 <div class="col-xs-11 col-sm-6 col-md-4 col-lg-3" >
                    <button type="submit" class="btn btn-primary btn-sm" name="aksi" value='1'><p class="fa fa-file-text" style="margin:0 0 0px;" title="Cetak ke layar master biodata" ></p></button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    <button type="submit" class="btn btn-primary btn-sm" name="aksi" value='2'><p class="fa fa-file-text" style="margin:0 0 0px;" title="Cetak ke layar master biodata + foto"></p></button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    <button type="submit" class="btn btn-primary btn-sm" name="aksi" value='3'><p class="fa fa-file-text" style="margin:0 0 0px;" title="Cetak ke layar ID Card"></p></button>
                 </div>
                <div class="col-xs-1 col-sm-2 col-md-2 col-lg-2" >
                    <button id="submit" type="submit" class="btn btn-success"  name="aksi" value="4" style="">Export ke Excel</button>
                </div>
                <div class="col-xs-1 col-sm-4 col-md-4 col-lg-2" >
                    <button id="submit" type="submit" class="btn btn-success"  name="aksi" value="5" style="">People Profile</button>
                </div>
                <div class="col-xs-1 col-sm-4 col-md-4 col-lg-2" >
                    <button id="submit" type="submit" class="btn btn-success"  name="aksi" value="6" style="">biodata</button>
                </div>
                <div class="col-xs-1 col-sm-4 col-md-4 col-lg-2" >
                    <button id="btn-mod-field" type="button" class="btn btn-warning" style="">Pilih Field</button>
                </div>
            </div>

        </div>
        <!-- /.panel-heading -->

        <!-- /.panel-body -->
    </div>
    <!-- /.panel -->
</div> 
</form>

 <!--modal site-->
<div class="modal fade" id="site-modal" tabindex="-1" role="dialog" aria-labelledby="site-modal-label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <br>
                <div class="input-group custom-search-form">                   
                    <input type="text" class="form-control" placeholder="Search..." name="filterModal" id="searchModal1" title="tbl-sel-id-mandor">
                    <span class="input-group-btn">
                    <button class="btn btn-default" type="submit" id='search_modal' title='tbl-sel-id#searchModal1'>
                        <i class="fa fa-search"></i>
                    </button>                            
                    </span>
                </div>
            </div>
            <div id="modal-container">
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">

                    <table  class="table table-hover" id="tbl-sel-id-site">
                        <tbody>
                            <?php 
                            foreach($site as $st){
                                if ($st->option_level == 0 || $st->option_level == 1 || $st->option_level == 2){
                                    echo '<tr style="background-color:#dff0d8; cursor:not-allowed;">';
                                }else{
                                    echo '<tr id="'.$st->kode_pt.'" attrname="'.$st->nama_pt.'">';
                                }
                                
                                if ($st->option_level == 0) {
                                    echo "<td>".$st->kode_pt." <td>".$st->nama_pt."</td><td>&nbsp;</td>";
                                }

                                if($st->option_level == 1){
                                    echo "<td>".$st->kode_pt."<td style='padding-left:45px;'>".$st->nama_pt."</td><td>&nbsp;</td>";
                                        
                                }
                                if($st->option_level == 2){
                                    echo "<td>".$st->kode_pt."<td style='padding-left:65px;'>".$st->nama_pt."</td><td>&nbsp;</td>";
                                }

                                if($st->option_level == 3){
                                    echo "<td>".$st->kode_pt."<td style='padding-left:85px;'>".$st->nama_pt."</td><td>&nbsp;</td>";
                                }
                                echo '</tr>';           
                            }?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

 <!--modal npk -->
<div class="modal fade" id="npk-modal" tabindex="-1" role="dialog" aria-labelledby="anggota-modal-label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <br>
                <div class="input-group custom-search-form">                   
                    <input type="text" class="form-control" placeholder="Search..." name="filterModal" id="searchModal2" title="tbl-sel-id-mandor">
                    <span class="input-group-btn">
                    <button class="btn btn-default" type="submit" id='search_modal' title='tbl-sel-id-npk#searchModal2'>
                        <i class="fa fa-search"></i>
                    </button>                            
                    </span>
                </div>
            </div>
            <div id="modal-container">
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <input type="text" id="temp-id-kar" style="display:none;" value="" />

                    <table  class="table table-hover" id="tbl-sel-id-npk">
                        <tbody>
                            <?php 
                            foreach($anggota as $md){
                                echo '<tr id="'.$md->no_npk.'" attrname="'.$md->nama.'">';
                                echo "<td>".$md->no_npk."<td style='padding-left:85px;'>".$md->nama."</td><td>&nbsp;</td>";
                                echo "</tr>";
                            }?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<!--modal npk mandor-->
<div class="modal fade" id="mandor-modal" tabindex="-1" role="dialog" aria-labelledby="anggota-modal-label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <br>
                <div class="input-group custom-search-form">                   
                    <input type="text" class="form-control" placeholder="Search..." name="filterModal" id="searchModal3" title="tbl-sel-id-mandor">
                    <span class="input-group-btn">
                    <button class="btn btn-default" type="submit" id='search_modal' title='tbl-sel-id-mandor#searchModal3'>
                        <i class="fa fa-search"></i>
                    </button>                            
                    </span>
                </div>
            </div>
            <div id="modal-container">
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <input type="text" id="temp-id-kar" style="display:none;" value="" />
                    

                    <table  class="table table-hover" id="tbl-sel-id-mandor">
                        <tbody>
                            <?php 
                            foreach($anggota as $md){
                                echo '<tr id="'.$md->no_npk.'" attrname="'.$md->nama.'">';
                                echo "<td>".$md->no_npk."<td style='padding-left:85px;'>".$md->nama."</td><td>&nbsp;</td>";
                                echo "</tr>";
                            }?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<!--modal nama-->
<div class="modal fade" id="nama-modal" tabindex="-1" role="dialog" aria-labelledby="anggota-modal-label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <br>
                <div class="input-group custom-search-form">                   
                    <input type="text" class="form-control" placeholder="Search..." name="filterModal" id="searchModal4" title="tbl-sel-id-mandor">
                    <span class="input-group-btn">
                    <button class="btn btn-default" type="submit" id='search_modal' title='tbl-sel-id-nama#searchModal4'>
                        <i class="fa fa-search"></i>
                    </button>                            
                    </span>
                </div>
            </div>
            <div id="modal-container">
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <input type="text" id="temp-id-kar" style="display:none;" value="" />

                    <table  class="table table-hover" id="tbl-sel-id-nama">
                        <tbody>
                            <?php 
                            foreach($anggota as $md){
                                echo '<tr id="'.$md->nama.'" attrname="'.$md->nama.'">';
                                echo "<td>".$md->no_npk."<td style='padding-left:85px;'>".$md->nama."</td><td>&nbsp;</td>";
                                echo "</tr>";
                            }?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<!--modal ktp-->
<div class="modal fade" id="ktp-modal" tabindex="-1" role="dialog" aria-labelledby="anggota-modal-label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <br>
                <div class="input-group custom-search-form">                   
                    <input type="text" class="form-control" placeholder="Search..." name="filterModal" id="searchModal5" title="tbl-sel-id-mandor">
                    <span class="input-group-btn">
                    <button class="btn btn-default" type="submit" id='search_modal' title='tbl-sel-id-ktp#searchModal5'>
                        <i class="fa fa-search"></i>
                    </button>                            
                    </span>
                </div>
            </div>
            <div id="modal-container">
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <input type="text" id="temp-id-kar" style="display:none;" value="" />

                    <table  class="table table-hover" id="tbl-sel-id-ktp">
                        <tbody>
                            <?php 
                            foreach($ktp as $md){
                                echo '<tr id="'.$md->no_ktp.'" attrname="'.$md->no_ktp.'">';
                                echo "<td style='padding-left:85px;'>".$md->no_ktp."</td>";
                                echo "</tr>";
                            }?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<!--modal nama-->
<div class="modal fade" id="bagian-modal" tabindex="-1" role="dialog" aria-labelledby="anggota-modal-label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <br>
                <div class="input-group custom-search-form">                   
                    <input type="text" class="form-control" placeholder="Search..." name="filterModal" id="searchModal6" title="tbl-sel-id-mandor">
                    <span class="input-group-btn">
                    <button class="btn btn-default" type="submit" id='search_modal' title='tbl-sel-id-bagian#searchModal6'>
                        <i class="fa fa-search"></i>
                    </button>                            
                    </span>
                </div>
            </div>
            <div id="modal-container">
                
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <input type="text" id="temp-id-kar" style="display:none;" value="" />

                    <table  class="table table-bordered table-hover"  id="tbl-sel-id-bagian" class="dataTables-example">
                        <tbody>
                            <?php 
                            foreach($bagian as $md){
                                echo '<tr id="'.$md->bagian.'" attrname="'.$md->bagian.'">';
                                echo "<td style='padding-left:85px;'>".$md->bagian."</td>";
                                echo "</tr>";
                            }?>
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
