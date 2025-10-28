<link rel="stylesheet" href="{{ asset('css/admin/admin.css') }}">
<x-layout>
<section id="real" style="margin:10px 0px">
    <div class="container">
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Update Profile Form -->
    <h3>Update Profile</h3>
    <form action="/edit-profile/update" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">Name:</label>
            <input type="text" id="name" name="name" class="form-control" value="{{ old('name', auth()->user()->name) }}">
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Profile Picture:</label>
            <br>
            <img src="{{ asset('profile_pictures/' . auth()->user()->image) }}" 
                    alt="Profile Image" class="img-thumbnail" style="width:200px; height: 200px;">
            <input type="file" id="image" name="image" class="form-control mt-2">
        </div>

        <button type="submit" class="btn btn-primary">Update Profile</button>
    </form>

    <hr>

    <!-- Change Password Form -->
    <h3>Change Password</h3>
    <form action="{{ route('update.password') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="old_password" class="form-label">Old Password:</label>
            <input type="password" id="old_password" name="old_password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="new_password" class="form-label">New Password:</label>
            <input type="password" id="new_password" name="new_password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="confirm_password" class="form-label">Confirm New Password:</label>
            <input type="password" id="confirm_password" name="new_password_confirmation" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-danger">Update Password</button>
    </form>
    </div>
</section>


</x-layout>