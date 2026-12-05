 <script >
$(document).ready(function() {
  var url = '<?php echo site_url("tool/proses_kontrak_borongan"); ?>';
  var no_kontrak='014_10411_PK_KL_2_1_08-2017.2-314';
  var no_kontrak = ["014_10411_PK_KL_2_1_08-2017.2-314", "011_10411_PK_KL_2_1_08-2017.2-314"];
  for (var i = 0; i <= 0; i++) {
    window.location.href = '<?php echo site_url("tool/proses_kontrak_borongan"); ?>/'+no_kontrak[i];
  };
  
      
});
 </script>