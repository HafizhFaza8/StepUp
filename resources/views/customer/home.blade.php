@extends('layouts.customer')

@section('title', 'StepUp - Sepatu Pilihanmu')

@section('content')

    <!-- HERO BANNER -->
    <section class="container mt-4">
        <div class="p-5 rounded-2" style="background:#f5f5f5;">
            <div class="row align-items-center">
                <div class="col-md-6 py-4">
                    <p class="text-secondary small">NEW COLLECTION 2026</p>
                    <h1 class="fw-bold display-5">
                        Find Your<br>Perfect Steps.
                    </h1>
                    <p class="text-secondary mt-3">
                        Temukan sepatu pilihan dengan desain,
                        kualitas, dan kenyamanan terbaik.
                    </p>
                    <a href="{{ route('products.index') }}" class="btn btn-dark-custom mt-3">
                        Belanja Sekarang
                    </a>
                </div>

                <div class="col-md-6 text-center">
                    <img src="/images/banner/Puma Pink.jpeg" class="img-fluid" alt="Koleksi sepatu StepUp">
                </div>
            </div>
        </div>
    </section>

    <!-- KATEGORI -->
    <section class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold">Kategori Pilihan</h3>
            <a href="{{ route('products.index') }}" class="text-dark small">Lihat Semua</a>
        </div>

        <div class="row g-3">
            @foreach (['Running', 'Lifestyle', 'Basketball', 'Casual'] as $category)
                <div class="col-6 col-md-3">
                    <a href="#" class="text-decoration-none text-dark">
                        <div class="p-4 text-center border rounded-2">
                            <h6 class="fw-semibold mb-0">
                                {{ $category }}
                            </h6>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </section>

    <!-- PRODUK TERBARU -->
    <section class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold">Produk Terbaru</h3>
                <p class="text-secondary small">
                    Temukan koleksi sepatu terbaru dari StepUp.
                </p>
            </div>
            <a href="" class="text-dark small">Lihat Semua</a>
        </div>

        @php
            $products = [
                ['name' => 'Adidas Hochelaga Super Spezial', 'brand' => 'Adidas', 'price' => '1.899.000', 'image' => 'Adidas Putih.jpeg'],
                ['name' => 'Puma Speedcat OG Black White', 'brand' => 'Puma', 'price' => '2.199.000', 'image' => 'Puma Hitam.jpeg'],
                ['name' => 'Puma Speedcat OG Archice Gold White', 'brand' => 'Puma', 'price' => '1.999.000', 'image' => 'Puma Kuning.jpeg'],
                ['name' => 'Adidas Handball Spezial Light Blue', 'brand' => 'Adidas', 'price' => '1.899.000', 'image' => 'Spezial Biru.jpeg'],
            ];
        @endphp

        <div class="row g-4">
            @foreach ($products as $product)
                <div class="col-6 col-md-3">
                    <div class="product-card">
                        <div class="bg-light rounded-2 p-3">
                            <img src="/images/products/{{ $product['image'] }}" class="img-fluid w-100"
                                alt="{{ $product['name'] }}">
                        </div>

                        <div class="pt-3">
                            <small class="text-secondary">
                                {{ $product['brand'] }}
                            </small>
                            <h6 class="fw-semibold mt-1">
                                {{ $product['name'] }}
                            </h6>
                            <p class="fw-bold">
                                Rp {{ $product['price'] }}
                            </p>
                            <a href="#" class="btn btn-outline-dark btn-sm w-100">
                                Lihat Produk
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

@endsection