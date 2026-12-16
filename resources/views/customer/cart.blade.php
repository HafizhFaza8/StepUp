
@extends('layouts.customer')

@section('title', 'Keranjang Belanja - StepUp')

@push('styles')
<style>
    .cart-title {
        font-size: 30px;
        font-weight: 700;
    }

    .cart-card {
        border: 1px solid #e5e5e5;
        border-radius: 6px;
        padding: 20px;
        background: #fff;
    }

    .cart-image {
        width: 110px;
        height: 110px;
        object-fit: contain;
        background: #f5f5f5;
        border-radius: 5px;
    }

    .cart-product-name {
        font-weight: 600;
        font-size: 15px;
    }

    .cart-price {
        font-weight: 700;
    }

    .summary-card {
        border: 1px solid #e5e5e5;
        border-radius: 6px;
        padding: 20px;
        background: #fff;
    }

    .cart-action-btn {
        color: #212529;
        border-color: #212529;
    }

    .cart-action-btn:hover {
        background: #212529;
        color: #fff;
    }

    .checkout-modal-icon {
        font-size: 48px;
    }
</style>
@endpush

@section('content')

<div class="container py-5">

    <!-- BREADCRUMB -->
    <div class="small text-secondary mb-4">
        <a href="{{ route('home') }}"
           class="text-secondary text-decoration-none">
            Home
        </a>
        / Keranjang Belanja
    </div>

    <!-- PAGE TITLE -->
    <h1 class="cart-title mb-4">
        Keranjang Belanja
    </h1>

    <!-- SUCCESS MESSAGE -->
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- ERROR MESSAGE -->
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <!-- VALIDATION MESSAGE -->
    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <p class="mb-0">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if (empty($cart))

        <!-- EMPTY CART -->
        <div class="text-center py-5">

            <h5 class="fw-semibold mb-3">
                Keranjang Belanja Masih Kosong
            </h5>

            <p class="text-secondary">
                Yuk, temukan sepatu favoritmu di StepUp.
            </p>

            <a href="{{ route('products.index') }}"
               class="btn btn-dark px-4">
                Belanja Sekarang
            </a>

        </div>

    @else

        @php
            $hasStockProblem = false;

            foreach ($cart as $item) {
                if (
                    empty($item['available']) ||
                    !empty($item['stock_warning'])
                ) {
                    $hasStockProblem = true;
                    break;
                }
            }
        @endphp

        <div class="row g-4">

            <!-- CART ITEMS -->
            <div class="col-lg-8">

                @foreach ($cart as $key => $item)

                    <div class="cart-card mb-3">

                        <div class="row align-items-center g-3">

                            <!-- PRODUCT IMAGE -->
                            <div class="col-4 col-md-3">

                                <img
                                    src="{{ !empty($item['image'])
                                        ? asset('storage/' . $item['image'])
                                        : asset('images/placeholder.jpg') }}"
                                    alt="{{ $item['name'] }}"
                                    class="cart-image"
                                >

                            </div>

                            <!-- PRODUCT INFORMATION -->
                            <div class="col-8 col-md-9">

                                <div class="cart-product-name">
                                    {{ $item['name'] }}
                                </div>

                                <p class="small text-secondary mb-2">
                                    {{ $item['brand'] }}
                                </p>

                                <p class="small mb-1">
                                    Ukuran: EU {{ $item['size'] }}
                                </p>

                                <p class="small mb-2">
                                    Warna: {{ $item['color'] }}
                                </p>

                                <!-- STOCK WARNING -->
                                @if (empty($item['available']))

                                    <div class="alert alert-danger small mt-2 mb-2">
                                        {{ $item['stock_warning'] ?? 'Produk sudah tidak tersedia.' }}
                                    </div>

                                @elseif (!empty($item['stock_warning']))

                                    <div class="alert alert-warning small mt-2 mb-2">
                                        {{ $item['stock_warning'] }}
                                    </div>

                                @endif

                                <!-- PRODUCT PRICE -->
                                <p class="small mb-3">
                                    Harga:
                                    Rp {{ number_format($item['price'], 0, ',', '.') }}
                                </p>

                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                                    <!-- UPDATE QUANTITY -->
                                    <form
                                        action="{{ route('cart.update', ['key' => $key]) }}"
                                        method="POST"
                                        class="d-flex align-items-center gap-2"
                                    >

                                        @csrf

                                        <label class="small text-secondary">
                                            Jumlah:
                                        </label>

                                        <input
                                            type="number"
                                            name="quantity"
                                            value="{{ $item['quantity'] }}"
                                            min="1"
                                            max="{{ $item['available_stock'] ?? 1 }}"
                                            class="form-control form-control-sm"
                                            style="width: 75px"
                                            required
                                            {{ empty($item['available']) || ($item['available_stock'] ?? 0) < 1 ? 'disabled' : '' }}
                                        >

                                        <button
                                            type="submit"
                                            class="btn btn-outline-dark btn-sm"
                                            {{ empty($item['available']) || ($item['available_stock'] ?? 0) < 1 ? 'disabled' : '' }}
                                        >
                                            Update
                                        </button>

                                    </form>

                                    <!-- SUBTOTAL -->
                                    <span class="cart-price">
                                        Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                    </span>

                                </div>

                                <!-- REMOVE PRODUCT -->
                                <form
                                    action="{{ route('cart.remove', ['key' => $key]) }}"
                                    method="POST"
                                    class="mt-3"
                                >

                                    @csrf

                                    <button
                                        type="submit"
                                        class="btn btn-link text-danger text-decoration-none p-0 small"
                                        onclick="return confirm('Hapus produk ini dari keranjang?')"
                                    >
                                        <i class="bi bi-trash"></i>
                                        Hapus
                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                @endforeach

                <!-- CONTINUE SHOPPING -->
                <a href="{{ route('products.index') }}"
                   class="btn btn-outline-dark btn-sm">
                    ← Lanjut Belanja
                </a>

            </div>

            <!-- ORDER SUMMARY -->
            <div class="col-lg-4">

                <div class="summary-card">

                    <h5 class="fw-bold mb-4">
                        Ringkasan Belanja
                    </h5>

                    <!-- TOTAL ITEMS -->
                    <div class="d-flex justify-content-between mb-3">

                        <span class="text-secondary">
                            Total Item
                        </span>

                        <span>
                            {{ $totalItems ?? array_sum(array_column($cart, 'quantity')) }}
                        </span>

                    </div>

                    <!-- SUBTOTAL -->
                    <div class="d-flex justify-content-between mb-3">

                        <span class="text-secondary">
                            Subtotal
                        </span>

                        <span>
                            Rp {{ number_format($total, 0, ',', '.') }}
                        </span>

                    </div>

                    <hr>

                    <!-- TOTAL -->
                    <div class="d-flex justify-content-between mb-4">

                        <strong>Total Belanja</strong>

                        <strong>
                            Rp {{ number_format($total, 0, ',', '.') }}
                        </strong>

                    </div>

                    <!-- STOCK WARNING -->
                    @if ($hasStockProblem)

                        <div class="alert alert-warning small">
                            Terdapat produk dengan stok yang tidak mencukupi.
                            Silakan periksa kembali keranjangmu.
                        </div>

                    @endif

                    <!-- CHECKOUT BUTTON -->
                    @if ($hasStockProblem)

                        <button
                            type="button"
                            class="btn btn-dark w-100 py-3"
                            disabled
                        >
                            Lanjut ke Checkout
                        </button>

                        <p class="small text-danger mt-2 mb-0">
                            Periksa kembali stok produk sebelum checkout.
                        </p>

                    @elseif (auth()->check())

                        <a
                            href="{{ route('checkout') }}"
                            class="btn btn-dark w-100 py-3"
                        >
                            Lanjut ke Checkout
                        </a>

                    @else

                        <button
                            type="button"
                            class="btn btn-dark w-100 py-3"
                            data-bs-toggle="modal"
                            data-bs-target="#loginCheckoutModal"
                        >
                            Lanjut ke Checkout
                        </button>

                    @endif

                </div>

            </div>

        </div>

        <!-- POP-UP LOGIN / REGISTER CHECKOUT -->
        @if (!auth()->check())

            <div
                class="modal fade"
                id="loginCheckoutModal"
                tabindex="-1"
                aria-labelledby="loginCheckoutModalLabel"
                aria-hidden="true"
            >

                <div class="modal-dialog modal-dialog-centered">

                    <div class="modal-content border-0 rounded-3">

                        <!-- MODAL HEADER -->
                        <div class="modal-header border-0 pb-0">

                            <button
                                type="button"
                                class="btn-close ms-auto"
                                data-bs-dismiss="modal"
                                aria-label="Close"
                            ></button>

                        </div>

                        <!-- MODAL BODY -->
                        <div class="modal-body text-center px-4 pb-4 pt-2">

                            <div class="mb-3">
                                <i class="bi bi-person-circle checkout-modal-icon"></i>
                            </div>

                            <h4
                                class="fw-bold mb-2"
                                id="loginCheckoutModalLabel"
                            >
                                Login untuk Melanjutkan
                            </h4>

                            <p class="text-secondary small mb-4">
                                Silakan login atau buat akun terlebih dahulu
                                untuk melanjutkan proses checkout di StepUp.
                            </p>

                            <!-- LOGIN -->
                            <a
                                href="{{ route('checkout') }}"
                                class="btn btn-dark w-100 py-2 mb-3"
                            >
                                Login
                            </a>

                            <!-- REGISTER -->
                            <p class="small text-secondary mb-0">
                                Belum punya akun?

                                <a
                                    href="{{ route('register', ['checkout' => 1]) }}"
                                    class="text-dark fw-semibold text-decoration-none"
                                >
                                    Daftar sekarang
                                </a>
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        @endif

    @endif

</div>

@endsection
