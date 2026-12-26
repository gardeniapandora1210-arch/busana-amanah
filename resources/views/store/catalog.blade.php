@extends('layouts.store')

@section('title', 'Katalog Busana Muslim Keluarga | BUSANA AMANAH')

@section('content')
<section class="catalog-intro">
    <div class="container catalog-intro-inner">
        <span class="eyebrow">KOLEKSI BUSANA MUSLIM KELUARGA</span>
        <h1>Gaya santun,<br><em>untuk setiap momen.</em></h1>
        <p>Jelajahi pilihan busana wanita, pria, anak, dan keluarga untuk menemani hari istimewa maupun keseharian.</p>
        <div class="catalog-count"><span>{{ $products->total() }}</span> produk pilihan</div>
    </div>
</section>

<section class="container catalog-section">
    <form class="catalog-filter" method="GET" action="{{ route('catalog') }}">
        <div class="catalog-search">
            <label for="catalog-q">Cari produk</label>
            <input id="catalog-q" class="form-control" name="q" value="{{ request('q') }}" placeholder="Cari koko, gamis, sarimbit...">
        </div>
        <div class="catalog-filter-field">
            <label for="catalog-category">Kategori</label>
            <select id="catalog-category" class="form-select" name="category">
                <option value="">Semua kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="catalog-filter-field">
            <label for="catalog-min-price">Harga minimum</label>
            <input id="catalog-min-price" class="form-control" type="number" name="min_price" min="0" step="1000" value="{{ request('min_price') }}" placeholder="Rp 0">
        </div>
        <div class="catalog-filter-field">
            <label for="catalog-max-price">Harga maksimum</label>
            <input id="catalog-max-price" class="form-control" type="number" name="max_price" min="0" step="1000" value="{{ request('max_price') }}" placeholder="Tanpa batas">
        </div>
        <div class="catalog-filter-field">
            <label for="catalog-sort">Urutkan harga</label>
            <select id="catalog-sort" class="form-select" name="sort">
                <option value="">Rekomendasi</option>
                <option value="price_asc" @selected(request('sort') === 'price_asc')>Termurah</option>
                <option value="price_desc" @selected(request('sort') === 'price_desc')>Termahal</option>
            </select>
        </div>
        <button class="btn btn-sage catalog-submit" type="submit">Terapkan</button>
        @if(request()->query())
            <a class="catalog-reset" href="{{ route('catalog') }}">Atur ulang</a>
        @endif
    </form>

    <div class="catalog-results">
        <p class="mb-0">Menampilkan <strong>{{ $products->count() }}</strong> dari <strong>{{ $products->total() }}</strong> produk</p>
        <span>Elegant Muslim Family Fashion</span>
    </div>

    <div class="row g-4 catalog-grid">
        @forelse($products as $product)
            @php
                $imageUrl = $product->image && str_starts_with($product->image, 'seed-products/')
                    ? asset('images/products/' . substr($product->image, 14))
                    : ($product->image ? asset('storage/' . $product->image) : asset('images/products/gamis-aisyah.jpg'));
            @endphp
            <div class="col-6 col-lg-3">
                <article class="catalog-card">
                    <a class="catalog-card-image" href="{{ route('products.show', $product) }}" aria-label="Lihat {{ $product->name }}">
                        <img src="{{ $imageUrl }}" alt="{{ $product->name }}" loading="lazy">
                        @if($product->is_featured)<span class="catalog-badge">Pilihan</span>@endif
                    </a>
                    <div class="catalog-card-body">
                        <span class="catalog-card-category">{{ $product->category->name }}</span>
                        <h2><a href="{{ route('products.show', $product) }}">{{ $product->name }}</a></h2>
                        <div class="catalog-card-price">Rp{{ number_format($product->price, 0, ',', '.') }}</div>
                        <div class="catalog-card-stock">
                            <span class="stock-dot {{ $product->stock < 1 ? 'is-empty' : '' }}"></span>
                            {{ $product->stock > 0 ? 'Stok ' . $product->stock . ' tersedia' : 'Stok habis' }}
                        </div>
                        <a class="btn btn-outline-sage catalog-detail" href="{{ route('products.show', $product) }}">Lihat Detail</a>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="catalog-empty">
                    <h2>Produk belum ditemukan</h2>
                    <p>Coba kata pencarian, kategori, atau rentang harga yang berbeda.</p>
                    <a class="btn btn-sage" href="{{ route('catalog') }}">Lihat Semua Produk</a>
                </div>
            </div>
        @endforelse
    </div>

    @if($products->hasPages())
        <div class="catalog-pagination">{{ $products->links() }}</div>
    @endif
</section>
@endsection
