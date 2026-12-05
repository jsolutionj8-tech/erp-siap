<?php
Class Laporan_so_model extends CI_Model {

    public function GroupKode($data){
      $where ="";
      if (isset($data['barcode']) &&  $data['barcode'] != "" &&  $data['barcode'] != "kosong"){

          $where .=" and trim(a.kode_barcode)='".$data['barcode']."'";
        }

        if (isset($data['dept']) &&  $data['dept'] != "" &&  $data['dept'] != "kosong"){

          $where .=" and a.dept='".$data['dept']."'";
        }

      // $query = $this->db->query("select kode_barcode,kode_barang,nama_barang,
      //                              to_char(tgl_opname,'DD/MM/YYYY') as tanggal,stok_akhir from inventory.master_barang_stock_opname 
      //                              where  tgl_opname='".$data['tgl_opname']."' and kode_pt='".$data['kode_pt']."' ".$where);

        $query = $this->db->query("select trim(a.kode_barcode) as kode_barcode,a.kode_barang,a.nama_barang,
                                     (case when (To_char(b.tgl_opname, 'DD/MM/YYYY') is null) then
                                        '".$data['tgl_opname']."'
                                       else
                                          To_char(b.tgl_opname, 'DD/MM/YYYY')
                                       end ) as tanggal
                                          
                                     ,coalesce(b.stok_akhir,0) as stok_akhir from inventory.master_barang a
                                    left join inventory.master_barang_stock_opname b on a.kode_pt=b.kode_pt and trim(a.kode_barcode)=trim(b.kode_barcode) and  b.tgl_opname='".$data['tgl_opname']."' 
                                    where  a.kode_pt='".$data['kode_pt']."' and a.kode_jenis <> '401'".$where);
      return $query->result();
    }

    public function secondlevel_history_masuk($data){
        $where ="";
         if (isset($data['barcode']) &&  $data['barcode'] != "" &&  $data['barcode'] != "kosong"){

          $where .=" and trim(b.kode_barcode)='".$data['barcode']."'";
        }

        $tgl_opname = str_replace('\'', '', $data['tgl_opname']);
        $samadengan = "";
        if (($data['periode_awal'] == $data['periode_akhir']) || ( $tgl_opname !=$data['periode_awal'])){
          $samadengan = "=";
        }

        $query = $this->db->query(" select b.no_ttg as id,
                                    sum(case when (b.satuan = x.satuan) then
                                             b.jumlah
                                        else 
                                            case when f.nilai is not null then
                                             case when (g.parent < f.parent) then
                                                      b.jumlah / f.nilai
                                                   else
                                                      b.jumlah * g.nilai
                                                   end
                                            else 
                                              b.jumlah
                                            end
                                        end) as jumlah,trim(b.kode_barcode) as kode,
                                    to_char(c.tgl_ttg,'DD/MM/YYYY') as tgl
                                    ,b.keterangan,e.nama_suplier as nama,c.jenis_ttg,j.nama_pt as nama_pt_mutasi
                                    from inventory.transaksi_ttg_detail b
                                    left join inventory.transaksi_ttg_heading c on b.no_ttg=c.no_ttg 
                                    left join inventory.transaksi_po_heading d on c.no_po=d.no_po
                                    left join inventory.transaksi_pr_heading h on d.no_pr=h.no_pr
                                    left join sales.master_suplier e on d.kode_suplier=e.kode_suplier and d.kode_pt=e.kode_pt and e.status='2'
                                    left join inventory.master_barang x on trim(x.kode_barcode)=trim(b.kode_barcode) and b.kode_pt=x.kode_pt
                                    left join inventory.konversi_tabel f on x.satuan = f.satuan
                                    left join inventory.konversi_tabel g on b.satuan = g.satuan
                                    left join inventory.transaksi_fkb_heading i on c.kode_pt=i.pt_mutasi and c.no_po=i.no_fkb
                                    left join accounting.tperusahaan j on i.kode_pt=j.kode_pt

                                    where b.no_ttg=c.no_ttg and (h.jenis_pr='1' or c.jenis_ttg <> '1') and
                                    c.tgl_ttg >".$samadengan." '".$data['periode_awal']."' and c.tgl_ttg <= '".$data['periode_akhir']."'                                
                                    and b.kode_pt='".$data['kode_pt']."' ".$where."
                                    group by b.no_ttg,b.kode_barcode,c.tgl_ttg,b.keterangan,e.nama_suplier,c.jenis_ttg,j.nama_pt order by c.tgl_ttg");
        return $query->result();
    }

    public function secondlevel_history_keluar($data){
        $where ="";
         if (isset($data['barcode']) &&  $data['barcode'] != "" &&  $data['barcode'] != "kosong"){
          $where .=" and trim(b.kode_barcode)='".$data['barcode']."'";
        }
        
        $tgl_opname = str_replace('\'', '', $data['tgl_opname']);
        $samadengan = "";
        if (($data['periode_awal'] == $data['periode_akhir']) || ( $tgl_opname !=$data['periode_awal'])){
          $samadengan = "=";
        }
        $query = $this->db->query("select b.no_fkb as id,
                                      sum(case when (b.satuan = e.satuan) then
                                             b.jumlah
                                        else 
                                            case when f.nilai is not null then
                                             case when (g.parent < f.parent) then
                                                      b.jumlah / f.nilai
                                                   else
                                                      b.jumlah * g.nilai
                                                   end
                                            else 
                                              b.jumlah
                                            end
                                        end) as jumlah,
                                    b.kode_barcode as kode,
                                    to_char(c.tgl_fkb,'DD/MM/YYYY') as tgl
                                    ,b.keterangan,d.nama,j.nama_pt as nama_pt_mutasi,c.sumber as jenis_skb,c.is_mutasi
                                    from inventory.transaksi_fkb_detail b
                                    left join inventory.transaksi_fkb_heading c on b.no_fkb=c.no_fkb 
                                    left join inventory.transaksi_fpb_heading y on c.no_fpb=y.no_fpb
                                    left join payroll.master_biodata d on c.npk_penerima=d.no_npk
                                    left join inventory.master_barang e on trim(e.kode_barcode)=trim(b.kode_barcode) and b.kode_pt=e.kode_pt
                                    left join inventory.konversi_tabel f on e.satuan = f.satuan
                                    left join inventory.konversi_tabel g on b.satuan = g.satuan
                                    left join accounting.tperusahaan j on c.pt_mutasi=j.kode_pt

                                    where b.no_fkb=c.no_fkb and
                                    c.tgl_fkb >".$samadengan." '".$data['periode_awal']."' and c.tgl_fkb <= '".$data['periode_akhir']."'                                
                                    and b.kode_pt='".$data['kode_pt']."' ".$where." 
                                    group by b.no_fkb,b.kode_barcode,c.tgl_fkb,b.keterangan,d.nama,j.nama_pt,c.sumber,c.is_mutasi order by c.tgl_fkb");
        return $query->result();
    }

    public function groupJenis($data){
        $where="";

        if (isset($data['stock_so']) &&  $data['stock_so'] != "" ){
          $where .=" and (a.stok_akhir <> 0 or a.stok_opname <> 0)";
        }
        if (isset($data['barcode']) &&  $data['barcode'] != "" &&  $data['barcode'] != "kosong"){
          $where .=" and trim(a.kode_barcode)='".$data['barcode']."'";
        }
        if (isset($data['dept']) &&  $data['dept'] != "" &&  $data['dept'] != "kosong"){
          $where .=" and a.dept='".$data['dept']."'";
        }
        $query = $this->db->query(" select a.kode_jenis,b.nama_jenis ,a.kode_pt
                                    from inventory.master_barang_stock_opname a 
                                    left join inventory.master_jenis_barang b on a.kode_jenis=b.kode_jenis and a.kode_pt=b.kode_pt
                                    where a.tgl_opname='".$data['periode_opname']."' and b.kode_pt='".$data['kode_pt']."'
                                    and b.jenis_barang ='1' and a.kode_jenis <> '401' and a.kode_jenis <> '402' and a.kode_jenis <> '403' and a.kode_jenis <> '404' ".$where." group by a.kode_jenis,b.nama_jenis ,a.kode_pt order by a.kode_jenis");
        return $query->result();
    }
  
  
   public function groupJenisHrg($data){
        $where="";

         if (isset($data['stock_so']) &&  $data['stock_so'] != "" ){
          $where .=" and (a.stok_akhir <> 0 or a.stok_opname <> 0)";
        } 
         if (isset($data['barcode']) &&  $data['barcode'] != "" &&  $data['barcode'] != "kosong"){
          $where .=" and trim(a.kode_barcode)='".$data['barcode']."'";
        }
    if (isset($data['dept']) &&  $data['dept'] != "" &&  $data['dept'] != "kosong"){
          $where .=" and a.dept='".$data['dept']."'";
        }
        $query = $this->db->query(" select a.kode_jenis,b.nama_jenis ,a.kode_pt
                                    from inventory.master_barang a 
                                    left join inventory.master_jenis_barang b on trim(a.kode_jenis)=trim(b.kode_jenis) and a.kode_pt=b.kode_pt
                                    where   a.kode_pt='".$data['kode_pt']."'
                                    and b.jenis_barang ='1' ".$where." and a.kode_jenis <> '401' and a.kode_jenis <> '402' and a.kode_jenis <> '403' and a.kode_jenis <> '404' group by a.kode_jenis,b.nama_jenis,a.kode_pt order by a.kode_jenis");
        return $query->result();
    }
    public function saldo_so($data){
        // $query=$this->db->query("select a.kode_barcode,a.nama_barang,a.satuan,a.kode_jenis,a.stok_akhir as jumlah_so,
        //                         a.harga_pokok as harga_so,d.jumlah as jumlah_ttg,d.harga as harga_ttg
        //                         ,e.jumlah as jumlah_skb,e.harga as harga_skb
        //                         from inventory.master_barang_stock_opname a
        //                         left join 
        //                             (select sum(b.jumlah) as jumlah ,sum(b.total_harga) as harga,b.kode_barcode,b.kode_pt
        //                             from inventory.transaksi_ttg_detail b, inventory.transaksi_ttg_heading c 
        //                             where b.no_ttg=c.no_ttg and 
        //                             c.tgl_ttg >= '".$data['periode_awal']."'  and c.tgl_ttg <= '".$data['periode_akhir']."'  group by b.kode_barcode,b.kode_pt ) d
        //                             on d.kode_barcode=a.kode_barcode and d.kode_pt=a.kode_pt
        //                         left join
        //                             (select sum(f.jumlah) as jumlah ,sum(f.total_harga) as harga,f.kode_barcode,f.kode_pt
        //                             from inventory.transaksi_fkb_detail f, inventory.transaksi_fkb_heading g 
        //                             where f.no_fkb=g.no_fkb and 
        //                             g.tgl_fkb >='".$data['periode_awal']."'  and g.tgl_fkb <= '".$data['periode_akhir']."'  group by f.kode_barcode,f.kode_pt) e
        //                             on e.kode_barcode=a.kode_barcode and e.kode_pt=a.kode_pt
        //                          where a.kode_pt='".$data['kode_pt']."' 
        //                         and a.tgl_opname = '".$data['tgl_opname']."' ");

        // if ($data['tgl_opname'] == ''){
        //     $tgl_opname='null';
        // }else{
        //     $tgl_opname="'".$data['tgl_opname']."'";
        // }
        if ($data['tgl_opname'] != '' ){
          $tgl_opname="'".$data['tgl_opname']."'";
          $field = "coalesce(x.stok_akhir,0) as jumlah_so,
                                      case when coalesce(x.harga_pokok,0) = '0' then
                                          a.harga_pokok
                                      else
                                          coalesce(x.harga_pokok,0)
                                      end as harga_so";
          $join = "left join inventory.master_barang_stock_opname x on a.kode_pt=x.kode_pt and trim(a.kode_barcode)=trim(x.kode_barcode)  and x.tgl_opname=".$tgl_opname." ";        
          $wherejoin = "and (x.stok_akhir <> 0 or d.jumlah > 0 or e.jumlah > 0)";                            
           
        }else{
          $field = "coalesce(a.stok_awal,0) as jumlah_so,
                                      a.harga_pokok as harga_so";
          $join="";  
           $tgl_opname='null';        
           $wherejoin="";                          
          //belum ada opname
          //$periode_awal='';
        } 

        $where ="";

        if (isset($data['dept']) &&  $data['dept'] != "" &&  $data['dept'] != "kosong"){
          $where .=" and a.dept='".$data['dept']."'";
        }

         if (isset($data['barcode']) &&  $data['barcode'] != "" &&  $data['barcode'] != "kosong"){
          $where .=" and trim(a.kode_barcode)='".$data['barcode']."'";
        }

        $tgl_opname = str_replace('\'', '', $tgl_opname);
        $samadengan = "";
        if (($data['periode_awal'] == $data['periode_akhir']) || ( $tgl_opname !=$data['periode_awal'])){
          $samadengan = "=";
        }
        $query=$this->db->query("select a.kode_pt,trim(a.kode_barcode) as kode_barcode,a.nama_barang,a.satuan,a.kode_jenis, ".$field.",
                                    coalesce(d.jumlah,0) as jumlah_ttg,d.harga as harga_ttg
                                    ,coalesce(e.jumlah,0)  as jumlah_skb,e.harga as harga_skb
                                    
                                    from inventory.master_barang a
                                    ".$join."
                                    left join 
                                        (select  
                                            sum(case when (b.satuan = e.satuan)  then
                                             b.jumlah 
                                            else 
                                                case when f.nilai is not null then
                                                 case when (g.parent < f.parent) then
                                                          b.jumlah / f.nilai
                                                       else
                                                          b.jumlah * g.nilai
                                                       end
                                                 else
                                                   b.jumlah
                                                 end
                                            end) as jumlah,
                                            sum(case when (f.satuan = g.satuan) then
                                                 b.total_harga
                                            else 
                                                case when f.nilai is not null then
                                                 case when (g.parent < f.parent) then
                                                          (b.jumlah / f.nilai) * (b.harga_satuan * f.nilai)
                                                       else
                                                          (b.jumlah * g.nilai) * (b.harga_satuan / g.nilai)
                                                       end
                                                else
                                                  b.total_harga
                                                end
                                            end) as harga,
                                            trim(b.kode_barcode) as kode_barcode,b.kode_pt
                                        from inventory.transaksi_ttg_detail b 
                                        left join inventory.transaksi_ttg_heading c on b.no_ttg=c.no_ttg
                                        left join inventory.transaksi_po_heading d on c.no_po=d.no_po
                                        left join inventory.transaksi_pr_heading h on d.no_pr=h.no_pr
                                        left join inventory.master_barang e on trim(e.kode_barcode)=trim(b.kode_barcode) and b.kode_pt=e.kode_pt
                                        left join inventory.konversi_tabel f on e.satuan = f.satuan
                                        left join inventory.konversi_tabel g on b.satuan = g.satuan 
                                        
                                        where (h.jenis_pr='1' or c.jenis_ttg <> '1') and
                                        c.tgl_ttg >".$samadengan." '".$data['periode_awal']."'  and c.tgl_ttg <= '".$data['periode_akhir']."'  group by trim(b.kode_barcode),b.kode_pt ) d
                                        on trim(d.kode_barcode)=trim(a.kode_barcode) and d.kode_pt=a.kode_pt
                                    left join
                                    (select 
                                        sum(case when (b.satuan = e.satuan) then
                                             b.jumlah
                                            else 
                        case when f.nilai is not null then
                                                 case when (g.parent < f.parent) then
                                                          b.jumlah / f.nilai
                                                       else
                                                          b.jumlah * g.nilai
                                                       end
                        else
                                                   b.jumlah
                                                 end
                                            end) as jumlah,
                                            sum(case when (f.satuan = g.satuan) then
                                                 b.total_harga
                                            else 
                                                 case when (g.parent < f.parent) then
                                                          (b.jumlah / f.nilai) * (b.harga_satuan * f.nilai)
                                                       else
                                                          (b.jumlah * g.nilai) * (b.harga_satuan / g.nilai)
                                                       end
                                            end) as harga,
                                        trim(b.kode_barcode) as kode_barcode,b.kode_pt
                                    from inventory.transaksi_fkb_detail b
                                    left join  inventory.transaksi_fkb_heading c on b.no_fkb = c.no_fkb
                                    left join inventory.master_barang e on trim(e.kode_barcode)=trim(b.kode_barcode) and b.kode_pt=e.kode_pt
                                    left join inventory.konversi_tabel f on e.satuan = f.satuan
                                    left join inventory.konversi_tabel g on b.satuan = g.satuan  
                                    where 
                                    c.tgl_fkb >".$samadengan." '".$data['periode_awal']."'  and c.tgl_fkb <= '".$data['periode_akhir']."'  group by trim(b.kode_barcode),b.kode_pt) e
                                    on trim(e.kode_barcode)=trim(a.kode_barcode) and e.kode_pt=a.kode_pt
                                 where a.kode_pt='".$data['kode_pt']."' and a.kode_jenis <> '401' and a.kode_jenis <> '402' and a.kode_jenis <> '403' and a.kode_jenis <> '404'
                                 ".$wherejoin." ".$where);
        return $query->result();
    }

    public function stock_so($data){
        $where="";

        if (isset($data['kode_pt']) &&  $data['kode_pt'] != ""){
          $where .=" and a.kode_pt='".$data['kode_pt']."'";
        }
        if (isset($data['kode_jenis']) &&  $data['kode_jenis'] != "kosong"){

          $where .=" and a.kode_jenis='".$data['kode_jenis']."'";
        }

        if (isset($data['barcode']) &&  $data['barcode'] != "kosong" &&  $data['barcode'] != ""){

          $where .=" and trim(a.kode_barcode)='".$data['barcode']."'";
        }

        if (isset($data['periode_opname']) &&  $data['periode_opname'] != ""){

          $where .=" and a.tgl_opname='".$data['periode_opname']."'";
        }

        if (isset($data['dept']) &&  $data['dept'] != ""){

          $where .=" and a.dept='".$data['dept']."'";
        }

        if (isset($data['stock_so']) &&  $data['stock_so'] != "" ){
          $where .=" and (stok_akhir <> 0 or stok_opname <> 0)";
        } 

        $query = $this->db->query("select a.kode_pt,a.kode_jenis,b.nama_jenis,
                                        a.stok_opname,trim(a.kode_barcode) as kode_barcode,a.kode_barang,
                                        a.nama_barang,a.satuan,a.stok_akhir,
                                        a.harga_pokok, a.tgl_opname,
                                        p.id_approval as id_approval1,q.id_approval as id_approval2,
                                        to_char(p.tgl_approval,'DD/MM/YYYY') as tgl_approval1,to_char(q.tgl_approval,'DD/MM/YYYY') as tgl_approval2,
                                        g.nama as nama1,
                                        h.nama as nama2,
                                        k.nama_organisasi as bagian_1,
                                        l.nama_organisasi as bagian_2
                                         from inventory.master_barang_stock_opname a
                                        left join inventory.master_jenis_barang b on a.kode_jenis = b.kode_jenis and a.kode_pt=b.kode_pt
                                        and a.kode_pt=b.kode_pt
                                        LEFT JOIN payroll.master_biodata g ON  a.kode_npk1 = g.no_npk
                                        LEFT JOIN payroll.master_biodata h ON  a.kode_npk2 = h.no_npk
                                        
                                        left join payroll.master_kelompok_organisasi k on g.bagian=k.kode_organisasi and k.kelompok_organisasi='6'
                                        left join payroll.master_kelompok_organisasi l on h.bagian=l.kode_organisasi and l.kelompok_organisasi='6'
                                        

                                        left join approval p on p.no_transaksi=a.no_transaksi and p.no_npk=a.kode_npk1
                                        left join approval q on q.no_transaksi=a.no_transaksi and q.no_npk=a.kode_npk2
                                        
                                        where 1=1 ".$where);
        return $query->result();
    }

    public function GroupKode2($data){
        $where="";
        if (isset($data['barcode']) &&  $data['barcode'] != "" &&  $data['barcode'] != "kosong"){

          $where .=" and trim(kode_barcode)='".$data['barcode']."'";
        }

        $query = $this->db->query("select trim(kode_barcode) as kode_barcode,kode_barang,nama_barang,
                                   '-' as tanggal,0 as stok_akhir from inventory.master_barang 
                                   where  kode_pt='".$data['kode_pt']."' ".$where);

        return $query->result();
    }

    public function groupJenis2($data){
        $where="";

        $query = $this->db->query(" select a.kode_jenis,a.nama_jenis ,a.kode_pt
                                    from inventory.master_jenis_barang a 
                                    where a.kode_pt='".$data['kode_pt']."'
                                    and a.jenis_barang ='1'  and a.kode_jenis <> '401' and a.kode_jenis <> '402' and a.kode_jenis <> '403' and a.kode_jenis <> '404' group by a.kode_jenis,a.nama_jenis,a.kode_pt order by a.kode_jenis");
        return $query->result();
    }

    public function mutasi_barang($data){
      $sql_so="";

      if($data['tgl_opname'] != ''){
        $sql_so = "select  '-' AS no_transaksi, a.kode_pt,
                        a.kode_barcode::text,
                        b.nama_barang,
                        date(a.tgl_opname) as tanggal,
                        b.satuan , 
                        a.stok_akhir as jumlah_so,
                        a.harga_pokok as harga_satuan_so ,
                        (a.stok_akhir * a.harga_pokok) as total_so,
                        0 as jumlah_ttg,
                        0 as harga_satuan_ttg ,
                        0 as total_ttg,
                        0 as jumlah_skb,
                        0 as harga_satuan_skb ,
                        0 as total_skb,
                        '-' as lokasi,
                        '-' as bulan_pembulatan,
                        '-' as tahun_pembulatan,'1' as urutan,'-' as nama_asset
                from inventory.master_barang_stock_opname a
                        left join inventory.master_barang b on trim(a.kode_pt)=trim(b.kode_pt) and trim(a.kode_barcode)=trim(b.kode_barcode) 
                where a.tgl_opname='".$data['tgl_opname']."' and  a.kode_pt='".$data['kode_pt']."'
                union all";
      } 

      $sql = $this->db->query($sql_so." 
                select  a.no_ttg AS no_transaksi, 
                        a.kode_pt,
                        b.kode_barcode::text,
                        b.nama_barang,
                        date(a.tgl_ttg) as tanggal,
                        b.satuan , 
                        0 as jumlah_so,
                        0 as harga_satuan_so ,
                        0 as total_so,
                        b.jumlah as jumlah_ttg,
                        b.harga_satuan as harga_satuan_ttg ,
                        (b.jumlah * b.harga_satuan) as total_ttg,       
                        0 as jumlah_skb,
                        0 as harga_satuan_skb ,
                        0 as total_skb ,
                        '-' as lokasi,
                        '-' as bulan_pembulatan,
                        '-' as tahun_pembulatan,'2' as urutan,'-' as nama_asset
                from inventory.transaksi_ttg_heading a 
                      left join inventory.transaksi_ttg_detail b on a.kode_pt=b.kode_pt and a.no_ttg=b.no_ttg
                      left join inventory.master_barang c on trim(b.kode_pt)=trim(c.kode_pt) and trim(b.kode_barcode)=trim(c.kode_barcode)
                where (a.tgl_ttg >= '".$data['periode_awal']."' and a.tgl_ttg <= '".$data['periode_akhir']."') and a.kode_pt='".$data['kode_pt']."'
                union all
                select  a.no_fkb AS no_transaksi,
                        a.kode_pt,
                        b.kode_barcode::text,
                        b.nama_barang,
                        date(a.tgl_fkb) as tanggal,
                        b.satuan , 
                        0 as jumlah_so,
                        0 as harga_satuan_so ,
                        0 as total_so,
                        0 as jumlah_ttg,
                        0 as harga_satuan_ttg ,
                        0 as total_ttg ,
                        b.jumlah as jumlah_skb,
                        b.harga_satuan as harga_satuan_skb ,
                        (b.jumlah * b.harga_satuan) as total_skb ,
                        b.lokasi as lokasi,
                        d.bulan_pembulatan,
                        d.tahun_pembulatan,'3' as urutan,e.nama_barang as nama_asset
                from inventory.transaksi_fkb_heading a 
                      left join inventory.transaksi_fkb_detail b on a.kode_pt=b.kode_pt and a.no_fkb=b.no_fkb
                      left join inventory.master_barang c on trim(b.kode_pt)=trim(c.kode_pt) and trim(b.kode_barcode)=trim(c.kode_barcode)
                      left join (select kode_pt,kode_blok,bulan_pembulatan,tahun_pembulatan from landclearing.master_blok  group by kode_pt,kode_blok,bulan_pembulatan,tahun_pembulatan) 
                              d on a.kode_pt = d.kode_pt and b.lokasi=d.kode_blok
                      left join inventory.master_barang_asset e on a.kode_pt=e.kode_pt and b.lokasi=e.kode_barcode
                where (a.tgl_fkb  > '".$data['periode_awal']."' and a.tgl_fkb <= '".$data['periode_akhir']."') and a.kode_pt='".$data['kode_pt']."'
                order by kode_barcode,tanggal,urutan ");
      return $sql->result();
    }
    
}
?>