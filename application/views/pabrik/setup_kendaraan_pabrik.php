<style>
.datepicker{z-index:1151 !important;}
</style>
 <h1 class="page-header">Setup Kendaraan Pabrik</h1>
 <h5><a href="<?php echo site_url('pabrik');?>">Pabrik</a> / Setup Kendaraan Pabrik</h5>

 <form action="<?php echo site_url('pabrik/edit_setup_mesin_pabrik');?>" method="POST">
 <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
    <div class="panel panel-default">
        <div class="panel-heading">
            <div class="form-inline">
                <center>
                    <label style="font-size:24px;" class="header-label">Setup Kendaraan Pabrik</label>
                </center>
            </div>
        </div>
        <div class="panel-body">
            <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                <a href="<?php echo site_url('pabrik/form_setup_kendaraan_pabrik');?>" class="btn btn-success btn-md">Tambah</a>
            </div>
            <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                <div class="input-group custom-search-form">
                    <input type="text" class="form-control" placeholder="Search..." name="filter">
                    <span class="input-group-btn">
                        <button class="btn btn-default" type="submit">
                            <i class="fa fa-search"></i>
                        </button>
                    </span>
                </div>
            </div>
        </div>
        <!-- /.panel-heading -->
        <div class="panel-body">
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th class="centering">Kode PT</th>
                            <th>No Asset</th>
                            <th>Nama Alat</th>
                            <th>Kategori</th>
                            <th>Tanggal</th>
                            <th>No.Serie</th>
                            <th>No.Polisi</th>
                            <th>No.Mesin</th>
                            <th>Merek</th>
                            <th colspan = "2">
                                <center>Aksi</center>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Show data
                        if (count($results)>0){
                          foreach ($results as $key=>$data) {
                        ?>
                            <tr>
                                <td class="centering"><?php echo trim($data->kode_pt);?></td>
                                <td><?php echo $data->no;?></td>
                                <td><?php echo $data->nama_alat;?></td>
                                <td><?php echo $data->kategori;?></td>
                                <td><?php echo $data->tanggal;?></td>
                                <td><?php echo $data->no_seri;?></td>
                                <td><?php echo $data->no_polisi;?></td>
                                <td><?php echo $data->no_mesin;?></td>
                                <td><?php echo $data->merek;?></td>
                                <td>
                                    <center>
                                    <a href="<?php echo site_url('pabrik/edit_setup_kendaraan_pabrik').'/'.str_replace('/','_',$data->no);?>" class="editBio" title="Edit">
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
                                <td colspan="7"> Data tidak ditemukan...</td>
                            </tr> 
                        <?php } ?>                        
                    </tbody>
                </table>
                <?php
                    echo"<ul class='pagination' >";
                    echo"<li class='paginate_button ' ><a href='".site_url('pabrik/edit_setup_mesin_pabrik/1')."'> << </a></li>";
                    $previous=$page-1;
                    if ($page == 1){
                        echo"<li class='paginate_button disabled' ><a href='#'> < </a></li>  ";  
                    }else{
                         echo"<li class='paginate_button ' ><a href='".site_url('pabrik/edit_setup_mesin_pabrik/')."/".$previous."'> < </a></li>  ";
                    }
                    
                    $angka=($page > 3 ? " <li class='divide'> <a href=''> ... </a></li> " : " ");
                    for($i=$page-2;$i<$page;$i++)
                    {
                      if ($i < 1) 
                          continue;
                      $angka .= "<li class='paginate_button ' ><a href='".site_url('pabrik/edit_setup_mesin_pabrik/')."/".$i."'> $i </a></li> ";
                    }


                    $angka .= " <li class='paginate_button active '  STYLE='background-color: #BFB8BB; color:white;'  ><a href='".site_url('pabrik/edit_setup_mesin_pabrik/')."/".$page."'> $page </a></li> ";
                    for($i=$page+1;$i<($page+3);$i++)
                    {
                      if ($i > $jmlhalaman) 
                          break;
                      $angka .= "<li class='paginate_button'  ><a href='".site_url('pabrik/edit_setup_mesin_pabrik/')."/".$i."'> $i </a></li> ";
                    }

                    $angka .= ($page+2<$jmlhalaman ? " <li class='divide'> <a href=''> ... </a></li>  
                              <li class='paginate_button ' ><a href='".site_url('pabrik/edit_setup_mesin_pabrik/')."/".$jmlhalaman."'> $jmlhalaman </a></li> " : " ");

                    echo "$angka";
                         
                    $next=$page+1;
                    if ($page == $jmlhalaman){
                        echo "<li class='paginate_button disabled' > <a href='#'> > </a> </li> ";
                    }else{
                            echo "<li class='paginate_button ' > <a href='".site_url('pabrik/edit_setup_mesin_pabrik/')."/".$next."'> > </a> </li> ";
                    }
                    echo"<li class='paginate_button ' > <a href='".site_url('pabrik/edit_setup_mesin_pabrik/')."/".$jmlhalaman."'> >> </a> </li>";
                    echo"</ul>";        
                ?>
            </div>
        </div>
    </div>
</div> 
</form>