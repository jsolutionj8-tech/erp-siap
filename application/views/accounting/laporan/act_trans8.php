<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();

$data['site_id'] = $firstlevel[0]->kode_pt;
$data['site'] = $firstlevel[0]->kode_pt;
$site_name = $this->accounting_model->model_list_accounting_pt_name($data);
$site_fullname = $this->accounting_model->getSiteFullName($data['site']);

$datax['site_id'] = $firstlevel[0]->kode_pt_penerima;
$datax['site'] = $firstlevel[0]->kode_pt_penerima;
$site_name2 = $this->accounting_model->model_list_accounting_pt_name($datax);
$site_fullname2 = $this->accounting_model->getSiteFullName($datax['site']);
$txt = '<table width="100%" align=center>
            <tr>
                <td align=center  size=24 border=0>Transfer Dana</td>
            <tr>
            <tr>
                <td  size=14 style=bold>'.$site_name[0]->nama_pt.'&nbsp;-&nbsp;'.$site_fullname['nama_pt'].'</td>
            </tr>    
        </table>
        <table>
            <tr>
                <td size=14>No Transaksi</td>
                <td size=14>: '.$firstlevel[0]->no_transaksi.'</td>
                <td></td>
            </tr>
            <tr>
                <td size=14>Tgl. jurnal </td>
                <td size=14 colspan=2>: '.$firstlevel[0]->tgl_transaksi.'</td>
            </tr>
            <tr>
                <td size=14>Transfer dana ke</td>
                <td size=14 colspan=2>: '.$site_name2[0]->nama_pt.'&nbsp;-&nbsp;'.$site_fullname2['nama_pt'].'</td>
            </tr>
            <tr>
                <td size=14>Keterangan</td>
                <td size=14 colspan=2>: '.$firstlevel[0]->keterangan_pengeluaran.'</td>
            </tr>
            <tr>
                <td size=14>No. Jurnal Pengeluaran</td>
                <td size=14 colspan=2>: '.$firstlevel[0]->no_jurnal_pengeluaran.'</td>
            </tr>
            <tr>
                <td size=14>No. Jurnal Penerimaan</td>
                <td size=14 colspan=2>: '.$firstlevel[0]->no_jurnal_penerimaan.'</td>
            </tr>
            <tr>
                <td size=14>Jumlah</td>
                <td size=14 colspan=2>: Rp. '.number_format($firstlevel[0]->total,'2',',','.').'</td>
            </tr>
            <tr>
                <td size=14>Terbilang</td>
                <td size=14 colspan=2 >: '.$this->tool_model->to_text($firstlevel[0]->total).' rupiah </td>
            </tr>

        </table>';
        
        $approved1='';
        $approved2='';
        $approved3='';
        $approved4='';
        $approved5='';
        if(trim($firstlevel[0]->id_approval1) != '' ){
            $this->tool_model->create_approved($firstlevel[0]->id_approval1,'Tgl:'.$firstlevel[0]->tgl_approval1);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved1 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
        }
        if(trim($firstlevel[0]->id_approval2) !=''){
            $this->tool_model->create_approved($firstlevel[0]->id_approval2,$firstlevel[0]->tgl_approval2);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved2 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
        }
        if(trim($firstlevel[0]->id_approval3) !=''){
            $this->tool_model->create_approved($firstlevel[0]->id_approval3,'Tgl:'.$firstlevel[0]->tgl_approval3);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved3 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
        }
        if(trim($firstlevel[0]->id_approval4) !=''){
            $this->tool_model->create_approved($firstlevel[0]->id_approval4,'Tgl:'.$firstlevel[0]->tgl_approval4);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved4 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
        }
$txt2 ='
       <table width="100%" border=1>
        <tr>
            <td border=1 align=center colspan=3 style=bold>Disetujui</td>
            <td border=1 align=center style=bold>Dibuat</td>
        </tr>

        <tr>
            <td border=1 height=20 align=center style=bold>'.$approved1.'</td>
            <td border=1 align=center style=bold>'.$approved2.'</td>
            <td border=1 align=center style=bold>'.$approved3.'</td>
            <td border=1 align=center style=bold>'.$approved4.'</td>

        </tr>
        <tr>
            <td border=1101 align=center style=bold>'.$firstlevel[0]->nama1.'</td>
            <td border=1101 align=center style=bold>'.$firstlevel[0]->nama2.'</td>
            <td border=1101 align=center style=bold>'.$firstlevel[0]->nama3.'</td>
            <td border=1101 align=center style=bold>'.$firstlevel[0]->nama4.'</td>

        </tr>
        <tr>
            <td border=0111 align=center style=bold>'.$firstlevel[0]->jabatan1.'</td>
            <td border=0111 align=center style=bold>'.$firstlevel[0]->jabatan2.'</td>
            <td border=0111 align=center style=bold>'.$firstlevel[0]->jabatan3.'</td>
            <td border=0111 align=center style=bold>'.$firstlevel[0]->jabatan4.'</td>

        </tr>
    </table>';
$p->setHeader($txt);
$p->setFooter($txt2);   
$p->SetMargins(5,12,5,50);
$p->AddPage('L');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('act_trans3');

$totalDebit=0;
$totalKredit=0;
$i=1;


$p->htmltable($html);
// end section transfer dana

// jurnal pengeluaran
$dataxx['site_id'] = $firstlevel[0]->kode_pt;
$dataxx['site'] = $firstlevel[0]->kode_pt;
$site_name = $this->accounting_model->model_list_accounting_pt_name($dataxx);
$site_fullname = $this->accounting_model->getSiteFullName($dataxx['site']);
$txt = '<table width="100%" align=center>
            <tr>
                <td align=center  size=24 border=0>Jurnal Memorial</td>
            <tr>
            <tr>
                <td  size=14 style=bold>'.$site_name[0]->nama_pt.'&nbsp;-&nbsp;'.$site_fullname['nama_pt'].'</td>
            </tr>    
        </table>
        <table>
            <tr>
                <td size=14>No Jurnal</td>
                <td size=14>: '.$firstlevel[0]->no_jurnal_pengeluaran.'</td>
                <td></td>
            </tr>
            <tr>
                <td size=14>Tgl. jurnal </td>
                <td size=14 colspan=2>: '.$firstlevel[0]->tgl_transaksi.'</td>
            </tr>
            <tr>
                <td size=14>No. Referensi </td>
                <td size=14 colspan=2>: '.$firstlevel[0]->no_transaksi.'</td>
            </tr>
            <tr>
                <td size=14>Keterangan</td>
                <td size=14 colspan=2>: '.$firstlevel[0]->keterangan_pengeluaran.'</td>
            </tr>
        </table>

      ';
        $approved1='';
        $approved2='';
        $approved3='';
        $approved4='';
        $approved5='';
        if(trim($firstlevel[0]->id_approval1) != '' ){
            $this->tool_model->create_approved($firstlevel[0]->id_approval1,'Tgl:'.$firstlevel[0]->tgl_approval1);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved1 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
        }
        if(trim($firstlevel[0]->id_approval2) !=''){
            $this->tool_model->create_approved($firstlevel[0]->id_approval2,$firstlevel[0]->tgl_approval2);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved2 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
        }
        if(trim($firstlevel[0]->id_approval3) !=''){
            $this->tool_model->create_approved($firstlevel[0]->id_approval3,'Tgl:'.$firstlevel[0]->tgl_approval3);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved3 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
        }
        if(trim($firstlevel[0]->id_approval4) !=''){
            $this->tool_model->create_approved($firstlevel[0]->id_approval4,'Tgl:'.$firstlevel[0]->tgl_approval4);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved4 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
        }
$txt2 ='
       <table width="100%" border=1>
        <tr>
            <td border=1 align=center colspan=3 style=bold>Disetujui</td>
            <td border=1 align=center style=bold>Dibuat</td>
        </tr>

        <tr>
            <td border=1 height=15 align=center style=bold>'.$approved1.'</td>
            <td border=1 align=center style=bold>'.$approved2.'</td>
            <td border=1 align=center style=bold>'.$approved3.'</td>
            <td border=1 align=center style=bold>'.$approved4.'</td>

        </tr>
        <tr>
            <td border=1101 align=center style=bold>'.$firstlevel[0]->nama1.'</td>
            <td border=1101 align=center style=bold>'.$firstlevel[0]->nama2.'</td>
            <td border=1101 align=center style=bold>'.$firstlevel[0]->nama3.'</td>
            <td border=1101 align=center style=bold>'.$firstlevel[0]->nama4.'</td>

        </tr>
        <tr>
            <td border=0111 align=center style=bold>'.$firstlevel[0]->jabatan1.'</td>
            <td border=0111 align=center style=bold>'.$firstlevel[0]->jabatan2.'</td>
            <td border=0111 align=center style=bold>'.$firstlevel[0]->jabatan3.'</td>
            <td border=0111 align=center style=bold>'.$firstlevel[0]->jabatan4.'</td>

        </tr>
    </table>';
$p->setHeader($txt);
$p->setFooter($txt2);   
$p->SetMargins(5,12,5,50);
$p->AddPage('L');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('act_trans3');
$html = '
        <table width="100%"  border=1>                           
            <tr repeat >
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=13 width=10>No</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=13 >Lokasi</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=13 >Account</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=13 >Aktivitas</td>
                <td  border=1 valign=middle align=center     bgcolor="#86decf" size=13 width=70>Keterangan</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=13 width=30>Debet</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=13 width=30>Kredit</td>
            </tr>
            
        </table>';

        $html .= '<tr  >
                <td  border=1 valign=middle align=right  size=12 width=10>'.$i.'</td>
                <td  border=1 valign=middle align=center  size=12 >-</td>
                <td  border=1 valign=middle align=center  size=12 >'.$firstlevel[0]->kode_perkiraan_pengeluaran_a.'</td>
                <td  border=1 valign=middle align=center  size=12 >'.$firstlevel[0]->kode_aktivitas_pengeluaran_a.'</td>
                <td  border=1011 valign=middle align=left size=12 >'.$firstlevel[0]->nama_perkiraan_pengeluaran_a.'</td>
  
                <td  border=1 valign=middle align=right  size=12 >'.number_format($firstlevel[0]->debit_pengeluaran_a,'0',',','.').'</td>
                <td  border=1 valign=middle align=right  size=12 >'.number_format($firstlevel[0]->kredit_pengeluaran_a,'0',',','.').'</td>
            </tr>';
        $html .= '<tr  >
                <td  border=1 valign=middle align=right  size=12 width=10>'.$i.'</td>
                <td  border=1 valign=middle align=center  size=12 >-</td>
                <td  border=1 valign=middle align=center  size=12 >'.$firstlevel[0]->kode_perkiraan_pengeluaran_b.'</td>
                <td  border=1 valign=middle align=center  size=12 >'.$firstlevel[0]->kode_aktivitas_pengeluaran_b.'</td>
                <td  border=1011 valign=middle align=left size=12 >'.$firstlevel[0]->nama_perkiraan_pengeluaran_b.'</td>
  
                <td  border=1 valign=middle align=right  size=12 >'.number_format($firstlevel[0]->debit_pengeluaran_b,'0',',','.').'</td>
                <td  border=1 valign=middle align=right  size=12 >'.number_format($firstlevel[0]->kredit_pengeluaran_b,'0',',','.').'</td>
            </tr>';
    
        $totalDebit = floatval($firstlevel[0]->debit_pengeluaran_a) + floatval($firstlevel[0]->debit_pengeluaran_b);
        $totalKredit = floatval($firstlevel[0]->kredit_pengeluaran_a) + floatval($firstlevel[0]->kredit_pengeluaran_b);
        $html .= '<tr>
                <td border=0 style=bold size=12 align=right colspan=5>TOTAL :</td>
                <td border=0010 style=bold size=12 align=right>'.number_format($totalDebit,'0',',','.').'</td>
                <td border=0010 style=bold size=12 align=right>'.number_format($totalKredit,'0',',','.').'</td>
            </tr>
            <tr>
                <td colspan=7 border=0></td>
            </tr>';

$p->htmltable($html);
// end jurnal pengeluaran

// jurnal penerimaan
$dataxxx['site_id'] = $firstlevel[0]->kode_pt_penerima;
$dataxxx['site'] = $firstlevel[0]->kode_pt_penerima;
$site_name = $this->accounting_model->model_list_accounting_pt_name($dataxxx);
$site_fullname = $this->accounting_model->getSiteFullName($dataxxx['site']);
$txt = '<table width="100%" align=center>
            <tr>
                <td align=center  size=24 border=0>Jurnal Memorial</td>
            <tr>
            <tr>
                <td  size=14 style=bold>'.$site_name[0]->nama_pt.'&nbsp;-&nbsp;'.$site_fullname['nama_pt'].'</td>
            </tr>    
        </table>
        <table>
            <tr>
                <td size=14>No Jurnal</td>
                <td size=14>: '.$firstlevel[0]->no_jurnal_penerimaan.'</td>
                <td></td>
            </tr>
            <tr>
                <td size=14>Tgl. jurnal </td>
                <td size=14 colspan=2>: '.$firstlevel[0]->tgl_transaksi.'</td>
            </tr>
            <tr>
                <td size=14>No. Referensi </td>
                <td size=14 colspan=2>: '.$firstlevel[0]->no_transaksi.'</td>
            </tr>
            <tr>
                <td size=14>Keterangan</td>
                <td size=14 colspan=2>: '.$firstlevel[0]->keterangan_penerimaan.'</td>
            </tr>
        </table>

      ';
        $approved1='';
        $approved2='';
        $approved3='';
        $approved4='';
        $approved5='';
        if(trim($firstlevel[0]->id_approval1) != '' ){
            $this->tool_model->create_approved($firstlevel[0]->id_approval1,'Tgl:'.$firstlevel[0]->tgl_approval1);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved1 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
        }
        if(trim($firstlevel[0]->id_approval2) !=''){
            $this->tool_model->create_approved($firstlevel[0]->id_approval2,$firstlevel[0]->tgl_approval2);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved2 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
        }
        if(trim($firstlevel[0]->id_approval3) !=''){
            $this->tool_model->create_approved($firstlevel[0]->id_approval3,'Tgl:'.$firstlevel[0]->tgl_approval3);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved3 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
        }
        if(trim($firstlevel[0]->id_approval4) !=''){
            $this->tool_model->create_approved($firstlevel[0]->id_approval4,'Tgl:'.$firstlevel[0]->tgl_approval4);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved4 ='<img src="data:image/png;base64,'.$base64.'" width=40 height=20>';
        }
$txt2 ='
       <table width="100%" border=1>
        <tr>
            <td border=1 align=center colspan=3 style=bold>Disetujui</td>
            <td border=1 align=center style=bold>Dibuat</td>
        </tr>

        <tr>
            <td border=1 height=15 align=center style=bold>'.$approved1.'</td>
            <td border=1 align=center style=bold>'.$approved2.'</td>
            <td border=1 align=center style=bold>'.$approved3.'</td>
            <td border=1 align=center style=bold>'.$approved4.'</td>

        </tr>
        <tr>
            <td border=1101 align=center style=bold>'.$firstlevel[0]->nama1.'</td>
            <td border=1101 align=center style=bold>'.$firstlevel[0]->nama2.'</td>
            <td border=1101 align=center style=bold>'.$firstlevel[0]->nama3.'</td>
            <td border=1101 align=center style=bold>'.$firstlevel[0]->nama4.'</td>

        </tr>
        <tr>
            <td border=0111 align=center style=bold>'.$firstlevel[0]->jabatan1.'</td>
            <td border=0111 align=center style=bold>'.$firstlevel[0]->jabatan2.'</td>
            <td border=0111 align=center style=bold>'.$firstlevel[0]->jabatan3.'</td>
            <td border=0111 align=center style=bold>'.$firstlevel[0]->jabatan4.'</td>

        </tr>
    </table>';
$p->setHeader($txt);
$p->setFooter($txt2);   
$p->SetMargins(5,12,5,50);
$p->AddPage('L');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('act_trans3');
$html = '
        <table width="100%"  border=1>                           
            <tr repeat >
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=13 width=10>No</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=13 >Lokasi</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=13 >Account</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=13 >Aktivitas</td>
                <td  border=1 valign=middle align=center     bgcolor="#86decf" size=13 width=70>Keterangan</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=13 width=30>Debet</td>
                <td  border=1 valign=middle align=center bgcolor="#86decf" size=13 width=30>Kredit</td>
            </tr>
            
        </table>';

        $html .= '<tr  >
                <td  border=1 valign=middle align=right  size=12 width=10>'.$i.'</td>
                <td  border=1 valign=middle align=center  size=12 >-</td>
                <td  border=1 valign=middle align=center  size=12 >'.$firstlevel[0]->kode_perkiraan_penerimaan_a.'</td>
                <td  border=1 valign=middle align=center  size=12 >'.$firstlevel[0]->kode_aktivitas_penerimaan_a.'</td>
                <td  border=1011 valign=middle align=left size=12 >'.$firstlevel[0]->nama_perkiraan_penerimaan_a.'</td>
  
                <td  border=1 valign=middle align=right  size=12 >'.number_format($firstlevel[0]->debit_penerimaan_a,'0',',','.').'</td>
                <td  border=1 valign=middle align=right  size=12 >'.number_format($firstlevel[0]->kredit_penerimaan_a,'0',',','.').'</td>
            </tr>';
        $html .= '<tr  >
                <td  border=1 valign=middle align=right  size=12 width=10>'.$i.'</td>
                <td  border=1 valign=middle align=center  size=12 >-</td>
                <td  border=1 valign=middle align=center  size=12 >'.$firstlevel[0]->kode_perkiraan_penerimaan_b.'</td>
                <td  border=1 valign=middle align=center  size=12 >'.$firstlevel[0]->kode_aktivitas_penerimaan_b.'</td>
                <td  border=1011 valign=middle align=left size=12 >'.$firstlevel[0]->nama_perkiraan_penerimaan_b.'</td>
  
                <td  border=1 valign=middle align=right  size=12 >'.number_format($firstlevel[0]->debit_penerimaan_b,'0',',','.').'</td>
                <td  border=1 valign=middle align=right  size=12 >'.number_format($firstlevel[0]->kredit_penerimaan_b,'0',',','.').'</td>
            </tr>';
    
        $totalDebit = floatval($firstlevel[0]->debit_penerimaan_a) + floatval($firstlevel[0]->debit_penerimaan_b);
        $totalKredit = floatval($firstlevel[0]->kredit_penerimaan_a) + floatval($firstlevel[0]->kredit_penerimaan_b);
        $html .= '<tr>
                <td border=0 style=bold size=12 align=right colspan=5>TOTAL :</td>
                <td border=0010 style=bold size=12 align=right>'.number_format($totalDebit,'0',',','.').'</td>
                <td border=0010 style=bold size=12 align=right>'.number_format($totalKredit,'0',',','.').'</td>
            </tr>
            <tr>
                <td colspan=7 border=0></td>
            </tr>';

$p->htmltable($html);



$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan PP'.$date.'.pdf','D');
}else{
$p->output('Laporan PP'.$date.'.pdf','I');
}
?>