<style>
.datepicker{z-index:1151 !important;}
</style>
 <h1 class="page-header">List Sortasi</h1>
  <form action="<?php echo site_url('pabrik/detail_sortasi');?>" method="POST">
 <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
    <div class="panel panel-default">
        <div class="panel-heading">
            <div class="form-inline">
                <center>
                    <label style="font-size:24px;" class="header-label">List Sortasi</label>
                </center>
            </div>
        </div>
        <div class="panel-body">
        	<div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                <a href="<?php echo site_url('pabrik/trans_sortasi');?>" class="btn btn-success btn-md">Tambah</a>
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
                            <th class="centering" style="width:250px;">PT / SITE.</th>
                            <th class="centering" style="width:320px;">NO. Tiket</th>
                            <th class="centering" style="width:320px;">NO. Sortasi</th>
                            <th class="centering" style="width:320px;">Total potongan</th>
                            <th class="centering" style="width:120px;">Tanggal</th>
                            <th class="centering" style="width:80px;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                    	<?php
                    	// Show data
                        $results= array();
                     	if (count($results)>0){
						   foreach ($results as $key=>$data) {
							 //   $noreg = str_replace('/','_',$data->noreg);
						?>
							<tr>
	                            <td class="centering"><?php // echo trim($data->kode_pt).' - '.trim($data->nama_pt);?></td>
	                            <td class="centering"><?php // echo $data->noreg;?></td>
                                <td class="centering"><?php // echo trim($data->tgl);?></td>
                                <td class="centering"><?php // echo trim($data->tgl);?></td>
                                <td class="centering"><?php // echo trim($data->tgl);?></td>
                                
                                <td>
                                    <center>
                                    <a href="<?php // echo site_url('landclear/edit_dpl').'/'.$data->kode_pt.'/'.$noreg.'';?>" class="editBio" title="Edit">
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
                    // echo"<ul class='pagination' >";
                    // echo"<li class='paginate_button ' ><a href='".site_url('landclear/detail_permohonan_dana/1')."'> << </a></li>";
                    // $previous=$page-1;
                    // if ($page == 1){
                    //     echo"<li class='paginate_button disabled' ><a href='#'> < </a></li>  ";  
                    // }else{
                    //      echo"<li class='paginate_button ' ><a href='".site_url('landclear/detail_permohonan_dana/')."/".$previous."'> < </a></li>  ";
                    // }
                    
                    // $angka=($page > 3 ? " <li class='divide'> <a href=''> ... </a></li> " : " ");
                    // for($i=$page-2;$i<$page;$i++)
                    // {
                    //   if ($i < 1) 
                    //       continue;
                    //   $angka .= "<li class='paginate_button ' ><a href='".site_url('landclear/detail_permohonan_dana/')."/".$i."'> $i </a></li> ";
                    // }


                    // $angka .= " <li class='paginate_button active '  STYLE='background-color: #BFB8BB; color:white;'  ><a href='".site_url('landclear/detail_permohonan_dana/')."/".$page."'> $page </a></li> ";
                    // for($i=$page+1;$i<($page+3);$i++)
                    // {
                    //   if ($i > $jmlhalaman) 
                    //       break;
                    //   $angka .= "<li class='paginate_button'  ><a href='".site_url('landclear/detail_permohonan_dana/')."/".$i."'> $i </a></li> ";
                    // }

                    // $angka .= ($page+2<$jmlhalaman ? " <li class='divide'> <a href=''> ... </a></li>  
                    //           <li class='paginate_button ' ><a href='".site_url('landclear/detail_permohonan_dana/')."/".$jmlhalaman."'> $jmlhalaman </a></li> " : " ");

                    // echo "$angka";
                         
                    // $next=$page+1;
                    // if ($page == $jmlhalaman){
                    //     echo "<li class='paginate_button disabled' > <a href='#'> > </a> </li> ";
                    // }else{
                    //         echo "<li class='paginate_button ' > <a href='".site_url('landclear/detail_permohonan_dana/')."/".$next."'> > </a> </li> ";
                    // }
                    // echo"<li class='paginate_button ' > <a href='".site_url('landclear/detail_permohonan_dana/')."/".$jmlhalaman."'> >> </a> </li>";
                    // echo"</ul>";        
                ?>
			</div>
        </div>
    </div>
</div> 
</form>