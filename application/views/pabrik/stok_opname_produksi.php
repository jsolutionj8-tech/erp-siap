<style>
.datepicker{z-index:1151 !important;}
</style>
 <h1 class="page-header">Stok Opname Produksi</h1>
<form action="<?php echo site_url('pabrik/stok_opname_produksi');?>" method="POST">
 <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
    <div class="panel panel-default">
        <div class="panel-heading">
            <div class="form-inline">
                <center>
                    <label style="font-size:24px;" class="header-label">Stok Opname Produksi</label>
                </center>
            </div>
        </div>
        <div class="panel-body">
        	<div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                <a href="<?php echo site_url('pabrik/form_stok_opname');?>" class="btn btn-success btn-md">Tambah</a>
            </div>
        	<div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                <div class="input-group custom-search-form">
                    <input type="text" class="form-control search" placeholder="Search..." name="filter" value="<?php if (isset($search)) {echo $search;}?>">
                    <span class="input-group-btn">
                        <button class="btn btn-default" type="submit" id="search">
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
                            <th style="width:350px;">PT / SITE.</th>
                            <th style="width:350px;">Kode Stok Opname</th>
                            <th style="width:200px;">Tanggal</th>
                            <th >Jenis Produk</th>
                            <th class="centering" style="width:80px;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                    	<?php
                    	// Show data
                     	if (count($result)>0){
						   foreach ($result as $key=>$data) {
							    $kode_stok_opname = str_replace('/','_',$data->kode_stok_opname);
						?>
							<tr>
	                            <td><?php echo trim($data->kode_pt).' - '.trim($data->nama_pt);?></td>
	                            <td><?php echo $data->kode_stok_opname;?></td>
                                <td><?php echo date('d/m/Y', strtotime(trim($data->tgl_stok_opname)));?></td>
                                <td><?php echo ($data->jenis_produk == '1' ? 'Tandan Buah Segar' : ($data->jenis_produk == '2' ? 'CPO' : 'Kernel')); ?></td>
                                <td>
                                    <center>
                                    <a href="<?php  echo site_url('pabrik/edit_stok_opname').'/'.$data->kode_pt.'/'.$kode_stok_opname.'';?>" class="editBio" title="Edit">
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
                                <td colspan="6"> Data tidak ditemukan...</td>
                            </tr> 
                        <?php  } ?>                        
                    </tbody>
                </table>
                <?php
                    echo"<ul class='pagination' >";
                    echo"<li class='paginate_button ' ><a href='".site_url('pabrik/stok_opname_produksi/1')."'> << </a></li>";
                    $previous=$page-1;
                    if ($page == 1){
                        echo"<li class='paginate_button disabled' ><a href='#'> < </a></li>  ";  
                    }else{
                         echo"<li class='paginate_button ' ><a href='".site_url('pabrik/stok_opname_produksi/')."/".$previous."'> < </a></li>  ";
                    }
                    
                    $angka=($page > 3 ? " <li class='divide'> <a href=''> ... </a></li> " : " ");
                    for($i=$page-2;$i<$page;$i++)
                    {
                      if ($i < 1) 
                          continue;
                      $angka .= "<li class='paginate_button ' ><a href='".site_url('pabrik/stok_opname_produksi/')."/".$i."'> $i </a></li> ";
                    }


                    $angka .= " <li class='paginate_button active '  STYLE='background-color: #BFB8BB; color:white;'  ><a href='".site_url('pabrik/stok_opname_produksi/')."/".$page."'> $page </a></li> ";
                    for($i=$page+1;$i<($page+3);$i++)
                    {
                      if ($i > $jmlhalaman) 
                          break;
                      $angka .= "<li class='paginate_button'  ><a href='".site_url('pabrik/stok_opname_produksi/')."/".$i."'> $i </a></li> ";
                    }

                    $angka .= ($page+2<$jmlhalaman ? " <li class='divide'> <a href=''> ... </a></li>  
                              <li class='paginate_button ' ><a href='".site_url('pabrik/stok_opname_produksi/')."/".$jmlhalaman."'> $jmlhalaman </a></li> " : " ");

                    echo "$angka";
                         
                    $next=$page+1;
                    if ($page == $jmlhalaman){
                        echo "<li class='paginate_button disabled' > <a href='#'> > </a> </li> ";
                    }else{
                            echo "<li class='paginate_button ' > <a href='".site_url('pabrik/stok_opname_produksi/')."/".$next."'> > </a> </li> ";
                    }
                    echo"<li class='paginate_button ' > <a href='".site_url('pabrik/stok_opname_produksi/')."/".$jmlhalaman."'> >> </a> </li>";
                    echo"</ul>"; 
                ?>
			</div>
        </div>
    </div>
</div> 
</form>