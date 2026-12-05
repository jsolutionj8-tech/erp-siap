<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION

$p = new PDF();
// Insert a dynamic image from a URL

//set header
$_isW = 0;
if(isset($is_w)) {
    $_isW = $is_w;
}

//print_r($first_level);

$data['site_id'] = $first_level[0]->kode_pt;
$site= $this->accounting_model->model_list_accounting_pt_name($data);
$site_fullname = $this->accounting_model->getSiteFullName($first_level[0]->kode_pt);
$is_images = '';
if (strlen($first_level[0]->tgl_posting) > 0) {
   $is_images = '<td><img align="right" src="./img/key_report.jpg" width=25 height=25></td>';
}

$txt = '<table width="100%" align=center>
                <tr>
                    <td align=center  size=20 border=0 colspan=2>SURAT JALAN '.strtoupper($second_level[0]->nama_produk).'</td>
                <tr>
                <tr>
                    <td border=0 align=center size=14 colspan=2>'.$site[0]->nama_pt.' - '.$site_fullname['nama_pt'].'</td>
                </tr>
                <tr>
                    '.$is_images.'
                    <td border=0 align=center size=14 height=20> No: '.$first_level[0]->no_sj.'</td>
                </tr>  
        </table>
        <table>
            <tr>
                <td size=13 border=0 width=55>Buyer</td>
                <td size=13>:</td>
                <td size=13 colspan=3>'.$first_level[0]->nama_suplier.'</td>
                <td></td>
            </tr>
            <tr>
                <td size=13 border=0>DO Kontrak</td>
                <td size=13>:</td>
                <td size=13 colspan=3>'.$first_level[0]->no_do.'</td>
                <td></td>
            </tr>
            <tr>
                <td size=13 border=0>Qty Kontrak</td>
                <td size=13>:</td>
                <td size=13 colspan=3>'.number_format($first_level[0]->qty_kontrak,'2',',','.').' Kg</td>
                <td></td>
            </tr>
            <tr>
                <td size=13  border=0>Transportir</td>
                <td size=13 >:</td>
                <td size=13 colspan=3>'.($first_level[0]->jenis_transport == '2' ? $first_level[0]->supir_nama : '-').'</td>
                <td></td>             
            <tr>
        </table>';
    //set footer tsh.jenis_transport

        $approved1='';
        $approved2='';
         $approved3='';

        if(trim($first_level[0]->id_approval1) != '' ){
            $this->tool_model->create_approved($first_level[0]->id_approval1,'Tgl:'.$first_level[0]->tgl_approval1);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved1 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }
        if(trim($first_level[0]->id_approval2) !=''){
            $this->tool_model->create_approved($first_level[0]->id_approval2,$first_level[0]->tgl_approval2);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved2 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }

        if(trim($first_level[0]->id_approval3) !=''){
            $this->tool_model->create_approved($first_level[0]->id_approval3,$first_level[0]->tgl_approval3);
            $path = "./barcode/approved.png";
            $data = file_get_contents($path);

            $base64 = base64_encode($data);
            $approved3 ='<img src="data:image/png;base64,'.$base64.'" width=50 height=25>';
        }

       $txt2 ='
               <table width="100%" border=1>
                <tr>
                    <td border=1 size=11 align=center  style=bold>Disetujui</td>
                    <td border=1 size=11 align=center  style=bold>Diperiksa oleh</td>
                    <td border=1 size=11 align=center  style=bold>Dibuat oleh</td>
                </tr>
                <tr>
                    <td border=1 size=11 align=center style=bold height=30>'.$approved1.'</td>
                    <td border=1 size=11 align=center style=bold>'.$approved2.'</td>
                    <td border=1 size=11 align=center style=bold>'.$approved3.'</td>
                </tr>
                <tr>
                    <td border=1101 size=11 align=center style=bold>'.$first_level[0]->setuju_nama.'</td>
                    <td border=1101 size=11 align=center style=bold>'.$first_level[0]->periksa_nama.'</td>
                    <td border=1101 size=11 align=center style=bold>'.$first_level[0]->posting_nama.'</td>
                </tr>
                <tr>
                    <td border=0111 size=11 align=center style=bold>'.$first_level[0]->bagian_1.'</td>
                    <td border=0111 size=11 align=center style=bold>'.$first_level[0]->bagian_2.'</td>
                    <td border=0111 size=11 align=center style=bold>'.$first_level[0]->bagian_3.'</td>
                </tr>
            </table>'; 

$p->setHeader($txt,$_isW);
$p->setFooter($txt2);     
$p->SetMargins(15,20,15,68);
$p->AddPage('P');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('Sal_trans.3.1');
//set table heading
    $html = '<table width="100%">                           
                <tr>
                    <td border=1000 valign=middle align=center size=9></td>
                </tr>
             </table>';

    $html .= '<table>
                    <tr>
                        <td size=13  width=20></td>
                        <td size=13 >Hari/Tgl</td>
                        <td size=13>:</td>
                        <td size=13  colspan=2>'.$this->tool_model->hari_indo($first_level[0]->tgl_sj_hari).', '.$this->tool_model->TanggalIndo($first_level[0]->tgl_sj).'</td>
                        
                    </tr>
                    <tr>
                        <td size=13  width=20></td>
                        <td size=13 >No. Polisi</td>
                        <td size=13>:</td>
                        <td size=13 colspan=2 width=50>'.$first_level[0]->no_mobil.'</td>
                        <td size=13 align=right>FFA</td>
                        <td size=13>:</td>
                        <td size=13 align=right>'.number_format($first_level[0]->ffa,'2',',','.').' %</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td size=13  width=20></td>
                        <td size=13 >Nama Driver</td>
                        <td size=13>:</td>
                        <td size=13 colspan=2>'.($first_level[0]->jenis_transport == '2' ? $first_level[0]->supir_franco : $first_level[0]->supir_nama).'</td>
                        <td size=13 align=right>MOIST</td>
                        <td size=13>:</td>
                        <td size=13 align=right>'.number_format($first_level[0]->moist,'2',',','.').' %</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td size=13  width=20></td>
                        <td size=13 >No. SIM</td>
                        <td size=13 >:</td>
                        <td size=13 colspan=2>'.$first_level[0]->no_sim.'</td>     
                        <td size=13 align=right>DIRT</td>
                        <td size=13>:</td>
                        <td size=13 align=right>'.number_format($first_level[0]->dirt,'3',',','.').' %</td>
                        <td></td>        
                    <tr>
                    <tr>
                        <td size=13 width=20></td>
                        <td size=13 >Bruto</td>
                        <td size=13 >:</td>
                        <td size=13 align=right>'.($first_level[0]->_bruto <= 0 ? '-' : number_format($first_level[0]->_bruto,'2',',','.').' Kg').'</td>
                        <td width=8></td>             
                    <tr>
                    <tr>
                        <td size=13 width=20></td>
                        <td size=13 >Tarra</td>
                        <td size=13 >:</td>
                        <td size=13 align=right>'.($first_level[0]->_tarra <= 0 ? '-' : number_format($first_level[0]->_tarra,'2',',','.').' Kg').'</td>
                        <td width=8></td>             
                    <tr>
                    <tr>
                        <td size=13 width=20></td>
                        <td size=13 >Netto</td>
                        <td size=13 >:</td>
                        <td size=13 align=right style=bold>'.($second_level[0]->berat <= 0 ? '-' : number_format($second_level[0]->berat,'2',',','.').' Kg').'</td>
                        <td width=8></td>             
                    <tr>
                    <tr>
                        <td size=13  width=20></td>
                        <td size=13 >Jam Tiba</td>
                        <td size=13 >:</td>
                        <td size=13 colspan=2>'.date('H:i',strtotime($first_level[0]->jam_datang)).'</td>  
                        <td size=13 align=right>Jam Berangkat</td>           
                        <td size=13 >:</td>
                        <td size=13>'.date('H:i',strtotime($first_level[0]->jam_berangkat)).'</td>
                        <td></td>
                    <tr>
                    <tr>
                        <td size=13  width=20></td>
                        <td size=13 >No. Segel</td>
                        <td size=13 >:</td>
                        <td size=13 colspan=2>'.$first_level[0]->no_segel.'</td>             
                    <tr> 
              </table>';       

    $p->htmltable($html);
    $date =  date('H:i');

    if($print == 'print'){
        $p->output('Laporan SJ'.$date.'.pdf','D');
    }else{
        $p->output('Laporan SJ'.$date.'.pdf','I');
    }
?>