
  <?php 
// print_r($hak_akses);
// die();
  ?>
  <li><a><i class="fa fa-home"></i> Setup <span class="fa fa-chevron-down"></span></a>

     <ul class="nav child_menu">
        <?php 
            $sql = $this->user->list_modul('1','payroll');
            foreach ($sql as $row1) {
                if($hak_akses['payroll'][trim($row1->inisial)] == 't' && trim($row1->inisial) != 'is_pay_set22' && trim($row1->inisial) != 'is_pay_set23' && trim($row1->inisial) != 'is_pay_set21' && trim($row1->inisial) != 'is_pay_set13' && trim($row1->inisial) != 'is_pay_set14'  ){ ?>
                    <li><a href="<?php echo site_url(trim($row1->controller));?>"> <?php echo $row1->nama;?> </a></li>
                <?php }
                
            }
        ?>  
    </ul>
</li>



  <li><a><i class="fa fa-list-alt"></i> Transaksi <span class="fa fa-chevron-down"></span></a>

     <ul class="nav child_menu">
        <?php 
            $sql = $this->user->list_modul('2','payroll');
            foreach ($sql as $row1) {
                if($hak_akses['payroll'][trim($row1->inisial)] == 't' && trim($row1->inisial) != 'is_pay_trans17'){ ?>
                    <li><a href="<?php echo site_url(trim($row1->controller));?>"> <?php echo $row1->nama;?> </a></li>
                <?php }
                
            }
        ?>  
    </ul>
</li>


  <li><a><i class="fa fa-file"></i> Reporting <span class="fa fa-chevron-down"></span></a>

     <ul class="nav child_menu">
       <?php 
            $sql = $this->user->list_modul('3','payroll');
            foreach ($sql as $row1) {
                if($hak_akses['payroll'][trim($row1->inisial)] == 't' && trim($row1->inisial) != 'is_pay_rpt14'){ ?>
                    <li><a href="<?php echo site_url(trim($row1->controller));?>"> <?php echo $row1->nama;?> </a></li>
                <?php }
                
            }
        ?>  
    </ul>
</li>

<!--   <li><a><i class="fa fa-plug"></i> Utility <span class="fa fa-chevron-down"></span></a>

     <ul class="nav child_menu">      
       <?php 
            $sql = $this->user->list_modul('4','payroll');
            foreach ($sql as $row1) {
                if($hak_akses['payroll'][trim($row1->inisial)] == 't'){ ?>
                    <li><a href="<?php echo site_url(trim($row1->controller));?>"> <?php echo $row1->nama;?> </a></li>
                <?php }
                
            }
        ?>  
    </ul>
</li> -->


