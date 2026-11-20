@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row mb-4 align-items-center">
        <div class="col">
            <h3 class="fw-bold text-dar">Dashboard Manajer</h3>
        </div>
        <div class="col-auto">
            <span class="badge bg-dark px-3 py-2 fs-6 rounded-pill">Manajer: {{ Auth::user()->name }}</span>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 border-start border-dark border-4">
                <div class="card-body">
                    <h5 class="fw-bold text-dark mb-2">Menu</h5>
                    <a href="{{ route('manajer.menu') }}" class="btn btn-outline-dark btn-sm rounded-pill px-3">Lihat Detail</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 border-start border-dark border-4">
                <div class="card-body">
                    <h5 class="fw-bold text-dark mb-2">Resep</h5>
                    <a href="{{ route('manajer.resep.index') }}" class="btn btn-outline-dark btn-sm rounded-pill px-3">Lihat Detail</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 border-start border-dark border-4">
                <div class="card-body">
                    <h5 class="fw-bold text-dark mb-2">Bahan</h5>
                    <a href="{{ route('manajer.bahan') }}" class="btn btn-outline-dark btn-sm rounded-pill px-3">Lihat Detail</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 border-start border-dark border-4">
                <div class="card-body">
                    <h5 class="fw-bold text-dark mb-2">Stok Barang</h5>
                    <a href="{{ route('manajer.stok-masuk.index') }}" class="btn btn-outline-dark btn-sm rounded-pill px-3 mt-2">Lihat Detail</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 border-start border-dark border-4">
                <div class="card-body">
                    <h5 class="fw-bold text-dark mb-2">Laporan</h5>
                    <a href="{{ route('manajer.laporan.index') }}" class="btn btn-outline-dark btn-sm rounded-pill px-3">Lihat Detail</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection