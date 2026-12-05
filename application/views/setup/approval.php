 <script >
$(document).ready(function() {
  $(".date").mask("99/99/9999",{placeholder:"dd/mm/yyyy"});
    $(document).on('click',"button[id^='approve'],button[id^='cancel']" ,function() {

        var url = $(this).attr('url');
        var no_transaksi = $(this).attr('no-trans');
        var tingkat = $(this).attr('tingkat');
        var table = $(this).attr('table');
        var field = $(this).attr('field');
        id= $(this).attr("id");
        redirect = $(this).attr("redirect");
        if (id=='approve'){
            type='approve';
            confirmation='menyetujui';
        }else{
            type='cancel';
            confirmation='membatalkan persetujuan';
        }

        var confirms = confirm('Apakah anda yakin akan '+confirmation+' dokumen ini?') ;
        if (confirms) {  
            $.ajax({ // ajax call starts
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: "no_transaksi="+no_transaksi+"&type="+type+"&tingkat="+tingkat+"&table="+table+"&field="+field,
            type:'POST',
            success: function(data) // Variable data contains the data we get from serverside
            { 
           
              var output = data.output;
              if(output=='true'){
                jAlert('Data berhasil di proses','Success');
                setTimeout(function(){ window.open(redirect,"_self"); }, 1000);
                
              }else if(output =='waiting_approval'){
                jAlert('Menunggu approval dari '+data.nama,'warning');
              }else if(output =='waiting_cancel_approval'){
                jAlert('Menunggu pembatalan dari '+data.nama,'warning');
              }else{
                jAlert('Data gagal di proses','warning');
              }
            }
            });
        }
        
    });
    
});
 </script>
 <h1 class="page-header">Inventory</h1>
 <h5><a href="<?php echo site_url('setup');?>">setup</a> / Persetujuan Dokumen</h5>
 <div class="col-lg-12">
    <div class="panel panel-default">
        <div class="panel-heading">
            <div class="form-inline">
                <center>
                    <label style="font-size:24px;" class="header-label">List Approval</label>
                </center>
            </div>
        </div>
        <div class="panel-body">
            <fieldset><legend>Filter</legend>
            <form action="<?php echo site_url('setup/approval');?>" method="POST">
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
               <!-- <div class="col-lg-2 col-md-3">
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
               </div> -->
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
            <div class="table-responsive">

                <table class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                 
                            <th>Nama PT</th>
                            <th>Modul</th>
                            <th>No.Transaksi</th>
                            <th>Status</th>
                            <th>Tgl. Dokumen</th>  
                            <th>Tgl. Persetujuan</th>                                
                        
                            <th  colspan = "3">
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
                            if($data->status =='f'){
                                $status="<span style='color:blue'><b>Waiting Approval<b></span>";
                                $disabled_approve='';
                                $disabled_cancel='disabled';                                
                            }else{
                                $status="<span style='color:green'><b>Approved</b></span>";
                                $disabled_approve='disabled';
                                $disabled_cancel='';
                            }
                        ?>
                            <tr>
                          
                                <td><?php echo $data->nama_pt;?></td>
                                <td><?php echo $data->modul;?></td>
                                <td><?php echo $data->no_transaksi;?></td>
                                <td><?php echo $status;?></td>
                                <td><?php echo $data->insert_date;?></td>
                                <td><?php echo $data->tgl_approval;?></td> 
                                
                              
                                <td>
                                     <center>
                                        <a href="<?php echo site_url($data->url_dokumen);?>" class="btn btn-primary btn-sm " title="Edit" target="_blank">
                                            Lihat Dokumen
                                        </a>
                                     </center>
                                </td>
                                <td>
                                     <center>
                                        <button <?php echo $disabled_approve;?> url="<?php echo site_url('setup/proses_approval');?>" redirect="<?php echo site_url('setup/approval/').'/?page='.$page.'&no_transaksi='.$no_transaksi.'&modul='.$modul.'&status_approval='.$status_approval.'&tanggal='.$tanggal;?>" class="btn btn-success btn-sm " table='<?php echo $data->tabel;?>' field='<?php echo $data->field;?>' no-trans='<?php echo $data->no_transaksi;?>' tingkat='<?php echo $data->tingkat;?>'id="approve">
                                            Approve
                                        </button>
                                     </center>
                                </td>
                                <td>
                                     <center>
                                        <button <?php echo $disabled_cancel;?>  url="<?php echo site_url('setup/proses_approval');?>" redirect="<?php echo site_url('setup/approval/').'/?page='.$page.'&no_transaksi='.$no_transaksi.'&modul='.$modul.'&status_approval='.$status_approval.'&tanggal='.$tanggal?>" class="btn btn-danger btn-sm " table='<?php echo $data->tabel;?>' field='<?php echo $data->field;?>' no-trans='<?php echo $data->no_transaksi;?>' tingkat='<?php echo $data->tingkat;?>' id="cancel">
                                           Batal
                                        </button>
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
                echo"<li class='paginate_button ' ><a href='".site_url('setup/approval/')."/?page=1&no_transaksi=".$no_transaksi."&modul=".$modul."&status_approval=".$status_approval."&tanggal=".$tanggal."'> << </a></li>";
                $previous=$page-1;
                if ($page == 1){
                    echo"<li class='paginate_button disabled' ><a href='#'> < </a></li>  ";  
                }else{
                     echo"<li class='paginate_button ' ><a href='".site_url('setup/approval/')."/?page=".$previous."&no_transaksi=".$no_transaksi."&modul=".$modul."&status_approval=".$status_approval."&tanggal=".$tanggal."'> < </a></li>  ";
                }
                
                $angka=($page > 3 ? " <li class='divide'> <a href=''> ... </a></li> " : " ");
                for($i=$page-2;$i<$page;$i++)
                {
                  if ($i < 1) 
                      continue;
                  $angka .= "<li class='paginate_button ' ><a href='".site_url('setup/approval/')."/?page=".$i."&no_transaksi=".$no_transaksi."&modul=".$modul."&status_approval=".$status_approval."&tanggal=".$tanggal."'> $i </a></li> ";
                }


                $angka .= " <li class='paginate_button active '  STYLE='background-color: #BFB8BB; color:white;'  ><a href='".site_url('setup/approval/')."/?page=".$page."&no_transaksi=".$no_transaksi."&modul=".$modul."&status_approval=".$status_approval."&tanggal=".$tanggal."'> $page </a></li> ";
                for($i=$page+1;$i<($page+3);$i++)
                {
                  if ($i > $jmlhalaman) 
                      break;
                  $angka .= "<li class='paginate_button'  ><a href='".site_url('setup/approval/')."/?page=".$i."&no_transaksi=".$no_transaksi."&modul=".$modul."&status_approval=".$status_approval."&tanggal=".$tanggal."'> $i </a></li> ";
                }

                $angka .= ($page+2<$jmlhalaman ? " <li class='divide'> <a href=''> ... </a></li>  
                          <li class='paginate_button ' ><a href='".site_url('setup/approval/')."/?page=".$jmlhalaman."&no_transaksi=".$no_transaksi."&modul=".$modul."&status_approval=".$status_approval."&tanggal=".$tanggal."'> $jmlhalaman </a></li> " : " ");

                echo "$angka";
                     
                $next=$page+1;
                if ($page == $jmlhalaman){
                    echo "<li class='paginate_button disabled' > <a href='#'> > </a> </li> ";
                }else{
                        echo "<li class='paginate_button ' > <a href='".site_url('setup/approval/')."/?page=".$next."&?no_transaksi=".$no_transaksi."&modul=".$modul."&status_approval=".$status_approval."&tanggal=".$tanggal."'> > </a> </li> ";
                }
                echo"<li class='paginate_button ' > <a href='".site_url('setup/approval/')."/?page=".$jmlhalaman."&no_transaksi=".$no_transaksi."&modul=".$modul."&status_approval=".$status_approval."&tanggal=".$tanggal."'> >> </a> </li>";
                echo"</ul>";
                ?>
                </div>
         
            <!-- /.table-responsive -->
        </div>
        <!-- /.panel-body -->
    </div>
    <!-- /.panel -->
</div> 
