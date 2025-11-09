@extends('layouts.app')

@section('content')

<div class="mb-5 position-relative">

    {{-- Background image --}}
    <img src="https://picsum.photos/1600/500?blur=1" 
         class="w-100"
         style="height: 380px; object-fit: cover; border-radius: 10px;">

    {{-- Overlay gelap --}}
    <div style="
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.55);
        border-radius: 10px;
    "></div>

    {{-- Text di tengah --}}
    <div class="position-absolute top-50 start-50 translate-middle text-center text-white" style="width:80%;">
        <h1 class="fw-bold display-5">Welcome to EduFun</h1>
        <p class="fs-5">
            Sumber artikel teknologi, multimedia, data science, dan keamanan jaringan.
        </p>

        <a href="#latest" class="btn btn-light btn-lg mt-3 shadow">
            Mulai Baca
        </a>
    </div>
</div>


<h2 id="latest" class="mb-4">Latest Articles</h2>

<div class="row">
    @foreach($latest as $post)
    <div class="col-md-4 mb-4 d-flex">
        <div class="card h-100 w-100">
            
            {{-- Gambar artikel --}}
            @if($post->image)
                <img src="{{ asset('images/'.$post->image) }}" class="card-img-top" alt="image">
            @else
                <img src="https://picsum.photos/400/250?random={{ $post->id }}" class="card-img-top" alt="image">
            @endif

            <div class="card-body d-flex flex-column">
                <h5 class="card-title">{{ $post->title }}</h5>
                <p class="text-muted">
                    {{ $post->post_date }} - {{ $post->writer->name }}
                </p>
                <p>{{ Str::limit($post->excerpt, 90) }}</p>

                <a href="{{ route('posts.show', $post->slug) }}" class="btn btn-primary btn-sm mt-auto">
                    Read more
                </a>
            </div>
        </div>
    </div>
    @endforeach
</div>


<h2 class="mt-5 mb-4">Popular</h2>

<div class="row">
    @foreach($popular as $post)
    <div class="col-md-4 mb-4 d-flex">
        <div class="card h-100 w-100">

            {{-- Gambar --}}
            @if($post->image)
                <img src="{{ asset('images/'.$post->image) }}" class="card-img-top" alt="image">
            @else
                <img src="https://picsum.photos/400/250?random={{ $post->id + 20 }}" class="card-img-top" alt="image">
            @endif

            <div class="card-body d-flex flex-column">
                <h5 class="card-title">{{ $post->title }}</h5>
                <p class="text-muted">{{ $post->views }} views</p>

                <a href="{{ route('posts.show', $post->slug) }}" class="btn btn-secondary btn-sm mt-auto">
                    Read more
                </a>
            </div>
        </div>
    </div>
    @endforeach
</div>

@endsection
