  <li><a><i class="fa fa-home"></i> Setup <span class="fa fa-chevron-down"></span></a>

     <ul class="nav child_menu">
        <?php 
            $sql = $this->user->list_modul('1','inventory');
            foreach ($sql as $row1) {
                if($hak_akses['inventory'][trim($row1->inisial)] == 't'){ ?>
                    <li><a href="<?php echo site_url(trim($row1->controller));?>"> <?php echo $row1->nama;?> </a></li>
                <?php }
                
            }
        ?> 
    </ul>
</li>
  <li><a><i class="fa fa-list-alt"></i> Transaksi <span class="fa fa-chevron-down"></span></a>

     <ul class="nav child_menu">
        <?php 
            $sql = $this->user->list_modul('2','inventory');
            foreach ($sql as $row1) {
                if($hak_akses['inventory'][trim($row1->inisial)] == 't'){ ?>
                    <li><a href="<?php echo site_url(trim($row1->controller));?>"> <?php echo $row1->nama;?> </a></li>
                <?php }
                
            }
        ?> 
        
    </ul>
</li>
  <li><a><i class="fa fa-file"></i> Reporting <span class="fa fa-chevron-down"></span></a>

     <ul class="nav child_menu">
        <?php 
            $sql = $this->user->list_modul('3','inventory');
            foreach ($sql as $row1) {
                if($hak_akses['inventory'][trim($row1->inisial)] == 't'){ ?>
                    <li><a href="<?php echo site_url(trim($row1->controller));?>"> <?php echo $row1->nama;?> </a></li>
                <?php }
                
            }
        ?> 
    </ul>
</li>

  <li><a><i class="fa fa-plug"></i> Utility <span class="fa fa-chevron-down"></span></a>

     <ul class="nav child_menu"> 
        <?php 
            $sql = $this->user->list_modul('4','inventory');
            foreach ($sql as $row1) {
                if($hak_akses['inventory'][trim($row1->inisial)] == 't'){ ?>
                    <li><a href="<?php echo site_url(trim($row1->controller));?>"> <?php echo $row1->nama;?> </a></li>
                <?php }
                
            }
        ?> 
    </ul>
</li>
