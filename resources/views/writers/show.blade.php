@extends('layouts.app')

@section('content')
<h2 class="mb-4">Writers</h2>

<div class="row">
@foreach($writers as $writer)
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <h4>{{ $writer->name }}</h4>
                <p>{{ Str::limit($writer->bio, 100) }}</p>

                <a href="{{ route('writers.show', $writer->id) }}" class="btn btn-primary btn-sm">
                    Lihat Artikel
    <div class="col-md-8 offset-md-2">
        <div class="card mb-4 shadow-sm">
            <div class="card-body text-center">
                {{-- Anda bisa menambahkan gambar profil penulis di sini jika ada --}}
                {{-- <img src="{{ asset('images/writers/' . $writer->profile_picture) }}" class="rounded-circle mb-3" alt="{{ $writer->name }}" style="width: 150px; height: 150px; object-fit: cover;"> --}}
                <h2 class="card-title">{{ $writer->name }}</h2>
                <p class="card-text text-muted">{{ $writer->bio }}</p>
                <hr>
                <a href="{{ route('writers.index') }}" class="btn btn-outline-secondary btn-sm">
                    &laquo; Kembali ke Daftar Penulis
                </a>
            </div>
        </div>

        <h3 class="mt-5 mb-4">Artikel oleh {{ $writer->name }}</h3>

        @if($posts->isEmpty())
            <div class="alert alert-info text-center" role="alert">
                Penulis ini belum memiliki artikel.
            </div>
        @else
            <div class="row">
                @foreach($posts as $post)
                    <div class="col-md-6 mb-4 d-flex">
                        <div class="card h-100 w-100">
                            @if($post->image)
                                <img src="{{ asset('images/'.$post->image) }}" class="card-img-top" alt="{{ $post->title }}">
                            @endif
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">{{ $post->title }}</h5>
                                <p class="card-text">{{ Str::limit($post->excerpt, 100) }}</p>
                                <a href="{{ route('posts.show', $post->slug) }}" class="btn btn-primary btn-sm mt-auto">Baca Selengkapnya</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="d-flex justify-content-center mt-4">
                {{ $posts->links() }}
            </div>
        @endif
    </div>
@endforeach
</div>
@endsection
