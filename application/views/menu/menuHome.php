

  <li><a><i class="fa fa-home"></i> Setup <span class="fa fa-chevron-down"></span></a>

     <ul class="nav child_menu">
      <?php if ($is_admin =='t') { ?>
        <li><a href="<?php echo site_url('setup/register_user');?>">Daftarkan Pengguna</a></li>
        <li><a href="<?php echo site_url('setup/detail_user');?>">Informasi Pengguna</a></li>
        <li><a href="<?php echo site_url('setup/session_login');?>">Buka Session Login</a></li>
        <li><a href="<?php echo site_url('setup/setup_lokasi');?>">Setup Lokasi</a></li>
        <li><a href="<?php echo site_url('setup/import_db');?>">Import form Access</a></li>
        <li><a href="<?php echo site_url('setup/setup_modul');?>">Setup Modul Aplikasi</a></li>
        <li><a href="<?php echo site_url('setup/buka_transaksi');?>">Buka Transaksi</a></li>
        <li><a href="<?php echo site_url('setup/setup_cctv');?>">Setup CCTV</a></li>
        <li><a href="<?php echo site_url('setup/setup_perusahaan');?>">Setup Perusahaan</a></li>
        <?php }else{ ?>
          <li>
              <a href="<?php echo site_url('setup/detail_info_personal')."/".$this->session->userdata['logged_in']['iduser'];?>">Informasi Pengguna</a>

          </li>
        <?php }?>
        <?php 
            $sql = $this->user->list_modul('1','home');
            foreach ($sql as $row1) {
                if($hak_akses['home'][trim($row1->inisial)] == 't'){ ?>
                    <li><a href="<?php echo site_url(trim($row1->controller));?>"> <?php echo $row1->nama;?> </a></li>
                <?php }
                
            }
        ?>
    </ul>
</li>



 <li><a><i class="fa fa-book"></i> Manajemen Dokumen <span class="fa fa-chevron-down"></span></a>
     <ul class="nav child_menu">
        <li><a href="<?php echo site_url('setup/approval');?>">Persetujuan Dokumen</a></li>
        <li><a href="<?php echo site_url('setup/search_document');?>">Pencarian Dokumen</a></li>
       </ul> 
</li>
