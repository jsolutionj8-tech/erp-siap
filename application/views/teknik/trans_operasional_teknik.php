<style>
.datepicker{z-index:1151 !important;}
</style>

<h1 class="page-header">Transaksi Opersional Teknik</h1>
<h5><a href="<?php echo site_url('teknik');?>">Teknik</a> / Transaksi Opersional Teknik</h5>

<form action="<?php echo site_url('teknik/trans_operasional_teknik');?>" method="POST">
<div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
    <div class="panel panel-default">
        <div class="panel-heading">
           <div class="form-inline">
                <center>
                    <label style="font-size:24px;" class="header-label">Transaksi Opersional Teknik</label>
                </center>
            </div>
        </div>
        <div>
            <input id="input-days" type="text" value="" style="display:none;" />
        </div>
        <div class="panel-body">
            <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                <a href="<?php echo site_url('teknik/form_operasional_teknik');?>" class="btn btn-success btn-md">Tambah</a>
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
                            <th class="centering">PT/SITE</th>
                            <th class="centering">Kode Asset</th>
                            <th>Nama Asset</th>
                            <th class="centering">Tanggal</th>
                            <th colspan = "2">
                                <center>Aksi</center>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Show data
                        if ($results != ""){
            
                        foreach ($results as $data) {
                                $tgl_transaksi = str_replace('/','_',$data->tgl_transaksi);
                        ?>
                            <tr>
                                
                                <td class="centering"><?php echo $data->kode_pt;?></td>
                                <td><?php echo trim($data->no_asset);?></td>
                                <td><?php echo $data->nama_barang;?></td>
                           
                                <td class="centering"><?php echo trim($data->tgl_transaksi);?></td>
                                <td>
                                    <center>
                                    <a href="<?php echo site_url('teknik/edit_operasional_teknik').'/'.$data->kode_pt.'/'.$data->no_asset.'/'.$tgl_transaksi;?>" class="editBio" title="Edit">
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
                        <?php } ?>                        
                    </tbody>
                </table>
                <?php
                echo"<ul class='pagination' >";
                echo"<li class='paginate_button ' ><a href='".site_url('teknik/trans_operasional_teknik/1')."/".$search."'> << </a></li>";
                $previous=$page-1;
                if ($page == 1){
                    echo"<li class='paginate_button disabled' ><a href='#'> < </a></li>  ";  
                }else{
                     echo"<li class='paginate_button ' ><a href='".site_url('teknik/trans_operasional_teknik/')."/".$previous."/".$search."'> < </a></li>  ";
                }
                
                $angka=($page > 3 ? " <li class='divide'> <a href=''> ... </a></li> " : " ");
                for($i=$page-2;$i<$page;$i++)
                {
                  if ($i < 1) 
                      continue;
                  $angka .= "<li class='paginate_button ' ><a href='".site_url('teknik/trans_operasional_teknik/')."/".$i."/".$search."'> $i </a></li> ";
                }


                $angka .= " <li class='paginate_button active '  STYLE='background-color: #BFB8BB; color:white;'  ><a href='".site_url('teknik/trans_operasional_teknik/')."/".$page."/".$search."'> $page </a></li> ";
                for($i=$page+1;$i<($page+3);$i++)
                {
                  if ($i > $jmlhalaman) 
                      break;
                  $angka .= "<li class='paginate_button'  ><a href='".site_url('teknik/trans_operasional_teknik/')."/".$i."/".$search."'> $i </a></li> ";
                }

                $angka .= ($page+2<$jmlhalaman ? " <li class='divide'> <a href=''> ... </a></li>  
                          <li class='paginate_button ' ><a href='".site_url('teknik/trans_operasional_teknik/')."/".$jmlhalaman."/".$search."'> $jmlhalaman </a></li> " : " ");

                echo "$angka";
                     
                $next=$page+1;
                if ($page == $jmlhalaman){
                    echo "<li class='paginate_button disabled' > <a href='#'> > </a> </li> ";
                }else{
                        echo "<li class='paginate_button ' > <a href='".site_url('teknik/trans_operasional_teknik/')."/".$next."/".$search."'> > </a> </li> ";
                }
                echo"<li class='paginate_button ' > <a href='".site_url('teknik/trans_operasional_teknik/')."/".$jmlhalaman."/".$search."'> >> </a> </li>";
                echo"</ul>";
                ?>
                </div>
         
            <!-- /.table-responsive -->
        </div>
        <!-- /.panel-body -->
    </div>
    <!-- /.panel -->
</div>
