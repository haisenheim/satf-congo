
@extends('layouts.admin')

@section('content-header')
<div class="row mb-2">
    <div class="col-sm-6">
      <h1 class="m-0">GROUPES D'UNITES</h1>
    </div><!-- /.col -->
    <div class="col-sm-6">
      <ol class="breadcrumb float-sm-right">
        <li class="breadcrumb-item"><a href="#">Accueil</a></li>
        <li class="breadcrumb-item active">GROUPES</li>
      </ol>
    </div><!-- /.col -->
  </div><!-- /.row -->
@endsection

@section('content')
  <div class="">
        <div class="">

            <div class="">
                <div class="row">
                    @foreach ($groups as  $group)
                        <div class="col-md-3 col-sm-12">
                        <a href="/admin/group/{{ $group['id'] }}">
                            <div class="card">
                                <div class="card-body">
                                    <img height="60" src="https://hst-api.wialon.com{{ $group['uri'] }}" alt="">
                                </div>
                                <div class="card-footer">
                                    <div style="display: flex; flex-direction:row; justify-content: space-between">
                                        <div>
                                            <h6 style="color: #555" class="text-bold">{{ $group['nm'] }}</h6>
                                        </div>
                                        <div>
                                            <span class="badge {{ count($group['u'])?'badge-info':'badge-danger' }} ">{{ number_format( count($group['u']),0,',','.' )}}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                        </div>
                    @endforeach
                </div>


            </div>
        </div>
  </div>

@endsection
