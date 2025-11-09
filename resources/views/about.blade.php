@extends('layouts.app')

@section('content')

<div class="card p-4 shadow-sm border-0">

    <div class="row align-items-center">

        {{-- Gambar About --}}
        <div class="col-md-5 mb-3">
            <img src="https://picsum.photos/600/400?random=77" 
                 class="img-fluid rounded shadow-sm" 
                 alt="About EduFun">
        </div>

        {{-- Deskripsi --}}
        <div class="col-md-7">
            <h2 class="fw-bold mb-3">About EduFun</h2>

            <p style="font-size: 17px; line-height: 1.7;">
                EduFun adalah website artikel edukasi yang membahas dunia teknologi,
                seperti Data Science, Software Engineering, dan bidang IT lainnya.
                Website ini dibuat sebagai bagian dari tugas mata kuliah Web Programming menggunakan Laravel.
            </p>

            <p style="font-size: 17px; line-height: 1.7;">
                Konten dibuat sederhana, menarik, dan mudah dipahami oleh mahasiswa,
                pelajar, maupun orang yang ingin mulai belajar teknologi.
            </p>

            <a href="{{ route('home') }}" class="btn btn-primary mt-3">
                Kembali ke Home
            </a>
        </div>

    </div>

</div>

@endsection
