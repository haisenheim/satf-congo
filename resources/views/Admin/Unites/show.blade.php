
@extends('layouts.admin')

@section('content-header')
<div class="row mb-2">
    <div class="col-sm-6">
      <h1 class="m-0">{{ $unite->name }}</h1>
    </div><!-- /.col -->
    <div class="col-sm-6">
      <ol class="breadcrumb float-sm-right">
        <li class="breadcrumb-item"><a href="#">Accueil</a></li>
        <li class="breadcrumb-item active">{{ $unite->name }}</li>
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
                        <button data-target="#loadData" data-toggle="modal" class="btn btn-sm btn-success"><i class="fa fa-file-excel" title="Charger les donnees"></i> importer un fichier excel</button>
                    </li>
                    <li class="list-inline-item">
                        <button data-target="#report" data-toggle="modal" class="btn btn-sm btn-primary"><i class="fa fa-file-pdf" title="Exporter un etat"></i> Exporter un etat</button>
                    </li>
                </ul>

            </div>
            <div style="margin:20px;" class="text-center">
                <img src="{{ $unite->photo }}" alt="" style="border-radius:50%; width: 100px; height:100px; object-fit:cover" height="172" class="img-rounded">
            </div>
            <div class="card">
                <div class="card-body">
                    <h5>IMMATRICULATION : {{ $unite->immatriculation}}</h5>
                    <fieldset>
                        <legend>CLIENT</legend>
                        <h4><span class="label">NOM : </span><span class="value">{{ $unite->client?$unite->client->name:'-' }}</span></h4>
                        <h4><span class="label">EMAIL : </span><span class="value">{{ $unite->client?$unite->client->email:'-' }}</span></h4>
                        <h4><span class="label">TELEPHONE : </span><span class="value">{{ $unite->client?$unite->client->phone:'-' }}</span></h4>
                    </fieldset>

                </div>
            </div>
        </div>


        <div class="col-md-8 col-sm-6">
            <div class="card">
               <div class="card-header">
                    <h3 class="card-title">IMPORTATIONS</h3>
                </div>
                <div class="card-body">
                  <div class=""  role="tabpanel" aria-labelledby="custom-tabs-three-home-tab">
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm table-hover data-table">
                            <thead>
                                <tr>
                                    <th>DATE</th>
                                    <th>FICHIER</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                    </div>
                  </div>
                </div>
              </div>
          </div>
  </div>

  <div class="modal fade" id="report">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">{{ $unite->name }}</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form method="get" enctype="multipart/form-data" action="/admin/unite/data">
        <div class="modal-body">
            <input type="hidden" name="unite_id" value="{{ $unite->id }}">
          <div class="row">
              <div class="col-md-12 col-sm-12">
                  <div class="form-group">
                    <label for="logo">DEBUT</label>
                      <input type="date" name="debut" required  class="form-control">
                  </div>
              </div>
              <div class="col-md-12 col-sm-12">
                <div class="form-group">
                    <label for="logo">FIN</label>
                    <input type="date" name="fin" required  class="form-control">
                </div>
            </div>
            <div class="col-md-12 col-sm-12">
                <div class="form-group">
                    <label for="moi_id">MOIS</label>
                    <select name="moi_id" id="moi_id" class="form-control">
                        <option value="">Selectionner ...</option>
                        @foreach ($mois as $moi)
                            <option value="{{ $moi->id }}">{{ $moi->name }}</option>
                        @endforeach
                    </select>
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

  <div class="modal fade" id="loadData">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">{{ $unite->name }}</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form method="POST" enctype="multipart/form-data" action="/admin/unite/data">
        <div class="modal-body">
            @csrf
            <input type="hidden" name="unite_id" value="{{ $unite->id }}">
          <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="form-group">
                    <label for="logo">FICHIER EXCEL</label>
                    <input type="file" required class="form-control" name="fichier">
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
