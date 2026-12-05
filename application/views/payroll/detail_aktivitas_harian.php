<style>
.datepicker{z-index:1151 !important;}
</style>

<script>
var oldDate = 0;
$(document).ready(function() {
    //$('#input-date').datepicker({});
    //$('#modal-backdrop fade in').css('overflow-y','none');
    $( "#filter-button" ).click(function() {
        $('#global-modal').modal('show'); 
    });

    //$("#input-date").mask("99/99/9999",{placeholder:"dd/mm/yyyy"});
    $("#input-date").mask("99/99/9999",{placeholder:"dd/mm/yyyy"});
    
    $('#input-date').click(function (event) {
        oldDate = $(this).val();
    });

    // $(document).on('change','#input-date' ,function() {
    //     if($('#input-site-id').val().length == 0 ){
    //         $(this).val(oldDate);
    //         alert('Harus isi site terlebih dahulu!');
    //         return false
    //     }

    //     if($(this).val().length == 0 ){
    //         $(this).val(oldDate);
    //         alert('Tanggal Tidak bisa kosong');
    //         return false
    //     }

    //     var multiplier = $('#input-days').val();
    //     if (multiplier == "") {
    //         multiplier = 0;
    //     };

    //     var limitDate = addDays(new Date(), parseInt(multiplier));
    //     var currentDate = reformatDays($(this).val());
    //     if (new Date(currentDate) < new Date(limitDate)) {
    //         $(this).val(oldDate);
    //         alert('Tgl. Transaksi tersebut tidak bisa masuk, karena sudah melewati H+'+multiplier+'!');
    //         return false;
    //     }
    // });
    
    $("#input-site-id").click(function() {
        showAllrow("tbl-sel-id");
        var url = '<?php echo site_url("payroll/getSiteList"); ?>';
        ajax_getURL('1',url);
    });

    $(document).on('click', '#tbl-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();

        if (modalTipe == 1) {
            if (typeof row[3] !== "undefined") {
                $('#input-site-id').val($.trim(row[0]));
                $('#input-site-name').val($.trim(row[1]));
                $('#input-days').val($.trim(row[4]));
                $('#input-date').val(formatDays(new Date()));
                $('#site-modal').modal('hide');
                //$('#global-modal').css('overflow-y','none');
            }
        }
    });
});

function ajax_getURL(tipe,url,array_data){
    $.ajax({ // ajax call starts
        url: url, // JQuery loads serverside.php
        dataType: 'json', // Choosing a JSON datatype
        data: null,
        success: function(data) // Variable data contains the data we get from serverside
        {   
            var n = data.dataSiteList.length;
            var dor=   new Array;
            if (n != 0) {
                $('#site-modal-label').text('PT / SITE.');
                $('#tbl-sel-id').html('');
                $('#tbl-sel-id').append('<tbody>');
                var html = "";
                $.each(data.dataSiteList, function(i,row){
                    dor["kode_pt"]   = $.trim(row.kode_pt);
                    dor["no_lokasi"] = $.trim(row.no_lokasi);
                    dor["area"]      = $.trim(row.area);
                    dor["nama_pt"]   = $.trim(row.nama_pt);
                    dor["option_level"] = $.trim(row.option_level);
                    dor["multiplier"]   = $.trim(row.multiplier);

                    if (dor["option_level"] == 0 || dor["option_level"] == 1 || dor["option_level"] == 2){
                        //$('#global-sel-id').append('<tr style="background-color:#dff0d8; cursor:not-allowed;">');
                        html += '<tr style="background-color:#dff0d8; cursor:not-allowed;">';
                    }else{
                       // $('#global-sel-id').append('<tr>');
                        html += '<tr>';
                    }

                    if (dor["option_level"] == 0) {
                        //$('#global-sel-id').append("<td>"+dor["kode_pt"]+" <td>"+dor["nama_pt"]+"</td><td>&nbsp;</td>");
                        html += "<td>"+dor["kode_pt"]+" <td>"+dor["nama_pt"]+"</td><td style='display:none;'>"+dor["no_lokasi"]+"</td>";
                    };
                    
                    if(dor["option_level"] == 1){
                        //$('#global-sel-id').append("<td>"+dor["kode_pt"]+" <td style='padding-left:45px;'>"+dor["nama_pt"]+"</td><td>&nbsp;</td>");
                        html += "<td>"+dor["kode_pt"]+" <td style='padding-left:45px;'>"+dor["nama_pt"]+"</td><td style='display:none;'>"+dor["no_lokasi"]+"</td>";
                    }

                    if(dor["option_level"] == 2){
                        //$('#global-sel-id').append("<td>"+dor["kode_pt"]+"<td style='padding-left:65px;'>"+dor["nama_pt"]+"</td><td>&nbsp;</td>");
                        html += "<td>"+dor["kode_pt"]+"<td style='padding-left:65px;'>"+dor["nama_pt"]+"</td><td style='display:none;'>"+dor["no_lokasi"]+"</td>";
                    }

                    if(dor["option_level"] == 3){
                        //$('#global-sel-id').append("<td>"+dor["kode_pt"]+"<td style='padding-left:85px;'>"+dor["nama_pt"]+"</td><td>&nbsp;</td>");
                        html += "<td>"+dor["kode_pt"]+"<td style='padding-left:85px;'>"+dor["nama_pt"]+"</td><td style='display:none;'>"+dor["no_lokasi"]+"</td><td style='display:none;'>"+dor["option_level"]+"</td><td style='display:none;'>"+dor["multiplier"]+"</td>";
                    }
                    //$('#global-sel-id').append('</tr>');
                    html += "</tr>";  
                });
                $('#tbl-sel-id').append(html);
                $('#tbl-sel-id').append('</tbody>');
                $('#site-modal').modal('show');
                modalTipe = '1';   
            }else{
                $('#site-modal').modal('show');  
            }
        }
    });  
}
</script>

 <h1 class="page-header">List Aktivitas Karyawan</h1>
 <h5><a href="<?php echo site_url('payroll');?>">Payroll</a> / List Aktivitas Karyawan</h5>

 <form action="<?php echo site_url('payroll/detail_aktivitas_harian');?>" method="POST">
 <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
    <div class="panel panel-default">
        <div class="panel-heading">
           <div class="form-inline">
                <center>
                    <label style="font-size:24px;" class="header-label">List Aktivitas Karyawan</label>
                </center>
            </div>
        </div>
        <div>
            <input id="input-days" type="text" value="" style="display:none;" />
        </div>
        <div class="panel-body">
            <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                <a href="<?php echo site_url('payroll/trans_aktivitas_harian');?>" class="btn btn-success btn-md">Tambah</a>
            </div>
        	<div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                <button id="filter-button" type="button" class="btn btn-danger" style="background-color:#dd4b39;width:100px;">Cari</button>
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
                            <th>PT/SITE</th>
                            <th>Nama Site</th>
                            <th>Mandor</th>
                            <th>Nama Mandor</th>
                            <th>Tanggal</th>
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
						?>
							<tr>
	                            
	                            <td><?php echo $data->site;?></td>
	                            <td><?php echo trim($data->nama_pt);?></td>
	                            <td><?php echo $data->mandor;?></td>
                                <td><?php echo trim($data->nama);?></td>
                                <td><?php echo $data->tgl_register;?></td>
<!--                                 <td>
                                    <center>
                                        <a href="<?php echo site_url('payroll/delete_transHarianAll').'/'.$data->status_gaji.'/'.$data->site.'/'.$data->mandor.'/'.$data->tgl_register;?>" onClick="return confirm('Apakah anda yakin akan menghapus data ini?')" title="hapus"> 
                                            <p class="fa fa-trash-o"></p>
                                        </a>
                                    </center>
                                </td> -->
                                <td>
                                     <center>
                                        <a href="<?php echo site_url('payroll/formTransaksiHarianWithEdit').'/'.$data->site.'/'.$data->mandor.'/'.$data->tgl_register;?>" class="editBio" title="Edit">
                                            <p class="fa fa-th-list"></p>
                                        </a>
                                     </center>
                                </td>
<!--                                  <td>
                                    <center>
                                        <a href="<?php echo site_url('payroll/cetakTransAktivitas').'/'.$data->site.'/'.$data->mandor.'/'.$data->status_gaji.'/'.$data->tgl_register.'/'.$data->kode_dept;?>" title="Cetak"> 
                                            <p class="fa fa-print"></p>
                                            
                                        </a>
                                    </center>
                                </td> -->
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
                echo"<li class='paginate_button ' ><a href='".site_url('payroll/detail_aktivitas_harian/1')."/".$search."'> << </a></li>";
                $previous=$page-1;
                if ($page == 1){
                    echo"<li class='paginate_button disabled' ><a href='#'> < </a></li>  ";  
                }else{
                     echo"<li class='paginate_button ' ><a href='".site_url('payroll/detail_aktivitas_harian/')."/".$previous."/".$search."'> < </a></li>  ";
                }
                
                $angka=($page > 3 ? " <li class='divide'> <a href=''> ... </a></li> " : " ");
                for($i=$page-2;$i<$page;$i++)
                {
                  if ($i < 1) 
                      continue;
                  $angka .= "<li class='paginate_button ' ><a href='".site_url('payroll/detail_aktivitas_harian/')."/".$i."/".$search."'> $i </a></li> ";
                }


                $angka .= " <li class='paginate_button active '  STYLE='background-color: #BFB8BB; color:white;'  ><a href='".site_url('payroll/detail_aktivitas_harian/')."/".$page."/".$search."'> $page </a></li> ";
                for($i=$page+1;$i<($page+3);$i++)
                {
                  if ($i > $jmlhalaman) 
                      break;
                  $angka .= "<li class='paginate_button'  ><a href='".site_url('payroll/detail_aktivitas_harian/')."/".$i."/".$search."'> $i </a></li> ";
                }

                $angka .= ($page+2<$jmlhalaman ? " <li class='divide'> <a href=''> ... </a></li>  
                          <li class='paginate_button ' ><a href='".site_url('payroll/detail_aktivitas_harian/')."/".$jmlhalaman."/".$search."'> $jmlhalaman </a></li> " : " ");

                echo "$angka";
                     
                $next=$page+1;
                if ($page == $jmlhalaman){
                    echo "<li class='paginate_button disabled' > <a href='#'> > </a> </li> ";
                }else{
                        echo "<li class='paginate_button ' > <a href='".site_url('payroll/detail_aktivitas_harian/')."/".$next."/".$search."'> > </a> </li> ";
                }
                echo"<li class='paginate_button ' > <a href='".site_url('payroll/detail_aktivitas_harian/')."/".$jmlhalaman."/".$search."'> >> </a> </li>";
                echo"</ul>";
                ?>
				</div>
         
            <!-- /.table-responsive -->
        </div>
        <!-- /.panel-body -->
    </div>
    <!-- /.panel -->
</div>



<div class="modal fade" id="global-modal" tabindex="-1" role="dialog" aria-labelledby="global-modal-label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="global-modal-label">Filter</h4>
            </div>
            <div id="modal-container">
                <div class="modal-body" style="height:160px; cursor:pointer;">
                    <table  class="table" id="tbl-global-id">
                        <tbody id="row-global-id">
                        <tr>
                            <td style="width:140px;"><label style="padding-top:5px;">SITE</label></td>
                            <td style="width:10px;"><label>:</label></td>
                            <td>
                                <input class="form-control" readonly="readonly" id="input-site-id" style="cursor:pointer !important; background-color:white !important;" name="input_site">
                            </td>
                        </tr>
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

<!-- Modal -->
<div class="modal fade" id="site-modal" tabindex="-1" role="dialog" aria-labelledby="site2-modal-label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="site2-modal-label">PT / SITE</h4>
                <div>&nbsp;</div>
                <div class="input-group custom-search-form">                   
                    <input type="text" class="form-control" placeholder="Search..." name="filterModal" id="searchModal2" title="tbl-sel-id">
                    <span class="input-group-btn">
                    <button class="btn btn-default" type="submit" id='search_modal' title='tbl2-sel-id#searchModal2'>
                        <i class="fa fa-search"></i>
                    </button>                            
                    </span>
                </div>
            </div>
            <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                <table  class="table table-hover" id="tbl2-sel-id">
                    <tbody id="tbl-sel-id"></tbody>
                </table>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->
</form>