@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Kasir - Buat Pesanan (POS)</h2>
        <a href="{{ route('kasir.dashboard') }}" class="btn btn-secondary btn-sm">Kembali ke Dashboard</a>
    </div>

    @if($errors->any()) 
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('kasir.pesanan.store') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-4">
                <div class="card shadow-sm p-3 mb-3">
                    <h5 class="fw-bold mb-3">Informasi Meja</h5>
                    
                    <div class="mb-3">
                        <label for="nomor_meja" class="form-label">Nomor Meja (1 - 10)</label>
                        <input type="number" name="nomor_meja" id="nomor_meja" class="form-control" min="1" max="10" required>
                        <small class="text-muted">Wajib diisi</small>
                    </div>

                    <div class="mb-3">
                        <label for="metode_bayar" class="form-label">Metode Pembayaran</label>
                        <select name="metode_bayar" id="metode_bayar" class="form-select" required>
                            <option value="Tunai">Tunai</option>
                            <option value="QRIS">QRIS</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 mt-3">Proses Pesanan</button>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card shadow-sm p-3">
                    <h5 class="fw-bold mb-3">Daftar Menu Tersedia</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>Nama Menu</th>
                                    <th>Harga</th>
                                    <th class="text-center" style="width: 150px;">Jumlah (Qty)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($menus as $menu)
                                <tr>
                                    <td>
                                        {{ $menu->nama_menu }}
                                        @if(!empty($menu->is_habis))
                                            <span class="badge bg-danger ms-1">Habis</span>
                                        @endif
                                    </td>
                                    <td>Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                                    <td class="text-center">
                                        @if(!empty($menu->is_habis))
                                            <input type="number" class="form-control form-control-sm text-center" value="0" disabled>
                                        @else
                                            <input type="number" name="menu[{{ $menu->id }}]" class="form-control form-control-sm text-center" min="0" value="0">
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">Belum ada menu aktif atau menu belum memiliki resep.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection