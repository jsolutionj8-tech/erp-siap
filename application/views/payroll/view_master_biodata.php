<html>
<head>
	<link href="<?php echo base_url();?>bootstrap/css/bootstrap.min.css" rel="stylesheet">
	<link href="<?php echo base_url();?>vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
	<link href="<?php echo base_url();?>vendors/nprogress/nprogress.css" rel="stylesheet">
	<style>
		table {
            font-family: "helvetica";
            font-size: 12px;
        }
	</style>

	<link href="<?php echo base_url();?>css/datatables/jquery.dataTables.min.css" rel="stylesheet">
	<link href="<?php echo base_url();?>css/datatables//buttons.dataTables.min.css" rel="stylesheet">

    <script src="<?php echo base_url();?>js/jquery.min.js"></script>
    <script src="<?php echo base_url();?>js/datatables/jquery.dataTables.min.js"></script>
    <script src="<?php echo base_url();?>js/datatables/dataTables.bootstrap.min.js"></script>
    <script src="<?php echo base_url();?>js/datatables/button/dataTables.buttons.min.js"></script>
    <script src="<?php echo base_url();?>js/datatables/button/jszip.min.js"></script>
    <script src="<?php echo base_url();?>js/datatables/button/pdfmake.min.js"></script>
    <script src="<?php echo base_url();?>js/datatables/button/vfs_fonts.js"></script>  
    <script src="<?php echo base_url();?>js/datatables/button/buttons.html5.min.js"></script>
    <script src="<?php echo base_url();?>js/datatables/button/buttons.colVis.min.js"></script>
    <script src="<?php echo base_url();?>js/datatables/button/buttons.print.min.js"></script>
    <script>
		$(document).ready(function () {
	       var table = $('#tb_view').DataTable({
	       		paging:   false,
		        ordering: false,
		        info:     true,
		        dom: "<'row'<'col-md-8 col-sm-12'pli><'col-md-4 col-sm-12'>>Bfrtip",
		        bFilter: false,
		        buttons: [
				            {
				                extend: 'excelHtml5',
				                exportOptions: {
				                    columns: ':visible',
				                },
				                title: 'Laporan Biodata Karyawan'
				            },
				            {
				            	extend: 'print',
				            	title:'Laporan Biodata Karyawan',
				                customize: function ( win ) {
				                    $(win.document.body)
				                        .css( 'font-size', '8pt' )
				                        .prepend(
				                            '<img width="20%" src="<?php echo base_url();?>img/logo.png"><br><br><h2 style="text-align:center">'
				                        );
				 
				                    $(win.document.body).find( 'table' )
				                        .addClass( 'compact' )
				                        .css( 'font-size', 'inherit' );
				             	},
				             	exportOptions: {
				                    columns: ':visible',
				                    format: {
								                body: function ( data, row, column, node ) {
								                    return data.replace( /'/g, '' );
								                }
								            }
				                }
				         	},'colvis'
	        		 	]
	    	});
			
		});
    </script>
</head>
<body style="margin-left: 30px;margin-right: 30px;">
<img width="20%" src="<?php echo base_url();?>img/logo.png">	
<h2 style="margin-bottom:40px">Laporan Biodata Karyawan</h2>
	<table id="tb_view" class="table table-striped table-bordered" cellspacing="0" width="100%">
	  <thead>
	    <tr>
	      	<?php  
	    	foreach ($heading as $value) {
	    		$nama_field = strtoupper(str_replace('_', ' ', $value)); 
	    	 	echo "<th>$nama_field</th>";
	    	}
	    	?>
	    </tr>
	  </thead>
	  <tbody>
	  		<?php
	  		$i=1;
	    	foreach ($result as $row) {	
	    	 	foreach ($heading as $value) {
	    	 		$nama_value = ($value=='no_ktp' ? "'".$row[$value] : $row[$value]);
		    	 	echo "<td>".$nama_value."</td>";
		    	}
		    	echo "</tr>";
		    	$i++;
	    	}	
	    	?>
	  </tbody>
	</table>
</body>
</html>
