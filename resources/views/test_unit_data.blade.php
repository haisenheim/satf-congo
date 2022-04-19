
@extends('layouts.client')

@section('content-header')
<div class="row mb-2">
    <div class="col-sm-6">
      <h1 class="m-0">UNITES</h1>
    </div><!-- /.col -->
    <div class="col-sm-6">
      <ol class="breadcrumb float-sm-right">
        <li class="breadcrumb-item"><a href="#">Accueil</a></li>
        <li class="breadcrumb-item active">Unites</li>
      </ol>
    </div><!-- /.col -->
  </div><!-- /.row -->
@endsection

@section('content')
  <div class="">
        <div class="card card-light">

            <div class="card-body">
                <ul class="list-unstyled">
                    @foreach ($units as $unit )
                        <li><a href="/get/unit/data/{{ $unit['item']['id'] }}">{{ $unit['item']['nm'] }}</a></li>
                    @endforeach
                </ul>

            </div>
        </div>
  </div>
  <!-- /.modal -->
@endsection
