@extends('cms.perant')

@section('title', 'Create Category')
@section('mine-title', 'Categories')
@section('sub-title', 'Create New Category')

@section('styles')

@endsection

@section('contents')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">New category</h3>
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
                            <label for="name">Name</label>
                            <input type="text" id="name" class="form-control" placeholder="category name">
                        </div>

                        <div class="form-group">
                            <label for="color">Color</label>
                            <div>
                                <input type="color" id="color" value="#667eea" style="width:50px;height:32px;padding:0;border:1px solid #ccc;">
                                <span id="color_value">#667eea</span>
                            </div>
                        </div>

                        <button type="button" onclick="performStore()" class="btn btn-primary">Save</button>
                        <a href="{{ route('categories.index') }}" class="btn btn-secondary">Cancel</a>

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

function performStore() {
    let formData = new FormData();
    formData.append('name', document.getElementById('name').value);
    formData.append('color', document.getElementById('color').value);

    store('/cms/admin/categories', formData);
}
</script>
@endsection
