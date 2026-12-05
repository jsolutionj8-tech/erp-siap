 <script type="text/javascript" src="<?php echo base_url();?>js/invoice.js"></script>
 <h1 class="page-header">Transfer Dana</h1>
 <h5><a href="<?php echo site_url('sales');?>">Accounting</a> / Transfer Dana</h5>
 <div class="col-lg-12">
    <div class="panel panel-default">
        <div class="panel-heading">
            <center><label>Transfer Dana</label><center>
        </div>
        <div class="panel-body">
            <div class="col-lg-6 col-md-4">
                <a href="<?php echo site_url('accounting/form_transfer_dana');?>" class="btn btn-success btn-md">Tambah</a>
            </div>
            <div class="col-lg-6 col-md-8">
                 <form action="<?php echo site_url('accounting/transfer_dana');?>" method="POST">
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
                 
                            <th>Nama PT</th>
                            <th>Nama PT Tujuan</th>
                            <th>No. Transaksi</th>
                            <th>Tgl. Transaksi</th>
                            <th>Keterangan</th>
                            <th>Total</th>
                            
                            <th colspan = "2">
                                <center>Aksi</center>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Show data
                        if ($results != ""){
                        $j=0;    
                        foreach ($results as $data) {
                        ?>
                            <tr>
                          
                                <td><?php echo $data->nama_pt;?></td>
                                <td><?php echo $data->nama_pt_tujuan;?></td>
                                <td><?php echo $data->no_transaksi;?></td>
                                <td><?php echo $data->tgl_transaksi;?></td>
                                <td><?php echo $data->keterangan_pengeluaran;?></td>
                                <td><?php echo number_format($data->total,'0',',','.');?></td>
                                
                              
                                <td>
                                     <center>
                                        <a href="<?php echo site_url('accounting/editFormTransferDana').'/'.$data->kode_pt.'/'.str_replace('/','_',$data->no_transaksi)?>" class="editBio" title="Edit">
                                            <p class="fa fa-th-list"></p>
                                        </a>
                                     </center>
                                </td>
                            </tr>
                        <?php
                        $j++;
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
                echo"<li class='paginate_button ' ><a href='".site_url('accounting/transfer_dana/1')."/".$search."'> << </a></li>";
                $previous=$page-1;
                if ($page == 1){
                    echo"<li class='paginate_button disabled' ><a href='#'> < </a></li>  ";  
                }else{
                     echo"<li class='paginate_button ' ><a href='".site_url('accounting/transfer_dana/')."/".$previous."/".$search."'> < </a></li>  ";
                }
                
                $angka=($page > 3 ? " <li class='divide'> <a href=''> ... </a></li> " : " ");
                for($i=$page-2;$i<$page;$i++)
                {
                  if ($i < 1) 
                      continue;
                  $angka .= "<li class='paginate_button ' ><a href='".site_url('accounting/transfer_dana/')."/".$i."/".$search."'> $i </a></li> ";
                }


                $angka .= " <li class='paginate_button active '  STYLE='background-color: #BFB8BB; color:white;'  ><a href='".site_url('accounting/transfer_dana/')."/".$page."/".$search."/".$search."'> $page </a></li> ";
                for($i=$page+1;$i<($page+3);$i++)
                {
                  if ($i > $jmlhalaman) 
                      break;
                  $angka .= "<li class='paginate_button'  ><a href='".site_url('accounting/transfer_dana/')."/".$i."/".$search."'> $i </a></li> ";
                }

                $angka .= ($page+2<$jmlhalaman ? " <li class='divide'> <a href=''> ... </a></li>  
                          <li class='paginate_button ' ><a href='".site_url('accounting/transfer_dana/')."/".$jmlhalaman."/".$search."'> $jmlhalaman </a></li> " : " ");

                echo "$angka";
                     
                $next=$page+1;
                if ($page == $jmlhalaman){
                    echo "<li class='paginate_button disabled' > <a href='#'> > </a> </li> ";
                }else{
                        echo "<li class='paginate_button ' > <a href='".site_url('accounting/transfer_dana/')."/".$next."/".$search."'> > </a> </li> ";
                }
                echo"<li class='paginate_button ' > <a href='".site_url('accounting/transfer_dana/')."/".$jmlhalaman."/".$search."'> >> </a> </li>";
                echo"</ul>";
                ?>
                </div>
         
            <!-- /.table-responsive -->
        </div>
        <!-- /.panel-body -->
    </div>
    <!-- /.panel -->
</div> 
