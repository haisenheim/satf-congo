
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
                    <?php $item = $unit['item']; ?>
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body">
                                <img height="45" src="https://hst-api.wialon.com{{ $item['uri'] }}" alt="">
                                <h6>{{ $item['nm'] }}</h6>
                            </div>
                        </div>
                    </div>
            @endforeach
        </div>
  </div>
@endsection
