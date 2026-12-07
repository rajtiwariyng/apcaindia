
<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>APCA Admin</title>
    <link rel="icon" type="image/png" href="{{url('/')}}/favicon.png">
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <link rel="stylesheet" href="{{url('/')}}/admin_assets/bootstrap/dist/css/bootstrap.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- jQuery once, in <head>, so inline page scripts can use it anywhere (2026-12-07: replaces 22 CDN copies + a second local copy in the footer) --}}
    <script src="{{url('/')}}/admin_assets/jquery/dist/jquery.min.js"></script>
    <link rel="stylesheet" href="{{url('/')}}/admin_assets/font-awesome/css/font-awesome.min.css">   
    
    <link rel="stylesheet" href="{{url('/')}}/admin_assets/css/AdminLTE.min.css">
   
    <link rel="stylesheet" href="{{url('/')}}/admin_assets/css/skins/skin-blue.min.css">

     <link rel="stylesheet" href="{{url('/')}}/admin_assets/css/custom.css?v={{ @filemtime(public_path('admin_assets/css/custom.css')) }}"> 
  
    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=Libre+Franklin:wght@400;500;600;700&display=swap">
          <style type="text/css">
            .ILBody .main-header .logo .logo-lg img{
              width: auto !important;
            }
          </style>
  </head>

<body class="hold-transition skin-blue sidebar-mini ILBody {{ $adminBodyClass ?? '' }}">
  <span class="text-center margin-ptag margintop">
  <span id="pleasewaitimage">
     <img src="{{url('/')}}/admin_assets/img/loader.svg" />
  </span>
</span>

<div class="wrapper">

  <!-- Main Header -->
  <header class="main-header">

    <!-- Logo -->
    <a href="{{url('/admin/dashboard')}}" class="logo">
      <!-- mini logo for sidebar mini 50x50 pixels -->
      <span class="logo-mini"><img src="{{url('/')}}/assets/images/apca-india-white.png" class="logo-image-mini" alt="APCA India" width="50"></span>
      <!-- logo for regular state and mobile devices -->
      <span class="logo-lg">
        <img src="{{url('/')}}/assets/images/apca-india-white.png" class="logo-image-mini img-responsive" alt="APCA India" style="height: 50px;">
      </span>
    </a>

    <!-- Header Navbar -->
    <nav class="navbar navbar-static-top" role="navigation">
      <!-- Sidebar toggle button-->
      <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
        <span class="sr-only">Toggle navigation</span>
      </a>
      <!-- Navbar Right Menu -->
      @php
        // Top bar (2026-12-07): website link, enquiries shortcut with the count of new ones, name, visible sign-out.
        $adminName = session('sessionadmin')['name'] ?? '';
        $adminRole = \App\Support\AdminAccess::installed() ? (\App\Support\AdminAccess::user()->role_name ?? '') : '';
        $canEnquiries = \App\Support\AdminAccess::can('enquiries.view');
        $newEnquiries = \Illuminate\Support\Facades\DB::table('contactus')
            ->where('created_at', '>=', now()->subDays(\App\Http\Controllers\Admin\ContactEnquiryController::NEW_DAYS))->count();
      @endphp
      <div class="navbar-custom-menu">
        <ul class="nav navbar-nav admin-topbar">
          <li>
            <a href="{{ url('/') }}" target="_blank" rel="noopener" title="Open the website in a new tab">
              <i class="fa fa-external-link"></i> <span class="hidden-xs">View website</span>
            </a>
          </li>
          @if($canEnquiries)
          <li>
            <a href="{{ url('/admin/contactus') }}" title="{{ $newEnquiries }} new enquiries in the last {{ \App\Http\Controllers\Admin\ContactEnquiryController::NEW_DAYS }} days">
              <i class="fa fa-envelope-o"></i> <span class="hidden-xs">Enquiries</span>
              @if($newEnquiries > 0)<span class="topbar-badge">{{ $newEnquiries }}</span>@endif
            </a>
          </li>
          @endif
          <li class="topbar-user">
            <a href="{{ url('/admin/account') }}" title="My account: name, e-mail, password"><i class="fa fa-user-circle-o"></i> <span class="hidden-xs">{{ $adminName !== '' ? $adminName : 'Admin' }}@if($adminRole !== '')<small class="topbar-role">{{ $adminRole }}</small>@endif</span></a>
          </li>
          <li>
            <a href="{{ url('/admin/logout') }}" class="topbar-signout" title="Sign out">
              <i class="fa fa-sign-out"></i> <span class="hidden-xs">Sign out</span>
            </a>
          </li>
        </ul>
      </div>
    </nav>
  </header>