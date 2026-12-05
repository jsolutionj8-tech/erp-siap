$(document).ready(function() { 
    // init DataTabels
    var table1 = $("#fixed-table").DataTable({
        "scrollY":"250px",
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
        table1.columns.adjust();
    });

     $("#input-site-id").change(function(){
        loadData();
    });
    
    $("#proses_sph").on("click", function() {
        EnabledDetail();
        enabledHeading();    
        $('#selectedRow').val('-1');
        $('.form-submit').trigger('submit',['returnHid','submit','hitung_marihat']);                     
    });

    $("#tambah_marihatDari").on("click", function() {
        EnabledDetail();
        enabledHeading();    
        $('#selectedRow').val('-1');
        $('.form-submit').trigger('submit',['returnHid','submit','tambah_dari']);                     
    });

    $('#cetak_action').click(function() {
        var kode_pt = $('#input-site-id').val();
        var url =$("#urlCetak").val();
        var url = url+'/'+kode_pt;
        window.open(url);
    });
});

function loadData(){
    $(".backdrop2").css("display","block");
    $(".modals2").css("display","block");
    var url = $("#urlData").val();
    var site = $("#input-site-id").val();
    var data = 'site='+ site;
      $.ajax({
        type:'POST',
        dataType: "json",
        url:  url,
        data: data,
        success:function(data) {
           $('#body1-mandor-sel-id').html(''); 
           j=0;
           $.each(data.data, function(i,row){
            j++;
            $('#body1-mandor-sel-id').append('<tr id="'+j+'">'
                                    +'<td><input class="form-control" name="tahun[]" id="input-tahun0" readonly="readonly" style="width:50px;text-align:right;" value="'+row.umur_tahun+'"></td>'
                                    +'<td><input class="form-control" name="awal[]" id="input-awal0" readonly="readonly" style="width:50px;text-align:right;" value="'+row.umur_bulan_awal+'"></td>'
                                    +'<td><input class="form-control" name="akhir[]" id="input-akhir0" readonly="readonly" style="width:50px;text-align:right;" value="'+row.umur_bulan_akhir+'"></td>'
                                    +'<td><input class="form-control" name="s1[]" id="input-s10" readonly="readonly" style="width:100px;text-align:right;" value="'+number_format(row.ts1,2,',','.')+'"></td>'
                                    +'<td><input class="form-control" name="s2[]" id="input-s20" readonly="readonly" style="width:100px;text-align:right;" value="'+number_format(row.ts2,2,',','.')+'"></td>'
                                    +'<td><input class="form-control" name="s3[]" id="input-s30" readonly="readonly" style="width:100px;text-align:right;" value="'+number_format(row.ts3,2,',','.')+'""></td>'
                                    +'<td><input class="form-control" name="p1[]" id="input-p10" readonly="readonly" style="width:100px;text-align:right;" value="'+number_format(row.ps1,3,',','.')+'"></td>'
                                    +'<td><input class="form-control" name="rbt1[]" id="input-rbt10" readonly="readonly" style="width:100px;text-align:right;" value="'+number_format(row.rbt1,3,',','.')+'"></td>'
                                    +'<td><input class="form-control" name="rjt1[]" id="input-rjt10" readonly="readonly" style="width:100px;text-align:right;" value="'+number_format(row.rjt1,3,',','.')+'"></td>'
                                    +'<td><input class="form-control" name="p2[]" id="input-p20" readonly="readonly" style="width:100px;text-align:right;" value="'+number_format(row.ps2,3,',','.')+'"></td>'
                                    +'<td><input class="form-control" name="rbt2[]" id="input-rbt20" readonly="readonly" style="width:100px;text-align:right;" value="'+number_format(row.rbt2,3,',','.')+'"></td>'
                                    +'<td><input class="form-control" name="rjt2[]" id="input-rjt20" readonly="readonly" style="width:100px;text-align:right;" value="'+number_format(row.rjt2,3,',','.')+'"></td>'
                                    +'<td><input class="form-control" name="p3[]" id="input-p30" readonly="readonly" style="width:100px;text-align:right;" value="'+number_format(row.ps3,3,',','.')+'"></td>'
                                    +'<td><input class="form-control" name="rbt3[]" id="input-rbt30" readonly="readonly" style="width:100px;text-align:right;" value="'+number_format(row.rbt3,3,',','.')+'"></td>' 
                                    +'<td><input class="form-control" name="rjt3[]" id="input-rjt30" readonly="readonly" style="width:100px;text-align:right;" value="'+number_format(row.rjt3,3,',','.')+'"></td>'
                                    +'<td><input class="form-control" name="sph[]" id="input-sph0" readonly="readonly" style="width:100px;text-align:right;"  value="'+row.sph+'""></td>'
                                +'</tr>');
           });
            $("#jml").html('Jumlah Baris : '+j);
            $(".backdrop2").css("display","none");
            $(".modals2").css("display","none");
        loadNumber();

        }

        });
      
    
}
