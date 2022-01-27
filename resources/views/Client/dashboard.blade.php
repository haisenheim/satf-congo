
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
                    <?php $item = $unit['item']; $tab = explode('-',$item['nm']); $str = isset($tab[1])?trim($tab[1]):0; $capa = explode(" ",$str); $cp = isset($capa[0])?trim($capa[0]):0;  ?>

                    <input type="hidden" class="unit_id" value="{{$item['id']}}">
                    <div class="col-md-3">
                        <a href="/client/item/{{ $item['id'] }}">
                        <div class="card">
                            <div data-id="{{$item['id']}}" data-volume = {{ $cap}} class="card-body item">
                                <img height="45" src="https://hst-api.wialon.com{{ $item['uri'] }}" alt="">
                                <h6>{{ $item['nm'] }}</h6>
                                <p class="param">IGNITION ON/OFF: <span class="p-1"></span></p>
                                <p class="param">NIVEAU DE CARBURANT : <span class="p-2"></span></p>
                                <p class="param">TENSION D'ALIMENTATION : <span class="p-3"></span></p>
                                <p class="param">TENSION D'ALIMENTATION BAT. Int. : <span class="p-4"></span></p>
                                <p class="param">GE ALLUME/ETEINT : <span class="p-5"></span></p>
                                <p class="param">SIGNAL GSM : <span class="p-6"></span></p>
                                <p class="param">TEMPERATURE : <span class="p-7"></span></p>
                                <p class="param">NIVEAU DE BATTERIE SONDE B2T : <span class="p-8"></span></p>

                            </div>
                        </div>
                        </a>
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

        $.ajax({
            url:'/client/item/get_last_params/'+_id,
            dataType:'json',
            type:'get',
            success: function(data){
                 var elt = Object.entries(data);
                for(var i in elt){
                     //result.push(elt[i]);
                    // console.log(i + " : " );
                    console.log(elt[i]);
                    item.find('.p-'+elt[i][0]).text(elt[i][1]);
                 }

            },
            error: function(){
                console.log('something went wrong !!!');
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
