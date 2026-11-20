@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="mb-3">
        <div class="mb-3">
        <a href="{{ route('dashboard.manajer') }}" class="btn btn-dark rounded-pill px-4 btn-sm">← Menu</a>
    </div>
    </div>

    <h2 class="fw-bold text-center mb-4">Kelola Bahan</h2>
    <div>
        <form action="{{ route('manajer.bahan.sinkronisasi') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-info fw-bold text-white rounded-pill px-4 shadow-sm ms-2">
                    Update Harga Bahan
                </button>
        </form>
    </div>

    <div class="card border-0 shadow-sm rounded-4 p-3 mb-4">
    <h6 class="fw-bold mb-3">Impor Data Bahan dari CSV</h6>
    <form action="{{ route('manajer.bahan.import') }}" method="POST" enctype="multipart/form-data" class="row g-2 align-items-center">
        @csrf
        <div class="col-auto">
            <input type="file" class="form-control form-control-sm" name="file_csv" accept=".csv" required>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-dark btn-sm px-3">Upload & Impor Bahan</button>
        </div>
    </form>
    </div>

    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
        <div class="row mb-4 align-items-center">
            <div class="col-md-6">
                <form action="{{ route('manajer.bahan') }}" method="GET">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control rounded-pill px-3" placeholder="Cari Bahan.." value="{{ $search ?? '' }}">
                    </div>
                </form>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <button type="button" class="btn btn-warning fw-bold text-dark rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#addBahanModal">
                   + Tambah Bahan
                </button>
            </div>
        </div>
        
        <div class="table-responsive">
            <table class="table table-bordered text-center align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Kode Bahan</th>
                        <th>Nama Bahan</th>
                        <th>Stok</th>
                        <th>Satuan</th>
                        <th>Batas Minimum</th>
                        <th>Harga Satuan</th>
                        <th>Tanggal Pembaruan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bahans as $bahan)
                    <tr>
                        <td>{{ $bahan->kode_bahan }}</td>
                        <td class="text-start ps-3">{{ $bahan->nama_bahan }}</td>
                        <td>{{ $bahan->stok }}</td>
                        <td>{{ $bahan->satuan }}</td>
                        <td>{{ $bahan->batas_minimum }}</td>
                        <td>Rp {{ number_format($bahan->harga, 0, ',', '.') }}</td>
                        <td>{{ $bahan->diperbarui ?? '-' }}</td>
                        <td>
                            <a href="{{ route('manajer.bahan.edit', $bahan->id) }}" class="btn btn-sm btn-warning rounded-pill px-3 fw-semibold">
                                Edit
                            </a>
                            <form action="{{ route('manajer.bahan.destroy', $bahan->id) }}" method="POST" class="d-inline ms-2" onsubmit="return confirm('Hapus bahan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-muted py-3">Belum ada data bahan baku.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="addBahanModal" tabindex="-1" aria-labelledby="addBahanModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form action="{{ route('manajer.bahan.store') }}" method="POST">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="addBahanModalLabel">Tambah Bahan Baku Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Bahan</label>
                        <input type="text" name="nama_bahan" class="form-control rounded-pill px-3" placeholder="Contoh: Susu" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Stok</label>
                        <input type="number" name="stok" class="form-control rounded-pill px-3" placeholder="Contoh: 2000" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Satuan</label>
                        <input type="text" name="satuan" class="form-control rounded-pill px-3" placeholder="Contoh: ml / gram / kg" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Batas Minimum</label>
                        <input type="number" name="batas_minimum" class="form-control rounded-pill px-3" placeholder="Contoh: 1000" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Harga Satuan</label>
                        <input type="number" name="harga" class="form-control rounded-pill px-3" placeholder="Contoh: 15000" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select rounded-pill px-3" required>
                            <option value="Aktif">Aktif</option>
                            <option value="Non Aktif">Non Aktif</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-dark rounded-pill px-4">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.querySelector('input[name="search"]');
        if (searchInput && searchInput.form) {
            let timer;
            searchInput.addEventListener('input', function () {
                clearTimeout(timer);
                timer = setTimeout(() => {
                    searchInput.form.submit();
                }, 350);
            });
        }
    });
</script>