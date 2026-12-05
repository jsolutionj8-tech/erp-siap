$(document).ready(function() {
    $(document).on('change',"input[id^='input-barcoderpt-id']" ,function() {
        var site_id = $('#input-site-id').val();
        
        var barcode = $('#input-barcoderpt-id').val();
        var url = $('#load_asset').val();
        var param = "kode_pt="+site_id+"&barcode="+barcode;
         $.ajax({ 
            type:'POST',// ajax call starts
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            { 
            
                $.each(data.data, function(i,row){                     
                    $("#kode_jenis").val(row.kode_jenis);
                    $("#kode_barang").val(row.kode_barang);
                    $("#nama_barang").val(row.nama_barang);
                    $("#npk").val(row.npk);
                    $("#dept").val(row.dept);
                    $("#lokasi").val(row.lokasi);
                    $("#no_referensi").val(row.no_referensi);
                    $("#tgl_pembelian").val(row.tgl_pembelian);
                    $("#kode_suplier").val(row.kode_suplier);
                    $("#harga").val(row.harga);
                    $("#nilai_buku").val(row.nilai_buku);
                    $("#merk").val(row.merk);
                    $("#rangka").val(row.no_rangka);
                    $("#mesin").val(row.no_mesin);
                    $("#warna").val(row.warna);
                    $("#polisi").val(row.no_polisi);
                    $("#stnk").val(row.tgl_stnk );
                    $("#status_asset").val(row.status_asset);
                    if ((row.foto!= "") && (row.foto != null)){
                      $("#blah").attr('src', row.foto);
                      $("#imageAsset").val(row.foto);
                   }else{
                        $("#blah").attr('src', $("#nopic").val());
                      $("#imageAsset").val($("#nopic").val());
                   }


                });
            }  
            }); 
    });
});

