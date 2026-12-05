<html>
<head>
	<style>
		body {
    		font-family: "Times New Roman", Times, serif;
    		font-size: 13px;
    	}
		.td_label {
			padding-right: 30px;
		}
		.valign_top {
			vertical-align: top;
		}
		.padding_bottom {
			padding-bottom: 15px;
		}
	</style>
</head>
<body>
	<?php foreach($first_level as $row){ ?>
	<div id="wrapper" style="margin-left:auto;margin-right:auto;width:600px;margin-top:35px">
		<div id="header" style="text-align:center">
    		<h3> <span style="text-decoration: underline">PERJANJIAN JUAL-BELI</span> <br>
    		<span style="font-weight:normal"><?php echo 'No. '. $row->no_so; ?></span>
    		</h3>
    	</div>
    	<div id="content" style="margin-left:25px;margin-top:35px">
	    	<table>
	    		<tr>
	    			<td class="td_label valign_top">PEMBELI</td>
	    			<td class="valign_top"> : </td>
	    			<td class="td_content padding_bottom">
	    				<?php echo $row->nama_suplier; ?> <br>
	    				<?php echo $row->alamat_1; ?> <br>
	    				<?php echo ($row->alamat_2 != '' ? $row->alamat_2.'<br>' : '')?>
	    				NPWP : <?php echo $row->npwp ?>
	    			</td>
	    		</tr>
	    		<tr>
	    			<td class="td_label valign_top">PENJUAL</td>
	    			<td class="valign_top"> : </td>
	    			<td class="td_content padding_bottom">
	    				PT. CIPTAMAS BUMISELARAS <br>
	    				Jl. Prof. DR. Satrio Kav 11 Rt.003 Rw.003 <br>
	    				Karet Semanggi - Setiabudi <br>
	    				Jakarta Selatan - DKI Jakarta Raya 12930 <br>
	    				NPWP : 03.088.683.2-063.000
	    			</td>
	    		</tr>
	    		<tr>
	    			<td class="td_label valign_top">JENIS BARANG</td>
	    			<td class="valign_top"> : </td>
	    			<td class="td_content padding_bottom">
	    				<?php echo($second_level[0]->jenis_barang == '1' ? 'BUAH' : ($second_level[0]->jenis_barang == '2' ? 'CRUDE PALM OIL' : 'KERNEL')) ?>
	    			</td>
	    		</tr>
	    		<tr>
	    			<td class="td_label valign_top">BANYAKNYA</td>
	    			<td class="valign_top"> : </td>
	    			<td class="td_content padding_bottom">
	    				<?php echo number_format($second_level[0]->jumlah,0,',','.').' ('.strtoupper($this->tool_model->to_text(trim($second_level[0]->jumlah))).' ) '.$second_level[0]->satuan; ?>
	    			</td>
	    		</tr>
	    		<tr>
	    			<td class="td_label valign_top">HARGA KONTRAK</td>
	    			<td class="valign_top"> : </td>
	    			<td class="td_content padding_bottom">
	    				<?php
	    					$harga_satuan = $second_level[0]->satuan_harga;
	    					$satuan = $satuan = $second_level[0]->satuan;
	    					echo 'Rp. '. number_format($harga_satuan,0,',','.').',-'.'/'.$satuan.' (Termasuk PPN)';
	    				?>
	    			</td>
	    		</tr>
	    		<tr>
	    			<td class="td_label valign_top">JUMLAH</td>
	    			<td class="valign_top"> : </td>
	    			<td class="td_content padding_bottom">
	    				<?php
	    					$total = $second_level[0]->total_harga;
	    					echo 'Rp. '. number_format($total,0,',','.').',-'. ' (Termasuk PPN)';
	    				?>
	    			</td>
	    		</tr>
	    		<tr>
	    			<td class="td_label valign_top">TERBILANG</td>
	    			<td class="valign_top"> : </td>
	    			<td class="td_content padding_bottom">
	    				<?php
	    					echo strtoupper($this->tool_model->to_text(trim($second_level[0]->total_harga)));
	    				?>
	    			</td>
	    		</tr>
	    		<tr>
	    			<td class="td_label valign_top">SYARAT PENYERAHAN</td>
	    			<td class="valign_top"> : </td>
	    			<td class="td_content padding_bottom">
	    				<?php echo nl2br($row->syarat_penyerahan); ?>
	    			</td>
	    		</tr>
	    		<tr>
	    			<td class="td_label valign_top">PEMBAYARAN</td>
	    			<td class="valign_top"> : </td>
	    			<td class="td_content padding_bottom">
	    				<?php echo nl2br($row->syarat_pembayaran); ?>
	    			</td>
	    		</tr>
	    		<tr>
	    			<td class="td_label valign_top">MUTU</td>
	    			<td class="valign_top"> : </td>
	    			<td class="td_content padding_bottom">
	    				<?php echo nl2br($row->mutu);?>
	    			</td>
	    		</tr>
	    	</table>
    	</div>
    	<div id="footer" style="margin-left:25px;margin-top:25px">
    		<table>
    			<tr style="height:30px">
    				<td>&nbsp;</td>
    				<td style="width:200px">&nbsp;</td>
    				<td>JAKARTA, <?php echo $this->tool_model->TanggalIndo(date('d/m/Y'));?></td>
    			</tr>
    			<tr>
    				<td>PEMBELI,</td>
    				<td style="width:200px">&nbsp;</td>
    				<td>PENJUAL,</td>
    			</tr>
    			<tr>
    				<td colspan='3' style="height:80px"></td>
    			</tr>
    			<tr>
    				<td style="text-decoration: underline;font-weight:bold"><?php echo $row->up;?></td>
    				<td style="width:200px">&nbsp;</td>
    				<td style="text-decoration: underline;font-weight:bold">Sukartono Soedomo</td>
    			</tr>
    			<tr>
    				<td style="width:225px"><?php echo $row->nama_suplier;?></td>
    				<td style="width:150px">&nbsp;</td>
    				<td style="width:225px">Direktur</td>
    			</tr>
    		</table>
    	</div>
	</div>
	<?php } ?>
</body>
</html>