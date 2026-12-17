<?php
//require_once(basu_url()'lib/pdf2.inc.php');
##INIT PARAM
ini_set('memory_limit', '-1');

global $txt;
$print ="";
    ##PARAM VALIDATION

    $p = new PDF();
    // Insert a dynamic image from a URL

    //set header
    $txt = '<table width="100%" align=center>
                <tr>            
                    <td align=center  valign=middle size=25 border=0>Master Biodata</td>
                <tr>
            </table>  ';
    //set footer
    $txt2 = "
        "; 
    foreach ($result as $row){
        $p->setType("pay_master1"); 
        $p->setFooter($txt2);   
        $p->setHeader($txt);
        $p->SetMargins(15,15,5,15);
        $p->AddPage('P');
        $p->setfont('times','',15);
        $p->text(0,"",0,'C');
        if ($row->foto == ''){
            $foto = 'data:image/jpg;base64,/9j/2wBDAAEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQECAgICAgICAgICAgMDAwMDAwMDAwP/2wBDAQEBAQEBAQIBAQICAgECAgMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwP/wAARCAD6AV4DAREAAhEBAxEB/8QAHgABAAICAgMBAAAAAAAAAAAAAAkKAQgDBwIFBgT/xAA+EAABBAICAQMCAgYHBgcAAAAAAQIDBAUGBxEICRIhEzEUQRUiOFF2thYjMmGBkaEkMzZ3tPA1QkNicdHh/8QAGQEBAQEBAQEAAAAAAAAAAAAAAAEEAwIF/8QAJREBAAIBAwQCAwEBAAAAAAAAAAECAxESMSEyQVFxgTNhkRPB/9oADAMBAAIRAxEAPwC/wAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAfKbbvemaFiJ8/u+0YHUcLWjlklymx5WjiKXULHPkbFNenhbPMjW/Ecfue5VRERVVEA082D1KvDfAMtK3lZ2elrRxyJBrepbflVtLI5jfpVbTcJFjpJo/f29HTN9qIvfz8AdUZD1cfFupZWGnjOWsxB9ON6XaOm4yrXV7vd7okhzOyYy8j40RO1WJGr38KvyBnHerh4tW7KQ3Mby1h4fY963L2m4yzXR7Vb7Yljw+yZS775O16VIvanXyqfAHeHFvqDeKvLOYbr+E5Gj17NTzx1sfQ3vG3dOTLSyMc5GY29l2RYuxL7m+z6Sztlc9URrF7TsN0Ipo52Mlhe2SKVjZIpGKj45I3p2ySN7VVj2PaqKioqoqKioByAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA9bl8xisBjbmZzmTx2HxOPhfYv5TK3quNx1Kuz+3PcvXJYa1aBn5ue5EQCE7yl9VlMdbv6V4yw1MhLBJNUyPK2epOtYxHNV8bv6D4KwsbMk1rm9tyF5i1np8xQSsckoWI6oXd75C3vlDNO2PkfcNi3fOL7vZkNkylnJPqtfIsqw46GZ/4TF1UevaQ1o4Ym/HTfgjZsr6h8ciIidIidfu6+Pt19vt10DZX1ADZT1H8AbKeo/jDmtcntc1HNX/AMrkRU/f9l7T7g2V9Q2a4V8wvIjgJIamg8hZGXXYUaxum7Ujtn1NkLXrIkNLGZGR02GaquVFWhNUXpfnv46JOOkxwl+8ZfVY1LkDM19N56w2H4yzWRnbDh90xly27Qbk0jWtipZn9KT2chq9mWZFbHNJNYpvV7UfJEv3rJpKXitZhuV4bVaWKetYjZNXngkZNBPBK1HwzwzRq6OWGaNyOY5qq1zVRUUI5wAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAADRDy687+N/GGFNahrJvfKeRxv47HaXj7aQVMVXnR6UsnuGWjZOmGozvb7ooGMkuWWduZG2P8ArAsVtPWIVz+b/JbmfyIysmQ5Q3G9k8a20+zjNPx6vxemYNHK5I4sdr1eVa0ssMao1LNpbNx3X60qka8caUjppLon/v4+E/yT4QPYAAAAoEAMKiKioqIqKioqKiKioqdKiovaL2igSGeE/nRufj7tevabvOfyGe4LyFpMZkMXkFfkLGhNuuVsWw61PLIliniqNpySXqCOWs6u6SSKNJmt9yHLNEbd3lZ+x+QpZWhSyeOuVchj8jTrX6N6lMyxTu07kLLFW3UsROdHPVswSNfG9qq17VRUXorK/YAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAABr35Rc6Y/x04V3Dk622tZyWOppjtUxVl/tbm9vyy/hMBjVa1WyPgSw5bFj2qjm1YJXJ9g9VrNp0hUM2ra9k3vZc7ue45a1ndq2bJT5fO5i4rFsX79j2o+RWxNZFDFHGxscUTEbHFExrGI1rURI046zWuk86vQh0AAGAMhQIAAAHiqdp8oi/KL0v9weMkTaukcptvSz8tr8GSZ4y8g5Z1mndhtXeIstkrb3y07Vdiz5Dj/6tmVe6ctSN1rGRtRPpOjnhTtHQtbWa1LV6ynhT/vr5/wBQ8AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAIOPWN5Jxs1HiDiOnfgmyseTzHIGwYxjo3zUKcNJ2A1me236SywfpGS9kFiRJG+5sDu2uT2ubJaMHlBiHcAAAAAAAAAAAHsMRm8zrWXxOxa7kbOJz+ByVLM4XJ05pILVDJ42xHbo24JY3I5kkFmJrkX+7r7KqKhxz8R8rlXBHKFDmjiDj3lDHrCjNx1nG5O5WgkSVmPzKRfhs7jPf337sbma88CoqIqfT+URfgrM7bAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAABUc87c3Yz/l9z1bsxpG+luMGCia2WWVEq4DX8Nia7kWVVcz6zav1XMT9Rr5He34JLRg8/TU0O4AAAAAAAAAAAMKnYeL0i/Kw36PvIL8zw1yJx1O6WSfQ99jy1Jr1kckeG3jHpaZHF7u42Mbm8PfeqNd8LJ9u/l1Z8lIpOkJew5gAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAVAvM/9rTyG/5mZf8A6WiSWjB5+ms4dwAAAAAAAAAAAAJbfR6zd6pzrybr8UU8uOzXF0WSvPjbEsNW3gNpxkONmsOfK2ViSR52zG32Nf7nOT3dIiKWOGfPzCxQHAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAACoF5n/taeQ3/MzL/9LRJLRg8/TWcO4AAAAAAAAAAAAE4Po1axGsvPG7SQ9ytfouoU50mYqoxEzecyUK1/YsjUVZajkf7kR3Sp123tLDPn5hOoHAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAACrP6mmsahrPlvuP8ARaSZLuxYHWNp3Kk+P216O2ZalIywtORZHvlbksXUq3JUVGoyew9E7RemyWjB5+mgQdwAAAAAAAAAAAYBMxHKxv6QWux4/wAeN02P6VdJtn5WzDUnj+qtmSpgsBr2Ohisue1rFbDadYdH7e/iRe17VeqzZpibRp6SvhxAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAq0ep5+2XyD/AA1x3/KdEktGDiWgIdwAAAAAAAAAAAeLvhO/siIqqqqiIiJ8/Kr0iCHHPxC1f6busZPVvD3iuDLQSVbOa/pPtMNeerPTnZjdi2rM5HFSSwztY5UtY6SKaN7U9kkMjHNVWqilZm9AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAKtHqeftl8g/wANcd/ynRJLRg4loCHcAAAAAAAAAAAH3/EtLG5LljizHZnHNzGHyHJOiUctiX1VvMymMubVia9/GyU0+bcV+rI+F0X/AKiP9q/CiHHPxC6hWrV6cENWpBDVq1oYq9etXiZDXr14I2xQwQQxtbHFDDE1Gta1Ea1qIiJ0VmcwAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAKnvqI5u7nPMfmV92vLV/RN3WMBUimhihe6jjNQwSV7P9VLMksVx07po3uVHOie3trVT2pJaMHn6/60sDuAAAAAAAAAAADbHwW1KHdPLfg7E2KsNyrR2ybabMFiRkcax6hhcpscT+pGSMndDdx0L0iVP6xGqnx9xDjn7Y+VuQrMAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAg69VzxZsWo08oNPhszzUq+IwHKeMiZPZRmMrt/AYPdK7f6z6EGNR0VO+1PZG2H6Uy9eyVynut5pwgtavad/v/APrsjTjtNq6z7eQewAAAAAAAAAAkz9J/R5tl8oLG1rXkfS464/2LKLZSJXRQ5XY3V9Zx0KyfVY1k89G5ecxFbIitif2iKiKiHHP2x8rMRWYAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAABw2K9e1DLXtQxWK88UkE8E8bJYJoJmLHNDNFIjo5YpY3K1zXIrXNVUX4ApzeUOmUOPPI3mzTcTSr43EYXkbYkw+OqK1atHD5KymYxNSu1jWsiir47IxtSNqI2Lr6afDSS1Yez7dEh1AAGAMgAAAAB7nXdcz+4Z7EatquIv5/ZM/fgxeFwuLgdZv5K/Zd7Ya1eJv5r0rnOcrWRsa573NY1zkQ8ZJmKaxytU+DHi67xg4hZh8+3Hz8k7fbbnuQMjjrD7lVLkaSwYbAUrT44vq0NexbkjRzWoySzLPI3tHoq1lta1u6W6YeQAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAABQKuHqeaLPp3lrteXWo2rjuRde1fc8dJHEjIrEzMYzWswvua9/1J25PAOfI5Uaq/VTtET2q6NOGY2/vVHwHZkAAAAAAADAEmnpQ6OzafJ+fZJq7ZK3HWgbDmmSva9zIcxnJqes45UVInxpOtHI3VYjnRu6jc5qr7XIqHLLMbOnKzCidIidqvSddr9/8AHrorKyAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAi+9T/AMZ7nMPFdPlHUaMtzeeH6uSvTUayNWfPaLbSKzsdKNiRulnvYR1Rl+sxHN9zGWI0RXStQCtS1yOa1zVRzXIitci9oqKnaKip8KioRsx9kPIPYAAAAAADC/YPN+yfhYV9IDi6bAcU79yzdbGkvI+zQYLDp9ONZWYLRUu1J7CzI1ZGtu5/J2o1Z7uuqrXKnyilYkwIAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAABxTsZJDJHIxkkb2Kx8cjUeyRrv1VY9ioqPY9F6VF+FRfkCnL5RarhdH8jubtS1ug3FYDB8j7FWw+NYjkhoUZ7Db0VSs13yynXW0rYW/ZsSNanwiElsx9kOiQ9gAAAAAAML9g837J+Fnr0rcpUu+IWs067pHT4jdOQsdeR0TmMjtv2OxmGtjevxKxaOWgd7k+Pcqt+7VKxJHAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAqIvwqd/8Az/d8p/qBVI9R3FvxPmXzAySaOZck7TMyz6bVb9GK9o2uxshk9yqqyMWqqqqfCoqElsxfjhpCHsAAAAAABgJaN1Zhvp4H+Xmc8buQ6OsZy9+I4b33O0qu4Y+dFemtZK79HG1d4xT/AHtdWfRRIm5GNO2WaMar7fqxRqVmvi2111WnYZGSxRSRyMlZJGyRkkb2yMkY9qObIx7FVr2PaqKip8KihycoAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAADCqiIqqvSJ91Aqn+o/s8Oz+YfKrq831YNeZqmps9s8ViJsuG1fFyX2MWJESJY8lfmY5ju3sla9FX8kjZi/HDRsPYAAAAAAAB4uajk6cnaL90/JUX4VF/JUVF6UJau6NJ4WA/TP8ANCttmGxHjlyXkFZuWu419bjfYsjci9u269QRv4fUppJnNldsev0v1are3raoRL17XwKj6zZMcU00TJtcjk7QOTIAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAPB70Z132qr9kRO1Xr9yfn9wItfMj1ItH4foZvj/AIbydDd+XXxyY6TJ1GQ5HUdAtOV0c1vJ3EctXOZ6knzFQhWSKOZE/FOYifSeFcnM5rMbJmMpsOw5S9m89nL9rK5nMZOw+3kMnkr0zp7d25Zk/Xlnnleqqv2T7IiIiIRsx9kPWh7AAAAAAAAAHNVtW6NqrfoW7WPyFCzBdoX6NiWpdo3asrJ6tynagcyataqzxtfHIxUcx7UVFRUCWrFo0snR8bvVmwy1MNqXkbgreLuV69PHLyfrFebKY7IuiZFB+kNq1tiSZahcm6V889D8XG96uckEbfhKzZa1rPThMjpW+aZyPgae0aHs+F27Xb7EfVzGAyFbJUXr7Uc6GSWtI/8AD2okciPhkRksa/DmovwHJ9aAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAANbOffLHhPxvxklnkXaq/6cfEkmM0nBPr5XdMu53X01q4OOxG+pUd32tq2+tWaiL+v38BdJQJeTPqR8xc7RZTVdN+txNxtdYtWbFYe86XcM7Td72TR7DtECQSVqtyN3tkp0Ehi9qqySWdPlTthrEzM2hHQjWtRGtaiNROkRERERPn4RE+ET5I77a+oZCxER0hkAAAAAoEAAAAA/wDz/Re0/wAlQExE8vuePeTuQ+J84zY+Nt02LSswxXK+1gMjLUjto5ER0eRoO+pjMrC9Gojo7MMzFRPt9lQm2vqEonEHq8cl4F1XHc16Ph9/xzHRRP2LUZE1TZ44/f7ZLFrFTus63l50aiKjY/0a33dp3074rJeNLTEcJqeEfIniXyG1xNk4s2qrnI4GwJmMLMn4HZtcszxtelTPYKdUuUXo5Va2VEfWlVqrFLIidh4d39gAAAAAAAAAAAAAAAAAAAAAAAAABhXI1O3KiJ+9fsB0Bzr5O8M+OmGdleTNwo4+7JD9XG6njlZk9yzaud7GJiteglbbfCrv7U830asfXb5Wh6itp4iZQR+Rnqg8y8qz3sDxQk/DmiysdXSxQnisch5WJe2vku7HEiwYCOZPlIcc1Jo0XpbTyPePHbdG6OiMuzYs3bNi9ds2Lt65K6e3eu2Jrdy1K9e1ks27L5bM8iqq9ue9zl7+VDU4gAAAAAAAAAAAAAAAAAB7rXdn2bTstBsGobFndWztVOq+Y13LX8LkokR7ZEa27jp69j6fvaiq1XK1V/IJbrWY8pCuHPVI8j+OrVCpvVnF8w6xC6OO1W2OvDidrSsiI1y0drxNZiSWUanfuu1LnuX7qnfuKybL+pTGcJ+od40czrTxzdxZx5tdpsbF1fkX6GuyyWnMiV0GMz0k8utZVfqyKxjY7STyqnaRIgNl/Ut4WzRPRqse1yPa17HNX3Ncx6dte1ydo5jkT4VPhQ86TDkCAAAAAAAAAAAAAAAAAAAAAOuOTuW+N+HNek2jk3csHpmEa5Y4beZttilv2GtR7qeJoRpLkMxf+n8pBViml6+fb0HqtbW7UGfk16q+47et/UfHWva0bXHLJBPyLl60Lt0yjEe5iv17GTMmpavVnj+0k7Zr3Sorfw7kD3/jf9IjszmMtsWUu5zYMpks7mslM6xkMvmb9rKZS7M5e1lt5C7LNasv/JFe5ek+E6QjVHSNHrgAAAAAAAAAAAAAAAAAAAAAAHi5qOarXIjmuTpzXIioqL90VFRUVFQDb7gDzg8gPHl1PG65s39LNJre1q6DvElrMYKGFi/7rCXFm/TGtu6VfalWVK6O+XQv+whyy0m061TreOHqLcG88rUwWYyDOK+Qp5GV26luF+qyhlrDmdp/RfaPp1MZlUe/9VkE/wCFuq5ekhcn6xXGcV4jVIEi9oip+f7/AIDnPSdGQAAAAAAAAAAAAAAAADimmZBG6WRzWxsRznvc5GMjYxFc973uVGsYxrVVVXpERPkCIzyz9UPV+O5ctoPADMdvO81X2KGU3e1/tWiazajVYZG4z6L2ruGUry9p/Vubj2Oancs3zGHSmOb8Sga5A5L5B5V2Gba+R9xz+55+X3Nbfzt99n8JC5VX8LjajUioYqm1F6SGrFDEn5NQjTSuyuj4YPbIQAAAAAAAAAAAAAAAAAAAAAAAAAHi5EcitciOavwrXIioqfuVF+AN4vGvz55x8fMjhsTdz2S5E4tr2IIMjouy3HX7dHFK5UmTTs9cc/IYK3Xa9XQQOkloOciNdC1F97WrjbFNra6rKnCHOvG/kHpNLeuNc7DlcbMyGPJY2Z8MWf1vJPj98uG2TFMllmxeTg6X4VXRTM6khfJE5r1rNPSdHcIAAAAAAAAAAAAAAHx2+cgaZxjq+W3TftkxWq6xhIWTZPMZey2CtAkr0irwsb+tNZuW5lSOCCJr5ppFRjGucqIBW78wPUS3vyBflNG44dkuPuHpnzVrMMcq1dt3up21qP2W3Xkc7F4ab2Oc3G13okkcnVp8n+7Ye8dN86Sjda1GojWojWtREa1E6RqInSIifkiIRqpSKcPIPQAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAkb9K/P5rEeWWDxGOyVqpitq1PbqGxY+KRfweWrYvC2szjUt117jfNQyVJkkMvSSRor2tcjJJGuM+THFY3Qs9FcAAAAAAAAAAAAAPz27VejVs3bc8NWpTrzWrVqxI2KvWr143SzTzyvVGRwwxsVznKvSNRVUCq152+W2Q8mOTLGP17IWG8O6TcmpaTj2Os16+x24e4be+ZKnKkaPs5Nfcyij2NfXoq1Pa18kquPeOIteInhot/n/iRqrStesMh6AAAAAAAAAAAAAwBkAAAAAAAAAAAAAAAAAkF9MD9sPRP4f3z+UcqIc8vZK0gVkAAAAAAAAAAAAAju9Tbmd/FXjXmNfxluSrsvLl1vH+MfDI+OeDDWYJL23XGujkje1v6Brvqe5O+pLjO06+xa90fKr0iIiIiIiIidIifCIn9yEbYrWJ1iI1ZCgAAAAAAAAAACgQAAAAAAAAAAAAAAAAAAACQX0wP2w9E/h/fP5Ryohzy9krSBWQAAAAAAAAAAAACut6vHKNLaOYNA4yxtqOdONNYvZPPshVXfhNi3WajPDRmd8N/EVcBia8yt6VWNuInx2qB0pW26J0nTVEmRrAAAAAAAAAAAAAAAAUCMAZAAAAAAAAAAAAAAAkF9MD9sPRP4f3z+UcqIc8vYtIFZAAAAAAAAAAAAAKaXkdttne/IDmnbLbHxS5bk3cWxxSSLK6Cli81bwuOrq9ZJUX6FDHRt+F9vx+qiN6akbojSsRHp0uFAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAkF9MD9sPRP4f3z+UcqIc8vZK0gVkAAAAAAAAAAAAApK77N+I3vebPfa2t1260rv3/AIjYslL9/wA/h3f+JG98oAAAAAAAAAAAAAAAAAAAUCAAAAAAAAAAAAAAJBfTA/bD0T+H98/lHKiHPL2StIFZAAAAAAAAAAAAAKRO1f8AE2xff/iDO/2v7X/i9z+1/wC79/8AeTw+h4egCAAAFAgAAAAAUCAAAAAAAAAAAAAAAAAAAAAoESC+mB+2Hon8P75/KOVEOeXslaQKyAAAAAAf/9k=';
        }else{
            $foto = $row->foto;
        }

        switch ($row->status_karyawan) {
        case '1':
            $sts_karyawan =  "Kontrak";
            break;
        case '2':
            $sts_karyawan = "Tetap";
            break;
        case '3':
            $sts_karyawan = "KHT";
            break;
        default;
            $sts_karyawan = "";
            break;
        }

        $sts_biodata = (isset($row->status_biodata) && trim($row->status_biodata) === 'PETANI') ? 'Petani' : 'Karyawan';

        if ($row->lokasi == "1"){$lokasi =  "HO";}else{$lokasi = "Site";}
        
        $date = new DateTime($row->awal_kontrak);
        $periode_kontrak_a =  $date->format('d-m-Y');

        $date = new DateTime($row->akhir_kontrak);
        $periode_kontrak_b =  $date->format('d-m-Y');
                
        $date = new DateTime($row->tgl_lahir);
        $tgl_lahir =  $date->format('d-m-Y');
                          
        switch ($row->jenis_kelamin) {
            case '1':
                $jk =  "Laki - Laki";
                break;
            case '2':
                $jk = "Perempuan";
                break;
                          
        } 

        $date = new DateTime($row->tgl_npwp);
        $tgl_npwp =  $date->format('d-m-Y');    

        switch ($row->status_gaji) {
            case '1':
                $status_gaji =  "Tidak";
                break;
            case '2':
                $status_gaji =  "Ya";
                break;
            default;
                $status_gaji = "";            
        } 

        
        $date = new DateTime($row->tgl_masuk);
        $tgl_masuk =  $date->format('d-m-Y');
        
        $date = new DateTime($row->tgl_angkat);
        $tgl_angkat =  $date->format('d-m-Y');

        if(trim($row->tglkeluar) != ''){
            $date = new DateTime($row->tgl_keluar);
            $tgl_keluar =  $date->format('d-m-Y');
        }else{
            $tgl_keluar =  '';
        }
        $html = '<table width="98%" border="0" cellpadding="3">                           
        <tr>
            <td width="15%"> <b>Lokasi</b></td>
            <td width="15%" border=0010>  
                : '.$row->kode_pt.'
            </td>
            <td width="45%" id="input-site-name" border=0010>=> '.$row->nama_pt.'</td>
            <td width="30%">
                <label><b>Lokasi</b> : '.$lokasi.' </label>
                                                      
            </td>
            </tr>
            <tr>
                <td><b>NPK</b></td>
                <td border=0010> : '.$row->no_npk.'
                    
                <td border=0010></td>
                <td rowspan="10">
                    
                    <img src="'.$foto.'" width=50 height=60>
                </td>
            </tr>
              
            <tr>
                <td><b>No. KTP</b></td>
                <td width="15%" colspan="2" border=0010>
                    : '.$row->no_ktp.'
                   
                </td>
               

            </tr>
            <tr>
                <td><b>Nama</b> </td>
                <td colspan="2" border=0010>
                    : '.$row->nama.'
                </td>
                

            </tr>
            <tr>
                 <td><b>Direktorat</b></td> 
                 <td colspan="2" border=0010>: 
                     '.$row->nama_direktorat.'
                </td>
            </tr>
            <tr>
                 <td><b>Divisi</b></td> 
                 <td colspan="2" border=0010>: 
                     '. $row->nama_divisi.'
                </td>
            </tr>
            <tr>
                <td><b>Dept.</b></td>
                <td colspan="2" border=0010>
                   : '.$row->nama_dept.'
                </td>                
            </tr>        
            <tr>
                 <td><b>Bagian</b></td> 
                 <td colspan="2" border=0010>: 
                     '.$row->nama_lokasi.'
                </td>
            </tr>
            <tr>
                 <td><b>Jabatan</b></td> 
                 <td colspan="2" border=0010>: 
                     '.$row->nama_jabatan.'
                </td>
            </tr> 
            <tr>
                 <td><b>Golongan</b></td> 
                 <td colspan="2" border=0010>: '.$row->golongan.'
                </td>
            </tr>  
            <tr>
                 <td width="15%"><b>Pendidikan</b></td>  
                 <td colspan="2" border=0010>: 
                   '.$row->pendidikan.'
                </td>
            
            </tr>
   
            <tr>
                 <td><b>Status Biodata</b></td>
                 <td colspan="2" border=0010>:
                     '.$sts_biodata.'
                </td>
            </tr>

            <tr>
                 <td><b>Status karyawan</b></td>
                 <td colspan="2" border=0010>: 
                     '.$sts_karyawan.'
                </td>
                
            </tr>
    
            <tr>
                 <td><b>Period kontrak</b></td> 
                 <td colspan="2" border=0010> : 
                    '.$periode_kontrak_a.' s/d 
                    '.$periode_kontrak_b.'  
                     
                 </td>
            </tr>
       
            <tr>
                 <td><b>Tempat Lahir</b></td> 
                 <td colspan="2" border=0010>: 
                     '.$row->tempat_lahir.'
                     ,
                     '.$tgl_lahir.'
                </td>
            </tr>
      
            <tr>
                 <td><b>Jenis Kelamin</b></td>  
                 <td colspan="2" border=0010>: 
                   '.$jk.'
                </td>
              
            </tr>
            <tr>
                 <td><b>Status Kawin</b></td>  
                 <td colspan="2" border=0010>: 
                   '.$row->sts_kawin.'
                </td>
              
            </tr>
        
             <tr>
                 <td><b>Email</td> 
                 <td colspan="3" border=0010>: 
                    '.$row->e_mail.'
                </td>
            </tr>
    </table>


            <tr>
                 <td width="15%"><b>Alamat </b></td>  
                 <td colspan="3" valign="top" height=20 border=0010>  :
                    '.$row->alamat_1_bio.'
                </td>
              
            </tr>
         
            <tr>
                 <td><b>Kota</b></td>  
                 <td colspan="3" valign="middle" border=0010> : 
                    '.$row->alamat_3.'
                </td>
            
            </tr>
      
            <tr>
                 <td><b>Propinsi</b></td> 
                 <td colspan="2" border=0010> : 
                    '.$row->alamat_4.'
                 </td>
                 <td><b>Kode Pos</b> : '.$row->pos_home.'</td>
            </tr>
       
            <tr>
                 <td><b>Telepon</b></td> 
                 <td colspan="2" border=0010> : 
                    '.$row->telponuser.'
                 </td>
                 <td> <b>HP</b> : '.$row->hp.'</td>
            </tr>
      
            <tr>
                 <td><b>NPK Atasan</b></td> 
                 <td colspan="3" border=0010> : 
                    '.$row->npk_mandor.' => '.$row->nama_mandor.'
                       
                 </td>
            </tr>
                          




            <tr>
                 <td width="15%"><b>No. NPWP</b></td> 
                 <td colspan="2" border=0010> : 
                    '.$row->no_npwp.'
                 </td>
                 <td border=0010> <b>Tgl. PKP</b> :
                    '.$tgl_npwp.'
                </td>
            </tr>
   
              <tr>
                 <td width="15%"><b>Alamat NPWP</b></td>  
                 <td colspan="3" valign="top" height=10 border=0010>  : 
                   '.$row->al_npwp_1.'
                </td>
          
            </tr>
     
            <tr>
                 <td><b>Kota</b></td>  
                 <td colspan="3" valign="middle" border=0010> :     
                   '.$row->al_npwp_3.'
                </td>
          
            </tr>
      
            <tr>
                 <td><b>Propinsi</b></td> 
                 <td colspan="2" border=0010> : 
                    '.$row->al_npwp_4.'
                 </td>
                 <td border=0010> <b>Kode Pos</b> : '.$row->pos_npwp.'</td>
            </tr>
                            



            <tr>
                 <td width="30%"><b>Nama Bank</b></td>  
                 <td colspan="3" valign="middle" border=0010> :
                    '.$row->nama_bank.'</td>
            </tr>
     
         
            <tr>
                 <td><b>No. Rekening</b></td>  
                 <td colspan="3" valign="middle" border=0010> : 
                    '.$row->no_rekening.'</td>
            </tr>
                    <tr>
                 <td><b>Atas Nama</b></td> 
                 <td colspan="3" border=0010> : 
                    '.$row->an_bank.'</td>
            </tr>
            <tr>
                 <td><b>Status Aktifitas</b></td> 
                 <td colspan="3" border=0010> : 
                   '.$status_gaji.'
                 </td>
            </tr>



      <tr >
            <td width="30%"> <b>Tgl. Masuk </b>
            </td>
            <td border=0010>:
                '.$tgl_masuk.'
            </td>

      </tr>

      <tr >
            <td width="30%"> <b>Tgl. Angkat </b>
            </td>
            <td border=0010>:
                '.$tgl_angkat.'
            </td>
            
      </tr>
      <tr >
            <td width="30%"> <b>Tgl. Keluar </b>
            </td>
            <td border=0010>:
                '.$tgl_keluar.'
            </td>
            
      </tr> ';
        $html .="</table>";
        $p->htmltable($html);
    }   
$date =  date('d-m-Y');
if($print == 'print'){
    $p->output('biodata'.$date.'.pdf','D');
}else{
    $p->output('biodata'.$date.'.pdf','I');
}
?>