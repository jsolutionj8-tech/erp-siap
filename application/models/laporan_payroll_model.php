<?php

Class Laporan_payroll_model extends CI_Model {

    public function prosesGajiCetakBulanan($no_ba){
      $no_ba = str_replace('_','/',$no_ba);
        $query = $this->db->query("select a.no_npk,b.nama,sum(a.gaji_pokok) as gaji_pokok,
          sum((coalesce(a.t_transport,0) + coalesce(a.t_jabatan,0) + coalesce(a.t_makan,0) + coalesce(a.T_JKK_PRS,0) + coalesce(a.T_JKM_PRS,0) + coalesce(a.T_JHT_PRS,0) + coalesce(a.T_JKS_PRS,0)
           + coalesce(a.T_JP_PRS,0) + coalesce(a.t_lain,0))) as tunjangan,
           sum(
              ( coalesce(a.T_JKK_PRS,0) + coalesce(a.T_JKM_PRS,0) + coalesce(a.T_JHT_PRS,0) + coalesce(a.T_JKS_PRS,0)   +
                coalesce(a.p_pinjaman,0) + coalesce(a.p_sp,0) + coalesce(a.p_kop,0) + coalesce(a.p_makan,0) + 
                coalesce(a.p_lain,0) + coalesce(a.T_JP_PRS,0) )) as potongan ,
                  sum(coalesce(a.lembur)) as lembur,a.hk,
                                  sum(coalesce(a.P_JP_KRY,0) + coalesce(a.P_JKS_KRY,0) + coalesce(a.P_JHT_KRY,0)) as bpjs,
                                  sum(coalesce(a.premi,0)) as premi,sum(coalesce(a.puding,0)) as puding ,sum(coalesce(a.lembur,0)) as lembur,sum(coalesce(a.t_makan,0)) as t_makan,
                                  sum(coalesce(a.t_jabatan,0)) as t_jabatan,sum(coalesce(a.t_transport,0)) as t_transport ,
                                  e.nama as nama_npk1,f.nama as nama_npk2,g.nama as nama_npk3,h.nama as nama_npk4,q.nama as nama_npk5,
                                  i.nama_organisasi as jabatan1,j.nama_organisasi as jabatan2,k.nama_organisasi as jabatan3,l.nama_organisasi as jabatan4,r.nama_organisasi as jabatan5,
                                  m.id_approval as id_approval1,n.id_approval as id_approval2,o.id_approval as id_approval3,p.id_approval as id_approval4,s.id_approval as id_approval5,
                                  to_char(m.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(n.tgl_approval,'DD/MM/YYYY') as tgl_approval2,to_char(o.tgl_approval,'DD/MM/YYYY') as tgl_approval3,
                                  to_char(p.tgl_approval,'DD/MM/YYYY') as tgl_approval4,to_char(s.tgl_approval,'DD/MM/YYYY') as tgl_approval5,coalesce(a.uang_cuti,0) as uang_cuti, coalesce(a.uang_pisah,0) as uang_pisah
          from payroll.gaji_detail_bulanan a left join payroll.master_biodata b on 
          a.no_npk=b.no_npk 
          left join payroll.gaji_heading c on a.no_ba=c.no_ba 

                                  left join payroll.master_biodata e on  c.kode_npk1=e.no_npk
                                  left join payroll.master_biodata f on  c.kode_npk2=f.no_npk
                                  left join payroll.master_biodata g on  c.kode_npk3=g.no_npk
                                  left join payroll.master_biodata h on  c.kode_npk4=h.no_npk
                                  left join payroll.master_biodata q on  c.kode_npk5=q.no_npk

                                  left join payroll.master_kelompok_organisasi i on e.bagian=i.kode_organisasi and i.kelompok_organisasi='6'
                                  left join payroll.master_kelompok_organisasi j on f.bagian=j.kode_organisasi and j.kelompok_organisasi='6'
                                  left join payroll.master_kelompok_organisasi k on g.bagian=k.kode_organisasi and k.kelompok_organisasi='6'
                                  left join payroll.master_kelompok_organisasi l on h.bagian=l.kode_organisasi and l.kelompok_organisasi='6'
                                  left join payroll.master_kelompok_organisasi r on q.bagian=r.kode_organisasi and r.kelompok_organisasi='6'

                                  left join approval m on m.no_transaksi=a.no_ba and m.no_npk=c.kode_npk1
                                  left join approval n on n.no_transaksi=a.no_ba and n.no_npk=c.kode_npk2
                                  left join approval o on o.no_transaksi=a.no_ba and o.no_npk=c.kode_npk3
                                  left join approval p on p.no_transaksi=a.no_ba and p.no_npk=c.kode_npk4
                                  left join approval s on s.no_transaksi=a.no_ba and s.no_npk=c.kode_npk5

                                  where a.no_ba='".$no_ba."' group by a.no_npk,b.nama,a.hk , e.nama,
                                  f.nama,
                                  g.nama,
                                  h.nama,q.nama,i.nama_organisasi,
                                  j.nama_organisasi,
                                  k.nama_organisasi,
                                  l.nama_organisasi,r.nama_organisasi,m.id_approval,n.id_approval,o.id_approval,p.id_approval,s.id_approval,m.tgl_approval,n.tgl_approval,o.tgl_approval,
                                  p.tgl_approval,s.tgl_approval,a.uang_cuti,a.uang_pisah order by b.nama "); 
          return $query->result() ;  
    }


    public function firstlevelGaji($no_ba){
        $no_ba = str_replace('_','/',$no_ba);
        $query = $this->db->query("select substring(a.kode_blok,1,2) as kode_blok,a.kode_activity,a.nama_pekerjaan, sum(a.hk) as hk,sum(a.nilai_hk) as nilai_hk,
                                  sum(a.fisik_hasil) as fisik_hasil,sum(a.pinalti) as pinalti,
                                  sum(a.premi) as premi,sum(a.puding) as puding ,sum(a.lembur) as lembur,sum(a.t_makan) as t_makan,sum(a.t_jabatan) as t_jabatan,sum(a.t_transport) as t_transport ,
                                  e.nama as nama_npk1,f.nama as nama_npk2,g.nama as nama_npk3,h.nama as nama_npk4,x.nama as nama_npk5,
                                  i.nama_organisasi as jabatan1,j.nama_organisasi as jabatan2,k.nama_organisasi as jabatan3,l.nama_organisasi as jabatan4,y.nama_organisasi as jabatan5,
                                  m.id_approval as id_approval1,n.id_approval as id_approval2,o.id_approval as id_approval3,p.id_approval as id_approval4,z.id_approval as id_approval5,
                                  to_char(m.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(n.tgl_approval,'DD/MM/YYYY') as tgl_approval2,to_char(o.tgl_approval,'DD/MM/YYYY') as tgl_approval3,
                                  to_char(p.tgl_approval,'DD/MM/YYYY') as tgl_approval4,to_char(z.tgl_approval,'DD/MM/YYYY') as tgl_approval5,to_char(b.periode_awal,'DD/MM/YYYY') as periode_awal,to_char(b.periode_akhir,'DD/MM/YYYY') as periode_akhir
                                  from payroll.gaji_detail a 
                                  left join payroll.gaji_heading b on a.no_ba=b.no_ba 

                                  left join payroll.master_biodata e on  b.kode_npk1=e.no_npk
                                  left join payroll.master_biodata f on  b.kode_npk2=f.no_npk
                                  left join payroll.master_biodata g on  b.kode_npk3=g.no_npk
                                  left join payroll.master_biodata h on  b.kode_npk4=h.no_npk
                                  left join payroll.master_biodata x on  b.kode_npk5=x.no_npk

                                  left join payroll.master_kelompok_organisasi i on e.bagian=i.kode_organisasi and i.kelompok_organisasi='6'
                                  left join payroll.master_kelompok_organisasi j on f.bagian=j.kode_organisasi and j.kelompok_organisasi='6'
                                  left join payroll.master_kelompok_organisasi k on g.bagian=k.kode_organisasi and k.kelompok_organisasi='6'
                                  left join payroll.master_kelompok_organisasi l on h.bagian=l.kode_organisasi and l.kelompok_organisasi='6'
                                  left join payroll.master_kelompok_organisasi y on x.bagian=y.kode_organisasi and y.kelompok_organisasi='6'

                                  left join approval m on m.no_transaksi=a.no_ba and m.no_npk=b.kode_npk1
                                  left join approval n on n.no_transaksi=a.no_ba and n.no_npk=b.kode_npk2
                                  left join approval o on o.no_transaksi=a.no_ba and o.no_npk=b.kode_npk3
                                  left join approval p on p.no_transaksi=a.no_ba and p.no_npk=b.kode_npk4
                                  left join approval z on z.no_transaksi=a.no_ba and z.no_npk=b.kode_npk5

                                  where a.no_ba='".$no_ba."' 
                                  group by a.kode_activity,a.nama_pekerjaan,substring(a.kode_blok,1,2),
                                  e.nama,
                                  f.nama,
                                  g.nama,
                                  h.nama,
                                  x.nama,
                                  i.nama_organisasi,
                                  j.nama_organisasi,
                                  k.nama_organisasi,
                                  l.nama_organisasi,
                                  y.nama_organisasi,
                                  m.id_approval,n.id_approval,o.id_approval,p.id_approval,z.id_approval,
                                  m.tgl_approval,n.tgl_approval,o.tgl_approval,p.tgl_approval,z.tgl_approval,
                                  b.periode_awal,b.periode_akhir order by a.kode_activity");
        return $query->result() ;  
    }

    public function secondlevelGaji($no_ba){
      $no_ba = str_replace('_','/',$no_ba);
      $query = $this->db->query("select kode_activity,
                                  nama_pekerjaan,kode_blok,substring(kode_blok,1,2) as lokasi, sum(hk) as hk,sum(nilai_hk) as nilai_hk,
                                  sum(fisik_hasil) as fisik_hasil,satuan as satuan,sum(t_jabatan) as t_jabatan,sum(t_transport) as t_transport,
                                  sum(premi) as premi,sum(puding) as puding ,sum(lembur) as lembur,sum(t_makan) as t_makan,sum(pinalti) as pinalti
                                  from payroll.gaji_detail  where no_ba='".$no_ba."' group by kode_activity,
                                  nama_pekerjaan,kode_blok,satuan,substring(kode_blok,1,2) order by kode_activity,
                                  substring(kode_blok,1,2)
                                  ");
      return $query->result() ; 
    }

    public function secondlevelGaji2($no_ba){
      $no_ba = str_replace('_','/',$no_ba);
      $query = $this->db->query("select a.kode_activity,substring(a.kode_blok,1,2) as lokasi,
                                a.nama_pekerjaan,a.kode_blok,
                                sum(a.hk) as hk,sum(a.fisik_hasil) as fisik_hasil,
                                sum(b.hk) as hk_lalu,sum(b.fisik_hasil) as fisik_hasil_lalu,
                                sum(c.hk) as hk_akumulasi,sum(c.fisik_hasil) as fisik_hasil_akumulasi,
                                a.satuan,

                                sum(b.nilai_hk + b.puding + b.lembur + b.t_makan + b.premi + b.t_jabatan + b.t_transport - b.pinalti) as ammount_lalu,
                                sum(a.nilai_hk + a.puding + a.lembur + a.t_makan + a.premi + a.t_jabatan + a.t_transport - a.pinalti) as ammount,
                                sum(c.nilai_hk + c.puding + c.lembur + c.t_makan + c.premi + c.t_jabatan + c.t_transport - c.pinalti) as ammount_akumulasi
                                ,a.nilai_hk
                                from payroll.gaji_detail a 
                                left join payroll.gaji_detail_sebelumnya b on 
                                (a.no_ba=b.no_ba and a.kode_activity=b.kode_activity and a.kode_blok=b.kode_blok and a.satuan=b.satuan and a.tm=b.tm and a.nama_pekerjaan=b.nama_pekerjaan and a.kode_pt=b.kode_pt and a.kode_dept=b.kode_dept)
                                left join payroll.gaji_detail_akumulasi c on 
                                (a.no_ba=c.no_ba and a.kode_activity=c.kode_activity and a.kode_blok=c.kode_blok and a.satuan=c.satuan and a.tm=c.tm and a.nama_pekerjaan=c.nama_pekerjaan and a.kode_pt=c.kode_pt and a.kode_dept=c.kode_dept)
                                where a.no_ba='".$no_ba."' 
                                group by a.kode_activity,
                                a.nama_pekerjaan,a.kode_blok,a.satuan,a.nilai_hk,substring(a.kode_blok,1,2) order by a.kode_activity");
      return $query->result() ; 
    }

    public function firstlevelgaji2($no_ba){
      $no_ba = str_replace('_','/',$no_ba);
      $query = $this->db->query("select a.kode_activity ,substring(a.kode_blok,1,2) as kode_blok,a.nama_pekerjaan, sum(a.hk) as hk,
                                  sum(a.fisik_hasil) as fisik_hasil, sum(b.hk) as hk_lalu,sum(b.fisik_hasil) as fisik_hasil_lalu,
                                  sum(c.hk) as hk_akumulasi,sum(c.fisik_hasil) as fisik_hasil_akumulasi, sum(b.nilai_hk + b.puding + b.lembur + b.t_makan + b.premi + b.t_jabatan + b.t_transport - b.pinalti) as ammount_lalu,
                                  sum(a.nilai_hk + a.puding + a.lembur + a.t_makan + a.premi  + a.t_jabatan + a.t_transport - a.pinalti) as ammount,
                                  sum(c.nilai_hk + c.puding + c.lembur + c.t_makan + c.premi + c.t_jabatan + c.t_transport - c.pinalti) as ammount_akumulasi,sum(a.pinalti) as pinalti,
                                  e.nama as nama_npk1,f.nama as nama_npk2,g.nama as nama_npk3,h.nama as nama_npk4,x.nama as nama_npk5,
                                  i.nama_organisasi as jabatan1,j.nama_organisasi as jabatan2,k.nama_organisasi as jabatan3,l.nama_organisasi as jabatan4,y.nama_organisasi as jabatan5,
                                  m.id_approval as id_approval1,n.id_approval as id_approval2,o.id_approval as id_approval3,p.id_approval as id_approval4,z.id_approval as id_approval5,
                                  to_char(m.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(n.tgl_approval,'DD/MM/YYYY') as tgl_approval2,to_char(o.tgl_approval,'DD/MM/YYYY') as tgl_approval3,
                                  to_char(p.tgl_approval,'DD/MM/YYYY') as tgl_approval4, to_char(z.tgl_approval,'DD/MM/YYYY') as tgl_approval5,
                                  to_char(d.periode_awal,'DD/MM/YYYY') as periode_awal,to_char(d.periode_akhir,'DD/MM/YYYY') as periode_akhir
                                  from payroll.gaji_detail a 
                                  left join payroll.gaji_detail_sebelumnya b on (a.no_ba=b.no_ba and a.tm=b.tm and a.kode_activity=b.kode_activity and a.kode_blok=b.kode_blok and a.satuan=b.satuan and a.nama_pekerjaan=b.nama_pekerjaan and a.kode_pt=b.kode_pt and a.kode_dept=b.kode_dept) 
                                  left join payroll.gaji_detail_akumulasi c on (a.no_ba=c.no_ba and a.tm=c.tm and a.kode_activity=c.kode_activity and a.kode_blok=c.kode_blok and a.satuan=c.satuan and a.nama_pekerjaan=c.nama_pekerjaan and a.kode_pt=c.kode_pt and a.kode_dept = c.kode_dept) 
                                  left join payroll.gaji_heading d on a.no_ba=d.no_ba 
                                  left join payroll.master_biodata e on   d.kode_npk1=e.no_npk
                                  left join payroll.master_biodata f on  d.kode_npk2=f.no_npk
                                  left join payroll.master_biodata g on  d.kode_npk3=g.no_npk
                                  left join payroll.master_biodata h on  d.kode_npk4=h.no_npk
                                  left join payroll.master_biodata x on  d.kode_npk5=x.no_npk

                                  left join payroll.master_kelompok_organisasi i on e.bagian=i.kode_organisasi and i.kelompok_organisasi='6'
                                  left join payroll.master_kelompok_organisasi j on f.bagian=j.kode_organisasi and j.kelompok_organisasi='6'
                                  left join payroll.master_kelompok_organisasi k on g.bagian=k.kode_organisasi and k.kelompok_organisasi='6'
                                  left join payroll.master_kelompok_organisasi l on h.bagian=l.kode_organisasi and l.kelompok_organisasi='6'
                                  left join payroll.master_kelompok_organisasi y on x.bagian=y.kode_organisasi and y.kelompok_organisasi='6'


                                  left join approval m on m.no_transaksi=a.no_ba and m.no_npk=d.kode_npk1
                                  left join approval n on n.no_transaksi=a.no_ba and n.no_npk=d.kode_npk2
                                  left join approval o on o.no_transaksi=a.no_ba and o.no_npk=d.kode_npk3
                                  left join approval p on p.no_transaksi=a.no_ba and p.no_npk=d.kode_npk4
                                  left join approval z on z.no_transaksi=a.no_ba and z.no_npk=d.kode_npk5

                                  where a.no_ba='".$no_ba."'
                                  group by a.kode_activity, a.nama_pekerjaan,substring(a.kode_blok,1,2),e.nama,
                                  f.nama,
                                  g.nama,
                                  h.nama,
                                  x.nama,
                                  i.nama_organisasi,
                                  j.nama_organisasi,
                                  k.nama_organisasi,
                                  l.nama_organisasi,
                                  y.nama_organisasi,
                                  m.id_approval,n.id_approval,o.id_approval,p.id_approval,z.id_approval,
                                  m.tgl_approval,n.tgl_approval,o.tgl_approval,p.tgl_approval,z.tgl_approval,d.periode_awal,d.periode_akhir order by a.kode_activity");
      return $query->result() ; 
    }

    public function firstLevelBio($data){
      $where = "";
      $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
      if ($data['site'] != ""){
        if(strlen($where) > 0){
          $where .= " and ";
        }else{
          $where .= " where ";
        }
          $where .=" kode_pt = '".$data['site']."'";
      } else {
        if(strlen($where) > 0){
          $where .= " and ";
        }else{
          $where .= " where ";
        }
        $where .= " kode_pt in (".$arrayTxt.")";
      }

      if ($data['lokasi'] != ""){
        if(strlen($where) > 0){
          $where .= " and ";
        }else{
          $where .= " where ";
        }
          $where .="lokasi = '".$data['lokasi']."'";
      }
      if ( $data['departemen'] != ""){
        if(strlen($where) > 0){
          $where .= " and ";
        }else{
          $where .= " where ";
        }
          $where .="dept = '".$data['departemen']."'";
      }
      if ($data['npk']!= ""){
        if(strlen($where) > 0){
          $where .= " and ";
        }else{
          $where .= " where ";
        }
          $where .="no_npk = '".$data['npk']."'";
      }
      if ($data['npk_mandor'] != ""){
         if(strlen($where) > 0){
            $where .= " and ";
          }else{
          $where .= " where ";
        }
            $where .="npk_mandor = '".$data['npk_mandor']."'";
      }    
      if ($data['status_aktif'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
          $where .= " where ";
          }
          if ($data['status_aktif']  == '1'){
              $where .="tgl_keluar is null";
          }else{
              $where .="tgl_keluar is not null";
          }
      }
      if ($data['nama'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
          $where .= " where ";
          }
            $where .="nama = '".$data['nama']."'";
          
      }
      if ($data['no_ktp'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="no_ktp = '".$data['no_ktp']."'";
          
      }
      if ($data['status'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="status_gaji = '".$data['status']."'";
          
      }
      if ($data['jk'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="jenis_kelamin = '".$data['jk']."'";
          
      }
      if ($data['bag'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="bagian = '".$data['bag']."'";
          
      }
      if ($data['tpt_lahir'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="tempat_lahir = '".$data['tpt_lahir']."'";
          
      }
      if ($data['status_karyawan'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="status_karyawan = '".$data['status_karyawan']."'";
          
      }
      if ($data['telpon'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="telpon = '".$data['telpon']."' or hp ='".$data['telpon']."'";
          
      }
      if ($data['status_foto'] != ""){
        if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
          if ($data['status_foto']  == '1'){
              $where .="foto is not null";
          }else{
              $where .="foto is null";
          }
      }
      if ($data['direktorat'] != ""){
         if(strlen($where) > 0){
            $where .= " and ";
          }else{
          $where .= " where ";
        }
            $where .="direktorat = '".$data['direktorat']."'";
      } 
      if ($data['divisi'] != ""){
         if(strlen($where) > 0){
            $where .= " and ";
          }else{
          $where .= " where ";
        }
            $where .="divisi = '".$data['divisi']."'";
      } 
      if ($data['dept'] != ""){
         if(strlen($where) > 0){
            $where .= " and ";
          }else{
          $where .= " where ";
        }
            $where .="kode_dept = '".$data['dept']."'";
      } 
      if ($data['kode_bagian'] != ""){
         if(strlen($where) > 0){
            $where .= " and ";
          }else{
          $where .= " where ";
        }
            $where .="kode_bagian = '".$data['kode_bagian']."'";
      } 
      if ($data['bagian'] != ""){
         if(strlen($where) > 0){
            $where .= " and ";
          }else{
          $where .= " where ";
        }
            $where .="bagian = '".$data['bagian']."'";
      } 


      $query = $this->db->query("select lokasi from payroll.master_biodata ".$where." group by lokasi order by lokasi desc");
      return $query->result() ; 
    }

    public function secondLevelBio($data){
       $where = "";
       $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
      if ($data['site'] != ""){
        if(strlen($where) > 0){
          $where .= " and ";
        }else{
          $where .= " where ";
        }
          $where .=" a.kode_pt = '".$data['site']."'";
      }else {
        if(strlen($where) > 0){
          $where .= " and ";
        }else{
          $where .= " where ";
        }
        $where .= " a.kode_pt in (".$arrayTxt.")";
      }

      if ($data['lokasi'] != ""){
        if(strlen($where) > 0){
          $where .= " and ";
        }else{
          $where .= " where ";
        }
          $where .="a.lokasi = '".$data['lokasi']."'";
      }
      if ( $data['departemen'] != ""){
        if(strlen($where) > 0){
          $where .= " and ";
        }else{
          $where .= " where ";
        }
          $where .="a.dept = '".$data['departemen']."'";
      }
      if ($data['npk']!= ""){
        if(strlen($where) > 0){
          $where .= " and ";
        }else{
          $where .= " where ";
        }
          $where .="a.no_npk = '".$data['npk']."'";
      }
      if ($data['npk_mandor'] != ""){
         if(strlen($where) > 0){
            $where .= " and ";
          }else{
          $where .= " where ";
        }
            $where .="a.npk_mandor = '".$data['npk_mandor']."'";
      }    
      if ($data['status_aktif'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
          $where .= " where ";
          }
          if ($data['status_aktif']  == '1'){
              $where .="a.tgl_keluar is null";
          }else{
              $where .="a.tgl_keluar is not null";
          }
      }
      if ($data['nama'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
          $where .= " where ";
          }
            $where .="a.nama = '".$data['nama']."'";
          
      }
      if ($data['no_ktp'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="a.no_ktp = '".$data['no_ktp']."'";
          
      }
      if ($data['status'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="a.status_gaji = '".$data['status']."'";
          
      }
      if ($data['jk'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="a.jenis_kelamin = '".$data['jk']."'";
          
      }
      if ($data['bag'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="a.bagian = '".$data['bag']."'";
          
      }
      if ($data['tpt_lahir'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="a.tempat_lahir = '".$data['tpt_lahir']."'";
          
      }
      if ($data['status_karyawan'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="a.status_karyawan = '".$data['status_karyawan']."'";
          
      }
      if ($data['telpon'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="a.telpon = '".$data['telpon']."' or hp ='".$data['telpon']."'";
          
      }
      if ($data['status_foto'] != ""){
        if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
          if ($data['status_foto']  == '1'){
              $where .="a.foto is not null";
          }else{
              $where .="a.foto is null";
          }
      }
      $query = $this->db->query("Select a.lokasi,a.kode_pt,b.nama_pt from payroll.master_biodata a
                                inner join accounting.tperusahaan b on a.kode_pt=b.kode_pt 
                                ".$where."
                                group by a.kode_pt,b.kode_pt,a.lokasi,b.nama_pt 
                                order by a.kode_pt");
      return $query->result() ; 
    }

    public function getTransAktivitasHarian($site,$mandor,$date){

      $inti = (int)$site-1;
      $plasma = (int)$site+1;

      $query = $this->db->query("select a.no_npk,b.nama,a.kode_blok,dd.nama_jenis,a.kode_activity,a.hk,a.nilai_hk,a.fisik_hasil,a.fisik_barang,a.kode_barcode,a.t_makan,
                                a.premi,a.t_jabatan,a.puding,a.lembur,a.nama_pekerjaan ,to_char(a.tgl_register,'DD/MM/YYYY') as tgl_register,a.pinalti,

                                e.nama as nama_npk1,f.nama as nama_npk2,g.nama as nama_npk3,h.nama as nama_npk4,
                                i.nama_organisasi as jabatan1,j.nama_organisasi as jabatan2,k.nama_organisasi as jabatan3,l.nama_organisasi as jabatan4,
                                m.id_approval as id_approval1,n.id_approval as id_approval2,o.id_approval as id_approval3,p.id_approval as id_approval4,
                                to_char(m.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(n.tgl_approval,'DD/MM/YYYY') as tgl_approval2,to_char(o.tgl_approval,'DD/MM/YYYY') as tgl_approval3,
                                to_char(p.tgl_approval,'DD/MM/YYYY') as tgl_approval4,d.no_transaksi,mba.nama_barang ,a.no_fkb,a.no_asset,
                                fr.nama_barang as nama_barang_aset, a.hm_awal,hm_akhir,hasil_hm,jam_awal,jam_akhir,tot_jam,d.kode_dept
                                from payroll.transaksi_aktifitas_detail a
                                LEFT JOIN inventory.master_barang_asset fr on a.no_asset = fr.kode_barcode and a.kode_pt = fr.kode_pt
                                LEFT JOIN inventory.master_jenis_barang dd on a.kode_blok = dd.kode_jenis AND a.kode_pt = dd.kode_pt
                                left join payroll.master_biodata b on a.no_npk = b.no_npk and (b.kode_pt = '".$site."' or b.kode_pt = '".$inti."' or b.kode_pt = '".$plasma."') 
                                left join payroll.transaksi_aktifitas_heading d on a.kode_pt=d.kode_pt and a.npk_mandor=d.npk_mandor and a.tgl_register=d.tgl_register

                                  left join payroll.master_biodata e on  d.kode_npk1=e.no_npk  
                                  left join payroll.master_biodata f on  d.kode_npk2=f.no_npk
                                  left join payroll.master_biodata g on  d.kode_npk3=g.no_npk
                                  left join payroll.master_biodata h on  d.kode_npk4=h.no_npk

                                  left join payroll.master_kelompok_organisasi i on e.bagian=i.kode_organisasi and i.kelompok_organisasi='6'
                                  left join payroll.master_kelompok_organisasi j on f.bagian=j.kode_organisasi and j.kelompok_organisasi='6'
                                  left join payroll.master_kelompok_organisasi k on g.bagian=k.kode_organisasi and k.kelompok_organisasi='6'
                                  left join payroll.master_kelompok_organisasi l on h.bagian=l.kode_organisasi and l.kelompok_organisasi='6'

                                  left join approval m on m.no_transaksi=d.no_transaksi and m.no_npk=d.kode_npk1
                                  left join approval n on n.no_transaksi=d.no_transaksi and n.no_npk=d.kode_npk2
                                  left join approval o on o.no_transaksi=d.no_transaksi and o.no_npk=d.kode_npk3
                                  left join approval p on p.no_transaksi=d.no_transaksi and p.no_npk=d.kode_npk4

                                  left join  inventory.master_barang mba on a.kode_pt=mba.kode_pt  and a.kode_barcode=mba.kode_barcode
                                where a.kode_pt = '".$site."' and a.npk_mandor = '".$mandor."' and date(a.tgl_register) = '".$date."'");
      return $query->result() ; 
    }
    
    
    public function getTransAktivitasBulanan($site,$mandor,$date){
      $query = $this->db->query("select a.no_npk,b.nama,a.kode_absen,a.jam_masuk,a.jam_keluar,a.lembur,
                                  e.nama as nama_npk1,f.nama as nama_npk2,g.nama as nama_npk3,
                                i.nama_organisasi as jabatan1,j.nama_organisasi as jabatan2,k.nama_organisasi as jabatan3,
                                m.id_approval as id_approval1,n.id_approval as id_approval2,o.id_approval as id_approval3,
                                to_char(m.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(n.tgl_approval,'DD/MM/YYYY') as tgl_approval2,to_char(o.tgl_approval,'DD/MM/YYYY') as tgl_approval3
                                 from payroll.transaksi_aktifitas_detail_bulanan a
                                left join payroll.master_biodata b on a.no_npk = b.no_npk
                                left join payroll.transaksi_aktifitas_heading d on a.kode_pt=d.kode_pt and a.npk_mandor=d.npk_mandor and a.tgl_register=d.tgl_register
                                 left join payroll.master_biodata e on  d.kode_npk1=e.no_npk
                                  left join payroll.master_biodata f on  d.kode_npk2=f.no_npk
                                  left join payroll.master_biodata g on  d.kode_npk3=g.no_npk

                                  left join payroll.master_kelompok_organisasi i on e.bagian=i.kode_organisasi and i.kelompok_organisasi='6'
                                  left join payroll.master_kelompok_organisasi j on f.bagian=j.kode_organisasi and j.kelompok_organisasi='6'
                                  left join payroll.master_kelompok_organisasi k on g.bagian=k.kode_organisasi and k.kelompok_organisasi='6'

                                  left join approval m on m.no_transaksi=d.no_transaksi and m.no_npk=d.kode_npk1
                                  left join approval n on n.no_transaksi=d.no_transaksi and n.no_npk=d.kode_npk2
                                  left join approval o on o.no_transaksi=d.no_transaksi and o.no_npk=d.kode_npk3
                                where a.kode_pt = '".$site."' and a.npk_mandor = '".$mandor."' and date(a.tgl_register) = '".$date."'");
      return $query->result() ; 
    }

    public function getReportTipePertama($data){
      $where = "";
      if($data['mandor'] != "") {
        $where .= " and b.npk_mandor = '".$data['mandor']."'";
      }

      if($data['status'] != "") {
        $where .= " and a.status_gaji = '".$data['status']."'";
      }

      if($data['dept'] != "") {
        $where .= " and a.kode_dept = '".$data['dept']."'";
      }

      if($data['npk'] != "") {
        $where .= " and b.no_npk = '".$data['npk']."'";
      }

      if($data['nama'] != "") {
        $where .= " and c.nama = '".$data['nama']."'";
      }

      if($data['gender'] != "") {
        $where .= " and c.jenis_kelamin = '".$data['gender']."'";
      }

      if($data['date1'] != "" && $data['date2'] != "") {
        $where .= " and (date(b.tgl_register) between '".$data['date1']."' and '".$data['date2']."')";
      }

      if($data['kd_act'] != "") {
        $where .= " and b.kode_activity = '".$data['kd_act']."'";
      }

      if($data['block'] != "") {
        $where .= " and b.kode_blok = '".$data['block']."'";
      }

      if($data['nama_act'] != "") {
        $where .= " and b.nama_pekerjaan = '".$data['nama_act']."'";
      }

      if($data['user'] != "") {
        $where .= " and a.id_posting = '".$data['user']."'";
      }

   
      $query = $this->db->query("SELECT b.no_npk, sum(b.hk) hk, sum(b.nilai_hk) as nilai_hk, sum(b.premi) as premi, sum(b.t_jabatan) as t_jabatan, sum(b.puding) as puding, sum(b.lembur) as lembur, (sum(b.nilai_hk) + sum(b.premi) + sum(b.t_jabatan) + sum(b.puding) + sum(b.lembur)) as jumlah 
                                FROM payroll.transaksi_aktifitas_heading a
                                inner join payroll.transaksi_aktifitas_detail b on a.kode_pt = b.kode_pt and a.npk_mandor = b.npk_mandor
                                inner join payroll.master_biodata c on b.no_npk = c.no_npk
                                where a.kode_pt = '".$data['site']."'".$where."group by b.no_npk");

      return $query->result() ; 
    }
    
     public function thirdLevelBio($data){
        $where = "";
      $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
      if ($data['site'] != ""){
        if(strlen($where) > 0){
          $where .= " and ";
        }else{
          $where .= " where ";
        }
          $where .=" kode_pt = '".$data['site']."'";
      }else {
         if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .= " kode_pt in (".$arrayTxt.")";
      }

      if ($data['lokasi'] != ""){
        if(strlen($where) > 0){
          $where .= " and ";
        }else{
          $where .= " where ";
        }
          $where .="lokasi = '".$data['lokasi']."'";
      }
      if ( $data['departemen'] != ""){
        if(strlen($where) > 0){
          $where .= " and ";
        }else{
          $where .= " where ";
        }
          $where .="dept = '".$data['departemen']."'";
      }
      if ($data['npk']!= ""){
        if(strlen($where) > 0){
          $where .= " and ";
        }else{
          $where .= " where ";
        }
          $where .="no_npk = '".$data['npk']."'";
      }
      if ($data['npk_mandor'] != ""){
         if(strlen($where) > 0){
            $where .= " and ";
          }else{
          $where .= " where ";
        }
            $where .="npk_mandor = '".$data['npk_mandor']."'";
      }    
      if ($data['status_aktif'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
          $where .= " where ";
          }
          if ($data['status_aktif']  == '1'){
              $where .="tgl_keluar is null";
          }else{
              $where .="tgl_keluar is not null";
          }
      }
      if ($data['nama'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
          $where .= " where ";
          }
            $where .="nama = '".$data['nama']."'";
          
      }
      if ($data['no_ktp'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="no_ktp = '".$data['no_ktp']."'";
          
      }
      if ($data['status'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="status_gaji = '".$data['status']."'";
          
      }
      if ($data['jk'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="jenis_kelamin = '".$data['jk']."'";
          
      }
      if ($data['bag'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="bagian = '".$data['bag']."'";
          
      }
      if ($data['tpt_lahir'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="tempat_lahir = '".$data['tpt_lahir']."'";
          
      }
      if ($data['status_karyawan'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="status_karyawan = '".$data['status_karyawan']."'";
          
      }
      if ($data['telpon'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="telpon = '".$data['telpon']."' or hp ='".$data['telpon']."'";
          
      }
      if ($data['status_foto'] != ""){
        if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
          if ($data['status_foto']  == '1'){
              $where .="foto is not null";
          }else{
              $where .="foto is null";
          }
      }
      $query = $this->db->query("select b.nama_lokasi,a.dept ,a.kode_pt,a.lokasi from payroll.master_biodata a 
                                left join setup_lokasi b on a.dept=b.kode_lokasi 
                                ".$where." group by a.dept,a.kode_pt,a.lokasi,b.nama_lokasi order by a.dept");
      return $query->result() ; 
    }


    public function detailBio($data){
       $where = "";
       $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
      if ($data['site'] != ""){
        if(strlen($where) > 0){
          $where .= " and ";
        }else{
          $where .= " where ";
        }
          $where .=" a.kode_pt = '".$data['site']."'";
      }else {
         if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .= " a.kode_pt in (".$arrayTxt.")";
      }
      
      if ($data['lokasi'] != ""){
        if(strlen($where) > 0){
          $where .= " and ";
        }else{
          $where .= " where ";
        }
          $where .="a.lokasi = '".$data['lokasi']."'";
      }
      if ( $data['departemen'] != ""){
        if(strlen($where) > 0){
          $where .= " and ";
        }else{
          $where .= " where ";
        }
          $where .="a.dept = '".$data['departemen']."'";
      }
      if ($data['npk']!= ""){
        if(strlen($where) > 0){
          $where .= " and ";
        }else{
          $where .= " where ";
        }
          $where .="a.no_npk = '".$data['npk']."'";
      }
      if ($data['npk_mandor'] != ""){
         if(strlen($where) > 0){
            $where .= " and ";
          }else{
          $where .= " where ";
        }
            $where .="a.npk_mandor = '".$data['npk_mandor']."'";
      }    
      if ($data['status_aktif'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
          $where .= " where ";
          }
          if ($data['status_aktif']  == '1'){
              $where .="a.tgl_keluar is null";
          }else{
              $where .="a.tgl_keluar is not null";
          }
      }
      if ($data['nama'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
          $where .= " where ";
          }
            $where .="a.nama = '".$data['nama']."'";
          
      }
      if ($data['no_ktp'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="a.no_ktp = '".$data['no_ktp']."'";
          
      }
      if ($data['status'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="a.status_gaji = '".$data['status']."'";
          
      }
      if ($data['jk'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="a.jenis_kelamin = '".$data['jk']."'";
          
      }
      if ($data['bag'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="a.bagian = '".$data['bag']."'";
          
      }
      if ($data['tpt_lahir'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="a.tempat_lahir = '".$data['tpt_lahir']."'";
          
      }
      if ($data['status_karyawan'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="a.status_karyawan = '".$data['status_karyawan']."'";
          
      }
      if ($data['telpon'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="a.telpon = '".$data['telpon']."' or hp ='".$data['telpon']."'";
          
      }

      // if ($data['umur_awal'] != "" || $data['umur_akhir'] != ""){
      //     if(strlen($where) > 0){
      //       $where .= " and ";
      //     }else{
      //       $where .= " where ";
      //     }
      //       $where .="(EXTRACT(YEAR FROM age(A .tgl_lahir))*12 + EXTRACT (MONTH FROM age(A .tgl_lahir)))/12 BETWEEN '".$data['umur_awal']."' AND '".$data['umur_akhir']."'";
          
      // }

      // if ($data['kerja_awal'] != "" || $data['kerja_akhir'] != ""){
      //     if(strlen($where) > 0){
      //       $where .= " and ";
      //     }else{
      //       $where .= " where ";
      //     }
      //       $where .="(EXTRACT(YEAR FROM age(A .tgl_masuk))*12 + EXTRACT (MONTH FROM age(A .tgl_masuk)))/12 BETWEEN '".$data['kerja_awal']."' AND '".$data['kerja_akhir']."'";
          
      //}

      if ($data['status_foto'] != ""){
        if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
          if ($data['status_foto']  == '1'){
              $where .="a.foto is not null";
          }else{
              $where .="a.foto is null";
          }
      }
      $query = $this->db->query("select a.lokasi,a.kode_pt,a.dept,a.no_npk,a.npk_mandor,
                                        a.no_ktp,a.nama,bagian,a.alamat_1,a.alamat_3,
                                        a.telpon,a.hp,a.status_karyawan,a.golongan,
                                        to_char(a.tgl_masuk,'DD-MM-YYYY') as tgl_masuk,
                                        to_char(a.tgl_lahir,'DD-MM-YYYY') as tgl_lahir,
                                        EXTRACT(YEAR from age(a.tgl_lahir)) as umur_tahun,
                                        EXTRACT(MONTH from age(a.tgl_lahir)) as umur_bulan,
                                        EXTRACT(YEAR from age(a.tgl_masuk)) as lama_kerja_tahun,
                                        EXTRACT(MONTH from age(a.tgl_masuk)) as lama_kerja_bulan,  
                                        a.jenis_kelamin,a.status_gaji,a.foto,b.nama_pt from payroll.master_biodata a
                                        inner join accounting.tperusahaan b on a.kode_pt = b.kode_pt
                                        ".$where."
                                        order by a.lokasi,a.kode_pt,a.dept");
      if ($query->num_rows() > 0) {
        return $query->result();
      } else {
        return false;
      } 
    }

  public function model_report_upah($data){
    $where = "";
    if($data['mandor'] != "") {
      $where .= " and tad.mandor_asal = '".$data['mandor']."'";
    }

    if($data['status'] != "") {
      $where .= " and tah.status_gaji = '".$data['status']."'";
    }

    if($data['dept'] != "8") {
      $where .= " and tah.kode_dept = '".$data['dept']."'";
    }

    if($data['npk'] != "") {
      $where .= " and tad.no_npk = '".$data['npk']."'";
    }

    if($data['nama'] != "") {
      $where .= " and mb2.nama = '".$data['nama']."'";
    }

    if($data['gender'] != "3") {
      $where .= " and mb.jenis_kelamin = '".$data['gender']."'";
    }

    if($data['date1'] != "" && $data['date2'] != "") {
      $data['date1'] = str_replace('/','-',$data['date1']);
      $data['date2'] = str_replace('/','-',$data['date2']);

      $where .= " and (date(tad.tgl_register) between '".$data['date1']."' and '".$data['date2']."')";
    }

    if ($data['status'] != 1) {
      if($data['kd_act'] != "") {
        $where .= " and tad.kode_activity = '".$data['kd_act']."'";
      }

    if($data['block'] != "") {
      if (strpos($data['block'],'*') !== false) {
        $blok = substr($data['block'], 0, 2);
        $where .= " and tad.kode_blok LIKE '".$blok."%'";
      }else{
        $where .= " and tad.kode_blok = '".$data['block']."'";
      }
    }

      if($data['nama_act'] != "") {
        $where .= " and tad.nama_pekerjaan = '".$data['nama_act']."'";
      }
    }
    
    if($data['user'] != "") {
      $where .= " and tah.id_posting = '".$data['user']."'";
    }

    if ($data['status'] == 1 && $data['tipe'] != 2) {

      $query = $this->db->query("SELECT
                                tad.mandor_asal,
                                mb.nama,
                                tah.kode_dept,
                                smh.kode_blok
                                FROM payroll.TRANSAKSI_AKTIFITAS_HEADING tah 
                                INNER JOIN payroll.setup_mandor_heading smh on tah.kode_pt = smh.kode_pt and tah.npk_mandor = smh.npk_mandor
                                INNER JOIN payroll.transaksi_aktifitas_detail_bulanan tad ON tah.KODE_PT = tad.KODE_PT AND tah.NPK_MANDOR = tad.NPK_MANDOR AND tah.TGL_REGISTER = tad.TGL_REGISTER 
                                INNER JOIN payroll.MASTER_BIODATA mb ON tad.mandor_asal = mb.NO_NPK
                                WHERE tah.FLAG='2'".$where."
                                GROUP BY tad.mandor_asal, mb.nama,tah.kode_pt,tah.kode_dept,smh.kode_blok
                                HAVING tah.KODE_PT = '".$data['site']."'
                                ORDER by mb.nama");
    }else{
      $query = $this->db->query("SELECT
                                tad.kode_pt, 
                                tad.mandor_asal,
                                mb1.nama as nama_mandor,
                                (CASE 
                                WHEN tah.kode_dept = '1' THEN 'Tanaman' 
                                WHEN tah.kode_dept = '2' THEN 'Teknik' 
                                WHEN tah.kode_dept = '3' THEN 'Umum'
                                WHEN tah.kode_dept = '4' THEN 'Pabrik'
                                WHEN tah.kode_dept = '5' THEN 'CSR'
                                ELSE 'GIS' 
                                END) AS nama_dept,
                                tad.no_npk,
                                mb2.nama,
                                mb2.GAJI_POKOK AS gpok, 
                                mb2.p_pinjaman,
                                mb2.p_sp,
                                mb2.p_kop,
                                mb2.p_makan, 
                                Sum(tad.HK) AS HK, 
                                Sum(tad.NILAI_HK) AS NILAI_HK,
                                sum(tad.nilai_hk)+mb2.GAJI_POKOK AS GAJI, 
                                Sum(tad.FISIK_HASIL) AS FISIK_HASIL, 
                                Sum(tad.PUDING) AS PUDING, 
                                Sum(tad.PREMI) AS PREMI, 
                                Sum(tad.LEMBUR) AS LEMBUR,
                                Sum(tad.T_MAKAN) AS T_MAKAN,
                                Sum(tad.T_JABATAN) AS T_JABATAN  
                                FROM payroll.TRANSAKSI_AKTIFITAS_DETAIL tad
                                INNER JOIN payroll.MASTER_BIODATA mb1 ON tad.kode_pt = mb1.kode_pt AND tad.mandor_asal = mb1.NO_NPK
                                INNER JOIN payroll.MASTER_BIODATA mb2 ON tad.kode_pt = mb2.kode_pt AND tad.no_npk = mb2.NO_NPK
                                INNER JOIN payroll.TRANSAKSI_AKTIFITAS_HEADING tah ON tad.kode_pt = tah.kode_pt AND tad.npk_mandor = tah.npk_mandor
                                WHERE tah.FLAG='2' 
                                AND tah.KODE_PT = '".$data['site']."' ".$where."
                                GROUP BY tad.kode_pt,tad.mandor_asal,mb1.nama,tah.kode_dept,tad.no_npk,mb2.nama,mb2.gaji_pokok,mb2.p_pinjaman,mb2.p_sp,mb2.p_kop,mb2.p_makan
                                ORDER BY mb1.nama");
    }
    

    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }


  public function report_upah_rekap($data){
    $where = "";
    if($data['kode_pt'] != "") {
      $where .= " and tad.kode_pt = '".$data['kode_pt']."'";
    }

    if($data['mandor'] != "") {
      $where .= " and tad.mandor_asal = '".$data['mandor']."'";
    }

    if($data['status'] != "") {
      $where .= " and tah.status_gaji = '".$data['status']."'";
    }

    if($data['dept'] != "8") {
      $where .= " and tah.kode_dept = '".$data['dept']."'";
    }

    if($data['npk'] != "") {
      $where .= " and tad.no_npk = '".$data['npk']."'";
    }

    if($data['nama'] != "") {
      $where .= " and mb.nama = '".$data['nama']."'";
    }

    if($data['gender'] != "3") {
      $where .= " and mb.jenis_kelamin = '".$data['gender']."'";
    }

    if($data['date1'] != "" && $data['date2'] != "") {
      $data['date1'] = str_replace('/','-',$data['date1']);
      $data['date2'] = str_replace('/','-',$data['date2']);

      // $where .= " and (date(gh.periode_awal) = '".$data['date1']."' and date(gh.periode_akhir) = '".$data['date2']."')";
       $where .= " and (date(tah.TGL_REGISTER) BETWEEN '".$data['date1']."' and '".$data['date2']."')";
    }

    if ($data['status'] != 1) {
      if($data['kd_act'] != "") {
        $where .= " and tad.kode_activity = '".$data['kd_act']."'";
      }

      if($data['block'] != "") {
        if (strpos($data['block'],'*') !== false) {
          $blok = substr($data['block'], 0, 2);
          $where .= " and tad.kode_blok LIKE '".$blok."%'";
        }else{
          $where .= " and tad.kode_blok = '".$data['block']."'";
        }
      }

      if($data['nama_act'] != "") {
        $where .= " and tad.nama_pekerjaan = '".$data['nama_act']."'";
      }
    }
    
    if($data['user'] != "") {
      $where .= " and tah.id_posting = '".$data['user']."'";
    }

    $inti = (int)$data['kode_pt']-1;
    $plasma = (int)$data['kode_pt']+1;
    if ($data['status'] == 1) {
     $query = $this->db->query("SELECT 
                                tad.kode_pt,
                                t.nama_pt,
                                tad.no_npk,
                                mb.nama,
                                tad.npk_mandor,
                                mb1.nama as nama_mandor,
                                gdb.GAJI_POKOK AS gpok, 
                               
                                count(gdb.hk) as hk, 
                                coalesce(gdb.t_makan,0) as t_makan,
                                coalesce(gdb.t_jabatan,0) as t_jabatan,
                                sum(tad.lembur) as lembur, 
                                gdb.p_pinjaman as p_pinjaman,
                                gdb.p_sp , 
                                gdb.p_kop, 
                                gdb.p_makan, 
                                gdb.t_transport,
                                gdb.t_jkk_prs as t_jkk_prs,
                                gdb.t_jkm_prs as t_jkm_prs,
                                gdb.t_jht_prs as t_jht_prs,
                                gdb.t_jks_prs as t_jks_prs,
                                gdb.t_jp_prs as t_jp_prs,
                                gdb.p_jkk_prs as p_jkk_prs,
                                gdb.p_jkm_prs as p_jkm_prs,
                                gdb.p_jht_prs as p_jht_prs,
                                gdb.p_jks_prs as p_jks_prs,
                                gdb.p_jp_prs as p_jp_prs,
                                gdb.p_jp_kry as p_jp_kry,
                                gdb.p_jks_kry as p_jks_kry,
                                gdb.p_jht_kry as p_jht_kry,
                                gdb.t_lain as t_lain,
                                gdb.p_lain as p_lain,
                                gdb.uang_cuti,
                                gdb.uang_pisah
                                FROM payroll.TRANSAKSI_AKTIFITAS_HEADING tah 
                                INNER JOIN payroll.transaksi_aktifitas_detail_bulanan tad ON tah.KODE_PT = tad.KODE_PT AND tah.NPK_MANDOR = tad.NPK_MANDOR AND tah.TGL_REGISTER = tad.TGL_REGISTER 
                                LEFT JOIN payroll.MASTER_BIODATA mb ON tad.NO_NPK = mb.NO_NPK
                                LEFT JOIN payroll.MASTER_BIODATA mb1 ON tad.npk_mandor = mb1.NO_NPK 
                                LEFT JOIN accounting.tperusahaan t ON tad.kode_pt = t.kode_pt
                                LEFT JOIN payroll.gaji_detail_bulanan gdb ON tad.NO_NPK = gdb.NO_NPK and tah.kode_pt = gdb.kode_pt  and tah.no_ba=gdb.no_ba
                                left join payroll.gaji_heading gh on gdb.no_ba = gh.no_ba
                                WHERE 1=1 AND tah.lokasi = '".$data['lokasi']."' AND (tah.FLAG='2' OR tah.FLAG='3') ".$where."
                                GROUP BY tad.kode_pt,
                                t.nama_pt,
                                mb1.nama,
                                tad.no_npk,
                         
                                tad.npk_mandor, 
                                mb.nama, 
                                gdb.GAJI_POKOK, 
                                gdb.t_jabatan, 
                                gdb.t_makan, 
                                gdb.p_pinjaman, 
                                gdb.p_sp, 
                                gdb.p_kop, 
                                gdb.p_makan,
                                gdb.t_transport,
                                tah.KODE_PT,
                                gdb.t_jkk_prs
                                ,gdb.t_jkm_prs
                                ,gdb.t_jht_prs
                                ,gdb.t_jks_prs
                                ,gdb.p_jkk_prs
                                ,gdb.p_jkm_prs
                                ,gdb.p_jht_prs
                                ,gdb.p_jks_prs
                                ,gdb.p_jks_kry
                                ,gdb.p_jht_kry
                                ,gdb.p_jp_kry
                                ,gdb.p_jp_prs
                                ,gdb.t_jp_prs
                                ,gdb.t_lain,
                                gdb.p_lain,
                                gdb.uang_cuti,
                                gdb.uang_pisah
                                ORDER by mb.nama");
    }else{
      $query = $this->db->query("SELECT 
                                tad.kode_pt,
                                t.nama_pt,
                                tad.no_npk,
                                mb.nama,
                                 mb.kode_pt as kode_pt_bio,
                       
                                tad.mandor_asal,
                                mb1.nama as nama_mandor,
                                gd.GAJI_POKOK AS gpok, 
                             
                                Sum(tad.HK) AS HK, 
                                Sum(tad.NILAI_HK) AS NILAI_HK,
                                sum(tad.nilai_hk)+gd.GAJI_POKOK AS GAJI, 
                                Sum(tad.FISIK_HASIL) AS FISIK_HASIL, 
                                Sum(tad.PUDING) AS PUDING, 
                                Sum(tad.PREMI) AS PREMI, 
                                Sum(tad.LEMBUR) AS LEMBUR,
                                Sum(tad.T_MAKAN) AS T_MAKAN,
                                Sum(tad.T_JABATAN) AS T_JABATAN, 
                                sum(tad.pinalti) as pinalti ,
                                gd.p_pinjaman,
                                gd.p_sp ,
                                gd.p_kop,
                                gd.p_makan,
                                gd.t_transport,
                                gd.t_jkk_prs as t_jkk_prs,
                                gd.t_jkm_prs as t_jkm_prs,
                                gd.t_jht_prs as t_jht_prs,
                                gd.t_jks_prs as t_jks_prs,
                                gd.t_jp_prs as t_jp_prs,
                                gd.p_jkk_prs as p_jkk_prs,
                                gd.p_jkm_prs as p_jkm_prs,
                                gd.p_jht_prs as p_jht_prs,
                                gd.p_jks_prs as p_jks_prs,
                                gd.p_jks_kry as p_jks_kry,
                                gd.p_jht_kry as p_jht_kry,
                                gd.p_jp_kry as p_jp_kry,
                                gd.p_jp_prs as p_jp_prs,
                                gd.t_lain as t_lain,
                                gd.p_lain as p_lain
                             
                                FROM payroll.TRANSAKSI_AKTIFITAS_HEADING tah 
                                RIGHT JOIN payroll.TRANSAKSI_AKTIFITAS_DETAIL tad ON tah.KODE_PT = tad.KODE_PT AND tah.NPK_MANDOR = tad.npk_mandor AND tah.TGL_REGISTER = tad.TGL_REGISTER 
                                LEFT JOIN payroll.MASTER_BIODATA mb ON tad.NO_NPK = mb.NO_NPK and (tad.kode_pt=mb.kode_pt  or mb.kode_pt = '".$inti ."' or mb.kode_pt = '".$plasma."')
                                LEFT JOIN payroll.MASTER_BIODATA mb1 ON tad.mandor_asal = mb1.NO_NPK and (tad.kode_pt=mb1.kode_pt  or mb1.kode_pt = '".$inti ."' or mb1.kode_pt = '".$plasma."')
                                LEFT JOIN accounting.tperusahaan t ON tad.kode_pt = t.kode_pt
                                LEFT JOIN payroll.gaji_detail_bulanan gd ON tad.NO_NPK = gd.NO_NPK and tah.kode_pt = gd.kode_pt and tah.no_ba=gd.no_ba
                                left join payroll.gaji_heading gh on gd.no_ba = gh.no_ba
                                WHERE 1=1 AND tah.lokasi = '".$data['lokasi']."' AND (tah.FLAG='2' OR tah.FLAG='3')  and  tad.no_npk <> '-' ".$where."
                                GROUP BY tad.kode_pt,
                                t.nama_pt,
                                mb1.nama,
                                tad.no_npk,
                                mb.kode_pt,
          
                
                                mb.nama, 
                                gd.GAJI_POKOK, 
                                gd.p_pinjaman, 
                                gd.p_sp , 
                                gd.p_kop, 
                                gd.p_makan, 
                                gd.t_transport,
                                gd.t_jkk_prs,
                                gd.t_jkm_prs,
                                gd.t_jht_prs,
                                gd.t_jks_prs,
                                gd.p_jkk_prs
                                ,gd.p_jkm_prs
                                ,gd.p_jht_prs
                                ,gd.p_jks_prs
                                ,gd.p_jks_kry
                                ,gd.p_jp_kry
                                ,gd.p_jp_prs
                                ,gd.t_jp_prs
                                ,gd.p_jht_kry,
                                gd.t_lain,
                                gd.p_lain,
                                gd.p_jks_kry,
                                gd.p_jht_kry,
                                tad.mandor_asal
                                ORDER by mb.nama");

       // $query = $this->db->query("SELECT 
       //                         tad.kode_pt, 
       //                           t.nama_pt, 
       //                           tad.no_npk, 
       //                           mb.nama, 
       //                            mb1.npk_mandor,
       //                           mb2.nama                          AS nama_mandor, 
       //                           gd.gaji_pokok                     AS gpok, 
       //                           Sum(tad.hk)                       AS HK, 
       //                           Sum(tad.nilai_hk)                 AS NILAI_HK, 
       //                           Sum(tad.nilai_hk) + gd.gaji_pokok AS GAJI, 
       //                           Sum(tad.fisik_hasil)              AS FISIK_HASIL, 
       //                           Sum(tad.puding)                   AS PUDING, 
       //                           Sum(tad.premi)                    AS PREMI, 
       //                           Sum(tad.lembur)                   AS LEMBUR, 
       //                           Sum(tad.t_makan)                  AS T_MAKAN, 
       //                           Sum(tad.t_jabatan)                AS T_JABATAN, 
       //                           gd.p_pinjaman, 
       //                           gd.p_sp, 
       //                           gd.p_kop, 
       //                           gd.p_makan, 
       //                           gd.t_transport, 
       //                           gd.t_jkk_prs                      AS t_jkk_prs, 
       //                           gd.t_jkm_prs                      AS t_jkm_prs, 
       //                           gd.t_jht_prs                      AS t_jht_prs, 
       //                           gd.t_jks_prs                      AS t_jks_prs, 
       //                           gd.p_jkk_prs                      AS p_jkk_prs, 
       //                           gd.p_jkm_prs                      AS p_jkm_prs, 
       //                           gd.p_jht_prs                      AS p_jht_prs, 
       //                           gd.p_jks_prs                      AS p_jks_prs, 
       //                           gd.p_jks_kry                      AS p_jks_kry, 
       //                           gd.p_jht_kry                      AS p_jht_kry, 
       //                           gd.t_lain                         AS t_lain, 
       //                           gd.p_lain                         AS p_lain, 
       //                           gd.pinalti                        AS pinalti 
                             
       //                          FROM payroll.TRANSAKSI_AKTIFITAS_HEADING tah 
       //                          RIGHT JOIN payroll.TRANSAKSI_AKTIFITAS_DETAIL tad ON tah.KODE_PT = tad.KODE_PT AND tah.NPK_MANDOR = tad.npk_mandor AND tah.TGL_REGISTER = tad.TGL_REGISTER 
       //                          LEFT JOIN payroll.MASTER_BIODATA mb ON tad.NO_NPK = mb.NO_NPK and (tad.kode_pt=mb.kode_pt  or mb.kode_pt = '".$inti ."' or mb.kode_pt = '".$plasma."')
       //                          LEFT JOIN payroll.setup_mandor_detail mb1 ON tad.no_npk = mb1.NO_NPK and (tad.kode_pt=mb1.kode_pt  or mb1.kode_pt = '".$inti ."' or mb1.kode_pt = '".$plasma."')
       //                          LEFT JOIN payroll.master_biodata mb2 
       //                                    ON mb1.npk_mandor = mb2.no_npk 
       //                                         AND ( mb1.kode_pt = mb2.kode_pt 
       //                                                OR mb2.kode_pt = '".$inti ."'
       //                                                OR mb2.kode_pt = '".$plasma."') 
       //                          LEFT JOIN accounting.tperusahaan t ON tad.kode_pt = t.kode_pt
       //                          LEFT JOIN payroll.gaji_detail_bulanan gd ON tad.NO_NPK = gd.NO_NPK and tah.kode_pt = gd.kode_pt and tah.no_ba=gd.no_ba
       //                          left join payroll.gaji_heading gh on gd.no_ba = gh.no_ba
       //                          WHERE 1=1 AND tah.lokasi = '".$data['lokasi']."' AND (tah.FLAG='2' OR tah.FLAG='3')  and  tad.no_npk <> '-' ".$where."
       //                          GROUP BY tad.kode_pt, 
       //                                    t.nama_pt, 
       //                                    mb2.nama, 
       //                                    tad.no_npk, 
                                 
       //                                    mb.nama, 
       //                                    gd.gaji_pokok, 
       //                                    gd.p_pinjaman, 
       //                                    gd.p_sp, 
       //                                    gd.p_kop, 
       //                                    gd.p_makan, 
       //                                    gd.t_transport, 
       //                                    gd.t_jkk_prs, 
       //                                    gd.t_jkm_prs, 
       //                                    gd.t_jht_prs, 
       //                                    gd.t_jks_prs, 
       //                                    gd.p_jkk_prs, 
       //                                    gd.p_jkm_prs, 
       //                                    gd.p_jht_prs, 
       //                                    gd.p_jks_prs, 
       //                                    gd.p_jks_kry, 
       //                                    gd.p_jht_kry, 
       //                                    gd.t_lain, 
       //                                    gd.p_lain, 
       //                                    gd.pinalti, 
       //                                    gd.p_jks_kry, 
       //                                    gd.p_jht_kry,
       //                                    mb1.npk_mandor
       //                          ORDER by mb.nama");
      
    }
    
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function report_upah_detail($data){
    $where = "";
    if($data['kode_pt'] != "") {
      $where .= " and tad.kode_pt = '".$data['kode_pt']."'";
    }

    if($data['mandor'] != "") {
      $where .= " and tad.npk_mandor = '".$data['mandor']."'";
    }

    if($data['status'] != "") {
      $where .= " and tah.status_gaji = '".$data['status']."'";
    }

    if($data['dept'] != "8") {
      $where .= " and tah.kode_dept = '".$data['dept']."'";
    }

    if($data['npk'] != "") {
      $where .= " and tad.no_npk = '".$data['npk']."'";
    }

    if($data['nama'] != "") {
      $where .= " and mb.nama = '".$data['nama']."'";
    }

    if($data['gender'] != "3") {
      $where .= " and mb.jenis_kelamin = '".$data['gender']."'";
    }

    if(isset($data['status_karyawan']) && $data['status_karyawan'] != "") {
      $where .= " and mb.status_karyawan = '".$data['status_karyawan']."'";
    }
    if($data['date1'] != "" && $data['date2'] != "") {
      $data['date1'] = str_replace('/','-',$data['date1']);
      $data['date2'] = str_replace('/','-',$data['date2']);

      $where .= " and (date(tad.tgl_register) between '".$data['date1']."' and '".$data['date2']."')";
    }

    if ($data['status'] != 1) {
      if($data['kd_act'] != "") {
        $where .= " and tad.kode_activity = '".$data['kd_act']."'";
      }

      if($data['block'] != "") {
        if (strpos($data['block'],'*') !== false) {
          $blok = substr($data['block'], 0, 2);
          $where .= " and tad.kode_blok LIKE '".$blok."%'";
        }else{
          $where .= " and tad.kode_blok = '".$data['block']."'";
        }
      }

      if($data['nama_act'] != "") {
        $where .= " and tad.nama_pekerjaan = '".$data['nama_act']."'";
      }
    }
    
    if($data['user'] != "") {
      $where .= " and tah.id_posting = '".$data['user']."'";
    }

    $inti = (int)$data['kode_pt']-1;
    $plasma = (int)$data['kode_pt']+1;
    $query = $this->db->query("SELECT 
                                tad.kode_pt,
                                t.nama_pt,
                                tad.no_npk,
                                mb.nama,
                                mb.nama as nama_anggota,
                                tad.npk_mandor,
                                tad.mandor_asal,
                                mb1.nama as nama_mandor_asal,
                                mb2.nama as nama_mandor,
                                gdb.GAJI_POKOK AS gaji_pokok, 
                                tah.kode_dept,
                                tad.HK AS HK, 
                                tad.NILAI_HK AS NILAI_HK,
                                tad.NILAI_HK AS gaji,
                                tad.FISIK_HASIL AS FISIK_HASIL, 
                                tad.satuan as satuan_hasil,
                                tad.PUDING AS PUDING, 
                                tad.PREMI AS PREMI, 
                                tad.LEMBUR AS LEMBUR,
                                tad.T_MAKAN AS T_MAKAN,
                                tad.T_JABATAN AS T_JABATAN,  
                                tad.kode_barcode,
                                tad.fisik_barang,
                                to_char(tad.tgl_register,'DD/MM/YYYY') as tgl_register, 
                                tad.kode_blok,
                                tad.kode_activity,
                                tad.nama_pekerjaan,
                                tah.id_posting,
                                tad.kode_barcode,
                                tad.no_fkb,
                                gdb.p_pinjaman,
                                gdb.p_sp ,
                                gdb.p_kop,
                                gdb.p_makan,
                                gdb.t_transport,
                                gdb.t_lain as t_lain,
                                gdb.p_lain as p_lain,
                                tad.pinalti ,
                                gdb.p_jks_kry,
                                gdb.p_jht_kry,
                                tah.flag as flag,
                                tad.jenis_act as jenis_pekerjaan,
                                n.nama_organisasi as jabatan_mandor_asal,
                                o.nama_organisasi as jabatan_mandor_trans,
                                p.nama_organisasi as jabatan_anggota,
                                mb.status_karyawan,
                                mba.nama_barang,
                                mba.satuan,
                                mj.nama_jenis
                                FROM payroll.TRANSAKSI_AKTIFITAS_HEADING tah 
                                left JOIN payroll.TRANSAKSI_AKTIFITAS_DETAIL tad ON tah.KODE_PT = tad.KODE_PT AND tah.NPK_MANDOR = tad.NPK_MANDOR AND tah.TGL_REGISTER = tad.TGL_REGISTER 
                                LEFT JOIN payroll.MASTER_BIODATA mb ON tad.NO_NPK = mb.NO_NPK and  (tad.kode_pt=mb.kode_pt  or mb.kode_pt = '".$inti ."' or mb.kode_pt = '".$plasma."')
                                LEFT JOIN payroll.MASTER_BIODATA mb1 ON trim(tad.mandor_asal) = trim(mb1.NO_NPK) and  (trim(tad.kode_pt)=trim(mb1.kode_pt)  or trim(mb1.kode_pt) = '".trim($inti) ."' or trim(mb1.kode_pt) = '".trim($plasma)."')
                                LEFT JOIN payroll.MASTER_BIODATA mb2 ON trim(tad.npk_mandor) = trim(mb2.NO_NPK) and  (trim(tad.kode_pt)=trim(mb2.kode_pt)  or trim(mb2.kode_pt) = '".trim($inti) ."' or trim(mb2.kode_pt) = '".trim($plasma)."')
                                left join payroll.master_kelompok_organisasi n on mb1.bagian=n.kode_organisasi and n.kelompok_organisasi='6'
                                left join payroll.master_kelompok_organisasi o on mb2.bagian=o.kode_organisasi and o.kelompok_organisasi='6'
                                left join payroll.master_kelompok_organisasi p on mb.bagian=p.kode_organisasi and p.kelompok_organisasi='6'
                                LEFT JOIN accounting.tperusahaan t ON tad.kode_pt = t.kode_pt
                                LEFT JOIN payroll.gaji_detail_bulanan gdb ON tad.NO_NPK = gdb.NO_NPK and tah.kode_pt = gdb.kode_pt and tah.no_ba=gdb.no_ba
                                left join inventory.master_barang mba on tad.kode_pt=mba.kode_pt and mba.kode_barcode=tad.kode_barcode
                                left join inventory.master_jenis_barang mj on mba.kode_pt=mj.kode_pt and mba.kode_jenis = mj.kode_jenis

                                WHERE 1=1 AND tah.lokasi = '".$data['lokasi']."' AND (tah.FLAG='2' OR tah.FLAG='3') and  tad.no_npk <> '-'   ".$where." order by tad.kode_pt,tad.mandor_asal");
      
    
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function model_report_upah_sub_detail_hk($data){
    $where = "";
    if($data['mandor'] != "") {
      $where .= " and tad.mandor_asal = '".$data['mandor']."'";
    }

    if($data['status'] != "") {
      $where .= " and tah.status_gaji = '".$data['status']."'";
    }

    if($data['dept'] != "8") {
      $where .= " and tah.kode_dept = '".$data['dept']."'";
    }

    if($data['npk'] != "") {
      $where .= " and tad.no_npk = '".$data['npk']."'";
    }

    if($data['nama'] != "") {
      $where .= " and mb.nama = '".$data['nama']."'";
    }

    if($data['gender'] != "3") {
      $where .= " and mb.jenis_kelamin = '".$data['gender']."'";
    }

    if($data['date1'] != "" && $data['date2'] != "") {
      $data['date1'] = str_replace('/','-',$data['date1']);
      $data['date2'] = str_replace('/','-',$data['date2']);

      $where .= " and (date(tad.tgl_register) between '".$data['date1']."' and '".$data['date2']."')";
    }

    if ($data['status'] != 1) {
      if($data['kd_act'] != "") {
        $where .= " and tad.kode_activity = '".$data['kd_act']."'";
      }

      if($data['block'] != "") {
        if (strpos($data['block'],'*') !== false) {
          $blok = substr($data['block'], 0, 2);
          $where .= " and tad.kode_blok LIKE '".$blok."%'";
        }else{
          $where .= " and tad.kode_blok = '".$data['block']."'";
        }
      }

      if($data['nama_act'] != "") {
        $where .= " and tad.nama_pekerjaan = '".$data['nama_act']."'";
      }
    }
    
    if($data['user'] != "") {
      $where .= " and tah.id_posting = '".$data['user']."'";
    }

    $query = $this->db->query("SELECT 
                              tad.no_npk,
                              tad.mandor_asal,
                              mb.nama
                              FROM payroll.TRANSAKSI_AKTIFITAS_HEADING tah 
                              RIGHT JOIN payroll.TRANSAKSI_AKTIFITAS_DETAIL tad ON tah.KODE_PT = tad.KODE_PT AND tah.NPK_MANDOR = tad.NPK_MANDOR AND tah.TGL_REGISTER = tad.TGL_REGISTER 
                              INNER JOIN payroll.MASTER_BIODATA mb ON tad.NO_NPK = mb.NO_NPK
                              WHERE tah.KODE_PT = '".$data['site']."' AND (tah.FLAG='2' OR tah.FLAG='3') ".$where."
                              GROUP BY tad.no_npk, tad.mandor_asal, mb.nama, tah.KODE_PT
                              ORDER by mb.nama");
    
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function model_report_upah_detail_hk($data){
    $where = "";
    if($data['mandor'] != "") {
      $where .= " and tad.mandor_asal = '".$data['mandor']."'";
    }

    if($data['status'] != "") {
      $where .= " and tah.status_gaji = '".$data['status']."'";
    }

    if($data['dept'] != "8") {
      $where .= " and tah.kode_dept = '".$data['dept']."'";
    }

    if($data['npk'] != "") {
      $where .= " and tad.no_npk = '".$data['npk']."'";
    }

    if($data['nama'] != "") {
      $where .= " and mb.nama = '".$data['nama']."'";
    }

    if($data['gender'] != "3") {
      $where .= " and mb.jenis_kelamin = '".$data['gender']."'";
    }

    
    if($data['date1'] != "" && $data['date2'] != "") {
      $data['date1'] = str_replace('/','-',$data['date1']);
      $data['date2'] = str_replace('/','-',$data['date2']);

      $where .= " and (date(tad.tgl_register) between '".$data['date1']."' and '".$data['date2']."')";
    }

    if ($data['status'] != 1) {
      if($data['kd_act'] != "") {
        $where .= " and tad.kode_activity = '".$data['kd_act']."'";
      }

      if($data['block'] != "") {
        if (strpos($data['block'],'*') !== false) {
          $blok = substr($data['block'], 0, 2);
          $where .= " and tad.kode_blok LIKE '".$blok."%'";
        }else{
          $where .= " and tad.kode_blok = '".$data['block']."'";
        }
      }

      if($data['nama_act'] != "") {
        $where .= " and tad.nama_pekerjaan = '".$data['nama_act']."'";
      }
    }
    
    if($data['user'] != "") {
      $where .= " and tah.id_posting = '".$data['user']."'";
    }

    $query = $this->db->query("SELECT 
                              tad.no_npk,
                              tad.mandor_asal,
                              mb.nama,
                              gdb.GAJI_POKOK, 
                              tad.HK,
                              tad.kode_activity,
                              tad.nama_pekerjaan,
                              tad.nilai_hk,
                              tad.fisik_hasil, 
                              tad.satuan,
                              tad.premi, 
                              tad.t_jabatan, 
                              tad.t_makan,
                              tad.t_transport, 
                              tad.puding, 
                              tad.lembur, 
                              tad.no_fkb, 
                              tad.kode_barcode, 
                              tad.fisik_barang, 
                              tad.tgl_register,
                              tad.kode_blok,
                              tah.id_posting,
                              gdb.t_lain as t_lain,
                              gdb.p_lain as p_lain
                              FROM payroll.TRANSAKSI_AKTIFITAS_HEADING tah 
                              RIGHT JOIN payroll.TRANSAKSI_AKTIFITAS_DETAIL tad ON tah.KODE_PT = tad.KODE_PT AND tah.NPK_MANDOR = tad.NPK_MANDOR AND tah.TGL_REGISTER = tad.TGL_REGISTER 
                              INNER JOIN payroll.MASTER_BIODATA mb ON tad.NO_NPK = mb.NO_NPK
                              LEFT JOIN payroll.gaji_detail gdb ON tad.NO_NPK = gdb.NO_NPK and tah.kode_pt = gdb.kode_pt
                              WHERE tah.KODE_PT = '".$data['site']."' AND (tah.FLAG='2' OR tah.FLAG='3') ".$where."
                              ORDER by mb.nama");
    
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function getRUSecond($data){
    $arrayFirstLvl = array();
    $arraySecondLvl = array();
    $arrayThirdLvl = array();
    $arrayContainer = array();
    $where1 = "";
    if($data['mandor'] != "") {
      $where1 .= " and smh.npk_mandor = '".$data['mandor']."'";
    }

    if($data['status'] != "") {
      $where1 .= " and smh.status_gaji = '".$data['status']."'";
    }

    if($data['dept'] != "8") {
      $where1 .= " and smh.kode_dept = '".$data['dept']."'";
    }

    if($data['npk'] != "") {
      $where1 .= " and smd.no_npk = '".$data['npk']."'";
    }

    if($data['nama'] != "") {
      $where1 .= " and mb2.nama = '".$data['nama']."'";
    }

    if($data['gender'] != "3") {
      $where1 .= " and mb.jenis_kelamin = '".$data['gender']."'";
    }

    if($data['date1'] != "" && $data['date2'] != "") {
      $data['date1'] = str_replace('/','-',$data['date1']);
      $data['date2'] = str_replace('/','-',$data['date2']);

      $where1 .= " and (date(tad.tgl_register) between '".$data['date1']."' and '".$data['date2']."')";
    }

    if ($data['status'] != 1) {
      if($data['kd_act'] != "") {
        $where1 .= " and tad.kode_activity = '".$data['kd_act']."'";
      }

      if($data['block'] != "") {
        if (strpos($data['block'],'*') !== false) {
          $blok = substr($data['block'], 0, 2);
          $where .= " and tad.kode_blok LIKE '".$blok."%'";
        }else{
          $where .= " and tad.kode_blok = '".$data['block']."'";
        }
      }

      if($data['nama_act'] != "") {
        $where1 .= " and tad.nama_pekerjaan = '".$data['nama_act']."'";
      }
    }
    
    if($data['user'] != "") {
      $where1 .= " and tah.id_posting = '".$data['user']."'";
    }

    // if ($data['status'] == 1 && $data['tipe'] != 2) {
    //   $query = $this->db->query("SELECT smh.kode_pt,
    //                             smh.npk_mandor,
    //                             mb.nama,
    //                             smh.kode_dept
    //                             FROM payroll.setup_mandor_detail smd
    //                             INNER JOIN payroll.setup_mandor_heading smh on smd.kode_pt = smh.kode_pt and smd.npk_mandor = smh.npk_mandor
    //                             INNER JOIN payroll.transaksi_aktifitas_detail_bulanan tad on smd.kode_pt = tad.kode_pt  and smd.no_npk = tad.no_npk
    //                             INNER JOIN payroll.transaksi_aktifitas_heading tah on tad.kode_pt = tah.kode_pt  and tad.npk_mandor = tah.npk_mandor and tad.tgl_register = tah.tgl_register
    //                             INNER JOIN payroll.master_biodata mb on smd.npk_mandor = mb.no_npk
    //                             INNER JOIN payroll.master_biodata mb2 on smd.no_npk = mb2.no_npk
    //                             WHERE smd.kode_pt = '".$data['site']."' and tah.flag = '2' ".$where1."
    //                             GROUP BY smh.npk_mandor,smh.kode_pt,mb.nama,smh.kode_dept
    //                             ORDER BY mb.nama"); 
    //   //return false;
    // }else
    {
      $query = $this->db->query("SELECT smh.kode_pt,
                                smh.npk_mandor,
                                mb.nama,
                                smh.kode_dept
                                FROM payroll.setup_mandor_detail smd
                                INNER JOIN payroll.setup_mandor_heading smh on smd.kode_pt = smh.kode_pt and smd.npk_mandor = smh.npk_mandor
                                INNER JOIN payroll.transaksi_aktifitas_detail tad on smd.kode_pt = tad.kode_pt  and smd.no_npk = tad.no_npk
                                INNER JOIN payroll.transaksi_aktifitas_heading tah on tad.kode_pt = tah.kode_pt  and tad.npk_mandor = tah.npk_mandor and tad.tgl_register = tah.tgl_register
                                INNER JOIN payroll.master_biodata mb on smd.npk_mandor = mb.no_npk
                                INNER JOIN payroll.master_biodata mb2 on smd.no_npk = mb2.no_npk
                                WHERE smd.kode_pt = '".$data['site']."' and tah.flag = '2' ".$where1."
                                GROUP BY smh.npk_mandor,smh.kode_pt,mb.nama,smh.kode_dept
                                ORDER BY mb.nama");
      
      $result = $query->result();
      $arrayFirstLvl = $result;
      foreach ($result as  $value) {
        $where2 = "";
        if($data['npk'] != "") {
          $where2 .= " and smd.no_npk = '".$data['npk']."'";
        }

        if($data['nama'] != "") {
          $where2 .= " and mb2.nama = '".$data['nama']."'";
        }

        if($data['gender'] != "3") {
          $where2 .= " and mb.jenis_kelamin = '".$data['gender']."'";
        }

        if($data['date1'] != "" && $data['date2'] != "") {
          $data['date1'] = str_replace('/','-',$data['date1']);
          $data['date2'] = str_replace('/','-',$data['date2']);

          //$where2 .= " and (date(tad.tgl_register) between '".$data['date1']."' and '".$data['date2']."')";
        }

        if ($data['status'] != 1) {
          if($data['kd_act'] != "") {
            $where2 .= " and tad.kode_activity = '".$data['kd_act']."'";
          }

          if($data['block'] != "") {
            if (strpos($data['block'],'*') !== false) {
              $blok = substr($data['block'], 0, 2);
              $where .= " and tad.kode_blok LIKE '".$blok."%'";
            }else{
              $where .= " and tad.kode_blok = '".$data['block']."'";
            }
          }

          if($data['nama_act'] != "") {
            $where2 .= " and tad.nama_pekerjaan = '".$data['nama_act']."'";
          }
        }
        
        if($data['user'] != "") {
          $where2 .= " and tah.id_posting = '".$data['user']."'";
        }

        $query2 = $this->db->query("SELECT smd.no_npk,
                          smd.npk_mandor,
                          mb.nama
                          FROM payroll.setup_mandor_detail smd
                          INNER JOIN payroll.setup_mandor_heading smh on smd.kode_pt = smh.kode_pt and smd.npk_mandor = smh.npk_mandor
                          INNER JOIN payroll.transaksi_aktifitas_detail tad on smd.kode_pt = tad.kode_pt  and smd.no_npk = tad.no_npk
                          INNER JOIN payroll.transaksi_aktifitas_heading tah on tad.kode_pt = tah.kode_pt  and tad.npk_mandor = tah.npk_mandor and tad.tgl_register = tah.tgl_register
                          INNER JOIN payroll.master_biodata mb on smd.no_npk = mb.no_npk
                          WHERE smh.kode_pt = '".$data['site']."' and tah.flag = '2' and smd.npk_mandor = '".$value->npk_mandor."' ".$where2."
                          GROUP BY smd.no_npk, smd.npk_mandor, mb.nama
                          ORDER by mb.nama");

        $result2 = $query2->result();
        //array_push($arraySecondLvl, ['second_level' => $result2]);
        $arraySecondLvl = $result2;
        foreach ($result2 as $value2) {  
          $where3 = "";
          if($data['date1'] != "" && $data['date2'] != "") {
            $data['date1'] = str_replace('/','-',$data['date1']);
            $data['date2'] = str_replace('/','-',$data['date2']);

            $where3 .= " and (date(tad.tgl_register) between '".$data['date1']."' and '".$data['date2']."')";
          }

          if ($data['tipe'] == 2) {
            $query3 = $this->db->query("SELECT tad.no_npk,
                                    tad.npk_mandor,
                                    mb.nama,
                                    mb.GAJI_POKOK, 
                                    tad.HK,
                                    tad.kode_activity,
                                    tad.nama_pekerjaan,
                                    tad.nilai_hk,
                                    tad.fisik_hasil, 
                                    tad.satuan,
                                    tad.premi, 
                                    tad.t_jabatan, 
                                    tad.t_makan, 
                                    tad.puding, 
                                    tad.lembur, 
                                    tad.no_fkb, 
                                    tad.kode_barcode, 
                                    tad.fisik_barang, 
                                    tad.tgl_register,
                                    tad.kode_blok,
                                    tah.id_posting
                                    FROM payroll.transaksi_aktifitas_detail tad
                                    inner join payroll.transaksi_aktifitas_heading tah on tad.kode_pt = tah.kode_pt and tad.tgl_register = tah.tgl_register and tad.npk_mandor = tah.npk_mandor
                                    inner join payroll.master_biodata mb on tad.no_npk = mb.no_npk
                                    WHERE tad.kode_pt = '".$data['site']."' and tah.flag = '2' and tad.no_npk = '".$value2->no_npk."' ".$where3."
                                    GROUP BY tad.no_npk, 
                                    tad.npk_mandor,
                                    mb.nama, 
                                    mb.GAJI_POKOK, 
                                    tad.HK, 
                                    tad.kode_activity,
                                    tad.nama_pekerjaan,
                                    tad.nilai_hk,
                                    tad.fisik_hasil,
                                    tad.satuan,
                                    tad.premi, 
                                    tad.t_jabatan, 
                                    tad.t_makan, 
                                    tad.puding, 
                                    tad.lembur, 
                                    tad.no_fkb, 
                                    tad.kode_barcode, 
                                    tad.fisik_barang, 
                                    tad.tgl_register,
                                    tad.kode_blok,
                                    tah.id_posting
                                    ORDER by mb.nama,tad.tgl_register");
          }else{
            $que = "";
            if ($data['tipe'] == 3) {
              $que = "inner join temp_anggota_kerja_bulanan_aktifitas takba on mb.no_npk = takba.no_npk";
            }else if($data['tipe'] == 4) {
              $que = "left join temp_anggota_kerja_bulanan_aktifitas takba on mb.no_npk = takba.no_npk";
            }

            $where5 = "";
            if($data['mandor'] != "") {
              $where5 .= " and tad.npk_mandor = '".$data['mandor']."'";
            }

            if($data['date1'] != "" && $data['date2'] != "") {
              $data['date1'] = str_replace('/','-',$data['date1']);
              $data['date2'] = str_replace('/','-',$data['date2']);
              $where5 .= " and (date(tad.tgl_register) between '".$data['date1']."' and '".$data['date2']."')";
            }

            if($data['status'] != "") {
              $where5.= " and mb.status_gaji = '".$data['status']."'";
            }

            $this->db->trans_start();
            $query4 = $this->db->query("SELECT tad.KODE_PT, 
                                        Count(1) AS HARI, 
                                        tad.NO_NPK, 
                                        mb.GAJI_POKOK INTO TEMP temp_anggota_kerja_bulanan_aktifitas
                                        FROM payroll.transaksi_aktifitas_detail tad
                                        INNER JOIN payroll.master_biodata mb ON tad.NO_NPK = mb.NO_NPK
                                        WHERE tad.kode_absen = 'K' and mb.gaji_pokok > 0 ".$where5." 
                                        GROUP BY tad.kode_pt, tad.NO_NPK, mb.GAJI_POKOK ");

            $query3 = $this->db->query("SELECT tad.no_npk,
                                    tad.npk_mandor,
                                    mb.nama,
                                    mb.GAJI_POKOK, 
                                    tad.HK,
                                    tad.kode_activity,
                                    tad.nama_pekerjaan,
                                    tad.nilai_hk,
                                    tad.fisik_hasil, 
                                    tad.satuan,
                                    tad.premi, 
                                    tad.t_jabatan, 
                                    tad.t_makan, 
                                    tad.puding, 
                                    tad.lembur, 
                                    tad.no_fkb, 
                                    tad.kode_barcode, 
                                    tad.fisik_barang, 
                                    tad.tgl_register,
                                    tad.kode_blok,
                                    tah.id_posting,
                                    (takba.gaji_pokok/takba.hari) as perhari
                                    FROM payroll.transaksi_aktifitas_detail tad
                                    inner join payroll.transaksi_aktifitas_heading tah on tad.kode_pt = tah.kode_pt and tad.tgl_register = tah.tgl_register and tad.npk_mandor = tah.npk_mandor
                                    inner join payroll.master_biodata mb on tad.no_npk = mb.no_npk
                                    ".$que."
                                    WHERE tad.kode_pt = '".$data['site']."' and tah.flag = '2' and tad.no_npk = '".$value2->no_npk."' ".$where3."
                                    GROUP BY tad.no_npk, 
                                    tad.npk_mandor,
                                    mb.nama, 
                                    mb.GAJI_POKOK, 
                                    tad.HK, 
                                    tad.kode_activity,
                                    tad.nama_pekerjaan,
                                    tad.nilai_hk,
                                    tad.fisik_hasil,
                                    tad.satuan,
                                    tad.premi, 
                                    tad.t_jabatan, 
                                    tad.t_makan, 
                                    tad.puding, 
                                    tad.lembur, 
                                    tad.no_fkb, 
                                    tad.kode_barcode, 
                                    tad.fisik_barang, 
                                    tad.tgl_register,
                                    tad.kode_blok,
                                    tah.id_posting,
                                    takba.gaji_pokok,
                                    takba.hari
                                    ORDER by mb.nama,tad.tgl_register");

              $query5 = $this->db->query("DROP TABLE IF EXISTS temp_anggota_kerja_bulanan_aktifitas");
              $this->db->trans_complete();
          }
          
          $result3 = $query3->result();
          array_push($arrayThirdLvl,$result3);
        }
      }
       $arrayContainer = array('first' => $arrayFirstLvl, 'second' => $arraySecondLvl, 'third' => $arrayThirdLvl);
    }
    if (count($arrayContainer['first'])>0) {
      return $arrayContainer;
    }else{
      return false;
    }
  }

  public function getRUSSecondLevel($data){
      $where = "";
      if($data['mandor'] != "") {
        $where .= " and smh.npk_mandor = '".$data['mandor']."'";
      }

      if($data['status'] != "") {
        $where .= " and smh.status_gaji = '".$data['status']."'";
      }

      if($data['dept'] != "8") {
        $where .= " and smh.kode_dept = '".$data['dept']."'";
      }

      if($data['npk'] != "") {
        $where .= " and smd.no_npk = '".$data['npk']."'";
      }

      if($data['nama'] != "") {
        $where .= " and mb.nama = '".$data['nama']."'";
      }

      if($data['gender'] != "3") {
        $where .= " and mb.jenis_kelamin = '".$data['gender']."'";
      }

      if($data['date1'] != "" && $data['date2'] != "") {
        $data['date1'] = str_replace('/','-',$data['date1']);
        $data['date2'] = str_replace('/','-',$data['date2']);

        $where .= " and (date(tad.tgl_register) between '".$data['date1']."' and '".$data['date2']."')";
      }

      if ($data['status'] != 1) {
        if($data['kd_act'] != "") {
          $where .= " and tad.kode_activity = '".$data['kd_act']."'";
        }

        if($data['block'] != "") {
          if (strpos($data['block'],'*') !== false) {
            $blok = substr($data['block'], 0, 2);
            $where .= " and tad.kode_blok LIKE '".$blok."%'";
          }else{
            $where .= " and tad.kode_blok = '".$data['block']."'";
          }
        }

        if($data['nama_act'] != "") {
          $where .= " and tad.nama_pekerjaan = '".$data['nama_act']."'";
        }

        if($data['user'] != "") {
          $where .= " and tah.id_posting = '".$data['user']."'";
        }
        $query = $this->db->query("SELECT smd.no_npk,
                            smd.npk_mandor,
                            mb.nama
                            FROM payroll.setup_mandor_detail smd
                            INNER JOIN payroll.setup_mandor_heading smh on smd.kode_pt = smh.kode_pt and smd.npk_mandor = smh.npk_mandor
                            INNER JOIN payroll.transaksi_aktifitas_detail tad on smd.kode_pt = tad.kode_pt  and smd.no_npk = tad.no_npk
                            INNER JOIN payroll.transaksi_aktifitas_heading tah on tad.kode_pt = tah.kode_pt  and tad.npk_mandor = tah.npk_mandor and tad.tgl_register = tah.tgl_register
                            INNER JOIN payroll.master_biodata mb on smd.no_npk = mb.no_npk
                            WHERE smh.kode_pt = '".$data['site']."' and tah.flag = '2' ".$where."
                            GROUP BY smd.no_npk, smd.npk_mandor, mb.nama
                            ORDER by mb.nama");
        if ($query->num_rows() > 0) {
          return $query->result();
        } else {
          return false;
        }
      }else{
        return false;
      }
  }

  public function getRUSThirdLevel($data){
    $where = "";
    if($data['mandor'] != "") {
      $where .= " and smh.npk_mandor = '".$data['mandor']."'";
    }

    if($data['status'] != "") {
      $where .= " and smh.status_gaji = '".$data['status']."'";
    }

    if($data['dept'] != "8") {
      $where .= " and smh.kode_dept = '".$data['dept']."'";
    }

    if($data['npk'] != "") {
      $where .= " and smd.no_npk = '".$data['npk']."'";
    }

    if($data['nama'] != "") {
      $where .= " and mb.nama = '".$data['nama']."'";
    }

    if($data['gender'] != "3") {
      $where .= " and mb.jenis_kelamin = '".$data['gender']."'";
    }

    if($data['date1'] != "" && $data['date2'] != "") {
      $data['date1'] = str_replace('/','-',$data['date1']);
      $data['date2'] = str_replace('/','-',$data['date2']);

      $where .= " and (date(tad.tgl_register) between '".$data['date1']."' and '".$data['date2']."')";
    }

    if ($data['status'] != 1) {
      if($data['kd_act'] != "") {
        $where .= " and tad.kode_activity = '".$data['kd_act']."'";
      }

      if($data['block'] != "") {
        if (strpos($data['block'],'*') !== false) {
          $blok = substr($data['block'], 0, 2);
          $where .= " and tad.kode_blok LIKE '".$blok."%'";
        }else{
          $where .= " and tad.kode_blok = '".$data['block']."'";
        }
      }

      if($data['nama_act'] != "") {
        $where .= " and tad.nama_pekerjaan = '".$data['nama_act']."'";
      }

      if($data['user'] != "") {
        $where .= " and tah.id_posting = '".$data['user']."'";
      }
      $query = $this->db->query("SELECT smd.no_npk,
                                smd.npk_mandor,
                                mb.nama,
                                smh.kode_blok,
                                tah.id_posting,
                                mb.GAJI_POKOK, 
                                tad.HK,
                                tad.kode_activity,
                                tad.nama_pekerjaan,
                                tad.nilai_hk,
                                tad.fisik_hasil, 
                                tad.satuan,
                                tad.premi, 
                                tad.t_jabatan, 
                                tad.t_makan, 
                                tad.puding, 
                                tad.lembur, 
                                tad.no_fkb, 
                                tad.kode_barcode, 
                                tad.fisik_barang, 
                                tad.tgl_register
                                FROM payroll.setup_mandor_detail smd
                                INNER JOIN payroll.setup_mandor_heading smh on smd.kode_pt = smh.kode_pt and smd.npk_mandor = smh.npk_mandor
                                INNER JOIN payroll.transaksi_aktifitas_detail tad on smd.kode_pt = tad.kode_pt  and smd.no_npk = tad.no_npk
                                INNER JOIN payroll.transaksi_aktifitas_heading tah on tad.kode_pt = tah.kode_pt  and tad.npk_mandor = tah.npk_mandor and tad.tgl_register = tah.tgl_register
                                INNER JOIN payroll.master_biodata mb on smd.no_npk = mb.no_npk
                                WHERE smh.kode_pt = '".$data['site']."' and tah.flag = '2' ".$where."
                                GROUP BY smd.no_npk, 
                                smd.npk_mandor,
                                mb.nama, 
                                smh.kode_blok, 
                                tah.id_posting, 
                                mb.GAJI_POKOK, 
                                tad.HK, 
                                tad.kode_activity,
                                tad.nama_pekerjaan,
                                tad.nilai_hk,
                                tad.fisik_hasil,
                                tad.satuan,
                                tad.premi, 
                                tad.t_jabatan, 
                                tad.t_makan, 
                                tad.puding, 
                                tad.lembur, 
                                tad.no_fkb, 
                                tad.kode_barcode, 
                                tad.fisik_barang, 
                                tad.tgl_register
                                ORDER by mb.nama");
      if ($query->num_rows() > 0) {
        return $query->result();
      } else {
        return false;
      }
    }else{
      return false;
    }
  }

    public function get_footer_upah($data){
      $where = "";
      if($data['mandor'] != "") {
        $where .= " and tad.npk_mandor = '".$data['mandor']."'";
      }

      if($data['status'] != "") {
        $where .= " and tah.status_gaji = '".$data['status']."'";
      }

      if($data['dept'] != "8") {
        $where .= " and tah.kode_dept = '".$data['dept']."'";
      }

      if($data['npk'] != "") {
        $where .= " and tad.no_npk = '".$data['npk']."'";
      }

      if($data['nama'] != "") {
        $where .= " and mb.nama = '".$data['nama']."'";
      }

      if($data['gender'] != "3") {
        $where .= " and mb.jenis_kelamin = '".$data['gender']."'";
      }

      if($data['date1'] != "" && $data['date2'] != "") {
        $data['date1'] = str_replace('/','-',$data['date1']);
        $data['date2'] = str_replace('/','-',$data['date2']);

        $where .= " and (date(tad.tgl_register) between '".$data['date1']."' and '".$data['date2']."')";
      }

      if ($data['status'] != 1) {
        if($data['kd_act'] != "") {
          $where .= " and tad.kode_activity = '".$data['kd_act']."'";
        }

        if($data['block'] != "") {
          if (strpos($data['block'],'*') !== false) {
            $blok = substr($data['block'], 0, 2);
            $where .= " and tad.kode_blok LIKE '".$blok."%'";
          }else{
            $where .= " and tad.kode_blok = '".$data['block']."'";
          }
        }

        if($data['nama_act'] != "") {
          $where .= " and tad.nama_pekerjaan = '".$data['nama_act']."'";
        }
      }
      
      if($data['user'] != "") {
        $where .= " and tah.id_posting = '".$data['user']."'";
      }

      $query = $this->db->query("SELECT mb.GAJI_POKOK AS gpok, 
                                  Sum(tad.HK) AS HK, 
                                  Sum(tad.NILAI_HK) AS NILAI_HK, 
                                  sum(tad.nilai_hk)+mb.GAJI_POKOK AS GAJI, 
                                  Sum(tad.FISIK_HASIL) AS FISIK_HASIL, 
                                  Sum(tad.PUDING) AS PUDING, 
                                  Sum(tad.PREMI) AS PREMI, 
                                  Sum(tad.LEMBUR) AS LEMBUR, 
                                  Sum(tad.T_MAKAN) AS T_MAKAN, 
                                  Sum(tad.T_JABATAN) AS T_JABATAN, 
                                  mb.p_pinjaman, 
                                  mb.p_sp , 
                                  mb.p_kop, 
                                  mb.p_makan 
                                  FROM payroll.TRANSAKSI_AKTIFITAS_HEADING tah 
                                  RIGHT JOIN payroll.TRANSAKSI_AKTIFITAS_DETAIL tad ON tah.KODE_PT = tad.KODE_PT AND tah.NPK_MANDOR = tad.NPK_MANDOR AND tah.TGL_REGISTER = tad.TGL_REGISTER 
                                  INNER JOIN payroll.MASTER_BIODATA mb ON tad.NO_NPK = mb.NO_NPK 
                                  WHERE tah.FLAG='2' ".$where."
                                  GROUP BY tah.kode_pt,mb.GAJI_POKOK,mb.p_pinjaman, mb.p_sp , mb.p_kop, mb.p_makan
                                  HAVING tah.KODE_PT = '".$data['site']."'
                                  LIMIT 1");
      
      if ($query->num_rows() > 0) {
        return $query->result();
      } else {
        return false;
      }
    }

    

    public function allBio($data){
      $where = "";
      $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
      if ($data['site'] != ""){
        if(strlen($where) > 0){
          $where .= " and ";
        }else{
          $where .= " where ";
        }
          $where .=" a.kode_pt = '".$data['site']."'";
      }else if ($this->session->userdata['session_hak']['is_admin'] != 't') {
         if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .= " a.kode_pt in (".$arrayTxt.")";
      }
      
      if ($data['lokasi'] != ""){
        if(strlen($where) > 0){
          $where .= " and ";
        }else{
          $where .= " where ";
        }
          $where .="a.lokasi = '".$data['lokasi']."'";
      }
      if ( $data['departemen'] != ""){
        if(strlen($where) > 0){
          $where .= " and ";
        }else{
          $where .= " where ";
        }
          $where .="a.dept = '".$data['departemen']."'";
      }
      if ($data['npk']!= ""){
        if(strlen($where) > 0){
          $where .= " and ";
        }else{
          $where .= " where ";
        }
          $where .="a.no_npk = '".$data['npk']."'";
      }
      if ($data['npk_mandor'] != ""){
        if(strlen($where) > 0){
            $where .= " and ";
        }else{
          $where .= " where ";
        }
          $where .="a.npk_mandor = '".$data['npk_mandor']."'";
      }    
      if ($data['status_aktif'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
          $where .= " where ";
          }
          if ($data['status_aktif']  == '1'){
              $where .="a.tgl_keluar is null";
          }else{
              $where .="a.tgl_keluar is not null";
          }
      }
      if ($data['nama'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
          $where .= " where ";
          }
            $where .="a.nama = '".$data['nama']."'";
          
      }
      if ($data['no_ktp'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="a.no_ktp = '".$data['no_ktp']."'";
          
      }
      if ($data['status'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="a.status_gaji = '".$data['status']."'";
          
      }
      if ($data['jk'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="a.jenis_kelamin = '".$data['jk']."'";
          
      }
      if ($data['bag'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="a.bagian = '".$data['bag']."'";
          
      }
      if ($data['tpt_lahir'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="a.tempat_lahir = '".$data['tpt_lahir']."'";
          
      }
      if ($data['status_karyawan'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="a.status_karyawan = '".$data['status_karyawan']."'";
          
      }
      if ($data['telpon'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="a.telpon = '".$data['telpon']."' or hp ='".$data['telpon']."'";
          
      }
      // if ($data['umur_awal'] != "" || $data['umur_akhir'] != ""){
      //     if(strlen($where) > 0){
      //       $where .= " and ";
      //     }else{
      //       $where .= " where ";
      //     }
      //       $where .="(EXTRACT(YEAR FROM age(A .tgl_lahir))*12 + EXTRACT (MONTH FROM age(A .tgl_lahir)))/12 BETWEEN '".$data['umur_awal']."' AND '".$data['umur_akhir']."'";       
      // }
      // if ($data['kerja_awal'] != "" || $data['kerja_akhir'] != ""){
      //     if(strlen($where) > 0){
      //       $where .= " and ";
      //     }else{
      //       $where .= " where ";
      //     }
      //       $where .="(EXTRACT(YEAR FROM age(A .tgl_masuk))*12 + EXTRACT (MONTH FROM age(A .tgl_masuk)))/12 BETWEEN '".$data['kerja_awal']."' AND '".$data['kerja_akhir']."'";         
      // }
      if ($data['status_foto'] != ""){
        if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
          if ($data['status_foto']  == '1'){
              $where .="a.foto is not null";
          }else{
              $where .="a.foto is null";
          }
      }
      $query = $this->db->query("select a.*,b.nama_pt,
                                mo1.nama_organisasi as nama_direktorat,
                                mo2.nama_organisasi as nama_divisi,
                                mo3.nama_organisasi as nama_dept,
                                mo4.nama_organisasi as nama_bagian,
                                mo5.nama_organisasi as nama_golongan,
                                to_char(a.tgl_masuk,'DD/MM/YYYY') as tgl_masuk,to_char(a.tgl_lahir,'DD/MM/YYYY') as tgl_lahir,
                                mo6.nama_organisasi as nama_jabatan,
                                EXTRACT(YEAR from age(a.tgl_lahir)) as umur_tahun,
                                EXTRACT(MONTH from age(a.tgl_lahir)) as umur_bulan,
                                EXTRACT(YEAR from age(a.tgl_masuk)) as lama_kerja_tahun,
                                EXTRACT(MONTH from age(a.tgl_masuk)) as lama_kerja_bulan from payroll.master_biodata a
                                inner join accounting.tperusahaan b on a.kode_pt = b.kode_pt
                                LEFT JOIN payroll.master_kelompok_organisasi mo1 ON a.direktorat = mo1.kode_organisasi AND mo1.kelompok_organisasi = '1'
                                LEFT JOIN payroll.master_kelompok_organisasi mo2 ON a.divisi = mo2.kode_organisasi AND mo2.kelompok_organisasi = '2'
                                LEFT JOIN (select kode_organisasi,nama_organisasi from payroll.master_kelompok_organisasi where kelompok_organisasi='3' GROUP BY nama_organisasi,kode_organisasi)
                                            mo3 ON a.kode_dept = mo3.kode_organisasi 
                                LEFT JOIN payroll.master_kelompok_organisasi mo4 ON a.kode_bagian = mo4.kode_organisasi AND mo4.kelompok_organisasi = '4'
                                LEFT JOIN payroll.master_kelompok_organisasi mo5 ON a.golongan = mo5.kode_organisasi AND mo5.kelompok_organisasi = '5'
                                LEFT JOIN payroll.master_kelompok_organisasi mo6 ON a.bagian = mo6.kode_organisasi AND mo6.kelompok_organisasi = '6'
                                ".$where."
                                order by a.no_npk"); 

      if ($query->num_rows() > 0) {
        return $query->result();
      } else {
        return false;
      }
      
    }

  public function getSlipGaji($data){
    $where = "";
    if($data['mandor'] != "") {
      $where .= " and mb.npk_mandor = '".$data['mandor']."'";
    }

    if($data['status'] != "") {
      $where .= " and gh.status_gaji = '".$data['status']."'";
    }

    if($data['dept'] != "8") {
      $where .= " and mb.dept = '".$data['dept']."'";
    }

    if($data['npk'] != "") {
      $where .= " and gdb.no_npk = '".$data['npk']."'";
    }

    if($data['nama'] != "") {
      $where .= " and mb.nama = '".$data['nama']."'";
    }

    if($data['gender'] != "3") {
      $where .= " and mb.jenis_kelamin = '".$data['gender']."'";
    }

    if($data['date1'] != "" && $data['date2'] != "") {
      $data['date1'] = str_replace('/','-',$data['date1']);
      $data['date2'] = str_replace('/','-',$data['date2']);

      $where .= " and (date(gh.PERIODE_AWAL) = '".$data['date1']."' and  date(gh.PERIODE_AKHIR) ='".$data['date2']."')";
    }

    $query = $this->db->query("SELECT gdb.KODE_PT, 
                              gdb.NO_BA, 
                              gdb.NO_NPK, 
                              mb.BAGIAN, 
                              gdb.GAJI_POKOK, 
                              gdb.T_JABATAN, 
                              gdb.T_MAKAN, 
                              gdb.T_JMKK, 
                              gdb.T_JHT, 
                              gdb.LEMBUR, 
                              gdb.P_PINJAMAN, 
                              gdb.SD_PINJAMAN, 
                              gdb.P_SP, 
                              gdb.P_KOP, 
                              gdb.P_MAKAN, 
                              gdb.P_JMKK, 
                              gdb.P_JHT, 
                              gdb.TOTAL, 
                              mb.NAMA AS NAMA_ANGGOTA, 
                              mb.NPK_MANDOR AS NPK_MANDOR, 
                              gh.PERIODE_AWAL, 
                              gh.PERIODE_AKHIR, 
                              gdb.T_JKK_PRS, 
                              gdb.T_JKM_PRS, 
                              gdb.T_JHT_PRS, 
                              gdb.T_JKS_PRS, 
                              gdb.T_JP_PRS, 
                              gdb.P_JKK_PRS,
                              gdb.P_JKM_PRS, 
                              gdb.P_JHT_PRS, 
                              gdb.P_JKS_PRS,
                              gdb.P_JP_PRS,
                              gdb.P_JP_KRY, 
                              gdb.P_JKS_KRY, 
                              gdb.P_JHT_KRY, 
                              mb.T_JKK_PRS AS PERSEN_T_JKK_PRS, 
                              mb.T_JKM_PRS AS PERSEN_T_JKM_PRS, 
                              mb.T_JHT_PRS AS PERSEN_T_JHT_PRS, 
                              mb.T_JKS_PRS AS PERSEN_T_JKS_PRS, 
                              mb.T_JP_PRS AS PERSEN_T_JP_PRS, 
                              mb.P_JKK_PRS AS PERSEN_P_JKK_PRS, 
                              mb.P_JKM_PRS AS PERSEN_P_JKM_PRS, 
                              mb.P_JHT_PRS AS PERSEN_P_JHT_PRS, 
                              mb.P_JKS_PRS AS PERSEN_P_JKS_PRS,
                              mb.P_JP_PRS AS PERSEN_P_JP_PRS, 
                              mb.P_JP_KRY AS PERSEN_P_JP_KRY,
                              mb.P_JKS_KRY AS PERSEN_P_JKS_KRY, 
                              mb.P_JHT_KRY AS PERSEN_P_JHT_KRY,
                              gdb.t_transport,
                              gdb.t_lain as t_lain,
                              gdb.p_lain as p_lain 
                              FROM (payroll.gaji_heading gh
                              INNER JOIN payroll.gaji_detail_bulanan gdb ON (gh.NO_BA = gdb.NO_BA) AND (gh.KODE_PT = gdb.KODE_PT)) 
                              INNER JOIN payroll.master_biodata mb ON gdb.NO_NPK = mb.NO_NPK
                              WHERE gdb.kode_pt = '".$data['kode_pt']."'".$where."");
      if ($query->num_rows() > 0) {
        return $query->result();
      } else {
        return false;
      }
  }

  public function getSlipPotongan($data){
    $where = "";
    if($data['mandor'] != "") {
      $where .= " and mb.npk_mandor = '".$data['mandor']."'";
    }

    // if($data['status'] != "") {
    //   $where .= " and mb.status_gaji = '".$data['status']."'";
    // }

    if($data['dept'] != "8") {
      $where .= " and mb.dept = '".$data['dept']."'";
    }

    if($data['npk'] != "") {
      $where .= " and mb.no_npk = '".$data['npk']."'";
    }

    if($data['nama'] != "") {
      $where .= " and mb.nama = '".$data['nama']."'";
    }

    if($data['gender'] != "3") {
      $where .= " and mb.jenis_kelamin = '".$data['gender']."'";
    }

    if($data['date1'] != "" && $data['date2'] != "") {
      $data['date1'] = str_replace('/','-',$data['date1']);
      $data['date2'] = str_replace('/','-',$data['date2']);

      $where .= " and (date(gh.PERIODE_AWAL) = '".$data['date1']."' and  date(gh.PERIODE_AKHIR) ='".$data['date2']."')";
    }

    // $query = $this->db->query("SELECT gh.KODE_PT,
    //                           gh.kode_npk,
    //                           mb.nama as nama_anggota,
    //                           mb.kode_bagian, 
    //                           mo4.nama_organisasi as bagian,
    //                           gh.tipe, 
    //                           gh.status, 
    //                           gh.perhitungan, 
    //                           gh.nama, 
    //                           gh.nilai
    //                           FROM payroll.biodata_tunjangan_potongan gh
    //                           LEFT JOIN payroll.master_biodata mb ON gh.kode_npk = mb.NO_NPK
    //                           LEFT JOIN payroll.master_kelompok_organisasi mo4 ON mb.kode_bagian = mo4.kode_organisasi AND mo4.kelompok_organisasi = '4'
    //                           WHERE gh.kode_pt = '".$data['kode_pt']."'".$where."");

    $query = $this->db->query("SELECT  mb.KODE_PT,  
                              mb.no_npk, mb.nama as nama_anggota, 
                              mb.kode_bagian, mo4.nama_organisasi as bagian, 
                              gh1.tipe, gh2.tipe, 
                              gh1.status, gh2.status,  
                              gh1.perhitungan as perhitungan1, gh1.nama as nama1, gh1.nilai as nilai1, 
                              gh2.perhitungan as perhitungan2, gh2.nama as nama2, gh2.nilai as nilai2,mb.gaji_pokok
                              FROM payroll.gaji_detail_bulanan gd  
                              left join payroll.gaji_heading gh on gd.no_ba=gh.no_ba
                              left join payroll.master_biodata mb on mb.kode_pt=gh.kode_pt and mb.no_npk=gd.no_npk
                              LEFT JOIN payroll.master_kelompok_organisasi mo4 ON mb.kode_bagian = mo4.kode_organisasi AND mo4.kelompok_organisasi = '4' 
                              LEFT JOIN (SELECT kode_npk, tipe, status, perhitungan, nama, nilai 
                                        FROM payroll.biodata_tunjangan_potongan WHERE tipe = '1') gh1 ON gh1.kode_npk =  mb.no_npk
                              LEFT JOIN (SELECT kode_npk, tipe, status, perhitungan, nama, nilai 
                                          FROM payroll.biodata_tunjangan_potongan WHERE tipe = '2') gh2 ON gh2.kode_npk =  mb.no_npk
                              WHERE mb.kode_pt = '".$data['kode_pt']."' AND gh1.nilai <> 0 AND gh2.nilai <> 0 ".$where."");

      if ($query->num_rows() > 0) {
        return $query->result();
      } else {
        return false;
      }
  }

  public function get_slip_bonus($data){
    $where = "";

    if($data['npk'] != "") {
      $where .= " and gh.no_npk = '".$data['npk']."'";
    }

    if($data['nama'] != "") {
      $where .= " and mb.nama = '".$data['nama']."'";
    }

    if($data['date1'] != "" && $data['date2'] != "") {
      $data['date1'] = str_replace('/','-',$data['date1']);
      $data['date2'] = str_replace('/','-',$data['date2']);

      $where .= " and (date(c.tgl_bonus) BETWEEN '".$data['date1']."' and '".$data['date2']."')";
    }

    $query = $this->db->query("SELECT *,mo4.nama_organisasi as bagian,gh.nilai as bonus
                              FROM payroll.bonus_detail gh
                              LEFT JOIN payroll.bonus_heading c ON gh.no_bonus = c.no_bonus
                              LEFT JOIN payroll.master_biodata mb ON gh.no_npk = mb.NO_NPK
                              LEFT JOIN payroll.master_kelompok_organisasi mo4 ON mb.kode_bagian = mo4.kode_organisasi AND mo4.kelompok_organisasi = '6'
                              WHERE gh.kode_pt = '".$data['kode_pt']."'".$where."");
      if ($query->num_rows() > 0) {
        return $query->result();
      } else {
        return false;
      }
  }

  

    public function firstLevelKemandoran($data){
       $where ="";
       if ($data['site_id'] != ''){
         if (strlen($where) > 0){
           $where .=" and ";
         }else{
            $where .=" where ";
         }
         $where .=" a.kode_pt = '".$data['site_id']."'"; 
       }  
       if ($data['mandor'] != ''){
         if (strlen($where) > 0){
           $where .=" and ";
         }else{
            $where .=" where ";
         }
         $where .=" a.npk_mandor = '".$data['mandor']."'"; 
       }  

       if (isset($data['statusaktifitas']) && $data['statusaktifitas'] != '') {
         if (strlen($where) > 0){
           $where .=" and ";
         }else{
            $where .=" where ";
         }
         $where .=" a.status_gaji = '".$data['statusaktifitas']."'"; 
       } 
       $query = $this->db->query("select a.kode_pt as site ,a.npk_mandor as mandor ,
                a.ket_mandor,a.kode_activity,a.kode_blok,a.kode_dept as dept,a.status_gaji as status,b.*,c.*,d.nama_activity from payroll.setup_mandor_heading a
                left join accounting.tperusahaan b on a.kode_pt=b.kode_pt
                left join payroll.master_biodata c on a.npk_mandor = c.no_npk 
                left join accounting.setup_kode_activity d on a.kode_activity = d.kode_activity and a.kode_pt=d.kode_pt
                ".$where);
      return $query->result();
    }

    public function secondLevelKemandoran($data){
        $where ="";
        if ($data['site_id'] != ''){
          if (strlen($where) > 0){
           $where .=" and ";
          }else{
            $where .=" where ";
          }
          $where .=" a.kode_pt = '".$data['site_id']."'"; 
        }  
        if ($data['mandor'] != ''){
          if (strlen($where) > 0){
            $where .=" and ";
          }else{
            $where .=" where ";
          }
          $where .=" a.npk_mandor = '".$data['mandor']."'"; 
        }  

         if (isset($data['statusaktifitas']) && $data['statusaktifitas'] != '') {
         if (strlen($where) > 0){
           $where .=" and ";
         }else{
            $where .=" where ";
         }
         $where .=" b.status_gaji = '".$data['statusaktifitas']."'"; 
       } 
        $query = $this->db->query("select a.no_npk as npk_kar
                                 ,c.nama as nama_kar,a.kode_pt,a.npk_mandor from payroll.setup_mandor_detail a
                                 left join payroll.setup_mandor_heading b on a.kode_pt=b.kode_pt and a.npk_mandor=b.npk_mandor 
                                 join payroll.master_biodata c on a.no_npk = c.no_npk ".$where);
        return $query->result();  
    }
  public function getRUExcel($data){
    $where = "";
    if($data['mandor'] != "") {
      $where .= " and tad.mandor_asal = '".$data['mandor']."'";
    }

    if($data['status'] != "") {
      $where .= " and tah.status_gaji = '".$data['status']."'";
    }

    if($data['dept'] != "8") {
      $where .= " and tah.kode_dept = '".$data['dept']."'";
    }

    if($data['npk'] != "") {
      $where .= " and tad.no_npk = '".$data['npk']."'";
    }

    if($data['nama'] != "") {
      $where .= " and mb.nama = '".$data['nama']."'";
    }

    if($data['gender'] != "3") {
      $where .= " and mb.jenis_kelamin = '".$data['gender']."'";
    }

    if($data['date1'] != "" && $data['date2'] != "") {
      $data['date1'] = str_replace('/','-',$data['date1']);
      $data['date2'] = str_replace('/','-',$data['date2']);

      $where .= " and (date(tah.TGL_REGISTER) BETWEEN '".$data['date1']."' and '".$data['date2']."')";
    }

    if($data['user'] != "") {
      $where1 .= " and tah.id_posting = '".$data['user']."'";
    }

    if($data['kd_act'] != "") {
      $where1 .= " and tad.kode_activity = '".$data['kd_act']."'";
    }

    if($data['block'] != "") {
      $where1 .= " and tad.kode_blok = '".$data['block']."'";
    }

    if($data['nama_act'] != "") {
      $where1 .= " and tad.nama_pekerjaan = '".$data['nama_act']."'";
    }

    $query = $this->db->query("SELECT tah.KODE_PT, 
                            tah.TGL_REGISTER, 
                            tad.mandor_asal, 
                            tah.STATUS_GAJI, 
                            tah.ID_POSTING, 
                            tah.KODE_DEPT, 
                            mb1.NAMA AS NAMA_MANDOR, 
                            tad.NO_NPK, 
                            mb.NAMA AS NAMA_ANGGOTA, 
                            tad.KODE_BLOK, 
                            tad.KODE_ACTIVITY, 
                            tad.NAMA_PEKERJAAN, 
                            tad.HK, 
                            mb.GAJI_POKOK, 
                            tad.NILAI_HK, 
                            case tad.NILAI_HK=0 when true then mb.GAJI_POKOK else tad.NILAI_HK end as GAJI,
                            tad.FISIK_HASIL, 
                            tad.SATUAN, 
                            tad.PREMI,
                            tad.T_JABATAN, 
                            tad.T_MAKAN,
                            tad.PUDING, 
                            tad.LEMBUR, 
                            tad.NO_FKB, 
                            tad.KODE_BARCODE,
                            tad.FISIK_BARANG, 
                            tah.FLAG,
                            tah.TOTAL,
                            gdb.t_jkk_prs as t_jkk_prs,
                            gdb.t_jkm_prs as t_jkm_prs,
                            gdb.t_jht_prs as t_jht_prs,
                            gdb.t_jks_prs as t_jks_prs,
                            gdb.p_jkk_prs as p_jkk_prs,
                            gdb.p_jkm_prs as p_jkm_prs,
                            gdb.p_jht_prs as p_jht_prs,
                            gdb.p_jks_prs as p_jks_prs,
                            gdb.p_jks_kry as p_jks_kry,
                            gdb.p_jht_kry as p_jht_kry,
                            gdb.t_lain as t_lain,
                            gdb.p_lain as p_lain,
                            gdb.pinalti as pinalti,
                            gdb.t_transport as t_transport
                            FROM ((payroll.transaksi_aktifitas_heading tah 
                            INNER JOIN payroll.transaksi_aktifitas_detail tad ON (tah.TGL_REGISTER = tad.TGL_REGISTER) AND (tah.NPK_MANDOR = tad.NPK_MANDOR) AND (tah.KODE_PT = tad.KODE_PT)) 
                            INNER JOIN payroll.master_biodata mb ON tad.NO_NPK = mb.NO_NPK) 
                            INNER JOIN payroll.master_biodata mb1 ON tad.mandor_asal = mb1.NO_NPK
                            LEFT JOIN payroll.gaji_detail_bulanan gdb ON tad.NO_NPK = gdb.NO_NPK and tah.kode_pt = gdb.kode_pt
                            WHERE  tah.kode_pt = '".$data['kode_pt']."' and tah.lokasi = '".$data['lokasi']."' AND (tah.FLAG='2' OR tah.FLAG='3') and trim(tad.mandor_asal) <> '-'".$where);
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function gaji_afdelling($no_ba){
    $no_ba = str_replace('_','/',$no_ba);
    $query=$this->db->query("select substring(kode_blok,1,2) as kode_blok 
                             from payroll.gaji_detail where no_ba='".$no_ba."' 
                             group by substring(kode_blok,1,2) 
                             order by kode_blok");
    return $query->result();
  }

  public function firstLevelPerjadin($data){
       $where ="";
       if($data['type']=='1'){
          $table="payroll.perjalanan_dinas_heading";
          $join="a.no_dl";
       }else{
        $table="payroll.deklarasi_dinas_heading";
        $join="a.no_deklarasi";
       }
       if (isset($data['no_dl']) && $data['no_dl'] != ''){
         if (strlen($where) > 0){
           $where .=" and ";
         }else{
            $where .=" where ";
         }
         $where .=" a.no_dl = '".$data['no_dl']."'"; 
       }
       if (isset($data['no_deklarasi']) && $data['no_deklarasi'] != ''){
         if (strlen($where) > 0){
           $where .=" and ";
         }else{
            $where .=" where ";
         }
         $where .=" a.no_deklarasi = '".$data['no_deklarasi']."'"; 
       }    
       $query = $this->db->query("select a.* ,to_char(a.tgl_transaksi,'DD/MM/YYYY') as tgl_transaksi ,
                                  to_char(a.tgl_awal,'DD/MM/YYYY') as tgl_awal ,
                                  to_char(a.tgl_akhir,'DD/MM/YYYY') as tgl_akhir ,
                                  d.nama as nama_karyawan ,c.nama as nama_atasan,
                                  b.nama as nama_npk1,c.nama as nama_npk2,d.nama as nama_npk3,
                                  i.nama_organisasi as jabatan1,j.nama_organisasi as jabatan2,k.nama_organisasi as jabatan3,
                                  m.id_approval as id_approval1,n.id_approval as id_approval2,o.id_approval as id_approval3,
                                  to_char(m.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(n.tgl_approval,'DD/MM/YYYY') as tgl_approval2,to_char(o.tgl_approval,'DD/MM/YYYY') as tgl_approval3
                                  from ".$table." a
                                  left join payroll.master_biodata b on a.kode_npk1=b.no_npk 
                                  left join payroll.master_biodata c on a.npk_atasan=c.no_npk
                                  left join payroll.master_biodata d on a.no_npk=d.no_npk

                                  left join payroll.master_kelompok_organisasi i on b.bagian=i.kode_organisasi and i.kelompok_organisasi='6'
                                  left join payroll.master_kelompok_organisasi j on c.bagian=j.kode_organisasi and j.kelompok_organisasi='6'
                                  left join payroll.master_kelompok_organisasi k on d.bagian=k.kode_organisasi and k.kelompok_organisasi='6'
                             

                                  left join approval m on m.no_transaksi=".$join." and m.no_npk=a.kode_npk1
                                  left join approval n on n.no_transaksi=".$join." and n.no_npk=a.npk_atasan
                                  left join approval o on o.no_transaksi=".$join." and o.no_npk=a.no_npk
                          



                                  ".$where);
      return $query->result();
  }
  public function secondLevelPerjadin($data){
       $where ="";
       if($data['type']=='1'){
          $table="payroll.perjalanan_dinas_detail";
       }else{
        $table="payroll.deklarasi_dinas_detail";
       }
       if (isset($data['no_dl']) && $data['no_dl'] != ''){
         if (strlen($where) > 0){
           $where .=" and ";
         }else{
            $where .=" where ";
         }
         $where .=" a.no_dl = '".$data['no_dl']."'"; 
       }  
       if (isset($data['no_deklarasi']) && $data['no_deklarasi'] != ''){
         if (strlen($where) > 0){
           $where .=" and ";
         }else{
            $where .=" where ";
         }
         $where .=" a.no_deklarasi = '".$data['no_deklarasi']."'"; 
       }  
       $query = $this->db->query("select a.kode_kelompok,b.nama_kelompok from ".$table." a
                                  left join payroll.master_kelompok_item_dl b on a.kode_kelompok=b.kode_kelompok
                                  ".$where."
                                  group by a.kode_kelompok,b.nama_kelompok");
      return $query->result();
  }

  public function thirdLevelPerjadin($data){
       $where ="";
       if($data['type']=='1'){
          $table="payroll.perjalanan_dinas_detail";
       }else{
        $table="payroll.deklarasi_dinas_detail";
       }
       if (isset($data['no_dl']) && $data['no_dl'] != ''){
         if (strlen($where) > 0){
           $where .=" and ";
         }else{
            $where .=" where ";
         }
         $where .=" a.no_dl = '".$data['no_dl']."'"; 
       } 

       if (isset($data['no_deklarasi']) && $data['no_deklarasi'] != ''){
         if (strlen($where) > 0){
           $where .=" and ";
         }else{
            $where .=" where ";
         }
         $where .=" a.no_deklarasi = '".$data['no_deklarasi']."'"; 
       }  
       $query = $this->db->query("select a.* from ".$table." a                                 
                                  ".$where);
      return $query->result();
  }

  public function report_pajak_detail($data){
       $where ="";

       if (isset($data['lokasi']) && $data['lokasi'] != ''){
         $where .=" and a.lokasi = '".$data['lokasi']."'"; 
       }  
       if (isset($data['kode_pt']) && $data['kode_pt'] != ''){
         $where .=" and a.kode_pt = '".$data['kode_pt']."'"; 
       } 
       if (isset($data['npk']) && $data['npk'] != ''){
         $where .=" and a.no_npk = '".$data['npk']."'"; 
       } 
       if (isset($data['bulan']) && $data['bulan'] != '' && isset($data['tahun']) && $data['tahun'] != ''){
         $where .=" and (a.bulan_hitung = '".$data['bulan']."' and a.tahun_hitung = '".$data['tahun']."' 
                        and a.bulan_pajak = '".$data['bulan']."' and a.tahun_pajak = '".$data['tahun']."')"; 
       } 

       $query = $this->db->query("select a.*,c.pph21 as pphpertahun,b.nama from payroll.pajak_detail a
                                  left join payroll.master_biodata b on a.no_npk=b.no_npk
                                  left join payroll.perhitungan_pajak c on a.no_ba = c.no_ba and a.no_npk=c.no_npk
                                  where 1=1 ".$where." order by b.tgl_masuk,b.nama");
      return $query->result();
  }

  public function report_perhitungan($data){
       $where ="";
       $where2 ="";

       if (isset($data['lokasi']) && $data['lokasi'] != ''){
         $where .=" and a.lokasi = '".$data['lokasi']."'"; 
         $where2 .=" and a.lokasi = '".$data['lokasi']."'"; 
       }  
       if (isset($data['kode_pt']) && $data['kode_pt'] != ''){
         $where .=" and a.kode_pt = '".$data['kode_pt']."'"; 
         $where2 .=" and a.kode_pt = '".$data['kode_pt']."'"; 
       } 
       if (isset($data['npk']) && $data['npk'] != ''){
         $where .=" and a.no_npk = '".$data['npk']."'"; 
         $where2 
         .=" and a.no_npk = '".$data['npk']."'"; 
       } 
       if (isset($data['bulan']) && $data['bulan'] != '' ){
         $where .=" and (a.bulan = '".$data['bulan']."' and a.tahun = '".$data['tahun']."')"; 
       } 

       $query = $this->db->query("select a.*,b.nama,a.ytb,b.sts_kawin,c.pph21 as pphbulan,
                                    a.bulan_masuk,
                                      (case 
                                      when (b.tgl_keluar is null) 
                                      then '12' 
                                      else to_char(b.tgl_keluar,'MM') end ) as bulan_keluar,
                                    b.no_npwp,a.masa_kerja,
                                    b.tgl_keluar,c.brutto,b.no_npwp,b.no_npk,b.alamat_1,b.jenis_kelamin,b.sts_kawin,b.bagian,
                                    d.bonus_akhir,a.brutto as brutto_tahun
                                  from payroll.perhitungan_pajak a
                                  left join payroll.master_biodata b on a.no_npk=b.no_npk
                                  left join payroll.pajak_detail c on a.kode_pt=c.kode_pt and a.no_ba = c.no_ba and a.no_npk=c.no_npk
                                  and a.bulan=c.bulan_pajak and a.tahun=c.tahun_pajak and a.bulan=c.bulan_hitung 
                                  and a.tahun=c.tahun_hitung
                                  left join (select a.no_npk,sum(a.bonus) as bonus_akhir from payroll.perhitungan_pajak a where 1=1 ".$where2."
                                    group by a.no_npk)  d on
                                  a.no_npk=d.no_npk
                                  where 1=1 ".$where." order by b.tgl_masuk,b.nama");
      return $query->result();
  }

  public function report_pajak_detail_setahun($data){
       $where ="";
       $where2 ="";

       if (isset($data['lokasi']) && $data['lokasi'] != ''){
          $where .=" and lokasi = '".$data['lokasi']."'"; 
          $where2 .=" and a.lokasi = '".$data['lokasi']."'"; 
       }  
       if (isset($data['kode_pt']) && $data['kode_pt'] != ''){
         $where .=" and kode_pt = '".$data['kode_pt']."'"; 
         $where2 .=" and a.kode_pt = '".$data['kode_pt']."'"; 
       } 
       if (isset($data['npk']) && $data['npk'] != ''){
         $where .=" and no_npk = '".$data['npk']."'"; 
         $where2 .=" and a.no_npk = '".$data['npk']."'"; 
       } 
       if (isset($data['bulan']) && $data['bulan'] != '' && isset($data['tahun']) && $data['tahun'] != ''){
         $where .=" and (bulan_hitung = '".$data['bulan']."' and tahun_hitung = '".$data['tahun']."')"; 
         $where2 .=" and (a.bulan = '".$data['bulan']."' and a.tahun = '".$data['tahun']."')"; 
       } 

       $query = $this->db->query("  select a.no_npk,a.lokasi,a.kode_pt,a.bulan,a.tahun,
                                    (select ".$data['field']." from payroll.pajak_detail where 1=1 ".$where." and bulan_pajak='1' 
                                    and tahun_pajak='".$data['tahun']."' and no_npk=a.no_npk ) as jan,
                                    (select ".$data['field']." from payroll.pajak_detail where 1=1 ".$where."  and bulan_pajak='2' 
                                    and tahun_pajak='".$data['tahun']."' and no_npk=a.no_npk ) as feb,
                                    (select ".$data['field']." from payroll.pajak_detail where 1=1 ".$where."  and bulan_pajak='3' 
                                    and tahun_pajak='".$data['tahun']."' and no_npk=a.no_npk ) as mar,
                                    (select ".$data['field']." from payroll.pajak_detail where 1=1 ".$where." and bulan_pajak='4' 
                                    and tahun_pajak='".$data['tahun']."' and no_npk=a.no_npk ) as apr,
                                    (select ".$data['field']." from payroll.pajak_detail where 1=1 ".$where." and bulan_pajak='5' 
                                    and tahun_pajak='".$data['tahun']."' and no_npk=a.no_npk ) as mei,
                                    (select ".$data['field']." from payroll.pajak_detail where 1=1 ".$where." and bulan_pajak='6' 
                                    and tahun_pajak='".$data['tahun']."' and no_npk=a.no_npk ) as jun,
                                    (select ".$data['field']." from payroll.pajak_detail where 1=1 ".$where." and bulan_pajak='7' 
                                    and tahun_pajak='".$data['tahun']."' and no_npk=a.no_npk ) as jul,
                                    (select ".$data['field']." from payroll.pajak_detail where 1=1 ".$where." and bulan_pajak='8' 
                                    and tahun_pajak='".$data['tahun']."' and no_npk=a.no_npk ) as agu,
                                    (select ".$data['field']." from payroll.pajak_detail where 1=1 ".$where." and bulan_pajak='9' 
                                    and tahun_pajak='".$data['tahun']."' and no_npk=a.no_npk ) as sep,
                                    (select ".$data['field']." from payroll.pajak_detail where 1=1 ".$where." and bulan_pajak='10' 
                                    and tahun_pajak='".$data['tahun']."' and no_npk=a.no_npk ) as okt,
                                    (select ".$data['field']." from payroll.pajak_detail where 1=1 ".$where." and bulan_pajak='11' 
                                    and tahun_pajak='".$data['tahun']."' and no_npk=a.no_npk ) as nov,
                                    (select ".$data['field']." from payroll.pajak_detail where 1=1 ".$where." and bulan_pajak='12' 
                                    and tahun_pajak='".$data['tahun']."' and no_npk=a.no_npk ) as des,
                                    b.nama
                                  from payroll.perhitungan_pajak a 
                                  left join payroll.master_biodata b on a.no_npk=b.no_npk 
                                  where 1=1 ".$where2."
                                  group by 
                                  a.no_npk,a.lokasi,a.kode_pt,a.bulan,a.tahun,b.nama,b.tgl_masuk
                                  order by b.tgl_masuk,b.nama");
      return $query->result();
  }

   public function firstLevelBonus($data){
       $where ="";
       if (isset($data['kode_pt']) && $data['kode_pt'] != ""){
              $where .= " and upper(a.kode_pt) = '".$data['kode_pt'] ."' "; 
        }

        if (isset($data['no_npk']) && $data['no_npk'] != ""){
             $where .= " and upper(d.no_npk) = '".$data['no_npk'] ."' "; 
        }

        if (isset($data['bulan']) && $data['tahun'] != ""){
             $where .= " and to_char(a.tgl_bonus,'mm/yyyy') = '".$data['bulan'] ."/".$data['tahun']."' "; 
        }


        if (isset($data['npk_atasan']) &&  $data['npk_atasan'] != ""){
            $where .= " and upper(d.npk_mandor) = '".$data['npk_atasan'] ."' ";
        }

        if (isset($data['no_transaksi']) &&  $data['no_transaksi'] != ""){
            $where .= " and upper(a.no_bonus) = '".$data['no_transaksi'] ."' ";            
        }

        if (isset($data['status_gaji']) &&  $data['status_gaji'] != "" &&  $data['status_gaji'] != "3"){
            $where .= " and upper(a.status_gaji) = '".$data['status_gaji'] ."' ";            
        }

        if (isset($data['status']) &&  $data['status'] != "" &&  $data['status'] != "3"){
            $where .= " and upper(a.status) = '".$data['status'] ."' ";            
        }
       $query = $this->db->query("select a.kode_pt ,d.npk_mandor as mandor,
                a.status_gaji,b.nama_pt,trim(d.nama_atasan) as nama_mandor,a.lokasi ,to_char(a.tgl_trans,'DD/MM/YYYY') as tgl_trans,
                to_char(a.tgl_bonus,'DD/MM/YYYY') as tgl_bonus,a.no_bonus,a.keterangan,
                mb1.nama as nama_npk1,mb2.nama as nama_npk2,mb3.nama as nama_npk3,mb4.nama as nama_npk4,mb5.nama as nama_npk5,
                i.nama_organisasi as jabatan1,j.nama_organisasi as jabatan2,k.nama_organisasi as jabatan3,l.nama_organisasi as jabatan4,y.nama_organisasi as jabatan5,
                m.id_approval as id_approval1,n.id_approval as id_approval2,o.id_approval as id_approval3,p.id_approval as id_approval4,z.id_approval as id_approval5,
                to_char(m.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(n.tgl_approval,'DD/MM/YYYY') as tgl_approval2,to_char(o.tgl_approval,'DD/MM/YYYY') as tgl_approval3,
                to_char(p.tgl_approval,'DD/MM/YYYY') as tgl_approval4,to_char(z.tgl_approval,'DD/MM/YYYY') as tgl_approval5,a.keterangan
                from payroll.bonus_heading a
                left join accounting.tperusahaan b on a.kode_pt=b.kode_pt
                left join payroll.bonus_detail d on a.no_bonus=d.no_bonus

                left join payroll.master_biodata mb1 on a.kode_npk1=mb1.no_npk
                left join payroll.master_biodata mb2 on a.kode_npk2=mb2.no_npk
                left join payroll.master_biodata mb3 on a.kode_npk3=mb3.no_npk
                left join payroll.master_biodata mb4 on a.kode_npk4=mb4.no_npk
                left join payroll.master_biodata mb5 on a.kode_npk5=mb5.no_npk

                left join payroll.master_kelompok_organisasi i on mb1.bagian=i.kode_organisasi and i.kelompok_organisasi='6'
                left join payroll.master_kelompok_organisasi j on mb2.bagian=j.kode_organisasi and j.kelompok_organisasi='6'
                left join payroll.master_kelompok_organisasi k on mb3.bagian=k.kode_organisasi and k.kelompok_organisasi='6'
                left join payroll.master_kelompok_organisasi l on mb4.bagian=l.kode_organisasi and l.kelompok_organisasi='6'
                left join payroll.master_kelompok_organisasi y on mb5.bagian=y.kode_organisasi and y.kelompok_organisasi='6'

                left join approval m on m.no_transaksi=a.no_bonus and m.no_npk=a.kode_npk1
                left join approval n on n.no_transaksi=a.no_bonus and n.no_npk=a.kode_npk2
                left join approval o on o.no_transaksi=a.no_bonus and o.no_npk=a.kode_npk3
                left join approval p on p.no_transaksi=a.no_bonus and p.no_npk=a.kode_npk4
                left join approval z on z.no_transaksi=a.no_bonus and z.no_npk=a.kode_npk5
                where 1=1                
                ".$where." group by a.kode_pt,d.npk_mandor,a.status_gaji,b.nama_pt,trim(d.nama_atasan),a.lokasi,a.tgl_trans,a.tgl_bonus,a.no_bonus,
                mb1.nama,mb2.nama,mb3.nama,mb4.nama,mb5.nama,i.nama_organisasi,j.nama_organisasi,k.nama_organisasi,l.nama_organisasi,y.nama_organisasi,
                m.id_approval,n.id_approval,o.id_approval,p.id_approval,z.id_approval,m.tgl_approval,n.tgl_approval,o.tgl_approval,
                p.tgl_approval,z.tgl_approval,a.keterangan ORDER By d.npk_mandor");
      return $query->result();
    }

    public function secondLevelBonus($data){
        $where ="";
        $plasma = (int)$data['kode_pt']+1;
        if (isset($data['kode_pt']) && $data['kode_pt'] != ""){
              $where .= " and upper(a.kode_pt) = '".$data['kode_pt'] ."' "; 
        }

        if (isset($data['no_npk']) && $data['no_npk'] != ""){
             $where .= " and upper(a.no_npk) = '".$data['no_npk'] ."' "; 
        }

        if (isset($data['bulan']) && $data['tahun'] != ""){
             $where .= " and to_char(d.tgl_bonus,'mm/yyyy') = '".$data['bulan'] ."/".$data['tahun']."' "; 
        }

        if (isset($data['no_transaksi']) &&  $data['no_transaksi'] != ""){
            $where .= " and upper(a.no_bonus) = '".$data['no_transaksi'] ."' ";            
        }

        if (isset($data['status_gaji']) &&  $data['status_gaji'] != "" &&  $data['status_gaji'] != "3"){
            $where .= " and upper(d.status_gaji) = '".$data['status_gaji'] ."' ";            
        }

        if (isset($data['status']) &&  $data['status'] != "" &&  $data['status'] != "3"){
            $where .= " and upper(d.status) = '".$data['status'] ."' ";            
        } 
        
        $query = $this->db->query("select a.no_npk as npk_kar,c.nama as nama_kar,a.kode_pt,
                                     a.no_bonus,a.gaji_pokok,a.nilai,a.npk_mandor as mandor,
                                     a.pengali,to_char(a.tgl_masuk,'DD/MM/YYYY') as tgl_masuk,
                                     a.t_makan, a.t_jabatan, a.p_lain_lain, a.gtotal
                                     from payroll.bonus_detail a
                                     join payroll.master_biodata c on a.no_npk = c.no_npk and (a.kode_pt=c.kode_pt or c.kode_pt='".$plasma."')
                                     left join payroll.bonus_heading d on a.no_bonus=d.no_bonus
                                     ".$where." ORDER BY c.nama asc");
        return $query->result();  
    }

    public function firstlevelObat($data) {

        $where = "";
       if (isset($data['kode_pt']) && $data['kode_pt'] != ""){
             $where .= " and upper(a.kode_pt) = '".$data['kode_pt'] ."' "; 
        }
        
        if (isset($data['no_transaksi']) && $data['no_transaksi'] != ""){
             $where .= " and upper(a.no_transaksi) = '".$data['no_transaksi'] ."' "; 
        }
        if (isset($data['no_npk']) && $data['no_npk'] != ""){
             $where .= " and upper(a.no_npk) = '".$data['no_npk'] ."' "; 
        }
        if (isset($data['kode_pengobatan']) && $data['kode_pengobatan'] != ""){
             $where .= " and upper(a.kode_pengobatan) = '".$data['kode_pengobatan'] ."' "; 
        }
        if (isset($data['periode1']) && $data['periode1'] != "" && isset($data['periode2']) && $data['periode2'] != ""){
             $where .= " and a.tgl_pengobatan between '".$data['periode1'] ."' and '".$data['periode2'] ."'"; 
        }



        $query = $this->db->query("select a.*,to_char(a.tgl_pengobatan,'DD/MM/YYYY') as tgl_transaksi,
                b.nama_pt,c.nama as nama_karyawan,d.nama as nama_atasan,e.nama_pengobatan, f.nama_organisasi as nama_golongan,
                to_char((a.tgl_pengobatan + (g.jangka_waktu || ' month')::INTERVAL),'DD/MM/YYYY') as next_period
                from payroll.transaksi_pengobatan a
                left join accounting.tperusahaan b on a.kode_pt=b.kode_pt
                left join payroll.master_biodata c on a.no_npk=c.no_npk 
                left join payroll.master_biodata d on a.npk_atasan=d.no_npk 
                left join payroll.jenis_pengobatan e on a.kode_pengobatan=e.kode_pengobatan
                left join payroll.master_kelompok_organisasi f on a.golongan=f.kode_organisasi and f.kelompok_organisasi='5'
                left join payroll.jenis_pengobatan g on a.kode_pengobatan=g.kode_pengobatan
                where 1=1
                ".$where."  ORDER BY a.insert_date,a.no_npk desc ");

        if ($query->num_rows() > 0) {
          return $query->result() ;
        }else{ 
          return false;
        }
    }

     public function firstLevelCB($data) {

        $where = "";
       if (isset($data['kode_pt']) && $data['kode_pt'] != ""){
             $where .= " and upper(a.kode_pt) = '".$data['kode_pt'] ."' "; 
        }
        
        if (isset($data['no_transaksi']) && $data['no_transaksi'] != ""){
             $where .= " and upper(a.no_transaksi) = '".$data['no_transaksi'] ."' "; 
        }
        if (isset($data['no_npk']) && $data['no_npk'] != ""){
             $where .= " and upper(a.no_npk) = '".$data['no_npk'] ."' "; 
        }

        if (isset($data['periode1']) && $data['periode1'] != "" && isset($data['periode2']) && $data['periode2'] != ""){
             $where .= " and a.tgl_transaksi between '".$data['periode1'] ."' and '".$data['periode2'] ."'"; 
        }



        $query = $this->db->query("select a.*,to_char(a.tgl_transaksi,'DD/MM/YYYY') as tgl_transaksi,
                to_char(a.periode_awal,'DD/MM/YYYY') as periode_awal,
                to_char(a.periode_akhir,'DD/MM/YYYY') as periode_akhir,
                b.nama_pt,c.nama as nama_karyawan,d.nama as nama_atasan
                from payroll.transaksi_cuti_besar a
                left join accounting.tperusahaan b on a.kode_pt=b.kode_pt
                left join payroll.master_biodata c on a.no_npk=c.no_npk 
                left join payroll.master_biodata d on a.npk_atasan=d.no_npk 
                where 1=1
                ".$where."  ORDER BY a.insert_date,a.no_npk desc");

        if ($query->num_rows() > 0) {
          return $query->result() ;
        }else{ 
          return false;
        }
    }

     public function report_upah_rekap_by_ba($data){
    $where = "";
    if($data['kode_pt'] != "") {
      $where .= " and gd.kode_pt = '".$data['kode_pt']."'";
    }

    if($data['no_ba'] != "") {
      $where .= " and gd.no_ba = '".$data['no_ba']."'";
    }

    $inti = (int)$data['kode_pt']-1;
    $plasma = (int)$data['kode_pt']+1;
    if($data['status'] == '1'){
        $table1 = ' from payroll.transaksi_aktifitas_detail_bulanan a';
        $table2 = ' payroll.transaksi_aktifitas_detail_bulanan';
        $hk = "gd.hk         AS HK, ";
    } else{
      $table1 = ',sum(a.hk) as hk from payroll.transaksi_aktifitas_detail a';
       $table2 = 'payroll.transaksi_aktifitas_detail';
       $hk = "z.hk         AS HK, ";
    }
    $query = $this->db->query("SELECT zz.mandor_asal ,
                                zz.mandor_asal as npk_mandor,
                                 gd.kode_pt, 
                                 t.nama_pt, 
                                 gd.no_npk, 
                                 mb.nama, 
                                  mb.nama_bank,
                                  mb.no_rekening,
                                 mb2.nama as nama_mandor,
                                 gd.gaji_pokok      AS gpok, 
                                 ".$hk."
                                 gd.gaji_pokok AS NILAI_HK, 
                                 gd.puding     AS PUDING, 
                                 gd.premi      AS PREMI, 
                                 gd.lembur     AS LEMBUR, 
                                 gd.t_makan    AS T_MAKAN, 
                                 gd.t_jabatan  AS T_JABATAN, 
                                 gd.p_pinjaman, 
                                 gd.p_sp, 
                                 gd.p_kop, 
                                 gd.p_makan, 
                                 gd.t_transport, 
                                 gd.t_jkk_prs       AS t_jkk_prs, 
                                 gd.t_jkm_prs       AS t_jkm_prs, 
                                 gd.t_jht_prs       AS t_jht_prs, 
                                 gd.t_jks_prs       AS t_jks_prs, 
                                 gd.p_jkk_prs       AS p_jkk_prs, 
                                 gd.p_jkm_prs       AS p_jkm_prs, 
                                 gd.p_jht_prs       AS p_jht_prs, 
                                 gd.p_jks_prs       AS p_jks_prs, 
                                 gd.p_jks_kry       AS p_jks_kry, 
                                 gd.p_jht_kry       AS p_jht_kry, 
                                 gd.t_jp_prs        as t_jp_prs,
                                 gd.p_jp_kry as p_jp_kry,
                                 gd.p_jp_prs as p_jp_prs,
                                 gd.t_lain          AS t_lain, 
                                 gd.p_lain          AS p_lain, 
                                 gd.pinalti         AS pinalti ,
                                 gd.kode_pt_bio         as kode_pt_bio,
                                 gd.p_kop           as p_kop,
                                 gd.uang_cuti         as uang_cuti,
                                 gd.uang_pisah         as uang_pisah,
                                 mko.nama_organisasi as jab
                          FROM   payroll.gaji_detail_bulanan gd 
                                 INNER JOIN payroll.gaji_heading gh 
                                         ON gd.no_ba = gh.no_ba 
                                 LEFT JOIN payroll.master_biodata mb 
                                        ON gd.no_npk = mb.no_npk 
                                           AND (  gd.kode_pt = mb.kode_pt 
                                                  OR mb.kode_pt = '".$inti."' 
                                                  OR mb.kode_pt = '".$plasma."') 
                                 LEFT JOIN accounting.tperusahaan t 
                                        ON gd.kode_pt = t.kode_pt 
                                 LEFT JOIN (select a.no_npk,a.kode_pt,max(a.tgl_register) as tgl_register ".$table1."
                                            left join payroll.transaksi_aktifitas_heading b on a.no_transaksi=b.no_transaksi
                                            where a.kode_pt='".$data['kode_pt']."' and (a.tgl_register between '".$data['periodeawal']."' and '".$data['periodeakhir']."' ) and (b.FLAG='2' OR b.FLAG='3') and a.no_npk <> '-' group  by a.no_npk,a.kode_pt) z on trim(z.kode_pt)=trim(gd.kode_pt) and trim(z.no_npk)=trim(gd.no_npk)
                                 LEFT JOIN (select no_npk,kode_pt,mandor_asal,tgl_register from ".$table2."
                                            where kode_pt='".$data['kode_pt']."' and (tgl_register between '".$data['periodeawal']."' and '".$data['periodeakhir']."' )  group by tgl_register,no_npk,kode_pt,mandor_asal ) zz on trim(zz.kode_pt)=trim(z.kode_pt) and trim(zz.no_npk)=trim(gd.no_npk) and z.tgl_register=zz.tgl_register
                                   LEFT JOIN payroll.master_biodata mb2 
                                        ON zz.mandor_asal = mb2.no_npk 
                                           AND ( gd.kode_pt = mb2.kode_pt 
                                                  OR mb2.kode_pt = '".$inti."' 
                                                  OR mb2.kode_pt = '".$plasma."' )
                                  LEFT JOIN payroll.master_kelompok_organisasi mko on mb.bagian=mko.kode_organisasi and mko.kelompok_organisasi='6'
                          WHERE  1 = 1 
                                 AND gd.no_npk <> '-' 
                                 ".$where."
                        
                          ORDER  BY zz.mandor_asal,mb.nama,mb.nama_bank  ");      
      
   
    
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function model_laporan_adj_cuti($data) {
      $where = "";
      if($data['kode_pt'] != "") {
        $where .= " and heading.kode_pt = '".$data['kode_pt']."'";
      }

      if($data['no_adj_cuti'] != "") {
        $where .= " and heading.no_adj_cuti = '".$data['no_adj_cuti']."'";
      }

      $query = $this->db->query("SELECT heading.*,detail.no_npk,bio3.nama as nama_karyawan,detail.tahun,
                                    detail.jml_cuti,detail.jml_adj,detail.status_adj,
                                    n.id_approval as id_approval1,
                                    bio1.nama as nama_pembuat,
                                    m.id_approval as id_approval2,
                                    bio2.nama as nama_setuju,
                                    to_char(m.tgl_approval,'DD/MM/YYYY') as tgl_approval1,
                                    to_char(n.tgl_approval,'DD/MM/YYYY') as tgl_approval2,
                                    jab1.nama_organisasi as bagian_1,
                                    jab2.nama_organisasi as bagian_2
                                    FROM payroll.transaksi_adj_cuti heading 
                                    LEFT JOIN payroll.transaksi_adj_cuti_detail detail 
                                    ON heading.kode_pt = detail.kode_pt AND heading.no_adj_cuti = detail.no_adj_cuti

                                    left join payroll.master_biodata bio1 on  heading.id_posting=bio1.no_npk
                                    left join payroll.master_biodata bio2 on  heading.id_setuju=bio2.no_npk

                                    left join payroll.master_biodata bio3 on detail.no_npk = bio3.no_npk

                                    left join payroll.master_kelompok_organisasi jab1 on bio1.bagian=jab1.kode_organisasi and jab1.kelompok_organisasi='6'
                                    left join payroll.master_kelompok_organisasi jab2 on bio2.bagian=jab2.kode_organisasi and jab2.kelompok_organisasi='6'

                                    left join approval m on heading.no_adj_cuti=m.no_transaksi and heading.id_posting=m.no_npk
                                    left join approval n on heading.no_adj_cuti=n.no_transaksi and heading.id_setuju=m.no_npk
                                    
                                    WHERE 1=1 ".$where."");
      if ($query->num_rows() > 0) {
        return $query->result();
      } else {
        return false;
      }
  }

  public function model_master_biodata($data){
      $where = "";$select = "*";
      $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
      if ($data['site'] != ""){
        if(strlen($where) > 0){
          $where .= " and ";
        }else{
          $where .= " where ";
        }
          $where .=" a.kode_pt = '".$data['site']."'";
      }else if ($this->session->userdata['session_hak']['is_admin'] != 't') {
         if (strlen($where) == 0){
          $where .=' where ';
        }else{
          $where .=' and ';
        }
        $where .= " a.kode_pt in (".$arrayTxt.")";
      }
      
      if ($data['lokasi'] != ""){
        if(strlen($where) > 0){
          $where .= " and ";
        }else{
          $where .= " where ";
        }
          $where .="a.lokasi = '".$data['lokasi']."'";
      }
      if ( $data['departemen'] != ""){
        if(strlen($where) > 0){
          $where .= " and ";
        }else{
          $where .= " where ";
        }
          $where .="a.dept = '".$data['departemen']."'";
      }
      if ($data['npk']!= ""){
        if(strlen($where) > 0){
          $where .= " and ";
        }else{
          $where .= " where ";
        }
          $where .="a.no_npk = '".$data['npk']."'";
      }
      if ($data['npk_mandor'] != ""){
        if(strlen($where) > 0){
            $where .= " and ";
        }else{
          $where .= " where ";
        }
          $where .="a.npk_mandor = '".$data['npk_mandor']."'";
      }    
      if ($data['status_aktif'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
          $where .= " where ";
          }
          if ($data['status_aktif']  == '1'){
              $where .="a.tgl_keluar is null";
          }else{
              $where .="a.tgl_keluar is not null";
          }
      }
      if ($data['nama'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
          $where .= " where ";
          }
            $where .="a.nama = '".$data['nama']."'";
          
      }
      if ($data['no_ktp'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="a.no_ktp = '".$data['no_ktp']."'";
          
      }
      if ($data['status'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="a.status_gaji = '".$data['status']."'";
          
      }
      if ($data['jk'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="a.jenis_kelamin = '".$data['jk']."'";
          
      }
      if ($data['bag'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="a.bagian = '".$data['bag']."'";
          
      }
      if ($data['tpt_lahir'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="a.tempat_lahir = '".$data['tpt_lahir']."'";
          
      }
      if ($data['status_karyawan'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="a.status_karyawan = '".$data['status_karyawan']."'";
          
      }
      if ($data['telpon'] != ""){
          if(strlen($where) > 0){
            $where .= " and ";
          }else{
            $where .= " where ";
          }
            $where .="a.telpon = '".$data['telpon']."' or hp ='".$data['telpon']."'";
          
      }
      // if ($data['umur_awal'] != "" || $data['umur_akhir'] != ""){
      //     if(strlen($where) > 0){
      //       $where .= " and ";
      //     }else{
      //       $where .= " where ";
      //     }
      //       $where .="((b.umur_tahun*12)+b.umur_bulan)/12 BETWEEN '".$data['umur_awal']."' AND '".$data['umur_akhir']."'";       
      // }
      // if ($data['kerja_awal'] != "" || $data['kerja_akhir'] != ""){
      //     if(strlen($where) > 0){
      //       $where .= " and ";
      //     }else{
      //       $where .= " where ";
      //     }
      //       $where .="((b.lama_kerja_tahun*12)+b.lama_kerja_bulan)/12 BETWEEN '".$data['kerja_awal']."' AND '".$data['kerja_akhir']."'";         
      // }
      if ($data['status_foto'] != ""){
        if(strlen($where) > 0){
            $where .= " and ";
        }else{
          $where .= " where ";
        }
        if ($data['status_foto']  == '1'){
            $where .="a.foto is not null";
        }else{
            $where .="a.foto is null";
        }
      }

      if($data['field'] != "") {
          $select = 'b.'.implode( ',b.', $data['field']);
      }

      $query = $this->db->query("SELECT ".$select." FROM payroll.vw_master_biodata b INNER JOIN payroll.master_biodata a ON b.kode_pt = a.kode_pt AND b.npk = a.no_npk ".$where." order by a.no_npk"); 

      if ($query->num_rows() > 0) {
        return $query->result_array();
      } else {
        return false;
      }
      
    }

    public function get_data_kary_harian($data) {
        $where ="";
        if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
          $where .=" and a.kode_pt='".$data['kode_pt']."'";
        }

        $query =  $this->db->query("SELECT
                                      b .npk_mandor,
                                      c .nama as nama_mandor,
                                      A .no_npk,
                                      A .tgl_masuk,
                                      A .nama,
                                      0 as bonus_thr
                                    FROM
                                      payroll.master_biodata A
                                    LEFT JOIN
                                      payroll.setup_mandor_detail b ON a.kode_pt = b.kode_pt AND a.no_npk = b.no_npk
                                    LEFT JOIN
                                      payroll.master_biodata c ON a.kode_pt = c.kode_pt AND b.npk_mandor = c.no_npk
                                    WHERE a.status_gaji = '2' ".$where." order by npk_mandor,no_npk ");
        return $query->result();
    }

    public function report_upah_rekap_by_mandor($data){
    $where = "";
    if($data['kode_pt'] != "") {
      $where .= " and gd.kode_pt = '".$data['kode_pt']."'";
    }

    if($data['no_ba'] != "") {
      $where .= " and gd.no_ba = '".$data['no_ba']."'";
    }

    $inti = (int)$data['kode_pt']-1;
    $plasma = (int)$data['kode_pt']+1;
    if($data['status'] == '1'){
        $table1 = ' from payroll.transaksi_aktifitas_detail_bulanan';
        $table2 = ' payroll.transaksi_aktifitas_detail_bulanan';
        $hk = "gd.hk         AS HK, ";
    } else{
      $table1 = ',sum(hk) as hk from payroll.transaksi_aktifitas_detail';
       $table2 = 'payroll.transaksi_aktifitas_detail';
       $hk = "z.hk         AS HK, ";
    }
    $query = $this->db->query("SELECT  zz.mandor_asal, 
                                       zz.mandor_asal      AS npk_mandor, 
                                       gd.kode_pt, 
                                       t.nama_pt, 
                                       mb2.nama            AS nama_mandor, 
                                       Sum(gd.gaji_pokok)  AS gpok, 
                                       Sum(gd.hk)          AS HK, 
                                       Sum(gd.gaji_pokok)  AS NILAI_HK, 
                                       Sum(gd.puding)      AS PUDING, 
                                       Sum(gd.premi)       AS PREMI, 
                                       Sum(gd.lembur)      AS LEMBUR, 
                                       Sum(gd.t_makan)     AS T_MAKAN, 
                                       Sum(gd.t_jabatan)   AS T_JABATAN, 
                                       Sum(gd.p_pinjaman)  AS p_pinjaman, 
                                       Sum(gd.p_sp)        AS p_sp, 
                                       Sum(gd.p_kop)       AS p_kop, 
                                       Sum(gd.p_makan)     AS p_makan, 
                                       Sum(gd.t_transport) AS t_transport, 
                                       Sum(
                                            case when (gh.status_gaji = '2') then
                                              CASE 
                                               WHEN ( trim(gd.kode_pt) = trim(gd.kode_pt_bio) ) THEN gd.t_jkk_prs 
                                               ELSE 0 
                                              END
                                             else
                                              gd.t_jkk_prs
                                            end
                                            )            AS t_jkk_prs, 
                                       Sum(
                                          case when (gh.status_gaji = '2') then
                                            CASE 
                                               WHEN ( trim(gd.kode_pt) = trim(gd.kode_pt_bio) ) THEN gd.t_jkm_prs 
                                               ELSE 0 
                                             END
                                            else
                                              gd.t_jkm_prs 
                                            end
                                           )            AS t_jkm_prs, 
                                       Sum(
                                          case when (gh.status_gaji = '2') then
                                            CASE 
                                               WHEN ( trim(gd.kode_pt) = trim(gd.kode_pt_bio) ) THEN gd.t_jht_prs 
                                               ELSE 0 
                                             END
                                          else
                                            gd.t_jht_prs 
                                          end)            AS t_jht_prs, 
                                       Sum(
                                          case when (gh.status_gaji = '2') then
                                            CASE 
                                                 WHEN ( trim(gd.kode_pt) = trim(gd.kode_pt_bio) ) THEN gd.t_jks_prs 
                                                 ELSE 0 
                                               END
                                            else
                                              gd.t_jks_prs
                                            end)            AS t_jks_prs, 
                                       Sum(
                                          case when (gh.status_gaji = '2') then
                                            CASE 
                                                 WHEN ( trim(gd.kode_pt) = trim(gd.kode_pt_bio)) THEN gd.p_jkk_prs 
                                                 ELSE 0 
                                               END
                                          else
                                            gd.p_jkk_prs
                                          end)            AS p_jkk_prs, 
                                       Sum(
                                          case when (gh.status_gaji = '2') then
                                            CASE 
                                                 WHEN ( trim(gd.kode_pt) = trim(gd.kode_pt_bio) ) THEN gd.p_jkm_prs 
                                                 ELSE 0 
                                               END
                                          else
                                            gd.p_jkm_prs
                                           end )            AS p_jkm_prs, 
                                       Sum(
                                          case when (gh.status_gaji = '2') then
                                            CASE 
                                                 WHEN ( trim(gd.kode_pt) = trim(gd.kode_pt_bio) ) THEN gd.p_jht_prs 
                                                 ELSE 0 
                                             END
                                          else
                                            gd.p_jht_prs
                                          end   )            AS p_jht_prs, 
                                       Sum(
                                          case when (gh.status_gaji = '2') then
                                            CASE 
                                               WHEN ( trim(gd.kode_pt) = trim(gd.kode_pt_bio) ) THEN gd.p_jks_prs 
                                               ELSE 0 
                                             END
                                           else
                                            gd.p_jks_prs
                                           end)            AS p_jks_prs, 
                                       Sum(
                                          case when (gh.status_gaji = '2') then
                                            CASE 
                                               WHEN ( trim(gd.kode_pt) = trim(gd.kode_pt_bio )) THEN gd.p_jks_kry 
                                               ELSE 0 
                                             END
                                          else
                                            gd.p_jks_kry
                                          end)            AS p_jks_kry, 
                                       Sum(
                                          case when (gh.status_gaji = '2') then
                                            CASE 
                                               WHEN ( trim(gd.kode_pt) = trim(gd.kode_pt_bio) ) THEN gd.p_jht_kry 
                                               ELSE 0 
                                             END
                                          else
                                            gd.p_jht_kry
                                          end)            AS p_jht_kry, 
                                       Sum(
                                          case when (gh.status_gaji = '2') then
                                            CASE 
                                                 WHEN ( trim(gd.kode_pt) = trim(gd.kode_pt_bio) ) THEN gd.t_jp_prs 
                                                 ELSE 0 
                                               END
                                          else
                                            gd.t_jp_prs
                                           end)            AS t_jp_prs, 
                                       Sum(
                                          case when (gh.status_gaji = '2') then
                                            CASE 
                                             WHEN ( trim(gd.kode_pt) = trim(gd.kode_pt_bio) ) THEN gd.p_jp_kry 
                                             ELSE 0 
                                           END
                                          else 
                                            gd.p_jp_kry
                                          end)            AS p_jp_kry, 
                                       Sum(
                                          case when (gh.status_gaji = '2') then
                                            CASE 
                                               WHEN ( trim(gd.kode_pt) = trim(gd.kode_pt_bio ) ) THEN gd.p_jp_prs 
                                               ELSE 0 
                                             END
                                          else
                                            gd.p_jp_prs
                                          end)            AS p_jp_prs, 
                                       Sum(gd.t_lain)      AS t_lain, 
                                       Sum(gd.p_lain)      AS p_lain, 
                                       Sum(gd.pinalti)     AS pinalti, 
                                       Sum(gd.p_kop)       AS p_kop, 
                                       Sum(gd.uang_cuti)   AS uang_cuti, 
                                       Sum(gd.uang_pisah)  AS uang_pisah 
                          FROM   payroll.gaji_detail_bulanan gd 
                                 INNER JOIN payroll.gaji_heading gh 
                                         ON gd.no_ba = gh.no_ba 
                                 LEFT JOIN payroll.master_biodata mb 
                                        ON gd.no_npk = mb.no_npk 
                                           AND (  gd.kode_pt = mb.kode_pt 
                                                  OR mb.kode_pt = '".$inti."' 
                                                  OR mb.kode_pt = '".$plasma."') 
                                 LEFT JOIN accounting.tperusahaan t 
                                        ON gd.kode_pt = t.kode_pt 
                                 LEFT JOIN (select no_npk,kode_pt,max(tgl_register) as tgl_register ".$table1."
                                            where kode_pt='".$data['kode_pt']."' and (tgl_register between '".$data['periodeawal']."' and '".$data['periodeakhir']."' ) and no_npk <> '-' group  by no_npk,kode_pt) z on trim(z.kode_pt)=trim(gd.kode_pt) and trim(z.no_npk)=trim(gd.no_npk)
                                 LEFT JOIN (select no_npk,kode_pt,mandor_asal,tgl_register from ".$table2."
                                            where kode_pt='".$data['kode_pt']."' and (tgl_register between '".$data['periodeawal']."' and '".$data['periodeakhir']."' ) group by tgl_register,no_npk,kode_pt,mandor_asal ) zz on trim(zz.kode_pt)=trim(z.kode_pt) and trim(zz.no_npk)=trim(gd.no_npk) and z.tgl_register=zz.tgl_register
                                   LEFT JOIN payroll.master_biodata mb2 
                                        ON zz.mandor_asal = mb2.no_npk 
                                           AND ( gd.kode_pt = mb2.kode_pt 
                                                  OR mb2.kode_pt = '".$inti."' 
                                                  OR mb2.kode_pt = '".$plasma."' )
                          WHERE  1 = 1 
                                 AND gd.no_npk <> '-' 
                                 ".$where."
                        
                          GROUP  BY zz.mandor_asal, 
                                    zz.mandor_asal, 
                                    gd.kode_pt, 
                                    t.nama_pt, 
                                    mb2.nama 
                          ORDER  BY zz.mandor_asal  ");      
      
   
    
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
}

?>