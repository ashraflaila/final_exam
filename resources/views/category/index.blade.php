@extends('cms.perant')

@section('title', 'Categories')
@section('mine-title', 'Categories')
@section('sub-title', 'List')

@section('styles')

@endsection

@section('contents')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Categories</h3>
            <div class="card-tools">
                <a href="{{ route('categories.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Add Category
                </a>
            </div>
        </div>

        <div class="card-body p-0">
            @if($categories->count() > 0)
            <table class="table table-bordered table-striped mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Color</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $cat)
                    <tr>
                        <td>{{ $cat->id }}</td>
                        <td>{{ $cat->name }}</td>
                        <td>
                            <span style="display:inline-block;width:14px;height:14px;border:1px solid #ccc;vertical-align:middle;background-color:{{ $cat->color }};"></span>
                            {{ $cat->color }}
                        </td>
                        <td>
                            <a href="{{ route('categories.show', $cat->id) }}" class="btn btn-sm btn-info">Show</a>
                            <a href="{{ route('categories.edit', $cat->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <button type="button" onclick="confirmDestroy({{ $cat->id }}, this)" class="btn btn-sm btn-danger">Delete</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <p class="p-3 mb-0 text-muted">No categories yet. Click Add Category to create one.</p>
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
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            axios.delete('/cms/admin/categories/' + id)
                .then(function(response) {
                    btn.closest('tr').remove();
                    Swal.fire({
                        icon: 'success',
                        title: 'Deleted!',
                        text: 'Category has been deleted.',
                        showConfirmButton: false,
                        timer: 1500
                    });
                })
                .catch(function(error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Something went wrong.',
                    });
                });
        }
    });
}
</script>
@endsection
