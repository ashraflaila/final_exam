@extends('cms.perant')

@section('title', 'Create Task')
@section('mine-title', 'Tasks')
@section('sub-title', 'Create New Task')

@section('styles')

@endsection

@section('contents')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Add New Task</h3>
                </div>

                <div class="card-body">
                    <div id="error_alert" hidden>
                        <div class="alert alert-danger">
                            <ul id="error_messages_ul" class="mb-0"></ul>
                        </div>
                    </div>

                    <form id="create_form">
                        @csrf

                        <div class="form-group">
                            <label for="title">Task Title</label>
                            <input type="text" id="title" class="form-control" placeholder="Enter task title">
                        </div>

                        <div class="form-group">
                            <label for="status">Status</label>
                            <select id="status" class="form-control">
                                <option value="pending">Pending</option>
                                <option value="completed">Completed</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea id="description" class="form-control" rows="4" placeholder="Enter task description"></textarea>
                        </div>

                        <div class="form-group">
                            <label for="category_id">Category</label>
                            <select id="category_id" class="form-control">
                                <option value="">-- Select Category --</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="user_id">Assign To</label>
                            <select id="user_id" class="form-control">
                                <option value="">-- Select User --</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <button type="button" onclick="performStore()" class="btn btn-primary">Save</button>
                        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Back</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function performStore() {
    let formData = new FormData();
    formData.append('title', document.getElementById('title').value);
    formData.append('description', document.getElementById('description').value);
    formData.append('status', document.getElementById('status').value);
    formData.append('category_id', document.getElementById('category_id').value);
    formData.append('user_id', document.getElementById('user_id').value);

    store('/cms/admin/tasks', formData);
}
</script>
@endsection
