@extends('layouts.app')

@section('content')
<h2 class="mb-4">{{ $category->name }}</h2>

<div class="row">
@foreach($posts as $post)
    <div class="col-md-4 mb-4 d-flex">
        <div class="card h-100 w-100">
            <div class="card-body d-flex flex-column">
                <h5>{{ $post->title }}</h5>
                <p class="text-muted">{{ $post->post_date }} - {{ $post->writer->name }}</p>
                <p>{{ Str::limit($post->excerpt, 90) }}</p>

                <a href="{{ route('posts.show', $post->slug) }}" class="btn btn-primary btn-sm mt-auto">
                    Read more
                </a>
            </div>
        </div>
    </div>
@endforeach
</div>

{{-- Pagination jika mau --}}
{{ $posts->links('vendor.pagination.bootstrap-5') }}


@endsection
