 <script type="text/javascript" src="<?php echo base_url();?>js/biodata.js"></script>
 <h1 class="page-header">Cuti Besar</h1>
 <h5><a href="<?php echo site_url('payroll');?>">Payroll</a> / Cuti Besar</h5>
 <div class="col-lg-12">
    <div class="panel panel-default">
        <div class="panel-heading">
            <center><label>Cuti Besar</center></label> 
        </div>
        <div class="panel-body">
        	<div class="col-lg-6 col-md-4">
        		<a href="<?php echo site_url('payroll/form_cuti_besar');?>" class="btn btn-success btn-md">Tambah</a>
        	</div>
        	<div class="col-lg-6 col-md-8">
                <form action="<?php echo site_url('payroll/cuti_besar');?>" method="POST">
	        	<div class="input-group custom-search-form">
                   
	                <input type="text" class="form-control search" placeholder="Search..." name="filter" value="<?php if (isset($search)) {echo $search;}?>">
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

                <table class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            
                            <th>No Transaksi</th>
                            <th>Nama</th>
                            <th>Tanggal</th>
                            <th>Nilai</th>
                            <th>Keterangan</th>
                            <th >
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
                                
                                <td><?php echo $data->no_transaksi;?></td>
                                <td><?php echo $data->nama_karyawan;?></td>
                                <td align="center"><?php echo $data->tgl_transaksi;?></td>
                                <td align="right"><?php echo number_format($data->total,0,',','.');?></td>
                                <td align="right"><?php echo $data->keterangan;?></td>
                               
                                <td>
                                     <center>
                                        <a href="<?php echo site_url('payroll/detail_cutibesar').'/'.str_replace("/", "_",$data->no_transaksi) ?>" class="editBio" title="Edit">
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
                echo"<li class='paginate_button ' ><a href='".site_url('payroll/cuti_besar/1')."/".$search."'> << </a></li>";
                $previous=$page-1;
                if ($page == 1){
                    echo"<li class='paginate_button disabled' ><a href='#'> < </a></li>  ";  
                }else{
                     echo"<li class='paginate_button ' ><a href='".site_url('payroll/cuti_besar/')."/".$previous."/".$search."'> < </a></li>  ";
                }
                
                $angka=($page > 3 ? " <li class='divide'> <a href=''> ... </a></li> " : " ");
                for($i=$page-2;$i<$page;$i++)
                {
                  if ($i < 1) 
                      continue;
                  $angka .= "<li class='paginate_button ' ><a href='".site_url('payroll/cuti_besar/')."/".$i."/".$search."'> $i </a></li> ";
                }


                $angka .= " <li class='paginate_button active '  STYLE='background-color: #BFB8BB; color:white;'  ><a href='".site_url('payroll/cuti_besar/')."/".$page."/".$search."'> $page </a></li> ";
                for($i=$page+1;$i<($page+3);$i++)
                {
                  if ($i > $jmlhalaman) 
                      break;
                  $angka .= "<li class='paginate_button'  ><a href='".site_url('payroll/cuti_besar/')."/".$i."/".$search."'> $i </a></li> ";
                }

                $angka .= ($page+2<$jmlhalaman ? " <li class='divide'> <a href=''> ... </a></li>  
                          <li class='paginate_button ' ><a href='".site_url('payroll/cuti_besar/')."/".$jmlhalaman."/".$search."'> $jmlhalaman </a></li> " : " ");

                echo "$angka";
                     
                $next=$page+1;
                if ($page == $jmlhalaman){
                    echo "<li class='paginate_button disabled' > <a href='#'> > </a> </li> ";
                }else{
                        echo "<li class='paginate_button ' > <a href='".site_url('payroll/cuti_besar/')."/".$next."/".$search."'> > </a> </li> ";
                }
                echo"<li class='paginate_button ' > <a href='".site_url('payroll/cuti_besar/')."/".$jmlhalaman."/".$search."'> >> </a> </li>";
                echo"</ul>";
                ?>
				</div>
         
            <!-- /.table-responsive -->
        </div>
        <!-- /.panel-body -->
    </div>
    <!-- /.panel -->
</div> 
