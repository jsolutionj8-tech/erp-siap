<?php

Class Procurement extends CI_Model {


  public function transaksi_SKBHeaderJSON($kode_pt){
    $query = $this->db->query("select no_fkb,date(tgl_fkb) as tgl_fkb,keterangan from procurement.transaksi_fkb_heading where kode_pt = '".$kode_pt."' order by no_fkb");
    $json = array();
    foreach ($query->result() as $row) {
      $json[] = array("no_fkb"=>$row->no_fkb,
        "tgl_fkb"=>$row->tgl_fkb,
        "keterangan"=>$row->keterangan);
    }

    $data = array('data'=>$json);
    print json_encode($data);
  }

  public function transaksi_SKBDetailJSON($kode_pt,$no_fkb){
    $query = $this->db->query("select kode_barcode, nama_barang, satuan from procurement.transaksi_fkb_detail where kode_pt = '".$kode_pt."' and no_fkb = '".$no_fkb."' group by kode_barcode,nama_barang,satuan,no_fkb order by no_fkb ");
    $json = array();
    foreach ($query->result() as $row) {
      $json[] = array("kode_barcode"=>$row->kode_barcode,
        "nama_barang"=>$row->nama_barang,
        "satuan"=>$row->satuan);
    }

    $data = array('data'=>$json);
    print json_encode($data);
  }
}

?>