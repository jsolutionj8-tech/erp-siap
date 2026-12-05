$(document).ready(function() {	
    loadDelimiter();
    loadDate();

	$(document).on('change',"input[id^='input-bulan']" ,function() {
	    var site_id = $("#input-site-id").val();
        var bulan  = $("#input-bulan").val(); 
        var tahun  = $("#input-tahun").val(); 
        var perkiraan  = $("#input-perkiraan-id").val();
        cekData(site_id,bulan,tahun,perkiraan);  
		
	});

	$(document).on('change',"input[id^='input-perkiraan-id']" ,function() {
		var site_id = $("#input-site-id").val();
        var bulan  = $("#input-bulan").val(); 
        var tahun  = $("#input-tahun").val(); 
        var perkiraan  = $("#input-perkiraan-id").val();
        cekData(site_id,bulan,tahun,perkiraan);
	});

    $(document).on('change',"input[id^='input-saldo-awal']" ,function() {
        var id = $(this).closest("tr").index();
        var saldo_awal = $(this).val();
        var jumlah = $("#input-jumlah"+id).val();
        saldo_awal = saldo_awal.replace(/\./g,''); 
        jumlah = jumlah.replace(/\./g,'');    
        var saldo_akhir = parseInt(saldo_awal) + parseInt(jumlah);
        $("#input-saldo-akhir"+id).autoNumeric('set', saldo_akhir);
    });

    // posting
    $("#btnPosting").on("click", function() {
        EnabledDetail();
        enabledHeading(); 
        var site_id = $("#input-site-id").val();
        var bulan  = $("#input-bulan").val(); 
        var tahun  = $("#input-tahun").val();    
        $('#selectedRow').val('-1');
        $('.form-submit').trigger('submit',['returnHid','submit','posting']); 
        loadData(site_id,bulan,tahun,'');        
    });
    // reverse
    $("#btnReverse").on("click", function() {
        var site_id = $("#input-site-id").val();
        var bulan  = $("#input-bulan").val(); 
        var tahun  = $("#input-tahun").val(); 
        var url = $("#urlReverse").val(); 
        var param = "kode_pt="+site_id+"&tahun="+tahun+"&bulan="+bulan;
        $.ajax({ // ajax call starts
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            type:'POST',
            success:function(out) { // Variable data contains the data we get from serverside
                var output=out.output;
                if(output == 'true') {
                    EnabledDetail();
                    loadData(site_id,bulan,tahun,'');
                }else if(output == 'is_trans') {
                    jAlert('Tidak bisa PROSES REVERSE, Batal Posting terlebih dahulu DATA TRANSAKSI JURNAL !!!','Alert');
                }else if(output == 'fail') {
                    jAlert("Gagal proses",'Warning');
                }
            }
        })        
    });

    $('#cetak-action').click(function() {
        var site_id = $("#input-site-id").val();
        var bulan   = $("#input-bulan").val(); 
        var tahun   = $("#input-tahun").val(); 
        var perkiraan   = $("#input-perkiraan-id").val(); 
        var url = $("#urlCetak").val(); 
        var url = url+'/'+site_id+'/'+tahun+'/'+bulan+'/'+perkiraan;
        window.open(url);  
    });
});
function cekData(site_id,bulan,tahun,perkiraan){

    if (typeof site_id === "undefined" || site_id.length == 0) {
         jAlert('Site belum diisi!','warning');
         $(this).val("");
        return false;
    }
    if (typeof tahun === "undefined" || tahun.length == 0) {
         jAlert('Tahun belum diisi!','warning');
         $(this).val("");
        return false;
    }
    var url = $("#urlSaldo").val(); 
    var param = "kode_pt="+site_id+"&tahun="+tahun+"&bulan="+bulan+"&perkiraan="+perkiraan;
    $.ajax({ // ajax call starts
        url: url, // JQuery loads serverside.php
        dataType: 'json', // Choosing a JSON datatype
        data: param,
        type:'POST',
        success:function(out) { // Variable data contains the data we get from serverside
            var output=out.output;
            if(output == 'true') {
                loadData(site_id,bulan,tahun,perkiraan);
            }else if(output == 'isi') {
                loadData(site_id,bulan,tahun,perkiraan);
            }else if(output == 'fail') {
                jAlert("Gagal proses",'Warning');
            }

        }
    })
}
function loadData(kode_pt,bulan,tahun,perkiraan){
	var url = $("#urlLoad").val(); 
	var param = "kode_pt="+kode_pt+"&tahun="+tahun+"&bulan="+bulan+"&perkiraan="+perkiraan;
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
                    if (row.flag2 == '2'){
                        sync="display:none;";
                        de_sync="";
                        color = "style='background-color:#009900'";
                    }else{
                        sync="";
                        de_sync="display:none;";
                        color = "style='background-color:#CC0000'";
                    }
                 	$('#tbl-input-row').append('<tr id="'+i+'">'
                                +'<td class="bottom">'
                                    +'<input id="chk-box'+i+'" type="checkbox" />'
                                +'</td>'
                                +'<td class="bottom"> '
                                    +'<button id="btn-sync'+i+'" type="button" class="btn btn-sync btn-sm detail" '+color+'>'
                                        +'<p id="sync'+i+'" class="fa  fa-rotate-right" style="margin:0 0 0px;'+sync+'"></p>'
                                        +'<p id="de-sync'+i+'" class="fa  fa-refresh" style="margin:0 0 0px;'+de_sync+'" ></p>'
                                    +'</button>'
                                +'</td>'
                                +'<td>'
                                    +'<input id="input-account'+i+'"  name="account[]"  class="form-control detail account" style="width:150px;" value="'+row.kode_perkiraan+'" readonly="reodnly">'
                                    +'<input type="hidden" id="hid-account'+i+'"  name="hid_account[]"  class="form-control detail" style="width:150px;" value="'+row.kode_perkiraan+'" readonly="reodnly">'
                                +'</td>'
                                +'<td>'
                                   +' <input id="input-desc'+i+'" name="description[]" class="form-control detail " style="width:300px;" readonly="reodnly" value="'+$.trim(row.nama_perkiraan)+'">'
                                +'</td>'
                                +'<td>'
                                   +'<input id="input-saldo-awal'+i+'" name="saldo_awal[]" class="form-control detail currency" style="width:120px;" value="'+row.saldo_awal+'">'
                                +'</td>'
                                +'<td>'
                                    +'<input id="input-jumlah'+i+'" name="jumlah[]" class="form-control detail currency" style="width:120px;" value="'+row.jumlah+'" readonly="reodnly">'
                                +'</td>'
                                +'<td>'
                                    +'<input id="input-saldo-akhir'+i+'" name="saldo_akhir[]" class="form-control detail currency" style="width:120px;" value="'+row.saldo_akhir+'" readonly="reodnly">'
                                +'</td>  '                              
                            +'</tr>');
                });  
                //loadNumber();
                loadDelimiter();
                $("#id_posting").val(id_posting);
                $("#tgl_posting").val(tgl_posting);
                if (id_posting != ''){
                    disabledDetail();
                }else{
                    EnabledDetail();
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
    
    