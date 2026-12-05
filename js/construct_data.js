//calling global ajax
$(document).ready(function() {
    check_posting();
    $(".date").mask("99/99/9999",{placeholder:"dd/mm/yyyy"});

    var table = $("#table-fixed").DataTable({
        "scrollY":"420px",
        "scrollX":"0px",
        "scrollCollapse": false,
        "paging": false,
        "bFilter": false, 
        "bInfo": false,
        "bSort": false,
        "bAutoWidth": false,
        //"bAutoWidth": false // Disable the auto width calculation 
    });

    $(window).resize( function () {
        table.columns.adjust();
    });

    $(document).on('click',"button[id^='btn-sync']" ,function() {
        var empty = '';
        var site_id = $('#input-site-id').val();
        var modul = $('#modul').val();
        var global_flag = [];

        $('#method').val('insert');

        if (typeof site_id === "undefined" || site_id.length == 0) {
            jAlert('Site kosong!','Warning');
            return false;
        }

        if (modul == 'acc:setup_template') {
            if (typeof $('#input-bagian-id').val() === "undefined" || $('#input-bagian-id').val().length == 0) {
                jAlert('Jenis Template kosong!','Warning');
                return false;
            }
        };

        if (modul == 'acc:trans_bukti_pengeluaran') {
            if ((typeof $('#kdperk-id').val() === "undefined" || $('#kdperk-id').val().length == 0) 
                && (typeof $('#kdakt-id').val() === "undefined" || $('#kdakt-id').val().length == 0)
                && (typeof $('#trans-id').val() === "undefined" || $('#trans-id').val().length == 0)) {
                jAlert('Kode Perkiraan atau Kode Aktivitas atau Transaksi Kosong!!','Warning');
                return false;
            }
        };


        $(this).closest('tr').find('input:text').each(function(i,row) {
            if (modul == 'TRUE') {
                //set all
            }else if(modul == 'inv:setup_sup' || modul == 'sal:setup_buy'){
                if (i == 0 || i == 1 ) {
                    if ($(this).val().length == 0) {
                        empty='ado';
                    }
                }; 
            }
        });

        if (empty == 'ado') {
            jAlert('Field ada yg kosong','Warning');
            return false;
        };

        global_flag.push({
            icon : $(this).attr('id')
        });

        if (modul == 'acc:setup_kd_perk' 
            || modul == 'acc:setup_kd_akt'
            || modul == 'acc:setup_jtemplate' 
            || modul == 'acc:setup_template') {
            if (check_primary(this,'input-kode-id')) {
                $("#tbl-input-row :input").removeAttr("disabled");
                $('#selectedRow').val(parseInt($(this).closest('tr').index()));
                $('.form-submit').trigger('submit',['save:row',global_flag,'']); 
            };
        }else if(modul == 'inv:setup_sup' || modul == 'sal:setup_buy'){
            $("#tbl-input-row :input").removeAttr("disabled");
            var odx = $(this).closest('tr').index();
            var asuw = 0;
            if (parseInt(odx) > 1) {
                asuw = parseInt(odx)/2;
            };
            $('#selectedRow').val(parseInt(asuw));
            $('.form-submit').trigger('submit',['save:double-row',global_flag,'']); 
        }else{
            $("#tbl-input-row :input").removeAttr("disabled");
            $('#selectedRow').val(parseInt($(this).closest('tr').index()));
            $('.form-submit').trigger('submit',['save:row',global_flag,'']); 
        }

        if (modul == 'acc:setup_kd_akt') {
            var level = $(this).closest('tr').find("input[id^='input-level-id']").val();
            $('#input-level-id').val(level);
        };

        $('.primary').each(function () {
            $(this).closest('tr').find('input[id^="input-last-id"]').attr('value',$(this).val());
        });
    });

    $("#btn-add-row" ).click(function() {
        var empty = '';
        var site_id = $('#input-site-id').val();
        var modul = $('#modul').val();

        if (typeof site_id === "undefined" || site_id.length == 0) {
            jAlert('Site kosong!','Warning');
            return false;
        }

        if ($('#flag').val() == '2' || $('#head-flag').val() == '2') {
            jAlert('Harus batal simpan dahulu!','Warning');
            return false;
        };

         if (modul == 'inv:setup_sup' || modul == 'sal:setup_buy') {
            var len = $('#tbl-input-row tr:last').closest('tr').prev().attr('index');
        }else{
            var len = $('#tbl-input-row tr:last').closest('tr').attr('index');
        };
        
        var i = parseInt(len) + 1;
        $('#tbl-input-row').find('tr').each(function(x,cow) {
            $(this).find('input:text').each(function(y,bow) {

                if (bow.id.substring(0,13) == 'input-kode-id') {
                    if (bow.value.length == 0 || bow.value.replace(/-/g,'') == "00000000") {
                         empty='ado';
                    };
                };

                if (bow.id.substring(0,13) == 'input-name-id') {
                    if (bow.value.length == 0) {
                         empty='ado';
                    };
                };
            });
        });

        if (empty == 'ado') {
            jAlert('Field ada yg kosong','Warning');
            return false;
        };

        if (modul == 'inv:setup_sup') {
            var get_kode = $('#tbl-input-row>tr:last').prev('tr').find('td:nth-child(3)').children().val();
            var kode = get_kode.split('.');
            var kode_depan = parseInt(kode[0])+1;
            var zero = new Padder(5);
            var full_kode = zero.pad(kode_depan)+'.'+kode[1];
            var array_data = [full_kode,'','','','','','','','','1'];
            append_table('',i,array_data);
        }else if(modul == 'sal:setup_buy'){
            var get_kode = $('#tbl-input-row>tr:last').prev('tr').find('td:nth-child(3)').children().val();
            var kode = get_kode.split('.');
            var kode_depan = parseInt(kode[0])+1;
            var zero = new Padder(5);
            var full_kode = zero.pad(kode_depan)+'.'+kode[1];
            var array_data = [full_kode,'','','','','','','','','','','','1'];
            append_table('',i,array_data);
        }else if (modul == 'inv:setup_jenis') {  
            var get_kode = $('#tbl-input-row>tr:last').find('td:nth-child(3)').children().val();
            var zero = new Padder(2);
            var kode = parseInt(get_kode)+1;
            var full_kode = zero.pad(kode);
            var array_data = [full_kode,'','1',''];
            append_table('3',i,array_data);
        }else if (modul == 'acc:setup_kd_perk'){
            var array_data = ['00000000','-','-',' - -  -  -  ','-','FALSE','1'];
            append_table(i,true,array_data);
        }else if (modul == 'acc:setup_kd_akt'){
            var array_data = ['00000000','-','-',' - -  -  -  ',' - -  -  -  ','-','-','1'];
            append_table(i,true,array_data);
        }else if (modul == 'acc:setup_jtemplate'){
            var array_data = ['','','1'];
            append_table(i,true,array_data);
        }else if (modul == 'acc:setup_template'){
            var array_data = ['','','D','1','1'];
            append_table(i,true,array_data);
        }else if (modul == 'acc:trans_bukti_pengeluaran'){
            var array_data = ['','','0','1'];
            append_table(i,true,array_data);
        }else if (modul == 'spk:trans_ppk'){
            var array_data = ['-','-','-','0','0','0','0','1'];
            append_table(i,true,array_data);
        }
        var jum = parseInt(i)+1;
        $('#jml').html('Jumlah Baris :'+jum);
    });

    $("#btn-simpan" ).click(function() {
        var empty = '';
        var site_id = $('#input-site-id').val();
        var modul = $('#modul').val();

        $('#method').val('insert');

        if (site_id.length == 0) {
            jAlert("Tidak Ada data yang Disimpan...!",'Warning');
        }else{
            $('#tbl-input-row').find('tr').each(function(x,cow) {
                $(this).find('input:text').each(function(y,bow) {
                    if (bow.id.substring(0,13) == 'input-kode-id') {
                        if (bow.value.length == 0) {
                             empty='ado';
                        };
                    };

                    if (bow.id.substring(0,13) == 'input-name-id') {
                        if (bow.value.length == 0) {
                             empty='ado';
                        };
                    };
                });
            });

            if (empty == 'ado') {
                jAlert('Field ada yg kosong','Warning');
                return false;
            };

            if (modul == 'acc:setup_template') {
                if (typeof $('#input-bagian-id').val() === "undefined" || $('#input-bagian-id').val().length == 0) {
                    jAlert('Jenis Template kosong!','Warning');
                    return false;
                }
            };

            if (modul == 'acc:trans_bukti_pengeluaran') {
                if ((typeof $('#kdperk-id').val() === "undefined" || $('#kdperk-id').val().length == 0) 
                    && (typeof $('#kdakt-id').val() === "undefined" || $('#kdakt-id').val().length == 0)
                    && (typeof $('#trans-id').val() === "undefined" || $('#trans-id').val().length == 0)) {
                    jAlert('Kode Perkiraan atau Kode Aktivitas atau Transaksi Kosong!!','Warning');
                    return false;
                }
            };

            if (modul == 'acc:setup_kd_perk' || modul == 'acc:setup_kd_akt' || modul == 'acc:setup_jtemplate' || modul == 'acc:setup_template') {
                if (check_allprimary('input-kode-id')) {
                    $("#tbl-input-row :input").removeAttr("disabled");
                    $('#selectedRow').val('-1');
                    $('.form-submit').trigger('submit','save:all#notlock');
                    $('input[id^="check-all"]').prop('checked', false);
                };
            }else{
                $("#tbl-input-row :input").removeAttr("disabled");
                $('#selectedRow').val('-1');
                $('.form-submit').trigger('submit','save:all#notlock');
                $('input[id^="check-all"]').prop('checked', false);
            }
        }
    });

    $("#btn-batal1" ).click(function() {
        var site_id = $('#input-site-id').val();
        var modul = $('#modul').val();
        $('#method').val('update');
        if (modul == 'inv:setup_sup' || modul == 'sal:setup_buy') {
            populate_pool('double');
        }else{
            populate_pool('single');
        };
        
        if (site_id.length == 0) {
            jAlert("Tidak berhasil!",'Warning');
        }else{
            $("#blok-key").css('display','none');   
            $(".backdrop").css("display","block");
            $(".modals").css("display","block");
            
            $("#tbl-input-row :input").removeAttr("disabled");
            $('#selectedRow').val('-1');

            
            $.ajax({ 
                type:'POST',// ajax call starts
                url: $('form').attr('action'), // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: $('form').serialize(),
                success: function(out) // Variable data contains the data we get from serverside
                { 
                    var output=out.output;
                    if(output == 'true') {
                        $('input[id^="chk-box"]').each(function () {
                            if (this.checked) {
                                $(this).closest('tr').find('div[id^="flag"]').attr('value','1');
                            }
                        });
                        $('#head-flag').val('1');
                        $('#blok-key').hide();
                    }
                    show_sync('#tbl-input-row',1);
                    $('input[id^="check-all"]').prop('checked', false);
                    $(".backdrop").css("display","none");
                    $(".modals").css("display","none");             
                }  
            });  
        }
    });

    $("#btn-batal" ).click(function() {
        var site_id = $('#input-site-id').val();
        var modul = $('#modul').val();
        $('#method').val('update');
        if (modul == 'inv:setup_sup' || modul == 'sal:setup_buy') {
            populate_pool('double');
        }else{
            populate_pool('single');
        };
        
        if (site_id.length == 0) {
            jAlert("Tidak berhasil!",'Warning');
        }else{
            $("#blok-key").css('display','none');   
            $(".backdrop").css("display","block");
            $(".modals").css("display","block");
            
            $("#tbl-input-row :input").removeAttr("disabled");
            $('#selectedRow').val('-1');

            $.ajax({ 
                type:'POST',// ajax call starts
                url: $('form').attr('action'), // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: $('form').serialize(),
                success: function(out) // Variable data contains the data we get from serverside
                { 
                    var output=out.output;
                    if(output == 'true') {
                        $('input[id^="chk-box"]').each(function () {
                            $(this).closest('tr').find('div[id^="flag"]').attr('value','1');
                        });
                        $('#head-flag').val('1');
                        $('#blok-key').hide();
                    }
                    show_sync('#tbl-input-row',1);
                    $('input[id^="check-all"]').prop('checked', false);
                    $(".backdrop").css("display","none");
                    $(".modals").css("display","none");             
                }  
            });  
        }
    });

    $("#btn-hapus-detail").on('click', function() {
        jConfirm('Apakah anda yakin akan menghapus semua data ini?', 'Confirmation Dialog', function(r) {
            if(r){
                var site_id = $('#input-site-id').val();
                var modul = $('#modul').val();

                $('#method').val('delete');
                
                if (modul == 'inv:setup_sup' || modul == 'sal:setup_buy') {
                    populate_pool('double');
                }else{
                    populate_pool('single');
                };
                
                if (site_id.length == 0) {
                    jAlert("Tidak berhasil!",'Warning');
                }else{
                    $("#blok-key").css('display','none');   
                    $(".backdrop").css("display","block");
                    $(".modals").css("display","block");
                    
                    $("#tbl-input-row :input").removeAttr("disabled");
                    $('#selectedRow').val('0');

                    $.ajax({ 
                        type:'POST',// ajax call starts
                        url: $('form').attr('action'), // JQuery loads serverside.php
                        dataType: 'json', // Choosing a JSON datatype
                        data: $('form').serialize(),
                        success: function(out) // Variable data contains the data we get from serverside
                        { 
                            var output=out.output;
                            if(output == 'not-allowed'){
                                jAlert("Tidak bisa menghapus Kode Perkiraan Grup !!!",'Warning');
                            }else if(output == 'kode-used'){
                                jAlert("Data tidak bisa dihapus, Ada Nilai Saldo Pada Kode Perkiraan tsb !!!",'Warning');
                            }else if(output == 'sub-exist'){
                                jAlert("Hapus sub level terlebih dahulu !!!",'Warning');
                            }else if(output.indexOf("trans-used") >= 0){
                                jAlert("Data tidak bisa dihapus, sedang digunakan dalam transaksi !!!"+output.replace("trans-used",""),'Warning');
                            }else if(output == 'batal'){
                                jAlert("Batal simpan terlebih dahulu !!!",'Warning');
                            }else if(output == 'fail'){
                                jAlert("Gagal Hapus Data !!!",'Warning');
                            }else{
                                $('input[id^="chk-box"]').each(function () {
                                    if (this.checked) {
                                        if ($('#tbl-input-row tr').length == 1) {
                                            reset_data();
                                       }else{
                                            $(this).closest('tr').remove();;
                                       }
                                    }
                                });
                            }

                            show_sync('#tbl-input-row',1);
                            $(".backdrop").css("display","none");
                            $(".modals").css("display","none");
                            $('input[id^="check-all"]').prop('checked', false);                  
                        }  
                    });  
                }
            }
        });  
    });

    $("#btn-delete").on('click', function() {
        jConfirm('Apakah anda yakin akan menghapus semua data ini?', 'Confirmation Dialog', function(r) {
            if(r){
                var site_id = $('#input-site-id').val();
                var modul = $('#modul').val();

                $('#method').val('delete');
                
                if (modul == 'inv:setup_sup' || modul == 'sal:setup_buy') {
                    populate_pool('double');
                }else{
                    populate_pool('single');
                };

                var len = $('#tbl-input-row').length;
                var sat = $('#tbl-input-row tr:first').find('td:nth-child(4)').find('input:text').val();
                
                if (len > 1 || (sat != "" && sat == "-")) {
                    jAlert('Hapus detail terlebih dahulu', 'Warning');
                    return false;
                }else{
                
                    if (site_id.length == 0) {
                        jAlert("Tidak berhasil!",'Warning');
                    }else{
                        $("#blok-key").css('display','none');   
                        $(".backdrop").css("display","block");
                        $(".modals").css("display","block");
                        
                        $("#tbl-input-row :input").removeAttr("disabled");
                        $('#selectedRow').val('-1');

                        $.ajax({ 
                            type:'POST',// ajax call starts
                            url: $('form').attr('action'), // JQuery loads serverside.php
                            dataType: 'json', // Choosing a JSON datatype
                            data: $('form').serialize(),
                            success: function(out) // Variable data contains the data we get from serverside
                            { 
                                var output=out.output;
                                if(output == 'true'){
                                    var url = $('#url-delete').val();
                                    window.open(url,"_self");
                                }else if(output == 'head-key'){
                                    jAlert('Harus batal simpan terlebih dahulu', 'Warning');
                                }else if(output == 'det-key'){
                                    jAlert('Hapus detail transaksi terlebih dahulu!', 'Warning');
                                }else{
                                    jAlert('Gagal Hapus Data!!','Warning');
                                }
                                $(".backdrop").css("display","none");
                                $(".modals").css("display","none");               
                            }  
                        });  
                    }
                }
            }
        });  
    });

    $(document).on('click',"button[id^='cetak-action']" ,function() {
        var site = $('#input-site-id').val();
        var modul = $('#modul').val();
        var empty = "";
        var param = "";

        if (modul == 'inv:setup_jenis') {
            param = "/"+$(this).attr('tipe');
        }else if (modul == 'acc:setup_kd_perk') {
            var kode_perk = $("#input-kodeperk-id").val();
            if (kode_perk == "") {
                kode_perk = ":";
            };
            param = "/"+kode_perk+"/"+$("#input-level-id").val()+"/"+":"+"/"+$('input[id^="optionAccount"]:checked').val();
        }else if (modul == 'acc:setup_kd_akt') {
            var kode_akt = $("#input-kodeakt-id").val();
            var status = $("#input-headstatus-id").val();

            if (kode_akt == "") {
                kode_akt = ":";
            };

            if (status == "") {
                status = ":";
            };
            param = "/"+kode_akt+"/"+$("#input-level-id").val()+"/"+status+"/"+$("#input-bagian-id").val();
        }else if (modul == 'acc:trans_bukti_pengeluaran') {
            var nomer = $("#nomer-id").val();
            nomer = nomer.replace(/\//g,'_');
            param = "/"+nomer;
        }else if (modul == 'acc:trans_saldo_perkiraan') {
            var kode_perk = $("#input-kodeperk-id").val();
            var tahun = $("#tahun").val();
            var bulan = $("#bulan").val();
            var level1 = $("#input-level1-id").val();
            var level2 = $("#input-level2-id").val();

            if (kode_perk == "") {
                kode_perk = ":";
            };

            if (tahun == "") {
                tahun = ":";
            };

            if (bulan == "") {
                bulan = ":";
            };

            if (level1 == "") {
                level1 = ":";
            };

            if (level2 == "") {
                level2 = ":";
            };
            param = "/"+kode_perk+"/"+tahun+"/"+bulan+"/"+level1+"/"+level2;
        }


        if (typeof site_id === "undefined" || site_id.length == 0) {
            $('#tbl-input-row').find('tr').each(function(x,cow) {
                $(this).find('input:text').each(function(y,bow) {
                    if (bow.id.substring(0,13) == 'input-kode-id') {
                        if (bow.value.length == 0) {
                             empty='ado';
                        };
                    };

                    if (bow.id.substring(0,13) == 'input-name-id') {
                        if (bow.value.length == 0) {
                             empty='ado';
                        };
                    };
                });
            });

            if (empty == 'ado') {
                jAlert('Field ada yg kosong','Warning');
                return false;
            };

            var url = $(this).attr('url')+site+param;
            window.open(url);
            return false;
        }
    });

    $(document).on('click',"button[id^='cetak-lapor']" ,function() {

        var button = $(this);
        if ($(this).attr('tipe')=='3') {
            jConfirm('Data BPU Export ke EXCEL?', 'Confirmation Dialog', function(r) {
                if(r){
                    var url = button.attr('url')+'?'+'report='+button.attr('tipe')+'&'+$('form').serialize();
                    window.open(url);
                    return false;
                }
            });  
        }else{
            var url = $(this).attr('url')+'?'+'report='+$(this).attr('tipe')+'&'+$('form').serialize();
            window.open(url);
            return false;
        }
    });
});

//padding function
function Padder(len, pad) {
  if (len === undefined) {
    len = 1;
  } else if (pad === undefined) {
    pad = '0';
  }

  var pads = '';
  while (pads.length < len) {
    pads += pad;
  }

  this.pad = function (what) {
    var s = what.toString();
    return pads.substring(0, pads.length - s.length) + s;
  };
}

function lock_footer(bool){
    if (bool == true) {
        $('button[toogle^="disable"]').attr('disabled','disabled');
    }else{
        $('button[toogle^="disable"]').attr('disabled','disabled');
    }
}

function show_primary(packet,tipe){
    $(packet).each(function(){
        var primary = $("#"+$(this)[0].icon).closest('tr').find('.primary').val();
        $("#"+$(this)[0].icon).closest('tr').find('.secondary').val(primary);
        $("#"+$(this)[0].icon).closest('tr').find('div[id^="flag"]').attr('value','2');
    });
}

function show_sync(table_name,tipe){

    $(table_name+' tr').each(function() {
        var flag = $(this).find('div[id^="flag"]').attr('value');
        
        if (flag == 1)  {
        // if (flag == 1 && flag.length != 0) {
            $(this).find('button[id^="btn-sync"]').children(':eq(0)').css("display","");
            $(this).find('button[id^="btn-sync"]').children(':eq(1)').css("display","none");
            $(this).find('button[id^="btn-sync"]').css("background-color","#CC0000");
            if(tipe === 1){
                $(this).find('button[id^="btn-sync"]').closest('tr').find('input,button').removeAttr('disabled');
            }else if(tipe === 2){
                $(this).find('button[id^="btn-sync"]').closest('tr').find('input,button').removeAttr('disabled');
                $(this).find('button[id^="btn-sync"]').closest('tr').next('tr').find('input,button').not('input[id^="chk-box"]').removeAttr('disabled');
            }
        }else if (flag == 2)  {
            $(this).find('button[id^="btn-sync"]').children(':eq(0)').css("display","none");
            $(this).find('button[id^="btn-sync"]').children(':eq(1)').css("display","");
            $(this).find('button[id^="btn-sync"]').css("background-color","#009900");
            if(tipe === 1){
                $(this).find('button[id^="btn-sync"]').closest('tr').find('input,button').not('input[id^="chk-box"]').attr('disabled','disabled');
            }else if(tipe === 2){
                $(this).find('button[id^="btn-sync"]').closest('tr').find('input,button').not('input[id^="chk-box"]').attr('disabled','disabled');
                $(this).find('button[id^="btn-sync"]').closest('tr').next('tr').find('input,button').not('input[id^="chk-box"]').attr('disabled','disabled');
            }
        }
    });
}

function check_primary(obj,field){
    var result = true;
    var primary = new Array();
    $("input:text[id^='"+field+"']").not($(obj).closest('tr').find("input[id^='"+field+"']")).each(function(){
        primary.push($(this).val());
    });

    var kode = $(obj).closest('tr').find("input[id^='"+field+"']").val();
    if(jQuery.inArray(kode, primary )!= -1){
        jAlert('Kode sudah terpakai','Warning');
        result = false;
    }
    return result;
}

function check_allprimary(field){
    var res = true;
    var primary = new Array();
    $('#tbl-input-row tr').find("input[id^='"+field+"']").each(function(){
        primary.push($(this).val());
    });

    var sorted_arr = primary.sort();
    var results = [];
    for (var i = 0; i < primary.length - 1; i++) {
        if (sorted_arr[i + 1] == sorted_arr[i]) {
            res = false;
        }
    }

    if (res == false) {
        jAlert('Ada kode ganda!','Warning');
    };
    return res;
}

function populate_pool(line_type){
    var pool = new Array();
    if (line_type == 'single') {
        $('input[id^="chk-box"]').each(function () {
            if (this.checked) {
                pool.push($(this).parents('tr:first').index());
            }
        });
    }else if (line_type == 'double') {
        $('input[id^="chk-box"]').each(function () {
            if (this.checked) {
                pool.push($(this).parents('tr:first').index()/2);
            }
        }); 
    }
    $('#pool').val(pool);
}

function check_posting() {
    var posting = $('#tgl-posting').val();
    if (typeof posting !== "undefined" && posting.length != 0 && posting != '-') {
        $('form').find('input,button').not('button[id^="cetak-action"]').attr("disabled",true);
    }
}

//global ajax function
function ajax_getURL(modul,url,array_data,data){
    data = data || null;
    $.ajax({ // ajax call starts
        type:'POST',
        url: url, // JQuery loads serverside.php
        dataType: 'json', // Choosing a JSON datatype
        data: data,
        success: function(data) // Variable data contains the data we get from serverside
        {    
            var dor     =   new Array;
            if (modul == 'global>get_site_list') {
                var n = data.dataSiteList.length;
                if (n != 0) {
                    $('#global-modal-label').text('PT / SITE.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.dataSiteList, function(i,row){
                        dor["kode_pt"]   = $.trim(row.kode_pt);
                        dor["no_lokasi"] = $.trim(row.no_lokasi);
                        dor["area"]      = $.trim(row.area);
                        dor["nama_pt"]   = $.trim(row.nama_pt);
                        dor["option_level"]   = $.trim(row.option_level);

                        if (dor["option_level"] == 0 || dor["option_level"] == 1 || dor["option_level"] == 2){
                            html += '<tr style="background-color:#dff0d8; cursor:not-allowed;">';
                        }else{
                            html += '<tr>';
                        }

                        if (dor["option_level"] == 0) {
                            html += "<td>"+dor["kode_pt"]+" <td>"+dor["nama_pt"]+"</td><td style='display:none;'>"+dor["no_lokasi"]+"</td>";
                        };
                        
                        if(dor["option_level"] == 1){
                            html += "<td>"+dor["kode_pt"]+" <td style='padding-left:45px;'>"+dor["nama_pt"]+"</td><td style='display:none;'>"+dor["no_lokasi"]+"</td>";
                        }

                        if(dor["option_level"] == 2){
                            html += "<td>"+dor["kode_pt"]+"<td style='padding-left:65px;'>"+dor["nama_pt"]+"</td><td style='display:none;'>"+dor["no_lokasi"]+"</td>";
                        }

                        if(dor["option_level"] == 3){
                            html += "<td>"+dor["kode_pt"]+"<td style='padding-left:85px;'>"+dor["nama_pt"]+"</td><td style='display:none;'>"+dor["no_lokasi"]+"</td><td style='display:none;'>"+dor["option_level"]+"</td>";
                        }
                        html += "</tr>";  
                    });
                    $('#global-sel-id').attr('modal','site_list');
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('Site kosong!', 'Warning');
                }
            }else if (modul == 'global>get_site_name') {
                var n = data.data.length;
                if (n != 0) {
                    var nama = $.trim(data.data[0].nama_pt);
                    $('#input-site-name').val(nama+' - '+array_data);
                }
            }else if (modul == 'global>get_lokasi') {
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('Lokasi');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        dor["kode_identitas"]    = $.trim(row.kode_identitas);
                        dor["kode_blok"]   = $.trim(row.kode_blok);
                        $('#global-sel-id').append('<tr><td>'+dor["kode_identitas"]+'</td><td>'+dor["kode_blok"]+'</td></tr>');
                    });
                    $('#global-sel-id').attr('modal','lokasi_list'+array_data);
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                }else{
                    jAlert('Tidak memiliki Lokasi!', 'Warning');
                }
            }else if (modul == 'global>get_periode_akuntansi') {
                var n = data.data.length;
                if (n != 0) {
                    var bulan  = $.trim(data.data[0].bulan);
                    var tahun  = $.trim(data.data[0].tahun); 
                    $("#month").val(bulan);
                    $("#year").val(tahun);
                }
            }else if (modul == 'global>get_tambah_list') {
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('PT / SITE.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        dor["kode_pt"]   = $.trim(row.kode_pt);
                        dor["nama_pt"]   = $.trim(row.nama_pt);
                        html += '<tr>';
                        html += "<td>"+dor["kode_pt"]+"</td><td style='padding-left:55px;'>"+dor["nama_pt"]+"</td>";
                        html += "</tr>"; 
                    });
                    $('#global-sel-id').attr('modal','tambah_list');
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('Site kosong!', 'Warning');
                }
            }else if (modul == 'global>get_user_posting') {
                var n = data.dataUserId.length;
                if (n != 0) {
                    $('#global-modal-label').text('Aktif User');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.dataUserId, function(i,row){
                        dor["id_user"]    = $.trim(row.id_user);
                        dor["npk"]   = $.trim(row.npk);
                        dor["nama"]   = $.trim(row.nama);
                        $('#global-sel-id').append('<tr><td style="display:none;">'+dor["id_user"]+'</td><td>'+dor["npk"]+'</td><td>'+dor["nama"]+'</td></tr>');
                    });
                    $('#global-sel-id').attr('modal','id_posting');
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                }else{
                    jAlert('Tidak memiliki user!', 'Warning');
                }
            }else if (modul == 'acc:setup_kd_perk>get_site_list') {
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('PT / SITE.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        dor["kode_pt"]   = $.trim(row.kode_pt);
                        dor["nama_pt"]   = $.trim(row.nama_pt);
                        html += '<tr>';
                        html += "<td>"+dor["kode_pt"]+"</td><td style='padding-left:55px;'>"+dor["nama_pt"]+"</td>";
                        html += "</tr>"; 
                    });
                    $('#global-sel-id').attr('modal','site_list');
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('Site kosong!', 'Warning');
                }
            }else if (modul == 'acc:setup_kd_perk>get_perk_list') {
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('Kode Perkiraan');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        dor["kode_perkiraan"]   = $.trim(row.kode_perkiraan);
                        dor["nama_perkiraan"]   = $.trim(row.nama_perkiraan);
                        html += '<tr>';
                        html += "<td>"+dor["kode_perkiraan"]+"</td><td style='padding-left:55px;'>"+dor["nama_perkiraan"]+"</td>";
                        html += "</tr>"; 
                    });
                    $('#global-sel-id').attr('modal','perk_list');
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('Site kosong!', 'Warning');
                }
            }else if (modul == 'acc:setup_kd_perk>get_perk_name') {
                var n = data.data.length;
                if (n != 0) {
                    var nama = $.trim(data.data[0].nama_perkiraan);
                    $('#input-kodeperk-name').val(nama);
                }
            }else if (modul == 'acc:setup_kd_perk>get_kdperk_detail'){
                var n = data.data.length;
                var dor =   new Array;
                if (n != 0) {
                    $('#tbl-input-row').html("");
                    $.each(data.data, function(i,row){
                        var array_data = [$.trim(row.kode_perkiraan),
                                        $.trim(row.nama_perkiraan),
                                        $.trim(row.level),
                                        $.trim(row.kode_akumulasi),
                                        $.trim(row.status),
                                        $.trim(row.status_aktivity),
                                        $.trim(row.flag)];

                        if (i == n-1) {
                            stop = true;
                        };
                        append_table(i,stop,array_data);
                    });
                    $('#jml').html('Jumlah Baris :'+data.data.length);
                }else{
                    reset_data();
                }
            }else if (modul == 'acc:setup_kd_perk>append_kdperk_detail'){
                var n = data.data.length;
                var dor =   new Array;
                if (n != 0) {
                    $.each(data.data, function(i,row){
                        if(jQuery.inArray($.trim(row.kode_perkiraan), array_data )== -1){
                            i = i+array_data.length;
                            var data = [$.trim(row.kode_perkiraan),
                                        $.trim(row.nama_perkiraan),
                                        $.trim(row.level),
                                        $.trim(row.kode_akumulasi),
                                        $.trim(row.status),
                                        $.trim(row.status_aktivity),
                                        $.trim(row.flag)];

                            if (i == (array_data.length+n)-1) {
                                stop = true;
                            };
                            append_table(i,stop,data);
                        }
                    }); 
                    $('#jml').html('Jumlah Baris :'+data.data.length);
                }else{
                    reset_data();
                }
            }else if (modul == 'acc:setup_kd_akt>get_akt_list') {
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('Kode Aktivitas');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        dor["kode_activity"]   = $.trim(row.kode_activity);
                        dor["nama_activity"]   = $.trim(row.nama_activity);
                        html += '<tr>';
                        html += "<td>"+dor["kode_activity"]+"</td><td style='padding-left:55px;'>"+dor["nama_activity"]+"</td>";
                        html += "</tr>"; 
                    });
                    $('#global-sel-id').attr('modal','akt_list');
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('Aktivitas kosong!', 'Warning');
                }
            }else if (modul == 'acc:setup_kd_akt>get_perk_list') {
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('Kode Perkiraan');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        dor["kode_perkiraan"]   = $.trim(row.kode_perkiraan);
                        dor["nama_perkiraan"]   = $.trim(row.nama_perkiraan);
                        dor["level"]   = $.trim(row.level);

                        if (dor["level"] == 1 || dor["level"] == 2 || dor["level"] == 3 || dor["level"] == 4){
                            html += '<tr style="background-color:#dff0d8; cursor:not-allowed;">';
                        }else{
                            html += '<tr>';
                        }

                        if (dor["level"] == 1) {
                            html += "<td>"+dor["kode_perkiraan"]+"</td>"
                                    +"<td>"+dor["nama_perkiraan"]+"</td>"
                                    +"<td style='display:none;'>"+dor["level"]+"</td>";
                        };
                        
                        if(dor["level"] == 2){
                            html += "<td>"+dor["kode_perkiraan"]+"</td>"
                                    +"<td style='padding-left:45px;'>"+dor["nama_perkiraan"]+"</td>"
                                    +"<td style='display:none;'>"+dor["level"]+"</td>";
                        }

                        if(dor["level"] == 3){
                            html += "<td>"+dor["kode_perkiraan"]+"</td>"
                                    +"<td style='padding-left:65px;'>"+dor["nama_perkiraan"]+"</td>"
                                    +"<td style='display:none;'>"+dor["level"]+"</td>";                        }

                        if(dor["level"] == 4){
                            html += "<td>"+dor["kode_perkiraan"]+"</td>"
                                    +"<td style='padding-left:85px;'>"+dor["nama_perkiraan"]+"</td>"
                                    +"<td style='display:none;'>"+dor["level"]+"</td>";
                        }

                        if(dor["level"] == 5){
                            html += "<td>"+dor["kode_perkiraan"]+"</td>"
                                    +"<td style='padding-left:105px;'>"+dor["nama_perkiraan"]+"</td>"
                                    +"<td style='display:none;'>"+dor["level"]+"</td>";
                        }
                    });
                    $('#global-sel-id').attr('modal','perk_list'+array_data);
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('Aktivitas kosong!', 'Warning');
                }
            }else if (modul == 'acc:setup_kd_akt>get_akt_name') {
                var n = data.data.length;
                if (n != 0) {
                    var nama = $.trim(data.data[0].nama_activity);
                    $('#input-kodeakt-name').val(nama);
                }
            }else if (modul == 'acc:setup_kd_akt>get_kdakt_detail'){
                var n = data.data.length;
                if (n != 0) {
                    var stop = false;
                    $('#tbl-input-row').html("");
                    $.each(data.data, function(i,row){
                        var array_data = [$.trim(row.kode_activity),
                                        $.trim(row.nama_activity),
                                        $.trim(row.level),
                                        $.trim(row.kode_akumulasi),
                                        $.trim(row.kode_perkiraan),
                                        $.trim(row.status),
                                        $.trim(row.satuan),
                                        $.trim(row.flag)];

                        if (i == n-1) {
                            stop = true;
                        };
                        append_table(i,stop,array_data);
                    });
                    $('input[id^="chk-box"]').removeAttr('disabled');
                    $('#jml').html('Jumlah Baris :'+data.data.length);
                }else{
                    reset_data();
                }
            }else if (modul == 'acc:setup_kd_akt>append_kdakt_detail'){
                var n = data.data.length;
                var dor =   new Array;
                if (n != 0) {
                    $.each(data.data, function(i,row){
                        if(jQuery.inArray($.trim(row.kode_activity), array_data )== -1){
                            i = i+array_data.length;
                            var data = [$.trim(row.kode_activity),
                                        $.trim(row.nama_activity),
                                        $.trim(row.level),
                                        $.trim(row.kode_akumulasi),
                                        $.trim(row.kode_perkiraan),
                                        $.trim(row.status),
                                        $.trim(row.satuan),
                                        $.trim(row.flag)];

                            if (i == (array_data.length+n)-1) {
                                stop = true;
                            };
                            append_table(i,stop,data);
                        }
                    }); 
                    $('#jml').html('Jumlah Baris :'+data.data.length);
                }else{
                    reset_data();
                }
            }else if (modul == 'acc:setup_jtemplate>get_jtemplate_detail'){
                var n = data.data.length;
                var dor =   new Array;
                if (n != 0) {
                    $('#tbl-input-row').html("");
                    $.each(data.data, function(i,row){
                        var array_data = [$.trim(row.kode_template),
                                        $.trim(row.nama_template),
                                        $.trim(row.flag)];

                        if (i == n-1) {
                            stop = true;
                        };
                        append_table(i,stop,array_data);
                    }); 
                    $('#jml').html('Jumlah Baris :'+data.data.length);
                }else{
                    reset_data();
                }
            }else if (modul == 'acc:setup_template>get_jtemplate_detail') {
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('Template Jurnal.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        dor["kode_template"]   = $.trim(row.kode_template);
                        dor["nama_template"]   = $.trim(row.nama_template);
                        html += '<tr>';
                        html += "<td>"+dor["kode_template"]+"</td><td>"+dor["nama_template"]+"</td>";
                        html += "</tr>"; 
                    });
                    $('#global-sel-id').attr('modal','template_list');
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('Template Kosong!', 'Warning');
                }
            }else if (modul == 'acc:setup_template>get_kdperk_detail') {
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('Kode Perkiraan.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        dor["kode_perkiraan"]   = $.trim(row.kode_perkiraan);
                        dor["nama_perkiraan"]   = $.trim(row.nama_perkiraan);
                        dor["level"]   = $.trim(row.level);
                        dor["status"]   = $.trim(row.status);
                        dor["grup"]   = $.trim(row.grup);

                        if (dor["level"] == 1 || dor["level"] == 2 || dor["level"] == 3 || dor["level"] == 4){
                            html += '<tr style="background-color:#dff0d8; cursor:not-allowed;">';
                        }else{
                            html += '<tr>';
                        }

                        if (dor["level"] == 1) {
                            html += "<td>"+dor["kode_perkiraan"]+"</td>"
                                     +"<td>"+dor["nama_perkiraan"]+"</td>"
                                     +"<td style='display:none;'>"+dor["level"]+"</td>"
                                     +"<td style='display:none;'>"+dor["status"]+"</td>"
                                     +"<td style='display:none;'>"+dor["grup"]+"</td>";
                        };
                        
                        if(dor["level"] == 2){
                            html += "<td>"+dor["kode_perkiraan"]+"</td>"
                                    +"<td style='padding-left:45px;'>"+dor["nama_perkiraan"]+"</td>"
                                    +"<td style='display:none;'>"+dor["level"]+"</td>"
                                    +"<td style='display:none;'>"+dor["status"]+"</td>"
                                    +"<td style='display:none;'>"+dor["grup"]+"</td>";
                        }

                        if(dor["level"] == 3){
                            html += "<td>"+dor["kode_perkiraan"]+"</td>"
                                    +"<td style='padding-left:65px;'>"+dor["nama_perkiraan"]+"</td>"
                                    +"<td style='display:none;'>"+dor["level"]+"</td>"
                                    +"<td style='display:none;'>"+dor["status"]+"</td>"
                                    +"<td style='display:none;'>"+dor["grup"]+"</td>";
                        }

                        if(dor["level"] == 4){
                            html += "<td>"+dor["kode_perkiraan"]+"</td>"
                                    +"<td style='padding-left:85px;'>"+dor["nama_perkiraan"]+"</td>"
                                    +"<td style='display:none;'>"+dor["level"]+"</td>"
                                    +"<td style='display:none;'>"+dor["status"]+"</td>"
                                    +"<td style='display:none;'>"+dor["grup"]+"</td>";
                        }

                        if(dor["level"] == 5){
                            html += "<td>"+dor["kode_perkiraan"]+"</td>"
                                    +"<td style='padding-left:105px;'>"+dor["nama_perkiraan"]+"</td>"
                                    +"<td style='display:none;'>"+dor["level"]+"</td>"
                                    +"<td style='display:none;'>"+dor["status"]+"</td>"
                                    +"<td style='display:none;'>"+dor["grup"]+"</td>";
                        }
                        html += "</tr>"; 
                    });
                    $('#global-sel-id').attr('modal','perkiraan'+array_data);
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                }else{
                    jAlert('Template Kosong!', 'Warning');
                }
            }else if (modul == 'acc:setup_template>get_template_detail'){
                var n = data.data.length;
                var dor =   new Array;
                if (n != 0) {
                    $('#tbl-input-row').html("");
                    $.each(data.data, function(i,row){
                        var array_data = [$.trim(row.kode_perkiraan),
                                        $.trim(row.nama_perkiraan),
                                        $.trim(row.status),
                                        $.trim(row.kel),
                                        $.trim(row.flag)];

                        if (i == n-1) {
                            stop = true;
                        };
                        append_table(i,stop,array_data);
                    }); 
                    $('#jml').html('Jumlah Baris :'+data.data.length);
                }else{
                    reset_data();
                }
            }else if (modul == 'acc:trans_bukti_pengeluaran>get_last_voucher'){
                var n = data.data.length;
                var zero = new Padder(4);
                if (n != 0) {
                    $.each(data.data, function(i,row){
                        no_akhir = parseInt(row.no_akhir)+1;
                    });
                }else{
                    no_akhir = 1;
                }

                var zero2 = new Padder(2);
                var user = zero2.pad($('#user').val());
                var site = $('#input-site-id').val()
                var lokasi = $('input[id^="optionLokasi"]:checked').val();

                var full_kode = $('#year').val()+'/'+$('#month').val()+'/'+'PP'+'/'+site+'-'+zero.pad(no_akhir)+'.'+lokasi+'-'+user;
                $('#nomer-id').val(full_kode);
                $('#btn-proses').prop('disabled',true);
            }else if (modul == 'acc:trans_bukti_pengeluaran>get_list_perkiraan') {
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('Kode Perkiraan');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        dor["kode_perkiraan"]   = $.trim(row.kode_perkiraan);
                        dor["nama_perkiraan"]   = $.trim(row.nama_perkiraan);
                        dor["level"]   = $.trim(row.level);

                        html += "<tr><td>"+dor["kode_perkiraan"]+"</td>"
                                +"<td>"+dor["nama_perkiraan"]+"</td>"
                                +"<td style='display:none;'>"+dor["level"]+"</td></tr>";
                    });
                    $('#global-sel-id').attr('modal','perk_list');
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('Pekiraan kosong!', 'Warning');
                }
            }else if (modul == 'acc:trans_bukti_pengeluaran>get_list_aktivitas') {
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('Kode Aktivitas');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        dor["kode_activity"]   = $.trim(row.kode_activity);
                        dor["nama_activity"]   = $.trim(row.nama_activity);
                        dor["level"]   = $.trim(row.level);

                        html += "<tr><td>"+dor["kode_activity"]+"</td>"
                                +"<td>"+dor["nama_activity"]+"</td>"
                                +"<td style='display:none;'>"+dor["level"]+"</td></tr>";
                    });
                    $('#global-sel-id').attr('modal','akt_list');
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('Aktivitas kosong!', 'Warning');
                }
            }else if (modul == 'acc:trans_bukti_pengeluaran>get_setup_pp') {
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('Kode Transaksi');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        dor["kode_transaksi"]   = $.trim(row.kode_transaksi);
                        dor["nama_transaksi"]   = $.trim(row.nama_transaksi);

                        html += "<tr><td>"+dor["kode_transaksi"]+"</td>"
                                +"<td>"+dor["nama_transaksi"]+"</td></tr>";
                    });
                    $('#global-sel-id').attr('modal','trans_list');
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('Transaksi kosong!', 'Warning');
                }
            }else if (modul == 'acc:trans_bukti_pengeluaran>get_kdvc_detail') {
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('Kode PP');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        dor["no_transaksi"]   = $.trim(row.no_transaksi);
                        dor["keterangan"]   = $.trim(row.keterangan);
                        dor["total"]   = number_format($.trim(row.total),'2' ,',','.');

                        html += "<tr><td style='width:205px'>"+dor["no_transaksi"]+"</td>"
                                +"<td>"+dor["keterangan"]+"</td>"
                                +"<td>"+dor["total"]+"</td></tr>";
                    });
                    $('#global-sel-id').attr('modal','pp_list'+array_data);
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('PP kosong!', 'Warning');
                }
            }else if (modul == 'acc:trans_saldo_perkiraan>get_saldo_perkiraan_detail') {
                var n = data.data.length;
                var dor =   new Array;
                if (n != 0) {
                    $('#tbl-input-row').html("");
                    $.each(data.data, function(i,row){
                        var array_data = [$.trim(row.kode_perkiraan),
                                        $.trim(row.nama_perkiraan),
                                        $.trim(row.status),
                                        $.trim(row.saldo_awal),
                                        $.trim(row.jumlah),
                                        $.trim(row.saldo_akhir),
                                        $.trim(row.level)];

                        if (i == n-1) {
                            stop = true;
                        };
                        append_table(i,stop,array_data);
                    });
                    $('#jml').html('Jumlah Baris :'+data.data.length);
                }else{
                    reset_data();
                }
            }else if (modul == 'acc:laporan_bpu>get_no_transaksi') {
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('NO Transaksi.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        dor["no_transaksi"]   = $.trim(row.no_transaksi);
                        html += '<tr>';
                        html += "<td>"+dor["no_transaksi"]+"</td>";
                        html += "</tr>"; 
                    });
                    $('#global-sel-id').attr('modal',array_data);
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                }else{
                    jAlert('No Transaksi kosong!', 'Warning');
                }
            }else if (modul == 'acc:laporan_bpu>get_bpu_keterangan') {
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('Keterangan.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        dor["keterangan"]   = $.trim(row.keterangan);
                        html += '<tr>';
                        html += "<td>"+dor["no_transaksi"]+"</td>";
                        html += "</tr>"; 
                    });
                    $('#global-sel-id').attr('modal','ket_list');
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                }else{
                    jAlert('Keterangan kosong!', 'Warning');
                }
            }else if (modul == 'acc:utility_periode_akuntansi>get_periode_akuntansi') {
                var n = data.data.length;
                var dor =   new Array;
                var new_data = new Array();
                if (n != 0) {
                    $('#tbl-input-row').html("");
                    $.each(data.data, function(i,row){
                        new_data.push([$.trim(row.bulan),
                                        $.trim(row.status)]);
                    });
                    append_table(new_data);
                }else{
                    reset_data();
                }
            }else if (modul == 'acc:utility_posting>get_npk') {
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('LIST NPK by BPU');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        dor["npk"]    = $.trim(row.npk);
                        dor["nama"]    = $.trim(row.nama);
                        html+= '<tr><td>'+dor["npk"]+'</td><td>'+dor["nama"]+'</td></tr>';
                    });
                    $('#global-sel-id').attr('modal','npk_list');
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('NPK kosong!', 'Warning');
                }
            }else if (modul == 'inv:setup_sup>get_sup_detail') {
                var n = data.data.length;
                if (n != 0) {
                    $('#tbl-input-row').html("");
                    $.each(data.data, function(i,row){
                        var array_data = [$.trim(row.kode_suplier),
                                        $.trim(row.nama_suplier),
                                        $.trim(row.alamat_1),
                                        $.trim(row.telpon),
                                        $.trim(row.no_rek),
                                        $.trim(row.up),
                                        $.trim(row.alamat_2),
                                        $.trim(row.nomor_npwp),
                                        $.trim(row.nama_rek),
                                        $.trim(row.flag)];
                        append_table('',i,array_data);
                    });
                    show_sync('#tbl-input-row',1); 
                    $('#jml').html('Jumlah Baris :'+data.data.length);
                }else{
                    reset_data();
                }
            }else if (modul == 'inv:setup_jenis>get_jenis_barang'){
                var n = data.data.length;
                var dor =   new Array;
                if (n != 0) {
                    $('#tbl-input-row').html("");
                    $.each(data.data, function(i,row){
                        var array_data = [row.kode_jenis,
                                        row.nama_jenis,
                                        row.jenis_barang,
                                        row.flag];

                        append_table('2',i,array_data);

                        var icon1 = "sync"+i;
                        var icon2 = "de-sync"+i;
                        
                        if (row.flag == "1") {
                            is_show_sync(true,0,i);
                            $('#'+icon1).closest('tr').find('input').removeAttr('disabled');
                        }else if(row.flag == "2"){
                            is_show_sync(false,0,i);
                            $('#'+icon1).closest('tr').find('input').attr('disabled','disabled');
                        }
                        $('input[id^="chk-box"]').removeAttr('disabled');
                    }); 
                    $('#jml').html('Jumlah Baris :'+data.data.length);
                }else{
                    reset_data();
                }
            }else if (modul == 'sal:setup_buy>get_buyer_detail') {
                var n = data.data.length;
                if (n != 0) {
                    $('#tbl-input-row').html("");
                    $.each(data.data, function(i,row){
                        var array_data = [$.trim(row.kode_suplier),
                                        $.trim(row.nama_suplier),
                                        $.trim(row.alamat_1),
                                        $.trim(row.telpon),
                                        $.trim(row.alm_byr1),
                                        $.trim(row.no_rek),
                                        $.trim(row.up),
                                        $.trim(row.alamat_2),
                                        $.trim(row.nomor_npwp),
                                        $.trim(row.alm_byr2),
                                        $.trim(row.alm_byr3),
                                        $.trim(row.nama_rek),
                                        $.trim(row.flag)];
                        append_table('',i,array_data);

                        var icon1 = "sync"+i;
                        var icon2 = "de-sync"+i;

                        if (row.flag == "1") {
                            is_show_sync(true,0,i);
                            $('#'+icon1).closest('tr').find('input').removeAttr('disabled');
                            $('#'+icon1).closest('tr').next().find('input').removeAttr('disabled');

                        }else if(row.flag == "2"){
                            is_show_sync(false,0,i);
                            $('#'+icon1).closest('tr').find('input').attr('disabled','disabled');
                            $('#'+icon1).closest('tr').next().find('input').attr('disabled','disabled');
                        }
                        $('input[id^="chk-box"]').removeAttr('disabled');
                    }); 
                    $('#jml').html('Jumlah Baris :'+data.data.length);
                }else{
                    reset_data();
                }
            }else if (modul == 'spk:trans_ppk>get_kontraktor_list') {
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('Kontraktor');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        dor["kode_kontraktor"]   = $.trim(row.kode_kontraktor);
                        dor["nama_kontraktor"]   = $.trim(row.nama_kontraktor);
                        html += "<tr>";
                        html += "<td>"+dor["kode_kontraktor"]+"</td><td style='padding-left:55px;'>"+dor["nama_kontraktor"]+"</td>";
                        html += "</tr>"; 
                    });
                    $('#global-sel-id').attr('modal','kontraktor_list');
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('Site kosong!', 'Warning');
                }
            }else if (modul == 'spk:trans_ppk>get_last_ppk'){
                var n = data.data.length;
                var zero = new Padder(4);
                if (n != 0) {
                    $.each(data.data, function(i,row){
                        no_akhir = parseInt(row.no_akhir)+1;
                    });
                }else{
                    no_akhir = 1;
                }

                var zero2 = new Padder(2);
                var user = zero2.pad($('#user').val());
                var site = $('#input-site-id').val()
                var lokasi = $('input[id^="optionLokasi"]:checked').val();
                var bagian = $('#bagian-id').val();
                var kontrak = $('#kontrak-id').val();
                var full_kode = zero.pad(no_akhir)+'/'+site+'/'+'ST'+'/'+kontrak+'/'+bagian+'/'+'1'+'/'+$('#month').val()+'-'+$('#year').val()+'.'+lokasi+'-'+user;
                $('#nomer-id').val(full_kode);
                $('#btn-proses').prop('disabled',true);
            }else if (modul == 'spk:trans_ppk>get_akt_list') {
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('Kode Aktivitas');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        dor["kode_activity"]    = $.trim(row.kode_activity);
                        dor["nama_activity"]    = $.trim(row.nama_activity);
                        dor["level"]        = $.trim(row.level);
                        dor["satuan"]       = $.trim(row.satuan);
                        dor["harga"]        = $.trim(row.harga);
                        if(dor["level"] == 1){
                            html+= '<tr style="background-color:#dff0d8; cursor:not-allowed;"><td>'+dor["kode_activity"]+'</td><td>'+dor["nama_activity"]+'</td><td>'+dor["level"]+'</td><td style="display:none;">'+dor["satuan"]+'</td><td style="display:none;">'+dor["harga"]+'</td></tr>';
                        }

                        if(dor["level"] == 2){
                            html+= '<tr style="background-color:#dff0d8; cursor:not-allowed;"><td>'+dor["kode_activity"]+'</td><td style="padding-left:25px;">'+dor["nama_activity"]+'</td><td>'+dor["level"]+'</td><td style="display:none;">'+dor["satuan"]+'</td><td style="display:none;">'+dor["harga"]+'</td></tr>';
                        }

                        if(dor["level"] == 3){
                            html+= '<tr style="background-color:#dff0d8; cursor:not-allowed;"><td>'+dor["kode_activity"]+'</td><td style="padding-left:45px;">'+dor["nama_activity"]+'</td><td>'+dor["level"]+'</td><td style="display:none;">'+dor["satuan"]+'</td><td style="display:none;">'+dor["harga"]+'</td></tr>';
                        }

                        if(dor["level"] == 4){
                            html+='<tr style="background-color:#dff0d8; cursor:not-allowed;"><td>'+dor["kode_activity"]+'</td><td style="padding-left:65px;">'+dor["nama_activity"]+'</td><td>'+dor["level"]+'</td><td style="display:none;">'+dor["satuan"]+'</td><td style="display:none;">'+dor["harga"]+'</td></tr>';
                        }

                        if(dor["level"] == 5){
                            html+='<tr><td>'+dor["kode_activity"]+'</td><td style="padding-left:85px;">'+dor["nama_activity"]+'</td><td>'+dor["level"]+'</td><td style="display:none;">'+dor["satuan"]+'</td><td style="display:none;">'+dor["harga"]+'</td></tr>';
                        }

                    });
                    $('#global-sel-id').attr('modal','akt_list'+array_data);
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('Aktivitas kosong!', 'Warning');
                }
            }else if (modul == 'spk:trans_ppk>get_list_kontrak_heading') {
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('Nomer Kontrak');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        dor["no_kontrak"]    = $.trim(row.no_kontrak);
                        dor["tgl_penunjukkan"] = $.trim(row.tgl_penunjukkan);
                        dor["nama_kontraktor"] = $.trim(row.nama_kontraktor);
                        html+= '<tr>'
                                    +'<td>'+dor["no_kontrak"]+'</td>'
                                    +'<td>'+dor["tgl_penunjukkan"]+'</td>'
                                    +'<td>'+dor["nama_kontraktor"]+'</td>'
                                +'</tr>';
                    });
                    $('#global-sel-id').attr('modal','kontrak_list');
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('Kontrak kosong!', 'Warning');
                }
            }else if (modul == 'spk:trans_ppk>get_list_kontrak_detail') {
                var n = data.data.length;
                if (n != 0) {
                    var masa1 = $.trim(data.data[0].tgl_mulai);
                    var masa2 = $.trim(data.data[0].tgl_akhir);
                    var k_kontraktor = $.trim(data.data[0].kode_kontraktor);
                    var n_kontraktor = $.trim(data.data[0].nama_kontraktor);
                    var n_proyek = $.trim(data.data[0].nama_proyek);
                    var k_kelompok = $.trim(data.data[0].kelompok);
                    var n_kelompok = $.trim(data.data[0].nama_kelompok);
                    var t_kontrak = $.trim(data.data[0].nilai_kontrak);
                    var terbilang = $.trim(data.data[0].terbilang);

                    $('#masa1').val(masa1);
                    $('#masa2').val(masa2);
                    $('#kontraktor').val(k_kontraktor);
                    $('#kontraktor-name').val(n_kontraktor);
                    $('#proyek-id').val(n_proyek);
                    $('#pekerjaan-id').val(k_kelompok);
                    $('#pekerjaan-name').val(n_kelompok);
                    $('#total-id').autoNumeric('set',t_kontrak);
                    $('#terbilang-id').val('# '+terbilang+' #');
                }
            }else if (modul == 'spk:laporan_ppk>get_list_ppk') {
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('Nomer PPK');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        dor["no_ppk"]    = $.trim(row.no_ppk);
                        dor["tgl_ppk"] = $.trim(row.tgl_ppk);
                        html+= '<tr>'
                                    +'<td>'+dor["no_ppk"]+'</td>'
                                    +'<td>'+dor["tgl_ppk"]+'</td>'
                                +'</tr>';
                    });
                    $('#global-sel-id').attr('modal','ppk_list');
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('PPK kosong!', 'Warning');
                }
            }else if (modul == 'spk:laporan_ppk>get_list_pekerjaan') {
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List Pekerjaan');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        dor["jenis_pekerjaan"]    = $.trim(row.jenis_pekerjaan);
                        dor["nama_pekerjaan"]    = $.trim(row.nama_pekerjaan);
                        html+= '<tr><td>'+dor["jenis_pekerjaan"]+'</td><td>'+dor["nama_pekerjaan"]+'</td></tr>';

                    });
                    $('#global-sel-id').attr('modal','pekerjaan_list');
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('Pekerjaan kosong!', 'Warning');
                }
            }else if (modul == 'spk:laporan_ppk>get_list_lokasi') {
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List Lokasi');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        dor["lokasi"]    = $.trim(row.lokasi);
                        html+= '<tr><td>'+dor["lokasi"]+'</td></tr>';

                    });
                    $('#global-sel-id').attr('modal','lokasi_list');
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('Lokasi kosong!', 'Warning');
                }
            }else if (modul == 'spk:laporan_spk>get_list_spk') {
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('Nomer SPK');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        dor["no_kontrak"]    = $.trim(row.no_kontrak);
                        dor["tgl_kontrak"]    = $.trim(row.tgl_kontrak);
                        html+= '<tr>'
                                    +'<td>'+dor["no_kontrak"]+'</td>'
                                    +'<td>'+dor["tgl_kontrak"]+'</td>'
                                +'</tr>';
                    });
                    $('#global-sel-id').attr('modal','spk_list');
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('SPK kosong!', 'Warning');
                }
            }
        }
    });  
}


function cetak_report(url){
    var url = url+'?'+$('form').serialize();
    window.open(url);
    return false;
  
}

function number_format (number, decimals, dec_point, thousands_sep) {
    var n = number, prec = decimals;

    var toFixedFix = function (n,prec) {
        var k = Math.pow(10,prec);
        return (Math.round(n*k)/k).toString();
    };

    n = !isFinite(+n) ? 0 : +n;
    prec = !isFinite(+prec) ? 0 : Math.abs(prec);
    var sep = (typeof thousands_sep === 'undefined') ? ',' : thousands_sep;
    var dec = (typeof dec_point === 'undefined') ? '.' : dec_point;

    var s = (prec > 0) ? toFixedFix(n, prec) : toFixedFix(Math.round(n), prec); 
    //fix for IE parseFloat(0.55).toFixed(0) = 0;

    var abs = toFixedFix(Math.abs(n), prec);
    var _, i;

    if (abs >= 1000) {
        _ = abs.split(/\D/);
        i = _[0].length % 3 || 3;

        _[0] = s.slice(0,i + (n < 0)) +
               _[0].slice(i).replace(/(\d{3})/g, sep+'$1');
        s = _.join(dec);
    } else {
        s = s.replace('.', dec);
    }

    var decPos = s.indexOf(dec);
    if (prec >= 1 && decPos !== -1 && (s.length-decPos-1) < prec) {
        s += new Array(prec-(s.length-decPos-1)).join(0)+'0';
    }
    else if (prec >= 1 && decPos === -1) {
        s += dec+new Array(prec).join(0)+'0';
    }
    return s; 
}