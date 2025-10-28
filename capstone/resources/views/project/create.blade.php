<x-layout>
<div class="container">
    <h2>Create Project</h2>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="/project" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="title" class="form-label">Project Title</label>
            <input type="text" class="form-control" name="title" value="{{ old('title') }}" required>
        </div>

        <div class="mb-3">
            <label for="supervisorId" class="form-label">Supervisor</label>
            <select name="supervisorId" class="form-select" required>
                <option value="">Select Supervisor</option>
                @foreach($admins as $admin)
                    <option value="{{ $admin->id }}" {{ old('supervisorId') == $admin->id ? 'selected' : '' }}>
                        {{ $admin->name }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <div class="mb-3">
            <label for="partner_name" class="form-label">Partner Email</label>
            <input type="text" class="form-control" name="partner_email" value="{{ old('partner_email') }}" placeholder="Optional...">
        </div>

        <div class="mb-3">
            <label for="date_of_graduation" class="form-label">Graduation Year</label>
            <select name="date_of_graduation" class="form-select" required>
                @foreach(['2015-2016','2016-2017','2017-2018','2018-2019','2019-2020',
                          '2020-2021','2021-2022','2022-2023','2023-2024','2024-2025'] as $year)
                    <option value="{{ $year }}" {{ old('date_of_graduation') == $year ? 'selected' : '' }}>
                        {{ $year }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="semester" class="form-label">Semester</label>
            <select name="semester" class="form-select" required>
                <option value="Spring" {{ old('semester') == 'Spring' ? 'selected' : '' }}>Spring</option>
                <option value="Fall" {{ old('semester') == 'Fall' ? 'selected' : '' }}>Fall</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="category" class="form-label">Category</label>
            <select name="category_id" class="form-select" required>
                <option value="">Select Category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Main Picture</label>
            <input type="file" class="form-control" id="main_picture" name="main_picture" required>
        </div>

        <div class="mb-3">
            <label for="pictures" class="form-label">Project Pictures</label>
            <div id="picture-container">
                <input type="file" class="form-control" name="pictures[]" accept="image/*" required>
            </div>
            <button type="button" id="add-picture" class="btn btn-secondary mt-2">Add Another Picture</button>
        </div>

        <div class="mb-3">
            <label for="skills_and_techniques" class="form-label">Skills & Techniques (space-separated)</label>
            <input type="text" class="form-control" name="skills_and_techniques" value="{{ old('skills_and_techniques') }}" required>
        </div>

        <div class="mb-3">
            <label for="resources" class="form-label">Resources (space-separated)</label>
            <input type="text" class="form-control" name="resources" value="{{ old('resources') }}" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" name="description" rows="4" required>{{ old('description') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="template_features">Template Features (one per line):</label>
            <textarea class="form-control" name="template_features" id="template_features" rows="5" required>{{ old('template_features') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="deploy_link">Deploy Link (Optional):</label>
            <input class="form-control" type="url" name="deploy_link" id="deploy_link" value="{{ old('deploy_link') }}" />
        </div>

        <div class="mb-3">
            <label for="file_path" class="form-label">Upload Project File</label>
            <input type="file" class="form-control" name="file_path" required>
        </div>

        <button type="submit" class="btn btn-primary">Submit Project</button>
    </form>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


</x-layout>
<script>
    document.getElementById('add-picture').addEventListener('click', function() {
        // Create a new file input field for a picture
        var newInput = document.createElement('input');
        newInput.type = 'file';
        newInput.classList.add('form-control');
        newInput.name = 'pictures[]';
        newInput.accept = 'image/*';
        
        // Append the new input field to the container
        document.getElementById('picture-container').appendChild(newInput);
    });
</script>
