<html>
<head>
  <?php include"headPdf.php";?>
<body> 
  <?php include"headerPdf.php";?>
  <?php include"footerPdf.php";?>
  <div id="content">
     <table width="98%" border="0" cellpadding="10">
                            <input type="hidden" value="insert" id="aksi" name="aksi">
                            <tr>
                                <td width="15%"> Lokasi</td>
                                <td width="15%">  
                                    : <input class="form-control text" name="lokasi" readonly="readonly" id="input-site-id" style="width:100px; cursor:pointer !important; background-color:white !important;display:inline">
                                </td>
                                <td width="45%" id="input-site-name">=></td>
                                <td width="30%">
                                    <label>Lokasi : </label>
                                    <label class="radio-inline">
                                        <input type="radio" class="radio" name="lokasi2" id="lokasi21" value="1" checked> HO
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" class="radio" name="lokasi2" id="lokasi22" value="2">Site
                                    </label>                                         
                                </td>
                                </tr>
                                <tr>
                                    <td>NPK</td>
                                    <td> : 
                                         <input type="input"  class="form-control text" style="width:100px;display:inline"; required name="npk" id="npk">
                                         <input type="hidden" id="urlGen" value="<?php echo site_url('payroll/genNPK');?>">
                                    </select> 
                                    <td><a href="#" class="btn btn-danger btn-sm"  id="genNPK">Proses NPK</a></td>
                                    <td rowspan="10">
                                        <input type='file' id="imgInp" name='imgInp' style="display:none;"/>
                                        <input type="hidden" name="imageBio" id="imageBio">
                                        <input type="hidden" id="urlnoPic" value="<?php echo base_url();?>img/nopic.png">
                                        <img id="blah" onclick="document.getElementById('imgInp').click();" src="<?php echo base_url();?>img/nopic.png" width="200px" alt="your image" style="cursor:pointer;"/></td>
                                </tr>
                                  
                                <tr>
                                    <td>No. KTP</td>
                                    <td colspan="3">
                                        : <input type="input" class="form-control text" style="width:250px;display:inline"; name="ktp" id="ktp">
                                        &nbsp;&nbsp; Nama :&nbsp;&nbsp;
                                        <input type="input" class="form-control text" style="width:250px;display:inline"; name="nama" id="nama">
                                    </td>
       
                                </tr>
                              
                                <tr>
                                    <td>Dept.</td>
                                    <td colspan="3">
                                       : <label class="radio-inline">
                                            <input type="radio" class="radio" name="dept" id="dept1" value="1" > Tanaman
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" class="radio" name="dept" id="dept2" value="2">Teknik
                                        </label>   
                                        <label class="radio-inline">
                                            <input type="radio" class="radio" name="dept" id="dept3" value="3" > Umum
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" class="radio" name="dept" id="dept4" value="4">Pabrik
                                        </label>   
                                        <label class="radio-inline">
                                            <input type="radio" class="radio" name="dept" id="dept5" value="5" > CSR
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" class="radio" name="dept" id="dept6" value="6">GIS
                                        </label>   
                                        <label class="radio-inline">
                                            <input type="radio" class="radio" name="dept" id="dept7" value="7" > SPI
                                        </label>
                                    </td>
                                    
                                </tr>
                            
                                <tr>
                                     <td>Bagian</td> 
                                     <td colspan="3">: 
                                         <select class="form-control select" name="bagian" id="bagian" style="width:250px;display:inline";>
                                            <option val="">-</option>
                                            
                                        </select> 
                                    </td>
                                </tr>
              
                     
                        
                       
                                <tr>
                                     <td width="15%">Pendidikan</td>  
                                     <td colspan="3">: 
                                        <input type="input" class="form-control text" style="width:50px;display:inline"; name="pendidikan" id="pendidikan">
                                        SD/SLTP/SLTA/D1/D2/D3/S1/S2
                                    </td>
                                
                                </tr>
                       
                                <tr>
                                     <td>Status karyawan</td>  
                                     <td colspan="3">: 
                                        <label class="radio-inline">
                                            <input type="radio" class="radio" name="status" id="status1" value="1" checked > kontrak
                                        </label>
                                         <label class="radio-inline">
                                            <input type="radio" class="radio" name="status" id="status2" value="2" > Tetap
                                        </label>
                                         <label class="radio-inline">
                                            <input type="radio" class="radio" name="status" id="status3" value="3" > KHT
                                        </label>
                                    </td>
                                    
                                </tr>
                        
                                <tr>
                                     <td>Period kontrak</td> 
                                     <td colspan="3"> : 
                                          <input type="input"  class="form-control date" placeholder="mulai" style="width:130px;display:inline"; name="mulaikontrak" id="mulaikontrak" value="">
                                          <input type="input"  class="form-control date" placeholder="akhir" style="width:130px;display:inline"; name="akhirkontrak" id="akhirkontrak" value="">
                                     </td>
                                </tr>
                           
                                <tr>
                                     <td>Tempat Lahir</td> 
                                     <td colspan="6">: 
                                         <input type="input" class="form-control text"  style="width:250px;display:inline"; name="tempatlahir" id="tempatlahir">
                                         /
                                         <input type="input" class="form-control date"  style="width:120px;display:inline"; name="tgllahir" id="tgllahir" value="">

                                    </td>
                                </tr>
                          
                                <tr>
                                     <td>Jenis Karyawan</td>  
                                     <td colspan="3">: 
                                        <label class="radio-inline">
                                            <input type="radio" class="radio" name="jeniskelamin" id="jeniskelamin1" value="1" checked > Laki - Laki
                                        </label>
                                         <label class="radio-inline">
                                            <input type="radio"class="radio"  name="jeniskelamin" id="jeniskelamin2" value="2" > Perempuan
                                        </label>
                                    </td>
                                  
                                </tr>
                            
                                 <tr>
                                     <td>Email</td> 
                                     <td colspan="3">: 
                                         <input type="input" class="form-control text"  style="width:250px;display:inline"; name="email" id="email">
                                         
                                    </td>
                                </tr>
                        

                        </table>
  </div>    
  

</body>
</html>