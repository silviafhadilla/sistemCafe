@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="mb-3">
        <a href="{{ route('dashboard.manajer') }}" class="btn btn-dark rounded-pill px-4 btn-sm">← Menu</a>
    </div>

    <h3 class="text-center fw-bold mb-4">Kelola Resep</h3>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <h6 class="fw-bold mb-3">Impor Data Awal Resep (CSV)</h6>
            <form action="{{ route('manajer.resep.import') }}" method="POST" enctype="multipart/form-data" class="d-flex gap-2 align-items-center">
                @csrf
                <input type="file" name="file_csv" class="form-control" style="max-width: 350px;" accept=".csv,.txt" required>
                <button type="submit" class="btn btn-dark">Upload & Impor Resep</button>
            </form>
        </div>
    </div>

    @foreach($dataResepMenu as $item)
        @php
            $menu = $item['menu'];
            $reseps = $item['reseps'];
        @endphp

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0 fw-bold">{{ $menu->nama_menu }}</h5>
                    <small class="text-muted">Harga Jual: Rp {{ number_format($menu->harga ?? $menu->harga_jual ?? 0, 0, ',', '.') }}</small>
                </div>
                <button type="button" class="btn btn-warning btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#modalTambahResep{{ $menu->id }}">
                    + Tambah Bahan
                </button>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle text-center mb-3">
                        <thead class="table-light">
                            <tr>
                                <th>Bahan</th>
                                <th>Takaran</th>
                                <th>Satuan</th>
                                <th style="width: 120px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reseps as $r)
                                <tr>
                                    <td>{{ $r->bahan }}</td>
                                    <td>{{ $r->takaran }}</td>
                                    <td>{{ $r->satuan }}</td>
                                    <td>
                                        <form action="{{ route('manajer.resep.destroy', $r->id) }}" method="POST" onsubmit="return confirm('Hapus bahan ini dari resep?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-muted py-3">Belum ada bahan untuk menu ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="row g-3 pt-2 border-top">
                    <div class="col-md-6">
                        <label class="form-label small text-muted mb-1">Total HPP:</label>
                        <div class="form-control bg-light text-danger fw-bold">
                            Rp {{ number_format($item['totalHpp'], 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small text-muted mb-1">Margin Keuntungan:</label>
                        <div class="form-control bg-light text-success fw-bold">
                            Rp {{ number_format($item['margin'], 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalTambahResep{{ $menu->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <form action="{{ route('manajer.resep.store') }}" method="POST" class="modal-content">
                    @csrf
                    <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                    <div class="modal-header">
                        <h6 class="modal-title fw-bold">Tambah Bahan - {{ $menu->nama_menu }}</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Pilih Bahan</label>
                            <select name="bahan" class="form-select" required>
                                <option value="" disabled selected>-- Pilih Bahan --</option>
                                @foreach($bahans as $b)
                                    <option value="{{ $b->nama_bahan }}">{{ $b->nama_bahan }} ({{ $b->satuan }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Takaran</label>
                            <input type="number" step="any" name="takaran" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Satuan</label>
                            <input type="text" name="satuan" class="form-control" placeholder="gram / ml / pcs" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning btn-sm fw-semibold">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
</div>
@endsection