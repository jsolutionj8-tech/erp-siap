 <?php
 $now = date('d/m/Y'); 
 $i=1;
 ?>
<style type="text/css">
    div.dataTables_wrapper { min-height: 300px; }
</style>
<script type="text/javascript" src="<?php echo base_url();?>js/sm.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/popup_lc.js"></script>
<h1 class="page-header">Standar Marihat</h1>
<h5><a href="<?php echo site_url('accounting');?>">Pembebasan Lahan</a> / Standar Marihat</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Standar Marihat</label>
                        <div class="form-group">
                            <!-- <div id="blok-key" class="col-sm-2 col-md-2 col-lg-2 col-xs-2" style="display:none;">
                                <img style="height:24px" src="<?php echo base_url();?>img/key.png">
                            </div> -->
                        </div>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
            <form role="form" target="_blank" method="POST"  class="form-submit" action="<?php echo site_url('landclear/marihat_proses');?>" sync="-1">
                  <input type="hidden" id="urlData" value="<?php echo site_url('landclear/get_standar_marihat');?>">   
                  <input type="hidden" id="urlCetak" value="<?php echo site_url('landclear/cetak_standar_marihat');?>">      
                  <div class="row">
                    <div class="col-lg-2 col-md-6">
                            <label>PT / SITE</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control " id="input-site-id"  name="site-id" value="<?php if (isset($kode_pt)){echo trim($kode_pt);}?>" >
                                <span class="input-group-btn">
                                    <button id="btn-site" class="btn btn-default " type="button" url="<?php echo site_url("payroll/getSiteList"); ?>">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                            <div class="form-group">
                                <label>&nbsp</label>
                                    <input class="form-control " readonly="readonly" id="input-site-name" style=" cursor:none !important;" value="<?php if (isset($nama_pt)){echo trim($nama_pt);}?>">
                            </div>
                        </div>  
                    <div class="col-xs-7 col-sm-6 col-md-4 col-lg-1">
                        <div class="form-group">
                            <label>Pokok</label>
                                <input class="form-control site"  id="sph" style=" cursor:pointer !important; background-color:white !important;" name="sph_head" ></td>
                        </div>
                    </div>
                    <div class="col-xs-7 col-sm-6 col-md-4 col-lg-2"><br>
                        <div class="form-group">
                           <button id="proses_sph" type="button" class="btn btn-primary btn-md">Proses</button>
                        </div>
                    </div>
                </div>
                <div class="row">&nbsp;</div>

                <div class="row">
                    <div class="col-xs-12">
                           <div class="backdrop2"></div><div class="modals2"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
                             <table id="fixed-table" class="table table-striped table-bordered table-hover" style="margin-bottom:-5px;">
                                <thead class="header">
                                    <tr>
                                        <th rowspan='2'>Thn</th>
                                        <th rowspan='2'>Awal</th>
                                        <th rowspan='2'>Akhir</th>
                                        <th colspan='3'>Ton/Ha</th>
                                        <th colspan='9'>Ton/Pokok</th>
                                        <th rowspan='2'>SPH</th>                                     
                                    </tr>
                                    <tr>
                                        <th>S1</th>
                                        <th>S2</th>
                                        <th>S3</th>
                                        <th>P1</th>
                                        <th>RBT1</th>
                                        <th>RJT1</th>
                                        <th>P2</th>
                                        <th>RBT2</th>
                                        <th>RJT2</th>
                                        <th>P3</th>
                                        <th>RBT3</th>
                                        <th>RjT3</th>
                                    </tr>
                                </thead>
                                <tbody id="body1-mandor-sel-id">
                                    <tr id="1">
                                        <td><input class="form-control" name="tahun[]" id="input-tahun0" readonly='readonly' style='width:50px' ></td>
                                        <td><input class="form-control" name="awal[]" id="input-awal0" readonly='readonly' style='width:50px' ></td>
                                        <td><input class="form-control" name="akhir[]" id="input-akhir0" readonly='readonly' style='width:50px' ></td>
                                        <td><input class="form-control" name="s1[]" id="input-s10" readonly='readonly' style='width:100px' ></td>
                                        <td><input class="form-control" name="s2[]" id="input-s20" readonly='readonly' style='width:100px' ></td>
                                        <td><input class="form-control" name="s3[]" id="input-s30" readonly='readonly' style='width:100px' ></td>
                                        <td><input class="form-control" name="p1[]" id="input-p10" readonly='readonly' style='width:100px' ></td>
                                        <td><input class="form-control" name="rbt1[]" id="input-rbt10" readonly='readonly' style='width:100px' ></td>
                                        <td><input class="form-control" name="rjt1[]" id="input-rjt10" readonly='readonly' style='width:100px' ></td>
                                        <td><input class="form-control" name="p2[]" id="input-p20" readonly='readonly' style='width:100px' ></td>
                                        <td><input class="form-control" name="rbt2[]" id="input-rbt20" readonly='readonly' style='width:100px' ></td>
                                        <td><input class="form-control" name="rjt2[]" id="input-rjt20" readonly='readonly' style='width:100px' ></td>
                                        <td><input class="form-control" name="p3[]" id="input-p30" readonly='readonly' style='width:100px' ></td>
                                        <td><input class="form-control" name="rbt3[]" id="input-rbt30" readonly='readonly' style='width:100px' ></td>
                                        <td><input class="form-control" name="rjt3[]" id="input-rjt30" readonly='readonly' style='width:100px' ></td>
                                        <td><input class="form-control" name="sph[]" id="input-sph0" readonly='readonly' style='width:100px' ></td>
                                    </tr>
                                </tbody>
                        </table>
                    </div>
                </div>
                <div class="row">&nbsp;</div>
                    <div class="col-md-12">
                       <p id="jml">Jumlah Baris :1</p>                  
                </div>
                <div class="row">&nbsp;</div>
                <div class="row">
                    <div class="col-lg-1">

                        <button type="button" name='aksi' id="cetak_action" value='1' title="Cetak Standar Marihat" class="btn btn-primary btn-sm" >
                            <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                        </button>   
                    </div>
                    <div class="col-lg-3" style="text-align:right;">                        
                        <button type="button" id='tambah_marihatDari' name='aksi'  style="display:inline"class="btn btn-primary btn-sm" >
                            Tambahkan Potensi / Marihat dari 
                        </button> :
                    </div>

                    <div class="col-lg-2">
                         <div class="input-group custom-search-form">
                                <input class="form-control detail" id="input-site-id2"   name="site-id2" value="<?php if (isset($kode_pt)){echo trim($kode_pt);}?>" >
                                <span class="input-group-btn">
                                    <button id="btn-site2" class="btn btn-default detail" type="button" url="<?php echo site_url("payroll/getSiteList"); ?>">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>           
                       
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
                    <input type="hidden" id="tmp-no-lokasi">
                    <table  class="table table-hover" id="global-sel-id">
                        <tbody>
                            <?php 
                            foreach($site as $st){
                                if ($st->option_level == 0 || $st->option_level == 1 || $st->option_level == 2){
                                    echo '<tr style="background-color:#dff0d8; cursor:not-allowed;">';
                                }else{
                                    echo '<tr id="'.$st->kode_pt.'" attrname="'.$st->nama_pt.'" class="'.$st->no_lokasi.'">';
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
