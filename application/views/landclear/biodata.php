 <script type="text/javascript" src="<?php echo base_url();?>js/biodata.js"></script>
 <h1 class="page-header">Biodata</h1>
 <h5><a href="<?php echo site_url('landclear');?>">landclear</a> / Biodata</h5>
 <div class="col-lg-12">
    <div class="panel panel-default">
        <div class="panel-heading">
            <center><label>Master Biodata Pemilik Lahan</center></label> 
        </div>
        <div class="panel-body">
        	<div class="col-lg-6 col-md-4">
                <a href="<?php echo site_url('landclear/form_biodata_pemilik');?>" class="btn btn-success btn-md">Tambah</a>
            </div>
        	<div class="col-lg-6 col-md-8">
                <form action="<?php echo site_url('landclear/biodata');?>" method="POST">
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
        <!-- /.panel-heading -->
        <div class="panel-body">
            <div class="table-responsive">

                <table class="table table-striped table-bordered table-hover" >
                    <thead>
                        <tr>
                            
                            <th>KTP</th>
                            <th>Nama</th>
                            <th>
                                <center>Aksi</center>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                    	<?php
                    	// Show data
                       
                        if (count($results[0]) > 0){
                            foreach ($results as $data) {
                        ?>
                            <tr>
                                
                                <td><?php echo $data->no_ktp;?></td>
                                <td><?php echo $data->nama;?></td>
                                <td>
                                     <center>
                                        <a href="<?php echo site_url('landclear/editFormbio').'/'.$data->kode_pt.'/'.$data->no_ktp;?>" name="" class="editBio" title="Edit">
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
                            <?php
                        }
						    ?>                 
                    </tbody>
                </table>
     
				<?php
                echo"<ul class='pagination' >";
                echo"<li class='paginate_button ' ><a href='".site_url('landclear/biodata/1')."'> << </a></li>";
                $previous=$page-1;
                if ($page == 1){
                    echo"<li class='paginate_button disabled' ><a href='#'> < </a></li>  ";  
                }else{
                     echo"<li class='paginate_button ' ><a href='".site_url('landclear/biodata/')."/".$previous."'> < </a></li>  ";
                }
                
                $angka=($page > 3 ? " <li class='divide'> <a href=''> ... </a></li> " : " ");
                for($i=$page-2;$i<$page;$i++)
                {
                  if ($i < 1) 
                      continue;
                  $angka .= "<li class='paginate_button ' ><a href='".site_url('landclear/biodata/')."/".$i."'> $i </a></li> ";
                }


                $angka .= " <li class='paginate_button active '  STYLE='background-color: #BFB8BB; color:white;'  ><a href='".site_url('landclear/biodata/')."/".$page."'> $page </a></li> ";
                for($i=$page+1;$i<($page+3);$i++)
                {
                  if ($i > $jmlhalaman) 
                      break;
                  $angka .= "<li class='paginate_button'  ><a href='".site_url('landclear/biodata/')."/".$i."'> $i </a></li> ";
                }

                $angka .= ($page+2<$jmlhalaman ? " <li class='divide'> <a href=''> ... </a></li>  
                          <li class='paginate_button ' ><a href='".site_url('landclear/biodata/')."/".$jmlhalaman."'> $jmlhalaman </a></li> " : " ");

                echo "$angka";
                     
                $next=$page+1;
                if ($page == $jmlhalaman){
                    echo "<li class='paginate_button disabled' > <a href='#'> > </a> </li> ";
                }else{
                        echo "<li class='paginate_button ' > <a href='".site_url('landclear/biodata/')."/".$next."'> > </a> </li> ";
                }
                echo"<li class='paginate_button ' > <a href='".site_url('landclear/biodata/')."/".$jmlhalaman."'> >> </a> </li>";
                echo"</ul>";
                ?>
				</div>
         
            <!-- /.table-responsive -->
        </div>
        <!-- /.panel-body -->
    </div>
    <!-- /.panel -->
</div> 
