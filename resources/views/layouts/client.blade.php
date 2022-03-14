<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

@include('includes.head')
<?php
    $active = \Illuminate\Support\Facades\Session::get('active');
    use Carbon\Carbon;
    $locale = app()->getLocale();

    Carbon::setlocale($locale);
    $date = Carbon::now();
    $translatedDate = $date->translatedFormat('D, j M Y, H:i:s');
    //echo($translatedDate);
    $frn = \Illuminate\Support\Facades\Session::get('client');

?>

<body class="hold-transition sidebar-mini sidebar-collapse layout-fixed">
<div class="wrapper">



  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item">
            <a href="#" class="nav-link">{{ $frn }}</a>
      </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      <li class="nav-item">
        <p>
            {{$translatedDate}}
        </p>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->

      <h4 style="text-align:center; font-weight:600" class="brand-text brand-link">{{$frn}}</h4>
      <div style="text-align:left; padding: 0.5rem 1rem;">
        <a style="color:rgb(248, 51, 2); font-size:1.4rem;" title="Se deconnecter" href="/logout"><i class="fa fa-arrow-left"></i></a>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->

          <li class="nav-item">
            <a href="/client/dashboard" class="nav-link {{ $active==1?'active':'' }}">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Tableau de bord
              </p>
            </a>
          </li>


          <li class="nav-item">
            <a href="#" class="nav-link {{ $active==7?'active':'' }}">
              <i class="nav-icon fas fa-file-excel"></i>
              <p>
                Rapports
              </p>
            </a>
          </li>

        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>

  <!-- Content Wrapper. Contains page content -->
  <div style="background: #fff" class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div style="margin-bottom:25px; height:200px;" class="content-header">
        <div class="row">
            <div style="object-fit:cover;height:190px; background: url('{{ asset('img/logo.png')}}'); background-repeat: no-repeat;background-position:center; background-size:contain;" class="col-lg-2 col-md-3 col-sm-12">

            </div>
            <div style="object-fit:cover;height:190px; background: url('{{ asset('img/header.png')}}'); background-repeat: no-repeat;background-position:center; background-size:contain;" class="col-lg-10 col-md-9 col-sm-12">

            </div>
        </div>
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        @yield('content')
        @yield('scripts')
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
@include('includes.foot')
</body>
</html>
