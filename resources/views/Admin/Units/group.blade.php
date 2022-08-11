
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
        <div class="col-md-5">


            <div class="card">
                <div class="card-body">
                    <div style="margin:20px;" class="text-center">
                        <img src="https://hst-api.wialon.com{{ $group['uri'] }}" alt="" style="border-radius:50%; width: 100px; height:100px; object-fit:cover" height="172" class="img-rounded">
                    </div>
                    <h5>GROUPE : {{ $group['nm']   }}</h5>
                    <h6>{{ number_format( count($group['u']),0,',','.' )}} UNITE(S)</h6>
                    <a href="#" data-target="#conso" data-toggle="modal" class="btn btn-primary btn-sm">Rapport de consommation</a>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">COMPTES UTILISATEURS</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-sm">
                            <thead>
                                <tr>
                                    <th>NOM</th>
                                    <th>EMAIL</th>
                                    <th><button data-target="#addCompte" data-toggle="modal" class="btn btn-xs btn-info"><i class="fa fa-plus-circle" title="Ajouter un compte"></i></button></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $user)
                                    <tr>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>


                                        <td>
                                            @if ($user->active)
                                            <a class="btn btn-xs btn-danger" href="/admin/compte/disable/{{$user->id}}"><i class="fa fa-lock"></i></a>
                                            @else
                                            <a class="btn btn-xs btn-success" href="/admin/compte/enable/{{$user->id}}"><i class="fa fa-unlock"></i></a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>


        <div class="col-md-7 col-sm-12">
            <div class="row">
                @foreach ($units as  $unit)
                    <p style="display: none">{{ json_encode($unit) }}</p>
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

  <div class="modal fade" id="addCompte">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">NOUVEAU COMPTE</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form method="POST" action="/admin/unit/compte/add">
        <div class="modal-body">
            @csrf
          <fieldset>
              <legend>Infos du compte</legend>
              <div class="row">
                  <input type="hidden" name="client_id" value="{{$group['id']}}">
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <input type="text" name="fn" required=true placeholder="Prenom" class="form-control">
                    </div>
                </div>
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <input type="text" name="ln" required=true placeholder="Nom" class="form-control">
                    </div>
                </div>
                <div class="col-md-12 col-sm-12">
                    <div class="form-group">
                        <input type="text" name="phone" placeholder="Telephone" class="form-control">
                    </div>
                </div>
                <div class="col-md-12 col-sm-12">
                    <div class="form-group">
                        <input type="text" name="email" placeholder="Email" required=true class="form-control">
                    </div>
                </div>
                <div class="col-md-12 col-sm-12">
                    <div class="form-group">
                        <input type="text" name="password" required placeholder="Mot de passe" class="form-control">
                    </div>
                </div>
              </div>
          </fieldset>
        </div>
        <div class="modal-footer justify-content-between">
          <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
        </form>
      </div>
      <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
  </div>



  <div class="modal fade" id="conso">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">CRITERES DE RECHERCHE</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form method="POST" action="/admin/report/excel/conso">
         <input type="hidden" name="group_name" value="{{ $group['nm'] }}">
         <input type="hidden" name="unit_name" id="unit_name">
         <div class="modal-body">
            @csrf
          <fieldset>
              <legend>PERIODE DE RECHERCHE</legend>
              <div class="row">
                  <input type="hidden" name="group_id" value="{{$group['id']}}">
                    <div class="col-md-6 col-sm-12">
                        <div class="form-group">
                            <label for="">DU</label>
                            <input type="date" name="debut" required=true placeholder="DU" class="form-control">
                        </div>
                    </div>
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label for="">AU</label>
                        <input type="date" name="fin" required=true placeholder="AU" class="form-control">
                    </div>
                </div>
              </div>
          </fieldset>
          <fieldset>
              <legend>CHOIX D'UNITE</legend>
              <div class="form-group">
                  <select name="unit_id" id="unit_id" class="form-control">
                      <option value="0">GROUPE TOUT ENTIER</option>
                      @foreach ($units as  $unit)
                        <option value="{{ $unit['item']['id'] }}">{{ $unit['item']['nm'] }}</option>
                      @endforeach
                  </select>
              </div>
          </fieldset>
        </div>
        <div class="modal-footer justify-content-between">
          <button type="submit" class="btn btn-primary">GENERER</button>
        </div>
        </form>
      </div>
      <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
  </div>

  <script>
    $('#unit_id').change(function(){
        var name = $('#unit_id option:selected').text();
        console.log(name);
        $('#unit_name').val(name);
    });
  </script>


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
