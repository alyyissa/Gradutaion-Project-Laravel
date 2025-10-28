@php
    use Illuminate\Support\Facades\Route;
    $titles = [
        'dashboard' => 'Dashboard',
        'admin.dashboard' => 'Admin Dashboard',
        'login' => 'User Login',
        'register' => 'Register Account',
        'projects' => 'Projects List',
    ];
    $routeName = Route::currentRouteName();
    $pageTitle = $titles[$routeName] ?? str_replace('.', ' ', ucfirst($routeName));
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
  <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Work+Sans:wght@200;300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <title>MU Projects </title>
</head>
<body>
<section id="admin">
  <div class="sidebar">
    <div class="head">
      <div class="logo">
        <img src="{{asset('img/MUlogo.png')}}" alt="University logo" style="background-color:white; border:0px;">
      </div>
    </div>
    
    <div id="list">
      <ul class="nav flex-column">
      <li class="nav-item"><a href="{{ route('home')}} " class="nav-link"><i class="fa fa-home"></i>Home</a></li>
        <li class="nav-item"><a href="{{ route('projects-page')}} " class="nav-link"><i class="fa fa-inbox"></i>Projects</a></li>
        <li class="nav-item"><a href="{{ route('suggestions') }}" class="nav-link"><i class="fa fa-user"></i>Suggestions</a></li>
        <li class="nav-item"><a href="{{ route('feedback') }}" class="nav-link"><i class="fa fa-user"></i>Feedback</a></li>
        @auth
        @php
    $userEmail = auth()->user()->email; // Get the logged-in user's email

    $hasProject = \App\Models\Project::where(function ($query) use ($userEmail) {
        $query->where('userId', auth()->id())  // Check if user is the owner
              ->orWhere('partner_email', $userEmail);  // Check if user is the partner
    })->exists();
    @endphp
@endauth

        @auth
        @if (auth()->user()->role === 'admin' || auth()->user()->role === 'main_admin')
        <li class="nav-item"><a href="{{route('admin.home')}}" class="nav-link"><i class="fa fa-edit"></i>Admin panel</a></li>
        @elseif(auth()->user()->role === 'graduated-students')
        @if(!$hasProject)
        <li class="nav-item"><a href="{{route('project.create')}}" class="nav-link"><i class="fa fa-edit"></i>Add Project</a></li>
        @else
        <li class="nav-item"><a href="{{route('my.project')}}" class="nav-link"><i class="fa fa-edit"></i>My Projects</a></li>
        @endif
        @endif
        @endauth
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
            
            @guest
            <a href="{{ route('login') }}" class="btn btn-info">Login</a>
            <a href="{{ route('register') }}" class="btn btn-info">Register</a>
            @endguest
            
          @auth
          <button class="btn btn-info dropdown-toggle" id="userDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">{{auth()->user()->name}}</button>
          <div class="dropdown-menu" aria-labelledby="userDropdown">  
          <a class="dropdown-item" href="{{route('edit.profile')}}">profile</a>
            <a class="dropdown-item" href="{{ route('logout') }}">Logout</a>
          </div>

          <img src="{{ asset('profile_pictures/' . auth()->user()->image) }}"  class="rounded-circle" style="width: 50px; height: 50px; border:1px black solid; object-fit: cover;">
          @endauth
          </div>
          </div>
        </div>
      </div>
      <!-- end head top -->
      <!-- start head bottom -->
      <div class="bottom">
        <div class="left">
          <h1>{{ $pageTitle }}</h1>
        </div>
        <div class="right">
          
        </div>
      </div>
         <!-- end head bottom -->
      <div id="real">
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

