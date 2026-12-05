<?php 
Class Dashboard_model extends CI_Model {

  
  public function firstLevel_grafik_tanam($data){
        $where = '';
        
        if (!empty($data['x'])) {
         if($data['bentuk'] == 1) {
           $where .= " AND ( a.tgl_register ='".$data['x']."')";
         } else {
           $string = $data['x'];
           $month_number = date("m",strtotime($string));
           $where .= " AND ( date_part('year', a.tgl_register::date) ='".$data['tahun']."')";
           $where .= " AND ( date_part('month', a.tgl_register::date) ='".$month_number."')";
         }
          
        }

        $query = $this->db->query("SELECT a.tgl_register as tgl, a.kode_blok as kode
                                      FROM payroll.transaksi_aktifitas_detail a
                                   WHERE a.kode_pt = '".$data['site']."' AND a.kode_activity = '206010901' ".$where."
                                   GROUP BY a.tgl_register, a.kode_blok ORDER BY a.tgl_register");

        //echo $this->db->last_query();
          if ($query->num_rows() > 0) {
            return $query->result();
          } else {
            return false;
          } 
    }

    public function secondLevel_grafik_tanam($data){
        $where = '';
        
        if (!empty($data['x'])) {
          if($data['bentuk'] == 1) {
            $where .= " AND ( a.tgl_register ='".$data['x']."')";
          } else {
            $string = $data['x'];
            $month_number = date("m",strtotime($string));
            $where .= " AND ( date_part('year', a.tgl_register::date) ='".$data['tahun']."')";
            $where .= " AND ( date_part('month', a.tgl_register::date) ='".$month_number."')";
          }
          
        }

        $query = $this->db->query("SELECT a.tgl_register as tgl, a.kode_blok as kode, a.npk_mandor, b.nama as nama_mandor
                                      FROM payroll.transaksi_aktifitas_detail a
                                   LEFT JOIN payroll.master_biodata b ON a.npk_mandor=b.no_npk
                                   WHERE a.kode_pt = '".$data['site']."' AND a.kode_activity = '206010901' ".$where."
                                   GROUP BY a.tgl_register, a.kode_blok, a.npk_mandor,b.nama ORDER BY a.tgl_register");

        //echo $this->db->last_query();
          if ($query->num_rows() > 0) {
            return $query->result();
          } else {
            return false;
          } 
    }

    public function thirdLevel_grafik_tanam($data){
        $where = '';
        
        if (!empty($data['x'])) {
          if($data['bentuk'] == 1) {
            $where .= " AND ( a.tgl_register ='".$data['x']."')";
          } else {
            $string = $data['x'];
            $month_number = date("m",strtotime($string));
            $where .= " AND ( date_part('year', a.tgl_register::date) ='".$data['tahun']."')";
            $where .= " AND ( date_part('month', a.tgl_register::date) ='".$month_number."')";
          }
          
        }

        $query = $this->db->query("SELECT a.tgl_register as tgl, a.kode_blok as kode, a.npk_mandor,
                                        a.no_npk,sum(a.fisik_hasil) as fisik_hasil,a.nama_pekerjaan,b.nama as nama_pekerja
                                      FROM payroll.transaksi_aktifitas_detail a
                                      LEFT JOIN payroll.master_biodata b ON a.no_npk=b.no_npk
                                   WHERE a.kode_pt = '".$data['site']."' AND a.kode_activity = '206010901' ".$where."GROUP BY a.tgl_register, a.kode_blok, a.npk_mandor,
                                        a.no_npk,a.nama_pekerjaan,b.nama ORDER BY a.tgl_register");

          //echo $this->db->last_query();
          if ($query->num_rows() > 0) {
            return $query->result();
          } else {
            return false;
          } 
    }

    public function firstLevel_grafik_panen($data){
        $where = '';
        
        if (!empty($data['x'])) {
          if($data['bentuk'] == 1) {
            $where .= " AND ( a.tgl_register ='".$data['x']."')";
          } else {
            $string = $data['x'];
            $month_number = date("m",strtotime($string));
            $where .= " AND ( date_part('year', a.tgl_register::date) ='".$data['tahun']."')";
            $where .= " AND ( date_part('month', a.tgl_register::date) ='".$month_number."')";
          }
          
        }

        $query = $this->db->query("SELECT 
                                      a.kode_blok as kode,a.tgl_register as tgl
                                    FROM
                                      payroll.vw_grafik_panen a
                                  WHERE a.kode_pt = '".$data['site']."'".$where."GROUP BY a.tgl_register, a.kode_blok ORDER BY a.tgl_register");
        //echo $this->db->last_query();
          if ($query->num_rows() > 0) {
            return $query->result();
          } else {
            return false;
          } 
    }

    public function secondLevel_grafik_panen($data){
        $where = '';
        
        if (!empty($data['x'])) {
          if($data['bentuk'] == 1) {
            $where .= " AND ( a.tgl_register ='".$data['x']."')";
          } else {
            $string = $data['x'];
            $month_number = date("m",strtotime($string));
            $where .= " AND ( date_part('year', a.tgl_register::date) ='".$data['tahun']."')";
            $where .= " AND ( date_part('month', a.tgl_register::date) ='".$month_number."')";
          }
          
        }

        $query = $this->db->query("SELECT a.kode_blok as kode,a.tgl_register as tgl,a.npk_mandor,b.nama as nama_mandor
                                      FROM payroll.vw_grafik_panen a
                                   LEFT JOIN payroll.master_biodata b ON a.npk_mandor=b.no_npk
                                   WHERE a.kode_pt = '".$data['site']."'".$where."
                                   GROUP BY a.tgl_register, a.kode_blok, a.npk_mandor,b.nama ORDER BY a.tgl_register");

        //echo $this->db->last_query();
          if ($query->num_rows() > 0) {
            return $query->result();
          } else {
            return false;
          } 
    }

    public function thirdLevel_grafik_panen($data){
        $where = '';
        $tot_panen = '';
        
        if (!empty($data['x'])) {
          if($data['bentuk'] == 1) {
            $where .= " AND ( a.tgl_register ='".$data['x']."')";
            $tot_panen = 'coalesce(a.tot_panen2,0)';
          } else {
            $string = $data['x'];
            $month_number = date("m",strtotime($string));
            $where .= " AND ( date_part('year', a.tgl_register::date) ='".$data['tahun']."')";
            $where .= " AND ( date_part('month', a.tgl_register::date) ='".$month_number."')";
            $tot_panen = 'coalesce(a.tot_panen2,0)';
          }
          
        }

        $query = $this->db->query("SELECT a.tgl_register as tgl, a.kode_blok as kode, a.npk_mandor,
                                        a.no_npk,sum(".$tot_panen.") as fisik_hasil,a.nama_pekerjaan,b.nama as nama_pekerja
                                      FROM payroll.vw_grafik_panen a
                                      LEFT JOIN payroll.master_biodata b ON a.no_npk=b.no_npk
                                   WHERE a.kode_pt = '".$data['site']."'".$where."GROUP BY a.tgl_register, a.kode_blok, a.npk_mandor,
                                        a.no_npk,a.nama_pekerjaan,b.nama ORDER BY a.tgl_register");

          //echo $this->db->last_query();
          if ($query->num_rows() > 0) {
            return $query->result();
          } else {
            return false;
          } 
    }

    public function model_cetak_pl($data){
        $where = '';
        
        if (!empty($data['x'])) {
          if($data['bentuk'] == 1) {
            $where .= " AND ( cl_h.tgl_pernyataan ='".$data['x']."')";
          } else {
            $string = $data['x'];
            $month_number = date("m",strtotime($string));
            $where .= " AND ( date_part('year', cl_h.tgl_pernyataan::date) ='".$data['tahun']."')";
            $where .= " AND ( date_part('month', cl_h.tgl_pernyataan::date) ='".$month_number."')";
          }
          
        }

        $query = $this->db->query("SELECT 
                                      cl_h.tgl_pernyataan as tgl, 
                                      sum(tcl_h.luas_tanah) as value
                                    FROM
                                      landclearing.check_list_heading cl_h
                                    INNER JOIN 
                                      landclearing.transaksi_check_list_heading tcl_h ON cl_h.kode_pt = tcl_h.kode_pt
                                    WHERE cl_h.kode_pt = '".$data['site']."'".$where."GROUP BY cl_h.tgl_pernyataan 
                                    ORDER BY cl_h.tgl_pernyataan");

       // echo $this->db->last_query();
          if ($query->num_rows() > 0) {
            return $query->result();
          } else {
            return false;
          } 
    }

    public function firstLevel_grafik_pl($data){
        $where = '';
        
        if (!empty($data['x'])) {
          if($data['bentuk'] == 1) {
            $where .= " AND ( a.tgl_pernyataan ='".$data['x']."')";
          } else {
            $string = $data['x'];
            $month_number = date("m",strtotime($string));
            $where .= " AND ( date_part('year', a.tgl_pernyataan::date) ='".$data['tahun']."')";
            $where .= " AND ( date_part('month', a.tgl_pernyataan::date) ='".$month_number."')";
          }
          
        }

        $query = $this->db->query("SELECT a.tgl_pernyataan as tgl
                                      FROM landclearing.check_list_heading a
                                   INNER JOIN 
                                      landclearing.transaksi_check_list_heading b ON a.kode_pt = b.kode_pt AND a.no_persil = b.no_persil    
                                   WHERE a.kode_pt = '".$data['site']."'".$where."
                                   GROUP BY a.tgl_pernyataan ORDER BY a.tgl_pernyataan");

        //echo $this->db->last_query();
          if ($query->num_rows() > 0) {
            return $query->result();
          } else {
            return false;
          } 
    }

    public function secondLevel_grafik_pl($data){
        $where = '';
        
        if (!empty($data['x'])) {
          if($data['bentuk'] == 1) {
            $where .= " AND ( a.tgl_pernyataan ='".$data['x']."')";
          } else {
            $string = $data['x'];
            $month_number = date("m",strtotime($string));
            $where .= " AND ( date_part('year', a.tgl_pernyataan::date) ='".$data['tahun']."')";
            $where .= " AND ( date_part('month', a.tgl_pernyataan::date) ='".$month_number."')";
          }
          
        }

        $query = $this->db->query("SELECT a.tgl_pernyataan as tgl,a.no_persil, b.luas_tanah as luas_tanah, a.no_ktp, c.nama as nama_pemilik
                                      FROM landclearing.check_list_heading a
                                   INNER JOIN 
                                      landclearing.transaksi_check_list_heading b ON a.kode_pt = b.kode_pt AND a.no_persil = b.no_persil
                                   LEFT JOIN
                                       landclearing.master_biodata c ON a.no_ktp = c.no_ktp    
                                   WHERE a.kode_pt = '".$data['site']."'".$where."
                                   ORDER BY a.tgl_pernyataan");

       // echo $this->db->last_query();
          if ($query->num_rows() > 0) {
            return $query->result();
          } else {
            return false;
          } 
    }

    /*public function model_cetak_olah_tbs($data){
        $where = '';
        
        if (!empty($data['x'])) {
          if($data['bentuk'] == 1) {
            $where .= " AND ( a.tgl ='".$data['x']."')";
          } else {
            $string = $data['x'];
            $month_number = date("m",strtotime($string));
            $where .= " AND ( date_part('year', a.tgl::date) ='".$data['tahun']."')";
            $where .= " AND ( date_part('month', a.tgl::date) ='".$month_number."')";
          }
          
        }

        $query = $this->db->query("SELECT a.notiket as kode ,a.tgl as tgl,a.netto as value
                                    FROM
                                      pabrik.transaksi_timbangan a
                                   WHERE a.kode_pt = '".$data['site']."'".$where);

       // echo $this->db->last_query();
          if ($query->num_rows() > 0) {
            return $query->result();
          } else {
            return false;
          } 
    }*/

    public function firstLevel_grafik_olah_tbs($data){
        $where = '';
        
        if (!empty($data['x'])) {
          if($data['bentuk'] == 1) {
            $where .= " AND ( a.tgl ='".$data['x']."')";
          } else {
            $string = $data['x'];
            $month_number = date("m",strtotime($string));
            $where .= " AND ( date_part('year', a.tgl::date) ='".$data['tahun']."')";
            $where .= " AND ( date_part('month', a.tgl::date) ='".$month_number."')";
          }
          
        }

        $query = $this->db->query("SELECT a.tgl
                                    FROM
                                      pabrik.transaksi_timbangan a
                                   WHERE a.kode_pt = '".$data['site']."'".$where." GROUP BY a.tgl ORDER BY a.tgl asc");

        //echo $this->db->last_query();
          if ($query->num_rows() > 0) {
            return $query->result();
          } else {
            return false;
          } 
    }

    public function secondLevel_grafik_olah_tbs($data){
        $where = '';
        
        if (!empty($data['x'])) {
          if($data['bentuk'] == 1) {
            $where .= " AND ( a.tgl ='".$data['x']."')";
          } else {
            $string = $data['x'];
            $month_number = date("m",strtotime($string));
            $where .= " AND ( date_part('year', a.tgl::date) ='".$data['tahun']."')";
            $where .= " AND ( date_part('month', a.tgl::date) ='".$month_number."')";
          }
          
        }

        $query = $this->db->query("SELECT a.tgl,a.notiket as kode,a.lokasi,b.nama_suplier,a.lokasi_buah,a.netto
                                    FROM
                                      pabrik.transaksi_timbangan a
                                    LEFT JOIN 
                                      pabrik.master_suplier b ON a.spb_supplier = b.kode_suplier
                                   WHERE a.kode_pt = '".$data['site']."'".$where."ORDER BY notiket asc");

        //echo $this->db->last_query();
          if ($query->num_rows() > 0) {
            return $query->result();
          } else {
            return false;
          } 
    }

    public function model_cetak_jual_cpo($data){
        $where = '';
        
        if (!empty($data['x'])) {
          if($data['bentuk'] == 1) {
            $where .= " AND ( spb.tgl_sj ='".$data['x']."')";
          } else {
            $string = $data['x'];
            $month_number = date("m",strtotime($string));
            $where .= " AND ( date_part('year', spb.tgl_sj::date) ='".$data['tahun']."')";
            $where .= " AND ( date_part('month', spb.tgl_sj::date) ='".$month_number."')";
          }
          
        }

        $query = $this->db->query("SELECT spb.no_sj as kode,
                                          spb.tgl_sj as tgl,
                                          det_spb.berat as value
                                    FROM
                                      sales.transaksi_sj_heading spb
                                    INNER JOIN sales.transaksi_sj_detail det_spb ON spb.no_sj = det_spb.no_sj AND spb.kode_pt = det_spb.kode_pt
                                   WHERE spb.kode_pt = '".$data['site']."'".$where);

       // echo $this->db->last_query();
          if ($query->num_rows() > 0) {
            return $query->result();
          } else {
            return false;
          } 
    }

    public function firstLevel_grafik_jual_cpo($data){
        $where = '';
        
        if (!empty($data['x'])) {
          if($data['bentuk'] == 1) {
            $where .= " AND ( spb.tgl_sj ='".$data['x']."')";
          } else {
            $string = $data['x'];
            $month_number = date("m",strtotime($string));
            $where .= " AND ( date_part('year', spb.tgl_sj::date) ='".$data['tahun']."')";
            $where .= " AND ( date_part('month', spb.tgl_sj::date) ='".$month_number."')";
          }
          
        }

        $query = $this->db->query("SELECT spb.tgl_sj as tgl
                                    FROM
                                      sales.transaksi_sj_heading spb
                                    INNER JOIN sales.transaksi_sj_detail det_spb ON spb.no_sj = det_spb.no_sj AND spb.kode_pt = det_spb.kode_pt
                                   WHERE spb.kode_pt = '".$data['site']."'".$where."GROUP BY spb.tgl_sj");

        //echo $this->db->last_query();
          if ($query->num_rows() > 0) {
            return $query->result();
          } else {
            return false;
          } 
    }

    public function secondLevel_grafik_jual_cpo($data){
        $where = '';
        
        if (!empty($data['x'])) {
          if($data['bentuk'] == 1) {
            $where .= " AND ( spb.tgl_sj ='".$data['x']."')";
          } else {
            $string = $data['x'];
            $month_number = date("m",strtotime($string));
            $where .= " AND ( date_part('year', spb.tgl_sj::date) ='".$data['tahun']."')";
            $where .= " AND ( date_part('month', spb.tgl_sj::date) ='".$month_number."')";
          }
          
        }

        $query = $this->db->query("SELECT spb.tgl_sj as tgl,
                                      CASE 
                                        WHEN so.user = '1' THEN mp1.nama_suplier
                                        WHEN so.user = '2' THEN mp2.nama_suplier
                                      ELSE mp3.nama_suplier END as nama_suplier,
                                      spb.no_sj as kode,det_spb.berat as value
                                    FROM
                                      sales.transaksi_sj_heading spb
                                    INNER JOIN sales.transaksi_sj_detail det_spb ON spb.no_sj = det_spb.no_sj AND spb.kode_pt = det_spb.kode_pt
                                    LEFT JOIN sales.transaksi_do_heading tdo ON spb.no_do = tdo.no_do
                                    LEFT JOIN sales.transaksi_so_heading so ON tdo.no_so = so.no_so
                                    LEFT JOIN sales.master_suplier mp1 ON (spb.KODE_PT = mp1.KODE_PT) AND (so.buyer_1 = mp1.KODE_SUPLIER) AND mp1.status = '1'
                                    LEFT JOIN sales.master_suplier mp2 ON (spb.KODE_PT = mp2.KODE_PT) AND (so.buyer_2 = mp2.KODE_SUPLIER) AND mp2.status = '1'
                                    LEFT JOIN sales.master_suplier mp3 ON (spb.KODE_PT = mp3.KODE_PT) AND (so.buyer_3 = mp3.KODE_SUPLIER) AND mp3.status = '1'
                                   WHERE spb.kode_pt = '".$data['site']."'".$where."ORDER BY spb.no_sj");

        //echo $this->db->last_query();
          if ($query->num_rows() > 0) {
            return $query->result();
          } else {
            return false;
          } 
    }
    
    public function rpt_hak_akses($data){
        $where = '';
        
        if (!empty($data['kode_pt'])) {
            $where .= " AND kode_pt = '".$data['kode_pt']."'";
        }

        if (!empty($data['kode_npk'])) {
            $where .= " AND npk = '".$data['kode_npk']."'";
        }

        if (!empty($data['dept_id'])) {
            $where .= " AND lokasi = '".$data['dept_id']."'";
        }

        if (!empty($data['kode_organisasi'])) {
            $where .= " AND jab = '".$data['kode_organisasi']."'";
        }

        $query = $this->db->query("SELECT * FROM payroll.vw_bio_id WHERE 1=1 ".$where." ORDER BY npk");

        //echo $this->db->last_query();
          if ($query->num_rows() > 0) {
            return $query->result_array();
          } else {
            return false;
          } 
    }

   public function get_output_pemanen($data){
      $where="";
      $select="";



      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){

        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }
      if (isset($data['tahun']) && $data['tahun']!= ""){
        $where .=" and To_char(a.tgl_register, 'MM/YYYY') = '".$data['bulan']."/".$data['tahun']."' ";
      }

      if (isset($data['pemanen']) && $data['pemanen']!= ""){
        $where .=" and a.no_npk='".$data['pemanen']."'";
      }

      if(isset($data['afdelling']) && $data['afdelling']  !='' ){
        $where .=" and substring(a.kode_blok from 1 for 2) ='".$data['afdelling']."'";
      }


      //get day
        $date = $data['tahun']."-".$data['bulan']."-01";
        $end = $data['tahun']."-".$data['bulan']."-" . date('t', strtotime($date)); //get end date of month
        while(strtotime($date) <= strtotime($end)) {
          $day_num = date('d', strtotime($date));
          $day_name = date('l', strtotime($date));
          $date = date("Y-m-d", strtotime("+1 day", strtotime($date)));
          $select .="MAX(CASE WHEN to_char(a.tgl_register,'YYYY-MM-DD') ='".$data['tahun']."-".$data['bulan']."-".$day_num."' THEN a.fisik_hasil ELSE round(0,2) END) AS tgl_".$day_num.",";
        }
      // end get day

      $query = $this->db->query(" SELECT a.kode_pt,
                                         Substring(a.kode_blok FROM 1 FOR 2) as afdelling,
                                         a.nama_pekerjaan,  
                                         b.nama, a.no_npk,
                                         ".$select."
                                         a.kode_activity
                                         
                                  FROM   payroll.transaksi_aktifitas_detail a 
                                         LEFT JOIN payroll.master_biodata b 
                                                ON a.kode_pt = b.kode_pt 
                                                   AND a.no_npk = b.no_npk 
                                  WHERE a.kode_activity = '301012601' ".$where."

                                  GROUP  BY a.kode_pt,                                    
                                            Substring(a.kode_blok FROM 1 FOR 2), 
                                            b.nama, 
                                            a.no_npk,
                                            a.nama_pekerjaan,
                                            a.kode_activity
                                  order by Substring(a.kode_blok FROM 1 FOR 2)");
      return $query->result_array();
    }


    public function model_grafik_komparasi($data) {
        $where = '';
        if($data['format_laporan'] == '1') {
            $where .= "AND komparasi.tgl = '".$data['x']."'"; 
        } else {
            $month_number = date("m",strtotime($data['x']));
            $where .= " AND ( date_part('year', komparasi.tgl::date) ='".$data['period_year']."')";
            $where .= " AND ( date_part('month', komparasi.tgl::date) ='".$month_number."')";
        }

        $query = $this->db->query("SELECT komparasi.kode_pt,pt.nama_pt,
                                          komparasi.tgl,
                                          val_potensi,
                                          val_panen,
                                          val_olah_tbs
                                    FROM
                                          vw_grafik_komparasi_by_day komparasi
                                    LEFT JOIN
                                          accounting.tperusahaan pt ON komparasi.kode_pt = pt.kode_pt
                                    WHERE
                                          komparasi.kode_pt = '".$data['kode_pt']."'".$where." 
                                          ORDER BY komparasi.tgl asc");
        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return false;
        }
    }

    public function get_output_pemanen_grafik2($data){
      $where="";
      $select="";


      if (isset($data['pemanen']) && $data['pemanen']!= ""){
        $where .=" and a.no_npk='".$data['pemanen']."'";
      }

      if(isset($data['afdelling']) && $data['afdelling']  !='' ){
        $where .=" and substring(a.kode_blok from 1 for 2) ='".$data['afdelling']."'";
      }


      if (isset($data['pemanen']) && $data['pemanen']!= ""){
        $where .=" and a.no_npk='".$data['pemanen']."'";
      }

      if(isset($data['afdelling']) && $data['afdelling']  !='' ){
        $where .=" and substring(a.kode_blok from 1 for 2) ='".$data['afdelling']."'";
      }

      $inti = (int)$data['kode_pt']-1;
      $plasma = (int)$data['kode_pt']+1;

      $query = $this->db->query("SELECT Round(Sum(fisik_hasil) / b.count_hk) AS nilai_y, 
                                         c.nama       AS nilai_x 
                                  FROM   payroll.transaksi_aktifitas_detail a 
                                         LEFT JOIN (SELECT Count(a.no_npk) AS count_hk, 
                                                           a.no_npk 
                                                    FROM   payroll.transaksi_aktifitas_detail a 
                                                    WHERE  a.kode_activity = '301012601' 
                                                           ".$where."
                                                    GROUP  BY a.no_npk) b 
                                                ON a.no_npk = b.no_npk 
                                          left join payroll.master_biodata c on a.no_npk=c.no_npk and (a.kode_pt = c.kode_pt or c.kode_pt = '".$inti."' or c.kode_pt = '".$plasma."')
                                  WHERE  a.kode_activity = '301012601' 
                                         ".$where."
                                  GROUP  BY c.nama, 
                                            b.count_hk 
                                  ORDER  BY Round(Sum(fisik_hasil) / b.count_hk) desc ");
      if($query->num_rows() >0){
        return $query->result();
      }else{
        return false;
      }
      
    }

  public function model_noreg_list($data){
    $query = $this->db->query("SELECT noreg FROM status_heading where kode_pt='".$data['kode_pt']."' group by noreg ORDER BY noreg
                ");
    return $query->result();
  }

  public function model_ltpp($data) {
        $where = '';
        
        if (isset($data['tahun']) && $data['tahun']!= "") {
            $where .=" and a.tahun='".$data['tahun']."'";
        }

        $query = $this->db->query("SELECT b.regional, b.nama_pt, A .kode_pt, A .is_ho,
                                    SUM (
                                      CASE
                                      WHEN (A .bulan = '1') THEN
                                        1
                                      ELSE
                                        0
                                      END
                                    ) AS januari,
                                    SUM (
                                      CASE
                                      WHEN (A .bulan = '2') THEN
                                        1
                                      ELSE
                                        0
                                      END
                                    ) AS februari,
                                    SUM (
                                      CASE
                                      WHEN (A .bulan = '3') THEN
                                        1
                                      ELSE
                                        0
                                      END
                                    ) AS maret,
                                    SUM (
                                      CASE
                                      WHEN (A .bulan = '4') THEN
                                        1
                                      ELSE
                                        0
                                      END
                                    ) AS april,
                                    SUM (
                                      CASE
                                      WHEN (A .bulan = '5') THEN
                                        1
                                      ELSE
                                        0
                                      END
                                    ) AS mei,
                                    SUM (
                                      CASE
                                      WHEN (A .bulan = '6') THEN
                                        1
                                      ELSE
                                        0
                                      END
                                    ) AS juni,
                                    SUM (
                                      CASE
                                      WHEN (A .bulan = '7') THEN
                                        1
                                      ELSE
                                        0
                                      END
                                    ) AS juli,
                                    SUM (
                                      CASE
                                      WHEN (A .bulan = '8') THEN
                                        1
                                      ELSE
                                        0
                                      END
                                    ) AS agustus,
                                    SUM (
                                      CASE
                                      WHEN (A .bulan = '9') THEN
                                        1
                                      ELSE
                                        0
                                      END
                                    ) AS september,
                                    SUM (
                                      CASE
                                      WHEN (A .bulan = '10') THEN
                                        1
                                      ELSE
                                        0
                                      END
                                    ) AS oktober,
                                    SUM (
                                      CASE
                                      WHEN (A .bulan = '11') THEN
                                        1
                                      ELSE
                                        0
                                      END
                                    ) AS november,
                                    SUM (
                                      CASE
                                      WHEN (A .bulan = '12') THEN
                                        1
                                      ELSE
                                        0
                                      END
                                    ) AS desember,
                                    SUM (
                                      CASE
                                      WHEN (A .bulan = '1') THEN
                                        _day
                                      ELSE
                                        0
                                      END
                                    ) AS jan_day,
                                    SUM (
                                      CASE
                                      WHEN (A .bulan = '2') THEN
                                        _day
                                      ELSE
                                        0
                                      END
                                    ) AS feb_day,
                                    SUM (
                                      CASE
                                      WHEN (A .bulan = '3') THEN
                                        _day
                                      ELSE
                                        0
                                      END
                                    ) AS mar_day,
                                    SUM (
                                      CASE
                                      WHEN (A .bulan = '4') THEN
                                        _day
                                      ELSE
                                        0
                                      END
                                    ) AS apr_day,
                                    SUM (
                                      CASE
                                      WHEN (A .bulan = '5') THEN
                                        _day
                                      ELSE
                                        0
                                      END
                                    ) AS mei_day,
                                    SUM (
                                      CASE
                                      WHEN (A .bulan = '6') THEN
                                        _day
                                      ELSE
                                        0
                                      END
                                    ) AS jun_day,
                                    SUM (
                                      CASE
                                      WHEN (A .bulan = '7') THEN
                                        _day
                                      ELSE
                                        0
                                      END
                                    ) AS jul_day,
                                    SUM (
                                      CASE
                                      WHEN (A .bulan = '8') THEN
                                        _day
                                      ELSE
                                        0
                                      END
                                    ) AS ags_day,
                                    SUM (
                                      CASE
                                      WHEN (A .bulan = '9') THEN
                                        _day
                                      ELSE
                                        0
                                      END
                                    ) AS sep_day,
                                    SUM (
                                      CASE
                                      WHEN (A .bulan = '10') THEN
                                        _day
                                      ELSE
                                        0
                                      END
                                    ) AS okt_day,
                                    SUM (
                                      CASE
                                      WHEN (A .bulan = '11') THEN
                                        _day
                                      ELSE
                                        0
                                      END
                                    ) AS nov_day,
                                    SUM (
                                      CASE
                                      WHEN (A .bulan = '12') THEN
                                        _day
                                      ELSE
                                        0
                                      END
                                    ) AS des_day,
                                    '1' AS _tipe
                                  FROM
                                    inventory.vw_ppb A
                                  LEFT JOIN accounting.tperusahaan b ON A .kode_pt = b.kode_pt
                                  WHERE
                                    A .is_approved = 't'
                                  AND A .is_ho = '1'
                                  ".$where."
                                  GROUP BY
                                    A .kode_pt,
                                    A .is_ho,
                                    b.regional,
                                    b.nama_pt
                                  UNION ALL
                                    (
                                      SELECT
                                        b.regional,
                                        b.nama_pt,
                                        A .kode_pt,
                                        '0' AS is_ho,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '1') THEN
                                            1
                                          ELSE
                                            0
                                          END
                                        ) AS januari,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '2') THEN
                                            1
                                          ELSE
                                            0
                                          END
                                        ) AS februari,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '3') THEN
                                            1
                                          ELSE
                                            0
                                          END
                                        ) AS maret,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '4') THEN
                                            1
                                          ELSE
                                            0
                                          END
                                        ) AS april,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '5') THEN
                                            1
                                          ELSE
                                            0
                                          END
                                        ) AS mei,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '6') THEN
                                            1
                                          ELSE
                                            0
                                          END
                                        ) AS juni,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '7') THEN
                                            1
                                          ELSE
                                            0
                                          END
                                        ) AS juli,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '8') THEN
                                            1
                                          ELSE
                                            0
                                          END
                                        ) AS agustus,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '9') THEN
                                            1
                                          ELSE
                                            0
                                          END
                                        ) AS september,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '10') THEN
                                            1
                                          ELSE
                                            0
                                          END
                                        ) AS oktober,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '11') THEN
                                            1
                                          ELSE
                                            0
                                          END
                                        ) AS november,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '12') THEN
                                            1
                                          ELSE
                                            0
                                          END
                                        ) AS desember,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '1') THEN
                                            _day
                                          ELSE
                                            0
                                          END
                                        ) AS jan_day,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '2') THEN
                                            _day
                                          ELSE
                                            0
                                          END
                                        ) AS feb_day,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '3') THEN
                                            _day
                                          ELSE
                                            0
                                          END
                                        ) AS mar_day,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '4') THEN
                                            _day
                                          ELSE
                                            0
                                          END
                                        ) AS apr_day,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '5') THEN
                                            _day
                                          ELSE
                                            0
                                          END
                                        ) AS mei_day,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '6') THEN
                                            _day
                                          ELSE
                                            0
                                          END
                                        ) AS jun_day,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '7') THEN
                                            _day
                                          ELSE
                                            0
                                          END
                                        ) AS jul_day,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '8') THEN
                                            _day
                                          ELSE
                                            0
                                          END
                                        ) AS ags_day,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '9') THEN
                                            _day
                                          ELSE
                                            0
                                          END
                                        ) AS sep_day,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '10') THEN
                                            _day
                                          ELSE
                                            0
                                          END
                                        ) AS okt_day,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '11') THEN
                                            _day
                                          ELSE
                                            0
                                          END
                                        ) AS nov_day,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '12') THEN
                                            _day
                                          ELSE
                                            0
                                          END
                                        ) AS des_day,
                                        '2' AS _tipe
                                      FROM
                                        inventory.vw_po A
                                      LEFT JOIN accounting.tperusahaan b ON A .kode_pt = b.kode_pt
                                      WHERE
                                        A .is_approved = 't'
                                      AND A .kode_pt != '-'
                                      ".$where."
                                      GROUP BY
                                        A .kode_pt,
                                        b.regional,
                                        b.nama_pt
                                    )
                                  UNION ALL
                                    (
                                      SELECT
                                        b.regional,
                                        b.nama_pt,
                                        A .kode_pt,
                                        '0' AS is_ho,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '1') THEN
                                            1
                                          ELSE
                                            0
                                          END
                                        ) AS januari,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '2') THEN
                                            1
                                          ELSE
                                            0
                                          END
                                        ) AS februari,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '3') THEN
                                            1
                                          ELSE
                                            0
                                          END
                                        ) AS maret,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '4') THEN
                                            1
                                          ELSE
                                            0
                                          END
                                        ) AS april,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '5') THEN
                                            1
                                          ELSE
                                            0
                                          END
                                        ) AS mei,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '6') THEN
                                            1
                                          ELSE
                                            0
                                          END
                                        ) AS juni,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '7') THEN
                                            1
                                          ELSE
                                            0
                                          END
                                        ) AS juli,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '8') THEN
                                            1
                                          ELSE
                                            0
                                          END
                                        ) AS agustus,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '9') THEN
                                            1
                                          ELSE
                                            0
                                          END
                                        ) AS september,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '10') THEN
                                            1
                                          ELSE
                                            0
                                          END
                                        ) AS oktober,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '11') THEN
                                            1
                                          ELSE
                                            0
                                          END
                                        ) AS november,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '12') THEN
                                            1
                                          ELSE
                                            0
                                          END
                                        ) AS desember,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '1') THEN
                                            _day
                                          ELSE
                                            0
                                          END
                                        ) AS jan_day,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '2') THEN
                                            _day
                                          ELSE
                                            0
                                          END
                                        ) AS feb_day,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '3') THEN
                                            _day
                                          ELSE
                                            0
                                          END
                                        ) AS mar_day,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '4') THEN
                                            _day
                                          ELSE
                                            0
                                          END
                                        ) AS apr_day,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '5') THEN
                                            _day
                                          ELSE
                                            0
                                          END
                                        ) AS mei_day,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '6') THEN
                                            _day
                                          ELSE
                                            0
                                          END
                                        ) AS jun_day,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '7') THEN
                                            _day
                                          ELSE
                                            0
                                          END
                                        ) AS jul_day,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '8') THEN
                                            _day
                                          ELSE
                                            0
                                          END
                                        ) AS ags_day,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '9') THEN
                                            _day
                                          ELSE
                                            0
                                          END
                                        ) AS sep_day,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '10') THEN
                                            _day
                                          ELSE
                                            0
                                          END
                                        ) AS okt_day,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '11') THEN
                                            _day
                                          ELSE
                                            0
                                          END
                                        ) AS nov_day,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '12') THEN
                                            _day
                                          ELSE
                                            0
                                          END
                                        ) AS des_day,
                                        '3' AS _tipe
                                      FROM
                                        inventory.vw_ttg A
                                      LEFT JOIN accounting.tperusahaan b ON A .kode_pt = b.kode_pt
                                      WHERE
                                        A .is_approved = 't'
                                      ".$where."
                                      GROUP BY
                                        A .kode_pt,
                                        b.regional,
                                        b.nama_pt
                                    )
                                  UNION ALL
                                    (
                                      SELECT
                                        b.regional,
                                        b.nama_pt,
                                        A .kode_pt,
                                        '0' as is_ho,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '1') THEN
                                            1
                                          ELSE
                                            0
                                          END
                                        ) AS januari,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '2') THEN
                                            1
                                          ELSE
                                            0
                                          END
                                        ) AS februari,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '3') THEN
                                            1
                                          ELSE
                                            0
                                          END
                                        ) AS maret,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '4') THEN
                                            1
                                          ELSE
                                            0
                                          END
                                        ) AS april,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '5') THEN
                                            1
                                          ELSE
                                            0
                                          END
                                        ) AS mei,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '6') THEN
                                            1
                                          ELSE
                                            0
                                          END
                                        ) AS juni,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '7') THEN
                                            1
                                          ELSE
                                            0
                                          END
                                        ) AS juli,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '8') THEN
                                            1
                                          ELSE
                                            0
                                          END
                                        ) AS agustus,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '9') THEN
                                            1
                                          ELSE
                                            0
                                          END
                                        ) AS september,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '10') THEN
                                            1
                                          ELSE
                                            0
                                          END
                                        ) AS oktober,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '11') THEN
                                            1
                                          ELSE
                                            0
                                          END
                                        ) AS november,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '12') THEN
                                            1
                                          ELSE
                                            0
                                          END
                                        ) AS desember,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '1') THEN
                                            _day
                                          ELSE
                                            0
                                          END
                                        ) AS jan_day,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '2') THEN
                                            _day
                                          ELSE
                                            0
                                          END
                                        ) AS feb_day,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '3') THEN
                                            _day
                                          ELSE
                                            0
                                          END
                                        ) AS mar_day,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '4') THEN
                                            _day
                                          ELSE
                                            0
                                          END
                                        ) AS apr_day,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '5') THEN
                                            _day
                                          ELSE
                                            0
                                          END
                                        ) AS mei_day,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '6') THEN
                                            _day
                                          ELSE
                                            0
                                          END
                                        ) AS jun_day,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '7') THEN
                                            _day
                                          ELSE
                                            0
                                          END
                                        ) AS jul_day,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '8') THEN
                                            _day
                                          ELSE
                                            0
                                          END
                                        ) AS ags_day,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '9') THEN
                                            _day
                                          ELSE
                                            0
                                          END
                                        ) AS sep_day,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '10') THEN
                                            _day
                                          ELSE
                                            0
                                          END
                                        ) AS okt_day,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '11') THEN
                                            _day
                                          ELSE
                                            0
                                          END
                                        ) AS nov_day,
                                        SUM (
                                          CASE
                                          WHEN (A .bulan = '12') THEN
                                            _day
                                          ELSE
                                            0
                                          END
                                        ) AS des_day,
                                        '4' as _tipe
                                      FROM
                                        inventory.vw_bayar A
                                      LEFT JOIN accounting.tperusahaan b ON A .kode_pt = b.kode_pt
                                      WHERE 1=1
                                      ".$where."
                                      GROUP BY
                                        A .kode_pt,
                                        b.regional,
                                        b.nama_pt
                                    )
                                  ORDER BY
                                    kode_pt,
                                    _tipe");
        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return false;
        }
    }

    public function model_po_value($data) {
        $where = '';
        
        if (isset($data['tahun']) && $data['tahun']!= "") {
            $where .=" and tahun='".$data['tahun']."'";
        }

        $query = $this->db->query("SELECT
                                        kode_pt,
                                        nama_pt,
                                        is_ho,
                                        regional,
                                        sum(case when (bulan = '1') then 
                                            total_harga
                                        else
                                          0
                                        end) as januari,
                                        sum(case when (bulan = '2') then 
                                            total_harga
                                        else
                                          0
                                        end) as februari,
                                        sum(case when (bulan = '3') then 
                                            total_harga
                                        else
                                          0
                                        end) as maret,
                                        sum(case when (bulan = '4') then 
                                            total_harga
                                        else
                                          0
                                        end) as april,
                                        sum(case when (bulan = '5') then 
                                            total_harga
                                        else
                                          0
                                        end) as mei,
                                        sum(case when (bulan = '6') then 
                                            total_harga
                                        else
                                          0
                                        end) as juni,
                                        sum(case when (bulan = '7') then 
                                            total_harga
                                        else
                                          0
                                        end) as juli,
                                        sum(case when (bulan = '8') then 
                                            total_harga
                                        else
                                          0
                                        end) as agustus,
                                        sum(case when (bulan = '9') then 
                                            total_harga
                                        else
                                          0
                                        end) as september,
                                        sum(case when (bulan = '10') then 
                                            total_harga
                                        else
                                          0
                                        end) as oktober,
                                        sum(case when (bulan = '11') then 
                                            total_harga
                                        else
                                          0
                                        end) as november,
                                        sum(case when (bulan = '12') then 
                                            total_harga
                                        else
                                          0
                                        end) as desember
                                      FROM
                                        inventory.vw_count_po
                                      WHERE
                                        1=1 ".$where."
                                      GROUP BY
                                        kode_pt,
                                        nama_pt,
                                        is_ho,
                                        regional
                                      ORDER BY
                                        regional,
                                        kode_pt,
                                        is_ho");

        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return false;
        }
    }

    public function model_ptpi($data) {
        $where = '';
        
        if (isset($data['tahun']) && $data['tahun']!= "") {
            $where .=" and tahun='".$data['tahun']."'";
        }

        $query = $this->db->query("SELECT regional,kode_pt,dept,
                                        sum(case when (bulan = '1') then 
                                            1
                                        else
                                          0
                                        end) as januari,
                                        sum(case when (bulan = '2') then 
                                            1
                                        else
                                          0
                                        end) as februari,
                                        sum(case when (bulan = '3') then 
                                            1
                                        else
                                          0
                                        end) as maret,
                                        sum(case when (bulan = '4') then 
                                            1
                                        else
                                          0
                                        end) as april,
                                        sum(case when (bulan = '5') then 
                                            1
                                        else
                                          0
                                        end) as mei,
                                        sum(case when (bulan = '6') then 
                                            1
                                        else
                                          0
                                        end) as juni,
                                        sum(case when (bulan = '7') then 
                                            1
                                        else
                                          0
                                        end) as juli,
                                        sum(case when (bulan = '8') then 
                                            1
                                        else
                                          0
                                        end) as agustus,
                                        sum(case when (bulan = '9') then 
                                            1
                                        else
                                          0
                                        end) as september,
                                        sum(case when (bulan = '10') then 
                                            1
                                        else
                                          0
                                        end) as oktober,
                                        sum(case when (bulan = '11') then 
                                            1
                                        else
                                          0
                                        end) as november,
                                        sum(case when (bulan = '12') then 
                                            1
                                        else
                                          0
                                        end) as desember from inventory.vw_count_po

                                where 1=1 ".$where." group by kode_pt,dept,regional order by regional,kode_pt,dept");

        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return false;
        }
    }

    public function model_pvpi($data) {
        $where = '';
        
        if (isset($data['tahun']) && $data['tahun']!= "") {
            $where .=" and tahun='".$data['tahun']."'";
        }

        $query = $this->db->query("SELECT regional,kode_pt,dept,
                                        sum(case when (bulan = '1') then 
                                            total_harga
                                        else
                                          0
                                        end) as januari,
                                        sum(case when (bulan = '2') then 
                                            total_harga
                                        else
                                          0
                                        end) as februari,
                                        sum(case when (bulan = '3') then 
                                            total_harga
                                        else
                                          0
                                        end) as maret,
                                        sum(case when (bulan = '4') then 
                                            total_harga
                                        else
                                          0
                                        end) as april,
                                        sum(case when (bulan = '5') then 
                                            total_harga
                                        else
                                          0
                                        end) as mei,
                                        sum(case when (bulan = '6') then 
                                            total_harga
                                        else
                                          0
                                        end) as juni,
                                        sum(case when (bulan = '7') then 
                                            total_harga
                                        else
                                          0
                                        end) as juli,
                                        sum(case when (bulan = '8') then 
                                            total_harga
                                        else
                                          0
                                        end) as agustus,
                                        sum(case when (bulan = '9') then 
                                            total_harga
                                        else
                                          0
                                        end) as september,
                                        sum(case when (bulan = '10') then 
                                            total_harga
                                        else
                                          0
                                        end) as oktober,
                                        sum(case when (bulan = '11') then 
                                            total_harga
                                        else
                                          0
                                        end) as november,
                                        sum(case when (bulan = '12') then 
                                            total_harga
                                        else
                                          0
                                        end) as desember from inventory.vw_count_po

                                where 1=1 ".$where." group by kode_pt,dept,regional order by regional,kode_pt,dept");

        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return false;
        }
    }

    public function model_ttpv($data) {
        $where = '';
        
        if (isset($data['tahun']) && $data['tahun']!= "") {
            $where .=" and tahun='".$data['tahun']."'";
        }

        $query = $this->db->query("SELECT regional,kode_pt,kode_suplier,nama_suplier,SUM(total_harga) AS total_harga
                                    FROM
                                      inventory.vw_count_po
                                      where 1=1 ".$where." group by regional,kode_pt,kode_suplier,nama_suplier 
                                      order by regional asc,kode_pt asc,total_harga desc");

        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return false;
        }
    }

    public function rekap_harian_kerja($data){
        $where = '';
        
        if (isset($data['kode_pt']) && $data['kode_pt']!= "") {
            $where .=" and kode_pt='".$data['kode_pt']."'";
        }

        if (isset($data['kode_blok']) && $data['kode_blok']!= "") {
            $where .=" and kode_blok='".$data['kode_blok']."'";
        }

        if (isset($data['kode_activity']) && $data['kode_activity']!= "") {
            $where .=" and kode_activity='".$data['kode_activity']."'";
        }

        if (isset($data['periode_awal']) && $data['periode_awal']!= "") {
            $where .=" and (tanggal between '".$data['periode_awal']."' and '".$data['periode_akhir']."')";
        }

        $query = $this->db->query("select no_transaksi,jenis_pekerjaan,to_char(tanggal,'DD/MM/YYYY') as tanggal,kode_blok,sum(hk) as hk,sum(fisik_hasil) as fisik_hasil,satuan,kode_activity from vw_tahk_detail where 1=1 ".$where."
                                    group by no_transaksi,jenis_pekerjaan,tanggal,kode_blok,satuan,kode_activity order by tanggal");

          //echo $this->db->last_query();
          if ($query->num_rows() > 0) {
            return $query->result();
          } else {
            return false;
          } 
    }

    public function rekap_pemakaian_barang_harian($data){
        $where = '';
        
        if (isset($data['kode_pt']) && $data['kode_pt']!= "") {
            $where .=" and kode_pt='".$data['kode_pt']."'";
        }

        if (isset($data['periode_awal']) && $data['periode_awal']!= "") {
            $where .=" and (tanggal between '".$data['periode_awal']."' and '".$data['periode_akhir']."')";
        }

        if (isset($data['kode_activity']) && $data['kode_activity']!= "") {
            $where .=" and kode_activity='".$data['kode_activity']."'";
        }

        if (isset($data['kode_blok']) && $data['kode_blok']!= "") {
            $where .=" and kode_blok='".$data['kode_blok']."'";
        }

        if (isset($data['kode_barcode']) && $data['kode_barcode']!= "") {
            $where .=" and kode_barcode='".$data['kode_barcode']."'";
        }



        $query = $this->db->query("select no_transaksi,jenis_pekerjaan,to_char(tanggal,'DD/MM/YYYY') as tanggal,kode_blok,sum(qty_barang) as qty_barang, satuan_barang,nama_barang,kode_barcode,kode_activity,no_skb
                                    from vw_tahk_detail where 1=1 ".$where."
                                    group by no_transaksi,jenis_pekerjaan,tanggal,kode_blok,satuan_barang,nama_barang,kode_barcode,kode_activity,no_skb order by tanggal");

          //echo $this->db->last_query();
          if ($query->num_rows() > 0) {
            return $query->result();
          } else {
            return false;
          } 
    }

     public function rekap_harian_panen($data){
        $where = '';
        
        if (isset($data['kode_pt']) && $data['kode_pt']!= "") {
            $where .=" and kode_pt='".$data['kode_pt']."'";
        }

        if (isset($data['periode_awal']) && $data['periode_awal']!= "") {
            $where .=" and (tanggal between '".$data['periode_awal']."' and '".$data['periode_akhir']."')";
        }

        if (isset($data['kode_blok']) && $data['kode_blok']!= "") {
            $where .=" and kode_blok='".$data['kode_blok']."'";
        }

        $query = $this->db->query("select no_transaksi,kode_activity,to_char(tanggal,'DD/MM/YYYY') as tanggal,kode_blok,sum(fisik_hasil) as fisik_hasil,satuan,nama_mandor,nama_anggota from vw_tahk_detail 
                                    where (kode_activity ='301012601' or kode_activity='301012701') ".$where."
                                    group by no_transaksi,kode_activity,nama_mandor,nama_anggota,tanggal,kode_blok,satuan order by tanggal");

          //echo $this->db->last_query();
          if ($query->num_rows() > 0) {
            return $query->result();
          } else {
            return false;
          } 
    }


     public function rekap_spb($data){
        $where = '';
        
        if (isset($data['kode_pt']) && $data['kode_pt']!= "") {
            $where .=" and b.kode_pt='".$data['kode_pt']."'";
        }

        if (isset($data['periode_awal']) && $data['periode_awal']!= "") {
            $where .=" and (b.tgl_sj between '".$data['periode_awal']."' and '".$data['periode_akhir']."')";
        }

        if (isset($data['kode_blok']) && $data['kode_blok']!= "") {
            $where .=" and lokasi='".$data['kode_blok']."'";
        }

        $query = $this->db->query("select b.kode_pt,a.no_sj,to_char(b.tgl_sj,'DD/MM/YYYY') as tgl_sj,b.no_mobil,a.lokasi,jumlah,berat,brondolan,
                                    case when b.jenis_transport ='1' THEN
                                      c.nama
                                    when b.jenis_transport='2' THEN
                                      d.nama_transportir
                                    ELSE
                                     b.npk_supir
                                    end
                                    as nama_supir,a.keterangan from sales.transaksi_sj_detail a 
                                    left join sales.transaksi_sj_heading b on  a.no_sj=b.no_sj  
                                    left join payroll.master_biodata c on b.npk_supir=c.no_npk
                                    left join sales.master_transportir d on b.kode_pt=d.kode_pt and b.npk_supir=d.kode_transportir
                                    where a.jenis_barang='1' and b.kode_pt is not null ".$where." order by b.tgl_sj desc 

                                    ");

          //echo $this->db->last_query();
          if ($query->num_rows() > 0) {
            return $query->result();
          } else {
            return false;
          } 
    }

}

?>