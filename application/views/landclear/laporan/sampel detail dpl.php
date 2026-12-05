<table width=100% border=1>                           
  <tr repeat>
                          <td width=1 rowspan=2 valign=bottom align=center bgcolor="#86DECF">No</td>
                          
                          <td width=2 rowspan=2 valign=bottom align=center bgcolor="#86DECF"><center>Persil</center></td>
                          <td width=10 rowspan=2 valign="bottom" bgcolor="#86DECF"><center>
                            <strong>Nama Pemilik</strong>
                          </center></td>
                          <td colspan=4 align=center valign=middle bgcolor="#86DECF"><strong>Luas Pembebasan</strong></td>
                          <td colspan=4 align=center valign=middle bgcolor="#86DECF"><strong>Biaya GRL</strong></td>
                          <td width=5 rowspan=2 valign=middle bgcolor="#86DECF">Cost/HA Inti</td>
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
                          <td colspan="14" align=center border=1 size=7>Kebun</td>
                        </tr>
                        <tr>
                          <td border=1 align=center size=7>$i</td>
                          
                          <td colspan="4">xxxx</td>
                          <td>Tgl : </td>
                          <td colspan="8">&nbsp;</td>
                        </tr>
                        <tr>
                <td border=1 align=center size=7>.$i.</td>
                <td border=1 align=center size=7>.$row->no_persil.</td>
                <td>.$row->nama.</td>
                <td>.$row->lp_inti.</td>
                <td>.$row->lp_tdk_layak.</td>
				<td>.$row->lp_plasma.</td>
				<td>.$row->lp_total.</td>
				<td>.$row->inti.</td>
				<td >x</td>
				<td ></td>
				<td ></td>
				<td ></td>
				<td ></td>
                <td border=1 align=center size=7></td>
            </tr>
            <tr style=bold >
                          <td colspan=3 style=bold align=right size=10>Total</td>
                          <td style=bold align=right>'.$total_lp_inti.'</td>
                          <td style=bold align=right>'.$total_lp_tdk_layak.'</td>
                          <td style=bold align=right>'.$total_lp_plasma.'</td>
                          <td style=bold align=right>'.$total_lp_total.'</td>
                          <td style=bold align=right>'.number_format($total_bg_inti,2,",",".").'</td>
                          <td style=bold align=right>'.$total_bg_tdk_layak.'</td>
                          <td style=bold align=right>'.$total_bg_admin.'</td>
                          <td style=bold align=right>'.number_format($total_bg_total,2,",",".").'</td>
                          <td style=bold align=right>'.number_format($total_cost,2,",",".").'</td>
                          <td colspan=2></td>
                        </tr>
                      </table>