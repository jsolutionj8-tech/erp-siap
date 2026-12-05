<?php

if ($this->session->userdata('logged_in','npk')){
    $query = $this->user->sessHak($this->session->userdata['logged_in']['iduser']);
    foreach ($query as $row) {

        $is_admin             =  $row['is_admin'];     
        $is_pay_aktivitas     =  $row['is_aktivitas'];
        $is_pay_bulanan       =  $row['is_bulanan'];
        $this->session->set_userdata('is_admin',$row['is_admin']);
        
        $sql = $this->user->list_modul();
        foreach ($sql as $row2) {
            $hak_akses[trim($row2->nama_modul)][trim($row2->inisial)] = $row[trim($row2->inisial)];           
        }
 

  
    }    
}else{
    redirect(site_url("siap"));
}
    


?>