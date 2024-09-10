
@extends('layouts.client')

@section('content-header')
<div class="row mb-2">
    <div class="col-sm-6">

    </div><!-- /.col -->
</div><!-- /.row -->
@endsection

@section('content')
@csrf
  <div class="container-fluid">
      <div style="display:flex; flex-wrap: wrap" class="d-flex">
        @foreach ($units as $unit)
            <?php $item = $unit['item'] ?>
                <input type="hidden" class="unit_id" value="{{$item['id']}}">
                    @if($item['id']!=23387040)
                    <div style="width: 280px; margin-left:10px;" class="">
                      {{--   <a href="/client/item/{{ $item['id'] }}">  --}}
                        <div class="card">
                            <div class="card-header item-header">
                                <h6 style="font-size: 1vw;" class="card-title">{{ $item['nm'] }}</h6>
                            </div>
                            <div data-id="{{$item['id']}}"  data-name="{{ $item['nm'] }}" style="padding: 0.5rem 1rem;" class="card-body item">
                                <div style="display:flex; justify-content: space-between;" class="">
                                    <div class="">
                                        <div style="height:85px; width:85px; margin:5px;" class="card rsv-1">
                                            <div style="display: table" class="card-body text-center percent-block">
                                                <span style="font-weight: bold; font-size:15px; color:#FFFFFF; display: table-cell;vertical-align: middle;" class="percent">-</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="">
                                        <div style="height:85px; width:85px; display:none; margin:5px;" class="card rsv-2">
                                            <div style="display: table" class="card-body text-center percent-block-2">
                                                <span style="font-weight: bold; font-size:15px; color:#FFFFFF; display: table-cell;vertical-align: middle;" class="percent-2">-</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <div class="">
                                        <p style="display: none" class="param">IGNITION ON/OFF: <span class="p-1"></span></p>
                                        <p class="param eau_ge"><span  class="ge badge" style="color: #FFFFFF"></span></p>

                                        <p class="param">TENS. ALIM. : <span class="pm-3 tension-alim"></span><span style="font-weight: bold">V</span></p>

                                        <div style="display: flex; justify-content: space-between">
                                            <div>
                                                <fieldset>
                                                    <legend>reservoir 1</legend>
                                                    <div>
                                                        <p class="param">NIV. CARB. : <span class="pm-2 niv-carb"></span><span style="font-weight: bold">L</span></p>
                                                        <p class="param">VOL. A PRE. : <span class="pm-2 vol-prev"></span><span style="font-weight: bold">L</span></p>
                                                    </div>
                                                </fieldset>
                                            </div>
                                            <div style="display: none" class="rsv-2">
                                                <fieldset>
                                                    <legend>reservoir 2</legend>
                                                    <div>
                                                        <p class="param">NIV. CARB. : <span class="pm-2 niv-carb-2"></span><span style="font-weight: bold">L</span></p>
                                                        <p class="param">VOL A PRE. : <span class="pm-2 vol-prev-2"></span><span style="font-weight: bold">L</span></p>
                                                    </div>
                                                </fieldset>
                                            </div>
                                        </div>
                                        <p style="display: none" class="param">TENS. ALIMENTATION BAT. Int. : <span class="pm-4"></span></p>

                                        <p style="display: none" class="param">SIGNAL GSM : <span class="pm-6"></span></p>
                                        <p style="display: none" class="param">TEMPERATURE : <span class="pm-7"></span></p>
                                        <p style="display: none" class="param">NIVEAU DE BATTERIE SONDE B2T : <span class="pm-8"></span></p>
                                        <p style="margin: 12px 0 1px 0px; font-size:13px; font-weight:700; text-align:center;" class="lt"></p>
                                    </div>

                                </div>
                            </div>
                        </div>
                        {{-- </a> --}}
                    </div>
                    @endif
          @endforeach
      </div>
  </div>

  <style>
      .param{
          font-size: 11px;
          color:#555;
      }
      .param span{
          font-size: 13px;
          color: #143b02;
      }

      .item p{
          margin-bottom:0
      }
  </style>

@endsection

@section('scripts')
<script>

function msg(text) { $("#log").prepend(text + "<br/>"); }

function getUnitData(id){
    var sess = wialon.core.Session.getInstance(); // get instance of current Session
	var unit = sess.getItem(id); // get unit by id
	var sens = unit.getSensors(); // get unit's sensors
	for(var i in sens){
        $("#sensors").append("<option value='" + sens[i].id + "'>" + sens[i].n + "</option>");
        console.log(sens[i]);
    }
}


function fd(v){
    if(v<10){
        return "0" + v;
    }else{
        return v;
    }
}

function convertTimestampToDate(tm){
    let unix_timestamp = tm;

// Create a new JavaScript Date object based on the timestamp
// multiplied by 1000 so that the argument is in milliseconds, not seconds
var date = new Date(unix_timestamp * 1000);
console.log(date);
// Hours part from the timestamp
var hours = date.getHours();

// Minutes part from the timestamp
var minutes = "0" + date.getMinutes();

// Seconds part from the timestamp
var seconds = "0" + date.getSeconds();
var day = date.getDay();
var month = date.getMonth();
var year = date.getFullYear();

var _dt = day + "/" + month + "/" + year;

// Will display time in 10:30:23 format
var formattedTime = _dt + "  " + hours + ':' + minutes.substr(-2) + ':' + seconds.substr(-2);

//return formattedTime;
return date.toLocaleDateString() + "  " + date.toLocaleTimeString();
}

function getSensorData(){ // get and show information about selected Sensor
	//if(!$("#units").val()){ msg("Select unit"); return;} // exit if no unit selected
	//if(!$("#sensors").val()) return; // exit if no unit selected
	$('.item').each(function(){
        var item = $(this);
        var id = item.data('id');
        var sess = wialon.core.Session.getInstance(); // get instance of current Session
        var unit = sess.getItem(id); // get unit by id
        console.log(unit);
        //console.log(unit.$$user_lastMessage);
        var lt = convertTimestampToDate(unit.$$user_lastMessage.t);
        console.log(lt)
        item.find('.lt').text(lt);
        var sensors = unit.getSensors();
         // get unit's sensors
        var v1 = 0;
        var v2 = 0;
        var v22= 0;
        var v12 = 0;
        for(var i in sensors){
            //$("#sensors").append("<option value='" + sens[i].id + "'>" + sens[i].n + "</option>");
            var sens = unit.getSensor(sensors[i].id); // get sensor by id
            var result = unit.calculateSensorValue(sens, unit.getLastMessage());
            console.log(convertToSlug(sensors[i].n));
            console.log(sensors[i].n +"--"+result+sensors[i].m);

            //var ncb = 0;
            //vcv = 1;

  // volume a prevoir = volume-de-la-cuve - niveau-de-carburant-reservoir-1
  // % volume restant = (niveau-de-carburant-reservoir-1 / volume-de-la-cuve) * 100

            if(convertToSlug(sensors[i].n)==='niveau-de-carburant-reservoir-1'){
                item.find('.niv-carb').text(parseFloat(result).toFixed(0));
                v2 = parseFloat(result).toFixed(0);
            }
            if(convertToSlug(sensors[i].n)==='volume-de-la-cuve'){
                v1 = parseFloat(result).toFixed(0);
                //console.log("Volume de la cu" v1)
            }

            if(convertToSlug(sensors[i].n)==='volume-de-la-cuve-2'){
                v12 = parseFloat(result).toFixed(0);
            }

            if(convertToSlug(sensors[i].n)==='niveau-de-carburant-reservoir-2'){
                item.find('.rsv-2').show();
                //item.find('.niv-carb').text(parseFloat(result).toFixed(0));
                item.find('.niv-carb-2').text(parseFloat(result).toFixed(0));
                v22 = parseFloat(result).toFixed(0);
            }


            if(convertToSlug(sensors[i].n)==='tension-dalimentation'){
                item.find('.tension-alim').text(parseFloat(result).toFixed(0));
            }
           // ge-allumteint if(convertToSlug(sensors[i].n)==='indice-capteur'&&result===1){
                if(convertToSlug(sensors[i].n)==='capteur-detection-eau'&&result===0){
                    item.find('.eau_ge').html('<span style="font-size:11px">CAPTEUR D\'EAU: </span><span style="color:#FFF" class="badge badge-success">Pas d’eau</span>');
                }
                if(convertToSlug(sensors[i].n)==='capteur-detection-eau'&&result===1){
                    item.find('.eau_ge').html('<span style="font-size:11px">CAPTEUR D\'EAU: </span><span style="color:#FFF" class="badge badge-danger">Eau détectée</span>');
                }

                if(convertToSlug(sensors[i].n)==='ge-allumteint'&&result===1){
                    item.find('.eau_ge').html('<span style="font-size:11px">GE: </span><span style="color:#FFF" class="badge badge-success">allumé</span>');
                }
                if(convertToSlug(sensors[i].n)==='ge-allumteint'&&result===0){
                    item.find('.eau_ge').html('<span style="font-size:11px">GE: </span><span style="color:#FFF" class="badge badge-danger">éteint</span>');
                }

           //vol-prev }

            if(v1>0){
                var val = parseFloat(result).toFixed(0);
                var val = v2/v1*100;
                var col = getColors(val);
                item.find('.percent').text(col.r);
                item.find('.percent-block').css({'background-color':col.b});
                item.parent().find('.item-header').css({'background':col.b, 'color':'#FFF'});
            }

            if(v12>0){
                var val = parseFloat(result).toFixed(0);
                var val = v22/v12*100;
                var col = getColors(val);
                item.find('.percent-2').text(col.r);
                item.find('.percent-block-2').css({'background-color':col.b});
                //item.parent().find('.item-header-2').css({'background':col.b, 'color':'#FFF'});
            }

            if(convertToSlug(sensors[i].n)==='volume-restant'){
                var val = parseFloat(result).toFixed(0);
                var col = getColors(val);
                item.find('.percent').text(col.r);
                item.find('.percent-block').css({'background-color':col.b});
                item.parent().find('.item-header').css({'background':col.b, 'color':'#FFF'});
            }
        }
        item.find('.vol-prev').text(v1-v2);
        item.find('.vol-prev-2').text(v12-v22);
        console.log('----------------Fin de section ------------------------');

    });


    function convertToSlug(Text) {
        return Text.toLowerCase()
                    .replace(/ /g, '-')
                    .replace(/[^\w-]+/g, '');
    }

    function getColors(value){
        var r = parseFloat(value)>100?100:parseFloat(value);
        var ret = {};
        if(r>= 0 && r<25){
            ret = {'b':'#ff4444','f':'#cc0000','r':r.toFixed(0)+' %'}
            //console.log('rouge');
        }
        if(r>= 25 && r<50){
            ret = {'b':'#ffbb33','f':'#ff8800','r':r.toFixed(0)+' %'}
           // console.log('jaune');
        }
        if(r>= 50 && r<=100){
            ret = {'b':'#00c851','f':'#007e33','r':r.toFixed(0)+' %'}
            //console.log('vert');
        }
        return ret;
    }

	//var sens = unit.getSensor( $("#sensors").val() ); // get sensor by id
	// calculate sensor value
	//var result = unit.calculateSensorValue(sens, unit.getLastMessage());
	//if(result == -348201.3876) result = "N/A"; // compare result with invalid sensor value constant
	// print result message
	//msg("Value of "+ unit.getName() +" <b>'"+ sens.n +"'</b> sensor ("+ sens.t +"): "+ result + " ("+ sens.m +")");
}

function init() { // Execute after login succeed
	var sess = wialon.core.Session.getInstance(); // get instance of current Session
	// flags to specify what kind of data should be returned
	var flags = wialon.item.Item.dataFlag.base |
	            wialon.item.Unit.dataFlag.sensors |
	            wialon.item.Unit.dataFlag.lastMessage;
	sess.loadLibrary("unitSensors"); // load Sensor Library
	sess.updateDataFlags( // load items to current session
	    [{type: "type", data: "avl_unit", flags: flags, mode: 0}], // Items specification
    	function (code) { // updateDataFlags callback
		    if (code) { msg(wialon.core.Errors.getErrorText(code)); return; } // exit if error code
/*
		    var units = sess.getItems("avl_unit"); // get loaded 'avl_unit's items
		    if (!units || !units.length){ msg("No units found"); return; } // check if units found

		    for(var i=0; i<units.length; i++) // construct Select list using found units
			    $("#units").append("<option value='"+ units[i].getId() +"'>"+ units[i].getName() +"</option>");
 */
		    getSensors(); // get Sensors for currently selected unit
            // bind actions to selects
		    $("#units").change( getSensors );
		    $("#sensors").change( getSensorInfo );

            getSensorData();
            setInterval(
            ()=>{
                getSensorData();
            },30000);
	});
}

function getSensors(){ // construct sensors Select list for selected unit
	if(!$("#units").val()){ msg("Select unit"); return;} // exit if no unit selected
	$("#sensors").html("<option></option>"); // add first empty element
	var sess = wialon.core.Session.getInstance(); // get instance of current Session
	var unit = sess.getItem( $("#units").val() ); // get unit by id
	var sens = unit.getSensors(); // get unit's sensors
	for(var i in sens){
        $("#sensors").append("<option value='" + sens[i].id + "'>" + sens[i].n + "</option>");
        //console.log(sens[i]);
    } // construct select list

}

function getSensorInfo(){ // get and show information about selected Sensor
	if(!$("#units").val()){ msg("Select unit"); return;} // exit if no unit selected
	if(!$("#sensors").val()) return; // exit if no unit selected
	var sess = wialon.core.Session.getInstance(); // get instance of current Session
	var unit = sess.getItem( $("#units").val() ); // get unit by id
	var sens = unit.getSensor( $("#sensors").val() ); // get sensor by id
	// calculate sensor value
	var result = unit.calculateSensorValue(sens, unit.getLastMessage());
	if(result == -348201.3876) result = "N/A"; // compare result with invalid sensor value constant
	// print result message
	msg("Value of "+ unit.getName() +" <b>'"+ sens.n +"'</b> sensor ("+ sens.t +"): "+ result + " ("+ sens.m +")");
}

// execute when DOM ready
$(document).ready(function () {
	msg("Trying to login");
	wialon.core.Session.getInstance().initSession("https://hst-api.wialon.com"); // init session
    // For more info about how to generate token check
    // http://sdk.wialon.com/playground/demo/app_auth_token
    // Token : b73b4f82d8c8ef7087c80bf2b094fc2c5ACC51C111CA25203A3D0563D904F07E8867DA1B
	wialon.core.Session.getInstance().loginToken("b73b4f82d8c8ef7087c80bf2b094fc2c5ACC51C111CA25203A3D0563D904F07E8867DA1B", "", // try to login
    function (code) { // login callback
        if (code){ msg(wialon.core.Errors.getErrorText(code)); return; } // exit if error code
		msg("Logged successfully"); init();
         // when login suceed then run init() function
	});
});

</script>
<style>
    fieldset{
        padding: 5px;
        margin: 1px 0;
    }
    legend{
        margin-bottom: 0;
    }
</style>
@endsection
