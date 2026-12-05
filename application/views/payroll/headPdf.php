<?php 
	if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
	    $logo = 'C:\xampp\htdocs\SIAP\img\logoheader.jpg';
	    $nopic = 'C:\xampp\htdocs\SIAP\img\nopic.png';
	} else {
	    $logo = '/var/www/html/SIAP/img/logoheader.jpg';
	    $nopic = '/var/www/html/SIAP/img/nopic.png';
	}
;?>
<style>
    @page { margin: 100px 20px; }
    body {
    	font-family: Calibri, Candara, Segoe, 'Segoe UI', Optima, Arial, sans-serif; 

    }
    #header { position: fixed; left: 0px; top: -100px; right: 0px; height: 90px; text-align: center; }
    #footer { position: fixed; left: 0px; bottom: -100px; right: 0px; height: 75px;  }
    .page{ text-align:right;color:#cccccc;}
    #footer .page:after {content:"Halaman " counter(page); }
    #content{font-size:12px;}
    hr {
	    border: none;
	    height: 1px;
	    /* Set the hr color */
	    color: #cccccc; /* old IE */
	    background-color: #cccccc; /* Modern Browsers */
	}
	.imgHead{
		width: 100px;
		float:left;
	}
	.txtHead{
		
		float:left;
	}
	.borderBottom{
		border-bottom:1px solid #000000;
	}
	.sec{
		border:1px solid #000000;
		width:100%;
		margin-bottom:15px;
	}

	.tableBorder, th, td {
      	border:1px solid black;border-collapse:collapse;
	}

	.tableBorder th{
	     background-color:#cccccc;
	     padding:10px;
	}

</style>