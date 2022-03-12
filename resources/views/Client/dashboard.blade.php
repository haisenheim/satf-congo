
@extends('layouts.client')

@section('content-header')
<div class="row mb-2">
    <div class="col-sm-6">
      <h1 class="m-0">TABLEAU DE BORD</h1>
    </div><!-- /.col -->
  </div><!-- /.row -->
@endsection

@section('content')
  <div class="container-fluid">
        <div class="row">
            @foreach ($units as  $unit)
                    <?php $item = $unit['item']; $tab = explode('-',$item['nm']); $str = trim(end($tab)); $capa = explode(" ",$str); $cp = isset($capa[0])?trim($capa[0]):0;  ?>

                    <input type="hidden" class="unit_id" value="{{$item['id']}}">
                    <div class="col-md-3 col-lg-2">
                      {{--   <a href="/client/item/{{ $item['id'] }}">  --}}
                        <div class="card">
                            <div class="card-header">
                                <h6 style="font-size: 1vw;" class="card-title">{{ $item['nm'] }}</h6>
                            </div>
                            <div data-id="{{$item['id']}}" data-volume = {{$cp}} data-name="{{ $item['nm'] }}" class="card-body item">
                                <div class="row">
                                    <div class="col-md-6 col-lg-6 col-sm-12">
                                        <img height="75" src="https://hst-api.wialon.com{{ $item['uri'] }}" alt="">
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-12">
                                        <div style="height:85px; width:85px;" class="card">
                                            <div style="display: table" class="card-body text-center percent-block">
                                                <span style="font-weight: bold; font-size:20px; color:#FFFFFF; display: table-cell;vertical-align: middle;" class="percent">-</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12">
                                        <p style="display: none" class="param">IGNITION ON/OFF: <span class="p-1"></span></p>
                                        <p class="param eau_ge">GE A/E : <span  class="ge badge" style="color: #FFFFFF"></span></p>

                                        <p class="param">TENS. ALIM. : <span class="pm-3 tension-alim"></span><span style="font-weight: bold">V</span></p>
                                        <p class="param">NIV. CARBURANT : <span class="pm-2 niv-carb"></span><span style="font-weight: bold">L</span></p>
                                        <p style="display: none" class="param">TENS. ALIMENTATION BAT. Int. : <span class="pm-4"></span></p>

                                        <p style="display: none" class="param">SIGNAL GSM : <span class="pm-6"></span></p>
                                        <p style="display: none" class="param">TEMPERATURE : <span class="pm-7"></span></p>
                                        <p style="display: none" class="param">NIVEAU DE BATTERIE SONDE B2T : <span class="pm-8"></span></p>
                                    </div>

                                </div>
                            </div>
                        </div>
                        {{-- </a> --}}
                    </div>
            @endforeach
        </div>
        @csrf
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
  </style>

@endsection

@section('scripts')
<script>

    $( document ).ready(function() {

        setInterval(
            ()=>{

        $('.item').each(function(){
            var item = $(this);
            var _id = $(this).data('id');
           // console.log(item.data('name'));
        $.ajax({
            url:'/client/item/get_last_params/'+_id,
            dataType:'json',
            type:'get',
            success: function(data){
                  //console.log(data);
                 var elt = Object.entries(data);
                 console.log(item.data('name')+'-'+_id);
                 console.log(elt);
                 if(elt[6]!==undefined){
                    var colr = getColors(elt[6][1]);
                 }else{
                    var colr = getColors(0);
                 }

                 item.parent().css({'background':'#ffffff'});
                 item.find('.percent-block').css({'background':colr.b});
                 //item.find('.percent').text(colr.r);
                 item.find('.percent').text(elt[6]!==undefined?parseFloat(elt[6][1]).toFixed(0):'-');
                 item.find('.percent').css({'color':'#FFFFFF'});
                 item.parent().find('.card-header').css({'color':'#FFFFFF','background':colr.b});

                 /*for(var i in elt){
                     //console.log(i);
                    item.find('.pm-'+elt[i][0]).text(parseFloat(elt[i][1]).toFixed(0));
                    item.find('.pm-'+elt[i][0]).css({'color':'#333333','font-weight':'bold'});
                    if(elt[i][0]==5){
                        if(elt[i][1]==0){
                            item.find('.pm-5').text("éteint");
                            item.find('.pm-5').addClass('badge-danger');
                        }else{
                            item.find('.pm-5').text("allumé");
                            item.find('.pm-5').addClass('badge-success');
                        }
                        item.find('.pm-5').css({'color':'#FFFFFF','font-weight':'bold'});

                    }
                 }*/
                 if(elt[8]!==undefined){
                 if(elt[8][1]==2){
                   // $('.eau_ge').html('GE A/E : <span id="'+ _id +'_ge" data-value="'+elt[2][1]+'" class="ge badge" style="color: #FFFFFF"></span>');

                    if(elt[4][1]==0){
                        $('#'+_id+'_ge').text("éteint");
                        $('#'+_id+'_ge').addClass('badge badge-danger');
                    }
                    else{
                        $('#'+_id+'_ge').text("allumé");
                        $('#'+_id+'_ge').addClass('badge badge-success');
                    }
                }
                if(elt[8][1]==1){
                   // $('.eau_ge').html('Capteur EAU : <span id="'+ _id +'_eau" data-value="'+elt[2][1]+'" class="eau badge" style="color: #FFFFFF"></span>');

                    if(elt[4][1]==0){
                    $('#'+_id+'_eau').text("Pas d'eau");
                    $('#'+_id+'_eau').addClass('badge badge-success');
                    }
                    else{
                        $('#'+_id+'_eau').text("Eau detectée");
                        $('#'+_id+'_eau').addClass('badge badge-danger');
                    }
                }
                }

                item.find('.niv-carb').text(parseFloat(elt[1][1]).toFixed(0));
                item.find('.tension-alim').text(parseFloat(elt[2][1]).toFixed(0));
            },
            error: function(){
                console.log('something went wrong !!!');
            }
        });

        $('.ge').each(function(){
            var value = $(this).data('value');
            console.log('after ajax');
            if(value==0){
                $(this).text("éteint");
                $(this).addClass('badge badge-danger');
            }
            else{
                $(this).text("allumé");
                $(this).addClass('badge badge-success');
            }
        });

        $('.eau').each(function(){
            var value = $(this).data('value');
            console.log('after ajax');
            if(value==0){
                $(this).text("Pas d'eau");
                $(this).addClass('badge badge-success');
            }
            else{
                $(this).text("Eau");
                $(this).addClass('badge badge-danger');
            }
        });

            /*for(var elt in result){
                item.find('.p-'+elt).text(result[elt]);
                console.log(elt +" : "+result[elt]);
            }*/


        });
                },
        30000);
    });

    function getColors(value){
       // var m = parseFloat(max);
       // var vol = parseFloat(value);
        //var r = vol/m * 100;
        var r = parseFloat(value)>100?100:parseFloat(value);
        //console.log('-------------');
        //console.log("max : "+m);
        //console.log("valeur : "+vol);
        //console.log("porcentage : "+r);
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

    function getData(_id){

        var result;
        $.ajax({
            url:'/client/item/get_last_params/'+_id,
            dataType:'json',
            type:'get',
            //data:{id:_id,_token:$("input[name='_token']").val()},
            success: function(data){
                 var elt = Object.entries(data);
                 //console.log(elt);
                for(var i in elt){
                     result.push(elt[i]);
                    // console.log(i + " : " );
                     //console.log(elt[i]);
                 }

            },
            error: function(){
                console.log('something went wrong !!!');
            }
        });
        //console.log("result after ajax : ")
        //console.log(result);
        return result;
    }

</script>
@endsection
