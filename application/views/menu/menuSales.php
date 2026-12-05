  <li><a><i class="fa fa-home"></i> Setup <span class="fa fa-chevron-down"></span></a>

     <ul class="nav child_menu">
    	 <?php 
            $sql = $this->user->list_modul('1','sales');
            foreach ($sql as $row1) {
                if($hak_akses['sales'][trim($row1->inisial)] == 't'){ ?>
                    <li><a href="<?php echo site_url(trim($row1->controller));?>"> <?php echo $row1->nama;?> </a></li>
                <?php }
                
            }
        ?>  
    </ul>
</li>


  <li><a><i class="fa fa-list-alt"></i> Transaksi<span class="fa fa-chevron-down"></span></a>

     <ul class="nav child_menu">
    	 <?php 
            $sql = $this->user->list_modul('2','sales');
            foreach ($sql as $row1) {
                if($hak_akses['sales'][trim($row1->inisial)] == 't'){ ?>
                    <li><a href="<?php echo site_url(trim($row1->controller));?>"> <?php echo $row1->nama;?> </a></li>
                <?php }
                
            }
        ?>  
    </ul>
</li>
  <li><a><i class="fa fa-file"></i> Reporting <span class="fa fa-chevron-down"></span></a>

     <ul class="nav child_menu">
        <?php 
            $sql = $this->user->list_modul('3','sales');
            foreach ($sql as $row1) {
                if($hak_akses['sales'][trim($row1->inisial)] == 't'){ ?>
                    <li><a href="<?php echo site_url(trim($row1->controller));?>"> <?php echo $row1->nama;?> </a></li>
                <?php }
                
            }
        ?>  
    </ul>
</li>
<!--   <li><a><i class="fa fa-plug"></i> Utility <span class="fa fa-chevron-down"></span></a>

     <ul class="nav child_menu"> 
        <?php if ($is_admin == "t" || $is_sal_backup =="t" ) {?>
        <li><a href="<?php echo site_url('sales/backup');?>">Backup Data</a></li>
        <?php } ?>
        <?php if ($is_admin == "t" || $is_sal_restore =="t" ) {?>
        <li><a href="<?php echo site_url('sales/restore');?>">Restore Data</a></li>
        <?php } ?>
    </ul>
</li>



 -->