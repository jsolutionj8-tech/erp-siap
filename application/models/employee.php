<?php

Class Employee extends CI_Model {


  // Read data from database to show data in admin page
  public function read_employee_information() {

    $this->db->select('no_npk, nama, kode_dept');
    $this->db->from('payroll.master_biodata');
    $query = $this->db->get();

    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function read_employee_information_byid($id) {

    $condition = "no_npk = trim('".$id."')";
    $this->db->select('no_npk, nama, kode_dept');
    $this->db->from('payroll.master_biodata');
    $this->db->where($condition);
    $this->db->limit(1);
    $query = $this->db->get();

    if ($query->num_rows() == 1) {
      return $query->result();
    } else {
      return false;
    }
  }

}

?>