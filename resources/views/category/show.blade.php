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
                    <h3 class="card-title">Category</h3>
                </div>

                <div class="card-body">
                    <p><b>id:</b> {{ $category->id }}</p>
                    <p><b>name:</b> {{ $category->name }}</p>
                    <p>
                        <b>color:</b>
                        <span style="display:inline-block;width:20px;height:20px;border:1px solid #000;vertical-align:middle;background:{{ $category->color }};"></span>
                        {{ $category->color }}
                    </p>

                    <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <a href="{{ route('categories.index') }}" class="btn btn-secondary btn-sm">Back</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
@endsection
