<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();

$data['site_id'] = $kode_pt;
$data['site'] = $kode_pt;
$site_name = $this->accounting_model->model_list_accounting_pt_name($data);
$site_fullname = $this->accounting_model->getSiteFullName($data['site']);
$txt = '<table width="100%" align=center>
            <tr>
                <td align=center  size=24 border=0>Formulir Pengajuan User</td>
            <tr>
            <tr>
                <td  size=9 style=bold>'.$site_name[0]->nama_pt.'&nbsp;-&nbsp;'.$site_fullname['nama_pt'].'</td>
            </tr>    
        </table>
        <table>
            <tr>
                <td size=8>No Register </td>
                <td size=8>: '.$noreg.'</td>
                <td></td>
            </tr>
            <tr>
                <td size=8>Tanggal </td>
                <td size=8 colspan=2>: '.$tgl_register.'</td>
            </tr>
            <tr>
				<td size=8>Pemohon </td>
				<td size=8 colspan=2>: '.$pemohon.' => '.$nama_pemohon.'</td>
           </tr>
			<tr>
				<td size=8>Atasan</td>
				<td size=8>: '.$atasan.' => '.$nama_atasan.'</td>
			</tr>
        </table>

      ';

        $approved1='';
        $approved2='';

        if(trim($id_approval1) != '' ){
            $this->tool_model->create_approved($id_approval1,'Tgl:'.$tgl_approval1);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved1 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
        }
        if(trim($id_approval2) !=''){
            $this->tool_model->create_approved($id_approval2,$tgl_approval2);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved2 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
        }
$txt2 ='
       <table width="100%" border=1>
        <tr>
            <td border=1 align=center style=bold>Disetujui</td>
            <td border=1 align=center style=bold>Dibuat</td>
        </tr>

        <tr>
            <td border=1 height=15 align=center style=bold>'.$approved1.'</td>
            <td border=1 align=center style=bold>'.$approved2.'</td>
         
        </tr>
        <tr>
            <td border=1101 align=center style=bold>'.$nama1.'</td>
            <td border=1101 align=center style=bold>'.$nama2.'</td>
         
        </tr>
        <tr>
            <td border=0111 align=center style=bold>'.$bagian_1.'</td>
            <td border=0111 align=center style=bold>'.$bagian_2.'</td>
         
        </tr>
    </table>';
$p->setHeader($txt);
$p->setFooter($txt2);   
$p->SetMargins(5,12,5,52);
$p->AddPage('p');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('stp_1');
$html = '
        <table width="100%"  border=1>                           
            <tr repeat >
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=10>No</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Nama Modul</td>
            </tr>
            
        ';
$arr=array();
$i=1;
foreach ($hak_akses_modul as $row) {
    if(!in_array(trim($row->nama_modul), $arr)){
        $first_nama = trim($row->nama_modul);
        $html .= '  <tr  >
                        <td  border=1 valign=middle align=right size=8 style=bold width=10>'.$i.'</td>
                        <td  border=1 valign=middle align=left size=8 style=bold >'.strtoupper($row->nama_modul).'</td>
                    </tr>
                    ';
        foreach ($hak_akses_modul as $row2) {
            $second_nama = trim($row2->nama_modul);
            if($first_nama == $second_nama){
                if($row2->jenis_modul == '1'){
                    $jenis = "SETUP";
                }elseif($row2->jenis_modul == '2'){
                    $jenis = "TRANSAKSI";
                }elseif($row2->jenis_modul == '3'){
                    $jenis = "REPORTING";
                }elseif($row2->jenis_modul == '4'){
                    $jenis = "UTILITY";
                }
                $html .= '  <tr>
                                <td  border=1 valign=middle align=right size=7  width=10></td>
                                <td  border=1 valign=middle align=left size=7  >['.$jenis.'] '.strtoupper($row2->nama_sub).'</td>
                            </tr>
                            ';
            }
        }            
        $i++;
        
    }
    array_push($arr, trim($row->nama_modul));
}
$i=1;


$html .= '  <table border=0>
            <tr>
                <td height=15></td>
            </tr>
            </table>
        <table width="100%"  border=1>                           
            <tr repeat >
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=10>No</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 >Nama PT</td>
            </tr>
            
        ';
$j=1;
foreach ($hak_akses_pt as $row3) {
    $html .= '  <tr  >
                        <td  border=1 valign=middle align=right size=8  width=10>'.$j.'</td>
                        <td  border=1 valign=middle align=left size=8  >'.$row3->pt_akses.' -> '.strtoupper($row3->nama_pt).'</td>
                    </tr>
                    ';
    $j++;
}

$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan PP'.$date.'.pdf','D');
}else{
$p->output('Laporan PP'.$date.'.pdf','I');
}
?>