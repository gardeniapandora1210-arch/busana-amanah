<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f8f4ee">
    <title>@yield('title', 'BUSANA AMANAH | Elegant Muslim Family Fashion')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<nav class="navbar navbar-expand-lg store-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand store-brand" href="{{ route('home') }}" aria-label="BUSANA AMANAH, beranda">
            <span class="brand-mark">BA</span><span class="brand-wordmark">BUSANA <b>AMANAH</b><small>FAMILY FASHION</small></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#store-navigation" aria-controls="store-navigation" aria-expanded="false" aria-label="Buka navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="store-navigation">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('catalog') }}">Koleksi</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('custom.create') }}">Jahit Custom</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">Tentang</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Kontak</a></li>
                <li class="nav-item ms-lg-2"><a class="btn btn-dark-brown nav-cart" href="{{ route('cart.index') }}">Keranjang</a></li>
            </ul>
        </div>
    </div>
</nav>

<main>
    @if(session('success'))<div class="container mt-3"><div class="alert alert-success">{{ session('success') }}</div></div>@endif
    @if(session('error'))<div class="container mt-3"><div class="alert alert-danger">{{ session('error') }}</div></div>@endif
    @if($errors->any())<div class="container mt-3"><div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div></div>@endif
    @yield('content')
</main>

<footer class="store-footer">
    <div class="container footer-main">
        <div class="row g-4">
            <div class="col-lg-5">
                <a class="footer-brand" href="{{ route('home') }}">BUSANA <b>AMANAH</b></a>
                <p class="footer-tagline">Elegance for Every Family</p>
                <p class="footer-description">Temukan busana muslim terbaik untuk setiap momen bersama keluarga.</p>
            </div>
            <div class="col-6 col-lg-2">
                <h2>Jelajahi</h2>
                <a href="{{ route('catalog') }}">Semua Koleksi</a>
                <a href="{{ route('catalog', ['category' => 'wanita']) }}">Wanita</a>
                <a href="{{ route('catalog', ['category' => 'pria']) }}">Pria</a>
                <a href="{{ route('catalog', ['category' => 'anak']) }}">Anak</a>
                <a href="{{ route('catalog', ['category' => 'keluarga']) }}">Keluarga</a>
            </div>
            <div class="col-6 col-lg-2">
                <h2>Layanan</h2>
                <a href="{{ route('custom.create') }}">Pesanan Jahit</a>
                <a href="{{ route('orders.track') }}">Cek Pesanan</a>
                <a href="{{ route('cart.index') }}">Keranjang</a>
            </div>
            <div class="col-lg-3">
                <h2>BUSANA AMANAH</h2>
                <a href="{{ route('about') }}">Tentang Kami</a>
                <a href="{{ route('contact') }}">Hubungi Kami</a>
                <p class="footer-motto">Berbusana santun, melangkah bersama.</p>
            </div>
        </div>
    </div>
    <div class="footer-bottom"><div class="container">© {{ date('Y') }} BUSANA AMANAH <span>Berbusana Syar'i, Bertransaksi dengan Amanah.</span></div></div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
