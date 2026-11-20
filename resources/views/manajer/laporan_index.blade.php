@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Laporan Manajer - Kedai Kopi Senja</h2>
           <a href="{{ route('dashboard.manajer') }}" class="btn btn-dark rounded-pill px-4 btn-sm">← Menu</a>
    </div>

    <div class="card shadow-sm p-3 mb-4">
        <form method="GET" action="{{ route('manajer.laporan.index') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-bold">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="form-control">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100">Filter Laporan</button>
            </div>
        </form>
    </div>

    <div class="card shadow-sm p-3 mb-4">
        <h4 class="fw-bold mb-3">1. Laporan Penjualan per Menu</h4>
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>Nama Menu</th>
                        <th class="text-center">Total Porsi Terjual</th>
                        <th class="text-end">Total Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($penjualanMenu as $item)
                    <tr>
                        <td>{{ $item->menu->nama_menu ?? 'Menu' }}</td>
                        <td class="text-center">{{ $item->total_terjual }} porsi</td>
                        <td class="text-end">Rp {{ number_format($item->total_pendapatan, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted">Tidak ada data penjualan pada periode ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card shadow-sm p-3 mb-4">
        <h4 class="fw-bold mb-3 text-danger">2. Daftar Bahan Menipis (Stok &le; Batas Minimum)</h4>
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>Nama Bahan</th>
                        <th class="text-center">Stok Saat Ini</th>
                        <th class="text-center">Batas Minimum</th>
                        <th class="text-center">Satuan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bahanMenipis as $bahan)
                    <tr class="table-warning">
                        <td>{{ $bahan->nama_bahan }}</td>
                        <td class="text-center fw-bold text-danger">{{ $bahan->stok }}</td>
                        <td class="text-center">{{ $bahan->batas_minimum }}</td>
                        <td class="text-center">{{ $bahan->satuan }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">Semua stok bahan aman di atas batas minimum.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card shadow-sm p-3 mb-4">
        <h4 class="fw-bold mb-3">3. Harga Pokok Penjualan (HPP) & Margin per Menu</h4>
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>Nama Menu</th>
                        <th class="text-end">Harga Jual</th>
                        <th class="text-end">HPP (Modal Resep)</th>
                        <th class="text-end">Margin Keuntungan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($marginMenus as $row)
                    <tr>
                        <td>{{ $row['nama_menu'] }}</td>
                        <td class="text-end">Rp {{ number_format($row['harga_jual'], 0, ',', '.') }}</td>
                        <td class="text-end">Rp {{ number_format($row['hpp'], 0, ',', '.') }}</td>
                        <td class="text-end fw-bold text-success">Rp {{ number_format($row['margin'], 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection