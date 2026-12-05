 <script>

$(document).ready(function() {
    $(".date").mask("99/99/9999",{placeholder:"dd/mm/yyyy"});
});
 </script>
 <h1 class="page-header">Inventory</h1>
 <h5><a href="<?php echo site_url('setup');?>">setup</a> / Pencarian Dokumen</h5>
 <div class="col-lg-12">
    <div class="panel panel-default">
        <div class="panel-heading">
            <div class="form-inline">
                <center>
                    <label style="font-size:24px;" class="header-label">List Document</label>
                </center>
            </div>
        </div>
        <div class="panel-body">
            <fieldset><legend>Filter</legend>
            <form action="<?php echo site_url('setup/search_document');?>" method="POST">
                <div class="col-lg-2 col-md-3">
                   <label>No Transaksi</label>
                   <input type="text" class="form-control"  name="no_transaksi" value="<?php if (isset($no_transaksi)) {echo $no_transaksi;}?>">
               </div>
               <div class="col-lg-2 col-md-3">
                  <label>Nama Modul</label>
                   <input type="text" class="form-control"  name="modul" value="<?php if (isset($modul)) {echo $modul;}?>">
               </div>
               <div class="col-lg-1 col-md-3">
                  <label>Tgl. Transaksi</label>
                   <input type="text" class="form-control date"  name="tanggal" value="<?php if (isset($tanggal)) {echo $tanggal;}?>">
               </div>
                <div class="col-lg-2 col-md-3">
                   <label>Status Approval</label>
                   <select name="status_approval" class="form-control" >
                        <option value=""><option>
                        <option value="f" <?php if (isset($status_approval) && $status_approval=='f') {echo 'selected';}?>>Waiting Approval<option>
                        <option value="t" <?php if (isset($status_approval) && $status_approval=='t') {echo 'selected';}?>>Approved<option>
                   </select>
               </div>
               <div class="col-lg-2 col-md-3">
                <label>Status Dokumen</label>
                   <select name="status_doc" class="form-control" >
                        <option value=""><option>
                        <option value="1" <?php if (isset($status_doc) && $status_doc=='1') {echo 'selected';}?>>Open<option>
                        <option value="2" <?php if (isset($status_doc) && $status_doc=='2') {echo 'selected';}?>>Closed<option>
                   </select>
               </div>
               <div class="col-lg-2 col-md-3">
                <label>Approval by</label>
                   <select name="approve_by" class="form-control" >
                        <option value=""><option>
                        <option value="1" <?php if (isset($approve_by) && $approve_by=='1') {echo 'selected';}?>>HO<option>
                        <option value="2" <?php if (isset($approve_by) && $approve_by=='2') {echo 'selected';}?>>SITE  <option>
                   </select>
               </div>
               <div class="col-lg-1 col-md-3">
                  <br>
                  <button type="submit" class="btn btn-primary btn-md bottom" >search</button>
               </div>
           </form>
           </fieldset>
           <hr>
     
        </div>
        <!-- /.panel-heading -->
        <div class="panel-body">
            <div>
                <table class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Nama PT</th>
                            <th>Modul</th>
                            <th>No.Transaksi</th>
                            <th>Status</th>    
                             <th>Tgl. Dokumen</th>    
                             <th>Status Dokumen</th>  
                             <th>Approve By</th>    
                                               
                            <th >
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
                            if($data->is_approved_all =='f'){
                                $status="<span style='color:blue'><b>Waiting Approval<b></span>";
                                $disabled_approve='';
                                $disabled_cancel='disabled';                                
                            }else{
                                $status="<span style='color:green'><b>Approved</b></span>";
                                $disabled_approve='disabled';
                                $disabled_cancel='';
                            }

                            if($data->status_trx =='1' && $data->statnya =='f'){
                                $status_document = "<span style='color:#00a900'><b>OPEN<b></span>";
                            }elseif($data->status_trx =='2'){
                                 $status_document = "<span style='color:#dc143c'><b>CANCEL<b></span>";
                            }elseif($data->status_trx =='3'){
								$status_document = "<span style='color:#ff8c00'><b>HOLD<b></span>";
							}elseif($data->statnya =='t')
              {
                $status_document = "<span style='color:red'><b>CLOSE<b></span>";
              }
              else{
								$status_document = "-";
							}

                            if($data->real_lokasi =='1'){
                                $real_lokasi = "<b>HO<b>";
                            }else{
                                $real_lokasi = "<b>SITE<b>";
                            }
                        ?>
                            <tr>
                          
                                <td><?php echo $data->nama_pt;?></td>
                                <td><?php echo $data->modul;?></td>
                                <td><?php echo $data->no_transaksi;?></td>
                                <td><?php echo $status;?></td>
                                <td><?php echo $data->insert_date;?></td>
                                <td><?php echo $status_document ;?></td>
                                <td><?php echo $real_lokasi ;?></td>
                                <td>
                                     <center>
                                        <?php
                                          if(strpos(trim($data->url_dokumen),'?') !== false) {
                                              $add_url = '&pencarian=1';
                                              $dokumen_url = trim($data->url_dokumen);
                                          } else {
                                              $add_url = '/?pencarian=1';
                                              $dokumen_url = trim($data->url_dokumen);
                                              if(strpos(trim($data->url_dokumen),'#') !== false){
                                                $dokumen_url = str_replace('#','_', $dokumen_url);
                                              }
                                          }
                                        ?>
                                        <a href="<?php echo site_url($dokumen_url.$add_url);?>" class="btn btn-primary btn-sm " title="Edit" target="_blank">
                                            Lihat Dokumen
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
                echo"<li class='paginate_button ' ><a href='".site_url('setup/search_document/')."/?page=1&no_transaksi=".$no_transaksi."&modul=".$modul."&status_approval=".$status_approval."&status_doc=".$status_doc."&approve_by=".$approve_by."'> << </a></li>";
                $previous=$page-1;
                if ($page == 1){
                    echo"<li class='paginate_button disabled' ><a href='#'> < </a></li>  ";  
                }else{
                     echo"<li class='paginate_button ' ><a href='".site_url('setup/search_document/')."/?page=".$previous."&no_transaksi=".$no_transaksi."&modul=".$modul."&status_approval=".$status_approval."&status_doc=".$status_doc."&approve_by=".$approve_by."'> < </a></li>  ";
                }
                
                $angka=($page > 3 ? " <li class='divide'> <a href=''> ... </a></li> " : " ");
                for($i=$page-2;$i<$page;$i++)
                {
                  if ($i < 1) 
                      continue;
                  $angka .= "<li class='paginate_button ' ><a href='".site_url('setup/search_document/')."/?page=".$i."&no_transaksi=".$no_transaksi."&modul=".$modul."&status_approval=".$status_approval."&status_doc=".$status_doc."&approve_by=".$approve_by."'> $i </a></li> ";
                }


                $angka .= " <li class='paginate_button active '  STYLE='background-color: #BFB8BB; color:white;'  ><a href='".site_url('setup/search_document/')."/?page=".$page."&no_transaksi=".$no_transaksi."&modul=".$modul."&status_approval=".$status_approval."&status_doc=".$status_doc."&approve_by=".$approve_by."'> $page </a></li> ";
                for($i=$page+1;$i<($page+3);$i++)
                {
                  if ($i > $jmlhalaman) 
                      break;
                  $angka .= "<li class='paginate_button'  ><a href='".site_url('setup/search_document/')."/?page=".$i."&no_transaksi=".$no_transaksi."&modul=".$modul."&status_approval=".$status_approval."&status_doc=".$status_doc."&approve_by=".$approve_by."'> $i </a></li> ";
                }

                $angka .= ($page+2<$jmlhalaman ? " <li class='divide'> <a href=''> ... </a></li>  
                          <li class='paginate_button ' ><a href='".site_url('setup/search_document/')."/?page=".$jmlhalaman."&no_transaksi=".$no_transaksi."&modul=".$modul."&status_approval=".$status_approval."&status_doc=".$status_doc."&approve_by=".$approve_by."'> $jmlhalaman </a></li> " : " ");

                echo "$angka";
                     
                $next=$page+1;
                if ($page == $jmlhalaman){
                    echo "<li class='paginate_button disabled' > <a href='#'> > </a> </li> ";
                }else{
                        echo "<li class='paginate_button ' > <a href='".site_url('setup/search_document/')."/?page=".$next."&?no_transaksi=".$no_transaksi."&modul=".$modul."&status_approval=".$status_approval."'> > </a> </li> ";
                }
                echo"<li class='paginate_button ' > <a href='".site_url('setup/search_document/')."/?page=".$jmlhalaman."&no_transaksi=".$no_transaksi."&modul=".$modul."&status_approval=".$status_approval."&status_doc=".$status_doc."&approve_by=".$approve_by."'> >> </a> </li>";
                echo"</ul>";
                ?>
                </div>
         
            <!-- /.table-responsive -->
        </div>
        <!-- /.panel-body -->
    </div>
    <!-- /.panel -->
</div> 
