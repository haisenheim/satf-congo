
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
  <div class="container">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-6">
                        <ul class="list-unstyled">
                            <li>
                                <h5>{{ $unite->client->name }}</h5>
                                <h6>{{ $unite->name }}</h6>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-striped table-sm table-bordered">
                    <thead>
                        <tr>
                            <th rowspan="2" colspan="1">DATE</th>
                            <th rowspan="2">DISTANCE PARCOURUE</th>
                            <th rowspan="2">NIVEAU CARBURANT A 00H00</th>
                            <th colspan="2">COMPLEMENT 1</th>
                            <th colspan="2">COMPLEMENT 2</th>
                            <th rowspan="2">TOTAL COMPLEMENT</th>
                            <th colspan="2">BAISSE ANORMALE DE CARBURANT</th>
                            <th rowspan="2">NIVEAU CARBURANT A 23H59</th>
                            <th rowspan="2">CARBURANT CONSOMME</th>
                            <th rowspan="2">MOYENNE CARBURANT</th>
                        </tr>
                        <tr>
                            <th>Heure</th>
                            <th>Quantite</th>
                            <th>Heure</th>
                            <th>Quantite</th>
                            <th>Heure</th>
                            <th>Quantite</th>

                        </tr>
                    </thead>
                    <tbody>
                        <?php $kilo = 0  ?>
                        @foreach ($lignes as $k=>$vs )
                            <?php
                              /*  $kl = 99999999 ;
                                $lgs = collect($vs)->where('tableau_id',1);
                                foreach ($lgs as $lg) {
                                    # code...
                                    $kl = $lg->kilometrage<$k
                                } */

                            ?>


                            <tr>
                                <td>{{ $k }}</td>
                                <td>{{ $kilo?$vs[0]->kilometrage - $kilo:'-' }}</td>
                                <td>{{ $vs[0]->before_full }}</td>
                                <td>{{ date_format($vs[0]->heure_full,'H:i') }}</td>
                                <td>{{ $vs[0]->full }}</td>
                                <td>-</td>
                                <td>0</td>
                                <td>{{ $vs[0]->full }}</td>
                                <td>{{ isset($vs[1])?date_format($vs[1]->heure_chute,'H:i'):'-' }}</td>
                                <td>{{ isset($vs[1])?$vs[1]->chute:'-' }}</td>
                                <td>{{ $vs[0]->after_full }}</td>
                                <td></td>
                                <td></td>
                            </tr>
                        <?php $kilo = $vs[0]->kilometrage  ?>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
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

      thead>tr>th{
          font-size: 12px;
      }
  </style>

@endsection
