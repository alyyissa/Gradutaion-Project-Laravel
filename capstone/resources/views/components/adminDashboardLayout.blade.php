@php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\SubmissionRequests;
use App\Models\AdminEmails;

$titles = [
        'admin.home' => 'Admin Dashboard',
        'admin.requests' => 'Project Requests',
        'register' => 'Register Account',
        'projects' => 'Projects List',
    ];
    $routeName = Route::currentRouteName();
    $pageTitle = $titles[$routeName] ?? str_replace('.', ' ', ucfirst($routeName));

    $userEmail = Auth::user()->email;
    $admin = AdminEmails::where('email', $userEmail)->first();
    $requestsCount = SubmissionRequests::where('supervisorId', $admin->id)->count();
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <link href="https://fonts.googleapis.com/css?family=Nunito:300,400,600,700,800,900" rel="stylesheet">
  <link href="https://use.fontawesome.com/releases/v5.0.4/css/all.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
  
  <link rel="stylesheet" href="{{ asset('css/admin/admin.css') }}">
  <link rel="icon" href="{{asset('img/MUlogo.png')}}">
  <title>MU Projects - admin</title>
</head>
<body>
<section id="admin">
  <div class="sidebar">
    <div class="head">
      <div class="logo">
        <img src="{{asset('img/MUlogo.png')}}" alt="University logo">
      </div>
    </div>
    
    <div id="list">
      <ul class="nav flex-column">
      <li class="nav-item"><a href="{{route('home')}}" class="nav-link active" ><i class="fa fa-home"></i>Home</a></li>
        <li class="nav-item"><a href="{{route('admin.home')}}" class="nav-link active" ><i class="fa fa-adjust"></i>Dashboard</a></li>
        
        <li class="nav-item"><a href="{{route('admin.requests')}}" class="nav-link"><i class="fa fa-inbox"></i>Requests
        @if($requestsCount > 0)
            <span class="badge badge-danger" style="display:inline-block; position:relative; top: 0; right: 0; border-radius: 50%; width: 8px; height: 8px;"></span>
        @endif
      </a></li>
        @if (Auth::user()->role === "main_admin")
        <li class="nav-item"><a href="{{route('admin.categories')}}" class="nav-link"><i class="fa fa-user"></i>Categories</a></li>
        <li class="nav-item"><a href="{{route('admin.emails')}}" class="nav-link"><i class="fa fa-edit"></i>Add Admin</a></li>
        <li class="nav-item"><a href="{{route('admin.feedback')}}" class="nav-link"><i class="fa fa-user"></i>Feedbacks</a></li>
        <li class="nav-item"><a href="{{route('admin.suggesstions')}}" class="nav-link"><i class="fa fa-user"></i>Suggesstions</a></li>
        <li class="nav-item"><a href="{{route('admin.view.user')}}" class="nav-link"><i class="fa fa-user"></i>Users</a></li>
        <li class="nav-item"><a href="{{route('admin.view.projects')}}" class="nav-link"><i class="fa fa-user"></i>Projects</a></li>
        @endif
        
      </ul>
    </div>
  </div>
  <!-- end sidebar -->
  <!-- start content -->
  <div class="content">
    <!-- start content head -->
    <div class="head">
      <!-- head top -->
      <div class="top">
        <div class="left">
          <button id="on" class="btn btn-info"><i class="fa fa-bars"></i></button>
          <button id="off" class="btn btn-info hide"><i class="fa fa-align-left"></i></button>

        </div>
        <div class="right">
          <div class="dropdown">
            <button class="btn btn-info dropdown-toggle" id="userDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">{{auth()->user()->name}}</button>
            <div class="dropdown-menu" aria-labelledby="userDropdown">
             <a class="dropdown-item" href="{{route('edit.profile')}}">profile</a>
             <a class="dropdown-item" href="{{ route('logout') }}">log out</a>
           </div>
           <img src="profile_pictures/{{ auth()->user()->image }}"  class="rounded-circle" style="width: 50px; height: 50px; border:1px black solid; object-fit: cover;">
          </div>
        </div>
      </div>
      <!-- end head top -->
      <!-- start head bottom -->
      <div class="bottom">
        <div class="left">
          <h1>{{$pageTitle}}</h1>
        </div>
        <div class="right">
          
        </div>
      </div>
         <!-- end head bottom -->
      <div id="real" style="padding:35px">
        {{$slot}}
      </div>
   
  <!-- end content -->
</section>
<!-- end admin -->
<x-footer/>
<!-- start screpting -->

<script src="{{ asset('js/admin/jquery.min.js') }}"></script>
<script src="{{ asset('js/admin/tether.min.js') }}"></script>
<script src="{{ asset('js/admin/bootstrap.min.js') }}"></script>
<script src="{{ asset('js/admin/app.js') }}"></script>
</body>
</html>

