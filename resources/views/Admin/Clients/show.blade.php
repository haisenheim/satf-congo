
@extends('layouts.admin')

@section('content-header')
<div class="row mb-2">
    <div class="col-sm-6">
      <h1 class="m-0">{{ $client->name }}</h1>
    </div><!-- /.col -->
    <div class="col-sm-6">
      <ol class="breadcrumb float-sm-right">
        <li class="breadcrumb-item"><a href="#">Accueil</a></li>
        <li class="breadcrumb-item active">{{ $client->name }}</li>
      </ol>
    </div><!-- /.col -->
  </div><!-- /.row -->
@endsection

@section('content')
  <div class="row">
        <div class="col-md-4">

            <div class="">
                <ul class="list-inline pull-right">
                    <li class="list-inline-item">
                        <button data-target="#editFournisseur" data-toggle="modal" class="btn btn-xs btn-success"><i class="fa fa-edit" title="Modifier"></i></button>
                    </li>
                </ul>

            </div>
            <div style="margin:20px;" class="text-center">
                <img src="{{ $client->photo }}" alt="" style="border-radius:50%; width: 100px; height:100px; object-fit:cover" height="172" class="img-rounded">
            </div>
            <div class="card">
                <div class="card-body">
                    <h4><span class="label">TEL : </span><span class="value">{{ $client->phone }}</span></h4>
                    <h4><span class="label">EMAIL : </span><span class="value">{{ $client->email }}</span></h4>

                </div>
            </div>
        </div>


        <div class="col-md-8 col-sm-6">
            <div class="card">
               <div class="card-header">
                    <h3 class="card-title">UNITES</h3>
                    <ul class="list-inline pull-right">
                        <li class="list-inline-item">
                            <button data-target="#addUnit" data-toggle="modal" class="btn btn-xs btn-primary"><i class="fa fa-plus-circle" title="Ajouter une unite"></i></button>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                  <div class=""  role="tabpanel" aria-labelledby="custom-tabs-three-home-tab">
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm table-hover data-table">
                            <thead>
                                <tr>
                                    <th>OBJET</th>
                                    <th>Classe</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($client->unites as $carte)
                                    <tr>
                                        <td>{{ $carte->name}}</td>
                                        <td>{{ $carte->category?$carte->category->name:'-' }}</td>


                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                  </div>
                </div>
              </div>
          </div>
  </div>

  <div class="modal fade" id="editFournisseur">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">{{ $client->name }}</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form method="POST" enctype="multipart/form-data" action="/admin/fournisseurs/update">
        <div class="modal-body">
            @csrf
            <input type="hidden" name="id" value="{{ $client->id }}">
          <div class="row">
              <div class="col-md-8 col-sm-12">
                  <div class="form-group">
                      <input type="text" name="name" value="{{ $client->name }}" placeholder="Nom" class="form-control">
                  </div>
              </div>
              <div class="col-md-4 col-sm-12">
                <div class="form-group">
                    <input type="text" name="percent" value={{ $client->percent }} placeholder="Pourcentage" class="form-control">
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <input type="text" name="phone" value={{ $client->phone }}  placeholder="Telephone" class="form-control">
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label for="logo">LOGO</label>
                    <input type="file" class="form-control" name="logo">
                </div>
            </div>
          </div>
        </div>
        <div class="modal-footer justify-content-between">
          <button type="submit" class="btn btn-success btn-sm"> <i class="fa fa-save"></i> Enregistrer</button>
        </div>
        </form>
      </div>
      <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
  </div>
  <!-- /.modal -->

  <div class="modal fade" id="addUnit">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">NOUVELLE UNITE</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form method="POST" enctype="multipart/form-data" action="/admin/client/add/unit">
        <div class="modal-body">
            @csrf
            <input type="hidden" name="client_id" value="{{ $client->id }}">
          <div class="row">
              <div class="col-md-12 col-sm-12">
                  <div class="form-group">
                      <input type="text" name="name"  placeholder="Nom" class="form-control">
                  </div>
              </div>
            <div class="col-md-12 col-sm-12">
                <div class="form-group">
                    <input type="text" name="immatriculation"  placeholder="Immatriculation" class="form-control">
                </div>
            </div>
            <div class="col-md-12 col-sm-12">
                <div class="form-group">
                    <input type="text" name="sensor"  placeholder="Ref. Capteur" class="form-control">
                </div>
            </div>
            <div class="col-md-12 col-sm-12">
                <div class="form-group">
                    <select name="category_id" id="" class="form-control">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-12 col-sm-12">
                <div class="form-group">
                    <label for="logo">PHOTO</label>
                    <input type="file" class="form-control" name="photo">
                </div>
            </div>
          </div>
        </div>
        <div class="modal-footer justify-content-between">
          <button type="submit" class="btn btn-primary btn-sm"> <i class="fa fa-save"></i> Enregistrer</button>
        </div>
        </form>
      </div>
      <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
  </div>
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
