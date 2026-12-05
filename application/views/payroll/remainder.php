<?php if($hak_akses['reminder']['is_rem_kar']=='t') {
  ?>
<!-- <script src="<?php echo base_url();?>js/jquery.dataTables.js"></script>
<script> -->
    <script type="text/javascript" src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/1.10.16/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script> 
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script> 
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script> 
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script> 
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script>
	$(document).ready(function() {
    $('#datatable').DataTable( {
        dom: 'Bfrtip',
        buttons: [
            {
             
              extend: 'excelHtml5',
              title: 'Data Karyawan Habis Kontrak'
            },
             {
             
              extend: 'pdfHtml5',
              title: 'Data Karyawan Habis Kontrak'
            },
        ]
    } );
	$('#datatable2').DataTable({
        dom: 'Bfrtip',
        buttons: [
            {
             
              extend: 'excelHtml5',
              title: 'Data Karyawan 5 tahun'
            },
             {
             
              extend: 'pdfHtml5',
              title: 'Data Karyawan 5 tahun'
            },
        ]
    } );
    $('#datatable3').DataTable({
        dom: 'Bfrtip',
        buttons: [
            {
             
              extend: 'excelHtml5',
              title: 'Data Karyawan Baru'
            },
               {
              extend: 'pdfHtml5',
              title: 'Data Karyawan Baru'
            },
        ]
    } );
    $('#datatable4').DataTable({
        dom: 'Bfrtip',
        buttons: [

            {
             
              extend: 'excelHtml5',
              title: 'Data Karyawan Ulang Tahun'
            },
                        {
             
              extend: 'pdfHtml5',
              title: 'Data Karyawan Ulang Tahun'
            },
        ]

    } );
        $('#datatable5').DataTable({
        dom: 'Bfrtip',
        buttons: [

            {
             
              extend: 'excelHtml5',
              title: 'Data Karyawan Keluar'
            },
                        {
             
              extend: 'pdfHtml5',
              title: 'Data Karyawan Keluar'
            },
        ]

    } );
} );
	</script>
    <!--
      $(document).ready(function() {


        $('#datatable').dataTable({

        buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ]
        });
         $('#datatable2').dataTable();
         $('#datatable3').dataTable();
         $('#datatable4').dataTable();


      });
  -->  
<style>
.datepicker{z-index:1151 !important;}
</style>
 <h1 class="page-header">Reminder</h1>
 <h5><a href="<?php echo site_url('payroll');?>">Payroll</a> / reminder</h5>

 <form action="<?php echo site_url('setup/detail_perubahan_status');?>" method="POST">
 <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
    <div class="panel panel-default">
      <div class="panel-heading">
            <div class="form-inline">
                <center>
                  <label style="font-size:24px;" class="header-label">Reminder</label>
                </center>
            </div>
        </div>
        <!-- /.panel-heading -->
            <!-- ultah karyawan -->
    <div class="panel-body">
          <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
             
                <div class="x_panel">
                  <div class="x_title">
                    <h3>Ulang tahun Karyawan</h3>
<div class="clearfix"></div>
                  </div>
                  <div class="x_content">
                   
                    <table id="datatable4" class="table table-striped table-bordered">
                      <thead>
                        <tr>
                          <th width="25%">PT / SITE</th>
                          <th width="10%">NPK</th>
                          <th>Nama</th>
                          <th width="10%" align="center">tgl Lahir</th>
                          <th width="5%">Umur</th>
                          <th width="15%">Jabatan</th>
                        </tr>
                      </thead>


                      <tbody>
                      <?php
            foreach($ultah as $result):
            ?>
                        <tr>
                          <td><?php echo trim($result->kode_pt).' - '.trim($result->nama_pt);?></td>
                          <td><?php echo trim($result->no_npk); ?></td>
                          <td><?php echo trim($result->nama); ?></td>
                          <td><?php  echo $result->tanggal; ?></td>
                          <td><?php  echo $result->selisih; ?></td>
                          <td><?php echo $result->nama_organisasi; ?></td>
                        </tr>
                        <?php  endforeach; ?>
                      </tbody>
                    </table>
                  </div>
                </div>
            </div>
          </div>
      </div>
      <!-- habis kontrak -->
        <div class="panel-body">
          <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                  <div class="x_title">
                    <h3>Habis Kontrak Karyawan</h3>
<div class="clearfix"></div>
                  </div>
                  <div class="x_content">
                    
                    <table id="datatable" class="table table-striped table-bordered">
                      <thead>
                        <tr>
                          <th width="25%">PT / SITE</th>
                          <th width="10%">NPK</th>
                          <th>Nama</th>
                          <th width="10%" align="center">Akhir Kontrak</th>
                          <th width="15%">Jabatan</th>
                        </tr>
                      </thead>


                      <tbody>
                      <?php
					  foreach($habis_kontrak as $kontrak_habis):
					  ?>
                        <tr>
                          <td><?php echo trim($kontrak_habis->kode_pt).' - '.trim($kontrak_habis->nama_pt);?></td>
                          <td><?php echo trim($kontrak_habis->no_npk); ?></td>
                          <td><?php echo trim($kontrak_habis->nama); ?></td>
                          <td><?php  echo $kontrak_habis->tanggal; ?></td>
                          <td><?php echo $kontrak_habis->nama_organisasi; ?></td>
                        </tr>
                        <?php  endforeach; ?>
                      </tbody>
                    </table>
                  </div>
                </div>
            </div>
          </div>
      </div>
    <!-- karyawan 5 tahunan -->
    <div class="panel-body">
          <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                  <div class="x_title">
                    <h3>Karyawan 5 tahun</h3>
<div class="clearfix"></div>
                  </div>
                  <div class="x_content">
                    
                    <table id="datatable2" class="table table-striped table-bordered">
                      <thead>
                        <tr>
                          <th width="25%">PT / SITE</th>
                          <th width="10%">NPK</th>
                          <th>Nama</th>
                          <th width="10%" align="center">tgl Masuk</th>
                          <th width="15%">Jabatan</th>
                        </tr>
                      </thead>


                      <tbody>
                      <?php
					  foreach($five_years as $data):
					  ?>
                        <tr>
                          <td><?php echo trim($data->kode_pt).' - '.trim($data->nama_pt);?></td>
                          <td><?php echo trim($data->no_npk); ?></td>
                          <td><?php echo trim($data->nama); ?></td>
                          <td><?php  echo $data->tanggal; ?></td>
                          <td><?php echo $data->nama_organisasi; ?></td>
                        </tr>
                        <?php  endforeach; ?>
                      </tbody>
                    </table>
                  </div>
                </div>
            </div>
          </div>
      </div>
    <!-- karyawan masuk -->
       
    <div class="panel-body">
          <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                  <div class="x_title">
                    <h3>Karyawan Baru</h3>
<div class="clearfix"></div>
                  </div>
                  <div class="x_content">
                    
                    <table id="datatable3" class="table table-striped table-bordered">
                      <thead>
                        <tr>
                          <th width="25%">PT / SITE</th>
                          <th width="10%">NPK</th>
                          <th>Nama</th>
                          <th width="10%" align="center">tgl Masuk</th>
                          <th width="15%">Jabatan</th>
                        </tr>
                      </thead>


                      <tbody>
                      <?php
            foreach($karyawan_masuk as $dta):
            ?>
                        <tr>
                          <td><?php echo trim($dta->kode_pt).' - '.trim($dta->nama_pt);?></td>
                          <td><?php echo trim($dta->no_npk); ?></td>
                          <td><?php echo trim($dta->nama); ?></td>
                          <td><?php  echo $dta->tanggal; ?></td>
                          <td><?php echo $dta->nama_organisasi; ?></td>
                        </tr>
                        <?php  endforeach; ?>
                      </tbody>
                    </table>
                  </div>
                </div>
            </div>
          </div>
      </div>
      <!-- karyawan keluar -->
          <div class="panel-body">
          <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                  <div class="x_title">
                    <h3>Karyawan Keluar</h3>
<div class="clearfix"></div>
                  </div>
                  <div class="x_content">
                    
                    <table id="datatable5" class="table table-striped table-bordered">
                      <thead>
                        <tr>
                          <th width="25%">PT / SITE</th>
                          <th width="10%">NPK</th>
                          <th>Nama</th>
                          <th width="10%" align="center">tgl Keluar</th>
                          <th width="5%" align="center">Lama bekerja (tahun)</th>
                          <th width="15%">Jabatan</th>
                        </tr>
                      </thead>


                      <tbody>
                      <?php
            foreach($resign as $kaluar):
            ?>
                        <tr>
                          <td><?php echo trim($kaluar->kode_pt).' - '.trim($kaluar->nama_pt);?></td>
                          <td><?php echo trim($kaluar->no_npk); ?></td>
                          <td><?php echo trim($kaluar->nama); ?></td>
                          <td><?php  echo $kaluar->tanggal; ?></td>
                          <td><?php  echo $kaluar->selisih; ?></td>
                          <td><?php echo $kaluar->nama_organisasi; ?></td>
                        </tr>
                        <?php  endforeach; ?>
                      </tbody>
                    </table>
                  </div>
                </div>
            </div>
          </div>
      </div>
    </div>
</div> 
</form>
<?php } 
else{
     ?> <h1 class="page-headers">Payroll</h1>

<div class="col-lg-3">
 
</div><?php
    }
?>

