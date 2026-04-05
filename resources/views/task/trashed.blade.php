@extends('cms.perant')

@section('title', 'Archived Tasks')
@section('mine-title', 'Tasks')
@section('sub-title', 'Archive')

@section('styles')

@endsection

@section('contents')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Archived tasks</h3>
            <div class="card-tools">
                <a href="{{ route('tasks.index') }}" class="btn btn-secondary btn-sm">Back to list</a>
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
                        <th>Deleted at</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tasks as $task)
                    <tr>
                        <td>{{ $task->id }}</td>
                        <td>{{ $task->title }}</td>
                        <td>
                            <span style="display:inline-block;width:12px;height:12px;background:{{ $task->category->color ?? '#ccc' }};vertical-align:middle;border:1px solid #999;"></span>
                            {{ $task->category->name ?? '-' }}
                        </td>
                        <td>{{ $task->user->name ?? '-' }}</td>
                        <td>{{ $task->deleted_at->format('Y-m-d H:i') }}</td>
                        <td>
                            <button type="button" onclick="restoreTask({{ $task->id }}, this)" class="btn btn-sm btn-success">Restore</button>
                            <button type="button" onclick="forceDeleteTask({{ $task->id }}, this)" class="btn btn-sm btn-danger">Delete forever</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            </div>
            @else
            <p class="p-3 mb-0">Nothing in archive.</p>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function restoreTask(id, btn) {
    Swal.fire({
        title: 'Restore this task?',
        text: "The task will be moved back to the active list.",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, restore it!'
    }).then((result) => {
        if (result.isConfirmed) {
            axios.post('/cms/admin/tasks/' + id + '/restore')
                .then(function(response) {
                    btn.closest('tr').remove();
                    Swal.fire({
                        icon: 'success', title: 'Restored!',
                        text: 'Task has been restored.',
                        showConfirmButton: false, timer: 1500
                    });
                })
                .catch(function(error) {
                    Swal.fire({ icon: 'error', title: 'Error!', text: 'Something went wrong.' });
                });
        }
    });
}

function forceDeleteTask(id, btn) {
    Swal.fire({
        title: 'Permanently delete?',
        text: "This action cannot be undone! The task will be gone forever.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, delete forever!'
    }).then((result) => {
        if (result.isConfirmed) {
            axios.delete('/cms/admin/tasks/' + id + '/force-delete')
                .then(function(response) {
                    btn.closest('tr').remove();
                    Swal.fire({
                        icon: 'success', title: 'Deleted!',
                        text: 'Task permanently deleted.',
                        showConfirmButton: false, timer: 1500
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
