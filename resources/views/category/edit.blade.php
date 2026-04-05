@extends('cms.perant')

@section('title', 'Edit Category')
@section('mine-title', 'Categories')
@section('sub-title', 'Edit Category')

@section('styles')

@endsection

@section('contents')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Edit Category</h3>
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
                            <label for="name">Category Name</label>
                            <input type="text" id="name" class="form-control"
                                value="{{ $category->name }}" placeholder="Enter category name">
                        </div>

                        <div class="form-group">
                            <label for="color">Color</label>
                            <div>
                                <input type="color" id="color" value="{{ $category->color }}">
                                <span id="color_value" class="text-muted">{{ $category->color }}</span>
                            </div>
                        </div>

                        <button type="button" onclick="performUpdate({{ $category->id }})" class="btn btn-primary">Update</button>
                        <a href="{{ route('categories.index') }}" class="btn btn-secondary">Back</a>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.getElementById('color').addEventListener('input', function() {
    document.getElementById('color_value').textContent = this.value;
});

function performUpdate(id) {
    let formData = new FormData();
    formData.append('name', document.getElementById('name').value);
    formData.append('color', document.getElementById('color').value);

    updateRoute('/cms/admin/categories/' + id, formData);
}
</script>
@endsection
