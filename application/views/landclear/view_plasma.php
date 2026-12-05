<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<p>ini apa yah : <?php echo $kode; ?>
  
</p>
<table width="100%" border="1" cellspacing="0" cellpadding="0">
  <tr>
    <td>No</td>
    <td>Kode PT</td>
    <td>No Persil</td>
    <td>Tnh Perushn</td>
    <td>Tnh Pmilik</td>
    <td>% Perusahan</td>
    <td>% Pmilik</td>
    <td>Luas Tanah</td>
  </tr>
  <?php foreach($tampil as $view): ?>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <?php endforeach;?>
</table>
<p>&nbsp;</p>
</body>
</html>