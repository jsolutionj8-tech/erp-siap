<?php

Class Menu extends CI_Model {

	public function sideMenu($parent) {

		$query = $this->db->query("select * from menu where parent='".$parent."' order by orders");
		foreach ($query->result() as $row)
		{
			$id = $row->id;	
			?>
        	<li>
                <a href="#"> <?php echo $row->nama;?><span class="fa arrow"></span></a>
                <ul class="nav nav-second-level">
        	<?php
        		$query2 = $this->db->query("select * from menu where parent='".$id."' order by orders");    
        		foreach ($query2->result() as $row2)
				{    		
        	?>	
        		
			         <li>
                        <a href="<?php echo site_url('siap/page').'/'.$parent.'/'.$row2->id; ?>"><?php echo $row2->nama;?></a>
                    </li>
			    
			    <?php
			    }
			    ?>	
			    </ul>		    
        	</li>
        	<?php   		
		}
	}

	public function headMenu(){
		$query = $this->db->query("select * from menu where parent='0' order by orders");
		foreach ($query->result() as $row)
		{
			?>
			<li >
                 <a  href="<?php echo site_url('siap/page/')."/".$row->id;?>"><?php echo $row->nama;?></a>
            </li>
			<?php
		}
		 
	}
}
?>