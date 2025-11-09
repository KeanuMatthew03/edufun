@extends('layouts.app')

@section('content')
<h2 class="mb-4">Categories</h2>

<div class="row">
@foreach($categories as $category)
    <div class="col-md-4 mb-3">
        <div class="card h-100">
            <div class="card-body">
                <h4>{{ $category->name }}</h4>
                <a href="{{ route('categories.show', $category->slug) }}" class="btn btn-primary btn-sm mt-2">
                    Lihat Artikel
                </a>
            </div>
        </div>
    </div>
@endforeach
</div>
@endsection
