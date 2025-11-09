@extends('layouts.app')

@section('content')
<h2 class="mb-4">Our Writers</h2>

<div class="row">
@foreach($writers as $writer)
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <h4 class="card-title">{{ $writer->name }}</h4>
                <p class="card-text">{{ Str::limit($writer->bio, 100) }}</p>

                <a href="{{ route('writers.show', $writer->id) }}" class="btn btn-primary btn-sm">
                    Lihat Artikel
                </a>
            </div>
        </div>
    </div>
@endforeach
</div>
@endsection
