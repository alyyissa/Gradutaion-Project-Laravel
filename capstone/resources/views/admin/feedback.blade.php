<style>
    .table-admin thead th{
        border: 2px solid black;
    }
    .table-admin td{
        border: 2px solid black;
    }
</style>

<x-adminDashboardLayout>

<div class="col-lg-12">
    <div class="users">
        <div class="card">
            <h1 class="head">Users Feedback</h1>

            @if($feedbacks->isEmpty())
                <p>No feedback yet.</p>
            @else
                <div class="table-responsive">
                    <table class="table-admin table-striped ">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Email</th>
                                <th>Feedback</th>
                                <th>View</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($feedbacks as $feedback)
                                <tr>
                                    <td>{{ $feedback->user->name }}</td>
                                    <td>{{ $feedback->user->email }}</td>
                                    <td>
                                        {{$feedback->feedback}}
                                    </td>
                                    <td>
                                        <input type="checkbox" class="feedback-view-toggle"
                                            data-id="{{ $feedback->id }}"
                                            {{ $feedback->view ? 'checked' : '' }}>
                                    </td>
                                    <td>
                                        <form action="/admin/feedback/delete/{{ $feedback->id }}" method="POST">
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
            @endif
        </div>
    </div>
</div>

<!-- JavaScript to handle AJAX toggle -->
<script>
    document.querySelectorAll('.feedback-view-toggle').forEach(toggle => {
        toggle.addEventListener('change', function() {
            let feedbackId = this.dataset.id;
            let newValue = this.checked ? 1 : 0;

            fetch(`/feedback/toggle-view/${feedbackId}`, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ view: newValue })
            })
            .then(response => response.json())
            .then(data => console.log(data.message))
            .catch(error => console.error('Error:', error));
        });
    });
</script>

</x-adminDashboardLayout>
