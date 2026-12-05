     <?php if (isset($this->session->userdata['warning_message'])) { ?>
            <div class="alert alert-danger">
                <?php 
                    echo $this->session->userdata['warning_message']; 
                    $this->session->unset_userdata('warning_message');
                ?>
            </div>
        <?php } ?>
 <h1 class="page-header">Biodata</h1>
 <h5><a href="<?php echo site_url('setup/pengajuan_user');?>">Setup</a> / Pengajuan User</h5>
 <div class="col-lg-12">
    <div class="panel panel-default">
        <div class="panel-heading">
            Detail
        </div>
        <div class="panel-body">
            <div class="row">
                <div class="col-lg-6 col-md-4">
                    <a href="<?php echo site_url('setup/form_pengajuan_user');?>" class="btn btn-success btn-md">Tambah</a>
                </div>
                <div class="col-lg-6">
                    <form action="<?php echo site_url('setup/pengajuan_user');?>" method="POST">
                <div class="input-group custom-search-form">
                   
                    <input type="text" class="form-control search" placeholder="Search..." name="filter" >
                    <span class="input-group-btn">
                    <button class="btn btn-default" type="submit" id="search">
                        <i class="fa fa-search"></i>
                    </button>
                    
                </span>
                </div>
            </form>
                </div>
            </div>
        	<!-- <div class="col-lg-6">
                <a href="<?php echo site_url('setup/register_user');?>">
                    <button type="button" class="btn btn-success">Tambah</button> 
                </a>
        	</div> -->

        </div>
        <!-- /.panel-heading -->
        <div class="panel-body">
            <div class="table-responsive" id="view-biodata">
               
                <table class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>No. Register</th>
                            <th>Nomer NPK.</th>
                            <th>Nama Karyawan</th>
                            <th>Jabatan</th>
                            <th>Nama Atasan</th>
                            <th>Status</th>
                            <th colspan = "2">
                                <center>Aksi</center>
                            </th>
                        </tr>
                    </thead>
                    
                   
                    <tbody>
                        <?php
                            // Show data
                            if ($results != ""){
                            $j=0;    
                            foreach ($results as $data) {

                                if($data->status == '3'){
                                    $status = "<span style='color:red'> dicancel HO";                                    
                                }else if($data->status == '2'){
                                    $status = "<span style='color:green'> Sudah diproses HO";
                                }else{
                                    $status = "<span style='color:blue'>menunggu diproses HO";
                                }
                        ?>
                         <tr>
                            <td><?php echo $data->no_register;?></td>
                            <td><?php 
                           
                                    echo $data->pemohon;
                               ?>
                            </td>
                            <td><?php echo $data->nama_pemohon;?></td>
                            <td><?php echo $data->jabatan;?></td>
                            <td><?php echo $data->nama_atasan;?></td>
                            <td><?php echo $status;?></td>
                            <td>
                                <center>

                                    <a href="<?php echo site_url('setup/delete_pengajuan_user').'/'.trim($data->kode_pt).'/'.str_replace('/','_',$data->no_register);?>" onClick="return confirm('Apakah anda yakin akan menghapus data ini?')" title="hapus">
                                        <p class="fa fa-trash-o"></p>
                                    </a>
                                </center>
                            </td>
                            <td>
                                 <center>
                                    <a href="<?php echo site_url('setup/edit_pengajuan_user').'/'.trim($data->kode_pt).'/'.str_replace('/','_',$data->no_register);?>">
                                        <p class="fa fa-th-list"></p>
                                    </a>
                                 </center>
                            </td>
                            <td>
                                 <center>
                                    <a href="<?php echo site_url('setup/cetak_fpu').'/'.str_replace('/','_',$data->no_register);?>" target="_blank">
                                        <p class="fa fa-print"></p>
                                    </a>
                                 </center>
                            </td>
                        </tr>
                        <?php 
                        }}else{
                          ?>
                                <tr>
                                    <td colspan="8"> Data tidak ditemukan...</td>
                                </tr>
                            <?php
                        }
                        ?>                       
                    </tbody>
                </table>
                <?php
                echo"<ul class='pagination' >";
                echo"<li class='paginate_button ' ><a href='".site_url('setup/pengajuan_user/1')."'> << </a></li>";
                $previous=$page-1;
                if ($page == 1){
                    echo"<li class='paginate_button disabled' ><a href='#'> < </a></li>  ";  
                }else{
                     echo"<li class='paginate_button ' ><a href='".site_url('setup/pengajuan_user/')."/".$previous."'> < </a></li>  ";
                }
                
                $angka=($page > 3 ? " <li class='divide'> <a href=''> ... </a></li> " : " ");
                for($i=$page-2;$i<$page;$i++)
                {
                  if ($i < 1) 
                      continue;
                  $angka .= "<li class='paginate_button ' ><a href='".site_url('setup/pengajuan_user/')."/".$i."'> $i </a></li> ";
                }


                $angka .= " <li class='paginate_button active '  STYLE='background-color: #BFB8BB; color:white;'  ><a href='".site_url('setup/pengajuan_user/')."/".$page."'> $page </a></li> ";
                for($i=$page+1;$i<($page+3);$i++)
                {
                  if ($i > $jmlhalaman) 
                      break;
                  $angka .= "<li class='paginate_button'  ><a href='".site_url('setup/pengajuan_user/')."/".$i."'> $i </a></li> ";
                }

                $angka .= ($page+2<$jmlhalaman ? " <li class='divide'> <a href=''> ... </a></li>  
                          <li class='paginate_button ' ><a href='".site_url('setup/pengajuan_user/')."/".$jmlhalaman."'> $jmlhalaman </a></li> " : " ");

                echo "$angka";
                     
                $next=$page+1;
                if ($page == $jmlhalaman){
                    echo "<li class='paginate_button disabled' > <a href='#'> > </a> </li> ";
                }else{
                        echo "<li class='paginate_button ' > <a href='".site_url('setup/pengajuan_user/')."/".$next."'> > </a> </li> ";
                }
                echo"<li class='paginate_button ' > <a href='".site_url('setup/pengajuan_user/')."/".$jmlhalaman."'> >> </a> </li>";
                echo"</ul>";
                ?>
         
                </div>
            </div>
            <!-- /.table-responsive -->
        </div>
        <!-- /.panel-body -->
    </div>
    <!-- /.panel -->
</div>