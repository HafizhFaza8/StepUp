
@extends('layouts.customer')

@section('title', 'Login - StepUp')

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
</style>

<div class="auth-section">
    <div class="auth-card">

        <h1 class="auth-title">Selamat Datang Kembali</h1>

        <p class="auth-subtitle">
            Login untuk melanjutkan perjalanan belanjamu di StepUp.
        </p>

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

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="Masukkan email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                >
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <button type="submit" class="auth-button">
                Login
            </button>
        </form>

        <p class="text-center small mt-4 mb-0">
            Belum punya akun?
            <a href="{{ route('register') }}" class="auth-link">
                Daftar sekarang
            </a>
        </p>

    </div>
</div>

@endsection
