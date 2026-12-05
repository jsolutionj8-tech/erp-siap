<?php
$now = date('d/m/Y'); 
$i=1;
$buttonDisabled="";
if (isset($flag) && $flag == 2){
    $buttonDisabled="disabled";
}
$srcFoto1=base_url()."img/nopic.png";
$srcFoto2=base_url()."img/nopic.png";
$srcFoto3=base_url()."img/nopic.png";
$srcFoto4=base_url()."img/nopic.png";
$srcFoto5=base_url()."img/nopic.png";
$srcFoto6=base_url()."img/nopic.png";
$srcFoto7=base_url()."img/nopic.png";
$srcFoto8=base_url()."img/nopic.png";

if (isset($foto1) && $foto1 !=''){
    $srcFoto1 = $foto1;
}
if (isset($foto2) && $foto2 !=''){
    $srcFoto2 = $foto2;
}
if (isset($foto3) && $foto3 !=''){
    $srcFoto3 = $foto3;
}
if (isset($foto4) && $foto4 !=''){
    $srcFoto4 = $foto4;
}
if (isset($foto5) && $foto5 !=''){
    $srcFoto5 = $foto5;
}
if (isset($foto6) && $foto6 !=''){
    $srcFoto6 = $foto6;
}
if (isset($foto7) && $foto7 !=''){
    $srcFoto7 = $foto7;
}
if (isset($foto8) && $foto8 !=''){
    $srcFoto8 = $foto8;
}

?>
<style type="text/css">
    div.dataTables_wrapper { min-height: 300px; }
</style>

<h1 class="page-header">Backup Data</h1>
<script type="text/javascript" src="<?php echo base_url();?>js/crud.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/popup_lc.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/biodata_pemilik.js"></script>
 <h5><a href="<?php echo site_url('landclear');?>">Landclearing</a> / Biodata Pemilik</h5>
<div class="panel panel-default">
    <div class="panel-heading">
       <div class="row">
            <div class="col-md-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;">Biodata Pemilik</label>                        
<div class="form-group">
                             <div id="blok-key" class="col-md-2" <?php if (isset($flag) && $flag == '2'){echo trim("style='display:block;'");}else{echo trim("style='display:none;'");}?>>
                                <img style="height:24px" src="<?php echo base_url();?>img/key.png">
                            </div>
                        </div>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
            <form role="form" method="POST" class="form-submit" action="<?php echo site_url('landclear/biodata_insert'); ?>" name="backup" sync="-1">
                <input type="hidden" value="<?php echo $aksi;?>" name="action" id="action">
                <input type="hidden" id="urlProses" value="<?php echo site_url('landclear/biodata_insert');?>">     
                <input type="hidden" id="urlBatal" value="<?php echo site_url("landclear/update_flag_bio"); ?>">
                <input type="hidden" id="urlDeleteHeading" value="<?php echo site_url("landclear/delete_bio"); ?>">    
                <input type="hidden" id="urlCetak" value="<?php echo site_url("landclear/cetak_bio"); ?>">   
                <input type="hidden" id="selectedRow" value="">           
                <div class="row">
                    <div class="col-lg-6 col-md-12">
                        <div class="col-lg-5 col-md-6">
                            <label>PT / SITE</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control detail" id="input-site-id"  name="site-id" value="<?php if (isset($kode_pt)){echo trim($kode_pt);}?>" <?php echo $buttonDisabled;?>>
                                <span class="input-group-btn">
                                    <button id="btn-site" class="btn btn-default detail" type="button" url="<?php echo site_url("payroll/getSiteList"); ?>">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="col-lg-7 col-md-6">
                            <div class="form-group">
                                <label>&nbsp</label>
                                    <input class="form-control detail" readonly="readonly" id="input-site-name" style=" cursor:none !important;" value="<?php if (isset($nama_pt)){echo trim($nama_pt);}?>">
                            </div>
                        </div>              
                        <div class="col-lg-12 col-md-12">
                            <div class="form-group">
                                <label>No.KTP</label>
                                    <input class="form-control detail"  id="no_ktp" name="no_ktp" value="<?php if (isset($no_ktp)){echo trim($no_ktp);}?>" <?php echo $buttonDisabled;?>>
                            </div>   
                        </div>
                        <div class="col-lg-12 col-md-12">
                            <div class="form-group">
                                <label>Nama</label>
                                    <input class="form-control detail"  id="nama" name="nama" value="<?php if (isset($nama)){echo trim($nama);}?>" <?php echo $buttonDisabled;?>>
                            </div>   
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="form-group">
                                <label>Umur</label>
                                    <input class="form-control detail"  readonly='readonly' id="umur" name="umur" value="<?php if (isset($umur)){echo trim($umur);}?>" <?php echo $buttonDisabled;?>>
                            </div>   
                        </div>
                        <div class="col-lg-9 col-md-6">
                            <div class="form-group">
                                <label>Nama Ayah</label>
                                    <input class="form-control detail"  id="ayah" name="ayah" value="<?php if (isset($ayah)){echo trim($ayah);}?>" <?php echo $buttonDisabled;?>>
                            </div>   
                        </div>
                        <div class="col-lg-9 col-md-6">
                        	<div class="form-group">
                            	<label>Nama Ibu</label>
                                <input type="text" class="form-control detail" name="ibu" value="<?php if (isset($ibu)){echo trim($ibu);}?>" <?php echo $buttonDisabled;?> />
                            </div>
                        </div> 
                        <div class="col-lg-6 col-md-6">
                            <div class="form-group">
                                <label>Tempat Lahir</label>
                                    <input class="form-control detail"  id="tempat_lahir" name="tempat_lahir" value="<?php if (isset($tempat_lahir)){echo trim($tempat_lahir);}?>" <?php echo $buttonDisabled;?>>
                            </div>   
                        </div>
                        <div class="col-lg-6 col-md-6">
                            <div class="form-group">
                                <label>Tanggal Lahir</label>
                                    <input class="form-control detail date"  id="tgl_lahir" name="tgl_lahir" value="<?php if (isset($tgl_lahir)){echo trim($tgl_lahir);}?>" <?php echo $buttonDisabled;?>>
                            </div>   
                        </div>
                        <div class="col-lg-6 col-md-6">
                            <div class="form-group">
                                <label>Pekerjaan</label>
                                    <input class="form-control detail"  id="pekerjaan" name="pekerjaan" value="<?php if (isset($pekerjaan)){echo trim($pekerjaan);}?>" <?php echo $buttonDisabled;?>>
                            </div>   
                        </div>
                        <div class="col-lg-6 col-md-6">
                           <div class="form-inline pembungkus-lokasi" style="float:left;">
                                 <label>jenis Kelamin </label>
   
                                <?php if (isset($jk) &&  $jk == '2') {?>
                                <div class="form-group">
                                <label class="radio-inline">
                                    <input type="radio" name="jeniskelamin" class="detail" id="jeniskelamin1" value="1"  <?php echo $buttonDisabled;?>>laki - laki
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="jeniskelamin" class="detail" id="jeniskelamin2" value="2" checked <?php echo $buttonDisabled;?>>Perempuan
                                    </label>

                                </div>
                                <?php } else{ ?>
                                <div class="form-group">
                                <label class="radio-inline">
                                    <input type="radio" name="jeniskelamin" class="detail" id="jeniskelamin1" value="1"  checked <?php echo $buttonDisabled;?>>Laki Laki
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="jeniskelamin" class="detail" id="jeniskelamin2" value="2"  <?php echo $buttonDisabled;?> >perempuan
                                    </label>

                                </div>
                                <?php }?>                                   
                                  
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12">
                            <div class="form-group">
                                <label>Memo</label>
                                    <input class="form-control detail"  id="memo1" name="memo1" value="<?php if (isset($memo1)){echo trim($memo1);}?> " <?php echo $buttonDisabled;?>>
                            </div>   
                        </div>
                        <div class="col-lg-12 col-md-12">
                            <div class="form-group">
                                    <input class="form-control detail"  id="memo2" name="memo2" value="<?php if (isset($memo2)){echo trim($memo2);}?>" <?php echo $buttonDisabled;?>>
                            </div>   
                        </div>
                        <div class="col-lg-12 col-md-12">
                            <div class="form-group">
                                    <input class="form-control detail"  id="memo3" name="memo3" value="<?php if (isset($memo3)){echo trim($memo3);}?>" <?php echo $buttonDisabled;?>>
                            </div>   
                        </div>
                        <div class="col-lg-12 col-md-12">
                            <label>Status Kawin</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control detail" id="input-status-kawin"  name="status_kawin"  value="<?php if (isset($status_kawin)){echo trim($status_kawin);}?>" <?php echo $buttonDisabled;?>>
                                <span class="input-group-btn">
                                    <button id="btn-status-kawin" class="btn btn-default" type="button" >
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                         <div class="col-lg-12 col-md-12">
                            <div class="form-group">
                                <label>Alamat</label>
                                    <input class="form-control detail"  id="alamat1" name="alamat1" value="<?php if (isset($alamat1)){echo trim($alamat1);}?>" <?php echo $buttonDisabled;?>>
                            </div>   
                        </div>
                        <div class="col-lg-12 col-md-12">
                            <div class="form-group">
                                    <input class="form-control detail"  id="alamat2" name="alamat2" value="<?php if (isset($alamat2)){echo trim($alamat2);}?>" <?php echo $buttonDisabled;?>>
                            </div>   
                        </div>
                        <div class="col-lg-6 col-md-12">
                            <div class="form-group">
                                <label>Telepon</label>
                                    <input class="form-control detail"  id="telepon" name="telepon" value="<?php if (isset($telepon)){echo trim($telepon);}?>" <?php echo $buttonDisabled;?>>
                            </div>   
                        </div>
                        
                        <div class="col-lg-12 col-md-12">
                            <div class="form-group">
                                <label>Nama Bank </label>
                                    <input class="form-control detail"  id="nama_bank" name="nama_bank" value="<?php if (isset($nama_bank)){echo trim($nama_bank);}?>" <?php echo $buttonDisabled;?>>
                            </div>   
                        </div>
                        <div class="col-lg-12 col-md-12">
                            <div class="form-group">
                                <label>No Rekening </label>
                                    <input class="form-control detail"  id="norek" name="norek" value="<?php if (isset($norek)){echo trim($norek);}?>" <?php echo $buttonDisabled;?>>
                            </div>   
                        </div>
                        <div class="col-lg-12 col-md-12">
                            <div class="form-group">
                                <label>Atas Nama Bank </label>
                                    <input class="form-control detail"  id="an_bank" name="an_bank" value="<?php if (isset($an_bank)){echo trim($an_bank);}?>" <?php echo $buttonDisabled;?>>
                            </div>   
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12" id="img1">
                        <input type='file' id="imgInp" class="detail" name='imgInp' style="display:none;" queue="1" <?php echo $buttonDisabled;?>/>
                        <input type="hidden" name="imageBio1" id="imageBio1" value="<?php  if(isset($foto1)){ echo $foto1;}?>">
                        <input type="hidden" id="urlnoPic" value="<?php echo base_url();?>img/nopic.png">
                        <img id="blah1"  onclick="document.getElementById('imgInp').click();" src="<?php echo $srcFoto1;?>" width="400px" alt="your image" style="cursor:pointer;"/>
                    </div>
                    <div class="col-lg-6 col-md-12" id="img2">
                        <input type='file' id="imgInp2" class="detail" name='imgInp2' style="display:none;" queue="2" <?php echo $buttonDisabled;?>/>
                        <input type="hidden" name="imageBio2" id="imageBio2" value="<?php  if(isset($foto2)){ echo $foto2;}?>">
                        <input type="hidden" id="urlnoPic2" value="<?php echo base_url();?>img/nopic.png">
                        <img id="blah2"  onclick="document.getElementById('imgInp2').click();" src="<?php echo $srcFoto2;?>" width="400px" alt="your image" style="cursor:pointer;"/>
                    </div>
                    <div class="col-lg-6 col-md-12" id="img3">
                        <input type='file' id="imgInp3" class="detail" name='imgInp3' style="display:none;" queue="3" <?php echo $buttonDisabled;?>/>
                        <input type="hidden" name="imageBio3" id="imageBio3" value="<?php  if(isset($foto3)) {echo $foto3;}?>">
                        <input type="hidden" id="urlnoPic3" value="<?php echo base_url();?>img/nopic.png">
                        <img id="blah3"  onclick="document.getElementById('imgInp3').click();" src="<?php echo $srcFoto3;?>" width="400px" alt="your image" style="cursor:pointer;"/>
                    </div>
                    <div class="col-lg-6 col-md-12" id="img4">
                        <input type='file' id="imgInp4" class="detail" name='imgInp4' style="display:none;" queue="4" <?php echo $buttonDisabled;?>/>
                        <input type="hidden" name="imageBio4" id="imageBio4" value="<?php  if(isset($foto4) ){echo $foto4;}?>">
                        <input type="hidden" id="urlnoPic4" value="<?php echo base_url();?>img/nopic.png">
                        <img id="blah4" onclick="document.getElementById('imgInp4').click();" src="<?php echo $srcFoto4;?>" width="400px" alt="your image" style="cursor:pointer;"/>
                    </div>
                    <div class="col-lg-6 col-md-12" id="img5">
                        <input type='file' id="imgInp5" class="detail" name='imgInp5' style="display:none;" queue="5" <?php echo $buttonDisabled;?>/>
                        <input type="hidden" name="imageBio5" id="imageBio5" value="<?php  if(isset($foto5)){ echo $foto5;}?>">
                        <img id="blah5"  onclick="document.getElementById('imgInp5').click();" src="<?php echo $srcFoto5;?>" width="400px" alt="your image" style="cursor:pointer;"/>
                    </div>
                    <div class="col-lg-6 col-md-12" id="img6">
                        <input type='file' id="imgInp6" class="detail" name='imgInp6' style="display:none;" queue="6" <?php echo $buttonDisabled;?>/>
                        <input type="hidden" name="imageBio6" id="imageBio6" value="<?php  if(isset($foto6)){ echo $foto6;}?>">
                        <input type="hidden" id="urlnoPic6" value="<?php echo base_url();?>img/nopic.png">
                        <img id="blah6"  onclick="document.getElementById('imgInp6').click();" src="<?php echo $srcFoto6;?>" width="400px" alt="your image" style="cursor:pointer;"/>
                    </div>
                    <div class="col-lg-6 col-md-12" id="img7">
                        <input type='file' id="imgInp7" class="detail" name='imgInp7' style="display:none;" queue="7" <?php echo $buttonDisabled;?>/>
                        <input type="hidden" name="imageBio7" id="imageBio7" value="<?php  if(isset($foto7)){ echo $foto7;}?>">
                        <input type="hidden" id="urlnoPic7" value="<?php echo base_url();?>img/nopic.png">
                        <img id="blah7"  onclick="document.getElementById('imgInp7').click();" src="<?php echo $srcFoto7;?>" width="400px" alt="your image" style="cursor:pointer;"/>
                    </div>
                    <div class="col-lg-6 col-md-12" id="img8">
                        <input type='file' id="imgInp8" class="detail" name='imgInp8' style="display:none;" queue="8" <?php echo $buttonDisabled;?>/>
                        <input type="hidden" name="imageBio8" id="imageBio8" value="<?php  if(isset($foto8)){ echo $foto8;}?>">
                        <input type="hidden" id="urlnoPic8" value="<?php echo base_url();?>img/nopic.png">
                        <img id="blah8"  onclick="document.getElementById('imgInp8').click();" src="<?php echo $srcFoto8;?>" width="400px" alt="your image" style="cursor:pointer;"/>
                    </div>
                    <div class="col-lg-6 col-md-12" >&nbsp;
                    </div>
                    <div class="col-lg-6 col-md-12" >
                        <button id="foto1" type="button"  queue='1' class="btn btn-primary detail"  <?php echo $buttonDisabled;?>>1</button>
                        <button id="foto2" type="button"  queue='2' class="btn btn-primary detail"  <?php echo $buttonDisabled;?>>2</button>
                        <button id="foto3" type="button"  queue='3' class="btn btn-primary detail"  <?php echo $buttonDisabled;?>>3</button>
                        <button id="foto4" type="button"  queue='4' class="btn btn-primary detail"  <?php echo $buttonDisabled;?>>4</button>
                        <button id="foto5" type="button"  queue='5' class="btn btn-primary detail"  <?php echo $buttonDisabled;?>>KTP</button>
                        <button id="foto6" type="button"  queue='6'class="btn btn-primary detail"   <?php echo $buttonDisabled;?>>KK</button>
                        <button id="foto7" type="button"  queue='7' class="btn btn-primary detail"  <?php echo $buttonDisabled;?>>Akta Nikah</button>
                        <button id="foto8" type="button"  queue='8' class="btn btn-primary detail"  <?php echo $buttonDisabled;?>>Peta</button>
                    </div>
                </div>
                <div class="row"><div class="col-md-12" id="msg" style="color:green;"></div></div>
                <div class="row">&nbsp;</div>
                 <div class="row">
                <div class="col-lg-10 col-md-10">

                   
                    <a id='cetak-action' href="#" style="color:white;" title="Cetak ke layar data biodata">
                        <button type="button"  class="btn btn-primary btn-sm" >
                            <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                        </button>
                    </a>
                    
                    <a href="<?php echo site_url('landclear/form_biodata_pemilik');?>" title="Tambah Baru" id="btn-new"  class="btn btn-primary btn-sm">
                    <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                </a>
                <button id="btn-delete" title="Hapus" redirect="<?php echo site_url('landclear/form_biodata_pemilik');?>" name="no_ktp##null" type="button" class="btn btn-danger btn-sm detail" <?php echo $buttonDisabled;?> >
                        <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                    </button>
                    <!--<button id="reset" type="reset" class="btn btn-danger" style="width:100px; margin-left:50%;">&nbsp;Reset </button>-->
                    <button title="Simpan" id="btnSimpans" type="button" class="btn btn-primary btn-sm detail"  <?php echo $buttonDisabled;?>  act="no_ktp">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-lg-2 col-md-2">
                    <button id="btnBatal" name="urlBatal#no_ktp" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;">Batal Simpan</button>
                </div>
                </div>

               
                
            </form>         
    </div>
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
