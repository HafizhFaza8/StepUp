<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'StepUp - Shoe Store')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            color: #171717;
            background: #fff;
        }

        .navbar {
            border-bottom: 1px solid #e5e5e5;
        }

        .brand {
            font-size: 24px;
            font-weight: 700;
            color: #171717;
            text-decoration: none;
        }

        .nav-link {
            color: #171717;
            font-size: 13px;
        }

        .search-box {
            background: #f5f5f5;
            border: 1px solid #e5e5e5;
            border-radius: 4px;
        }

        .btn-dark-custom {
            background: #171717;
            color: white;
            border-radius: 4px;
            padding: 11px 22px;
        }

        .btn-dark-custom:hover {
            background: #333;
            color: white;
        }

        footer {
            background: #f5f5f5;
            margin-top: 70px;
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- HEADER -->
    <nav class="navbar navbar-expand-lg bg-white py-3">
        <div class="container">
            <a href="{{ route('home') }}" class="brand">StepUp</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <form class="d-flex mx-lg-5 flex-grow-1 mt-3 mt-lg-0" action="#" method="GET">
                    <input class="form-control search-box" type="search" name="search"
                        placeholder="Cari sepatu, merek, atau kategori...">
                </form>


                <div class="d-flex gap-4 align-items-center mt-3 mt-lg-0">

                    <a href="{{ route('cart.index') }}" class="text-dark text-decoration-none">
                        Keranjang
                    </a>

                    @auth
                        <div class="dropdown">
                            <button class="btn btn-light dropdown-toggle d-flex align-items-center gap-2 border-0"
                                type="button" data-bs-toggle="dropdown" aria-expanded="false">

                                <i class="bi bi-person-circle fs-5"></i>

                                <span class="small fw-semibold">
                                    {{ Auth::user()->nama }}
                                </span>
                            </button>

                            <ul class="dropdown-menu dropdown-menu-end">

                                <li>
                                    <a class="dropdown-item" href="{{ route('account') }}">
                                        <i class="bi bi-person me-2"></i>
                                        Akun Saya
                                    </a>
                                </li>

                                <li>
                                    <hr class="dropdown-divider">
                                </li>

                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-box-arrow-right me-2"></i>
                                            Logout
                                        </button>
                                    </form>
                                </li>

                            </ul>
                        </div>

                    @else
                        <a href="{{ route('login') }}" class="text-dark text-decoration-none small">
                            Akun Saya
                        </a>
                    @endauth

                </div>

            </div>
        </div>
    </nav>

    <!-- NAVIGATION -->
    <div class="border-bottom">
        <div class="container d-flex gap-4 py-2">
            <a href="{{ route('home') }}" class="nav-link">Home</a>
            <a href="{{ route('products.index') }}" class="nav-link">Produk</a>
        </div>
    </div>

    <!-- CONTENT -->
    @yield('content')

    <!-- FOOTER -->
    <footer>
        <div class="container py-5">
            <div class="row g-4">
                <div class="col-md-4">
                    <h4 class="fw-bold">StepUp</h4>
                    <p class="small text-secondary">
                        Sepatu pilihan untuk setiap langkah.
                        Temukan gaya dan kenyamanan yang sesuai
                        dengan kebutuhanmu.
                    </p>
                    <small>hello@stepup.id</small>
                </div>

                <div class="col-md-3">
                    <h6 class="fw-semibold">Tautan Cepat</h6>
                    <p class="small text-secondary">Home</p>
                    <p class="small text-secondary">Semua Produk</p>
                    <p class="small text-secondary">Kategori Sepatu</p>
                    <p class="small text-secondary">New Arrivals</p>
                </div>

                <div class="col-md-3">
                    <h6 class="fw-semibold">Layanan Pelanggan</h6>
                    <p class="small text-secondary">Hubungi Kami</p>
                    <p class="small text-secondary">Panduan Ukuran</p>
                    <p class="small text-secondary">Pengiriman & Pengembalian</p>
                </div>

                <div class="col-md-2">
                    <h6 class="fw-semibold">Informasi</h6>
                    <p class="small text-secondary">Tentang StepUp</p>
                    <p class="small text-secondary">Syarat & Ketentuan</p>
                    <p class="small text-secondary">Kebijakan Privasi</p>
                </div>
            </div>

            <hr>
            <div class="d-flex justify-content-between small text-secondary">
                <span>© 2026 StepUp. Seluruh hak dilindungi.</span>
                <span>Indonesia / IDR</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>