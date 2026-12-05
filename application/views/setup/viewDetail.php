 <h1 class="page-header">Biodata</h1>
 <h5><a href="<?php echo site_url('setup/detail_user');?>">Setup</a> / Informasi Pengguna</h5>
 <div class="col-lg-12">
    <div class="panel panel-default">
        <div class="panel-heading">
            Detail
        </div>
        <div class="panel-body">
            <div class="row">
                <div class="col-lg-6">&nbsp;</div>
                <div class="col-lg-6">
                    <form action="<?php echo site_url('setup/detail_user');?>" method="POST">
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
                            <th>PT</th>
                            <th>Nomer NPK.</th>
                            <th>Nama Karyawan</th>
                            <th>Departemen</th>
                            <th>Jabatan</th>
                            <th>Create Date</th>
                            <th colspan = "2">
                                <center>Aksi</center>
                            </th>
                        </tr>
                    </thead>
                    
                    <?php if(isset($results)){ ?>
                    <tbody>
                        <?php
                            if (count($results) > 0) {
                                foreach ($results as $data) {
                        ?>
                         <tr>
                            <td><?php echo $data->nama_pt;?></td>
                            <td><?php 
                                if($data->npk != "") {
                                    echo $data->npk;
                                }else{
                                    echo "-----";
                                }?>
                            </td>
                            <td><?php echo $data->nama;?></td>
                            <td><?php echo $data->lokasi;?></td>
                            <td><?php echo $data->nama_jabatan;?></td>
                            <td><?php echo $data->insert_date;?></td>
                            <td>
                                <center>

                                    <a href="<?php echo site_url('setup/delete_user').'/'.$data->id;?>" onClick="return confirm('Apakah anda yakin akan menghapus data ini?')" title="hapus">
                                        <p class="fa fa-trash-o"></p>
                                    </a>
                                </center>
                            </td>
                            <td>
                                 <center>
                                    <a href="<?php echo site_url('setup/detail_info_user').'/'.$data->id;?>">
                                        <p class="fa fa-th-list"></p>
                                    </a>
                                 </center>
                            </td>
                        </tr>
                        <?php   
                                }   
                            }else{
                        ?>
                        <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <?php } ?>                      
                    </tbody>
                </table>
                <?php
                echo"<ul class='pagination' >";
                echo"<li class='paginate_button ' ><a href='".site_url('setup/detail_user/1')."'> << </a></li>";
                $previous=$page-1;
                if ($page == 1){
                    echo"<li class='paginate_button disabled' ><a href='#'> < </a></li>  ";  
                }else{
                     echo"<li class='paginate_button ' ><a href='".site_url('setup/detail_user/')."/".$previous."'> < </a></li>  ";
                }
                
                $angka=($page > 3 ? " <li class='divide'> <a href=''> ... </a></li> " : " ");
                for($i=$page-2;$i<$page;$i++)
                {
                  if ($i < 1) 
                      continue;
                  $angka .= "<li class='paginate_button ' ><a href='".site_url('setup/detail_user/')."/".$i."'> $i </a></li> ";
                }


                $angka .= " <li class='paginate_button active '  STYLE='background-color: #BFB8BB; color:white;'  ><a href='".site_url('setup/detail_user/')."/".$page."'> $page </a></li> ";
                for($i=$page+1;$i<($page+3);$i++)
                {
                  if ($i > $jmlhalaman) 
                      break;
                  $angka .= "<li class='paginate_button'  ><a href='".site_url('setup/detail_user/')."/".$i."'> $i </a></li> ";
                }

                $angka .= ($page+2<$jmlhalaman ? " <li class='divide'> <a href=''> ... </a></li>  
                          <li class='paginate_button ' ><a href='".site_url('setup/detail_user/')."/".$jmlhalaman."'> $jmlhalaman </a></li> " : " ");

                echo "$angka";
                     
                $next=$page+1;
                if ($page == $jmlhalaman){
                    echo "<li class='paginate_button disabled' > <a href='#'> > </a> </li> ";
                }else{
                        echo "<li class='paginate_button ' > <a href='".site_url('setup/detail_user/')."/".$next."'> > </a> </li> ";
                }
                echo"<li class='paginate_button ' > <a href='".site_url('setup/detail_user/')."/".$jmlhalaman."'> >> </a> </li>";
                echo"</ul>";
                ?>
                <?php } ?>
                </div>
            </div>
            <!-- /.table-responsive -->
        </div>
        <!-- /.panel-body -->
    </div>
    <!-- /.panel -->
</div>