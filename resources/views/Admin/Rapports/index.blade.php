
@extends('layouts.admin')

@section('content-header')
<div class="row mb-2">
    <div class="col-sm-6">
      <h1 class="m-0">RAPPORTS</h1>
    </div><!-- /.col -->
    <!-- /.col -->
  </div><!-- /.row -->
@endsection

@section('content')
  <div class="container">
       <div class="table-responsive">
           <table class="table table-bordered table-sm table-striped table-hover data-table">
               <thead>
                   <tr>
                       <th>#</th>
                       <th>DESIGNATION</th>
                   </tr>
               </thead>
               <tbody>
                   <tr>
                        <td>1</td>
                        <td><a href="#" class="report-link" data-toggle="modal" data-action="/admin/report/cm-convoi" data-target="#rangeModal">RAPPORT DES EVENEMENT - CMP-CG_CMP-CONVOI</a></td>
                   </tr>
                   <tr>
                        <td>2</td>
                        <td><a href="#" class="report-link" data-toggle="modal" data-action="/admin/report/hotel-elais" data-target="#rangeModal">RAPPORT HOTEL ELAIS</a></td>
                   </tr>
                   <tr>
                        <td>3</td>
                        <td><a href="#" class="report-link" data-toggle="modal" data-action="/admin/report/regal" data-target="#rangeModal">RAPPORT DES PARCOURS GROUPE REGAL</a></td>
                    </tr>


               </tbody>
           </table>
       </div>
  </div>

  <div class="modal fade" id="rangeModal">
    <div class="modal-dialog modal-sm">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">PERIODE</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form id="range-form" method="POST" action="">
        <div class="modal-body">
            @csrf
          <div class="row">
              <div class="col-md-12 col-sm-12">
                  <div class="form-group">
                      <label for="">DU</label>
                      <input type="datetime-local" name="debut" required class="form-control">
                  </div>
              </div>
              <div class="col-md-12 col-sm-12">
                <div class="form-group">
                    <label for="">AU</label>
                    <input type="datetime-local" name="fin" required class="form-control">
                </div>
            </div>

        </div>
        <div class="modal-footer justify-content-between">
          <button type="submit" class="btn btn-custom">Charger</button>
        </div>
        </form>
      </div>
      <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
  </div>
  <!-- /.modal -->

  <script>
      $('.report-link').click(function(){
          var action = $(this).data('action');
        $('#range-form').prop('action',action);
      });
  </script>

@endsection
