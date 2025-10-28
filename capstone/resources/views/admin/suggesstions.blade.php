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
            <h1 class="head">Suggestions</h1>

            @if($suggestions->isEmpty())
                <p>No suggestions yet.</p>
            @else
            <div class="table-responsive">
                <table class="table-admin table-striped" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Email</th>
                            <th>Suggestion</th>
                            <th>Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($suggestions as $suggestion)
                            <tr>
                                <td>{{ $suggestion->user->name ?? 'Unknown User' }}</td>
                                <td>{{ $suggestion->user->email ?? 'No Email' }}</td>
                                <td>{{ $suggestion->message }}</td>
                                <td>
                                    <form action="{{ route('suggestions.delete', $suggestion->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">
                                            Delete
                                        </button>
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

</x-adminDashboardLayout>
