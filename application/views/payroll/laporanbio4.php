<?php
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
ini_set('memory_limit', '-1');
require_once('lib/lib.php');
global $txt;
$print ="";
    ##PARAM VALIDATION

    $p = new PDF();
    // Insert a dynamic image from a URL

    //set header
    $txt = '<table width="100%" align=center>
                <tr>
            
                    <td align=center  size=25 border=0>People Profile</td>
                <tr>
            </table>  ';
    //set footer
    $txt2 = ""; 



    //biodata
    $html = "";

    foreach($allBio as $row) {
            $p->setType("pay_rpt4.1"); 
            $p->setFooter($txt2);   
            $p->setHeader($txt);
            $p->SetMargins(5,20,5,15);
            $p->AddPage('P');
            $p->setfont('times','',10);
            $p->text(0,"",0,'C');
            
        $kode_pt = trim($row->kode_pt);
        $no_npk  = trim($row->no_npk);

        if($row->status_gaji =='1'){
            $status = 'BULANAN';
        }else{
            $status='HARIAN';
        }

        $html = "<table width='100%'>
                 <tr>
                    <td colspan=4 border=1  bgcolor=#86decf valign=middle align=center size=9 >BIODATA</td>
                 </tr>
                 <tr>
                    <td valign=middle align=left border=1001 size=7 width=30>NPK </td>
                    <td valign=middle align=left border=1000 size=7 width=90>: ".$row->no_npk."</td>
                    <td valign=middle align=left border=1000 size=7 width=30>Status </td>
                    <td valign=middle align=left border=1100 size=7 >: ".$status."</td>
                 </tr>
                 <tr>
                    <td valign=middle align=left border=0001 size=7 >Nama</td>
                    <td valign=middle align=left border=0 size=7 >: ".$row->nama."</td>
                    <td valign=middle align=left border=0 size=7 >Pendidikan</td>
                    <td valign=middle align=left border=0100 size=7 >: ".$row->pendidikan."</td>
                 </tr>
                 <tr>
                    <td valign=middle align=left border=0001 size=7 >Jabatan/Gol</td>
                    <td valign=middle align=left border=0 size=7 >: ".$row->nama_jabatan." / ".$row->nama_golongan."</td>
                    <td valign=middle align=left border=0 size=7 >Tgl. Masuk</td>
                    <td valign=middle align=left border=0100 size=7 >: ".$this->tool_model->TanggalIndo($row->tgl_masuk)."</td>
                 </tr>
                 <tr>
                    <td valign=middle align=left border=0001 size=7 >Direktorat</td>
                    <td valign=middle align=left border=0 size=7 >: ".$row->nama_direktorat."</td>
                    <td valign=middle align=left border=0 size=7 >Tempat/Tgl lh</td>
                    <td valign=middle align=left border=0100 size=7 >: ".$row->tempat_lahir." / ".$this->tool_model->TanggalIndo($row->tgl_lahir)."</td>
                 </tr>
                 <tr>
                    <td valign=middle align=left border=0011 size=7 >Divisi</td>
                    <td valign=middle align=left border=0010 size=7 >: ".$row->nama_divisi."</td>
                    <td valign=middle align=left border=0010 size=7 >PT</td>
                    <td valign=middle align=left border=0110 size=7 >: ".$row->nama_pt."</td>
                 </tr>
                 <tr>
                    <td colspan=4 height=3></td>
                 </tr></table>";

        $html .= "<table width='100%'>
                    <tr>
                        <td colspan=4 border=1  bgcolor=#86decf valign=middle align=center size=9 >Penilaian Karya</td>
                        <td border=0101 rowspan=2>&nbsp;</td>                    
                        <td colspan=4 border=1  bgcolor=#86decf valign=middle align=center size=9 >Peringatan</td>
                        <td border=0101 rowspan=2>&nbsp;</td>
                        <td border=1  rowspan=2 bgcolor=#86decf valign=middle align=center size=9 width=50>Keterangan Type Riwayat Kerja</td></tr>
                    <tr>
                        <td  bgcolor=#86decf border=1>Tahun</td>
                        <td  bgcolor=#86decf border=1>Periode</td>
                        <td  bgcolor=#86decf border=1>Nilai</td>
                        <td  bgcolor=#86decf border=1>Kat</td>
                        <td  bgcolor=#86decf border=1>ST</td>
                        <td  bgcolor=#86decf border=1>SP1</td>
                        <td  bgcolor=#86decf border=1>SP2</td>
                        <td  bgcolor=#86decf border=1>SP3</td></tr>";

                     $i=0;    
                     $type=array('0 = Sbl Promosi',
                                 '2 = Mutasi',
                                 '4 = Promosi',
                                 '5 = Pengangkatan',
                                 '6 = Demosi',
                                 '7 = Mutasi & Promosi',
                                 '8 = Mutasi & Pengangkatan',
                                 '9 = Mutasi & Demosi');

                    $rowspan =count($type)-1;
                    foreach ($pk as $row2) {
                        $pk_kodePT = $row2->kode_pt;
                        $pk_noNPK  = $row2->no_npk;
                        $a = $kode_pt == $pk_kodePT;
                        $b = $no_npk == $pk_noNPK;
                        if($a && $b) {
                            $html.="<tr>
                                    <td border=1>".$row2->tahun." </td>
                                    <td border=1>".$row2->tgl_pk." </td>
                                    <td border=1>".$row2->nilai_pk." </td>
                                    <td border=1>".$row2->kategori." </td>
                                    <td border=0101 >&nbsp;</td>";    
                        } else {
                            $html.="";
                        }
                           
                        if($i=='0'){
                            foreach ($peringatan as $row3) {
                                 $peringatan_kodePT = $row3->kode_pt;
                                 $peringatan_noNPK  = $row3->no_npk;
                                 $a = $kode_pt == $peringatan_kodePT;
                                 $b = $no_npk == $peringatan_noNPK;

                                 if($a && $b) {
                                    $html.="<td border=1>".$row3->st." </td>
                                            <td border=1>".$row3->sp1." </td>
                                            <td border=1>".$row3->sp2." </td>
                                            <td border=1>".$row3->sp3." </td>
                                            <td border=0000 >&nbsp;</td>";
                                 } else {
                                    $html.="";
                                 } 
                            }
                        }else{
                            $html.="
                                    <td border=1>&nbsp;</td>
                                    <td border=1>&nbsp; </td>
                                    <td border=1>&nbsp; </td>
                                    <td border=1>&nbsp; </td>
                                    <td border=0000 >&nbsp;</td>"; 
                        }
                        $html .="<td border=1101>".$type[$i]."</td>";
                        $i++;
                    }

                    for ($j=$i; $j <=$rowspan ; $j++) { 
                        if($j==$rowspan){
                            $border='0111';
                        }else{
                            $border='0101';
                        }
                        $html .="<tr>
                                    <td colspan=10>&nbsp;</td>
                                    <td border=".$border.">".$type[$j]."</td>
                        </tr>";
                    }

                     // mutasi
                $html .= '<tr><td colspan=4 height=3></td></tr>        
                            <table width="100%">                           
                                <tr >
                                    <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 colspan=8>Riwayat Kerja</td>
                                </tr>
                                <tr >
                                    <td  border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Awal</td>
                                    <td  border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Akhir</td>
                                    <td  border=1 valign=middle align=center bgcolor="#86DECF" size=9>PT</td>
                                    <td  border=1 valign=middle align=center bgcolor="#86DECF" size=9>Direktorat</td>
                                    <td  border=1 valign=middle align=center bgcolor="#86DECF" size=9>Divisi</td>
                                    <td  border=1 valign=middle align=center bgcolor="#86DECF" size=9>Jabatan</td>
                                    <td  border=1 valign=middle align=center bgcolor="#86DECF" size=9>Golongan</td>
                                    <td  border=1 valign=middle align=center bgcolor="#86DECF" size=9>Type</td>
                                </tr>';
                                $merge=array_merge($mutasi,$mutasi2);
                                foreach ($merge as $row1) {
                                    $riwayat_kodePT = trim($row1->kode_pt_saat_ini);
                                    $riwayat_npk = trim($row1->npk);
                                    $a = $kode_pt==$riwayat_kodePT;
                                    $b = $no_npk==$riwayat_npk;
                                    
                                    if($a && $b) {
                                        $html .= '<tr>
                                                    <td width=10 border=1 size=7 align=center>'.$row1->tgl_awal.'</td>
                                                    <td width=10 border=1 size=7 align=center>'.$row1->tgl_akhir.'</td>
                                                    <td width=10 border=1 size=7 align=center>'.$row1->kode_pt_saat_ini.'</td>
                                                    <td border=1 size=7 align=center>'.$row1->nama_direktorat.'</td>
                                                    <td border=1 size=7 align=center>'.$row1->nama_divisi.'</td>
                                                    <td border=1 size=7 align=center>'.$row1->nama_jabatan.'</td>
                                                    <td border=1 size=7 align=center>'.$row1->nama_golongan.'</td>
                                                    <td border=1 size=7 align=center>'.$row1->type.'</td>
                                                 </tr>';
                                    } else {
                                        $html .= '';
                                    }
                                     
                                    $i++; 
                                }
                //training
                $html .= '<tr><td colspan=4 height=3></td></tr><table width="100%">                           
                    <tr repeat>
                        <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>No.</td>
                        <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=50>Nama Training</td>
                        <td colspan=2 border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=30>Periode Training</td>
                        <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>Hari</td>
                        <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=10>Tempat</td>
                        <td border=1 valign=middle align=center bgcolor="#86DECF" size=9 width=20>Status</td>
                    </tr>';
                $j=0;
                foreach ($training as $row1) {
                        $status = "";
                        $training_kodePT = trim($row1->kode_pt);
                        $training_npk = trim($row1->no_npk);
                        if (trim($row1->nilai) == 'L') {
                            $status = "LULUS";
                        }else{
                            $status = "TIDAK LULUS";
                        }
                        $a = $kode_pt==$training_kodePT;
                        $b = $no_npk==$training_npk;

                        if($a && $b) {
                            $j++;
                            $html .="<tr>
                                    <td border=1 size=7 align=right>".$j."</td>
                                    <td border=1 size=7 align=left>".$row1->nama_training."</td>
                                    <td border=1 size=7 align=center width=10>".$row1->tgl_awal."</td>
                                    <td border=1 size=7 align=center width=10>".$row1->tgl_akhir."</td>
                                    <td border=1 size=7 align=center>".calculate_day($row1->tgl_awal,$row1->tgl_akhir)."</td>
                                    <td border=1 size=7 align=center width=30>".$row1->tempat_sertifikasi."</td>
                                    <td border=1 size=7 align=center>".$status."</td>
                                </tr>";
                        } else {
                            $html .="";
                        }                  
                }   
                $p->htmltable($html); 
    }


    

$date =  date('d-m-Y');
if($print == 'print'){
    $p->output('Laporan Biodata'.$date.'.pdf','D');
}else{
    $p->output('Laporan Biodata'.$date.'.pdf','I');
}
?>