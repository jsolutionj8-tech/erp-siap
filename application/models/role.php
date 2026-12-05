<?php

Class Role extends CI_Model {


  // Read data from database to show data in admin page
  public function read_role_information() {

    $condition = "parent_id IS NULL order by id";
    $this->db->select('id,TRIM(role_name) as role_name,parent_id');
    $this->db->from('role_type');
    $this->db->where($condition);
    $query = $this->db->get();

    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  // public function read_akses_information() {

  //   $condition = "parent_id IS NOT NULL order by id";
  //   $this->db->select('id,TRIM(role_name) as role_name,parent_id');
  //   $this->db->from('role_type');
  //   $this->db->where($condition);
  //   $query = $this->db->get();

  //   if ($query->num_rows() > 0) {
  //     return $query->result();
  //   } else {
  //     return false;
  //   }
  // }

  public function read_role_child_information($parent_id) {

    $condition = "parent_id =" . "'" . $parent_id . "' order by id "; 
    $this->db->select('*');
    $this->db->from('role_type');
    $this->db->where($condition);
    $query = $this->db->query("select * from role_type where parent_id ='". $parent_id ."' order by id");

    print_r($parent_id);
    if ($query->num_rows() > 0) {
      return $query->result();

    } else {
      return false;
    }
  }

   public function read_akses_information($id) {
    $condition = "user_id =".$id;
    $this->db->select('*');
    $this->db->from('hak_akses');
    $this->db->where($condition);
    $this->db->limit(1);
    $query = $this->db->get();

    if ($query->num_rows() == 1) {
      return $query->result_array();
    } else {
      return false;
    }
  }

  public function read_akses_pt($id){
      $query = $this->db->query("select kode_pt from hak_akses_pt where user_id='".$id."'");
      if ($query->num_rows() >= 1) {
         return $query->result();
      } else {
         return false;
      }
  }

}

?>