@extends('layouts.customer')

@php
    $colors = array_map('trim', explode(',', $product->warna));
    $sizes = array_map('trim', explode('-', $product->ukuran));
    $sizeStart = (int) ($sizes[0] ?? 38);
    $sizeEnd = (int) ($sizes[count($sizes) - 1] ?? $sizeStart);
    $availableSizes = range($sizeStart, $sizeEnd);
@endphp

@section('title', $product->nama_sepatu . ' - StepUp')

@push('styles')
    <style>
        .detail-image {
            background: #f5f5f5;
            border-radius: 6px;
            padding: 30px;
        }

        .detail-image img {
            width: 100%;
            height: 460px;
            object-fit: contain;
        }

        .detail-brand {
            color: #777;
            font-size: 14px;
        }

        .detail-name {
            font-size: 30px;
            font-weight: 700;
        }

        .detail-price {
            font-size: 24px;
            font-weight: 700;
        }

        .size-option {
            width: 48px;
            height: 42px;
            border: 1px solid #ddd;
            background: white;
            border-radius: 4px;
        }

        .size-option.active,
        .size-option:focus {
            background: #171717;
            color: white;
            border-color: #171717;
        }

        .color-option {
            border: 1px solid #ddd;
            padding: 8px 15px;
            border-radius: 4px;
            background: white;
        }

        .color-option.active {
            border: 2px solid #171717;
        }
    </style>
@endpush

@section('content')

    <div class="container py-5">

        <!-- BREADCRUMB -->
        <div class="small text-secondary mb-4">
            <a href="{{ route('home') }}" class="text-secondary text-decoration-none">Home</a>
            /
            <a href="{{ route('products.index') }}" class="text-secondary text-decoration-none">Produk</a>
            /
            {{ $product->nama_sepatu }}
        </div>

        <div class="row g-5">

            <!-- PRODUCT IMAGE -->
            <div class="col-lg-6">
                <div class="detail-image">
                    <img src="{{ $product->gambar
        ? asset('storage/' . $product->gambar)
        : asset('images/placeholder.jpg') }}" alt="{{ $product->nama_sepatu }}">
                </div>
            </div>

            <!-- PRODUCT INFORMATION -->
            <div class="col-lg-6">

                <p class="detail-brand mb-2">
                    {{ $product->merk->nama_merk }}
                </p>

                <h1 class="detail-name">
                    {{ $product->nama_sepatu }}
                </h1>

                <p class="detail-price mt-3">
                    Rp {{ number_format($product->harga, 0, ',', '.') }}
                </p>

                <hr>

                <!-- DESCRIPTION -->
                <h6 class="fw-semibold">Deskripsi Produk</h6>

                <p class="text-secondary small">
                    {{ $product->deskripsi ?? 'Deskripsi produk belum tersedia.' }}
                </p>

                <p class="small text-secondary">
                    SKU: STEPUP-{{ str_pad((string) $product->id_produk, 4, '0', STR_PAD_LEFT) }}
                </p>

                <hr>


                <!-- SUCCESS MESSAGE -->
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- VALIDATION ERRORS -->
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('cart.add', $product->slug) }}" method="POST" id="addToCartForm">

                    @csrf

                    <!-- COLOR -->
                    <h6 class="fw-semibold mb-3">Pilih Warna</h6>

                    <div class="d-flex gap-2 flex-wrap mb-4">
                        @foreach ($colors as $index => $color)
                            <button type="button" class="color-option {{ $index === 0 ? 'active' : '' }}"
                                onclick="selectColor(this)" data-color="{{ $color }}">
                                {{ $color }}
                            </button>
                        @endforeach
                    </div>

                    <input type="hidden" name="color" id="selectedColor" value="{{ $colors[0] ?? '' }}">

                    <!-- SIZE -->
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="fw-semibold">Pilih Ukuran (EU)</h6>

                        <button type="button" class="btn btn-link text-dark p-0 small" data-bs-toggle="modal"
                            data-bs-target="#sizeGuide">
                            Size Guide
                        </button>
                    </div>

                    <div class="d-flex flex-wrap gap-2 mt-3 mb-3">
                        @foreach ($availableSizes as $size)
                            <button type="button" class="size-option" onclick="selectSize(this)" data-size="{{ $size }}">
                                {{ $size }}
                            </button>
                        @endforeach
                    </div>

                    <input type="hidden" name="size" id="selectedSize">

                    <p class="small text-secondary" id="sizeMessage">
                        Silakan pilih ukuran sepatu.
                    </p>

                    <!-- STOCK -->
                    <p class="small">
                        Stok tersedia:
                        <strong>{{ $product->stok }} pasang</strong>
                    </p>

                    <!-- QUANTITY -->
                    <label class="form-label fw-semibold small">
                        Jumlah
                    </label>

                    <input type="number" name="quantity" id="quantity" class="form-control mb-4" value="1" min="1"
                        max="{{ $product->stok }}" required style="max-width:120px">

                    <!-- ADD TO CART -->
                    <button type="submit" class="btn btn-dark w-100 py-3" {{ $product->stok < 1 ? 'disabled' : '' }}>
                        {{ $product->stok < 1 ? 'Stok Habis' : 'Tambah ke Keranjang' }}
                    </button>

                </form>


                <!-- SIZE GUIDE MODAL -->
                <div class="modal fade" id="sizeGuide" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">

                            <div class="modal-header">
                                <h5 class="modal-title fw-bold">Panduan Ukuran Sepatu</h5>

                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">
                                <p class="small text-secondary">
                                    Gunakan tabel berikut sebagai panduan awal
                                    pemilihan ukuran sepatu.
                                </p>

                                <table class="table table-bordered text-center">
                                    <thead>
                                        <tr>
                                            <th>EU</th>
                                            <th>CM</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <tr>
                                            <td>38</td>
                                            <td>24</td>
                                        </tr>
                                        <tr>
                                            <td>39</td>
                                            <td>24.5</td>
                                        </tr>
                                        <tr>
                                            <td>40</td>
                                            <td>25</td>
                                        </tr>
                                        <tr>
                                            <td>41</td>
                                            <td>26</td>
                                        </tr>
                                        <tr>
                                            <td>42</td>
                                            <td>26.5</td>
                                        </tr>
                                        <tr>
                                            <td>43</td>
                                            <td>27.5</td>
                                        </tr>
                                        <tr>
                                            <td>44</td>
                                            <td>28</td>
                                        </tr>
                                    </tbody>
                                </table>

                                <small class="text-secondary">
                                    Catatan: ukuran aktual dapat berbeda menurut merek
                                    dan model sepatu. Periksa panduan ukuran produsen.
                                </small>
                            </div>

                        </div>
                    </div>
                </div>

                <script>
                    let selectedSize = null;


                    function selectSize(button) {
                        document.querySelectorAll('.size-option').forEach(item => {
                            item.classList.remove('active');
                        });

                        button.classList.add('active');

                        const size = button.dataset.size;

                        document.getElementById('selectedSize').value = size;

                        document.getElementById('sizeMessage').innerText =
                            'Ukuran dipilih: EU ' + size;
                    }

                    function selectColor(button) {
                        document.querySelectorAll('.color-option').forEach(item => {
                            item.classList.remove('active');
                        });

                        button.classList.add('active');

                        document.getElementById('selectedColor').value =
                            button.dataset.color;
                    }

                    document.getElementById('addToCartForm').addEventListener('submit', function (event) {
                        const selectedSize = document.getElementById('selectedSize').value;
                        const selectedColor = document.getElementById('selectedColor').value;
                        const quantity = Number(document.getElementById('quantity').value);
                        const maxStock = Number(document.getElementById('quantity').max);

                        if (!selectedSize || !selectedColor) {
                            event.preventDefault();
                            alert('Silakan pilih warna dan ukuran sepatu terlebih dahulu.');
                            return;
                        }

                        if (!Number.isInteger(quantity) || quantity < 1 || quantity > maxStock) {
                            event.preventDefault();
                            alert('Jumlah pembelian tidak valid atau melebihi stok.');
                        }
                    });

                </script>

@endsection