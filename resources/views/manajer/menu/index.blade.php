@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex align-items-center mb-4">
        <a href="{{ route('dashboard.manajer') }}" class="btn btn-dark btn-sm rounded-pill px-3 me-3">← Menu</a>
        <h3 class="fw-bold text-dark mb-0">Kelola Menu</h3>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('manajer.menu') }}" method="GET" class="row mb-4 align-items-center justify-content-between">
        <div class="col-md-4 mb-2 mb-md-0">
            <div class="input-group">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control rounded-pill px-3 shadow-sm" placeholder="Cari Menu..">
            </div>
        </div>
        <div class="col-md-auto">
            <button type="submit" class="d-none">Cari</button>
            <button type="button" class="btn btn-warning fw-bold rounded-pill px-4 shadow-sm text-dark">+ Tambah Menu</button>
        </div>
    </form>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0 text-center">
                <thead class="table-dark">
                    <tr>
                        <th class="py-3">Nama Menu</th>
                        <th class="py-3">Harga</th>
                        <th class="py-3">Resep</th>
                        <th class="py-3">Status</th>
                        <th class="py-3">Hpp</th>
                        <th class="py-3">Margin</th>
                        <th class="py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($menus as $menu)
                    <tr>
                        <td class="fw-semibold text-start ps-4">{{ $menu->nama }}</td>
                        <td>Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge {{ $menu->resep == 'Tersedia' ? 'bg-success' : 'bg-danger' }}">
                                {{ $menu->resep }}
                            </span>
                        </td>
                        <td>
                            <span class="badge {{ $menu->status == 'Aktif' ? 'bg-primary' : 'bg-secondary' }}">
                                {{ $menu->status }}
                            </span>
                        </td>
                        <td class="text-muted">{{ $menu->hpp ? 'Rp ' . number_format($menu->hpp, 0, ',', '.') : '...' }}</td>
                        <td class="text-muted">{{ $menu->margin ? 'Rp ' . number_format($menu->margin, 0, ',', '.') : '...' }}</td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <button class="btn btn-sm btn-outline-dark rounded-pill px-3">Edit</button>
                      
                                <form action="{{ route('manajer.menu.destroy', $menu->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus menu ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-muted py-4">Menu Tidak Ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="tambahMenuModal" tabindex="-1" aria-labelledby="tambahMenuModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form action="{{ route('manajer.menu.store') }}" method="POST">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="tambahMenuModalLabel">Tambah Menu Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Menu</label>
                        <input type="text" name="nama" class="form-control rounded-pill px-3" placeholder="Contoh: Latte" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Harga (Rp)</label>
                        <input type="number" name="harga" class="form-control rounded-pill px-3" placeholder="Contoh: 25000" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Resep</label>
                        <select name="resep" class="form-select rounded-pill px-3" required>
                            <option value="Tersedia">Tersedia</option>
                            <option value="Tidak Tersedia">Tidak Tersedia</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select rounded-pill px-3" required>
                            <option value="Aktif">Aktif</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">HPP (Opsional)</label>
                        <input type="number" name="hpp" class="form-control rounded-pill px-3" placeholder="Contoh: 15000">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Margin (Opsional)</label>
                        <input type="number" name="margin" class="form-control rounded-pill px-3" placeholder="Contoh: 10000">
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning fw-bold rounded-pill px-4 text-dark">Simpan Menu</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection