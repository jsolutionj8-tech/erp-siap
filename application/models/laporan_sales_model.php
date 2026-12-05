<?php

Class Laporan_sales_model extends CI_Model {

	public function model_laporan_buyer($site){
	  $query = $this->db->query("SELECT * FROM sales.master_suplier
	                            WHERE kode_pt = '".$site."' AND STATUS = '1'");
		return $query->result();
	}

	public function model_laporan_transportir($site){
	  $query = $this->db->query("SELECT * FROM sales.master_transportir
	                            WHERE kode_pt = '".$site."'");
		return $query->result();
	}

	public function model_lap_so_transportir($data){
		$query = $this->db->query("SELECT * FROM sales.view_list_transportir
	                            WHERE kode_pt = '".$data['kode_pt']."' AND no_so = '".$data['kode_so']."' ");

		echo $this->db->last_query();
		if ($query->num_rows() > 0) {
	      return $query->result();
	    } else {
	      return false;
	    } 
	}

	//pragma mark laporan so
	public function model_laporan_so_heading($data){
		$where = '';
		if ($data['no_so'] != '') {
			$data['no_so'] = str_replace('_','/',$data['no_so']);
			$where .= " AND tsh.no_so = '".$data['no_so']."'";
		}

		if (!empty($data['periode1']) && !empty($data['periode2'])) {
			//$where .= " AND (date(tsh.AWAL_KONTRAK) >= '".$data['periode1']."' AND date(tsh.AKHIR_KONTRAK) >= '".$data['periode2']."')";
		}
		
		$query = $this->db->query("SELECT 
								tsh.no_so,
								tsh.KODE_PT, 
								date(tsh.TGL_SO) as tgl_so, 
								tsh.BUYER_1, 
								tsh.HARGA_B1, 
								tsh.BUYER_2, 
								tsh.HARGA_B2, 
								tsh.BUYER_3, 
								tsh.HARGA_B3, 
								tsh.LOKASI, 
								tsh.USER, 
								tsh.KETERANGAN, 
								tsh.MATA_UANG, 
								tsh.FLAG, 
								tsh.TGL_POSTING, 
								tsh.ID_POSTING, 
								tsh.ID_SETUJU, 
								date(tsh.AWAL_KONTRAK) as awal_kontrak, 
								date(tsh.AKHIR_KONTRAK) as akhir_kontrak, 
								tsh.DISC_1, 
								tsh.DISC_2, 
								tsh.DISC_3, 
								tsh.PPN, 
								tsh.ALAMAT_KIRIM,
								tsh.tgl_posting,
								t.NAMA_PT, t.ALAMAT_P1, 
								t.ALAMAT_P2, t.TELPON,
								case 
									when (tsh.user = '1') then 
								     tsh.uang_muka1
								     when (tsh.user='2') then
								     	tsh.uang_muka2
								     else tsh.uang_muka3
								     end as uang_muka, 
								case 
									when (tsh.user = '1') then 
								     mp1.nama_suplier
								     when (tsh.user='2') then
								     	mp2.nama_suplier
								     else mp3.nama_suplier
								     end as nama_suplier,
								 case 
									when (tsh.user = '1') then 
								     mp1.ALAMAT_1
								     when (tsh.user='2') then
								     	mp2.ALAMAT_1
								     else mp3.ALAMAT_1
								     end as ALAMAT_1,
								 case 
									when (tsh.user = '1') then 
								     mp1.ALAMAT_2
								     when (tsh.user='2') then
								     	mp2.ALAMAT_2
								     else mp3.ALAMAT_2
								     end as ALAMAT_2,
								 case 
									when (tsh.user = '1') then 
								     mp1.TELPON
								     when (tsh.user='2') then
								     	mp2.TELPON
								     else mp3.TELPON
								     end as TELPON,
								  case 
									when (tsh.user = '1') then 
								     mp1.UP
								     when (tsh.user='2') then
								     	mp2.UP
								     else mp3.UP
								     end as UP,
								 case 
									when (tsh.user = '1') then 
								     mp1.nomor_npwp
								     when (tsh.user='2') then
								     	mp2.nomor_npwp
								     else mp3.nomor_npwp
								     end as npwp,
								tsh.id_posting,
								tsh.id_setuju,
								mb1.nama as nama_setuju,

							mb2.nama as nama_setuju2,
								mb3.nama as nama,

								case 
									when (tsh.user = '1') then 
								     tsh.disc_1 
								     when (tsh.user='2') then
								     	tsh.disc_2 
								     else tsh.disc_3 
								     end as discount,
								  p.id_approval as id_approval1,
								  r.id_approval as id_approval2,
								  q.id_approval as id_approval3,
                                to_char(p.tgl_approval,'DD/MM/YYYY') as tgl_approval1,
                                to_char(r.tgl_approval,'DD/MM/YYYY') as tgl_approval2,
                                to_char(q.tgl_approval,'DD/MM/YYYY') as tgl_approval3,
                                k.nama_organisasi as bagian_1,
                                l.nama_organisasi as bagian_2,
                                m.nama_organisasi as bagian_3,
                                tsh.syarat_penyerahan,
                                tsh.syarat_pembayaran,
                                tsh.jns_pengiriman,
                                tsh.mutu,
                                tsh.status_ppn,
                                case 
									when (tsh.status_ppn = 'f') then 
								     	'Include PPN'
								     else 
								     	'Exclude PPN'
								end as s_ppn,
								tsh.toleransi_qty,tsh.cara_bayar
								FROM sales.transaksi_so_heading tsh
								LEFT JOIN accounting.tperusahaan t ON tsh.KODE_PT = t.KODE_PT 
								LEFT JOIN sales.master_suplier mp1 ON (tsh.KODE_PT = mp1.KODE_PT) AND (tsh.BUYER_1 = mp1.KODE_SUPLIER) AND mp1.status = '1'
								LEFT JOIN sales.master_suplier mp2 ON (tsh.KODE_PT = mp2.KODE_PT) AND (tsh.BUYER_2 = mp2.KODE_SUPLIER) AND mp2.status = '1'
								LEFT JOIN sales.master_suplier mp3 ON (tsh.KODE_PT = mp3.KODE_PT) AND (tsh.BUYER_3 = mp3.KODE_SUPLIER) AND mp3.status = '1'
								
								LEFT JOIN payroll.master_biodata mb1 ON tsh.id_setuju = mb1.no_npk 					
								LEFT JOIN payroll.master_biodata mb2 ON tsh.id_setuju2 = mb2.no_npk
								LEFT JOIN payroll.master_biodata mb3 ON tsh.id_posting = mb3.no_npk  

								left join payroll.master_kelompok_organisasi k on mb1.bagian=k.kode_organisasi and k.kelompok_organisasi='6'
                                left join payroll.master_kelompok_organisasi l on mb2.bagian=l.kode_organisasi and l.kelompok_organisasi='6'

                                left join payroll.master_kelompok_organisasi m on mb3.bagian=m.kode_organisasi and m.kelompok_organisasi='6'

                                left join approval p on p.no_transaksi=tsh.no_so and p.no_npk=tsh.id_setuju
                                left join approval q on q.no_transaksi=tsh.no_so and q.no_npk=tsh.id_posting
                                left join approval r on r.no_transaksi=tsh.no_so and r.no_npk=tsh.id_setuju2

	                            WHERE tsh.kode_pt = '".$data['site']."'".$where);
	  	if ($query->num_rows() > 0) {
	      return $query->result();
	    } else {
	      return false;
	    } 
	}



	public function model_laporan_so_detail($data){
		$where = '';
		if ($data['no_so'] != '') {
			$data['no_so'] = str_replace('_','/',$data['no_so']);
			$where .= " AND tsd.no_so = '".$data['no_so']."'";
		}

		if (!empty($data['periode1']) && !empty($data['periode2'])) {
			//$where .= " AND (date(tsh.AWAL_KONTRAK) >= '".$data['periode1']."' AND date(tsh.AKHIR_KONTRAK) >= '".$data['periode2']."')";
		}
		$query = $this->db->query("SELECT 
								tsd.no_so,
								JENIS_BARANG,
								SATUAN, 
								JUMLAH, 
								case 
									when (tsh.user = '1') then 
								     SATUAN_B1_HARGA
								     when (tsh.user='2') then
								     	SATUAN_B2_HARGA
								     else SATUAN_B3_HARGA
								     end as SATUAN_HARGA,
								 case 
									when (tsh.user = '1') then 
								     TOTAL_B1_HARGA
								     when (tsh.user='2') then
								     	TOTAL_B2_HARGA
								     else SATUAN_B3_HARGA
								     end as TOTAL_HARGA,
								date(tsh.AWAL_KONTRAK) as awal_kontrak, 
								date(tsh.AKHIR_KONTRAK) as akhir_kontrak,
								produk.nama_produk
								FROM sales.transaksi_so_detail tsd
								LEFT JOIN sales.transaksi_so_heading tsh ON tsd.no_so = tsh.no_so
								LEFT JOIN sales.master_produk produk ON tsd.jenis_barang = produk.kode_produk
	                            WHERE tsd.kode_pt = '".$data['site']."'".$where);
	  	if ($query->num_rows() > 0) {
	      return $query->result();
	    } else {
	      return false;
	    } 
	}

	public function model_laporan_so_rekap($data){
		$where = '';
		if ($data['no_so'] != '') {
			$where .= " AND tsh.no_so = '".$data['no_so']."'";
		}

		if (!empty($data['periode1']) && !empty($data['periode2'])) {
			$where .= " AND (date(tsh.AWAL_KONTRAK) >= '".$data['periode1']."' AND date(tsh.AKHIR_KONTRAK) <= '".$data['periode2']."')";
		}

		$query = $this->db->query("SELECT tsh.KODE_PT, 
								tsh.NO_SO, 
								date(tsh.TGL_SO) as tgl_so, 
								tsh.BUYER_1,
								tsh.HARGA_B1,
								tsh.BUYER_2, 
								tsh.HARGA_B2, 
								tsh.BUYER_3,
								tsh.HARGA_B3, 
								tsh.LOKASI, 
								tsh.USER, 
								tsh.KETERANGAN, 
								tsh.MATA_UANG, 
								tsh.FLAG, 
								tsh.TGL_POSTING, 
								tsh.ID_POSTING, 
								tsh.ID_SETUJU,
								date(tsh.AWAL_KONTRAK) as awal_kontrak, 
								date(tsh.AKHIR_KONTRAK) as akhir_kontrak,  
								tsh.DISC_1, 
								tsh.DISC_2,
								tsh.DISC_3, 
								tsh.PPN, 
								tsh.ALAMAT_KIRIM, 
								tsh.NO_JURNAL
								FROM sales.transaksi_so_heading tsh
	                            WHERE tsh.kode_pt = '".$data['site']."'".$where);
	  	if ($query->num_rows() > 0) {
	      return $query->result();
	    } else {
	      return false;
	    } 
	}

	//pragma mark laporan do
	public function model_laporan_do_heading($data){
		$where = '';
		if (!empty($data['no_so'])) {
			$data['no_so'] = str_replace('_','/',$data['no_so']);
			$where .= " AND tdh.no_so = '".$data['no_so']."'";
		}

		if ($data['no_do'] != '') {
			$data['no_do'] = str_replace('_','/',$data['no_do']);
			$where .= " AND tdh.no_do = '".$data['no_do']."'";
		}

		if (!empty($data['periode1']) && !empty($data['periode2'])) {
			$where .= " AND (date(tdh.tgl_do) BETWEEN '".$data['periode1']."' AND '".$data['periode2']."')";
		}
		$query = $this->db->query("SELECT 
								tdh.kode_pt,
								tdh.no_so,
								tdh.no_do, 
								date(tdh.TGL_dO) as tgl_do, 
								tdh.KODE_BUYER, 
								tdh.TOTAL_HARGA, 
								tdh.RTOTAL_HARGA, 
								tdh.LOKASI, 
								tdh.MATA_UANG, 
								tdh.UP, 
								tdh.NO_JURNAL, 
								tdh.ID_PERIKSA, 
								tdh.ID_SETUJU, 
								tdh.ID_POSTING, 
								tdh.TGL_POSTING, 
								tdh.ALAMAT_1 as heading_alamat1, 
								tdh.ALAMAT_2 as heading_alamat2, 
								tdh.ALAMAT_3 as heading_alamat3,
								tdh.TOP, 
								date(tdh.DELIVERY_DATE) as delivery_date, 
								mp.NAMA_SUPLIER, 
								mp.ALAMAT_1 as suplier_alamat1, 
								mp.ALAMAT_2 as suplier_alamat2,
								mp.TELPON, 
								mp.UP,
								t.NAMA_PT, 
								t.ALAMAT_1 perusahaan_alamat1, 
								t.ALAMAT_2 perusahaan_alamat2, 
								t.ALAMAT_P1, 
								t.ALAMAT_P2, 
								t.TELPON,
								mb1.NAMA AS setuju_nama, 
								mb2.NAMA AS periksa_nama,
								mb3.nama as posting_nama,
								p.id_approval as id_approval1,q.id_approval as id_approval2,r.id_approval as id_approval3,
                                to_char(p.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(q.tgl_approval,'DD/MM/YYYY') as tgl_approval2,to_char(r.tgl_approval,'DD/MM/YYYY') as tgl_approval3,
                                k.nama_organisasi as bagian_1,
                                l.nama_organisasi as bagian_2,
                                m.nama_organisasi as bagian_3,
                                to_char(x.akhir_kontrak,'DD/MM/YYYY') as akhir_kontrak,
                                x.mutu as mutu_so
								FROM sales.transaksi_do_heading tdh
								LEFT JOIN accounting.tperusahaan t ON tdh.KODE_PT = t.KODE_PT 
								LEFT JOIN sales.master_suplier mp ON (tdh.KODE_PT = mp.KODE_PT) AND (tdh.KODE_BUYER = mp.KODE_SUPLIER) AND mp.status = '1' 
	                            LEFT JOIN payroll.master_biodata mb1 ON tdh.ID_setuju = mb1.NO_NPK 
	                            LEFT JOIN payroll.master_biodata mb2 ON tdh.ID_periksa = mb2.NO_NPK 
	                            LEFT JOIN payroll.master_biodata mb3 ON tdh.id_posting = mb3.NO_NPK 


                                left join payroll.master_kelompok_organisasi k on mb1.bagian=k.kode_organisasi and k.kelompok_organisasi='6'
                                left join payroll.master_kelompok_organisasi l on mb2.bagian=l.kode_organisasi and l.kelompok_organisasi='6'
                                left join payroll.master_kelompok_organisasi m on mb3.bagian=m.kode_organisasi and m.kelompok_organisasi='6'

                                left join sales.transaksi_so_heading x on tdh.kode_pt=x.kode_pt and tdh.no_so=x.no_so

                                left join approval p on p.no_transaksi=tdh.no_do and p.no_npk=tdh.ID_setuju 
                                left join approval q on q.no_transaksi=tdh.no_do and q.no_npk=tdh.ID_periksa
                                left join approval r on r.no_transaksi=tdh.no_do and r.no_npk=tdh.id_posting

	                            WHERE tdh.kode_pt = '".$data['site']."'".$where);
	  	if ($query->num_rows() > 0) {
	      return $query->result();
	    } else {
	      return false;
	    }
	}

	public function model_laporan_do_detail($data){
		$where = '';
		if (!empty($data['no_so'])) {
			$data['no_so'] = str_replace('_','/',$data['no_so']);
			$where .= " AND tdh.no_so = '".$data['no_so']."'";
		}

		if ($data['no_do'] != '') {
			$data['no_do'] = str_replace('_','/',$data['no_do']);
			$where .= " AND tdh.no_do = '".$data['no_do']."'";
		}

		if (!empty($data['periode1']) && !empty($data['periode2'])) {
			$where .= " AND (date(tdh.tgl_do) BETWEEN '".$data['periode1']."' AND '".$data['periode2']."')";
		}
		$query = $this->db->query("SELECT 
								tdd.no_do,
								JENIS_BARANG,
								SATUAN, 
								JUMLAH, 
								HARGA_SATUAN, 
								tdd.TOTAL_HARGA,
								produk.nama_produk
								FROM sales.transaksi_do_detail tdd
	                            LEFT JOIN sales.transaksi_do_heading tdh ON tdd.no_do = tdh.no_do
	                            LEFT JOIN sales.master_produk produk ON tdd.jenis_barang = produk.kode_produk
	                           	WHERE tdd.kode_pt = '".$data['site']."'".$where);
	  	if ($query->num_rows() > 0) {
	      return $query->result();
	    } else {
	      return false;
	    }
	}

	public function model_laporan_do_rekap($data){
		$where = '';
		if ($data['no_so'] != '') {
			$where .= " AND tdh.no_so = '".$data['no_so']."'";
		}

		if ($data['no_do'] != '') {
			$where .= " AND tdh.no_do = '".$data['no_do']."'";
		}

		if ($data['periode1'] != '' && $data['periode2'] != '') {
			$where .= " AND (date(tdh.tgl_do) BETWEEN '".$data['periode1']."' AND '".$data['periode2']."')";
		}

		$query = $this->db->query("SELECT tdh.KODE_PT, 
								tdh.NO_SO, 
								tdh.NO_DO, 
								date(tdh.TGL_DO) as tgl_do, 
								tdh.kode_buyer,
								ms.nama_suplier,
								tdh.mata_uang, 
								tdh.up, 
								tdh.id_periksa,
								tdh.id_setuju, 
								mb1.nama as nama_periksa,
								mb2.nama as nama_setuju,
								tdh.alamat_1, 
								tdh.alamat_2, 
								tdh.alamat_3, 
								tdh.top, 
								date(tdh.delivery_date) as delivery_date
								FROM sales.transaksi_do_heading tdh
								LEFT JOIN sales.master_suplier ms ON tdh.kode_pt = ms.kode_pt AND tdh.kode_buyer = ms.kode_suplier AND ms.status = '1' 
								LEFT JOIN payroll.master_biodata mb1 ON tdh.id_periksa = mb1.no_npk
								LEFT JOIN payroll.master_biodata mb2 ON tdh.id_setuju = mb2.no_npk
	                            WHERE tdh.kode_pt = '".$data['site']."'".$where);
	  	if ($query->num_rows() > 0) {
	      return $query->result();
	    } else {
	      return false;
	    } 
	}

	//pragma mark laporan sj
	public function model_laporan_sj_heading($data){
		$no_sj = str_replace('_','/',$data['no_sj']);
		$query = $this->db->query("SELECT 
								tsh.KODE_PT,
								t.NAMA_PT,
								tsh.no_do,
								tsh.no_sj, 
								to_char(tsh.tgl_sj,'DD/MM/YYYY') as tgl_sj, 
								tsh.tgl_sj as tgl_sj_hari,
								tsh.npk_supir, 
								mb.nama,
								tsh.no_mobil,
								so.buyer_1,
								so.buyer_2,
								so.buyer_3, 
								tsh.npk_ktu, 
								tsh.keterangan, 
								tsh.jam_berangkat,
								tsh.tgl_posting,
								mb.NAMA AS setuju_nama, 
								mb2.NAMA AS periksa_nama,
								mb3.nama as posting_nama,
								CASE 
									WHEN so.user = '1' THEN mp1.nama_suplier
									WHEN so.user = '2' THEN mp2.nama_suplier
								ELSE mp3.nama_suplier END as nama_suplier,	
								CASE 
                                	WHEN tsh.jenis_transport = '1' THEN mb4.nama 
                                	WHEN tsh.jenis_transport = '2' THEN transportir.nama_transportir 
                              	ELSE tsh.npk_supir END as supir_nama,
								p.id_approval as id_approval1,q.id_approval as id_approval2,r.id_approval as id_approval3,
                                to_char(p.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(q.tgl_approval,'DD/MM/YYYY') as tgl_approval2,to_char(r.tgl_approval,'DD/MM/YYYY') as tgl_approval3,
                                k.nama_organisasi as bagian_1,
                                l.nama_organisasi as bagian_2,
                                m.nama_organisasi as bagian_3,
                                ddo.jumlah as qty_kontrak,
                                tsh.ffa,tsh.dirt,tsh.moist,tsh.no_sim,
                                tsh._bruto,tsh._tarra,tsh.jam_datang,tsh.supir_franco,tsh.no_segel,tsh.jenis_transport
								FROM sales.transaksi_sj_heading tsh
								LEFT JOIN accounting.tperusahaan t ON tsh.KODE_PT = t.KODE_PT 
								LEFT JOIN payroll.master_biodata mb ON  tsh.npk_ktu = mb.no_npk 
								LEFT JOIN payroll.master_biodata mb2 ON tsh.npk_periksa = mb2.no_npk 
								LEFT JOIN payroll.master_biodata mb3 ON tsh.id_posting = mb3.no_npk 
								LEFT JOIN payroll.master_biodata mb4 ON tsh.npk_supir = mb4.no_npk

								LEFT JOIN sales.master_transportir transportir ON tsh.npk_supir = transportir.kode_transportir AND tsh.kode_pt=transportir.kode_pt

								LEFT JOIN sales.transaksi_do_heading tdo ON tsh.no_do = tdo.no_do
								LEFT JOIN sales.transaksi_so_heading so ON tdo.no_so = so.no_so
								LEFT JOIN sales.transaksi_do_detail ddo ON tdo.no_do = ddo.no_do

								LEFT JOIN sales.master_suplier mp1 ON (tsh.KODE_PT = mp1.KODE_PT) AND (so.buyer_1 = mp1.KODE_SUPLIER) AND mp1.status = '1'
								LEFT JOIN sales.master_suplier mp2 ON (tsh.KODE_PT = mp2.KODE_PT) AND (so.buyer_2 = mp2.KODE_SUPLIER) AND mp2.status = '1'
								LEFT JOIN sales.master_suplier mp3 ON (tsh.KODE_PT = mp3.KODE_PT) AND (so.buyer_3 = mp3.KODE_SUPLIER) AND mp3.status = '1'

								left join payroll.master_kelompok_organisasi k on mb.bagian=k.kode_organisasi and k.kelompok_organisasi='6'
                                left join payroll.master_kelompok_organisasi l on mb2.bagian=l.kode_organisasi and l.kelompok_organisasi='6'
                                left join payroll.master_kelompok_organisasi m on mb3.bagian=m.kode_organisasi and m.kelompok_organisasi='6'                               

                                left join approval p on p.no_transaksi=tsh.no_sj and p.no_npk=tsh.npk_ktu
                                left join approval q on q.no_transaksi=tsh.no_sj and q.no_npk=tsh.npk_periksa
                                left join approval r on r.no_transaksi=tsh.no_sj and r.no_npk=tsh.id_posting
								WHERE tsh.kode_pt = '".$data['site']."'
	                            AND tsh.no_sj = '".$no_sj."'");
	  	if ($query->num_rows() > 0) {
	      return $query->result();
	    } else {
	      return false;
	    }
	}

	public function model_laporan_sj_detail($data){
		$no_sj = str_replace('_','/',$data['no_sj']);
		$query = $this->db->query("SELECT 
									a.lokasi,
									a.bulan, 
									a.tahun, 
									a.jumlah, 
									a.keterangan,
									a.brondolan,
									a.jenis_barang,a.berat,b.nama_produk
									FROM sales.transaksi_sj_detail a LEFT JOIN sales.master_produk b ON a.jenis_barang = b.kode_produk
		                            WHERE kode_pt = '".$data['site']."'
		                            AND no_sj = '".$no_sj."'");
	  	if ($query->num_rows() > 0) {
	      return $query->result();
	    } else {
	      return false;
	    } 
	}

	public function first_level_spb($data){
		$where = '';
		 $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
		if ($data['site'] != ''){
			if (strlen($where) == 0){
				$where .=" where";
			}else{
				$where .=" and";
			}
			$where .=" a.kode_pt ='".$data['site']."'";
		}  else if ($this->session->userdata['session_hak']['is_admin'] != 't') {
	        if(strlen($where) > 0){
	          $where .= " and ";
	        }else{
	          $where .= " where ";
	        }
	        $where .= " a.kode_pt in (".$arrayTxt.")";
	    }
	    if ($data['kode_barang'] != ''){
			if (strlen($where) == 0){
				$where .=" where";
			}else{
				$where .=" and";
			}
			$where .=" c.jenis_barang ='".$data['kode_barang']."'";
		}
		if ($data['no_do'] != ''){
			if (strlen($where) == 0){
				$where .=" where";
			}else{
				$where .=" and";
			}
			$where .=" a.no_do ='".$data['no_do']."'";
		} 
		if ($data['no_sj'] != ''){
			if (strlen($where) == 0){
				$where .=" where";
			}else{
				$where .=" and";
			}
			$where .=" a.no_sj ='".$data['no_sj']."'";
		}
		if ($data['status_terima'] == '1'){
			if (strlen($where) == 0){
				$where .=" where";
			}else{
				$where .=" and";
			}
			$where .=" a.is_sortasi ='1'";
		}
		if ($data['status_terima'] == '2'){
			if (strlen($where) == 0){
				$where .=" where";
			}else{
				$where .=" and";
			}
			$where .=" a.is_sortasi ='2' or  a.is_sortasi ='3'";
		}

		if ($data['tgl_sj1'] != '' && $data['tgl_sj2'] != ''){

			if (strlen($where) == 0){
				$where .=" where";
			}else{
				$where .=" and";
			}
			$where .=" a.tgl_sj between '".$data['tgl_sj1']."' and '".$data['tgl_sj2']."'";
			
		}
		$query = $this->db->query("select a.kode_pt,a.no_do,a.no_sj,a.lokasi,a.tgl_sj,a.npk_supir,a.no_mobil,a.npk_ktu,a.keterangan,
									
									(case when (a.bruto = 0) then 
										b.bruto
									else
										a.bruto
									end) as bruto,

									(case when (a.tarra = 0) then 			
										b.tarra
									else
										a.tarra
									end) as tarra,

									(case when (a.potongan = 0) then 			
										b.potongan
									else
										a.potongan
									end) as potongan,

									(case when (a.bersih = 0) then 			
										b.bersih
									else
										a.bersih
									end) as bersih,

									(case when (a.harga = 0) then 			
										b.harga
									else
										a.harga
									end) as harga,

								    (case when (a.total_harga = 0) then 			
										b.total_harga
									else
										a.total_harga
									end) as total_harga,
									a.flag,a.tgl_posting,a.id_posting,a.no_jurnal,
									a.jam_berangkat,a.no_ttd,a.tgl_ttd,a.insert_date,a.npk_periksa,a.is_approved,a.is_sortasi,
									to_char(a.tgl_sj,'DD/MM/YYYY') as tgl,to_char(a.jam_berangkat, 'HH24:MI:SS') as jam,
									b.berat_buyer,b.berat_dipilih,c.jenis_barang ,sum(c.berat) as cpo_spb
									from sales.transaksi_sj_heading a
									left join sales.transaksi_sortasi_buah b on a.no_sj=b.no_sj
									LEFT JOIN sales.transaksi_sj_detail c ON A.no_sj = c.no_sj AND A.kode_pt = c.kode_pt
									".$where ."
									GROUP BY A .kode_pt, A .no_do, A .no_sj,A .lokasi,A .tgl_sj,A .npk_supir,A .no_mobil,A .npk_ktu,
									A .keterangan,A . FLAG,A .tgl_posting,A .id_posting,A .no_jurnal,A .jam_berangkat,A .no_ttd,A .tgl_ttd,
									A .insert_date,A .npk_periksa,A .is_approved,A .is_sortasi,to_char(A .tgl_sj, 'DD/MM/YYYY'),
									to_char(
										A .jam_berangkat,
										'HH24:MI:SS'
									),
									b.berat_buyer,
									b.berat_dipilih,
									c.jenis_barang,
									(
										CASE
										WHEN (A .bruto = 0) THEN
											b.bruto
										ELSE
											A .bruto
										END
									),
									(
										CASE
										WHEN (A .tarra = 0) THEN
											b.tarra
										ELSE
											A .tarra
										END
									),(
										CASE
										WHEN (A .potongan = 0) THEN
											b.potongan
										ELSE
											A .potongan
										END
									),(
										CASE
										WHEN (A .potongan = 0) THEN
											b.potongan
										ELSE
											A .potongan
										END
									),
									(
										CASE
										WHEN (A .bersih = 0) THEN
											b.bersih
										ELSE
											A .bersih
										END
									),
									(
										CASE
										WHEN (A .harga = 0) THEN
											b.harga
										ELSE
											A .harga
										END
									),(
										CASE
										WHEN (A .total_harga = 0) THEN
											b.total_harga
										ELSE
											A .total_harga
										END
									)order by a.no_sj");
		return $query->result();
	}

	public function second_level_spb($data){
		$where = '';
		 $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
		if ($data['site'] != ''){
			if (strlen($where) == 0){
				$where .=" where";
			}else{
				$where .=" and";
			}
			$where .=" a.kode_pt ='".$data['site']."'";
		}  else if ($this->session->userdata['session_hak']['is_admin'] != 't') {
	        if(strlen($where) > 0){
	          $where .= " and ";
	        }else{
	          $where .= " where ";
	        }
	        $where .= " a.kode_pt in (".$arrayTxt.")";
	    }

		if ($data['no_do'] != ''){
			if (strlen($where) == 0){
				$where .=" where";
			}else{
				$where .=" and";
			}
			$where .=" a.no_do ='".$data['no_do']."'";
		} 
		if ($data['no_sj'] != ''){
			if (strlen($where) == 0){
				$where .=" where";
			}else{
				$where .=" and";
			}
			$where .=" a.no_sj ='".$data['no_sj']."'";
		}
		if ($data['tgl_sj1'] != '' && $data['tgl_sj2'] != ''){
			if (strlen($where) == 0){
				$where .=" where";
			}else{
				$where .=" and";
			}
			$where .=" a.tgl_sj between '".$data['tgl_sj1']."' and '".$data['tgl_sj2']."'";
		}
		$query = $this->db->query("select b.* from sales.transaksi_sj_heading a
								   left join sales.transaksi_sj_detail b on b.no_sj=a.no_sj ".$where);
		return $query->result();
	}

	public function first_level_inv($data){
		$where = '';
		 $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
		if ($data['site'] != ''){
			if (strlen($where) == 0){
				$where .=" where";
			}else{
				$where .=" and";
			}
			$where .=" a.kode_pt ='".$data['site']."'";
		} else if ($this->session->userdata['session_hak']['is_admin'] != 't') {
	        if(strlen($where) > 0){
	          $where .= " and ";
	        }else{
	          $where .= " where ";
	        }
	        $where .= " kode_pt in (".$arrayTxt.")";
	    } 
		if ($data['no_sj'] != ''){
			if (strlen($where) == 0){
				$where .=" where";
			}else{
				$where .=" and";
			}
			$where .=" b.no_sj ='".$data['no_sj']."'";
		}
		if ($data['no_inv'] != ''){
			if (strlen($where) == 0){
				$where .=" where";
			}else{
				$where .=" and";
			}
			$where .=" a.no_inv ='".$data['no_inv']."'";
		}
		if ($data['tgl_inv1'] != '' && $data['tgl_inv2'] != ''){

			if (strlen($where) == 0){
				$where .=" where";
			}else{
				$where .=" and";
			}
			$where .=" a.tgl_inv between '".$data['tgl_inv1']."' and '".$data['tgl_inv2']."'";
			
		}
		$query = $this->db->query("select a.no_inv,to_char(a.tgl_inv,'DD/MM/YYY') as tgl_inv,
								   a.status_bayar, a.keterangan,a.total 
								   from sales.transaksi_invoice_heading a
								   left join sales.transaksi_invoice_detail b 
								   on b.no_inv = a.no_inv ".$where ." 
								   group by a.no_inv,tgl_inv,
								   a.status_bayar, a.keterangan,a.total  
								   order by a.no_inv");
		return $query->result();
	}

	public function second_level_inv($data){
		$where = '';
		$arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
		if (isset($data['site']) && $data['site']!= ''){
			if (strlen($where) == 0){
				$where .=" where";
			}else{
				$where .=" and";
			}
			$where .=" a.kode_pt ='".$data['site']."'";
		}  else if ($this->session->userdata['session_hak']['is_admin'] != 't') {
	        if(strlen($where) > 0){
	          $where .= " and ";
	        }else{
	          $where .= " where ";
	        }
	        $where .= " a.kode_pt in (".$arrayTxt.")";
	    }
		if (isset($data['no_sj']) && $data['no_sj'] != ''){
			if (strlen($where) == 0){
				$where .=" where";
			}else{
				$where .=" and";
			}
			$where .=" a.no_sj ='".$data['no_sj']."'";
		}
		if (isset($data['no_inv']) && $data['no_inv']!= ''){
			if (strlen($where) == 0){
				$where .=" where";
			}else{
				$where .=" and";
			}
			$where .=" a.no_inv ='".$data['no_inv']."'";
		}
		if (isset($data['tgl_inv1']) && $data['tgl_inv1']!= '' && isset($data['tgl_inv2']) && $data['tgl_inv2']!= ''){

			if (strlen($where) == 0){
				$where .=" where";
			}else{
				$where .=" and";
			}
			$where .=" b.tgl_inv between '".$data['tgl_inv1']."' and '".$data['tgl_inv2']."'";
			
		}
		$query = $this->db->query("select a.*,to_char(b.tgl_inv,'DD/MM/YYY') as tgl_inv,
								   to_char(c.tgl_sj,'DD/MM/YYY') as tgl_sj,c.npk_supir,c.npk_ktu,c.no_mobil,c.jam_berangkat,c.no_do,c.keterangan
								   from sales.transaksi_invoice_detail a
								   left join sales.transaksi_invoice_heading b
								   on b.no_inv = a.no_inv 
								   left join sales.transaksi_sj_heading c
								   on c.no_sj = a.no_sj ".$where." order by tgl_sj,no_sj");
		return $query->result();
	}

	public function firstlevelInv($data){
		$query=$this->db->query(" select a.total,a.no_inv,to_char(a.tgl_inv,'DD/MM/YYYY') as tgl_inv,a.keterangan,a.uang_muka,a.status_ppn,a.sisa_pembayaran,
									d.no_do,d.kode_buyer,e.nama_suplier,e.alamat_1,e.alamat_2,
									p.id_approval as id_approval1,a.tgl_inv as tgl_transaksi,
                                	to_char(p.tgl_approval,'DD/MM/YYYY') as tgl_approval1,
                               		g.nama as nama1,
                                	k.nama_organisasi as bagian_1,a.potongan_harga,a.penyesuaian_harga
									from sales.transaksi_invoice_heading a
									left join sales.transaksi_invoice_detail b on b.no_inv=a.no_inv  
									left join sales.transaksi_sj_heading c on c.no_sj=b.no_sj
									left join sales.transaksi_do_heading d on d.no_do=c.no_do 
									left join sales.master_suplier e on e.kode_suplier=d.kode_buyer and e.kode_pt=d.kode_pt  and e.status='1'
									LEFT JOIN payroll.master_biodata g ON  a.kode_npk1 = g.no_npk

	                                left join payroll.master_kelompok_organisasi k on g.bagian=k.kode_organisasi and k.kelompok_organisasi='6'	                

	                                left join approval p on p.no_transaksi=a.no_inv and p.no_npk=a.kode_npk1
									where a.no_inv='".$data['no_inv']."'
									group by  a.no_inv,tgl_inv,d.no_do,d.kode_buyer,e.nama_suplier,e.alamat_1,e.alamat_2,a.keterangan,a.total,a.uang_muka,a.status_ppn,a.sisa_pembayaran,p.id_approval,p.tgl_approval,g.nama,k.nama_organisasi,a.potongan_harga,a.penyesuaian_harga");
		return $query->result();
	}

	public function cek_jenis_sj($data){
		$no_sj = str_replace('_','/',$data['no_sj']);
		$query = $this->db->query("SELECT 
								jenis_barang
								FROM sales.transaksi_sj_detail
	                            WHERE kode_pt = '".$data['site']."'
	                            AND no_sj = '".$no_sj."' and jenis_barang='1'");
	  	if ($query->num_rows() > 0) {
	      return $query->result();
	    } else {
	      return false;
	    } 
	}

	public function firstLevelTransportir($data){
      $where="";

      if (isset($data['site']) && $data['site']!= ""){
        $where .=" and a.kode_pt='".$data['site']."'";
      }
      if (isset($data['no_so']) && $data['no_so']!= ""){
        $where .=" and a.no_so='".$data['no_so']."'";
      }

      $query = $this->db->query("select a.no_so,
      							  b.tgl_so,
								  b.awal_kontrak,
								  b.akhir_kontrak,
								 CASE	
									WHEN b.user='1' THEN b.buyer_1
									WHEN b.user='2' THEN b.buyer_2
								 ELSE
									b.buyer_3
								 END as buyer,
								 c.nama_suplier 
								 from
                                  sales.transportir_suplier a
                                 INNER JOIN
								  sales.transaksi_so_heading b ON A.no_so=b.no_so AND A.kode_pt = b.kode_pt
								 INNER JOIN sales.master_suplier C ON (CASE
									WHEN b. USER = '1' THEN
										b.buyer_1
									WHEN b. USER = '2' THEN
										b.buyer_2
									ELSE
										b.buyer_3
									END ) = C .kode_suplier AND A .kode_pt = c.kode_pt AND c.status = '1'
                                  where a.no_so is not null
                                  ".$where." group by a.no_so,b.tgl_so,b.awal_kontrak,b.akhir_kontrak,buyer,c.nama_suplier");
      return $query->result();
    }

    public function secondLevelTransportir($data){
      $where="";

      if (isset($data['site']) && $data['site']!= ""){
        $where .=" and a.kode_pt='".$data['site']."'";
      }
      if (isset($data['no_so']) && $data['no_so']!= ""){
        $where .=" and a.no_so='".$data['no_so']."'";
      }

      $query = $this->db->query("select a.kode_suplier,b.nama_suplier,a.no_so from
                                  sales.transportir_suplier a 
                                  INNER JOIN 
                                  sales.master_suplier b ON a.kode_suplier=b.kode_suplier AND a.kode_pt=b.kode_pt AND b.status='1'
                                  where a.no_so is not null
                                  ".$where." group by a.kode_suplier,b.nama_suplier,a.no_so ORDER BY a.kode_suplier");
      return $query->result();
    }

    public function thirdLevelTransportir($data){
      $where="";

      if (isset($data['site']) && $data['site']!= ""){
        $where .=" and a.kode_pt='".$data['site']."'";
      }
      if (isset($data['no_so']) && $data['no_so']!= ""){
        $where .=" and a.no_so='".$data['no_so']."'";
      }

      $query = $this->db->query("select A .kode_pt,
									A .no_so,
									A .kode_suplier,
									A .kode_transportir,
									b.nama_transportir,
									b.tujuan,
									b.harga,
									A.qty,
									A.subtotal,
									c.satuan 
									From sales.transportir_suplier a
                                  	LEFT JOIN sales.master_transportir b ON A.kode_transportir = b.kode_transportir AND A.kode_pt = b.kode_pt 
                                  	INNER JOIN sales.transaksi_so_detail c ON A.no_so = c.no_so where a.no_so is not null
                                  ".$where." 
                                ");
      return $query->result();
    }

    public function model_laporan_inv_dp($data){
    	$where="";

	    if (isset($data['site']) && $data['site']!= ""){
	        $where .=" and inv_dp.kode_pt='".$data['site']."'";
	    }
	    if (isset($data['no_inv']) && $data['no_inv']!= ""){
	        $where .=" and inv_dp.no_inv='".$data['no_inv']."'";
	    }

		$query=$this->db->query("SELECT inv_dp.*,h_so.user,
										CASE 
											WHEN (h_so.user = '1') THEN ms1.nama_suplier 
											WHEN (h_so.user = '2') THEN ms2.nama_suplier
											ELSE ms3.nama_suplier
										END as nama_suplier,
										CASE 
											WHEN (h_so.user = '1') THEN h_so.buyer_1 
											WHEN (h_so.user = '2') THEN h_so.buyer_2
											ELSE h_so.buyer_3
										END as buyer,
										CASE 
											WHEN (h_so.user = '1') THEN ms1.alamat_1 
											WHEN (h_so.user = '2') THEN ms2.alamat_1
											ELSE ms3.alamat_1
										END as alamat_1,
										CASE 
											WHEN (h_so.user = '1') THEN ms1.alamat_2 
											WHEN (h_so.user = '2') THEN ms2.alamat_2
											ELSE ms3.alamat_2
										END as alamat_2,
										d_so.jumlah/2 as berat,
										CASE 
											WHEN (h_so.user = '1') THEN d_so.satuan_b1_harga 
											WHEN (h_so.user = '2') THEN d_so.satuan_b2_harga
											ELSE d_so.satuan_b3_harga
										END as satuan_harga,
										p.id_approval as id_approval1,
										to_char(p.tgl_approval,'DD/MM/YYYY') as tgl_approval1,
										mb.nama as nama1,
										mko.nama_organisasi as bagian_1
										FROM sales.transaksi_invoice_dp_heading inv_dp
										LEFT JOIN sales.transaksi_so_heading h_so ON inv_dp.kode_pt = h_so.kode_pt AND inv_dp.no_so = h_so.no_so
										LEFT JOIN sales.transaksi_so_detail d_so ON h_so.kode_pt = d_so.kode_pt AND h_so.no_so = d_so.no_so
										LEFT JOIN sales.master_suplier ms1 ON h_so.buyer_1 = ms1.kode_suplier AND h_so.kode_pt = ms1.kode_pt AND ms1.status = '1'
										LEFT JOIN sales.master_suplier ms2 ON h_so.buyer_2 = ms2.kode_suplier AND h_so.kode_pt = ms2.kode_pt AND ms2.status = '1'
										LEFT JOIN sales.master_suplier ms3 ON h_so.buyer_3 = ms3.kode_suplier AND h_so.kode_pt = ms3.kode_pt AND ms3.status = '1'
										LEFT JOIN payroll.master_biodata mb ON  inv_dp.kode_npk1 = mb.no_npk
										LEFT JOIN payroll.master_kelompok_organisasi mko ON mb.bagian=mko.kode_organisasi AND mko.kelompok_organisasi='6'	                
										LEFT JOIN approval p ON p.no_transaksi=inv_dp.no_inv AND p.no_npk=inv_dp.kode_npk1
										WHERE 1=1 ".$where."");
		return $query->result();
	}

	public function model_laporan_pemb_transp($data) {
		$where="";
		$field="";
		$group="";
		$join="";

		if ($data['tipe'] == '1') {
			  $field = "no_transaksi,tgl_trans,keterangan,total";
		} else {
			$field = "A .no_do,
						A .k_transp,
						A .n_transp,
						A .kode_npk1,
						A .kode_npk2,
						A .kode_npk3,
						A .kode_npk4,
						A .status_ppn,
						A .status_npwp,
						A .tgl_trans,
						A .kode_pt,
						A .no_transaksi,
						A .ppn,
						A .keterangan,
						b .no_sj,
						b .plat_no,
						b .berat,
						b .harga,
						b .flag,
						b .insert_date,
						c.nama_pt,
						mb1.nama as nama_npk1,
						mb2.nama as nama_npk2,
						mb3.nama as nama_npk3,
						mb4.nama as nama_npk4,
						i.id_approval as id_approval1,
						j.id_approval as id_approval2,
						k.id_approval as id_approval3,
						l.id_approval as id_approval4,
						to_char(i.tgl_approval,'DD/MM/YYYY') as tgl_approval1,
						to_char(j.tgl_approval,'DD/MM/YYYY') as tgl_approval2,
						to_char(k.tgl_approval,'DD/MM/YYYY') as tgl_approval3,
						to_char(l.tgl_approval,'DD/MM/YYYY') as tgl_approval4,
						d.nama_organisasi as bagian_1,
						e.nama_organisasi as bagian_2,
						f.nama_organisasi as bagian_3,
						g.nama_organisasi as bagian_4";

		   $join = "LEFT JOIN sales.transaksi_byr_transportir_detail b ON A .kode_pt = b.kode_pt AND A .no_transaksi = b.no_transaksi
					LEFT JOIN accounting.tperusahaan c ON a.kode_pt = c.kode_pt

					LEFT JOIN payroll.master_biodata mb1 ON a.kode_npk1 = mb1.no_npk 					
					LEFT JOIN payroll.master_biodata mb2 ON a.kode_npk2 = mb2.no_npk
					LEFT JOIN payroll.master_biodata mb3 ON a.kode_npk3 = mb3.no_npk
					LEFT JOIN payroll.master_biodata mb4 ON a.kode_npk4 = mb4.no_npk

					LEFT JOIN payroll.master_kelompok_organisasi d on mb1.bagian=d.kode_organisasi and d.kelompok_organisasi='6'
					LEFT JOIN payroll.master_kelompok_organisasi e on mb2.bagian=e.kode_organisasi and e.kelompok_organisasi='6'
					LEFT JOIN payroll.master_kelompok_organisasi f on mb3.bagian=f.kode_organisasi and f.kelompok_organisasi='6'
					LEFT JOIN payroll.master_kelompok_organisasi g on mb4.bagian=g.kode_organisasi and g.kelompok_organisasi='6'

					LEFT JOIN approval i on i.no_transaksi=b.no_transaksi and i.no_npk=a.kode_npk1
					LEFT JOIN approval j on j.no_transaksi=b.no_transaksi and j.no_npk=a.kode_npk2
					LEFT JOIN approval k on k.no_transaksi=b.no_transaksi and k.no_npk=a.kode_npk3
					LEFT JOIN approval l on l.no_transaksi=b.no_transaksi and l.no_npk=a.kode_npk4";	
		}

	    if (isset($data['site']) && $data['site']!= ""){
	        $where .=" and a.kode_pt='".$data['site']."'";
	    }
	    if (isset($data['no_trans']) && $data['no_trans']!= ""){
	        $where .=" and a.no_transaksi='".$data['no_trans']."'";
	    }

	    $query=$this->db->query("SELECT ".$field." FROM sales.transaksi_byr_transportir_heading A ".$join." WHERE 1=1 ".$where." ".$group."");

		return $query->result();
	}


}

?>