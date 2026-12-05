<script>
    $(document).ready(function() {
        $('#page-1').show();
        $('#page-2').hide();
        $('#page-3').hide();

    
        $( "#next" ).click(function() {
            $("#page-1").hide("fast");
            $("#page-2").show("fast");
            $("#page-3").hide("fast");
        });
        $( "#next2" ).click(function() {
            $("#page-1").hide("fast");
            $("#page-2").hide("fast");
            $("#page-3").show("fast");
        });

        $( "#prev" ).click(function() {
            $("#page-1").show("fast");
            $("#page-2").hide("fast");
            $("#page-3").hide("fast");
        });
        $( "#prev2" ).click(function() {
            $("#page-1").hide("fast");
            $("#page-2").show("fast");
            $("#page-3").hide("fast");
        });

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
        

        $( "#input-npk-id" ).click(function() {
            showAllrow("tbl-global-sel-id");
            $('#global-modal').modal('show'); 
        });

        $('#tbl-global-sel-id tr').click(function (event) {
            var row = $(this).find('td').map(function() {
               return $(this).text();
            }).get();

            if (typeof row[0] !== "undefined") {
                $('#input-npk-id').val($.trim(row[0]));
                $('#input-name-id').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        });
    });    
</script>



<h1 class="page-header">Setup</h1>
<div class="panel panel-default">
    <div class="panel-heading">
        <?php 
            if(isset($user)){
                echo 'Formulir Informasi Pengguna';
            }else{
                echo 'Formulir Pendaftaran Pengguna';
            }
        ?>
    </div>
    <div class="panel-body">
        <?php if (isset($thchk->session->userdata['warning_message'])) { ?>
            <div class="alert alert-warning">
                <?php 
                    echo $thchk->session->userdata['warning_message']; 
                    $thchk->session->unset_userdata('warning_message');
                ?>
            </div>
        <?php } ?>
        <div class="row">
                <form role="form" method="POST" action="<?php  if(isset($user)){ echo site_url('setup/edit_user_data'); }else{ echo site_url('setup/entry_user_data'); } ?>">
                 <div class="col-lg-6">
                    <div id="page-1">
                        <?php
                            if(isset($user)){
                                foreach($user as $usr) { 
                                    $password = $usr->password;
                                    $password_rc = $usr->password;
                                    $npk = $usr->npk;
                                    $id = $usr->id;
                                } 
                            }

                            if(isset($empdat)){
                                foreach($empdat as $emdat) { 
                                    $empname = $emdat->nama;
                                } 
                            }


                        ?>
                        <div class="form-group">
                            <label>Kode Pegawai</label>
                            <!-- <select class="form-control" name="npk" <?php if(isset($npk)){ echo 'disabled="disabled"'; } ?>>
                                <option value="<?php if(isset($npk)){ echo $npk;} ?>">
                                    <?php if (isset($npk) && !empty($npk)) {
                                        echo $npk .' --- '. $empname;
                                    }else{
                                        echo ' ---- ';
                                    }
                                    ?>
                                </option>
                            <?php foreach($employee as $row) { ?>
                                <option value="<?php echo $row->no_npk; ?>"><?php echo $row->no_npk.' --- '.$row->nama; ?></option>
                            <?php } ?>
                            </select> -->
                            <table>
                                <tr>
                                    <td>
                                        <?php if (isset($npk) && !empty($npk)) { ?>
                                        <input class="form-control" disabled="disabled" value="<?php echo $npk; ?>" id="input-npk-id" name="npk" placeholder="NPK" style="width:150px; cursor:pointer !important; background-color:white !important;">
                                        <?php }else{ ?>
                                        <input class="form-control" readonly="readonly" id="input-npk-id" name="npk" placeholder="NPK" style="width:150px; cursor:pointer !important; background-color:white !important;">
                                        <?php } ?>
                                    </td>
                                    <td style="padding-left:20px;">
                                        <input class="form-control" readonly="readonly" value="<?php if (isset($npk) && !empty($npk)) { echo $empname; } ?>" id="input-name-id" placeholder="Nama" style="width:328px; cursor:none !important; background-color:white !important;">
                                    </td>
                                </tr>
                            </table>
                            <input type="text" style="display:none;" name="npk_hid" value="<?php if (isset($npk) && !empty($npk)) { echo $npk; }?>"/>
                            <input type="text" style="display:none;" name="id_hid" value="<?php if (isset($id) && !empty($id)) { echo $id; }?>"/>
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input class="form-control" placeholder="Password" name="password" type="password" value="">
                        </div>                       
                        <div class="form-group">
                            <label>Konfirmasi Password</label>
                            <input class="form-control" placeholder="Password" name="password_rc" type="password" value="">
                        </div>
                        <div class="form-group">
                            &nbsp;
                        </div>
                        <button id="next" type="button" class="btn btn-success" >Berikutnya</button>
                    </div>
                </div>
                <div class="col-lg-12">
                        <div id="page-2" style="display:none;">
                            <div class="panel panel-default col-lg-12" style="float:left">
                            <div class="panel-heading" style="background-color:#d9edf7;border-color:#bce8f1;">
                                <font color="#31708f" size="4px">Hak Akses Group</font>
                            </div>
                            <div class="form-group" style="padding-left:20px;padding-top:20px;">
                              
                                <ul class="nav nav-tabs">
                                    <li class="active"><a href="#admin" data-toggle="tab">Administrator</a>
                                    </li>
                                    <li><a href="#home" data-toggle="tab">Home</a>
                                    </li>
                                    <li><a href="#payroll" data-toggle="tab">Payroll</a>
                                    </li>
                                    <li><a href="#sales" data-toggle="tab">Sales</a>
                                    </li>
                                     <li><a href="#inventory" data-toggle="tab">Inventory</a>
                                    </li>
                                    <li><a href="#spk" data-toggle="tab">SPK & BAHP</a>
                                    </li>
                                    <li><a href="#accounting" data-toggle="tab">Accounting & Budget</a>
                                    </li>
                                    <li><a href="#pembebasan" data-toggle="tab">Pembebasan Lahan</a>
                                    </li>
                                    <li><a href="#pabrik" data-toggle="tab">Pabrik</a>
                                    </li>
                                    <li><a href="#teknik" data-toggle="tab">Teknik</a>
                                    </li>
                                    <li><a href="#dashboard" data-toggle="tab">Dashboard</a>
                                    <li><a href="#reminder" data-toggle="tab">Reminder</a>
                                    </li>
                                </ul>
                                <!-- Tab panes -->
                            <div class="tab-content">
                                <div class="tab-pane fade in active col-lg-12 " id="admin">
                                    <div class="row" style="margin-top:10px">
                                        <div class="col-lg-3" style="padding:5px;">               
                                            <input type="checkbox" id="is_admin" name="check_list[]" value="chk-adm-0" <?php if (isset($akses[0]['is_admin'])){ if ($akses[0]['is_admin'] =='t'){echo "checked";}}?>  >Administrator (Semua Akses)
                                            <input type="hidden" class="is_admin"  name="is_admin" value="<?php if (isset($akses[0]['is_admin'])){ echo $akses[0]['is_admin'];}else{echo 'f';} ?>">
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade col-lg-12 " id="home">
                                    <div class="row" style="margin-top:10px">
                                       <div class="col-lg-3" style="padding:5px;">
                                            <input type="checkbox" id="all_hom" name="check_list[]" value="chk-hom-0">Semua Modul Home
                                        </div>
                                    </div>
                                    <div class="row" style="margin-top:10px">
                                    <?php 
                                    foreach ($modul as $home) {  
                                        if (trim($home->nama_modul) == 'home') { 
                                            if($home->jenis_modul == '1'){
                                                $sub_modul='<b><span style="color:blue">[Setup]</span></b>';
                                            }else if($home->jenis_modul == '2'){
                                                $sub_modul='<b><span style="color:green">[Transaksi]</b></span>';
                                            }else if($home->jenis_modul == '3'){
                                                $sub_modul='<b><span style="color:orange">[Reporting]</b></span>';
                                            }else if($home->jenis_modul == '4'){
                                                $sub_modul='<b><span style="color:red">[Utility]</b></span>';
                                            }
                                            ?>
                                            <div class="col-lg-3" style="padding:5px;">
                                                <input type="checkbox" id="<?php echo trim($home->inisial);?>" <?php if (isset($akses[0][trim($home->inisial)])){ if ($akses[0][trim($home->inisial)] =='t'){echo "checked";}}?> ><?php echo $sub_modul." ". $home->nama;?>
                                                <input type="hidden" class="<?php echo trim($home->inisial);?>"  name="<?php echo trim($home->inisial);?>" value="<?php if (isset($akses[0][trim($home->inisial)])){ echo $akses[0][trim($home->inisial)];}else{echo 'f';}  ?>">
                                            </div>
                                    
                                       <?php  }
                                    }
                                    ?>
                                    </div>
                                </div>
                                <div class="tab-pane fade col-lg-12 " id="payroll">
                                    <div class="row" style="margin-top:10px">
                                        <div class="col-lg-3" style="padding:5px;">
                                              <input type="checkbox" id="all_pay" name="check_list[]" value="all_pay">Semua Modul Payroll
                                        </div>
                                        <div class="col-lg-3" style="padding:5px;">
                                            <input type="checkbox" id="is_pay_aktivitas"  name="check_list[]"  <?php if (isset($akses[0]['is_aktivitas'])){ if ($akses[0]['is_aktivitas'] =='t'){echo "checked";}}?> >Aktivitas
                                            <input type="hidden" class="is_pay_aktivitas"  name="is_aktivitas" value="<?php if (isset($akses[0]['is_aktivitas'])){ echo $akses[0]['is_aktivitas'];}else{echo 'f';}  ?>">
                                        </div>
                                        <div class="col-lg-3" style="padding:5px;">
                                            <input type="checkbox" id="is_pay_bulanan"  name="check_list[]"  <?php if (isset($akses[0]['is_bulanan'])){ if ($akses[0]['is_bulanan'] =='t'){echo "checked";}}?> >Bulanan
                                            <input type="hidden" class="is_pay_bulanan"  name="is_bulanan" value="<?php if (isset($akses[0]['is_bulanan'])){ echo $akses[0]['is_bulanan'];}else{echo 'f';}  ?>">
                                        </div>
                                    </div>
                                    <div class="row" style="margin-top:10px">
                                    <?php 
                                    foreach ($modul as $payroll) {  
                                        if (trim($payroll->nama_modul) == 'payroll') { 
                                            if($payroll->jenis_modul == '1'){
                                                $sub_modul='<b><span style="color:blue">[Setup]</span></b>';
                                            }else if($payroll->jenis_modul == '2'){
                                                $sub_modul='<b><span style="color:green">[Transaksi]</b></span>';
                                            }else if($payroll->jenis_modul == '3'){
                                                $sub_modul='<b><span style="color:orange">[Reporting]</b></span>';
                                            }else if($payroll->jenis_modul == '4'){
                                                $sub_modul='<b><span style="color:red">[Utility]</b></span>';
                                            }
                                            ?>
                                            <div class="col-lg-3" style="padding:5px;">
                                                <input type="checkbox" id="<?php echo trim($payroll->inisial);?>" <?php if (isset($akses[0][trim($payroll->inisial)])){ if ($akses[0][trim($payroll->inisial)] =='t'){echo "checked";}}?> ><?php echo $sub_modul." ". $payroll->nama;?>
                                                <input type="hidden" class="<?php echo trim($payroll->inisial);?>"  name="<?php echo trim($payroll->inisial);?>" value="<?php if (isset($akses[0][trim($payroll->inisial)])){ echo $akses[0][trim($payroll->inisial)];}else{echo 'f';}  ?>">
                                            </div>
                                    
                                       <?php  }
                                    }
                                    ?>
                                    </div>
                                </div>
                                <div class="tab-pane fade col-lg-12 " id="sales">
                                    <div class="row" style="margin-top:10px">
                                       <div class="col-lg-3" style="padding:5px;">
                                            <input type="checkbox" id="all_sal" name="check_list[]" value="chk-sal-0">Semua Modul Sales
                                        </div>
                                    </div>
                                    <div class="row" style="margin-top:10px">
                                    <?php 
                                    foreach ($modul as $sales) {  
                                        if (trim($sales->nama_modul) == 'sales') { 
                                            if($sales->jenis_modul == '1'){
                                                $sub_modul='<b><span style="color:blue">[Setup]</span></b>';
                                            }else if($sales->jenis_modul == '2'){
                                                $sub_modul='<b><span style="color:green">[Transaksi]</b></span>';
                                            }else if($sales->jenis_modul == '3'){
                                                $sub_modul='<b><span style="color:orange">[Reporting]</b></span>';
                                            }else if($sales->jenis_modul == '4'){
                                                $sub_modul='<b><span style="color:red">[Utility]</b></span>';
                                            }
                                            ?>
                                            <div class="col-lg-3" style="padding:5px;">
                                                <input type="checkbox" id="<?php echo trim($sales->inisial);?>" <?php if (isset($akses[0][trim($sales->inisial)])){ if ($akses[0][trim($sales->inisial)] =='t'){echo "checked";}}?> ><?php echo $sub_modul." ". $sales->nama;?>
                                                <input type="hidden" class="<?php echo trim($sales->inisial);?>"  name="<?php echo trim($sales->inisial);?>" value="<?php if (isset($akses[0][trim($sales->inisial)])){ echo $akses[0][trim($sales->inisial)];}else{echo 'f';}  ?>">
                                            </div>
                                    
                                       <?php  }
                                    }
                                    ?>
                                    </div>
                                </div>
                                <div class="tab-pane fade col-lg-12 " id="inventory">
                                    <div class="row" style="margin-top:10px">
                                       <div class="col-lg-3" style="padding:5px;">
                                            <input type="checkbox" id="all_inv" name="check_list[]" >Semua Modul Inventory
                                        </div>
                                    </div>
                                    <div class="row" style="margin-top:10px">
                                    <?php 
                                    foreach ($modul as $inventory) {  
                                        if (trim($inventory->nama_modul) == 'inventory') { 
                                            if($inventory->jenis_modul == '1'){
                                                $sub_modul='<b><span style="color:blue">[Setup]</span></b>';
                                            }else if($inventory->jenis_modul == '2'){
                                                $sub_modul='<b><span style="color:green">[Transaksi]</b></span>';
                                            }else if($inventory->jenis_modul == '3'){
                                                $sub_modul='<b><span style="color:orange">[Reporting]</b></span>';
                                            }else if($inventory->jenis_modul == '4'){
                                                $sub_modul='<b><span style="color:red">[Utility]</b></span>';
                                            }
                                            ?>
                                            <div class="col-lg-3" style="padding:5px;">
                                                <input type="checkbox" id="<?php echo trim($inventory->inisial);?>" <?php if (isset($akses[0][trim($inventory->inisial)])){ if ($akses[0][trim($inventory->inisial)] =='t'){echo "checked";}}?> ><?php echo $sub_modul." ". $inventory->nama;?>
                                                <input type="hidden" class="<?php echo trim($inventory->inisial);?>"  name="<?php echo trim($inventory->inisial);?>" value="<?php if (isset($akses[0][trim($inventory->inisial)])){ echo $akses[0][trim($inventory->inisial)];}else{echo 'f';}  ?>">
                                            </div>
                                    
                                       <?php  }
                                    }
                                    ?>
                                    </div>
                                </div>
                                <div class="tab-pane fade col-lg-12" id="spk">
                                   <div class="row" style="margin-top:10px">
                                       <div class="col-lg-3" style="padding:5px;">
                                            <input type="checkbox" id="all_spk" name="check_list[]" value="all_spk">Semua Modul SPK
                                        </div>
                                    </div>
                                    <div class="row" style="margin-top:10px">
                                    <?php 
                                    foreach ($modul as $spk) {  
                                        if (trim($spk->nama_modul) == 'spk') { 
                                            if($spk->jenis_modul == '1'){
                                                $sub_modul='<b><span style="color:blue">[Setup]</span></b>';
                                            }else if($spk->jenis_modul == '2'){
                                                $sub_modul='<b><span style="color:green">[Transaksi]</b></span>';
                                            }else if($spk->jenis_modul == '3'){
                                                $sub_modul='<b><span style="color:orange">[Reporting]</b></span>';
                                            }else if($spk->jenis_modul == '4'){
                                                $sub_modul='<b><span style="color:red">[Utility]</b></span>';
                                            }
                                            ?>
                                            <div class="col-lg-3" style="padding:5px;">
                                                <input type="checkbox" id="<?php echo trim($spk->inisial);?>" <?php if (isset($akses[0][trim($spk->inisial)])){ if ($akses[0][trim($spk->inisial)] =='t'){echo "checked";}}?> ><?php echo $sub_modul." ". $spk->nama;?>
                                                <input type="hidden" class="<?php echo trim($spk->inisial);?>"  name="<?php echo trim($spk->inisial);?>" value="<?php if (isset($akses[0][trim($spk->inisial)])){ echo $akses[0][trim($spk->inisial)];}else{echo 'f';} ?>">
                                            </div>
                                    
                                       <?php  }
                                    }
                                    ?>
                                    </div>
                                </div>
                                <div class="tab-pane fade col-lg-12" id="accounting">
                                   <div class="row" style="margin-top:10px">
                                       <div class="col-lg-3" style="padding:5px;">
                                            <input type="checkbox" id="all_act" name="check_list[]">Semua Modul Accounting
                                        </div>
                                    </div>    
                                    <div class="row" style="margin-top:10px">
                                    <?php 
                                    foreach ($modul as $accounting) {  
                                        if (trim($accounting->nama_modul) == 'accounting') { 
                                            if($accounting->jenis_modul == '1'){
                                                $sub_modul='<b><span style="color:blue">[Setup]</span></b>';
                                            }else if($accounting->jenis_modul == '2'){
                                                $sub_modul='<b><span style="color:green">[Transaksi]</b></span>';
                                            }else if($accounting->jenis_modul == '3'){
                                                $sub_modul='<b><span style="color:orange">[Reporting]</b></span>';
                                            }else if($accounting->jenis_modul == '4'){
                                                $sub_modul='<b><span style="color:red">[Utility]</b></span>';
                                            }
                                            ?>
                                            <div class="col-lg-3" style="padding:5px;">
                                                <input type="checkbox" id="<?php echo trim($accounting->inisial);?>" <?php if (isset($akses[0][trim($accounting->inisial)])){ if ($akses[0][trim($accounting->inisial)] =='t'){echo "checked";}}?> ><?php echo $sub_modul." ". $accounting->nama;?>
                                                <input type="hidden" class="<?php echo trim($accounting->inisial);?>"  name="<?php echo trim($accounting->inisial);?>" value="<?php if (isset($akses[0][trim($accounting->inisial)])){ echo $akses[0][trim($accounting->inisial)];}else{echo 'f';}  ?>">
                                            </div>
                                    
                                       <?php  }
                                    }
                                    ?>
                                    </div>                                                             
                                </div>
                                <div class="tab-pane fade col-lg-12" id="pembebasan">
                                    <div class="row" style="margin-top:10px">
                                       <div class="col-lg-3" style="padding:5px;">
                                            <input type="checkbox" id="all_grl" name="check_list[]" >Semua Modul Pembebasan Lahan
                                        </div>
                                    </div>
                                    <div class="row" style="margin-top:10px">
                                    <?php 
                                    foreach ($modul as $grl) {  
                                        if (trim($grl->nama_modul) == 'grl') { 
                                            if($grl->jenis_modul == '1'){
                                                $sub_modul='<b><span style="color:blue">[Setup]</span></b>';
                                            }else if($grl->jenis_modul == '2'){
                                                $sub_modul='<b><span style="color:green">[Transaksi]</b></span>';
                                            }else if($grl->jenis_modul == '3'){
                                                $sub_modul='<b><span style="color:orange">[Reporting]</b></span>';
                                            }else if($grl->jenis_modul == '4'){
                                                $sub_modul='<b><span style="color:red">[Utility]</b></span>';
                                            }
                                            ?>
                                            <div class="col-lg-3" style="padding:5px;">
                                                <input type="checkbox" id="<?php echo trim($grl->inisial);?>" <?php if (isset($akses[0][trim($grl->inisial)])){ if ($akses[0][trim($grl->inisial)] =='t'){echo "checked";}}?> ><?php echo $sub_modul." ". $grl->nama;?>
                                                <input type="hidden" class="<?php echo trim($grl->inisial);?>"  name="<?php echo trim($grl->inisial);?>" value="<?php if (isset($akses[0][trim($grl->inisial)])){ echo $akses[0][trim($grl->inisial)];}else{echo 'f';}  ?>">
                                            </div>
                                    
                                       <?php  }
                                    }
                                    ?>
                                    </div> 
                                    
                            </div>
                            <div class="tab-pane fade col-lg-12" id="pabrik">
                                   <div class="row" style="margin-top:10px">
                                       <div class="col-lg-3" style="padding:5px;">
                                            <input type="checkbox" id="all_pbr" name="check_list[]" >Semua Modul Pabrik
                                        </div>
                                    </div>
                                     <div class="row" style="margin-top:10px">
                                    <?php 
                                    foreach ($modul as $pabrik) {  
                                        if (trim($pabrik->nama_modul) == 'pabrik') { 
                                            if($pabrik->jenis_modul == '1'){
                                                $sub_modul='<b><span style="color:blue">[Setup]</span></b>';
                                            }else if($pabrik->jenis_modul == '2'){
                                                $sub_modul='<b><span style="color:green">[Transaksi]</b></span>';
                                            }else if($pabrik->jenis_modul == '3'){
                                                $sub_modul='<b><span style="color:orange">[Reporting]</b></span>';
                                            }else if($pabrik->jenis_modul == '4'){
                                                $sub_modul='<b><span style="color:red">[Utility]</b></span>';
                                            }
                                            ?>
                                            <div class="col-lg-3" style="padding:5px;">
                                                <input type="checkbox" id="<?php echo trim($pabrik->inisial);?>" <?php if (isset($akses[0][trim($pabrik->inisial)])){ if ($akses[0][trim($pabrik->inisial)] =='t'){echo "checked";}}?> ><?php echo $sub_modul." ". $pabrik->nama;?>
                                                <input type="hidden" class="<?php echo trim($pabrik->inisial);?>"  name="<?php echo trim($pabrik->inisial);?>" value="<?php if (isset($akses[0][trim($pabrik->inisial)])){ echo $akses[0][trim($pabrik->inisial)];}else{echo 'f';}  ?>">
                                            </div>
                                    
                                       <?php  }
                                    }
                                    ?>
                                    </div>                                   
                            </div>
                            <div class="tab-pane fade " id="teknik">
                                    <div class="row" style="margin-top:10px">
                                       <div class="col-lg-3" style="padding:5px;">
                                            <input type="checkbox" id="all_tek" name="check_list[]" >Semua Modul Teknik
                                        </div>
                                    </div>
                                    
                                   <div class="row" style="margin-top:10px">
                                    <?php 
                                    foreach ($modul as $teknik) {  
                                        if (trim($teknik->nama_modul) == 'teknik') { 
                                            if($teknik->jenis_modul == '1'){
                                                $sub_modul='<b><span style="color:blue">[Setup]</span></b>';
                                            }else if($teknik->jenis_modul == '2'){
                                                $sub_modul='<b><span style="color:green">[Transaksi]</b></span>';
                                            }else if($teknik->jenis_modul == '3'){
                                                $sub_modul='<b><span style="color:orange">[Reporting]</b></span>';
                                            }else if($teknik->jenis_modul == '4'){
                                                $sub_modul='<b><span style="color:red">[Utility]</b></span>';
                                            }
                                            ?>
                                            <div class="col-lg-3" style="padding:5px;">
                                                <input type="checkbox" id="<?php echo trim($teknik->inisial);?>" <?php if (isset($akses[0][trim($teknik->inisial)])){ if ($akses[0][trim($teknik->inisial)] =='t'){echo "checked";}}?> ><?php echo $sub_modul." ". $teknik->nama;?>
                                                <input type="hidden" class="<?php echo trim($teknik->inisial);?>"  name="<?php echo trim($teknik->inisial);?>" value="<?php if (isset($akses[0][trim($teknik->inisial)])){ echo $akses[0][trim($teknik->inisial)];}else{echo 'f';}  ?>">
                                            </div>
                                    
                                       <?php  }
                                    }
                                    ?>
                                    </div>   
                            </div>
                            <div class="tab-pane fade " id="dashboard">
                                    <div class="row" style="margin-top:10px">
                                       <div class="col-lg-3" style="padding:5px;">
                                            <input type="checkbox" id="all_das" name="check_list[]" >Semua Modul Dashboard
                                        </div>
                                    </div>
                                    
                                   <div class="row" style="margin-top:10px">
                                    <?php 
                                    foreach ($modul as $dashboard) {  
                                        if (trim($dashboard->nama_modul) == 'dashboard') { 
                                            if($dashboard->jenis_modul == '1'){
                                                $sub_modul='<b><span style="color:orange">[Reporting]</b></span>';
                                            }
                                            ?>
                                            <div class="col-lg-3" style="padding:5px;">
                                                <input type="checkbox" id="<?php echo trim($dashboard->inisial);?>" <?php if (isset($akses[0][trim($dashboard->inisial)])){ if ($akses[0][trim($dashboard->inisial)] =='t'){echo "checked";}}?> ><?php echo $sub_modul." ". $dashboard->nama;?>
                                                <input type="hidden" class="<?php echo trim($dashboard->inisial);?>"  name="<?php echo trim($dashboard->inisial);?>" value="<?php if (isset($akses[0][trim($dashboard->inisial)])){ echo $akses[0][trim($dashboard->inisial)];}else{echo 'f';}  ?>">
                                            </div>
                                    
                                       <?php  }
                                    }
                                    ?>
                                    </div>   
                            </div>
                          
                                <div class="tab-pane fade " id="reminder">
                                    <div class="row" style="margin-top:10px">
                                       <div class="col-lg-3" style="padding:5px;">
                                            <input type="checkbox" id="all_rem" name="check_list[]" >Semua Modul Reminder
                                        </div>
                                    </div>
                                    
                                   <div class="row" style="margin-top:10px">
                                    <?php 
                                    foreach ($modul as $reminder) {  
                                        if (trim($reminder->nama_modul) == 'reminder') { 
                                            if($reminder->jenis_modul == '1'){
                                                $sub_modul='<b><span style="color:orange">[Reporting]</b></span>';
                                            }
                                            ?>
                                            <div class="col-lg-3" style="padding:5px;">
                                                <input type="checkbox" id="<?php echo trim($reminder->inisial);?>" <?php if (isset($akses[0][trim($reminder->inisial)])){ if ($akses[0][trim($reminder->inisial)] =='t'){echo "checked";}}?> ><?php echo $sub_modul." ". $reminder->nama;?>
                                                <input type="hidden" class="<?php echo trim($reminder->inisial);?>"  name="<?php echo trim($reminder->inisial);?>" value="<?php if (isset($akses[0][trim($reminder->inisial)])){ echo $akses[0][trim($reminder->inisial)];}else{echo 'f';}  ?>">
                                            </div>
                                    
                                       <?php  }
                                    }
                                    ?>
                                    </div>   
                            </div>
                            </div>
                        </div>
                        </div>
                        <div class="form-group">
                            &nbsp;
                        </div>
                        <button id="prev" type="button" class="btn btn-success" >Sebelumnya</button>
                        <button id="next2" type="button" class="btn btn-success" >Berikutnya</button>
                                     </div>
                </div>
                <div class="col-lg-12">
                        <div id="page-3" style="display:none;">
                            <div class="panel panel-default">
                            <div class="panel-heading" style="background-color:#d9edf7;border-color:#bce8f1;">
                                <font color="#31708f" size="4px">Hak Akses PT/SITE</font>
                            </div>
                            <?php 
                         
               
                                foreach ($site as $row){
                                    ?>
                                    <div class="checkbox" style="padding:10px">
                                    <label>
                                        <input type="checkbox" id="chk-pt" name="check_list_pt[]" value="<?php echo $row->kode_pt;?>" 
                                            <?php if (isset($akses_pt)){ if (in_array($row->kode_pt, $akses_pt)){ echo "checked";}}?>  ><?php echo $row->kode_pt;?> -> <?php echo $row->nama_pt;?>
                                     </label>
                                    </div>
                                    <?php
                                }
                            ?>
                        </div>
                        <div class="form-group">
                            &nbsp;
                        </div>
                        <button id="prev2" type="button" class="btn btn-success" >Sebelumnya</button>
                        <a href="<?php echo site_url('siap/home'); ?>">
                             <button id="reset" type="button" class="btn btn-danger" style="width:100px; margin-left:68%;">&nbspBatal</button>
                        </a>
                       <button id="submit" type="submit" class="btn btn-primary" style="width:100px;">Simpan</button>
                    </div>
                </div>
                </form>
            </div>
        </div>
        <!-- /.row (nested) -->
    </div>
    <!-- /.panel-body -->
</div>



<div class="modal fade" id="global-modal" tabindex="-1" role="dialog" aria-labelledby="global-modal-label" aria-hidden="true">
    <div class="modal-dialog">
        <div id="global-modal-content" class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="global-modal-label">NPK & Nama Pegawai</h4>
                <div>&nbsp;</div>
                <div class="input-group custom-search-form">                   
                    <input type="text" class="form-control" placeholder="Search..." name="filterModal" id="searchModal1" title="tbl-sel-id-mandor">
                    <span class="input-group-btn">
                    <button class="btn btn-default" type="submit" id='search_modal' title='tbl-global-sel-id#searchModal1'>
                        <i class="fa fa-search"></i>
                    </button>                            
                    </span>
                </div>
            </div>
            <div id="modal-container">
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    
                    <table  class="table table-hover" id="tbl-global-sel-id">
                         <?php foreach($employee as $row) { ?>
                         <tr>
                            <td><?php echo $row->no_npk; ?></td>
                            <td><?php echo $row->nama; ?></td>
                        </tr>
                        <?php } ?>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /.modal -->