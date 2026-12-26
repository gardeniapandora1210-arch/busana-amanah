@extends('layouts.store')

@section('title', $product->name . ' | BUSANA AMANAH')

@section('content')
@php
    $imageUrl = $product->image && str_starts_with($product->image, 'seed-products/')
        ? asset('images/products/' . substr($product->image, 14))
        : ($product->image ? asset('storage/' . $product->image) : asset('images/gamis-aisyah.jpg'));
@endphp
<div class="container section">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('catalog') }}">Katalog</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
        </ol>
    </nav>
    <div class="row g-5 align-items-start">
        <div class="col-md-6">
            <img class="detail-img" src="{{ $imageUrl }}" alt="{{ $product->name }}">
        </div>
        <div class="col-md-6">
            <span class="eyebrow">{{ $product->category->name }}</span>
            <h1 class="mt-2">{{ $product->name }}</h1>
            <h3 class="price my-3">Rp{{ number_format($product->price, 0, ',', '.') }}</h3>
            <p class="text-secondary">{{ $product->description }}</p>
            <div class="panel my-4 product-specs">
                <p><b>Kategori</b><span>{{ $product->category->name }}</span></p>
                <p><b>Bahan & karakteristik</b><span>{{ $product->material ?: 'Hubungi admin untuk informasi bahan.' }}</span></p>
                <p><b>Ukuran tersedia</b><span>{{ implode(', ', $product->sizes ?? []) ?: 'Hubungi admin' }}</span></p>
                <p><b>Pilihan warna</b><span>{{ implode(', ', $product->colors ?? []) ?: 'Hubungi admin' }}</span></p>
                <p class="mb-0"><b>Stok</b><span>{{ $product->stock }} unit</span></p>
            </div>
            <form method="POST" action="{{ route('cart.add', $product) }}">
                @csrf
                @if(count($product->sizes ?? []))
                    <div class="mb-3">
                        <label class="form-label" for="product-size">Ukuran</label>
                        <select class="form-select" id="product-size" name="size"><option value="">Pilih ukuran</option>@foreach(($product->sizes ?? []) as $size)<option>{{ $size }}</option>@endforeach</select>
                    </div>
                @endif
                @if(count($product->colors ?? []))
                    <div class="mb-3">
                        <label class="form-label" for="product-color">Warna</label>
                        <select class="form-select" id="product-color" name="color"><option value="">Pilih warna</option>@foreach(($product->colors ?? []) as $color)<option>{{ $color }}</option>@endforeach</select>
                    </div>
                @endif
                <div class="mb-3">
                    <label class="form-label" for="product-quantity">Jumlah</label>
                    <input class="form-control" id="product-quantity" type="number" name="quantity" value="1" min="1" max="{{ max(1, min(20, $product->stock)) }}" required @disabled($product->stock < 1)>
                </div>
                <button class="btn btn-sage btn-lg" @disabled($product->stock < 1)>{{ $product->stock > 0 ? 'Tambah ke Keranjang' : 'Stok Habis' }}</button>
                <a class="btn btn-link text-secondary" href="{{ route('catalog') }}">Kembali ke Katalog</a>
            </form>
        </div>
    </div>
</div>
@endsection
