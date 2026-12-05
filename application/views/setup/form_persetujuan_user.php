<?php 
    $disabled="";
    if (isset($h_flag) && $h_flag == '2'){
        $disabled = "disabled";
    }
    $now = date('d/m/Y'); 

    if(isset($hak_akses_modul)){
        $akses_modul=array();
        
        foreach ($hak_akses_modul as $row) {
            array_push($akses_modul, $row->inisial_modul);
            $status_modul[trim($row->inisial_modul)]= $row->status;
        }    
    }


    if(isset($hak_akses_pt)){
        $akses_pt=array();
        foreach ($hak_akses_pt as $row) {
            array_push($akses_pt, $row->pt_akses);
            $status_pt[trim($row->pt_akses)]= $row->status;
        }    
    }
    

?>
<!-- THIS PAGE PLUGINS -->    
<script type="text/javascript" src="<?php echo base_url();?>js/template/plugins.js"></script> 
<script type="text/javascript" src="<?php echo base_url();?>js/smartwizard/jquery.smartWizard-2.0.min.js"></script>   
<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script src="<?php echo base_url();?>js/main/global_component.js"></script>
<script src="<?php echo base_url();?>js/main/global_proses.js"></script>     
<!-- END PAGE PLUGINS -->

<script>
    function validateForm() {
            var kode_pt = $("#kode_pt").val();
            var noreg = $("#noreg").val();
            var kode_npk1 = $("#kode_npk1").val();
            var kode_npk2 = $("#kode_npk2").val();
            if (kode_pt == "") {
                jAlert("Kode PT harus diisi",'warning');
                return false;
            }
            if (noreg == "") {
                jAlert("No. Register harus diisi",'warning');
                return false;
            }
            if (kode_npk1 == "") {
                jAlert("Pemohon PT harus diisi",'warning');
                return false;
            }
            if (kode_npk2 == "") {
                jAlert("Atasan PT harus diisi",'warning');
                return false;
            }
        }
    $(document).ready(function() {   


        loadDelimiter();
        $(document).on('click', '#global-sel-id tr' ,function() {
            var row = $(this).find('td').map(function() {
               return $(this).text();
            }).get();

            var modal = $('#global-sel-id').attr('modal');

                    
            if (modal == 'site_list') {
                if (typeof row[0] !== "undefined" && row[1] != "") {
                    if (typeof check_detail !== 'undefined' && $.isFunction(check_detail)) {
                        var result = check_detail();
                        if (result == false) {
                            return false;
                        };
                    }


                    $('#kode_pt').val($.trim(row[0]));
                    get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]));
                    $('#no_lokasi').val($.trim(row[2]));
                    $('#global-modal').modal('hide');
                }
            }else if (modal.indexOf('list_npk') >= 0) {
                if (typeof row[0] !== "undefined") {
                    var index = modal.replace('list_npk','');
                    $('#kode_npk'+index).val($.trim(row[0]));
                    $('#nama_npk'+index).val($.trim(row[1]));
                    $('#global-modal').modal('hide');
                }
            }
        });
   
        $(".stepContainer").css("height","100%");
        $(".to-top").hide();

        // cek administrator
        $('#is_admin').click(function(event) {  //on click 
            if(this.checked) { // check select status
                $("input[id^='is_']").prop('checked', true);
                $("input[id^='all_']").prop('checked', true);
                $("input[class^='is_']").val("t");
            }else{
                $("input[id^='is_']").prop('checked', false);
                $("input[id^='all_']").prop('checked', false);
                $("input[class^='is_']").val("f");
            }
        });
        // all per moduul
        $(document).on('click',"input[id^='all']" ,function() {
            var id = $(this).attr("id");
            var inisial = id.split("_");

            if(this.checked) {              
                $("input[id^='is_"+inisial[1]+"']").prop('checked', true);
                $("input[class^='is_"+inisial[1]+"']").val("t");
            }else{
                $("input[id^='is_"+inisial[1]+"']").prop('checked', false);        
                $("input[class^='is_"+inisial[1]+"']").val("f");
            }
        });

        //define when click checkbox
        $(document).on('click','input[type="checkbox"]' ,function() {
         
            var id = $(this).attr("id");
            if(this.checked) {                 
                $("."+id).val('t');
            }else{                
                $("."+id).val('f');
            }
        });

        $("#btn-proses").click(function() {
        var kode_pt = $('#kode_pt').val();
        if (typeof kode_pt === "undefined" || kode_pt.length == 0) {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        }else{
            var url = '<?php echo site_url("setup/get_last_pengajuan_user"); ?>';
            var param = $.param({ 'kode_pt' : kode_pt });
            $.ajax({ // ajax call starts
                type: 'POST',
                url: url, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: param,
                success: function(data) // Variable data contains the data we get from serverside
                {   
                    
                    var n = data.data.length;
                    var zero = new Padder(3);
                    var no_akhir = "1";
                    if (n != 0) {
                        $.each(data.data, function(i,row){
                            no_akhir = parseInt(row.no_akhir)+1;
                        });
                    }else{
                        no_akhir = 1;
                    }

                    var zero2 = new Padder(2);
                    var user = zero2.pad($('#user').val());
                    var month = $('#month').val();
                    var year = $('#year').val();
                    var full_kode = 'FPU.'+zero.pad(no_akhir)+'.1/'+kode_pt+'/'+month+'-'+year+'.1-'+user;
                    $('#noreg').val(full_kode);
                    $('#btn-proses').prop('disabled',true);
                }
            });    
        }
    });

         
    });    
</script>
<style>
    .dropdown-menu{
        width: 400px;
    }
</style>

<!-- START BREADCRUMB -->
<ul class="breadcrumb">
    <li><a href="<?php echo site_url('utility'); ?>">Home</a></li>
    <li><a href="<?php echo site_url('setup/persetujuan_user'); ?>">Persetujuan User</a></li>
    <li class="active">Formulir Persetujuan User</li>       
                    
</ul>
<!-- END BREADCRUMB -->    

<!-- PAGE CONTENT WRAPPER -->
<div class="page-content-wrap">
    <?php if (isset($this->session->userdata['warning_message'])) { ?>
            <div class="alert alert-danger">
                <?php 
                    echo $this->session->userdata['warning_message']; 
                    $this->session->unset_userdata('warning_message');
                ?>
            </div>
        <?php } ?>
        <div class="panel-heading">
    <div class="row">
        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
            <div class="form-inline">
                <center>
                    <label style="font-size:24px;">
                        Formulir Persetujuan User
                    </label>                                    
                </center>
            </div>
        </div>
    </div>
</div>
    <div class="row" style="background:#f5f5f5 url('../img/bg.png') left top repeat">
             <div class="col-md-12">
            
            <!-- START WIZARD WITH SUBMIT BUTTON -->
            <div class="block">
                <h4>Formulir Informasi Pengguna</h4>                        
                <form action="<?php  echo site_url('setup/insert_persetujuan_user'); ?>" role="form" class="form-horizontal" method="POST" onsubmit="return validateForm()">
                <input id="user" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
                <input id="month" style="display:none;" value="<?php echo date("m"); ?>">
                <input id="year" style="display:none;" value="<?php echo  date("Y"); ?>">
                <div class="wizard show-submit">                                
                    <ul>
                        <li>
                            <a href="#step-5">
                                <span class="stepNumber">1</span>
                                <span class="stepDesc">User<br /><small>Personal data</small></span>
                            </a>
                        </li>
                        <li>
                            <a href="#step-6">
                                <span class="stepNumber">2</span>
                                <span class="stepDesc">Akses Grup<br /><small>Information</small></span>
                            </a>
                        </li>
                        <li>
                            <a href="#step-7">
                                <span class="stepNumber">3</span>
                                <span class="stepDesc">Akses PT<br/><small>Information</small></span>
                            </a>
                        </li>                                      
                    </ul>
                    <div id="step-5">   
                        <div class="form-group">
                            <label class="col-md-2">Kode PT</label>        
                                <div class="col-md-2">
                                    <input class="form-control" id="kode_pt" required name="kode_pt" readonly="readonly" value="<?php if(isset($kode_pt)){ echo $kode_pt; } ?>">
                
                                </div>
                                <div class="col-md-8">
                                    <input class="n_need form-control" readonly="readonly" id="nama_pt" placeholder="Nama PT" value="<?php if(isset($nama_pt)){ echo $nama_pt; } ?>">
                                </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-2 ">No Register</label>
                            <label class="col-md-2 "><input class="form-control" id="noreg" required='required' name="noreg" value="<?php if(isset($noreg)){ echo $noreg; }?>" readonly="readonly"></label>
                            <label class="col-md-2 "></label>
                         </div>
                         <div class="form-group">
                            <label class="col-md-2">Tanggal</label> 
                            <label class="col-md-2"><input readonly class="form-control right date" id="tgl_register" name="tgl_register" value="<?php if(isset($tgl_register)){ echo $tgl_register; }else{ echo $now;}?>" </label> 
                        </div>
                        <div class="form-group">
                            <label class="col-md-2 ">Nama Pemohon</label>
                            <div class="col-md-2">
                                <input <?php echo $disabled; ?> readonly="readonly" required class="form-control" id="kode_npk1" name="kode_npk1" value="<?php if(isset($pemohon)){ echo $pemohon; } ?>">
                            </div>
                            <label class="col-md-8 "><input class="form-control" id="nama_npk1" name="nama_npk1" value="<?php if(isset($nama_pemohon)){ echo $nama_pemohon; }?>" placeholder="Nama" readonly="readonly"></label>
                        </div>
                        <div class="form-group">
                            <label class="col-md-2 ">Nama Atasan</label>
                            <div class="col-md-2">
                            <input <?php echo $disabled; ?> readonly="readonly" required class="form-control" id="kode_npk2" name="kode_npk2"  value="<?php if(isset($atasan)){ echo $atasan; } ?>">
                                    
                            </div>
                            <label class="col-md-8 "><input class="form-control" id="nama_npk2" name="nama_npk2" value="<?php if(isset($nama_atasan)){ echo $nama_atasan; }?>" placeholder="Nama Atasan" readonly="readonly"></label>
                        </div>   
                        <div class="form-group">
                            <label class="col-md-2 ">Status</label>
                            <div class="col-md-2">
                                <select class="form-control" id="status" name='status'>
                                    <option value="1"></option>
                                    <option value='2' selected>Approve</option>
                                    <option value='3'>Not Approved</option>
                                    
                                  </select>
                                                                
                            </div>
                            <label class="col-md-8 "></label>
                        </div>                                     

                    </div>
                    <div id="step-6">
                        <!-- PAGE CONTENT WRAPPER -->
                        <div class="page-content-wrap">                        
                            <div class="row">       
                                <div class="col-md-4">
                                    <!-- START CONTEXTUAL CLASSES TABLE SAMPLE -->
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h3 class="panel-title">Payroll</h3>
                                        </div>
                                        <div class="panel-body">
                                            <p>Tersedia 4 akses ke modul: <code>Setup (STP), Transaksi (TRN), Report (RPT), Utility (UTL)</code>.</p>
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th><input type="checkbox" id="all_pay" name="check_list[]" ></th>
                                                        <th>Hak Akses</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php 

                                                    foreach ($modul as $payroll) {  
                                                        if (trim($payroll->nama_modul) == 'payroll') { 
                                                            // if (in_array(trim($payroll->inisial), $akses_modul)){
                                                            //     $display = "";
                                                            // }else{
                                                            //     $display = "style='display:none'";
                                                            // }

                                                                if($payroll->jenis_modul == '1'){
                                                                    $class='success';
                                                                    $sub_modul='<b><span style="color:blue">[STP]</span></b>';
                                                                }else if($payroll->jenis_modul == '2'){
                                                                    $sub_modul='<b><span style="color:green">[TRN]</span></b>';
                                                                    $class='info';
                                                                }else if($payroll->jenis_modul == '3'){
                                                                    $sub_modul='<b><span style="color:orange">[RPT]</span></b>';
                                                                    $class='warning';
                                                                }else if($payroll->jenis_modul == '4'){
                                                                    $sub_modul='<b><span style="color:red">[UTL]</span></b>';
                                                                    $class='danger';
                                                                }

                                                                if (in_array(trim($payroll->inisial), $akses_modul)){
                                                                ?>
                                                                <tr class="<?php echo $class; ?>">
                                                                    <td><input type="checkbox" id="<?php echo trim($payroll->inisial);?>" <?php if (isset($hak_akses_modul)){ if ($status_modul[trim($payroll->inisial)] == 't'){echo "checked";}}?> ></td>
                                                                    <td><?php echo $sub_modul." ". $payroll->nama;?><input type="hidden" class="<?php echo trim($payroll->inisial);?>"  name="<?php echo trim($payroll->inisial);?>" value="<?php if (isset($hak_akses_modul)){ if ($status_modul[trim($payroll->inisial)] == 't'){echo "t";}else{echo 'f';}}?>"></td>
                                                                </tr>
                                                        
                                                               <?php  
                                                           }

                                                        }
                                                    }
                                                    ?>
                                                    
                                                </tbody>
                                            </table>                                 
                                        </div>
                                    </div>

                                     <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h3 class="panel-title">Pabrik</h3>
                                        </div>
                                        <div class="panel-body">
                                            <p>Tersedia 4 akses ke modul: <code>Setup (STP), Transaksi (TRN), Report (RPT)</code>.</p>
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th><input type="checkbox" id="all_pbr" name="check_list[]" ></th>
                                                        <th>Hak Akses</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php 
                                                    foreach ($modul as $pabrik) {  
                                                        if (trim($pabrik->nama_modul) == 'pabrik') { 
                                                            // if (in_array(trim($pabrik->inisial), $akses_modul)){
                                                            //     $display = "";
                                                            // }else{
                                                            //     $display = "style='display:none'";
                                                            // }
                                                                if($pabrik->jenis_modul == '1'){
                                                                    $class='success';
                                                                    $sub_modul='<b><span style="color:blue">[STP]</span></b>';
                                                                }else if($pabrik->jenis_modul == '2'){
                                                                    $sub_modul='<b><span style="color:green">[TRN]</span></b>';
                                                                    $class='info';
                                                                }else if($pabrik->jenis_modul == '3'){
                                                                    $sub_modul='<b><span style="color:orange">[RPT]</span></b>';
                                                                    $class='warning';
                                                                }else if($pabrik->jenis_modul == '4'){
                                                                    $sub_modul='<b><span style="color:red">[UTL]</span></b>';
                                                                    $class='danger';
                                                                }

                                                                if (in_array(trim($pabrik->inisial), $akses_modul)){
                                                                ?>

                                                               <tr  class="<?php echo $class; ?>">
                                                                    <td><input type="checkbox" id="<?php echo trim($pabrik->inisial);?>" <?php if (isset($hak_akses_modul)){ if ($status_modul[trim($pabrik->inisial)] == 't'){echo "checked";}}?> ></td>
                                                                    <td><?php echo $sub_modul." ". $pabrik->nama;?><input type="hidden" class="<?php echo trim($pabrik->inisial);?>"  name="<?php echo trim($pabrik->inisial);?>" value="<?php if (isset($hak_akses_modul)){ if ($status_modul[trim($pabrik->inisial)] == 't'){echo "t";}else{echo 'f';}}?>"></td>
                                                                </tr>
                                                                
                                                       <?php } }
                                                            
                                                    }
                                                    ?>
                                                    
                                                </tbody>
                                            </table>                                 
                                        </div>
                                    </div>
                                </div>                          
                                <div class="col-md-4">
                                    <!-- START CONTEXTUAL CLASSES TABLE SAMPLE -->
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h3 class="panel-title">Inventory</h3>
                                        </div>
                                        <div class="panel-body">
                                            <p>Tersedia 4 akses ke modul: <code>Setup (STP), Transaksi (TRN), Report (RPT), Utility (UTL)</code>.</p>
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th><input type="checkbox" id="all_inv" name="check_list[]" ></th>
                                                        <th>Hak Akses</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php 
                                                    foreach ($modul as $inventory) {  
                                                        if (trim($inventory->nama_modul) == 'inventory') { 
                                                            // if (in_array(trim($inventory->inisial), $akses_modul)){
                                                            //     $display = "";
                                                            // }else{
                                                            //     $display = "style='display:none'";
                                                            // }
                                                                if($inventory->jenis_modul == '1'){
                                                                    $class='success';
                                                                    $sub_modul='<b><span style="color:blue">[STP]</span></b>';
                                                                }else if($inventory->jenis_modul == '2'){
                                                                    $sub_modul='<b><span style="color:green">[TRN]</span></b>';
                                                                    $class='info';
                                                                }else if($inventory->jenis_modul == '3'){
                                                                    $sub_modul='<b><span style="color:orange">[RPT]</span></b>';
                                                                    $class='warning';
                                                                }else if($inventory->jenis_modul == '4'){
                                                                    $sub_modul='<b><span style="color:red">[UTL]</span></b>';
                                                                    $class='danger';
                                                                }

                                                                if (in_array(trim($inventory->inisial), $akses_modul)){
                                                                ?>
                                                               <tr  class="<?php echo $class; ?>">
                                                                    <td><input type="checkbox" id="<?php echo trim($inventory->inisial);?>" <?php if (isset($hak_akses_modul)){ if ($status_modul[trim($inventory->inisial)] == 't'){echo "checked";}}?> ></td>
                                                                    <td><?php echo $sub_modul." ". $inventory->nama;?><input type="hidden" class="<?php echo trim($inventory->inisial);?>"  name="<?php echo trim($inventory->inisial);?>" value="<?php if (isset($hak_akses_modul)){ if ($status_modul[trim($inventory->inisial)] == 't'){echo "t";}else{echo 'f';}}?>"></td>
                                                                </tr>
                                                        
                                                           <?php  }
                                                       }
                                                    }
                                                    ?>
                                                    
                                                </tbody>
                                            </table>                                 
                                        </div>
                                    </div>

                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h3 class="panel-title">Accounting</h3>
                                        </div>
                                        <div class="panel-body">
                                            <p>Tersedia 4 akses ke modul: <code>Setup (STP), Transaksi (TRN), Report (RPT), Utility (UTL)</code>.</p>
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th><input type="checkbox" id="all_act" name="check_list[]" ></th>
                                                        <th>Hak Akses</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php 
                                                    foreach ($modul as $accounting) {  
                                                        if (trim($accounting->nama_modul) == 'accounting') { 
                                                             if (in_array(trim($accounting->inisial), $akses_modul)){
                                                            //     $display = "";
                                                            // }else{
                                                            //     $display = "style='display:none'";
                                                            // }
                                                                if($accounting->jenis_modul == '1'){
                                                                    $class='success';
                                                                    $sub_modul='<b><span style="color:blue">[STP]</span></b>';
                                                                }else if($accounting->jenis_modul == '2'){
                                                                    $sub_modul='<b><span style="color:green">[TRN]</span></b>';
                                                                    $class='info';
                                                                }else if($accounting->jenis_modul == '3'){
                                                                    $sub_modul='<b><span style="color:orange">[RPT]</span></b>';
                                                                    $class='warning';
                                                                }else if($accounting->jenis_modul == '4'){
                                                                    $sub_modul='<b><span style="color:red">[UTL]</span></b>';
                                                                    $class='danger';
                                                                }

                                                               
                                                                ?>
                                                                <tr  class="<?php echo $class; ?>">
                                                                    <td><input type="checkbox" id="<?php echo trim($accounting->inisial);?>" <?php if (isset($hak_akses_modul)){ if ($status_modul[trim($accounting->inisial)] == 't'){echo "checked";}}?> ></td>
                                                                    <td><?php echo $sub_modul." ". $accounting->nama;?><input type="hidden" class="<?php echo trim($accounting->inisial);?>"  name="<?php echo trim($accounting->inisial);?>" value="<?php if ($status_modul[trim($accounting->inisial)] == 't'){echo "t";}else{echo 'f';}?>"></td>
                                                                </tr>
                                                        
                                                           <?php  }
                                                       }
                                                    }
                                                    ?>
                                                    
                                                </tbody>
                                            </table>                                 
                                        </div>
                                    </div>
                                    <!-- END CONTEXTUAL CLASSES TABLE SAMPLE -->

                                    

                                </div>
                               
                                <div class="col-md-4">
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h3 class="panel-title">Sales</h3>
                                        </div>
                                        <div class="panel-body">
                                            <p>Tersedia 3 akses ke modul: <code>Setup (STP), Transaksi (TRN), Report (RPT)</code>.</p>
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th><input type="checkbox" id="all_sal" name="check_list[]" ></th>
                                                        <th>Hak Akses</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php 
                                                    foreach ($modul as $sales) {  
                                                        if (trim($sales->nama_modul) == 'sales') { 
                                                            if (in_array(trim($sales->inisial), $akses_modul)){
                                                            //     $display = "";
                                                            // }else{
                                                            //     $display = "style='display:none'";
                                                            // }
                                                                if($sales->jenis_modul == '1'){
                                                                    $class='success';
                                                                    $sub_modul='<b><span style="color:blue">[STP]</span></b>';
                                                                }else if($sales->jenis_modul == '2'){
                                                                    $sub_modul='<b><span style="color:green">[TRN]</span></b>';
                                                                    $class='info';
                                                                }else if($sales->jenis_modul == '3'){
                                                                    $sub_modul='<b><span style="color:orange">[RPT]</span></b>';
                                                                    $class='warning';
                                                                }else if($sales->jenis_modul == '4'){
                                                                    $sub_modul='<b><span style="color:red">[UTL]</span></b>';
                                                                    $class='danger';
                                                                }
                                                                ?>
                                                                <tr  class="<?php echo $class; ?>">
                                                                    <td><input type="checkbox" id="<?php echo trim($sales->inisial);?>" <?php if (isset($hak_akses_modul)){ if ($status_modul[trim($sales->inisial)] == 't'){echo "checked";}}?> ></td>
                                                                    <td><?php echo $sub_modul." ". $sales->nama;?><input type="hidden" class="<?php echo trim($sales->inisial);?>"  name="<?php echo trim($sales->inisial);?>" value="<?php if (isset($hak_akses_modul)){ if ($status_modul[trim($sales->inisial)] == 't'){echo "t";}else{echo 'f';}}?>"></td>
                                                                </tr>
                                                           <?php 
                                                           } 
                                                       }
                                                    }
                                                    ?>
                                                    
                                                </tbody>
                                            </table>                                 
                                        </div>
                                    </div>

                                   
                                    <!-- END CONTEXTUAL CLASSES TABLE SAMPLE -->
                                </div>

                                <div class="col-md-4">
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h3 class="panel-title">SPK & BAHP</h3>
                                        </div>
                                        <div class="panel-body">
                                            <p>Tersedia 4 akses ke modul: <code>Setup (STP), Transaksi (TRN), Report (RPT), Utility (UTL)</code>.</p>
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th><input type="checkbox" id="all_spk" name="check_list[]" ></th>
                                                        <th>Hak Akses</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php 
                                                    foreach ($modul as $spk) {  
                                                        if (trim($spk->nama_modul) == 'spk') { 
                                                            if (in_array(trim($spk->inisial), $akses_modul)){
                                                            //     $display = "";
                                                            // }else{
                                                            //     $display = "style='display:none'";
                                                            // }
                                                                if($spk->jenis_modul == '1'){
                                                                    $class='success';
                                                                    $sub_modul='<b><span style="color:blue">[STP]</span></b>';
                                                                }else if($spk->jenis_modul == '2'){
                                                                    $sub_modul='<b><span style="color:green">[TRN]</span></b>';
                                                                    $class='info';
                                                                }else if($spk->jenis_modul == '3'){
                                                                    $sub_modul='<b><span style="color:orange">[RPT]</span></b>';
                                                                    $class='warning';
                                                                }else if($spk->jenis_modul == '4'){
                                                                    $sub_modul='<b><span style="color:red">[UTL]</span></b>';
                                                                    $class='danger';
                                                                }
                                                                ?>
                                                                <tr  class="<?php echo $class; ?>">
                                                                    <td><input type="checkbox" id="<?php echo trim($spk->inisial);?>" <?php if (isset($hak_akses_modul)){ if ($status_modul[trim($spk->inisial)] == 't'){echo "checked";}}?> ></td>
                                                                    <td><?php echo $sub_modul." ". $spk->nama;?><input type="hidden" class="<?php echo trim($spk->inisial);?>"  name="<?php echo trim($spk->inisial);?>" value="<?php if (isset($hak_akses_modul)){ if ($status_modul[trim($spk->inisial)] == 't'){echo "t";}else{echo 'f';}}?>"></td>
                                                                </tr>
                                                            
                                                           <?php  
                                                       }
                                                        }
                                                    }
                                                    ?>
                                                    
                                                </tbody>
                                            </table>                                 
                                        </div>
                                    </div>
                                    <!-- END CONTEXTUAL CLASSES TABLE SAMPLE -->
                                </div>
                                <div class="col-md-4">
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h3 class="panel-title">Pembebasan Lahan</h3>
                                        </div>
                                        <div class="panel-body">
                                            <p>Tersedia 3 akses ke modul: <code>Setup (STP), Transaksi (TRN), Report (RPT)</code>.</p>
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th><input type="checkbox" id="all_grl" name="check_list[]" ></th>
                                                        <th>Hak Akses</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php 
                                                    foreach ($modul as $grl) {  
                                                        if (trim($grl->nama_modul) == 'grl') { 
                                                            if (in_array(trim($grl->inisial), $akses_modul)){
                                                            //     $display = "";
                                                            // }else{
                                                            //     $display = "style='display:none'";
                                                            // }
                                                                if($grl->jenis_modul == '1'){
                                                                    $class='success';
                                                                    $sub_modul='<b><span style="color:blue">[STP]</span></b>';
                                                                }else if($grl->jenis_modul == '2'){
                                                                    $sub_modul='<b><span style="color:green">[TRN]</span></b>';
                                                                    $class='info';
                                                                }else if($grl->jenis_modul == '3'){
                                                                    $sub_modul='<b><span style="color:orange">[RPT]</span></b>';
                                                                    $class='warning';
                                                                }else if($grl->jenis_modul == '4'){
                                                                    $sub_modul='<b><span style="color:red">[UTL]</span></b>';
                                                                    $class='danger';
                                                                }
                                                                ?>
                                                                <tr  class="<?php echo $class; ?>">
                                                                    <td><input type="checkbox" id="<?php echo trim($grl->inisial);?>" <?php if (isset($hak_akses_modul)){ if ($status_modul[trim($grl->inisial)] == 't'){echo "checked";}}?> ></td>
                                                                    <td><?php echo $sub_modul." ". $grl->nama;?><input type="hidden" class="<?php echo trim($grl->inisial);?>"  name="<?php echo trim($grl->inisial);?>" value="<?php if (isset($hak_akses_modul)){ if ($status_modul[trim($grl->inisial)] == 't'){echo "t";}else{echo 'f';}}?>"></td>
                                                                </tr>
                                                        
                                                           <?php  
                                                            }
                                                        }
                                                    }
                                                    ?>
                                                    
                                                </tbody>
                                            </table>                                 
                                        </div>
                                    </div>

                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h3 class="panel-title">Teknik</h3>
                                        </div>
                                        <div class="panel-body">
                                            <p>Tersedia 4 akses ke modul: <code>Setup (STP), Transaksi (TRN), Report (RPT), Utility (UTL)</code>.</p>
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th><input type="checkbox" id="all_tek" name="check_list[]" ></th>
                                                        <th>Hak Akses</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php 
                                                    foreach ($modul as $teknik) {  
                                                        if (trim($teknik->nama_modul) == 'teknik') { 
                                                            if (in_array(trim($teknik->inisial), $akses_modul)){
                                                            //     $display = "";
                                                            // }else{
                                                            //     $display = "style='display:none'";
                                                            // }
                                                                if($teknik->jenis_modul == '1'){
                                                                    $class='success';
                                                                    $sub_modul='<b><span style="color:blue">[STP]</span></b>';
                                                                }else if($teknik->jenis_modul == '2'){
                                                                    $sub_modul='<b><span style="color:green">[TRN]</span></b>';
                                                                    $class='info';
                                                                }else if($teknik->jenis_modul == '3'){
                                                                    $sub_modul='<b><span style="color:orange">[RPT]</span></b>';
                                                                    $class='warning';
                                                                }else if($teknik->jenis_modul == '4'){
                                                                    $sub_modul='<b><span style="color:red">[UTL]</span></b>';
                                                                    $class='danger';
                                                                }
                                                                ?>
                                                                <tr  class="<?php echo $class; ?>">
                                                                    <td><input type="checkbox" id="<?php echo trim($teknik->inisial);?>" <?php if (isset($hak_akses_modul)){ if ($status_modul[trim($teknik->inisial)] == 't'){echo "checked";}}?> ></td>
                                                                    <td><?php echo $sub_modul." ". $teknik->nama;?><input type="hidden" class="<?php echo trim($teknik->inisial);?>"  name="<?php echo trim($teknik->inisial);?>" value="<?php if (isset($hak_akses_modul)){ if ($status_modul[trim($teknik->inisial)] == 't'){echo "t";}else{echo 'f';}}?>"></td>
                                                                </tr>
                                                        
                                                           <?php  
                                                            }
                                                        }
                                                    }
                                                    ?>
                                                    
                                                </tbody>
                                            </table>                                 
                                        </div>
                                    </div>
                                    <!-- END CONTEXTUAL CLASSES TABLE SAMPLE -->
                                </div>

                  

                                
                   
                               
                            </div>
                             
                        </div>
                        <!-- END PAGE CONTENT WRAPPER -->    
                    </div>

                    <div id="step-7">

                        <!-- PAGE CONTENT WRAPPER -->
                        <div class="page-content-wrap">
                            <div class="row">
                                <div class="col-md-12">
                                    <!-- CONTACTS WITH CONTROLS -->
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h3 class="panel-title">#<code>SITE</code></h3>         
                                        </div>  
                                        
                                        <div class="panel-body list-group list-group-contacts"> 
                                            <div class="list-group-item">  
                                                <input type="checkbox" id="all_pt" name="chck[]">                                  
                                                &nbsp;<span class="contacts-title">CHECK ALL PT</span>
                                       
                                                    
                                                                               
                                                                                  
                                            </div>  
                                            <?php foreach ($site as $row){ 
                                                if (in_array($row->kode_pt, $akses_pt)){
                                                ?>                               
                                                <div class="list-group-item">                                    
                                                <span class="contacts-title"><input type="checkbox" id="is_pt_<?php echo $row->kode_pt;?>" name='checklist[]' value="<?php echo $row->kode_pt;?>"  <?php if (isset($hak_akses_pt)){ if ($status_pt[$row->kode_pt] == 't'){ echo "checked";}}?>  /> 
                                                                              &nbsp; <?php echo $row->kode_pt;?> - <?php echo $row->nama_pt;?>      
                                                                             
                                                </span>                                  
                                                                                  
                                                </div>                                                                
                                            <?php }} ?>                              
                                        </div>
                                         
                                    </div>
                                    <!-- END CONTACTS WITH CONTROLS -->
                                </div>
                            </div>

                             
                        </div>
                        <!-- END PAGE CONTENT WRAPPER -->                                                                      

                    </div>                                                                                                              
                </div>
                </form>
            </div>                        
            <!-- END WIZARD WITH SUBMIT BUTTON -->
            
        </div>
    </div>                    
    
</div>
<!-- END PAGE CONTENT WRAPPER --> 


<!-- Modal -->
<div class="modal fade" id="global-modal" tabindex="-1" role="dialog" aria-labelledby="global-modal-label" aria-hidden="true">
    <div id="o-width" class="modal-dialog" style="width:680px;">
        <div id="global-modal-content" class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="global-modal-label"><?php if(isset($site)){ echo 'List PT / SITE'; } ?></h4>
                <div>&nbsp;</div>
                <div class="input-group custom-search-form">                   
                    <input type="search" class="form-control" placeholder="Search..." name="filterModal" id="searchModal1" title="tbl-sel-id-mandor">
                    <span class="input-group-btn">
                    <button class="btn btn-default" type="submit" id='search_modal' title='global-sel-id#searchModal1'>
                        <i class="fa fa-search"></i>
                    </button>                            
                    </span>
                </div>
            </div>
            <div id="modal-container">
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <table  class="table table-hover" id="global-sel-id" modal="">
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /.modal -->