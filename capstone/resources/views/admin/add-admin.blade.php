<x-adminDashboardLayout>
<div class="container" style="width:100%">
    <h2 class="mb-4">Admin Emails</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            @foreach($admins as $admin)
                <tr>
                    <td>{{ $admin->name }}</td>
                    <td>{{ $admin->email }}</td>
                    <td class="text-end">
                <form action="{{ route('deleteAdmin', $admin->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to remove this Admin?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h4 class="mt-4">Add New Admin</h4>
    <form action="{{ route('admin.emails.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Admin Name</label>
            <input type="text" id="name" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Admin Email</label>
            <input type="email" id="email" name="email" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Add Admin</button>
    </form>
</div>
</x-adminDashboardLayout>