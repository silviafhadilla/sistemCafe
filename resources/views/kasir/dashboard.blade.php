@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row mb-4 align-items-center">
        <div class="col">
            <h3 class="fw-bold text-dark">Dashboard Kasir</h3>
            <p class="text-muted mb-0">Kelola pesanan pelanggan dan transaksi kafe di sini.</p>
        </div>
        <div class="col-auto">
            <span class="badge bg-dark px-3 py-2 fs-6 rounded-pill text-white">Kasir: {{ Auth::user()->name }}</span>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 border-start border-dark border-4">
                <div class="card-body">
                    <h5 class="fw-bold text-dark mb-3">Buat Pesanan</h5>
                    <a href="#" class="btn btn-outline-dark btn-sm rounded-pill px-3">Lihat Detail</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 border-start border-dark border-4">
                <div class="card-body">
                    <h5 class="fw-bold text-dark mb-3">Pesanan Baru</h5>
                    <a href="#" class="btn btn-outline-dark btn-sm rounded-pill px-3">Lihat Detail</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 border-start border-dark border-4">
                <div class="card-body">
                    <h5 class="fw-bold text-dark mb-3">Pesanan Diproses</h5>
                    <a href="#" class="btn btn-outline-dark btn-sm rounded-pill px-3">Lihat Detail</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 border-start border-dark border-4">
                <div class="card-body">
                    <h5 class="fw-bold text-dark mb-2">Pesanan Selesai</h5>
                    <a href="#" class="btn btn-outline-dark btn-sm rounded-pill px-3">Lihat Detail</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection