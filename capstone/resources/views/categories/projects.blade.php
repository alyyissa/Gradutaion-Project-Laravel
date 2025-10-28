@php
    use Illuminate\Support\Str;
@endphp

<x-layout>
<div class="container mt-4">
    <h2 class="text-center">Projects in {{ $category }}</h2>
    <div class="row">
        @forelse($projects as $project)
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">{{ $project->title }}</h5>
                    <p class="card-text">{{ Str::limit($project->description, 100) }}</p>
                    ***<a href="{{ route('project.details', $project->id) }}" class="btn btn-info">View Details</a>
                </div>
            </div>
        </div>
        @empty
        <p class="text-center">No projects found in this category.</p>
        @endforelse
    </div>
</div>

</x-layout>