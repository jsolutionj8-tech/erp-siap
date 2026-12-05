 <script type="text/javascript" src="<?php echo base_url();?>js/biodata.js"></script>
 <h1 class="page-header">Penyesuaian Cuti</h1>
 <h5><a href="<?php echo site_url('payroll');?>">Payroll</a> / Penyesuaian Cuti</h5>
 <div class="col-lg-12">
    <div class="panel panel-default">
        <div class="panel-heading">
            <center><label>Penyesuaian Cuti</center></label> 
        </div>
        <div class="panel-body">
        	<div class="col-lg-6 col-md-4">
        		<a href="<?php echo site_url('payroll/form_adj_cuti');?>" class="btn btn-success btn-md">Tambah</a>
        	</div>
        	<div class="col-lg-6 col-md-8">
                <form action="<?php echo site_url('payroll/adj_cuti');?>" method="POST">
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
                            
                            <th style="width:65px;text-align:center">No. </th>
                            <th>PT / SITE.</th>
                            <th>Nomor Dokumen</th>
                            <th>Keterangan</th>
                            <th style="width:88px;text-align:center">
                                <center>Aksi</center>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                    	<?php
                    	// Show data
                       
                        if (count($results[0]) > 0){
                            $i=1;
                            foreach ($results as $data) {
                        ?>
                            <tr>
                                
                                <td style="text-align:center;"><?php echo $i;?></td>
                                <td><?php echo trim($data->kode_pt).' - '.trim($data->nama_pt);?></td>
                                <td><?php echo $data->no_adj_cuti;?></td>
                                <td><?php echo $data->keterangan;?></td>
                                <td>
                                     <center>
                                        <a href="<?php echo site_url('payroll/detail_adjCuti').'/'.$data->kode_pt.'/'.str_replace("/", "_",$data->no_adj_cuti) ?>" class="editBio" title="Edit">
                                            <p class="fa fa-th-list"></p>
                                        </a>
                                     </center>
                                </td>
                            </tr>
                        <?php
                            $i++;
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
                echo"<li class='paginate_button ' ><a href='".site_url('payroll/adj_cuti/1')."/".$search."'> << </a></li>";
                $previous=$page-1;
                if ($page == 1){
                    echo"<li class='paginate_button disabled' ><a href='#'> < </a></li>  ";  
                }else{
                     echo"<li class='paginate_button ' ><a href='".site_url('payroll/adj_cuti/')."/".$previous."/".$search."'> < </a></li>  ";
                }
                
                $angka=($page > 3 ? " <li class='divide'> <a href=''> ... </a></li> " : " ");
                for($i=$page-2;$i<$page;$i++)
                {
                  if ($i < 1) 
                      continue;
                  $angka .= "<li class='paginate_button ' ><a href='".site_url('payroll/adj_cuti/')."/".$i."/".$search."'> $i </a></li> ";
                }


                $angka .= " <li class='paginate_button active '  STYLE='background-color: #BFB8BB; color:white;'  ><a href='".site_url('payroll/cuti_besar/')."/".$page."/".$search."'> $page </a></li> ";
                for($i=$page+1;$i<($page+3);$i++)
                {
                  if ($i > $jmlhalaman) 
                      break;
                  $angka .= "<li class='paginate_button'  ><a href='".site_url('payroll/adj_cuti/')."/".$i."/".$search."'> $i </a></li> ";
                }

                $angka .= ($page+2<$jmlhalaman ? " <li class='divide'> <a href=''> ... </a></li>  
                          <li class='paginate_button ' ><a href='".site_url('payroll/adj_cuti/')."/".$jmlhalaman."/".$search."'> $jmlhalaman </a></li> " : " ");

                echo "$angka";
                     
                $next=$page+1;
                if ($page == $jmlhalaman){
                    echo "<li class='paginate_button disabled' > <a href='#'> > </a> </li> ";
                }else{
                        echo "<li class='paginate_button ' > <a href='".site_url('payroll/adj_cuti/')."/".$next."/".$search."'> > </a> </li> ";
                }
                echo"<li class='paginate_button ' > <a href='".site_url('payroll/adj_cuti/')."/".$jmlhalaman."/".$search."'> >> </a> </li>";
                echo"</ul>";
                ?>
				</div>
         
            <!-- /.table-responsive -->
        </div>
        <!-- /.panel-body -->
    </div>
    <!-- /.panel -->
</div> 
