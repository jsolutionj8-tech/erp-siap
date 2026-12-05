 <script type="text/javascript" src="<?php echo base_url();?>js/biodata.js"></script>
 <script type="text/javascript" src="<?php echo base_url();?>js/popup_payroll.js"></script>
 <h1 class="page-header">Biodata</h1>
 <h5><a href="<?php echo site_url('payroll');?>">Payroll</a> / Biodata</h5>
 <div class="col-lg-12">
    <div class="panel panel-default">
        <div class="panel-heading">
            <center><label>Master Biodata</center></label> 
        </div>
        <div class="panel-body">
        	<div class="col-lg-6 col-md-4">
        		<button class="btn btn-success btn-md" data-toggle="modal" data-target="#myModal" id="tambah" title="Tambah master biodata">
                    Tambah
                </button>
                <!-- Modal -->
                <?php include("formBio.php");?>
        	</div>
        	<div class="col-lg-6 col-md-8">
                <form action="<?php echo site_url('payroll/biodata');?>" method="POST">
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
                            
                            <th>NPK</th>
                            <th>Nama</th>
                            <th>Jabatan</th>
                            <th colspan = "3">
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
                                
                                <td><?php echo $data->no_npk;?></td>
                                <td><?php echo $data->nama;?></td>
                                <td><?php echo $data->nama_jabatan;?></td>
                                <td>
                                    <center>
                                        <a href="<?php echo site_url('payroll/delete_bio').'/'.$data->no_npk.'/'.$data->kode_pt;?>" onClick="return confirm('Apakah anda yakin akan menghapus data ini?')" title="Hapus"> 
                                            <p class="fa fa-trash-o"></p>
                                        </a>
                                    </center>
                                </td>
                                <td>
                                     <center>
                                        <a href="#" name="<?php echo site_url('payroll/detail_info_bio').'/'.$data->no_npk.'/'.$data->kode_pt;?>" class="editBio" title="Edit">
                                            <p class="fa fa-th-list"></p>
                                        </a>
                                     </center>
                                </td>
                                 <td>
                                    <center>
                                        <a href="<?php echo site_url('payroll/cetak').'/'.$data->no_npk.'/'.$data->kode_pt;?>" target="_blank"title="Cetak master biodata"> 
                                            <p class="fa fa-print"></p>
                                            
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
                echo"<li class='paginate_button ' ><a href='".site_url('payroll/biodata/1')."/".$search."'> << </a></li>";
                $previous=$page-1;
                if ($page == 1){
                    echo"<li class='paginate_button disabled' ><a href='#'> < </a></li>  ";  
                }else{
                     echo"<li class='paginate_button ' ><a href='".site_url('payroll/biodata/')."/".$previous."/".$search."'> < </a></li>  ";
                }
                
                $angka=($page > 3 ? " <li class='divide'> <a href=''> ... </a></li> " : " ");
                for($i=$page-2;$i<$page;$i++)
                {
                  if ($i < 1) 
                      continue;
                  $angka .= "<li class='paginate_button ' ><a href='".site_url('payroll/biodata/')."/".$i."/".$search."'> $i </a></li> ";
                }


                $angka .= " <li class='paginate_button active '  STYLE='background-color: #BFB8BB; color:white;'  ><a href='".site_url('payroll/biodata/')."/".$page."/".$search."'> $page </a></li> ";
                for($i=$page+1;$i<($page+3);$i++)
                {
                  if ($i > $jmlhalaman) 
                      break;
                  $angka .= "<li class='paginate_button'  ><a href='".site_url('payroll/biodata/')."/".$i."/".$search."'> $i </a></li> ";
                }

                $angka .= ($page+2<$jmlhalaman ? " <li class='divide'> <a href=''> ... </a></li>  
                          <li class='paginate_button ' ><a href='".site_url('payroll/biodata/')."/".$jmlhalaman."/".$search."'> $jmlhalaman </a></li> " : " ");

                echo "$angka";
                     
                $next=$page+1;
                if ($page == $jmlhalaman){
                    echo "<li class='paginate_button disabled' > <a href='#'> > </a> </li> ";
                }else{
                        echo "<li class='paginate_button ' > <a href='".site_url('payroll/biodata/')."/".$next."/".$search."'> > </a> </li> ";
                }
                echo"<li class='paginate_button ' > <a href='".site_url('payroll/biodata/')."/".$jmlhalaman."/".$search."'> >> </a> </li>";
                echo"</ul>";
                ?>
				</div>
         
            <!-- /.table-responsive -->
        </div>
        <!-- /.panel-body -->
    </div>
    <!-- /.panel -->
</div> 
