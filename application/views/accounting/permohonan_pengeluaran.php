 <script type="text/javascript" src="<?php echo base_url();?>js/invoice.js"></script>
 <h1 class="page-header">Permohonan Penerimaan / Pengeluaran</h1>
 <h5><a href="<?php echo site_url('sales');?>">Accounting</a> / Permohonan Penerimaan/ Pengeluaran</h5>
 <div class="col-lg-12">
    <div class="panel panel-default">
        <div class="panel-heading">
            <center><label>Permohonan Penerimaan/ Pengeluaran</center></label>
        </div>
        <div class="panel-body">
            <div class="col-lg-6 col-md-4">
                <a href="<?php echo site_url('accounting/form_penerimaan_pengeluaran');?>" class="btn btn-success btn-md">Tambah</a>
            </div>
            <div class="col-lg-6 col-md-8">
                 <form action="<?php echo site_url('accounting/penerimaan_pengeluaran');?>" method="POST" >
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
                 
                            <th class="centering">Lokasi</th>
                            <th>No. Transaksi</th>
                            <th>No. Refrensi</th>
                            <th class="centering">Jenis Transaksi</th>
                        <!--     <th class="centering">Status Bayar</th> -->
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
                          
                                <td class="centering"><?php echo $data->nama_pt;?></td>
                                <td><?php echo $data->no_transaksi;?></td>
                                <td><?php echo $data->no_referensi;?></td>
                                <td class="centering"><?php echo $data->sts_transaksi;?></td>
                                <!-- <td class="centering"><p style="font-weight:bold;"><?php echo $data->sts_bayar;?></p></td> -->
                                <td>
                                     <center>
                                        <a href="<?php echo site_url('accounting/editFormPP').'/'.$data->kode_pt.'/'.str_replace('/','_',$data->no_transaksi)?>" class="editBio" title="Edit">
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
                echo"<li class='paginate_button ' ><a href='".site_url('accounting/penerimaan_pengeluaran/1')."/".$search."'> << </a></li>";
                $previous=$page-1;
                if ($page == 1){
                    echo"<li class='paginate_button disabled' ><a href='#'> < </a></li>  ";  
                }else{
                     echo"<li class='paginate_button ' ><a href='".site_url('accounting/penerimaan_pengeluaran/')."/".$previous."/".$search."'> < </a></li>  ";
                }
                
                $angka=($page > 3 ? " <li class='divide'> <a href=''> ... </a></li> " : " ");
                for($i=$page-2;$i<$page;$i++)
                {
                  if ($i < 1) 
                      continue;
                  $angka .= "<li class='paginate_button ' ><a href='".site_url('accounting/penerimaan_pengeluaran/')."/".$i."/".$search."'> $i </a></li> ";
                }


                $angka .= " <li class='paginate_button active '  STYLE='background-color: #BFB8BB; color:white;'  ><a href='".site_url('accounting/penerimaan_pengeluaran/')."/".$page."/".$search."'> $page </a></li> ";
                for($i=$page+1;$i<($page+3);$i++)
                {
                  if ($i > $jmlhalaman) 
                      break;
                  $angka .= "<li class='paginate_button'  ><a href='".site_url('accounting/penerimaan_pengeluaran/')."/".$i."/".$search."'> $i </a></li> ";
                }

                $angka .= ($page+2<$jmlhalaman ? " <li class='divide'> <a href=''> ... </a></li>  
                          <li class='paginate_button ' ><a href='".site_url('accounting/penerimaan_pengeluaran/')."/".$jmlhalaman."/".$search."'> $jmlhalaman </a></li> " : " ");

                echo "$angka";
                     
                $next=$page+1;
                if ($page == $jmlhalaman){
                    echo "<li class='paginate_button disabled' > <a href='#'> > </a> </li> ";
                }else{
                        echo "<li class='paginate_button ' > <a href='".site_url('accounting/penerimaan_pengeluaran/')."/".$next."/".$search."'> > </a> </li> ";
                }
                echo"<li class='paginate_button ' > <a href='".site_url('accounting/penerimaan_pengeluaran/')."/".$jmlhalaman."/".$search."'> >> </a> </li>";
                echo"</ul>";
                ?>
                </div>
         
            <!-- /.table-responsive -->
        </div>
        <!-- /.panel-body -->
    </div>
    <!-- /.panel -->
</div> 
