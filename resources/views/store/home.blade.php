@extends('layouts.store')

@section('title', 'BUSANA AMANAH | Elegant Muslim Family Fashion')

@section('content')
<section class="family-hero">
    <div class="container family-hero-inner">
        <div class="family-hero-copy">
            <span class="eyebrow">BUSANA MUSLIM UNTUK SEMUA</span>
            <h1>BUSANA<br>AMANAH</h1>
            <p class="family-hero-tagline">Elegance for Every Family</p>
            <p class="family-hero-description">Temukan busana muslim terbaik untuk setiap momen bersama keluarga.</p>
            <a class="btn btn-dark-brown btn-lg" href="{{ route('catalog') }}">Lihat Koleksi</a>
        </div>
        <div class="family-hero-photo">
            <img src="{{ asset('images/products/family-set-premium.jpg') }}" alt="Keluarga mengenakan koleksi busana muslim sarimbit">
            <span class="hero-photo-note">Bersama dalam setiap momen</span>
        </div>
        <div class="hero-ornament" aria-hidden="true"></div>
    </div>
</section>

<section class="container home-categories">
    <div class="home-section-heading">
        <span class="eyebrow">PILIHAN UNTUK SEMUA</span>
        <h2>Koleksi seisi keluarga</h2>
        <p>Temukan gaya santun yang nyaman untuk setiap usia dan kesempatan.</p>
    </div>
    <div class="row g-3 justify-content-center">
        @foreach($categories as $category)
            <div class="col-6 col-lg-3">
                <a class="category-tile" href="{{ route('catalog', ['category' => $category->slug]) }}">
                    <span class="category-tile-index">0{{ $loop->iteration }}</span>
                    <span class="category-tile-name">{{ $category->name }}</span>
                    <span class="category-tile-link">Jelajahi koleksi</span>
                </a>
            </div>
        @endforeach
    </div>
</section>

<section class="featured-section">
    <div class="container">
        <div class="home-section-heading">
            <span class="eyebrow">PILIHAN KAMI</span>
            <h2>Favorit keluarga</h2>
            <p>Detail pilihan yang dirancang untuk menemani momen bermakna.</p>
        </div>
        <div class="row g-4">
            @forelse($featured as $product)
                @php
                    $imageUrl = $product->image && str_starts_with($product->image, 'seed-products/')
                        ? asset('images/products/' . substr($product->image, 14))
                        : ($product->image ? asset('storage/' . $product->image) : asset('images/products/gamis-aisyah.jpg'));
                @endphp
                <div class="col-6 col-lg-3">
                    <article class="catalog-card home-feature-card">
                        <a class="catalog-card-image" href="{{ route('products.show', $product) }}">
                            <img src="{{ $imageUrl }}" alt="{{ $product->name }}" loading="lazy">
                        </a>
                        <div class="catalog-card-body">
                            <span class="catalog-card-category">{{ $product->category->name }}</span>
                            <h2><a href="{{ route('products.show', $product) }}">{{ $product->name }}</a></h2>
                            <div class="catalog-card-price">Rp{{ number_format($product->price, 0, ',', '.') }}</div>
                            <a class="btn btn-outline-sage catalog-detail" href="{{ route('products.show', $product) }}">Lihat Detail</a>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12 text-center">Koleksi unggulan akan segera hadir.</div>
            @endforelse
        </div>
        <div class="text-center mt-4"><a href="{{ route('catalog') }}" class="btn btn-outline-sage">Lihat Semua Koleksi</a></div>
    </div>
</section>

<section class="home-promise">
    <div class="container row g-4 mx-auto">
        <div class="col-md-4"><span class="promise-number">01</span><h3>Pilihan untuk semua</h3><p>Koleksi wanita, pria, anak, dan keluarga dalam satu tempat.</p></div>
        <div class="col-md-4"><span class="promise-number">02</span><h3>Nyaman dan santun</h3><p>Potongan dan bahan dipilih untuk menemani aktivitas dengan nyaman.</p></div>
        <div class="col-md-4"><span class="promise-number">03</span><h3>Dibuat dengan amanah</h3><p>Informasi harga, stok, dan detail produk disampaikan dengan jelas.</p></div>
    </div>
</section>
@endsection
