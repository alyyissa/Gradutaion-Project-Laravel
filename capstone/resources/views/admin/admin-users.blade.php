<style>
    .table-admin thead th{
        border: 2px solid black;
    }
    .table-admin td{
        border: 2px solid black;
    }
    .common-input::placeholder {
    color: hsl(var(--black-three));
    font-size: 0.875rem;
    transition: 0.25s linear;
    font-weight: 400;
}
.common-input--withLeftIcon {
    padding-left: 50px !important;
}
.common-input {
    border-radius: 5px;
    font-weight: 400;
    outline: none;
    width: 100%;
    padding: 17px 16px;
    background-color: transparent !important;
    border: 1px solid black;
    color: hsl(var(--black));
    line-height: 1;
    font-size: 1.0625rem;
}

</style>

<x-adminDashboardLayout>

<div class="col-lg-12">
    <div class="users">
        <div class="card">
            <h1 class="head">Users</h1>
            <div class="col-sm-12 col-xs-6">
            <div class="flx-between gap-1">
                <label for="search" class="form-label font-16">Search</label>
            </div>
            <div class="position-relative">
            <form action="{{ route('admin.users.search') }}" method="GET">
    <input type="text" name="search" class="common-input border-gray-five common-input--withLeftIcon" 
           id="search" placeholder="Search Users" value="{{ request('search') }}">
    <button type="submit" class="btn btn-primary" style="margin-top: 10px;">Search</button>
</form>
            </div>
        </div>
        @if($users->isEmpty())
    <p>No users found.</p>
@else
    <div class="table-responsive">
        <table class="table-admin table-striped" style="width:100%">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->role }}</td>
                        <td>
                        <form action="/admin/users/delete/{{$user->userId}}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination Links -->
    <div class="d-flex justify-content-center mt-3">
        {{ $users->links('pagination::bootstrap-5') }} 
    </div>
@endif

        </div>
    </div>
</div>

</x-adminDashboardLayout>
