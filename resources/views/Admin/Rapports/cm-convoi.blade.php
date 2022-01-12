
@extends('layouts.admin')

@section('content-header')
<div class="row mb-2">
    <div class="">
      <h3 class="m-0">RAPPORT D'EVENEMENTS CM-CONVOI <span style="font-size: 1.1rem; font-weight:bold"> {{date_format($debut,'d/m/Y H:i' )}} - {{date_format($fin,'d/m/Y H:i' )}} </span></h3>
    </div><!-- /.col -->
    <!-- /.col -->
  </div><!-- /.row -->
@endsection

@section('content')
  <div class="container">
      <div>
          <ul class="list-inline">
              <li class="list-inline-item"><a class="btn btn-xs btn-danger" href="/admin/report/pdf/cm-convoi?debut={{$debut}}&fin={{$fin}}" title="Exporter en pdf"><i class="fa fa-file-pdf"></i></a></li>
              <li class="list-inline-item"><a class="btn btn-xs btn-success" href="/admin/report/excel/cm-convoi?debut={{$debut}}&fin={{$fin}}" title="Exporter en excel"><i class="fa fa-file-excel"></i></a></li>
          </ul>
      </div>
       <div class="table-responsive">
           <table class="table table-bordered table-sm table-striped table-hover">
               <thead>
                   <tr>
                       <th>GROUPEMENT</th>
                       <th>HEURE</th>
                       <th>DESCRIPTION</th>
                   </tr>
               </thead>
               <tbody>
                   @foreach ($tds as $k=>$v)
                        <tr>
                            <th style="text-orientation: upright; writing-mode: vertical-rl;"  rowspan={{ count($v) + 1 }}>{{$k}}</th>
                        </tr>

                            @foreach ($v as $td)
                            <tr>
                            <td>{{ $td['time']?date_format($td['time'],'d/m/Y H:i:s'):'-' }}</td>
                            <td style="font-size: 0.8rem;">{{ $td['description'] }}</td>
                            </tr>
                            @endforeach

                   @endforeach
               </tbody>
           </table>
       </div>
  </div>

@endsection
