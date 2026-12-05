<?php

Class Laporan_spk_model extends CI_Model {

    public function firstLevelJP($data){
      $where="";

      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
        $where .=" and kode_pt='".$data['kode_pt']."'";
      }else{
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and kode_pt in (".$arrayTxt.")";
      }

      $query = $this->db->query("select * from spk.master_kelompok_pekerjaan where 1=1 ".$where." 
                                 order by kelompok");
      return $query->result();
    }

    public function firstLevelMP($data){
      $where="";

      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
        $where .=" and kode_pt='".$data['kode_pt']."'";
      }else{
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and kode_pt in (".$arrayTxt.")";
      }

      if (isset($data['kelompok']) && $data['kelompok']!= ""){
        $where .=" and kelompok='".$data['kelompok']."'";
      }

      $query = $this->db->query("select * from spk.master_detail_pekerjaan where 1=1 ".$where." 
                                 order by jenis_pekerjaan");
      return $query->result();
    }

    public function firstLevelMK($data){
      $where="";

      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }else{
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and a.kode_pt in (".$arrayTxt.")";
      }

      $query = $this->db->query("select a.kode_pt,b.nama_pt from spk.master_kontraktor a 
                                 left join accounting.tperusahaan b on a.kode_pt=b.kode_pt
                                 where 1=1 ".$where." group by a.kode_pt,b.nama_pt order by a.kode_pt");
      return $query->result();
    }

    public function secondLevelMK($data){
      $where="";

      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
        $where .=" and kode_pt='".$data['kode_pt']."'";
      }else{
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and kode_pt in (".$arrayTxt.")";
      }

      $query = $this->db->query("select * from spk.master_kontraktor where 1=1 ".$where." 
                                 order by kode_kontraktor");
      return $query->result();
    }

    public function firstLevelJK($data){
      $where="";

      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }else{
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and a.kode_pt in (".$arrayTxt.")";
      }

      $query = $this->db->query("select a.kode_pt,b.nama_pt from spk.master_jenis_kontrak a 
                                 left join accounting.tperusahaan b on a.kode_pt=b.kode_pt
                                 where 1=1 ".$where." group by a.kode_pt,b.nama_pt order by a.kode_pt");
      return $query->result();
    }

    public function secondLevelJK($data){
      $where="";

      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
        $where .=" and kode_pt='".$data['kode_pt']."'";
      }else{
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and kode_pt in (".$arrayTxt.")";
      }

      $query = $this->db->query("select * from spk.master_jenis_kontrak where 1=1 ".$where." 
                                 order by jenis_kontrak");
      return $query->result();
    }

    public function firstLevelHK($data){
      $where="";

      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }else{
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and a.kode_pt in (".$arrayTxt.")";
      }

      if (isset($data['kode_kontraktor']) && $data['kode_kontraktor']!= ""){
        $where .=" and a.kode_kontraktor='".$data['kode_kontraktor']."'";
      }
      if (isset($data['dept']) && $data['dept']!= ""){
        $where .=" and a.dept='".$data['dept']."'";
      }

      $query = $this->db->query("select a.kode_kontraktor,b.nama_kontraktor from
                                  spk.master_harga_aktivitas_kontraktor a
                                  left join spk.master_kontraktor b on
                                  a.kode_kontraktor=b.kode_kontraktor and a.kode_pt=b.kode_pt 
                                  where a.kode_kontraktor is not null
                                  ".$where." group by a.kode_kontraktor,b.nama_kontraktor
                                  ");
      return $query->result();
    }

    public function secondLevelHK($data){
      $where="";

      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }else{
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and a.kode_pt in (".$arrayTxt.")";
      }

      if (isset($data['kode_kontraktor']) && $data['kode_kontraktor']!= ""){
        $where .=" and a.kode_kontraktor='".$data['kode_kontraktor']."'";
      }
      if (isset($data['dept']) && $data['dept']!= ""){
        $where .=" and a.dept='".$data['dept']."'";
      }

      $query = $this->db->query("select a.dept,b.nama_dept,a.kode_kontraktor from
                                  spk.master_harga_aktivitas_kontraktor a 
                                  left join accounting.master_department b on
                                  a.dept=b.dept where a.kode_kontraktor is not null
                                  ".$where." group by a.dept,b.nama_dept,a.kode_kontraktor");
      return $query->result();
    }

    public function thirdLevelHK($data){
      $where="";

      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }else{
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and a.kode_pt in (".$arrayTxt.")";
      }

      if (isset($data['kode_kontraktor']) && $data['kode_kontraktor']!= ""){
        $where .=" and a.kode_kontraktor='".$data['kode_kontraktor']."'";
      }
      if (isset($data['dept']) && $data['dept']!= ""){
        $where .=" and a.dept='".$data['dept']."'";
      }

      $query = $this->db->query("select a.*,
                                  (select b.satuan from spk.master_detail_pekerjaan b where
                                    a.kode_pt=b.kode_pt and a.kode_activity=b.kode_activity limit 1) as satuan
                                  from
                                  spk.master_harga_aktivitas_kontraktor a
                                  where a.kode_kontraktor is not null
                                  ".$where." 
                                  ");
      return $query->result();
    }

    public function firstLevelSPK($data){
      $where="";

      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }else{
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and a.kode_pt in (".$arrayTxt.")";
      }

      if (isset($data['no_kontrak']) && $data['no_kontrak']!= ""){
        $where .=" and a.no_kontrak='".$data['no_kontrak']."'";
      }
 

      $query = $this->db->query("select a.no_kontrak,a.no_ppk,a.kode_kontraktor,
                                  b.nama_kontraktor ,to_char(a.tgl_mulai,'DD/MM/YYYY') as tgl_mulai
                                  ,to_char(a.tgl_akhir,'DD/MM/YYYY') as tgl_akhir
                                  ,to_char(a.tgl_kontrak,'DD/MM/YYYY') as tgl_kontrak,
                                  a.kode_lokasi,a.jenis_kontrak,a.volume,a.nama_proyek,
                                  a.lokasi_pekerjaan,a.kode_department,c.nama_lokasi,a.flag as flagheading
                                  ,a.no_npk1,a.no_npk2,a.kode_pt,j.nama_pt,
                                  d.nama as nama_npk1,f.nama_organisasi as bagian_npk1,
                                  e.nama as nama_npk2,g.nama_organisasi as bagian_npk2,
                                  h.id_approval as id_approval1,i.id_approval as id_approval2,
                                  to_char(h.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(i.tgl_approval,'DD/MM/YYYY') as tgl_approval2,a.uang_muka
                                  from spk.kontrak_heading a
                                  left join spk.master_kontraktor b on
                                  a.kode_kontraktor=b.kode_kontraktor and a.kode_pt=b.kode_pt
                                  left join setup_lokasi c on a.kode_department=c.kode_lokasi 
                                  left join payroll.master_biodata d on  a.no_npk1=d.no_npk
                                  left join payroll.master_biodata e on a.no_npk2=e.no_npk

                                  left join payroll.master_kelompok_organisasi f on d.bagian=f.kode_organisasi and f.kelompok_organisasi='6'
                                  left join payroll.master_kelompok_organisasi g on e.bagian=g.kode_organisasi and g.kelompok_organisasi='6'

                                  left join approval h on h.no_transaksi=a.no_kontrak and h.no_npk=a.no_npk1
                                  left join approval i on i.no_transaksi=a.no_kontrak and i.no_npk=a.no_npk2
                                  left join accounting.tperusahaan j on j.kode_pt=a.kode_pt

                                  where 1=1
                                  ".$where."
                                  ");
      return $query->result();
    }

     public function secondLevelSPK($data){
      $where="";

      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }else{
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and a.kode_pt in (".$arrayTxt.")";
      }

      if (isset($data['no_kontrak']) && $data['no_kontrak']!= ""){
        $where .=" and a.no_kontrak='".$data['no_kontrak']."'";
      }

      $query = $this->db->query("select a.jenis_pekerjaan,a.nama_pekerjaan,a.quantity,
                                a.satuan,a.harga,a.harga_total 
                                from spk.kontrak_detail a where 1=1 ".$where);
      return $query->result();
    }

    public function firstLevelTAHK($data){
      $where="";

      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }else{
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and a.kode_pt in (".$arrayTxt.")";
      }
      

      if (isset($data['no_tahk']) && $data['no_tahk']!= ""){
        $where .=" and a.no_tahk='".$data['no_tahk']."'";
      }
 

      $query = $this->db->query(" select a.no_tahk,a.no_kontrak,b.kode_kontraktor,
                                  c.nama_kontraktor,to_char(b.tgl_mulai,'DD/MM/YYYY') as tgl_mulai,
                                  to_char(b.tgl_akhir,'DD/MM/YYYY') as tgl_akhir,b.nama_proyek,
                                  to_char(a.tgl_tahk,'DD/MM/YYYY') as tgl_tahk,
                                  to_char(b.tgl_kontrak,'DD/MM/YYYY') as tgl_kontrak
                                  ,a.kode_pt,d.nama_pt,a.no_ppk,
                                  a.lokasi_pekerjaan,a.nilai_total,a.flag as flagheading,
                                  e.nama as nama_npk1,f.nama as nama_npk2,g.nama as nama_npk3,h.nama as nama_npk4,
                                  i.nama_organisasi as jabatan1,j.nama_organisasi as jabatan2,k.nama_organisasi as jabatan3,l.nama_organisasi as jabatan4,
                                  m.id_approval as id_approval1,n.id_approval as id_approval2,o.id_approval as id_approval3,p.id_approval as id_approval4,
                                  to_char(m.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(n.tgl_approval,'DD/MM/YYYY') as tgl_approval2,to_char(o.tgl_approval,'DD/MM/YYYY') as tgl_approval3,
                                  to_char(p.tgl_approval,'DD/MM/YYYY') as tgl_approval4
                                  from spk.tahk_heading a
                                  left join spk.kontrak_heading b on a.no_kontrak=b.no_kontrak
                                  left join spk.master_kontraktor c on b.kode_kontraktor=c.kode_kontraktor
                                  and a.kode_pt=c.kode_pt                                  
                                  left join accounting.tperusahaan d on  a.kode_pt=d.kode_pt

                                  left join payroll.master_biodata e on  a.kode_npk1=e.no_npk
                                  left join payroll.master_biodata f on  a.kode_npk2=f.no_npk
                                  left join payroll.master_biodata g on  a.kode_npk3=g.no_npk
                                  left join payroll.master_biodata h on  a.kode_npk4=h.no_npk

                                  left join payroll.master_kelompok_organisasi i on e.bagian=i.kode_organisasi and i.kelompok_organisasi='6'
                                  left join payroll.master_kelompok_organisasi j on f.bagian=j.kode_organisasi and j.kelompok_organisasi='6'
                                  left join payroll.master_kelompok_organisasi k on g.bagian=k.kode_organisasi and k.kelompok_organisasi='6'
                                  left join payroll.master_kelompok_organisasi l on h.bagian=l.kode_organisasi and l.kelompok_organisasi='6'

                                  left join approval m on m.no_transaksi=a.no_tahk and m.no_npk=a.kode_npk1
                                  left join approval n on n.no_transaksi=a.no_tahk and n.no_npk=a.kode_npk2
                                  left join approval o on o.no_transaksi=a.no_tahk and o.no_npk=a.kode_npk3
                                  left join approval p on p.no_transaksi=a.no_tahk and p.no_npk=a.kode_npk4

                                  where 1=1
                                  ".$where."
                                  ");
      return $query->result();
    }

    public function secondLevelTAHK($data){
      $where="";

      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }else{
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and a.kode_pt in (".$arrayTxt.")";
      }
      

      if (isset($data['no_tahk']) && $data['no_tahk']!= ""){
        $where .=" and a.no_tahk='".$data['no_tahk']."'";
      }

      $query = $this->db->query("select a.*
                                from spk.tahk_detail a where 1=1 ".$where);
      return $query->result();
    }

     public function firstLevelBAHP($data){
      $where="";

      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }else{
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and a.kode_pt in (".$arrayTxt.")";
      }
      

      if (isset($data['no_bahp']) && $data['no_bahp']!= ""){
        $where .=" and a.no_bapp='".$data['no_bahp']."'";
      }
 

      $query = $this->db->query(" select a.no_bapp,a.no_kontrak,b.kode_kontraktor,
                                  c.nama_kontraktor,to_char(b.tgl_mulai,'DD/MM/YYYY') as tgl_mulai,
                                  to_char(b.tgl_akhir,'DD/MM/YYYY') as tgl_akhir,b.nama_proyek,
                                  to_char(a.tgl_bapp,'DD/MM/YYYY') as tgl_bapp,
                                  to_char(b.tgl_kontrak,'DD/MM/YYYY') as tgl_kontrak
                                  ,a.kode_pt,d.nama_pt,a.nilai_total_retensi,
                                  a.lokasi_pekerjaan,a.nilai_total,a.flag as flagheading,
                                  e.nama as nama_npk1,f.nama as nama_npk2,g.nama as nama_npk3,h.nama as nama_npk4,i.nama as nama_npk5,j.nama as nama_npk6,
                                  k.nama_organisasi as jabatan1,l.nama_organisasi as jabatan2,m.nama_organisasi as jabatan3,n.nama_organisasi as jabatan4,o.nama_organisasi as jabatan5,p.nama_organisasi as jabatan6,
                                  q.id_approval as id_approval1,r.id_approval as id_approval2,s.id_approval as id_approval3,t.id_approval as id_approval4,u.id_approval as id_approval5,v.id_approval as id_approval6,
                                  to_char(q.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(r.tgl_approval,'DD/MM/YYYY') as tgl_approval2,to_char(s.tgl_approval,'DD/MM/YYYY') as tgl_approval3,
                                  to_char(t.tgl_approval,'DD/MM/YYYY') as tgl_approval4,to_char(u.tgl_approval,'DD/MM/YYYY') as tgl_approval5,to_char(v.tgl_approval,'DD/MM/YYYY') as tgl_approval6,
                                  a.uang_muka
                                  from spk.bapp_heading a
                                  left join spk.kontrak_heading b on a.no_kontrak=b.no_kontrak
                                  left join spk.master_kontraktor c on b.kode_kontraktor=c.kode_kontraktor
                                  and b.kode_pt=c.kode_pt                                  
                                  left join accounting.tperusahaan d on a.kode_pt=d.kode_pt

                                  left join payroll.master_biodata e on  a.kode_npk1=e.no_npk
                                  left join payroll.master_biodata f on  a.kode_npk2=f.no_npk
                                  left join payroll.master_biodata g on  a.kode_npk3=g.no_npk
                                  left join payroll.master_biodata h on  a.kode_npk4=h.no_npk
                                  left join payroll.master_biodata i on  a.kode_npk5=i.no_npk
                                  left join payroll.master_biodata j on  a.kode_npk6=j.no_npk

                                  left join payroll.master_kelompok_organisasi k on e.bagian=k.kode_organisasi and k.kelompok_organisasi='6'
                                  left join payroll.master_kelompok_organisasi l on f.bagian=l.kode_organisasi and l.kelompok_organisasi='6'
                                  left join payroll.master_kelompok_organisasi m on g.bagian=m.kode_organisasi and m.kelompok_organisasi='6'
                                  left join payroll.master_kelompok_organisasi n on h.bagian=n.kode_organisasi and n.kelompok_organisasi='6'
                                  left join payroll.master_kelompok_organisasi o on i.bagian=o.kode_organisasi and o.kelompok_organisasi='6'
                                  left join payroll.master_kelompok_organisasi p on j.bagian=p.kode_organisasi and p.kelompok_organisasi='6'

                                  left join approval q on q.no_transaksi=a.no_bapp and q.no_npk=a.kode_npk1
                                  left join approval r on r.no_transaksi=a.no_bapp and r.no_npk=a.kode_npk2
                                  left join approval s on s.no_transaksi=a.no_bapp and s.no_npk=a.kode_npk3
                                  left join approval t on t.no_transaksi=a.no_bapp and t.no_npk=a.kode_npk4
                                  left join approval u on u.no_transaksi=a.no_bapp and u.no_npk=a.kode_npk5
                                  left join approval v on v.no_transaksi=a.no_bapp and v.no_npk=a.kode_npk6
                                  where 1=1
                                  ".$where."
                                  ");
      return $query->result();
    }

    public function secondLevelBAHP($data){
      $where="";

      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }else{
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and a.kode_pt in (".$arrayTxt.")";
      }
      

      if (isset($data['no_bahp']) && $data['no_bahp']!= ""){
        $where .=" and a.no_bapp='".$data['no_bahp']."'";
      }

      $query = $this->db->query("select a.*
                                from spk.bapp_detail a where 1=1 ".$where);
      return $query->result();
    }

     public function firstLevelRptTAHK($data){
      $where="";

      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }else{
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and a.kode_pt in (".$arrayTxt.")";
      }
      

      if (isset($data['no_tahk']) && $data['no_tahk']!= ""){
        $where .=" and b.no_tahk='".$data['no_tahk']."'";
      }
      if (isset($data['no_kontrak']) && $data['no_kontrak']!= ""){
        $where .=" and a.no_kontrak='".$data['no_kontrak']."'";
      }
      if (isset($data['kode_kontraktor']) && $data['kode_kontraktor']!= ""){
        $where .=" and a.kode_kontraktor='".$data['kode_kontraktor']."'";
      }
      if (isset($data['jenis_pekerjaan']) && $data['jenis_pekerjaan']!= ""){
        $where .=" and d.jenis_pekerjaan='".$data['jenis_pekerjaan']."'";
      }
      if (isset($data['dept']) && $data['dept']!= ""){
        $where .=" and a.kode_department='".$data['dept']."'";
      }
      if (isset($data['tgl_tahk_a']) && $data['tgl_tahk_a']!= "" && isset($data['tgl_tahk_b']) && $data['tgl_tahk_b']!= ""){
        $where .=" and b.tgl_tahk between '".$data['tgl_tahk_a']."' and '".$data['tgl_tahk_b']."'";
      }
      if (isset($data['tgl_kontrak_a']) && $data['tgl_kontrak_a']!= "" && isset($data['tgl_kontrak_b']) && $data['tgl_kontrak_b']!= ""){
        $where .=" and a.tgl_kontrak between '".$data['tgl_kontrak_a']."' and '".$data['tgl_kontrak_b']."'";
      }
      if (isset($data['lokasi_pekerjaan']) && $data['lokasi_pekerjaan']!= "" ){
        $where .=" and a.lokasi_pekerjaan ='".$data['lokasi_pekerjaan']."'";
      }


      $query = $this->db->query(" select a.no_kontrak,to_char(a.tgl_kontrak,'DD/MM/YYYY') as tgl_kontrak,
                                  c.nama_kontraktor,a.nilai_kontrak
                                  from spk.kontrak_heading a
                                  left join spk.tahk_heading b on a.no_kontrak=b.no_kontrak  
                                  left join spk.master_kontraktor c on a.kode_kontraktor=c.kode_kontraktor and a.kode_pt=c.kode_pt 
                                  left join spk.kontrak_detail d on a.no_kontrak=d.no_kontrak
                                  where 1=1 
                                  ".$where." group by a.no_kontrak,a.tgl_kontrak,
                                  c.nama_kontraktor,a.nilai_kontrak
                                  ");
      return $query->result();
    }

    public function secondLevelRptTAHK($data){
      $where="";

      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }else{
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and a.kode_pt in (".$arrayTxt.")";
      }

      if (isset($data['no_tahk']) && $data['no_tahk']!= ""){
        $where .=" and a.no_tahk='".$data['no_tahk']."'";
      }
      if (isset($data['no_kontrak']) && $data['no_kontrak']!= ""){
        $where .=" and b.no_kontrak='".$data['no_kontrak']."'";
      }
      if (isset($data['kode_kontraktor']) && $data['kode_kontraktor']!= ""){
        $where .=" and b.kode_kontraktor='".$data['kode_kontraktor']."'";
      }
      if (isset($data['jenis_pekerjaan']) && $data['jenis_pekerjaan']!= ""){
        $where .=" and d.jenis_pekerjaan='".$data['jenis_pekerjaan']."'";
      }
      if (isset($data['dept']) && $data['dept']!= ""){
        $where .=" and b.kode_department='".$data['dept']."'";
      }
      if (isset($data['tgl_tahk_a']) && $data['tgl_tahk_a']!= "" && isset($data['tgl_tahk_b']) && $data['tgl_tahk_b']!= ""){
        $where .=" and a.tgl_tahk between '".$data['tgl_tahk_a']."' and '".$data['tgl_tahk_b']."'";
      }
      if (isset($data['tgl_kontrak_a']) && $data['tgl_kontrak_a']!= "" && isset($data['tgl_kontrak_b']) && $data['tgl_kontrak_b']!= ""){
        $where .=" and b.tgl_kontrak between '".$data['tgl_kontrak_a']."' and '".$data['tgl_kontrak_b']."'";
      }
      if (isset($data['lokasi_pekerjaan']) && $data['lokasi_pekerjaan']!= "" ){
        $where .=" and a.lokasi_pekerjaan ='".$data['lokasi_pekerjaan']."'";
      }


      $query = $this->db->query(" select a.no_tahk,to_char(a.tgl_tahk,'DD/MM/YYYY') as tgl_tahk,
                                  a.nilai_inti,a.nilai_plasma,a.nilai_total,b.no_kontrak
                                  from spk.tahk_heading a
                                  left join spk.kontrak_heading b on a.no_kontrak=b.no_kontrak  
                                  left join spk.master_kontraktor c on b.kode_kontraktor=c.kode_kontraktor and b.kode_pt=c.kode_pt 
                                  left join spk.kontrak_detail d on b.no_kontrak=d.no_kontrak
                                  where 1=1 
                                  ".$where." group by a.no_tahk,a.tgl_tahk,
                                  a.nilai_inti,a.nilai_plasma,a.nilai_total,b.no_kontrak
                                  ");
      return $query->result();
    }
    public function thirdLevelRptTAHK($data){
      $where="";

      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }else{
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and a.kode_pt in (".$arrayTxt.")";
      }
      
      if (isset($data['no_tahk']) && $data['no_tahk']!= ""){
        $where .=" and a.no_tahk='".$data['no_tahk']."'";
      }
      if (isset($data['no_kontrak']) && $data['no_kontrak']!= ""){
        $where .=" and b.no_kontrak='".$data['no_kontrak']."'";
      }
      if (isset($data['kode_kontraktor']) && $data['kode_kontraktor']!= ""){
        $where .=" and c.kode_kontraktor='".$data['kode_kontraktor']."'";
      }
      if (isset($data['jenis_pekerjaan']) && $data['jenis_pekerjaan']!= ""){
        $where .=" and a.jenis_pekerjaan='".$data['jenis_pekerjaan']."'";
      }
      if (isset($data['dept']) && $data['dept']!= ""){
        $where .=" and c.kode_department='".$data['dept']."'";
      }
      if (isset($data['tgl_tahk_a']) && $data['tgl_tahk_a']!= "" && isset($data['tgl_tahk_b']) && $data['tgl_tahk_b']!= ""){
        $where .=" and b.tgl_tahk between '".$data['tgl_tahk_a']."' and '".$data['tgl_tahk_b']."'";
      }
      if (isset($data['tgl_kontrak_a']) && $data['tgl_kontrak_a']!= "" && isset($data['tgl_kontrak_b']) && $data['tgl_kontrak_b']!= ""){
        $where .=" and c.tgl_kontrak between '".$data['tgl_kontrak_a']."' and '".$data['tgl_kontrak_b']."'";
      }
      if (isset($data['lokasi_pekerjaan']) && $data['lokasi_pekerjaan']!= "" ){
        $where .=" and a.lokasi_pekerjaan ='".$data['lokasi_pekerjaan']."'";
      }


      $query = $this->db->query(" select a.jenis_pekerjaan,a.nama_pekerjaan,a.lokasi,a.satuan,a.inti_qtybulan_ini ,
                                  a.plasma_qtybulan_ini ,
                                  a.qty_sdbulan_ini ,
                                  a.qty_sisa_sdbulan_ini ,
                                  a.bulan_ini ,
                                  a.sd_bulan_ini, 
                                  a.sisa_sd_bulan_ini,
                                  a.harga ,a.no_tahk,c.no_kontrak,b.no_tahk,c.kode_department,
                                  to_char(b.tgl_tahk,'DD/MM/YYYY') as tgl_tahk
                                  from spk.tahk_detail a
                                  left join spk.tahk_heading b on  a.no_tahk=b.no_tahk
                                  left join spk.kontrak_heading c on b.no_kontrak=c.no_kontrak  
                                  where 1=1 
                                  ".$where." group by a.jenis_pekerjaan,a.nama_pekerjaan,a.lokasi,a.satuan,a.inti_qtybulan_ini ,
                                  a.plasma_qtybulan_ini ,
                                  a.qty_sdbulan_ini ,
                                  a.qty_sisa_sdbulan_ini ,
                                  a.bulan_ini ,
                                  a.sd_bulan_ini, 
                                  a.sisa_sd_bulan_ini,
                                  a.harga ,a.no_tahk,c.no_kontrak,b.no_tahk,c.kode_department,b.tgl_tahk
                                  ");
      return $query->result();
    }

    public function firstLeveldeptTAHK($data){
      $where="";

      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
        $where .=" and b.kode_pt='".$data['kode_pt']."'";
      }else{
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and b.kode_pt in (".$arrayTxt.")";
      }
      
      if (isset($data['no_tahk']) && $data['no_tahk']!= ""){
        $where .=" and c.no_tahk='".$data['no_tahk']."'";
      }
      if (isset($data['no_kontrak']) && $data['no_kontrak']!= ""){
        $where .=" and b.no_kontrak='".$data['no_kontrak']."'";
      }
      if (isset($data['kode_kontraktor']) && $data['kode_kontraktor']!= ""){
        $where .=" and b.kode_kontraktor='".$data['kode_kontraktor']."'";
      }
      if (isset($data['jenis_pekerjaan']) && $data['jenis_pekerjaan']!= ""){
        $where .=" and d.jenis_pekerjaan='".$data['jenis_pekerjaan']."'";
      }
      if (isset($data['dept']) && $data['dept']!= ""){
        $where .=" and b.kode_department='".$data['dept']."'";
      }
      if (isset($data['tgl_tahk_a']) && $data['tgl_tahk_a']!= "" && isset($data['tgl_tahk_b']) && $data['tgl_tahk_b']!= ""){
        $where .=" and c.tgl_tahk between '".$data['tgl_tahk_a']."' and '".$data['tgl_tahk_b']."'";
      }
      if (isset($data['tgl_kontrak_a']) && $data['tgl_kontrak_a']!= "" && isset($data['tgl_kontrak_b']) && $data['tgl_kontrak_b']!= ""){
        $where .=" and b.tgl_kontrak between '".$data['tgl_kontrak_a']."' and '".$data['tgl_kontrak_b']."'";
      }
      if (isset($data['lokasi_pekerjaan']) && $data['lokasi_pekerjaan']!= "" ){
        $where .=" and b.lokasi_pekerjaan ='".$data['lokasi_pekerjaan']."'";
      }


      $query = $this->db->query(" select a.dept,a.nama_dept,d.jenis_pekerjaan,d.nama_pekerjaan
                                  from accounting.master_department a
                                  left join spk.kontrak_heading b on a.dept=b.kode_department
                                  left join spk.tahk_heading c on b.no_kontrak=c.no_kontrak
                                  left join spk.tahk_detail d on c.no_tahk=d.no_tahk
                                  where 1=1 
                                  ".$where." group by a.dept,a.nama_dept,d.jenis_pekerjaan,d.nama_pekerjaan
                                  ");
      return $query->result();
    }
    public function firstLevelRptBAHP($data){
      $where="";

      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }else{
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and a.kode_pt in (".$arrayTxt.")";
      }
      
      if (isset($data['no_bahp']) && $data['no_bahp']!= ""){
        $where .=" and b.no_bapp='".$data['no_bahp']."'";
      }
      if (isset($data['no_kontrak']) && $data['no_kontrak']!= ""){
        $where .=" and a.no_kontrak='".$data['no_kontrak']."'";
      }
      if (isset($data['kode_kontraktor']) && $data['kode_kontraktor']!= ""){
        $where .=" and a.kode_kontraktor='".$data['kode_kontraktor']."'";
      }
      if (isset($data['jenis_pekerjaan']) && $data['jenis_pekerjaan']!= ""){
        $where .=" and d.jenis_pekerjaan='".$data['jenis_pekerjaan']."'";
      }
      if (isset($data['dept']) && $data['dept']!= ""){
        $where .=" and a.kode_department='".$data['dept']."'";
      }
      if (isset($data['tgl_bahp_a']) && $data['tgl_bahp_a']!= "" && isset($data['tgl_bahp_b']) && $data['tgl_bahp_b']!= ""){
        $where .=" and b.tgl_bapp between '".$data['tgl_bahp_a']."' and '".$data['tgl_bahp_b']."'";
      }
      if (isset($data['tgl_kontrak_a']) && $data['tgl_kontrak_a']!= "" && isset($data['tgl_kontrak_b']) && $data['tgl_kontrak_b']!= ""){
        $where .=" and a.tgl_kontrak between '".$data['tgl_kontrak_a']."' and '".$data['tgl_kontrak_b']."'";
      }
      if (isset($data['lokasi_pekerjaan']) && $data['lokasi_pekerjaan']!= "" ){
        $where .=" and a.lokasi_pekerjaan ='".$data['lokasi_pekerjaan']."'";
      }


      $query = $this->db->query(" select a.no_kontrak,to_char(a.tgl_kontrak,'DD/MM/YYYY') as tgl_kontrak,
                                  to_char(a.tgl_mulai,'DD/MM/YYYY') as tgl_mulai,
                                  to_char(a.tgl_akhir,'DD/MM/YYYY') as tgl_akhir,
                                  c.nama_kontraktor,a.nilai_kontrak
                                  from spk.kontrak_heading a
                                  left join spk.bapp_heading b on a.no_kontrak=b.no_kontrak  
                                  left join spk.master_kontraktor c on a.kode_kontraktor=c.kode_kontraktor and a.kode_pt=c.kode_pt 
                                  left join spk.kontrak_detail d on a.no_kontrak=d.no_kontrak
                                  where 1=1 
                                  ".$where." group by a.no_kontrak,a.tgl_kontrak,
                                  c.nama_kontraktor,a.nilai_kontrak,a.tgl_mulai,a.tgl_akhir
                                  ");
      return $query->result();
    }

    public function secondLevelRptBAHP($data){
      $where="";

      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }else{
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and a.kode_pt in (".$arrayTxt.")";
      }
      
      if (isset($data['no_bahp']) && $data['no_bahp']!= ""){
        $where .=" and a.no_bapp='".$data['no_bahp']."'";
      }
      if (isset($data['no_kontrak']) && $data['no_kontrak']!= ""){
        $where .=" and b.no_kontrak='".$data['no_kontrak']."'";
      }
      if (isset($data['kode_kontraktor']) && $data['kode_kontraktor']!= ""){
        $where .=" and b.kode_kontraktor='".$data['kode_kontraktor']."'";
      }
      if (isset($data['jenis_pekerjaan']) && $data['jenis_pekerjaan']!= ""){
        $where .=" and d.jenis_pekerjaan='".$data['jenis_pekerjaan']."'";
      }
      if (isset($data['dept']) && $data['dept']!= ""){
        $where .=" and b.kode_department='".$data['dept']."'";
      }
      if (isset($data['tgl_bahp_a']) && $data['tgl_bahp_a']!= "" && isset($data['tgl_bahp_b']) && $data['tgl_bahp_b']!= ""){
        $where .=" and a.tgl_bapp between '".$data['tgl_bahp_a']."' and '".$data['tgl_bahp_b']."'";
      }
      if (isset($data['tgl_kontrak_a']) && $data['tgl_kontrak_a']!= "" && isset($data['tgl_kontrak_b']) && $data['tgl_kontrak_b']!= ""){
        $where .=" and b.tgl_kontrak between '".$data['tgl_kontrak_a']."' and '".$data['tgl_kontrak_b']."'";
      }
      if (isset($data['lokasi_pekerjaan']) && $data['lokasi_pekerjaan']!= "" ){
        $where .=" and a.lokasi_pekerjaan ='".$data['lokasi_pekerjaan']."'";
      }


      $query = $this->db->query(" select a.no_bapp,to_char(a.tgl_bapp,'DD/MM/YYYY') as tgl_bapp,
                                  a.nilai_inti,a.nilai_plasma,a.nilai_total,a.nilai_total_retensi,b.no_kontrak,e.no_transaksi,to_char(e.tgl_transaksi,'DD/MM/YYYY') as tgl_pp
                                  ,(case when a.tgl_posting is null  then 'BELUM' else 'SUDAH' end) as  status_bapp,
                                  (case when a.tgl_posting_retensi is null  then 'BELUM' else 'SUDAH' end) as  status_retensi
                                  from spk.bapp_heading a
                                  left join spk.kontrak_heading b on a.no_kontrak=b.no_kontrak  
                                  left join spk.master_kontraktor c on b.kode_kontraktor=c.kode_kontraktor and b.kode_pt=c.kode_pt 
                                  left join spk.kontrak_detail d on b.no_kontrak=d.no_kontrak
                                  left join accounting.transaksi_voucher_heading e on a.no_bapp=e.no_referensi and e.kode_modul='01'
                                  where 1=1 
                                  ".$where." group by a.no_bapp,a.tgl_bapp,
                                  a.nilai_inti,a.nilai_plasma,a.nilai_total,b.no_kontrak,e.no_transaksi,e.tgl_transaksi,a.tgl_posting,a.tgl_posting_retensi,nilai_total_retensi
                             
                                  ");
      return $query->result();
    }
    public function thirdLevelRptBAHP($data){
      $where="";

      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
        $where .=" and a.kode_pt='".$data['kode_pt']."'";
      }else{
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and a.kode_pt in (".$arrayTxt.")";
      }
      
      if (isset($data['no_bahp']) && $data['no_bahp']!= ""){
        $where .=" and a.no_bapp='".$data['no_bahp']."'";
      }
      if (isset($data['no_kontrak']) && $data['no_kontrak']!= ""){
        $where .=" and b.no_kontrak='".$data['no_kontrak']."'";
      }
      if (isset($data['kode_kontraktor']) && $data['kode_kontraktor']!= ""){
        $where .=" and c.kode_kontraktor='".$data['kode_kontraktor']."'";
      }
      if (isset($data['jenis_pekerjaan']) && $data['jenis_pekerjaan']!= ""){
        $where .=" and a.jenis_pekerjaan='".$data['jenis_pekerjaan']."'";
      }
      if (isset($data['dept']) && $data['dept']!= ""){
        $where .=" and c.kode_department='".$data['dept']."'";
      }
      if (isset($data['tgl_bahp_a']) && $data['tgl_bahp_a']!= "" && isset($data['tgl_bahp_b']) && $data['tgl_bahp_b']!= ""){
        $where .=" and b.tgl_bapp between '".$data['tgl_bahp_a']."' and '".$data['tgl_bahp_b']."'";
      }
      if (isset($data['tgl_kontrak_a']) && $data['tgl_kontrak_a']!= "" && isset($data['tgl_kontrak_b']) && $data['tgl_kontrak_b']!= ""){
        $where .=" and c.tgl_kontrak between '".$data['tgl_kontrak_a']."' and '".$data['tgl_kontrak_b']."'";
      }
      if (isset($data['lokasi_pekerjaan']) && $data['lokasi_pekerjaan']!= "" ){
        $where .=" and a.lokasi_pekerjaan ='".$data['lokasi_pekerjaan']."'";
      }


      $query = $this->db->query(" select a.jenis_pekerjaan,a.nama_pekerjaan,a.lokasi,a.satuan,a.inti_qtybulan_ini ,
                                  a.plasma_qtybulan_ini ,
                                  a.qty_sdbulan_ini ,
                                  a.qty_sisa_sdbulan_ini ,
                                  a.bulan_ini ,
                                  a.sd_bulan_ini, 
                                  a.sisa_sd_bulan_ini,
                                  a.harga ,a.no_bapp,c.no_kontrak,c.kode_department,
                                  to_char(b.tgl_bapp,'DD/MM/YYYY') as tgl_bapp
                                  from spk.bapp_detail a
                                  left join spk.bapp_heading b on  a.no_bapp=b.no_bapp
                                  left join spk.kontrak_heading c on b.no_kontrak=c.no_kontrak  
                                  where 1=1 
                                  ".$where." group by a.jenis_pekerjaan,a.nama_pekerjaan,a.lokasi,a.satuan,a.inti_qtybulan_ini ,
                                  a.plasma_qtybulan_ini ,
                                  a.qty_sdbulan_ini ,
                                  a.qty_sisa_sdbulan_ini ,
                                  a.bulan_ini ,
                                  a.sd_bulan_ini, 
                                  a.sisa_sd_bulan_ini,
                                  a.harga ,c.no_kontrak,a.no_bapp,c.kode_department,b.tgl_bapp
                                  ");
      return $query->result();
    }

    public function firstLeveldeptBAHP($data){
      $where="";

      if (isset($data['kode_pt']) && $data['kode_pt']!= ""){
        $where .=" and B.kode_pt='".$data['kode_pt']."'";
      }else{
        $arrayTxt = implode( ',', $this->session->userdata['session_hak_pt']);
        $where .= " and b.kode_pt in (".$arrayTxt.")";
      }
      
      if (isset($data['no_bahp']) && $data['no_bahp']!= ""){
        $where .=" and c.no_bapp='".$data['no_bahp']."'";
      }
      if (isset($data['no_kontrak']) && $data['no_kontrak']!= ""){
        $where .=" and b.no_kontrak='".$data['no_kontrak']."'";
      }
      if (isset($data['kode_kontraktor']) && $data['kode_kontraktor']!= ""){
        $where .=" and b.kode_kontraktor='".$data['kode_kontraktor']."'";
      }
      if (isset($data['jenis_pekerjaan']) && $data['jenis_pekerjaan']!= ""){
        $where .=" and d.jenis_pekerjaan='".$data['jenis_pekerjaan']."'";
      }
      if (isset($data['dept']) && $data['dept']!= ""){
        $where .=" and b.kode_department='".$data['dept']."'";
      }
      if (isset($data['tgl_bahp_a']) && $data['tgl_bahp_a']!= "" && isset($data['tgl_bahp_b']) && $data['tgl_bahp_b']!= ""){
        $where .=" and c.tgl_bapp between '".$data['tgl_bahp_a']."' and '".$data['tgl_bahp_b']."'";
      }
      if (isset($data['tgl_kontrak_a']) && $data['tgl_kontrak_a']!= "" && isset($data['tgl_kontrak_b']) && $data['tgl_kontrak_b']!= ""){
        $where .=" and b.tgl_kontrak between '".$data['tgl_kontrak_a']."' and '".$data['tgl_kontrak_b']."'";
      }
      if (isset($data['lokasi_pekerjaan']) && $data['lokasi_pekerjaan']!= "" ){
        $where .=" and b.lokasi_pekerjaan ='".$data['lokasi_pekerjaan']."'";
      }


      $query = $this->db->query(" select a.dept,a.nama_dept,d.jenis_pekerjaan,d.nama_pekerjaan
                                  from accounting.master_department a
                                  left join spk.kontrak_heading b on a.dept=b.kode_department
                                  left join spk.bapp_heading c on b.no_kontrak=c.no_kontrak
                                  left join spk.bapp_detail d on c.no_bapp=d.no_bapp
                                  where 1=1 
                                  ".$where." group by a.dept,a.nama_dept,d.jenis_pekerjaan,d.nama_pekerjaan
                                  ");
      return $query->result();
    }


  //pragma mark model laporan authorsiasi
  public function model_laporan_authorisasi($param){
    $query = $this->db->query("SELECT a.*,b.nama as n_npk1, b.bagian as n_bagian1, c.nama as n_npk2, c.bagian as n_bagian2,
                              (CASE 
                                  WHEN a.kode_lokasi = '1'  THEN 'HO' ELSE 'SITE' 
                              END) as  n_lokasi 
                              FROM spk.table_authorisasi a 
                              LEFT JOIN payroll.master_biodata b ON a.kode_pt = b.kode_pt AND a.no_npk1 = b.no_npk
                              LEFT JOIN payroll.master_biodata c ON a.kode_pt = c.kode_pt AND a.no_npk2 = c.no_npk
                              WHERE a.kode_pt = '".$param['site']."'
                              AND a.kode_lokasi = '".$param['k_lokasi']."'
                              ORDER BY no_rut");
    return $query->result();
  }

   public function history_ppk($param){
      $where = '';
      $where2 = '';
      if ($param['no_transaksi'] != '') {
        $where .= " AND a.no_ppk = '".$param['no_transaksi']."'";
      }


      if ($param['k_kontraktor'] != '') {
        $where .= " AND a.kode_kontraktor = '".$param['k_kontraktor']."'";
      }

      if ($param['k_lokasi'] != '') {
        $where .= " AND a.kode_lokasi like '%".$param['k_lokasi']."%'";
      }

      if ($param['k_pekerjaan'] != '') {
        $where .= " AND a.kelompok = '%".$param['k_pekerjaan']."%'";
      }

      if ($param['dept'] != '6') {
        $where .= " AND a.kode_department = '".$param['dept']."'";
      }

      if ($param['date1'] != '' && $param['date2'] != '') {
        $where .= " AND date(a.tgl_ppk) between '".$param['date1']."' AND '".$param['date2']."'";
      }

      if ($param['site'] != '' && $param['site'] != '*') {
        $where .= " AND a.kode_pt = '".$param['site']."'";
        $where2 .= " and a.kode_pt = '".$param['site']."'";
      }
      $query = $this->db->query("SELECT a.kode_pt, 
                                     a.no_ppk, 
                                     Date(a.tgl_ppk)                     AS tgl_ppk, 
                              
                                     a.lokasi_pekerjaan as lokasi_pekerjaan, 
                                     r.no_kontrak, 
                                     To_char(r.tgl_kontrak, 'DD/MM/YYYY')       AS tgl_kontrak, 
                                     r.nama_proyek as nama_proyek, 
                                     s.no_bapp, 
                                     To_char(s.tgl_bapp, 'DD/MM/YYYY')       AS tgl_bapp, 
                                     v.no_transaksi as no_voucher,w.no_transaksi as no_bpu,v.keterangan as keterangan_voucher,v.tgl_voucher,w.tgl_bpu
                              FROM   spk.ppk_heading a                                     
                                     LEFT JOIN spk.kontrak_heading r 
                                            ON a.no_ppk = r.no_ppk 
                                     LEFT JOIN spk.bapp_heading s 
                                            ON r.no_kontrak = s.no_kontrak 
                                    left join (select a.kode_pt,a.no_referensi,a.no_transaksi,a.keterangan,to_char(a.tgl_transaksi,'DD/MM/YYYY') as tgl_voucher from accounting.transaksi_voucher_heading a 
                                               where 1=1 ".$where2." ) v on v.kode_pt=s.kode_pt and v.no_referensi=s.no_bapp
                                    left join (select a.kode_pt,c.no_faktur,c.no_transaksi,a.no_bapp,to_char(d.tgl_transaksi,'DD/MM/YYYY') as tgl_bpu from spk.bapp_heading a
                                                left join accounting.transaksi_voucher_heading b on a.kode_pt=b.kode_pt and a.no_bapp=b.no_referensi
                                                left join accounting.transaksi_pp_detail c  on b.kode_pt=c.kode_pt and c.no_faktur=b.no_transaksi
                                                left join accounting.transaksi_pp_heading d  on d.kode_pt=c.kode_pt and d.no_transaksi=c.no_transaksi
                                               where 1=1 ".$where2." ) w on w.kode_pt=v.kode_pt and w.no_bapp=s.no_bapp

                                              WHERE 1=1 ".$where."");
    
    return $query->result();
  }

    public function model_laporan_retensi($param) {
        if ($param['site'] != '' && $param['site'] != '*') {
          $where .= " AND a.kode_pt = '".$param['site']."'";
        }
        if ($param['kode_pt'] != '' && $param['kode_pt'] != '*') {
          $where .= " AND a.kode_pt = '".$param['kode_pt']."'";
        }
        if ($param['no_retensi'] != '' && $param['no_retensi'] != '*') {
          $where .= " AND a.no_retensi = '".$param['no_retensi']."'";
        }

        $query = $this->db->query("SELECT
                                      A .*, b.no_bahp,
                                      b.jml_bahp,
                                      b.flag AS flag_d,
                                      C.nama_pt,
                                      mb1.nama AS nama_npk1,
                                      mb2.nama AS nama_npk2,
                                      mb3.nama AS nama_npk3,
                                      mb4.nama AS nama_npk4,
                                      mb5.nama AS nama_npk5,
                                      kel1.nama_organisasi AS jabatan1,
                                      kel2.nama_organisasi AS jabatan2,
                                      kel3.nama_organisasi AS jabatan3,
                                      kel4.nama_organisasi AS jabatan4,
                                      kel5.nama_organisasi AS jabatan5,
                                      ap1.id_approval AS id_approval1,
                                      ap2.id_approval AS id_approval2,
                                      ap3.id_approval AS id_approval3,
                                      ap4.id_approval AS id_approval4,
                                      ap5.id_approval AS id_approval5,
                                      to_char(
                                        ap1.tgl_approval,
                                        'DD/MM/YYYY'
                                      ) AS tgl_approval1,
                                      to_char(
                                        ap2.tgl_approval,
                                        'DD/MM/YYYY'
                                      ) AS tgl_approval2,
                                      to_char(
                                        ap3.tgl_approval,
                                        'DD/MM/YYYY'
                                      ) AS tgl_approval3,
                                      to_char(
                                        ap4.tgl_approval,
                                        'DD/MM/YYYY'
                                      ) AS tgl_approval4,
                                      to_char(
                                        ap5.tgl_approval,
                                        'DD/MM/YYYY'
                                      ) AS tgl_approval5,
                                      COALESCE(d.persen_retensi,0) as persen_retensi,
                                      d.tgl_akhir,d.tgl_mulai,e.nama_kontraktor,e.alamat_1,e.alamat_2,e.telpon,
                                      f.tgl_bapp,g.no_transaksi
                                    FROM
                                      spk.retensi_heading A
                                    LEFT JOIN spk.retensi_detail b ON A .kode_pt = b.kode_pt
                                    AND A .no_retensi = b.no_retensi
                                    LEFT JOIN accounting.tperusahaan C ON A .kode_pt = C .kode_pt
                                    LEFT JOIN spk.kontrak_heading d ON a.kode_pt = d.kode_pt AND a.no_kontrak = d.no_kontrak
                                    LEFT JOIN spk.master_kontraktor e ON a.kode_pt = e.kode_pt AND d.kode_kontraktor = e.kode_kontraktor
                                    LEFT JOIN spk.bapp_heading f ON a.kode_pt = f.kode_pt AND b.no_bahp = f.no_bapp
                                    LEFT JOIN accounting.transaksi_voucher_heading g ON a.kode_pt = g.kode_pt AND f.no_bapp = g.no_referensi
                                    LEFT JOIN payroll.master_biodata mb1 ON A .kode_npk1 = mb1.no_npk
                                    LEFT JOIN payroll.master_biodata mb2 ON A .kode_npk2 = mb2.no_npk
                                    LEFT JOIN payroll.master_biodata mb3 ON A .kode_npk3 = mb3.no_npk
                                    LEFT JOIN payroll.master_biodata mb4 ON A .kode_npk4 = mb4.no_npk
                                    LEFT JOIN payroll.master_biodata mb5 ON A .kode_npk5 = mb5.no_npk
                                    LEFT JOIN payroll.master_kelompok_organisasi kel1 ON mb1.bagian = kel1.kode_organisasi
                                    AND kel1.kelompok_organisasi = '6'
                                    LEFT JOIN payroll.master_kelompok_organisasi kel2 ON mb2.bagian = kel2.kode_organisasi
                                    AND kel2.kelompok_organisasi = '6'
                                    LEFT JOIN payroll.master_kelompok_organisasi kel3 ON mb3.bagian = kel3.kode_organisasi
                                    AND kel3.kelompok_organisasi = '6'
                                    LEFT JOIN payroll.master_kelompok_organisasi kel4 ON mb4.bagian = kel4.kode_organisasi
                                    AND kel4.kelompok_organisasi = '6'
                                    LEFT JOIN payroll.master_kelompok_organisasi kel5 ON mb5.bagian = kel5.kode_organisasi
                                    AND kel5.kelompok_organisasi = '6'
                                    LEFT JOIN approval ap1 ON A .no_retensi = ap1.no_transaksi
                                    AND A .kode_npk1 = ap1.no_npk
                                    LEFT JOIN approval ap2 ON A .no_retensi = ap2.no_transaksi
                                    AND A .kode_npk2 = ap2.no_npk
                                    LEFT JOIN approval ap3 ON A .no_retensi = ap3.no_transaksi
                                    AND A .kode_npk3 = ap3.no_npk 
                                    LEFT JOIN approval ap4 ON A .no_retensi = ap4.no_transaksi
                                    AND A .kode_npk4 = ap4.no_npk
                                    LEFT JOIN approval ap5 ON A .no_retensi = ap5.no_transaksi
                                    AND A .kode_npk5 = ap5.no_npk WHERE 1=1 ".$where." ORDER BY no_bahp asc ");
        return $query->result();
    }
  
}
?>