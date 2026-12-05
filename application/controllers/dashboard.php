<?php

session_start(); //we need to start session in order to access it through CI

Class Dashboard extends CI_Controller {
	public function __construct() {
		parent::__construct();
		/* Load database */
		$this->load->model('tool_model');
		$this->load->model('user');
		$this->load->model('dashboard_model');
		$this->load->model('landclear_model');
		//$this->load->model('laporan_teknik_model');
		$this->load->model('accounting_model');
		$this->load->helper('url');
		if( ! ini_get('date.timezone') )
		{
			date_default_timezone_set('Asia/Jakarta');
		}
	}
	public function index(){
		$data = array(
				'view'=> 'dashboard/index_dashboard.php',
				'sideMenu'=>'menu/menuDashboard.php'
		);
		
		$this->load->view('mainmenu',$data);
	}
	public function form_grafik(){
		$data['view'] = "dashboard/form_grafik.php";
		$data['sideMenu'] = "menu/menuDashboard.php";

		$this->load->view('mainmenu',$data);
	}

	public function proses_grafik(){

		$result = array();

		$kode_pt        = $this->input->post('input-site-id');
		$jns_laporan    = $this->input->post('optionReport');
		$format_laporan = $this->input->post('optionFormat');
		//harian
		$periode1       = $this->input->post('input-periode1');
		$periode2       = $this->input->post('input-periode2');
		//mingguan
		$periode_bulan	= $this->input->post('periode_bulan');
		$periode_tahun 	= $this->input->post('periode_tahun');
		//bulanan
		$period_year	= $this->input->post('period_year');

		if($jns_laporan == '1') {
			$where = '206010901';
			if($format_laporan == '1') {
				$data_tanam = $this->db->query("SELECT kode_pt,
									 sum(fisik_hasil) as fisik_hasil,
									 tgl_register
								FROM
									 payroll.transaksi_aktifitas_detail
								WHERE
									kode_activity = '".$where."'
								AND tgl_register BETWEEN '".$periode1."' AND '".$periode2."' AND kode_pt = '".$kode_pt."' GROUP BY kode_pt,
									tgl_register ORDER BY tgl_register asc");

				if($data_tanam->num_rows() > 0) {

	                foreach($data_tanam->result() as $tanam) {
	                	$tanggal = date('d/m/y',strtotime($tanam->tgl_register));
	                	$fisik_hasil = $tanam->fisik_hasil;
	                    array_push($result, array('nilai_x'=>$tanggal,'nilai_y'=>$fisik_hasil, 'color' => '#685e01'));
	                }
		            
				}
			} /*else if($format_laporan == '2') {
				$data_tanam = $this->db->query("SELECT kode_pt,
										 sum(fisik_hasil) as fisik_hasil,
										 to_char(tgl_register, 'YYYY-WW') AS _week,
											ROW_NUMBER () OVER (
												ORDER BY
													to_char(tgl_register, 'YYYY-WW')
										)
									FROM
										 payroll.transaksi_aktifitas_detail
									WHERE
										kode_activity='".$where."' AND kode_pt = '".$kode_pt."' AND to_char(tgl_register, 'YYYY-MM') = '".$periode_tahun.'-'.$periode_bulan."' GROUP BY kode_pt,
										_week ORDER BY _week asc");

				if($data_tanam->num_rows() > 0) {

	                foreach($data_tanam->result() as $tanam) {
	                	$minggu = 'Minggu Ke- '.$tanam->row_number;
	                	$fisik_hasil = $tanam->fisik_hasil;
	                    array_push($result, array('nilai_x'=>$minggu,'nilai_y'=>$fisik_hasil, 'color' => '#685e01'));
	                }
		            
				}
			}*/ else if($format_laporan == '3') {
				$data_tanam = $this->db->query("SELECT kode_pt,
										 sum(fisik_hasil) as fisik_hasil,
										 date_part('year', tgl_register::date) as _year,
  										 date_part('month', tgl_register::date) AS _month
									FROM
										 payroll.transaksi_aktifitas_detail
									WHERE
										kode_activity='".$where."'
									AND to_char(tgl_register, 'YYYY') = '".$period_year."' AND kode_pt = '".$kode_pt."' GROUP BY kode_pt,
										_month,_year ORDER BY _month,_year asc");

				if($data_tanam->num_rows() > 0) {
					for($i=1;$i<=12;$i++) {
		                $fisik_hasil=0;
		                foreach($data_tanam->result_array() as $sfh) {
		                    if ($sfh['_month'] == $i) {
		                        $fisik_hasil = $sfh['fisik_hasil'];
		                    }
		                }
		                $dateObj   = DateTime::createFromFormat('!m', $i);
		                $monthName = $dateObj->format('F'); 
		                $monthName = substr($monthName,0,3);

		                array_push($result, array('nilai_x'=>$monthName,'nilai_y'=>$fisik_hasil, 'color' => '#685e01'));
		            }
				}

			} else {
				jAlert("DATA TIDAK VALID","Warning");
			}
		} else if($jns_laporan == '2') {
			//$group = $this->db->get_where('payroll.setup_grup_panen', array('grup' => 'PANEN', 'kode_pt' => $kode_pt));

			/*$kode_aktivitas = array();
			$where_in = '';

			if($group->num_rows() > 0) {
				foreach ($group->result() as $row_group) {
					array_push($kode_aktivitas,"'".trim($row_group->kode_aktivitas)."'");
				}
				$kode = implode(',',$kode_aktivitas);
				$where_in = 'kode_activity IN ('.$kode.')';
			}*/
			if($format_laporan == '1') {
				$data_panen = $this->db->query("SELECT 
													kode_pt,
													SUM(coalesce(tot_panen2,0)) AS tot_panen,
													tgl_register
												FROM
													payroll.vw_grafik_panen
												WHERE
													tgl_register BETWEEN '".$periode1."' AND '".$periode2."' AND kode_pt = '".$kode_pt."' GROUP BY kode_pt,
													tgl_register ORDER BY tgl_register asc");
				if($data_panen->num_rows() > 0) {

	                foreach($data_panen->result() as $panen) {
	                	$tanggal = date('d/m/y',strtotime($panen->tgl_register));
	                	$tot_panen = $panen->tot_panen;
	                    array_push($result, array('nilai_x'=>$tanggal,'nilai_y'=>$tot_panen,'color' => '#96fa64'));
	                }
		            
				}

			} /*else if($format_laporan == '2') {
				$data_panen = $this->db->query("SELECT kode_pt,
													 SUM (tot_panen)/52 AS tot_panen,
													 to_char(tgl_register, 'YYYY-WW') AS _week,
														ROW_NUMBER () OVER (
															ORDER BY
																to_char(tgl_register, 'YYYY-WW')
													)
												FROM
													 payroll.vw_grafik_panen
												WHERE
													kode_pt = '".$kode_pt."' AND to_char(tgl_register, 'YYYY-MM') = '".$periode_tahun.'-'.$periode_bulan."' GROUP BY kode_pt,
													_week ORDER BY _week asc");

				if($data_panen->num_rows() > 0) {

	                foreach($data_panen->result() as $panen) {
	                	$minggu = 'Minggu Ke- '.$panen->row_number;
	                	$tot_panen = $panen->tot_panen;
	                    array_push($result, array('nilai_x'=>$minggu,'nilai_y'=>$tot_panen,'color' => '#96fa64'));
	                }
		            
				}
			}*/ else if($format_laporan == '3') {
				$data_panen = $this->db->query("SELECT kode_pt,
													 SUM (coalesce(tot_panen2,0)) AS tot_panen,
													 date_part('year', tgl_register::date) as _year,
			  										 date_part('month', tgl_register::date) AS _month
												FROM
													 payroll.vw_grafik_panen
												WHERE
													to_char(tgl_register, 'YYYY') = '".$period_year."' AND kode_pt = '".$kode_pt."' GROUP BY kode_pt,
													_month,_year ORDER BY _month,_year asc");
				//echo $this->db->last_query();
				if($data_panen->num_rows() > 0) {
					for($i=1;$i<=12;$i++) {
		                $tot_panen=0;
		                foreach($data_panen->result_array() as $sfh) {
		                    if ($sfh['_month'] == $i) {
		                        $tot_panen = $sfh['tot_panen'];
		                    }
		                }
		                $dateObj   = DateTime::createFromFormat('!m', $i);
		                $monthName = $dateObj->format('F'); //
		                $monthName = substr($monthName,0,3);

		                array_push($result, array('nilai_x'=>$monthName,'nilai_y'=>$tot_panen,'color' => '#96fa64'));
		            }
				}

			} else {
				jAlert("DATA TIDAK VALID","Warning");
			}
		} else if($jns_laporan == '3') {
			
			if($format_laporan == '1') {
				$data_cl = $this->db->query("SELECT 
													cl_h.kode_pt,
													cl_h.tgl_pernyataan, 
													sum(tcl_h.luas_tanah) as luas_tanah
												FROM
													landclearing.check_list_heading cl_h
												INNER JOIN 
													landclearing.transaksi_check_list_heading tcl_h ON cl_h.kode_pt = tcl_h.kode_pt AND cl_h.no_persil = tcl_h.no_persil
												WHERE	
													cl_h.tgl_pernyataan BETWEEN '".$periode1."' AND '".$periode2."' AND cl_h.kode_pt = '".$kode_pt."' GROUP BY cl_h.kode_pt,
													cl_h.tgl_pernyataan ORDER BY cl_h.tgl_pernyataan asc");
				if($data_cl->num_rows() > 0) {

	                foreach($data_cl->result() as $cl) {
	                	$tanggal = date('d/m/y',strtotime($cl->tgl_pernyataan));
	                	$luas_tanah = $cl->luas_tanah;
	                    array_push($result, array('nilai_x'=>$tanggal,'nilai_y'=>$luas_tanah,'color' => '#a6e9e3'));
	                }
		            
				}

			} /*else if($format_laporan == '2') {
				$data_cl = $this->db->query("SELECT cl_h.kode_pt,
													 sum(tcl_h.luas_tanah) as luas_tanah,
													 to_char(cl_h.tgl_pernyataan, 'YYYY-WW') AS _week,
														ROW_NUMBER () OVER (
															ORDER BY
																to_char(cl_h.tgl_pernyataan, 'YYYY-WW')
													)
												FROM
													 landclearing.check_list_heading cl_h
												INNER JOIN
													 landclearing.transaksi_check_list_heading tcl_h ON cl_h.kode_pt = tcl_h.kode_pt	 
												WHERE
													cl_h.kode_pt = '".$kode_pt."' AND to_char(cl_h.tgl_pernyataan, 'YYYY-MM') = '".$periode_tahun.'-'.$periode_bulan."' GROUP BY cl_h.kode_pt,
													_week ORDER BY _week asc");

				if($data_cl->num_rows() > 0) {

	                foreach($data_cl->result() as $cl) {
	                	$minggu = 'Minggu Ke- '.$cl->row_number;
	                	$luas_tanah = $cl->luas_tanah;
	                    array_push($result, array('nilai_x'=>$minggu,'nilai_y'=>$luas_tanah,'color' => '#a6e9e3'));
	                }
		            
				}
			}*/ else if($format_laporan == '3') {
				$data_cl = $this->db->query("SELECT cl_h.kode_pt,
													 sum(tcl_h.luas_tanah) as luas_tanah,
													 date_part('year', cl_h.tgl_pernyataan::date) as _year,
			  										 date_part('month', cl_h.tgl_pernyataan::date) AS _month
												FROM
													 landclearing.check_list_heading cl_h
												INNER JOIN
													 landclearing.transaksi_check_list_heading tcl_h ON cl_h.kode_pt = tcl_h.kode_pt AND cl_h.no_persil = tcl_h.no_persil
												WHERE
													to_char(cl_h.tgl_pernyataan, 'YYYY') = '".$period_year."' AND cl_h.kode_pt = '".$kode_pt."' GROUP BY cl_h.kode_pt,
													_month,_year ORDER BY _month,_year asc");

				if($data_cl->num_rows() > 0) {
					for($i=1;$i<=12;$i++) {
		                $luas_tanah=0;
		                foreach($data_cl->result_array() as $cl) {
		                    if ($cl['_month'] == $i) {
		                        $luas_tanah = $cl['luas_tanah'];
		                    }
		                }
		                $dateObj   = DateTime::createFromFormat('!m', $i);
		                $monthName = $dateObj->format('F'); //
		                $monthName = substr($monthName,0,3);

		                array_push($result, array('nilai_x'=>$monthName,'nilai_y'=>$luas_tanah,'color' => '#a6e9e3'));
		            }
				}

			} else {
				jAlert("DATA TIDAK VALID","Warning");
			}
		} else if($jns_laporan == '4') {
			
			if($format_laporan == '1') {
				$data_timbangan = $this->db->query("SELECT kode_pt,
														tgl,sum(netto) as netto
													FROM
														pabrik.transaksi_timbangan
													WHERE	
														tgl BETWEEN '".$periode1."' AND '".$periode2."' AND kode_pt = '".$kode_pt."' GROUP BY kode_pt,
														tgl ORDER BY tgl asc");
				if($data_timbangan->num_rows() > 0) {

	                foreach($data_timbangan->result() as $timb) {
	                	$tanggal = date('d/m/y',strtotime($timb->tgl));
	                	$netto = $timb->netto;
	                    array_push($result, array('nilai_x'=>$tanggal,'nilai_y'=>$netto,'color' => '#f4dd04'));
	                }
		            
				}

			} /*else if($format_laporan == '2') {
				$data_timbangan = $this->db->query("SELECT kode_pt,
												 sum(netto) as netto,
												 to_char(tgl, 'YYYY-WW') AS _week,
													ROW_NUMBER () OVER (
														ORDER BY
															to_char(tgl, 'YYYY-WW')
												)
											FROM
												 pabrik.transaksi_timbangan
											WHERE
												kode_pt = '".$kode_pt."' AND to_char(tgl, 'YYYY-MM') = '".$periode_tahun.'-'.$periode_bulan."' GROUP BY kode_pt,
												_week ORDER BY _week asc");

				if($data_timbangan->num_rows() > 0) {

	                foreach($data_timbangan->result() as $timb) {
	                	$minggu = 'Minggu Ke- '.$timb->row_number;
	                	$netto = $timb->netto;
	                    array_push($result, array('nilai_x'=>$minggu,'nilai_y'=>$netto,'color' => '#f4dd04'));
	                }
		            
				}
			}*/ else if($format_laporan == '3') {
				$data_timbangan = $this->db->query("SELECT kode_pt,
													 sum(netto) as netto,
													 date_part('year', tgl::date) as _year,
			  										 date_part('month', tgl::date) AS _month
												FROM
													 pabrik.transaksi_timbangan
												WHERE
													to_char(tgl, 'YYYY') = '".$period_year."' AND kode_pt = '".$kode_pt."' GROUP BY kode_pt,
													_month,_year ORDER BY _month,_year asc");
				//echo $this->db->last_query();
				if($data_timbangan->num_rows() > 0) {
					for($i=1;$i<=12;$i++) {
		                $netto=0;
		                foreach($data_timbangan->result_array() as $timb) {
		                    if ($timb['_month'] == $i) {
		                        $netto = $timb['netto'];
		                    }
		                }
		                $dateObj   = DateTime::createFromFormat('!m', $i);
		                $monthName = $dateObj->format('F'); //
		                $monthName = substr($monthName,0,3);

		                array_push($result, array('nilai_x'=>$monthName,'nilai_y'=>$netto,'color' => '#f4dd04'));
		            }
				}

			} else {
				jAlert("DATA TIDAK VALID","Warning");
			}
		} else if($jns_laporan == '5') {
			
			if($format_laporan == '1') {
				$data_cpo = $this->db->query("SELECT spb.kode_pt,
													 spb.tgl_sj,
													 sum(det_spb.berat) as berat
													FROM
														sales.transaksi_sj_heading spb
													INNER JOIN sales.transaksi_sj_detail det_spb ON spb.no_sj = det_spb.no_sj AND spb.kode_pt = det_spb.kode_pt	
													WHERE	
														spb.tgl_sj BETWEEN '".$periode1."' AND '".$periode2."' AND spb.kode_pt = '".$kode_pt."' AND det_spb.jenis_barang = '2' GROUP BY spb.kode_pt,
														spb.tgl_sj ORDER BY spb.tgl_sj asc");
				if($data_cpo->num_rows() > 0) {

	                foreach($data_cpo->result() as $cpo) {
	                	$tanggal = date('d/m/y',strtotime($cpo->tgl_sj));
	                	$berat = $cpo->berat;
	                    array_push($result, array('nilai_x'=>$tanggal,'nilai_y'=>$berat,'color' => '#fca50f'));
	                }
		            
				}

			} /*else if($format_laporan == '2') {
				$data_cpo = $this->db->query("SELECT spb.kode_pt,
													 sum(det_spb.berat) as berat,
													 to_char(spb.tgl_sj, 'YYYY-WW') AS _week,
														ROW_NUMBER () OVER (
															ORDER BY
																to_char(spb.tgl_sj, 'YYYY-WW')
													)
											FROM
												 sales.transaksi_sj_heading spb
											INNER JOIN sales.transaksi_sj_detail det_spb ON spb.no_sj = det_spb.no_sj AND spb.kode_pt = det_spb.kode_pt		 
											WHERE
												spb.kode_pt = '".$kode_pt."' AND det_spb.jenis_barang='2' AND to_char(spb.tgl_sj, 'YYYY-MM') = '".$periode_tahun.'-'.$periode_bulan."' GROUP BY spb.kode_pt,
												_week ORDER BY _week asc");

				if($data_cpo->num_rows() > 0) {

	                foreach($data_cpo->result() as $cpo) {
	                	$minggu = 'Minggu Ke- '.$cpo->row_number;
	                	$berat = $cpo->berat;
	                    array_push($result, array('nilai_x'=>$minggu,'nilai_y'=>$berat,'color' => '#fca50f'));
	                }
		            
				}
			}*/ else if($format_laporan == '3') {
				$data_cpo = $this->db->query("SELECT spb.kode_pt,
													 sum(det_spb.berat) as berat,
													 date_part('year', spb.tgl_sj::date) as _year,
			  										 date_part('month', spb.tgl_sj::date) AS _month
												FROM
													 sales.transaksi_sj_heading spb
												INNER JOIN sales.transaksi_sj_detail det_spb ON spb.no_sj = det_spb.no_sj AND spb.kode_pt = det_spb.kode_pt
												WHERE
													to_char(spb.tgl_sj, 'YYYY') = '".$period_year."' AND spb.kode_pt = '".$kode_pt."' AND det_spb.jenis_barang='2' GROUP BY spb.kode_pt,
													_month,_year ORDER BY _month,_year asc");

				if($data_cpo->num_rows() > 0) {
					for($i=1;$i<=12;$i++) {
		                $berat=0;
		                foreach($data_cpo->result_array() as $cpo) {
		                    if ($cpo['_month'] == $i) {
		                        $berat = $cpo['berat'];
		                    }
		                }
		                $dateObj   = DateTime::createFromFormat('!m', $i);
		                $monthName = $dateObj->format('F'); //
		                $monthName = substr($monthName,0,3);

		                array_push($result, array('nilai_x'=>$monthName,'nilai_y'=>$berat,'color' => '#fca50f'));
		            }
				}

			} else {
				jAlert("DATA TIDAK VALID","Warning");
			}
		}
		echo json_encode($result);
	}

	public function show_table(){

		$result = array();

		$kode_pt        = $this->input->post('input-site-id');
		$jns_laporan    = $this->input->post('optionReport');
		$format_laporan = $this->input->post('optionFormat');
		//harian
		$periode1       = $this->input->post('input-periode1');
		$periode2       = $this->input->post('input-periode2');
		//mingguan
		$periode_bulan	= $this->input->post('periode_bulan');
		$periode_tahun 	= $this->input->post('periode_tahun');
		//bulanan
		$period_year	= $this->input->post('period_year');
		
		$x 				= $this->input->post('x');

		$result['data'] = '';
		$result['title'] = '';

		if($jns_laporan == '1') {
			$where = '206010901';
			if($format_laporan == '1') {
				$data_tanam = $this->db->query("SELECT a.kode_pt, b.nama_pt,a.kode_blok,
													 sum(a.fisik_hasil) as fisik_hasil,a.tgl_register
												FROM
													 payroll.transaksi_aktifitas_detail a 
												LEFT JOIN
													 accounting.tperusahaan b ON a.kode_pt = b.kode_pt	 
												WHERE
													a.kode_activity = '".$where."' AND a.tgl_register = '".$x."'  
													AND a.kode_pt = '".$kode_pt."' GROUP BY a.kode_pt,b.nama_pt,a.kode_blok,a.tgl_register ORDER BY tgl_register asc");

				if($data_tanam->num_rows() > 0) {
					$result['title'] = $data_tanam->row()->nama_pt;
					$result['subtitle'] = $x;
					$n=1;
					$total=0;
	                foreach($data_tanam->result() as $tanam) {
	                	$result['data'] .= '<tr>
	                							<td style="text-align:center;width:36px">'.$n.'</td>
	                							<td>'.$tanam->kode_blok.'</td>
	                							<td style="width:93px">'.date('d/m/Y', strtotime($tanam->tgl_register)).'</td>
	                							<td style="text-align:right;width:111px">'.number_format($tanam->fisik_hasil , 2, ",", ".").'</td>
	                						</tr>';
	                	$total += $tanam->fisik_hasil;
	                	$n++;
	                }
	                $result['data'] .= '<tr>
                							<td colspan="3"> Total</td>
                							<td style="text-align:right"><b>'.number_format($total , 2, ",", ".").'</b></td>
                						</tr>';
		            
				}
			} else if($format_laporan == '3') {
				$string = $x;
				$month_number = date("m",strtotime($string));
				$data_tanam = $this->db->query("SELECT a.kode_pt, b.nama_pt,a.kode_blok,
													 sum(a.fisik_hasil) fisik_hasil,a.tgl_register
												FROM
													 payroll.transaksi_aktifitas_detail a 
												LEFT JOIN
													 accounting.tperusahaan b ON a.kode_pt = b.kode_pt	 
												WHERE
													a.kode_activity = '".$where."' AND date_part('year', a.tgl_register::date) = '".$period_year."'  
													AND date_part('month', a.tgl_register::date) = '".$month_number."' AND a.kode_pt = '".$kode_pt."' 
													GROUP BY a.kode_pt, b.nama_pt,a.kode_blok,a.tgl_register ORDER BY a.tgl_register asc");

				if($data_tanam->num_rows() > 0) {
					$result['title'] = $data_tanam->row()->nama_pt;
					$result['subtitle'] = $x .'-'.$period_year;
					$n=1;
					$total=0;
	                foreach($data_tanam->result() as $tanam) {
	                	$result['data'] .= '<tr>
	                							<td style="text-align:center;width:36px">'.$n.'</td>
	                							<td>'.$tanam->kode_blok.'</td>
	                							<td style="width:93px">'.date('d/m/Y', strtotime($tanam->tgl_register)).'</td>
	                							<td style="text-align:right;width:111px">'.number_format($tanam->fisik_hasil , 2, ",", ".").'</td>
	                						</tr>';
	                	$total += $tanam->fisik_hasil;
	                	$n++;
	                }
		                $result['data'] .= '<tr>
	                							<td colspan="3"> Total</td>
	                							<td style="text-align:right"><b>'.number_format($total , 2, ",", ".").'</b></td>
	                						</tr>';
				}

			} else {
				jAlert("DATA TIDAK VALID","Warning");
			}
		} else if($jns_laporan == '2') {

			if($format_laporan == '1') {
				$data = $this->db->query("SELECT 
											a.kode_pt,a.kode_blok,
											sum(coalesce(a.tot_panen2,0)) as tot_panen,b.nama_pt,
											a.tgl_register
										FROM
											payroll.vw_grafik_panen a
										LEFT JOIN
											accounting.tperusahaan b ON a.kode_pt = b.kode_pt
										WHERE
											a.tgl_register = '".$x."' AND a.kode_pt = '".$kode_pt."' 
										GROUP BY a.kode_pt,a.kode_blok,b.nama_pt,a.tgl_register 
										ORDER BY a.tgl_register asc");

				if($data->num_rows() > 0) {
					$result['title'] = $data->row()->nama_pt;
					$result['subtitle'] = $x;
					$n=1;
					$total=0;
	                foreach($data->result() as $row) {
	                	$result['data'] .= '<tr>
	                							<td style="text-align:center;width:36px">'.$n.'</td>
	                							<td>'.$row->kode_blok.'</td>
	                							<td style="width:93px">'.date('d/m/Y', strtotime($row->tgl_register)).'</td>
	                							<td style="text-align:right;width:111px">'.$row->tot_panen.'</td>
	                						</tr>';
	                	$total += $row->tot_panen;
	                	$n++;
	                }
	                $result['data'] .= '<tr>
                							<td colspan="3"> Total</td>
                							<td style="text-align:right"><b>'.$total.'</b></td>
                						</tr>';	            
				}
			} else if($format_laporan == '3') {
				$string = $x;
				$month_number = date("m",strtotime($string));
				$data = $this->db->query("SELECT a.kode_pt,a.kode_blok,
														sum(coalesce(a.tot_panen2,0)) as tot_panen,b.nama_pt,
														a.tgl_register
												FROM
													 payroll.vw_grafik_panen a 
												INNER JOIN
													 accounting.tperusahaan b ON a.kode_pt = b.kode_pt	 
												WHERE
													date_part('year', a.tgl_register::date) = '".$period_year."' AND 
													date_part('month', a.tgl_register::date) = '".$month_number."' AND 
													a.kode_pt = '".$kode_pt."' GROUP BY a.kode_pt,a.kode_blok,b.nama_pt,
													a.tgl_register ORDER BY a.tgl_register asc");

				if($data->num_rows() > 0) {
					$result['title'] = $data->row()->nama_pt;
					$result['subtitle'] = $x .'-'.$period_year;
					$n=1;
					$total=0;
	                foreach($data->result() as $row) {
	                	$result['data'] .= '<tr>
	                							<td style="text-align:center;width:36px">'.$n.'</td>
	                							<td>'.$row->kode_blok.'</td>
	                							<td style="width:93px">'.date('d/m/Y', strtotime($row->tgl_register)).'</td>
	                							<td style="text-align:right;width:111px">'.$row->tot_panen.'</td>
	                						</tr>';
	                	$total += $row->tot_panen;
	                	$n++;
	                }
	                $result['data'] .= '<tr>
                							<td colspan="3"> Total</td>
                							<td style="text-align:right"><b>'.$total.'</b></td>
                						</tr>';
		            
				}

			} else {
				jAlert("DATA TIDAK VALID","Warning");
			}	
		} else if($jns_laporan == '3') {

			if($format_laporan == '1') {
				$data = $this->db->query("SELECT 
												cl_h.kode_pt,pt.nama_pt,								
												cl_h.tgl_pernyataan, 
												sum(tcl_h.luas_tanah) as luas_tanah
											FROM
												landclearing.check_list_heading cl_h
											INNER JOIN 
												landclearing.transaksi_check_list_heading tcl_h ON cl_h.kode_pt = tcl_h.kode_pt AND cl_h.no_persil=tcl_h.no_persil
											LEFT JOIN
												accounting.tperusahaan pt ON cl_h.kode_pt = pt.kode_pt
											WHERE	
												cl_h.tgl_pernyataan = '".$x."' AND cl_h.kode_pt = '".$kode_pt."' 
												GROUP BY cl_h.kode_pt,pt.nama_pt,cl_h.tgl_pernyataan
												ORDER BY cl_h.tgl_pernyataan asc");

				if($data->num_rows() > 0) {
					$result['title'] = $data->row()->nama_pt;
					$result['subtitle'] = $x;
					$n=1;
					$total=0;
	                foreach($data->result() as $row) {
	                	$result['data'] .= '<tr>
	                							<td style="text-align:center;width:50px">'.$n.'</td>
	                							<td style="width:130px">'.date('d/m/Y', strtotime($row->tgl_pernyataan)).'</td>
	                							<td colspan=2 style="text-align:right;width:180px">'.number_format($row->luas_tanah , 3, ",", ".").'</td>
	                						</tr>';
	                	$total += $row->luas_tanah;
	                	$n++;
	                }
	                $result['data'] .= '<tr>
                							<td colspan="2"> Total</td>
                							<td colspan="2" style="text-align:right"><b>'.number_format($total , 3, ",", ".").'</b></td>
                						</tr>';	            
				}
			} else if($format_laporan == '3') {
				$string = $x;
				$month_number = date("m",strtotime($string));
				$data = $this->db->query("SELECT cl_h.kode_pt,pt.nama_pt,													
													cl_h.tgl_pernyataan, 
													sum(tcl_h.luas_tanah) as luas_tanah
												FROM
													landclearing.check_list_heading cl_h
												INNER JOIN 
													landclearing.transaksi_check_list_heading tcl_h ON cl_h.kode_pt = tcl_h.kode_pt AND cl_h.no_persil = tcl_h.no_persil
												LEFT JOIN
													accounting.tperusahaan pt ON cl_h.kode_pt = pt.kode_pt
												WHERE
													date_part('year', cl_h.tgl_pernyataan::date) = '".$period_year."' AND
													date_part('month', cl_h.tgl_pernyataan::date) = '".$month_number."' AND
													cl_h.kode_pt = '".$kode_pt."' GROUP BY cl_h.kode_pt,pt.nama_pt,cl_h.tgl_pernyataan
													ORDER BY cl_h.tgl_pernyataan asc");

				if($data->num_rows() > 0) {
					$result['title'] = $data->row()->nama_pt;
					$result['subtitle'] = $x .'-'.$period_year;
					$n=1;
					$total=0;
	                foreach($data->result() as $row) {
	                	$result['data'] .= '<tr>
	                							<td style="text-align:center;width:50px">'.$n.'</td>
	                							
	                							<td style="width:130px">'.date('d/m/Y', strtotime($row->tgl_pernyataan)).'</td>
	                							<td colspan=2 style="text-align:right;width:180px">'.number_format($row->luas_tanah , 3, ",", ".").'</td>
	                						</tr>';
	                	$total += $row->luas_tanah;
	                	$n++;
	                }
	                $result['data'] .= '<tr>
                							<td colspan="2"> Total</td>
                							<td colspan="2" style="text-align:right"><b>'.number_format($total , 3, ",", ".").'</b></td>
                						</tr>';	            
				}
			} else {
				jAlert("DATA TIDAK VALID","Warning");
			}	
		} else if($jns_laporan == '4') {
			if($format_laporan == '1') {
				$data = $this->db->query("SELECT 
												a.kode_pt,a.tgl,sum(a.netto) as netto ,pt.nama_pt
											FROM
												pabrik.transaksi_timbangan a
											LEFT JOIN
												accounting.tperusahaan pt ON a.kode_pt = pt.kode_pt	
											WHERE	
												a.tgl = '".$x."' AND a.kode_pt = '".$kode_pt."'
												GROUP BY a.kode_pt,a.tgl, pt.nama_pt 
												ORDER BY tgl asc");

					if($data->num_rows() > 0) {
						$result['title'] = $data->row()->nama_pt;
						$result['subtitle'] = $x;
						$n=1;
						$total=0;
		                foreach($data->result() as $row) {
		                	$result['data'] .= '<tr>
		                							<td style="text-align:center;width:63px">'.$n.'</td>
		                							<td style="width:163px">'.date('d/m/Y', strtotime($row->tgl)).'</td>
		                							<td colspan=2 style="text-align:right;">'.number_format($row->netto , 2, ",", ".").'</td>
		                						</tr>';
		                	$total += $row->netto;
		                	$n++;
		                }
		                $result['data'] .= '<tr>
	                							<td colspan="2"> Total</td>
	                							<td colspan="2" style="text-align:right"><b>'.number_format($total , 2, ",", ".").'</b></td>
	                						</tr>';	            
					}
			} else if($format_laporan == '3') {
				$string = $x;
				$month_number = date("m",strtotime($string));
				$data = $this->db->query("SELECT a.kode_pt,a.tgl,sum(a.netto) as netto,pt.nama_pt
												FROM
													 pabrik.transaksi_timbangan a
												LEFT JOIN
													accounting.tperusahaan pt ON a.kode_pt = pt.kode_pt
												WHERE
													date_part('year', a.tgl::date) = '".$period_year."' AND
													date_part('month', a.tgl::date) = '".$month_number."' AND
													a.kode_pt = '".$kode_pt."' GROUP BY a.kode_pt,a.tgl, pt.nama_pt
													ORDER BY a.tgl");

				if($data->num_rows() > 0) {
					$result['title'] = $data->row()->nama_pt;
					$result['subtitle'] = $x .'-'.$period_year;
					$n=1;
					$total=0;
	                foreach($data->result() as $row) {
	                	$result['data'] .= '<tr>
	                							<td style="text-align:center;width:63px">'.$n.'</td>
	                							<td style="width:163px">'.date('d/m/Y', strtotime($row->tgl)).'</td>
	                							<td colspan=2 style="text-align:right;">'.number_format($row->netto , 2, ",", ".").'</td>
	                						</tr>';
	                	$total += $row->netto;
	                	$n++;
	                }
	                $result['data'] .= '<tr>
                							<td colspan="2"> Total</td>
                							<td colspan=2 style="text-align:right"><b>'.number_format($total , 3, ",", ".").'</b></td>
                						</tr>';	            
				}
			} else {
				jAlert("DATA TIDAK VALID","Warning");
			}	
		} else if($jns_laporan == '5') {
			if($format_laporan == '1') {
				$data = $this->db->query("SELECT spb.kode_pt,pt.nama_pt,
												 spb.tgl_sj,
												 sum(det_spb.berat) as berat
												FROM
													sales.transaksi_sj_heading spb
												INNER JOIN sales.transaksi_sj_detail det_spb ON spb.no_sj = det_spb.no_sj AND spb.kode_pt = det_spb.kode_pt
												LEFT JOIN
													accounting.tperusahaan pt ON spb.kode_pt = pt.kode_pt
												WHERE
													spb.tgl_sj = '".$x."' AND spb.kode_pt = '".$kode_pt."'
													GROUP BY spb.kode_pt,pt.nama_pt,spb.tgl_sj	
													ORDER BY spb.tgl_sj asc");

					if($data->num_rows() > 0) {
						$result['title'] = $data->row()->nama_pt;
						$result['subtitle'] = $x;
						$n=1;
						$total=0;
		                foreach($data->result() as $row) {
		                	$result['data'] .= '<tr>
		                							<td style="text-align:center;width:63px">'.$n.'</td>
		                							
		                							<td style="width:163px">'.date('d/m/Y', strtotime($row->tgl_sj)).'</td>
		                							<td colspan=2 style="text-align:right;">'.number_format($row->berat , 2, ",", ".").'</td>
		                						</tr>';
		                	$total += $row->berat;
		                	$n++;
		                }
		                $result['data'] .= '<tr>
	                							<td colspan=2> Total</td>
	                							<td colspan=2 style="text-align:right"><b>'.number_format($total , 2, ",", ".").'</b></td>
	                						</tr>';	            
					}
			} else if($format_laporan == '3') {
				$string = $x;
				$month_number = date("m",strtotime($string));
				$data = $this->db->query("SELECT spb.kode_pt,pt.nama_pt,
												 spb.tgl_sj,
												 sum(det_spb.berat) as berat
												FROM
													sales.transaksi_sj_heading spb
												INNER JOIN sales.transaksi_sj_detail det_spb ON spb.no_sj = det_spb.no_sj AND spb.kode_pt = det_spb.kode_pt
												LEFT JOIN
													accounting.tperusahaan pt ON spb.kode_pt = pt.kode_pt
												WHERE
													date_part('year', spb.tgl_sj::date) = '".$period_year."' AND
													date_part('month', spb.tgl_sj::date) = '".$month_number."' AND
													spb.kode_pt = '".$kode_pt."' GROUP BY spb.kode_pt,pt.nama_pt,spb.tgl_sj
													ORDER BY spb.tgl_sj asc");

				if($data->num_rows() > 0) {
					$result['title'] = $data->row()->nama_pt;
					$result['subtitle'] = $x .'-'.$period_year;
					$n=1;
					$total=0;
	                foreach($data->result() as $row) {
	                	$result['data'] .= '<tr>
	                							<td style="text-align:center;width:63px">'.$n.'</td>
	                							
	                							<td style="width:163px">'.date('d/m/Y', strtotime($row->tgl_sj)).'</td>
	                							<td colspan=2 style="text-align:right">'.number_format($row->berat , 2, ",", ".").'</td>
	                						</tr>';
	                	$total += $row->berat;
	                	$n++;
	                }
	                $result['data'] .= '<tr>
                							<td colspan=2> Total</td>
                							<td colspan=2 style="text-align:right"><b>'.number_format($total , 2, ",", ".").'</b></td>
                						</tr>';	            
				}
			} else {
				jAlert("DATA TIDAK VALID","Warning");
			}	
		}

		echo json_encode($result);
	}

	public function cetak_tbl_detail(){    	
    	$this->load->library('fpdf');
		$data['jenis'] = $this->input->post('optionReport');
		$data['bentuk'] = $this->input->post('optionFormat');
		$data['export'] = $this->input->post('export');

		$data['site'] = $this->input->post('input-site-id');
		$data['x'] = $this->input->post('x');
		$data['tahun'] = $this->input->post('period_year');
		$data['site_name'] = $this->accounting_model->getSiteFullName($data['site']);		

    	if ($data['site_name'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF');
    	}else{
    		if ($data['jenis'] == 1) {
    			$data['firstLevel'] = $this->dashboard_model->firstLevel_grafik_tanam($data);
    			$data['secondLevel'] = $this->dashboard_model->secondLevel_grafik_tanam($data);
    			$data['thirdLevel'] = $this->dashboard_model->thirdLevel_grafik_tanam($data);
    			if ($data['firstLevel'] == false || $data['secondLevel'] == false || $data['thirdLevel'] == false) {
		    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
		    	}else{
		    		$this->load->view('dashboard/cetak/grafik_tanam_panen',$data);	
		    	}
    		} else if($data['jenis'] == 2) {
    			$data['firstLevel'] = $this->dashboard_model->firstLevel_grafik_panen($data);
    			$data['secondLevel'] = $this->dashboard_model->secondLevel_grafik_panen($data);
    			$data['thirdLevel'] = $this->dashboard_model->thirdLevel_grafik_panen($data);
    			if ($data['firstLevel'] == false || $data['secondLevel'] == false || $data['thirdLevel'] == false) {
		    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
		    	} else {
		    		$this->load->view('dashboard/cetak/grafik_tanam_panen',$data);
		    	}  			
    		} else if($data['jenis'] == 3) {
    			$data['firstLevel'] = $this->dashboard_model->firstLevel_grafik_pl($data);
    			$data['secondLevel'] = $this->dashboard_model->secondLevel_grafik_pl($data);
    			if ($data['firstLevel'] == FALSE || $data['secondLevel'] == FALSE) {
    				$this->load->view('global/laporan/laporan_kosongPDF',$data);
	    		} else {
	    			$this->load->view('dashboard/cetak/grafik_pl',$data);
	    		}
    		} else if($data['jenis'] == 4) {
    			$data['firstLevel'] = $this->dashboard_model->firstLevel_grafik_olah_tbs($data);
    			$data['secondLevel'] = $this->dashboard_model->secondLevel_grafik_olah_tbs($data);
    			if ($data['firstLevel'] == FALSE || $data['secondLevel'] == FALSE) {
    				$this->load->view('global/laporan/laporan_kosongPDF',$data);
	    		} else {
	    			$this->load->view('dashboard/cetak/grafik_olah_tbs',$data);
	    		}
    		} else if($data['jenis'] == 5) {
    			$data['firstLevel'] = $this->dashboard_model->firstLevel_grafik_jual_cpo($data);
    			$data['secondLevel'] = $this->dashboard_model->secondLevel_grafik_jual_cpo($data);
    			if ($data['firstLevel'] == FALSE || $data['secondLevel'] == FALSE) {
    				$this->load->view('global/laporan/laporan_kosongPDF',$data);
	    		} else {
	    			$this->load->view('dashboard/cetak/grafik_penjualan_cpo',$data);
	    		}
    		
	    	}	
    	}
	}

	public function form_rpt_hak_akses(){
		$data['view'] = "dashboard/form_rpt_hak_akses.php";
		$data['sideMenu'] = "menu/menuDashboard.php";

		$this->load->view('mainmenu',$data);
	}

	public function cetak_rpt_hak_akses(){    	
    	$this->load->library('fpdf');
		$data['dept_id'] = $this->input->post('dept_id');
		$data['kode_npk'] = $this->input->post('kode_npk');
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['kode_organisasi'] = $this->input->post('kode_organisasi');
		$data['nama_modul'] = $this->input->post('nama_modul');
		$data['is_sub_modul'] = $this->input->post('id_sub_modul');
		$data['export'] = $this->input->post('export');

		$data['tipe'] = $this->input->post('tipe');

		$where = '';
		if (!empty($data['nama_modul'])) {
            $where .= " AND nama_modul = '".$data['nama_modul']."'";
        }
        if (!empty($data['is_sub_modul'])) {
            $where .= " AND inisial = '".$data['is_sub_modul']."'";
        }

		$data['qry_modul'] = $this->db->query("SELECT * FROM modul WHERE 1=1 ".$where." ORDER by nama_modul,jenis_modul");	

    	$data['result'] = $this->dashboard_model->rpt_hak_akses($data);

		if ($data['result'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		if($data['tipe'] == '1') {
    			$this->load->view('dashboard/cetak/rpt_hak_akses',$data);	
    		} else {
    			$_where = '';
				if (!empty($data['nama_modul'])) {
		            $_where .= " AND nama_modul = '".$data['nama_modul']."'";
		        }
				$data['data_head_mod'] = $this->db->query("SELECT nama_modul FROM modul WHERE 1=1 ".$_where." GROUP BY nama_modul ORDER by nama_modul");
				$data['data_head_smod'] = $this->db->query("SELECT * FROM modul WHERE 1=1 ".$where." ORDER BY nama_modul,jenis_modul,no_urut");
    			$this->load->view('dashboard/cetak/rpt_hak_akses_by_modul',$data);
    		}
    	}
	}

	public function form_grafik_komparasi(){
		$data['view'] = "dashboard/form_grafik2.php";
		$data['sideMenu'] = "menu/menuDashboard.php";

		$this->load->view('mainmenu',$data);
	}

	public function proses_grafik_komparasi(){

		$result = array();

		$kode_pt        = $this->input->post('input-site-id');
		$format_laporan = $this->input->post('optionFormat');
		//harian
		$periode1       = $this->input->post('input-periode1');
		$periode2       = $this->input->post('input-periode2');
		//bulanan
		$period_year	= $this->input->post('period_year');

		if($format_laporan == '1') {
			$query = $this->db->get_where('vw_grafik_komparasi_by_day', array('tgl >=' => $periode1,'tgl <=' => $periode2, 'kode_pt'=> $kode_pt));
			//echo $this->db->last_query();
			if($query->num_rows() > 0) {
				foreach($query->result_array() as $row) {

                	$tanggal = date('d/m/y',strtotime($row['tgl']));
                	$val_panen = $row['val_panen'];
                	$val_potensi = $row['val_potensi'];
                	$val_olah_tbs = $row['val_olah_tbs'];
                	
                    array_push($result, array('month'=>$tanggal,'panen'=>$val_panen, 'potensi'=>$val_potensi, 'olah_tbs'=>$val_olah_tbs));
	            }

			}
		} else {
			$query = $this->db->get_where('vw_grafik_komparasi1', array('_year' => $period_year, 'kode_pt'=> $kode_pt));
			//echo $this->db->last_query();
			if($query->num_rows() > 0) {
				for($i=1;$i<=12;$i++) {
	                $val_panen=0;
	                $val_potensi=0;
	                $val_olah_tbs=0;

	                foreach($query->result_array() as $row) {

	                    if ($row['_month'] == $i) {

	                        if ($row['jenis'] == '1') {
	                            $val_panen = $row['_val'];
	                        }

	                        if ($row['jenis'] == '2') {
	                            $val_potensi = $row['_val'];
	                        }

	                        if ($row['jenis'] == '3') {
	                            $val_olah_tbs = $row['_val'];
	                        }
	                    }
	                }
	                $dateObj   = DateTime::createFromFormat('!m', $i);
	                $monthName = $dateObj->format('F'); //
	                $monthName = substr($monthName,0,3);

	                array_push($result, array('month'=>$monthName,'panen'=>$val_panen, 'potensi'=>$val_potensi, 'olah_tbs'=>$val_olah_tbs));
	            }
			}
			
		}
		echo json_encode($result);
	}

	public function output_pemanen(){
		$data['afdelling'] = $this->landclear_model->getAfdelling();
		$data['view'] = "dashboard/output_pemanen.php";
		$data['sideMenu'] = "menu/menuDashboard.php";

		$this->load->view('mainmenu',$data);
	}

		public function cetak_output_pemanen(){    	
    	$this->load->library('fpdf');
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['pemanen'] = $this->input->post('kode_npk1');
		$data['afdelling'] = $this->input->post('afdelling');
		$data['bulan'] = $this->input->post('periode_bulan');
		$data['tahun'] = $this->input->post('periode_tahun');
		$data['bulan_text'] = $this->tool_model->bulanIndo($data['bulan']);

		
		$data['site_name'] = $this->accounting_model->getSiteFullName($data['kode_pt']);		

		$data['firstLevel'] = $this->dashboard_model->get_output_pemanen($data);

		if ($data['firstLevel'] == false ) {
    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
    	}else{
    		$this->load->library('excel');
    		$this->load->view('dashboard/cetak/output_pemanen',$data);	
    	}
    
	}

	public function cetak_output_pemanen_grafik(){    	
    	$this->load->library('fpdf');
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data['pemanen'] = $this->input->post('kode_npk1');
		$data['afdelling'] = $this->input->post('afdelling');
		$data['bulan'] = $this->input->post('periode_bulan');
		$data['tahun'] = $this->input->post('periode_tahun');
		$jenis = $this->input->post('jenis');
		if($jenis =='1'){
			$data_graph = $this->dashboard_model->get_output_pemanen_grafik($data);
		}else{
			$data_graph = $this->dashboard_model->get_output_pemanen_grafik2($data);
		}		
		
		$result= array();
		if($data_graph){
			foreach($data_graph as $row) {
	        	$nilai_x = $row->nilai_x;
	        	$nilai_y = $row->nilai_y;
	            array_push($result, array('nilai_x'=>$nilai_x,'nilai_y'=>$nilai_y, 'color' => '#685e01'));
	        }
		}
       

        echo json_encode($result);
    
	}

	public function show_table_komparasi(){

		$result = array();

		$data['kode_pt'] 		= $this->input->post('input-site-id');
		$data['format_laporan'] = $this->input->post('optionFormat');
		$data['period_year']	= $this->input->post('period_year');
		$data['x'] 				= $this->input->post('x');

		$result['data'] = '';
		$result['title'] = '';
		
		$data_grafik_komparasi = $this->dashboard_model->model_grafik_komparasi($data);
		if($data_grafik_komparasi->num_rows() > 0) {
			$result['title'] = $data_grafik_komparasi->row()->nama_pt;
			$result['subtitle'] = ($data['format_laporan'] == '1' ? $data['x'] : $data['x'] .'-'.$data['period_year']);
			$n=1;
			$total_potensi=0;$total_panen=0;$total_olah_tbs=0;
            foreach($data_grafik_komparasi->result() as $row) {
            	$result['data'] .= '<tr>
            							<td style="text-align:center;width:55px">'.$n.'</td>
            							<td style="text-align:center;width:135px">'.date('d/m/Y', strtotime($row->tgl)).'</td>
            							<td style="text-align:right;width:127px">'.$row->val_potensi.'</td>
            							<td style="text-align:right;width:145px">'.$row->val_panen.'</td>
            							<td style="text-align:right;width:150px">'.$row->val_olah_tbs.'</td>
            						</tr>';
            	$total_potensi += $row->val_potensi;
            	$total_panen += $row->val_panen;
            	$total_olah_tbs += $row->val_olah_tbs;
            	$n++;
            }
            $result['data'] .= '<tr>
        							<td style="text-align:right" colspan="2"><b>Total</b></td>
        							<td style="text-align:right"><b>'.$total_potensi.'</b></td>
        							<td style="text-align:right"><b>'.$total_panen.'</b></td>
        							<td style="text-align:right"><b>'.$total_olah_tbs.'</b></td>
        						</tr>';	            
		}

		echo json_encode($result);
	}

	public function cetak_grafik_komparasi(){    	
    	$this->load->library('fpdf');
		$data['format_laporan'] = $this->input->post('optionFormat');
		$data['export'] = $this->input->post('export');

		$data['kode_pt'] = $this->input->post('input-site-id');
		$data['x'] = $this->input->post('x');
		$data['period_year'] = $this->input->post('period_year');
		$data['site_name'] = $this->accounting_model->getSiteFullName($data['kode_pt']);	

    	if ($data['site_name'] == false) {
    		$this->load->view('global/laporan/laporan_kosongPDF');
    	}else{
    		$data['result'] = $this->dashboard_model->model_grafik_komparasi($data);
			if ($data['result'] == false) {
	    		$this->load->view('global/laporan/laporan_kosongPDF',$data);
	    	}else{
	    		$this->load->view('dashboard/cetak/grafik_komparasi',$data);	
	    	}	
    	}
	}
	public function reporting_status(){
		$data['list_modul'] = $this->master->list_modul_status();
		$data['view'] = "dashboard/reporting_status.php";
		$data['sideMenu'] = "menu/menuDashboard.php";

		$this->load->view('mainmenu',$data);
	}
	public function get_noreg_list(){
		$data['kode_pt'] = $this->input->post('kode_pt');
		$data =$this->dashboard_model->model_noreg_list($data);
		$output=array('data'=>$data);
		echo json_encode($output);
	}
	public function report_procurement(){
		
		$data['view'] = "dashboard/report_procurement.php";
		$data['sideMenu'] = "menu/menuDashboard.php";

		$this->load->view('mainmenu',$data);
	}
	public function cetak_procurement(){    	
    	$this->load->library('fpdf');
		$data['tahun']  = $this->input->post('period_year');
		$data['export'] = $this->input->post('export');
		$data['tipe']   = $this->input->post('tipe');
		
		if($data['tipe'] == '1') {
			$data['data_regional'] = $this->db->query("SELECT regional FROM inventory.vw_regional_pt GROUP BY regional ORDER BY regional asc");
			$data['data_pt'] = $this->db->query("SELECT regional,kode_pt,nama_pt FROM inventory.vw_regional_pt GROUP BY regional,kode_pt,nama_pt ORDER BY regional,kode_pt asc");
			$data['result'] = $this->dashboard_model->model_ltpp($data);
			$data['judul']  = "LEAD TIME PROCURE PROCESS";
			if($data['result'] == false) {
				$this->load->view('global/laporan/laporan_kosongPDF',$data);
			} else {
				$this->load->view('dashboard/cetak/ltpp',$data);	
			}
		} else if($data['tipe'] == '2') {
			$data['judul']  = "PO VALUE";
			$data['data_regional'] = $this->db->query("SELECT regional FROM inventory.vw_count_po WHERE regional is not null GROUP BY regional ORDER BY regional asc");
			$data['data_pt'] = $this->db->query("SELECT regional,kode_pt,nama_pt FROM inventory.vw_count_po WHERE regional is not null AND tahun = '".$data['tahun']."' GROUP BY regional,kode_pt,nama_pt ORDER BY regional,kode_pt asc");
			$data['result'] = $this->dashboard_model->model_po_value($data);
			if($data['result'] == false) {
				$this->load->view('global/laporan/laporan_kosongPDF',$data);
			} else {
				$this->load->view('dashboard/cetak/po_value',$data);	
			}
		} else if($data['tipe'] == '3') {
			$data['judul']  = "PO TOTAL PER ITEM";
			$data['data_regional'] = $this->db->query("SELECT regional FROM inventory.vw_count_po WHERE regional is not null GROUP BY regional ORDER BY regional asc");
			$data['data_pt'] = $this->db->query("SELECT regional,kode_pt,nama_pt FROM inventory.vw_count_po WHERE regional is not null AND tahun = '".$data['tahun']."' GROUP BY regional,kode_pt,nama_pt ORDER BY regional,kode_pt asc");
			$data['result'] = $this->dashboard_model->model_ptpi($data);
			if($data['result'] == false) {
				$this->load->view('global/laporan/laporan_kosongPDF',$data);
			} else {
				$this->load->view('dashboard/cetak/po_total_per_item',$data);	
			}
		} else if($data['tipe'] == '4') {
			$data['judul']  = "PO VALUE PER ITEM";
			$data['data_regional'] = $this->db->query("SELECT regional FROM inventory.vw_count_po WHERE regional is not null GROUP BY regional ORDER BY regional asc");
			$data['data_pt'] = $this->db->query("SELECT regional,kode_pt,nama_pt FROM inventory.vw_count_po WHERE regional is not null AND tahun = '".$data['tahun']."' GROUP BY regional,kode_pt,nama_pt ORDER BY regional,kode_pt asc");
			$data['result'] = $this->dashboard_model->model_pvpi($data);
			if($data['result'] == false) {
				$this->load->view('global/laporan/laporan_kosongPDF',$data);
			} else {
				$this->load->view('dashboard/cetak/pvpi',$data);	
			}
		} else if($data['tipe'] == '5') {
			$data['judul']  = "TOP 10 PO VALUE";
			$data['data_regional'] = $this->db->query("SELECT regional FROM inventory.vw_count_po WHERE regional is not null GROUP BY regional ORDER BY regional asc");
			$data['data_pt'] = $this->db->query("SELECT regional,kode_pt,nama_pt FROM inventory.vw_count_po WHERE regional is not null AND tahun = '".$data['tahun']."' GROUP BY regional,kode_pt,nama_pt ORDER BY regional,kode_pt asc");
			$data['result'] = $this->dashboard_model->model_ttpv($data);
			if($data['result'] == false) {
				$this->load->view('global/laporan/laporan_kosongPDF',$data);
			} else {
				$this->load->view('dashboard/cetak/ttpv',$data);	
			}
		}
	}

	public function proses_get_pt(){
		$result = array();
		$period_year = $this->input->post('period_year');
		$data = $this->db->query("SELECT kode_pt,nama_pt,regional FROM inventory.vw_count_po WHERE (regional='1' OR regional='2') AND tahun = '".$period_year."' GROUP BY kode_pt,nama_pt,regional ORDER BY regional,kode_pt asc");
		if($data->num_rows() > 0) {
			$result=array('data'=>$data->result());
		}

		echo json_encode($result);
	}

	public function proses_grafik_pv(){
		$result = array();
		$period_year = $this->input->post('period_year');
		$kode_pt = $this->input->post('kode_pt');

		$query = $this->db->query("SELECT
										kode_pt,
										bulan,
										tahun,
										SUM (total_harga) AS total_harga
									FROM
										inventory.vw_count_po
									WHERE
										tahun = '".$period_year."' AND kode_pt = '".$kode_pt."'
									GROUP BY
										kode_pt,
										bulan,
										tahun");
		if($query->num_rows() > 0) {
			for($i=1;$i<=12;$i++) {
				$val=0;

	            foreach($query->result_array() as $row) {

	                if ($row['bulan'] == $i) {

	                        $val = $row['total_harga'];
	                    }
	                }
	                $dateObj   = DateTime::createFromFormat('!m', $i);
	                $monthName = $dateObj->format('F'); //
	                $monthName = substr($monthName,0,3);

	                array_push($result, array('month'=>$monthName,'total_harga'=>$val));
	            }
            }
            
        
		echo json_encode($result);
	}

	public function audit(){
		$data['view'] = "dashboard/report_audit.php";
		$data['sideMenu'] = "menu/menuDashboard.php";

		$this->load->view('mainmenu',$data);
	}

	public function cetak_report_audit(){
		$this->load->model('laporan_so_model');
		$data['kode_pt']        = $this->input->post('kode_pt');
		$data['periode_akhir']  = $this->input->post('periode_akhir');
		$data['periode_awal']   = $this->input->post('periode_awal');
		$data['kode_blok']      = $this->input->post('kode_blok');
		$data['kode_activity']  = $this->input->post('kode_activity');
		$data['kode_barcode']   = $this->input->post('kode_barcode');
		$data['tipe']   = $this->input->post('tipe');

		if($data['tipe'] == '1') {
			$data['result'] = $this->dashboard_model->rekap_harian_kerja($data);

			if($data['result'] == false) {
				$this->load->library('fpdf');
				$this->load->view('global/laporan/laporan_kosongPDF',$data);
			} else {
				$this->load->library('excel');
				$this->load->view('dashboard/cetak/rpt_das6.1.php',$data);	
			}
		} elseif($data['tipe'] == '2') {
			$data['result'] = $this->dashboard_model->rekap_pemakaian_barang_harian($data);

			if($data['result'] == false) {
				$this->load->library('fpdf');
				$this->load->view('global/laporan/laporan_kosongPDF',$data);
			} else {
				$this->load->library('excel');
				$this->load->view('dashboard/cetak/rpt_das6.2.php',$data);	
			}
		} elseif($data['tipe'] == '3') {
			$data['result'] = $this->dashboard_model->rekap_harian_panen($data);

			if($data['result'] == false) {
				$this->load->library('fpdf');
				$this->load->view('global/laporan/laporan_kosongPDF',$data);
			} else {
				$this->load->library('excel');
				$this->load->view('dashboard/cetak/rpt_das6.3.php',$data);	
			}
		} elseif($data['tipe'] == '4') {
			$data['result'] = $this->dashboard_model->rekap_spb($data);

			if($data['result'] == false) {
				$this->load->library('fpdf');
				$this->load->view('global/laporan/laporan_kosongPDF',$data);
			} else {
				$this->load->library('excel');
				$this->load->view('dashboard/cetak/rpt_das6.4.php',$data);	
			}
		} elseif($data['tipe'] == '5') {
			$data['result'] = $this->laporan_so_model->mutasi_barang($data);

			if($data['result'] == false) {
				$this->load->library('fpdf');
				$this->load->view('global/laporan/laporan_kosongPDF',$data);
			} else {
				$this->load->library('excel');
				$this->load->view('dashboard/cetak/rpt_das6.5.php',$data);	
			}
		} 
	}
}


