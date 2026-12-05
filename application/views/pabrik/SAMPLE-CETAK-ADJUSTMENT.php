<table width=100% border=1>                           
        <tr repeat>
                          <td width=1 rowspan=2 valign=bottom align=center bgcolor="#86DECF">No</td>
                          
                          <td width=2 rowspan=2 valign=bottom align=center bgcolor="#86DECF"><center>Persil</center></td>
                          <td width=10 rowspan=2 valign="bottom" bgcolor="#86DECF"><center>
                            <strong>Nama Pemilik</strong>
                          </center></td>
                          <td colspan=4 align=center valign=middle bgcolor="#86DECF"><strong>Luas (Ha)</strong></td>
                          <td colspan=4 align=center valign=middle bgcolor="#86DECF"><strong>Biaya (Rp)</strong></td>
                          <td width=5 rowspan=2 valign=middle bgcolor="#86DECF">Cost/HA (Rp)</td>
                          <td width=5 rowspan=2 valign=middle bgcolor="#86DECF">Diatas Plafon</td>
                          <td width=5 rowspan=2 valign=middle bgcolor="#86DECF">Keterangan</td>
                        </tr>
                        <tr repeat>
                            <td width=5 bgcolor="#86DECF"><center>
                              Inti
                            </center></td>
                            <td width=5 bgcolor="#86DECF"><center>
                              Tdk Layak
                            </center></td>
                            <td width=5 bgcolor="#86DECF"><center>
                              Plasma
                            </center></td>
                            <td width=5 bgcolor="#86DECF"><center>
                              Total
                            </center></td>
                            <td width=5 bgcolor="#86DECF"><center>
                              Inti
                            </center></td>
                            <td width=5 bgcolor="#86DECF">Tdk Layak</td>
                            <td width=5 bgcolor="#86DECF">ADM</td>
                            <td width=5 bgcolor="#86DECF">Total</td>
                        </tr>
                        <tr>
                <td border=1 align=center size=7>".$i."</td>
                <td border=1 align=center size=7>".$row->no_persil."</td>
                <td border=1 align=center size=7>".$row->nama."</td>
                <td border=1 align=center size=7>".number_format($row->lp_inti, 2 ,",", ".")."</td>
                <td border=1 size=7 align=right>".number_format($row->lp_tdk_layak, 2 ,",", ".")."</td>
        				<td border=1 size=7 align=right>".number_format($row->lp_plasma, 2 ,",", ".")."</td>
        				<td border=1 align=left size=7 align=right>".number_format($row->lp_total, 2 ,",", ".")."</td>
        				<td border=1 align=right size=7 align=right>".number_format($row->bg_inti, 2 ,",", ".")."</td>
        				<td border=1 align=right size=7 align=right>".number_format($row->bg_tdk_layak, 2 ,",", ".")."</td>
        				<td border=1 align=right size=7 align=right>".number_format($row->bg_admin, 2 ,",", ".")."</td>
        				<td border=1 align=right size=7 align=right>".number_format($row->bg_total, 2 ,",", ".")."</td>
        				<td border=1 align=right size=7 align=right>".number_format($cost, 2 ,",", ".")."</td>
        				<td border=1 align=left size=7 align=right>".$oke."</td>
                <td border=1 align=center size=7>".$row->ket."</td>
            </tr>
            <tr style=bold >
                          <td colspan=3 style=bold align=right size=7>Total</td>
                          <td style=bold align=right>'.number_format($total_lp_inti,2,",",".").'</td>
                          <td style=bold align=right>'.number_format($total_lp_tdk_layak,2,",",".").'</td>
                          <td style=bold align=right>'.number_format($total_lp_plasma,2,",",".").'</td>
                          <td style=bold align=right>'.number_format($total_lp_total,2,",",".").'</td>
                          <td style=bold align=right>'.number_format($total_bg_inti,2,",",".").'</td>
                          <td style=bold align=right>'.number_format($total_bg_tdk_layak,2,",",".").'</td>
                          <td style=bold align=right>'.number_format($total_bg_admin,2,",",".").'</td>
                          <td style=bold align=right>'.number_format($total_bg_total,2,",",".").'</td>
                          <td style=bold align=right>'.number_format($total_cost,2,",",".").'</td>
                          <td colspan=2></td>
                        </tr>
                        </table>