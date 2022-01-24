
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
           {{--  @foreach ($units as  $unit)
                    <?php //$item = $unit['item']; ?>
                    <input type="hidden" class="unit_id" value="{{$item['id']}}">
                    <div class="col-md-3">
                        <a href="/client/item/{{ $item['id'] }}">
                        <div class="card">
                            <div class="card-body">
                                <img height="45" src="https://hst-api.wialon.com{{ $item['uri'] }}" alt="">
                                <h6>{{ $item['nm'] }}</h6>
                            </div>
                        </div>
                        </a>
                    </div>
            @endforeach --}}
        </div>
  </div>


@endsection

@section('scripts')
<script>

    $( document ).ready(function() {
        console.log( "ready!" );
        setTimeout(()=>{console.log('Doc is ready!')},1000);
    });

    window.setTimeout(()=>{
    console.log('1 second passed!');}, 1000);
</script>
@endsection
