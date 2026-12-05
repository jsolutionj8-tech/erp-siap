<style>
.datepicker{z-index:1151 !important;}
</style>

<h1 class="page-header">List Aktivitas Karyawan Bulanan</h1>
<h5><a href="<?php echo site_url('payroll');?>">Payroll</a> / List Aktivitas Karyawan Bulanan</h5>

<form action="<?php echo site_url('payroll/detail_transaksi_bulanan');?>" method="POST">
<div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
    <div class="panel panel-default">
        <div class="panel-heading">
           <div class="form-inline">
                <center>
                    <label style="font-size:24px;" class="header-label">List Absensi Karyawan</label>
                </center>
            </div>
        </div>
        <div>
            <input id="input-days" type="text" value="" style="display:none;" />
        </div>
        <div class="panel-body">
            <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                <a href="<?php echo site_url('payroll/trans_bulanan_karyawan');?>" class="btn btn-success btn-md">Tambah</a>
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
                            <th>Nama Site</th>
                            <th class="centering">Mandor</th>
                            <th>Nama Mandor</th>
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
                                $tgl_register = str_replace('/','_',$data->tgl_register);
                        ?>
                            <tr>
                                
                                <td class="centering"><?php echo $data->kode_pt;?></td>
                                <td><?php echo trim($data->nama_pt);?></td>
                                <td class="centering"><?php echo $data->npk_mandor;?></td>
                                <td><?php echo trim($data->nama);?></td>
                                <td class="centering"><?php echo trim($data->tgl_register);?></td>
                                <td>
                                    <center>
                                    <a href="<?php echo site_url('payroll/edit_bulanan_karyawan').'/'.$data->kode_pt.'/'.$data->npk_mandor.'/'.$tgl_register;?>" class="editBio" title="Edit">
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
                echo"<li class='paginate_button ' ><a href='".site_url('payroll/detail_transaksi_bulanan/1')."/".$search."'> << </a></li>";
                $previous=$page-1;
                if ($page == 1){
                    echo"<li class='paginate_button disabled' ><a href='#'> < </a></li>  ";  
                }else{
                     echo"<li class='paginate_button ' ><a href='".site_url('payroll/detail_transaksi_bulanan/')."/".$previous."/".$search."'> < </a></li>  ";
                }
                
                $angka=($page > 3 ? " <li class='divide'> <a href=''> ... </a></li> " : " ");
                for($i=$page-2;$i<$page;$i++)
                {
                  if ($i < 1) 
                      continue;
                  $angka .= "<li class='paginate_button ' ><a href='".site_url('payroll/detail_transaksi_bulanan/')."/".$i."/".$search."'> $i </a></li> ";
                }


                $angka .= " <li class='paginate_button active '  STYLE='background-color: #BFB8BB; color:white;'  ><a href='".site_url('payroll/detail_transaksi_bulanan/')."/".$page."/".$search."'> $page </a></li> ";
                for($i=$page+1;$i<($page+3);$i++)
                {
                  if ($i > $jmlhalaman) 
                      break;
                  $angka .= "<li class='paginate_button'  ><a href='".site_url('payroll/detail_transaksi_bulanan/')."/".$i."/".$search."'> $i </a></li> ";
                }

                $angka .= ($page+2<$jmlhalaman ? " <li class='divide'> <a href=''> ... </a></li>  
                          <li class='paginate_button ' ><a href='".site_url('payroll/detail_transaksi_bulanan/')."/".$jmlhalaman."/".$search."'> $jmlhalaman </a></li> " : " ");

                echo "$angka";
                     
                $next=$page+1;
                if ($page == $jmlhalaman){
                    echo "<li class='paginate_button disabled' > <a href='#'> > </a> </li> ";
                }else{
                        echo "<li class='paginate_button ' > <a href='".site_url('payroll/detail_transaksi_bulanan/')."/".$next."/".$search."'> > </a> </li> ";
                }
                echo"<li class='paginate_button ' > <a href='".site_url('payroll/detail_transaksi_bulanan/')."/".$jmlhalaman."/".$search."'> >> </a> </li>";
                echo"</ul>";
                ?>
                </div>
         
            <!-- /.table-responsive -->
        </div>
        <!-- /.panel-body -->
    </div>
    <!-- /.panel -->
</div>
