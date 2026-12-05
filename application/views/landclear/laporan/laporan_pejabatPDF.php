<?php ini_set('memory_limit', '-1');
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
global $txt;
$print ="";
##PARAM VALIDATION


$p = new PDF();
$txt = '<table width="100%" align=center>
                <tr>
                    <td align=center  size=22 border=0>Master Pejabat</td>
                <tr>
                <tr><td>&nbsp;</td></tr>
                <tr>
                    <td align=left  size=12 border=0>'.$site_name[0]->nama_pt.'</td>
                <tr>
            </table>';


$p->setHeader($txt);
$p->setFooter('');   
$p->SetMargins(5,12,5,20);
$p->AddPage('L');
$p->setfont('times','',10);
$p->text(2,"",2,'C');
$p->setType('lc_report3.1');
//set table heading
foreach ($result as $row) {
$html = '
    <table width="100%"  >                           
        <tr repeat>
            <td width=20>Kebun :</td>
            <td width=200>'.$kode_pt.'-'.$site_name[0]->nama_pt.'</td>
            <td>Lokasi :</td>
            <td>'.$lokasi.'</td>
        </tr>
    </table>';

$html .="
    <table width=100%>
        <tr>
            <td colspan=5 width=30>&nbsp;</td>
        </tr>
        <tr>
            <td border=1 size=7 align=left width=20>Data Camat</td>
            <td size=7 align=left>&nbsp;</td>
            <td size=7 align=left>&nbsp;</td>
            <td size=7 align=left width=10>&nbsp;</td>
            <td border=1 size=7 align=left width=20>Data Sek Des</td>
            <td size=7 align=left>&nbsp;</td>
            <td size=7 align=left>&nbsp;</td>
        </tr>
    </table>
    <table width=100%>
        <tr>
            <td border='1001' width=30>NO.ID / KTP :</td>
            <td border='1100'>aaaaaaa</td>
            <td size=7 align=left width=10>&nbsp;</td>
            <td border='1001' width=30>NO.ID / KTP :</td>
            <td border='1100'>aaaaaaa</td>
        </tr>
        <tr>
            <td border='0001' width=30>Nama :</td>
            <td border='0100'>aaaaaaa</td>
            <td size=7 align=left width=10>&nbsp;</td>
            <td border='0001' width=30>Nama :</td>
            <td border='0100'>aaaaaaa</td>
        </tr>
        <tr>
            <td border='0001' width=30>Memo :</td>
            <td border='0100'>aaaaaaa</td>
            <td size=7 align=left width=10>&nbsp;</td>
            <td border='0001' width=30>Memo :</td>
            <td border='0100'>aaaaaaa</td>
        </tr>
        <tr>
            <td border='0001' width=30>&nbsp;</td>
            <td border='0100'>aaaaaaa</td>
            <td size=7 align=left width=10>&nbsp;</td>
            <td border='0001' width=30>&nbsp;</td>
            <td border='0100'>aaaaaaa</td>
        </tr>
        <tr>
            <td border='0011' width=30>&nbsp;</td>
            <td border='0110'>aaaaaaa</td>
            <td size=7 align=left width=10>&nbsp;</td>
            <td border='0011' width=30>&nbsp;</td>
            <td border='0110'>aaaaaaa</td>
        </tr>
        <tr>
            <td colspan=5 width=30>&nbsp;</td>
        </tr>
    </table>

    <table width=100%>
        <tr>
            <td border=1 size=7 align=left width=30>Data Kepala Desa</td>
            <td size=7 align=left>&nbsp;</td>
            <td size=7 align=left>&nbsp;</td>
            <td size=7 align=left width=10>&nbsp;</td>
            <td border=1 size=7 align=left width=30>Data Ketua BPD</td>
            <td size=7 align=left>&nbsp;</td>
            <td size=7 align=left>&nbsp;</td>
        </tr>
    </table>

    <table width=100%>
        <tr>
            <td border='1001' width=30>NO.ID / KTP :</td>
            <td border='1100'>aaaaaaa</td>
            <td size=7 align=left width=10>&nbsp;</td>
            <td border='1001' width=30>NO.ID / KTP :</td>
            <td border='1100'>aaaaaaa</td>
        </tr>
        <tr>
            <td border='0001' width=30>Nama :</td>
            <td border='0100'>aaaaaaa</td>
            <td size=7 align=left width=10>&nbsp;</td>
            <td border='0001' width=30>Nama :</td>
            <td border='0100'>aaaaaaa</td>
        </tr>
        <tr>
            <td border='0001' width=30>Memo :</td>
            <td border='0100'>aaaaaaa</td>
            <td size=7 align=left width=10>&nbsp;</td>
            <td border='0001' width=30>Memo :</td>
            <td border='0100'>aaaaaaa</td>
        </tr>
        <tr>
            <td border='0001' width=30>&nbsp;</td>
            <td border='0100'>aaaaaaa</td>
            <td size=7 align=left width=10>&nbsp;</td>
            <td border='0001' width=30>&nbsp;</td>
            <td border='0100'>aaaaaaa</td>
        </tr>
        <tr>
            <td border='0001' width=30>&nbsp;</td>
            <td border='0100'>aaaaaaa</td>
            <td size=7 align=left width=10>&nbsp;</td>
            <td border='0001' width=30>&nbsp;</td>
            <td border='0100'>aaaaaaa</td>
        </tr>
        <tr>
            <td border='0001' width=30>Alamat :</td>
            <td border='0100'>aaaaaaa</td>
            <td size=7 align=left width=10>&nbsp;</td>
            <td border='0011' width=30>&nbsp;</td>
            <td border='0110'>aaaaaaa</td>
        </tr>
        <tr>
            <td border='0011' width=30>&nbsp;</td>
            <td border='0110'>aaaaaaa</td>
            <td size=7 align=left width=10>&nbsp;</td>
        </tr>";

$html .="</table>";
}
$p->htmltable($html);


$date =  date('H:i');
if($print == 'print'){
$p->output('Laporan Master Pejabat'.$date.'.pdf','D');
}else{
$p->output('Laporan Master Pejabat'.$date.'.pdf','I');
}
?>