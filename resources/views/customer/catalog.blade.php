
@extends('layouts.customer')

@section('title', 'Semua Produk - StepUp')

@push('styles')
<style>
    .catalog-title {
        font-size: 30px;
        font-weight: 700;
    }

    .filter-card {
        border: 1px solid #e5e5e5;
        padding: 20px;
        border-radius: 6px;
        background: #fff;
    }

    .filter-heading {
        font-size: 15px;
        font-weight: 600;
        margin-bottom: 14px;
    }

    .filter-option {
        font-size: 13px;
        margin-bottom: 10px;
    }

    .catalog-product img {
        width: 100%;
        height: 210px;
        object-fit: contain;
        background: #f5f5f5;
        border-radius: 5px;
    }

    .catalog-product .brand {
        font-size: 12px;
        color: #777;
        font-weight: 400;
    }

    .catalog-product h6 {
        font-size: 14px;
        font-weight: 600;
        margin-top: 5px;
    }

    .catalog-product .price {
        font-size: 14px;
        font-weight: 700;
    }

    .catalog-product {
        height: 100%;
    }
</style>
@endpush

@section('content')

<div class="container py-5">

    <!-- BREADCRUMB -->
    <div class="small text-secondary mb-3">
        <a href="{{ route('home') }}"
            class="text-secondary text-decoration-none">
            Home
        </a>
        / Produk
    </div>

    <!-- PAGE TITLE -->
    <div class="mb-4">
        <h1 class="catalog-title">Semua Produk</h1>
        <p class="text-secondary">
            Temukan sepatu yang sesuai dengan gaya dan kebutuhanmu.
        </p>
    </div>

    <!-- SEARCH AND SORT -->
    <form action="{{ route('products.index') }}" method="GET">
        <div class="row align-items-center mb-4 g-3">

            <div class="col-md-8">
                <input
                    type="search"
                    name="search"
                    class="form-control"
                    placeholder="Cari nama sepatu..."
                    value="{{ request('search') }}"
                >
            </div>

            <div class="col-md-4">
                <select
                    name="sort"
                    class="form-select"
                    onchange="this.form.submit()"
                >
                    <option value="">Urutkan: Terbaru</option>
                    <option value="price_low"
                        {{ request('sort') == 'price_low' ? 'selected' : '' }}>
                        Harga Terendah
                    </option>
                    <option value="price_high"
                        {{ request('sort') == 'price_high' ? 'selected' : '' }}>
                        Harga Tertinggi
                    </option>
                </select>
            </div>

            <div class="col-12">
                <button type="submit" class="btn btn-dark btn-sm">
                    Cari Produk
                </button>
            </div>

        </div>
    </form>

    <div class="row g-4">

        <!-- FILTER SIDEBAR -->
        <div class="col-lg-3">
            <div class="filter-card">

                <div class="d-flex justify-content-between mb-4">
                    <h6 class="fw-bold mb-0">Filter Produk</h6>
                    <a href="{{ route('products.index') }}"
                        class="small text-dark">
                        Reset
                    </a>
                </div>

                <!-- BRAND -->
                <form action="{{ route('products.index') }}" method="GET">

                    <div class="mb-4">
                        <h6 class="filter-heading">Merek</h6>

                        @foreach (['Nike', 'Adidas', 'New Balance', 'Puma'] as $brand)
                            <div class="form-check filter-option">
                                <input
                                    class="form-check-input"
                                    type="radio"
                                    name="brand"
                                    value="{{ $brand }}"
                                    id="brand-{{ Str::slug($brand) }}"
                                    {{ request('brand') == $brand ? 'checked' : '' }}
                                >

                                <label class="form-check-label"
                                    for="brand-{{ Str::slug($brand) }}">
                                    {{ $brand }}
                                </label>
                            </div>
                        @endforeach
                    </div>

                    <input type="hidden" name="search"
                        value="{{ request('search') }}">

                    <input type="hidden" name="sort"
                        value="{{ request('sort') }}">

                    <button type="submit" class="btn btn-dark w-100">
                        Terapkan Filter
                    </button>

                </form>

            </div>
        </div>

        <!-- PRODUCT GRID -->
        <div class="col-lg-9">

            <div class="d-flex justify-content-between mb-3">
                <span class="small text-secondary">
                    Menampilkan {{ $products->count() }} produk
                </span>
            </div>

            <div class="row g-4">

                @forelse ($products as $product)

                    <div class="col-6 col-md-4">

                        <div class="catalog-product">

                            <a href="{{ route('products.show', $product->slug) }}"
                                class="text-decoration-none text-dark">

                                <img
                                    src="{{ $product->gambar
                                        ? asset('storage/' . $product->gambar)
                                        : asset('images/placeholder.jpg') }}"
                                    alt="{{ $product->nama_sepatu }}"
                                >

                                <div class="pt-3">

                                    <span class="brand">
                                        {{ $product->merk->nama_merk }}
                                    </span>

                                    <h6>
                                        {{ $product->nama_sepatu }}
                                    </h6>

                                    <p class="price">
                                        Rp {{ number_format($product->harga, 0, ',', '.') }}
                                    </p>

                                </div>

                            </a>

                            <a href="{{ route('products.show', $product->slug) }}"
                                class="btn btn-outline-dark btn-sm w-100">
                                Lihat Produk
                            </a>

                        </div>

                    </div>

                @empty

                    <div class="col-12">
                        <p class="text-secondary">
                            Produk tidak ditemukan.
                        </p>
                    </div>

                @endforelse

            </div>
        </div>

    </div>
</div>

@endsection
