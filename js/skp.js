
$(document).ready(function() { 
    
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
                                            +'<input id="chk-brbox'+i+'" type="checkbox" class="detail" />'
                                        +'</td>'
                   
                                        +'<td>'                                
                                            +'<div class="input-group custom-search-form">'
                                                +'<input id="input-kode'+i+'"  name="kode[]"   class="form-control detail notempty" style="cursor:pointer !important;width:100px;"   value="-">'
                                                +'<span class="input-group-btn">'
                                                    +'<button id="btn-kode'+i+'" class="btn btn-default detail" type="button" >'
                                                        +'<i class="fa fa-chevron-down"></i>'
                                                    +'</button>'
                                                +'</span>'
                                            +'</div>'    
                                        +'</td>'
                                        
                                        +'<td>'
                                           +'<input id="input-nama'+i+'" readonly="readonly" name="nama[]"  class="form-control detail width-300"   value="-">'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-start'+i+'"  name="start[]"  class="form-control detail width-100"   value="-">'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-id'+i+'"  name="id[]"  class="form-control detail width-80"   value="-">'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-hari'+i+'"  name="hari[]"  class="form-control detail width-80"   value="-">'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-hour'+i+'"  name="hour[]"  class="form-control detail width-100"   value="-">'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-man'+i+'"  name="man[]"  class="form-control detail width-80"   value="-">'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-end'+i+'" readonly="readonly" name="end[]"  class="form-control detail width-100"   value="-">'
                                        +'</td>'
                                     +'</tr>');
            var jum = parseInt(baris)+1;
            $('#jml').html('Jumlah Baris :'+jum);

         $('.dataTables_scrollBody').scrollTop(99999999);
    });   


});