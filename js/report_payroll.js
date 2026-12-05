$(document).ready(function() {
    $(document).ready(function() {
        $('#dataTables-example').DataTable({
                responsive: true
        });
    });
    //modal site
	$( "#btn-site" ).click(function() {
        showAllrow("tbl-sel-id-site");
        $('#site-modal').modal('show'); 
    });
    //set modal site
    $('#tbl-sel-id-site tr').click(function (event) {
    	var id = $(this).attr('id');
        var name = $(this).attr('attrname');
        if (typeof id !== "undefined") {
            $('#input-site-id').val($.trim(id));
            $('#site-modal').modal('hide');
        }
     });

    //modal npk
    $( "#btn-npk" ).click(function() {
        showAllrow("tbl-sel-id-npk");
        $('#npk-modal').modal('show'); 
    });
    ///set npk from modal
    $('#tbl-sel-id-npk tr').click(function (event) {

        var id = $(this).attr('id');
        var name = $(this).attr('attrname');
        if (typeof id !== "undefined") {
            $('#input-npk-id').val($.trim(id));
            $('#npk-modal').modal('hide');
        }
     });

    //modal npk mandor
    $( "#btn-mandor" ).click(function() {
        showAllrow("tbl-sel-id-mandor");
        $('#mandor-modal').modal('show'); 
    });
    ///set npk mandor from modal
    $('#tbl-sel-id-mandor tr').click(function (event) {
        var id = $(this).attr('id');
        var name = $(this).attr('attrname');
        if (typeof id !== "undefined") {
            $('#input-mandor-id').val($.trim(id));
            $('#mandor-modal').modal('hide');
        }
     });

    //modal nama
    $( "#btn-nama" ).click(function() {
        showAllrow("tbl-sel-id-nama");
        $('#nama-modal').modal('show'); 
    });
    ///set npk mandor from modal
    $('#tbl-sel-id-nama tr').click(function (event) {
        var id = $(this).attr('id');
        var name = $(this).attr('attrname');
        if (typeof id !== "undefined") {
            $('#input-nama-id').val($.trim(id));
            $('#nama-modal').modal('hide');
        }
     });

        //modal ktp
    $( "#btn-ktp" ).click(function() {
        showAllrow("tbl-sel-id-ktp");
        $('#ktp-modal').modal('show'); 
    });
    ///set npk mandor from modal
    $('#tbl-sel-id-ktp tr').click(function (event) {
        var id = $(this).attr('id');
        var name = $(this).attr('attrname');
        if (typeof id !== "undefined") {
            $('#input-ktp-id').val($.trim(id));
            $('#ktp-modal').modal('hide');
        }
     });

         //modal bagian
    $( "#btn-bag" ).click(function() {
        showAllrow("tbl-sel-id-bagian");
        $('#bagian-modal').modal('show'); 
    });
    ///set npk mandor from modal
    $('#tbl-sel-id-bagian tr').click(function (event) {
        var id = $(this).attr('id');
        var name = $(this).attr('attrname');
        if (typeof id !== "undefined") {
            $('#input-bag-id').val($.trim(id));
            $('#bagian-modal').modal('hide');
        }
     });

    $("#btn-mod-field").click(function() {        
        $('#modal-pilih-field').modal('show');
    });

    $('#field').multiSelect({
            selectableHeader: "<span style='font-weight:600;'>Lists</span>",
            selectionHeader: "<span style='font-weight:600;'>Selected</span>",
            selectableFooter: "<a class='btn btn-mini' id='select-all-field' style='font-weight:600;margin-top: 2px;'>Select All </a>",
            selectionFooter: "<a class='btn btn-mini' id='deselect-all-field' style='font-weight:600;margin-top: 2px;'>Deselect All</a>",
            dblClick:false
    });

    $('#select-all-field').click(function(){
        $('#field').multiSelect('select_all');
        return false;
    });

    $('#deselect-all-field').click(function(){
        $('#field').multiSelect('deselect_all');
        return false;
    });

});