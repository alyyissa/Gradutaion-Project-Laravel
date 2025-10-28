<x-layout>
<link rel="stylesheet" href="{{asset('css/login.css')}}">
<section class="logIn-page">
        <div class="container c1">
            <div class="logIn-content">
              <form action="/register" method="POST">
                @csrf
                <div class="logIn-content-text">
                    <h3>Register New Account</h3>
                    <p><a href="/login">Already have an account? Login.</a></p>
                </div>
                
                <label for="exampleInputText1" class="form-label">Name</label>
        <input
          type="text"
          class="form-control"
          id="exampleInputText1"
          name="name"
        />
        @error('name')
        <br>
        <div class="alert alert-danger" role="alert">
            {{$message}}
          </div>
        @enderror
        <label for="exampleInputEmail1" class="form-label">Email address</label>
        <input
          type="email"
          class="form-control"
          id="exampleInputEmail1"
          aria-describedby="emailHelp"
          name="email"
        />
        <div id="emailHelp" class="form-text">
          We'll never share your email with anyone else.
        </div>
        @error('email')
        <br>
        <div class="alert alert-danger" role="alert">
            {{$message}}
          </div>
        @enderror
                <label for="exampleInputPassword1" class="form-label">Password</label>
        <input
          type="password"
          class="form-control"
          id="exampleInputPassword1"
          name="password"
        />
        @error('password')
        <br>
        <div class="alert alert-danger" role="alert">
            {{$message}}
          </div>
        @enderror
      
        <label for="exampleInputPassword1" class="form-label">Confirm Password</label>
        <input
          type="password"
          class="form-control"
          id="exampleInputPassword1"
          name="password_confirmation"
        />
                <button>REGISTER</button>
                </form>
            </div>
        </div>
    </section>
</x-layout>

