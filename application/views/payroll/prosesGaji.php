
 <h1 class="page-header">Proses Gaji</h1>
 <h5><a href="<?php echo site_url('payroll');?>">Payroll</a> / Proses Gaji</h5>
 <div class="col-xs-12">
    <div class="panel panel-default">
        <div class="panel-heading">
            <center><label>List Proses Gaji</label></center>
        </div>
        <div class="panel-body">
        	<div class="col-xs-6">
        		<a href="<?php echo site_url('payroll/formProsesGaji');?>" class="btn btn-success btn-md">Proses Gaji</a>
        	</div>
        	<div class="col-xs-6">
                 <form action="<?php echo site_url('payroll/prosesGaji');?>" method="POST">
	        	<div class="input-group custom-search-form">
                   
	                <input type="text" class="form-control" placeholder="Search..." name="filter" value="<?php if (isset($search)) {echo $search;}?>">
	                <span class="input-group-btn">
	                <button class="btn btn-default" type="submit">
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

                <table class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            
                            <th>No. BA</th>
                            <th>Periode Awal</th>
                            <th>Periode Akhir</th>
                            <th>Tgl. BA</th>
                            <th>Status Aktifitas</th>  
                            <th>Status Closing</th>                           
                            <th colspan = "3">
                                <center>Aksi</center>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                    	<?php
                    	// Show data
                    	if ($results != ""){
						foreach ($results as $data) {
						?>
							<tr>
	                            
	                            <td><?php echo $data->no_ba;?></td>
	                            <td><?php echo $data->periode_awalx;?></td>
                                <td><?php echo $data->periode_akhirx;?></td>
                                <td><?php echo $data->tgl_ba;?></td>
                                <td><?php echo $data->status_gaji == '1' ? 'Tidak' : 'Ya';?></td>
                                <td><?php echo $data->status_closing == '1' ? 'Tidak' : 'Ya';?></td>
	                            
                              
                                <td>
                                     <center>
                                        <a href="<?php echo site_url('payroll/editFormGaji').'/'.str_replace('/','_',$data->no_ba);?>" class="editBio" title="Edit">
                                            <p class="fa fa-th-list"></p>
                                        </a>
                                     </center>
                                </td>
                                 
	                        </tr>
						<?php
						}}else{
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
                echo"<li class='paginate_button ' ><a href='".site_url('payroll/prosesGaji/1')."/".$search."'> << </a></li>";
                $previous=$page-1;
                if ($page == 1){
                    echo"<li class='paginate_button disabled' ><a href='#'> < </a></li>  ";  
                }else{
                     echo"<li class='paginate_button ' ><a href='".site_url('payroll/prosesGaji/')."/".$previous."/".$search."'> < </a></li>  ";
                }
                
                $angka=($page > 3 ? " <li class='divide'> <a href=''> ... </a></li> " : " ");
                for($i=$page-2;$i<$page;$i++)
                {
                  if ($i < 1) 
                      continue;
                  $angka .= "<li class='paginate_button ' ><a href='".site_url('payroll/prosesGaji/')."/".$i."/".$search."'> $i </a></li> ";
                }


                $angka .= " <li class='paginate_button active '  STYLE='background-color: #BFB8BB; color:white;'  ><a href='".site_url('payroll/prosesGaji/')."/".$page."/".$search."'> $page </a></li> ";
                for($i=$page+1;$i<($page+3);$i++)
                {
                  if ($i > $jmlhalaman) 
                      break;
                  $angka .= "<li class='paginate_button'  ><a href='".site_url('payroll/prosesGaji/')."/".$i."/".$search."'> $i </a></li> ";
                }

                $angka .= ($page+2<$jmlhalaman ? " <li class='divide'> <a href=''> ... </a></li>  
                          <li class='paginate_button ' ><a href='".site_url('payroll/prosesGaji/')."/".$jmlhalaman."/".$search."'> $jmlhalaman </a></li> " : " ");

                echo "$angka";
                     
                $next=$page+1;
                if ($page == $jmlhalaman){
                    echo "<li class='paginate_button disabled' > <a href='#'> > </a> </li> ";
                }else{
                        echo "<li class='paginate_button ' > <a href='".site_url('payroll/prosesGaji/')."/".$next."/".$search."'> > </a> </li> ";
                }
                echo"<li class='paginate_button ' > <a href='".site_url('payroll/prosesGaji/')."/".$jmlhalaman."/".$search."'> >> </a> </li>";
                echo"</ul>";
                ?>
				</div>
         
            <!-- /.table-responsive -->
        </div>
        <!-- /.panel-body -->
    </div>
    <!-- /.panel -->
</div> 
