<x-layout>
<link rel="stylesheet" href="{{asset('css/login.css')}}">
<main class="d-flex w-100 align-items-center justify-content-center logIn-page"
style="height: 100vh; position:relative;">
        <div class="container c1">
            
            <div class="logIn-content">
                <div class="logIn-content-text">
                    <h3>Login to MU </h3>
                    <p><a href="/register">Don't have an account? Register.</a></p>
                </div>
                <form action="/login" method="POST">
                  @csrf
                    <label for="exampleInputEmail1">Email Address</label>
                    <input
                    type="email"
                    class="form-control"
                    id="exampleInputEmail1"
                    name="email"
                    />
                    <br>
                    @error ('email')
            <div class="alert alert-danger" role="alert">
                {{$message}}
            </div>
        @enderror
        <label for="exampleInputPassword1" class="form-label">Password</label>
        <input
          type="password"
          id="exampleInputPassword1"
          name="password"
        />
        <br>
        @error ('password')
            <div class="alert alert-danger" role="alert">
                {{$message}}
            </div>
        @enderror
        @if(session('error'))
        <div class="alert alert-danger" role="alert">
            {{session('error')}}
        </div>
        @endif
        
      <button type="submit">LOGIN</button>
        </form>
            </div>

            
        </div>
</main>
</x-layout>
