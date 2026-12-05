<!Doctype HTML>
<html lang="en">

<head>

  <title>PT. CIPUTRA PLANTATION INDONESIA</title>

  <meta name="viewport" content="initial-scale=1.0, user-scalable=no" />



  <style>

  html { height: 100% }

  body { height: 100%; margin: 0; padding: 0;}

  .container {
      height:100%;
      float:left;
  }

  #map { height: 100%;width:80%;float: left; }
  #fill{
     width:100%;
    height:100%;
    min-height:100%;
  }
  #navigation { height: 100%;width:20%;float: left;background-color:#ccc;padding:10px; }
  .info {
  padding: 6px 8px;
  font: 14px/16px Arial, Helvetica, sans-serif;
  background: white;
  background: rgba(255,255,255,0.8);
  box-shadow: 0 0 15px rgba(0,0,0,0.2);
  border-radius: 5px;
  }
  .info h4 {
    margin: 0 0 5px;
    color: #777;
  }
  .legend {
    line-height: 18px;
    color: #555;
  }
  .legend i {
    width: 18px;
    height: 18px;
    float: left;
    margin-right: 8px;
    opacity: 0.7;
  }.legend {
    line-height: 18px;
    color: #555;
  }
  .legend i {
    width: 18px;
    height: 18px;
    float: left;
    margin-right: 8px;
    opacity: 0.7;
  }

   #Lcontainer {
    display: table;
    }

  #Lrow  {
    display: table-row;
    }

  #Lleft, #Lright, #Lmiddle {
    display: table-cell;
    padding-right:5px;
    }
  </style>
  <link href="<?php echo base_url();?>bootstrap/css/bootstrap.min.css" rel="stylesheet">  
  <link href="<?php echo base_url();?>css/leaflet.css" rel="stylesheet">
  <script src="<?php echo base_url();?>js/jquery.min.js"></script>
  <script src="<?php echo base_url();?>bootstrap/js/bootstrap.min.js"></script>  
  <script src="<?php echo base_url();?>js/leaflet.js"></script>
  <script src="<?php echo base_url();?>js/leaflet.print.js"></script>
  <link href="<?php echo base_url();?>css/leaflet.print.css" rel="stylesheet">
  <script src='//api.tiles.mapbox.com/mapbox.js/plugins/leaflet-image/v0.0.4/leaflet-image.js'></script>
  <script src="http://www.mapquestapi.com/sdk/leaflet/v2.s/mq-map.js?key=9UG0wyJ9SZ2hDk8P0dT3Cw0hzSG0eSxv"></script>
  <script type="text/javascript">

  function initialize(){

    //get geojson
    var url = '<?php echo site_url("map/shpBlock"); ?>';      
    var param_ilok ='nama_shp=ilok_<?php echo $kode_pt;?>';  
    var param_grl ='nama_shp=grl_<?php echo $kode_pt;?>';  
    var param_tanam ='nama_shp=Batas_Blok_Nasal';  
    var param_lc ='nama_shp=lc_<?php echo $kode_pt;?>';  
    $.ajax({
       url: url,
       type: 'POST',   
       data:param_ilok,
       dataType: "json",
       success: function(response) {  
        data=response;
        ilok = L.geoJson(data,{style:styleIlok}).addTo(map);
        $.ajax({
           url: url,
           type: 'POST',   
           data:param_grl, 
           dataType: "json",
           success: function(response) {    
            data=response;
            grl = L.geoJson(data,{style:style, onEachFeature: onEachFeature}).addTo(map);     
            $.ajax({
               url: url,
               type: 'POST',   
               data:param_lc, 
               dataType: "json",
               success: function(response) { 
                data=response;
                lc = L.geoJson(data,{style:styleLc, onEachFeature: onEachFeature}).addTo(map);  
                $.ajax({
                  url: url,
                  type: 'POST',   
                  data:param_tanam, 
                  dataType: "json",
                  success: function(response) { 
                    data=response;
                    tanam = L.geoJson(data,{style:styleTanam, onEachFeature: onEachFeature}).addTo(map);     
                  }
                });   
              }
            });
          }
        }); 
      }
    });
    

    map=L.map('map', {
     //base map menggunakan mapQuest
     layers: MQ.mapLayer(),
     //lokasi peta ketika awal ditampilkan
     center: [<?php echo $lang;?>],
     //tingkat zoom
     zoom: 14
    });
    L.control.layers({
     'Road Map': MQ.mapLayer(),
     'Satellite': MQ.satelliteLayer(),
     'Hybrid': MQ.hybridLayer()
    }).addTo(map);

    function getColor(d) {
      var penampung = <?php echo json_encode($blok);?> ;
      return (jQuery.inArray(d, penampung ) != '-1') ? 'blue' :
                             'green';
    }

    function getLineColor(d) {
      var penampung = <?php echo json_encode($blok);?> ;
      return (jQuery.inArray(d, penampung ) != '-1') ? 'red' :
                             '#000000';
    }

    function style(feature) {
        return {
            // fillColor: getColor(feature.properties.BLOK),
            fillColor : 'blue',
            weight: 2,
            opacity: 1,
            color: getLineColor(feature.properties.BLOK),
            dashArray: '0',
            fillOpacity: 0.7
        };
    }

    function styleIlok(feature) {
        return {
           
            weight: 5,
            opacity: 1,
            color: '#000000',
            dashArray: '5',
            fillOpacity: 0
        };
    }

    function styleTanam(feature) {
        return {
            fillColor : 'green',
            weight: 1,
            opacity: 1,
            color: '#000000',
            dashArray: '0',
            fillOpacity: 0.7        
          };
    }

    function styleLc(feature) {
        return {
            fillColor : 'yellow',
            weight: 1,
            opacity: 1,
            color: '#000000',
            dashArray: '0',
            fillOpacity: 0.7        
          };
    }

    last_e='';
    function highlightFeature(e) {

        if (last_e != ''){
          var layer = last_e;
          layer.setStyle({
              weight: 2,
              color: getLineColor(last_e.feature.properties.BLOK),
              dashArray: '',
              fillOpacity: 0.7
          });
        }
        
        var layer = e.target;
        layer.setStyle({
            weight: 5,
            color: '#666',
            dashArray: '',
            fillOpacity: 0.7
        });

        if (!L.Browser.ie && !L.Browser.opera) {
            layer.bringToFront();
        }
      info.update(layer.feature.properties);
      last_e = e.target;
    }

    function resetHighlight(e) {
        geojson.resetStyle(e.target);
        info.update();
    }

    function zoomToFeature(e) {
      
      map.fitBounds(e.target.getBounds());
    }

    function onEachFeature(feature, layer) {
        layer.on({
            click: highlightFeature
        });
    }

    
    var info = L.control();

    info.onAdd = function (map) {
        this._div = L.DomUtil.create('div', 'info'); // create a div with a class "info"
        this.update();
        return this._div;
    };

    // method that we will use to update the control based on feature properties passed
    info.update = function (props) {
    var html="<h4>Atribut</h4><table border='0'>";
      if (props){
        $.each(props, function (index, data) {
            html +="<tr><td>"+index+"<td><td>: "+data+"<td></tr>";
        })
       }
        this._div.innerHTML = html;
    };

    info.addTo(map);
   
   
  }


  $(document).ready(function() {
    $(document).on('click',"input[id^='chk-']" ,function() {
      $('#Lcontainer input:checkbox').each(function(){    
          var id = this.value;        
          if(this.checked){
              if (id == '1'){
                  map.addLayer(ilok);
              }else if (id == '2'){
                  map.addLayer(grl);
              }else if (id == '3'){
                  map.addLayer(tanam);
              }else if (id == '4'){
                  map.addLayer(lc);
              }

          }else{

            if (id =='1'){
                map.removeLayer(ilok);
            }else if (id == '2'){
                map.removeLayer(grl);
            }else if (id == '3'){
                map.removeLayer(tanam);
            }else if (id == '4'){
                  map.removeLayer(lc);
              }
          }
      });
    });
  });
  </script>

 </head>

 <body onload="initialize()">

  <div id="map" >
  </div>
  <div id="navigation">
      <button id="print" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;">Print</button>
      <div class="col-lg-12">
        <h4><?php echo $site_name[0]->nama_pt;?></h4>
      </div>
      <div class="col-lg-12" >
          &nbsp;
      </div>
      <div class="col-lg-12" >
        Keterangan : 
      </div>
      <div class="col-lg-12" >
              </div>
      <?php 
        for ($i=0; $i < count($blok); $i++) { ?> 
          <div class="col-lg-4  " style="background-color:blue;margin-left:15px;" >
            &nbsp;
          </div>
          <div class="col-lg-7" >
              <?php echo $blok[$i];?>
          </div>
          <?php          
        }
      ?>
      <div class="col-lg-12" >
        <h4>Legend</h4>  
        <div id="Lcontainer">  
          <div id="Lrow">
            <div id="Lleft">
              <input type="checkbox" id="chk-ilok" value="1" name="chk-ilok" checked>                          
            </div>
            <div id="Lright">
              Ijin lokasi                          
            </div>      
          </div>
          <div id="Lrow">
            <div id="Lleft">
              <input type="checkbox" id="chk-grl" value="2" name="chk-grl" checked>                          
            </div>
            <div id="Lright">
              Pembebasan Lahan                        
            </div>      
          </div>
          <div id="Lrow">
            <div id="Lleft">
              <input type="checkbox" id="chk-tanam" value="3" name="chk-tanam" checked>                          
            </div>
            <div id="Lright">
              Tanam                         
            </div>      
          </div>
          <div id="Lrow">
            <div id="Lleft">
              <input type="checkbox" id="chk-lc" value="4" name="chk-lc" checked>                          
            </div>
            <div id="Lright">
              Land Clearing                        
            </div>      
          </div>
        </div>
      </div>    
  </div>
<div id="images"></div>
</body>

</html>
