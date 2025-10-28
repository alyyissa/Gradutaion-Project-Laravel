
<x-adminDashboardLayout>
<div class="container" style="width:100%">
        <h1>Project Requests</h1>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @elseif(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if($submissionRequests->isEmpty())
            <p>No pending project requests.</p>
        @else
            <table class="table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Year</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($submissionRequests as $submissionRequest)
                        <tr>
                            <td><a href="/admin/project-view/{{ $submissionRequest->project->projectId}}">{{ $submissionRequest->project->title }}</a></td>
                            <td>{{ $submissionRequest->project->date_of_graduation }}</td>
                            <td>{{ $submissionRequest->project->category->name }}</td>
                            <td>{{ $submissionRequest->status }}</td>
                            <td>
                            <form action="/admin/project/{{$submissionRequest->projectId}}/update-status" method="POST" class="status-form">
    @csrf
    <input type="hidden" name="status" id="statusInput">

    <button type="submit" class="btn btn-success btn-sm" onclick="setStatus('approved')">Approve</button>
    <button type="submit" class="btn btn-danger btn-sm" onclick="setStatus('rejected')">Reject</button>
</form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</x-adminDashboardLayout>

<script>
    function setStatus(status) {
        event.preventDefault();
        document.getElementById('statusInput').value = status;
        event.target.closest('form').submit();
    }
</script>
