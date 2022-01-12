
@extends('layouts.admin')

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

                <table class="table table-bordered table-sm table-hover data-table">
                    <thead>
                          <tr>
                                <th>DESIGNATION</th>
                                <th>IMMATRICULTATION</th>
                                <th>CLIENT</th>
                                <th>CLASSE/TYPE</th>
                            </tr>
                    </thead>
                    <tbody>
                        @foreach ($unites as $fournisseur)
                            <tr>
                                <td><a href="/admin/unites/{{ $fournisseur->id }}"> {{ $fournisseur->name }}</a></td>
                                <td>{{ $fournisseur->immatriculation }}</td>
                                <td>{{ $fournisseur->client?$fournisseur->client->name:'-' }}</td>
                                <td>{{ $fournisseur->category?$fournisseur->category->name:'-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
  </div>
  <!-- /.modal -->
@endsection
