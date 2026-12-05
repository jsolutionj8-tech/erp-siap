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
        <?php if (isset($this->session->userdata['warning_message'])) { ?>
            <div class="alert alert-warning">
                <?php 
                    echo $this->session->userdata['warning_message']; 
                    $this->session->unset_userdata('warning_message');
                ?>
            </div>
        <?php } ?>
        <div class="row">
            <form role="form" method="POST" action="<?php  if(isset($user)){ echo site_url('setup/edit_personal_data'); }else{ echo site_url('setup/entry_user_data'); } ?>">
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

                            //print_r($akses);

                            // if(isset($akses)){
                               
                            //     foreach($akses as $aks) { 
                            //         $chk_admin= $aks->is_admin;
                            //         $chk_pay_smb   = $aks->is_pay_smb;
                            //         $chk_pay_snaph = $aks->is_pay_snaph;
                            //         $chk_pay_sk    = $aks->is_pay_sk;
                            //         $chk_pay_tah   = $aks->is_pay_tah;
                            //         $chk_pay_tpg   = $aks->is_pay_tpg;
                            //         $chk_pay_rmb   = $aks->is_pay_rmb;
                            //         $chk_pay_ru    = $aks->is_pay_ru;
                            //         $chk_pay_utt   = $aks->is_pay_utt;
                            //         $chk_sal_sb    = $aks->is_sal_sb;
                            //         $chk_sal_tso   = $aks->is_sal_tso;
                            //         $chk_sal_tdo   = $aks->is_sal_tdo;
                            //         $chk_sal_tspb  = $aks->is_sal_tspb;
                            //         $chk_sal_ti    = $aks->is_sal_ti;
                            //         $chk_sal_rso   = $aks->is_sal_rso;
                            //         $chk_sal_rdo   = $aks->is_sal_rdo;
                            //         $chk_sal_rspb  = $aks->is_sal_rspb;
                            //         $chk_sal_ri    = $aks->is_sal_ri;
                            //         $chk_pay_aktivitas = $aks->is_aktivitas;
                            //         $chk_pay_bulanan   = $aks->is_bulanan;
                            //         $chk_pay_backup    = $aks->is_pay_backup;
                            //         $chk_pay_restore   = $aks->is_pay_restore;
                            //         $chk_sal_backup    = $aks->is_sal_backup;
                            //         $chk_sal_restore   = $aks->is_sal_restore;
                            //     } 
                                
                            // }
                        ?>
                        <div class="form-group">
                            <label>Kode Pegawai</label>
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
                        <button id="submit" type="submit" class="btn btn-primary" style="width:100px;">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>