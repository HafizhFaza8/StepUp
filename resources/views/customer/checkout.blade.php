@extends('layouts.customer')

@section('title', 'Checkout - StepUp')

@push('styles')
    <style>
        .checkout-title {
            font-size: 30px;
            font-weight: 700;
        }

        .checkout-card {
            border: 1px solid #e5e5e5;
            border-radius: 6px;
            padding: 24px;
            background: #fff;
        }

        .checkout-label {
            font-size: 13px;
            font-weight: 600;
        }

        .checkout-input {
            font-size: 13px;
            padding: 12px;
            border-radius: 4px;
        }

        .checkout-product-image {
            width: 75px;
            height: 75px;
            object-fit: contain;
            background: #f5f5f5;
            border-radius: 5px;
        }

        .checkout-total {
            font-size: 18px;
            font-weight: 700;
        }
    </style>
@endpush

@section('content')

    <div class="container py-5">

        <!-- BREADCRUMB -->
        <div class="small text-secondary mb-4">
            <a href="{{ route('home') }}" class="text-secondary text-decoration-none">
                Home
            </a>
            /
            <a href="{{ route('cart.index') }}" class="text-secondary text-decoration-none">
                Keranjang
            </a>
            / Checkout
        </div>

        <!-- PAGE TITLE -->
        <h1 class="checkout-title mb-2">
            Checkout
        </h1>

        <p class="text-secondary mb-4">
            Periksa kembali informasi pelanggan dan pesananmu.
        </p>

        <div class="row g-4">


            <!-- CUSTOMER INFORMATION -->
            <div class="col-lg-7">

                <div class="checkout-card">

                    <h5 class="fw-bold mb-4">
                        Informasi Pelanggan
                    </h5>

                    @if (session('success'))
                        <div class="alert alert-success small">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger small">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('checkout.customer.update') }}" method="POST">

                        @csrf

                        <!-- NAMA -->
                        <div class="mb-3">
                            <label class="checkout-label mb-2">
                                Nama Lengkap
                            </label>

                            <input type="text" class="form-control checkout-input" value="{{ $user->nama }}" readonly>
                        </div>

                        <!-- EMAIL -->
                        <div class="mb-3">
                            <label class="checkout-label mb-2">
                                Email
                            </label>

                            <input type="email" class="form-control checkout-input" value="{{ $user->email }}" readonly>
                        </div>

                        <!-- NOMOR HP -->
                        <div class="mb-3">
                            <label class="checkout-label mb-2">
                                Nomor HP
                            </label>

                            <input type="tel" name="no_hp"
                                class="form-control checkout-input @error('no_hp') is-invalid @enderror"
                                value="{{ old('no_hp', $user->no_hp) }}" placeholder="Contoh: 081234567890" maxlength="15"
                                required>

                            @error('no_hp')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- ALAMAT -->
                        <div class="mb-3">
                            <label class="checkout-label mb-2">
                                Alamat Pengiriman
                            </label>

                            <textarea name="alamat"
                                class="form-control checkout-input @error('alamat') is-invalid @enderror" rows="4"
                                placeholder="Masukkan alamat lengkap, nama jalan, nomor rumah, kelurahan, kecamatan, kota, dan kode pos"
                                required>{{ old('alamat', $user->alamat) }}</textarea>

                            @error('alamat')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- SAVE BUTTON -->
                        <button type="submit" class="btn btn-dark px-4 py-2">
                            <i class="bi bi-save me-1"></i>
                            Simpan Data Pengiriman
                        </button>

                    </form>

                </div>

            </div>


            
<!-- ORDER SUMMARY -->
<div class="col-lg-5">

    <div class="checkout-card">

        <h5 class="fw-bold mb-4">
            Ringkasan Pesanan
        </h5>

        <!-- DAFTAR PRODUK -->
        @foreach ($cart as $item)

            <div class="d-flex gap-3 mb-3">

                <img
                    src="{{ !empty($item['image'])
                        ? asset('storage/' . $item['image'])
                        : asset('images/placeholder.jpg') }}"
                    alt="{{ $item['name'] }}"
                    class="checkout-product-image"
                >

                <div class="flex-grow-1">

                    <div class="fw-semibold small">
                        {{ $item['name'] }}
                    </div>

                    <div class="text-secondary small">
                        {{ $item['brand'] }}
                    </div>

                    <div class="text-secondary small">
                        Ukuran: EU {{ $item['size'] }}
                        | Warna: {{ $item['color'] }}
                    </div>

                    <div class="text-secondary small">
                        Harga satuan:
                        Rp {{ number_format($item['price'], 0, ',', '.') }}
                    </div>

                    <div class="text-secondary small">
                        Jumlah: {{ $item['quantity'] }}
                    </div>

                    <div class="fw-semibold small mt-1">
                        Subtotal:
                        Rp {{ number_format(
                            $item['price'] * $item['quantity'],
                            0,
                            ',',
                            '.'
                        ) }}
                    </div>

                </div>

            </div>

            <hr>

        @endforeach

        <!-- RINGKASAN HARGA -->
        <div class="d-flex justify-content-between mb-3">
            <span class="text-secondary">
                Total Item
            </span>

            <span>
                {{ $totalItems }}
            </span>
        </div>

        <div class="d-flex justify-content-between mb-3">
            <span class="text-secondary">
                Subtotal
            </span>

            <span>
                Rp {{ number_format($total, 0, ',', '.') }}
            </span>
        </div>

        <div class="d-flex justify-content-between mb-3">
            <span class="text-secondary">
                Biaya Pengiriman
            </span>

            <span>
                Dihitung pada tahap pengiriman
            </span>
        </div>

        <hr>

        <div class="d-flex justify-content-between mb-4">
            <span class="fw-bold">
                Total Belanja
            </span>

            <span class="checkout-total">
                Rp {{ number_format($total, 0, ',', '.') }}
            </span>
        </div>

        <!-- METODE PEMBAYARAN -->
        <h5 class="fw-bold mb-3">
            Metode Pembayaran
        </h5>

        <form
            action="{{ route('checkout.payment.update') }}"
            method="POST"
        >

            @csrf

            <div class="border rounded p-3 mb-2">

                <div class="form-check">

                    <input
                        class="form-check-input"
                        type="radio"
                        name="metode_bayar"
                        id="transferBank"
                        value="transfer_bank"
                        {{ $metodeBayar === 'transfer_bank' ? 'checked' : '' }}
                    >

                    <label
                        class="form-check-label fw-semibold"
                        for="transferBank"
                    >
                        <i class="bi bi-bank me-2"></i>
                        Transfer Bank
                    </label>

                </div>

                <small class="text-secondary ms-4">
                    Pembayaran melalui transfer bank.
                </small>

            </div>

            <div class="border rounded p-3 mb-2">

                <div class="form-check">

                    <input
                        class="form-check-input"
                        type="radio"
                        name="metode_bayar"
                        id="ewallet"
                        value="ewallet"
                        {{ $metodeBayar === 'ewallet' ? 'checked' : '' }}
                    >

                    <label
                        class="form-check-label fw-semibold"
                        for="ewallet"
                    >
                        <i class="bi bi-wallet2 me-2"></i>
                        E-Wallet
                    </label>

                </div>

                <small class="text-secondary ms-4">
                    Pembayaran melalui dompet digital.
                </small>

            </div>

            <div class="border rounded p-3 mb-3">

                <div class="form-check">

                    <input
                        class="form-check-input"
                        type="radio"
                        name="metode_bayar"
                        id="cod"
                        value="cod"
                        {{ $metodeBayar === 'cod' ? 'checked' : '' }}
                    >

                    <label
                        class="form-check-label fw-semibold"
                        for="cod"
                    >
                        <i class="bi bi-truck me-2"></i>
                        Cash on Delivery (COD)
                    </label>

                </div>

                <small class="text-secondary ms-4">
                    Pembayaran ketika pesanan diterima.
                </small>

            </div>

            @error('metode_bayar')
                <div class="alert alert-danger small">
                    {{ $message }}
                </div>
            @enderror

            <button
                type="submit"
                class="btn btn-outline-dark w-100 py-2 mb-4"
            >
                Simpan Metode Pembayaran
            </button>

        </form>

        <!-- ALAMAT PENGIRIMAN -->
        <h6 class="fw-bold mb-2">
            Alamat Pengiriman
        </h6>

        <div class="border rounded p-3 mb-3">

            <div class="fw-semibold small">
                {{ $user->nama }}
            </div>

            <div class="small text-secondary">
                {{ $user->no_hp ?? 'Nomor HP belum diisi' }}
            </div>

            <div class="small text-secondary mt-1">
                {{ $user->alamat ?? 'Alamat belum diisi' }}
            </div>

        </div>

        <!-- TOMBOL BUAT PESANAN -->
        
<form action="{{ route('checkout.place') }}" method="POST">
    @csrf

    <button
        type="submit"
        class="btn btn-dark w-100 py-3"
        onclick="return confirm('Apakah kamu yakin ingin membuat pesanan ini?')"
    >
        Buat Pesanan
    </button>
</form>

        <p class="text-secondary small mt-3 mb-0">
            Pembuatan pesanan akan diaktifkan setelah validasi
            dan penyimpanan transaksi pada Tahap 8.4.
        </p>

    </div>

</div>


        <!-- BACK TO CART -->
        <a href="{{ route('cart.index') }}" class="btn btn-outline-dark btn-sm mt-4">
            ← Kembali ke Keranjang
        </a>

    </div>

@endsection