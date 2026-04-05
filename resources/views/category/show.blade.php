@extends('cms.perant')

@section('title', 'Show Category')
@section('mine-title', 'Categories')
@section('sub-title', 'Category Details')

@section('styles')

@endsection

@section('contents')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Category Details</h3>
                </div>

                <div class="card-body">
                    <p><strong>ID:</strong> {{ $category->id }}</p>
                    <p><strong>Name:</strong> {{ $category->name }}</p>
                    <p>
                        <strong>Color:</strong>
                        <span style="display:inline-block;width:16px;height:16px;border:1px solid #ccc;vertical-align:middle;background-color:{{ $category->color }};"></span>
                        {{ $category->color }}
                    </p>

                    <hr>

                    <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-warning">Edit</a>
                    <a href="{{ route('categories.index') }}" class="btn btn-secondary">Back</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
@endsection
