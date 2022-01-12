
@extends('layouts.admin')



@section('content-header')
<div class="row mb-2">
    <div class="col-sm-6">
      <h1 class="m-0">{{ $group['nm'] }}</h1>
    </div><!-- /.col -->
    <div class="col-sm-6">
      <ol class="breadcrumb float-sm-right">
        <li class="breadcrumb-item"><a href="#">Accueil</a></li>
        <li class="breadcrumb-item active">{{ $group['nm'] }}</li>
      </ol>
    </div><!-- /.col -->
  </div><!-- /.row -->
@endsection

@section('content')
  <div class="row">
        <div class="col-md-4">


            <div class="card">
                <div class="card-body">
                    <div style="margin:20px;" class="text-center">
                        <img src="https://hst-api.wialon.com{{ $group['uri'] }}" alt="" style="border-radius:50%; width: 100px; height:100px; object-fit:cover" height="172" class="img-rounded">
                    </div>
                    <h5>GROUPE : {{ $group['nm']   }}</h5>
                    <h6>{{ number_format( count($group['u']),0,',','.' )}} UNITE(S)</h6>
                </div>
            </div>
        </div>


        <div class="col-md-8 col-sm-6">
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


  <!-- /.modal -->
  <style>
      .label{
          font-size: 0.8rem;
          font-weight: 600;
      }
      .value{
          font-size: 0.9rem;
          font-weight: 800;
          color: #777777
      }
  </style>

@endsection
