$(document).ready(function(){
	$(".pages li").click(function(){
		
		var config=$(this).attr("title");
		//alert(config);
		var explode=config.split("##");
		var pilih = $("#"+explode[2]).val();
		var tgl = $("#"+explode[4]).val();			
		//alert(pilih);
		var page = this.className;
		if (page != 'divide'){
			$("."+explode[1]).html("<center><img src='img/loading.gif' /></center>");
			$("."+explode[1]).load(explode[0]+"?page=" + this.className+"&id="+pilih+"&tgl="+tgl);
			$("."+explode[1]).hide();
			$("."+explode[1]).fadeIn('medium');	
			$("#"+explode[3]).val(page);
	
		}
	});	     
});