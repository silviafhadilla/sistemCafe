@extends('layouts.app') {{-- Sesuaikan dengan layout utama project kamu --}}

@section('content')
<div class="container py-4">
    <!-- Header Dashboard Kasir -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Dashboard Kasir</h2>
            <p class="text-muted">Kelola pesanan pelanggan dan transaksi kafe di sini.</p>
        </div>
        <div class="dropdown">
            <button class="btn btn-outline-dark dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                Kasir: {{ Auth::user()->name ?? 'Kasir' }}
            </button>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>

    <div class="row g-4">
        
        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <h5 class="card-title fw-bold text-primary">Buat Pesanan</h5>
                        <p class="card-text text-muted small">Input pesanan baru untuk pelanggan offline.</p>
                    </div>
                    <a href="{{ route('kasir.pesanan.create') }}" class="btn btn-primary w-100 mt-3">Buka </a>
                </div>
            </div>
        </div>

        <!-- 2. Pesanan Baru -->
        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <h5 class="card-title fw-bold text-warning">Kelola Pesanan</h5>
                        <p class="card-text text-muted small">Kelola pesanan masuk, ubah ke proses, atau batalkan.</p>
                    </div>
                    <a href="{{ route('kasir.pesanan.index', ['status' => 'Baru']) }}" class="btn btn-outline-warning text-dark w-100 mt-3">Lihat Detail</a>
                </div>
            </div>
        </div>


    <!-- Tambahan Bagian / Tombol Reset Password Pelanggan -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="card shadow-sm border-0 bg-light">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-1">Bantuan Pelanggan (Lupa Password)</h5>
                        <p class="text-muted small mb-0">Bantu reset password akun pelanggan APK menjadi password sementara.</p>
                    </div>
                    <a href="{{ route('kasir.pelanggan.index') }}" class="btn btn-dark btn-sm">Kelola Akun Pelanggan</a>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection