$(document).ready(function() {	
    loadDelimiter();
    loadDate();

    // posting
    $("#btnProses,#btnPosting,#btnReverse").on("click", function() {

        EnabledDetail();
        enabledHeading(); 
        var act = $(this).attr('action');
        var site_id = $("#input-site-id").val();
        var bulan  = $("#input-bulan").val(); 
        var tahun  = $("#input-tahun").val();  
        var perkiraan  = $("#input-perkiraan-id").val(); 
        if (typeof site_id === "undefined" || site_id.length == 0) {
             jAlert('Site belum diisi!','warning');
            return false;
        }
        if (typeof tahun === "undefined" || tahun.length == 0) {
             jAlert('Tahun belum diisi!','warning');
            return false;
        }
        if (typeof bulan === "undefined" || bulan.length == 0) {
             jAlert('Bulan belum diisi!','warning');
            return false;
        } 
        $('#selectedRow').val('-1');
        $('.form-submit').trigger('submit',['budget','submit',act]); 
        if (act == 'reverse'){
            $("#statusPosting").html("Belum");
            
        }else if (act == 'posting'){
            $("#statusPosting").html("Sudah");
            disabledDetail();
        }
    });

	$(document).on('change',"input[id^='input-bulan']" ,function() {
	    var site_id = $("#input-site-id").val();
        var bulan  = $("#input-bulan").val(); 
        var tahun  = $("#input-tahun").val(); 
        var dept  = $("#input-dept-id").val(); 
        var perkiraan  = $("#input-perkiraan-id").val();
        loadData(site_id,bulan,tahun,perkiraan,dept); 
		
	});

	$(document).on('change',"input[id^='input-perkiraan-id'],input[id^='input-dept-id']" ,function() {
		var site_id = $("#input-site-id").val();
        var bulan  = $("#input-bulan").val(); 
        var tahun  = $("#input-tahun").val(); 
        var dept  = $("#input-dept-id").val(); 
        var perkiraan  = $("#input-perkiraan-id").val();
        loadData(site_id,bulan,tahun,perkiraan,dept);
	});

    $('#cetak-action,#cetak-action2').click(function() {
        var site_id = $("#input-site-id").val();
        var bulan   = $("#input-bulan").val(); 
        var tahun   = $("#input-tahun").val(); 
        var type    = $(this).attr('jenis'); 
        var url = $("#urlCetak").val(); 
        var url = url+'/'+site_id+'/'+tahun+'/'+bulan+'/'+type;
        window.open(url);  
    });

    $(document).on('change',"input[id^='input-saldo-awal']" ,function() {
        EnabledDetail();
        enabledHeading();

        $('#selectedRow').val($(this).closest('tr').attr('id'));
        var index = $('#selectedRow').val();     
        $('.form-submit').attr('sync',$(this).attr('id'));
        $('.form-submit').trigger('submit',['budget','submit','update_budget']); 
           
        disabledHeading();   
        
    });

});

function loadData(kode_pt,bulan,tahun,perkiraan,dept){
    var flag_budget = "";
    if (typeof kode_pt === "undefined" || kode_pt.length == 0) {
         jAlert('Site belum diisi!','warning');
        return false;
    }
    if (typeof bulan === "undefined" || bulan.length == 0) {
         jAlert('Bulan belum diisi!','warning');
        return false;
    }
    if (typeof tahun === "undefined" || tahun.length == 0) {
         jAlert('Tahun belum diisi!','warning');
        return false;
    }    
    var url = $("#urlLoad").val(); 
    var param = "kode_pt="+kode_pt+"&tahun="+tahun+"&bulan="+bulan+"&perkiraan="+perkiraan+"&dept="+dept;
    $.ajax({ // ajax call starts
        url: url , // JQuery loads serverside.php
        dataType: 'json', // Choosing a JSON datatype
        data: param,
        type:'POST',
        success: function(data) // Variable data contains the data we get from serverside
        { 
            var dor     =   new Array;
            var n = data.data.length; 
            $('#tbl-input-row').html('');     
            if (n > 0){         
                 
                var html = "";

                var id_posting="";
                var tgl_posting="";
                var sync="";
                var de_sync="";
                var color="";
                $.each(data.data, function(i,row){
                    id_posting = row.id_posting;
                    tgl_posting = row.tanggal_posting;
                    flag_budget = row.flag_budget;
                    if (row.flag3 == '2'){
                        sync="display:none;";
                        de_sync="";
                        color = "style='background-color:#009900'";
                    }else{
                        sync="";
                        de_sync="display:none;";
                        color = "style='background-color:#CC0000'";
                    }
                    if (row.status_aktivity == 't'){
                        var readonly_budget = 'readonly="readonly"';
                        var button_activity  = '<button id="btn-aktifitas'+i+'" action="proses" type="button" name="btn-aktifitas"  class="btn btn-primary btn-sm detail" >Aktifitas </button>';
                    }else{
                        var readonly_budget ='';
                        var button_activity  ='';
                    }
                    
                    $('#tbl-input-row').append('<tr id="'+i+'">'
                                +'<td class="bottom">'
                                    +'<input id="chk-box'+i+'" type="checkbox" />'
                                +'</td>'
                                +'<td>'
                                    +'<input id="input-account'+i+'"  name="account[]"  class="form-control detail account" style="width:150px;" value="'+row.kode_perkiraan+'" readonly="reodnly">'
                                    +'<input type="hidden" id="hid-account'+i+'"  name="hid_account[]"  class="form-control detail" style="width:150px;" value="'+row.kode_perkiraan+'" readonly="reodnly">'
                                +'</td>'
                                +'<td>'
                                   +' <input id="input-desc'+i+'" name="description[]" class="form-control detail " style="width:300px;" readonly="reodnly" value="'+$.trim(row.nama_perkiraan)+'">'
                                +'</td>'
                                +'<td>'
                                   +'<input id="input-saldo-awal'+i+'" name="jumlah[]" class="form-control detail currency"  '+readonly_budget+'style="width:120px;" value="'+row.bsaldo_awal+'">'
                                +'</td>'
                                +'<td>'
                                    +'<input id="input-jumlah'+i+'" name="koreksi[]" class="form-control detail currency" style="width:120px;" value="'+row.bkoreksi+'" readonly="reodnly">'
                                +'</td>'
                                +'<td>'
                                    +'<input id="input-saldo-akhir'+i+'" name="budget_akhir[]" class="form-control detail currency" value="'+row.bsaldo_akhir+'" style="width:120px;"  readonly="reodnly">'
                                +'</td>  '    
                                +'<td>'
                                    +button_activity
                                +'</td> '                         
                            +'</tr>');
                });  
                //loadNumber();
                loadDelimiter();

                if (flag_budget == 't'){
                    $("#statusPosting").html("Sudah"); 
                    disabledDetail();
                }else{
                    $("#statusPosting").html("Belum"); 
                }
                len = $('#fixed-table tr:last').attr('id');           
                if (typeof len == 'undefined' ){
                    len = -1;
                }
                var jum = parseInt(len)+1;
                $('#jml').html('Jumlah Baris :'+jum);
 
            }
          $(".backdrop2").css("display","none");
          $(".modals2").css("display","none");            
            
        }
    }); 
}