$(document).ready(function() {
	$(".form-submit").submit(function(event,tipe,param1,param2) {
	 	event.preventDefault();
		 $(".backdrop").css("display","block");
         $(".modals").css("display","block");
		var direct = $(this).attr('name');
		var sync = $(this).attr('sync');
		var redirect = $(this).attr('redirect');
		var selectRow = $("#selectedRow").val();
		var extParam="";
		if (param2 == 'posting'){
			extParam += "&type=posting";
		}else if (param2 == 'tkspt'){
			extParam += "&type=tkspt";
		}else if (param2 == 'posting_seluruh'){
			extParam += "&type=posting_seluruh";
		}else if (param2 == 'proses'){
			extParam += "&type=proses";
		}else if (param2 == 'reverse'){
			extParam += "&type=reverse";
		}else if (param2 == 'batal_posting_seluruh'){
			extParam += "&type=batal_posting_seluruh";
		}else if (param2 == 'tambah_dari'){
			extParam += "&type=tambah_dari";
		}else if (param2 == 'update_budget'){
			extParam += "&type=update_budget";
		}else if (param2 == 'proses_plan'){
			extParam += "&type=proses";
		}else if (param2 == 'proses_reschedule'){
			extParam += "&type=reschedule";
		}
		var param = "&sync="+selectRow+extParam	;	
		$.ajax({
			type:'POST',
			url:$(this).attr('action'),
			data:$(this).serialize() + param,
			dataType:'json',
			cache:false,
			
			success:function(out) {
				var output=out.output;
				
				if(output == 'empty') {
					alert('Please fill the blank field...');
				}else if(output == 'duplicate') {
					alert('Terdapat duplicate ID/Kode, silahkan mengganti dengan ID/Kode yang lain');
				}else if(output == 'false') {
					alert('Error server, please contact the administrator to solves this problem...');
				}else if(output == 'closed') {
					alert('Data sudah tutup buku...!');
				}else if(output == 'fail') {
					alert('Gagal Simpan');
					$(".backdrop").css("display","none");
        			$(".modals").css("display","none");
				}else if(output == 'limited_opname') {
					jAlert('Transaksi tidak bisa dilakukan karena sudah ada proses Stock Opname, Gunakan tanggal setelah periode ','Warning');
					$(".backdrop").css("display","none");
        			$(".modals").css("display","none");
				}else if(output == 'limited_stok') {
					jAlert('Transaksi tidak bisa dilakukan stok akhir barang tidak memenuhi','Warning');
					$(".backdrop").css("display","none");
        			$(".modals").css("display","none");
				}else if(output == 'open_session') {
					jAlert('User session berhasil dibuka.','Alert');
					$(".backdrop").css("display","none");
        			$(".modals").css("display","none");
				}else if(output == 'not_balance') {
					if (typeof out.no_trans == 'undefined'){
						jAlert('Transaksi tidak seimbang ','Alert');
					}else{
						jAlert('Transaksi tidak seimbang '+out.no_trans,'Alert');
					}
					
					$(".backdrop").css("display","none");
        			$(".modals").css("display","none");
        		}else if(output == 'zero') {
					jAlert('Simpan data terlebih dahulu','Alert');
        		}else if(output == 'posted') {
					
					if (typeof out.msg == 'undefined'){
                        jAlert('Data berhasil di posting','Alert');
                    }else{
                        jAlert('Sukses POSTING Keluruhan ! <br> '+out.msg,'Alert');                        
                    }
					if(redirect !=''){
          					window.location.replace(redirect);
          				}
        		}else if(output == 'tutup_buku_tahunan') {
					jAlert('Proses tutup buku tahunan selesai diproses','Alert');
        		}else if(output == 'is_posted') {
					jAlert('Data sudah diposting','Alert');
        		}else if(output == 'empty_auto_jurnal') {
					if (typeof out.no_trans == 'undefined'){
						jAlert('Jurnal Otomatis Belum Disetting !','Alert');
					}else{
						jAlert('Jurnal Otomatis dengan kode transaksi='+out.no_trans+' belum disetting !','Alert');						
					}
					
					$(".backdrop").css("display","none");
        			$(".modals").css("display","none");
        		}else if(output == 'jump') {
					alert('Data sebelumnya belum tutup buku...!');
				}else if(output == 'golongan') {
					alert('Golongan karyawan belum memiliki fasilitas pengobatan');
				}else if(output == 'masakerja') {
					alert('Masa Kerja karyawan belum mencukupi');
				}else if(output == 'lasttrans') {
					alert('Karyawan sudah mengambil pengajuan obat  pada rentang yang ditentukan');
				}else if(output == 'set_ump') {
					alert('Setup UMP untuk PT terkait belum diisi di menu setup master -> setup UMP');
				}else if(output == 'outdate') {
					alert('Tanggal diluar rentang periode kontrak!');
				}else if(output == 'redirect_plasma') {
					kode_pt = out.kode_pt;
					ktp = out.ktp;
					persil = out.nomor;
					window.location.replace(redirect+"/"+kode_pt+"/"+persil+"/"+ktp)
				}else if(output == 'not_post') {
					jAlert('Data pada pada tanggal sebelumnya belum diposting, posting transaksi pada tanggal sebelumnya terlebih dahulu!','Alert');
				}else if(output == 'empty_activity') {
					if (typeof out.no_trans == 'undefined'){
						jAlert('Kede Activity belum dimasukkan !','Alert');
					}else{
						jAlert('Kode activity pada transaksi =  '+out.no_trans+' belum dimasukkan !','Alert');						
					}
					
					$(".backdrop").css("display","none");
        			$(".modals").css("display","none");
        		}else if(output == 'waiting_approval') {
					if (typeof out.no_trans == 'undefined'){
						jAlert('Dokumen belum disetujui','Alert');
					}else{
						jAlert('Dokumen dengan no transaksi =  '+out.no_trans+' belum disetujui !','Alert');						
					}
					
					$(".backdrop").css("display","none");
        			$(".modals").css("display","none");
        		}else if(output == 'approved'){
                    jAlert("Data sudah diapprove, tidak bisa batal simpan","warning");
                }else if(output == 'over_budget') {
					if (typeof out.msg_budget == 'undefined'){
						jAlert('Over Budget ','Alert');
					}else{
						jAlert('Transaksi tidak bisa dilakukan karena over budget :<br><br> '+out.msg_budget,'Alert');
					}
					
					$(".backdrop").css("display","none");
        			$(".modals").css("display","none");
        		}else if(output =='out_stock'){
        			 jAlert("Stock Tidak tersedia","warning");
        		}
        		else if(output == 'is_trans'){
                    jAlert("Data sudah ada transaksi","warning");
                    disabledDetail();
                }else if(output == 'paid') {
					if (typeof out.msg == 'undefined'){
						jAlert('No Persil sudah dibayar !','Alert');
					}else{
						jAlert(out.msg,'Alert');						
					}
					
					$(".backdrop").css("display","none");
        			$(".modals").css("display","none");
        		}else if(output == 'empty_account'){
                    jAlert("Kode perkiraan tidak boleh kosong","warning");

                }else if(output == 'not_match'){
                    jAlert("Opname belum bisa di closed karena masih terdapat barcode yang tidak sama antara stok sistem dan fisik !!!","warning");

                }else if(output == 'not_last_opname'){
                    jAlert("Periode saldo awal harus tgl terakhir opname !!!","warning");

                }else if(output == 'last_opname_not_closed'){
                    jAlert("Periode opname terakhir belum di closed!!!","warning");

                }else if(output == 'true') {
        			EnabledDetail();
					$("#action").val('edit');
        			//debugger;
          			if (selectRow < 0){
  
          				
          				if (typeof out.msg == 'undefined'){
	                        jAlert('Data berhasil ditambahkan...','Alert');
	                    }else{
	                        jAlert('Data berhasil ditambahkan... ! <br> '+out.msg,'Alert');                        
	                    }
          				$("#imgKey").css('display','block');  
						/*$('#myModal').modal('hide');
						$("input[type='text']").val("");
						$("input[type='input']").val("");
						$(".select").val("-");
						$(".text").val("");
						$(".number").val("0");
						var fullDate = new Date();
						var twoDigitMonth = ((fullDate.getMonth().length+1) === 1)? (fullDate.getMonth()+1) : '0' + (fullDate.getMonth()+1);
						var currentDate = fullDate.getDate() + "/" + twoDigitMonth + "/" + fullDate.getFullYear();
						$(".date").val(currentDate);
						$("#blah").attr('src',$("#urlnoPic").val());*/
	          			$("#aksi").val('edit');
          			
          			}else{
           				if (sync != '') {
          					if (output == 'true') {
          						$('#'+sync).find(':first-child').css('display','none');
                				$('#'+sync).find(':nth-child(2)').css('display','');
                				$('#'+sync).css("background-color","#009900");


          					}else{
          						$('#'+sync).find(':first-child').css('display','');
                				$('#'+sync).find(':nth-child(2)').css('display','none');
                				$('#'+sync).css("background-color","#CC0000");
          					}
          				};

          				if (typeof param1 !== "undefined" && typeof param2 !== "undefined") {
          					if (tipe == '1') {
          						loadInitFlag(param1,param2);
          					}else if (tipe == '2') {
          						loadInitEmployee();
          					}else if (tipe == '3'){
          						loadInitData();
          					}else if (tipe == '4'){
          						loadInitData();
          					}	
          				};

          				
          			}

          			//memindahkan value ke hidden field
          			if (tipe == "returnHid"){
						$("#fixed-table > tbody  > tr").each(function() {

							var countTD = $(this).find('td').length;	
							for (var i = 2 ; i <= countTD-1; i++) {
								var lengthTD = $(this).children("td:eq("+i+")").length;
								var hidField = $(this).children("td:eq("+i+")").find(':nth-child(2)');
								var param = $(this).children("td:eq("+i+")").find("input:first").val();
								var nameChild = $(this).children("td:eq("+i+")").find(':nth-child(2)').attr('name');
								
								if (typeof nameChild !== "undefined"){
									if (nameChild.toLowerCase().indexOf("hid") >= 0){
										hidField.val(param);
									}		
								}
								
							};
				        });
				        if (param1 == "submit"){
				        	
					        $('#flag').val('2');
					        $('#blok-key').css('display','block');
					        $("button[id^='btn-sync']").css("background-color","#009900 ");
					        $("p[id^='de-sync-a']").show();
					        $("p[id^='sync-a']").hide();
					        disabledHeading();
					        disabledDetail();	
				        }

				        if (param2 == 'setup'){
        					 disabledDetail();
				            $("p[id^='sync-a']:visible").each(function(){ 

				            	$(this).closest("tr").find(".detail").removeAttr('disabled');
				             });    
        				}

        				if (param2 == 'setup_multiple_row'){
        					 disabledDetail();
				            $("p[id^='sync-a']:visible").each(function(){ 
				            	
				            	$(this).closest("tr").find(".detail").removeAttr('disabled');
				            	$(this).closest("tr").next().find(".detail").removeAttr('disabled');
				            	$(this).closest("tr").next().next().find(".detail").removeAttr('disabled');
				            	$(this).closest("tr").next().next().next().find(".detail").removeAttr('disabled');
				             });    
        				}

        				
				        
			        }else if (tipe == "bio"){
			            $("#blok-key").show();           
			            $( ":link" ).attr('disabled','disabled');
			            $( ":input" ).attr('disabled','disabled');
			            $( ":button" ).attr('disabled','disabled');
			            $( "#btn-modal" ).removeAttr('disabled');
			             $( "input[id^='popup']" ).removeAttr('disabled');
			            $( "#btnBatal" ).removeAttr('disabled');
			            $( "#btnNew" ).removeAttr('disabled');
			            $( "#tambah" ).removeAttr('disabled');
			            $( ".close" ).removeAttr('disabled');	
			            $( ".search" ).removeAttr('disabled');
			            $( "#search" ).removeAttr('disabled');			      	
        			}

        			if (tipe == 'save:row'){
        				show_primary(param1);
        				show_sync('#tbl-input-row',1);
        				jAlert('Baris Berhasil disimpan!','Alert');
        			}else if (tipe == 'save:double-row'){
        				show_primary(param1);
        				show_sync('#tbl-input-row',2);
        				jAlert('Baris Berhasil disimpan!','Alert');
        			}else if (tipe == 'save:all#notlock'){
        				load_data();
        			}else if (tipe == 'save:all'){
        				load_data();
        				lock_footer(true);
        			}else if (tipe =='budget'){
        				$("#input-bulan").change();
        				EnabledDetail();
        			}else if (tipe == 'save:clean'){
        				$("form :input").val('');
        				jAlert("Proses tutup kontrak telah selesai !!!",'Warning');
        			}else if (tipe == 'do:save'){
        				do_save('single');
        			}else if (tipe == 'do:save#double'){
        				do_save('double');
        			}else if (tipe == 'do:other'){
        				lock_data('2');
        			}

        			if (param2 =='hitung_marihat' || param2 =='tambah_dari' ){
         				loadData();
         			}	

         			if (param2 =='proses_plan' ||  param2 =='proses_reschedule'){
         				$('#tbl-input-row').html('');
         				load_data('loadFromTable');
         			}



 					$(".backdrop").css("display","none");
         			$(".modals").css("display","none");
         			//$('#myModal').modal('hide');

				}else if(output == 'not-allowed'){
                    jAlert("Tidak bisa menghapus Kode Perkiraan Grup !!!",'Warning');
                }else if(output == 'double'){
                    jAlert("Data double !!!",'Warning');
                }else if(output == 'data-double'){
                    jAlert("Data double !!!",'Warning');
                    load_data();
                }else if(output == 'kode-used'){
                    jAlert("Kode Perkiraan sudah dipakai!!!",'Warning');
                }else if(output == 'unposting') {
                	jAlert("Data berhasil batal posting!!!",'Warning');
                }else if(output.indexOf("trans-used") >= 0){
                    jAlert("Kode tidak bisa diubah, sedang digunakan dalam transaksi !!!"+output.replace("trans-used",""),'Warning');        
                }else if(output == 'empty_barcode_mutasi'){
                    jAlert("Barcode mutasi harus diisi apabila mutasi antar PT!!!",'Warning');
                }else{
					jAlert(output,'Warning');
				}
				$(".backdrop").css("display","none");
        		$(".modals").css("display","none");
			
			},
			error: function(XMLHttpRequest, textStatus, errorThrown) {
				jAlert("Isi data dengan benar..!!",'Warning');
			    $(".backdrop").css("display","none");
	    		$(".modals").css("display","none");
			}	
		});
		
		return false;
	});

	$(".form-submitBr").submit(function(event,tipe,param1,param2) {
		event.preventDefault();
		 $(".backdrop").css("display","block");
         $(".modals").css("display","block");
		var direct = $(this).attr('name');
		var sync = $(this).attr('sync');
		var selectRow = $("#selectedRow").val();

		var param = "&sync="+selectRow;	
		$.ajax({
			type:'POST',
			url:$(this).attr('action'),
			data:$(this).serialize() + param,
			dataType:'json',
			cache:false,
			success:function(out) {
	
				var output=out.output;
				if(output == 'empty') {
					alert('Please fill the blank field...');
				}else
				if(output == 'duplicate') {
					alert('Terdapat duplicate ID/Kode, silahkan mengganti dengan ID/Kode yang lain');
				}else
				if(output == 'false') {
					alert('Error server, please contact the administrator to solves this problem...');
				}else
				if(output == 'true') {				
          			if (selectRow < 0){  
          				jAlert('Data berhasil ditambahkan...','Alert');
          				$("#imgKey").css('display','block');           			
          			}else{
           				if (sync != '') {
          					if (output == 'true') {
          						$('#'+sync).find(':first-child').css('display','none');
                				$('#'+sync).find(':nth-child(2)').css('display','');
                				$('#'+sync).css("background-color","#009900");


          					}else{
          						$('#'+sync).find(':first-child').css('display','');
                				$('#'+sync).find(':nth-child(2)').css('display','none');
                				$('#'+sync).css("background-color","#CC0000");
          					}
          				};          				
          			}

          			//memindahkan value ke hidden field
          			if (tipe == "returnHid"){
						$("#fixed-table2 > tbody  > tr").each(function() {
							var countTD = $(this).find('td').length;	
							for (var i = 2 ; i <= countTD-1; i++) {
								var lengthTD = $(this).children("td:eq("+i+")").length;
								var hidField = $(this).children("td:eq("+i+")").find(':nth-child(2)');
								var param = $(this).children("td:eq("+i+")").find(':first-child').val();
								var nameChild = $(this).children("td:eq("+i+")").find(':nth-child(2)').attr('name');
								
								if (typeof nameChild !== "undefined"){
									if (nameChild.toLowerCase().indexOf("hid") >= 0){
										hidField.val(param);
									}		
								}
								
							};
				        });

				        if (param1 == "submit"){
				        	
					        $('#flag').val('2');
					        $('#blok-key').css('display','block');
					        $("button[id^='btn-sync']").css("background-color","#009900 ");
					        $("p[id^='de-sync-a']").show();
					        $("p[id^='sync-a']").hide();
					        disabledHeading();
					        disabledDetail();	
				        }else if (param1 == "budget"){
				        	$("#input-saldo-awal"+$("#temp-index-akt").val()).autoNumeric('set', out.total);
				        	var koreksi = $("#input-jumlah"+$("#temp-index-akt").val()).autoNumeric('get');
						    var saldo_akhir = parseFloat(out.total) + parseFloat(koreksi);

				
						    $("#input-saldo-awal"+$("#temp-index-akt").val()).autoNumeric('set', out.total);
						    $("#input-saldo-akhir"+$("#temp-index-akt").val()).autoNumeric('set', saldo_akhir);

				        }

				        if (param2 == 'setup'){
        					 disabledDetail();
				            $("p[id^='brsync-a']:visible").each(function(){ 
				                $(this).closest("tr").find(".detail").removeAttr('disabled');
				             });    
        				}
				        
			        }
 					$(".backdrop").css("display","none");
         			$(".modals").css("display","none");
         			//$('#myModal').modal('hide');
         		}
				$(".backdrop").css("display","none");
        		$(".modals").css("display","none");
			
			},
			  error: function(XMLHttpRequest, textStatus, errorThrown) {
			    jAlert("Isi data dengan benar bos!..",'Warning');
			    $(".backdrop").css("display","none");
        		$(".modals").css("display","none");
			  }	
		});
		
		return false;
	});
});
