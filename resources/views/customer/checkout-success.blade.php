
@extends('layouts.customer')

@section('title', 'Pesanan - StepUp')

@section('content')

    <div class="container py-5">

        {{-- NOTIFIKASI --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="mx-auto" style="max-width: 650px;">

            {{-- STATUS PESANAN --}}
            <div class="text-center mb-4">

                @if ($pesanan->status_pengiriman === 'Dibatalkan')

                    <div class="mb-3">
                        <div class="rounded-circle bg-danger-subtle text-danger d-inline-flex align-items-center justify-content-center"
                            style="width: 75px; height: 75px;">
                            <i class="bi bi-x-lg fs-1"></i>
                        </div>
                    </div>

                    <h2 class="fw-bold mb-2">
                        Pesanan Dibatalkan
                    </h2>

                    <p class="text-secondary">
                        Pesanan kamu telah berhasil dibatalkan.
                        Stok produk telah dikembalikan.
                    </p>

                @else

                    <div class="mb-3">
                        <div class="rounded-circle bg-success-subtle text-success d-inline-flex align-items-center justify-content-center"
                            style="width: 75px; height: 75px;">
                            <i class="bi bi-check-lg fs-1"></i>
                        </div>
                    </div>

                    <h2 class="fw-bold mb-2">
                        Pesanan Berhasil Dibuat!
                    </h2>

                    <p class="text-secondary">
                        Terima kasih telah berbelanja di StepUp.
                        Pesananmu sudah tercatat di sistem kami.
                    </p>

                @endif

            </div>

            {{-- KARTU DETAIL PESANAN --}}
            <div class="card border-0 shadow-sm">

                <div class="card-body p-4">

                    <h5 class="fw-bold mb-4">
                        Detail Pesanan
                    </h5>

                    {{-- NOMOR PESANAN --}}
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-secondary">
                            Nomor Pesanan
                        </span>

                        <strong>
                            #{{ $pesanan->id_pesanan }}
                        </strong>
                    </div>

                    {{-- TANGGAL --}}
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-secondary">
                            Tanggal
                        </span>

                        <strong>
                            {{ \Carbon\Carbon::parse($pesanan->tgl_pesanan)->format('d-m-Y H:i') }}
                        </strong>
                    </div>

                    {{-- METODE PEMBAYARAN --}}
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-secondary">
                            Metode Pembayaran
                        </span>

                        <strong>
                            {{ strtoupper(str_replace('_', ' ', $pesanan->metode_bayar)) }}
                        </strong>
                    </div>

                    {{-- STATUS PEMBAYARAN --}}
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-secondary">
                            Status Pembayaran
                        </span>

                        @if ($pesanan->status_bayar === 'Pending')
                            <span class="badge bg-warning text-dark">
                                Pending
                            </span>
                        @elseif ($pesanan->status_bayar === 'Lunas')
                            <span class="badge bg-success">
                                Lunas
                            </span>
                        @else
                            <span class="badge bg-secondary">
                                {{ $pesanan->status_bayar }}
                            </span>
                        @endif
                    </div>

                    {{-- STATUS PENGIRIMAN --}}
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-secondary">
                            Status Pesanan
                        </span>

                        @if ($pesanan->status_pengiriman === 'Dibatalkan')
                            <span class="badge bg-danger">
                                Dibatalkan
                            </span>
                        @elseif ($pesanan->status_pengiriman === 'Diproses')
                            <span class="badge bg-primary">
                                Diproses
                            </span>
                        @else
                            <span class="badge bg-secondary">
                                {{ $pesanan->status_pengiriman }}
                            </span>
                        @endif
                    </div>

                    <hr>

                    {{-- DAFTAR PRODUK --}}
                    <h6 class="fw-bold mb-3">
                        Produk yang Dipesan
                    </h6>

                    @foreach ($detailPesanan as $item)

                        <div class="d-flex justify-content-between align-items-start mb-3">

                            <div class="me-3">

                                <div class="fw-semibold">
                                    {{ $item->nama_sepatu }}
                                </div>

                                <small class="text-secondary">
                                    Ukuran: {{ $item->ukuran }}
                                    | Warna: {{ $item->warna }}
                                    | Jumlah: {{ $item->jumlah }}
                                </small>

                            </div>

                            <strong class="small text-nowrap">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </strong>

                        </div>

                    @endforeach

                    <hr>

                    {{-- TOTAL PESANAN --}}
                    <div class="d-flex justify-content-between align-items-center">
                        <strong>
                            Total Pesanan
                        </strong>

                        <strong class="fs-5">
                            Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
                        </strong>
                    </div>

                    <hr>

                    {{-- ALAMAT PENGIRIMAN --}}
                    <h6 class="fw-bold mb-2">
                        Alamat Pengiriman
                    </h6>

                    <p class="text-secondary small mb-0">
                        {{ $pesanan->alamat_pengiriman }}
                    </p>

                </div>

            </div>

            {{-- PEMBAYARAN MIDTRANS --}}
            @if (
                $pesanan->metode_bayar !== 'cod' &&
                $pesanan->status_bayar === 'Pending' &&
                $pesanan->status_pengiriman === 'Diproses'
            )

                <div class="card border-0 shadow-sm mt-3">
                    <div class="card-body p-4 text-center">

                        <h6 class="fw-bold mb-2">
                            Pembayaran Pesanan
                        </h6>

                        <p class="text-secondary small">
                            Silakan selesaikan pembayaran untuk memproses pesanan kamu.
                        </p>

                        @if (empty($pesanan->snap_token))

                            <form action="{{ route('checkout.pay', $pesanan->id_pesanan) }}" method="POST">
                                @csrf

                                <button type="submit" class="btn btn-dark w-100 py-2">
                                    <i class="bi bi-credit-card me-1"></i>
                                    Lanjutkan ke Pembayaran
                                </button>
                            </form>

                        @else

                            <button type="button" id="pay-button" class="btn btn-dark w-100 py-2"
                                data-snap-token="{{ $pesanan->snap_token }}">
                                <i class="bi bi-credit-card me-1"></i>
                                Bayar Sekarang
                            </button>

                        @endif

                    </div>
                </div>

            @endif

            {{-- INFORMASI COD --}}
            @if ($pesanan->metode_bayar === 'cod')
                <div class="alert alert-info mt-3">
                    Pesanan menggunakan metode Cash on Delivery (COD).
                    Pembayaran dilakukan saat pesanan diterima.
                </div>
            @endif

            {{-- TOMBOL PEMBATALAN --}}
            @if (
                $pesanan->status_bayar === 'Pending' &&
                $pesanan->status_pengiriman === 'Diproses' &&
                empty($pesanan->snap_token)
            )

                <form action="{{ route('checkout.cancel', $pesanan->id_pesanan) }}" method="POST" class="mt-3"
                    onsubmit="return confirm('Apakah kamu yakin ingin membatalkan pesanan ini?')">
                    @csrf

                    <button type="submit" class="btn btn-outline-danger w-100 py-2">
                        <i class="bi bi-x-circle me-1"></i>
                        Batalkan Pesanan
                    </button>

                </form>

            @endif

            {{-- KEMBALI BELANJA --}}
            <div class="text-center mt-4">

                <a href="{{ route('products.index') }}" class="btn btn-dark px-4 py-2">
                    Lanjut Belanja
                </a>

            </div>

        </div>

    </div>

    {{-- SCRIPT MIDTRANS SNAP --}}
    @if (
        !empty($pesanan->snap_token) &&
        $pesanan->metode_bayar !== 'cod' &&
        $pesanan->status_bayar === 'Pending' &&
        $pesanan->status_pengiriman === 'Diproses'
    )

        <script src="{{ config('services.midtrans.is_production')
                ? 'https://app.midtrans.com/snap/snap.js'
                : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
            data-client-key="{{ config('services.midtrans.client_key') }}">
        </script>

        <script>
            document.addEventListener('DOMContentLoaded', function () {

                const payButton = document.getElementById('pay-button');

                if (!payButton) {
                    return;
                }

                payButton.addEventListener('click', function () {

                    const snapToken = this.dataset.snapToken;

                    window.snap.pay(snapToken, {

                        onSuccess: function (result) {
                            alert('Pembayaran berhasil dikirim. Status akan diperbarui setelah verifikasi.');
                            window.location.reload();
                        },

                        onPending: function (result) {
                            alert('Pembayaran masih menunggu penyelesaian.');
                            window.location.reload();
                        },

                        onError: function (result) {
                            alert('Pembayaran mengalami kendala. Silakan coba kembali.');
                        },

                        onClose: function () {
                            console.log('Popup pembayaran ditutup.');
                        }

                    });

                });

            });
        </script>

    @endif

@endsection