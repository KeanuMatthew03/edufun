@extends('layouts.app')

@section('content')
<h2 class="mb-4">Popular Articles</h2>

<div class="row">
@foreach($posts as $post)
    <div class="col-md-4 mb-4 d-flex">
        <div class="card h-100 w-100 shadow-sm">

            {{-- Gambar artikel --}}
            @if($post->image)
                <img src="{{ asset('images/'.$post->image) }}" class="card-img-top" alt="image">
            @else
                <img src="https://picsum.photos/400/250?random={{ $post->id + 100 }}" class="card-img-top" alt="image">
            @endif

            <div class="card-body d-flex flex-column">
                <h5 class="card-title">{{ $post->title }}</h5>

                {{-- Views --}}
                <p class="text-muted">{{ $post->views }} views</p>

                {{-- Excerpt --}}
                <p>{{ Str::limit($post->excerpt, 80) }}</p>

                {{-- Tombol Read More --}}
                <a href="{{ route('posts.show', $post->slug) }}" class="btn btn-primary btn-sm mt-auto">
                    Read more
                </a>
            </div>
        </div>
    </div>
@endforeach
</div>

{{-- Pagination --}}
<div class="mt-3">
    {{ $posts->links('vendor.pagination.bootstrap-5') }}
</div>

@endsection
