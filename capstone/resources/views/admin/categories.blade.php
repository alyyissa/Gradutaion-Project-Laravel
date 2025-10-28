<style>
    .center-table{
        display: flex;
        justify-content: center;
        align-items: center;
    }
</style>
<x-adminDashboardLayout>

<div class="container" style="width:100%">
    <h2 class="mb-4">Project Categories</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Category Image</th>
                <th>Category Name</th>
                <th>Project Count</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $category)
                <tr>
                    <td class="center-table">
                    <img  class="card-image" src="{{ url('category_images/' . $category->image) }} " style="width:100px; height:100px;">
                    </td>
                    <td >{{ $category->name }}</td>
                    <td >{{ $category->projects->count() }}</td>
                    <td class="text-end">
                        <form action="{{ route('deleteCategory', $category->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this category?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h4 class="mt-4">Add New Category</h4>
    <form action="{{ route('addCategory') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Category Name</label>
            <input type="text" id="name" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Category Image</label>
            <input type="file" id="image" name="image" class="form-control" accept="image/*">
        </div>

        <button type="submit" class="btn btn-primary">Add Category</button>
    </form>
</div>

</x-adminDashboardLayout>
