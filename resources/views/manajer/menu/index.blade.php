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
    
<div class="card border-0 shadow-sm rounded-4 p-3 mb-4">
    <h6 class="fw-bold mb-3">Impor Data Menu dari CSV</h6>
    <form action="{{ route('manajer.menu.import') }}" method="POST" enctype="multipart/form-data" class="row g-2 align-items-center">
        @csrf
        <div class="col-auto">
            <input type="file" class="form-control form-control-sm" name="file_csv" accept=".csv" required>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-dark btn-sm px-3">Upload & Impor Menu</button>
        </div>
    </form>
</div>

    <form action="{{ route('manajer.menu') }}" method="GET" class="row mb-4 align-items-center justify-content-between">
        <div class="col-md-4 mb-2 mb-md-0">
            <div class="input-group">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control rounded-pill px-3 shadow-sm" placeholder="Cari Menu..">
            </div>
        </div>
        <div class="col-md-auto">
            <button type="submit" class="d-none">Cari</button>
            <button type="button" class="btn btn-warning fw-bold rounded-pill px-4 shadow-sm text-dark" data-bs-toggle="modal" data-bs-target="#tambahMenuModal">
                + Tambah Menu
            </button>
        </div>
    </form>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0 text-center">
                <thead class="table-dark">
                    <tr>
                        <th class="py-3">Nama Menu</th>
                        <th class="py-3">Kategori   </th>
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
                        <td class="fw-semibold text-start ps-4">{{ $menu->nama_menu }}</td>
                            <td>
                                <span class="badge bg-info text-dark">{{ $menu->kategori ?? '-' }}</span>
                            </td>
                            <td>Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                        <td>
                            @php($statusResep = $menu->resep_status_tampil ?? $menu->resep)
                            <span class="badge {{ $statusResep == 'Tersedia' ? 'bg-success' : 'bg-danger' }}">
                                {{ $statusResep }}
                            </span>
                        </td>
                        <td>
                            <span class="badge {{ $menu->status == 'Aktif' ? 'bg-primary' : 'bg-secondary' }}">
                                {{ $menu->status }}
                            </span>
                        </td>
                        <td>Rp {{ number_format($menu->hpp, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($menu->margin, 0, ',', '.') }}</td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                               <button type="button" class="btn btn-sm btn-outline-dark rounded-pill px-3 btn-edit" 
                                    data-id="{{ $menu->id }}" 
                                    data-nama="{{ $menu->nama_menu }}" 
                                    data-harga="{{ $menu->harga }}" 
                                    data-kategori="{{ $menu->kategori }}"
                                    data-resep="{{ $menu->resep }}" 
                                    data-status="{{ $menu->status }}" 
                                    data-hpp="{{ $menu->hpp }}" 
                                    data-margin="{{ $menu->margin }}" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#editMenuModal">
                                    Edit
                                </button>
                     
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
                        <input type="text" name="nama_menu" class="form-control rounded-pill px-3" placeholder="Contoh: Latte" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Harga (Rp)</label>
                        <input type="number" name="harga" class="form-control rounded-pill px-3" placeholder="Contoh: 25000" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="kategori" class="font-weight-bold">Kategori</label>
                        <select name="kategori" id="kategori" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="Makanan">Makanan</option>
                            <option value="Minuman">Minuman</option>
                        </select>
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
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning fw-bold rounded-pill px-4 text-dark">Simpan Menu</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editMenuModal" tabindex="-1" aria-labelledby="editMenuModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form id="formEditMenu" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="editMenuModalLabel">Edit Menu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Menu</label>
                        <input type="text" name="nama_menu" id="edit_nama_menu" class="form-control rounded-pill px-3" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Harga (Rp)</label>
                        <input type="number" name="harga" id="edit_harga" class="form-control rounded-pill px-3" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kategori</label>
                        <select name="kategori" id="edit_kategori" class="form-select rounded-pill px-3" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="Makanan">Makanan</option>
                            <option value="Minuman">Minuman</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Resep</label>
                        <select name="resep" id="edit_resep" class="form-select rounded-pill px-3" required>
                            <option value="Tersedia">Tersedia</option>
                            <option value="Tidak Tersedia">Tidak Tersedia</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" id="edit_status" class="form-select rounded-pill px-3" required>
                            <option value="Aktif">Aktif</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">HPP (Opsional)</label>
                        <input type="number" name="hpp" id="edit_hpp" class="form-control rounded-pill px-3">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Margin (Opsional)</label>
                        <input type="number" name="margin" id="edit_margin" class="form-control rounded-pill px-3">
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning fw-bold rounded-pill px-4 text-dark">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const editButtons = document.querySelectorAll('.btn-edit');
        editButtons.forEach(button => {
            button.addEventListener('click', function () {
                const id = this.getAttribute('data-id');
                document.getElementById('formEditMenu').action = '/manajer/menu/' + id;
                document.getElementById('edit_nama_menu').value = this.getAttribute('data-nama');
                document.getElementById('edit_harga').value = this.getAttribute('data-harga');
                document.getElementById('edit_kategori').value = this.getAttribute('data-kategori');
                document.getElementById('edit_resep').value = this.getAttribute('data-resep');
                document.getElementById('edit_status').value = this.getAttribute('data-status');
                document.getElementById('edit_hpp').value = this.getAttribute('data-hpp');
                document.getElementById('edit_margin').value = this.getAttribute('data-margin');
            });
        });
    });
</script>