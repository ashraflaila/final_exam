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
                    <h3 class="card-title">New task</h3>
                </div>

                <div class="card-body">
                    <div id="error_alert" hidden>
                        <div class="alert alert-danger">
                            <ul id="error_messages_ul" class="mb-0"></ul>
                        </div>
                    </div>

                    <form id="create_form">
                        @csrf

                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="title">Title</label>
                                    <input type="text" id="title" class="form-control" placeholder="task title">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select id="status" class="form-control">
                                        <option value="pending">Pending</option>
                                        <option value="completed">Completed</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea id="description" class="form-control" rows="4" placeholder="write here..."></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="category_id">Category</label>
                                    <select id="category_id" class="form-control">
                                        <option value="">choose...</option>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="user_id">User</label>
                                    <select id="user_id" class="form-control">
                                        <option value="">choose...</option>
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <button type="button" onclick="performStore()" class="btn btn-primary">Save</button>
                        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Cancel</a>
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
