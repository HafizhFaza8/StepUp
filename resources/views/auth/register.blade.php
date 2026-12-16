
@extends('layouts.customer')

@section('title', 'Daftar Akun - StepUp')

@section('content')

<style>
    .auth-section {
        min-height: 75vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 50px 15px;
    }

    .auth-card {
        width: 100%;
        max-width: 460px;
        padding: 38px;
        border: 1px solid #e5e5e5;
        border-radius: 8px;
        background: #fff;
    }

    .auth-title {
        font-size: 27px;
        font-weight: 700;
        text-align: center;
        margin-bottom: 8px;
    }

    .auth-subtitle {
        font-size: 13px;
        color: #777;
        text-align: center;
        margin-bottom: 28px;
    }

    .auth-card .form-label {
        font-size: 13px;
        font-weight: 600;
    }

    .auth-card .form-control {
        padding: 12px;
        border-radius: 4px;
        font-size: 13px;
    }

    .auth-button {
        width: 100%;
        background: #171717;
        color: #fff;
        padding: 12px;
        border: none;
        border-radius: 4px;
        font-weight: 600;
    }

    .auth-button:hover {
        background: #333;
        color: #fff;
    }

    .auth-link {
        color: #171717;
        font-weight: 600;
        text-decoration: none;
    }

    @media (max-width: 576px) {
        .auth-card {
            padding: 25px 20px;
        }
    }
</style>

<div class="auth-section">
    <div class="auth-card">

        <h1 class="auth-title">Buat Akun StepUp</h1>

        <p class="auth-subtitle">
            Daftar sekarang dan temukan sepatu favoritmu.
        </p>

        @if ($errors->any())
            <div class="alert alert-danger small">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.process') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input
                    type="text"
                    name="nama"
                    class="form-control"
                    placeholder="Masukkan nama lengkap"
                    value="{{ old('nama') }}"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="contoh@email.com"
                    value="{{ old('email') }}"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Minimal 8 karakter"
                    required
                >
            </div>

            <div class="mb-4">
                <label class="form-label">Konfirmasi Password</label>
                <input
                    type="password"
                    name="password_confirmation"
                    class="form-control"
                    placeholder="Ulangi password"
                    required
                >
            </div>

            <button type="submit" class="auth-button">
                Daftar Sekarang
            </button>
        </form>

        <p class="text-center small mt-4 mb-0">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="auth-link">
                Login
            </a>
        </p>

    </div>
</div>

@endsection
