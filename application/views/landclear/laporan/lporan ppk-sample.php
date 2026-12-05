<table width="100%"  border=1>                           
                <tr repeat>
                    <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=5>No</td>
                    <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 colspan=3 width=30>No.PPK</td>
                    <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=10>Tanggal</td>
                    <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=50>Kontraktor</td>
                    <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 colspan=2 width=20>Quantity</td>
                    <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=40>Harga</td>
                    <td  border=1 valign=middle align=center bgcolor="#86decf" size=9 width=30>TOTAL</td>
                </tr> 
                <tr >
                    <td  border=1 valign=middle align=left  size=8 colspan=10 style=bold>KEBUN :'.$row0->nama_pt.'</td>
                </tr>
                <tr bgcolor="#B8B81A">
                                <td  border=1 valign=middle align=right size=8 style=bold>'.$i.'</td>
                                <td  border=1 valign=middle align=left colspan=3 size=8 style=bold>'.$row->no_ppk.'</td>
                                <td  border=1 valign=middle align=center size=8>'.$row->tgl_ppk.'</td>
                                <td  border=1011 valign=middle align=center  size=8 colspan=2>'.$row->nama_kontraktor.'</td>
                                <td  border=1110 valign=middle align=center  size=8 colspan=3 style=bold>Periode Kerja '.$row->tgl_mulai.' s/d '.$row->tgl_akhir.'</td>
                            </tr>
                            <tr>
                                        <td  border=1 valign=middle align=right  size=8>'.$j.'</td>
                                        <td  border=1 valign=middle align=center  size=8>'.$row1->lokasi.'</td>
                                        <td  border=1 valign=middle align=center  size=8>'.$row1->jenis_pekerjaan.'</td>
                                        <td  border=1 valign=middle align=center  size=8 colspan=3>'.$row1->nama_pekerjaan.'</td>
                                        <td  border=1 valign=middle align=right  size=8 width=20>'.number_format($row1->quantity,'0',',','.').'</td>
                                        <td  border=1 valign=middle align=center  size=8 width=10>'.$row1->satuan.'</td>
                                        <td  border=1 valign=middle align=right  size=8>'.number_format($row1->harga,'0',',','.').'</td>
                                        <td  border=1 valign=middle align=right  size=8>'.number_format($row1->harga_total,'0',',','.').'</td>
                                    </tr>
                                    <tr border=1>
                            <td bgcolor="#cccccc" valign=middle align=right  size=8 width=10 colspan=9>'.$row->no_ppk.'</td>
                            <td bgcolor="#cccccc" size=8 align=right>'.number_format($total,'0',',','.').'</td>
                        </tr>
                        
                        </table>