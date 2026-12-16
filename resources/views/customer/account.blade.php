
@extends('layouts.customer')

@section('title', 'Akun Saya - StepUp')

@section('content')

<div class="container py-5">

    <h2 class="fw-bold mb-2">Akun Saya</h2>

    <p class="text-secondary mb-4">
        Informasi akun pelanggan StepUp.
    </p>

    <div class="card border-0 shadow-sm p-4" style="max-width:600px">

        <div class="d-flex align-items-center gap-3 mb-4">
            <i class="bi bi-person-circle fs-1"></i>

            <div>
                <h5 class="fw-bold mb-1">
                    {{ Auth::user()->nama }}
                </h5>

                <small class="text-secondary">
                    {{ Auth::user()->email }}
                </small>
            </div>
        </div>

        <hr>

        <p>
            <strong>Nama:</strong>
            {{ Auth::user()->nama }}
        </p>

        <p>
            <strong>Email:</strong>
            {{ Auth::user()->email }}
        </p>

        <p>
            <strong>Nomor HP:</strong>
            {{ Auth::user()->no_hp ?? '-' }}
        </p>

        <p>
            <strong>Alamat:</strong>
            {{ Auth::user()->alamat ?? '-' }}
        </p>

    </div>

</div>

@endsection
