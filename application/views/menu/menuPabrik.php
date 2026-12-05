

  <li><a><i class="fa fa-home"></i> Setup <span class="fa fa-chevron-down"></span></a>

     <ul class="nav child_menu">
      <?php 
            $sql = $this->user->list_modul('1','pabrik');
            foreach ($sql as $row1) {
                if($hak_akses['pabrik'][trim($row1->inisial)] == 't'){ ?>
                    <li><a href="<?php echo site_url(trim($row1->controller));?>"> <?php echo $row1->nama;?> </a></li>
                <?php }
                
            }
        ?> 
    </ul>
</li>
  <li><a><i class="fa fa-list-alt"></i> Transaksi <span class="fa fa-chevron-down"></span></a>

     <ul class="nav child_menu">
        <?php 
            $sql = $this->user->list_modul('2','pabrik');
            foreach ($sql as $row1) {
                if($hak_akses['pabrik'][trim($row1->inisial)] == 't'){ ?>
                    <li><a href="<?php echo site_url(trim($row1->controller));?>"> <?php echo $row1->nama;?> </a></li>
                <?php }
                
            }
        ?> 
    </ul>
</li>


  <li><a><i class="fa fa-file"></i> Reporting <span class="fa fa-chevron-down"></span></a>

     <ul class="nav child_menu">   
        <?php 
            $sql = $this->user->list_modul('3','pabrik');
            foreach ($sql as $row1) {
                if($hak_akses['pabrik'][trim($row1->inisial)] == 't'){ ?>
                    <li><a href="<?php echo site_url(trim($row1->controller));?>"> <?php echo $row1->nama;?> </a></li>
                <?php }
                
            }
        ?> 
    </ul>
</li>

<!-- 
<li>
    <a href="#">Utility <span class="fa arrow"></span></a>
    <ul class="nav nav-second-level">
        <li><a href="<?php echo site_url('#');?>">Perubahan NO. Asset</a></li>
    </ul>
</li> -->
