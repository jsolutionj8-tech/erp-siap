<?php ini_set("session.auto_start", 0); 
//ini_set('memory_limit', '-1'); 
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
$date =  date('H:i');
global $txt;
$txt = '<table width="100%" align=center>
                    <tr>
                        <td align=center  size=24 border=0 colspan=11><h2>Reporting Perubahan Status</h2></td>
                    <tr>
        </table>';
    $this->load->library('fpdf');    
    $print ="";
    ##PARAM VALIDATION
    $p = new PDF();
    $is_images = '';
    $p->setHeader($txt);
    $p->setFooter('');   
    $p->SetMargins(5,12,5,20);
    $p->AddPage('L','');
    $p->setfont('times','',10);
    $p->text(2,"",2,'C');
    $p->setType('rpt_stat1.1');

    $html = '<table width="100%"  border=1>                           
                <tr repeat>
                   	<td border=1 valign=middle align=center bgcolor="#86decf" width=2 size=9>No</td>
					<td border=1 valign=middle align=center bgcolor="#86decf" width=32 size=9>Noreg</td>
					<td border=1 valign=middle align=center bgcolor="#86decf" width=5 size=9>Tgl</td>
					<td border=1 valign=middle align=center bgcolor="#86decf" width=20 size=9>Modul</td>
					<td border=1 valign=middle align=center bgcolor="#86decf" width=90 size=9>Keterangan</td>
					<td border=1 valign=middle align=center bgcolor="#86decf" width=5 size=9>Status</td>
                </tr> ';
    $arr0 = array();

foreach ($first_level as $row0) {
    if (!in_array($row0->kode_pt, $arr0)) {
        
        $i=1;
        $arr = array();
        $html .= '<tr >
                    <td  border=1 valign=middle align=left  size=8 colspan=6 style=bold>KEBUN :'.$row0->nama_pt.'</td>
                </tr>';
        $total = 0;
        foreach ($first_level as $row){
            if (!in_array($row->noreg, $arr)) {
      
                if ($row->kode_pt == $row->kode_pt) {
					if($row->status =='1'){
						  $status ='Open';
					  }
					  elseif($row->status =='2')
					  { $status ='Cancel'; }
					  elseif($row->status =='3')
					  { $status ='Hold'; }
                    $html .= '<tr>
								<td width=2 align="center" bgcolor="#cccccc">'.$i.'</td>
								<td bgcolor="#cccccc">'.$row->noreg.'</td>
								<td bgcolor="#cccccc">'.$row->tanggal.'</td>
								<td bgcolor="#cccccc">'.$row->modulnya.'</td>
								<td bgcolor="#cccccc">'.$row->keterangan.'</td>
								<td bgcolor="#cccccc">'.$status.'</td>
							  </tr>';
                    $i++;
                    array_push($arr, $row0->noreg);
                    $j=1;
                    
                }
				$no=1;
                    foreach ($second_level as $value) {
                         if ($value->noreg == $row->noreg) {
						
                       $html .= '<tr>
					   		<td border=0011>&nbsp;</td>
                            <td border=0110 align="right">'.$no.'.</td>
                            <td border=1 colspan="100">'.$value->no_trx.'</td>
                        </tr>';
						$no++;
                    }
					
                }
            }
        }
        array_push($arr0, $row0->kode_pt);
    }
}
  $html .= '</table>';

    $p->htmltable($html);
    //ob_end_clean();
    if($print == 'print'){
        $p->output('Reporing Perubahan Status'.$date.'.pdf','D');
    }else{
        $p->output('Reporing Perubahan Status'.$date.'.pdf','I');
    }  

?>