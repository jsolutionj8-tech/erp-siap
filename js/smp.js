
$(document).ready(function() { 
  loadDelimiter();
    var d = new Date();
    var m = d.getMonth()+1;
    if (m < 10 ){
      m = '0'+m;
    }  
    var  tgl = $("#tanggal").val();
    // tombol tambah baris
     $( "#btn-add-row" ).click(function() {

            len = $('#fixed-table tr:last').attr('id');           

            if (typeof len == 'undefined'){
               var i = 0;     
               var baris= 0;
            }else{
               var i = parseInt(len) + 1;    
               var baris = $('input[id^="input-kode"]').length; 
            }

             $('#tbl-input-row').append('<tr id="'+i+'">'
                                        +'<td class="bottom">'
                                            +'<input id="chk-brbox'+i+'" name="cek[]" value="cek'+i+'" type="checkbox" class="" checked/>'
                                        +'</td>'
                   
                                        +'<td>'                                
                                            +'<div class="input-group custom-search-form">'
                                                +'<input id="input-kode'+i+'"  name="kode[]"   class="form-control  notempty" style="cursor:pointer !important;width:100px;"   value="-">'
                                                +'<input type="hidden" id="hid-input-kode'+i+'"  name="hid_kode[]"   class="form-control  notempty" style="cursor:pointer !important;width:100px;"   value="-">'
                                                +'<span class="input-group-btn">'
                                                    +'<button id="btn-kode-maintenance'+i+'" class="btn btn-default " type="button" >'
                                                        +'<i class="fa fa-chevron-down"></i>'
                                                    +'</button>'
                                                +'</span>'
                                            +'</div>'    
                                        +'</td>'
                                        
                                        +'<td>'
                                           +'<input id="input-nama'+i+'" readonly="readonly" name="nama[]"  class="form-control  width-300"   value="-">'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-start'+i+'"  name="start[]"  class="form-control  width-100 date"   value="'+tgl+'">'
                                        +'</td>'
                                        +'<td>'
                                           +'<div class="input-group custom-search-form">'
                                                 +'<input id="input-kode-kerja'+i+'"  name="kode_kerja[]"  class="form-control  width-80"    >'
                                                +'<span class="input-group-btn">'
                                                    +'<button id="btn-kode-kerja'+i+'" class="btn btn-default " type="button" >'
                                                        +'<i class="fa fa-chevron-down"></i>'
                                                    +'</button>'
                                                +'</span>'
                                            +'</div>'
                                        +'</td>'
                                        +'<td>'
                                          +'<div class="input-group custom-search-form">'
                                                +'<input id="input-status-prior'+i+'"  name="status_prior[]"  class="form-control  width-40" value="-">'
                                                +'<span class="input-group-btn">'
                                                    +'<button id="btn-status-prior'+i+'" class="btn btn-default " type="button" >'
                                                       +'<i class="fa fa-chevron-down"></i>'
                                                    +'</button>'
                                                +'</span>'
                                            +'</div>'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-hari'+i+'"  name="hari[]"  class="form-control  width-80"   value="1">'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-hour'+i+'"  name="hour[]"  class="form-control  width-100"   value="-">'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-man'+i+'"  name="man[]"  class="form-control  width-80"   value="1">'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-end'+i+'" readonly="readonly" name="end[]"  class="form-control  width-100 date"   value="'+tgl+'">'
                                        +'</td>'
                                     +'</tr>');
            var jum = parseInt(baris)+1;
            $('#jml').html('Jumlah Baris :'+jum);

         $('.dataTables_scrollBody').scrollTop(99999999);
    });   
    
    $("#btnProses").on("click", function() {
        enabledHeading(); 
        $('#selectedRow').val('-1');
        $('.form-submit').trigger('submit',['returnHid','submit','proses_plan']); 

    });

    $("#btnReschedule").on("click", function() {
        enabledHeading(); 
        $('#selectedRow').val('-1');
        $('.form-submit').trigger('submit',['returnHid','submit','proses_reschedule']); 
    });

});


function load_data(type){
    var d = new Date();
    var m = d.getMonth()+1;
    if (m < 10 ){
      m = '0'+m;
    }
    var now = d.getDate()+'/'+m+'/'+d.getFullYear();
    var tgl = $("#tanggal").val();
    var kode_pt = $('#kode_pt').val();
    var kode = $('#kategori').val();
    var no_asset = $('#no_asset').val();

    
    var param = $.param({ 'kode_pt' :  kode_pt, 'kode': kode, 'no_asset': no_asset});
    if (kode_pt.length == 0 ) {
        return false;
    };

    if (type == 'loadFromKategori'){
        u_load = u_load;
    }else if (type == 'loadFromTable'){
        u_load = u_load_table;
    }

    $.ajax({ // ajax call starts
        type : 'POST',
        url: u_load, // JQuery loads serverside.php
        dataType: 'json', // Choosing a JSON datatype
        data: param,
        success: function(data) // Variable data contains the data we get from serverside
        {   
          
            var n = data.data.length;
            if (n != 0) {
                var i=0;
                var len = $('#tbl-input-row').length;
                var sat = $('#tbl-input-row tr:first').find('td:nth-child(2)').find('input:text').val();
                  if (len >= 1  && sat == "-" && typeof sat != 'undefined') {
                    $('#tbl-input-row').html('');
                }
                var tgl_plan='';
                $.each(data.data, function(i,row){
                  if (row.kode_kerja == null){
                    var kode_kerja ="";
                  }else{
                    var kode_kerja =row.kode_kerja;

                  }
                    if (type == 'loadFromKategori'){
                      tgl_plan = now;
                    }else if (type =='loadFromTable'){
                      tgl_plan = row.tgl_end;
                    }

                    
                    $('#tbl-input-row').append('<tr id="'+i+'">'
                                        +'<td class="bottom">'
                                            +'<input id="chk-box'+i+'" name="cek[]" value="cek'+i+'" type="checkbox" class="" checked/>'
                                        +'</td>'
                   
                                        +'<td>'                                
                                            +'<div class="input-group custom-search-form">'
                                                +'<input id="input-kode'+i+'"  name="kode[]"   class="form-control  notempty" style="cursor:pointer !important;width:100px;"   value="'+row.kode_maintenance+'">'
                                                +'<input type="hidden" id="hid-input-kode'+i+'"  name="hid_kode[]"   class="form-control  notempty" style="cursor:pointer !important;width:100px;"   value="'+row.kode_maintenance+'">'
                                                +'<span class="input-group-btn">'
                                                    +'<button id="btn-kode-maintenance'+i+'" class="btn btn-default " type="button" >'
                                                        +'<i class="fa fa-chevron-down"></i>'
                                                    +'</button>'
                                                +'</span>'
                                            +'</div>'    
                                        +'</td>'
                                        
                                        +'<td>'
                                           +'<input id="input-nama'+i+'" readonly="readonly" name="nama[]"  class="form-control  width-300"    value="'+row.nama_maintenance+'">'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-start'+i+'"  name="start[]"  class="form-control  width-100"    value="'+tgl+'">'
                                        +'</td>'
                                        +'<td>'                                          
                                            +'<div class="input-group custom-search-form">'
                                                 +'<input id="input-kode-kerja'+i+'"  name="kode_kerja[]"  class="form-control  width-80"    value="'+kode_kerja+'">'
                                                +'<span class="input-group-btn">'
                                                    +'<button id="btn-kode-kerja'+i+'" class="btn btn-default " type="button" >'
                                                        +'<i class="fa fa-chevron-down"></i>'
                                                    +'</button>'
                                                +'</span>'
                                            +'</div>'   
                                        +'</td>'
                                        +'<td>'
                                          +'<div class="input-group custom-search-form">'
                                                +'<input id="input-status-prior'+i+'"  name="status_prior[]"  class="form-control  width-40" value="3">'
                                                +'<span class="input-group-btn">'
                                                    +'<button id="btn-status-prior'+i+'" class="btn btn-default " type="button" >'
                                                       +'<i class="fa fa-chevron-down"></i>'
                                                    +'</button>'
                                                +'</span>'
                                            +'</div>'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-hari'+i+'"  name="hari[]"  class="form-control  width-80 date"   value="'+row.periode+'">'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-hour'+i+'"  name="hour[]"  class="form-control  width-100"   value="'+row.time+'"">'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-man'+i+'"  name="man[]"  class="form-control  width-80"   value="'+row.man+'">'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-end'+i+'" readonly="readonly" name="end[]"  class="form-control  width-100 date"   value="'+tgl_plan+'"">'
                                        +'</td>'
                                     +'</tr>');
                    i++;
                }); 
                $('.dataTables_scrollBody').scrollTop(99999999);
                 len = $('#fixed-table tr:last').attr('id');           

                  if (typeof len == 'undefined'){
                     var i = 0;     
                     var baris= 0;
                  }else{
                     var i = parseInt(len) + 1;    
                     var baris = $('input[id^="input-end"]').length; 
                  }
       
                $('#jml').html('Jumlah Baris :'+baris);
            }else{
                jAlert('DATA KOSONG!','Warning');
            }
        }
    });
}
