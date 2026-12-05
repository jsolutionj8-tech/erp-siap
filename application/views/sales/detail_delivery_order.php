 <h1 class="page-header">Detail Transaksi Delivery Order</h1>
 <h5><a href="<?php echo site_url('sales');?>">Sales</a> / Detail Transaksi Delivery Order</h5>

 <form action="<?php echo site_url('sales/detail_delivery_order');?>" method="POST">
 <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
    <div class="panel panel-default">
        <div class="panel-heading">
            <div class="form-inline">
                <center>
                    <label style="font-size:24px;" class="header-label">Detail Transaksi Delivery Order</label>
                </center>
            </div>
        </div>
        <div class="panel-body">
        	<div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                <a href="<?php echo site_url('sales/trans_delivery_order');?>" class="btn btn-success btn-md">Tambah</a>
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
                            
                            <th>No.</th>
                            <th>PT / SITE.</th>
                            <th>Nomor SO</th>
                            <th>Nomor DO</th>
                            <th>Tgl DO</th>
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
                            $no_do = str_replace('/','_',$data->no_do);
						?>
							<tr>
	                            <td><?php echo $key+1;?></td>
	                            <td><?php echo trim($data->kode_pt).' - '.trim($data->nama_pt);?></td>
	                            <td><?php echo $data->no_so;?></td>
                                <td><?php echo $data->no_do;?></td>
                                <td><?php echo trim($data->tgl_do);?></td>
                                <td>
                                    <center>
                                    <a href="<?php echo site_url('sales/edit_do').'/'.$data->kode_pt.'/'.$no_do;?>" class="editBio" title="Edit">
                                        <p class="fa fa-th-list"></p>
                                    </a>
                                    </center>
                                </td>
                                <?php if (strlen($data->id_periksa) > 0 && strlen($data->id_setuju) > 0) { ?>
<!--                                 <td>
                                    <center>
                                        <a href="<?php echo site_url('sales/cetak_do').'/'.$data->kode_pt.'/'.$no_do;?>" title="Cetak" target="_blank"> 
                                            <p class="fa fa-print"></p>
                                        </a>
                                    </center>
                                </td> -->
                                <?php }else{ ?>
<!--                                 <td>
                                    <center>
                                        <a href="#" title="Cetak" onclick="alert('Periksa atau Setujui Belum Lengkap');">
                                            <p class="fa fa-print"></p>
                                        </a>
                                    </center>
                                </td> -->
                                <?php } ?>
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
                    echo"<li class='paginate_button ' ><a href='".site_url('sales/detail_delivery_order/1')."/".$search."'> << </a></li>";
                    $previous=$page-1;
                    if ($page == 1){
                        echo"<li class='paginate_button disabled' ><a href='#'> < </a></li>  ";  
                    }else{
                         echo"<li class='paginate_button ' ><a href='".site_url('sales/detail_delivery_order/')."/".$previous."/".$search."'> < </a></li>  ";
                    }
                    
                    $angka=($page > 3 ? " <li class='divide'> <a href=''> ... </a></li> " : " ");
                    for($i=$page-2;$i<$page;$i++)
                    {
                      if ($i < 1) 
                          continue;
                      $angka .= "<li class='paginate_button ' ><a href='".site_url('sales/detail_delivery_order/')."/".$i."/".$search."'> $i </a></li> ";
                    }


                    $angka .= " <li class='paginate_button active '  STYLE='background-color: #BFB8BB; color:white;'  ><a href='".site_url('sales/detail_delivery_order/')."/".$page."/".$search."'> $page </a></li> ";
                    for($i=$page+1;$i<($page+3);$i++)
                    {
                      if ($i > $jmlhalaman) 
                          break;
                      $angka .= "<li class='paginate_button'  ><a href='".site_url('sales/detail_delivery_order/')."/".$i."/".$search."'> $i </a></li> ";
                    }

                    $angka .= ($page+2<$jmlhalaman ? " <li class='divide'> <a href=''> ... </a></li>  
                              <li class='paginate_button ' ><a href='".site_url('sales/detail_delivery_order/')."/".$jmlhalaman."/".$search."'> $jmlhalaman </a></li> " : " ");

                    echo "$angka";
                         
                    $next=$page+1;
                    if ($page == $jmlhalaman){
                        echo "<li class='paginate_button disabled' > <a href='#'> > </a> </li> ";
                    }else{
                            echo "<li class='paginate_button ' > <a href='".site_url('sales/detail_delivery_order/')."/".$next."/".$search."'> > </a> </li> ";
                    }
                    echo"<li class='paginate_button ' > <a href='".site_url('sales/detail_delivery_order/')."/".$jmlhalaman."/".$search."'> >> </a> </li>";
                    echo"</ul>";        
                ?>
			</div>
        </div>
    </div>
</div> 

<div class="modal fade" id="global-modal" tabindex="-1" role="dialog" aria-labelledby="global-modal-label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="global-modal-label">Filter</h4>
            </div>
            <div id="modal-container">
                <div class="modal-body" style="height:130px; cursor:pointer;">
                    <table  class="table" id="tbl-global-id">
                        <tbody id="row-global-id">
                        <tr>
                            <td style="width:140px;"><label style="padding-top:5px;">Calendar</label></td>
                            <td style="width:10px;"><label>:</label></td>
                            <td>
                                <input id="input-date" name="input-date" class="form-control" style="width:140px;" value="<?php echo date('d/m/Y'); ?>"/>  
                            </td>
                        </tr>
                        <tr>
                            <td style="width:140px;"><label style="padding-top:5px;">Status Aktivitas</label></td>
                            <td style="width:10px;"><label>:</label></td>
                            <td>
                                <div class="form-group">
                                    <label class="radio-inline">
                                        <input type="radio" name="optionsRadioStatus" id="optionsRadiosInline1" value="1" checked>Tidak
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="optionsRadioStatus" id="optionsRadiosInline2" value="2">Ya
                                    </label>
                                    <input type="text" id="statusGaji" name="statusGaji" value="1" style="display:none"; />
                                </div>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary" id="btn-cari">Cari</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
</form>