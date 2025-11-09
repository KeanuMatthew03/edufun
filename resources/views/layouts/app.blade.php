<!DOCTYPE html>
<html>
<head>
    <title>EduFun</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Supaya pagination icon tidak besar */
        .pagination svg {
            width: 18px;
            height: 18px;
        }

        /* Supaya navbar brand tidak geser beda-beda */
        .navbar-brand {
            font-weight: 700;
            font-size: 22px;
        }
    </style>

</head>
<body>

{{-- ✅ Navbar selalu konsisten --}}
<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="{{ route('home') }}">EduFun</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">

        <li class="nav-item">
          <a class="nav-link" href="{{ route('home') }}">Home</a>
        </li>

        {{-- ✅ DROPDOWN CATEGORY --}}
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
            Category
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="{{ route('categories.show', 'data-science') }}">Data Science</a></li>
            <li><a class="dropdown-item" href="{{ route('categories.show', 'software-engineering') }}">Network Security</a></li>
          </ul>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="{{ route('writers.index') }}">Writers</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="{{ route('about') }}">About Us</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="{{ route('posts.popular') }}">Popular</a>
        </li>

      </ul>
    </div>
  </div>
</nav>

{{-- ✅ Semua halaman punya container sama agar posisi brand tidak bergeser --}}
<div class="container my-4">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
