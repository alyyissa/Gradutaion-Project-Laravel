<x-layout>
<div class="container" style="width:100%">
    <h2>My Submitted Projects</h2>
    <table class="table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Category</th>
                <th>Supervisor</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        @if(auth()->user()->notifications->count() > 0)
            <div class="alert alert-info">
                @foreach(auth()->user()->notifications as $notification)
                    @if(isset($notification->data['message']))
                        <p>{{ $notification->data['message'] }}</p>
                    @endif
                @endforeach
            </div>
        @endif

            @foreach($projects as $project)
                <tr>
                    <td><a href="/graduated-student/project-view/{{$project->projectId}}">{{ $project->title }}</a></td>
                    <td>{{ optional($project->category)->name ?? 'No category' }}</td>
                    <td>{{ $project->supervisor->name ?? 'Not Assigned' }}</td>
                    <td>
                        @if($project->status == 'pending')
                            <span class="badge bg-warning text-dark">Pending</span>
                        @elseif($project->status == 'approved')
                            <span class="badge bg-success">Approved</span>
                        @else
                            <span class="badge bg-danger">Rejected</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
</x-layout>

