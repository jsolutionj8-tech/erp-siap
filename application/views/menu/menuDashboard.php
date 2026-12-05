<li><a><i class="fa fa-file"></i> Reporting <span class="fa fa-chevron-down"></span></a>

     <ul class="nav child_menu">  
        <?php 
            $sql = $this->user->list_modul('1','dashboard');
            foreach ($sql as $row1) {
                if($hak_akses['dashboard'][trim($row1->inisial)] == 't'){ ?>
                    <li><a href="<?php echo site_url(trim($row1->controller));?>"> <?php echo $row1->nama;?> </a></li>
                <?php }
                
            }
        ?> 
    </ul>
</li>