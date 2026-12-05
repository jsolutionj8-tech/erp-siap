$(document).ready(function() {

  // popup pilihan export	
  $(document).on('click',".report-modal" ,function() {
  	$('#report-modal').modal('show');
  	var tipe = $(this).attr('value');
  	if(($("#tipe").length == 0) && ($("#aksi").length == 0)) {
	  $(".report_form").append('<input type="hidden" class="form-control" readonly="readonly" id="tipe" name="tipe" value="'+tipe+'">');
     $(".report_form").append('<input type="hidden" class="form-control" readonly="readonly" id="aksi" name="aksi" value="'+tipe+'">'); //it doesn't exist
	}else{
		$("#tipe").val(tipe);
    $("#aksi").val(tipe);
	}
  });

  //action export
  $(document).on('click',"#report_pdf" ,function() { 
  	if($("#export").length == 0) {
	  $(".report_form").append('<input type="hidden" class="form-control" readonly="readonly" id="export" name="export" value="pdf">') //it doesn't exist
	}else{
		$("#export").val("pdf");
	}
  	// $( ".report_form" ).submit(function( event ) {
   //    // $( "#aksi" ).remove();
   //    // $( "#tipe" ).remove();;
   //  });
    $(".report_form").submit();
  	$('#report-modal').modal('hide');

  });

  $(document).on('click',"#report_excel" ,function() { 

  	if($("#export").length == 0) {
	  $(".report_form").append('<input type="hidden" class="form-control" readonly="readonly" id="export" name="export" value="excel">') //it doesn't exist
	}else{
		$("#export").val("excel");
	}

  // $( ".report_form" ).submit(function( event ) {
  //   // $( "#aksi" ).remove();
  //   // $( "#tipe" ).remove();;
  // });
	
  $(".report_form").submit();
	$('#report-modal').modal('hide');

    
  });
});