$(document).ready(function() {
    $("#btn-add").click(function() {
        add_row();
    });
    

    $("#btn-save").click(function() {
        $('#method').val('insert:all');

        //check heading
        var check = new Array();
        $('#head-modul :input').not(':button, .n_need').each(function(i,row){
            var value = $(this).val();
            check.push(value);
        });

        if(jQuery.inArray('', check )!= -1){
            jAlert("Heading ada yang kosong!","Warning");
            return false;
        };

        //check detail
        var pool = new Array();
        $('.main').each(function(i,row) {
            var value = $(this).val();
            pool.push(value);
        });

        if(jQuery.inArray('', pool )!= -1 || jQuery.inArray('-', pool )!= -1){
            jAlert("Data ada yang kosong!","Warning");
            return false;
        };

        var sorted_arr = pool.sort(); // You can define the comparing function here. 
        var results = [];
        for (var i = 0; i < pool.length - 1; i++) {
            if (sorted_arr[i + 1].toLowerCase() == sorted_arr[i].toLowerCase()) {
                results.push(sorted_arr[i]);
            }
        }

        if (results.length > 0 ) {
            jAlert("Data ada yang sama!","Warning");
            return false;
        };


        var dis = new Array();
        $(".form-submit :input").not('.n_need').each(function(i,row){
            if ($(this).attr('disabled') == 'disabled') {
              dis.push($(this).attr('id'));  
            };
        });

        
        $(".form-submit :input").not(':button, .n_need').removeAttr('disabled');

        event.preventDefault();
        $(".backdrop").css("display","block");
        $(".modals").css("display","block");
        $.ajax({ // ajax call starts
            type : 'POST',
            url: $('.form-submit').attr('action'), // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: $('.form-submit').serialize(),
            success: function(data) // Variable data contains the data we get from serverside
            {   
                if(data.output == 'true'){
                   jAlert("Data berhasil disimpan!",'Warning');
                }else{
                    jAlert("Error!","WARNING");
                }
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
            },
            error: function(XMLHttpRequest, textStatus, errorThrown) {
                jAlert("Error "+errorThrown,'WARNING');
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
            }   
        });

        $.each(dis, function( key, value ) {
            $('#'+value).attr('disabled','disabled');
        });
        return false;
    });

    $("#btn-destroy").click(function() {
        $('#method').val('delete');
        
        //check heading
        var check = new Array();
        var dis1 = new Array();

        $('#head-modul :input').not(':button, .n_need').each(function(i,row){
            var value = $(this).val();
            check.push(value);
        });

        if(jQuery.inArray('', check )!= -1){
            jAlert("Heading ada yang kosong!","Warning");
            return false;
        };

        $(".form-submit :input").not('.n_need').each(function(i,row){
            if ($(this).attr('disabled') == 'disabled') {
              dis1.push($(this).attr('id'));  
            };
        });

        $(".form-submit :input").not(':button, .n_need').removeAttr('disabled');
        var param = $('#top-modul :input').serialize()+'&'
                    +$('#head-modul :input').serialize();


        jConfirm('Apakah anda yakin akan menghapus semua data ini?', 'Confirmation Dialog', function(r) {
            if(r){
                $.ajax({ // ajax call starts
                    type : 'POST',
                    url: $('.form-submit').attr('action'), // JQuery loads serverside.php
                    dataType: 'json', // Choosing a JSON datatype
                    data: param,
                    success: function(data) // Variable data contains the data we get from serverside
                    {   
                        if(data.output == 'true'){
                            var url = $('#u_delete').val();
                            window.open(url,"_self");
                        }else{
                            $.each(dis1, function( key, value ) {
                                $('#'+value).attr('disabled','disabled');
                            });
                            jAlert('Gagal Hapus Data!!','Warning');
                        }
                        $(".backdrop").css("display","none");
                        $(".modals").css("display","none");   
                    },error: function(XMLHttpRequest, textStatus, errorThrown) {
                        $.each(dis1, function( key, value ) {
                            $('#'+value).attr('disabled','disabled');
                        });
                        jAlert("Error "+errorThrown,'WARNING');
                        $(".backdrop").css("display","none");
                        $(".modals").css("display","none");
                    }  
                });
            }
        });
    });

    $("#btn-clean").click(function(event) {
        $('#method').val('hapus');
        
        var dis1 = new Array();
        $(".form-submit :input").not('.n_need').each(function(i,row){
            if ($(this).attr('disabled') == 'disabled') {
              dis1.push($(this).attr('id'));  
            };
        });

        $(".form-submit :input").not(':button, .n_need').removeAttr('disabled');
        var param = $('#top-modul :input').serialize()+'&'
                    +$('#head-modul :input').serialize()+'&'
                    +$('input[id^="chk-box"]:checked').closest('tr').find('input').serialize(); 

        jConfirm('Apakah anda yakin akan baris ini?', 'Confirmation Dialog', function(r) {
            if(r){
                $.ajax({ // ajax call starts
                    type : 'POST',
                    url: $('.form-submit').attr('action'), // JQuery loads serverside.php
                    dataType: 'json', // Choosing a JSON datatype
                    data: param,
                    success: function(data) // Variable data contains the data we get from serverside
                    {   
                        if(data.output == 'true'){
                            $('input[id^="chk-box"]:checked').each(function(i,row) {
                                $(this).closest('tr').remove();
                            });

                            if ($('input[id^="chk-box"]').closest('table tr').length == 0) {
                                reset_data();
                            };
                        }else{
                            jAlert("Error!","warning");
                        }
                    },error: function(XMLHttpRequest, textStatus, errorThrown) {
                        jAlert("Error "+errorThrown,'WARNING');
                        $(".backdrop").css("display","none");
                        $(".modals").css("display","none");
                    }
                });

                $.each(dis1, function( key, value ) {
                    $('#'+value).attr('disabled','disabled');
                });
            }
        });            
    });

    $('button[id^="btn-report"]').click(function(event) {
        if (typeof rep_prerequisites !== 'undefined' && $.isFunction(rep_prerequisites)) {
            var result = rep_prerequisites();
            if (result == false) {
                return false;
            };
        }

        var dis = new Array();
        $(".form-submit :input").not('.n_need').each(function(i,row){
            if ($(this).attr('disabled') == 'disabled') {
              dis.push($(this).attr('id'));  
            };
        });
        
        $(".form-submit :input").removeAttr('disabled');
        var url = $(this).attr('url')+'?'+$('#head-modul :input').serialize()+'&tipe='+$(this).attr('tipe');
        $.each(dis, function( key, value ) {
            $('#'+value).attr('disabled','disabled');
        });

        window.open(url);
        return false;
    });
});