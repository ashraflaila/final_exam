@extends('cms.perant')

@section('title', 'Tasks')
@section('mine-title', 'Tasks')
@section('sub-title', 'List')

@section('styles')

@endsection

@section('contents')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Tasks</h3>
            <div class="card-tools">
                <a href="{{ route('tasks.trashed') }}" class="btn btn-secondary btn-sm mr-1">Archived</a>
                <a href="{{ route('tasks.create') }}" class="btn btn-primary btn-sm">Add Task</a>
            </div>
        </div>

        <div class="card-body p-0">
            @if($tasks->count() > 0)
            <div class="table-responsive">
            <table class="table table-bordered table-striped mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Owner</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tasks as $task)
                    <tr>
                        <td>{{ $task->id }}</td>
                        <td>{{ $task->title }}</td>
                        <td>
                            <span style="display:inline-block;width:10px;height:10px;border:1px solid #999;vertical-align:middle;background-color:{{ $task->category->color ?? '#ccc' }};"></span>
                            {{ $task->category->name ?? 'N/A' }}
                        </td>
                        <td>{{ $task->user->name ?? 'N/A' }}</td>
                        <td>
                            @if($task->status == 'completed')
                                <span class="badge badge-success">Completed</span>
                            @else
                                <span class="badge badge-warning">Pending</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <button type="button" onclick="confirmDestroy({{ $task->id }}, this)" class="btn btn-sm btn-danger">Delete</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            </div>
            @else
            <p class="p-3 mb-0 text-muted">No tasks yet. Click Add Task to create one.</p>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function confirmDestroy(id, btn) {
    Swal.fire({
        title: 'Are you sure?',
        text: "The task will be moved to archive.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, archive it!'
    }).then((result) => {
        if (result.isConfirmed) {
            axios.delete('/cms/admin/tasks/' + id)
                .then(function(response) {
                    btn.closest('tr').remove();
                    Swal.fire({
                        icon: 'success',
                        title: 'Archived!',
                        text: 'Task moved to archive.',
                        showConfirmButton: false,
                        timer: 1500
                    });
                })
                .catch(function(error) {
                    Swal.fire({ icon: 'error', title: 'Error!', text: 'Something went wrong.' });
                });
        }
    });
}
</script>
@endsection
